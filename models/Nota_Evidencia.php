<?php
error_reporting(0);
ini_set('memory_limit', '-1');
include('funciones.php');
conectar();

header('Content-Type: application/json');

// Obtener parámetros del formulario
$fhInicial = isset($_POST['fhInicial']) ? trim($_POST['fhInicial']) : date('Y'); // Año actual por defecto
$fhFinal = isset($_POST['fhFinal']) ? trim($_POST['fhFinal']) : date('Y'); // Año actual por defecto
$oficina = isset($_POST['oficina']) ? trim($_POST['oficina']) : '';
$grupos = isset($_POST['grupos']) && is_array($_POST['grupos']) ? $_POST['grupos'] : [];

// Validar y sanitizar parámetros
$fhInicial = preg_replace('/[^0-9]/', '', $fhInicial);
$fhFinal = preg_replace('/[^0-9]/', '', $fhFinal);
$oficina = preg_replace('/[^A-Za-z0-9]/', '', $oficina);

// Validar que las fechas sean válidas
if (!is_numeric($fhInicial) || !is_numeric($fhFinal) || strlen($fhInicial) != 4 || strlen($fhFinal) != 4) {
    echo json_encode(['error' => 'Rango de años inválido']);
    exit;
}

// Asegurar que fhInicial sea menor o igual a fhFinal
if ($fhInicial > $fhFinal) {
    $temp = $fhInicial;
    $fhInicial = $fhFinal;
    $fhFinal = $temp;
}

// Construir la condición para los grupos de artículos
$gruposCondition = count($grupos) > 0 ? "e.GRUPO_ARTICULO IN ('" . implode("','", array_map(function($g) {
    return preg_replace('/[^A-Za-z0-9]/', '', $g);
}, $grupos)) . "')" : "1=1";

function GruposArticulos($idNegocio) {
    $grupos = '';
    $sql = "SELECT DISTINCT a.grupo_articulo + ' - ' + a.descripcion1 AS grupo_articulo
            FROM t_negocios_especiales_det d 
            INNER JOIN t_materiales m ON m.codigo_material = d.codigo_material
            INNER JOIN t_grupos_articulos a ON a.grupo_articulo = m.grupo_articulos
            WHERE d.id_negocio = '" . preg_replace('/[^0-9]/', '', $idNegocio) . "'";
    $q = mssql_query($sql);
    while ($row = mssql_fetch_array($q)) {
        $grupos .= trim(utf8_encode($row['grupo_articulo'])) . ' - ';
    }
    return trim($grupos, ' - ');
}

function facturasNegocio($idNegocio) {
    $fact = '';
    $sql = "SELECT numero_factura FROM t_negocios_especiales_factura d WHERE d.id_negocio = " . preg_replace('/[^0-9]/', '', $idNegocio);
    $q = mssql_query($sql);
    while ($row = mssql_fetch_array($q)) {
        $fact .= trim(utf8_encode($row['numero_factura'])) . ' - ';
    }
    return trim($fact, ' - ');
}

// Construir la consulta SQL
$sql = "SELECT
            e.oficina_ventas,
            o.organizacion_ventas,
            e.tipo_negocio,
            CASE e.tipo_negocio
                WHEN 'G' THEN 'GERENCIA'
                WHEN 'P' THEN 'PROVEEDOR'
                WHEN 'M' THEN 'MERCADEO'
                WHEN 'C' THEN 'COMERCIAL'
                WHEN 'O' THEN 'COMPRAS'
            END AS tipo_negocio_desc,
            e.tipo_gestion,
            CASE e.tipo_gestion
                WHEN 'G' THEN 'GERENCIA'
                WHEN 'P' THEN 'PROVEEDOR'
                WHEN 'M' THEN 'MERCADEO'
                WHEN 'C' THEN 'COMERCIAL'
                WHEN 'O' THEN 'COMPRAS'
            END AS tipo_gestion_desc,
            e.fecha_hora, 
            CAST(e.fecha_hora AS DATE) AS fecha,
            e.id,
            e.codigo_sap,
            t.nombres,
            ISNULL(t.razon_comercial, '') AS razon_comercial,
            e.valor_negocio,
            e.descuento,
            e.valor_descuento,
            e.soporte,
            e.usuario,
            UPPER(u.nombres) + ' ' + UPPER(u.apellidos) AS nombre_usuario,
            e.notas,
            e.estado,
            e.grupo_articulo + ' - ' + a.descripcion1 AS grupo,
            ISNULL((SELECT COUNT(*) FROM t_negocios_especiales_factura f WHERE f.id_negocio = e.id), 0) AS numero_factura,
            ISNULL((SELECT SUM(f.valor) FROM t_negocios_especiales_factura f WHERE f.id_negocio = e.id), 0) AS valor_factura,
            e.tipo_estado,
            e.nota_fecha_doc,
            e.nota_fecha_cont,
            e.nota_cuenta_mayor,
            e.nota_centro_costo,
            e.nota_centro_beneficio,
            e.nota_texto1,
            e.nota_texto2,
            e.nota_valor,
            ISNULL(e.nota_numero, 0) AS nota_numero,
            o.condicion_pago,       
            c.descripcion AS condicion_desc,
            c.descuento AS dcto_financiero,
            e.nota_centro_beneficio_prov,
            e.nota_centro_costo_prov,
            e.nota_cuenta_mayor_prov,
            e.nota_texto1_prov,
            e.nota_texto2_prov,
            ISNULL(e.nota_numero_prov, 0) AS nota_numero_prov,
            e.nota_fecha_pago_prov,
            e.nota_codigo_sap_prov,
            o.organizacion_ventas,
            ISNULL(e.usuario_modifica, '-') AS usuario_modifica,
            e.fecha_modifica,
            ISNULL(e.usuario_aprueba, '-') AS usuario_aprueba,
            e.fecha_aprobacion
        FROM t_negocios_especiales e 
        INNER JOIN t_terceros t ON t.codigo_sap = e.codigo_sap
        INNER JOIN t_terceros_organizacion o ON o.codigo_sap = t.codigo_sap AND o.oficina_ventas = e.oficina_ventas AND o.canal_distribucion = '10'
        LEFT JOIN t_condiciones_pago c ON c.condicion = o.condicion_pago
        INNER JOIN t_usuarios u ON u.login = e.usuario
        LEFT JOIN t_grupos_articulos a ON a.grupo_articulo = e.grupo_articulo
        WHERE 

        ISNULL(e.anulada, 0) = 0 
            AND CAST(e.fecha_hora AS DATE) BETWEEN CAST('$fhInicial' + '0101' AS DATE) AND CAST('$fhFinal' + '1231' AS DATE)
            AND $gruposCondition
            AND e.ESTADO = 'C'
            AND e.TIPO_NEGOCIO = 'P'";

    // Filtrar por oficina solo si aplica
    if (isset($_POST['oficina'])) {
        if( $_POST['oficina'] != '1000' && $_POST['oficina'] != '2000'){
            $sql .= " AND e.oficina_ventas = '" . $_POST['oficina'] . "'";
        }else{
            $sql .= " AND o.organizacion_ventas = '" . $_POST['oficina'] . "'";
        }
      
    }
// Agregar condiciones adicionales
// if ($oficina !== '') {
//     $sql .= " AND e.oficina_ventas = '$oficina'";
// }





// Continuar con la ejecución normal
$q = mssql_query($sql);
$data = [];

while ($row = mssql_fetch_array($q, MSSQL_ASSOC)) {
    $ruta = $row['soporte'] != '' ? '../../ImagenesNotas/' . $row['soporte'] : '../../ImagenesNotas/no_imagen.png';
    $gruposArticulos = GruposArticulos($row['id']);
    $facturas = facturasNegocio($row['id']);

    $data[] = [
        'id' => $row['id'],
        'fecha_hora' => $row['fecha_hora'],
        'codigo_sap' => $row['codigo_sap'],
        'nombres' => utf8_encode($row['nombres']),
        'razon_comercial' => utf8_encode($row['razon_comercial']),
        'valor_negocio' => $row['valor_negocio'],
        'descuento' => $row['descuento'],
        'valor_descuento' => $row['valor_descuento'],
        'usuario' => utf8_encode($row['usuario']),
        'nombre_usuario' => utf8_encode($row['nombre_usuario']),
        'notas' => utf8_encode($row['notas']),
        'estado' => $row['estado'],
        'soporte' => $ruta,
        'grupo' => $row['grupo'],
        'oficina_ventas' => $row['oficina_ventas'],
        'tipo_neg_desc' => $row['tipo_negocio_desc'],
        'tipo_neg' => $row['tipo_negocio'],
        'tipo_gestion_desc' => $row['tipo_gestion_desc'],
        'tipo_gestion' => $row['tipo_gestion'],
        'fecha' => $row['fecha'],
        'factura' => $row['numero_factura'],
        'valor_factura' => $row['valor_factura'],
        'tipo_estado' => $row['tipo_estado'],
        'condicion_pago' => utf8_encode(trim($row['condicion_pago'])),
        'condicion_desc' => utf8_encode(trim($row['condicion_desc'])),
        'dcto_financiero' => utf8_encode(trim($row['dcto_financiero'])),
        'nota_fecha_doc' => $row['nota_fecha_doc'],
        'nota_fecha_cont' => $row['nota_fecha_cont'],
        'nota_cuenta_mayor' => trim($row['nota_cuenta_mayor']),
        'nota_centro_costo' => trim($row['nota_centro_costo']),
        'nota_centro_beneficio' => trim($row['nota_centro_beneficio']),
        'nota_texto1' => utf8_encode(trim($row['nota_texto1'])),
        'nota_texto2' => utf8_encode(trim($row['nota_texto2'])),
        'nota_numero' => trim($row['nota_numero']),
        'nota_valor' => trim($row['nota_valor']),
        'nota_centro_beneficio_prov' => trim($row['nota_centro_beneficio_prov']),
        'nota_centro_costo_prov' => trim($row['nota_centro_costo_prov']),
        'nota_cuenta_mayor_prov' => trim($row['nota_cuenta_mayor_prov']),
        'nota_texto1_prov' => utf8_encode(trim($row['nota_texto1_prov'])),
        'nota_texto2_prov' => utf8_encode(trim($row['nota_texto2_prov'])),
        'nota_numero_prov' => trim($row['nota_numero_prov']),
        'nota_fecha_pago_prov' => trim($row['nota_fecha_pago_prov']),
        'nota_codigo_sap_prov' => trim($row['nota_codigo_sap_prov']),
        'usuario_autoriza' => utf8_encode(trim($row['usuario_modifica'])),
        'usuario_aprueba' => utf8_encode(trim($row['usuario_aprueba'])),
        'fecha_autoriza' => trim($row['fecha_modifica']),
        'fecha_aprueba' => trim($row['fecha_aprobacion']),
        'GruposArticulos' => $gruposArticulos,
        'facturas' => $facturas
    ];
}

echo json_encode(['data' => $data, 'SQL' => $sql]);
exit;
?>