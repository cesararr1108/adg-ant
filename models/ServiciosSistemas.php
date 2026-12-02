<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT");
include_once "funciones.php";
/**
 * Modelo: ServiciosSistemas.php
 * Modelo para la gestión de servicios de sistemas
 */

function obtenerRolUsuarioActual() {
    $login = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : '';
    if(empty($login)) {
        return '';
    }
    $login = str_replace("'", "''", $login);
    conectar();
    $sql = "SELECT TOP 1 ROL FROM T_SERVICIOS_SISTEMAS_USUARIOS WHERE USUARIO = '$login' AND ESTADO = 'A'";
    $res = GenerarArraySimple($sql, '');
    return isset($res['ROL']) ? $res['ROL'] : '';
}

function rolPuede($rol, $op) {
    $rol = strtoupper(trim((string)$rol));
    if($rol === 'SISTEMAS') return true;
    if($op === 'APROBAR') return ($rol === 'GERENCIA ADMINISTRATIVA' || $rol === 'GERENCIA GENERAL');
    if($op === 'CAUSAR') return ($rol === 'CONTABILIDAD');
    if($op === 'PAGAR') return ($rol === 'TESORERIA');
    return false;
}

switch($_POST['op']){

    case 'obtener_rol_usuario_actual':
        {
            $rol = obtenerRolUsuarioActual();
            echo json_encode(array('rol' => $rol));
        }
        break;
    
    // ==================== OPERADORES ====================
    case 'listar_operadores':
        {
            conectar();
            $sql = "SELECT 
                        ID_SERVICIO,
                        NOMBRE_SERVICIO,
                        DESCRIPCION,
                        ESTADO,
                        CONVERT(VARCHAR, FECHA_CREACION, 23) AS FECHA_CREACION
                    FROM T_SERVICIOS_SISTEMAS_OPERADOR
                    ORDER BY NOMBRE_SERVICIO";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'obtener_operador':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "SELECT 
                        ID_SERVICIO,
                        NOMBRE_SERVICIO,
                        DESCRIPCION,
                        ESTADO
                    FROM T_SERVICIOS_SISTEMAS_OPERADOR
                    WHERE ID_SERVICIO = $id";
            $resultado = GenerarArraySimple($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'guardar_operador':
        {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $estado = $_POST['estado'];
            
            conectar();
            $sql = "INSERT INTO T_SERVICIOS_SISTEMAS_OPERADOR 
                    (NOMBRE_SERVICIO, DESCRIPCION, ESTADO, FECHA_CREACION)
                    VALUES ('$nombre', '$descripcion', '$estado', GETDATE())";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Operador guardado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al guardar el operador'));
            }
        }
        break;
    
    case 'actualizar_operador':
        {
            $id = $_POST['id'];
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $estado = $_POST['estado'];
            
            conectar();
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_OPERADOR SET
                    NOMBRE_SERVICIO = '$nombre',
                    DESCRIPCION = '$descripcion',
                    ESTADO = '$estado'
                    WHERE ID_SERVICIO = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Operador actualizado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al actualizar el operador'));
            }
        }
        break;
    
    case 'eliminar_operador':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "DELETE FROM T_SERVICIOS_SISTEMAS_OPERADOR WHERE ID_SERVICIO = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Operador eliminado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al eliminar. Puede tener contratos asociados.'));
            }
        }
        break;
    
    // ==================== CONTRATOS ====================
    case 'listar_contratos':
        {
            conectar();
            $sql = "SELECT 
                        c.ID_CONTRATO,
                        c.ID_OPERADOR,
                        o.NOMBRE_SERVICIO AS OPERADOR,
                        c.NUMERO_CONTRATO,
                        c.ORGANIZACION,
                        c.OFICINA,
                        c.DESCRIPCION,
                        c.ESTADO,
                        CONVERT(VARCHAR, c.FECHA_CREACION, 23) AS FECHA_CREACION
                    FROM T_SERVICIOS_SISTEMAS_CONTRATOS c
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    ORDER BY o.NOMBRE_SERVICIO, c.NUMERO_CONTRATO";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'obtener_contrato':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "SELECT 
                        ID_CONTRATO,
                        ID_OPERADOR,
                        NUMERO_CONTRATO,
                        ORGANIZACION,
                        OFICINA,
                        DESCRIPCION,
                        ESTADO
                    FROM T_SERVICIOS_SISTEMAS_CONTRATOS
                    WHERE ID_CONTRATO = $id";
            $resultado = GenerarArraySimple($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'guardar_contrato':
        {
            $idOperador = $_POST['idOperador'];
            $numero = $_POST['numero'];
            $organizacion = $_POST['organizacion'];
            $oficina = $_POST['oficina'];
            $descripcion = $_POST['descripcion'];
            $estado = $_POST['estado'];
            
            conectar();
            $sql = "INSERT INTO T_SERVICIOS_SISTEMAS_CONTRATOS 
                    (ID_OPERADOR, NUMERO_CONTRATO, ORGANIZACION, OFICINA, DESCRIPCION, ESTADO, FECHA_CREACION)
                    VALUES ($idOperador, '$numero', '$organizacion', '$oficina', '$descripcion', '$estado', GETDATE())";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Contrato guardado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al guardar el contrato'));
            }
        }
        break;
    
    case 'actualizar_contrato':
        {
            $id = $_POST['id'];
            $idOperador = $_POST['idOperador'];
            $numero = $_POST['numero'];
            $organizacion = $_POST['organizacion'];
            $oficina = $_POST['oficina'];
            $descripcion = $_POST['descripcion'];
            $estado = $_POST['estado'];
            
            conectar();
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_CONTRATOS SET
                    ID_OPERADOR = $idOperador,
                    NUMERO_CONTRATO = '$numero',
                    ORGANIZACION = '$organizacion',
                    OFICINA = '$oficina',
                    DESCRIPCION = '$descripcion',
                    ESTADO = '$estado'
                    WHERE ID_CONTRATO = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Contrato actualizado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al actualizar el contrato'));
            }
        }
        break;
    
    case 'eliminar_contrato':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "DELETE FROM T_SERVICIOS_SISTEMAS_CONTRATOS WHERE ID_CONTRATO = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Contrato eliminado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al eliminar. Puede tener ciclos o facturas asociadas.'));
            }
        }
        break;
    
    // ==================== CICLOS ====================
    case 'listar_ciclos':
        {
            conectar();
            $sql = "SELECT 
                        ci.ID_CICLO,
                        ci.ID_CONTRATO,
                        CONCAT(o.NOMBRE_SERVICIO, ' - ', c.NUMERO_CONTRATO) AS CONTRATO,
                        ci.ORGANIZACION,
                        ci.NOMBRE_SERVICIO,
                        ci.DIA_INICIO_FACTURA,
                        ci.DIA_FIN_FACTURA,
                        ci.ESTADO,
                        CONVERT(VARCHAR, ci.FECHA_CREACION, 23) AS FECHA_CREACION
                    FROM T_SERVICIOS_SISTEMAS_CICLOS ci
                    INNER JOIN T_SERVICIOS_SISTEMAS_CONTRATOS c ON ci.ID_CONTRATO = c.ID_CONTRATO
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    ORDER BY o.NOMBRE_SERVICIO, c.NUMERO_CONTRATO, ci.NOMBRE_SERVICIO";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'listar_ciclos_por_contrato':
        {
            $idContrato = $_POST['idContrato'];
            conectar();
            $sql = "SELECT 
                        ID_CICLO,
                        NOMBRE_SERVICIO
                    FROM T_SERVICIOS_SISTEMAS_CICLOS
                    WHERE ID_CONTRATO = $idContrato AND ESTADO = 'A'
                    ORDER BY NOMBRE_SERVICIO";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'obtener_ciclo':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "SELECT 
                        ID_CICLO,
                        ID_CONTRATO,
                        ORGANIZACION,
                        NOMBRE_SERVICIO,
                        DIA_INICIO_FACTURA,
                        DIA_FIN_FACTURA,
                        ESTADO
                    FROM T_SERVICIOS_SISTEMAS_CICLOS
                    WHERE ID_CICLO = $id";
            $resultado = GenerarArraySimple($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'guardar_ciclo':
        {
            $idContrato = $_POST['idContrato'];
            $organizacion = $_POST['organizacion'];
            $nombreServicio = $_POST['nombreServicio'];
            $diaInicio = $_POST['diaInicio'];
            $diaFin = $_POST['diaFin'];
            $estado = $_POST['estado'];
            
            conectar();
            $sql = "INSERT INTO T_SERVICIOS_SISTEMAS_CICLOS 
                    (ID_CONTRATO, ORGANIZACION, NOMBRE_SERVICIO, DIA_INICIO_FACTURA, DIA_FIN_FACTURA, ESTADO, FECHA_CREACION)
                    VALUES ($idContrato, '$organizacion', '$nombreServicio', $diaInicio, $diaFin, '$estado', GETDATE())";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Ciclo guardado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al guardar el ciclo'));
            }
        }
        break;
    
    case 'actualizar_ciclo':
        {
            $id = $_POST['id'];
            $idContrato = $_POST['idContrato'];
            $organizacion = $_POST['organizacion'];
            $nombreServicio = $_POST['nombreServicio'];
            $diaInicio = $_POST['diaInicio'];
            $diaFin = $_POST['diaFin'];
            $estado = $_POST['estado'];
            
            conectar();
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_CICLOS SET
                    ID_CONTRATO = $idContrato,
                    ORGANIZACION = '$organizacion',
                    NOMBRE_SERVICIO = '$nombreServicio',
                    DIA_INICIO_FACTURA = $diaInicio,
                    DIA_FIN_FACTURA = $diaFin,
                    ESTADO = '$estado'
                    WHERE ID_CICLO = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Ciclo actualizado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al actualizar el ciclo'));
            }
        }
        break;
    
    case 'eliminar_ciclo':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "DELETE FROM T_SERVICIOS_SISTEMAS_CICLOS WHERE ID_CICLO = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Ciclo eliminado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al eliminar. Puede tener facturas asociadas.'));
            }
        }
        break;
    
    // ==================== FACTURAS ====================
    case 'listar_facturas':
        {
            $anio = isset($_POST['anio']) ? intval($_POST['anio']) : 0;
            $mes = isset($_POST['mes']) ? intval($_POST['mes']) : 0;
            $desde = isset($_POST['desde']) ? $_POST['desde'] : '';
            $hasta = isset($_POST['hasta']) ? $_POST['hasta'] : '';
            $estado = isset($_POST['estado']) ? $_POST['estado'] : '';

            $estado = strtoupper(trim((string)$estado));
            if(!in_array($estado, array('R','A','C','P'))) {
                $estado = '';
            }

            conectar();
            $sql = "SELECT 
                        f.ID_FACTURA,
                        f.ID_CONTRATO,
                        CONCAT(o.NOMBRE_SERVICIO, ' - ', c.NUMERO_CONTRATO) AS CONTRATO,
                        f.ID_CICLO,
                        ISNULL(ci.NOMBRE_SERVICIO, 'N/A') AS CICLO,
                        f.NUMERO_FACTURA,
                        f.NUMERO_PRELIMINAR_SAP,
                        f.DESCRIPCION,
                        CONVERT(VARCHAR, f.FECHA_FACTURA, 23) AS FECHA_FACTURA,
                        CONVERT(VARCHAR, f.FECHA_VENCIMIENTO, 23) AS FECHA_VENCIMIENTO,
                        f.USUARIO_CREO,
                        CONVERT(VARCHAR, f.FECHA_CREO, 120) AS FECHA_CREO,
                        f.USUARIO_APROBO,
                        f.DESCRIPCION_APROBO,
                        CONVERT(VARCHAR, f.FECHA_APROBO, 120) AS FECHA_APROBO,
                        f.USUARIO_CAUSO,
                        CONVERT(VARCHAR, f.FECHA_CAUSO, 120) AS FECHA_CAUSO,
                        f.USUARIO_PAGO,
                        CONVERT(VARCHAR, f.FECHA_PAGO, 120) AS FECHA_PAGO,
                        f.RUTA_FACTURA,
                        f.RUTA_SOPORTE_PAGO,
                        f.ESTADO
                    FROM T_SERVICIOS_SISTEMAS_FACTURAS f
                    INNER JOIN T_SERVICIOS_SISTEMAS_CONTRATOS c ON f.ID_CONTRATO = c.ID_CONTRATO
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    LEFT JOIN T_SERVICIOS_SISTEMAS_CICLOS ci ON f.ID_CICLO = ci.ID_CICLO";

            $where = array();
            if(!empty($estado)) {
                $where[] = "f.ESTADO = '$estado'";
            }

            if(!empty($desde) || !empty($hasta)) {
                if(!empty($desde)) {
                    $desde = str_replace("'", "''", $desde);
                    $where[] = "CAST(f.FECHA_FACTURA AS DATE) >= '$desde'";
                }
                if(!empty($hasta)) {
                    $hasta = str_replace("'", "''", $hasta);
                    $where[] = "CAST(f.FECHA_FACTURA AS DATE) <= '$hasta'";
                }
            } else if($anio > 0 && $mes > 0) {
                $where[] = "YEAR(f.FECHA_FACTURA) = $anio";
                $where[] = "MONTH(f.FECHA_FACTURA) = $mes";
            }

            if(count($where) > 0) {
                $sql .= " WHERE " . implode(" AND ", $where);
            }

            $sql .= " ORDER BY f.FECHA_FACTURA DESC";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;

    case 'listar_facturas_pendientes':
        {
            $desde = isset($_POST['desde']) ? $_POST['desde'] : '';
            $hasta = isset($_POST['hasta']) ? $_POST['hasta'] : '';

            conectar();
            $sql = "SELECT 
                        f.ID_FACTURA,
                        CONCAT(o.NOMBRE_SERVICIO, ' - ', c.NUMERO_CONTRATO) AS CONTRATO,
                        ISNULL(ci.NOMBRE_SERVICIO, 'N/A') AS CICLO,
                        f.NUMERO_FACTURA,
                        CONVERT(VARCHAR, f.FECHA_FACTURA, 23) AS FECHA_FACTURA,
                        CONVERT(VARCHAR, f.FECHA_VENCIMIENTO, 23) AS FECHA_VENCIMIENTO,
                        f.ESTADO
                    FROM T_SERVICIOS_SISTEMAS_FACTURAS f
                    INNER JOIN T_SERVICIOS_SISTEMAS_CONTRATOS c ON f.ID_CONTRATO = c.ID_CONTRATO
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    LEFT JOIN T_SERVICIOS_SISTEMAS_CICLOS ci ON f.ID_CICLO = ci.ID_CICLO
                    WHERE f.ESTADO IN ('R','A','C')";

            if(!empty($desde)) {
                $sql .= " AND f.FECHA_FACTURA >= '$desde'";
            }
            if(!empty($hasta)) {
                $sql .= " AND f.FECHA_FACTURA <= '$hasta'";
            }

            $sql .= " ORDER BY f.FECHA_FACTURA DESC";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;

    case 'listar_alertas_facturas':
        {
            // Solo SISTEMAS
            $rol = obtenerRolUsuarioActual();
            if(strtoupper(trim((string)$rol)) !== 'SISTEMAS') {
                echo json_encode(array());
                break;
            }

            $anio = isset($_POST['anio']) ? intval($_POST['anio']) : 0;
            $mes = isset($_POST['mes']) ? intval($_POST['mes']) : 0;

            conectar();

            // Default: mes actual + mes anterior. Si viene anio/mes: solo ese mes.
            $sql = "DECLARE @hoy DATE = CAST(GETDATE() AS DATE);

                    DECLARE @anioSel INT = " . ($anio > 0 ? $anio : 0) . ";
                    DECLARE @mesSel INT = " . ($mes > 0 ? $mes : 0) . ";

                    ;WITH Periodos AS (
                        SELECT YEAR(@hoy) AS ANIO, MONTH(@hoy) AS MES
                        WHERE (@anioSel = 0 OR @mesSel = 0)
                        UNION ALL
                        SELECT YEAR(DATEADD(MONTH,-1,@hoy)) AS ANIO, MONTH(DATEADD(MONTH,-1,@hoy)) AS MES
                        WHERE (@anioSel = 0 OR @mesSel = 0)
                        UNION ALL
                        SELECT @anioSel AS ANIO, @mesSel AS MES
                        WHERE (@anioSel > 0 AND @mesSel > 0)
                    )
                    SELECT
                        ci.ID_CICLO,
                        c.ID_CONTRATO,
                        CONCAT(o.NOMBRE_SERVICIO, ' - ', c.NUMERO_CONTRATO) AS CONTRATO,
                        ci.NOMBRE_SERVICIO AS CICLO,
                        CONVERT(VARCHAR, calc.FECHA_INICIO, 23) AS FECHA_INICIO,
                        CONVERT(VARCHAR, calc.FECHA_FIN, 23) AS FECHA_FIN,
                        CONVERT(VARCHAR, ISNULL(fact.FECHA_VENCIMIENTO, calc.FECHA_FIN), 23) AS FECHA_VENCIMIENTO,
                        CASE WHEN fact.ID_FACTURA IS NOT NULL AND fact.ESTADO <> 'P' THEN 'REGISTRADA' ELSE calc.ESTADO_ALERTA END AS ESTADO_ALERTA
                    FROM Periodos p
                    INNER JOIN T_SERVICIOS_SISTEMAS_CICLOS ci ON 1=1
                    INNER JOIN T_SERVICIOS_SISTEMAS_CONTRATOS c ON ci.ID_CONTRATO = c.ID_CONTRATO
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    CROSS APPLY (
                        SELECT DAY(EOMONTH(DATEFROMPARTS(p.ANIO, p.MES, 1))) AS ULTIMO_DIA
                    ) ud
                    CROSS APPLY (
                        SELECT
                            CASE
                                WHEN ci.DIA_INICIO_FACTURA > ud.ULTIMO_DIA THEN DATEFROMPARTS(p.ANIO, p.MES, ud.ULTIMO_DIA)
                                ELSE DATEFROMPARTS(p.ANIO, p.MES, ci.DIA_INICIO_FACTURA)
                            END AS FECHA_INICIO_BASE,
                            CASE
                                WHEN ci.DIA_FIN_FACTURA > ud.ULTIMO_DIA THEN DATEFROMPARTS(p.ANIO, p.MES, ud.ULTIMO_DIA)
                                ELSE DATEFROMPARTS(p.ANIO, p.MES, ci.DIA_FIN_FACTURA)
                            END AS FECHA_FIN_BASE
                    ) base
                    CROSS APPLY (
                        SELECT
                            base.FECHA_INICIO_BASE AS FECHA_INICIO,
                            CASE
                                WHEN base.FECHA_FIN_BASE < base.FECHA_INICIO_BASE THEN DATEADD(MONTH, 1, base.FECHA_FIN_BASE)
                                ELSE base.FECHA_FIN_BASE
                            END AS FECHA_FIN
                    ) rango
                    CROSS APPLY (
                        SELECT
                            CASE
                                WHEN @hoy < rango.FECHA_INICIO THEN 'POR_LLEGAR'
                                WHEN @hoy <= DATEADD(DAY, 1, rango.FECHA_FIN) THEN 'EN_RANGO'
                                ELSE 'ATRASADA'
                            END AS ESTADO_ALERTA,
                            rango.FECHA_INICIO,
                            rango.FECHA_FIN
                    ) calc
                    OUTER APPLY (
                        SELECT TOP 1 f.ID_FACTURA, f.ESTADO, f.FECHA_VENCIMIENTO
                        FROM T_SERVICIOS_SISTEMAS_FACTURAS f
                        WHERE f.ID_CICLO = ci.ID_CICLO
                          AND CAST(f.FECHA_FACTURA AS DATE) >= calc.FECHA_INICIO
                          AND CAST(f.FECHA_FACTURA AS DATE) <= DATEADD(DAY, 1, calc.FECHA_FIN)
                        ORDER BY f.FECHA_FACTURA DESC
                    ) fact
                    WHERE ci.ESTADO = 'A'
                      AND @hoy >= DATEADD(DAY, -2, calc.FECHA_INICIO)
                      AND (fact.ID_FACTURA IS NULL OR fact.ESTADO <> 'P')
                    ORDER BY p.ANIO DESC, p.MES DESC, calc.ESTADO_ALERTA DESC, calc.FECHA_INICIO ASC;";

            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'obtener_factura':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "SELECT 
                        f.ID_FACTURA,
                        f.ID_CONTRATO,
                        CONCAT(o.NOMBRE_SERVICIO, ' - ', c.NUMERO_CONTRATO) AS CONTRATO,
                        f.ID_CICLO,
                        ISNULL(ci.NOMBRE_SERVICIO, 'N/A') AS CICLO,
                        f.NUMERO_FACTURA,
                        f.NUMERO_PRELIMINAR_SAP,
                        f.DESCRIPCION,
                        CONVERT(VARCHAR, f.FECHA_FACTURA, 23) AS FECHA_FACTURA,
                        CONVERT(VARCHAR, f.FECHA_VENCIMIENTO, 23) AS FECHA_VENCIMIENTO,
                        f.USUARIO_CREO,
                        CONVERT(VARCHAR, f.FECHA_CREO, 120) AS FECHA_CREO,
                        f.USUARIO_APROBO,
                        f.DESCRIPCION_APROBO,
                        CONVERT(VARCHAR, f.FECHA_APROBO, 120) AS FECHA_APROBO,
                        f.USUARIO_CAUSO,
                        CONVERT(VARCHAR, f.FECHA_CAUSO, 120) AS FECHA_CAUSO,
                        f.USUARIO_PAGO,
                        CONVERT(VARCHAR, f.FECHA_PAGO, 120) AS FECHA_PAGO,
                        f.RUTA_FACTURA,
                        f.RUTA_SOPORTE_PAGO,
                        f.ESTADO
                    FROM T_SERVICIOS_SISTEMAS_FACTURAS f
                    INNER JOIN T_SERVICIOS_SISTEMAS_CONTRATOS c ON f.ID_CONTRATO = c.ID_CONTRATO
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    LEFT JOIN T_SERVICIOS_SISTEMAS_CICLOS ci ON f.ID_CICLO = ci.ID_CICLO
                    WHERE f.ID_FACTURA = $id";
            $resultado = GenerarArraySimple($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'guardar_factura':
        {
            $idContrato = $_POST['idContrato'];
            $idCiclo = isset($_POST['idCiclo']) && !empty($_POST['idCiclo']) ? $_POST['idCiclo'] : 'NULL';
            $numeroFactura = $_POST['numeroFactura'];
            $numeroPreliminarSap = isset($_POST['numeroPreliminarSap']) ? $_POST['numeroPreliminarSap'] : '';
            $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
            $fechaFactura = $_POST['fechaFactura'];
            $fechaVencimiento = $_POST['fechaVencimiento'];
            $rutaFactura = isset($_POST['rutaFactura']) ? $_POST['rutaFactura'] : '';
            $estado = 'R';
            $usuarioCreo = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : 'SISTEMA';
            
            conectar();
            $sql = "INSERT INTO T_SERVICIOS_SISTEMAS_FACTURAS 
                    (ID_CONTRATO, ID_CICLO, NUMERO_FACTURA, NUMERO_PRELIMINAR_SAP, DESCRIPCION, FECHA_FACTURA, FECHA_VENCIMIENTO, RUTA_FACTURA, ESTADO, USUARIO_CREO, FECHA_CREO)
                    VALUES ($idContrato, $idCiclo, '$numeroFactura', '$numeroPreliminarSap', '$descripcion', '$fechaFactura', '$fechaVencimiento', '$rutaFactura', '$estado', '$usuarioCreo', GETDATE())";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Factura guardada correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al guardar la factura'));
            }
        }
        break;
    
    case 'actualizar_factura':
        {
            $id = $_POST['id'];
            $idContrato = $_POST['idContrato'];
            $idCiclo = isset($_POST['idCiclo']) && !empty($_POST['idCiclo']) ? $_POST['idCiclo'] : 'NULL';
            $numeroFactura = $_POST['numeroFactura'];
            $numeroPreliminarSap = isset($_POST['numeroPreliminarSap']) ? $_POST['numeroPreliminarSap'] : '';
            $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
            $fechaFactura = $_POST['fechaFactura'];
            $fechaVencimiento = $_POST['fechaVencimiento'];
            $rutaFactura = isset($_POST['rutaFactura']) ? $_POST['rutaFactura'] : '';
            
            conectar();
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_FACTURAS SET
                    ID_CONTRATO = $idContrato,
                    ID_CICLO = $idCiclo,
                    NUMERO_FACTURA = '$numeroFactura',
                    NUMERO_PRELIMINAR_SAP = '$numeroPreliminarSap',
                    DESCRIPCION = '$descripcion',
                    FECHA_FACTURA = '$fechaFactura',
                    FECHA_VENCIMIENTO = '$fechaVencimiento'";
            
            if(!empty($rutaFactura)){
                $sql .= ", RUTA_FACTURA = '$rutaFactura'";
            }
            
            $sql .= " WHERE ID_FACTURA = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Factura actualizada correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al actualizar la factura'));
            }
        }
        break;
    
    case 'eliminar_factura':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "DELETE FROM T_SERVICIOS_SISTEMAS_FACTURAS WHERE ID_FACTURA = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Factura eliminada correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al eliminar la factura'));
            }
        }
        break;
    
    case 'aprobar_factura':
        {
            $id = $_POST['id'];
            $descripcionAprobo = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
            $usuarioAprobo = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : 'SISTEMA';

            $rol = obtenerRolUsuarioActual();
            if(!rolPuede($rol, 'APROBAR')) {
                echo json_encode(array('status' => 'error', 'message' => 'No tiene permisos para aprobar facturas'));
                break;
            }
            
            conectar();
            $row = GenerarArraySimple("SELECT ESTADO FROM T_SERVICIOS_SISTEMAS_FACTURAS WHERE ID_FACTURA = $id", '');
            if(!isset($row['ESTADO']) || $row['ESTADO'] !== 'R') {
                echo json_encode(array('status' => 'error', 'message' => 'Solo se puede aprobar una factura en estado Preliminar'));
                break;
            }
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_FACTURAS SET
                    ESTADO = 'A',
                    USUARIO_APROBO = '$usuarioAprobo',
                    DESCRIPCION_APROBO = '$descripcionAprobo',
                    FECHA_APROBO = GETDATE()
                    WHERE ID_FACTURA = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Factura aprobada correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al aprobar la factura'));
            }
        }
        break;
    
    case 'causar_factura':
        {
            $id = $_POST['id'];
            $usuarioCauso = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : 'SISTEMA';

            $rol = obtenerRolUsuarioActual();
            if(!rolPuede($rol, 'CAUSAR')) {
                echo json_encode(array('status' => 'error', 'message' => 'No tiene permisos para causar facturas'));
                break;
            }
            
            conectar();
            $row = GenerarArraySimple("SELECT ESTADO FROM T_SERVICIOS_SISTEMAS_FACTURAS WHERE ID_FACTURA = $id", '');
            if(!isset($row['ESTADO']) || $row['ESTADO'] !== 'A') {
                echo json_encode(array('status' => 'error', 'message' => 'Solo se puede causar una factura en estado Aprobada'));
                break;
            }
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_FACTURAS SET
                    ESTADO = 'C',
                    USUARIO_CAUSO = '$usuarioCauso',
                    FECHA_CAUSO = GETDATE()
                    WHERE ID_FACTURA = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Factura causada correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al causar la factura'));
            }
        }
        break;
    
    case 'pagar_factura':
        {
            $id = $_POST['id'];
            $usuarioPago = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : 'SISTEMA';
            $rutaSoportePago = isset($_POST['rutaSoportePago']) ? $_POST['rutaSoportePago'] : '';

            $rol = obtenerRolUsuarioActual();
            if(!rolPuede($rol, 'PAGAR')) {
                echo json_encode(array('status' => 'error', 'message' => 'No tiene permisos para registrar pagos'));
                break;
            }

            if(empty($rutaSoportePago)) {
                echo json_encode(array('status' => 'error', 'message' => 'Debe adjuntar el soporte de pago (PDF)'));
                break;
            }
            
            conectar();
            $row = GenerarArraySimple("SELECT ESTADO FROM T_SERVICIOS_SISTEMAS_FACTURAS WHERE ID_FACTURA = $id", '');
            if(!isset($row['ESTADO']) || $row['ESTADO'] !== 'C') {
                echo json_encode(array('status' => 'error', 'message' => 'Solo se puede pagar una factura en estado Causada'));
                break;
            }
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_FACTURAS SET
                    ESTADO = 'P',
                    USUARIO_PAGO = '$usuarioPago',
                    FECHA_PAGO = GETDATE(),
                    RUTA_SOPORTE_PAGO = '$rutaSoportePago'
                    WHERE ID_FACTURA = $id";
            $resultado = mssql_query($sql);
            
            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Pago registrado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al registrar el pago'));
            }
        }
        break;

    // ==================== USUARIOS ====================
    case 'listar_usuarios_sistemas':
        {
            conectar();
            $sql = "SELECT
                        u.ID_USUARIO,
                        u.USUARIO,
                        tu.nombres AS NOMBRES,
                        tu.apellidos AS APELLIDOS,
                        u.CORREO,
                        u.ROL,
                        u.ORGANIZACION,
                        u.OFICINA,
                        u.ESTADO,
                        CONVERT(VARCHAR, u.FECHA_CREACION, 23) AS FECHA_CREACION
                    FROM T_SERVICIOS_SISTEMAS_USUARIOS u
                    LEFT JOIN t_usuarios tu ON tu.login = u.USUARIO
                    ORDER BY u.ID_USUARIO DESC";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;

    case 'buscar_usuarios_base':
        {
            $term = isset($_POST['term']) ? $_POST['term'] : '';
            $term = str_replace("'", "''", $term);

            conectar();
            $sql = "SELECT TOP 5
                        id,
                        login AS usuario,
                        nombres,
                        apellidos
                    FROM t_usuarios
                    WHERE login LIKE '%" . $term . "%' OR nombres LIKE '%" . $term . "%' OR apellidos LIKE '%" . $term . "%'
                    ORDER BY login";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;

    case 'obtener_usuario_sistema':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "SELECT
                        u.ID_USUARIO,
                        u.USUARIO,
                        tu.nombres AS NOMBRES,
                        tu.apellidos AS APELLIDOS,
                        u.CORREO,
                        u.ROL,
                        u.ORGANIZACION,
                        u.OFICINA,
                        u.ESTADO
                    FROM T_SERVICIOS_SISTEMAS_USUARIOS u
                    LEFT JOIN t_usuarios tu ON tu.login = u.USUARIO
                    WHERE u.ID_USUARIO = $id";
            $resultado = GenerarArraySimple($sql, '');
            echo json_encode($resultado);
        }
        break;

    case 'guardar_usuario_sistema':
        {
            $usuario = $_POST['usuario'];
            $correo = $_POST['correo'];
            $rol = $_POST['rol'];
            $organizacion = $_POST['organizacion'];
            $oficina = $_POST['oficina'];
            $estado = $_POST['estado'];

            $usuario = str_replace("'", "''", $usuario);
            $correo = str_replace("'", "''", $correo);
            $rol = str_replace("'", "''", $rol);
            $organizacion = str_replace("'", "''", $organizacion);
            $oficina = str_replace("'", "''", $oficina);

            conectar();
            $sqlCheck = "SELECT ID_USUARIO FROM T_SERVICIOS_SISTEMAS_USUARIOS WHERE USUARIO = '$usuario'";
            $existe = GenerarArray($sqlCheck, '');

            if(!empty($existe)){
                echo json_encode(array('status' => 'error', 'message' => 'El usuario ya existe en Servicios Sistemas'));
                break;
            }

            $sql = "INSERT INTO T_SERVICIOS_SISTEMAS_USUARIOS
                    (USUARIO, CORREO, ROL, ORGANIZACION, OFICINA, ESTADO, FECHA_CREACION)
                    VALUES ('$usuario', '$correo', '$rol', '$organizacion', '$oficina', '$estado', GETDATE())";
            $resultado = mssql_query($sql);

            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Usuario guardado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al guardar el usuario'));
            }
        }
        break;

    case 'actualizar_usuario_sistema':
        {
            $id = $_POST['id'];
            $usuario = $_POST['usuario'];
            $correo = $_POST['correo'];
            $rol = $_POST['rol'];
            $organizacion = $_POST['organizacion'];
            $oficina = $_POST['oficina'];
            $estado = $_POST['estado'];

            $usuario = str_replace("'", "''", $usuario);
            $correo = str_replace("'", "''", $correo);
            $rol = str_replace("'", "''", $rol);
            $organizacion = str_replace("'", "''", $organizacion);
            $oficina = str_replace("'", "''", $oficina);

            conectar();
            $sql = "UPDATE T_SERVICIOS_SISTEMAS_USUARIOS SET
                        USUARIO = '$usuario',
                        CORREO = '$correo',
                        ROL = '$rol',
                        ORGANIZACION = '$organizacion',
                        OFICINA = '$oficina',
                        ESTADO = '$estado'
                    WHERE ID_USUARIO = $id";
            $resultado = mssql_query($sql);

            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Usuario actualizado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al actualizar el usuario'));
            }
        }
        break;

    case 'eliminar_usuario_sistema':
        {
            $id = $_POST['id'];
            conectar();
            $sql = "DELETE FROM T_SERVICIOS_SISTEMAS_USUARIOS WHERE ID_USUARIO = $id";
            $resultado = mssql_query($sql);

            if($resultado){
                echo json_encode(array('status' => 'success', 'message' => 'Usuario eliminado correctamente'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Error al eliminar el usuario'));
            }
        }
        break;
    
    // ==================== COMBOS ====================
    case 'combo_operadores':
        {
            conectar();
            $sql = "SELECT ID_SERVICIO, NOMBRE_SERVICIO 
                    FROM T_SERVICIOS_SISTEMAS_OPERADOR 
                    WHERE ESTADO = 'A' 
                    ORDER BY NOMBRE_SERVICIO";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    case 'combo_contratos':
        {
            conectar();
            $sql = "SELECT 
                        c.ID_CONTRATO, 
                        CONCAT(o.NOMBRE_SERVICIO, ' - ', c.NUMERO_CONTRATO) AS DESCRIPCION
                    FROM T_SERVICIOS_SISTEMAS_CONTRATOS c
                    INNER JOIN T_SERVICIOS_SISTEMAS_OPERADOR o ON c.ID_OPERADOR = o.ID_SERVICIO
                    WHERE c.ESTADO = 'A' 
                    ORDER BY o.NOMBRE_SERVICIO, c.NUMERO_CONTRATO";
            $resultado = GenerarArray($sql, '');
            echo json_encode($resultado);
        }
        break;
    
    // ==================== SUBIR ARCHIVOS ====================
    case 'subir_archivo':
        {
            $tipo = $_POST['tipo']; // factura o soporte
            $numeroFactura = isset($_POST['numeroFactura']) ? $_POST['numeroFactura'] : '';
            $response = array('status' => 'error', 'message' => 'Error al subir archivo', 'ruta' => '');
            
            if(isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0){
                $archivo = $_FILES['archivo'];
                $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                
                if($extension == 'pdf'){
                    // Crear carpeta si no existe
                    $carpetaDestino = dirname(__FILE__) . '/../uploads/servicios_sistemas/';
                    if(!is_dir($carpetaDestino)){
                        mkdir($carpetaDestino, 0777, true);
                    }
                    
                    // Limpiar número de factura para nombre de archivo
                    $numeroLimpio = preg_replace('/[^a-zA-Z0-9_-]/', '_', $numeroFactura);
                    
                    // Nombre del archivo: factura-numero_factura.pdf o soporte-numero_factura.pdf
                    if($tipo == 'factura'){
                        $nombreArchivo = 'factura-' . $numeroLimpio . '.pdf';
                    } else {
                        $nombreArchivo = 'soporte-' . $numeroLimpio . '.pdf';
                    }
                    
                    $rutaDestino = $carpetaDestino . $nombreArchivo;
                    $rutaRelativa = '../uploads/servicios_sistemas/' . $nombreArchivo;
                    
                    // Mover archivo subido
                    if(move_uploaded_file($archivo['tmp_name'], $rutaDestino)){
                        $response = array('status' => 'success', 'message' => 'Archivo subido correctamente', 'ruta' => $rutaRelativa);
                    } else {
                        $response['message'] = 'Error al mover el archivo';
                    }
                } else {
                    $response['message'] = 'Solo se permiten archivos PDF';
                }
            }
            
            echo json_encode($response);
        }
        break;
}
?>