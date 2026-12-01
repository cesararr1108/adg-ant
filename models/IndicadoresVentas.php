<?php 
include('funciones.php');
session_start();
conectar();
function quitar_null($dato){
	
	if(is_null($dato)){
		return 0;
	}else{
		return $dato;
	}
}
switch($_POST["op"]){
		
	case "C":
		
		$oficina	=$_POST["oficina"];
		$mes		=$_POST["mes"];
		$ano		=$_POST["ano"];
		$id_rol=$_SESSION["ses_RolesId"];
		$org=$_SESSION["ses_NumOrg"];
		$datos=array();
		
		if( $oficina  == '0' ){
			
			if($id_rol==1){
				$oficina="'1100','1200','2100','2200','2300','2400'";
			}else{
				
				if($org=='1000'){
					$oficina="'1100','1200'";
				}else{
					$oficina="'2100','2200','2300','2400'";
				}
			}
			
		}

		$sql="
				SELECT 
					OFICINA,
					VALOR_PRESUPUESTO,
					VALOR_VENTA,
					CUMPLIMIENTO,
					VENTA_ANIO_ANTERIOR,
					INCREMENTO_ANIO_ANTERIOR,
					VALOR_PRESUPUESTO_VENTAS_AC,
					VALOR_VENTAS_AC,
					CUMPLIMIENTO_PRESUPUESTO_AC,
					INCREMENTO_VENTAS_ANIO_ANT,
					TOTAL_ZONA,
					PROMEDIO_VENTA_ZONA,
					CANTIDAD_TELEVENDEDORES,
					PROMEDIO_VENTAS_TEL,
					DEVOLUCIONES,
					PARTICIPACION_DEVOLUCION,
					VAR_VALOR_PRESUPUESTO,
					VAR_VALOR_VENTA,
					VAR_CUMPLIMIENTO,
					VAR_VENTAS_ANIO_ANT,
					VAR_TOTAL_ZONAS,
					VAR_PROM_VENTA_ZONAS,
					VAR_TOTAL_TELEVENDEDORES,
					VAR_PROM_VENTAS_TEL,
					VAR_VALOR_DEVOLUCION,
					VAR_PARTICIPACION_DEV,
					--impactos
				    CANTIDAD_CLIENTES_PANEL,
				    CANTIDAD_CLIENTES_IMPACTADO,
				    CANT_CLIENTES_SIN_IMPACTO,
				    PCJ_CLIENTES_IMPACTADOS,
				    VAR_CANT_CLIENTES_PANEL,
				    VAR_CANT_CLIENTES_IMPACTADOS,
				    VAR_CANT_CLIENTES_SIN_IMPACTO,
				    VAR_PCJ_CLIENTES_IMPACTADOS,
					VENTA_CLI_FIDELIZADOS,
				    CANT_CLI_FIDELIZADOS,
				    PROM_VENTA_CLI_FIDELIZADOS,
				    PARTICIPACION_FIDELIZADOS,
				    CRECIMIENTO_CLI_FIDELIZADOS,
					--nuevos 
					ISNULL(CANT_CLI_NUEVOS,0)  		AS CANT_CLI_NUEVOS,
					ISNULL(VENTA_CLI_NUEVOS,0) 		AS VENTA_CLI_NUEVOS,
					ISNULL(PROM_VENTA_CLI_NUEVOS,0) AS PROM_VENTA_CLI_NUEVOS,
					ISNULL(PART_VENTA_CLI_NUEVOS,0) AS PART_VENTA_CLI_NUEVOS,
					--visita
					TOTAL_CLI_CONTACTADOS,
					TOTAL_CLI_GESTIONADOS,
					TOTAL_CLI_PROG,
					COBERTURA_CLI_VISITAS,
					--FRECUENCIAS 
					FREC_VISITA_CLI,
					PROM_VISITA_EJECUTIVO,
					TOTAL_VISITAS_PROG,
					PCJ_CUMP_PROG,
					--presupuesto 
					CLI_CON_PRESUPUESTO,
					CLI_PP_VENTA,
					CLI_SIN_VENTAS,
					CLI_PP_NO_VENTA,
					CLI_SIN_PP,
					CLI_SIN_PP_VENTA,
					CLI_SIN_PP_SIN_VENTA,
					VALOR_PP_SIN_VENTA,
					--PARETOS
				    VALOR_CLI_PARETOS,
				    CANT_CLI_PARETOS,
				    PROM_VENTA_CLI_PARETOS,
					--DIVISIONES QUE HACEN EL 50% 
					CANT_PART_GRP_ART,
					VLR_PART_GRP_ART,
					--REFERENCIAS
					CANT_REF_FACTURADAS,
					CANT_UND_REF_FACTURADAS,
					PROM_REF_FACT,
					CANT_REF_HACEN_50,
					--televentas
					VALOR_VENTA_TEL,
					CANT_TELEVENDEDORES,
					PART_VENTA_TEL,
					VENTA_POR_TELE,
					CUMP_PROG_TEL,
					CUMP_PROG_TEL_C,
					COBERTURA_PANEL_TEL,
					PROM_TIEMPO_AIRE,
					PROM_PEDIDOS_TEL,
					--transferencista
				    VENTA_TRANSFER,
				    CANT_TRANSFER,
				    PART_VENTA_TRA,
				    VENTA_POR_TRA,
				    CUMP_PROG_TRA,
				    COBERTURA_PANEL_TRA,
				    PROM_TIEMPO_AIRE_TRA,
					--CANAL WEB
					PRESUPUESTO_TOTAL_CW,
					TOTAL_VENTA_CW,
					CUMPLIMIENTO_CW,
					INCREMENTO_CW ,
					--clientes
					PRESUPUESTO_CW_CLI,
					TOTAL_VENTA_CW_CLI,
					CUMP_PPT_CW_CLI,
					INCREMENTO_CW_CLI,
					--transferencista
					PRESUPUESTO_CW_TRA,
					TOTAL_VENTA_CW_TRA,
					CUMP_PPT_CW_TRA,
					INCREMENTO_CW_TRA,
					CANT_CLI_VENTA_PW,
					PART_CWC_VENTA_TOTAL,
					PROM_VEN_CLI_CW,
					PART_CWC_VENTA_CW,
					CANT_TRA_VENTA_PW,
					PART_CWT_VENTA_TOTAL,
					PROM_VEN_TRA_CW,
					PART_CWT_VENTA_CW,
					--RANGOS DE VENTAS
					VENTA_100,
					VENTA_50_99_9,
					VENTA_30_49_9,
					VENTA_20_29_9,
					VENTA_15_19_9,
					VENTA_10_14_9,
					VENTA_5_9_9,
					VENTA_2_4_9,
					VENTA_1_1_9,
					VENTA_05_0_99,
					VENTA_M_05,
					VENTA_0,
					VENTA_M_0,
					ACUERDOS_COMERCIALES_ANIO,
					CANT_CLIENTES_ACUERDOS,
					VALOR_PROMEDIO_MES_ACUERDO,
					PARTICIPACION_ACUERDOS_PROMEDIO_VENTA AS PART_ACUERDOS_PROM_VEN
				FROM T_INDICADORES_VENTAS_PRESUPUESTO
				
				WHERE OFICINA IN($oficina) 
				AND MES=$mes AND ANO=$ano 
				AND DIA =(SELECT MAX(DIA) FROM T_INDICADORES_VENTAS_PRESUPUESTO WHERE  MES=$mes AND ANO=$ano )
				";

		$exe=mssql_query($sql);
		
		
		while($r=mssql_fetch_array($exe)){
			$r= array_map('quitar_null',$r);
			$datos[]=array(
				'oficina'						=>$r["OFICINA"],
				'valor_presupuesto'				=>$r["VALOR_PRESUPUESTO"],
				'valor_venta'					=>$r["VALOR_VENTA"],
				'cumplimiento'					=>$r["CUMPLIMIENTO"],
				'venta_anio_anterior'			=>$r["VENTA_ANIO_ANTERIOR"],
				'incremento_anio_anterior'		=>$r["INCREMENTO_ANIO_ANTERIOR"],
				'valor_presupuesto_venta_ac'	=>$r["VALOR_PRESUPUESTO_VENTAS_AC"],
				'valor_venta_ac'				=>$r["VALOR_VENTAS_AC"],
				'cumplimiento_presupuesto_ac'	=>$r["CUMPLIMIENTO_PRESUPUESTO_AC"],
				'incremento_ventas_anio_ant'	=>$r["INCREMENTO_VENTAS_ANIO_ANT"],
				'total_zona'					=>$r["TOTAL_ZONA"],
				'promedio_venta_zona'			=>$r["PROMEDIO_VENTA_ZONA"],
				'cantidad_televendedores'		=>$r["CANTIDAD_TELEVENDEDORES"],
				'promedio_ventas_tel'			=>$r["PROMEDIO_VENTAS_TEL"],
				'devoluciones'					=>$r["DEVOLUCIONES"],
				'participacion_devolucion'		=>$r["PARTICIPACION_DEVOLUCION"],
				'var_valor_presupuesto'			=>$r["VAR_VALOR_PRESUPUESTO"],
				'var_valor_venta'				=>$r["VAR_VALOR_VENTA"],
				'var_cumplimiento'				=>$r["VAR_CUMPLIMIENTO"],
				'var_ventas_anio_ant'			=>$r["VAR_VENTAS_ANIO_ANT"],
				'var_total_zonas'				=>$r["VAR_TOTAL_ZONAS"],
				'var_prom_venta_zonas'			=>$r["VAR_PROM_VENTA_ZONAS"],
				'var_total_televendores'		=>$r["VAR_TOTAL_TELEVENDEDORES"],
				'var_prom_ventas_tel'			=>$r["VAR_PROM_VENTAS_TEL"],
				'var_valor_devoluciones'		=>$r["VAR_VALOR_DEVOLUCION"],
				'var_participacion_dev'			=>$r["VAR_PARTICIPACION_DEV"],
				//IMPACTOS
				'cantidad_clientes_panel'			=>$r["CANTIDAD_CLIENTES_PANEL"],
				'cantidad_clientes_impactado'		=>$r["CANTIDAD_CLIENTES_IMPACTADO"],
				'cant_clientes_sin_impacto'			=>$r["CANT_CLIENTES_SIN_IMPACTO"],
				'pcj_clientes_impactados'			=>$r["PCJ_CLIENTES_IMPACTADOS"],
				'var_cantidad_clientes_panel'   	=>$r["VAR_CANT_CLIENTES_PANEL"],
				'var_cantidad_clientes_impactados'  =>$r["VAR_CANT_CLIENTES_IMPACTADOS"],
				'var_cant_clientes_sin_impactos'   	=>$r["VAR_CANT_CLIENTES_SIN_IMPACTO"],
				'var_pcj_clientes_impactados'		=>$r["VAR_PCJ_CLIENTES_IMPACTADOS"],
				//FIDELIZADOS
				'venta_clientes_fidelizados'		=>$r["VENTA_CLI_FIDELIZADOS"],
				'cant_clientes_fidelizados'			=>$r["CANT_CLI_FIDELIZADOS"],
				'prom_venta_clientes_fidelizados'	=>$r["PROM_VENTA_CLI_FIDELIZADOS"],
				'participacion_fidelizados'			=>$r["PARTICIPACION_FIDELIZADOS"],
				'crecimiento_clientes_fidelizados'	=>$r["CRECIMIENTO_CLI_FIDELIZADOS"],
				//CLIENTES NUEVOS 
				'cant_cli_nuevos'					=>$r["CANT_CLI_NUEVOS"],
				'venta_cli_nuevos'					=>$r["VENTA_CLI_NUEVOS"],
				'prom_venta_cli_nuevos'				=>$r["PROM_VENTA_CLI_NUEVOS"],
				'part_venta_cli_nuevos'				=>$r["PART_VENTA_CLI_NUEVOS"],
				/*					
				    TOTAL_CLI_CONTACTADOS,
					TOTAL_CLI_GESTIONADOS,
					TOTAL_CLI_PROG,
					COBERTURA_CLI_VISITAS,*/
				//VISITAS
				'total_cli_contactados'				=>$r["TOTAL_CLI_CONTACTADOS"],
				'total_cli_gestionados'				=>$r["TOTAL_CLI_GESTIONADOS"],
				'total_cli_prog'					=>$r["TOTAL_CLI_PROG"],
				'cobertura_cli_visitas'				=>$r["COBERTURA_CLI_VISITAS"],
				//FRECUENCAS
				'frec_visita_cli'					=>$r["FREC_VISITA_CLI"],
				'prom_visita_ejecutivo'				=>$r["PROM_VISITA_EJECUTIVO"],
				'total_visitas_prog'				=>$r["TOTAL_VISITAS_PROG"],
				'pcj_cump_prog'						=>$r["PCJ_CUMP_PROG"],
				//presupuesto
				'cli_con_presupuesto'				=>$r["CLI_CON_PRESUPUESTO"],
				'cli_pp_venta'						=>$r["CLI_PP_VENTA"],
				'cli_sin_ventas'					=>$r["CLI_SIN_VENTAS"],
				'cli_sin_pp'						=>$r["CLI_SIN_PP"],
				'cli_sin_pp_venta'					=>$r["CLI_SIN_PP_VENTA"],
				'cli_sin_pp_sin_venta'				=>$r["CLI_SIN_PP_SIN_VENTA"],
				'cli_pp_no_venta'					=>$r["CLI_PP_NO_VENTA"],
				'valor_pp_sin_venta'				=>$r["VALOR_PP_SIN_VENTA"],
				//PARETOS
				'valor_cli_paretos'					=>$r["VALOR_CLI_PARETOS"],
				'cant_cli_paretos'					=>$r["CANT_CLI_PARETOS"],
				'prom_venta_cli_pareto'				=>$r["PROM_VENTA_CLI_PARETOS"],
				'cant_part_grp'						=>$r["CANT_PART_GRP_ART"],
				'vlr_part_grp_art'					=>$r["VLR_PART_GRP_ART"],
				//REFERENCIAS
				'cant_ref_facturas'					=>$r["CANT_REF_FACTURADAS"],
				'cant_und_facturas'					=>$r["CANT_UND_REF_FACTURADAS"],
				'prom_ref_fact'						=>$r["PROM_REF_FACT"],
				'cant_ref_hacen_50'					=>$r["CANT_REF_HACEN_50"],
				//televentas
				'valor_venta_tel'					=>$r["VALOR_VENTA_TEL"],
				'cant_televendedores'				=>$r["CANT_TELEVENDEDORES"],
				'part_venta_tel'					=>$r["PART_VENTA_TEL"],
				'venta_por_tele'					=>$r["VENTA_POR_TELE"],
				'cump_prog_tel'						=>$r["CUMP_PROG_TEL"],
				'cump_prog_tel_c'					=>$r["CUMP_PROG_TEL_C"],
				'cobertura_panel_tel'				=>$r["COBERTURA_PANEL_TEL"],
				'prom_tiempo_aire_tel'				=>$r["PROM_TIEMPO_AIRE"],
				'prom_pedidos_tel'					=>$r["PROM_PEDIDOS_TEL"],
				//transferencista
				'venta_transfer'					=>$r["VENTA_TRANSFER"],
				'cant_transfer'						=>$r["CANT_TRANSFER"],
				'part_venta_tra'					=>$r["PART_VENTA_TRA"],
				'venta_por_tra'						=>$r["VENTA_POR_TRA"],
				'cump_prog_tra'						=>$r["CUMP_PROG_TRA"],
				'cobertura_panel_tra'				=>$r["COBERTURA_PANEL_TRA"],
				'prom_tiempo_aire_tra'				=>$r["PROM_TIEMPO_AIRE_TRA"],
				//canal web 
				'presupuesto_total_cw'				=>$r["PRESUPUESTO_TOTAL_CW"],
				'total_venta_cw'					=>$r["TOTAL_VENTA_CW"],
				'cumplimiento_cw'					=>$r["CUMPLIMIENTO_CW"],
				'incremento_cw'						=>$r["INCREMENTO_CW"],
				//clientes
				'presupuesto_cw_cli'				=>$r["PRESUPUESTO_CW_CLI"],
				'total_venta_cw_cli'				=>$r["TOTAL_VENTA_CW_CLI"],
				'cump_ppt_cw_cli'					=>$r["CUMP_PPT_CW_CLI"],
				'incremento_cw_cli'					=>$r["INCREMENTO_CW_CLI"],
				//transferencista
				'presupuesto_cw_tra'				=>$r["PRESUPUESTO_CW_TRA"],
				'total_venta_cw_tra'				=>$r["TOTAL_VENTA_CW_TRA"],
				'cump_ppt_cw_tra'					=>$r["CUMP_PPT_CW_TRA"],
				'incremento_cw_tra'					=>$r["INCREMENTO_CW_TRA"],
				//
				'cant_cli_venta_pw'					=>$r["CANT_CLI_VENTA_PW"],
				'part_cwc_venta_total'				=>$r["PART_CWC_VENTA_TOTAL"],
				'prom_ven_cli_cw'					=>$r["PROM_VEN_CLI_CW"],
				'part_cwc_venta_cw'					=>$r["PART_CWC_VENTA_CW"],
				'cant_tra_venta_pw'					=>$r["CANT_TRA_VENTA_PW"],
				'part_cwt_venta_total'				=>$r["PART_CWT_VENTA_TOTAL"],
				'prom_ven_tra_cw'					=>$r["PROM_VEN_TRA_CW"],
				'part_cwt_venta_cw'					=>$r["PART_CWT_VENTA_CW"],
				//rango de ventas
				'venta_100'							=>$r["VENTA_100"],
				'venta_50_99_9'						=>$r["VENTA_50_99_9"],
				'venta_30_49_9'						=>$r["VENTA_30_49_9"],
				'venta_20_29_9'						=>$r["VENTA_20_29_9"],
				'venta_15_19_9'						=>$r["VENTA_15_19_9"],
				'venta_10_14_9'						=>$r["VENTA_10_14_9"],
				'venta_5_9_9'						=>$r["VENTA_5_9_9"],
				'venta_2_4_9'						=>$r["VENTA_2_4_9"],
				'venta_1_1_9'						=>$r["VENTA_1_1_9"],
				'venta_05_0_99'						=>$r["VENTA_05_0_99"],
				'venta_m_05'						=>$r["VENTA_M_05"],
				'venta_0'							=>$r["VENTA_0"],
				'venta_m_0'							=>$r["VENTA_M_0"],
				//acuerdos comerciales
				'vlr_acuerdos'						=>$r["ACUERDOS_COMERCIALES_ANIO"],
				'cant_acuerdos'						=>$r["CANT_CLIENTES_ACUERDOS"],
				'promedio_acuerdos'					=>$r["VALOR_PROMEDIO_MES_ACUERDO"],
				'part_acuerdos'						=>$r["PART_ACUERDOS_PROM_VEN"],
			);
			
		}//wile
		
		echo json_encode($datos);
		
	break;
	case "I_DATA_SAP":
	
	try{
		
		$oficina=$_POST["oficina"];

		$delete =mssql_query("delete from T_FACTURACION_SAP 
					  		WHERE 	MONTH(fecha_documento)	   = MONTH(getdate()) 
					  		AND 	YEAR(fecha_documento)	   = YEAR(getdate())
							AND 	DAY(fecha_documento)	   = DAY(getdate())
							AND     substring(zona_ventas,1,2) = '".substr($oficina,0,2)."'");


		$sql="select 
				b.fkart as tipo_documento,
				ltrim(b.vbeln,'0') as numero_documento,
				b.erdat as fecha_documento,
				a.VKBUR as oficina_documento,
				a.werks as centro_documento,
				a.vkorg_auft as org_documento,
				ltrim(a.aubel,'0') as numero_pedido,
				c.auart as clase_pedido,
				c.bname as usuario_pedido,
				ltrim(a.matnr,'0') as material_codigo,
				a.matkl as grupo_articulo,
				a.fklmg as cantidad,
				b.bzirk as zona_ventas,
				sum( (((case when b.fkart like 'ZN%' then  a.netwr*-1 else a.netwr end)*100))) as valor_neto,	
				ltrim(d.kunnr,'0') as codigo_cliente,
				a.kvgr1 as grupo_cliente,
				ltrim(v.kunn2,'0') as codigo_ven,
				ltrim(t.kunn2,'0') as codigo_tel,
				e.pltyp as lista_cliente	 
			from vbrp as a 
			inner join vbrk as b on a.mandt = b.mandt and a.vbeln = b.vbeln and (b.fkart like 'ZN%' or b.fkart like 'ZF%')
			inner join kna1 as d on d.kunnr = b.kunag
			left  join knvp as v on v.kunnr = d.kunnr and v.parvw = 'VE' and v.vkorg = a.vkorg_auft and v.vtweg = 10
			left  join knvp as t on t.kunnr = d.kunnr and t.parvw = 'ZT' and t.vkorg = a.vkorg_auft and t.vtweg = 10
			left  join vbak as c on c.mandt = a.mandt and c.vbeln = a.aubel
			left  join knvv as e on e.kunnr = d.kunnr and e.vkorg = a.vkorg_auft and e.vtweg = 10
			where 
				YEAR(b.erdat)		= YEAR(CURRENT_TIMESTAMP)
				AND MONTH(b.erdat)	= MONTH(CURRENT_TIMESTAMP)
				AND EXTRACT(DAY  FROM b.erdat)	= EXTRACT(DAY FROM CURRENT_TIMESTAMP) 
				AND (b.fkart like 'ZN%' or b.fkart like 'ZF%')
				AND  SUBSTRING(b.bzirk,1,2) = '".substr($oficina,0,2)."'
				AND  a.vkorg_auft= '".substr($oficina,0,1).'000'."'

		GROUP BY 
				b.fkart,
				ltrim(b.vbeln,'0'),
				b.erdat ,
				a.VKBUR ,
				a.werks ,
				a.vkorg_auft ,
				ltrim(a.aubel,'0') ,
				c.auart ,
				c.bname ,
				ltrim(a.matnr,'0') ,
				a.matkl ,
				a.fklmg ,
				b.bzirk ,
				ltrim(d.kunnr,'0') ,
				a.kvgr1 ,
				ltrim(v.kunn2,'0') ,
				ltrim(t.kunn2,'0'),
				e.pltyp
						";

		$r=generarArrayHana($sql );

		// while($reg=mssql_fetch_array($r)){
		foreach($r as $REG){

			$insert ="
			insert into t_facturacion_sap(
						tipo_documento,
						numero_documento,
						fecha_documento,
						oficina_documento,
						centro_documento,
						organizacion_documento,
						numero_pedido,
						clase_pedido,
						usuario_pedido,
						material_codigo,
						material_grupo_articulo,
						cantidad ,
						zona_ventas,
						valor_neto,	
						codigo_cliente,
						grupo_cliente,
						codigo_vendedor,
						codigo_televendedor,
						lista_cliente
					) ";
			$insert.=" values(
						'".$REG['TIPO_DOCUMENTO']."',
						'".(int)$REG['NUMERO_DOCUMENTO']."',
						'".$REG['FECHA_DOCUMENTO']."',
						'".(int)$REG['OFICINA_DOCUMENTO']."',
						'".$REG['CENTRO_DOCUMENTO']."',
						'".(int)$REG['ORG_DOCUMENTO']."',
						'".$REG['NUMERO_PEDIDO']."',
						'".$REG['CLASE_PEDIDO']."',
						'',
						'".$REG['MATERIAL_CODIGO']."',
						'".$REG['GRUPO_ARTICULO']."',
						'".(int)$REG['CANTIDAD']."',
						'".$REG['ZONA_VENTAS']."',
						'".$REG['VALOR_NETO']."',
						'".$REG['CODIGO_CLIENTE']."',
						'".$REG['GRUPO_CLIENTE']."',
						'".$REG['CODIGO_VEN']."',
						'".$REG['CODIGO_TEL']."',
						'".(int)$REG['LISTA_CLIENTE']."'

					)";

			$exe = mssql_query($insert);
	
		}		

		echo  json_encode(array(
			'ok'=>true,
			'mensaje'=>'se insertaron '.count($r)
		));			
	}catch(Exception $e){
		echo  json_encode(
		array(
			'ok'=>false,
			'mensaje'=>$e->getMessage()
		));
	}

	break;
		
	case "G_SP_IND_VENTAS":
		$oficina =$_POST["oficina"];
		$mes= date("m");
		$ano= date("Y");
		
		$sp= mssql_init('SP_INDICADORES_VENTAS');
			 mssql_bind($sp, '@ANIO', $ano, SQLINT4, false, false);
			 mssql_bind($sp, '@MES', $mes, SQLINT4, false, false);
			 mssql_bind($sp, '@OFICINA', $oficina, SQLVARCHAR, false, false);
		
	   $r   = mssql_execute($sp);
		
		if($r){
			echo  json_encode(array(
				'ok'=>true,
				'mensaje'=>'Se ejecuto correctamente el registro'
			));
		}else{
			echo  json_encode(array(
				'ok'=>false,
				'mensaje'=>'Error al ejecutar el procedimiento'
			));
		}
	break;
	case "S_DATA_SAP":
		ini_set('memory_limit', '9999M'); // O el valor que necesites
		try{
		
			$oficina = $_POST["oficina"];
			$mes = $_POST["mes"];
			$anio = $_POST["ano"];
			$ano_actual = date("Y");
			$mes_actual = date("m");
			$org = substr($oficina, 0, 1) . '000';
			$mes_ant = $mes == 1 ? 12 : $mes - 1;
			$anio_ant = $anio-1;
			
			//calculo de la fecha inicial y final 
			$mes_fecha = $mes<10?'0'.$mes:$mes;
			
			$fecha_final =date('Y-m-d', strtotime("last day of $anio-$mes_fecha-01"));

			//calculo fecha año anterior
			$fecha_final_ant = date('Y-m-d', strtotime("last day of $anio_ant-$mes_fecha-01"));
			
			//fecha inicial para la fecha final del año seleccionado 
			$timestamp_selected = strtotime($fecha_final);
			$timestamp_selected_ant = strtotime($fecha_final_ant);

			// Obtener el mes y el año
			$mes_selected = (int)date("m", $timestamp_selected); // Mes con dos dígitos
			$anio_selected = (int)date("Y", $timestamp_selected); // Año con cuatro dígitos

			$mes_selected_ant = (int)date("m", $timestamp_selected); // Mes con dos dígitos
			$anio_selected_ant = (int)date("Y", $timestamp_selected_ant); // Año con cuatro dígitos
		
			//calculo el mes inicial
			$mes_inicial= $mes_selected;

			if($mes_selected==1 || $mes_selected==2){
				if($mes_selected==2){
					$mes_inicial=12;
				}
				if($mes_selected==1){
					$mes_inicial=11;
				}
			}else{
				$mes_inicial= $mes_ant-1;
			}

			$mes_inicial = $mes_inicial<10 ?'0'.$mes_inicial:$mes_inicial;
			//calculo del año inicial
			$anio_inicial =$mes ==  1 || $mes==2? $anio-1 :$anio;
			$dia_inicial ='01';

			$fecha_inicial =$anio_inicial.'-'.$mes_inicial.'-'.$dia_inicial;

			//calculo fecha inicial año pasado
			$anio_inicial_ant =$anio_ant;
			$mes_inicial_ant=$mes_ant-1;
			$mes_inicial_ant = $mes_inicial_ant<10 ?'0'.$mes_inicial_ant:$mes_inicial_ant;


			if( $mes_selected_ant==1 || $mes_selected_ant==2 ){

				$anio_inicial_ant =$anio_ant-1;

				if($mes_selected_ant==2){
					$mes_inicial_ant=12;
				}
				if($mes_selected_ant==1){
					$mes_inicial_ant=11;
				}
			}
			$fecha_inicial_ant =$anio_inicial_ant.'-'.$mes_inicial_ant.'-'.$dia_inicial;
			/*
			echo  json_encode(array(
				'fecha_final'=>$fecha_final,
				'fecha_final_ant'=>$fecha_final_ant,
				'fecha_inicial_ant'=>$fecha_inicial_ant,
				'fecha_inicial'=>$fecha_inicial
			));
			return ;*/



			$sql = "SELECT 
            b.fkart AS tipo_documento,
            LTRIM(b.vbeln, '0') AS numero_documento,
            b.erdat AS fecha_documento,
            a.VKBUR AS oficina_documento,
            a.werks AS centro_documento,
            a.vkorg_auft AS org_documento,
            LTRIM(a.aubel, '0') AS numero_pedido,
            c.auart AS clase_pedido,
            c.bname AS usuario_pedido,
            LTRIM(a.matnr, '0') AS material_codigo,
            a.matkl AS grupo_articulo,
            a.fklmg AS cantidad,
            b.bzirk AS zona_ventas,
            SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto,    
            LTRIM(d.kunnr, '0') AS codigo_cliente,
            a.kvgr1 AS grupo_cliente,
            LTRIM(v.kunn2, '0') AS codigo_ven,
            LTRIM(t.kunn2, '0') AS codigo_tel,
            e.pltyp AS lista_cliente  ,
			MONTH(b.erdat) as mes,
			YEAR(b.erdat) as anio  ,
			CASE WHEN b.fkart LIKE 'ZN%' THEN 2 ELSE 1 END  AS SW
        FROM vbrp AS a 
        INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
        INNER JOIN kna1 AS d ON d.kunnr = b.kunag
        LEFT JOIN knvp AS v ON v.kunnr = d.kunnr AND v.parvw = 'VE' AND v.vkorg = a.vkorg_auft AND v.vtweg = 10
        LEFT JOIN knvp AS t ON t.kunnr = d.kunnr AND t.parvw = 'ZT' AND t.vkorg = a.vkorg_auft AND t.vtweg = 10
        LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
        LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
        WHERE 
			b.erdat BETWEEN cast('$fecha_inicial' as date) AND cast('$fecha_final' as date)
            AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
			AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
            AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
        GROUP BY 
            b.fkart,
            LTRIM(b.vbeln, '0'),
            b.erdat,
            a.VKBUR,
            a.werks,
            a.vkorg_auft,
            LTRIM(a.aubel, '0'),
            c.auart,
            c.bname,
            LTRIM(a.matnr, '0'),
            a.matkl,
            a.fklmg,
            b.bzirk,
            LTRIM(d.kunnr, '0'),
            a.kvgr1,
            LTRIM(v.kunn2, '0'),
            LTRIM(t.kunn2, '0'),
            e.pltyp,
			MONTH(b.erdat) ,
			YEAR(b.erdat)       ;";

			$ventas=generarArrayHana($sql );	

			$sql="
				select distinct
				 t.codigo_sap,
				 month(t.fecha_creacion) as mes
				from t_terceros t
				inner join t_terceros_organizacion o on o.codigo_sap =t.codigo_sap and o.canal_distribucion='10' and o.oficina_ventas ='$oficina'
				where  t.fecha_creacion>= cast('$fecha_inicial' as date) and  t.fecha_creacion <=cast('$fecha_final' as date) 
			";

			$clientes_nuevos = GenerarArray($sql ,'');	
			
	
			 // PRESUPUESTO ANIO ACTUAL 
			 $sql_presupuesto="
			 select 
			 s.anio,
			 s.mes,
			 s.zona_ventas,
			 s.organizacion_ventas,
			 cast(cast(s.anio as varchar)+'-'+cast(s.mes as varchar)+'-01' as date) as fecha ,
			 sum(s.VALOR_PRESUPUESTO) as presupuesto
			 into #t_presupuesto_venta
			 from t_presupuesto_venta s 
			 where
			 s.zona_ventas like '".substr($oficina, 0, 2)."%' and 
			 s.organizacion_ventas ='".$org."' 
			 group by
			 cast(cast(s.anio as varchar)+'-'+cast(s.mes as varchar)+'-01' as date),
			 s.zona_ventas,
			 s.mes,
			 s.organizacion_ventas,
			 s.anio;
 
 
			 select 
			 	 p.anio,
				 p.mes,
				sum(p.presupuesto) as presupuesto
				from #t_presupuesto_venta p 
				where
				cast(p.fecha as date) >= cast('" . $fecha_inicial. "' as date)	and
				cast(p.fecha as date)<= cast('" . $fecha_final. "' as date)	and
				p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
				p.organizacion_ventas ='".$org."'   
				group by
				p.mes,
				p.anio
			";	
 
			$presupuesto= GenerarArray($sql_presupuesto,'' );
		

			//VALOR VENTA AÑO PASADO 
			$sql = "SELECT 
						MONTH(b.erdat)  as mes,
						SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
					FROM vbrp AS a 
					INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
					INNER JOIN kna1 AS d ON d.kunnr = b.kunag
					LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
					LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
					WHERE 
					b.erdat BETWEEN cast('$fecha_inicial_ant' as date) AND cast('$fecha_final_ant' as date)
					AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
					AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
					AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
       				GROUP BY 
					MONTH(b.erdat) 
			       ;";	
			$ventas_anio_ant=generarArrayHana($sql );
			

			//VISITAS 
			$visitas=GenerarArray("
						SELECT 
						V.CODIGO_SAP_CLI as codigo,
						MONTH(V.FECHA_VISITA) AS mes,
						YEAR(V.FECHA_VISITA) AS anio,
						V.ESTADO_VISITA as estado
						FROM T_VISITAS_VENDEDOR V
						INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=V.CODIGO_SAP_CLI 
						INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP=T.CODIGO_SAP AND O.CANAL_DISTRIBUCION='10'
						WHERE O.OFICINA_VENTAS='$oficina'
						and cast(v.fecha_visita as date)>= cast('" . $fecha_inicial. "' as date) and
							cast(v.fecha_visita as date)<= cast('" . $fecha_final. "' as date) ",'');	
			
		

			 $resultado = [];
			 $fechaInicio = new DateTime($fecha_inicial);
			 $fechaFin = new DateTime($fecha_final);
			 $fechaFin->modify('first day of next month'); // Para incluir el mes final
		 
			 while ($fechaInicio < $fechaFin) {
				 $anio = $fechaInicio->format('Y'); // Obtener el año
				 $mes = $fechaInicio->format('m'); // Obtener el mes (2 dígitos)
				 $resultado[] = $anio . $mes; // Concatenar y agregar al resultado
		 
				 // Incrementar un mes
				 $fechaInicio->modify('first day of next month');
			 }

			 $resultado = "'" . implode("','", $resultado) . "'";


			$sql_panel ="
			    select distinct
					z.mes,
					z.organizacion,
					z.oficina,
					z.zona,
					z.valor,
					count(c.bzirk) as panel,
					SUBSTRING(z.mes, 5, 2) as mes_real,
					SUBSTRING(z.mes, 1, 4) AS anio,
					CAST(SUBSTRING(z.mes, 1, 4) || '-' || SUBSTRING(z.mes, 5, 2) || '-01' AS DATE)  as fecha
				from zbi_pptoventas z 
				inner join knvv as c on c.bzirk = z.zona
				
				where 
					--z.mes ='202409' and 
					--CAST(SUBSTRING(TRIM(z.mes), 1, 4) || '-' || SUBSTRING(TRIM(z.mes), 5, 2) || '-01' AS DATE) >= CAST('$fecha_inicial' AS DATE) AND 
					--CAST(SUBSTRING(TRIM(z.mes), 1, 4) || '-' || SUBSTRING(TRIM(z.mes), 5, 2) || '-01' AS DATE) <= CAST('$fecha_final'   AS DATE) AND
					z.mes in($resultado) and
					z.oficina='$oficina' and 
					z.tipo_ppto = '20' 
				group by 
					z.mes,
					z.organizacion,
					z.oficina,
					z.zona,
					z.valor
			";
		
			
			$datos_fijos =generarArrayHana($sql_panel,'');


			///DATOS DE VISITAS 
            $sql ="
			 	select 
				t.codigo_sap,
				vis_televendedor_c = isnull((select count(*) from t_visitas_vendedor pt where  
											pt.id_usuario           = ut.id and 
											pt.codigo_sap_cli       = t.codigo_sap and
											year(pt.fecha_visita)   = " . $anio . " and
											month(pt.fecha_visita)  = " . $mes . "  and
											isnull(pt.estado_visita,'') = 'C'),0),
				vis_vendedor_c     = isnull((select count(*) from t_visitas_vendedor pv where
											pv.id_usuario           = uv.id  and 
											pv.codigo_sap_cli       = t.codigo_sap and
											year(pv.fecha_visita)   = " . $anio . " and
											month(pv.fecha_visita)  = " . $mes . " and
											isnull(pv.estado_visita,'') = 'C'),0)

				from t_terceros t 
				inner join t_terceros_organizacion o on o.codigo_sap =t.codigo_sap 
				and o.canal_distribucion='10'
				and o.oficina_ventas ='$oficina'
				--vendedor
				left  join t_terceros tv WITH (NOLOCK)  on tv.codigo_sap = o.codigo_vendedor 
				left  join t_usuarios uv on uv.codigo_sap = tv.codigo_sap and uv.roles_id=14 and uv.estado = 'A'
				--televendedor
				left  join t_terceros tt WITH (NOLOCK) on tt.codigo_sap = o.codigo_televendedor
				left  join t_usuarios ut on ut.codigo_sap = tt.codigo_sap and ut.roles_id=12 and ut.estado = 'A'
			";
			
			//*************************************************************************************** */
			/**************************************************************************************** */

			 $ac_clientes_nuevos_actual =GenerarArray("
														select 
														t.codigo_Sap ,
														t.fecha_creacion 
														from t_terceros t 
														inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap and z.canal_distribucion='10'
														where z.oficina_ventas ='$oficina'
														and year(t.fecha_creacion)=".($anio_selected)."
														and month(t.fecha_creacion)<=$mes_selected
			 ",'');
			
			//ACUMULADOS PRESUPUESTO  Y VENTAS
			if($mes_selected==1 || $mes_selected==2){
				
				$anio_ant_ant_pre =$anio_ant-1;

				if($mes_selected==1){
					//hasta enero del mes seleccionado
					$presupuesto_ac_mes_actual=
					GenerarArray("
								select 
								p.anio,
								p.mes,
								sum(p.valor_presupuesto) as presupuesto
								from t_presupuesto_venta p 
								where
								p.anio =$anio_selected and 
								p.mes<=$mes_selected and 
								p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
								p.organizacion_ventas ='".$org."'   
								group by
								p.mes,
								p.anio	
	
					",'')	;

					$sql = "SELECT 
								MONTH(b.erdat)  as mes,

								SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
							FROM vbrp AS a 
							INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							INNER JOIN kna1 AS d ON d.kunnr = b.kunag
							LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
							LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
							WHERE 
							MONTH(b.erdat)<=$mes_selected
							AND YEAR(b.erdat)=$anio_selected
							AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
							AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
							GROUP BY 
							MONTH(b.erdat) 
						;";	
					$ventas_ac_anio_actual=generarArrayHana($sql );


					//******************************************************************************* */
					//******************************************************************************* */

					//acumulado hasta dic del año ant 
					$presupuesto_ac_mes_anterior =
					GenerarArray("
								select 
								p.anio,
								p.mes,
								sum(p.valor_presupuesto) as presupuesto
								from t_presupuesto_venta p 
								where
								p.anio =".($anio_selected-1)." and 
								p.mes<=12 and 
								p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
								p.organizacion_ventas ='".$org."'   
								group by
								p.mes,
								p.anio	
	
					",'')	;	
					//
					$sql = "SELECT 
								YEAR(b.erdat)  as anio,
								MONTH(b.erdat)  as mes,
								SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
							FROM vbrp AS a 
							INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							INNER JOIN kna1 AS d ON d.kunnr = b.kunag
							LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
							LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
							WHERE 
							MONTH(b.erdat)<=12
							AND YEAR(b.erdat)=".($anio_selected-1)."
							AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
							AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
							GROUP BY 
							MONTH(b.erdat) ,
							YEAR(b.erdat) 
						;";	
					$ventas_ac_anio_anterior=generarArrayHana($sql );


					//*************************************************** */
					//*************************************************** */

					$presupuesto_ac_mes_anterior_ant =
					GenerarArray("
								select 
								p.anio,
								p.mes,
								sum(p.valor_presupuesto) as presupuesto
								from t_presupuesto_venta p 
								where
								p.anio =".($anio_selected-2)." and 
								p.mes<=12 and 
								p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
								p.organizacion_ventas ='".$org."'   
								group by
								p.mes,
								p.anio	
	
					",'')	;	

					$sql = "SELECT 
								MONTH(b.erdat)  as mes,
								SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
							FROM vbrp AS a 
							INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							INNER JOIN kna1 AS d ON d.kunnr = b.kunag
							LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
							LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
							WHERE 
							MONTH(b.erdat)<=12
							AND YEAR(b.erdat)=".($anio_selected-2)."
							AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
							AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
							GROUP BY 
							MONTH(b.erdat) 
						;";	
					$ventas_ac_anio_aanterior_ant=generarArrayHana($sql );	
					
					//********************************************************** */
					//********************************************************** */
					//CLIENTES  NUEVOS ACUMULADOS 
					$ac_clientes_nuevos_anterior =GenerarArray("
						select 
						 t.codigo_Sap ,
						 t.fecha_creacion 
						from t_terceros t 
						inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap and z.canal_distribucion='10'
						where z.oficina_ventas ='$oficina'
						and year(t.fecha_creacion)=".($anio_selected-1)."
						and month(t.fecha_creacion)<=$mes_selected
					",'');
					$ac_clientes_nuevos_anterior_ant =GenerarArray("
						select 
						 t.codigo_Sap ,
						 t.fecha_creacion 
						from t_terceros t 
						inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap  and z.canal_distribucion='10'
						where z.oficina_ventas ='$oficina'
						and year(t.fecha_creacion)=".($anio_selected-2)."
						and month(t.fecha_creacion)<=$mes_selected
					",'');

				}


				if($mes_selected==2){

					$presupuesto_ac_mes_actual=
					GenerarArray("
								select 
								p.anio,
								p.mes,
								sum(p.valor_presupuesto) as presupuesto
								from t_presupuesto_venta p 
								where
								p.anio =$anio_selected and 
								p.mes<=$mes_selected and 
								p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
								p.organizacion_ventas ='".$org."'   
								group by
								p.mes,
								p.anio	
	
					",'')	;
					$sql = "SELECT 
								MONTH(b.erdat)  as mes,
								SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
							FROM vbrp AS a 
							INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							INNER JOIN kna1 AS d ON d.kunnr = b.kunag
							LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
							LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
							WHERE 
							MONTH(b.erdat)<=$mes_selected
							AND YEAR(b.erdat)=$anio_selected
							AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
							AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
							GROUP BY 
							MONTH(b.erdat) 
						;";	
					$ventas_ac_anio_actual=generarArrayHana($sql );

					//********************************************************************* */
					//********************************************************************* */

					$presupuesto_ac_mes_anterior =
					GenerarArray("
								select 
								p.anio,
								p.mes,
								sum(p.valor_presupuesto) as presupuesto
								from t_presupuesto_venta p 
								where
								p.anio =$anio_selected and 
								p.mes<=".($mes_selected-1)." and 
								p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
								p.organizacion_ventas ='".$org."'   
								group by
								p.mes,
								p.anio	
	
					",'')	;

					$sql = "SELECT 
								YEAR(b.erdat)  as anio,
								MONTH(b.erdat)  as mes,
								SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
							FROM vbrp AS a 
							INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							INNER JOIN kna1 AS d ON d.kunnr = b.kunag
							LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
							LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
							WHERE 
							MONTH(b.erdat)<=".($mes_selected-1)."
							AND YEAR(b.erdat)=".($anio_selected)."
							AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
							AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
							GROUP BY 
							MONTH(b.erdat) ,
							YEAR(b.erdat) 
						;";	
					$ventas_ac_anio_anterior=generarArrayHana($sql );

					//************************************************************************ */
					//************************************************************************ */

					$presupuesto_ac_mes_anterior_ant =
					GenerarArray("
								select 
								p.anio,
								p.mes,
								sum(p.valor_presupuesto) as presupuesto
								from t_presupuesto_venta p 
								where
								p.anio =".($anio_selected-1)." and 
								p.mes<=".($mes_selected-1)." and 
								p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
								p.organizacion_ventas ='".$org."'   
								group by
								p.mes,
								p.anio	
	
					",'')	;
					$sql = "SELECT 
								MONTH(b.erdat)  as mes,
								SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
							FROM vbrp AS a 
							INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							INNER JOIN kna1 AS d ON d.kunnr = b.kunag
							LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
							LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
							WHERE 
							MONTH(b.erdat)<=".($mes_selected-1)."
							AND YEAR(b.erdat)=".($anio_selected-1)."
							AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
							AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
							AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
							GROUP BY 
							MONTH(b.erdat) 
						;";	
					$ventas_ac_anio_aanterior_ant=generarArrayHana($sql );
					
					//************************************************************** */
					//************************************************************** */
					//clientes nuevos acumulados 
					//CLIENTES  NUEVOS ACUMULADOS 


					$ac_clientes_nuevos_anterior =GenerarArray("
						select 
						 t.codigo_Sap ,
						 t.fecha_creacion 
						from t_terceros t 
						inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap and z.canal_distribucion='10'
						where z.oficina_ventas ='$oficina'
						and year(t.fecha_creacion)=".($anio_selected)."
						and month(t.fecha_creacion)<=".($mes_selected-1)."
					",'');

					$ac_clientes_nuevos_anterior_ant =GenerarArray("
						select 
						 t.codigo_Sap ,
						 t.fecha_creacion 
						from t_terceros t 
						inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap and z.canal_distribucion='10'
						where z.oficina_ventas ='$oficina'
						and year(t.fecha_creacion)=".($anio_selected-1)."
						and month(t.fecha_creacion)<=".($mes_selected-1)."
					",'');

				}

			}else{

				$presupuesto_ac_mes_actual=
				GenerarArray("
							select 
							p.anio,
							p.mes,
							sum(p.valor_presupuesto) as presupuesto
							from t_presupuesto_venta p 
							where
							p.anio =$anio_selected and 
							p.mes<=$mes_selected and 
							p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
							p.organizacion_ventas ='".$org."'   
							group by
							p.mes,
							p.anio	

				",'')	;
				$sql = "SELECT 
							MONTH(b.erdat)  as mes,
							SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
						FROM vbrp AS a 
						INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
						INNER JOIN kna1 AS d ON d.kunnr = b.kunag
						LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
						LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
						WHERE 
						MONTH(b.erdat)<=$mes_selected
						AND YEAR(b.erdat)=$anio_selected
						AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
						AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
						AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
						GROUP BY 
						MONTH(b.erdat) 
					;";	
				$ventas_ac_anio_actual=generarArrayHana($sql );

				//********************************************************** */
				//********************************************************** */

				$presupuesto_ac_mes_anterior =
				GenerarArray("
							select 
							p.anio,
							p.mes,
							sum(p.valor_presupuesto) as presupuesto
							from t_presupuesto_venta p 
							where
							p.anio =$anio_selected and 
							p.mes<=".($mes_selected-1)." and 
							p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
							p.organizacion_ventas ='".$org."'   
							group by
							p.mes,
							p.anio	

				",'')	;
				$sql = "SELECT 
							YEAR(b.erdat)  as anio,
							MONTH(b.erdat)  as mes,
							SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
						FROM vbrp AS a 
						INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
						INNER JOIN kna1 AS d ON d.kunnr = b.kunag
						LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
						LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
						WHERE 
						MONTH(b.erdat)<=".($mes_selected-1)."
						AND YEAR(b.erdat)=".($anio_selected)."
						AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
						AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
						AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
						GROUP BY 
						MONTH(b.erdat) ,
						YEAR(b.erdat) 
					;";	
				$ventas_ac_anio_anterior=generarArrayHana($sql );

				//******************************************************************************* */
				//******************************************************************************* */

				$presupuesto_ac_mes_anterior_ant =
				GenerarArray("
							select 
							p.anio,
							p.mes,
							sum(p.valor_presupuesto) as presupuesto
							from t_presupuesto_venta p 
							where
							p.anio = $anio_selected and 
							p.mes<=".($mes_selected-2)." and 
							p.zona_ventas like '".substr($oficina, 0, 2)."%' and 
							p.organizacion_ventas ='".$org."'   
							group by
							p.mes,
							p.anio	

				",'')	;	
				$sql = "SELECT 
							MONTH(b.erdat)  as mes,
							SUM(CASE WHEN b.fkart LIKE 'ZN%' THEN a.netwr * -1 ELSE a.netwr END * 100) AS valor_neto
						FROM vbrp AS a 
						INNER JOIN vbrk AS b ON a.mandt = b.mandt AND a.vbeln = b.vbeln AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
						INNER JOIN kna1 AS d ON d.kunnr = b.kunag
						LEFT JOIN vbak AS c ON c.mandt = a.mandt AND c.vbeln = a.aubel
						LEFT JOIN knvv AS e ON e.kunnr = d.kunnr AND e.vkorg = a.vkorg_auft AND e.vtweg = 10
						WHERE 
						MONTH(b.erdat)<=".($mes_selected-2)."
						AND YEAR(b.erdat)=".($anio_selected)."
						AND (b.fkart LIKE 'ZN%' OR b.fkart LIKE 'ZF%')
						AND b.bzirk  LIKE '".substr($oficina, 0, 2)."%'
						AND a.vkorg_auft = '".substr($oficina, 0, 1).'000'."' 
						GROUP BY 
						MONTH(b.erdat) 
					;";	
					$ventas_ac_anio_aanterior_ant=generarArrayHana($sql );		

					//*************************************************** */
					//*************************************************** */
					//clientes nuevos acumulados 
					$ac_clientes_nuevos_anterior =GenerarArray("
						select 
						 t.codigo_Sap ,
						 t.fecha_creacion 
						from t_terceros t 
						inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap and z.canal_distribucion='10'
						where z.oficina_ventas ='$oficina'
						and year(t.fecha_creacion)=".($anio_selected)."
						and month(t.fecha_creacion)<=".($mes_selected-1)."
					",'');

					$ac_clientes_nuevos_anterior_ant =GenerarArray("
						select 
						 t.codigo_Sap ,
						 t.fecha_creacion 
						from t_terceros t 
						inner join t_terceros_organizacion z on z.codigo_sap = t.codigo_sap and z.canal_distribucion='10'
						where z.oficina_ventas ='$oficina'
						and year(t.fecha_creacion)=".($anio_selected)."
						and month(t.fecha_creacion)<=".($mes_selected-2)."
					",'');


			}

			//CLIENTES FIDELIZADOS 
			$sp     = mssql_init('P_CLIENTES_FIDELIZADOS_RESUMEN');
			mssql_bind($sp, '@ANO', mb_strtoupper($anio_selected, "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@MES', mb_strtoupper($mes_selected, "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ORGANIZACION', mb_strtoupper($org, "UTF-8"), SQLINT4, false, false);	 
			mssql_bind($sp, '@OFICINA', mb_strtoupper($oficina, "UTF-8"), SQLINT4, false, false);	 
			mssql_bind($sp, '@ZONA', substr($oficina,0,2), SQLVARCHAR, false, false);	
  			$res_sp = mssql_execute($sp);
			$arr_clientes_fidelizados_mes_actual =array();
			  while($row = mssql_fetch_array($res_sp)){ 
				$arr_clientes_fidelizados_mes_actual[]=array(
					'codigo_sap'=>$row["codigo"],
					'valor'		=>$row["valor"]
				);
			  }
			  conectar();
			  ///FIDELIZADOS AL MES ANTERIOR
			  $sp2     = mssql_init('P_CLIENTES_FIDELIZADOS_RESUMEN');
			  mssql_bind($sp2, '@ANO', mb_strtoupper($anio_ant, "UTF-8"), SQLVARCHAR, false, false);	
			  mssql_bind($sp2, '@MES', mb_strtoupper($mes_ant, "UTF-8"), SQLVARCHAR, false, false);	
			  mssql_bind($sp2, '@ORGANIZACION', mb_strtoupper($org, "UTF-8"), SQLINT4, false, false);	 
			  mssql_bind($sp2, '@OFICINA', mb_strtoupper($oficina, "UTF-8"), SQLINT4, false, false);	 
			  mssql_bind($sp2, '@ZONA', substr($oficina,0,2), SQLVARCHAR, false, false);	
			  $res_sp2 = mssql_execute($sp2);
			  $arr_clientes_fidelizados_mes_anterior =array();
				while($row = mssql_fetch_array($res_sp2)){ 
				  $arr_clientes_fidelizados_mes_anterior[]=array(
					  'codigo_sap'=>$row["codigo"],
					  'valor'		=>$row["valor"]
				  );
				}
				conectar();
			  ///FIDELIZADOS AL MES ANTERIOR AND
			  $sp3     = mssql_init('P_CLIENTES_FIDELIZADOS_RESUMEN');
			  mssql_bind($sp3, '@ANO', mb_strtoupper($anio_ant, "UTF-8"), SQLVARCHAR, false, false);	
			  mssql_bind($sp3, '@MES', mb_strtoupper($mes_ant-1, "UTF-8"), SQLVARCHAR, false, false);	
			  mssql_bind($sp3, '@ORGANIZACION', mb_strtoupper($org, "UTF-8"), SQLINT4, false, false);	 
			  mssql_bind($sp3, '@OFICINA', mb_strtoupper($oficina, "UTF-8"), SQLINT4, false, false);	 
			  mssql_bind($sp3, '@ZONA', substr($oficina,0,2), SQLVARCHAR, false, false);	
			  $res_sp3 = mssql_execute($sp3);
			  $arr_clientes_fidelizados_mes_anterior_ant=array();
				while($row = mssql_fetch_array($res_sp3)){ 
				  $arr_clientes_fidelizados_mes_anterior_ant[]=array(
					  'codigo_sap'=>$row["codigo"],
					  'valor'		=>$row["valor"]
				  );
				}
			

			//OBJETIVOS 
			$objetivos = GenerarArray('select id,codigo,descripcion,valor,categoria,anio,oficina_ventas from t_objetivos_ind_Ventas','');

			echo  json_encode(array(
				'ventas'		=>$ventas,
				'presupuesto'	=>$presupuesto,
				'ventas_anio_ant'=>$ventas_anio_ant,
				'presupuesto_ac_mes_actual'=>$presupuesto_ac_mes_actual,
				'presupuesto_ac_mes_anterior'=>$presupuesto_ac_mes_anterior,
				'presupuesto_ac_mes_anterior_ant'=>$presupuesto_ac_mes_anterior_ant,
				'ventas_ac_anio_actual'=>$ventas_ac_anio_actual,
				'ventas_ac_anio_anterior'=>$ventas_ac_anio_anterior,
				'ventas_ac_anio_aanterior_ant'=>$ventas_ac_anio_aanterior_ant,
				'datos_fijos'=>$datos_fijos,
				'clientes_nuevos'=>$clientes_nuevos,
				'arr_clientes_fidelizados_mes_actual'=>$arr_clientes_fidelizados_mes_actual,
				'arr_clientes_fidelizados_mes_anterior'=>$arr_clientes_fidelizados_mes_anterior,
				'arr_clientes_fidelizados_mes_anterior_ant'=>$arr_clientes_fidelizados_mes_anterior_ant,
				'objetivos'=>$objetivos,
				'ac_clientes_nuevos_actual'  =>$ac_clientes_nuevos_actual,
				'ac_clientes_nuevos_anterior'=>$ac_clientes_nuevos_anterior,
				'ac_clientes_nuevos_anterior_ant'=>$ac_clientes_nuevos_anterior_ant,
				'visitas'=>$visitas
			));
			// while($reg=mssql_fetch_array($r)){
			
		}catch(Exception $e){

		}
	break;
	case "cantidad_zonas":
		    $oficina=$_POST["oficina"];
			$mes =$_POST["mes"];
			$anio =$_POST["anio"];
			$anio_ant=$anio-1;
			$mes_actual =date("m");
			$anio_actual =date("Y");

			if($anio==$anio_actual and $mes=$mes_actual){
				$zonas =GenerarArray("
				select distinct
				 zona_ventas
				 into #zonas
				from t_zonas_ventas
				where zona_ventas like '".substr($oficina, 0, 2)."%' and n_seg_v='S'
				select 
				count(*) as zona_ventas
				from #zonas
			   ",'');
				$n_zonas_mes_actual =count($zonas) >0? $zonas[0]["zona_ventas"] :0;
			}else{
				$zonas = GenerarArray("
				select 
					zonas
				from t_nuevos_ind_ventas
				where mes=$mes and anio=$anio and oficina_ventas='$oficina'
			   ",'');
			   $n_zonas_mes_actual =count($zonas)>0? $zonas[0]["zona_ventas"]:0;
			}



			if($mes==1){
				$mes_ant = 12;
				$mes_ant_ant =11;
				

				$zonas_anterior = GenerarArray("
					select 
						zonas
					from t_nuevos_ind_ventas
					where mes=$mes_ant and anio=$anio_ant and oficina_ventas='$oficina'
				",'');
				$n_zonas_mes_anterior  = count($n_zonas_mes_anterior)>0 ? $zonas_anterior[0]["zonas"]:0;

				$zonas_anterior_ant =  GenerarArray("
				select 
					zonas
				from t_nuevos_ind_ventas
				where mes=$mes_ant_ant and anio=$anio_ant and oficina_ventas='$oficina'
			    ",'');

				$n_zonas_mes_anterior_ant = count($zonas_anterior_ant)>0 ? $zonas_anterior_ant[0]["zonas"] : 0;  
				
			}else if($mes==2){
				$mes_ant=$mes-1;
				$mes_ant=12;
				$zonas_anterior = GenerarArray("
					select 
						zonas
					from t_nuevos_ind_ventas
					where mes=$mes_ant and anio=$anio_ant and oficina_ventas='$oficina'
				",'');
				$n_zonas_mes_anterior =count($zonas_anterior)>0 ? $zonas_anterior[0]["zonas"] :0;
			

				$zonas_anterior_ant =  GenerarArray("
				select 
					zonas
				from t_nuevos_ind_ventas
				where mes=$mes_ant_ant and anio=$anio_ant and oficina_ventas='$oficina'
			    ",'');
				$n_zonas_mes_anterior_ant = count($zonas_anterior_ant )>0 ? $zonas_anterior_ant [0]["zonas"]:0;


			}else{
				$mes_ant =$mes-1;
				$mes_ant_ant =$mes_ant-1;
				$ano_ant=$anio;
				$zonas_anterior = GenerarArray("
					select 
						zonas
					from t_nuevos_ind_ventas
					where mes=$mes_ant and anio=$anio and oficina_ventas='$oficina'
				",'');
				$n_zonas_mes_anterior =count($zonas_anterior)>0?$zonas_anterior[0]["zonas"]:0;

				$zonas_anterior_ant =  GenerarArray("
				select 
					zonas
				from t_nuevos_ind_ventas
				where mes=$mes_ant_ant and anio=$anio and oficina_ventas='$oficina'
			    ",'');

				$n_zonas_mes_anterior_ant = count($zonas_anterior_ant)>0 ? $zonas_anterior_ant[0]["zonas"]:0;
			}




			echo  json_encode(array(
				'zonas_ventas_mes_actual'=>$n_zonas_mes_actual,
				'zonas_ventas_mes_anterior'=>$n_zonas_mes_anterior,
				'zonas_ventas_mes_anterior_ant'=>$n_zonas_mes_anterior_ant
			));
	break;
	case "cantidad_televendedores":
		$oficina=$_POST["oficina"];
		$mes =$_POST["mes"];
		$anio =$_POST["anio"];
		$anio_ant=$anio-1;
		$mes_actual =date("m");
		$anio_actual =date("Y");

		if($anio==$anio_actual and $mes=$mes_actual){
			$zonas =GenerarArray("
			select distinct
			 zona_ventas
			 into #zonas
			from t_zonas_ventas
			where zona_ventas like '".substr($oficina, 0, 2)."%' and n_seg_v='S'
			select 
			count(*) as zona_ventas
			from #zonas
		   ",'');
			$n_televendedores_mes_actual =count($zonas) >0? $zonas[0]["zona_ventas"] :0;
		}else{
			$zonas = GenerarArray("
			select 
				zonas
			from t_nuevos_ind_ventas
			where mes=$mes and anio=$anio and oficina_ventas='$oficina'
		   ",'');
		   $n_televendedores_mes_actual =count($zonas)>0? $zonas[0]["zona_ventas"]:0;
		}



		if($mes==1){
			$mes_ant = 12;
			$mes_ant_ant =11;
			

			$televendedores_anterior = GenerarArray("
				select 
					televendedores
				from t_nuevos_ind_ventas
				where mes=$mes_ant and anio=$anio_ant and oficina_ventas='$oficina'
			",'');
			$n_televendedores_mes_anterior  = count($n_televendedores_mes_anterior)>0 ? $televendedores_anterior[0]["televendedores"]:0;

			$televendedores_anterior_ant =  GenerarArray("
			select 
			    televendedores
			from t_nuevos_ind_ventas
			where mes=$mes_ant_ant and anio=$anio_ant and oficina_ventas='$oficina'
			",'');

			$n_televendedores_mes_anterior_ant = count($televendedores_anterior_ant)>0 ? $televendedores_anterior_ant[0]["televendedores"] : 0;  
			
		}else if($mes==2){
			$mes_ant=$mes-1;
			$mes_ant=12;
			$televendedores_anterior = GenerarArray("
				select 
				   televendedores
				from t_nuevos_ind_ventas
				where mes=$mes_ant and anio=$anio_ant and oficina_ventas='$oficina'
			",'');
			$n_televendedores_mes_anterior =count($televendedores_anterior)>0 ? $televendedores_anterior[0]["televendedores"] :0;
		

			$televendedores_anterior_ant =  GenerarArray("
			select 
			    televendedores
			from t_nuevos_ind_ventas
			where mes=$mes_ant_ant and anio=$anio_ant and oficina_ventas='$oficina'
			",'');
			$n_televendedores_mes_anterior_ant = count($televendedores_anterior_ant )>0 ? $televendedores_anterior_ant [0]["televendedores"]:0;


		}else{
			$mes_ant =$mes-1;
			$mes_ant_ant =$mes_ant-1;
			$ano_ant=$anio;
			$televendedores_anterior = GenerarArray("
				select 
				   televendedores
				from t_nuevos_ind_ventas
				where mes=$mes_ant and anio=$anio and oficina_ventas='$oficina'
			",'');
			$n_televendedores_mes_anterior =count($televendedores_anterior)>0?$televendedores_anterior[0]["televendedores"]:0;

			$televendedores_anterior_ant =  GenerarArray("
			select 
			   televendedores
			from t_nuevos_ind_ventas
			where mes=$mes_ant_ant and anio=$anio and oficina_ventas='$oficina'
			",'');

			$n_televendedores_mes_anterior_ant = count($televendedores_anterior_ant)>0 ? $televendedores_anterior_ant[0]["televendedores"]:0;
		}

		echo  json_encode(array(
			'televendedores_mes_actual'			=>$n_televendedores_mes_actual,
			'televendedores_mes_anterior'		=>$n_televendedores_mes_anterior,
			'televendedores_mes_anterior_ant'	=>$n_televendedores_mes_anterior_ant
		));

	break;
}


?>