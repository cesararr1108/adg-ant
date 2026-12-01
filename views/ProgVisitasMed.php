<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/blitzer/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css">

<title>Programador de visitas medicas</title>
<style>
	.swal2-popup {
  		font-size: 1rem !important;
	}	
	html {
  		font-size: 0.9rem !important;
	}
	.panel-body{
		background-color: #ffffff;
	}
	.loading_cliente{
		background: url('../resources/icons/Spinner-1s-200px.gif');
		background-repeat: no-repeat;
		background-size: 30px 30px;
		background-position: left;
		padding-left: 32px;
	}
</style>
</head>

<body>
<input type="hidden" readonly id="id_medico" value="0">
<input type="hidden" readonly id="id" value="0">
<div class="panel with-nav-tabs panel-danger">
	<div class="panel-heading" 	>
		<ul class="nav nav-tabs">
			<li class="active" 	><a href="#dvProg" 	  style="text-decoration: none"	data-toggle="tab">Programación</a></li>
			<li class="" 	><a href="#dvGestion" style="text-decoration: none"	data-toggle="tab">Gestión <span class="badge bg-danger" id="n_pendientes"></span></a></li>     
		</ul>

		<div class="panel-body">
			<div class="tab-content">
				<div class="tab-pane  in active" id="dvProg">
					
					<div class="row">
                        <div class="col-lg-9">
							 <div id="Notificacion" class="alert alert-danger" role="alert" style="display: none">
							  <span class="glyphicon glyphicon-exclamation-sign" ></span>
							  <span class="sr-only">Error:</span>LA PROGRAMACION DEBE SER REALIZADA ANTES DE LAS 8:00 A.M. LUEGO SOLO IMPREVISTOS.		  
							 </div>
						  <div class="panel panel-danger">
							<div class="panel-heading">DILIGENCIE EL FORMULARIO</div>  
									<table class="form " width="100%">
										<tr>
											<td>Fecha Prog.</td>
											<td  colspan="2"><input class="form-control form-prog" id="fecha_prog" readonly></td>
										</tr>
										<tr>
											<td >Buscar medico</td>
											<td colspan="2"><input class="form-control form-prog" id="medico"></td>
										</tr>
										<tr>
											<td >Id. medico</td>
											<td colspan="2"><input class="form-control form-prog" id="medico_identificacion" readonly></td>
										</tr>
										<tr>
											<td >Nombre medico</td>
											<td colspan="2"><input class="form-control form-prog" id="medico_nombre" readonly></td>
										</tr>
										<tr>
											<td >Especialidad</td>
											<td colspan="2"><input class="form-control form-prog" id="medico_especialidad" readonly></td>
										</tr>

										<tr>
											<td >Tipo</td>
											<td colspan="2">
												<select class="form-control form-prog" id="medico_tipo_prog">
													<option value="P">Programada</option>
													<option value="I">Imprevista</option>
												</select>
											</td>
										</tr>
										<tr>
											<td >Motivo visita</td>
											<td colspan="2">
												<select class="form-control form-prog" id="medico_motivo">
													<option value="">Seleccione</option>
													<option value="I">Impacto</option>
													<option value="S">Seguimiento</option>
													<option value="N">Negociacion</option>
												</select>
											</td>
										</tr>
										<tr>
										  <td></td>
										  <td> </td>
										  <td></td>
									  </tr>
									  <tr>
									  	<td colspan="3">
									  		
									  		<div class="row">
									  			<div class="col-md-4 col-sm-12">
									  				<label class="form-label" for="medico_objetivo">Impacto</label>
									  				<textarea name="medico_objetivo" class="form-control" id="medico_objetivo"></textarea>
									  			</div>
									  			<div class="col-md-4 col-sm-12">
									  				 <label class="form-label" for="medico_objetivo2">Negoziación</label>
									  				<textarea name="medico_objetivo2" class="form-control" id="medico_objetivo2"></textarea>
									  			</div>
										  		<div class="col-md-4 col-sm-12">
										  		    <label class="form-label" for="medico_objetivo3">Seguimiento</label>
									  				<textarea name="medico_objetivo3" class="form-control" id="medico_objetivo3"></textarea>
									  			</div>
									  		</div>
									  		
									  	</td>
									  </tr>
										<tr>
											<td colspan="3"> 
											    <label class="form-label" for="medico_nota">Nota</label>
												<textarea class="form-control alert-warning" id="medico_nota"></textarea>
											</td>
										</tr>
										<tr>
											<td colspan="3">
												<button class="btn btn-danger" id="guardar" >Guardar&nbsp;<i class="fa fa-floppy-disk"></i> </button> &nbsp;
												<button class="btn  btn-light" id="nuevo">Nuevo&nbsp;<i class="fa fa-file"></i> </button>
											</td>
										</tr>
									</table>
							</div>						
						
						</div>
						<div class="col-lg-3">
							<div class="panel panel-danger">
							   <div class="panel-heading">GEOLOCALIZACION</div> 
							      <div id="map_canvas" >
							      	
							      	
							      </div>
							      <br>
							      <table class="form" width="100%">
			
										<tr>
											<td >Consultorio</td>
											<td ><input class="form-control form-control-sm" id="medico_consultorio" readonly></td>
										</tr>
							            <tr>
											<td>Dirección</td>
											<td><input class="form-control form-control-sm" id="medico_direccion" readonly></td>
										</tr>
							   
							      </table>
							</div> 
						</div>
					</div>

			   </div>
			 	<div class="tab-pane in" id="dvGestion">

					<div id="result_gestion">
						
					</div>
				</div>
			</div>

		</div>
	</div>
</div> 

<div class=" modal in bd-example-modal-xl" id="ModalGestion" tabindex="-1" role="dialog" aria-hidden="true"  >
  <div class="modal-dialog  modal-xl " style="min-width:90%; ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-tasks" aria-hidden="true"></i> &nbsp;Gestión de Programación</h5>
      </div>
      <div class="modal-body">
			
    		<div class="row">
    			<div class="col-9">
					<table class="table table-sm" cellpadding="2" cellspacing="1" border="0" width="100%">
						<tr>
							<td width="20%">Nit</td>
							<td width="80%"><input type="text" id="gestion_nit" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Nombres</td>
							<td><input type="text" id="gestion_nombre" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Especialización</td>
							<td><input type="text" id="gestion_especialidad" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Fecha</td>
							<td><input type="text" id="gestion_fecha" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Nota</td>
							<td><textarea id="gestion_nota" readonly class="form-control alert-warning"></textarea></td>
						</tr>
						<tr>
							<td>Logó Impacto?</td>
							<td>
								<select class="form-control gestion_form" id="sw_logro_imp">
									<option value="">Seleccione</option>
									<option value="N">NO</option>
									<option value="S">SI</option>
								</select>
								
							</td>
						</tr>
						<tr>
							<td>Logró Negoziacion?</td>
							<td>
								<select class="form-control gestion_form" id="sw_logro_neg">
									<option value="">Seleccione</option>
									<option value="N">NO</option>
									<option value="S">SI</option>
								</select>
								
							</td>
						</tr>
						<tr>
							<td>Logró seguimiento?</td>
							<td>
								<select class="form-control gestion_form" id="sw_logro_seg">
									<option value="">Seleccione</option>
									<option value="N">NO</option>
									<option value="S">SI</option>
								</select>
								
							</td>
						</tr>
						<tr>
						  <td colspan="2">
						  	
						    <div class="row">
						  		<div class="col-md-6 col-sm-12">
						  			
						  			<label for="gestion_objetivo">Objetivo Impacto</label>
						  			<textarea id="gestion_objetivo" readonly class="form-control"></textarea>
						  			
						  		</div>
						  		<div class="col-md-6  col-sm-12">
						  			<label for="gestion_objetivo">Logro Impacto</label>
						  			<textarea id="logro_objetivo"  class="form-control alert-warning gestion_form"></textarea>
						  			
						  		</div>
							  </div>
				
						 
								<div class="row">
									<div class="col-md-6  col-sm-12">

										<label for="gestion_objetivo2">Objetivo negociazión</label>
										<textarea id="gestion_objetivo2" readonly class="form-control"></textarea>

									</div>
									<div class="col-md-6  col-sm-12">
										<label for="logro_objetivo2">Logro Negoziación</label>
										<textarea id="logro_objetivo2"  class="form-control alert-warning gestion_form"></textarea>

									</div>
								</div>
								
						 
								<div class="row">
									<div class="col-md-6  col-sm-12">

										<label for="gestion_objetivo3">Objetivo seguimiento</label>
										<textarea id="gestion_objetivo3" readonly class="form-control"></textarea>

									</div>
									<div class="col-md-6  col-sm-12">
										<label for="logro_objetivo3">Logro segimiento</label>
										<textarea id="logro_objetivo3"   class="form-control alert-warning gestion_form"></textarea>

									</div>
								</div>								
								
						  </td>
					  </tr>
					  <tr>
					  	<td class="" colspan="2">
					  		<div class="row">
								<div class="col-12">

									<label for="gestion_nota">Nota</label>
									<textarea id="gestion_obs"  class="form-control alert-warning gestion_form"></textarea>

								</div>
							</div>
					  	</td>
					  </tr>
					  <tr>
					  	<td colspan="2"><hr></td>
					  </tr>
						<tr>
							<td colspan="2"><button class="btn btn-success gestion_form" id="GuardarGestion">Guardar</button></td>
						</tr>
					</table>
    				
    			</div>
    			<div class="col-3">
					<div class="panel-heading">GEOLOCALIZACION</div> 
						 <div id="map_canvas2" ></div>
					     <br>
						 <table class="form" width="100%">
						    <tr>
						    	<td>Longitud</td>
						    	<td><input class="form-control form-control-sm" id="lat" readonly></td>
						    </tr>
						    <tr>
						    	<td>Latitud</td>
						    	<td><input class="form-control form-control-sm" id="lng" readonly></td>
						    </tr>
							<tr>
								<td>Consultorio</td>
								<td><input class="form-control form-control-sm" id="gestion_consultorio" readonly></td>
							</tr>
							<tr>
								<td>Dirección</td>
								<td><input class="form-control form-control-sm" id="gestion_direccion" readonly></td>
							</tr>
							   
						</table>
    			</div>
    		</div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.min.js" ></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script>
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/ProgVisitasMed.js?<?php  echo(rand()); ?>"></script>  
</body>
</html>
