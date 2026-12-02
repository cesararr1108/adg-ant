<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
include('../models/funciones.php');
// include('../lib/librerias_cabecera.php'); // Comentado hasta verificar si existe
session_start();
Redireccionar();
?> 
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de indicadores Multipicking</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    
    <!-- Los controladores JS se cargan al final del documento para mejor rendimiento -->
</head>

<body>

    <input type="hidden" value="<?php if (!empty($_SESSION["ses_OfcVentas"])) { echo  $_SESSION["ses_OfcVentas"]; } ?>" id="oficina" readonly>
    <input type="hidden" id="Organizacion" value="" readonly>

    <div class="container py-4">

        <!-- Título -->
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="fw-bold">REPORTE DE RESULTADOS SEPARADOR</h1>
            </div>
        </div>

        <!-- Almacén Selector -->
        <div class="row mb-3">
            <div class="col-md-8">
                <div class="input-group">
                    <label class="input-group-text" for="Almacen">ALMACÉN:</label>
                    <select id="Almacen" class="form-select">
                        <option value="D01">Alm. Monteria</option>
                        <option value="C01">Alm. Cartagena</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">Fecha Inicial:</span>
                    <input type="text" id="fhIni" class="form-control" readonly>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">Fecha Final:</span>
                    <input type="text" id="fhFin" class="form-control" readonly>
                </div>
            </div>
        </div>

        <!-- Valores para bonificaciones -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Bolsa de liquidación para bonificaciones</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-primary text-white">Separación $</span>
                                    <input type="number" id="bonificacionSeparacion" class="form-control" value="390258" min="0" step="10000">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-warning text-dark">Consolidación $</span>
                                    <input type="number" id="bonificacionConsolidacion" class="form-control" value="292693" min="0" step="10000">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-success text-white">Empaque $</span>
                                    <input type="number" id="bonificacionEmpaque" class="form-control" value="260171" min="0" step="10000">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col">
                <button type="button" class="btn btn-primary" onclick="Indicador_separacion()">Separacion</button>
                <button type="button" class="btn btn-warning" onclick="Indicador_consolidacion()">Consolidacion</button>
                <button type="button" class="btn btn-success" onclick="Indicador_empaque()">Empaque</button>
                <button type="button" class="btn btn-info" onclick="Indicador_saturacion()">SATURACION</button>
                <!--<button type="button" class="btn btn-info" id="btnProductividadProceso">Productividad por Proceso</button>-->
                <div class="btn-group">
                    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        TIEMPO EN COLA
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" id="btnTiempoColaSeparacion" href="#">SEPARACIÓN</a></li>
                        <li><a class="dropdown-item" id="btnTiempoColaConsolidacion" href="#">CONSOLIDACIÓN</a></li>
                        <li><a class="dropdown-item" id="btnTiempoColaEmpaque" href="#">EMPAQUE</a></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-purple" id="btnProductividadSubproceso">Productividad por Subproceso</button>
                <button type="button" class="btn btn-danger" onclick="ejecutarSecuencial()">Ejecutar Todo Secuencial</button>
            </div>
        </div>

        <!-- AQUÍ INICIO DE CARD CON TABS -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white"> 
            </div>

            <div class="card-body">
                <div class="tab-content" id="myTabContent">

                    <!-- Gestión Logística Tab -->
                    <div class="" id="DvSeparacion" role="tabpanel">
                        <div class="container-fluid my-3">
                            <div class="card shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-truck"></i> Gestión Logística</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Contenedores para las tablas -->
                                    <div id="tabla_medicion_separacion"></div>
                                    <div id="tabla_medicion_consolidacion"></div>
                                    <div id="tabla_medicion_empaque"></div>
                                    <div id="tabla_productividad_subproceso"></div>
                                    <div id="tabla_saturacion"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- FIN DE CARD CON TABS -->

    </div>

    <!-- jQuery primero (requerido para DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <!-- jQuery UI (necesario para datepicker) -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.sheetjs.com/xlsx-0.19.3/package/dist/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    
    <!-- Archivos JavaScript propios -->
    <script src="../controllers/Formulas_Indicadores_Multipicking.js"></script>
    <script src="../controllers/IndicadoresMultipicking.js"></script>

</body>

</html>
