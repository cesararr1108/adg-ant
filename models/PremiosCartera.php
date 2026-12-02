<?php
session_start();
include('funciones.php');
conectar();
switch($_POST['op']){

	case "VisitasPorGerentesCartera":
		
		 $oficina	=$_POST["oficina"];
		 $mes		=$_POST["mes"];
		 $ano		=$_POST["ano"];	
		 $op		=3;
		
		 $sp  = mssql_init('P_INDICADORES_CARTERA');
				mssql_bind($sp, '@OFICINA', $oficina, 	SQLVARCHAR, false, false);		
				mssql_bind($sp, '@ANO', 	$ano, 		SQLINT4, 	false, false);		
				mssql_bind($sp, '@MES', 	$mes, 		SQLINT4,	false, false);
				mssql_bind($sp, '@OP',  	$op, 		SQLINT4, 	false, false);
		 $r   = mssql_execute($sp);
		
		 $datos=array();
		
		
		while($reg=mssql_fetch_array($r)){
			
			$datos[]=array(
				
				'programadas'		=>$reg['programadas'],
				'visitadas'			=>$reg['visitadas'],
				'gerente_cartera'	=>utf8_encode($reg['gerente_cartera'])
				
			);
			
		}
		
		echo json_encode($datos);
		
		
	break;
	case "RecaudosCartera":
		
		 $oficina	=$_POST["oficina"];
		 $mes		=$_POST["mes"];
		 $ano		=$_POST["ano"];	
		 $op		=1;
		
		 $sp  = mssql_init('P_INDICADORES_CARTERA');
				mssql_bind($sp, '@OFICINA', $oficina, 	SQLVARCHAR, false, false);		
				mssql_bind($sp, '@ANO', 	$ano, 		SQLINT4, 	false, false);		
				mssql_bind($sp, '@MES', 	$mes, 		SQLINT4,	false, false);
				mssql_bind($sp, '@OP',  	$op, 		SQLINT4, 	false, false);
		 $r   = mssql_execute($sp);
		
		 $datos=array();
		
		
		 while($reg=mssql_fetch_array($r)){
			 
			 $datos[]=array(
			 	'presupuesto_cartera' 	=>$reg['presupuesto_cartera'],
				'recaudo' 				=>$reg['recaudo'],
			 );
			 
		 }
		echo json_encode($datos);
		
	break;
		
	case "Mora60dias":
		
		 $oficina	=$_POST["oficina"];
		 $mes		=$_POST["mes"];
		 $ano		=$_POST["ano"];	
		 $op		=2;
	
		 $sp  = mssql_init('P_INDICADORES_CARTERA');
				mssql_bind($sp, '@OFICINA', $oficina, 	SQLVARCHAR, false, false);		
				mssql_bind($sp, '@ANO', 	$ano, 		SQLINT4, 	false, false);		
				mssql_bind($sp, '@MES', 	$mes, 		SQLINT4,	false, false);
				mssql_bind($sp, '@OP',  	$op, 		SQLINT4, 	false, false);
		 $r   = mssql_execute($sp);	
		
		 $datos=array();
		
		 $mora_inicial=0;
		 $mora_final=0;
	
		 while($reg=mssql_fetch_array($r)){
			 /*
			 if(trim($reg["ARCHIVO"])=='INI'){
				 $mora_inicial=$reg["VALOR_MORA"];
			 }
			 if(trim($reg["ARCHIVO"])=='FIN'){
				 $mora_final=$reg["VALOR_MORA"];
			 }
			 */
			 $datos[]=array(
			 	'mora_inicio_mes' 	=>$reg["VALOR_MORA_INICIAL"],
				'mora_fin_mes' 		=>$reg["VALOR_MORA_FINAL"]
			 );
			 
		 }
		
		echo json_encode($datos);	
		
		
	break;
	case "carteraMayor120dias":
		
		$oficina		=$_POST["oficina"];
		$org			=substr($oficina,0,1)+"000";
		$indicador_zona =substr($oficina,0,2);
		$zonas_activas  =array();
		//zonas de ventas que participan en el presupuesto

		
		$sql=mssql_query(" select 
							zona_ventas
						   from t_zonas_ventas 
						   where n_seg_p='N' 
						   and substring(zona_ventas,1,2)='".$indicador_zona."'");
		
		
		
		while($r=mssql_fetch_array($sql)){
			
			array_push($zonas_activas,"'".$r["zona_ventas"]."'");
			
		}
		

		
		$cartera="
			SELECT 
				ISNULL(SUM(CARTERA),0) AS CARTERA
			FROM T_CARTERA_C120 
				WHERE 
				ZONA_VENTAS IN(".implode(",",$zonas_activas).") ";
	
		$exe=mssql_query($cartera);
		
		while($fila=mssql_fetch_array($exe)){
			
			$datos=array(
				'cartera'=>$fila["CARTERA"]
			);
			
		}
		
		echo json_encode($datos);
		
		
	break;
	case "GetValorCarteraTotal":
		
		
		 $oficina	=$_POST["oficina"];
		 $mes		=$_POST["mes"];
		 $ano		=$_POST["ano"];	
		 $op		=1;
		
		 $sp  = mssql_init('P_INDICADORES_CARTERA');
				mssql_bind($sp, '@OFICINA', $oficina, 	SQLVARCHAR, false, false);		
				mssql_bind($sp, '@ANO', 	$ano, 		SQLINT4, 	false, false);		
				mssql_bind($sp, '@MES', 	$mes, 		SQLINT4,	false, false);
				mssql_bind($sp, '@OP',  	$op, 		SQLINT4, 	false, false);
		 $r   = mssql_execute($sp);
		
		 $datos=array();
		
		
		 while($reg=mssql_fetch_array($r)){
			 
			 $datos[]=array(
			 	'presupuesto_cartera' 	=>$reg['presupuesto_cartera']
			 );
			 
		 }
		
		echo json_encode($datos);
		
	break;
				
		
}
?>