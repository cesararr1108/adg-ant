<?php 
include('funciones.php');
session_start();
conectar(); 		
$fechai=$_POST["fhIni"];
$fechai=str_replace("-", "", $fechai);
$fechaf=$_POST["fhFin"];
$fechaf=str_replace("-", "", $fechaf);
switch($_POST["op"]){
	case 'Indicador_separacion_multipicking':{
		$almacen = $_POST["almacen"];
		$fh_ini  = $fechai;
		$fh_fin  = $fechaf;
		$sp = mssql_init('P_INDICADOR_MULTIPICKING_SEPARACION');
		      mssql_bind($sp, '@ALMACEN',$almacen, SQLVARCHAR,false, false);
			  mssql_bind($sp, '@FH_INI' ,$fh_ini,  SQLVARCHAR,false, false);
              mssql_bind($sp, '@FH_FIN' ,$fh_fin,  SQLVARCHAR,false, false);

        $res_sp=mssql_execute($sp);

		echo json_encode( GenerarArray($res_sp, 'SP') );

	}break;
	case 'Indicador_separacion':{
		$almacen = $_POST["almacen"];
		  $sql  = "-- Crear la tabla temporal
CREATE TABLE #TempTable (
    NOMBRES VARCHAR(255),
    ITEMS INT,
    PRODUCTOS INT,
    SUMA_TOTAL_ITEMS INT,
    SUMA_TOTAL_PRODUCTOS INT,
    SEGUNDOS INT,
    MINUTOS INT
);

-- Insertar los resultados en la tabla temporal
INSERT INTO #TempTable (
    NOMBRES,
    ITEMS,
    PRODUCTOS,
    SUMA_TOTAL_ITEMS,
    SUMA_TOTAL_PRODUCTOS,
    SEGUNDOS,
    MINUTOS
)
SELECT 
    TU.LOGIN AS NOMBRES,
    COUNT(tsod.CODIGO_MATERIAL) AS ITEMS,
    SUM(tsod.CANTIDAD_SEPARADA) AS PRODUCTOS,
    SUM(COUNT(tsod.CODIGO_MATERIAL)) OVER() AS SUMA_TOTAL_ITEMS,
    SUM(SUM(tsod.CANTIDAD_SEPARADA)) OVER() AS SUMA_TOTAL_PRODUCTOS,
    SUM(DATEDIFF(SECOND, tsod.INICIO, tsod.FIN)) AS SEGUNDOS,
    SUM(DATEDIFF(MINUTE, tsod.INICIO, tsod.FIN)) AS MINUTOS
FROM
    T_SEPARACION_OT_DETALLE tsod
INNER JOIN T_SEPARACION_OT tso ON
    tso.NUMERO_OT = tsod.NUMERO_OT
INNER JOIN T_USUARIOS tu ON
    tu.ID = tsod.ID_USR
WHERE
    tso.FECHA_CREACION BETWEEN '".$fechai."' and '".$fechaf."'
    AND tso.ALMACEN = '".$almacen ."'
    AND tso.MULTIPICKING = 'Y'
GROUP BY
    TU.LOGIN;

-- Realizar una segunda consulta sobre la tabla temporal para calcular ITEMS60
SELECT 
    NOMBRES,
    ITEMS,
    PRODUCTOS,
    SUMA_TOTAL_ITEMS,
    SUMA_TOTAL_PRODUCTOS,
    SEGUNDOS,
    MINUTOS,
    ((CAST(ITEMS AS DECIMAL(10,2)) / SUMA_TOTAL_ITEMS) * 0.6)  AS ITEMS60,
    ((CAST(ITEMS AS DECIMAL(10,2)) / SUMA_TOTAL_ITEMS) * 0.4)  AS ITEMS40,
    ((((CAST(ITEMS AS DECIMAL(10,2)) / SUMA_TOTAL_ITEMS) * 0.6) +((CAST(ITEMS AS DECIMAL(10,2)) / SUMA_TOTAL_ITEMS) * 0.4))*100) AS PRODUCTIVIDAD 
FROM
    #TempTable;

-- Eliminar la tabla temporal después de usarla
DROP TABLE #TempTable; ";  
	$sql="SELECT
		EJECUTO='".$_SESSION["ses_Login"] ."',			
		NOMBRES,
			SUM(TOTAL_ITEMS) AS ITEMS,
			SUM(TOTAL_PRODUCTOS) AS PRODUCTOS,
			MAX(SUMA_TOTAL_ITEMS) SUMA_TOTAL_ITEMS,
			MAX(SUMA_TOTAL_PRODUCTOS) SUMA_TOTAL_PRODUCTOS,
			SUM(TOTAL_SEGUNDOS) AS SEGUNDOS,
			SUM(TOTAL_SEGUNDOS)/60 AS MIN_SEPARA,
			((SUM(TOTAL_ITEMS) / CAST(MAX(SUMA_TOTAL_ITEMS) AS DECIMAL(10, 2))) * 0.6)*100 AS ITEMS60,
			((SUM(TOTAL_PRODUCTOS) / CAST(MAX(SUMA_TOTAL_PRODUCTOS) AS DECIMAL(10, 2))) * 0.4)*100 AS PRODUCTOS40,
			((SUM(TOTAL_ITEMS)  / CAST(MAX(SUMA_TOTAL_ITEMS)  AS DECIMAL(10, 2))) * 0.6)*100 +
            ((SUM(TOTAL_PRODUCTOS) / CAST(MAX(SUMA_TOTAL_PRODUCTOS) AS DECIMAL(10, 2))) * 0.4)*100 AS PRODUCTIVIDAD

		FROM (
		SELECT
		EJECUTO='".$_SESSION["ses_Login"] ."',
			TU.LOGIN AS NOMBRES,
			COUNT(TSOD.CODIGO_MATERIAL) AS TOTAL_ITEMS,
			SUM(TSOD.CANTIDAD_SEPARADA) AS TOTAL_PRODUCTOS,
			SUM(COUNT(TSOD.CODIGO_MATERIAL)) OVER() AS SUMA_TOTAL_ITEMS,
			SUM(SUM(TSOD.CANTIDAD_SEPARADA)) OVER() AS SUMA_TOTAL_PRODUCTOS,
			MAX(DATEDIFF(SECOND, TSOD.INICIO, TSOD.FIN)) AS TOTAL_SEGUNDOS
		FROM
			T_SEPARACION_OT_DETALLE TSOD
		INNER JOIN T_SEPARACION_OT TSO ON
			TSO.NUMERO_OT = TSOD.NUMERO_OT
		INNER JOIN T_USUARIOS TU ON
			TU.ID = TSOD.ID_USR
		WHERE
		tso.FECHA_CREACION between '".$fechai."' and '".$fechaf."' AND tso.ALMACEN ='".$almacen ."' AND TSO.MULTIPICKING='Y'
		GROUP BY
			TU.LOGIN, TSOD.NUMERO_OT
		) AS Resultados
		GROUP BY
			NOMBRES;";
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;
	case 'Indicador_separacion_monteria':{
		$almacen = $_POST["almacen"];
		$sql  = " SELECT 
					EJECUTO='".$_SESSION["ses_Login"] ."',
					tu.[LOGIN] AS USUARIO,
					SUM(tsod.CANTIDAD_SEPARADA) AS PRODUCTOS,
					COUNT(tsod.codigo_material) AS ITEMS,
					-- Cálculo de participación del 40% para ITEMS
					(COUNT(tsod.codigo_material) * 1.0 / SUM(COUNT(tsod.codigo_material)) OVER()) * 40 AS PARTICIPACION_ITEMS_40,
					-- Cálculo de participación del 60% para PRODUCTOS
					(SUM(tsod.CANTIDAD_SEPARADA) * 1.0 / SUM(SUM(tsod.CANTIDAD_SEPARADA)) OVER()) * 60 AS PARTICIPACION_PRODUCTOS_60,
					-- Suma de ambas participaciones
					( (COUNT(tsod.codigo_material) * 1.0 / SUM(COUNT(tsod.codigo_material)) OVER()) * 40
					+
					(SUM(tsod.CANTIDAD_SEPARADA) * 1.0 / SUM(SUM(tsod.CANTIDAD_SEPARADA)) OVER()) * 60
					) AS PARTICIPACION_TOTAL
				FROM 
					T_SEPARACION_OT_DETALLE tsod
				INNER JOIN 
					T_USUARIOS tu 
				ON 
					tu.ID = tsod.ID_USR
				WHERE 
					CAST(tsod.fin AS DATE) between '".$fechai."' and '".$fechaf."' AND tsod.ALMACEN ='".$almacen ."'  
				GROUP BY 
					tu.[LOGIN]
ORDER BY 
    PARTICIPACION_TOTAL DESC; ";  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;
	case 'Indicador_consolidacion':{
		$almacen = $_POST["almacen"];
		$sql  = "SELECT		
		EJECUTO='".$_SESSION["ses_Login"] ."',
					CONCAT(tu.NOMBRES,' ',tu.APELLIDOS) as NOMBRES,
					COUNT(tsc.CANASTA) as NUMERO_CANASTAS,
					COUNT(DISTINCT tso.NUMERO_OT) AS TOTAL_OTS,
					SUM(CASE  
					WHEN DATEDIFF(SECOND, TSO.INICIO_CONSOLIDA , TSO.FIN_CONSOLIDA)= 0 THEN '0'	
					ELSE DATEDIFF(SECOND, TSO.INICIO_CONSOLIDA, TSO.FIN_CONSOLIDA)
					END) AS SEG_CONSO  ,
					SUM(CASE 
					WHEN DATEDIFF(MINUTE, TSO.INICIO_CONSOLIDA , TSO.FIN_CONSOLIDA)= 0 THEN '0'	
					ELSE DATEDIFF(MINUTE, TSO.INICIO_CONSOLIDA, TSO.FIN_CONSOLIDA)
					END) AS MIN_CONSO  
				FROM 
					T_SEPARACION_OT tso 
				INNER JOIN T_USUARIOS tu ON tu.ID = tso.ID_USR_CONSOLIDA 
				INNER JOIN T_SEPARACION_CANASTAS tsc ON tsc.OT = tso.NUMERO_OT 
				where
					tso.FECHA_CREACION between '".$fechai."' and '".$fechaf."' AND tso.ALMACEN ='".$almacen ."' AND TSO.MULTIPICKING='Y'
				GROUP BY 
				tso.ID_USR_CONSOLIDA , tu.NOMBRES, tu.APELLIDOS ";  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;

}


?>