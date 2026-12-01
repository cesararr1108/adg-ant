<?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 'ventas_hora':
    $sql = "SELECT 
				 CASE WHEN V.CLASE <> 'ZDEV' THEN 'V' ELSE 'D' END AS TIPO,
				 COUNT(*) AS CANT_PED,
				 SUM(V.NETO_SIN_IVA *  CASE WHEN V.CLASE <> 'ZDEV' THEN 1 ELSE -1 END) AS VALOR_NETO,
				 SUM(V.VALOR_DESCUENTO) AS VALOR_DESCUENTO,
				 FACTURADO = ISNULL((SELECT 
									  SUM(P.P_NETO) AS VALOR
									  FROM V_FACTURACION P 
									  WHERE 
										CAST(P.FECHA AS DATE) = CAST(GETDATE() AS DATE) AND 
										P.ORGANIZACION_VENTAS = '" . $_POST[ 'org' ] . "' AND 
										P.TIPO_FACTURA NOT LIKE 'ZN%' AND
										P.TIPO_FACTURA NOT LIKE 'ZS%' AND 
                                        p.ZONA_VENTAS LIKE '" . $_POST[ 'zona' ] . "%'),0)
				FROM V_VENTAS_DIARIAS V  
				WHERE
				 CAST(V.FECHA AS DATE) = CAST(GETDATE() AS DATE) AND
				 V.ORGANIZACION_VENTAS = '" . $_POST[ 'org' ] . "'  AND 
				 v.OFC_ORG = '" . $_POST[ 'oficina' ] . "' AND 
				 V.CLASE IN('ZDIS','ZPWC','ZPWL','ZPWT','ZPWA','ZPWP','ZPWV','ZDEV') AND V.ANULADO = 0
				GROUP BY
				 CASE WHEN V.CLASE <> 'ZDEV' THEN 'V' ELSE 'D' END,
				 CASE WHEN V.CLASE <> 'ZDEV' THEN 'VENTA' ELSE 'DEVOLUCION' END,
				 V.OFC_ORG
				ORDER BY
				 V.OFC_ORG";
    $q = GenerarArray( $sql, "C" );
    echo json_encode( array(
      'datos' => $q,
      'sql' => $sql ) );
    break;
}