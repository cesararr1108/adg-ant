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
<title>Clientes Fidelizados</title>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Clientes_fidelizados.js?<?php  echo(rand()); ?>"></script>
	<style>
		.valor_total_head{
			padding: 3px;
			background-color: #F5F5F5;
			text-align: center;
			border: 1px solid #72C8FF;
			border-radius: 5px
		}
	</style>
</head>
<body>  
	<table class="form" width="100%">
 <thead>
  <tr>
   <th colspan="4">CLIENTES FIDELIZADOS</th>
  </tr>
 </thead>
 <tbody> 
	 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) { echo $_SESSION["ses_NumOrg"];} ?>"  readonly />
	 
	 <input type="hidden" id="Oficinaventas" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) { echo $_SESSION["ses_OfcVentas"];} ?>"  readonly />

  <tr>
   <td>ANO (Busqueda)</td>
   <td colspan="3">   <select class="form-control" id="ano"></select></td>
	 </tr><tr>
   <td>MES CORTE(Busqueda)</td>
   <td> 
   		<select class="form-control" id="mes"></select></td>
   </tr> 
   <tr>
	   <td>OFICINA</td>
	   <td>
		<select id="TxtOficina" class="form-control" /></select>
	   </td>
	</tr> 
   <tr>
		<td>ZONA DE VENTAS</td>
	    <td>
	      <select class="form-control" id="zonas_ventas"></select>
	    </td>
	</tr>
  <tr>
   <td colspan="4">
    <input type="button" onClick="Limpiar();" value="Nuevo" class="btn btn-default btn-sm">
    <input type="button" onClick="Consultar_fidelizados_resumen();" value="Resumen" class="btn btn-info btn-sm">
    <input type="button" onClick="Consultar_fidelizados_detalle();" value="Detalle" class="btn btn-warning btn-sm">     
    <input type="button" onClick="Exportar('dvResult');" value="Exportar" class="btn btn-success btn-sm">     
   </td>
  </tr>
 </tbody>
</table>
<div id="dvResult"></div> 
	<div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>

</body>
</html>