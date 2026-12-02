<?php
include('funciones.php');
session_start();
conectarCTD();
switch($_POST['op']){
 case 'consulta_documentos':{	   
	   $sql = "select 
				  case substring(e.bodega, 0, 2)
				   when 1 then '1000'
				   else '2000' 
				  end as org,
				  e.tipo,
				  e.numero,
				  e.nombres,
				  lower(e.email) as email,
				  cast(e.fecha as date) as fecha,
				  e.cufe,
				  e.factelectronica,
				  e.respuestadian,
                  e.z_envio_mail
				from dian.EncabezadoFactura e
				where 
				  year(e.fecha)             = ".$_POST['anio']." and
				  month(e.fecha)            = ".$_POST['mes']." and
				  day(e.fecha)              = ".$_POST['dia']." and
				  substring(e.bodega, 0, 2) = '".$_POST['org']."' ";
				 if($_POST['status'] !='T'){
				   $sql.=" and e.factelectronica = ".$_POST['status']; 
				 }
				  //echo $sql;
	  echo json_encode(GenerarArray($sql,''));
      mssql_close();	
 }break;
 case "I"://insertar en t_fe_respuestas_dian
		
		   $tipo  		=trim($_POST["tipo"]);
		   $numero		=trim($_POST["numero"]);
		   $codigo		=$_POST["codigo"];
		   $mensaje		=$_POST["mensaje"];
		   $cufe		=trim($_POST["cufe"]);
		   $consecutivo	=$_POST["consecutivo"];
		    
		   $id=0;
		
			 $sp = mssql_init('P_FE_RESPUESTAS_DIAN_I');
				   mssql_bind($sp, '@TIPO'    		,$tipo,         SQLVARCHAR, false, false);
				   mssql_bind($sp, '@NUMERO'  		,$numero,       SQLVARCHAR, false, false);
				   mssql_bind($sp, '@CODIGO'   		,$codigo,	 	SQLINT4, 	false, false);
				   mssql_bind($sp, '@MENSAJE'   	,utf8_decode($mensaje),    	SQLVARCHAR, false, false);
				   mssql_bind($sp, '@CONSECUTIVO'   ,$consecutivo,  SQLVARCHAR ,false, false);
				   mssql_bind($sp, '@CUFE'			,$cufe,    		SQLVARCHAR ,false, false);
				   mssql_bind($sp, '@ID'           ,$id,            SQLINT4   , true , false);
		
			$r   = mssql_execute($sp);
				   if($id>0){
					  echo $id; 
				   }else{
					   echo 0;
				   }
	    mssql_close();	
 break;	
		
case "V_DOC":
				$doc=$_POST["doc"];
				$ref=$_POST["ref"];
		        
			    $sql="	SELECT 
				          NUMERO 
						FROM T_FE_RESPUESTAS_DIAN 
						WHERE 
						  NUMERO = '".$doc."' AND 
						  CODIGO = 200 AND 
						  SUBSTRING(CONSECUTIVO,3,11) = '".$ref."'";
		        $query=GenerarArray($sql,'');
				echo json_encode($query);
break;
case 'status_documentos':{
   $sql ="SELECT 
			  R.NUMERO,
			  R.CODIGO,
			  R.MENSAJE,
			  R.FECHA,
			  R.TIPO,
			  R.CUFE
			FROM T_FE_RESPUESTAS_DIAN R 
			WHERE 
			  R.NUMERO = '".$_POST['doc']."'";
   $q = GenerarArray($sql,'');
   echo json_encode($q);
}break;
 /*
 case 'consulta_ws':{
   require_once('WS_Envio.php');
   $user       = 'e8f4354a-b8c3-44e8-9cea-8ee5502011fc';
   $pass       = hash('sha256','Bula123456');
   $IdSoftware = $user ;
   $NitEmisor  = '823000097';
   $Factura    = trim($_POST['ref']);
   $Documento  = trim($_POST['doc']);
   $Tipo       = trim($_POST['tipo']); 
   $Sociedad   = trim($_POST['soc']); 
   //----------------------------------
   $NumDoc = '' ;
   $FechaCreacion = '';
   $CUFE = '';
   if($Tipo == 1){ //Factura
	   $TipoConsulta = 1;
	   $sql = "SELECT
				W.DOC_ELECTRONICO,
				W.CUFE_CODIGO,
				W.FECHA_DOC
			   FROM T_DIAN_RESPUESTA_WS W WHERE 
			   W.REFERENCIA = '".$Factura."'";
	   $result = sqlsrv_query($conn, $sql);
	   $datos  = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
	   //-------------------------------------------------------------
	   $NumDoc        = $datos['DOC_ELECTRONICO'];
	   $FechaCreacion = $datos['FECHA_DOC'];
	   $CUFE          = $datos['CUFE_CODIGO'];
	   //-------------------------------------------------------------
	   $WsConsulta =  WSDIAN_ESTADO($pass,$user,$TipoConsulta,$NitEmisor,$NumDoc,$FechaCreacion,$IdSoftware,$CUFE);
       $d1  = explode("|", $WsConsulta); 
	   $upd = "UPDATE T_DIAN_RESPUESTA_WS SET CODIGO_RESPUESTA = '".$d1[0]."', DESCRIPCION_RESPUESTA = '".$d1[1]."' WHERE REFERENCIA = '".$Factura."'";
	   if(sqlsrv_query($conn, $upd)){
	      echo $WsConsulta;
	   }
	   sqlsrv_close($conn); 	
   }elseif($Tipo == 2){//Devoluciones
	   $TipoConsulta = 3;
	   $sql = "SELECT
				W.DOC_ELECTRONICO,
				W.CUFE_CODIGO,
				W.FECHA_DOC
			   FROM T_DIAN_RESPUESTA_WS W WHERE 
			   W.REFERENCIA = '".$Factura."'";
	   $result = sqlsrv_query($conn, $sql);
	   $datos  = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
	   //-------------------------------------------------------------
	   $NumDoc        = $datos['DOC_ELECTRONICO'];
	   $FechaCreacion = $datos['FECHA_DOC'];
	   $CUFE          = $datos['CUFE_CODIGO'];
	   //-------------------------------------------------------------
	   $WsConsulta =  WSDIAN_ESTADO($pass,$user,$TipoConsulta,$NitEmisor,$NumDoc,$FechaCreacion,$IdSoftware,'');
       $d1  = explode("|", $WsConsulta); 
	   $upd = "UPDATE T_DIAN_RESPUESTA_WS SET CODIGO_RESPUESTA = '".$d1[0]."', DESCRIPCION_RESPUESTA = '".$d1[1]."' WHERE REFERENCIA = '".$Factura."'";
	   if(sqlsrv_query($conn, $upd)){
	      echo $WsConsulta;
	   }
	   sqlsrv_close($conn); 	
   }else{//Notas credito
	   $TipoConsulta = 3;
	   $sql = "SELECT
				W.DOC_ELECTRONICO,
				W.CUFE_CODIGO,
				W.FECHA_DOC
			   FROM T_DIAN_RESPUESTA_WS W WHERE 
			   W.DOCUMENTO = '".$Documento."'";
	   $result = sqlsrv_query($conn, $sql);
	   $datos  = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
	   //-------------------------------------------------------------
	   $NumDoc        = $datos['DOC_ELECTRONICO'];
	   $FechaCreacion = $datos['FECHA_DOC'];
	   $CUFE          = $datos['CUFE_CODIGO'];
	   //-------------------------------------------------------------
	   $WsConsulta =  WSDIAN_ESTADO($pass,$user,$TipoConsulta,$NitEmisor,$NumDoc,$FechaCreacion,$IdSoftware,'');
       $d1  = explode("|", $WsConsulta); 
	   $upd = "UPDATE T_DIAN_RESPUESTA_WS SET CODIGO_RESPUESTA = '".$d1[0]."', DESCRIPCION_RESPUESTA = '".$d1[1]."' WHERE DOCUMENTO = '".$Documento."'";
	   if(sqlsrv_query($conn, $upd)){
	      echo $WsConsulta;
	   }
	   sqlsrv_close($conn); 	
   }
	   
	      
   
  
 }break;*/
}
?>