<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Presupuesto de Compra</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<style>
	.swal2-popup {
		font-size: 1.5rem !important;
	}
</style>	
</head>
<body>
	
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>
<input type="hidden" id="oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<input type="hidden" id="tmp" value="" readonly>
	
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0311 - PRESUPUESTO DE COMPRAS</div>
<div class="container-fluid mt-3">
  
<div class="panel with-nav-tabs panel-info">
<div class="panel-heading">
    <ul class="nav nav-tabs">
        <li class="active "><a href="#presupuesto" data-toggle="tab" class="text-left"><i class="glyphicon glyphicon-plus-sign col-sm-1 m-1"></i>Presupuesto</a></li>
        <li id="liseguimiento" >
			<a href="#seguimiento" data-toggle="tab" class="text-left"><i class="glyphicon glyphicon-eye-open col-sm-1 m-1"></i>Seguimiento</a>
		</li>
    </ul>
</div>
<div class="panel-body">
<div class="tab-content">
    <div class="tab-pane fade in active" id="presupuesto">

		  <div class="form-group row">
			<label for="centros" class="col-sm-2 col-form-label">Centro</label>
			<div class="col-sm-10">
			  <select class="form-control" id="centros">
				
			  </select>
			</div>
		  </div>
		  <div class="form-group row">
			<label for="anio" class="col-sm-2 col-form-label">Año</label>
			<div class="col-sm-10">
			  <select class="form-control" id="anios"></select>
			</div>
		  </div>
		  <div class="form-group row">
			<label for="anio" class="col-sm-2 col-form-label">Mes</label>
			<div class="col-sm-10">
			   <select class="form-control" id="meses"></select>
			</div>
		  </div>
		  <div class="form-group row">
	
			<div class="col-sm-12">
			  <button class="btn btn-sm btn-warning" id="iniciar"><i class="glyphicon glyphicon-play m-1"></i>Iniciar</button>
				<button class="btn btn-sm btn-success" id="guardar"><i class="glyphicon glyphicon-save m-1"></i>Guardar</button>
			</div>
		  </div>
	
		
		<div id="" class="card">
			<div class="card-title"></div>
		    <div class="card-body">
			   
				<div id="tabla-presupuesto"></div>
			</div>
		</div>
		
	</div>
    <div class="tab-pane  " id="seguimiento">
		
		<table class="table table-sm">
		
			<tbody>
				<tr>
					<td>Centro</td>
					<td>
						<select class="form-control" id="s_centros"></select>
					</td				
				</tr>
				<tr>
				  <td>Año</td>
				  <td><select class="form-control" id="s_anios"></select></td>
				</tr>
				<tr>
				  <td>Mes</td>
				  <td><select class="form-control" id="s_meses"></select></td>
				</tr>
				<tr>
				  	<td colspan="2">
						<button class="btn btn-sm btn-primary" id="buscar">Buscar <i class="glyphicon glyphicon-search m-1"></i></button>
					</td>	
				</tr>
			</tbody>
		</table>
		<h4><span id="n_reg"></span> &nbsp; Resultados</h4>
		<div id="result"></div>
	</div>
</div>
</div>
	
</div>

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>	
<script type="text/javascript" src="../controllers/PresupuestoCompras.js?<?php  echo(rand()); ?>"></script>
</body>
</html>