<?php
require('funciones.php');
 
$fechai=$_POST["fecha"];
list($mes, $ano) = explode("-", $fechai);
  switch($_POST["op"]){
	case "Boletas_cliente":
		 $codigo_sap=$_POST["codigo_sap"];

		 if (filter_var($codigo_sap, FILTER_VALIDATE_INT) === false) {
			// El valor no es un número
			echo "El código SAP debe ser un número.";
		} else { 
		


		$sql="SELECT  
			SUM(((vbap.NETPR)* 100)* vbrp.fkimg) AS VENTA
		FROM
			VBAK
		JOIN 
			VBAP ON
			VBAK.VBELN = VBAP.VBELN
		JOIN 
			VBRP ON
			VBAP.VBELN = VBRP.AUBEL
			AND VBAP.POSNR = VBRP.AUPOS
		JOIN 
			VBRK ON
			VBRP.VBELN = VBRK.VBELN
		LEFT JOIN T171T ON
			T171T.BZIRK = VBRP.BZIRK_AUFT
		WHERE
			VBRK.FKDAT BETWEEN '20240604' AND '20240613' AND
		    VBAK.AUART = 'ZPWC'	AND 
			CAST(VBRK.KUNRG AS int) = '".$codigo_sap."'  ";  
			$result=generarArrayHana($sql); 
		
		echo json_encode($result);	 
	}
	break; 

	
	case "Consultar_evento_activo":
		$orga=$_POST["orga"];
		$fechai=$_POST["fechai"]; 
		$fechai=str_replace("-", "", $fechai);
		$fechaf=$_POST["fechaf"]; 
		$fechaf=str_replace("-", "", $fechaf);

	    $sql="  SELECT  
					CAST(VBRK.KUNRG AS int) AS CODIGO_SAP,
    				KNA1.NAME1 AS NOMBRE_CLIENTE,
					SUM(((vbap.NETPR)* 100)* vbrp.fkimg) AS VENTA
				FROM
					VBAK
				JOIN 
					VBAP ON
					VBAK.VBELN = VBAP.VBELN
				JOIN 
					VBRP ON
					VBAP.VBELN = VBRP.AUBEL
					AND VBAP.POSNR = VBRP.AUPOS
				JOIN 
					VBRK ON
					VBRP.VBELN = VBRK.VBELN
				LEFT JOIN T171T ON
					T171T.BZIRK = VBRP.BZIRK_AUFT
				JOIN 
					KNA1 ON VBRK.KUNRG = KNA1.KUNNR
				WHERE
					VBRK.FKDAT BETWEEN '".$fechai."' AND '".$fechaf."' AND
					VBAK.AUART = 'ZPWC'  AND
 					VBRK.BUKRS = '".$orga."'
				GROUP BY CAST(VBRK.KUNRG AS int) ,KNA1.NAME1
			 HAVING 
				SUM((VBAP.NETPR * 100) * VBRP.FKIMG) >= 500000
			ORDER BY 
				VENTA DESC ";  
		   $result=generarArrayHana($sql); 
	   
	   echo json_encode($result);	 
   
   break; 
	 
	case "Listar_Sorteos":
 		 $orga=$_POST["orga"]; 
		 $sql="SELECT 
				id, sorteo, fecha_inicial, fecha_final, organizacion, estado
			FROM T_SORTEO_PW
			WHERE organizacion='".$orga."' AND month(fecha_inicial)='".$mes."' AND year(fecha_inicial)='".$ano."' ";  
			conectar();
			echo json_encode(GenerarArray($sql,''));
		
 	 
	break; 
	 
	case "Listar_Sorteos_detalle":
		$orga=$_POST["select_org"]; 
		$sql="SELECT id, codigo_sap, compras, boletas, fecha_liquidacion
		   FROM T_SORTEO_PW_LIQUIDADO;";  
		   $result=generarArray($sql,''); 
	   
	   echo json_encode($result);	 
	
   break; 
   case "Guardar_sorteo_nuevo":
	$orga=$_POST["orga"]; 
	$sorteo=$_POST["sorteo"]; 
  
	  $fechai2 = $_POST['fecha_inicial'];  
	  // Separar la fecha en día, mes y año
	  list($dia, $mes, $ano) = explode('-', $fechai2);
	  // Construir la fecha en el formato 'Ymd'
	  $fecha_formateada = $ano . $mes . $dia;
	  // Mostrar la fecha
	  $fechai2=$fecha_formateada;


	  
 
	 $fechaf2 = $_POST['fecha_final'];   
	 list($dia, $mes, $ano) = explode('-', $fechaf2); 
	 $fecha_formateada = $ano . $mes . $dia;
	 // Mostrar la fecha
	 $fechaf2=$fecha_formateada;
 	$sql="INSERT INTO  T_SORTEO_PW
			(sorteo, fecha_inicial, fecha_final, organizacion, estado)
			VALUES('".$sorteo."','".$fechai2."','".$fechaf2."','".$orga."','ACTIVO');";  
	conectar();
	$q = mssql_query($sql); 
	if ($q) {
		echo json_encode(["status" => "success"]);
	} else {
		echo json_encode(["status" => "error", "message" => "Error al insertar"]);
	}	 
	
   break; 
   case "Liquidar_sorteo":
	$id=$_POST["id"]; 
	$codigo_sap=$_POST["codigo_sap"]; 
	$compras=round($_POST["compras"]); 
	$boletas=$_POST["boletas"];  
	$sql="INSERT INTO  T_SORTEO_PW_LIQUIDADO
			(id, codigo_sap, compras, boletas, fecha_liquidacion)
			VALUES(".$id.", '".$codigo_sap."', ".$compras.", ".$boletas.", getdate());";  
		    conectar();
			$q = mssql_query($sql); 
			if ($q) {
				echo json_encode(["status" => "success"]);
			} else {
				echo json_encode(["status" => "error", "message" => "Error al insertar"]);
			}
	   
 	
   break; 
   
   case "Liquidar_sorteo_finalizar":
	$id=$_POST["id"];  
	$sql="UPDATE  T_SORTEO_PW
			SET  estado='LIQUIDADO'
			WHERE id='".$id."';";  
		    conectar();
			$q = mssql_query($sql); 
			if ($q) {
				echo json_encode(["status" => "success"]);
			} else {
				echo json_encode(["status" => "error", "message" => "Error al insertar"]);
			}
	   
 	
   break; 

   

   case "Consultar_evento_liquidado":
	$id=$_POST["id"]; 
   $sql="SELECT ID,TSPW.CODIGO_SAP,T.NOMBRES,COMPRAS,BOLETAS FROM T_SORTEO_PW_LIQUIDADO TSPW INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=TSPW.CODIGO_SAP
	  WHERE ID='".$id."'";  
	  conectar();
	  echo json_encode(GenerarArray($sql,''));
  

break; 

case "Consultar_registros":
 $id=$_POST["id"]; 
$sql="SELECT * FROM Registro_puntos_transferencistas";  
   conectar();
   echo json_encode(GenerarArray($sql,''));


break; 

	}
?>

	