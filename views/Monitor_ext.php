<?php
  include('../models/funciones.php'); 
  include('../lib/librerias_cabecera.php');
   session_start();
   Redireccionar(); 
?><!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="../resources/fontawesome/css/all.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../resources/fontawesome/js/all.min.js"></script>

	<style>
	body{
		background-color: #f6f7fb;
		background-image: radial-gradient(1200px circle at 10% 10%, rgba(13,110,253,.10), transparent 35%), radial-gradient(1200px circle at 90% 0%, rgba(25,135,84,.10), transparent 35%), radial-gradient(1200px circle at 90% 90%, rgba(255,193,7,.10), transparent 35%);
		font-size: 1.05rem;
	}
	.monitor-seccion{
		border-radius: 1rem;
		overflow: hidden;
	}
	.monitor-seccion .card-body{
		background: rgba(255,255,255,.80);
		backdrop-filter: blur(6px);
	}
	.monitor-seccion .card-header{
		border-bottom: 0;
	}
	.monitor-card{
		background: rgba(255,255,255,.92);
		border-radius: 1rem;
		transition: transform .12s ease, box-shadow .12s ease;
	}
	.monitor-card:hover{
		transform: translateY(-2px);
		box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.10) !important;
	}
	.monitor-icon{
		filter: drop-shadow(0 4px 6px rgba(0,0,0,.25));
	}
	#Titulo_ciudad,
	#hora-actual{
		font-size: 1.35rem;
	}
    .text {
  font-size:20px;
  font-family:helvetica;
  font-weight:bold;
  color:#ff0000 ;
  
}
.Minutos {
  font-size:20px;
  font-family:helvetica; 
  
}
.parpadea {
  
  animation-name: parpadeo;
  animation-duration: 1s;
  animation-timing-function: linear;
  animation-iteration-count: infinite;

  -webkit-animation-name:parpadeo;
  -webkit-animation-duration: 1s;
  -webkit-animation-timing-function: linear;
  -webkit-animation-iteration-count: infinite;
}

@-moz-keyframes parpadeo{  
  0% { opacity: 1.0; }
  50% { opacity: 0.0; }
  100% { opacity: 1.0; }
}

@-webkit-keyframes parpadeo {  
  0% { opacity: 1.0; }
  50% { opacity: 0.0; }
   100% { opacity: 1.0; }
}

@keyframes parpadeo {  
  0% { opacity: 1.0; }
   50% { opacity: 0.0; }
  100% { opacity: 1.0; }
}
	</style>
	<script type="text/javascript" src="../controllers/Monitor_ext.js?<?php  echo(rand()); ?>"></script>

 </head>
<body> 
		<div class="container-fluid py-3">
			<div class="row g-3 align-items-center mb-2">
				<div class="col-12 col-lg-8">
					<h1 class="h3 mb-1 text-center text-lg-start"><b>MONITOR DE ESTADOS PARA EXTENSIONES</b></h1>
					<div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start align-items-center">
						<div class="badge text-bg-light border fs-5" id="Titulo_ciudad"></div>
						<div class="badge text-bg-light border fs-5" id="hora-actual"></div>
						<div class="d-flex align-items-center gap-2 ms-2">
							<button id="btn-toggle-scroll" class="btn btn-danger btn-sm" title="Iniciar/Detener autoscroll">
								<i class="fa-solid fa-circle-stop me-1" id="icon-toggle-scroll"></i> <span id="txt-toggle-scroll">Scroll Detenido</span>
							</button>
							<label for="range-scroll-speed" class="form-label mb-0 small text-muted text-nowrap">Velocidad:</label>
							<input type="range" class="form-range" id="range-scroll-speed" min="1" max="10" value="5" step="1" style="width:120px;" title="Velocidad del scroll">
							<span class="badge text-bg-secondary" id="lbl-scroll-speed">5</span>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4">
					<div class="card shadow-sm">
						<div class="card-body py-3">
							<label for="Oficina" class="form-label mb-2">Oficina</label>
							<select id="Oficina" class="form-select"></select>
						</div>
					</div>
				</div>
			</div>

			<!-- Tabla de Convenciones -->
			<div class="row mb-3">
				<div class="col-12">
					<div class="card shadow-sm">
						<div class="card-body py-2">
							<div class="d-flex flex-wrap gap-3 justify-content-center align-items-center">
								<span class="fw-semibold me-2">Convenciones:</span>
								<span class="badge text-bg-danger fs-6"><i class="fa-solid fa-phone-slash me-1"></i> OFFLINE</span>
								<span class="badge text-bg-primary fs-6"><i class="fa-solid fa-phone me-1"></i> DISPONIBLE</span>
								<span class="badge text-bg-success fs-6"><i class="fa-solid fa-phone-volume me-1"></i> EN LLAMADA</span>
								<span class="badge text-bg-warning fs-6"><i class="fa-solid fa-phone fa-shake me-1"></i> TIMBRANDO</span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>
			<input type="hidden" value="<?php if(!empty($_SESSION["ses_OfcVentas"]))   {echo  $_SESSION["ses_OfcVentas"];} ?>" id="oficina_venta" readonly/>
			<div class="row g-3">
				<div class="col-12">
					<div id="estado-extension_televentas"></div>
				</div>
				<div class="col-12">
					<div id="estado-extension_transferencistas"></div>
				</div>
				<div class="col-12">
					<div id="estado-extension_cartera"></div>
				</div>
			</div>
		</div>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
     </body>
</html>