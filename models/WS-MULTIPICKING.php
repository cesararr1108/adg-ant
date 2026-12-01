<?php
    //192.168.1.11	rpdsrv-rpd.distriroma.com
    //192.168.1.18	rpqsrv-rpq.distriroma.com
    //192.168.1.15	rppsrv-rpp.distriroma.com
    require_once '../lib/nusoap2/nusoap.php';
    require_once '../models/funciones.php';
    $username   = 'PISUPER';
    $password   = 'M4n4g3r17';	
	$ip         = 'http://192.168.1.15:50000';
	//calidad $ip         = 'http://192.168.1.18:50000';
	$almacen    = $_POST['almacen'];
	$numero     = $_POST['numero'];//numero_orden
	//print_r($_POST);
    conectar();	
 
	function ArrayRespuestaOT($arr){
	
		$new_array=array();	
		//print_r($arr);
		if (array_key_exists('NumeroOT', $arr)) {	
	
			   if (array_key_exists('TipoM', $arr['Mensajes'])){		
					$new_array[]=array('TipoM'  => $arr['Mensajes']['TipoM'],
									   'TextoM' => $arr['Mensajes']['TextoM']);  
			   }else{	
				 $tipo = '';
				 $msj  = '';
				 $id   = '';
				 $numM   = '';
				 for($i=0; $i<count($arr['Mensajes']); $i++){
					  
					if($arr['Mensajes'][$i]['TipoM'] == 'S'){
					   $tipo = $arr['Mensajes'][$i]['TipoM'];
					   $id   = $arr['Mensajes'][$i]['Id'];
					   $numM  = $arr['Mensajes'][$i]['NumeroM'];
					   $msj  = $arr['Mensajes'][$i]['TextoM'];
					   //break;
					}else{
					   $tipo = $arr['Mensajes'][$i]['TipoM'];
					   $id   = $arr['Mensajes'][$i]['Id'];
					   $numM  = $arr['Mensajes'][$i]['NumeroM'];
					   $msj  = $arr['Mensajes'][$i]['TextoM'];
					}
					$new_array[$i] = array('TipoM'  => $tipo,
										'TextoM' => $msj,
										'Id'=> $id,
										'NumeroM'=> $numM); 
				 }
					   
				    
				
			   }
		}else{
			foreach($arr  as  $r2=>$clave2){
				 if (array_key_exists('Mensajes', $arr)) {
						$c = 0;			
						foreach($clave2 as $rint){
							 if (array_key_exists('TipoM', $clave2)) {
								 if($c==0){
									$new_array[] = array('TipoM'  => $clave2["TipoM"],
														 'TextoM' => $clave2["TextoM"]);
								 }//IF
							 }else{
									foreach($clave2 as $int2){
										if($c==0){
											$new_array[] = array('TipoM'  => $int2["TipoM"],
																 'TextoM' => $int2["TextoM"]);
										}								   
									}//FOR								
							 }//ELSE					 
							 $c++;
						}//FOREACH 
					} //IF
			 }//FOREACH
			
		}
		
		return $new_array;

}
function ArrayRespuestaOT_new($result_str){
    $informacion = array();
    if (isset($result_str["NumeroOT"])) {
        $numeroOT = $result_str["NumeroOT"];
        if (isset($result_str["Mensajes"]) && is_array($result_str["Mensajes"])) {
            foreach ($result_str["Mensajes"] as $mensaje) {
                $tipoM = isset($mensaje["TipoM"]) ? $mensaje["TipoM"] : "";
                $id = isset($mensaje["Id"]) ? $mensaje["Id"] : "";
                $numeroM = isset($mensaje["NumeroM"]) ? $mensaje["NumeroM"] : "";
                $textoM = isset($mensaje["TextoM"]) ? $mensaje["TextoM"] : "";

                // Agregar la información al array de resultados
                $informacion[] = array(
                    "NumeroOT" => $numeroOT,
                    "Tipo" => $tipoM,
                    "Id" => $id,
                    "NumeroM" => $numeroM,
                    "Msj" => $textoM,
                );
				
            }
        }
    }

    return $informacion;
}



	switch($_POST['op']){
			case 'NUEVO':{ 
				    //DATOS DE ACCESO A WS
					$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/f006756cd3013ce68a69f4c5c453e35a';
					$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSConfirmacion_OrdenT_Out&interfaceNamespace=urn:dfroma.com.co:integra:ordenest'; 
					$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
					$client->setCredentials($username, $password, 'basic');    
					$err = $client->getError();
					if ($err) {	echo 'Error en Constructor' . $err ; }
					//PEDIDO TEMPORAL BASE DE DATOS MULTIROMA  
					//ENCABEZADO
					 $opcion  = 1;
					 $sp1  = mssql_init('P_CONFIRMACION_OT_ENC_WSDL_S');
							 mssql_bind($sp1, '@NUMERO', $numero, SQLVARCHAR, false, false);	
				             mssql_bind($sp1, '@ALMACEN' ,$almacen,SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
					 $r1  =  mssql_execute($sp1);
			
					 $parametrosCab = GenerarArraySimple($r1,'SP');

					 // print_r( $parametrosCab);
					 mssql_free_statement ($sp1); 
					//DETALLE
					 $sp2  = mssql_init('P_CONFIRMACION_OT_DET_WSDL_S');
							 mssql_bind($sp2, '@NUMERO', $numero, SQLVARCHAR, false, false);	
				             mssql_bind($sp2, '@ALMACEN' ,$almacen,SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
					 $r2  =  mssql_execute($sp2); 
					 $datos=array();
					 while($row = mssql_fetch_array($r2)){
									$datos[]=array('POSICION'   => $row['POSICION_OT'],
												   'MATERIAL'   => $row['MATERIAL'],
												   'CANTIDAD'   => $row['CANTIDAD']);
					 }
					$parametrosDet = $datos;
					 //print_r($parametrosDet);
 					 mssql_free_statement ($sp2); 
					//***************************************
					$parametrosCrea = array(
						'Cabecera'=>$parametrosCab,
						'Detalles'=>$parametrosDet
					);					
					$parametros = array (
						'MTConfirmacionOT'=>$parametrosCrea
					);		
                   
					$funcion = 'WSConfirmacion_OrdenT_Out';
					//Punto de salida de retorno sap
					$client->setEndpoint($EndPoint);   
				//	print_r($parametros);
					

					$result = $client->call($funcion, $parametros);
					//print_r($result);   
                    $err2 = $client->getError();

					$result_str = json_encode($result); // Convierte el arreglo $result a una cadena JSON
					$err2_str = json_encode($err2);   

					conectar();	
					$sql_insert="INSERT INTO T_LOG_WEB_SERVICE (OT,ALMACEN,MENSAJE,ERROR) VALUES ('".$numero."','".$almacen."','".$result_str."','".$err2_str."');";
					$q = mssql_query($sql_insert);
					echo  $result_str;
					return ;
					   
                    if ($err2){
						$datos = array();
						 $datos[]= array('Tipo' => 'E',
										   'Msj'  => utf8_encode($err2)); 
                    }else{
						$datos = array(); 
						// Eliminamos la dependencia de ArrayRespuestaOT y solo usamos ArrayRespuestaOT_new
						$Informacion = ArrayRespuestaOT_new($result);
						
						// Recorremos directamente $Informacion en lugar de $Array
						foreach ($Informacion as $item) {
							$Tipo = isset($item['Tipo']) ? $item['Tipo'] : '';
							$Msj = isset($item['Msj']) ? utf8_encode(trim($item['Msj'])) : '';
							$NumeroM = isset($item['NumeroM']) ? utf8_encode(trim($item['NumeroM'])) : '';
							$Id = isset($item['Id']) ? utf8_encode(trim($item['Id'])) : '';
							
							//SACO DE MULTIPICKING LA OT QUE SE GENERA AL CONFIRMAR OT CON MATERIALES NEGADOS
							if($Id=='ZI01'){
								// El formato del mensaje es "Se ha creado la Orden de Transporte: C01 - 3001771207"
								// Extraemos ambos valores usando una expresión regular
								preg_match('/Transporte:\s+([A-Z0-9]+)\s+-\s+(\d+)/', $Msj, $matches);
								if (isset($matches[1]) && isset($matches[2])) {
									$almacen_secundario = $matches[1]; // Obtiene C01
									$nueva_ot_creada = $matches[2];    // Obtiene 3001771207
																	
									// Por ejemplo, podrías guardarlos en la base de datos o en variables para usarlos después
									$sql_insert3 = "INSERT INTO T_SEPARACION_OT_ADICCIONAL 
									(OT_INICIAL, ALMACEN_INICIAL, OT_SECUNDARIA, ALMACEN_SECUNDARIO, USUARIO) 
									VALUES ('".$numero."', '".$almacen."', 
											'".$nueva_ot_creada."', '".$almacen_secundario."', 
										'".$_SESSION['usuario']."')";
									mssql_query($sql_insert3);
								}
							}
							
							// Construimos $datos igual que antes pero usando los campos de $Informacion
							$datos[]= array('Tipo' => $Tipo,
											'Msj'  => $Msj,
											'Id'  => $Id,
											'NumeroM'  => $NumeroM);
						}
						echo json_encode($Informacion);
                    }
               
                
			}break;
			case 'ELIMINAR':{
				$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/f8f78b5f277f3762989d960ebec896fa';
				$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSActualizacion_Pedido_Out&interfaceNamespace=urn:dfroma.com.co:integra:pedidos';
				$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
				$client->setCredentials($username, $password, 'basic');    
				$err = $client->getError();
				if ($err) {	echo 'Error en Constructor' . $err ; }
				$parametrosCrea = array(
						'Cabecera_Pedido'=>array('NUMERO_PEDIDO'=>$numero),
				);					
				$parametros = array (
						'MTEliminacion_Pedido'=>$parametrosCrea
				);	
				$funcion = 'Eliminacion_Pedido_Out';
				$client->setEndpoint($EndPoint);    
				$result = $client->call($funcion, $parametros);    
			    $err2 = $client->getError();
				if ($err2){
				  echo 'Error en Call' . $err2 ; 
				}else{
				   $datos ='';
				   for($i=0;$i<count($result);$i++){
						$Tipo  = $result['Mensajes']['TipoM'];
						$Msj   = utf8_encode(trim($result['Mensajes']['TextoM']));
						$datos = array('Tipo' => $Tipo,
						               'Msj'  => $Msj);
				   }
				   echo json_encode($datos);					
				}
			}break;
			case 'MODIFICAR':{
				//DATOS DE ACCESO A WS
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
					//Punto de salida de retorno sap
					$client->setEndpoint($EndPoint);    
					$result = $client->call($funcion, $parametros);    
					$err2 = $client->getError();
					if ($err2){
					  echo 'Error en Call' . $err2 ; 
					}else{
						   //print_r($result);
						  $datos = '';
						  $Array = ArrayRespuesta($result);
						  for($i=0;$i<count($Array);$i++){
							$Tipo  = $Array[0]['TipoM'];
							$Msj   = utf8_encode(trim($Array[0]['TextoM']));
							$datos = array('Tipo' => $Tipo,
										   'Msj'  => $Msj);
						  }
						  echo json_encode($datos);
					}
			
			}break;
			case 'CREA_ENTREGAS':{
			//DATOS DE ACCESO A WS
					$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/7e7a66fce750345e816d55c0281c0b2a';
					$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSCreacion_Entrega_Out&interfaceNamespace=urn:dfroma.com.co:integra:entregas'; 
					$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
					$client->setCredentials($username, $password, 'basic');    
					$err = $client->getError();
					if ($err) {	echo 'Error en Constructor' . $err ; }
					
					//---------------------------------
					$entrega = $_POST['numero'];
					$parametrosCab  = array(
										'NumeroPedido'=>$entrega
									  );					
					$parametrosCrea = array(
										'Cabecera'=>$parametrosCab
									  );					
					$parametros     = array(
										'MTCreacionEntrega'=>$parametrosCrea
									  );					
					$funcion = 'WSCreacion_Entrega_Out';
					//Punto de salida de retorno sap
					$client->setEndpoint($EndPoint);    
					$result = $client->call($funcion, $parametros);    
					$err2 = $client->getError();
					if ($err2){
					  echo 'Error en Call' . $err2 ; 
					}else{
					      $datos = '';
						  $Array = ArrayRespuesta($result);
						  for($i=0;$i<count($Array);$i++){
							$Tipo  = $Array[0]['TipoM'];
							$Msj   = utf8_encode(trim($Array[0]['TextoM']));
							$datos = array('Tipo' => $Tipo,
										   'Msj'  => $Msj);
						  }
						  echo json_encode($datos);
					}
			}break;
			case 'ELIMINA_ENTREGAS':{			
					$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/3dc0efa0f1793eda8194d83de1291c1b';
					$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSActualizacion_Entrega_Out&interfaceNamespace=urn:dfroma.com.co:integra:entregas'; 
					$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
					$client->setCredentials($username, $password, 'basic');    
					$err = $client->getError();
					if ($err) {	echo 'Error en Constructor' . $err ; }
					
					//---------------------------------
					$entrega = $_POST['numero'];
					$parametrosCab  = array(
										'NumeroEntrega'=>$entrega
									  );					
					$parametrosCrea = array(
										'Cabecera'=>$parametrosCab
									  );					
					$parametros     = array(
										'MTEliminacionEntrega'=>$parametrosCrea
									  );					
					$funcion = 'Eliminacion_Entrega_Out';
					//Punto de salida de retorno sap
					$client->setEndpoint($EndPoint);    
					$result = $client->call($funcion, $parametros);    
					$err2 = $client->getError();
					if ($err2){
					  echo 'Error en Call' . $err2 ; 
					}else{
					      $datos = '';
						  $Array = ArrayRespuesta($result);
						  for($i=0;$i<count($Array);$i++){
							$Tipo  = $Array[0]['TipoM'];
							$Msj   = utf8_encode(trim($Array[0]['TextoM']));
							$datos = array('Tipo' => $Tipo,
										   'Msj'  => $Msj);
						  }
						  echo json_encode($datos);
					}
			}break;
			case 'MODIFICA_ENTREGAS':{
				$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/3dc0efa0f1793eda8194d83de1291c1b';
				$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSActualizacion_Entrega_Out&interfaceNamespace=urn:dfroma.com.co:integra:entregas'; 
				$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
				$client->setCredentials($username, $password, 'basic');    
				$err = $client->getError();
				if ($err) {	echo 'Error en Constructor' . $err ; }
				
				//---------------------------------
				$entrega = $_POST['entrega'];
				$detalle = $_POST['detalle'];
				
				$parametrosCrea = array(
						'Cabecera'=>array('NumeroEntrega'=>$entrega),
						'Detalles'=>$detalle
				);		
				$parametros = array (
						'MTModificacionEntrega'=>$parametrosCrea
				);
				//print_r($parametrosCrea);
				$funcion = 'Modificacion_Entrega_Out';
					//Punto de salida de retorno sap
				$client->setEndpoint($EndPoint);    
				$result = $client->call($funcion, $parametros);    
				$err2 = $client->getError();
				if ($err2){
				  echo 'Error en Call' . $err2 ; 
				}else{
					  $datos = '';
					  $Array = ArrayRespuesta($result);
					  for($i=0;$i<count($Array);$i++){
						$Tipo  = $Array[0]['TipoM'];
						$Msj   = utf8_encode(trim($Array[0]['TextoM']));
						$datos = array('Tipo' => $Tipo,
									   'Msj'  => $Msj);
					  }
					  echo json_encode($datos);
				}
							
			}break;
			case 'UNIFICA_ENTREGAS':{
				$sql = "select
						 p.numero          as NumeroPedido,
						 d.posicion        as PosicionPedido,
						 d.codigo_material as Material,
						 d.cantidad        as Cantidad
						from t_pedidos_detalle d 
						inner join t_pedidos p on p.numero = d.numero and isnull(p.anulado,0) = 0
						left  join t_entregas_detalle t on t.numero_pedido = d.numero and isnull(t.anulado,0) = 0
						where 
						 t.numero is null and 
						 d.numero in(".trim($_POST['numeros'],',').")";
				 $parametrosDet = GenerarArray($sql,'');
				 //-------------------------------------------------------
				 $wsdlurl_dm = $ip.'/dir/wsdl?p=ic/7e7a66fce750345e816d55c0281c0b2a';
				 $EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSCreacion_Entrega_Out&interfaceNamespace=urn:dfroma.com.co:integra:entregas'; 
				 $client = new nusoap_client($wsdlurl_dm, 'wsdl');    
				 $client->setCredentials($username, $password, 'basic');    
				 $err = $client->getError();
				 if ($err) {	echo 'Error en Constructor' . $err ; }
                 //--------------------------------------------------------			
				 $parametrosCrea = array(
				                    'Cabecera'=>array("NumeroPedido"=>"",
									                  "FechaEntrega"=>""),
									'Detalles'=>$parametrosDet
								  );					
				 $parametros     = array(
									'MTCreacionEntrega'=>$parametrosCrea
								  );					
				 $funcion = 'WSCreacion_Entrega_Out';
				 //print_r($parametros);
				 //Punto de salida de retorno sap
				 $client->setEndpoint($EndPoint);    
				 $result = $client->call($funcion, $parametros);    
				 $err2 = $client->getError();
				 if ($err2){
				   echo 'Error en Call' . $err2 ; 
				 }else{
					  $datos = '';
					  $Array = ArrayRespuesta($result);
					  for($i=0;$i<count($Array);$i++){
						$Tipo  = $Array[0]['TipoM'];
						$Msj   = utf8_encode(trim($Array[0]['TextoM']));
						$datos = array('Tipo' => $Tipo,
									   'Msj'  => $Msj);
					  }
					  echo json_encode($datos);
				 }
			}break;
			case 'CREA_ORDENES':{
			//DATOS DE ACCESO A WS
					$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/91cace8aee8d349e8acde1443ab21608';
					$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSCreacion_OrdenT_Out&interfaceNamespace=urn:dfroma.com.co:integra:ordenest'; 
					$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
					$client->setCredentials($username, $password, 'basic');    
					$err = $client->getError();
					if ($err) {	echo 'Error en Constructor' . $err ; }
					
					//---------------------------------
					$entrega = $_POST['entrega'];
					$almacen = $_POST['almacen'];
					$parametrosCrea  = array(
										'NumeroAlmacen'=>$almacen,
										'NumeroEntrega'=>$entrega
										//'Confirmar'=>'x', por si se requiere confirmar sin escanear
									  );					
					$parametros     = array(
										'MTCreacionOT'=>$parametrosCrea
									  );					
					$funcion = 'WSCreacion_OrdenT_Out';
					//Punto de salida de retorno sap
					$client->setEndpoint($EndPoint);    
					$result = $client->call($funcion, $parametros);    
					$err2 = $client->getError();
					if ($err2){
					  echo 'Error en Call' . $err2 ; 
					}else{
					      $datos = '';
						  $Array = ArrayRespuesta($result);
						  for($i=0;$i<count($Array);$i++){
							$Tipo  = $Array[0]['TipoM'];
							$Msj   = utf8_encode(trim($Array[0]['TextoM']));
							$datos = array('Tipo' => $Tipo,
										   'Msj'  => $Msj);
						  }
						  echo json_encode($datos);
					}
			}break;
			case 'ELIMINA_OT':{			
				$wsdlurl_dm = $ip.'/dir/wsdl?p=ic/ac365d6bc81e350b94336db98aa833ac';
				$EndPoint   = $ip.'/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSActualizacion_OrdenT_Out&interfaceNamespace=urn:dfroma.com.co:integra:ordenest'; 
				$client = new nusoap_client($wsdlurl_dm, 'wsdl');    
				$client->setCredentials($username, $password, 'basic');    
				$err = $client->getError();
				if ($err) {	echo 'Error en Constructor' . $err ; }
				
				//---------------------------------
				$ot  = $_POST['ot'];
				$alm = $_POST['alm'];
				$parametrosCab  = array(
									'NumeroOT'      => $ot,
									'NumeroAlmacen' => $alm
								  );					
				$parametrosCrea = array(
									'Cabecera'=>$parametrosCab
								  );					
				$parametros     = array(
									'MTEliminacionOT'=>$parametrosCrea
								  );					
				$funcion = 'WSEliminacion_OrdenT_Out';
				//Punto de salida de retorno sap
				$client->setEndpoint($EndPoint);    
				$result = $client->call($funcion, $parametros);    
				$err2 = $client->getError();
				if ($err2){
				  echo 'Error en Call' . $err2 ; 
				}else{
					  $datos = '';
					  $Array = ArrayRespuesta($result);
					  for($i=0;$i<count($Array);$i++){
						$Tipo  = $Array[0]['TipoM'];
						$Msj   = utf8_encode(trim($Array[0]['TextoM']));
						$datos = array('Tipo' => $Tipo,
									   'Msj'  => $Msj);
					  }
					  echo json_encode($datos);
				}
		}break;
		case 'PRUEBA_RECORRIDO':{			
			$prueba='{"NumeroOT":"3001440710","Mensajes":[{"TipoM":"S","Id":"ZI05","NumeroM":"002","TextoM":"Cantidades para C01 - 3001440710 confirmadas"},{"TipoM":"S","Id":"VF","NumeroM":"311","TextoM":"Documento 0800480043 grabado."},{"TipoM":"S","Id":"VF","NumeroM":"311","TextoM":"Documento 0800480044 grabado."}]}';
	        $array= json_decode($prueba);

			$resp =array();

			$resp[]=array('NumeroOT'=>$array->NumeroOT,'Mensajes'=>$array->Mensajes);
			echo json_encode( $resp );
		}break;
   }
    
?>