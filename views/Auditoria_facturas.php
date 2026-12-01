<?php 
 include('../models/funciones.php');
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
    <title>Modulo de pedidos WEB - SAP</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Fin Bootstrap CSS -->
    <link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>" />
    <!--<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>-->
    <link type="text/css" rel="stylesheet"
        href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>">
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/ion.sound.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../controllers/Auditoria_facturas.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../controllers/funciones_auditoria_facturas.js?<?php  echo(rand()); ?>"></script>
    <title>SW</title>
    <style>
        .grilla {
            color: black;
            background: #fff;
            border: 1px solid #b4b4b4;
            font: bold 13px helvetica;
            padding: 0;
            margin-top: 10px;
            width: 100%;
            -webkit-border-radius: 8px;
        }

        .grilla tr td {
            color: #666;
            border-bottom: 1px solid #b4b4b4;
            border-right: 1px solid #b4b4b4;
            padding: 13px;
        }

        .grilla tr td:last-child {
            border-right: none;
        }

        .grilla tr:last-child td {
            border-bottom: none;
        }

        .ClassSeparar {
            background-color: #0AFF85;
        }

        .ClassQuitarSeparar {
            background-color: #FFF;
        }
        /* Spinner is now handled by Bootstrap 5's built-in spinner components */
        .centrado-porcentual {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
</head>

<body>
    <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo
        $_SESSION["ses_NumOrg"];} ?>" readonly>
    <input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo
        $_SESSION["ses_OfcVentas"];} ?>" readonly>
     <input type="hidden" id="usuario" value="<?php if(!empty($_SESSION["ses_Id"])) {echo $_SESSION["ses_Id"];} ?>"
    readonly>
    <input type="hidden" id="Empacador" value="" readonly>
    <input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled />
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="bi bi-file-earmark-text-fill fs-4"></i>
                <span class="ms-2 fw-bold">Auditoria de Facturas</span>
            </a>
            
            <!-- Empacador name display - click to change -->
            <div id="empacadorDisplay" class="d-flex align-items-center bg-light rounded px-3 py-1 mx-3 text-primary" style="cursor: pointer;" title="Cambiar empacador">
                <i class="bi bi-person-fill me-2"></i>
                <span id="empacadorName">Seleccione empacador</span>
            </div>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown me-3">
                        <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-gear"></i> Auditoria Facturas
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" id="btnPendientes"><i class="bi bi-calendar me-2"></i> Pendientes</a></li>
                            <li><a class="dropdown-item" href="#" id="btnSinFinalizar"><i class="bi bi-list-check me-2"></i> Sin finalizar</a></li>
                        </ul>
                    </li>
                    <!-- Botón Fin removido -->
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Container for invoice information -->
    <div class="container mb-4" id="invoiceInfoContainer" style="display: none;">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Información de Factura</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <p><strong>Tipo de Factura:</strong> <span id="displayTipoFactura"></span></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Número de Factura:</strong> <span id="displayNumeroFactura"></span></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Cliente:</strong> <span id="displayNombres"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container for product audit -->
    <div class="container mb-4" id="productAuditContainer" style="display: none;">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Auditoría de Productos</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="ean" class="form-label">Código EAN</label>
                        <input type="text" class="form-control" id="ean" placeholder="Escanee o ingrese el código EAN...">
                    </div>
                    <div class="col-md-4">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="cantidad" min="0" readonly>
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="button" class="btn btn-success" id="btnGuardarAuditoria">
                            <i class="bi bi-save"></i> Guardar
                        </button>
                        <button type="button" class="btn btn-primary" id="btnTerminarAuditoria">
                            <i class="bi bi-check-circle"></i> Terminar Auditoría
                        </button>
                    </div>
                    <!-- Campo oculto para código material -->
                    <input type="hidden" id="codigo_material">
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Código Material</th>
                                <th>Descripción</th>
                                <th style="display:none;">Cantidad Facturada</th>
                                <th>Cantidad Auditada</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="productAuditTableBody">
                            <!-- Products will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
       
    </div> 
     
    <div id="Bloquear" style="display:none;"></div>  
   <div class="centrado-porcentual"><div class="spinner-border text-primary" role="status" style="display:none;"><span class="visually-hidden">Cargando...</span></div> 
</body> 

</div>
 
    
    <!--Modal Selección de Empacador-->
    <div id="ModalSeleccionEmpacador" class="modal fade" tabindex="-1" aria-labelledby="modalSeleccionEmpacadorLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalSeleccionEmpacadorLabel">SELECCIÓN DE EMPACADOR</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="listempacador" class="form-label">Seleccione un empacador:</label>
                        <select class="form-select" id="listempacador"></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btnSeleccionarEmpacador">Seleccionar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal Empacador-->
    
    <!--Modal Facturas Pendientes-->
    <div id="ModalFacturasPendientes" class="modal fade" tabindex="-1" aria-labelledby="modalFacturasPendientesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalFacturasPendientesLabel">FACTURAS PENDIENTES POR AUDITAR</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Número Auditoria</th>
                                    <th>Tipo Factura</th>
                                    <th>Número Factura</th>
                                </tr>
                            </thead>
                            <tbody id="facturasTableBody">
                                <!-- Facturas pendientes will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal Facturas Pendientes-->
    
    <!--Modal Confirmación Auditoria-->
    <div id="ModalConfirmacionAuditoria" class="modal fade" tabindex="-1" aria-labelledby="modalConfirmacionAuditoriaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalConfirmacionAuditoriaLabel">CONFIRMAR AUDITORIA</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Desea iniciar la auditoría de la factura <span id="confirmFacturaInfo" class="fw-bold"></span>?</p>
                    <input type="hidden" id="numeroAuditoria">
                    <input type="hidden" id="confirmTipoFactura">
                    <input type="hidden" id="confirmNumeroFactura">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnIniciarAuditoria">Iniciar Auditoria</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal Confirmación Auditoria-->
    
    <!--Modal Facturas Sin Finalizar-->
    <div id="ModalFacturasSinFinalizar" class="modal fade" tabindex="-1" aria-labelledby="modalFacturasSinFinalizarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalFacturasSinFinalizarLabel">FACTURAS EN AUDITORÍA</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tipo Factura</th>
                                    <th>Número Factura</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody id="facturasSinFinalizarTableBody">
                                <!-- Facturas sin finalizar will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal Facturas Sin Finalizar-->
    
    <!--Modal Ítems Pendientes/Incorrectos-->
    <div id="ModalItemsPendientes" class="modal fade" tabindex="-1" aria-labelledby="modalItemsPendientesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalItemsPendientesLabel">ÍTEMS PENDIENTES/INCORRECTOS POR AUDITAR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        Debe corregir todos los ítems pendientes o incorrectos antes de finalizar la auditoría.
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Código Material</th>
                                    <th>Descripción</th>
                                    <th>Cantidad Facturada</th>
                                    <th>Cantidad Auditada</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody id="itemsPendientesTableBody">
                                <!-- Ítems pendientes will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                    <div id="correccionItemContainer" class="border p-3 rounded bg-light" style="display: none;">
                        <h6 class="mb-3">Corrección de ítem</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="eanCorreccion" class="form-label">Código EAN</label>
                                <input type="text" class="form-control" id="eanCorreccion" placeholder="Escanee o ingrese el código EAN...">
                                <input type="hidden" id="posicionCorreccion">
                                <input type="hidden" id="codigoMaterialCorreccion">
                            </div>
                            <div class="col-md-4">
                                <label for="cantidadCorreccion" class="form-label">Cantidad</label>
                                <input type="number" class="form-control" id="cantidadCorreccion" min="0">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="button" class="btn btn-success" id="btnGuardarCorreccion">
                                    <i class="bi bi-save"></i> Guardar Corrección
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="btnFinalizarAuditoria">
                        <i class="bi bi-check-circle"></i> Finalizar Auditoría
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal Ítems Pendientes-->
</html>