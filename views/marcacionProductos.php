<?php
/*DESARROLLADO POR ING CRISTIAN BULA 19-05-2023*/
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
<title>Marcación de productos</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?1645080088"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?1505248750"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?616710359" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?375362504" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?194103208"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?563679273"></script> 
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?1905557934"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?1307157658"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?1989629645"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?1585863381"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?1959467690"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/Nomina.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
[data-notify] {
    z-index: 9999 !important;
}
</style>
<!------------------------------------------------------------------------------------------------------------------>
</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0613 - MARCACIÓN DE PRODUCTOS</div>
<input type="hidden" id="ses_CodSap" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
<input type="hidden" id="RolId" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];}?>" readonly>
<div class="card-body"> 
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabSeguimiento" data-bs-toggle="tab" data-bs-target="#dvEmpleados" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-solid fa-person-running"></i> Empleado</button>
    </li>
  </ul>
  <div class="tab-content" id="">
    <div class="tab-pane fade show active" id="dvEmpleados" role="tabpanel" aria-labelledby="home-tab">

    </div>
  </div>
</div>
</div>
	

<!------------------------------------------------------------------------------------------------------------------>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
<body>
</body>
</html>
