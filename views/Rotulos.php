<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
 ///echo $_SESSION["ses_NitPro"];
?>
<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta charset="utf-8">
    <title>GENERACION DE ROTULOS</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    
    <link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
	<script type="text/javascript" src="../controllers/Rotulos.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<table class="form" align="center" width="100%">
 <thead> 
  <tr>
    <th colspan="2">GENERACION DE GUIA Y ROTULOS PARA ENVIO DE MERCANCIA</th>
  </tr>
 </thead>
 <tbody>
  <tr>
   <td>Numero Factura</td>  
   <td><input type="text" id="Factura" placeholder="Numero Factura." class="form-control" onKeyPress="return vnumeros(event)"></td>
  </tr>
  <tr>
   <td>Numero Cajas</td>  
   <td><input type="number" id="Cajas" placeholder="Cajas" class="form-control" onKeyPress="return vnumeros(event)"></td>
  </tr>
   <tr>
   <td>Anexos</td>  
   <td><textarea id="Anexos" class="notas" placeholder="Anexos en esta area separados por un guion(-)" cols="70"></textarea></td>
  </tr>
   <tr>
   <td>Imprimir Guia</td>  
   <td>
		 <select id="guia" class="form-control">
			<option value="1">SI</option>
			<option value="2">NO</option>
		 </select></td>
  </tr>
   <tr>
   <td>Persona Particular</td>  
   <td>
		 <select id="persona" class="form-control">
			<option value="1">NO</option>
			<option value="2">SI</option>
		 </select></td>
  </tr>
  </tbody>
	 <tbody id="particulares">
             <tr > 
              <td>DESTINATARIO</td>
              <td><input type="text" class="form-control" id="destinatario" /></td>
            </tr>
            <tr>
              <td>NOMBRES</td>
              <td><input type="text" class="form-control" id="nombres" readonly/></td>
            </tr> 
            <tr>
              <td>NIT/CC</td>
              <td><input type="text" class="form-control" id="nit" readonly/></td>
            </tr> 
             <tr>
              <td>DIRECCION</td>
              <td><input type="text" class="form-control" id="direccion" readonly/></td>
            </tr>
             <tr>
              <td>TELEFONO</td>
              <td><input type="text" class="form-control" id="telefono" readonly/></td>
            </tr> 
            <tr>
              <td>CIUDAD</td>
              <td><input type="text" class="form-control" id="ciudad" readonly/></td>
            </tr>
	</tbody>
		  <tbody id="particulares">
			  
      <tr>
   <td colspan="2"> 
     <button class="btn btn-default" onClick="ValidarFactura()">
       <span class="glyphicon glyphicon-send"></span> Guia
     </button>
     <button class="btn btn-primary" onClick="GenerarGuia()">
       <span class="glyphicon glyphicon-file"></span> Rotulo
     </button>
  </td>  
  </tr> 
 </tbody>
</table>
<div id="ModalRotulo" class="modal fade bd-example-modal-lg" role="dialog">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">ROTULO DE DESPACHOS</h4>
      </div>
      <div class="modal-body">
        <!-- Modal Cuerpo-->       
         <div id="ResultImport"></div>            
      </div>
      <div class="modal-footer">
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
</div>
</div> 
</body>
</html>