<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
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
  <meta charset="UTF-8">
  <title>Gestion Logistica</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/Sweetalert11/sweetalert2@11.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/GestionLogisticaMultipickin.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
    <input type="hidden" id="Oficina_temp"   value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>

    <input type="hidden" id="Organizacion" value="" readonly>
    <div class="panel with-nav-tabs panel-info">
        <div class="panel-heading">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#DvGestionLogistica" data-toggle="tab">Gestion Logistica</a></li>
                <li id="btnGestion"><a href="#DvPrioridadOT" data-toggle="tab">Prioridad OT <span class="badge table-danger" id="n_prog">0</span></a></li>
              </ul>
        </div>
        <div class="panel-body">
            <div class="tab-content">
                <div class="tab-pane fade in active" id="DvGestionLogistica">
                    <div class="container-fluid">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th colspan="6" class="text-center">GESTIÓN LOGÍSTICA MULTIPICKING</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Oficina</td>
                                    <td><select id="oficina" class="form-control"></select></td>
                                </tr>
                                <tr>
                                    <td>Almacen</td>
                                    <td><select id="almacen" class="form-control"></select></td>
                                </tr>
                                <tr>
                                    <td>Fecha Inicial</td>
                                    <td><input type="text" id="fh_ini" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Fecha Final</td>
                                    <td><input type="text" id="fh_fin" class="form-control"></td>
                                </tr>  
                                <tr>
                                    <td>Filtro de Búsqueda</td>
                                    <td>
                                        <input type="text" id="filtro" class="form-control" placeholder="Filtro">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="...">
                                            <button class="btn btn-gray" type="button" name="FiltroTipo" onClick="FiltroColor('#CCCCCC')">Todos <span class="badge" id="CantTotal"></span></button>
                                            <button class="btn btn-red" style="background-color:#FF4D70;"  type="button" name="FiltroTipo" onClick="FiltroColor('pendiente')">Pedidos <span class="badge" id="CantPedido"></span></button>    
                                            <button class="btn btn-orange" style="background-color:#FFA750;" type="button" name="FiltroTipo" onClick="FiltroColor('separando')"> Separado <span class="badge" id="CantSeparado"></span></button>
                                            <button class="btn btn-yellow" style="background-color:#FF8CEF;"  type="button" name="FiltroTipo" onClick="FiltroColor('pendconsolidar')">Pend Consolidar <span class="badge" id="CantpendConsolidar"></span></button>    
                                            <button class="btn btn-yellow" style="background-color:#FF8CEF;"  type="button" name="FiltroTipo" onClick="FiltroColor('consolidando')">Consolidando <span class="badge" id="CantConsolidando"></span></button>    
                                            <button class="btn btn-yellow" style="background-color:#B262A7;"  type="button" name="FiltroTipo" onClick="FiltroColor('consolidado')">Consolidados <span class="badge" id="CantConsolidado"></span> </button>                         
                                            <button class="btn btn-yellow" style="background-color:#K269A7;"  type="button" name="FiltroTipo" onClick="FiltroColor('facturado')">Facturado <span class="badge" id="CantFacturado"></span> </button>    
                                            <button class="btn btn-green" type="button" name="FiltroTipo" onClick="FiltroColor('empacando')">Empacando <span class="badge" id="CantEmpacando"></span></button>    
                                            <button class="btn btn-green" style="background-color:#46946E;"   type="button" name="FiltroTipo" onClick="FiltroColor('empacado')">Empacado <span class="badge" id="CantEmpacado"></span></button>  
                                            <button class="btn btn-green" type="button" style="background-color:#1CBBFF;"   type="button" name="FiltroTipo" onClick="FiltroColor('despachando')">Despachando <span class="badge" id="CantDespachando"></span></button>
                                            <button class="btn btn-green" type="button" style="background-color:#1382B2;"   type="button" name="FiltroTipo" onClick="FiltroColor('despachado')">Despachado <span class="badge" id="CantDespachado"></span></button> 
                                        </div>  
                                    </td> 
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <button class="btn btn-info" onClick="Consultar_estado_picking();">Consultar</button>
                                        <button class="btn btn-success" onClick="fnExcelReport('td_result');">Exportar</button>
                                        <button class="btn btn-success" onClick="Exportar_estado_picking();">Exportar csv</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>  
                <div id="result"></div>
                <div id="Bloquear" style="display:none;"></div>
                <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
            </div>
            <div class="tab-pane fade" id="DvPrioridadOT">
            <div class="container-fluid">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th colspan="6" class="text-center">ASIGNACION PRIORIDAD OT</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Oficina</td>
                                    <td><select id="oficina_po" class="form-control"></select></td>
                                </tr>
                                <tr>
                                    <td>Almacen</td>
                                    <td><select id="almacen_po" class="form-control"></select></td>
                                </tr>
                                <tr>
                                    <td>Fecha Inicial</td>
                                    <td><input type="text" id="fh_ini_po" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td>Fecha Final</td>
                                    <td><input type="text" id="fh_fin_po" class="form-control"></td>
                                </tr>  
                                <tr>
                                    <td>Filtro de Búsqueda</td>
                                    <td> 
                                    </td> 
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <button class="btn btn-info" onClick="Consultar_ot_sin_iniciar();">Consultar</button>
                                        <button class="btn btn-warning" id="asignarPrioridadBtn">ASIGNAR PRIORIDAD</button>
                                        <button class="btn btn-danger" id="asignarSeparadorBtn">ASIGNAR SEPARADOR</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>  
                <div id="result_sin_iniciar"></div>
        </div>
    </div> 
</div> 


    
<div id="modal_gestion_ot" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">GESTIONAR OT</h4>
            </div>
            <div class="modal-body" id="dvResult">
                <table class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th colspan="6" class="text-center">Modificar OT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>OT</td>
                            <td><input type="text" id="cambio_ot" class="form-control" readonly></td>
                        </tr>
                        <tr>
                            <td>Prioridad</td>
                            <td>
                                <select id="cambio_prioridad" class="form-control">
                                    <option value="1">Mas Baja</option>
                                    <option value="2">Baja</option>
                                    <option value="3">Mediana</option>
                                    <option value="4">Alta</option>
                                    <option value="5">Critica</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Tipo picking</td>
                            <td>
                                <select id="tipo_picking" class="form-control">
                                    <option value="N">PICKING NORMAL</option>
                                    <option value="Y">MULTIPICKING</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" id="Guardar_edicion_ot" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<div id="modal_gestion_ot_consolidacion" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">CONSOLIDACION OT DETALLE</h4>
            </div>
            <div class="modal-body" id="Resultado_consolidacion"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<div id="modal_gestion_ot_empaque" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">CONSOLIDACION OT DETALLE</h4>
            </div>
            <div class="modal-body" id="Resultado_empaque">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
</body>

</html>