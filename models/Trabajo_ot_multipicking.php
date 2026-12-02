<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){  
	/*CONTROL CANASTAS MULTIPICKING 1.0*/
	
	case 'Cargar_info_canasta':{ 
		$sql = "SELECT TOP 1 OT FROM T_SEPARACION_CANASTAS WHERE CANASTA='".$_POST['canasta']."' AND ALMACEN='".$_POST['almacen']."' ORDER BY ID DESC;";
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;	 
	case 'Cargar_info_ot':{   
		$sql = "SELECT
			TSC.OT,
			CASE
				WHEN TSC.ESTADO = 1 THEN 'SEPARANDO'
				WHEN TSC.ESTADO = 2 THEN 'EN BANDA'
				WHEN TSC.ESTADO = 3 THEN 'CONSOLIDANDO'
				WHEN TSC.ESTADO = 4 THEN 'CONSOLIDADO'
				WHEN TSC.ESTADO = 5 THEN 'EMPACANDO'
				WHEN TSC.ESTADO = 6 THEN 'EMPACADO'
				ELSE ''
			 END AS ESTADO,
		TSC.ALMACEN,
		TSC.CALLE,
		TSC.CANASTA,
		TU.[LOGIN] AS USUARIO,
		TSC.CALLE_CONSOLIDADO AS CALLE_CONSOLIDADO
		FROM
		T_SEPARACION_CANASTAS tsc
		INNER JOIN T_USUARIOS tu ON
		TU.ID = ID_USR
		WHERE tsc.OT ='".$_POST['ot_info']."' and  tsc.ALMACEN ='".$_POST['almacen']."'
		ORDER BY TSC.CALLE";
		echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;	
	case 'Cargar_info_ubicacion':{
		  $sql = "SELECT TOP 1
		OT,
		COUNT(CANASTA) AS CANT_CANASTAS 
		 
	FROM T_SEPARACION_CANASTAS
	WHERE calle_consolidado = '".$_POST['ubicacion']."'  
	GROUP BY OT,ID
	ORDER BY ID DESC;";
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break; 

	
	case 'Cargar_info_codigo_material':{
		$sql = "SELECT CODIGO_MATERIAL,EAN,CANTIDAD,UNIDAD FROM T_MATERIALES_EAN WHERE CODIGO_MATERIAL='".$_POST['cod_material']."'";
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;
	case 'Guardar_EAN':{
		$cod_material=$_POST['cod_material'];
		$ean_ant=$_POST['ean_ant'];
		$ean_nuevo=$_POST['ean_nuevo'];
		$cantidad=$_POST['cantidad'];
		$unidad=$_POST['unidad'];
		$eliminar=$_POST['eliminar'];
		if($ean_ant=='')
		{
			$sql="INSERT INTO T_MATERIALES_EAN (CODIGO_MATERIAL,EAN,CANTIDAD,UNIDAD) 
			VALUES('".$cod_material."','".$ean_nuevo."','".$cantidad."','".$unidad."');
			SELECT CODIGO_MATERIAL FROM T_MATERIALES_EAN WHERE CODIGO_MATERIAL='".$cod_material."';";
		}
		else
		if($eliminar=='1')
		{
			$sql="DELETE T_MATERIALES_EAN WHERE CODIGO_MATERIAL='".$cod_material."' AND EAN='".$ean_ant."';
			SELECT '".$cod_material."';";
		}
		else
		{
			$sql="
			UPDATE T_MATERIALES_EAN SET EAN='".$ean_nuevo."', CANTIDAD='".$cantidad."' , UNIDAD='".$unidad."' 
			WHERE CODIGO_MATERIAL='".$cod_material."' AND EAN='".$ean_ant."';
			SELECT CODIGO_MATERIAL FROM T_MATERIALES_EAN WHERE CODIGO_MATERIAL='".$cod_material."' AND EAN='".$ean_ant."';";
		}
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;
	case 'Liberar_canasta':{
		$sql = "INSERT INTO MULTIROMA.dbo.T_LOG_LIMPIAR_CANASTAS_MULTIPICKING (USUARIO, CANASTA, OT, FECHA, ALMACEN) VALUES('".$_SESSION["ses_Login"]."', '".$_POST['canasta']."', '".$_POST['ot']."', getdate(), '".$_POST['almacen']."');
				UPDATE T_SEPARACION_CANASTAS 
					SET ESTADO ='6' WHERE OT =".$_POST['ot']." AND CANASTA='".$_POST['canasta']."';
				UPDATE T_CANASTAS SET ESTADO=0, ULTIMO_USUARIO = '' WHERE COD_CANASTA='".$_POST['canasta']."' and ALMACEN='".$_POST['almacen']."' ;
			    SELECT 1 AS ESTADO;";
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;
	case 'Cambio_calles_usuario':{
		$sql = "UPDATE T_USUARIOS 
					SET CALLE ='".$_POST['calle_mod']."' WHERE ID ='".$_POST['id_usu_mod']."';select 1; ";
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;
	case 'Listar_info_usuario_calles':{
		$sql = "SELECT 
					LOGIN,
					ID,
					CALLE from t_usuarios
					WHERE LOGIN ='".utf8_decode($_POST['login'])."';";
			echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;
	
	
	case 'Liberar_ubicacion':{
		$sql = "INSERT INTO MULTIROMA.dbo.T_LOG_LIMPIAR_CANASTAS_MULTIPICKING (USUARIO, CONSOLIDACION, OT, FECHA, ALMACEN) VALUES('".$_SESSION["ses_Login"]."', '".$_POST['ubicacion']."', '".$_POST['ot']."', getdate(), '".$_POST['almacen']."');
				UPDATE T_SEPARACION_CANASTAS 
					SET ESTADO ='6' WHERE OT =".$_POST['ot']." AND CALLE_CONSOLIDADO='".$_POST['ubicacion']."';
				UPDATE T_CALLE_CONSOLIDACION SET ESTADO=0 WHERE CALLE_CONSOLIDACION='".$_POST['ubicacion']."';
			    SELECT 1 AS ESTADO;";
			 echo json_encode(GenerarArray($sql,"")); 
 		mssql_close();
	}break;

	case 'Guardar_prioridad':{
		$sql = "UPDATE T_SEPARACION_OT SET PRIORIDAD =".$_POST['prioridad']."  WHERE NUMERO_OT='".$_POST['ot']."';
			    SELECT 1 AS ESTADO;";
			 echo json_encode(GenerarArray($sql,"")); 
 		mssql_close();
	}break;
	/*CONTROL FACTURA EMPACADOR MULTIPICKING 1.0*/
	
	case 'Cargar_info_factura':{
		$sql = "select
		te.ID_USUARIO ,
		tu.[LOGIN],
		te.ID as id_empacador ,
		OT =(
		select
			top 1 tso.NUMERO_OT
		from
			T_SEPARACION_OT tso
		where
			tso.NUMERO_FACTURA = '".$_POST['factura']."' )
	from
		T_EMPAQUE te
	INNER JOIN T_USUARIOS tu ON
		TU.ID = te.ID_USUARIO
	WHERE
		TE.NUMERO_FACTURA = '".$_POST['factura']."'";
		echo json_encode(GenerarArray($sql,""));
 		mssql_close();
	}break;



	case 'Asignar_calle_consolidacion':{ 
		$sp = mssql_init('P_CONSOLIDADOR');
				   mssql_bind($sp, '@CANASTA' ,$_POST['cod_canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				   mssql_bind($sp, '@OP' ,$_POST['op'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				   mssql_bind($sp, '@UBICACION_CONSOLIDACION' ,$_POST['calle_consolidado_nueva'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
				   mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
				   mssql_bind($sp, '@ID_USR_CONSOLIDA' ,$_POST['id_usr'],SQLVARCHAR,false,false) or die("ERROR EN: USUARIO");
			   $r  = mssql_execute($sp);
		  // echo $respuesta;
			echo json_encode(GenerarArray($r,"SP"));
			  mssql_close();
	 }break;
	 case 'Asignar_empacador':{
		$sql = "update T_EMPAQUE set id_usuario='".$_POST['id_usr_empaca']."' WHERE NUMERO_FACTURA = '".$_POST['nfactura']."';SELECT 1;";
		$sql2 = "UPDATE T_AUDITORIA_FACTURACION_ENCABEZADO 
                       SET AUDITA =  '".$_POST['id_usr_empaca']."'
                       WHERE NUMERO_FACTURA = '".$_POST['nfactura']."'; ";
					   $q2 = mssql_query($sql2);

		echo json_encode(GenerarArray($sql,""));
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
 			$sp = mssql_init('P_INFORMACION_CANASTA');
				  mssql_bind($sp, '@CANASTA' ,$_POST['canasta'],SQLVARCHAR,false,false) or die("ERROR EN: NUMERO");
				  mssql_bind($sp, '@ALMACEN' ,$_POST['almacen'],SQLVARCHAR,false,false) or die("ERROR EN: ALMACEN");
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
	case 'Confirmar_canasta_prefacturacion':{
		  $sql="UPDATE T_SEPARACION_CANASTAS SET CANASTA_PREFACTURA=1 WHERE OT = '".$_POST['ot']."' and ALMACEN = '".$_POST['almacen']."'and CANASTA = '".$_POST['canasta']."';";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;

	case 'Mostrar_canasta_de_ot':{
		$sql="select count(t.ot) objeto
				from T_SEPARACION_CANASTAS t
				where t.OT = '".$_POST['ot']."' and
					t.ALMACEN = '".$_POST['almacen']."' and
					t.canasta='".$_POST['canasta']."'";
		$q = mssql_query($sql);
		$row = mssql_fetch_array($q);
		echo $row[0];  
	}break;
	case 'Verificar_estado_calle_consolidacion':{
		$sql="
		select ESTADO
		from T_CALLE_CONSOLIDACION
		where CALLE_CONSOLIDACION = '".$_POST['almacen']."'";
		$q = mssql_query($sql);
		$row = mssql_fetch_array($q);
		if($row[0]==0){
			//valido que este vacia la ubicacion de consolidacion
			echo '1';
		}
		else
		{
			$sql="select count(T.OT)
					from T_SEPARACION_CANASTAS T
					where T.CALLE_CONSOLIDADO = '".$_POST['almacen']."' AND T.OT='".$_POST['ot']."'
					GROUP BY T.OT";
		$q = mssql_query($sql);
		$row = mssql_fetch_array($q);
		if($row[0]>0)
		{
			//si la calle de consolidacion esta siendo usada y si la ot es del mismo
			echo '1';
		}
		else
		{
			//la calle esta asignada y no es de la misma ot no sigue el proceso, en el js actualizar lista de calles disponibles.
			echo '0';
		}
		}
		mssql_close();
	}break;
	
	case 'Datos_canasta':{
		$sql="select t.OT,
					 t.CANASTA,
					 t.CANASTA_PREFACTURA,
					 t.CALLE_CONSOLIDADO
				from T_SEPARACION_CANASTAS t
				where  
				t.ALMACEN = '".$_POST['almacen']."' AND
				t.CANASTA = '".$_POST['canasta']."' and
				t.FECHAF_EMPAQUE is null";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	}break;
	case 'Canasta_en_ot':{
		$sql="select t.OT,
						t.CANASTA,
						t.CANASTA_PREFACTURA
				from T_SEPARACION_CANASTAS t
				where t.OT = '".$_POST['ot']."' and
					t.ALMACEN = '".$_POST['almacen']."' and t.estado!=6";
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