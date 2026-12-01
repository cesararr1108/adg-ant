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
<title>Reporte de facturacion de bonificados</title>
<script type="text/javascript" src="../controllers/RptFactBonificados.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Organizacion" value="" readonly>
<table class="form" width="100%">
 <thead>
  <tr>
  <th colspan="2">REPORTE DE BONIFICADOS FACTURADOS</th>
 </thead>
 <tbody>
  <tr>
   <td>Oficina</td>
   <td><select id="Oficina" class="form-control"></select></td>
  </tr>
  <tr>
   <td>Tipo Oferta</td>
   <td>
    <select id="Tipo" class="form-control">
     <option value="0">TODAS</option>
     <option value="1">CODIGOS 8000 (OBSEQUIOS)</option>
     <option value="2">CODIGOS 2000 (BONIFICADOS COMPRAS)</option>
     <option value="3">CODIGOS 3000 (BONIFICADOS MERCADEO)</option>
    </select>
   </td>
  </tr>
  <tr>
   <td>Fecha Incial</td>
   <td><input type="text" id="fhIni" class="form-control"></td>
  </tr>
  <tr>
   <td>Fecha Final</td>
   <td><input type="text" id="fhFin" class="form-control"></td>
  </tr>
  <tr>
   <td>Grupo Articulos</td>
   <td><select id="Grupo" class="form-control"></select></td>
  </tr>
  <tr>
   <td align="center" colspan="2">
    <input type="button" value="Consultar" class="btn btn-default" onClick="Consultar();">
    <input type="button" value="Exportar"  class="btn btn-success"   onClick="fnExcelReport('tbResultados')">
   </td>
  </tr>
 </tbody>
</table>
</br>
</br>
</br>
<div id="resultados"></div>
</body>
</html>