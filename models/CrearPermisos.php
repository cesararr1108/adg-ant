<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
   
   case "1"://print_r($_POST);
             $sql="SELECT ID,TITULO,DESCRIPCION FROM T_PERMISOS ";
			 if($_POST["dato"]!="0"){
				 $sql.= " WHERE ID=".$_POST["dato"];
			 }
			 $sql.=" ORDER BY FECHA_CREACION";
			 $Query=GenerarArray($sql,"");
			 echo json_encode($Query);
   mssql_close();
   break;
   case "2":
        
			   $titulo     =$_POST["Titulo"];
			   $descripcion=$_POST["Descripcion"];
			   $sp  = mssql_init('P_PERMISOS_I');
			    mssql_bind($sp, '@TITULO', strtoupper(QuitarCaracter($titulo)) , SQLVARCHAR, false, false);  
				mssql_bind($sp, '@DESCRIPCION', strtoupper(QuitarCaracter($descripcion)) , SQLVARCHAR, false, false); 
	            mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
					   
			   $r   = mssql_execute($sp);
			   if($id>0){
				  echo $id; 
			   }else{
				   echo 0;
			   }
   mssql_close();
   break;
   case "3":
               $id=$_POST["IdPer"];
			   $titulo     =$_POST["Titulo"];
			   $descripcion=$_POST["Descripcion"];
			   $sp  = mssql_init('P_PERMISOS_U');
			    mssql_bind($sp, '@ID', $id, SQLINT4, false, false);
			    mssql_bind($sp, '@TITULO', strtoupper(QuitarCaracter($titulo)) , SQLVARCHAR, false, false);  
				mssql_bind($sp, '@DESCRIPCION', strtoupper(QuitarCaracter($descripcion)) , SQLVARCHAR, false, false); 
					   
			   $r   = mssql_execute($sp);
			   echo $id;
   mssql_close();	
   break;
   case "4":
              $sql="SELECT TOP 1 ID FROM T_MODULOS_PERMISOS WHERE PERMISOS_ID=".$_POST["id"];
			  //echo $sql;
			  $q = GenerarArray($sql,"");
			  
			  if(count($q)>0){
				  echo 2;
			  }else{
				   $delete="DELETE FROM T_PERMISOS WHERE ID=".$_POST["id"];
				   $q1 = mssql_query($delete);
				   if($q1){
					  echo 1; 
				   }else{
				      echo 0;
				   }
			  }
   mssql_close();	        
   break;
}

?>