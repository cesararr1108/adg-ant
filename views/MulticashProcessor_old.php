<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT");
include('../models/funciones.php');
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<title>Procesador de Archivos Multicash</title>

<!-- Bootstrap 5.3 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
:root {
    --primary-color: #0d6efd;
    --secondary-color: #6c757d;
    --success-color: #198754;
    --info-color: #0dcaf0;
    --warning-color: #ffc107;
}

html {
    font-size: 14px;
}

body {
    background-color: #f8f9fa;
}

.file-upload-box {
    border: 2px dashed var(--primary-color);
    padding: 25px;
    text-align: center;
    border-radius: 8px;
    background-color: #ffffff;
    margin: 10px 0;
    transition: all 0.3s ease;
    cursor: pointer;
}

.file-upload-box:hover {
    background-color: #e7f1ff;
    border-color: #0a58ca;
}

.file-upload-box.file-loaded {
    border-color: var(--success-color);
    background-color: #d1e7dd;
}

.data-container {
    margin-top: 20px;
    padding: 20px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    background-color: #ffffff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.header-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    color: white;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
}

.header-info .info-row {
    display: flex;
    flex-direction: column;
    padding: 10px;
    background-color: rgba(255,255,255,0.1);
    border-radius: 5px;
}

.header-info .info-label {
    font-weight: bold;
    color: #ffffff;
    font-size: 12px;
    margin-bottom: 5px;
}

.header-info .info-value {
    color: #f8f9fa;
    font-weight: 500;
    font-size: 14px;
}

.table-container {
    max-height: 500px;
    overflow-y: auto;
    border: 1px solid #dee2e6;
    border-radius: 8px;
}

.table-multicash {
    margin-bottom: 0;
}

.table-multicash thead {
    position: sticky;
    top: 0;
    background-color: #0d6efd;
    color: white;
    z-index: 10;
}

.table-multicash tbody tr:hover {
    background-color: #f8f9fa;
}

.btn-action {
    margin: 5px;
}

.loading-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
    z-index: 9999;
    justify-content: center;
    align-items: center;
}

.loading-content {
    text-align: center;
    color: white;
}

.spinner-border-custom {
    width: 4rem;
    height: 4rem;
}

.card-header-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: bold;
}

.badge-custom {
    font-size: 0.9rem;
    padding: 8px 12px;
}

.table-multicash tfoot {
    position: sticky;
    bottom: 0;
    background-color: white;
    font-size: 1.1rem;
}

.table-multicash tfoot td {
    border-top: 3px solid #dee2e6;
    padding: 15px 8px;
}

.card-body .row .col-md-3 {
    margin-bottom: 15px;
}

.card-body .row .col-md-3 > div {
    height: 100%;
    transition: transform 0.2s;
}

.card-body .row .col-md-3 > div:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* Estilos para pestañas inactivas */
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

/* Estilos para pestañas deshabilitadas */
.nav-tabs .nav-link.disabled {
    color: #495057 !important;
    background-color: #d6d8db !important;
    border-color: #adb5bd !important;
    opacity: 1;
    cursor: not-allowed;
    font-weight: 500;
}

.nav-tabs .nav-link.disabled:hover {
    color: #495057 !important;
    background-color: #d6d8db !important;
    border-color: #adb5bd !important;
}
</style>
</head>

<body>
<div class="container-fluid mt-3">
    <div class="alert alert-info d-flex align-items-center">
        <i class="fa-solid fa-file-invoice fa-2x me-3"></i>
        <div>
            <h5 class="mb-0">PROCESADOR DE ARCHIVOS MULTICASH</h5>
            <small>Cargue y procese archivos de encabezado y detalle</small>
        </div>
    </div>

    <input type="hidden" id="rol" value="<?php echo !empty($_SESSION["ses_RolesId"]) ? $_SESSION["ses_RolesId"] : "0"; ?>"/>
    <input type="hidden" id="codigo_sap" value="<?php echo !empty($_SESSION["ses_CodSap"]) ? $_SESSION["ses_CodSap"] : "0"; ?>"/>
    <input type="hidden" id="login" value="<?php echo !empty($_SESSION["ses_Login"]) ? $_SESSION["ses_Login"] : "0"; ?>"/>
    <input type="hidden" id="organizacion_usuario" value="<?php echo !empty($_SESSION["ses_NumOrg"]) ? $_SESSION["ses_NumOrg"] : ""; ?>"/>

    <div class="card shadow">
        <div class="card-header card-header-custom">
            <ul class="nav nav-tabs card-header-tabs" id="mainTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-cargue" data-bs-toggle="tab" data-bs-target="#panel-cargue" type="button" role="tab">
                        <i class="fa-solid fa-building-columns"></i> Cargue a partir de Banco
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-multicash" data-bs-toggle="tab" data-bs-target="#panel-multicash" type="button" role="tab">
                        <i class="fa-solid fa-credit-card"></i> Cargue OPENPAY
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-cuentas" data-bs-toggle="tab" data-bs-target="#panel-cuentas" type="button" role="tab">
                        <i class="fa-solid fa-university"></i> Cuentas Banco
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-historial" data-bs-toggle="tab" data-bs-target="#panel-historial" type="button" role="tab">
                        <i class="fa-solid fa-clock-rotate-left"></i> Historial Multicash
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content" id="mainTabContent">
                <div class="tab-pane fade show active" id="panel-cargue" role="tabpanel">
                    
                    <div class="alert alert-warning d-flex align-items-center">
                        <i class="fa-solid fa-circle-info fa-2x me-3"></i>
                        <div>
                            <strong>Instrucciones:</strong> Seleccione un archivo de encabezado y un archivo de detalle en formato TXT o CSV separado por punto y coma (;).
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <i class="fa-solid fa-file-lines"></i> Archivo de Encabezado
                                </div>
                                <div class="card-body">
                                    <div class="file-upload-box" id="uploadBoxEncabezado">
                                        <i class="fa-solid fa-cloud-arrow-up fa-3x mb-3 text-primary"></i>
                                        <h6>Click para seleccionar archivo</h6>
                                        <input type="file" class="form-control mt-2" id="fileEncabezado" accept=".txt,.csv">
                                        <small class="text-muted d-block mt-2">Formato: TXT o CSV (separado por ;)</small>
                                        <div id="fileEncabezadoName" class="mt-2 text-success fw-bold" style="display:none;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <i class="fa-solid fa-file-lines"></i> Archivo de Detalle
                                </div>
                                <div class="card-body">
                                    <div class="file-upload-box" id="uploadBoxDetalle">
                                        <i class="fa-solid fa-cloud-arrow-up fa-3x mb-3 text-success"></i>
                                        <h6>Click para seleccionar archivo</h6>
                                        <input type="file" class="form-control mt-2" id="fileDetalle" accept=".txt,.csv">
                                        <small class="text-muted d-block mt-2">Formato: TXT o CSV (separado por ;)</small>
                                        <div id="fileDetalleName" class="mt-2 text-success fw-bold" style="display:none;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <button class="btn btn-primary btn-lg btn-action" id="btnProcesar">
                            <i class="fa-solid fa-gears"></i> Procesar Archivos
                        </button>
                        <button class="btn btn-success btn-lg btn-action" id="btnProcesarMulticash" style="display:none;">
                            <i class="fa-solid fa-file-arrow-down"></i> Generar Archivo (Solo Débitos)
                        </button>
                        <button class="btn btn-secondary btn-lg btn-action" id="btnLimpiar">
                            <i class="fa-solid fa-broom"></i> Limpiar
                        </button>
                        <button class="btn btn-info btn-lg btn-action" id="btnExportar" style="display:none;">
                            <i class="fa-solid fa-file-excel"></i> Exportar a Excel
                        </button>
                    </div>

                    <!-- Contenedor de Encabezado -->
                    <div id="contenedorEncabezado" class="data-container" style="display:none;">
                        <h5 class="mb-3">
                            <i class="fa-solid fa-file-circle-check text-primary"></i> Información del Encabezado
                        </h5>
                        <div class="header-info" id="headerInfo"></div>
                    </div>

                    <!-- Contenedor de Detalle -->
                    <div id="contenedorDetalle" class="data-container" style="display:none;">
                        
                        <!-- Tabla de Créditos (Positivos) -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fa-solid fa-arrow-trend-up text-success"></i> Transacciones Positivas (Créditos)
                                <span class="badge bg-success badge-custom ms-2" id="totalCreditos">0 registros</span>
                            </h5>
                            <div class="table-container">
                                <table class="table table-striped table-hover table-multicash" id="tableCreditosDetalle">
                                    <thead></thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr class="table-success fw-bold">
                                            <td colspan="6" class="text-end">TOTAL CRÉDITOS:</td>
                                            <td id="totalValorCreditos" class="text-success fs-5">$0.00</td>
                                            <td colspan="5"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Tabla de Débitos (Negativos) -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fa-solid fa-arrow-trend-down text-danger"></i> Transacciones Negativas (Débitos)
                                <span class="badge bg-danger badge-custom ms-2" id="totalDebitos">0 registros</span>
                            </h5>
                            <div class="table-container">
                                <table class="table table-striped table-hover table-multicash" id="tableDebitosDetalle">
                                    <thead></thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr class="table-danger fw-bold">
                                            <td colspan="6" class="text-end">TOTAL DÉBITOS:</td>
                                            <td id="totalValorDebitos" class="text-danger fs-5">$0.00</td>
                                            <td colspan="5"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Resumen General -->
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fa-solid fa-chart-pie"></i> Resumen General</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="p-3 bg-light rounded">
                                            <i class="fa-solid fa-list-ol fa-2x text-primary mb-2"></i>
                                            <h6 class="text-muted">Total Registros</h6>
                                            <h3 class="text-primary mb-0" id="resumenTotalRegistros">0</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-3 bg-success bg-opacity-10 rounded">
                                            <i class="fa-solid fa-plus-circle fa-2x text-success mb-2"></i>
                                            <h6 class="text-muted">Créditos</h6>
                                            <h3 class="text-success mb-0" id="resumenCreditos">$0.00</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                                            <i class="fa-solid fa-minus-circle fa-2x text-danger mb-2"></i>
                                            <h6 class="text-muted">Débitos</h6>
                                            <h3 class="text-danger mb-0" id="resumenDebitos">$0.00</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-3 bg-info bg-opacity-10 rounded">
                                            <i class="fa-solid fa-balance-scale fa-2x text-info mb-2"></i>
                                            <h6 class="text-muted">Saldo Neto</h6>
                                            <h3 class="text-info mb-0" id="resumenSaldoNeto">$0.00</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Panel Cargue OPENPAY -->
                <div class="tab-pane fade" id="panel-multicash" role="tabpanel">
                    
                    <!-- Selector de Organización y Cuenta -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fa-solid fa-building"></i> Organización
                                </div>
                                <div class="card-body">
                                    <label for="selectOrganizacionOpenPay" class="form-label fw-bold">Seleccione Organización:</label>
                                    <select class="form-select form-select-lg" id="selectOrganizacionOpenPay">
                                        <option value="">Seleccione...</option>
                                        <option value="1000">1000 - Multidrogas</option>
                                        <option value="2000">2000 - ROMA</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <i class="fa-solid fa-building-columns"></i> Cuenta Banco
                                </div>
                                <div class="card-body">
                                    <label for="selectCuentaOpenPay" class="form-label fw-bold">Cuenta:</label>
                                    <select class="form-select form-select-lg" id="selectCuentaOpenPay" disabled>
                                        <option value="">Primero seleccione una organización...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contenedor de Transacciones OpenPay -->
                    <div id="contenedorOpenPay" class="data-container">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-credit-card"></i> Transacciones OpenPay Pendientes
                                    <span class="badge bg-dark badge-custom ms-2" id="totalOpenPay">0 registros</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fa-solid fa-info-circle"></i> 
                                    <strong>Información:</strong> Seleccione las transacciones OpenPay que desea incluir en el archivo Multicash.
                                </div>
                                <div class="alert alert-info">
                                    <i class="fa-solid fa-calendar-alt"></i> 
                                    <strong>Rango de fechas:</strong> 
                                    <span id="rangoFechas">-</span>
                                </div>
                                <div class="mb-3">
                                    <button type="button" class="btn btn-warning btn-lg" id="btnGenerarArchivoCreditos">
                                        <i class="fa-solid fa-file-arrow-down"></i> Generar Archivo (Solo Crédito)
                                    </button>
                                    <button type="button" class="btn btn-secondary" id="btnLimpiarSeleccion">
                                        <i class="fa-solid fa-eraser"></i> Limpiar Selección
                                    </button>
                                    <button type="button" class="btn btn-success" id="btnCargarOpenPay">
                                        <i class="fa-solid fa-refresh"></i> Cargar Pendientes
                                    </button>
                                </div>
                                <div class="table-container">
                                    <table class="table table-striped table-hover table-multicash" id="tableOpenPay">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">
                                                    <input type="checkbox" id="checkAllOpenPay" title="Seleccionar todos">
                                                </th>
                                                <th>ID</th>
                                                <th>Código SAP</th>
                                                <th>Organización</th>
                                                <th>Descripción</th>
                                                <th>Valor</th>
                                                <th>Fecha/Hora</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="table-info fw-bold">
                                                <td colspan="5" class="text-end">TOTAL SELECCIONADO:</td>
                                                <td id="totalSeleccionadoOpenPay" class="text-primary fs-5">$0.00</td>
                                                <td></td>
                                            </tr>
                                            <tr class="table-warning fw-bold">
                                                <td colspan="5" class="text-end">TOTAL OPENPAY:</td>
                                                <td id="totalValorOpenPay" class="text-dark fs-5">$0.00</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Panel Cuentas Banco -->
                <div class="tab-pane fade" id="panel-cuentas" role="tabpanel">
                    
                    <div class="alert alert-primary d-flex align-items-center">
                        <i class="fa-solid fa-circle-info fa-2x me-3"></i>
                        <div>
                            <strong>Gestión de Cuentas Banco:</strong> Administre las cuentas bancarias para el procesamiento de archivos Multicash.
                        </div>
                    </div>

                    <!-- Formulario para crear/editar cuenta -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fa-solid fa-plus-circle"></i> <span id="tituloFormCuenta">Nueva Cuenta Banco</span>
                                </div>
                                <div class="card-body">
                                    <form id="formCuentaBanco">
                                        <input type="hidden" id="cuentaId" value="">
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="inputCuenta" class="form-label fw-bold">Número de Cuenta <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-lg" id="inputCuenta" placeholder="Ej: 0612018051" required maxlength="50">
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="selectOrganizacion" class="form-label fw-bold">Organización <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-lg" id="selectOrganizacion" required>
                                                    <option value="">Seleccione...</option>
                                                    <option value="1000">1000 - Multidrogas</option>
                                                    <option value="2000">2000 - ROMA</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-success btn-lg">
                                                <i class="fa-solid fa-save"></i> <span id="btnTextoGuardar">Guardar Cuenta</span>
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-lg" id="btnCancelarCuenta">
                                                <i class="fa-solid fa-times"></i> Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de cuentas -->
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-list"></i> Listado de Cuentas Banco
                                <span class="badge bg-light text-dark badge-custom ms-2" id="totalCuentas">0 cuentas</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-container">
                                <table class="table table-striped table-hover table-multicash" id="tableCuentasBanco">
                                    <thead>
                                        <tr>
                                            <th style="width: 80px;">ID</th>
                                            <th>Número de Cuenta</th>
                                            <th>Organización</th>
                                            <th style="width: 120px;">Estado</th>
                                            <th style="width: 180px;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Cargando cuentas...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Panel Historial Multicash -->
                <div class="tab-pane fade" id="panel-historial" role="tabpanel">
                    
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="fa-solid fa-circle-info fa-2x me-3"></i>
                        <div>
                            <strong>Historial:</strong> Consulte los archivos Multicash procesados. Filtre por organización y rango de fechas.
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <i class="fa-solid fa-filter"></i> Filtros de Búsqueda
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="filtroOrganizacion" class="form-label fw-bold">Organización:</label>
                                    <select class="form-select" id="filtroOrganizacion">
                                        <option value="">Todas</option>
                                        <option value="1000">1000 - Multidrogas</option>
                                        <option value="2000">2000 - ROMA</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filtroFechaInicio" class="form-label fw-bold">Fecha Inicio:</label>
                                    <input type="date" class="form-control" id="filtroFechaInicio">
                                </div>
                                <div class="col-md-3">
                                    <label for="filtroFechaFin" class="form-label fw-bold">Fecha Fin:</label>
                                    <input type="date" class="form-control" id="filtroFechaFin">
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100" id="btnBuscarHistorial">
                                        <i class="fa-solid fa-search"></i> Buscar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Historial -->
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-list"></i> Historial de Archivos Multicash
                                <span class="badge bg-light text-dark badge-custom ms-2" id="totalHistorial">0 registros</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-container" style="overflow-x: auto;">
                                <table class="table table-striped table-hover table-multicash" id="tableHistorial" style="table-layout: fixed; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="width: 140px;">Consecutivo</th>
                                            <th style="width: 110px;">Cuenta</th>
                                            <th style="width: 120px;">Organización</th>
                                            <th style="width: 90px;">Fecha</th>
                                            <th style="width: 110px; text-align: right;">Total Créditos</th>
                                            <th style="width: 110px; text-align: right;">Total Débitos</th>
                                            <th style="width: 80px; text-align: center;">Registros</th>
                                            <th style="width: 110px;">Usuario</th>
                                            <th style="width: 150px;">Fecha Procesamiento</th>
                                            <th style="width: 130px; text-align: center;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="10" class="text-center text-muted">Seleccione los filtros y haga clic en Buscar</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
        <div class="spinner-border spinner-border-custom text-light" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <h4 class="mt-3" id="loadingText">Procesando archivos...</h4>
    </div>
</div>

<!-- jQuery 3.7 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SheetJS para exportar Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<!-- Controlador -->
<script type="text/javascript" src="../controllers/MulticashProcessor.js?<?php echo(rand()); ?>"></script>

</body>
</html>
