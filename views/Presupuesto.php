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
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Presupuesto</title>
	
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?1020170106"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?1452955207"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?386922672" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?1367598232" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script> 
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?1071491949"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?997622662"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/IngresoPresupuesto.js?<?php  echo(rand()); ?>"></script>	
<style>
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
</head>
<body>
	<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0107 - INGRESO DE PRESUPUESTO</div>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"]))  { echo $_SESSION["ses_NumOrg"];} ?>"  readonly>
<input type="hidden" id="TxtRolId"     value="<?php if(!empty($_SESSION["ses_RolesId"])) { echo $_SESSION["ses_RolesId"];} ?>" readonly>
<input type="hidden" id="TxtIdu"       value="<?php if(!empty($_SESSION["ses_Id"]))      { echo $_SESSION["ses_Id"];} ?>"      readonly>
<input type="hidden" id="TxtCodSap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )) { echo $_SESSION["ses_CodSap"] ;} ?>" readonly>
<table width="100%" border="0" class="form-new" align="center">
  <thead>
    <tr>
      <th colspan="9">PRESUPUESTO POR CLIENTES</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>OFICINA</td>
      <td><select name="SlcOficina" class="form-control" id="SlcOficina">
        </select></td>
    </tr>
    <tr>
      <td>ZONA VENTAS</td>
      <td><select name="txtZonas" class="form-control" id="txtZonas">
        </select></td>
    </tr>
    <tr>
      <td>MES</td>
      <td><select id="meses" class="form-control">
        </select></td>
    </tr>
    <tr>
      <td>AÑO</td>
      <td><select id="ano" class="form-control">
        </select></td>
    </tr>
    <tr>
      <td colspan="2" >
		  <button class="btn btn-outline-success" id="btn_consultar"><i class="fa-solid fa-magnifying-glass"></i> Consultar</button>
	  </td>
    </tr>
  </tbody>
</table>
<div class="alert alert-warning"><i class="fa-regular fa-bell fa-shake"></i>&nbsp;<B>IMPORTANTE!</B> El ingreso de presupuesto por cliente esta activo hasta el dia 2 de cada mes.</div>
<div id="result"></div>
<div id="Paginacion" style="height:40px; width:100%"></div>
</body>
</html>