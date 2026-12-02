<?php
session_start();
require_once( 'funciones.php' );
conectar();
switch ( $_POST[ "op" ] ) {
  case "cargar_datos":
    $org = $_POST[ "sociedad" ];
    $anio = $_POST[ "anio" ];
    $sql = "select 
              p.anio,
              p.organizacion,
              p.codigo_sap,
              t.nombres, 
              t.razon_comercial,
              p.cuota_1,
              p.pcj_1,
              p.cuota_2,
              p.pcj_2,
              p.fecha_inicial,
              p.fecha_final,
              p.descripcion,
              z.zona_ventas +' - '+z.zona_descripcion as zona,
              sum(isnull(v.p_neto,0)) as p_neto 
            from t_plan_crecimiento_cmroma p
            inner join t_terceros t on t.codigo_sap = p.codigo_sap
            left  join t_terceros_organizacion oo on oo.codigo_sap = p.codigo_Sap 
            and oo.organizacion_ventas = p.organizacion
            and oo.canal_distribucion ='10' 
            left join v_facturacion v on v.codigo_sap = p.codigo_sap and 
                                         v.organizacion_ventas = p.organizacion and
                                         cast(v.fecha as date) between cast(p.fecha_inicial as date)
                                          and cast(p.fecha_final as date)
            left join t_zonas_ventas z on z.zona_ventas  =  oo.zona_ventas 
            
            where 
             p.organizacion = '2000' and 
             p.anio = year(getdate())
             and p.mes = month(getdate())

            group by
              p.anio,
              p.organizacion,
              p.codigo_sap,
              t.nombres, 
              t.razon_comercial,
              p.cuota_1,
              p.pcj_1,
              p.cuota_2,
              p.pcj_2,
              p.fecha_inicial,
              p.fecha_final,
              p.descripcion,
              z.zona_ventas ,
              z.zona_descripcion";

          
    $Query = GenerarArray( $sql, "" );
    echo json_encode( $Query );
    mssql_close();
    break; 

  case "guardar_csv":

    // Escapa comillas simples para evitar romper el SQL (mssql_ no soporta sentencias preparadas)
    function esc_mssql( $valor ) {
      if ( $valor === null ) return null;
      return str_replace( "'", "''", trim( $valor ) );
    }

    // Convierte a número seguro para el SQL (o NULL si viene vacío/ inválido)
    function num_mssql( $valor ) {
      if ( $valor === null || $valor === "" ) return "NULL";
      if ( !is_numeric( $valor ) ) return "NULL";
      return $valor;
    }

    // Valida formato de fecha AAAA-MM-DD
    function fecha_valida_mssql( $valor ) {
      if ( empty( $valor ) ) return false;
      $d = DateTime::createFromFormat( 'Y-m-d', $valor );
      return $d && $d->format( 'Y-m-d' ) === $valor;
    }

    $datosJson = isset( $_POST[ "datos" ] ) ? $_POST[ "datos" ] : "[]";
    $filas = json_decode( $datosJson, true );

    $respuesta = array(
      "ok" => false,
      "insertados" => 0,
      "errores" => array()
    );

    if ( !is_array( $filas ) || count( $filas ) === 0 ) {
      $respuesta[ "mensaje" ] = "No se recibieron filas para procesar.";
      echo json_encode( $respuesta );
      mssql_close();
      break;
    }

    mssql_query( "BEGIN TRANSACTION" );
    $huboErrorGrave = false;

    $numFila = 1;
    foreach ( $filas as $fila ) {
      $numFila++;

      $anio = isset( $fila[ "anio" ] ) ? esc_mssql( $fila[ "anio" ] ) : "";
      $organizacion = isset( $fila[ "organizacion" ] ) ? esc_mssql( $fila[ "organizacion" ] ) : "";
      $codigoSap = isset( $fila[ "codigo_sap" ] ) ? esc_mssql( $fila[ "codigo_sap" ] ) : "";
      $fechaInicial = isset( $fila[ "fecha_inicial" ] ) ? trim( $fila[ "fecha_inicial" ] ) : "";
      $fechaFinal = isset( $fila[ "fecha_final" ] ) ? trim( $fila[ "fecha_final" ] ) : "";
      $descripcion = isset( $fila[ "descripcion" ] ) ? esc_mssql( $fila[ "descripcion" ] ) : "";

      if ( $anio === "" || $organizacion === "" || $codigoSap === "" ) {
        $respuesta[ "errores" ][] = "Fila $numFila: faltan ANIO, ORGANIZACION o CODIGO_SAP, se omitió.";
        continue;
      }
      if ( !fecha_valida_mssql( $fechaInicial ) || !fecha_valida_mssql( $fechaFinal ) ) {
        $respuesta[ "errores" ][] = "Fila $numFila (código $codigoSap): fecha inicial o final inválida, se omitió.";
        continue;
      }

      $cuota1 = num_mssql( isset( $fila[ "cuota_1" ] ) ? $fila[ "cuota_1" ] : null );
      $pcj1 = num_mssql( isset( $fila[ "pcj_1" ] ) ? $fila[ "pcj_1" ] : null );
      $cuota2 = num_mssql( isset( $fila[ "cuota_2" ] ) ? $fila[ "cuota_2" ] : null );
      $pcj2 = num_mssql( isset( $fila[ "pcj_2" ] ) ? $fila[ "pcj_2" ] : null );

      $sqlInsert = "INSERT INTO T_PLAN_CRECIMIENTO_CMROMA
                      (ANIO, ORGANIZACION, CODIGO_SAP, CUOTA_1, PCJ_1, CUOTA_2, PCJ_2,
                       FECHA_INICIAL, FECHA_FINAL, DESCRIPCION)
                    VALUES
                      ('$anio', '$organizacion', '$codigoSap', $cuota1, $pcj1, $cuota2, $pcj2,
                       '$fechaInicial', '$fechaFinal', '$descripcion')";

      $resultado = mssql_query( $sqlInsert );

      if ( $resultado === false ) {
        $respuesta[ "errores" ][] = "Fila $numFila (código $codigoSap): " . mssql_get_last_message();
      } else {
        $respuesta[ "insertados" ]++;
      }
    }

    // Si no se insertó ni una sola fila y hubo filas con error, se revierte todo por seguridad
    if ( $respuesta[ "insertados" ] === 0 && count( $respuesta[ "errores" ] ) > 0 ) {
      mssql_query( "ROLLBACK TRANSACTION" );
      $respuesta[ "ok" ] = false;
      $respuesta[ "mensaje" ] = "No se insertó ningún registro. Revisa los errores.";
    } else {
      mssql_query( "COMMIT TRANSACTION" );
      $respuesta[ "ok" ] = true;
    }

    echo json_encode( $respuesta );
    mssql_close();
    break;
}

?>