<?php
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
<title>Carga de pedidos planos - varios clientes</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<!--<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >-->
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
<script src="https://code.highcharts.com/highcharts.js"></script> 
<script src="https://code.highcharts.com/modules/exporting.js"></script> 
<script src="https://code.highcharts.com/modules/export-data.js"></script> 
<script src="https://code.highcharts.com/modules/accessibility.js"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/PedidosPlano.js?<?php  echo(rand()); ?>"></script>
<style></style>
</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0114 - PEDIDOS WEB PLANO</div>
<input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="CodigoSAP" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
<input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<input type="hidden" id="txt_lista" class="form-control" readonly>
<input type="hidden" id="txt_nit" class="form-control"  readonly>
<div class="card">
  <div class="card-header alert-info">CARGA DE PEDIDOS WEB PLANOS - MULTICLIENTE</div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-12">
        <div class="input-group mb-3">
          <input type="file" id="filename" name="filename" class="form-control"/>
          <div class="input-group-text" role="button">
            <label for="slcEvento">Integración?&nbsp;</label>
            <input class="form-check-input mt-0" type="checkbox" value="" id="slcEvento">
          </div>
          <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fa-solid fa-circle-info"></i> Info</button>
          <button class="btn btn-outline-success" id="btnProcesar"><i class="fa-regular fa-paper-plane"></i> Procesar</button>
          <button class="btn btn-outline-secondary" id="btnLimpiar"><i class="fa-regular fa-file"></i> Nuevo</button>
        </div>
      </div>
    </div>
    <hr>
    <div class="row">
      <div class="col-md-6" id="dvData1"></div>
      <div class="col-md-6" id="dvData2"></div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Estructura de archivo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning"><i class="fa-solid fa-circle-info"></i> <b>Información importante</b><br>
          <b>1.</b> Tenga presente que de la configuración del código SAP depende la determinación la oficina de ventas, lista de precios y las condiciones generales.<br>
          <b>2.</b> Recuerde que el archivo debe ser CSV delimitado por comas (,) con la estructura descrita a continuación<br>
          <b>3.</b> En caso de haber codigos de producto repetidos para un mismo cliente, el sistema los agrupará y sumará las cantidades</div>
        <ol class="list-group list-group-numbered">
          <li class="list-group-item">Código SAP</li>
          <li class="list-group-item">Código Material</li>
          <li class="list-group-item">Cantidad</li>
        </ol>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>