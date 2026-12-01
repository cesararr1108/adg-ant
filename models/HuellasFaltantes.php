<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'B_FALTANTES':{
	 $sql = "select 
			  p.oficina,
			  p.numero_pedido as numero,
			  cast(p.fecha as date) as fecha_pedido,
			  p.valor_unitario,
			  p.descuento,
			  m.iva,
			  p.codigo_material,
			  p.cantidad,
			  p.stock as stock_actual,
			  p.stock - p.cantidad as diferencia,
			  isnull(m.descripcion2,m.descripcion) as descripcion,
			  p.codigo_sap,
			  t.nombres as nombre_cliente,
			  t.razon_comercial as razon_cliente,
			  p.usuario as usuario_ped,
			  o.codigo_vendedor,
			  v.nombres as nombre_vendedor,
			  'H' as tipo
			from t_huella_pedido p
			inner join t_materiales m on m.codigo_material = p.codigo_material
			inner join t_terceros t on t.codigo_sap = p.codigo_sap
			inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.organizacion_ventas = p.organizacion_ventas
			inner join t_terceros              v on v.codigo_sap = o.codigo_vendedor	
			where
			 cast(p.fecha as date) between '".$_POST['fh1']."' and '".$_POST['fh2']."'";
		     if($_POST['material']!=''){
				    $sql.=" and p.codigo_material = '".$_POST['material']."' ";
			 }
	 $sql.="UNION			 
	         select 
				 p.oficina_ventas as oficina, 
				 d.numero,
				 cast(p.fecha_pedido as date) as fecha_pedido,
				 d.valor_unitario,
				 d.porcentaje_descuento as descuento,
				 d.porcentaje_iva as iva,
				 d.codigo_material,
				 d.cantidad,
				 dt.stock_actual, 
				 (dt.stock_actual-d.cantidad) as diferencia,
				 isnull(m.descripcion2,m.descripcion) as descripcion,
				 p.codigo_sap,
				 t.nombres as nombre_cliente,
				 t.razon_comercial as razon_cliente,
				 p.usuario as usuario_ped,
				 o.codigo_vendedor,
				 v.nombres as nombre_vendedor,
				 'P' as tipo
			from t_pedidos_detalle d
			inner join t_pedidos               p on p.numero = d.numero
			inner join t_pedidos_tmp          pt on pt.numero_sap = d.numero
			inner join t_pedidos_detalle_tmp  dt on dt.numero = pt.numero and dt.codigo = d.codigo_material
			inner join t_materiales            m on m.codigo_material = d.codigo_material
			inner join t_terceros              t on t.codigo_sap = p.codigo_sap
			inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.organizacion_ventas = p.organizacion_ventas
			inner join t_terceros              v on v.codigo_sap = o.codigo_vendedor			
			where 
				 cast(p.fecha_pedido as date) between '".$_POST['fh1']."' and '".$_POST['fh2']."' and
				 isnull(d.anulado,0) = 0 and 
				 (dt.stock_actual-d.cantidad)< 0 and 
				 p.oficina_ventas = '".$_POST['ofi']."'";
				 if($_POST['material']!=''){
				    $sql.=" and d.codigo_material = '".$_POST['material']."' ";
				 }
	 echo json_encode(GenerarArray($sql,""));
	  mssql_close();
 }break;
 case "B_CLIENTE":
                    $sql="SELECT
					       T.CODIGO_SAP,
					       ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE
						  FROM T_TERCEROS T
						  INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP
						  WHERE T2.ORGANIZACION_VENTAS='".$_SESSION["ses_NumOrg"]."' AND T.CODIGO_SAP='".$_SESSION["ses_CodSap"]."'";
					  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
 break;
}

?>