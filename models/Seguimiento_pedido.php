<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){ 
	 case 'Seguimiento_pedidos':{
		$fhini = $_POST['fhini'];
		$fhfin = $_POST['fhfin'];
 
// Eliminar los guiones de las fechas
$fhini = str_replace('-', '', $fhini);
$fhfin = str_replace('-', '', $fhfin.' 23:59:00');
if($_POST['zonas']=='TODAS'){
	$filtro_zona='';
} else {
	$filtro_zona=" AND tto.ZONA_VENTAS='".$_POST['zonas']."'";
}
$soloPendientes = isset($_POST['soloPendientes']) ? $_POST['soloPendientes'] : 0;
$soloPFact = isset($_POST['soloPFact']) ? $_POST['soloPFact'] : 0;
$soloPOt = isset($_POST['soloPOt']) ? $_POST['soloPOt'] : 0;
$soloPEntrega = isset($_POST['soloPEntrega']) ? $_POST['soloPEntrega'] : 0;
$soloPEmpaque = isset($_POST['soloPEmpaque']) ? $_POST['soloPEmpaque'] : 0;
// Inicializar la variable $filtro_pediente
$filtro_pediente = "";

// Verificar si soloPendientes está activo
if ($soloPendientes == 1) {
    $filtro_pediente .= " AND (tso.FECHA_HORA IS NULL OR tpf.NUMERO_FACTURA IS NULL)";
}

// Verificar si soloPFact está activo
if ($soloPFact == 1) {
    $filtro_pediente .= " AND tsod.NUMERO_OT IS NOT NULL AND tpf.NUMERO_FACTURA IS NULL";
}

// Verificar si soloPOt está activo
if ($soloPOt == 1) {
    $filtro_pediente .= " AND te.NUMERO IS NOT NULL AND tsod.NUMERO_OT IS NULL";
}

// Verificar si soloPEntrega está activo
if ($soloPEntrega == 1) {
    $filtro_pediente .= " AND te.NUMERO IS NULL";
}
// Verificar si soloPEmpaque está activo
if ($soloPEmpaque == 1) {
    $filtro_pediente .= " AND te.NUMERO IS NOT NULL AND tsod.NUMERO_OT IS NOT NULL AND te2.FECHA_INICIO IS NULL  AND tpf.NUMERO_FACTURA  IS NOT NULL";
}

// Si no se activó ningún checkbox, establecer filtro_pediente en vacío
if (empty($filtro_pediente)) {
    $filtro_pediente = "";
}

$sql = "SELECT
            tp.CODIGO_SAP,
            tt.NOMBRES,
            tt.RAZON_COMERCIAL,
            tto.ZONA_VENTAS,
            tzv.ZONA_DESCRIPCION,
            tp.NUMERO AS PEDIDO,
            tp.VALOR AS VALOR_PEDIDO,
            tp.ORGANIZACION_VENTAS,
            tp.OFICINA_VENTAS,
            CONVERT(varchar, tp.FECHA_PEDIDO, 120) AS FECHA_PEDIDO, 
            te.NUMERO AS ENTREGA,
            te.ANULADO AS ENTREGA_ANULADA,
            CONVERT(varchar, MAX(te.FECHA_HORA), 120) AS FECHA_HORA_ENTREGA, 
            tsod.NUMERO_OT,
            tsod.ANULADO AS OT_ANULADA,
            CONVERT(varchar, tso.FECHA_HORA, 120) AS CREACION_OT, 
			CASE
			WHEN MIN(tsod.INICIO) IS NULL THEN MIN(tso.INICIO_PICKING)
			else CONVERT(varchar, MIN(tsod.INICIO), 120)
			END AS INICIO_PICKING,
            CASE
			WHEN MAX(tsod.FIN) IS NULL THEN MIN(tso.FIN_PICKING)
			else CONVERT(varchar, MAX(tsod.FIN), 120)
			END AS FIN_PICKING, 
            tpf.TIPO_FACTURA,
            tpf.NUMERO_FACTURA,
            CONVERT(varchar, tpf.FECHA_HORA, 120) AS HORA_FACT, 
            CONVERT(varchar, te2.FECHA_INICIO, 120) AS INICIO_EMPAQ, 
            CONVERT(varchar, te2.FECHA_FIN, 120) AS FIN_EMPAQ 
        FROM
            t_pedidos tp
        INNER JOIN T_TERCEROS tt ON
            tt.CODIGO_SAP = tp.CODIGO_SAP
        INNER JOIN T_TERCEROS_ORGANIZACION tto on
            tto.CODIGO_SAP = tt.CODIGO_SAP ". $filtro_zona. "
            and tto.ORGANIZACION_VENTAS = '".$_POST['org']."'
            and tto.ZONA_VENTAS not in ('110099', '112312')
        INNER JOIN T_ZONAS_VENTAS tzv ON
            tzv.ZONA_VENTAS = tto.ZONA_VENTAS
        LEFT JOIN T_ENTREGAS_DETALLE ted ON
            ted.NUMERO_PEDIDO = tp.NUMERO
        LEFT JOIN T_ENTREGAS te ON
            te.NUMERO = ted.NUMERO
        LEFT JOIN T_SEPARACION_OT_DETALLE tsod ON
            tsod.PEDIDO = tp.NUMERO
        LEFT JOIN T_SEPARACION_OT tso ON
            tso.NUMERO_OT = tsod.NUMERO_OT
        LEFT JOIN T_PEDIDOS_FACTURA tpf ON
            tpf.NUMERO_PEDIDO = tp.NUMERO
        LEFT JOIN T_EMPAQUE te2 ON
            te2.NUMERO_FACTURA = tpf.NUMERO_FACTURA
        WHERE
            tp.CLASE not in ('ZDEV')
            and TP.FECHA_PEDIDO BETWEEN '".$fhini."' AND '".$fhfin."'
            AND TP.ORGANIZACION_VENTAS = '".$_POST['org']."'
            AND TP.OFICINA_VENTAS = '".$_POST['oficina']."'
            AND TP.ANULADO IS NULL ".$filtro_pediente."
        GROUP BY
            tsod.NUMERO_OT,
            tp.CODIGO_SAP,
            tt.NOMBRES,
            tt.RAZON_COMERCIAL,
            tto.ZONA_VENTAS,
            tzv.ZONA_DESCRIPCION,
            tp.NUMERO,
            tp.ORGANIZACION_VENTAS,
            tp.OFICINA_VENTAS,
            tp.FECHA_PEDIDO,
            te.NUMERO,
            tp.VALOR,
            te.ANULADO,
            tsod.ANULADO,
            tso.FECHA_HORA,
            tpf.TIPO_FACTURA,
            tpf.NUMERO_FACTURA,
            tpf.FECHA_HORA,
            te2.FECHA_INICIO,
            te2.FECHA_FIN
        ORDER BY
            TP.FECHA_PEDIDO ASC";
		//echo $sql;			   		   
		echo json_encode(GenerarArray($sql,"")); 
		mssql_close();
	}break;	 
}
?>