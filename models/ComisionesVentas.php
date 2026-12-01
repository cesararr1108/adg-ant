<?php
set_time_limit( 0 );
ini_set( 'max_execution_time', 300 );
session_start();
require_once( 'funciones.php' );
conectar();

function cambiaFecha_ymd( $fecha ) {
  list( $anio, $mes, $dia ) = explode( "-", $fecha );
  return $anio . $mes . $dia;
}

function diasHabilesHoy( $fechaIni, $fechaFin ) {
  conectar();
  $dias = 0;
  $fechaIni = cambiaFecha_ymd( $fechaIni );
  $fechaFin = cambiaFecha_ymd( $fechaFin );

  $sp = mssql_init( 'SP_OBTENER_DIAS_HABILES' );
  mssql_bind( $sp, '@fhini', $fechaIni, SQLVARCHAR, false, false );
  mssql_bind( $sp, '@fhfin', $fechaFin, SQLVARCHAR, false, false );
  $sql = mssql_execute( $sp );

  while ( $d = mssql_fetch_array( $sql ) ) {
    $dias = $d[ "dias_habiles" ];
  }
  return $dias;
  mssql_close();
}

function diasHabilesMes( $anio, $mes ) {
  conectar();
  $dias = 0;

  $sp = mssql_init( 'SP_OBTENER_DIAS_HABILES' );
  mssql_bind( $sp, '@anio', $anio, SQLINT4, false, false );
  mssql_bind( $sp, '@mes', $mes, SQLINT4, false, false );
  $sql = mssql_execute( $sp );

  while ( $d = mssql_fetch_array( $sql ) ) {
    $dias = $d[ "dias_habiles" ];
  }
  return $dias;
  mssql_close();
}
switch ( $_POST[ "op" ] ) {
  // lista los vendedores
  case "COMISIONES_I":
    {
      /*
        @ZONA                  CHAR(6),
        @MES                   INTEGER,
        @ANIO                  INTEGER,
        @COMISION              DECIMAL(19,2),
        @NOVEDAD               DECIMAL(19,2),
        @ORGANIZACION_VENTAS   CHAR(4),
        @OFICINA_VENTAS        CHAR(4),
        @USUARIO               INTEGER,
        @ID INT OUTPUT
      */
      $id = 0;
      $zona = $_POST[ "zona" ];
      $mes = $_POST[ "mes" ];
      $anio = $_POST[ "anio" ];
      $comision = $_POST[ "comision" ];
      $novedad = $_POST[ "novedad" ];
      $rodamiento = $_POST[ "rodamiento" ];
      $org = $_POST[ "org" ];
      $ofc = $_POST[ "ofc" ];
      $IdUsr = $_POST[ "IdUsr" ];
      $sp = mssql_init( 'P_COMISIONES_VENTAS_I' );
      mssql_bind( $sp, '@ZONA', $zona, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@MES', $mes, SQLINT4, false, false );
      mssql_bind( $sp, '@ANIO', $anio, SQLINT4, false, false );
      mssql_bind( $sp, '@COMISION', $comision, SQLINT4, false, false );
      mssql_bind( $sp, '@NOVEDAD', $novedad, SQLINT4, false, false );
      mssql_bind( $sp, '@RODAMIENTO', $rodamiento, SQLINT4, false, false );
      mssql_bind( $sp, '@ORGANIZACION_VENTAS', $org, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA_VENTAS', $ofc, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@USUARIO', $IdUsr, SQLINT4, false, false );
      mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );
      $r = mssql_execute( $sp );
      if ( $id > 0 ) {
        echo $id;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'COMISIONES_S':
    {

      $mes = $_POST[ "mes" ];
      $anio = $_POST[ "anio" ];
      $org = $_POST[ "org" ];
      $ofc = $_POST[ "ofc" ];

      $sp = mssql_init( 'P_COMISIONES_VENTAS_S' );
      mssql_bind( $sp, '@OFICINA_VENTAS', $ofc, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORGANIZACION_VENTAS', $org, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ANIO', $anio, SQLINT4, false, false );
      mssql_bind( $sp, '@MES', $mes, SQLINT4, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'S_PROGRAMACION_RUTAS':
    {
      $mes = $_POST[ "mes" ];
      $anio = $_POST[ "anio" ];
      $org = $_POST[ "org" ];
      $ofc = $_POST[ "ofc" ];
      $tipo_rep = 1; //vendedor
      $dias_habiles = 0;
      $fecha_ini = date( 'Y-m-d', strtotime( "$anio-$mes-01" ) );

      if ( date( 'm' ) == str_pad( $mes, 2, "0", STR_PAD_LEFT ) ) {
        $hoy = date( 'Y-m-d' );
      } else {
        $hoy = date( 'Y-m-t', strtotime( "$anio-$mes-01" ) );
      }

      $vista = 'V_GESTION_PROGRAMACION_RUTAS';
      //Dias habiles
      $dias_habiles = diasHabilesMes( $anio, $mes ); 
      //Dias habiles a hoy
      $dias_habiles_hoy = diasHabilesHoy( $fecha_ini, $hoy );

      if ( isset( $_POST[ "tipo" ] ) ) {

        $tipo_rep = $_POST[ "tipo" ];

        if ( $tipo_rep == 2 ) {
          $vista = 'V_GESTION_PROGRAMACION_TELEVENTAS';
        }
      }


      $sql = " SELECT 
			  V.ID_USUARIO,
			  V.NOMBRES,
			  V.PANEL,
			  CANT_CLI = COUNT(DISTINCT V.CODIGO_SAP_CLI),
			  CANT_PRO = COUNT(*),
			  CANT_C   = SUM(CASE WHEN V.ESTADO_VISITA='C' THEN 1 ELSE 0 END),
			  CANT_V   = SUM(CASE WHEN V.ESTADO_VISITA='V' THEN 1 ELSE 0 END),
			  CANT_P   = SUM(CASE WHEN V.ESTADO_VISITA='P' THEN 1 ELSE 0 END),
			  CANT_GEO = SUM(V.STATUS_GEO),
			  PRC_VIS  = ROUND( ISNULL(CAST(COUNT(DISTINCT V.CODIGO_SAP_CLI) AS FLOAT)/CAST(V.PANEL AS FLOAT) ,0),4)*100,
			  PRC_EFEC = ROUND(CAST(SUM(V.STATUS_GEO) AS FLOAT)/CAST(COUNT(*) AS FLOAT),4)*100	,
			  
			  TOTAL_STATUS = CAST(SUM(V.STATUS_GEO) AS FLOAT),
			  TOTAL_CANT   = CAST(COUNT(*) AS FLOAT),
			  
			  CANT_IMP =(
			  			SELECT 
							COUNT(DISTINCT VS.CODIGO_SAP)
						FROM V_FACTURACION  VS 
						WHERE 
							VS.TIPO_FACTURA LIKE 'ZF%' AND   
							YEAR(VS.FECHA)         =V.ANIO AND
							MONTH(VS.FECHA)        =V.MES  AND
							VS.USUARIO=V.USUARIO
			)
			FROM " . $vista . " V 
			WHERE ";
      /* mod por cesar arroyo 05-03-2022*/
      if ( $tipo_rep == 1 ) { //si es reporte por vendedor
        $sql .= " V.ID_DPTO  = 3 AND ";
      } else { //por televendedor
        $sql .= " V.ID_DPTO  = 12 AND ";
      }

      $sql .= "
			  V.OFICINA_VENTAS      = '" . $ofc . "' AND
			  V.MES                 = " . $mes . "   AND 
			  V.ANIO                = " . $anio . "  
			  
			GROUP BY
			  V.ID_USUARIO,
			  V.NOMBRES,
			  V.PANEL,
			  V.ANIO,
			  V.MES,
			  V.USUARIO ";
      //echo $sql;
      //return;
      //$q = GenerarArray($sql,'C');
      $exe_sql = mssql_query( $sql );
      $datos = array();

      while ( $r = mssql_fetch_array( $exe_sql ) ) {

        $datos[] = array(
          'CANT_C' => $r[ "CANT_C" ],
          'CANT_CLI' => $r[ "CANT_CLI" ],
          'CANT_GEO' => $r[ "CANT_GEO" ],
          'CANT_IMP' => $r[ "CANT_IMP" ],
          'CANT_P' => $r[ "CANT_P" ],
          'CANT_PRO' => $r[ "CANT_PRO" ],
          'CANT_V' => $r[ "CANT_V" ],
          'ID_USUARIO' => $r[ "ID_USUARIO" ],
          'NOMBRES' => utf8_encode( $r[ "NOMBRES" ] ),
          'PANEL' => $r[ "PANEL" ],
          'PRC_EFEC' => $r[ "PRC_EFEC" ],
          'PRC_VIS' => $r[ "PRC_VIS" ],
          'DIAS_HABILES' => $dias_habiles,
          'DIAS_HABILES_HOY' => $dias_habiles_hoy,
          'TOTAL_STATUS' => $r[ "TOTAL_STATUS" ],
          'TOTAL_CANT' => $r[ "TOTAL_CANT" ]
        );
      }

      echo json_encode( $datos );
    }
    break;
  case "obtenerZonasPorUsuarios":

    $sql = "SELECT DISTINCT 
				U.ID,
				O.ZONA_VENTAS
				FROM T_USUARIOS U 
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_VENDEDOR=U.CODIGO_SAP
				WHERE  U.OFICINA_VENTAS='2100' AND U.ESTADO='A'  AND U.ROLES_ID IN(14,12)";

    $exe = mssql_query( $sql );

    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {
      $datos[] = array(
        'id' => $r[ "ID" ],
        'zona_ventas' => $r[ "ZONA_VENTAS" ]
      );
    }

    echo json_encode( $datos );

    break;
}
?>