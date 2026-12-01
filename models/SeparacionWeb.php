<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case 'separador':{
			$sql="SELECT
			        U.ID,
					U.LOGIN,
					U.NOMBRES+' '+U.APELLIDOS AS NOMBRES
					FROM T_USUARIOS U 
					WHERE 
					U.OFICINA_VENTAS = '".$_POST['bodega']."' AND 
					U.ESTADO='A' AND U.ROLES_ID = 2";
			echo json_encode(GenerarArray($sql,""));
			mssql_close();
		}break;
	case 'productos':{
		    $id_err = '';
			//ERR 0 : SIN ERROR
            //ERR 1 : NO EXISTE O FUE SEPARADO
            //ERR 2 : EL USUARIO TIENE OT PENDIENTES POR FINALIZAR
		    //Procedimiento que verifica si el pedido ya fue separado de no ser asi lo inicia.
			$sp = mssql_init('P_SEPARACION_S2');
				  mssql_bind($sp, '@NUMERO' ,$_POST['num'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@ID_USR' ,$_POST['usu'],SQLINT4,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@ALMACEN',$_POST['alm'],SQLVARCHAR,false,false) or die("ERROR EN: BODEGA");
				  mssql_bind($sp, '@OPCION' ,$_POST['opc'],SQLINT4,false,false) or die("ERROR EN: OPCION");
				  mssql_bind($sp, '@IDERR'  ,$id_err,SQLINT4,true,false);
			$r  = mssql_execute($sp);
			if($id_err == 0){
			 echo json_encode(GenerarArray($r,"SP"));
			}else if($id_err == 1){
			  echo 1;
			}else{
			  echo 2;
			}			
			mssql_close();
	}break;
	case 'finalizar':{
		$sql = "UPDATE T_SEPARACION_OT SET FIN_PICKING = GETDATE() WHERE NUMERO_OT =".$_POST['cod'];
		if(mssql_query($sql)){
		   echo 1;
		}else{
		   echo 0;
		}
		mssql_close();
	}break;
	case 'BuscarPedidos':{
	 $top = '';
	 if($_POST['All'] != 0){
	    $top = "TOP 1"; 
	 }
	 $sql="SELECT ".$top."
	 			S.CODIGO_SAP,
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION,
				UPPER(ISNULL(I.CIUDAD,T.CIUDAD)) AS CIUDAD,
				--P.NUMERO,
                UPPER(ISNULL(P.NOTAS,'-')) AS NOTAS
			FROM T_SEPARACION_OT O 
			INNER JOIN T_SEPARACION_OT_DETALLE D ON D.NUMERO_OT = O.NUMERO_OT
			LEFT JOIN T_PEDIDOS_TMP P ON P.NUMERO_SAP = D.PEDIDO
			LEFT JOIN T_TERCEROS_DIR I ON I.ID = P.CODIGO_DIRECCION
            INNER JOIN T_PEDIDOS S ON S.NUMERO = D.PEDIDO
            LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP = S.CODIGO_SAP
			WHERE 
				O.ALMACEN = '".$_POST['alm']."' AND 
				ISNULL(O.CONFIRMADO,0) = 0 AND 
				ISNULL(O.ANULADO,0)    = 0 AND 
				ID_USR_PICKING IS NULL AND 
				CAST(O.FECHA_CREACION AS DATE) >= CAST(GETDATE()-4 AS DATE) AND
				O.CLASE_MOVIMIENTO = '601' AND 
				O.TIPO_SEPARACION IS NULL  
				AND O.MULTIPICKING is null
			GROUP BY
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION,
				UPPER(ISNULL(I.CIUDAD,T.CIUDAD)),
				--P.NUMERO,
                P.NOTAS,
  				S.CODIGO_SAP
			 ORDER BY
			    CASE WHEN S.CODIGO_SAP = '10245496' THEN 0 ELSE 1 END, 
			    O.FECHA_CREACION,
			    O.HORA_CREACION ASC";
	 echo json_encode(GenerarArray($sql,""));
	 mssql_close();
	}break;
    case 'BuscarSinFin':{
	  $sql ="SELECT 
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION
			 FROM T_SEPARACION_OT O 
			 WHERE 
				O.ID_USR_PICKING ='".$_POST['usu']."' AND 
				O.FIN_PICKING IS NULL AND 
				O.TIPO_SEPARACION IS NULL
			 ORDER BY
				O.FECHA_CREACION,
				O.HORA_CREACION DESC";
	  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
	}break;
}
?>