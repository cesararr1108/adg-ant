<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
  case "AUTO_VEN":
                   	            
				  $text=utf8_decode($_POST["term"]);
				  $sql="SELECT
				              T.CODIGO_SAP,
							  T.NIT,
							  T.RAZON_COMERCIAL,
							  T.NIT+' | '+T.RAZON_COMERCIAL  as value
						FROM T_TERCEROS T
						INNER JOIN T_USUARIOS U ON(T.CODIGO_SAP=U.CODIGO_SAP)
						WHERE BLOQUEO='0' AND U.roles_id=14
				        AND ".palabras_terceros($text,"T")." ";
				  $query=GenerarArray($sql,"");
				  echo json_encode($query);
  break;
  case "r1"://VENTAS POR VENDEDOR 
               $mes        = $_POST["mes"];
			   $anio       = $_POST["ano"];
			   $cod_sap_cli= $_POST["cop_sap_cli"];
			   $cop_sap_ven= $_POST["cop_sap_ven"];
			   $ofc        = $_POST["oficina"];
			   $org        = $_POST["org"];
			   //
			   if($org=="0"){
				   $org="1000,2000";
				   $ofc="1100,1200,2100,2200";
			   }else{
				   
				    if($org=="1000"){
						if($ofc=="0"){
						   $ofc="1100,1200";
						}else{
						   $ofc=$_POST["oficina"];	
						}
					}else{//if($org=="1000"){
						  if($ofc=="0"){
							   $ofc="2100,2200";
						  }else{
							 $ofc=$_POST["oficina"];	  
						  }
						
					}
			   }
			 //  $cop_sap_lab=$_POST["cop_sap_lab"];
			   $sql="SELECT
						YEAR(F.FECHA)  AS ano,
						MONTH(F.FECHA) AS mes,
						SUM(CASE WHEN F.TIPO_FACTURA LIKE('%ZN%') OR F.TIPO_FACTURA LIKE('%S1%') THEN (-1)*F.P_NETO ELSE F.P_NETO END)  AS facturado,
						T.nit,
						ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS razon_comercial,
						T.NOMBRES as cliente,
						V.CODIGO_SAP AS cop_sap_ven,
						V.NOMBRES as vendedor,
						F.organizacion_ventas ,
						--F.oficina_ventas,
						U.ROLES_ID
						FROM V_FACTURACION F 
						INNER JOIN T_TERCEROS              T ON(F.CODIGO_SAP=T.CODIGO_SAP)
						INNER JOIN T_TERCEROS_ORGANIZACION O ON(T.CODIGO_SAP=O.CODIGO_SAP)
						INNER JOIN T_TERCEROS 			   V ON(V.CODIGO_SAP=O.CODIGO_VENDEDOR)
						INNER JOIN T_USUARIOS              U ON(V.CODIGO_SAP=U.CODIGO_SAP)
						WHERE YEAR(F.FECHA)=".$anio." 
						AND MONTH(F.FECHA) =".$mes." 
						AND U.ROLES_ID IN(14)
						AND F.TIPO_FACTURA IN(
											  'ZF01',       
											  'ZF03',   
											  'ZF05',   
											  'ZF07',   
											  'ZF09',   
											  'ZF10',   
											  'ZF11',   
											  'ZF12',
											  'S1','ZN') 
	
						AND F.ORGANIZACION_VENTAS IN(".$org.")";
		
			    $sql.=" AND F.OFICINA_VENTAS IN(".$ofc.")";
				if($_POST["cop_sap_cli"]!=""){
					$sql.=" AND ";
				}
				$sql.=" GROUP BY
						MONTH(F.FECHA),
						YEAR(F.FECHA),
						T.NIT,
						V.CODIGO_SAP,
						T.RAZON_COMERCIAL,
						T.NOMBRES,
						F.ORGANIZACION_VENTAS,
						--F.oficina_ventas,
						V.NOMBRES,
						U.ROLES_ID
						ORDER BY
						V.NOMBRES";
						//echo  $sql;
				$query=GenerarArray($sql,"");
				echo json_encode($query);
  break;	
  case "r2":
               $mes        = $_POST["mes"];
			   $anio       = $_POST["ano"];
			   $cod_sap_cli= $_POST["cop_sap_cli"];
			   $cop_sap_ven= $_POST["cop_sap_ven"];
			   $cop_sap_lab= $_POST["cop_sap_lab"];
			   $ofc        = $_POST["oficina"];
			   $org        = $_POST["org"];
			   //
			   if($org=="0"){
				   $org="1000,2000";
				   $ofc="1100,1200,2100,2200";
			   }else{
				   
				    if($org=="1000"){
						if($ofc=="0"){
						   $ofc="1100,1200";
						}else{
						   $ofc=$_POST["oficina"];	
						}
					}else{//if($org=="1000"){
						  if($ofc=="0"){
							   $ofc="2100,2200";
						  }else{
							 $ofc=$_POST["oficina"];	  
						  }
						
					}
			   } 
			   //
			    $sql="SELECT
						YEAR(F.FECHA)  AS ano,
						MONTH(F.FECHA) AS mes,
						SUM(CASE WHEN F.TIPO_FACTURA LIKE('%ZN%') OR F.TIPO_FACTURA LIKE('%S1%') THEN (-1)*F.P_NETO ELSE F.P_NETO END)  AS facturado,
						--V.NOMBRES as vendedor,
						F.organizacion_ventas ,
						PR.nit,
						ISNULL(PR.RAZON_COMERCIAL,PR.NOMBRES) AS lab,
						PR.CODIGO_SAP AS cop_sap_pro
				
						FROM V_FACTURACION F 
						--INNER JOIN T_TERCEROS              T ON(F.CODIGO_SAP=T.CODIGO_SAP)
					    --INNER JOIN T_TERCEROS_ORGANIZACION O ON(T.CODIGO_SAP=O.CODIGO_SAP)
						--INNER JOIN T_TERCEROS 			   V ON(V.CODIGO_SAP=O.CODIGO_VENDEDOR)
						--INNER JOIN T_USUARIOS              U ON(V.CODIGO_SAP=U.CODIGO_SAP)
						INNER JOIN T_MATERIALES            M ON(M.CODIGO_MATERIAL=F.CODIGO_MATERIAL)
						INNER JOIN T_TERCEROS              PR ON PR.CODIGO_SAP=M.CODIGO_SAP
						
						WHERE YEAR(F.FECHA)=".$anio." and month(F.FECHA)=".$mes." /*AND U.ROLES_ID IN(14)*/
						AND F.TIPO_FACTURA IN(
											  'ZF01',       
											  'ZF03',   
											  'ZF05',   
											  'ZF07',   
											  'ZF09',   
											  'ZF10',   
											  'ZF11',   
											  'ZF12','S1','ZN')
						AND F.ORGANIZACION_VENTAS IN(".$org.")";
		
			    $sql.=" AND F.OFICINA_VENTAS IN(".$ofc.")";
				
				$sql.=" GROUP BY
						MONTH(F.FECHA),
						YEAR(F.FECHA),
						F.ORGANIZACION_VENTAS,
						PR.nit,
						PR.RAZON_COMERCIAL,
						PR.NOMBRES,
						PR.CODIGO_SAP
						--V.NOMBRES,
						--U.ROLES_ID
						ORDER BY
						PR.NOMBRES";
				$query=GenerarArray($sql,"");
				echo json_encode($query);   
  break;
  case "r3":
    $mes        = $_POST["mes"];
			   $anio       = $_POST["ano"];
			   $cod_sap_cli= $_POST["cop_sap_cli"];
			   $cop_sap_ven= $_POST["cop_sap_ven"];
			   $cop_sap_lab= $_POST["cop_sap_lab"];
			   $ofc        = $_POST["oficina"];
			   $org        = $_POST["org"];
			   //
			   if($org=="0"){
				   $org="1000,2000";
				   $ofc="1100,1200,2100,2200";
			   }else{
				   
				    if($org=="1000"){
						if($ofc=="0"){
						   $ofc="1100,1200";
						}else{
						   $ofc=$_POST["oficina"];	
						}
					}else{//if($org=="1000"){
						  if($ofc=="0"){
							   $ofc="2100,2200";
						  }else{
							 $ofc=$_POST["oficina"];	  
						  }
						
					}
			   } 
			  //
			  $sql="SELECT
						YEAR(F.FECHA)  AS ano,
						MONTH(F.FECHA) AS mes,
						SUM(CASE WHEN F.TIPO_FACTURA LIKE('%ZN%') OR F.TIPO_FACTURA LIKE('%S1%') THEN (-1)*F.P_NETO ELSE F.P_NETO END)  AS facturado,
						V.NOMBRES as vendedor,
						F.organizacion_ventas ,
						PR.nit,
						ISNULL(PR.RAZON_COMERCIAL,PR.NOMBRES) AS lab,
						PR.CODIGO_SAP AS cop_sap_pro
				
						FROM V_FACTURACION F 
						INNER JOIN T_TERCEROS              T ON(F.CODIGO_SAP=T.CODIGO_SAP)
					    INNER JOIN T_TERCEROS_ORGANIZACION O ON(T.CODIGO_SAP=O.CODIGO_SAP)
						INNER JOIN T_TERCEROS 			   V ON(V.CODIGO_SAP=O.CODIGO_VENDEDOR)
						INNER JOIN T_USUARIOS              U ON(V.CODIGO_SAP=U.CODIGO_SAP)
						INNER JOIN T_MATERIALES            M ON(M.CODIGO_MATERIAL=F.CODIGO_MATERIAL)
						INNER JOIN T_TERCEROS              PR ON PR.CODIGO_SAP=M.CODIGO_SAP
						
						WHERE YEAR(F.FECHA)=".$anio." and month(F.FECHA)=".$mes." AND U.ROLES_ID IN(14)
						AND F.TIPO_FACTURA IN(
											  'ZF01',       
											  'ZF03',   
											  'ZF05',   
											  'ZF07',   
											  'ZF09',   
											  'ZF10',   
											  'ZF11',   
											  'ZF12','S1','ZN')
						AND F.ORGANIZACION_VENTAS IN(".$org.")";
		
			    $sql.=" AND F.OFICINA_VENTAS IN(".$ofc.")";
				
				$sql.=" GROUP BY
						MONTH(F.FECHA),
						YEAR(F.FECHA),
						F.ORGANIZACION_VENTAS,
						PR.nit,
						PR.RAZON_COMERCIAL,
						PR.NOMBRES,
						PR.CODIGO_SAP,
						V.NOMBRES,
						U.ROLES_ID
						ORDER BY
						PR.NOMBRES";
				$query=GenerarArray($sql,"");
				echo json_encode($query);   

			  
  break;
}


?>