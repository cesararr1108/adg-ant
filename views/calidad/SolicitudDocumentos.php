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
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../controllers/calidad/SolicitudDocumentos.js?<?php  echo(rand()); ?>"></script>
<title>Solicitud de Documentos</title>
</head>
<body >
<input type="hidden" id="org"           value="<?php echo $_SESSION["ses_NumOrg"]; ?>"     readonly />
<input type="hidden" id="oficina"       value="<?php echo $_SESSION["ses_OfcVentas"]; ?>"  readonly />
<input type="hidden" id="Idusu"         value="<?php echo $_SESSION["ses_Id"]; ?>"         readonly  />
<input type="hidden" id="IdRol"         value="<?php echo $_SESSION["ses_RolesId"]; ?>"    readonly  />
<input type="hidden" id="Id"            value="0" readonly />
<input type="hidden" id="doc_fhvigente" value="" readonly />
<input type="hidden" id="doc_ref" readonly value="0" />
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#Tab1" data-toggle="tab">Solicitudes Pendientes</a></li>
            <li><a href="#Tab2" data-toggle="tab">Creación/Modificación</a></li>
            <li><a href="#Tab4" data-toggle="tab">Marcar Obsoleto</a></li>
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
          <div class="tab-pane fade in active" id="Tab1">
             <div class="" id="Pendientes"> </div>
         </div>
         <div class="tab-pane fade in" id="Tab2">
          <table class="form" id="Form" width="100%">
              <thead>
                   <tr>
                     <th colspan="7">Solicitud de documentos</th>
                   </tr>
                </thead>
                <tbody>
                   <tr>
                      <td>Oficina</td>
                      <td colspan="6"><select name="SlcOficinaP" class="form-control" id="SlcOficinaP"></select></td>
                   </tr>
                   <tr id="tr_grupo" >
                       <td>Grupos</td>
                       <td colspan="6"><select name="grupos" class="form-control" id="grupos"></select></td>
                   </tr>
                   <tr>
                     <td align="left">Documento</td>
                     <td>
                       <select class="form-control" id="accion" >
                         <option value="N">NUEVO</option>
                         <option value="M">MODIFICAR</option>
                       </select>
                     </td>
                     <td>
                        <select class="form-control op_accion" id="tipo_doc"  >
                           <option value='V' title="GESTION COMERCIAL" >V:GESTION COMERCIAL</option>
                           <option value='C' title="GESTION DE COMPRAS">C:GESTION DE COMPRAS</option>
                           <option value='Q' title="GESTION INTEGRADA">Q:GESTION INTEGRADA</option>
                           <option value='M' title="GESTION DE MERCADEO">M:GESTION DE MERCADEO</option>
                           <option value='E' title="GESTION ESTRATEGICA">E:GESTION ESTRATEGICA</option>
                           <option value='F' title="GESTION FINANCIERA">F:GESTION FINANCIERA</option>
                           <option value='H' title="GESTION HUMANA">H:GESTION HUMANA</option>
                           <option value='L' title="GESTION LOGISTICA">L:GESTION LOGISTICA</option>
                           <option value='T' title="GESTION TECNOLOGICA">T:GESTION TECNOLOGICA</option>
                           <option value='D' title="GESTION TECNICA">D:GESTION TECNICA</option>
                         </select>
                     </td>
                     <td>
                     <select  class="form-control op_accion" id="tipo_doc2"   >
                        <option value="FR" title="FORMATO" >FR:FORMATO</option>
                        <option value="PR" title="PROCESO">PR:PROCESO</option>
                        <option value="IN" title="INSTRUCTIVO" >IN:INSTRUCTIVO</option>
                        <option value="MA" title="MANUAL">MA:MANUAL</option>
                        <option value="AN" title="ANEXO">AN:ANEXO</option>
                        <option value="DE" title="DOCUMENTO EXTERNO">DE:DOCUMENTO EXTERNO</option>
                        <option value="IF" title="INFORMES">IF:INFORMES</option>
                     </select></td>
                     <td>
                       <input id="n_doc" class="form-control op_accion" size="3" maxlength="4" value="" onKeyPress="return vnumeros(event)" disabled />
                     </td>
                     <td>
                       <input id="doc_id_ref" class="form-control" placeholder="ID Doc" readonly style="width:80px;" />
                     </td>
                     <td>
                       <button class="btn btn-default" id="OpenSearh" style="display:none">
                         <span class="glyphicon glyphicon-search"></span> Buscar
                       </button>
                     </td>
                   </tr>
                   <tr>
                     <td>Nombre</td>
                     <td colspan="6">
                     <input type="text" id="TxtNombre" class="form-control"/>
                     </td>
                   </tr>
                   <tr id="tr_archivo" style="display:none">
                     <td align="left">Adjuntar Archivo</td>
                      <td colspan="6" align="left" >
                          <span id="des_archivo"></span><input id="Farchivo" type="file" class="form-control"   />
                      </td>
                   </tr>
                   <tr id="tr_archivo2" style="display:none">
                     <td align="left">Adjuntar Original</td>
                      <td colspan="6" align="left" >
                          <span id="des_archivo2"></span><input id="Farchivo2" type="file" class="form-control"   />
                      </td>
                   </tr>
                   <tr>
                     <td colspan="7" align="center" valign="bottom">
                     <button class="btn btn-default" id="btnNuevo" ><span>Nuevo</span></button>
                     <button class="btn btn-success" id="btnGuardar" ><span id="SpanButtonText">Guardar</span></button>
                     <button class="btn btn-danger" id="btnEliminar" ><span>Eliminar</span></button>
                     </td>
                   </tr>
                </tbody>
              </table>
               <div id="ModalBuscar" class="modal fade bd-example-modal-lg" role="dialog">
                      <div class="modal-dialog modal-lg">
                        <!-- Modal content-->
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">BÚSQUEDA DE DOCUMENTO</h4>
                          </div>
                          <div class="modal-body"> 
                             <table class="form" width="100%"> 
                                  <tbody>
                                      <tr>
                                        <td>Oficina</td>
                                        <td><select id="Slcoficina" class="form-control"></select></td>
                                      </tr>
                                      <tr>
                                        <td>Fecha Inicial</td>
                                        <td><input type="text" readonly id="fecha_ini" class="form-control" size="8" /></td>
                                      </tr>
                                      <tr>  
                                        <td>Fecha Final</td>
                                        <td><input type="text" readonly id="fecha_fin" class="form-control" size="8" /></td>
                                      </tr>  
                                  </tbody>
                                
                            </table>
                             <hr>
                             <div id="Result"></div>             
                          </div>
                          <div class="modal-footer">
                            <button class="btn btn-default" id="BtnListar" >Buscar</button>
                            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                          </div>
                        </div>
                      </div>
                    </div>
        </div>
        <div class="tab-pane fade in" id="Tab3">
          <div id="Rechazadas"></div>
        </div>
        <div class="tab-pane fade in" id="Tab4">
          <table class="form" width="100%">
            <thead>
              <tr><th colspan="4">Marcar Documento como Obsoleto</th></tr>
            </thead>
            <tbody>
              <tr>
                <td>Organización</td>
                <td colspan="3"><select id="SlcOrgObsoleto" class="form-control" style="width:200px;">
                  <option value="1000">1000 - MULTIDROGAS</option>
                  <option value="2000">2000 - ROMA</option>
                </select></td>
              </tr>
              <tr>
                <td>Código Formato</td>
                <td><input type="text" id="TxtCodigoObsoleto" class="form-control" placeholder="Ej: V-FR-001" style="width:180px;" /></td>
                <td><button class="btn btn-default" id="BtnBuscarObsoleto"><span class="glyphicon glyphicon-search"></span> Buscar</button></td>
                <td></td>
              </tr>
              <tr>
                <td>Motivo Obsolescencia</td>
                <td colspan="3"><input type="text" id="TxtMotivoObsoleto" class="form-control" placeholder="Opcional: razón por la que se marca obsoleto" maxlength="500" /></td>
              </tr>
            </tbody>
          </table>
          <hr/>
          <div id="ResultObsoleto"></div>
        </div>
       </div>
     </div>
  </div>
</div>
</body>
</html>