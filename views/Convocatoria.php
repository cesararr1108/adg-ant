<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <meta content="yes" name="mobile-web-app-capable">
  <meta content="#000" name="theme-color">
  <meta content="#000" name="msapplication-TileColor">
  <meta content="#000" name="apple-mobile-web-app-status-bar-style">
  <meta content="Convocatoria" name="apple-mobile-web-app-title">
<title>Convocatoria</title>
<link rel="stylesheet"  href="../resources/css/start/jquery-ui-1.9.2.custom.css">
<link rel="stylesheet"  href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet"  href="../resources/select2/css/select2.css" />
<link rel="stylesheet"  href="../resources/bdatoootstrap/bootstrap-5.0.2-dist/css/select2-bootstrap-5-theme.min.css">
<link rel="stylesheet"  href="../lib/SweetAlert2/SweetAlert2.css" >



<style>
	html{
		font-size: 0.9em
	}
	ul{
		border: 1px #87BAFF solid !important;
		border-radius: 5px !important;
		color: #1469FF;
	}
	.ui-item-hover:hover{
		background-color: #ECECEC
	}
	.ui-corner-all { border:none ; !important;}
	.datos-convocados tbody tr td{
		font-size: 0.9em
	}
	.swal2-container {
    z-index: 1060; /* Ajusta este valor según sea necesario */
}
</style>
</head>
<body class="m-0">

<input type="hidden" id="org_ses" value="<?php if(!empty($_SESSION["ses_NumOrg"] )){ echo $_SESSION["ses_NumOrg"] ;}?>" 
				   readonly/>
<input type="hidden" id="rol_ses" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"] ;}?>" 
				   readonly/>
<input type="hidden" id="tmp" value="" />


<div class="container-fluid p-1 shadow ">
 <div class="alert alert-danger" style="display:none"  id="msj_alertas"></div> 	
	
   <div class="card-title mb-2 fs-6 text-capitalize alert alert-primary p-1" id="des_modulo"></div>
	<div>
		<div class="row">
			<div class="col">
				<div class="input-group mb-3">
					<span class="input-group-text text-primary bg-light">
					   Evento activo
					</span>
					<select id="eventos" class="form-control form-select-md"></select>
					<span class="input-group-text btn  btn-outline-primary" id="btn-info-evento">
					  <i class="fa-solid fa-circle-info"></i>
					</span>
				</div>
			</div>
		</div>

    </div>
	<nav class="nav-tabs">
	  <div class="nav nav-tabs alert alert-primary p-0" id="nav-tab" role="tablist">
		<button class="nav-link active" 
				id="nav-convocatoria-tab" 
				data-bs-toggle="tab" 
				data-bs-target="#nav-convocatoria" 
				type="button" role="tab" 
				aria-controls="nav-convocatoria" 
				aria-selected="false">
			<i class="fa fa-plug-circle-plus "></i>&nbsp;Convocatoria</button>
		<button class="nav-link" 
				id="nav-profile-tab" 
				data-bs-toggle="tab" 
				data-bs-target="#nav-convocados" 
				type="button" role="tab" 
				aria-controls="nav-convocados" 
				aria-selected="false">
			<i class="fa fa-search "></i>&nbsp;Clientes confirmados</button>
	  </div>
	</nav>
	<div class="tab-content" id="nav-tabContent">
	  <div class="tab-pane fade show active " id="nav-convocatoria" role="tabpanel" aria-labelledby="nav-convocatoria-tab">
		  
		 <div class="row bg-light">
		   <div class="col">
				 <label class="input-group-text border-0 bg-light">Fecha limite convocatoria</label> 
			     <input type="text" readonly id="fecha_maxima_convocatoria" class="form-control form-control-sm form-control-plaintext bg-light p-1 border-0" >	
		   </div>
			<div class="col">
				<label class="input-group-text border-0 bg-light">minimo Aereo </label>
				<input type="text" readonly id="presupuesto_viajero_aereo" class="form-control form-control-sm border-0 bg-light" >
			</div>
			<div class="col">
			   <label class="input-group-text border-0 bg-light">minimo Terrestre </label>
			   <input type="text" readonly id="presupuesto_viajero_terrestre" class="form-control form-control-sm border-0 bg-light" >
			</div>		  
		 </div> 
		  
		<form class="form needs-validation mt-1" id="form" novalidate>
		<input type="hidden" 
				   id="usuario_id" 
			       name="usuario_id"
				   value="<?php if(!empty( $_SESSION["ses_Id"] )){ echo $_SESSION["ses_Id"];}?>" 
				   readonly/>
		 <input type="hidden" id="id_confirmado" value="0" readonly />
	     <div class=" p-1 data-registro"> 
		   <div class="  p-1">
			<div class="row">
			  <div class="col-md-6">
				<label class="m-1">Busqueda de cliente</label>
				<div class="input-group mb-3">
					 <span class="input-group-text text-dark" id="i-search-cliente">
						 <i class="fa fa-search"></i>
					 </span>
					<input type="text" autofocus="true" class="form-control text-primary" id="busqueda" name="busqueda"   />
				</div>
			  </div>
			  <div  class="col-md-6">
				<label class="m-1">*Cliente</label>
				<div class="row">
				  <div class="col-md-4"><input type="text" readonly id="codigo_sap" name="codigo_sap" class="form-control"  /></div>
				  <div class="col-md-8"><input type="text" readonly id="cliente" class="form-control" /></div>
				</div>
			  </div>
			</div><!--row-->

			<div class="row">
				<div  class="col-md-2">
					<label class="m-1">N° persona</label>
					<div class="input-group mb-3">
						 <button class="input-group-text text-dark post-load-sap btn btn-sm btn-light" id="btn-restar-clientes" onClick="restarPersonas()" type="button">
							 <i class="fa-solid fa-minus"></i>
						 </button>
						<input type="text" class="form-control text-primary post-load-sap text-center" maxlength="2" id="npersonas" name="npersonas" required onKeyPress="return vnumeros(event)"  value="1" readonly  />
						<button class="input-group-text text-primary post-load-sap btn btn-sm btn-light" onClick="sumaPersonas()" type="button">
							 <i class="fa-solid fa-plus"></i>
						 </button>
					</div>
				</div>
				<div  class="col-md-2">
					<label class="m-1">*Es viajero</label>
					<div class="input-group mb-3">

						<div class="btn-group d-block" role="group" aria-label="Basic radio toggle button group">
						  <input type="radio" class="btn-check post-load-sap" name="viajero" id="btnradio2" value="0" autocomplete="off"   checked>
						  <label class="btn btn-outline-primary" for="btnradio2">No</label>
						  <input type="radio" class="btn-check post-load-sap" name="viajero" id="btnradio1"  value="1" autocomplete="off"  >
						  <label class="btn btn-outline-primary" for="btnradio1">Si</label>
						</div>
					</div> 
				</div>
				<div  class="col-md-2">

						<label class="m-1">*Viaja por </label>
						<div class="input-group mb-3">
							<div class="btn-group d-block" role="group" aria-label="Basic radio toggle button group">
 							  <input type="radio" class="btn-check post-load-sap d-block" name="medio_transporte" id="viaja_aire"  autocomplete="off" value="a" />
							  <label class="btn btn-outline-primary" for="viaja_aire">Aire</label>				
							  <input type="radio"    class="btn-check post-load-sap" name="medio_transporte"   id="viaja_tierra" autocomplete="off" value="t" checked />
							  <label class="btn btn-outline-primary" for="viaja_tierra">Tierra</label>
							</div>
				    </div>
				</div>
			    <div  class="col-md-6">
					<label class="m-1">Necesita habitacion</label>
					<div class="input-group mb-3">
						 <span class="input-group-text ">
							<i class="fa-solid fa-square-h text-dark"></i>
						 </span>
						<select class="form-select text-primary post-load-sap" id="habitacion" name="habitacion" >
							<option value="0" selected>No</option>
							<option value="1">Sencilla</option>
							<option value="2">Doble</option>
						</select>
					</div>	
				</div>
			</div>
			<div  class="col-md-6">
					<label class="m-1">Día de asistencia</label>
					<div class="input-group mb-3">
						 <span class="input-group-text">
							<i class="fa-solid fa-calendar-days text-dark"></i>
						 </span>
						<select class="form-select text-primary post-load-sap" id="dia_asistencia" name="dia_asistencia" >
							<option value="TE" selected>TODO EL EVENTO</option>
							<option value="D1">DIA 1</option>
							<option value="D2">DIA 2</option>
						</select>
					</div>	
				</div>
	       <div class="row">
			 <div class="col">
				<div id="divTablaViajeros" class="bg-light shadow-sm p-1"></div>
			 </div>
	       </div>
			<div class="row">
				<div  class="col-md-6">
					<label class="m-1">*Teléfono contacto</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							 <i class="fa-solid fa-mobile-screen-button"></i>
						 </span>
						<input type="text" class="form-control text-primary post-load-sap" maxlength="50" minlength="6"  id="telefono" name="telefono" onKeyPress="return vnumeros(event)" required   />
					</div>	
				</div>
				<div  class="col-md-6">
					<label class="m-1">*Presupuesto</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							<i class="fa-solid fa-dollar-sign"></i>
						 </span>
						<input type="text" class="form-control text-primary post-load-sap format-number" id="presupuesto" name="presupuesto" onKeyPress="return vnumeros(event)" value="0" required  />
					</div>						
				</div>

			</div><!-- row -->			   
			   
			<div class="row">
				<div  class="col-md-6">
					<label class="m-1">*Departamento de origen</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							<i class="fa-regular fa-map"></i>
						 </span> 
						 <select class="form-control form-select text-primary post-load-sap" id="departamentos" name="departamento" required ></select>
						
					</div>						
				</div>
				<div  class="col-md-6">
					<label class="m-1">*Ciudad de origen</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							<i class="fa-regular fa-map"></i>
						 </span>
						<select class="form-control form-select text-primary post-load-sap" id="ciudades" name="ciudad" required ></select>
					</div>						
				</div>
			</div>
		</div>
			<div class="row mt-1">
	
				<div  class="col-md-6">
					<label class="m-1">*Tipo transporte</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							<i class="fa-regular fa-square-check"></i>
						 </span>
						 <select class="form-select text-primary " id="tipo_transporte" name="tipo_transporte" disabled >
							<option value="0" selected>No aplica</option>
						    <option value="1" >Transporte empresa</option>
							<option value="2" >Transporte propio</option>
						 </select>
					</div>						
				</div>				
				<div  class="col-md-6">
					<label class="m-1">*Nota transporte</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							<i class="fa-solid fa-dollar-sign"></i>
						 </span>
						<input type="text" class="form-control text-primary format-number"  id="nota_transporte" name="nota_transporte" disabled   onKeyPress="return vnumeros(event)" required value="0"  />
					</div>						
				</div>

			</div><!-- row -->
			<div class="row">
			    <div  class="col-md-6">
					<label class="m-1">Evento de cierre</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-dark">
							<i class="fa-solid fa-champagne-glasses"></i>
						 </span>
						<select class="form-select text-primary post-load-sap" id="id_evento_cierre" name="id_evento_cierre" >
							
						</select>
					</div>	
				</div>
				<div  class="col-md-6">
					<label  class="m-1"><i class="fa-regular fa-eye"></i> &nbsp;Observación </label>
					<textarea class="form-control form-text alert-warning post-load-sap" id="observacion" name="obs" maxlength="500"></textarea>
				</div>
			</div>
			<div class="row">
				<div  class="col-md-12">
					<label class="m-1">Email de contacto</label>
					<div class="input-group mb-3">
						 <span class="input-group-text text-primary">
							<i class="fa-regular fa-envelope"></i>
						 </span>
						<input type="email" class="form-control text-primary post-load-sap"  id="email" name="email"    />
					</div>						
				</div>			 
			</div>
			<div class="row mt-2">
				<div class="col-md-12">
					<button class="btn btn-outline-primary p-1 post-load-sap" id="guardar">
						<i class="fa-solid fa-floppy-disk " style="font-size: 18px"></i> Guardar
					</button> 
				</div> 
			</div>
		  </div>
		</form>
	  </div>
	  <div class="tab-pane fade  p-2" id="nav-convocados" role="tabpanel" aria-labelledby="nav-convocados-tab">
		 
		 <div class="row">
		    <div class="col-md-4">
			   <!--<label class="m-1">Zona de ventas</label>
			   <div class="input-group mb-3">
				   <span class="input-group-text text-primary">
				   		<i class="fa-solid fa-map-location-dot"></i>
				   </span>
				   <select class="form-select form-select-sm" id="zonas_ventas"></select>
				</div>-->
				<label class="m-1">Medio transporte</label>
			    <div class="input-group mb-3">
				   <span class="input-group-text text-primary">
				   		<i class="fa-solid fa-road"></i>
				   </span>
				   <select class="form-select form-select-sm" id="filtros_medio_transporte">
					 <option value="">Todos</option>
					 <option value="a">Aereos</option>
					 <option value="t">Terrestre</option>
					 <option value="n">No viajeros</option>
				   </select>
				</div>
			</div> 
		    <div class="col-md-4">
			 <label class="m-1">Oficina ventas</label>
				<select class="form-select form-select-sm" id="filtros_oficina_ventas"></select>
			</div> 
			<div class="col-md-4">
			  <label class="m-1">Filtro</label>
			  <input type="text" class="form-control text-primary form-control-sm" id="filtro"   />
			</div>
		  </div> 

		 <div class="row mb-2">	
		   <!--<div  class="col-md-6">
			  <label class="m-1">Filtrar por</label>
			  <div class="input-group mb-3">
				 <span class="input-group-text text-primary">
					<i class="fa-solid fa-filter"></i>
				 </span>
				  <select class="form-select form-select-sm">
				  	<option value="filtro_codigo_sap">Codigo sap</option>
					<option value="nombres">Nombres</option>
				  </select>
			  </div>						
			</div>-->
		  </div>
		  <div class="row mb-2">
		  	 <div class="col-12">
			    <button class="btn btn-sm btn-outline-primary" id="consultar_convocados"><i class="fa fa-search "></i>&nbsp; Consultar</button> 
				<button class="btn btn-sm btn-outline-success" id="exportar"><i class="fa-regular fa-file-excel"></i>&nbsp; Exportar</button>
				<button class="btn btn-sm btn-outline-danger" id="exportar_detallado"><i class="fa-regular fa-file-excel"></i>&nbsp; Exportar detallado</button> 
			</div>
		  </div>
		  <div class="row ">
			<div class="card shadow m-2" style="width: 26rem;">
			  <div class="card-body">
				<h5 class="card-title">Datos por oficinas</h5>
				<p class="card-text" id="datos_por_oficina"></p>
			  </div>
			</div>
			<div class="card shadow m-2" style="width: 26rem;">
			  <div class="card-body">
				<h5 class="card-title">Datos transporte</h5>
				<p class="card-text" >
					<div class="input-group input-group-sm mb-3">
					  <span class="input-group-text" id="inputGroup-sizing-sm"><i class="fa-solid fa-bus text-success"></i> &nbsp;Terrestres</span>
					  <input type="text" class="form-control" value="0" id="n_terrestres_modal" readonly aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm">
					</div>
				</p>
				
				<p class="card-text" >
					<div class="input-group input-group-sm mb-3">
					  <span class="input-group-text" id="inputGroup-sizing-sm"><i class="fa-solid fa-plane-departure text-danger"></i> &nbsp;Aereos</span>
					  <input type="text" class="form-control" value="0" id="n_aereos_modal"  readonly aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm">
					</div>
				</p>

				<p class="card-text" >
					<div class="input-group input-group-sm mb-3">
					  <span class="input-group-text" id="inputGroup-sizing-sm"><i class="fa-solid fa-plane-slash"></i> &nbsp;No viajeros</span>
					  <input type="text" class="form-control" value="0" id="n_no_viajeros_modal"  readonly aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm">
					</div>
				</p>

			    <p class="card-text" >
					<div class="input-group input-group-sm mb-3">
					  <span class="input-group-text" id="inputGroup-sizing-sm"><i class="fa-solid fa-plane-departure text-danger"></i> &nbsp;Valor tiquetes</span>
					  <input type="text" class="form-control" value="$0" id="p_valor_tiquetes_modal"  readonly aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm">
					</div>			  
			    </p>
			  </div>
			</div>
			<div class="card shadow m-2" style="width: 35rem;max-height: 200px; overflow: auto">
			  <div class="card-body">
				  <h5 class="card-title">Confirmados por zona</h5>
				  <div class="card-text"  id="zonas_sin_confirmados"></div>
				</div>
			</div>
	
		  </div>

		  <div class="row m-1 table-responsive-lg">
		  	<div id="result_convocados" class="p-1 table-responsive-lg"></div>
		  </div>
	  </div>
	</div>
</div>

	
<!-- Modal CREACION DE EVENTOS DE CIERRES  -->
<div class="modal fade " id="modal_info_evento" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content" >
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Información del evento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		  
		  <div class="row">
		  
		  	<div class="col-6">
			  <div class="mb-3 row alert-light shadow-sm">
				<label for="modal_info_lugar" class="col-sm-4 col-form-label"><b>Lugar del evento</b></label>
				<div class="col-sm-8 ">
				  <input type="text" readonly class="form-control-plaintext" id="modal_info_lugar" value="">
				</div>
			  </div>
			  <div class="mb-3 row alert-light shadow-sm">
				<label for="modal_info_direccion" class="col-sm-4 col-form-label"><b>Dirección</b></label>
				<div class="col-sm-8 ">
				  <input type="text" readonly class="form-control-plaintext" id="modal_info_direccion" value="">
				</div>
			  </div>
			  <div class="mb-3 row alert-light shadow-sm">
				<label for="modal_info_premios" class="col-sm-4 col-form-label"><b>Premios</b></label>
				<div class="col-sm-8 ">
				  <input type="text" readonly class="form-control-plaintext" id="modal_info_premios" value="">
				</div>
			  </div>
			  <div class="mb-3 row alert-light shadow-sm">
				<label for="modal_info_fecha_fin_terrestre" class="col-sm-4 col-form-label"><b>Fecha fin viajeros terrestres</b></label>
				<div class="col-sm-8 ">
				  <input type="text" readonly class="form-control-plaintext" id="modal_info_fecha_fin_terrestre" value="">
				</div>
			  </div>
			  <div class="mb-3 row alert-light shadow-sm">
				<label for="modal_info_fecha_fin_aereo" class="col-sm-4 col-form-label"><b>Fecha fin viajeros aereos</b></label>
				<div class="col-sm-8 ">
				  <input type="text" readonly class="form-control-plaintext" id="modal_info_fecha_fin_aereo" value="">
				</div>
			  </div>
			  <div class="mb-3 row alert-light shadow-sm">
				<label for="modal_info_evento_cierre" class="col-sm-4 col-form-label"><b>Evento cierre</b></label>
				<div class="col-sm-8 ">
				  <input type="text" readonly class="form-control-plaintext" id="modal_info_evento_cierre" value="">
				</div>
			  </div>
			  
			</div>
			<div class="col-6">
			   <h4>Laboratorios participantes</h4>  
			   <div class="p-2" id="list-lab" style="max-height: 400px; overflow: auto"></div>
			</div>
			  
		  </div>

      </div>
    </div>
  </div>
</div>	
	

<!-- Modal -->
<div class="modal fade" id="modal_det_convocado" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Detalle de clientes confirmados</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		  
		  <div class="row">
		  	<div class="col-4">
				 <div class="card">
				  <div class="card-body">
					<h5 class="card-title" id="tipo_habitacion_modal"></h5>
					<p class="card-text text-center" id="icon_tipo_habitacion_modal" ></p>
				  </div>
				 </div>
			</div>
			
			<div class="col-4">
				 <div class="card">
				  <div class="card-body">
					<h5 class="card-title" id="medio_transporte_modal"></h5>
					<p class="card-text text-center" id="icon_medio_transporte_modal" ></p>
				  </div>
				 </div>
			</div>
			<div class="col-4">
			  <div class="card">
				 <div class="card-body">
				    <h5 class="card-title">Presupuesto</h5>
					 <p class="card-text" id="presupuesto_modal"></p>
					 <p class="card-text" id="email_modal"></p>
				 </div>
			  </div>
			</div>
		  </div>
		  <div class="row">
			<div class="col-12">
				<textarea cols="10" rows="2" class="form-control alert-warning" id="obs_modal"></textarea>
			</div>
		  </div>
		  <div class="row">
		  	<div id="list_viajeros_modal"></div>
		  </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>	
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.js"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js" ></script>
<script type="text/javascript" src="../lib/SweetAlert2/SweetAlert2.js"></script>
<script type="text/javascript" src="../resources/fontawesome-free-6.1.2-web/js/all.js" ></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo  rand(); ?>"></script>
<script type="text/javascript" src="../resources/pwa/service-worker.js"></script>
<script type="text/javascript" src="../controllers/Convocatoria.js?<?php echo  rand(); ?>"></script>
</body>
</html>