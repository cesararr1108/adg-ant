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
<title>Reporte de clientes creados en un rango de fecha por organizacion</title>
<link type="text/css" rel="stylesheet" href="../resources/css/bootstrap.min.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.appear.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jqBootstrapValidation.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/modernizr.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/RptClientesCreados.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Organizacion" value="" readonly>
<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="2">CLIENTES CREADOS EN UN RANGO DE FECHAS</th>
  </tr>
 </thead>
 <tbody>
 <tr>
   <td>Oficina de ventas</td>
   <td><select id="OficinaVenta" class="form-control"></select></td>
  </tr>
  <tr>
   <td>Fecha Inicial</td>
   <td><input type="datetime" class="form-control" id="fhIni"></td>
  </tr>
  <tr>
   <td>Fecha Final</td>
   <td><input type="datetime" class="form-control" id="fhFin"></td>
  </tr>
  <tr>
   <td colspan="2" align="center">
    <input type="button" class="btn btn-default" value="Buscar" onClick="BuscarClientes();">
    <input type="button" class="btn btn-success" value="Exportar" onClick="Exportar('Result');">
   </td>
  </tr>
 </tbody>
</table>
</br>
</br>
<div id="Result"></div>
</body>
</html>