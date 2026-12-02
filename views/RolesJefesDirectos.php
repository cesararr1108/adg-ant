<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Roles - Jefes directos</title>
<link rel="stylesheet"  href="../resources/css/start/jquery-ui-1.9.2.custom.css">
<link rel="stylesheet"  href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet"  href="../resources/select2/css/select2.css" />
<link rel="stylesheet"  href="../lib/SweetAlert2/SweetAlert2.css" >
<style>
	html{ font-size: 0.9em }
	.swal2-container { z-index: 1060; }
</style>
</head>
<body class="m-0">
<div class="container p-2 shadow">
	<div class="alert alert-primary p-2">
		<i class="fa fa-sitemap"></i>&nbsp;Jerarquía de roles: asignar jefe directo
	</div>

	<div id="panel-asignar">
		<div class="row">
			<div class="col-md-5">
				<label class="m-1">*Rol</label>
				<select class="form-control form-control-sm" id="rol"></select>
			</div>
			<div class="col-md-5">
				<label class="m-1">*Rol del jefe directo</label>
				<select class="form-control form-control-sm" id="rol-jefe"></select>
			</div>
			<div class="col-md-2 d-flex align-items-end">
				<button class="btn btn-sm btn-outline-primary" id="asignar">Asignar <i class="fa fa-save"></i></button>
			</div>
		</div>
		<hr>
	</div>

	<div class="row">
		<div class="col-md-6">
			<input type="text" id="filtro" class="form-control form-control-sm" placeholder="Buscar por rol o jefe...">
		</div>
	</div>
	<div class="row mt-3">
		<div id="result"></div>
	</div>
</div>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js" ></script>
<script type="text/javascript" src="../lib/SweetAlert2/SweetAlert2.js"></script>
<script type="text/javascript" src="../resources/fontawesome-free-6.1.2-web/js/all.js" ></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../controllers/RolesJefesDirectos.js?<?php echo rand(); ?>"></script>
</body>
</html>
