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
<script type="text/javascript" src="../../controllers/calidad/MejoramientoContinuo.js?<?php  echo(rand()); ?>"></script>

<style>
.modal-dialog {
  width: 100%;
  height: 100%;
  margin: 0;
  padding-left: 2px;
  padding-right: 2px;
  padding-bottom: 0;
  padding-top: 5px;
}
	
</style>

<title>Mejoramiento continuo</title>
</head>
<body>
<input type="hidden" id="org"      value="<?php echo $_SESSION["ses_NumOrg"]; ?>"      readonly />
<input type="hidden" id="oficina"  value="<?php echo $_SESSION["ses_OfcVentas"]; ?>"   readonly />
<input type="hidden" id="IdRol"    value="<?php echo $_SESSION["ses_RolesId"]; ?>"     readonly />
<input type="hidden" id="Id"       value="0" readonly   />
 <div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#Tab1" data-toggle="tab">Casos NCO <span class="info badge" id="span_2"></span></a></li>
            <li><a href="#Tab2" data-toggle="tab">Creacion/Modificacion</a></li>
            <li><a href="#Tab3" data-toggle="tab">Concluidos <span class="badge" id="span_3"></span></a></li>       
        </ul>
    </div>
    <div class="panel-body">
      <!--Modal analisis de causa-->
        <div id="ModalAnalisis" class="modal fade" style="width:100%" role="dialog">
              <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Modelo de Ishikawa "Espina de Pescado"</h4>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" id="IdAnalisis" value="0" readonly /> 
                    <table class="form" width="100%">
                        <tbody>
                        <tr>
                          <td colspan="2"><b>Medio Ambiente</b><br/>
                              <textarea id="area_medio_h" name="area_medio_h" cols="30" rows="6"></textarea>
                          </td>
                          <td colspan="2"><b>Maquinaria/Equipo</b><br/>
                              <textarea id="area_maquinaria" name="area_maquinaria" cols="30" rows="6"></textarea>
                          </td>
                          <td colspan="2"><b>Metodo</b><br/>
                              <textarea id="area_metodo" cols="30" rows="6"></textarea>
                          </td>
                          <td rowspan="4">EFECTO DE NO CONFORMIDAD MEJORAMIENTO 
                          <div id="nombre_mejoramiento_analisis"></div>
                          </td>
                        </tr>
                        <tr>
                          <td style="border:none; border-bottom: 2px solid #000000;">&nbsp;<br/><br/><br/></td>
                          <td style="border:none; border-bottom: 2px solid #000000; border-left: 2px solid #000000;">&nbsp;</td>
                          <td style="border:none; border-bottom: 2px solid #000000;">&nbsp;<br/></td>
                          <td style="border:none; border-bottom: 2px solid #000000; border-left: 2px solid #000000;">&nbsp;</td>
                          <td style="border:none; border-bottom: 2px solid #000000;">&nbsp;</td>
                          <td style="border:none; border-bottom: 2px solid #000000; border-left: 2px solid #000000;">&nbsp;</td>
                        </tr>
                        <tr>
                          <td>&nbsp;<br/><br/><br/></td>
                          <td style="border:none; border-left: 2px solid #000000;">&nbsp;</td>
                          <td>&nbsp;</td>
                          <td style="border:none; border-left: 2px solid #000000;">&nbsp;</td>
                          <td>&nbsp;</td>
                          <td style="border:none; border-left: 2px solid #000000;">&nbsp;</td>
                        </tr>
                        <tr>
                          <td colspan="2"><b>Medicion</b><br/><textarea id="area_medicion" cols="30" rows="6"></textarea></td>
                          <td colspan="2"><b>Mano de Obra</b><br/><textarea id="area_mano_obra" cols="30" rows="6"></textarea></td>
                          <td colspan="2"><b>Materiales</b><br/><textarea id="area_materiales" cols="30" rows="6"></textarea></td>
                         </tr>  
                         <tr>
                          <th colspan="7">Conclusiones </th>
                         </tr>
                         <tr>
                          <td  colspan="7">
                            <div id="conclusiones" style="max-height:200px; overflow:auto"></div>
                          </td>
                         </tr>
                        </tbody>	
                        </table>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-success" id="GuardarAnalisis">Guardar</button>
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div>
        <!--Modal Acciones de causa-->
         <div id="ModalAcciones" class="modal fade bd-example-modal-lg" role="dialog">
            <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Acciones NCO</h4>
              </div>
              <div class="modal-body">
                <input type="hidden" id="IdAcciones" />
               <table class="form" width="100%">
                 <!--<tr>
                    <td >Tipo de acción</td>
                    <td colspan="2"></td>
                 </tr>-->
                 <tr>
                   <td valign="top">
                     <button class="btn btn-default" id="AddCorrepcion">
                     <span class="glyphicon glyphicon-plus"></span>Agregar
                     </button>
                    </td>
                    <td>
                     <div style="max-height:200px; overflow:auto;">
                        <table border="0" id="listado_acciones" width="100%">
                       
                        </table>
                      </div>
                    </td>
                 </tr>
                 <tr>
                   <td colspan="2" >
                    <textarea class="notas" id="NotaCierre"></textarea>
                   </td>
                 </tr>
                 <tr>
                   <td><button class="btn btn-success" id="GuardararAccion">Guardar</button></td>
                 </tr>
               </table>              
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
            </div>
            </div>
         <!------------------------------->
        <div class="tab-content">
         <div class="tab-pane fade in active" id="Tab1">
               <table class="form" width="100%" align="center">
                  <thead>
                      <tr>
                        <th>Oficina</th>
                        <td><select id="SlcOficinaLn" class="form-control"></select></td>
                     </tr>
                  </thead>
            </table>
            <br>
            <div id="Pendientes"></div>
        </div> 
        <div class="tab-pane fade in" id="Tab2">
          <table width="100%" class="form" id="Form">
            <thead>
               <tr>
                 <th colspan="5">MEJORAMIENTO CONTINUO</th>
               </tr>
            </thead>
            <tbody>
               <tr>
                 <td align="left">Oficina</td>
                 <td colspan="4">
                  <select id="SlcOficinaP" class="form-control"></select>
                 </td>
               </tr>
               <tr>
                  <td>Nombre</td>
                  <td colspan="4"><input type="text" id="TxtNombre" class="form-control" onKeyPress="return exclusion(event)"/></td>
                 <!-- <td width="21%" colspan="2" align="left"><button class="btn_general AddG" id="BtnCrear">Crear</button></td>-->
               </tr>
               <tr>
                 <td align="left">Origen</td>
                 <td colspan="4" align="left">
                    <select id="SlcOrigen" class="form-control">
                     <option value="1">ACTIVIDAD DIARIA</option>
                     <option value="2">PQRS</option>
                     <option value="3">AUDITORIA</option>
                    </select>
                 </td>
               </tr>
               <tr>
                 <td align="left">Tipo</td>
                 <td colspan="4" align="left">
                   <select id="SlcTipo" class="form-control">
                        <option value="1">NO CONFORMIDAD MENOR</option>
                        <option value="2">NO CONFORMIDAD MAYOR</option>
                        <option value="3">ACIÓN DE MEJORA</option>
                        <option value="4">OBSERVACION</option>
                   </select>
                 </td>
               </tr>
               <tr>
                 <td align="left">Proceso</td>
                 <td colspan="4" align="left">
                  <select id="SlcCategoria" class="form-control">
                        <option value="1">GESTION TECNOLOGICA</option>
                        <option value="2">GESTION INTEGRADA</option>
                        <option value="3">GESTION HUMANA</option>
                        <option value="4">GESTION COMERCIAL</option>
                        <option value="5">GESTION DE MERCADEO</option>
                        <option value="6">GESTION FINANCIERA</option>
                        <option value="9">GESTION DE COMPRAS</option>
                        <option value="7">GESTION ESTRATEGICA</option>
                        <option value="8">GESTION LOGISTICA</option>
                        <option value="10">GESTION TECNICA</option>
                        
                        
   
                        
                        
                        <?php
                          if($_SESSION["ses_NumOrg"]=='2000'){
						    echo '<option value="10">GESTION TECNICA</option>';
						  }
						?>
                  </select>
                 </td>
               </tr>
               <tr>
                 <td>Requisito </td>
                 <td colspan="4">
                  <input id="TxtRqInclu" class="form-control" type="text"  onKeyPress="return exclusion(event)"/>
                 <br></td>
               </tr>
               <tr>
                 <td>Doc. Refrencia</td>
                 <td colspan="4" align="left"><i><input id="TxtDocRef" class="form-control" type="text"  onKeyPress="return exclusion(event)"/>Cod documento y numeral. Ej: L-PR-001 Numeral 7</i></td>
               </tr>
               <tr>
                 <td align="left">Descripción</td>
                 <td colspan="4" align="left"><textarea id="TxtDesc" class="notas" cols="40" rows="2" onKeyPress="return exclusion(event)" ></textarea></td>
               </tr>
               <tr style="display:none">
                 <td>Estado</td>
                 <td colspan="4" align="left">
                     <select disabled id="SlcEstado" class="form-control">
                          <option value="PE" selected>PENDIENTE</option>
                          <option value="PR">EN PROCESO</option>
                          <option value="CO">CONCLUIDO</option>
                          <option value="RE">RECHAZADA</option>
                     </select>
                 </td>
               </tr>
               <tr>
                <td colspan="5">
                 <hr>
                </td>
               </tr>             
               <tr>
                  <td colspan="5"></td>
               </tr>
               <tr>
                 <td colspan="5" align="center" valign="bottom">
                 <button class="btn btn-default" id="btnNuevo" ><span>Nuevo</span></button>
                 <button class="btn btn-success" id="btnGuardar" ><span id="SpanButtonText">Guardar</span></button> 
                 <button class="btn btn-danger" id="btnEliminar" ><span>Eliminar</span></button>
                 <button class="btn btn-info" id="btnBuscar" ><span>Buscar</span></button> 
                </td>
               </tr>
            </tbody>
          </table> 
          <div id="DivBusqueda"  style="background-color:#ffffff;display:none" >
             <table class="form" width="100%">                
                  <tbody>
                      <tr>
                        <td>Oficina</td>
                        <td><select id="Slcoficina" class="form-control"></select></td>
                       </tr>
                       <tr>                      
                        <td>Fecha Inicial</td>
                        <td><input type="text" readonly id="fecha_ini" class="form-control" /></td>
                       </tr>
                       <tr>
                        <td>Fecha Final</td>
                        <td><input type="text" readonly id="fecha_fin" class="form-control" /></td>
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
        <div class="tab-pane fade in" id="Tab3">
         

          <!-- <table class="form" width="100%">
                  <tbody>
                    <tr>
                        <td>Oficina</td>
                        <td><select id="SlcOficinah" class="form-control"></select></td>
                    </tr>
                    <tr>
                        <td>Fecha Inicial</td>
                        <td><input type="text" readonly id="fecha_inih" class="form-control"  size="9"/></td>
                    </tr>
                    <tr>  
                        <td>Fecha Final</td>
                        <td><input type="text" readonly id="fecha_finh" class="form-control" size="9" /></td>
                    </tr>
                    <tr>
                        <td>Tipo</td>
                        <td>                   
                        <select id="SlcTipoh" class="form-control">
                            <option value="1">NO CONFORMIDAD MENOR</option>
                            <option value="2">NO CONFORMIDAD MAYOR</option>
                            <option value="3">ACIÓN DE MEJORA</option>
                            <option value="4">OBSERVACION</option>
                        </select>
                        </td>
                    </tr>
                    <tr>  
                        <td>Origen</td>
                        <td>
                         <select id="SlcOrigenh" class="form-control">
                             <option value="1">ACTIVIDAD DIARIA</option>
                             <option value="2">PQRS</option>
                             <option value="3">AUDITORIA</option>
                         </select>
                        </td>
                    </tr>
                    <tr>
                      <td colspan="2">
                        <button class="btn btn-success" id="BtnListarh" >Buscar</button>
                      </td>
                    </tr>
                  </tbody>                
            </table>
            <hr>-->
            <div id="Concluidos"></div>
            
          
<!--<div id="DivAnalisis"  style="display:none">
   
</div>
-->
<!--<div id="DivAcciones" style="display:none" >
   
   
</div>-->
        </div>
      </div>
    </div>
  </div>
</body>
</html>