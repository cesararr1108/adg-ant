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
<title>SMS</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/SMS.js?<?php  echo(rand()); ?>"></script>
</head> 
<body>
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">            
            <li class="active"><a href="#dvEnvioSMS" data-toggle="tab" id="btn1">Envio de SMS</a></li>
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
          <div id="dvEnvioSMS" class="tab-pane fade in active">
            <table class="form" width="100%">
              <thead>
               <tr> 
                <th colspan="2">ENVIO DE MENSAJES DE TEXTO</th>
               </tr>
              </thead>
              <tbody>
               <tr>
                 <td>Telefono(s)</td>
                 <td><textarea id="txtTelefonos" onKeyPress="return vnumeros_puntocoma(event)" placeholder="Si son varios telefonos por favor separarlos por punto y coma (;)" style="width:100%"rows="10"></textarea></td>
               </tr>
               <tr>
                 <td>Mensaje</td>
                 <td><textarea id="txtMensaje"  style="width:100%" rows="10" maxlength="150" placeholder="El mesaje soportado tiene una logitud max de 150 caracteres"></textarea></td>
               </tr>
               <tr>
                <td colspan="2">
                  <input type="button" class="btn btn-success btn-sm" onClick=" EnviarSMS()" value="Enviar SMS">
                </td>
               </tr>
              </tbody>
            </table>
          </div>
        </div>
    </div>
</div>
</body>
</html>
