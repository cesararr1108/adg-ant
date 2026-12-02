<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'Consultar_fidelizados_resumen':{

	 $sp     = mssql_init('P_CLIENTES_FIDELIZADOS_RESUMEN');
	           mssql_bind($sp, '@ANO', mb_strtoupper($_POST["ano"], "UTF-8"), SQLVARCHAR, false, false);	
	           mssql_bind($sp, '@MES', mb_strtoupper($_POST["mes"], "UTF-8"), SQLVARCHAR, false, false);	
			   mssql_bind($sp, '@ORGANIZACION', mb_strtoupper($_POST["org"], "UTF-8"), SQLINT4, false, false);	 
			   mssql_bind($sp, '@OFICINA', mb_strtoupper($_POST["ofi"], "UTF-8"), SQLINT4, false, false);	 
	 		   mssql_bind($sp, '@ZONA', $_POST["zona"], SQLVARCHAR, false, false);	
     $res_sp = mssql_execute($sp);
     $datos  = array();
	 while($row = mssql_fetch_array($res_sp)){ 
			   $datos[] = array(
				                'CODIGO_SAP' =>$row['codigo'],
								'NOMBRES'=> utf8_encode($row['nombres']),
								'VALOR'=>$row['valor'],
				                'ZONA' =>$row['zona_ventas'],
				                'ZONA_DESCRIPCION'=>utf8_encode($row['zona_descripcion']),
				                'TOTAL_MES'=>($row['total_mes']),
				   				'clasificacion'=>($row['clasificacion']),
								'grupo1'          => utf8_encode($row['grupo1']),
								'grupo2'          => utf8_encode($row['grupo2']),
								'grupo3'          => utf8_encode($row['grupo3']),
								'grupo4'          => utf8_encode($row['grupo4'])
			   );
	 } 
		 
	  
	 ///echo $sql;
	  echo json_encode($datos);
	  mssql_close();
 }break; 
 case 'Consultar_fidelizados_detalle':{
		$sp  = mssql_init('P_CLIENTES_FIDELIZADOS_DETALLE');
			mssql_bind($sp, '@ANO', mb_strtoupper($_POST["ano"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@MES', mb_strtoupper($_POST["mes"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ORGANIZACION', mb_strtoupper($_POST["org"], "UTF-8"), SQLINT4, false, false);	 			
			mssql_bind($sp, '@OFICINA', mb_strtoupper($_POST["ofi"], "UTF-8"), SQLINT4, false, false);	 
	 		mssql_bind($sp, '@ZONA', $_POST["zona"], SQLVARCHAR, false, false);	
			$res_sp=mssql_execute($sp);

			$datos=array();
		while($row = mssql_fetch_array($res_sp)){
			$totalMeses = ($row['Ene']+$row['Feb']+$row['Mar']+$row['Abr']+$row['May']+$row['Jun']+$row['Jul']+$row['Ago']+$row['Sep']+$row['Oct']+$row['Nov']+$row['Dic']);
				   $datos[] = array('CODIGO'           => $row['CODIGO'],
									'NOMBRES'          => utf8_encode($row['NOMBRES']),
									'ZONA_VENTAS'      => utf8_encode($row['ZONA_VENTAS']),
									'ZONA_DESCRIPCION' => utf8_encode($row['ZONA_DESCRIPCION']),
									'Ene'              => intval($row['Ene']), 
									'Feb'              => intval($row['Feb']), 
									'Mar'              => intval($row['Mar']), 
									'Abr'              => intval($row['Abr']), 
									'May'              => intval($row['May']), 
									'Jun'              => intval($row['Jun']), 
									'Jul'              => intval($row['Jul']), 
									'Ago'              => intval($row['Ago']), 
									'Sep'              => intval($row['Sep']), 
									'Oct'              => intval($row['Oct']), 
									'Nov'              => intval($row['Nov']), 
									'Dic'              => intval($row['Dic']), 
									'Total'            => $totalMeses,
									'TotalMesSig'      => intval($row['TOTAL_MES']),
									'clasificacion'	   =>$row["clasificacion"],
									'grupo1'          => utf8_encode($row['grupo1']),
									'grupo2'          => utf8_encode($row['grupo2']),
									'grupo3'          => utf8_encode($row['grupo3']),
									'grupo4'          => utf8_encode($row['grupo4'])
									
						 );
		 } 
		 echo json_encode($datos);
		 mssql_close();
 }break;
	case "zonas":
		 $oficina =$_POST["oficina"];
		  $sql =mssql_query("select 
		  zona_ventas,
		  zona_descripcion 
		  from t_zonas_ventas 
		  where zona_ventas like '".substr($oficina,0,2)."%' and n_seg_v='S'");
		
		 $zonas =array();
		
		 while($z=mssql_fetch_array($sql)){
			 $zonas[]=array(
			 	'zona_ventas'		=>$z["zona_ventas"],
				'zona_descripcion'	=>utf8_encode($z["zona_descripcion"]),
			 );
		 }
		 echo  json_encode($zonas);
	break;
}

?>