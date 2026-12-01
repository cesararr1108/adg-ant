<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	
	case "I":
		//insertar 
		$tipo        =utf8_decode( strtoupper($_POST["tipo"]) );
		$estado      =$_POST["estado"];
		$obligatoria =$_POST["obligatoria"];
		$dias_gracia =$_POST["dias_gracia"];
		$n_min 		 =$_POST["n_min"];
		$color 		 =$_POST["color"];

		$insert =mssql_query("insert into T_HUM_TIPO_REUNIONES(TIPO,ESTADO,OBLIGATORIA,DIAS_GRACIA,N_MIN,COLOR) VALUES ('".$tipo."',".$estado.",'".$obligatoria."',$dias_gracia,$n_min,'$color') ");
		$lastId=0;
		if(!$insert){
		  	echo  json_encode(array(
				'ok'=>false,
				'mensaje'=>'Error al insertar el registro',
				'id'=>0
			));
			return ;
		}
		
		$lastIdQuery = GenerarArray("SELECT @@IDENTITY AS last_id;",'');
			
	    $lastId = $lastIdQuery[0]['last_id'];
		
		if($lastId>0){
			echo  json_encode(array(
				'ok'=>true,
				'mensaje'=>'se inserto correctamente el registro',
				'id'=>$lastId
			));
		}else{
			echo  json_encode(array(
				'ok'=>false,
				'mensaje'=>'No se puedo obtener el id , por favor actualice y verifique si guardo ',
				'id'=>$lastId
			));		
		}
		
	break;
	case "S":
		
		$datos=GenerarArray("SELECT 
			id,
			tipo,
			obligatoria,
			dias_gracia,
			n_min,
			fecha_creacion,color,estado
		FROM T_HUM_TIPO_REUNIONES WHERE ESTADO=1 ORDER BY TIPO",'');
		echo json_encode($datos);
	break;
	case "D":
		
		$id= $_POST["id"];
		
		$sqlValid =GenerarArray("SELECT TOP 1 * FROM T_HUM_REUNIONES WHERE  ID_TIPO=".$id,'');
		
		if(count($sqlValid)>0){
			echo  json_encode(array(
				'ok'=>false,
				'mensaje'=>'No se puede puede eliminar el registro ya que existen facturas liberadas con este motivo!.'
			));
			return ;
		}
		return ;
		$sql=mssql_query(" delete from T_HUM_TIPO_REUNIONES where id=".$id);
		
		if($sql){
			echo json_encode(array(
				'ok'=>true,
				'mensaje'=>'se elimino correctamente!'
			));
		}else{
			echo json_encode(array(
				'ok'=>false,
				'mensaje'=>'Error al eliminar el registro!'
			));		
		}
		
	break;
	case "U":

		$id			 =$_POST["id"];
		$tipo        =utf8_decode( strtoupper($_POST["tipo"]) );
		$estado      =$_POST["estado"];
		$obligatoria =$_POST["obligatoria"];
		$dias_gracia =$_POST["dias_gracia"];
		$n_min 		 =$_POST["n_min"];
		$color 		 =$_POST["color"];
		
		if($id>0){
			$update =mssql_query("UPDATE T_HUM_TIPO_REUNIONES SET 
			tipo='".$tipo."',
			estado='".$estado."',
			obligatoria ='$obligatoria',
			dias_gracia=$dias_gracia,
			n_min=$n_min,
			color='$color'
			WHERE ID=".$id);
			
			if($update){
				echo  json_encode(array(
					'ok'=>true,
					'mensaje'=>'se actualizo correctamente el registro!'
				));
			}else{
				echo  json_encode(array(
					'ok'=>true,
					'mensaje'=>'error al actualizar el registro!'
				));	
			}
		}
		
	break;
		
}