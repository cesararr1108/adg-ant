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
<script type="text/javascript" src="../../controllers/calidad/DocumentosLegales.js?<?php  echo(rand()); ?>"></script>
<title>Documentos Legales</title>
</head>

<body >
<input type="hidden"  id="org" value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden"  id="oficina" value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden"  id="IdDoc"  readonly />
<input type="hidden"  id="IdRol" value="<?php echo $_SESSION["ses_RolesId"]; ?>" readonly />
<input type="hidden" readonly id="CambioSrc" value="0" />
<input type="hidden" readonly id="TxtSrc" value="" />
<input type="hidden" readonly id="IdDoc" value="0" />
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#Tab1" data-toggle="tab">Documentos legales</a></li>
            <li><a href="#Tab2" data-toggle="tab">Gestión</a></li> 
            <li><a href="#Tab3" data-toggle="tab">Obsoletos</a></li>        
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
          <div class="tab-pane fade in active" id="Tab1">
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
            <div id="ListdoDocLegales"></div>
          </div>
          <div class="tab-pane fade in" id="Tab2">
            <table align="center" class="form" id="Form" width="100%">
                <thead>
                   <tr>
                     <th colspan="2">DOCUMENTOS LEGALES</th>
                   </tr>
                </thead>
                <tbody>
                   <tr>
                     <td align="left">Oficina</td>
                     <td align="left"><select id="SlcOficinaP" class="form-control" ></select>
                     </td>
                   </tr>
                   <tr>
                      <td align="left">Tipo</td>
                      <td align="left">
                      <select id="SlcTipo" class="form-control">
                         <option value="0">-Seleccione-</option>
                         <option value="1">Ley</option>
                         <option value="2">Decreto</option>
                         <option value="3">Resolución</option>
                         <option value="4">Norma</option>
                         <option value="5">Circular</option>
                      </select>
                      </td>
                   </tr>
                   <tr>
                     <td align="left">Nombre del Documento<br></td>
                     <td align="left">
                       <input type="text" id="TxtNombre" class="form-control" onKeyPress="return exclusion(event)" />
                     </td>
                   </tr>
                   <tr style="display:none;">
                     <td align="left">Año de Expedicion</td>
                     <td align="left"><select id="ano" class="form-control"></select></td>
                   </tr>
                   <tr>
                      <td>Numero</td> 
                      <td><input id="TxtNumero" class="form-control"/></td>
                   </tr>
                   <tr>
                     <td align="left">Contenido</td>
                     <td style="text-align:left">
                       <textarea id="Txtcontenido" class="notas" onKeyPress="return exclusion(event)" >
                       </textarea>
                     </td>
                   </tr>
                   <tr>
                     <td align="left">Archivo</td>
                     <td align="left">
                     <span id="des_archivo"></span>
                     <input id="Farchivo" type="file" class="form-control"  /></td>
                   </tr>
                   <tr>
                    <td colspan="2">
                     <hr>
                    </td>
                   </tr>
                   <tr id="TrListUserRol" style="display:none">
                      <td colspan="2">
                      <span>Ultimos </span>
                         <div id="ListUserRol" class="ListUser"></div>
                      </td>
                   </tr>
                   <tr>
                      <td colspan="2"></td>
                   </tr>
                   <tr>
                     <td colspan="2" align="center" valign="bottom">
                     <button class="btn btn-default" id="btnNuevo" ><span>Nuevo</span></button>                     
                     <button class="btn btn-success" id="btnGuardar" ><span id="SpanButtonText">Guardar</span></button> 
                     <button class="btn btn-danger" id="btnEliminar" ><span>Eliminar</span></button>
                     <button class="btn btn-info" id="btnBuscar" ><span>Buscar</span></button> </td>
                   </tr>
                </tbody>
              </table>
              <div id="ModalBusqueda" class="modal fade bd-example-modal-lg" role="dialog">
              <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">BUSQUEDA DE DOCUMENTOS</h4>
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
                            <td><input type="text" size="10" readonly id="fecha_ini" class="form-control" /></td>
                          </tr>
                          <tr>
                            <td>Fecha Final</td>
                            <td><input type="text" size="10" readonly id="fecha_fin" class="form-control" /></td>
                          </tr>
                      </tbody>
                      </table>
                       <hr>
                       <div id="Result"></div>              
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-success" id="BtnListar" >Buscar</button>
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div>
         </div>  
         
         <div class="tab-pane fade in" id="Tab3">
            <table align="center" class="form" id="Form" width="100%">
                <thead>
                   <tr>
                     <th colspan="2">DOCUMENTOS OBSOLETOS</th>
                   </tr>
                </thead>
               
			 </table>
			 <div id="ListdoDocLegales2"></div>
		 </div>  
            
      </div>
    </div>
</div> 
</body>
</html>