<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'B_CLIENTES_CREADOS':{
	 $sp  = mssql_init('P_TERCEROS_CREACION');
	        mssql_bind($sp, '@ORGANIZACION', mb_strtoupper($_POST["org"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@OFICINA', mb_strtoupper($_POST["oficina"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@FECHA_INI', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh_ini']), "UTF-8"), SQLVARCHAR, false, false);		
			mssql_bind($sp, '@FECHA_FIN', mb_strtoupper(Formato_Fecha_M_D_A($_POST['fh_fin']), "UTF-8"), SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
}
?>