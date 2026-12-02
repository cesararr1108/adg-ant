<?php
 include("funciones.php");
conectar();
 
 switch($_POST["op"]){
   
   case "I":
			 $tipo		=$_POST["Tipo"];
			 $Ofi		=$_POST["Ofi"];
			 $Area		=$_POST["Area"];
			 $dias		=$_POST["dias"];
			 $des		=$_POST["des"];
			 $modelo	=$_POST["modelo"];
			 $estado	=$_POST["estado"];
			//
			 $sql=" INSERT INTO T_SYS_IN_PRODUCTOS( AREA,
													DESCRIPCION,
													DIAS,
													ESTADO,
													MODELO,
													OFICINA,
													TIPO
													)
													VALUES(
													  ".$Area."  ,
													  '".$des."' ,
													  ".$dias."  ,
													  ".$estado.",
													  ".$modelo.",
													  '".$Ofi."' ,
													  '".$tipo."'
													)
													";
				   $result = mssql_query($sql);
				   
				   if($result){
					   echo 1;
				   }else{
					   echo 0;   
				   }            
   break;
   case "S"://
              $sql="SELECT
						*
						FROM T_SYS_IN_PRODUCTOS ";
		      $result = mssql_query($sql);
			  
			   $datos=array();
			   
			   while($row = mssql_fetch_assoc($q)){
				   
					$datos[]=array(
									'id'		  =>$row["ID"],
									'descripcion' =>$row["DESCRIPCION"],
									'tipo'		  =>$row["TIPO"],
									'area'		  =>$row["AREA"],
									'dia'         =>$row["DIA"],
									'modelo'      =>$row["MODELO"],
									'estado'      =>$row["ESTADO"],
									'oficina'     =>$row["OFICINA"]
					); 
			   }//WHILE
			   echo json_encode($datos);
   break;
   case "D":
            
   break;
   case "E":
            
   break;
 
 }
 
 

?>