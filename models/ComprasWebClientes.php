<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
case 19:
	    $oficina = $_POST['oficina'];
		$anio    = $_POST['anio'];
		
	    $sp  = mssql_init('P_CLIENTES_WEB_FIDELIZADOS');
	           mssql_bind($sp, '@OFICINA', $oficina, SQLVARCHAR, false, false); 
		       mssql_bind($sp, '@ANIO', $anio, SQLVARCHAR, false, false); 
	    $r   = mssql_execute($sp);
   	    $Query = GenerarArray($r,"SP"); 
		echo  json_encode($Query);
	break;
}
?>