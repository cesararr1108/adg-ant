<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="yes" name="mobile-web-app-capable">
  <meta content="#000" name="theme-color">
  <meta content="#000" name="msapplication-TileColor">
  <meta content="#000" name="apple-mobile-web-app-status-bar-style">
  <meta content="Convocatoria" name="apple-mobile-web-app-title">
<title>Zonas lideres comerciales</title>
<link rel="stylesheet"  href="../resources/css/start/jquery-ui-1.9.2.custom.css">
<link rel="stylesheet"  href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet"  href="../resources/select2/css/select2.css" />
<link rel="stylesheet"  href="../resources/bdatoootstrap/bootstrap-5.0.2-dist/css/select2-bootstrap-5-theme.min.css">
<link rel="stylesheet"  href="../lib/SweetAlert2/SweetAlert2.css" >



<style>
	html{
		font-size: 0.9em
	}
	ul{
		border: 1px #87BAFF solid !important;
		border-radius: 5px !important;
		color: #1469FF;
	}
	.ui-item-hover:hover{
		background-color: #ECECEC
	}
	.ui-corner-all { border:none ; !important;}
	.datos-convocados tbody tr td{
		font-size: 0.9em
	}
	.swal2-container {
    z-index: 1060; /* Ajusta este valor según sea necesario */
}
</style>
</head>
<body class="m-0">

<input type="hidden" id="org_ses" value="<?php if(!empty($_SESSION["ses_NumOrg"] )){ echo $_SESSION["ses_NumOrg"] ;}?>" 
				   readonly/>
<input type="hidden" id="rol_ses" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"] ;}?>" 
				   readonly/>
<input type="hidden" id="tmp" value="" />


<div class="container p-2 shadow ">
   	<nav class="nav-tabs">
	  <div class="nav nav-tabs alert alert-primary p-0" id="nav-tab" role="tablist">
		<button class="nav-link active" 
				id="nav-asignar-tab" 
				data-bs-toggle="tab" 
				data-bs-target="#nav-asignar" 
				type="button" role="tab" 
				aria-controls="nav-asignar" 
				aria-selected="false">
			<i class="fa fa-plug-circle-plus "></i>&nbsp;Asignar zonas</button>
		<button class="nav-link" 
				id="nav-listar-tab" 
				data-bs-toggle="tab" 
				data-bs-target="#nav-listar" 
				type="button" role="tab" 
				aria-controls="nav-listar" 
				aria-selected="false">
			<i class="fa fa-search "></i>&nbsp;Listar</button>
	  </div>
	</nav>
	<div class="tab-content" id="nav-tabContent">
     <div class="tab-pane fade show active " id="nav-asignar" role="tabpanel" aria-labelledby="nav-asignar-tab">
        <div class="row">
            <div class="col-md-12">
             	<label class="m-1">*Oficinas de ventas</label>
				<div class="input-group mb-3">
					 <span class="input-group-text text-dark" >
						 <i class="fa fa-search"></i>
					 </span>
					<select class="form-control form-control-sm" id="Oficinas"></select>
				</div>    
            </div>
        </div>
         <div class="row">
			  <div class="col-md-12">
				<label class="m-1">*Lideres comerciales</label>
				<div class="input-group mb-3">
					 <span class="input-group-text text-dark" >
						 <i class="fa fa-search"></i>
					 </span>
					<select class="form-control form-control-sm" id="lideres-comerciales"></select>
				</div>
			  </div>
            </div><!--row-->
            <div class="row">
                <div  class="col-md-12">
                    <label class="m-1">*Zonas de ventas</label>
                
                    <select class="form-control form-control-sm" id="zonas-ventas" multiple></select>
                    
                </div>
            </div>
            <div class="row mt-2">
                <div class="col">
                    <button class="btn btn-sm btn-outline-primary" id="consultar">Guardar <i class="fa fa-save"></i> </button>
                </div>
            </div>
        </div>
        <div class="tab-pane fade show " id="nav-listar" role="tabpanel" aria-labelledby="nav-listar-tab">
            
            <div class="row">
                <div class="col-md-12">
                    <label class="m-1">*Oficinas de ventas</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text text-dark" >
                            <i class="fa fa-search"></i>
                        </span>
                        <select class="form-control form-control-sm" id="Oficinas_search"></select>
                    </div>    
                </div>
            </div>
            <div class="row mt-2">
                <div class="col">
                    <button class="btn btn-sm btn-outline-primary" id="listar">Listar <i class="fa fa-search"></i> </button>
                </div>
            </div>
            <div class="row mt-3">
                <div id="result"></div>
            </div>

        </div>

    </div>
</div>	
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js" ></script>
<script type="text/javascript" src="../lib/SweetAlert2/SweetAlert2.js"></script>
<script type="text/javascript" src="../resources/fontawesome-free-6.1.2-web/js/all.js" ></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo  rand(); ?>"></script>
<script type="text/javascript" src="../controllers/ZonasLideresComerciales.js?<?php echo  rand(); ?>"></script>
</body>
</html>