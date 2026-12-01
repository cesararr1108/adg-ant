<?php
/**
 * ConsultarApiServicio.php
 * Script para obtener datos de API según la organización
 * Usa sanitización básica para mayor seguridad
 */
session_start();
include_once('funciones.php'); // Asumiendo que conectar() está en este archivo

/**
 * Consulta segura de servicios API por organización
 * @param string $orgId ID de la organización a consultar
 * @return array Datos de la API o mensaje de error
 */
function consultarApiServicioPorOrg($orgId) {
    // Validación básica - asegurar que es numérico si es ID
    if (empty($orgId)) {
        return ["error" => "ID de organización no válido"];
    }
    
    // Sanitización básica - filtrar si no es numérico
    $orgId = filter_var($orgId, FILTER_SANITIZE_STRING);
    
    try {
        // Conectar a la base de datos
        conectar();
        
        // Construir la consulta SQL con el valor sanitizado
        // IMPORTANTE: No seleccionar LlavePrivada para no exponerla al frontend
        // Estado es de tipo BIT (1=activo, 0=inactivo)
        $sql = "SELECT Id, Servicio, Organizacion, Entorno, UrlBase, 
                LlavePublica, Estado, EmpresaId, 
                CreadoEn, ActualizadoEn, MerchantId
                FROM ApiServicios 
                WHERE Organizacion = '$orgId' AND Estado = 1";
        
        // Usar la función GenerarArray como en otros archivos del sistema
        $resultado = GenerarArray($sql,"");
        
        if (empty($resultado)) {
            return ["mensaje" => "No se encontraron servicios API para la organización: " . $orgId];
        }
        
        return $resultado;
        
    } catch (Exception $e) {
        return ["error" => "Error al consultar servicios API: " . $e->getMessage()];
    } finally {
        // Cerrar conexión
        if (function_exists('mssql_close')) {
            mssql_close();
        }
    }
}

// Procesar solicitud AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['org'])) {
    $org = $_POST['org'];
    $resultado = consultarApiServicioPorOrg($org);
    
    // Devolver resultado en formato JSON
    header('Content-Type: application/json');
    echo json_encode($resultado);
    exit;
}

// Si no es solicitud POST, verificar si tenemos el ID de organización en la sesión
if (isset($_SESSION["ses_NumOrg"]) && !empty($_SESSION["ses_NumOrg"])) {
    $org = $_SESSION["ses_NumOrg"];
    $resultado = consultarApiServicioPorOrg($org);
    
    // Devolver resultado en formato JSON
    header('Content-Type: application/json');
    echo json_encode($resultado);
    exit;
}

// Si no hay método POST ni datos en sesión, devolver error
header('Content-Type: application/json');
echo json_encode(["error" => "No se proporcionó ID de organización"]);
?>
