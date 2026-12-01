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
<title>Reporte de compras de clientes A y AA</title>
<link type="text/css" rel="stylesheet" href="../resources/css/bootstrap.min.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.css"/>
  <link type="text/css" rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css" />
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/comprasClientesClasificacion.js?<?php  echo(rand()); ?>"></script>
	
<style>
	html{
		font-size: 1rem
	}	
</style>
</head>
<body>
	<h5 class="text-center">COMPRAS POR CLIENTE POR CLASIFICACION</h5>
	<br>
	<div class="container" style="width: 50%">
	<table class="table table-bordered table-striped" width="50%">
		<tbody>
			<tr>
				<td>CLASIFICCION</td>
				<td>
					<select class="form-select" id="clasificacion">
						<option value="AA">AA</option>
						<option value="A">A</option>
						<option value="B">B</option>
						<option value="C">C</option>
						<option value="D">D</option>
						<option value="E">E</option>
					</select>
				</td>
			</tr>
			<tr>
				<td>OFICINAS</td>
				<td>
					<select class="form-select" id="oficinas">
						
					</select>
				</td>
			</tr>
			<tr>
				<td>SEMANAS</td>
				<td>
					<input type="number" class="form-control" id="semanas" value="4"  >
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<button class="btn btn-outline-primary btn-sm " id="consultar">Consultar <i class="fa-solid fa-arrow-right"></i></button>
				</td>
			</tr>
		</tbody>
	</table>	
	
	</div>
<div id="result" class="container-fluid"></div>
</body>
</html>