<?php
session_start();
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT");
include('../models/funciones.php');
/**
 * Vista: ServiciosSistemas
 * Módulo para la gestión de servicios contratados en sistemas
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Servicios de Sistemas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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

        .nav-tabs .nav-link.active {
            background-color: var(--primary-color);
            color: #ffffff;
        }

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
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .card-header {
            background-color: var(--primary-color);
            color: white;
        }

        thead.table-dark th {
            background-color: var(--primary-color) !important;
            color: #ffffff !important;
            border-color: #0a58ca !important;
        }
        .table-dark {
            --bs-table-color: #ffffff;
            --bs-table-bg: var(--primary-color);
            --bs-table-border-color: #0a58ca;
            --bs-table-striped-bg: rgba(255, 255, 255, 0.08);
            --bs-table-striped-color: #ffffff;
            --bs-table-active-bg: rgba(255, 255, 255, 0.12);
            --bs-table-active-color: #ffffff;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.12);
            --bs-table-hover-color: #ffffff;
        }
        .estado-activo { color: #198754; font-weight: bold; }
        .estado-inactivo { color: #dc3545; font-weight: bold; }
        .estado-preliminar { background-color: #6c757d; color: white; }
        .estado-aprobada { background-color: #0dcaf0; color: white; }
        .estado-causada { background-color: #ffc107; color: black; }
        .estado-pagada { background-color: #198754; color: white; }

        @keyframes parpadeoRojo {
            0% { background-color: #dc3545; }
            50% { background-color: #ff6b6b; }
            100% { background-color: #dc3545; }
        }
        tr.tr-vencimiento-critico > td {
            animation: parpadeoRojo 1s infinite;
            color: #ffffff !important;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-3">
    <h3 class="mb-4"><i class="bi bi-gear-fill"></i> Gestión de Servicios de Sistemas</h3>
    
    <!-- Pestañas principales -->
    <ul class="nav nav-tabs" id="tabServicios" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="operador-tab" data-bs-toggle="tab" data-bs-target="#operador" type="button" role="tab">
                <i class="bi bi-building"></i> OPERADOR
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contratos-tab" data-bs-toggle="tab" data-bs-target="#contratos" type="button" role="tab">
                <i class="bi bi-file-earmark-text"></i> CONTRATOS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="ciclos-tab" data-bs-toggle="tab" data-bs-target="#ciclos" type="button" role="tab">
                <i class="bi bi-calendar-range"></i> CICLOS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="facturas-tab" data-bs-toggle="tab" data-bs-target="#facturas" type="button" role="tab">
                <i class="bi bi-receipt"></i> FACTURAS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pendientes-tab" data-bs-toggle="tab" data-bs-target="#pendientes" type="button" role="tab">
                <i class="bi bi-hourglass-split"></i> PENDIENTES
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="alertas-tab" data-bs-toggle="tab" data-bs-target="#alertas" type="button" role="tab">
                <i class="bi bi-bell"></i> ALERTAS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="usuarios-tab" data-bs-toggle="tab" data-bs-target="#usuarios" type="button" role="tab">
                <i class="bi bi-people"></i> USUARIOS
            </button>
        </li>
    </ul>

    <div class="tab-content" id="tabServiciosContent">
        <!-- TAB OPERADOR -->
        <div class="tab-pane fade show active" id="operador" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-building"></i> Operadores de Servicios</span>
                    <button class="btn btn-light btn-sm" onclick="abrirModalOperador()">
                        <i class="bi bi-plus-circle"></i> Nuevo Operador
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="filtroOperadorEstado">Estado</label>
                            <select class="form-select" id="filtroOperadorEstado" onchange="aplicarFiltroOperadores()">
                                <option value="">Todos</option>
                                <option value="A">Activo</option>
                                <option value="I">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary" type="button" onclick="aplicarFiltroOperadores()">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </div>
                    <table id="tblOperadores" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB CONTRATOS -->
        <div class="tab-pane fade" id="contratos" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-file-earmark-text"></i> Contratos</span>
                    <button class="btn btn-light btn-sm" onclick="abrirModalContrato()">
                        <i class="bi bi-plus-circle"></i> Nuevo Contrato
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="filtroContratoOrganizacion">Organización</label>
                            <select class="form-select" id="filtroContratoOrganizacion" onchange="aplicarFiltroContratos()">
                                <option value="">Todas</option>
                                <option value="1000">1000 - MULTIDROGAS</option>
                                <option value="2000">2000 - ROMA</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="filtroContratoOficina">Oficina</label>
                            <select class="form-select" id="filtroContratoOficina" onchange="aplicarFiltroContratos()">
                                <option value="">Todas</option>
                                <option value="1100">1100 - MONTERIA</option>
                                <option value="1200">1200 - CARTAGENA</option>
                                <option value="2100">2100 - MEDELLIN</option>
                                <option value="2200">2200 - BOGOTA</option>
                                <option value="2300">2300 - CALI</option>
                                <option value="2400">2400 - BQUILLA</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="filtroContratoEstado">Estado</label>
                            <select class="form-select" id="filtroContratoEstado" onchange="aplicarFiltroContratos()">
                                <option value="">Todos</option>
                                <option value="A">Activo</option>
                                <option value="I">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary" type="button" onclick="aplicarFiltroContratos()">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </div>
                    <table id="tblContratos" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Operador</th>
                                <th>Número Contrato</th>
                                <th>Descripción</th>
                                <th>Organización</th>
                                <th>Oficina</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB CICLOS -->
        <div class="tab-pane fade" id="ciclos" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-range"></i> Ciclos de Facturación</span>
                    <button class="btn btn-light btn-sm" onclick="abrirModalCiclo()">
                        <i class="bi bi-plus-circle"></i> Nuevo Ciclo
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="filtroCicloContrato">Contrato</label>
                            <select class="form-select" id="filtroCicloContrato" onchange="aplicarFiltroCiclos()">
                                <option value="">Todos</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="filtroCicloEstado">Estado</label>
                            <select class="form-select" id="filtroCicloEstado" onchange="aplicarFiltroCiclos()">
                                <option value="">Todos</option>
                                <option value="A">Activo</option>
                                <option value="I">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary" type="button" onclick="aplicarFiltroCiclos()">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </div>
                    <table id="tblCiclos" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Contrato</th>
                                <th>Organización</th>
                                <th>Nombre Servicio</th>
                                <th>Día Inicio</th>
                                <th>Día Fin</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB FACTURAS -->
        <div class="tab-pane fade" id="facturas" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-receipt"></i> Facturas</span>
                    <button class="btn btn-light btn-sm" onclick="abrirModalFactura()">
                        <i class="bi bi-plus-circle"></i> Nueva Factura
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="facturasMes">Año / Mes</label>
                            <input type="month" class="form-control" id="facturasMes" onchange="filtrarFacturas()">
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label" for="facturasDesde">Desde</label>
                            <input type="date" class="form-control" id="facturasDesde">
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label" for="facturasHasta">Hasta</label>
                            <input type="date" class="form-control" id="facturasHasta">
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label" for="facturasEstado">Estado</label>
                            <select class="form-select" id="facturasEstado">
                                <option value="">Todos</option>
                                <option value="R">Preliminar</option>
                                <option value="A">Aprobada</option>
                                <option value="C">Causada</option>
                                <option value="P">Pagada</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary" type="button" onclick="filtrarFacturas()">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </div>

                    <table id="tblFacturas" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Contrato</th>
                                <th>Ciclo</th>
                                <th>Nro. Factura</th>
                                <th>Fecha Factura</th>
                                <th>Vencimiento</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB PENDIENTES -->
        <div class="tab-pane fade" id="pendientes" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-hourglass-split"></i> Pendientes (Preliminar)</span>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-2">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="pendientesMes">Año / Mes</label>
                            <input type="month" class="form-control" id="pendientesMes" onchange="filtrarPendientesMes()">
                        </div>
                    </div>
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="pendientesDesde">Desde</label>
                            <input type="date" class="form-control" id="pendientesDesde">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="pendientesHasta">Hasta</label>
                            <input type="date" class="form-control" id="pendientesHasta">
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary" type="button" onclick="filtrarPendientes()">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </div>

                    <table id="tblPendientes" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Contrato</th>
                                <th>Ciclo</th>
                                <th>Nro. Factura</th>
                                <th>Fecha Factura</th>
                                <th>Vencimiento</th>
                                <th>Días Venc.</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB ALERTAS (SISTEMAS) -->
        <div class="tab-pane fade" id="alertas" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bell"></i> Alertas de Facturas (por ciclos)</span>
                </div>
                <div class="card-body">
                    <div class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-3">
                            <label class="form-label" for="alertasMes">Año / Mes</label>
                            <input type="month" class="form-control" id="alertasMes" onchange="filtrarAlertasMes()">
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary" type="button" onclick="filtrarAlertasMes()">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                        </div>
                    </div>
                    <table id="tblAlertas" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID Ciclo</th>
                                <th>Contrato</th>
                                <th>Ciclo</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Días Venc.</th>
                                <th>Estado Alerta</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="usuarios" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people"></i> Usuarios</span>
                    <button class="btn btn-light btn-sm" onclick="abrirModalUsuarioSistema()">
                        <i class="bi bi-plus-circle"></i> Nuevo Usuario
                    </button>
                </div>
                <div class="card-body">
                    <table id="tblUsuarios" class="table table-striped table-hover" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Organización</th>
                                <th>Oficina</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL OPERADOR -->
<div class="modal fade" id="modalOperador" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-building"></i> <span id="tituloModalOperador">Nuevo Operador</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmOperador">
                    <input type="hidden" id="idOperador" name="idOperador">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Operador *</label>
                        <input type="text" class="form-control" id="nombreOperador" name="nombreOperador" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcionOperador" name="descripcionOperador" rows="3" maxlength="255"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="estadoOperador" name="estadoOperador">
                            <option value="A">Activo</option>
                            <option value="I">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarOperador()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CONTRATO -->
<div class="modal fade" id="modalContrato" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-file-earmark-text"></i> <span id="tituloModalContrato">Nuevo Contrato</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmContrato">
                    <input type="hidden" id="idContrato" name="idContrato">
                    <div class="mb-3">
                        <label class="form-label">Operador *</label>
                        <select class="form-select" id="operadorContrato" name="operadorContrato" required>
                            <option value="">Seleccione...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Número de Contrato *</label>
                        <input type="text" class="form-control" id="numeroContrato" name="numeroContrato" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Organización *</label>
                        <select class="form-select" id="organizacionContrato" name="organizacionContrato" required>
                            <option value="">Seleccione...</option>
                            <option value="1000">MULTIDROGAS</option>
                            <option value="2000">ROMA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Oficina *</label>
                        <select class="form-select" id="oficinaContrato" name="oficinaContrato" required>
                            <option value="">Seleccione...</option>
                            <option value="1100">MONTERIA</option>
                            <option value="1200">CARTAGENA</option>
                            <option value="2100">MEDELLIN</option>
                            <option value="2200">BOGOTA</option>
                            <option value="2300">CALI</option>
                            <option value="2400">BQUILLA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcionContrato" name="descripcionContrato" rows="3" maxlength="255"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="estadoContrato" name="estadoContrato">
                            <option value="A">Activo</option>
                            <option value="I">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarContrato()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUsuarioSistema" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-people"></i> <span id="tituloModalUsuarioSistema">Nuevo Usuario</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmUsuarioSistema">
                    <input type="hidden" id="idUsuarioSistema" name="idUsuarioSistema">
                    <div class="mb-3 position-relative">
                        <label class="form-label">Buscar Usuario (t_usuarios) *</label>
                        <input type="text" class="form-control" id="buscarUsuario" name="buscarUsuario" autocomplete="off" placeholder="Escriba login, nombres o apellidos">
                        <div id="sugerenciasUsuarios" class="list-group position-absolute w-100" style="z-index: 2000;"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario Seleccionado *</label>
                        <input type="text" class="form-control" id="usuarioSistema" name="usuarioSistema" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo *</label>
                        <input type="email" class="form-control" id="correoUsuarioSistema" name="correoUsuarioSistema" required maxlength="150">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol *</label>
                        <select class="form-select" id="rolUsuarioSistema" name="rolUsuarioSistema" required>
                            <option value="">Seleccione...</option>
                            <option value="SISTEMAS">SISTEMAS</option>
                            <option value="GERENCIA ADMINISTRATIVA">GERENCIA ADMINISTRATIVA</option>
                            <option value="CONTABILIDAD">CONTABILIDAD</option>
                            <option value="GERENCIA GENERAL">GERENCIA GENERAL</option>
                            <option value="TESORERIA">TESORERIA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Organización *</label>
                        <select class="form-select" id="organizacionUsuarioSistema" name="organizacionUsuarioSistema" required>
                            <option value="">Seleccione...</option>
                            <option value="1000">MULTIDROGAS</option>
                            <option value="2000">ROMA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Oficina *</label>
                        <select class="form-select" id="oficinaUsuarioSistema" name="oficinaUsuarioSistema" required>
                            <option value="">Seleccione...</option>
                            <option value="1100">MONTERIA</option>
                            <option value="1200">CARTAGENA</option>
                            <option value="2100">MEDELLIN</option>
                            <option value="2200">BOGOTA</option>
                            <option value="2300">CALI</option>
                            <option value="2400">BQUILLA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="estadoUsuarioSistema" name="estadoUsuarioSistema">
                            <option value="A">Activo</option>
                            <option value="I">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarUsuarioSistema()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CICLO -->
<div class="modal fade" id="modalCiclo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-calendar-range"></i> <span id="tituloModalCiclo">Nuevo Ciclo</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmCiclo">
                    <input type="hidden" id="idCiclo" name="idCiclo">
                    <div class="mb-3">
                        <label class="form-label">Contrato *</label>
                        <select class="form-select" id="contratoCiclo" name="contratoCiclo" required>
                            <option value="">Seleccione...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Organización *</label>
                        <select class="form-select" id="organizacionCiclo" name="organizacionCiclo" required>
                            <option value="">Seleccione...</option>
                            <option value="1000">MULTIDROGAS</option>
                            <option value="2000">ROMA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre del Servicio *</label>
                        <input type="text" class="form-control" id="nombreServicioCiclo" name="nombreServicioCiclo" required maxlength="100" placeholder="Ej: Internet, Datos, Telefonía">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Día Inicio Factura *</label>
                            <input type="number" class="form-control" id="diaInicioCiclo" name="diaInicioCiclo" required min="1" max="31">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Día Fin Factura *</label>
                            <input type="number" class="form-control" id="diaFinCiclo" name="diaFinCiclo" required min="1" max="31">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="estadoCiclo" name="estadoCiclo">
                            <option value="A">Activo</option>
                            <option value="I">Inactivo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarCiclo()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL FACTURA -->
<div class="modal fade" id="modalFactura" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-receipt"></i> <span id="tituloModalFactura">Nueva Factura</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmFactura" enctype="multipart/form-data">
                    <input type="hidden" id="idFactura" name="idFactura">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contrato *</label>
                            <select class="form-select" id="contratoFactura" name="contratoFactura" required onchange="cargarCiclosPorContrato()">
                                <option value="">Seleccione...</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ciclo</label>
                            <select class="form-select" id="cicloFactura" name="cicloFactura">
                                <option value="">Seleccione...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Número de Factura *</label>
                            <input type="text" class="form-control" id="numeroFactura" name="numeroFactura" required maxlength="50">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Número Preliminar SAP</label>
                            <input type="text" class="form-control" id="numeroPreliminarSap" name="numeroPreliminarSap" maxlength="50">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcionFactura" name="descripcionFactura" rows="2" maxlength="255"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha Factura *</label>
                            <input type="date" class="form-control" id="fechaFactura" name="fechaFactura" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha Vencimiento *</label>
                            <input type="date" class="form-control" id="fechaVencimiento" name="fechaVencimiento" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Archivo Factura (PDF)</label>
                            <input type="file" class="form-control" id="archivoFactura" name="archivoFactura" accept=".pdf">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" id="estadoFactura" name="estadoFactura" disabled>
                                <option value="R">Preliminar</option>
                                <option value="A">Aprobada</option>
                                <option value="C">Causada</option>
                                <option value="P">Pagada</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarFactura()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL VER FACTURA -->
<div class="modal fade" id="modalVerFactura" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-eye"></i> Detalle de Factura</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2">Información General</h6>
                        <p><strong>Contrato:</strong> <span id="verContrato"></span></p>
                        <p><strong>Ciclo:</strong> <span id="verCiclo"></span></p>
                        <p><strong>Número Factura:</strong> <span id="verNumeroFactura"></span></p>
                        <p><strong>Preliminar SAP:</strong> <span id="verPreliminarSap"></span></p>
                        <p><strong>Descripción:</strong> <span id="verDescripcion"></span></p>
                        <p><strong>Fecha Factura:</strong> <span id="verFechaFactura"></span></p>
                        <p><strong>Fecha Vencimiento:</strong> <span id="verFechaVencimiento"></span></p>
                        <p><strong>Estado:</strong> <span id="verEstado"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2">Flujo de Aprobación</h6>
                        <p><strong>Creado por:</strong> <span id="verUsuarioCreo"></span> - <span id="verFechaCreo"></span></p>
                        <p><strong>Aprobado por:</strong> <span id="verUsuarioAprobo"></span> - <span id="verFechaAprobo"></span> <span class="badge text-bg-secondary ms-2" id="verDiasRA" style="display:none"></span></p>
                        <p><strong>Nota Aprobación:</strong> <span id="verDescripcionAprobo"></span></p>
                        <p><strong>Causado por:</strong> <span id="verUsuarioCauso"></span> - <span id="verFechaCauso"></span> <span class="badge text-bg-secondary ms-2" id="verDiasAC" style="display:none"></span></p>
                        <p><strong>Pagado por:</strong> <span id="verUsuarioPago"></span> - <span id="verFechaPago"></span> <span class="badge text-bg-secondary ms-2" id="verDiasCP" style="display:none"></span></p>
                        <h6 class="border-bottom pb-2 mt-3">Documentos</h6>
                        <p><strong>Factura:</strong> <a href="#" id="verRutaFactura" target="_blank">Ver documento</a></p>
                        <p><strong>Soporte Pago:</strong> <a href="#" id="verRutaSoportePago" target="_blank">Ver documento</a></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL APROBAR FACTURA -->
<div class="modal fade" id="modalAprobarFactura" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle"></i> Aprobar Factura</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmAprobar">
                    <input type="hidden" id="idFacturaAprobar" name="idFacturaAprobar">
                    <div class="mb-3">
                        <label class="form-label">Descripción de Aprobación</label>
                        <textarea class="form-control" id="descripcionAprobar" name="descripcionAprobar" rows="3" maxlength="255"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="aprobarFactura()">Aprobar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CAUSAR FACTURA -->
<div class="modal fade" id="modalCausarFactura" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-journal-check"></i> Causar Factura</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmCausar">
                    <input type="hidden" id="idFacturaCausar" name="idFacturaCausar">
                    <p>¿Está seguro de marcar esta factura como causada?</p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="causarFactura()">Causar</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PAGAR FACTURA -->
<div class="modal fade" id="modalPagarFactura" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-cash-coin"></i> Registrar Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="frmPagar" enctype="multipart/form-data">
                    <input type="hidden" id="idFacturaPagar" name="idFacturaPagar">
                    <div class="mb-3">
                        <label class="form-label">Soporte de Pago (PDF)</label>
                        <input type="file" class="form-control" id="archivoSoportePago" name="archivoSoportePago" accept=".pdf" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="pagarFactura()">Registrar Pago</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../controllers/ServiciosSistemas.js"></script>
</body>
</html>