<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'B_FACTURAS':{
	 $sql = "SELECT 
			  T.CODIGO_SAP,
			  T.NOMBRES AS CLIENTE,
			  T.RAZON_COMERCIAL AS RAZON,
			  F.NUMERO_PEDIDO,
			  CAST(P.FECHA_PEDIDO AS DATE) AS FECHA_PEDIDO,
			  P.USUARIO AS USR_PEDIDO,
			  F.TIPO_FACTURA,
			  F.NUMERO_FACTURA,
			  F.FECHA_INICIO AS FECHA_FACTURA
			FROM T_PEDIDOS_FACTURA F 
			INNER JOIN T_PEDIDOS P ON P.NUMERO = F.NUMERO_PEDIDO
			INNER JOIN T_USUARIOS TU ON TU.LOGIN=P.USUARIO
			INNER JOIN T_PEDIDOS_FACTURA_DETALLE D ON D.NUMERO_FACTURA = F.NUMERO_FACTURA AND 
                                                      D.NUMERO_PEDIDO  = F.NUMERO_PEDIDO
			INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = P.CODIGO_SAP
			INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL=D.CODIGO_MATERIAL
			INNER JOIN T_TERCEROS    PR ON PR.CODIGO_SAP=M.CODIGO_SAP
			WHERE 
			  F.FECHA_INICIO BETWEEN '".$_POST['fh1']."' AND '".$_POST['fh2']."' AND 
			  P.ORGANIZACION_VENTAS = '".$_POST['org']."' AND 
			  F.TIPO_FACTURA LIKE 'ZF%'";
			//Filtro de clientes
			if($_POST['codigo']!=''){
		     $sql.=" AND T.CODIGO_SAP = '".$_POST['codigo']."'";
			}
			//Filtro de materiales
			if($_POST['material']!=''){
		     $sql.=" AND D.CODIGO_MATERIAL = '".$_POST['material']."' ";
			}
			//Filtro de usuarios transferencistas y proveedores
			if(@$_SESSION["ses_RolesId"] == 12 || 
			   @$_SESSION["ses_RolesId"] == 11 || 
			   @$_SESSION["ses_RolesId"] == 120){
				$sql.=" AND P.USUARIO='".@$_SESSION["ses_Login"]."' ";
			}
			if(@$_SESSION["ses_RolesId"] == 9 ){

			  $sql.=" AND TU.ROLES_ID IN ('11','120') AND PR.CODIGO_SAP IN(
			  								SELECT 
											      CODIGO_SAP
											FROM T_TERCEROS 
											WHERE TIPO_TERCERO='Z006' AND ";

					 switch($_SESSION["ses_NitPro"]){
							   case '817001644':{$sql.= "nit like('%817001644%') OR nit like('%800226384%') OR 
													   nit like('%830010337%') OR nit like('%860000753%')";}break;//GENFAR-SANOFY-MEDLEY
							   case '900735454':{$sql.= "nit like('%900735454%') OR nit like('%830109901%')";}break;//PADEL   - 3Q
							   case '800174633':{$sql.= "nit like('%800174633%') OR nit like('%860074358%')";}break;//BUSSIE  - LABINCO
							   case '890902165':{$sql.= "nit like('%890902165%') OR nit like('%900436298%')";}break;//LAPROFF - LEBRIUT
							   case '800168135':{$sql.= "nit like('%800168135%') OR nit like('%900136364%')";}break;//FARPAQ  - PFFARMACEUTICA
							   case '860501437':{$sql.= "nit like('%860501437%') OR nit like('%800194450%')";}break;//ARMOFAR - QUIMICA PATRIC
							   case '900145434':{$sql.= "nit like('%900145434%') OR nit like('%900710313%')";}break;//UNIDOS NAC. - LAB. BIO LINE
							   case '890300684':{$sql.= "nit like('%890300684%') OR nit like('%900253413%')";}break;//RECKIT. - MEAD JOHNSONS
							   //transferencista SUPERNUMERARIA VOSPINA --VALENTINA 
							   case "999999":
									   //padel && 3Q
									   $sql.= "  
											  nit like('%900735454%') OR
											  nit like('%830109901%') OR
											  nit like('%860507994%') OR
											  nit like('%900828998%') OR
											  nit like('%805030336%') ";
							break;
							case "888888":
								   $sql.= "     /*UNILEVER*/
											  nit like('%860002518%') OR
											  /*CRUZ AZUL*/
											  nit like('%900703991%') OR
											  /*BAYER*/
											  nit like('%860001942%')";
							break;
				   default :{$sql.= "nit like('%".$_SESSION["ses_NitPro"]."%')";}break;//DEFAULT
				 }// switch($_SESSION["ses_NitPro"]){
					
                $sql.="  ) ";
				
			}// rol
								//$sql.=" AND PR.CODIGO_SAP='".$_SESSION["ses_CodSap"]."' AND P.USUARIO='".trim($_SESSION["ses_Login"])."'";
			
			// $sql.=" AND P.USUARIO = '".@$_SESSION["ses_Login"]."'";
	$sql.= " GROUP BY
			  T.CODIGO_SAP,
			  F.NUMERO_PEDIDO,
			  P.FECHA_PEDIDO,
			  P.USUARIO,
			  F.TIPO_FACTURA,
			  F.NUMERO_FACTURA,
			  F.FECHA_INICIO,
			  F.USUARIO,
			  T.NOMBRES,
			  T.RAZON_COMERCIAL";
	 ///echo $sql;
	  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
 }break;
 case "B_CLIENTE":
                    $sql="SELECT
					       T.CODIGO_SAP,
					       ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE
						  FROM T_TERCEROS T
						  INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP
						  WHERE T2.ORGANIZACION_VENTAS='".$_SESSION["ses_NumOrg"]."' AND T.CODIGO_SAP='".$_SESSION["ses_CodSap"]."'";
					  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
 break;
}

?>