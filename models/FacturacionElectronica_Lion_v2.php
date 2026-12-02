<?php
include( 'funciones.php' );
include_once '../../DEMO/Funciones_v2.php';
session_start();
conectar();
switch ( $_POST[ 'op' ] ) { 
  case 'consulta_documentos':
    {
      if ( $_POST[ 'estado' ] == '0' ) {
        $filtro1 = "AND S.CODIGO IN(200,201)";
        $filtro2 = "";
      } else
      if ( $_POST[ 'estado' ] == '200' ) {
        $filtro1 = "AND S.CODIGO IN(200,201)";
        $filtro2 = "AND S.CODIGO = '" . $_POST[ 'estado' ] . "'";
      } else if ( $_POST[ 'estado' ] == '300' ) {
        $filtro1 = "AND S.CODIGO  IN(200,201)";
        $filtro2 = "  AND ISNULL(S.CODIGO,0)='0' ";
      }

      $sql = "SELECT 
                  R.RANGO,
                  R.PREFIJO AS RANGO_PREFIJO,
				  F.CLASE,
				  F.CLIENTE AS CODIGO_SAP,
				  F.FECHA,  
                  F.FECHA_HORA,
				  F.NUMERO,
				  CASE 
				  ---DISTRIBUIDORA MULTIDROGAS
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '26' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FA'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '25' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FE'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '27' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FI'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '23' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FO'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '80' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FU'		   
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '28' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FC'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '29' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FS'
				   ---DISTRIBUIDORA ROMA
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '50' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FA'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '70' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'LE'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '11' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FI'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '12' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FO'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '60' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FU'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '18' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CC'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '19' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CR'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '13' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BC'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '14' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BQ'
				   WHEN F.CLASE = 'DA' THEN 'NCR'
				   WHEN F.CLASE = 'NC' THEN 'NCC'
				   WHEN F.SOCIEDAD = '1000' AND F.CLASE = 'ND' THEN 'ND'
				   WHEN F.CLASE = 'DE' THEN 'DE'
				  END AS PREFIJO,
				  F.REFERENCIA,
				  F.SOCIEDAD,
				  F.TIPO,
				  F.USUARIO,
				  ISNULL(T.RAZON_COMERCIAL, T.NOMBRES) AS CLIENTE,
				  ISNULL(UPPER(ISNULL(T.EMAIL_FE,T.EMAIL)),'REPORTES@MULTIDROGAS.COM') AS EMAIL,
				  ISNULL(S.CODIGO,0) AS CODIGO,
				  ISNULL(S.MENSAJE,0) AS MENSAJE,
				  S.CONSECUTIVO,
				  ISNULL(S.CUFE,'') AS CUFE
				FROM V_DOCFI F 
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = F.CLIENTE
                INNER JOIN T_FE_RANGO_NUMERACION R ON R.ORGANIZACION = F.SOCIEDAD AND R.PREFIJO = CASE 
                ---DISTRIBUIDORA MULTIDROGAS
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '26' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FA'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '25' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FE'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '27' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FI'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '23' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FO'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '80' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FU'		   
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '28' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FC'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '29' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FS'
                 ---DISTRIBUIDORA ROMA
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '50' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FA'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '70' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'LE'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '11' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FI'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '12' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FO'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '60' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FU'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '18' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CC'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '19' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CR'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '13' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BC'
                 WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '14' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BQ'
                 WHEN F.CLASE = 'DA' THEN 'NCR'
                 WHEN F.CLASE = 'NC' THEN 'NCC'
                 WHEN F.SOCIEDAD = '1000' AND F.CLASE = 'ND' THEN 'ND'
                 WHEN F.CLASE = 'DE' THEN 'DE'
                END
				LEFT JOIN T_FE_RESPUESTAS_DIAN S ON S.NUMERO = F.NUMERO " . $filtro1 . " AND  S.SOCIEDAD = F.SOCIEDAD
				WHERE 
				  F.CLASE IN('" . $_POST[ 'tipo' ] . "') AND
				  F.SOCIEDAD = '" . $_POST[ 'org' ] . "' AND  
				  CAST(F.FECHA AS DATE) BETWEEN CAST('" . $_POST[ 'fhIni' ] . "' AS DATE) AND CAST('" . $_POST[ 'fhFin' ] . "' AS DATE)  " . $filtro2;
      if ( $_POST[ 'Prefijo' ] != '' ) {
        $sql .= " and CASE 
						  ---DISTRIBUIDORA MULTIDROGAS
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '26' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FA'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '25' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FE'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '27' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FI'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '23' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FO'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '80' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FU'		   
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '28' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FC'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '29' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FS'
						   ---DISTRIBUIDORA ROMA
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '50' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FA'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '70' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'LE'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '11' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FI'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '12' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FO'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '60' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FU'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '18' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CC'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '19' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CR'
						   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '13' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BC'
				           WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '14' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BQ'
						   WHEN F.CLASE = 'DA' THEN 'NCR'
						   WHEN F.CLASE = 'NC' THEN 'NCC'
						   WHEN F.SOCIEDAD = '1000' AND F.CLASE = 'ND' THEN 'ND'
						   WHEN F.CLASE = 'DE' THEN 'DE'
						  END = '" . $_POST[ 'Prefijo' ] . "'";
      }

      $sql .= "	ORDER BY
				  FECHA_HORA ASC";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break; 
 /*  case "I": //insertar en t_fe_respuestas_dian

    $tipo = trim( $_POST[ "tipo" ] );
    $numero = trim( $_POST[ "numero" ] );
    $codigo = $_POST[ "codigo" ];
    $mensaje = $_POST[ "mensaje" ];
    $cufe = trim( $_POST[ "cufe" ] );
    $consecutivo = $_POST[ "consecutivo" ];

    $id = 0;
comentado para ajustar luego en implemntacion LION
    $sp = mssql_init( 'P_FE_RESPUESTAS_DIAN_I' );
    mssql_bind( $sp, '@TIPO', $tipo, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@NUMERO', $numero, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@CODIGO', $codigo, SQLINT4, false, false );
    mssql_bind( $sp, '@MENSAJE', utf8_decode( $mensaje ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@CONSECUTIVO', $consecutivo, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@CUFE', $cufe, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@SOCIEDAD', $_SESSION[ "ses_NumOrg" ], SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );

    $r = mssql_execute( $sp );
    if ( $id > 0 ) {
      echo $id;
    } else {
      echo 0;
    }
    mssql_close();
    break;*/

      case "I": //insertar en t_fe_respuestas_dian

    $tipo = trim( $_POST[ "tipo" ] );
    $numero = trim( $_POST[ "numero" ] );
    $codigo = $_POST[ "codigo" ];
    $mensaje = $_POST[ "mensaje" ];
    $cufe = trim( $_POST[ "cufe" ] );
    $consecutivo = $_POST[ "consecutivo" ];

    $zipKey = isset( $_POST[ "zipKey" ] ) ? trim( (string)$_POST[ "zipKey" ] ) : '';
    $urlXml = isset( $_POST[ "urlXml" ] ) ? trim( (string)$_POST[ "urlXml" ] ) : '';
    $urlPdf = isset( $_POST[ "urlPdf" ] ) ? trim( (string)$_POST[ "urlPdf" ] ) : '';
    $qrStr = isset( $_POST[ "qrStr" ] ) ? trim( (string)$_POST[ "qrStr" ] ) : '';
    $testSetId = isset( $_POST[ "testSetId" ] ) ? trim( (string)$_POST[ "testSetId" ] ) : '';
    $responseJson = isset( $_POST[ "responseJson" ] ) ? (string)$_POST[ "responseJson" ] : '';

    $sociedad = $_SESSION[ "ses_NumOrg" ];

    $id = 0;

    $tipoSql = str_replace( "'", "''", $tipo );
    $numeroSql = str_replace( "'", "''", $numero );
    $mensajeSql = str_replace( "'", "''", utf8_decode( $mensaje ) );
    $consecutivoSql = str_replace( "'", "''", $consecutivo );
    $cufeSql = str_replace( "'", "''", $cufe );
    $sociedadSql = str_replace( "'", "''", $sociedad );
    $zipKeySql = str_replace( "'", "''", $zipKey );
    $urlXmlSql = str_replace( "'", "''", $urlXml );
    $urlPdfSql = str_replace( "'", "''", $urlPdf );
    $qrStrSql = str_replace( "'", "''", $qrStr );
    $testSetIdSql = str_replace( "'", "''", $testSetId );
    $responseJsonSql = str_replace( "'", "''", $responseJson );

    $sqlId = "SELECT TOP 1 ID
              FROM T_FE_RESPUESTAS_DIAN
              WHERE TIPO = '" . $tipoSql . "'
                AND NUMERO = '" . $numeroSql . "'
                AND SOCIEDAD = '" . $sociedadSql . "'
              ORDER BY ID DESC";

    $rsId = mssql_query( $sqlId );

    if ( $rsId && mssql_num_rows( $rsId ) > 0 ) {
      $rowId = mssql_fetch_assoc( $rsId );
      $id = intval( $rowId[ "ID" ] );

      $sqlU = "UPDATE T_FE_RESPUESTAS_DIAN SET
                  CODIGO = " . intval( $codigo ) . ",
                  MENSAJE = '" . $mensajeSql . "',
                  CONSECUTIVO = '" . $consecutivoSql . "',
                  CUFE = '" . $cufeSql . "',
                  ZIPKEY = '" . $zipKeySql . "',
                  URL_XML = '" . $urlXmlSql . "',
                  URL_PDF = '" . $urlPdfSql . "',
                  QRSTR = '" . $qrStrSql . "',
                  TESTSETID = '" . $testSetIdSql . "',
                  RESPONSE_JSON = '" . $responseJsonSql . "'
               WHERE ID = " . $id;

      $r = mssql_query( $sqlU );
      if ( $r ) {
        echo $id;
      } else {
        echo 0;
      }
      mssql_close();
    } else {
      $sqlI = "INSERT INTO T_FE_RESPUESTAS_DIAN
                (TIPO, NUMERO, CODIGO, MENSAJE, CONSECUTIVO, CUFE, SOCIEDAD, ZIPKEY, URL_XML, URL_PDF, QRSTR, TESTSETID, RESPONSE_JSON)
               VALUES
                ('" . $tipoSql . "',
                 '" . $numeroSql . "',
                 " . intval( $codigo ) . ",
                 '" . $mensajeSql . "',
                 '" . $consecutivoSql . "',
                 '" . $cufeSql . "',
                 '" . $sociedadSql . "',
                 '" . $zipKeySql . "',
                 '" . $urlXmlSql . "',
                 '" . $urlPdfSql . "',
                 '" . $qrStrSql . "',
                 '" . $testSetIdSql . "',
                 '" . $responseJsonSql . "')";

      $r = mssql_query( $sqlI );
      if ( $r ) {
        $rsNew = mssql_query( "SELECT CAST(SCOPE_IDENTITY() AS INT) AS ID" );
        if ( $rsNew && mssql_num_rows( $rsNew ) > 0 ) {
          $rowNew = mssql_fetch_assoc( $rsNew );
          $id = intval( $rowNew[ "ID" ] );
        }
        echo ( $id > 0 ) ? $id : 0;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;  

  case "V_DOC":
    $doc = $_POST[ "doc" ];
    $ref = $_POST[ "ref" ];

    $sql = "	SELECT 
				          NUMERO 
						FROM T_FE_RESPUESTAS_DIAN 
						WHERE 
						  NUMERO = '" . $doc . "' AND 
						  CODIGO = 200 AND 
						  SUBSTRING(CONSECUTIVO,3,11) = '" . $ref . "'";
    $query = GenerarArray( $sql, '' );
    echo json_encode( $query );
    break;
  case 'status_documentos':
    {
      $doc = trim( $_POST[ 'doc' ] );
      $org = isset( $_POST[ 'org' ] ) ? trim( $_POST[ 'org' ] ) : trim( $_SESSION[ "ses_NumOrg" ] );
      $consecutivo = isset( $_POST[ 'consecutivo' ] ) ? trim( $_POST[ 'consecutivo' ] ) : '';
      $docSql = str_replace( "'", "''", $doc );
      $orgSql = str_replace( "'", "''", $org );
      $consecutivoSql = str_replace( "'", "''", $consecutivo );

      $sql = " SELECT 
			  R.NUMERO,
			  R.CODIGO,
			  R.MENSAJE,
			  R.FECHA,
			  R.TIPO,
			  R.CUFE,
			  R.CONSECUTIVO,
			  R.URL_XML,
			  R.URL_PDF
			FROM T_FE_RESPUESTAS_DIAN R 
			WHERE 
			  R.NUMERO = '{$docSql}' 
			  AND R.SOCIEDAD = '{$orgSql}' 
			  AND R.CONSECUTIVO = '{$consecutivoSql}'";
      $q = GenerarArray( $sql, '' );
      echo json_encode( $q );
    }
    break;
  case 's_detalle_factura':
    {
      $sql = "SELECT 
		   P.POSICION_FACTURA,
		   P.CODIGO_MATERIAL,
		   ISNULL(M.DESCRIPCION2,M.DESCRIPCION) AS DESCRIPCION,
		   P.VALOR_UNITARIO,
		   P.VALOR_DESCUENTO,
		   P.VALOR_NETO,
		   P.NUMERO_FACTURA,
		   FECHA = (SELECT TOP 1 CAST(F.FECHA_HORA AS DATE) FROM T_PEDIDOS_FACTURA  F WHERE F.NUMERO_FACTURA  = P.NUMERO_FACTURA )
		 FROM T_PEDIDOS_FACTURA_DETALLE P 
		 INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL = P.CODIGO_MATERIAL
		 WHERE 
		   P.NUMERO_FACTURA ='" . $_POST[ 'num' ] . "'";
      $q = GenerarArray( $sql, '' );
      echo json_encode( $q );
    }
    break;
  case 'd_detalle_factura':
    {
      $sql = "delete from t_pedidos_factura_detalle where 
          posicion_factura = '" . $_POST[ 'pos' ] . "' and  
		  codigo_material  = '" . $_POST[ 'cod' ] . "' and 
		  numero_factura   = '" . $_POST[ 'num' ] . "';";
      if ( mssql_query( $sql ) ) {
        echo 1;
      } else {
        echo 0;
      }
    }
    break;
  case 'u_fecha_factura':
    {
      if ( $_POST[ 'tipo' ] == 'NC' ) {
		  $sql = "update T_DOCFI set 
		  			fecha_hora = '" . $_POST[ 'fecha' ] . "'  
				  where 
					numero_documento = '" . $_POST[ 'numero' ] . "' and 
					sociedad = '" . $_SESSION[ "ses_NumOrg" ] . "'";
      } else {
          $sql = "update  t_pedidos_factura set 
					fecha_hora = '" . $_POST[ 'fecha' ] . "'
				  where 
				    numero_factura='" . $_POST[ 'numero' ] . "';";
      }
      if ( mssql_query( $sql ) ) {
        echo 1;
      } else {
        echo 0;
      }
    }
    break;
  case 's_nota_credito':
    {
      $sql = "select 
					SOCIEDAD,
					NUMERO_DOCUMENTO,
					CAST(FECHA_HORA AS DATE) AS FECHA_HORA
				from T_DOCFI  
				where 
					NUMERO_DOCUMENTO = '" . $_POST[ 'num' ] . "' AND 
					SOCIEDAD = '" . $_SESSION[ "ses_NumOrg" ] . "'";
      $q = GenerarArray( $sql, '' );
      echo json_encode( $q );
    }
    break;
  case 'get_config_lyon':
    {
      header('Content-Type: application/json; charset=utf-8');
      $sociedad = isset($_POST['sociedad']) ? trim((string)$_POST['sociedad']) : '';
      if ($sociedad === '') {
        $sociedad = isset($_SESSION['ses_NumOrg']) ? trim((string)$_SESSION['ses_NumOrg']) : '';
      }
      $config = null;
      if ($sociedad !== '') {
        $sql = "SELECT TOP 1 token, testsetid, url_base, nit_emisor FROM T_FE_CONFIG WHERE organizacion = '" . str_replace("'", "''", $sociedad) . "'";
        $q = mssql_query($sql);
        if ($q && ($row = mssql_fetch_assoc($q))) {
          $config = [
            'token'      => isset($row['token'])      ? trim((string)$row['token'])      : '',
            'testsetid'  => isset($row['testsetid'])  ? trim((string)$row['testsetid'])  : '',
            'url_base'   => isset($row['url_base'])   ? trim((string)$row['url_base'])   : '',
            'nit_emisor' => isset($row['nit_emisor']) ? trim((string)$row['nit_emisor']) : '',
          ];
        }
      }
      echo json_encode([
        'success'    => !empty($config),
        'token'      => $config ? $config['token']      : '',
        'url_base'   => $config ? $config['url_base']   : '',
        'testsetid'  => $config ? $config['testsetid']  : '',
        'nit_emisor' => $config ? $config['nit_emisor'] : '',
      ]);
    }
    break;
}
?>