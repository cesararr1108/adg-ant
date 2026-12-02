<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tareas </title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >

<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link href="../../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>" rel="stylesheet">

<style>	
.swal2-popup {
  font-size: 1.6rem !important;
}	
	 .fech tr td span{
		color: #14669A;
	}	
</style>	
	
<script type="text/javascript" src="//code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script>


<!--<script type="text/javascript" src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js"></script> -->

<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>	

 <script src="../../lib/js/datepicke-time/moments.js"></script>
 <script src="../../lib/js/datepicke-time/datepicker.js"></script>
 <!--SWAL2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>

<script type="text/javascript" src="../../resources/HighCharts/code/highcharts.js"></script>
<script type="text/javascript" src="../../resources/HighCharts/code/modules/data.js"></script>
<script type="text/javascript" src="../../resources/HighCharts/code/modules/drilldown.js"></script>
<script type="text/javascript" src="../../resources/HighCharts/code/modules/exporting.js"></script>
<script type="text/javascript" src="../../controllers/sys/Tareas.js?<?php  echo(rand()); ?>">
</script>


</head>

<body>

<input type="hidden" id="org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="user" value="<?php echo  $_SESSION["ses_Usuario"] ;?>" readonly>


<div id="AltertaCalificacion" class="alert alert-danger text-center" role="alert" style="display: none">
  <b>NO PUEDES SOLICITAR MAS TAREAS HASTA NO CALIFICAR LA ULTIMA TAREA</b> 
</div>

 <div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">
		<ul class="nav nav-tabs">
		  <li class="nav-item active"><a data-toggle="tab" href="#nueva_tar">Asignar Tarea</a></li>
		  
			<li class="nav-item" ><a data-toggle="tab" href="#tar_propias" id="a_propias">Propias &nbsp; <span id="n_tar_p" class="badge"></span></a></li>
		  
			<li class="nav-item" ><a data-toggle="tab" href="#tar_terceros" id="a_terceros">Terceros &nbsp;<span id="n_tar_t" class="badge"></span></a></li>
		   
		   	<li class="nav-item" ><a data-toggle="tab" href="#tar_reportes" id="a_reportes">Reportes &nbsp;<span id="n_tar_r" class="badge"></span></a></li>
		</ul>
	</div>	
  
  
  
  
  
<!-- Modal -->
<div class="modal fade" id="DetalleTareas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detalle de la tarea</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
           
           <table class="table table-hover">
      
           	 <tr>
				<td>Oficina</td>
          	    <td><span id="Info_oficina"></span></td>
           	 </tr>
           	 <tr>
				<td>Fecha creación</td>
          	    <td><span id="Info_fecha_creacion"></span></td>
           	 </tr>
             <tr>
				<td>Descripción</td>
          	    <td><span id="Info_descripcion"></span></td>
           	 </tr>
              <tr>
				<td>Fecha final</td>
          	    <td><span id="Info_fecha_fin"></span></td>
           	 </tr> 
              <tr>
				<td>Dias restantes</td>
          	    <td><span id="Info_dias"></span></td>
           	 </tr>           	
           </table>
           
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        
      </div>
    </div>
  </div>
</div>
  
  
  
  
  <!-- Modal -->
<div class="modal fade" id="SNcalificar" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center" id="exampleModalLabel"><div class="alert alert-danger" role="alert">Tienes  <span class="badge btn-danger btn" id="n_sncalificar"></span>  tareas pendientes por calificar</div></h5>
      
      </div>
      <div class="modal-body" id="det_sncalificadas">
           
          
           
      </div>
      <div class="modal-footer">
        <button type="button" disabled class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        
      </div>
    </div>
  </div>
</div>
  
  
  
  
   <div class="panel-body">
	  <div class="tab-content">
		   <div id="nueva_tar" class="tab-pane fade in active" style="background-color:#F9F9F9; margin-top: 5px" > 
               <table  class="form" align="center" width="100%">
				   <tbody>
					   <tr>
					   		<td colspan="4"><span class="brige text-center" >AGREGAR NUEVA TAREA</span></td>
					   </tr>
					   <tr>
					   	<td colspan="4"></td>
					   </tr>
					   <tr>
					      <td>Oficina</td>
						  <td colspan="3">
						    <select id="SlcOficina" class="form-control oficinas" >
							  
							</select>
						   </td>
					   </tr>
					   <tr>
					     <td>Departamento</td>
						 <td colspan="3">
						    <select class="form-control dptos" id="SlcDpto"> 
							 
							</select>
						   </td>
					   </tr>
					   <tr>
					     <td>Responsable
						   <input type="hidden" id="IdUsr" readonly  />
						   </td>
						   
						 <td colspan="3"><input type="text" class="form-control" id="UserResp" placeholder="Usuario que realizara la tarea"></td>
					   </tr>
					   <tr>
					      <td>Tipo de tarea</td>
						  <td colspan="3"><select id="SlcTipoTarea" class="form-control">
							  
							  </select></td>
					   </tr>
					   <tr>
						   <td>Descripcion</td>
						   <td colspan="3"><input type="text" class="form-control" id="Descripcion" placeholder="Descripcion de la tarea"></td>
					   </tr>
					   <tr>
					       <td>Prioridad</td>
						   <td colspan="3">
						     <select class="form-control" id="SlcPrioridad">
							    <option value="1">Baja</option>
								<option value="2">Media</option>
								<option value="3">Alta</option>
								<option value="4">Urgente</option>
								<option value="5">Critica</option>
							 </select>
						   </td>
					   </tr>
					   <tr>
					      <td>Fecha Inicial</td>
						  <td><input type="text" class="form-control " id="fh_ini" readonly ></td>
						  <td>Fecha Final</td>
						  <td><input type="text" class="form-control " id="fh_fin" readonly ></td>
					   </tr>
<!--					   <tr>
					     <td>Anexo</td>
						 <td colspan="3"> <input type="file" id="anexo" class="form-control" ></td>
					   </tr>-->
					   <tr>
					   	  <td colspan="4"><button id="BtnEnviar" class="btn btn-success">Enviar</button></td>
					   </tr>
				   </tbody>
			   </table>
		   </div>
		   <div id="tar_propias" class="tab-pane fade in " style="background-color:#F9F9F9; margin-top: 5px" > 
			   
			   <table class="form" cellpadding="3" cellspacing="0" width="100%">
			      <thead>
				     <tr>
					    <th colspan="4">TAREAS PENDIENTES </th> 
					 </tr> 
					 <tr>
					   <td></td>
					  </tr> 
				  </thead>
				  <tbody>
				     <tr>
					    <td>Fecha Inicial</td>
						<td><input type="text" size="8" class="form-control fechas" id="fh_ini_p" readonly > </td>
						<td>Fecha Inicial</td>
						<td><input type="text" size="8" class="form-control fechas"  readonly id="fh_fin_p" ></td>
					 </tr> 
					 <tr>
					 	<td>Oficina</td>
					 	<td><select id="SlcOficina_p" class="oficinas form-control"> </select> </td>
					 	<td>Estado</td>
					 	<td><select id="Estados_p" class=" form-control">
						       <option value="P">Pendientes</option>
						       <option value="T">Terminadas</option>
						       <option value="R">Rechazadas</option>
						   </select> </td>
					 </tr>
					 <tr>
					 	<td>Responsable</td>
					 	<td><select id="SlcFiltro_resp" class=" form-control"> 
					 	</select> </td>
					 	<td colspan="2"></td>
					 </tr>
				  </tbody>
				  <tr>
					  <td colspan="4" ><button class="btn btn-primary">Consultar</button></td>
			      </tr>
				 
				
			   </table>
			   <br>
			   <div class="m-5" id="Result_p"></div>
		   </div>
		   <div id="tar_terceros" class="tab-pane fade in " style="background-color:#F9F9F9; margin-top: 5px" > 
		   	 <table class="form" cellpadding="3" cellspacing="0" width="100%">
			      <thead>
				     <tr>
					    <th colspan="4">TAREAS REALIZADAS </th> 
					 </tr> 
					 <tr>
					   <td></td>
					  </tr> 
				  </thead>
				  <tbody>
				     <tr>
					    <td>Fecha Inicial</td>
						<td><input type="text" size="8" class="form-control fechas" id="fh_ini_t" readonly > </td>
						<td>Fecha Inicial</td>
						<td><input type="text" size="8" class="form-control fechas"  readonly id="fh_fin_t" ></td>

					 </tr>
					 <tr>
					 	<td>Oficina</td>
					 	<td><select id="SlcOficina_t" class="oficinas form-control"></select> </td>
					 	<td>Estado</td>
					 	<td>
					       <select id="Estados_t" class=" form-control">
						       <option value="P">Pendientes</option>
						       <option value="T">Terminadas</option>
						       <option value="R">Rechazadas</option>
						   </select> </td>
					 </tr> 
					 <tr>
					 	<td>Solicitante</td>
					 	<td><select id="SlcFiltro_resp2" class=" form-control"> 
					 	</select> </td>
					 	<td colspan="2"></td>
					 </tr>
				  </tbody>
				  <tr>
					  <td colspan="4" ><button class="btn btn-primary">Consultar</button></td>
			      </tr>
			   </table>
			   <div id="Result_t"></div>
		   </div>
            <div id="tar_reportes" class="tab-pane fade in" style="background-color:#F9F9F9; margin-top: 5px" > 
                
  		   	 <table class="form" cellpadding="3" cellspacing="0" width="100%">
			      <thead>
				     <tr>
					    <th colspan="4">REPORTES DE TAREAS </th> 
					 </tr> 
					 <tr>
					   <td></td>
					  </tr> 
				  </thead>
				  <tbody>
				     <tr>
					    <td>Fecha Inicial</td>
						<td><input type="text" size="8" class="form-control fechas" id="fh_ini_r" readonly > </td>
						<td>Fecha Inicial</td>
						<td><input type="text" size="8" class="form-control fechas"  readonly id="fh_fin_r" ></td>
					 </tr>
					 <tr>
					 	<td>Oficina</td>
					 	<td><select id="SlcOficina_r" class="oficinas form-control"></select> </td>
					 	<td>Estado</td>
					 	<td>
					       <select id="Estados_r" class=" form-control">
					           <option value="0" selected>Todas</option>
						       <option value="P">Pendientes</option>
						       <option value="T">Terminadas</option>
						       <option value="C">Clificadas</option>
						       <option value="R" >Rechazadas</option>
						   </select> </td>
					 </tr> 
				  </tbody>

			      <tr>
			      	 <td>Tipo reporte</td>
			      	 <td>
			      	 	<select id="tipo_report" class="form-control">
			      	 		<option value="1">Tareas por Departamento</option>
			      	 		<option value="2">Tareas por tipo</option>
			      	 		
			      	 	</select>
			      	 	
			      	 </td>
			      	 <td colspan="2" valign="middle">
			      	 	
			      	 	
			      	 </td>
			      </tr>
			      <tr>
					  <td colspan="4" ><button id="consultar" class="btn btn-primary">Consultar</button></td>
			      </tr>
			      
			      <tr>
			      	<td colspan="2">
			      		<div id="graficas"></div>
			      		
			      	</td>
					  <td colspan="2"><div id="data_table"></div></td>
			      </tr>
 					
			   </table>              
                  
		    </div>
	
	   </div>
   </div>
</div>
</body>
</html>
