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
		
		//print_r($_POST);
        $sql="SELECT
					T.CODIGO_SAP,
					ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE,
					ISNULL(SUM(F.P_NETO),0) AS COMPRAS,
					C.MONTO1 ,
					C.MONTO2,
					C.MONTO3,
					C.PCJ1,
					C.PCJ2,
					C.PCJ3,
					T2.OFICINA_VENTAS,
					ISNULL(TL.NOMBRES,TL.RAZON_COMERCIAL) AS TELEVENDEDOR,
					C.CODIGO_SAP_LAB,
					C.ID
					FROM T_PLANES_CRECIMIENTOS C
					INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=C.CODIGO_SAP
					INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP AND T2.OFICINA_VENTAS IN(".$oficina_ventas.") 
					LEFT JOIN T_TERCEROS      TV ON TV.CODIGO_SAP=T2.CODIGO_VENDEDOR
					LEFT JOIN T_TERCEROS      TL ON TL.CODIGO_SAP=T2.CODIGO_TELEVENDEDOR 
					LEFT  JOIN V_FACTURACION   F ON F.CODIGO_SAP =T2.CODIGO_SAP AND MONTH(F.FECHA_FIN)=".$_POST["mes"]."
																			    AND YEAR(F.FECHA_FIN) =".$_POST["ano"]."
																			    AND F.GRUPO_ARTICULOS='GEN01160'  
																			    AND F.ORGANIZACION_VENTAS='".$_SESSION["ses_NumOrg"]."'
																			 ";
																			 
																			 
			$sql.=" WHERE C.CODIGO_SAP_LAB='60001020' AND C.OFICINA IN(".$oficina_ventas.") ";																 
					
			if($rol==12){
				$sql.=" AND TL.CODIGO_SAP='".$codigo_sap."' ";
			}
			if($rol==14){
				$sql.=" AND TV.CODIGO_SAP='".$codigo_sap."' ";
			}
			$sql.=" GROUP BY
					T.CODIGO_SAP,
					T2.OFICINA_VENTAS,
					ISNULL(T.RAZON_COMERCIAL,T.NOMBRES),
					C.MONTO1 ,
					C.MONTO2,
					C.MONTO3,
					C.PCJ1,
					C.PCJ2,
					C.PCJ3,
					C.ID,
					TL.NOMBRES,
					TL.RAZON_COMERCIAL,
					C.CODIGO_SAP_LAB
					
					ORDER BY
					ISNULL(SUM(F.P_NETO_IVA),0) DESC";
   
     //$Query  = GenerarArray($sql,"");
     $result = mssql_query($sql);
	 $datos=array();
   	 while($row = mssql_fetch_assoc($result)){
		 
		/*
		 //OCTUBRE
		 if($row["CODIGO_SAP"]=='10236056' && $_POST["mes"]==10){
			$row['COMPRAS']=42362012;
			 
		 }//
		 if($row["CODIGO_SAP"]=='10236409' && $_POST["mes"]==10){
			$row['COMPRAS']=32887912;
			 
		 }//
		 
		 
		 //NOVIEMBRE
		 if($row["CODIGO_SAP"]=='10236056' && $_POST["mes"]==11){
			$row['COMPRAS']=72072396;
			 
		 }//
		 
		 if($row["CODIGO_SAP"]=='10233591' && $_POST["mes"]==12 ){
			 $row['COMPRAS']=$row['COMPRAS']-152042400;
		 }
		 
		 if($row["CODIGO_SAP"]=='10033009' && $_POST["mes"]==12 ){
			$row['COMPRAS']=$row['COMPRAS']+152042400;
		 }*/
		 
		 if($row["CODIGO_SAP"]=='10018934' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 2678142;
		 }
		 
		 if($row["CODIGO_SAP"]=='10238318' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9907706;
		 }
		 
		 if($row["CODIGO_SAP"]=='10232440' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9907706;
		 }
		 if($row["CODIGO_SAP"]=='10015507' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9279648;
		 }	
		 
		  if($row["CODIGO_SAP"]=='10238705' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9279648;
		 }	
		 if($row["CODIGO_SAP"]=='10021695' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9279648;
		 }
		 if($row["CODIGO_SAP"]=='10238592' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9279648;
		 }
		 if($row["CODIGO_SAP"]=='10234981' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9279648;
		 }
		 if($row["CODIGO_SAP"]=='10192896' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 9279648;
		 }
		 if($row["CODIGO_SAP"]=='10236749' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 10126600;
		 }
		 if($row["CODIGO_SAP"]=='10231713' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 10126600;
		 }
		 if($row["CODIGO_SAP"]=='10020888' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 10126600;
		 }	
		 
		 
		 
		 if($row["CODIGO_SAP"]=='10238318' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 15690304;
		 }	
		 if($row["CODIGO_SAP"]=='10018934' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 994248;
		 }	
		 if($row["CODIGO_SAP"]=='10016235' && $_POST["mes"] == 8 ){
			$row['COMPRAS'] = 2678184;
		 }	
		 
		 if($row["CODIGO_SAP"]=='10075635' && $_POST["mes"] == 12 && $_POST["ano"] == 2021 ){
			$row['COMPRAS'] = $row['COMPRAS']+46920516;
		 }	
		
		 $datos[] =array(
		                 'CODIGO_SAP'		=>$row['CODIGO_SAP'],
						 'CLIENTE'   		=>utf8_decode($row['CLIENTE']),
						 'COMPRAS'   		=>$row['COMPRAS'],
						 'MONTO1'    		=>$row['MONTO1'],
						 'MONTO2'    		=>$row['MONTO2'],
						 'MONTO3'    		=>$row['MONTO3'],
						 'PCJ1'      		=>$row['PCJ1'],
						 'PCJ2'      		=>$row['PCJ2'],
						 'PCJ3'      		=>$row['PCJ3'],
						 'OFICINA_VENTAS'   =>$row['OFICINA_VENTAS'],
						 'TELEVENDEDOR'     =>utf8_decode($row['TELEVENDEDOR']),
						 'CODIGO_SAP_LAB'   =>$row['CODIGO_SAP_LAB'],
						 'ID'               =>$row['ID']
		 );
	 }
   
   echo json_encode($datos);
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
														 WHERE ID='".$_POST["if"]."'
														      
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
	case "cargar_datos_lasante":
		
        $oficina_ventas=$_POST["oficina_ventas"];
		$rol           =$_POST["rol"];
		$codigo_sap    =$_POST["codigo_sap"];			
		
        $sql="SELECT
					T.CODIGO_SAP,
					ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE,
					CASE 
						WHEN C.CODIGO_SAP='10236454' AND month(f.FECHA_FIN)=".$_POST["mes"]." THEN 36070929
						WHEN C.CODIGO_SAP='10019639' AND month(f.FECHA_FIN)=".$_POST["mes"]."  THEN 3679196	  
					ELSE ISNULL(SUM(F.P_NETO),0) 
					END 
					AS COMPRAS,
					C.MONTO1 ,
					C.MONTO2,
					C.MONTO3,
					C.PCJ1,
					C.PCJ2,
					C.PCJ3,
					T2.OFICINA_VENTAS,
					ISNULL(TL.NOMBRES,TL.RAZON_COMERCIAL) AS TELEVENDEDOR,
					C.ID,
					C.CODIGO_SAP_LAB
					FROM T_PLANES_CRECIMIENTOS C
					INNER JOIN T_TERCEROS T ON T.CODIGO_SAP=C.CODIGO_SAP
					INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP AND t2.OFICINA_VENTAS IN(".$oficina_ventas.")
					INNER JOIN T_TERCEROS TV ON TV.CODIGO_SAP=T2.CODIGO_VENDEDOR
					INNER JOIN T_TERCEROS TL ON TL.CODIGO_SAP=T2.CODIGO_TELEVENDEDOR 
					LEFT JOIN V_FACTURACION F ON F.CODIGO_SAP=T2.CODIGO_SAP  AND MONTH(F.FECHA_FIN)=".$_POST["mes"]."
									AND YEAR(F.FECHA_FIN) =".$_POST["ano"]."
									AND F.GRUPO_ARTICULOS IN(
															'GALE1620',
															'LASG1621',
															'LASO1622'
															) ";
																			 
																			 
			$sql.=" WHERE C.CODIGO_SAP_LAB='10000727' AND C.SUB=0  AND C.OFICINA IN(".$oficina_ventas.") ";																 
					
			if($rol==12){
				$sql.=" AND TL.CODIGO_SAP='".$codigo_sap."' ";
			}
			if($rol==14){
				$sql.=" AND TV.CODIGO_SAP='".$codigo_sap."' ";
			}
			$sql.=" GROUP BY
					T.CODIGO_SAP,
					T2.OFICINA_VENTAS,
					ISNULL(T.RAZON_COMERCIAL,T.NOMBRES),
					C.MONTO1 ,
					C.MONTO2,
					C.MONTO3,
					C.PCJ1,
					C.PCJ2,
					C.PCJ3,
					TL.NOMBRES,
					C.ID,
					TL.RAZON_COMERCIAL,
					C.CODIGO_SAP_LAB,
					C.CODIGO_SAP,
					month(f.FECHA_FIN)
					ORDER BY
					ISNULL(SUM(F.P_NETO_IVA),0) DESC";
  // echo  $sql;
   $Query=GenerarArray($sql,"");
   echo json_encode($Query);
   mssql_close();
	break;
}

?>