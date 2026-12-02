<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case 'C_VENTAS':{
	  $sql = "SELECT 
				 F.OFICINA_VENTAS,	
				 CASE 
				   WHEN F.OFICINA_VENTAS = 2400 THEN 'BARRANQUILLA' 
				   WHEN F.OFICINA_VENTAS = 2300 THEN 'CALI' 
				   WHEN F.OFICINA_VENTAS = 2200 THEN 'BOGOTA' 
				   WHEN F.OFICINA_VENTAS = 2100 THEN 'MEDELLIN'
				   WHEN F.OFICINA_VENTAS = 1100 THEN 'MONTERIA'
				   WHEN F.OFICINA_VENTAS = 1200 THEN 'CARTAGENA'
				 END AS BODEGA,
				 MONTH(F.FECHA) AS MES,	
				 SUM(F.P_NETO_IVA) AS P_TOTAL_IVA,	 
				 SUM(F.P_NETO)  AS P_TOTAL
			   FROM V_FACTURACION F
			   WHERE 
				 YEAR(F.FECHA)         = '".$_POST['ano']."' AND
				 F.ORGANIZACION_VENTAS = '".$_POST['org']."' AND
				 F.TIPO_FACTURA IN('ZF01','ZF03','ZF05','ZF07','ZF09','ZF10','ZF11','ZF12','ZNC2','ZF14','ZF15','ZF16','ZF18')";
				 if($_POST['oficina']!='1000' && $_POST['oficina']!='2000'){
				  $sql.=" AND F.OFICINA_VENTAS = '".$_POST['oficina']."'";
				 }
				 if($_POST['chk']==0){
				   $sql .=" AND MONTH(F.FECHA) = '".$_POST['mes']."'";
				 }
		 $sql.="GROUP BY
				 F.OFICINA_VENTAS,	
				 MONTH(F.FECHA)
				ORDER BY
				 F.OFICINA_VENTAS,	
				 MONTH(F.FECHA)";
				 
				 
				 
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'CUMPLIMIENTO_PRESUPUESTO_VENTAS':{
		if(date('m') == str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT))
		{
		   $hoy="GETDATE()";
		}
		else
		{
		   $hoy="EOMONTH('".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01')";
		}
		if($_POST['org'] == 1000)
		{
		   $top="top 2";
		}
		else
		{
			$top="top 4";
		}


	       $sql ="SET DATEFIRST 1 

				declare @FechaIni date = '".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01';
				declare @FechaIni2 date = '".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01';
				declare @FechaIni3 date = '".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01';
				declare @FechaFin date = EOMONTH('".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01') ;
				declare @Hoy date = ".$hoy.";
				declare @diashabiles float=0;
				declare @diashabileshoy float=0;
				declare @domingos float=0;
				WHILE @FechaIni <= @FechaFin
				BEGIN  
					
				if  datepart(dw, @FechaIni) not in (7) and datepart(dw, @FechaIni) = (6) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."' and t.ano='".$_POST['ano']."' )     SET @diashabiles=@diashabiles+0.5
				if  datepart(dw, @FechaIni) not in (6,7) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."' and t.ano='".$_POST['ano']."') SET @diashabiles=@diashabiles+1
					set @FechaIni=dateadd(dd,1,@FechaIni)
				END  
				WHILE @FechaIni2 <= @Hoy
				BEGIN  
				if  datepart(dw, @FechaIni2) not in (7) and datepart(dw, @FechaIni2) = (6) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."' and t.ano='".$_POST['ano']."')     SET @diashabileshoy=@diashabileshoy+0.5
				if  datepart(dw, @FechaIni2) not in (6,7) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."' and t.ano='".$_POST['ano']."')  SET @diashabileshoy=@diashabileshoy+1
					set @FechaIni2=dateadd(dd,1,@FechaIni2)
				END  
				WHILE @FechaIni3 <= @FechaIni
				BEGIN  
				if  datepart(dw, @FechaIni3) in (7) SET @domingos=@domingos+1
 					set @FechaIni3=dateadd(dd,1,@FechaIni3)
				END  
					 
		 SELECT ".$top." case
					when SUBSTRING(t.ZONA_VENTAS, 0, 3) = '11' then 'MONTERIA'
					when SUBSTRING(t.ZONA_VENTAS, 0, 3) = '12' then 'CARTAGENA'
					when SUBSTRING(t.ZONA_VENTAS, 0, 3) = '21' then 'MEDELLIN'
					when SUBSTRING(t.ZONA_VENTAS, 0, 3) = '22' then 'BOGOTA'
					when SUBSTRING(t.ZONA_VENTAS, 0, 3) = '23' then 'CALI'
					when SUBSTRING(t.ZONA_VENTAS, 0, 3) = '24' then 'BARRANQUILLA'
					else ''
					end AS sede,
					sum(t.VALOR_PRESUPUESTO) AS PRESUPUESTO_VENTA,
					c_ventas = isnull((
										select sum(vs.p_neto)
										from v_facturacion vs
										where vs.tipo_factura in ('zf01', 'zf03', 'zf05','zf07', 'zf09', 'zf10', 'zf11', 'zf12', 'znc2','zf13', 'zf14', 'zf15','zf16','zf17','zf18') and
											SUBSTRING(vs.ZONA_VENTAS, 0, 3) = SUBSTRING(
											t.ZONA_VENTAS, 0, 3) AND
											MONTH (vs.FECHA) = '".$_POST['mes']."' and
											YEAR (vs.FECHA) = '".$_POST['ano']."'
					), 0),
					@diashabiles dias_habiles_mes,
					@diashabileshoy dias_habiles_hoy,
					@domingos domingos,
					ini_mes=('".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01'),
					fin_mes=(EOMONTH('".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01')),
					festivos= (select count(dia)  from T_FESTIVOS t where t.mes='".$_POST['mes']."' and t.ano='".$_POST['ano']."') ,
					dias_mes= (select DAY(EOMONTH('".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01') )) 

					
				from T_PRESUPUESTO_VENTA t
				where t.ANIO = '".$_POST['ano']."' and
				t.MES = '".$_POST['mes']."' and
				t.ZONA_VENTAS LIKE '".substr($_POST['org'],0,1)."%'
				group by SUBSTRING(t.ZONA_VENTAS, 0, 3) ";
	
		 echo json_encode(GenerarArray($sql,""));
		 mssql_close();
	}break;
}
?>