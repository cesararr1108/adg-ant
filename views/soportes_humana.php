<?php session_start(); ?>
<!doctype html>
<html>


<head>
    <meta charset="utf-8">
    <title>Soportes Documentos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- ================== ESTILOS CSS ================== -->
    <!-- jQuery UI (ya es compatible) -->
    <link rel="stylesheet" href="../resources/css/start/jquery-ui.min.css" />
    <!-- Bootstrap 5 (puede tener conflictos menores, pero generalmente funciona) -->
    <!-- <link rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
    <link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css">
    <!-- Select2 (versión compatible) -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" /> -->
    <!-- <link rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/select2-bootstrap-5-theme.min.css"> -->
    <!-- DataTables (versión compatible ) -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    <!-- Otras librerías -->
    <link rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable@12.1.0/dist/handsontable.full.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
    html,
    * {
        font-size: 1rem;
    }

    /* body {
      background-color: #F9F9F9;
    } */



    div.datepicker {
        padding: 10px;
        box-shadow: 10px 10px 6px #F3F3F3;
    }

    .datepicker th.dow {
        padding: 5px;
        background-color: #F3F3F3;
        border-bottom: 1px solid #CCCCCC;
        border-radius: 0;
    }

    .datepicker td.day {
        padding: 6px;
        border-radius: 5px;
        width: 22px
    }

    .datepicker td.day:hove {
        background-color: #929292
    }

    .datepicker td.active {
        background-color: #24B0F4
    }

    .datepicker td.active.day {
        background-color: #3AB7F4;
    }

    #eventos_cierres {
        border: 1px solid #DBDBDB
    }

    label {
        font-weight: 400;
        font-size: 15px;
    }

    .card-header {
        color: #055160;
        Background-color: #cff4fc;
        border-color: #b6effb;
    }


    thead {
        color: #055160;
        Background-color: #cff4fc;
        border-color: #b6effb;
    }

    /* Finalizan clases jhon */
    </style>
</head>

<body>
    <input type="hidden" id="id-evento" value="0" readonly>
    <input type="hidden" id="Ofi"
        value="<?php echo (!empty($_SESSION["ses_OfcVentas"])) ? $_SESSION["ses_OfcVentas"] : "" ?>" readonly />
    <input type="hidden" id="org_ses"
        value="<?php echo (!empty($_SESSION["ses_NumOrg"])) ? $_SESSION["ses_NumOrg"] : "" ?>" readonly />
    <input type="hidden" id="usuario_ses"
        value="<?php echo (!empty($_SESSION['ses_Login'])) ? $_SESSION['ses_Login'] : "" ?>" readonly />
    <input type="hidden" id="idEvento">
    <input type="hidden" id="oficinaSubs">
    <input type="hidden" id="id_usuario" value="<?php echo (!empty($_SESSION['ses_Id'])) ? $_SESSION['ses_Id'] : "" ?>"
        readonly />
    <input type="hidden" id="idRol"
        value="<?php echo (!empty($_SESSION['ses_RolesId'])) ? $_SESSION['ses_RolesId'] : "" ?>" readonly />



    <div class="alert alert-info mb-2" style="font-weight: 500;"><i class="fa-solid fa-star fa-flip"></i>&nbsp;1020 -
        SOPORTES DOCUMENTOS</div>
    <div class="container-fluid">
        <nav class="row p-1">
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
                    type="button" role="tab" aria-controls="nav-home" aria-selected="true"><i class="fa fa-pencil"></i>
                    &nbsp;Subir Información</button>
                <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                    type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><i
                        class="fa fa-search"></i>&nbsp;Historial</button>


            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="container-fluid">
                    <div class="row g-4">
                        <!-- Columna Izquierda: Formulario -->
                        <div class="col-lg-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-header">
                                    <h6 class="mb-0">Registrar Entrega</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label" for="empleado">
                                                <i class="fas fa-user me-1"></i>
                                                Empleado
                                            </label>
                                            <input id="empleado" type="text" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" for="fecha_entrega">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                Fecha Entrega
                                            </label>
                                            <input type="text" class="form-control form-control-sm" id="fecha_entrega" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" for="herramienta">
                                                <i class="fas fa-tools me-1"></i>
                                                Elemento Entregado
                                            </label>
                                            <!-- <input type="text" class="form-control form-control-sm" id="herramienta"> -->
                                            <select class="form-select form-select-sm" id="herramienta">
												<option selected disabled required>-- Selecione --</option>
                                                <option value="PORTATIL">PORTÁTIL</option>
                                                <option value="TECLADO">TECLADO</option>
                                                <option value="MOUSE">MOUSE</option>
                                                <option value="DIADEMA">DIADEMA</option>
                                                <option value="MONITOR">MONITOR</option>
                                                <option value="DOTACION">DOTACIÓN</option>
                                                <option value="COMPUTADOR">COMPUTADOR</option>
                                                <option value="PERMIS_TMP">PERMISO TEMPORAL</option>
                                                <option value="COMPENSATORIOS">COMPENSATORIOS</option>
                                                <option value="TABLET">TABLET</option>
                                                <option value="PRESTAMOS">PRESTAMOS</option>
                                                <option value="VACACIONES">VACACIONES</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" for="archivo">
                                                <i class="fas fa-file-alt me-1"></i>
                                                Archivo de Cargo
                                            </label>
                                            <input type="file" class="form-control form-control-sm" id="archivo" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button type="button" id="btnLimpiar" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-undo me-1"></i> Limpiar
                                    </button>
                                    <button type="button" id="btnGuardar" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save me-1"></i> Guardar Entrega
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Visualizador de Archivo -->
                        <div class="col-lg-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-header">
                                    <h6 class="mb-0">Visualizador de Archivo</h6>
                                </div>
                                <div class="card-body d-flex align-items-center justify-content-center"
                                    style="min-height: 400px;">
                                    <!-- El iframe para visualizar PDF/Imágenes se insertará aquí con JavaScript -->
                                    <div id="visualizador-placeholder" class="text-center text-muted">
                                        <i class="fas fa-eye fa-3x mb-3"></i>
                                        <p>La vista previa del archivo aparecerá aquí.</p>
                                    </div>
                                    <iframe id="visualizador"
                                        style="width: 100%; height: 100%; border: none; display: none;"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="tab-pane fade show" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                <div class="container-fluid">
                    <div class="row g-4">
                        <div class="col-lg-4 col-xl-3">
                            <div class="card shadow-sm h-100">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-filter me-2"></i>Filtros de Búsqueda</h6>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <form id="form-filtros">

                                        <div class="mb-3">
                                            <label class="form-label" for="filtro-empleado-nombre"><i
                                                    class="fas fa-user me-1"></i> Empleado</label>
                                            <input type="text" id="filtro-empleado-nombre"
                                                class="form-control form-control-sm"
                                                placeholder="Escribe para buscar un empleado...">
                                            <input type="hidden" id="filtro-empleado-valor">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="filtro-fecha"><i
                                                    class="fas fa-calendar-alt me-1"></i> Fecha de Entrega</label>
                                            <input type="text" class="form-control form-control-sm" id="filtro-fecha"
                                                placeholder="Seleccione una fecha">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label" for="filtro-herramienta"><i
                                                    class="fas fa-tools me-1"></i> Herramienta</label>
                                            <select id="filtro-herramienta" class="form-select form-select-sm">

                                                <option value="0">-- Todas --</option>
                                                <option value="PORTATIL">PORTÁTIL</option>
                                                <option value="TECLADO">TECLADO</option>
                                                <option value="MOUSE">MOUSE</option>
                                                <option value="DIADEMA">DIADEMA</option>
                                                <option value="MONITOR">MONITOR</option>
                                                <option value="DOTACION">DOTACIÓN</option>
                                                <option value="COMPUTADOR">COMPUTADOR</option>
                                                <option value="PERMISO_TMP">PERMISO TEMPORAL</option>
                                                <option value="COMPENSATORIOS">COMPENSATORIOS</option>
                                                <option value="TABLET">TABLET</option>
                                                <option value="PRESTAMOS">PRESTAMOS</option>
                                                <option value="VACACIONES">VACACIONES</option>
                                                <!-- <option value="COMPUTADOR">TABLET</option> -->
                                            </select>
                                        </div>
                                    </form>


                                    <div class="mt-auto">
                                        <div class="d-grid gap-2">
                                            <button type="button" id="btnConsultarHist" class="btn btn-primary">
                                                <i class="fas fa-search me-1"></i>Consultar
                                            </button>
                                            <button type="button" id="btnLimpiarFiltros"
                                                class="btn btn-outline-secondary">
                                                <i class="fas fa-undo me-1"></i>Limpiar Filtros
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-xl-9">
                            <div class="card shadow-sm h-100">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="fas fa-list-ul me-2"></i>Resultados de la Búsqueda</h6>
                                    <span id="contador-registros" class="badge bg-primary rounded-pill">0
                                        Registros</span>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Empleado</th>
                                                    <th>Herramienta</th>
                                                    <th>Fecha Entrega</th>
                                                    <th class="text-center">Soporte</th>
                                                    <!-- <th class="text-center">Acciones</th> -->
                                                </tr>
                                            </thead>
                                            <tbody id="historial-tbody">
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4">
                                                        <i class="fas fa-arrow-left fa-2x mb-2"></i>

                                                        Seleccione los filtros y presione "Consultar".
                                                    </td>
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
    </div>

    <div class="modal fade" id="visualizadorModal" tabindex="-1" aria-labelledby="visualizadorModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="visualizadorModalLabel">Vista Previa del Soporte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="height: 80vh;">
                    <!-- El contenido (imagen o PDF) se cargará aquí -->
                    <iframe id="iframe-soporte" style="width: 100%; height: 100%; border: none;" src=""></iframe>
                </div>
                <div class="modal-footer">
                    <a id="enlace-descarga-soporte" href="#" download class="btn btn-success">
                        <i class="fas fa-download me-1"></i> Descargar
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div id="" class="" style="display: none;"></div>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui.min.js"></script>
    <!-- DataTables (versión compatible) -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Bootstrap 5 -->
    <!-- <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </script>
    <!-- Select2 (versión compatible ) -->
    <script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
    <!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"> -->
    </script>
    <!-- Otras librerías -->
    <script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js"></script>
    <script type="text/javascript" src="../resources/fontawesome-free-6.1.2-web/js/all.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/handsontable@12.1.0/dist/handsontable.full.min.js"></script>
    <!-- Tus scripts personalizados (siempre al final ) -->
    <script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php echo  rand(); ?>"></script>
    <script type="text/javascript" src="../controllers/soportes_humana.js?<?php echo  rand(); ?>"></script>
    <script>
    (function() {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
    </script>
</body>

</html>