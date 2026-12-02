<?php 
 /*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>
<html>
<head> 

<title>Creación de medicos</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/blitzer/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >

<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/daterangepicker/daterangepicker.css">
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css">

<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script>
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../resources/moment/moment.min.js"></script>
<script type="text/javascript" src="../resources/daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../resources/inputmask/min/jquery.inputmask.bundle.min.js"></script>
<script type="text/javascript" src="../controllers/CreacionMedico.js?<?php  echo(rand()); ?>"></script>  


<style>

	.loading_cliente{
		background: url('../resources/icons/Spinner-1s-200px.gif');
		background-repeat: no-repeat;
		background-size: 30px 30px;
		background-position: left;
		padding-left: 32px;
	}
	.table_laf_select{
		background-color: #EBCCD1;
	}
	.datos tbody tr td{
		font-size: 0.6em;
		padding: 1px;
	}
	.swal2-popup {
  		font-size: 1.6rem !important;
	}
</style>
<!------------------------------------------------------------------------------------------------------------------>

</head>
<body>

 <input type="hidden" id="Dpto" 		value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
 <input type="hidden" id="CodigoSAP" 	value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
 <input type="hidden" id="UsrLogin" 	value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
 <input type="hidden" id="Ofi" 			value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
 <input type="hidden" id="Rol" 		    value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
 <input type="hidden" id="Nit" 		    value="<?php if(!empty($_SESSION["ses_Nit"] )){ echo $_SESSION["ses_Nit"] ;}?>" readonly>
 <input type="hidden" id="AbrirVentas"  value="<?php if(!empty($_GET["eve"] )){ echo $_GET["eve"] ;}?>" readonly>
 <input type="hidden" id="call_back"    value="<?php if(!empty($_GET["sol_mod"] )){ echo $_GET["sol_mod"] ;}else{ echo 0;} ?>" readonly>
<!-- <input type="text" id="TipoPedido" value="PW" readonly>-->
  <div class="panel with-nav-tabs panel-danger" >
          <div class="panel-heading">
               <ul class="nav nav-tabs">
                   <li class="active"><a href="#dvMedicos" data-toggle="tab">Creación médicos</a></li>
                   <li class=""><a href="#dvListarMedicos" data-toggle="tab">Buscar médicos</a></li>
              </ul>
          </div>
          <div class="panel-body">
              <div class="tab-content">

                <div class="tab-pane active fade in" id="dvMedicos">                                
                <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6">

                         <div class="panel panel-danger">
                         <div class="panel-heading">DATO MAESTRO</div>  
                         <input type="hidden" readonly id="id_medico" value="0">                                          
                         <table class="form " width="100%">
                            <thead>
                            </thead>
                             <tbody>
                                                 <tr>
                                                   <td>Oficina Ventas</td>
                                                   <td><select style="width: 100%"  id="medico_oficina" class="form-control input-sm form-medico"></select></td>
                                                 </tr>

                                                 <tr>
                                                   <td>Identificación/Reg med</td>
                                                   <td>
                                                     <table cellpadding="0" cellspacing="0" width="100%">
                                                     	<tr>
                                                     		<td width="90%"><input type="text" id="medico_identificacion" autocomplete="off" class="form-control input-sm form-medico" onKeyPress="return vnumeros(event)" ></td>
                                                     		<td width="10%"><button class="btn btn-sm btn-success" id="sig" title="Carga el consecutivo interno para medicos"><i class="fa fa-refresh"></i></button></td>
                                                     		<td width="10%"><button class="btn btn-sm btn-warning" title="Edita la identificación" id="BtnEditId" disabled><i class="fa fa-pencil"></i></button></td>
                                                     	</tr>
                                                     </table>
                                                   </td>
                                                 </tr>
                                                   <tr>
                                                   <td>Especialidad</td>
                                                   <td><select style="width: 100%" id="medico_especialidad" class="form-control input-sm form-medico"></select></td>
                                                 </tr>
                                                  <tr>
                                                   <td>Nombres*</td>
                                                   <td><input type="text" id="medico_nombres" autocomplete="off" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                  <tr>
                                                   <td>Teléfono*</td>
                                                   <td><input type="text" id="medico_telefono" autocomplete="off" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                 <tr>
                                                   <td>Email*</td>
                                                   <td><input type="text" id="medico_email" autocomplete="off" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                 <tr>
                                                   <td>Celular</td>
                                                   <td><input type="text" id="medico_celular" autocomplete="off" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                  <tr>
                                                   <td>Departamento</td>
                                                   <td><select style="width: 100%"   id="medico_dpto" class="form-control input-sm form-medico"></select></td>
                                                 </tr>
                                                  <tr>
                                                   <td>Ciudad</td>
                                                   <td><select style="width: 100%"  id="medico_ciudad" class="form-control input-sm form-medico"></select></td>
                                                 </tr>
                                                 <tr>
                                                   <td>Consultorio*</td>
                                                   <td><input type="text" autocomplete="off" id="medico_consultorio" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                  <tr>
                                                   <td>Dirección*</td>
                                                   <td><input type="text" autocomplete="off" id="medico_direccion" class="form-control input-sm form-medico" ></td>
                                                 </tr>

                                              
                                                 <tr>
                                                   <td>Fecha de Nacimiento</td>
                                                   <td><input type="text" data-inputmask-alias="datetime" data-inputmask-inputformat="dd/mm/yyyy" data-mask id="medico_fnace" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                 <tr>
                                                   <td>Secretaria</td>
                                                   <td><input type="text" autocomplete="off" id="medico_secretaria" class="form-control input-sm form-medico" ></td>
                                                 </tr>
                                                 <tr>
                                                 	<td>Email</td>
                                                 	<td><input type="text" autocomplete="off" id="medico_secretaria_email" class="form-control input-sm form-medico" ></td>
                                                 </tr>

                                                 <tr>
                                                   <td colspan="2">
                                                    <button class="btn btn-success btn-sm form-medico" id="GuardarMedico">
                                                        <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar
                                                    </button>
                                                        <button class="btn btn-light btn-sm form-medico" id="NuevoMedico">
                                                        <span class="fa fa-file" aria-hidden="true"></span> Nuevo
                                                    </button>
                                                    
                                                   </td>
                                                 </tr>
                                                </tbody>
                                              </table>
                                            </div>
                                         </div>
                                         <div class="col-lg-6">
                                            <div class="panel panel-danger">
                                            <div class="panel-heading">GEOLOCALIZACIÓN</div>
                                              <table width="100%" class="form">
                                                <tr>
                                                 <td>Latitud</td>
                                                 <td><input type="text" id="lat" class="form-control input-sm" readonly></td>
                                                </tr>
                                                <tr>
                                                 <td>Longitud</td>
                                                 <td><input type="text" id="lng" class="form-control input-sm" readonly></td>
                                                </tr>
                                                <tr>
                                                 <td>Service Status</td>
                                                 <td><input type="text" id="txt" class="form-control input-sm" readonly></td>
                                                </tr>
                                                <tr>
                                                 <td colspan="2">
                                                    <button class="btn btn-warning btn-sm" onClick="ServiceStatus();">
                                                        <span class="glyphicon glyphicon-flash" aria-hidden="true"></span> Coordenadas
                                                    </button>
                                                    <button type="button" class="btn btn-success btn-sm" aria-label="Left Align" title="Ubicar Marcador" onClick="UbicarMarcador()"> 
                                                      <span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span> Ubicar
                                                   </button>
                                                 </td>
                                                </tr>
                                               <tr>                
                                                <td colspan="2"><div id="map_canvas"></div></td>
                                               </tr>
                                             </table> 
                                            </div>
                                         </div>
                                     </div>
                                 </div>
                                
                                
                              </div>
                                <div class="tab-pane fade" id="dvListarMedicos">
                                   
                                   <table class=" " cellpadding="2" cellspacing="3" width="100%">
                                   		<tr>
                                   			<td>Buscar</td> 
                                   			<td><input type="search" id="filtro_medicos" class="form-control " placeholder="Nit/Nombre/Epecializacion" ></td>
                                   			<td><button class="btn btn-success" id="Buscar_medicos">
                                   				<span class="fa fa-list" aria-hidden="true"></span>Listar todos
                                   			</button></td>
                                   		</tr>
                                   </table>
                                   <br>
                                   		
                                   	<div id="result_medios"></div>
                                   
                                </div>  
                                
                                
                              </div>
                            </div>
                      </div>
      
 <div class="modal fade" 
id="ModalEditId" 
tabindex="-1" 
role="dialog"  
data-keyboard="false"
data-backdrop="static"
href="#"
 >
  <div class="modal-dialog" style="color: " role="dialog">
    <div class="modal-content">
      <div class="modal-header text-center">
      </div>
      <div class="modal-body">

		  	 <div class="row form">
		   		<div class="col-2" > Identificación Médico</div>
		   		<div class="col-10" > <input type="text" class="form-control" id="edit_identificacion" value="0"></div>
		     </div>

      </div>
      <div class="modal-footer">
          <button class="btn btn-default " id="ActId">Actualizar</button>
      </div>
    </div>
  </div>
</div>


</body>
</html>
