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
<title>Mensajeria</title>
<link href="../resources/css/bootstrap.min.css" rel="stylesheet">
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../controllers/Transportadores.js?<?php  echo(rand()); ?>"></script>
</head> 
<body>
<input type="hidden" id="TxtOrg"     value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="TxtIdu"     value="<?php  if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"];} ?>" readonly />
<input type="hidden" id="TxtIdDpto"  value="<?php echo $_SESSION["ses_DepId"]; ?>" readonly />
<input type="hidden" id="TxtIdTransport" value="0" readonly>
<table class="form" align="center">
<thead>
 <tr>
  <th colspan="2">TRANSPORTADORES</th>
 </tr>
</thead>
<tbody>
 <tr>
  <td>Oficina</td>
  <td><select id="Oficina" class="form-control"></select></td> 
 </tr>
 <tr>
  <td>Identificación</td>
  <td><input type="text" id="Nit" class="form-control" size="35" onKeyPress="return vnumeros(event)" autofocus></td> 
 </tr>
 <tr>
  <td>Nombres</td>
  <td><input type="text" id="Nombres" class="form-control" size="60"></td> 
 </tr>
 <tr>
  <td>Razón Comercial</td>
  <td><input type="text" id="Razon" class="form-control" size="60"></td> 
 </tr>
 <tr>
  <td>Celular</td>
  <td><input type="text" id="Celular" class="form-control" size="35" onKeyPress="return vnumeros(event)" ></td> 
 </tr>
  <tr>
    <td>Departamento</td>
    <td><select name="dpto" id="dpto" class="form-control"></select></td>
  </tr>
  <tr>
    <td>Municipio</td>
    <td><select name="mpio" id="mpio" class="form-control"></select></td>
  </tr>
 <tr>
  <td>Vehiculo</td>
  <td><input type="text" id="Vehiculo" class="form-control" size="35"></td> 
 </tr>
 <tr>
  <td>Placas</td>
  <td><input type="text" id="Placas" class="form-control" size="10"></td> 
 </tr>
 <tr>
  <td>Bloqueo Planilla</td>
  <td>
     <select class="form-control" id="BloqueoPlanilla">
      <option value="S" selected>SI</option>
      <option value="N">NO</option>
     </select>
  </td> 
 </tr>
 <tr>
   <td>Tipo Trasportista</td>
   <td>
   <select class="form-control" id="SlcTipoT"></select>
   </td>
 </tr>
 <tr>
  <td colspan="2">
    <input type="button" value="Guardar" class="btn btn-sm btn-success" onClick="CrearTransportador();">
    <input type="button" value="Nuevo"   class="btn btn-sm btn-default"    onClick="Limpiar();">
    <input type="button" value="Listar"  class="btn btn-sm btn-warning" onClick="ListarTransportador();">
    <input type="button" id="btn_eliminar" value="Eliminar"  class="btn btn-sm btn-danger" onClick="EliminarTransportador();">
  </td>
 </tr>
</tbody>
</table>
 <div id="dvListaTransportadores" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">LISTA DE TRANSPORTADORES</h4>
          </div>
          <div class="modal-body" id="dvResult">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>   
</body>
</html>
