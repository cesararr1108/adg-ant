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
<title>Reportes Asterisk</title> 
  <script src="https://momentjs.com/downloads/moment.min.js"></script>
<script type="text/javascript" src="../controllers/Periodico_tiempo_aire.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<div class="panel-body">
	<div class="tab-content">   
<div class="container-fluid">
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>
<table class="form" align="center">
 <thead>
  <tr>
   <th colspan="2">TIEMPO AL AIRE PERIODICO </th>
  </tr>
 </thead>
 <tbody> 
  <tr>
   <td>Oficina</td>
   <td><select id="Oficina" class="form-control"></select></td>
  </tr> 
  <tr>
    <td>FECHA INICIAL</td>
    <td><input type="text" class="form-control" id="fhIni"></td>
  </tr>
  <tr>
    <td>FECHA FINAL</td> 
    <td><input type="text" class="form-control" id="fhFin"></td>
  </tr>
  <tr>
   <th colspan="2">
     <input type="button" value="Iniciar" class="btn_general EnviarE" onClick="Consultar();Consultar2();Consultar3();"> 
   </th>
  </tr>
 </tbody>
</table> 



<div id="Resultado" class="row col-lg-12">
      <div id="container"></div> 
     <div id="container2"></div> 
     <div id="container3"></div> 
     <div id="Info"></div>   
     <div id="Info2"></div>   
     <div id="Info3"></div>   
</div>
</div>
</div>
</div>
</body>
</html>