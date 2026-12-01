<?php
include('funciones.php'); 
session_start();
conectar();
switch($_POST['op']){
        case 'AddMaterial':{
 			$sp = mssql_init('P_SEPARACION_MATERIALES'); 
				  mssql_bind($sp, '@OT' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: OP");
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALAMCEN");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@UBICACION',$_POST['ubicacion'],SQLVARCHAR,false,false) or die("ERROR EN: UBICACION");
 				  mssql_bind($sp, '@EAN',$_POST['material'],SQLVARCHAR,false,false) or die("ERROR EN: EAN");
 			 $r  = mssql_execute($sp);
  		    echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'AddCanasta':{
		    $respuesta = ''; 
			$sp = mssql_init('P_SEPARACION_CANASTAS');
				  mssql_bind($sp, '@COD_CANASTA' ,str_replace(' ', '', $_POST['cod_canasta']),SQLVARCHAR,false,false) or die("ERROR EN: CODIGO CANASTA, Procedure AddCanasta");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: OP, Procedure AddCanasta");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLINT4,false,false) or die("ERROR EN: ID USUARIO, Procedure AddCanasta");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE, Procedure AddCanasta");
				  mssql_bind($sp, '@OT',$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: OT, Procedure AddCanasta");
				  mssql_bind($sp, '@ALMACEN',$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN, Procedure AddCanasta");
 				  mssql_bind($sp, '@RESPUESTA'  ,$respuesta,SQLVARCHAR,true,false);
			$r  = mssql_execute($sp);
         // echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'EnviarCanastaConsolidador':{
		    $id_err = ''; 
			$sp = mssql_init('P_SEPARACION_CANASTAS');
				  mssql_bind($sp, '@COD_CANASTA' ,str_replace(' ', '', $_POST['cod_canasta']),SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLINT4,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@OT',$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@ALMACEN',$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN, Procedure EnviarCanastaConsolidador");
 				  mssql_bind($sp, '@RESPUESTA'  ,$respuesta,SQLVARCHAR,true,false);
			$r  = mssql_execute($sp);
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'EliminaCanasta':{
		    $id_err = ''; 
			$sp = mssql_init('P_SEPARACION_CANASTAS');
				  mssql_bind($sp, '@COD_CANASTA' ,str_replace(' ', '', $_POST['cod_canasta']),SQLVARCHAR,false,false) or die("ERROR EN: COD CANASTA");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: OP");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLINT4,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@OT',$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: OT");
				  mssql_bind($sp, '@ALMACEN',$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN, Procedure AddCanasta");
 				  mssql_bind($sp, '@RESPUESTA'  ,$respuesta,SQLVARCHAR,true,false);
			$r  = mssql_execute($sp);
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
	case 'Carga_Canastas':{
			$sql="SELECT
			        TSC.ID,
			        TSC.CANASTA,
                    TSC.ESTADO,
					TSC.CALLE_CONSOLIDADO,
					TSC.CALLE,
					TU.LOGIN
					FROM T_SEPARACION_CANASTAS TSC
					INNER JOIN T_USUARIOS TU ON TU.ID=ID_USR 
					WHERE 
					TSC.OT = '".$_POST['ot']."' AND  
					TSC.ID_USR = '".$_POST['id_usr']."' AND  
					TSC.ALMACEN = '".$_POST['almacen']."' 
                    ORDER BY TSC.ESTADO, TSC.CANASTA DESC";
			echo json_encode(GenerarArray($sql,""));
			mssql_close();
		}break;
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
		case 'Validar_ubicacion':{
				$sql="SELECT COUNT(t.POSICION_OT) pendiente_en_ubicacion
						FROM T_SEPARACION_OT_DETALLE t
						WHERE
						t.NUMERO_OT='".$_POST['ot']."' and
						t.UBICACION_PROCEDE='".$_POST['ubicacion']."' AND 
						--SUBSTRING(T.UBICACION_PROCEDE,0,4)='".$_POST['ubicacion']."'
						t.ID_USR='".$_POST['id_usr']."' and
						t.CANTIDAD>t.CANTIDAD_SEPARADA";
				echo json_encode(GenerarArray($sql,""));
				mssql_close();
			}break;
        
	case 'productos':{
		$id_err = '';
		//ERR 0 : SIN ERROR
		//ERR 1 : NO EXISTE O FUE SEPARADO
		//ERR 2 : EL USUARIO TIENE OT PENDIENTES POR FINALIZAR
		//Procedimiento que verifica si el pedido ya fue separado de no ser asi lo inicia.
		$sp = mssql_init('P_SEPARACION_S3');
			  mssql_bind($sp, '@NUMERO' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO OT");
			  mssql_bind($sp, '@ID_USR' ,$_POST['usu'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
			  mssql_bind($sp, '@ALMACEN',$_POST['alm'],SQLVARCHAR,false,false) or die("ERROR EN: BODEGA");
			  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
			  //mssql_bind($sp, '@OPCION' ,$_POST['opc'],SQLINT4,false,false) or die("ERROR EN: OPCION");
			  //mssql_bind($sp, '@IDERR'  ,$id_err,SQLINT4,true,false);
		  $r  = mssql_execute($sp);
				if($id_err == 0){
		 echo json_encode(GenerarArray($r,"SP"));
		}else if($id_err == 1){
		  echo 1;
		}else{
		  echo 2;
		}			
		mssql_close();
		//corregido multi calle en js y PROCEDURE DEL Modelo*
}break;


case 'finalizar':{
	
	$sp = mssql_init('P_FINALIZAR_SEPARACION');
			  mssql_bind($sp, '@NUMERO' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO OT");
			  mssql_bind($sp, '@ID_USR' ,$_POST['usu'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
			  mssql_bind($sp, '@ALMACEN',$_POST['alm'],SQLVARCHAR,false,false) or die("ERROR EN: BODEGA");
			  mssql_bind($sp, '@CALLE',$_POST['Calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
		   $r  = mssql_execute($sp);
		  $datos = array();
		  if($r){
			$datos = array(
				'status' => true,
				'msj' => 'La OT se finalizo correctamente'
			);
		  }else{
			$datos = array(
				'status' => false,
				'msj' => 'Error al intentar finalizar la OT'
			);
		  }
		  echo json_encode($datos);
	      mssql_close(); 
 }break;
 case 'BuscarPedidos':{
	//CARGO TODAS LAS OT QUE ESTEN PENDIENTES POR INICIAR SU SEPARACION.
		$top = '';
	/* if($_POST['All'] != 0){
	    $top = "TOP 1"; 
	 }*/
	  $sql="SELECT TOP 1
    O.NUMERO_OT,
    O.FECHA_CREACION,
    O.HORA_CREACION,
    UPPER(ISNULL(I.CIUDAD, T.CIUDAD)) AS CIUDAD,
    P.NUMERO,
    UPPER(ISNULL(P.NOTAS, '-')) AS NOTAS,
    O.PRIORIDAD
FROM T_SEPARACION_OT O WITH (NOLOCK)
INNER JOIN T_SEPARACION_OT_DETALLE D WITH (NOLOCK) 
    ON D.NUMERO_OT = O.NUMERO_OT
LEFT JOIN T_PEDIDOS_TMP P WITH (NOLOCK) 
    ON P.NUMERO_SAP = D.PEDIDO
LEFT JOIN T_TERCEROS_DIR I WITH (NOLOCK) 
    ON I.ID = P.CODIGO_DIRECCION
LEFT JOIN T_PEDIDOS S WITH (NOLOCK) 
    ON S.NUMERO = D.PEDIDO
LEFT JOIN T_TERCEROS T WITH (NOLOCK) 
    ON T.CODIGO_SAP = S.CODIGO_SAP
WHERE 
    O.NUMERO_FACTURA IS NULL AND
    O.ALMACEN = '".$_POST['alm']."' AND 
    O.CONFIRMADO = 0 AND
    D.ANULADO = 0 AND 
    D.ID_USR IS NULL AND 
    O.FECHA_CREACION >= DATEADD(DAY, -3, CAST(GETDATE() AS DATE)) AND
    O.CLASE_MOVIMIENTO = '601' AND
    O.MULTIPICKING = 'Y' AND 
    LEFT(D.UBICACION_PROCEDE, 3) in (".$_POST['Calle'].")  
GROUP BY
    O.NUMERO_OT,
    O.FECHA_CREACION,
    O.HORA_CREACION,
    UPPER(ISNULL(I.CIUDAD, T.CIUDAD)),
    P.NUMERO,
    P.NOTAS,
    O.PRIORIDAD
ORDER BY
    O.PRIORIDAD DESC,
    O.FECHA_CREACION ASC,
    O.HORA_CREACION ASC;";
	 echo json_encode(GenerarArray($sql,""));
	 mssql_close(); 
	}break;
    case 'BuscarSinFin':{
		//CARGO OT QUE AUN SE ENCUENTRAN PENDIENTES POR TERMINAR POR EL USUARIO.
	     $sql ="SELECT 
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION,
				TSAP.UBICACION AS UBICACION_ASIGNADA
			 FROM T_SEPARACION_OT_DETALLE D
             INNER JOIN T_SEPARACION_OT O ON  (D.NUMERO_OT=o.NUMERO_OT)
             LEFT JOIN T_SEPARACION_ASIGNACION_PICKING tsap ON TSAP.NUMERO_OT=O.NUMERO_OT AND  TSAP.ALMACEN=O.ALMACEN  
			 WHERE 
				D.ID_USR ='".$_POST['usu']."' AND 
				--SUBSTRING(D.UBICACION_PROCEDE,0,4) in (".$_POST['calle'].") AND
				--D.FIN IS NULL AND
				D.STATUS=0 AND
				ISNULL(D.ANULADO,0) = 0 AND 
				CAST(O.FECHA_CREACION AS DATE) >= CAST(GETDATE()-3 AS DATE) AND
				O.MULTIPICKING='Y' AND
				O.ALMACEN = '".$_POST['alm']."'
             GROUP BY 
                O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION,
				TSAP.UBICACION
			 ORDER BY
				O.FECHA_CREACION,
				O.HORA_CREACION DESC
				";
	  echo json_encode(GenerarArray($sql,""));
	  mssql_close(); 
	}break;
}
?>