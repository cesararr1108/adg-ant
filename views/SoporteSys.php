<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!--
 Desarrollado por: Inge Cristian Bula martinez
 Fecha  : 2017-07-15
 Modulo : Control de eventos de mercadeo
-->
<!doctype html>
<html>
<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Calidad</title>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/SoporteSys.js?<?php  echo(rand()); ?>"></script>

</head>
<body class="body_calidad">

<input type="hidden" id="RolesId" value="<?php if(!empty($_SESSION["ses_RolesId"])) { echo $_SESSION["ses_RolesId"]; }else{ echo 0; } ?>" readonly>
<input type="hidden" id="Org" value="<?php if(!empty($_SESSION["ses_NumOrg"] )) { echo $_SESSION["ses_NumOrg"] ; }else{ echo 0; } ?>" readonly>
<input type="hidden"  id="Id" value="0" readonly  /> 

  <table cellpadding="3" cellspacing="0" class="form">
    <tr>
       <td>
           <table class="form" cellpadding="5" cellspacing="0" border="0" align="center" width="40%">
              <tr>
                 <thead>
                    <th colspan="2">SOPORTES DE SISTEMAS</th>
                 </thead>
              </tr>
              <tr>
                <td colspan="2">
                  <label>Programada</label><input  type="radio" checked  id="rPrograma" name="tipo" />
                  <label>Imprevista</label><input  type="radio"  id="rImprevista" name="tipo" />
                </td>
              </tr>
              <tr id="tr_min" style="display:none">
                <td>Minutos</td>
                <td><select class="InputG" id="SlcMin">
                      <option value="3">3</option>
                      <option value="5">5</option>
                      <option value="10">10</option>
                      <option value="20">20</option>
                      <option value="30">30</option>
                      <option value="40">40</option>
                      <option value="40">40</option>
                      <option value="50">50</option>
                      <option value="60">60</option>
                      <option value="70">1hr 10 min</option>
                      <option value="80">1hr 20min</option>
                      <option value="90">1hr 30min</option>
                </select></td>
              </tr>
              <tr>
                 <td>Oficina</td>
                 <td><select class="InputG" id="SlcOficina">
                 </select></td>
              </tr>
              <tr>
                 <td>Departamento</td>
                 <td><select class="InputG" id="SlcDpto">
                      
                 </select></td>
              </tr>
              <tr>
                <td>Causal</td>
                <td>
                  <select class="InputG" id="SlcMotivo">
                        <option value="0">Seleccione</option>
                        <option value="1">ASTERISK</option>
                        <option value="2">FALLA DIADEMA</option>
                        <option value="3">FALLA PC</option>
                        <option value="4">FALLA TELEFONO</option>
                        <option value="5">FALLA IMPRESORA</option>
                        <option value="6">ADG</option>
                        <option value="7">BIOMETRICO</option>
                        <option value="8">TABLETS</option>
                        <option value="9">SAP</option>
                        <option value="10">CORREOS</option>
                        <option value="11">FALLA INTERNET</option>
                        <option value="12">COTIZACIONES</option>
                        <option value="13">SOFTWARE</option>
                        <option value="14">REPARACION </option>
                        <option value="15">CTD </option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Requerimiento</td>
                <td>
                  <textarea id="Requerimiento" class="InputG" cols="40" rows="4"></textarea>
                </td>
              </tr>
              <tr>
                <td>Respuesta</td>
                <td>
                 <textarea id="Respuesta" class="InputG" cols="40" rows="4" disabled></textarea>
                </td>
              </tr>
              <tr>
                <td colspan="2"><button class="btn_general StartG" id="iniciar">Iniciar</button> &nbsp;<button class="btn_general StopG" id="terminar">Terminar</button></td>
        
              </tr>
           </table>
       </td>
       <td>
           <div class="" id="list_soportes">
           </div>
       </td>
    </tr>
  </table>

 
   

</body>
</html>
