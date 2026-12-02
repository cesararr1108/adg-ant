<?php 
include('funciones.php');
session_start();
conectar();

switch($_POST['op']){

	case 'Bonificados_zonas':{
 	    $sql = "SELECT   v.zona_ventas,
					   v.CODIGO_MATERIAL,
					   regular = '1' +(SUBSTRING(v.CODIGO_MATERIAL, 2, 15)),
					   case
						 when SUBSTRING(v.CODIGO_MATERIAL, 0, 2) = '2' THEN 'BON_2000'
						 when SUBSTRING(v.CODIGO_MATERIAL, 0, 2) = '3' THEN 'BON_3000'
						 when SUBSTRING(v.CODIGO_MATERIAL, 0, 2) = '4' THEN 'BON_4000'
						 when SUBSTRING(v.CODIGO_MATERIAL, 0, 2) = '8' THEN 'BON_8000'
						 else ''
					   end as TIPO_MATERIAL,
					   sum(v.CANTIDAD) as cant,
					   actual =
					   (
						 select sum(v2.CANTIDAD)
						 from v_facturacion v2
						 where YEAR (v2.FECHA) = YEAR (GETDATE()) and
							   MONTH (v2.FECHA) = month (GETDATE()) AND
							   v2.OFICINA_VENTAS = '1100' and
							   v2.CODIGO_MATERIAL = v.CODIGO_MATERIAL AND
							   V2.ZONA_VENTAS = V.ZONA_VENTAS
						 group by v2.zona_ventas,
								  v2.CODIGO_MATERIAL
					   )
				from T_TEMP_VENTA_BONIFICADOS v
				where (v.ANO = 2019 and
					  v.mes in (10, 11, 12)) AND
					  v.OFICINA = '1100' and
 					  v.CODIGO_MATERIAL in (SELECT tmb.CODIGO_MATERIAL_N
						FROM T_MATERIALES_BONIFICADOS tmb
						WHERE MONTH (getdate()) between MONTH (tmb.FECHA_INICIO) AND
							  MONTH (tmb.FECHA_FIN) AND
							  YEAR (getdate()) BETWEEN YEAR (tmb.FECHA_INICIO) and
							  YEAR (tmb.FECHA_FIN) AND tmb.OFICINA_VENTAS='1100')
				group by v.zona_ventas,
						 v.CODIGO_MATERIAL
				order by v.zona_ventas,
						 regular,
						 v.CODIGO_MATERIAL"; 
	   echo json_encode(GenerarArray($sql,""));
	   mssql_close();
	}break;  
 
}

?>