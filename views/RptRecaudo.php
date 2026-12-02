<?php 
/*DESARROLLADO POR ING CRISTIAN BULA 31-05-2018*/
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
<title>Reporte de recaudos - SAP</title>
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
<script type="text/javascript" src="../controllers/RptRecaudo.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) { echo $_SESSION["ses_NumOrg"];} ?>"  readonly />
 <input type="hidden" id="TxtRolId"     value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];} ?>" readonly />
 <input type="hidden" id="TxtIdu"       value="<?php if(!empty($_SESSION["ses_Id"]))     { echo $_SESSION["ses_Id"];}      ?>" readonly />
 <input type="hidden" id="TxtCodSap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"] ;} ?>" readonly />
<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="11">REPORTE DE RECAUDOS POR CONDICIONES DE CREDITO</th>
  </tr>
 </thead>
 <tbody>
  <tr>
   <td>Oficina</td>
   <td><select class="InputG" id="slctOficina"></select></td>
   <td>Ejecutivo</td>
   <td><select class="InputG" id="slctEjecutivo"></select></td>
   <td>Condicion</td>
   <td><select class="InputG" id="slctCondicion"></select></td>
  </tr>
  <tr> 
   <td>Fecha Inicial</td>
   <td><input id="fhIni" class="InputG" type="date"></td>
   <td>Fecha Final</td>
   <td><input id="fhFin" class="InputG" type="date"></td>
   <td colspan="2"><button class="btn btn-success" id="btnConsultar" onClick="Consultar();">Consultar</button></td>
  </tr> 
 </tbody>
</table>
<div id="ResultRecaudo"></div>
</body>
</html>
