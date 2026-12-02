<?php
session_start();
require_once('funciones.php');
conectar();
//print_r($_POST);
switch($_POST["op"]){
	
	case "proc_Close_UP_IMS_FACMES":
	                $sp  = mssql_init('proc_Close_UP_IMS');
							mssql_bind($sp, '@fecIni',       mb_strtoupper(Formato_Fecha_M_D_A($_POST["fecIni"]), "UTF-8"), SQLVARCHAR, false, false);	
							mssql_bind($sp, '@fecFin',       mb_strtoupper(Formato_Fecha_M_D_A($_POST["fecFin"]), "UTF-8"), SQLVARCHAR, false, false);
							mssql_bind($sp, '@organizacion', mb_strtoupper($_POST["Org"], "UTF-8"),    SQLINT4, false, false);
							mssql_bind($sp, '@oficina',      mb_strtoupper($_POST["Ofc"], "UTF-8"),    SQLINT4, false, false);
												   
					 $r   = mssql_execute($sp);
					
			
					echo json_encode(GenerarArray($r,'SP'));
					 mssql_close();
	break;
	case "proc_Close_UP_IMS_MAECLI":
	                $sp  = mssql_init('proc_Close_UP_IMS_MAECLI');
							mssql_bind($sp, '@fecIni',       mb_strtoupper(Formato_Fecha_M_D_A($_POST["fecIni"]), "UTF-8"), SQLVARCHAR, false, false);	
							mssql_bind($sp, '@fecFin',       mb_strtoupper(Formato_Fecha_M_D_A($_POST["fecFin"]),  "UTF-8"), SQLVARCHAR, false, false);
							mssql_bind($sp, '@organizacion', mb_strtoupper($_POST["Org"], "UTF-8"),    SQLINT4, false, false);
							mssql_bind($sp, '@oficina',      mb_strtoupper($_POST["Ofc"], "UTF-8"),    SQLINT4, false, false);
												   
					 $r   = mssql_execute($sp);
		
					 //echo  count($query);
					 echo json_encode(GenerarArray($r,'SP'));
					 mssql_close();
	break;
	case "proc_Close_UP_IMS_MAEPRO":
	                $sp  = mssql_init('proc_Close_UP_IMS_MAEPRO');
							mssql_bind($sp, '@fecIni',       mb_strtoupper(Formato_Fecha_M_D_A($_POST["fecIni"]), "UTF-8"), SQLVARCHAR, false, false);	
							mssql_bind($sp, '@fecFin',       mb_strtoupper(Formato_Fecha_M_D_A($_POST["fecFin"]) , "UTF-8"), SQLVARCHAR, false, false);
							mssql_bind($sp, '@organizacion', mb_strtoupper($_POST["Org"], "UTF-8"),    SQLINT4, false, false);
							mssql_bind($sp, '@oficina',      mb_strtoupper($_POST["Ofc"], "UTF-8"),    SQLINT4, false, false);
												   
					 $r   = mssql_execute($sp);
				
					 //echo  count($query);
					 echo json_encode(GenerarArray($r,'SP'));
					 mssql_close();
	break;
}
?>