<?php
include('funciones.php');
session_start();
conectar();

switch ($_POST['op']) {
	case 'VENDEDOR': {

		if ($_POST["org"] == 1000) { //1000
			//
			if ($_POST["oficina"] == 0) {
				$ofi = "'1100','1200'";
			} else {
				$ofi = $ofi = "'" . $_POST["oficina"] . "'";
			}
		} else { //2000
			if ($_POST["oficina"] == 0) {
				$ofi = "'2100','2200'";
			} else {
				$ofi = "'" . $_POST["oficina"] . "'";
			}
		}
		$sql = "SELECT 
					ID,
					LOGIN,
					UPPER(NOMBRES+' '+APELLIDOS) AS NOMBRES
				FROM T_USUARIOS 
				WHERE";
		switch ($_SESSION["ses_RolesId"]) {
			case '14': {
				$sql .= " ID =" . $_SESSION["ses_Id"] . " AND";
			}
				break; //VENTAS EXTERNAS
			case '11': {
				$sql .= " ID =" . $_SESSION["ses_Id"] . " AND";
			}
				break; //TRANSF. INTERNAS
			case '11': {
				$sql .= " ID =" . $_SESSION["ses_Id"] . " AND";
			}
				break; //TRANSF. EXTERNAS
			case '12': {
				$sql .= " ID =" . $_SESSION["ses_Id"] . " AND";
			}
				break; //TELEVENTAS
			case '1': {
				$sql .= "  (ID_DPTO = " . $_POST['tipo'] . " OR ISNULL(ROLES_ID,0)=1   ) AND ";
			}
				break;
			default: {
				$sql .= "  ID_DPTO = " . $_POST['tipo'] . " AND ";
			}
				break;
		}
		$sql .= " ORGANIZACION_VENTA = '" . $_POST["org"] . "' AND 
				        ISNULL(OFICINA_VENTAS,'0') IN(" . $ofi . ")  AND 
						ESTADO ='A' 
						ORDER BY NOMBRES";
		//echo $sql;
		echo json_encode(GenerarArray($sql, ""));

		mssql_close();
	}
		break;
	case 'TIPO_USUARIO': {
		// $sql = " SELECT ID,DESCRIPCION FROM T_DPTO WHERE ID IN (3,11,12,13)";
		$sql = " SELECT ID,DESCRIPCION FROM T_DPTO ";
		if (@$_SESSION["ses_RolesId"] == 9 || @$_SESSION["ses_RolesId"] == 11) {
			if (@$_SESSION["ses_RolesId"] == 9) {
				$sql .= " WHERE ID IN(9,11,13)";
			} else {
				$sql .= " WHERE ID =(SELECT ID_DPTO  FROM T_USUARIOS  WHERE LOGIN='" . trim(@$_SESSION["ses_Login"]) . "')";
			}
		}
		$sql .= "  ORDER BY DESCRIPCION";
		echo json_encode(GenerarArray($sql, ""));
		mssql_close();
	}
		break;
	case 'CONSULTAR': { //print_r($_POST); 

		$fi = Formato_Fecha_M_D_A($_POST['fh_ini']);
		$ff = Formato_Fecha_M_D_A($_POST['fh_fin']);
		$oficina = $_POST["oficina"];
		$id_dpto = $_POST["id_dpto"];
		$razon_imprevisto = $_POST['razon_imprevisto'];
		$sp = mssql_init('P_SEGUIMIENTO_VISITAS_S');
		mssql_bind($sp, '@FECHA_INI', $fi, SQLVARCHAR, false, false);
		mssql_bind($sp, '@FECHA_FIN', $ff, SQLVARCHAR, false, false);
		mssql_bind($sp, '@OFICINA', $oficina, SQLVARCHAR, false, false);
		mssql_bind($sp, '@ID_DPTO', $id_dpto, SQLVARCHAR, false, false);
		mssql_bind($sp, '@ID', $_POST['id'], SQLINT4, false, false);
		if ($razon_imprevisto != '') {
			mssql_bind($sp, '@RAZON_IMPREVISTO', $razon_imprevisto, SQLVARCHAR, false, false);
		}
		$r = mssql_execute($sp);
		echo json_encode(GenerarArray($r, 'SP'));
		mssql_close();
	}
		break;
	case "P_VISITAS_VENDEDOR_I":
		$id = 0;
		$hora = getdate();
		$hora = $hora["hours"];
		if ($hora > 8) {
			$tp_p = "I";
		} else {
			$tp_p = "P";
		}
		$sp = mssql_init('P_VISITAS_VENDEDOR_I');
		mssql_bind($sp, '@ID_VENDEDOR', $_POST['id_ven'], SQLVARCHAR, false, false);
		mssql_bind($sp, '@CODIGO_SAP_CLI', $_POST['cod_sap_cli'], SQLVARCHAR, false, false);
		mssql_bind($sp, '@FECHA_VISITA', stripslashes(Formato_Fecha_M_D_A(date("d-m-y"))), SQLVARCHAR, false, false);
		mssql_bind($sp, '@OBJETIVO_VENTA', stripslashes(''), SQLTEXT, false, false); //OBJ VENTA	
		mssql_bind($sp, '@OBJETIVO_CARTERA', stripslashes(''), SQLTEXT, false, false);
		mssql_bind($sp, '@TIPO_PROGRAMACION', stripslashes($tp_p), SQLVARCHAR, false, false);
		mssql_bind($sp, '@RAZON_IMPREVISTO', stripslashes('S'), SQLVARCHAR, false, false); /// DESCRIPCION DEL MOTIVO
		mssql_bind($sp, '@NOTAS', stripslashes(utf8_encode(strtoupper(''))), SQLTEXT, false, false);
		mssql_bind($sp, '@OBJETIVO_JURIDICA', stripslashes('POSVENTA'), SQLTEXT, false, false);
		mssql_bind($sp, '@TIPO_REGISTRO', stripslashes('R'), SQLVARCHAR, false, false);
		mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
		$r = mssql_execute($sp);
		if ($r) {
			echo 1;
		}
		mssql_close();
		break;
	case 'Clientes_zona': {
		if ($_POST["id"] == 0) {
			$id_ejecutivo = $_SESSION["ses_Id"];
		} else {
			$id_ejecutivo = $_POST["id"];
		}
		$org = $_SESSION["ses_NumOrg"];

		//selecciono el nit de un tercero
		$sql = "SELECT T.CODIGO_SAP,
						   CASE
							 WHEN T.NOMBRES IS NOT NULL THEN UPPER(T.NOMBRES)
							 ELSE UPPER(T.RAZON_COMERCIAL)
						   END AS VALUE,
						   T.NOMBRES,
						   CASE
							 WHEN T.RAZON_COMERCIAL = '' OR T.RAZON_COMERCIAL IS NULL THEN UPPER(
							 T.NOMBRES)
							 ELSE UPPER(T.RAZON_COMERCIAL)
						   END AS RAZON_COMERCIAL,
						   T.NIT,
						   CAST(MAX(TVV.FECHA_VISITA) AS DATE) AS ULTIMA_VISITA,
						   COUNT(TVV.FECHA_PROGRAMACION) AS PROGRAMADA_MES
						FROM T_TERCEROS T
						 INNER JOIN T_TERCEROS_ORGANIZACION O ON (O.CODIGO_SAP = T.CODIGO_SAP)
						 LEFT JOIN T_TERCEROS V  ON (V.CODIGO_SAP  = O.CODIGO_VENDEDOR)
						 LEFT JOIN T_TERCEROS L  ON (L.CODIGO_SAP  = O.CODIGO_TELEVENDEDOR)
						 LEFT JOIN T_USUARIOS TU ON TU.CODIGO_SAP  = L.CODIGO_SAP
						 LEFT JOIN T_USUARIOS TV ON TV.CODIGO_SAP  = V.CODIGO_SAP
						 LEFT JOIN T_VISITAS_VENDEDOR TVV ON TVV.CODIGO_SAP_CLI = T.CODIGO_SAP AND 
															 MONTH(CAST (TVV.FECHA_VISITA AS DATE)) = MONTH(GETDATE()) AND 
															 YEAR(CAST (TVV.FECHA_VISITA AS DATE))= YEAR(GETDATE()) AND 
															 TVV.ID_USUARIO = '" . $id_ejecutivo . "'
						
						WHERE 
						  O.ORGANIZACION_VENTAS = '" . $org . "' AND
						  ISNULL(T.BLOQUEO, 0)  = 0 AND
						  O.CANAL_DISTRIBUCION  = 10 AND
						  (TU.ID = '" . $id_ejecutivo . "' OR TV.ID = '" . $id_ejecutivo . "')  
						 
						GROUP BY T.CODIGO_SAP,
							 T.NOMBRES,
							 T.RAZON_COMERCIAL,
							 T.NIT";
		$Query = GenerarArray($sql, "");
		echo json_encode($Query);
		// print_r($_POST);
		mssql_close();
	}
		break;
	case "GESTION_LLAMADA":
		AsteriskConectMed("asteriskcdrdb");
		$telefono = $_POST["telefonos"];
		$fh_ini = explode("-", substr($_POST["fecha_ini_ped"], 0, 10));
		$fh_ini = $fh_ini[0] . "-" . $fh_ini[1] . "-" . $fh_ini[2];
		$idven = $_POST["idven"];
		$extension = trim($_POST["ext"]);
		$fecha_ini_ped = $_POST["fecha_ini_ped"];
		$codigo_sap = trim($_POST["codigo_sap"]);

		$sql = "select case when src=" . $extension . " then '" . $extension . "' else dst end as src,  
							SUM(ceil(duration/60)) as duracion_min,
							--conteo de minutos
							sum(case when disposition='ANSWERED' then ceil(duration/60) else 0 end )  AS 'min_contestadas',
							sum(case when disposition='NO ANSWER' then ceil(duration/60) else 0 end ) AS 'min_no_contestadas',
							sum(case when disposition='BUSY' then ceil(duration/60) else 0 end )      AS 'min_ocupadas',
							sum(case when disposition='FAILED' then ceil(duration/60) else 0 end )    AS 'fallida',
							--conteo de marcados
							sum(case when disposition='ANSWERED' then 1 else 0 end )  AS 'contestadas',
							sum(case when disposition='NO ANSWER' then 1 else 0 end ) AS 'no_contestadas',
							sum(case when disposition='BUSY' then 1 else 0 end )      AS 'ocupadas'
							from cdr 
							 where 
							  src in(" . $extension . ")  and 
							  ( " . separar_like($telefono, "dst") . ")
							  and 
							  (cast(calldate as date)>=cast('" . $fh_ini . "' as date) and 
							   cast(calldate as date)<=cast('" . $fh_ini . "' as date)
							  )
							   and  duration>0";

		$sql .= ' group by 
							case when src=' . $extension . ' then ' . $extension . ' else dst end  
							  ';
		$sql .= "order by
								 SUM(ceil(duration/60))  ";
		//  echo $sql;
		$result = mysql_query($sql);

		$datos = array();

		while ($row = mysql_fetch_array($result)) {

			$ventas = "select sum(p.VALOR) as valor_pedido
                                    from T_PEDIDOS p
                                         inner join t_usuarios u on (p.USUARIO = u.LOGIN)
                                    where u.ID = " . $idven . " and
                                          cast (p.FECHA_PEDIDO as date) between cast ('" . $fecha_ini_ped . "' as DATE) and cast('" . $fecha_ini_ped . "' as DATE) and
                                          p.CODIGO_SAP = '" . $codigo_sap . "' ";
			$rventas = mssql_query($ventas);

			if (mssql_num_rows($rventas) > 0) {
				while ($vr = mssql_fetch_assoc($rventas)) {
					$datos[] = array(
						'duracion_min' => $row["duracion_min"],
						'min_contestadas' => $row["min_contestadas"],
						'min_no_contestadas' => $row["min_no_contestadas"],
						'min_ocupadas' => $row["min_ocupadas"],
						'fallida' => $row["fallida"],
						'contestadas' => $row["contestadas"],
						'no_contestadas' => $row["no_contestadas"],
						'ocupadas' => $row["ocupadas"],
						'pedidos' => round($vr["valor_pedido"])
					);
				} // while ($vr = mssql_fetch_assoc($rventas)){

			} // while ($row = mysql_fetch_array($result)){

		}
		echo json_encode($datos);
		mysql_close();
		break;
	case "PROG_V":
		$fi = Formato_Fecha_M_D_A($_POST['fh_ini']);
		$ff = Formato_Fecha_M_D_A($_POST['fh_fin']);
		$oficina = $_POST["oficina"];
		$id_dpto = $_POST["id_dpto"];
		$id = $_POST['id'];

		$sql = "  SELECT
	            COUNT(*) AS N_VECES,
				C.NIT,
				C.CODIGO_SAP,
				C.NOMBRES,
				C.RAZON_COMERCIAL
				FROM T_VISITAS_VENDEDOR V 
				INNER JOIN T_USUARIOS T ON T.ID = V.ID_USUARIO
				LEFT  JOIN T_TERCEROS C ON C.CODIGO_SAP = V.CODIGO_SAP_CLI
				INNER JOIN T_USUARIOS U ON U.ID=V.ID_USUARIO
				WHERE V.FECHA_VISITA BETWEEN CAST('" . $fi . "' AS DATE) AND CAST('" . $ff . "' AS DATE) 
					  AND V.ESTADO_VISITA='V' ";
		if ($id > 0) {
			$sql .= " AND  V.ID_USUARIO = " . $id;
		} else {
			$sql .= " AND T.OFICINA_VENTAS=$oficina AND T.ID_DPTO=$id_dpto ";
		}

		$sql .= "
		  GROUP BY
		   C.NIT,
		   C.CODIGO_SAP,
		   C.NOMBRES,
		   C.RAZON_COMERCIAL
		
		  ORDER BY
		  C.NOMBRES ";

		$exe = mssql_query($sql);
		$datos = array();

		while ($r = mssql_fetch_array($exe)) {

			$datos[] = array(
				'n_veces' => $r["N_VECES"],
				'nit' => $r["NIT"],
				'codigo_sap' => $r["CODIGO_SAP"],
				'razon_comercial' => utf8_encode($r["RAZON_COMERCIAL"]),
				'nombres' => utf8_encode($r["NOMBRES"])
			);
		}

		echo json_encode($datos);

		break;
	case 'CONSULTAR_DIAS_HABILES': {
		$fi = Formato_Fecha_M_D_A($_POST['fh_ini']);
		$ff = Formato_Fecha_M_D_A($_POST['fh_fin']);
		$dias_habiles = 0;

		$sp = mssql_init('SP_OBTENER_DIAS_HABILES');
		mssql_bind($sp, '@FHINI', $fi, SQLVARCHAR, false, false);
		mssql_bind($sp, '@FHFIN', $ff, SQLVARCHAR, false, false);
		$q = mssql_execute($sp);


		while ($d = mssql_fetch_array($q)) {
			$dias_habiles = $d["dias_habiles"];
		}
		echo json_encode(array('dias_habiles' => $dias_habiles));
	}
		break;
	case "eliminar_programacion":

		$ids = $_POST["ids"];

		if (count($ids) > 0) {
			foreach ($ids as $id) {
				if ($id > 0) {
					$delete = mssql_query("DELETE FROM T_VISITAS_VENDEDOR WHERE ID=" . $id);
				}
			}
		}

		echo json_encode(array(
			'ok' => true,
			'message' => 'Se eliminaron los registros'
		));

		break;

	case "G_ZONAS_VENTAS":
		$query = "SELECT ZONA_VENTAS, ZONA_DESCRIPCION FROM T_ZONAS_VENTAS";
		$resultado = GenerarArray($query, '');
		echo json_encode($resultado);
		break;

	case "G_REPORTE_VISITAS_ZONAS":
		$oficina = $_POST['oficina'];
		$fechaInicio = $_POST['fechaInicio'];
		$fechaFinal = $_POST['fechaFinal'];
		$query = "SELECT 
					t.zona_ventas,
					t.zona_descripcion,
					min(convert(varchar(30),t.fecha_ini_gestion,120)) as fecha_ini_gestion,
					max(convert(varchar(30),t.fecha_fin_gestion,120) )as fecha_fin_gestion,
					CONVERT(VARCHAR(8), MIN(t.fecha_ini_gestion), 108) AS hora_ini_gestion,
					CONVERT(VARCHAR(8), MAX(t.fecha_fin_gestion), 108) AS hora_fin_gestion,
					t.usuario_id,
					t.usuario,
					upper(u.nombres +' '+ u.apellidos) as nombres,
					sum(case when T.estado_visita = 'p' then 1 else 0 end) as programada,
					sum(case when T.estado_visita = 'v' then 1 else 0 end) as visitados,
					sum(case when T.estado_visita = 'c' then 1 else 0 end) as contactados,
					sum(t.cantidad_pedidos) as cantidad_pedidos,
					sum(valor_pedidos) as valor_pedidos,
					sum(valor_facturado) as valor_facturado,
					 sum( distinct t.valor_pedidos_adicionales) as valor_pedidos_adicionales
					 -- 0  AS valor_pedidos_adicionales
					FROM v_gestion_visitas_zonas_V2 T
					INNER JOIN T_USUARIOS U ON U.ID=t.usuario_id
					WHERE 
					CAST(t.FECHA_VISITA AS DATE) BETWEEN CAST('$fechaInicio' AS DATE) and CAST('$fechaFinal' AS DATE)
					AND U.ID_DPTO = 3
					--AND T.estado='A'
					AND U.OFICINA_VENTAS LIKE '$oficina%'
					GROUP BY 
					t.zona_ventas,
					t.zona_descripcion,
					t.usuario_id,
					t.usuario,
					t.nombres,
					u.nombres ,  
					u.apellidos
					ORDER BY

					t.usuario_id,
					CASE 
						WHEN MIN(t.fecha_ini_gestion) IS NULL THEN 1
						ELSE 0
					END,
					MIN(t.fecha_ini_gestion) ASC";

		$resultado = GenerarArray($query, '');
		if ($resultado)
			echo json_encode(['ok' => true, 'data' => $resultado]);
		else
			echo json_encode(['ok' => false, 'data' => []]);
		break;

	case "G_REPORTE_VISITAS_ZONAS_2":
		$oficina = $_POST['oficina'];
		$fechaInicio = $_POST['fechaInicio'];
		$fechaFinal = $_POST['fechaFinal'];
		$query = "SELECT 
					t.zona_ventas,
					t.zona_descripcion,
					min(convert(varchar(30),t.fecha_ini_gestion,120)) as fecha_ini_gestion,
					max(convert(varchar(30),t.fecha_fin_gestion,120) )as fecha_fin_gestion,
					CONVERT(VARCHAR(8), MIN(t.fecha_ini_gestion), 108) AS hora_ini_gestion,
					CONVERT(VARCHAR(8), MAX(t.fecha_fin_gestion), 108) AS hora_fin_gestion,
					t.usuario_id,
					t.usuario,
					upper(t.nombres) as nombres,
					sum(case when T.estado_visita = 'p' then 1 else 0 end) as programada,
					sum(case when T.estado_visita = 'v' then 1 else 0 end) as visitados,
					sum(case when T.estado_visita = 'c' then 1 else 0 end) as contactados,
					sum(t.cantidad_pedidos) as cantidad_pedidos,

					sum(valor_pedidos) as valor_pedidos,
					sum(valor_facturado) as valor_facturado,
					sum( distinct t.valor_pedidos_adicionales) as valor_pedidos_adicionales
					FROM v_gestion_visitas_zonas_V2 t
					INNER JOIN T_USUARIOS U ON U.ID=t.usuario_id
					WHERE 
					CAST(t.FECHA_VISITA AS DATE) BETWEEN CAST('$fechaInicio' AS DATE) and CAST('$fechaFinal' AS DATE)
					and U.ID_DPTO = 12
					AND T.estado='A'
					AND U.OFICINA_VENTAS LIKE '$oficina%'
					GROUP BY 
					t.zona_ventas,
					t.zona_descripcion,
					t.usuario_id,
					t.usuario,
					t.nombres
		
					ORDER BY

					t.usuario_id,
					CASE 
						WHEN MIN(t.fecha_ini_gestion) IS NULL THEN 1
						ELSE 0
					END,
					MIN(t.fecha_ini_gestion) ASC";
				
		$resultado = GenerarArray($query, '');
		if ($resultado)
			echo json_encode(['ok' => true, 'data' => $resultado]);
		else
			echo json_encode(['ok' => false, 'data' => []]);
	break;
	case "G_TRANSFERENCISTAS":
		$oficina = $_POST["oficina"];

		$sql="SELECT 
		  ID,
		  LOGIN AS USUARIO ,
		  NOMBRES +' '+APELLIDOS AS NOMBRES 
		FROM T_USUARIOS 
		WHERE ESTADO ='A' AND ROLES_ID=120 AND OFICINA_VENTAS ='$oficina'";
		echo  json_encode(GenerarArray($sql, ''));

	break;
	case "G_REPORTE_VISITAS_ZONAS_3":
		$oficina = $_POST['oficina'];
		$fechaInicio = $_POST['fechaInicio'];
		$fechaFinal = $_POST['fechaFinal'];
		$id_usuario = $_POST['id_usuario'];
		$usuario = '';

		if($id_usuario>	0){
			$usuario = " AND t.usuario_id = $id_usuario";

		}

		$query = "SELECT 
					t.zona_ventas,
					upper(t.zona_descripcion)  as zona_descripcion,
					min(convert(varchar(30),t.fecha_ini_gestion,120)) as fecha_ini_gestion,
					max(convert(varchar(30),t.fecha_fin_gestion,120) )as fecha_fin_gestion,
					CONVERT(VARCHAR(8), MIN(t.fecha_ini_gestion), 108) AS hora_ini_gestion,
					CONVERT(VARCHAR(8), MAX(t.fecha_fin_gestion), 108) AS hora_fin_gestion,
					t.usuario_id,
					t.usuario,
					L.nombres as laboratorio,
					upper(U.nombres + ' ' + U.apellidos) as nombres,
					sum(case when T.estado_visita = 'p' then 1 else 0 end) as programada,
					sum(case when T.estado_visita = 'v' then 1 else 0 end) as visitados,
					sum(case when T.estado_visita = 'c' then 1 else 0 end) as contactados,
					sum(t.cantidad_pedidos) as cantidad_pedidos,

					sum(valor_pedidos) as valor_pedidos,
					sum(valor_facturado) as valor_facturado,
					/*valor_pedidos_adicionales= ISNULL((
						select 
                          sum(valor)
						from t_pedidos p 
						INNER JOIN t_terceros ts ON ts.CODIGO_SAP = p.CODIGO_SAP
						INNER JOIN t_terceros_organizacion o ON o.CODIGO_SAP = ts.CODIGO_SAP
						AND o.canal_distribucion = 10
						AND o.organizacion_ventas ='".$oficina."000' 
						WHERE o.zona_ventas = t.zona_ventas and p.clase not in('ZPWL','ZPWV')
						AND CAST(p.fecha_pedido AS DATE)= CAST(t.fecha_ini_gestion AS DATE)
						AND p.usuario <> t.usuario
					),0)*/
					 sum( distinct t.valor_pedidos_adicionales) as valor_pedidos_adicionales
					FROM v_gestion_visitas_zonas_V2 t
					INNER JOIN T_USUARIOS U ON U.ID=t.usuario_id
					INNER JOIN T_TERCEROS  L ON L.CODIGO_SAP=U.CODIGO_SAP
					WHERE 
					CAST(t.fecha_visita AS DATE) BETWEEN CAST('$fechaInicio' AS DATE) and CAST('$fechaFinal' AS DATE)
					and t.ROLES_ID = 120
					AND T.estado='A'
					AND t.zona_ventas LIKE '$oficina%' $usuario
					GROUP BY 
					t.zona_ventas,
					t.zona_descripcion,
					t.usuario_id,
					t.usuario,
					U.nombres ,
					U.apellidos,
					L.nombres,
					CAST(t.fecha_ini_gestion AS DATE)
					ORDER BY
					   t.usuario_id,
						CASE 
							WHEN MIN(t.fecha_ini_gestion) IS NULL THEN 1
							ELSE 0
						END,
						MIN(t.fecha_ini_gestion) ASC ";
		$resultado = GenerarArray($query, '');
		if ($resultado)
			echo json_encode(['ok' => true, 'data' => $resultado]);
		else
			echo json_encode(['ok' => false, 'data' => []]);
	break;
	case "G_RETRO_RESUMEN":
	case "G_RETRO_DETALLE":
		// REPORTE DE RETROALIMENTACIÓN (REV.VENT / REV.CART / REV.JURI / GERENCIA)
		// Todos los parámetros se validan (fechas ISO, enteros y oficina numérica) antes de armar el SQL.
		$fechaInicio = isset($_POST['fechaInicio']) ? $_POST['fechaInicio'] : '';
		$fechaFinal  = isset($_POST['fechaFinal'])  ? $_POST['fechaFinal']  : '';
		$oficina     = isset($_POST['oficina'])     ? $_POST['oficina']     : '';
		$id_dpto     = isset($_POST['id_dpto'])     ? (int)$_POST['id_dpto'] : 0;
		$area        = isset($_POST['area'])        ? strtoupper($_POST['area']) : '';

		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaInicio) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaFinal) || !preg_match('/^\d{0,4}$/', $oficina)) {
			echo json_encode(['ok' => false, 'message' => 'Parámetros inválidos', 'data' => []]);
			break;
		}
		if (!in_array($area, ['', 'VENTAS', 'CARTERA', 'JURIDICA', 'GERENCIA'])) {
			$area = '';
		}

		// Rango sargable (sin CAST sobre la columna indexada FECHA_VISITA)
		$filtroBase = " v.FECHA_VISITA >= CAST('$fechaInicio' AS DATE)
					AND v.FECHA_VISITA < DATEADD(DAY, 1, CAST('$fechaFinal' AS DATE))
					AND u.OFICINA_VENTAS LIKE '$oficina%' ";
		$filtroBase .= $id_dpto > 0 ? " AND u.ID_DPTO = $id_dpto " : " AND u.ID_DPTO IN (3,12) ";

		// Una fila por visita x área (Ventas, Cartera, Jurídica, Gerencia)
		$areas = "CROSS APPLY (VALUES
					('VENTAS',   ISNULL(v.REVISION_VENTAS,0),   ISNULL(v.ID_USR_VENTAS,0),   CASE WHEN LTRIM(RTRIM(ISNULL(v.COMENTARIO_VENTA,'')))    <> '' THEN 1 ELSE 0 END, v.FH_REV_VENTAS,   v.COMENTARIO_VENTA),
					('CARTERA',  ISNULL(v.REVISION_CARTERA,0),  ISNULL(v.ID_USR_CARTERA,0),  CASE WHEN LTRIM(RTRIM(ISNULL(v.COMENTARIO_CARTERA,''))) <> '' THEN 1 ELSE 0 END, v.FH_REV_CARTERA,  v.COMENTARIO_CARTERA),
					('JURIDICA', ISNULL(v.REVISION_JURIDICA,0), ISNULL(v.ID_USR_JURIDICA,0), CASE WHEN LTRIM(RTRIM(ISNULL(v.COMENTARIO_JURIDICA,'')))<> '' THEN 1 ELSE 0 END, v.FH_REV_JURIDICA, v.COMENTARIO_JURIDICA),
					('GERENCIA', 0,                             0,                           CASE WHEN LTRIM(RTRIM(ISNULL(v.COMENTARIO_GERENCIA,''))) <> '' THEN 1 ELSE 0 END, NULL,            v.COMENTARIO_GERENCIA)
				  ) a(AREA, REVISADO, ID_LIDER, CON_COMENTARIO, FH_REV, COMENTARIO) ";

		if ($_POST['op'] == 'G_RETRO_RESUMEN') {
			// 1) Totales por área (denominadores del período)
			$sqlTotales = "SELECT
					a.AREA,
					COUNT(*) AS VISITAS_PERIODO,
					SUM(CASE WHEN v.ESTADO_VISITA IN ('V','C') THEN 1 ELSE 0 END) AS VISITAS_GESTIONADAS,
					SUM(CASE WHEN a.REVISADO = 1 OR a.CON_COMENTARIO = 1 THEN 1 ELSE 0 END) AS CON_RETRO,
					SUM(CASE WHEN a.REVISADO = 1 THEN 1 ELSE 0 END) AS REVISADAS,
					SUM(a.CON_COMENTARIO) AS CON_COMENTARIO,
					SUM(CASE WHEN a.REVISADO = 0 AND a.CON_COMENTARIO = 0 AND v.ESTADO_VISITA IN ('V','C') THEN 1 ELSE 0 END) AS PENDIENTES
				FROM T_VISITAS_VENDEDOR v
				INNER JOIN T_USUARIOS u ON u.ID = v.ID_USUARIO
				$areas
				WHERE $filtroBase
				GROUP BY a.AREA";

			// 2) Cuantificación por líder del proceso
			$sqlLideres = "SELECT
					a.AREA,
					a.ID_LIDER,
					ISNULL(UPPER(l.NOMBRES + ' ' + l.APELLIDOS), CASE WHEN a.AREA = 'GERENCIA' THEN 'GERENCIA (SIN REGISTRO DE USUARIO)' ELSE 'SIN LIDER REGISTRADO' END) AS LIDER,
					COUNT(*) AS VISITAS_CON_RETRO,
					SUM(CASE WHEN a.REVISADO = 1 THEN 1 ELSE 0 END) AS REVISADAS,
					SUM(a.CON_COMENTARIO) AS CON_COMENTARIO,
					CONVERT(VARCHAR(19), MIN(a.FH_REV), 120) AS PRIMERA_REVISION,
					CONVERT(VARCHAR(19), MAX(a.FH_REV), 120) AS ULTIMA_REVISION
				FROM T_VISITAS_VENDEDOR v
				INNER JOIN T_USUARIOS u ON u.ID = v.ID_USUARIO
				$areas
				LEFT JOIN T_USUARIOS l ON l.ID = a.ID_LIDER AND a.ID_LIDER > 0
				WHERE $filtroBase
				  AND (a.REVISADO = 1 OR a.CON_COMENTARIO = 1)
				GROUP BY a.AREA, a.ID_LIDER, l.NOMBRES, l.APELLIDOS
				ORDER BY CASE a.AREA WHEN 'VENTAS' THEN 1 WHEN 'CARTERA' THEN 2 WHEN 'JURIDICA' THEN 3 ELSE 4 END,
						 COUNT(*) DESC";

			echo json_encode([
				'ok'      => true,
				'totales' => GenerarArray($sqlTotales, ''),
				'lideres' => GenerarArray($sqlLideres, '')
			]);
			break;
		}

		// G_RETRO_DETALLE: visitas que tuvieron retroalimentación (una fila por visita x área)
		$filtroArea = $area != '' ? " AND a.AREA = '$area' " : '';
		$sqlDetalle = "SELECT
					v.ID AS ID_VISITA,
					CONVERT(VARCHAR(10), v.FECHA_VISITA, 105) AS FECHA_VISITA,
					UPPER(u.NOMBRES + ' ' + u.APELLIDOS) AS VENDEDOR,
					v.CODIGO_SAP_CLI,
					ISNULL(t.NOMBRES, '') AS CLIENTE,
					v.ESTADO_VISITA,
					a.AREA,
					CASE WHEN a.REVISADO = 1 THEN 'SI' ELSE 'NO' END AS REVISADO,
					ISNULL(UPPER(l.NOMBRES + ' ' + l.APELLIDOS), '') AS LIDER,
					CONVERT(VARCHAR(19), a.FH_REV, 120) AS FECHA_REVISION,
					CASE WHEN a.CON_COMENTARIO = 1 THEN 'SI' ELSE 'NO' END AS CON_COMENTARIO,
					ISNULL(a.COMENTARIO, '') AS COMENTARIO
				FROM T_VISITAS_VENDEDOR v
				INNER JOIN T_USUARIOS u ON u.ID = v.ID_USUARIO
				LEFT JOIN T_TERCEROS t ON t.CODIGO_SAP = v.CODIGO_SAP_CLI
				$areas
				LEFT JOIN T_USUARIOS l ON l.ID = a.ID_LIDER AND a.ID_LIDER > 0
				WHERE $filtroBase
				  AND (a.REVISADO = 1 OR a.CON_COMENTARIO = 1)
				  $filtroArea
				ORDER BY v.FECHA_VISITA, u.NOMBRES, v.ID";

		echo json_encode(['ok' => true, 'data' => GenerarArray($sqlDetalle, '')]);
		break;
	case "productividad":
	    $fi = Formato_Fecha_M_D_A($_POST['fh_ini']);
		$ff = Formato_Fecha_M_D_A($_POST['fh_fin']);
		$oficina = $_POST["oficina"];
		$id_dpto = $_POST["id_dpto"];
		$id_usuario = $_SESSION["ses_Id"]  ; 
		$id_rol  = $_SESSION["ses_RolesId"];
		$id_usuario_ = $_POST['id_usuario'] > 0 ? $_POST['id_usuario'] : '0';
		$condicion_usuario = $id_usuario_ > 0 ? " AND V.ID_USUARIO = $id_usuario_" : '';
		$zonas ='';

		if ( $id_rol !=1) {

			$datosZonas  = GenerarArray("SELECT  
									ZONA_VENTAS 
									FROM T_USUARIOS_ZONAS 
									WHERE ID_USUARIO = ".$id_usuario,'');
			$zonas = array();

			foreach ($datosZonas as $fila) {
				$zonas[] = $fila['ZONA_VENTAS'];
			}
			$zonas = " AND   O.ZONA_VENTAS IN('" . implode("','", $zonas) . "')";
		}
			
		

		/*  
@$_SESSION["ses_Login"]     = ($usuario[0]['LOGIN']); 
							@$_SESSION["ses_Id"] 	    = $usuario[0]['ID'];
							@$_SESSION["ses_Email"]	    = $usuario[0]['EMAIL'];
							@$_SESSION["ses_DepId"]     = $usuario[0]['ID_DPTO'];
							@$_SESSION["ses_CodSap"]    = $usuario[0]['CODIGO_SAP'];
							@$_SESSION["ses_RolesId"]   = $usuario[0]['ROLES_ID'];

		*/

$sql=" SELECT 
    T.ID AS ID_VEN,
    V.ID_USUARIO,
	U.NOMBRES+' '+U.APELLIDOS AS NOMBRES,
    V.estado_visita,
    V.CODIGO_SAP_CLI,
    facturado=(SELECT 
					ISNULL(SUM(VF.P_NETO),0) 
				FROM V_FACTURACION VF 
				WHERE VF.CODIGO_SAP=C.CODIGO_SAP 
				AND  CAST(VF.FECHA_PEDIDO AS DATE) = CAST(V.FECHA_VISITA AS DATE) 
				AND  VF.USUARIO=T.[LOGIN] ),
      V.TIPO_GESTION,
      CONVERT(VARCHAR(30),V.FECHA_VISITO,120) AS fecha_fin_gestion,
      CONVERT(VARCHAR(30),V.FECHA_INI_GESTION,120) AS fecha_ini_gestion,
      ISNULL(DATEDIFF(SECOND,V.FECHA_INI_GESTION,V.FECHA_VISITO),0) AS minutos_gestion,
      pedido =ISNULL((
						SELECT 
						SUM(PP.VALOR)
						FROM T_PEDIDOS PP
						WHERE PP.CODIGO_SAP=V.CODIGO_SAP_CLI 
								AND PP.USUARIO=U.[LOGIN]
								AND CAST(PP.FECHA_PEDIDO AS DATE) = CAST(V.FECHA_VISITA AS DATE) 
      ),0),
   O.ZONA_VENTAS as zona,
   cliente = ISNULL((
						SELECT 
						SUM(CASE WHEN PP.VALOR>0 THEN 1 ELSE 0 END)
						FROM T_PEDIDOS PP
						WHERE PP.CODIGO_SAP=V.CODIGO_SAP_CLI 
								AND PP.USUARIO=U.[LOGIN]
								AND CAST(PP.FECHA_PEDIDO AS DATE) = CAST(V.FECHA_VISITA AS DATE) 
      ),0)
   INTO #DATOS 
  FROM T_VISITAS_VENDEDOR V WITH (NOLOCK)
  INNER JOIN T_USUARIOS T WITH (NOLOCK) ON T.ID = V.ID_USUARIO
  INNER JOIN T_USUARIOS U WITH (NOLOCK) ON U.ID=V.ID_USUARIO
  LEFT  JOIN T_TERCEROS C WITH (NOLOCK) ON C.CODIGO_SAP = V.CODIGO_SAP_CLI
  LEFT  JOIN T_TERCEROS_ORGANIZACION   O WITH (NOLOCK) ON O.CODIGO_SAP=C.CODIGO_SAP AND O.CANAL_DISTRIBUCION='10'
  AND  O.OFICINA_VENTAS=T.OFICINA_VENTAS
  
  WHERE   
    CAST(V.FECHA_VISITA AS DATE)>=CAST( '$fi' AS DATE) 
    AND   CAST(V.FECHA_VISITA AS DATE) <=CAST( '$ff' AS DATE)
    AND   T.OFICINA_VENTAS='$oficina' 
    AND   U.ID_DPTO=$id_dpto
    $condicion_usuario
    
ORDER BY
    V.ID_USUARIO,
    CASE 
        WHEN V.FECHA_INI_GESTION IS NULL THEN 1
        ELSE 0
    END,
    V.FECHA_INI_GESTION 
    
  SELECT
    D.*,

    HORA_MIN = CAST(
        (
            SELECT MIN(fecha_ini_gestion)
            FROM #DATOS X
            WHERE X.ID_USUARIO = D.ID_USUARIO
              AND CAST(X.fecha_ini_gestion AS DATE) = CAST(D.fecha_ini_gestion AS DATE)
        ) AS TIME
    ),

    HORA_FIN = CAST(
        (
            SELECT MAX(fecha_fin_gestion)
            FROM #DATOS X
            WHERE X.ID_USUARIO = D.ID_USUARIO
              AND CAST(X.fecha_ini_gestion AS DATE) = CAST(D.fecha_ini_gestion AS DATE)
        ) AS TIME
    ),

    DIF = DATEDIFF(
            HOUR,
            (
                SELECT MIN(fecha_ini_gestion)
                FROM #DATOS X
                WHERE X.ID_USUARIO = D.ID_USUARIO
                  AND CAST(X.fecha_ini_gestion AS DATE)=CAST(D.fecha_ini_gestion AS DATE)
            ),
            (
                SELECT MAX(fecha_fin_gestion)
                FROM #DATOS X
                WHERE X.ID_USUARIO = D.ID_USUARIO
                  AND CAST(X.fecha_ini_gestion AS DATE)=CAST(D.fecha_ini_gestion AS DATE)
            )
         ),

    TIEMPO_MUERTO_SEGUNDOS =
        CASE
            WHEN LAG(fecha_fin_gestion) OVER
            (
                PARTITION BY ID_USUARIO, CAST(fecha_ini_gestion AS DATE)
                ORDER BY fecha_ini_gestion
            ) IS NULL
            THEN 0

            ELSE DATEDIFF
            (
                SECOND,
                LAG(fecha_fin_gestion) OVER
                (
                    PARTITION BY ID_USUARIO, CAST(fecha_ini_gestion AS DATE)
                    ORDER BY fecha_ini_gestion
                ),
                fecha_ini_gestion
            )
        END,

    TIEMPO_MUERTO_HORAS =
        CASE
            WHEN LAG(fecha_fin_gestion) OVER
            (
                PARTITION BY ID_USUARIO, CAST(fecha_ini_gestion AS DATE)
                ORDER BY fecha_ini_gestion
            ) IS NULL
            THEN 0

            ELSE CAST
            (
                DATEDIFF
                (
                    MINUTE,
                    LAG(fecha_fin_gestion) OVER
                    (
                        PARTITION BY ID_USUARIO, CAST(fecha_ini_gestion AS DATE)
                        ORDER BY fecha_ini_gestion
                    ),
                    fecha_ini_gestion
                ) / 60.0
            AS DECIMAL(18,2))
        END,

    Z.zona_descripcion

FROM #DATOS D
LEFT JOIN T_ZONAS_VENTAS Z
    ON Z.ZONA_VENTAS = D.zona

ORDER BY
    D.ID_USUARIO,
    CAST(D.fecha_ini_gestion AS DATE),
    D.fecha_ini_gestion;

	  ";


	$datos = GenerarArray($sql,'');

	echo  json_encode($datos);

	break;
}