<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	 case 'GRUPO_ART':{
	   $sql = "SELECT GRUPO_ARTICULO,DESCRIPCION1,DESCRIPCION2 FROM T_GRUPOS_ARTICULOS";
	   echo json_encode(GenerarArray($sql,""));
	   mssql_close();
	 }break;
	 case 'GUARDAR_PROG':{
		$sp  = mssql_init('P_PROG_COMPRAS_I');
				mssql_bind($sp, '@GRUPO_ARTICULO', utf8_decode($_POST['grupo']), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@FECHA', stripslashes(Formato_Fecha_M_D_A($_POST['fecha'])), SQLVARCHAR, false, false);			
				mssql_bind($sp, '@ORG', stripslashes($_POST['org']), SQLVARCHAR, false, false);		
				mssql_bind($sp, '@OFICINA', stripslashes($_POST['ofic']), SQLVARCHAR, false, false);		
				mssql_bind($sp, '@TIPO', stripslashes($_POST['tipo']), SQLVARCHAR, false, false);	   
		$r   = mssql_execute($sp);
		if($r){
		  echo 1;
		}
		mssql_close();
     }break;
	 case 'ELIMINAR_PROG':{
	  $sql = "DELETE FROM T_PROG_COMPRAS WHERE PROG_ID = ".$_POST['id'];
	  $r   = mssql_query($sql);
	  if($r){
		echo 1;
	   }
	  mssql_close();
	 }break;
	 case 'LISTAR_PROG':{
		$sp  = mssql_init('P_PROG_COMPRAS_S');
				mssql_bind($sp, '@FECHA', Formato_Fecha_M_D_A($_POST['fecha']), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ORG', stripslashes(($_POST['org'])), SQLVARCHAR, false, false);
				mssql_bind($sp, '@OFICINA', stripslashes(($_POST['ofic'])), SQLVARCHAR, false, false);					   
		$r   = mssql_execute($sp);
		echo json_encode(GenerarArray($r,"SP"));
		mssql_close();
	 }break;
	 case 'GUARDAR_ATENDER':{
		  /*id  :$("#ProgId").val(),
			t0  :$("#txtRepresentante").val(),
			t1  :$("#Plazo").val(),
			t2  :$("#ProntoPago").val(),
			t3  :$("#VlrInventario").val(),
			t4  :$("#RotPromedio").val(),
			t5  :$("#DiasInventario").val(),
			t6  :$("#PySDev").val(),
			t7  :$("#CompromisoAnt").val(),
			t8  :$("#txtVlrCompras").val(),
			t9  :$("#PlazoAdic").val(),
			t10 :$("#DescuentoAdic").val(),
			t11 :$("#RebateAdic").val(),
			t12 :$("#txtCifras").val(),
			t13 :$("#txtComprasFecha").val(),
			t14 :$("#txtCumplimiento").val(),
			t15 :$("#AccionesMejora").val(),
			t16 :$("#ActividadMes").val(),
			t17 :$("#Teleferias").val(),
			t18 :$("#NegVolumen").val(),
			t19 :$("#ProgBeneficios").val(),
			t20 :$("#Excesos").val(),
			t21 :$("#Rotacion").val(),
			t22 :$("#Mercado").val(),
			t23 :$("#Backorder").val(),
			t24 :$("#GeneraOC").val(),
			t25 :$("#txtValorOC").val(),
			t26 :$("#txtFechaEntrega").val(),
			t27 :$("#Compromisos").val(),
			t28 :$("#fhReprogramar").val(),
			t29 :$("#notas").val(),
			t30 :$("#txtRepresentante").val(),
			t31 :$("#txtTipoAtencion").val(),
			t32 :$("#GestionExcesos").val(),
			t33 :$("#txtNumeroOC").val(),
			org :$("#Organizacion").val()*/
	 $sp  = mssql_init('P_GESTION_PROG_COMPRAS_U');
	        mssql_bind($sp, '@PROG_ID',               utf8_decode($_POST['id']), SQLINT4, false, false);	
			mssql_bind($sp, '@PROG_REPRESENTANTE',    utf8_decode($_POST['t0']), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@PROG_PLAZO',            utf8_decode($_POST['t1']), SQLINT4, false, false);		
			mssql_bind($sp, '@PROG_PRONTO_PAGO',      utf8_decode($_POST['t2']), SQLINT4, false, false);	
			mssql_bind($sp, '@PROG_VALOR_INVENTARIO', utf8_decode($_POST['t3']), SQLINT4, false, false);	
			mssql_bind($sp, '@PROG_ROTACION_PROMEDIO',utf8_decode($_POST['t4']), SQLINT4, false, false);	
			mssql_bind($sp, '@PROG_DIAS_INV',         utf8_decode($_POST['t5']), SQLINT4, false, false);	
			mssql_bind($sp, '@PROG_PAZ_SALVO',        utf8_decode($_POST['t6']), SQLVARCHAR, false, false);	  
			mssql_bind($sp, '@PROG_COMPROMISO_ANT',   utf8_decode($_POST['t7']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_VALOR_COMPRAS',    utf8_decode($_POST['t8']), SQLINT4, false, false); 
			mssql_bind($sp, '@PROG_PLAZO_ADIC',       utf8_decode($_POST['t9']), SQLINT4, false, false);
			mssql_bind($sp, '@PROG_DESCUENTO_ADIC',   utf8_decode($_POST['t10']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_REBATE_ADIC',      utf8_decode($_POST['t11']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_CIFRAS',           utf8_decode($_POST['t12']), SQLINT4, false, false);
			mssql_bind($sp, '@PROG_COMPRAS_ACTUAL',   utf8_decode($_POST['t13']), SQLINT4, false, false);
			mssql_bind($sp, '@PROG_CUMPLIMIENTO',     utf8_decode($_POST['t14']), SQLINT4, false, false);
			mssql_bind($sp, '@PROG_ACCIONES',         utf8_decode($_POST['t15']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_ACT_MES',          utf8_decode($_POST['t16']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_TELEFERIAS',       utf8_decode($_POST['t17']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_NEGOCIOSVOL',      utf8_decode($_POST['t18']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_BENEFICIOS',       utf8_decode($_POST['t19']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_EXCESOS',          utf8_decode($_POST['t20']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_ROTACION',         utf8_decode($_POST['t21']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_MERCADO',          utf8_decode($_POST['t22']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_BACKORDER',        utf8_decode($_POST['t23']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_OC',               utf8_decode($_POST['t24']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_VALOR_OC',         utf8_decode($_POST['t25']), SQLINT4, false, false);
			mssql_bind($sp, '@PROG_FECHA_ENTREGA',    Formato_Fecha_M_D_A($_POST['t26']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_COMPROMISO',       utf8_decode($_POST['t27']), SQLVARCHAR, false, false);
			//mssql_bind($sp, '@PROG_FECHA_REPROG',     Formato_Fecha_M_D_A($_POST['t28']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_OBS',              utf8_decode($_POST['t29']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_ID_REP',           utf8_decode($_POST['t30']), SQLINT4, false, false);
			mssql_bind($sp, '@PROG_TIPO_ATENCION',    utf8_decode($_POST['t31']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_NUMERO_OC',        utf8_decode($_POST['t33']), SQLVARCHAR, false, false);
			mssql_bind($sp, '@PROG_GESTION_EXCESOS',  utf8_decode($_POST['t32']), SQLVARCHAR, false, false);
    $r    = mssql_execute($sp);
    if($r){
	  echo 1;
	}else{
	  echo 0;
	}

	mssql_close();
 }break;
 case 'GUARDAR_VINCULOS':{
     $sp  = mssql_init('P_PROG_VINCULOS_I');
	        mssql_bind($sp, '@GRUPO_ARTICULO', utf8_decode($_POST['grupo']), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ATIENDE',        strtoupper(stripslashes(($_POST['atiende']))), SQLVARCHAR, false, false);
			mssql_bind($sp, '@ORG',            strtoupper(stripslashes(($_POST['org']))), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@OFICINA',        utf8_decode($_POST['oficina']), SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
	 if($r){
	  echo 1;
	 }
	 mssql_close(); 
 }break;
 case 'ENCARGADOS':{
	 $sql="SELECT DISTINCT V.ATIENDE FROM T_PROG_COMPRAS_VINC V WHERE V.ORGANIZACION_VENTAS = '".$_POST['org']."' AND V.OFICINA_VENTAS = '".$_POST['oficina']."'";
     echo json_encode(GenerarArray($sql,""));
	 mssql_close();
 }break;
 case 'APLAZAR':{
    $sql = "UPDATE T_PROG_COMPRAS SET PROG_TIPO = 'A' WHERE PROG_ID = '".$_POST['id']."'";
	
	if(mssql_query($sql)){
	   $sp  = mssql_init('P_PROG_COMPRAS_I');
				 mssql_bind($sp, '@GRUPO_ARTICULO', utf8_decode($_POST['grupo']), SQLVARCHAR, false, false);	
				 mssql_bind($sp, '@FECHA', stripslashes(Formato_Fecha_M_D_A($_POST['fecha'])), SQLVARCHAR, false, false);			
				 mssql_bind($sp, '@ORG', stripslashes($_POST['org']), SQLVARCHAR, false, false);		
				 mssql_bind($sp, '@OFICINA', stripslashes($_POST['ofic']), SQLVARCHAR, false, false);
				 mssql_bind($sp, '@TIPO', stripslashes('P'), SQLVARCHAR, false, false);			   
	   $r   = mssql_execute($sp);
	   if($r){
	     echo 1;
	   }
	}
 }break;
 case 'REPORTES':{
   $sql = "SELECT 
				  PROG_GRUPO_ARTICULO,
				  T.DESCRIPCION1 AS NOMBRE_GRUPO,
				  PROG_FECHA,
				  V.ATIENDE,
				  PROG_TIPO,
				  PROG_OFICINA,
				  PROG_FECHA_CREACION,
				  PROG_ESTADO,
				  PROG_FH_ATENCION,
				  PROG_ORGANIZACION,
				  UPPER(REP_NOMBRES) AS PROG_REPRESENTANTE,
				  PROG_PLAZO,
				  PROG_PRONTO_PAGO,
				  PROG_VALOR_INVENTARIO,
				  PROG_ROTACION_PROMEDIO,
				  PROG_DIAS_INV,
				  PROG_PAZ_SALVO,
				  PROG_COMPROMISO_ANT,
				  PROG_VALOR_COMPRAS,
				  PROG_PLAZO_ADIC,
				  PROG_DESCUENTO_ADIC,
				  PROG_REBATE_ADIC,
				  PROG_CIFRAS,
				  PROG_COMPRAS_ACTUAL,
				  PROG_CUMPLIMIENTO,
				  PROG_ACCIONES,
				  PROG_ACT_MES,
				  PROG_TELEFERIAS,
				  PROG_NEGOCIOSVOL,
				  PROG_BENEFICIOS,
				  PROG_EXCESOS,
				  PROG_ROTACION,
				  PROG_MERCADO,
				  PROG_BACKORDER,
				  PROG_OC,
				  PROG_VALOR_OC,
				  PROG_FECHA_ENTREGA,
				  PROG_COMPROMISO,
				  PROG_FECHA_REPROG,
				  PROG_OBS,
				  PROG_GESTION_EXCESOS,
				  PROG_NUMERO_OC,
				  PROG_INICIO_ATENCION,
				  PROG_FIN_ATENCION,
				  PROG_TIPO_ATENCION
			FROM T_PROG_COMPRAS P
			INNER JOIN T_GRUPOS_ARTICULOS T ON T.GRUPO_ARTICULO    = P.PROG_GRUPO_ARTICULO
			LEFT  JOIN T_PROG_COMPRAS_REP R ON R.REP_ID            = P.PROG_ID_REP
			LEFT JOIN T_PROG_COMPRAS_VINC V ON V.GRUPO_ARTICULO    = P.PROG_GRUPO_ARTICULO AND 
											   P.PROG_ORGANIZACION = V.ORGANIZACION_VENTAS AND
											   P.PROG_OFICINA      = V.OFICINA_VENTAS
			WHERE 
				P.PROG_ORGANIZACION = '".$_POST['org']."' AND 
				P.PROG_FECHA BETWEEN '".Formato_Fecha_M_D_A($_POST['fhIni'])."' AND '".Formato_Fecha_M_D_A($_POST['fhFin'])."' ";
				if($_POST['Asig']!='TODOS'){
				 $sql.=" AND V.ATIENDE = '".$_POST['Asig']."'";
				}
				if($_POST['Cod']!=''){
				 $sql.=" AND P.PROG_GRUPO_ARTICULO = '".$_POST['Cod']."'";
				}
				if($_POST['Tipo']!='T'){
				 $sql.=" AND P.PROG_TIPO = '".$_POST['Tipo']."'";
				}
				if($_POST['Estado']!='T'){
				 $sql.=" AND P.PROG_ESTADO = '".$_POST['Estado']."'";
				}
	//echo $sql;
	echo json_encode(GenerarArray($sql,""));
	mssql_close();	
 }break;
 case 'G_REPRESENTANTE':{
   $sql ="INSERT INTO T_PROG_COMPRAS_REP (REP_GRUPO_ARTICULO,
                                          REP_NOMBRES,
										  REP_CELULAR,
										  REP_EMAIL,
										  REP_CARGO,
										  REP_OFICINA,
										  REP_ORGANIZACION)
                                   VALUES('".$_POST['grupo']."',
									      '".$_POST['nombres']."',
										  '".$_POST['telefono']."',
										  '".$_POST['email']."',
										  '".$_POST['cargo']."',
										  '".$_POST['oficina']."',
										  '".$_POST['org']."')";
   if(mssql_query($sql)){
    echo 1;
   }
   mssql_close();   
 }break;
 case 'S_REPRESENTANTE':{
   
   $sql = "SELECT 
				R.REP_GRUPO_ARTICULO,
				G.DESCRIPCION1 AS NOMBRE_GRUPO,
				UPPER(R.REP_NOMBRES) AS REP_NOMBRES,
				R.REP_CELULAR,
				UPPER(R.REP_CARGO) AS REP_CARGO,
				UPPER(R.REP_EMAIL) AS REP_EMAIL,
				R.REP_FECHA_CREACION,
				R.REP_ID
			FROM T_PROG_COMPRAS_REP R 
			INNER JOIN T_GRUPOS_ARTICULOS G ON R.REP_GRUPO_ARTICULO = G.GRUPO_ARTICULO
			WHERE 
			R.REP_ORGANIZACION = '".$_POST['org']."' AND 
			R.REP_OFICINA = '".$_POST['ofic']."'";
			if($_POST['grp']!=''){
			  $sql .=" AND R.REP_GRUPO_ARTICULO = '".$_POST['grp']."'";
			}
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
 }break;
 case 'S_ASIGNADOS':{
   $sql ="SELECT  
			  V.ID,
			  V.ATIENDE,
			  V.GRUPO_ARTICULO,
			  G.DESCRIPCION1 AS NOMBRE_GRUPO,
			  V.OFICINA_VENTAS,
			  V.ORGANIZACION_VENTAS
			FROM T_PROG_COMPRAS_VINC V 
			INNER JOIN T_GRUPOS_ARTICULOS G ON G.GRUPO_ARTICULO = V.GRUPO_ARTICULO
			WHERE 
			  V.ORGANIZACION_VENTAS = '".$_POST['org']."' AND 
			  V.OFICINA_VENTAS      = '".$_POST['ofic']."'";	
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
 }break;
 case 'INICIO_ATENCION':{
   $sql = "UPDATE T_PROG_COMPRAS SET PROG_INICIO_ATENCION = GETDATE() WHERE PROG_ID='".$_POST['id']."'";
    if(mssql_query($sql)){
    echo 1;
   }
   mssql_close();  
 }break;
  case "ComparaFecha":
        $fecha1 = strtotime(date('d-m-Y'));
		$fecha2 = strtotime($_POST['fh']);
		if($fecha1<=$fecha2){ 
		  echo "0";
		}else{ 
		  echo "1";
		}			
  break;
		
	case 'S_INV_COSTO':{
		$sql="select  
				m.mandt as Mandante,
				a.matkl as GrupoArticulos,
				sum((c.verpr * 100) * m.labst ) as CostoTotal
			from nsdm_v_mard m
			inner join mara      a on a.mandt = m.mandt and a.matnr = m.matnr
			inner join bw_mbew_v c on c.mandt = m.mandt and c.matnr = m.matnr and c.bwkey = m.werks
			where 
				a.matkl like '%".$_POST['grupo']."%' and 
				m.lfgja = '".date('Y')."' and 
				m.werks = '".$_POST['centro']."' and
				m.labst > 0
			group by
				m.mandt,
				a.matkl";
		echo json_encode(generarArrayHana($sql));
		
	}break;
	case 'S_PROM_ROTACION':{
		
		$sql ="SELECT 
				   a.matkl as grupo, 
				  round(  SUM((a.wavwr * 100))/3 ,0) as promedio_3_meses
				FROM vbrp as a 
				INNER JOIN vbrk as b ON
					a.mandt = b.mandt AND
					a.vbeln = b.vbeln AND 
					b.fkart LIKE 'ZF%'
				WHERE 
					a.matkl = '".$_POST['grupo']."' AND 
					a.audat BETWEEN ADD_DAYS( LAST_DAY(ADD_MONTHS(CURRENT_DATE, -4)) ,1) AND LAST_DAY(ADD_MONTHS(CURRENT_DATE, -1)) AND 
					a.vstel = '".$_POST['oficina']."'
				GROUP BY
					  a.matkl";
		echo json_encode(generarArrayHana($sql,''));
	}break;
	case 'S_COMPRAS_ANIO':{
		$sql="select 
				 (sum(g.netpr * a.menge )*100) as val_neto
				from ekbe as a 
				left join mara as b on a.mandt = b.mandt and a.matnr = b.matnr
				left join ekko as e on e.mandt = a.mandt and e.ebeln = a.ebeln
				left join ekpo as g on g.mandt = a.mandt and g.ebeln = a.ebeln and g.ebelp = a.ebelp
				left join makt as c on c.mandt = a.mandt and c.matnr = a.matnr
				left join t023t as d on d.mandt = b.mandt and d.matkl = b.matkl
				left join matdoc as k on k.mandt = a.mandt and k.mblnr = a.belnr and k.mjahr = a.gjahr
				left join mlan as p on  p.mandt = a.mandt and p.matnr = a.matnr and p.aland = 'CO'
				where
				  a.mandt   =  '400'    and
				  e.bukrs   = '".$_SESSION['ses_NumOrg']."' and
				  k.header_counter = 1  and
				  a.bewtp   = 'E' and
				  k.bwart   = '101'      and                   
				  d.matkl = '".$_POST['grupo']."' AND a.WERKS = '".$_POST['centro']."'  AND
				  year (a.budat) = '".date('Y')."'";
	   echo json_encode(generarArrayHana($sql,''));
	}break;
	case 'S_OC':{
		$sql = "select
					a.ebeln as orden,
					(sum(g.netpr * g.menge )*100) as val_neto
				from ekko as a 
				join ekpo as g on g.mandt = a.mandt and g.ebeln = a.ebeln 
				join mara as b on b.mandt = a.mandt and b.matnr = g.matnr
				where
					a.mandt  =  '400'    and
					b.matkl  = '".$_POST['grupo']."' and 
					g.werks  = '".$_POST['centro']."' and 
					a.aedat  = CURRENT_DATE
				group by
					a.ebeln";
	   echo json_encode(generarArrayHana($sql,''));
	 }break;
	case 'REPORTE_CONSOLIDADO':{
		$sql="SELECT 
				  P.PROG_OFICINA AS OFICINA,
				  ISNULL(V.ATIENDE,'S/A') AS ATIENDE,
				  COUNT(P.PROG_ACT_MES) AS ACTIVIDADES,
				  COUNT(P.PROG_TELEFERIAS) AS TELEFERIAS,
				  COUNT(P.PROG_NEGOCIOSVOL) AS NEGOCIOS_VOL,
				  COUNT(P.PROG_BENEFICIOS) AS BENEFICIOS,
				  COUNT(P.PROG_ACT_MES)+COUNT(P.PROG_TELEFERIAS)+COUNT(P.PROG_NEGOCIOSVOL)+COUNT(P.PROG_BENEFICIOS) AS TOTAL
				FROM T_PROG_COMPRAS P
				INNER JOIN T_GRUPOS_ARTICULOS T ON T.GRUPO_ARTICULO    = P.PROG_GRUPO_ARTICULO
				LEFT  JOIN T_PROG_COMPRAS_REP R ON R.REP_ID            = P.PROG_ID_REP
				LEFT JOIN T_PROG_COMPRAS_VINC V ON V.GRUPO_ARTICULO    = P.PROG_GRUPO_ARTICULO AND 
												   P.PROG_ORGANIZACION = V.ORGANIZACION_VENTAS AND
												   P.PROG_OFICINA      = V.OFICINA_VENTAS
				WHERE 
				  P.PROG_ORGANIZACION = '".$_POST['org']."' AND 
				  P.PROG_FECHA BETWEEN '".Formato_Fecha_M_D_A($_POST['fhIni'])."' AND '".Formato_Fecha_M_D_A($_POST['fhFin'])."' 
				GROUP BY 
				  P.PROG_OFICINA,
				  V.ATIENDE
				ORDER BY 
				  P.PROG_OFICINA,   
				  ISNULL(V.ATIENDE,'S/A')";
	//	echo $sql;
		echo json_encode(GenerarArray($sql,""));
	}break;
  
}