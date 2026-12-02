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
<script type="application/javascript" src="../../controllers/humana/ParametrosSolicitudes.js?<?php  echo(rand()); ?>"></script>
<title>Parametros de solicitudes</title>
</head>

<body>
<input type="hidden" id="Org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"])) {echo  $_SESSION["ses_RolesId"];} ?>" readonly>
<input id="anio" type="hidden" value="<?php echo trim(date("Y"));  ?>" />
 <div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">
		<ul class="nav nav-tabs">
			<li class="active"><a href="#DivCrear" data-toggle="tab">Crear parametro</a></li>
			<li ><a href="#DivListar"  data-toggle="tab" >Listar</a></li>
		</ul>
	</div>
	<div class="panel-body">
	    <div class="tab-content">   

        <div class="tab-pane fade in active" id="DivCrear">
        <input type="hidden" id="id_empleado" value="0" /> 
		<input type="hidden" id="id_vacacion" value="0" /> 
		<div class="panel panel-info">
              <div class="panel-heading">TIPOS SOLICITUDES</div>
                <table  class="form" align="center" width="100%">
                    <tbody>
                    <tr>
                       <td>Nombre</td>	
                       <td><input type="text" autofocus id="TxtNombre" class="form-control"placeholder="Nombre del parametro" tabindex="1"/></td>
                    </tr>
                    <tr>
                       <td>Descripcion</td>
                       <td><input type="text" autofocus id="TxtDescripcion" class="form-control"placeholder="Descripcion del parametro" tabindex="2"/></td>
                     </tr>
                     <tr>
                       <td>Autoriza</td>
                       <td><select id="SlcAutoriza" class="form-control bloqueo" tabindex="3" /></select></td>      
                     </tr>
                     <tr >
                       <td>Aprueba</td>
                       <td><select id="SlcAprueba" class="form-control bloqueo" tabindex="4" /></select></td>      
                     </tr>
                     <tr>
                        <td>Estado</td>
                        <td><select id="SlcEstado" class="form-control bloqueo" tabindex="5" />
                                 <option value="A"  selected>ACTIVO</option>
                                 <option value="B">BLOQUEADO</option>
                            </select> 
                        </td>
                     </tr>
                     <tr>
                        <td colspan="2">
                         <button class="btn btn-success bloqueo" id="BtnGuardar">Guardar</button>&nbsp;
                         <button class="btn btn-info bloqueo" id="BtnNuevo">Nuevo</button>
                        </td>
                     </tr>
                  </tbody>
               </table>
         </div>
        </div>	
        <div class="tab-pane fade in" id="DivListar">	    
            <div class="panel panel-info">
              <div class="panel-heading">PARAMETROS CREADOS</div>
                 <div id="hist_parametros"></div>
            </div>	
         </div>
    </div> 
   </div>
</div>
 <div id="ModalConceptos" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="ModalTitulo"></h4>
      </div>
      <div class="modal-body">
       <table class="form" width="100%">
       <tr>
         <td>Id</td>
         <td><input type="text" class="form-control" id="IdTipo" readonly disable></td>
        </tr>
        <tr>
         <td>Nombre</td>
         <td><input type="text" class="form-control" id="NombreConcepto"></td>
        </tr>
        <tr>
         <td>Descripcion</td>
         <td><input type="text" class="form-control" id="DescConcepto"></td>
        </tr>
        <tr>
         <td colspan="2">
          <button type="button" class="btn btn-default btn-sm" onClick="GuardarConcepto()">
              <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Agregar
           </button>
         </td>
        </tr>
       </table>
       <div id="result_conceptos"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div> 
</body>
</html>