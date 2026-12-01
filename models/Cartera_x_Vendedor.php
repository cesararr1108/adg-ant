<?php
set_time_limit(600);
ini_set('mssql.timeout', 600);
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'S_CARTERA_X_VENDEDOR':{
     $sp  = mssql_init('ZP_CARTERA_X_VENDEDOR2');
	        mssql_bind($sp, '@ZONA_VENTAS', $_POST["cod"], SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ORGANIZACION', $_POST["org"], SQLVARCHAR, false, false);					   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
}