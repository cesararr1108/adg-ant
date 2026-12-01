<?php
include( '../models/funciones.php' );
session_start();
Redireccionar();
/*
 @Autor: Christian Bula 
 @Telefono : 3135309813
 @Fecha : 2024-05-07 
*/
?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Envio de información a proveedores.</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.min.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?1905557934"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/InformacionProveedores.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1rem !important;
}
.contenedor {
    max-width: 100%;
    height: 450px;
    overflow-x: auto;
    overflow-y: auto;
    box-sizing: border-box;
    padding: 10px;
}
.contenedor::-webkit-scrollbar {
-webkit-appearance: none;
}
.contenedor::-webkit-scrollbar:vertical {
width:10px;
}
.contenedor::-webkit-scrollbar-button:increment, .contenedor::-webkit-scrollbar-button {
display: none;
}
.contenedor::-webkit-scrollbar:horizontal {
height: 10px;
}
.contenedor::-webkit-scrollbar-thumb {
background-color: #CBE2EE;
border-radius: 20px;
border: 2px solid #f1f2f3;
}
.contenedor::-webkit-scrollbar-thumb:hover {
cursor: pointer;
background-color: #8FCAEB;
}
.contenedor::-webkit-scrollbar-track {
border-radius: 10px;
}
</style>
</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0633 - INFORMACIÓN DE PROVEEDORES</div>
<div class="card-body">
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabConfiguracion" data-bs-toggle="tab" data-bs-target="#dvConfiguracion" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="fa-solid fa-gears"></i> Configuración</button>
    </li>
  </ul>
  <div class="tab-content " id="borderedTabContent">
    <div class="tab-pane fade show active" id="dvConfiguracion" role="tabpanel">
      <div class="row">
        <div class="col-md-4">
          <div class="card" >
            <div class="card-header alert-info">AGREGAR PROVEEDORES</div>
            <div class="contenedor">
              <div class="form-floating mb-1">
                <input  type="text" class="form-control text-uppercase" id="txtProveedor" placeholder="prueba" autocomplete="off">
                <label for="txtProveedor">Nombre Proveedor</label>
              </div>
              <div class="form-floating mb-1">
                <input type="text" class="form-control text-uppercase" id="txtCorreos" placeholder="">
                <label for="txtCorreos">Correos Electrónicos separados por (;)</label>
              </div>
              <div class="input-group mb-1">
                <div class="form-floating" style="flex:1;">
                  <select class="form-select" id="slcFormato" aria-label="">
                    <?php if ($_SESSION["ses_NumOrg"] == '2000') { ?>
                    <option value="1" selected>1.Formato xls corto</option>
                    <option value="2">2.Formato xls largo</option>
                    <?php } elseif ($_SESSION["ses_NumOrg"] == '1000') { ?>
                    <option value="3" selected>3.Formato Multidrogas extendido</option>
                    <option value="4">4.Formato Multidrogas</option>
                    <?php } ?>
                  </select>
                  <label for="slcFormato">Tipo de formato</label>
                </div>
                <button class="btn btn-outline-info" type="button" id="btnInfoFormato" title="Ver columnas del formato"><i class="fa-solid fa-circle-info"></i></button>
              </div>
              <div class="form-floating mb-1">
                <select class="form-select" id="slcInventario" aria-label="">
                  <option value="S" selected>Si</option>
                  <option value="N">No</option>
                </select>
                <label for="slcInventario">Enviar Inventario?</label>
              </div>
				<hr>
              <div class="form-floating mb-3">
                <select id="slcGrupoArticulo" class="form-control text-uppercase" multiple style="width:100%;">
                </select>
              </div>
              <div class="mb-3 text-center">
                <button class="btn btn-sm btn-outline-success" id="btnGuardar"><i class="fa-regular fa-floppy-disk"></i> Guardar</button>
                <button class="btn btn-sm btn-outline-dark" id="btnLimpiar"><i class="fa-regular fa-file"></i> Limpiar</button>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-8">
          <div class="card">
            <div class="card-header alert-info">LISTADO DE PROVEEDORES</div>
            <div id="dvResult" class="contenedor"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
