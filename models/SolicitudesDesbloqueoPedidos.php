<?php
include('funciones.php');
session_start();
conectar();
switch ($_POST['op']) {

    case "listar":

        $estado = trim($_POST["estado"]);
        $oficina_ventas = trim($_POST["oficina_ventas"]);
        $numero_pedido = $_POST["numero_pedido"];

        $sql = "SELECT 
        CAST(S.FECHA_SOL AS DATE) AS fecha,
      --  DATEPART(HOUR,S.FECHA_SOL) AS hora,
        CONVERT(VARCHAR(8), FECHA_SOL, 108)  as hora,
        Z.ZONA_DESCRIPCION AS zona,
        v.nombres as vendedor,
        ct.nombres as televendedor,
        T.codigo_sap,
        P.numero,
        P.VALOR AS valor_pedido,
        t.nombres as cliente,
        s.observacion,
        S.estado,
        S.id,
        s.respuesta,
        s.fecha_sol,
        s.fecha_ini_gestion,
        s.fecha_fin_gestion,
        ug.login as usuario_gestion,
        us.login as usuario_sol,
        o.oficina_ventas
        FROM T_CAR_SOL_DESBLOQUEO_PEDIDOS S 
        INNER JOIN T_PEDIDOS                P ON P.NUMERO = S.PEDIDO
        INNER JOIN T_TERCEROS               T ON T.CODIGO_SAP=P.CODIGO_SAP
        INNER JOIN T_TERCEROS_ORGANIZACION  O ON O.CODIGO_SAP		   = T.CODIGO_SAP AND 
												 O.ORGANIZACION_VENTAS = P.ORGANIZACION_VENTAS AND
												 O.CANAL_DISTRIBUCION  = '10'
        LEFT JOIN T_USUARIOS                V  ON V.CODIGO_SAP  =O.CODIGO_VENDEDOR AND V.ROLES_ID=14
        LEFT JOIN T_USUARIOS                CT ON CT.CODIGO_SAP =O.CODIGO_TELEVENDEDOR AND CT.ROLES_ID=12
        LEFT  JOIN T_ZONAS_VENTAS           Z  ON Z.ZONA_VENTAS =O.ZONA_VENTAS
        LEFT JOIN T_USUARIOS                UG ON UG.ID=S.USUARIO_GESTION
        LEFT JOIN T_USUARIOS                US ON US.ID=S.USUARIO_SOL
        WHERE 
			P.VALOR > 0";

        if ($oficina_ventas != '') {
            $sql .= " AND o.OFICINA_VENTAS='" . $oficina_ventas . "' ";
        }

        if ($estado != '') {
            $sql .= " AND S.ESTADO='" . $estado . "'";
        } else {

            if (!isset($_POST["historia"])) {
                $sql .= " AND S.ESTADO IN(0,1)";
            }

        }

        if ($numero_pedido != '') {
            $sql .= " AND S.PEDIDO='$numero_pedido'";
        }

        if (isset($_POST["fecha_ini"]) && isset($_POST["fecha_fin"])) {
            $fecha_ini = $_POST["fecha_ini"];
            $fecha_fin = $_POST["fecha_fin"];

            if ($fecha_ini != '' && $fecha_fin != '') {
                $sql .= " AND CAST(S.FECHA_SOL AS DATE) >=CAST('$fecha_ini' AS DATE) 
                        AND CAST(S.FECHA_SOL AS DATE)<=CAST('$fecha_fin' AS DATE)";
            }

        } else {
            //MODIFICADO 17-02-2026
            $sql .= " AND CAST(S.FECHA_SOL AS DATE)=CAST(GETDATE() AS DATE) ";
            //$sql .= " AND CAST(S.FECHA_SOL AS DATE)='20260216' ";
        }

        $sql .= " ORDER BY S.FECHA_SOL ";


        $registros = GenerarArray(
            $sql,
            ''
        );
		//echo $sql;
		//die();	

        echo json_encode($registros);

        break;
    case "ZONAS":
        $zonas = GenerarArray(
            "select zona_ventas,zona_descripcion from t_zonas_ventas order by zona_ventas",
            ''
        );

        echo json_encode($zonas);
        break;

    case "listar_zpic":
        $estado = isset($_POST["estado"]) ? trim($_POST["estado"]) : "";
        $oficina_ventas = isset($_POST["oficina_ventas"]) ? trim($_POST["oficina_ventas"]) : "";
        $numero_pedido = isset($_POST["numero_pedido"]) ? $_POST["numero_pedido"] : "";

        $sql = ";WITH CTE_PEDIDOS AS (
                SELECT
                    E.ID_EVENTO,
                    E.OFICINA_VENTAS,
                    E.CODIGO_CLIENTE,
                    E.NIT_CLIENTE,
                    E.NOMBRE_CLIENTE,
                    E.RAZON_CLIENTE,
                    E.CONDICION_PAGO,
                    E.PEDIDO_ADG,
                    E.NOMBRE_VENDEDOR,
                    SUM(ROUND(E.VALOR_TOTAL,            0)) AS VALOR_TOTAL,
                    SUM(ROUND(E.VALOR_FACTURADO_EVENTO, 0)) AS VALOR_FACTURADO
                FROM V_EVENTOS_SEGUIMIENTO_DETALLE E
                WHERE 1=1 AND E.CONDICION_PAGO <> 'Z001' ";

        if ($oficina_ventas != '') {
            $sql .= " AND E.OFICINA_VENTAS = '" . $oficina_ventas . "' ";
        }

        if (isset($_POST["evento_id"]) && $_POST["evento_id"] != "") {
            $evento_id = $_POST["evento_id"];
            $sql .= " AND E.ID_EVENTO = '" . $evento_id . "' ";
        }

        if (isset($_POST["buscar_avanzada"]) && $_POST["buscar_avanzada"] != "") {
            $term = $_POST["buscar_avanzada"];
            $sql .= " AND (E.PEDIDO_ADG      LIKE '$term%'
                    OR E.NOMBRE_CLIENTE  LIKE '%$term%'
                    OR E.NIT_CLIENTE     LIKE '$term%'
                    OR E.CODIGO_CLIENTE  LIKE '$term%') ";
        }

        $sql .= "   GROUP BY
                    E.ID_EVENTO,
                    E.OFICINA_VENTAS,
                    E.CODIGO_CLIENTE,
                    E.NIT_CLIENTE,
                    E.NOMBRE_CLIENTE,
                    E.RAZON_CLIENTE,
                    E.CONDICION_PAGO,
                    E.PEDIDO_ADG,
                    E.NOMBRE_VENDEDOR
            ),
            CTE_CARTERA AS (
                SELECT
                    C.CLIENTE,
                    MAX(C.CUPO_CREDITO)                                    AS CUPO,
                    SUM(C.IMPORTE)                                         AS CARTERA,
                    SUM(CASE WHEN C.DEMORA > 0 THEN C.IMPORTE ELSE 0 END) AS MORA
                FROM V_CARTERA C
                INNER JOIN CTE_PEDIDOS P ON P.CODIGO_CLIENTE = C.CLIENTE
                WHERE C.SOCIEDAD = " . $_SESSION['ses_NumOrg'] . "
                  AND C.DOCUMENTO_COMPENSACION = '-'
                  AND C.CLASE_DOCUMENTO <> 'WL'
                  AND YEAR(C.FECHA_BASE) IN (" . (date('Y') - 1) . ", " . date('Y') . ")
                GROUP BY
                    C.CLIENTE
            )
            SELECT
                P.OFICINA_VENTAS,
                P.CODIGO_CLIENTE,
                P.NIT_CLIENTE,
                P.NOMBRE_CLIENTE,
                P.RAZON_CLIENTE,
                P.CONDICION_PAGO  AS CONDICION,
                P.PEDIDO_ADG,
                P.NOMBRE_VENDEDOR,
                P.VALOR_TOTAL,
                P.VALOR_FACTURADO,
                ISNULL(C.CUPO,    0) AS CUPO,
                ISNULL(C.CARTERA, 0) AS CARTERA,
                ISNULL(C.MORA,    0) AS MORA,
                SD.ID,
                SD.OBSERVACION2,
                CAST(SD.FECHA_SOL AS DATE) AS FECHA
            FROM CTE_PEDIDOS P
            LEFT JOIN CTE_CARTERA C ON C.CLIENTE = P.CODIGO_CLIENTE
            LEFT JOIN T_CAR_SOL_DESBLOQUEO_PEDIDOS SD ON SD.PEDIDO = P.PEDIDO_ADG
            ORDER BY P.PEDIDO_ADG ";

        $registros = GenerarArray(
            $sql,
            ''
        );
       //echo $sql;
        //die();
        echo json_encode($registros);
		
        break;
    case "CARGAR_EVENTOS":
        $organizacion = $_SESSION['ses_NumOrg'];
        $anio = date('Y');

        $sql = "SELECT ID, NOMBRE 
                    FROM T_EVENTOS_CONVOCATORIA 
                    WHERE ORGANIZACION_VENTAS = '$organizacion' 
                    AND YEAR(FECHA_CREACION) = $anio
                    ORDER BY FECHA_CREACION DESC";

        $datos = GenerarArray(
            $sql,
            ""
        );
        echo json_encode($datos);
        break;
    case "ZONAS":
        $zonas = GenerarArray(
            "select zona_ventas,zona_descripcion from t_zonas_ventas order by zona_ventas",
            ''
        );

        echo json_encode($zonas);
        break;
    case "info":
        $codigo_sap = $_POST["codigo_sap"];
        $tercero = GenerarArray(
            "SELECT TOP 1 
                NIT             = nit,
                NOMBRES         = nombres,
                RAZON_COMERCIAL = razon_comercial,
                CODIGO_SAP      = codigo_sap,
                CUPO_CREDITO    = cupo_credito
            FROM t_terceros 
            WHERE codigo_sap = '$codigo_sap'",
            ''
        );

        echo json_encode($tercero);
        break;
    case "cartera":
        $codigo_sap = $_POST["codigo_sap"];
        $org = $_SESSION["ses_NumOrg"];
        $anio = date("Y");
        $sql = " SELECT  
                REFERENCIA_FACTURA  as factura,
                V.DEMORA            as dias_mora,
                SUM(V.IMPORTE)      as saldo
            FROM V_CARTERA V 
            WHERE 
                V.CLIENTE  = '$codigo_sap' AND
                V.SOCIEDAD = $org AND 
                V.DOCUMENTO_COMPENSACION = '-' AND
                V.CLASE_DOCUMENTO <> 'WL' AND
                YEAR(V.FECHA_BASE) = $anio 
            GROUP BY
                V.DEMORA,
                V.REFERENCIA_FACTURA  ";
        $cartera = GenerarArray(
            $sql,
            ''
        );
        echo json_encode($cartera);
        break;
    case "cartera_nit":
        $nit = $_POST["nit"];
        $anio = date("Y");
        $org = $_SESSION["ses_NumOrg"];
        $codigo_sap = $_POST["codigo_sap"];

        $sql = "
      
                SELECT 
                T.codigo_sap,
                t.nombres,
                t.razon_comercial,
                ISNULL(V.CUPO_CREDITO,0) AS cupo_credito,
                ISNULL(SUM(V.IMPORTE),0) AS cartera,
                ISNULL(SUM( CASE WHEN V.DEMORA>0 THEN V.IMPORTE ELSE 0 END  ),0) AS saldo_vencido,
                NOTA =ISNULL((
                    SELECT TOP 1
                    NOTA
                    FROM T_NOTAS_FACTURAS_CARTERA
                    WHERE NUMERO_DOCUMENTO=V.NUMERO_DOCUMENTO
                ),'')
                FROM T_TERCEROS T 
                LEFT JOIN V_CARTERA V  ON V.CODIGO_SAP =T.CODIGO_SAP AND 
                        V.SOCIEDAD = $org AND 
                        V.DOCUMENTO_COMPENSACION = '-' AND
                        V.CLASE_DOCUMENTO <> 'WL' AND
                        YEAR(V.FECHA_BASE) = $anio
                WHERE T.NIT LIKE '$nit%' and T.CODIGO_SAP <> $codigo_sap 
                GROUP BY
                T.CODIGO_SAP,
                V.CUPO_CREDITO,
                t.NOMBRES,
                t.RAZON_COMERCIAL,
                V.NUMERO_DOCUMENTO
                    
        ";
        //echo json_encode($sql);
        //die();
        $cartera = GenerarArray(
            $sql,
            ''
        );
        echo json_encode($cartera);
        break;
    case "datos_sol":
        if (isset($_POST["id"]) && $_POST["id"] != '') {
            $id = $_POST["id"];
            $sql = "SELECT S.*, P.VALOR AS VALOR_PEDIDO, P.VALOR AS VALOR_FACTURADO 
                    FROM T_CAR_SOL_DESBLOQUEO_PEDIDOS S
                    LEFT JOIN T_PEDIDOS P ON LTRIM(RTRIM(P.NUMERO)) = LTRIM(RTRIM(S.PEDIDO))
                    WHERE S.ID = " . $id;
           //echo $sql;
            //die();
            echo json_encode(
                GenerarArray(
                    $sql,
                    ''
                )
            );
        } else {
            echo json_encode([]);
        }
        break;
    case "actualziar_estado":

        if (isset($_POST["estado"])) {

            $respuesta = $_POST["respuesta"];
            $id = $_POST["id"];
            $usuario = $_SESSION["ses_Id"];
            $estado = $_POST["estado"];

            switch ($_POST["estado"]) {
                //en verificacion
                case "1":
                    $update = mssql_query(
                        "UPDATE T_CAR_SOL_DESBLOQUEO_PEDIDOS SET 
                   USUARIO_GESTION =$usuario,
                   FECHA_INI_GESTION =GETDATE(),
                   RESPUESTA='$respuesta',
                   ESTADO='$estado' ,
                   AVISADO=0
                   WHERE ID=$id "
                    );
                    break;
                //rechazo
                case "2":
                    $update = mssql_query(
                        "UPDATE T_CAR_SOL_DESBLOQUEO_PEDIDOS SET
                            USUARIO_GESTION=$usuario,
                            FECHA_INI_GESTION =FECHA_SOL,
                            FECHA_FIN_GESTION =GETDATE(),
                            RESPUESTA ='$respuesta',
                            ESTADO ='$estado',
                            AVISADO=0
                            WHERE ID=$id"
                    );
                    break;
                //abrobado 
                case "3":
                    $update = mssql_query(
                        "UPDATE T_CAR_SOL_DESBLOQUEO_PEDIDOS SET
                            USUARIO_GESTION=$usuario,
                            FECHA_INI_GESTION =FECHA_SOL,
                            FECHA_FIN_GESTION =GETDATE(),
                            RESPUESTA ='$respuesta',
                            ESTADO ='$estado',
                            AVISADO=0
                            WHERE ID=$id"
                    );
                    break;
            }

            if ($update) {
                echo json_encode(
                    array(
                        'ok' => true,
                        'mensaje' => 'Se actualizo correctamente!'
                    )
                );
            } else {
                echo json_encode(
                    array(
                        'ok' => false,
                        'mensaje' => 'Se actualizo correctamente!'
                    )
                );
            }
        }

        break;
    case "nota_documento_cartera":

        $numero_documento = trim($_POST["numero_documento"]);
        $nota = utf8_encode(trim($_POST["nota"]));


        $sql = "SELECT TOP 1 
        *
        FROM T_NOTAS_FACTURAS_CARTERA 
        WHERE NUMERO_DOCUMENTO ='" . $numero_documento . "'  ";
        $notas = GenerarArray(
            $sql,
            ''
        );

        if (count($notas) > 0) {

            $update = mssql_query("UPDATE T_NOTAS_FACTURAS_CARTERA set nota='$nota' where numero_documento='$numero_documento' ");

            if ($update) {
                echo json_encode(
                    array(
                        'ok' => true,
                        'message' => 'Se actualizo la nota',
                        'proceso' => 'update'
                    )
                );
            } else {
                echo json_encode(
                    array(
                        'ok' => false,
                        'message' => 'Se actualizo la nota',
                        'proceso' => 'update'
                    )
                );
            }

        } else {

            $insert = mssql_query(
                "INSERT INTO T_NOTAS_FACTURAS_CARTERA(
                    NUMERO_DOCUMENTO,
                    NOTA    
                ) VALUES(
                  '$numero_documento',
                  '$nota'
                )"
            );

            if ($insert) {
                echo json_encode(
                    array(
                        'ok' => true,
                        'message' => 'Se inserto la nota',
                        'proceso' => 'insert'
                    )
                );
            } else {
                echo json_encode(
                    array(
                        'ok' => false,
                        'message' => 'Se inserto la nota',
                        'proceso' => 'insert'
                    )
                );
            }
        }

        break;
    //CONSULTAR CONSOLIDADO DE VENTAS EN EVENTOS 
    // IMPLEMENTACION POR JHON GRANADOS
    case "pendientes_eventos":
        $estado = intval($_POST['estado']);
        $oficina_ventas = intval($_POST['oficina_ventas']);
        $sql = "SELECT * FROM V_EVENTOS_SEGUIMIENTO_DETALLE WHERE  ESTADO_SOLICITUD=0 AND  1=1 ";
        if ($estado != '') {
            $sql .= " AND estado=$estado";
        }
        if ($oficina_ventas != '') {
            $sql .= " AND oficina_ventas=$oficina_ventas";
        }
        $resultado = GenerarArray(
            $sql,
            ''
        );
        if ($resultado)
            echo json_encode(
                array(
                    'ok' => true,
                    'data' => $resultado
                )
            );
        else
            echo json_encode(
                array(
                    'ok' => false,
                    'msg' => "Error al obtener los datos"
                )
            );
        break;
    case 'guardar_observacion':
        $id = isset($_POST['id']) ? trim($_POST['id']) : '';
        $pedido = isset($_POST['pedido']) ? trim($_POST['pedido']) : '';
        $observacion = utf8_decode(trim($_POST['observacion']));

        if ($id != '' && $id != 'null' && $id != 'undefined') {
            // Update by ID
            $update = mssql_query("UPDATE T_CAR_SOL_DESBLOQUEO_PEDIDOS SET OBSERVACION2 = '$observacion' WHERE id = $id");
            echo json_encode(['ok' => $update ? true : false]);
        } elseif ($pedido != '') {
            // Try to find by Pedido
            $check = GenerarArray(
                "SELECT id FROM T_CAR_SOL_DESBLOQUEO_PEDIDOS WHERE pedido = '$pedido'",
                ''
            );

            if (count($check) > 0) {
                // Update existing record
                $existing_id = $check[0]['id'];
                $update = mssql_query("UPDATE T_CAR_SOL_DESBLOQUEO_PEDIDOS SET OBSERVACION2 = '$observacion' WHERE id = $existing_id");
                echo json_encode(['ok' => $update ? true : false]);
            } else {
                // Insert new record
                $usuario = $_SESSION['ses_Id'];
                // We provide minimal data to create the record
                $insert = mssql_query("INSERT INTO T_CAR_SOL_DESBLOQUEO_PEDIDOS (PEDIDO, OBSERVACION2, FECHA_SOL, USUARIO_SOL, ESTADO) VALUES ('$pedido', '$observacion', GETDATE(), $usuario, 0)");
                echo json_encode(['ok' => $insert ? true : false]);
            }
        } else {
            echo json_encode(
                [
                    'ok' => false,
                    'msg' => 'ID o Pedido no proporcionado'
                ]
            );
        }
        break;
}
