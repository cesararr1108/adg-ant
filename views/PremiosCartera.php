<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Premios cartera</title>
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link rel="stylesheet" type="text/css" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link rel="stylesheet" type="text/css" href="../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<style>	
	
	html{
		font-size: 12px
	}
	
	.swal2-popup {
	  font-size: 1.6rem !important;
	}	
	.fech tr td span{
		color: #14669A;
	}	
	
	#tipo option{
		padding: 5px;
		border-bottom:  1px solid #D2FAFF;
		border-radius: 6px
	}
	#tipo option:focus{
		background-color: #80BEFF;
	}
	
</style>

</head>

<body>
	
	<table class="table table-sm table-striped">
		<thead>
			<tr>
				<th colspan="2" align="center" ><h4 class="text-center">PREMIOS POR CUMPLIMIENTO DE INDICADORES DPTO. CARTERA</h4></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>OFICINA</td>
				<td>
					<select class="form-control " id="oficina">
						<option value="1100">Monteria</option>
						<option value="1200">Cartagena</option>
						<option value="2100">Medellin</option>
						<option value="2200">Bogota</option>
						<option value="2400">Barranquilla</option>
						<option value="2300">Cali</option>
					</select>
				</td>
			</tr>
			<tr>
				<td>Mes</td>
				<td>
					<select id="mes" class="form-control"></select>
				</td>
			</tr>
			<tr>
				<td>Año</td>
				<td>
					<select id="ano" class="form-control"></select>
				</td>
			</tr>
			<tr>
				<td>Tipo indicador</td>
				<td>
					<select class="form-control" id="tipo" multiple style="height: 90px">
					
						<option value="1" selected>Vr cartera recaudada / Vr cartera total a recaudar</option>
						<option value="2">Vr cartera a 61 y más días (inicio de mes) / Vr cartera a 61 y más días (fin de mes)</option>
						<option value="3">Visitas efectivas a clientes</option>
						
					</select>
				</td>
			</tr>
			<tr>
				<td colspan="2"> 
					
					<button class="btn btn-success border border-success" id="consultar"> <i class="glyphicon glyphicon-search"></i> Consultar</button>
					<button class="btn btn-default border border-success" id="exportar"><i class="glyphicon glyphicon-save-file text-success"></i>Exportar</button>
					
				</td>
			</tr>
		</tbody>
	
	</table>
	<div class="alert alert-success" style="width: 30%;margin: 0 auto; text-align: center" ><h4 id="base"></h4></div>
	<br>
	<div id="resultados"></div>
	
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
<script type="text/javascript" src="../lib/js/funciones.js"></script>
<script type="text/javascript" src="../controllers/PremiosCartera.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>
