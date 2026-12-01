<?php
session_start();
require_once( 'funciones.php' );
conectar();
switch ( $_POST[ "op" ] ) {

  case "l_roles":
    if ( $_POST[ "rol" ] == 14 || $_POST[ "rol" ] == 12 ) {
      $Roles = $_POST[ "rol" ];
    } else {
      $Roles = '12,14';
    }
    $sp = mssql_init( 'P_ROLES_S' );
    mssql_bind( $sp, '@ROL', $Roles, SQLVARCHAR, false, false );
    $res_sp = mssql_execute( $sp );
    $datos = array();
    while ( $row = mssql_fetch_array( $res_sp ) ) {
      //verifico si es vendedor o televendedor
      if ( $_POST[ "rol" ] == 12 || $_POST[ "rol" ] == 14 ) {
        //solo agrego el rol que tenga el usuario vendedor o televendedor
        if ( $row[ 'ID' ] == $_POST[ "rol" ] ) {
          $datos[] = array( 'id' => $row[ 'ID' ],
            'rol' => trim( $row[ 'TITULO' ] ),
          );
        }
      } else {
        //agrego los dos roles 	
        $datos[] = array( 'id' => $row[ 'ID' ],
          'rol' => trim( $row[ 'TITULO' ] ),
        );
      }
    }
    echo json_encode( $datos );
    mssql_close();
    break;
    //cargo los funcionarios asociados a un rol
  case "l_funcionarios":
    $Roles = trim( $_POST[ "id" ] );
    $Org = trim( $_POST[ "Org" ] );
    $usuario_id = $_POST[ "usuario_id" ];
    $rol_a = $_POST[ "rol_a" ];
    $sp = mssql_init( 'P_FUNCIONARIOS_ROLES_S' );
    mssql_bind( $sp, '@ROL', $Roles, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ORG', $Org, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ROL_A', $rol_a, SQLINT4, false, false );
    mssql_bind( $sp, '@ID_USU', $usuario_id, SQLINT4, false, false );
    $res_sp = mssql_execute( $sp );
    $datos = array();
    while ( $row = mssql_fetch_array( $res_sp ) ) {
      $datos[] = array( 'id' => $row[ 'ID' ],
        'codigo_sap' => trim( $row[ 'CODIGO_SAP' ] ),
        'usuario' => utf8_encode( trim( $row[ 'USUARIO' ] ) ),
      );

    }
    echo json_encode( $datos );
    mssql_close();
    break;
    //me devuleve la ofcina de un usuario
  case "l_oficina":
    $id = trim( $_POST[ "id" ] );
    $sp = mssql_init( 'P_USUARIOS_S' );
    mssql_bind( $sp, '@ID', $id, SQLINT4, false, false );
    $res_sp = mssql_execute( $sp );
    $datos = array();
    while ( $row = mssql_fetch_array( $res_sp ) ) {
      $datos[] = array(
        'oficina' => trim( $row[ 'OFICINA_VENTAS' ] ),
      );

    }
    echo json_encode( $datos );
    mssql_close();
    break;
  case "historial":
    $codSap = $_POST[ "codSap" ];
    $Org = $_POST[ "Org" ];
    $mes = $_POST[ "mes" ];
    $anio = $_POST[ "anio" ];
    if ( $mes < 10 ) {
      $mes = "0" . $mes;
    }
    $fecha = $_POST[ "anio" ] . $mes . "01";
    $n = cal_days_in_month( CAL_GREGORIAN, $_POST[ "mes" ], $_POST[ "anio" ] ); // 31
    if ( $_POST[ "tp_fn" ] == 12 ) {
      $name_procedure = 'P_HISTORIAL_VISITAS_T';
    } else {
      $name_procedure = 'P_HISTORIAL_VISITAS_V';
    }
    $sp = mssql_init( $name_procedure );
    mssql_bind( $sp, '@ano', $anio, SQLINT4, false, false );
    mssql_bind( $sp, '@mes', $mes, SQLINT4, false, false );
    mssql_bind( $sp, '@fecha', $fecha, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@cod_sap', $codSap, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@org', $Org, SQLVARCHAR, false, false );
    $res_sp = GenerarArray( mssql_execute( $sp ), "SP" );
    //print_r($res_sp);
    $a = array();

    if ( $mes < 10 ) {
      $mes = "0" . $mes;
    }
    if ( count( $res_sp ) > 0 ) {
      $cod = "";
      foreach ( $res_sp as $r ) {
        $cont = 1;
        $tmp = array();

		$tmp[] .= $r[ 'nit' ]; //0
		$tmp[] .= $r[ 'nombres' ]; //1
		$tmp[] .= $r[ 'razon_comercial' ]; //2
		$tmp[] .= $r[ 'ciudad' ]; //3
		$tmp[] .= $r[ 'valor_presupuesto' ]; //4
		$tmp[] .= $r[ 'venta' ]; //5
		$tmp[] .= $r[ 'codigo_sap_cli' ]; //6
		$tmp[] .= $r[ 'condicion_pago' ]; //7
		$tmp[] .= $r[ 'lista' ]; //8

        for ( $i = 0; $i < $n; $i++ ) {
          //
          if ( $cont < 10 ) {
            $dia = "0" . $cont;

          } else {
            $dia = $cont;
          }
          $cont = $cont + 1;
          $pr = $anio . "-" . $mes . '-' . $dia;
          if ( trim( $r[ $pr ] ) == "" ) {
            $tmp[] .= trim( 'na' );
          } else {
            $tmp[] .= utf8_encode( $r[ $pr ] );
          }

        } //for($i=0;$i<count($res_sp);$i++){

        $a[] .= implode( "%&", $tmp );
      } //foreach($res_sp as $r){
      echo implode( ";", $a );
    } else {
      echo 0;
    }
    //echo json_encode($res_sp);
    mssql_close();

    break;
  case "AllDay":
    echo $número = cal_days_in_month( CAL_GREGORIAN, $_POST[ "mes" ], $_POST[ "anio" ] ); // 31
    break;
}
?>