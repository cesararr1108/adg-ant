<?php 
 /*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Motivos de anulacion de pedidos </title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/MotivosCancelacionPed.js?<?php  echo(rand()); ?>"></script>
</head>

<body>
	<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
	<input type="hidden" id="id"  value="0" readonly >
	
	<table style="width: 50%" class="table table-striped table-bordered" align="center">
		
		<thead>
			<tr><th colspan="2">CREACION DE CONCEPTOS DE CANCELACION DE PEDIDOS</th></tr>
		</thead>
		<tbody>
		
			<tr>
				<td>TITULO</td>
				<td><input type="text" class="form-control" id="titulo" ></td>
			</tr>
			<tr>
				<td>ESTADO</td>
				<td>
					<select class="form-control" id="estado" >
						<option value="A">Activo</option>
						<option value="I">Inactivo</option>
					</select>
				</td>
			</tr>
			<tr>
				<td colspan="2"><button class="btn btn-success" id="guardar">GUARDAR</button></td>
			</tr>
			<tr>
				<td colspan="2" class="alert-info "><center>Buscar conceptos creados</center></td>
			</tr>
			<tr>
				<td colspan="2">
					<input type="text" class="form-control" id="filtro" placeholder="Descripcion" >
				</td>
			</tr>
			<tr>
				<td colspan="2"><button class="btn btn-primary" id="buscar">Buscar</button></td>
			</tr>
		</tbody>
		</table>
		<br>
	<h4 style="text-align:center">Listado de conceptos creados</h4>
	<br>
	<div id="result"></div>

</body>
</html>
