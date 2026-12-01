<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
 case 'I_TRANSPORTADOR':{
  $id  = 0;
  $sp  = mssql_init('P_TRANSPORTADOR_I');
         mssql_bind($sp, '@ORGANIZACION_VENTAS', QuitarCaracter($_POST['org']),SQLVARCHAR, false, false);	
		 mssql_bind($sp, '@OFICINA_VENTAS',      QuitarCaracter($_POST['oficina']), SQLVARCHAR, false, false);
	     mssql_bind($sp, '@NIT',                 QuitarCaracter($_POST['nit']), SQLINT4, false, false);
	     mssql_bind($sp, '@NOMBRES',             QuitarCaracter(strtoupper($_POST['nombres'])), SQLVARCHAR,false, false);
		 mssql_bind($sp, '@RAZON_COMERCIAL',     QuitarCaracter(strtoupper($_POST['razon'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@DPTO_CODIGO',         QuitarCaracter(strtoupper($_POST['dpto'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@MPIO_CODIGO',         QuitarCaracter(strtoupper($_POST['mpio'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@CELULAR',             QuitarCaracter($_POST['celular']), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@VEHICULO',            QuitarCaracter(strtoupper($_POST['vehiculo'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@PLACA',               QuitarCaracter(strtoupper($_POST['placas'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@BLOQUEO_PLANILLA',    QuitarCaracter(strtoupper($_POST['bplanilla'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@TIPO_T_ID',                 QuitarCaracter($_POST['tipo_t']), SQLINT4, false, false);
	     mssql_bind($sp, '@ID',                  $id, SQLINT4, true, false);				    
  $r   = mssql_execute($sp);
  if($id>0){
	 echo $id; 
  }else{
	 echo 0;
  }
 mssql_close();
 }break;
  case 'U_TRANSPORTADOR':{
  $sp  = mssql_init('P_TRANSPORTADOR_U');
         mssql_bind($sp, '@ORGANIZACION_VENTAS', QuitarCaracter($_POST['org']),SQLVARCHAR, false, false);	
		 mssql_bind($sp, '@OFICINA_VENTAS',      QuitarCaracter($_POST['oficina']), SQLVARCHAR, false, false);
	     mssql_bind($sp, '@NIT',                 QuitarCaracter($_POST['nit']), SQLINT4, false, false);
	     mssql_bind($sp, '@NOMBRES',             QuitarCaracter(strtoupper($_POST['nombres'])), SQLVARCHAR,false, false);
		 mssql_bind($sp, '@RAZON_COMERCIAL',     QuitarCaracter(strtoupper($_POST['razon'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@DPTO_CODIGO',         QuitarCaracter(strtoupper($_POST['dpto'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@MPIO_CODIGO',         QuitarCaracter(strtoupper($_POST['mpio'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@CELULAR',             QuitarCaracter($_POST['celular']), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@VEHICULO',            QuitarCaracter(strtoupper($_POST['vehiculo'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@PLACA',               QuitarCaracter(strtoupper($_POST['placas'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@BLOQUEO_PLANILLA',    QuitarCaracter(strtoupper($_POST['bplanilla'])), SQLVARCHAR, false, false);
		 mssql_bind($sp, '@TIPO_T_ID',           QuitarCaracter($_POST['tipo_t']), SQLINT4, false, false);
	     mssql_bind($sp, '@ID',                  QuitarCaracter(strtoupper($_POST['id'])), SQLINT4, false, false);				    
  $r   = mssql_execute($sp);
  if($r){
	 echo 1; 
  }else{
	 echo 0;
  }
 mssql_close();
 }break;
 case 'S_TRANSPORTADOR':{
	 $sp  = mssql_init('P_TRANSPORTADOR_S');
	        mssql_bind($sp, '@ORGANIZACION', QuitarCaracter($_POST['org']), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@OFICINA'     , QuitarCaracter($_POST['ofc']), SQLVARCHAR, false, false);			   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;
 case 'D_TRANSPORTADOR':{
   $sql = "DELETE FROM T_TRANSPORTADORES WHERE ID = '".$_POST['id']."'";
   if(mssql_query($sql)){
	 echo 1;
   }else{
     echo 0;
   }
 }break;
 case "S_TIPOS_T":
       $sql  ="SELECT * FROM T_TIPOS_TRANSPORTISTAS ORDER BY TIPO";
	   $Query=GenerarArray($sql,"");
	   echo json_encode($Query);
       mssql_close();
 break;
}

?>
