<?php
session_start();
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
///echo $_SESSION["ses_NitPro"];
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Reporte de comparacion de precios de venta</title>
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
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
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/ComparaPrecios.js?<?php  echo(rand()); ?>"></script>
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
</style>

<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0314 - COMPARA PRECIOS</div>
<input type="hidden" id="rol"         value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";} ?>"/>
<input type="hidden" id="codigo_sap"  value="<?php if(!empty($_SESSION["ses_CodSap"] )) { echo $_SESSION["ses_CodSap"];}else{ "0";}?>"/>
<input type="hidden" id="login"       value="<?php if(!empty($_SESSION["ses_Login"] ))  { echo $_SESSION["ses_Login"];}else{ "0";} ?>"/>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden"  id="zona" readonly />
<div class="card-body">   
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabSeguimiento" data-bs-toggle="tab" data-bs-target="#dvSeguimiento" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-solid fa-person-running"></i> Consulta</button>
    </li>
  </ul>
  <div class="tab-content pt-2" id="borderedTabContent">
    <div class="tab-pane fade show active" id="dvSeguimiento" role="tabpanel" aria-labelledby="home-tab">
      <div id="dvSegContent1">
        <table class="form"  width="100%">
          <thead>
            <tr>
              <th colspan="2">REPORTE DE COMPARACIÓN DE PRECIOS DE VENTAS.</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>ORGANIZACIÓN</td>
              <td><select class="form-control" id="slcOrganizacion" >
                </select></td>
            </tr>
            <tr>
              <td>LISTA</td>
              <td><select class="form-control" id="slcLista" >
                </select></td>
            </tr>
            <tr>
              <td>GRUPO ARTICULO</td>
              <td><select class="form-control" id="slcGrupo" multiple style="width:100%">
                </select></td>
            </tr>
			<tr>
              <td>CODIGO DE MATERIAL</td>
              <td><input type="text" class="form-control" id="txtCodigoMaterial"></td>
            </tr>
            <tr>
              <td colspan="2"><button class="btn btn-outline-secondary" id="Consultar"><i class="fa-solid fa-magnifying-glass"></i> Consultar</button>
				<button class="btn btn-outline-success" id="Exportar"><i class="fa-solid fa-file-excel"></i> Exportar</button></td>
            </tr>
          </tbody>
        </table>
        <div id="resultados"></div>
      </div>
    </div>
  </div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual"></div>
</body>
</html>