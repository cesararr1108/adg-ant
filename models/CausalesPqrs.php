<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case "get_causales_id":
		
	 $id=$_POST["id"];
		
	 $sql="SELECT DISTINCT
				
				C.*,
				P.PROCESO AS DES_PROCESO
				
			  FROM 
			  T_CAUSALES_PQRS_REAL C 
			  LEFT JOIN T_PQRS_DEPARTAMENTOS P ON P.COD=C.PROCESO
			  WHERE C.ID=$id ";
		$exe=mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			
			$datos[]=array(
				'id'			=>$r["ID"],
				'causal'		=>utf8_encode($r["CAUSAL"]),
				'proceso'		=>$r["PROCESO"],
				'des_proceso'	=>utf8_encode($r["DES_PROCESO"])
			);
			
		}//while 
		
		
		echo json_encode($datos);
		
	break;
	case "get_causales":
		
		$sql="SELECT DISTINCT
				
				C.*,
				P.PROCESO AS DES_PROCESO
				
			  FROM 
			  T_CAUSALES_PQRS_REAL C 
			  LEFT JOIN T_PQRS_DEPARTAMENTOS P ON P.COD=C.PROCESO
			  WHERE C.ID>0
			  ORDER BY PROCESO";
		$exe=mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			
			$datos[]=array(
				'id'			=>$r["ID"],
				'causal'		=>utf8_encode($r["CAUSAL"]),
				'proceso'		=>$r["PROCESO"],
				'des_proceso'	=>utf8_encode($r["DES_PROCESO"])
			);
			
		}//while 
		
		
		echo json_encode($datos);
		
	break;
	case "delete_causal":
		
		$id=$_POST["id"];
		
		$sql="delete from T_CAUSALES_PQRS_REAL where id=".$id;
		$delete =mssql_query($sql);
		
		if($delete){
			
			$resp=array('ok'=>true);
			
		}else{
			$resp=array('ok'=>true);
		}
		
		echo  json_encode($resp);
		
	break;
	case "insert_causal":
		
		$causal	=utf8_decode($_POST["causal"]);
		$proceso=$_POST["proceso"];
		
		if($causal!=''){
			
			$sql="insert into T_CAUSALES_PQRS_REAL(causal,proceso) values('".$causal."','".$proceso."' )";

			$insert=mssql_query($sql);
			
			if($insert){
				echo json_encode(array('ok'=>true));
			}else{
				echo json_encode(array('ok'=>false));
			}
		}
		
	break;
	case "edit_causal":
		
		$causal	=utf8_decode($_POST["causal"]);
		$proceso=$_POST["proceso"];
		$id		=$_POST["id"];
		
		$sql="update T_CAUSALES_PQRS_REAL set causal='".utf8_decode($causal)."',proceso='".$proceso."' where id=$id";
		$update=mssql_qeury($sql);
		
		if($update){
			echo json_encode(array('ok'=>true));
		}else{
			echo json_encode(array('ok'=>false));
		}
	   
	break;
		
}