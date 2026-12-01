<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/2512/2512272.png">
<meta charset="utf-8">
<title>Tipos de reuniones</title>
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
		  <div class="card-header alert-primary text-center"><h6>CREACIÓN / MODIFICACIÓN DE TIPOS DE REUNIONES</h6></div>
		  <div class="card-body">

			  <div class="row mb-2">
				<div class="col ">
					<label>Tipo</label>
				  <input type="text" id="tipo" class="form-control " maxlength="80" placeholder="Descripcion del tipo"  >
				</div>
				<div class="col ">
					<label>Estado</label>
				  <select class="form-control" id="estado">
					  <option value="1">Activo</option>
					  <option value="0">Inactivo</option>
				  </select>
				</div>
			  </div>
			  <div class="row mb-2">
				<div class="col-md-6">
				  <label>Es obligatorio</label>
				  <select class="form-control" id="obligatoria">
					   <option value="N">No</option>
					   <option value="S">Si</option>
				  </select>
				</div>
				<div class="col-md-6">
					<label>Dia maximo </label>
					<input type="number" class="form-control" placeholder="" value="0" id="dias_gracia"   >
				</div>
			  </div>
			  <div class="row mb-2">
			  	<div class="col">
				   <label>N° min</label> 
					<input class="form-control" id="n_min"  type="number" value="0">
				</div>
				 <div class="col">
					<label>Color</label>
					<div class="input-group mb-3">
						
						<span class="input-group-text text-primary">
							<i class="fa-solid fa-fill-drip"></i>
						</span>
						<input type="color" size="10" class="form-control form-control-color" id="color" value="#4154f1" title="">
					</div>
					  
				 </div>
			  </div>
			 <div  class="row ">
				<div class="col mb-2">
					<button class="btn btn-sm btn-outline-secondary" id="nuevo"><i class="fa fa-file "></i> Nuevo</button>
					<button class="btn btn-sm btn-outline-success " id="guardar"><i class="fa fa-save "></i> Guardar</button> 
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
<script type="text/javascript" src="../controllers/TiposReuniones.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>