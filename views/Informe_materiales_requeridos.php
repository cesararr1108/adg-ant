<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 //echo $_SESSION["ses_DepId"];
?> 
<!doctype html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script>
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Informe_materiales_requeridos.js?<?php  echo(rand()); ?>"></script>
<title></title>

<style>
.parpadea {
  
  animation-name: parpadeo;
  animation-duration: 1s;
  animation-timing-function: linear;
  animation-iteration-count: infinite;

  -webkit-animation-name:parpadeo;
  -webkit-animation-duration: 1s;
  -webkit-animation-timing-function: linear;
  -webkit-animation-iteration-count: infinite;
}

@-moz-keyframes parpadeo{  
  0% { opacity: 1.0; }
  50% { opacity: 0.0; }
  100% { opacity: 1.0; }
}

@-webkit-keyframes parpadeo {  
  0% { opacity: 1.0; }
  50% { opacity: 0.0; }
   100% { opacity: 1.0; }
}

@keyframes parpadeo {  
  0% { opacity: 1.0; }
   50% { opacity: 0.0; }
  100% { opacity: 1.0; }
}

</style>
</head>
<body bgcolor="#FFFFFF">
<input type="hidden" id="Organizacion" value="" readonly>
<input type="hidden" id="RolId" value="<?php echo $_SESSION["ses_RolesId"];?>" readonly>
<input type="hidden" id="Ofi" value="<?php echo $_SESSION["ses_OfcVentas"];?>" readonly>
<table class="form" align="center" id="HistorialOpciones" width="100%">
 <thead>	
  <tr>
   <th colspan="6">INFORME MATERIALES REQUERIDOS</th>
  </tr>
 </thead>
 <tbody>
  <tr>
    <td>Fecha Inicial:</td>
    <td colspan="6"><input type="text" class="form-control" readonly id="fecha_ini" size="10"></td>
  </tr>
  <tr>
    <td>Fecha Final:</td>
    <td colspan="6"><input type="text" class="form-control" readonly id="fecha_fin" size="10"></td>
  </tr>  
  <tr>
   <td colspan="6">
    <input type="button" class="btn btn-success" onclick="Consultar();" value="Consultar" /> 
   </td>
  </tr>         
 </tbody>
</table>
</br>
<div id="Result"></div>
<div id="Result2"></div>
<div id="Result3" style="display:none"></div>
<div id="cargaexterna"></div>
<div id="datos_asterisk" style="display:none">
   <table width="50%" cellpadding="2" cellspacing="0" border="1" class="form"  align="center"  >
  <tbody>
    <tr>
      <td colspan="2"  align="center">REPORTE</td>
    </tr>
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr> 
  </tbody>
</table>
</div> 
  <div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>