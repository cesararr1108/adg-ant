 <?php

include('funciones.php');
session_start();
conectar();

function quitarExtension($archivo) {
    $info   = pathinfo($archivo);
	$info   = $info['filename'];
	$info   = '1'.substr($info, 1,strlen($info));
    return $info;
}

function eliminarItem ($arr,$item){
    $sw=false;
	$i=0;
	while($sw==false || $i<20000){
		
		if($arr[$i]==$item){
			$sw=true;
			unset($arr[$i]);
		}
		$i++;
	}
	
}
switch($_POST['op']){
        
 case 'B_MATERIALES':{
   $b_regu = palabras_materiales(utf8_decode($_POST['term']),'m');
   $sql="SELECT DISTINCT TOP 10
			 UPPER(M.CODIGO_MATERIAL+' - '+ISNULL(M.DESCRIPCION2,M.DESCRIPCION)) AS value, 
			 M.CODIGO_MATERIAL, 
			 ISNULL(M.DESCRIPCION2,M.DESCRIPCION) AS DESCRIPCION ,
			 ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS LAB
		 FROM T_MATERIALES M 
		 LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP =M.CODIGO_SAP
		 WHERE ".$b_regu." ";
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
 }break; 
   
   case "subir":{
	  
	   $numero		   = $_POST['codigo_material'];
	   $nombre_archivo = $_FILES['archivo']['name'];
	   $tipo_archivo   = $_FILES['archivo']['type'];
	   $tmp_archivo    = $_FILES['archivo']['tmp_name'];
	   $ext = pathinfo($nombre_archivo, PATHINFO_EXTENSION);

	   //$archivador = $upload_folder . '/' . $numero.'.png';
	   $rutaRemota  = 'web/imagenesMateriales/'.$numero.".".$ext;
	   move_uploaded_file($tmp_archivo,$nombre_archivo );
	   $file=getcwd()."/".$nombre_archivo;
	
	   $subir		=  uploadFileFtp($rutaRemota,$file);
	   
	   
	   if($subir){
		   echo  json_encode(
		   	array(
				'ok'=>true,
				'ruta'=>"web/imagenesMateriales/".$nombre_archivo
			));
		   
		   if(file_exists($file)){
			   unlink($file);
		   }
	   }else{
		  echo  json_encode(
		   	array(
				'ok'=>false,
				'ruta'=>"web/imagenesMateriales/".$nombre_archivo
			));	   
		   
	   }
	 
	   /*
        $numero=$_POST['codigo_material'];
	    $return = array('ok'=>TRUE);
		$upload_folder ='../../FotosProductos/'; 
		
		$nombre_archivo = $_FILES['archivo']['name'];
		$tipo_archivo = $_FILES['archivo']['type'];
		$tipo_archivo=explode("/",$tipo_archivo);
		
		if($tipo_archivo[1]=="png")
		{
			$tipo_archivo = $_FILES['archivo']['type'];
			$tamano_archivo = $_FILES['archivo']['size'];
			$tmp_archivo = $_FILES['archivo']['tmp_name'];
			$archivador = $upload_folder . '/' . $numero.'.png';
            
            unlink($archivador);
			if (!move_uploaded_file($tmp_archivo, $archivador)) 
			{
			 echo "No se ha podido cargar la imagen .";
			}else{echo  "true";}
		}else{echo  "La imagen debe ser de tipo PNG.";}*/
}

   break;    
	case "list_material":
		 $filtro =$_POST["filtro"];
		 
		$sql = "SELECT
            M.CODIGO_MATERIAL,
            M.DESCRIPCION,
            M.GRUPO_ARTICULOS
        FROM T_MATERIALES M
        WHERE 
            LEN(M.CODIGO_MATERIAL) = 10
            AND M.CODIGO_MATERIAL LIKE '1%'
            AND M.ANULADA = 0
            AND M.DESCRIPCION NOT LIKE '%DESCONTINUADO%'";

		if ($filtro != '') {
			$filtro = addslashes($filtro); // Escapar caracteres especiales
			if (is_numeric($filtro)) {
				$sql .= " AND M.CODIGO_MATERIAL LIKE '%$filtro%'";
			} else {
				$condicionPalabras = palabras_materiales($filtro, 'M');
				if (!empty($condicionPalabras)) {
					$sql .= " AND ($condicionPalabras)";
				} else {
					die("Error: La función palabras_materiales devolvió un valor vacío.");
				}
			}
		}

		$sql .= " ORDER BY M.CODIGO_MATERIAL";

		//echo $sql;
		$query=mssql_query($sql);
		
		$materiales =array();
		$data_final =array();
		
		while($r=mssql_fetch_array($query)){
			$codigo_url ='1'. substr( $r["CODIGO_MATERIAL"],1,strlen($r["CODIGO_MATERIAL"]) );
			$materiales[]=array(
				'codigo_material'	=>trim($r["CODIGO_MATERIAL"]),
				'descripcion'		=>utf8_encode($r["DESCRIPCION"]),
				'grupo_articulos'	=>utf8_encode($r["GRUPO_ARTICULOS"]),
				'existe'			=>false,
				'codigo_url'		=>$codigo_url
			);
		}//

		//RECORRER EL DIRECTORIO 
		$conn_id =conectarFtp();
		if(!$conn_id){  echo 'Error al conectarse al servidor '; return;}
		
		$files = ftp_nlist($conn_id, "/web/imagenesMateriales");

		$nuevosArchivos = array_map('quitarExtension', $files);


		$codigo_dir =array();
		foreach($nuevosArchivos as $n){
			$codigo_dir[$n]=$n;
		}


	    for($i=0;$i<count($materiales);$i++){
			
			$existe =false;
			if(array_key_exists ($materiales[$i]["codigo_url"], $codigo_dir) ){
				//unset($nuevosArchivos[$i]);
				unset($codigo_dir[$materiales[$i]["codigo_url"]]);
				//eliminarItem($nuevosArchivos,$materiales[$i]["codigo_url"]);
				$existe =true;
			}
			$materiales[$i]['existe']	= $existe;
			//echo  $materiales[$i]['existe'];
		}
		
		echo json_encode($materiales);
	break;
		
	case 'eliminarImagen':
        // Obtenemos el código único o identificador del material
        $codigo_url = $_POST['codigo_url'];
		
        // Obtenemos la ruta de la imagen asociada
        $imagenPath = "../web/imagenesMateriales/{$codigo_url}.png";
		echo $codigo_url;
        // Verificamos si la imagen existe en el servidor
        if (file_exists($imagenPath)) {
            // Si existe, eliminamos la imagen
            unlink($imagenPath);
        } else {
            // Si no se encuentra la imagen, podemos retornar un mensaje
            echo json_encode(['success' => false, 'message' => 'Imagen no encontrada']);
            exit;
        }

        // Ahora eliminamos la relación de la imagen en la base de datos
        // Eliminamos solo el campo de la imagen, no todo el material
        $sql = "UPDATE T_MATERIALES SET imagen = NULL WHERE codigo_url = '{$codigo_url}'";
		echo $sql;
        $result = mssql_query($sql);

        if ($result) {
            // Si la eliminación en la base de datos fue exitosa
            echo json_encode(['success' => true, 'message' => 'Imagen eliminada y relación actualizada']);
        } else {
            // Si hubo un error en la eliminación de la relación en la base de datos
            echo json_encode(['success' => false, 'message' => 'Error al actualizar la base de datos']);
        }
        break;
}


?> 