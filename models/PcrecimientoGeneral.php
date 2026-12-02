<?php
session_start();
require_once( 'funciones.php' );
$conn = conectar();

// =====================================================
// Helper: escapa texto para SQL Server
// (la extensión mssql de PHP 5.4 no tiene consultas parametrizadas)
// =====================================================
function sqlTexto($valor)
{
    return "'" . str_replace("'", "''", trim($valor)) . "'";
}

switch ( $_POST[ "op" ] ) {
  case "elimina_plan":
    {
      $org = $_SESSION[ "ses_NumOrg" ];
      $idplan = $_POST[ "codigo" ];
      $sp = mssql_init( 'P_PLAN_CRECIMIENTO_ENC_D' );
      mssql_bind( $sp, '@ORGANIZACION', $org, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ID_PLAN', $idplan, SQLINT4, true, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
        $datos = array( 'Id' => $idplan,
          'Tipo' => 'success',
          'Msj' => 'Plan de crecimiento eliminado con exito.' );
      } else {
        $datos = array( 'Id' => 0,
          'Tipo' => 'error',
          'Msj' => 'No fue posible eliminar el plan de crecimiento' );
      }
      echo json_encode( $datos );

    }
    break;
  case "guardar_plan":
    {

      $grp = $_POST[ "Grupos" ];
      $det = json_decode( $_POST[ "Detalle" ], true ); //OBJETO CLIENTES
      $mat = json_decode( $_POST[ "materiales" ], true ); //OBJETO MATERIALES
      $cod = $_POST[ "codigo" ];
      $mini = $_POST[ "mesIni" ];
      $mfin = $_POST[ "mesFin" ];
      $anio = date( 'Y' );
      $idplan = 0;


      $org = $_SESSION[ "ses_NumOrg" ];
      //ENCABEZADO
      $sp = mssql_init( 'P_PLAN_CRECIMIENTO_ENC_I' );
      mssql_bind( $sp, '@CODIGO_SAP', $cod, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@MES_INI', $mini, SQLINT4, false, false );
      mssql_bind( $sp, '@MES_FIN', $mfin, SQLINT4, false, false );
      mssql_bind( $sp, '@ANO', $anio, SQLINT4, false, false );
      mssql_bind( $sp, '@ANO', $anio, SQLINT4, false, false );
      mssql_bind( $sp, '@ORGANIZACION', $org, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ID_PLAN', $idplan, SQLINT4, true, false );
      $r = mssql_execute( $sp );
      //DETALLE	  
      if ( $idplan > 0 ) {
        $sql1 = '';
        for ( $i = 0; $i <= count( $det ) - 1; $i++ ) {
          $sql1 .= "INSERT INTO T_PLANES_CRECIMIENTOS_DET (ID_PLAN,CODIGO_SAP_LAB,OFICINA,CODIGO_SAP,MONTO1,MONTO2,MONTO3,MONTO4,PCJ1,PCJ2,PCJ3,PCJ4)VALUES(
						   '" . $idplan . "',
						   '" . $cod . "',
						   '" . $det[ $i ][ 'OFICINA' ] . "',
						   '" . $det[ $i ][ 'CLIENTE' ] . "',
						   '" . $det[ $i ][ 'MONTO1' ] . "',
						   '" . $det[ $i ][ 'MONTO2' ] . "',
						   '" . $det[ $i ][ 'MONTO3' ] . "',
						   '" . $det[ $i ][ 'MONTO4' ] . "',
						   '" . $det[ $i ][ 'PCJ1' ] . "',
						   '" . $det[ $i ][ 'PCJ2' ] . "',
						   '" . $det[ $i ][ 'PCJ3' ] . "',
						   '" . $det[ $i ][ 'PCJ4' ] . "'
						  );";
        }
        //  print_r($det);
        //GRUPOS		   
        if ( mssql_query( $sql1 ) ) {
          $sql2 = '';
          for ( $i = 0; $i <= count( $grp ) - 1; $i++ ) {
            $sql2 .= "INSERT INTO T_PLANES_CRECIMIENTOS_GRU (ID_PLAN,GRUPO_ARTICULOS)VALUES('" . $idplan . "','" . $grp[ $i ] . "')";
          }
          if ( mssql_query( $sql2 ) ) {
            if ( count( $mat ) > 0 ) {
              $sql3 = '';
              for ( $i = 0; $i <= count( $mat ) - 1; $i++ ) {
                $sql3 .= "INSERT INTO T_PLANES_CRECIMIENTOS_MAT (ID_PLAN,CODIGO_MATERIAL)VALUES('" . $idplan . "','" . $mat[ $i ][ 'MATERIAL' ] . "');";
              }

              if ( mssql_query( $sql3 ) ) {
                $datos = array( 'Id' => $idplan,
                  'Tipo' => 'success',
                  'Msj' => 'Plan de crecimiento creado con exito.' );
              }
            } else {
              $datos = array( 'Id' => $idplan,
                'Tipo' => 'success',
                'Msj' => 'Plan de crecimiento creado con exito.' );
            }

          } else {
            $datos = array( 'Id' => 0,
              'Tipo' => 'error',
              'Msj' => 'No fue posible insertar los grupos de acticulos' );
          }
        } else {
          $datos = array( 'Id' => 0,
            'Tipo' => 'error',
            'Msj' => 'No fue posible insertar el detalle' );
        }
      } else {
        $datos = array( 'Id' => 0,
          'Tipo' => 'error',
          'Msj' => 'No fue posible insertar el encabezado' );
      }

      echo json_encode( $datos );

    }
    break;
  case "cargar_planes":
    {
  
      $sql = "SELECT DISTINCT 
					P.ID_PLAN,
					P.CODIGO_SAP_LAB, 
					T.NOMBRES,
					P.ORGANIZACION,
					P.MES_INI,
					P.MES_FIN,
					P.ANO
				FROM 
					T_PLANES_CRECIMIENTOS_ENC P 
				INNER JOIN 
					T_TERCEROS T ON T.CODIGO_SAP = P.CODIGO_SAP_LAB
				WHERE 
				   ISNULL(P.LIQUIDADO,0) = " . $_POST[ 'estado' ] . " AND 
				   P.ANO = '" . $_POST[ 'anio' ] . "' AND
				   P.ORGANIZACION = '" . $_SESSION[ "ses_NumOrg" ] . "'";
      if ( $_SESSION[ "ses_RolesId" ] == 11 || $_SESSION[ "ses_RolesId" ] == 9 ) {
        //Ajuste realizado para transferencistas
        $sql .= " AND P.CODIGO_SAP_LAB IN (select 
											  codigo_sap
											from t_terceros
											where nit like '%' +
												  (
													select nit
													from T_TERCEROS 
													where codigo_sap = '" . $_SESSION[ "ses_CodSap" ] . "'
												  ) + '%'

										  ) ";

      }
      $sql .= "	ORDER BY
				   P.CODIGO_SAP_LAB";
      $Query = GenerarArray( $sql, "C" );
      echo json_encode( $Query );

    }
    break;
  case "cargar_grupos":
    {
      $sql = "SELECT GRUPO_ARTICULO, DESCRIPCION1 FROM T_GRUPOS_ARTICULOS";
      $Query = GenerarArray( $sql, "C" );
      echo json_encode( $Query );
    }
    break;
  case "cargar_ven":
    $codigo_sap = $_POST[ "cod_sap" ];
    $sql = "SELECT * FROM T_USUARIOS WHERE CODIGO_SAP='" . $codigo_sap . "'";
    $Query = GenerarArray( $sql, "C" );
    echo json_encode( $Query );
    break;
  case "cargar_proveedor":
    {
      $codigo = $_POST[ "codigo" ];
      $sql = "SELECT T.CODIGO_SAP, T.NOMBRES FROM T_TERCEROS T WHERE T.CODIGO_SAP ='" . $codigo . "'";
      $Query = GenerarArray( $sql, "C" );
      echo json_encode( $Query );
    }
    break;
  case "cargar_datos":
  /*
    $mini = $_POST[ "mesIni" ];
    $mfin = $_POST[ "mesFin" ];
    $anio = $_POST[ "ano" ];
    $org = $_SESSION[ "ses_NumOrg" ];
    $idplan = $_POST[ 'plan_crecimiento' ];
    $idRol = $_POST[ "rol" ];
    $codigo = $_POST[ "codigo_sap" ];

    $sp = mssql_init( 'P_CONSULTAR_PLANES_CRECIMIENTOS' );
    mssql_bind( $sp, '@MES_INI', $mini, SQLINT4, false, false );
    mssql_bind( $sp, '@MES_FIN', $mfin, SQLINT4, false, false );
    mssql_bind( $sp, '@ID_PLAN', $idplan, SQLINT4, false, false );
    mssql_bind( $sp, '@ANIO', $anio, SQLINT4, false, false );
    mssql_bind( $sp, '@ORG', $org, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ID_ROL', $idRol, SQLINT4, false, false );
    mssql_bind( $sp, '@CODIGO', $codigo, SQLVARCHAR, false, false );
    $r = mssql_execute( $sp );
    echo json_encode( GenerarArray( $r, 'SP' ) );
    mssql_close();*/
  // =====================================================
    // 1. Parámetros (los numéricos se fuerzan a entero)
    // =====================================================
    $mesIni = (int) $_POST["mesIni"];
    $mesFin = (int) $_POST["mesFin"];
    $anio   = (int) $_POST["ano"];
    $idPlan = (int) $_POST["plan_crecimiento"];
    $idRol  = (int) $_POST["rol"];
    $org    = sqlTexto($_SESSION["ses_NumOrg"]);
    $codigo = sqlTexto($_POST["codigo_sap"]);
    $condicionTransferencista ='';


    // Rango de fechas: desde el día 1 de mesIni hasta antes del día 1 del mes siguiente a mesFin
    // (mktime maneja solo el caso diciembre -> enero del año siguiente)
    $fechaIni = date('Ymd', mktime(0, 0, 0, $mesIni, 1, $anio));
    $fechaFin = date('Ymd', mktime(0, 0, 0, $mesFin + 1, 1, $anio));

    // =====================================================
    // 2. Filtro según rol
    // =====================================================
    $filtroRol = '';
    if ($idRol == 12) {        // Televendedor
        $filtroRol = "WHERE P.CODIGO_TELEVENDEDOR = $codigo";
    } elseif ($idRol == 14) {  // Vendedor
        $filtroRol = "WHERE P.CODIGO_VENDEDOR = $codigo";
    }
    // si es transferenciasta interna o externa 
    if($idRol==120 || $idRol==11){
      $condicionTransferencista =" AND C.CODIGO_SAP_LAB IN(
          SELECT 
            T.CODIGO_SAP 
          FROM T_TERCEROS  T  WITH (NOLOCK)
          WHERE T.NIT  LIKE '".$_SESSION["ses_NitPro"]."%'
      ) ";
     
    }

    // =====================================================
    // 3. Consulta
    // =====================================================
    $sql = "
    WITH VENTAS AS (
        -- Compras del cliente en los grupos del plan, excluyendo materiales del plan
        SELECT
            V.CODIGO_SAP,
            SUM(V.P_NETO) AS P_NETO
        FROM V_FACTURACION V
        INNER JOIN T_PLANES_CRECIMIENTOS_GRU G
            ON  G.GRUPO_ARTICULOS = V.GRUPO_ARTICULOS
            AND G.ID_PLAN = $idPlan
        WHERE V.FECHA_FIN >= '$fechaIni'
          AND V.FECHA_FIN <  '$fechaFin'
          AND V.ORGANIZACION_VENTAS = $org
          
          AND NOT EXISTS (
                SELECT 1
                FROM T_PLANES_CRECIMIENTOS_MAT M
                WHERE M.ID_PLAN = $idPlan
                  AND M.CODIGO_MATERIAL = V.CODIGO_MATERIAL
          )
        GROUP BY V.CODIGO_SAP
    ),
    PLANES AS (
        -- Datos del plan por cliente
        SELECT DISTINCT
            T.CODIGO_SAP,
            ISNULL(T.RAZON_COMERCIAL, T.NOMBRES)   AS CLIENTE,
            C.MONTO1, C.MONTO2, C.MONTO3, C.MONTO4,
            C.PCJ1,   C.PCJ2,   C.PCJ3,   C.PCJ4,
            T2.OFICINA_VENTAS,
            O.DESCRIPCION                          AS OFICINA_NOMBRE,
            T2.CODIGO_TELEVENDEDOR,
            ISNULL(TL.NOMBRES, TL.RAZON_COMERCIAL) AS TELEVENDEDOR,
            T2.CODIGO_VENDEDOR,
            C.CODIGO_SAP_LAB,
            C.ID,
            ISNULL(C.NUMERO_NOTA, 0)               AS NUMERO_NOTA
        FROM T_PLANES_CRECIMIENTOS_DET C
        INNER JOIN T_TERCEROS T WITH (NOLOCK)
            ON T.CODIGO_SAP = C.CODIGO_SAP
        INNER JOIN T_TERCEROS_ORGANIZACION T2 WITH (NOLOCK)
            ON  T2.CODIGO_SAP = T.CODIGO_SAP
            AND T2.ORGANIZACION_VENTAS = $org
            AND T2.CANAL_DISTRIBUCION = '10'
        LEFT JOIN T_OFICINAS_VENTAS O ON O.OFICINA_VENTAS = T2.OFICINA_VENTAS
        LEFT JOIN T_TERCEROS TL       ON TL.CODIGO_SAP    = T2.CODIGO_TELEVENDEDOR
        WHERE C.ID_PLAN = $idPlan
         $condicionTransferencista 
    )
    SELECT
        P.CODIGO_SAP,
        P.CLIENTE,
        P.MONTO1, P.MONTO2, P.MONTO3, P.MONTO4,
        P.PCJ1,   P.PCJ2,   P.PCJ3,   P.PCJ4,
        P.OFICINA_VENTAS,
        P.OFICINA_NOMBRE,
        P.TELEVENDEDOR,
        P.CODIGO_SAP_LAB,
        P.ID,
        P.NUMERO_NOTA,
        ISNULL(V.P_NETO, 0) AS COMPRAS
    FROM PLANES P
    LEFT JOIN VENTAS V ON V.CODIGO_SAP = P.CODIGO_SAP
    $filtroRol
    ";
   

    // =====================================================
    // 4. Ejecutar y devolver JSON
    // =====================================================
    $datos = GenerarArray($sql, '');
    echo json_encode($datos);


    break;
  case "editar":
    $sql = "UPDATE T_PLANES_CRECIMIENTOS_DET SET 
	          CODIGO_SAP = '" . $_POST[ "cod_sap" ] . "',
			  MONTO1     = '" . $_POST[ "cop1" ] . "',
			  MONTO2     = '" . $_POST[ "cop2" ] . "',
			  MONTO3     = '" . $_POST[ "cop3" ] . "',
			  MONTO4     = '" . $_POST[ "cop4" ] . "',
			  PCJ1       = '" . $_POST[ "nt1" ] . "',
			  PCJ2       = '" . $_POST[ "nt2" ] . "',
			  PCJ3       = '" . $_POST[ "nt3" ] . "',
			  PCJ4       = '" . $_POST[ "nt4" ] . "'
			WHERE 
			  ID = '" . $_POST[ "id" ] . "' ";
    $result = mssql_query( $sql );
    if ( $result ) {
      $datos = array( 'Id' => $_POST[ "id" ],
        'Tipo' => 'success',
        'Msj' => 'Plan de crecimiento actualizado con exito.' );
    } else {
      $datos = array( 'Id' => 0,
        'Tipo' => 'error',
        'Msj' => 'No fue posible actualizar el plan de crecimiento' );
    }
    echo json_encode( $datos );
    break;
  case "eliminar":
    $sql = "DELETE FROM T_PLANES_CRECIMIENTOS_DET WHERE ID='" . $_POST[ "id" ] . "' ";
    $result = mssql_query( $sql );
    if ( $result ) {
      $datos = array( 'Id' => $_POST[ "id" ],
        'Tipo' => 'success',
        'Msj' => 'Plan de crecimiento eliminado con exito.' );
    } else {
      $datos = array( 'Id' => 0,
        'Tipo' => 'error',
        'Msj' => 'No fue posible eliminado el plan de crecimiento' );
    }
    echo json_encode( $datos );
    break;
  case "cliente":
    $sql = " SELECT 
				            T.CODIGO_SAP,
							ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE,
							V.NOMBRES AS TELEVENDEDOR
						 FROM T_TERCEROS T
						 INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP
						 INNER JOIN T_TERCEROS V ON V.CODIGO_SAP=T2.CODIGO_TELEVENDEDOR
						 WHERE T.CODIGO_SAP='" . trim( $_POST[ "cod" ] ) . "'
				  ";
    //
    $result = mssql_query( $sql );
    $d = array();
    while ( $row = mssql_fetch_assoc( $result ) ) {
      $d[] = array(
        'CODIGO_SAP' => $row[ "CODIGO_SAP" ],
        'CLIENTE' => $row[ "CLIENTE" ],
        'TELEVENDEDOR' => $row[ "TELEVENDEDOR" ]
      );
    } //w

    echo json_encode( $d );
    break;
  case "insert":
    if ( empty( $_POST[ "cop1" ] ) ) {
      $_POST[ "cop1" ] = 0;
    }
    if ( empty( $_POST[ "cop2" ] ) ) {
      $_POST[ "cop2" ] = 0;
    }
    if ( empty( $_POST[ "cop3" ] ) ) {
      $_POST[ "cop3" ] = 0;
    }
    if ( empty( $_POST[ "nt1" ] ) ) {
      $_POST[ "nt1" ] = 0;
    }
    if ( empty( $_POST[ "nt2" ] ) ) {
      $_POST[ "nt2" ] = 0;
    }
    if ( empty( $_POST[ "nt3" ] ) ) {
      $_POST[ "nt3" ] = 0;
    }
    if ( empty( $_POST[ "nt4" ] ) ) {
      $_POST[ "nt4" ] = 0;
    }

    if ( empty( $_POST[ "cop4" ] ) ) {
      $_POST[ "cop4" ] = 0;
    }
    $sql = "INSERT INTO T_PLANES_CRECIMIENTOS_DET(ID_PLAN,
			                                            CODIGO_SAP,
														MONTO1,
														MONTO2,
														MONTO3,
														MONTO4,
														PCJ1,
														PCJ2,
														PCJ3,
														PCJ4,
														CODIGO_SAP_LAB,
														OFICINA) 
												VALUES(
												        " . $_POST[ "id" ] . ",
													   '" . $_POST[ "cod_sap" ] . "',
													   '" . $_POST[ "cop1" ] . "',
													   '" . $_POST[ "cop2" ] . "',
													   '" . $_POST[ "cop3" ] . "',
													   '" . $_POST[ "cop4" ] . "',
													   '" . $_POST[ "nt1" ] . "',
													   '" . $_POST[ "nt2" ] . "',
													   '" . $_POST[ "nt3" ] . "',
													   '" . $_POST[ "nt4" ] . "',
													   '" . $_POST[ "codigo_lab" ] . "',
													   '" . $_POST[ "oficina" ] . "');";
    // echo $sql;
    $result = mssql_query( $sql );
    if ( $result ) {
      $datos = array( 'Id' => $_POST[ "cod_sap" ],
        'Tipo' => 'success',
        'Msj' => 'Plan de crecimiento actualizado con exito.'
      );
    } else {
      $datos = array( 'Id' => 0,
        'Tipo' => 'error',
        'Msj' => 'No fue posible actualizar el plan de crecimiento'
      );
    }
    echo json_encode( $datos );
    break;
  case 'valida_cuenta':
    //Se valida que la cuenta exista
    $sql = "SELECT
					A.SAKNR AS cuenta,
					T.TXT50 AS nombre
				FROM
					SKA1 AS A
				INNER JOIN
					SKAT AS T ON A.SAKNR = T.SAKNR AND T.SPRAS = 'S'
				WHERE
					A.MANDT = '400'  
					AND A.SAKNR = '" . $_POST[ 'cuenta' ] . "' 
					AND A.KTOPL = 'PUC'";
    $q = generarArrayHana( $sql );
    echo json_encode( $q );
    break;
  case 'valida_saldo_fondo':
    $sql = "SELECT
				SUM(BSEG.DMBTR * CASE WHEN BSEG.SHKZG = 'H' THEN -1 ELSE 1 END)*100 AS Saldo
			FROM BSEG 
			INNER JOIN BKPF ON BKPF.BELNR = BSEG.BELNR AND BKPF.BUKRS = BSEG.BUKRS 
			WHERE
			  BSEG.BUKRS = '" . $_SESSION[ "ses_NumOrg" ] . "' 
			  AND BKPF.STBLG = ''
			  AND BSEG.HKONT = '" . $_POST[ 'cuenta' ] . "' ";
    $q = generarArrayHana( $sql );
    echo json_encode( $q );
    break;
  case 'liquidar_plan':
    $sql = "UPDATE T_PLANES_CRECIMIENTOS_ENC SET 
				LIQUIDADO = 1, 
				USUARIO_LIQUIDA = '" . utf8_decode( $_SESSION[ 'ses_Login' ] ) . "', 
				FECHA_LIQUIDA = GETDATE() 
			WHERE 
				ID_PLAN = '" . $_POST[ 'idpPlan' ] . "'";
    $result = mssql_query( $sql );
    if ( $result ) {
      $datos = array(
        'status' => true,
        'Msj' => 'Plan de crecimiento actualizado con exito.'
      );
    } else {
      $datos = array(
        'status' => false,
        'Msj' => 'No fue posible actualizar el plan de crecimiento'
      );
    }
    echo json_encode( $datos );
    break;
  case 'enviar_mail':

    $sql = "SELECT
			  T.CODIGO_SAP,
			  ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE,
			  T2.OFICINA_VENTAS,
			  O.DESCRIPCION AS  OFICINA_NOMBRE,
			  C.CODIGO_SAP_LAB,
			  P.NOMBRES AS LABORATORIO,
			  C.NUMERO_NOTA AS NUMERO_NOTA
			FROM T_PLANES_CRECIMIENTOS_DET C
			INNER JOIN T_PLANES_CRECIMIENTOS_ENC E ON E.ID_PLAN = C.ID_PLAN
			INNER JOIN T_TERCEROS               T ON T.CODIGO_SAP=C.CODIGO_SAP
			INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP AND T2.ORGANIZACION_VENTAS =E.ORGANIZACION AND CANAL_DISTRIBUCION = '10'
			LEFT  JOIN T_OFICINAS_VENTAS        O ON O.OFICINA_VENTAS = T2.OFICINA_VENTAS
			INNER JOIN T_TERCEROS               P ON P.CODIGO_SAP = E.CODIGO_SAP_LAB
			WHERE 
			 C.ID_PLAN =  '" . $_POST[ 'id' ] . "' AND
			 C.NUMERO_NOTA <> '0' AND 
			 CAST(C.FECHA_NOTA AS DATE) = CAST(GETDATE() AS DATE)";
    $result = mssql_query( $sql );
    $detalle = '';
    while ( $row = mssql_fetch_assoc( $result ) ) {
      $detalle .= '<tr>
						 <td>' . $row[ 'CODIGO_SAP' ] . '</td>
						 <td>' . $row[ 'CLIENTE' ] . '</td>
						 <td>' . $row[ 'OFICINA_VENTAS' ] . '</td>
						 <td>' . $row[ 'OFICINA_NOMBRE' ] . '</td>
						 <td>' . $row[ 'CODIGO_SAP_LAB' ] . '</td>
						 <td>' . $row[ 'LABORATORIO' ] . '</td>
						 <td>' . $row[ 'NUMERO_NOTA' ] . '</td>
					</tr>';
    }
    mssql_close();
    //--------------------------------------------------------------------------------------------------------------------------------
    require_once( '../resources/PhPMailer/Email.php' );
    $org = '';
    $slogan = '';
    $asunto = '';
    $para = '';
    if ( $_SESSION[ "ses_NumOrg" ] == '1000' ) {
      $url = 'www.multidrogas.com';
      $slogan = 'CM de Colombia S.A.S el socio leal y estratégico del droguista colombiano';
      $asunto = 'Notas planes de crecimiento CM';
      $para = 'sistemas@multidrogas.com;contabilidad@multidrogas.com';
    } else {
      $url = 'www.dfroma.com';
      $slogan = 'Distribuidora farmaceutica ROMA S.A';
      $asunto = 'Notas planes de crecimiento ROMA';
      $para = 'sistemas@multidrogas.com;contabilidad@dfroma.com';
    }

    $titulo = 'Informe de notas planes de crecimiento';

    $msg = '<!doctype html>
			<html lang="es">
			<head>
			<meta charset="utf-8">
			<title>Informe de notas planes de crecimiento</title>
			<style>
				table {
					border-collapse: collapse;
					width: 100%;
				}
				th, td {
					border: 1px solid black;
					padding: 8px;
					text-align: left;
				}
				th {
					background-color: #f2f2f2;
				}
				caption {
					font-weight: bold;
					font-size: 18px;
					text-align: center;
					margin-bottom: 10px;
				}
				tfoot tr:last-child td {
					font-style: italic;
					text-align: center;
				}
			</style>
			</head>
			<body>
			<table>
				<caption>Reporte autom&aacute;tico de creaci&oacute;n de notas en ADG para liquidaci&oacute;n de planes de crecimiento</caption>
				<thead>
					<tr>
						<th>C&Oacute;DIGO SAP</th>
						<th>CLIENTE</th>
						<th>OFICINA</th>
						<th>NOMBRE OFICINA</th>
						<th>C&Oacute;DIGO LAB</th>
						<th>NOMBRE LAB</th>
						<th>NOTA</th>
					</tr>
				</thead>
				<tbody>' . $detalle . '</tbody>
				<tfoot>
					<tr>
						<td colspan="7">' . $slogan . '</td>
					</tr>
					<tr>
						<td colspan="7">' . $url . '</td>
					</tr>
				</tfoot>
			</table>
			</body>
			</html>';
    EnviarMail( $titulo, $msg, $asunto, $para, '', '' );
    break;
}

?>