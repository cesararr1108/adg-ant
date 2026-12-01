<?php
session_start();
require_once('../models/funciones.php');
conectar();
//print_r($_POST);
if(!empty($_FILES['archivo']['name'])){

   $subdir=explode("-", $_POST["nit"]);
	$subdir=$subdir[0];
	$nuevodir="../doc/".$subdir;
	
	if(!file_exists($nuevodir)){
  		mkdir($nuevodir, 0755);
	}
	chmod($nuevodir, 0777);	
	$return = array('ok'=>TRUE);
	$upload_folder  =$nuevodir;
	
	$nombre_archivo = $_FILES['archivo']['name'];

	$tamano_archivo = $_FILES['archivo']['size'];
	
	$tmp_archivo    = $_FILES['archivo']['tmp_name'];
			
	$archivador     = $upload_folder . '/' . $nombre_archivo;

	if (!move_uploaded_file($tmp_archivo, $archivador)) {
			   echo "false";
	 }else{
		    // 
			switch($_POST['op_up']){
				case 1:
			 	$camp="LINK_ACTA_S";
				break;
				case 2:
			 	$camp="LINK_DOC_ENC";
				break;
				case 3:
			 	$camp="LINK_FOTO";
				break;
				case 4:
			 	$camp="LINK_ACTA_COMP";
				break;
			}//switch($_POST['op_up']){
		
			//echo $camp."<br>";
			//capturo el nombre del archivo que estoy actualizando
			if($_POST["so"]=='w'){
				$sd='\\';
			}else{
		  			$sd='/';	
				}
			//echo $sd."<br>";
	    	$nomacrh=explode($sd,$_POST["nomacrh"]);		
			$ult_pos=count($nomacrh);
			$nomacrh=$nomacrh[$ult_pos-1];
			//echo "nomarch  ".$nomacrh[0].'    '.$nomacrh[1].'   '.$nomacrh[2]."<br>";
		
	   		///echo $nuevodir.$sd.$nomacrh[$ult_pos-1];
			$update ="UPDATE T_ENCUESTAS SET ".$camp." ='".$nuevodir.'/'.$nomacrh."' WHERE ID=".$_POST["id"].";";
	
      	  $q = mssql_query($update);
			if($q){
				echo $_POST["id"];
			}
	  }	
}

		
?>