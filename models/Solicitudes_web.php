<?php
session_start();
require_once('funciones.php');
require_once('../resources/PhPMailer/Email.php');
conectar();
switch($_POST["op"]){
	
	case "INSERTAR":
	              //INSERTA LA SOLICITUD
		   $id             = 0;
		   $nit            = $_POST["nit"];
		   $cod_sap        = $_POST["codigo_sap"];
		   $cedula         = $_POST["cedula"];
		   $drogueria      = $_POST["drogueria"];
		   $nombres        = $_POST["nombres"];
		   $apellidos      = $_POST["apellidos"];
		   $correo         = $_POST["correo"];
		   $correo2        = $_POST["correo2"];
		   $telefono       = $_POST["telefono"];
		   $contacto       = $_POST["contacto"];
		   $usurio_enviado = "0";
		   $clave_enviada  = "0";
		   $estado         = "P";
		   //$oficina        = $_POST["oficina"];
				 
		   $sp  = mssql_init('P_SOLICITUDES_USUARIOS_I');
				  mssql_bind($sp, '@CODIGO_SAP_CLI', QuitarCaracter($cod_sap) ,   SQLVARCHAR, false, false);
				  mssql_bind($sp, '@CEDULA',         QuitarCaracter($cedula) ,    SQLVARCHAR, false, false);
				  mssql_bind($sp, '@NOMBRES',        QuitarCaracter($nombres) ,   SQLVARCHAR, false, false);
				  mssql_bind($sp, '@APELLIDOS',      QuitarCaracter($apellidos) , SQLVARCHAR, false, false);
				  mssql_bind($sp, '@CORREO',         QuitarCaracter($correo) ,    SQLVARCHAR, false, false);
				  mssql_bind($sp, '@TELEFONO',       QuitarCaracter($telefono) ,  SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@USUARIO_ENVIADO',$usurio_enviado ,            SQLVARCHAR, false, false);
				  mssql_bind($sp, '@CLAVE_ENVIADA', $clave_enviada ,              SQLVARCHAR, false, false);   
				  mssql_bind($sp, '@ESTADO',        $estado,                      SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@ORGANIZACION',  $_POST['org'],                SQLVARCHAR, false, false);
				  mssql_bind($sp, '@DROGUERIA',     $drogueria,                   SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@CORREO_VEN',    $correo2,                     SQLVARCHAR, false, false);
				  mssql_bind($sp, '@CONTACTO',    	$contacto,                    SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
		   $r   = mssql_execute($sp);
		   if($id>0){
			   echo $id; 
		   }else{
			   echo 0;
		   }
    mssql_close();
	break;
	case "EMAIL":
	              $nit  =$_POST["nit"];
				  $cod_sap  =$_POST["codigo_sap"];
				  $cedula   =$_POST["cedula"];
				  $drogueria=$_POST["drogueria"];
				  $nombres  =$_POST["nombres"];
				  $apellidos=$_POST["apellidos"];
				  $correo   =$_POST["correo"];
				  $correo2  =$_POST["correo2"];
				  $telefono =$_POST["telefono"];
				  $contacto =$_POST["contacto"];
				  $usurio_enviado="0";
				  $clave_enviada="0";
				  $estado="P";
                 // $oficina=$_POST["oficina"];
				  $org=$_POST['org'];
	
	               //envio el correo
					   $org    = '';
						 $slogan = '';
						 $asunto = '';
						 if($_POST['org'] == '1000'){
						   $url    = 'www.multidrogas.com';
						   $slogan = utf8_decode('CM de Colombia S.A.S el socio leal y estratégico del droguista colombiano');				                           $para   = 'coordinadorpw@multidrogas.com'; 
						
						   if($correo!=''){
						     $para.= ";".$correo;
						   }
						   if($correo2!=''){
						     $para.= ";".$correo2;
						   }
						   
						 }else{
						   $url    = 'www.dfroma.com';
						   $slogan = 'Distribuidora farmaceutica ROMA S.A';						 
						   $para   = 'coordinadorcanaldigital@dfroma.com';
						   if($correo!=''){
						     $para.= ";".$correo;
						   }
						   if($correo2!=''){
						     $para.= ";".$correo2;
						   }
						
						 }
						 $titulo = utf8_decode("Solicitud de creación de usuarios web");
						 
						 $asunto = utf8_decode('Creación de usuarios');
						 
						 //consulto los datos del cliente
						  $sql="SELECT 
									 NOMBRES=ISNULL(T.RAZON_COMERCIAL,T.NOMBRES) ,
									 T.CODIGO_SAP,
									 T2.ORGANIZACION_VENTAS,
									 N_ORG=(SELECT COUNT(ORGANIZACION_VENTAS) FROM T_TERCEROS_ORGANIZACION WHERE CODIGO_SAP=T.CODIGO_SAP)
								 FROM T_TERCEROS T 
								 INNER JOIN T_TERCEROS_ORGANIZACION T2 ON(T.CODIGO_SAP=T2.CODIGO_SAP)
									  WHERE T.NIT='".$nit."'";
						   $query=GenerarArray($sql,"");
						   $reg=1;
						   $drogueria="";
						   if(count($query)>0){
							   foreach($query as $t){
								   $drogueria=$t["NOMBRES"];
							   }
						   }
						 
						 $msj='<!doctype html>
									<html>
									<head>
									<meta charset="utf-8">
									<title>Solicitud de creción de usuarios WEB</title>
									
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
									src:url("http://190.24.10.76/adg/resources/fonts/Audiowide-Regular.ttf") 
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
										background-position: 15px 50%; /* x-pos y-pos */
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
									<p>SOLICITUD DE '.utf8_encode('CREACIÓN').' DE USUARIOS</p>
									
									<br>
									<hr>
									<table width="100%" cellpadding="10" class="form"  cellspacing="1" border="0">
									  <thead>
									   <tr>
										  <tH width="30%">Fecha de Solicitud</tH>
										  <td width="70%"><span>'.date("d/m/Y").' '.date("h:i:sa").'</span></td>
									   </tr>
										<tr>
										  <th width="30%">Nit</th>
										  <td width="70%"><span>'.$nit.'</span></td>
									   </tr>
									   
										<tr>
										  <th width="30%">'.utf8_encode('Droguería').'</th>
										  <td width="70%"><span><b>'.$drogueria.'</b></span></td>
									   </tr>
									   
									   <tr>
										  <th width="30%">'.utf8_encode('Cédula').'</th>
										  <td width="70%"><span>'.$cedula.'</span></td>
									   </tr>
										<tr>
										  <th width="30%">Nombre</th>
										  <td width="70%"><span>'.utf8_encode($nombres).'</span></td>
									   </tr>
										 <tr>
										  <th width="30%">Apellidos</th>
										  <td width="70%"><span>'.utf8_encode($apellidos).'</span></td>
									   </tr>
										<tr>
										  <th width="30%">Contacto</th>
										  <td width="70%"><span>'.utf8_encode($contacto).'</span></td>
									   </tr>
										   <tr>
										  <th width="30%">Correo</th>
										  <td width="70%"><span>'.utf8_decode($correo).'</span></td>
									   </tr>
										   <tr>
										  <th width="30%">'.utf8_decode('Teléfono').'</th>
										  <td width="70%"><span>'.$telefono.'</span></td>
									   </tr>';
									  if($reg>1){
										  $msj.='<tr>
										             <td colspan="2"><p class="alerta_msj">*Crear usuarios para las organizaciones ROMA Y CMC*</p></td>
										         </tr> ';
									  }
									   
									$msj.='  </thead>
									</table>
									<hr>
									<center><p>'.$slogan.'</p></center>
									</div> 
									</body>
									</html>';
						 
						 EnviarMail($titulo,$msj,$asunto,$para,"",1);
	break;
	case "BUSCAR":
	   $nit=$_POST["nit"];
	   $sql="SELECT 
				  T.CODIGO_SAP,
				  O.ORGANIZACION_VENTAS,
				  O.OFICINA_VENTAS,
				  T.RAZON_COMERCIAL,
				  T.NOMBRES,
				  T.EMAIL,
				  T.TELEFONO1
				FROM T_TERCEROS T
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND O.CANAL_DISTRIBUCION = '10'
				WHERE 
				T.NIT = '".trim($nit)."' AND
				T.TIPO_TERCERO <> 'Z006'";
	  $query=GenerarArray($sql,"");
	  echo json_encode($query);
	mssql_close();
	break;
	case "LISTAR":
	              //********************************************
				  $org      =$_POST["org"];
				  $fecha_ini=explode("-",$_POST["fecha_ini"]);
				  $fecha_ini=$fecha_ini[1]."-".$fecha_ini[0]."-".$fecha_ini[2];
				  $fecha_fin=explode("-",$_POST["fecha_fin"]);
				  $fecha_fin=$fecha_fin[1]."-".$fecha_fin[0]."-".$fecha_fin[2];
				  $estado   =trim($_POST["estado"]);
				  if($estado=='T'){
					  $estado="C,E,P";
				  }else{
					  $estado=$estado;  
				  }
				  //*******************************************
				  // print_r($_POST);
				  $pag      =$_POST["pag"];
		          $SizePge  =30;
				  $id=0;
				  //VERIFICO LAS ORG QUE SE DESEAN CONSULTAR
				  if($_POST["org"]=='0'){
					  $org_ventas="1000,2000";
				  }else{
					  $org_ventas=$_POST["org"];  
				  }
				
				 // echo $org_ventas;
				$sp = mssql_init('P_SOLICITUDES_WEB');
					  mssql_bind($sp, '@PageSize'   ,$SizePge,  SQLINT4,   false, false);
					  mssql_bind($sp, '@PageNumber' ,$pag,      SQLINT4,   false, false);
					  mssql_bind($sp, '@org'        ,$org_ventas,      SQLVARCHAR,false, false);
					  mssql_bind($sp, '@fecha_ini'  ,$fecha_ini,SQLVARCHAR,false, false);
					  mssql_bind($sp, '@fecha_fin'  ,$fecha_fin,SQLVARCHAR,false, false);
					  mssql_bind($sp, '@estado'     ,$estado   ,SQLVARCHAR,false, false);
		
		
				$res_sp=mssql_execute($sp);
				$datos=array();
				while($row = mssql_fetch_array($res_sp)){
				$datos[] = array(   'n_filas'      => $row['N_FILAS'],
									'id'           => trim($row['ID']), 
									'fecha'        => utf8_encode($row['FECHA']),
									'fecha_envio'  => $row['FECHA_ENVIO'],
									'nit'          => utf8_encode($row['NIT']),
									'drogueria'    => strtoupper(utf8_encode($row['DROGUERIA'])),
								 	'nombres_cliente'   => strtoupper(utf8_encode($row['NOMBRES_CLIENTE'])),
									'cedula'       => utf8_encode($row['CEDULA']),
									'solicitante'  => strtoupper(utf8_encode($row['SOLICITANTE'])),
								 	'contacto'     => strtoupper(utf8_encode($row['CONTACTO'])),
									'nombres'      => strtoupper(utf8_encode($row['NOMBRES'])),
									'apellidos'    => strtoupper(utf8_encode($row['APELLIDOS'])),
									'telefono'     => utf8_encode($row['TELEFONO']),
									'estado'       => utf8_encode($row['ESTADO']),
									'email'        => strtoupper(utf8_encode($row['CORREO'])),
									'cod_sap'      => ($row['CODIGO_SAP']),
									'organizacion' => ($row['ORGANIZACION']),
									'oficina'      => ($row['OFICINA']),
								 	'oficina_desc' => ($row['OFICINA_DESC']),
									'n_reg'		   => $row["RecordCnt"],
									'negocio'      => strtoupper(utf8_encode($row['NOMBRE_NEGOCIO'])),
									'email_ven'    => strtoupper(utf8_encode($row['CORREO_VEN'])),
								 	'grupo'        => $row['GRUPO1']
								 );
					
				}
			echo json_encode($datos);
		   mssql_close();
				  
				  
	break;
	case "VERIFICAR_USUARIO":
	     $usuario=$_POST["usuario"];
		 $sql=GenerarArray("SELECT ID,LOGIN FROM T_USUARIOS WHERE LOGIN='".strtoupper(trim($usuario))."'","");
		 echo json_encode($sql);
	break;
	case "ENVIAR_EMAIL":
	      $usuario    =trim($_POST["usuario"]);
		  $clave      =trim($_POST["clave"]);
		  $solicitante=$_POST["solicitante"];
		  $cedula     =$_POST["cedula"];
		  $titulo     =utf8_decode("Usuario y contraseña de pedidos web");
		  $asunto     ="Usuario web(ADG)";
		  
		  $cop_sap    =trim($_POST["cop_sap"]);
		  $nit        =$_POST["nit"];
		  $drogueria  =$_POST["drogueria"];
		 // print_r($_POST);
		  //
		  if($_SESSION["ses_NumOrg"]==1000){
			 $logo         = "logo_cm.jpg";
			 $border_color = "#DBA621";
			 $para         = trim($_POST["email"].";coordinadorcanalweb@multidrogas.com;".$_POST['email_ven']);
		  }else{			
			 $logo         = "logo_roma.jpg";
			 $border_color = "#2594D1";
			 $para         = trim($_POST["email"].";coordinadorcanalweb@dfroma.com;".$_POST['email_ven']);
		  }
		  //
		  $sql_org = "SELECT ORGANIZACION_VENTAS FROM T_TERCEROS_ORGANIZACION WHERE CODIGO_SAP='".$cop_sap."'";
		  $n_org_q = GenerarArray($sql_org,"");
		  $n_org   = count($n_org_q);
		  //echo $n_org;
		  if($n_org>1){
			  $org         =' Comercializadora Multidrogas de Colombia S.A.S. y Distribuidora farmacéutica Roma S.A.';
			  $border_color="#3E9DD1";
		  }else{
			    foreach($n_org_q as $reg){
					 if($reg["ORGANIZACION_VENTAS"]==1000){
						 $org='Comercializadora Multidrogas de Colombia S.A.S.';
					 }else{
						 $org='Distribuidora farmacéutica Roma S.A.'; 
					 }
				}
		      
		   }
		  //
		  $msj='<!doctype html>
							<html>
							<head>
							<meta charset="utf-8">
							<title>Solicitud de creción de usuarios WEB</title>
							<link href="http://190.24.10.76/adg/resources/css/Generales.css" rel="stylesheet">
							<style>
							  .contenedor{
								 background-color:#FFFFFF;
								 width:40%;
								-webkit-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
								-moz-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
								box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
								border-top:5px #DBA621 solid;	
								padding:10px;
								margin:0 auto;
								height:610px;
								border-bottom:10px '.$border_color.' solid;
							}
							
							
							@font-face {
							font-family:"FontADG";
							src:url("http://190.24.10.76/adg/resources/fonts/Audiowide-Regular.ttf") 
							format("truetype"),url("Audiowide-Regular.svg#AndrogyneMedium") 
							format("svg");
							font-weight:normal;
							font-style:normal;
							font-size:50px;
							}
							
							.asunto{
							 text-align:center;
							 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;	
							 width:100%;
							 font-weight:800;
							}

							p{
							 text-align:left;
							 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
							 color:#4E4E4E;
							 font-size:16px;
							}
							.tabla,span{
							   padding:5px;
								 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
								 color:#5E5E5E;	
								 
							}
							.tabla{
							text-transform:uppercase;	
							}
							
							
							body{
							background-color:#D1D1D1;	
							
							}
							</style>
							</head>
							
							<body>
							<div class="contenedor">
							';
					if($n_org>1){
						 $msj.='  <img src="http://190.24.10.76/adg/resources/images/logo_roma.jpg" width="200" height="50" style="float:left"   />
  								  <img src="http://190.24.10.76/adg/resources/images/logo_cm.jpg" width="140" height="50" style="float:right"  />';
					 }else{
					     $msj.=' <center><img src="http://190.24.10.76/adg/resources/images/'.$logo.'" width="160" height="50"   /></center>';
					 }
					  
					$msj.=' 
								<br><br>
								   <p class="asunto">Solicitud de usuario web</p>
								   <br>
								  <p>Hola ,'.$solicitante.'</p>
								  <p  style="text-align:justify">
									Queremos informate que ya tu cuenta para la toma de pedidos web en '.$org.' , ha sido confirmada. Para acceder a <b>ADG</b> haz clic en el siguiente enlace <a href="http://www.pwmultiroma.com">www.pwmultiroma.com</a> y digita el usuario y contraseña :
									
								  </p>
								  <p>
								  <table  class="form" align="center" width="480" border="0" cellpadding="4" cellspacing="0" style="border-collapse:collapse; bordercolor="#F1F1F1">
								    <thead>
									   <tr>
									      <th colspan="2" bgcolor="'.$border_color.'" style="color:#ffffff">DATOS DE LA CUENTA</th>
									   </tr>
									     <tr>
									      <td><b>USUARIO</b></td>
										  <td><b>'.strtoupper($usuario).'<b></td>
									   </tr>
									   <tr>
									     <td><b>CLAVE<b></td>
									     <td><b>'.$clave.'</b></td>
									   </tr>
									   
									   <tr>
									      <th colspan="2" bgcolor="'.$border_color.'" style="color:#ffffff">DATOS ASOCIADOS</th>
									   </tr>
									   <tr>
										  <td>NIT</td>
										  <td>'.$nit.'</td>
									   </tr>
									   <tr>
										  <td>'.utf8_encode('DROGUERÍA').'</td>
										  <td>'.utf8_encode($drogueria).'</td>
									   </tr>
									   <tr>
										  <td>'.utf8_encode('CÉDULA').'</td>
										  <td>'.$cedula.'</td>
									   </tr>
									   <tr>
										  <td>SOLICITANTE</td>
										  <td>'.$solicitante.'</td>
									   </tr>
									   
									   </thead>
									</table>
								  </p>
								
								  <br>
								  <span style="text-align:justify;">
									Si alguno de los datos asociados a esta cuenta no son los solicitadoes por ústed , por favor comunicarse con el departamento de sistema  de '.$org.'
								  </span>
		
								</div>
								</body>
								</html>';
					//actualizo el estado a terminado
					$update= "UPDATE T_SOLICITUDES_USUARIOS SET USUARIO_ENVIADO='".$usuario."',CLAVE_ENVIADA='".$clave."',FECHA_ENVIO=GETDATE(), ESTADO='E' WHERE ID=".$_POST["id_reg"];
					$q     = mssql_query($update);
					if($q){
					   EnviarMail($titulo,$msj,$asunto,$para,"",1);
					}
	break;
	case "ANULAR":
	               $id=$_POST["id"];
				   if($id>0){
					    $sql="UPDATE T_SOLICITUDES_USUARIOS SET ESTADO='A' WHERE ID=".$id;
						$anular=mssql_query($sql);
						if($anular){
							echo 1;
						}else{
						   echo 9;	
						}
				   }
				   
	break;
	case "VERIFICAR":
	                 $nit=$_POST["nit"];
	                 $sql=" SELECT 
								T.CODIGO_SAP
								FROM T_TERCEROS T
								INNER JOIN T_USUARIOS S ON S.CODIGO_SAP = T.CODIGO_SAP 
						  WHERE t.NIT ='".$nit."' "; 
					 $query=GenerarArray($sql,"");
					 if(count($query)>0){
						 echo json_encode($query);
					 }else{
						     $usuario="SELECT 
						                *
								      FROM T_SOLICITUDES_USUARIOS  T
								      WHERE   T.CODIGO_SAP_CLI IN(
										                        SELECT 
																CODIGO_SAP 
																FROM T_TERCEROS
																WHERE NIT='".$nit."' ) AND ESTADO <> 'A'";
							$quser=GenerarArray($usuario,"");
							//
							if(count($quser)>0){
							  echo  json_encode($quser);	
							}else{
								echo "[]";
							}
					 }
				     
	break;
	case "validarEmail":
		
		$email		=$_POST["email"];
		$email_req	='';
		$respuesta	=array();
		
		$sql=mssql_query("
						select 
						  u.email,
						  u.login as usuario,
						  u.nombres,
						  u.apellidos,
						  u.fecha_creacion,
						  u.oficina_ventas,
						  u.codigo_sap,
						  r.TITULO as rol
						from t_usuarios u
						inner join t_roles r on r.id=u.roles_id
						where u.email='".$email."'  and u.estado='A' ");
		
		while($r=mssql_fetch_array($sql)){

		   $respuesta[]=array(
			   'email'				=>trim($r["email"]),
			   'usuario'			=>trim(utf8_encode($r["usuario"])),
			   'nombres'			=>trim(utf8_encode($r["nombres"])),
			   'apellidos'			=>trim(utf8_encode($r["apellidos"])),
			   'fecha_creacion'		=>trim($r["fecha_creacion"]),
			   'oficina_ventas'		=>trim($r["oficina_ventas"]),
			   'codigo_sap'			=>trim($r["codigo_sap"]),
			   'rol'				=>trim($r["rol"])
			  
		   );
			
		}
		
		echo json_encode($respuesta);
		

	break;
	
}
?>