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
    <meta charset="utf-8">
    <title>Visores Productividad</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Highcharts -->
    <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
</head>

<body class="bg-light">
    <div class="d-flex flex-column min-vh-100">

        <style>
            @keyframes pulse {
                0% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.5;
                }

                100% {
                    opacity: 1;
                }
            }

            .custom-tabs .nav-link {
                color: #31708f;
                font-size: 14px;
                padding: 10px 20px;
                background-color: transparent;
                border: none;
                border-bottom: 3px solid transparent;
                border-radius: 0;
            }

            .custom-tabs .nav-link:hover {
                border-color: transparent;
                background-color: rgba(255, 255, 255, 0.5);
            }

            .custom-tabs .nav-link.active {
                color: #1a5276;
                font-weight: bold;
                background-color: transparent;
                border-bottom: 3px solid #0ea5e9;
            }

            /* Panel de indicadores */
            .panel-indicador {
                border-radius: 6px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                border: 1px solid #bae6fd;
            }


            .panel-indicador .panel-title {
                background-color: #d9ecf5;
                color: #1a5276;
                padding: 10px 18px;
                font-weight: 700;
                font-size: 0.95rem;
                letter-spacing: 0.5px;
                text-align: left;
                border-bottom: 1px solid #bae6fd;
            }

            .visor-table thead th {
                background-color: #d9ecf5;
                color: #1a5276;
                font-size: 0.78rem;
                text-align: center;
                vertical-align: middle;
                border: 1px solid #1558802;
                padding: 8px 6px;
            }

            .visor-table tbody td {
                font-size: 0.82rem;
                text-align: center;
                vertical-align: middle;
                padding: 7px 6px;
                border: 1px solid #dee2e6;
            }

            .visor-table tbody tr:hover {
                background-color: #f0f8ff;
            }

            .posicion-badge {
                width: 28px;
                height: 28px;
                background: #1a6a9a;
                color: white;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                font-size: 0.8rem;
            }

            .estado-cumple {
                background-color: #28a745;
                color: #fff;
                padding: 3px 10px;
                border-radius: 12px;
                font-size: 0.78rem;
                font-weight: 600;
            }

            .estado-nocumple {
                background-color: #dc3545;
                color: #fff;
                padding: 3px 10px;
                border-radius: 12px;
                font-size: 0.78rem;
                font-weight: 600;
            }

            .prod-cumple {
                color: #28a745;
                font-weight: 700;
            }

            .prod-nocumple {
                color: #dc3545;
                font-weight: 700;
        </style>

        <!-- BARRA DE FILTROS -->
        <div style="background:#f8f9fa; border-bottom:1px solid #dee2e6; padding:6px 16px;">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0 fw-semibold" style="font-size:0.8rem; color:#555;">Oficina:</label>
                    <select id="visor-oficina" class="form-select form-select-sm" style="width:200px;">
                        <option value="">Cargando...</option>
                    </select>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0 fw-semibold" style="font-size:0.8rem; color:#555;">Almacén:</label>
                    <select id="visor-almacen" class="form-select form-select-sm" style="width:160px;">
                        <option value="">-- Seleccione --</option>
                    </select>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label class="mb-0 fw-semibold" style="font-size:0.8rem; color:#555;">Fecha:</label>
                    <input type="date" id="visor-fecha" class="form-control form-control-sm" style="width:150px;">
                </div>
                <button class="btn btn-sm btn-primary" onclick="actualizarTodo()" style="font-size:0.8rem;">&#8635;
                    Actualizar</button>
                <span class="text-muted" id="ultima-actualizacion" style="font-size:0.75rem;"></span>
            </div>
        </div>

        <!-- Cabecera azul clara -->
        <div style="background-color: #d9ecf5; border-bottom: 1px solid #bae6fd;">
            <div class="container-fluid px-3 pt-2">
                <!-- Bootstrap 5 Tabs -->
                <ul class="nav custom-tabs mb-0" id="visorTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="ingreso-tab" data-bs-toggle="tab"
                            data-bs-target="#ingreso-pane" type="button" role="tab" aria-controls="ingreso-pane"
                            aria-selected="true">Ingreso</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="separacion-tab" data-bs-toggle="tab"
                            data-bs-target="#separacion-pane" type="button" role="tab" aria-controls="separacion-pane"
                            aria-selected="false">Separación</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="facturacion-tab" data-bs-toggle="tab"
                            data-bs-target="#facturacion-pane" type="button" role="tab" aria-controls="facturacion-pane"
                            aria-selected="false">Facturación</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="empaque-tab" data-bs-toggle="tab" data-bs-target="#empaque-pane"
                            type="button" role="tab" aria-controls="empaque-pane" aria-selected="false">Empaque</button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="despacho-tab" data-bs-toggle="tab" data-bs-target="#despacho-pane"
                            type="button" role="tab" aria-controls="despacho-pane"
                            aria-selected="false">Despacho</button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contenido -->
        <main class="flex-grow-1 p-4 bg-white">
            <div class="tab-content" id="visorTabsContent">

                <!-- Ingreso Section -->
                <div class="tab-pane fade show active" id="ingreso-pane" role="tabpanel" aria-labelledby="ingreso-tab"
                    tabindex="0">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card h-100 border text-center text-muted p-4 bg-light shadow-sm">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center"
                                    style="min-height: 200px;">
                                    <div class="bg-white rounded-circle p-3 mb-3 shadow-sm border">
                                        <svg style="width: 32px; height: 32px; color: #0ea5e9;" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="fw-bold text-uppercase d-block"
                                        style="font-size: 0.8rem; letter-spacing: 0.1em;">Módulo de Ingreso</span>
                                    <small class="fst-italic mt-1 text-secondary">Consultando base de datos...</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Separacion Section -->
                <div class="tab-pane fade" id="separacion-pane" role="tabpanel" aria-labelledby="separacion-tab"
                    tabindex="0">
                    <div class="panel-indicador">
                        <!-- Título del panel -->
                        <div class="panel-title">Panel de Indicadores de Separación</div>

                        <!-- Tabla de operarios -->
                        <div class="table-responsive">
                            <table class="table visor-table mb-0" id="tabla-separacion">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">Posición</th>
                                        <th>Usuario SAP</th>
                                        <th>% Ítems<br><small style="font-weight:normal;">(60%)</small></th>
                                        <th>% Productos<br><small style="font-weight:normal;">(40%)</small></th>
                                        <th>Pedidos<br>Pendientes</th>
                                        <th>Pedidos<br>Separando</th>
                                        <th>Ítems/Hora</th>
                                        <th>Productividad</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-separacion-body">
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <div class="spinner-border spinner-border-sm text-primary me-2"
                                                role="status"></div>
                                            Seleccione un almacén y presione Actualizar...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Leyenda de cumplimiento -->
                        <div class="d-flex gap-3 px-3 py-2"
                            style="background:#f8f9fa; border-top:1px solid #dee2e6; font-size:0.78rem;">
                            <span><span class="estado-cumple">Cumpliendo</span> &ge; 80%</span>
                            <span><span class="estado-nocumple">No Cumple</span> &le; 79%</span>
                            <span class="ms-auto text-muted fst-italic" id="sep-resumen"></span>
                        </div>

                        <!-- Widgets Inferiores de Separación -->
                        <div class="row g-3 px-3 py-3"
                            style="background-color: #f1f5f9; border-top: 1px solid #bae6fd;">
                            <!-- Pedidos Pendientes por Día (Barras) -->
                            <div class="col-md-4">
                                <div class="bg-white border rounded shadow-sm h-100 p-2">
                                    <div class="text-center"
                                        style="color:#1a5276; font-size:0.85rem; font-weight:600; border-bottom:1px solid #dee2e6; margin-bottom:10px; padding-bottom:5px;">
                                        Pedidos Pendientes por Día
                                    </div>
                                    <div id="chartPedidosDia" style="height:200px;"></div>
                                </div>
                            </div>

                            <!-- Ponderación (Pie) -->
                            <div class="col-md-4">
                                <div class="bg-white border rounded shadow-sm h-100 p-2">
                                    <div class="text-center"
                                        style="color:#1a5276; font-size:0.85rem; font-weight:600; border-bottom:1px solid #dee2e6; margin-bottom:10px; padding-bottom:5px;">
                                        Ponderación
                                    </div>
                                    <div id="chartPonderacion" style="height:200px;"></div>
                                </div>
                            </div>

                            <!-- Hora en que va la Separación -->
                            <div class="col-md-4">
                                <div class="bg-white border rounded shadow-sm h-100 p-3 text-center d-flex flex-column justify-content-center align-items-center"
                                    style="border-top: 4px solid #0ea5e9 !important;">
                                    <div class="text-uppercase fw-bold text-muted mb-3"
                                        style="font-size:0.8rem; letter-spacing: 0.5px;">
                                        Avance de Separación
                                    </div>

                                    <div class="w-100 rounded-3 p-3 mb-3"
                                        style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border: 1px solid #bae6fd;">
                                        <div class="text-uppercase text-secondary fw-semibold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">Hora Actual</div>
                                        <div id="hora-actual-display" class="fw-bold"
                                            style="font-size: 1.5rem; color: #0369a1;">--:-- --</div>
                                    </div>


                                    <div class="w-100 rounded-3 p-3"
                                        style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border: 1px solid #fca5a5;">
                                        <div class="text-uppercase text-danger fw-semibold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">Pedido Más Antiguo</div>
                                        <div id="hora-separacion-display" class="fw-bold"
                                            style="font-size: 1.5rem; color: #b91c1c;">--:-- --</div>
                                        <div id="hora-separacion-antiguo"
                                            class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 mt-2"
                                            style="font-size: 0.75rem; font-weight: 500;">Al día</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- Facturacion Section -->
                <div class="tab-pane fade" id="facturacion-pane" role="tabpanel" aria-labelledby="facturacion-tab"
                    tabindex="0">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card h-100 border text-center text-muted p-4 shadow-sm"
                                style="border-color: #f0f9ff !important;">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center"
                                    style="min-height: 200px;">
                                    <div class="rounded-circle p-3 mb-3" style="background-color: #f0f9ff;">
                                        <svg style="width: 32px; height: 32px; color: #38bdf8;" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="fw-bold text-uppercase d-block"
                                        style="font-size: 0.8rem; letter-spacing: 0.1em;">Módulo de Facturación</span>
                                    <small class="fst-italic mt-1 text-secondary">Cargando indicadores...</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empaque Section -->
                <div class="tab-pane fade" id="empaque-pane" role="tabpanel" aria-labelledby="empaque-tab" tabindex="0">
                    <div class="bg-white border rounded shadow-sm overflow-hidden mb-4 p-3"
                        style="border-color: #e5e7eb !important;">
                        <h5 class="fw-bold text-dark mb-3" style="font-size:1.1rem; color:#1a5276 !important;">
                            Panel de Indicadores de Empaque
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered mb-0 visor-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">Posición</th>
                                        <th style="text-align: left; width: 17%;">Usuario SAP</th>
                                        <th style="width: 10%;">Items Empacados<br><small class="fw-normal text-muted"
                                                style="font-size: 0.65rem;">(50%)</small></th>
                                        <th style="width: 10%;">Unidades Empacadas<br><small
                                                class="fw-normal text-muted" style="font-size: 0.65rem;">(20%)</small>
                                        </th>
                                        <th style="width: 10%;">Facturas Empacadas<br><small
                                                class="fw-normal text-muted" style="font-size: 0.65rem;">(30%)</small>
                                        </th>
                                        <th style="width: 10%;">Ítems/Hora</th>
                                        <th style="width: 10%;">Pedidos Pendientes</th>
                                        <th style="width: 10%;">Pedidos +3 Horas</th>
                                        <th style="width: 9%;">Productividad</th>
                                        <th style="width: 9%;">Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-empaque-body">
                                    <!-- Inyectado via JS -->
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3 d-flex justify-content-between align-items-center" style="font-size:0.85rem;">
                            <!-- Leyenda Izquierda -->
                            <div>
                                <span class="badge"
                                    style="background-color: #28a745; border-radius: 12px; padding: 5px 12px;">Cumpliendo</span>
                                <span class="text-muted fw-semibold ms-1 me-3">&ge; 80%</span>
                                <span class="badge"
                                    style="background-color: #dc3545; border-radius: 12px; padding: 5px 12px;">No
                                    Cumple</span> <span class="text-muted fw-semibold ms-1">&le; 79%</span>
                            </div>
                            <!-- Consolidado Derecha -->
                            <div class="text-muted fst-italic" id="emp-resumen">
                                <!-- Ej: 4 operarios | 0 cumpliendo | 4 no cumplen -->
                            </div>
                        </div>

                        <!-- Fila de Gráficos Abajo -->
                        <div class="row g-4 mt-2">
                            <!-- Ponderación Chart -->
                            <div class="col-md-4">
                                <div class="bg-white border rounded shadow-sm h-100 p-2 text-center d-flex flex-column">
                                    <div
                                        style="color:#1a5276; font-size:0.85rem; font-weight:600; border-bottom:1px solid #dee2e6; margin-bottom:10px; padding-bottom:5px;">
                                        Ponderación Empaque
                                    </div>
                                    <div class="flex-grow-1 position-relative d-flex justify-content-center align-items-center"
                                        style="min-height: 150px;">
                                        <div id="chartPonderacionEmpaque" style="width:100%; height:100%;"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pedidos Pendientes por Día Chart -->
                            <div class="col-md-4">
                                <div class="bg-white border rounded shadow-sm h-100 p-2 text-center d-flex flex-column">
                                    <div
                                        style="color:#1a5276; font-size:0.85rem; font-weight:600; border-bottom:1px solid #dee2e6; margin-bottom:10px; padding-bottom:5px;">
                                        Pedidos Pendientes (Empaque) por Día
                                    </div>
                                    <div class="flex-grow-1 position-relative d-flex justify-content-center align-items-center"
                                        style="min-height: 150px;">
                                        <div id="chartPedidosDiaEmpaque" style="width:100%; height:100%;"></div>
                                        <div id="spinner-pedidos-empaque" class="position-absolute"
                                            style="display:none;">
                                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Hora en que va el empaque -->
                            <div class="col-md-4">
                                <div class="bg-white border rounded shadow-sm h-100 p-3 text-center d-flex flex-column justify-content-center align-items-center"
                                    style="border-top: 4px solid #f59e0b !important;">
                                    <div class="text-uppercase fw-bold text-muted mb-3"
                                        style="font-size:0.8rem; letter-spacing: 0.5px;">
                                        Avance de Empaque
                                    </div>

                                    <div class="w-100 rounded-3 p-3 mb-3"
                                        style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 1px solid #fde68a;">
                                        <div class="text-uppercase text-secondary fw-semibold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">Hora Actual</div>
                                        <div id="empaque-hora-actual" class="fw-bold"
                                            style="font-size: 1.5rem; color: #b45309;">--:-- --</div>
                                    </div>

                                    <div class="w-100 rounded-3 p-3"
                                        style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border: 1px solid #fca5a5;">
                                        <div class="text-uppercase text-danger fw-semibold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">Pedido Más Antiguo</div>
                                        <div id="empaque-hora-antiguo-display" class="fw-bold"
                                            style="font-size: 1.5rem; color: #b91c1c;">--:-- --</div>
                                        <div id="empaque-hora-antiguo-badge"
                                            class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 mt-2"
                                            style="font-size: 0.75rem; font-weight: 500;">Al día</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Despacho Section -->
                <div class="tab-pane fade" id="despacho-pane" role="tabpanel" aria-labelledby="despacho-tab"
                    tabindex="0">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card h-100 border text-center text-muted p-4 shadow-sm"
                                style="border-color: #f0f9ff !important;">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center"
                                    style="min-height: 200px;">
                                    <div class="rounded-circle p-3 mb-3" style="background-color: #f0f9ff;">
                                        <svg style="width: 32px; height: 32px; color: #38bdf8;" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="fw-bold text-uppercase d-block"
                                        style="font-size: 0.8rem; letter-spacing: 0.1em;">Módulo de Despacho</span>
                                    <small class="fst-italic mt-1 text-secondary">Cargando indicadores...</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php echo (rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php echo (rand()); ?>"></script>
<!-- Bootstrap 5 JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
<script type="text/javascript" src="../controllers/visoresProductividad.js?<?php echo (rand()); ?>"></script>

</html>