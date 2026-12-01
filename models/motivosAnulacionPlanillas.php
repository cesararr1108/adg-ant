<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	
	case "I":
		//insertar 
		$motivo = utf8_decode( strtoupper($_POST["motivo"]) );
		$estado =$_POST["estado"];
		$insert =mssql_query("insert into T_LOG_MOTIVOS_ANULACION_PLANILLA(MOTIVO,ESTADO) values ('".$motivo."',".$estado.") ");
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
		
		$datos=GenerarArray("SELECT id,upper(motivo) as motivo, estado ,fecha_creacion FROM T_LOG_MOTIVOS_ANULACION_PLANILLA WHERE ESTADO=1 ORDER BY MOTIVO",'');
		echo json_encode($datos);
	break;
	case "D":
		
		$id= $_POST["id"];
		
		$sqlValid =GenerarArray("SELECT TOP 1 * FROM T_LIBERACION_FACTURA_DESPACHO WHERE  ID_CONCEPTO=".$id,'');
		
		if(count($sqlValid)>0){
			echo  json_encode(array(
				'ok'=>false,
				'mensaje'=>'No se puede puede eliminar el registro ya que existen facturas liberadas con este motivo!.'
			));
			return ;
		}
		return ;
		$sql=mssql_query(" delete from T_LOG_MOTIVOS_ANULACION_PLANILLA where id=".$id);
		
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
		
		$motivo =utf8_decode( strtoupper($_POST["motivo"]) );
		$id=$_POST["id"];
		$estado =$_POST["estado"];
		
		if($id>0){
			$update =mssql_query("UPDATE T_LOG_MOTIVOS_ANULACION_PLANILLA SET motivo='".$motivo."',estado='".$estado."' WHERE ID=".$id);
			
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