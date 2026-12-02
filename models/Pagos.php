<?php 
 require(dirname(__FILE__) . '/openpay/Openpay.php');

include('funciones.php');
session_start();
conectar();

switch($_POST['op']){

	
 case 'ValidarPagos':{
     
/*ENTORNO DE PRUEBAS*/	 
//$openpay = Openpay::getInstance('mbq4wbhlkbzyrdsxz4bv', 'sk_3b6bbb5cd05f4f71b68cae654721fe62', 'CO');
$openpay = Openpay::getInstance('mvijfc4bcmqodphboqi9', 'sk_d6477426a98a4f39937ecbc2548ba621', 'CO');
/*ENTORNO PRODUCTIVO*/
//$openpay = Openpay::getInstance('mvijfc4bcmqodphboqi9', 'sk_d6477426a98a4f39937ecbc2548ba621', 'CO');
$customer = array(
    'name' 				=> $_POST['nombre_pagador'],
    'last_name' 		=> $_POST['apellido_pagador'],
    'email' 			=> $_POST['email_pagador'],
    'phone_number' 		=> $_POST['telefono_pagador'],
    'requires_account'	=> false,
    'customer_address' 	=> array(
								'department' => $_POST['departamento_pagador'],
								'city' => $_POST['ciudad_pagador'],
								'additional' => $_POST['direccion_pagador']
								)
); 
$pseRequest = array(
    'country' => 'COL',
     'amount' => $_POST['valor_pagador'],
    'currency' => 'COP',
    'description' => 'Abono a valores cliente por pse',
    'order_id' => 'trid-'.$_POST['id'],
    'iva' => 0,
    'customer' => $customer
); 
  $pse = $openpay->pses->create($pseRequest);
  echo json_encode($pse->{'serializableData'});
 }break;	
		
		 

 case 'Pagos':{
     
/*ENTORNO DE PRUEBAS*/	 
//$openpay = Openpay::getInstance('mbq4wbhlkbzyrdsxz4bv', 'sk_3b6bbb5cd05f4f71b68cae654721fe62', 'CO');
/*ENTORNO PRODUCTIVO*/
$openpay = Openpay::getInstance('mvijfc4bcmqodphboqi9', 'sk_d6477426a98a4f39937ecbc2548ba621', 'CO');
$customer = array(
    'name' 				=> $_POST['nombre_pagador'],
    'last_name' 		=> $_POST['apellido_pagador'],
    'email' 			=> $_POST['email_pagador'],
    'phone_number' 		=> $_POST['telefono_pagador'],
    'requires_account'	=> false,
    'customer_address' 	=> array(
								'department' => $_POST['departamento_pagador'],
								'city' => $_POST['ciudad_pagador'],
								'additional' => $_POST['direccion_pagador']
								)
); 
$pseRequest = array(
    'country' => 'COL',
    'amount' => $_POST['valor_pagador'],
    'currency' => 'COP',
    'description' => 'Abono a valores cliente por pse',
    'order_id' => $_POST['id'],
    'iva' => 0,
    'customer' => $customer
); 
  $pse = $openpay->pses->create($pseRequest);
  echo json_encode($pse->{'serializableData'});
 }break;
		
 case 'Guardar_token':{
	 $id=0;
    $sp   = mssql_init('P_PAGOS_PSE');
	        mssql_bind($sp, '@OP', $_POST["opcion"], SQLVARCHAR, false, false);	
	        mssql_bind($sp, '@ID_ACT', $_POST["id_act"], SQLVARCHAR, false, false);	
	        mssql_bind($sp, '@COD_SAP', $_POST["codigo_sap"], SQLVARCHAR, false, false);	
			mssql_bind($sp, '@NOMBRE_P', $_POST["nombre_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@APELLIDO_P', $_POST["apellido_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@EMAIL_P', $_POST["email_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@TELEFONO_P', $_POST["telefono_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@DEPARTAMENTO', $_POST["departamento_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@CIUDAD', $_POST["ciudad_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@DIRECCION', $_POST["direccion_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@VALOR', $_POST["valor_pagador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@ESTADO', $_POST["estado_p"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@CLAVE_RASTREO', $_POST["clave_rastreo"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@IDENTIFICADOR', $_POST["identificador"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@REFERENCIA', $_POST["referencia"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@FECHA', $_POST["fecha"], SQLVARCHAR, false, false); 
			mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
     $r   = mssql_execute($sp);
 	 echo  $id ;
	 mssql_close();
 }break;
case 'B_PAGOS':{
	$sql = "SELECT TOP 10 *, estado_transaccion=(select top 1 status from t_log_pse tlpse  where tlpse.order_id=tpse.id order by tlpse.operation_date desc ) FROM  T_PAGOS_PSE tpse  
WHERE  tpse.CODIGO_SAP= '".$_POST['codigo']."'
			ORDER BY ID DESC";
	echo json_encode(GenerarArray($sql,""));
    mssql_close();
 }break;		
		
}

?>