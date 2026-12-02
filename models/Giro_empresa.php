<?php
require('funciones.php');
//REDONDEO YA QUE MOVIERON LA PUTA FUNCION DE HANACONECT Y AHORA TRAE DECIMALES
function UnirValores($arreglo1,$arreglo2){
	foreach ($arreglo1 as $key => $value) {
		$arreglo1[$key]['CTOTAL'] = round($arreglo1[$key]['CTOTAL']);
	}
	foreach ($arreglo1 as $key => $value) {
		$arreglo1[$key]['ITOTAL'] = round($arreglo2[$key]['ITOTAL']);
	}

	return $arreglo1;

}

function VerificarCiudades($almacenes,$etiq_valor){
//A ESTA FUNCION SE LE ENVIA EL ARRAY DE CIUDADES CON VALORES VERIFICA QUE EXISTAN Y ESTEN EN EL MISMO ORDEN QUE CIUDADES_VERIFICAR 
// Ciudades a verificar
$ciudades_verificar = array('MONTERIA', 'CARTAGENA', 'MEDELLIN', 'BOGOTA', 'CALI', 'BARRANQUILLA');
// Arreglo temporal para almacenar las ciudades encontradas en el orden de $ciudades_verificar
$almacenes_ordenados = array();

// Verificar si las ciudades existen y agregarlas si no, manteniendo el orden de $ciudades_verificar
foreach ($ciudades_verificar as $ciudad) {
    $ciudad_encontrada = false;
    foreach ($almacenes as $almacen) {
        if ($almacen['ALMACEN'] == $ciudad) {
            $ciudad_encontrada = true;
            array_push($almacenes_ordenados, $almacen);
            break;
        }
    }
    if (!$ciudad_encontrada) {
        array_push($almacenes_ordenados, array('ALMACEN' => $ciudad, $etiq_valor => 0));
    }
}
// Actualizar $almacenes con el arreglo temporal
$almacenes = $almacenes_ordenados;
return $almacenes;
}
$fechai=$_POST["fechai"];
		$fechai=str_replace("-", "", $fechai);

		$fechaf=$_POST["fechaf"];
		$fechaf=str_replace("-", "", $fechaf);
switch($_POST["op"]){
	case "Compras/Ingreso_mercancia":
		if($_POST["filtro"]==1){

		}
		$sql="SELECT  
		CASE 
		WHEN EKPO.LGORT = 'MT01' THEN 'MONTERIA'
		WHEN EKPO.LGORT = 'CA01' THEN 'CARTAGENA'
		WHEN EKPO.LGORT = 'ME01' THEN 'MEDELLIN'
		WHEN EKPO.LGORT = 'BT01' THEN 'BOGOTA'
		WHEN EKPO.LGORT = 'CL01' THEN 'CALI'
		WHEN EKPO.LGORT = 'RQ01' THEN 'BARRANQUILLA'
		END ALMACEN,
 		ROUND(SUM(EKPO.NETWR) * 100) AS CTOTAL 
		FROM EKKO
		INNER JOIN EKPO ON EKPO.EBELN = EKKO.EBELN
		WHERE EKKO.BEDAT BETWEEN '$fechai' AND '$fechaf' AND
		SUBSTR(EKKO.ERNAM,1,3)='COM'
		--AND EKKO.BUKRS = '1000'
		GROUP BY  
		  EKPO.LGORT 
		 ORDER BY
		 CASE 
		WHEN EKPO.LGORT = 'MT01' THEN 1
		WHEN EKPO.LGORT = 'CA01' THEN 2
		WHEN EKPO.LGORT = 'ME01' THEN 3
		WHEN EKPO.LGORT = 'BT01' THEN 4
		WHEN EKPO.LGORT = 'CL01' THEN 5
		WHEN EKPO.LGORT = 'RQ01' THEN 6 
		END ASC  ";
		$result1=VerificarCiudades(generarArrayHana($sql),'CTOTAL');
		
		$sql="SELECT  
		CASE 
		WHEN A.WERKS = 'MM01' THEN 'MONTERIA'
		WHEN A.WERKS = 'MC01' THEN 'CARTAGENA'
		WHEN A.WERKS = 'RM01' THEN 'MEDELLIN'
		WHEN A.WERKS = 'RB01' THEN 'BOGOTA'
		WHEN A.WERKS = 'RC01' THEN 'CALI'
		WHEN A.WERKS = 'RQ01' THEN 'BARRANQUILLA'
		END ALMACEN,
        ROUND(SUM(A.DMBTR ) * 100) AS ITOTAL
 FROM EKBE AS A
      JOIN MARA AS B ON A.MANDT = B.MANDT AND A.MATNR = B.MATNR
      JOIN EKKO AS E ON E.MANDT = A.MANDT AND E.EBELN = A.EBELN
      JOIN EKPO AS G ON G.MANDT = A.MANDT AND G.EBELN = A.EBELN AND G.EBELP = A.EBELP
      JOIN MAKT AS C ON C.MANDT = A.MANDT AND C.MATNR = A.MATNR
      JOIN T023T AS D ON D.MANDT = B.MANDT AND D.MATKL = B.MATKL
      JOIN MATDOC AS K ON K.MANDT = A.MANDT AND K.MBLNR = A.BELNR AND K.MJAHR = A.GJAHR
      JOIN MLAN AS P ON P.MANDT = A.MANDT AND P.MATNR = A.MATNR AND P.ALAND = 'CO'
      JOIN TMKM1T AS Q ON Q.MANDT = A.MANDT AND Q.TAXIM = P.TAXIM
 WHERE A.MANDT = '400' AND
       --E.BUKRS = '1000' AND
       K.HEADER_COUNTER = 1 AND
       A.BEWTP = 'E' AND
       K.BWART = '101' AND
       Q.SPRAS = 'S' AND
       Q.LAND1 = 'CO' AND
       A.BUDAT BETWEEN '$fechai' AND '$fechaf' 
 GROUP BY A.WERKS
 ORDER BY 
 CASE 
		WHEN A.WERKS = 'MM01' THEN 1
		WHEN A.WERKS = 'MC01' THEN 2
		WHEN A.WERKS = 'RM01' THEN 3
		WHEN A.WERKS = 'RB01' THEN 4
		WHEN A.WERKS = 'RC01' THEN 5
		WHEN A.WERKS = 'RQ01' THEN 6
		END ASC ";
		$result2=VerificarCiudades(generarArrayHana($sql),'ITOTAL');
		$result=UnirValores($result1,$result2);
		
		echo json_encode($result);
	break;
	case "Pedidos/Facturacion":
		$sql="SELECT CASE 
		WHEN TZ.VWERK = 'MM01' THEN 'MONTERIA'
		WHEN TZ.VWERK = 'MC01' THEN 'CARTAGENA'
		WHEN TZ.VWERK = 'RM01' THEN 'MEDELLIN'
		WHEN TZ.VWERK = 'RB01' THEN 'BOGOTA'
		WHEN TZ.VWERK = 'RC01' THEN 'CALI'
		WHEN TZ.VWERK = 'RQ01' THEN 'BARRANQUILLA'
		END ALMACEN,
       ROUND(SUM((TPD.KZWI4) * 100)) CTOTAL 
FROM VBAK AS TP
     JOIN VBAP AS TPD ON TP.VBELN = TPD.VBELN
     JOIN KNVV AS TZ ON TZ.KUNNR = TP.KUNNR AND TZ.MANDT = '400' AND TZ.VKORG = TP.VKORG AND TZ.VTWEG = '10'
WHERE TP.ERDAT BETWEEN '$fechai' AND '$fechaf'  AND 
      TP.AUART IN ('ZDIS', 'ZPWC', 'ZPWL', 'ZPWT', 'ZPWA', 'ZPWP', 'ZPWV') 
GROUP BY TZ.VWERK
ORDER BY 
 CASE 
		WHEN TZ.VWERK = 'MM01' THEN 1
		WHEN TZ.VWERK = 'MC01' THEN 2
		WHEN TZ.VWERK = 'RM01' THEN 3
		WHEN TZ.VWERK = 'RB01' THEN 4
		WHEN TZ.VWERK = 'RC01' THEN 5
		WHEN TZ.VWERK = 'RQ01' THEN 6
		END ASC ";
		$result1=VerificarCiudades(generarArrayHana($sql),'CTOTAL');
		
		$sql="SELECT CASE 
		WHEN TZ.VWERK = 'MM01' THEN 'MONTERIA'
		WHEN TZ.VWERK = 'MC01' THEN 'CARTAGENA'
		WHEN TZ.VWERK = 'RM01' THEN 'MEDELLIN'
		WHEN TZ.VWERK = 'RB01' THEN 'BOGOTA'
		WHEN TZ.VWERK = 'RC01' THEN 'CALI'
		WHEN TZ.VWERK = 'RQ01' THEN 'BARRANQUILLA'
		END ALMACEN,
	  ROUND( SUM((TP.NETWR) * 100)) ITOTAL 
FROM VBRK AS TP
	   JOIN KNVV AS TZ ON TZ.KUNNR = TP.KUNRG  AND TZ.MANDT = '400' AND TZ.VKORG = TP.VKORG AND TZ.VTWEG = '10'
WHERE TP.ERDAT BETWEEN '$fechai' AND '$fechaf' AND TP.MANDT='400' AND TP.FKART NOT IN ('ZSR1','ZSR2','ZSR3')  
GROUP BY TZ.VWERK
ORDER BY 
 CASE 
		WHEN TZ.VWERK = 'MM01' THEN 1
		WHEN TZ.VWERK = 'MC01' THEN 2
		WHEN TZ.VWERK = 'RM01' THEN 3
		WHEN TZ.VWERK = 'RB01' THEN 4
		WHEN TZ.VWERK = 'RC01' THEN 5
		WHEN TZ.VWERK = 'RQ01' THEN 6
END ASC ";
		$result2=VerificarCiudades(generarArrayHana($sql),'ITOTAL');
		$result=UnirValores($result1,$result2);
		echo json_encode($result);
	break;

	case "Pedidoszpic/Facturacion":
		$sql="SELECT CASE 
		WHEN TZ.VWERK = 'MM01' THEN 'MONTERIA'
		WHEN TZ.VWERK = 'MC01' THEN 'CARTAGENA'
		WHEN TZ.VWERK = 'RM01' THEN 'MEDELLIN'
		WHEN TZ.VWERK = 'RB01' THEN 'BOGOTA'
		WHEN TZ.VWERK = 'RC01' THEN 'CALI'
		WHEN TZ.VWERK = 'RQ01' THEN 'BARRANQUILLA'
		END ALMACEN,
       ROUND(SUM((TPD.KZWI4) * 100)) CTOTAL 
FROM VBAK AS TP
     JOIN VBAP AS TPD ON TP.VBELN = TPD.VBELN
     JOIN KNVV AS TZ ON TZ.KUNNR = TP.KUNNR AND TZ.MANDT = '400' AND TZ.VKORG = TP.VKORG AND TZ.VTWEG = '10'
WHERE TP.ERDAT BETWEEN '$fechai' AND '$fechaf'  AND 
      TP.AUART IN ('ZDIS', 'ZPWC', 'ZPWL', 'ZPWT', 'ZPWA', 'ZPWP', 'ZPWV', 'ZPIC') 
GROUP BY TZ.VWERK
ORDER BY 
 CASE 
		WHEN TZ.VWERK = 'MM01' THEN 1
		WHEN TZ.VWERK = 'MC01' THEN 2
		WHEN TZ.VWERK = 'RM01' THEN 3
		WHEN TZ.VWERK = 'RB01' THEN 4
		WHEN TZ.VWERK = 'RC01' THEN 5
		WHEN TZ.VWERK = 'RQ01' THEN 6
		END ASC ";
		$result1=VerificarCiudades(generarArrayHana($sql),'CTOTAL');
		
		$sql="SELECT 	CASE 
    WHEN SUBSTRING(TP.BZIRK, 1, 2) = '11' THEN 'MONTERIA'
    WHEN SUBSTRING(TP.BZIRK, 1, 2) = '12' THEN 'CARTAGENA'
    WHEN SUBSTRING(TP.BZIRK, 1, 2) = '21' THEN 'MEDELLIN'
    WHEN SUBSTRING(TP.BZIRK, 1, 2) = '22' THEN 'BOGOTA'
    WHEN SUBSTRING(TP.BZIRK, 1, 2) = '23' THEN 'CALI'
    WHEN SUBSTRING(TP.BZIRK, 1, 2) = '24' THEN 'BARRANQUILLA'
END AS ALMACEN,
SUM(CASE
		WHEN TP.FKART LIKE 'ZNC%' THEN ROUND(TP.NETWR * -100, 0)
		ELSE ROUND(TP.NETWR * 100, 0)
	END) AS ITOTAL
 FROM VBRK AS TP
	   JOIN KNVV AS TZ ON TZ.KUNNR = TP.KUNRG  AND TZ.MANDT = '400' AND TZ.VKORG = TP.VKORG AND TZ.VTWEG = '10'
WHERE TP.ERDAT BETWEEN '$fechai' AND '$fechaf' AND TP.MANDT='400'  AND TP.FKART IN ('ZF01', 'ZF03', 'ZF05', 'ZF07', 'ZF09', 'ZF10', 'ZF11', 'ZF12', 'ZNC2', 'ZF13', 'ZF14', 'ZF15', 'ZF16', 'ZF17', 'ZF18') --TP.FKART NOT IN ('ZSR1','ZSR2','ZSR3')    
GROUP BY
	SUBSTRING(TP.BZIRK, 1, 2) 
ORDER BY
	CASE
		WHEN SUBSTRING(TP.BZIRK, 1, 2) = '11' THEN '1'
		WHEN SUBSTRING(TP.BZIRK, 1, 2) = '12' THEN '2'
		WHEN SUBSTRING(TP.BZIRK, 1, 2) = '21' THEN '3'
		WHEN SUBSTRING(TP.BZIRK, 1, 2) = '22' THEN '4'
		WHEN SUBSTRING(TP.BZIRK, 1, 2) = '23' THEN '5'
		WHEN SUBSTRING(TP.BZIRK, 1, 2) = '24' THEN '6'
	END ASC ";
 		$result2=VerificarCiudades(generarArrayHana($sql),'ITOTAL');
		$result=UnirValores($result1,$result2);
		echo json_encode($result);
	break;
	case "Pedidos/Facturacion/Tipos":
		$sql="SELECT TP.AUART CLASE,
		              CASE 
						WHEN TZ.VWERK = 'MM01' THEN 'MONTERIA'
						WHEN TZ.VWERK = 'MC01' THEN 'CARTAGENA'
						WHEN TZ.VWERK = 'RM01' THEN 'MEDELLIN'
						WHEN TZ.VWERK = 'RB01' THEN 'BOGOTA'
						WHEN TZ.VWERK = 'RC01' THEN 'CALI'
						WHEN TZ.VWERK = 'RQ01' THEN 'BARRANQUILLA'
						END ALMACEN,
					   ROUND(SUM((TPD.KZWI4) * 100)) CTOTAL 
				FROM VBAK AS TP
					 JOIN VBAP AS TPD ON TP.VBELN = TPD.VBELN
					 JOIN KNVV AS TZ ON TZ.KUNNR = TP.KUNNR AND TZ.MANDT = '400' AND TZ.VKORG = TP.VKORG AND TZ.VTWEG = '10'
				WHERE TP.ERDAT BETWEEN '$fechai' AND '$fechaf'  AND   TP.AUART LIKE 'ZP%' 
				GROUP BY TZ.VWERK,TP.AUART
				ORDER BY 
				 CASE 
						WHEN TZ.VWERK = 'MM01' THEN 1
						WHEN TZ.VWERK = 'MC01' THEN 2
						WHEN TZ.VWERK = 'RM01' THEN 3
						WHEN TZ.VWERK = 'RB01' THEN 4
						WHEN TZ.VWERK = 'RC01' THEN 5
						WHEN TZ.VWERK = 'RQ01' THEN 6
						END ASC ";
		$result1=generarArrayHana($sql);
		
		/*$sql="SELECT CASE 
					WHEN TZ.VWERK = 'MM01' THEN 'MONTERIA'
					WHEN TZ.VWERK = 'MC01' THEN 'CARTAGENA'
					WHEN TZ.VWERK = 'RM01' THEN 'MEDELLIN'
					WHEN TZ.VWERK = 'RB01' THEN 'BOGOTA'
					WHEN TZ.VWERK = 'RC01' THEN 'CALI'
					WHEN TZ.VWERK = 'RQ01' THEN 'BARRANQUILLA'
					END ALMACEN,
				  ROUND( SUM((TP.NETWR) * 100)) ITOTAL 
			FROM VBRK AS TP
			JOIN KNVV AS TZ ON TZ.KUNNR = TP.KUNRG  AND TZ.MANDT = '400' AND TZ.VKORG = TP.VKORG AND TZ.VTWEG = '10'
			WHERE TP.ERDAT BETWEEN '$fechai' AND '$fechaf' AND
			TP.MANDT='400'  
			GROUP BY TZ.VWERK
			ORDER BY 
			 CASE 
					WHEN TZ.VWERK = 'MM01' THEN 1
					WHEN TZ.VWERK = 'MC01' THEN 2
					WHEN TZ.VWERK = 'RM01' THEN 3
					WHEN TZ.VWERK = 'RB01' THEN 4
					WHEN TZ.VWERK = 'RC01' THEN 5
					WHEN TZ.VWERK = 'RQ01' THEN 6
			END ASC ";
		$result2=VerificarCiudades(generarArrayHana($sql),'ITOTAL');
		$result=UnirValores($result1,$result2);*/
		echo json_encode($result1);
	break;
	}
?>