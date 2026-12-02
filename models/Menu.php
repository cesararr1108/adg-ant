<?php
include( 'funciones.php' );
session_start();
conectar();
if ( isset( $_POST[ 'op' ] ) ) {
  $op = $_POST[ 'op' ];
} else {
  $op = '';
}
switch ( $op ) {
  case 'CargarModulos':
    {
      $sql = "SELECT DISTINCT
						mp.modulos_id, 
						m.numero ,
						m.archivo,
						m.titulo,
						grupo =isnull((
							SELECT  TOP 1 
							  GRUPO
							FROM 
							T_GRUPOS_MODULOS
							WHERE GRUPO=M.GRUPO
						),''),
						nombre_grupo =isnull((
							SELECT  TOP 1 
							  DESCRIPCION
							FROM 
							T_GRUPOS_MODULOS
							WHERE GRUPO=M.GRUPO
						),'')
				   FROM t_permisos_roles pr 
				   INNER JOIN t_modulos_permisos mp ON (pr.MODULOS_PERMISOS_ID = mp.ID) 
				   inner join t_modulos m on(m.ID=mp.MODULOS_ID)
				   
				   WHERE pr.ROLES_ID = " . $_SESSION[ "ses_RolesId" ] . " AND mp.PERMISOS_ID = 1  ";
      if ( !empty( $_POST[ "grupo" ] ) ) {
        $sql .= " AND m.grupo='" . $_POST[ "grupo" ] . "'";
      }
      
      if ( $_SESSION[ "ses_NumOrg" ] == 1000 ) {
        $sql .= " AND m.numero NOT IN ('0105')";
      }

      $sql .= "    ORDER BY
				   m.numero";
      $q = mssql_query( $sql );

      $datos = array();

      while ( $reg = mssql_fetch_array( $q ) ) {
        $datos[] = array(
          'modulos_id' => $reg[ "modulos_id" ],
          'numero' => $reg[ "numero" ],
          'archivo' => $reg[ "archivo" ],
          'titulo' => utf8_encode( $reg[ "titulo" ] ),
          'nombre_grupo' => utf8_encode( $reg[ "nombre_grupo" ] )
        );
      }
      echo json_encode( $datos );
      mssql_close();
    }
    break;
  case 'CargarModulos2':
    {
      $sql = "SELECT 
						mp.MODULOS_ID, 
						m.NUMERO ,
						m.ARCHIVO,
						m.TITULO
				   FROM t_permisos_roles pr 
				   INNER JOIN t_modulos_permisos mp ON (pr.MODULOS_PERMISOS_ID = mp.ID) 
				   inner join t_modulos m on(m.ID=mp.MODULOS_ID)
				   
				   WHERE pr.ROLES_ID = " . $_SESSION[ "ses_RolesId" ] . " AND mp.PERMISOS_ID = 1 and m.numero='0209'  ";


      $sql .= "    ORDER BY
				   m.numero";
      $q = GenerarArray( $sql, 'C' );
      echo json_encode( $q );
      mssql_close();
    }
    break;

  case 'VSesion':
    {
      // $id_post   = $_POST["id_post"];
      $id_user = VerificarSession();

      if ( $id_user == 0 ) {
        echo json_encode( array(
          'ok' => false,
          'session_active' => false,
          'duplicate_session' => false,
          'message' => 'La sesión ha expirado!'
        ) );
        return;
      }
      $UltSession = GenerarArray( "SELECT *  FROM T_USER_ACTIVE a WHERE USUARIO_ID=" . $id_user, "" );


      if ( trim( $UltSession[ 0 ][ "SESSION_ID" ] ) != trim( $_POST[ "session_id" ] ) ) {
        echo json_encode( array(
          'ok' => false,
          'session_active' => true,
          'duplicate_session' => true,
          'message' => 'Se detecto que otra persona esta accediendo con este usuario !',
          'datos' => $_SESSION[ "ses_Id_Ses" ] . '---' . $_POST[ "session_id" ]
        ) );
        return;
      }

      echo json_encode( array(
        'ok' => true,
        'session_active' => true,
        'duplicate_session' => false,
        'message' => 'Ok!',
        'datos' => ''
      ) );
      return;

     mssql_close();
    }
    break;
  case "Csesion":

    session_destroy();
    unset( $_SESSION[ "ses_Login" ] );
    unset( $_SESSION[ "ses_Id" ] );
    unset( $_SESSION[ "ses_Email" ] );
    unset( $_SESSION[ "ses_DepId" ] );
    unset( $_SESSION[ "ses_CodSap" ] );
    unset( $_SESSION[ "ses_RolesId" ] );
    unset( $_SESSION[ "ses_NumOrg" ] );
    unset( $_SESSION[ "ses_Ingreso" ] );
    unset( $_SESSION[ "ses_Nit" ] );
    unset( $_SESSION[ "ses_Id_Ses" ] );

    if ( empty( $_SESSION[ "ses_Id" ] ) ) {
      echo "1";
    } else {
      echo "0";
    }
    mssql_close();
    break;
  case "CambiarOrg":
    $_SESSION[ "ses_NumOrg" ] = $_POST[ "org" ];
    echo $_SESSION[ "ses_NumOrg" ];
    break;
  case "getOrgSession":

    $org = empty( $_SESSION[ "ses_NumOrg" ] ) ? '0' : $_SESSION[ "ses_NumOrg" ];

    echo json_encode( array(
      'org' => $org
    ) );
    break;
  case "getSessionId":
    if ( !empty( $_SESSION[ "ses_Id_Ses" ] ) ) {
      echo $_SESSION[ "ses_Id_Ses" ];
    } else {
      echo 0;
    }
    
    break;
  case 'S_DATOS_ACTUALIZACION':
    {
      $sql = "SELECT 
	              U.ID,
				  U.EMAIL,
				  U.CELULAR,
				  U.SEXO,
				  U.HIJOS,
				  U.FECHA_NACIMIENTO,
				  U.[LOGIN],
				  U.NOMBRES,
				  U.APELLIDOS,
				  U.FECHA_MODIFICACION,
				  ISNULL(U.HABEAS_DATA,0) AS HABEAS_DATA,
				  ISNULL(POLITICA_DEVOLUCION,0) AS POLITICA_DEVOLUCION
				FROM T_USUARIOS U
				WHERE 
				  U.ID     = " . $_SESSION[ "ses_Id" ] . "  AND 
				  U.ESTADO = 'A' AND 
				  ISNULL(U.HABEAS_DATA,0) = 0 AND     
				  ISNULL(U.POLITICA_DEVOLUCION,0) = 0 AND 				  
				  ((DATEDIFF(MM,CAST(U.FECHA_MODIFICACION AS DATE),CAST(GETDATE() AS DATE)) > 3) OR
				   U.EMAIL   IS NULL   OR
				   ISNULL(U.CELULAR,0) = 0 AND 
				   LEN(U.CELULAR)< 10  OR
				   U.SEXO    IS NULL   OR
				   U.HIJOS   IS NULL   OR
				   U.FECHA_NACIMIENTO IS NULL)";
      $q = GenerarArray( $sql, 'C' );
      echo json_encode( $q );
    }
    mssql_close();
    break;
  case 'U_DATOS_ACTUALIZACION':
    {
      $sql = "UPDATE T_USUARIOS SET 
	           EMAIL               = '" . $_POST[ 'email' ] . "',
			   CELULAR             = '" . $_POST[ 'tel' ] . "',
			   SEXO                = '" . $_POST[ 'sexo' ] . "',
			   HIJOS               = '" . $_POST[ 'hijos' ] . "',
			   FECHA_NACIMIENTO    = '" . $_POST[ 'nace' ] . "',
			   POLITICA_DEVOLUCION = '" . $_POST[ 'poli' ] . "',
			   HABEAS_DATA         = '" . $_POST[ 'habeas' ] . "',
			   FECHA_MODIFICACION  = GETDATE()
			  WHERE 
			   ID = '" . $_POST[ 'id' ] . "'";

      if ( mssql_query( $sql ) ) {
        echo 1;
      } else {
        echo 0;
      }
    }
    mssql_close();
    break;
  case 'Guardar_estado':
    {
      $idusuario = $_POST[ "idusuario" ];
      $estado = $_POST[ "estado" ];
      //ESTADO ACTUAL ES BOORADO Y SE INSERTA EL  NUEVO
      $delete = mssql_query( "DELETE FROM T_ESTADO_ACTUAL WHERE ID_USUARIO = " . $idusuario );

      if ( !$delete ) {
        echo json_encode( array(
          'ok' => false
        ) );
      }

      $insert = mssql_query( "INSERT INTO T_ESTADO_ACTUAL(ID_USUARIO,ID_ESTADO) VALUES(" . $idusuario . "," . $estado . ")" );

      if ( !$insert ) {
        echo json_encode( array(
          'ok' => false
        ) );
      }

      $sql = "INSERT INTO T_HISTORIAL_ESTADOS_USUARIOS (ID_USU,ESTADO,FECHA_INICIO) values ('" . $idusuario . "','" . trim( $estado ) . "',getdate())";
      //echo $sql;
      $q = mssql_query( $sql );

      if ( $q ) {
        echo json_encode( array(
          'ok' => true
        ) );
      } else {
        echo json_encode( array(
          'ok' => false
        ) );
      }
      mssql_close();
    }
    break;
  case 'Listar_estado_actual':
    {
      if ( isset( $_POST[ 'idusuario' ] ) ) {
        $idusuario = $_POST[ 'idusuario' ];
        $sql = "SELECT 
					U.ESTADO,
					U.COLOR,
					U.ICONO,
					U.ESTADO_CORTO,
					U.ID_ESTADO
				FROM T_ESTADO_ACTUAL E 
				INNER JOIN T_ESTADOS_USUARIOS U  ON U.ID_ESTADO = E.ID_ESTADO
				WHERE 
					E.ID_USUARIO = " . $idusuario . " ";
        $q = GenerarArray( $sql, 'C' );
        echo json_encode( $q );
        mssql_close();
      }

    }
    break;
  case 'Listar_estados_disponibles':
    {
      if ( isset( $_POST[ 'idusuario' ] ) ) {
        $idusuario = $_POST[ 'idusuario' ];
      } else {
        $idusuario = '';
      }

      $sql = "SELECT 
				T.ESTADO,
				T.COLOR,
				T.ICONO,
				T.ESTADO_CORTO,
				T.ID_ESTADO
			  FROM T_ESTADOS_USUARIOS T
			  INNER JOIN T_USUARIOS TU ON T.ID_DEPTO = TU.ID_DPTO
			  WHERE TU.ID = '" . $idusuario . "'
			  ORDER BY T.ORDEN ASC ";
				  $q = GenerarArray( $sql, 'C' );
				  echo json_encode( $q );
				  mssql_close();
    }
    break;
  case "perfil":
    $id = $_SESSION[ "ses_Id" ];
    $sql = "
		select 
		 u.id,
		 u.login as usuario,
		 u.nombres,
		 u.apellidos, 
		 r.titulo  as rol,
		 u.organizacion_venta,
		 u.oficina_ventas,
		 isnull(c.cargo,'No asignado') as cargo,
		 t.direccion,
		 t.telefono1+'-'+t.telefono2 as telefonos,
		 u.email
		from t_usuarios u
		inner join t_roles 					r  on r.id			=u.roles_id
		left  join t_hum_cargos_usuarios 	uc on uc.id_usuario =u.id
		left  join t_hum_cargos 			c  on c.id			=uc.id_cargo
		left  join t_terceros 				t  on t.codigo_sap 	=u.codigo_sap
 		where u.id=$id
	";

    $usuario = GenerarArray( $sql, '' );
    echo json_encode( $usuario );
    mssql_close();
    break;
  case "pedidos_desbloqueo":
    $id = $_SESSION[ "ses_Id" ];
  /*  $solicitudes = GenerarArray( "SELECT TOP 2 
										T.NOMBRES AS cliente,
										D.estado,
										D.fecha_fin_gestion,
										U.NOMBRES AS usuario_gestion,
										d.pedido,
										d.respuesta,
										D.id
									FROM T_CAR_SOL_DESBLOQUEO_PEDIDOS D
									INNER JOIN T_PEDIDOS  P ON P.NUMERO=D.PEDIDO
									INNER JOIN T_TERCEROS T ON T.CODIGO_SAP =P.CODIGO_SAP
									INNER JOIN T_USUARIOS U ON U.ID=D.USUARIO_GESTION
									LEFT  JOIN T_SEPARACION_OT_DETALLE O ON O.PEDIDO=D.PEDIDO
									WHERE 
										D.ESTADO IN(1,2,3)
										AND D.USUARIO_SOL=$id
										AND CAST(D.FECHA_SOL AS DATE)=CAST(GETDATE() AS DATE)
										AND O.PEDIDO IS NULL
										AND ISNULL(D.AVISADO,0)=0
                                    ORDER BY
										D.FECHA_FIN_GESTION DESC", '' );

    foreach ( $solicitudes as $s ) {
      mssql_query( "UPDATE T_CAR_SOL_DESBLOQUEO_PEDIDOS SET AVISADO=1 WHERE ID=" . $s[ "id" ] );
    }*/
		
		$solicitudes = '';

    echo json_encode( $solicitudes );
    //mssql_close();
    break;
}
?>