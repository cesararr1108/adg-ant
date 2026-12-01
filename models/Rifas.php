<?php
 require_once 'funciones.php';
 session_start();
 conectar();
 switch($_POST["op"]){
	 case 1:{
	 		 $sql="SELECT   
			        T.RAZON_COMERCIAL,
					T.NOMBRES
			 	   FROM T_TERCEROS T			
				   WHERE 
				   T.CODIGO_SAP='".$_POST["Pass"]."' ";
			
			 $Q=GenerarArray($sql,"");
			 echo json_encode($Q);
	 mssql_close();
	 }break;
	 case 2:{
	   $sql ="SELECT 
				 R.NIT,
				 R.GRUPO_ARTICULOS,
				 R.NOMBRES,
				 R.MONTO, 
				 CASE 
				  WHEN R.TIPO = 'C' THEN 'SORTEO'
				  WHEN R.TIPO = 'M' THEN 'MOTO' 
				  WHEN R.TIPO = 'B' THEN 'BONO'
				 END AS TIPO,
				 COMPRAS_21 = ISNULL((SELECT
									   SUM(P.VALOR_TOTAL) 
									 FROM T_PEDIDOS   P 
									 INNER JOIN T_MATERIALES M ON P.CODIGO = M.CODIGO_MATERIAL
									 INNER JOIN T_TERCEROS   T ON T.CODIGO_SAP = M.CODIGO_SAP
									 WHERE 
									 P.PASSPORT='".$_POST["Pass"]."' AND 
									 T.NIT LIKE('%'+R.NIT+'%')									
									),0),
				COMPRAS_22 = ISNULL((SELECT
									  SUM(P.VALOR_TOTAL) 
									 FROM  T_PEDIDOS_DIA2 P  
									 INNER JOIN T_MATERIALES M ON P.CODIGO = M.CODIGO_MATERIAL
									 INNER JOIN T_TERCEROS   T ON T.CODIGO_SAP = M.CODIGO_SAP
									 WHERE 
									 P.PASSPORT='".$_POST["Pass"]."' AND 
									 T.NIT LIKE('%'+R.NIT+'%')),0),
				COMPRAS_23 = ISNULL((SELECT
									  SUM(P.VALOR_TOTAL) 
									 FROM T_PEDIDOS_DIA1 P 
									 INNER JOIN T_MATERIALES M ON P.CODIGO = M.CODIGO_MATERIAL
									 INNER JOIN T_TERCEROS   T ON T.CODIGO_SAP = M.CODIGO_SAP
									 WHERE 
									 P.PASSPORT='".$_POST["Pass"]."' AND 
									 T.NIT LIKE('%'+R.NIT+'%')),0)
				FROM T_RIFAS R
				
				ORDER BY
				R.TIPO,
                R.NOMBRES";
	
		$Q=GenerarArray($sql,"");
		echo json_encode($Q);
	 }break;
	 case 3:
	     $sql ="SELECT
				
					SUM(V.VALOR_TOTAL) as total
					FROM V_PEDIDOS_DIAS_TOTAL V
					WHERE V.PASSPORT='".$_POST["Pass"]."'
					";
		 /*
		 $sql = "SELECT  
					TOTAL = ISNULL((SELECT SUM(P.VALOR_TOTAL) FROM T_PEDIDOS P WHERE P.PASSPORT = T.CODIGO_SAP),0),
					TOTAL_AYER  = ISNULL((SELECT SUM(P2.VALOR_TOTAL) FROM T_PEDIDOS_DIA1 P2 WHERE P2.PASSPORT = T.CODIGO_SAP),0),
					ISNULL(T.BOLETAS1,0) AS BOLETAS1,
					ISNULL(T.BOLETAS2,0) AS BOLETAS2,
					ISNULL(T.BOLETAS3,0) AS BOLETAS3
					FROM T_TERCEROS T 
					WHERE 
					T.CODIGO_SAP='".$_POST['Pass']."'";*/
		 $q = GenerarArray($sql,"");
		echo json_encode($q);
	break;
	case 4:
	 $sql ="SELECT 
				P.PASSPORT,
				T.NOMBRES,
				SUM(P.VALOR_TOTAL) AS VALOR
				FROM T_PEDIDOS P 
		
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = P.CODIGO_SAP
				WHERE 
				CAST(P.FECHA_HORA AS TIME) BETWEEN '13:00' AND '17:00' AND
				P.PASSPORT = '".$_POST['pass']."'
				GROUP BY
				P.PASSPORT,
				T.NOMBRES";
	  $q = GenerarArray($sql,"");
	  echo json_encode($q);
	break;
	case 5:
	 $sql ="SELECT
				compras_g = isnull((select sum(valor_total) from t_pedidos where passport= o.passport),0),
				compras_m = ISNULL((select sum(valor_total) from t_pedidos where passport= '0005' and  
							  cast(fecha_hora as time)>=CAST('07:00:00' as time) and 
							  cast(fecha_hora as time)<=CAST('10:00:00' as time)),0),
				compras_t = ISNULL((select sum(valor_total) from t_pedidos where passport= '0005' and  
							cast(fecha_hora as time)>=CAST('15:00:00' as time) and 
							cast(fecha_hora as time)<=CAST('20:00:00' as time)),0)         
				FROM T_USUARIOS O 
				WHERE 
				O.PASSPORT= '".$_POST['Pass']."' and 
				boletas3=0";
	  $q = GenerarArray($sql,"");
	  echo json_encode($q);
	break;
	
	 case "S_CLIENTE_PED":
		 $sql="SELECT 
					V.PASSPORT,
					SUM(v.VALOR_TOTAL)
					FROM V_PEDIDOS_DIAS_TOTAL V
					INNER JOIN T_MATERIALES M ON 	 M.CODIGO_MATERIAL	=V.CODIGO
					INNER JOIN T_TERCEROS   T ON	 T.CODIGO_SAP		=M.CODIGO_SAP
					INNER JOIN T_RIFAS  	R ON	 T.NIT LIKE '%'+R.NIT+'%'
					---WHERE 
					---V.PASSPORT = '10238534'
					GROUP BY
					V.PASSPORT
					---HAVING(sum(V.VALOR_TOTAL)>=1000000) 
					ORDER BY 
					SUM(V.VALOR_TOTAL) ASC";
		 $q = GenerarArray($sql,"");
	     echo json_encode($q);
	break;
	case "I_BOLETAS":
		 $datos=$_POST["datos"];
		 $insertados=array();
		 foreach($datos as $reg){
			
			 $insert="
		 			INSERT INTO T_BOLETAS_TOTALES(PASSPORT,CANT,COMPRA)
					VALUES('".$reg["passport"]."',".$reg["cant"].",".$reg["compra"].") ";	
			 $query=mssql_query($insert);
			 if($query){
				 $insertados[]=array('passport'=>$reg["passport"]);
			 }
		 }//
        echo  json_encode($insertados);
		 
	break;
	case "I_BOLETAS2":

			
			 $insert="INSERT INTO T_BOLETAS_TOTALES(PASSPORT,CANT,COMPRA)
					VALUES('".$_POST["pass"]."',".$_POST["cant"].",".$_POST["valor"].") ";	
			 $query=mssql_query($insert);
			 if($query){
				echo $_POST["pass"];
			 }else{
				echo 0;
			 }
		 
	break;
 }