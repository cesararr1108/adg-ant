<?php session_start(); ?>
<!doctype html>
<html><head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<link rel="shortcut icon" href="">
<meta charset="utf-8">
<title>Programacion de reuniones</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
<link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>
<link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
<link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
<!--<link rel="stylesheet" href="../resources/plugins/fullcalendar/main.min.css">
<link rel="stylesheet" href="../resources/plugins/fullcalendar-daygrid/main.min.css">
<link rel="stylesheet" href="../resources/plugins/fullcalendar-timegrid/main.min.css">-->
<link rel="stylesheet" href="../resources/plugins/fullcalendar-bootstrap/main.min.css">
<link rel="stylesheet" href="../resources/select2/css/select2.css">
<link rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">

<style>
	html{
		font-size: 0.8rem	
	}
.encabezado_data {
    position: sticky;
    top: 0;
}
	.fc-view table tr td.fc-day:hover{
		background-color: #D0D9DF;
		cursor: pointer;
	}
	.form-control-color{
		border: none !important
	}

	.select2-container{
		z-index: 9999;
	}
	.past-event{
		background-color: #878787 !important;
		color: #2E2E2E !important;
	}
	.text-left{
		text-align: left !important;
	}
	.swal2-container {
	  z-index: 99999; /* Puedes ajustar este valor según sea necesario */
	}
	@keyframes parpadeo {
	  0% {
		background-color: transparent;
	  }
	  25% {
		background-color: #FD9699;
	  }
	  50% {
		background-color: #FF484C;
	  }
	  100% {
		background-color: #F82428;
	  }
	}

	.parpadeo {
	  animation: parpadeo 1s infinite;
	}
.parpadeo-remover {
  animation: none;
  background-color: transparent !important; /* O el color que desees al final */
  border-bottom: 1PX solid #FD9699
}
.list-eventos-mes{
	font-size: 1rem
}
	.fc-daygrid-day-number{
		font-size: 1.5rem !important;
		text-decoration: none;
	}
.fc-button-primary
	{
		background-color: transparent !important;
		border: 1px solid #0086F5 !important;;
		color: #007CE1 !important;
	}
</style>
</head>

<body >
<input type="TEXT" id="UsrLogin"     value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>
<div class="container-fluid p-1">
	<h5 class="text-center">
       <div class="alert alert-danger alert-dismissible fade show" id="div-evento-progreso" style="display: none" role="alert">
          <i class="fa-solid fa-cog fa-spin"></i>
              Esta en proceso <spna id="tema-reuinon-proceso"></spna>!
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
       </div>	
	</h5>
</div>
	
<div class="container">
	
    <div class="card-body">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered" id="borderedTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#bordered-home" type="button" role="tab" aria-controls="home" aria-selected="true">Programación</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#bordered-profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Historial y estadistica</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="borderedTabContent">
                <div class="tab-pane fade show active" id="bordered-home" role="tabpanel" aria-labelledby="home-tab">
					 <h5 class="card-title text-center mb-1">PROGRAMACIÓN DE REUNIONES</h5>
				  <div class="container-fluid">
					<!-- Main content -->
						<div class="row">
						  <div class="col-md-3">
							<div class="sticky-top mb-3">				
							  <div class="row mb-2" >
								<div class="col " style="padding-left: 5px" id="leyendas_colores"></div>
							  </div>
							  <div class="">
							    <h4 class=" m-1">Este mes <span id="mes-actual"></span></h4>

								<div class="">
								  <!-- the events -->
									<div id="eventos-calendar-view"></div>
									<div id="external-events"></div>
								</div>
								<!-- /.card-body -->
							  </div>
							</div>
						  </div>
						  <!-- /.col -->
						  <div class="col-md-9">
							<div id="calendar"></div>
						  </div>
						</div>
				  </div>
				  <!-- /.content-wrapper -->
                </div>
                <div class="tab-pane fade" id="bordered-profile" role="tabpanel" aria-labelledby="profile-tab">
           			<div class="card">
						<form  class="" novalidate id="formularioHis">
						<div class="row">
							<div class="col-md-4">
							   <label class="m-1">Fecha inicial</label>
								 <div class="input-group mb-3">
									<span class="input-group-text text-primary">
										<i class="fa-regular fa-calendar-plus"></i>
									</span>
									<input type="date"  class="form-control"  name="fecha_inicial" id="his_fecha_inicial"  required>
								 </div>
							</div>
							<div class="col-md-4">
							   <label class="m-1">Fecha final</label>
								 <div class="input-group mb-3">
									<span class="input-group-text text-primary">
										<i class="fa-regular fa-calendar-plus"></i>
									</span>
									<input type="date"  class="form-control"  name="fecha_final" id="his_fecha_final"  required>
								 </div>
							</div>
							<div class="col-md-4">
							   <label class="m-1">Tipo</label>
								 <div class="input-group mb-3">
									<span class="input-group-text text-primary">
										<i class="fa-regular fa-calendar-plus"></i>
									</span>
									<select class="form-control"  name="clase_reunion" id="his_clase_reunion" required >
									</select>
								 </div>
							</div>
						</div>
						<div class="row" >
							<div class="col-md-4">
							   <label class="m-1">Con pendientes</label>
								 <div class="input-group mb-3">
									<span class="input-group-text text-primary">
										<i class="fa-solid fa-hourglass"></i>
									</span>
									<select class="form-control"  name="con_pendientes" required id="his_con_pendientes" >
										<option value="NA">Todas</option>
										<option value="N">NO</option>
										<option value="S">SI</option>
									</select>
								 </div>
							</div>
							<div class="col-md-4">
							   <label class="m-1">Con pendientes</label>
								 <div class="input-group mb-3">
									<span class="input-group-text text-primary">
										<i class="fa-solid fa-hourglass"></i>
									</span>

								 </div>
							</div>
						</div>
						<div class="row">
						  <div class="col-12">
							 <button class="btn btn-outline-primary " type="submit" id="consultar_historia">Buscar  <i class="fa fa-search"></i></button>
							  <button class="btn btn-outline-success " type="submit" id="consultar_historia">Exportar  <i class="fa fa-file-excel"></i></button>
						  </div>	
						</div>
						<div class="row">
							
							<div id="" class="col-md-3">
								<div class="card shadow"></div>
							</div>
							<div id="" class="col-md-3">
								<div class="card shadow"></div>
							</div>
							<div id="" class="col-md-3">
								<div class="card shadow"></div>
							</div>
							<div id="" class="col-md-3">
								<div class="card shadow"></div>
							</div>
							
						</div>

					  </form>
					</div>
					<div class="row">
						<div id="result-his"></div>
					</div>
                </div>
              </div><!-- End Bordered Tabs -->
            </div>
</div>	<!-- container -->
	


<!-- Modal -->
	
<div class="modal fade" id="ModalViewReunion" tabindex="-1" style="z-index: 9999; " aria-labelledby="exampleModalLabel" aria-hidden="true" >
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content" style="height: 90vh">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Datos generales</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
	   <div class="modal-body">
			<div class="card shadow">
				<table class="table table-hover table-bordered table-striped" width="100%">

					<tbody>
						<tr>
							<td>Link de la reunión</td>
							<td><a href="" id="info-modal-link-teans" target="_blank" ></a>
							</td>
						</tr>
						<tr>
							<th >Capacitador</th>
							<th><input type="text" class="form-control-plaintext" id="info-modal-capacitador"></td>
						</tr>
						<tr>
							<th >Estado</th>
							<td ><input type="text" class="form-control-plaintext" id="info-modal-estado"></td>
						</tr>
						<tr>
							<th >Color</th>
							<td ><i class="fa-solid fa-circle"  id="info-modal-color"></i><!--<button class="btn btn-light w-100" id="info-modal-color">&nbsp;</button>--></td>
						</tr>
						<tr>
							<th >Tema</th>
							<td ><p id="info-modal-tema" ></p></td>
						</tr>
						<tr>
							<th >Fecha</th>
							<td ><input type="text" class="form-control-plaintext" readonly id="info-modal-fecha" ></td>
						</tr>
						<tr>
							<th>Hora inicio</th>
							<td><input type="time" class="form-control-plaintext" readonly id="info-modal-hora-inicial" ></td>
						</tr>
						<tr>
							<th>Hora final</th>
							<td><input type="time" class="form-control-plaintext" readonly id="info-modal-hora-final" ></td>
						</tr>
						<tr>
							<th >Oficina</th>
							<td ><input type="text" class="form-control-plaintext" readonly id="info-modal-oficina" ></td>
						</tr>
						<tr>
							<th >Clase de reuión</th>
							<td ><input type="text" class="form-control-plaintext" readonly id="info-modal-clase" ></td>
						</tr>
						<tr>
							<th >Procesos</th>
							<td  style="max-height: 200px; overflow: auto">
								<ul  class="list-group" readonly id="info-modal-procesos" ></ul>
							</td>
						</tr>
						<tr>
							<th >Objetivos</th>
							<td >
								<ul  class="list-group" readonly id="info-modal-objetivos" ></ul>
							</td>
						</tr>
						<tr>
							<th >Participantes</th>
							<td >
								<ul  class="list-group" readonly id="info-modal-participantes" ></ul>
							</td>
						</tr>
						<tr>
							<td>Adjunto</td>
							<td>
								<div class="btn btn-sm btn-outline-primary" onClick="descargarAdjunto(this)" id="info-modal-descargar_adjunto"></div>
							</td>
						</tr>
						<tr>
				 			<td><h4>Mis compromisos</h4></td>
							<td>
								<ul class="list-group list-group-sm" id="listaMisCompromisos">
								
								</ul>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
	   </div>
	</div>
   </div>
</div>
	
 <div class="modal fade shadow-lg" id="modalProximasReuniones" style="z-index: 99999; " >
    <div class="modal-dialog modal-lg shadow-lg"  >
        <div class="modal-content" style="height: 80vh">
             <div class="modal-header">
                <h5 class="modal-title">Proximas reuniones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
				<div class="" id="proximas-reuniones"></div>
             </div>
        </div>
    </div>
 </div><!-- End Large Modal-->
	
<div class="modal fade" id="ModalAddReunion" tabindex="-1" style="z-index: 9999; " aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
 <form class="" id="formularioReunion"  novalidate>
  
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content" style="height: 96vh">
	  
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Crear reunión</h5>
        <!--<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> modal-dialog-scrollable -->
      </div>
    
   <div class="modal-body">
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
               Las reuniones solo pueden ser retroalimentadas en un plazo maximo de 24 despúes de haber finalizado!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
	<div class="card">
 		<!--<div class="card-title" id="modal-reunion-progreso" style="display: none">
			 
			<span>Reunión en progreso <i class="fa-regular fa-circle-play fa-beat-fade"></i></span>
			<button class="btn btn-danger btn-block btn-retroalimentar">
				<i class="fa-solid fa-retweet fa-bounce m-1"></i>Retroalimentar
			</button>
		</div>	-->
		<div class="card-body">
				
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered" id="nav-modal-reunion" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="btn-modal-reunion-crear" data-bs-toggle="tab" data-bs-target="#nav-modal-reunion-crear" type="button" role="tab" aria-controls="home" aria-selected="true">Crear/editar</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button disabled class="nav-link" id="btn-modal-reunion-retro" data-bs-toggle="tab" data-bs-target="#nav-modal-reunion-retro" type="button" role="tab" aria-controls="profile" aria-selected="false">Gestión</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="compromisos-tab" data-bs-toggle="tab" data-bs-target="#bordered-compromisos" type="button" role="tab" aria-controls="compromisos" aria-selected="false">Compromisos-ejecutar</button>
                </li>
              </ul>
     <div class="tab-content pt-2" id="borderedTabContent">
        <div class="tab-pane fade show active" id="nav-modal-reunion-crear" role="tabpanel" aria-labelledby="home-tab">
  		    <div class="row">
				<div class="col-12">
					<label class="m-1">Condición</label>
					 <div class="input-group mb-3">
						<span class="input-group-text text-primary">
							<i class="fa-solid fa-asterisk"></i>
						</span>
						<input type="text" readonly class="form-control" value="" name="condicion" id="condicion"  required>
					 </div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-4">
				   <label class="m-1">Numero reunión</label>
					 <div class="input-group mb-3">
						<span class="input-group-text text-primary">
							<i class="fa-solid fa-hashtag"></i>
						</span>
						<input type="text" readonly class="form-control" value="0" name="id" id="id"  required>
					 </div>
				</div>
				<div class="col-md-4">
				   <label class="m-1">Id</label>
					 <div class="input-group mb-3">
						<span class="input-group-text text-primary">
							<i class="fa-solid fa-hashtag"></i>
						</span>
						<input type="text" readonly class="form-control" value="0" name="id_temp" id="id_temp" required >
					 </div>
				</div>
				  <div  class="col-md-4">
						<label class="m-1">Fecha de reunion</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-regular fa-calendar-days"></i>
							 </span>
							<input class="form-control" id="fecha_reunion" name="fecha_reunion" readonly required>	
						</div>
				    </div>
			</div>
			<div class="row">
				<div  class="col-lg-6">
					<label>Crear link</label>
					<select class="form-select" id="virtual">
						<option value="N">No</option>
						<option value="S">Si</option>
					</select>
				</div>
				<div  class="col-lg-6">
					<label>Link de la reunion</label>
					<div class="input-group mb-3">
						<span class="input-group-text text-primary">
						     <i class="bx bxl-microsoft-teams"></i>
						</span>
							<input type="text" class="form-control" id="link_teans" name="link_teans" value="NA" required readonly>
						<span class="input-group-text text-primary btn tn-sm " onClick="copiarAlPortapapeles()">
						     <i class="fa-regular fa-copy text-danger"></i>
						</span>
					</div>
				</div>
			</div>
			<div class="row">
					<div  class="col-md-6">
						<label class="m-1">*Clase de reunión</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-solid fa-list-check"></i>
							 </span>
							 <select id="tipo" class="form-select form-no-disabled" name="tipo" required></select>
						</div>	
					</div>
				  <div  class="col-md-6">
						<label class="m-1">Color</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-solid fa-fill-drip"></i>
							 </span>
							<div class="dropdown">
							  <button class="btn btn-light w-100" type="button"  id="color-modal">
								&nbsp;
							  </button>
							</div>
						</div>
				  </div>	
			</div>
			<div class="row">
			      <div  class="col-lg-6">
					<label class="m-1">Hora inicial</label>
					<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-regular fa-clock"></i>
							 </span>
							<input type="time" id="hora_inicial" name="hora_inicial" class="form-control form-control-sm form-no-disabled" min="" value="" required   >
					</div>
				  </div>
			      <div  class="col-lg-6">
					<label class="m-1">Hora final</label>
					<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-regular fa-clock"></i>
							 </span>
							<input type="time" id="hora_final"  name="hora_final" class="form-control form-control-sm  form-no-disabled" min="" value="" required >
					</div>
				 </div>
			</div>
			<div class="row">
					<div  class="col-md-12">
						<label class="m-1">*Tema de la reunión</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-regular fa-bookmark"></i>
							 </span>
							<input type="text" class="form-control text-primary form-no-disabled"  name="tema" maxlength="255" id="tema" name="tema" value="" required />
						</div>
					</div>
			</div><!-- row -->
			<div class="row">
					<div  class="col-md-6">
						<label class="m-1">Oficina</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-solid fa-shop"></i>
							 </span>
							<select class="form-select " id="oficina" name="oficina" required></select>
						</div>
					</div>
					<div  class="col-md-6">
						<label class="m-1">Procesos</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-solid fa-gears"></i>
							 </span> 
							<select id="procesos" class="form-select form-no-disabled" ></select>
						</div>
					</div>	
			</div><!-- row -->
			<div class="row mb-3">
				<div class="col-md-12" id="vista_adjuntar_adjunto">
				   <label class="m-1">Cargar archivo</label>
					<div class="input-group mb-3">
						<span class="input-group-text text-primary">
							<i class="bx bx-paperclip"></i>
						</span> 
						 <input class="form-control form-no-disabled" id="archivo" name="archivo" type="file">
					</div>
				</div>
				<div  class="col-md-12" id="vista_descargar_adjunto" style="display:none ">
					<div class="input-group mb-3"  >
						<span class="input-group-text text-primary">
							<i class="fa-solid fa-cloud-arrow-down text-primary m-1"></i>
						</span>
						<div class="btn btn-sm btn-outline-primary" onClick="descargarAdjunto(this)" id="descargar_adjunto"></div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="card-subtitle"><b>Procesos seleccionados</b></div>
					<div class="card shadow-sm bg-light border border-1 border-primary p-0" >
						<div class="card-body" id="list-procesos"></div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					    <div class="form-check" id="check_busqueda_user_procesos" >
						  <label class="form-check-label" for="cargar_user_procesos">
							Asociado a procesos cargados
						  </label>
						  <input class="form-check-input form-no-disabled" type="checkbox" checked id="cargar_user_procesos">
						</div>
				</div>
			</div>
			<div class="row">
				<div  class="col-md-6">
					<label class="m-1">*Participantes</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-solid fa-users"></i>
							 </span>
							 <input type="text" class="form-control form-no-disabled" value="" id="participantes" >
							 <span class="input-group-text text-primary">
								<button type="button" class="btn btn-sm btn-outline-light " id="limpiar_datos_usuarios">
									<i class="fa-solid fa-broom text-danger"></i>
								 </button>
							 </span>
					   </div>
					<div id="autocompletable-list-user"></div>
					<div class="row">
						<div id="list-usuarios" style="max-height: 400px; overflow: auto"></div>
					</div>
				</div>	
					<div  class="col-md-6">
						<label class="m-1">*Objetivos</label>
						<div class="input-group mb-3">
							 <span class="input-group-text text-primary">
								 <i class="fa-solid fa-flag-checkered"></i>
							 </span>
							 <input class="form-control form-no-disabled" id="objetivos"  type="text" value="">
						</div>
						<div class="clobjetivos" >
							<ul class="list-group" id="list-objetivos">
								
							</ul>
						</div>
					</div>	
			</div><!-- row -->
         </div>
        <div class="tab-pane fade" id="nav-modal-reunion-retro" role="tabpanel" aria-labelledby="profile-tab">
            <div class="card">
			 
				<div class="card-title"><b>Objetivos de la reunion</b></div>
				<div class="card-body" id="nav-objetivos-reunion"></div>
				<div class="card-title"><b>Compromisos</b></div>
				<div class="card-body" id="nav-compromisos-reunion">
					<div class="row">
						<div class="col-12">
								<div class="row">
									<div class="col-12">
										<table class="table table-sm table-hover table-striped tabla-compromisos" border="0">
											<thead>
											<tr>
												<th>Compromiso</th>
												<th>Responsable</th>
												<th class="text-center">Fecha entrega</th>
												<th></th>
												<th></th>
											</tr>											
											</thead>
											<tbody>
											</tbody>
										</table>
									</div>
								</div>
						</div>
					</div>
				</div>
			</div>      
        </div>
	    <div class="tab-pane fade show " id="bordered-compromisos" role="tabpanel" aria-labelledby="home-tab">
			<div class="card">
				<div class="card-title p-2">Listado de compromisos</div>
				<div class="card-body p-2" id="listado-compromisos-reasignados"></div>
			</div>
		</div>		 
      </div><!-- End Bordered Tabs -->
    </div>
	</div>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-outline-danger delete-reunion" id="eliminar_evento" >Eliminar</button>
        <button type="button" class="btn btn-outline-secondary cerrar-modal-reunion" data-bs-dismiss="modal" id="cerrar_evento">Cerrar</button>
        <button type="button" class="btn btn-outline-primary btn-guardar-reunion" id="guardar">Guardar</button>
      </div>
    </div>
	</form>
  </div>	
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>


<script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
	<script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script src="../controllers/humana/Storage.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<!--<script src="../resources/plugins/moment/moment.min.js"></script>
<script src="../resources/plugins/fullcalendar/main.min.js"></script>
<script src="../resources/plugins/fullcalendar-daygrid/main.min.js"></script>
<script src="../resources/plugins/fullcalendar-timegrid/main.min.js"></script>
<script src="../resources/plugins/fullcalendar-interaction/main.min.js"></script>
<script src="../resources/plugins/fullcalendar-bootstrap/main.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/locale/es.js"></script>-->
<script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"	></script>

<script src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../controllers/ProgramacionReuniones.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>