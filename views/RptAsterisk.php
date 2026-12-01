<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 include('../lib/librerias_cabecera.php');
 session_start();
 Redireccionar();
 ///echo $_SESSION["ses_NitPro"];
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Reportes Asterisk</title>
<script type="text/javascript" src="../controllers/RptAsterisk.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>
<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="2">HISTORIAL DE LLAMADAS </th>
  </tr>
 </thead>
 <tbody>
  <tr>
   <td>Fecha Incial</td>
   <td><input type="text" class="form-control" id="FhIni"/></td>
  </tr>
  <tr>
   <td>Fecha Final</td>
   <td><input type="text" class="form-control" id="FhFin"/></td>
  </tr>
  <tr>
   <td>Oficina</td>
   <td><select id="Ofi" class="form-control"></select></td>
  </tr>
  <tr>
   <td>Extensiones</td>
   <td><select id="ext" class="form-control"></select></td>
  </tr>
  <tr>
   <th colspan="2">
      <input type="button" value="Consultar"   class="btn btn-success" onClick="Consultar();" >
      <input type="button" value="Extensiones" class="btn btn-default" onClick="ListarExt(1)">
      <input type="button" value="Exportar"    class="btn btn-info"    onClick="Exportar('Info2',event);">
   </th>
  </tr>
 </tbody>
</table>
<div id="ResultExt"></div>
<div id="Result">
  <div id="Info1" style="width:40%; float:left;position:fixed;">
    <div id="detalle"></div>
    <div id="container" style="width:98%;"></div>
  </div>
  <div id="Info2" style="width:60%; float:right;"></div>
</div>
<div id="Result2">
     <div id="consolidado_salientes"></div> 
     <div id="consolidado_entrantes"></div> 
     <div id="consolidar_todo"></div> 
</div>
</body>
</html>