<?php
/*DESARROLLADO POR ING CRISTIAN BULA 09-12-2022*/
/*ACTUALIZACION ING CRISTIAN BULA 02-09-2024*/
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();

?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Notas a proveedores</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V5/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet"  href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>" />
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css">
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css">
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/Bootstrap/V5/js/bootstrap.bundle.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/notasProveedores.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
.modal-lg {
    width: 80%;
}
[data-notify] {
    z-index: 9999 !important;
}
md-toast.md-error-toast-theme {
    background-color: #3B3B3B;
    position: 'top right'
}
select option {
    color: "#000000";
}
.circle {
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    font-size: 1.4rem;
    font-weight: bold;
}
.status-s {
    background: #C8C8C8;
    color: black;
}
.status-a {
    background: #3DEC62;
    color: white;
}
.status-r {
    background: #BA0808;
    color: white;
}
.status-g {
    background: #00C5CC;
    color: white;
}
.status-d {
    background: #BF43E9;
    color: white;
}
.status-c {
    background: #0B0EBD;
    color: white;
}
/*Tipos autorizaciones*/
.tipo-n {
    background: #3DEC62;
    color: white;
}
.tipo-p {
    background: #00C5CC;
    color: white;
}
.tipo-s {
    background: #CCB600;
    color: white;
}
/*Divs stilos colores*/
.div-style {
    width: 100px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    font-size: 1.4rem;
    font-weight: bold;
}
#dvGestionSolicitudes {
    display: flex;
    flex-direction: column;
    min-width: 100%;
    overflow-x: auto;
}
/* Estilo visual para secciones */
.card-header i {
    opacity: 0.8;
}
.card-header {
    font-weight: 600;
    font-size: 0.95rem;
    color: #055160;
    Background-color: #cff4fc;
    border-color: #b6effb;
}
.table {
    border-radius: 4px;
    border: solid 1px #e6e6e6;
    font-family: Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
}
.table a {
    color: #055160;
    text-decoration: none;
}
.table thead tr th, .table tfoot tr td {
    padding: 6px 4px;
    background-color: #cff4fc;
    color: #055160;
    font-weight: bold;
    font-size: 14px;
    text-align: left;
    min-width: 30px;
    border-bottom: 2px solid #a6e1ec;
}
.table tbody tr td {
    transition: all 250ms ease-in-out;
    padding: 8px 6px;
    word-wrap: break-word;
    border-bottom: solid 1px #f1f1f1;
    font-size: 13px;
    color: #333;
}
.table tbody tr:nth-child(odd) {
    background-color: #fff;
}
.table tbody tr:nth-child(even) {
    background-color: #fafafa;
}
.table tbody tr:hover td {
    background-color: #fff;
    /* Mantiene fondo blanco */
    color: #055160;
    border-bottom: 2px solid #0dcaf0;/* Línea inferior en hover */
}
.bs-callout {
    padding: 20px;
    margin: 20px 0;
    border: 1px solid #eee;
    border-left-width: 5px;
    border-radius: 3px;
    border-left-color: #5bc0de;
}
/* Estilos cargando Hecho por Jhon */
#loaderNota {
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
#loaderNota img {
    max-width: 500px;
    height: 300px;
    margin-bottom: 10px;
}
</style>
</head>

<body>
<!--Campos ocultos de informacion -->
<input type="hidden" id="RolId" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];}?>" readonly>
<input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<!--Campos ocultos de informacion -->
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0422 - NOTAS A PROVEEDORES</div>
<ul class="nav nav-tabs" id="myTab" role="tablist">
  <!-- Tab 1: Solicitud -->
  <li class="nav-item" role="presentation" id="liSolicitud">
    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#dvSolicitud"
                type="button" role="tab" aria-controls="dvSolicitud" aria-selected="true"><i
                    class="fas fa-edit"></i>&nbsp;Solicitud</button>
  </li>
  <!-- Tab 2: Gestión -->
  <li class="nav-item" role="presentation" id="liGestion">
    <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#dvGestion" type="button"
                role="tab" aria-controls="dvGestion" aria-selected="true"><i
                    class="fas fa-check"></i>&nbsp;Gestión</button>
  </li>
</ul>
<div class="tab-content container-fluid" id="myTabContent">
  <div class="tab-pane fade show active" id="dvSolicitud" role="tabpanel" aria-labelledby="solicitud-tab">
    <div class="row"> 
      <!-- CARD SELECCIÓN DE PROVEEDOR -->
      <div class="col-lg-6">
        <div class="card mt-3 shadow-sm">
          <div class="card-header border-info"> <i class="fa-solid fa-user"></i> Selección de proveedor </div>
          <div class="card-body" >
            <div class="mb-3">
              <label class="form-label">Proveedor</label>
              <input type="text" class="form-control form-control-sm" id="txtProv" autocomplete="off">
            </div>
            <div class="mb-3">
              <label class="form-label">Código SAP</label>
              <input type="text" class="form-control form-control-sm" id="txtCodigoProv" readonly disabled>
            </div>
            <div class="mb-3">
              <label class="form-label">Valor Negocio</label>
              <input type="text" class="form-control form-control-sm" id="txtVlrNegocio" onkeypress="return vnumeros(event)">
            </div>
            <div class="mb-3">
              <label class="form-label">Soporte (Imagen JPG - JPEG - PNG)</label>
              <input type="file" class="form-control form-control-sm" id="txtImgSoporte">
            </div>
            <div class="mb-3">
              <label class="form-label">Notas</label>
              <textarea id="txtNotas" class="form-control form-control-sm notas"
              placeholder="Notas opcionales"
              style="background:#FFC; border:1px solid #FC0; border-radius:5px"></textarea>
            </div>
          </div>
        </div>
      </div>
      
      <!-- CARD DATOS CONTABLES -->
      <div class="col-lg-6">
        <div class="card mt-3 shadow-sm">
          <div class="card-header border-info"> <i class="fa-solid fa-file-invoice-dollar"></i> Datos contables </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">Cuenta Mayor</label>
              <input type="text" id="txtCuentaMayor" class="form-control form-control-sm input-notas">
            </div>
            <div class="mb-3">
              <label class="form-label">Centro Costo</label>
              <input type="text" id="txtCentroCosto" class="form-control form-control-sm input-notas">
            </div>
            <div class="mb-3">
              <label class="form-label">Centro Beneficio</label>
              <input type="text" id="txtCentroBeneficio" class="form-control form-control-sm input-notas">
            </div>
            <div class="mb-3">
              <label class="form-label">Texto 1</label>
              <input type="text" id="txtTexto1" class="form-control form-control-sm input-notas">
            </div>
            <div class="mb-3">
              <label class="form-label">Texto 2</label>
              <input type="text" id="txtTexto2" class="form-control form-control-sm input-notas">
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- BOTONES -->
    <div class="row">
      <div class="col-12 mt-3">
        <button class="btn btn-sm btn-outline-secondary" id="btnLimpiar" onclick="Limpiar()"> <i class="fa-solid fa-rotate-right"></i> Limpiar </button>
        <button class="btn btn-sm btn-outline-success" id="btnGuardar" onclick="GuardarSolicitud()"> <i class="fa-solid fa-floppy-disk"></i> Guardar </button>
      </div>
    </div>
  </div>
  <div class="tab-pane fade" id="dvGestion" role="tabpanel" aria-labelledby="gestion-tab">
    <div class="card shadow-sm mt-3">
      <div class="card-body">
        <div class="row g-2 mb-3">
          <div class="col-md-4 col-lg-2">
            <label class="form-label fw-semibold">Fecha Inicial</label>
            <input type="text" id="FhInicial" class="form-control form-control-sm" readonly>
          </div>
          <div class="col-md-4 col-lg-2">
            <label class="form-label fw-semibold">Fecha Final</label>
            <input type="text" id="FhFinal" class="form-control form-control-sm" readonly>
          </div>
          <div class="col-md-4 col-lg-2">
            <label class="form-label fw-semibold">Estado</label>
            <select id="Estado" class="form-select form-select-sm">
              <option value="">Todos</option>
              <option value="0">Activas</option>
              <option value="1">Anuladas</option>
              <option value="2">Contabilizadas</option>
            </select>
          </div>
        </div>
        <div class="row g-2 align-items-center mb-3">
          <div class="col-md-8">
            <input type="text"
          placeholder="🔍 Filtrar resultados"
          class="form-control form-control-sm"
          id="filtroTablaSolicitudes"
          autocomplete="off">
          </div>
          <div class="col-md-4 text-md-end text-center">
            <button type="button" class="btn btn-outline-success btn-sm" id="btnExportar"> <i class="fa-regular fa-file-excel"></i> Exportar Excel </button>
          </div>
        </div>
        <div id="dvGestionSolicitudes"></div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Ver Soporte -->
<div class="modal fade" id="modalSoporte" tabindex="-1" aria-labelledby="modalSoporteLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalSoporteLabel">Soporte</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center"> <img id="imgSoporte" src="" alt="Soporte" style="max-width: 100%; border:1px solid #ddd; border-radius:4px;"> </div>
    </div>
  </div>
</div>
<!-- Modal Opciones -->
<div class="modal fade" id="modalOpciones" tabindex="-1" aria-labelledby="modalOpcionesLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalOpcionesLabel">Opciones</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-6">
            <div class="card mt-3 shadow-sm">
              <div class="card-header border-info"> Datos de control </div>
              <div class="card-body">
                <input type="hidden" id="optId" class="form-control form-control-sm" readonly disabled>
                <div class="row">
                  <div class="col-6">
                    <div class="mb-3">
                      <label class="form-label">Usuario Crea</label>
                      <input type="text" id="optUsuCrea" class="form-control form-control-sm input-notas" readonly disabled>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="mb-3">
                      <label class="form-label">Fecha Crea</label>
                      <input type="text" id="optFechaCrea" class="form-control form-control-sm input-notas" readonly disabled>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-6">
                    <div class="mb-3">
                      <label class="form-label">Usuario Aprueba</label>
                      <input type="text" id="optUsuAprueba" class="form-control form-control-sm input-notas" readonly disabled>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="mb-3">
                      <label class="form-label">Fecha aprueba</label>
                      <input type="text" id="optFechaAprueba" class="form-control form-control-sm input-notas" readonly disabled>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Nota credito SAP</label>
                  <input type="text" id="optNotaCredito" class="form-control form-control-sm input-notas" readonly disabled>
                </div>
                <div class="mb-3">
                  <textarea id="optNotas" placeholder="Nota" class="form-control notas" style="background:#FFC; border: 1px solid #FC0; border-radius: 5px" readonly></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card mt-3 shadow-sm">
              <div class="card-header border-info"> Datos contables </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label">Cuenta Mayor</label>
                  <input type="text" id="optCuentaMayor" class="form-control form-control-sm input-notas">
                </div>
                <div class="row">
                  <div class="col-6">
                    <div class="mb-3">
                      <label class="form-label">Centro Costo</label>
                      <input type="text" id="optCentroCosto" class="form-control form-control-sm input-notas">
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="mb-3">
                      <label class="form-label">Centro Beneficio</label>
                      <input type="text" id="optCentroBeneficio" class="form-control form-control-sm input-notas">
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Texto 1</label>
                  <input type="text" id="optTexto1" class="form-control form-control-sm input-notas">
                </div>
                <div class="mb-3">
                  <label class="form-label">Texto 2</label>
                  <input type="text" id="optTexto2" class="form-control form-control-sm input-notas">
                </div>
                <div class="mb-3">
                  <button type="button" id="BtnUpdate" class="btn btn-sm btn-outline-success" style=""><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="BtnAnular" class="btn btn-sm btn-outline-danger"> <i class="fa-solid fa-circle-minus"></i> Anular Solicitud </button>
        <button type="button" id="BtnAprobar" class="btn btn-sm btn-outline-success"> <i class="fa-solid fa-check-circle"></i> Aprobar Solicitud </button>
      </div>
    </div>
  </div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div id="loaderNota" class="" style="display: none;"></div>
</body>
</html>