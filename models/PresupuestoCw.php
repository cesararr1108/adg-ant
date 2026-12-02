<?php 
include('funciones.php');
session_start();
conectar();

switch($_POST["op"]){
	
	case "oficinas":
		
		$datos=array();
		
		$sql=mssql_query("select oficina_ventas,descripcion from t_oficinas_ventas order by oficina_ventas");
		
		while($r=mssql_fetch_array($sql)){
			
			$datos[]=array(
				'oficina_ventas'=>$r["oficina_ventas"],
				'descripcion'	=>$r["descripcion"]
			);
			
		}
		
		echo json_encode($datos);
		
	break;
	case "presupuesto":
		
	   $ano =$_POST["ano"];
	   $oficina=$_POST["oficina"];
		
	   $sql="SELECT 
	   			C.TIPO,
				O.OFICINA_VENTAS,
				O.DESCRIPCION,
				ISNULL(C.ENERO,0) 		AS ENERO,
				ISNULL(C.FEBRERO,0) 	AS FEBRERO,
				ISNULL(C.MARZO,0) 		AS MARZO,
				ISNULL(C.ABRIL,0) 		AS ABRIL,
				ISNULL(C.MAYO,0) 		AS MAYO,
				ISNULL(C.JUNIO,0) 		AS JUNIO,
				ISNULL(C.JULIO,0) 		AS JULIO,
				ISNULL(C.AGOSTO,0) 		AS AGOSTO,
				ISNULL(C.SEPTIEMBRE,0) 	AS SEPTIEMBRE,
				ISNULL(C.OCTUBRE,0) 	AS OCTUBRE,
				ISNULL(C.NOVIEMBRE,0) 	AS NOVIEMBRE,
				ISNULL(C.DICIEMBRE,0) 	AS DICIEMBRE
			 FROM T_OFICINAS_VENTAS O 
			 LEFT JOIN T_PRESUPUESTO_CW C ON C.OFICINA_VENTAS=O.OFICINA_VENTAS AND ANIO=".$ano;
		$sql.=" order by C.TIPO,O.DESCRIPCION";

		 $exe =mssql_query($sql);
		
		 $datos=array();
		
		 while($r=mssql_fetch_array($exe)){
			 $datos[]=array(
				 'tipo'			=>utf8_encode($r["TIPO"]),
			 	 'oficina_ventas'=>utf8_encode($r["DESCRIPCION"]),
				 'enero'		=>($r["ENERO"]),
				 'febrero'		=>($r["FEBRERO"]),
				 'marzo'		=>($r["MARZO"]),
				 'abril'		=>($r["ABRIL"]),
				 'mayo'			=>($r["MAYO"]),
				 'junio'		=>($r["JUNIO"]),
				 'julio'		=>($r["JULIO"]),
				 'agosto'		=>($r["AGOSTO"]),
				 'septiembre'	=>($r["SEPTIEMBRE"]),
				 'octubre'		=>($r["OCTUBRE"]),
				 'noviembre'	=>($r["NOVIEMBRE"]),
				 'diciembre'	=>($r["DICIEMBRE"]),
				 'oficina'		=>$r["OFICINA_VENTAS"]
			 );
		 }//WHILE 
		
		echo json_encode($datos);
		
	break;
	case "save":
		
		$data=json_decode($_POST["data"],true);
		$anio=$_POST["anio"];
		
		if($anio>0){

				$sql="select 
						* 
					  from t_presupuesto_cw 
					  where anio=".$anio." 
						and oficina_ventas='".$data["oficina"]."' 
						and tipo='".$data["tipo"]."'";

				$exe= mssql_query($sql);
				
				$c=mssql_num_rows($exe);
				
			    if($c>0){
				
						$update=mssql_query("
											UPDATE C
											SET 
											ENERO=".$data["enero"].",
											FEBRERO=".$data["febrero"].",
											MARZO=".$data["marzo"].",
											ABRIL=".$data["abril"].",
											MAYO=".$data["mayo"].",
											JUNIO=".$data["junio"].",
											JULIO=".$data["julio"].",
											AGOSTO=".$data["agosto"].",
											SEPTIEMBRE=".$data["septiembre"].",
											OCTUBRE=".$data["octubre"].",
											NOVIEMBRE=".$data["noviembre"].",
											DICIEMBRE=".$data["diciembre"]."
											FROM T_PRESUPUESTO_CW c
											WHERE OFICINA_VENTAS='".$data["oficina"]."'
													AND TIPO='".$data["tipo"]."'
													AND ANIO=".$anio." ");
					if($update){
						echo json_encode(array('ok'=>true,'data'=>$data));
					}else{
						echo json_encode(array('ok'=>false,'data'=>$data));
					}
				}else{
					
					$insert=mssql_query(" INSERT INTO T_PRESUPUESTO_CW(
											ENERO,
											FEBRERO,
											MARZO,
											ABRIL,
											MAYO,
											JUNIO,
											JULIO,
											AGOSTO,
											SEPTIEMBRE,
											OCTUBRE,
											NOVIEMBRE,
											DICIEMBRE,
											OFICINA_VENTAS,
											ANIO,
											TIPO
							) VALUES(
									".$data["enero"].",
									".$data["febrero"].",
									".$data["marzo"].",
									".$data["abril"].",
									".$data["mayo"].",
									".$data["junio"].",
									".$data["julio"].",
									".$data["agosto"].",
									".$data["septiembre"].",
									".$data["octubre"].",
									".$data["noviembre"].",
									".$data["diciembre"].",
									".$data["oficina"].",
									".$anio.",
									'".$data["tipo"]."'
							) ");
					
					if($insert){
						echo json_encode(array('ok'=>true,'data'=>$data));
					}else{
						echo json_encode(array('ok'=>false,'data'=>$data));
					}
				}
			
		}
	//echo  json_encode($data);
		
	break;
}
?>