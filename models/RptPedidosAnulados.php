<?php
session_start();
require_once('funciones.php');
conectar();


$org		=$_POST["org"];
$clase		=$_POST["clase"];
$fecha_ini	=$_POST["fecha_ini"];
$fecha_fin	=$_POST["fecha_fin"];

$fecha_ini=explode("-",$fecha_ini);
$fecha_ini=$fecha_ini[1]."-".$fecha_ini[0]."-".$fecha_ini[2];

$fecha_fin=explode("-",$fecha_fin);
$fecha_fin=$fecha_fin[1]."-".$fecha_fin[0]."-".$fecha_fin[2];

$datos=array();

$sql="
		SELECT 
		A.*,
		R.TITULO AS MOTIVO,
		R.ID AS ID_MOT
		
		FROM T_ANULACIONES_PEDIDOS A 
		LEFT JOIN T_CONCEPTOS_RECHAZO_PEDIDOS R ON R.ID=A.ID_ANULACION
		
		WHERE  ( CAST(A.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_ini."' AS DATE) 
		 		 AND CAST(A.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_fin."' AS DATE) 
				) ";

	if($clase!='T'){
		$sql.=" AND A.CLASE='".$clase."'";
	}

	if($org!='0'){
		$sql.=" AND A.ORG='".$org."'";
	}

	$sql.=" ORDER BY ORG , FECHA_ANULACION";



	$exe=mssql_query($sql);

	while($r=mssql_fetch_assoc($exe)){
		
		$datos[]=array(
		
			'numero_pw'			=>$r['NUMERO_PW'],
			'numero_sap'		=>$r['NUMERO_SAP'],
			'usuario'			=>utf8_encode($r['USUARIO']),
			'fecha_anulacion'	=>$r['FECHA_ANULACION'],
			'org'				=>$r['ORG'],
			'nit'				=>$r['NIT'],
			'bodega'			=>$r['BODEGA'],
			'nombres'			=>utf8_encode($r['NOMBRES']),
			'razon_comercial'	=>utf8_encode($r['RAZON_COMERCIAL']),
			'direccion'			=>utf8_encode($r['DIRECCION']),
			'ciudad'			=>utf8_encode($r['CIUDAD']),
			'valor_total'		=>$r['VALOR_TOTAL'],
			'fecha_pedido'		=>$r['fecha_pedido'],
			'clase'				=>$r['clase'],
			'concepto'			=>utf8_encode($r["MOTIVO"]),
			'codigo_sap'		=>$r['CODIGO_SAP'],
			'oficina_ventas'	=>$r['OFICINA_VENTAS'],
			'organizacion_ventas'	=>$r['ORG'],
			'id_mot'				=>$r["ID_MOT"],
			'n'						=>1
		);
		
	}
		  
	echo json_encode($datos);

?>
