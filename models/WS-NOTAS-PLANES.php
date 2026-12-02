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


function formatoFechaYmd( $fecha ) {
  $fecha_timestamp = strtotime( $fecha );
  $fecha_formateada = date( "Ymd", $fecha_timestamp );
  return $fecha_formateada;
}
//se debe validar si a nivel de base de datos no hay notas generadas para ese cliente para ese plan
$parametrosCab = array(
  'FechaDocumento' => formatoFechaYmd( $_POST[ 'nota_fecha_doc' ] ),
  'ClaseDocumento' => 'NC',
  'Sociedad' => $_POST[ 'organizacion' ],
  'FechaContabilizacion' => formatoFechaYmd( $_POST[ 'nota_fecha_cont' ] ),
  'Periodo' => $_POST[ 'periodo_cont' ],
  'Moneda' => 'COP',
  'TasaCambio' => '',
  'Referencia' => '',
  'TextoCabecera' => ''
);
//Datos de cuenta o fondo
$parametrosDet[] = array(
  'ClaveContabilizacion' => '40',
  'CuentaMayor' => $_POST[ 'nota_cuenta_mayor' ],
  'InCME' => '',
  'CodigoTercero' => $_POST[ 'codigo_sap' ],
  'CuentaDivergente' => '',
  'Importe' => ( $_POST[ 'nota_valor' ] ),
  'TextoPosicion' => $_POST[ 'nota_texto1' ],
  'ClaseCuenta' => '',
  'CondicionPago' => '',
  'FechaBase' => '',
  'Segmento' => '',
  'CentroBeneficio' => strtoupper( $_POST[ 'nota_centro_beneficio' ] ),
  'CentroCosto' => strtoupper( $_POST[ 'nota_centro_costo' ] ),
  'OrdenInterna' => '',
  'SociedadGL' => '',
  'XRef1' => '',
  'XRef2' => '',
  'XRef3' => '',
  'IndicadorIVA' => ''
);

//Datos de cliente 
$parametrosDet[] = array(
  'ClaveContabilizacion' => '11',
  'CuentaMayor' => '',
  'InCME' => '',
  'CodigoTercero' => $_POST[ 'codigo_sap' ],
  'CuentaDivergente' => '',
  'Importe' => ( $_POST[ 'nota_valor' ] ),
  'TextoPosicion' => $_POST[ 'nota_texto2' ],
  'ClaseCuenta' => '',
  'CondicionPago' => '',
  'FechaBase' => '',
  'Segmento' => '',
  'CentroBeneficio' => strtoupper( $_POST[ 'nota_centro_beneficio' ] ),
  'CentroCosto' => strtoupper( $_POST[ 'nota_centro_costo' ] ),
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
$NotaCliente = 0;

if ( $err2 ) {
  $respuesta = array(
    'error' => true,
    'mensaje' => 'Error al crear documento de cliente',
    'msj' => $err2,
    'notaCliente' => 0,
    'notaProveedor' => 0
  );
} else {

  if ( isset( $result[ 'NumeroDocumento' ] ) ) {
    $NotaCliente = trim( $result[ 'NumeroDocumento' ] );

    $respuesta = array(
      'error' => false,
      'mensaje' => 'Documento creado correctamente',
      'msj' => '',
      'notaCliente' => $NotaCliente,
      'notaProveedor' => 0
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
      'notaCliente' => 0,
      'notaProveedor' => 0
    );
  }
  if ( $NotaCliente != 0 ) {
    $sql = "UPDATE T_PLANES_CRECIMIENTOS_DET SET 
			 NUMERO_NOTA = $NotaCliente,
			 USUARIO_NOTA = '" . utf8_decode( $_SESSION[ 'ses_Login' ] ) . "',
			 FECHA_NOTA = GETDATE()
			WHERE 
			 CODIGO_SAP = '" . $_POST[ 'codigo_sap' ] ."' AND 
			 ID_PLAN = '".$_POST[ 'id_plan' ]."'";
    mssql_query( $sql );
  }

}


echo json_encode( $respuesta );
?>