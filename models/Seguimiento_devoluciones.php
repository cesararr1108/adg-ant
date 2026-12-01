<?php 
include('funciones.php');
session_start();
conectar();

switch($_POST['op']){
 		case 'Consultar':{	
 		 
 			  	   /*   $sql = "
					   select T.NUMERO_PEDIDO,
					   T.TIPO_FACTURA,
					   t.CODIGO_SAP,
					   tt.RAZON_COMERCIAL,
					   t.NUMERO_FACTURA,
					   t.USUARIO,
					   tp.OFICINA_VENTAS,
					   sum(tp.VALOR) as valort
				from T_PEDIDOS_FACTURA t
					 inner join T_PEDIDOS tp on tp.NUMERO = t.NUMERO_PEDIDO
					 inner join T_TERCEROS tt on tt.CODIGO_SAP = t.CODIGO_SAP
				where t.TIPO_FACTURA like '%zn%' and tp.OFICINA_VENTAS='".$_POST["oficina"]."' AND
				cast(t.FECHA_HORA as date) between '".$_POST["fh_ini"]."' and '".$_POST["fh_fin"]."'
				group by T.NUMERO_PEDIDO,
						 T.TIPO_FACTURA,
						 t.CODIGO_SAP,
						 tt.RAZON_COMERCIAL,
						 t.NUMERO_FACTURA,
						 t.USUARIO,
						 tp.OFICINA_VENTAS
				
				 ";					*/
			$sql="SELECT 
					  T.NUMERO_PEDIDO,
					  T.TIPO_FACTURA,
					  T.CODIGO_SAP,
					  TT.RAZON_COMERCIAL,
					  T.NUMERO_FACTURA,
					  T.USUARIO,
					  TP.OFICINA_VENTAS,
					  SUM(TP.VALOR) AS VALORT,  
					  O.ZONA_VENTAS,
					  Z.ZONA_DESCRIPCION
					FROM T_PEDIDOS_FACTURA T
					INNER JOIN T_PEDIDOS TP ON TP.NUMERO = T.NUMERO_PEDIDO
					INNER JOIN T_TERCEROS TT ON TT.CODIGO_SAP = T.CODIGO_SAP
					INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND O.ORGANIZACION_VENTAS = T.ORGANIZACION_VENTAS AND O.CANAL_DISTRIBUCION = '10'
					LEFT JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS = O.ZONA_VENTAS
					WHERE 
					  T.TIPO_FACTURA LIKE '%ZN%' AND 
					  TP.OFICINA_VENTAS = '".$_POST["oficina"]."' AND
					  CAST(T.FECHA_HORA AS DATE) BETWEEN '".$_POST["fh_ini"]."' AND '".$_POST["fh_fin"]."'
					GROUP BY 
					  T.NUMERO_PEDIDO,
					  T.TIPO_FACTURA,
					  T.CODIGO_SAP,
					  TT.RAZON_COMERCIAL,
					  T.NUMERO_FACTURA,
					  T.USUARIO,
					  TP.OFICINA_VENTAS,
					  O.ZONA_VENTAS,
					  Z.ZONA_DESCRIPCION";
		        $Query= GenerarArray($sql,"");
			    echo json_encode($Query);
			 
	mssql_close();

	}break;
}

?>