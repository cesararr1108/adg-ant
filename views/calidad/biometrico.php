<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// === Configuración ===
$ip = "192.168.1.119";
$user = "admin";
$password = "ROMA2022@@";

// Rango de tiempo de eventos a consultar (por ejemplo, últimas 24 horas)
$startTime = date("Y-m-d\T00:00:00", strtotime("-1 day"));
$endTime = date("Y-m-d\T23:59:59");

// Endpoint correcto
$url = "http://$ip/ISAPI/AccessControl/AcsEventSearch?format=json";

// XML de la consulta
$xmlBody = <<<XML
<AcsEventCond>
    <searchID>1</searchID>
    <searchResultPosition>0</searchResultPosition>
    <maxResults>100</maxResults>
    <startTime>$startTime</startTime>
    <endTime>$endTime</endTime>
</AcsEventCond>
XML;

// Inicializar cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, "$user:$password");
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlBody);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Content-Type: application/xml",
    "Content-Length: " . strlen($xmlBody)
));

// Ejecutar petición
$response = curl_exec($ch);

if (curl_errno($ch)) {
    die("❌ Error cURL: " . curl_error($ch));
}

curl_close($ch);

// Procesar respuesta
$data = json_decode($response, true);

if (isset($data['AcsEvent']) && is_array($data['AcsEvent'])) {
    echo "✅ Se encontraron " . count($data['AcsEvent']) . " eventos:\n\n";

    foreach ($data['AcsEvent'] as $event) {
        $tipo_evento     = $event['eventType'] ?? 'desconocido';
        $numero_empleado = $event['employeeNoString'] ?? '';
        $nombre          = $event['name'] ?? '';
        $fecha_evento    = $event['occurredTime'] ?? '';
        $numero_tarjeta  = $event['cardNo'] ?? '';
        $canal           = $event['channelNo'] ?? '';

        echo "-------------------------------\n";
        echo "Tipo evento: $tipo_evento\n";
        echo "Empleado #: $numero_empleado\n";
        echo "Nombre: $nombre\n";
        echo "Fecha evento: $fecha_evento\n";
        echo "Tarjeta: $numero_tarjeta\n";
        echo "Canal: $canal\n";
        echo "-------------------------------\n\n";
    }
} else {
    echo "⚠️ No se encontraron eventos o respuesta vacía.\n";
    echo "Respuesta completa:\n";
    print_r($data);
}
?>
