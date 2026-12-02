<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 session_start();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="../../resources/fontawesome-free-6.1.2-web/css/all.css" rel="stylesheet">
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script src="../../resources/fontawesome-free-6.1.2-web/js/all.js"></script>
<script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../controllers/calidad/RegistroActas.js?<?php  echo(rand()); ?>"></script>
<title>Documentos Legales</title>
</head>

<body>
<input type="hidden" id="org"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="oficina"     value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden" readonly id="IdRol" value="<?php echo $_SESSION["ses_RolesId"]; ?>" />
<input type="hidden" readonly id="CambioSrc" value="0" />
<input type="hidden" readonly id="TxtSrc" value="" />
<input type="hidden" readonly id="CambioSrc2" value="0" />
<input type="hidden" readonly id="TxtSrc2" value="" />
<input type="hidden" readonly id="IdAct" value="0" />
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;11402 - REGISTRO DE ACTAS</div>	
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#Tab1" data-toggle="tab">Actas</a></li>
            <li><a href="#Tab2" data-toggle="tab">Creación/Modificación</a></li>       
        </ul>
    </div>
    <div class="panel-body">
                  <div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
                      <div class="modal-dialog modal-lg">
                        <!-- Modal content-->
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">VISUALIZACION DE DOCUMENTO</h4>
                          </div>
                          <div class="modal-body" id="ContenidoPDF">              
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                          </div>
                        </div>
                      </div>
                    </div>
        <div class="tab-content">
          <div class="tab-pane fade in active" id="Tab1">
			  
				<table class="form" width="100%">
					<tr>
						<td>
							<label for="anios">AÑO :</label>
							<select id="anios" class="form-control"></select>
						</td>
						<td>
							<label for="oficinaFiltros">OFICINA :</label>
							<select id="oficinaFiltros" class="form-control"></select>
						</td>
						<td>
							<label for="TipoFiltros">TIPO :</label>
							<select id="TipoFiltros" class="form-control"></select>
						</td>
					</tr>
					<tr>
						<td colspan="3">
							<label for="txtFiltro">FILTRO :</label>
							<input type="text" class="form-control" placeholder="Filtro general..." id="txtFiltro">
						</td>
					</tr>	
				</table> 
			 
            <div id="ListadoActas"></div>
          </div>
          <div class="tab-pane fade in" id="Tab2">
             <table width="100%" align="center" class="form" id="Form">
                <thead>
                   <tr>
                     <th colspan="3">REGISTRO DE ACTAS</th>
                   </tr>
                </thead>
                <tbody>
        
                   <tr>
                     <td align="left">Oficina</td>
                    <td colspan="2" align="left">
                      <select id="SlcOficinaP" class="form-control"  style="width:100%" ></select>
                     </td>
                   </tr>
                   <tr>
                      <td>Tipo</td>
                      <td><select name="SlcTipos" class="form-control" id="SlcTipos"> </select></td>
                      <td><button class="btn btn-warning" id="BtnCrear">Crear</button></td>
                   </tr>
                   <tr>
                     <td>Titulo Actas<br></td>
                     <td colspan="2"><input type="text" id="TxtTitulo" class="form-control" onKeyPress="return exclusion(event)"/></td>
                   </tr>
                   <tr>
                     <td align="left">Archivo</td>
                     <td colspan="2" align="left"><span id="des_archivo"></span>
                      <input id="Farchivo" class="form-control" type="file"/>
                     </td>
                   </tr>
                   <tr>
                     <td align="left">Anexos</td>
                     <td colspan="2" align="left"><span id="des_archivo2"></span>
                      <input id="Farchivo2" type="file" class="form-control" />
                     </td>
                   </tr>
                   <tr>
                    <td colspan="3">
                     <hr>
                    </td>
                   </tr>
                   <tr id="TrListUserRol" style="display:none">
                      <td colspan="3">
                      <span>Ultimos </span>
                         <div id="ListUserRol" class="ListUser"></div>
                      </td>
                   </tr>
                   <tr>
                      <td colspan="3"></td>
                   </tr>
                   <tr>
                     <td colspan="3" align="center" valign="bottom">
                     <button class="btn btn-default" id="btnNuevo" ><span>Nuevo</span></button>
                     <button class="btn btn-success" id="btnGuardar" ><span id="SpanButtonText">Guardar</span></button> 
                     <button class="btn btn-danger" id="btnEliminar"
							 
							 style="<?php
							    if($_SESSION["ses_RolesId"]!=1  && $_SESSION["ses_RolesId"]!=39){
									echo "display:none";
								}
							 ?>"
							 ><span>Eliminar</span></button>
                     <button class="btn btn-info" id="btnBuscar" ><span>Buscar</span></button> </td>
                   </tr>
                </tbody>
              </table>
              
              <div id="DivCrearActa" style="display:none" >              
                  <table width="100%" class="form" align="center" >
                    <thead>
                      <tr>
                       <th colspan="2">Creación de tipos de actas </th>
                      </tr> 
                    </thead>
                   <tr>
                     <td>Título</td>
                     <td><input type="text" id="TxtTitulotpActa" class="form-control"   /></td>
                   </tr>
                   <tr>
                      <td>Descripción</td>
                      <td >
                        <textarea id="descripcion" cols="24" onKeyPress="return exclusion(event)" role="5" class="notas">
                        </textarea>
                      </td>
                   </tr>
                   <tr>
                     <td colspan="2">
                       <button class="btn btn-default" id="btnNewTpActa" ><span>Nuevo</span></button>
                       <button class="btn btn-success" id="btnSavetpActa" ><span id="SpanButtonText">Guardar</span></button>
                       <button class="btn btn-default" id="atras">
                        <span class="glyphicon glyphicon-step-backward" aria-hidden="true"></span> Atras
                       </button>                     
                     </td>
                    </tr>
                </table>
            </div>
            <div id="DivBusqueda"  style="background-color:#ffffff;display:none" >
                 <table class="form" width="100%">                    
                      <tbody>
                          <tr>
                            <td>Fecha Inicial</td>
                            <td><input type="text" readonly id="fecha_ini" class="form-control" size="10" /></td>
                          </tr>
                          <tr>
                            <td>Fecha Final</td>
                            <td><input type="text" readonly id="fecha_fin" class="form-control" size="10" /></td>
                          </tr>
                          <tr>  
                            <td colspan="2">
                            <button class="btn btn-success" id="BtnListar" >Buscar</button>
                            <button class="btn btn-default" id="Atras" >
                              <span class="glyphicon glyphicon-step-backward" aria-hidden="true"></span> Atras
                            </button>
                            </td>
                         </tr>
                      </tbody>                    
                </table>
                 <hr>
                 <div id="Result"></div>
                 
              </div>
          </div>
        </div>
     </div>   
</div>
</body>
</html>