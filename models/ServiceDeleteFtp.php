<?php
require('funciones.php');

if(isset($_POST["ruta"])){
	$del =eliminarFtp($_POST["ruta"]);
	if($del){
		echo  json_encode(array(
		  'ok'=>true
		));
	}else{
		echo  json_encode(array(
		  'ok'=>false
		));
	}
}
