 <?php
/**
 * Webhook_openpay.php
 * Procesador de notificaciones (webhooks) de OpenPay
 * 
 * Este script recibe las notificaciones de OpenPay sobre el estado de los pagos,
 * valida su autenticidad y registra la información en la base de datos.
 */

// Configuración inicial
ini_set("display_errors", 0); // Desactivar en producción
date_default_timezone_set('America/Bogota');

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

// Registrar la configuración de TLS (esto se ejecutará cuando se carguen las funciones de log)
$tlsLogMessage = "Configuración TLS 1.2 aplicada para Webhook OpenPay";
// Verificar la versión de OpenSSL
$opensslVersion = OPENSSL_VERSION_TEXT ?? 'No disponible';
$tlsLogMessage .= "\nVersión OpenSSL: " . $opensslVersion;

// Directorio de logs
$logDir = __DIR__ . '/../logs';
if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}

// Archivo de log
$logFile = $logDir . '/webhook_openpay.log';

/**
 * Función para escribir en el log
 * @param string $mensaje Mensaje a registrar
 * @param array $data Datos adicionales (opcional)
 */
function logWebhook($mensaje, $data = null) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $mensaje";
    
    if ($data !== null) {
        $logMessage .= "\nDatos: " . print_r($data, true);
    }
    
    file_put_contents($logFile, $logMessage . "\n\n", FILE_APPEND);
}

/**
 * Función para conectar a la base de datos
 * @return resource Conexión a la base de datos
 */
function conectar() {
    // En producción, estas credenciales deberían estar en un archivo de configuración separado
    $servername = '192.168.1.21';
    $username = 'Wcmc';
    $password = 'M0nter1a';
    
    try {
        $connection = mssql_connect($servername, $username, $password);
        if (!$connection) {
            throw new Exception("No se pudo conectar con el servidor de base de datos");
        }
        
        if (!mssql_select_db('MULTIROMA', $connection)) {
            throw new Exception("No se pudo seleccionar la base de datos");
        }
        
        return $connection;
    } catch (Exception $e) {
        logWebhook("ERROR DE CONEXIÓN: " . $e->getMessage());
        http_response_code(500);
        exit;
    }
}

/**
 * Función para sanitizar valores para SQL
 * @param mixed $value Valor a sanitizar
 * @return string Valor sanitizado
 */
function sanitizarSQL($value) {
    if (is_null($value)) {
        return 'NULL';
    } elseif (is_bool($value)) {
        return $value ? '1' : '0';
    } elseif (is_numeric($value)) {
        return $value;
    } else {
        return "'" . str_replace("'", "''", $value) . "'";
    }
}

// Nota: Se eliminó la autenticación básica para simplificar el acceso al webhook
// La seguridad ahora se basa solo en la URL única y la validación de firma

/**
 * Función para verificar la firma del webhook
 * @param string $payload Contenido del webhook
 * @param string $receivedSignature Firma recibida en los headers
 * @param string $secret Clave secreta configurada en OpenPay
 * @return bool True si la firma es válida, false en caso contrario
 */
function verificarFirma($payload, $receivedSignature, $secret) {
    // Calcular la firma esperada
    $expectedSignature = hash_hmac('sha256', $payload, $secret);
    
    // Comparar las firmas
    return hash_equals($expectedSignature, $receivedSignature);
}

// Inicio del procesamiento
logWebhook("WEBHOOK RECIBIDO");
logWebhook($tlsLogMessage); // Registrar información de TLS en el log

// Configuración de seguridad
$webhookSecret = 'MI8SecrET0_weBh00k_k3y';  // Clave secreta para verificar firma

// Nota: Se eliminó la autenticación básica por solicitud del usuario
// La seguridad ahora se basa en la URL única y la validación de firma

// Obtener el payload y los headers
$rawPayload = file_get_contents('php://input');
$headers = getallheaders();

// Registrar el payload recibido y los headers (solo para depuración)
logWebhook("Payload recibido:", $rawPayload);
logWebhook("Headers recibidos:", $headers);

// Verificar que sea un JSON válido
$data = json_decode($rawPayload, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    logWebhook("ERROR: JSON inválido - " . json_last_error_msg());
    http_response_code(400);
    echo json_encode(['error' => 'Payload inválido']);
    exit;
}

// Verificar firma del webhook si está presente
if (isset($headers['X-OpenPay-Signature']) || isset($headers['x-openpay-signature'])) {
    // Las cabeceras pueden venir en diferentes formatos dependiendo del servidor
    $signature = isset($headers['X-OpenPay-Signature']) ? $headers['X-OpenPay-Signature'] : $headers['x-openpay-signature'];
    
    // Verificar la firma 
    if (!verificarFirma($rawPayload, $signature, $webhookSecret)) {
        logWebhook("ERROR: Firma inválida - Recibida: {$signature}");
        http_response_code(401);
        echo json_encode(['error' => 'Firma inválida']);
        exit;
    }
    
    logWebhook("Firma verificada correctamente");
} else {
    logWebhook("ADVERTENCIA: No se recibió firma en el webhook");
    // Puedes decidir si quieres continuar o no sin la firma
    // En producción, es recomendable rechazar webhooks sin firma
    // Para pruebas, puedes continuar sin verificar
}

/**
 * Función para verificar la configuración de TLS
 * @return bool True si la configuración es correcta, false en caso contrario
 */
function verificarConfiguracionTLS() {
    // Verificar que OpenSSL esté disponible
    if (!extension_loaded('openssl')) {
        logWebhook("ERROR: La extensión OpenSSL no está disponible");
        return false;
    }

    // Verificar si TLS 1.2 está disponible
    $tlsConstants = get_defined_constants(true)['openssl'] ?? [];
    $hasTLS12 = isset($tlsConstants['STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT']);
    
    if (!$hasTLS12) {
        logWebhook("ERROR: TLS 1.2 no está disponible en esta instalación de PHP");
        return false;
    }
    
    // Verificar la versión de OpenSSL (debe ser >= 1.0.1 para TLS 1.2)
    if (defined('OPENSSL_VERSION_NUMBER')) {
        if (OPENSSL_VERSION_NUMBER < 0x10001000) { // 1.0.1
            logWebhook("ERROR: La versión de OpenSSL es demasiado antigua para TLS 1.2");
            return false;
        }
    }
    
    return true;
}

// Verificar la configuración de TLS
if (!verificarConfiguracionTLS()) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error de configuración TLS',
        'message' => 'Ha ocurrido un error en el -Handshake- o estás utilizando TLS1.0 o TLS1.1'
    ]);
    exit;
}

// Verificar que sea un evento de OpenPay válido
if (!isset($data['type']) || !isset($data['transaction'])) {
    logWebhook("ERROR: Formato de webhook no válido", $data);
    http_response_code(400);
    echo json_encode(['error' => 'Formato de webhook no válido']);
    exit;
}

// Conectar a la base de datos
$connection = conectar();

// Variable para control de estado
$sw = 0;

$caso='INSERT_LOG'; 
$sql = "INSERT INTO T_LOG_PSE ( type,
                        event_date,
                        id_transaction,
                        authorization,
                        operation_type,
                        transaction_type,
                        status,
                        conciliated,
                        iva,
                        creation_date,
                        operation_date,
                        description,
                        error_message,
                        order_id,
                        customer_id,
                        due_date,
                        currency,
                        amount,
                        payment_method_type,
                        payment_method_url,
                        method)
                        VALUES(
								'".$data["type"]."',
								'".$data["event_date"]."',
								'".$data["transaction"]["id"]."',
								'".$data["transaction"]["authorization"]."',
								'".$data["transaction"]["operation_type"]."',
								'".$data["transaction"]["transaction_type"]."',
								'".$data["transaction"]["status"]."',
								'".$data["transaction"]["conciliated"]."',
								'".$data["transaction"]["iva"]."',
								'".$data["transaction"]["creation_date"]."',
								'".$data["transaction"]["operation_date"]."',
								'".$data["transaction"]["description"]."',
								'".$data["transaction"]["error_message"]."',
								'".$data["transaction"]["order_id"]."',
								'".$data["transaction"]["customer_id"]."',
								'".$data["transaction"]["due_date"]."',
								'".$data["transaction"]["currency"]."',
								'".$data["transaction"]["amount"]."',
								'".$data["transaction"]["payment_method"]["type"]."',
								'".$data["transaction"]["payment_method"]["url"]."',
								'".$data["transaction"]["method"]."')";
	
	if(mssql_query($sql)){
	 $sw=1;
	}else{
	 $sw=0;
	}
file_put_contents(
  'registro.log', $sw. PHP_EOL,
  FILE_APPEND
);  
 	 mssql_close();

 ?>