<?php
require( "../models/funciones.php" );
session_start();
Redireccionar();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
  <title>ADG: Adminsitración digital de la gestión</title>
  <meta name="robots" content="noindex, nofollow">
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../resources/icons/adg_logo.PNG" rel="icon">
  <link href="../resources/icons/adg_logo.PNG" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
   
  <!-- Vendor CSS Files 
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
-->
  
  <link href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="../resources/fontawesome-free-6.1.2-web/css/all.css" rel="stylesheet" />
  <!-- Template Main CSS File -->
  <link href="../resources/niceadmin/assets/css/style.css" rel="stylesheet">
  <link href="../lib/floating-button-actions/style.css" rel="stylesheet">
  <link href="../lib/SweetAlert2_V10/dist/sweetalert2.min.css" rel="stylesheet" />
  <link href="../resources/css/MenuContenido.css?<?php echo  rand(); ?>" rel="stylesheet" />

  <!-- =======================================================
  * Template Name: ADG
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Ago 09 2024 with Bootstrap v5.3.3
  * Author: ctdsas.com
  * License: 
  ======================================================== -->
  <style>
    .head_indicadores{
      position: sticky; /* Fija la cabecera */
      top: 0; /* Fija en la parte superior cuando se hace scroll */
      background-color: #f1f1f1; /* Color de fondo para que se vea la diferencia */
      z-index: 1; /* Asegura que la cabecera esté por encima del contenido */
    }
  </style>
</head>
<body>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="Ofi" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<input id="mes_actual" type="hidden"   value="<?php echo  date("m"); ?>" disabled >
<input id="ano_actual" type="hidden"  value="<?php echo  date("Y"); ?>" disabled >
<div class="container p-3">
	
	 <div class="alert alert-primary text-center">  <h5><i class="fa-solid fa-flag-checkered p-1"></i>INDICADORES DE VENTAS</h5></div>

	  <div class="form-group mb-3">
		<label for="oficina">Oficina venta</label>
		<select class="form-control form-control-sm" id="oficina"></select>
	  </div>
	  <div class="form-group mb-3">
		  <div class="row">
			  <div class="col-6">
			  	<label for="ano">Año</label>
				<select class="form-control form-control-sm" id="ano"></select>
			  </div>
			  <div class="col-6">
			  	<label for="mes">Mes</label>
				<select class="form-control form-control-sm" id="mes">
				  	  <option value="1">Enero</option>
					  <option value="2">Febrero</option>
					  <option value="3">Marzo</option>
					  <option value="4">Abril</option>
					  <option value="5">Mayo</option>
					  <option value="6">Junio</option>
					  <option value="7">Julio</option>
					  <option value="8">Agosto</option>
					  <option value="9">Septiembre</option>
					  <option value="10">Octubre</option>
					  <option value="11">Noviembre</option>
					  <option value="12">Diciembre</option>
				</select>			  
			  </div>
		  </div>
	  </div>
	  <button  class="btn btn-primary btn-sm" id="consultar" >Consultar <i class="fa fa-search p-1"></i></button>
	<hr>
	<div id="cargado-info" style="display: none">

	</div>
	<div class="container-fluid m-1" id="columnas" style="display: ">
		
		<div class="row">
			<!--<div class="col-md-6"><div id="result_1000" ></div></div>
			<div class="col-md-6"><div id="result_2000" ></div></div>-->
			
			<div class="col-12">
			<div id="result"></div>
			</div>
		</div>
		
	</div>


</div>
  <script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php echo (rand()); ?>"></script>
  <script src="../resources/niceadmin/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/quill/quill.js"></script>
  <script src="../resources/niceadmin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../resources/niceadmin/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/php-email-form/validate.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js"></script>
  <!-- Template Main JS File -->
  <script src="../resources/niceadmin/assets/js/main.js"></script>
<script src="../controllers/IndicadoresVentas.js?<?php echo rand(); ?>"></script>
</body>
</html>
