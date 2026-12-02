<?php
header('Content-Type: text/html; charset=utf-8');
ini_set( 'display_errors', 0 );
error_reporting( E_ALL );

// Capturador de errores personalizado
set_error_handler( function ( $severity, $message, $file, $line ) {
  // Si el error es lo suficientemente severo, detenemos la ejecución
  if ( !( error_reporting() & $severity ) ) {
    return;
  }
  http_response_code( 500 ); // Código de error del servidor
  echo json_encode( [
    'ok' => false,
    'msg' => "Error interno del servidor.",
    'error_details' => [
      'message' => $message,
      'file' => $file,
      'line' => $line
    ]
  ] );
  exit;
} );

ob_clean();
header( 'Content-Type: application/json' );
include( 'funciones.php' );
session_start();
conectar();


function materialesTransito( $anio, $mes ) {
  $sociedad = $_SESSION[ 'ses_NumOrg' ];

  $sql = "SELECT 
            --A.AEDAT AS FECHA,
            --A.EBELN AS OC,
            --A.EBELP AS POSICION,
            A.WERKS AS CENTRO,
            LTRIM(A.MATNR, '0') AS MATERIAL,
           -- A.MENGE AS CANTIDAD_OC,
            --COALESCE(SUM(C.MENGE), 0) AS CANTIDAD_ING,
            --(A.MENGE - COALESCE(SUM(C.MENGE), 0)) AS CANTIDAD_PENDIENTE
           ROUND( CAST( (SUM(A.MENGE) - COALESCE(SUM(C.MENGE), 0)) AS DECIMAL(18,0)) ,0) AS TRANSITO
        FROM EKPO A
        INNER JOIN EKKO B ON A.EBELN = B.EBELN
        LEFT  JOIN EKBE C ON A.EBELN = C.EBELN  AND A.EBELP = C.EBELP AND C.BEWTP = 'E'
        WHERE 
            YEAR(A.AEDAT) = '$anio'  
            AND MONTH(A.AEDAT) = '$mes'  
            AND B.BUKRS = '$sociedad'
            AND A.LOEKZ <> 'X' --Indicador de borrado
            -- AND A.EBELN = '4000012804'  
            -- AND A.MATKL = 'BICO0331' 
        GROUP BY 
            --A.AEDAT,
            --A.EBELN,
            --A.EBELP,
            A.WERKS,
            LTRIM(A.MATNR, '0')
          --  A.MENGE
        HAVING  (SUM(A.MENGE) - COALESCE(SUM(C.MENGE), 0))  > 0
       ";
  return json_encode( generarArrayHana( $sql, '' ) );
}


switch ( $_POST[ 'op' ] ) {
  case "G_DETALLE_EVENTO":
    $id_evento = intval( $_POST[ 'id' ] );
    $sql = "SELECT * FROM V_EVENTOS_SEGUIMIENTO_DETALLE WHERE ID_EVENTO = $id_evento";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'msg' => "Error al obtener los datos" ) );
    break;

  case "G_DETALLE_CONSOLIDADOS":
    $codigo_cliente = intval( $_POST[ 'codigoCliente' ] );
    $sql = "SELECT * FROM V_EVENTOS_SEGUIMIENTO_DETALLE WHERE CODIGO_CLIENTE = $codigo_cliente";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'msg' => "Error al obtener los datos" ) );
    break;

  case "G_CONSOLIDADO_EVENTO":
    $id_evento = intval( $_POST[ 'id' ] );
    $sql = "SELECT * FROM V_EVENTOS_SEGUIMIENTO_CONSOLIDADO WHERE ID_EVENTO = $id_evento";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'data' => [] ) );
    break;

  case "G_ZONA_EVENTO":
    $id_evento = intval( $_POST[ 'id' ] );
    $sql = "SELECT * FROM V_EVENTOS_SEGUIMIENTO_ZONA WHERE ID_EVENTO = $id_evento";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'msg' => "Error al obtener los datos" ) );
    break;

  case "G_CONSOLIDADO_COMPRA_EVENTO":
    $id_evento = intval( $_POST[ 'id' ] );
    $sp = mssql_init( "P_EVENTOS_SEGUIMIENTO_COMPRAS" );
    mssql_bind( $sp, '@ID_EVENTO', $id_evento, SQLINT4, false, false );
    $r = mssql_execute( $sp );
    $anio = '';
    $mes = '';
    while ( $row = mssql_fetch_array( $r ) ) {
      $anio = $row[ 'ANIO' ];
      $mes = $row[ 'MES' ];
      $datos[] = array(
        'id_evento' => $row[ 'ID_EVENTO' ],
        'codigo' => $row[ 'CODIGO' ],
        'descripcion' => utf8_encode( $row[ 'DESCRIPCION' ] ),
        'grupo' => utf8_encode( $row[ 'GRUPO_ARTICULOS' ] ),
        'oficina' => $row[ 'OFICINA_VENTAS' ],
        'organizacion' => $row[ 'ORGANIZACION_VENTAS' ],
        'centro' => $row[ 'CENTRO' ],
        'almacen' => $row[ 'ALMACEN' ],
        'stock' => $row[ 'STOCK' ],
        'cantidad' => $row[ 'CANTIDAD' ],
        'pneto_evento' => $row[ 'P_NETO_EVENTO' ],
        'cantidad_facturada' => $row[ 'CANTIDAD_FACTURADA' ],
        'pneto_facturado' => $row[ 'VALOR_FACTURADO_EVENTO' ]
      );
    }
    $transito = materialesTransito( $anio, $mes );
    echo json_encode( [
      'datos' => $datos,
      'transito' => $transito
    ] );
    break;

  case "I_PRESUPUESTO_EVENTO":
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $oficica = $_POST[ 'oficina' ];
    $evento_anterior = $_POST[ 'eventoAnterior' ];
    $presupuesto = $_POST[ 'presupuesto' ];
    $sql = mssql_query( "INSERT INTO T_PRESUPUESTO_EVENTO (ID_EVENTO, OFICINA_VENTAS, EVENTO_ANTERIOR, PRESUPUESTO) VALUES ($id_evento, '$oficica', '$evento_anterior', '$presupuesto')" );
    if ( $sql )echo json_encode( array( 'ok' => true, 'msg' => "Se inserto el registro correctamente" ) );
    else echo json_encode( array( 'ok' => false, 'msg' => "Error al insertar registro" ) );
    break;

  case "G_PRESUPUESTO_EVENTO":
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $sql = "SELECT PE.ID, PE.ID_EVENTO, PE.OFICINA_VENTAS,
                OV.DESCRIPCION, PE.EVENTO_ANTERIOR, PE.PRESUPUESTO 
                FROM T_PRESUPUESTO_EVENTO PE
                INNER JOIN T_OFICINAS_VENTAS OV ON PE.OFICINA_VENTAS = OV.OFICINA_VENTAS 
                WHERE ID_EVENTO = $id_evento";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )
      echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else
      echo json_encode( array( 'ok' => false, 'data' => [] ) );
    break;

  case "G_PORTAFOLIO_EVENTO":
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $sql = "SELECT * FROM T_PORTAFOLIOS WHERE ID_EVENTO = $id_evento";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'data' => [] ) );
    break;

  case "G_PRESUPUESTO_EVENTO_ZONA":
    $oficina = intval( $_POST[ 'oficina' ] );
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $sql = "SELECT 
                    ZV.ZONA_VENTAS,
                    ZV.ZONA_DESCRIPCION,
                    ISNULL(ZP.PRESUPUESTO, 0) AS PRESUPUESTO,
                    ISNULL(ZP.PRESUPUESTO_ASISTENCIA, 0) AS PRESUPUESTO_ASISTENCIA
                FROM T_ZONAS_VENTAS ZV
                LEFT JOIN T_ZONA_PRESUPUESTO_EVENTO ZP 
                    ON ZV.ZONA_VENTAS = ZP.ZONA_VENTAS 
                    AND (ZP.ID_EVENTO = $id_evento OR ZP.ID_EVENTO IS NULL)
                WHERE ZV.ZONA_VENTAS LIKE '$oficina%'";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'data' => [] ) );
    break;

  case "G_PRESUPUESTO_ZONA_BANDERA":
    $oficina = intval( $_POST[ 'oficinaSubs' ] );
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $sql = "SELECT * FROM T_ZONA_PRESUPUESTO_EVENTO WHERE ZONA_VENTAS LIKE '$oficina%' AND ID_EVENTO = '$id_evento'";
    $resultado = GenerarArray( $sql, '' );
    if ( $resultado )echo json_encode( array( 'ok' => true, 'data' => $resultado ) );
    else echo json_encode( array( 'ok' => false, 'data' => [] ) );
    break;

  case "I_PRESUPUESTO_EVENTO_ZONA":
    $datos = json_decode( $_POST[ "datos" ], true );

    if ( !empty( $datos ) ) {
      $valores = [];

      foreach ( $datos as $fila ) {
        $id_evento = intval( $fila[ "idEvento" ] );
        $zona_ventas = $fila[ "zonaVentas" ];
        $zona_descrip = $fila[ "zonaDescripcion" ];
        $presupuesto = $fila[ "presupuesto" ];
        $presupuesto_asistencia = $fila[ "presupuestoAsistencia" ];

        $valores[] = "($id_evento, '$zona_ventas', '$zona_descrip', '$presupuesto', '$presupuesto_asistencia')";
      }

      if ( !empty( $valores ) ) {
        $sql = "INSERT INTO T_ZONA_PRESUPUESTO_EVENTO (ID_EVENTO, ZONA_VENTAS, ZONA_DESCRIPCION, PRESUPUESTO, PRESUPUESTO_ASISTENCIA) VALUES " . implode( ",", $valores );

        $result = mssql_query( $sql );
        if ( $result )echo json_encode( array( 'ok' => true, 'msg' => "Se insertaron los datos correctamente" ) );
        else echo json_encode( array( 'ok' => false, 'msg' => "Error al insertar los datos" ) );
      } else echo json_encode( "No hay datos" );
    }
    break;


  case "U_PRESUPUESTO_EVENTO_ZONA":
    $datos = json_decode( $_POST[ "datos" ], true );
    $result = "";

    if ( !empty( $datos ) ) {
      foreach ( $datos as $fila ) {
        $id_evento = intval( $fila[ "idEvento" ] );
        $zona_ventas = $fila[ "zonaVentas" ];
        $presupuesto = $fila[ "presupuesto" ];
        $presupuesto_asistencia = $fila[ "presupuestoAsistencia" ];

        $sql = "UPDATE T_ZONA_PRESUPUESTO_EVENTO SET PRESUPUESTO = '$presupuesto', PRESUPUESTO_ASISTENCIA = '$presupuesto_asistencia' WHERE ZONA_VENTAS = '$zona_ventas' AND ID_EVENTO = $id_evento";
        $result = mssql_query( $sql );
      }

      if ( $result )echo json_encode( array( 'ok' => true, 'msg' => "Se actualizaron los datos correctamente" ) );
      else echo json_encode( array( 'ok' => false, 'msg' => "Error al actualizar los datos" ) );
    }
    break;

  case "D_PRESUPUESTO_EVENTO":
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $zona_ventas = $_POST[ 'zonaVentas' ];
    $oficina = $_POST[ 'oficina' ];

    mssql_query( "BEGIN TRANSACTION" );

    try {
      $query_zonas = "DELETE FROM T_ZONA_PRESUPUESTO_EVENTO WHERE ZONA_VENTAS LIKE '$zona_ventas%' AND ID_EVENTO = $id_evento";
      $result_zona = mssql_query( $query_zonas );
      if ( !$result_zona ) {
        throw new Exception( "Error eliminando registros en T_ZONA_PRESUPUESTO_EVENTO: " . mssql_get_last_message() );
      }

      $queryOficina = "DELETE FROM T_PRESUPUESTO_EVENTO WHERE ID_EVENTO = $id_evento AND OFICINA_VENTAS = '$oficina'";
      $resultOficina = mssql_query( $queryOficina );
      if ( !$resultOficina ) {
        throw new Exception( "Error eliminando registros en T_PRESUPUESTO_EVENTO: " . mssql_get_last_message() );
      }

      mssql_query( "COMMIT" );

      echo json_encode( array( 'ok' => true, 'message' => 'Se eliminó correctamente el registro' ) );
    } catch ( Exception $e ) {
      mssql_query( "ROLLBACK" );
      echo json_encode( array( 'ok' => false, 'message' => 'Error: ' . $e->getMessage() ) );
    }
    break;

  case "G_FECHA_HORA":
    $id_evento = $_POST[ 'idEvento' ];
    $sql = "SELECT
                DATEADD(HOUR, 17, CAST(C.FECHA_FIN AS DATETIME)) AS FIN_EVENTO,
                GETDATE() AS FECHA_ACTUAL, 
                    CASE 
                        WHEN DATEADD(HOUR, 17, CAST(C.FECHA_FIN AS DATETIME)) > GETDATE() 
                        THEN 'TRUE' 
                        ELSE 'FALSE' 
                    END AS ACTIVO
                FROM T_EVENTOS_CONVOCATORIA C
                WHERE C.ID = $id_evento;";
    $resultado = GenerarArray( $sql, '' );
    echo json_encode( $resultado );
    break;

  case "I_DATOS_PORTAFOLIO":
    $datos = json_decode( $_POST[ "datos" ], true );

    if ( !empty( $datos ) ) {

      mssql_query( "BEGIN TRANSACTION" );

      $errores = 0;
      $lotes = array_chunk( $datos, 1000 );

      foreach ( $lotes as $lote ) {
        $valores = [];

        foreach ( $lote as $fila ) {
          $id_evento = intval( $fila[ "idEvento" ] );
          $material = addslashes( $fila[ "material" ] );
          $estatus = addslashes( $fila[ "estatus" ] );
          $usuario = addslashes( $fila[ "usuario" ] );

          $valores[] = "($id_evento, '$material', '$estatus', '$usuario')";
        }

        $sql = "INSERT INTO T_PORTAFOLIOS (ID_EVENTO, CODIGO_MATERIAL, ESTATUS, USUARIO) VALUES " . implode( ",", $valores );
        $result = mssql_query( $sql );

        if ( !$result ) {
          $errores++;
        }
      }

      if ( $errores == 0 ) {
        mssql_query( "COMMIT TRANSACTION" );
        echo json_encode( array( 'ok' => true, 'msg' => "Se insertaron los datos correctamente" ) );
      } else {
        mssql_query( "ROLLBACK TRANSACTION" );
        echo json_encode( array( 'ok' => false, 'msg' => "Error al insertar algunos datos" ) );
      }
    } else {
      echo json_encode( array( 'ok' => false, 'msg' => "No hay datos" ) );
    }
    break;

  case "U_REPLACE_PRESUPUESTO":
    $id_evento = intval( $_POST[ "idEvento" ] );
    $oficina = addslashes( $_POST[ "oficina" ] );
    $zona_ventas = $_POST[ 'zonaVentas' ];
    $evento_anterior = $_POST[ "eventoAnterior" ];
    $presupuesto = $_POST[ "presupuesto" ];

    $sql = "UPDATE T_PRESUPUESTO_EVENTO SET EVENTO_ANTERIOR = '$evento_anterior', PRESUPUESTO = '$presupuesto' WHERE ID_EVENTO = $id_evento AND OFICINA_VENTAS = '$oficina'";
    $result_update = mssql_query( $sql );

    $delete_zonas = "DELETE FROM T_ZONA_PRESUPUESTO_EVENTO WHERE ZONA_VENTAS LIKE '$zona_ventas%' AND ID_EVENTO = $id_evento";
    $result_zona = mssql_query( $delete_zonas );

    if ( $result_update && $delete_zonas )echo json_encode( array( 'ok' => true, 'msg' => "Se actualizaron los datos correctamente" ) );
    else echo json_encode( array( 'ok' => false, 'msg' => "Error al actualizar los datos" ) );
    break;

  case "GUARDAR_LAB_CONFIRMADO":

    if ( empty( $_POST[ 'SlcLabConfirmado' ] ) ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'Debe seleccionar un laboratorio.' ] );
      exit;
    }


    $id_evento = intval( $_POST[ 'id_evento' ] );
    $usuario_creacion = $_SESSION[ 'ses_Usuario' ]; // Asumo que la sesión existe
    $nombre_stand = addslashes( strtoupper( trim( $_POST[ 'nombreStand' ] ) ) );
    $contacto_ejecutivo = addslashes( strtoupper( trim( $_POST[ 'contactoEjecutivo' ] ) ) );
    $responsable = addslashes( strtoupper( trim( $_POST[ 'responsable' ] ) ) );
    $tipo_stand = addslashes( strtoupper( trim( $_POST[ 'tipoStand' ] ) ) );
    $tipo_cobro = addslashes( strtoupper( trim( $_POST[ 'tipoCobro' ] ) ) );
    $grupo_articulo = addslashes( strtoupper( trim( $_POST[ 'SlcLabConfirmado' ] ) ) );


    $valor_participacion = isset( $_POST[ 'valorParticipacion' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'valorParticipacion' ] ) ) : 0.00;
    $premio = isset( $_POST[ 'premio' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'premio' ] ) ) : 0.00;
    $valor_total = isset( $_POST[ 'valorTotal' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'valorTotal' ] ) ) : 0.00;

    $sql = "INSERT INTO T_LAB_CONFIRMADOS (
                        id_evento, grupo_articulo, nombre_stand, contacto_ejecutivo, 
                        responsable, tipo_stand, valor_participacion, premio, 
                        valor_total, tipo_cobro, usuario_creacion
                    ) VALUES (
                        $id_evento, '$grupo_articulo', '$nombre_stand', '$contacto_ejecutivo',
                        '$responsable', '$tipo_stand', $valor_participacion, $premio,
                        $valor_total, '$tipo_cobro', '$usuario_creacion'
                    )";

    $result = mssql_query( $sql );

    if ( $result ) {
      echo json_encode( [ 'ok' => true, 'msg' => 'El laboratorio ha sido guardado exitosamente.' ] );
    } else {
      error_log( "Error en GUARDAR_LAB_CONFIRMADO: " . mssql_get_last_message() );
      echo json_encode( [ 'ok' => false, 'msg' => 'Error: No se pudo guardar el laboratorio.' ] );
    }
    break;


  case "LISTAR_EVENTOS":
    if ( !isset( $_POST[ 'anioEvento' ] ) ) {
      header( "Content-Type: application/json" );
      echo json_encode( [ "error" => "El año del evento es un parámetro requerido." ] );
      exit;
    }
    $sql = "
            SELECT  
                E.ID,
                E.ORGANIZACION_VENTAS,
                E.OFICINA_VENTAS,
                E.NOMBRE,
                E.FECHA_INICIO,
                E.ESTADO,
                CLIENTES_CONVOCATORIA = ISNULL((SELECT COUNT(*) FROM T_CLIENTES_CONVOCATORIA C WHERE C.ID_EVENTO = E.ID),0),
                CLIENTES_ASISTENTES   = ISNULL((SELECT DISTINCT COUNT(V.CODIGO_CLIENTE) FROM V_EVENTOS_SEGUIMIENTO_CONSOLIDADO V WHERE V.ID_EVENTO = E.ID),0),
                PRESUPUESTO           = ISNULL((SELECT SUM(P.PRESUPUESTO) FROM T_PRESUPUESTO_EVENTO P WHERE P.ID_EVENTO = E.ID),0),
                VENTAS                = ISNULL((SELECT SUM(V.VALOR_TOTAL) FROM V_EVENTOS_SEGUIMIENTO_CONSOLIDADO V WHERE V.ID_EVENTO = E.ID),0)
            FROM T_EVENTOS_CONVOCATORIA E
            WHERE 
                YEAR(E.FECHA_INICIO) = '" . $_POST[ 'anioEvento' ] . "'";

    // Filtrar por organización si existe la sesión
    if ( isset( $_SESSION[ 'ses_NumOrg' ] ) ) {
      $sql .= " AND E.ORGANIZACION_VENTAS = '" . $_SESSION[ 'ses_NumOrg' ] . "'";
    }

    // Filtrar por oficina si aplica
    if ( $_POST[ 'oficina' ] != '1000' && $_POST[ 'oficina' ] != '2000' ) {
      $sql .= " AND E.OFICINA_VENTAS = '" . $_POST[ 'oficina' ] . "'";
    }

    // Filtrar por estado del evento
    if ( !empty( $_POST[ 'estEvento' ] ) ) {
      $sql .= " AND E.ESTADO = '" . $_POST[ 'estEvento' ] . "'";
    }

    $sql .= " ORDER BY E.FECHA_INICIO DESC";

    // Ejecutar la primera consulta
    $q = mssql_query( $sql );
    if ( !$q ) {
      header( "Content-Type: application/json" );
      echo json_encode( array( "error" => "Error en la consulta: " . mssql_get_last_message() ) );
      exit;
    }

    $datos = array();
    while ( $row = mssql_fetch_array( $q ) ) {
      // Formatear fecha para mostrar mejor
      $fecha_inicio = "";
      if ( $row[ "FECHA_INICIO" ] ) {
        $fecha_inicio = date( "d/m/Y", strtotime( $row[ "FECHA_INICIO" ] ) );
      }

      // Formatear valores numéricos
      $presupuesto = number_format( $row[ "PRESUPUESTO" ], 0, ',', '.' );
      $ventas = number_format( $row[ "VENTAS" ], 0, ',', '.' );

      // Agregar los datos del evento
      $datos[] = array(
        "id" => $row[ "ID" ],
        "organizacion_ventas" => $row[ "ORGANIZACION_VENTAS" ],
        "oficina_ventas" => $row[ "OFICINA_VENTAS" ],
        "nombre_integracion" => utf8_encode( $row[ "NOMBRE" ] ),
        "fecha_inicio" => $fecha_inicio,
        "clientes_convocatoria" => $row[ "CLIENTES_CONVOCATORIA" ],
        "clientes_asistentes" => $row[ "CLIENTES_ASISTENTES" ],
        "presupuesto" => $presupuesto,
        "ventas" => $ventas,
        "estado" => $row[ "ESTADO" ]
      );
    }

    // Estructura de respuesta que espera el JavaScript
    $response = array(
      "data" => $datos,
      "total" => count( $datos )
    );


    header( "Content-Type: application/json" );
    echo json_encode( $response, JSON_UNESCAPED_UNICODE );
    exit();
    break;

  case "M_LAB_CONF_PASSPORT":


    ini_set( 'display_errors', 1 );
    ini_set( 'display_startup_errors', 1 );
    error_reporting( E_ALL );

    $id_evento = isset( $_POST[ 'id_evento' ] ) ? intval( $_POST[ 'id_evento' ] ) : 0;

    if ( $id_evento <= 0 ) {

      header( "Content-Type: application/json; charset=UTF-8" );
      echo json_encode( [
        "ok" => false,
        "msg" => "ID de evento inválido.",
        "error_details" => [
          "message" => "El ID del evento no es válido.",
          "file" => __FILE__,
          "line" => __LINE__
        ]
      ] );
      exit;
    }
    $sql = "
            SELECT
                T.id AS ids,
                T.id_evento,
                CAST(T.grupo_articulo AS VARCHAR(50)) AS grupo_articulo,
                CAST(T.nombre_stand AS VARCHAR(255)) AS nombre_stand,
                CAST(T.contacto_ejecutivo AS VARCHAR(100)) AS contacto_ejecutivo,
                CAST(T.responsable AS VARCHAR(255)) AS responsable,
                CAST(T.tipo_stand AS VARCHAR(50)) AS tipo_stand,
                T.valor_participacion,
                T.premio,
                T.valor_total,
                CAST(T.tipo_cobro AS VARCHAR(255)) AS tipo_cobro
            FROM T_LAB_CONFIRMADOS T
            WHERE T.id_evento = $id_evento
            ORDER BY T.nombre_stand, T.responsable
        ";


    $resultados = generarArray( $sql, '' );
    header( "Content-Type: application/json; charset=UTF-8" );
    echo json_encode( $resultados );
    break;

  case "ACTUALIZAR_LAB_CONFIRMADO":

    $id_evento = intval( $_POST[ 'id_evento' ] );
    $nombre_stand = addslashes( trim( $_POST[ 'nombreStand' ] ) );
    $contacto_ejecutivo = addslashes( trim( $_POST[ 'contactoEjecutivo' ] ) );
    $responsable = addslashes( trim( $_POST[ 'responsable' ] ) );
    $tipo_stand = addslashes( trim( $_POST[ 'tipoStand' ] ) );
    $tipo_cobro = addslashes( trim( $_POST[ 'tipoCobro' ] ) );
    $valor_participacion = isset( $_POST[ 'valorParticipacion' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'valorParticipacion' ] ) ) : 0.00;
    $premio = isset( $_POST[ 'premio' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'premio' ] ) ) : 0.00;
    $valor_total = isset( $_POST[ 'valorTotal' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'valorTotal' ] ) ) : 0.00;


    if ( empty( $_POST[ 'id_lab_confirmado' ] ) ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'No se especificó el ID del registro a actualizar.' ] );
      exit;
    }


    $id_lab_confirmado = intval( $_POST[ 'id_lab_confirmado' ] );
    $grupo_articulo = addslashes( trim( $_POST[ 'SlcLabConfirmado' ] ) );
    $nombre_stand = addslashes( trim( $_POST[ 'nombreStand' ] ) );
    $contacto_ejecutivo = addslashes( trim( $_POST[ 'contactoEjecutivo' ] ) );
    $responsable = addslashes( trim( $_POST[ 'responsable' ] ) );
    $tipo_stand = addslashes( trim( $_POST[ 'tipoStand' ] ) );
    $tipo_cobro = addslashes( trim( $_POST[ 'tipoCobro' ] ) );
    $usuario_modificacion = $_SESSION[ 'ses_Login' ];

    $valor_participacion = isset( $_POST[ 'valorParticipacion' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'valorParticipacion' ] ) ) : 0.00;
    $premio = isset( $_POST[ 'premio' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'premio' ] ) ) : 0.00;
    $valor_total = isset( $_POST[ 'valorTotal' ] ) ? floatval( preg_replace( '/[^\d]/', '', $_POST[ 'valorTotal' ] ) ) : 0.00;


    mssql_query( "BEGIN TRANSACTION" );

    $sql = "UPDATE T_LAB_CONFIRMADOS SET
                        grupo_articulo = '$grupo_articulo',
                        nombre_stand = '$nombre_stand',
                        contacto_ejecutivo = '$contacto_ejecutivo',
                        responsable = '$responsable',
                        tipo_stand = '$tipo_stand',
                        valor_participacion = $valor_participacion,
                        premio = $premio,
                        valor_total = $valor_total,
                        tipo_cobro = '$tipo_cobro',
                        usuario_modifica = '$usuario_modificacion'
                    WHERE
                        id = $id_lab_confirmado";

    $result = mssql_query( $sql );

    if ( $result ) {
      mssql_query( "COMMIT TRANSACTION" );
      echo json_encode( [ 'ok' => true, 'msg' => 'Registro actualizado exitosamente.' ] );
    } else {
      mssql_query( "ROLLBACK TRANSACTION" );
      $error_msg = mssql_get_last_message();
      error_log( "Error en SQL (UPDATE): " . $error_msg );
      echo json_encode( [ 'ok' => false, 'msg' => 'Error al actualizar el registro en la base de datos.' ] );
    }
    break;
  case "ELIMINAR_DETALLE_LAB":
    header( 'Content-Type: application/json; charset=utf-8' );


    $id_raw = isset( $_POST[ 'id_lab_confirmado' ] ) ? $_POST[ 'id_lab_confirmado' ] :
      ( isset( $_POST[ 'idConfirmacion' ] ) ? $_POST[ 'idConfirmacion' ] : null );


    if ( $id_raw === null ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'No se especificó ningún registro para eliminar.' ] );
      exit;
    }

    $id_a_eliminar = ( int )$id_raw;
    if ( $id_a_eliminar <= 0 ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'El ID proporcionado no es válido.' ] );
      exit;
    }

    // Verificar existencia
    $sql_check = "SELECT COUNT(*) AS conteo FROM T_LAB_CONFIRMADOS WHERE id = {$id_a_eliminar}";
    $query_check = mssql_query( $sql_check );

    if ( !$query_check ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'Error verificando el registro: ' . mssql_get_last_message() ] );
      exit;
    }

    $resultado_check = mssql_fetch_assoc( $query_check );
    if ( empty( $resultado_check ) || ( int )$resultado_check[ 'conteo' ] === 0 ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'El registro que intentas eliminar ya no existe.' ] );
      exit;
    }
    mssql_query( "BEGIN TRANSACTION" );
    // Eliminar principal
    $sql_delete = "DELETE FROM T_LAB_CONFIRMADOS WHERE id = {$id_a_eliminar}";
    $result_delete = mssql_query( $sql_delete );

    if ( $result_delete ) {
      mssql_query( "COMMIT TRANSACTION" );
      echo json_encode( [ 'ok' => true, 'msg' => 'El registro ha sido eliminado exitosamente.' ] );
    } else {
      mssql_query( "ROLLBACK TRANSACTION" );
      echo json_encode( [ 'ok' => false, 'msg' => 'Error al intentar eliminar el registro: ' . mssql_get_last_message() ] );
    }
    break;


  case "S_PRESUPUESTO_MERCADEO":


    $idEvento = $_POST[ 'idEvento' ];
    $sql = "
        SELECT 
				E.ID,
				E.ID_TIPO,
                E.ID_EVENTO,
				T.DESCRIPCION AS DESC_TIPO,
				E.ID_CATEGORIA,
				C.DESCRIPCION AS DESC_CAT,
				E.CANTIDAD,
				E.VUNITARIO AS VALOR_UNITARIO,
				E.PRESUPUESTO,
				E.EJECUTADO,
				E.PROVEEDOR,
				E.FACTURA,
                E.INGRESOS,
                E.GASTOS,
                E.TOTAL_GASTO,
                E.DIFERENCIA
            FROM T_MERC_PRESUPUESTO_EVENTOS E 
            INNER JOIN T_MERC_TIPO_PRES_EVENTO T ON T.ID = E.ID_TIPO
            INNER JOIN T_MERC_CAT_PRES_EVENTO C ON C.ID = E.ID_CATEGORIA
            WHERE 
				E.ID_EVENTO = $idEvento
			ORDER BY 
			    E.ID_TIPO,
				E.ID_CATEGORIA";

    echo json_encode( generarArray( $sql, '' ) );

    break;


  case "UPDATE_PRESUPUESTO_MERCADEO":
    $datos = json_decode( $_POST[ "datos" ], true );
    $result = false;
    if ( !empty( $datos ) ) {
      foreach ( $datos as $fila ) {

        $id = intval( $fila[ 'id' ] );
        $cantidad = intval( $fila[ 'cantidad' ] );
        $vUnitario = floatval( $fila[ 'vUnitario' ] );
        $presupuesto = floatval( $fila[ 'presupuesto' ] );
        $ejecutado = floatval( $fila[ 'ejecutado' ] );
        $proveedor = trim( $fila[ 'proveedor' ] );
        $factura = trim( $fila[ 'factura' ] );
        $idUsrModifica = $_SESSION[ 'ses_Id' ];

        // Construcción de SQL 
        $sql = "UPDATE T_MERC_PRESUPUESTO_EVENTOS 
                    SET CANTIDAD = $cantidad, 
                        VUNITARIO = $vUnitario, 
                        PRESUPUESTO = $presupuesto, 
                        EJECUTADO = $ejecutado, 
                        PROVEEDOR = '$proveedor', 
                        FACTURA = '$factura', 
                        ID_USR_MODIFICA = $idUsrModifica, 
                        FECHA_MODIFICACION = GETDATE()
                    WHERE ID = $id";

        $result = mssql_query( $sql );
      }

      if ( $result ) {
        echo json_encode( [ 'ok' => true, 'msg' => 'La última operación fue exitosa.' ] );
      } else {
        echo json_encode( [ 'ok' => false, 'msg' => 'La última operación falló.' ] );
      }
    } else {
      echo json_encode( [ 'ok' => false, 'msg' => 'No se recibieron datos.' ] );
    }
    break;

  //ESTA CONSULTA SE DEBE DE VERIFICAR MAS ADELANTE PARA LA INFORMACION DEL GRAFICO DE BARRAS || ATT: JHON
  case "DETALLES_EVENTO_CLIENTES":
    
    if ( !isset( $_POST[ 'id_evento' ] ) || intval( $_POST[ 'id_evento' ] ) <= 0 ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'ID de evento no válido.' ] );
      exit;
    }
    $id_evento = intval( $_POST[ 'id_evento' ] );
    $oficina_seleccionada = isset( $_POST[ 'oficina' ] ) ? intval( $_POST[ 'oficina' ] ) : 0;

     $sql_top_clientes = "SELECT TOP 10
                            V.NOMBRE_CLIENTE,
                            V.VALOR_FACTURADO
                        FROM V_EVENTOS_SEGUIMIENTO_CONSOLIDADO V 
                        WHERE 
                            V.ID_EVENTO = $id_evento";

    // Añadir el filtro de oficina solo si NO es 'TODAS' (1000 o 2000)
    if ($oficina_seleccionada != 1000 && $oficina_seleccionada != 2000) {
        $sql_top_clientes .= " AND V.OFICINA_VENTAS = $oficina_seleccionada";
    }

    $sql_top_clientes .= " ORDER BY V.VALOR_FACTURADO DESC";

    $top_clientes = generarArray( $sql_top_clientes, '' );
    $sql_ventas_oficinas = "SELECT 
                                V.OFICINA_VENTAS,
                                SUM(V.VALOR_FACTURADO) as TOTAL_OFICINA
                            FROM V_EVENTOS_SEGUIMIENTO_CONSOLIDADO V
                            WHERE
                                V.ID_EVENTO = $id_evento
                            GROUP BY
                                V.OFICINA_VENTAS
                            ORDER BY
                                TOTAL_OFICINA DESC";

    $ventas_por_oficina = generarArray( $sql_ventas_oficinas, '' );

    echo json_encode( [
      'ok' => true,
      'data' => [
        'top_clientes' => $top_clientes,
        'ventas_por_oficina' => $ventas_por_oficina
      ]
    ] );
    break;


  case "GET_TOTAL_INGRESOS_EVENTO":

    if ( !isset( $_POST[ 'idEvento' ] ) || intval( $_POST[ 'idEvento' ] ) <= 0 ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'ID de evento no válido.', 'total_ingresos' => 0 ] );
      exit;
    }
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $sql = "SELECT ISNULL(SUM(valor_total), 0) AS total_ingresos 
            FROM T_LAB_CONFIRMADOS 
            WHERE id_evento = $id_evento";


    $query = mssql_query( $sql );
    $resultado = mssql_fetch_assoc( $query );

    if ( $resultado ) {
      $total_ingresos = floatval( $resultado[ 'total_ingresos' ] );
      echo json_encode( [ 'ok' => true, 'total_ingresos' => $total_ingresos ] );
    } else {
      error_log( "Error en GET_TOTAL_INGRESOS_EVENTO: " . mssql_get_last_message() );
      echo json_encode( [ 'ok' => false, 'msg' => 'Error al consultar los ingresos.', 'total_ingresos' => 0 ] );
    }
    break;

  case "GET_DETALLES_LABS_CONFIRMADOS":
    if ( !isset( $_POST[ 'idEvento' ] ) || intval( $_POST[ 'idEvento' ] ) <= 0 ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'ID de evento no válido.' ] );
      exit;
    }
    $id_evento = intval( $_POST[ 'idEvento' ] );
    $sql = "SELECT 
                id AS id_lab_confirmado, grupo_articulo, nombre_stand,
                contacto_ejecutivo, responsable, tipo_stand, valor_participacion,
                premio, valor_total, tipo_cobro
            FROM T_LAB_CONFIRMADOS 
            WHERE id_evento = $id_evento";

    $resultados = generarArray( $sql, '' );
    echo json_encode( [ 'ok' => true, 'data' => $resultados ] );
    break;

  case "GUARDAR_DETALLE_LAB":

    $id_lab_confirmado = isset( $_POST[ 'id_lab_confirmado' ] ) ? intval( $_POST[ 'id_lab_confirmado' ] ) : 0;
    $id_evento = isset( $_POST[ 'id_evento' ] ) ? intval( $_POST[ 'id_evento' ] ) : 0;
    $codigo_sap = isset( $_POST[ 'codigo_sap' ] ) ? addslashes( trim( $_POST[ 'codigo_sap' ] ) ) : '';
    $nombre_stand = isset( $_POST[ 'nombre_stand' ] ) ? addslashes( trim( $_POST[ 'nombre_stand' ] ) ) : '';
    $tipo_stand = isset( $_POST[ 'tipo_stand' ] ) ? addslashes( trim( $_POST[ 'tipo_stand' ] ) ) : '';
    $contacto_ejecutivo = isset( $_POST[ 'contacto_ejecutivo' ] ) ? addslashes( trim( $_POST[ 'contacto_ejecutivo' ] ) ) : '';
    $responsable = isset( $_POST[ 'responsable' ] ) ? addslashes( trim( $_POST[ 'responsable' ] ) ) : '';
    $valor_participacion = isset( $_POST[ 'valor_participacion' ] ) ? floatval( $_POST[ 'valor_participacion' ] ) : 0.00;
    $premio = isset( $_POST[ 'premio' ] ) ? floatval( $_POST[ 'premio' ] ) : 0.00;
    $valor_total = isset( $_POST[ 'valor_total' ] ) ? floatval( $_POST[ 'valor_total' ] ) : 0.00;
    $tipo_cobro = isset( $_POST[ 'tipo_cobro' ] ) ? addslashes( trim( $_POST[ 'tipo_cobro' ] ) ) : '';

    $usuario = $_SESSION[ 'ses_Usuario' ];

    if ( $id_evento <= 0 || empty( $codigo_sap ) || empty( $nombre_stand ) || empty( $tipo_stand ) ) {
      header( "Content-Type: application/json; charset=UTF-8" );
      echo json_encode( [ 'ok' => false, 'msg' => 'Faltan datos obligatorios como Evento, Laboratorio, Nombre de Stand o Tipo de Stand.' ] );
      exit;
    }


    if ( $id_lab_confirmado > 0 ) {
      $sql = "UPDATE T_LAB_CONFIRMADOS SET
                    nombre_stand = '$nombre_stand',
                    contacto_ejecutivo = '$contacto_ejecutivo',
                    responsable = '$responsable',
                    tipo_stand = '$tipo_stand',
                    valor_participacion = $valor_participacion,
                    premio = $premio,
                    valor_total = $valor_total,
                    tipo_cobro = '$tipo_cobro',
                    usuario_modifica = '$usuario'
                WHERE id = $id_lab_confirmado";

      //echo $sql;

      $msg_exito = 'Laboratorio actualizado con éxito.';

    } else {
      $sql_check = "SELECT id FROM T_LAB_CONFIRMADOS WHERE id_evento = $id_evento AND grupo_articulo = '$codigo_sap'";
      $query_check = mssql_query( $sql_check );
      if ( mssql_num_rows( $query_check ) > 0 ) {
        header( "Content-Type: application/json; charset=UTF-8" );
        echo json_encode( [ 'ok' => false, 'msg' => 'Este laboratorio ya ha sido confirmado para este evento. Por favor, recargue la página.' ] );
        exit;
      }

      $sql = "INSERT INTO T_LAB_CONFIRMADOS (
                    id_evento, grupo_articulo, nombre_stand, contacto_ejecutivo, 
                    responsable, tipo_stand, valor_participacion, premio, 
                    valor_total, tipo_cobro, usuario_creacion
                ) VALUES (
                    $id_evento, '$codigo_sap', '$nombre_stand', '$contacto_ejecutivo',
                    '$responsable', '$tipo_stand', $valor_participacion, $premio,
                    $valor_total, '$tipo_cobro', '$usuario'
                )";

      $msg_exito = 'Laboratorio confirmado con éxito.';
    }


    $result = mssql_query( $sql );

    header( "Content-Type: application/json; charset=UTF-8" );
    if ( $result ) {

      $nuevo_id = $id_lab_confirmado;
      if ( $nuevo_id == 0 ) {
        $query_id = mssql_query( "SELECT @@IDENTITY AS id" );
        if ( $row = mssql_fetch_assoc( $query_id ) ) {
          $nuevo_id = $row[ 'id' ];
        }
      }
      echo json_encode( [ 'ok' => true, 'msg' => $msg_exito, 'nuevo_id' => $nuevo_id ] );
    } else {
      error_log( "Error en GUARDAR_DETALLE_LAB: " . mssql_get_last_message() );
      echo json_encode( [ 'ok' => false, 'msg' => 'Error al guardar en la base de datos. Detalles: ' . mssql_get_last_message() ] );
    }
    break;

}