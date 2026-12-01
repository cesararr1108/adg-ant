<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!--
 SAP
 Reporte de pedidos de cliente por fechas 
 Fecha:02-12-2016
 Ingeniero:Christian Bula Martinez
-->

<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Gestion de pedidos</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
	<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../controllers/RptPedidos.js?<?php  echo(rand()); ?>"></script>	
</head>
<body>
  <input type="hidden" id="Organizacion" value="" readonly>
  <input type="hidden" id="txtCodigo"  placeholder= "cod SAP" readonly class="InputG">
  <input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
  <input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"] )){ echo $_SESSION["ses_Id"] ;}?>" readonly>
  <input type="hidden" id="SesOrg" value="<?php if(!empty( $_SESSION["ses_NumOrg"] )){ echo $_SESSION["ses_NumOrg"];}?>" readonly>
  <table class="form" align="center" width="100%">
  <thead>
   <tr>
    <th colspan="3">GESTION DE PEDIDOS</th>
   </tr>
  </thead>
  <tbody>
   <tr>
    <td>Cliente</td>
    <td><input type="text" id="txtCliente" placeholder= "Cliente" size="60" class="form-control"></td>
   </tr>
   <tr>
    <td>Oficinas</td>
    <td>
      <select class="form-control" id="oficinas"></select>
    </td>
   </tr>

   <tr>
    <td>Zonas</td>
    <td>
    <div class="funkyradio">
			<div class="funkyradio-primary">
				<input type="checkbox" name="checkbox" id="checkbox1" />
				<label for="checkbox1">Todas las zonas</label>
			</div>
		 </div>
	    <select id="txtZonas" class="form-control" multiple style="width:100%"></select>	
	</td>
   </tr>
   <tr>
    <td>Estado</td>
    <td>
     <select id="txtEstado" class="form-control">
      <option value="A">Todos</option>
      <option value="T">Temporales</option>
      <option value="C">Confirmados</option>
      <option value="F">Facturados</option>
     </select>
    </td>
   </tr>
   <tr>
    <td>Fecha Incial</td>
    <td colspan="2"><input type="text" id="txtFecha1" placeholder="Fecha Inicial" class="form-control">
   </tr>
    <td>Fecha Final</td> 
    <td><input type="text" id="txtFecha2" placeholder="Fecha Final" class="form-control"></td>
   </tr>
   <tr>
    <td colspan="3">      
      <button class="btn btn-default" onClick="Limpiar();">Nueva</button>
      <button class="btn btn-info"    onClick="Consultar();">Buscar</button>
      <button class="btn btn-success" onClick="Exportar('Result')">Exportar</button>
    </td>
   </tr>
  </tbody>
 </table>
 <div id="Result"></div>
 
 <div id="Bloquear" style="display:none;"></div>  
 <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
 
 <!-------------------------MENU DE ORDENES DE TRANSPORTE----------------------------------------------------------------------------->
    <div id="ModalPedidos" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">DETALLE DE PEDIDO</h4>
          </div>
          <div class="modal-body pre-scrollable" id="dvListaPedido">
              
          </div>
          <div class="modal-footer">
           <!-- <button type="button" class="btn btn-success" onClick="ModificarEntrega();">Editar/Guardar</button>-->
            <button type="button" class="btn btn-success" onClick="Exportar('dvListaPedido')">Exportar</button>
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
</body>
</html>