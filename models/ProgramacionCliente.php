<?php
session_start();
require_once( 'funciones.php' );
require_once( '../resources/PhPMailer/Email.php' );
conectar();
switch ( $_POST[ "op" ] ) {
  case 'ComparaFecha':
    {
      $fecha1 = strtotime( date( 'd-m-Y H:i' ) );
      $fecha2 = strtotime( $_POST[ 'fh' ] . " 8:00" );
      if ( $fecha1 <= $fecha2 ) {
        echo "0";
      } else {
        echo "1";
      }
    }
    break;
  case 'Listar_zonas':
    {
      $org = $_SESSION[ "ses_NumOrg" ];
      if ( $org == 1000 ) {
        $ofc = "11,12";
      } else
      if ( $org == 2000 ) {
        $ofc = "21,22,23,24,25";
      }

      $sql = "select *                
                   from t_zonas_ventas z 
					where 
					  substring(z.zona_ventas,0,3) in(select * from dbo.separar_texto('" . $ofc . "')) and
					  z.zona_ventas not in(
						'117014',	--CONVENIO / MONTERIA
						'110099',	--MERCADEO MULTIDROGAS
						'112314',	--CARTERA PERDIDA CM
						--'112313',	--CARTERA JURIDICA CM
						'112315',	--CLIENTS INACTIVOS CM
					   --'121307',	--COPIFAM CARTAGENA
						'112312',   --EMPLEADOS Y PROVEEDORES
						'121305',   --EMPLEADOS Y PROVEEDORES CARTAGENA
						'222001',   --LAF BOGOTA
						'222002',   --LAF BOGOTA EMPLEADOS
						'222597',   --LAF PADEL BOGOTA,
						'210021',   --INSTITUCIONAL MEDELLIN
						'210089',   --INCATIVOS BOGOTA
						'210092',   --INACTIVOS DFROMA,
						'210093',   --INACTIVOS MEDELLIN
						'210094',   --ABOGADOS ROMA
						'210099',   --
						'216827',   --BUCARMA 2,
						'211714',   --FLOR LA DORARA
						'212002',   --EMPLEADOS MEDELLIN
						'210528',   --GENOMMA MED
						'210525',   --JUAN C FRANCO
						'210522',   --VACANTE SUPERVISRO
						'212001',   --LAF MEDELLIN
						--'210091', --CARTERA JURIDICA BOGOTA
						'210096'    --ROMA COMERCIAL
					   -- '210097'  --JURIDICA MEDELLIN
					  )";

      $Query = GenerarArray( $sql, "" );
      echo json_encode( $Query );
      mssql_close();
    }
    break;
  case 'Clientes':
    {
      //selecciono el nit de un tercero


      if ( !empty( $_SESSION[ "ses_RolesId" ] ) ) {

        $rol = $_SESSION[ "ses_RolesId" ];

        if ( $rol == 4 ) { //rol de tesoria 

          $sql = "select top 10 
								  t.codigo_sap+' - '+case 
									when t.nombres is not null then upper(t.nombres) 
									else upper(t.razon_comercial) 
								  end as value,
								  t.nombres,
								  case 
									when t.razon_comercial='' OR t.razon_comercial IS NULL then upper(t.nombres)
									 else upper(t.razon_comercial)
									 end as razon_comercial ,
								  t.codigo_sap,
								  t.nit
								from t_terceros t
								where " . palabras_terceros( utf8_decode( $_POST[ "term" ] ), 't' );

          $Query = GenerarArray( $sql, "" );


        } else {


          $sql = "select top 10 
										case 
										  when t.nombres is not null then upper(t.nombres)
										  else upper(t.razon_comercial) 
										end as value,
										t.nombres,
										case 
										  when t.razon_comercial='' OR t.razon_comercial IS NULL then upper(t.nombres)
										   else upper(t.razon_comercial)
										   end as razon_comercial ,
										t.codigo_sap,
										t.nit,
										isnull(t.telefono1+'-'+t.telefono2+'-'+t.telefono3,'-') as telefonos,
										isnull(t.cupo_credito,0) as cupo_credito,
										t.direccion,
										isnull(t.ciudad,'N/A') as ciudad,
										o.oficina_ventas as bodega,
										case 
											when o.oficina_ventas = '1100' then 'MONTERIA'
											when o.oficina_ventas = '1200' then 'CARTAGENA'
											when o.oficina_ventas = '2100' then 'MEDELLIN'
											when o.oficina_ventas = '2200' then 'BOGOTA'
											when o.oficina_ventas = '2300' then 'CALI'
											when o.oficina_ventas = '2400' then 'BARRANQUILLA'
										end as bodega_desc,
										o.lista,
										o.condicion_pago, 
										isnull(v.nombres,'NA') as vendedor,
										isnull(l.nombres,'NA') as televendedor,
										o.institucional,
                                        g.grupo+' - '+g.descripcion as grupo
										from t_terceros t
										inner join t_terceros_organizacion o on  o.codigo_sap = t.codigo_sap and  
																				o.organizacion_ventas = " . mb_strtoupper( $_SESSION[ "ses_NumOrg" ], "UTF-8" ) . " and 
																				o.canal_distribucion  = 10 
										left join t_terceros_grupos1 g on g.grupo = o.grupo1
										left join t_terceros v on(v.codigo_sap = o.codigo_vendedor)
										left join t_terceros l on(l.codigo_sap = o.codigo_televendedor)
										where
							" . palabras_terceros( utf8_decode( $_POST[ "term" ] ), 't' );

          $Query = GenerarArray( $sql, "" );

        }

        echo json_encode( $Query );

      } else {
        $respuesta = array();
        $respuesta[] = array(
          'error' => true,
          'value' => 'No hay session'
        );
        echo json_encode( $respuesta );
      }


      mssql_close();

    }
    break;
  case 'Guardar_material_sugerido':
    {
      //selecciono el nit de un tercero
      $sql = "INSERT INTO T_MATERIALES_SUGERIDOS 
					(DESCRIPCION,PRESENTACION,LABORATORIO,ID_PROGRAMACION) 
					VALUES ('" . $_POST[ "descripcion" ] . "','" . $_POST[ "presentacion" ] . "','" . $_POST[ "laboratorio" ] . "','" . $_POST[ "id_programacion" ] . "')";

      $query = mssql_query( $sql );

      if ( $query ) {
        echo json_encode( array(
          'ok' => true
        ) );
      } else {
        echo json_encode( array(
          'ok' => false
        ) );
      }

    }
    break;
  case 'Clientes_zona':
    {
      //selecciono el nit de un tercero
      $sql = "SELECT T.codigo_sap,
							   case
								 when t.nombres is not null then upper(t.nombres)
								 else upper(t.razon_comercial)
							   end as value,
							   t.nombres,
							   case
								 when t.razon_comercial = '' OR t.razon_comercial IS NULL then upper(
								 t.nombres)
								 else upper(t.razon_comercial)
							   end as razon_comercial,
							   t.nit,
							   cast(MAX(TVV.FECHA_VISITA) as date) AS ULTIMA_VISITA,
							   COUNT(TVV.FECHA_PROGRAMACION) AS PROGRAMADA_MES
						from t_terceros t
							 inner join t_terceros_organizacion o on (o.codigo_sap = t.codigo_sap)
							 left join t_terceros v on (v.codigo_sap = o.codigo_vendedor)
							 left join t_terceros l on (l.codigo_sap = o.codigo_televendedor)
							 left join T_VISITAS_VENDEDOR tvv on tvv.CODIGO_SAP_CLI = t.codigo_sap AND MONTH(CAST (TVV.FECHA_PROGRAMACION AS DATE))=MONTH(GETDATE()) AND YEAR(CAST (TVV.FECHA_PROGRAMACION AS DATE))= YEAR(GETDATE()) AND tvv.id_usuario = '" . $_SESSION[ "ses_Id" ] . "' 
						WHERE o.organizacion_ventas = " . mb_strtoupper( $_SESSION[ "ses_NumOrg" ], "UTF-8" ) . " AND
							  isnull(t.bloqueo, 0) = 0 AND
							  o.canal_distribucion = 10 AND
							  o.CODIGO_TELEVENDEDOR = '" . $_SESSION[ "ses_CodSap" ] . "'  
						GROUP BY T.CODIGO_SAP,
								 T.NOMBRES,
								 T.RAZON_COMERCIAL,t.nit ";
      $Query = GenerarArray( $sql, "" );
      echo json_encode( $Query );

      mssql_close();

    }
    break;
  case 'Clientes_zona_2':
    {
      //selecciono el nit de un tercero
      $sql = "SELECT T.codigo_sap,
							   case
								 when t.nombres is not null then upper(t.nombres)
								 else upper(t.razon_comercial)
							   end as value,
							   t.nombres,
							   case
								 when t.razon_comercial = '' OR t.razon_comercial IS NULL then upper(
								 t.nombres)
								 else upper(t.razon_comercial)
							   end as razon_comercial,
							   t.nit,
							   cast(MAX(TVV.FECHA_VISITA) as date) AS ULTIMA_VISITA,
							   COUNT(TVV.FECHA_PROGRAMACION) AS PROGRAMADA_MES
						from t_terceros t
							 inner join t_terceros_organizacion o on (o.codigo_sap = t.codigo_sap)
							 left join t_terceros v on (v.codigo_sap = o.codigo_vendedor)
							 left join t_terceros l on (l.codigo_sap = o.codigo_televendedor)
							 left join T_VISITAS_VENDEDOR tvv on tvv.CODIGO_SAP_CLI = t.codigo_sap AND MONTH(CAST (TVV.FECHA_PROGRAMACION AS DATE))=MONTH(GETDATE()) AND YEAR(CAST (TVV.FECHA_PROGRAMACION AS DATE))= YEAR(GETDATE()) AND tvv.id_usuario = '" . $_SESSION[ "ses_Id" ] . "' 
						WHERE o.organizacion_ventas = " . mb_strtoupper( $_SESSION[ "ses_NumOrg" ], "UTF-8" ) . " AND
							  isnull(t.bloqueo, 0) = 0 AND
							  o.canal_distribucion = 10 AND
							  o.ZONA_VENTAS = '" . $_POST[ 'zona' ] . "'  
						GROUP BY T.CODIGO_SAP,
								 T.NOMBRES,
								 T.RAZON_COMERCIAL,t.nit ";
      $Query = GenerarArray( $sql, "" );
      echo json_encode( $Query );

      mssql_close();

    }
    break;
  case "Agregar":
    {
      $id = 0;

      $sp = mssql_init( 'P_VISITAS_VENDEDOR_I' );
      mssql_bind( $sp, '@ID_VENDEDOR', $_POST[ 'idven' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CODIGO_SAP_CLI', $_POST[ 'eId' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@FECHA_VISITA', stripslashes( Formato_Fecha_M_D_A( $_POST[ 'eFecha' ] ) ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OBJETIVO_VENTA', stripslashes( utf8_decode( $_POST[ 'mobj_ventas' ] ) ), SQLTEXT, false, false ); //OBJ VENTA	
      mssql_bind( $sp, '@OBJETIVO_CARTERA', stripslashes( utf8_decode( $_POST[ 'mobj_cartera' ] ) ), SQLTEXT, false, false );
      mssql_bind( $sp, '@TIPO_PROGRAMACION', stripslashes( $_POST[ 'TipoVisita' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@RAZON_IMPREVISTO', stripslashes( utf8_decode( $_POST[ 'RazonVisita' ] ) ), SQLVARCHAR, false, false ); /// DESCRIPCION DEL MOTIVO
      mssql_bind( $sp, '@NOTAS', stripslashes( utf8_decode( strtoupper( $_POST[ 'mobj_notas' ] ) ) ), SQLTEXT, false, false );
      mssql_bind( $sp, '@OBJETIVO_JURIDICA', stripslashes( utf8_decode( $_POST[ 'mobj_juridica' ] ) ), SQLTEXT, false, false );
      mssql_bind( $sp, '@TIPO_REGISTRO', stripslashes( 'R' ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TIPO_GESTION', stripslashes( $_POST[ 'TipoGestion' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@PUNTO_ENCUENTRO', stripslashes( $_POST[ 'punto_encuentro' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
        echo 1;
      }
      mssql_close();
    }
    break;
  case "Agregar2":
    {
      $id = 0;
      $codigo = 0;

      //print_r($_POST);

      $sp = mssql_init( 'P_VISITAS_VENDEDOR_I2' );
      mssql_bind( $sp, '@ID_VENDEDOR', $_POST[ 'idven' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CODIGO_SAP_CLI', $codigo, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@FECHA_VISITA', stripslashes( Formato_Fecha_M_D_A( $_POST[ 'eFecha' ] ) ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OBJETIVO_VENTA', stripslashes( 'NA' ), SQLTEXT, false, false ); //OBJ VENTA	
      mssql_bind( $sp, '@OBJETIVO_CARTERA', stripslashes( 'NA' ), SQLTEXT, false, false );
      mssql_bind( $sp, '@TIPO_PROGRAMACION', stripslashes( 'I' ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@RAZON_IMPREVISTO', stripslashes( 'NA' ), SQLVARCHAR, false, false ); /// DESCRIPCION DEL MOTIVO
      mssql_bind( $sp, '@NOTAS', stripslashes( utf8_decode( strtoupper( $_POST[ 'mobj_notas' ] ) ) ), SQLTEXT, false, false );
      mssql_bind( $sp, '@OBJETIVO_JURIDICA', stripslashes( 'NA' ), SQLTEXT, false, false );
      mssql_bind( $sp, '@TIPO_REGISTRO', stripslashes( 'R' ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TELEFONO', stripslashes( trim( $_POST[ "telefono" ] ) ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@RAZON_COMERCIAL', stripslashes( trim( utf8_decode( $_POST[ "razon" ] ) ) ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@DIRECCION', stripslashes( trim( utf8_decode( $_POST[ "direccion" ] ) ) ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
        echo 1;
      }
      mssql_close();
    }
    break;


  case 'Consultar':
    $sp = mssql_init( 'P_VISITAS_VENDEDOR_S' );
    mssql_bind( $sp, '@ID_VENDEDOR', $_POST[ 'id' ], SQLVARCHAR, false, false );
    mssql_bind( $sp, '@FECHA_VISITA', Formato_Fecha_M_D_A( $_POST[ 'fh' ] ), SQLVARCHAR, false, false );
    $r = mssql_execute( $sp );
    echo json_encode( GenerarArray( $r, 'SP' ) );
    mssql_close();

    break;
  case 'ConsultarPosVenta':
    $sp = mssql_init( 'P_VISITAS_VENDEDOR_POSVENTA_S' );
    mssql_bind( $sp, '@ID_VENDEDOR', $_POST[ 'id' ], SQLVARCHAR, false, false );
    mssql_bind( $sp, '@FECHA_VISITA', Formato_Fecha_M_D_A( $_POST[ 'fh' ] ), SQLVARCHAR, false, false );
    $r = mssql_execute( $sp );
    echo json_encode( GenerarArray( $r, 'SP' ) );
    mssql_close();

    break;
  case 'Eliminar':
    {
      $sp = mssql_init( 'P_VISITAS_VENDEDOR_D' );
      mssql_bind( $sp, '@ID', $_POST[ 'id' ], SQLINT4, false, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'GestionVisitas':
    {
      $sp = mssql_init( 'P_GESTION_VISITAS_S' );
      mssql_bind( $sp, '@ID', $_POST[ 'id' ], SQLINT4, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'Actualizar':
    {
      if ( $_POST[ 'nombre_img_evidencia' ] == '' ) {
        $_POST[ 'nombre_img_evidencia' ] = null;
      }
      //	
      $contesto = $_POST[ "contesto" ];
      $nombre_contacto = $_POST[ "nombre_contacto" ];
      $logro_objetivo = $_POST[ "logro_objetivo" ];
      $invito_evento = $_POST[ "invito_evento" ];
      $nota_general_gestion = $_POST[ "nota_general_gestion" ];
      $motivo_no_venta = $_POST[ "motivo_no_venta" ];
      $motivo_no_venta_cartera = $_POST[ "motivo_no_venta_cartera" ];
      $motivo_no_venta_cartera_saldo = $_POST[ "motivo_no_venta_cartera_saldo" ];
      $g_cartera = $_POST[ "g_cartera" ];
      $g_cartera_saldos = $_POST[ "g_cartera_saldos" ];

      $sp = mssql_init( 'P_VISITAS_VENDEDOR_U' );
      mssql_bind( $sp, '@ID', $_POST[ 'id' ], SQLINT4, false, false );
      mssql_bind( $sp, '@VENTA_CONCLUIDA_POR', $_POST[ 'venta_concluida_x' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@NOMBRE_IMAGEN', $_POST[ 'nombre_img_evidencia' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@RECAUDO_CARTERA', $_POST[ 'recaudo_cartera' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@MOTIVO_NO_RECAUDO', $_POST[ 'motivo_no_recaudo' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TIPO_RECAUDO_CARTERA', $_POST[ 'tipo_recaudo' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LOGRO_CARTERA', utf8_decode( $_POST[ 'logro_cartera' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@PIDIO_VENTA', $_POST[ 'pidio_venta' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@MOTIVO_NO_PIDIO', $_POST[ 'motivo_no_pidio' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@SERVICIO_VENTA', $_POST[ 'servicio_venta' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@PRECIO_VENTA', $_POST[ 'precio_venta' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@SURTIDO_VENTA', $_POST[ 'surtido_venta' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LOGRO_VENTA', utf8_decode( $_POST[ 'logro_venta' ] ), SQLVARCHAR, false, false );
      //mssql_bind($sp, '@COMEN_VENTA',          $_POST['comen_venta'],SQLVARCHAR, false, false);
      mssql_bind( $sp, '@LOGRO_JURIDICA', utf8_decode( $_POST[ 'logro_juridica' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LLEGO_PEDIDO', $_POST[ 'llego_pedido' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LLEGO_COMPLETO', $_POST[ 'llego_completo' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@PRECIO_ACORDADO', $_POST[ 'precio_acordado' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LLEGO_BUEN_ESTADO', $_POST[ 'llego_buen_estado' ], SQLVARCHAR, false, false );
      //-------------------------------------------------------------------------------------------
      mssql_bind( $sp, '@TEXTO_SURTIDO', utf8_decode( $_POST[ 'texto_surtido' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TEXTO_SERVICIO', utf8_decode( $_POST[ 'texto_servicio' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TEXTO_PRECIO', utf8_decode( $_POST[ 'texto_precio' ] ), SQLVARCHAR, false, false );
      //Datos de coordenadas-----------------------------------------------------------------------
      mssql_bind( $sp, '@LATITUD', $_POST[ 'latitud' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LONGITUD', $_POST[ 'longitud' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CONTACTO', $_POST[ 'contacto' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@POTENCIAL', $_POST[ 'potencial' ], SQLINT4, false, false );
      mssql_bind( $sp, '@ORGANIZACION', $_SESSION[ "ses_NumOrg" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CODIGO_SAP', $_POST[ "codigo_sap" ], SQLVARCHAR, false, false );
      //NUEVOS DATOS AGREADOS POR CESAR 
      mssql_bind( $sp, '@CONTESTO', $contesto, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@NOMBRE_CONTACTO', utf8_decode( $nombre_contacto ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LOGRO_OBJETIVO', $logro_objetivo, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@INVITO_EVENTO', $invito_evento, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@NOTA_GENERAL_GESTION', utf8_decode( $nota_general_gestion ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@RAZON_NO_VENTA', $motivo_no_venta, SQLINT4, false, false );
      mssql_bind( $sp, '@MOTIVOS_CARTERA', $motivo_no_venta_cartera, SQLINT4, false, false );
      mssql_bind( $sp, '@MOTIVOS_SALDO_VENCIDO', $motivo_no_venta_cartera_saldo, SQLINT4, false, false );
      mssql_bind( $sp, '@G_CARTERA', $g_cartera, SQLINT4, false, false );
      mssql_bind( $sp, '@G_CARTERA_SALDOS', $g_cartera_saldos, SQLINT4, false, false );
      //Nueva actualizacion de objetivos de programacion
      mssql_bind( $sp, '@OBJ_JURIDICA', utf8_decode( $_POST[ 'obj_juridica' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OBJ_VENTAS', utf8_decode( $_POST[ 'obj_ventas' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OBJ_CARTERA', utf8_decode( $_POST[ 'obj_cartera' ] ), SQLVARCHAR, false, false );

      $r = mssql_execute( $sp );
      if ( $r ) {

        echo json_encode( array(
          'ok' => true,
          'data' => json_encode( $_POST )
        ) );

        if ( isset( $_POST[ "cambio_potencial" ] ) ) {

          if ( $_POST[ "cambio_potencial" ] == 1 ) {
            //INSERTO EL POTENCIAL ANTERIOR	
            $insert_p = "
					  INSERT INTO T_TERCEROS_POTENCIAL(
		  					CODIGO_SAP,
							POTENCIAL,
							USUARIO
						)
					 VALUES(
					 	'" . $_POST[ "codigo_sap" ] . "',
						" . $_POST[ "potencial_anterior" ] . ",
						" . $_SESSION[ "ses_Id" ] . "
					 )";

            $exe = mssql_query( $insert_p );

          }
        }

      } else {
        echo json_encode( array(
          'ok' => false,
          'data' => json_encode( $_POST )
        ) );
      }
      mssql_close();

    }
    break;
  case 'RevisionJefes':
    {
      $sp = mssql_init( 'P_VISITAS_REV_JEFES' );
      mssql_bind( $sp, '@ID', $_POST[ 'idvis' ], SQLINT4, false, false );
      mssql_bind( $sp, '@TIPO', $_POST[ 'tipo' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ID_JEFE', $_SESSION[ "ses_Id" ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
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
  case 'Comentarios':
    {
      $campos = array(
        'CCartera'  => 'COMENTARIO_CARTERA',
        'CVentas'   => 'COMENTARIO_VENTA',
        'CJuridica' => 'COMENTARIO_JURIDICA',
        'CGerente'  => 'COMENTARIO_GERENCIA'
      );
      $tipo = isset( $_POST[ 'tipo' ] ) ? $_POST[ 'tipo' ] : '';
      $idvis = isset( $_POST[ 'idvis' ] ) ? ( int )$_POST[ 'idvis' ] : 0;
      $comentario = isset( $_POST[ 'comentario' ] ) ? trim( $_POST[ 'comentario' ] ) : '';

      if ( !isset( $campos[ $tipo ] ) || $idvis <= 0 ) {
        echo json_encode( array( 'ok' => false, 'message' => 'Parametros invalidos' ) );
        break;
      }
      // Las columnas COMENTARIO_* son nvarchar(800)
      if ( mb_strlen( $comentario, 'UTF-8' ) > 800 ) {
        echo json_encode( array( 'ok' => false, 'message' => 'El comentario supera los 800 caracteres (' . mb_strlen( $comentario, 'UTF-8' ) . ')' ) );
        break;
      }
      // Se escapan las comillas simples: antes un apostrofe rompia el UPDATE y el comentario no se guardaba
      $comentario = str_replace( "'", "''", $comentario );
      $sql = "UPDATE T_VISITAS_VENDEDOR SET " . $campos[ $tipo ] . " = '" . $comentario . "' WHERE ID = " . $idvis;
      $q = mssql_query( $sql );
      if ( $q ) {
        echo json_encode( array( 'ok' => true ) );
      } else {
        echo json_encode( array( 'ok' => false, 'message' => 'No fue posible guardar en la base de datos' ) );
      }
    }
    break;
  case 'EnviarMail':
    {
      $q = mssql_query( "SELECT 
					 U.ORGANIZACION_VENTA AS ORG,
					 CAST(V.FECHA_VISITA AS DATE) AS FECHA_VISITA,
					 V.CODIGO_SAP_CLI,
					 T.NOMBRES,
					 U.EMAIL AS MAIL_VENDEDOR,
					 V.COMENTARIO_CARTERA,
					 V.COMENTARIO_VENTA,
					 V.COMENTARIO_JURIDICA,
					 V.COMENTARIO_GERENCIA
					FROM T_VISITAS_VENDEDOR V WITH (NOLOCK)
					INNER JOIN T_USUARIOS U ON U.ID = V.ID_USUARIO
					INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = V.CODIGO_SAP_CLI
					WHERE V.ID ='" . $_POST[ 'idvis' ] . "'" );
      $dato = mssql_fetch_array( $q );
      $org = '';
      $slogan = '';
      $asunto = '';
      if ( $dato[ 'ORG' ] == '1000' ) {
        $url = 'www.multidrogas.com';
        $slogan = 'CM de Colombia S.A.S el socio leal y estratégico del droguista colombiano';
        $asunto = 'Revision de visitas/Llamadas CM';
      } else {
        $url = 'www.dfroma.com';
        $slogan = 'Distribuidora farmaceutica ROMA S.A';
        $asunto = 'Revision de visitas/Llamadas ROMA';
      }
      $titulo = utf8_decode( "REVISION DE PROGRAMACION - " . utf8_decode( $dato[ 'NOMBRES' ] ) );
      $para = $_SESSION[ "ses_Email" ] . ";" . $dato[ 'MAIL_VENDEDOR' ];
      $msg = '<!doctype html>
					<head>
					<meta charset="utf-8">
					<title>Documento sin título</title>
					</head>
					<body>
					<table align="center" border="1" rules="cols">
					<thead>
					<tr><th colspan="2">REVISION DE VISITAS</th></tr>
					</thead>
					<tbody>
					<tr><td colspan="2" align="center">Nuestro sistema ha detectado un comentario, realizado a la visita</td></tr>
					<tr>
					<td><b>Fecha</b></td><td>' . $dato[ 'FECHA_VISITA' ] . '</td>
					</tr>
					<tr>
					<td><b>Cliente</b></td><td>' . utf8_decode( $dato[ 'NOMBRES' ] ) . '</td>
					</tr>
					<tr><td colspan="2" align="center"><b>COMENTARIOS</b></td></tr>
					<tr>
					<td><b>Cartera</b></td><td>' . strtoupper( utf8_decode( $dato[ 'COMENTARIO_CARTERA' ] ) ) . '</td>
					</tr>
					<tr>
					<td><b>Ventas</b></td><td>' . strtoupper( utf8_decode( $dato[ 'COMENTARIO_VENTA' ] ) ) . '</td>
					</tr>
					<tr>
					<td><b>Juridica</b></td><td>' . strtoupper( utf8_decode( $dato[ 'COMENTARIO_JURIDICA' ] ) ) . '</td>
					</tr>
					<tr>
					<td><b>Gerencia General</b></td><td>' . strtoupper( utf8_decode( $dato[ 'COMENTARIO_GERENCIA' ] ) ) . '</td>
					</tr>
					</tbody>
					<tfoot>
					<tr><td colspan="2" align="center">' . $slogan . '</td></tr>
					<tr><td colspan="2" align="center">' . $url . '</td></tr>
					</tfoot>
					</table>
					</body>
					</html>';
      EnviarMail( $titulo, $msg, $asunto, $para, '', 1 );
    }
    break;
  case "CargarVentas":
    $dias = $_POST[ "dias" ];
    $sql = "SELECT 
				V.FECHA_FIN AS FECHA,
				V.NUMERO_FACTURA,
				V.NUMERO,
				ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS CLIENTE,
				sum(V.P_NETO_IVA) AS VALOR_FACTURA,
				CAST(GETDATE()-" . $dias . " AS DATE) AS AYER
				 FROM V_FACTURACION V 
				 INNER JOIN T_TERCEROS  T ON T.CODIGO_SAP=V.CODIGO_SAP
				 
				WHERE CAST(V.FECHA_FIN AS DATE)>=CAST(GETDATE()-" . $dias . " AS DATE) 
				AND V.OFICINA_VENTAS='" . $_SESSION[ "ses_OfcVentas" ] . "'  AND V.USUARIO='" . trim( $_SESSION[ "ses_Login" ] ) . "' 
				GROUP BY
				V.FECHA_FIN ,
				V.NUMERO_FACTURA,
				V.NUMERO,
				T.RAZON_COMERCIAL,
				T.NOMBRES
				";
    //echo $sql;
    $query = mssql_query( $sql );
    $datos = array();
    while ( $row = mssql_fetch_assoc( $query ) ) {

      $datos[] = array( 'fecha' => $row[ 'FECHA' ],
        'n_factura' => $row[ 'NUMERO_FACTURA' ],
        'n_pedido' => $row[ 'NUMERO' ],
        'cliente' => strtoupper( utf8_decode( $row[ 'CLIENTE' ] ) ),
        'valor_factura' => $row[ 'VALOR_FACTURA' ],
        'ayer' => $row[ 'AYER' ]
      );

    }
    echo json_encode( $datos );
    break;
  case 'ActualizarCoordenadas':
    {
      $lat = $_POST[ 'lat' ];
      $lng = $_POST[ 'lng' ];
      $cod = $_POST[ 'cod' ];
      $id = $_POST[ 'id' ];
      $idu = $_SESSION[ "ses_Id" ];


      $sp = mssql_init( 'P_SOLICITUDES_COORDENADAS_I' );
      mssql_bind( $sp, '@LAT', $lat, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LNG', $lng, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@COD', $cod, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@USR', $idu, SQLINT4, false, false );
      mssql_bind( $sp, '@ID', $id, SQLINT4, false, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
        //actualizo las coordenadas de la visita 
        $update =mssql_query(" 
        update t_visitas_vendedor set longitud='$lng',latitud='$lat' 
        where id=$id");
        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'AutorizarCoordenadas':
    {
      $id = $_POST[ 'id' ];
      $idu = $_SESSION[ "ses_Id" ];
      $sp = mssql_init( 'P_SOLICITUDES_COORDENADAS_U' );
      mssql_bind( $sp, '@ID', $id, SQLINT4, false, false );
      mssql_bind( $sp, '@USR', $idu, SQLINT4, false, false );
      $r = mssql_execute( $sp );
      if ( $r ) {
        //actualizdo los campos adicionales 
        $latcli=0;
        if(isset($_POST["latcli"])){
          $latcli=$_POST["latcli"];
        }
        $loncli=0;
        if(isset($_POST["loncli"])){
          $loncli=$_POST["loncli"];
        }
        $dir_visita='';
        if(isset($_POST["dir_visita"])){
          $dir_visita=$_POST["dir_visita"];
        }

        $update=mssql_query(" UPDATE T_SOLICITUDES_COORDENADAS 
        SET DIRECCION_CALCULADA ='".utf8_decode(trim($dir_visita))."' ,
        LATITUD_CLI ='".$latcli."' , 
        LONGITUD_CLI='".$loncli."' 
        WHERE ID=$id ");

        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case "SUBIR":
    $return = array( 'ok' => TRUE );
    $upload_folder = 'ImagenesWhatsapp';
    $nombre = $_POST[ 'nombre' ];

    $nombre_archivo = $_FILES[ 'archivo' ][ 'name' ];
    $tipo_archivo = $_FILES[ 'archivo' ][ 'type' ];
    $tipo_archivo = explode( "/", $tipo_archivo );

    if ( $tipo_archivo[ 1 ] == "jpeg" ) {
      $tipo_archivo = $_FILES[ 'archivo' ][ 'type' ];
      $tamano_archivo = $_FILES[ 'archivo' ][ 'size' ];
      $tmp_archivo = $_FILES[ 'archivo' ][ 'tmp_name' ];
      $archivador = $upload_folder . '/' . $nombre . '.jpeg';
      if ( !move_uploaded_file( $tmp_archivo, $archivador ) ) {
        echo "No se ha podido cargar la imagen .";
      } else {
        echo "true";
      }
    } else {
      echo "La imagen debe ser de tipo PNG.";
    }
    break;
  case 'ValidarGestionPendiente':
    {
      $id_vendedor = $_POST[ 'id_vendedor' ];
      $sql = "SELECT TOP 1
                tvv.id,
                ISNULL(tt.RAZON_COMERCIAL, tt.nombres) AS cliente_en_gestion 
              FROM T_VISITAS_VENDEDOR tvv
              INNER JOIN T_TERCEROS tt ON tt.CODIGO_SAP = tvv.CODIGO_SAP_CLI 
              WHERE tvv.ID_USUARIO = '" . $id_vendedor . "'
                AND CAST(tvv.FECHA_VISITA AS DATE) = CAST(GETDATE() AS DATE) 
                AND tvv.FECHA_INI_GESTION IS NOT NULL 
                AND tvv.FECHA_VISITO IS NULL
              ORDER BY tvv.ID DESC";
      $r = mssql_query( $sql );
      $datos = array();
      if ( $row = mssql_fetch_array( $r ) ) {
        $datos = array(
          'tiene_pendiente' => true,
          'id' => $row[ 'id' ],
          'cliente_en_gestion' => utf8_encode( $row[ 'cliente_en_gestion' ] )
        );
      } else {
        $datos = array(
          'tiene_pendiente' => false
        );
      }
      echo json_encode( $datos );
      mssql_close();
    }
    break;
  case 'IniciarGestion':
    {
      $sql = "UPDATE T_VISITAS_VENDEDOR SET FECHA_INI_GESTION = GETDATE() WHERE ID = '" . $_POST[ 'id' ] . "'";
      $r = mssql_query( $sql );
      if ( $r ) {
        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case "subirImgWhatsApp":


    $id = $_POST[ "id_gestion" ]; //id de la gestion 
    $id_usuario = $_SESSION[ "ses_Id" ];
    $imagenCodificada = $_POST[ "imagen" ];
    $idx = $_POST[ "idx" ];

    $imagenCodificadaLimpia = str_replace( "data:image/png;base64,", "", $imagenCodificada );
    $imagenDecodificada = base64_decode( $imagenCodificadaLimpia );

    $soporte = "evidencia_whatsapp_" . $id . "_" . $id_usuario . "-" . $idx . ".png";
    file_put_contents( $soporte, $imagenDecodificada );

    if ( file_exists( $soporte ) ) {

      uploadFileFtp( 'web/evidencias_gestion_programacion/' . $soporte, $soporte );
      unlink( $soporte );
      echo json_encode( array(
        'ok' => true,
        'id' => $id,
        'idx' => $idx,
        'soporte' => $soporte
      ) );


    } else {
      echo json_encode( array(
        'ok' => false,
        'id' => $id,
        'idx' => $idx,
        'soporte' => $soporte
      ) );
    }

    break;
  case "U_ENV_WP":
    $id_usuario = $_SESSION[ "ses_Id" ];
    $id = $_POST[ "id" ];

    if ( count( $_POST[ "evidencias" ] ) > 1 ) {
      $evidencias = implode( "-", $_POST[ "evidencias" ] );
    } else {
      //	$evidencias=implode("-",$_POST["evidencias"]);
      $evidencias = $_POST[ "evidencias" ][ 0 ];
    }


    $sql = mssql_query( "select evidencia_wp from t_visitas_vendedor WITH (NOLOCK) where id=" . $id );

    $data = '';

    while ( $r = mssql_fetch_array( $sql ) ) {
      $data = trim( $r[ "evidencia_wp" ] );
    }

    if ( $data != '' ) {

      $evidencias = $evidencias . "-" . $data;
      $update = mssql_query( "UPDATE 
			T_VISITAS_VENDEDOR SET EVIDENCIA_WP ='" . $evidencias . "' 
			WHERE ID=" . $id );

    } else {
      $update = mssql_query( "UPDATE 
			T_VISITAS_VENDEDOR SET EVIDENCIA_WP ='" . $evidencias . "' 
			WHERE ID=" . $id );
    }

    if ( $update ) {

      echo json_encode( array(
        'ok' => true,
        'id' => $id
      ) );

    } else {
      echo json_encode( array(
        'ok' => false,
        'id' => $id
      ) );

    }

    break;
  case "descargar_evidencia":

    $archivo = $_POST[ "archivo" ];
    /*
    	if($archivo!=''){

    		// ruta al archivo remoto
    		$remote_file ="web/evidencias_gestion_programacion/".$archivo;
    		$local_file  ="sys/".$archivo;
    		
    		// abrir un archivo para escribir
    		$handle = fopen($local_file, 'w');

    		$ftp_server = "192.168.1.10";//ip de la NAS
    		$ftp_user = "multiroma";
    		$ftp_pass = "Mul71dr0g4sR0m4$%";
    		// establecer una conexión básica
    		$conn_id = ftp_connect($ftp_server);

    		// iniciar sesión con nombre de usuario y contraseña
    		$login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
    		
    		// intenta descargar un $remote_file y guardarlo en $handle
    		if (($conn_id, $handle, $remote_file, FTP_BINARY, 0)) {
    		   echo "../models/".$local_file;
    		} else {
    		 echo "Ha habido un problema durante la descarga de $remote_file en $local_file\n";
    		}

    		// cerrar la conexión ftp y el gestor de archivo
    		ftp_close($conn_id);
    		fclose($handle);			
    		
    	}
    		*/
    break;
  case "delete_ftp":
    $id_usuario = $_SESSION[ "ses_Id" ];
    $id = $_POST[ "id" ];
    $idx = $_POST[ "idx" ];


    if ( deleteFtp( "web/evidencias_gestion_programacion/evidencia_whatsapp_" . $id . "_" . $id_usuario . "-" . $idx . ".png" ) ) {

      //actualiza
      $sql = mssql_query( "select evidencia_wp from t_visitas_vendedor where id=" . $id );
      $ids = array();
      $cadena_arr = array();

      while ( $r = mssql_fetch_array( $sql ) ) {
        $data = $r[ "evidencia_wp" ];
      }

      $new_arr = explode( "-", $data );

      foreach ( $new_arr as $a ) {

        if ( $a != $idx ) {
          $cadena_arr[] = $a;
        }
      }

      $soportes = implode( "-", $cadena_arr );

      $sql2 = mssql_query( "update t_visitas_vendedor set evidencia_wp='" . $soportes . "' where id=" . $id );

      if ( $sql2 ) {

        echo json_encode( array(
          'ok' => true,
          'id' => $id
        ) );

      } else {
        echo json_encode( array(
          'ok' => false,
          'id' => $id
        ) );
      }

    } else {
      echo json_encode(
        array( 'ok' => true )
      );
    }
    //debe actulizar el campo

    break;
  case "obtener_ftp":

    $id = $_POST[ "id" ];

    if ( isset( $_POST[ "id_usuario" ] ) ) {
      $id_usuario = $_POST[ "id_usuario" ];
    } else {
      $id_usuario = $_SESSION[ "ses_Id" ];
    }


    $sql = mssql_query( " SELECT EVIDENCIA_WP FROM T_VISITAS_VENDEDOR WITH (NOLOCK) WHERE ID=" . $id );

    $evidencias = '';
    $arrEvidencias = array();
    $imagenes = array();

    while ( $r = mssql_fetch_array( $sql ) ) {

      $evidencias = $r[ "EVIDENCIA_WP" ];
    }

    if ( $evidencias != '' ) {

      $arrEvidencias = explode( "-", $evidencias );

    }

    sort( $arrEvidencias );

    if ( count( $arrEvidencias ) > 0 ) {

      foreach ( $arrEvidencias as $e ) {

        if ( trim( $e ) != '' ) {
          $imagenes[] = array(
            'img' => "https://app.pwmultiroma.com/web/evidencias_gestion_programacion/evidencia_whatsapp_" . $id . "_" . $id_usuario . "-" . $e . ".png",
            'idx' => $e
          );
          /*$remote_file ="home/ADG/Documentos/evidencias_gestion_programacion/evidencia_whatsapp_".$id."_".$id_usuario."-".$e.".png";
				$local_file  ="sys/evidencia_whatsapp_".$id."_".$id_usuario."-".$e.".png";

				// abrir un archivo para escribir
				$handle = fopen($local_file, 'w');

				$ftp_server = "192.168.1.10";//ip de la NAS
				$ftp_user = "multiroma";
				$ftp_pass = "Mul71dr0g4sR0m4$%";
				// establecer una conexión básica
				$conn_id = ftp_connect($ftp_server);

				// iniciar sesión con nombre de usuario y contraseña
				$login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
			    $size=ftp_size($conn_id,$remote_file);
			  
			  if($size-1){
				  ftp_fget( $conn_id, $handle, $remote_file, FTP_BINARY, 0); 	
			  }	*/

        }

      } //foreach($arrEvidencias as $e){

    }

    echo json_encode( $imagenes );

    break;
  case "delete_local":

    $archivo = $_POST[ "archivo" ];

    if ( file_exists( 'sys/' . $archivo ) ) {
      unlink( 'sys/' . $archivo );
      echo json_encode( array(
        'ok' => true
      ) );
    } else {
      unlink( 'sys/' . $archivo );
      echo json_encode( array(
        'ok' => true
      ) );
    }

    break;
  case "list_proveedor":
    $dato = $_POST[ "term" ];
    $result = [];
    $sql = "
		 		SELECT 
				codigo_sap,
				nombres
				FROM T_TERCEROS 
				WHERE nombres like '%" . $dato . "%'  and  TIPO_TERCERO='Z001'
				ORDER BY
				nombres";
    $query = mssql_query( $sql );

    while ( $r = mssql_fetch_array( $query ) ) {
      $result[] = array(
        'codigo_sap' => $r[ "codigo_sap" ],
        'nombres' => utf8_encode( $r[ "nombres" ] ),
        'value' => utf8_encode( $r[ "codigo_sap" ] ) . '-' . utf8_encode( $r[ "nombres" ] )
      );
    }

    echo json_encode( $result );

    break;
  case "ConsularProductosSugeridos":

    $idGestion = $_POST[ "id" ];
    $sql = "
			
			SELECT 
			M.ID,
			M.DESCRIPCION,
			M.PRESENTACION,
			CASE WHEN T.NOMBRES IS NULL THEN M.LABORATORIO ELSE T.CODIGO_SAP+'-'+T.NOMBRES END AS LAB
			FROM T_MATERIALES_SUGERIDOS M
			LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP=M.LABORATORIO 
			WHERE M.ID_PROGRAMACION=" . $idGestion . " ";

    $exe = mssql_query( $sql );
    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {

      $datos[] = array(
        'descripcion' => utf8_encode( $r[ "DESCRIPCION" ] ),
        'presentacion' => trim( utf8_encode( $r[ "PRESENTACION" ] ) ),
        'lab' => utf8_encode( $r[ "LAB" ] ),
        'id' => $r[ "ID" ]
      );
    }

    echo json_encode( $datos );
    break;
  case "eliminarProductosSugeridos":

    $id = $_POST[ "id" ];
    $sql = mssql_query( "DELETE FROM T_MATERIALES_SUGERIDOS WHERE ID=" . $id );

    if ( $sql ) {
      echo json_encode( array(
        'ok' => true,
        'id' => $id
      ) );
    } else {
      echo json_encode( array(
        'ok' => false,
        'id' => $id
      ) );
    }

    break;
  case "reprogramar_hoy":

    $fecha1 = date( "Y-m-d H:m:i" );
    $fecha2 = date( "Y-m-d" ) . ' 18:00:00';

    $timestamp1 = strtotime( $fecha1 );
    $timestamp2 = strtotime( $fecha2 );

    $diferencia_en_segundos = $timestamp2 - $timestamp1;
    $diferencia_en_horas = $diferencia_en_segundos / 3600;

    $horas = round( $diferencia_en_horas ); // Imprimir la diferencia en horas
    $inincial = 11 - $horas;

    $horario_valido = array( "08:00", "08:15", "08:30", "09:00", "09:15", "09:30", "10:00", "10:15", "10:30", "11:00", "11:15", "11:30", "12:00", "12:15", "12:30", "13:00", "13:15", "13:30", "14:00", "14:15", "14:30", "15:00", "15:15", "15:30", "16:00", "16:15", "16:30", "17:00", "17:15", "17:30", "18:00" );
    $resp = array();

    for ( $i = $inincial; $i < count( $horario_valido ); $i++ ) {
      $resp[] = $horario_valido[ $i ];
    }

    echo json_encode( $resp );

    break;
  case "update_reprogramar_hoy":

    $fecha = date( "m-d-Y" ) . ' ' . $_POST[ "hora" ] . ':00';
    $tipo = $_POST[ "tipo" ];
    $id = $_POST[ "id" ];
    $nota = $_POST[ "nota" ];


    $update = "UPDATE T_VISITAS_VENDEDOR 
				    SET REPROGRAMADO			 =1 ,
						ESTADO_VISITA='V',
					    FECHA_HORA_REPROGRAMADO  =CAST('" . $fecha . "' AS DATETIME) ,
						VENTA_CONCLUIDA_POR='" . $tipo . "',
						NOTA_GENERAL_GESTION ='" . $nota . "'
				  WHERE ID=" . $id;
    //echo $update;
    $exe = mssql_query( $update );


    if ( $exe ) {
      echo json_encode( array(
        'ok' => true,
        'mensaje' => 'Se actualizo correctamente la gestion'
      ) );
    } else {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'Error al guardar la gestion'
      ) );
    }
    break;
  case "update_reprogramar_fecha":

    $fecha = $_POST[ "fecha" ];
    $fecha = explode( "/", $_POST[ "fecha" ] );
    $fecha = $fecha[ 0 ] . "-" . $fecha[ 1 ] . "-" . $fecha[ 2 ];
    $nota = $_POST[ "nota" ];
    $tipo = $_POST[ "tipo" ];
    $id = $_POST[ "id" ];

    $insert = mssql_query( " INSERT INTO
						dbo.T_VISITAS_VENDEDOR(  
						ID_USUARIO,
						CODIGO_SAP_CLI,
						FECHA_VISITA,
						OBJETIVO_VENTA,
						OBJETIVO_CARTERA,
						TIPO_PROGRAMACION,
						RAZON_IMPREVISTO,
						NOTAS,
						OBJETIVO_JURIDICA,
						TIPO_REGISTRO,
						TIPO_GESTION,
						PUNTO_ENCUETRO 
					  )
					  SELECT 
						ID_USUARIO,
						CODIGO_SAP_CLI,
						CAST('" . $fecha . "' AS DATE),
						OBJETIVO_VENTA,
						OBJETIVO_CARTERA,
						'P',
						RAZON_IMPREVISTO,
						NOTAS,
						OBJETIVO_JURIDICA,
						TIPO_REGISTRO,
						TIPO_GESTION,
						PUNTO_ENCUETRO 	  
					  FROM T_VISITAS_VENDEDOR WITH (NOLOCK)
					  WHERE ID=" . $id );


    if ( $insert ) {
      $update = "
						UPDATE T_VISITAS_VENDEDOR
						SET REPROGRAMADO			=2,
							FECHA_HORA_REPROGRAMADO  =CAST('" . $fecha . "' AS DATETIME),
							VENTA_CONCLUIDA_POR='" . $tipo . "',
							ESTADO_VISITA ='V',
							FECHA_VISITO=GETDATE(),
							NOTA_GENERAL_GESTION ='" . $nota . "'
					   WHERE ID=" . $id;

      $exe = mssql_query( $update );

      if ( $exe ) {
        echo json_encode( array(
          'ok' => true,
          'mensaje' => 'Se actualizo correctamente la gestion'
        ) );
      } else {
        echo json_encode( array(
          'ok' => false,
          'mensaje' => 'Error al actualizar la gestion'
        ) );
      }
    } else {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'Error al insetar el registro!'
      ) );
    }

    break;
  case "recorar_programacion_cliente":
    $sql = "select  from t_visitas_vendedor WITH (NOLOCK) where REPROGRAMADO=1 and estado='P' and ID_USUARIO = " . $_SESSION[ "ses_Id" ];
    $exe = mssql_query( $sal );
    $datos = array();


    break;
  case "s_presupuesto_cartera":
    $org = $_SESSION[ "ses_NumOrg" ];
    $codigo_sap = $_POST[ "codigo_sap" ];
    $oficina = $_SESSION[ "ses_OfcVentas" ];
    $mes = ( int )date( "m" );
    $anio = date( "Y" );

    $sql = "
				SELECT 
				T.CODIGO_SAP,
				RECAUDO = isnull((
					SELECT 
					(SUM(R.VALOR)*-1) AS VALOR
					FROM V_REACUDO R
					WHERE
						R.CLASE = 'DZ'    
						AND R.CONDICION_PAGO <> 'Z001' 
						AND R.CODIGO_SAP = T.CODIGO_SAP
						AND R.ZONA_VENTAS = O.ZONA_VENTAS 
						AND MONTH(R.FECHA_CONTABILIZACION)=$mes
						AND YEAR(R.FECHA_CONTABILIZACION)=$anio
				),0),
				PRESUPUESTO=(
								SELECT
								P.VALOR_PRESUPUESTO 
								FROM 
								T_PRESUPUESTO_CARTERA P
								WHERE P.MES=$mes
								AND P.ANIO=$anio
								AND P.CODIGO_SAP_CLIENTE =T.CODIGO_SAP
								AND P.ORGANIZACION_VENTAS=O.ORGANIZACION_VENTAS
				)
				FROM T_TERCEROS T
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP=T.CODIGO_SAP AND O.CANAL_DISTRIBUCION='10'
				WHERE T.CODIGO_SAP='" . $codigo_sap . "' ";

    $exe = mssql_query( $sql );
    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {
      $datos[] = array(
        'presupuesto' => $r[ "PRESUPUESTO" ],
        'recaudo' => $r[ "RECAUDO" ]
      );
    }

    echo json_encode( $datos );

    break;
  case "s_presupuesto_ventas":
    $org = $_SESSION[ "ses_NumOrg" ];
    $codigo_sap = $_POST[ "codigo_sap" ];
    $mes = date( "m" );
    $anio = date( "Y" );

    $sql = "
			SELECT 
			T.CODIGO_SAP as codigo_sap,
			ISNULL(p.VALOR_PRESUPUESTO,0) as presupuesto,
			ejecutado =(select 
						isnull(sum(f.p_neto),0) 
						from v_facturacion f 
						where 
						f.codigo_sap = t.codigo_sap and 
						f.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12','zf13','zf14','zf15','zf16','zf17','zf18','ZNC2','S1') and  
						f.organizacion_ventas = o.organizacion_ventas and 
						year(f.fecha)  = " . $anio . " and
						month(f.fecha) = " . $mes . ")
			FROM T_TERCEROS T
			INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP=T.CODIGO_SAP
			LEFT  JOIN T_PRESUPUESTO		   P ON P.CODIGO_SAP_CLIENTE = O.CODIGO_SAP AND  
															P.CODIGO_SAP_VENDEDOR = O.CODIGO_VENDEDOR AND 
															P.ORGANIZACION_VENTAS=O.ORGANIZACION_VENTAS AND
															P.MES  = " . $mes . " AND 
															P.ANIO = " . $anio . "
			WHERE T.CODIGO_SAP='" . $codigo_sap . "' AND O.ORGANIZACION_VENTAS='" . $org . "' ";

    $exe = mssql_query( $sql );
    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {
      $datos[] = array(
        'presupuesto' => $r[ "presupuesto" ],
        'ejecutado' => $r[ "ejecutado" ]
      );
    }

    echo json_encode( $datos );
    break;
  case "listVisitas":
    $codigo_sap = $_POST[ "codigo_sap" ];
    $usuario = $_POST[ "usuario" ];

    $sql = "
			SELECT 
			ESTADO_VISITA,
			CAST(FECHA_VISITA AS DATE) AS FECHA_VISITA,
			ID_USUARIO,
			DAY(FECHA_VISITA) AS DIA,
			OBJETIVO_VENTA
			FROM T_VISITAS_VENDEDOR WITH (NOLOCK)
			WHERE CODIGO_SAP_CLI='" . $codigo_sap . "' 
			AND ID_USUARIO=" . $usuario . " 
			AND MONTH(FECHA_VISITA)=MONTH(GETDATE()) 
			AND YEAR(FECHA_VISITA)=YEAR(GETDATE())";
    $sql .= " 
			ORDER BY 
			FECHA_VISITA";
    $exe = mssql_query( $sql );

    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {
      $datos[] = array(
        'estado_visita' => $r[ "ESTADO_VISITA" ],
        'fecha_visita' => $r[ "FECHA_VISITA" ],
        'venta' => $r[ "OBJETIVO_VENTA" ],
        'dia' => $r[ "DIA" ]
      );
    }

    echo json_encode( $datos );
    break;
  case "venta_cliente_usuario":
    $usuario    = trim($_SESSION[ "ses_Login" ]);
    $codigo_sap = trim($_POST[ "codigo_sap" ]);

    $sql = "SELECT 
			  SUM(ISNULL(P.VALOR+P.VALOR_IVA,0)) AS compra
			  FROM T_PEDIDOS P
			  WHERE P.CODIGO_SAP='" . $codigo_sap . "' 
			  AND P.USUARIO='" . $usuario . "' 
			  AND CAST(P.FECHA_PEDIDO AS DATE) = CAST(GETDATE() AS DATE) ";

    $exe = mssql_query( $sql );
    $datos = array();

    while ( $r = mssql_fetch_array( $exe ) ) {
      $datos = array(
        'compra' => $r[ "compra" ]
      );
    }

    echo json_encode( $datos );

    break;
  case "insert_factura_pos_venta":

    $id_gestion = $_POST[ "id_gestion" ];
    $factura = $_POST[ "factura" ];

    //valido si la factura ya fue agregada
    $sql = mssql_query( "select numero_factura from T_POSVENTA_FACTURAS where numero_factura='" . $factura . "' " );

    $existe = false;

    while ( $r = mssql_fetch_array( $sql ) ) {
      $existe = true;
    }


    if ( $existe ) {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'La factura ya ha sido agregada'
      ) );
      return;
    }

    $sql = "insert into T_POSVENTA_FACTURAS(id_gestion,numero_factura) values(" . $id_gestion . ",'" . $factura . "')";
    $query = mssql_query( $sql );

    if ( $query ) {
      echo json_encode( array(
        'ok' => true,
        'mensaje' => 'Se inserto el registro'
      ) );
    } else {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'Error el insertar el datos'
      ) );
    }

    break;
  case "facturaPosVenta":

    $codigo_sap = $_POST[ "codigo_sap" ];

    $sql = mssql_query("SELECT TOP 1
    V.numero_documento AS  NUMERO_FACTURA,
    V.fecha_documento AS FECHA_FIN,
    CAST(SUM(V.valor_neto) AS NUMERIC(12,0)) AS VALOR,
    ISNULL(P.NUMERO_FACTURA,'0') AS TIENE_POS_VENTA
    FROM T_FACTURACION_SAP V 
    LEFT JOIN T_POSVENTA_FACTURAS P ON P.NUMERO_FACTURA=V.numero_documento
    WHERE  V.tipo_documento LIKE 'ZF%'
    AND  V.codigo_cliente ='$codigo_sap'
    AND  V.fecha_documento>=DATEADD(DAY,-21,CAST(GETDATE() AS DATE))  
    AND  V.fecha_documento<=CAST(DATEADD(HOUR,-48,GETDATE()) AS DATE)
    GROUP BY
    V.numero_documento,
    V.fecha_documento,
    P.NUMERO_FACTURA
    ORDER BY
    v.fecha_documento DESC " );

    $datos = array();

    while ( $r = mssql_fetch_array( $sql ) ) {
      $datos = array(
        'numero_factura' => $r[ "NUMERO_FACTURA" ],
        'fecha' => $r[ "FECHA_FIN" ],
        'valor' => $r[ "VALOR" ],
        'posventa' => $r[ "TIENE_POS_VENTA" ],
      );
    }

    echo json_encode( $datos );

    break;
  case "EnviarPedidoEmail":

    require_once '../resources/tcpdf/tcpdf/tcpdf.php';
    require_once '../models/funciones.php';
    class MYPDF extends TCPDF {
      function Header2( $nombre, $nit, $dir, $ciudad, $tel, $vendedor, $numero, $numero_sap, $org, $fechaPed, $tipo ) {
        $fechaAct = date( "Y-m-d" );
        $this->setxy( 10, 10 );
        $this->SetFont( "", "B", 8 );
        if ( $org == '1000' ) {
          $this->Image( '../resources/images/logo_cm.jpg', 11, 12, 32 );
          $this->ln( 22 );
          $this->SetFont( "", "B", 7 );
          $this->Cell( 30, 4, "Nit: 823.000.097-1", 0, 1, "C" );
          $this->Cell( 30, 4, "Calle 29 #8-69 - Monteria - Cordoba", 0, 1, "C" );
          $this->Cell( 30, 4, "PBX 7925055 - 7815778 - 7924218", 0, 1, "C" );
          $this->Cell( 30, 4, "IVA REGIMEN COMUN", 0, 1, "C" );
        } else if ( $org == '2000' ) {
          $this->Image( '../resources/images/logo_roma.jpg', 11, 12, 32 );
          $this->ln( 22 );
          $this->SetFont( "", "B", 7 );
          $this->Cell( 30, 4, "Nit: 890.901.475", 0, 1, "C" );
          $this->Cell( 30, 4, "Cra 43G # 27-36 - Medellin - Antioquia", 0, 1, "C" );
          $this->Cell( 30, 4, "PBX 2619491 - 2619490 - 2619494 ", 0, 1, "C" );
          $this->Cell( 30, 4, "IVA REGIMEN COMUN", 0, 1, "C" );
        }
        $this->setxy( 50, 10 );

        $desc = 'PW TIPO COTIZACION VIGENTE SOLO POR HOY';

        $tbl = <<<EOD
			<table border="" cellpadding="1" cellspacing="2" nobr="true" width="251">
			<tr>
			  <th colspan="2" align="center" style="font-size: 10; font-family: bold;">$desc</th>
			</tr>
           <tr>
			  <td width="41" style="font-size: 7;">Cliente </td>
			  <td width="210" style="font-size: 7.5;">$nombre</td>
			</tr>
			<tr>
			  <td style="font-size: 6.5;">Nit </td>
			  <td style="font-size: 8;">$nit</td>
			</tr>
			<tr>
		      <td style="font-size: 7;">Direccion </td>
			  <td style="font-size: 7.5;">$dir</td>
			</tr>
			<tr>
			<td style="font-size: 7;">Ciudad </td>
			  <td style="font-size: 7.5;">$ciudad</td>
			</tr>
			<tr>
			  <td style="font-size: 7;">Telefono </td>
		 	  <td style="font-size: 7.5;">$tel</td>
			</tr>
			<tr>
			  <td style="font-size: 7;">Vendedor </td>
			  <td style="font-size: 7.5;">$vendedor</td>
			 </tr>
		  </table>
EOD;
        $this->writeHTML( $tbl, true, false, false, false, '' );
        $this->setxy( 140, 10 );
        $tbl2 = <<<EOD
			<table border="" cellpadding="1" cellspacing="2" nobr="true" width="212">
			 <tr>
				<th colspan="2" align="left" style="font-size: 10; font-family: bold;">N° Tmp</th>
			 </tr>
			 <tr>
			  <td colspan="2" width="160" style="font-size: 15; background-color:#C9C9C9" align="center">$numero</td>
			 </tr>
			 <tr>
				<th colspan="2" align="left" style="font-size: 10; font-family: bold;">N° SAP</th>
			 </tr>
			 <tr>
			  <td colspan="2" width="160" style="font-size: 15; background-color:#C9C9C9" align="center">$numero_sap</td>
			 </tr>
			 <tr>
			  <td style="font-size: 7;">Fecha Toma:</td>
			  <td style="font-size: 7.5;">$fechaPed</td>
			 </tr>
			 <tr>
			  <td style="font-size: 7;">Fecha Actual:</td>
			  <td style="font-size: 7.5;">$fechaAct</td>
			 </tr>
			</table>
EOD;
        $this->writeHTML( $tbl2, true, false, false, false, '' );
      }

      function Footer() {
        $this->SetY( -15 );
        $this->SetX( 10 );
        $this->SetFont( '', 'B', 7 );
        $this->Cell( 15, 4, 'Página  ' . $this->getAliasNumPage() . ' de ' . $this->getAliasNbPages(), 0, 0, 'L' );
      }
    }
    $pdf = new MYPDF( 'P', 'mm', 'Legal' );
    $pdf->Open();
    $pdf->AddPage();


    conectar();
    $pedido = $_POST[ 'ped' ];
    $sql = "select
            p.numero,
			p.numero_sap,
			p.organizacion_ventas,
			x.descripcion as bodega, 
			t.nit,
			t.nombres,
			t.razon_comercial,
			t.direccion,
			t.ciudad,
			isnull(t.telefono1+'-'+t.telefono2+'-'+t.telefono3,0) as telefonos,
			isnull(p.notas,'') as nota,
			p.valor_total,
			cast(p.fecha_pedido as date) as fecha_pedido,
			p.usuario,
            v.nombres as vendedor,
            isnull(t.email,'-') as email
		from t_pedidos_tmp p 
		inner join t_terceros 				t on t.codigo_sap 	 = p.codigo_sap
		inner join t_terceros_organizacion 	o on o.codigo_sap    = t.codigo_sap and o.organizacion_ventas = p.organizacion_ventas
		left  join t_terceros 				v on v.codigo_sap 	 = o.codigo_vendedor
		left  join t_oficinas_ventas 		x on x.oficina_ventas= p.oficina_ventas
		where p.numero = '" . $pedido . "'";
    $dato = mssql_fetch_array( mssql_query( $sql ) );
    mssql_close();


    $pdf->Header2( utf8_encode( trim( $dato[ 'nombres' ] ) ),
      trim( $dato[ 'nit' ] ),
      utf8_encode( trim( $dato[ 'direccion' ] ) ),
      utf8_encode( trim( $dato[ 'ciudad' ] ) ),
      trim( $dato[ 'telefonos' ] ),
      utf8_encode( trim( $dato[ 'vendedor' ] ) ),
      trim( $dato[ 'numero' ] ),
      trim( $dato[ 'numero_sap' ] ),
      trim( $dato[ 'organizacion_ventas' ] ),
      trim( $dato[ 'fecha_pedido' ] ), 0 );
    $org = '';
    $slogan = '';
    $asunto = '';
    $mail_c = trim( $dato[ 'email' ] );
    $mail = $_SESSION[ "ses_Email" ];

    if ( $dato[ 'organizacion_ventas' ] == '1000' ) {
      $url = 'www.multidrogas.com';
      $slogan = 'CM de Colombia S.A.S el socio leal y estratégico del droguista colombiano';
      $asunto = 'Pedidos WEB CM';
      $para = $mail_c . ';' . $mail;
      $titulo = utf8_decode( $dato[ "usuario" ] ) . " - NUEVA COTIZACION " . $dato[ 'numero' ] . " WEB CM PARA " . utf8_decode( $dato[ 'nombres' ] );
      $color = '#008996';
    } else {
      $url = 'www.dfroma.com';
      $slogan = 'Distribuidora farmaceutica ROMA S.A';
      $asunto = 'Pedidos WEB ROMA';
      $para = $mail_c . ';' . $mail;
      $titulo = utf8_decode( $dato[ "usuario" ] ) . " - NUEVA COTIZACION " . $dato[ 'numero' ] . " WEB ROMA PARA " . utf8_decode( $dato[ 'nombres' ] );
      $color = '#FFB200';
    }


    $msg = '<!doctype html>
					<head>
					<meta charset="utf-8">
					  <style>
					  #customers {
						  font-family: Arial, Helvetica, sans-serif;
						  border-collapse: collapse;
						  width: 100%;
						}

						#customers td, #customers th {
						  border: 1px solid #ddd;
						  padding: 8px;
						}

						#customers tr:nth-child(even){background-color:' . $color . ';}

						#customers tr:hover {background-color: #ddd;}

						#customers th {
						  padding-top: 12px;
						  padding-bottom: 12px;
						  text-align: left;
						  background-color:' . $color . ';
						  color: white;
						}
					  </style>
					</head>
					<body>
					<table align="center" border="1" id="customers" rules="cols">
					 <thead>
					  <tr><th colspan="2">COTIZACION</th></tr>
					 </thead>
					 <tbody>
					  <tr><td colspan="2" align="center">Nuestro sistema ha detectado la generacion de una cotizacion</td></tr>
					  <tr>
					   <td><b>Numero</b></td><td>' . $dato[ 'numero' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Bodega</b></td><td>' . $dato[ 'bodega' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Nit</b></td><td>' . $dato[ 'nit' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Cliente</b></td><td>' . utf8_decode( $dato[ 'nombres' ] ) . '</td>
					  </tr>
					  <tr>
					   <td><b>Ciudad</b></td><td>' . $dato[ 'ciudad' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Valor</b></td><td>$' . number_format( $dato[ 'valor_total' ] ) . '</td>
					  </tr>
					  <tr>
					   <td><b>Notas</b></td><td>' . utf8_decode( $dato[ 'nota' ] ) . '</td>
					  </tr>
					 </tbody>
					 <tfoot>
					  <tr><td colspan="2" align="center">' . $slogan . '</td></tr>
					  <tr><td colspan="2" align="center">' . $url . '</td></tr>
					 </tfoot>
					</table>
					</body>
					</html>';
    //-----DETALLE----------------------------------------------------------------------------------------------------------------------------------------------
    $pdf->setxy( 10, 55 );
    $tb = <<<EOD
		 <table border="1" cellpadding="1" cellspacing="0"  width="100%" nobr="true">
		   <thead>
			<tr align="center">
				<th style="font-size: 7;" width="45">Codigo</th>
				<th style="font-size: 7;" width="290">Descripcion</th>
				<th style="font-size: 7;" width="19">Cant</th>
				<th style="font-size: 7;" width="45">P. Unit</th>
				<th style="font-size: 7;" width="20">Dcto</th>
				<th style="font-size: 7;" width="50">P. Neto</th>
				<th style="font-size: 7;" width="20">IVA</th>
				<th style="font-size: 7;" width="50">Total</th>
			</tr>
		   </thead>
		   <tbody>
EOD;
    //-----DETALLE SQL--------------------------------------------------------------------------------------------
    conectar();
    $sql = "select
			 d.codigo,
			 case 
			 when m.descripcion2 is null then case 
												 when isnull(b.codigo_material_n,0)<> '0' then b.descripcion
												 else m.descripcion
											   end
			 else case 
					 when isnull(b.codigo_material_n,0)<> '0' then b.descripcion
					 else m.descripcion2
				   end 
			 end as descripcion,
			 d.iva,
			 isnull(d.descuento,0) as descuento,
			 d.valor_unitario,
			 (round((d.valor_unitario)*(1+isnull(D.iva/100,0))*(1-isnull(d.descuento/100,0)),0)) as valor_neto,
			 round(((d.valor_unitario)*(1-isnull(d.descuento/100,0))*isnull(D.iva/100,0))*d.cantidad,0) as valor_iva,
			 d.cantidad,
			 case when m.tipo_material = 'ZKIT' then 0 else d.valor_total end as valor_total,
			 upper(p.notas) as notas
			 
			from t_pedidos_detalle_tmp d 
			inner join t_pedidos_tmp            p on p.numero = d.numero
			inner join t_materiales             m on m.codigo_material = d.codigo
			left  join t_materiales_bonificados b on b.codigo_material_v = d.codigo and 
													 cast(b.fecha_inicio as date) <= cast(getdate() as date) and 
													 cast(b.fecha_fin as date)    >= cast(getdate() as date) and
													 b.tipo = 'b' and
													 b.oficina_ventas = p.oficina_ventas and 
                                                     isnull(b.anulado,0) = 0 and b.canal_distribucion = p.canal_distribucion
			where 
			d.numero = '" . $pedido . "'";
    $q = mssql_query( $sql );
    $items = 0;
    $unida = 0;
    $vlr_total = 0;
    $vlr_unit = 0;
    $vlr_iva = 0;
    $notas = '';
    while ( $r = mssql_fetch_array( $q ) ) {
      $items++;
      $unida += ( int )$r[ 'cantidad' ];
      $vlr_total += ( float )$r[ 'valor_total' ];
      $vlr_unit += ( float )$r[ 'valor_unitario' ] * $r[ 'cantidad' ];
      $vlr_iva += ( float )$r[ 'valor_iva' ];
      $codigo = $r[ 'codigo' ];
      $descripcion = utf8_encode( $r[ 'descripcion' ] );
      $cantidad = $r[ 'cantidad' ];
      $v_unitario = number_format( $r[ 'valor_unitario' ] );
      $iva = $r[ 'iva' ];
      $descuento = $r[ 'descuento' ];
      $v_neto = number_format( $r[ 'valor_neto' ] );
      $v_total = number_format( $r[ 'valor_total' ] );
      $notas = $r[ 'notas' ];
      $tb .= <<<EOD
			<tr align="center">
				<td style="font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="45">$codigo</td>
				<td style="font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="290" align="left">$descripcion</td>
				<td style="font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="19">$cantidad</td>
				<td style="text-align:right; font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="45">$$v_unitario</td>
				<td style="font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="20">$descuento</td>
				<td style="text-align:right; font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="50">$$v_neto</td>
				<td style="font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="20">$iva</td>
				<td style="text-align:right; font-size: 7; border-right: 1px solid #000; border-left: 1px solid #000;" width="50">$$v_total</td>
			</tr>
EOD;
    }
    $vlr_unit = number_format( $vlr_total - $vlr_iva );
    $vlr_total = number_format( $vlr_total );

    $vlr_iva = number_format( $vlr_iva );
    $tb .= <<<EOD
   </tbody>
  </table>
  <table border="0" cellpadding="1" cellspacing="0"  width="100%">
	 <thead>
	    <tr>
		 <td>&nbsp;</td>
		</tr>
		<tr>
		 <td width="330"style="font-size: 6; border-bottom:1px solid #000;"></td>
		 <td width="30" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">N° ITEM</td>
		 <td width="20" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">$items</td>
		 <td width="40" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">TOT UNIT.</td>
		 <td width="20" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">$unida</td>
		 <td width="50" style="background-color:#C9C9C9;font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;"> SUBTOTAL</td>
		 <td width="50" align="rigth" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">$$vlr_unit</td>
		</tr>
		<tr>
		 <td rowspan="3" width="440" style="font-size: 6; border-bottom:1px solid #000; border-left: 1px solid #000;">$notas</td>
		 <td width="50" style="background-color:#C9C9C9;font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;"> VLR IVA</td>
		 <td width="50" align="rigth" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">$vlr_iva</td>
		</tr>
		<tr>
		 
		 <td width="50" style="background-color:#C9C9C9;font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;"> TOTAL</td>
		 <td width="50" align="rigth" style="font-size: 6; border-top:1px solid #000;border-bottom:1px solid #000; border-right: 1px solid #000; border-left: 1px solid #000;">$$vlr_total</td>
		</tr>
	  </thead>
  </table>
EOD;
    $pdf->writeHTML( $tb, true, false, false, false, '' );
    $archivo = __DIR__ . '/../resources/tcpdf/PDF_Pedidos/' . $_POST[ 'ped' ] . date( 'Ymd His' ) . '.pdf';

    require_once( '../resources/PhPMailer/Email.php' );

    $pdf->Output( $archivo, 'F' );

    EnviarMail( $titulo, $msg, $asunto, $para, $archivo, 1 );
    unlink( $archivo );


    break;
  case "s_cupos_credito":
    $codigo_sap = $_POST[ "codigo_sap" ];
    $org = $_POST[ "org" ];

    /*if($org=='' || $org==''){
    	echo json_encode(
    			array(
    					'cupo_credito'		=>'No se detecto organiazacion',
    					'cupo_utilizado'	=>'No se detecto organiazacion',
    					'cupo_disponible'	=>'No se detecto organiazacion',
    			)
    	);
    	return ;
    }*/

    $sql = "select 
			  cupo_credito
			  from t_terceros t
			  where codigo_sap='" . $codigo_sap . "'";
    $exe = mssql_query( $sql );
    $cupo = 0;

    while ( $r = mssql_fetch_array( $exe ) ) {
      $cupo = $r[ "cupo_credito" ];
    }


    if ( $codigo_sap == '10248298' ) {
      $org = '1000';
    }
    /*	$sql="SELECT 
		      SUM(cartera.DMBTR) AS CARTERA_TOTAL,
 			  SUM(
			   		CASE WHEN DAYS_BETWEEN(VENCI,now())<0
			   			THEN  cartera.DMBTR 
					ELSE 0 END
			  ) AS SIN_VENCER
			  FROM ".'"'."_SYS_BIC".'"'.".".'"'."BI-Reporting/AV_CARTERA".'"'." as cartera
			  LEFT JOIN ".'"'."_SYS_BIC".'".'.'"'."BI-Reporting/ATV_CUSTOMERSALES".'"'." as cliente on (    cartera.KUNNR   = cliente.KUNNR and 
			    cartera.BUKRS = cliente.BUKRS
			   )
			   LEFT JOIN  ".'"'."SAPABAP1".'"."'."VBRK".'"'." as Factura on ( cartera.VBELN = Factura.VBELN)
			   WHERE 
				   H_BLART IN('RV') 
				   AND cliente.VKORG='".$org."' AND cliente.BZIRK <>'' 
				   AND cartera.KUNNR='00".$codigo_sap."' ";
	
		$sql.="
			   GROUP BY
			   cliente.BZIRK,
			   cartera.KUNNR ";*/

    //$r=generarArrayHana($sql);
    $sql = "SELECT 
			    SUM(V.IMPORTE) AS CARTERA_TOTAL
			  FROM V_CARTERA V WITH (NOLOCK) 
			  WHERE 
				V.CLIENTE  = '$codigo_sap' AND
				V.SOCIEDAD = '$org' AND 
				V.DOCUMENTO_COMPENSACION = '-' AND
				V.CLASE_DOCUMENTO <> 'WL' AND
				V.FECHA_BASE >= '" . date( "Y" ) . "0101' AND V.FECHA_BASE < '" . ( date( "Y" ) + 1 ) . "0101' AND 
				V.CLASE_DOCUMENTO = 'RV'";


    $cupo_utilizado = 0;
    // while($reg=mssql_fetch_array($r)){
    $r = GenerarArray( $sql, '' );

    foreach ( $r as $reg ) {
      $cupo_utilizado = round( $reg[ "CARTERA_TOTAL" ], 0 );
    }

    $datosSend = array(
      'cupo_credito' => $cupo,
      'cupo_utilizado' => $cupo_utilizado,
      'cupo_disponible' => $cupo - $cupo_utilizado,
    );

    echo json_encode( $datosSend );

    break;
  case "list_programaciones_clientes":

    $fecha_ini = explode( "-", $_POST[ "fecha_ini" ] );
    $fecha_fin = explode( "-", $_POST[ "fecha_fin" ] );
    $fecha_ini = $fecha_ini[ 1 ] . "-" . $fecha_ini[ 0 ] . "-" . $fecha_ini[ 2 ];
    $fecha_fin = $fecha_fin[ 1 ] . "-" . $fecha_fin[ 0 ] . "-" . $fecha_fin[ 2 ];

    $codigo_sap = $_POST[ "codigo_sap" ];

    $sql = "
				select 
				cast(v.fecha_visita as date ) as fecha_visita,
				v.objetivo_venta,
				cast(v.fecha_programacion as date) as fecha_programacion,
				u.nombres+' '+u.apellidos as usuario,
				r.titulo as rol,
				v.estado_visita
				from t_visitas_vendedor v WITH (NOLOCK)
				inner join t_usuarios u on u.id=v.id_usuario
				inner join t_roles    r on r.id=u.roles_id
				where v.fecha_visita between cast('" . $fecha_ini . "' as date) and cast('" . $fecha_fin . "' as date) 
				and v.codigo_sap_cli ='" . $codigo_sap . "' ";

    $exe = mssql_query( $sql );
    $datos = array();

    while ( $v = mssql_fetch_array( $exe ) ) {

      $datos[] = array(
        'fecha_visita' => $v[ "fecha_visita" ],
        'fecha_programacion' => $v[ "fecha_programacion" ],
        'usuario' => $v[ "usuario" ],
        'rol' => $v[ "rol" ],
        'estado_visita' => $v[ "estado_visita" ]
      );
    }

    echo json_encode( $datos );

    break;
  case "ultimocontacto":

    $codigo_sap = $_POST[ "codigo_sap" ];
    $id_usuario = $_POST[ "id_usuario" ];

    $sql = "select top 1 
		nombre_contacto 
		from t_visitas_vendedor 
		where codigo_sap_cli='" . $codigo_sap . "' and 
		id_usuario=" . $id_usuario . " and 
		estado_visita<>'P' 
		order by 
		fecha_visito desc ";

    $exe = mssql_query( $sql );
    $respuesta = array();


    while ( $r = mssql_fetch_array( $exe ) ) {
      $respuesta = array(
        'nombre_contacto' => $r[ "nombre_contacto" ]
      );
    }
    echo json_encode( $respuesta );
    break;
  case "cargarMotivosNoVenta":

    $sql = "select id, descripcion as motivo from t_razones_no_ventas";
    $exe = mssql_query( $sql );
    $respuesta = array();

    while ( $r = mssql_fetch_array( $exe ) ) {
      $respuesta[] = array(
        'id' => $r[ "id" ],
        'motivo' => utf8_encode( $r[ "motivo" ] )
      );
    }
    echo json_encode( $respuesta );

    break;
  case "cont_visitas_cliente":

    $codigo_sap = $_POST[ "codigo_sap" ];

    $nvisitas = GenerarArray( "
			select TOP 3
			 ID
			from T_VISITAS_VENDEDOR v 
			where v.CODIGO_SAP_CLI='$codigo_sap' 
			and cast(v.FECHA_VISITA as date)<=cast(getdate() as date)
      and v.ESTADO_VISITA IN('V','C') 
      ORDER BY
      V.FECHA_VISITO DESC ",'' );
/*
    while ( $r = mssql_fetch_array( $nvisitas ) ) {
      $n = $r[ "n" ];
    }

    echo json_encode( array(
      'n' => $n
    ) );*/
    echo json_encode( array('n'=> count( $nvisitas) ));
    break;
  case "updateObjetivos":
    $campo = $_POST[ 'campoObj' ];
    $texto = $_POST[ 'texto' ];
    $id = $_POST[ 'idGestion' ];
    $sql = " UPDATE T_VISITAS_VENDEDOR SET $campo = '$texto' WHERE ID = $id";
	$query = mssql_query( $sql );

    if ( $query ) {
      echo json_encode( array(
        'ok' => true,
        'mensaje' => 'Se actualizo el registro'
      ) );
    } else {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'Error el actualizar el registro'
      ) );
    }
    break;
    case "log_act_coordenadas":

        $lat_cli  =trim($_POST["lat_cli"]);
        $long_cli =trim($_POST["long_cli"]);
        $lat_vis  =trim($_POST["lat_vis"]);
        $long_vis =trim($_POST["long_vis"]);
        $id_sol   =trim($_POST["id_sol"]);
        $dir_vis  =trim($_POST["dir_vis"]);
        $dir_cli  =trim($_POST["dir_cli"]);
        $id_usuario = trim($_SESSION["ses_Id"]);



        $insert = mssql_query(
          "
            insert into t_log_actualizacion_coordenadas(
              LAT_CLIENTE,
              LONG_CLIENTE,
              LAT_VISITA,
              LONG_VISITA,
              DIR_VISITA,
              DIR_CLIENTE,
              ID_USUARIO,
              ID_SOL
            )VALUES(
              '$lat_cli',
              '$long_cli',
              '$lat_vis',
              '$long_vis',
              '$dir_vis',
              '$dir_cli',
               $id_usuario,
               $id_sol
            )
          "
        );

      if($insert){
        echo  json_encode(array(
          'ok'=>true,
          'message'=>'Se inserto correctamente'
        ));
      }else{
        echo  json_encode(array(
          'ok'=>false,
          'message'=>'error al insertar el registro'
        )); 
      }

    break;
    case "upload_act_coor":


        $base64Image = $_POST['screenshot'];
        
        // Extraer la parte base64 (después de "data:image/png;base64,")
        $imageData = explode(',', $base64Image)[1];
        
        // Decodificar la imagen y guardarla en un archivo
        $decodedImage = base64_decode($imageData);
        $filePath = '../resources/img_log_act_coor/screenshot.png';
        file_put_contents($filePath, $decodedImage);
        
        echo json_encode(['status' => 'success', 'path' => $filePath]);
        exit;
    

    break;
}

?>