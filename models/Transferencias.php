<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case "s_trasferencistas":
	        if($_POST["rol"]!=11 || $_POST["rol"]!=13){
				$dpto='11,13,9';
			}else{
			        $dpto=$_POST["dpto"];	
			}
	        $sql="select id, descripcion from t_dpto where id in(".$dpto.") order by descripcion";
			$q=GenerarArray($sql,"");
			echo json_encode($q);
	break;
	//
	case "AUTO_PRO":
	            
				  $text=utf8_decode($_POST["term"]);
				  $sql="SELECT
				              T.CODIGO_SAP,
							  T.NIT,
							  T.RAZON_COMERCIAL,
							  T.NIT+' | '+T.NOMBRES  as value
						FROM T_TERCEROS T
						WHERE  T.TIPO_TERCERO='Z006' AND T.PERFIL_TRIBUTARIO='PJ'
				        AND ".palabras_terceros($text,"T")." ";

				  $query=GenerarArray($sql,"");
				  echo json_encode($query);
				  
	break;
    case "AUTO_CLI":
	            
				  $text=utf8_decode($_POST["term"]);
				  $org=$_POST["org"];
				  $sql="SELECT 
				              TOP 15
				              T.CODIGO_SAP,
							  T.NIT,
							  T.RAZON_COMERCIAL,
							  T.NIT+' | '+T.RAZON_COMERCIAL  as value
						FROM T_TERCEROS T
						INNER JOIN T_TERCEROS_ORGANIZACION O ON(O.CODIGO_SAP=T.CODIGO_SAP)
						WHERE 
					   isnull(t.borrado,0) = 0 and
				       isnull(t.bloqueo,0) = 0 and 
						O.canal_distribucion  = 10 and  O.ORGANIZACION_VENTAS=".$org." 
				        AND ".palabras_terceros($text,"T")."  ";
				  $query=GenerarArray($sql,"");
				  echo json_encode($query);
				  
	break;
	case "AUTO_U":
	              $text=utf8_decode($_POST["term"]);

				  $sql="SELECT
				              U.ID,
							  U.LOGIN,
							  U.NOMBRES+'  '+U.APELLIDOS+' | '+U.LOGIN  AS value,
							  U.NOMBRES+'  '+U.APELLIDOS  AS USUARIO
					     FROM T_USUARIOS U
				         WHERE ".palabras_usuarios($text,"U")." ";
				  if(@$_SESSION["ses_RolesId"] == 9 ){
					  $sql.="  AND U.CODIGO_SAP='".$_SESSION["ses_CodSap"]."'";
				  }
						// echo $sql;
				  $query=GenerarArray($sql,"");
				  echo json_encode($query);
	break;
	
	
	//Transferencias por proveedor
	case "r1":
	             //print_r($_POST);
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i =explode("-",$fecha_i);
				 $fecha_i  =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f =explode("-",$fecha_f);
				 $fecha_f  =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200';
						   }
					   }
					   
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id        =$_POST["id_usu"];
			
				 $tp_t      =$_POST["tp_t"];//id de los departamentos
                 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
							END AS oficina_ventas,
							V.nit,
							V.LAB as razon_comercial,
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT_SIN_IVA)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							
							FROM V_PEDIDOS_CLASE_FACT V
							WHERE     
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				$sql.="GROUP BY
							V.NIT,
							V.oficina_ventas,
							V.LAB

							ORDER BY
							V.LAB  ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);

	break;
	//Transferencias por proveedor por usuario
	case "r2":
	            // print_r($_POST);
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300,2400';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos
				 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
								 WHEN v.oficina_ventas=2400 THEN 'BARRANQUILLA'
							END AS oficina_ventas,
							V.nit,
							V.oficina_ventas as oficina,
							V.COD_SAP_PROVEEDOR as codigo_sap,
							V.NOMBRES as usuario,
							V.login ,
							V.LAB as razon_comercial,
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT_SIN_IVA)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							FROM V_PEDIDOS_CLASE_FACT V 
							WHERE
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
 				if($id_usu!= 0 ){
				  $sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				$sql.="GROUP BY
							V.NIT,
							V.oficina_ventas,
							V.LAB,
							V.NOMBRES,
							V.COD_SAP_PROVEEDOR,
							V.LOGIN
							ORDER BY
							V.LAB ,
							V.LOGIN ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);

				                  
	break;
	//Transferencias por proveedor por usuario por cliente
	case "r3":
	            // print_r($_POST);
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300,2400';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $cod_sap_c =$_POST["cod_sap_c"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos
				 $sql="
				       SELECT
							   CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
									 WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
									 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
									 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
									 WHEN v.oficina_ventas=2300 THEN 'CALI'
									 WHEN v.oficina_ventas=2400 THEN 'BARRANQUILLA'
								END AS oficina_ventas,
								V.nit,
								V.COD_SAP_PROVEEDOR as codigo_sap,
								V.NOMBRES as usuario,
								V.login ,
								V.LAB as razon_comercial,						
								V.nit_cliente ,
								v.cod_sap_cli,
								V.nombre_cliente as cliente,
								SUM(V.VALOR_PED)   as valor_pedido,
								SUM(V.VALOR_FACT_SIN_IVA)  as valor_factura,
								SUM(V.DEVOLUCION)  as valor_devolucion,
								SUM(v.CANT_ITEMS) as cant_items,
								SUM(V.CANT_PRODUCTOS) as cant_productos,
								CAST (V.FECHA_PEDIDO AS DATE) as fecha_pedido
						FROM V_PEDIDOS_CLASE_FACT V 
						WHERE
							 CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
						AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
			$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
				if($id_usu!=0){
					$sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				// SI HAY CLIENTE CARGADO
				if($cod_sap_c!=""){
					$sql.=" AND V.CODIGO_SAP_CLI='".$cod_sap_c."' ";
				}
				$sql.="GROUP BY
							V.NIT,
							V.COD_SAP_PROVEEDOR,
							V.LAB,
							V.NOMBRES,
							V.oficina_ventas,
							V.nit_cliente ,
							V.nombre_cliente,
							COD_SAP_CLI,
							V.LOGIN,
							V.FECHA_PEDIDO
					   ORDER BY
							V.LAB ,
							V.LOGIN
							 ";
				$query=GenerarArray($sql,"");

				echo json_encode($query);
				 //
						 
	break;
	//Transferencias por proveedor por usuario por cliente por producto
	case "r4":
	
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $cod_sap_p =$_POST["cod_sap_c"];//codigo sap del cliente
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos	
				 //
				 

	break;
	//Transferencias por Departamento
	case "r5":
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos	
				 //
				 
				      // print_r($_POST);
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos
				 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
							END AS oficina_ventas,
							V.nit,
							V.COD_SAP_PROVEEDOR as codigo_sap,
							V.NOMBRES as usuario,
							V.login ,
							V.LAB as razon_comercial,
							V.departamento,
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT_SIN_IVA)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							FROM V_PEDIDOS_CLASE_FACT V 
							WHERE
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
				if($id_usu!=0){
					$sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				$sql.="GROUP BY
							V.NIT,
							V.LAB,
							V.NOMBRES,
							V.oficina_ventas,
							V.COD_SAP_PROVEEDOR,
							V.departamento,
							V.LOGIN
							ORDER BY
							V.LAB ,
							V.LOGIN ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);	
				 
						 
	break;
	//Transferencias por día
	case "r6":
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos	
				 //
				 
				      // print_r($_POST);
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos
				 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
							END AS oficina_ventas,
							V.nit,
							V.COD_SAP_PROVEEDOR as codigo_sap,
							V.NOMBRES as usuario,
							V.login ,
							V.LAB as razon_comercial,
							dia=day(v.fecha_pedido) ,
							mes=month(v.fecha_pedido),
							anio=year(v.fecha_pedido),
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT_SIN_IVA)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							FROM V_PEDIDOS_CLASE_FACT V 
							WHERE
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
				if($id_usu!=0){
					$sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				$sql.="GROUP BY
							V.NIT,
							V.LAB,
							V.NOMBRES,
							V.COD_SAP_PROVEEDOR,
							v.oficina_ventas,
							V.departamento,
							V.LOGIN,
							year(v.fecha_pedido),
							month(v.fecha_pedido),
							day(v.fecha_pedido) 
							ORDER BY
							V.LAB ,
							V.LOGIN ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);	
	break;
	case "r7":
	       	         
	   	       	 $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos	
				 //
				 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
							END AS oficina_ventas,
							V.nit,
							V.COD_SAP_PROVEEDOR as codigo_sap,
							V.NOMBRES as usuario,
							V.login ,
							V.LAB as razon_comercial,
							mes=month(v.fecha_pedido),
							anio=year(v.fecha_pedido),
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							FROM V_PEDIDOS_CLASE_FACT V 
							WHERE
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
				if($id_usu!=0){
					$sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				$sql.="GROUP BY
							V.NIT,
							V.LAB,
							V.NOMBRES,
							V.COD_SAP_PROVEEDOR,
							v.oficina_ventas,
							V.departamento,
							V.LOGIN,
							year(v.fecha_pedido),
							month(v.fecha_pedido)
							ORDER BY
							V.LAB ,
							V.LOGIN ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);	 
	break;
	case "r8":
	         	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos	
				 //
				 
				      // print_r($_POST);
	             $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];

				 $tp_t      =$_POST["tp_t"];//id de los departamentos
				 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
							END AS oficina_ventas,
							V.nit,
							V.COD_SAP_PROVEEDOR as codigo_sap,
							V.NOMBRES as usuario,
							V.login ,
							V.LAB as razon_comercial,
							V.ciudad,
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							FROM V_PEDIDOS_CLASE_FACT V 
							
							WHERE
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
				if($id_usu!=0){
					$sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				$sql.="GROUP BY
							V.NIT,
							V.LAB,
							V.ciudad,
							V.NOMBRES,
							V.oficina_ventas,
							V.COD_SAP_PROVEEDOR,
							V.LOGIN
							ORDER BY
							V.LAB ,
							V.LOGIN ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);	
	break;
	//Transferencias por mes  
	case "r9":
	         
	   	       	 $fecha_i   =$_POST["fecha_i"];
				 $fecha_f   =$_POST["fecha_f"];
				 $fecha_i   =explode("-",$fecha_i);
				 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
				 $fecha_f   =explode("-",$fecha_f);
				 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
				 $Org       =$_POST["Org"];
				 $Oficina   =$_POST["Oficina"];
				 //verifico si la organizacion es todas y la oficina son todas
				 if($Org==0){
					 //verifico si las oficinas son todas
					 if($Oficina==0){//significa que son las 4 sedes
						 $Oficina='1100,1200,2100,2200,2300,2400';
					 }
				 }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
					   if($Org==1000){
						   if($Oficina==0){
							   $Oficina='1100,1200';
						   }
					   }
					   //
					   if($Org==2000){
						   if($Oficina==0){
						      $Oficina='2100,2200,2300,2400';
						   }
					   }  
				 }
				 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
				 $id_usu    =$_POST["id_usu"];
				 $tp_t      =$_POST["tp_t"];//id de los departamentos	
				 //
				 $sql="
				       SELECT
					       CASE  WHEN v.oficina_ventas=1100 THEN 'MONTERIA' 
							     WHEN v.oficina_ventas=1200 THEN 'CARTAGENA'
								 WHEN v.oficina_ventas=2100 THEN 'MEDELLIN'
								 WHEN v.oficina_ventas=2200 THEN 'BOGOTA'
								 WHEN v.oficina_ventas=2300 THEN 'CALI'
							END AS oficina_ventas,
							v.fecha_pedido,
							day(v.fecha_pedido) as dia,
							month(v.fecha_pedido) as mes,
							year(v.fecha_pedido)  as ano,
							V.NUMERO as numero_pedido,
							V.NOMBRE_CLIENTE as cliente,
							V.departamento,
							V.CLASE as tipo,
							V.NIT_CLIENTE as nit,
							V.COD_SAP_PROVEEDOR as codigo_sap,
							V.NOMBRES as usuario,
							V.login ,
							V.LAB as razon_comercial,
							V.ciudad,
							SUM(V.VALOR_PED)   as valor_pedido,
							SUM(V.VALOR_FACT)  as valor_factura,
							SUM(V.DEVOLUCION)  as valor_devolucion,
							SUM(v.CANT_ITEMS) as cant_items,
							SUM(V.CANT_PRODUCTOS) as cant_productos
							FROM V_PEDIDOS_CLASE_FACT V 
							WHERE
						         CAST(V.FECHA_PEDIDO AS DATE)>=CAST('".$fecha_i."' AS DATE)
                            AND  CAST(V.FECHA_PEDIDO AS DATE)<=CAST('".$fecha_f."' AS DATE) ";
				$sql.="     AND  V.OFICINA_VENTAS IN(".$Oficina.")  AND  V.ID_DPTO IN(".$tp_t.") ";	
				//si hay proveedor cargado
				if($cod_sap_p!=""){
					$sql.=" AND V.COD_SAP_PROVEEDOR='".$cod_sap_p."'";
				}
				//IF EL USUARIO ID!=VACIO
				if($id_usu!=0){
					 $sql.=" AND V.ID_USUARIO = ".$id_usu;
				}
				$sql.="GROUP BY
							V.NIT,
							V.LAB,
							V.ciudad,
							V.NOMBRES,
							v.fecha_pedido,
							V.NUMERO ,
							V.NOMBRE_CLIENTE ,
							V.departamento,
							V.CLASE ,
							V.oficina_ventas,
							V.COD_SAP_PROVEEDOR,
							V.LOGIN,
							V.NIT_CLIENTE
							ORDER BY
							V.LAB ,

							V.LOGIN ";
				$query=GenerarArray($sql,"");
				echo json_encode($query);	
				 
	break;
	case "r10":
	 $fecha_i   =$_POST["fecha_i"];
	 $fecha_f   =$_POST["fecha_f"];
	 $fecha_i   =explode("-",$fecha_i);
	 $fecha_i   =$fecha_i[1]."/".$fecha_i[0]."/".$fecha_i[2];
	 $fecha_f   =explode("-",$fecha_f);
	 $fecha_f   =$fecha_f[1]."/".$fecha_f[0]."/".$fecha_f[2];
	 $Org       =$_POST["Org"];
	 $Oficina   =$_POST["Oficina"];
	 $cod_sap_p =$_POST["cod_sap_p"];//codigo sap del proveedor
	  $id_usu    =$_POST["id_usu"];
	  //verifico si la organizacion es todas y la oficina son todas
	  if($Org==0){
	  //verifico si las oficinas son todas
	  if($Oficina==0){//significa que son las 4 sedes
	   $Oficina='1100,1200,2100,2200,2300,2400';
	  }
	  }else{//verifico las oficinas de ventas en caso de q la organizacion se espeficique
	  if($Org==1000){
	    if($Oficina==0){
		   $Oficina='1100,1200';
	    }
	  }
	 //
 	  if($Org==2000){
	    if($Oficina==0){
		   $Oficina='2100,2200,2300,2400';
	    }
	  }  
	 }
	$sql="SELECT 
	           CAST(P.FECHA_PEDIDO AS DATE) AS FECHA_PEDIDO,
               F.FECHA_INICIO,
			   P.CLASE,
			   P.USUARIO,
			   P.OFICINA_VENTAS,
			   F.NUMERO_PEDIDO,
			   F.NUMERO_FACTURA,
			   F.TIPO_FACTURA,
			   D.CODIGO_MATERIAL,
			   M.DESCRIPCION2 AS DESCRIPCION,
			   M.GRUPO_ARTICULOS,
			   SUM(ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1-ISNULL(D.DESCUENTO,0)/100),0))*D.CANTIDAD,0),0)* 
			   CASE WHEN (F.TIPO_FACTURA LIKE 'ZN%' OR  F.TIPO_FACTURA LIKE 'S1%') THEN -1 ELSE 1 END)  AS P_TOTAL,
			   D.CANTIDAD, ---NUEVO
               T.NOMBRES, ---NUEVO
               T.RAZON_COMERCIAL, ---NUEVO
               T.CODIGO_SAP
			FROM T_PEDIDOS_FACTURA_DETALLE D  
			INNER JOIN T_PEDIDOS_FACTURA F ON F.NUMERO_FACTURA = D.NUMERO_FACTURA AND F.NUMERO_PEDIDO  = D.NUMERO_PEDIDO
			INNER JOIN T_MATERIALES      M ON M.CODIGO_MATERIAL = D.CODIGO_MATERIAL 
			INNER JOIN T_PEDIDOS         P ON P.NUMERO = D.NUMERO_PEDIDO 
			INNER JOIN T_USUARIOS        U ON U.[LOGIN] = P.USUARIO
			INNER JOIN T_TERCEROS        T ON T.CODIGO_SAP = P.CODIGO_SAP  ---NUEVO
			WHERE 
			   P.CLASE IN('ZPWT','ZPWP') AND 
			   P.OFICINA_VENTAS IN(".$Oficina.") AND 
			   CAST(F.FECHA_INICIO AS DATE) BETWEEN '".$fecha_i."' AND '".$fecha_f."'";
			   if($cod_sap_p!=""){
					$sql.=" AND U.CODIGO_SAP='".$cod_sap_p."'";
			   }
			   if( $id_usu!=0){
			        $sql.=" AND U.ID = '".$id_usu."'";
			   }
	  $sql.="GROUP BY
			   P.FECHA_PEDIDO,
               F.FECHA_INICIO,
			   F.TIPO_FACTURA,
			   P.CLASE,
			   P.USUARIO,
			   P.OFICINA_VENTAS,
			   F.NUMERO_PEDIDO,
			   F.NUMERO_FACTURA,
			   D.CODIGO_MATERIAL,
			   M.DESCRIPCION2,
			   M.GRUPO_ARTICULOS, 
			   D.CANTIDAD, ---NUEVO
               T.NOMBRES, ---NUEVO
               T.RAZON_COMERCIAL, ---NUEVO
			   T.CODIGO_SAP
			ORDER BY 
			   F.NUMERO_PEDIDO";
		$query = GenerarArray($sql,"");
		echo json_encode($query);
	break;


}