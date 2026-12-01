<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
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
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
<script type="text/javascript" src="../controllers/RptReporteDiarioLLamadas.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>


<table class="form" align="center" style="display:none" id="datos_ask">

  <tr>
    <td > 
       <div id="div_total_ventas_rpt_astk" class="total_rpt_seg_ask ld1"></div>
   </td>
   <td>
      <div id="div_total_min_rpt_astk" class="total_rpt_seg_ask ld2"></div>
   </td>
   <td align="left">
       <div id="div_pcj_total_min_rpt_astk" class="total_rpt_seg_ask ld3"></div>
   </td>
 
  </tr>
 
 <tr>
   <td colspan="3"><div id="Resultados"></div></td>
 <tr>
 </table>
 
<table class="form" align="center" style="display:none">
 <thead>
  <tr>
   <th colspan="2">HISTORIAL DE LLAMADAS </th>
  </tr>
 </thead>
 <tbody>
  <tr>
   <td>Fecha Incial</td>
   <td><input type="text" class="InputG" id="FhIni"/></td>
  </tr>
  <tr>
   <td>Fecha Final</td>
   <td><input type="text" class="InputG" id="FhFin"/></td>
  </tr>
  <tr>
   <td>Oficina</td>
   <td><select id="Ofi" class="InputG"></select></td>
  </tr>
  <tr style="display:none">
   <td>Grupos</td>
   <td><select id="groups" class="InputG" multiple ></select></td>
  </tr>
  <tr>
   <th colspan="2">
     <input type="button" value="Consultar" class="btn_general EnviarE" id="Consultar" >
     <input type="button" value="Extensiones" class="btn_general BuscarG" >
     <input type="button" value="Exportar" class="btn_general ExpEx" onClick="Exportar('Info2',event);">
   </th>
  </tr>
 </tbody>
</table>


<div class="" id="video" style="display:none">
  <video class="" width="100%" height="800" id="video_bg" src="../resources/videos/roma1.mp4" autoplay="true" muted ></video>
</div>
</body>
</html>