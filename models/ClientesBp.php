<?php
session_start();
include("funciones.php");
conectar();

switch($_POST["op"]){
		
	case "S":

			$codigo=$_POST["codigo_sap"];

			$sp = mssql_init('Sp_clientes_Extendidos');
				  mssql_bind($sp, '@CODIGO_SAP', $codigo, SQLVARCHAR, false, false);

			$r   = mssql_execute($sp);

			$datos=array();


			 while ($row = mssql_fetch_array($r)){

				 $datos[]=array(
					 'codigo_sap'		=>$row["CODIGO_SAP"],
					 'nit'				=>$row["NIT"],
					 'nombres'			=>utf8_encode($row["NOMBRES"]),
					 'razon_comercial'	=>utf8_encode($row["RAZON_COMERCIAL"]),
					 'lista'			=>$row["LISTA"],
					 'ciudad'			=>utf8_encode($row["CIUDAD"])
				 );

			 }
		
		echo json_encode($datos);

	break;		
}

 

?>