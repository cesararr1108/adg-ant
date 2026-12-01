<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
     case 'B_INFO_MATERIAL':{
     $sp  = mssql_init('P_LOTES_MATERIALES_S');
	        mssql_bind($sp, '@CODIGO', mb_strtoupper($_POST["cod"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ORG', mb_strtoupper($_POST["org"], "UTF-8"), SQLVARCHAR, false, false);					   
     $r   = mssql_execute($sp);
	 while($row = mssql_fetch_array($r)){
		    $ruta = '';
			if(file_exists('../../FotosProductos/'.$row["CODIGO_MATERIAL"].'.png')){
			  $ruta = '../../FotosProductos/'.$row["CODIGO_MATERIAL"].'.png';
			}else{
			  $ruta = '../../FotosProductos/no_imagen.png';
			}
			$datos[]=array(
			                  'CODIGO_MATERIAL'      => $row["CODIGO_MATERIAL"],
							  'DESCRIPCION'          => utf8_encode($row["DESCRIPCION"]),
							  'DESCRIPCION2'         => utf8_encode($row["DESCRIPCION2"]),
							  'LAB'                  => utf8_encode($row["LAB"]),
							  'CODIGO_SAP'           => $row["CODIGO_SAP"],
							  'CONTROLADO'           => $row["CONTROLADO"],
							  'INSTITUCIONAL'        => $row["INSTITUCIONAL"],
							  'INVIMA'               => $row["INVIMA"],
							  'BLOQUEO_VENTA'        => $row["BLOQUEO_VENTA"],
							  'EAN'                  => $row["EAN"],
							  'CENTRO_SUMINISTRADOR' => $row["CENTRO_SUMINISTRADOR"],
							  'ALMACEN'              => $row["ALMACEN"],
							  'STOCK'                => $row["STOCK"],
							  'LOTE'                 => $row["LOTE"], 
							  'EMBALAJE'             => $row["EMBALAJE"],
							  'VENCIMIENTO'          => $row["VENCIMIENTO"],
							  'FECHA_CREACION'       => $row["FECHA_CREACION"],
							  'DIAS_CREACION'        => $row["DIAS_CREACION"],
							  'RUTA'                 => $ruta
						  );
	   }//while
	 echo json_encode($datos);
	 mssql_free_result($r);
	 mssql_close(); 
 }break;
	/*busqueda de clientes */
	case "S_CLIENTE":
		
	 $sw=$_POST["sw"];	
		
		
	 $sql = "
				select top 10 
				case 
				  when t.nombres is not null then  t.nit+' '+upper(t.nombres) 
				  else t.nit+' '+upper(t.razon_comercial) 
				end as value,
				t.nombres,
				case 
					 when t.razon_comercial='' OR t.razon_comercial IS NULL then upper(t.nombres)
				else upper(t.razon_comercial)
				end as razon_comercial ,
				t.codigo_sap,
				t.nit,
				t.email,
				isnull(t.telefono1,'-') 	as telefonos,
				isnull(t.cupo_credito,0) 	as cupo_credito,
				t.direccion,
				isnull(t.ciudad,'N/A') 		as ciudad,
				o.oficina_ventas 			as bodega,
				case 
				   when o.oficina_ventas = '1100' then 'MONTERIA'
				   when o.oficina_ventas = '1200' then 'CARTAGENA'
				   when o.oficina_ventas = '2100' then 'MEDELLIN'
				   when o.oficina_ventas = '2200' then 'BOGOTA'
				end as bodega_desc,
				o.lista,
				o.condicion_pago, 
				isnull(v.nombres,'NA') 		as vendedor,
				isnull(l.nombres,'NA') 		as televendedor,
				o.institucional,
				e.email 					as email_zona,
				c.dias 						as dias_pago
				from t_terceros t    WITH (INDEX(IX_T_TERCEROS_CBM_005)) 
				inner join t_terceros_organizacion o on o.codigo_sap  = t.codigo_sap 
				left join t_terceros               v on v.codigo_sap  = o.codigo_vendedor
				left join t_terceros               l on l.codigo_sap  = o.codigo_televendedor
				left join t_zonas_email            e on e.zona_ventas = o.zona_ventas
				left join t_condiciones_pago       c on c.condicion   = o.condicion_pago ";
		
		$sql.="    where
					o.organizacion_ventas = ".$_SESSION["ses_NumOrg"]." and 
					isnull(t.bloqueo,0)   = 0  and
					o.canal_distribucion  = 20 and ";
				
				if($sw=='' || $sw=='n'){
					if($sw=='n'){
						$sql.=" t.nit like('".$_POST["term"]."%') or t.codigo_Sap like('".$_POST["term"]."%') ";
					}else{
						$sql.= "(".palabras_terceros(utf8_decode(strtoupper($_POST["term"])),'t')." )";
					}					
				}else{
					$sql.=" t.codigo_sap='".$_POST["term"]."' ";
				}		
		

		$sql.=" union 

				select top 10
				case when isnull(upper(l.RAZON_COMERCIAL),'')='' then l.nit+' '+UPPER(l.nombres+' '+l.apellidos) else l.nit+' '+upper(l.razon_comercial) end as value,
				upper(l.nombres) as nombres,
				l.razon_comercial,
				'10242273' 		as codigo_sap,
				l.nit,
				l.email,
				l.telefono1 	as telefonos,
				'0' 			as cupo_credito,
				l.direccion,
				'' 				as ciudad,
				l.oficina_ventas,
				case 
				   when l.oficina_ventas = '1100' then 'MONTERIA'
				   when l.oficina_ventas = '1200' then 'CARTAGENA'
				   when l.oficina_ventas = '2100' then 'MEDELLIN'
				   when l.oficina_ventas = '2200' then 'BOGOTA'
				end 			as bodega_desc,
				lista='64',
				'' 				as condicion_pago,
				'NA' 			as vendedor,
				'NA' 			as televendedor,
				0 as institucional,
				l.email 		as email_zona,
				0 				as dias_pago

				from t_terceros_laf l ";
				//echo  $sql;
			$sql.=" where l.organizacion = ".$_SESSION["ses_NumOrg"]." and ";
		
			if($sw=='' || $sw=='n'){
				
				if($sw=='n'){
						$sql.=" l.nit like('".$_POST["term"]."%') ";
				}else{
						$sql.= "(".palabras_terceros(utf8_decode(strtoupper($_POST["term"])),'l')." )";
					}					
			}else{
					$sql.=" l.nit='".$_POST["term"]."' ";
				}	
		
		    $Query= GenerarArray($sql,"");
			echo json_encode($Query);
		
	mssql_close();			
	break;
	case "S_MEDICO_AUTO":
			
		$_POST["term"]=trim($_POST["term"]);
		
		$sql="
				SELECT 
				M.ID,
				M.NOMBRES,
				M.NIT,
				E.DESCRIPCION AS ESPECIALIDAD,
				M.SECRETARIA,
				M.CONSULTORIO
				FROM T_TERCEROS_MEDICOS M
				INNER JOIN T_TERCEROS_MEDICOS_ESPECIALIDAD E ON E.ID=M.ID_ESPECIALIDAD ";
		
		$sql.=" WHERE M.NIT+M.NOMBRES+E.DESCRIPCION LIKE('%".trim($_POST["term"])."%') AND M.ORGANIZACION_VENTAS='".$_POST["org"]."' ORDER BY M.NOMBRES";
		
		$exe=mssql_query($sql);
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			
			$datos[]=array(
				'value'			=>$r["NIT"]." - ".utf8_encode($r["NOMBRES"])." ".utf8_encode($r["ESPECIALIDAD"]),
				'id'			=>$r["ID"],
				'nit'			=>$r["NIT"],
				'nombres'		=>utf8_encode($r["NOMBRES"]),
				'especialidad'	=>utf8_encode($r["ESPECIALIDAD"]),
				'secretaria'	=>utf8_encode($r["SECRETARIA"]),
				'consultorio'	=>utf8_encode($r["CONSULTORIO"])
			);
		}
		
		echo json_encode($datos);
		
	break;	
	case 'B_DESTINATARIO':
		
		 $respuesta=array();
		
		 if(!isset($_POST["codSap"])){
			 
			 $respuesta[]=array(
			 	 'error'	=>true,
				 'mensaje'	=>'No se envio el codigo sap del cliente',
				 'data'		=>null
			 );
			 echo json_encode($respuesta);
			 return;
		 }
		

		
		
		 $sql="select 
				  d.id,
				  d.direccion+' - '+s.descripcion+' - '+c.descripcion as direccion
				from t_terceros_dir d 
				inner join t_departamentos s on s.departamento = d.departamento
				inner join t_ciudades c on c.ciudad = d.ciudad and c.departamento = d.departamento  
				where 
				d.CODIGO_SAP = '".mb_strtoupper($_POST["codSap"], "UTF-8")."'";
		$datos=GenerarArray($sql,'');
		
			
			$respuesta[]=array(
				'error'		=>false,
				'mensaje'	=>'Transaccion exitosa',
				'data'		=>json_encode(GenerarArray($sql,''))
			);
			

		echo json_encode($respuesta);  
		mssql_close();
	break;
    case 'B_PRODUCTOS':
		
		 $_POST["desc"]=trim($_POST["desc"]);
		
		 $sql_prev=mssql_query(" select codigo_material from t_materiales_ean where codigo_material='".$_POST["desc"]."' or ean='".$_POST["desc"]."'");
		 $cod_material='0';
		
		
		 while($c=mssql_fetch_array($sql_prev)){
			 
			 $cod_material=$c["codigo_material"];
			 
		 }
		 
		 //echo " select codigo_material from t_materiales_ean where codigo_material='".$_POST["desc"]."' or ean='".$_POST["desc"]."'";
		
		 if($_POST['TipoPed'] == 'N'){
			 
				 switch($_SESSION["ses_DepId"]){
						case '1' :{ $clase = 'ZPWA';}break;//Administrativos
						case '2' :{ $clase = 'ZPWA';}break;//Administrativos
						case '3' :{ $clase = 'ZPWV';}break;//Vendedores
						case '4' :{ $clase = 'ZPWA';}break;//Administrativos
						case '5' :{ $clase = 'ZPWA';}break;//Administrativos
						case '6' :{ $clase = 'ZPWA';}break;//Administrativos
						case '7' :{ $clase = 'ZPWA';}break;//Administrativos
						case '8' :{ $clase = 'ZPWA';}break;//Administrativos
						case '9' :{ $clase = 'ZPWP';}break;//Proovedor
						case '10':{ $clase = 'ZPWC';}break;//Clientes
						case '11':{ $clase = 'ZPWT';}break;//Transferencistas internas
						case '12':{ $clase = 'ZPWL';}break;//Televendedores
						case '13':{ $clase = 'ZPWT';}break;//Transferencistas Externas
				 }
		 }else{
		   $clase = 'ZPIC';
		 }
	 $sql = "select top 80
			  m.codigo_material,
			  m.descripcion,
			  m.valor_unitario,
			  m.iva,
			  m.descuento,
			  m.stock ,
			  cast(m.valor_neto as money) as valor_neto,
			  cast(m.valor_bruto as money) as valor_bruto,
			  isnull(m.bonificado,'0') as bonificado,
			  m.desc_bonificado,
			  m.desc_bonificado_n,
			  isnull(m.stock_bonificado,0) as stock_bonificado,
			  m.cant_bonificado,
			  m.cant_regular,
			  m.condicion_b,
			  m.stock_prepack,
			  cant_pedido = isnull((select d.cantidad    from t_pedidos_detalle_tmp d where d.codigo = m.codigo_material and d.numero = ".$_POST["numero"]."),0),
			  id_pedido   = isnull((select d.id          from t_pedidos_detalle_tmp d where d.codigo = m.codigo_material and d.numero = ".$_POST["numero"]."),0),
			  vlr_pedido  = isnull((select d.valor_total from t_pedidos_detalle_tmp d where d.codigo = m.codigo_material and d.numero = ".$_POST["numero"]."),0),
			  isnull(m.grupo_articulos,'NA') as grupo_articulos,
			  descuento_adg = isnull((select top 1 d.descuento from t_descuentos_adg d 
										where  
										  d.codigo_material = m.codigo_material and
										  (d.clase_pedido = '".$clase."' or d.clase_pedido = '*') and
										  (d.lista = m.lista or d.lista = '*') and
										  (d.oficina_ventas = m.oficina_ventas or d.oficina_ventas = '*') and
										  d.organizacion_ventas = m.organizacion_ventas and 
										  cast (d.fecha_inicial as date) <= cast (getdate() as date) and 
										  cast (d.fecha_final   as date) >= cast (getdate() as date)),0)
			from V_MATERIALES_LAF m  ";
	
		
			$sql.=" where
						isnull(m.bloqueo_venta,0) = 0 and 
						isnull(m.anulada,0)       = 0 and							
						m.oficina_ventas          = '".$_POST["bodega"]."' and
						m.lista                   = '".$_POST["lista"]."' ";
		    if($_POST["f_sto"] == 1){$sql .= " and m.stock > 0";}
		    if($cod_material=='0'){
			  $sql.=" and ".palabras_materiales(strtoupper($_POST["desc"]),'m'); 
		    }else{
			  $sql.=" and m.codigo_material='".$cod_material."'";
		    }
		
		   
			//Restriccion de codigos plan odontologos 11000
			if($_SESSION['ses_RolesId'] == '53' ||  //Vendedor LAF
			   $_SESSION['ses_RolesId'] == '54'     //Transferencista LAF
			){
			  $sql .=" and m.tipo_material in('ZFAR','ZFAO','ZOBS','ZFAL','ZREG','ZEPS','ZFEV')";
			}else{
			  $sql .=" and m.tipo_material in('ZFAR','ZFAO','ZOBS','ZFAL','ZREG','ZEPS','ZFEV')";
			}
			$sql.=" and (m.valor_unitario > 0 or m.tipo_material = 'ZOBS')";
			
			//restriccion para productos de Henkel canal tradicional usuarios internos
			if(($_SESSION['ses_RolesId']!= '12' &&//Televendedores
			    $_SESSION['ses_RolesId']!= '14' &&//Vendedores
			    $_SESSION['ses_RolesId']!= '1'  &&//Administrador
			    $_SESSION["ses_NitPro"] != '860000751')//restriccion para productos de Henkel canal tradicional - transferencistas
			 ){
			  $sql.=" and m.grupo_articulos <> 'ROMA2570' 
			          and m.grupo_articulos <> 'HENK1301'"; 
			}
			//validacion para que traiga solo los productos corresponientes al laboratorio para el caso de transferencistas y proveedores
	        if($_SESSION['ses_RolesId'] == 11 or  //Transferencistas
			   $_SESSION['ses_RolesId'] == 9  or  //Proveedores
			   $_SESSION['ses_RolesId'] == 54    //Transferencistas LAF
			){ 
				 switch($_SESSION["ses_NitPro"]){
                   case '817001644' :{$w = "nit like('%817001644%') OR nit like('%800226384%') OR  
				                            nit like('%830010337%') OR nit like('%60003476%')";}break;//GENFAR-SANOFY-MEDLEY
				   case '900735454' :{$w = "nit like('%900735454%') OR nit like('%830109901%')";}break;//PADEL   - 3Q
				   case '800174633' :{$w = "nit like('%800174633%') OR nit like('%860074358%')";}break;//BUSSIE  - LABINCO
				   case '890902165' :{$w = "nit like('%890902165%') OR nit like('%900436298%')";}break;//LAPROFF - LEBRIUT
				   case '800168135' :{$w = "nit like('%800168135%') OR nit like('%900136364%')";}break;//FARPAQ  - PFFARMACEUTICA
				   case '860501437' :{$w = "nit like('%860501437%') OR nit like('%800194450%')";}break;//ARMOFAR - QUIMICA PATRIC
				   case '900145434' :{$w = "nit like('%900145434%') OR nit like('%900710313%')";}break;//UNIDOS NAC. - LAB. BIO LINE
				   case '890300684' :{$w = "nit like('%890300684%') OR nit like('%900253413%') OR nit like('%9012034074%')";}break; 
				   case '860001942' :{$w = "nit like('%900716452%') OR nit like('%860001942%')";}break;//BAYER -EXCELTIS
				   case '89030146'  :{$w = "nit like('%89030146%')  OR nit like('%900238878%')";}break; //LAFRANCOL - SUNSTAR
				   case '811000967' :{$w = "nit like('%811000967%') OR nit like('%860001642%')";}break; //REMO - LICOL
				   case '900809229' :{$w = "nit like('%900809229%') OR nIt lIke('%900786357%')";}break;//GSK && PFIZER
				   case '9012034074':{$w = "nit like('%901203407%') OR nIt lIke('%900253413%')";}break;//RB HEALTH - Mead Johnson 				   
				   case '800232359' :{$w = "nit like('%800232359%') OR nIt lIke('%900303567%')";}break;//BCN - FAES 
				   //transferencista SUPERNUMERARIA VOSPINA --VALENTINA 
				   case "999999":  //padel && 3Q
				           $w = "  
						          nit like('%900735454%') OR
						          nit like('%830109901%') OR
						          nit like('%860507994%') OR
							      nit like('%900828998%') OR
								  nit like('%805030336%') ";
				   break; 
			       case "888888":
				       $w = "     /*UNILEVER*/
						          nit like('%860002518%') OR
								  /*CRUZ AZUL*/
						          nit like('%900703991%') OR
								  /*BAYER*/
						          nit like('%860001942%')";
				   break;
				   default :{$w = "nit like('%".$_SESSION["ses_NitPro"]."%')";}break;//DEFAULT
				 }
			     $sql .= " and m.codigo_sap in(select codigo_sap from t_terceros where ".$w." ) ";
		   }
		    //validacion para productos institucionales dependiendo de la condicion del cliente
			if($_POST["eps"]=='NO'){$sql .= " and m.institucional = 0";}
			//validacion para productos controlados dependiendo de la condicion del cliente
			if($_POST["ctrl"]=='NO'){$sql .= " and m.controlado = 0";}
			//Filtro de busqueda para disponibilidad de inventario
			//if($_POST["f_sto"] == 1){$sql .= " and m.stock > 0";}
			//Filtro de busqueda para descuentos
			if($_POST["f_dto"] == 1){$sql .= " and m.descuento > 0";}
			//Filtro de busqueda para productos bonificados 
			if($_POST["f_bon"] == 1){$sql .= " and isnull(m.bonificado,'0') <> '0' and isnull(m.stock_bonificado,0)>0";}
			//Validacion de codigos 8000 para que los clientes no los pueda visualizar
			if($_SESSION['ses_RolesId'] == 10){$sql .=" and m.codigo_material not like '8000%'";}
			
			//Se validan productos de venta exclusiva interna - bloqueo externo	 - 17-03-2020 - CBM		
			if(//$_SESSION['ses_RolesId'] == 9  || //Proveedores
			   //$_SESSION['ses_RolesId'] == 11 || //Transferencistas
			   $_SESSION['ses_RolesId'] == 10    //Clientes
			   ){$sql .=" and m.bloqueo_externo = 0";}
			//------------------------------------------------------------------

		$q = mssql_query($sql);
		//echo $sql;
		//return ;
		
		$datos=array();
	
	    while($row = mssql_fetch_array($q)){
			if($row['descuento_adg']>0){
			   $neto = round(($row["valor_unitario"]*(1-(($row["descuento"]+$row["descuento_adg"])/100)))*(1+($row["iva"]/100)),0);
			}else{
			   $neto = $row['valor_neto'];
			}
		   $datos[]=array(
		            		 'codigo_material'		=>$row["codigo_material"],
							 'descripcion'    		=>utf8_encode(trim($row["descripcion"])).' - '.utf8_decode(trim($row["grupo_articulos"])),
							 'valor_unitario' 		=>$row["valor_unitario"],
							 'iva'            		=>$row["iva"],
							 'descuento'      		=>($row["descuento"]+$row["descuento_adg"]),
							 'stock'          		=>$row["stock"],							 
							 'valor_neto'     		=>$neto,
							 'valor_bruto'    		=>$row["valor_bruto"],
							 'bonificado'     		=>$row["bonificado"],
							 'desc_bonificado_n'    =>utf8_encode($row["desc_bonificado_n"]),
							 'stock_bonificado'     =>$row["stock_bonificado"],
							 'cant_bonificado'      =>$row["cant_bonificado"],
							 'cant_regular'     	=>$row["cant_regular"],
							 'condicion_b'     		=>$row["condicion_b"],
							 'stock_prepack'        =>$row["stock_prepack"],
							 'cant_pedido'          =>$row["cant_pedido"],
							 'id_pedido'            =>$row["id_pedido"],
							 'vlr_pedido'           =>$row["vlr_pedido"],
							 'fecha_inicio'         =>'',
							 'fecha_fin'            =>'',
							 'lista'				=>'',
							 'oficina_ventas'       =>'',
							 'anulado'              =>'',
							 'grupo_articulos'      =>utf8_decode(trim($row["grupo_articulos"])),
							 'descuento_adg'        => $row["descuento_adg"],
					 );
		   //print_r($datos);
	    }
	   
	 echo json_encode($datos);
	// mssql_free_result($q);
	 mssql_close();		

    break;
	 case "B_EAN":
					$sql="SELECT 
							CODIGO_MATERIAL,
							EAN 
							FROM T_MATERIALES_EAN
							WHERE ISNULL(EAN,'0')<>'0' AND  ISNULL(ANULADO,0)=0
				";	
				$q  = mssql_query($sql);
				$arr_ean=array();
				while($e = mssql_fetch_array($q)){
					$arr_ean[]=array(
									 'ean'            =>utf8_encode(trim($e["EAN"])),
									 'codigo_material'=>(trim($e["CODIGO_MATERIAL"]))
					);	
				}//w
				echo json_encode($arr_ean);
				mssql_free_result($q);
				mssql_close();
	 break;
	 case 'S_PEDIDO_DETALLE':
		 $sp  = mssql_init('P_PEDIDO_DETALLE_LAF_S');
				mssql_bind($sp, '@NUMERO', mb_strtoupper($_POST["numero"], "UTF-8"), SQLINT4, false, false);					   
		 $r   = mssql_execute($sp);
		 echo json_encode(GenerarArray($r,'SP'));
		 mssql_close();
	 break;
	 case 'S_TEMPORALES':
		 $sp = mssql_init('P_PEDIDO_ENCABEZADO_LAF_S'); 	
			   mssql_bind($sp, '@USUARIO', $_SESSION['ses_Login'], SQLVARCHAR, false, false);
			   mssql_bind($sp, '@ORG', $_SESSION['ses_NumOrg'], SQLVARCHAR, false, false);
		 $r  = mssql_execute($sp);
		 echo json_encode(GenerarArray($r,'SP'));
		 mssql_close();
	 break;
	 case 'S_VERIFICA_PEDIDO':{
		  $sql = "select numero from t_pedidos_tmp where numero = ".$_POST['num'];
		  echo json_encode(GenerarArray($sql,'C'));
		  mssql_close();
	 }break;
		
	 case 'I_PEDIDO_ENCABEZADO':
		 $id    = "" ;
		 $clase = 'ZLAF';
		 $sp  = mssql_init('P_PEDIDO_ENCABEZADO_I');
				mssql_bind($sp, '@ORGANIZACION_VENTAS',mb_strtoupper($_POST["organizacion_ventas"], "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@OFICINA_VENTAS',mb_strtoupper($_POST["oficina_ventas"], "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLASE',mb_strtoupper($clase, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@CANAL_DISTRIBUCION',mb_strtoupper($_POST["canal_distribucion"], "UTF-8"), SQLINT4, false, false);
				mssql_bind($sp, '@CODIGO_SAP',mb_strtoupper($_POST["codigo_sap"], "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@DESTINATARIO',mb_strtoupper($_POST["codigo_sap"], "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@USUARIO',utf8_decode($_SESSION['ses_Login']), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@CODIGO_DIRECCION',$_POST['destinatario'], SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);						   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
	 break;
	 case 'D_PEDIDO':
		   $sp = mssql_init('P_PEDIDO_ENCABEZADO_D'); 	
				 mssql_bind($sp, '@NUMERO',$_POST['numero'], SQLINT4, false, false);
				 mssql_bind($sp, '@USUARIO',$_SESSION['ses_Login'], SQLVARCHAR, false, false);
				 mssql_bind($sp, '@OPCION',$_POST['opc'], SQLINT4, false, false);
				 if(mssql_execute($sp)){echo 0;}else{echo 1;}
	 break;
	 case 'I_PEDIDO_DETALLE':
		 $id  = "" ;
		 $sp  = mssql_init('ZP_PEDIDO_DETALLE_I');
				mssql_bind($sp, '@NUMERO',     $_POST["NumPed"],       SQLINT4,    false, false);	
				mssql_bind($sp, '@CODIGO',     $_POST["codigo"],       SQLVARCHAR, false, false);
				mssql_bind($sp, '@CANTIDAD',   $_POST["cant"],         SQLINT4,    false, false);	
				mssql_bind($sp, '@VALOR',      $_POST["vlr_unitario"], SQLINT4,    false, false);
				mssql_bind($sp, '@VALOR_TOTAL',$_POST["vlr_total"],    SQLINT4,    false, false);
				mssql_bind($sp, '@DESCUENTO',  $_POST["descuento"],    SQLFLT8 ,   false, false);	
				mssql_bind($sp, '@IVA',        $_POST["iva"],          SQLINT4,    false, false);
				mssql_bind($sp, '@NOTA',       mb_strtoupper("-"),     SQLVARCHAR, false, false);	
				mssql_bind($sp, '@OFICINA',    $_POST["oficina"],      SQLVARCHAR, false, false);	
				mssql_bind($sp, '@LISTA',      $_POST["lista"],        SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',         $id,                    SQLINT4,    true,  false);			
				mssql_bind($sp, '@CANAL',      $_POST["canal"],        SQLVARCHAR, false, false);						   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
	 break;
	 case 'U_PEDIDO_DETALLE':
		  $sp = mssql_init('ZP_PEDIDO_DETALLE_U'); 
				mssql_bind($sp, '@CANTIDAD',    $_POST['cant'],     SQLINT4,    false, false);
				mssql_bind($sp, '@ID',          $_POST['idfila'],   SQLINT4,    false, false);	
				mssql_bind($sp, '@VALOR_TOTAL', $_POST['vlr_total'],SQLINT4,    false, false);	
				mssql_bind($sp, '@NUMERO',      $_POST['numero'],   SQLINT4,    false, false);
				mssql_bind($sp, '@CODIGO',      $_POST["codigo"],   SQLVARCHAR, false, false);
				mssql_bind($sp, '@OFICINA',     $_POST["oficina"],  SQLVARCHAR, false, false);	
				mssql_bind($sp, '@LISTA',       $_POST["lista"],    SQLVARCHAR, false, false);
				mssql_bind($sp, '@CANAL',       $_POST["canal"],    SQLVARCHAR, false, false);					
				mssql_execute($sp);
		  mssql_close();
	 break;
	 case 'D_PEDIDO_DETALLE':
		  //print_r($_POST);
		  $sp = mssql_init('ZP_PEDIDO_DETALLE_D'); 
				mssql_bind($sp, '@ID',      $_POST['idfila'],  SQLINT4,    false, false);	
				mssql_bind($sp, '@NUMERO',  $_POST['numero'],  SQLINT4,    false, false);
				mssql_bind($sp, '@CODIGO',  $_POST["codigo"],  SQLVARCHAR, false, false);
				mssql_bind($sp, '@OFICINA', $_POST["oficina"], SQLVARCHAR, false, false);
				mssql_bind($sp, '@LISTA',   $_POST["lista"],   SQLVARCHAR, false, false);
				mssql_bind($sp, '@CANAL',   $_POST["canal"],   SQLVARCHAR, false, false);	
		 $exce = mssql_execute($sp);
		 if($exce){
			echo 1;
		 }else{
		   echo 0;	
		 }
		 mssql_close();
	 break;
	 case 'VERIFY_PEDIDO':
		$sql = "SELECT
					CASE 
					 WHEN ISNULL(P.TRANSFERIDO, 0) = 0 AND ISNULL(P.NUMERO_SAP,0) = 0 THEN 0
					 ELSE 1
					END AS ESTADO
				FROM T_PEDIDOS_TMP P
				WHERE P.NUMERO = '".trim($_POST['numTMP'])."'";
		 echo json_encode(GenerarArray($sql,''));
		 mssql_close();
	 break;
	 case "V_UTL_COD":
			
		$numero=$_POST["numero"];
		$cont	=0;
		$sql=mssql_query("
							SELECT 
							*
							FROM T_PEDIDOS_DETALLE_TMP
							WHERE NUMERO=".$numero." ");
		while($r=mssql_fetch_array($sql)){
			$cont++;
		}
		
		if($cont==0){
			$delete=mssql_query(" DELETE FROM T_LAF_PEDIDOS_ENC WHERE NUMERO_TMP =".$numero);
		}
		
	 break;
	 /************************MEDICOS LAF*************************************/
	 case 'B_MEDICOS_ESPECIALIDAD':
		  $sql ="SELECT ID, DESCRIPCION FROM T_TERCEROS_MEDICOS_ESPECIALIDAD";
		 echo json_encode(GenerarArray($sql,''));
		 mssql_close();
	 break;
		
	case "I_MEDICO":
		
			  $id=0;
			  $respuesta=array();
			  $fecha='01-01-1900';	
				
				
				if(trim($_POST["medico_fnace"])!=''){
					$fecha=explode("/",$_POST["medico_fnace"]);
			  		$fecha=$fecha[1].'-'.$fecha[0].'-'.$fecha[2];
				}
					

			  $id_usu=$_SESSION["ses_Id"];
			
			  $sp = mssql_init('P_TERCEROS_MEDICOS_I'); 
				mssql_bind($sp, '@ORGANIZACION_VENTAS', $_POST['org'],       		SQLVARCHAR,    false, false);
				mssql_bind($sp, '@OFICINA_VENTAS',      $_POST['oficina'],   		SQLVARCHAR,    false, false);	
				mssql_bind($sp, '@ID_ESPECIALIDAD', 	$_POST['especialidad'],		SQLINT4,    	false, false);	
				mssql_bind($sp, '@NIT',      			$_POST['identificacion'],   SQLVARCHAR,    false, false);
				mssql_bind($sp, '@NOMBRES',      		$_POST["nombres"],   		SQLVARCHAR, false, false);
				mssql_bind($sp, '@TELEFONO',     		$_POST["telefono"],  		SQLVARCHAR, false, false);	
				mssql_bind($sp, '@EMAIL',       		$_POST["medico_email"],    	SQLVARCHAR, false, false);
				mssql_bind($sp, '@CELULAR',       		$_POST["medico_celular"],   SQLVARCHAR, false, false);
				mssql_bind($sp, '@CIUDAD',       		$_POST["medico_ciudad"],    SQLVARCHAR, false, false);
				mssql_bind($sp, '@DEPARTAMENTO',       	$_POST["medico_dpto"],    	SQLVARCHAR, false, false);
				mssql_bind($sp, '@DIRECCION',       	$_POST["medico_direccion"], SQLVARCHAR, false, false);
				mssql_bind($sp, '@CONSULTORIO',       	$_POST["medico_consultorio"],   SQLVARCHAR, false, false);	
				mssql_bind($sp, '@SECRETARIA',       	$_POST["medico_secretaria"], 	SQLVARCHAR, false, false);
				mssql_bind($sp, '@FECHA_NACIMIENTO',    $fecha, 						SQLVARCHAR, false, false);
				mssql_bind($sp, '@LATITUD',    			$_POST["latitud"], 				SQLVARCHAR, false, false);
				mssql_bind($sp, '@LONGITUD',    		$_POST["longitud"], 			SQLVARCHAR, false, false);
				mssql_bind($sp, '@EMAIL_SECRE',    		$_POST["mdecio_email_secre"], 	SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID_USUARIO'		, 	$id_usu,						SQLINT4,    false, false);
				mssql_bind($sp, '@ID',       			$id, SQLINT4, true, false);
				$res=mssql_execute($sp);
		
				if($res){

					if($id>0){
						$respuesta[]=array(
							'error'		=>false,
							'mensaje'	=>'Transaccion exitosa!',
							'id'		=>$id
						);
					}
				}else{
						$respuesta[]=array(
							'error'		=>true,
							'mensaje'	=>'Error al insertar el medico!',
							'id'		=>0
						);				
				}

			  echo  json_encode($respuesta);

			  mssql_close();		
		
	break;
		
	case "U_MEDICO":
		
	
			  $respuesta=array();
						
			  $fecha=explode("/",$_POST["medico_fnace"]);
			  $fecha=$fecha[1].'-'.$fecha[0].'-'.$fecha[2];
			
			  $sp = mssql_init('P_TERCEROS_MEDICOS_U'); 
				mssql_bind($sp, '@ORGANIZACION_VENTAS', $_POST['org'],       		SQLVARCHAR,    false, false);
				mssql_bind($sp, '@OFICINA_VENTAS',      $_POST['oficina'],   		SQLVARCHAR,    false, false);	
				mssql_bind($sp, '@ID_ESPECIALIDAD', 	$_POST['especialidad'],		SQLINT4,    	false, false);	
				mssql_bind($sp, '@NIT',      			$_POST['identificacion'],   SQLVARCHAR,    false, false);
				mssql_bind($sp, '@NOMBRES',      		$_POST["nombres"],   		SQLVARCHAR, false, false);
				mssql_bind($sp, '@TELEFONO',     		$_POST["telefono"],  		SQLVARCHAR, false, false);	
				mssql_bind($sp, '@EMAIL',       		$_POST["medico_email"],    	SQLVARCHAR, false, false);
				mssql_bind($sp, '@CELULAR',       		$_POST["medico_celular"],   SQLVARCHAR, false, false);
				mssql_bind($sp, '@CIUDAD',       		$_POST["medico_ciudad"],    SQLVARCHAR, false, false);
				mssql_bind($sp, '@DEPARTAMENTO',       	$_POST["medico_dpto"],    	SQLVARCHAR, false, false);
				mssql_bind($sp, '@DIRECCION',       	$_POST["medico_direccion"], SQLVARCHAR, false, false);
				mssql_bind($sp, '@CONSULTORIO',       	$_POST["medico_consultorio"],   SQLVARCHAR, false, false);	
				mssql_bind($sp, '@SECRETARIA',       	$_POST["medico_secretaria"], 	SQLVARCHAR, false, false);
				mssql_bind($sp, '@FECHA_NACIMIENTO',    $fecha, 		SQLVARCHAR, false, false);
				mssql_bind($sp, '@LATITUD',    			$_POST["latitud"], 				SQLVARCHAR, false, false);
				mssql_bind($sp, '@LONGITUD',    		$_POST["longitud"], 			SQLVARCHAR, false, false);
				mssql_bind($sp, '@EMAIL_SECRE',    		$_POST["mdecio_email_secre"], 	SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',       			$_POST["id_medico"],			SQLINT4, false, false);
				$res=mssql_execute($sp);
		
				if($res){

	
						$respuesta[]=array(
							'error'		=>false,
							'mensaje'	=>'Transaccion exitosa!',
							'id'		=>$_POST["id_medico"]
						);
					
				}else{
						$respuesta[]=array(
							'error'		=>true,
							'mensaje'	=>'Error al actualizar el medico!',
							'id'		=>0
						);				
				}

			  echo  json_encode($respuesta);

			  mssql_close();		
		
	break;
	case "S_MEDICO":
			
			$opc	=$_POST["opc"];//1 busca por nit, 2 por id 0 busca todos
			$dato	=$_POST["dato"];
			$id_usu=$_SESSION["ses_Id"];	
		
		
			$sql="SELECT 
					m.id					AS ID_MEDICO,
					m.OFICINA_VENTAS 		AS COD_OFICINA,
					m.ORGANIZACION_VENTAS 	AS COD_ORG,
					m.ID_ESPECIALIDAD,
					e.DESCRIPCION 			AS ESPECIALIZACION,
					m.NIT,
					m.NOMBRES,
					m.TELEFONO,
					m.EMAIL,
					m.CELULAR,
					m.DEPARTAMENTO,
					d.DESCRIPCION 	AS DES_DPTO,
					m.CIUDAD,
					c.DESCRIPCION	AS DES_CIUDAD,
					m.CONSULTORIO,
					m.DIRECCION,
					m.SECRETARIA,
					m.EMAIL_SECRETARIA,
					m.FECHA_NACIMIENTO,
					isnull(m.LATITUD,'')  as LATITUD,
					isnull(m.LONGITUD,'') as LONGITUD,
					U.NOMBRES AS USUARIO

					FROM T_TERCEROS_MEDICOS m
					INNER JOIN  T_TERCEROS_MEDICOS_ESPECIALIDAD e on e.ID=m.ID_ESPECIALIDAD
					INNER JOIN  T_DEPARTAMENTOS	D ON D.DEPARTAMENTO=M.DEPARTAMENTO
					INNER JOIN  T_CIUDADES		C ON C.DEPARTAMENTO=D.DEPARTAMENTO 
													 AND C.CIUDAD=M.CIUDAD 
					INNER JOIN T_USUARIOS 		U ON U.ID=M.ID_USUARIO ";
		
		
			
		
		
			if($opc==1){
				$sql.=" WHERE M.NIT=".$dato;
			}
			if($opc==2){
			    $sql.=" WHERE M.ID=".$dato;
			}
			if($opc==3){
				$sql.=" WHERE m.nit+m.nombres+e.descripcion like('%".$dato."%')  ";
			}
		
			if($_SESSION["ses_RolesId"]!=1){
				//$sql.=" AND  m.ID_USUARIO=".$id_usu;
			}
			
			$sql.="	ORDER BY
					M.NOMBRES";
		
		$q = mssql_query($sql);
		
		$datos=array();
	
	    while($row = mssql_fetch_array($q)){
			
			if(trim($row["FECHA_NACIMIENTO"])!=''){
			  $row["FECHA_NACIMIENTO"]=explode("-",$row["FECHA_NACIMIENTO"]);
			  $row["FECHA_NACIMIENTO"]=$row["FECHA_NACIMIENTO"][2]."/".$row["FECHA_NACIMIENTO"][1].'/'.$row["FECHA_NACIMIENTO"][0];
			}

			$datos[]=array(
				'value'				=>$row["NIT"]."-".$row["NOMBRES"],
				'id_medico'			=>$row["ID_MEDICO"],
				'cod_oficina'		=>$row["COD_OFICINA"],
				'cod_org'	 		=>$row["COD_ORG"],
				'id_especializad'	=>$row["ID_ESPECIALIDAD"],
				'especializacion'	=>utf8_encode($row["ESPECIALIZACION"]),
				'nit'				=>$row["NIT"],
				'nombres'			=>utf8_encode($row["NOMBRES"]),
				'telefono'			=>$row["TELEFONO"],
				'email'				=>utf8_encode($row["EMAIL"]),
				'celular'			=>$row["CELULAR"],
				'departamento'		=>$row["DEPARTAMENTO"],
				'des_dpto'			=>utf8_encode($row["DES_DPTO"]),
				'ciudad'			=>$row["CIUDAD"],
				'des_ciudad'		=>utf8_encode($row["DES_CIUDAD"]),
				'consultorio'		=>utf8_encode($row["CONSULTORIO"]),
				'direccion'			=>utf8_encode($row["DIRECCION"]),
				'secretaria'		=>utf8_encode($row["SECRETARIA"]),
				'email_secretaria'	=>utf8_encode($row["EMAIL_SECRETARIA"]),
				'fecha'				=>$row["FECHA_NACIMIENTO"],
				'latitud'			=>trim($row["LATITUD"]),
				'longitud'			=>trim($row["LONGITUD"]),
				'usuario'			=>$row["USUARIO"]
			);
			
		}//
		
		echo json_encode($datos);
		
		
	break;
	case "D_MEDICO":
			$id=$_POST["id"];
		
			if($id>0){
				$sql=mssql_query("delete from T_TERCEROS_MEDICOS where id=".$id);
				
				if($sql){
					echo 1;
				}else{
					echo 'Error al guardar';
				}
			}else{
				echo 'No se envio el id';
			}
			
	break;
	case "I_TER":
		
		 $id  		= "" ;
		 $usuario	=$_SESSION["ses_Login"];
		 $bloqueo	=0;
		 $org		=$_POST["Organizacion"];
		 $oficina	=$_POST["oficina"];
		 $respuesta	=array();
		
		
		 $sp  = mssql_init('P_TERCEROS_LAF_I');
				mssql_bind($sp, '@NIT',     		$_POST["nit"],       		SQLVARCHAR, false, false);
				mssql_bind($sp, '@NIT_DIGITO',     	trim($_POST["nit_digito"]), SQLVARCHAR, false, false);
				mssql_bind($sp, '@NIT_TIPO',     	trim($_POST["nit_tipo"]),   SQLVARCHAR, false, false);
				mssql_bind($sp, '@PERFIL_TRIBUTARIO',trim($_POST["perfil"]),    SQLVARCHAR, false, false);
				mssql_bind($sp, '@SEXO',     		trim($_POST["sexo"]),  		SQLVARCHAR, false, false);
				mssql_bind($sp, '@NOMBRES',   		trim(utf8_decode($_POST["nombres"])),   SQLVARCHAR, false, false);	
				mssql_bind($sp, '@APELLIDOS',   	trim(utf8_decode($_POST["apellidos"])), SQLVARCHAR, false, false);
				mssql_bind($sp, '@DIRECCION',   	utf8_decode($_POST["direccion"]), 		SQLVARCHAR, false, false);
				mssql_bind($sp, '@TELEFONO1',		$_POST["telefono1"],    				SQLVARCHAR, false, false);
				mssql_bind($sp, '@TELEFONO2',   	$_POST["telefono2"],    				SQLVARCHAR, false, false);	
				mssql_bind($sp, '@EMAIL',       	trim(utf8_decode($_POST["email"])),     SQLVARCHAR, false, false);
				mssql_bind($sp, '@RAZON_COMERCIAL', utf8_decode($_POST["razon_comercial"]), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@USUARIO_CREACION',trim($usuario),      		SQLVARCHAR, false, false);	
				mssql_bind($sp, '@BLOQUEO',      	$bloqueo,        			SQLVARCHAR, false, false);
				mssql_bind($sp, '@DEPARTAMENTO',    $_POST["dpto"],     		SQLVARCHAR, false, false);			
				mssql_bind($sp, '@CIUDAD',          $_POST["ciudad"],   		SQLVARCHAR, false, false);
			    mssql_bind($sp, '@FECHA_CUMPLEANO', trim($_POST["fecha_cumpleano"]),  SQLVARCHAR, false, false);
				mssql_bind($sp, '@ORGANIZACION', 	$org,  						SQLVARCHAR, false, false);
				mssql_bind($sp, '@OFICINA_VENTAS',  $oficina,   				SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',     	   	    $id,       		SQLINT4,    true, false);
				mssql_execute($sp);
		 if($id > 0){
			 
			 $respuesta[]=array(
			 	'error'		=>false,
				 'mensaje'	=>'Transacción exitosa!'
			 );
					
		}else{
			 
			 $respuesta[]=array(
			 	'error'		=>true,
				 'mensaje'	=>'Error al insertar datos!'
			 );
		 }
		
		echo json_encode($respuesta);
		 mssql_close();			
		
	break;
	case "U_TER":
		
		 $id  = "" ;
		 $usuario=$_SESSION["ses_Login"];
		 $bloqueo=0;
		
		 $sp  = mssql_init('P_TERCEROS_LAF_U');
				mssql_bind($sp, '@ID',     	   			$_POST["id"],       					SQLINT4,    false, false);	
				mssql_bind($sp, '@SEXO',     			trim($_POST["sexo"]),       			SQLVARCHAR, false, false);
				mssql_bind($sp, '@NOMBRES',   			trim(utf8_decode($_POST["nombres"])),	SQLVARCHAR, false, false);	
				mssql_bind($sp, '@APELLIDOS',   		trim(utf8_decode($_POST["apellidos"])),	SQLVARCHAR, false, false);
				mssql_bind($sp, '@DIRECCION',   		trim(utf8_decode($_POST["direccion"])), SQLVARCHAR, false, false);
				mssql_bind($sp, '@TELEFONO1',			$_POST["telefono1"],    				SQLVARCHAR, false, false);
				mssql_bind($sp, '@TELEFONO2',   		$_POST["telefono2"],    				SQLVARCHAR, false, false);	
				mssql_bind($sp, '@EMAIL',       		trim(utf8_decode($_POST["email"])),     SQLVARCHAR, false, false);
				mssql_bind($sp, '@RAZON_COMERCIAL',  	utf8_decode($_POST["razon_comercial"]), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@USUARIO_MODIFICACION', 	trim($usuario),      					SQLVARCHAR, false, false);	
				mssql_bind($sp, '@BLOQUEO',      		$bloqueo,        						SQLVARCHAR, false, false);
				mssql_bind($sp, '@DEPARTAMENTO',        $_POST["dpto"],     					SQLVARCHAR, false, false);			
				mssql_bind($sp, '@CIUDAD',      		$_POST["ciudad"],   					SQLVARCHAR, false, false);
			    mssql_bind($sp, '@FECHA_CUMPLEANO',     trim($_POST["fecha_cumpleano"]),  		SQLVARCHAR, false, false); 
		$exe=mssql_execute($sp);
		 
		$respuesta=array();
		
		 if($exe){
			 
			 $respuesta[]=array(
			 	'error'		=>false,
				 'mensaje'	=>'Transacción exitosa!'
			 );
					
		}else{
			 
			 $respuesta[]=array(
			 	'error'		=>true,
				 'mensaje'	=>'Error al actualizar los  datos!'
			 );
		 }
		 echo json_encode($respuesta);
		 mssql_close();			
		
	break;
	case "S_TER":
		
		$opc	=$_POST["opc"];
		$dato	=trim($_POST["dato"]);
		
		$sql="SELECT 
				L.ID,
				L.NIT,
				L.NIT_DIGITO,
				L.NIT_TIPO,
				L.PERFIL_TRIBUTARIO,
				ISNULL(L.SEXO,'') AS SEXO,
				L.NOMBRES,
				L.APELLIDOS,
				L.DIRECCION,
				L.TELEFONO1,
				L.TELEFONO2,
				L.EMAIL,
				L.RAZON_COMERCIAL,
				L.USUARIO_CREACION,
				L.FECHA_CREACION,
				L.BLOQUEO,
				L.DEPARTAMENTO,
				L.CIUDAD,
				L.FECHA_MODIFICACION,
				L.FECHA_CUMPLEANO,
				L.USUARIO_MODIFICACION,
				L.ORGANIZACION,
				L.OFICINA_VENTAS
			 FROM T_TERCEROS_LAF L
			 WHERE L.NIT='".$dato."'
			 ORDER BY
			 L.NOMBRES ";
		$exe=mssql_query($sql);
		
		$datos=array();
		
		
		while($r=mssql_fetch_array($exe)){
			
			$datos[]=array(
				
				'id'				=>$r["ID"],
				'nit'				=>$r["NIT"],
				'nombres'			=>utf8_encode($r["NOMBRES"]),
				'apellidos'			=>utf8_encode($r["APELLIDOS"]),
				'nit_digito'		=>trim($r["NIT_DIGITO"]),
				'nit_tipo'			=>trim($r["NIT_TIPO"]),
				'perfil_tributario'	=>trim($r["PERFIL_TRIBUTARIO"]),
				'sexo'				=>trim($r["SEXO"]),
				'direccion'			=>utf8_encode($r["DIRECCION"]),
				'telefono1'			=>$r["TELEFONO1"],
				'telefono2'			=>$r["TELEFONO2"],
				'email'				=>utf8_encode($r["EMAIL"]),
				'razon_comercial'	=>utf8_encode($r["RAZON_COMERCIAL"]),
				'bloqueo'			=>$r["BLOQUEO"],
				'departamento'		=>$r["DEPARTAMENTO"],
				'ciudad'			=>$r["CIUDAD"],
				'fecha_cumpleano'	=>trim($r["FECHA_CUMPLEANO"])
			);
		}
		
		echo json_encode($datos);
		
	break;
	case "I_PED_LAF":
			
		$id_medico	=$_POST["id_medico"];
		$txt_nit	=$_POST["txt_nit"];
		$numero_tmp =$_POST["numero_tmp"];
		$id=0;
		
		  $sp = mssql_init('P_LAF_PEDIDOS_ENC_I'); 
				mssql_bind($sp, '@NUMERO_TMP',    	$numero_tmp,     	SQLINT4,    false, false);
				mssql_bind($sp, '@ID_MEDICO',       $id_medico,   		SQLINT4,    false, false);	
				mssql_bind($sp, '@NIT_LAF', 		$txt_nit,			SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ID',      		$id,   				SQLINT4,    true, false);				
		 $execute=mssql_execute($sp);
		
		 if($id>0){
			 echo 1;
		 }else{
			 echo 0;
		 }
		 mssql_close();		
		
	break;
	case "G":
			$numero		=0;
		    $numero_tmp	=$_POST["numero"];
		
			$sql=mssql_query("select
								top 1 
								 numero_factura
							  from T_PEDIDOS_FACTURA f
							  where oficina_ventas='2100' and  f.TIPO_FACTURA like('Z%')
							  ORDER BY newid()");
		
			while($r=mssql_fetch_array($sql)){
				$numero=$r["numero_factura"];
			}
			
			if($numero>0){
				$update=" UPDATE T_LAF_PEDIDOS_ENC SET NUMERO_SAP=".$numero." WHERE NUMERO_TMP=";
			}
		
		echo $numero;
	break;
	case 'S_GESTION_PEDIDOS':{
    $sql ="select 
			p.clase,
			p.numero,
			p.organizacion_ventas,
			p.canal_distribucion,
			p.bodega,
			p.oficina_ventas,
			p.codigo_sap,
			p.cliente,
			p.nit_cliente,
			p.fecha_pedido,
			p.valor_total,
			p.destinatario,
			p.transferido,
			p.numero_sap,
			p.entrega,
			p.ot,
			p.usuario,
			p.factura,
			p.zona_ventas,
			isnull(p.notas,'') as notas
		 from v_pedidos_web_laf p
         where 
			p.organizacion_ventas = '".$_SESSION['ses_NumOrg']."' and  
			cast(p.fecha_real as date) between '".Formato_Fecha_A_M_D($_POST['fh1'])."' and '".Formato_Fecha_A_M_D($_POST['fh2'])."'";
			if($_POST['zona'] > 0){
			   $sql .="  and p.zona_ventas = '".$_POST['zona']."'";
			}
			if($_POST['codigo']!=''){
			   $sql .="  and p.codigo_sap = '".$_POST['codigo']."'";
			}
			if($_POST['clase']!='T'){
			   $sql .=" and p.clase = '".$_POST['clase']."'";
			}
			if($_POST['oficina']!='1000' && $_POST['oficina']!='2000'){
			   $sql .=" and p.oficina_ventas = '".$_POST['oficina']."'";
			}
		  //echo $sql;
		 echo json_encode(GenerarArray($sql,''));
		 mssql_close();
 }break;
 case 'S_GESTION_PEDIDOS_UNICO':{
    $sql ="select 
			p.clase,
			p.numero,
			p.organizacion_ventas,
			p.canal_distribucion,
			p.bodega,
			p.oficina_ventas,
			p.codigo_sap,
			p.cliente,
			p.nit_cliente,
			p.fecha_pedido,
			p.valor_total,
			p.destinatario,
			p.transferido,
			p.numero_sap,
			p.entrega,
			p.ot,
			p.usuario,
			p.factura,
			p.zona_ventas,
			isnull(p.notas,'') as notas
		 from v_pedidos_web_laf p
         where 
			p.organizacion_ventas = '".$_SESSION['ses_NumOrg']."' and  
			p.numero = '".$_POST['pedido']."'";
		  //echo $sql;
		 echo json_encode(GenerarArray($sql,''));
		 mssql_close();
 }break;
 case 'S_ORDEN':{
     $sp = mssql_init('P_OT_S'); 	
		   mssql_bind($sp, '@NUMERO_OT', $_POST['numero'], SQLVARCHAR, false, false);
	 $r  = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
 case 'NUMERO_SAP':{
     $sql = "SELECT NUMERO_SAP FROM T_PEDIDOS_TMP WHERE NUMERO = '".trim($_POST['numTMP'])."'";
	 echo json_encode(GenerarArray($sql,''));
     mssql_close();
 }break;
 case 'U_NOTAS':{
   $sql = "UPDATE T_PEDIDOS_TMP SET NOTAS ='".$_POST['nota']."' WHERE NUMERO = ".$_POST['nump'];
   mssql_query($sql);
   mssql_close();
 }break;
}

?>