<?php  session_start(); ?>
<!doctype html>

<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Soporte tecnico </title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link href="../../lib/js/datepicke-time/datepicker-time.css" rel="stylesheet">
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.11.4/datatables.min.css"/>
<style>
.swal2-popup {
    font-size: 1.6rem !important;
}
.fech tr td span {
    color: #14669A;
}
.clificados {
    cursor: pointer;
}
.clificados:hover {
    color: #ECE645;
    cursor: pointer;
}
.star_brillo {
    color: #ECE645;
}
.data_monitor tbody td {
    padding: 10px;
}
.data_monitor tbody td {
    padding: 13px;
}
.badge_p {
    padding: 5px;
}
.badge-danger {
    background-color: #F2A7A8;
}
.badge-success {
    background-color: #BAF2C4;
}
.text-white {
    color: #3C3C3C;
}
</style>
<script type="text/javascript" src="//code.jquery.com/jquery-2.1.1.min.js"></script> 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js" crossorigin="anonymous"></script> 
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script src="../../lib/js/datepicke-time/moments.js"></script> 
<script src="../../lib/js/datepicke-time/datepicker.js"></script> 
<!--SWAL2 --> 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script> 
<script type="text/javascript" src="../../resources/HighCharts/code/highcharts.js"></script> 
<script type="text/javascript" src="../../resources/HighCharts/code/modules/data.js"></script> 
<script type="text/javascript" src="../../resources/HighCharts/code/modules/drilldown.js"></script> 
<script type="text/javascript" src="../../resources/HighCharts/code/modules/exporting.js"></script> 
<script type="text/javascript" src="../../resources/HighCharts/code/themes/grid-light.js"></script> 
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.11.4/datatables.min.js"></script> 
<script type="text/javascript" src="../../lib/js/funciones.js?<?php echo(rand());  ?>"></script> 
<script type="text/javascript" src="../../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../controllers/sys/SoporteTecnico.js?<?php  echo(rand()); ?>">
</script>
<style>
table caption {
    padding: .5em 0;
}
table.dataTable th, table.dataTable td {
    font-size: 10px;
    padding: 1px;
}
</style>
</head>
<body>
<input type="hidden" id="org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="user" value="<?php echo  $_SESSION["ses_Usuario"] ;?>" readonly>
<input type="hidden" id="usuario" value="<?php echo  $_SESSION["ses_Id"] ;?>" readonly>
<input type="hidden" id="dpto" value="<?php echo  $_SESSION["ses_DepId"] ;?>" readonly>
<input type="hidden" id="prioridad" value="0"  readonly>
<div id="AltertaCalificacion" class="alert alert-danger text-center" role="alert" style="display: none"> <b>NO PUEDES SOLICITAR MAS TAREAS HASTA NO CALIFICAR LA ULTIMA TAREA</b> </div>
<div class="panel with-nav-tabs panel-info">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
      <li class="nav-item active " id="li_tarea"><a data-toggle="tab" href="#tck_tarea">Asignar Tarea</a></li>
      <li class="nav-item" id="li_history" ><a data-toggle="tab" href="#tck_hostory" id="a_historial">Historial &nbsp;</a></li>
      <li class="nav-item" id="li_monitor"><a data-toggle="tab" href="#tck_monitor">Monitor  &nbsp; <span id="n_monitor" class="badge badge-danger"></span> </a></li>
      <li class="nav-item" id="li_reports"><a data-toggle="tab" href="#tck_report">Reportes  &nbsp; <span id="n_report" class="badge badge-danger"></span> </a> </li>
      <li class="nav-item" id="li_desarrollos"><a data-toggle="tab" href="#tck_desarrollos">Desarrollos  &nbsp; <span id="n_desarrollos" class="badge badge-danger"></span> </a> </li>
    </ul>
  </div>
  
  <!-- Modal -->
  <div class="modal fade" id="DetalleTareas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Detalle de la tarea</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
        </div>
        <div class="modal-body">
          <table class="table table-hover">
            <tr>
              <td>Oficina</td>
              <td><span id="Info_oficina"></span></td>
            </tr>
            <tr>
              <td>Fecha creación</td>
              <td><span id="Info_fecha_creacion"></span></td>
            </tr>
            <tr>
              <td>Descripción</td>
              <td><span id="Info_descripcion"></span></td>
            </tr>
            <tr>
              <td>Fecha final</td>
              <td><span id="Info_fecha_fin"></span></td>
            </tr>
            <tr>
              <td>Dias restantes</td>
              <td><span id="Info_dias"></span></td>
            </tr>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div id="tck_tarea" class="tab-pane fade in active" style="background-color:#F9F9F9; margin-top: 5px" >
        <div class="row">
          <div class="col-md-6">
            <table  class="form" align="center" width="100%">
              <tbody>
                <tr>
                  <td colspan="4"></td>
                </tr>
                <tr style="display: none" id="tr_empresa">
                  <td>Empresa</td>
                  <td colspan="3"><select id="empresa" class="form-control ">
                      <option	value="2000">ROMA</option>
                      <option value="1000">CM</option>
                      <option value="3000">FARMA OFERTAS</option>
                      <option value="4000">CTD</option>
                      <option value="5000">COPIFAM</option>
                    </select></td>
                </tr>
                <tr id="tr_responsable">
                  <td>Responsable</td>
                  <td><input type="text"  class="form-control" id="responsable">
                    <input type="hidden" readonly id="id_responsable" value="0" /></td>
                </tr>
                <tr style="display: none">
                  <td>Oficina</td>
                  <td colspan="3"><select id="SlcOficina" class="form-control oficinas" >
                    </select></td>
                </tr>
                <tr style="display: none">
                  <td>Departamento</td>
                  <td colspan="3"><select class="form-control dptos" id="SlcDpto">
                    </select></td>
                </tr>
                <tr>
                  <td>Tipo de tarea</td>
                  <td colspan="3"><select id="SlcTipoTarea" class="form-control">
                    </select></td>
                </tr>
                <tr>
                  <td>Sub tipo</td>
                  <td colspan="3"><select id="SubSlcTipoTarea" class="form-control" multiple style="height: 90px">
                    </select></td>
                </tr>
                <tr class="tr_fecha">
                  <td>Fecha inicial</td>
                  <td><input type="text" readonly id="fecha_ini_sop"  class="form-control fechas"></td>
                </tr>
                <tr class="tr_fecha">
                  <td>Fecha final</td>
                  <td><input type="text" readonly id="fecha_fin_sop" class="form-control fechas" ></td>
                </tr>
                <tr>
                  <td>Descripcion</td>
                  <td colspan="3"><textarea cols="100" class="form-control alert-warning" rows="4" maxlength="500" id="nota" ></textarea></td>
                </tr>
                <tr>
                  <td>Soporte</td>
                  <td><input type="file" id="soporte" class="form-control"   ></td>
                </tr>
                <tr>
                  <td></td>
                  <td colspan="3"><button id="BtnEnviar" class="btn btn-success btn-sm">Enviar</button></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-6">
            <h4 class=""> <img src="../../resources/icons/ticket.png" width="40" height="40"> <b>MIS TICKETS PENDIENTES</b></h4>
            <div id="tickts" style="max-height: 500px; overflow: auto"></div>
            <br>
            <h4 class=""> <img src="../../resources/icons/ticket.png" width="40" height="40"> <b>ULTIMOS TICKETS FINALIZADOS</b></h4>
            <h5>Sin calificar</h5>
            <div id="last_ticket"></div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12"> </div>
        </div>
      </div>
      <div id="tck_hostory" class="tab-pane fade in " style="background-color:#F9F9F9; margin-top: 5px" >
        <table class="table">
          <tr>
            <td>Fecha ini</td>
            <td><input type="text" class="form-control" id="fh_ini" ></td>
          </tr>
          <tr>
            <td>Fecha ini</td>
            <td><input type="text" class="form-control" id="fh_fin" ></td>
          </tr>
          <tr>
            <td>Estado</td>
            <td><select class="form-control" id="h_estado">
                <option value="">Todos</option>
                <option value="P">Pendientes</option>
                <option value="T">Terminado</option>
              </select></td>
          </tr>
          <tr>
            <td colspan="4"><button class="btn btn-info" id="consultar_hist">Consultar</button>
              <button class="btn btn-success" id="exportar_tickets" >Exportar <i class="fa fa-file-excel"></i></button></td>
          </tr>
          <tr>
            <td colspan="4"><input class="form-control" id="filtro_historial" placeholder="#ticket/responsable/tipo/problema"></td>
          </tr>
          <tr>
            <td colspan="2"></td>
          </tr>
        </table>
        <div id="historial_ticket"> </div>
      </div>
      <div id="tck_monitor" class="tab-pane fade in " style="background-color:#F9F9F9; margin-top: 5px" >
        <div class="row">
          <div class="col-md-5">
            <div style="padding: 5px "> <span  class="alert alert-success p-2 btn" onClick="filtroPrioridad(3)"><b>BAJA</b></span> <span  class="alert alert-warning p-2 btn" onClick="filtroPrioridad(2)"><b>MEDIA</b></span> <span  class="alert alert-danger  p-2 btn" onClick="filtroPrioridad(1)"><b>ALTA</b></span> <span  class="alert alert-primary  p-2 btn" onClick="filtroPrioridad(0)"><b>TODAS</b></span> </div>
          </div>
          <div class="col-md-7 col-lg-7 col-sm-7">
            <input type="text" class="form-control" id="filtro" placeholder="buscar ticket" >
          </div>
        </div>
        <br>
        <div id="ticket_pendientes"> </div>
      </div>
      <div id="tck_report" class="tab-pane fade in " style="background-color:#F9F9F9; margin-top: 5px" >
        <table class="table table-striped" width="100%" cellpadding="3">
          <tr>
            <td>Filtrar por</td>
            <td><select class="form-control" id="filtro_tipo">
                <option value="1">Por tipo de tarea</option>
                <option value="2">Por departamento</option>
                <option value="3">Desarrollos</option>
                <option value="4">Por empresas</option>
                <option value="5">Tiempos de respuesta</option>
              </select></td>
          </tr>
          <tr>
            <td>Fecha inicial</td>
            <td><input type="text" readonly id="rpt_fh_ini" class="form-control" ></td>
          </tr>
          <tr>
            <td>Fecha final</td>
            <td><input type="text" readonly id="rpt_fh_fin" class="form-control" ></td>
          </tr>
        </table>
        <div id="resul_report_dev"></div>
        <div id="container" style="height: 400px;width: 100%"></div>
        <div class="row">
          <div class="col-lg-6">
            <div id="container_det"></div>
          </div>
          <div class="col-lg-6">
            <div id="container_det2"></div>
          </div>
        </div>
      </div>
      <div id="tck_desarrollos" class="tab-pane fade in " style="background-color:#F9F9F9; margin-top: 5px" >
        <div class="alert alert-warning text-center"><b>DESARROLLOS AÑO</b></div>
        <br>
        <table class="table table">
          <tr>
            <td>Fecha finalizacion</td>
            <td><input class="form-control" readonly id="fecha_finalizacion"></td>
            <td>Estado</td>
            <td><select class="form-control" id="estado_des">
                <option value="0">Todos</option>
                <option selected value="P">Pendientes</option>
                <option value="T"> Terminadas </option>
              </select></td>
          </tr>
        </table>
        <br>
        <div id="report_desarrollos"> </div>
      </div>
    </div>
  </div>
</div>
<div id="ModalTicket" class="modal  bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">TICKET # <span id="ticket_mod"></span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="prioridad_mod" value="0"  readonly>
        <table  class="form" align="center" width="100%">
          <tbody>
            <tr>
              <td colspan="4"></td>
            </tr>
            <tr>
              <td> Responsable </td>
              <td colspan="2"><select class="form-control datos_mod" id="responsable_mod">
                </select></td>
              <td><button class="btn-success btn-sm btn datos_mod " id="BtnAsignarResp" >Asignar responsable</button></td>
            </tr>
            <tr>
              <td>Solicitante</td>
              <td colspan="3"><input id="solicitante_mod" type="text" readonly class="form-control datos_mod" ></td>
            </tr>
            <tr style="display: ">
              <td>Empresa</td>
              <td colspan="3"><select id="empresa_mod" class="form-control datos_mod">
                  <option	value="2000">ROMA</option>
                  <option value="1000">CM</option>
                  <option value="3000">FARMA OFERTAS</option>
                  <option value="4000">CTD</option>
                  <option value="5000">COPIFAM</option>
                </select></td>
            </tr>
            <tr style="display:">
              <td>Oficina</td>
              <td colspan="3"><select id="SlcOficina_mod" class="form-control oficinas datos_mod" >
                </select></td>
            </tr>
            <tr>
              <td>Tipo de tarea</td>
              <td colspan="3"><select id="SlcTipoTarea_mod" class="form-control datos_mod">
                </select></td>
            </tr>
            <tr>
              <td>Sub tipo</td>
              <td colspan="3"><select id="SubSlcTipoTarea_mod" class="form-control datos_mod" multiple style="height: 70px">
                </select></td>
            </tr>
            <tr>
              <td>Descripcion</td>
              <td colspan="3"><textarea cols="100" class="form-control alert-warning datos_mod" rows="3" id="nota_mod" readonly ></textarea></td>
            </tr>
            <tr>
              <td>Respuesta</td>
              <td><textarea cols="100" class="form-control alert-warning datos_mod " rows="3" maxlength="500" id="respuesta_mod"  ></textarea></td>
            </tr>
            <tr>
              <td>Soporte</td>
              <td id="tr_adjunto_respuesta"><input type="file" id="soporte_respuesta" class="form-control datos_mod"></td>
            </tr>
            <tr>
              <td colspan="4"><button id="BtnModificar" class="btn btn-success datos_mod" onClick="cerrarTicket(1)">Cerrar Ticket</button>
                <button id="BtnRechazar" class="btn btn-danger datos_mod"   onClick="cerrarTicket(2)">Rechazar Ticket</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div id="ModalCalificar" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">TICKET # <span id="ticket_info"></span></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input value="0" id="calicacion_star" readonly type="hidden">
        <div class="form-group">
          <label for="info_tipo">Tipo</label>
          <input type="text" class="form-control" id="info_tipo" readonly >
        </div>
        <div class="form-group">
          <label for="info_fh_resp">Fecha respuesta</label>
          <input type="text" class="form-control" id="info_fh_resp" readonly >
        </div>
        <div class="form-group">
          <label for="info_respuesta">Respuesta</label>
          <textarea cols="10" class="form-control" id="info_respuesta"  role="4" readonly></textarea>
        </div>
        <div class="form-group">
          <label for="info_obs">Observaciones</label>
          <textarea cols="10" class="form-control alert-warning" id="info_obs" maxlength="500" role="4" ></textarea>
        </div>
        <div class="form-group">
          <label for="text_calificanos" style="font-size: 20px">Calificanos</label>
          <i class="fa fa-star text-warning calificados cl1" id="cl_1" onClick="Calificar(1)" style="margin: 3px ; font-size: 28px"></i> <i class="fa fa-star text-warning calificados cl2" id="cl_2" onClick="Calificar(2)" style="margin: 3px ; font-size: 28px"></i> <i class="fa fa-star text-warning calificados cl3" id="cl_3" onClick="Calificar(3)" style="margin: 3px ; font-size: 28px"></i> <i class="fa fa-star text-warning calificados cl4" id="cl_4" onClick="Calificar(4)" style="margin: 3px ; font-size: 28px"></i> <i class="fa fa-star text-warning calificados cl5" id="cl_5" onClick="Calificar(5)" style="margin: 3px ; font-size: 28px"></i> <b style="font-size: 20px"><span id="pcj_calificacion"></span> Estrellas</b> </div>
        <button  class="btn btn-primary" id="guardar_cal">Guardar</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>
