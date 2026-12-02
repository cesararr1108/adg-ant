 <?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'B_GRUPOS':{
   $sql = "SELECT GRUPO_ARTICULO,UPPER(DESCRIPCION1) AS DESCRIPCION1,DESCRIPCION2 FROM T_GRUPOS_ARTICULOS";
   echo json_encode(GenerarArray($sql,""));
   mssql_close();
 }break;
 case 'B_LISTAS':{
   $sql = "select
			  l.organizacion_ventas,
			  l.oficina_ventas,
			  l.lista,
			  l.codigo_material,
			  l.descripcion,
			  l.desc_grupo_articulos,
			  l.grupo_articulos,
			  l.iva,
			  cast(l.descuento as numeric(5,2)) as descuento,
			  l.valor_unitario,
			  cast(l.valor_neto as money) as valor_neto,
			  l.stock,
			  l.cod_boni,
			  l.desc_boni,
			  l.mecanica,
			  l.stock_b,
			  l.fecha_fin,
			  l.fecha_ini,
			  l.fecha_fin_desc,
			  l.fecha_ini_desc,
			  l.codigo_ean
			from v_materiales_listas l 
			where   
			  l.lista                   = '".$_POST['lista']."' and 
			  isnull(l.bloqueo_venta,0) = 0 ";
			  if($_POST['oficina']!= '1000' && $_POST['oficina']!= '2000'){
			     $sql.=" and l.oficina_ventas = '".$_POST['oficina']."'";
			  }else{
			     $sql.=" and l.organizacion_ventas = '".$_POST['oficina']."'";
			  }
			  switch($_POST['stock']){//Filtro de Stok
				case 1:{$sql.=" and l.stock > 0";}break;
				case 2:{$sql.=" and l.stock <= 0";}break;
			  } 
			  switch($_POST['ctrl']){//Filtro de Controlados
				case 1:{$sql.=" and l.controlado = 1";}break;
				case 2:{$sql.=" and l.controlado <> 1";}break;
			  } 
			  switch($_POST['inst']){//Filtro de Institucionales
				case 1:{$sql.=" and l.tipo_material = 'ZEPS'";}break;
				case 2:{$sql.=" and l.tipo_material <> 'ZEPS'";}break;
			  } 
			  switch($_POST['bon']){//Filtro de Bonificados
				case 1:{$sql.=" and l.cod_boni <> 'N/A'";}break;
				case 2:{$sql.=" and l.cod_boni = 'N/A'";}break;
			  } 
			  /*switch($_POST['stockBon']){//Filtro de Bonificados stock
				case 1:{$sql.=" and l.stock_b > 0";}break;
				case 2:{$sql.=" and l.stock_b = 0";}break;
			  }*/
			  if($_POST['grupo']!='0'){//Filtro de grupo de articulos
				$sql.=" and l.grupo_articulos = '".$_POST['grupo']."'";
			  } 
			  switch($_POST['dcto']){//Filtro de Descuentos
				case 1:{$sql.=" and l.descuento > 0";}break;
				case 2:{$sql.=" and l.descuento = 0";}break;
			  } 
			  
			    
	  $sql.=" order by
			  l.descripcion";
	   //echo $sql;
	  echo json_encode(GenerarArray($sql,""));
	 mssql_close();
 }break;
 case "B_LISTAS_OP":
       $sql = "select
				  l.oficina_ventas,
				  l.codigo_material,
				  l.descripcion,
				  l.grupo_articulos,
				  l.iva,
				  l.valor_unitario,
				  l.stock
				from v_materiales_listas l 
			where   
			  l.lista                   = '".$_POST['lista']."' and 
			  isnull(l.bloqueo_venta,0) = 0 ";
			  if($_POST['oficina']!=0){
			     $sql.=" and l.oficina_ventas = '".$_POST['oficina']."'";
			  }else{
			     $sql.=" and l.organizacion_ventas = '".$_SESSION["ses_NumOrg"]."'";
			  }
			  switch($_POST['stock']){//Filtro de Stok
				case 1:{$sql.=" and l.stock > 0";}break;
				case 2:{$sql.=" and l.stock <= 0";}break;
			  } 
			  switch($_POST['ctrl']){//Filtro de Controlados
				case 1:{$sql.=" and l.controlado = 1";}break;
				case 2:{$sql.=" and l.controlado <> 1";}break;
			  } 
			  switch($_POST['inst']){//Filtro de Institucionales
				case 1:{$sql.=" and l.tipo_material = 'ZEPS'";}break;
				case 2:{$sql.=" and l.tipo_material <> 'ZEPS'";}break;
			  } 
			  if($_SESSION["ses_RolesId"]==9 || $_SESSION["ses_RolesId"]==11){
				  $sql.=" and l.codigo_sap_pro IN (SELECT CODIGO_SAP FROM T_TERCEROS WHERE ";
				 
				 switch(trim($_SESSION["ses_NitPro"])){
                   case '817001644':{$sql.= "nit like('%817001644%') OR nit like('%800226384%') OR 
				                           nit like('%830010337%') OR nit like('%860000753%') )";}break;//GENFAR-SANOFY-MEDLEY
				   case '900735454':{$sql.= "nit like('%900735454%') OR nit like('%830109901%') )";}break;//PADEL   - 3Q
				   case '800174633':{$sql.= "nit like('%800174633%') OR nit like('%860074358%') )";}break;//BUSSIE  - LABINCO
				   case '890902165':{$sql.= "nit like('%890902165%') OR nit like('%900436298%') )";}break;//LAPROFF - LEBRIUT
				   case '800168135':{$sql.= "nit like('%800168135%') OR nit like('%900136364%') )";}break;//FARPAQ  - PFFARMACEUTICA
				   case '860501437':{$sql.= "nit like('%860501437%') OR nit like('%800194450%') )";}break;//ARMOFAR - QUIMICA PATRIC
				   case '900145434':{$sql.= "nit like('%900145434%') OR nit like('%900710313%') )";}break;//UNIDOS NAC. - LAB. BIO LINE
				   case '890300684':{$sql.= "nit like('%890300684%') OR nit like('%900253413%') )";}break;//RECKIT. - MEAD JOHNSONS
				   //transferencista SUPERNUMERARIA VOSPINA --VALENTINA 
				   case "999999":
				           //padel && 3Q
				           $sql.= "  
						          nit like('%900735454%') OR
						          nit like('%830109901%') OR
						          nit like('%860507994%') OR
							      nit like('%900828998%') OR
								  nit like('%805030336%') )";
				break;
				case "888888":
				       $sql.= "     /*UNILEVER*/
						          nit like('%860002518%') OR
								  /*CRUZ AZUL*/
						          nit like('%900703991%') OR
								  /*BAYER*/
						          nit like('%860001942%') )";
				break;
				   default :{$sql.=" NIT LIKE('%".$_SESSION["ses_NitPro"]."%')) ";}break;//DEFAULT
				 }
				   
			  }
			    
	  $sql.=" order by
			  l.descripcion";
	  echo json_encode(GenerarArray($sql,""));
	 mssql_close();
 break;
}