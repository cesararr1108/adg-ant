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
	<title>Reporte de pedidos anulados</title>
	<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
    <link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
	<script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
    <script type="text/javascript" src="../controllers/RptPedidosAnulados.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
	
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
	<br>
   <table class="table table-sm">
	   <thead>
	   	<tr>
		 	<th colspan="2"> REPORTE DE PEDIDOS ANULADOS</th>  
		 </tr>
	   </thead>
	   <tr>
	      <td>Organizacion</td>
		  <td>
		  	  <select class="form-control" id="filtro_org">
				  <option value="0">TODAS</option>
				  <option value="1000">MULTIDROGAS</option>
				  <option value="2000">ROMA</option>
			  </select> 
		  </td>
	   </tr>
	   <tr>
	   	  <td>Clase</td>
		  <td>
                     <select id="filtro_clase" class="form-control" style="width:100%">
                      <option value="T" selected>TODOS</option>
                      <option value="ZPWA">ZPWA - ADMINISTRADOR</option>
                      <option value="ZPWV">ZPWV - VENDEDOR</option>
                      <option value="ZPWL">ZPWL - TELEVENDEDOR</option>
                      <option value="ZPWP">ZPWP - PROVEEDOR</option>
                      <option value="ZPWT">ZPWT - TRANSFERENCISTA</option>
                      <option value="ZPWC">ZPWC - CLIENTE</option>
                      <option value="ZPIC">ZPIC - INTEGRACION COMERCIAL</option>
                     </select>
		  </td>
	   </tr>
	   <tr>
	   	 <td>Fecha inicial</td>
		 <td> <input type="text" class="form-control" id="fecha_ini" readonly ></td>
	   </tr>
	   <tr>
	   	 <td>Fecha final</td>
		 <td> <input type="text" class="form-control" id="fecha_fin" readonly ></td>
	   </tr>
	   <tr>
	   	<td colspan="2">
			
			<button class="btn btn-primary" id="consultar">Consultar</button>
		    <button class="btn btn-success" id="Exportar">Exportar</button>
		</td>
	   </tr>
   </table>
	<br>
	<div id="div_badge"></div>
	
	<hr>
	<div id="result"></div>
</body>
</html>
