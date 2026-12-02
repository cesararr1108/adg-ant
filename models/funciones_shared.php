<?php


function EmailHumana($color_banner,
					 $color_letra,
					 $text_sol,
					 $logo,
					 $empleado,
					 $tipo,
					 $concepto,
					 $asunto,
					 $fecha_ini,
					 $fecha_fin,
					 $justi,
					 $nota,
					 $dpto, 
					 $ciudad
					 
					 ){
$html='
<!DOCTYPE html>
<html>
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
	<body>
	   
		
		<div style="padding: 5px; margin: 10px; background-color:'.$color_banner.'; font-family: \'Gill Sans\', \'Gill Sans MT\', \'Myriad Pro\', \'DejaVu Sans Condensed\', Helvetica, Arial, \'sans-serif\'; color:'.$color_letra.';
					border-radius: 12px 12px 12px 12px;
					-moz-border-radius: 12px 12px 12px 12px;
					-webkit-border-radius: 12px 12px 12px 12px;
					border: 0px solid #000000;
					">
			<table width="90%" border="0" cellpadding="0" cellspacing="0" align="center" style="color:'.$color_letra.'">
			   <tr>
				<td align="left"><h1>ADG HUMANA</h1></td>
				<td align="right"><small>'.date("d/m/y H:m").'</small></td>
			   </tr>
				<tr>
				
					<td>
						<h3>'.$text_sol.'</h3>
					</td>
					
					<td align="right">
					   <img  src="https://www.pwmultiroma.com/adg/resources/images/grupo.png" width="80" height="60">
					</td>
				</tr>
			</table>
		
		</div>
		
		      <center><img width="210" height="52" src="https://www.pwmultiroma.com/adg/resources/images/'.$logo.'.jpg"  ></center>
		   <hr width="100%" style="border: 1px #E1E1E1 solid;">
		   <table class="" border="0" width="90%" align="center" cellpadding="8" cellspacing="0"
				  style="font-family: \'Gill Sans\', \'Gill Sans MT\', \'Myriad Pro\', \'DejaVu Sans Condensed\', Helvetica, Arial, \'sans-serif\';
						 border: 1px solid #97D3F9;
						 border-radius: 12px 12px 12px 12px;
						-moz-border-radius: 12px 12px 12px 12px;
						-webkit-border-radius: 12px 12px 12px 12px;
						border: 0px solid #000000;"
				  >
		      <tr>
			    <thead>
					<th colspan="2"  align="center" style="background-color:'.$color_banner.';" ><b>DETALLES</b></th>  
				</thead> 
			  </tr>
			   <tr>
			       <td>Empleado</td>
				   <td align="right">'.$empleado.'</td>
			   </tr>
			   <tr>
			       <td>Tipo</td>
				   <td align="right">'.$tipo.'</td>
			   </tr>
			   <tr>
			       <td>Concepto</td>
				   <td align="right">'.$concepto.'</td>
			   </tr>
			   <tr>
			       <td>Asunto</td>
				   <td align="right">'.$asunto.'</td>
			   </tr>
			   <tr>
			       <td>Dpto</td>
				   <td align="right">'.$dpto.'</td>
			   </tr>
			   <tr>
			       <td>Ciudad</td>
				   <td align="right">'.$ciudad.'</td>
			   </tr>
			   <tr>
			       <td>Fecha salida</td>
				   <td align="right">'.$fecha_ini.'</td>
			   </tr>
			   <tr>
			       <td>Fecha Regreso</td>
				   <td align="right">'.$fecha_fin.'</td>
			   </tr>
			   <tr>
			     <td colspan="2" align="center">
				    <span>
					    '.$justi.'
					 </span>
				 </td>
			   </tr>
			   <tr>
			      <td colspan="2" align="center">
				   <hr>
				  </td>
			   </tr>
			   <tr>
			     <td colspan="2" align="center">
				    <b>
					    '.$nota.'
					 </b>
				 </td>
			   </tr>
			   <tr>
			     <td align="center" colspan="2">
				 <center><a
				 style="padding:5px;border:1px solid #0A7287;"
				 href="https://www.pwmultiroma.com/adg/views/Contenido.php?mod=10">Ir a ADG</a>
				 </center>
				 </td>
			   </tr>
		   </table>
	</body>

</html>';
	return $html;
}

function GetEmail($id_usr,$oficina,$estado,$no_dependecias){
   //	echo $id_usr.'   '.$oficina.'   '.$estado;
	$correos='';
	
	if($no_dependecias>0){//la solicitud no pasa por el jefe inmediato
		
		$sol_no_dp='SELECT
						ISNULL(U.EMAIL,0) AS correo
						FROM T_HUM_JEFES J
						LEFT JOIN  T_USUARIOS U ON U.ID=J.USUARIO_ID
						INNER JOIN  T_ROLES   R ON R.ID=U.ROLES_ID 
						WHERE  R.ID='.$no_dependecias;
	    $Query = mssql_query($sol_no_dp);
		while($row = mssql_fetch_assoc($Query)){
					$correos.=$row['correo'];
		 }
	}
	
	switch($estado){
			
		case "P":
				//SOLICITANTE , JEFE DE AREA
				
			    //email del solicitante
				$sql='
						SELECT
						S.EMAIL as email_sol,
						UJ.EMAIL as email_jefe
						FROM T_HUM_JEFES J
						INNER JOIN T_HUM_DEPENDENCIAS D ON D.ID_HUM_JEFES	=J.ID
						INNER JOIN T_USUARIOS   S 		ON S.ID				=D.ID_USUARIO_DEPENT
						INNER JOIN T_USUARIOS   UJ 		ON UJ.ID			=J.USUARIO_ID
						WHERE D.ID_USUARIO_DEPENT='.$id_usr;
		         $q = mssql_query($sql);

				 while($row = mssql_fetch_assoc($q)){
					$correos.=$row['email_sol'].';'.$row['email_jefe'];
				 }

		break;
		//
		case "T":
		         //AL JEFE,JEFE DE RECURSOS HUMANOS EL USUARIO

			    //email del solicitante
				$sql='
						SELECT
						S.EMAIL as email_sol,
						UJ.EMAIL as email_jefe
						FROM T_HUM_JEFES J
						INNER JOIN T_HUM_DEPENDENCIAS D ON D.ID_HUM_JEFES	=J.ID
						INNER JOIN T_USUARIOS   S 		ON S.ID				=D.ID_USUARIO_DEPENT
						INNER JOIN T_USUARIOS   UJ 		ON UJ.ID			=J.USUARIO_ID
						WHERE D.ID_USUARIO_DEPENT='.$id_usr;
		         $q = mssql_query($sql);

				 while($row = mssql_fetch_assoc($q)){
					 $correos.=$row['email_sol'].';'.$row['email_jefe'].";";
				 }
			    
			  //CORREO DEL JEFE DE RECURSOS HUMANOS
			  $sql='SELECT
					U.EMAIL as email_th
					FROM T_HUM_JEFES J 
					INNER JOIN T_USUARIOS U ON U.ID=J.USUARIO_ID

					WHERE U.ROLES_ID=8 AND U.OFICINA_VENTAS='.$oficina;
		     $q1 = mssql_query($sql);
			 while($row = mssql_fetch_assoc($q1)){
					 $correos.=$row['email_th'];
			}
			
		break;
			//
		case "A": //AL JEFE Y A EL SOLICITANTE 
				$sql='
						SELECT
						S.EMAIL as email_sol,
						UJ.EMAIL as email_jefe
						FROM T_HUM_JEFES J
						INNER JOIN T_HUM_DEPENDENCIAS D ON D.ID_HUM_JEFES	=J.ID
						INNER JOIN T_USUARIOS   S 		ON S.ID				=D.ID_USUARIO_DEPENT
						INNER JOIN T_USUARIOS   UJ 		ON UJ.ID			=J.USUARIO_ID
						WHERE D.ID_USUARIO_DEPENT='.$id_usr;
		         $q = mssql_query($sql);

				 while($row = mssql_fetch_assoc($q)){
					 $correos.=$row['email_sol'].';'.$row['email_jefe'].";calidad.dfroma@gmail.com";
				 }				  
		break;
			
		case "L":// A TALENTO HUMANO Y AL JEFE
				 $sql='
						SELECT
						S.EMAIL as email_sol,
						UJ.EMAIL as email_jefe
						FROM T_HUM_JEFES J
						INNER JOIN T_HUM_DEPENDENCIAS D ON D.ID_HUM_JEFES	=J.ID
						INNER JOIN T_USUARIOS   S 		ON S.ID				=D.ID_USUARIO_DEPENT
						INNER JOIN T_USUARIOS   UJ 		ON UJ.ID			=J.USUARIO_ID
						WHERE D.ID_USUARIO_DEPENT='.$id_usr;
		         $q = mssql_query($sql);

				 while($row = mssql_fetch_assoc($q)){
					 $correos.=$row['email_jefe'].";";
				 }	
			  //CORREO DEL JEFE DE RECURSOS HUMANOS
			  $sql='SELECT
					U.EMAIL as email_th
					FROM T_HUM_JEFES J 
					INNER JOIN T_USUARIOS U ON U.ID=J.USUARIO_ID

					WHERE U.ROLES_ID=8 AND U.OFICINA_VENTAS='.$oficina;
		     $q1 = mssql_query($sql);
			 while($row = mssql_fetch_assoc($q1)){
					 $correos.=$row['email_th'];
			}
	    break;
			
		case "R": // al solicitante y al  jefe 
				  $sql='
						SELECT
						S.EMAIL as email_sol,
						UJ.EMAIL as email_jefe
						FROM T_HUM_JEFES J
						INNER JOIN T_HUM_DEPENDENCIAS D ON D.ID_HUM_JEFES	=J.ID
						INNER JOIN T_USUARIOS   S 		ON S.ID				=D.ID_USUARIO_DEPENT
						INNER JOIN T_USUARIOS   UJ 		ON UJ.ID			=J.USUARIO_ID
						WHERE D.ID_USUARIO_DEPENT='.$id_usr;
		         $q = mssql_query($sql);

				 while($row = mssql_fetch_assoc($q)){
					$correos.=$row['email_sol'].';'.$row['email_jefe'];
				 }	
		break;
	}//sw
	if($oficina==2100){$correos.='juan.garcia@dfroma.com';}
	if($oficina==2200){$correos.='maria.garcia@dfroma.com';}
	if($oficina==1100){$correos.='subgerencia@multidrogas.com';}
	if($oficina==1200){$correos.='gerencia.cartagena@multidrogas.com';}
	$correos.';sistemas@multidrogas.com';
	return $correos;
	
}

function FormatearHora($hora){
	
	$h_completa	=explode(" ",$hora);
	$zn			=trim($h_completa[1]);
	$hora_min	=explode(":",$h_completa[0]);//ejem 04:00
	
	$hora		=$hora_min[0];//14
	$min 		=$hora_min[1];//00 
	//00 
	$n_hora="";
    //echo $hora;
	if($zn=='PM'){
		//cambio la hora
		switch((int)$hora){
			case 12:
				$n_hora='12';
			break;
			case 1:
				$n_hora='13';
			break;
			case 2:
				$n_hora='14';
			break;
			case 3:
				$n_hora='15';
			break;
			case 4:
				$n_hora='16';
			break;
			case 5:
				$n_hora='17';
			break;
			case 6:
				$n_hora='18';
			break;
			case 7:
				$n_hora='19';
			break;
			case 8:
				$n_hora='20';
			break;
			case 9:
				$n_hora='21';
			break;
			case 10:
				$n_hora='22';
			break;
			case 11:
				$n_hora='23';
			break;
		}
		$n_hora=$n_hora.":".$min;
	}else{
		 $n_hora= $hora.":".$min;
	}
	return  $n_hora;
}


?>