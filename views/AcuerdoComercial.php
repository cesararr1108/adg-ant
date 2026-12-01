<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Acuerdos comerciales</title>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php echo (rand()); ?>" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css">
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php echo (rand()); ?>">
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php echo (rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php echo (rand()); ?>"></script> 
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/AcuerdoComercial.js?<?php  echo(rand()); ?>"></script>
<style>
.bag-info {
    background-color: #cff4fc !important;
}
#loaderCRM {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background-color: rgba(255, 255, 255, 0.8);
    display: none;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}
#loaderCRM img {
    max-width: 500px;
    height: 300px;
    margin-bottom: 10px;
}
</style>
</head>

<body>
<!--Modal pdf-->
<input type="hidden" id="RolId" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];}?>" readonly>
<input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<div class="modal fade" id="ModalPDF" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" style="min-width: 70%;">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-green">VISUALIZACION DE DOCUMENTO</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="ContenidoPDF"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="Organizacion" value="<?php  if(!empty($_SESSION["ses_NumOrg"])){ echo $_SESSION["ses_NumOrg"];}else{ echo 0;}?>" readonly>
<div class="container-fluid">
  <div id="tituloModuloCRM" class="alert alert-info mt-2" style="font-weight: 500;"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0123 - ADMINISTRACIÓN Y SEGUIMIENTO DE ACUERDOS COMERCIALES</div>
  <div class="row">
    <div class="col-2">
      <select id="anio" class="form-select form-select-sm">
      </select>
    </div>
    <div class="col-2">
      <select id="Oficinas" class="form-select form-select-sm">
      </select>
    </div>
    <div class="col-2">
      <select id="zona" class="form-select form-select-sm">
      </select>
    </div>
    <div class="col-2">
      <input type="text" placeholder="filtro de busqueda" size="60" class="form-control form-control-sm" id="filtro" name="filtro">
    </div>
    <div class="col-2">
      <button type="button" class="btn btn-outline-info btn-sm " id="btnExportar" onClick="ConsultarAcuerdos();"> <i class="fa-solid fa-magnifying-glass"></i> Consultar </button>
      <button type="button" class="btn btn-outline-success btn-sm " id="btnExportar" onClick="Exportar('dvResult')"> <i class="fa-regular fa-file-excel"></i> Exportar </button>
    </div>
  </div>
  <div id="dvResult"></div>
</div>
<!------------------------------------------------------------------------------------------------> 
<!-- LOADING DEL MÓDULO -->
<div id="loaderCRM" class="" style="display: none;"></div>
</body>
</html>
