<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/2512/2512272.png">
<meta charset="utf-8">
<title>Causales PQRS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
<link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>
<style>

.encabezado_data {
    position: sticky;
    top: 0;
}
	
</style>
</head>

<body >
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])){echo $_SESSION["ses_NumOrg"];} ?>"  readonly disabled/>	
<input type="hidden" id="id" value="0" readonly> 
 <div class="container-fluid p-2">
	<div class="card">
		  <div class="card-header alert-primary text-center"><h6>CREACIÓN / MODIFICACIÓN DE CAUSALES PQRS</h6></div>
		  <div class="card-body">
			 <div class="row">
				<div class="col  p-2">
					<select id="oficinas" class="form-control"></select>
				 </div>
			  </div>
			  <div class="row">
				<div class="col p-2">
				  <input type="text" id="causal" class="form-control p-2" maxlength="100" placeholder="Descripcion causal">
				</div>
				<div class="col p-2">
				  <select class="form-control p-2" id="procesos">

				  </select>
				</div>
			  </div>
			 <div  class="row">
				<div class="col p-2">
					<button class="btn btn-default m-1 btn-sm" id="nuevo"><i class="fa fa-file m-2"></i> Nuevo</button>
					<button class="btn btn-success m-1 btn-sm" id="guardar"><i class="fa fa-save m-2"></i> Guardar</button>
				 </div>
			  </div>
		  </div>
		  <div class="card-footer">
			  <div id="resultados"></div>
		  </div>
	  </div>	
	</div>
  	


<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
<script type="text/javascript" src="../controllers/CausalesPqrs.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>