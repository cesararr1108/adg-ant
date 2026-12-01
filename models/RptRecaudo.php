<?php
	session_start();
	require("funciones.php");
	require_once('../resources/PhPMailer/Email.php');
	conectar();
	switch($_POST["op"]){
	  case "S_RECAUDO":{
	    $sql ="SELECT 
				  R.CLASE,
				  R.NUMERO,
				  R.SOCIEDAD,
				  R.FECHA_DOCUMENTO,
				  R.FECHA_CONTABILIZACION,
				  R.CODIGO_SAP,
				  R.NOMBRES,
				  R.RAZON_COMERCIAL,
				  R.CONDICION_PAGO,
				  R.ZONA_VENTAS,
				  R.VENDEDOR,
				  R.OFICINA_VENTAS,
				  (SUM(R.VALOR)*-1) AS VALOR
				FROM V_REACUDO R 
				WHERE
				  R.CLASE                        = 'DZ'   AND 
				  R.SOCIEDAD                     = '".$_POST['Org']."' AND
				  CAST(R.FECHA_CONTABILIZACION AS DATE) BETWEEN CAST('".$_POST['fechaIni']."' AS DATE) AND CAST('".$_POST['fechaFin']."' AS DATE)";
		if($_POST['ejecutivo']!=0){
			$sql.=" AND R.COD_VENDEDOR = '".$_POST['ejecutivo']."'";
		}
		if($_POST['condicion']!='0'){
			$sql.=" AND R.CONDICION_PAGO = '".$_POST['condicion']."'";
		}		
		  
		if($_POST['oficina']!='1000' && $_POST['oficina']!='2000'){
			$sql.=" AND R.OFICINA_VENTAS = '".$_POST['oficina']."'";
		}
		$sql.=" GROUP BY
				  R.CLASE,
				  R.NUMERO,
				  R.SOCIEDAD,
				  R.FECHA_DOCUMENTO,
				  R.FECHA_CONTABILIZACION,
				  R.CODIGO_SAP,
				  R.NOMBRES,
				  R.RAZON_COMERCIAL,
				  R.CONDICION_PAGO,
				  R.ZONA_VENTAS,
				  R.VENDEDOR,
				  R.OFICINA_VENTAS";
		  //echo $sql;
		  $Query=GenerarArray($sql,"");
	      echo json_encode($Query);
	  }break;
	}
?>