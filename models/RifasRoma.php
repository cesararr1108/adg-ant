<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
case 'B_CLIENTE':{
	 $sql = "select top 10 
				case 
				  when t.nombres is not null then upper(t.nombres)+' - '+upper(t.razon_comercial)
				  else upper(t.razon_comercial) 
				end as value,
				t.codigo_sap,
				t.nit
				from t_terceros t
				inner join t_terceros_organizacion o on(o.codigo_sap = t.codigo_sap)
				where
				isnull(t.borrado,0) = 0 and
				isnull(t.bloqueo,0) = 0 and 
				o.organizacion_ventas = ".mb_strtoupper($_POST["org"], "UTF-8")." and 
				o.canal_distribucion  = 10 and ";
				if($_POST['sw']=='c'){
			     $sql .= " t.codigo_sap = '".utf8_decode($_POST["term"])."'";
				}else{
				 $sql .= palabras_terceros(utf8_decode($_POST["term"]),'t');
				}
				//echo $sql;
	   echo json_encode(GenerarArray($sql,""));
 }break;
 case 'B_EVENTO':{
   /*$sql ="select 
			  z.nit,
			  upper(z.nombres) as nombres,
			  z.monto,
			  cumplimiento = cast(isnull((select 
										  sum(d.VALOR_TOTAL)
										  from t_materiales m 
										  inner join t_pedidos_factura_detalle d on d.CODIGO_MATERIAL = m.CODIGO_MATERIAL
										  inner join t_pedidos_factura p on d.NUMERO_FACTURA = p.NUMERO_FACTURA
										  inner join t_pedidos f on f.NUMERO = p.NUMERO_PEDIDO
										  where 
										  m.CODIGO_SAP in(select codigo_sap from t_terceros t where t.nit like '%'+z.nit+'%') and
										  f.CODIGO_SAP = '".$_POST['codigo']."' and
										  cast(p.FECHA_INICIO as date) between '20170429' and '20170531'),0) as money)
          from z_rifas z where z.organizacion_ventas = '2000'";*/
  $sql = "select 
			z.nit,
			upper(z.nombres) as nombres,
			z.monto,
			cumplimiento = cast(isnull((select 
										  sum(d.VALOR_TOTAL)
									    from t_pedidos_factura_detalle d 
									    inner join t_pedidos_factura f on f.NUMERO_FACTURA = d.NUMERO_FACTURA and d.NUMERO_PEDIDO = f.NUMERO_PEDIDO
									    inner join t_pedidos p on p.NUMERO = f.NUMERO_PEDIDO
									    inner join t_materiales m on m.CODIGO_MATERIAL = d.CODIGO_MATERIAL
									    where 
										  m.CODIGO_SAP in(select codigo_sap from t_terceros t where t.nit like '%'+z.nit+'%') and
										  p.CODIGO_SAP = '".$_POST['codigo']."' and
										  p.ORGANIZACION_VENTAS = 2000 and 
										  f.NUMERO_FACTURA not like '9000%' and
										  cast(f.FECHA_INICIO as date) between '20170429' and '20170531'),0) as money)
			from z_rifas z 
			where 
			z.organizacion_ventas = '2000'";
  echo json_encode(GenerarArray($sql,""));
  mssql_close();
 }break;
 case 'S_BOLETAS':{
   $sql ="select tipo,numero from t_boleteria_numeros n where n.codigo_sap ='".$_POST['codigo']."'";
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
 }break;
}
?>