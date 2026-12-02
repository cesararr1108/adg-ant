<?php
/*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();

?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Sagrilaft</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../controllers/Sagrilaft.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
[data-notify] {
    z-index: 9999 !important;
}
md-toast.md-error-toast-theme {
    background-color: #3B3B3B;
    position: 'top right'
}
select option {
    color: "#000000";
}
.btn-riesgo {
    width: 120px;
}
.btn-riesgo .glyphicon {
    margin-right: 5px;
}
</style>
</head>
<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<div class="panel panel-info">
  <div class="panel-heading"><b>SAGRILAFT - MÓDULO DE ADMINISTRACIÓN Y CONTROL</b></div>
  <div class="row">
    <div class="col-sm-2 col-md-2">
      <div class="panel-group" id="accordion">
        <div class="panel panel-info" >
          <div class="panel-heading">
            <h4 class="panel-title"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"><span class="glyphicon glyphicon-folder-open"> </span>&nbsp; Clientes</a> </h4>
          </div>
          <div id="collapseOne" class="panel-collapse collapse">
            <div class="list-group"> <a href="#" class="list-group-item" onClick="ClienteMatriz_s();"><span class="glyphicon glyphicon-th"></span>&nbsp; Matriz de riesgo</a> <a data-toggle="collapse" class="list-group-item"  href="#collapseTwo"><span class="glyphicon glyphicon-tasks"></span>&nbsp; Configuración</a>
              <div id="collapseTwo" class="panel-collapse collapse">
                <div class="list-group"> <a href="#" class="list-group-item" onClick="EmpleadoJurisdiccion_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Jurisdicción</a> <a href="#" class="list-group-item" onClick="CupoCredito_s('C');"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Cupo Crédito</a> <a href="#" class="list-group-item" onClick="ClienteCondicionPago_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Condición de pago</a> <a href="#" class="list-group-item" onClick="Transacciones_s('C');"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Transacciones</a> <a href="#" class="list-group-item" onClick="ActividadEconomica_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Actividad Economica</a> <a href="#" class="list-group-item" onClick="TipoClientes_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Tipo de clientes</a> </div>
              </div>
              <a href="#" class="list-group-item" onClick="Cliente_doc();"><span class="glyphicon glyphicon-th"></span>&nbsp; Documentos relacionados</a> </div>
          </div>
        </div>
        <div class="panel panel-info">
          <div class="panel-heading">
            <h4 class="panel-title"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree"><span class="glyphicon glyphicon-folder-open"></span>&nbsp; Empleados</a> </h4>
          </div>
          <div id="collapseThree" class="panel-collapse collapse">
            <div class="list-group"> <a class="list-group-item" onClick="EmpleadoMatriz_s();"><span class="glyphicon glyphicon-th"></span>&nbsp; Matriz de riesgo</a> <a data-toggle="collapse" class="list-group-item"  href="#collapseFour"><span class="glyphicon glyphicon-tasks"></span>&nbsp; Configuración</a>
              <div id="collapseFour" class="panel-collapse collapse">
                <div class="list-group"> <a class="list-group-item" onClick="EmpleadoJurisdiccion_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Jurisdicción</a> <a class="list-group-item" onClick="EmpleadoRecursos_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Manejo Recursos</a> 
                  <!-- <a class="list-group-item" onClick="EmpleadoAntiguedad_s();"><span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Antiguedad</a>--> 
                </div>
              </div>
              <a href="#" class="list-group-item" onClick="Empleados_doc();"><span class="glyphicon glyphicon-th"></span>&nbsp; Documentos relacionados</a> </div>
          </div>
        </div>
        <div class="panel panel-info">
          <div class="panel-heading">
            <h4 class="panel-title"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseFive"> <span class="glyphicon glyphicon-folder-open"> </span>&nbsp; Proveedores</a> </h4>
          </div>
          <div id="collapseFive" class="panel-collapse collapse">
            <div class="list-group"> <a href="#" onClick="ProveedorMatriz_s();" class="list-group-item"><span class="glyphicon glyphicon-th"></span>&nbsp; Matriz de riesgo</a> <a data-toggle="collapse" class="list-group-item"  href="#collapseSix"><span class="glyphicon glyphicon-tasks"></span>&nbsp; Configuración</a>
              <div id="collapseSix" class="panel-collapse collapse">
                <div class="list-group"> <a href="#" class="list-group-item" onClick="ProveedorJurisdiccion_s()"> <span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Jurisdicción - CIIU </a> <a href="#" class="list-group-item" onClick="Transacciones_s('P');"> <span class="glyphicon glyphicon-triangle-right"></span>&nbsp; Transacciones </a> </div>
              </div>
              <a href="#" class="list-group-item" onClick="Proveedores_doc();"><span class="glyphicon glyphicon-th"></span>&nbsp; Documentos relacionados</a> </div>
          </div>
        </div>
        <div class="panel panel-info">
          <div class="panel-heading">
            <h4 class="panel-title"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseSeven"> <span class="glyphicon glyphicon-folder-open"> </span>&nbsp; Documentos</a> </h4>
          </div>
          <div id="collapseSeven" class="panel-collapse collapse">
            <div class="list-group"> <a href="#" onClick="Documentos_Sagrilaft();" class="list-group-item"><span class="glyphicon glyphicon-th"></span>&nbsp; Documentos SAGRILAFT</a> </div>
          </div>
        </div>
      </div>
    </div>
    </br>
    <div class="col-sm-10 col-md-10 text-center" id="FormResult"> <img src="../resources/images/Sagrilaft.png" class="img-fluid" style="display: inline-block;"> </div>
  </div>
</div>

<!-------------------------Modal para escalas de riesgos empleados----------------------------------------------------------------------------->
<div id="ModalRiesgoEmp" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Escalas de riesgo</h4>
      </div>
      <div class="modal-body pre-scrollable" id="">
        <div class="row">
          <div class="col-md-8 col-sm-8">
            <table width="100%" class="form">
              <thead>
                <tr>
                  <th colspan="4">Escalas por criterio</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th  class="alert alert-default">Criterio</th>
                  <th class="alert alert-danger" >Clasificación 3
                    </td>
                  <th class="alert alert-warning">Clasificación 2
                    </td>
                  <th class="alert alert-success">Clasificación 1
                    </td>
                </tr>
                <tr>
                  <td>Municipio</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Cargo</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Manejo de recursos</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Antiguedad</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-4 col-sm-4">
            <table class="form" width="100%">
              <thead>
                <tr>
                  <th colspan="2">Rangos de riesgo</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-success">Bajo</th>
                  <td>1 - 4</td>
                </tr>
                <tr>
                  <th class="alert alert-warning">Moderado</th>
                  <td>4 - 8</td>
                </tr>
                <tr>
                  <th class="alert alert-danger">Critico</th>
                  <td>9 - 12</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <table class="form" width="100%">
              <thead>
                <tr>
                  <th colspan="3">Control por escala de riesgo</th>
                </tr>
                <tr>
                  <th>&nbsp;</th>
                  <th>RESPECTO DE LA DEBIDA DILIGENCIA</th>
                  <th>RESPECTO A ACTIVIDADES DE MONITOREO</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-danger">Critico</th>
                  <td><ul>
                      <li>Revisión documental, información aportada por el empleado en los procedimiento  de conocimiento.</li>
                      <li>Revalidación en listas restrictivas y/o vinculantes.</li>
                      <li>Revisión de procesos judiciales, antecedentes. </li>
                      <li>Consulta en medios de comunicación, Aspectos reputacionales y relaciones comerciales.</li>
                      <li>Actualización de datos generales.</li>
                      <li>Análisis sociopolitico de ubicación de contrapartes: se determinará de la ubicación especifica  y panorama sociopolítico actual (Si aplica)</li>
                      <li>Visitas de reconocimiento (si aplica)(Muestreo aleatorio 5 o más)</li>
                    </ul></td>
                  <td><ul>
                      <li>Seguimiento semestral con el área de gestión humana respecto a los comportamientos de los empleados ubicados en zona de riesgo crítico.</li>
                      <li>Seguimiento y monitoreo a controles  Semestral.</li>
                    </ul></td>
                </tr>
                <tr>
                  <th class="alert alert-warning">Moderado</th>
                  <td><ul>
                      <li>Revisión documental de información aportada por el empleado en los procedimiento  de conocimiento (Muestreo aleatorio hasta 3)</li>
                    </ul></td>
                  <td><ul>
                      <li>Seguimiento y monitoreo a controles anual.</li>
                    </ul></td>
                </tr>
                <tr>
                  <th class="alert alert-success">Bajo</th>
                  <td><ul>
                      <li>Ninguno</li>
                    </ul></td>
                  <td><ul>
                      <li>Validación de cambios representativos en un periodo anual.</li>
                    </ul></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group" role="group" aria-label="...">
          <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-------------------------Modal para escalas de riesgos clientes----------------------------------------------------------------------------->
<div id="ModalRiesgoCli" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Escalas de riesgo</h4>
      </div>
      <div class="modal-body pre-scrollable" id="">
        <div class="row">
          <div class="col-md-8 col-sm-8">
            <table width="100%" class="form">
              <thead>
                <tr>
                  <th colspan="4">Escalas por criterio</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-default">Criterio</th>
                  <th class="alert alert-danger" >Clasificación 3
                    </td>
                  <th class="alert alert-warning">Clasificación 2
                    </td>
                  <th class="alert alert-success">Clasificación 1
                    </td>
                </tr>
                <tr>
                  <td>Municipio</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Forma de pago</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Cupo de crédito</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Promedio de consumo mensual</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Actividad economica</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Tipo de cliente</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-4 col-sm-4">
            <table class="form" width="100%">
              <thead>
                <tr>
                  <th colspan="2">Rangos de riesgo</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-success">Bajo</th>
                  <td>1 - 8</td>
                </tr>
                <tr>
                  <th class="alert alert-warning">Moderado</th>
                  <td>9 - 13</td>
                </tr>
                <tr>
                  <th class="alert alert-danger">Critico</th>
                  <td>14 - 18</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <table class="form" width="100%">
              <thead>
                <tr>
                  <th colspan="3">Control por escala de riesgo</th>
                </tr>
                <tr>
                  <th>&nbsp;</th>
                  <th>RESPECTO DE LA DEBIDA DILIGENCIA</th>
                  <th>RESPECTO A ACTIVIDADES DE MONITOREO</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-danger">Critico</th>
                  <td><ul>
                      <li>Revisión documental, información aportada por el empleado en los procedimiento  de conocimiento.</li>
                      <li>Revalidación en listas restrictivas y/o vinculantes.</li>
                      <li>Revisión de procesos judiciales, antecedentes. </li>
                      <li>Consulta en medios de comunicación, Aspectos reputacionales y relaciones comerciales.</li>
                      <li>Actualización de datos generales.</li>
                      <li>Análisis sociopolitico de ubicación de contrapartes: se determinará de la ubicación especifica  y panorama sociopolítico actual (Si aplica)</li>
                      <li>Visitas de reconocimiento (si aplica)(Muestreo aleatorio 5 o más)</li>
                    </ul></td>
                  <td><ul>
                      <li>Seguimiento semestral con el área de gestión humana respecto a los comportamientos de los empleados ubicados en zona de riesgo crítico.</li>
                      <li>Seguimiento y monitoreo a controles  Semestral.</li>
                    </ul></td>
                </tr>
                <tr>
                  <th class="alert alert-warning">Moderado</th>
                  <td><ul>
                      <li>Revisión documental de información aportada por el cliente en los procedimiento de conocimiento.(Muestreo aleatorio hasta 3)</li>
                    </ul></td>
                  <td><ul>
                      <li>Seguimiento y monitoreo a controles anual.</li>
                    </ul></td>
                </tr>
                <tr>
                  <th class="alert alert-success">Bajo</th>
                  <td><ul>
                      <li>Ninguno</li>
                    </ul></td>
                  <td><ul>
                      <li>Validación de cambios representativos en un periodo anual.</li>
                    </ul></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group" role="group" aria-label="...">
          <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-------------------------Modal para escalas de riesgos proveedores----------------------------------------------------------------------------->
<div id="ModalRiesgoProv" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Escalas de riesgo</h4>
      </div>
      <div class="modal-body pre-scrollable" id="">
        <div class="row">
          <div class="col-md-8 col-sm-8">
            <table width="100%" class="form">
              <thead>
                <tr>
                  <th colspan="4">Escalas por criterio</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-default">Criterio</th>
                  <th class="alert alert-danger" >Clasificación 3
                    </td>
                  <th class="alert alert-warning">Clasificación 2
                    </td>
                  <th class="alert alert-success">Clasificación 1
                    </td>
                </tr>
                <tr>
                  <td>Jurisdicción</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Promedio compras mensual</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Actividad económica</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Forma de pago</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
                <tr>
                  <td>Tipo de servicio</td>
                  <td>3</td>
                  <td>2</td>
                  <td>1</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-4 col-sm-4">
            <table class="form" width="100%">
              <thead>
                <tr>
                  <th colspan="2">Rangos de riesgo</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-success">Bajo</th>
                  <td>1 - 7</td>
                </tr>
                <tr>
                  <th class="alert alert-warning">Moderado</th>
                  <td>8 - 11</td>
                </tr>
                <tr>
                  <th class="alert alert-danger">Critico</th>
                  <td>12 - 15</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 col-sm-12">
            <table class="form" width="100%">
              <thead>
                <tr>
                  <th colspan="3">Control por escala de riesgo</th>
                </tr>
                <tr>
                  <th>&nbsp;</th>
                  <th>RESPECTO DE LA DEBIDA DILIGENCIA</th>
                  <th>RESPECTO A ACTIVIDADES DE MONITOREO</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="alert alert-danger">Critico</th>
                  <td><ul>
                      <li>Revisión documental, información aportada por el cliente en los procedimiento  de conocimiento.</li>
                      <li>Revalidación en listas restrictivas y/o vinculantes</li>
                      <li>Revisión de procesos judiciales, antecedentes. </li>
                      <li>Consulta en medios de comunicación, Aspectos reputacionales y relaciones comerciales.</li>
                      <li>Actualización de datos generales.</li>
                      <li>Análisis sociopolítico de ubicación de contrapartes: se determinará de la ubicación especifica  y panorama sociopolítico actual (Si aplica).</li>
                      <li>Visitas de reconocimiento (si aplica).(Muestreo aleatorio 5 o más)</li>
                    </ul></td>
                  <td><ul>
                      <li>Seguimiento semestral  con el area financiera respecto a las transacciones de los clientes ubicados en zona de riesgo critico</li>
                      <li>Seguimiento y monitoreo a controles  Semestral.</li>
                    </ul></td>
                </tr>
                <tr>
                  <th class="alert alert-warning">Moderado</th>
                  <td><ul>
                      <li>Revisión documental  de   información aportada por el cliente en los procedimiento  de conocimiento (Muestreo aleatorio hasta 3)</li>
                    </ul></td>
                  <td><ul>
                      <li>Seguimiento y monitoreo a controles anual.</li>
                    </ul></td>
                </tr>
                <tr>
                  <th class="alert alert-success">Bajo</th>
                  <td><ul>
                      <li>Ninguno</li>
                    </ul></td>
                  <td><ul>
                      <li>Validación de cambios representativos en un periodo anual.</li>
                    </ul></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group" role="group" aria-label="...">
          <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!------------------------------------------------------------------------------------------------>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>