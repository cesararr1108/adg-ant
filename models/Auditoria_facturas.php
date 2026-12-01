<?php
include('funciones.php'); 
session_start();
conectar();
switch($_POST['op']){   
	 	case 'BuscarFactura':{ 
	 $sql="SELECT NUMERO_AUDITORIA,TIPO_FACTURA,NUMERO_FACTURA  FROM T_AUDITORIA_FACTURACION_ENCABEZADO WHERE AUDITA='".$_POST['Empacador']."' and estado='P' and oficina='".$_POST['oficina']."';";
	 echo json_encode(GenerarArray($sql,""));
	 mssql_close();
	}break;
  case 'BuscarSinFin':{
   $sql="SELECT NUMERO_AUDITORIA,TIPO_FACTURA,NUMERO_FACTURA  FROM T_AUDITORIA_FACTURACION_ENCABEZADO WHERE AUDITA='".$_POST['Empacador']."' and estado='A' and oficina='".$_POST['oficina']."';";

  echo json_encode(GenerarArray($sql,""));
  mssql_close();
}break;
case 'IniciarAuditoria':{
  $fecha_actual = date("Y-m-d H:i:s");
  $sql ="UPDATE T_AUDITORIA_FACTURACION_ENCABEZADO SET FECHA_INICIO = '$fecha_actual', estado = 'A' WHERE NUMERO_AUDITORIA = '".$_POST['numero_auditoria']."'";  
  $resultado = mssql_query($sql);
  if ($resultado) {
    echo json_encode(['success' => true, 'message' => 'Auditoría iniciada correctamente']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Error al iniciar auditoría']);
  }
  mssql_close();
}break;
case 'FinalizarAuditoria':{  
  $fecha_actual = date("Y-m-d H:i:s");
  $sql ="UPDATE T_AUDITORIA_FACTURACION_ENCABEZADO SET FECHA_FIN = '$fecha_actual', estado = 'T' WHERE NUMERO_AUDITORIA = '".$_POST['numero_auditoria']."'";  
  $resultado = mssql_query($sql);
  if ($resultado) {
    echo json_encode(['success' => true, 'message' => 'Auditoría finalizada correctamente']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Error al finalizar auditoría']);
  }
  mssql_close();
}break;
case 'Actualizar_cantidad_auditoria':{  
	// 1. Actualizar la cantidad auditada (REEMPLAZAR, no sumar)
	$sql ="
	UPDATE T_PEDIDOS_FACTURA_DETALLE
	SET CANTIDAD_AUDITADA = '".$_POST['cantidad']."'
	FROM
	  T_PEDIDOS_FACTURA_DETALLE tpdf
	WHERE
	  tpdf.numero_factura = '".$_POST['numero_factura']."'
	  AND tpdf.POSICION_FACTURA = '".$_POST['posicion_factura']."'";
	$resultado = mssql_query($sql);
	
	// 2. Insertar registro en log de auditoría si tenemos todos los datos necesarios
	if ($resultado) {
	  // Verificar que tenemos todos los parámetros necesarios para el log
	  $log_success = false;
	  $estado = "BIEN PRODUCTO CORRECTO"; // Estado por defecto cuando la actualización es exitosa
	  
	  // Verificar si tenemos un estado en el POST (enviado desde frontend para casos especiales)
	  if(isset($_POST['estado']) && !empty($_POST['estado'])) {
		  $estado = $_POST['estado'];
	  }
	  
	  if (isset($_POST['numero_auditoria']) && !empty($_POST['numero_auditoria']) && 
		  isset($_POST['codigo_material']) && isset($_POST['ean'])) {
		  
		  // Verificar si el número de auditoría existe en la tabla de encabezado
		  $check_sql = "SELECT COUNT(*) AS existe FROM T_AUDITORIA_FACTURACION_ENCABEZADO 
					   WHERE NUMERO_AUDITORIA = '".$_POST['numero_auditoria']."'";
		  $check_result = mssql_query($check_sql);
		  $check_row = mssql_fetch_array($check_result);
		  
		  if ($check_row['existe'] > 0) {
			  // El número de auditoría existe, podemos insertar en el log
			  $sql_log = "
			  INSERT INTO T_LOG_AUDITORIA_FACTURACION_DETALLE
			  (NUMERO_AUDITORIA, CODIGO_MATERIAL, EAN, CANTIDAD, ESTADO)
			  VALUES('".$_POST['numero_auditoria']."', '".$_POST['codigo_material']."', '".$_POST['ean']."', '".$_POST['cantidad']."', '".$estado."')";
			  
			  $resultado_log = mssql_query($sql_log);
			  $log_success = ($resultado_log) ? true : false;
		  }
	  }
	  
	  echo json_encode([
		'success' => true, 
		'message' => 'Cantidad actualizada correctamente', 
		'log_success' => $log_success
	  ]);
	} else {
	  echo json_encode(['success' => false, 'message' => 'Error al actualizar la cantidad']);
	}
	mssql_close();
  }break;
case 'Factura_encabezado':{
	$sql ="SELECT
	  TF.TIPO_FACTURA,TF.NUMERO_FACTURA,T.NOMBRES,TE.NUMERO_AUDITORIA
	  FROM 
	  MULTIROMA.dbo.T_PEDIDOS_FACTURA TF
  INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=TF.CODIGO_SAP 
  LEFT JOIN T_AUDITORIA_FACTURACION_ENCABEZADO TE ON TF.NUMERO_FACTURA = TE.NUMERO_FACTURA
	  WHERE  
	  TF.NUMERO_FACTURA ='".$_POST['numero_factura']."'";
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
  }break;
	  case 'Listar_ubicacion_consolidacion':{
		 $sql ="SELECT 
				  CALLE_CONSOLIDACION 
			   FROM T_CALLE_CONSOLIDACION 
			   WHERE 
				  ALMACEN ='".$_POST['almacen']."' AND 
				  ESTADO = 0";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	  }break;

	  case 'Factura_detalle':{
		$sql ="select
				TPDF.NUMERO_FACTURA,
				TPF.ZONA_VENTAS,
				TPF.OFICINA_VENTAS,
				TPDF.CODIGO_MATERIAL,
				TM.DESCRIPCION,
				TPDF.CANTIDAD,
				TPDF.CANTIDAD_AUDITADA,
				TPDF.POSICION_FACTURA 
			FROM
				MULTIROMA.dbo.T_PEDIDOS_FACTURA_DETALLE tpdf
			INNER JOIN MULTIROMA.dbo.t_pedidos_factura tpf ON
				tpf.numero_factura = tpdf.numero_factura
			INNER JOIN MULTIROMA.dbo.T_MATERIALES tm ON
				tm.codigo_material = tpdf.codigo_material
			WHERE
				cast(tpf.fecha_hora as date) between '".$_POST['fecha_inicio']."' 
				AND '".$_POST['fecha_fin']."' 
				AND tpf.OFICINA_VENTAS ='".$_POST['oficina']."'
				AND tpf.zona_ventas != ''
				 
				AND tpf.numero_factura = '".$_POST['numero_factura']."'
			ORDER BY 
				CASE 
        WHEN ISNULL(TPDF.CANTIDAD,0) - ISNULL(TPDF.CANTIDAD_AUDITADA,0) = 0 THEN 1 
        ELSE 0 
    END, 
    TM.DESCRIPCION
				";
	   echo json_encode(GenerarArray($sql,""));
	   mssql_close();
	  }break;
	
	  case 'Listar_empacadores':{
		$sql ="
		SELECT  
				T.ID,
				T.[LOGIN] 
		 FROM T_USUARIOS t
			  LEFT JOIN T_EMPAQUE TE ON T.ID = TE.ID_USUARIO  AND te.ESTADO = 'A'
		 WHERE t.ID_DPTO = 2 AND
			   t.OFICINA_VENTAS = '".$_POST['oficina']."' AND
			   t.ESTADO='A'
		 GROUP BY T.[LOGIN],
				  T.ID   
		 ORDER BY  COUNT(TE.ID_USUARIO) DESC";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	  }break;

	
	  case 'CargarEAN':{
		$sql ="
		SELECT
			SUBSTRING(TM.CODIGO_MATERIAL, 2, LEN(TM.CODIGO_MATERIAL) - 1) AS CODIGO_MATERIAL,
			TME.CANTIDAD,
			TM.DESCRIPCION
		FROM 
			T_MATERIALES_EAN tme
		INNER JOIN T_MATERIALES tm on
			tm.CODIGO_MATERIAL = tme.CODIGO_MATERIAL
		WHERE
			tme.ANULADO is null
			AND tme.EAN = '".$_POST['ean']."';";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	  }break;
	
	  case 'Codigo_material-Factura_detalle':{
		$sql ="
		SELECT  
			CODIGO_MATERIAL,
			CANTIDAD,
			isnull(CANTIDAD_AUDITADA, 0) AS CANTIDAD_AUDITADA,
			POSICION_FACTURA
		FROM
			T_PEDIDOS_FACTURA_DETALLE tpdf
		WHERE
			SUBSTRING(tpdf.CODIGO_MATERIAL, 2, LEN(tpdf.CODIGO_MATERIAL) - 1) = '".$_POST['codigo_material']."'
			AND tpdf.numero_factura = '".$_POST['numero_factura']."'
			ORDER BY  cantidad_auditada DESC;";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	  }break;

	  case 'Reporte_Auditoria_factura':{
		$sql ="
		SELECT
    tpdf.NUMERO_FACTURA,
    tpdf.POSICION_FACTURA,
    tpdf.CODIGO_MATERIAL,
    tm.DESCRIPCION AS DESCRIPCION_MATERIAL,
    tpdf.CANTIDAD,
    tpdf.CANTIDAD_AUDITADA,
    (tpdf.CANTIDAD - tpdf.CANTIDAD_AUDITADA) AS DIFERENCIA,
    tafe.AUDITA,
    tu.LOGIN
FROM
    T_PEDIDOS_FACTURA_DETALLE tpdf
INNER JOIN T_MATERIALES tm
    ON tm.CODIGO_MATERIAL = tpdf.CODIGO_MATERIAL
INNER JOIN T_AUDITORIA_FACTURACION_ENCABEZADO tafe
    ON tafe.NUMERO_FACTURA = tpdf.NUMERO_FACTURA
INNER JOIN T_USUARIOS tu
    ON tu.ID = tafe.AUDITA
WHERE
    tpdf.NUMERO_FACTURA = '800596837';";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	  }break;


	  case 'Sumar_cantidad_auditoria':{
		// 1. Actualizar la cantidad auditada
		$sql ="
		UPDATE T_PEDIDOS_FACTURA_DETALLE
		SET CANTIDAD_AUDITADA = ISNULL(CANTIDAD_AUDITADA, 0) + '".$_POST['cantidad']."'
		FROM
		  T_PEDIDOS_FACTURA_DETALLE tpdf
		WHERE
		  tpdf.numero_factura = '".$_POST['numero_factura']."'
		  AND tpdf.POSICION_FACTURA = '".$_POST['posicion_factura']."'";
		$resultado = mssql_query($sql);
		
		// 2. Insertar registro en log de auditoría si tenemos todos los datos necesarios
		if ($resultado) {
		  // Verificar que tenemos todos los parámetros necesarios para el log
		  $log_success = false;
		  $estado = "BIEN PRODUCTO CORRECTO"; // Estado por defecto cuando la actualización es exitosa
		  
		  // Verificar si tenemos un estado en el POST (enviado desde frontend para casos especiales)
		  if(isset($_POST['estado']) && !empty($_POST['estado'])) {
		      $estado = $_POST['estado'];
		  }
		  
		  if (isset($_POST['numero_auditoria']) && !empty($_POST['numero_auditoria']) && 
		      isset($_POST['codigo_material']) && isset($_POST['ean'])) {
		      
		      // Verificar si el número de auditoría existe en la tabla de encabezado
		      $check_sql = "SELECT COUNT(*) AS existe FROM T_AUDITORIA_FACTURACION_ENCABEZADO 
		                   WHERE NUMERO_AUDITORIA = '".$_POST['numero_auditoria']."'";
		      $check_result = mssql_query($check_sql);
		      $check_row = mssql_fetch_array($check_result);
		      
		      if ($check_row['existe'] > 0) {
		          // El número de auditoría existe, podemos insertar en el log
		          $sql_log = "
		          INSERT INTO T_LOG_AUDITORIA_FACTURACION_DETALLE
		          (NUMERO_AUDITORIA, CODIGO_MATERIAL, EAN, CANTIDAD, ESTADO)
		          VALUES('".$_POST['numero_auditoria']."', '".$_POST['codigo_material']."', '".$_POST['ean']."', '".$_POST['cantidad']."', '".$estado."')";
		          
		          $resultado_log = mssql_query($sql_log);
		          $log_success = ($resultado_log) ? true : false;
		      }
		  }
		  
		  echo json_encode([
		    'success' => true, 
		    'message' => 'Cantidad actualizada correctamente', 
		    'log_success' => $log_success
		  ]);
		} else {
		  echo json_encode(['success' => false, 'message' => 'Error al actualizar la cantidad']);
		}
		mssql_close();
	  }break;

	  case 'Log_auditoria':{
		$sql ="
		INSERT INTO T_LOG_AUDITORIA_FACTURACION_DETALLE
(NUMERO_AUDITORIA, CODIGO_MATERIAL, EAN, CANTIDAD)
VALUES('".$_POST['numero_auditoria']."', '".$_POST['codigo_material']."', '".$_POST['ean']."', '".$_POST['cantidad']."');";
		$resultado = mssql_query($sql);
		if ($resultado) {
		  echo json_encode(['success' => true, 'message' => 'Cantidad actualizada correctamente']);
		} else {
		  echo json_encode(['success' => false, 'message' => 'Error al actualizar la cantidad']);
		}
		mssql_close();
	  }break;
}
?>