<?php
error_reporting( 0 );
ini_set( 'memory_limit', '-1' );
include( 'funciones.php' );
session_start();
conectar();

switch ( $_POST[ 'op' ] ) {
  case "U_IMAGEN":
    $return = array( 'ok' => TRUE );
    $upload_folder = '../../ImagenesNotasProveedores';

    // Nombre base que envía el frontend
    $nombreBase = preg_replace( '/[^A-Za-z0-9_\-]/', '', $_POST[ 'nombre' ] );

    // Nombre único
    $nombreUnico = $nombreBase . '-' . date( 'YmdHis' ) . '-' . uniqid();

    $result = array();

    $nombre_archivo = $_FILES[ 'archivo' ][ 'name' ];
    $tipo_archivo = $_FILES[ 'archivo' ][ 'type' ];
    $tamano_archivo = $_FILES[ 'archivo' ][ 'size' ];
    $tmp_archivo = $_FILES[ 'archivo' ][ 'tmp_name' ];

    // Se fuerza extensión jpeg como tu código original
    $archivador = $upload_folder . '/' . $nombreUnico . '.jpeg';

    if ( !move_uploaded_file( $tmp_archivo, $archivador ) ) {
      $result = array(
        'status' => false,
        'mensaje' => 'Error al subir la imagen',
        'nombre' => ''
      );
    } else {
      $result = array(
        'status' => true,
        'mensaje' => 'Imagen cargada correctamente',
        'nombre' => $nombreUnico . '.jpeg'
      );
    }

    echo json_encode( $result );
    break;

  case 'G_SOLICITUD':
    $respuesta = array();
    $nota = "-";
    $id = 0;
    // Iniciar la transacción
    mssql_query( "BEGIN TRAN" );

    // Llamada al SP
    $sp = mssql_init( 'P_NOTA_PROVEEDOR_I' );

    mssql_bind( $sp, '@CODIGO_SAP', $_POST[ "Codigo" ], SQLCHAR, false, false, 10 );
    mssql_bind( $sp, '@VALOR', $_POST[ "vlrNegocio" ], SQLFLT8, false, false );
    mssql_bind( $sp, '@SOPORTE', $_POST[ "NombreImg" ], SQLVARCHAR, false, false, 250 );
    mssql_bind( $sp, '@NOTAS', $_POST[ "Nota" ], SQLVARCHAR, false, false, 250 );
    mssql_bind( $sp, '@CUENTA', $_POST[ "Cuenta" ], SQLCHAR, false, false, 17 );
    mssql_bind( $sp, '@CECO', $_POST[ "CentroCosto" ], SQLCHAR, false, false, 17 );
    mssql_bind( $sp, '@CEBE', $_POST[ "CentroBeneficio" ], SQLCHAR, false, false, 17 );
    mssql_bind( $sp, '@TEXTO1', $_POST[ "Texto1" ], SQLCHAR, false, false, 30 );
    mssql_bind( $sp, '@TEXTO2', $_POST[ "Texto2" ], SQLCHAR, false, false, 30 );
    mssql_bind( $sp, '@USUARIO_CREA', utf8_decode( $_SESSION[ "ses_Login" ] ), SQLVARCHAR, false, false, 30 );
    mssql_bind( $sp, '@ORGANIZACION', $_POST[ "Organizacion" ], SQLCHAR, false, false, 4 );

    // Recibir ID generado por el SP
    mssql_bind( $sp, '@ID_INSERTADO', $id, SQLINT4, true, false );

    mssql_execute( $sp );

    if ( $id > 0 ) {

      // Confirmar transacción
      mssql_query( "COMMIT TRAN" );

      $respuesta = array(
        'error' => false,
        'mensaje' => 'Se insertó correctamente el registro!',
        'id' => $id
      );

    } else {

      // Error → revertir
      mssql_query( "ROLLBACK TRAN" );

      $respuesta = array(
        'error' => true,
        'mensaje' => 'Error al insertar la nota!',
        'id' => 0
      );
    }

    echo json_encode( $respuesta );
    break;
  case "S_SOLICITUD":

    $hini = $_POST[ "fhini" ];
    $hfin = $_POST[ "fhfin" ];
    $estado = $_POST[ "estado" ]; // 0=Activas | 1=Anuladas | 2=Contabilizadas | ""=Todas
    $org = $_SESSION[ 'ses_NumOrg' ];

    $where = " WHERE CAST(N.FECHA_CREA AS DATE) 
             BETWEEN '$hini' AND '$hfin' ";

    // ---- Filtro por estado ----
    if ( $estado !== "" ) {

      switch ( $estado ) {

        case 0: // Activas (no anuladas y no contabilizadas)
          $where .= " 
          AND N.ANULADA = 0
          AND ISNULL(N.NUMERO_NOTA,'0') = '0'
        ";
          break;

        case 1: // Anuladas
          $where .= " AND ISNULL(N.ANULADA,0) = 1 ";
          break;

        case 2: // Contabilizadas
          $where .= " 
          AND ISNULL(N.NUMERO_NOTA,'0') <> '0'
        ";
          break;
      }
    }

    // ---- Organización ----
    if ( $org != "" ) {
      $where .= " AND N.ORGANIZACION = '$org' ";
    }

    // ---- Consulta final ----
    $sql = "
    SELECT 
      N.ID,
      N.CODIGO_SAP,
      ISNULL(T.RAZON_COMERCIAL,'-') AS RAZON,
      ISNULL(T.NOMBRES,'-') AS NOMBRES,
      N.VALOR,
      N.SOPORTE,
      N.NOTAS,
      N.CUENTA,
      N.CECO,
      N.CEBE,
      N.TEXTO1,
      N.TEXTO2,
      N.USUARIO_CREA,
      FORMAT(N.FECHA_CREA, 'yyyy-MM-dd h:mm tt') AS FECHA_CREA,
      N.USUARIO_APRUEBA,
      FORMAT(N.FECHA_APRUEBA, 'yyyy-MM-dd h:mm tt') AS FECHA_APRUEBA,
      N.ORGANIZACION,
      N.ANULADA,
      N.NUMERO_NOTA
    FROM T_NOTAS_PROVEEDORES N
    INNER JOIN T_TERCEROS T 
      ON T.CODIGO_SAP = N.CODIGO_SAP
    $where
    ORDER BY N.FECHA_CREA DESC
  ";

    $result = mssql_query( $sql );
    $datos = array();

    while ( $row = mssql_fetch_array( $result ) ) {

      $datos[] = array(
        'id' => $row[ 'ID' ],
        'codigo_sap' => trim( $row[ 'CODIGO_SAP' ] ),
        'valor' => $row[ 'VALOR' ],
        'soporte' => $row[ 'SOPORTE' ],
        'notas' => $row[ 'NOTAS' ],
        'razon' => $row[ 'RAZON' ],
        'nombres' => $row[ 'NOMBRES' ],
        'cuenta' => trim( $row[ 'CUENTA' ] ),
        'ceco' => trim( $row[ 'CECO' ] ),
        'cebe' => trim( $row[ 'CEBE' ] ),
        'texto1' => trim( $row[ 'TEXTO1' ] ),
        'texto2' => trim( $row[ 'TEXTO2' ] ),
        'usuario_crea' => trim( $row[ 'USUARIO_CREA' ] ),
        'fecha_crea' => $row[ 'FECHA_CREA' ],
        'usuario_aprueba' => trim( $row[ 'USUARIO_APRUEBA' ] ),
        'fecha_aprueba' => $row[ 'FECHA_APRUEBA' ],
        'organizacion' => trim( $row[ 'ORGANIZACION' ] ),
        'numero_nota' => trim( $row[ 'NUMERO_NOTA' ] ),
        'anulada' => intval( $row[ 'ANULADA' ] )
      );
    }

    echo json_encode( $datos );
    break;

  case "U_SOLICITUD":
    $id = $_POST[ "id" ];
    $result = array();
    $sql = "UPDATE T_NOTAS_PROVEEDORES SET 
                CUENTA = '" . $_POST[ "Cuenta" ] . "',
                CECO   = '" . $_POST[ "CentroCosto" ] . "',
                CEBE   = '" . $_POST[ "CentroBeneficio" ] . "',
                TEXTO1 = '" . $_POST[ "Texto1" ] . "',
                TEXTO2 = '" . $_POST[ "Texto2" ] . "'
            WHERE 
                ID = '" . $id . "'";
    $q = mssql_query( $sql );
    if ( $q ) {
      $respuesta = array(
        'error' => false,
        'mensaje' => 'Se actualizo correctamente el registro!',
        'id' => $id
      );
    } else {
      $respuesta = array(
        'error' => true,
        'mensaje' => 'Error al actualizar el registro!',
        'id' => 0
      );
    }
    echo json_encode( $respuesta );
    break;
  case "ANULAR_SOLICITUD":
    $id = $_POST[ "id" ];
    $result = array();
    $sql = "UPDATE T_NOTAS_PROVEEDORES SET ANULADA = 1  WHERE ID = '" . $id . "'";
    $q = mssql_query( $sql );
    if ( $q ) {
      $respuesta = array(
        'error' => false,
        'mensaje' => 'Se anuló correctamente el registro!',
        'id' => $id
      );
    } else {
      $respuesta = array(
        'error' => true,
        'mensaje' => 'Error al anular el registro!' . $sql,
        'id' => 0
      );
    }
    echo json_encode( $respuesta );
    break;
}