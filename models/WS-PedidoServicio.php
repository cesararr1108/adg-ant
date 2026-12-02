<?php
require_once '../lib/lib_nusoap/nusoap.php';
require_once '../models/funciones.php';
$username = 'PISUPER';
$password = 'M4n4g3r17';
$ip = 'http://192.168.1.15:50000';
//DATOS DE ACCESO A WS
$wsdlurl_dm = $ip . '/dir/wsdl?p=ic/6203880c2fcf304291aec126359c2cb0';
$EndPoint = $ip . '/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSCreacion_Pedido_Out&interfaceNamespace=urn%3Adfroma.com.co%3Aintegra%3Apedidos';
$client = new nusoap_client( $wsdlurl_dm, 'wsdl' );
$client->setCredentials( $username, $password, 'basic' );
$err = $client->getError();
if ( $err ) {
  echo 'Error en Constructor' . $err;
}
//PEDIDO TEMPORAL BASE DE DATOS MULTIROMA
//ENCABEZADO
$parametrosCab = array(
  'ORG_VENTAS' => '2000',
  'CAN_DISTRIBUCION' => '30',
  'SECTOR' => '99',
  'OFICINA_VENTAS' => '2100',
  'GRUPO_VENDEDOR' => '200',
  'SOLICITANTE' => '10002386',
  'DESTINATARIO_MER' => '10002386',
  'CLASE_DOCUMENTO' => 'ZSER',
  'MONEDA' => 'COP',
  'CREADO_POR' => 'CBULA',
  'TEXTO' => ''

);

//DETALLE

$datos[] = array(
  'MATERIAL' => '50000037',
  'CENTRO' => 'RM01',
  'ALMACEN' => 'M01',
  'CANTIDAD' => '1',
  'PRECIO' => '15000',
  'DTO' => 0,
  'ORDEN' => '',
  'CONDICIONES' => array(
    'CLASE' => '',
    'VALOR' => '')
);
$parametrosDet = $datos;
/*FIN DE NUEVO CODIGO DE DESCUENTOS PARA ADG*/

//***************************************
$parametrosCrea = array(
  'Cabecera_Pedido' => $parametrosCab,
  'Detalles_Pedido' => $parametrosDet
);
$parametros = array(
  'MTCreacion_Pedido' => $parametrosCrea
);

$funcion = 'WSCreacion_Pedido_Out';
//Punto de salida de retorno sap
$client->setEndpoint( $EndPoint );
$result = $client->call( $funcion, $parametros );
$err2 = $client->getError();
if ( $err2 ) {
  //echo 'Error en Call' . $err2 ; 
  $datos = array( 'Tipo' => 'E',
    'Msj' => $err2,
    'Num' => 0 );
  echo json_encode( $datos );
} else {
  $datos = '';
  $numPedSAP = trim( $result[ 'NumeroPedido' ] );
  $Array = ArrayRespuesta( $result );
  for ( $i = 0; $i < count( $Array ); $i++ ) {
    $Tipo = $Array[ 0 ][ 'TipoM' ];
    $Msj = utf8_encode( trim( $Array[ 0 ][ 'TextoM' ] ) );
    $datos = array( 'Tipo' => $Tipo,
      'Msj' => $Msj,
      'Num' => $numPedSAP );
  }
  echo json_encode( $datos );
}

?>