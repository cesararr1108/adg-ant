<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){

	case "top_productos":
		
		$top=$_POST["top"];
		$org=$_POST["org"];
		$codigo_sap=$_POST["codigo_sap"];
		
		$sql=" select top ".$top."
			    v.codigo_material,
				isnull(m.descripcion2,m.descripcion) as descripcion,
				sum(v.cantidad) as cantidad,
				count(v.codigo_material) as frecuencia,
				ultimo_precio=ISNULL((
					SELECT TOP 1 
					CAST(ROUND(D.VALOR_UNITARIO-( D.VALOR_UNITARIO*(D.DESCUENTO/100) ),0) AS NUMERIC(18,0)) AS PRECIO
					FROM T_PEDIDOS_FACTURA_DETALLE D
					INNER JOIN T_PEDIDOS_FACTURA F ON F.NUMERO_FACTURA=D.NUMERO_FACTURA
					WHERE CODIGO_SAP=V.CODIGO_SAP AND CODIGO_MATERIAL=V.CODIGO_MATERIAL
					ORDER BY
					FECHA_FIN
				),0)
			   from  v_facturacion  v
			   inner join t_materiales m on m.codigo_material = v.codigo_material
			   where 
				v.tipo_factura like 'zf%' and   
				v.organizacion_ventas = '".$org."' and 
				CAST(V.FECHA as date)>=DATEADD(MONTH, -12 ,CONVERT(varchar, concat(substring(cast(EOMONTH(GETDATE()) as nvarchar(10)),1,7),'-01'), 1) )
				and v.codigo_sap          = '".$codigo_sap."'
				and v.p_neto>0
			  group by
			   v.codigo_material,
			   m.descripcion2,
			   m.descripcion,
			   v.codigo_sap
			  order by
			  sum(v.cantidad) desc
			  ";
		$query=mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($query)){
			$datos[]=array(
				'codigo_material'=>$r["codigo_material"],
				'descripcion'	 =>utf8_encode($r["descripcion"]).'-$'.number_format($r["ultimo_precio"],0).'',
				'cantidad'		 =>$r["cantidad"],
				'frecuencia'	 =>$r["frecuencia"]
			);
		}
		
		echo  json_encode($datos);
		
	break;
    case 'compra_mes_a_mes':

	  $sp  = mssql_init('P_VENTAS_MES_A_MES');
	  	     mssql_bind($sp, '@CODIGO_SAP',$_POST["codigo_sap"], SQLVARCHAR, false, false);
	 		 mssql_bind($sp, '@ORG',$_POST["org"], SQLVARCHAR, false, false);
	  $r   = mssql_execute($sp);
	 
	  $matriz=[];
	  $claves=array();
	  $previo =$r;
	  $keys = array_keys(mssql_fetch_array($r));
	 
	  foreach($keys as $key){
		  
		 if(!is_numeric($key)){
			 if($key!='CODIGO_SAP'){
				 // $claves[]=substr($key, 2, strlen($key) );
				 $claves[]=$key;
			 }
		 }
	  }//foreach
	 conectar();
     $sp2  = mssql_init('P_VENTAS_MES_A_MES');
	  	     mssql_bind($sp2, '@CODIGO_SAP',$_POST["codigo_sap"], SQLVARCHAR, false, false);
	 		 mssql_bind($sp2, '@ORG',$_POST["org"], SQLVARCHAR, false, false);
	 $r2   = mssql_execute($sp2); 
	 
	  while($row=mssql_fetch_assoc($r2)){
		  	
		  foreach($claves as $k){
	
			 if(array_key_exists($k,$row)) {
				   $matriz[]= $row[$k] /*array($k=>$row[$k])*/;
			  }
		  }
	  }
	  
      echo  json_encode(array(
							   'claves'=>$claves,
							   'datos' => $matriz
						  ));
     break;
	case "programacion_mes_a_mes":

		$codigo_sap=$_POST["codigo_sap"]; 
		
		$sql="SELECT 
			  COUNT(*) AS N,
			  DATEPART(WK,FECHA_VISITO) AS SEMANA,
			  MONTH(FECHA_VISITO) AS MES
			  FROM T_VISITAS_VENDEDOR 
			  WHERE CODIGO_SAP_CLI='".$codigo_sap."' AND
			   CAST(FECHA_VISITO AS DATE) > CAST( DATEADD( MONTH,-3,CAST(GETDATE() AS DATE)) AS DATE)
			   AND ESTADO_VISITA='C'
			  GROUP BY
			  DATEPART(WK,FECHA_VISITO),
			  MONTH(FECHA_VISITO)
			  ORDER BY
			  MONTH(FECHA_VISITO),
			  DATEPART(WK,FECHA_VISITO)";
	
		$exe=mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			$datos[]=array(
				'n'			=>$r["N"],
				'mes'		=>$r["MES"],
				'semana'	=>$r["SEMANA"]
			);
		}
		
		//
		$semana	=1;
		$mes	=0;
		$nuevoArray =array();
		foreach ($datos as $s ){
			
			if($s["mes"]!=$mes){
				$mes=$s["mes"];
				$semana=1;
			}
			
			$nuevoArray[]=array(
				'n'		=>$s["n"],
				'mes'	=>$mes,
				'semana'=>$semana
			);
			
			$semana++;
		}
		
		echo  json_encode($nuevoArray);
	break;
	case "pos-venta":
		
		$codigo_sap 	= $_POST["codigo_sap"];
		$org  			= $_POST["org"];
		$id_user		= $_POST["id_usuario"];
		/*$fecha_ini  =  explode("-",$_POST["fecha_ini"]);
		$fecha_fin	=  explode("-",$_POST["fecha_fin"]);
		
		$fecha_ini  = $fecha_ini[1]."-".$fecha_ini[0]."-".$fecha_ini[2];
		$fecha_fin  = $fecha_fin[1]."-".$fecha_fin[0]."-".$fecha_fin[2];*/
		$fecha_ini  = $_POST["fecha_ini"];
		$fecha_fin	= $_POST["fecha_fin"];
		
		$sql="
			SELECT 
			COUNT(*),
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_PEDIDO='S' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_PEDIDO_S ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_PEDIDO='N' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_PEDIDO_N ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_PEDIDO='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_PEDIDO_NA ,

			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_COMPLETO='S' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_COMPLETO_S ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_COMPLETO='N' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_COMPLETO_N ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_COMPLETO='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_COMPLETO_NA ,

			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_ACORDADO='S' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) PRECIO_ACORDADO_S ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_ACORDADO='N' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) PRECIO_ACORDADO_N ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_ACORDADO='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) PRECIO_ACORDADO_NA ,

			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_BUEN_ESTADO='S' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_BUEN_ESTADO_S ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_BUEN_ESTADO='N' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_BUEN_ESTADO_N ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.LLEGO_BUEN_ESTADO='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) LLEGO_BUEN_ESTADO_NA ,
			
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SURTIDO_VENTA='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SURTIDO_VENTA_NA ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SURTIDO_VENTA='E' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SURTIDO_VENTA_E ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SURTIDO_VENTA='B' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SURTIDO_VENTA_B ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SURTIDO_VENTA='R' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SURTIDO_VENTA_R,
			
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SERVICIO_VENTA='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SERVICIO_VENTA_NA ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SERVICIO_VENTA='E' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SERVICIO_VENTA_E ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SERVICIO_VENTA='B' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SERVICIO_VENTA_B ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.SERVICIO_VENTA='R' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS SERVICIO_VENTA_R	,
			
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_VENTA='NA' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS PRECIO_VENTA_NA ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_VENTA='E' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS PRECIO_VENTA_E ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_VENTA='B' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS PRECIO_VENTA_B ,
			ISNULL(CAST(ROUND(SUM(CASE WHEN V.PRECIO_VENTA='R' THEN 1 ELSE 0 END)/CAST(COUNT(*) AS NUMERIC(3,2)),2) AS NUMERIC(3,2))*100,0) AS PRECIO_VENTA_R	
			
			FROM T_VISITAS_VENDEDOR V
			WHERE v.CODIGO_SAP_CLI='".$codigo_sap."' 
			AND V.ESTADO_VISITA IN('V','C')
			AND V.ID_USUARIO=".$id_user." 
			AND V.FECHA_VISITA BETWEEN CAST('".$fecha_ini."' AS DATE) AND CAST(DATEADD(DAY ,1, '".$fecha_fin."') AS DATE)
			/*
			SELECT 
			ISNULL(LLEGO_PEDIDO_S,0) AS LLEGO_PEDIDO_S,
			ISNULL(LLEGO_PEDIDO_N,0) AS LLEGO_PEDIDO_N,
			ISNULL(LLEGO_PEDIDO_NA,0) AS LLEGO_PEDIDO_NA,
			ISNULL(LLEGO_COMPLETO_S,0) AS LLEGO_COMPLETO_S,
			ISNULL(LLEGO_COMPLETO_N,0) AS LLEGO_COMPLETO_N,
			ISNULL(LLEGO_COMPLETO_NA,0) AS LLEGO_COMPLETO_NA,
			ISNULL(PRECIO_ACORDADO_S,0) AS PRECIO_ACORDADO_S,
			ISNULL(PRECIO_ACORDADO_N,0) AS PRECIO_ACORDADO_N,
			ISNULL(PRECIO_ACORDADO_NA,0) AS PRECIO_ACORDADO_NA,
			ISNULL(LLEGO_BUEN_ESTADO_S,0) AS LLEGO_BUEN_ESTADO_S,
			ISNULL(LLEGO_BUEN_ESTADO_NA,0) AS LLEGO_BUEN_ESTADO_NA,
				
			ISNULL(SURTIDO_VENTA_NA,0) AS SURTIDO_VENTA_NA,
			ISNULL(SURTIDO_VENTA_E,0) AS SURTIDO_VENTA_E,
			ISNULL(SURTIDO_VENTA_B,0) AS SURTIDO_VENTA_B,
			ISNULL(SURTIDO_VENTA_R,0) AS SURTIDO_VENTA_R,
				
			ISNULL(SERVICIO_VENTA_NA,0) AS SERVICIO_VENTA_NA,
			ISNULL(SERVICIO_VENTA_E,0) AS SERVICIO_VENTA_E,
			ISNULL(SERVICIO_VENTA_B,0) AS SERVICIO_VENTA_B,
			ISNULL(SERVICIO_VENTA_R,0) AS SERVICIO_VENTA_R,
				
			ISNULL(PRECIO_VENTA_NA,0) AS PRECIO_VENTA_NA,
			ISNULL(PRECIO_VENTA_E,0) AS PRECIO_VENTA_E,
			ISNULL(PRECIO_VENTA_B,0) AS PRECIO_VENTA_B,
			ISNULL(PRECIO_VENTA_R,0) AS PRECIO_VENTA_R
			FROM #DATOS*/
			";
		
		$exe=mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			
			$datos[]=array(
				'llego_pedido_s'	=>$r["LLEGO_PEDIDO_S"],
				'llego_pedido_n'	=>$r["LLEGO_PEDIDO_N"],
				'llego_pedido_na'	=>$r["LLEGO_PEDIDO_NA"],
				'llego_completo_s'	=>$r["LLEGO_COMPLETO_S"],
				'llego_completo_n'	=>$r["LLEGO_COMPLETO_N"],
				'llego_completo_na'	=>$r["LLEGO_COMPLETO_NA"],
				'precio_acordado_s'	=>$r["PRECIO_ACORDADO_S"],
				'precio_acordado_n'	=>$r["PRECIO_ACORDADO_N"],
				'precio_acordado_na'=>$r["PRECIO_ACORDADO_NA"],
				'llego_buen_estado_s'	=>$r["LLEGO_BUEN_ESTADO_S"],
				'llego_buen_estado_n'	=>$r["LLEGO_BUEN_ESTADO_N"],
				'llego_buen_estado_na'	=>$r["LLEGO_BUEN_ESTADO_NA"],
				
				'surtido_venta_na'	=>$r["SURTIDO_VENTA_NA"],
				'surtido_venta_e'	=>$r["SURTIDO_VENTA_E"],
				'surtido_venta_b'	=>$r["SURTIDO_VENTA_B"],
				'surtido_venta_r'	=>$r["SURTIDO_VENTA_R"],
				
				'servicio_venta_na'	=>$r["SERVICIO_VENTA_NA"],
				'servicio_venta_e'	=>$r["SERVICIO_VENTA_E"],
				'servicio_venta_b'	=>$r["SERVICIO_VENTA_B"],
				'servicio_venta_r'	=>$r["SERVICIO_VENTA_R"],
				
				'precio_venta_na'	=>$r["PRECIO_VENTA_NA"],
				'precio_venta_e'	=>$r["PRECIO_VENTA_E"],
				'precio_venta_b'	=>$r["PRECIO_VENTA_B"],
				'precio_venta_r'	=>$r["PRECIO_VENTA_R"]

			);
		}//while($r=mssql_fetch_array($exe)){
		
		echo  json_encode($datos);
		
	break;
}
?>