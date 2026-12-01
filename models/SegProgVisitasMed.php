<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
		
	case "roles":
			
		$sql=mssql_query("select id,titulo from t_roles where id=66 ");
		$datos=array();
		
		while($r=mssql_fetch_array($sql)){
			
			$datos[]=array(
				'id'	=>$r["id"],
				'titulo'=>trim(utf8_encode($r["titulo"]))
			);
			
		}
				   
		echo json_encode($datos);
		
	break;
	case "C_V":
		$oficina=$_POST["oficina"];	
		$rol	=$_POST["rol"];
		
		/*BUSCA LOS  USUARIOS DE LOS VISITADORES MEDICOS*/
		
		$sql=" 
				SELECT 
				
				U.ID,
				U.NOMBRES,
				U.APELLIDOS
				FROM T_USUARIOS U 
				
		";
		
		if($rol!=1){
			 $sql.=" WHERE  U.ID=".$_SESSION["ses_Id"] ;
		}else{
			$sql.=" WHERE  U.ROLES_ID=66 ";
		}
		
		$sql=mssql_query($sql);
		
		while($r=mssql_fetch_array($sql)){
			
			$datos[]=array(
				'id'		=>$r["ID"],
				'nombres'	=>trim(utf8_encode($r["NOMBRES"])),
				'apellidos'	=>trim(utf8_encode($r["APELLIDOS"]))
			);
			
		}
				   
		echo json_encode($datos);
		
	break;
    case "S":
		
		$oficina	=$_POST["oficina"];
		$usuario	=$_POST["usuario"];
		$fecha_ini	=$_POST["fecha_ini"];
		$fecha_fin	=$_POST["fecha_fin"];
				   
		$sql="
		
		";
				   
	
	break;
				  
		
}

?>