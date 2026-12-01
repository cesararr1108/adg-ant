<?php
session_start();
include( "funciones.php" );
conectar();
switch ( trim( $_POST[ "op" ] ) ) {
  case 'D_DES':
    { //inserto el log de eliminacion 
      $salDes = mssql_query( "
	  INSERT INTO T_DESCUENTOS_ADG_HISTORIA(
	      CODIGO_MATERIAL,
		  TIPO_DESCUENTO,
		  DESCUENTO,
		  FECHA_INICIAL,
		  FECHA_FINAL,
		  CLASE_PEDIDO,
		  LISTA,
		  FECHA_CREACION,
		  USUARIO_CREACION,
		  OFICINA_VENTAS,
		  ORGANIZACION_VENTAS,
		  CODIGO_SAP,
		  USUARIO_ELIMINACION
	  )
	  SELECT 
	  	  CODIGO_MATERIAL,
		  TIPO_DESCUENTO,
		  DESCUENTO,
		  FECHA_INICIAL,
		  FECHA_FINAL,
		  CLASE_PEDIDO,
		  LISTA,
		  FECHA_CREACION,
		  USUARIO_CREACION,
		  OFICINA_VENTAS,
		  ORGANIZACION_VENTAS,
		  CODIGO_SAP,
		  '" . $_SESSION[ "ses_Login" ] . "'
	  FROM T_DESCUENTOS_ADG WHERE ID = '" . $_POST[ 'id' ] . "'" );

      $sql = "DELETE FROM T_DESCUENTOS_ADG WHERE ID = '" . $_POST[ 'id' ] . "'";
      if ( mssql_query( $sql ) ) {
        echo 1;

      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'S_DES':
    {
      $fhini = Formato_Fecha_A_M_D( $_POST[ "fhini" ] );
      $fhfin = Formato_Fecha_A_M_D( $_POST[ "fhfin" ] );
      $ofi = $_POST[ "oficina" ];
      $org = $_POST[ "org" ];

      $sp = mssql_init( 'P_DESCUENTOS_ADG_S' );
      mssql_bind( $sp, '@FECHA_INI', $fhini, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@FECHA_FIN', $fhfin, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA', $ofi, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORG', $org, SQLVARCHAR, false, false );
      $res = mssql_execute( $sp );
      echo json_encode( GenerarArray( $res, 'SP' ) );
      mssql_close();
    }
    break;
  case 'I_DES':
    $cod = $_POST[ "codigo" ];
    $descArr = isset($_POST['descArr']) ? $_POST['descArr'] : array();
    $tipo = $_POST[ "tipo" ];
    $des = $_POST[ "desc" ];
    $clase = $_POST[ "clase" ];
    $lista = $_POST[ "lista" ];
    $ofi = $_POST[ "oficina" ];
    $org = $_POST[ "org" ];
    $centro = $_POST[ "centro" ];
    $reg = $_POST[ "registro" ];
    $fhini = Formato_Fecha_A_M_D( $_POST[ "fhini" ] );
    $fhfin = Formato_Fecha_A_M_D( $_POST[ "fhfin" ] );
    $CodigoSAP = $_POST[ "CodigoSAP" ];
    $grupo = $_POST[ "grupo" ];
    if ( $org == '' ) {
      $org = $_SESSION[ "ses_NumOrg" ];
    }
    if ( $ofi == '2000' || $ofi == '1000' ) {
      $ofi = '*';
    }

    if ( $CodigoSAP == '' ) {
      $CodigoSAP = '*';
    }

    if ( $grupo == '' ) {
      $grupo = '*';
    }

    $resp = 0;
    if ( $cod != '' ) {
      $sp = mssql_init( 'P_DESCUENTOS_ADG_I' );
      mssql_bind( $sp, '@CODIGO', $cod, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TIPO', $tipo, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@DESCUENTO', $des, SQLINT4, false, false );
      mssql_bind( $sp, '@FECHAINI', $fhini, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@FECHAFIN', $fhfin, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CLASE_PED', $clase, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LISTA', $lista, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA', $ofi, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORGANIZACION', $org, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CENTRO', $centro, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@USUARIO', utf8_decode( $_SESSION[ 'ses_Login' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CODIGO_SAP', $CodigoSAP, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@GRUPO1', $grupo, SQLVARCHAR, false, false );
      if ( mssql_execute( $sp ) ) {
        $resp = $resp + 0;
      } else {
        $resp = $resp + 1;
      }
    }

    if ( count( $descArr ) > 0 ) {
      foreach ( $descArr as $material ) {
          $sp = mssql_init( 'P_DESCUENTOS_ADG_I' );
          mssql_bind( $sp, '@CODIGO', $material['codigo'], SQLVARCHAR, false, false );
          mssql_bind( $sp, '@TIPO', $tipo, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@DESCUENTO', $material['pcj'], SQLINT4, false, false );
          mssql_bind( $sp, '@FECHAINI', $fhini, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@FECHAFIN', $fhfin, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@CLASE_PED', $clase, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@LISTA', $lista, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@OFICINA', $ofi, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@ORGANIZACION', $org, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@CENTRO', $centro, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@USUARIO', utf8_decode( $_SESSION[ 'ses_Login' ] ), SQLVARCHAR, false, false );
          mssql_bind( $sp, '@CODIGO_SAP', $CodigoSAP, SQLVARCHAR, false, false );
          mssql_bind( $sp, '@GRUPO1', $grupo, SQLVARCHAR, false, false );
          if ( mssql_execute( $sp ) ) {
            $resp = $resp + 0;
          } else {
            $resp = $resp + 1;
          }        
      }
    }
    echo $resp;
    mssql_close();

    break;
  case 'S_CLIENTE':
    {
      $sql = "select
		          t.codigo_sap+' - '+t.nombres+' - '+t.razon_comercial as value, 
				  t.codigo_sap,
				  t.nombres,
				  t.razon_comercial
				from t_terceros t 
				inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap 
				where
				  o.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "' and 
				  o.canal_distribucion = 10";
      /* $sql = "SELECT
                T.CODIGO_SAP+' - '+T.NOMBRES+' - '+T.RAZON_COMERCIAL AS value, 
      		  T.CODIGO_SAP,
      		  T.NOMBRES,
      		  T.RAZON_COMERCIAL
      		FROM T_TERCEROS T 
      		INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP 
      		WHERE
      		  O.ORGANIZACION_VENTAS = '" . $_SESSION[ 'ses_NumOrg' ] . "' AND 
      		  O.CANAL_DISTRIBUCION = 10  " . palabras_terceros( utf8_decode( $_POST[ "term" ] ), 't' );*/
      echo json_encode( GenerarArray( $sql, "" ) );
      mssql_close();
    }
    break;
  case "S_MATERIAL":

    $material = trim( $_POST[ "term" ] );

    $sql = mssql_query( "
				SELECT 
				 M.CODIGO_MATERIAL ,
				 M.DESCRIPCION ,
				 T.NOMBRES AS LAB
				FROM T_MATERIALES M 
				LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP=M.CODIGO_SAP
				WHERE M.CODIGO_SAP+M.DESCRIPCION+M.CODIGO_MATERIAL+T.NOMBRES LIKE '%" . $material . "%'
		" );

    $datos = array();


    while ( $r = mssql_fetch_array( $sql ) ) {
      $datos[] = array(
        'value' => $r[ "CODIGO_MATERIAL" ] . ' ' . utf8_encode( $r[ "DESCRIPCION" ] ) . ' ' . utf8_encode( $r[ "LAB" ] ),
        'codigo_material' => $r[ "CODIGO_MATERIAL" ],
        'descripcion' => utf8_encode( $r[ "DESCRIPCION" ] )
      );
    }

    echo json_encode( $datos );

    break;

  case "S_TERCEROS":
    $tercero = trim( $_POST[ "term" ] );

    $sql = mssql_query( "
				SELECT 
				 T.CODIGO_SAP ,
				 T.NOMBRES ,
				 T.NIT
				FROM T_TERCEROS T
				WHERE T.CODIGO_SAP+T.NOMBRES+T.NIT LIKE '%" . $tercero . "%'
		" );

    $datos = array();


    while ( $r = mssql_fetch_array( $sql ) ) {
      $datos[] = array(
        'value' => $r[ "CODIGO_SAP" ] . ' ' . utf8_encode( $r[ "NOMBRES" ] ),
        'codigo_sap' => $r[ "CODIGO_SAP" ],
        'nombres' => utf8_encode( $r[ "NOMBRES" ] )
      );
    }

    echo json_encode( $datos );
    break;
  case "S_HISTORIAL":

    $cliente = $_POST[ "cliente" ];
    $material = $_POST[ "material" ];
    $fecha_inicial = Formato_Fecha_M_D_A( $_POST[ "fecha_inicial" ] );
    $fecha_final = Formato_Fecha_M_D_A( $_POST[ "fecha_final" ] );
    $oficina = $_POST[ "oficina" ];
    $calse_pedido = $_POST[ "calse_pedido" ];
    $material = $_POST[ "material" ];

    $sql = "
				SELECT 
				D.*,
				M.DESCRIPCION,
				T.NOMBRES AS LAB,
				CASE WHEN D.CODIGO_SAP='*' THEN 'TODOS' ELSE T.CODIGO_SAP+'-'+T.NOMBRES END AS cliente
				,D.USUARIO_ELIMINACION
				,D.FECHA_ELIMINACION
				FROM T_DESCUENTOS_ADG_HISTORIA D 
				INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL=D.CODIGO_MATERIAL 
				LEFT  JOIN T_TERCEROS T ON T.CODIGO_SAP=M.CODIGO_SAP
				LEFT  JOIN T_TERCEROS C ON C.CODIGO_SAP=D.CODIGO_SAP				
				WHERE
                D.ORGANIZACION_VENTAS = '" . $_SESSION[ 'ses_NumOrg' ] . "' AND 
                D.FECHA_CREACION BETWEEN CAST('" . $fecha_inicial . "' AS DATE) AND DATEADD(DAY,1, CAST('" . $fecha_final . "' AS DATE))
		";

    if ( $oficina != '2000' && $oficina != '1000' ) {
      $sql .= " AND D.OFICINA_VENTAS='" . $oficina . "'";
    }

    if ( $cliente != '' ) {
      $sql .= " AND D.CODIGO_SAP='" . $cliente . "'";
    }

    if ( $calse_pedido != '' ) {
      $sql .= " AND D.CLASE_PEDIDO='" . $calse_pedido . "'";
    }

    if ( $material != '' ) {
      $sql .= " AND D.CODIGO_MATERIAL='" . $material . "'";
    }
    //echo  $sql;
    $exe = mssql_query( $sql );

    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {

      $datos[] = array(
        'codigo_material' => utf8_encode( $r[ "CODIGO_MATERIAL" ] ),
        'material' => utf8_encode( $r[ "DESCRIPCION" ] ),
        'lab' => utf8_encode( $r[ "LAB" ] ),
        'descuento' => $r[ "DESCUENTO" ],
        'tipo_descuento' => $r[ "TIPO_DESCUENTO" ],
        'clase_pedido' => $r[ "CLASE_PEDIDO" ],
        'fecha_inicio' => $r[ "FECHA_INICIAL" ],
        'fecha_final' => $r[ "FECHA_FINAL" ],
        'oficina_ventas' => $r[ "OFICINA_VENTAS" ],
        'lista' => $r[ "LISTA" ],
        'usuario_creacion' => utf8_encode( $r[ "USUARIO_CREACION" ] ),
        'cliente' => utf8_encode( $r[ "cliente" ] ),
        'usuario_eliminacion' => utf8_encode( $r[ "USUARIO_ELIMINACION" ] ),
        'fecha_eliminacion' => $r[ "FECHA_ELIMINACION" ]
      );
    }

    echo json_encode( $datos );
    break;
  case "validacion_descuentos":
    $codigo_material = $_POST[ "codigo_material" ];
    $codigo_sap = $_POST[ "codigo_sap" ];
    $tipo_dto = $_POST[ "tipo_dto" ];
    $clase_pedido = $_POST[ "clase_pedido" ];
    $lista = $_POST[ "lista" ];
    $oficina = $_POST[ "oficina" ];
    $fecha_ini = $_POST[ "fecha_ini" ];
    $fecha_fin = $_POST[ "fecha_fin" ];
    break;
  case "S_GRUPOS_CLIENTES":
    $sql = "select * from T_TERCEROS_GRUPOS1";
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();
    break;
  case "VERIFICAR_MATERIAL":
    $sql = "select 
			 codigo_material
			from t_materiales
			where 
			 codigo_material = '" . $_POST[ 'codigo' ] . "' and
			 tipo_material not in ('ZFAB', 'ZFAM', 'ZOBS', 'ZKIT')";
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();
    break;

}
?>