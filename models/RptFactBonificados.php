<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'B_GRUPOS':{
   $sql = "SELECT GRUPO_ARTICULO,UPPER(DESCRIPCION1) AS DESCRIPCION1,DESCRIPCION2 FROM T_GRUPOS_ARTICULOS";
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
 }break;
 case 'B_FACTURAS':{
	//print_r($_POST);
   $sql ="select 
			  f.fecha_inicio as fecha,
			  d.numero_pedido,
			  p.oficina_ventas as oficina,
			  d.numero_factura,
			  f.tipo_factura,
			  d.codigo_material,
			  isnull(m.descripcion2,m.descripcion) as descripcion,
			  d.cantidad,
			  m.grupo_articulos,
			  p.codigo_sap as interlocutor,
			  t.nombres,
			  t.razon_comercial,
			  t.ciudad,
			  z.zona_descripcion as zona
			from t_pedidos_factura_detalle d 
			inner join t_pedidos_factura f on f.numero_factura = d.numero_factura
			inner join t_materiales m on m.codigo_material = d.codigo_material
			inner join t_pedidos p on p.numero = f.numero_pedido
			inner join t_terceros t on t.codigo_sap = p.codigo_sap
			inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.organizacion_ventas = p.organizacion_ventas
			left  join t_zonas_ventas z on z.zona_ventas = o.zona_ventas 
			where 
			  f.fecha_inicio between '".Formato_Fecha_M_D_A($_POST['fhIni'])."' and '".Formato_Fecha_M_D_A($_POST['fhFin'])."' and
			  p.organizacion_ventas = '".$_SESSION['ses_NumOrg']."' and
			  f.tipo_factura like 'zf%' and ";
		switch($_POST['tipo']){
		  case 0:{$sql .=" (d.codigo_material like '8000%' or 
						    d.codigo_material like '2000%' or
						    d.codigo_material like '3000%')";}break;
		  case 1:{$sql .=" d.codigo_material like '8000%'";}break;
		  case 2:{$sql .=" d.codigo_material like '2000%'";}break;
		  case 3:{$sql .=" d.codigo_material like '3000%'";}break;
		}	
		if($_POST['grupo']!='0'){
	      $sql.=" and m.grupo_articulos ='".$_POST['grupo']."'";
		}
		if($_POST['oficina']!=''){
		  $sql.=" and p.oficina_ventas ='".$_POST['oficina']."'";
		}
		$sql.="group by
				  f.fecha_inicio ,
				  d.numero_pedido,
				  d.numero_factura,
				  f.tipo_factura,
				  d.codigo_material,
				  m.descripcion2,
				  m.descripcion,
				  d.cantidad,
				  m.grupo_articulos,
				  p.oficina_ventas ,
				  p.codigo_sap,
				  t.nombres,
				  t.razon_comercial,
				  t.ciudad,
				  z.zona_descripcion
		      order by
			      f.fecha_inicio asc";
    echo json_encode(GenerarArray($sql,""));
	mssql_close();
 }break;
}
?>