<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Equipos de tecnologia</title>
	<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"  />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
	
<link type="text/css" rel="stylesheet" href="../../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../../resources/select2/css/select2.css" >	

</head>
<style>
	.nav-item a i{
		padding: 3px;
		margin: 3px;
	}	
	.form-group button{
		margin-left: 5px;
	}


</style>
<body>
	<input type="hidden" id="oficina_session" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
	<div class="text-center"><h4>CREACIÓN/MODIFICACIÓN/ELIMINACIÓN DE EQUIPOS TECNOLOGICOS</h4></div>
	<div class="container p-3 " style="margin: 0 auto;">

		<ul class="nav nav-tabs" id="myTab" role="tablist">
		  <li class="nav-item">
			<a class="nav-link active" id="creacion-tab" data-toggle="tab" href="#creacion" role="tab" aria-controls="creacion" aria-selected="true"> <i class="fa fa-plus-circle"></i>Creacion/modificacion</a>
		  </li>
		  <li class="nav-item">
			<a class="nav-link" id="busqueda-tab" data-toggle="tab" href="#busqueda" role="tab" aria-controls="busqueda" aria-selected="false"><i class="fa fa-search"></i>Busqueda</a>
		  </li>
		</ul>
		<div class="tab-content" id="myTabContent">
		<div class="tab-pane fade show active" id="creacion" role="tabpanel" aria-labelledby="home-tab">
		<br>
			  	
			<div class="row">
			
				<div class="col-12">
				
								
					<div id="div_error_tipos"  style="display:none" class="alert alert-danger"></div>
					<div id="div_error_marcas" style="display:none" class="alert alert-danger"></div>
					<div id="div_error_so"     style="display:none" class="alert alert-danger"></div>
					<div id="div_error_dpto"     style="display:none" class="alert alert-danger"></div>
				</div>
			</div>
			<div class="row">

				
				<div class="col-md-6">
					<input type="hidden" id="id" value="0" readonly>

					 <div class="form-group">
					   <label for="TxtCodigo">Codigo</label>
					   <input type="text" class="form-control form-control-sm" placeholder="oficina/dpto/consecutivo" id="TxtCodigo" maxlength="15" tabindex="1" autocomplete="off" >
					 </div> 
					 <div class="form-group">
					   <label for="SlcOficina">Oficina</label>
					    <select class="form-control form-control-sm" id="SlcOficina" tabindex="2">
						   <option value="1100">1100</option>
						   <option value="1200">1200</option>
						   <option value="2100">2100</option>
						   <option value="2200">2200</option>
						   <option value="2300">2300</option>
						</select>
					 </div>
					 <div class="form-group">
					   <label for="SlcDpto">Dpto</label>
					   <select class="form-control form-control-sm " id="SlcDpto" tabindex="3"></select>
					 </div>		
					 <div class="form-group">
					   <label for="SlcTipos">Tipos</label>
					   <select class="form-control form-control-sm" id="SlcTipos" tabindex="4"></select>
					 </div>		
					 <div class="form-group">
					   <label for="SlcMarcas">Marcas</label>
					   <select class="form-control form-control-sm" id="SlcMarcas" tabindex="5"></select>
					 </div>	
					 <div class="form-group">
					   <label for="SlcSo">S.O.</label>
					   <select class="form-control form-control-sm" id="SlcSo" tabindex="6"></select>
					 </div>

					 <div class="form-group">
					   <label for="Txtserial">Serial</label>
					   <input type="text" class="form-control form-control-sm" id="Txtserial" maxlength="50" value="0" tabindex="7" >
					 </div> 

				</div>
				<div class="col-md-6">

					 <div class="form-group">
					   <label for="Txtdescripcion">Descripción</label>
					   <input type="text" class="form-control form-control-sm" id="Txtdescripcion" maxlength="255" tabindex="8" >
					 </div> 
					 <div class="form-group">
					   <label for="TxtCpu">Procesador</label>
					   <input type="text" class="form-control form-control-sm" id="TxtCpu" maxlength="50" tabindex="9" >
					 </div> 
					 <div class="form-group">
					   <label for="TxtRam">Ram (Gb)</label>
					   <input type="number" class="form-control form-control-sm" id="TxtRam" maxlength="10" tabindex="10" >
					 </div> 
					 <div class="form-group">
					   <label for="TxtDisco">Disco (Gb)</label>
					   <input type="number" class="form-control form-control-sm" id="TxtDisco" maxlength="10" tabindex="11" >
					 </div>	
										
					<div class="form-group">
					   <label for="TxtCosto">Costo</label>
					   <input type="text" class="form-control form-control-sm" id="TxtCosto" maxlength="14" value="0" tabindex="12" >
					 </div> 
					
					<div class="form-group" tabindex="13">
					   <label for="TxtEstado">Estado</label>
					   <select class="form-control form-control-sm" id="SlcEstado">
						   <option value="A">Activo</option>
						   <option value="I">Inactivo</option>
					   </select>
					 </div>
					<div class="form-group">
					    <label for="TxtUsuario">Usuario</label>
						<select class="form-control form-control-sm" id="TxtUsuario"  tabindex="13"  >
						</select>
					 </div> 
				</div>
				<div class="form-group">
					<label for="Btnguardar">&nbsp;</label>
					<button class="btn btn-success" id="Btnguardar"><i class="fa fa-save"></i> Enviar</button>
					 <button class="btn btn-default"><i class="fa fa-file" id="nuevo"></i>Nuevo</button>
				</div>
			</div>
			
 		</div>
		<div class="tab-pane fade" id="busqueda" role="tabpanel" aria-labelledby="profile-tab">
			<br>
		    <table class="table" width="99%">
				<tr>
					<td width="95%"><input type="text"  placeholder="Nombre equipo/marca/tipo/serial/codigo" class="form-control" id="filtro" ></td>
					<td width="5%"><button class="btn btn-sm btn-info" id="cargar_todos"><i class="fa fa-list"></i></button></td>
				</tr>
				<tr>
					<td colspan="2"> 	
						<label>Oficina</label>
						<select class="form-control form-control-sm" id="SlcOficina_filtro" >
						   <option value="1100">1100</option>
						   <option value="1200">1200</option>
						   <option value="2100">2100</option>
						   <option value="2200">2200</option>
						   <option value="2300">2300</option>
						</select>
					</td>
				</tr>
				<tr>
				  <td colspan="2">
					  
					  <button class="btn btn-success" id="Exportar"><i class="fa fa-file-excel p-1" ></i>Excel</button>
					  <button class="btn btn-danger" id="pdf"><i class="fa fa-file-pdf p-1" ></i>PDF</button>
					
				 </td>
				</tr>
			  
			</table>
			<div id="result"></div>
		 </div>
		
		</div>

	</div>

	
	

<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
<script  src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>	
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>
<script src="../../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../../resources/select2/js/select2.full.min.js"></script>
<script src="../../lib/js/funciones.js?<?php echo rand(); ?>"></script>
<script src="../../controllers/sys/Equipos.js?<?php  echo  rand(); ?>"></script>
</body>
</html>
