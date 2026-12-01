<?php
session_start();
include('funciones.php');
conectar();
switch($_POST['op']){
 case 'CLIENTES':{
	 $sql ="select top 10 
			  t.codigo_sap+' - '+upper(t.nombres)+' - '+upper(t.razon_comercial) as value,
			  t.codigo_sap
			from t_terceros t
			inner join t_terceros_organizacion o on(o.codigo_sap = t.codigo_sap)
			where
			o.organizacion_ventas = ".mb_strtoupper($_POST["Org"], "UTF-8")." and 
			o.canal_distribucion  = 10 and 
			".palabras_terceros(utf8_decode($_POST["term"]),'t');
	$q= GenerarArray($sql,"");
	echo json_encode($q);
	mssql_close();
 }break;
 case 'PEDIDOS':{
   $zonas = '';
   if(isset($_POST['zona'])){
		for($i = 0; $i < count($_POST['zona']); $i++){
			$zonas.= "'".$_POST['zona'][$i]."',";

		}
	}
   $sql ="SELECT DISTINCT
			 
			  CONVERT(VARCHAR(30),P.FECHA_PEDIDO, 120) AS FECHA_PEDIDO,
			  P.OFICINA_VENTAS AS BODEGA,
			  P.NUMERO,
			  P.NUMERO_SAP,
			  T.CODIGO_SAP,
			  T.NOMBRES,
			  ISNULL(T.RAZON_COMERCIAL,'N/A') AS RAZON,
			  P.USUARIO,
			  O.NUMERO_OT,
			  F.NUMERO_FACTURA,
			  E.ID_LOTE AS ID_TRANSPORTE,
			  V.NOMBRES AS VENDEDOR,
			  L.NOMBRES AS TELEVENDEDOR,
			  Z.ZONA_DESCRIPCION AS ZONA,
			  DATEDIFF(DAY,P.FECHA_PEDIDO,GETDATE()) AS DIAS,
              P.VALOR_TOTAL,
              DATEDIFF(minute,  p.FECHA_INICIO,  p.FECHA_FIN) AS TIEMPO_PED_TMP
			FROM 
			T_PEDIDOS_TMP P 
			INNER JOIN T_TERCEROS              T ON T.CODIGO_SAP = P.CODIGO_SAP
			LEFT  JOIN T_SEPARACION_OT_DETALLE O ON O.PEDIDO = P.NUMERO_SAP AND O.PEDIDO<>0
			LEFT  JOIN T_PEDIDOS_FACTURA       F ON F.NUMERO_PEDIDO = P.NUMERO_SAP
			LEFT  JOIN T_DESPACHO_LOTE_DET     E ON E.NUMERO_FACTURA = F.NUMERO_FACTURA
			---lo nuevo
			INNER JOIN T_TERCEROS_ORGANIZACION G ON G.CODIGO_SAP = T.CODIGO_SAP AND G.ORGANIZACION_VENTAS = P.ORGANIZACION_VENTAS
            LEFT  JOIN T_TERCEROS              V ON V.CODIGO_SAP = G.CODIGO_VENDEDOR
			LEFT  JOIN T_TERCEROS              L ON L.CODIGO_SAP = G.CODIGO_TELEVENDEDOR
			LEFT  JOIN T_ZONAS_VENTAS          Z ON Z.ZONA_VENTAS = G.ZONA_VENTAS
			WHERE 
			  P.ORGANIZACION_VENTAS ='".mb_strtoupper($_POST["Org"], "UTF-8")."' AND
			  CAST(P.FECHA_PEDIDO AS DATE) BETWEEN CAST('".Formato_Fecha_M_D_A($_POST['fh_ini'])."' AS DATE) AND CAST('".Formato_Fecha_M_D_A($_POST['fh_fin'])."' AS DATE)";
			  //condiciones del estado del pedido
			  switch($_POST['estado']){
				 case 'T':{//Temporales
				  $sql.=" AND ISNULL(P.NUMERO_SAP,0) = 0";
			     }break;
			     case 'C':{//Confirmados
				  $sql.=" AND ISNULL(P.NUMERO_SAP,0) <> 0";
				 }break;
				 case 'F':{//Confirmados
				  $sql.=" AND ISNULL(F.NUMERO_FACTURA,0) <> 0";
				 }break;
			  }
			 // if($_POST['zona'] > 0){
				$sql .="  AND G.ZONA_VENTAS IN (".trim($zonas,',').")";
			  //}
			  //Condiciones del cliente
			  if($_POST['codigo']!=''){
			    $sql.="AND P.CODIGO_SAP ='".$_POST['codigo']."'";
			  }
	 $sql.="ORDER BY
			  CONVERT(VARCHAR(30),P.FECHA_PEDIDO, 120),
			  T.NOMBRES";

	$q= GenerarArray($sql,"");
	echo json_encode($q);
	//echo $sql;
	mssql_close();
 }break;
 case 'LISTAR_EJECUTIVOS':{
   $sql="SELECT 
			U.NOMBRES+' '+U.APELLIDOS AS NOMBRES,
			U.IDENTIFICACION
			FROM T_USUARIOS U 
			WHERE 
			U.ID_DPTO = '3' AND 
			U.ORGANIZACION_VENTA = ".mb_strtoupper($_POST["Org"], "UTF-8")."  AND 
			U.ESTADO ='A' 
			ORDER BY 
			NOMBRES ASC";
	$q= GenerarArray($sql,"");
	echo json_encode($q);
	//echo $sql;
	mssql_close();
 }break;
 case 'LISTAR_TELEVENDEDORES':{
   $sql = "SELECT 
			  UPPER(U.NOMBRES+' '+U.APELLIDOS) AS NOMBRES,
			  U.IDENTIFICACION
			FROM T_USUARIOS U 
			WHERE 
			  U.ID_DPTO = '12' AND 
			  U.ORGANIZACION_VENTA = ".mb_strtoupper($_POST["Org"], "UTF-8")."  AND 
			  U.ESTADO ='A' 
			ORDER BY 
			  U.NOMBRES ASC";
	$q= GenerarArray($sql,"");
	echo json_encode($q);
	//echo $sql;
	mssql_close();
 }break;
  case 'S_PEDIDO_DETALLE':{
     $sp  = mssql_init('P_PEDIDO_DETALLE_S');
			mssql_bind($sp, '@NUMERO', mb_strtoupper($_POST["numero"], "UTF-8"), SQLINT4, false, false);					   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
}
?>