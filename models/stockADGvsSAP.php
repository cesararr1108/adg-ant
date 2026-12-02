<?php
error_reporting( E_ALL );
include( 'funciones.php' );
session_start();
conectar();


switch ( $_POST[ 'op' ] ) {
  case 's_centros':
    $org = $_POST[ 'org' ];
    $sql = "select 
                 t.organizacion_ventas,
                 t.centro_suministrador,
                 t.descripcion,
                 t.almacen,
                 t.almacen_wm
                from t_oficinas_ventas t
                where 
                 t.organizacion_ventas = '$org'";
    $q = GenerarArray( $sql, "" );
    echo json_encode( $q );
    mssql_close();
    break;
  case 's_stock':
    $data = $_POST;
    $centro = $data[ 'centro' ];
    $almacen = $data[ 'almacen' ];
    $material = $data[ 'material' ];
    $grupos = '';
    if ( isset( $data[ 'grupos' ] ) ) {
      for ( $i = 0; $i < count( $_POST[ 'grupos' ] ); $i++ ) {
        $grupos .= "'" . trim( $_POST[ 'grupos' ][ $i ] ) . "',";

      }
    }
    $data = consultar( $centro, $almacen, $grupos, $material );
    echo json_encode( $data );
    break;
  case '':
    break;
}


function consultar( $centro, $almacen, $grupos, $material ) {

  // 1. Obtener todos los materiales de ADG (con LIMITE para no sobrecargar)
  $sqlADG = "SELECT  
                    v.codigo_material, 
                    v.oficina_ventas, 
                    v.centro_suministrador, 
                    v.almacen, 
                    v.stock,
                    m.grupo_articulos,
                    isnull(m.descripcion2,m.descripcion) as descripcion, 
				    m.grupo_articulos
                FROM v_materiales_stock v
                INNER JOIN t_materiales m on m.codigo_material = v.codigo_material 
                WHERE 
                   v.centro_suministrador = '$centro' AND v.almacen = '$almacen'";
  if ( $material != '' ) {
    $sqlADG .= " and v.codigo_material = '$material'";
  }
  if ( $grupos != '' ) {
    $sqlADG .= " and m.grupo_articulos in(" . trim( utf8_decode( $grupos ), ',' ) . ")";
  }

  $stmtADG = mssql_query( $sqlADG );

  $materialesADG = [];
  while ( $row = mssql_fetch_array( $stmtADG, MSSQL_ASSOC ) ) {
    $materialesADG[ $row[ 'codigo_material' ] ] = $row;
  }
  mssql_free_result( $stmtADG );

  if ( empty( $materialesADG ) ) return [];

  $materialesList = "'" . implode( "','", array_keys( $materialesADG ) ) . "'";

  $sqlSAP = "SELECT LTRIM(MATNR, '0') AS material, LABST 
                FROM nsdm_v_mard 
                WHERE LGORT = '$almacen' AND WERKS = '$centro'
                AND LTRIM(MATNR, '0') IN ($materialesList)";


  $resultadosSAP = generarArrayHana( $sqlSAP, 0 );


  // Indexar resultados SAP por material
  $stocksSAP = [];
  foreach ( $resultadosSAP as $item ) {
    $stocksSAP[ $item[ 'MATERIAL' ] ] = $item[ 'LABST' ];
  }

  // 3. Combinar resultados
  $datos = [];
  foreach ( $materialesADG as $codigo => $row ) {
    $stockSAP = ( $codigo !== null && isset( $stocksSAP[ $codigo ] ) ) ? $stocksSAP[ $codigo ] : 0;
    $diferencia = ( float )$row[ 'stock' ] - ( float )$stockSAP;

    if ( $diferencia != 0 ) { // Solo incluir diferencias
      $datos[] = [
        'codigo' => $codigo,
        'descripcion' => utf8_encode($row[ 'descripcion' ]),
        'grupo' => utf8_encode($row[ 'grupo_articulos' ]),
        'oficina' => $row[ 'oficina_ventas' ],
        'centro' => $row[ 'centro_suministrador' ],
        'almacen' => $row[ 'almacen' ],
        'stockADG' => ( float )$row[ 'stock' ],
        'stockSAP' => ( float )$stockSAP,
        'diferencia' => $diferencia
      ];
    }
  }

  return $datos;
}