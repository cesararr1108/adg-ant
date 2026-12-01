<?php 
//funciones de validacion
//esta funcion valida el tipo de archivo 
//los permitidos son .doc,.docx,.docm,.dotx,.txt,.pdf,.jpg,.png
function ValidarTipo($archivo){
 $ext_validas=array("doc","docx","docm","dotx","pdf","jpg","jpeg","png","rar","zip");
 $valido=false;	
 //para capturar la extension debo recorrer el archivo 
 $string=explode(".",$archivo);	
 //la extension es la ultima posicion del $string, por si el nombre del archivo contiene puntos
 $ext=$string[count($string)-1];
 for($i=0;$i<count($ext_validas);$i++){
	if(strtoupper($ext)==strtoupper($ext_validas[$i])){
		$valido=true;
	}
 }
 return $valido;
}
//funcion que captura el nombre del archivo
function NombreArchivo($archivo){
  $string=explode(".",$archivo);	
  $archivo=str_replace($archivo,".".$string[count($string)-1],"");
  return $string[count($string)-1];
}

/*$return = Array('ok'=>TRUE);
$upload_folder  = 'http://192.168.1.10/volume1/Documentos_web';
$nombre_archivo = $_FILES['archivo']['name'];
$tipo_archivo   = $_FILES['archivo']['type'];
$tamano_archivo = $_FILES['archivo']['size'];
$tmp_archivo    = $_FILES['archivo']['tmp_name'];
//*/

//*******************************
//DATOS DE CONEXION DEL FTP
$return = Array('ok'=>TRUE);
$ruta="../../Documentos/";
//******************************
//CONEXION AL FTP
$nombre_archivo = $_FILES['archivo']['name'];
$tipo_archivo   = $_FILES['archivo']['type'];
$tamano_archivo = $_FILES['archivo']['size'];
$tmp_archivo    = $_FILES['archivo']['tmp_name'];
$fichero_subido = $ruta . basename($_FILES['archivo']['name']);

if (move_uploaded_file($_FILES['archivo']['tmp_name'], $fichero_subido)) {
    echo "s";
} else {
    echo "n";
}

/*
$conn_id=@ftp_connect($host,$port);
//VERIFICO SI ES CORRECTA

$existe=false;
//verifico si el tipo de archivo es valido

if(ValidarTipo($nombre_archivo)){
	//capturo el nombrel del archivo que se esta cargando
	$nom_archivo_post=NombreArchivo($nombre_archivo);
	//verifico si hay conexion con el ftp
	if($conn_id)
	{
	   	# Realizamos el login con nuestro usuario y contraseña
		if(@ftp_login($conn_id,$user,$password))
		{
			 # Canviamos al directorio especificado
			if(ftp_chdir($conn_id,$ruta))
			{  
			   if(ftp_put($conn_id,$nombre_archivo,$tmp_archivo,FTP_BINARY))
					   echo "s";
				     else
					   echo "es";			
			}//if(@ftp_chdir($conn_id,$ruta))	
			  
		}//if(@ftp_login($conn_id,$user,$password))
		else{
		   echo "el";	
		}
	}//if($conn_id)
	else{
	   echo "ec";	
	}
	
}else{
   echo "nv";	
}
*/
/*
if($conn_id)
	{
		# Realizamos el login con nuestro usuario y contraseña
		if(@ftp_login($conn_id,$user,$password))
		{
			# Canviamos al directorio especificado
			if(@ftp_chdir($conn_id,$ruta))
			{
				//verifico si el
				$contents = ftp_nlist($conn_id, $ruta);//LISTO LOS DIRECTORIOS DE $ruta
				for($i=0;$i<count($contents);$i++){
					
					$archivo=explode("/",$contents[$i]);// CAPTURO LOS ARCHIVOS DE $ruta
					$nombre=$archivo[count($archivo)-1];//nombre del archivo con su extension
                    
					
					if($string[0]==$nombre_archivo){//verifico si ya existe 
					   $existe=true;
					}
				}//for
				if(!$existe){
					if(@ftp_put($conn_id,$nombre_archivo,$tmp_archivo,FTP_BINARY))
					   echo "s";
				     else
					   echo "es";
				}else{
				   echo "e";	
				}
				 
			}
		}else{
		   echo "el";	
		}
	}else{
	      echo "ec";
	}
	*/
/*
$archivador     = $upload_folder . '/' . $nombre_archivo;
move_uploaded_file($tmp_archivo, $archivador);*/
?>