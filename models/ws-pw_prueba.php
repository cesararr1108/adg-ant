  <?php
    //192.168.1.11	rpdsrv-rpd.distriroma.com
    //192.168.1.18	rpqsrv-rpq.distriroma.com
    //192.168.1.15	rppsrv-rpp.distriroma.com
    require_once '../lib/lib_nusoap/nusoap.php';
    require_once '../models/funciones.php';
    $username   = 'PISUPER';
    $password   = 'M4n4g3r17';	
	$ip         = 'http://192.168.1.15:50000';
	$numero     = 3494446;
	$numeroSAP  = 2452786;
	session_start();
    conectar();	
	
		$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/f8f78b5f277f3762989d960ebec896fa';
		$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSActualizacion_Pedido_Out&interfaceNamespace=urn:dfroma.com.co:integra:pedidos'; 
		$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
		$client->setCredentials($username, $password, 'basic');    
		$err = $client->getError();
		if ($err) {	echo 'Error en Constructor' . $err ; }
		//PEDIDO TEMPORAL BASE DE DATOS MULTIROMA
		//ENCABEZADO
		 $opcion  = 2;

		 $sp1  = mssql_init('P_PEDIDO_ENC_WSDL_S_NEW');
				 mssql_bind($sp1, '@NUMERO', $numeroSAP, SQLINT4, false, false);		
				 mssql_bind($sp1, '@OPCION', $opcion, SQLINT4, false, false);				   
		 $r1  =  mssql_execute($sp1);
		 $parametrosCab = GenerarArraySimple($r1,'SP');
		 mssql_free_statement ($sp1); 
		//DETALLE
		 $sp2  = mssql_init('P_PEDIDO_DET_WSDL_S_NEW');
				 mssql_bind($sp2, '@NUMERO', $numeroSAP, SQLINT4, false, false);
				 mssql_bind($sp2, '@OPCION', $opcion, SQLINT4, false, false);				   
		 $r2  =  mssql_execute($sp2);
		 $parametrosDet = GenerarArray($r2,'SP');
		 mssql_free_statement ($sp2); 
		//***************************************
		$parametrosCrea = array(
			'Cabecera_Pedido'=>$parametrosCab,
			'Detalles_Pedido'=>$parametrosDet
		);					
		$parametros = array (
			'MTModificacion_Pedido'=>$parametrosCrea
		);					
		$funcion = 'Modificacion_Pedido_Out';


       print_r($parametros);
		//Punto de salida de retorno sap
		/*$client->setEndpoint($EndPoint);    
		$result = $client->call($funcion, $parametros);    
		$err2 = $client->getError();
		if ($err2){
			  //echo 'Error en Call' . $err2 ;
			  $datos = array('Tipo' => 'E',
							 'Msj'  => $err2);
			  GuardarLog($numeroSAP,'PED',utf8_decode($_SESSION["ses_Login"]),'MODIFICACION',utf8_decode(strtoupper($err2)));
			  echo json_encode($datos); 
		}else{
			   //print_r($result);
			  $datos = '';
			  $Array = ArrayRespuesta($result);
			  for($i=0;$i<count($Array);$i++){
				$Tipo  = $Array[0]['TipoM'];
				$Msj   = utf8_encode(trim($Array[0]['TextoM']));
				$datos = array('Tipo' => $Tipo,
							   'Msj'  => $Msj);
				GuardarLog($numeroSAP,'PED',utf8_decode($_SESSION["ses_Login"]),'MODIFICACION',utf8_decode(strtoupper($Msj)));
			  }
			  echo json_encode($datos);
		}*/
			
			
    
?>