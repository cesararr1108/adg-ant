<?php
require_once '../lib/lib_nusoap/nusoap.php';
require_once '../models/funciones.php';
conectar();
session_start();
$username = 'PISUPER';
$password = 'M4n4g3r17';
//$wsdlurl_dm = 'http://192.168.1.18:50000/dir/wsdl?p=ic/14a95f5e0f99344c8299cd010fcccb27';
$wsdlurl_dm = 'http://192.168.1.15:50000/dir/wsdl?p=ic/14a95f5e0f99344c8299cd010fcccb27';
$client = new nusoap_client( $wsdlurl_dm, 'wsdl' );
$client->setCredentials( $username, $password, 'basic' );

$err = $client->getError();
if ( $err ) {
  echo 'Error en Constructor' . $err;
}
$id = intval( $_POST[ 'id' ] );

$sql = "
    SELECT 
        N.ID,
        N.CODIGO_SAP,
        N.VALOR,
        N.SOPORTE,
        N.NOTAS,
        N.CUENTA,
        N.CECO,
        N.CEBE,
        N.TEXTO1,
        N.TEXTO2,
        N.USUARIO_CREA,
        N.FECHA_CREA,
        N.USUARIO_APRUEBA,
        N.FECHA_APRUEBA,
        N.ORGANIZACION,
        ISNULL(N.ANULADA,0) AS ANULADA,
        ISNULL(N.NUMERO_NOTA,'') AS NUMERO_NOTA
    FROM T_NOTAS_PROVEEDORES N
    WHERE N.ID = $id
";

$result = mssql_query( $sql );
$error = false;
$mensaje = '';

if ( $row = mssql_fetch_array( $result ) ) {
  $id = $row[ 'ID' ];
  $codigo_sap = trim( $row[ 'CODIGO_SAP' ] );
  $valor = $row[ 'VALOR' ];
  $soporte = $row[ 'SOPORTE' ];
  $notas = $row[ 'NOTAS' ];
  $cuenta = trim( $row[ 'CUENTA' ] );
  $ceco = trim( $row[ 'CECO' ] );
  $cebe = trim( $row[ 'CEBE' ] );
  $texto1 = trim( $row[ 'TEXTO1' ] );
  $texto2 = trim( $row[ 'TEXTO2' ] );
  $usuario_crea = trim( $row[ 'USUARIO_CREA' ] );
  $fecha_crea = $row[ 'FECHA_CREA' ];
  $usuario_aprueba = trim( $row[ 'USUARIO_APRUEBA' ] );
  $fecha_aprueba = $row[ 'FECHA_APRUEBA' ];
  $organizacion = trim( $row[ 'ORGANIZACION' ] );
  $anulada = intval( $row[ 'ANULADA' ] );
  $numero_nota = trim( $row[ 'NUMERO_NOTA' ] );

} else {
  $error = true;
  $mensaje = 'No se encontró la solicitud';
}

if ( $anulada == 1 ) {
  $error = true;
  $mensaje = 'La nota esta anulada, no es posible proceder.';
}

if ( $numero_nota != '' && $numero_nota != '0' ) {
  $error = true;
  $mensaje = 'El documento ya posee un numero de nota, no es posible proceder.';
}

if ( $error ) {
  echo json_encode( array(
    'error' => true,
    'mensaje' => $mensaje,
    'msj' => '',
    'nota' => 0
  ) );
  return;
}

function formatoFechaYmd( $fecha ) {
  $fecha_timestamp = strtotime( $fecha );
  $fecha_formateada = date( "Ymd", $fecha_timestamp );
  return $fecha_formateada;
}
//se debe validar si a nivel de base de datos no hay notas generadas para ese cliente para ese plan
$parametrosCab = array(
  'FechaDocumento' => formatoFechaYmd( date( "Ymd" ) ),
  'ClaseDocumento' => 'KG',
  'Sociedad' => $organizacion,
  'FechaContabilizacion' => formatoFechaYmd( date( "Ymd" ) ),
  'Periodo' => date( "m" ),
  'Moneda' => 'COP',
  'TasaCambio' => '',
  'Referencia' => '',
  'TextoCabecera' => ''
);
//Datos de cuenta o fondo
$parametrosDet[] = array(
  'ClaveContabilizacion' => '50',
  'CuentaMayor' => $cuenta,
  'InCME' => '',
  'CodigoTercero' => $codigo_sap,
  'CuentaDivergente' => '',
  'Importe' => $valor,
  'TextoPosicion' => $texto1,
  'ClaseCuenta' => '',
  'CondicionPago' => '',
  'FechaBase' => '',
  'Segmento' => '',
  'CentroBeneficio' => strtoupper( $cebe ),
  'CentroCosto' => strtoupper( $ceco ),
  'OrdenInterna' => '',
  'SociedadGL' => '',
  'XRef1' => '',
  'XRef2' => '',
  'XRef3' => '',
  'IndicadorIVA' => ''
);

//Datos de cliente 
$parametrosDet[] = array(
  'ClaveContabilizacion' => '21',
  'CuentaMayor' => '',
  'InCME' => '',
  'CodigoTercero' => $codigo_sap,
  'CuentaDivergente' => '',
  'Importe' => $valor,
  'TextoPosicion' => $texto2,
  'ClaseCuenta' => '',
  'CondicionPago' => '',
  'FechaBase' => '',
  'Segmento' => '',
  'CentroBeneficio' => strtoupper( $cebe ),
  'CentroCosto' => strtoupper( $ceco ),
  'OrdenInterna' => '',
  'SociedadGL' => '',
  'XRef1' => '',
  'XRef2' => '',
  'XRef3' => '',
  'IndicadorIVA' => ''
);


$parametrosCrea = array(
  'Cabecera' => $parametrosCab,
  'Detalle' => $parametrosDet
);
$parametros = array(
  'MTDocumentoContable' => $parametrosCrea
);

$funcion = 'WSDocumentoContable_Sync_Out';

$client->setEndpoint( 'http://192.168.1.15:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSDocumentoContable_Sync_Out&interfaceNamespace=urn:dfroma.com.co:integra:contabilidad:documento' );

$result = $client->call( $funcion, $parametros );

$err2 = $client->getError();
$Nota = 0;

if ( $err2 ) {
  $respuesta = array(
    'error' => true,
    'mensaje' => 'Error al crear documento',
    'msj' => $err2,
    'nota' => 0
  );
} else {

  if ( isset( $result[ 'NumeroDocumento' ] ) ) {
    $Nota = trim( $result[ 'NumeroDocumento' ] );

    $respuesta = array(
      'error' => false,
      'mensaje' => 'Documento creado correctamente',
      'msj' => '',
      'nota' => $Nota
    );

  } else {
    $datos = '';
    for ( $i = 0; $i < count( $result[ 'Mensajes' ] ); $i++ ) {

      $array = $result[ 'Mensajes' ];

      if ( $array[ $i ][ 'TipoM' ] == 'E' ) {
        $datos .= utf8_encode( trim( $array[ $i ][ 'TextoM' ] ) ) . ' - ';
      }
    }

    $respuesta = array(
      'error' => true,
      'mensaje' => 'Error al crear documento de cliente',
      'msj' => $datos,
      'nota' => 0
    );
  }
  if ( $Nota != 0 ) {
    $sql = "UPDATE T_NOTAS_PROVEEDORES SET 
			 NUMERO_NOTA = $Nota,
			 USUARIO_APRUEBA = '" . utf8_decode( $_SESSION[ 'ses_Login' ] ) . "',
			 FECHA_APRUEBA = GETDATE()
			WHERE 
			 ID = '" . $id . "'";
    mssql_query( $sql );
  }

}


echo json_encode( $respuesta );
?>