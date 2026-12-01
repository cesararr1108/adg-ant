<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'G_PUBLICIDAD':{
	 /* @GRUPO_ARTICULO CHAR(9),
		@FECHA_INICIAL  DATE,
		@FECHA_FINAL    DATE,
		@URL_IMG        VARCHAR(255),
		@USUARIO        INT,
		@ORG            CHAR(4),
		@NOTAS          VARCHAR(255),
		@ID             INT,
		@ID_OUT         INT OUTPUT*/
	 //print_r($_POST);
	 $idOut = 0; 
	 $sp  = mssql_init('P_IMAGENES_PUBLICITARIAS_I');
			mssql_bind($sp, '@GRUPO_ARTICULO', $_POST['grupo'], SQLVARCHAR, false, false);
		    mssql_bind($sp, '@FECHA_INICIAL',  Formato_Fecha_M_D_A($_POST['fhini']), SQLVARCHAR, false, false); 
		    mssql_bind($sp, '@FECHA_FINAL',    Formato_Fecha_M_D_A($_POST['fhfin']), SQLVARCHAR, false, false); 
		    mssql_bind($sp, '@URL_IMG',        $_POST['nombre'], SQLVARCHAR, false, false); 
		    mssql_bind($sp, '@USUARIO',        $_POST['usuario'], SQLINT4,    false, false); 
		    mssql_bind($sp, '@ORG',            $_POST['org'], SQLVARCHAR,    false, false); 
	        mssql_bind($sp, '@NOTAS',          $_POST['desc'], SQLVARCHAR,    false, false); 
		    mssql_bind($sp, '@ID',             $_POST['id'], SQLINT4,    false, false);
	 		mssql_bind($sp, '@TIPO',           $_POST['tipo'], SQLVARCHAR,    false, false);
		    mssql_bind($sp, '@ID_OUT',         $idOut, SQLINT4, true, false);
	 $r   = mssql_execute($sp);
	   if($idOut>0){
		  echo $idOut;
	   }else{
		  echo 0;   
	   }
	 mssql_close();     
 }break;
 case 'S_PUBLICIDAD':{
	 $sp  = mssql_init('P_IMAGENES_PUBLICITARIAS_S');
	        mssql_bind($sp, '@ANO', $_POST['ano'], SQLVARCHAR, false, false);
		    mssql_bind($sp, '@MES', $_POST['mes'], SQLVARCHAR, false, false);
		    mssql_bind($sp, '@ORG', $_POST['org'], SQLVARCHAR, false, false); 
	  $r   = mssql_execute($sp);
	echo json_encode(GenerarArray($r,'SP'));
 }break;
 case 'D_PUBLICIDAD':{
  $sql = "DELETE FROM T_IMAGENES_PUBLICITARIAS WHERE ID='".$_POST['id']."'";
  if(mssql_query($sql)){
	  echo 1;
  }else{
	  echo 0;
  }
 }break;
 case 'S_PUBLICIDAD_ACTIVA':{
	 if($_POST['org']=='1000') {$newid=',newid()';} else {$newid='';}
	 $sql ="SELECT 
				I.URL_IMG,
				I.NOTAS
			FROM T_IMAGENES_PUBLICITARIAS I 
			WHERE 
				CAST(I.FECHA_INICIAL AS DATE)<=CAST(GETDATE() AS DATE) AND 
				CAST(I.FECHA_FINAL AS DATE)>=CAST(GETDATE() AS DATE) AND
			    I.ORGANIZACION_VENTAS = '".$_POST['org']."' AND TIPO='L' ORDER BY notas ".$newid;
	echo json_encode(GenerarArray($sql,''));
 }break;
 case "SUBIR":
	    $return        = array('ok'=>TRUE);
		$upload_folder ='../../ImagenesPublicitarias';
		$nombre        = $_POST['nombre'];
		
		$nombre_archivo = $_FILES['archivo']['name'];
		$tipo_archivo = $_FILES['archivo']['type'];
		$tipo_archivo=explode("/",$tipo_archivo);
		
		if($tipo_archivo[1]=="png"){
			$tipo_archivo   = $_FILES['archivo']['type'];
			$tamano_archivo = $_FILES['archivo']['size'];
			$tmp_archivo    = $_FILES['archivo']['tmp_name'];
			$archivador     = $upload_folder . '/' . $nombre.'.png';
			if(!move_uploaded_file($tmp_archivo, $archivador)){
			 echo "No se ha podido cargar la imagen .";
			}else{
			 echo  "true";
			}
		}else{
			echo "La imagen debe ser de tipo PNG.";
	    }
   break;
	/*AGREGADO POR CESAR PRA CARGAR LAS IMAGENES DE DESCUENTOS SOLO PARA CLIENTES*/
		
 case 'S_PUBLICIDAD_DTOS_MES':{
	 if($_POST['org']=='1000') {$newid=',newid()';} else {$newid='';}
	 
	 $sql ="SELECT 
				I.URL_IMG,
				I.NOTAS,
				I.TIPO
			FROM T_IMAGENES_PUBLICITARIAS I 
			WHERE 
				CAST(I.FECHA_INICIAL AS DATE)<=CAST(GETDATE() AS DATE) AND 
				CAST(I.FECHA_FINAL AS DATE)>=CAST(GETDATE() AS DATE) AND
			    I.ORGANIZACION_VENTAS = '".$_POST['org']."' AND TIPO='M' ORDER BY notas ".$newid;
	echo json_encode(GenerarArray($sql,''));
 }break;
}