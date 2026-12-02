<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>.:ADG:.</title>
<meta name="robots" content="index, follow">
<meta name="description" content="ADG,adg,adg multidrogas,pw,pedidos web,pedidos multidrogas,adg, distribuidora mayorista de productos farmacéuticos. Ofrecemos una amplia gama de medicamentos y servicios para farmacias.">
<meta content="" name="keywords">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta content="yes" name="mobile-web-app-capable">
<meta content="#FFFFFF" name="theme-color">
<meta content="#000" name="msapplication-TileColor">
<meta content="#FFFFFF" name="apple-mobile-web-app-status-bar-style">
<meta content="ADG PWA" name="apple-mobile-web-app-title">
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-112767275-1"></script> 
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
 
  gtag('config', 'UA-112767275-1');
</script>
<!-- Favicons -->
<link href="manifest.json" rel="manifest">
<link href="../resources/icons/adg_logo.PNG" rel="icon">
<link href="../resources/icons/adg_logo.PNG" rel="apple-touch-icon">

<!-- Google Fonts --> 
<!--<link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
-->
<link type="text/css" rel="stylesheet" href="../resources/css/Login.css"/>
<!-- Vendor CSS Files -->
<link href="../resources/niceadmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/simple-datatables/style.css" rel="stylesheet">
<link href="../lib/SweetAlert2_V10/dist/sweetalert2.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/all.css" rel="stylesheet" />
<!-- Template Main CSS File -->
<link href="../resources/niceadmin/assets/css/style.css" rel="stylesheet">
<style>
.swal2-popup {
    font-size: 0.8rem !important;
}
</style>
<body>

<!--  MODAL -->

<div class="modal fade" id="dvCambioClave" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <input type="hidden" id="IdUser" value="0" readonly>
        <h5 class="modal-title"><i class="fa-2x bi bi-arrow-left-right "></i> &nbsp; Cambio de clave</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info alert-dismissible fade show" role="alert"> <i class="bi bi-info-circle me-1"></i> Señor usuario, nuestro sistema ha detectado que no ha realizado el cambio de clave periodico establecido, por lo tanto se hace necesario que asigne una nueva clave de acceso para poder continuar.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <span class="badge bg-danger p-1 mt-2 opacity-75"> Ingrese una contraseña de minimo 6 caracteres, combinados entre letras y numeros.!</span>
        <form id="form-cambio-clave" class="mt-2 needs-validation g-2" novalidate >
          <div class="col-12 mt-3">
            <label for="yourUsername" class="form-label">Nueva clave</label>
            <div class="input-group has-validation"> <span class="input-group-text" id="inputGroupPrepend"> <i class="bi bi-key"></i> </span>
              <input type="password" id="NewPass1"  name="NewPass1" class="form-control" minlength="6"  required>
              <div class="invalid-feedback msj_change_pass msj_change_pass1 "></div>
            </div>
          </div>
          <div class="col-12">
            <label for="yourUsername" class="form-label">Confirmar clave</label>
            <div class="input-group has-validation"> <span class="input-group-text" id="inputGroupPrepend"> <i class="bi bi-key-fill"></i> </span>
              <input type="password" id="NewPass2"  name="NewPass2" class="form-control" minlength="6" required>
              <div class="invalid-feedback msj_change_pass msj_change_pass2"></div>
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-12">
              <div class="alert alert-danger msj_change_pass msj_change_pass_final" style="display:none"></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-outline-success" id="cambiar_clave">Guardar</button>
      </div>
    </div>
  </div>
</div>
<!-- End Small Modal-->

<div class="modal fade" id="ModalRegistro" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Solicitud de registro ADG</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="register-form" class="mt-2 needs-validation g-2" novalidate >
          <input type="hidden" id="TxtCod_sap"  readonly/>
          <input type="hidden" id="TxtOrg"  readonly/>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input type="text" name="nit" id="nit" tabindex="1" class="form-control nit" placeholder="Nit" value="" onKeyPress="return vnumeros(event)" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <select name="organizacion" id="organizacion" tabindex="0" class="form-control"  disabled>
              </select>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="text" name="drogueria" id="drogueria" tabindex="2" class="form-control" placeholder="Nombre del establecimiento" onKeyPress=" return vletras_numeros_esp_guion(event)" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="text" name="nombres" id="nombres" tabindex="3" class="form-control" placeholder="Nombres "  onKeyPress="return vletras_espacios(event)" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="text" name="apellidos" id="apellidos" tabindex="4" class="form-control" placeholder="Apellidos" onKeyPress="return vletras_espacios(event)"  required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="email" name="email" id="email" tabindex="5" class="form-control" placeholder="Email de cliente" onKeyPress="return exclusion(event)" value="" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="text" name="telefono" id="telefono" tabindex="6" class="form-control" placeholder="Teléfono: ej:7777777-888888"  onKeyPress="return vnumeros_guion(event)"  required>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <hr>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="text" name="cedula" id="cedula" tabindex="7" class="form-control" placeholder="Cédula del solicitante" onKeyPress=" return vnumeros(event)" required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="text" name="contacto" id="contacto" tabindex="8" class="form-control" placeholder="Nombres del solicitante" onKeyPress="return vletras_espacios(event)"  required>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-12">
              <input disabled type="email" name="email2" id="email2" tabindex="9" class="form-control" placeholder="Email del vendedor" onKeyPress="return exclusion(event)" value="" required>
            </div>
          </div>
          <div class="form-group">
            <div class="input-group input-group-lg"> <span class="input-group-addon" id="sizing-addon1" 
                     style="padding-right:2px; padding-left:2px; padding-bottom:0px; padding-top:0px;">
              <button style="margin-left: 0px;" type="button" class="btn btn-outline-info m-2 btncapt"> <i class="bi bi-arrow-repeat"></i> </button>
              </span>
              <canvas id="capatcha2"  style="width:100%;  border: 1px solid #ccc; float:left; " height="43"></canvas>
            </div>
            <br>
            <div class="input-group input-group-lg"> <span  class="input-group-addon" id="sizing-addon1" > <i class="bi bi-asterisk "></i></span>
              <input type="text" name="contra" id="valorCapt" class="form-control" placeholder="Escribe el texto de la imagen" aria-describedby="sizing-addon1" disabled required>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-outline-success" id="register-submit">Enviar</button>
      </div>
    </div>
  </div>
</div>
<!-- End Large Modal--> 

<!--  dvCambioContra Modal de cambio de contraseña--> 
<!--
<div id="" data-backdrop="static" class="modal fade bd-example-modal-lg" role="dialog">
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
   </div>--> 
<!--   --->
<div class="modal fade" tabindex="-1" id="dvCambioContra" aria-hidden="true"  data-bs-backdrop="static" >
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header header-modal-recuperacion">
        <h5 class="modal-title"><i class="fa-solid fa-arrow-right-arrow-left"></i>Recuperación de contraseña</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body ">
        <div class="row mb-3 form-recuperacion"> 
          <!-- <label class="col-sm-2 col-form-label">Correo electrónico</label>-->
          <div class="col-sm-12">
            <div class="form-floating mb-3">
              <input type="email" class="form-control" id="RescueEmail" placeholder="name@example.com">
              <label for="floatingInput">Correo electrónico</label>
            </div>
            <div class="row mb-3">
              <div class="col-12">
                <label for="floatingPassword">texto de verificación</label>
                <canvas id="capatcha"  style="width:100%;  border: 1px solid #ccc; float:left; " height="60"></canvas>
              </div>
            </div>
            <div class="row mb-1">
              <div class="col-12">
                <input type="text" id="RescueCaptcha" class="form-control" placeholder="Digite el texto de verificación" autocomplete="off" value="">
              </div>
            </div>
          </div>
        </div>
        <div class="img-success d-none card d-flex align-content-center justify-content-center flex-column"  
           > <img src="../resources/images/thank_you.gif" class="img-fluid">
          <h5 class="text-center">Correo enviado correctamente!</h5>
          <button class="btn btn-success " data-bs-dismiss="modal" aria-label="Close" >Ok</button>
        </div>
      </div>
      <div class="modal-footer footer-modal-recuperacion">
        <button class="btn btn-outline-primary" id="recuperar_clave"><i class="fa-regular fa-paper-plane"></i> &nbsp;Enviar </button>
      </div>
    </div>
  </div>
</div>
<!-- End Small Modal--> 

<!--   -->
<div class="container-fluid mt-2" >
  <div class="row ">
    <div class="col-md-4 ">
      <div class="card ">
        <div class="card-title login-sec">
          <h2 class="text-center m-0">ADG</h2>
          <p class="text-center m-0">Interactivo</p>
        </div>
        <div class="card-body ">
          <div class="p-0 m-0">
            <h5 class="card-title text-center p-0 ">Inicio de sesión</h5>
            <p class="text-center small">Ingrese su usuario y contraseña</p>
          </div>
          <form class="row g-2 needs-validation" id="form-login" novalidate >
            <div class="col-12">
              <label for="yourUsername" class="form-label">Usuario</label>
              <div class="input-group has-validation"> <span class="input-group-text" id="inputGroupPrepend"> <i class="bi bi-person"></i> </span>
                <input type="text" name="usuario" class="form-control" id="usuario"  required>
                <div class="invalid-feedback">Por favor digite su usuario.</div>
              </div>
            </div>
            <div class="col-12">
              <label for="yourPassword" class="form-label">Clave</label>
              <div class="input-group has-validation"> <span class="input-group-text" id="inputGroupPrepend"><i class="bi bi-key"></i></span>
                <input type="password" name="clave" class="form-control" id="clave" required>
                <div class="invalid-feedback">Por favor digite su clave!</div>
                <span class="input-group-text"  onClick="VerPass()"><i class="fa fa-eye-slash"  id="togglePassword"></i></span> 
                <!-- <div onClick="VerPass()" class="input-group-text" style="cursor:pointer;"><i class="fa fa-eye-slash"  id="togglePassword"></i></div>--> 
                
              </div>
            </div>
            <div class="col-12 mt-3">
              <div class="form-check">
                <input class="form-check-input" disabled type="checkbox" name="recordar"  id="recordar">
                <label class="form-check-label"  for="recordar">Recordar la organización <span id="text_org"></span></label>
              </div>
            </div>
            <div class="col-12">
              <button class="btn btn-warning w-100 m-1" id="login" type="button"><i class="bi bi-arrow-right"></i>&nbsp;Login</button>
              <button class="btn btn-primary w-100 m-1" id="registrarse" data-bs-toggle="modal" data-bs-target="#ModalRegistro" type="button"><i class="bi bi-person-plus"></i>&nbsp;Registrarse</button>
            </div>
            <div class="col-12">
              <p class="small mb-0">Olvidaste tú contraseña? <a href="#" id="a_recuperar" data-bs-toggle="modal" data-bs-target="#dvCambioContra"  >Recuperar</a></p>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-8 "> 
      <!-- Slides with controls -->
      <div id="carouselExampleControls" class="carousel slide " data-bs-ride="carousel">
        <div class="carousel-inner items-carrusel "> </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="visually-hidden">Anterior</span> </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="visually-hidden">Siguiente</span> </button>
      </div>
      <!-- End Slides with controls --> 
    </div>
  </div>
</div>
<!-- MODAL ---> 
<!--Modal de cambio de contraseña--> 
<div class="modal fade" tabindex="-1" id="dvSelectOrg" aria-hidden="true"  data-bs-backdrop="static" >
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa-solid fa-arrow-right-arrow-left"></i> Adonde quieres ir?</h5>
      </div>
      <div class="modal-body text-center">
        <div class="row mt-3 " >
          <div class="col-6  p-2 btn btn-org " id="org_1000"> <img src="../resources/images/LogoCM.png" onClick="seleccionarOrg(1000,this,2)" class="img-fluid seleccion-bodega " > </div>
          <div class="col-6  p-2 btn btn-org " id="org_2000"> <img src="../resources/images/LogoRoma.png"  onClick="seleccionarOrg(2000,this,2)" class="img-fluid seleccion-bodega"> </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Small Modal--> 

<!-- Vendor JS Files --> 
<script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js"></script> 
<script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js"></script> 
<script src="../resources/niceadmin/assets/vendor/apexcharts/apexcharts.min.js"></script> 
<script src="../resources/niceadmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script> 
<script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script> 
<script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script> 
<script src="../resources/niceadmin/assets/vendor/quill/quill.js"></script> 
<script src="../resources/niceadmin/assets/vendor/simple-datatables/simple-datatables.js"></script> 
<script src="../resources/niceadmin/assets/vendor/tinymce/tinymce.min.js"></script> 
<script src="../resources/niceadmin/assets/vendor/php-email-form/validate.js"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js"></script> 
<script src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script> 
<script src="../resources/niceadmin/assets/js/main.js"></script> 
<script type="text/javascript" src="../lib/js/snow.js?<?php echo(rand()); ?>"></script> 
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-112767275-1');
  </script> 
<!-- Template Main JS File --> 

<script src="../lib/pwa/sw.js"></script> 
<script >/*
  if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/sw.js')
      .then((registration) => {
        console.log('ServiceWorker registration successful with scope: ', registration.scope);
      }, (error) => {
        console.log('ServiceWorker registration failed: ', error);
      });
  });

}*/
  </script> 
<script src="../controllers/Login.js?<?php  echo  rand(); ?>"></script>
</body>
</html>