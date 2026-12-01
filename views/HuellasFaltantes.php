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
<title>Huellas de Faltates</title>
<script type="text/javascript" src="../controllers/HuellasFaltantes.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
	
</head>
<body>
<input type="hidden" id="TxtRol" value="<?php  if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"]; }else{ echo 0;}  ?>" readonly />
 

<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="4">HUELLAS DE FALTANTES</th>
  </tr>
 </thead>
 <tbody>
 <tr>
   <td colspan="4" align="center"><b>Aviso:La informacion contenida en este informe debe ser consultada a fecha igual o superior a 2020-jun-10. En caso de dejar los campos de busqueda en blanco se consultaran todos los registros</b></td>
  </tr> 
  <tr>
   <td>Material (Busqueda)</td>
   <td colspan="3"><input type="text" size="70" id="txtMaterial" class="form-control"/></td>
	 </tr>
	 <tr>
   <td>Oficina (Busqueda)</td>
   <td colspan="3">  <select class="form-control" id="Oficina"></select></td>
  </tr>
  <tr style="display:none;">
   <td>Codigo</td>
   <td><input type="text" size="20" id="txtCodigoMaterial" class="form-control" readonly/></td> 
  </tr>
  <tr>
   <td>Fecha Inicial</td>
   <td><input type="text" size="10" id="txtFhini" class="form-control"/></td>
   <td>Fecha Final</td>
   <td><input type="text" size="10" id="txtFhfin" class="form-control"/></td>
   </td>
  </tr>
  <tr>
   <td colspan="4">
    <input type="button" onClick="Limpiar();" value="Nueva Busqueda" class="btn btn-sm btn-default">
    <input type="button" onClick="ConsultarFaltantes();" value="Consultar" class="btn btn-sm btn-info">
    <input type="button" onClick="fnExcelReport('tdResult');" value="Exportar" class="btn btn-sm btn-success">    
     <input type="button" onClick="fnExcelReport('tdResult2');" value="Exportar SAP" class="btn btn-sm btn-success">    
  </td>
  </tr>
 </tbody>
</table>
<div id="dvResult2" style="display:none;"></div>
<div id="dvResult"></div>
<div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>  
</body>
</html>