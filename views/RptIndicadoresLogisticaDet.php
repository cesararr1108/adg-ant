<?php 
 header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
 header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<meta charset="utf-8">
	<title>Indicadores de logistica detallado</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	
    <link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
	<script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
    <script type="text/javascript" src="../controllers/RptIndicadoresLogisticaDet.js?<?php  echo(rand()); ?>"></script>
	
	
	<style>
	
		.datos tbody tr td{
			padding: 1px;
		}	
		.datos thead tr th{
			font-size: 0.8em;
			padding: 1px;
		}	
		.datos tbody tr:focus{
		 	background-color: #3181FC; color: #FFFFFF;	
		}
		.resaltado{
			padding: 2px;
			border: 1px solid #23B100;
			text-decoration: underline;
			font-weight: 700;
			background-color: #006311;
			color: #ffffff;
		}
		.text-danger{
			color: #C72023;
		}
	</style>
	
</head>
<body>
	
 <input type="hidden" id="Organizacion" disabled readonly>
	
<div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">
		<ul class="nav nav-tabs">
			<li class="active"><a href="#dvdiario" data-toggle="tab">Indicador diario   </a></li>
			<li class=""><a href="#dvhistoria" data-toggle="tab">Historial</a></li>
		</ul>
	</div>
	<div class="panel-body">
	<div class="tab-content">
    	<div class="tab-pane fade in active" id="dvdiario">
		
			 <table class="form" align="center" width="100%">
			  <thead>
			   <tr>
				<th colspan="3">INDICADORES DE GESTION DE LOGISITA</th> 
			   </tr>
			  </thead>
			  <tbody>
			   <tr>
				<td>Almacen</td>
				<td><select id="Almacen" class="form-control"></select></td>
				  
			   </tr>
			   <tr>
				  
				<td><label class="control-label">Calcular indicador </label> <input type="checkbox" id="calcular_ind" class="checkbox" /> </td>
				<td> <input type="text" readonly id="fecha_calculo"  class="form-control" /></inpu> </td>
			   </tr>

			   <tr>
				<td colspan="2" align="center">
				   <button class="btn btn-default" id="separacion">
					 <img src="../resources/icons/ind-det-sep.png" width="70px"  height="65px"></br><b>SEPARACION</b>
				   </button>
				   <button class="btn btn-default" id="factura">
					<img src="../resources/icons/ind-det-fact.png" width="70px"  height="65px"></br><b>FACTURACION</b>
				   </button> 
				   <button  class="btn btn-default" id="empaque">
					 <img src="../resources/icons/ind-det-emp.png" width="70px" height="65px"></br><b>EMPAQUE</b>
				   </button>  
				   <button  class="btn btn-default" id="despacho">
					 <img src="../resources/icons/ind-det-desp.png" width="70px" height="65px"></br><b>DESPACHOS</b>
				   </button> 
				</td>
			   </tr>
			  </tbody>
			 </table>	
			
			<hr>
		 <div class="alert alert-default text-center"><h4 id="des_ind"></h4></div>
		 <div id="Result"></div>
		</div>

		<div class="tab-pane fade" id="dvhistoria">
			
			<table class="form" align="center" width="100%">
			  <tbody>
				   <tr>
					<td>Almacen</td>
					<td><select id="AlmacenHis" class="form-control"></select></td>
				   </tr>
				   <tr>
					<td>Fecha inicio</td>
					<td><input type="text" class="form-control" id="fh_ini" readonly placeholder="fecha Inicio"></td>
				   </tr>
				   <tr>
					<td>Fecha final</td>
					<td><input type="text" class="form-control" id="fh_fin" readonly placeholder="fecha Final"></td>
				   </tr>
				  <tr>
				  	<td colspan="2">
						<button class="btn btn-success" id="historial"><i class="glyphicon glyphicon-search"></i> Buscar</button>  
					</td>
				  </tr>
			 </tbody>
			</table>			
			<hr>
			<div id="result_historia"></div>
		</div>
	 </div>
  </div>	
</div>
 </br>


		


</body>
</html>
