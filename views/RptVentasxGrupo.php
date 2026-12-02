<?php
/*DESARROLLADO POR ING CRISTIAN BULA 2023-05-29*/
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
<title>Ventas por grupo de articulos</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css" >
<link href="../lib/exportar_html_excel/dist/css/tableexport.css" rel="stylesheet" type="text/css">
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="../lib/exportar_html_excel/FileSaver.min.js"></script>	
<script src="../lib/exportar_html_excel/Blob.min.js"></script>
<script src="../lib/exportar_html_excel/xls.core.min.js"></script>
<script src="../lib/exportar_html_excel/dist/js/tableexport.js"></script>
<script type="text/javascript" src="../controllers/RptVentasxGrupo.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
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
</style>
</head>
<body>
<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<input type="hidden" id="NitPro" value="<?php if(!empty($_SESSION["ses_NitPro"])){ echo $_SESSION["ses_NitPro"];}?>" readonly>	
	
<table class="table" width="100%" id="tbConsultaPrincipal">
  <thead>
    <tr>
      <th colspan="2">REPORTE DE VENTAS POR GRUPO DE ARTICULOS POR FECHAS</th>
    </tr>
  </thead>
  <tbody>
	<tr>
      <td>OFICINA</td>
      <td>
		  <div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-building"></i></span>
			  <select id="slcOficina" class="form-control" aria-describedby="basic-addon1"></select>
          </div>
	  </td>
    </tr>
    <tr>
      <td>GRUPO</td>
      <td>
		  <div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-bolt"></i></span>
			  <select id="slcGrupo" class="form-control" aria-describedby="basic-addon1"></select>
          </div>
	  </td>
    </tr>
    <tr>
      <td>FECHA INICIAL</td>
      <td>
		<div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-calendar-days"></i></span>
          <input type="text" id="txtFechaIni" class="form-control" placeholder="Fecha inicial" aria-describedby="basic-addon1">
        </div>
	  </td>
    </tr>
    <tr>
      <td>FECHA FINAL</td>
      <td>
		<div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-calendar-days"></i></span>
          <input type="text" id="txtFechaFin" class="form-control" placeholder="Fecha final" aria-describedby="basic-addon1">
        </div>
	  </td>
    </tr>
	<tr>
		<td colspan="2">
			<button type="button" id="btnConsultar" class="btn btn-default btn-sm">
			  <span class="fa-brands fa-searchengin" aria-hidden="true"></span> Consultar
			</button>
		</td>
	</tr>	
  </tbody>
</table>
	
<div id="dvResultMateriales"></div>	
<div class="alert alert-warning" role="alert" id="dvInfo">
<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
<span class="sr-only">Información:</span> Acceso restringido a esta información. Consulte al administrador
</div>
</body>
</html>