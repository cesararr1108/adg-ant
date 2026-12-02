<?php 
include('funciones.php');
session_start();
$conn = conectar();
switch($_POST['op']){
   case "verificar":
	    /* $spSql  = "{call [dbo].[P_HUM_SOPORTES_SYS](?,?)}";
		 $datos  = array();

		 $sw = trim($_POST["sw"]);
		 $usuario_r = $_SESSION["ses_Id"];
         //print_r($_POST);
		 $params = array(
		                  array($sw             ,SQLSRV_PARAM_IN),
						  array($usuario_r      ,SQLSRV_PARAM_IN)
						);
		 $Query = sqlsrv_query($conn, $spSql, $params);		 
				  
		 if($Query === false) {
			die( print_r(sqlsrv_errors(), true));
		 }else{
				  while($row = sqlsrv_fetch_array($Query)){
	
					$datos[] = array(   
										'id'         =>trim($row['ID']),
										'id_dpto'         =>trim($row['ID_DPTO']),
										'requerimiento'         =>trim($row['REQUERIMIENTO']),
										'oficina_ventas'         =>trim($row['OFICINA_VENTA']),
										'causal'         =>trim($row['CAUSAL']),
										'estado'     =>trim($row['ESTADO'])
									 );
				  }//while($row = mssql_fetch_array($r)){
		 }
		echo json_encode($datos);
		sqlsrv_free_stmt($Query); 
		sqlsrv_close($conn);*/
		 $sw = trim($_POST["sw"]);
		 $usuario_r = $_SESSION["ses_Id"];
		 $sp  = mssql_init('P_HUM_SOPORTES_SYS'); 
		        mssql_bind($sp, '@OP'		, $sw,      SQLINT4, false, false);
		        mssql_bind($sp, '@USUARIO'	, $usuario_r, SQLINT4, true, false);
				   
		  $Query   = mssql_execute($sp);
		
		 while($row = sqlsrv_fetch_array($Query)){
	
					$datos[] = array(   
										'id'             =>trim($row['ID']),
										'id_dpto'        =>trim($row['ID_DPTO']),
										'requerimiento'  =>trim($row['REQUERIMIENTO']),
										'oficina_ventas' =>trim($row['OFICINA_VENTA']),
										'causal'         =>trim($row['CAUSAL']),
										'estado'     	 =>trim($row['ESTADO'])
									 );
				  }//while($row = mssql_fetch_array($r)){
	echo json_encode($datos);
	mssql_close();
   break;
   case "soporte_i":
   
			 ///$spSql        = "{call [dbo].[P_HUM_SOPORTES_SYS_I](?,?,?,?,?,?,?,?)}"; 
		
             $id        = 0;
			 $oficina        = $_POST["oficina"]; 
			 $id_dpto        = $_POST["id_dpto"]; 
             $requerimiento  = utf8_decode(strtoupper($_POST["requerimiento"]));  
			 $usuario_c      = $_SESSION["ses_Id"];
		     $causal         = $_POST["causal"];
			 $tipo           = $_POST["tipo"];
			 $min            = $_POST["minutos"];
		
		  $sp  = mssql_init('P_HUM_SOPORTES_SYS_I');
				  mssql_bind($sp, '@ID_DPTO', 			 $id_dpto ,   SQLINT4, false, false);
				  mssql_bind($sp, '@USUARIO_RESPONSABLE',$usuario_c , SQLINT4, false, false);
				  mssql_bind($sp, '@CAUSAL',        	 $causal ,   SQLINT4, false, false);
				  mssql_bind($sp, '@REQUERIMIENTO',      $requerimiento, SQLVARCHAR, false, false);
				  mssql_bind($sp, '@OFICINA_VENTA',    	 QuitarCaracter($oficina), SQLVARCHAR, false, false);
				  mssql_bind($sp, '@TIPO',      		 $tipo ,  SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@MINUTO',			 $min ,   SQLINT4, false, false);
				  mssql_bind($sp, '@ID', $id ,              SQLINT4, true, false);   
				  
				 
				   
				   $r   = mssql_execute($sp);
				   if($id>0){
					   echo $id; 
				   }else{
					   echo 0;
				   }
		     mssql_close();
			 /*  $params = array(
								  array(trim($id_dpto)          ,SQLSRV_PARAM_IN),
								  array(trim($usuario_c)        ,SQLSRV_PARAM_IN),
								  array(trim($causal)           ,SQLSRV_PARAM_IN),
								  array(trim($requerimiento)    ,SQLSRV_PARAM_IN),
								  array(trim($oficina)          ,SQLSRV_PARAM_IN),
								  array(trim($tipo)             ,SQLSRV_PARAM_IN),							 
								  array(trim($min)              ,SQLSRV_PARAM_IN),
								  array(&$id                    ,SQLSRV_PARAM_OUT)
							);				 
			
			
			 $Query = sqlsrv_query($conn, $spSql, $params);		 
		
			 sqlsrv_next_result($Query);	 
			
			 if($Query === false) {
				die( print_r(sqlsrv_errors(), true));
			 }else{
				    echo $id;	  
			 }
			sqlsrv_free_stmt($Query); 
			sqlsrv_close($conn);*/
		
		
		
   break;
   case "soporte_u":
		    //  $spSql        = "{call [dbo].[P_HUM_SOPORTES_SYS_U](?,?)}"; 

			 $id         = $_POST["id"]; 
             $respuesta  = utf8_decode(strtoupper($_POST["respuesta"]));  
		     $sp  = mssql_init('P_HUM_SOPORTES_SYS_U'); 
		            mssql_bind($sp, '@ID'		,  $id,        SQLINT4, false, false);
		            mssql_bind($sp, '@RESPUESTA' , $respuesta, SQLVARCHAR, false, false);
				   
		    $Query   = mssql_execute($sp);
		    
		   if($Query){
				echo 1;
			}
			mssql_close();
		/*
			   $params = array(
								  array(trim($id)          ,SQLSRV_PARAM_IN),
								  array(trim($respuesta)   ,SQLSRV_PARAM_IN)
							);				 
			
			
			 $Query = sqlsrv_query($conn, $spSql, $params);		 

			
			 if($Query === false) {
				die( print_r(sqlsrv_errors(), true));
			 }else{
				    echo $id;	  
			 }
			sqlsrv_free_stmt($Query); 
			sqlsrv_close($conn);	*/        
   break;
}
?>