<?php
session_start();
?>
<!doctype html>
<html><head>
<meta charset="utf-8">
<title>Solicitudes</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link type="text/css" rel="stylesheet" href="../../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>" rel="stylesheet"/>	
	
<script type="text/javascript" src="//code.jquery.com/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>	
<script type="text/javascript" src="../../lib/js/datepicke-time/moments.js"></script>
<script type="text/javascript" src="../../lib/js/datepicke-time/datepicker.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../../controllers/humana/SolicitudesHumana.js?<?php  echo(rand()); ?>"></script>
<style>	
.swal2-popup {
  font-size: 1.6rem !important;
}	
.fech tr td span{
  color: #14669A;
}	
.alert-primary{
  background-color:#337AB7;
  color:#FFFFFF;
}	
</style>	
</head>

<body>
<input type="hidden" id="Org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
<input type="hidden" id="id_usu" value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"];} ?>" readonly>

<input type="hidden" value="0" readonly  id="cod_sap" />
<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="empleado" value="<?php if(!empty($_SESSION["ses_Usuario"])){ echo $_SESSION["ses_Usuario"] ;}?>" readonly>
<input type="hidden" value="" readonly id="id_jefe"  />
<input type="hidden" value="" readonly id="dependencia"  />
<input type="hidden" value="0" readonly id="tab_select" />
<input type="hidden" value="0" readonly id="dia_ini" />	
 <div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">
		<ul class="nav nav-tabs">
		  <li class="nav-item active"><a data-toggle="tab" href="#dvNueva"   id="Tab1">Nueva Solicitud</a></li>
          <li class="dropdown"><a href="#" data-toggle="dropdown">Gestión de Solicitud<span class="caret"></span></a>
           <ul class="dropdown-menu" role="menu">
               <li id="li00"><a href="#dvGestion" id="Tab2" data-toggle="tab" onClick="ListarSolicitud(0)">Solicitudes Propias</a></li>
               <li id="li01"><a href="#dvGestion" id="Tab3" data-toggle="tab" onClick="ListarSolicitud(1)">Autorizar</a></li>
               <li id="li02"><a href="#dvGestion" id="Tab4" data-toggle="tab" onClick="ListarSolicitud(2)">Aprobar</a></li>
               <li id="li03"><a href="#dvGestion" id="Tab5" data-toggle="tab" onClick="ListarSolicitud(3)">Aprobadas</a></li>
               <li id="li04"><a href="#dvGestion" id="Tab6" data-toggle="tab" onClick="ListarSolicitud(4)">Legalizadas</a></li>
               <li id="li05"><a href="#dvGestion" id="Tab7" data-toggle="tab" onClick="ListarSolicitud(5)">Rechazadas</a></li>
           </ul>
		  </li>
        </ul>
	</div>	 
	<div class="panel-body">
	  <div class="tab-content">
        <div id="dvNueva" class="tab-pane fade in active container-fluid">           
           <table  class="form" align="center" width="100%">
		       <tbody>
			      <tr>
				     <td><label for="SlcTipoSolicitud">Tipo de solicitud</label></td> 
				     <td><select class="form-control" id="SlcTipoSolicitud"></select></td>
				  </tr>
			      <tr>
				     <td><label for="SlcConcepto">Concepto</label></td>
					 <td><select  class="form-control" id="SlcConcepto"></select></td>
				  </tr>
				  <tr>
				      <td><label for="SlcDto">Departamento</label></td>
					  <td><select  class="form-control" id="SlcDto"></select></td>
				  </tr>
				  <tr>
				     <td><label for="SlcMpto">Ciudad</label></td> 
					 <td><select  class="form-control" id="SlcMpto"></select></td>
				  </tr>
				  <tr>
				    <td><label for="TxtAsunto">Asunto</label></td>
					<td><input type="text" class="form-control" id="TxtAsunto" placeholder=""></td>
				  </tr>
				  <tr>
				     <td><label for="TxtJustificacion">Justificacion</label></td>
					 <td><textarea class="form-control" id="TxtJustificacion" rows="3"></textarea></td>
				  </tr>
				  <tr class="fech">
					 <td><label>Fecha Salida</label></td>
				     <td>					  
					    <div class='input-group date'>
							<input type='text' class="form-control" id="TxtFechaIni" />
							<span class="input-group-addon">
								<span class="glyphicon glyphicon-calendar"></span>
							</span>
						</div>
					  </td> 
				  </tr>
				  <tr class="fech">
					 <td><label>Fecha Regreso</label></td>
				     <td>
						  <div class="form-group">
								<div class='input-group date'>
									<input type='text' class="form-control" id='TxtFechaFin' />
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-calendar"></span>
									</span>
								</div>
						  </div>					  
					  </td>
				  </tr>
				  <tr>
				    <td colspan="2">
                     <button class="btn btn-success" id="BtnGuardar" onClick="GuardarSolicitud()">Guardar</button> 
					 <button class="btn btn-info" id="BtnNuevo">Nuevo</button>  
					</td> 
				  </tr>
			   </tbody>
		   </table>
        </div>  	  
        <div id="dvGestion" class="tab-pane fade in">
           <div id="dvGestionResult"></div>	
        </div>		  
	   </div>
	</div>
</div>  
<div id="ModalLegalizar" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">LEGALIZACION DE SOLICITUD</h4>
      </div>
      <div class="modal-body">
       <input type="hidden" class="form-control" id="id_sol_adj" readonly disabled/>
        <table class="form" align="center" width="100%">
          <thead>
           <tr>
             <th colspan="2"></th>
           </tr>
          </thead>
          <tbody>
            <tr>
             <td>Archivo</td>
             <td><input type="file" class="form-control" id="fileLegaliza"/></td>
            </tr>
            <tr>
             <td>Observaciones</td>
             <td><input type="text" class="form-control" id="texto_legalizacion"/></td>
            </tr>
          </tbody>
        </table>	
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" onClick="GuardarLegalizacion();">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>    
    
<div id="ModalDetalle" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">DETALLE DE SOLICITUD</h4>
      </div>
      <div class="modal-body">
        <table class="form" align="center" width="100%">
         <!-- <thead>
           <tr>
             <th colspan="2"></th>
           </tr>
          </thead>-->
          <tbody>
            <tr>
             <td colspan="2" class="alert-warning"><b>SOLICITUD</b></td>
            </tr>
            <tr>
             <td>Tipo</td>
             <td id="tr_tipo"></td>
            </tr>
            <tr>
             <td>Concepto</td>
             <td id="tr_concepto"></td>
            </tr>
            <tr>
             <td>Asunto</td>
             <td id="tr_asunto"></td>
            </tr>
            <tr>
             <td>Justificación</td>
             <td id="tr_justifica"></td>
            </tr>
            <tr>
             <td>Solicitante</td>
             <td id="tr_solicitante"></td>
            </tr>
            <tr>
             <td>Fecha Inicial</td>
             <td id="tr_fh_ini"></td>
            </tr>
            <tr>
             <td>Fecha Final</td>
             <td id="tr_fh_fin"></td>
            </tr>            
             <tr>
             <td>Fecha Solcitud</td>
             <td id="tr_fh_solicita"></td>
            </tr>
            <tr>
             <td colspan="2" class="alert-info"><b>AUTORIZACIÓN</b></td>
            </tr>
            <tr>
             <td>Fecha</td>
             <td id="tr_fh_autoriza"></td>
            </tr>
            <tr>
             <td>Notas</td>
             <td id="tr_nota_autoriza"></td>
            </tr>
            <tr>
             <td colspan="2" class="alert-success"><b>APROBACIÓN</b></td>
            </tr>
            <tr>
             <td>Fecha</td>
             <td id="tr_fh_aprueba"></td>
            </tr>
            <tr>
             <td>Notas</td>
             <td id="tr_nota_aprueba"></td>
            </tr>
            <tr>
             <td colspan="2" class="alert-primary"><b>LEGALIZACIÓN</b></td>
            </tr>
            <tr>
             <td>Fecha</td>
             <td id="tr_fh_legaliza"></td>
            </tr>
            <tr>
             <td>Notas</td>
             <td id="tr_nota_legaliza"></td>
            </tr>
            <tr>
             <td>Documento</td>
             <td id="tr_doc_legaliza"></td>
            </tr>
            <tr>
             <td colspan="2" class="alert-danger"><b>RECHAZO</b></td>
            </tr>
            <tr>
             <td>Fecha</td>
             <td id="tr_fh_rechaza"></td>
            </tr>
            <tr>
             <td>Notas</td>
             <td id="tr_nota_rechaza"></td>
            </tr>
          </tbody>
        </table>	
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>     
</body>
</html>