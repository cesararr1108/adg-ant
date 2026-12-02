<?php
session_start();
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Plan de crecimiento roma</title>
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.css">
</head>

<style>
.vendedor {
    font-family: "Gill Sans", "Gill Sans MT", "Myriad Pro", "DejaVu Sans Condensed", Helvetica, Arial, sans-serif;
    font-size: 18px;
    text-align: left;
    font-weight: 800;
}
.swal2-popup {
    font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
html {
    font-size: 0.8rem
}
.nav-tabs-primary {
    padding : 5px 3px;
    background-color: #D9EDF7;
    color: #31708F;
    font-weight : bold;
    font-size : 14px;
    text-align: justify;
    min-width : 30px;
}
.handsontable th {
    color: #31708F !important;
    background: #cff4fc !important;
    font-weight : bold;
!important;
}
</style>

<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0603 - PLAN DE CRECIMIENTO ROMA</div>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";} ?>"/>
<input type="hidden" id="codigo_sap" value="<?php if(!empty($_SESSION["ses_CodSap"] )) { echo $_SESSION["ses_CodSap"];}else{ "0";}?>"/>
<input type="hidden" id="login" value="<?php if(!empty($_SESSION["ses_Login"] ))  { echo $_SESSION["ses_Login"];}else{ "0";} ?>"/>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="zona" readonly />
<div class="card-body"> 
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabSeguimiento" data-bs-toggle="tab" data-bs-target="#dvSeguimiento" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-solid fa-person-running"></i> Seguimiento</button>
    </li>
    <?php 
      if($_SESSION["ses_RolesId"] == 1 || $_SESSION["ses_RolesId"] == 118){
        echo  '<li class="nav-item" role="presentation">
                <button class="nav-link" id="tabCargaCSV" data-bs-toggle="tab" data-bs-target="#dvCargaCSV" type="button" role="tab" aria-controls="dvCargaCSV" aria-selected="false"><i class="fa-solid fa-file-csv"></i> Cargar CSV</button>
               </li>';
      }
    ?>

  </ul>
  <div class="tab-content pt-2" id="borderedTabContent">
    <div class="tab-pane fade show active" id="dvSeguimiento" role="tabpanel" aria-labelledby="home-tab">
      <div id="dvSegContent1">
        <table class="form-new" border="0" cellpadding="4" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th colspan="9">PLANES DE CRECIMIENTO</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="9" ><span class="vendedor" id="vendedor"></span></td>
            </tr>
            <tr>
              <td>AÑO</td>
              <td><select class="form-select form-select-sm" id="anio_vigencia" >
                </select></td>
            </tr>
            <tr>
              <td>BUSCAR</td>
              <td><input id="filtro" class="form-control form-control-sm" type="text" size="40" placeholder="FILTRO DE BÚSQUEDA" /></td>
            </tr>
            <tr>
              <td colspan="2"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                  <button class="btn btn-outline-secondary" id="btnConsultar"><i class="fa-solid fa-magnifying-glass"></i> Consultar</button>
                  <button class="btn btn-outline-success" id="btnExportar"><i class="fa-solid fa-file-excel"></i> Exportar</button>
                </div></td>
            </tr>
          </tbody>
        </table>
        <div id="tabla-container"></div>
        <div id="handsontable"></div>
      </div>
    </div>

    <!-- =================== NUEVA PESTAÑA: CARGA DE CSV =================== -->
    <div class="tab-pane fade" id="dvCargaCSV" role="tabpanel" aria-labelledby="tabCargaCSV">
      <div class="alert alert-secondary">
        <b>Formato esperado del CSV</b> (primera fila = encabezados, separador coma):<br>
        <code>ANIO,ORGANIZACION,CODIGO_SAP,CUOTA_1,PCJ_1,CUOTA_2,PCJ_2,FECHA_INICIAL,FECHA_FINAL,DESCRIPCION</code><br>
        Fechas en formato <code>AAAA-MM-DD</code> o <code>DD/MM/AAAA</code>. Si <code>ORGANIZACION</code> viene vacío se usa la organización de la sesión actual.
      </div>

      <div class="row g-2 align-items-center mb-2">
        <div class="col-auto">
          <input type="file" class="form-control form-control-sm" id="csvFile" accept=".csv" />
        </div>
        <div class="col-auto">
          <button class="btn btn-outline-primary btn-sm" id="btnPreviewCSV"><i class="fa-solid fa-eye"></i> Previsualizar</button>
        </div>
        <div class="col-auto">
          <button class="btn btn-outline-secondary btn-sm" id="btnPlantillaCSV"><i class="fa-solid fa-download"></i> Descargar plantilla</button>
        </div>
        <div class="col-auto">
          <button class="btn btn-success btn-sm" id="btnGuardarCSV" disabled><i class="fa-solid fa-floppy-disk"></i> Guardar en base de datos</button>
        </div>
      </div>

      <div id="csvValidacionContainer"></div>
      <div id="handsontableCSV"></div>
      <div id="csvResultadoContainer" class="mt-2"></div>
    </div>
    <!-- ================= FIN NUEVA PESTAÑA: CARGA DE CSV ================= -->

  </div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual"></div>
</body>
<!-------------------------------------------------------------------------------------------------------------->
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?1905557934"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/handsontable/dist/languages/es-MX.js"></script>
<!-- Nueva dependencia: parseo de CSV en el navegador -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
<script type="text/javascript" src="../controllers/PcrecimientoRoma.js?<?php  echo(rand()); ?>"></script>
</html>