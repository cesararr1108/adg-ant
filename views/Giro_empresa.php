<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php'); 
  //include('../lib/librerias_cabecera.php');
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
<title>CICLO DE CAJA DE LA ORGANIZACION</title> 
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
     <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
	<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
     <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
    <script type="text/javascript" src="../controllers/Giro_empresa.js?<?php  echo(rand()); ?>"></script>

</head>
<body>
<div class="panel-body">
	<div class="tab-content">   
<div class="container-fluid">
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>
<table class="form" width="100%" align="center">
 <thead>
  <tr>
   <th colspan="2">CICLO DE CAJA DE LA ORGANIZACION </th>
  </tr>
 </thead>
 <tbody>   

    <tr>
	<td>Filtro</td>
   <td> 
	<div class="form-check">
      <input class="form-check-input" type="checkbox" id="miCheckbox">
      <label class="form-check-label" for="miCheckbox">
        Filtrar con fechas
      </label>
    </div> 
    </td>
  </tr>  
  <tr>
   <td>Fecha Inicial</td>
   <td><input type="text" class="form-control" id="FhIni"/></td>
  </tr>
  <tr>
   <td>Fecha Final</td>
   <td><input type="text" class="form-control" id="FhFin"/></td>
  </tr>
  <tr>
   <th colspan="2">
     <input type="button" value="Iniciar" class="btn btn-success" onClick="ComprasIngreso();PedidosFacturacion();PedidosFacturacionINCZPIC();PedidosFacturacionTipos();"> 
   </th>
  </tr>
 </tbody>
</table> 
<div id="Resultado" class="row col-lg-12">
<div id="Compras"></div>     
<div id="Facturacion"></div>  
<div id="Facturacionzpic"></div>  
<div id="FacturacionTipos"></div>  	
</div>
</div>
</div>
</div>
</body>
</html>