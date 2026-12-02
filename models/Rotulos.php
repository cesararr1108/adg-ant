<?php
include('funciones.php');
//session_start();
conectar();
switch($_POST['op']){
 case 'B_FACTURA':{
   $sql = "select top 1
			 p.organizacion_ventas as org,
			 f.numero_factura,
			 p.numero,
			 p.destinatario,
			 t.razon_comercial as razon,
			 t.nombres,
			 f.oficina_ventas,
			 case 
			  when isnull(m.codigo_direccion,0) = 0 then (select c.direccion from t_terceros c where c.codigo_sap = p.codigo_sap) 
			  else (select td.direccion from t_terceros_dir td  where td.id = isnull(m.codigo_direccion,0)) 
			 end as direccion,            
			 case 
			  when isnull(m.codigo_direccion,0) = 0 then (select  c.ciudad from t_terceros c where c.codigo_sap = p.codigo_sap) 
			  else (select cd.descripcion from t_terceros_dir td 
					inner join t_ciudades cd on cd.ciudad = td.ciudad and cd.departamento = td.departamento
					where td.id = isnull(m.codigo_direccion,0)) 
			 end as ciudad,
			 p.clase
			from t_pedidos_factura f
			inner join t_pedidos  p on f.numero_pedido = p.numero
			left join t_pedidos_tmp m on m.numero_sap = p.numero
			inner join t_terceros t on t.codigo_sap    = p.destinatario
			where 
			 f.numero_factura = '".$_POST['factura']."'";
   echo json_encode(GenerarArray($sql,""));
 }break;
}