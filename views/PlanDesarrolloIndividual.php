<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8" >

	<!--CSS -->
<link  rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css" />
<link  rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css"/>	
<link rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.css">	
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >	

 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js" ></script>
<script src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js"></script>

  <script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../controllers/PlanDesarrolloIndividual.js?<?php  echo(rand()); ?>"></script>

<title>Plan de desarrollo individual</title>
</head>

<style>
	html{
		font-size: 0.9em
	}
	body{
		scroll-behavior: smooth;
	}
	.datos_list{
		cursor: pointer
	}
.encabezados {
    position: sticky;
    top: 0;
	z-index:300;	
}
	#pendientes> .encabezados div{
		box-shadow: 3px 3px 10px #6C6C6C;
		text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
		font-weight: 600
	}
	#add_comment_recursos_add_plan :hover{
		color: white;
	}
	
</style>
<body>
<input type="hidden" id="Ofc"  value="<?php if(!empty($_SESSION["ses_OfcVentas"])){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<input type="hidden" id="UsrId"  value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_RolesId"])){echo  $_SESSION["ses_RolesId"];} ?>"  id="Rol"    readonly />

<!-- Modal -->
<div class="modal fade" id="modalIniciarPlan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
		  <div class="row">
		  	<div class="col-12">
			  <h1 class="modal-title fs-5 text-center" id="exampleModalLabel">GESTION DE PLAN DE MEJORA</h1>
			 </div>
		  </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body modal-body-gestion">
		  <input type="hidden" readonly id="id_plan" value="0" />
		  <input type="hidden" readonly id="id_usuario_add_plan" value="0" />
		  <input type="hidden" readonly id="id_evaluacion_add_plan" value="0" />
		  <input type="hidden" readonly id="id_evaluado_add_plan" value="0" />
		  <input type="hidden" readonly id="id_comportamiento_add_plan" value="0" >
		  <input type="hidden" readonly id="id_competencia_add_plan" value="0" >
		  <input type="hidden" readonly id="id_det_enc" value="0" >
 
		<div style="display:none" id="div_obs_vistas" class="alert  d-flex align-items-center" role="alert">
		</div>
		  
		<div class="row">
		  <div class="col-12">
			 <table class="table">
		  	  <tbody>
				  
				<tr>
					<th class="table-primary">EVALUADO</th>
					<th id="nombre_evaluado"></th>
				</tr>
				<tr>
				   <th class="table-primary">EMAIL EVALUADO</th> 
				   <th><input type="text" class="form-control form-control-plaintext" readonly id="email_evaluado" value=""></th>
				</tr>
			 	<tr>
					<th class="table-primary">COMPETENCIA</th>
					<td id="des_competencia_add_plan"></td>
				 </tr>
			 	<tr>
					<th class="table-primary">COMPORTAMIENTO</th>	
				 	<td id="des_comportamiento_add_plan"></td>
				 </tr>
				 <tr>
				 	<th class="table-primary">EMAIL USUARIO </th>
					<td>
					 <input type="text"  class="form-control form-control-plaintext" readonly id="email_usuario" value="<?php  if(!empty($_SESSION["ses_Email"])){ echo $_SESSION["ses_Email"]	; }else{ echo ''; } ?>" /></td>
				 </tr>
				</tbody>
			 </table>
		  </div>  
		</div>
		  
		<div class="row">
		  <div class="col-md-6">
			<table class="table " border="0">
			  <tbody>
				<tr>
					<th class="table-primary mb-2 encabezados shadow" colspan="3">
						¿Cómo lo puedo conseguir? ¿De qué manera?<br>
						-Acciones a tomar
					</th>
				</tr>
				<tr>
				  <td colspan="2"> 
					<div class="input-group mb-3">
					    <span class="input-group-text text-primary" id="basic-addon1">
						   <i class="fa-solid fa-list-ul"></i>
						</span>
					   <textarea class="form-control alert-warning" id="acciones_add_plan" maxlength="2000"></textarea>
					</div>
					<div class="row">
					   <div class="col-12">
						   <textarea class="form-control alert-warning" style="display: none" rows="4" id="observacion_accion_plan" ></textarea>
					   </div>  
					</div>
					<div class="row proceso-1">
					 <!--  <span><i class="fa-regular fa-eye"></i>&nbsp;</span>-->
					  <div class="col-md-12" id="listado_obs_acciones" style="max-height: 200px; overflow: auto">
					  </div>  
					</div>
				  </td>
				  <td class="align-top text-center " >
					  <div class="proceso-1">
						 <span class="btn btn-sm btn-outline-success shadow-sm rounded-1" id="add_comment_acciones_add_plan" 
							   >
							  <i class="fa-solid fa-comment-medical fa-2x" ></i>
					    </span>
					  </div>
				  </td>
				</tr>
				<tr>
					<th class="table-primary mb-2 encabezados"colspan="3">
						¿Cuánto tiempo me llevará?
					</th>
				</tr>
				<tr>
				<td colspan="2">
				  <div class="input-group mb-3">
					<span class="input-group-text text-primary " id="basic-addon1"><i class="fa-regular fa-calendar-plus"></i></span>
					 <input type="date" id="tiempo_entrega_add_plan" class="form-control fechas"   />
				  </div>
					<div class="row" >
					   <div class="col-12">
						  <div class="input-group mb-3" id="input_observacion_fecha_plan" style="display: none">
							<span class="input-group-text text-primary " id="basic-addon1"><i class="fa-regular fa-calendar-plus"></i></span>
							 <input type="date" id="observacion_fecha_plan"  class="form-control fechas"   />
						  </div>
					   </div>  
					</div>					
					
					
				  <div class="row proceso-1">
					 <!-- <span><i class="fa-regular fa-eye"></i> &nbsp;</span>-->
					  <div class="col-md-12" id="listado_obs_fechas" style="max-height: 300px; overflow: auto">
					  </div>  
					</div>
				  </td>
				  <td class="align-top text-center">
					 <div class="proceso-1">
					  <span id="add_comment_fecha_add_plan" class="btn btn-sm btn-outline-success shadow-sm rounded-1" >
						  <i class="fa-solid fa-comment-medical fa-2x" ></i>
					  </span>	 
					 </div>
				  </td>
				</tr>
				<tr>
					<th colspan="3" class="p-2">&nbsp;</th>
				</tr>
				<tr>
					<th class="table-primary encabezados" colspan="3">
					  Qué requiero para lograr  lo que me propongo?
					  <br>¿Quién puede ayudarme a conseguir mi objetivo?
					</th>
				</tr>
				<tr>
					<td colspan="2">
						<div class="input-group mb-3">
						  <span class="input-group-text text-primary " id="basic-addon1">
							  <i class="fa-solid fa-users"></i>
						  </span>
						  <textarea maxlength="2000" id="recursos_add_plan" class="form-control alert-warning" cols="7"   rows="3"></textarea>
						</div>
						<div class="row">
						   <div class="col-12">
							   <textarea class="form-control alert-warning" style="display: none" rows="4" id="observacion_recurso_plan" ></textarea>
						   </div>  
						</div>	
						
				      <div class="row proceso-1">
					   <!--<span><i class="fa-regular fa-eye"></i> &nbsp;</span>-->
					   <div class="col-md-12" id="listado_obs_recursos" style="max-height: 300px; overflow: auto">
						 
					   </div>  
					   </div>
					</td>
				    <td class="align-top text-center">
					  <div class="proceso-1">
					   <span id="add_comment_recursos_add_plan" class="btn btn-sm btn-outline-success shadow-sm rounded-1" >
						<i class="fa-solid fa-comment-medical  fa-2x" id=""></i>
					   </span>
					   </div>
				    </td>
				</tr>
			  </tbody>  
			</table>
		  </div> 
	   <div class="col-md-6">
			
 		 <table class="table table-sm">
		  	<tbody>
				<tr class="proceso-1">
					<th class="table-primary encabezados" colspan="3">
						<i class="fa-solid fa-chart-line m-1"></i>&nbsp;Resultados
					</th>
				</tr>
				<tr class="proceso-1">
					<td colspan="3">
						<textarea class="form-control alert-warning" rows="5" id="resultados_plan"></textarea>
						<div class="mb-3 tr_upload_file">
						  <label for="formFile" class="form-label"><i class="fa-solid fa-paperclip m-1"></i> Evidencias</label>
						  <input class="form-control"  type="file" id="evidencias_plan">
						</div>
						
					</td>
				</tr>
				<tr class="proceso-1 ">
					<td colspan="3">

					</td>
				</tr>
				<tr class="proceso-1 tr_download_file">
					<td colspan="3" align="center">
						<a class="btn btn-primary btn-sm" id="descargar_evidencias" download>Descargar evidencia<i class="fa fa-download m-1"></i></a>
					</td>
				</tr>
				<tr>
					<th colspan="3" class="table-primary encabezados" >OBSERVACION GENERAL JEFE IMNEDIATO</th>
				</tr>
				<tr>
					<td colspan="3"><textarea rows="5" class="form-control" id="obs_general_jefe" ></textarea> </td>
				</tr>
				<tr>
					<th colspan="3" class="table-primary  encabezados" >OBSERVACION GENERAL GESTION HUMANA<br></th>
				</tr>
				<tr>
					<td colspan="3"><textarea rows="5" class="form-control" id="obs_general_gh" ></textarea> </td>
				</tr>
				<tr>
					<td colspan="3">
						<div class="alert alert-danger">Este estado solo se debe seleccionar al finalizar la gestion de este comportamiento </div>
						<label class="mb-3"><i class="fa-regular fa-flag text-primary"></i> ESTADO FINAL</label>
						<select class="form-select" id="estado_final"> 
							<option value="G" selected></option>
							<option value="N">No finalizado</option>
							<option value="M">Parcialmente finalizado</option>
							<option value="F">Finalizado</option>
						</select>
					</td>
				</tr>
			</tbody>
		  </table>
		  </div>
		</div>
      </div>
      <div class="modal-footer float-start">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-outline-primary" onclick="insertarPlan()">Guardar</button>
      </div>
    </div>
  </div>
</div>
	
<!-- Modal -->
<div class="modal fade" id="modalInfoFinalizado" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Informacón detallada</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		  
		  <table class="table table-sm table-bordered table-striped">
		  	<tr>
			   <td><b>Competencia</b></td> 
			   <td><span class="form-control-plaintext" id="info-competencia" ></span></td>
			</tr>
			 <tr>
			   <td><b>Comportamiento</b></td> 
			   <td><span class="form-control-plaintext" id="info-comportamiento" ></span></td>
			 </tr>
			  <tr>
			  	<td><b>Evaluado</b></td>
				<td><span class="form-control-plaintext" id="info-evaluado" ></span></td>
			  </tr>
			  <tr>
			  	<td><b>Acciones</b></td>
				<td><span class="form-control-plaintext" id="info-acciones" ></span></td>
			  </tr>
			  <tr>
			  	<td><b>Observaciones(Acciones)</b></td>
				<td><div class="" id="info-obs-acciones" ></div></td>
			  </tr>
			  <tr>
			  	<td><b>Recursos</b></td>
				<td><span id="info-recursos"></span></td>
			  </tr>
			  <tr>
			  	<td><b>Observaciones(Recursos)</b></td>
				<td><div class="" id="info-obs-acciones" ></div></td>
			  </tr>
			  <tr>
			  	<td><b>Fecha de entrega</b></td>
				<td><span id="info-fecha"></span></td>
			  </tr>
			  <tr>
			  	<td><b>Observaciones(Fecha de entrega)</b></td>
				<td><div class="" id="info-obs-fecha" ></div></td>
			  </tr>
			  <tr>
			  	<td><b>Evidencia</b></td>
				<td><a id="info-evidencia" class="btn btn-success"  download><i class="fa fa-download m-1"></i>Descargar </a></td>
			  </tr>
			  <tr>
			  	<td><b>Observacion general jefe directo</b></td>
				<td>
				  	<div id="info-obs-jefe-directo"></div>
				  </td>
			  </tr>
			  <tr>
			  	<td><b>Observacion G. humana</b></td>
				<td>
				  	<div id="info-obs-g-humana"></div>
				  </td>
			  </tr>
		  </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
	
<div class="alert alert-primary text-center"><b>PLANES DE DESARROLLO</b></div>

<ul class="nav nav-tabs m-1" id="myTab" role="tablist">
  <li class="nav-item" role="presentation" id="li_filtros">
    <button class="nav-link active" id="filtros-tab" data-bs-toggle="tab" data-bs-target="#filtros-tab-pane" type="button" role="tab" aria-controls="filtros-tab-pane" aria-selected="true"><i class="fa-solid fa-filter m-1"></i>Filtros</button>
  </li>
  <li class="nav-item" role="presentation" id="li_pendientes">
    <button class="nav-link" id="pendientes-tab" data-bs-toggle="tab" data-bs-target="#pendientes-tab-pane" type="button" role="tab" aria-controls="pendientes-tab-pane" aria-selected="true" disabled><i class="fa-regular fa-bell m-1"></i>Pendientes<span class="badge bg-danger m-1 text-white" id="n_pendientes">0</span></button>
  </li>
  <li class="nav-item" role="presentation" id="li_en_cuerso"> 
    <button class="nav-link" id="en-curso-tab" data-bs-toggle="tab" data-bs-target="#en-curso-tab-pane" type="button" role="tab" aria-controls="en-curso-tab-pane" aria-selected="false" disabled>
	<i class="fa-solid fa-rotate m-1"></i>En curso<span id="n_gestionados" class="badge bg-danger m-1 text-white" ></span>  
	</button>
  </li>
  <li class="nav-item" role="presentation" id="li_vencidas">
    <button class="nav-link" id="vencidas-tab" data-bs-toggle="tab" data-bs-target="#vencidas-tab-pane" type="button" role="tab" aria-controls="vencidas-tab-vencidas" aria-selected="false" disabled>
<i class="fa-regular fa-calendar-xmark"></i>&nbsp;Vencidas<span id="n_vencidas" class="badge bg-danger m-1 text-white" ></span>	  
	  
	</button>
  </li>
  <li class="nav-item" role="presentation" id="li_finalizados">
    <button class="nav-link" id="finalizados-tab" data-bs-toggle="tab" data-bs-target="#finalizados-tab-pane" type="button" role="tab" aria-controls="finalizados-tab-pane" aria-selected="false"  disabled > <i class="fa-solid fa-flag-checkered m-1"></i> Finalizados <span id="n_finalizados" class="badge bg-danger m-1 text-white" ></span>	 </button>
  </li>
</ul>
<div class="tab-content" id="myTabContent">
	<div class="alert alert-danger" id="miDiv" style="display: none">
  Debe seleccionar la fecha inicial y final del periodo evaluado	
</div>
  <div class="tab-pane fade show active" id="filtros-tab-pane" role="tabpanel" aria-labelledby="filtros-tab" tabindex="0">
	  
  <div class="container mt-3">
	 <table class=" table table-sm" width="100%" cellpadding="3">
	  <thead>

		<tr>
		<th colspan="2" class="table-primary text-center" align="center">FILTROS DE BÚSQUEDA</th>
		</tr>
		<tr>
		 	<td colspan="2" class="text-center mt-3"><br><span>Seleecione la fecha inicial y final del periodo evaluado</span></td> 
		 </tr>
		<tr>
		<td>FECHA INICIAL</td>
		<td><input type="text" id="fecha_ini_filtro_p" class=" form-control" > </td>
	   </tr>
	   <tr>
		<td>FECHA FINAL</td>
		<td><input type="text" id="fecha_final_filtro_p" class=" form-control" > </td>
	   </tr>
	   <tr>
		 <td>OFICINAS</td>
		 <td><select id="oficina_seg" class="form-control "></select></td>
	   </tr>
	   <tr>
		   <td>ROL</td>
		   <td><select class="form-control" id="seg_roles"></select></td>
	    </tr>
		<tr>
			<td>CARGOS</td>
			<td><select class="form-control" id="seg_cargos"></select></td>
		</tr>
		<tr>
		<td width="10%">EVALUADOS </td>
		<td width="40%" >
			<select class="form-control" id="evaluados"  style="width: 100%; padding: 5px" ></select>
		</td> 
		</tr>
		</thead>

			</table>
	  </div>
	
	</div>
	
	
  <div class="tab-pane fade  " id="pendientes-tab-pane" role="tabpanel" aria-labelledby="pendientes-tab" tabindex="0">
	  <br>
	<div class="row container-fluid mb-3">
	  <h5>Filtrar usuario</h5>
	  <div class="input-group mb-3">

		<span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
		<input type="text" onkeyup="filtarPendientes(this.value,event)"   class="form-control" placeholder="Nombre/usuario" aria-label="" aria-describedby="basic-addon1">
	  </div>
	</div>
		 <div class=" p-2"> 
			 <div class="table-responsive-md" id="pendientes"></div>
		</div>	
	
   </div>
  <div class="tab-pane fade" id="en-curso-tab-pane" role="tabpanel" aria-labelledby="en-curso-tab" tabindex="0">
		<div class="row container-fluid mb-3">
		  <h5>Filtrar usuario</h5>
		  <div class="input-group mb-3">

			<span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
			<input type="text" onkeyup="filtarPendientes(this.value,event)"   class="form-control" placeholder="Nombre/usuario" aria-label="" aria-describedby="basic-addon1">
		  </div>
		</div>
		<div class="p-3">
			<div class="table-responsive-md" id="gestionados" ></div>
		</div>	
  </div>
	
  <div class="tab-pane fade" id="vencidas-tab-pane" role="tabpanel" aria-labelledby="vencidas-tab" tabindex="0">
		<div class="row container-fluid pt-2">
		  <h5>Filtrar usuario</h5>
		  <div class="input-group mb-3">

			<span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
			<input type="text" onkeyup="filtarPendientes(this.value,event)"   class="form-control" placeholder="Nombre/usuario" aria-label="" aria-describedby="basic-addon1">
		  </div>
		</div>
		
		<div id="vencidas" class="table-responsive-md"></div>	
  </div>
	
  <div class="tab-pane fade" id="finalizados-tab-pane" role="tabpanel" aria-labelledby="finalizados-tab" tabindex="0">
		<div class="row pt-2">
		  <div class="col-6">
			  <h5>Filtrar usuario</h5>
			  <div class="input-group mb-3">
				<span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
				<input type="text" onkeyup="filtarPendientes(this.value,event)"   class="form-control" placeholder="Nombre/usuario" aria-label="" aria-describedby="basic-addon1">
			  </div>
		  </div>
		  <div class="col-3">
			<h5>Exportar</h5>
			<button class="btn btn-success d-block" id="exportar"><i class="fa fa-file-excel m-1"></i></button>
		  </div>
		  <div class="col-3">
			 <label>Estado final</label>
			 <select  class="form-select" id="filtro-estado-final">
				<option value="">Todas</option>
			    <option value="N">No terminadas</option>
				<option value="M">Parcialmente terminadas</option>
				<option value="F">Finalizadas</option>
			 </select>
		  </div>
		</div>
	    <div class="row">
	       <div class="col-md-2">
			   <i class="fa-brands fa-font-awesome m-1 text-success"></i>  <b > Finalizados</b>
			   <div class="input-group mb-3">
				   
				  <span class="input-group-text w-100 text-center" id="basic-addon1">
					  <h5 class="text-center" id="cont_estado_f">0</h5>
				   </span>
				  <!--<input type="text" class="form-control form-control-plaintext" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">-->
				</div>
		   </div>
	       <div class="col-md-2">
			   <i class="fa-solid fa-glass-water m-1 text-warning"></i> <b class="flex-nowrap">Parcialmente finalizados</b>
			   <div class="input-group mb-3">
				   
				  <span class="input-group-text w-100 text-center" id="basic-addon2">
					  <h5 class="text-center" id="cont_estado_m">0</h5> 
				   </span>
				  <!--<input type="text" class="form-control form-control-plaintext" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">-->
				</div>
		   </div>
	       <div class="col-md-2">
			   <i class="fa-regular fa-calendar-xmark m-1 text-danger"></i>  <b class="flex-nowrap"> No finalizados</b>
			   <div class="input-group mb-3">
				   
				  <span class="input-group-text w-100 text-center" id="basic-addon3">
					  <h5 class="text-center" id="cont_estado_n">0</h5>
				   </span>
				  <!--<input type="text" class="form-control form-control-plaintext" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">-->
				</div>
		   </div>
		   <div class="col-md-6">
			   
		   </div>
	    </div>
		<div class=" p-2">
			<div class="table-responsive-md" id="finalizados" ></div>
		</div>	
  </div>

</div>	

<br><br>
</body>
</html>
