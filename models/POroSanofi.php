<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
   
   case "cargar_ven":
           $codigo_sap=$_POST["cod_sap"];
           $sql="SELECT * FROM T_USUARIOS WHERE CODIGO_SAP='".$codigo_sap."'";
		   $Query=GenerarArray($sql,"");
           echo json_encode($Query);
   break;
   case "cargar_datos":
        $oficina_ventas=$_POST["oficina_ventas"];
		$rol           =$_POST["rol"];
		$codigo_sap    =$_POST["codigo_sap"];
        $sql="SELECT
				  T.CODIGO_SAP,
				  ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE,
				  ISNULL(SUM(F.P_NETO),0) AS COMPRAS,
				  C.MONTO1 ,
				  C.MONTO2 ,
				  C.MONTO3 ,
				  C.MONTO4 ,
				  C.PCJ1,
				  C.PCJ2,
				  C.PCJ3,
				  C.PCJ4,
				  T2.OFICINA_VENTAS,
				  CASE T2.OFICINA_VENTAS
					  WHEN '1100' THEN 'MONTERIA'
					  WHEN '2100' THEN 'MEDELLIN'
					  WHEN '1200' THEN 'CARTAGENA'
					  WHEN '2200' THEN 'BOGOTA'
				  END AS  OFICINA_NOMBRE,
				  ISNULL(TL.NOMBRES,TL.RAZON_COMERCIAL) AS TELEVENDEDOR,
				  C.CODIGO_SAP_LAB,
				  C.ID
				FROM T_PLANES_CRECIMIENTOS C
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=C.CODIGO_SAP
				INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP AND t2.OFICINA_VENTAS IN(".$oficina_ventas.")
				LEFT  JOIN T_TERCEROS TV ON TV.CODIGO_SAP=T2.CODIGO_VENDEDOR
				LEFT  JOIN T_TERCEROS TL ON TL.CODIGO_SAP=T2.CODIGO_TELEVENDEDOR 
				LEFT JOIN V_FACTURACION F ON F.CODIGO_SAP=T2.CODIGO_SAP  AND MONTH(F.FECHA_FIN)>=".(int)$_POST["mesIni"]." 
				                                                         AND MONTH(F.FECHA_FIN)<=".(int)$_POST["mesFin"]." 
																		 AND YEAR(F.FECHA_FIN) =".(int)$_POST["ano"]."
																		 AND F.GRUPO_ARTICULOS ='SANO2642'";
																		 
																		 
		$sql.=" WHERE C.CODIGO_SAP_LAB='60010971' ";																 
				
		if($rol==12){
			$sql.=" AND TL.CODIGO_SAP='".$codigo_sap."' ";
		}
		if($rol==14){
			$sql.=" AND TV.CODIGO_SAP='".$codigo_sap."' ";
		}
		$sql.=" AND C.OFICINA='".$oficina_ventas."' ";
		
		$sql.=" GROUP BY
				  ISNULL(T.RAZON_COMERCIAL,T.NOMBRES),
				  T.CODIGO_SAP,
				  C.CODIGO_SAP_LAB,
				  C.ID, 
				  T2.OFICINA_VENTAS,
				  C.MONTO1 ,
				  C.MONTO2 ,
				  C.MONTO3 ,
				  C.MONTO4 ,
				  C.PCJ1,
				  C.PCJ2,
				  C.PCJ3,
				  C.PCJ4,
				  ISNULL(TL.NOMBRES,TL.RAZON_COMERCIAL)					
				 ORDER BY
				  ISNULL(SUM(F.P_NETO_IVA),0) DESC";
					//echo $sql;
   
   $Query=GenerarArray($sql,"");
   echo json_encode($Query);
   mssql_close();
   break;
   case "editar":
                  
				  $sql="UPDATE T_PLANES_CRECIMIENTOS SET CODIGO_SAP='".$_POST["cod_sap"]."',
				                                         MONTO1    ='".$_POST["cop1"]."',
														 MONTO2    ='".$_POST["cop2"]."',
														 MONTO3    ='".$_POST["cop3"]."',
														 PCJ1      ='".$_POST["nt1"]."',
														 PCJ2      ='".$_POST["nt2"]."',
														 PCJ3      ='".$_POST["nt3"]."'
														 WHERE ID='".$_POST["id"]."'
														      
														 ";
				  $result = mssql_query($sql);
				  if($result){
					  echo 1;
				  }else{
					  echo 0;  
				  }
   break;
   case "eliminar":
                   $sql="DELETE FROM T_PLANES_CRECIMIENTOS WHERE ID='".$_POST["id"]."' 	 ";
				  $result = mssql_query($sql);
				  if($result){
					  echo 1;
				  }else{
					  echo 0;  
				  }
   break;
}

?>