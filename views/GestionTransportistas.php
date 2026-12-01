<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>
<html>
<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache"> 
  <meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8">

<meta charset="utf-8">
<title>Mensajeria</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="../lib/exportar_html_excel/dist/css/tableexport.css" rel="stylesheet" type="text/css">
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/base64.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
	
<script src="../lib/exportar_html_excel/FileSaver.min.js"></script>	
<script src="../lib/exportar_html_excel/Blob.min.js"></script>
<script src="../lib/exportar_html_excel/xls.core.min.js"></script>
<script src="../lib/exportar_html_excel/dist/js/tableexport.js"></script>
<script type="text/javascript" src="../controllers/GestionTransportistas.js?<?php  echo(rand()); ?>"></script>
</head> 
<body>
<input type="hidden" id="TxtOrg"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="TxtRol"         value="<?php echo $_SESSION["ses_RolesId"]; ?>" readonly />
<input type="hidden" id="TxtOficina"         value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<table class="form" width="100%" align="center">
 <thead>
   <tr><th colspan="2" align="center">Reporte de gestión de trasportistas </th></tr>
 </thead>
 <tbody>
  <tr> 
    <td>OFICINA</td>
    <td colspan="3"><select id="Oficina" class="form-control" ></select></td>
  </tr>
  <tr>
     <td>FECHA INICIAL</td>
     <td><input type="text" class="form-control" id="fhIni"/></td>
  </tr>
  <tr>
     <td>FECHA FINAL</td>
     <td ><input type="text" class="form-control" id="fhFin"/></td>
  </tr>
  <tr>
    <td>ENVIADO POR</td>
    <td>
      <select class="form-control" id="TxtTipoEnvio"/>
       <option  value="A" selected>Mensajeros/Transportistas</option>
       <option value="M" >Mensajeros</option>
       <option value="T">Transportadores</option>
      </select>
    </td>
   </tr>
   <tr id="trUsuario" style="display:none">
    <td>USUARIOS</td>
    <td><select class="form-control" id="TxtUsuarios"/></select></td>
   </tr>
    <tr>
      <td>N°&nbsp;FACTURA</td>
      <td><input type="text" class="form-control" id="num_fact" /> </td>
   </tr>
   <tr>
      <td>N°&nbsp;PLANILLA</td>
      <td><input type="text" class="form-control" id="n_planilla" /> </td>
   </tr>
   <tr>
     <td><button class="btn btn-info" id="consultar"> Consultar</button></td>
     <td align="right"></td>
   </tr>
 </tbody>
</table>
<div id="result"></div>

<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>
