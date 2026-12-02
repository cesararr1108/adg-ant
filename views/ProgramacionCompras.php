<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
    require("../models/funciones.php");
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
<title>Programacion Compras</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
<script src="../lib/exportar_html_excel/FileSaver.min.js"></script>	
<script src="../lib/exportar_html_excel/Blob.min.js"></script>
<script src="../lib/exportar_html_excel/xls.core.min.js"></script>
<script src="../lib/exportar_html_excel/dist/js/tableexport.js"></script>
<script type="text/javascript" src="../controllers/ProgramacionCompras.js?<?php  echo(rand()); ?>"></script>
	
<style>
.swal2-popup {
    font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
.modal-lg {
    width: 80%;
}	
</style>
</head>
<body>
 <input type="hidden" id="Organizacion" value="" readonly>
 <div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li id="btn1" class="active"><a href="#dvProgramados" data-toggle="tab">Programados</a></li>
            <li id="btn2"><a href="#dvProgramar" data-toggle="tab">Programar</a></li>   
            <li id="btn3"><a href="#dvReportes" data-toggle="tab">Reportes</a></li>   
            <li id="btn4"><a href="#dvVinculacion" data-toggle="tab">Vinculacion</a></li>   
            <li id="btn5"><a href="#dvRepresentantes" data-toggle="tab">Representantes</a></li>       
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
            <div class="tab-pane fade in active" id="dvProgramados">
             <!--MODAL APLAZAR GESTION--->
             <div id="dvAplazarProg" class="modal fade bd-example-modal-lg" role="dialog">
              <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">APLAZAR GESTION</h4>
                  </div>
                  <div class="modal-body">
                    <!-- Modal Cuerpo-->
                        <table width="100%" border="0" align="center" class="form">
                        <tbody>
                          <tr>
                           <td>Id Prog.</td>
                           <td><input type="text" id="ProgIdAplaza" size="5" class="form-control" readonly></td>
                          </tr>
                          <tr>
                           <td>Grupo Articulo</td>
                           <td id="tdCodProv"></td>
                          </tr>
                          <tr>
                           <td>Nombre Grupo</td>
                           <td id="tdProv"></td>
                          </tr>
                          <tr>
                            <td>Nueva Fecha</td>
                            <td><input type="text" class="form-control" id="NewFecha" size="10" readonly></td>
                          </tr>
                        </tbody>
                      </table>
                   <!-- Modal Cuerpo-->
                  </div>
                  <div class="modal-footer">
                    <button onclick="GuardarAplazar();" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div>  
             <!--MODAL APLAZAR GESTION---> 
            <table  class="form" width="100%">
              <tbody>
               <tr>
                <td>OFICINA</td>
                <td><select id="OficinaSel" class="form-control"></select></td>
               </tr>
               <tr>
                <td>FECHA</td>
                <td><input type="text" class="form-control" id="FechaProg" size="10" readonly></td>
               </tr>
              </tbody>
             </table>
             <div id="dvLabProg"></div> 
               <!--ATENCION A PROVEEDOR--->
                 <div id="AtenderProv" class="modal fade bd-example-modal-lg" role="dialog">
                  <div class="modal-dialog modal-lg">
                    <!-- Modal content-->
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">ATENDER PROVEEDOR</h4>
                      </div>
                      <div class="modal-body">
                        <!-- Modal Cuerpo-->
                         <input type="hidden" id="ProgId" readonly>
						  
						      <div class="row">
								<div class="col-sm-6">
									<div class="panel panel-info">
									<div class="panel-heading"><span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span> Datos del proveedor</div>
										<table class="form" width="100%">
											<tbody>
											  <tr>
												  <th id="tdProveedor"></th>
												  <th id="tdCodProveedor"></th>
											  </tr>
											  <tr>
											   <td>Representante Proveedor</td>
											   <td><select class="form-control" id="txtRepresentante"></select></td>
											  </tr>
											  <tr>
											   <td>Tipo de atención</td>
											   <td>
												 <select class="form-control" id="txtTipoAtencion">
												   <option value="P">PRESENCIAL</option>
												   <option value="N">NO PRESENCIAL</option>
												 </select>
											   </td>
											  </tr>
											  <tr>
											  <td>Plazo (Dias)</td>
												<td><input type="text" class="form-control" id="Plazo" size="5" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
											   <td>Pronto Pago</td>
											   <td><input type="text" class="form-control" id="ProntoPago" size="5" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
											   <td>Valor Inventario - costo</td>
											   <td><input type="text" class="form-control" id="VlrInventario" size="25" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
											   <td>Rotacion Promedio (3 meses) - costo</td>
											   <td><input type="text" class="form-control" id="RotPromedio" size="25" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
											   <td>Dias Inventario</td>
											   <td><input type="text" class="form-control" id="DiasInventario" size="5" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
											   <td>Paz & salvo Devolucion</td>
											   <td>
												<select id="PySDev" class="form-control">
												 <option value="S">SI</option>
												 <option value="N">NO</option>
												</select>
											   </td>
											  </tr>
											  <tr>
											   <td>Compromiso anterior</td>
											   <td><textarea id="CompromisoAnt" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
										 </tbody>	 
										</table>	
									</div>
									<div class="panel panel-info">
									<div class="panel-heading"><span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span> Seguimiento rebate año</div>
										<table class="form" width="100%">
											<tbody>
											  <tr>
											   <td>Cifra Trimestre - Semestre - Año</td>
											   <td><input type="text" class="form-control" id="txtCifras" onKeyPress="return vnumeros(event)"></td>
											  </tr>
											  <tr>
											   <td>Compras a la fecha</td>
											   <td><input type="text" class="form-control" id="txtComprasFecha" onKeyPress="return vnumeros(event)"></td>
											  </tr>
											  <tr>
											   <td>Cumplimiento</td>
											   <td><input type="text" class="form-control" id="txtCumplimiento" size="5" onKeyPress="return vnumeros(event)"> </td>
											  </tr>
											  <tr>
											   <td>Acciones de Mejora</td>
											   <td><textarea id="AccionesMejora" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											</tbody>	
										</table >	
									</div>
								</div> 
								<div class="col-sm-6">
									<div class="panel panel-info">
									<div class="panel-heading"><span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span>Inventarios</div>
										<table class="form" width="100%">
											<tbody>
											  <tr>
												<td>Inventario Optimo</td>
												<td><input type="text" id="InventarioOptimo" class="form-control" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
												<td>Excesos</td>
												<td><input type="text" id="Excesos" class="form-control" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr>
												<td>Gestion de Excesos</td>
												<td><textarea id="GestionExcesos" cols="40" rows="1" class="notas"></textarea></td>
											  </tr>
											  <tr>
												<td>Baja Rotación</td>
												<td><input type="text" id="Rotacion" class="form-control" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
											  <tr> 
												<td>Mercado</td>
												<td><textarea id="Mercado" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											  <tr>
												<td>BackOrder</td>
												<td><textarea id="Backorder" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											  <tr>
												<td>¿Se genero OC?</td>
												<td colspan="6">
												 <select id="GeneraOC" class="form-control">
												   <option value="S">SI</option>
												   <option value="N">NO</option>
												 </select> 
												</td>
											  </tr>
											  <tr>
											   <td>Valor OC</td>
											   <td><input type="text" class="form-control" id="txtValorOC"></td>
											  </tr>
											  <tr>
											   <td>Numero OC</td>
											   <td><input type="text" class="form-control" id="txtNumeroOC"></td>
											  </tr>
											  <tr>
											   <td>Fecha Entrega</td>
											   <td><input type="text" class="form-control" id="txtFechaEntrega" size="10"></td>
											  </tr>
											  <tr>
											   <td>Compromisos</td>
											   <td><textarea id="Compromisos" cols="40" rows="1" class="notas"></textarea></td>
											  </tr>
											  <tr><th colspan="2">OBSERVACIONES</th></tr>
											  <tr>
											   <td colspan="6"><textarea id="Obs" cols="40" rows="1" class="notas"></textarea></td>
											  </tr>
											  </tr>
											</tbody>	
										</table >	
									</div>
								</div>
							  </div>
						      <div class="row">
								<div class="col-sm-6">
									<div class="panel panel-info">
									<div class="panel-heading"><span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span> Negociaciones</div>
									  <table class="form" width="100%">
									    <tbody>
											 <tr>
												<td>Valor a comprar</td>
												<td><input type="text" class="form-control" id="txtVlrCompras" onKeyPress="return vnumeros(event)"/></td>
											  </tr>
												<td>Plazo Adicional (Dias)</td>
												<td><input type="text" class="form-control" id="PlazoAdic" size="5" onKeyPress="return vnumeros(event)"/></td>
											  <tr>
												<td>Oferta/Descuento Adicional</td>
												<td><textarea id="DescuentoAdic" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											  <tr>
											   <td>Rebate Adicional</td>
											   <td><textarea id="RebateAdic" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											 
										</tbody>	
									  </table>
							    	</div>
								</div>
								<div class="col-sm-6">
									<div class="panel panel-info">
									<div class="panel-heading"><span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span> Dinamica comercial</div>
										<table width="100%" border="0" align="center" class="form">
											<tbody>
											  <tr>
											   <td>Part. Actividad mes</td>
											   <td><textarea id="ActividadMes" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											  <tr>
											   <td>Teleferias</td>
											   <td><textarea id="Teleferias" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											  <tr>
											   <td>Neg. Volumen</td>
											   <td><textarea id="NegVolumen" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>
											  <tr>
											   <td>Prog. beneficios</td>
											   <td><textarea id="ProgBeneficios" cols="40" rows="2" class="notas"></textarea></td>
											  </tr>

											  </tbody>
											</table> 
							    	</div>
								</div>
							  </div>
						  
						  
                                     
                       <!-- Modal Cuerpo-->
                      </div>
                      <div class="modal-footer">
                        <button class="btn btn-success" onClick="GuardarAtender();">Guardar</button>
                        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
                      </div>
                    </div>
                  </div>
                </div>  
            <!--ATENCION A PROVEEDOR--->
            </div>
           <div class="tab-pane fade" id="dvProgramar">
             <table width="100%" border="0" class="form">
              <thead>
                <tr>
                 <th colspan="2">DATOS DE PROGRAMACIÓN</th>
                </tr>
              </thead>
              <tbody>
               <tr>
                <td>PROVEEDOR</td>
                <td align="justify"><select id="GrupoArt" class="form-control"></select></td>
               </tr>
               <tr>
                <td>TIPO PROGRAMACIÓN</td>
                <td align="justify">
                 <select id="TipoProg" class="form-control">
                   <option value="P">PROGRAMADA</option>
                   <option value="I">IMPREVISTA</option>
                   <option value="U">URGENTE - STOCK MINIMO</option>
                 </select>
                </td>
               </tr>
               <tr>
                <td>OFICINA</td>
                <td align="justify"><select id="Oficina" class="form-control"></select></td>
               </tr>
               <tr>
                <td>FECHA</td>
                <td align="justify"><input type="text" class="form-control" id="Fecha" size="10"></td>
               </tr>
               <tr>
                <td>CSV&nbsp;[GRUPO_ARTICULO, FECHA(DD-MM-AAAA),OFICINA,TIPO(P:PROGRAMADA, U:URGENTE)]</td>
                <td> 
                  <input type="file" id="ExcelFile1" class="form-control"> 
                </td>
               </tr>
               <tr>
                <td colspan="2">
                      <div class="btn-group btn-group-sm" role="group" aria-label="...">
                         <button class="btn btn-success" onClick="GuardarProg();">
                          <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar
                         </button>
                         <button class="btn btn-default" onClick="LimpiarProg();">
                          <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Limpiar
                         </button>
                         <button class="btn btn-info" onclick="ProgramacionMasiva();">
                          <span class="glyphicon glyphicon-open" aria-hidden="true"></span> CSV
                         </button>
                      </div>
                </td>
              </tr>
              </tr>
             </tbody>
            </table>
            <div id="csvProg"></div>
           </div>
           <div class="tab-pane fade" id="dvReportes">
           
                <table class="form" align="center" width="100%">
                 <tr>
                   <td>Laboratorio</td>
                   <td><select id="GrupoArtRep" class="form-control"></select></td>
                 </tr>
                 <tr>
                   <td>Tipo</td>
                   <td>
                     <select id="BsTipo" class="form-control">
                      <option value="T">TODOS</option>
                      <option value="P">PROGRAMADOS</option>
                      <option value="I">IMPREVISTOS</option>
                      <option value="A">APLAZADOS</option>
                      <option value="U">URGENTES - STOCK MINIMO</option>
                     </select>
                   </td>
                 </tr>
                  <tr>
                   <td>Estado</td>
                   <td>
                     <select id="BsEstado" class="form-control">
                      <option value="T">TODOS</option>
                      <option value="A">ATENDIDOS</option>
                      <option value="I">NO ATENDIDOS</option>
                     </select>
                   </td>
                 </tr>
                 <tr>
                   <td>Asignados a:</td>
                   <td colspan="5"><select class="form-control" id="BsAsignados"></select></td>
                 <tr>
                 <tr>
                    <td>Fecha Inicial</td>
                    <td colspan="5"><input type="text" id="BsfhIni" align="left" class="form-control"></td>
                 </tr>
                 <tr>
                    <td>Fecha Final</td>
                    <td colspan="5"><input type="text" id="BsfhFin" align="left" class="form-control"></td>
                 </tr>
                 <tr>
                    <td colspan="6">
                    <div class="btn-group btn-group-sm" role="group" aria-label="...">
                     <button onclick="Reportes();" class="btn btn-success">
                       <span class="glyphicon glyphicon-search" aria-hidden="true"></span> Consultar
                     </button>                   
                     <button onclick="LimpiarReportes();" class="btn btn-default">
                       <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Limpiar
                     </button>  
                     <!--<button onclick="fnExcelReport('tdBsResultados');" class="btn btn-info">
                       <span class="glyphicon glyphicon-save" aria-hidden="true"></span> Exportar
                     </button>-->
                    </div>
                    </td>
                 </tr>
                </table>
			    <div id="BsResultadosConsolidados" style="overflow-x: scroll;"></div>
			    </br>
                <div id="BsResultados" style="overflow-x: scroll;"></div>
           </div>
           <div class="tab-pane fade" id="dvVinculacion">
              <table class="form" width="100%">
               <thead>
                <tr>
                  <th colspan="2">Atiende/Proveedor</th>
                </tr>
               </thead>
               <tbody>
               <tr>
                <td>Laboratorio</td>
                <td><select id="GrupoArtAsig" class="form-control"></select></td>
               </tr>
               <tr>
                <td>Atiende</td>
                <td><input type="text" class="form-control" maxlength="4" size="5" id="AsAtiende"></td>
               </tr>
               <tr> 
                <td>Oficina</td>
                <td><select id="OficinaAsig" class="form-control"></select></td>
               </tr>
               <tr> 
                <td colspan="2">
                 <div class="btn-group btn-group-sm" role="group" aria-label="...">
                  <button onclick="GuardarVinculos()" class="btn btn-success">
                    <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar
                  </button>
                  <button onclick="LimpiarAsinados()" class="btn btn-default">
                    <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Limpiar
                  </button>
                  <button onclick="ListarAsignados()" class="btn btn-warning">
                    <span class="glyphicon glyphicon-list" aria-hidden="true"></span> Listar
                  </button>
                 </div>
                </td>
                </tr>
                <thead>
                 <tr>
                  <th colspan="2">Archivo plano</th>
                 </tr>
                </thead>
                <tr>
                 <td>CSV [Grupo Articulo, Codigo Atiende, Oficina Ventas]</td>
                 <td><input type="file" id="ExcelFile2" class="form-control"> </td>
                </tr>
                <tr>
                 <td colspan="2">
                   <button onclick="VinculacionMasiva()" class="btn btn-sm btn-info">
                     <span class="glyphicon glyphicon-open" aria-hidden="true"></span> CSV
                   </button>
                 </td>
                </tr>
               </tbody>
              </table>
             <div id="VinResultados"></div>
           </div>
       <div id="dvSeguimiento"></div>
           <div class="tab-pane fade" id="dvRepresentantes">
                <table class="form" align="center" width="100%">
                 <thead>
                  <tr>
                   <th colspan="2">ASIGNACION DE REPRESENTANTES</th>
                  </tr>
                 </thead>
                 <tbody>
                  <tr>
                   <td>Grupo de Articulo</td>
                   <td><select id="RepGrupoArticulo" class="form-control"></select></td>
                  </tr>
                  <tr>
                   <td>Oficina de ventas</td>
                   <td><select id="RepOficina" class="form-control"></select></td>
                  </tr>
                  <tr>
                   <td>Rerpresentante</td>
                   <td><input type="text" id="RepNombre" class="form-control" size="70"/></td>
                  </tr>
                  <tr>
                   <td>Celular</td>
                   <td><input id="RepCelular" class="form-control" onKeyPress="return vnumeros(event)"/></td>
                  </tr>
                  <tr>
                   <td>Email</td>
                   <td><input id="RepEmail" class="form-control" size="60"/></td>
                  </tr>
                  <tr>
                   <td>Cargo</td>
                   <td><input id="RepCargo" class="form-control" size="60"/></td>
                  </tr>
                  <tr>
                   <td colspan="2">
                     <div class="btn-group btn-group-sm" role="group" aria-label="...">
                      <button onclick="GuardarRepresentante();" class="btn btn-success">
                        <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar
                      </button>
                      <button onclick="LimpiarRepresentante();" class="btn btn-default">
                        <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Limpiar
                      </button>
                      <button onclick="ListarRepresentante();" class="btn btn-warning">
                        <span class="glyphicon glyphicon-list" aria-hidden="true"></span> Listar
                      </button>
                     </div>
                   </td>
                  </tr>
                 </tbody>
                </table>
                <div id="DvReplista"></div>
          </div>
        </div>
     </div>
    </div>
<!----------------------------------->
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>