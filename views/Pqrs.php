<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>PQRS</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/Pqrs.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="cod_sap"      value="<?php if(!empty($_SESSION["ses_CodSap"])){echo $_SESSION["ses_CodSap"]; }else{ echo "0";} ?>" readonly disabled/>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])){echo $_SESSION["ses_NumOrg"];} ?>"  readonly disabled/>
<input type="hidden" id="Dpto"         value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>"    readonly disabled>
<input type="hidden" id="IdUser"       value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"]; }?>"        readonly disabled/>
<div class="panel with-nav-tabs panel-info">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
      <li class="active"><a href="#dvSolicitud" data-toggle="tab" id="btnSolicitud">Solicitud</a></li>
      <li><a href="#dvHistorial" data-toggle="tab" id="btnHistorial">Historial</a></li>
      <li><a href="#dvResumen" data-toggle="tab" id="btnResumen">Resumen</a></li>
    </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div id="dvSolicitud" class="tab-pane fade in active">
        <div class="row">
          <div class="col-lg-6">
            <div class="panel panel-info">
              <div class="panel-heading">DATOS DE CLIENTE</div>
              <table class="form" align="center" width="100%">
                <tbody>
                  <tr>
                    <td>Organización</td>
                    <td><select id="Slc_Organizacion" class="form-control">
                      </select></td>
                  </tr>
                  <tr>
                    <td>Oficina (Bodega)</td>
                    <td><select id="slc_oficina" class="form-control">
                      </select></td>
                  </tr>
                  <tr>
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Cliente</td>
                    <td><input type="text"  class="form-control" id="TxtCliente" placeholder="Búsqueda código, nit, nombres, razón comercial"></td>
                  </tr>
                  <tr>
                    <td>Codigo Cliente</td>
                    <td><input type="text"  class="form-control" id="TxtCodigo" readonly></td>
                  </tr>
                  <tr>
                    <td>Vendedor</td>
                    <td><input type="text" readonly class="form-control" id="TxtVendedor" size="40"></td>
                  </tr>
                  <tr>
                    <td colspan="2" align="center"><button class="btn btn-info" onClick="VerPolitica()"> <span class="glyphicon glyphicon-folder-open"> </span>&nbsp;&nbsp;CONSULTE AQUI LA POLÍTICA DE DE DEVOLUCIÓN </button></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="panel panel-info">
              <div class="panel-heading">DATOS DE PQRSF</div>
              <table class="form" align="center" width="100%">
                <tbody>
                  <tr>
                    <td>Tipo</td>
                    <td><select id="slc_tipo" class="form-control" disabled>
                        <option value="1">Petición</option>
                        <option value="2">Queja</option>
                        <option value="3">Reclamo</option>
                        <option value="4">Sugerencia</option>
                        <option value="5">Felicitaciones</option>
                      </select></td>
                  </tr>
                  <tr>
                    <td>Novedad</td>
                    <td><select id="slc_causal" class="form-control" disabled>
                      </select></td>
                  </tr>
                  <tr>
                    <td>Área</td>
                    <td><select id="slc_area" class="form-control">
                      </select></td>
                  </tr>
                  <tr id="trFact">
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Número Factura</td>
                    <td><input type="text" id="NumFactura" placeholder="Numero factura" maxlength="10" class="form-control" onKeyPress="return vnumeros_guion(event)"></td>
                  </tr>
                  <tr>
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Telefono</td>
                    <td><input disabled type="text" class="form-control" id="Txttelefono" maxlengtd="20" placeholder="Teléfono" onKeyPress="return vnumeros_guion(event)"></td>
                  </tr>
                  <tr>
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Email</td>
                    <td><input disabled type="email" class="form-control" id="TxtEmail"  maxlengtd="150"  placeholder="Email" size="40"></td>
                  </tr>
                  <tr>
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Asunto</td>
                    <td><input disabled type="text" class="form-control" id="Txtasunto" maxlengtd="255" placeholder="Asunto" size="40"></td>
                  </tr>
                  <tr>
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Causal</td>
                    <td><textarea  disabled type="text" cols="60" rows="5"  class="notas" id="TxtMensaje"  maxlengtd="3000"></textarea></td>
                  </tr>
                  <tr>
                    <td>Adjunto I</td>
                    <td><div class="input-group input-group-sm"> <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>
                        <input type="file" readonly disabled class="form-control" id="adjunto1" onchange="return fileValidation('adjunto1')">
                      </div></td>
                  </tr>
                  <tr>
                    <td>Adjunto II</td>
                    <td><div class="input-group input-group-sm"> <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>
                        <input type="file" readonly disabled class="form-control" id="adjunto2" onchange="return fileValidation('adjunto2')">
                      </div></td>
                  </tr>
                  <tr>
                    <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> CAPTCHA</td>
                    <td><div class="input-group input-group-sm"> <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-refresh" onClick="CargarCaptcha()" ></i></span>
                        <canvas id="capatcha"  style="width:100%;  border: 1px solid #ccc; float:left; " height="43"></canvas>
                      </div>
                      <br>
                      <div class="input-group input-group-sm"> <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-pencil"></i></span>
                        <input type="text" name="contra" id="valorCapt" class="form-control" placeholder="Escribe el texto de la imagen" disabled required>
                      </div></td>
                  </tr>
                  <tr>
                    <td colspan="2"><button class="btn btn-primary" id="btn_enviar" >Enviar</button>
                      <button class="btn btn-default" id="btn_limpiar" onClick="Limpiar()">Nuevo</button></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div id="dvHistorial" class="tab-pane fade in">
        <table class="form" width="100%">
          <tbody>
            <tr>
              <td>Oficina</td>
              <td><select id="slc_oficina_filtro" class="form-control" onchage="ListarPqrs()">
                </select></td>
              <td>Fecha Inicial</td>
              <td><input type="text" id="fhIni" class="form-control" ></td>
              <td>Fecha Final</td>
              <td><input type="text" id="fhFin" class="form-control" ></td>
              <td>Área</td>
              <td><select id="slc_area_historial" class="form-control">
                </select></td>
              <td>Tipos</td>
              <td><select id="slc_tipo_historial" class="form-control">
                  <option value="0">Todas</option>
                  <option value="1">Petición</option>
                  <option value="2">Queja</option>
                  <option value="3">Reclamo</option>
                  <option value="4">Sugerencia</option>
                </select></td>
            </tr>
            <tr>
              <td>Filtro</td>
              <td colspan="9"><input type="text" id="txtFiltro" size="60" class="form-control" ></td>
            </tr>
          </tbody>
        </table>
        <div id="historial"></div>
        <div id="dvResolver" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg"> 
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">SOLUCIONAR PQRS</h4>
              </div>
              <div class="modal-body" id="dvResult">
                <input type="hidden" id="trEstado" value="">
                <input type="hidden" id="trOficina" value="">
                <input type="hidden" id="trTipo" value="">
                <input type="hidden" id="trEmail" value="">
                <input type="hidden" id="trTelefono" value="">
                <input type="hidden" id="trCausal" value="">
                <input type="hidden" id="trNfactura" value="">
                <input type="hidden" id="trVendedor" value="">
                <table class="form" width="100%">
                  <tr>
                    <td colspan="2"><div class="card">
                        <div class="row">
                          <div class="col-md-8">
                            <label for="btn_list_ofc">CAMBIAR CEDI</label>
                            <select id="btn_list_ofc" class="form-control">
                            </select>
                          </div>
                          <div class="col-md-4">
                            <label for=""></label>
                            <BR>
                            <div class="btn-group">
                              <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" id="btn_list_action"><i class="glyphicon glyphicon-repeat"></i> &nbsp; Transferir a <span class="caret"></span> </button>
                              <ul class="dropdown-menu" id="btn_list">
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                      <hr></td>
                  </tr>
                  <tr>
                    <td>#Ticket</td>
                    <td id="trTicket"></td>
                  </tr>
                  <tr>
                    <td>Cliente</td>
                    <td id="trCliente"></td>
                  </tr>
                  <tr>
                    <td>Asunto</td>
                    <td id="trAsunto"></td>
                  </tr>
                  <tr>
                    <td>Mensaje</td>
                    <td id="trMensaje"></td>
                  </tr>
                  <tr>
                    <td>Factura</td>
                    <td id="trNfac"></td>
                  </tr>
                  <tr id="trFechaFin">
                    <td>Fecha Fin</td>
                    <td id="FechaFin"></td>
                  </tr>
                  <tr id="trUsrFin">
                    <td>Usuario Fin</td>
                    <td id="UsuarioFin"></td>
                  </tr>
                  <tr>
                    <td>Respuesta</td>
                    <td><textarea  type="text" cols="40" rows="10"  class="notas" id="TxtRespuesta" maxlengtd="3000"></textarea></td>
                  </tr>
                  <tr>
                    <td>Adjunto PDF I</td>
                    <td id="tdDocPDF1"><div class="input-group input-group-sm"> <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>
                        <input type="file"  class="form-control" id="adjunto_rpta1" onchange="return fileValidation('adjunto_rpta1')">
                      </div></td>
                  </tr>
                  <tr>
                    <td>Adjunto PDF II</td>
                    <td id="tdDocPDF2"><div class="input-group input-group-sm"> <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>
                        <input type="file" class="form-control" id="adjunto_rpta2" onchange="return fileValidation('adjunto_rpta2')">
                      </div></td>
                  </tr>
                </table>
              </div>
              <div class="modal-footer">
                <div class="row">
                  <div class="col-xs-2"> </div>
                  <div class="col-xs-4"> </div>
                  <div class="col-xs-6">
                    <button type="button" class="btn btn-warning" onClick="IniciarPqrs();" id="dtnIniciar"><i class="	glyphicon glyphicon-play"></i>&nbsp;Iniciar</button>
                    <button type="button" class="btn btn-success" onClick="ResolverPqrs();" id="dtnGuardar"><i class="glyphicon glyphicon-floppy-disk"></i>&nbsp; Finalizar</button>
                    <button type="button" class="btn btn-dnger" data-dismiss="modal"><i class="	glyphicon glyphicon-remove text-danger"> &nbsp;</i>Cerrar</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="dvResumen" class="tab-pane fade in">
        <table class="form" width="100%">
          <tbody>
            <tr>
              <td>Oficina</td>
              <td><select id="slc_oficina_filtro_resumen" class="form-control"></select></td>
              <td>Fecha Inicial</td>
              <td><input type="text" id="fhIniResumen" class="form-control" ></td>
              <td>Fecha Final</td>
              <td><input type="text" id="fhFinResumen" class="form-control" ></td>
            </tr>
          </tbody>
        </table>
		  <div id="dvResumenList"></div>
      </div>
    </div>
  </div>
</div>
<div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">VISUALIZAR POLÍTICA</h4>
      </div>
      <div class="modal-body" id="ContenidoPDF"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>