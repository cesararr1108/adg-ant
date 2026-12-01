<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('funciones.php');
session_start();
conectar();
$fecha1 = '06-14-2024';
$ofic = '2100';
$alm='M01';
$sql ="
        SELECT 
            V.BODEGA,
            V.NUMERO_OT,
            V.ALMACEN,
            V.FECHA_HORA_OT,
            V.FECHA_OT,
            V.HORA_OT,
            V.INICIO_PICKING,
            V.FIN_PICKING,
            V.HORA_INICIO_PICKING,
            V.HORA_FIN_PICKING,
            V.USR_PICKING,
            V.CIUDAD,
            V.DPTO,
            V.NUMERO_FACTURA,
            V.USUARIO_FACTURA,
            V.FECHA_FACTURA,
            V.FECHA_FACTURA_FIN,
            V.HORA_FECHA_FACTURA,
            V.HORA_FECHA_FACTURA_FIN,
            V.MINUTOS_FACTURA,
            V.MINUTOS,
            V.N_CAJAS,
            V.N_PAQUETES,
            V.USUARIO_EMPAQUE,
            V.FECHA_EMPAQUE,
            V.FECHA_EMPAQUE_FIN,
            V.HORA_EMPAQUE,
            V.HORA_EMPAQUE_FIN,
            V.MINUTOS_EMPAQUE,
            V.NOTA_EMPAQUE,
            V.CLIENTE,
            V.RAZON_COMERCIAL,
            V.ESTADO_DESPACHO,
            V.INICIO_DESPACHO,
            V.FIN_DESPACHO,
            V.HORA_INICIO_DESPACHO,
            V.HORA_FIN_DESPACHO,
            V.MINUTOS_DESPACHO,
            V.NOTA_DESPACHO,
            V.TRANSPORTADOR,
            V.TIPO_ZONA,
            V.CODIGO_SAP,
            V.DIR_ALTERNA,
            V.CONDICION_PAGO,
            V.DESCRIPCION_CONDICION_PAGO,
            V.ITEMS,
            V.PRODUCTOS,
 
 
       CLASES = STUFF((
                SELECT '-' + CLASE
                FROM V_GESTION_LOGISTICA AS inner_v
                WHERE inner_v.BODEGA = V.BODEGA AND inner_v.NUMERO_OT = V.NUMERO_OT
                FOR XML PATH('')
				), 1, 0, '') 
        FROM V_GESTION_LOGISTICA V WITH (NOLOCK)
        WHERE 
            V.BODEGA = '2100' AND
            V.ALMACEN = 'M01' AND
            V.FECHA_HORA_OT BETWEEN '20240614'  AND '20240614' 

    GROUP BY 
    ITEMS,
    PRODUCTOS,
        BODEGA,
        NUMERO_OT,
        ALMACEN,
        FECHA_HORA_OT,
        FECHA_OT,
        HORA_OT,
        INICIO_PICKING,
        FIN_PICKING,
        HORA_INICIO_PICKING,
        HORA_FIN_PICKING,
        USR_PICKING,
        CIUDAD,
        DPTO,
        NUMERO_FACTURA,
        USUARIO_FACTURA,
        FECHA_FACTURA,
        FECHA_FACTURA_FIN,
        HORA_FECHA_FACTURA,
        HORA_FECHA_FACTURA_FIN,
        MINUTOS_FACTURA,
        MINUTOS,
        N_CAJAS,
        N_PAQUETES,
        USUARIO_EMPAQUE,
        FECHA_EMPAQUE,
        FECHA_EMPAQUE_FIN,
        HORA_EMPAQUE,
        HORA_EMPAQUE_FIN,
        MINUTOS_EMPAQUE,
        NOTA_EMPAQUE,
        CLIENTE,
        RAZON_COMERCIAL,
        ESTADO_DESPACHO,
        INICIO_DESPACHO,
        FIN_DESPACHO,
        HORA_INICIO_DESPACHO,
        HORA_FIN_DESPACHO,
        MINUTOS_DESPACHO,
        NOTA_DESPACHO,
        TRANSPORTADOR,
        TIPO_ZONA,
        CODIGO_SAP,
        DIR_ALTERNA,
        CONDICION_PAGO,
        DESCRIPCION_CONDICION_PAGO
    ORDER BY
        FECHA_OT,
        HORA_OT;";
echo json_encode(GenerarArray($sql,''));
      ?>