<?php
ini_set( 'memory_limit', '-1' );
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 'S_CONSULTAR_VENTAS':
    {
      $grupo = $_POST[ 'grupo' ];
      $fecha_ini = Formato_Fecha_M_D_A( $_POST[ 'fecha_ini' ] );
      $fecha_fin = Formato_Fecha_M_D_A( $_POST[ 'fecha_fin' ] );
	  $oficina = $_POST['oficina'];
      $sql = "SELECT 
				  V.OFICINA_VENTAS,
				  V.FECHA,
				  V.CODIGO_SAP,
				  T.NIT,
				  T.NOMBRES,
				  T.RAZON_COMERCIAL,
				  V.NUMERO_FACTURA,
				  V.CODIGO_MATERIAL,
				  V.DESCRIPCION,
				  V.CANTIDAD,
				  V.VALOR_UNITARIO,
				  V.P_NETO_IVA AS VALOR_TOTAL,
				  T.CIUDAD,
				  V.ZONA_VENTAS,
				  Z.ZONA_DESCRIPCION,
				  C.CONDICION,
				  C.DIAS,
				  C.DESCUENTO,
                  EAN = (SELECT TOP 1 E.EAN FROM T_MATERIALES_EAN E WHERE SUBSTRING(E.CODIGO_MATERIAL,2,11) = SUBSTRING(V.CODIGO_MATERIAL,2,11)),
                  O.GRUPO1 AS GRUPO_CLIENTE,
                  G.DESCRIPCION AS DESCRIPCION_GRUPO_CLIENTE
				FROM V_FACTURACION V
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = V.CODIGO_SAP
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND O.ORGANIZACION_VENTAS = V.ORGANIZACION_VENTAS AND O.CANAL_DISTRIBUCION = 10
				LEFT  JOIN T_CONDICIONES_PAGO C ON C.CONDICION = O.CONDICION_PAGO
				LEFT  JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS = V.ZONA_VENTAS
				LEFT  JOIN T_TERCEROS_GRUPOS1 G ON G.GRUPO = O.GRUPO1
				
				WHERE 
				  V.GRUPO_ARTICULOS IN ('" . $grupo . "') AND
				  CAST(V.FECHA AS DATE) BETWEEN CAST('" . $fecha_ini . "' AS DATE) AND  CAST('" . $fecha_fin . "' AS DATE) AND
				  V.ORGANIZACION_VENTAS = '" . $_SESSION[ "ses_NumOrg" ] . "'";
      if ( $oficina != '1000' && $oficina != '2000' ) {
        $sql .= " AND V.OFICINA_VENTAS = '".$oficina."'";
      }

      $sql .= " ORDER BY V.FECHA";
      //echo $sql;
      $Query = GenerarArray( $sql, "" );
      echo json_encode( $Query );
      mssql_close();
    }
    break;
}