 
<?php

function conectar(){
 ini_set("display_errors",1);
 $servername='192.168.1.21';
 $username='Wcmc';
 $password='M0nter1a';
 $connection = mssql_connect($servername,$username, $password)or die("No se puede conectar con el servidor");
 mssql_select_db('MULTIROMA', $connection);
 return $connection;
}
 
 
 
file_put_contents(
  'registro.log', file_get_contents('php://input'). PHP_EOL,
  FILE_APPEND
);  

conectar();  
$data = json_decode(file_get_contents('php://input'), true);

$sw=0;

$caso='INSERT_LOG'; 
$sql = "INSERT INTO T_LOG_PSE ( type,
                        event_date,
                        id_transaction,
                        [authorization],
                        operation_type,
                        transaction_type,
                        status,
                        conciliated,
                        iva,
                        creation_date,
                        operation_date,
                        description,
                        error_message,
                        order_id,
                        customer_id,
                        due_date,
                        currency,
                        amount,
                        payment_method_type,
                        payment_method_url,
                        method)
                        VALUES(
								'".$data["type"]."',
								'".$data["event_date"]."',
								'".$data["transaction"]["id"]."',
								'".$data["transaction"]["authorization"]."',
								'".$data["transaction"]["operation_type"]."',
								'".$data["transaction"]["transaction_type"]."',
								'".$data["transaction"]["status"]."',
								'".$data["transaction"]["conciliated"]."',
								'".$data["transaction"]["iva"]."',
								'".$data["transaction"]["creation_date"]."',
								'".$data["transaction"]["operation_date"]."',
								'".$data["transaction"]["description"]."',
								'".$data["transaction"]["error_message"]."',
								'".$data["transaction"]["order_id"]."',
								'".$data["transaction"]["customer_id"]."',
								'".$data["transaction"]["due_date"]."',
								'".$data["transaction"]["currency"]."',
								'".$data["transaction"]["amount"]."',
								'".$data["transaction"]["payment_method"]["type"]."',
								'".$data["transaction"]["payment_method"]["url"]."',
								'".$data["transaction"]["method"]."')";
	
	if(mssql_query($sql)){
	 $sw=1;
	}else{
	 $sw=0;
	}
file_put_contents(
  'registro.log', $sw. PHP_EOL,
  FILE_APPEND
);  
 	 mssql_close();

 ?>