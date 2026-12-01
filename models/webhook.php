<?php
/**
 * webhook.php - Script para registrar un webhook en OpenPay
 * 
 * Este script utiliza las credenciales de OpenPay almacenadas en la base de datos
 * para registrar un nuevo webhook que recibirá notificaciones de eventos.
 */

require_once('funciones.php'); 
conectar(); 

// Directorio para logs
$logDir = __DIR__ . '/../logs';
if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}

// Archivo de log
$logFile = $logDir . '/webhook_registro.log';

// Función para escribir en el log
function logRegistro($mensaje, $data = null) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $mensaje";
    
    if ($data !== null) {
        $logMessage .= "\nDatos: " . print_r($data, true);
    }
    
    file_put_contents($logFile, $logMessage . "\n\n", FILE_APPEND);
}

// Registrar inicio del proceso
logRegistro("Iniciando registro de webhook en OpenPay");

// Cargar la biblioteca de OpenPay
require(dirname(__FILE__) . '/openpay/Openpay.php');

// Obtener credenciales desde la base de datos
try {
    // Definir el ID de la organización (ajustar según corresponda)
    $orgId = 1; // Cambiar por el ID de la organización correcta
    
    // Consulta SQL para obtener credenciales (solo activas)
    $sql = "SELECT MerchantId, LlavePrivada, LlavePublica, Entorno 
            FROM ApiServicios 
            WHERE Organizacion = '1000' AND Estado = 1";
            
    // Ejecutar consulta
    $resultado = GenerarArray($sql, "");
    
    if (empty($resultado) || !isset($resultado[0])) {
        throw new Exception("No se encontraron credenciales en la base de datos");
    }
    
    // Obtener datos
    $merchantId = $resultado[0]['MerchantId'];
    $llavePrivada = $resultado[0]['LlavePrivada'];
    $entorno = $resultado[0]['Entorno'];
    
    // Verificar que tengamos datos válidos
    if (empty($merchantId) || empty($llavePrivada)) {
        throw new Exception("Las credenciales obtenidas de la BD no son válidas");
    }
    
    logRegistro("Credenciales obtenidas de la BD - Entorno: $entorno");
    
    // Inicializar OpenPay con credenciales de la base de datos
    $openpay = Openpay::getInstance($merchantId, $llavePrivada, 'CO');
    
    // Configurar TLS 1.2 para evitar errores de handshake
    $tlsOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
        ]
    ];
    stream_context_set_default($tlsOptions);
    
} catch (Exception $e) {
    logRegistro("ERROR al obtener credenciales: " . $e->getMessage());
    die("Error: No se pudieron obtener las credenciales necesarias. Revise el archivo de log.");
}

$webhook = array(
    'url' => 'https://www.pwmultiroma.com/adg/models/webhook.php',
    'user' => 'javiermao',
    'password' => '509147',
    'event_types' => array(
      'charge.refunded',
      'charge.failed',
      'charge.cancelled',
      'charge.created',
      'chargeback.accepted'
    )
    );

// Actualizar URL para usar Webhook_openpay.php en lugar de webhook.php
$webhook_url = 'https://www.pwmultiroma.com/adg/models/Webhook_openpay.php';

// Definir el webhook con URL actualizada
$webhook = array(
    'url' => $webhook_url,
    // No se utilizará autenticación básica
    'event_types' => array(
        'charge.refunded',
        'charge.failed',
        'charge.cancelled',
        'charge.created',
        'charge.succeeded',  // Añadir este evento importante
        'chargeback.accepted'
    )
);

// Log antes de intentar registrar el webhook
logRegistro("Intentando registrar webhook en URL: {$webhook_url}", $webhook);

try {
    // Intentar registrar el webhook con manejo de errores
    $webhook_response = $openpay->webhooks->add($webhook);
    
    // Si llegamos aquí, fue exitoso
    logRegistro("Webhook registrado correctamente", $webhook_response);
    
    // Mostrar mensaje de éxito
    echo "<h3>Webhook registrado correctamente</h3>";
    echo "<p>ID del webhook: {$webhook_response->id}</p>";
    echo "<p>URL: {$webhook_response->url}</p>";
    echo "<p>Estado: {$webhook_response->status}</p>";
    
} catch (\OpenpayApiError $e) {
    // Capturar errores de API de Openpay
    $error_message = "Error al registrar webhook: {$e->getMessage()}";
    $error_details = [
        'error_code' => $e->getErrorCode(),
        'category' => $e->getCategory(),
        'http_code' => $e->getHttpCode(),
        'request_id' => $e->getRequestId()
    ];
    
    logRegistro($error_message, $error_details);
    
    // Mostrar error de forma más amigable
    echo "<h3>Error al registrar el webhook</h3>";
    echo "<p>Mensaje: {$e->getMessage()}</p>";
    echo "<p>Código: {$e->getErrorCode()}</p>";
    echo "<p>Categoría: {$e->getCategory()}</p>";
    
} catch (\Exception $e) {
    // Capturar cualquier otro error
    logRegistro("ERROR: {$e->getMessage()}");
    
    echo "<h3>Error inesperado</h3>";
    echo "<p>{$e->getMessage()}</p>";
}
 
?>