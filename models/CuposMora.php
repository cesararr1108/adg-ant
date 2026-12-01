<?php
session_start();
set_time_limit(600);
require_once('funciones.php');
conectar();
switch($_POST["op"]){


//-----NUEVA INDEPENDIZACION DE PRESUPUESTO DE CARTERA MODULO 0109
		case "S_CUMPLIMIENTO_CARTERA":
		
         $zona     = $_POST["zona"];
		 $mes      = $_POST["mes"];
		 $anio     = $_POST["anio"];
		 $pag      = $_POST["pag"];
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
		
		
		if(date('m') == str_pad($mes, 2, "0", STR_PAD_LEFT))
		{
		   $hoy="GETDATE()";
		}
		else
		{
		   $hoy="EOMONTH('".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01')";
		}
		
		$sql="SET DATEFIRST 1 
		        declare @FechaIni date = '".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01';
				declare @FechaIni2 date = '".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01';
				declare @FechaIni3 date = '".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01';
				declare @FechaFin date = EOMONTH('".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01') ;
				declare @Hoy date = ".$hoy.";
				declare @diashabiles float=0;
				declare @diashabileshoy float=0;
				declare @domingos float=0;
				WHILE @FechaIni <= @FechaFin
				BEGIN  
					
				if  datepart(dw, @FechaIni) not in (7) and datepart(dw, @FechaIni) = (6) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' and t.ano='".$anio."' )     SET @diashabiles=@diashabiles+0.5
				if  datepart(dw, @FechaIni) not in (6,7) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' and t.ano='".$anio."') SET @diashabiles=@diashabiles+1
					set @FechaIni=dateadd(dd,1,@FechaIni)
				END  
				WHILE @FechaIni2 <= @Hoy
				BEGIN  
				if  datepart(dw, @FechaIni2) not in (7) and datepart(dw, @FechaIni2) = (6) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' and t.ano='".$anio."')     SET @diashabileshoy=@diashabileshoy+0.5
				if  datepart(dw, @FechaIni2) not in (6,7) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' and t.ano='".$anio."')  SET @diashabileshoy=@diashabileshoy+1
					set @FechaIni2=dateadd(dd,1,@FechaIni2)
				END   

		
		select 
					/*----------------------cliente---------------------------- */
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
					/*----------------------vendedor--------------------------- */
					isnull(tv.codigo_sap,'-') as cod_sap_vendedor, 
					isnull(uv.codigo_sap,'-') as cod_web_vendedor, 
					isnull(tv.nombres,'NA') as vendedor, 
					case when isnull(tv.codigo_sap,0) <> isnull(uv.codigo_sap,0) then 'f' else 'v' end sinc_vend, 
					--------------------televendedor------------------------- 
					isnull(tt.nombres,'NA') as televendedor, 
					isnull(tt.codigo_sap,'-') as cod_sap_televendedor, 
					isnull(ut.codigo_sap,'-') as cod_web_televendedor, 
					case when isnull(tt.codigo_sap,0) <> isnull(ut.codigo_sap,0) then 'f' else 'v' end sinc_tele, 
				
					/*-----------------promedio de ventas-----------------------*/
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
					/*-----------------promedio de ventas-----------------------	*/							  
			        presupuesto_cartera =isnull((select sum(pc.valor_presupuesto) 
                                                  from t_presupuesto_cartera pc where 
                                                     pc.mes=".$mes." and 
                                                     pc.anio=".$anio." and 
													 pc.codigo_sap_cliente = t.codigo_sap and 
													 pc.codigo_sap_vendedor = tv.codigo_sap and 
													 pc.organizacion_ventas = o.organizacion_ventas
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
							if($_POST['Filtro']== 'N'){
								$sql.=" AND MONTH(R.fecha_contabilizacion)=".$mes." AND YEAR(R.fecha_contabilizacion)=".$anio;
							}else{
								$sql.="	AND CAST(R.fecha_contabilizacion AS DATE) BETWEEN '".$_POST['fhIni']."' AND '".$_POST['fhFin']."'"; 
							}
					  $sql.="),0),
                      isnull(vv.objetivo_televentas,0) as objetivo_televentas,
                      isnull(vv.objetivo_ventas,0) as objetivo_ventas,
					  DiasLaborales = @diashabiles,
				      DiasLaboralesTranscurridos = @diashabileshoy,
					  isnull(o.grupo1,'-') as grupo1,
					  isnull(g1.descripcion,'-') as desc_grupo1,
					  isnull(o.grupo2,'-') as grupo2,
					  
					 /*--nuevos campos 2023-06-20*/
					  isnull(t.cupo_credito,0) as cupo_credito,
					  comprometido = isnull(c.comprometido,0),
					  cartera_10_dias = isnull(c.c_10_dias,0),
					  o.lista,
					  isnull(x.clasificacion,'E') as clasificacion,
					  isnull(x.participacion,0) as participacion
				from t_terceros t 
				inner join t_terceros_organizacion o WITH (NOLOCK)  on o.codigo_sap  = t.codigo_sap and o.canal_distribucion=10 
				/*--cartera comprometida */
				left join t_terceros_cartera_comprometida c on c.codigo_sap = t.codigo_sap and c.sociedad = o.organizacion_ventas
				/*--presupuesto*/
				left  join t_presupuesto p on p.codigo_sap_cliente = o.codigo_sap and 
											  p.codigo_sap_vendedor = o.codigo_vendedor and
											  p.mes  = ".$mes." and 
											  p.anio = ".$anio."
				/*--clasificacion */
				left join t_terceros_clasificacion x on x.codigo_sap  = o.codigo_sap and 
                                                        x.organizacion_ventas = o.organizacion_ventas and 
                                                        x.mes  = ".$mes." and 
											            x.anio = ".$anio."
				/*--vendedor*/
				left  join t_terceros tv WITH (NOLOCK)  on tv.codigo_sap = o.codigo_vendedor 
				left  join t_usuarios uv on uv.codigo_sap = tv.codigo_sap and uv.roles_id=14 and uv.estado = 'A'
				--televendedor
				left  join t_terceros tt WITH (NOLOCK) on tt.codigo_sap = o.codigo_televendedor
				left  join t_usuarios ut on ut.codigo_sap = tt.codigo_sap and ut.roles_id=12 and ut.estado = 'A'
				left  join t_zonas_ventas z on z.zona_ventas = o.zona_ventas
				/*--visitas objetivo*/
                left  join t_terceros_visitas_objetivo vv on vv.codigo_sap          = t.codigo_sap and 
                                                             vv.organizacion_ventas = o.organizacion_ventas and 
                                                             vv.canal_distribucion  = o.canal_distribucion and 
                                                             vv.oficina_ventas      = o.oficina_ventas
				/*--grupos*/
				left join t_terceros_grupos1 g1 on g1.grupo = o.grupo1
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
		
	//try{
			
		//echo $sql;
		//return;
		$res_sp= mssql_query($sql);
		$datos  = array();
		
		$total_trimestre  =0;
        $i = 0;
		$vlr_total_trimestre=0;
		
      while($row = mssql_fetch_assoc($res_sp)){
		  
		$datos[] = array(   'n_filas'                    => $i,
		                    'codigo_sap'                 => $row['codigo_sap_cliente'],
							'nit'                        => $row['nit'],
							'nombres'                    => utf8_encode($row['nombres']),
							'razon_comercial'            => utf8_encode($row['razon_comercial']),
							'ciudad'                     => utf8_encode($row['ciudad']),
							'departamento'               => utf8_encode($row['departamento']),
							'organizacion_ventas'        => utf8_encode($row['organizacion_ventas']),
							'total_reg'                  => 0,
							'vendedor'                   => utf8_encode($row['vendedor']),
							'televendedor'               => utf8_encode($row['televendedor']),
							't_total_pre'                => 0,
							't_total_eje'                => 0,
							't_total_t'                  => 0,
							't_total_v'                  => 0,
							'oficina_ventas'             => utf8_encode($row['oficina_ventas']),
							'prom_venta_3mes'            => ($row['prom_venta_3mes']),
							'prom_venta_6mes'            => ($row['prom_venta_6mes']),
							'presupuesto_cartera'        => $row['presupuesto_cartera'],
							'recaudo'                    => $row['recaudo'],
						    'recaudo_real'               => $row['recaudo_real'],
						    'zona_ventas'                => $row['zona_ventas'],
						    'zona_descripcion'           => utf8_encode($row['zona_descripcion']),
						    'objetivo_ventas'            => $row['objetivo_ventas'],
						    'objetivo_televentas'        => $row['objetivo_televentas'],
						    'DiasLaborales'              => number_format($row['DiasLaborales'],2),
						    'DiasLaboralesTranscurridos' => $row['DiasLaboralesTranscurridos'],
						    'grupo1'                     => $row['grupo1'],
						    'desc_grupo1'                => utf8_encode($row['desc_grupo1']),
						    'grupo2'                     => $row['grupo2'],
						    'cupo_credito'               => $row['cupo_credito'],
						    'cupo_comprometido'          => $row['comprometido'],
						    'cartera_10_dias'            => $row['cartera_10_dias'],
						    'lista'                      => $row['lista'],
						    'clasificacion'              => $row['clasificacion'],			   
						    'participacion'              => $row['participacion'],	
						    'SQL'                        => $sql
		                 );
			$i++;
		}
   mssql_close();
   echo json_encode(array( 
	                      'datos'               => $datos 
                         ));
			
		

  break;
}
?>