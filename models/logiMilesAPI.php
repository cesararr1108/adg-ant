<?php

function consumirAPI( $tokenUser, $tokenPassword, $orderNumber, $customerName, $address, $managementType, $scheduleDate ) {
  try {
    // URL de la API
    $url = "http://web.logimiles.com/ggo-shipping-service/api/shippings";

    // Construcción del array
    $data = [
      "orderNumber" => $orderNumber,
      "customerName" => $customerName,
      "address" => $address,
      "managementType" => $managementType,
      "route" => [
        "scheduleDate" => $scheduleDate
      ]
    ];

    // Convertir a JSON
    $json = json_encode( $data, JSON_UNESCAPED_UNICODE );
    if ( $json === false ) {
      return [
        "ok" => false,
        "message" => "Error al convertir a JSON: " . json_last_error_msg()
      ];
    }

    // Configurar headers
    $headers = [
      "Content-Type: application/json",
      "Accept: application/json"
      /*,
                  "tokenUser: $tokenUser",
                  "tokenPassword: $tokenPassword"*/
    ];

    // Inicializar cURL
    $ch = curl_init( $url );
    curl_setopt_array( $ch, array(
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => $json,
      CURLOPT_HTTPHEADER => $headers,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_TIMEOUT => 30, // seguridad contra bloqueos
      CURLOPT_CAINFO => "/etc/ssl/certs/cacert.pem" // ruta del certificado
    ) );

    // Ejecutar la petición
    $response = curl_exec( $ch );
    $httpCode = curl_getinfo( $ch, CURLINFO_HTTP_CODE );

    // Manejar errores de cURL
    if ( $response === false ) {
      $error = curl_error( $ch );
      curl_close( $ch );
      return [
        "ok" => false,
        "message" => "Error en cURL: $error"
      ];
    }

    curl_close( $ch );

    // Decodificar respuesta si es JSON
    $decoded = json_decode( $response, true );
    $isJson = ( json_last_error() === JSON_ERROR_NONE );

    return [
      "ok" => $httpCode >= 200 && $httpCode < 300,
      "httpCode" => $httpCode,
      "message" => $httpCode >= 200 && $httpCode < 300 ?
      "Factura enviada correctamente" :
      "Error en la API",
      "data" => $isJson ? $decoded : $response
    ];

  } catch ( Exception $e ) {
    return [
      "ok" => false,
      "message" => "Excepción: " . $e->getMessage()
    ];
  }
}


$result = consumirAPI(
  "miUsuario",
  "miClave",
  "124569",
  "Angelo Diaz",
  "Transversal 75 56 69",
  1, //siempre va el 1 ya que corresponde a 
  "2025-08-30"
);

header( 'Content-Type: application/json' );
echo json_encode( $result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );

?>