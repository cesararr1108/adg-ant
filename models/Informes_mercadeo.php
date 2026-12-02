<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case 'Cumplimiento_proveedores':{
		  $organizacion=$_POST['org']; 
	       $sql = "SELECT CASE
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 1 THEN 'ENERO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 2 THEN 'FEBRERO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 3 THEN 'MARZO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 4 THEN 'ABRIL'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 5 THEN 'MAYO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 6 THEN 'JUNIO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 7 THEN 'JULIO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 8 THEN 'AGOSTO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 9 THEN 'SEPTIEMBRE'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 10 THEN 'OCTUBRE'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 11 THEN 'NOVIEMBRE'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 12 THEN 'DICIEMBRE'
        END MES,
        MONTH (cast (t.FECHA_HORA as date)) AS MESN,
        YEAR (cast (t.FECHA_HORA as date)) AS ANO,
         SUM(CASE
              WHEN t.TIPO_FACTURA = 'ZNC2' THEN tpd.VALOR_NETO * - 1
              ELSE tpd.VALOR_NETO
            END) AS VALOR1
			from T_PEDIDOS_FACTURA t
				inner join T_PEDIDOS_FACTURA_DETALLE tpd on tpd.NUMERO_FACTURA = t.NUMERO_FACTURA and tpd.NUMERO_PEDIDO = t.NUMERO_PEDIDO
				inner join T_MATERIALES tm on tm.CODIGO_MATERIAL = tpd.CODIGO_MATERIAL and tm.GRUPO_ARTICULOS IN  (".$_POST['rapel'].")
 			where t.ORGANIZACION_VENTAS = ".$organizacion." and (t.TIPO_FACTURA like 'ZN%' or t.TIPO_FACTURA like 'ZF%' ) and
 			year(cast (t.FECHA_HORA as date)) = ".$_POST['ano']."  AND
			MONTH(cast (t.FECHA_HORA as date))IN ( ".$_POST['mes']." )   
			GROUP BY        
			MONTH(cast (t.FECHA_HORA as date)),
        	YEAR (cast (t.FECHA_HORA as date)) ";
			//echo $sql;
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'Impactos':{
		
		$organizacion=$_POST['org']; 
	         $sql = " 

DECLARE @IMPACTOSP AS TABLE 
(MES VARCHAR(12) ,
 IMPACTOS INT)
 
 INSERT INTO @IMPACTOSP SELECT  
						CASE
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 1 THEN 'ENERO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 2 THEN 'FEBRERO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 3 THEN 'MARZO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 4 THEN 'ABRIL'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 5 THEN 'MAYO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 6 THEN 'JUNIO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 7 THEN 'JULIO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 8 THEN 'AGOSTO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 9 THEN 'SEPTIEMBRE'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 10 THEN 'OCTUBRE'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 11 THEN 'NOVIEMBRE'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 12 THEN 'DICIEMBRE'
								END MES ,
								Count(DISTINCT t.CODIGO_SAP) as IMPACTOS

						from T_PEDIDOS_FACTURA t
							inner join T_PEDIDOS_FACTURA_DETALLE tpd on tpd.NUMERO_FACTURA = t.NUMERO_FACTURA
							inner join T_MATERIALES tm on tm.CODIGO_MATERIAL = tpd.CODIGO_MATERIAL and tm.GRUPO_ARTICULOS = (".$_POST['rapel'].")
						--where t.ORGANIZACION_VENTAS = 1000 and t.TIPO_FACTURA IN('ZF01','ZF03','ZF05','ZF07','ZF09','ZF10','ZF11','ZF12','ZNC2','ZF14','ZF15','ZF16') and
						where t.ORGANIZACION_VENTAS = ".$organizacion." and (t.TIPO_FACTURA like 'ZN%' or t.TIPO_FACTURA like 'ZF%' ) and

							year(cast (t.FECHA_HORA as date)) = ".$_POST['ano']." AND
							MONTH(cast (t.FECHA_HORA as date))IN ( ".$_POST['mes']." )   
						GROUP BY      
						MONTH(cast (t.FECHA_HORA as date)) ,
                       t.OFICINA_VENTAS
						ORDER BY MONTH(cast (t.FECHA_HORA as date));
                       
                       
                       SELECT MES,SUM(IMPACTOS) IMPACTOS FROM @IMPACTOSP GROUP BY MES";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'ImpactosOficina':{
		$organizacion=$_POST['org']; 
	        $sql = " SELECT  
						CASE
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 1 THEN 'ENERO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 2 THEN 'FEBRERO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 3 THEN 'MARZO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 4 THEN 'ABRIL'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 5 THEN 'MAYO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 6 THEN 'JUNIO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 7 THEN 'JULIO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 8 THEN 'AGOSTO'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 9 THEN 'SEPTIEMBRE'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 10 THEN 'OCTUBRE'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 11 THEN 'NOVIEMBRE'
								WHEN MONTH (cast (t.FECHA_HORA as date)) = 12 THEN 'DICIEMBRE'
								END MES ,
								Count(DISTINCT t.CODIGO_SAP) as IMPACTOS

						from T_PEDIDOS_FACTURA t
							inner join T_PEDIDOS_FACTURA_DETALLE tpd on tpd.NUMERO_FACTURA = t.NUMERO_FACTURA
							inner join T_MATERIALES tm on tm.CODIGO_MATERIAL = tpd.CODIGO_MATERIAL and tm.GRUPO_ARTICULOS = (".$_POST['rapel'].")
						where t.OFICINA_VENTAS = ".$_POST['oficina']." and 
						t.ORGANIZACION_VENTAS = ".$organizacion."  and 
						--t.TIPO_FACTURA IN('ZF01','ZF03','ZF05','ZF07','ZF09','ZF10','ZF11','ZF12','ZNC2','ZF14','ZF15','ZF16') and
						(t.TIPO_FACTURA like 'ZN%' or t.TIPO_FACTURA like 'ZF%' ) and
						year(cast (t.FECHA_HORA as date)) = ".$_POST['ano']." AND
							MONTH(cast (t.FECHA_HORA as date))IN ( ".$_POST['mes']." )   
						GROUP BY      
						MONTH(cast (t.FECHA_HORA as date)) 
						ORDER BY MONTH(cast (t.FECHA_HORA as date))";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'Cumplimiento_proveedoresofi':{
		$oficina=$_POST['oficina']; 
		$organizacion=$_POST['org']; 
	    $sql = "SELECT CASE
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 1 THEN 'ENERO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 2 THEN 'FEBRERO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 3 THEN 'MARZO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 4 THEN 'ABRIL'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 5 THEN 'MAYO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 6 THEN 'JUNIO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 7 THEN 'JULIO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 8 THEN 'AGOSTO'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 9 THEN 'SEPTIEMBRE'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 10 THEN 'OCTUBRE'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 11 THEN 'NOVIEMBRE'
          WHEN MONTH (cast (t.FECHA_HORA as date)) = 12 THEN 'DICIEMBRE'
        END MES,
        MONTH (cast (t.FECHA_HORA as date)) AS MESN,
        YEAR (cast (t.FECHA_HORA as date)) AS ANO,
         SUM(CASE
              WHEN t.TIPO_FACTURA = 'ZNC2' THEN tpd.VALOR_NETO * - 1
              ELSE tpd.VALOR_NETO
            END) AS VALOR1
			from T_PEDIDOS_FACTURA t
				inner join T_PEDIDOS_FACTURA_DETALLE tpd on tpd.NUMERO_FACTURA = t.NUMERO_FACTURA and tpd.NUMERO_PEDIDO = t.NUMERO_PEDIDO
				inner join T_MATERIALES tm on tm.CODIGO_MATERIAL = tpd.CODIGO_MATERIAL and tm.GRUPO_ARTICULOS IN  (".$_POST['rapel'].")
			--where t.OFICINA_VENTAS = ".$organizacion." and t.TIPO_FACTURA IN('ZNC2','ZF01','ZF03','ZF05','ZF07','ZF09','ZF10','ZF11','ZF12','ZNC2','ZF14','ZF15','ZF16') and
			where t.OFICINA_VENTAS = ".$oficina." and 
			--t.TIPO_FACTURA IN('ZNC2','ZF05','ZF07','ZF09','ZF10') and
			(t.TIPO_FACTURA like 'ZN%' or t.TIPO_FACTURA like 'ZF%' ) and
			year(cast (t.FECHA_HORA as date)) = ".$_POST['ano']."  AND
			MONTH(cast (t.FECHA_HORA as date))IN ( ".$_POST['mes']." )  			
			GROUP BY        
			MONTH(cast (t.FECHA_HORA as date)),
        	YEAR (cast (t.FECHA_HORA as date)) ";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'Listar_rapel':{
	  $sql = "SELECT * FROM T_GRUPOS_ARTICULOS";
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
			$top="top 3";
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
					
				if  datepart(dw, @FechaIni) not in (7) and datepart(dw, @FechaIni) = (6) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."')     SET @diashabiles=@diashabiles+0.5
				if  datepart(dw, @FechaIni) not in (6,7) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."') SET @diashabiles=@diashabiles+1
					set @FechaIni=dateadd(dd,1,@FechaIni)
				END  
				WHILE @FechaIni2 <= @Hoy
				BEGIN  
				if  datepart(dw, @FechaIni2) not in (7) and datepart(dw, @FechaIni2) = (6) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."')     SET @diashabileshoy=@diashabileshoy+0.5
				if  datepart(dw, @FechaIni2) not in (6,7) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$_POST['mes']."')  SET @diashabileshoy=@diashabileshoy+1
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
										where vs.tipo_factura in ('zf01', 'zf03', 'zf05',
										'zf07', 'zf09', 'zf10', 'zf11', 'zf12', 'znc2',
										'zf13', 'zf14', 'zf15') and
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
					festivos= (select count(dia)  from T_FESTIVOS t where t.mes='".$_POST['mes']."') ,
					dias_mes= (select DAY(EOMONTH('".$_POST['ano'].str_pad($_POST['mes'], 2, "0", STR_PAD_LEFT)."01') )) 

					
				from T_PRESUPUESTO_VENTA t
				where t.ANIO = '".$_POST['ano']."' and
				t.MES = '".$_POST['mes']."' and
				t.ORGANIZACION_VENTAS = ".$_POST['org']."
				group by SUBSTRING(t.ZONA_VENTAS, 0, 3) ";
				//echo $sql;
		 echo json_encode(GenerarArray($sql,""));
		 mssql_close();
	}break;
}
?>