<?php
$host="192.168.1.94";
$port=21;
$user="adg-multiroma";
$password="6016692";
$ruta="http://200.119.125.157/adg/resources/Documentos/".$_GET["archivo"];
header('Location: '.$ruta);
exit;
$remote_file=$_GET["archivo"];

$local_file = $remote_file;

$handle = fopen($local_file, 'w');
//******************************
//CONEXION AL FTP
$conn_id=@ftp_connect($host,$port);

	//verifico si hay conexion con el ftp
	if($conn_id)
	{
	   	# Realizamos el login con nuestro usuario y contraseña
		if(@ftp_login($conn_id,$user,$password))
		{
			 if (ftp_fget($conn_id, $handle, $remote_file, FTP_ASCII, 0)) {
			 }
		}
	}
?>