
<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Capacitaciones</title>
<link rel="stylesheet" href="../../lib/Bootstrap/V3/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script async src="https://basicons.xyz/embed.js"> </script>
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<!--<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">-->


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link href="../../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>" rel="stylesheet">
<style>	
	
	body {
      font-family: Arial, sans-serif;estad
    }
    .rating {
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .rating .fas {
      font-size: 30px;
      cursor: pointer;
      transition: transform 0.3s ease, color 0.3s ease; /* Agregamos transición de color */
      margin: 0 20px; /* Margen entre los iconos */
    }
    .rating input[type="radio"] {
      display: none; /* Ocultamos los radio buttons */
    }
    .rating input[type="radio"]:checked + label {
      color: gold; /* Cambiamos el color del icono seleccionado */
    }
    .rating input[type="radio"]:not(:checked) + label {
      opacity: 0.5; /* Opacidad para los iconos no seleccionados */
    }
    .rating input[type="radio"]:not(:checked) + label:hover {
      transform: scale(1); /* Ajuste de escala al pasar el mouse sobre los iconos no seleccionados */
    }
	
	
 .msj_validation{
		  display:none;
		  padding: 4px;
}	
	
.swal2-popup {
  font-size: 1.6rem !important;
}	
	 .fech tr td  span:not(button){
		color: #14669A;
	}	
	#TxtResponsable > ul{
		
		z-index: 3000;
	}
	.modal-title{
		font-size: 2rem;
		text-align: center;
		padding-top: 10px;
		font-weight: bold;
		
	}
	
	.areaobjetivos{
		background-color: #FFC;
	}
	.arealogros{
		background-color: #F8F991
	}
	
	.objetivos_p{
		background-color: #FCFDAF
	}
	
.modal-lg {
    max-width: 100%; /* Ajusta este valor según sea necesario */
}

.input-group-addon {
    min-width: 40px; /* Asegura un ancho mínimo adecuado para los íconos */
}

.rating label {
    display: inline-block;
    margin-right: 10px; /* Espacio entre los íconos y texto */
}
	
	
.chip {
    display: inline-flex;
    align-items: center;
    background-color: #f1f1f1;
    border: 1px solid #ccc;
    border-radius: 25px;
    padding: 5px 10px;
    font-size: 14px;
    color: #333;
    margin: 5px;
    transition: background-color 0.2s ease;
}

.chip span {
    margin-right: 10px;
}

.close-btn {
    background: none;
    border: none;
    color: #999;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    padding: 0;
    margin: 0;
}

.close-btn:hover {
    color: #ff5e5e;
}

.chip:hover {
    background-color: #e0e0e0;
}

.estados_sol.orange {
    background-color: orange;
    color: white;
    padding: 5px;
    border-radius: 5px;
    text-align: center;
}
.estados_sol.green {
    background-color: green;
    color: white;
    padding: 5px;
    border-radius: 5px;
    text-align: center;
}
	
.alert-custom {
  position: fixed;
  top: 20px;
  right: 20px;
  width: 300px;
  z-index: 1060; /* Más alto que el modal (1050 por defecto en Bootstrap) */
}

</style>
<script type="text/javascript" src="//code.jquery.com/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../../lib/Bootstrap/V3/js/bootstrap.min.js"></script> 
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>	

<script src="../../lib/js/datepicke-time/moments.js"></script>
<script src="../../lib/js/datepicke-time/datepicker.js"></script>

<!--Select 2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>	
	
	
<!--SWAL2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../../controllers/calidad/Capacitaciones.js?<?php  echo(rand()); ?>">
	</script>	
</head>

 
<body>
<input type="hidden" id="oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly> 
<input id="Idusu" value="" type="hidden" readonly />
<input type="hidden" id="ses_CodSap" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_Login"]))  {echo  $_SESSION["ses_Login"]; }?>"   id="login_user" readonly />
<input type="hidden" value="<?php if(!empty($_SESSION["ses_Id"]))     {echo  $_SESSION["ses_Id"]; }?>"      id="IdUser" readonly />
 <input type="hidden" id="IdResp" value="0" readonly  />
	<input type="hidden" id="IdAsis" value="0" readonly  />
	<input type="hidden" id="id"     readonly  />
 
  <div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">
		<ul class="nav nav-tabs">
		  <li class="nav-item active"><a data-toggle="tab" href="#n_capacitacion">Agendar Capacitación</a></li>
		  	<li class="nav-item" ><a data-toggle="tab" href="#r_capaciotaciones" >Historial</span></a></li>
		  	<li class="nav-item" ><a data-toggle="tab" href="#cap_recibidas" >Capacitaciones Recibidas</span></a></li>
	  		<li class="nav-item" ><a data-toggle="tab" href="#g_links" >Links</span></a></li>
		</ul>
	</div>	
   <div class="panel-body">
	  <div class="tab-content">
	  	  <div id="n_capacitacion" class="tab-pane fade in active" style="background-color:#F9F9F9; margin-top: 5px" > 
	  	      
	  	      <table  class="form" align="center" width="100%">
				 <tbody>
					 <tr>
					    <th colspan="2"><div class="alert alert-info" >
					            NUEVA CAPACITACIÓN
							</div>
					    </th>
					 </tr>
		             <tr>
		             	<td>Oficina</td>
		             	<td><select id="Oficina" class="form-control oficinas" >
		             		
		             	</select></td>
		             </tr>
		             <tr>
		             	<td>Dirigido a</td>
		             	<td>
		             		
		             		<select class="form-control dptos"  id="Dpto" >
		             			
		             		</select>
		             		
		             	</td>
		             </tr>
					 <tr>
					 	<td>Asistentes</td>
						 	<td>
								<!--<input type="text" class="form-control txtasistentes" multiple="multiple" id="TxtAsistentes">-->
								<select class="form-control" id="SlcUsuarios" multiple style="width: 100%;padding: 3px">
								</select>
						    </td>
					 </tr>
					<tr>
					 	<td>Tipo de Capacitación</td>
						 	<td>
								<!--<input type="text" class="form-control txtasistentes" multiple="multiple" id="TxtAsistentes">-->
								<select class="form-control" id="SlcTipo">
									<option value="0" selected disabled>Selecione</option>
									<option value="Videos a Estudiar">Videos a Estudiar</option>
									<option value="Talleres Practicos">Talleres Prácticos</option>
									<option value="Temas de Estudio">Temas de Estudio</option>
								</select>
						    </td>
					 </tr>
					<!--	
					 <tr>
		             	<td>Asistentes</td>
		             	<td>
							 <select class="form-control txtasistentes" id="TxtAsistentes" name="" style="width:100%" 	multiple="multiple">
							 </select>
                         </td>
 					</tr>
					-->
 
				

		             <tr>
		             	<td>Título de capacitación</td>
		             	<td><input type="text" class="form-control" id="TxtTitulo" />
						 <div class="alert alert-danger msj_validation TxtTitulo"></div>
						</td>
						 
		             </tr>
					 
					 <tr>
		             	<td>Temas a tratar</td>
		             	<td><input type="text" class="form-control"  id="TxtTemas" />
		             	<div class="alert alert-danger msj_validation TxtTemas"></div>
						</td>
		             </tr>
					 <!--
					 <tr>
						<td>Sub Temas</td>
							<td colspan="3">
						   	  		<input type="text" id="SubSlcTipoTemas" class="form-control" >
									
							</td>
							   </tr>
					-->
		  		     <tr class="fech">
		             	<td>Fecha inicial</td>
		             	<td>
		             		
							<div class='input-group date' id='DivFechaIni'>
								<input type='text' class="form-control" id="TxtFechaIni" />
								<span class="input-group-addon">
									<span class="glyphicon glyphicon-calendar"></span>
								</span>
							</div>
		             		
		             	</td>
		             </tr>	
		             <tr class="fech">
		             	<td>Fecha final</td>
		             	<td>
						  <div class="form-group">
								<div class='input-group date'  id='DivFechaFin'>
									<input type='text' class="form-control" id='TxtFechaFin' />
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
								</div>
						  </div>		             		
		             	
		             	</td>
		             </tr>
		              <tr>
		             	<td>Responsable</td>
		             	<td><input type="text" class="form-control " id="TxtResponsable" />
						  <div class="alert alert-danger msj_validation TxtResponsable"></div> 
						  </td>
		             </tr>
					  
					 <tr>
		             	<td>Link</td>
		             	<td><input type="text" class="form-control " id="link" />
						  <div class="alert alert-danger msj_validation link"></div>
						 </td>
		             </tr>
					  <tr id="tr_adjunto" style="display:">
					   <td>Formato capacitaciones</td>
					   <td><input type="file"  id="Archivo" class="form-control bloqueo" /> </td>
				 	</tr>
					 <tr id="tr_adjunto2" style="display:">
					 	<td>Material a Exponer</td>
						<td><input type="file"  id="Archivo2" class="form-control bloqueo" /> </td>
					 </tr>
					<tr id="tr_objetivos">
					   <td>Objetivos</td>
					   <td><textarea class="areaobjetivos form-control" id="objetivos"></textarea></td>
				 	</tr>
					 <tr>
					 	<td colspan="2"> <button class="btn btn-success" id="BtnGuardar">Guardar</button></td>
					 </tr>
			     </tbody>
			  </table>
		  </div>
		  
		  <div id="r_capaciotaciones" class="tab-pane fade in" style="background-color:#F9F9F9; margin-top: 5px" > 
		  
		        <table class="form" cellpadding="4" cellspacing="0" width="100%">
		        	
		        		<tr>
		        			<td colspan="8"><div class="alert alert-info" >
		        				BUSQUEDA DE CAPACITACIONES
		        			</div></td>
		        		</tr>
		        
		        	<tbody>
		        		<tr>
		        			<td>Oficina</td>
		        			<td><select id="OficinaB" class="form-control oficinas">
		             		
		             	</select></td>
		             	<td>Fecha inicial</td>
		             	<td><input type="text" class="form-control" id="Fecha_iniB" readonly /></td>
		             	<td>Fecha Final</td>
		             	<td><input type="text" class="form-control" id="Fecha_finB" readonly /></td>
		             	<td>Estado</td>
		             	<td>
		             		<select class="form-control" id="estado">
		             		    <option value="A">Todas</option>
		             			<option value="P">Pendientes</option>
		             			<option value="S">En proceso</option>
		             			<option value="T">Terminadas</option>
								<option value="C">Calificadas</option>
		             		</select>
		             
		             	</td>
				
		        		</tr>
		        		<tr>
		        			<td colspan="8">
		        				<button class="btn btn-md btn-success" id="BtnBusqueda">Buscar</button>
		        				
		        			</td>
		        		</tr>
		        	</tbody>
		        </table>
			  <div id="Result"></div>
		  </div>
		
		<div id="cap_recibidas" class="tab-pane fade in" style="background-color:#F9F9F9; margin-top: 5px" >
			
				<input type="hidden" id="idCap" value="0"  readonly  />
		  		<div class="alert alert-warning" "role=alert">
					<!--  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>-->
					  <h5><i class="icon fas fa-info"></i> Recordatorio!</h5>
					  Recuerda que tienes un plazo de 48 horas para calificar tus capacitaciones
                </div>
<table class="table table-bordered" width="100%" >
  <thead class="bg-primary text-white">
    <tr>
      <th colspan="3" style="text-align: center;">GESTIÓN CAPACITACIONES RECIBIDAS</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <!-- Celda para las fechas y estado a la izquierda -->
      <td>
        <table class="table table-bordered" width="100%" style="position: relative;">
          <tbody>
            <tr>
              <td>Fecha Inicio</td>
              <td><input type="text" id="fecha_inicial" class="form-control" ></td>
            </tr>
            <tr>
              <td>Fecha Final</td>
              <td><input type="text" id="fecha_final" class="form-control" ></td>
            </tr>
            <tr>
              <td>Estado</td>
              <td>
                <select class="form-control" id="estado2">
                  <option value="P">PENDIENTES</option>
                  <option value="C">TERMINADAS</option>
                  <option value="T" selected>TODOS</option>
                </select>
              </td>
            </tr>
          </tbody>
        </table>
      </td>

      <!-- Celda para la leyenda a la derecha -->
      <td rowspan="4">
        <div class="text-center">
          <strong>ESTADOS</strong>
          <table class="table table-bordered mt-2" width="100%">
            <tbody>
              <tr>
                <td>Pendiente</td>
                <td><div class="estados_sol orange">P</div></td>
              </tr>
              <tr>
                <td>Terminado</td>
                <td><div class="estados_sol green">E</div></td>
              </tr>
            </tbody>
          </table>
          <button class="btn btn-success mt-2" id="Consultar"><i class="fa fa-search"></i>&nbsp;Consultar</button>
        </div>
      </td>
    </tr>
  </tbody>
</table>


		  	<table class=" form fech table"  id="busqueda_tercero" style="display: none">
			  <tr>
			  	<thead>
					<th>ID</th>
					<th>TITULO</th>
					<th>TIPO DE CAPACITACIÓN</th>
					<th>FECHA CAPACITACIÓN</th>
					<th>ESTADO</th>
				</thead>
			  </tr>
		  </table>
			<div id="resultado"></div>
		  </div>
    <!-- Modal -->
    <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" id="terminadaModal">
						<!-- Mensaje con ícono de éxito -->
				<!-- Mensaje con ícono de éxito -->
				<div id="alertaConceptoAgregado" class="alert alert-success clearfix" role="alert" 
				  style="display: none; position: fixed; top: 20px; right: 20px; max-width: 300px; z-index: 1050;">
				  <i class="glyphicon glyphicon-ok-circle" style="font-size: 20px; color: #3c763d; margin-right: 10px;"></i>
				  <span>Concepto agregado correctamente.</span>
				</div>
				<div id="alertaCompromiso" class="alert alert-success clearfix" role="alert" 
				  style="display: none; position: fixed; top: 18px; right: 18px; max-width: 300px; z-index: 1050;">
				  <i class="glyphicon glyphicon-ok-circle" style="font-size: 20px; color: #3c763d; margin-right: 10px;"></i>
				  <span>Compromiso agregado correctamente.</span>
				</div>
    <div class="modal-dialog modal-lg" role="document">
		<input type="hidden" id="">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Evalúa tu capacitación</h4>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row">
<!--                        <div class="col-md-3">
                            <label>Id</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="">#</span>
                                <input type="text" class="form-control" id="user" aria-describedby="basic-addon1" disabled>
                            </div>
                        </div>-->
                        <div class="col-md-3">
                            <label>Fecha Reunión</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="">
                                    <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                </span>
                                <input type="text" class="form-control" id="fecha_reunion" aria-describedby="basic-addon1" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Responsable</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="">
                                    <span class="glyphicon glyphicon-user" aria-hidden="true"></span>
                                </span>
                                <input type="text" class="form-control" id="responsable_r" aria-describedby="basic-addon1" disabled>
                            </div>
                        </div>
						<div class="col-md-3">
                            <label>Material expuesto</label>
                            <div class="input-group">
                               <button type="submit" class="btn btn-primary col start">
								<i class="fas fa-download"></i>
								<span>Descargar</span>
							  </button>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Titulo</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="">
                                    <span class="glyphicon glyphicon-book" aria-hidden="true"></span>
                                </span>
                                <input type="text" class="form-control" id="titulo_r" aria-describedby="basic-addon1" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Temas</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="">
                                    <span class="glyphicon glyphicon-tags" aria-hidden="true"></span>
                                </span>
                                <input type="text" class="form-control" id="temas_r" aria-describedby="basic-addon1" disabled>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                      
                        <div class="col-md-6">
                            <label>Conceptos aprendidos (Máximo 5)</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="concep_aprendidos">
                                    <span class="glyphicon glyphicon-education" aria-hidden="true"></span>
                                </span>
                                <input type="text" class="form-control" id="inputConcepto" aria-describedby="basic-addon1">
                            </div>
							<div id="li_conceptos" class="mt-3"></div>
                        </div>
						<div class="col-md-6">
                            <label>Compromisos (Máximo 5)</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="concept_compromisos">
                                    <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                </span>
                                <input type="text" class="form-control" id="compromisos" aria-describedby="basic-addon1">
                            </div>
							<div id="li_compromisos" class="mt-3"></div>
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-7"> <!-- Aumenté el ancho a col-md-7 -->
                            <label>Nivel de aporte a mi desarrollo profesional o personal</label>
                            <div class="input-group">
                                <div id="calificaciones">
                                    <div class="rating">
                                        <input type="radio" name="satisfaccion" id="muy-bien" value="Alto">
                                        <label for="muy-bien"><i class="fas fa-laugh" style="color: #3498DB;"></i> ALTO</label>
                                        <input type="radio" name="satisfaccion" id="neutral" value="Medio">
                                        <label for="neutral"><i class="fas fa-meh" style="color: #7D3C98;"></i> MEDIO</label>
                                        <input type="radio" name="satisfaccion" id="muy-mal" value="Bajo">
                                        <label for="muy-mal"><i class="fas fa-frown" style="color: #FF5733;"></i> BAJO</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-success" id="guardarEvaluacion">Guardar</button>
            </div>
        </div>
    </div>
</div>


		  <div id="g_links" class="tab-pane fade in" style="background-color:#F9F9F9; margin-top: 5px" > 
		  
		        <table class="form" cellpadding="4" cellspacing="0" width="100%">
		        	
		        		<tr>
		        			<td colspan="8"><div class="alert alert-success" >
		        				LINKS DE CAPACITACIONES
		        			</div></td>
		        		</tr>
		        	<tbody>
		        		<tr>
		        			<td>Oficina</td>
		        			<td><select id="OficinaB" class="form-control oficinas">
		             		
		             		</select></td>
		
		             	<td>Departamento </td>
		             	<td>
		             		
		             		<select class="form-control dptos"  id="Dpto2" >
		             			
		             		</select>
		             		
		             	</td>
		             </tr>
		        		<tr>
		        			<td colspan="8">
		        				<button class="btn btn-md btn-success" id="BtnBusqueda">Buscar</button>
		        				
		        			</td>
		        		</tr>
		        	</tbody>
		        </table>
			  <div id="Result2"></div>
		  </div>  
	  </div>
   </div>
	<!--Modal de asistentes-->	
	<div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" id="ModalAsistentes">
	  <div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<h5 class="modal-title">Asistentes</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
			  <span aria-hidden="trucargarInfo">&times;</span>
			</button>
		  </div>
		  <div class="modal-body" id="ModalBody" style="width: 100%; height: 400px;">
				 
                 <div id="DlgInfoDet"></div>
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
		  </div>
		</div>
	  </div>
	</div>
</div>
</body>
</html>
