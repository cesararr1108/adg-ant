<?php
session_start();
require_once('funciones.php');
conectar();

switch($_POST["op"]){
		
	
	case "getLaboratorios":
		
		$sql="SELECT  DISTINCT 
				T.CODIGO_SAP,
				T.NIT,
				LTRIM(T.NOMBRES) AS LAB
			  FROM T_TERCEROS T 
			  INNER JOIN T_MATERIALES M  ON M.CODIGO_SAP=T.CODIGO_SAP

			  ORDER BY
			  LTRIM(NOMBRES)
				";
		
		$exec=mssql_query($sql);
		
		$datos=array();
		
		
		while($r=mssql_fetch_array($exec)){
			
			$datos[]=array(
			
				'codigo_sap'=>$r["CODIGO_SAP"],
				'nit'		=>$r["NIT"],
				'lab'		=>$r["CODIGO_SAP"].' - '.utf8_encode($r["LAB"]),
			);
			
		}
		
		echo json_encode($datos);
		
	break;
		
	
	case "GetCategoriasDevolucion":
		
		$sql=" SELECT * FROM T_COMP_CAT_DEVOLUCION ORDER BY DEV_CATEGORIA ";
		
		$exec=mssql_query($sql);
		
		$datos=array();
		
		
		while($r=mssql_fetch_array($exec)){
			
			$datos[]=array(
			
				'id'			=>$r["ID"],
				'categoria'		=>$r["DEV_CATEGORIA"]
			);
			
		}
		
		echo json_encode($datos);
		
	break;
	case "getCausalesDevoluciones":
		
		$sql=" SELECT * FROM T_COMP_CAUSALES_DEV ORDER BY DEV_CAUSAL ";
		
		$exec=mssql_query($sql);
		
		$datos=array();
		
		
		while($r=mssql_fetch_array($exec)){
			
			$datos[]=array(
			
				'id'			=>$r["ID"],
				'causal'		=>utf8_encode($r["DEV_CAUSAL"])
			);
			
		}
		
		echo json_encode($datos);
		
	break;
	case "InsertarPoliticaDev":
		
		$descripcion	=utf8_decode($_POST["descripcion"]);
	    $codigo_sap		=$_POST["codigo_sap"];
		$id_categoria	=$_POST["id_categoria"];
		$id_causal		=$_POST["id_causal"];
		$long_causal	=count($_POST["id_causal"]);
		$observacion	=utf8_decode($_POST["observacion"]);
		
		$archivo		=$_POST["archivo"];
		$fecha			=str_replace("/","-",$_POST["fecha"]) ;
		$usuario		=$_SESSION["ses_Id"];
		$id=0;
		
		$respuesta=array();
		
	   $sp  = mssql_init('P_POLITICA_DEVOLUCIONES_I');
              mssql_bind($sp, '@DESCRIPCION', 	$descripcion , 	SQLVARCHAR, false, false);   
			  mssql_bind($sp, '@CODIGO_SAP',  	$codigo_sap,	SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ID_CATEGORIA',  $id_categoria,	SQLINT4, 	false, false);
			  mssql_bind($sp, '@ID_CAUSAL',  	$id_causal,		SQLINT4, 	false, false);
			  mssql_bind($sp, '@USUARIO',  		$usuario,		SQLINT4, 	false, false);
			  mssql_bind($sp, '@ARCHIVO',  		$archivo,		SQLVARCHAR, false, false);
			  mssql_bind($sp, '@FECHA',  		$fecha,			SQLVARCHAR, false, false);
			  mssql_bind($sp, '@OBSERVACION',  	$observacion,	SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
		
		$r   = mssql_execute($sp);
		
		
		if($id>0){
			
			//guarda las causales 
			/*
			for($i=0;$i<$long_causal;$i++){
				
				$id_c=$_POST["id_causal"][$i];//id de la causal
				
				$insert_c=mssql_query("INSERT INTO T_POLITICA_CAUSAL(ID_POLITICA,ID_CAUSAL) VALUES(".$id.",".$id_c." ); ");
				
			}*/
			
			$respuesta[]=array(
				'error'=>false,
				'mensaje'=>'Registro guardado',
			);
		
			
		}else{
			
			 $respuesta[]=array(
				'error'=>true,
				'mensaje'=>'Error al guardar el registro',
			);
		}
		echo json_encode($respuesta);
		
	break;
	case "ListarPoliticasDevoluciones":
		
		 $respuesta=array();
		
		 $sql="
			 SELECT 
				P.ID,
				T.NOMBRES AS DESCRIPCION,
				T.CODIGO_SAP,
				C.DEV_CATEGORIA	,
				D.DEV_CAUSAL,
				P.FECHA_ACTUALIZACION,
				P.ARCHIVO,
				U.LOGIN AS USUARIO,
				P.OBSERVACION
			 FROM 
			T_POLITICAS_DEVOLUCION P
			 INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=P.CODIGO_SAP
			 INNER JOIN T_COMP_CAT_DEVOLUCION C ON C.ID=P.ID_CATEGORIA
			 INNER JOIN T_COMP_CAUSALES_DEV  D ON D.ID = P.ID_CAUSAL
			 INNER JOIN T_USUARIOS U ON U.ID=P.USUARIO

			ORDER BY T.NOMBRES";
		
		 $ejecutador=mssql_query($sql);
		 if(!$ejecutador){
	         
			 
			 $respuesta[]=array(
			 	'error'		=>TRUE,
				 'mensaje'	=>'Se genero un error en la cosultar',
				 'data'		=>NULL
			 );
			 
			 echo json_encode($respuesta);
			 return;
			 
         }
		 $datos  = array();
		
		
		  while($row= mssql_fetch_array($ejecutador)){
			  
			  
			  
			 $datos[] = array(
				'id' =>$row["ID"],
				'descripcion'	=>utf8_encode($row["DESCRIPCION"]),
				'causal'		=>utf8_encode($row["CAUSAL"]),
				'usuario'		=>utf8_encode($row["USUARIO"]),
				'codigo_sap'	=>$row["CODIGO_SAP"],
				'categoria'		=>$row["DEV_CATEGORIA"],
				'fecha'			=>$row["FECHA_ACTUALIZACION"],
				'archivo'		=>$row["ARCHIVO"],
				 'observacion'	=>utf8_encode($row["OBSERVACION"]),
			 );
      }
		
		
	$respuesta[]=array(
				 'error'	=>FALSE,
				 'mensaje'	=>'Ok',
				 'data'		=>$datos
	);	

	echo json_encode($datos);
		
		
	break;
	case "EliminarPoliticaDev":
		 $id=$_POST["id"];
		 $sql="DELETE FROM T_POLITICAS_DEVOLUCION WHERE id = $id";
		 $ejecutador=mssql_query($sql);
		
		 $resp=array();
		
		 if($ejecutador){
			 
			// $delete_causales=mssql_query("delete from t_politica_causal where id_politica=".$id);
			 
			 $resp[]=array(
			 	'error'=>false
			 );
		 }else{
			   $resp[]=array(
			 	'error'=>true
			 );
		 }

       echo json_encode($resp);
		
		
	break;
	case "ModificarPoliticaDev":
	    
	  	 $id=$_POST["id"];
	
		$sql="SELECT 
				 ID,
				 DESCRIPCION,
				 CODIGO_SAP,
				 ID_CATEGORIA,
				 ID_CAUSAL,
				 ARCHIVO,
				 FECHA_ACTUALIZACION ,
				 OBSERVACION
				 FROM 
				 T_POLITICAS_DEVOLUCION P
				 
				 WHERE ID = $id";
	
		

		 $ejecutador=mssql_query($sql);

		 $datos  = array();
		 $ids_casual=array();
		
		
		  while($row= mssql_fetch_array($ejecutador)){
			  
			/*  $sql_casual =mssql_query(" select * from t_politica_causal   where id_politica=".$id);
			   
			  while($fila=mssql_fetch_array($sql_casual)){
				  $ids_casual[]=$fila["ID_CAUSAL"];
			  }*/
			  
			  
			 $datos[] = array(
				'id' 			=>$row["ID"],
				'descripcion'	=>utf8_encode($row["DESCRIPCION"]),
				'codigo_sap'	=>$row["CODIGO_SAP"],
				'id_categoria'	=>$row["ID_CATEGORIA"],
				'id_causal'		=>$row["ID_CAUSAL"],
				'archivo'		=>$row["ARCHIVO"],
				'fecha'			=>$row["FECHA_ACTUALIZACION"],
				'observacion'	=>utf8_encode($row["OBSERVACION"]),
			 );
		  }
   
	echo json_encode($datos);

		
		
	break;
		
		
		case "search":
		
		$buscar=$_POST["buscar"];
		$codigo_sap='';
		
		if(isset($_POST["codigo_sap"])){
			
			$codigo_sap=$_POST["codigo_sap"];
			
		}
			
		$sql="
			 SELECT 
				P.ID,
				T.NOMBRES AS DESCRIPCION,
				T.CODIGO_SAP,
				C.DEV_CATEGORIA	,
				D.DEV_CAUSAL,
				P.FECHA_ACTUALIZACION,
				P.ARCHIVO,
				U.LOGIN AS USUARIO,
				P.OBSERVACION
			 FROM 
			T_POLITICAS_DEVOLUCION P
			 INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=P.CODIGO_SAP
			 INNER JOIN T_COMP_CAT_DEVOLUCION C ON C.ID=P.ID_CATEGORIA
			 LEFT  JOIN T_COMP_CAUSALES_DEV  D ON D.ID = P.ID_CAUSAL
			 INNER JOIN T_USUARIOS U ON U.ID=P.USUARIO

			WHERE ";  
		if($codigo_sap!=''){
			$sql.=" P.CODIGO_SAP = '$codigo_sap' ";
		}else{
			$sql.=" T.NOMBRES LIKE '$buscar%' ";
		}
		
		
		$ejecutador=mssql_query($sql);
		
		 $datos  = array();
		
		
		  while($row= mssql_fetch_array($ejecutador)){
			  
			  
			  
			 $datos[] = array(
				'id' =>$row["ID"],
				'descripcion'	=>utf8_encode($row["DESCRIPCION"]),
				'dev_causal'	=>utf8_encode($row["DEV_CAUSAL"]),
				'usuario'		=>utf8_encode($row["USUARIO"]),
				'codigo_sap'	=>$row["CODIGO_SAP"],
				'categoria'		=>$row["DEV_CATEGORIA"],
				'fecha'			=>$row["FECHA_ACTUALIZACION"],
				'archivo'		=>$row["ARCHIVO"],
				'observacion'	=>utf8_encode($row["OBSERVACION"]),
			 );
      }
		
		

	echo json_encode($datos);
		
		
	break;
		
		
	case "edicion":
		$id				=$_POST["id"];
		$descripcion	=utf8_decode($_POST["descripcion"]);
		$observacion	=utf8_decode($_POST["observacion"]);
	    $codigo_sap		=$_POST["codigo_sap"];
		$id_categoria	=$_POST["id_categoria"];
		$id_causal		=$_POST["id_causal"];
		//$long_causal	=count($_POST["id_causal"]);
		$archivo		=$_POST["archivo"];
		$fecha			=$_POST["fecha"];	
		$resp=array();
		
		//eliminar las actuales 
		//$delete =mssql_query("DELETE FROM T_POLITICA_CAUSAL WHERE ID_POLITICA= ".$id);
		
		$sql="UPDATE T_POLITICAS_DEVOLUCION SET 
						DESCRIPCION 		='".$descripcion."', 
						OBSERVACION 		='".$observacion."', 
						CODIGO_SAP 			='".$codigo_sap."',
						ID_CATEGORIA 		='".$id_categoria."',
						ID_CAUSAL 			=".$id_causal.",
						ARCHIVO				='".$archivo."',
						FECHA_ACTUALIZACION ='".$fecha."' 
						WHERE ID = '".$id."'";
		$ejecutador=mssql_query($sql);
		
		
		 if($ejecutador){
			 
			/*
			for($i=0;$i<$long_causal;$i++){
				
				$id_c=$_POST["id_causal"][$i];//id de la causal
				
				$insert_c=mssql_query("INSERT INTO T_POLITICA_CAUSAL(ID_POLITICA,ID_CAUSAL) VALUES(".$id.",".$id_c." ); ");
				
			}*/
			 
			 $resp[]=array(
			 	'error'=>false
			 );
		 }else{
			   $resp[]=array(
			 	'error'=>true
			 );
		 }

       echo json_encode($resp);
				
		
	break;
	case "FTP":
	
					
			$ruta='/var/www/adg/models/sys/';
			$nombre_archivo = $_FILES['archivo']['name'];
			$tipo_archivo   = $_FILES['archivo']['type'];
			$tamano_archivo = $_FILES['archivo']['size'];
			$tmp_archivo    = $_FILES['archivo']['tmp_name'];
			
			$fichero_subido = $ruta . basename($_FILES['archivo']['name']);
		
			if (move_uploaded_file($_FILES['archivo']['tmp_name'], $fichero_subido)) {
				
				$soporte 				= $nombre_archivo;
				subirFtp($soporte,$soporte);					
				
				unlink('/var/www/adg/models/sys/'.$soporte);
			}
		
	break;
	case "FTP_D":
		 $archivo=$_POST["archivo"];
		
		if($archivo!=''){
			
			leerFTP($archivo,'../models/');
			
		}

	break;
	case "d_file":
		
		if(isset($_POST["file"])){
			
			unlink($_POST["file"]);
			
		}
		
	break;
		
		
}