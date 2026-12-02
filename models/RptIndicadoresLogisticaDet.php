<?php
include('funciones.php');
//session_start();
conectar();

switch($_POST['op']){
		
		//MUSTRA EL INDICADOR DEL DIA
	case "D":
		
		$respuesta=array();
		
		if(!isset($_POST["almacen"])){
			
			$respuesta[]=array(
				'error'=>true,
				'mensaje'=>'No se envio el almacen'
			);
			
			echo json_encode($respuesta);
			return;
			
		}
		
		$almacen	=$_POST["almacen"];
		$sw			=$_POST["sw"];
	    $sw_calculo	=$_POST["sw_calculo"];
		
		$fecha_calculo=explode("-",$_POST["fecha_calculo"]);
		
		$fecha_calculo=$fecha_calculo[1]."/".$fecha_calculo[0]."/".$fecha_calculo[2];
		
		//$fecha_calculo=$_POST["fecha_calculo"];
		$dia=(int)date("d");
		$fechaComoEntero = strtotime($fecha_calculo);
		
		if($sw_calculo==1){
			$dia=(int)date("d",$fechaComoEntero);
		}	
		
		return;
		 $sp  = mssql_init('P_NUEVOS_INDICADORES');
				mssql_bind($sp, '@ALMACEN', 	$almacen, 		SQLVARCHAR, false, false);		
				mssql_bind($sp, '@OP', 			$sw, 			SQLINT4, 	false, false);	
				mssql_bind($sp, '@SW_CAL', 		$sw_calculo, 	SQLINT4, 	false, false);	
				mssql_bind($sp, '@FECHA_CAL', 	$fecha_calculo, SQLVARCHAR, false, false);	
		 $r   = mssql_execute($sp);

		
		$datos=array();
		
		switch($almacen){
				
			case 'M01':  $oficina='2100';  break;
			case 'B01':  $oficina='2200';  break;
			case 'L01':  $oficina='2300';  break;
			case 'D01':  $oficina='1100';  break;
			case 'C01':  $oficina='1200';  break;
		}
		
		switch($sw){
				
			case 1: $tabla='T_IND_OT';  	break;
			case 2: $tabla='T_IND_FACT';  	break;	
			case 3: $tabla='T_IND_EMP';  	break;
			case 4: $tabla='T_IND_DESP';  	break;
		}
		

		
		$sql=mssql_query("SELECT * FROM ".$tabla." WHERE DIA =".$dia." AND OFICINA='".$oficina."'");
		
	
		while($reg=mssql_fetch_array($sql)){
			
	
			switch($sw){
					
					
				case 1:
					
					$datos[]=array(
						'dia'					=>$reg["DIA"],
						'fecha'					=>$reg["FECHA"],
						'oficina'				=>$reg["OFICINA"],
						'ot_generadas'			=>$reg["OT_GENERADAS"],
						'ot_no_separadas'		=>$reg["OT_NO_SEPARADAS"],
						'ot_sep_dia'			=>$reg["OT_SEP_DIA"],
						'ot_arrastre_sep_dia'	=>$reg["OT_ARRASTRE_SEP_DIA"],
						'ot_separadas_todal'	=>$reg["OT_SEPARADAS_TOTAL"],
						'pcj_sep_dia'			=>$reg["PCJ_SEP_DIA"],
						'pcj_ot_arrastre_sep_dia'	=>$reg["PCJ_OT_ARRASTRE_SEP_DIA"],
						'pcj_ot_no_sep'				=>$reg["PCJ_OT_NO_SEP"],
						'pcj_ot_sep_total'			=>$reg["PCJ_OT_SEP_TOTAL"]
					);
				
					
				break;
				case 2:
			
					$datos[]=array(
					
						'dia'							=>$reg["DIA"],
						'fecha'							=>$reg["FECHA"],
						'oficina'						=>$reg["OFICINA"],
						'ot_generadas'					=>$reg["OT_GENERADAS"],
						'ot_facturadas'					=>$reg["OT_FACTURADAS"],
						'ot_no_facturadas'				=>$reg["OT_NO_FACTURADAS"],
						'ot_facturadas_arrastres'		=>$reg["OT_FACTURADAS_ARRASTRES"],
						'total_facturas'				=>$reg["TOTAL_FACTURAS"],
						'facturas_generadas'			=>$reg["FACTURAS_GENERADAS"],
						'pcj_ot_facturadas_dia'			=>$reg["PCJ_OT_FACTURADAS_DIA"],
						'pcj_ot_facturadas_arrastre'	=>$reg["PCJ_OT_FACTURADAS_ARRASTRE"],
						'pcj_total_facturadas'			=>$reg["PCJ_TOTAL_FACTURADAS"],
						'pcj_ot_no_facturadas'			=>$reg["PCJ_OT_NO_FACTURADAS"]
					);
					
				break;
				case 3:
						
						$datos[]=array(
						
							'dia'							=>$reg["DIA"],
							'fecha'							=>$reg["FECHA"],
							'oficina'						=>$reg["OFICINA"],
							'facturas_generadas'			=>$reg["FACTURAS_GENERADAS"],
							'facturas_empacadas'			=>$reg["FACTURAS_EMPACADAS"],
							'facturas_no_empacadas'			=>$reg["FACTURAS_NO_EMPACADAS"],
							'facturas_acumuladas_empacadas'	=>$reg["FACTURAS_ACUMULADAS_EMPACADAS"],
							'facturas_empacadas_totales'	=>$reg["FACTURAS_EMPACADAS_TOTALES"],
							'pcj_empacadas_dia'				=>$reg["PCJ_EMPACADAS_DIA"],
							'pcj_acumuladas'				=>$reg["PCJ_ACUMULADAS"],
							'pcj_empacadas_total'			=>$reg["PCJ_EMPACADAS_TOTAL"],
							'pcj_no_empacadas'				=>$reg["PCJ_NO_EMPACADAS"]
						);
				break;
				case 4:
					
						$datos[]=array(
							
							'dia'		=>$reg["DIA"],
							'fecha'		=>$reg["FECHA"],
							'oficina'	=>$reg["OFICINA"],
							'almacen'	=>$reg["ALMACEN"],
							'empaques_generados'					=>$reg["EMPAQUES_GENERADOS"],
							'empaques_despachados'					=>$reg["EMPAQUES_DESPACHADOS"],
							'empaques_no_despachados'				=>$reg["EMPAQUES_NO_DESPACHADOS"],
							'empaques_acumulados_despachados'		=>$reg["EMPAQUES_ACUMULADOS_DESPACHADO"],
							'despachos_totales'						=>$reg["DESPACHOS_TOTALES"],
							'pcj_empaques_despachados'				=>$reg["PCJ_EMPAQUES_DESPACHADOS"],
							'pcj_empaques_acumulados_despachados'	=>$reg["PCJ_EMPAQUES_ACUMULADOS_DESPAC"],
							'pcj_despachos_totales'					=>$reg["PCJ_DESPACHOS_TOTALES"],
							'pcj_despachos_no_despachados'			=>$reg["PCJ_EMPAQUES_NO_DESPACHADOS"]
							
						);
					
				break;
					
			}
			
		}

		echo json_encode($datos);
		
	break;
		
	case "H":
				
		$almacen =$_POST["almacen"];
		$fecha_ini=$_POST["fecha_ini"];
		$fecha_fin=$_POST["fecha_fin"];
		
		$fecha_ini=explode("-",$fecha_ini);
		$fecha_ini=$fecha_ini[1]."-".$fecha_ini[0]."-".$fecha_ini[2];
		
		$fecha_fin=explode("-",$fecha_fin);
		$fecha_fin=$fecha_fin[1]."-".$fecha_fin[0]."-".$fecha_fin[2];
		
		$data_sep	=array();
		$data_fact	=array();
		$data_emp	=array();
		$data_desp	=array();
		$respuesta=array();
		
		$sql1="select * from t_ind_ot where almacen='".$almacen."' and fecha between cast('".$fecha_ini."' as date) and cast('".$fecha_fin."' as date) ";

		$sql2="select * from t_ind_fact where almacen='".$almacen."' and fecha between cast('".$fecha_ini."' as date) and cast('".$fecha_fin."' as date) ";
		
		$sql3="select * from t_ind_emp where almacen='".$almacen."' and fecha between cast('".$fecha_ini."' as date) and cast('".$fecha_fin."' as date) ";
		
		$sql4="select * from t_ind_desp where almacen='".$almacen."' and fecha between cast('".$fecha_ini."' as date) and cast('".$fecha_fin."' as date) ";
		
		
		$query1=mssql_query($sql1);
		$query2=mssql_query($sql2);
		$query3=mssql_query($sql3);
		$query4=mssql_query($sql4);
		
		
		while($reg1=mssql_fetch_array($query1)){
		
					$data_sep[]=array(
						'dia'					=>$reg1["DIA"],
						'fecha'					=>$reg1["FECHA"],
						'oficina'				=>$reg1["OFICINA"],
						'ot_generadas'			=>$reg1["OT_GENERADAS"],
						'ot_no_separadas'		=>$reg1["OT_NO_SEPARADAS"],
						'ot_sep_dia'			=>$reg1["OT_SEP_DIA"],
						'ot_arrastre_sep_dia'	=>$reg1["OT_ARRASTRE_SEP_DIA"],
						'ot_separadas_todal'	=>$reg1["OT_SEPARADAS_TOTAL"],
						'pcj_sep_dia'			=>$reg1["PCJ_SEP_DIA"],
						'pcj_ot_arrastre_sep_dia'	=>$reg1["PCJ_OT_ARRASTRE_SEP_DIA"],
						'pcj_ot_no_sep'				=>$reg1["PCJ_OT_NO_SEP"],
						'pcj_ot_sep_total'			=>$reg1["PCJ_OT_SEP_TOTAL"]
					);			
			
		}
		
		while($reg2=mssql_fetch_array($query2)){
		
					$data_fact[]=array(
					
						'dia'							=>$reg2["DIA"],
						'fecha'							=>$reg2["FECHA"],
						'oficina'						=>$reg2["OFICINA"],
						'ot_generadas'					=>$reg2["OT_GENERADAS"],
						'ot_facturadas'					=>$reg2["OT_FACTURADAS"],
						'ot_no_facturadas'				=>$reg2["OT_NO_FACTURADAS"],
						'ot_facturadas_arrastres'		=>$reg2["OT_FACTURADAS_ARRASTRES"],
						'total_facturas'				=>$reg2["TOTAL_FACTURAS"],
						'pcj_ot_facturadas_dia'			=>$reg2["PCJ_OT_FACTURADAS_DIA"],
						'pcj_ot_facturadas_arrastre'	=>$reg2["PCJ_OT_FACTURADAS_ARRASTRE"],
						'pcj_total_facturadas'			=>$reg2["PCJ_TOTAL_FACTURADAS"],
						'pcj_ot_no_facturadas'			=>$reg2["PCJ_OT_NO_FACTURADAS"]
					);			
			
		}
		
		while($reg3=mssql_fetch_array($query3)){
			
						
						$data_emp[]=array(
							'dia'							=>$reg3["DIA"],
							'fecha'							=>$reg3["FECHA"],
							'oficina'						=>$reg3["OFICINA"],
							'facturas_generadas'			=>$reg3["FACTURAS_GENERADAS"],
							'facturas_empacadas'			=>$reg3["FACTURAS_EMPACADAS"],
							'facturas_no_empacadas'			=>$reg3["FACTURAS_NO_EMPACADAS"],
							'facturas_acumuladas_empacadas'	=>$reg3["FACTURAS_ACUMULADAS_EMPACADAS"],
							'facturas_empacadas_totales'	=>$reg3["FACTURAS_EMPACADAS_TOTALES"],
							'pcj_empacadas_dia'				=>$reg3["PCJ_EMPACADAS_DIA"],
							'pcj_acumuladas'				=>$reg3["PCJ_ACUMULADAS"],
							'pcj_empacadas_total'			=>$reg3["PCJ_EMPACADAS_TOTAL"],
							'pcj_no_empacadas'				=>$reg3["PCJ_NO_EMPACADAS"]
						);			
			
				
		}
		
		while($reg4=mssql_fetch_array($query4)){
			
			
						$data_desp[]=array(
							
							'dia'		=>$reg4["DIA"],
							'fecha'		=>$reg4["FECHA"],
							'oficina'	=>$reg4["OFICINA"],
							'almacen'	=>$reg4["ALMACEN"],
							'empaques_generados'					=>$reg4["EMPAQUES_GENERADOS"],
							'empaques_despachados'					=>$reg4["EMPAQUES_DESPACHADOS"],
							'empaques_no_despachados'				=>$reg4["EMPAQUES_NO_DESPACHADOS"],
							'empaques_acumulados_despachados'		=>$reg4["EMPAQUES_ACUMULADOS_DESPACHADO"],
							'despachos_totales'						=>$reg4["DESPACHOS_TOTALES"],
							'pcj_empaques_despachados'				=>$reg4["PCJ_EMPAQUES_DESPACHADOS"],
							'pcj_empaques_acumulados_despachados'	=>$reg4["PCJ_EMPAQUES_ACUMULADOS_DESPAC"],
							'pcj_despachos_totales'					=>$reg4["PCJ_DESPACHOS_TOTALES"],
							'pcj_despachos_no_despachados'			=>$reg4["PCJ_EMPAQUES_NO_DESPACHADOS"]
							
						);			
			
		}
		
		
		$respuesta[]=array(
		
			'separacion'	=>$data_sep,
			'facturacion'	=>$data_fact,
			'empaque'		=>$data_emp,
			'despachos'		=>$data_desp
		);
		
		echo  json_encode($respuesta);
		
	break;
		
}