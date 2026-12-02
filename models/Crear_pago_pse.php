<?php
// Mostrar todos los errores para depuración (quitar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configurar TLS 1.2 para resolver errores de handshake
// OpenPay requiere TLS 1.2 o superior por razones de seguridad
$tlsOptions = [
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
    ]
];

// Aplicar la configuración de TLS
stream_context_set_default($tlsOptions);

// Importar namespace de OpenPay

require __DIR__ . '/../vendor/autoload.php';
use Openpay\Data\Openpay;

// Iniciar sesión y cargar funciones necesarias
session_start();
if (!function_exists('conectar')) {
    include_once('funciones.php');
}

// Función para registrar logs
function logPago($mensaje) {
    $logDir = dirname(__FILE__) . '/../logs';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/pse_transactions.log';
    file_put_contents($logFile, date('Y-m-d H:i:s') . " | $mensaje\n", FILE_APPEND);
    error_log($mensaje); // También lo enviamos al log del sistema
}

// Incluir el autoloader de Composer para cargar librerías
try {
    // Intentar cargar el autoloader de Composer
    $autoloadPath = __DIR__ . '/../vendor/autoload.php';
    if (file_exists($autoloadPath)) {
        require $autoloadPath;
        error_log("Autoloader de Composer cargado correctamente");
    } else {
        // Intentar ruta alternativa (instalación manual)
        $openpayLibPath = dirname(__FILE__) . '/../resources/PasarelaOpenpay/Openpay.php';
        if (file_exists($openpayLibPath)) {
            require_once($openpayLibPath);
            error_log("Librería OpenPay cargada desde ruta alternativa");
        } else {
            throw new Exception("No se encontró la librería OpenPay en ninguna ubicación");
        }
    }
} catch (Exception $e) {
    error_log("ERROR cargando librerías: " . $e->getMessage());
}

// Función para obtener credenciales de OpenPay desde la BD
function obtenerCredencialesOpenpay($orgId) {
    try {
        // Conectar a la BD usando la función existente que usa mssql
        conectar();
        
        // Consultar credenciales de OpenPay
        $sql = "SELECT MerchantId, LlavePrivada, Entorno, UrlBase 
                FROM ApiServicios 
                WHERE Organizacion = '$orgId' 
                AND Servicio = 'OpenPay' 
                AND Estado = 1";
        
        // Usar GenerarArray si existe (es la función estándar del sistema)
        if (function_exists('GenerarArray')) {
            $resultado = GenerarArray($sql, "");
            
            if (!empty($resultado) && isset($resultado[0])) {
                return $resultado[0];
            }
        } else {
            // Usar mssql directamente si GenerarArray no existe
            $query = mssql_query($sql);
            
            if ($query === false) {
                throw new Exception("Error al consultar credenciales: " . mssql_get_last_message());
            }
            
            $result = mssql_fetch_array($query, MSSQL_ASSOC);
            
            if (!$result) {
                throw new Exception("No se encontraron credenciales de OpenPay para la organización $orgId");
            }
            
            mssql_free_result($query);
            if (function_exists('mssql_close')) {
                mssql_close(); // Cerrar conexión si es posible
            }
            
            return $result;
        }
        
        throw new Exception("No se encontraron credenciales de OpenPay para la organización $orgId");
    } catch (Exception $e) {
        error_log("Error obteniendo credenciales OpenPay: " . $e->getMessage());
        return null;
    }
}

// Obtener organización
$orgId = isset($_POST['org']) ? $_POST['org'] : (isset($_SESSION["ses_NumOrg"]) ? $_SESSION["ses_NumOrg"] : null);

if (!$orgId) {
    echo json_encode(["error" => "No se pudo determinar la organización"]);
    exit;
}

// Obtener credenciales
$credenciales = obtenerCredencialesOpenpay($orgId);

if (!$credenciales) {
    echo json_encode(["error" => "No se pudieron obtener las credenciales de OpenPay"]);
    exit;
}

// Configurar credenciales y URL según entorno
$merchantId = $credenciales['MerchantId'];
$privateKey = $credenciales['LlavePrivada'];
$entorno = strtolower($credenciales['Entorno']);
$baseUrl = $credenciales['UrlBase'] ?: ($entorno == 'produccion' ? 'https://api.openpay.co' : 'https://sandbox-api.openpay.co');

// URL de la API
$url = "$baseUrl/v1/$merchantId/charges";

// Registrar información para depuración
error_log("OpenPay API URL: $url");
error_log("OpenPay MerchantID: $merchantId");
error_log("OpenPay LlavePrivada: " . substr($privateKey, 0, 4) . '...' . substr($privateKey, -4));
error_log("OpenPay Entorno: $entorno");

// Verificar que las credenciales no estén vacías
if (empty($merchantId) || empty($privateKey)) {
    echo json_encode(["error" => "Credenciales de API incompletas. Verifique la configuración."]);
    exit;
}

// 🔺 Datos recibidos del formulario de pago
$nombre   = isset($_POST['nombre']) ? filter_var($_POST['nombre'], FILTER_SANITIZE_STRING) : '';
$apellido = isset($_POST['apellido']) ? filter_var($_POST['apellido'], FILTER_SANITIZE_STRING) : '';
$email    = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
$monto    = isset($_POST['monto']) ? floatval($_POST['monto']) : 0;
$descripcion = isset($_POST['descripcion']) ? filter_var($_POST['descripcion'], FILTER_SANITIZE_STRING) : 'Pago PSE';
$telefono = isset($_POST['telefono']) ? filter_var($_POST['telefono'], FILTER_SANITIZE_STRING) : '';
$documento = isset($_POST['documento']) ? filter_var($_POST['documento'], FILTER_SANITIZE_STRING) : '';
$orderId = isset($_POST['orden']) ? filter_var($_POST['orden'], FILTER_SANITIZE_STRING) : 'ORDEN_' . uniqid();

// Validaciones básicas
if (empty($nombre) || empty($apellido) || empty($email) || $monto <= 0) {
    echo json_encode(["error" => "Faltan datos requeridos para el pago"]);
    exit;
}

// Determinar URL de redirección
$protocolo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$dominio = $_SERVER['HTTP_HOST'];
$rutaBase = rtrim(dirname($_SERVER['PHP_SELF']), '/models');
$redirectUrl = $protocolo . $dominio . $rutaBase . "/views/PagosConfirmacion.php";

// Crear directorio de logs si no existe
$logDir = dirname(__FILE__) . '/../logs';
if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}
$logFile = $logDir . '/pse_transactions.log';

// Verificar que la librería OpenPay está disponible
if (!class_exists('\OpenpayApi\Openpay')) {
    $errorMsg = "ERROR: La librería OpenPay no está disponible. No se puede procesar el pago.";
    error_log($errorMsg);
    file_put_contents($logFile, date('Y-m-d H:i:s') . " | $errorMsg\n", FILE_APPEND);
    
    // Mostrar error al cliente
    echo json_encode([
        "error" => "Error de configuración del sistema",
        "details" => "Contacte al administrador: Librería de pagos no disponible"
    ]);
    exit;
}

// Usar la librería OpenPay con el namespace correcto
try {
    // Crear instancia de OpenPay con las credenciales
    logPago("Intentando crear instancia de OpenPay con MerchantID: $merchantId, Entorno: $entorno");
    
    // Utilizamos la clase correcta del namespace importado
    $openpay = Openpay::getInstance($merchantId, $privateKey, $entorno);
    
    // Crear objeto Customer con el formato correcto para PSE
    $customer = array(
        'name' => $nombre,
        'last_name' => $apellido,
        'email' => $email,
        'phone_number' => $telefono,
        'requires_account' => false
    );
    
    // Agregar documento de identidad si está presente
    if (!empty($documento)) {
        $customer['identification'] = $documento;
    }
    
    // Añadir dirección si se proporciona (opcional)
    // Nota: estos datos se pueden agregar según el formulario
    if (isset($_POST['departamento']) && isset($_POST['ciudad'])) {
        $customer['customer_address'] = array(
            'department' => $_POST['departamento'] ?? 'Bogotá DC',
            'city' => $_POST['ciudad'] ?? 'Bogotá',
            'additional' => $_POST['direccion'] ?? ''
        );
    }
    
    // Crear objeto de solicitud PSE con el formato correcto
    $pseRequest = array(
        'country' => 'COL',
        'amount' => (float)$monto,
        'currency' => 'COP',
        'description' => $descripcion,
        'order_id' => $orderId,
        'customer' => $customer,
        'redirect_url' => $redirectUrl
    );
    
    // Agregar IVA si está disponible
    if (isset($_POST['iva']) && !empty($_POST['iva'])) {
        $pseRequest['iva'] = $_POST['iva'];
    } else {
        // Calcular IVA estándar (19%)
        $iva = round(($monto * 0.19) / 1.19); // IVA incluido
        $pseRequest['iva'] = (string)$iva;
    }
    
    // Registrar en log el intento de pago
    file_put_contents($logFile, date('Y-m-d H:i:s') . " | Iniciando PSE con librería | Orden: $orderId | Monto: $monto\n", FILE_APPEND);
    
    // Crear transacción PSE usando el método correcto
    logPago("Ejecutando creación de transacción PSE");
    $pse = $openpay->pses->create($pseRequest);
    logPago("Transacción PSE creada exitosamente: " . $pse->id);
    
    // Convertir la respuesta de objeto a array para devolver al cliente
    $responseArray = array(
        'id' => $pse->id,
        'success' => true,
        'order_id' => $pse->order_id,
        'status' => $pse->status,
        'creation_date' => $pse->creation_date,
        'url' => $pse->payment_method->url // URL de redirección a PSE
    );
    
    $httpcode = 200; // Éxito
    $response = json_encode($responseArray);
        
    } catch (\OpenpayApi\Data\OpenpayApiError $e) {
        // Capturar errores específicos de OpenPay
        $errorMsg = "[OpenPay API Error] code: {$e->getErrorCode()}, description: {$e->getDescription()}, http code: {$e->getHttpCode()}";
        error_log($errorMsg);
        file_put_contents($logFile, date('Y-m-d H:i:s') . " | $errorMsg\n", FILE_APPEND);
        
        $httpcode = $e->getHttpCode();
        $response = json_encode([
            'error_code' => $e->getErrorCode(),
            'description' => $e->getDescription(),
            'error' => $e->getErrorCode() . ": " . $e->getDescription()
        ]);
    } catch (\Exception $e) {
        // Capturar errores generales
        $errorMsg = "[Error General] {$e->getMessage()}";
        error_log($errorMsg);
        file_put_contents($logFile, date('Y-m-d H:i:s') . " | $errorMsg\n", FILE_APPEND);
        
        $httpcode = 500;
        $response = json_encode([
            'error' => $e->getMessage()
        ]);
    }

// Archivo de log ya fue definido arriba

// Decodificar respuesta para revisar posibles errores
$respData = json_decode($response, true);

// Detectar error específico 1002 (credenciales inválidas)
if (isset($respData['error_code']) && $respData['error_code'] == 1002 || 
    (isset($respData['error']) && strpos($respData['error'], '1002:') !== false)) {
    // Error de credenciales
    $errorMsg = "ERROR DE CREDENCIALES: Merchant ID o API Key inválidos.\n";
    $errorMsg .= "Revise que las credenciales en ApiServicios sean correctas.\n";
    $errorMsg .= "MerchantID usado: $merchantId\n";
    $errorMsg .= "LlavePrivada (primeros/últimos caracteres): " . substr($privateKey, 0, 4) . "..." . substr($privateKey, -4) . "\n";
    $errorMsg .= "URL: $url\n";
    $errorMsg .= "Respuesta completa: $response";
    
    // Registrar en log detallado
    $errorLogFile = $logDir . '/pse_errors.log';
    file_put_contents($errorLogFile, date('Y-m-d H:i:s') . " | " . $errorMsg . "\n\n", FILE_APPEND);
    
    // También registrar con error_log para que aparezca en los logs del servidor
    error_log("OPENPAY PSE ERROR 1002: Credenciales inválidas para organización $orgId");
    
    // Devolver mensaje amigable
    echo json_encode([
        "error" => "Error de configuración: Las credenciales de OpenPay son inválidas.", 
        "details" => "Contacte al administrador y mencione: Error 1002"
    ]);
    exit;
}

// Registrar la transacción en log general
$logMessage = date('Y-m-d H:i:s') . " | Orden: $orderId | Monto: $monto | HTTP: $httpcode | ";

// Agregar información de respuesta para depuración
if ($httpcode >= 400) {
    $logMessage .= "ERROR: $response";
} else {
    $logMessage .= "OK";
}

$logMessage .= "\n";
file_put_contents($logFile, $logMessage, FILE_APPEND);

// Manejar la respuesta
if ($httpcode == 200 || $httpcode == 201) {
    // Decodificar la respuesta JSON
    $r = json_decode($response, true);
    
    if (isset($r['payment_method']['url'])) {
        // Guardar ID de transacción para seguimiento (opcional)
        if (isset($r['id'])) {
            $_SESSION['pse_transaction_id'] = $r['id'];
        }
        
        // Devolver URL de redirección para PSE
        echo json_encode([
            "success" => true,
            "url" => $r['payment_method']['url'],
            "order_id" => $orderId
        ]);
    } else {
        // Respuesta exitosa pero sin URL de redirección
        echo json_encode([
            "error" => "No se recibió URL de redirección de PSE", 
            "details" => $r
        ]);
    }
} else {
    // Error en la petición
    $error_message = "Error $httpcode";
    
    // Intentar extraer mensaje de error de la respuesta JSON
    $responseData = json_decode($response, true);
    if (isset($responseData['error_code']) || isset($responseData['description'])) {
        $error_message = isset($responseData['error_code']) ? $responseData['error_code'] . ": " : "";
        $error_message .= isset($responseData['description']) ? $responseData['description'] : "Error desconocido";
    } else {
        $error_message = "Error de comunicación con el servidor de pagos";
    }
    
    echo json_encode(["error" => $error_message]);
}
?>