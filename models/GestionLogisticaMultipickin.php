<?php
include('funciones.php');
session_start();
conectar();
function aplicarUtf8Decode($array) {
    return array_map(function($item) {
        if (is_array($item)) {
            // Aplicar recursivamente si el elemento es otro array
            return aplicarUtf8Decode($item);
        } elseif (is_string($item)) {
            // Aplicar utf8_decode si el elemento es un string
            return utf8_decode($item);
        }
        return $item;
    }, $array);
}

switch($_POST['op']){
	case 'ESTADO_PICKING':{
		$almacen = $_POST['alm'];
		$fh_ini  = $_POST['fh_ini'];
		$fh_fin  = $_POST['fh_fin'];
		$sp = mssql_init('P_GESTION_MULTIPICKING_S_JUL2024');
		      mssql_bind($sp, '@ALMACEN',$almacen, SQLVARCHAR,false, false);
			  mssql_bind($sp, '@FH_INI' ,$fh_ini,  SQLVARCHAR,false, false);
              mssql_bind($sp, '@FH_FIN' ,$fh_fin,  SQLVARCHAR,false, false);

        $res_sp=mssql_execute($sp);

		echo json_encode( GenerarArray($res_sp, 'SP') );

	}break;
	
	case 'ESTADO_PICKING2':{
		$almacen = $_POST['alm'];
		$fh_ini  = $_POST['fh_ini'];
		$fh_fin  = $_POST['fh_fin'];
		$sp = mssql_init('P_GESTION_MULTIPICKING_S_JUL2024');
		      mssql_bind($sp, '@ALMACEN',$almacen, SQLVARCHAR,false, false);
			  mssql_bind($sp, '@FH_INI' ,$fh_ini,  SQLVARCHAR,false, false);
              mssql_bind($sp, '@FH_FIN' ,$fh_fin,  SQLVARCHAR,false, false);

        $res_sp=mssql_execute($sp);

		echo json_encode( GenerarArray($res_sp, 'SP') );

	}break;
	
	case 'ESTADO_PICKING_EXPORTAR':{
		$almacen = $_POST['alm'];
		$fh_ini  = $_POST['fh_ini'];
		$fh_fin  = $_POST['fh_fin'];
		$sp = mssql_init('P_GESTION_MULTIPICKING_S');
		      mssql_bind($sp, '@ALMACEN',$almacen, SQLVARCHAR,false, false);
			  mssql_bind($sp, '@FH_INI' ,$fh_ini,  SQLVARCHAR,false, false);
              mssql_bind($sp, '@FH_FIN' ,$fh_fin,  SQLVARCHAR,false, false);

        $res_sp=mssql_execute($sp);

		echo json_encode( GenerarArray($res_sp, 'SP') );

	}break;
	
	 
	
	case 'Consultar_ot_sin_iniciar':{
		$almacen = $_POST['alm'];
		$fh_ini  = $_POST['fh_ini'];
		$fh_fin  = $_POST['fh_fin'];
	    $sql  = "SELECT
						TSO.NUMERO_OT ,
						TSO.ALMACEN ,
						TSO.PRIORIDAD,
						TT.CODIGO_SAP,
						COUNT(TSOD.CODIGO_MATERIAL) AS ITEMS,
						SUM(TSOD.CANTIDAD) AS PRODUCTOS,
						SUBSTRING(UBICACION_PROCEDE, 0, 4) AS UBICACION,
    					FORMAT(TSO.FECHA_HORA, 'yyyy-MM-dd HH:mm:ss') AS FECHA_CREACION,
						ISNULL(UPPER(TP.NOTA),
						'') AS NOTA,
						TT.CIUDAD AS CIUDAD
					FROM
						T_SEPARACION_OT tso
					INNER JOIN T_SEPARACION_OT_DETALLE tsod ON
						TSOD.NUMERO_OT = TSO.NUMERO_OT
					INNER JOIN T_PEDIDOS tp ON
						TP.NUMERO = TSOD.PEDIDO
					INNER JOIN T_TERCEROS tt ON TT.CODIGO_SAP= tp.CODIGO_SAP  
				WHERE
					tso.MULTIPICKING = 'Y'
					AND TSO.TIPO_SEPARACION IS NULL
					AND TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO =601
					AND TSO.INICIO_PICKING IS NULL
					AND CAST(TSO.FECHA_CREACION AS DATE) BETWEEN '".$fh_ini."' AND '".$fh_fin."'  
				GROUP BY
					TSO.NUMERO_OT ,
					TSO.ALMACEN ,
					TSO.PRIORIDAD,
					TSO.FECHA_HORA,
					TP.NOTA ,
					SUBSTRING(UBICACION_PROCEDE, 0, 4),
					TT.CIUDAD, 
					TT.CODIGO_SAP  
				   ORDER BY TT.CIUDAD ASC, TT.CODIGO_SAP ASC, TSO.PRIORIDAD DESC";	
								   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break; 

	case 'SEPARADORES_MULTIPICKING':{
		if($_POST['almacen']=='D01') {$ofi_sep='1100';} else {$ofi_sep='1200';}
		$sql  = "SELECT
	ID,
	LOGIN
FROM
	T_USUARIOS tu
WHERE
	ID_DPTO = '2'
	AND ESTADO = 'A'
	AND OFICINA_VENTAS = '".$ofi_sep."'
	AND (tu.CALLE != '0'
		and tu.CALLE != '' )
ORDER BY
	LOGIN ASC ";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;
	

	case 'ESTADOS_SEPARADO_CALLE':{
		$sql  = "SELECT
	TSOD.NUMERO_OT ,
	TSOD.CODIGO_MATERIAL ,
	TM.DESCRIPCION ,
	TSOD.CANTIDAD ,
	TSOD.CANTIDAD_SEPARADA ,
	TSOD.UBICACION_PROCEDE 
from
	T_SEPARACION_OT_DETALLE tsod  
	INNER JOIN T_MATERIALES tm ON TM.CODIGO_MATERIAL =tsod.CODIGO_MATERIAL 
	WHERE TSOD.NUMERO_OT ='".$_POST["ot"]."' AND  SUBSTRING(UBICACION_PROCEDE,0,4)='".$_POST["calle"]."'  ";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;

	case 'ESTADOS_CANASTAS':{
		$sql  = "SELECT
		T.OT,
		TU.[LOGIN] as USUARIO,
		T.CANASTA,
		T.ESTADO,
		T.CALLE,
		T.CALLE_CONSOLIDADO, 
		CONVERT(varchar,T.FECHA_CONSOLIDADO,20) as FECHA_CONSOLIDADO  
	from
		T_SEPARACION_CANASTAS t
	inner join t_usuarios tu on
		tu.ID = t.ID_USR
	where
		t.OT = '".$_POST["ot"]."' 
	order by
		T.FECHA_CONSOLIDADO ASC  ";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;

	
	case 'LISTAR_FACTURAS_AUDITABLES':{
		// Formatear fechas para SQL Server (convertir de YYYY-MM-DD a formato SQL Server)
		$fh_ini = date('Y-m-d 00:00:00', strtotime($_POST['fh_ini']));
		$fh_fin = date('Y-m-d 23:59:59', strtotime($_POST['fh_fin']));
		$almacen = $_POST['almacen'];
		
		$sql = "SELECT 
				T.OT,
				T.almacen,
				D.CANTIDAD,
				D.SKUS,
				CONVERT(varchar(20), T.FECHAI_EMPAQUE, 20) AS FECHAI_EMPAQUE,
				CONVERT(varchar(20), T.FECHAF_EMPAQUE, 20) AS FECHAF_EMPAQUE,
				MAX(T.ESTADO) AS ESTADO,
				CASE
					WHEN COUNT(tafe.ESTADO) > 0 THEN 'S'
					ELSE 'N'
				END AS AUDITAR
			FROM T_SEPARACION_CANASTAS T
			LEFT JOIN T_EMPAQUE TE 
				ON TE.NUMERO_OT = T.OT
			LEFT JOIN T_USUARIOS TU 
				ON TU.ID = TE.ID_USUARIO
			LEFT JOIN (
				SELECT numero_ot, almacen, 
					SUM(cantidad) AS CANTIDAD,
					COUNT(DISTINCT codigo_material) AS SKUS
				FROM T_SEPARACION_OT_DETALLE
				GROUP BY numero_ot, almacen
			) D 
				ON D.numero_ot = T.OT 
			AND D.almacen   = T.almacen
			LEFT JOIN T_AUDITORIA_FACTURACION_ENCABEZADO tafe on tafe.ot = t.ot
			WHERE T.FECHA BETWEEN CONVERT(datetime, '$fh_ini', 120) AND CONVERT(datetime, '$fh_fin', 120)
			AND T.almacen = '$almacen'
			AND T.estado < 4
			GROUP BY T.OT, T.almacen, D.CANTIDAD, D.SKUS, T.FECHAI_EMPAQUE, T.FECHAF_EMPAQUE
			ORDER BY T.FECHAF_EMPAQUE ASC;";
							   		   

		$resultado = mssql_query($sql);
		$filas = array();
		while ($fila = mssql_fetch_array($resultado)) {
			$filas[] = $fila;
		}
		echo json_encode(aplicarUtf8Decode($filas));
		mssql_close();
	}break;

	case 'ESTADOS_CANASTAS_EMPAQUE':{
		$sql  = " SELECT
		T.OT,
		TU.[LOGIN] as USUARIO,
		T.CANASTA,
		T.ESTADO , 
		T.CALLE,
		T.CALLE_CONSOLIDADO,
		CONVERT(varchar,T.FECHAI_EMPAQUE , 20) as FECHAI_EMPAQUE,
		CONVERT(varchar,T.FECHAF_EMPAQUE,20) as FECHAF_EMPAQUE  
	from
		T_SEPARACION_CANASTAS t
	INNER JOIN T_EMPAQUE te ON TE.NUMERO_OT = T.OT  
	inner join t_usuarios tu on
		tu.ID = te.ID_USUARIO 
	where
		t.OT = '".$_POST["ot"]."' 
	order by
		T.FECHAF_EMPAQUE  ASC  ";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;

	case 'REPORTES_AUDITORIA_GENERAL':{
		$fh_ini  = $_POST['fh_ini'];
		$fh_fin  = $_POST['fh_fin'];
		$ofi_sep = $_POST['ofi_sep'];
		$sql  = "SELECT
					tafe.NUMERO_AUDITORIA,
					tpdf.NUMERO_FACTURA,  
					SUM(tpdf.CANTIDAD - tpdf.CANTIDAD_AUDITADA) AS DIFERENCIA,
					tafe.AUDITA,
					tu.LOGIN,
					TAFE.FECHA_INICIO,
					TAFE.FECHA_FIN,
					-- Verificamos si existen registros en el log con novedades
					CASE 
						WHEN EXISTS (
							SELECT 1 FROM T_LOG_AUDITORIA_FACTURACION_DETALLE logtb 
							WHERE logtb.NUMERO_AUDITORIA = tafe.NUMERO_AUDITORIA 
							AND logtb.ESTADO <> 'BIEN PRODUCTO CORRECTO'
						) THEN 'S' 
						ELSE 'N' 
					END AS TIENE_NOVEDAD
				FROM
					T_PEDIDOS_FACTURA_DETALLE tpdf
				INNER JOIN T_AUDITORIA_FACTURACION_ENCABEZADO tafe
					ON tafe.NUMERO_FACTURA = tpdf.NUMERO_FACTURA
				INNER JOIN T_USUARIOS tu
					ON tu.ID = tafe.AUDITA
				WHERE 
				  tafe.OFICINA  = '$ofi_sep'
				AND CAST(tafe.FECHA_INICIO AS DATE) BETWEEN '$fh_ini' AND '$fh_fin'
				GROUP BY tafe.NUMERO_AUDITORIA,
					tpdf.NUMERO_FACTURA,
					tafe.AUDITA,
					tu.LOGIN,
					TAFE.FECHA_INICIO,
					TAFE.FECHA_FIN";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;
	case 'REPORTES_AUDITORIA_DETALLE':{ 	
		$auditoria = $_POST['auditoria'];		
		$sql  = "SELECT
					tafe.NUMERO_AUDITORIA ,
					tpdf.NUMERO_FACTURA,
					tpdf.POSICION_FACTURA,
					tpdf.CODIGO_MATERIAL,
					tm.DESCRIPCION AS DESCRIPCION_MATERIAL,
					tpdf.CANTIDAD,
					tpdf.CANTIDAD_AUDITADA,
					(tpdf.CANTIDAD - tpdf.CANTIDAD_AUDITADA) AS DIFERENCIA,
					tafe.AUDITA,
					tu.LOGIN,
					TAFE.FECHA_INICIO ,
					TAFE.FECHA_FIN 
				FROM
					T_PEDIDOS_FACTURA_DETALLE tpdf
				INNER JOIN T_MATERIALES tm
					ON tm.CODIGO_MATERIAL = tpdf.CODIGO_MATERIAL
				INNER JOIN T_AUDITORIA_FACTURACION_ENCABEZADO tafe
					ON tafe.NUMERO_FACTURA = tpdf.NUMERO_FACTURA
				INNER JOIN T_USUARIOS tu
					ON tu.ID = tafe.AUDITA
				WHERE
					tafe.NUMERO_AUDITORIA = '$auditoria'";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;

	case 'REPORTES_AUDITORIA_LOG':{ 	
		$auditoria = $_POST['auditoria'];		
		$sql  = "SELECT
				NUMERO_AUDITORIA,
				CODIGO_MATERIAL,
				EAN,
				CANTIDAD,
				FECHA,
				ESTADO
			FROM
				T_LOG_AUDITORIA_FACTURACION_DETALLE afd
			WHERE 
				afd.numero_auditoria = '$auditoria'";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;

	case 'B_PEDIDOS':{
		$sql  = "SELECT T.NUMERO_OT,
		SUBSTRING(T.UBICACION_PROCEDE, 0, 4),
		O.PRIORIDAD,
		TT.CODIGO_SAP,
		TT.DEPARTAMENTO,
		TT.CIUDAD,
		L.[LOGIN] USU_SEPARA,
		INICIO_SEPARACION =
		(
		  SELECT TOP 1 TSD.INICIO
		  FROM T_SEPARACION_OT_DETALLE TSD
		  WHERE TSD.NUMERO_OT = T.NUMERO_OT AND
				TSD.ALMACEN = T.ALMACEN AND
				TSD.ID_USR = T.ID_USR
		  ORDER BY TSD.INICIO DESC
		),
		FIN_SEPARACION =
		(
		  SELECT TOP 1 TSD.FIN
		  FROM T_SEPARACION_OT_DETALLE TSD
		  WHERE TSD.NUMERO_OT = T.NUMERO_OT AND
				TSD.ALMACEN = T.ALMACEN AND
				TSD.ID_USR = T.ID_USR
		  ORDER BY TSD.INICIO ASC
		),
		INICIO_CONSOLIDACION =
		(
		  SELECT TOP 1 TSC.FECHA_CONSOLIDADO
		  FROM T_SEPARACION_CANASTAS TSC
		  WHERE TSC.OT = T.NUMERO_OT AND
				TSC.ALMACEN = T.ALMACEN AND
				TSC.ID_USR = T.ID_USR
		  ORDER BY TSC.FECHA_CONSOLIDADO DESC
		),
		FIN_CONSOLIDACION =
		(
		  SELECT TOP 1 TPF.FECHA_HORA
		  FROM T_PEDIDOS_FACTURA TPF
		  WHERE TPF.NUMERO_FACTURA = O.NUMERO_FACTURA
		),
		INICIO_EMPAQUE =
		(
		  SELECT TOP 1 TSC2.FECHAI_EMPAQUE
		  FROM T_SEPARACION_CANASTAS TSC2
		  WHERE TSC2.OT = T.NUMERO_OT AND
				TSC2.ALMACEN = T.ALMACEN AND
				TSC2.ID_USR = T.ID_USR
		  ORDER BY TSC2.FECHAI_EMPAQUE DESC
		),
		FIN_EMPAQUE =
		(
		  SELECT TOP 1 TSC2.FECHAF_EMPAQUE
		  FROM T_SEPARACION_CANASTAS TSC2
		  WHERE TSC2.OT = T.NUMERO_OT AND
				TSC2.ALMACEN = T.ALMACEN AND
				TSC2.ID_USR = T.ID_USR
		  ORDER BY TSC2.FECHAF_EMPAQUE DESC
		),
		PREDESPACHO =
		(
		  SELECT TOP 1 TSC2.FECHAF_EMPAQUE
		  FROM T_SEPARACION_CANASTAS TSC2
		  WHERE TSC2.OT = T.NUMERO_OT AND
				TSC2.ALMACEN = T.ALMACEN AND
				TSC2.ID_USR = T.ID_USR
		  ORDER BY TSC2.FECHAF_EMPAQUE DESC
		),
		POSTDESPACHO =
		(
		  SELECT TOP 1 TSC2.FECHAF_EMPAQUE
		  FROM T_SEPARACION_CANASTAS TSC2
		  WHERE TSC2.OT = T.NUMERO_OT AND
				TSC2.ALMACEN = T.ALMACEN AND
				TSC2.ID_USR = T.ID_USR
		  ORDER BY TSC2.FECHAF_EMPAQUE DESC
		)
 FROM T_SEPARACION_OT_DETALLE T
	  INNER JOIN T_SEPARACION_OT O ON O.NUMERO_OT = T.NUMERO_OT AND T.ALMACEN = O.ALMACEN
	  INNER JOIN T_PEDIDOS P  ON P.NUMERO = T.PEDIDO
	  INNER JOIN T_TERCEROS TT ON TT.CODIGO_SAP=P.CODIGO_SAP
	  LEFT JOIN T_USUARIOS L ON (L.ID = T.ID_USR)
 WHERE O.MULTIPICKING = 'Y' AND
	   O.ANULADO = 0 AND
       CAST( O.FECHA_HORA  AS DATE) BETWEEN '".$_POST["fh_ini"]."' AND '".$_POST["fh_fin"]."' 
 GROUP BY T.NUMERO_OT,
		  O.PRIORIDAD,
		  TT.CIUDAD,         
		  TT.DEPARTAMENTO,
		  T.ALMACEN,
		  TT.CODIGO_SAP,
		  SUBSTRING(T.UBICACION_PROCEDE, 0, 4),
		  L.[LOGIN],
		  T.ID_USR,
		  O.NUMERO_FACTURA
 ORDER BY O.PRIORIDAD DESC,
 T.NUMERO_OT DESC,
		  SUBSTRING(T.UBICACION_PROCEDE, 0, 4) ASC
		   ";					   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;
	case 'Cambio_prioridad_ot': {
		// Decodificar los datos JSON enviados desde JavaScript
		$ot_data = json_decode($_POST["ot_data"], true);
		$prioridad = $_POST["prioridad"];
	
		// Función para escapar datos para prevenir inyecciones SQL
		function mssql_escape_string($data) {
			// Escapar comillas simples y dobles
			return str_replace(array("'", '"'), array("''", '\"'), $data);
		}
	
		if (is_array($ot_data)) {
			conectar(); // Establecer la conexión a la base de datos
	
			foreach ($ot_data as $ot) {
				$numero_ot = mssql_escape_string($ot['numero_ot']);
				$almacen = mssql_escape_string($ot['almacen']);
	
				// Construir la consulta SQL
				$sql = "UPDATE T_SEPARACION_OT SET PRIORIDAD = '" . mssql_escape_string($prioridad) . "' WHERE NUMERO_OT = '" . $numero_ot . "' AND ALMACEN = '" . $almacen . "'";
				
				// Ejecutar la consulta SQL
				$result = mssql_query($sql);
	
				// Verificar si la consulta fue exitosa
				if (!$result) {
					echo json_encode(["status" => "error", "message" => "Error en la actualización: " . mssql_get_last_message()]);
					mssql_close();
					exit();
				}
			}
	
			mssql_close(); // Cerrar la conexión a la base de datos
			echo json_encode(["status" => "success"]);
		} else {
			echo json_encode(["status" => "error", "message" => "Datos de OT inválidos"]);
		}
	}
	break;

	
	case 'Asignar_separador_ot': {
		$ot_data = json_decode($_POST["ot_data"], true);
		$separador = $_POST["separador"];
	
		function mssql_escape_string($data) {
			return str_replace(array("'", '"'), array("''", '\"'), $data);
		}
	
		if (is_array($ot_data)) {
			conectar();
	
			$errores = [];
			foreach ($ot_data as $ot) {
				$numero_ot = mssql_escape_string($ot['numero_ot']);
				$asigno = mssql_escape_string($_SESSION["ses_Login"]);
				$almacen = mssql_escape_string($ot['almacen']);
				$ubicacion = mssql_escape_string($ot['ubicacion']);
				
				// Inicia el procedimiento almacenado
				$sp = mssql_init('P_SEPARACION_ASIGNA_SEPARADOR');
				mssql_bind($sp, '@ALMACEN', $almacen, SQLVARCHAR, false, false);
				mssql_bind($sp, '@NUMERO_OT', $numero_ot, SQLVARCHAR, false, false);
				mssql_bind($sp, '@ASIGNO', $asigno, SQLVARCHAR, false, false);
				mssql_bind($sp, '@UBICACION', $ubicacion, SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID_USUARIO', $separador, SQLINT4, false, false);
			
				$result = mssql_execute($sp);
			
				// Revisar si la ejecución del procedimiento falló
				if (!$result) {
					$errores[] = [
						"numero_ot" => $numero_ot,
						"error" => mssql_get_last_message()
					];
				} else {
					mssql_free_result($result); // Libera recursos de la consulta
				}
				
				mssql_free_statement($sp); // Libera el procedimiento almacenado
			}
			
	
			mssql_close();
	
			if (!empty($errores)) {
				echo json_encode(["status" => "error", "errores" => $errores]);
			} else {
				echo json_encode(["status" => "success"]);
			}
		} else {
			echo json_encode(["status" => "error", "message" => "Datos de OT inválidos"]);
		}
	}
  	
	break;
	
	

	case 'Guardar_edicion_ot':{
		if($_POST["tipo"]=='N'){
		$sql  = "UPDATE T_SEPARACION_OT SET MULTIPICKING=null , PRIORIDAD='".$_POST["prioridad"]."' WHERE NUMERO_OT = '".$_POST["ot"]."'";			   		   
		}
		elseif($_POST["tipo"]=='Y')
		{
			$sql  = "UPDATE T_SEPARACION_OT SET MULTIPICKING='".$_POST["tipo"]."', PRIORIDAD='".$_POST["prioridad"]."' WHERE NUMERO_OT = '".$_POST["ot"]."'";			   		   
		}conectar();   
		mssql_query($sql);
		mssql_close();
	}break; 
	
	case 'Cargar_ot_a_editar':{
		$sql  = " SELECT
		MULTIPICKING,
		PRIORIDAD,
		NUMERO_OT,
		CASE 
			WHEN INICIO_PICKING IS NULL THEN 0
			ELSE 1
		END AS INICIADO 
	FROM
		T_SEPARACION_OT tso
	WHERE
		tso.NUMERO_OT = '".$_POST["ot"]."'";			   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;
	case 'B_PEDIDOS_MULTIPICKING':{
		$sp  = mssql_init('P_PEDIDOS_LOGISTICA_S');
			   mssql_bind($sp, '@FECHA_INI', mb_strtoupper(Formato_Fecha_M_D_A($_POST["fh_ini"]), "UTF-8"), SQLVARCHAR, false, false);	
			   mssql_bind($sp, '@FECHA_FIN', mb_strtoupper(Formato_Fecha_M_D_A($_POST["fh_fin"]), "UTF-8"), SQLVARCHAR, false, false);				
			   mssql_bind($sp, '@OFICINA',   mb_strtoupper($_POST["oficina"],"UTF-8"), SQLVARCHAR, false, false);			
			   mssql_bind($sp, '@ALMACEN',   mb_strtoupper($_POST["almacen"],"UTF-8"), SQLVARCHAR, false, false);					   		   
		$r   = mssql_execute($sp);
		echo json_encode(GenerarArray($r,'SP'));
		mssql_close();
	}break;
	 case "P_PEDIDOS_REP_EMPAQUE_S":
		 $sp      = mssql_init('P_PEDIDOS_REP_EMPAQUE_S');			
		            mssql_bind($sp, '@OFICINA',   mb_strtoupper($_SESSION["ses_OfcVentas"],"UTF-8"), SQLVARCHAR, false, false);					   
		 $query   = mssql_execute($sp);
		 $datos=array();
		 while($row = mssql_fetch_assoc($query)){
			$datos[] = array(   
			                  'numero_factura'  =>$row['NUMERO_FACTURA'],
							  'horas'           =>$row['HORAS'],
							  'n_paquetes'      =>$row['N_PAQUETES'],
							  'n_cajas'         =>$row['N_CAJAS'],
							  'fecha_inicio'    =>$row['FECHA_INICIO'],
							  'usuario'         =>strtoupper(utf8_decode($row['USUARIO'])), 
							  'cliente'         =>strtoupper(utf8_decode($row['CLIENTE'])), 
							  'valor'           =>$row['VALOR'],
							  'login'         =>strtoupper(utf8_decode($row['LOGIN'])), 
                            );
			}
		echo json_encode($datos);	
		 
	 break;

	case 'GUARDAR_AUDITABLES': {
		// Recibir los datos de las OTs seleccionadas
		$ot_data = json_decode($_POST["ot_data"], true);
		
		// Registro para depuración
		error_log("Datos recibidos en GUARDAR_AUDITABLES: " . print_r($ot_data, true));
		
		if (is_array($ot_data)) {
			$errores = [];
			$exitos = [];
			
			foreach ($ot_data as $ot) {
				$numero_ot = isset($ot['OT']) ? $ot['OT'] : '';
				// Usar directamente oficina_audit en lugar de almacen
				$ofi = isset($ot['oficina_audit']) ? $ot['oficina_audit'] : '';
				
				// Verificar si ya existe un registro para esta OT
				$check_sql = "SELECT COUNT(*) AS existe FROM MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO WHERE OT = '$numero_ot'";
				$check_result = mssql_query($check_sql);
				$check_row = mssql_fetch_array($check_result);
				
				if ($check_row['existe'] > 0) {
					// Actualizar registro existente
					$sql = "UPDATE MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO 
						   SET ESTADO = 'P', 
						   OFICINA = '$ofi',
						   FECHA_INICIO = GETDATE() 
						   WHERE OT = '$numero_ot'";
				} else {
					// Insertar nuevo registro
					$sql = "INSERT INTO MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO 
							(OFICINA, TIPO_FACTURA, NUMERO_FACTURA, AUDITA, FECHA_INICIO, FECHA_FIN, ESTADO, OT) 
							VALUES 
							('$ofi', '', '', '', GETDATE(), NULL, 'P', '$numero_ot')";
				}
				
				$result = mssql_query($sql);
				
				// Verificar si la consulta fue exitosa
				if (!$result) {
					$errores[] = [
						"numero_ot" => $numero_ot,
						"error" => mssql_get_last_message()
					];
				} else {
					$exitos[] = $numero_ot;
				}
			}
			
			if (!empty($errores)) {
				echo json_encode(["status" => "error", "errores" => $errores, "exitos" => $exitos]);
			} else {
				echo json_encode(["status" => "success", "exitos" => $exitos]);
			}
		} else {
			echo json_encode(["status" => "error", "message" => "Datos de OT inválidos"]);
		}
		
		mssql_close();
	}break; 
	
	 case "P_PEDIDOS_REP_EMPAQUE_S":
		 $sp      = mssql_init('P_PEDIDOS_REP_EMPAQUE_S');			
		            mssql_bind($sp, '@OFICINA',   mb_strtoupper($_SESSION["ses_OfcVentas"],"UTF-8"), SQLVARCHAR, false, false);					   
		 $query   = mssql_execute($sp);
		 $datos=array();
		 while($row = mssql_fetch_assoc($query)){
			$datos[] = array(   
			                  'numero_factura'  =>$row['NUMERO_FACTURA'],
							  'horas'           =>$row['HORAS'],
							  'n_paquetes'      =>$row['N_PAQUETES'],
							  'n_cajas'         =>$row['N_CAJAS'],
							  'fecha_inicio'    =>$row['FECHA_INICIO'],
							  'usuario'         =>strtoupper(utf8_decode($row['USUARIO'])), 
							  'cliente'         =>strtoupper(utf8_decode($row['CLIENTE'])), 
							  'valor'           =>$row['VALOR'],
							  'login'         =>strtoupper(utf8_decode($row['LOGIN'])), 
			                            );
			}
		echo json_encode($datos);	
		 
	 break;
}
?>