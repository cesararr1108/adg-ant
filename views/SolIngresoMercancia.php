<?php session_start(); ?>
<!doctype html>
<html>

<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <link rel="shortcut icon" href="">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="yes" name="mobile-web-app-capable">
  <meta content="#000" name="theme-color">
  <meta content="#000" name="msapplication-TileColor">
  <meta content="#000" name="apple-mobile-web-app-status-bar-style">
  <meta content="ADG" name="apple-mobile-web-app-title">

  <title>Solicitud de ingresos de mercancias</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="manifest" href="manifest.json">
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
  <link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
  <link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
  <link type="text/css" rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php echo (rand()); ?>" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
  <link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" />
  <link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="../resources/select2/css/select2.css">
  <style>
    .table-list-zonas,
    .table-list-grupos tr td {
      font-size: 1rem;
    }
    .modal-content,.modal-body{
        z-index: 99999999999999;
    }
    html {
      font-size: 0.9rem;
      font-family: 'DynaPuff'
    }
    .swal2-center,.swal2-shown{
		   z-index: 9999;
	  }

    .carousel-control-next {
      color: #5C5C5C;
      cursor: pointer;
    }

    .carousel-control-prev {
      color: #5C5C5C !important;
      cursor: pointer !important;
    }

    .input-monto {
      padding: 4px;
      border-radius: 5px;
      border: 1px solid #D4DEFF;
      outline-color: none;
      outline: none;
    }

    .data-seguimiento thead th {
      position: sticky;
      top: 0;
    }

    .puesto-1 {
      position: sticky;
      top: 0;
    }
  </style>

<script>

// Función para instalar la PWA
function instalarPWA() {
  if ('serviceWorker' in navigator && 'PushManager' in window) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('../lib/js/service-worker.js')
        .then((registration) => {
          console.log('Service Worker registrado con éxito:', registration);
        })
        .catch((error) => {
          console.log('Fallo al registrar el Service Worker:', error);
        });
    });
    
    // Muestra el mensaje para instalar la PWA
    if (window.deferredPrompt) {
      window.deferredPrompt.prompt();
      window.deferredPrompt.userChoice.then((choiceResult) => {
        if (choiceResult.outcome === 'accepted') {
          console.log('El usuario ha aceptado la instalación de la PWA');
        } else {
          console.log('El usuario ha cancelado la instalación de la PWA');
        }
        window.deferredPrompt = null;
      });
    }
  }
}
</script>
</head>

<body>
    <input type="hidden" id="numero_link" value="<?php if (!empty($_GET["numero"])) {
                                                  echo  $_GET["numero"];
                                                } else {
                                                  echo '';
                                                } 
    ?>"
  <input type="hidden" id="Ses_oficina" value="<?php if (!empty($_SESSION["ses_OfcVentas"])) {
                                                  echo  $_SESSION["ses_OfcVentas"];
                                                } else {
                                                  echo '';
                                                }  ?>" readonly />
  <input type="hidden" id="Ses_rol" value="<?php if (!empty($_SESSION["ses_RolesId"])) {
                                              echo  $_SESSION["ses_RolesId"];
                                            } else {
                                              echo '';
                                            }  ?>" readonly />
  <input type="hidden" id="id_prov_mes" value="0" readonly>

    <div class="container" style="width:50%">
    <div class="card">
            <div class="card-body">
              <h5 class="card-title">
                <center><img src="../resources/images/logo_roma.jpg"></center>
              </h5>

              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered" id="borderedTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#bordered-home" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-regular fa-calendar-plus"></i> &nbsp;Nueva solicitud</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#bordered-profile" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="fa-solid fa-magnifying-glass"></i> &nbsp;Estado de mi solicitud</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="borderedTabContent">
                <div class="tab-pane fade show active" id="bordered-home" role="tabpanel" aria-labelledby="home-tab">
                  <form id="formulario"   class="needs-validation  form-basico"  novalidate >  
                    <input id="id" readonly type="hidden" >
                    <div class="row mb-3">
                        <div class="col">
                           <label class="m-1">Numero de orden</label>
                           <input type="text" maxlength="30" class="form-control" id="numero_orden" name="numero_orden" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="m-1">Oficina</label>
                            <div class="input-group mb-3"> <span class="input-group-text text-primary" > <i class="bi bi-geo-alt"></i> </span>
                            <select class="form-select" id="oficinas" name="oficina" disabled required>
                            </select>
                            </div>
                        </div>
                    </div><!--   <div class="row">  -->
                    <div class="row mb-3">
                        <div class="col">
                           <label class="m-1">Laboratorio</label>
                           <select class="form-select" id="codigo_sap" name="codigo_sap" required disabled></select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                           <label class="m-1">Transportista</label>
                           <select class="form-select" id="transportista" name="transportista" required disabled>
                           </select>
                           <small>Si no apareces en esta lista, por favor contactar a Roma S.A.</small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                          <div class="input-group">
                            <span class="input-group-text" id="basic-addon1">
                              <i class="fa-solid fa-at"></i></span>
                            </span>
                            <input type="email" name="email" id="email" class="form-control" required disabled>
                            
                          </div>
                          <small>Si deseas que te llegue un correo de la solicitud y sus estados , por favor ingresarlo</small>
                        </div>
                    </div><!--   <div class="row">  -->
                   <!-- <div class="row mb-3">
                      <div class="col">
                            <label for="fecha" class="">Fecha de ingreso</label>
                            <input type="date" name="" id="fecha" class="form-control" required disabled>
                      </div>
                      <div class="col">
                          <label for="inputTime" class="">Hora</label>
                          <input type="time" name="" id="hora" class="form-control" required disabled>
                      </div>
                     </div>-->
                     <div class="row mb-3">
                        <div class="col">
                            <label for="cajas" class="">Numero de cajas</label>
                            <input type="number" class="form-control" name="cajas" id="cajas" value="" required disabled >
                        </div>
                     </div>
                     <div class="row mb-3">
                        <div class="col">
                            <label for="nota" class="">Nota</label>
                            <textarea rows="5" class="form-control" id="nota" name="nota"></textarea>
                        </div>
                     </div>
                     <div class="row mb-3">
                         <div class="col">
                            <button class="btn btn-sm btn-primary" id="enviar" type="submit">Solicitar &nbsp;<i class="fa-regular fa-paper-plane"></i></button>
                            <button class="btn btn-sm btn-light border border-1 border-dark-subtle" id="nuevo" type="reset">Nueva solicitud &nbsp;<i class="fa-regular fa-file"></i></button>
                        </div>
                     </div>
                  </form>
                </div>
                <div class="tab-pane fade" id="bordered-profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="card shadow">
                            <div class="card-title text-center">
                                <h3>Estado de mi solicitud</h3>
                            </div>
                            <div class="card-body">
                        
                                <div class="row p-4">
                                    <div class="col">
                                    <div class="input-group mb-3">
                                        
                                        <span class="input-group-text" id="basic-addon1">
                                           <i class="fa-solid fa-magnifying-glass"></i>
                                        </span>
                                        <input type="text" class="form-control" id="filtro_numero">
                                        </div>
                                    </div>
                                </div><!-- <div class="row"> -->
                            </div>
                        </div>
                </div>
              </div><!-- End Bordered Tabs -->
            </div>
          </div>
    </div>

 <!-- Basic Modal -->

    <div class="modal fade" id="estado_sol" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                      <h5 class="modal-title"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div id="result"></div>
                  <div class="alert alert-light">
                    DATOS DE INGRESOS
                  </div>
                  <div id="datos_ingresos"></div>
                </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div><!-- End Basic Modal-->


  <script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php echo (rand()); ?>"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../controllers/humana/Storage.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>

  <script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"></script>
  <script src="../resources/select2/js/select2.full.min.js"></script>
  <script src="../lib/js/service-worker.js"></script>
  <script type="text/javascript" src="../controllers/SolIngresoMercancia.js?<?php echo (rand()); ?>"></script>
</body>

</html>