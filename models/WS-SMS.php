<?php 
require_once '../models/funciones.php';
$wsdl      = "https://www.gestormensajeriaadmin.com/RA/tggDataSoap?wsdl";		
$username  = 'w694';
$password  = 'd1sf4rr0ma';
$client    = new SoapClient($wsdl, array("trace"      => 1, 
                                         "exceptions" => 0,
										 "login"      => $username, 
										 "password"   => $password));
$client->__setLocation($wsdl);
$arr_tel = $_POST['telefonos'];
$mensaje = $_POST['mensaje'];
for($i = 0; $i < count($arr_tel); $i++){
	$params    = array('subscriber'  	=> '57'.$arr_tel[$i],
					   'sender'      	=> '87545',
					   'requestId'     	=> '1',
					   'receiptRequest' => '0',
					   'dataCoding' 	=> '0',
					   'message'     	=> $mensaje);	
	//echo json_encode($params);		
	$client->__soapCall("sendMessage", array($params));		
	$response = $client->__soapCall("sendMessage", array($params));
	echo '<pre>'; print_r($response); echo '</pre>';
}

?>