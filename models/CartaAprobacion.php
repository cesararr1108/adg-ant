<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
		
	case "nombreProveedor":
		
		$nit=trim($_POST["nit"]);
		
		$nombre='';
		
		if($nit!=''){
	
			$sql=mssql_query(" select top 1  nombres from t_terceros where nit='$nit' ");
			
			while($r=mssql_fetch_array($sql)){
				$nombre=utf8_encode($r["nombres"]);
			}
			
		}
		
		$resp =array('nombre'=>$nombre);
		echo  json_encode($resp);
	break;
	case "busquedaTer":
		
		$nit=trim($_POST["term"]);
		
		$datos=array();
		
		if($nit!=''){
			
			$sql='
			select 
			top 10 
			nit,isnull(nombres,razon_comercial) as nombres 
			from t_terceros t
			where '.palabras_terceros(utf8_decode($_POST["term"]),'t');
				
			$sql=mssql_query($sql);
			
			while($r=mssql_fetch_array($sql)){
				$datos[]=array(
					'value'=>$r["nit"].'-'.utf8_encode($r["nombres"]),
					'nit'=>$r["nit"],
					'nombre'=>utf8_encode($r["nombres"])
				);
			}
			
		}
		
		echo  json_encode($datos);
		
	break;
	
	case "buscarMaterial":
		
		$codigo=$_POST["codigo"];
		
		$sql="
				select top 1
				m.codigo_material,
				m.descripcion as material,
				t.nombres as proveedor
				from t_materiales m
				left join t_terceros t on t.codigo_sap=m.codigo_sap
				
				where m.codigo_material='$codigo'";

		$exe=mssql_query($sql);
		
		$materiales=array();
		
		while($r=mssql_fetch_array($exe)){
			
			$materiales[]=array(
				'codigo_material'=>$r["codigo_material"],
				'material'		 =>utf8_encode($r["material"]),
				'proveedor'		 =>utf8_encode($r["proveedor"]),
				
			);
		}
		
		echo json_encode($materiales);
	break;
		
	case "insertar_enc":
		
		$id=0;
		$usuario_id  =$_POST["usuario_id"];
		$codigo_sap  =$_POST["codigo_sap"];
		$observacion =trim($_POST["observacion"]);
		$anexo		 =trim($_POST["anexo"]);
		$oficina	 =$_POST["oficina"];
		$org         =$_POST["org"];
		$resp=array();
		
		$sp  = 
			mssql_init('P_SOLICITUDES_INGRESOS_I');
			mssql_bind($sp, '@CODIGO_SAP',  		 $codigo_sap,   SQLVARCHAR, false, false);  
			mssql_bind($sp, '@USUARIO_ID',     		 $usuario_id ,  SQLINT4, false, false); 		  
			mssql_bind($sp, '@OFICINA_VENTAS',  	 $oficina,      SQLVARCHAR, false, false);	
		    mssql_bind($sp, '@ORGANIZACION_VENTAS',  $org,          SQLVARCHAR, false, false);	
			mssql_bind($sp, '@OBSERVACION', 		 $observacion,  SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ADJUNTO',  			 $anexo,        SQLVARCHAR, false, false);	
            mssql_bind($sp, '@ID',     				 $id,    SQLINT4, true, false);					   
		$r   = mssql_execute($sp);
		
		if($id>0){
			
			$resp[]=array(
				'id'=>$id,
				'msj'=>'Se inserto correctamente'
			);
			
		}else{
			 $resp[]=array(
				'id'=>0,
				'msj'=>'Error al insertar'
			);
		}
		
		echo json_encode($resp);
		
	break;
case "insert_det":
		
$detalle    =$_POST["detalle"];
$id			=0;
$respuesta  =array();

if(count($detalle)>0){
			
	foreach($detalle as $d){
				
	  $sp  = 
			mssql_init('P_SOLICITUDES_INGRESOS_DET_I');
			mssql_bind($sp, '@CODIGO_MATERIAL',  	 $d["codigo_material"], SQLVARCHAR, false, false);  
			mssql_bind($sp, '@CANTIDAD',     		 $d["cantidad"] ,  SQLINT4, false, false); 		  
			mssql_bind($sp, '@LOTE',  	 			 $d["lote"],      SQLVARCHAR, false, false);	
			mssql_bind($sp, '@FECHA_VENCIMIENTO',    $d["fecha_vencimiento"],SQLVARCHAR, false, false);
			mssql_bind($sp, '@ID_ENC', 		 		 $_POST["id"],  SQLINT4, false, false);		
			mssql_bind($sp, '@ID',     				 $id,    SQLINT4, true, false);					   
	  $r   = mssql_execute($sp);
		
	  if($id>0){
		 $respuesta[]=array(
		 	'id'		=>$id,
			'materiales'=>$d,
			'error'		=>false
		 );  
	  }else{
		 $respuesta[]=array(
		 	'id'		=>0,
			'materiales'=>$d,
			'error'		=>true
		 );		  
	  }		
	}
 }
		
 echo  json_encode($respuesta);
		
break;
	case "buscar":
		//print_r($_POST);
		$filtro=$_POST["filtro"];
		$estado =$_POST["estado"];
		$material ='';
		if(!empty($_POST["material"])){
			$material =$_POST["material"];
		}
		
		//$fecha_inicial =explode("/",$_POST["fecha_inicial"]);
		//$fecha_final   =explode("/",$_POST["fecha_final"]);
		//$fecha_inicial=$fecha_inicial[1].'-'.$fecha_inicial[0].'-'.$fecha_inicial[2];
		//$fecha_final=$fecha_final[1].'-'.$fecha_final[0].'-'.$fecha_final[2];
	
		$sql="
			   SELECT 
			    s.USUARIO_ID,
			    S.ID,
				S.FECHA_CREACION,
				U.NOMBRES+'  '+U.APELLIDOS  AS USUARIO,
				T.NOMBRES AS PROVEEDOR,
				CASE 
				    WHEN S.OFICINA_VENTAS ='1100' THEN 'MONTERIA'
					WHEN S.OFICINA_VENTAS ='1100' THEN 'MONTERIA'
					WHEN S.OFICINA_VENTAS ='1200' THEN 'CARTAGENA'
					WHEN S.OFICINA_VENTAS ='2100' THEN 'MEDELLIN'
					WHEN S.OFICINA_VENTAS ='2200' THEN 'BOGOTA'
					WHEN S.OFICINA_VENTAS ='2300' THEN 'CALI'
					WHEN S.OFICINA_VENTAS ='2400' THEN 'BARRANQUILLA'
				END AS OFICINA,
				CASE WHEN S.ORGANIZACION_VENTAS ='1000' THEN 'CM' ELSE 'ROMA' END AS ORGANIZACION_VENTAS,
				ISNULL(A.NOMBRES,'')+'-'+ISNULL(A.APELLIDOS,'')  AS USUARIO_APRUEBA,
				S.FECHA_APRUEBA,
				S.ADJUNTO,
				S.ESTADO,
				isnull(S.SW_ADJUNTO,0)  AS SW_ADJUNTO,
				ISNULL(S.MOTIVO_RECHAZO,'') AS MOTIVO_RECHAZO
				FROM T_COMP_SOLICITUDES_INGRESOS S
				INNER JOIN T_USUARIOS U ON U.ID=S.USUARIO_ID
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=S.CODIGO_SAP
				LEFT  JOIN T_USUARIOS A ON A.ID=S.USUARIO_APRUEBA
				WHERE ISNULL(S.ESTADO,'P')='".$estado."'  ";
		$sql.=" AND CAST(S.FECHA_CREACION AS DATE)  BETWEEN CAST('".$_POST["fecha_inicial"]."' AS DATE)  AND  CAST('".$_POST["fecha_final"]."' AS DATE) ";
		if($filtro!=''){
			$sql.=" AND U.NOMBRES+U.APELLIDOS LIKE '%$filtro%' OR T.NIT+T.CODIGO_SAP+T.NOMBRES LIKE '%$filtro%'";
		}
		
		/*if($_SESSION["ses_RolesId"]!=1  && $_SESSION["ses_RolesId"]!=5){
			$sql.=" AND S.USUARIO_ID=".$_SESSION["ses_Id"];
		}
		*/
		if($material!=''){
			$sql.="
					AND S.ID IN(
					             SELECT 
								 D.ID_ENC
								 FROM T_COMP_SOLICITUDES_INGRESOS_DET D 
								 INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL =D.CODIGO_MATERIAL
								 WHERE M.DESCRIPCION LIKE('%".$material."%') or M.CODIGO_MATERIAL ='".$material."'
								 
								)
			";
			
		}
		//echo  $sql;
		//return;
		$exe=mssql_query($sql);
		
		$datos=array();
		
		$permiso_upload=true;
		
		while($r=mssql_fetch_array($exe)){
			
		   if($_SESSION["ses_RolesId"]!=1 && $_SESSION["ses_RolesId"]!=5){
				if($_SESSION["ses_Id"]!=$r["USUARIO_ID"]){
					$permiso_upload=false;
				}			   
		   }	

			
			$datos[]=array(
				'id'=>$r["ID"],
				'fecha'=>$r["FECHA_CREACION"],
				'usuario'=>utf8_encode($r["USUARIO"]),
				'proveedor'=>utf8_encode($r["PROVEEDOR"]),
				'oficina'=>$r["OFICINA"],
				'organizacion'=>$r["ORGANIZACION_VENTAS"],
				'usuario_aprueba'=>utf8_encode($r["USUARIO_APRUEBA"]),
				'fecha_aprueba'=>$r["FECHA_APRUEBA"],
				'adjunto'=>$r["ADJUNTO"],
				'estado'=>$r["ESTADO"],
				'sw_adjunto'=>$r["SW_ADJUNTO"],
				'permiso_upload'=>$permiso_upload,
				'motivo_rechazo'=>utf8_encode($r["MOTIVO_RECHAZO"])
			);
			
		}
		
		echo  json_encode($datos);
		
	break;
	case "buscarDetalle":
		$id=$_POST["id"];
		
		$sql="SELECT
			   D.CODIGO_MATERIAL,
			   M.DESCRIPCION,
			   D.CANTIDAD,
			   D.LOTE,
			   D.FECHA_VENCIMIENTO,
			   D.ID_ENC
		      FROM T_COMP_SOLICITUDES_INGRESOS_DET D
			  INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL =D.CODIGO_MATERIAL
			  WHERE D.ID_ENC =$id
			";
		$exe=mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			
			$datos[]=array(
				'codigo_material'=>$r["CODIGO_MATERIAL"],
				'material'=>utf8_encode($r["DESCRIPCION"]),
				'cantidad'=>$r["CANTIDAD"],
				'lote'=>$r["LOTE"],
				'fecha_vencimiento'=>$r["FECHA_VENCIMIENTO"]
			);
		}
		
		echo json_encode($datos);
		
	break;
		
	case "UPLOAD":
		$ruta='/var/www/documentos/0310/';
		$nombre_archivo = $_FILES['archivo']['name'];
		$tipo_archivo   = $_FILES['archivo']['type'];
		$tamano_archivo = $_FILES['archivo']['size'];
		$tmp_archivo    = $_FILES['archivo']['tmp_name'];
			
		$fichero_subido = $ruta . basename($_FILES['archivo']['name']);
		$resp=array();
		
		if (move_uploaded_file($_FILES['archivo']['tmp_name'], $fichero_subido)) {
			$sql=mssql_query("update T_COMP_SOLICITUDES_INGRESOS SET sw_adjunto=1 WHERE ID=".$_POST["id"]);
			$resp[]=array('ok'=>true,'url'=>'https://www.pwmultiroma.com/documentos/0310/'.$nombre_archivo);
		}else{
			$resp[]=array('ok'=>false,'url'=>'');
		}	
		
		echo  json_encode($resp);
		
	break;
	case "delete_sol":

		$id=$_POST["id"];
		$resp=array();
		
		if($id>0){
			$DEL1=mssql_query("delete from T_COMP_SOLICITUDES_INGRESOS where ID =".$id);
			$DEL2=mssql_query("delete from T_COMP_SOLICITUDES_INGRESOS_DET where ID_ENC =".$id);
			
			if($DEL1){
				//unlink("")
				if($_POST["sw_adjunto"]==1){
					unlink("../../documentos/0310/".$_POST["adjunto"]);
				}
				 $resp[]=array(
					'ok'=>true
				);
			}else{
				 $resp[]=array(
					'ok'=>false
				);
			}
		}
		
		echo  json_encode($resp);
	break;
	case "rechazo":
		$id			=$_POST["id"];
		$motivo		=$_POST["motivo"];
		
		$sql="update T_COMP_SOLICITUDES_INGRESOS set MOTIVO_RECHAZO='".$motivo."',ESTADO='R' ,FECHA_RECHAZA=GETDATE(),USUARIO_RECHAZA=".$_SESSION["ses_Id"]." WHERE ID= ".$id;
		$exe=mssql_query($sql);
		
		if($exe){
			$resp=array('ok'=>true);
		}else{
			$resp=array('ok'=>false);
		}
		
		echo json_encode($resp);
		
	break;
	case "aprobacion":
		$id			=$_POST["id"];
		
		$sql="update T_COMP_SOLICITUDES_INGRESOS set ESTADO='A' ,FECHA_APRUEBA=GETDATE(),USUARIO_APRUEBA=".$_SESSION["ses_Id"]." WHERE ID= ".$id;
		//echo $sql;
		$exe=mssql_query($sql);
		
		if($exe){
			$resp=array('ok'=>true);
		}else{
			$resp=array('ok'=>false);
		}
		
		echo json_encode($resp);
		
	break;

		
}
?>