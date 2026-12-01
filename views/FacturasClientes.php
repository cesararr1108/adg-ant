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
<title>Facturas de Clientes</title>
<script type="text/javascript" src="../controllers/FacturasClientes.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Organizacion" value="1000" readonly />
<input type="hidden" id="txtCodigoMaterial" readonly />
<input type="hidden" id="TxtRol" value="<?php  if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"]; }else{ echo 0;}  ?>" readonly />


<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="4">FACTURAS DE CLIENTES</th>
  </tr>
 </thead>
 <tbody>
 <tr>
   <td colspan="4" align="center"><b>En caso de dejar los campos de busqueda en blanco se consultaran todos los registros</b></td>
  </tr>
  <tr>
   <td>Cliente (Busqueda)</td>
   <td colspan="3"><input type="text" size="70" id="txtCliente" class="form-control"/></td>
  </tr>
  <tr>
   <td>Material (Busqueda)</td>
   <td colspan="3"><input type="text" size="70" id="txtMaterial" class="form-control"/></td>
  </tr>
  <tr style="display:none;">
   <td>Codigo</td>
   <td><input type="text" size="20" id="txtCodigo" class="form-control" readonly disabled/></td>
   <td>Nit</td>
   <td><input type="text" size="30" id="txtNit" class="form-control" readonly disabled/></td>
  </tr>
  <tr style="display:none;">
   <td>Razon</td>
   <td colspan="3"><input type="text" size="60" id="txtRazon" class="form-control" readonly disabled/></td>
  </tr>
  <tr>
   <td>Fecha Inicial</td>
   <td><input type="text" size="10" id="txtFhini" class="form-control"/></td>
   <td>Fecha Final</td>
   <td><input type="text" size="10" id="txtFhfin" class="form-control"/></td>
   </td>
  </tr>
  <tr>
   <td colspan="4" align="right">
    <input type="button" onClick="Limpiar();" value="Nueva Busqueda" class="btn btn-default">
    <input type="button" onClick="ConsultarFacturas();" value="Consultar" class="btn btn-info">
   </td>
  </tr>
 </tbody>
</table>
<div id="dvResult"></div>
</body>
</html>