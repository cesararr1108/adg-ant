<?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case "ZonasVentas":
    $ofi_ventas = $_POST[ 'ofi_ventas' ];

    if ( $ofi_ventas == '' ) {
      $filtro = $filtro = "SUBSTRING(ZONA_VENTAS,1,1) = SUBSTRING('" . $_SESSION[ "ses_NumOrg" ] . "',1,1)";

    } else
    if ( $ofi_ventas == '1000' ) {
      $filtro = "SUBSTRING(ZONA_VENTAS,1,1) = SUBSTRING('1',1,1)";
    } else
    if ( $ofi_ventas == '2000' ) {
      $filtro = "SUBSTRING(ZONA_VENTAS,1,1) = SUBSTRING('2',1,1)";
    } else {
      $filtro = "SUBSTRING(ZONA_VENTAS,1,2) = SUBSTRING('" . $ofi_ventas . "',1,2)";
    }


    $sql = "select ZONA_VENTAS,ZONA_DESCRIPCION  from T_ZONAS_VENTAS tzv where " . $filtro;
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close(); 
    break;
  case "ConsultarAcuerdos":
    $sql = "select 
					  v.id,
					  v.codigo_sap,
					  v.nombres,
					  v.razon_comercial,
					  v.fecha_creacion,
					  v.fecha_ini,
					  v.fecha_fin,
					  v.incentivo,
					  v.monto,
					  v.cumplimiento,
					  pcj_cumplimiento = (isnull(v.cumplimiento,0)/v.monto)*100,
					  v.numero,
					  v.observacion,
					  v.adjunto,
					  v.oficina_ventas,
					  v.organizacion_ventas,
					  v.zona
					from v_acuerdos_comerciales v   
					where 
					  year(v.fecha_ini) = " . $_POST[ 'anio' ] . " and 
					  v.organizacion_ventas = '" . $_POST[ 'org' ] . "'";
    if ( $_POST[ 'ofc' ] != '1000' && $_POST[ 'ofc' ] != '2000' ) {
      $sql .= " and v.oficina_ventas ='" . $_POST[ 'ofc' ] . "' ";
    }
    if ( $_POST[ 'zona' ] != 'TODAS' ) {
      $sql .= " 
						  and v.zona = '" . $_POST[ 'zona' ] . "' ";
    }
    //echo $sql;
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();
    break;
  case "D_ACUERDO_COMERCIAL":
    $sql = "delete from t_acuerdo_comercial where id = '" . $_POST[ 'id' ] . "'";

    if ( mssql_query( $sql ) ) {
      echo 1;
    } else {
      echo 0;
    }
    break;
  case "CambiarPDF":

    $return = [ 'ok' => false, 'msg' => '' ];

    // Validar archivo recibido
    if ( !isset( $_FILES[ 'archivo' ] ) || $_FILES[ 'archivo' ][ 'error' ] !== UPLOAD_ERR_OK ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'Error cargando archivo' ] );
      exit;
    }

    // Datos recibidos
    $id = intval( $_POST[ "id" ] );
    $tipo = $_POST[ "tipo" ];
    $codigo = trim( $_POST[ "codigo" ] );
    $numero = trim( $_POST[ "numero" ] );
    $adjunto = trim( $_POST[ "adjunto" ] ); // archivo actual

    // Carpeta según tipo
    if ( $tipo === 'acuerdo' ) {
      $upload_folder = '../resources/acuerdos/';
      $nombre_nuevo = $codigo . '_' . rand( 1000, 9999 ) . '.pdf';
    } else {
      echo json_encode( [ 'ok' => false, 'msg' => 'Tipo inválido' ] );
      exit;
    }

    // Validar extensión PDF
    $fileType = $_FILES[ 'archivo' ][ 'type' ];
    $ext = strtolower( pathinfo( $_FILES[ 'archivo' ][ 'name' ], PATHINFO_EXTENSION ) );

    if ( $ext !== "pdf" ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'El documento debe ser un PDF' ] );
      exit;
    }

    // Rutas
    $tmp_archivo = $_FILES[ 'archivo' ][ 'tmp_name' ];
    $destino = $upload_folder . $nombre_nuevo;

    // Eliminar archivo anterior si existe
    if ( !empty( $adjunto ) ) {
      $ruta_anterior = $upload_folder . $adjunto;
      if ( file_exists( $ruta_anterior ) ) {
        unlink( $ruta_anterior );
      }
    }

    // Subir el nuevo archivo
    if ( !move_uploaded_file( $tmp_archivo, $destino ) ) {
      echo json_encode( [ 'ok' => false, 'msg' => 'No se pudo guardar el PDF' ] );
      exit;
    }

    // Actualizar en BD
    $sql = "UPDATE t_acuerdo_comercial SET adjunto = '" . $nombre_nuevo . "' WHERE id = " . $id;
    if ( mssql_query( $sql ) ) {
      echo json_encode( [
        'ok' => true,
        'msg' => 'PDF actualizado correctamente',
        'archivo' => $nombre_nuevo
      ] );;
    } else {
      echo json_encode( [
        'ok' => false,
        'msg' => 'Error al actualizar documento'
      ] );
    }


    break;

}
?>