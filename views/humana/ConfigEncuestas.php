<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8" >

	<!--CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles">	
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link rel="stylesheet" type="text/css" href="../../resources/css/Generales.css?<?php  echo(rand()); ?>" />

<style>
.swal2-popup {
  font-size: 1.5rem !important;
}	

.option_select_competencias_list{
	text-shadow: 0 1px 0 rgba(0, 0, 0, 0.4);
	margin: 40px;
	color: #3A3A3A;
}
.comp_asoc_rol{background: #FF9FA6;}
	
.comp_asic_proceso {background: #A5C0FF;}
	
.ui-menu-item {
 /*	background-color: #509FFF*/
}	
	
.autompletable{

	border: none;
	outline: none;
	width: 100%;
	border-radius: none;
	height: 30px;
	margin: none;
	padding: 9px;
	border-bottom: 1px solid #B1B1B1;
	border-right: 1px solid #EDEDED;
}	
.autompletable:focus{
		background-color: #DBF6FF;
}
.autompletable:hover{
		background-color: #AFEBFF;
}
.list_table_colaboradores{
		border: 1px solid #DDDDDD;
	}

.required{

 text-align: center;
 outline: none;font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif";
 font-weight: 600;
 color: #FF4F51
	
}
	
.required option{
   text-align: left;
}
	
	
	
.select2,.required{
	 border: none;	
}
	
.list_table_colaboradores tr td:first-child {
 text-align: center; 
 border-radius: 30px;
}
	
	
.parpadea {
  content: :'Requerido',
  animation-name: parpadeo;
  animation-duration: 1s;
  animation-timing-function: linear;
  animation-iteration-count: infinite;
  border-bottom: #C70003 0.5px solid;
	-webkit-box-shadow: -1px -1px 5px -1px #FF5C5C; 
	box-shadow: -1px -1px 5px -1px #FF5C5C;
  -webkit-animation-name:parpadeo;
  -webkit-animation-duration: 0.5s;
  -webkit-animation-timing-function: linear;
  -webkit-animation-iteration-count: infinite;
}

@-moz-keyframes parpadeo{  
  0% { opacity: 1.0; }
  50% { opacity: 0.0; }
  100% { opacity: 1.0; }
}

@-webkit-keyframes parpadeo {  
  0% { opacity: 1.0; }
  50% { opacity: 0.0; }
   100% { opacity: 1.0; }
}

@keyframes parpadeo {  
  0% { opacity: 1.0; }
   50% { opacity: 0.0; }
  100% { opacity: 1.0; }
}	
	
</style>	
 <!--  FIN CSS -->	
	
<!-- JS -->
<!-- CSS only -->

<script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../controllers/humana/Storage.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../controllers/humana/Competencias.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../controllers/humana/Comportamientos.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../controllers/humana/ConfigEncuestas.js?<?php  echo(rand()); ?>"></script>

	
<title>Configuracion de formularios </title>
</head>
<input type="hidden" id="UsrId"        value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>
<input type="hidden" readonly id="id" value="0">
<input type="hidden" id="Ofi"          value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<input type="hidden" id="tmp" readonly >
<body style="padding: 10px">

	
	
<br>
<!-- Tabs navs -->
<ul class="nav nav-tabs">
  <li><a data-toggle="tab" href="#Tabroles">Roles &nbsp;<i class="glyphicon glyphicon-bullhorn"></i></a></li>
  <li class="active"><a data-toggle="tab" href="#userRoles" style="width: 210px"><div>Usuarios / Roles &nbsp;<i class="	glyphicon glyphicon-bullhorn"></i><i class="glyphicon glyphicon-user"></i></div></a></li>
  <li><a data-toggle="tab" href="#tab_competencias">Competencias &nbsp;<i class="glyphicon glyphicon-flag"></i></a></li>
  <li><a data-toggle="tab" href="#tab_comportamientos">Comportamientos &nbsp;<i class="glyphicon glyphicon-list"></i></a></li>
  <li><a data-toggle="tab" href="#tab_formularios">Formularios &nbsp;<i class="glyphicon glyphicon-align-justify"></i></a></li>

</ul>

<div class="tab-content">
  <div id="userRoles" class="tab-pane fade in active">
 		
	  <table class="" width="100%" cellpadding="7" cellspacing="5">
	  	
		  <thead>
		  	<tr>
			 	<th colspan="3" class="p-2"><div class="alert alert-info">ASIGNACION DE USUARIOS A ROLES</div></th> 
			 </tr>
		  </thead>
		  <tbody>
		    <tr>
			   <td colspan="3">
				   <label>ROLES</label>
				   <select class="form-control" id="roles_list"></select>
			   </td>  
		    </tr>
		  	<tr>
				<td colspan="3">
					<label>OFICINA</label>
					<select class="form-control" id="oficinas">
						<option  value="1100">1100: Monteria</option>
						<option  value="1200">1200: Cartagena</option>
						<option  value="2100">2100: Medellin</option>
						<option  value="2200">2200: Bogota</option>
						<option  value="2300">2300: Cali</option>
						<option  value="2400">2400: Barranquilla</option>
					</select>
				</td>
			  </tr>
			  <tr>
			  	
				  <td width="45%" valign="top">

						  <div class="row"><div class="col-md-12"><br></div></div>
						  <div class="row">

							  <div class="col-md-4">

								<div class="form-check form-check-inline">
								  <input class="form-check-input" type="radio" name="tipo" id="inlineCheckbox1" value="dpto">
								  <label class="form-check-label" for="inlineCheckbox1">Por Dpto</label>
								</div>

							  </div>
							  <div class="col-md-4">
								<div class="form-check form-check-inline">
								  <input class="form-check-input" type="radio" name="tipo" id="inlineCheckbox2" value="rol">
								  <label class="form-check-label" for="inlineCheckbox2">Por Rol</label>
								</div>
							  </div>
							  <div class="col-md-4">
								<div class="form-check form-check-inline">
								  <input class="form-check-input" type="radio" name="tipo" id="inlineCheckbox3" checked value="all" >
								  <label class="form-check-label" for="inlineCheckbox3">Todos</label>
								</div>						  
							  </div>

						  </div>
						  <div class="row p-2">
							  <div class="col-md-12"> <br></div>
						  </div>
						  <div class="row">
							  <div class="col-md-12">

								  <select class="form-control" id="datos_radio_selected">

								  </select>

							  </div>
						  </div>

						  <div class="row">


							  <div class="col-md-12">

								  <div class="contenedor"> </div>

							  </div>

						  </div>
						  <div class="row">

							<div class="col-md-12">

								 <!-- <input class="form-control" type="text" id="filtrar_usuario">-->
								<div class="row">
									<!--  FILTRO DE USUARIO -->
									<div class="col-md-10"><input class="form-control"  placeholder="Busqueda de usuario" type="text" id="filtrar_usuario"></div>
									<div class="col-md-2"><button class="btn btn-sm btn-default btn-block" id="btn_list_user_checked"><i class="text-dark glyphicon glyphicon-unchecked"></i></button></div>
								</div>

							</div>
						  </div>						  
						  
					  
					  <div class="row">
					  	
						  <div class="col-md-12">
							  <br>
						  
							  <div id="result_user"></div>
						  	
						  </div>
						  
					  </div>
				  </td>
				  <td valign="top" align="center" width="5%" >
					  <br>
					   <br>
					   <br>
				  	<button class="btn btn.sm btn-success" id="asociar_usuario_rol">
						<i class="glyphicon glyphicon-arrow-right" style="font-size:18px "></i>  
					</button>
				  </td>
				  <td valign="TOP">
					  <h4 class="text-center"><b>Usuarios Asociados</b></h4>
					<hr>
					<div id="usuarios_asociados"> </div>
				  </td>			  	
			  </tr>
		  </tbody>
	  </table>
	  
  </div>
  <div id="Tabroles" class="tab-pane fade">
	  

	<table class="table table-sm table-bordered" cellpadding="4" align="center" width="50%" style="width: 50%">
		<thead >
			<tr>
				<th class="table-warning p-2" colspan="2" ><h4 class="text-center"><b>1011-CREACION Y EDICION DE ROLES <i class="glyphicon glyphicon-bullhorn"></i></b></h4></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td width="10%">DESCRIPCION</td>
				<td><input class="form-control" id="rol" type="text" ></td>
			</tr>
			<tr>
				<td></td>
			</tr>
			<tr style="display: none">
				<td>#EVALUADORES</td>
				<td>
					<select class="form-control" id="n_evaluadores">
						<option value="3">3</option>
						<option value="4">4</option>
						<option value="5">5</option>
						<option value="6">6</option>
					</select>
				</td>
			</tr>
			<tr class="p-3">
				<td colspan="2">
					
					<button class="btn btn-success" id="guardar"><i class="glyphicon glyphicon-send"></i>&nbsp;  Guardar</button>
					
					<button class="btn btn-default" id="nuevo"><i class="glyphicon glyphicon-repeat"></i>&nbsp; Nuevo</button>
				
				</td>
			</tr>
		</tbody>
	</table>
    <br>
	<h4 style="text-align: center"><i class="glyphicon glyphicon-th-list"></i>&nbsp; <b>ROLES CREADOS</b></h4>
	<hr>
	<div id="result"></div>	 	  

  </div>

	
  <div id="tab_competencias" class="tab-pane fade">
	  

	<table class="table table-sm table-bordered" cellpadding="4" align="center" width="50%" style="width: 50%">
		<thead>
			<tr>
				<th colspan="2" class="p-2"><h4 class="text-center"><b>1011-CREACION Y EDICION DE COMPETENCIAS <i class="glyphicon glyphicon-flag"></i></b></h4></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td width="10%">DESCRIPCION</td>
				<td>
					<input class="form-control" id="competencias" type="text" />
					<input type="hidden" readonly id="id_competencia" value="0" />
				</td>
			</tr>
			<tr >
				<td>TIPO COMPETENCIA</td>
				<td>
					<select class="form-control" id="tipo_competencia">
						
						<option value="C">CORPORATIVAS</option>
						<option value="E">ROL</option>
						<option value="P">PROCESOS</option>
						
					</select>
				</td>
			</tr>
			<tr id="tr_rol_competencia" style="display: none">
				<td>ROL</td>
				<td>
					<select class="form-control" id="rol_competencia">
					
					</select>
				</td>
			</tr>
			<tr id="tr_proceso_competencia" style="display: none">
				<td>PROCESOS</td>
				<td>
					<select class="form-control" id="proceso_competencia">
					
					</select>
				</td>
			</tr>
			<tr class="p-3">
				<td colspan="2">
					
					<button class="btn btn-success" id="guardar_competencia"><i class="glyphicon glyphicon-send"></i>&nbsp;  Guardar</button>
					
					<button class="btn btn-default" id="nuevo_competencia"><i class="glyphicon glyphicon-repeat"></i>&nbsp; Nuevo</button>
				
				</td>
			</tr>
		</tbody>
	</table>
    <br>
	<h4 style="text-align: center"><i class="glyphicon glyphicon-th-list"></i>&nbsp;<b>COMPETENCIAS CREADAS</b></h4>
	<hr>
	<div id="result_competencias"></div>	 	  

  </div>	
	
	
  <div id="tab_comportamientos" class="tab-pane fade">
	  

	<table class="table table-sm table-bordered " cellpadding="4" align="center" width="50%" style="width: 50%">
		<thead>
			<tr>
				<th colspan="2" class="p-2"><h4 class="text-center"><b>1011-CREACION Y EDICION DE COMPORTAMIENTOS <i class="glyphicon glyphicon-list-alt"></i></b></h4></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td width="20%">*DESCRIPCION</td>
				<td>
					<textarea class="form-cont" maxlength="255"  id="comportamiento" rows="5" style="width: 100%" ></textarea>
					<input type="hidden" readonly id="id_comportamiento" value="0" />
				</td>
			</tr>
			<tr>
				<td>*COMPETENCIA</td>
				<td>
					<select class="form-control" id="list_competencias"></select>
				</td>
			</tr>
			<tr>
				<td>ROL ESTRATEGICO</td>
				<td><span id="des_rol_estrategico"></span></td>
			</tr>
			<tr class="p-3">
				<td colspan="2">
					
					<button class="btn btn-success" id="guardar_comportamientos"><i class="glyphicon glyphicon-send"></i>&nbsp;  Guardar</button>
					
					<button class="btn btn-default" id="nuevo_comportamientos"><i class="glyphicon glyphicon-repeat"></i>&nbsp; Nuevo</button>
				
				</td>
			</tr>
		</tbody>
	</table>
    <br>
	<h4 style="text-align: center"><i class="glyphicon glyphicon-th-list"></i>&nbsp;<b>COMPORTAMIENTOS CREADOS</b></h4>
	<hr>
	<div id="result_comportamientos"></div>	 	  

  </div>	
		
<!-- FORMULARIOS -->	
  <div id="tab_formularios" class="tab-pane fade">
	  
	<table class="table table-sm table-bordered " cellpadding="4" align="center" width="50%" style="width: 50%">
		<thead>
			<tr>
				<th colspan="2" class="p-2"><h4 class="text-center"><b>1011-CREACION Y EDICION DE FORMULARIOS <i class="glyphicon glyphicon-align-justify"></i></b></h4></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>TIPO COMPETENCIA</td>
				<td>
					<select class="form-control" id="formulario_tipo_competencia">
						<option value="E" selected>ROL</option>
						<option value="P">PROCESOS</option>					
					</select>
				</td>
			</tr>
			<tr id="tr_formulario_roles">
				<td>ROL</td>
				<td>
					<select class="form-control" id="formulario_rol"></select>
				</td>
			</tr>
			<tr style="display: none" id="tr_formulario_procesos">
				<td>PROCESOS</td>
				<td>
					<select class="form-control" id="formulario_procesos"></select>
				</td>
			</tr>
			<tr>
			
				<td colspan="2"><button class="btn btn-success" id="guardarFormulario">Guardar <i class="glyphicon glyphicon-send"></i></button></td>
			</tr>
		</tbody>
	</table> 
	<div id="result_formulario"></div>
  </div>
<!--
    <div id="tab_encuesta" class="tab-pane fade">
		<br>
		<div class="p-2 m-2">
			<button class="btn btn-success" id="guardarEncuesta"><i class="glyphicon glyphicon-send" ></i>&nbsp;<b>Guardar</b></button>
			<button class="btn btn-default text-black-10" id="nuevaEncuesta"><i class="glyphicon glyphicon-file text-black-10" ></i>&nbsp;<b>Nuevo</b></button>
		</div>

		 <div class="panel-group" id="accordion">
                <div class="panel panel-info">
                    <div class="panel-heading p-0" >
                        <h5 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordeon" href="#collapseOne" id="a_collapseOne"><span class="glyphicon glyphicon-stats p-2">
                            </span> Datos generales </a>
                        </h5>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body">
							
								<table class="table table-sm" cellpadding="3" cellspacing="0"   width="90%">
									<tbody>

									<tr>
										 <td>TITULO</td>
										 <td><input type="text" class="form-control form-control-sm" id="enc_titulo" /></td>
									</tr>										
									 <tr style="display: none">
										<td><label>OFICINA</label></td>
										<td>
											
											<select class="form-control form-control-sm" id="enc_oficinas">
												<option  value="1100">1100: Monteria</option>
												<option  value="1200">1200: Cartagena</option>
												<option  value="2100">2100: Medellin</option>
												<option  value="2200">2200: Bogota</option>
												<option  value="2300">2300: Cali</option>
											</select>
										</td>
									  </tr>
										<tr style="display: none">
											<td>ROL ESTRATEGICO</td>
											<td>
												<select class="form-control form-control-sm" id="enc_roles_estrategicos"></select>
											</td>
										</tr>
										<tr style="display: none">
											<td># DE COLABORADORES</td>
											<td>
											
												<input type="text" readonly value="0" class="form-control form-control-sm" id="enc_numero_colaboradores" />
											</td>
										</tr>

										<tr>
											<td>PERIODO</td>
											<td>
												<select class="form-control form-control-sm" id="enc_periodo">
													<option value="S">SEMESTRAL</option>
													<option value="A">ANUAL</option>
												</select>
											</td>
										</tr>
										<tr>
											<td>CLASE DE EVALUACION</td>
											<td>
												<select class="form-control form-control-sm" id="enc_clase_evaluacion">
													<option value="P">PROMOCION</option>
													<option value="S">SEGUIMIENTO CARGO NUEVO</option>
												</select>	
											</td>
										</tr>
										<tr>
											<td>FECHA INICIAL</td>
											<td><input type="text" readonly id="enc_fecha_inicial" class="form-control form-control-sm" /></td>
										</tr>
										<tr>
											<td>FECHA FINAL</td>
											<td><input type="text" readonly id="enc_fecha_final" class="form-control form-control-sm" /></td>
										</tr>
									</tbody>		
								</table>
                        </div>
                    </div>
                </div>
                <div class="panel panel-info">
                    <div class="panel-heading p-0">
						<div class="row">
							<div class="col-8">
								<h5 class="panel-title">
									<a data-toggle="collapse" data-parent="#accordeon" href="#collapseTwo" id="a_detalle_encuesta"><span class="glyphicon glyphicon-user p-2">
									</span>Encuenstados</a>
								</h5>							
							
							</div>
							<div class="col-4">
								<input type="search" id="filtro_colaboradores" class="form-control form-control-sm"  placeholder="Buscar..." />					
							</div>
						</div>


                    </div>
                    <div id="collapseTwo" class="panel-collapse collapse">
                        <div class="panel-body">
							<div id="table_evaluadores">
				
								<table class="list_table_colaboradores" width="100%"  cellpadding="0" cellspacing="0" border="0" >
								</table>
			
								
							</div>
                        </div>
                    </div>
                </div>
            </div>	
	</div> -->
	
</div>
<!-- Tabs content -->
	
	
</body>
</html>