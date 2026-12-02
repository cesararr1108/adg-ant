<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
	<!--CSS -->
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">	
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link rel="stylesheet" type="text/css" href="../../resources/css/Generales.css?<?php  echo(rand()); ?>" />
	<style>
.swal2-popup {
  font-size: 1.6rem !important;
}	
</style>	
 <!--  FIN CSS -->	
	
<!-- JS -->
<script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
	<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>	
  <script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="application/javascript" src="../../controllers/humana/Vacaciones.js?<?php  echo(rand()); ?>"></script>
	
	
<title>Vacaciones</title>
</head>

<body>
<input type="hidden" id="Org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"])) {echo  $_SESSION["ses_RolesId"];} ?>" readonly>
<input id="anio" type="hidden" value="<?php echo trim(date("Y"));  ?>" />
 <div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">
		<ul class="nav nav-tabs">
			<li class="active"><a href="#DivCalendar" data-toggle="tab">Vacaciones Programadas</a></li>
			<li id="libtn2"><a href="#DivProgramar"  data-toggle="tab" id="btn2">Agregar</a></li>
			<li id="libtn2"><a href="#DivHistorial"  data-toggle="tab" id="btn2">Historial</a></li>
		</ul>
	</div>
	<div class="panel-body">
	    <div class="tab-content">   
        <div class="tab-pane fade in active" id="DivCalendar">
           <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-info">
                      <div class="panel-heading">VACACIONES PROGRAMADAS</div>
						<br>
						<div id="list_vacaciones">
							  
						</div>
                    </div>
                   </div>

            </div>
           </div>
        </div>
        <div class="tab-pane fade in" id="DivProgramar">
        <input type="hidden" id="id_empleado" value="0" /> 
		<input type="hidden" id="id_vacacion" value="0" /> 
		<div class="panel panel-info">
          <div class="panel-heading">PROGRAMAR VACACIONES</div>
			<table  class="form" align="center" width="100%">
                <tbody> 
|				<tr>
                   <td>Empleado</td>
                   <td>
                       <input type="text" autofocus id="TxtEmpleado" class="form-control"placeholder="Nombre del empleado" tabindex="1"/>
                    </td>
                 </tr>
                 <tr >
                   <td>Fecha Inicial</td>
                      <td>
                          <input type="text" id="FechaIni" size="10" class="form-control bloqueo" tabindex="2" readonly />            
                     </td>      
                 </tr>
                 <tr >
                   <td>Fecha Final</td>
                      <td>
                          <input type="text" id="FechaFin" size="10" class="form-control bloqueo"  tabindex="3" readonly />         
                     </td>      
                 </tr>
                 <tr>
                    <td>Periodo</td>
                    <td><select id="SlcPeriodo" class="form-control bloqueo" tabindex="4" />
				        </select> 
					</td>
                 </tr>
                 <tr>
                
                 <tr>
                    <td>Estado</td>
                    <td><select id="SlcEstado" class="form-control bloqueo" tabindex="5" />
						     <option value="P"  selected>PENDIENTE</option>
                             <option value="E">EN CURSO</option>
						     <option value="C">CONCLUIDAS</option>
				        </select> 
					</td>
                 </tr>
                 <tr>
                    <td>Adjuntar Carta de legalización</td>
                     <td>
                       <select id="SlcCarta" class="form-control bloqueo" tabindex="6">
                            <option value="S" >SI</option>
                            <option value="N" selected>NO</option>
                         </select>
                     </td>
                 </tr>
				 <tr id="tr_adjunto" style="display: none">
		           <td>Cargar Adjunto</td>
				   <td><input type="file"  id="Archivo" class="form-control bloqueo" /> </td>
				 </tr>
                 <tr>
                    <td>Nota</td>
                    <td>
					  <textarea class="form-control bloqueo" id="TxtNota" tabindex="7">
					  </textarea> 
					</td>
                 </tr>
 			     <tr>
				    <td colspan="2"><button class="btn btn-success bloqueo" id="BtnGuardar">Guardar</button>&nbsp;
					<button class="btn btn-info bloqueo" id="BtnNuevo">Nuevo</button></td>
		         </tr>
              </tbody>
           </table>
	 </div>
	</div>
	
	<div class="tab-pane fade in" id="DivHistorial">
	    
		<div class="panel panel-info">
          <div class="panel-heading">HISTORIALDE VACACIONES</div>
			<table  class="form" align="center" width="100%">
                <tbody> 
|				<tr>
                   <td>Empleado</td>
                   <td>
                       <input type="text" autofocus id="TxtEmpleado2" class="form-control"placeholder="Nombre del empleado" tabindex="1"/>
                    </td>
					<td>Fecha Inicial</td>
					<td>
                          <input type="text" id="FechaIni2" size="10" class="form-control bloqueo" tabindex="2" readonly />            
                     </td> 
					  <td>Fecha Final</td>
                      <td>
                          <input type="text" id="FechaFin2" size="10" class="form-control bloqueo"  tabindex="3" readonly />         
                     </td>  
					 <td>legalizacion</td>
					 <td>                      
						 <select id="SlcCarta2" class="form-control bloqueo" tabindex="6">
                            <option value="S" >SI</option>
                            <option value="N" selected>NO</option>
                         </select></td>
                 </tr>
				<tr>
				   <td colspan="8">
					<button class="btn btn-info" id="BtnHistorial">Buscar</button>
					</td>	
				</tr>
 			    <tr>
				   <td colspan="8">
					  <div id="hist_vacaciones"></div>
					</td>	
			    </tr>
              </tbody>
           </table>
	 </div>		 

     </div>


    </div> 
   </div>
</div>
</body>
</html>