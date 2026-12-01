<?php
session_start();
include('funciones.php');
conectar();
switch($_POST['op']){

	case "VisitasPorGerentesCartera":
		
		$oficina=$_POST["oficina"];
		$mes	=$_POST["mes"];
		$ano	=$_POST["ano"];
		
		$sql="SELECT 
				COUNT(*) as programadas,
				SUM( CASE WHEN V.FECHA_VISITO IS NOT NULL THEN 1 ELSE 0 END ) AS visitadas,
				T.NOMBRES+' '+T.APELLIDOS as gerente_cartera
			  FROM T_VISITAS_VENDEDOR V 
			  INNER JOIN T_USUARIOS T ON T.ID = V.ID_USUARIO
			  LEFT  JOIN T_TERCEROS C ON C.CODIGO_SAP = V.CODIGO_SAP_CLI
			  WHERE   
				YEAR(V.FECHA_VISITA)		=".$ano."
				AND MONTH(V.FECHA_VISITA)	=".$mes."
			    AND T.OFICINA_VENTAS		='".$oficina."'
				--AND V.ID_USUARIO=4361
			  GROUP BY
			  T.NOMBRES,
			  T.APELLIDOS";
		
		$query=mssql_query($sql);
		
		$datos=array();
		
		
		while($r=mssql_fetch_array($query)){
			
			$datos[]=array(
				
				'programadas'		=>$r['programadas'],
				'visitadas'			=>$r['visitadas'],
				'gerente_cartera'	=>$r['gerente_cartera']
				
			);
			
		}
		
		echo json_encode($datos);
		
		
	break;
		
		
}
?>