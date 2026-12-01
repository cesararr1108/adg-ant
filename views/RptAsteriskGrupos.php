<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 include('../lib/librerias_cabecera.php');
 session_start();
 Redireccionar();
 ///echo $_SESSION["ses_NitPro"];
?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>HISTORIAL DE LLAMADAS POR GRUPOS DE TIMBRADO</title>
<script type="text/javascript" src="../controllers/RptAsteriskGrupos.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>
<table class="form" align="center" width="100%">
 <thead>
  <tr>
   <th colspan="2">TOTAL TIEMPO AL AIRE POR GRUPOS</th>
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
   <td>Grupos de Timbrado</td>
   <td>
      <select id="grupos" class="form-control">
        <option value="1">Televentas</option>
        <option value="2">Transferencistas</option>
        <option value="3">Cartera</option>
      </select>         
   </td>
  </tr>
  <tr>
   <th colspan="2">
    <div class="btn-group" role="group" aria-label="First group">
     <button type="button" class="btn btn-default" onClick="Tiempo_al_aire_total();">TOTAL</button>
     <button type="button" class="btn btn-default" onClick="Tiempo_al_aire_total_detalle();">DETALLE</button>
     <button type="button" class="btn btn-success" onClick="Exportar('Info1',event);">EXPORTAR</button>
    </div>  
   </th>
  </tr>
 </tbody>
</table>
<div id="Result">
  <div id="Info1">
    <div id="detalle"></div>
    <div id="container" ></div>
  </div>
  <div id="Info2" style="width:60%; float:right;"></div>
</div>

</body>
</html>