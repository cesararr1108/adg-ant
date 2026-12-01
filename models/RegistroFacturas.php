<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
	
	case "P_FACTURAS_REGISTRO_S":
	//variables 
	$oficina    =$_POST["oficina"];
	$cod_sap_ven=$_POST["cod_sap_ven"];
	$cod_sap_cli=$_POST["cod_sap_cli"];
	$fecha_ini  =$_POST["fecha_ini"];
	$fecha_fin  =$_POST["fecha_fin"];
	//verifico si es todas las oficinas o una en especifico
	if($oficina==0){// si es 0 son todas las oficinas
		if($_POST["org"]==1000){
		  // debe ser 1100 y 1200
		  $oficina="1100,1200";
		}else{
		  	$oficina="2100,2200";
		}
	}
	$tipo=trim($_POST["tipo"]);
	///

	///
	$sql="  SELECT DISTINCT
			ISNULL(T.NOMBRES,T.RAZON_COMERCIAL) AS CLIENTE,
			F.NUMERO_FACTURA,
            CAST(F.FECHA_FIN AS DATE) AS FECHA_FACTURA,
			ISNULL(R.FECHA_REGISTRO,'') AS FECHA_REGISTRO,
            ISNULL(UC.LOGIN,'') AS USUARIO_REGISTRO,
            
            ISNULL(R.FECHA_FINALIZADO,'') AS FECHA_FINALIZADO,
            ISNULL(UF.LOGIN,'') AS USUARIO_FINALIZADO,

			ISNULL(R.ESTADO,'X') AS ESTADO,
			ISNULL(R.ID,0) AS ID_REG
			FROM T_PEDIDOS_FACTURA F
			INNER JOIN T_PEDIDOS_FACTURA_DETALLE FD ON F.NUMERO_FACTURA=FD.NUMERO_FACTURA 
			INNER JOIN T_PEDIDOS                 P  ON P.NUMERO=FD.NUMERO_PEDIDO
			INNER JOIN T_TERCEROS                T  ON T.CODIGO_SAP=P.CODIGO_SAP
			INNER JOIN T_TERCEROS_ORGANIZACION   T2 ON T.CODIGO_SAP=T2.CODIGO_SAP AND T2.ORGANIZACION_VENTAS='".$_POST["org"]."'
			INNER JOIN T_TERCEROS                V  ON V.CODIGO_SAP=T2.CODIGO_VENDEDOR
			LEFT  JOIN T_REGISTRO_FACTURAS       R  ON R.NUMERO_FACTURA=FD.NUMERO_FACTURA ";

			if($tipo=='r'){
				$sql.=" AND R.ESTADO <>'D' ";
			} 
			
     $sql.="LEFT  JOIN T_USUARIOS                UC  ON UC.ID=R.ID_USUARIO_REGISTRO
            LEFT  JOIN T_USUARIOS                UF  ON UF.ID=R.ID_USUARIO_FINALIZADO
			
			WHERE P.ORGANIZACION_VENTAS  IN(".$_POST["org"].") ";
			
			if($cod_sap_ven!=0){
				$sql.=" AND  V.CODIGO_SAP=".$cod_sap_ven;
			}
			$sql.=" AND CAST(F.FECHA_FIN AS DATE)>=CAST('".$fecha_ini."' AS DATE) AND CAST(F.FECHA_FIN AS DATE)<=CAST('".$fecha_fin."' AS DATE)";
			// verifico si es un cliente especifico
			if($cod_sap_cli!=0){
				$sql.=" AND T.CODIGO_SAP=".$cod_sap_cli;
			}
			//
			if($tipo=='v')
			{
				 $sql.=" AND R.ESTADO ='D'  ";
			}

			$sql.="  ORDER BY
                       ISNULL(T.NOMBRES,T.RAZON_COMERCIAL)";
	//echo $sql;
    $query = GenerarArray($sql,"");
	echo json_encode($query);			
	
	break;
	case "CARGAR_VEN":
	  
	  if($_POST["oficina"]==0){
		  if($_POST["org"]==2000){
		     $oficina="2100,2200";
		  }else{
			 $oficina="1100,1200"; 
		  }
	  }else{
		    $oficina=$_POST["oficina"];  
	  }
	  $sql=" select
             t.codigo_sap,
             t.nombres ,
             u.ID as id_user
          from t_usuarios u
            inner join t_terceros  t on(t.codigo_sap=u.codigo_sap)
          where u.ID_DPTO=3 and  u.ESTADO='A' AND U.OFICINA_VENTAS IN(".$oficina.")
          order by
          t.nombres ";
    $query = GenerarArray($sql,"");
	echo json_encode($query);
    mssql_close();
	break;
	case "P_REGISTRO_FACTURAS_I":
	
	      $numero =$_POST["numero"];
		  $oficina=$_POST["oficina"];
		  $estado =trim(strtoupper($_POST["estado"])); 
		  $id=0;
		  $id_usuario=$_POST["id_usuario"];
           $sp  = mssql_init('P_REGISTRO_FACTURAS_I');
				  mssql_bind($sp, '@NUMERO_FACTURA'      , (QuitarCaracter($numero))    ,SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@OFICINA_VENTAS'      , (QuitarCaracter($oficina))   ,SQLVARCHAR, false, false);
				  mssql_bind($sp, '@ID_USUARIO_REGISTRO',           $id_usuario         ,SQLINT4,    false, false); 
				  mssql_bind($sp, '@ESTADO'      ,         (QuitarCaracter($estado))   ,SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
				   
		   $r   = mssql_execute($sp);
		   $d=array();
		   if($id>0){
			  echo $id;
		   }else{
			   echo 0;
		   }
     mssql_close();
	break;
	case "BUSCAR_FACTURA_REGISTRO":
	      $num=trim($_POST["num"]);
		  $sql="SELECT 
		           V.NUMERO_FACTURA,
				   V.OFICINA_VENTAS
				   FROM V_FACTURACION V
				  
				WHERE V.NUMERO_FACTURA='".$num."'";
		 $query = GenerarArray($sql,"");
		 echo json_encode($query);
	break;
	case "BUSCAR_FACTURA":
        	$numero=trim($_POST["numero"]);
	        $sql="SELECT DISTINCT
						C.NOMBRES AS CLIENTE,
						V.NOMBRES AS VENDEDOR,
						PD.NUMERO_FACTURA
						FROM T_REGISTRO_FACTURAS R
						INNER JOIN T_PEDIDOS_FACTURA_DETALLE PD ON(PD.NUMERO_FACTURA=R.NUMERO_FACTURA)
						INNER JOIN T_PEDIDOS                 P  ON P.NUMERO=PD.NUMERO_PEDIDO 
						INNER JOIN T_TERCEROS                C  ON C.CODIGO_SAP=P.CODIGO_SAP
						INNER JOIN T_TERCEROS_ORGANIZACION   T  ON T.CODIGO_SAP=C.CODIGO_SAP
						INNER JOIN T_TERCEROS                V  ON V.CODIGO_SAP=T.CODIGO_VENDEDOR
						WHERE R.NUMERO_FACTURA='".$numero."' ";
			 $query = GenerarArray($sql,"");
			 echo json_encode($query);      
	break;
	case "T_REGISTRO_FACTRAS_S":
  $num=trim($_POST["num"]);
		  $sql="SELECT 
		           V.ID
				   FROM T_REGISTRO_FACTURAS V
				WHERE V.NUMERO_FACTURA='".$num."'";
		 $query = GenerarArray($sql,"");
		 echo json_encode($query);	      
	break;
	case "L_T_REGISTRO_FACTURAS":
	       $sql="SELECT DISTINCT
						C.NOMBRES AS CLIENTE,
						V.NOMBRES AS VENDEDOR,
						PD.NUMERO_FACTURA,
						R.FECHA_REGISTRO
						
						FROM T_REGISTRO_FACTURAS R
						INNER JOIN T_PEDIDOS_FACTURA_DETALLE PD ON(PD.NUMERO_FACTURA=R.NUMERO_FACTURA)
						INNER JOIN T_PEDIDOS                 P  ON P.NUMERO=PD.NUMERO_PEDIDO 
						INNER JOIN T_TERCEROS                C  ON C.CODIGO_SAP=P.CODIGO_SAP
						INNER JOIN T_TERCEROS_ORGANIZACION   T  ON T.CODIGO_SAP=C.CODIGO_SAP
						INNER JOIN T_TERCEROS                V  ON V.CODIGO_SAP=T.CODIGO_VENDEDOR
						WHERE  R.ESTADO='D' AND R.ID_USUARIO_REGISTRO=".$_SESSION["ses_Id"]." order by R.FECHA_REGISTRO" 
						;
			
			 $query = GenerarArray($sql,"");
			 echo json_encode($query);  
	break;
	case "P_REGISTRO_FACTURAS_U":
	      $estado=trim(strtoupper($_POST["estado"]));
		  $id_det=$_POST["id"];

	      $udpdate="UPDATE T_REGISTRO_FACTURAS SET ESTADO='".$estado."',FECHA_FINALIZADO=GETDATE(),ID_USUARIO_FINALIZADO=".$_SESSION["ses_Id"]." WHERE ID=".$id_det ;
		  $result = mssql_query($udpdate);
		  if($result){
			  echo $id_det;
		  }else{
		      echo 0;
		  }
	break;
	case "P_REGISTRO_FINALIZADOS":
                $sql="SELECT 
				        R.FECHA_FINALIZADO,
						U.LOGIN AS USUARIO_FINALIZADO,
						R.FECHA_REGISTRO,
						UC.LOGIN AS USUARIO_REGISTRO

						FROM T_REGISTRO_FACTURAS R
						LEFT JOIN T_USUARIOS UC ON UC.ID=R.ID_USUARIO_REGISTRO
						LEFT JOIN T_USUARIOS U ON  U.ID =R.ID_USUARIO_FINALIZADO
						
						WHERE R.ID=".$_POST["id"] ;
			 $query = GenerarArray($sql,"");
			 echo json_encode($query);  	          
	break;
}
?>