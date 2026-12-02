<?php
include('funciones.php');
//session_start();
conectar();

switch($_POST['op']){
		
 case 'SEPARACION':{
	 $sp  = mssql_init('P_INDICADOR_SEPARACION');
	        mssql_bind($sp, '@ALMACEN', mb_strtoupper($_POST["alm"],  "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_INI', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh1']), "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_FIN', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh2']), "UTF-8"), SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
  case 'FACTURACION':{
	 $sp  = mssql_init('P_INDICADOR_FACTURACION');
	        mssql_bind($sp, '@OFICINA', mb_strtoupper($_POST["alm"],  "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_INI', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh1']), "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_FIN', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh2']), "UTF-8"), SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
 case 'EMPAQUE'://print_r($_POST);
     $sp  = mssql_init('P_INDICADOR_EMPAQUE');
	        mssql_bind($sp, '@ALMACEN', mb_strtoupper($_POST["alm"],  "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_INI', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh1']), "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_FIN', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh2']), "UTF-8"), SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
 mssql_close();
 break;
 case 'OT_PENDIENTES'://print_r($_POST);
      $sp  = mssql_init('P_INDICADOR_OT');
	        mssql_bind($sp, '@ALMACEN', $_POST["alm"], SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_INI', Formato_Fecha_M_D_A($_POST['fh1']), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_FIN', Formato_Fecha_M_D_A($_POST['fh2']), SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
 	 echo json_encode(GenerarArray($r,'SP'));
 mssql_close();
 break;
 case 'DESPACHO'://print_r($_POST);
     $sp  = mssql_init('P_INDICADOR_DESPACHO');
	        mssql_bind($sp, '@ALMACEN', mb_strtoupper($_POST["alm"],  "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_INI', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh1']), "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FH_FIN', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh2']), "UTF-8"), SQLVARCHAR, false, false);			
			mssql_bind($sp, '@TIPO',  $_POST['tipo'], SQLINT4, false, false);		   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
 mssql_close();
 break;
		
 case "SEPARACION_ALL":
			
			 $respuesta=array();
			 /*OT GENERADAS A LA FECHA*/	
			 $sw=1;
			 $sp  = mssql_init('P_INDICADORES_ACUMULADOS');
					
					mssql_bind($sp, '@FH_INI',  Formato_Fecha_M_D_A($_POST['fh1']), SQLVARCHAR, false, false);		
					mssql_bind($sp, '@FH_FIN',  Formato_Fecha_M_D_A($_POST['fh2']), SQLVARCHAR, false, false);	
					mssql_bind($sp, '@ALMACEN', $_POST["alm"], 						SQLVARCHAR, false, false);		
					mssql_bind($sp, '@OP',  	$sw, 								SQLINT4, 	false, false);		   
			 $r   = mssql_execute($sp);
			/// $r	  = GenerarArray($r,'SP');
		
			$datos1=array();
		
			/*ot generadas en la fecha seleccionada vs separadas*/
			$datos1=GenerarArray($r,'SP');
	
		
			/*OT SEPARADAS HOY*/
			conectar();
			 $sw=2;
			 $sp1  = mssql_init('P_INDICADORES_ACUMULADOS');
					
					mssql_bind($sp1, '@FH_INI'	,  Formato_Fecha_M_D_A($_POST['fh1']),  SQLVARCHAR, false, false);		
					mssql_bind($sp1, '@FH_FIN'	,  Formato_Fecha_M_D_A($_POST['fh2']),  SQLVARCHAR, false, false);	
					mssql_bind($sp1, '@ALMACEN'	,  $_POST["alm"], 						SQLVARCHAR, false, false);		
					mssql_bind($sp1, '@OP'		,  $sw, 								SQLINT4, 	false, false);		   
			 $r1   = mssql_execute($sp1);
		
		     $datos2=array();
		
			 $datos2=GenerarArray($r1,'SP');
			/*ot separadas el dia de la fecha incluyendo los arrastres*/

			/*ARRASTRES*/
		     $sw=3;
			 $datos3=array();
			 conectar();	 
		
			 $sp2  = mssql_init('P_INDICADORES_ACUMULADOS');
					
					mssql_bind($sp2, '@FH_INI'	,  Formato_Fecha_M_D_A($_POST['fh1']),  SQLVARCHAR, false, false);		
					mssql_bind($sp2, '@FH_FIN'	,  Formato_Fecha_M_D_A($_POST['fh2']),  SQLVARCHAR, false, false);	
					mssql_bind($sp2, '@ALMACEN'	,  $_POST["alm"], 						SQLVARCHAR, false, false);		
					mssql_bind($sp2, '@OP'		,  $sw, 								SQLINT4, 	false, false);		   
			 $r2   = mssql_execute($sp2);

			$datos3=GenerarArray($r2,'SP');
			/*arrastres*/

			$respuesta[]=array(
				'ot_rango'		=>$datos1,
				'ot_sep_total'	=>$datos2,
				'arrastres'		=>$datos3
			);
		
		echo json_encode($respuesta);
  break;
  case "FACTURACION_ALL":
		
		 $sw=4;
		
		 $sp  =mssql_init('P_INDICADORES_ACUMULADOS');
				mssql_bind($sp, '@FH_INI'	,  Formato_Fecha_M_D_A($_POST['fh1']),  SQLVARCHAR, false, false);		
				mssql_bind($sp, '@FH_FIN'	,  Formato_Fecha_M_D_A($_POST['fh2']),  SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ALMACEN'	,  $_POST["alm"], 						SQLVARCHAR, false, false);		
				mssql_bind($sp, '@OP'		,  $sw, 								SQLINT4, 	false, false);		   
		$r2   = mssql_execute($sp);	
		
		
		$respuesta=GenerarArray($r2,'SP');
		
		echo json_encode($respuesta);

		
  break;
		
  case "EMPAQUE_ALL":
		
		 $sw=5;
		
		 $sp  =mssql_init('P_INDICADORES_ACUMULADOS');
				mssql_bind($sp, '@FH_INI'	,  Formato_Fecha_M_D_A($_POST['fh1']),  SQLVARCHAR, false, false);		
				mssql_bind($sp, '@FH_FIN'	,  Formato_Fecha_M_D_A($_POST['fh2']),  SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ALMACEN'	,  $_POST["alm"], 						SQLVARCHAR, false, false);		
				mssql_bind($sp, '@OP'		,  $sw, 								SQLINT4, 	false, false);		   
		 $r   = mssql_execute($sp);	
		
		
		$respuesta=GenerarArray($r,'SP');
		
		echo json_encode($respuesta);

  break;
		
  case "DESPACHOS_ALL":
		
		 $sw=6;
		
		 $sp  =mssql_init('P_INDICADORES_ACUMULADOS');
				mssql_bind($sp, '@FH_INI'	,  Formato_Fecha_M_D_A($_POST['fh1']),  SQLVARCHAR, false, false);		
				mssql_bind($sp, '@FH_FIN'	,  Formato_Fecha_M_D_A($_POST['fh2']),  SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ALMACEN'	,  $_POST["alm"], 						SQLVARCHAR, false, false);		
				mssql_bind($sp, '@OP'		,  $sw, 								SQLINT4, 	false, false);		   
		 $r   = mssql_execute($sp);	
		
		
		$respuesta=GenerarArray($r,'SP');
		
		echo json_encode($respuesta);

  break;	

		
}
?>