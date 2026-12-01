<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bases para premios de cartera </title>
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link rel="stylesheet" type="text/css" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link rel="stylesheet" type="text/css" href="../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<style>	
	.swal2-popup {
	  font-size: 1.6rem !important;
	}	
	.fech tr td span{
		color: #14669A;
	}	
	body{
		background-color: #F8F8F8;
	}
	
	.container{
		height: 100%
	}
</style>

</head>

<body >
	
	<div class="container" style="width: 90%; margin: 0 auto; padding: 10px; margin-top: 5px">
		
		<h4 class="text-center alert-info alert" >BASE PARA PREMIOS DE CARTERA</h4>
		  <br>
			
		  	<ul class="nav nav-tabs" id="myTab" role="tablist">
			  <li class="nav-item">
				<a class="nav-link active"  data-toggle="tab" href="#principal" role="tab" aria-controls="principal"><i class="fa fa-plus-circle p-1"></i> &nbsp;Base premios</a>
			  </li>
			  <li class="nav-item">
				<a class="nav-link"  data-toggle="tab" href="#c61" role="tab" aria-controls="c61" ><i class="fa fa-list p-1"></i> &nbsp;Facturas C61</a>
			  </li>
			  <li class="nav-item">
				<a class="nav-link"  data-toggle="tab" href="#autorizaciones" role="tab" aria-controls="autorizaciones" ><i class="fa fa-list p-1"></i> &nbsp;Autorizaciones</a>
			  </li>
			</ul>
			<div class="tab-content p-2" id="myTabContent">
			  <br>
			  <div class="tab-pane  active p-1 " id="principal" role="tabpanel">
				  
					  <div class="form-group row">
						<label for="base_premio_recaudo" class="col-md-4 col-form-label">Base premio por recaudo</label>
						<div class="col-md-8">
						  <input type="text"  class="form-control" id="base_premio_recaudo" value="">
						</div>
					  </div>
					  <div class="form-group row">
						<label for="base_premio_visita" class="col-md-4 col-form-label">Base premio por visitas</label>
						<div class="col-md-8">
						  <input type="text"  class="form-control" id="base_premio_visita" value="">
						</div>
					  </div>
					  <div class="form-group row">
						<label for="base_premio_mora" class="col-md-4 col-form-label">Base premio mora </label>
						<div class="col-md-8">
						  <input type="text"  class="form-control" id="base_premio_mora" value="">
						</div>
					  </div>
					  <div class="form-group row">
						  <div class="col-md-12">

							  <button class="btn btn-success" id="guardar"> <i class="fas fa-save"  ></i>&nbsp;Guardar </button>

						  </div>	  
					  </div>					
			  </div>
			  	
			  <div class="tab-pane fade" id="c61" role="tabpanel">
		
				<fieldset style="border: 1px solid #C1D7EC; padding: 5px; border-radius: 5px">

					<legend style="border: none; margin-top: 5px; width: auto">Archivos para analisis indicador de mora mayor a 61 dias</legend>

					<div class="row">
						<div class="col-md-6">

							<label for="mes" class="form-label">Año</label>
							<select class="form-control" id="ano"></select>

						</div>
						<div class="col-md-6">

							<label for="ano" class="form-label">Mes</label>
							<select class="form-control" id="mes"></select>

						</div>
					</div>
					<div class="row">

						<div class="col-md-12">
							<label for="oficina" class="form-label">Oficina</label>
							<select class="form-control" id="oficina"></select>
						</div>				

					</div>

					  <h4 class="text-center alert-warning" >CSV (CARTERA MORA 61 DIAS INICIAL) <i class="fa fa-info-circle btn" data-toggle="modal" data-target="#myModal"></i></h4>

					<div class="mb-3">
							<label for="formFile" class="form-label">Archivo Csv</label>
							<input type="file" id="SubirCsvIni" class="form-control"   />

						<div class=" alert-success" style="display: none"  id="archivo_success_ini">
							<div class="row">
								<div class="col-md-6"> <h4>Archivo cargado  &nbsp; <i class="fa fa-check"></i></h4> </div>
								<div class="col-md-6"> <button class="btn btn-default" style="float: right" id="montar_csv_ini">Montar archivo<i class="fa fa-file-upload text-success"></i></button></div>
							</div>
						</div>
						</div>

					  <div id="table_csv_ini" style="max-height: 300px; overflow: auto"></div>

					  <br>
					  <h4 class="text-center alert-danger" >CSV (CARTERA MORA 61 DIAS FINAL) <i class="fa fa-info-circle btn" data-toggle="modal" data-target="#myModal"></i></h4>
						<div class="mb-3">
							<label for="formFile" class="form-label">Archivo Csv</label>
							<input class="form-control" type="file" id="SubirCsvFin">
							<div class=" alert-success"   style="display: none"  id="archivo_success_fin">

								<div class="row">

									<div class="col-md-6">
									   <h4>Archivo cargado  &nbsp;<i class="fa fa-check"></i></h4> 
									</div>
									<div class="col-md-6">
									<button class="btn btn-default" style="float: right" id="montar_csv_fin">Montar archivo<i class="fa fa-file-upload text-success"></i></button>
									</div>
								</div>

						  </div>
						</div>
					   <div id="table_csv_fin"></div>			
					<br>
					<br>
					<button class="btn btn-defaul"><i class="fa fa-save text-primary"></i> Subir archivos</button>
				</fieldset>
				  
			  </div>
				
			  <div class="tab-pane fade" id="autorizaciones" role="tabpanel">
				  <div class="alert alert-danger">NOTAS DESCONTADAS MES ACTUAL</div>
						
					  
					  <div class="form-group row">
						<label for="mes_nota" class="col-md-4 col-form-label">Mes</label>
						<div class="col-md-8">
						  <select class="form-control" id="mes_nota" ></select>
						</div>
					  </div>
					  <div class="form-group row">
						<label for="ano_nota" class="col-md-4 col-form-label">Año</label>
						<div class="col-md-8">
						  <select class="form-control" id="ano_nota" ></select>
						</div>
					  </div>
					  <div class="form-group row">
						<label for="sociedad" class="col-md-4 col-form-label">Año</label>
						<div class="col-md-8">
						  <select class="form-control" id="sociedad">
							  <option value="1000">1000</option>
							  <option value="2000">2000</option>
						  </select>
						</div>
					  </div>
				      <div class="form-group row">
						<label for="" class="col-md-4 col-form-label">Notas (CSV) ( Numero,Clase,Cod sap,Valor)</label>
						<div class="col-md-8">
						  <input type="file" class="form-control" id="notas_csv"> 
						</div>
					  </div>			  	  
					  <div class="form-group row">
						  <div class="col-md-12">

							  <button class="btn btn-success" id="subir_csv_notas"> <i class="fas fa-save"  ></i>&nbsp;Autorizar notas </button>
							  <button class="btn btn-default" id="nuevo_csv_nota"><i class="fas fa-file"  ></i>&nbsp;Nuevo</button>

						  </div>	  
					  </div>	
				  <br>
				  <table class="table ">
					  <tr>
					  	<td><div class="alert alert-warning" > REGISTROS CARGADOS <h4><span style="display:inline-block" id="reg_cargados">0</span></h4> </div></td>
						  	
						  <td><div class="alert alert-info" > PRESUPUESTO MES SELECCIONADO<h4><span style="display:inline-block" id="valor_pre_actual">0</span></h4> </div>
						  </td>
						  <td><div class="alert alert-danger" > VALOR NOTAS<h4><span style="display:inline-block" id="valor_notas_descontadas">0</span></h4> </div>
						  </td>
						  <td><div class="alert alert-success" > NUEVO PRESUPEUSTO<h4><span style="display:inline-block" id="valor_nuevo_pre">0</span></h4> </div>
						  </td>

					  </tr>
				  </table>
				  
				  <hr>
				  <div id="result_table_csv_notas"</div>
			  </div>
				
			</div>

	</div>


	
	
<div class="modal fade " 
id="procesando" 
tabindex="-1" 
role="dialog"  
aria-hidden="true"
data-keyboard="false"
data-backdrop="static"
href="#"
 >
  <div class="modal-dialog" style="color: " role="dialog">
    <div class="modal-content">
      <div class="modal-header text-center">
  
      </div>
      <div class="modal-body">
			<div  class="alert alert-danger text-center">CARGANDO</div>
      </div>
    </div>
  </div>
</div>	
	
	
	
	<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Formato del archivo CSV</h4>
      </div>
      <div class="modal-body">
        
		  <table class="table table-sm">
		  
		  	<thead>
			  <tr>
				<th>OFICINA</th>
				<th>NUMERO FACTURA</th>
				<th>VALOR MORA</th>
			  </tr>  
			</thead>
			<tbody>
				<tr>
					<td>2200</td>
					<td>500003456</td>
					<td>34000000</td>
				</tr>  
				<tr>
					<td>1100</td>
					<td>293003456</td>
					<td>34000000</td>
				</tr> 
				<tr>
					<td>1200</td>
					<td>100003456</td>
					<td>34000000</td>
				</tr> 
				<tr>
					<td>2100</td>
					<td>60002345</td>
					<td>34000000</td>
				</tr>
				<tr>
					<td>2300</td>
					<td>300023456</td>
					<td>34000000</td>
				</tr> 
			</tbody>
		  </table>
		  
		  <div class="alert alert-danger">EL ARCHIVO DEBE ESTAR SEPARADO POR ';'</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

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
<script type="text/javascript" src="../controllers/BasePremiosCartera.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>
