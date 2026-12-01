<?php
require('funciones.php');
conectar();

switch($_POST["op"]){
	
	case "InsertarRegistroCondicion":
		
		$respuesta=array();
		
		
		$condicion	=$_POST["condicion"];
		$dias		=$_POST["dias"];
		$dias_gracia=$_POST["dias_gracia"];
		$dto		=$_POST["dto"];
		$existe		=0;
    	
		
		$buscar=mssql_query(" SELECT CONDICION FROM T_CONDICIONES_PAGO WHERE CONDICION='".$condicion."'");
		
		while($e=mssql_fetch_array($buscar)){
			
			$existe=1;
			
		}
		
		
		if($existe>0){

			
			$sql="UPDATE T_CONDICIONES_PAGO SET
												DESCUENTO	=".$dto.",
												DIAS		=".$dias.",
												DIAS_GRACIA =".$dias_gracia."
											WHERE  CONDICION	='".$condicion."' ";	
			
		}else{
				$sql="INSERT INTO T_CONDICIONES_PAGO( CONDICION,DESCUENTO,DIAS,DIAS_GRACIAS)
			 								VALUES('".$condicion."',".$dto.",".$dias.",".$dias_gracia.") ";	
		}

		$ejecutar_query=mssql_query($sql);
		
		
		if($ejecutar_query){
			
			$respuesta[]=array(
				'error'		=>false,
				'id'		=>$id_insert,
				'mensaje'	=>'Registro guardo correctamente!'
			);
			
		}else{
			
			$respuesta[]=array(
				'error'		=>true,
				'id'		=>0,
				'mensaje'	=>'Registro guardo correctamente!'
			);		
			
		}
		
		echo json_encode($respuesta);
		
		
	break;
	case "listarCondiciones":
			
			$condicion	=trim(strtoupper($_POST["condicion"]));
			$datos		=array();

		
			$sql="SELECT 
					 condicion,
					 dias,
					 descuento,
					 dias_gracia 
				  FROM T_CONDICIONES_PAGO ";
			
			if($condicion!=''){
				
				$sql.="  WHERE condicion='".$condicion."' ";
			}
			
		$sql.=" ORDER BY  condicion ";
		

		 $exe=mssql_query($sql);


			while($r=mssql_fetch_array($exe)){
			
				$datos[]=array(
					'condicion'	=>utf8_encode($r["condicion"]),
					'dias'		=>$r["dias"],
					'dto'		=>$r["descuento"],
					'dias_gracia'=>$r["dias_gracia"]
				);
				
			}
		
		echo json_encode($datos);
	break;
		
}

?>