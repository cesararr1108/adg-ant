<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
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
<title>Mensajeria</title>
<!--
<link type="text/css" rel="stylesheet" href="../resources/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<link type="text/css" rel="stylesheet" href="../resources/niceadmin/"/>	
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/DespachosLiberados.js?<?php  echo(rand()); ?>"></script>
-->
  <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
  <link href="../resources/niceadmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../resources/niceadmin/assets/css/style.css" rel="stylesheet">
</head> 
<body class="table-light">
<input type="hidden" id="TxtOrg"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="TxtOficina"         value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
	
<div class="container-fluid pt-1">
<table class="table table-sm table-bordered" cellpadding="5" cellspacing="0" width="50%" align="center" border="1">
 <thead>
   <tr>
    <th colspan="5" class="bg-primary text-white" align="center">FACTURAS DE LIBERACION EN DESPACHOS </th>
   </tr>
   
 </thead>
 <tbody class="">
  <tr>
     <td>Oficina</td>
     <td colspan="3"><select id="SlcOficina" class="InputG form-control form-control-sm"></select></td>
 
  </tr>
  <tr>
     <td>Fecha Incial</td>
     <td><input type="text" class="InputG form-control form-control-sm" id="fhIni" readonly /></td>
     <td>Fecha Final</td>
     <td><input type="text" class="InputG form-control form-control-sm" id="fhFin" readonly /></td>

  </tr>
    <tr>
      <td>N°&nbsp;FACTURA</td>
      <td colspan="3"><input type="text" class="InputG form-control form-control-sm" id="num_fact" /> </td>
   </tr>
   <tr>
      <td>N°&nbsp;PLANILLA</td>
      <td colspan="3"><input type="text" class="InputG form-control form-control-sm" id="n_planilla" /> </td>
   </tr>
   <tr>
     <td colspan="4"><button class="btn btn-sm btn-primary m-1" id="consultar"> Consultar</button><button class="btn btn-sm btn-success" id="exportar" > Exportar</button></td>
   </tr>
 </tbody>
</table>
<div class="row">

   <div class="col-md-6">
          <div class="card shadow">
              <canvas id="barChart" style="max-height: 400px;"></canvas>
          </div>
  </div>
	<div class="col-md-6">
	   <div class="card shadow">
	      <div id="pieChart"  style="max-height: 400px;"></div>
		</div>
	</div>
</div>
<div class="row">
  <div class="col-md-12" id="tabla_estadistica">

  </div>
</div>

<div id="result">
</div>	
</div>

  <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
  <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
  <script src="../resources/niceadmin/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/quill/quill.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../resources/niceadmin/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/php-email-form/validate.js"></script>
  
  <!-- Template Main JS File -->
  <script src="../resources/niceadmin/assets/js/main.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../controllers/DespachosLiberados.js?<?php  echo(rand()); ?>"></script>
</body>
</html>
