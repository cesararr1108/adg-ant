<?php
include('funciones.php');
session_start();
conectar();

switch ($_POST['op']) {
    case 'I_DATOS_CONSULTA':
        $nombreDirectorTecnico = utf8_decode($_POST['nombreDirectorTecnico']);
        $nombreLaboratorio = utf8_decode($_POST['nombreLaboratorio']);
        $numeroExpediente = $_POST['numeroExpediente'];
        $fechaVencimiento = date('Y-m-d', strtotime($_POST['fechaVencimiento']));
        $numeroSanitario = $_POST['numeroSanitario'];
        $codigoMaterial = $_POST['codigoMaterial'];
        $nombreProducto = utf8_decode($_POST['nombreProducto']);
        $estadoRegistro = $_POST['estadoRegistro'];
        $fechaConsulta = date('Y-m-d', strtotime($_POST['fechaConsulta']));
        $tipoConsulta = $_POST['tipoConsulta'];
        $loteProducto = $_POST['loteProducto'];
        $comentario = utf8_decode($_POST['comentario']);
        $codigoEAN = $_POST['codigoEAN'];
        $empresa = $_POST['empresa'];
        $sede = $_POST['sede'];

        $query = "INSERT INTO T_REGISTROS_INVIMA (ORGANIZACION, OFICINA, CODIGO_MATERIAL, CODIGO_EAN, NOMBRE_MATERIAL, LOTE_MATERIAL, LABORATORIO, DIRECTOR_TECNICO, TIPO_CONSULTA, FECHA_CONSULTA, NUMERO_SANITARIO, NUMERO_EXPEDIENTE, FECHA_VENCIMEINTO, ESTADO_REGISTRO, COMENTARIO)
        VALUES ('$empresa', '$sede', '$codigoMaterial', '$codigoEAN', '$nombreProducto', '$loteProducto', '$nombreLaboratorio', '$nombreDirectorTecnico', '$tipoConsulta', '$fechaConsulta', '$numeroSanitario', '$numeroExpediente', '$fechaVencimiento', '$estadoRegistro', '$comentario');
        SELECT SCOPE_IDENTITY() AS ID_INSERTADO;";

        $resultado = mssql_query($query);

        if ($resultado) {
            $fila = mssql_fetch_assoc($resultado);
            echo json_encode(['ok' => true, 'msg' => 'Consulta guardada exitosamente', 'idConsulta' => $fila['ID_INSERTADO']]);
        } else {
            echo json_encode(['ok' => false, 'msg' => "Error al guardar la consulta"]);
        }
        break;

    case 'U_ADJUNTOS':
        $idConsulta = intval($_POST['idConsulta']);
        $nombreArchivo = $_POST['nombre'];

        $query = "UPDATE T_REGISTROS_INVIMA SET ADJUNTO = '$nombreArchivo' WHERE ID = $idConsulta;";

        $resultado = mssql_query($query);

        if ($resultado) echo json_encode(['ok' => true, 'msg' => 'Adjunto actualizado exitosamente']);
        else echo json_encode(['ok' => false, 'msg' => "Error al actualizar el adjunto"]);
        break;

    case 'G_DATOS_CONSULTA':
        $organizacion = $_POST['organizacion'];

        $query = "SELECT
            ID,
            
            CASE WHEN ORGANIZACION = '2000' 
            THEN 'ROMA' ELSE 'MULTIDROGAS' END
            AS ORGANIZACION,

            CASE WHEN OFICINA = '2100' THEN 'MEDELLIN'
                WHEN OFICINA = '2200' THEN 'BOGOTA'
                WHEN OFICINA = '2300' THEN 'CALI'
                WHEN OFICINA = '2400' THEN 'BARRANQUILLA'
                WHEN OFICINA = '1100' THEN 'MONTERIA'
                ELSE 'CARTAGENA' END AS OFICINA,

                CODIGO_MATERIAL,
                CODIGO_EAN,

            --CASE WHEN CODIGO_MATERIAL = '' THEN CODIGO_EAN
                --ELSE CODIGO_MATERIAL END AS CODIGO_MATERIAL,

            NOMBRE_MATERIAL,
            LOTE_MATERIAL,
            LABORATORIO,
            DIRECTOR_TECNICO,

            CASE WHEN TIPO_CONSULTA = '1' THEN 'PRODUCTOS NUEVOS'
                ELSE 'SEGUIMIENTO A PRODUCTOS EXISTENTES' END
                AS TIPO_CONSULTA,

            FECHA_CONSULTA,
            NUMERO_SANITARIO,
            NUMERO_EXPEDIENTE,
            FECHA_VENCIMEINTO,

            CASE WHEN ESTADO_REGISTRO = '1' THEN 'VIGENTE'
                WHEN ESTADO_REGISTRO = '2' THEN 'NO VIGENTE'
                WHEN ESTADO_REGISTRO = '3' THEN 'EN TRAMITE DE RENOVACION'
                WHEN ESTADO_REGISTRO = '4' THEN 'VENCIDO'
                ELSE 'OTRO' END AS ESTADO_REGISTRO,

            ADJUNTO,
            COMENTARIO

        FROM T_REGISTROS_INVIMA
        WHERE ORGANIZACION = '$organizacion'
        ORDER BY FECHA_CONSULTA ASC";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case 'G_MATERIAL':
        $codigoMaterial = $_POST['codigo'];

        $query = "SELECT TOP 10 
            M.CODIGO_MATERIAL, 
            M.DESCRIPCION AS NOMBRE_MATERIAL,
            G.DESCRIPCION1
        FROM T_MATERIALES M
        INNER JOIN T_GRUPOS_ARTICULOS G
            ON M.GRUPO_ARTICULOS = G.GRUPO_ARTICULO
        WHERE M.CODIGO_MATERIAL LIKE '$codigoMaterial%'";

        $resultado = GenerarArray($query, "");

        if ($resultado) {
            $codigosMaterial = array();
            foreach ($resultado as $material) {
                $codigosMaterial[] = "'" . trim($material['CODIGO_MATERIAL']) . "'";
            }

            $queryEan = "SELECT
                    LTRIM(T.MATNR, '0') AS CODIGO_MATERIAL,
                    T.CUM AS NUMERO_SANITARIO
                FROM ZTMM_EAN T
                WHERE LTRIM(T.MATNR, '0') IN (" . implode(',', $codigosMaterial) . ")
                  AND T.UM = 'UN'";

            $resultadoEan = generarArrayHana($queryEan, 0);

            $numSanitarioPorMaterial = array();
            if ($resultadoEan) {
                foreach ($resultadoEan as $item) {
                    $numSanitarioPorMaterial[trim($item['CODIGO_MATERIAL'])] = trim($item['NUMERO_SANITARIO']);
                }
            }

            foreach ($resultado as &$material) {
                $codigoMat = trim($material['CODIGO_MATERIAL']);
                $material['NUMERO_SANITARIO'] = isset($numSanitarioPorMaterial[$codigoMat]) ? $numSanitarioPorMaterial[$codigoMat] : '';
            }
            unset($material);

            echo json_encode(['ok' => true, 'data' => $resultado]);
        } else {
            echo json_encode(['ok' => false, 'data' => []]);
        }
        break;

    case 'G_EAN':
        $ean = $_POST['ean'];

        $queryEan = "SELECT TOP 10
                LTRIM(T.MATNR, '0') AS CODIGO_MATERIAL,
                T.EAN11 AS CODIGO_EAN,
                T.CUM AS NUMERO_SANITARIO
            FROM ZTMM_EAN T
            WHERE T.EAN11 LIKE '$ean%'
              AND T.UM = 'UN'";

        $resultadoEan = generarArrayHana($queryEan, 0);

        $datos = array();

        if ($resultadoEan) {
            $codigosMaterial = array();
            $eanPorMaterial = array();
            $numSanitarioPorMaterial = array();

            foreach ($resultadoEan as $item) {
                $codigoMat = trim($item['CODIGO_MATERIAL']);
                $codigosMaterial[] = "'" . $codigoMat . "'";
                $eanPorMaterial[$codigoMat] = trim($item['CODIGO_EAN']);
                $numSanitarioPorMaterial[$codigoMat] = trim($item['NUMERO_SANITARIO']);
            }

            $queryMaterial = "SELECT 
                    M.CODIGO_MATERIAL, 
                    M.DESCRIPCION AS NOMBRE_MATERIAL,
                    G.DESCRIPCION1
                FROM T_MATERIALES M
                INNER JOIN T_GRUPOS_ARTICULOS G
                    ON M.GRUPO_ARTICULOS = G.GRUPO_ARTICULO
                WHERE M.CODIGO_MATERIAL IN (" . implode(',', $codigosMaterial) . ")";

            $resultadoMaterial = GenerarArray($queryMaterial, "");

            if ($resultadoMaterial) {
                foreach ($resultadoMaterial as $material) {
                    $codigoMat = trim($material['CODIGO_MATERIAL']);
                    $datos[] = array(
                        'CODIGO_EAN' => isset($eanPorMaterial[$codigoMat]) ? $eanPorMaterial[$codigoMat] : '',
                        'CODIGO_MATERIAL' => $material['CODIGO_MATERIAL'],
                        'NOMBRE_MATERIAL' => $material['NOMBRE_MATERIAL'],
                        'DESCRIPCION1' => $material['DESCRIPCION1'],
                        'NUMERO_SANITARIO' => isset($numSanitarioPorMaterial[$codigoMat]) ? $numSanitarioPorMaterial[$codigoMat] : ''
                    );
                }
            }
        }

        echo json_encode(['ok' => true, 'data' => $datos]);
        break;

    case 'G_DIRECTOR':
        $nombre = $_POST['nombre'];

        $query = "SELECT TOP 10
            IDENTIFICACION,
            CONCAT(NOMBRES, ' ', APELLIDOS) AS NOMBRE
        FROM T_USUARIOS 
        WHERE NOMBRES LIKE '%$nombre%' AND ESTADO = 'A'";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case 'G_ALERTAS':
        $organizacion = $_POST['organizacion'];

        $query = 
        "SELECT 
            ID,

            CASE 
                WHEN CODIGO_MATERIAL = '' THEN CODIGO_EAN
                ELSE CODIGO_MATERIAL 
            END AS CODIGO_MATERIAL,

            NOMBRE_MATERIAL,
            LOTE_MATERIAL,
            LABORATORIO,
            NUMERO_SANITARIO,
            FECHA_VENCIMEINTO,

            DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) AS DIAS_RESTANTES,

            CASE 
                WHEN DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) BETWEEN 85 AND 95 THEN 'ALERTA 90 DIAS'
                WHEN DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) BETWEEN 1 AND 35 THEN 'ALERTA 30 DIAS'
                WHEN DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) < 1 THEN 'REGISTRO VENCIDO'
            END AS TIPO_ALERTA

        FROM T_REGISTROS_INVIMA
        WHERE ORGANIZACION = '$organizacion'
            AND
            DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) BETWEEN 1 AND 35
            OR
            DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) BETWEEN 85 AND 95
            OR
            DATEDIFF(DAY, GETDATE(), FECHA_VENCIMEINTO) < 1";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;
}