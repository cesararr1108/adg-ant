<?php
require('funciones.php'); 
switch($_POST["op"]){
	case "Monitor_stock_minimo":
		$sql="SELECT
                 MATERIAL,
                 DESCRIPCION,
                 LOTE,
                 UBICACION,
                 STOCK_ACTUAL,
                 STOCK_MINIMO,
                 STOCK_VOL
             FROM
                 (
                 SELECT
                     CAST(L.MATNR AS BIGINT) AS MATERIAL,
                     S.MAKTX AS DESCRIPCION,
                     L.CHARG AS LOTE,
                     L.LGPLA AS UBICACION,
                     L.VERME AS STOCK_ACTUAL,
                     COALESCE(M.LPMIN, 0) AS STOCK_MINIMO,
                     (
                     SELECT
                         SUM(L2.VERME)
                     FROM
                         LQUA L2
                     WHERE
                         L2.MANDT = 400
                         AND L2.MATNR = L.MATNR
                         AND L2.LGTYP = 'VOL'
                         AND L2.LGNUM = '".$_POST["almacen"]."'
                         ) AS STOCK_VOL
                 FROM
                     MAKT S
                 --stock ubicaciones lqua    
                 INNER JOIN LQUA L ON
                     L.MATNR = S.MATNR
                     INNER JOIN MLGT M ON
                     M.MATNR = L.MATNR
                     AND M.LGNUM = '".$_POST["almacen"]."'
                 WHERE
                     L.MANDT = 400
                     AND NOT (L.LGPLA LIKE '00%'
                         OR L.LGPLA LIKE '%ENTRADA%'
                         OR L.LGPLA LIKE '%SALIDA%'
                         OR L.LGPLA LIKE '%CALIDAD%'
                         OR L.LGPLA LIKE '%TRANSFERIR%'
                         OR L.LGPLA LIKE '%DEVOLUCION%'
                         OR L.LGPLA LIKE '%CARGA IN%'
                         OR L.LGPLA LIKE '%CHATARRA%'
                         OR L.LGPLA LIKE '%PERD&ENCON%'
                         OR L.LGPLA LIKE '%TRASLADO%')
                     AND (M.LPMIN >L.VERME
                         OR L.VERME<1)
                     AND L.LGNUM = '".$_POST["almacen"]."'		
                     AND L.LGTYP = 'PCK'
                 ) AS Subconsulta
             WHERE
             STOCK_VOL > 0
             ORDER BY MATERIAL";
		$result=generarArrayHana($sql); 
		echo json_encode($result);
	break; 
	}
?>