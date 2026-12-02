<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<script type="application/javascript" src="../../controllers/humana/funciones_humana.js?<?php  echo(rand()); ?>"></script>
<script type="application/javascript" src="../../controllers/humana/HumDependencias.js?<?php  echo(rand()); ?>"></script>
<title>Dependencias</title>
</head>

<body>

	<input type="hidden" id="Org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
	<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
	<input type="hidden" readonly id="id_user_select" >
	<div class="container-fluid">
	    <div class="row">
		<div class="col-xs-6 col-sm-6 col-md-4">
			<form>
				<div class="alert alert-primary"  role="alert">
				  Usuarios ADG 
				</div>
			 	<input class="form-control" type="text" id="TxtUsuario" placeholder="Nombre de usuario" >
				<hr>
				<div id="usuarios_list" class="border" style="max-height:500px; overflow: auto">
				</div>
			</form>
		</div>
		<div class="col-xs-6 col-sm-6 col-md-4">
			<div class="alert alert-success" role="alert">
			 Jefes de Areas
			</div>
			<input class="form-control" type="text" id="TxtJefe" placeholder="Nombre de jefe" >
			<hr>
			<div id="jefe_list" class="border" style="max-height:500px; overflow: auto">
			</div>			
		</div>
		<div class="col-xs-12 col-sm-12 col-md-4">
			<div class="alert alert-warning" role="alert">
			  Dependencias
			</div>
			<div class="border" id="dependencias_list" style="max-height:500px; overflow: auto">
			   
			</div>
		</div>
		</div>
	</div>
</body>
</html>
