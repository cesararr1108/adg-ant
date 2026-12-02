<?php 
 /*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();

?>
<html>
<head> 
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Politicas de devolucion</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >

<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>

<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../controllers/politica_devolucion.js?<?php  echo(rand()); ?>"></script>  
<style>
.swal2-popup {
  font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
[data-notify] { z-index: 9999 !important; }
	
	
md-toast.md-error-toast-theme {
    background-color: #3B3B3B;
    position: 'top right'
}
	
select option{
color:"#000000";
}

	
</style>
<!------------------------------------------------------------------------------------------------------------------>

</head>
<body>
	<input type="hidden" id="oculto" readonly>
	</br>
<div  id="Formulario" class="container-fluid" >
	
	<div class="panel with-nav-tabs panel-info">
		<div class="panel-heading">			
			<ul class="nav nav-tabs">
				<li id="btn1" class="active"><a href="#crear" data-toggle="tab">Crear</a></li>
				<li id="btn2"><a href="#buscar" data-toggle="tab">Buscar</a></li>         
			</ul>			
		</div>
		
		<div class="panel-body">
			<div class="tab-content">
				<h4 class="alert alert-warning" role="alert" >POLITICAS DE DEVOLUCIÓN </h4>
				
				<div class="tab-pane fade in active" id="crear">

					<table class="table">

						<tr>
							<td><label>  Descripción código SAP  </label></td>
							<td><select class="form-control" id="SlcLaboratorios" style="width: 100%" ></select></td>
						</tr>
						<tr>
							<td><label>Código SAP Laboratorio</label></td>
							<td><input type="text"class="form-control" id="codigolaboratorio" readonly ></td>
						</tr>
						<tr>
							<td><label>Tiempo de devolución </label></td>
							<td><select class="form-control" id="SlcCategorias" style="width: 100%"></select></td>
						</tr>
						<tr>
							<td><label>Causales que aceptan </label></td>
							<td><select class="form-control" id="SlcCausales"  style="width: 100%" ></select></td>
						</tr>
						<tr>
							<td>Observacion</td>
							<td><textarea class="form-control alert-warning" id="observacion" rows="3"></textarea></td>
						</tr>
						<tr>
							<td><label>Anexo pdf  </label></td>
							<td><input type="file" class="form-control" value="" id="archivo"> </td>
						</tr>
						<tr>
							<td><label> Fecha actualización. </label></td>
							<td>
								<input type="date" id="fecha" name="trip-start" class="form-control" 
								   style="label {
										  display: block;
										  font: 1rem 'Fira Sans', sans-serif;
										 }

								 input,
								 label {
											margin: .4rem 0;
											  }">
							</td>

						</tr>
						<tr>
						   <td colspan="2"><input type="submit" value ="Guardar" id="guardar" class="btn btn-danger" ></td>
						</tr>

					</table>
					
				</div>
				
				<div class="tab-pane fade in" id="buscar">
			
					<h5>Fitros</h5>
					<input type="text"  id="busqueda" class="form-control" placeholder=" LABORATORIO"><br>
					<input type="submit" value ="Consultar" id="consultar" class="btn btn-danger"><br><br>

					 <div  id="result" ></div>
				</div>
				
		
				
			</div>
		</div>
		
	</div>
	
	
<!--	
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li id="btn1" class="active"><a href="#crear" data-toggle="tab">Crear</a></li>
            <li id="btn2"><a href="#buscar" data-toggle="tab">Buscar</a></li>         
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">

		</div>
	</div>
</div>
	-->

</div>
</body> 
</html>