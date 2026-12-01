<?php
/**
 * ProcesarPago.php - Modelo para procesar pagos con Openpay
 * 
 * Este archivo maneja el procesamiento del pago en el servidor utilizando
 * la API de Openpay. Recibe los datos del formulario, valida la información,
 * y realiza el cargo a la tarjeta del cliente.
 * 
 * PHP versión 5.5.9
 */

// Configuración inicial
error_reporting(E_ALL);
ini_set('display_errors', 1); // Mostrar errores para depuración

// Crear archivo de log para depuración
function logPago($mensaje, $data = null) {
    $logFile = dirname(__FILE__) . '/../logs/Pagos_openpay.log';
    $dir = dirname($logFile);
    
    // Crear directorio de logs si no existe
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $mensaje";
    
    if ($data !== null) {
        $logMessage .= "\nDatos: " . print_r($data, true);
    }
    
    file_put_contents($logFile, $logMessage . "\n\n", FILE_APPEND);
}

// Log de inicio del procesamiento
logPago('Inicio de procesamiento de pago', $_POST);

header('Content-Type: application/json');

// Incluir la librería de Openpay
require __DIR__ . '/../vendor/autoload.php';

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
logPago("Configuración TLS 1.2 aplicada para la conexión");

use Openpay\Data\Openpay;

try {
    // Validar que sea una petición POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }
    
    // Validar datos requeridos
    $requiredFields = ['token_id', 'device_session_id', 'amount', 'email', 'customer_name'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("El campo $field es requerido");
        }
    }
    
    // Sanitizar y validar datos
    $tokenId = filter_var($_POST['token_id'], FILTER_SANITIZE_STRING);
    $deviceSessionId = filter_var($_POST['device_session_id'], FILTER_SANITIZE_STRING);
    $amount = filter_var($_POST['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = isset($_POST['phone']) ? filter_var($_POST['phone'], FILTER_SANITIZE_STRING) : '';
    $concept = isset($_POST['concept']) ? filter_var($_POST['concept'], FILTER_SANITIZE_STRING) : 'Compra en línea';
    $customerName = filter_var($_POST['customer_name'], FILTER_SANITIZE_STRING);
    
    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('El formato de email no es válido');
    }
    
    // Validar monto
    if (!is_numeric($amount) || $amount <= 0) {
        throw new Exception('El monto debe ser un número positivo');
    }
    
    // Incluir funciones para acceso a base de datos si no están incluidas ya
    if (!function_exists('conectar')) {
        include_once(__DIR__ . '/../models/funciones.php');
    }
    
    // Iniciar variables por defecto (solo se usarán si falla la consulta a la BD)
    $openpayId = '';
    $openpayPrivateKey = '';
    $isSandbox = true;
    
    // Intentar obtener las credenciales desde la base de datos
    try {
        // Recuperar el ID de organización desde la sesión o del formulario
        session_start();
        $orgId = !empty($_SESSION["ses_NumOrg"]) ? $_SESSION["ses_NumOrg"] : null;
        
        if (!$orgId && !empty($_POST['org'])) {
            $orgId = $_POST['org'];
        }
        
        if ($orgId) {
            logPago("Buscando credenciales OpenPay para organización: " . $orgId);
            
            // Conectar a la base de datos
            conectar();
            
            // Sanitizar el ID de organización
            $orgId = filter_var($orgId, FILTER_SANITIZE_STRING);
            
            // Consulta SQL para obtener credenciales
            // Estado es de tipo BIT (1=activo, 0=inactivo)
            $sql = "SELECT MerchantId, LlavePrivada, Entorno 
                    FROM ApiServicios 
                    WHERE Organizacion = '$orgId' AND Estado = 1"; // Solo servicios activos (bit = 1)
            
            // Ejecutar la consulta
            if (function_exists('GenerarArray')) {
                $resultado = GenerarArray($sql, "");
                
                if (!empty($resultado) && isset($resultado[0])) {
                    logPago("Credenciales encontradas en la base de datos");
                    
                    // Establecer credenciales desde la base de datos
                    $openpayId = $resultado[0]['MerchantId'];
                    $openpayPrivateKey = $resultado[0]['LlavePrivada'];
                    $isSandbox = ($resultado[0]['Entorno'] === 'pruebas' || $resultado[0]['Entorno'] === 'sandbox');
                    
                    // Verificar si las credenciales están vacías o son inválidas
                    if (empty($openpayId) || trim($openpayId) === '') {
                        logPago("ERROR: MerchantId vacío o inválido");
                        throw new Exception("MerchantId no válido en configuración");
                    }
                    
                    if (empty($openpayPrivateKey) || trim($openpayPrivateKey) === '') {
                        logPago("ERROR: LlavePrivada vacía o inválida");
                        throw new Exception("LlavePrivada no válida en configuración");
                    }
                    
                    // Log detallado para depuración (solo en entorno de desarrollo)
                    logPago("DEPURACION: Credenciales encontradas - Longitudes: MID=" . strlen($openpayId) . ", KEY=" . strlen($openpayPrivateKey));
                    logPago("DEPURACION: MerchantID: [" . $openpayId . "]");
                    // No logueamos la llave completa, solo los primeros y últimos caracteres por seguridad
                    logPago("DEPURACION: LlavePrivada: [" . substr($openpayPrivateKey, 0, 5) . "..." . substr($openpayPrivateKey, -5) . "]");
                    logPago("DEPURACION: Entorno: " . $resultado[0]['Entorno'] . " - Sandbox: " . ($isSandbox ? 'Sí' : 'No'));
                } else {
                    logPago("No se encontraron credenciales para la organización: " . $orgId);
                    throw new Exception("No se encontraron credenciales para la organización");
                }
            } else {
                logPago("Función GenerarArray no disponible");
                throw new Exception("Función GenerarArray no disponible");
            }
            
            // Cerrar conexión
            if (function_exists('mssql_close')) {
                mssql_close();
            }
        } else {
            logPago("ID de organización no encontrado en la sesión o POST");
            throw new Exception("ID de organización no disponible");
        }
    } catch (Exception $e) {
        // Log del error
        logPago("Error al obtener credenciales: " . $e->getMessage());
        
        // Enviar respuesta de error
        http_response_code(401);
        $response = [
            'success' => false,
            'message' => 'Error de configuración del servicio de pagos',
            'error_detail' => 'No se pudieron obtener las credenciales necesarias para procesar el pago. Por favor contacte al administrador.'
        ];
        
        // Registrar el error
        logPago('Error de credenciales OpenPay', $response);
        
        // Devolver JSON
        echo json_encode($response);
        exit;
    }
    
    // Obtener la dirección IP del cliente
    $clientIP = $_SERVER['REMOTE_ADDR'];
    
    // Log adicional para validación de credenciales
    logPago("Verificando formato de credenciales antes de inicializar OpenPay");
    
    // Verificar formato básico de MerchantID (deben tener cierto formato/longitud)
    if (strlen($openpayId) < 10) {
        logPago("ERROR: El MerchantID parece tener un formato incorrecto (demasiado corto)");
    }
    
    // Verificar formato básico de llave privada (comienzan con sk_)
    if (strpos($openpayPrivateKey, 'sk_') !== 0) {
        logPago("ERROR: La LlavePrivada no tiene el prefijo correcto 'sk_'");
    }
    
    // FORZAR MODO SANDBOX para pruebas si estamos en ambiente de desarrollo
    // Esto ayuda a evitar cobros reales durante las pruebas
    $forceDevMode = true; // Cambiar a false en producción
    
    if ($forceDevMode) {
        $isSandbox = true;
        logPago("MODO DESARROLLO: Forzando modo sandbox independientemente de la configuración");
    }
    
    logPago("Iniciando OpenPay con MerchantID=" . $openpayId . ", Entorno=" . ($isSandbox ? 'SANDBOX' : 'PRODUCCIÓN'));
    
    // Inicializar Openpay para Colombia
    try {
        $openpay = \Openpay\Data\Openpay::getInstance($openpayId, $openpayPrivateKey, 'CO', $clientIP);
        \Openpay\Data\Openpay::setSandboxMode($isSandbox);
        logPago("OpenPay inicializado exitosamente");
    } catch (\Exception $e) {
        logPago("ERROR al inicializar OpenPay: " . $e->getMessage());
        throw new Exception("Error al inicializar la pasarela de pagos: " . $e->getMessage());
    }
    
    // Crear el objeto de cargo en pesos colombianos (COP)
    $chargeRequest = array(
        'method' => 'card',
        'source_id' => $tokenId,
        'amount' => (float)$amount,
        'currency' => 'COP', // Moneda: Peso colombiano
        'description' => $concept,
        'device_session_id' => $deviceSessionId,
        'customer' => array(
            'name' => $customerName,
            'email' => $email,
            'phone_number' => $phone
        ),
        'send_email' => true,
        'confirm' => false,
        'redirect_url' => 'https://www.pwmultiroma.com/views/PagosConfirmacion.php'
    );
    
    // Log antes de realizar el cargo
    logPago('Intentando crear cargo con OpenPay', $chargeRequest);
    
    // Realizar el cargo
    $charge = $openpay->charges->create($chargeRequest);
    
    // Log después de realizar el cargo exitosamente
    logPago('Cargo creado exitosamente', (array)$charge);
    
    // Registrar la transacción en base de datos (opcional)
    // Aquí puedes agregar código para guardar el registro de la transacción en tu base de datos
    // Para Colombia, considera almacenar información adicional como el tipo de identificación (cédula, etc.)
    
    // Preparar respuesta exitosa
    $response = [
        'success' => true,
        'message' => 'Pago procesado correctamente',
        'transaction_id' => $charge->id,
        'authorization' => isset($charge->authorization) ? $charge->authorization : null,
        'status' => $charge->status,
        'redirect' => '/views/PagosConfirmacion.php?id=' . $charge->id
    ];
    
} catch (\Openpay\Data\OpenpayApiTransactionError $e) {
    // Error en transacción
    http_response_code(422);
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'error_code' => $e->getErrorCode(),
        'category' => $e->getCategory(),
        'http_code' => $e->getHttpCode(),
        'request_id' => $e->getRequestId()
    ];
    
    // Log de error en transacción
    logPago('Error en transacción OpenPay', $response);
    
} catch (\Openpay\Data\OpenpayApiRequestError $e) {
    // Error en petición
    http_response_code(400);
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'error_code' => $e->getErrorCode(),
        'category' => $e->getCategory(),
        'http_code' => $e->getHttpCode(),
        'request_id' => $e->getRequestId()
    ];
    
} catch (\Openpay\Data\OpenpayApiConnectionError $e) {
    // Error de conexión
    http_response_code(503);
    $response = [
        'success' => false,
        'message' => 'Error de conexión con el servicio de pago',
        'error_detail' => $e->getMessage()
    ];
    
} catch (\Openpay\Data\OpenpayApiAuthError $e) {
    // Error de autenticación
    http_response_code(401);
    $response = [
        'success' => false,
        'message' => 'Error de autenticación con el servicio de pago',
        'error_detail' => $e->getMessage()
    ];
    
} catch (\Openpay\Data\OpenpayApiError $e) {
    // Error general de API
    http_response_code(500);
    $response = [
        'success' => false,
        'message' => 'Error en el servicio de pago',
        'error_detail' => $e->getMessage()
    ];
    
} catch (Exception $e) {
    // Error general
    http_response_code(500);
    $response = [
        'success' => false,
        'message' => 'Error al procesar la solicitud',
        'error_detail' => $e->getMessage()
    ];
}

// Log de finalización del procesamiento
logPago('Finalización de procesamiento de pago', $response);

// Si el pago fue exitoso, redirigir a la página de confirmación
if (isset($response['success']) && $response['success'] === true) {
    // Guardar la respuesta en sesión para mostrarla en la página de confirmación
    session_start();
    $_SESSION['payment_response'] = $response;
    
    // Redirigir a la página de confirmación
    header('Location: ../views/PagosConfirmacion.php?id=' . $response['transaction_id']);
    exit;
} else {
    // Devolver respuesta en formato JSON para errores
    echo json_encode($response);
}
?>
