<?php
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  //session_start();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Solicitud de usuarios adg</title>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/menu/font-awesome.min.css" >
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V4/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2/SweetAlert2.css?<?php  echo(rand()); ?>" id="theme-styles">
<link type="text/css" rel="stylesheet" href="../resources/css/Login.css?<?php  echo(rand()); ?>"/>
	
<style>
.swal2-popup {
  font-size: 1rem !important;
}
.imgClass{
	width:350px; 
	height:350px; 
	cursor:pointer;
 }	
.imgClass:hover{
    filter: saturate(180%);
 }
.container{
	width: 50%
}
.img-response{
	width: 100%;
	height: 300px
}
	
.img-response2{
	width: 130px;
	height: 120px;
	margin: 0 auto;
}
 input{
   		 
 }
</style>
</head>

<body
	  <?php
	  
	  	if(isset($_GET["org"])){
			
			if($_GET["org"]==1000){
				echo ' class="alert-warning" ';
			}else{
				echo ' class="alert-info" ';
			}
			
		}
	  
	  ?>
	  >

	<div class="container card">
		<h4 class="text-center p-3">Registre el siguiente formulario </h4>
		<div class="row">
		
			<div class="col-md-5 p-0">
				<img
					<?php
					 
						 if(isset($_GET["org"])){

							if($_GET["org"]==1000){
								echo 'src="../resources/images/vector_registrer_cm.jpg" ';
							}else{
								echo 'src="../resources/images/vector_registrer.jpg" ';
							}
						 }
					 
					 ?>
					 
					 class="img-response" />
				<br>
				<center>
				<img 
				 <?php
					 if(isset($_GET["org"])){

						if($_GET["org"]==1000){
							echo 'src="../resources/images/LogoCM.png" ';
						}else{
							echo 'src="../resources/images/LogoRoma.png" ';
						}
					 }
					 
					 ?>
				 
					 class="img-response2" />
					</center>
			</div>
			<div class="col-md-7">
			
			   <form id="register-form" action="" role="form"  onSubmit="return false;">
						<input type="hidden" id="TxtCod_sap"  readonly/>
						<input type="hidden" id="TxtOrg"  readonly/> 
			
						<input  type="hidden" readonly id="TxtOficina" />
						<div class="form-group">
							<input type="number" name="nit" id="nit" tabindex="1" class="form-control nit" placeholder="Nit" value="" required>
						</div>


						 <div class="form-group">
							<select name="organizacion" id="organizacion" tabindex="0" class="form-control"  disabled>
							</select>
						</div>

						 <div class="form-group">
							<input disabled type="text" name="drogueria" id="drogueria" tabindex="2" class="form-control" placeholder="Nombre del establecimiento" maxlength="100" onKeyPress=" return vletras_numeros_esp_guion(event)" required>
						</div>

						<div class="form-group">
							<input disabled type="text" name="nombres" id="nombres" tabindex="3" class="form-control" placeholder="Nombres "  onKeyPress="return vletras_espacios(event)" maxlength="50" required>
						</div>
						<div class="form-group">
							<input disabled type="text" name="apellidos" id="apellidos" tabindex="4"   class="form-control" placeholder=" Apellidos"  onKeyPress="return vletras_espacios(event)" maxlength="50" required>
						</div>
						<div class="form-group">
							<input disabled type="email" name="email" id="email" tabindex="5" class="form-control" placeholder="Email de cliente" onKeyPress="return exclusion(event)" maxlength="100" value="" required>
						</div>
						<div class="form-group">
							<input disabled type="text" name="telefono" id="telefono" tabindex="6" class="form-control" placeholder="Teléfono: ej:7777777-888888"  onKeyPress="return vnumeros_guion(event)"  required>
						</div>
				   		<div class="form-group">
							<hr>
				   		</div>
					    <div class="form-group">
							<input disabled type="text" name="cedula" id="cedula" tabindex="7" class="form-control" placeholder="Cédula solicitante" onKeyPress=" return vnumeros(event)" maxlength="20" required>
						</div>
						<div class="form-group">
							<input disabled type="text" name="contacto" id="contacto" tabindex="8" class="form-control" placeholder="Nombre del solicitante"  onKeyPress="return vletras_espacios(event)" maxlength="50" required>
						</div>
						<div class="form-group">
							<input disabled type="email" name="email2" id="email2" tabindex="9" class="form-control" placeholder="Email del vendedor" onKeyPress="return exclusion(event)" maxlength="100" value="" required>
						</div>


						<div class="form-group">
							<div class="input-group input-group-lg">
								 <span class="input-group-addon" id="sizing-addon1" style="padding-right:2px; padding-left:2px; padding-bottom:0px; padding-top:0px;"> 
									 <button style="margin-left: 0px;" type="button" class="btn btn-default btncapt"><i class="fa fa-refresh"></i>
									 </button> 
								</span>

								 <canvas id="capatcha2"  style="width:100%;  border: 1px solid #ccc; float:left; " height="43"></canvas>
							 </div>
							 <br>
							 <div class="input-group input-group-lg">
								<span  class="input-group-addon" id="sizing-addon1" ><i class="fa fa-asterisk  "></i></span>
								<input type="text" name="contra" id="valorCapt" class="form-control" placeholder="Escribe el texto de la imagen" aria-describedby="sizing-addon1" disabled required>
							</div>
							<br>
						</div>
				</form>	
			    <button type="submit" name="register-submit" id="register-submit" tabindex="7" 
						class="btn 				 
							   <?php
							   
								 if(isset($_GET["org"])){

									if($_GET["org"]==1000){
										echo ' btn-warning	 ';
									}else{
										echo 'btn-info	';
									}
								}
					 
					 		  ?>" value="Enviar solicitud" >Enviar</button>
			</div>
		
		</div>
	
	</div>
	
<script type="text/javascript" src="../lib/Bootstrap/JQuery.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/Bootstrap/V4/js/bootstrap.min.js?<?php echo(rand()); ?>"></script>
<!------ Include the above in your HEAD tag ---------->
<script type="text/javascript" src="../lib/SweetAlert2/SweetAlert2.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Registrer.js?<?php  echo(rand()); ?>"></script>
	
</body>
</html>
