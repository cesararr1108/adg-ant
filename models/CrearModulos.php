 <?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){ 
   case "ListarGrupos"://print_r($_POST);
             $sql="SELECT grupo FROM t_modulos GROUP BY grupo";  
			 $Query=GenerarArray($sql,"");
			 echo json_encode($Query);
   mssql_close();
   break;   
   case "Ult_modulo"://print_r($_POST);
             $sql="SELECT top 1 NUMERO,  
			CASE
			WHEN GRUPO=11 THEN SUBSTRING(NUMERO, 4, 3) 
			ELSE
			SUBSTRING(NUMERO, 3, 2) 
			END   as ult   
			FROM t_modulos WHERE grupo='".$_POST["Grupo"]."'
			ORDER BY CASE WHEN ISNUMERIC(SUBSTRING(NUMERO, 3, 2))=1 THEN CAST(SUBSTRING(NUMERO, 3, 2) AS INT) ELSE 0 END DESC";  
			 $Query=GenerarArray($sql,"");
			 echo json_encode($Query);
   mssql_close();
   break;
   case "CargarModulos"://print_r($_POST);
             $sql="SELECT ID,DESCRIPCION,TITULO,NUMERO,CASE
			WHEN GRUPO=11 THEN SUBSTRING(NUMERO, 4, 3) 
			ELSE
			SUBSTRING(NUMERO, 3, 2) 
			END   as numero_modulo,ARCHIVO,GRUPO
			FROM t_modulos  
			ORDER BY GRUPO,CASE WHEN ISNUMERIC(SUBSTRING(NUMERO, 3, 2))=1 THEN CAST(SUBSTRING(NUMERO, 3, 2) AS INT) ELSE 0 END DESC";  
			 $Query=GenerarArray($sql,"");
			 echo json_encode($Query);
   mssql_close();
   break;
   case "CargarModuloFrom"://print_r($_POST);
             $sql="SELECT ID,DESCRIPCION,TITULO,NUMERO,CASE
			WHEN GRUPO=11 THEN SUBSTRING(NUMERO, 4, 3) 
			ELSE
			SUBSTRING(NUMERO, 3, 2) 
			END   as numero_modulo,ARCHIVO,GRUPO
			FROM t_modulos  
			WHERE ID=".$_POST["dato"]."
			ORDER BY CASE WHEN ISNUMERIC(SUBSTRING(NUMERO, 3, 2))=1 THEN CAST(SUBSTRING(NUMERO, 3, 2) AS INT) ELSE 0 END DESC";  
			 $Query=GenerarArray($sql,"");
			 echo json_encode($Query);
   mssql_close();
   break;
   case "GuardarModulo":
 			   $titulo     		=$_POST["Titulo"];
			   $descripcion		=$_POST["Descripcion"];
			   $numero			='';
			   $grupo			=$_POST["Grupo"]; 
			   $icono			=$_POST["icono"];
			   $nombre			=$_POST["Nombre"];
		//CASO MODULOS CALIDAD
		if($grupo=='11'){$numero='100'.$_POST["Numero"];}else{$numero=$grupo.$_POST["Numero"];}			   
   $sp  = mssql_init('P_MODULOS_I');
			    mssql_bind($sp, '@TITULO', strtoupper(QuitarCaracter($titulo)) , SQLVARCHAR, false, false);  
				mssql_bind($sp, '@DESCRIPCION', strtoupper(QuitarCaracter($descripcion)) , SQLVARCHAR, false, false); 
				mssql_bind($sp, '@NUMERO', strtoupper(QuitarCaracter($numero)) , SQLVARCHAR, false, false); 
				mssql_bind($sp, '@ARCHIVO', QuitarCaracter($nombre) , SQLVARCHAR, false, false); 
				mssql_bind($sp, '@GRUPO', strtoupper(QuitarCaracter($grupo)) , SQLVARCHAR, false, false);  
	            mssql_bind($sp, '@ID', $id, SQLINT4, true, false);  
			   $r   = mssql_execute($sp);
			   if($id>0){
				  echo $id; 
			   }else{
				   echo 0;
			   }
		
//print_r($_POST['data']); 
   mssql_close();
   break;
   case "subir":
	    $return = array('ok'=>TRUE);
		$upload_folder ='../resources/icons_modulos/'.$_POST["grupo"];$numero='';
if($_POST["grupo"]=='11'){$numero='100'.$_POST["modulo"];}else{$numero=$_POST["grupo"].$_POST["modulo"];}
		
		$nombre_archivo = $_FILES['archivo']['name'];
		$tipo_archivo = $_FILES['archivo']['type'];
		$tipo_archivo=explode("/",$tipo_archivo);
		
		if($tipo_archivo[1]=="png")
		{
			$tipo_archivo = $_FILES['archivo']['type'];
			$tamano_archivo = $_FILES['archivo']['size'];
			$tmp_archivo = $_FILES['archivo']['tmp_name'];
			$archivador = $upload_folder . '/' . $numero.'.png';
			if (!move_uploaded_file($tmp_archivo, $archivador)) 
			{
			 echo "No se ha podido cargar la imagen .";
			}else{echo  "true";}
		}else{echo  "La imagen debe ser de tipo PNG.";}


   break;
   case "ActualizarModulo":
               $id				=$_POST["IdPer"];
 			   $titulo     		=$_POST["Titulo"];
			   $descripcion		=$_POST["Descripcion"];
			   $numero			='';
			   $grupo			=$_POST["Grupo"]; 
		//CASO MODULOS CALIDAD
		if($grupo=='11'){$numero='100'.$_POST["Numero"];}else{$numero=$grupo.$_POST["Numero"];}
			   $nombre			=$_POST["Nombre"];
   $sp  = mssql_init('P_MODULOS_U');			    
		        mssql_bind($sp, '@ID', $id, SQLINT4, false, false); 
			    mssql_bind($sp, '@TITULO', strtoupper(QuitarCaracter($titulo)) , SQLVARCHAR, false, false);  
				mssql_bind($sp, '@DESCRIPCION', strtoupper(QuitarCaracter($descripcion)) , SQLVARCHAR, false, false); 
				mssql_bind($sp, '@NUMERO', strtoupper(QuitarCaracter($numero)) , SQLVARCHAR, false, false); 
				mssql_bind($sp, '@ARCHIVO', QuitarCaracter($nombre) , SQLVARCHAR, false, false); 
				mssql_bind($sp, '@GRUPO', strtoupper(QuitarCaracter($grupo)) , SQLVARCHAR, false, false);   
					   
			   $r   = mssql_execute($sp);
		 
				  echo $id;  
			    
   mssql_close();
   break;
    
   case "EliminarModulo":
             
 					$delete="DELETE FROM T_MODULOS_PERMISOS WHERE modulos_id = ".$_POST["id"];
				  $q1 = mssql_query($delete);
				    $delete="DELETE FROM T_MODULOS WHERE ID=".$_POST["id"];
				  $q1 = mssql_query($delete);
				   if($q1){
					  echo 1; 
				   }else{
				      echo 0;
				   }
			   
   mssql_close();	        
   break;
}

?>