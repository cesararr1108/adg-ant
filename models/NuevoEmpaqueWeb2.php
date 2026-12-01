<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){  
        
	case 'Auditoria':{
		$sql="
					SELECT
						te.*,
						ISNULL(af.estado,'N' )as estado_auditoria,
						ISNULL(TU.LOGIN,'NA') AS USUARIO_AUDITA
					FROM
						T_EMPAQUE TE
					LEFT JOIN T_AUDITORIA_FACTURACION_ENCABEZADO AF ON
						AF.NUMERO_FACTURA = TE.NUMERO_FACTURA
					LEFT JOIN T_USUARIOS tu ON TU.ID =AF.AUDITA
					WHERE
						TE.NUMERO_FACTURA = '".$_POST['factura']."' AND 
						TE.OFICINA_VENTAS = '".$_POST['oficina']."';
			";
			   echo json_encode(GenerarArray($sql,""));
				  mssql_close();
	}break;
	case 'Informacion_canastas':{ 
		$sp = mssql_init('P_EMPAQUE');
				   mssql_bind($sp, '@CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				   mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: opcion");
				   mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
			   $r  = mssql_execute($sp);
		  // echo $respuesta;
			echo json_encode(GenerarArray($r,"SP"));
			  mssql_close();
	 }break;
	 case 'Inicio_empaque_previo_2':{
		$sp = mssql_init('P_EMPAQUE');  
					mssql_bind($sp, '@CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
					mssql_bind($sp, '@NUEVO_ID_USR_EMPACADOR' ,$_POST['id_empaca'],SQLVARCHAR,false,false) or die("ERROR EN: opcion");
					mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: opcion");
					mssql_bind($sp, '@OTF' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: OTF");
					mssql_bind($sp, '@FACTURA' ,$_POST['factura'],SQLVARCHAR,false,false) or die("ERROR EN: FACTURA");
					mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
			   $r  = mssql_execute($sp);
		  // echo $respuesta;
			echo json_encode(GenerarArray($r,"SP"));
			  mssql_close();
	 }break;
	 case 'Inicio_empaque':{
		$sp = mssql_init('P_EMPAQUE');  
					mssql_bind($sp, '@CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
					mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: opcion");
					mssql_bind($sp, '@OTF' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: OTF");
					mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
			   $r  = mssql_execute($sp);
		  // echo $respuesta;
			echo json_encode(GenerarArray($r,"SP"));
			  mssql_close();
	 }break;
	 case 'Guardar_cajas_empaca':{
		$sp = mssql_init('P_EMPAQUE');  
					mssql_bind($sp, '@FACTURA' ,$_POST['factura'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
					mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: opcion");
					mssql_bind($sp, '@OTF' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: OTF");
					mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
					mssql_bind($sp, '@CAJAS' ,$_POST['cajas'],SQLINT4,false,false) or die("ERROR EN: CAJAS");
					mssql_bind($sp, '@PAQUETES' ,$_POST['paquetes'],SQLINT4,false,false)  or die("ERROR EN: PAQUETES");
			   $r  = mssql_execute($sp);
		  // echo $respuesta;
			echo json_encode(GenerarArray($r,"SP"));
			  mssql_close();
	 }break;
	 case 'Estado_empaque':{
		$sp = mssql_init('P_EMPAQUE');  
					mssql_bind($sp, '@FACTURA' ,$_POST['factura'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
					mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: opcion");
					mssql_bind($sp, '@OTF' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: OTF");
					mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
			   $r  = mssql_execute($sp);
		  // echo $respuesta;
			echo json_encode(GenerarArray($r,"SP"));
			  mssql_close();
	 }break;
        case 'Usuario_consolida':{
 			$sp = mssql_init('P_CONSOLIDADOR');
				  mssql_bind($sp, '@CANASTA' ,$_POST['canasta'],SQLVARCHAR,false,false) or die("ERROR EN: CANASTA");				  
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: OP");
 			 $r  = mssql_execute($sp);
         // echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'Informacion_canasta':{
 			$sp = mssql_init('P_CONSOLIDADOR');
				  mssql_bind($sp, '@CANASTA' ,$_POST['canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
 			 $r  = mssql_execute($sp);
         //echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'AddMaterial':{
 			$sp = mssql_init('P_SEPARACION_MATERIALES');
				  mssql_bind($sp, '@OT' ,$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@CANTIDAD_S',$_POST['can_separada'],SQLINT4,false,false) or die("ERROR EN: CANTIDAD SEPARADA");
				  mssql_bind($sp, '@EAN',$_POST['material'],SQLVARCHAR,false,false) or die("ERROR EN: EAN");
 			 $r  = mssql_execute($sp);
         // echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'AddCanasta':{
		    $respuesta = ''; 
			$sp = mssql_init('P_SEPARACION_CANASTAS');
				  mssql_bind($sp, '@COD_CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLINT4,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@OT',$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
 				  mssql_bind($sp, '@RESPUESTA'  ,$respuesta,SQLVARCHAR,true,false);
			$r  = mssql_execute($sp);
         // echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
        case 'EliminaCanasta':{
		    $id_err = ''; 
			$sp = mssql_init('P_SEPARACION_CANASTAS');
				  mssql_bind($sp, '@COD_CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@ID_USR' ,$_POST['id_usr'],SQLINT4,false,false) or die("ERROR EN: USUARIO");
				  mssql_bind($sp, '@CALLE',$_POST['calle'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
				  mssql_bind($sp, '@OT',$_POST['ot'],SQLVARCHAR,false,false) or die("ERROR EN: CALLE");
 				  mssql_bind($sp, '@RESPUESTA'  ,$respuesta,SQLVARCHAR,true,false);
			$r  = mssql_execute($sp);
 		  echo json_encode(GenerarArray($r,"SP"));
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
	case 'Canastas_pendientes':{
			  $sql="SELECT COUNT(*) AS rs
					FROM T_SEPARACION_CANASTAS
					WHERE OT = '".$_POST['ot']."' AND
						ESTADO < 3 AND
						CALLE_CONSOLIDADO = '0' ";
		 echo json_encode(GenerarArray($sql,""));
			mssql_close();
		}break;
		case 'Separacion_pendiente':{
				  $sql="SELECT SUM(CASE
					   WHEN T.ID_USR is null THEN 1
					   ELSE 0
					 END) PENDIENTES_ASIGNAR,
				 SUM(CASE
					   WHEN T.FIN is null THEN 1
					   ELSE 0
					 END) PENDIENTES_TERMINAR
		  FROM T_SEPARACION_OT_DETALLE t
		  WHERE t.NUMERO_OT = '".$_POST['ot']."' AND t.almacen='".$_POST['almacen']."'";
			 echo json_encode(GenerarArray($sql,""));
				mssql_close();
			}break; 
			case 'Postfactura':{
				
				if($_POST['op2']==1){
					$sql="
					SELECT
						te.*,
						ISNULL(af.estado,'N' )as estado_auditoria,
						ISNULL(TU.LOGIN,'NA') AS USUARIO_AUDITA
					FROM
						T_EMPAQUE TE
					LEFT JOIN T_AUDITORIA_FACTURACION_ENCABEZADO AF ON
						AF.NUMERO_FACTURA = TE.NUMERO_FACTURA
					LEFT JOIN T_USUARIOS tu ON TU.ID =AF.AUDITA
					WHERE
						TE.NUMERO_FACTURA = '".$_POST['factura']."' AND 
						TE.OFICINA_VENTAS = '".$_POST['oficina']."';
			";
			   echo json_encode(GenerarArray($sql,""));
				  mssql_close();

				}
				if($_POST['op2']==2){
					$sql="UPDATE T_EMPAQUE SET FECHA_POST_EMPAQUE=GETDATE() WHERE NUMERO_FACTURA='".$_POST['factura']."';
				SELECT * FROM T_EMPAQUE WHERE NUMERO_FACTURA='".$_POST['factura']."';
		";
			   echo json_encode(GenerarArray($sql,""));
				  mssql_close();

				} 
				}break; 
		
        case 'Guardar_Numero_Factura':{
 			$sp = mssql_init('P_CONSOLIDADOR');
				  mssql_bind($sp, '@FACTURA' ,$_POST['factura'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
				  mssql_bind($sp, '@OTF' ,$_POST['numero'],SQLVARCHAR,false,false) or die("ERROR EN: OT FINAL");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: OP");
 			 $r  = mssql_execute($sp);
         // echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
	case 'Asignar_empacador':{
		 $sp = mssql_init('P_CONSOLIDADOR');
			  mssql_bind($sp, '@FACTURA' ,$_POST['factura'],SQLVARCHAR,false,false) or die("ERROR EN: FACTURA");
			  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
			  mssql_bind($sp, '@OTF' ,$_POST['numero'],SQLVARCHAR,false,false) or die("ERROR EN: OT FINAL");
			  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: OP");
		  $r  = mssql_execute($sp);
	 // echo $respuesta;
	   echo json_encode(GenerarArray($r,"SP"));
		 mssql_close();
}break;
	case 'productos':{
		    $id_err = '';
			//ERR 0 : SIN ERROR
            //ERR 1 : NO EXISTE O FUE SEPARADO
            //ERR 2 : EL USUARIO TIENE OT PENDIENTES POR FINALIZAR
		    //Procedimiento que verifica si el pedido ya fue separado de no ser asi lo inicia.
			$sp = mssql_init('P_SEPARACION_S2');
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
	}break;
	case 'finalizar':{
		$sql = "UPDATE T_SEPARACION_OT_DETALLE SET FIN = GETDATE() WHERE NUMERO_OT =".$_POST['ot']." AND ID_USR='".$_POST['usu']."' AND SUBSTRING(UBICACION_PROCEDE,0,4)='".$_POST['Calle']."'";
		if(mssql_query($sql)){
		   echo 1;
		}else{
		   echo 0;
		}
		mssql_close();
	}break;
	case 'Actualizar_calle_consolidacion_canasta':{
		
       $sp = mssql_init('P_CONSOLIDADOR');
				  mssql_bind($sp, '@CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
				  mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
   			 $r  = mssql_execute($sp);
         // echo $respuesta;
 		  echo json_encode(GenerarArray($r,"SP"));
 			mssql_close();
	}break;
	case 'BuscarPedidos':{
	 $top = '';
	 if($_POST['All'] != 0){
	    $top = "TOP 1"; 
	 }
	 $sql="SELECT ".$top."
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION,
				UPPER(ISNULL(I.CIUDAD,T.CIUDAD)) AS CIUDAD,
				P.NUMERO,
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
				D.ID_USR IS NULL AND 
				CAST(O.FECHA_CREACION AS DATE) >= CAST(GETDATE()-35 AS DATE) AND
				O.CLASE_MOVIMIENTO = '601' AND
                SUBSTRING(D.UBICACION_PROCEDE,0,4)='".$_POST['Calle']."'
			GROUP BY
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION,
				UPPER(ISNULL(I.CIUDAD,T.CIUDAD)),
				P.NUMERO,
                P.NOTAS
			 ORDER BY
			    O.FECHA_CREACION,
			    O.HORA_CREACION ASC
		        /*CASE WHEN UPPER(ISNULL(I.CIUDAD,T.CIUDAD)) IN ('MONTERIA','CARTAGENA','BOGOTA','MEDELLIN') THEN 1 ELSE 2 END,
                O.HORA_CREACION*/";
	 echo json_encode(GenerarArray($sql,""));
	 mssql_close();
	}break;
    case 'BuscarSinFin':{
	   $sql ="SELECT 
				O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION
			 FROM T_SEPARACION_OT_DETALLE D
             INNER JOIN T_SEPARACION_OT O ON  (D.NUMERO_OT=o.NUMERO_OT)
			 WHERE 
				D.ID_USR ='".$_POST['usu']."' AND 
				SUBSTRING(D.UBICACION_PROCEDE,0,4)='".$_POST['calle']."' AND
				D.FIN IS NULL 
             GROUP BY 
                O.NUMERO_OT,
				O.FECHA_CREACION,
				O.HORA_CREACION
			 ORDER BY
				O.FECHA_CREACION,
				O.HORA_CREACION DESC";
	  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
	}break;
    case 'Listar_ubicacion_consolidacion':{
	   $sql ="SELECT 
				CALLE_CONSOLIDACION 
			 FROM T_CALLE_CONSOLIDACION 
			 WHERE 
				ALMACEN ='".$_POST['almacen']."' AND 
				ESTADO = 0";
	  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
	}break;
	
    case 'Listar_empacadores':{
	  $sql ="
	  SELECT isNULL(COUNT(TE.ID_USUARIO), 0) EMPACANDO,
			  T.ID,
			  T.[LOGIN] 
	   FROM T_USUARIOS t
			LEFT JOIN T_EMPAQUE TE ON T.ID = TE.ID_USUARIO  AND te.ESTADO = 'A'
	   WHERE t.ID_DPTO = 2 AND
			 t.OFICINA_VENTAS = '".$_POST['oficina']."' AND
			 t.ESTADO='A'
	   GROUP BY T.[LOGIN],
				T.ID   
	   ORDER BY  COUNT(TE.ID_USUARIO) DESC";
	  echo json_encode(GenerarArray($sql,""));
	  mssql_close();
	}break;
}
?>