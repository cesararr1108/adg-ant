<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Condiciones de pago </title>
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link rel="stylesheet" type="text/css" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link rel="stylesheet" type="text/css" href="../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<style>	
	.swal2-popup {
	  font-size: 1.6rem !important;
	}	
	.fech tr td span{
		color: #14669A;
	}	
	body{
		background-color: #ffffff;
	}
	html{
		
		font-size: 0.8rem !important;
		
	}
	
	.container{
		-webkit-box-shadow: 1px 2px 15px 5px #DBDBDB; 	
		box-shadow: 1px 2px 15px 5px #DBDBDB;
		background-color: #FDFDFD;
		height: 100%
	}
	
	
	
</style>
</head>

<body>
	
<div class="alert alert-info"><h4 class="text-center">Creación y modificación de codiciones de pago</h4></div>
	
<ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item">
    <a class="nav-link active"  data-toggle="tab" href="#principal" role="tab" aria-controls="principal"><i class="fa fa-plus-circle p-1"></i> &nbsp;Creación / Modiciación</a>
  </li>
  <li class="nav-item">
    <a class="nav-link"  data-toggle="tab" href="#listado" role="tab" aria-controls="listado" ><i class="fa fa-list p-1"></i> &nbsp;Listado Condiciones</a>
  </li>
</ul>
<input type="hidden" id="id" readonly value="0">
<div class="tab-content" id="myTabContent">
  <div class="tab-pane   active" id="principal" role="tabpanel">
		<br>
	  <table class="table" style="width: 50%" align="center">
		  <tbody>
			  <tr>
			  	<td>Condición</td>
				<td><input type="text"  class="form-control" id="condicion" maxlength="4"  ></td>
			  </tr>
			  <tr>
			  	<td>Dias</td>
				<td><input type="text"  class="form-control" id="dias" onKeyPress="return vnumeros(event)"  ></td>
			  </tr>
			  <tr>
			  	<td>Descuento</td>
				<td><input type="text"  class="form-control" id="dto" ></td>
			  </tr>
			  <tr>
			  	<td>Dias gracia</td>
				<td><input type="text"  class="form-control" id="dias_gracia" onKeyPress="return vnumeros(event)" ></td>
			  </tr>
		  	  <tr>
			  	<td colspan="2">
					<button class="btn btn-success" id="guardar"><i class="fa fa-save" ></i> &nbsp; Guardar</button>
					<button class="btn btn-default" id="nuevo"><i class="fa fa-doc" ></i> &nbsp; Nuevo</button>			
				</td>
			  </tr>
		 </tbody>
	  </table>
	
	</div>
  <div class="tab-pane fade" id="listado" role="tabpanel" >
	
	  <div class="alert alert-warning">
	  	<h4>Busqueda de condiciones</h4>
	  </div>
	  <br>
       <div class="form-group">
          <label for="busqueda" class="text-uppercase">Condición</label>                
          <div class="input-group">
             <input type="text" name="bsuqueda" id="bsuqueda" autocomplete="off"  class="form-control"  value=""  onKeyPress="exclusion(event)" >   
             <div class="input-group-append ">
               <button class="input-group-text btn btn-info" id="busqueda_total" onClick="listarCondiciones()"><i class="fa fa-list"></i></button>
             </div>
            </div>
        </div>	  
	  
	  <br>

	  <br>
	  <div id="result"></div>
  </div>

</div>
	
<script type="text/javascript" src="//code.jquery.com/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>	
<script type="text/javascript" src="../lib/js/datepicke-time/moments.js"></script>
<script type="text/javascript" src="../lib/js/datepicke-time/datepicker.js"></script>
<!--SWAL2 -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/CondicionesPago.js?<?php  echo(rand()); ?>"></script>		
</body>
</html>
