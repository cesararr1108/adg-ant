<?php
//192.168.1.11	rpdsrv-rpd.distriroma.com
//192.168.1.18	rpqsrv-rpq.distriroma.com
//192.168.1.15	rppsrv-rpp.distriroma.com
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
$id = $_POST[ 'id' ];

//Actualizacion de fecha a la actual 2024-05-17 para evitar los problemas con facturacion electronica
mssql_query("update t_negocios_especiales set 
			  nota_fecha_doc  = cast(getdate() as date),
			  nota_fecha_cont = cast(getdate() as date)
			 where 
			  id = $id");
//Actualizacion de fecha a la actual 2024-05-17 para evitar los problemas con facturacion electronica

$sql = "select 
			n.id,
			n.codigo_sap,
			case (substring(n.oficina_ventas,1,1)) when 2 then '2000' else '1000' end as  organizacion,
			n.oficina_ventas,
			n.lista,
			n.tipo_negocio,
			n.valor_negocio,
			n.descuento,
			n.valor_descuento,
			n.soporte,
			n.fecha_hora,
			n.usuario,
			n.notas,
			n.estado,
			n.grupo_articulo,
			n.usuario_modifica,
			n.fecha_modifica,
			n.tipo_estado,
			convert(char(8),n.nota_fecha_doc,112) as nota_fecha_doc,
            convert(char(8),n.nota_fecha_cont,112) as nota_fecha_cont,
			month(n.nota_fecha_cont) as periodo_cont,
			n.nota_cuenta_mayor,
			n.nota_centro_costo,
			rtrim(ltrim(n.nota_centro_beneficio)) as nota_centro_beneficio,
			n.nota_texto1,
			n.nota_texto2,
			n.nota_valor,
			n.nota_centro_beneficio_prov,
			n.nota_centro_costo_prov,
			n.nota_cuenta_mayor_prov,
			n.nota_texto1_prov,
			n.nota_texto2_prov,
			n.nota_numero_prov,
			convert(char(8),n.nota_fecha_pago_prov,112) as nota_fecha_pago_prov,
			n.nota_codigo_sap_prov,
		   isnull(n.nota_fondo,0) as nota_fondo
		 from t_negocios_especiales n 
		 where 
		    n.id = " . $id;


$parametrosDet = array();
$parametrosDetProv = array();
$tipo_negocio = '';
$q = mssql_query( $sql );
while ( $row = mssql_fetch_array( $q ) ) {
  $parametrosCab = array(
    'FechaDocumento' => ( $row[ 'nota_fecha_doc' ] ),
    'ClaseDocumento' => 'NC',
    'Sociedad' => $row[ 'organizacion' ],
    'FechaContabilizacion' => ( $row[ 'nota_fecha_cont' ] ),
    'Periodo' => $row[ 'periodo_cont' ],
    'Moneda' => 'COP',
    'TasaCambio' => '',
    'Referencia' => '',
    'TextoCabecera' => ''
  );
  //Datos de cuenta o fondo
  $parametrosDet[] = array(
    'ClaveContabilizacion' => '40',
    'CuentaMayor' => $row[ 'nota_cuenta_mayor' ],
    'InCME' => '',
    'CodigoTercero' => $row[ 'codigo_sap' ],
    'CuentaDivergente' => '',
    'Importe' => ( $row[ 'nota_valor' ] ),
    'TextoPosicion' => $row[ 'nota_texto1' ],
    'ClaseCuenta' => '',
    'CondicionPago' => '',
    'FechaBase' => '',
    'Segmento' => '',
    'CentroBeneficio' => strtoupper($row[ 'nota_centro_beneficio' ]),
    'CentroCosto'     => strtoupper($row[ 'nota_centro_costo' ]),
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
    'CodigoTercero' => $row[ 'codigo_sap' ],
    'CuentaDivergente' => '',
    'Importe' => ( $row[ 'nota_valor' ] ),
    'TextoPosicion' => $row[ 'nota_texto2' ],
    'ClaseCuenta' => '',
    'CondicionPago' => '',
    'FechaBase' => '',
    'Segmento' => '',
    'CentroBeneficio' => strtoupper($row[ 'nota_centro_beneficio' ]),
    'CentroCosto'     => strtoupper($row[ 'nota_centro_costo' ]),
    'OrdenInterna' => '',
    'SociedadGL' => '',
    'XRef1' => '',
    'XRef2' => '',
    'XRef3' => '',
    'IndicadorIVA' => ''
  );
  $tipo_negocio = $row[ 'tipo_negocio' ];
  $nota_fondo   = $row[ 'nota_fondo' ];
  if ( $row[ 'tipo_negocio' ] == 'P' && $row[ 'nota_fondo' ] == 0 ) {
    $parametrosCabProv = array(
      'FechaDocumento' => ( $row[ 'nota_fecha_doc' ] ),
      'ClaseDocumento' => 'KG',
      'Sociedad' => $row[ 'organizacion' ],
      'FechaContabilizacion' => ( $row[ 'nota_fecha_cont' ] ),
      'Periodo' => $row[ 'periodo_cont' ],
      'Moneda' => 'COP',
      'TasaCambio' => '',
      'Referencia' => '',
      'TextoCabecera' => ''
    );
    //Datos de cuenta o fondo
    $parametrosDetProv[] = array(
      'ClaveContabilizacion' => '50',
      'CuentaMayor' => $row[ 'nota_cuenta_mayor_prov' ],
      'InCME' => '',
      'CodigoTercero' => $row[ 'nota_codigo_sap_prov' ],
      'CuentaDivergente' => '',
      'Importe' => ( $row[ 'nota_valor' ] ),
      'TextoPosicion' => $row[ 'nota_texto1_prov' ],
      'ClaseCuenta' => '',
      'CondicionPago' => '',
      'FechaBase' => $row[ 'nota_fecha_pago_prov' ],
      'Segmento' => '',
      'CentroBeneficio' => strtoupper($row[ 'nota_centro_beneficio_prov' ]),
      'CentroCosto'     => strtoupper($row[ 'nota_centro_costo_prov' ]),
      'OrdenInterna' => '',
      'SociedadGL' => '',
      'XRef1' => '',
      'XRef2' => '',
      'XRef3' => '',
      'IndicadorIVA' => ''
    );

    //Datos de proveedor 
    $parametrosDetProv[] = array(
      'ClaveContabilizacion' => '21',
      'CuentaMayor' => '',
      'InCME' => '',
      'CodigoTercero' => $row[ 'nota_codigo_sap_prov' ],
      'CuentaDivergente' => '',
      'Importe' => ( $row[ 'nota_valor' ] ),
      'TextoPosicion' => $row[ 'nota_texto2_prov' ],
      'ClaseCuenta' => '',
      'CondicionPago' => '',
      'FechaBase' => $row[ 'nota_fecha_pago_prov' ],
      'Segmento' => '',
      'CentroBeneficio' => strtoupper($row[ 'nota_centro_beneficio_prov' ]),
      'CentroCosto'     => strtoupper($row[ 'nota_centro_costo_prov' ]),
      'OrdenInterna' => '',
      'SociedadGL' => '',
      'XRef1' => '',
      'XRef2' => '',
      'XRef3' => '',
      'IndicadorIVA' => ''
    );
  }
}

$parametrosCrea = array(
  'Cabecera' => $parametrosCab,
  'Detalle' => $parametrosDet
);
$parametros = array(
  'MTDocumentoContable' => $parametrosCrea
);

if ( $tipo_negocio == 'P' && $nota_fondo == 0 ) {
  $parametrosCreaProv = array(
    'Cabecera' => $parametrosCabProv,
    'Detalle' => $parametrosDetProv
  );
  $parametrosProv = array(
    'MTDocumentoContable' => $parametrosCreaProv
  );
}


$funcion = 'WSDocumentoContable_Sync_Out';

$client->setEndpoint( 'http://192.168.1.15:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSDocumentoContable_Sync_Out&interfaceNamespace=urn:dfroma.com.co:integra:contabilidad:documento' );
//print_r($parametros);
$result = $client->call( $funcion, $parametros );

$err2 = $client->getError();
$NotaCliente  = 0;
$NotaProveedor = 0; 

if ( $err2 ) {
	 $respuesta = array(
            'error'   => true,
            'mensaje' => 'Error al crear documento de cliente',
            'msj'     => $err2,
		    'notaCliente'  => 0,
		    'notaProveedor'  => 0
          );
} else {

  if ( isset( $result[ 'NumeroDocumento' ] ) ) { //pedido guardado perfectamente
	$NotaCliente = trim( $result[ 'NumeroDocumento' ] );

	  if ( $tipo_negocio == 'P' && $nota_fondo == 0 ) {
		  $result = $client->call( $funcion, $parametrosProv );
		 // print_r( $parametrosProv);
		 // print_r($result);
		  $err2 = $client->getError();
		  if ( $err2 ) {
			  $respuesta = array(
				'error'   => true,
				'mensaje' => 'Error al crear documento de proveedor',
				'msj'     => $err2,
		        'notaCliente'  => $NotaCliente,
		        'notaProveedor'  => 0
			  );
		  }else{
			  if ( isset( $result[ 'NumeroDocumento' ] ) ) {
				  $NotaProveedor = trim( $result[ 'NumeroDocumento' ] );
				  $respuesta = array(
					'error'   => false,
					'mensaje' => 'Documento creado correctamente',
					'msj'     => '',
					'notaCliente'  => $NotaCliente,
					'notaProveedor'  => $NotaProveedor
				  );
			  }else{
				  $respuesta = array(
					'error'   => true,
					'mensaje' => 'Error al crear documento de proveedor, comuniquese con sistemas',
					'msj'     => $err2,
					'notaCliente'  => $NotaCliente,
					'notaProveedor'  => 0);
			  }
		  }
	  }else{
		  $respuesta = array(
            'error'   => false,
            'mensaje' => 'Documento creado correctamente',
            'msj'     => '',
			'notaCliente'  => $NotaCliente,
			'notaProveedor'  => 0
          );
	  }

  } else {
    $datos = '';
    for ( $i = 0; $i < count( $result[ 'Mensajes' ] ); $i++ ) {

      $array = $result[ 'Mensajes' ];
	
      if ( $array[$i][ 'TipoM' ] == 'E' ) {
        $datos .= utf8_encode( trim( $array[$i][ 'TextoM' ] ) ) . ' - ';
      }
    }
    
    $respuesta = array(
            'error'   => true,
            'mensaje' => 'Error al crear documento de cliente',
            'msj'     => $datos,
		    'notaCliente'  => 0,
		    'notaProveedor'  => 0
          );
  }
if($NotaCliente != 0){
	$sql = "UPDATE T_NEGOCIOS_ESPECIALES SET 
			 NOTA_NUMERO = $NotaCliente,
			 NOTA_NUMERO_PROV = $NotaProveedor,
			 FECHA_APROBACION = GETDATE(),
			 USUARIO_APRUEBA = '" . utf8_decode($_SESSION[ 'ses_Login' ]) . "',
			 ESTADO = 'C'
			WHERE 
			 ID = " . $id;    
        mssql_query( $sql );
}


}
echo json_encode($respuesta);
?>