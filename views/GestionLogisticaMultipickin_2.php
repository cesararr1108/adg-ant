<?php 
  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT");
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>  
<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Gestion Logistica</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- jQuery UI 1.13 CSS -->
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/smoothness/jquery-ui.css">

  <!-- SweetAlert2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="../resources/css/Animate.css">
  <link rel="stylesheet" href="../resources/css/BootstrapTabs.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- jQuery 3.7 -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <!-- jQuery UI 1.13 -->
  <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

  <!-- Custom JS -->
  <script src="../lib/js/funciones.js"></script>
  <script src="../lib/js/jquery.uitablefilter.js"></script>

  <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- jQuery (si no lo tienes aún) --> 
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script src="../controllers/GestionLogisticaMultipickin_2.js"></script>

  <style>
    .badge-custom {
      background-color: #FF4D70;
      color: white;
    }
     .btn-group-sm_filtro .btn {
        font-size: 14px; /* Aumenta aquí el tamaño */
        padding: 6px 10px; /* Opcional, ajustar padding si es necesario */
    }
</style>

</head>
<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina_temp" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>

<!-- Card Structure -->
<div class="card mt-4">
  <div class="card-header bg-info text-white">
    <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
      <li class="nav-item">
        <a class="nav-link active" id="gestion-tab" data-bs-toggle="tab" href="#DvGestionLogistica" role="tab">Gestión Logística</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="prioridad-tab" data-bs-toggle="tab" href="#DvPrioridadOT" role="tab">Prioridad OT <span class="badge bg-danger" id="n_prog"></span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="auditoria-tab" data-bs-toggle="tab" href="#DvAuditoria" role="tab">Auditoría</a>
      </li>
    </ul>
  </div>

  <div class="card-body">
    <div class="tab-content" id="myTabContent">

      <!-- Gestión Logística Tab -->
      <div class="tab-pane fade show active" id="DvGestionLogistica" role="tabpanel">
        <div class="container-fluid my-3">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-truck"></i> GESTIÓN LOGÍSTICA MULTIPICKING</h5>
            </div>
            <div class="card-body">
            <table class="table table-bordered table-hover"> 
            <tbody>
              <tr>
                <td>Oficina</td>
                <td><select id="oficina" class="form-select"></select></td>
              </tr>
              <tr>
                <td>Almacen</td>
                <td><select id="almacen" class="form-select"></select></td>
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
                        <div class="btn-group btn-group-sm_filtro" role="group" aria-label="...">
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
                  <button class="btn btn-success" onClick="Exportar_estado_picking();">Exportar CSV</button>
                </td>
              </tr>
            </tbody>
          </table>
            </div>
          <div id="result"></div>
          </div>
        </div>
      </div>

      <!-- Auditoría Tab -->
      <div class="tab-pane fade" id="DvAuditoria" role="tabpanel">
        <div class="container-fluid my-3">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> AUDITORÍA</h5>
            </div>
            <div class="card-body">
              <table class="table table-bordered table-hover"> 
                <tbody>
                  <tr>
                    <td>Oficina</td>
                    <td><select id="oficina_audit" class="form-select"></select></td>
                  </tr>
                  <tr>
                    <td>Almacen</td>
                    <td><select id="almacen_audit" class="form-select"></select></td>
                  </tr>
                  <tr>
                    <td>Fecha Inicial</td>
                    <td><input type="text" id="fh_ini_audit" class="form-control"></td>
                  </tr>
                  <tr>
                    <td>Fecha Final</td>
                    <td><input type="text" id="fh_fin_audit" class="form-control"></td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <button class="btn btn-info" onClick="Consultar_auditoria();">Consultar</button>
                      <button class="btn btn-success" onClick="fnExcelReport('td_result_audit');">Exportar</button>
                      <button class="btn btn-success" onClick="Exportar_auditoria();">Exportar CSV</button>
                      <button class="btn btn-primary" onClick="GuardarAuditables();">Guardar Auditables</button>
                      <button class="btn btn-warning" onClick="ConsultarReporteAuditoria();">Reporte Auditoría</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div id="result_audit"></div>
          </div>
        </div>
      </div>

      <!-- Prioridad OT Tab -->
      <div class="tab-pane fade" id="DvPrioridadOT" role="tabpanel">
        <div class="container-fluid my-3">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-sort-numeric-up-alt"></i> ASIGNACION PRIORIDAD OTG</h5>
            </div>
            <div class="card-body">
                    <table class="table table-bordered table-hover"> 
                    <tbody>
                    <tr>
                        <td>Oficina</td>
                        <td><select id="oficina_po" class="form-select"></select></td>
                    </tr>
                    <tr>
                        <td>Almacen</td>
                        <td><select id="almacen_po" class="form-select"></select></td>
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
                        <td colspan="2">
                            <div class="mb-3">
                            <label for="multiple-select-zona" class="form-label">Seleccionar Zona</label>
                            <select class="form-select" id="multiple-select-zona" data-placeholder="Seleccionar Zona" multiple>
                                <!-- Aquí van las opciones dinámicas -->
                            </select>
                            </div>
                        </td>
                        </tr>

                        <tr>
                        <td colspan="2">
                            <div class="mb-3">
                            <label for="hora" class="form-label">Selecciona la hora</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                <input type="time" class="form-control" id="hora" name="hora">
                            </div>
                            </div>
                        </td>
                        </tr>

                        <tr>
                        <td colspan="2">
                        <div class="mb-3">
                            <label for="txtCliente" class="form-label">Seleccione el cliente</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="txtCliente" name="txtCliente" placeholder="Buscar cliente">
                                <button class="btn btn-warning" type="button" id="btnClear">
                                    <i class="bi bi-eraser-fill"></i>
                                </button>
                                <input type="hidden" class="form-control" id="Cliente" name="Cliente" placeholder="Código SAP" readonly> 
                            </div>
                        </div>
                        </td>
                        </tr> 
                        <tr>
  <td colspan="2">
    <div class="mb-3">
      <label for="txtCliente" class="form-label">Clientes ESPECIALES</label>
      <div class="row">
        <div class="col-6">
        <button class="btn btn-success w-100" onClick="Filtrodroparis();">DROPARIS</button> 
        <!--<button class="btn btn-success w-100" onClick="Filtrodroparis();">DROPARIS</button>--> 
        </div>
        <div class="col-6"> 
        <button class="btn btn-info w-100" onClick="Filtrocopifam();">COPIFAM</button> 
       <!-- <button class="btn btn-info w-100" onClick="Filtrocopifam();">COPIFAM</button> -->
        </div>
      </div>
    </div>
  </td>
</tr>

                        <td colspan="2">
                        <button class="btn btn-info" onClick="Consultar_ot_sin_iniciar();">Consultar</button>
                        <button class="btn btn-warning" id="asignarPrioridadBtn">ASIGNAR PRIORIDAD</button>
                        <button class="btn btn-danger" id="asignarSeparadorBtn">ASIGNAR SEPARADOR</button>
                        </td>
                    </tr>
                    
                    </tbody>
                </table>
            </div>
            </div>
            </div>
        <div class="container-fluid my-3">
          <div class="card shadow-sm"> 
            <div class="card-body" id="result_sin_iniciar"></div>
            </div>
          </div>
        </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    // Cuando se haga clic en la pestaña de Auditoría, inicializa los selectores
    $('#auditoria-tab').on('click', function() {
        // Reutilizar las mismas funciones que cargan los datos en la pestaña de Prioridad OT
        // Suponiendo que existen funciones que cargan oficina_po y almacen_po
        
        // Copiar los valores del selector de oficina de prioridad OT
        $('#oficina_po option').each(function() {
            var value = $(this).val();
            var text = $(this).text();
            // Añadir la opción si no existe ya
            if($('#oficina_audit option[value="' + value + '"]').length === 0) {
                $('#oficina_audit').append(new Option(text, value));
            }
        });
        
        // Copiar los valores del selector de almacén de prioridad OT
        $('#almacen_po option').each(function() {
            var value = $(this).val();
            var text = $(this).text();
            // Añadir la opción si no existe ya
            if($('#almacen_audit option[value="' + value + '"]').length === 0) {
                $('#almacen_audit').append(new Option(text, value));
            }
        });
        
        // Inicializar datepickers para fechas
        $("#fh_ini_audit, #fh_fin_audit").datepicker({
            dateFormat: 'yy-mm-dd'
        });
    });
});

// Función para la consulta de auditoría que usa el endpoint LISTAR_FACTURAS_AUDITABLES
function Consultar_auditoria() {
    var oficina = $("#oficina_audit").val();
    var almacen = $("#almacen_audit").val();
    var fh_ini = $("#fh_ini_audit").val();
    var fh_fin = $("#fh_fin_audit").val();
    
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al consultar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
        },
        beforeSend: function() {
            LoadImg('Cargando información de auditoría');
        },
        data: {
            op: "LISTAR_FACTURAS_AUDITABLES",
            fh_ini: fh_ini,
            fh_fin: fh_fin,
            almacen: almacen
        },
        async: true,
        success: function(data) {
            if (data && data.length > 0) {
                // Construir tabla con los resultados
                var tabla = '<table class="table table-bordered table-hover table-sm align-middle text-center" id="td_result_audit">' +
                            '<thead class="table-primary">' +
                            '<tr>' +
                            '<th scope="col" class="align-middle text-center">SELECCIONAR</th>' +
                            '<th scope="col" class="align-middle text-center">OT</th>' +
                            '<th scope="col" class="align-middle text-center">ALMACÉN</th>' +
                            '<th scope="col" class="align-middle text-center">CANTIDAD</th>' +
                            '<th scope="col" class="align-middle text-center">SKUs</th>' +
                            '<th scope="col" class="align-middle text-center">ESTADO</th>' +
                            '</tr>' +
                            '</thead>' +
                            '<tbody>';

                for (var i = 0; i < data.length; i++) {
                    // Verificar si AUDITAR existe y es igual a 1 para marcar el checkbox
                    var isChecked = (data[i].AUDITAR && data[i].AUDITAR == 'S') ? 'checked' : '';
                    
                    // Determinar el texto del estado según el valor numérico
                    var estadoTexto = '';
                    if (data[i].ESTADO == 1) {
                        estadoTexto = 'SEPARANDO';
                    } else if (data[i].ESTADO == 2) {
                        estadoTexto = 'EN BANDA';
                    } else if (data[i].ESTADO == 3) {
                        estadoTexto = 'CONSOLIDANDO';
                    } else {
                        estadoTexto = 'N/A';
                    }
                    
                    tabla += '<tr>' +
                        '<td><input type="checkbox" class="form-check-input audit-row-check" value="' + data[i].OT + '" ' + isChecked + '></td>' +
                        '<td>' + data[i].OT + '</td>' +
                        '<td>' + data[i].almacen + '</td>' +
                        '<td>' + data[i].CANTIDAD + '</td>' +
                        '<td>' + data[i].SKUS + '</td>' +
                        '<td>' + estadoTexto + '</td>' +
                        '</tr>';
                }

                tabla += '</tbody></table>';
                $("#result_audit").html(tabla);
            } else {
                $("#result_audit").html('<div class="alert alert-info text-center py-3"><i class="bi bi-info-circle me-2"></i>No se encontraron registros con los filtros seleccionados</div>');
            }
        }
    }).always(function() {
        UnloadImg();
    });
}

// Función para exportar datos de auditoría en formato CSV
function Exportar_auditoria() {
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al exportar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
        },
        beforeSend: function() {
            LoadImg('Preparando exportación');
        },
        data: {
            op: "LISTAR_FACTURAS_AUDITABLES",
            fh_ini: $("#fh_ini_audit").val(),
            fh_fin: $("#fh_fin_audit").val(),
            almacen: $("#almacen_audit").val()
        },
        async: true,
        success: function(data) {
            if (data && data.length > 0) {
                // Convertir los datos JSON a formato CSV
                let csv = convertirJSONaCSV(data);
                // Crear un objeto Blob con el contenido CSV
                let blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                // Crear un objeto URL para el Blob
                let url = URL.createObjectURL(blob);
                // Crear un enlace de descarga
                $('<a>', {
                    href: url,
                    download: 'datos_auditoria.csv',
                    style: 'display: none;'
                }).appendTo('body')[0].click();
                // Liberar el objeto URL
                URL.revokeObjectURL(url);
            } else {
                Swal.fire({
                    title: 'Sin datos',
                    text: 'No hay datos disponibles para exportar con los filtros seleccionados',
                    icon: 'info'
                });
            }
        }
    }).always(function() {
        UnloadImg();
    });
}
// Función para consultar el reporte general de auditoría
function ConsultarReporteAuditoria() {
    var oficina = $("#oficina_audit").val();
    var fh_ini = $("#fh_ini_audit").val();
    var fh_fin = $("#fh_fin_audit").val();
    
    if (!fh_ini || !fh_fin) {
        Swal.fire({
            title: 'Error',
            text: 'Por favor seleccione un rango de fechas',
            icon: 'error'
        });
        return;
    }
    
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al consultar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
        },
        beforeSend: function() {
            LoadImg('Cargando reporte de auditoría');
        },
        data: {
            op: "REPORTES_AUDITORIA_GENERAL",
            fh_ini: fh_ini,
            fh_fin: fh_fin,
            ofi_sep: oficina
        },
        async: true,
        success: function(data) {
            console.log(data);
            if (data && data.length > 0) {
                // Construir tabla con los resultados
                var tabla = '<table class="table table-bordered table-hover table-sm align-middle text-center" id="td_reporte_audit_general">' +
                            '<thead class="table-primary">' +
                            '<tr>' +
                            '<th scope="col">AUDITORÍA</th>' +
                            '<th scope="col">FACTURA</th>' +
                            '<th scope="col">DIFERENCIA</th>' +
                            '<th scope="col">AUDITA</th>' +
                            '<th scope="col">USUARIO</th>' +
                            '<th scope="col">FECHA INICIO</th>' +
                            '<th scope="col">FECHA FIN</th>' +
                            '<th scope="col">NOVEDADES</th>' +
                            '<th scope="col">ACCIÓN</th>' +
                            '</tr>' +
                            '</thead>' +
                            '<tbody>';

                for (var i = 0; i < data.length; i++) {
                    // Verificar si tiene novedades para determinar la clase de la fila y el texto
                    var tieneNovedades = data[i].TIENE_NOVEDAD === 'S';
                    var rowClass = tieneNovedades ? 'class="table-warning"' : '';
                    var textoNovedad = tieneNovedades ? 
                        '<div style="padding:8px; font-size:16px; font-weight:bold; border-radius:8px; background-color:#dc3545; color:white; display:inline-block; width:100%;">SÍ</div>' : 
                        '<div style="padding:8px; font-size:16px; font-weight:bold; border-radius:8px; background-color:#198754; color:white; display:inline-block; width:100%;">NO</div>';
                    
                    tabla += '<tr ' + rowClass + '>' +
                        '<td>' + data[i].NUMERO_AUDITORIA + '</td>' +
                        '<td>' + data[i].NUMERO_FACTURA + '</td>' +
                        '<td>' + data[i].DIFERENCIA + '</td>' +
                        '<td>' + data[i].AUDITA + '</td>' +
                        '<td>' + data[i].LOGIN + '</td>' +
                        '<td>' + data[i].FECHA_INICIO + '</td>' +
                        '<td>' + data[i].FECHA_FIN + '</td>' +
                        '<td>' + textoNovedad + '</td>' +
                        '<td><button class="btn btn-sm btn-info" onclick="VerDetalleAuditoria(\'' + data[i].NUMERO_AUDITORIA + '\');">Ver Detalle</button></td>' +
                        '</tr>';
                }

                tabla += '</tbody></table>' +
                        '<div class="mt-3">' +
                        '<button class="btn btn-success" onClick="fnExcelReport(\'td_reporte_audit_general\');">Exportar a Excel</button>' +
                        '</div>';
                        
                $("#result_audit").html(tabla);
            } else {
                $("#result_audit").html('<div class="alert alert-info text-center py-3"><i class="bi bi-info-circle me-2"></i>No se encontraron registros de auditorías</div>');
            }
        }
    }).always(function() {
        UnloadImg();
    });
}

// Función para ver el detalle de una auditoría
function VerDetalleAuditoria(numeroAuditoria) {
    // Primero obtenemos el detalle principal de la auditoría
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al consultar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
        },
        beforeSend: function() {
            LoadImg('Cargando detalle de auditoría');
        },
        data: {
            op: "REPORTES_AUDITORIA_DETALLE",
            auditoria: numeroAuditoria
        },
        async: true,
        success: function(dataDetalle) {
            if (dataDetalle && dataDetalle.length > 0) {
                // Ahora obtenemos el log de auditoría para verificar novedades
                $.ajax({
                    type: "POST",
                    encoding: "UTF-8",
                    url: "../models/GestionLogisticaMultipickin.php",
                    dataType: "json",
                    error: function(OBJ, ERROR, JQERROR) {
                        console.error('Error al consultar log:', ERROR, JQERROR);
                        // Continuamos con los datos de detalle aunque falle el log
                        mostrarDetalleAuditoria(dataDetalle, numeroAuditoria, []);
                    },
                    data: {
                        op: "REPORTES_AUDITORIA_LOG",
                        auditoria: numeroAuditoria
                    },
                    async: true,
                    success: function(dataLog) {
                        // Procesar ambos conjuntos de datos
                        mostrarDetalleAuditoria(dataDetalle, numeroAuditoria, dataLog || []);
                    }
                });
            } else {
                $("#result_audit").html('<div class="alert alert-info text-center py-3"><i class="bi bi-info-circle me-2"></i>No se encontraron detalles para esta auditoría</div>');
                UnloadImg();
            }
        }
    });
}

// Función auxiliar para mostrar el detalle con el log integrado
function mostrarDetalleAuditoria(dataDetalle, numeroAuditoria, dataLog) {
    // Procesamos el log para identificar las novedades
    var materialesConNovedad = {};
    var mensajesNovedad = {};
    var fechasNovedad = {};
    
    // Procesamos el log para identificar novedades por código de material
    if (dataLog && dataLog.length > 0) {
        // Ordenamos el log por fecha antes de procesarlo
        dataLog.sort(function(a, b) {
            // Procesar el formato de fecha de forma segura
            var fechaA = a.FECHA ? String(a.FECHA) : '';
            var fechaB = b.FECHA ? String(b.FECHA) : '';
            return fechaA.localeCompare(fechaB);
        });
        
        dataLog.forEach(function(logItem) {
            // Necesitamos verificar si hay novedades según el ESTADO
            if (logItem.ESTADO && logItem.ESTADO !== 'BIEN PRODUCTO CORRECTO') {
                // Extraemos el código real del material (puede no tener el primer dígito en el log)
                var codigoLog = logItem.CODIGO_MATERIAL;
                
                // Buscamos el material en los detalles que coincida, considerando que puede faltar el primer dígito
                dataDetalle.forEach(function(detalleItem) {
                    var codigoDetalle = detalleItem.CODIGO_MATERIAL;
                    var codigoSinPrimerDigito = codigoDetalle.substring(1);
                    
                    // Verificamos si coincide el código completo o sin el primer dígito
                    if (codigoDetalle === codigoLog || codigoSinPrimerDigito === codigoLog) {
                        materialesConNovedad[codigoDetalle] = true;
                        
                        // Agregamos el mensaje de novedad con su fecha
                        if (!mensajesNovedad[codigoDetalle]) {
                            mensajesNovedad[codigoDetalle] = [];
                            fechasNovedad[codigoDetalle] = [];
                        }
                        
                        // Formateamos la fecha para mostrarla de forma segura
                        var fechaFormateada = '';
                        if (logItem.FECHA) {
                            try {
                                // Intentar formatear la fecha si es posible
                                var fechaStr = String(logItem.FECHA);
                                
                                // Si es un formato ISO como el que mostraste, intentamos extraer las partes directamente
                                if (fechaStr.includes('T')) {
                                    // Formato ISO
                                    var partes = fechaStr.split('T');
                                    var fecha = partes[0];
                                    var hora = partes[1].split('.')[0];
                                    fechaFormateada = fecha + ' ' + hora;
                                } else if (fechaStr.includes('-')) {
                                    // Otro formato con guiones
                                    fechaFormateada = fechaStr.replace('T', ' ').split('.')[0];
                                } else {
                                    // Si no podemos procesarla, la mostramos tal cual
                                    fechaFormateada = fechaStr;
                                }
                            } catch (e) {
                                // Si hay algún error, mostramos la fecha sin procesar
                                fechaFormateada = String(logItem.FECHA);
                            }
                        }
                        
                        mensajesNovedad[codigoDetalle].push(logItem.ESTADO);
                        fechasNovedad[codigoDetalle].push(fechaFormateada);
                    }
                });
            }
        });
    }
    
    // Verificamos si hubo novedades en general
    var huboNovedades = Object.keys(materialesConNovedad).length > 0;
    
    // Construir tabla con los resultados del detalle
    var tabla = '<div class="mb-3">' +
               '<button class="btn btn-secondary" onclick="ConsultarReporteAuditoria();">Volver al Reporte General</button>' +
               '</div>';
    
    // Si hubo novedades, mostramos una alerta
    if (huboNovedades) {
        tabla += '<div class="alert alert-warning mb-3" style="font-size:16px; padding:15px;">' +
                '<strong><i class="bi bi-exclamation-triangle-fill" style="font-size:22px; margin-right:8px;"></i> ATENCIÓN:</strong> ' +
                'Esta auditoría presentó novedades durante el proceso. Revise los productos resaltados en rojo.' +
                '</div>';
    }
    
    tabla += '<h5>Detalle de Auditoría #' + numeroAuditoria + ' - Factura: ' + dataDetalle[0].NUMERO_FACTURA + '</h5>' +
               '<table class="table table-bordered table-hover table-sm align-middle text-center" id="td_reporte_audit_detalle">' +
                '<thead class="table-info">' +
                '<tr>' +
                '<th scope="col">POSICIÓN</th>' +
                '<th scope="col">CÓDIGO</th>' +
                '<th scope="col">MATERIAL</th>' +
                '<th scope="col">CANTIDAD</th>' +
                '<th scope="col">AUDITADA</th>' +
                '<th scope="col">DIFERENCIA</th>' +
                '<th scope="col">NOVEDAD</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody>';

    for (var i = 0; i < dataDetalle.length; i++) {
        var codigoMaterial = dataDetalle[i].CODIGO_MATERIAL;
        var tieneNovedad = materialesConNovedad[codigoMaterial];
        var rowClass = tieneNovedad ? 'class="table-danger"' : 
                       (dataDetalle[i].DIFERENCIA > 0 ? 'class="table-warning"' : '');
        
        // Formateamos los mensajes de novedad si existen
        var novedadHTML = '';
        if (tieneNovedad && mensajesNovedad[codigoMaterial]) {
            novedadHTML = '<div style="background-color:#fff3cd; border-left:5px solid #dc3545; padding:8px; text-align:left; border-radius:5px;">';
            mensajesNovedad[codigoMaterial].forEach(function(mensaje, idx) {
                if (idx > 0) novedadHTML += '<hr style="margin:5px 0;">';
                novedadHTML += '<div>' +
                    '<span class="fw-bold">' + fechasNovedad[codigoMaterial][idx] + ':</span> ' +
                    '<i class="bi bi-exclamation-triangle-fill text-danger" style="margin-right:5px;"></i> ' + 
                    mensaje + '</div>';
            });
            novedadHTML += '</div>';
        }
        
        tabla += '<tr ' + rowClass + '>' +
            '<td>' + dataDetalle[i].POSICION_FACTURA + '</td>' +
            '<td>' + codigoMaterial + '</td>' +
            '<td class="text-start">' + dataDetalle[i].DESCRIPCION_MATERIAL + '</td>' +
            '<td>' + dataDetalle[i].CANTIDAD + '</td>' +
            '<td>' + dataDetalle[i].CANTIDAD_AUDITADA + '</td>' +
            '<td>' + dataDetalle[i].DIFERENCIA + '</td>' +
            '<td>' + novedadHTML + '</td>' +
            '</tr>';
    }

    tabla += '</tbody></table>' +
            '<div class="mt-3">' +
            '<button class="btn btn-success" onClick="fnExcelReport(\'td_reporte_audit_detalle\');">Exportar a Excel</button>' +
            '</div>';
            
    $("#result_audit").html(tabla);
    UnloadImg();
}
</script>
</html>
