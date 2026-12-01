<?php

session_start();
require_once '../lib/PHPExcel/Classes/PHPExcel.php';
include('../models/funciones.php');
conectar();


	if (!isset($_POST["op"])){
		echo 'No se envio la variable post op';
		return ;
	}
	switch ($_POST["op"]){
	case "cargar_grupos_sap":		
		$sql   = "SELECT MATKL,WGBEZ, WGBEZ60 FROM T023T WHERE MANDT='400' AND SPRAS='S'";
		$datos = generarArrayHana($sql);
		echo json_encode($datos);
	break;
	case "cargar_excel":
		
	if(is_array($_FILES['archivoexcel'])&& count($_FILES['archivoexcel'])>0){
	//llamamos a nuestra libreria excel


		$tmpfname = $_FILES['archivoexcel']['tmp_name'];
		//Crear el excel para luego llamarlo
		$leerexcel = PHPExcel_IOFactory::createReaderForFile($tmpfname);

		//cargar el excel
		$excelobj = $leerexcel->load($tmpfname);

		//cargar en que hoja trabajaremos
		$hoja = $excelobj->getSheet(0);
		$filas = $hoja->getHighestRow();
		
		
	   //contamos las filas que nos trae la $hoja
		//le podemos hacer un echo a $filas y nos arroja la cantidad de filas que tiene el excel
		
	echo "<table id='tabla_detalle' class='table' style='width:100%;table-layout:fixed'>
			<thead>
			<tr bgcolor='lightblue'>
				<td>GRUPO DE ARTICULOS</td>
				<td>DESCRIPCION 1</td>
				<td>DESCRIPCION 2</td>
			</tr>
			</thead>
			<tbody >";

			//el for se ejecuta hasta que sea menor o igual a las filas
			for($row = 1;$row<=$filas;$row++){
			$GRUPO_ARTICULOS 	= $hoja->getCell('A'.$row)->getValue();
			$DESCRIPCION1 		= $hoja->getCell('B'.$row)->getValue();
			$DESCRIPCION2 		= $hoja->getCell('C'.$row)->getValue();
			//print_r ($DESCRIPCION2);
			
				
			$query 		= "SELECT * FROM T_GRUPOS_ARTICULOS WHERE GRUPO_ARTICULO = '".$GRUPO_ARTICULOS."' ";//ESTO ME VA A TRAER UN RESULTADO
			
			$resultado 	= mssql_query($query);
			
			$respuesta	= mssql_fetch_array($resultado);
			
			
			//if($respuesta['contador']=='0'){
				
				
				if($GRUPO_ARTICULOS == ''){
					
					//si el campo de grupo de articulo viene vacio 
					//entonces que no me concatene nada
				}else{
					echo "<tr>";
					echo "<td>".$GRUPO_ARTICULOS."</td>";
					echo "<td>".$DESCRIPCION1."</td>";
					echo "<td>".$DESCRIPCION2."</td>";
					echo "</tr>";
				}
		}
			echo "</tbody>";
		echo "</table>";
		}
			

	break;
			
		
		case "btn_registrar":
			
			//borramos todos los datos de la tabla
			$truncate=mssql_query("truncate table t_grupos_articulos;");
			$errores=array();
			$respuesta=array();
			$datos = json_decode($_POST["datos"],true);
			
		   if(isset($datos)){
			   if(count($datos )>0){
				   
				   							//este key son las filas
				   foreach($datos as $key){
					   
					   $des1 =utf8_decode($key['descripcion1']);
					   $des2 =utf8_decode($key['descripcion2']);
					   $grupo =utf8_decode($key['grupo']);
					   
					   $sql = "insert into t_grupos_articulos(grupo_articulo,descripcion1,descripcion2) values('$grupo','$des1','$des2')";
					   $insert=mssql_query($sql);
					   
					   if(!$insert){
						  
						   array_push($errores,$grupo);
						   return;
						   
					   }
					   
				   }//termina el foreach
				   
				   
					   
					$respuesta=array(
					   	'n_errores'=>count($errores),
						 'codigos'=>$errores,
						'cantidad_registros' =>count($datos )
					);

			   }//if(count($_POST["datos"])>0){
			   
			   
		   }
			
		   echo json_encode($respuesta);	
			
		break;
		
}

?>