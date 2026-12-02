<?php
session_start();
set_time_limit(600);
require_once('funciones.php');
conectar();
switch($_POST["op"]){
	case 'S_CUMPLIMIENTO_ACIDO':{
		 $zona     = $_POST["zona"];
		 $mes      = $_POST["mes"];
		 $anio     = $_POST["anio"];
		 $Oficina  = $_POST["Oficina"];
		 $SizePge  =30;
		 $cont=0;
		//print_r($_POST);
		$op=0;
         if($Oficina=='0'){
			 if($_SESSION["ses_NumOrg"]==1000){
				 $Oficina="1100,1200";
			 }else{
				$Oficina="2100,2200,2300,2400";
			 }
		 }
		
		$SQLClasePedido = '';
		
		if($_POST['ClasePedido']!='T'){
		  $SQLClasePedido = " and f.clase = '".$_POST['ClasePedido']."'";	
		}
		$sql="select 
					----------------------cliente---------------------------- 
					isnull(t.bloqueo,0) as bloqueo, 
					o.organizacion_ventas, 
					o.oficina_ventas, 
					t.codigo_sap as codigo_sap_cliente, 
					isnull(o.zona_ventas,'') as zona_ventas,
					isnull(z.zona_descripcion,'') as zona_descripcion,
					t.nit, isnull(t.nombres,'NA') as nombres, 
					isnull(t.razon_comercial,'NA') as razon_comercial, 
					t.ciudad, 
					t.departamento, 
					----------------------vendedor--------------------------- 
					isnull(tv.codigo_sap,'-') as cod_sap_vendedor, 
					isnull(uv.codigo_sap,'-') as cod_web_vendedor, 
					isnull(tv.nombres,'NA') as vendedor, 
					case when isnull(tv.codigo_sap,0) <> isnull(uv.codigo_sap,0) then 'f' else 'v' end sinc_vend, 
					--------------------televendedor------------------------- 
					isnull(tt.nombres,'NA') as televendedor, 
					isnull(tt.codigo_sap,'-') as cod_sap_televendedor, 
					isnull(ut.codigo_sap,'-') as cod_web_televendedor, 
					case when isnull(tt.codigo_sap,0) <> isnull(ut.codigo_sap,0) then 'f' else 'v' end sinc_tele, 
					---------------------presupuesto------------------------- 
					isnull(p.valor_presupuesto,0) as valor_presupuesto, 
					isnull(p.id,0) as id_presupuesto, 
					--------------------cumplimiento-------------------------
					ejecutado = (
					
						 select 
						  isnull(sum(f.p_neto),0) 
						 from v_facturacion f 
						 where 
						  f.codigo_sap = t.codigo_sap and 
						  ----------f.tipo_factura like 'ZF%' and  
						   (f.tipo_factura like 'ZF%' or f.tipo_factura like 'ZN%') and  
						  f.organizacion_ventas = o.organizacion_ventas and 
						  year(f.fecha)  = ".$anio." and
						  month(f.fecha) = ".$mes." ".$SQLClasePedido."  
					
					),
					----------------historial de visitas----------------------
					vis_televendedor = isnull((select count(*) from t_visitas_vendedor pt where  
															   pt.id_usuario = ut.id and 
															   pt.codigo_sap_cli = t.codigo_sap and
															   year(pt.fecha_visita)  = ".$anio." and
															   month(pt.fecha_visita) = ".$mes."),0),
					vis_vendedor     = isnull((select count(*) from t_visitas_vendedor pv where
													   pv.id_usuario = uv.id               and 
													   pv.codigo_sap_cli = t.codigo_sap    and
													   year(pv.fecha_visita)  = ".$anio." and
													   month(pv.fecha_visita) = ".$mes."),0), 
				
					-----------------promedio de ventas-----------------------
					prom_venta_3mes = isnull(round((select sum(valor)
                                                from t_terceros_promedio_ventas p
                                                where p.codigo_sap = t.codigo_sap and
                                                      p.organizacion_ventas = o.organizacion_ventas and
                                                      p.promedio = 3),0),0),
					prom_venta_6mes = isnull(round((select sum(valor)
                                                from t_terceros_promedio_ventas p
                                                where p.codigo_sap = t.codigo_sap and
                                                      p.organizacion_ventas = o.organizacion_ventas and
                                                      p.promedio = 6 ),0),0)  ,
					-----------------promedio de ventas-----------------------								  
			        presupuesto_cartera =isnull((select sum(pc.valor_presupuesto) 
                                                  from t_presupuesto_cartera pc where 
                                                     pc.mes=".$mes." and 
                                                     pc.anio=".$anio." and pc.CODIGO_SAP_CLIENTE=t.CODIGO_SAP
													  and pc.CODIGO_SAP_VENDEDOR=tv.CODIGO_SAP 
													 ),0),
				    recaudo_real = isnull((select 
                                    sum(d.valor_presupuesto)
                                from t_presupuesto_cartera_detalle d WITH (NOLOCK) 
                                inner join v_cartera v on v.clase_documento = d.clase_documento and v.numero_documento = d.numero_documento and 
                                v.cliente = d.codigo_sap_cliente
                                where d.codigo_sap_cliente    = t.codigo_Sap and 
                                      d.mes                   = ".$mes." and
                                      d.anio                   = ".$anio." and
                                      v.documento_compensacion = '-'),0),
				    recaudo = isnull((
								 SELECT 
								 (SUM(R.VALOR)*-1) AS VALOR
								 FROM V_REACUDO R WITH (NOLOCK)
								 WHERE
									 R.CLASE = 'DZ'    
									 and r.condicion_pago <> 'z001' 
								 AND R.CODIGO_SAP = t.codigo_Sap
								 -----AND R.COD_VENDEDOR=tv.codigo_sap
								 and   r.zona_ventas = o.zona_ventas  ";
							//codigo nuevo
					           $sql.=" AND MONTH(R.fecha_contabilizacion)=".$mes." AND YEAR(R.fecha_contabilizacion)=".$anio;
							
					  $sql.="),0),
					  
					 --Acides semanal
      						
					  ventas_dias_1_7 = (

						   select 
							isnull(sum(f.p_neto),0) 
						   from v_facturacion f 
						   where 
							f.codigo_sap = t.codigo_sap and 
							f.tipo_factura like 'ZF%' and  
							f.organizacion_ventas = o.organizacion_ventas and 
							year(f.fecha)  = ".$anio." and
						    month(f.fecha) = ".$mes."  and
							day(f.fecha) between 1 and 7 ".$SQLClasePedido."
					   ),
					   ventas_dias_8_14 = (

						   select 
							isnull(sum(f.p_neto),0) 
						   from v_facturacion f 
						   where 
							f.codigo_sap = t.codigo_sap and 
							f.tipo_factura like 'ZF%' and  
							f.organizacion_ventas = o.organizacion_ventas and 
							year(f.fecha)  = ".$anio." and
						    month(f.fecha) = ".$mes."  and
							day(f.fecha) between 8 and 14 ".$SQLClasePedido."
					   ),
					   ventas_dias_15_21 = (

						   select 
							isnull(sum(f.p_neto),0) 
						   from v_facturacion f 
						   where 
							f.codigo_sap = t.codigo_sap and 
							f.tipo_factura like 'ZF%' and  
							f.organizacion_ventas = o.organizacion_ventas and 
							year(f.fecha)  = ".$anio." and
						    month(f.fecha) = ".$mes."  and
							day(f.fecha) between 15 and 21 ".$SQLClasePedido."
					   ),
					   ventas_dias_22_31 = (

						   select 
							isnull(sum(f.p_neto),0) 
						   from v_facturacion f 
						   where 
							f.codigo_sap = t.codigo_sap and 
							f.tipo_factura like 'ZF%' and  
							f.organizacion_ventas = o.organizacion_ventas and 
							year(f.fecha)  = ".$anio." and
						    month(f.fecha) = ".$mes."  and
							day(f.fecha) between 22 and 31 ".$SQLClasePedido."
					   )						

				from t_terceros t 
				inner join t_terceros_organizacion o WITH (NOLOCK)  on o.codigo_sap  = t.codigo_sap and o.canal_distribucion=10 
				--presupuesto
				left  join t_presupuesto p on p.codigo_sap_cliente = o.codigo_sap and 
											  p.codigo_sap_vendedor = o.codigo_vendedor and
											  p.mes  = ".$mes." and 
											  p.anio = ".$anio."
				--vendedor
				left  join t_terceros tv WITH (NOLOCK)  on tv.codigo_sap = o.codigo_vendedor 
				left  join t_usuarios uv on uv.codigo_sap = tv.codigo_sap and uv.roles_id=14 and uv.estado = 'A'
				--televendedor
				left  join t_terceros tt WITH (NOLOCK) on tt.codigo_sap = o.codigo_televendedor
				left  join t_usuarios ut on ut.codigo_sap = tt.codigo_sap and ut.roles_id=12 and ut.estado = 'A'
				left  join t_zonas_ventas z on z.zona_ventas = o.zona_ventas
				where      ";
		if($Oficina==1000 || $Oficina==2000){
			$sql.="	o.organizacion_ventas ='".$Oficina."'"; 
		}else{
			$sql.="	o.oficina_ventas in(".$Oficina.")"; 
		}
		if($zona!='000000'){
		  $sql.=" and o.zona_ventas = '".$zona."'";
		}else{
			if($Oficina!='2000' && $Oficina!='1000'){
				 $sql.=" and substring(o.zona_ventas,1,2) = ".substr($Oficina,0,2)." 
				         and z.n_seg_v = 'S'";
			}
		 		
		}
		
	try{
			
		$res_sp= mssql_query($sql);
		$datos  = array();
		
		$t_total_pre=0;
		$t_total_eje=0;
		$t_total_t  =0;
		$t_total_v  =0;
		$total_trimestre  =0;
        $i = 0;
		$vlr_total_trimestre=0;
		
      while($row = mssql_fetch_assoc($res_sp)){
		 
		 $vlr_total_trimestre=$vlr_total_trimestre+$row['prom_venta_3mes']; 
		  
		$datos[] = array(   'n_filas'            =>$i,
		                    'codigo_sap'         =>$row['codigo_sap_cliente'],
							'nit'                =>$row['nit'],
							'nombres'            =>utf8_encode($row['nombres']),
							'razon_comercial'    =>utf8_encode($row['razon_comercial']),
							'ciudad'             =>utf8_encode($row['ciudad']),
							'departamento'       =>utf8_encode($row['departamento']),
							'organizacion_ventas'=>utf8_encode($row['organizacion_ventas']),
							'id_presupuesto'     =>$row['id_presupuesto'],
							'valor_presupuesto'  =>$row['valor_presupuesto'],
							'total_reg'          =>0,
							'vis_televendedor'   =>$row['vis_televendedor'],
							'vis_vendedor'       =>$row['vis_vendedor'],
							'vendedor'           =>utf8_encode($row['vendedor']),
							'televendedor'       =>utf8_encode($row['televendedor']),
							'ejecutado'          =>$row['ejecutado'],
							't_total_pre'        =>0,
							't_total_eje'        =>0,
							't_total_t'          =>0,
							't_total_v'          =>0,
							'oficina_ventas'     =>utf8_encode($row['oficina_ventas']),
							'prom_venta_3mes'    =>($row['prom_venta_3mes']),
							'prom_venta_6mes'    =>($row['prom_venta_6mes']),
							'presupuesto_cartera'=>$row['presupuesto_cartera'],
							'recaudo'            =>$row['recaudo'],
						    'recaudo_real'       =>$row['recaudo_real'],
						    'zona_ventas'        =>$row['zona_ventas'],
						    'zona_descripcion'   =>utf8_encode($row['zona_descripcion']),
						    'ventas_dias_1_7'    =>$row['ventas_dias_1_7'],
						    'ventas_dias_8_14'   =>$row['ventas_dias_8_14'],
						    'ventas_dias_15_21'  =>$row['ventas_dias_15_21'],
						    'ventas_dias_22_31'  =>$row['ventas_dias_22_31']
		                 );
			$i++;
		}
mssql_close();
   echo json_encode(array( 'datos'=>$datos ,'vlr_total_trimestre'=>$vlr_total_trimestre));
			
		}catch(Exception $e){
			echo $e->getMessage();
		}
		
	}break;	
}

?>