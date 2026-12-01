<?php
session_start();
require( "funciones.php" );
require_once( '../resources/PhPMailer/Email.php' );
conectar();
switch ( $_POST[ "op" ] ) {
  //consultar datos del cliente
  case "S_CLI":
    $sql = "SELECT NIT,RAZON_COMERCIAL,NOMBRES,EMAIL FROM T_TERCEROS WHERE CODIGO_SAP='" . $_SESSION[ "ses_CodSap" ] . "'";
    $Query = GenerarArray( $sql, "" );
    echo json_encode( $Query );
    mssql_close();
    break;
  case "I":
    $Cod_sap = $_POST[ "Codigo_sap" ];
    $org = $_POST[ "org" ];
    $oficina = $_POST[ "oficina" ];
    $tipo = $_POST[ "tipo" ];
    if ( !empty( $_SESSION[ "ses_Id" ] ) ) {
      $usuario_ini = $_SESSION[ "ses_Id" ];
    } else {
      $usuario_ini = "0";
    }
    if ( !empty( $_SESSION[ "ses_Id" ] ) ) {
      $usuario_fin = $_SESSION[ "ses_Id" ];
    } else {
      $usuario_fin = "0";
    }

    $asunto = utf8_decode( $_POST[ "asunto" ] );
    $email = $_POST[ "email" ];
    $msj = utf8_decode( $_POST[ "msj" ] );
    $tel = $_POST[ "tel" ];
    $causal = $_POST[ "causal" ];
    $vendedor = $_POST[ "vendedor" ];
    $nfactura = $_POST[ "nfact" ];
    if ( !empty( $_POST[ "adjname1" ] ) ) {
      $adjunto1 = '../../AdjuntosPQRS/' . $_POST[ "adjname1" ];
    } else {
      $adjunto1 = '';
    }
    if ( !empty( $_POST[ "adjname2" ] ) ) {
      $adjunto2 = '../../AdjuntosPQRS/' . $_POST[ "adjname2" ];
    } else {
      $adjunto2 = '';
    }

    $area = $_POST[ "area" ];
    //
    $id = 0;

    $sp = mssql_init( 'P_PQRS_I' );
    mssql_bind( $sp, '@CODIGO_SAP', strtoupper( QuitarCaracter( $Cod_sap ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ORGANIZACION_VENTAS', strtoupper( QuitarCaracter( $org ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@OFICINA_VENTAS', strtoupper( QuitarCaracter( $oficina ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@TIPO_ID', $tipo, SQLINT4, false, false );
    mssql_bind( $sp, '@USUARIO_INICIO_ID', $usuario_ini, SQLINT4, false, false );
    mssql_bind( $sp, '@USUARIO_FIN_ID', $usuario_fin, SQLINT4, false, false );
    mssql_bind( $sp, '@ASUNTO', strtoupper( QuitarCaracter( $asunto ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@EMAIL', strtoupper( QuitarCaracter( $email ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@MENSAJE', strtoupper( QuitarCaracter( $msj ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@TELEFONO', strtoupper( QuitarCaracter( $tel ) ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@CAUSAL', QuitarCaracter( $causal ), SQLINT4, false, false );
    mssql_bind( $sp, '@ESTADO', QuitarCaracter( 'P' ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@RESPUESTA', QuitarCaracter( "" ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@N_FACTURA', QuitarCaracter( $nfactura ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ADJUNTO1', QuitarCaracter( $adjunto1 ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ADJUNTO2', QuitarCaracter( $adjunto2 ), SQLVARCHAR, false, false );
    mssql_bind( $sp, '@AREA', $area, SQLVARCHAR, false, false );
    mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );

    $r = mssql_execute( $sp );
    if ( $id > 0 ) {
      echo $id;
    } else {
      echo 0;
    }
    mssql_close();
    break;
  case 'Email':
    {
      //SE GENERA LA CONSULTA A PARTIR DEL ID DE LA SOLICITUD.

      $sql = "SELECT 
				  CASE P.TIPO_ID
					WHEN 1 THEN 'PETICIÓN'
					WHEN 2 THEN 'QUEJA'
					WHEN 3 THEN 'RECLAMO'
					WHEN 4 THEN 'SUGERENCIA'
					WHEN 5 THEN 'FELICITACIONES'
				  END AS DESC_TIPO,
				  CASE P.CAUSAL
					WHEN 0 THEN 'NO APLICA'
					WHEN 1 THEN 'FALTANTE'
					WHEN 2 THEN 'SOBRANTE'
					WHEN 3 THEN 'AVERÍA'
					WHEN 4 THEN 'PRODUCTO CAMBIADO'
					WHEN 5 THEN 'SERVICIO'
					WHEN 6 THEN 'FALTA DE FACTURA'
					WHEN 7 THEN 'DEMORA EN LA ENTREGA'
					WHEN 8 THEN 'PRÓXIMO A VENCER'
					WHEN 9 THEN 'NO PEDIDO'
					WHEN 10 THEN 'DIFERENCIA DE PRECIO'
					WHEN 11 THEN 'ENTREGA TROCADA'
					WHEN 12 THEN 'MAL EMPAQUE'
					WHEN 13 THEN 'ALTERACION AREA LOGISTICA'
					WHEN 14 THEN 'FILTRACION AREA LOGISTICA'
					WHEN 15 THEN 'LLEGO SIN BONIFICACION'
				  END AS DESC_CAUSAL,
				  P.ORGANIZACION_VENTAS AS ORG,
				  P.OFICINA_VENTAS AS OFICINA,
				  P.CODIGO_SAP,
				  P.TELEFONO,
				  P.EMAIL,
				  CT.EMAIL AS E_TELEVENDEDOR,
				  CV.EMAIL AS E_VENDEDOR,
				  ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) AS NOMBRES,
				  T.NIT,
				  P.MENSAJE,
				  P.ASUNTO,
				  CV.NOMBRES+' '+CV.APELLIDOS AS VENDEDOR,
				  P.RESPUESTA,
				  P.ADJUNTO1,
				  P.ADJUNTO2,
				  P.ADJUNTO3,
				  P.ADJUNTO4,
				  P.N_FACTURA,
				  D.COD,
				  D.PROCESO,
				  D.ID_RESPONSABLE,
				  R.EMAIL AS EMAIL_RESPONSABLE
				FROM T_PQRS P 
				INNER JOIN T_TERCEROS              T ON T.CODIGO_SAP = P.CODIGO_SAP
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND 
														O.ORGANIZACION_VENTAS = P.ORGANIZACION_VENTAS  AND
														O.CANAL_DISTRIBUCION = 10
				LEFT  JOIN T_USUARIOS             CT ON O.CODIGO_TELEVENDEDOR = CT.CODIGO_SAP
				LEFT  JOIN T_USUARIOS             CV ON O.CODIGO_VENDEDOR     = CV.CODIGO_SAP
				LEFT  JOIN T_PQRS_DEPARTAMENTOS    D ON D.COD = P.AREA AND D.OFICINA = P.OFICINA_VENTAS
				LEFT  JOIN T_USUARIOS              R ON R.ID = D.ID_RESPONSABLE
				WHERE 
				P.ID = '" . $_POST[ 'id' ] . "'";
      $query = GenerarArray( $sql, "" );
      $slogan = '';
      $asunto = '';
      if ( count( $query ) > 0 ) {
        foreach ( $query as $t ) {
          $drogueria = utf8_decode( $t[ "NOMBRES" ] );
          $nit = $t[ "NIT" ];
          $e_tel = $t[ "E_TELEVENDEDOR" ];
          $e_ven = $t[ "E_VENDEDOR" ];
          $Cod_sap = $t[ 'CODIGO_SAP' ];
          $tel = $t[ 'TELEFONO' ];
          $email = $t[ 'EMAIL' ];
          $vendedor = $t[ 'VENDEDOR' ];
          $msj = utf8_decode( $t[ 'MENSAJE' ] );
          $msj_asunto = utf8_decode( $t[ 'ASUNTO' ] );
          $oficina = $t[ 'OFICINA' ];
          $org = $t[ 'ORG' ];
          $titulo = utf8_decode( "PQRS:" . utf8_decode( strtoupper( $t[ 'DESC_TIPO' ] ) ) );
          $asunto = utf8_decode( "PQRS:" . utf8_decode( strtoupper( $t[ 'DESC_TIPO' ] ) ) );
          $des_tipo = utf8_decode( $t[ 'DESC_TIPO' ] );
          $des_causal = utf8_decode( $t[ 'DESC_CAUSAL' ] );
          $respuesta = $t[ 'RESPUESTA' ];
          $adj1 = $t[ 'ADJUNTO1' ];
          $adj2 = $t[ 'ADJUNTO2' ];

          $adj3 = $t[ 'ADJUNTO3' ];
          $adj4 = $t[ 'ADJUNTO4' ];
          $nfact = $t[ 'N_FACTURA' ];
          //-------------------------------
          $proceso = $t[ 'PROCESO' ];
          $mail_r = $t[ 'EMAIL_RESPONSABLE' ];

        }
      }

      if ( $org == '1000' ) {
        $url = 'www.multidrogas.com';
        $slogan = utf8_decode( 'CM de Colombia S.A.S el socio leal y estratégico del droguista colombiano' );
        if ( $oficina == 1100 ) {
          $para = "comunicaciones@multidrogas.com;" . $email . ";" . $e_tel . ";" . $e_ven . ";" . $mail_r;
        } else { //1200
          $para = "comunicaciones@multidrogas.com;" . $email . ";" . $e_tel . ";" . $e_ven . ";" . $mail_r;
        }
      } else { // si es 2000
        $url = 'www.dfroma.com';
        $slogan = 'Distribuidora farmaceutica ROMA S.A';
        if ( $oficina == 2100 ) {
          $para = "logistica.medellin@dfroma.com;" . $email . ";" . $e_tel . ";" . $e_ven . ";" . $mail_r;
        } else { //2200
          $para = "logistica.bogota@dfroma.com;" . $email . ";" . $e_tel . ";" . $e_ven . ";" . $mail_r;
        }
      }
      //$para = 'sistemas@multidrogas.com';

      if ( $_POST[ 'clase' ] == 'P' ) { //Envio de solicitud   

        $msj = '<!doctype html>
									<html>
									<head>
									<meta charset="utf-8">
									<title>PQRS</title>
									
									<style>
									  .contenedor{
									 width:90%;
										border-color: #D1D1D1;
										-webkit-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
										-moz-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
										box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
										border-top:5px #2594D1 solid;	
										padding:10px;
										margin:0 auto;
									}
									@font-face {
									font-family:"FontADG";
									src:url("https://www.pwmultiroma.com/adg/resources/fonts/Audiowide-Regular.ttf") 
									format("truetype"),url("Audiowide-Regular.svg#AndrogyneMedium") 
									format("svg");
									font-weight:normal;
									font-style:normal;
									font-size:50px;
									}
									h4{
									font-family:\'FontADG\';font-size:36px;	
									text-align:center;
									color:#2C4193;
									}
									p{
									 text-align:center;
									 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
									 color:#3689D5;
									 font-weight:700;
									 font-size:18px;
									}
									span{
									 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
									 font-weight:500;
									 padding-left:5px;	
									}
									table thead th{
									 text-align:left;
									 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
									 font-weight:700;
									 font-size:16px;	
									}
									.alerta_msj{
										background: #F16B6D ;
										background-position: 15px 50%; 
										text-align: center;
										padding: 10px 25px 10px 50px;
										border-top: 1px solid #FBAB95;
										border-bottom: 2px solid #FBAB95;
										color:#FFFFFF;
										width:100%;
									}
									</style>
									</head>
									
									<body>
									<div class="contenedor">
									
									<center><img src="https://www.pwmultiroma.com/adg/resources/icons/adg_logo.PNG"  ></center>
									<p>SOLICITUD DE ' . utf8_decode( strtoupper( $des_tipo ) ) . ' </p>
									
									<br>
									<hr>
									<table width="100%" cellpadding="10" class="form"  cellspacing="1" border="0">
									  <thead>
									   <tr>
										  <tH width="30%">Area de Solicitud</tH>
										  <td width="70%"><span>' . date( "d/m/Y" ) . ' ' . date( "h:i:sa" ) . '</span></td>
									   </tr>
									   <tr>
										  <tH width="30%">Fecha de Solicitud</tH>
										  <td width="70%"><span>' . date( "d/m/Y" ) . ' ' . date( "h:i:sa" ) . '</span></td>
									   </tr>
										<tr>
										  <th width="30%">Nit</th>
										  <td width="70%"><span>' . $nit . '</span></td>
									   </tr>
									   
										<tr>
										  <th width="30%">' . utf8_decode( 'Droguería' ) . '</th>
										  <td width="70%"><span><b>' . $drogueria . '</b></span></td>
									   </tr>
									   
									   <tr>
										  <th width="30%">Codigo sap</th>
										  <td width="70%"><span>' . $Cod_sap . '</span></td>
									   </tr>
										<tr>
										  <th width="30%">Telefono</th>
										  <td width="70%"><span>' . utf8_decode( $tel ) . '</span></td>
									   </tr>
										  
										<tr>
										  <th width="30%">Email</th>
										  <td width="70%"><span>' . utf8_decode( $email ) . '</span></td>
									   </tr>
										   <tr>
										  <th width="30%">Vendedor</th>
										  <td width="70%"><span>' . utf8_decode( $vendedor ) . '</span></td>
									   </tr>
									   <tr>
										<th width="30%">Causal</th>
										  <td width="70%"><span>' . utf8_decode( strtoupper( $des_causal ) ) . '</span></td>
									   </tr>
									   <tr>
										  <th width="30%">Mensaje</th>
										  <td width="70%"><span>' . utf8_decode( $msj ) . '</span></td>
									   </tr>
									   <tr>
										  <th width="30%">Tipo</th>
										  <td width="70%"><span>' . utf8_decode( strtoupper( $des_tipo ) ) . '</span></td>
									   </tr>';
        if ( $nfact != '' ) {
          $msj .= '<tr>
											  <th width="30%"># Factura</th>
											  <td width="70%"><span>' . utf8_decode( $nfact ) . '</span></td>
										   </tr>';
        }
        $msj .= '  </thead>
									</table>
									<hr>
									<center><p>' . $slogan . '</p></center>
									</div> 
									</body>
									</html>';
        if ( !empty( $adj1 ) ) {
          $adj1 = '/var/www/' . substr( $adj1, 6 );
        } else {
          $adj1 = '';
        }
        if ( !empty( $adj1 ) ) {
          $adj2 = '/var/www/' . substr( $adj2, 6 );
        } else {
          $adj2 = '';
        }
        EnviarMailPQRS( $titulo, $msj, $asunto, $para, $adj1, $adj2, 1 );

      } else if ( $_POST[ 'clase' ] == 'S' ) { //respuesta de solicutd	   

        $msj = '<!doctype html>
					<html>
					<head>
					<meta charset="utf-8">
					<title>PQRS</title>					
					<style>
					  .contenedor{
					 width:90%;
						border-color: #D1D1D1;
						-webkit-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
						-moz-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
						box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
						border-top:5px #2594D1 solid;	
						padding:10px;
						margin:0 auto;
					}
					@font-face {
					font-family:"FontADG";
					src:url("https://www.pwmultiroma.com/adg/resources/fonts/Audiowide-Regular.ttf") 
					format("truetype"),url("Audiowide-Regular.svg#AndrogyneMedium") 
					format("svg");
					font-weight:normal;
					font-style:normal;
					font-size:50px;
					}
					h4{
					font-family:\'FontADG\';font-size:36px;	
					text-align:center;
					color:#2C4193;
					}
					p{
					 text-align:center;
					 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
					 color:#3689D5;
					 font-weight:700;
					 font-size:18px;
					}
					span{
					 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
					 font-weight:500;
					 padding-left:5px;	
					}
					table thead th{
					 text-align:left;
					 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
					 font-weight:700;
					 font-size:16px;	
					}
					.alerta_msj{
						background: #F16B6D ;
						background-position: 15px 50%; 
						text-align: center;
						padding: 10px 25px 10px 50px;
						border-top: 1px solid #FBAB95;
						border-bottom: 2px solid #FBAB95;
						color:#FFFFFF;
						width:100%;
					}
					</style>
					</head>
					<body>
					<div class="contenedor">
					<center><img src="https://www.pwmultiroma.com/adg/resources/icons/adg_logo.PNG"  ></center>
					<p>RESPUESTA A SU PQRS #' . $_POST[ "id" ] . '</p>
					<br>
					<hr>
					<table width="100%" cellpadding="10" class="form"  cellspacing="1" border="0">
					  <thead>
					   
					   <tr>
						<th width="30%">Causal</th>
						  <td width="70%"><span>' . utf8_decode( strtoupper( $des_causal ) ) . '</span></td>
					   </tr>
					   <tr>
						  <th width="30%">Respuesta</th>
						  <td width="70%"><span>' . utf8_decode( $respuesta ) . '</span></td>
					   </tr>
					</thead>
					</table>
					<hr>
					<center><p>' . $slogan . '</p></center>
					</div> 
					</body>
					</html>';
        if ( !empty( $adj3 ) ) {
          $adj3 = '/var/www/' . substr( $adj3, 6 );
        } else {
          $adj3 = '';
        }
        if ( !empty( $adj4 ) ) {
          $adj4 = '/var/www/' . substr( $adj4, 6 );
        } else {
          $adj4 = '';
        }
        EnviarMailPQRS( $titulo, $msj, $asunto, $para, $adj3, $adj4, 1 );

      } else if ( $_POST[ 'clase' ] == 'T' ) { //Solicitud transferida

        $msj = '<!doctype html>
					<html>
					<head>
					<meta charset="utf-8">
					<title>PQRS</title>					
					<style>
					  .contenedor{
					 width:90%;
						border-color: #D1D1D1;
						-webkit-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
						-moz-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
						box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
						border-top:5px #2594D1 solid;	
						padding:10px;
						margin:0 auto;
					}
					@font-face {
					font-family:"FontADG";
					src:url("https://www.pwmultiroma.com/adg/resources/fonts/Audiowide-Regular.ttf") 
					format("truetype"),url("Audiowide-Regular.svg#AndrogyneMedium") 
					format("svg");
					font-weight:normal;
					font-style:normal;
					font-size:50px;
					}
					h4{
					font-family:\'FontADG\';font-size:36px;	
					text-align:center;
					color:#2C4193;
					}
					p{
					 text-align:center;
					 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
					 color:#3689D5;
					 font-weight:700;
					 font-size:18px;
					}
					span{
					 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
					 font-weight:500;
					 padding-left:5px;	
					}
					table thead th{
					 text-align:left;
					 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
					 font-weight:700;
					 font-size:16px;	
					}
					.alerta_msj{
						background: #F16B6D ;
						background-position: 15px 50%; 
						text-align: center;
						padding: 10px 25px 10px 50px;
						border-top: 1px solid #FBAB95;
						border-bottom: 2px solid #FBAB95;
						color:#FFFFFF;
						width:100%;
					}
					</style>
					</head>
					<body>
					<div class="contenedor">
					<center><img src="https://www.pwmultiroma.com/adg/resources/icons/adg_logo.PNG"  ></center>
					<p>SU PQRS #' . $_POST[ "id" ] . ' HA SIDO TRANSFERIDA A ' . utf8_decode( strtoupper( $proceso ) ) . '</p>
					<br>
					<hr>
					<table width="100%" cellpadding="10" class="form"  cellspacing="1" border="0">
					  <thead>
					   <tr>
						<th width="30%">Tipo</th>
						  <td width="70%"><span>' . utf8_decode( strtoupper( $des_tipo ) ) . '</span></td>
					   </tr>
					   <tr>
						<th width="30%">Causal</th>
						  <td width="70%"><span>' . utf8_decode( strtoupper( $des_causal ) ) . '</span></td>
					   </tr>
					  <tr>
						<th width="30%">Mensaje</th>
						  <td width="70%"><span>' . utf8_decode( strtoupper( $msj ) ) . '</span></td>
					   </tr>
					   <tr>
						<th width="30%">Asunto</th>
						  <td width="70%"><span>' . utf8_decode( strtoupper( $msj_asunto ) ) . '</span></td>
					   </tr>
					</thead>
					</table>
					<hr>
					<center><p>' . $slogan . '</p></center>
					</div> 
					</body>
					</html>';
        EnviarMailPQRS( $titulo, $msj, $asunto, $para, "", "", 1 );
      }


    }
    break;
  case "c_tipos":
    //este caso carga los tipos de pqrs que vienen de la tabla t_tipos_pqrs 

    break;
  case "c_oficinas":
    $org = $_POST[ "org" ]; //organizacion
    $cod_sap = $_POST[ "cod_sap" ];
    $ter_org = "SELECT oficina_ventas FROM T_TERCEROS_ORGANIZACION WHERE CODIGO_SAP='" . $cod_sap . "' AND ORGANIZACION_VENTAS='" . $org . "' ";
    //
    $Query = GenerarArray( $ter_org, "" );
    echo json_encode( $Query );
    mssql_close();
    break;
  case "CV": // CARGA EL VENDEDOR DEL CLIENTE
    // cargar vemdedor asociado
    $sql = "SELECT
					CASE WHEN 
							 T3.CODIGO_SAP IS NULL THEN 'SIN ASIGNAR' 
					ELSE
						   T3.NOMBRES
						   END AS VENDEDOR
					FROM T_TERCEROS T
					INNER JOIN T_TERCEROS_ORGANIZACION T2 ON T.CODIGO_SAP=T2.CODIGO_SAP
					LEFT JOIN T_TERCEROS              T3 ON T3.CODIGO_SAP=T2.CODIGO_VENDEDOR
					WHERE T.CODIGO_SAP='" . $_POST[ "cod_sap" ] . "'  AND T2.OFICINA_VENTAS='" . $_POST[ "oficina" ] . "'";
    $Query = GenerarArray( $sql, "" );
    echo json_encode( $Query );
    mssql_close();
    break;
  case "C_PQRS_RESUMEN":
    $sql = "SELECT
				P.CODIGO_SAP,
				T.RAZON_COMERCIAL,
				P.OFICINA_VENTAS,
				P.CAUSAL,
				C.CAUSAL AS DESCRIPCION_CAUSAL,
				COUNT(*) AS CANTIDAD
			  FROM T_PQRS P
			  INNER JOIN T_TERCEROS              T ON T.CODIGO_SAP = P.CODIGO_SAP
			  INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND O.ORGANIZACION_VENTAS = P.ORGANIZACION_VENTAS AND O.CANAL_DISTRIBUCION = '10'
			  LEFT JOIN T_ZONAS_VENTAS           Z ON Z.ZONA_VENTAS = O.ZONA_VENTAS
			  LEFT JOIN T_USUARIOS               U ON U.ID = P.USUARIO_FIN_ID
			  LEFT JOIN T_PQRS_DEPARTAMENTOS 	 D ON D.COD = P.AREA AND D.OFICINA = P.OFICINA_VENTAS
			  LEFT JOIN T_CAUSALES_PQRS          C ON C.ID = P.CAUSAL
			  WHERE 
				CAST(P.FECHA_SOLICITUD AS DATE) BETWEEN CAST('" . Formato_Fecha_M_D_A( $_POST[ "fhIni" ] ) . "' AS DATE) AND  CAST('" . Formato_Fecha_M_D_A( $_POST[ "fhFin" ] ) . "' AS DATE) AND 
				P.OFICINA_VENTAS = '" . $_POST[ "oficina" ] . "'
			  GROUP BY
				P.CODIGO_SAP,
				T.RAZON_COMERCIAL,
				P.OFICINA_VENTAS,
				P.CAUSAL,
				C.CAUSAL ";
    $Query = GenerarArray( $sql, "" );
    echo json_encode( $Query );
    mssql_close();
    break;
  case "C_PQRS":
    $sql = "SELECT
				            P.CODIGO_SAP,
							P.ID,
							CAST(P.FECHA_SOLICITUD AS VARCHAR) AS FECHA_SOLICITUD,
							P.FECHA_FIN,
							CASE WHEN  P.TIPO_ID=1  THEN 'PETICION' 
								 WHEN  P.TIPO_ID=2  THEN 'QUEJA'
								 WHEN  P.TIPO_ID=3  THEN 'RECLAMO'
								 WHEN  P.TIPO_ID=4  THEN 'SUGERENCIA'
							END  as TIPO,
							P.ASUNTO,
							P.EMAIL,
							P.TELEFONO,
							P.ESTADO,
							P.MENSAJE,
							T.NOMBRES,
							T.RAZON_COMERCIAL,
							CAST(P.FECHA_FIN AS VARCHAR) AS FECHA_FIN,
							U.NOMBRES+' '+U.APELLIDOS AS USUARIO_FIN,
							P.RESPUESTA,
							dbo.RemoveChars(P.N_FACTURA) AS N_FACTURA,
							DATEDIFF(minute,P.FECHA_INICIO,GETDATE()) AS HORAS,
 							P.OFICINA_VENTAS,
							P.CAUSAL,
							C.CAUSAL AS DESCRIPCION_CAUSAL,
							P.ADJUNTO1,
							P.ADJUNTO2,
							P.ADJUNTO3,
							P.ADJUNTO4,
							ISNULL(P.AREA,'') AS AREA,
                            O.ZONA_VENTAS,
                            Z.ZONA_DESCRIPCION,
							D.PROCESO 
						  FROM T_PQRS P
						  INNER JOIN T_TERCEROS              T ON T.CODIGO_SAP = P.CODIGO_SAP
                          INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND 
                                                                  O.ORGANIZACION_VENTAS = P.ORGANIZACION_VENTAS AND
                                                                  O.CANAL_DISTRIBUCION = '10'
                          LEFT JOIN T_ZONAS_VENTAS           Z ON Z.ZONA_VENTAS = O.ZONA_VENTAS
						  LEFT JOIN T_USUARIOS               U ON U.ID = P.USUARIO_FIN_ID
						  LEFT JOIN T_PQRS_DEPARTAMENTOS 	 D ON D.COD = P.AREA AND D.OFICINA = P.OFICINA_VENTAS
						  LEFT JOIN T_CAUSALES_PQRS          C ON C.ID = P.CAUSAL
						  WHERE 
						    CAST(P.FECHA_SOLICITUD AS DATE)  BETWEEN 
							CAST('" . Formato_Fecha_M_D_A( $_POST[ "fhIni" ] ) . "' AS DATE) AND 
							CAST('" . Formato_Fecha_M_D_A( $_POST[ "fhFin" ] ) . "' AS DATE) AND 
							P.OFICINA_VENTAS = '" . $_POST[ "oficina" ] . "'";
    if ( $_POST[ 'tipo' ] != 0 ) {
      $sql .= " AND P.TIPO_ID = '" . $_POST[ 'tipo' ] . "'";
    }
    if ( $_POST[ 'dpto' ] == 10 ) {
      $sql .= " AND P.CODIGO_SAP = '" . $_POST[ "cod_sap" ] . "'";
    }
    if ( $_POST[ 'area' ] != 'A' ) {
      $sql .= " AND ISNULL(P.AREA,'') = '" . $_POST[ "area" ] . "'";
    }
    $Query = GenerarArray( $sql, "" );
    echo json_encode( $Query );
    mssql_close();
    break;
  case "U_PQRS":
    if ( !empty( $_POST[ "adjname1" ] ) ) {
      $adjunto1 = '../../AdjuntosPQRS/' . $_POST[ "adjname1" ];
    } else {
      $adjunto1 = '';
    }
    if ( !empty( $_POST[ "adjname2" ] ) ) {
      $adjunto2 = '../../AdjuntosPQRS/' . $_POST[ "adjname2" ];
    } else {
      $adjunto2 = '';
    }
    $sql = "UPDATE T_PQRS SET 
	             FECHA_FIN      = GETDATE(),
				 USUARIO_FIN_ID = '" . $_SESSION[ "ses_Id" ] . "',
				 ESTADO         = 'S',
				 RESPUESTA      = '" . utf8_decode( strtoupper( $_POST[ 'rpt' ] ) ) . "',
				 ADJUNTO3       = '" . $adjunto1 . "',
				 ADJUNTO4       = '" . $adjunto2 . "'
			   WHERE 
			    ID='" . $_POST[ 'id' ] . "'";
    if ( mssql_query( $sql ) ) {
      echo 1;
    } else {
      echo 0;
    }
    mssql_close();
    break;
  case "SUBIR":
    $nombre_archivo = $_FILES[ 'archivo' ][ 'name' ];
    $tipo_archivo = $_FILES[ 'archivo' ][ 'type' ];
    $tamano_archivo = $_FILES[ 'archivo' ][ 'size' ];
    $tmp_archivo = $_FILES[ 'archivo' ][ 'tmp_name' ];
    /*	$tipo_archivo   = $_FILES['archivo']['type'];
    	$tipo_archivo   = explode("/",$tipo_archivo);*/
    $ext = pathinfo( $nombre_archivo, PATHINFO_EXTENSION );
    $nombre = $_POST[ 'nombre' ] . '.' . $ext;
    $archivador = '../../AdjuntosPQRS/' . $nombre;
    if ( !move_uploaded_file( $tmp_archivo, $archivador ) ) {
      echo array(
        'status' => FALSE,
        'nombre' => ''
      );
    } else {
      echo json_encode( array( 'status' => TRUE, 'nombre' => $nombre ) );
    }

    break;
  case "C_PROCESOS":
    {
      $sql = "select 
				  p.id,
				  p.proceso,
				  p.cod,
				  isnull(u.id,0) as id_usuario,
				  isnull(u.[login],'') as login,
				  isnull(u.nombres,'')+' '+isnull(u.apellidos,'') as nombres,
				  lower(isnull(u.email,'')) as email
				from t_pqrs_departamentos p
				inner join t_usuarios u on u.id = p.id_responsable
				where 
				  p.oficina ='" . $_POST[ 'oficina' ] . "'";
      $Query = GenerarArray( $sql, "" );
      echo json_encode( $Query );
      mssql_close();
    }
    break;
  case 'TRANSFERIR':
    {
      $sql = "UPDATE T_PQRS SET AREA = '" . $_POST[ 'area' ] . "', ESTADO = 'T' WHERE ID = '" . $_POST[ 'id' ] . "'";
      if ( mssql_query( $sql ) ) {
        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'TRANSFERIR_OFC':
    {
      $sql = "UPDATE T_PQRS SET OFICINA_VENTAS = '" . $_POST[ 'ofc' ] . "', ESTADO = 'T' WHERE ID = '" . $_POST[ 'id' ] . "'";
      if ( mssql_query( $sql ) ) {
        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case "_ININICAR_PQRS":

    $id = $_POST[ "id" ];

    $sql = " UPDATE T_PQRS SET FECHA_INICIO =GETDATE(),ESTADO='I' WHERE ID =" . $id;

    $exe = mssql_query( $sql );

    if ( $exe ) {

      echo 1;
    } else {
      echo 0;
    }

    break;
  case "S_PROCESOS_X_CAUSAL":

    $id = $_POST[ "causal_id" ];

    $sql = mssql_query( "SELECT TOP 1  PROCESO FROM  T_CAUSALES_PQRS_REAL WHERE ID=" . $id );

    while ( $r = mssql_fetch_array( $sql ) ) {
      echo json_encode( array( 'proceso' => $r[ "PROCESO" ] ) );
    } //

    break;
}
?>