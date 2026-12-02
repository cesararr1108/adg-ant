<?php
/* AUTOR: JAVIER PE CUMPLIDO V 1.0 */

function conectar() {
    ini_set( "display_errors", 1 );
    $servername = '192.168.1.21';
    $username = 'Wcmc';
    $password = 'o4X(,xEm>L!<';
    $connection = mssql_connect( $servername, $username, $password )or die( "No se puede conectar con el servidor" );
    mssql_select_db( 'MULTIROMA', $connection );
    return $connection;
}
  
header('Content-Type: application/json; charset=utf-8');
mb_internal_encoding('UTF-8');

$config = [
    'webhook' => [
        'verify_token' => 'YG4vNDWiefgWPZ0p9KZRWZYzXWTAaxSS' 
    ]
];

$token_recibido = isset($_REQUEST['token']) ? $_REQUEST['token'] : '';
$token_valido = $config['webhook']['verify_token'];

if ($token_recibido !== $token_valido) {
    http_response_code(401);
    $response = [
        'success' => false,
        'message' => 'Error de autenticación: Token no válido o no proporcionado',
        'data' => null
    ];
    echo json_encode($response);
    exit;
}

function Generar_ArrayJavier($sql, $parametros = "") {
    $conexion = conectar();
    $query = mssql_query($sql, $conexion);
    
    if (!$query) {
        return array('error' => 'Error en la consulta: ' . mssql_get_last_message());
    }
    
    $resultado = array();
    
    while ($fila = mssql_fetch_assoc($query)) {
        foreach ($fila as $clave => $valor) {
            if (is_string($valor)) {
                $fila[$clave] = mb_convert_encoding($valor, 'UTF-8', 'ISO-8859-1');
            }
        }
        $resultado[] = $fila;
    }
    
    return $resultado;
}

try {
    $fh_ini = isset($_POST['fh_ini']) ? $_POST['fh_ini'] : '';
    $fh_fin = isset($_POST['fh_fin']) ? $_POST['fh_fin'] : '';
    
    $sql = "SELECT TOP 10 CODIGO_SAP,NOMBRES,NIT FROM T_TERCEROS T";
    
    $resultado = Generar_ArrayJavier($sql, "");
    
    $response = [
        'success' => true,
        'data' => $resultado,
        'message' => 'Consulta ejecutada exitosamente'
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'data' => null
    ];
    
    http_response_code(500);
    echo json_encode($response);
} finally {
    if (function_exists('mssql_close')) {
        mssql_close();
    }
}
?>
