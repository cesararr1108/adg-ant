<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  include('../lib/librerias_cabecera.php');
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
<title>INVENTARIO</title>
<script type="text/javascript" src="../controllers/inventario.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Organizacion" value="" readonly>
<table class="form" width="100%">
 <thead>
  <tr>
  <th colspan="2">INVENTARIO</th>
 </thead>
 <tbody> 
  <tr>
   <td>Ubicacion</td>
   <td><input type="text" id="ubicacion" class="form-control"></td>
  </tr> 
  <tr>
   <td>EAN:</td>
   <td><input type="text" id="ean" class="form-control"></td>
   <td><input type="text" id="material" class="form-control"></td>
   <td>teorico<input type="text" id="cantidad" class="form-control"></td>
  </tr>
  
  <tr>
   <td>Descripcion:</td>
   <td><input type="text" id="descripcion" class="form-control" readonly></td>
  </tr>
  <tr>
   <td>Toma:</td>
   <td><input type="text" id="toma" class="form-control"></td>
  </tr>
  <tr>
   <td align="center" colspan="2">
    <input type="button" value="Enviar" class="btn btn-default" onClick="Enviar();">
   </td>
  </tr>
 </tbody>
</table> 
</body>
</html>