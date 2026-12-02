<?php
ini_set( 'memory_limit', '-1' );
include( 'funciones.php' );
session_start();

switch ( $_POST[ 'op' ] ) {
  case 'S_USER':
    {
      $sql = "SELECT 
				ERNAM,
				LGNUM,
				PRIMERO,
				SEGUNDO,
				TERCERO,
				CUARTO
			  FROM ZWMT_USUINV
			  WHERE 
				ERNAM ='".strtoupper($_POST[ 'user' ])."'";
      echo json_encode( generarArrayHana( $sql ) );
    }
    break;
}
?>