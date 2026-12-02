<?php
//192.168.1.11	rpdsrv-rpd.distriroma.com
//192.168.1.18	rpqsrv-rpq.distriroma.com
//192.168.1.15	rppsrv-rpp.distriroma.com
require_once '../lib/lib_nusoap/nusoap.php';
require_once '../models/funciones.php';
session_start();
$username = 'PISUPER';
$password = 'M4n4g3r17';
$version = $_POST[ 'version' ];
$wsdlurl_dm = '';
$ws_endpoint = '';

if ( $version == 1 ) {
  $wsdlurl_dm = 'http://192.168.1.15:50000/dir/wsdl?p=ic/7da1cad21c9e3b56832c3e390369cf4c';
  $ws_endpoint = "http://192.168.1.15:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSReciboCaja_Sync_Out&interfaceNamespace=urn%3Adfroma.com.co%3Aintegra%3AreciboCaja";
} else {
  $wsdlurl_dm = 'http://192.168.1.15:50000/dir/wsdl?p=ic/72fd1729f2723e008a7663876dd89268';
  $ws_endpoint = "http://192.168.1.15:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSReciboCajav2_Sync_Out&interfaceNamespace=urn:dfroma.com.co:integra:reciboCaja";
}


$client = new nusoap_client( $wsdlurl_dm, 'wsdl' );
$client->setCredentials( $username, $password, 'basic' );

$err = $client->getError();
if ( $err ) {
  echo 'Error en Constructor' . $err;
}
//ENCABEZADO
conectar();
$id_rc = $_POST[ 'id' ];
$sql_enc = "SELECT 
					CAST(R.FECHA_HORA AS DATE)      AS FECHA,
					R.ORGANIZACION_VENTAS           AS SOCIEDAD,
					R.CODIGO_SAP                    AS CLIENTE,
					ISNULL(R.TEXTO_REFERENCIA,'')   AS REFERENCIA,
					ISNULL(R.TEXTO_CABECERA,'')     AS CABECERA,
					ISNULL(R.TEXTO_COMPENSACION,'') AS COMPENSACION
				FROM T_RECIBOS_NEW R 
				WHERE 
				R.ID_RC =" . $id_rc;
$q = mssql_fetch_array( mssql_query( $sql_enc ) );
if ( $q[ 'SOCIEDAD' ] == '1000' ) {
  $cuentaCaja = '1105050108';
} else {
  $cuentaCaja = '1105050100';
}
$parametrosCab = array( 'FechaDoc' => $q[ 'FECHA' ],
  'TipoDoc' => 'DZ',
  'Sociedad' => $q[ 'SOCIEDAD' ],
  'FechaContab' => date( 'Y-m-d' ),
  'Cliente' => $q[ 'CLIENTE' ],
  'Importe' => '0',
  'Periodo' => date( 'm' ),
  'Cuenta' => $cuentaCaja,
  'FechaValor' => '',
  'Moneda' => 'COP',
  'Referencia' => $q[ 'REFERENCIA' ],
  'TxtCabecera' => $q[ 'CABECERA' ],
  'TxtCompensa' => $q[ 'COMPENSACION' ] );
//DETALLE
$sql_det = "SELECT
				  D.CENTRO_BENEFICIO,
				  D.CUENTA,
				  D.DESCUENTO,
				  D.DOCUMENTO,
				  D.FECHA_VALOR,
				  CASE WHEN D.IMPORTE < 0 THEN D.IMPORTE*-1 ELSE D.IMPORTE END AS IMPORTE,
				  D.NUMERO,
				  D.TIPO,
				  D.ID_RC,
				  D.TEXTO
				FROM T_RECIBOS_DETALLE_NEW D 
				WHERE 
				  D.ID_RC =" . $id_rc;

$q = mssql_query( $sql_det );
$parametrosDet = array();
while ( $row = mssql_fetch_array( $q ) ) {
  if ( $row[ 'TIPO' ] == 'C' ) {
    //CUENTAS
   /* $ClvCT = '';
    if ( $row[ 'CUENTA' ] == '2815051601' ) {
      $ClvCT = '50';
    } else {
      $ClvCT = '40';
    }*/
	  
    $parametrosDet[] = array( 'ImportePago' => $row[ 'IMPORTE' ],
      'Descuento' => '0',
      'ClvCT' => '40', //$ClvCT,
      'Cuenta' => $row[ 'CUENTA' ],
      'FechaValor' => $row[ 'FECHA_VALOR' ],
      'CentroCostos' => '',
      'Documento' => '',
      'CentroBenef' => $row[ 'CENTRO_BENEFICIO' ],
      'Texto' => $row[ 'TEXTO' ] );
  } else {
    //FACTURAS
    $parametrosDet[] = array( 'ImportePago' => $row[ 'IMPORTE' ],
      'Descuento' => $row[ 'DESCUENTO' ],
      'ClvCT' => '',
      'Cuenta' => '',
      'FechaValor' => '',
      'CentroCostos' => '',
      'Documento' => $row[ 'DOCUMENTO' ],
      'CentroBenef' => '',
      'Texto' => $row[ 'TEXTO' ] );
  }
}
$parametrosCrea = array(
  'Cabecera' => $parametrosCab,
  'PosicionDoc' => $parametrosDet
);
$parametros = array(
  'MTReciboCaja' => $parametrosCrea
);
//print_r($parametrosCrea);
$funcion = 'WSReciboCaja_Sync_Out';
//Punto de salida de retorno sap
$client->setEndpoint( $ws_endpoint );
// Establece el tiempo de espera en segundos (ejemplo: 30 segundos)
$client->timeout = 240;
//--
$result = $client->call( $funcion, $parametros );
$err2 = $client->getError();


//print_r($parametrosCrea);


if ( $err2 ) {
  print_r( $err2 );
  print_r( $parametrosCrea );;
} else { //print_r($result);
  if ( isset( $result[ 'NumeroDocumento' ] ) ) {
    if ( trim( $result[ 'NumeroDocumento' ] ) == '' ) { //error al guardar el pedido
      $datos = '';
      for ( $i = 0; $i < count( $result[ 'Mensajes' ] ); $i++ ) {
        $array = $result[ 'Mensajes' ][ $i ];
        if ( $array[ 'TipoM' ] == 'E' ) {
          $datos .= utf8_encode( trim( $array[ 'TextoM' ] ) ) . '-';
        }
      }
      echo $datos;
    } else { //pedido guardado perfectamente
      $sql = "UPDATE T_RECIBOS_NEW 
		             SET NUMERO = '" . trim( $result[ 'NumeroDocumento' ] ) . "',
					 FECHA_HORA_APROBACION = GETDATE(),
					 USUARIO_APRUEBA = '" . $_SESSION[ 'ses_Login' ] . "',
					 ESTADO = 'A'
				   WHERE 
				    ID_RC = " . $id_rc . ";
		           UPDATE T_RECIBOS_DETALLE_NEW SET NUMERO = '" . trim( $result[ 'NumeroDocumento' ] ) . "' WHERE ID_RC = " . $id_rc;
      //----------------------------------------------------------------------------------------------------------------------------------   
      mssql_query( $sql );
      mssql_close();
      echo trim( $result[ 'NumeroDocumento' ] );
    }
  } else {
    echo $datos = $result[ 'Mensajes' ][ 'TextoM' ] . ' ' . count( $result[ 'Mensajes' ] );
    print_r( $parametrosCrea );
  }

}

?>