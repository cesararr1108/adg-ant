<?php

$url = 'http://192.168.2.52/Apiadg/index.php/'; // URL de tu API local

// Realiza la solicitud GET a la API
$response = file_get_contents($url);

// Verifica si la solicitud fue exitosa
if ($response === false) {
    echo "Error al realizar la solicitud a la API.";
} else {
    // Procesa la respuesta de la API
    echo $response;
}