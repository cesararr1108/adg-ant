<?php 
include('funciones.php');
session_start();
conectar();

$ANO='';
$MES='';

if(isset($_POST["ano"])){
	$ANO  = $_POST["ano"];	
}

if(isset($_POST["mes"])){
   $MES  = $_POST["mes"];	
}

switch($_POST['op']){
	//
	case "S_P":
		   $org=$_POST["org"];
		   if($MES==1){
			   $MES_ANT=12;
			   $ANO_ANT=$ANO-1;
		   }else{
			   $MES_ANT=$MES-1;
			   $ANO_ANT=$ANO;
		   }
		   
		   $sql="SELECT 
					zona_ventas,
					presupuesto_cartera,
					recaudo,
					recaudo_real,
					cumplimiento,
					mes,
					ano
				  FROM T_CARTERA_COMP_IND_CUMPLIMIENTOS
				  WHERE MES =$MES AND ANO=$ANO ";
		
		    $r=mssql_query($sql);	
		
			$datos		=array();
		    $datos2		=array();
		    $respuesta	=array();
		
		
		    while($reg=mssql_fetch_array($r)){
				
				$datos[]=array(
					'zona_ventas'		=>$reg["zona_ventas"],
					//'zona_descripcion'	=>utf8_encode($reg["zona_descripcion"]),
					'presupuesto_cartera'=>$reg["presupuesto_cartera"],
					'recaudo'			=>$reg["recaudo"],
					'recaudo_real'		=>$reg["recaudo_real"],
					'cumplimiento'		=>$reg["cumplimiento"]	
				);
				
			}//while 
		//MES ANTERIOR 
			  $sql2="SELECT 
					zona_ventas,
					presupuesto_cartera,
					recaudo,
					recaudo_real,
					cumplimiento,
					mes,
					ano
				  FROM T_CARTERA_COMP_IND_CUMPLIMIENTOS
				  WHERE MES =$MES_ANT AND ANO=$ANO_ANT ";
		
		    $r2=mssql_query($sql2);		
		
		    while($reg2=mssql_fetch_array($r2)){
				
				$datos2[]=array(
					'zona_ventas'		=>$reg2["zona_ventas"],
					//'zona_descripcion'	=>utf8_encode($reg["zona_descripcion"]),
					'presupuesto_cartera'=>$reg2["presupuesto_cartera"],
					'recaudo'			=>$reg2["recaudo"],
					'recaudo_real'		=>$reg2["recaudo_real"],
					'cumplimiento'		=>$reg2["cumplimiento"]	
				);
				
			}//while 
		
		$respuesta[]=array(
			'datos1'=>$datos,
			'datos2'=>$datos2
		);
		echo  json_encode($respuesta);
		
	break;
	case "C_X_E":
		//CARTERA POR EDADES
		$org	=$_POST["org"];
		$datos	=array();
		$mes =(int)date("m");
		$ano =(int)date("Y");
		/*
		$sp  = mssql_init('P_COMP_CARTERA_POR_EDADES');
			   mssql_bind($sp, '@ORG',$org, SQLVARCHAR ,false,false);
		$r   = mssql_execute($sp);*/
	/*	
   $sql="Select   
 	               /* cartera.MANDT AS MANDANDE, 
 	                cartera.BELNR AS NUMERO_DOCUMENTO, 
 	                cartera.BUZEI AS POSICION, 
 	                cartera.BUKRS AS SOCIEDAD,
 	                cartera.GJAHR AS ANIO_DOCUMENTO, 
 	                cartera.H_BUDAT AS FECHA_CONTABILIZACION,
 	                cartera.H_BLDAT AS FECHA_DOCUMENTO,
 	                cartera.H_BLART AS CLASE_DOCUMENTO,
					cartera.ZBD2T 	AS DIAS2,
					cartera.ZBD1T	AS DIA,
					cartera.VBELN	AS NUMERO_FACTURA,
					cartera.AUGBL	AS DOCUMENTO_COMPESACION,
					cartera.AUGDT	AS COMPENSACION,
					cartera.AUGCP	AS FECHA_COMPENSACION,
					cartera.ZFBDT   AS FECHA_BASE,
					cartera.WAERS   AS MONEDA,
					cartera.SGTXT   AS TEXTO,
					cartera.KUNNR   AS CODIGO_SAP,
					cartera.BKTXT   AS TEXTO_CABECERA_DOCUMENTO,
					cartera.SHKZG   AS INDICADORE_DEBE_HABER,
					cartera.DMBTR   AS IMPORTE_MONEDA_LOCAL,
					cartera.WRBTR   AS IMPORTE_MONEDA_DOC,
					cartera.VALOR_SIGNO AS , 
				   '."'K4'".' as VARIT,
				   -- datos del cliente comercial
					cliente.VKORG AS ORGANIZACION_VENTAS,
					cliente.VTWEG AS CANAL,
					cliente.SPART AS SECTOR,
					cliente.BZIRK AS ZONA_VENTAS,
					cliente.KDGRP AS GRUPO_CLIENTES,
					cliente.VKBUR AS OFICINA_VENTAS,
					cliente.KVGR1 AS GRUPO_CLIENTES1,
					cliente.KVGR2 AS GRUPO_CLIENTES2,
					cliente.PLTYP AS LISTA,
					cliente.ZTERM  AS CONDICION_PAGO, 
					-- datos de cuenta contable					
					cartera.hkont CUENTA_MAYOR, 
					'."'PUC'".' as KTOPL, 
					VENCI  AS VENCIMIENTO, 
					case when 
						DAYS_BETWEEN (VENCI,now()) < 0 
					 then
					 	0
					 else
						DAYS_BETWEEN (VENCI,now())
					end as DIAS_MORA,
					DAYS_BETWEEN (VENCI,now()) AS TEMP,
					cartera.WRBTR   AS IMPORTE_MONEDA_DOC
					
					--Datos de FActura 
					/*Factura.NETWR AS VALOR_NETO,
					Factura.MWSBK AS VALOR_IMPUESTO
				 from ".'"'."_SYS_BIC".'"'.".".'"'."BI-Reporting/AV_CARTERA".'"'." as cartera
				 left join ".'"'."_SYS_BIC".'".'.'"'."BI-Reporting/ATV_CUSTOMERSALES".'"'." as cliente on (cartera.KUNNR = cliente.KUNNR and 
				                                                                      cartera.BUKRS = cliente.BUKRS)
				 left join ".'"'."SAPABAP1".'"."'."VBRK".'"'." as Factura on ( cartera.VBELN = Factura.VBELN)
				 where 
				   H_BLART IN('RV','SI','DZ','AB','DG','ND','NC','DA','NO','SA') ";		
		*/
		
/*
		$sql="SELECT 
			   cartera.KUNNR AS CODIGO_SAP,
			   cliente.BZIRK AS ZONA_VENTAS,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>10 
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_1_10 ,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>0 AND DAYS_BETWEEN(VENCI,now())<=30 
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_1_30 ,
			  SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>30 AND DAYS_BETWEEN(VENCI,now())<=60 
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_31_60 ,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>60 AND DAYS_BETWEEN(VENCI,now())<=90 
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_61_90 ,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>90 AND DAYS_BETWEEN(VENCI,now())<=120 
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_91_120 ,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())<0
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_SIN_VENCER ,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>120
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS C_120 ,
		      SUM(cartera.DMBTR) AS CARTERA_TOTAL
			  FROM ".'"'."_SYS_BIC".'"'.".".'"'."BI-Reporting/AV_CARTERA".'"'." as cartera
			  LEFT JOIN ".'"'."_SYS_BIC".'".'.'"'."BI-Reporting/ATV_CUSTOMERSALES".'"'." as cliente on (    cartera.KUNNR   = cliente.KUNNR and 
			    cartera.BUKRS = cliente.BUKRS
			   )
			   LEFT JOIN  ".'"'."SAPABAP1".'"."'."VBRK".'"'." as Factura on ( cartera.VBELN = Factura.VBELN)
			   WHERE 
				   H_BLART IN('RV','SI','DZ','AB','DG','ND','NC','DA','NO','SA') 
				   AND cliente.VKORG='".$org."' AND cliente.BZIRK <>'' 
			   GROUP BY
			   cliente.BZIRK,
			   cartera.KUNNR ";
		
		$r=generarArrayHana($sql );
		*/
		// while($reg=mssql_fetch_array($r)){
		

		$r=GenerarArray("
			SELECT 
			ZONA_VENTAS,
			ROUND(C_1_10,0) 		AS C_1_10,
			ROUND(C_1_30,0)			AS C_1_30,
			ROUND(C_31_60,0)		AS C_31_60,
			ROUND(C_61_90,0)		AS C_61_90,
			ROUND(C_91_120,0)		AS C_91_120,
			ROUND(C_120,0)			AS C_120,
			ROUND(TOTAL,0)			AS TOTAL,
			ROUND(C_SIN_VENCER,0)   AS C_SIN_VENCER,
			PCJ_C_120,
			MES,
			ANO,
			$org
			FROM T_CARTERA_COMP_IND_EDADES
			WHERE MES =$mes AND ANO=$ano AND  ORG='$org'
		",'');
		
		foreach($r as $reg){	
			 $datos[]=array(
				 
			 	 'zona_ventas'	=>(string)$reg["ZONA_VENTAS"],
				 'c_1_30'		=>round($reg["C_1_30"],2),
				 'c_31_60'		=>round($reg["C_31_60"],2),
				 'c_61_90'		=>round($reg["C_61_90"],2),
				 'c_91_120'		=>round($reg["C_91_120"],2),
				 'c_1_10'		=>round($reg["C_1_10"],2),
				 'c_sin_vencer'	=>round($reg["C_SIN_VENCER"],2),
				 'total'		=>round($reg["TOTAL"],2),
				 //'pcj_c_120'	=>$reg["PCJ_C_120"],
				 'c_120'		=>round($reg["C_120"],2),
			 );
			 
		 }//while
		
		echo  json_encode($datos);
			
	break;
	case "C_X_V"://cartera vencidas
		$org	=$_POST["org"];
		$datos	=array();
		
		/*$sp  = mssql_init('P_COMP_CARTERA_VENCIMIENTOS');
			   mssql_bind($sp, '@ORG',$org, SQLVARCHAR ,false,false);
		$r   = mssql_execute($sp);*/
		$r="SELECT 
				ZONA_VENTAS,
				DEMORA,
				TOTAL,
				ANO,
				MES,
				ORG
			FROM T_CARTERA_COMP_IND_VENCIMIENTOS
			WHERE MES =$MES AND ANO=$ANO AND ORG='$org' ";
		
	    while($reg=mssql_fetch_array($r)){
		
			
			 $datos[]=array(
			 	 'zona_ventas'	=>$reg["ZONA_VENTAS"],
				 'demora'		=>$reg["DEMORA"],
				 'total'		=>$reg["TOTAL"]
			 );		
			 
	   }
		
	   echo  json_encode($datos);
	break;
	case "C_CUPOS":
		
		$org	=$_POST["org"];
		$datos	=array();
		/*
		$sp  = mssql_init('P_COMP_CARTERA_CUPOS');
			   mssql_bind($sp, '@ORG',$org, SQLVARCHAR ,false,false);
		$r   = mssql_execute($sp);	*/
		$r=mssql_query("SELECT 
								ZONA_VENTAS,
								CUPO_AUTORIZADO,
								CARTERA,
								CUPO_DISPONIBLE,
								SOBRECUPO,
								ORG
						FROM T_CARTERA_COMP_IND_CUPOS
						WHERE MES=$MES AND ANO=$ANO AND ORG='$org' ");
		
	    while($reg=mssql_fetch_array($r)){
		
			
			 $datos[]=array(
				 'zona_ventas'		=>$reg["ZONA_VENTAS"],
			 	// 'codigo_sap'		=>$reg["CODIGO_SAP"],
				 'cupo_autorizado'	=>$reg["CUPO_AUTORIZADO"],
				 'cartera'			=>$reg["CARTERA"],
				 'cupo_disponibles'	=>$reg["CUPO_DISPONIBLE"],
				 'sobrecupo'		=>$reg["SOBRECUPO"]
			 );		
			 
	   }// while($reg=mssql_fetch_array($r)){		
		
	   echo  json_encode($datos);
	break;
	case "C_VISITAS":
		
			$org=$_POST["org"];

			$datos= array();
		
		    $sql="  SELECT 
						ORG,
						CODIGO_SAP_CLI,
						ZONA_VENTAS,
						ESTADO
					FROM T_CARTERA_COMP_IND_VISITAS
					WHERE   
							MES	=$MES
						AND ANO =$ANO
						AND ORG='$org'
					ORDER BY
					 ZONA_VENTAS
					";

		   $query=mssql_query($sql);
		   $cont_zona=0;
		   $zona='';
		
			while($r=mssql_fetch_array($query)){
				
				$datos[]=array(
					'codigo_sap'	=>trim($r['CODIGO_SAP_CLI']),
					'zona_ventas'	=>trim($r['ZONA_VENTAS']),
					'estado'		=>trim($r["ESTADO"])
					//'oficina_ventas'=>trim($r['OFICINA_VENTAS'])
				);
				
			}
		
		 echo  json_encode($datos);
		
	break;
	case "C_NUEVOS"://CLIENTES NUEVOS 
		
	$org  = $_POST["org"];
		
	$sql=mssql_query("SELECT
						COUNT(*) AS TOTAL,
						SUM( SOL_CUPO_APROBADO ) AS CUPO_APROBADO,
						SUM( CASE WHEN SOL_FECHA_APRUEBA IS NOT NULL THEN 1 ELSE 0 END ) AS CANT_APROBADAS,
						SUM( CASE WHEN SOL_FECHA_APLAZA  IS NOT NULL THEN 1 ELSE 0 END ) AS CANT_APLAZADAS,
						SUM( CASE WHEN SOL_FECHA_RECHAZA IS NOT NULL THEN 1 ELSE 0 END ) AS CANT_RECHAZADAS,
						SOL_OFICINA
					 FROM T_SOLICITUDES_CREDITO 
					 WHERE MONTH(SOL_FECHA_ENVIO)=$MES AND YEAR(SOL_FECHA_ENVIO)=$ANO AND SOL_ORGANIZACION='$org'
					 GROUP BY
					 SOL_OFICINA ");
		
		$datos=array();
		
		while($r=mssql_fetch_array($sql)){
			
			$datos[]=array(
				'total'			 =>$r["TOTAL"],
				'cant_aprobadas' =>$r["CANT_APROBADAS"],
				'cant_aplazadas' =>$r["CANT_APLAZADAS"],
				'cant_rechazadas'=>$r["CANT_RECHAZADAS"],
				'cupo_aprobado'  =>$r["CUPO_APROBADO"],
				'sol_oficina'    =>trim($r["SOL_OFICINA"])
			);
			
		}//while
		
		echo  json_encode($datos);
		
		
	break;
	case "DIAS_INVENTARIO":
		
		$oficina=$_POST["oficina"];
		$ano=$_POST["ano"];
		$mes=$_POST["mes"];
		
		
		$sql=mssql_query("
				SELECT 
				T.CODIGO_SAP,
				VENTA=ISNULL((
							SELECT
							SUM(V.VALOR_PRESUPUESTO)
							FROM T_PRESUPUESTO V
							WHERE
							V.CODIGO_SAP_CLIENTE =O.CODIGO_SAP 			AND
							V.CODIGO_SAP_VENDEDOR=O.CODIGO_VENDEDOR     AND
							V.ORGANIZACION_VENTAS=O.ORGANIZACION_VENTAS AND 
							V.ANIO=$ano
				),0)
				INTO #VENTAS 
				FROM T_TERCEROS T 
				INNER JOIN T_TERCEROS_ORGANIZACION 	O ON O.CODIGO_SAP	=T.CODIGO_SAP AND O.CANAL_DISTRIBUCION=10 
				LEFT  JOIN T_ZONAS_VENTAS 			Z ON Z.ZONA_VENTAS	=O.ZONA_VENTAS 

				WHERE  O.OFICINA_VENTAS='".$oficina."' AND O.ZONA_VENTAS LIKE( '".substr($oficina,0,2)."'+'%' )

				GROUP BY
				O.CODIGO_SAP ,
				O.CODIGO_VENDEDOR,
				O.ORGANIZACION_VENTAS
				,T.CODIGO_SAP

				SELECT SUM(VENTA) AS VENTA FROM #VENTAS ");
		
		$prom=0;
		
		while($r=mssql_fetch_array($sql)){
			
			$prom  =round($r["VENTA"]/$mes);
			
		}
		
		echo json_encode(array('promedio'=>$prom));

	break;
	case "MES_ANO":
		
		$min_ano=2024;
		$max_ano=date("Y");
		$arr_ano=array();
		$respuesta=array();


		for( $j =$min_ano;$j<=($max_ano);$j++){
			array_push($arr_ano,$j);
		}
		
		$respuesta=array(
			'mes'	=>(int)date("m"),
			'anio'	=>$arr_ano
		);
		
		echo json_encode( $respuesta );
	
		
	break;
	case "C_10D":
		$sql="SELECT 
			   cartera.KUNNR AS codigo_sap,
			   SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())>10 
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS c_1_10
			  FROM ".'"'."_SYS_BIC".'"'.".".'"'."BI-Reporting/AV_CARTERA".'"'." as cartera
			  LEFT JOIN ".'"'."_SYS_BIC".'".'.'"'."BI-Reporting/ATV_CUSTOMERSALES".'"'." as cliente on (    cartera.KUNNR   = cliente.KUNNR and 
			    cartera.BUKRS = cliente.BUKRS
			   )
			   LEFT JOIN  ".'"'."SAPABAP1".'"."'."VBRK".'"'." as Factura on ( cartera.VBELN = Factura.VBELN)
			   WHERE 
				   H_BLART IN('RV','SI','DZ','AB','DG','ND','NC','DA','NO','SA') 
				   AND cartera.KUNNR ='".$_POST["codigo_sap"]."' and cliente.VKORG='".$_POST["org"]."'
			   GROUP BY
			   cartera.KUNNR ";
		
		$r=generarArrayHana($sql );
		echo  json_encode($r);
	break;
		
}
?>