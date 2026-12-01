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
<title>Ventas por organizacion</title>
<script type="text/javascript" src="../controllers/RptVentasOrganizacion.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly disabled/>
 <table align="center" class="form" width="100%">
  <thead>
   <tr>
    <th colspan="4">REPORTE DE VENTAS POR OFICINAS</th>
   </tr>
  </thead>
  <tbody>
   <tr>
    <td>Oficina (Bodega)</td>
    <td colspan="3"><select id="oficina" class="form-control"></select></td>
   </tr>
   <tr>
    <td>Año</td>
    <td colspan="3"><select id="ano" class="form-control"></select></td>
   </tr>
   <tr>
    <td>Mes</td>
    <td><select id="mes" class="form-control"></select> <input type="checkbox" id="chkMeses"><label for="chkMeses">TODOS</label></td>
   </tr>
   <tr>
   <td colspan="42"><input type="button" value="Consultar" onClick="ConsultarVentas();" class="btn btn-default"/> <input type="button" value="Cumplimiento avanzado" onClick="Cumplimiento_presupuesto_ventas();" class="btn btn-default"/></td>

    
   </tr>
  </tbody>
 </table>
 <div id="dvResult"></div>
 <div id="dvResult2"></div>
 <div id="dvResult3"></div>
 <table width="100%" border="0">
 <tr>
   <td width="100%"><div id="container"></div></td>
   <td width="100%"></td>
 </tr>
 </table>
</body>
</html>