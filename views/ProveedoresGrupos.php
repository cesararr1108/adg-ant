<?php session_start(); ?>
<!doctype html>
<html><head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<link rel="shortcut icon" href="">
<meta charset="utf-8">
<title>Proveedores y grupos</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
<link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
<link rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>
<link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
<link rel="stylesheet" href="../resources/select2/css/select2.css">


<style>
	html{
		font-size: 1rem	
	}

</style>
</head>

<body >
<input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>

<div class="container-fluid">

      <div class="row">
        <div class="col">

          <div class="card shadow">
            <div class="card-body">
              <h4 class="card-title mb-3 alert-primary alert p-1 fs-6">0313-Proveedores y grupos de articulos</h4>

              <!-- Default Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered alert alert-primary p-0" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="bi bi-search"></i>&nbsp; Búscar y asociar</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="bi bi-calendar-date"></i>&nbsp;Consultar</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active mb-1" id="home" role="tabpanel" aria-labelledby="home-tab">
					<div class="row mb-2 p-1">
						<div class="col">
							<div class="card p-1">
								<div class="card-title"><i class="bi bi-truck"></i> &nbsp;Proveedor</div>
								<div class="card-body" style="height: 100vh; max-height: 150px; overflow: auto">
									<select  id="proveedores" class="form-control mb-3"></select><br><br>
									<label class="mb-2">Nombre del proveedor</label>
									<input type="text" class="form-control" id="nombre" name="nombre"  >
								</div>
							</div>
						</div>
						<div class="col">
							<div class="card p-1">
								<div class="card-title"><i class="bi bi-columns-gap"></i> &nbsp;Grupo de articulo</div>
								<div class="card-body" style="height: 100vh; max-height: 150px; overflow: auto">
									<select class="form-select" id="grupos" multiple ></select>
								</div>
								
							</div>						
						</div>
					</div>
					</div>
				  
					<div class="row mb-2">

						<div class="col text-center">
							<button class="btn btn-outline-danger btn-block" id="asociar"><i class="bi bi-arrow-left-right"></i> &nbsp;Asociar </button>
						</div>
					</div>
					<div class="row">
						<div class="col mb-1">
							<input type="text" class="form-control" id="filtros" >
						</div>
  						<div id="list-asociados"></div>
                	</div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                  Nesciunt totam et. Consequuntur magnam aliquid eos nulla dolor iure eos quia. Accusantium distinctio omnis et atque fugiat. Itaque doloremque aliquid sint quasi quia distinctio similique. Voluptate nihil recusandae mollitia dolores. Ut laboriosam voluptatum dicta.
                </div>
              </div><!-- End Default Tabs -->

            </div>
          </div>	
		  </div>
	 </div>

</div>

<script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script src="../controllers/humana/Storage.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"	></script>
<script src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../controllers/ProveedoresGrupos.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>