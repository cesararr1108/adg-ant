<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Eventos comerciales</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet"  href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet"  href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet"  href="../resources/select2/css/select2.css" />
<link rel="stylesheet"  href="../resources/bootstrap/bootstrap-5.0.2-dist/css/select2-bootstrap-5-theme.min.css">
<link rel="stylesheet"  href="../lib/SweetAlert2_V10/dist/sweetalert2.css" >

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js" ></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../resources/fontawesome-free-6.1.2-web/js/all.js" ></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo  rand(); ?>"></script>
<script type="text/javascript" src="../controllers/EventosComerciales.js?<?php echo  rand(); ?>"></script>
<style>
	body{
		background-color: #F9F9F9
	}
    div.datepicker{
		padding: 10px;
		box-shadow: 10px 10px 6px #F3F3F3;;
	}
	.datepicker th.dow{
		padding: 5px;
		background-color: #F3F3F3;
		border-bottom:1px solid #CCCCCC;
		border-radius: 0;
	}
	.datepicker td.day{
		padding: 6px;
		border-radius: 5px;
		width: 22px
	}
	.datepicker td.day:hove{
		background-color: #929292
	}
	.datepicker td.active{
		background-color: #24B0F4
	}
	.datepicker td.active.day{
	   background-color: #3AB7F4;
	}
	#eventos_cierres{
		border: 1px solid #DBDBDB
	}
	label{
		font-weight: 600
	}
	.input-group-text{
		background-color: #FFFFFF !important;
	}
	.form-control{
		border: 1px solid #AFAFAF
	}
	.thead-list-eventos {
    	position: sticky;
    	top: 0;
		background-color: #ffffff;
		animation: 1s ease-in;
	}
	
	.rows-lab{
		border: 1px solid #F0F0F0;
		border-radius: 5px;
		margin: 2px;
		background-color: #F5F5F5
	}
</style>
</head>

<body>
<input type="hidden" id="id-evento" value="0" readonly>
<input type="hidden" id="Ofi"    value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly/>
<input type="hidden" 
				   id="org_ses" 
				   value="<?php if(!empty($_SESSION["ses_NumOrg"] )){ echo $_SESSION["ses_NumOrg"] ;}?>" 
				   readonly/>
			<input type="hidden" 
				   id="usuario_ses" 
				   value="<?php if(!empty($_SESSION['ses_Login'])){ echo $_SESSION['ses_Login'] ;}?>" 
				   readonly/>	
	
<!-- Modal CREACION DE EVENTOS DE CIERRES  -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Creación de eventos de cierre</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label class="p-1">Nombre</label>
		<input class="form-control" id="nombre_evento_cierre">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-outline-info" id="guardar_evento_cierre">Guardar</button>
      </div>
    </div>
  </div>
</div>	
	
	

<div class="modal fade bd-example-modal-lg" id="modal-labs" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog modal-xl">
    <form class="form needs-validation mt-3" id="form2" onsubmit="event.preventDefault();"  novalidate>
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Laboratorios participantes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		    <input type="hidden" id="id-evento-modal" readonly>
 			<div class="row p-1">
				<div class="col-9 ">
					<label class="m-1 cl_input_csv_lab">Laboratorios participantes</label>
					<input type="file" class="form-control cl_input_csv_lab" id="lab-csv-modal" name="lab-csv-modal"  >
				</div>
				<div class="col-1">
					<label class="m-1 ">Agregar</label>
					<center>
						<button type="button" class="btn btn-outline-success shadow-sm add-row-lab-modal "><i class="fa-solid fa-plus"></i></button>
					</center>
				</div>
				<div class="col-2 text-center">
					<label class="m-1">Eliminar lab</label>
					<center>
						<button type="button" class="btn btn-outline-danger shadow-sm" onClick="EliminarLabsSave()"><i class="fa-solid fa-trash "></i></button>
					</center>
				</div>
			</div>
		  
			<div class="row" id="list-lab-modal"></div> 
      </div>
      <div class="modal-footer">
		<button type="submit" class="btn btn-outline-success" id="guardar-lab-modal" ><i class="fa-solid fa-flask"></i>&nbsp;Guardar</button>
        <button type="button" class="btn btn-outline-danger" id="cancelar-lab-modal" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i>&nbsp;Cancelar</button>
      </div>
    </div>
   </form>
  </div>
</div>
<!--<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lista_lab_csv">
  Launch demo modal
</button>-->
<div class="container card shadow rounded-2">
	<div class="row" >
	   <div class="col-12">
			<h6 align="center">
				<img src="../resources/icons_modulos/06/0632.png" width="25" height="25" class="rounded-circle m-1 shadow-sm border-1">0632-EVENTOS COMERCIALES</h6>
		</div>
	 </div>

	<nav class="row p-1">
	  <div class="nav nav-tabs" id="nav-tab" role="tablist">
		<button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true"><i class="fa fa-pencil"></i> &nbsp;Creación</button>
		<button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><i class="fa fa-search"></i>&nbsp;Búsqueda</button>
	  </div>
	</nav>
	<div class="tab-content " id="nav-tabContent">
	  <div class="tab-pane fade show active " id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
		<form class="form needs-validation mt-3" id="form" onsubmit="event.preventDefault();"  novalidate>
			
			<input type="hidden" 
				   id="org" 
				   name="organizacion_ventas" 
				   value="" 
				   readonly/>
			<input type="hidden" 
				   id="usuario" 
				   name="usuario" 
				   value="" 
				   
				   readonly/>	
			<input type="hidden" readonly id="id" value="0" name="id" />

		  <div class="card shadow-sm p-2">
			<div class="row">
			  <div class="col">
				<label class="m-1">Nombre del evento</label>
				<input type="text" class="form-control" id="nombre" maxlength="255" minlength="10" name="nombre" required />
				   <div class="invalid-feedback">
					  El nombre es obligatorio!
					</div>
			  </div>
			  <div class="col">
				<label class="m-1">Oficina</label>
				<select class="form-control form-select" id="oficinas" name="oficina_ventas" required></select>
				<div class="invalid-feedback">
					Por favor seleccione la oficina!
				</div>
			  </div>
			</div>
			  
			<div class="row">
			  <div class="col">
				<label class="m-1"><b>Fecha inicio evento</b></label>
				<input type="date" class="form-control fechas" name="fecha_inicio" id="fecha_inicial" required>
				 <div class="invalid-feedback">
					 Este campo es obligatorio!
				</div>
			  </div>
			  <div class="col">
				<label class="m-1"><b>Fecha final evento</b></label>
				<input type="date" class="form-control fechas" name="fecha_fin" id="fecha_final" required>
				 <div class="invalid-feedback">
					 Este campo es obligatorio!
				</div>
			  </div>
			</div>
			  
			<div class="row">
			  <div class="col">
				<label class="m-1"><b>Fecha fin viajeros terrestre</b></label>
				<input type="date" class="form-control fechas" name="fecha_fin_terrestre" id="fecha_fin_terrestre" required>
				 <div class="invalid-feedback">
					 Este campo es obligatorio!
				</div>
			  </div>
			  <div class="col">
				<label class="m-1"><b>Fecha fin viajeros aéreos</b> </label>
				<input type="date" class="form-control fechas" name="fecha_fin_aereo" id="fecha_fin_aereo" required>
				 <div class="invalid-feedback">
					 Este campo es obligatorio!
				</div>
			  </div>
			</div>	
			<div class="row">
				<div class="col">
					<label class="m-1"><b>Presupuesto min. Aereos</b></label>
					<input type="text" class="form-control fechas format-number" name="presupuesto_aereo" id="presupuesto_aereos" required onKeyPress="return vnumeros(event)">
					 <div class="invalid-feedback">
						 Este campo es obligatorio!
					</div>	
				</div>
				<div class="col">
					<label class="m-1"><b>Presupuesto min. Terrestres</b></label>
					<input type="text" class="form-control fechas format-number" name="presupuesto_terrestre" id="presupuesto_terrestres" required onKeyPress=" return vnumeros(event)">
					 <div class="invalid-feedback">
						 Este campo es obligatorio!
					</div>
				</div>
			</div>
			<div class="row">
				
			  <div class="col-4">
				 <label class="m-1"><b>Fecha fin convocatoria</b></label>
				 <input type="date" class="form-control fechas" name="fecha_fin_convocatoria" id="fecha_fin_convocatoria" required>
				 <div class="invalid-feedback">
					Este campo es obligatorio!
				  </div>
			  </div>				
			  <div class="col-4">
				<label class="m-1">Evento cierre</label>
				<div class="input-group mb-3 ">
				 <select class="form-control form-select" id="eventos_cierres" name="id_evento_cierre"  ></select>
					
				 <span class="input-group-md" id="basic-addon1" >
					<!-- <label class="">&nbsp;</label><br>-->
				    <button type="button" class="btn btn-sm btn-outline-primary p-2 shadow-sm"  id="add-evento-cierre"><i class="fa fa-plus-circle"></i></button>
				 </span>
			   </div>			  
			 </div>
			  <div class="col-4 align-content-center align-items-center">
				  <label class="m-1">Estado</label>
				  <select class="form-select form-select-md" name="estado" id="estado" >
				     <option value="A" selected>Activo</option>
					 <option value="I" >Inactivo</option>
				  </select>
			  </div>
			</div>
			
			<div class="row p-1">
			   <div class="card shadow-sm bg-light border-1 p-1 border-light">
				   <h6><i class="fa-solid fa-map-location-dot"></i> Info de lugar y logistica</h6>
				   
				  <div class="row p-1">
					  <div class="col">
						<label class="m-1">Lugar del sitio</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								<i class="fa-solid fa-hotel"></i>
							 </span> 
							 <input class="form-control text-primary" maxlength="60" id="info_lugar" name="info_lugar" required >
							<div class="invalid-feedback">
					 			Por favor digite el lugar donde sera el evento!
							</div>
						</div>
					  </div>
					  <div class="col">
						<label class="m-1">Dirección</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								<i class="fa-regular fa-map"></i>
							 </span> 
							 <input class="form-control text-primary" maxlength="60" id="info_direccion" name="info_direccion" required >
							<div class="invalid-feedback">
								 Por favor digite la dirección!
							</div>
						</div>
					  </div>
				   </div>
				  <div class="row p-1">
					  <div class="col">
						<label class="m-1">Premios</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								<i class="fa-solid fa-trophy"></i>
							 </span> 
							 <textarea class="form-control text-primary" id="info_premios" maxlength="150" name="info_premios"  ></textarea>
						</div>
					  </div>
				   </div>
				   
			   </div>  
			</div>  
			  
			<div class="row p-1 mt-2">
				<div class="col-10">
					<label class="m-1">Laboratorios participantes</label>
					<input type="file" class="form-control" id="lab-csv" >
				</div>
				<div class="col-1">
					<label class="m-1">Agregar</label>
					<center><button type="button" class="btn btn-outline-success shadow-sm add-row-lab " id="add-row-lab"><i class="fa-solid fa-plus"></i></button></center>
				</div>
				<div class="col-1">
					<label class="m-1">Limpiar</label>
					<center><button type="button" class="btn btn-outline-warning shadow-sm" onClick="limpiarListLab(1)"><i class="fa-solid fa-broom"></i></button></center>
				</div>
			</div>
			<div class="row" id="list-lab"></div> 
			  
			<div class="row">
			  <div class="col m-1">
				  <div class="card p-1 mt-2">
					<label class="m-1">Banner 1</label>
					<input type="file" class="form-control" onchange="previewImage(event, '#img-banner-1')"
  id="img_publicitaria_1" name="img_publicitaria_1">
					<img class="" src="" id="img-banner-1" width="100%" height="130">
					<label class="m-1">Banner 2</label>
					<input type="file" class="form-control"  onchange="previewImage(event, '#img-banner-2')"  id="img_publicitaria_2" name="img_publicitaria_2">
					<img class="" src="" id="img-banner-2"  width="100%" height="130">
				  </div>
			  </div>
			</div>
			 <div class="row">
			     <div class="col m-1">
					  <button class="btn btn-outline-success shadow-sm" type="submit" id="guardar"><i class="fa-regular fa-floppy-disk"></i><span class="p-1">Guardar</span></button>
					 <button class="btn btn-outline-secondary shadow-sm" id="nuevo" type="reset"  ><i class="fa-solid fa-file-circle-plus"></i><span class="p-1">Nuevo</span></button>
				 </div>
			  </div>
		  </div>
		</form>
	  </div>
	  <div class="tab-pane fade p-2" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
		

		<div class="row">
			  <div class="col">
				<label class="m-1">Fecha inicio evento</label>
				<input type="date" class="form-control fechas" name="sh_fecha_inicio" id="sh_fecha_inicio" required>
			  </div>
			  <div class="col">
				<label class="m-1">Fecha final evento</label>
				<input type="date" class="form-control fechas" name="sh_fecha_final" id="sh_fecha_final" required>
			  </div>
		</div>
		 <div class="row">
		  	 <div class="col">
				<label class="m-1">Estado</label>
				<select class="form-select" id="sh_estado">
					<option value="A">Activos</option>
					<option value="I">Inactivos</option>
				</select>
			  </div>
		  	 <div class="col">
				<label class="m-1">Oficina</label>
				<select  name="sh_oficinas" id="sh_oficinas"class="form-select"  >
				  
				</select>
			  </div>
		  </div>
		<div class="row">
			<div class="container-fluid mt-4">
				<div class="input-group mb-3">
				
				  <input type="text" class="form-control form-control-sm" id="filtro" placeholder="nombre/oficina/usuario">
				   <span class="input-group-text text-primary">
					 <button class="btn btn-sm btn-outline-primary" id="buscar-evento"><i class="fa-solid fa-search"></i></button>
				   </span>
				</div>  
			</div>
		 </div>
		  <div class="row">
		  
		  	<h5 class=""><span id="n-result-busqueda"></span> &nbsp;resultados </h5>
			<div class="p-1" id="result">
			  
			</div>
		  </div>
		
	  </div>
	  <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">...</div>
	</div>	
</div>
<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }

        form.classList.add('was-validated')
      }, false)
    })
})()	
</script>
</body>
</html>
