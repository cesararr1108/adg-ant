<?php
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  //session_start();
?>
<!doctype html>
<html><head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-112767275-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-112767275-1');
</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="yes" name="mobile-web-app-capable">
  <meta content="#000" name="theme-color">
  <meta content="#000" name="msapplication-TileColor">
  <meta content="#000" name="apple-mobile-web-app-status-bar-style">
  <meta content="PWA Demo" name="apple-mobile-web-app-title">
  <meta charset="UTF8">
  	
  <link href="adg_logo.ico" rel="icon" type="image/x-icon">
  <link href="manifest.json" rel="manifest"> 
  <link href="adg_logo.ico" rel="apple-touch-icon">
<title>.:ADG:.</title>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/menu/font-awesome.min.css" >
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V4/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2/SweetAlert2.css?<?php  echo(rand()); ?>" id="theme-styles">
<link type="text/css" rel="stylesheet" href="../resources/css/Login.css?<?php  echo(rand()); ?>"/>

<script type="text/javascript" src="../lib/Bootstrap/JQuery.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/Bootstrap/V4/js/bootstrap.min.js?<?php echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/snow.js?<?php echo(rand()); ?>"></script>
<!------ Include the above in your HEAD tag ---------->
<script type="text/javascript" src="../lib/SweetAlert2/SweetAlert2.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Login.js?<?php  echo(rand()); ?>"></script>

<script >
var CACHE_NAME = 'ADG';
var urlsToCache = [
  'https://www.pwmultiroma.com'
];

self.addEventListener('install', function(event) {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(function(cache) {
        console.log('Opened cache');
        return cache.addAll(urlsToCache);
      })
  );
});

self.addEventListener('fetch', function(event) {
  event.respondWith(
    caches.match(event.request)
      .then(function(response) {
        if (response) {
          return response;
        }
        return fetch(event.request);
      }
    )
  );
});

self.addEventListener('activate', function(event) {
  event.waitUntil(
    caches.keys().then(function(cacheNames) {
      return Promise.all(
        cacheNames.filter(function(cacheName) {
        }).map(function(cacheName) {
          return caches.delete(cacheName);
        })
      );
    })
  );
});


</script>
<style>

.swal2-popup {
  font-size: 1rem !important;
}
.imgClass{
	cursor:pointer;
 }	
.imgClass:hover{
    filter: saturate(180%);
 }
.modal-backdrop.show{
background-color: #000000; 
}
legend.scheduler-border {
    width:inherit;
    padding:0 10px; 
    border-bottom:none;
}
fieldset.scheduler-border {
    border: 1px groove #ddd !important;
    padding: 0 1.4em 1.4em 1.4em !important;
    margin: 0 0 1.5em 0 !important;
    -webkit-box-shadow:  0px 0px 0px 0px #000;
            box-shadow:  0px 0px 0px 0px #000;
}

legend.scheduler-border {
    font-size: 1em !important;
    font-weight: bold !important;
    text-align: center !important;
}


</style>
</head>
<body>

<input  type="hidden" readonly id="TxtOrg" value="0"/>
<input  type="hidden" readonly id="TxtOficina" />
<div class="login-block">
    <div class="container">
	<div class="row">
		<div class="col-md-4 col-lg-4 col-sm-12 login-sec">
		    <h2 class="text-center">ADG</h2>
			 <p class="text-center">Interactivo</p>
		  <!-- <form class="login-form">-->
            <div class="form-group">
                <label for="exampleInputEmail1" class="text-uppercase">Usuario</label>                
                 <div class="input-group">
                    <input type="text" name="User" id="User" tabindex="1" class="form-control" placeholder="Digite su usuario" value=""  onKeyPress="exclusion(event)" required>   
                    <div class="input-group-append">
                      <div class="input-group-text"><i class="fa fa-user"></i></div>
                    </div>
                 </div>
              </div>             
              <div class="form-group">               
                <label for="exampleInputPassword1" class="text-uppercase">Contraseña</label>
                <div class="input-group">
                  <input type="password" name="Pass" id="Pass" tabindex="2" class="form-control" placeholder="Digite su contraseña" value="" onKeyPress="exclusion(event)" required>
                  <div class="input-group-append">
                    <div onClick="VerPass()" class="input-group-text" style="cursor:pointer;"><i class="fa fa-eye-slash"  id="togglePassword"></i></div>
                  </div>
                </div>
               </div>
                
             <!-- <div class="form-group" align="center" style="padding: 0 1rem;margin: 1rem;">
               <button name="login-submit" id="login-submit" tabindex="3" class="btn btn-warning" onClick="Entrar()">
                 <span class="fa fa-arrow-circle-right" aria-hidden="true"></span> Entrar
               </button>             
               <button tabindex="4" class="btn btn-info" id="registrarse" onClick="Registrarse()">
                 <span class="fa fa-user" aria-hidden="true"></span> Registrarse
               </button>    
              </div>-->
			 
				<div class="row"  >
					<div class="col-sm-12  col-md-12 col-lg-12"  style="margin-bottom: 5px;">
						<button name="login-submit" id="login-submit" tabindex="3" class="btn btn-warning btn-block" onClick="Entrar()">
							<span class="fa fa-arrow-circle-right" aria-hidden="true"></span> Entrar
						</button>				
					</div>
					<div class="col-sm-12  col-md-12 col-lg-12"  style="margin-bottom: 5px;">
					   <button tabindex="4" class="btn btn-info btn-block" id="registrarse" onClick="Registrarse()">
						 <span class="fa fa-user" aria-hidden="true"></span> Registrarse
					   </button>  				
					</div>
				</div>
		
            <div id="">  
             <div class="form-group">
               <p align="center" class="text-center" style="font-size:14px; font-weight:bold">
                <a href="#" onClick="OpenCambioContra();">Olvidaste tu contraseña?</a>
               </p>   
              </div>
              <div class="form-group" style="display:none;">
                <fieldset class="scheduler-border" id="flsPassport">
                   <legend class="scheduler-border">FERIA PASSPORT ROMA</legend>      
                      <div class="row">
                        <div class="col" style="text-align: left !important;">     
                            <button tabindex="6" class="btn btn-primary" onClick="RegistroPassport()">
                               <span class="fa fa-user" aria-hidden="true"></span> Registrarse
                            </button> 
                            <button tabindex="7" class="btn btn-secondary" onClick="IngresoPassport()">
                               <span class="fa fa-arrow-circle-right" aria-hidden="true"></span> Ingresar
                            </button>   
                        </div>
                      </div>  

              </fieldset>
              </div>
              </div>
              <div class="form-group align-self-center">               
                 <input style="cursor:pointer;" type="checkbox" id="RecordarOrg" name="RecordarOrg"/>  
                 <label style="cursor:pointer;" for="RecordarOrg"><b><i>Recordar organización seleccionada</i></b></label>
              </div>
        <!--    </form>-->
           <div class="copy-text"><b>&#9400; </b>Ing.Christian Bula</div>
		</div>
		<div class="col-md-8">
            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" >
              <ol class="carousel-indicators" id="CarruselIndicadores"></ol> <!--Indicador de cantidad de imagenes-->
              <div class="carousel-inner" role="listbox" id="CarruselItems"></div>
<!--Items o imgenes mostradas-->
            </div>	   		    
		</div>
	</div>
</div>
</div>

<!--Modal de cambio de contraseña-->
<div id="dvCambioContra" data-backdrop="static" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">     
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Recuperación de contraseña</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body" align="justify">
              <div class="row">
		       <div class="col-md-12 align-self-center">
			      <b>Correo electrónico</b>
               </div>
               <div class="col-md-12">
				  <input type="text" id="RescueEmail" class="form-control" placeholder="Correo electrónico asociado a su cuenta" autocomplete="off" value=" ">
			  </div>
             </div>
              <div class="row">
		       <div class="col-md-12">
			     <b>Texto de verificación</b>
                 <canvas id="capatcha"  style="width:100%;  border: 1px solid #ccc; float:left; " height="43"></canvas>
               </div>
               <div class="col-md-12 align-self-center">
                  <b>&nbsp;</b>
				  <input type="email" id="RescueCaptcha" class="form-control" placeholder="Digite el texto de verificación" autocomplete="off" value="">
			  </div>
             </div>
           <div class="modal-footer">
            <button class="btn btn-info" onClick="CambioContraseña();"> 
               <span class="fa fa-arrow-circle-up" aria-hidden="true"></span> Enviar nueva contraseña
            </button>
           </div>
        </div>
      </div>
    </div>  
   </div>

<!--Modal Seleccion de organizacion para cargue de publicidad-->
	<div id="dvSelectOrg" data-backdrop="static" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">     
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">ADONDE QUIERES IR?</h4>
          </div>
          <div class="modal-body" align="justify">
              <div class="row">
		       <div class="col-md-6 align-self-center" style="width:100%; background-color: ">
			     <img src="../resources/images/LogoCM.png" class="imgClass img-responsive" onClick="CarruselItems('1000');">
               </div>
               <div class="col-md-6 align-self-center">
				 <img src="../resources/images/LogoRoma.png" class="imgClass img-responsive" onClick="CarruselItems('2000');">
			  </div>
             </div>
          <div class="modal-footer">
          </div>
        </div>
      </div>
    </div>  
   </div>  
<!--Modal Cambio de clave------------------------------------------------------------------------------------------>




<div id="dvCambioClave" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">     
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" style="color:#EF2629">CAMBIO DE CLAVE DE USUARIO OBLIGATORIO</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body" align="justify">
          <form action="">
              <input type="hidden" id="IdUser" value="0" readonly>
              Señor usuario, nuestro sistema ha detectado que no ha realizado el cambio de clave periodico establecido, por lo tanto se hace necesario que asigne una nueva clave de acceso para poder continuar.</br></br>
              Ingrese una contraseña de minimo 6 caracteres, combinados entre letras y numeros.</br></br>
              <input type="password" id="NewPass1"  autocomplete="on" align="absmiddle" onKeyPress="return vletras_numeros(event)" placeholder="Nueva Clave" class="form-control" ></br>
              <input type="password" id="NewPass2" autocomplete="on" align="absmiddle" onKeyPress="return vletras_numeros(event)" placeholder="Repita nueva Clave" class="form-control">
           </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-success" onClick="CambioClave()">Guardar</button>
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>  
<!--Modal Registro------------------------------------------------------------------------------------------>
<div class="modal fade" tabindex="-1" role="dialog" id="ModalRegistro" ata-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Solicitud de registro ADG</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="register-form" action="" role="form"  onSubmit="return false;">
            <input type="hidden" id="TxtCod_sap"  readonly/>
            <input type="hidden" id="TxtOrg"  readonly/>          
            <div class="form-group">
                <input type="text" name="nit" id="nit" tabindex="1" class="form-control nit" placeholder="Nit" value="" onKeyPress="return vnumeros(event)" required>
            </div>
             <div class="form-group">
                <select name="organizacion" id="organizacion" tabindex="0" class="form-control"  disabled>
                </select>
            </div>
            
             <div class="form-group">
                <input disabled type="text" name="drogueria" id="drogueria" tabindex="2" class="form-control" placeholder="Nombre del establecimiento" onKeyPress=" return vletras_numeros_esp_guion(event)" required>
            </div>
            <div class="form-group">
                <input disabled type="text" name="nombres" id="nombres" tabindex="3" class="form-control" placeholder="Nombres "  onKeyPress="return vletras_espacios(event)" required>
            </div>
             <div class="form-group" style="display: ">
                <input disabled type="text" name="apellidos" id="apellidos" tabindex="4" class="form-control" placeholder="Apellidos" onKeyPress="return vletras_espacios(event)"  required>
            </div>
            <div class="form-group">
                <input disabled type="email" name="email" id="email" tabindex="5" class="form-control" placeholder="Email de cliente" onKeyPress="return exclusion(event)" value="" required>
            </div>
            <div class="form-group">
                <input disabled type="text" name="telefono" id="telefono" tabindex="6" class="form-control" placeholder="Teléfono: ej:7777777-888888"  onKeyPress="return vnumeros_guion(event)"  required>
            </div>
		    <div class="form-group">
			<hr>
		    </div>

			<div class="form-group">
                <input disabled type="text" name="cedula" id="cedula" tabindex="7" class="form-control" placeholder="Cédula del solicitante" onKeyPress=" return vnumeros(event)" required>
            </div>
            <div class="form-group">
                <input disabled type="text" name="contacto" id="contacto" tabindex="8" class="form-control" placeholder="Nombres del solicitante" onKeyPress="return vletras_espacios(event)"  required>
            </div>

            
            <div class="form-group">
                <input disabled type="email" name="email2" id="email2" tabindex="9" class="form-control" placeholder="Email del vendedor" onKeyPress="return exclusion(event)" value="" required>
            </div>
            

            <div class="form-group">
                <div class="input-group input-group-lg">
                     <span class="input-group-addon" id="sizing-addon1" style="padding-right:2px; padding-left:2px; padding-bottom:0px; padding-top:0px;"> <button style="margin-left: 0px;" type="button" class="btn btn-default btncapt"><i class="fa fa-refresh"></i></button> </span>
                                                 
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
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="submit" name="register-submit" id="register-submit" class="btn btn-info" value="Enviar solicitud" >Enviar</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>