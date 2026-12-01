<?php
/*
	@ING CRISTIAN BULA 
	2023-07-22
*/
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Conteo Inventario ADG - WEB</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/ConteoInventario.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<div class="row">
  <div class="col-md-4">
	  <div class="panel panel-info">
<div class="panel-heading"><i class="fa-solid fa-table"></i>&nbsp;Conteo de inventario</div>
    <table width="200" border="1" class="table">
      <tbody>
        <tr>
          <th>Usuario</th>
          <td><input type="text" id="Usuario" class="form-control" style="text-transform: uppercase" placeholder="Usuario SAP" autocomplete="off"></td>
        </tr>
        <tr>
          <th>Almacen</th>
          <td><input type="text" id="Almacen" class="form-control" placeholder="Almacen" disabled readonly></td>
        </tr>
        <tr>
          <th>Ubicacion</th>
          <td><input type="text" id="Ubicacion" class="form-control" placeholder="Ubicacion"  disabled readonly></td>
        </tr>
    
        <tr>
          <th colspan="2" align="center">Conteos</th>
        </tr>
      <tr>
        <th colspan="2">
			<label class="checkbox-inline"><input type="radio" id="radio1" name="optradio" value="option1" disabled>1er.</label>
			<label class="checkbox-inline"><input type="radio" id="radio2" name="optradio" value="option2" disabled>2do.</label>
			<label class="checkbox-inline"><input type="radio" id="radio3" name="optradio" value="option3" disabled>3ro.</label>
			<label class="checkbox-inline"><input type="radio" id="radio4" name="optradio" value="option4" disabled>4to.</label>
		 </th>
      </tr>
		  
		  <tr>
          <th>Material</th>
          <td><input type="text" id="Material" class="form-control" placeholder="Material" disabled readonly></td>
        </tr>
		  <tr>
          <th>Cantidad</th>
          <td><input type="text" id="Cantidad" class="form-control" placeholder="Cantidad" disabled readonly></td>
        </tr>
		  <tr>
          <th>Lote</th>
          <td><input type="text" id="Lote" class="form-control" placeholder="Lote" disabled readonly></td>
        </tr>
		  <tr>
          <th>Vencimiento</th>
          <td><input type="text" id="Vencimiento" class="form-control" placeholder="Vencimiento" disabled readonly></td>
        </tr>
      </tbody>
      
    </table>
		  </div>
  </div>
  <div class="col-md-8"> </div>
</div>
	
	
	

<!------------------------------------------------------------------------------------------------------------------>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>
