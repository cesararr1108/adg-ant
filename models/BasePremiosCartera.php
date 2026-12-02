<?php
session_start();
include('funciones.php');
conectar();

switch($_POST['op']){
		
	case "u_reg_base_premios_cartera":
		
		$base_premio_recaudo=$_POST["base_premio_recaudo"];
		$base_premio_visita	=$_POST["base_premio_visita"];
		$base_premio_mora	=$_POST["base_premio_mora"];
		$respuesta=array();

		
		$sql=" update  t_base_premios_cartera set
						base_premio_recaudo=".$base_premio_recaudo.",
						base_premio_visita=".$base_premio_visita.",
						base_premio_mora=".$base_premio_mora." ;
					 ";
		$exe=mssql_query($sql);
		
		if($exe){
			
			$respuesta[]=array(
				'error'=>false,
				'mensaje'=>''
			);
			
		}else{
			 $respuesta[]=array(
				'error'=>false,
				'mensaje'=>'No se puedo actualizar el registro '
			);
		}
		
		echo json_encode($respuesta);
		
	break;
	case "s_base_premios_cartera":
			
		$sql=mssql_query("select * from t_base_premios_cartera");
		
		$datos=array();
		
		while($r=mssql_fetch_assoc($sql)){
			
			$datos[]=array(
				'base_premio_recaudo'	=> $r['BASE_PREMIO_RECAUDO'],
				'base_premio_visita'	=> $r['BASE_PREMIO_VISITA'],
				'base_premio_mora'		=> $r['BASE_PREMIO_MORA']
			);
			
		}//
		
		echo json_encode($datos);
		
		
	break;
	case "deleteRegistroCartera61Dias":
		
		$oficina		=$_POST["oficina"];
		$ano			=$_POST["ano"];
		$mes			=$_POST["mes"];
		$tipo			=$_POST["tipo"];
		
		$respuesta		=array();
		
		
		$d=mssql_query(" DELETE FROM T_CARTERA_MORA_60DIAS WHERE OFICINA='".$oficina."' AND MES=".$mes." AND ANO=".$ano." AND ARCHIVO='".$tipo."'");
		
		if($d){
		 $respuesta[]=array(
				'error'=>false
			);
		}else{
		 $respuesta[]=array(
				'error'=>true
			);
		}
		
		echo json_encode($respuesta);
		
	break;
		
	case "InsertarRegistroCartera61dias":
		
		$oficina		=$_POST["oficina"];
		$numero_factura	=$_POST["numero"];
		$mora			=$_POST["valor"];
		$ano			=$_POST["ano"];
		$mes			=$_POST["mes"];
		$usuario		=$_SESSION["ses_Id"];
		
		$sw_tipo		=$_POST["sw_tipo"];
		 
		
		$sql= " INSERT INTO T_CARTERA_MORA_60DIAS(OFICINA,MES,ANO,USUARIO,NUMERO_FACTURA,MORA,ARCHIVO) 
				VALUES('".$oficina."',".$mes.",".$ano.",".$usuario.",".$numero_factura.",".$mora.",'".$sw_tipo."') ";
		
		$exe=mssql_query($sql);
		
		$respuesta=array();
		
		
		if($exe){
			
			$respuesta[]=array(
				'error'=>false
			);
			
		}else{
					
			$respuesta[]=array(
				'error'=>true
			);	
		}
		
		echo json_encode($respuesta);
	
	break;
	case "InsertarNotasAutorizadas":
		
		$numero		=$_POST["numero"];
		$clase		=$_POST["clase"];
		$sociedad	=$_POST["sociedad"];
		$codigo_sap	=$_POST["codigo_sap"];
		$valor		=$_POST["valor"];
		$ano		=$_POST["ano"];
		$mes		=$_POST["mes"];
		$presupuesto=0;
		$respuesta=array();
		 
		$insert="INSERT INTO T_NOTAS_DESCONTADAS_CARTERA(NUMERO_DOCUMENTO,CLASE_DOCUMENTO,SOCIEDAD,CODIGO_SAP,VALOR_NOTA,MES,ANO)";
		$insert.=" VALUES('".$numero."','".$clase."','".$sociedad."','".$codigo_sap."',".$valor.",".$mes.",".$ano.")";
		
		
		$exe=mssql_query($insert); 
		
		if($exe){
			
			$QUERY_=mssql_query(" 
										SELECT 
											ISNULL(SUM(VALOR_PRESUPUESTO),0) AS presupuesto
										FROM MULTIROMA.DBO.T_PRESUPUESTO_CARTERA 
										WHERE MES=".$mes." 
										AND ANIO=".$ano." 
										AND CODIGO_SAP_CLIENTE='".$codigo_sap."' 
										AND ORGANIZACION_VENTAS='".$sociedad."'
									");
			
			while($r=mssql_fetch_array($QUERY_)){
			  
				$presupuesto=$r["presupuesto"];
				$update=mssql_query(" UPDATE T_NOTAS_DESCONTADAS_CARTERA SET PRESUPUESTO_CARTERA=".$presupuesto." WHERE MES=".$mes." AND ANO=".$ano." AND CODIGO_SAP='".$codigo_sap."' AND SOCIEDAD='".$sociedad."'; ");
			  	
			}

			$respuesta[]=array(
				'error'			=>false,
				'mensaje'		=>'transaccion exitosa',
				'presupuesto'	=>$presupuesto
			);
			
			
		}else{
				$respuesta[]=array(

					'error'			=>true,
					'mensaje'		=>'Error al insertar el registro',
					'presupuesto'	=>$presupuesto
				);	
		}
		

		echo json_encode($respuesta);
		
		
	break;
	case "UpdatePresupuestoCartera":
		
		
		$mes	  =$_POST["mes"];
		$anio	  =$_POST["anio"];
		$socidad  =$_POST["sociedad"];
		$respuesta=array();
		
 		$sp  = 	mssql_init('P_UPDATE_PRESUPUESTO_CARTERA');
			   	mssql_bind($sp, '@ANIO'		,$anio, 	SQLINT4, 	false, false);  
				mssql_bind($sp, '@MES'		,$mes, 		SQLINT4, 	false, false); 
				mssql_bind($sp, '@SOCIEDAD'	,$socidad , SQLVARCHAR, false, false); 
		$r   =  mssql_execute($sp);
		
		if($r){
					
			$respuesta[]=array(
				'error'		=>false,
				'mensaje'	=>'Se actualizo correctamente los registros'
			);
		}else{
			
			$respuesta[]=array(
				'error'		=>false,
				'mensaje'	=>'Se actualizo correctamente los registros'
			);			
			
		}
		
		echo json_encode($respuesta);
		
	break;
	case "ObtenerPresupuestoActual":
		
		$mes	  	=$_POST["mes"];
		$anio	  	=$_POST["anio"];
		$socidad  	=$_POST["sociedad"];
		$datos=array();
		
		$sql="select 
				sum(valor_presupuesto ) AS valor_presupuesto
			  from t_presupuesto_cartera p 
			  inner join t_zonas_ventas z on z.zona_ventas=p.zona_ventas 
			  where p.mes=".$mes." 
			   and p.anio=".$anio."
			   and p.organizacion_ventas='".$socidad."'
			   and z.N_SEG_P='N' and z.N_CAL_P='N'
			  ";
		$exe=mssql_query($sql);
		
		$presupuesto=0;
		
		while($r=mssql_fetch_array($exe)){
			
			$presupuesto=$r["valor_presupuesto"];
			
			$datos[]=array(
				'presupuesto'=>$presupuesto
			);
		}
		
		echo json_encode($datos);
		
	break;
	
}
?>