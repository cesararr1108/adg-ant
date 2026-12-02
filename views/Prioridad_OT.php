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
<title>Gestion Logistica</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/Prioridad_OT.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
 <input type="hidden" id="Organizacion" value="" readonly>
<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="6">PRIORIDADES OT</th>
  </tr>
 </thead>
 <tbody>
  <tr>
   <td>Oficina</td>
   <td><select id="oficina" class="form-control"></select></td>
  </tr> 
  <tr>
   <td>Almacen</td>
   <td><select id="almacen" class="form-control"></select></td>
  </tr> 
  <tr> 
   <td>Fecha Inicial</td>
   <td><input type="text" id="fh_ini" class="form-control"></td>
  </tr> 
  <tr> 
   <td>Fecha Final</td>
   <td><input type="text" id="fh_fin" class="form-control"></td> 
  </tr>  
  <tr>
   <td colspan="2">
    <input type="button" value="Consultar" class="btn btn-info" onClick="Consultar();">
    </td> 
  </tr> 
 </tbody>
</table>
<div id="result"></div>
<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>