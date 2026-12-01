<?php
session_start();
include('funciones.php');
conectar();

//mssql_query("USE MULTIROMA");

//$VENTAS =mssql_query("");

$sql =   "SELECT 
  V.ID_USUARIO,
  V.NOMBRES,
  V.PANEL,
  CANT_CLI = COUNT(DISTINCT V.CODIGO_SAP_CLI),
  CANT_PRO = COUNT(*),
  CANT_C   = SUM(CASE WHEN V.ESTADO_VISITA='C' THEN 1 ELSE 0 END),
  CANT_V   = SUM(CASE WHEN V.ESTADO_VISITA='V' THEN 1 ELSE 0 END),
  CANT_P   = SUM(CASE WHEN V.ESTADO_VISITA='P' THEN 1 ELSE 0 END),
  CANT_GEO = SUM(V.STATUS_GEO),
  --PRC_VIS  = ROUND( ISNULL(CAST(COUNT(DISTINCT V.CODIGO_SAP_CLI) AS FLOAT)/CAST(V.PANEL AS FLOAT) ,0),4)*100,
  --PRC_EFEC = ROUND(CAST(SUM(V.STATUS_GEO) AS FLOAT)/CAST(COUNT(*) AS FLOAT),4)*100	,
			  
  TOTAL_STATUS = CAST(SUM(V.STATUS_GEO) AS FLOAT),
  TOTAL_CANT   = CAST(COUNT(*) AS FLOAT),
			  
  CANT_IMP =(
            SELECT 
                COUNT(DISTINCT VS.CODIGO_SAP)
            FROM V_FACTURACION  VS 
            WHERE 
                VS.TIPO_FACTURA LIKE 'ZF%' AND   
                YEAR(VS.FECHA)         =V.ANIO AND
                MONTH(VS.FECHA)        =V.MES  AND
                VS.USUARIO=V.USUARIO
),
V.CLIENTES_PANEL_VISITADOS


FROM V_GESTION_PROGRAMACION_RUTAS V 
WHERE 
V.ID_DPTO  = 3 AND 
V.OFICINA_VENTAS = '2100' AND
V.MES   = 10   AND
V.ANIO ='2023'
GROUP BY
    V.ID_USUARIO,
    V.NOMBRES,
    V.PANEL,
    V.ANIO,
    V.MES,
    V.USUARIO,
    V.CLIENTES_PANEL_VISITADOS";

	

$query = mssql_query($sql);


//$respuesta	= mssql_fetch_array($query);

// Verificar si la consulta tuvo éxito
if (!$query) {
    die('Error en la consulta: ' . mssql_get_last_message());
}

// Crear la tabla HTML
echo '<table border="1">';
echo '<tr><th>ID Usuario</th><th>Nombres</th><th>Panel</th><th>Cantidad Clientes</th><th>Cantidad Productos</th><th>Cantidad C</th><th>Cantidad V</th><th>Cantidad P</th><th>Cantidad Geo</th><th>Total Status</th><th>Total Cantidad</th><th>Cantidad Imp</th><th>Clientes Panel Visitados</th></tr>';

// Recorrer los resultados de la consulta y agregar cada fila a la tabla HTML
while ($fila = mssql_fetch_assoc($query)) {
    echo '<tr>';
    foreach ($fila as $valor) {
        echo '<td>' . $valor . '</td>';
    }
    echo '</tr>';
}

// Cerramos la tabla HTML
echo '</table>';


	

?>

