<?php
session_start();
require_once '../lib/PHPExcel/Classes/PHPExcel.php';
require_once "../../passport__/resources/fpdf/fpdf.php";
include('funciones.php');
conectar();


	if (!isset($_POST["op"])){
		echo 'No se envio la variable post op';
		return ;
	}

	switch ($_POST["op"]){
			

	case "boletas_clientes":
		
			
				
			$truncate=mssql_query("TRUNCATE TABLE  T_GENERAR_BOLETAS");
			
			$errores=array();
			$respuesta=array();
			
		
			if(isset($_POST["datos"])){
			   
			   $_POST["datos"]=json_decode($_POST["datos"],true);
				
			   if(count($_POST["datos"])>0){
				   
								//este key son las filas
				   foreach($_POST["datos"] as $key){
					   
					   $codi_sap 		=$key['codigo_sap'];
					   $clien 			=$key['cliente'];
					   $num_bole 		=$key['numero_boletas'];
					   $text 			=$key['texto'];
					   
						$insert=mssql_query("INSERT INTO T_GENERAR_BOLETAS (CODIGO_SAP,CLIENTE,NUMERO_BOLETAS,TEXTO) VALUES ('$codi_sap','$clien','$num_bole','$text')");
					   

					  // $insert=mssql_query("INSERT INTO T_GENERAR_BOLETAS (codigo_sap,cliente,numero_boletas,texto) 
					   //VALUES ('$codi_sap','$clien','$num_bole','$text') ");
					   

					   if(!$insert){
						  
						   array_push($errores,$codi_sap);
						   //return; 
					   }
					   
				   }//termina el foreach
				   
				   print_r($insert);
				   return;

					$respuesta=array(
					   	'n_errores'=>count($errores),
						 'codigos'=>$errores
					);

			   }//if(count($_POST["datos"])>0){

		   }
		   echo json_encode($respuesta);	
	
		break;

		case "boletas_transfer":
	
			$truncate=mssql_query("TRUNCATE TABLE T_GENERAR_BOLETAS_TRANSFER");
			
			$errores=array();
			$respuesta=array();
			
			
			if(isset($_POST["datos"])){
				
				 $_POST["datos"]=json_decode($_POST["datos"],true);
			   
			   
			   if(count($_POST["datos"])>0){
				   
				   							//este key son las filas
				   foreach($_POST["datos"] as $key){
					   
					  if(trim($key['codigo_sap']) != '' && 
						 	trim($key['laboratorio']) != '' && 
							trim($key['transferencista']) != '' &&
						 	trim($key['numero_boletas']) != ''
						){
							   $codi_sap 			=$key['codigo_sap'];
							   $laborat 			=$key['laboratorio'];
							   $transfer 			=$key['transferencista'];
							   $num_boletas 		=$key['numero_boletas'];
					   
				
					  
					   $insert=mssql_query("INSERT INTO T_GENERAR_BOLETAS_TRANSFER (CODIGO_SAP,LABORATORIO,TRANSFERENCISTA,NUMERO_BOLETAS) 
					   VALUES ('$codi_sap','$laborat','$transfer',$num_boletas)");
					  
						
						  
					if(!$insert){
						  echo "INSERT INTO T_GENERAR_BOLETAS_TRANSFER (CODIGO_SAP,LABORATORIO,TRANSFERENCISTA,NUMERO_BOLETAS) 
					   VALUES ('$codi_sap','$laborat','$transfer',$num_boletas)";
						return;
						   array_push($errores,$codi_sap);
						   return;
						   
					   }
					   
					}
			
					
				   }//termina el foreach
				   
				   //print_r($insert);
				   //return;
				   
				   
					   
					$respuesta=array(
					   	'n_errores'=>count($errores),
						 'codigos'=>$errores
					);

			   }//if(count($_POST["datos"])>0){
			   
			   
		   }
			
		   echo json_encode($respuesta);	
			
			
			
		break;
		
	
}	






	/*
	echo "<table id='tabla_detalle' class='table' style='width:100%;table-layout:fixed'>
	<br>
	<br>
		<thead>
			require_once '../../lib/PHPExcel/Classes/PHPExcel.php';
	<tr bgcolor='lightblue'>
			<td>GRUPO DE ARTICULOS</td>
			<td>DESCRIPCION 1</td>
			<td>DESCRIPCION 2</td>
		</tr>
		</thead><tbody id='tbody_tabla_detalle'>";

		//el for se ejecuta hasta que sea menor o igual a las filas
		for($row = 1;$row<=$filas;$row++){
			$GRUPO_ARTICULOS = $hoja->getCell('A'.$row)->getValue();
			$DESCRIPCION1 = $hoja->getCell('B'.$row)->getValue();
			$DESCRIPCION2 = $hoja->getCell('C'.$row)->getValue();
			$query = "SELECT count(*)as contador FROM t_grupos_articulos WHERE GRUPO_ARTICULO = '".$GRUPO_ARTICULOS."'";//ESTO ME VA A TRAER UN RESULTADO
			$resultado = $mssql_query($query);
			$respuesta= $resultado->fetch_assoc();
			if($respuesta['contador']=='0'){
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
			
			
		}
		echo "</tbody>";
		echo "</table>";
	

}
*/

?>