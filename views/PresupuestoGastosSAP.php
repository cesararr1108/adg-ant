<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT");
include('../models/funciones.php');
/**
 * Vista: PresupuestoGastosSAP
 * Interfaz de usuario para consultar presupuestos de gastos SAP y gestionar autorizaciones
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuesto Gastos SAP</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 (más rápido y moderno) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
        }
        
        .main-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 20px;
        }
        
        .page-title {
            color: #2c3e50;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
            font-size: 1.75rem;
        }
        
        .btn-ejecutar {
            background-color: #0d6efd;
            border: none;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-ejecutar:hover {
            background-color: #0b5ed7;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }
        
        .btn-ejecutar:active {
            background-color: #0a58ca;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        /* Loading styles */
        #Bloquear {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
        }
        
        .centrado-porcentual {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
            z-index: 9999;
            text-align: center;
        }
        
        .centrado-porcentual figure {
            margin-bottom: 15px;
        }
        
        .centrado-porcentual figcaption {
            color: #333;
            font-weight: 600;
            margin-top: 10px;
        }
        
        /* Estilos para pestañas */
        .nav-tabs .nav-link:not(.active) {
            color: #495057 !important;
            background-color: #d6d8db !important;
            border-color: #adb5bd !important;
            font-weight: 500;
        }
        
        .nav-tabs .nav-link:not(.active):hover {
            color: #343a40 !important;
            background-color: #c4c8cc !important;
            border-color: #adb5bd !important;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
        }
        
        /* Estilos para tablas de autorizaciones */
        .size-13 { font-size: 13px; }
        .size-14 { font-size: 14px; }
        .size-th {
            font-size: 12.5px;
            font-weight: 400;
            color: #055160 !important;
        }
        .vertical { vertical-align: middle; }
        .bag-info { background-color: #cff4fc !important; }
        .no-wrap {
            padding: 0;
            line-height: 2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <!-- Loading overlay -->
    <div id="Bloquear"></div>
    <div class="centrado-porcentual"></div>
    
    <!-- Inputs ocultos para sesión -->
    <input type="hidden" id="Rol" value="<?php echo (!empty($_SESSION['ses_RolesId'])) ? $_SESSION['ses_RolesId'] : '0'; ?>" readonly>
    <input type="hidden" id="usuario" value="<?php echo (!empty($_SESSION['ses_Login'])) ? $_SESSION['ses_Login'] : ''; ?>" readonly>
    
    <div class="container-fluid mt-3">
        <div class="alert alert-info d-flex align-items-center">
            <i class="bi bi-graph-up-arrow fa-2x me-3"></i>
            <div>
                <h5 class="mb-0">PRESUPUESTO GASTOS SAP</h5>
                <small>Consulta de presupuestos y gestión de autorizaciones</small>
            </div>
        </div>
        
        <div class="card shadow">
            <div class="card-header card-header-custom">
                <ul class="nav nav-tabs card-header-tabs" id="mainTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-presupuestos" data-bs-toggle="tab" data-bs-target="#panel-presupuestos" type="button" role="tab">
                            <i class="bi bi-cash-stack"></i> Presupuestos
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-autorizaciones" data-bs-toggle="tab" data-bs-target="#panel-autorizaciones" type="button" role="tab">
                            <i class="fa-solid fa-check"></i> Autorizaciones
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-historial" data-bs-toggle="tab" data-bs-target="#panel-historial" type="button" role="tab">
                            <i class="fa-solid fa-clock-rotate-left"></i> Historial
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-graficos" data-bs-toggle="tab" data-bs-target="#panel-graficos" type="button" role="tab">
                            <i class="fa-solid fa-chart-pie"></i> Gráficos
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="mainTabContent">
                    <!-- PANEL PRESUPUESTOS -->
                    <div class="tab-pane fade show active" id="panel-presupuestos" role="tabpanel">
                        <div class="main-container" style="margin: 0; max-width: 100%;">
        <h1 class="page-title">
            <i class="bi bi-graph-up-arrow"></i> Presupuesto Gastos SAP
        </h1>
        
        <form id="formPresupuesto" method="POST" onsubmit="return false;">
            <div class="mb-3">
                <label for="organizacion" class="form-label">
                    <i class="bi bi-building"></i> Organización
                </label>
                <select id="organizacion" name="organizacion" class="form-select form-select-lg" required>
                    <option value="0">Todos</option>
                    <option value="1">1000 MULTIDROGAS</option>
                    <option value="2">2000 ROMA</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="oficina" class="form-label">
                    <i class="bi bi-shop"></i> Oficina
                </label>
                <select id="oficina" name="oficina" class="form-select form-select-lg">
                    <option value="0">Todas</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="anio" class="form-label">
                    <i class="bi bi-calendar-event"></i> Año
                </label>
                <select id="anio" name="anio" class="form-select form-select-lg" required>
                    <option value="2026" selected>2026</option>
                    <option value="2025">2025</option>
                </select>
            </div>
            
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="periodo_inicial" class="form-label">
                        <i class="bi bi-calendar-check"></i> Periodo Inicial
                    </label>
                    <select id="periodo_inicial" name="periodo_inicial" class="form-select form-select-lg" required>
                        <option value="">Seleccione periodo</option>
                        <?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="periodo_final" class="form-label">
                        <i class="bi bi-calendar-x"></i> Periodo Final
                    </label>
                    <select id="periodo_final" name="periodo_final" class="form-select form-select-lg" required>
                        <option value="">Seleccione periodo</option>
                        <?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="centro_costo" class="form-label">
                    <i class="bi bi-diagram-3"></i> Centro de Costo
                </label>
                <select id="centro_costo" name="centro_costo" class="form-select form-select-lg" required>
                    <option value="todos" selected>Todos</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="cuenta" class="form-label">
                    <i class="bi bi-cash-coin"></i> Cuenta
                </label>
                <select id="cuenta" name="cuenta" class="form-select form-select-lg" required>
                    <option value="todas" selected>Todas</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="estado_ejecucion" class="form-label">
                    <i class="bi bi-speedometer2"></i> Estado de Ejecución
                </label>
                <select id="estado_ejecucion" name="estado_ejecucion" class="form-select form-select-lg">
                    <option value="todos" selected>Todos</option>
                    <option value="verde">🟢 Verde (≤ 90%)</option>
                    <option value="amarillo">🟡 Amarillo (> 90% y ≤ 100%)</option>
                    <option value="rojo">🔴 Rojo (> 100%)</option>
                </select>
            </div>
            
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-primary btn-lg btn-ejecutar" onclick="ConsultarPresupuesto()">
                    <i class="bi bi-play-circle"></i> Ejecutar Consulta
                </button>
            </div>
        </form>
                        </div>
                        
                        <!-- Resultados de Presupuestos -->
                        <div class="mt-4">
                            <div class="card shadow">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-cash-stack"></i> RESULTADOS</h5>
                                </div>
                                <div class="card-body">
                                    <div id="presupuesto-contenido">
                                        <p class="text-muted text-center">Ejecute la consulta para ver el presupuesto</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PANEL AUTORIZACIONES -->
                    <div class="tab-pane fade" id="panel-autorizaciones" role="tabpanel">
                        <div class="card mb-3">
                            <div class="card-header bg-warning text-dark py-2">
                                <i class="fa fa-filter"></i> Filtros de Búsqueda
                            </div>
                            <div class="card-body py-2">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2">
                                        <label for="filtroSociedadPendientes" class="form-label mb-1"><small><strong>Sociedad:</strong></small></label>
                                        <select id="filtroSociedadPendientes" class="form-select form-select-sm">
                                            <option value="">Todas</option>
                                            <option value="1000">1000 - MULTIDROGAS</option>
                                            <option value="2000">2000 - ROMA</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="filtroFechaDesdePendientes" class="form-label mb-1"><small><strong>Fecha Desde:</strong></small></label>
                                        <input type="date" id="filtroFechaDesdePendientes" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="filtroFechaHastaPendientes" class="form-label mb-1"><small><strong>Fecha Hasta:</strong></small></label>
                                        <input type="date" id="filtroFechaHastaPendientes" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-warning btn-sm w-100" onclick="getAutorizacionesPendientes()">
                                            <i class="fa fa-search"></i> Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="overflow: auto;">
                            <table class="table table-bordered table-hover table-sm w-100" id="tablaAutorizaciones">
                                <thead>
                                    <tr>
                                        <th class="bag-info size-th">LOG_ID</th>
                                        <th class="bag-info size-th">MANDANTE</th>
                                        <th class="bag-info size-th">CENTRO COSTO</th>
                                        <th class="bag-info size-th">LIBRO MAYOR</th>
                                        <th class="bag-info size-th">ESTADO</th>
                                        <th class="bag-info size-th">FECHA</th>
                                        <th class="bag-info size-th">HORA</th>
                                        <th class="bag-info size-th">USUARIO</th>
                                        <th class="bag-info size-th">SOCIEDAD</th>
                                        <th class="bag-info size-th">PRESUPUESTO</th>
                                        <th class="bag-info size-th">EJECUTADO</th>
                                        <th class="bag-info size-th text-center">% SOBREGASTO</th>
                                        <th class="bag-info size-th text-center">ACCIÓN</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- PANEL HISTORIAL -->
                    <div class="tab-pane fade" id="panel-historial" role="tabpanel">
                        <div class="card mb-3">
                            <div class="card-header bg-secondary text-white py-2">
                                <i class="fa fa-filter"></i> Filtros de Búsqueda
                            </div>
                            <div class="card-body py-2">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2">
                                        <label for="filtroEstadoHistorial" class="form-label mb-1"><small><strong>Estado:</strong></small></label>
                                        <select id="filtroEstadoHistorial" class="form-select form-select-sm">
                                            <option value="todos">Todos</option>
                                            <option value="P">P - Pendiente</option>
                                            <option value="A" selected>A - Aprobado</option>
                                            <option value="U">U - Utilizado</option>
                                            <option value="R">R - Rechazado</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="filtroCentroHistorial" class="form-label mb-1"><small><strong>Centro Costo:</strong></small></label>
                                        <input type="text" id="filtroCentroHistorial" class="form-control form-control-sm" placeholder="Ej: 1A009" style="text-transform: uppercase;">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="filtroCuentaHistorial" class="form-label mb-1"><small><strong>Cuenta:</strong></small></label>
                                        <input type="text" id="filtroCuentaHistorial" class="form-control form-control-sm" placeholder="Ej: 5105060501">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="filtroFechaDesde" class="form-label mb-1"><small><strong>Fecha Desde:</strong></small></label>
                                        <input type="date" id="filtroFechaDesde" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="filtroFechaHasta" class="form-label mb-1"><small><strong>Fecha Hasta:</strong></small></label>
                                        <input type="date" id="filtroFechaHasta" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary btn-sm w-100" onclick="getAutorizaciones()">
                                            <i class="fa fa-search"></i> Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="overflow: auto;">
                            <table class="table table-bordered table-hover table-sm w-100" id="tablaAutorizaciones2">
                                <thead>
                                    <tr>
                                        <th class="bag-info size-th">LOG_ID</th>
                                        <th class="bag-info size-th">ESTADO</th>
                                        <th class="bag-info size-th">CENTRO COSTO</th>
                                        <th class="bag-info size-th">CUENTA</th>
                                        <th class="bag-info size-th">NIVEL APROBACIÓN</th>
                                        <th class="bag-info size-th">USUARIO APRUEBA</th>
                                        <th class="bag-info size-th">FECHA SOLICITUD</th>
                                        <th class="bag-info size-th">FECHA APROBACIÓN</th>
                                        <th class="bag-info size-th text-center">DÍAS</th>
                                        <th class="bag-info size-th">PRESUPUESTO</th>
                                        <th class="bag-info size-th">EJECUTADO</th>
                                        <th class="bag-info size-th">MONTO APROBADO</th>
                                        <th class="bag-info size-th text-center">% SOBREGASTO</th>
                                        <th class="bag-info size-th text-center">SOPORTE</th>
                                        <th class="bag-info size-th text-center">JUSTIFICACIÓN</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- PANEL GRÁFICOS -->
                    <div class="tab-pane fade" id="panel-graficos" role="tabpanel">
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white py-2">
                                <i class="fa fa-filter"></i> Filtros para Gráficos
                            </div>
                            <div class="card-body py-3">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-2">
                                        <label for="grafOrganizacion" class="form-label mb-1"><small><strong>Organización:</strong></small></label>
                                        <select id="grafOrganizacion" class="form-select form-select-sm">
                                            <option value="0">Todos</option>
                                            <option value="1">1000 MULTIDROGAS</option>
                                            <option value="2">2000 ROMA</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="grafOficina" class="form-label mb-1"><small><strong>Oficina:</strong></small></label>
                                        <select id="grafOficina" class="form-select form-select-sm" multiple size="6">
                                            <option value="0">Todas</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="grafTipo" class="form-label mb-1"><small><strong>Gráfico:</strong></small></label>
                                        <select id="grafTipo" class="form-select form-select-sm">
                                            <option value="1" selected>Indicador Cumplimiento</option>
                                            <option value="2">Desviación nacional (base vs ajustada)</option>
                                            <option value="3">Desviaciones por centro de costos</option>
                                            <option value="4">Ranking centros de costo por desviación</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="grafAnio" class="form-label mb-1"><small><strong>Año:</strong></small></label>
                                        <select id="grafAnio" class="form-select form-select-sm">
                                            <option value="2026" selected>2026</option>
                                            <option value="2025">2025</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="grafPeriodoDesde" class="form-label mb-1"><small><strong>Periodo Desde:</strong></small></label>
                                        <select id="grafPeriodoDesde" class="form-select form-select-sm">
                                            <option value="1">Enero</option>
                                            <option value="2">Febrero</option>
                                            <option value="3">Marzo</option>
                                            <option value="4">Abril</option>
                                            <option value="5">Mayo</option>
                                            <option value="6">Junio</option>
                                            <option value="7">Julio</option>
                                            <option value="8">Agosto</option>
                                            <option value="9">Septiembre</option>
                                            <option value="10">Octubre</option>
                                            <option value="11">Noviembre</option>
                                            <option value="12">Diciembre</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="grafPeriodoHasta" class="form-label mb-1"><small><strong>Periodo Hasta:</strong></small></label>
                                        <select id="grafPeriodoHasta" class="form-select form-select-sm">
                                            <option value="1">Enero</option>
                                            <option value="2">Febrero</option>
                                            <option value="3">Marzo</option>
                                            <option value="4" selected>Abril</option>
                                            <option value="5">Mayo</option>
                                            <option value="6">Junio</option>
                                            <option value="7">Julio</option>
                                            <option value="8">Agosto</option>
                                            <option value="9">Septiembre</option>
                                            <option value="10">Octubre</option>
                                            <option value="11">Noviembre</option>
                                            <option value="12">Diciembre</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-success btn-sm w-100" onclick="consultarGraficos()">
                                            <i class="fa fa-chart-pie"></i> Generar Gráfico
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contenedor del Gráfico -->
                        <div class="row">
                            <div class="col-md-10 mx-auto">
                                <div class="card shadow">
                                    <div class="card-header bg-dark text-white text-center">
                                        <h5 class="mb-0" id="tituloGrafico"><i class="fa fa-gauge-high"></i> Indicador de Cumplimiento General</h5>
                                    </div>
                                    <div class="card-body text-center" id="contenedorGrafico">
                                        <p class="text-muted">Seleccione los filtros y presione "Generar Gráfico"</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
    
    <!-- Controlador JS -->
    <script type="text/javascript" src="../lib/js/funciones.js"></script>
    <script type="text/javascript" src="../lib/js/servicios.js"></script>
    <script src="../controllers/PresupuestoGastosSAP.js"></script>
    <script src="../controllers/PresupuestoGastosSAPGraficos.js"></script>
</body>
</html>
