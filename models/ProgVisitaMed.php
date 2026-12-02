<?php 
include('funciones.php');
session_start();
conectar();

	
	switch($_POST["op"]){
			
		case "h_i":
			echo date("h:i");
		break;
		case "I_PROG":
				
		 $id  = "0" ;
		 $respuesta=array();
			
		 $sp  = mssql_init('P_PROG_MEDICOS_I');
				mssql_bind($sp, '@ID_MEDICO',  	$_POST["id_medico"],    		SQLINT4,    false, false);	
				mssql_bind($sp, '@FECHA_PROG', 	$_POST["fecha_prog"],   		SQLVARCHAR, false, false);
				mssql_bind($sp, '@TIPO_VISITA',	$_POST["tipo_vista"],  			SQLVARCHAR, false, false);	
				mssql_bind($sp, '@MOTIVO_VISITA', $_POST["medico_motivo"], 		SQLVARCHAR, false, false);
				mssql_bind($sp, '@OBJETIVO_IMPACTO',   	strtoupper(utf8_decode($_POST["medico_objetivo"])),  SQLVARCHAR ,false, false);
				mssql_bind($sp, '@OBJETIVO_NEGOCIACION',strtoupper(utf8_decode($_POST["medico_objetivo2"])), SQLVARCHAR ,false, false);
				mssql_bind($sp, '@OBJETIVO_SEGUIMIENTO',strtoupper(utf8_decode($_POST["medico_objetivo3"])), SQLVARCHAR ,false, false);
				mssql_bind($sp, '@NOTA',       	strtoupper(utf8_decode($_POST["medico_nota"])), 	SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ID_USUARIO', 	$_SESSION["ses_Id"],      		SQLINT4,    false, false);	
				mssql_bind($sp, '@ID', 			$id,      						SQLINT4,    true, false);	
						   
			$resp=mssql_execute($sp);
			
			if($id>0){
				
				$respuesta[]=array(
					'error'		=>false,
					'mensaje'	=>'Ok',
					'id'		=>$id
				);
			}else{
				$respuesta[]=array(
					'error'		=>true,
					'mensaje'	=>'Ok',
					'id'		=>0
				);			
			}
			
		 echo json_encode($respuesta);
		 mssql_close();		
			
		break;
		case "U_PROG":
		
		 $respuesta=array();
			
		 $sp  = mssql_init('P_PROG_MEDICOS_U');
				mssql_bind($sp, '@ID',  		$_POST["id"],		    	SQLINT4,    false, false);	
				mssql_bind($sp, '@ID_MEDICO',  	$_POST["id_medico"],    	SQLINT4,    false, false);	
				mssql_bind($sp, '@FECHA_PROG', 	$_POST["fecha_prog"],   	SQLVARCHAR, false, false);
				mssql_bind($sp, '@TIPO_VISITA',	$_POST["tipo_vista"],  		SQLVARCHAR, false, false);	
				mssql_bind($sp, '@MOTIVO_VISITA',$_POST["medico_motivo"], 	SQLVARCHAR, false, false);
				mssql_bind($sp, '@OBJETIVO_IMPACTO',   	strtoupper(utf8_decode($_POST["medico_objetivo"])),  SQLVARCHAR ,false, false);
				mssql_bind($sp, '@OBJETIVO_NEGOCIACION',strtoupper(utf8_decode($_POST["medico_objetivo2"])), SQLVARCHAR ,false, false);
				mssql_bind($sp, '@OBJETIVO_SEGUIMIENTO',strtoupper(utf8_decode($_POST["medico_objetivo3"])), SQLVARCHAR ,false, false);	
				mssql_bind($sp, '@NOTA',       	strtoupper(utf8_decode($_POST["medico_nota"])),	SQLVARCHAR, false, false);				
						   
		$res=mssql_execute($sp);
			
			if($res){
				
				$respuesta[]=array(
					'error'		=>false,
					'mensaje'	=>'Ok',
					'id'		=>$_POST["id"]
				);
			}else{
				$respuesta[]=array(
					'error'		=>true,
					'mensaje'	=>'Ok',
					'id'		=>0
				);			
			}
		 echo json_encode($respuesta);
		 mssql_close();		
			
		break;
		
		case "S_PROG":
			
			$id_usuario=$_SESSION["ses_Id"];
			
			$id_select=$_POST["id"];//id del visitador seleccionado
				
			$sql="SELECT
					M.ID,
					M.FECHA_PROG,
					T.ID AS ID_MEDICO,
					T.NIT,
					T.NOMBRES,
					T.CONSULTORIO,
					M.TIPO_VISITA,
					M.MOTIVO_VISITA,
					M.ESTADO,
					M.FECHA_CREACION,
					M.NOTA,
					M.OBJETIVO_IMPACTO,
					M.OBJETIVO_NEGOCIACION,
					M.OBJETIVO_SEGUIMIENTO,
					T.DIRECCION,
					T.LATITUD,
					T.LONGITUD,
					E.DESCRIPCION AS ESPECIALIDAD,
					ISNULL(M.SW_LOGRO_IMP,'') AS SW_LOGRO_IMP,
					ISNULL(M.SW_LOGRO_NEG,'') AS SW_LOGRO_NEG,
					ISNULL(M.SW_LOGRO_SEG,'') AS SW_LOGRO_SEG,
					ISNULL(M.LOGRO_NEGOCIACION,'') 	AS LOGRO_NEGOCIACION,
					ISNULL(M.LOGRO_IMPACTO,'') 		AS LOGRO_IMPACTO,
					ISNULL(M.LOGRO_SEGUIMIENTO,'') 	AS LOGRO_SEGUIMIENTO,
					M.GESTION_NOTA,
					M.FECHA_GESTION,
					ISNULL(M.OBS_IMPACTO_JEFE,'') 		AS	OBS_IMPACTO_JEFE,
					ISNULL(M.OBS_NEGOCIACION_JEFE,'') 	AS	OBS_NEGOCIACION_JEFE,
					ISNULL(M.OBS_SEGUIMIENTO_JEFE,'') 	AS	OBS_SEGUIMIENTO_JEFE,
					U.NOMBRES+' '+U.APELLIDOS 			AS  VISITADOR
					FROM T_PRO_MEDICOS M
					INNER JOIN T_USUARIOS 						U ON U.ID=M.ID_USUARIO
					INNER JOIN T_TERCEROS_MEDICOS 				T ON T.ID=M.ID_MEDICO
					INNER JOIN T_TERCEROS_MEDICOS_ESPECIALIDAD 	E ON E.ID=T.ID_ESPECIALIDAD
					
					WHERE M.ESTADO IN('P','G') ";
			
			
			if($_SESSION["ses_RolesId"]!=1){
				
				$sql.=" AND M.ID_USUARIO=".$id_usuario;
				
			}else{
				
				if($id_select>0){
					$sql.=" AND M.ID_USUARIO=".$id_select;
				}
				
			}
			
			if($_POST["mod"]==1){
				$sql.=" and YEAR(M.FECHA_PROG)=YEAR(GETDATE()) AND MONTH(M.FECHA_PROG)=MONTH(GETDATE()) AND DAY(M.FECHA_PROG)=DAY(GETDATE())  ";
			}
			
			if(isset($_POST["fecha_ini"]) && $_POST["fecha_final"]){
				
				$_POST["fecha_ini"]=str_replace("/","-",$_POST["fecha_ini"]);
				$_POST["fecha_final"]=str_replace("/","-",$_POST["fecha_final"]);
				$sql.=" AND M.FECHA_PROG >=CAST('".$_POST["fecha_ini"]."' AS DATE) AND  M.FECHA_PROG<=CAST('".$_POST["fecha_final"]."' AS DATE)";
				
			}
			
			$sql.="  ORDER BY  M.FECHA_PROG ";
		//echo  $sql;
			$res=mssql_query($sql);
			
			$datos=array();
			
			
			while($r=mssql_fetch_array($res)){
				
				$datos[]=array(
					
					'id'					=>$r["ID"],
					'fecha_prog'			=>$r["FECHA_PROG"],
					'fecha_hora'			=>$r["FECHA_CREACION"],
					'nit'					=>$r["NIT"],
					'nombres'				=>strtoupper(utf8_encode($r["NOMBRES"])),
					'consultorio'			=>strtoupper(utf8_encode($r["CONSULTORIO"])),
					'tipo_visita'			=>$r["TIPO_VISITA"],
					'motivo_visita'			=>$r["MOTIVO_VISITA"],
					'direccion'				=>strtoupper(utf8_encode($r["DIRECCION"])),
					'especialidad'			=>strtoupper(utf8_encode($r["ESPECIALIDAD"])),
					'objetivo_impacto'		=>strtoupper(utf8_encode($r["OBJETIVO_IMPACTO"])),
					'objetivo_negociacion'	=>strtoupper(utf8_encode($r["OBJETIVO_NEGOCIACION"])),
					'objetivo_seguimiento'	=>strtoupper(utf8_encode($r["OBJETIVO_SEGUIMIENTO"])),
					'nota'					=>strtoupper(utf8_encode($r["NOTA"])),
					'latitud'				=>$r["LATITUD"],
					'longitud'				=>$r["LONGITUD"],
					'id_medico'				=>$r["ID_MEDICO"],
					'estado'				=>trim($r["ESTADO"]),
					'sw_logro_imp'			=>trim($r["SW_LOGRO_IMP"]),
					'sw_logro_neg'			=>trim($r["SW_LOGRO_NEG"]),
					'sw_logro_seg'			=>trim($r["SW_LOGRO_SEG"]),
					'logro_negociacion'		=>strtoupper(utf8_encode($r["LOGRO_NEGOCIACION"])),
					'logro_impacto'			=>strtoupper(utf8_encode($r["LOGRO_IMPACTO"])),
					'logro_seguimiento'		=>strtoupper(utf8_encode($r["LOGRO_SEGUIMIENTO"])),
					'gestion_nota'			=>utf8_encode($r["GESTION_NOTA"]),
					'fecha_gestion'			=>$r["FECHA_GESTION"],
					'obs_impacto_jefe'		=>strtoupper(utf8_encode($r["OBS_IMPACTO_JEFE"])),
					'obs_negociacion_jefe'	=>strtoupper(utf8_encode($r["OBS_NEGOCIACION_JEFE"])),
					'obs_seguimiento_jefe'	=>strtoupper(utf8_encode($r["OBS_SEGUIMIENTO_JEFE"])),
					'visitador'				=>strtoupper(utf8_encode($r["VISITADOR"]))
				);
				
			}//while
			
			echo  json_encode($datos);
			
		break;
			
		case "SIG_ID":
				
			$sql=mssql_query(" SELECT MAX(ID)+1 AS ID FROM T_TERCEROS_MEDICOS");
			
			while($r=mssql_fetch_array($sql)){
				echo $r["ID"];
			}
			
		break;
		case "UP_IDE":
			
				$nit=$_POST["nit"];
				$id =$_POST["id"];
			
				$sql=mssql_query(" update T_TERCEROS_MEDICOS SET NIT='".$nit."'  WHERE ID=".$id);
				
				if($sql){
					echo  1;
				}else{
					echo 0;
				}
			
		break;	
		case "I_GEST":
		
			 $respuesta=array();
			 $id=0;	
			 //print_r($_POST);
			
			 $sp  = mssql_init('P_GESTION_PROG_MED_I');
					mssql_bind($sp, '@ID_PROG',  	$_POST["id_prog"],		    						SQLINT4, 	false, false);	
					mssql_bind($sp, '@SW_IMP',  	$_POST["sw_logro_imp"],    							SQLVARCHAR, 	false, false);	
					mssql_bind($sp, '@SW_NEG', 		$_POST["sw_logro_neg"],   							SQLVARCHAR, 	false, false);
					mssql_bind($sp, '@SW_SEG',		$_POST["sw_logro_seg"],  							SQLVARCHAR, 	false, false);	
					mssql_bind($sp, '@LOGRO_IMPACTO',$_POST["logro_objetivo"], 							SQLVARCHAR, false, false);
				    mssql_bind($sp, '@LOGRO_NEG',	strtoupper(utf8_decode($_POST["logro_objetivo2"])), SQLVARCHAR, false, false);
					mssql_bind($sp, '@LOGRO_SEG',	strtoupper(utf8_decode($_POST["logro_objetivo3"])), SQLVARCHAR, false, false);
					mssql_bind($sp, '@GESTION_NOTA',strtoupper(utf8_decode($_POST["gestion_nota"])),  	SQLVARCHAR ,false, false);		mssql_bind($sp, '@GESTION_ESTADO',strtoupper(utf8_decode($_POST["estado"])),  		SQLVARCHAR ,false, false);

			$res=mssql_execute($sp);
			
			if($res){
				$respuesta[]=array(
						'error'		=>false,
						'mensaje'	=>'Transaccion exitosa!',
						'id'		=>$id
				);
			}else{
				$respuesta[]=array(
						'error'		=>true,
						'mensaje'	=>'Error al actualizar los datos!',
						'id'		=>0
				);				
			}
			
			echo json_encode($respuesta);
			
		break;
		case "D_PROG":
				
			$id=$_POST["id"];
			
			$sql=mssql_query("SELECT ISNULL(SW_REVISION_GERENCIAL,0) AS SW_REVISION_GERENCIAL FROM T_PRO_MEDICOS WHERE ID=".$id);
			
			while($r=mssql_fetch_array($sql)){
				
				$estado=trim($r["SW_REVISION_GERENCIAL"]);
				
			}//while 
				  
				  
		    if($estado==1){
				
				$respuesta[]=array(
					'error'=>true,
					'mensaje'=>'Esta programación ya fue revisada por gerencia y no se puede eliminar'
				);
			
			}else{
				
				$delete =mssql_query(" DELETE  FROM T_PRO_MEDICOS WHERE ID=".$id);
				
				if($delete){
					$respuesta[]=array(
						'error'=>false,
						'mensaje'=>'Se elimino correctamente el registro!'
					);				
					
				}else{
					  $respuesta[]=array(
						'error'=>true,
						'mensaje'=>'No se puedo eliminar el registro!'
					);	
				}
				
			}//
				  
			echo json_encode($respuesta);
			
				
		break;
		case "U_REV":
				
			$sw		=$_POST["sw"];
			$texto	=$_POST["texto"];
			$id		=$_POST["id"];
			$respuesta=array();
			
			switch($sw){
					
				case 1:
					$update=" UPDATE T_PRO_MEDICOS SET OBS_IMPACTO_JEFE		='".$texto."' WHERE ID=".$id;
				break;
				case 2:
					$update=" UPDATE T_PRO_MEDICOS SET OBS_NEGOCIACION_JEFE	='".$texto."' WHERE ID=".$id;
				break;
				case 3:
					$update=" UPDATE T_PRO_MEDICOS SET OBS_SEGUIMIENTO_JEFE	='".$texto."' WHERE ID=".$id;
				break;
			}
			
			$exe=mssql_query($update);
			
			if($exe){
				
				
				$respuesta[]=array(
					'error'=>false,
					'mensaje'=>'Se actualizo correctamente'
				);
				
			}else{
				$respuesta[]=array(
					'error'=>true,
					'mensaje'=>'Error al actualizar'
				);
			}
			echo json_encode($respuesta);
			
		break;
		
	}


?>
