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
		$sp = mssql_init('P_GESTION_MULTIPICKING_S_MARZO_2025');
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
		$sp = mssql_init('P_GESTION_MULTIPICKING_S_MARZO_2025');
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
		$organizacion = $_POST['organizacion'];
		$zonas = isset($_POST['zonas']) ? $_POST['zonas'] : [];
		$hora = isset($_POST['hora']) ? $_POST['hora'] : '';
		$cliente = isset($_POST['Cliente']) ? $_POST['Cliente'] : '';
		$filtro_cliente = "";
        $filtro_hora = "";
		$filtro = "";

		if (!empty($zonas)) {
			// Escapas cada zona y pones comillas para la consulta
			$zonas_filtradas = array_map(function($zona) {
				return "'".addslashes($zona)."'";
			}, $zonas);
		
			// Implodes con coma
			$zonas_str = implode(",", $zonas_filtradas);
		
			$filtro = "AND TTO.ZONA_VENTAS IN ($zonas_str)";
		}
		
		
		if (!empty($hora)) {
			// Asegúrate que tenga formato HH:MM
			$hora = addslashes($hora); 
			// Construyes el filtro de hora
			$filtro_hora = "AND CAST(TSO.FECHA_HORA AS TIME) <= '$hora'";
		} 
		if (!empty($cliente)) {
			// Escapas por seguridad
			$cliente = addslashes($cliente);
			$filtro_cliente = "AND TT.CODIGO_SAP = '$cliente'";
		}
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
						TT.CIUDAD AS CIUDAD,
						TTO.ZONA_VENTAS,
						TTO.CONDICION_PAGO 
					FROM
						T_SEPARACION_OT tso
					INNER JOIN T_SEPARACION_OT_DETALLE tsod ON
						TSOD.NUMERO_OT = TSO.NUMERO_OT
					INNER JOIN T_PEDIDOS tp ON
						TP.NUMERO = TSOD.PEDIDO
					INNER JOIN T_TERCEROS tt ON TT.CODIGO_SAP= tp.CODIGO_SAP 
					INNER JOIN T_TERCEROS_ORGANIZACION tto ON
						TTO.CODIGO_SAP = TT.CODIGO_SAP AND TTO.ORGANIZACION_VENTAS ='".$organizacion."'
				WHERE
					tso.MULTIPICKING = 'Y'
					AND TSO.TIPO_SEPARACION IS NULL
					AND TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO =601
					AND TSO.INICIO_PICKING IS NULL
					AND CAST(TSO.FECHA_CREACION AS DATE) BETWEEN '".$fh_ini."' AND '".$fh_fin."' $filtro $filtro_hora $filtro_cliente

					
				GROUP BY
					TSO.NUMERO_OT ,
					TSO.ALMACEN ,
					TSO.PRIORIDAD,
					TSO.FECHA_HORA,
					TP.NOTA ,
					SUBSTRING(UBICACION_PROCEDE, 0, 4),
					TT.CIUDAD, 
					TT.CODIGO_SAP,
					TTO.ZONA_VENTAS,
					TTO.CONDICION_PAGO    
				   ORDER BY TT.CIUDAD ASC, TT.CODIGO_SAP ASC, TSO.PRIORIDAD DESC";	
								   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break; 


	
	case 'Filtrodroparis':{
		$almacen = $_POST['alm'];
		$fh_ini  = $_POST['fh_ini'];
		$fh_fin  = $_POST['fh_fin'];
		$organizacion = $_POST['organizacion'];
		$zonas = isset($_POST['zonas']) ? $_POST['zonas'] : [];
		$hora = isset($_POST['hora']) ? $_POST['hora'] : ''; 
		$filtro_cliente = "";
        $filtro_hora = "";
		$filtro = "";

		if (!empty($zonas)) {
			// Escapas cada zona y pones comillas para la consulta
			$zonas_filtradas = array_map(function($zona) {
				return "'".addslashes($zona)."'";
			}, $zonas);
		
			// Implodes con coma
			$zonas_str = implode(",", $zonas_filtradas);
		
			$filtro = "AND TTO.ZONA_VENTAS IN ($zonas_str)";
		}
		
		
		if (!empty($hora)) {
			// Asegúrate que tenga formato HH:MM
			$hora = addslashes($hora); 
			// Construyes el filtro de hora
			$filtro_hora = "AND CAST(TSO.FECHA_HORA AS TIME) <= '$hora'";
		} 
		 
			$filtro_cliente = "AND TT.CODIGO_SAP IN (select CODIGO_SAP from T_TERCEROS tt where tt.NIT ='8120051901')";
	 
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
						TT.CIUDAD AS CIUDAD,
						TTO.ZONA_VENTAS,
						TTO.CONDICION_PAGO 
					FROM
						T_SEPARACION_OT tso
					INNER JOIN T_SEPARACION_OT_DETALLE tsod ON  
						TSOD.NUMERO_OT = TSO.NUMERO_OT
					INNER JOIN T_PEDIDOS tp ON
						TP.NUMERO = TSOD.PEDIDO
					INNER JOIN T_TERCEROS tt ON TT.CODIGO_SAP= tp.CODIGO_SAP 
					INNER JOIN T_TERCEROS_ORGANIZACION tto ON
						TTO.CODIGO_SAP = TT.CODIGO_SAP AND TTO.ORGANIZACION_VENTAS ='".$organizacion."'
				WHERE
					tso.MULTIPICKING = 'Y'
					AND TSO.TIPO_SEPARACION IS NULL
					AND TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO =601
					AND TSO.INICIO_PICKING IS NULL
					AND CAST(TSO.FECHA_CREACION AS DATE) BETWEEN '".$fh_ini."' AND '".$fh_fin."' $filtro $filtro_hora $filtro_cliente
				GROUP BY
					TSO.NUMERO_OT ,
					TSO.ALMACEN ,
					TSO.PRIORIDAD,
					TSO.FECHA_HORA,
					TP.NOTA ,
					SUBSTRING(UBICACION_PROCEDE, 0, 4),
					TT.CIUDAD, 
					TT.CODIGO_SAP,
					TTO.ZONA_VENTAS,
					TTO.CONDICION_PAGO    
				   ORDER BY TT.CIUDAD ASC, TT.CODIGO_SAP ASC, TSO.PRIORIDAD DESC";	
								   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break; 


case 'Filtrocopifam':{
	$almacen = $_POST['alm'];
	$fh_ini  = $_POST['fh_ini'];
	$fh_fin  = $_POST['fh_fin'];
	$organizacion = $_POST['organizacion'];
	$zonas = isset($_POST['zonas']) ? $_POST['zonas'] : [];
	$hora = isset($_POST['hora']) ? $_POST['hora'] : ''; 
	$filtro_cliente = "";
	$filtro_hora = "";
	$filtro = "";

	if (!empty($zonas)) {
		// Escapas cada zona y pones comillas para la consulta
		$zonas_filtradas = array_map(function($zona) {
			return "'".addslashes($zona)."'";
		}, $zonas);
	
		// Implodes con coma
		$zonas_str = implode(",", $zonas_filtradas);
	
		$filtro = "AND TTO.ZONA_VENTAS IN ($zonas_str)";
	}
	
	
	if (!empty($hora)) {
		// Asegúrate que tenga formato HH:MM
		$hora = addslashes($hora); 
		// Construyes el filtro de hora
		$filtro_hora = "AND CAST(TSO.FECHA_HORA AS TIME) <= '$hora'";
	} 
	 
		$filtro_cliente = "AND TT.CODIGO_SAP IN (select CODIGO_SAP from T_TERCEROS tt where tt.NIT ='9011648427')";
 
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
					TT.CIUDAD AS CIUDAD,
					TTO.ZONA_VENTAS,
					TTO.CONDICION_PAGO 
				FROM
					T_SEPARACION_OT tso
				INNER JOIN T_SEPARACION_OT_DETALLE tsod ON  
					TSOD.NUMERO_OT = TSO.NUMERO_OT
				INNER JOIN T_PEDIDOS tp ON
					TP.NUMERO = TSOD.PEDIDO
				INNER JOIN T_TERCEROS tt ON TT.CODIGO_SAP= tp.CODIGO_SAP 
				INNER JOIN T_TERCEROS_ORGANIZACION tto ON
					TTO.CODIGO_SAP = TT.CODIGO_SAP AND TTO.ORGANIZACION_VENTAS ='".$organizacion."'
			WHERE
				tso.MULTIPICKING = 'Y'
				AND TSO.TIPO_SEPARACION IS NULL
				AND TSO.ALMACEN = '".$almacen."'
				AND TSO.CLASE_MOVIMIENTO =601
				AND TSO.INICIO_PICKING IS NULL
				AND CAST(TSO.FECHA_CREACION AS DATE) BETWEEN '".$fh_ini."' AND '".$fh_fin."' $filtro $filtro_hora $filtro_cliente
			GROUP BY
				TSO.NUMERO_OT ,
				TSO.ALMACEN ,
				TSO.PRIORIDAD,
				TSO.FECHA_HORA,
				TP.NOTA ,
				SUBSTRING(UBICACION_PROCEDE, 0, 4),
				TT.CIUDAD, 
				TT.CODIGO_SAP,
				TTO.ZONA_VENTAS,
				TTO.CONDICION_PAGO    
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
	

	

	case 'Zonas':{
		$oficina=$_POST['oficina'] ;
		$sql  = "SELECT ZONA_VENTAS, ZONA_DESCRIPCION
		FROM T_ZONAS_VENTAS tzv
		WHERE LEFT(tzv.ZONA_VENTAS, 2) = LEFT('".$oficina."', 2);";										  
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;
	case 'B_CLIENTES':{ 
		$sql = "SELECT TOP 5
				 T.NOMBRES+'-'+T.RAZON_COMERCIAL AS value, 
				 T.NIT,
				 T.NIT_DIGITO,
				   T.NIT_TIPO,
				 T.PERFIL_TRIBUTARIO,
				 T.CODIGO_SAP   
			   FROM T_TERCEROS t 
			   INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP
			   LEFT  JOIN T_TERCEROS L ON L.CODIGO_SAP = O.CODIGO_TELEVENDEDOR
			   LEFT  JOIN T_TERCEROS V ON V.CODIGO_SAP = O.CODIGO_VENDEDOR
			   WHERE 
			   O.ORGANIZACION_VENTAS = ".mb_strtoupper($_POST["org"], "UTF-8")." AND 
			   O.CANAL_DISTRIBUCION  = 10 AND ".palabras_terceros(utf8_decode($_POST["term"]),'t');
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
}
?>