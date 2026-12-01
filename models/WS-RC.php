  <?php
    //192.168.1.11	rpdsrv-rpd.distriroma.com
    //192.168.1.18	rpqsrv-rpq.distriroma.com
    //192.168.1.15	rppsrv-rpp.distriroma.com
    require_once '../lib/lib_nusoap/nusoap.php';
    require_once '../models/funciones.php';
    session_start();
    $username   = 'PISUPER';
    $password   = 'M4n4g3r17';
    $wsdlurl_dm = 'http://192.168.1.15:50000/dir/wsdl?p=ic/7da1cad21c9e3b56832c3e390369cf4c';
   	  $client = new nusoap_client($wsdlurl_dm, 'wsdl');
    
    $client->setCredentials($username, $password, 'basic');
    
    $err = $client->getError();
    if ($err) {	echo 'Error en Constructor' . $err ; }
	//ENCABEZADO
	$parametrosCab = array('FechaDoc'    => $_POST['FechaDoc'],
						   'TipoDoc'     => 'DZ',
						   'Sociedad'    => $_POST['Sociedad'],
						   'FechaContab' => date('Y-m-d'),
						   'Cliente'     => $_POST['cliente'],
						   'Importe'     => '0',
						   'Periodo'     => date('m'),
						   'Cuenta'      => '0',
						   'FechaValor'  => '',
						   'Moneda'      => 'COP',
						   'Referencia'  => $_POST['referencia'],
						   'TxtCabecera' => $_POST['TextoCabecera'],
						   'TxtCompensa' => $_POST['TextoCompensa'],);
	//DETALLE
	//cuentas 
	$cuentas = explode('#',trim($_POST['cuentas'],'#'));
	$parametrosDet = array();
	for($i=0; $i<=count($cuentas)-1; $i++){
	  $datos = explode('|',$cuentas[$i]);
	  $cb = '';
	  if($datos[0] == '2815050503' || $datos[0] == '1355180501'){
	   $cb ='1V002';
	  }
	  $parametrosDet[] = array('ImportePago'  => $datos[1],
							   'Descuento'    => '0',
							   'ClvCT'        => '40',
							   'Cuenta'       => $datos[0],
							   'FechaValor'   => $datos[2],
							   'CentroCostos' => '',
							   'Documento'    => '',
							   'CentroBenef'  => $cb);
	}
	//Facturas
	$documen = explode('#',trim($_POST['documen'],'#'));
	for($i=0; $i<=count($documen)-1; $i++){
	  $datos = explode('|',$documen[$i]);
	  $parametrosDet[] = array('ImportePago'  => $datos[1],
							   'Descuento'    => $datos[2],
							   'ClvCT'        => '',
							   'Cuenta'       => '',
							   'FechaValor'   => '',
							   'CentroCostos' => '',
							   'Documento'    => $datos[0],
							   'CentroBenef'  => '');
	}
	$parametrosCrea = array(
        'Cabecera'    =>$parametrosCab,
        'PosicionDoc' =>$parametrosDet
    );
    $parametros = array (
        'MTReciboCaja'=>$parametrosCrea
    );
	
 $funcion = 'WSReciboCaja_Sync_Out';
     //Punto de salida de retorno sap
     $client->setEndpoint('http://192.168.1.15:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BC_Integra&receiverParty=&receiverService=&interface=WSReciboCaja_Sync_Out&interfaceNamespace=urn%3Adfroma.com.co%3Aintegra%3AreciboCaja');
    
   $result = $client->call($funcion, $parametros);
   $err2 = $client->getError();
    if ($err2){
      echo 'Error en Call : ' . $err2 ; 
    }else{
	  if(trim($result['NumeroDocumento'])==''){//error al guardar el pedido
		   $datos = '';
		   for($i=0;$i<count($result['Mensajes']);$i++){
				$array = $result['Mensajes'][$i];
				if($array['TipoM']=='E'){
					$datos .= utf8_encode(trim($array['TextoM'])).'-';
				}
			}
			echo $datos;
		}else{//pedido guardado perfectamente
		  conectar();
		  //ENCABEZADO
		  $sql = "INSERT INTO T_RECIBOS (NUMERO,USUARIO,CODIGO_SAP,ORGANIZACION_VENTAS,TEXTO_REFERENCIA,TEXTO_CABECERA,TEXTO_COMPENSACION)
		          VALUES('".trim($result['NumeroDocumento'])."','".$_SESSION['ses_Login']."','".$_POST['cliente']."','".$_POST['Sociedad']."',
				         '".strtoupper($_POST['referencia'])."','".strtoupper($_POST['TextoCabecera'])."',
						 '".strtoupper($_POST['TextoCompensa'])."')";
		  //DETALLE 
		      $sql_det = '';
			  //CUENTAS
			  for($i=0; $i<=count($cuentas)-1; $i++){
				  $datos = explode('|',$cuentas[$i]);
				  $cb = '';
				  if($datos[0] == '2815050503'){ $cb ='1V002';}
				  $sql_det .="INSERT INTO T_RECIBOS_DETALLE(NUMERO,IMPORTE,DESCUENTO,CUENTA,FECHA_VALOR,DOCUMENTO,CENTRO_BENEFICIO,TIPO)
							  VALUES('".trim($result['NumeroDocumento'])."','".$datos[1]."',0,'".$datos[0]."','".$datos[2]."','','".$cb."','C');"; 
			  }
			  //FACTURAS
			  for($i=0; $i<=count($documen)-1; $i++){
				  $datos = explode('|',$documen[$i]);
				  $sql_det .="INSERT INTO T_RECIBOS_DETALLE(NUMERO,IMPORTE,DESCUENTO,CUENTA,FECHA_VALOR,DOCUMENTO,CENTRO_BENEFICIO,TIPO)
							  VALUES('".trim($result['NumeroDocumento'])."','".$datos[1]."','".$datos[2]."','','".date('Y-m-d')."','".$datos[0]."','','F');";
		   	   }
			//----------------------------------------------------------------------------------------------------------------------------------   
		  
		   mssql_query($sql);
		   mssql_query($sql_det);
		   mssql_close();
		   echo trim($result['NumeroDocumento']);
		}
	}

?>