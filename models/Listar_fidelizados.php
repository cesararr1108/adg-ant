<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
case 'LISTA_COMPETENCIA':{		
		$sql = "SELECT ID,NOMBRE FROM T_COMPETENCIA WHERE ZONA='".$_POST['organizacion']."'"; 
 		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break; 
	
}

?>