<?php
session_start();
/**
 * Envío de notificaciones push a la API (compatible con PHP 5.4+)
 */

// ---------------- Configuración ----------------
// Guarde la llave fuera del código (archivo de configuración no versionado o variable de entorno).
define('PUSH_API_URL', 'https://api.pwmultiroma.com/push/api/v1');
define('PUSH_API_KEY', 'pk_dcd61ec48d30.66a674bb92fc63e4c27a6e760a2729bfaa36d290e8d18e34e46495cd1168e443');
define('PUSH_ORGANIZACION', $_SESSION["ses_NumOrg"] ); // solo se usa si la llave es global; si no, puede dejarlo en ''

/**
 * Llama a la API y devuelve array('status' => int, 'body' => array|null, 'error' => string|null)
 */
function push_api_request($method, $endpoint, $payload, $idempotencyKey = null)
{
    $headers = array(
        'Authorization: Bearer ' . PUSH_API_KEY,
        'Content-Type: application/json',
        'Accept: application/json',
    );
    if ($idempotencyKey !== null) {
        $headers[] = 'Idempotency-Key: ' . $idempotencyKey;
    }

    $ch = curl_init(PUSH_API_URL . $endpoint);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    // Verificación TLS SIEMPRE activa (no la desactive).
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    curl_setopt($ch, CURLOPT_SSLVERSION, 6); // 6 = TLS 1.2
    // Si su servidor viejo no reconoce el certificado, descargue https://curl.se/ca/cacert.pem y use:
    // curl_setopt($ch, CURLOPT_CAINFO, '/ruta/cacert.pem');

    if ($payload !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    $raw    = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = ($raw === false) ? curl_error($ch) : null;
    curl_close($ch);

    return array(
        'status' => $status,
        'body'   => ($raw !== false) ? json_decode($raw, true) : null,
        'error'  => $error,
    );
}

/**
 * Envía una notificación a uno o varios correos.
 */
function push_enviar_a_emails($emails, $titulo, $cuerpo, $imagen = null, $url = null, $data = array())
{
    $notificacion = array('titulo' => $titulo, 'cuerpo' => $cuerpo);
    if ($imagen) {
        $notificacion['imagen'] = $imagen; // URL https pública
    }
    if ($url) {
        $notificacion['url'] = $url;       // URL https a la que lleva el clic
    }

    $payload = array(
        'destinatarios' => array('emails' => (array) $emails),
        'notificacion'  => $notificacion,
    );
    if (PUSH_ORGANIZACION !== '') {
        $payload['organizacion'] = PUSH_ORGANIZACION;
    }
    if (!empty($data)) {
        $payload['data'] = $data; // valores texto o número
    }

    // Clave única por envío: si se reintenta la misma llamada no se duplica la notificación.
    $idempotencyKey = 'php-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 12);

    return push_api_request('POST', '/notificaciones', $payload, $idempotencyKey);
}
