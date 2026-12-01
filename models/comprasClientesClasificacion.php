<?php
session_start();
require_once('funciones.php');
conectar();

$oficina=$_POST["oficinas"];
$semanas =$_POST["semanas"]*7;
$clasificacion =$_POST["clasificacion"];

$sp  = 
		mssql_init('SP_COMPRAS_CLIENTES_CALIFICACION');
		mssql_bind($sp, '@CLASIFICACION', $clasificacion, SQLVARCHAR, false, false);
		mssql_bind($sp, '@SEMANAS', $semanas, SQLINT4, false, false);
		mssql_bind($sp, '@OFICINA', $oficina, SQLVARCHAR, false, false);
			  
$exe=mssql_execute($sp);
echo  json_encode(GenerarArray($exe,'SP'));

/*
$matriz=array();

while($r=mssql_fetch_array($exe)){
	$matriz[]=array_map('utf8_encode',$r);
}

echo  json_encode($matriz);*/
