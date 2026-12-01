<?php
session_start();
require_once 'funciones.php';
conectar();
switch ( $_POST[ "op" ] ) {
  case 'G_INFORMACION':
    $grupos = '';
    if ( isset( $_POST[ 'grupos' ] ) ) {
      for ( $i = 0; $i < count( $_POST[ 'grupos' ] ); $i++ ) {
        $grupos .= trim( $_POST[ 'grupos' ][ $i ] ) . ";";

      }
    }

    $grupos = trim( $grupos, ';' );
    $emails = strtoupper( $_POST[ 'email' ] );
    $proveedor = strtoupper( $_POST[ 'proveedor' ] );
    $formato = $_POST[ 'formato' ];
    $inventario = $_POST[ 'inventario' ];

    $sql = "insert into t_informacion_proveedores (proveedor, formato, inventario, correos, grupos_articulo, organizacion_ventas)values('$proveedor', '$formato','$inventario','$emails','$grupos','" . $_SESSION[ "ses_NumOrg" ] . "')";
    if ( mssql_query( $sql ) ) {
      $respuesta = array(
        'error' => false,
        'mensaje' => 'Se inserto correctamente el registro!'
      );
    } else {
      $respuesta = array(
        'error' => true,
        'mensaje' => 'Error al intentar insertar el registro!'
      );
    }
    echo json_encode( $respuesta );
    break;
  case 'S_INFORMACION':
    $sql = " select id, proveedor, formato, inventario, correos, grupos_articulo from t_informacion_proveedores where organizacion_ventas = '" . $_SESSION[ "ses_NumOrg" ] . "'";
    $q = GenerarArray( $sql, '' );
    echo json_encode( $q );
    break;
  case 'D_INFORMACION':
    $sql = " delete from t_informacion_proveedores where id = " . $_POST[ 'id' ];
    if ( mssql_query( $sql ) ) {
      $respuesta = array(
        'error' => false,
        'mensaje' => 'Se elimino correctamente el registro!'
      );
    } else {
      $respuesta = array(
        'error' => true,
        'mensaje' => 'Error al intentar eliminar el registro!'
      );
    }
    echo json_encode( $respuesta );
    break;
}
?>