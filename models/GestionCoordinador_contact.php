<?php //T_GESTION_PROPUESTA_ESTRATEGIA_CLIENTES
session_start();
require_once '../models/funciones.php'; 
require_once('../resources/PhPMailer/Email.php');
conectar();

function resaltar($calificacion){
	
	if($calificacion<3){
		return '#FFA6A6';
	}else{
		return '';
	}
}
function procesarEmail($query,$codigo,$id){
	
  $respuestas=array('NUNCA','POCAS VECES','ALGUNAS VECES','MUCHAS VECES','SIEMPRE');
  $email='';	
  $html='
  <html>
  <head>
  <style>
  .form{
		border-radius: 3px;
		border       : solid 1px #f1f1f1;
		font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
		transition:all .5s ease-in-out;
		}
		.form a{color: #fff;}
		.form thead tr th,
		.form tfoot tr td{
						padding         : 5px 3px;
						background-color:#D9EDF7;			
						color           : #31708F;
						font-weight     : bold;
						font-size       : 13px;
						text-align      : justify;
						min-width       : 10px;
		}

		.form tbody tr td{
		transition        : all 400ms ease-in;
		-webkit-transition: all 400ms ease-in;
		-moz-transition   : all 400ms ease-in;
		-o-transition     : all 400ms ease-in;
		-ms-transition    : all 400ms ease-in;
		padding           : 5px 5px;
		word-wrap         : break-word;
		border            : solid 0px #fff;
		border-bottom     : solid 1px #fff;
		border-top        : solid 1px #f1f1f1;
		border-right      : solid 1px #f1f1f1;
		font-size         : 12px;
		}
		.form tbody tr:nth-child(odd){
		background-color: #fff;
		cursor          : pointer;
		}
		.form tbody tr:nth-child(even){
		background-color: #fafafa;
		cursor          : pointer;
		}
  </style>
  </head>
  </body>';	
	
   while($r= mssql_fetch_array($query)){
	
	   $email=$r["email"];
		$suma=$r["p1"]+$r["p2"]+$r["p3"]+$r["p4"]+$r["p5"]+$r["p6"]+$r["p7"]+$r["p8"]+$r["p9"]+$r["p10"]+$r["p11"]+$r["p12"]+$r["p13"]+$r["p14"]+$r["p15"]+$r["p16"]+$r["p17"]+$r["p18"]+$r["p19"];
	   $promedio=round(($suma/19),2);
	   
	  
	  
	   if($codigo=='codigo_televendedor'){
		    $html.=' 
	     <center><h2 >RESULTADO SEGUIMIENTO GESTI'.utf8_decode('Ó').'N DEL TELEVENDEDOR</h2></center>';
	   }else{
		  $html.='
	     <center><h2 >RESULTADO SEGUIMIENTO GESTI'.utf8_decode('Ó').'N DEL EJECUTIVO</h2></center>';  
	   }
	    $html.='<div style="padding:30px;background-color:#ffe8e8;color:#e20000; text-align:center;"><h3> Es necesario retroalimentar este email, haciendo clic en el boton "retroalimentar" , que esta al final. <br>Solo el ejecutivo o televendedor puedo retroalimentar</b></h3></div><br>';
	   $html.='
		 </br>
		 </br>
	   	<table class="form" align="center" style="padding:7px;border-collapse:collapse" >
		  <thead>
			<tr >
				<td>Zona</td>
				<td colspan="2">'.$r["Zona"].'</td>
			</tr>
			<tr>
				<td>Fecha inicial</td>
				<td colspan="2">'.$r["Fecha_act"].'</td>
			</tr>
			<tr>
				<td>Fecha final</td>
				<td colspan="2">'.$r["Fecha_ult"].'</td>
			</tr>
			<tr>
				<td>Objetivos</td>
				<td colspan="2">'.$r["Objetivos"].'</td>
			</tr>
			<tr>
				<td>Comentarios</td>
				<td colspan="2">'.$r["Comentarios"].'</td>
			</tr>
			<tr>
				<td>Compromisos</td>
				<td colspan="2">'.$r["Compromisos"].'</td>
			</tr>
			<tr>
				<td>Cntidad de clientes visitados!</td>
				<td colspan="2">'.$r["Cantidad"].'</td>
			</tr>
		  </thead>
		  <tbody>
		  
		  	<tr>
				<td colspan="3"><h3 style="text-align:center"><b>CUESTIONARIO</b></h3></td>
			<tr>
		    <tr style="padding:7px;">
				<td><b>PREGUNTA</b></td>
				<td><b>CALIFICACION</b></td>
				<td><b>VALOR</b></td>
			</tr>';
	   
	   
	   if($codigo=='codigo_televendedor'){
		   
	   $html.='

		  	<tr bgcolor="'.resaltar($r["p1"]).'">
				<td>PREPARA LAS LLAMADAS A SUS CLIENTES (cifras, variaciones, productos, otros)</td>
				<td>'.$respuestas[$r["p1"]].'</td>
				<td>'.$r["p1"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p2"]).'">
				<td>SE COMUNICA CON SU EJECUTIVO DE VENTAS</td>
				<td>'.$respuestas[$r["p2"]].'</td>
				<td>'.$r["p2"].'</td>
			<tr bgcolor="'.resaltar($r["p3"]).'">
		  	<tr bgcolor="#E8F7FF">
				<td>CONOCE EL PLAN DE TRABAJO DEL EJECUTIVO DE VENTAS</td>
				<td>'.$respuestas[$r["p3"]].'</td>
				<td>'.$r["p3"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p4"]).'">
				<td>PROGRAMA LLAMADAS POR LA CLASIFICACIÓN PARETO DE SUS CLIENTES</td>
				<td>'.$respuestas[$r["p4"]].'</td>
				<td>'.$r["p4"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p5"]).'">
				<td>EL TONO DE VOZ ES ADECUADO, SE EXPRESA CON ENERGIA Y POSITIVISMO</td>
				<td>'.$respuestas[$r["p5"]].'</td>
				<td>'.$r["p5"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p6"]).'">
				<td>MANTIENE OPTIMAS RELACIONES CON SUS CLIENTES</td>
				<td>'.$respuestas[$r["p6"]].'</td>
				<td>'.$r["p6"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p7"]).'">
				<td>CONOCE Y MUESTRA INTERÉS POR LAS NECESIDADES DEL CLIENTE</td>
				<td>'.$respuestas[$r["p7"]].'</td>
				<td>'.$r["p7"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p8"]).'">
				<td>UTILIZA UN TIEMPO DE LA LLAMADA PARA AMBIENTACIÓN, PARA CREAR CONFIANZA</td>
				<td>'.$respuestas[$r["p8"]].'</td>
				<td>'.$r["p8"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p9"]).'">
				<td>RESUELVE Y ACLARA LAS OBJECIONES DE NO COMPRA DEL CLIENTE</td>
				<td>'.$respuestas[$r["p9"]].'</td>
				<td>'.$r["p9"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p10"]).'">
				<td>RETROALIMENTA LA PROGRAMACIÓN DE MANERA ADECUADA</td>
				<td>'.$respuestas[$r["p10"]].'</td>
				<td>'.$r["p10"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p11"]).'">
				<td>REALIZA INVITACIONES A LOS EVENTOS DE MERCADEO</td>
				<td>'.$respuestas[$r["p11"]].'</td>
				<td>'.$r["p11"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p12"]).'">
				<td>OFRECE LAS OFERTAS Y PROMOCIONES</td>
				<td>'.$respuestas[$r["p12"]].'</td>
				<td>'.$r["p12"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p13"]).'">
				<td>EFECTUA ASESORÍA COMERCIAL OFRECIENDO EL PORTAFOLIO DE PRODUCTOS</td>
				<td>'.$respuestas[$r["p13"]].'</td>
				<td>'.$r["p13"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p14"]).'">
				<td>PROMUEVE LOS PROVEEDORES CON CONVENIOS ANTE LOS CLIENTES</td>
				<td>'.$respuestas[$r["p14"]].'</td>
				<td>'.$r["p14"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p15"]).'">
				<td>HACE SEGUIMIENTO A LOS ACUERDOS DE COMPRA DEFINIDOS CON LOS CLIENTES</td>
				<td>'.$respuestas[$r["p15"]].'</td>
				<td>'.$r["p15"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p16"]).'">
				<td>REALIZA UN ADECUADO APOYO A LA GESTIÓN DE RECAUDO</td>
				<td>'.$respuestas[$r["p16"]].'</td>
				<td>'.$r["p16"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p17"]).'">
				<td>HACE SEGUIMIENTO A LOS CLIENTES FIDELIZADOS</td>
				<td>'.$respuestas[$r["p17"]].'</td>
				<td>'.$r["p17"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p18"]).'">
				<td>LLEVA A CABO LABOR DE POSVENTA</td>
				<td>'.$respuestas[$r["p18"]].'</td>
				<td>'.$r["p18"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p19"]).'">
				<td>MANEJA Y CREA BUEN AMBIENTE CON SUS COMPAÑEROS</td>
				<td>'.$respuestas[$r["p19"]].'</td>
				<td>'.$r["p19"].'</td>
			<tr>';		   
		   
	   }else{
	   $html.='

		  	<tr bgcolor="'.resaltar($r["p1"]).'">
				<td>SU PRESENTACION PERSONAL ES ADECUADA</td>
				<td>'.$respuestas[$r["p1"]].'</td>
				<td>'.$r["p1"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p2"]).'">
				<td>PREPARA LAS VISITAS DE SUS CLIENTES</td>
				<td>'.$respuestas[$r["p2"]].'</td>
				<td>'.$r["p2"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p3"]).'">
				<td>SE COMUNICA CON SU TELEVENDEDOR</td>
				<td>'.$respuestas[$r["p3"]].'</td>
				<td>'.$r["p3"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p4"]).'">
				<td>CONOCE EL PLAN DE TRABAJO DEL TELEVENDEDOR</td>
				<td>'.$respuestas[$r["p4"]].'</td>
				<td>'.$r["p4"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p5"]).'">
				<td>PROGRAMA POR FRECUENCIA Y CERCANIA LA VISITA A SUS CLIENTES</td>
				<td>'.$respuestas[$r["p5"]].'</td>
				<td>'.$r["p5"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p6"]).'">
				<td>MANTIENE OPTIMAS RELACIONES CON SUS CLIENTES</td>
				<td>'.$respuestas[$r["p6"]].'</td>
				<td>'.$r["p6"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p7"]).'">
				<td>CONOCE Y MUESTRA INTERÉS POR LAS NECESIDADES DEL CLIENTE</td>
				<td>'.$respuestas[$r["p7"]].'</td>
				<td>'.$r["p7"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p8"]).'">
				<td>REPORTA LAS VISITAS EN TIEMPO REAL EN EL ADG</td>
				<td>'.$respuestas[$r["p8"]].'</td>
				<td>'.$r["p8"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p9"]).'">
				<td>REALIZA INVITACIONES A LOS EVENTOS DE MERCADEO</td>
				<td>'.$respuestas[$r["p9"]].'</td>
				<td>'.$r["p9"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p10"]).'">
				<td>OFRECE LAS OFERTAS Y PROMOCIONES</td>
				<td>'.$respuestas[$r["p10"]].'</td>
				<td>'.$r["p10"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p11"]).'">
				<td>EFECTUA ASESORÍA COMERCIAL OFRECIENDO EL PORTAFOLIO DE PRODUCTOS</td>
				<td>'.$respuestas[$r["p11"]].'</td>
				<td>'.$r["p11"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p12"]).'">
				<td>PROMUEVE LOS CONVENIOS CON LOS CLIENTES</td>
				<td>'.$respuestas[$r["p12"]].'</td>
				<td>'.$r["p12"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p13"]).'">
				<td>HACE SEGUIMIENTO A LOS CONVENIOS CON LOS CLIENTES</td>
				<td>'.$respuestas[$r["p13"]].'</td>
				<td>'.$r["p13"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p14"]).'">
				<td>REALIZA UNA ADECUADA GESTIÓN DE RECAUDO</td>
				<td>'.$respuestas[$r["p14"]].'</td>
				<td>'.$r["p14"].'</td>
			<tr>
		  	<trbgcolor="'.resaltar($r["p15"]).'">
				<td>EFECTUA PROSPECTACIÓN DE CLIENTES</td>
				<td>'.$respuestas[$r["p15"]].'</td>
				<td>'.$r["p15"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p16"]).'">
				<td>REALIZA VENTA A TRAVÉS DE LA PW</td>
				<td>'.$respuestas[$r["p16"]].'</td>
				<td>'.$r["p16"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p17"]).'">
				<td>MOTIVA AL CLIENTE A COMPRAR POR LA PW</td>
				<td>'.$respuestas[$r["p17"]].'</td>
				<td>'.$r["p17"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p18"]).'">
				<td>ESTABLECE ALGUNOS COMPROMISOS PARA UNA O AMBAS PARTES</td>
				<td>'.$respuestas[$r["p18"]].'</td>
				<td>'.$r["p18"].'</td>
			<tr>
		  	<tr bgcolor="'.resaltar($r["p19"]).'">
				<td>LLEVA A CABO LABOR DE POSVENTA</td>
				<td>'.$respuestas[$r["p19"]].'</td>
				<td>'.$r["p19"].'</td>
			<tr>'; 
	   }
	   
	   $pro_codi =$promedio*2024;

	   $html.='
			<tr>
				<td></td>
				<td></td>
				<td>'.$suma.'</td>
			</tr>
			<tr>
				<td cospan="3" style="font-size:16px;text-align:center"><b>Calificacion</b></td>
			</tr>
			<tr>
			  <td cospan="3" style="font-size:16px;text-align:center"><b>'.$promedio.'</b>  ('.$suma.'/19)</td>
			</tr>
			<tr><td cospan="3"></td></tr>
			<tr> 
				<td cospan="3"><center><a href="https://www.pwmultiroma.com/adg/views/retroalimentaciongestion.php?id='.$id.'&p='.$pro_codi.'" style="padding:17px; text-align:center; font-size:18px; background-color:#FFA0A0;color:#E20000;border:none; border-radius:10px;cursor:pointer; border:1px solid red">Retroalimentar &#10132;</a></center></td>
			</tr>
		  </tbody>
		</table>
	   ';
	   
   }
      
  $html.='
 		</body>
		</html>';

	
	if($codigo=='codigo_televendedor'){
		switch($_SESSION["ses_OfcVentas"]){

		case "2100":
		$email_add='coordinadorteleventas.medellin@dfroma.com;danielagiraldo@dfroma.com';
		break;
		case "2200":
		$email_add='maria.garcia@dfroma.com;compras.bogota@dfroma.com;coordinadorteleventas.bogota@dfroma.com';
				break;
		case "2300":
		$email_add='gerencia.cali@dfroma.com;coordinadorteleventascali@dfroma.com';
		break;
		case "2400":
		$email_add='gerencia.barranquilla@dfroma.com;coordinadorteleventas.barranquilla@dfroma.com';
		break;		
		case "1100":
		$email_add='jesus.garcia@multidrogas.com;coordinadorteleventas@multidrogas.com';
		break;
		case "1200":
		$email_add='gerencia.cartagena@multidrogas.com;coordinador.televentascartagena@multidrogas.com';
		break;
		}
	}else{
		switch($_SESSION["ses_OfcVentas"]){
		case "2100":
		$email_add='gerenciacomercial.medellin@dfroma.com;danielagiraldo@dfroma.com';
		break;
		case "2200":
		$email_add='maria.garcia@dfroma.com;compras.bogota@dfroma.com;gerenciacomercial.bogota@dfroma.com';
				break;
		case "2300":
		$email_add='gerencia.cali@dfroma.com;gerenciacomercial.cali@dfroma.com';
		break;
		case "2400":
		$email_add='gerencia.barranquilla@dfroma.com;coordinadorcomercial.barranquilla@dfroma.com';
		break;		
		case "1100":
		$email_add='jesus.garcia@multidrogas.com;ventas@multidrogas.com';
		break;
		case "1200":
		$email_add='gerencia.cartagena@multidrogas.com;ventas.cartagena@multidrogas.com';
		break;	
		}
		
	}
	
	
	$titulo='ACOMPA'.utf8_decode('Ñ').'AMIENTO A LA GESTI'.utf8_decode('Ó').'N DE VISITAS';
	$para= $email.';'.$email_add.';cesararr1108@gmail.com';
	EnviarMail($titulo,$html,$titulo,$para); 	
	
}


switch($_POST["op"]){
		
 case 'Gerentes_area':{ 
		  $sql  = "select t.ID,
					   CONCAT(t.NOMBRES, ' ', t.APELLIDOS) nombre_v
				from T_USUARIOS t
				where t.ID_DPTO in (3, 5) and t.ESTADO='A'";  
		$res=mssql_query($sql);
	 while($row = mssql_fetch_array($res)){
		$datos[] = array(   'id_user'   =>$row['ID'],
 		                    'nombres'   =>utf8_encode($row['nombre_v'])
		                 );
		}
	echo json_encode($datos);
	    mssql_close();	
 }break;	
 case 'Coordinadores':{ 
		  $sql  = "select t.ID,
					   CONCAT(t.NOMBRES, ' ', t.APELLIDOS) nombre_v
				from T_USUARIOS t
				where t.ROLES_ID in (13,21) and t.ESTADO='A'";  
		$res=mssql_query($sql);
	 while($row = mssql_fetch_array($res)){
		$datos[] = array(   'id_user'   =>$row['ID'],
 		                    'nombres'   =>utf8_encode($row['nombre_v'])
		                 );
		}
	echo json_encode($datos);
	    mssql_close();	
 }break; 		
 
 case 'B_CLIENTE':{
	  $sql = "select top 5  t.CODIGO_SAP, t.NOMBRES as value,
				   t.NOMBRES,t.CIUDAD,zv.ZONA_DESCRIPCION,zv.ZONA_VENTAS,
                   T.RAZON_COMERCIAL,T.CIUDAD,T.DEPARTAMENTO,T.NIT   
			from T_TERCEROS t
			inner join T_TERCEROS_ORGANIZACION o on (o.CODIGO_SAP=t.CODIGO_SAP)
			inner join T_ZONAS_VENTAS zv on (zv.ZONA_VENTAS=o.ZONA_VENTAS)
			where "; 
	  $sql .= palabras_terceros(utf8_decode($_POST["term"]),'t');
	   echo json_encode(GenerarArray($sql,""));
 }break;
 case 'B_ZONAS':{
	 $sql = "SELECT
				 top 5 zv.ZONA_DESCRIPCION,zv.ZONA_VENTAS,CONCAT(zv.ZONA_VENTAS, ' - ',zv.ZONA_DESCRIPCION)    as value 
			FROM  T_ZONAS_VENTAS zv where isnull(zv.ZONA_VENTAS,'') like('%".$_POST["term"]."%')"; 
	    //$sql .= palabras_zona(utf8_decode(),'zv');
	   echo json_encode(GenerarArray($sql,""));
 }break; 
 case'Guardar':{
	$id  = 0;
	$sp  =  mssql_init('P_PROG_COMERCIAL_I');
	        mssql_bind($sp, '@OFICINA_VENTAS', mb_strtoupper($_POST["of"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ID_USUARIO', mb_strtoupper($_POST["id"], "UTF-8"), SQLINT4, false, false);	
			mssql_bind($sp, '@TIPO', mb_strtoupper($_POST["tipo"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@FECHA_GESTION', mb_strtoupper($_POST["fh"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@FUNCION', mb_strtoupper($_POST["fn"], "UTF-8"), SQLINT4, false, false);	
			mssql_bind($sp, '@ROL', mb_strtoupper($_SESSION["ses_RolesId"], "UTF-8"), SQLVARCHAR, false, false);	
			mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
            mssql_execute($sp);

	 if($id > 0){echo $id; }else{echo 0;}
	 mssql_close();
 }break;
		
 case 'BuscarProgramados':{
 	 $sp  = mssql_init('P_PROG_COMERCIAL_S_COORDINADOR');
	        mssql_bind($sp, '@ID', $_POST["id"], SQLINT4, false, false);				   
	        mssql_bind($sp, '@FECHAI', $_POST["fhi"], SQLVARCHAR, false, false);				   
	        mssql_bind($sp, '@FECHAF', $_POST["fhf"], SQLVARCHAR, false, false);				   
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_close();
 }break;		
 case 'BuscarProgramados_gerencia':{ 
	      $id=$_POST["id"];
	      $tipo=$_POST["tipo"];
	      $estado=$_POST["estado"];
	      $fhi=$_POST["fhi"];
	      $fhf=$_POST["fhf"];
	      $filtro='';
	      if($id!=0){
			  $filtro.=" P.ID_USUARIO='".$id."'" ;
		  }
	      if($id==0){
			  $filtro.=" P.ID_USUARIO=P.ID_USUARIO" ;
		  }
	      if($tipo!=''){
			  $filtro.=" and P.TIPO='".$tipo."'" ;
		  }
	      if($fhi!=''){
			  $filtro.=" AND CAST(P.FECHA_GESTION AS DATE) BETWEEN '$fhi' AND '$fhf'" ;
		  }
	      if($estado=='1'){
			  $filtro.=" and P.ESTADO='".$estado."'" ;
		  }
	      if( $estado==''){
			  $filtro.=" and P.ESTADO IS NULL" ;
		  }
		        $sql  = "SELECT 
					P.FECHA_PROG,
					CAST(P.FECHA_GESTION AS DATE) AS FECHA_GESTION,
					P.FUNCION AS ID_FUNCION,
					P.ID,
					P.CALIFICADO,
					P.TIPO,
					CASE P.FUNCION
					  WHEN '1' THEN 'CAPACITAR A LA FUERZA DE VENTAS'
					  WHEN '2' THEN 'CONTROLAR A TRAVÉS DE GVR LAS VISITAS DE LOS EJECUTIVOS DE VENTA A CLIENTES'
					  WHEN '3' THEN 'REALIZAR  ACOMPAÑAMIENTO A LA GESTIÓN TELEFÓNICA'
					  WHEN '4' THEN 'LIDERAR REUNIONES CON OTRAS ÁREAS'
					  WHEN '5' THEN 'MANTENER RELACIONES DIRECTAS CON LOS CLIENTES PARETO, EN ESPECIAL DEL GRUPO DE DROGUERÍAS'
					  WHEN '6' THEN 'PROPUESTAS DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LA RELACIÓN CON EL CLIENTE'
					  WHEN '7' THEN 'REALIZAR ACOMPAÑAMIENTO A EJECUTIVOS DE VENTA EN SUS ZONAS DE TRABAJO'
					  WHEN '8' THEN 'REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS'
					  WHEN '9' THEN 'REALIZAR NEGOCIACIONES CON PROVEEDORES'
					  WHEN '10'THEN 'REALIZAR NEGOCIACIONES PUNTUALES CON CLIENTES'
					  WHEN '11'THEN 'REPORTE SEMANAL DE NOVEDADES'
					  WHEN '12'THEN 'VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS'
					  WHEN '13'THEN 'SEGUIMIENTO A RUTAS PRODUCTIVAS'
					  WHEN '14'THEN 'ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW'
					  WHEN '15'THEN 'ACTIVIDADES PROVEEDORES CONVENIO AÑO'
					  END AS FUNCION,
					  P.ESTADO      
				  FROM T_PROG_COMERCIAL P 
				   WHERE   ".
					$filtro."
					ORDER BY CAST(P.FECHA_GESTION AS DATE) DESC,ID desc";  
		$res=mssql_query($sql);
	 while($row = mssql_fetch_array($res)){
		$datos[] = array(   'ID'   =>$row['FECHA_PROG'],
 		                    'FECHA_PROG'   =>utf8_encode($row['FECHA_PROG']),
 		                    'FECHA_GESTION'   =>utf8_encode($row['FECHA_GESTION']),
 		                    'ID_FUNCION'   =>utf8_encode($row['ID_FUNCION']),
 		                    'ID'   =>utf8_encode($row['ID']),
 		                    'CALIFICADO'   =>utf8_encode($row['CALIFICADO']),
 		                    'TIPO'   =>utf8_encode($row['TIPO']),
 		                    'FUNCION'   =>utf8_encode($row['FUNCION']),
 		                    'ESTADO'   =>utf8_encode($row['ESTADO'] )
		                 );
			
		}
	echo json_encode($datos);
	    mssql_close();	
 }break; 
 case'Guarda_gestion':{
	$subcaso=$_POST["caso"];	
	 switch($subcaso){
 	 case'1':{
 
		$id_unico	=  $_POST["id_unico"];	
		$realiza	=  utf8_decode($_POST["realiza"]);	
		$asistente	=  utf8_decode($_POST["asistente"]);	
		$objetivo	=  utf8_decode($_POST["objetivo"]);	
		$resultado	=  utf8_decode($_POST["resultado"]);	

		$id  = 0;
		$sp  =  mssql_init('P_GESTION_CAPACITAR_VENTAS');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ASISTENTE', mb_strtoupper($asistente, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@REALIZA', mb_strtoupper($realiza, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@OBJETIVO', mb_strtoupper($objetivo, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@RESULTADO', mb_strtoupper($resultado, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'2':{
 
		$id_unico	    =$_POST["id_unico"];	
		$seguimiento	=$_POST["seguimiento"];	 

		$id  = 0;
		$sp  =  mssql_init('P_GESTION_VISITA_EJECUTIVO');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@SEGUIMIENTO', mb_strtoupper($seguimiento, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'3':{
		$id_unico	    =$_POST["id_unico"];	
		$id_upd	        =$_POST["id"];	
		$zona       	=utf8_decode($_POST["zona"]);	 
		$fecha_ult      =utf8_decode($_POST["fecha_ult"]);	 
		$fecha_act      =utf8_decode($_POST["fecha_act"]);	 
		$objetivos      =utf8_decode($_POST["objetivos"]);	 
		$resultados     =utf8_decode($_POST["resultados"]);	 
		$comentarios    =utf8_decode($_POST["comentarios"]);	 
		$compromisos    =utf8_decode($_POST["compromisos"]);	 
		$cantidad       =utf8_decode($_POST["cantidad"]);	 

		$id  = 0;
		$sp  =  mssql_init('P_GESTION_CUMPLIR_VISITA');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ZONA', mb_strtoupper($zona, "UTF-8"), SQLVARCHAR, false, false);
			    mssql_bind($sp, '@FECHA_ULT', mb_strtoupper($fecha_ult, "UTF-8"), SQLVARCHAR, false, false);	
			    mssql_bind($sp, '@FECHA_ACT', mb_strtoupper($fecha_act, "UTF-8"), SQLVARCHAR, false, false);	
  				mssql_bind($sp, '@OBJETIVOS', mb_strtoupper($objetivos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADOS', mb_strtoupper($resultados, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@COMENTARIOS', mb_strtoupper($comentarios, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@COMPROMISOS', mb_strtoupper($compromisos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CANTIDAD', mb_strtoupper($cantidad, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'4':{
		$id_unico	    =$_POST["id_unico"];	
		$id_upd	        =$_POST["id"];	
		$area       	=utf8_decode($_POST["area"]);	 
		$objetivos      =utf8_decode($_POST["objetivos"]);	 
		$resultados     =utf8_decode($_POST["resultados"]);	 
		$compromisos    =utf8_decode($_POST["compromisos"]); 

		$id  = 0;
		$sp  =  mssql_init('P_GESTION_LIDERAR_REUNIONES');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@AREA', mb_strtoupper($area, "UTF-8"), SQLVARCHAR, false, false);
  				mssql_bind($sp, '@OBJETIVOS', mb_strtoupper($objetivos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADOS', mb_strtoupper($resultados, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@COMPROMISOS', mb_strtoupper($compromisos, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'5':{
		$id_unico	    		 =$_POST["id_unico"];	
		$id_upd	        		 =$_POST["id"];	
		$cod_sap       			 =utf8_decode($_POST["cod_sap"]);	 
		$fecha1     		 	 =utf8_decode($_POST["fecha1"]); 
		$obj_contacto1     		 =utf8_decode($_POST["obj_contacto1"]); 
		$resultado_contacto1     =utf8_decode($_POST["resultado_contacto1"]);
		$fecha2     		 	 =utf8_decode($_POST["fecha2"]); 
		$obj_contacto2     		 =utf8_decode($_POST["obj_contacto2"]); 
		$resultado_contacto2     =utf8_decode($_POST["resultado_contacto2"]);
		$fecha3     		 	 =utf8_decode($_POST["fecha3"]); 
		$obj_contacto3     		 =utf8_decode($_POST["obj_contacto3"]); 
		$resultado_contacto3     =utf8_decode($_POST["resultado_contacto3"]);
		$fecha4         		 =utf8_decode($_POST["fecha4"]); 
		$obj_contacto4     		 =utf8_decode($_POST["obj_contacto4"]); 
		$resultado_contacto4      =utf8_decode($_POST["resultado_contacto4"]); 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_RELACION_PARETOS');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	 
				mssql_bind($sp, '@COD_SAP', mb_strtoupper($cod_sap, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@FECHA1', mb_strtoupper($fecha1, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@OBJ_CONTACTO1', mb_strtoupper($obj_contacto1, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@RSL_CONTACTO1', mb_strtoupper($resultado_contacto1, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@FECHA2', mb_strtoupper($fecha2, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@OBJ_CONTACTO2', mb_strtoupper($obj_contacto2, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@RSL_CONTACTO2', mb_strtoupper($resultado_contacto2, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@FECHA3', mb_strtoupper($fecha3, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@OBJ_CONTACTO3', mb_strtoupper($obj_contacto3, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@RSL_CONTACTO3', mb_strtoupper($resultado_contacto3, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@FECHA4', mb_strtoupper($fecha4, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@OBJ_CONTACTO4', mb_strtoupper($obj_contacto4, "UTF-8"), SQLVARCHAR, false, false);	 
				mssql_bind($sp, '@RSL_CONTACTO4', mb_strtoupper($resultado_contacto4, "UTF-8"), SQLVARCHAR, false, false);	  	 
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'6':{
		 
		$id_unico	    =$_POST["id_unico"];	
		$id_upd	        =$_POST["id"];	
		$area       	=utf8_decode($_POST["area_influenciada"]);	 
 		$recibida   =utf8_decode($_POST["recibida"]);	 
 		$solucion   =utf8_decode($_POST["solucion"]);	 
		$comentarios     =utf8_decode($_POST["comentarios"]);	 

		$id  = 0;
		 
		$sp  =  mssql_init('P_GESTION_PQRS');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@AREA_INFLUENCIADA', mb_strtoupper($area, "UTF-8"), SQLVARCHAR, false, false);
			    mssql_bind($sp, '@RECIBIDA', mb_strtoupper($recibida, "UTF-8"), SQLVARCHAR, false, false);	
			    mssql_bind($sp, '@SOLUCION', mb_strtoupper($solucion, "UTF-8"), SQLVARCHAR, false, false);	
				mssql_bind($sp, '@COMENTARIOS', mb_strtoupper($comentarios, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'7':{
		$titulo='CALIFICACION ENCUESTA VENDEDOR';
		$msg='';
		$asunto='CALIFICACION ENCUESTA VENDEDOR';
		session_start();

		$oficina_usu =$_SESSION["ses_OfcVentas"];	

		if($oficina_usu=='1100'){
			$para='ventas@multidrogas.com;coordinadorteleventas@multidrogas.com;jesus.garcia@multidrogas.com;';
		}
		else
		
		if($oficina_usu=='1200'){
			$para='comunicaciones@multidrogas.com;ventas.cartagena@multidrogas.com;coordinador.televentascartagena@multidrogas.com;gerencia.cartagena@multidrogas.com;';
		}
		else
		
		if($oficina_usu=='2100'){
			$para='gerenciacomercial.medellin@dfroma.com;coordinadorteleventas.medellin@dfroma.com;danielagiraldo@dfroma.com;';
		}
		else
		
		if($oficina_usu=='2200'){
			$para='gerenciacomercial.bogota@dfroma.com;coordinadorteleventas.bogota@dfroma.com;gerencia.bogota@dfroma.com;';
		}
		else
		
		if($oficina_usu=='2300'){
			$para='gerenciacomercial.cali@dfroma.com;coordinadorteleventascali@dfroma.com;gerencia.cali@dfroma.com;';
		}
		else
		
		if($oficina_usu=='2400'){
			$para='coordinadorteleventas.barranquilla@dfroma.com;gerencia.barranquilla@dfroma.com;';
		}
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$vendedor	     =utf8_decode($_POST["vendedor"]);	
		$p1              =utf8_decode($_POST["p1"]);	
		$p2              =utf8_decode($_POST["p2"]);	
		$p3              =utf8_decode($_POST["p3"]);	
		$p4              =utf8_decode($_POST["p4"]);	
		$p5              =utf8_decode($_POST["p5"]);	
		$p6              =utf8_decode($_POST["p6"]);	
		$p7              =utf8_decode($_POST["p7"]);	
		$p8              =utf8_decode($_POST["p8"]);	
		$p9              =utf8_decode($_POST["p9"]);	
		$p10             =utf8_decode($_POST["p10"]);	
		$p11             =utf8_decode($_POST["p11"]);	
		$p12             =utf8_decode($_POST["p12"]);	
		$p13             =utf8_decode($_POST["p13"]);	   
		$p14             =utf8_decode($_POST["p14"]);	   
		$p15             =utf8_decode($_POST["p15"]);	   
		$p16             =utf8_decode($_POST["p16"]);	   
		$p17             =utf8_decode($_POST["p17"]);	   
		$p18             =utf8_decode($_POST["p18"]);	   
		$p19             =utf8_decode($_POST["p19"]);	   
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_ENCUESTA_EJECUTIVO');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@VENDEDOR', mb_strtoupper($vendedor, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P1', mb_strtoupper($p1, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P2', mb_strtoupper($p2, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P3', mb_strtoupper($p3, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P4', mb_strtoupper($p4, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P5', mb_strtoupper($p5, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P6', mb_strtoupper($p6, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P7', mb_strtoupper($p7, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P8', mb_strtoupper($p8, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P9', mb_strtoupper($p9, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P10', mb_strtoupper($p10, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P11', mb_strtoupper($p11, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P12', mb_strtoupper($p12, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P13', mb_strtoupper($p13, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P14', mb_strtoupper($p14, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P15', mb_strtoupper($p15, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P16', mb_strtoupper($p16, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P17', mb_strtoupper($p17, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P18', mb_strtoupper($p18, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@P19', mb_strtoupper($p19, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);

			// Traducción de valores numéricos a texto
			$options = [
				'0' => 'NUNCA',
				'2' => 'POCAS VECES',
				'3' => 'ALGUNAS VECES',
				'4' => 'MUCHAS VECES',
				'5' => 'SIEMPRE',
			];			
			// Convertir los valores a texto
			$p1_text = $options[$p1];
			$p2_text = $options[$p2];
			$p3_text = $options[$p3];
			$p4_text = $options[$p4];
			$p5_text = $options[$p5];
			$p6_text = $options[$p6];
			$p7_text = $options[$p7];
			$p8_text = $options[$p8];
			$p9_text = $options[$p9];
			$p10_text = $options[$p10];
			$p11_text = $options[$p11];
			$p12_text = $options[$p12];
			$p13_text = $options[$p13];
			$p14_text = $options[$p14];
			$p15_text = $options[$p15];
			$p16_text = $options[$p16];
			$p17_text = $options[$p17];
			$p18_text = $options[$p18];
			$p19_text = $options[$p19];
		
			// Crear el contenido del correo electrónico
			$msg    = '<!doctype html>
						<head>
						<meta charset="utf-8">
						<title>Documento sin título</title>
						</head>
						<body>
						<h2>Evaluación del Vendedor</h2>
						<p><strong>Nombre del Vendedor:</strong>'. $vendedor.'</p>
						<ul>
							<li><strong>Su presentación personal es adecuada:</strong> '.$p1_text.'</li>
							<li><strong>Prepara las visitas de sus clientes:</strong>'. $p2_text.'</li>
							<li><strong>Se comunica con su televendedor:</strong>'.  $p3_text.'</li>
							<li><strong>Conoce el plan de trabajo del televendedor:</strong>'.  $p4_text.'</li>
							<li><strong>Programa por frecuencia y cercanía la visita a sus clientes:</strong>'.  $p5_text.'</li>
							<li><strong>Mantiene óptimas relaciones con sus clientes:</strong>'.  $p6_text.'</li>
							<li><strong>Conoce y muestra interés por las necesidades del cliente:</strong>'.  $p7_text.'</li>
							<li><strong>Reporta las visitas en tiempo real en el ADG:</strong>'.  $p8_text.'</li>
							<li><strong>Realiza invitaciones a los eventos de mercadeo:</strong>'.  $p9_text.'</li>
							<li><strong>Ofrece las ofertas y promociones:</strong>'.  $p10_text.'</li>
							<li><strong>Efectúa asesoría comercial ofreciendo el portafolio de productos:</strong>'.  $p11_text.'</li>
							<li><strong>Promueve los convenios con los clientes:</strong>'.  $p12_text.'</li>
							<li><strong>Hace seguimiento a los convenios con los clientes:</strong>'.  $p13_text.'</li>
							<li><strong>Realiza una adecuada gestión de recaudo:</strong>'.  $p14_text.'</li>
							<li><strong>Efectúa prospectación de clientes:</strong>'.  $p15_text.'</li>
							<li><strong>Realiza venta a través de la PW:</strong>'.  $p16_text.'</li>
							<li><strong>Motiva al cliente a comprar por la PW:</strong>'.  $p17_text.'</li>
							<li><strong>Establece algunos compromisos para una o ambas partes:</strong>'.  $p18_text.'</li>
							<li><strong>Lleva a cabo labor de posventa:</strong>'.  $p19_text.'</li>
						</ul> 
						</body>
						</html>';
		EnviarMail($titulo,$msg,$asunto,$para,"","");
 
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'8':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$producto	     =utf8_decode($_POST["producto"]);	
		$analisis        =utf8_decode($_POST["analisis"]);	
		$acciones        =utf8_decode($_POST["acciones"]);	
		$responsables    =utf8_decode($_POST["responsables"]);	 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_PRODUCTOS_MERCADOS');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@PRODUCTO', mb_strtoupper($producto, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ANALISIS', mb_strtoupper($analisis, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ACCIONES', mb_strtoupper($acciones, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESPONSABLES', mb_strtoupper($responsables, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'9':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$proveedor	     =utf8_decode($_POST["proveedor"]);	
		$grupo           =utf8_decode($_POST["grupo"]);	
		$objetivo        =utf8_decode($_POST["objetivo"]);	
		$resultado       =utf8_decode($_POST["resultado"]);	 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_NEGOCIACION_PROVEEDOR');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@PROVEEDOR', mb_strtoupper($proveedor, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GRUPO', mb_strtoupper($grupo, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@OBJETIVO', mb_strtoupper($objetivo, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADO', mb_strtoupper($resultado, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'10':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$sap	         =utf8_decode($_POST["sap"]);	
		$nit             =utf8_decode($_POST["nit"]);	
		$cliente         =utf8_decode($_POST["cliente"]);	
		$razon           =utf8_decode($_POST["razon"]);
		$depto           =utf8_decode($_POST["depto"]);
		$ciudad          =utf8_decode($_POST["ciudad"]);
		$razon           =utf8_decode($_POST["razon"]);
		$obj1            =utf8_decode($_POST["obj1"]);
		$resultado1      =utf8_decode($_POST["resultado1"]);
		$fecha1          =utf8_decode($_POST["fecha1"]);
		$obj2            =utf8_decode($_POST["obj2"]);
		$resultado2      =utf8_decode($_POST["resultado2"]);
		$fecha2          =utf8_decode($_POST["fecha2"]);
		$obj3            =utf8_decode($_POST["obj3"]);
		$resultado3      =utf8_decode($_POST["resultado3"]);
		$fecha3          =utf8_decode($_POST["fecha3"]);
		$obj4            =utf8_decode($_POST["obj4"]);
		$resultado4      =utf8_decode($_POST["resultado4"]);
		$fecha4          =utf8_decode($_POST["fecha4"]);
		 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_NEGOCIACION_CLIENTE');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@SAP', mb_strtoupper($sap, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@NIT', mb_strtoupper($nit, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIENTE', mb_strtoupper($cliente, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RAZON', mb_strtoupper($razon, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@DEPTO', mb_strtoupper($depto, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CIUDAD', mb_strtoupper($ciudad, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@OBJ1', mb_strtoupper($obj1, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADO1', mb_strtoupper($resultado1, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@FECHA1', mb_strtoupper($fecha1, "UTF-8"), SQLVARCHAR, false, false); 
				mssql_bind($sp, '@OBJ2', mb_strtoupper($obj2, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADO2', mb_strtoupper($resultado2, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@FECHA2', mb_strtoupper($fecha2, "UTF-8"), SQLVARCHAR, false, false); 
				mssql_bind($sp, '@OBJ3', mb_strtoupper($obj3, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADO3', mb_strtoupper($resultado3, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@FECHA3', mb_strtoupper($fecha3, "UTF-8"), SQLVARCHAR, false, false); 
				mssql_bind($sp, '@OBJ4', mb_strtoupper($obj4, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADO4', mb_strtoupper($resultado4, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@FECHA4', mb_strtoupper($fecha4, "UTF-8"), SQLVARCHAR, false, false); 
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'11':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$zona	         =utf8_decode($_POST["zona"]);	
		$logros          =utf8_decode($_POST["logros"]);	
		$clientes        =utf8_decode($_POST["clientes"]);	
		$situaciones     =utf8_decode($_POST["situaciones"]);	
		$competencia     =utf8_decode($_POST["competencia"]);
		$precios         =utf8_decode($_POST["precios"]);
		$compras         =utf8_decode($_POST["compras"]);
		$mercadeo        =utf8_decode($_POST["mercadeo"]);
		$cartera         =utf8_decode($_POST["cartera"]);
		$logistica       =utf8_decode($_POST["logistica"]);
		$vendedores      =utf8_decode($_POST["vendedores"]);
		$proveedores     =utf8_decode($_POST["proveedores"]); 
		 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_REPORTE_SEMANAL_NOVEDADES');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ZONA', mb_strtoupper($zona, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@LOGROS', mb_strtoupper($logros, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@SITUACIONES', mb_strtoupper($situaciones, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIENTES', mb_strtoupper($clientes, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@COMPETENCIA', mb_strtoupper($competencia, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PRECIOS', mb_strtoupper($precios, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@COMPRAS', mb_strtoupper($compras, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@MERCADEO', mb_strtoupper($mercadeo, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CARTERA', mb_strtoupper($cartera, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@LOGISTICA', mb_strtoupper($logistica, "UTF-8"), SQLVARCHAR, false, false); 
				mssql_bind($sp, '@VENDEDORES', mb_strtoupper($vendedores, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PROVEEDORES', mb_strtoupper($proveedores, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'12':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$zona	         =utf8_decode($_POST["zona"]);	
		$contactado      =utf8_decode($_POST["contactado"]);	
		$objetivos       =utf8_decode($_POST["objetivos"]);	
		$resultados      =utf8_decode($_POST["resultados"]);	 
		$compromisos     =utf8_decode($_POST["compromisos"]);	 
		 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_VELAR_CUMPLIMIENTO_PRESUPUESTO');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ZONA', mb_strtoupper($zona, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CONTACTADO', mb_strtoupper($contactado, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@OBJETIVOS', mb_strtoupper($objetivos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADOS', mb_strtoupper($resultados, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@COMPROMISOS', mb_strtoupper($compromisos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'13':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$zona	         =utf8_decode($_POST["zona"]);	
		$nombrezona	         =utf8_decode($_POST["nombrezona"]);	
		$vendedor        =utf8_decode($_POST["vendedor"]);	
		$Prom_1          =utf8_decode($_POST["Prom_1"]);	
		$Prom_2          =utf8_decode($_POST["Prom_2"]);	
		$Prom_3          =utf8_decode($_POST["Prom_3"]);	
		$Prom_4          =utf8_decode($_POST["Prom_4"]);	
		$Prom_5          =utf8_decode($_POST["Prom_5"]);	 
 		 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_SEGUIMIENTO_RUTAS_PRODUCTIVAS');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ZONA', mb_strtoupper($zona, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@NOMBREZONA', mb_strtoupper($nombrezona, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@VENDEDOR', mb_strtoupper($vendedor, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PROM_1', mb_strtoupper($Prom_1, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PROM_2', mb_strtoupper($Prom_2, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PROM_3', mb_strtoupper($Prom_3, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PROM_4', mb_strtoupper($Prom_4, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@PROM_5', mb_strtoupper($Prom_5, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'14':{
		 
		$id_unico	      =$_POST["id_unico"];	
		$id_upd	          =$_POST["id"];	
		$acciones	      =utf8_decode($_POST["acciones"]);	
		$genactividades   =utf8_decode($_POST["GenActividades"]);	
		$genfecha         =utf8_decode($_POST["GenFecha"]);	
		$genobjetivos     =utf8_decode($_POST["GenObjetivos"]);	
		$genresultados    =utf8_decode($_POST["GenResultados"]);	
		$gencompromisos   =utf8_decode($_POST["GenCompromisos"]);	
		$clicodigo        =utf8_decode($_POST["CliCodigo"]);	 
		$clinombre        =utf8_decode($_POST["CliNombre"]);	 
		$clitratamiento   =utf8_decode($_POST["CliTratamiento"]);	 
		$clipoblacion     =utf8_decode($_POST["CliPoblacion"]);	 
		$clizona          =utf8_decode($_POST["CliZona"]);	 
		$clifecha         =utf8_decode($_POST["CliFecha"]);	 
		$cliobjetivos     =utf8_decode($_POST["CliObjetivos"]);	 
		$cliresultados    =utf8_decode($_POST["CliResultados"]);	 
		$clicompromisos   =utf8_decode($_POST["CliCompromisos"]);	 
		$trandivision     =utf8_decode($_POST["TranDivision"]);	 
		$tranfecha        =utf8_decode($_POST["TranFecha"]);	 
		$tranobjetivos    =utf8_decode($_POST["TranObjetivos"]);	 
		$tranresultados   =utf8_decode($_POST["TranResultados"]);	 
		$trancompromisos  =utf8_decode($_POST["TranCompromisos"]); 
 		 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_DESARROLLO_VENTAS_PW');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ACCIONES', mb_strtoupper($acciones, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GENACTIVIDADES', mb_strtoupper($genactividades, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GENFECHA', mb_strtoupper($genfecha, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GENOBJETIVOS', mb_strtoupper($genobjetivos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GENRESULTADOS', mb_strtoupper($genresultados, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GENCOMPROMISOS', mb_strtoupper($gencompromisos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLICODIGO', mb_strtoupper($clicodigo, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLINOMBRE', mb_strtoupper($clinombre, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLITRATAMIENTO', mb_strtoupper($clitratamiento, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIPOBLACION', mb_strtoupper($clipoblacion, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIZONA', mb_strtoupper($clizona, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIFECHA', mb_strtoupper($clifecha, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIOBJETIVOS', mb_strtoupper($cliobjetivos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLIRESULTADOS', mb_strtoupper($cliresultados, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@CLICOMPROMISOS', mb_strtoupper($clicompromisos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@TRANDIVISION', mb_strtoupper($trandivision, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@TRANFECHA', mb_strtoupper($tranfecha, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@TRANOBJETIVOS', mb_strtoupper($tranobjetivos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@TRANRESULTADOS', mb_strtoupper($tranresultados, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@TRANCOMPROMISOS', mb_strtoupper($trancompromisos, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
 	 case'15':{
		 
		$id_unico	     =$_POST["id_unico"];	
		$id_upd	         =$_POST["id"];	
		$proveedor	     =utf8_decode($_POST["proveedor"]);	
		$grupo           =utf8_decode($_POST["grupo"]);	
		$objetivo        =utf8_decode($_POST["objetivo"]);	
		$resultado       =utf8_decode($_POST["resultado"]);	 
		$id  = 0;
		$sp  =  mssql_init('P_GESTION_NEGOCIACION_PROVEEDOR');
				mssql_bind($sp, '@ID_UNICO', mb_strtoupper($id_unico, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@ID_UPD', mb_strtoupper($id_upd, "UTF-8"), SQLINT4, false, false);	
				mssql_bind($sp, '@PROVEEDOR', mb_strtoupper($proveedor, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@GRUPO', mb_strtoupper($grupo, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@OBJETIVO', mb_strtoupper($objetivo, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@RESULTADO', mb_strtoupper($resultado, "UTF-8"), SQLVARCHAR, false, false);
				mssql_bind($sp, '@ID',$id, SQLINT4, true, false);				   
				mssql_execute($sp);
		 if($id > 0){echo $id; }else{echo 0;}
		 mssql_close();
 }break;
}
/*------------------------------------*/
 }break;
case'Info_gestion':{
	 $subcaso=$_POST["caso"];	
	 switch($subcaso){
 	 case'1':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_CAPACITAR_VENTAS
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'2':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_VISITA_EJECUTIVO
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'3':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_CUMPLIR_PROG_VISITA
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'4':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_REUNION_AREAS
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
			 			 
 	 case'5':{
		 $id_unico	=$_POST["id_unico"]; 
		 $id  = 0;
		 $sql  = "SELECT CONVERT(VARCHAR(2),MONTH(FECHA_GESTION)) AS MES, CONVERT(VARCHAR(4),YEAR(FECHA_GESTION)) AS ANO, OFICINA_VENTAS
				 	FROM T_PROG_COMERCIAL
                    WHERE ID = ".$id_unico;  
		 $res1= mssql_query($sql);
		 while($row = mssql_fetch_assoc($res1)){
			$anio     =  $row['ANO'];
			$mes      =  $row['MES'];
			$Oficina  =  $row['OFICINA_VENTAS'];
		 }
  		 if($Oficina=='0'){
			 if($_SESSION["ses_NumOrg"]==1000){
				 $Oficina="1100,1200";
			 }else{
				$Oficina="2100,2200";
			 }
		 } 
		
		  $sql=" SELECT 
		            TGP.Id_prog_comercial,
		            TGP.Id,
		            TGP.Fecha1,
		            TGP.Fecha2,
		            TGP.Fecha3,
		            TGP.Fecha4,
		            TGP.Objetivo_contacto1,
		            TGP.Objetivo_contacto2,
		            TGP.Objetivo_contacto3,
		            TGP.Objetivo_contacto4,
		            TGP.Resultado_contacto1,
		            TGP.Resultado_contacto2,
		            TGP.Resultado_contacto3,
		            TGP.Resultado_contacto4,
					----------------------cliente----------------------------
					isnull(t.bloqueo,0) as bloqueo,
					o.organizacion_ventas,
					o.oficina_ventas,
					t.codigo_sap as codigo_sap_cliente,
					t.nit,
					isnull(t.nombres,'na') as nombres,
					isnull(t.razon_comercial,'na') as razon_comercial,
					t.ciudad,
					t.departamento,
					----------------------vendedor---------------------------
					tv.codigo_sap as cod_sap_vendedor,
					uv.codigo_sap as cod_web_vendedor,
					isnull(tv.nombres,'na') as vendedor,
					case when isnull(tv.codigo_sap,0) <> isnull(uv.codigo_sap,0) then 'f' else 'v' end sinc_vend,
					--------------------televendedor-------------------------
					isnull(tt.nombres,'na') as televendedor,
					tt.codigo_sap as cod_sap_televendedor,
					ut.codigo_sap as cod_web_televendedor,
					case when isnull(tt.codigo_sap,0) <> isnull(ut.codigo_sap,0) then 'f' else 'v' end sinc_tele,
					---------------------presupuesto-------------------------
					isnull(p.valor_presupuesto,0) as valor_presupuesto,
					isnull(p.id,0) as id_presupuesto,
					--------------------cumplimiento-------------------------
					ejecutado = (select 
								  isnull(sum(f.p_neto),0) 
								 from v_facturacion f 
								 where 
								  f.codigo_sap = t.codigo_sap and 
								  f.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12','ZNC2','S1') and  
								  f.organizacion_ventas = o.organizacion_ventas and 
								  year(f.fecha)  = ".$anio." and
								  month(f.fecha) = ".$mes."),
					----------------historial de visitas----------------------
					vis_televendedor =isnull((select count(*) from t_visitas_vendedor pt where  
															   pt.id_usuario = ut.id and 
															   pt.codigo_sap_cli = t.codigo_sap and
															   year(pt.fecha_visita)  = ".$anio." and
															   month(pt.fecha_visita) = ".$mes."),0),
					vis_vendedor = isnull((select count(*) from t_visitas_vendedor pv where
													   pv.id_usuario = uv.id               and 
													   pv.codigo_sap_cli = t.codigo_sap    and
													   year(pv.fecha_visita)  = ".$anio." and
													   month(pv.fecha_visita) = ".$mes."),0), 
				
					-----------------promedio de ventas-----------------------
					prom_venta_3mes = round((select 
										isnull(sum(v.p_neto),0)/3
									   from v_facturacion v 
									   where 
										v.codigo_sap = t.codigo_sap and
										v.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12') and                 
										cast(v.fecha as date) between cast(dateadd(month,-3,getdate()) as date) and 
																	  cast(dateadd(month,-1,getdate()) as date) and
										v.organizacion_ventas = o.organizacion_ventas),0),
					prom_venta_6mes = round((select 
										isnull(sum(v.p_neto),0)/6
									   from v_facturacion v 
									   where 
										v.codigo_sap = t.codigo_sap and
										v.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12') and                 
										cast(v.fecha as date) between cast(dateadd(month,-6,getdate()) as date) and 
																	  cast(dateadd(month,-1,getdate()) as date) and
										v.organizacion_ventas = o.organizacion_ventas),0),
			   presupuesto_cartera =isnull((select sum(pc.valor_presupuesto) 
                                  from t_presupuesto_cartera pc where 
                                                     pc.mes=".$mes." and 
                                                     pc.anio=".$anio." and pc.CODIGO_SAP_CLIENTE=t.CODIGO_SAP
													  and pc.CODIGO_SAP_VENDEDOR=tv.CODIGO_SAP 
													 ),0),
				recaudo=isnull((
								 SELECT 
								 (SUM(R.VALOR)*-1) AS VALOR
								 FROM V_REACUDO R
								 WHERE
									 R.CLASE = 'DZ'    
								 AND R.CODIGO_SAP = t.codigo_Sap
								 AND R.COD_VENDEDOR=tv.codigo_sap
								 AND MONTH(R.FECHA_DOCUMENTO)=".$mes." AND YEAR(R.FECHA_DOCUMENTO)=".$anio."  
					  ),0)						
				from t_terceros t 
				INNER JOIN T_GESTION_RELACION_PARETOS TGP ON (TGP.Codigo_sap=t.codigo_sap)
				inner join t_terceros_organizacion o on o.codigo_sap  = t.codigo_sap and o.canal_distribucion=10
				--presupuesto
				left  join t_presupuesto p on p.codigo_sap_cliente = o.codigo_sap and 
											  p.codigo_sap_vendedor = o.codigo_vendedor and
											  p.mes  = ".$mes." and 
											  p.anio = ".$anio."
				--vendedor
				left  join t_terceros tv on tv.codigo_sap = o.codigo_vendedor 
				left  join t_usuarios uv on uv.codigo_sap = tv.codigo_sap and uv.roles_id=14
				--televendedor
				left  join t_terceros tt on tt.codigo_sap = o.codigo_televendedor
				left  join t_usuarios ut on ut.codigo_sap = tt.codigo_sap and ut.roles_id=12
				where      ";
		if($Oficina==1000 || $Oficina==2000){
			$sql.="	o.organizacion_ventas ='".$Oficina."'"; 
		}else{
			$sql.="	o.oficina_ventas in(".$Oficina.")"; 
		}
		$sql.=" and   o.codigo_vendedor in( select t.codigo_sap
									  from t_usuarios u
									  inner join t_terceros t on(t.codigo_sap = u.codigo_sap)
									  where u.id_dpto=3 and u.estado='A' ";
									  if($Oficina==1000 || $Oficina==2000){
										  $sql.=" and u.organizacion_venta='".$Oficina."' "; 
									  }else{
										  $sql.=" and u.oficina_ventas in(".$Oficina.")  " ;
									  } 
							  $sql.=") and TGP.Id_prog_comercial=".$id_unico;
		$res_sp= mssql_query($sql);
		$datos  = array();
		$t_total_pre=0;
		$t_total_eje=0;
		$t_total_t  =0;
		$t_total_v  =0;
		$total_trimestre  =0;
      while($row = mssql_fetch_assoc($res_sp)){
		  
		$datos[] = array(   'n_filas'            =>0,
		                    'Id_prog_comercial' =>$row['Id_prog_comercial'],
		                    'Id' =>$row['Id'],
		                    'Codigo_sap' =>$row['codigo_sap_cliente'],
							'Nit'                =>$row['nit'],
							'Nombre_cliente'            =>utf8_encode($row['nombres']),
							'Razon_social'    =>utf8_encode($row['razon_comercial']),
							'Ciudad'             =>utf8_encode($row['ciudad']),
							'Departamento'       =>utf8_encode($row['departamento']),
							'organizacion_ventas'=>$row['organizacion_ventas'],
							'id_presupuesto'     =>$row['id_presupuesto'],
							'Proyectado'  =>$row['valor_presupuesto'],
							'total_reg'          =>0,
							'T_prog'   =>$row['vis_televendedor'],
							'V_prog'       =>$row['vis_vendedor'],
							'Vendedor'           =>utf8_encode($row['vendedor']),
							'Televendedor'       =>utf8_encode($row['televendedor']),
							'Ejecutado'          =>$row['ejecutado'],
							't_total_pre'        =>0,
							't_total_eje'        =>0,
							't_total_t'          =>0,
							't_total_v'          =>0,
							'Oficina'     =>$row['oficina_ventas'],
							'Promedio_venta3'    =>($row['prom_venta_3mes']),
							'Promedio_mes6'    =>($row['prom_venta_6mes']),
							'Presupuesto_cartera'=>$row['presupuesto_cartera'],
							'Recaudo'            =>$row['recaudo'],
							'Fecha1'            =>$row['Fecha1'],
							'Fecha2'            =>$row['Fecha2'],
							'Fecha3'            =>$row['Fecha3'],
							'Fecha4'            =>$row['Fecha4'],
							'Objetivo_contacto1'            =>$row['Objetivo_contacto1'],
							'Objetivo_contacto2'            =>$row['Objetivo_contacto2'],
							'Objetivo_contacto3'            =>$row['Objetivo_contacto3'],
							'Objetivo_contacto4'            =>$row['Objetivo_contacto4'],
							'Resultado_contacto1'            =>$row['Resultado_contacto1'],
							'Resultado_contacto2'            =>$row['Resultado_contacto2'],
							'Resultado_contacto3'            =>$row['Resultado_contacto3'],
							'Resultado_contacto4'            =>$row['Resultado_contacto4']
		               );
			
		}

  echo json_encode($datos);
   mssql_close();
		 
		  
 }break;
 	 case'6':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_PQRS
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'7':{

		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_ENCUESTA_EJECUTIVO
                    WHERE Id = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'8':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_PRODUCTOS_MERCADOS
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'9':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_NEGOCIACION_PROVEEDOR
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'10':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_NEGOCIACION_CLIENTE
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'11':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_REPORTE_SEMANAL_NOVEDADES
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'12':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_VELAR_CUMPLIMIENTO_PRESUPUESTO
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'13':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_SEGUIMIENTO_RUTAS_PRODUCTIVAS
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'14':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_DESARROLLO_VENTAS_PW
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'15':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id  = 0;
		$sql  = "SELECT * 
				 	FROM T_GESTION_NEGOCIACION_PROVEEDOR
                    WHERE Id_prog_comercial = ".$id_unico;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
	 }
} break;
case'Reporte':{
	 $subcaso=$_POST["caso"];	
	 switch($subcaso){
 	 case'1':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		  $sql  = "  SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS),
                           P.TIPO,
                           FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
                           FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG,
                           TG.Nombre_asistentes,
                           TG.Objetivo,
                           TG.Realiza,
                           TG.Resultado,
                           P.ESTADO
                    FROM T_PROG_COMERCIAL p
                         INNER JOIN T_GESTION_CAPACITAR_VENTAS tg ON (p.ID =
                           tg.Id_prog_comercial)
                         INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
				    WHERE ROL in (21,13) ".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'2':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		   $sql  = "  SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
                           P.TIPO,
                           FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
                           FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG,
                            tv.Seguimiento,
                           P.ESTADO
                    FROM T_PROG_COMERCIAL p
                         INNER JOIN T_GESTION_VISITA_EJECUTIVO tv ON (p.ID =
                           tv.Id_prog_comercial)
                         INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
				    WHERE ROL in (21,13)  ".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'3':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		   $sql  = "  SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
							P.TIPO,
                            FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
                            FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG,
							tg.Zona,
							tg.Cantidad,
							tg.Objetivos,
							tg.Resultados,
							tg.Comentarios,
							tg.Compromisos,
							tg.Subgestion,
							FORMAT (tg.Fecha_act, 'dd-MMM-yy') as Fecha_act,
							FORMAT (tg.Fecha_ult, 'dd-MMM-yy') as Fecha_ult,
							te.p1,
							te.p2,
							te.p3,
							te.p4,
							te.p5,
							te.p6,
							te.p7,
							te.p8,
							te.p9,
							te.p10,
							te.p11,
							te.p12,
							te.p13,
							te.p14,
							te.p15,
							te.p16,
							te.p17,
							te.p18,
							te.p19,
							te.Vendedor,
							p.CALIFICADO,
							isnull(te.retroalimentacion,0) as retroalimentacion,
							isnull(te.calificacion,0) as calificacion,
							te.fecha_retroalimentacion,
							te.comentario
					 FROM T_PROG_COMERCIAL p
						  LEFT JOIN T_GESTION_CUMPLIR_PROG_VISITA tg ON (p.ID = tg.Id_prog_comercial
							)
						  LEFT JOIN T_GESTION_ENCUESTA_EJECUTIVO TE ON (tg.Id = TE.Id
							)
						  INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
					 WHERE ROL in (21,13,1)  ".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'4':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		   $sql  = "  SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
							P.TIPO,
							FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
                            FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
							tg.Area,
							tg.Objetivos,
							tg.Resultados,
							tg.Compromisos, 
							p.ESTADO
					 FROM T_PROG_COMERCIAL p
						  LEFT JOIN T_GESTION_REUNION_AREAS tg ON (p.ID = tg.Id_prog_comercial
							) 
						  INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
					 WHERE funcion=4 AND ROL in (21,13)  ".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;
 	 case'5':{
		 $id_unico	= '';
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 
		 
		 
		 $filtro=''; 
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0; 
		  $sql  = "SELECT ID,CONVERT(VARCHAR(2),MONTH(FECHA_GESTION)) AS MES, CONVERT(VARCHAR(4),YEAR(FECHA_GESTION)) AS ANO, OFICINA_VENTAS
				 	FROM T_PROG_COMERCIAL
                    WHERE funcion=5 and ROL in (21,13)  ".$filtro;  ;  
		 $res1= mssql_query($sql);
		 $conteo=0;
		 while($row = mssql_fetch_assoc($res1)){
			$id_unico     =  $row['ID'] ;
			$anio     =  $row['ANO'];
			$mes      =  $row['MES'];
			$Oficina  =  $row['OFICINA_VENTAS'];
		    $conteo++;
			/**/ 
			 $sql=" SELECT 
		            TGP.Id_prog_comercial,
		            TGP.Id,
		            TGP.Fecha1,
		            TGP.Fecha2,
		            TGP.Fecha3,
		            TGP.Fecha4,
		            TGP.Objetivo_contacto1,
		            TGP.Objetivo_contacto2,
		            TGP.Objetivo_contacto3,
		            TGP.Objetivo_contacto4,
		            TGP.Resultado_contacto1,
		            TGP.Resultado_contacto2,
		            TGP.Resultado_contacto3,
		            TGP.Resultado_contacto4,
					----------------------cliente----------------------------
					isnull(t.bloqueo,0) as bloqueo,
					o.organizacion_ventas,
					o.oficina_ventas,
					t.codigo_sap as codigo_sap_cliente,
					t.nit,
					isnull(t.nombres,'na') as nombres,
					isnull(t.razon_comercial,'na') as razon_comercial,
					t.ciudad,
					t.departamento,
					----------------------vendedor---------------------------
					tv.codigo_sap as cod_sap_vendedor,
					uv.codigo_sap as cod_web_vendedor,
					isnull(tv.nombres,'na') as vendedor,
					case when isnull(tv.codigo_sap,0) <> isnull(uv.codigo_sap,0) then 'f' else 'v' end sinc_vend,
					--------------------televendedor-------------------------
					isnull(tt.nombres,'na') as televendedor,
					tt.codigo_sap as cod_sap_televendedor,
					ut.codigo_sap as cod_web_televendedor,
					case when isnull(tt.codigo_sap,0) <> isnull(ut.codigo_sap,0) then 'f' else 'v' end sinc_tele,
					---------------------presupuesto-------------------------
					isnull(p.valor_presupuesto,0) as valor_presupuesto,
					isnull(p.id,0) as id_presupuesto,
					--------------------cumplimiento-------------------------
					ejecutado = (select 
								  isnull(sum(f.p_neto),0) 
								 from v_facturacion f 
								 where 
								  f.codigo_sap = t.codigo_sap and 
								  f.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12','ZNC2','S1') and  
								  f.organizacion_ventas = o.organizacion_ventas and 
								  year(f.fecha)  = ".$anio." and
								  month(f.fecha) = ".$mes."),
					----------------historial de visitas----------------------
					vis_televendedor =isnull((select count(*) from t_visitas_vendedor pt where  
															   pt.id_usuario = ut.id and 
															   pt.codigo_sap_cli = t.codigo_sap and
															   year(pt.fecha_visita)  = ".$anio." and
															   month(pt.fecha_visita) = ".$mes."),0),
					vis_vendedor = isnull((select count(*) from t_visitas_vendedor pv where
													   pv.id_usuario = uv.id               and 
													   pv.codigo_sap_cli = t.codigo_sap    and
													   year(pv.fecha_visita)  = ".$anio." and
													   month(pv.fecha_visita) = ".$mes."),0), 
				
					-----------------promedio de ventas-----------------------
					prom_venta_3mes = round((select 
										isnull(sum(v.p_neto),0)/3
									   from v_facturacion v 
									   where 
										v.codigo_sap = t.codigo_sap and
										v.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12') and                 
										cast(v.fecha as date) between cast(dateadd(month,-3,getdate()) as date) and 
																	  cast(dateadd(month,-1,getdate()) as date) and
										v.organizacion_ventas = o.organizacion_ventas),0),
					prom_venta_6mes = round((select 
										isnull(sum(v.p_neto),0)/6
									   from v_facturacion v 
									   where 
										v.codigo_sap = t.codigo_sap and
										v.tipo_factura in('zf01','zf03','zf05','zf07','zf09','zf10','zf11','zf12') and                 
										cast(v.fecha as date) between cast(dateadd(month,-6,getdate()) as date) and 
																	  cast(dateadd(month,-1,getdate()) as date) and
										v.organizacion_ventas = o.organizacion_ventas),0),
			   presupuesto_cartera =isnull((select sum(pc.valor_presupuesto) 
                                  from t_presupuesto_cartera pc where 
                                                     pc.mes=".$mes." and 
                                                     pc.anio=".$anio." and pc.CODIGO_SAP_CLIENTE=t.CODIGO_SAP
													  and pc.CODIGO_SAP_VENDEDOR=tv.CODIGO_SAP 
													 ),0),
				recaudo=isnull((
								 SELECT 
								 (SUM(R.VALOR)*-1) AS VALOR
								 FROM V_REACUDO R
								 WHERE
									 R.CLASE = 'DZ'    
								 AND R.CODIGO_SAP = t.codigo_Sap
								 AND R.COD_VENDEDOR=tv.codigo_sap
								 AND MONTH(R.FECHA_DOCUMENTO)=".$mes." AND YEAR(R.FECHA_DOCUMENTO)=".$anio."  
					  ),0)		,CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
							tpc.TIPO,
							FORMAT (tpc.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
                            FORMAT (tpc.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG			
				from t_terceros t 
				INNER JOIN T_GESTION_RELACION_PARETOS TGP ON (TGP.Codigo_sap=t.codigo_sap)
					INNER JOIN  T_PROG_COMERCIAL tpc  ON (tpc.ID = TGP.Id_prog_comercial)
					INNER JOIN T_USUARIOS U ON (U.ID = tpc.ID_USUARIO)
				inner join t_terceros_organizacion o on o.codigo_sap  = t.codigo_sap and o.canal_distribucion=10
				--presupuesto
				left  join t_presupuesto p on p.codigo_sap_cliente = o.codigo_sap and 
											  p.codigo_sap_vendedor = o.codigo_vendedor and
											  p.mes  = ".$mes." and 
											  p.anio = ".$anio."
				--vendedor
				left  join t_terceros tv on tv.codigo_sap = o.codigo_vendedor 
				left  join t_usuarios uv on uv.codigo_sap = tv.codigo_sap and uv.roles_id=14
				--televendedor
				left  join t_terceros tt on tt.codigo_sap = o.codigo_televendedor
				left  join t_usuarios ut on ut.codigo_sap = tt.codigo_sap and ut.roles_id=12
			
				where      ";
		if($Oficina==1000 || $Oficina==2000){
			$sql.="	o.organizacion_ventas ='".$Oficina."'"; 
		}else{
			$sql.="	o.oficina_ventas in(".$Oficina.")"; 
		}
		$sql.=" and   o.codigo_vendedor in( select t.codigo_sap
									  from t_usuarios u
									  inner join t_terceros t on(t.codigo_sap = u.codigo_sap)
									  where u.id_dpto=3 and u.estado='A' ";
									  if($Oficina==1000 || $Oficina==2000){
										  $sql.=" and u.organizacion_venta='".$Oficina."' "; 
									  }else{
										  $sql.=" and u.oficina_ventas in(".$Oficina.")  " ;
									  } 
							 $sql.=") and TPC.ROL in (21,13) and TGP.Id_prog_comercial=".$id_unico;
		$sql;
		$res_sp= mssql_query($sql);
		$datos  = array();
		$t_total_pre=0;
		$t_total_eje=0;
		$t_total_t  =0;
		$t_total_v  =0;
		$total_trimestre  =0;
			 /*EJECUTO*/
			    while($row = mssql_fetch_assoc($res_sp)){ 
		$datos2[] = array(   'n_filas'            =>0,
		                    'Id_prog_comercial' =>$row['Id_prog_comercial'],
		                    'Id' =>$row['Id'],
		                    'Codigo_sap' =>$row['codigo_sap_cliente'],
							'Nit'                =>$row['nit'],
							'Nombre_cliente'            =>utf8_encode($row['nombres']),
							'Razon_social'    =>utf8_encode($row['razon_comercial']),
							'Ciudad'             =>utf8_encode($row['ciudad']),
							'Departamento'       =>utf8_encode($row['departamento']),
							'organizacion_ventas'=>$row['organizacion_ventas'],
							'id_presupuesto'     =>$row['id_presupuesto'],
							'Proyectado'  =>$row['valor_presupuesto'],
							'total_reg'          =>0,
							'T_prog'   =>$row['vis_televendedor'],
							'V_prog'       =>$row['vis_vendedor'],
							'Vendedor'           =>utf8_encode($row['vendedor']),
							'Televendedor'       =>utf8_encode($row['televendedor']),
							'Ejecutado'          =>$row['ejecutado'],
							't_total_pre'        =>0,
							't_total_eje'        =>0,
							't_total_t'          =>0,
							't_total_v'          =>0,
							'Oficina'     =>$row['oficina_ventas'],
							'nombres'    =>  utf8_decode($row['nombres']),
							'Promedio_venta3'    =>($row['prom_venta_3mes']),
							'Promedio_mes6'    =>($row['prom_venta_6mes']),
							'Presupuesto_cartera'=>$row['presupuesto_cartera'],
							'Recaudo'            =>$row['recaudo'],
							'Fecha1'            =>$row['Fecha1'],
							'Fecha2'            =>$row['Fecha2'],
							'Fecha3'            =>$row['Fecha3'],
							'FECHA_GESTION'            =>$row['FECHA_GESTION'],
							'TIPO'            =>$row['TIPO'],
							'FECHA_PROG'            =>$row['FECHA_PROG'],
							'Fecha4'            =>$row['Fecha4'],
							'Objetivo_contacto1'            =>$row['Objetivo_contacto1'],
							'Objetivo_contacto2'            =>$row['Objetivo_contacto2'],
							'Objetivo_contacto3'            =>$row['Objetivo_contacto3'],
							'Objetivo_contacto4'            =>$row['Objetivo_contacto4'],
							'Resultado_contacto1'            =>$row['Resultado_contacto1'],
							'Resultado_contacto2'            =>$row['Resultado_contacto2'],
							'Resultado_contacto3'            =>$row['Resultado_contacto3'],
							'Resultado_contacto4'            =>$row['Resultado_contacto4']
		               );
			
		}
 			 
			 
		 }
  		
		
		  
		 
   echo json_encode($datos2);
   mssql_close();
		 
		  
 }break;
 	 case'6':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = " SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
							P.Recibida,
							P.Comentarios,
							P.Solucion,
							P.Area_influenciada,
							FORMAT (P.Fecha_fin, 'dd-MMM-yy') as FECHA_GESTION 
					 FROM T_GESTION_RELACION_PARETOS p 
						  INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
					 WHERE funcion=6 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break; 
 	 case'8':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = " SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
						P.TIPO,
						FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
						FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
						FORMAT (tg.Fecha, 'dd-MMM-yy') as FECHA, 
						tg.Analisis,
						tg.Producto,
						tg.Responsables,
						tg.Acciones,
						p.ESTADO,p.ID
				 FROM T_PROG_COMERCIAL p
					  LEFT JOIN T_GESTION_PRODUCTOS_MERCADOS tg ON (p.ID = tg.Id_prog_comercial
						) 
					  INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
				 WHERE funcion = 8 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;  
 	 case'9':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = " SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
						P.TIPO,
						FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
						FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
						tg.Proveedor,
						tg.Grupo,
						tg.Objetivo,
						tg.Resultado,
						p.ESTADO,p.ID
				 FROM T_PROG_COMERCIAL p
					  LEFT JOIN T_GESTION_NEGOCIACION_PROVEEDOR tg ON (p.ID = tg.Id_prog_comercial
						) 
					  INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
				 WHERE funcion = 9 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;  
 	 case'10':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = "SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
					  P.TIPO,
					  FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
					  FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
					  tg.*,
					  p.ESTADO,p.ID
			   FROM T_PROG_COMERCIAL p
					LEFT JOIN T_GESTION_NEGOCIACION_CLIENTE tg ON (p.ID = tg.Id_prog_comercial
					  ) 
					INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
			   WHERE funcion = 10 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;  
 	 case'11':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = "SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
					  P.TIPO,
					  FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
					  FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
					  tg.*,
					  p.ESTADO,p.ID,
					  tg.Id_prog_comercial,	
					  tg.Id,
					  tg.Zona,	
					  tg.Logros,
					  tg.Situaciones,	
					  tg.Competencia,	
					  tg.Precios,	
					  tg.Compras,	
					  tg.Mercadeo,	
					  tg.Cartera,	
					  tg.Logistica,	
					  tg.Vendedores,	
					  tg.Proveedores,	
					  tg.Clientes,	
					  tg.Fecha_realizacion
			   FROM T_PROG_COMERCIAL p 
					LEFT JOIN T_GESTION_REPORTE_SEMANAL_NOVEDADES tg ON (p.ID = tg.Id_prog_comercial
					  ) 
					INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
			   WHERE funcion = 11 AND ROL=13".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 }break;   
 	 case'12':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = "SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
					  P.TIPO,
					  FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
					  FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
					  tg.*,
					  p.ESTADO,p.ID
			   FROM T_PROG_COMERCIAL p
					LEFT JOIN T_GESTION_VELAR_CUMPLIMIENTO_PRESUPUESTO tg ON (p.ID = tg.Id_prog_comercial
					  ) 
					INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
			   WHERE funcion = 12 AND ROL=13".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();
 }break;
 	 case'13':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = "SELECT CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
					  P.TIPO,
					  FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
					  FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
					  tg.*,
					  p.ESTADO,p.ID
			   FROM T_PROG_COMERCIAL p
					LEFT JOIN T_GESTION_SEGUIMIENTO_RUTAS_PRODUCTIVAS tg ON (p.ID = tg.Id_prog_comercial
					  ) 
					INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
			   WHERE funcion = 13 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();
 }break;
 	 case'14':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = "SELECT 
		 								  CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
					  P.TIPO,
					  FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
					  FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
					  tg.*,
					  p.ESTADO,p.ID
			   FROM T_PROG_COMERCIAL p
					LEFT JOIN T_GESTION_DESARROLLO_VENTAS_PW tg ON (p.ID = tg.Id_prog_comercial
					  ) 
					INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
			   WHERE funcion = 14 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();
 }break;  
 	 case'15':{
		$id_unico	=$_POST["vendedor"]; 
		$fechai	 	=$_POST["fechai"]; 
		$fechaf	 	=$_POST["fechaf"];
		 $filtro='';
		 if($id_unico!=0){
			 $filtro.="AND P.ID_USUARIO = ".$id_unico;
		 }
		 if($id_unico==''){
			 $filtro.="AND P.ID_USUARIO = P.ID_USUARIO " ;
		 }
		 if($fechai!='' && $fechaf!=''  ){
			 $filtro.="AND CAST(P.FECHA_GESTION AS DATE) BETWEEN  '".$fechai."'  AND '".$fechaf."' " ;
		 } 
 		$id  = 0;
		$sql  = "SELECT 
		 		  CONCAT(U.NOMBRES, ' ', U.APELLIDOS) as nombres,
					  P.TIPO,
					  FORMAT (P.FECHA_GESTION, 'dd-MMM-yy') as FECHA_GESTION,
					  FORMAT (P.FECHA_PROG, 'dd-MMM-yy HH:mm') as FECHA_PROG, 
					  tg.*,
					  p.ESTADO,p.ID
			   FROM T_PROG_COMERCIAL p
					LEFT JOIN T_GESTION_NEGOCIACION_PROVEEDOR tg ON (p.ID = tg.Id_prog_comercial
					  ) 
					INNER JOIN T_USUARIOS U ON (U.ID = P.ID_USUARIO)
			   WHERE funcion = 15 AND ROL in (21,13)".$filtro;  
		echo json_encode(GenerarArray($sql,""));
	    mssql_close();
 }break;  
	 }
} break;
 

 case 'Eliminar_subgestion':{
	 $$id_unico=$_POST["id_unico"];	
	 $id_det=$_POST["id_det"];	
	 $subcaso=$_POST["caso"];	
	 switch($subcaso){
 	 case'3':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_CUMPLIR_PROG_VISITA  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'5':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_RELACION_PARETOS  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'6':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_PQRS  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'4':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_REUNION_AREAS  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'8':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_PRODUCTOS_MERCADOS  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'9':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_NEGOCIACION_PROVEEDOR  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'10':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_NEGOCIACION_CLIENTE  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'11':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_REPORTE_SEMANAL_NOVEDADES  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'12':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_VELAR_CUMPLIMIENTO_PRESUPUESTO  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'13':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_SEGUIMIENTO_RUTAS_PRODUCTIVAS  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
 	 case'14':{
 
		$id_unico	=$_POST["id_unico"]; 
		$id_det  	=$_POST["id_det"]; 
		$id  = 0;
		$sql  = "DELETE FROM T_GESTION_DESARROLLO_VENTAS_PW  
                    WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
		mssql_query($sql);
	    mssql_close();	
 }break;
			 case'15':{

				$id_unico	=$_POST["id_unico"]; 
				$id_det  	=$_POST["id_det"]; 
				$id  = 0;
				$sql  = "DELETE FROM T_GESTION_NEGOCIACION_PROVEEDOR  
							WHERE Id_prog_comercial = ".$id_unico." and  Id = ".$id_det;  
				mssql_query($sql);
				mssql_close();	
		 }break;
	 }
 }break;
	case "cargarZonas_ventas":
		
		$oficina =$_SESSION["ses_OfcVentas"];
		$zona= substr($oficina,0,2);
		
		$sql="SELECT 
		zona_ventas,zona_descripcion
		from t_zonas_ventas 
		where zona_ventas like '".$zona."%'
		order by zona_descripcion";
		$exe=mssql_query($sql);
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			$datos[]=array(
				'zona_ventas'		=>trim($r["zona_ventas"]),
				'zona_descripcion'	=>utf8_encode($r["zona_descripcion"])
			);
		}//foreach
		
		echo  json_encode($datos);
		
	break;	
	case "VendedoresZonas":
		$zona		=$_POST["zona"];
		$oficina 	=$_SESSION["ses_OfcVentas"];
		
		$codigo ='codigo_televendedor';
		if(isset($_POST["tipo"])){
			if($_POST["tipo"]==1){
				$codigo ='codigo_vendedor';
			}
		}
		
		$sql="select distinct 
				t.NOMBRES as  vendedor
				from t_terceros_organizacion o
			inner join t_terceros t on t.codigo_sap=o.".$codigo." 
			inner join t_usuarios u on u.codigo_sap=t.codigo_sap
			where O.zona_ventas ='".$zona."' and o.oficina_Ventas ='".$oficina."' and u.estado='A'";

		$exe=mssql_query($sql);
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			$datos[]=array(
				'vendedor'=>$r["vendedor"]
			);
		}
		
		echo  json_encode($datos);
		
	break;
	case "enviarEmail":
	
		$codigo ='codigo_televendedor';
		if(isset($_POST["tipo"])){
			if($_POST["tipo"]==1){
				$codigo ='codigo_vendedor';
			}
		}
		
		if(count($_POST["ids_gestionados"])>0){
			
			foreach($_POST["ids_gestionados"] as $id){
				
				$sql="select
					   email=(
							select top 1
							 u.email
							from t_terceros_organizacion o 
							inner join t_terceros t on t.codigo_sap =o.".$codigo."
							inner join t_usuarios u on u.codigo_sap = t.codigo_sap
							where o.zona_ventas=g.Zona
						),
					   g.* ,
					   e.*
					  from T_GESTION_ENCUESTA_EJECUTIVO e
					  inner join T_GESTION_CUMPLIR_PROG_VISITA g on g.Id_prog_comercial=e.Id_prog_comercial
					  where e.id=$id and g.Subgestion=1";
				$exe=mssql_query($sql);
				
				$body=procesarEmail($exe,$codigo,$id);
	
			}
		}
		
	break;
	case "U_GES":
		
		$id			  =$_POST["id"];
		$calificacion =$_POST["calificacion"];
		$comentario 	  =$_POST["comentario"];
		
		$sql= mssql_query("update T_GESTION_ENCUESTA_EJECUTIVO set retroalimentacion=1 , calificacion =".$calificacion.",comentario='".$comentario."',fecha_retroalimentacion =getdate() where id=".$id);
		
		if($sql){
			echo  json_encode(
				array(
					'ok'=>true,
					'mensaje'=>'se actualizo correctamente'
				)
			);
		}else{
			echo  json_encode(
				array(
					'ok'=>false,
					'mensaje'=>'error al actualizar'
				)
			);	
		}
		
	break;
	case "V_RETRO":
		
		$id =$_POST["id"];
		$sql=GenerarArray("select isnull(retroalimentacion,0) as retro from T_GESTION_ENCUESTA_EJECUTIVO where id=".$id,"");
		$retro =$sql[0]["retro"];
		
		if(count($sql)==0){
			echo json_encode(array(
				'ok'=>false,
				'retro'=>$retro,
				'mensaje'=>'No se encontro el registro'
			));	
			return ;
		}
		if($retro==1){
			echo json_encode(array(
				'ok'=>true,
				'retro'=>$retro
			));
		}else{
			echo json_encode(array(
				'ok'=>true,
				'retro'=>$retro
			));		
		}
		
		
	break;

}


 /*
session_id(1); 
session_start(); 
 $referer = $_SERVER['HTTP_REFERER']; $referer = parse_url($referer); if($referer['host'] != "yoursite.com" || $referer['host'] != "www.yoursite.com") { session_destroy(); } 


*/



?>