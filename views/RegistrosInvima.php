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
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta charset="utf-8">
    <title>Registros Invima</title>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php echo (rand()); ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css">
    <link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php echo (rand()); ?>">

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
    <!-- DataTables FixedHeader CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.dataTables.min.css" />
    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" />

    <style>
        #ui-id-1,
        #ui-id-2 {
            font-size: 13px;
        }

        #select2-zona-results li,
        #select2-oficina-results li {
            font-size: 13px !important;
        }

        .size-11 {
            font-size: 11px;
        }

        .size-12 {
            font-size: 12px;
        }

        .size-13 {
            font-size: 13px;
        }

        .size-14 {
            font-size: 14px;
        }

        .vertical {
            vertical-align: middle;
        }

        .bag-info {
            background-color: #cff4fc !important;
        }

        .text-green {
            color: #055160 !important;
        }

        #loaderInvima {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background-color: rgba(255, 255, 255, 0.8);
            display: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        #loaderInvima img {
            max-width: 500px;
            height: 300px;
            margin-bottom: 10px;
        }

        .no-wrap {
            padding: 0;
            line-height: 2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .label-custom {
            font-size: 14px;
            margin-bottom: 3px;
            color: #979696;
        }

        .subtitle {
            background-color: #cff4fc;
            border: 1px solid #9eeaf9;
            padding: 10px 5px;
            font-size: 14px;
        }

        .comentario {
            background-color: #FFF6D7;
            border: 1px solid #FFE8A1;
        }

        .comentario:focus {
            background-color: #FFF6D7;
            border: 1px solid #FFE8A1;
        }

        .dias-restantes {
            color: black;
            font-weight: 700;
            width: 40%;
        }
    </style>
</head>

<body>
    <div id="tituloModuloCRM" class="alert alert-info" style="font-weight: 500;"><i class="fa-solid fa-star fa-flip"></i>&nbsp;11415 - REGISTROS INVIMA</div>

    <input type="hidden" id="Organizacion" value="" readonly>
    <input type="hidden" value="<?php echo (!empty($_SESSION["ses_DepId"])) ? $_SESSION["ses_DepId"] : ""; ?>" id="DepId" readonly />
    <input type="hidden" value="<?php echo (!empty($_SESSION["ses_NumOrg"])) ? $_SESSION["ses_NumOrg"] : ""; ?>" id="org" readonly />
    <input type="hidden" id="Rol" value="<?php echo (!empty($_SESSION["ses_RolesId"])) ? $_SESSION["ses_RolesId"] : ""; ?>" readonly>
    <input type="hidden" value="<?php echo (!empty($_SESSION["ses_Id"])) ? $_SESSION["ses_Id"] : ""; ?>" id="IdUser" readonly />
    <input type="hidden" value="<?php echo (!empty($_SESSION["ses_OfcVentas"])) ? $_SESSION["ses_OfcVentas"] : ""; ?>" id="ofic" readonly />
    <input type="hidden" value="<?php echo (!empty($_SESSION["ses_Login"])) ? $_SESSION["ses_Login"] : ""; ?>" id="usuario" readonly />

    <div class="container-fluid">
        <!-- MENÚ DE OPCIONES A LOS TABS -->
        <ul class="nav nav-tabs" id="nav-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="btnRegistros" data-bs-toggle="tab" data-bs-target="#dvRegistros" type="button" role="tab" aria-controls="dvRegistros" aria-selected="false">
                    <span class="btn-text">Registrar Consultas</span>
                </button>
            </li>
            <li class="nav-item" role="presentation" id="liConsultas">
                <button class="nav-link" id="btnConsultas" data-bs-toggle="tab" data-bs-target="#dvConsultas" type="button" role="tab" aria-controls="dvConsultas" aria-selected="true">
                    <span class="btn-text">Consultar Registro Invima</span>
                </button>
            </li>
            <li class="nav-item" role="presentation" id="liConsultasAlertas">
                <button class="nav-link" id="btnConsultasAlertas" data-bs-toggle="tab" data-bs-target="#dvConsultasAlertas" type="button" role="tab" aria-controls="dvConsultasAlertas" aria-selected="true">
                    <span class="btn-text">Sistema de Alertas</span>
                </button>
            </li>
        </ul>
        <!-- CONTENIDO DE CADA TAB -->
        <div class="tab-content pt-2" id="nav-tabContent">
            <!-- TAB REGISTROS -->
            <div class="tab-pane fade show active p-2" id="dvRegistros" role="tabpanel" aria-labelledby="nav-profile-tab">
                <div class="container-fluid">
                    <h6 class="text-green mb-2 subtitle">SEGUIMIENTO A REGISTROS INVIMA CM - ROMA</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="fechaConsulta" class="form-label label-custom">Fecha Consulta</label>
                                <input type="date" class="form-control form-control-sm shadow-sm" id="fechaConsulta" placeholder="Fecha Consulta">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="tipoConsulta" class="form-label label-custom">Tipo Consulta</label>
                                <select name="tipoConsulta" id="tipoConsulta" class="form-select form-select-sm shadow-sm">
                                    <option value="">Seleccione el tipo de consulta</option>
                                    <option value="1">PRODUCTOS NUEVOS</option>
                                    <option value="2">SEGUIMIENTO A PRODUCTOS EXISTENTES</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6 d-none" id="divCodigoEAN">
                            <div class="mb-2">
                                <label for="codigoEAN" class="form-label label-custom">Código EAN</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="codigoEAN" placeholder="Código EAN" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6 d-none" id="divCodigoMaterial">
                            <div class="mb-2">
                                <label for="codigoMaterial" class="form-label label-custom">Código Material</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="codigoMaterial" placeholder="Código Material" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="nombreProducto" class="form-label label-custom">Nombre Producto</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="nombreProducto" placeholder="Nombre Producto" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="nombreLaboratorio" class="form-label label-custom">Nombre Laboratorio</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="nombreLaboratorio" placeholder="Nombre Laboratorio" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="nombreDirectorTecnico" class="form-label label-custom">Nombre Director Técnico</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="nombreDirectorTecnico" placeholder="Nombre Director Técnico" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="empresa" class="form-label label-custom">Empresa</label>
                                <select name="empresa" id="empresa" class="form-select form-select-sm shadow-sm">
                                    <option value="">Seleccione la empresa</option>
                                    <option value="1000">1000 - MULTIDROGAS</option>
                                    <option value="2000">2000 - ROMA</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="sede" class="form-label label-custom">Sede</label>
                                <select name="sede" id="sede" class="form-select form-select-sm shadow-sm">

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="numeroSanitario" class="form-label label-custom">Número de Registro Sanitario</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="numeroSanitario" placeholder="Número de Registro Sanitario" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="numeroExpediente" class="form-label label-custom">Número de Registro del Expediente Sanitario</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="numeroExpediente" placeholder="Número de Registro del Expediente Sanitario" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="loteProducto" class="form-label label-custom">Lote del Producto Revisado</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="loteProducto" placeholder="Lote del Producto Revisado" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="fechaVencimiento" class="form-label label-custom">Fecha de Vencimiento del Registro Sanitario</label>
                                <input type="date" class="form-control form-control-sm shadow-sm" id="fechaVencimiento" placeholder="Fecha de Vencimiento del Registro Sanitario">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="estadoRegistro" class="form-label label-custom">Estado del Registro</label>
                                <select name="estadoRegistro" id="estadoRegistro" class="form-select form-select-sm shadow-sm">
                                    <option value="">Seleccione el estado</option>
                                    <option value="1">VIGENTE</option>
                                    <option value="2">NO VIGENTE</option>
                                    <option value="3">EN TRÁMITE DE RENOVACIÓN</option>
                                    <option value="4">VENCIDO</option>
                                    <option value="5">OTRO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="adjunto" class="form-label label-custom">Adjuntar Captura de Pantalla</label>
                                <input type="file" class="form-control form-control-sm shadow-sm" id="adjunto">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 d-none" id="divComentario">
                        <label for="comentario" class="form-label label-custom">Comentario</label>
                        <textarea name="comentario" rows="2" id="comentario" class="form-control shadow-sm comentario" placeholder="Comentario"></textarea>
                    </div>
                    <div class="mt-2 mb-2 d-flex justify-content-end">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btnGuardar">Guardar</button>
                    </div>
                </div>
            </div>
            <!-- TAB CONSULTAS -->
            <div class="tab-pane fade" id="dvConsultas" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="container-fluid">
                    <div class="row align-items-center mb-2">
                        <div class="col-md-3">
                            <button class="btn btn-outline-success btn-sm shadow-sm w-100" id="btnExportar">Exportar a Excel</button>
                        </div>
                        <!-- <div class="col-md-2">
                            <input type="date" class="form-control form-control-sm shadow-sm" id="desde">
                        </div>
                        <div class="col-md-2">
                            <input type="date" class="form-control form-control-sm shadow-sm" id="hasta">
                        </div> -->
                        <div class="col-md-9">
                            <input type="text" class="form-control form-control-sm shadow-sm" placeholder="Filtrar registros..." id="filtroConsultas" autocomplete="off">
                        </div>
                    </div>
                    <div class="mt-2" style="overflow: auto;">
                        <table class="table table-bordered table-hover table-sm" id="tablaConsultas">
                            <thead>
                                <tr>
                                    <th class="bag-info text-green size-14 no-wrap">ID</th>
                                    <th class="bag-info text-green size-14 no-wrap">ORGANIZACIÓN</th>
                                    <th class="bag-info text-green size-14 no-wrap">OFICINA</th>
                                    <th class="bag-info text-green size-14 no-wrap">CÓDIGO MATERIAL</th>
                                    <th class="bag-info text-green size-14 no-wrap">CÓDIGO EAN</th>
                                    <th class="bag-info text-green size-14 no-wrap">NOMBRE PRODUCTO</th>
                                    <th class="bag-info text-green size-14 no-wrap">LOTE PRODUCTO</th>
                                    <th class="bag-info text-green size-14 no-wrap">LABORATORIO</th>
                                    <th class="bag-info text-green size-14 no-wrap">DIRECTOR TÉCNICO</th>
                                    <th class="bag-info text-green size-14 no-wrap">TIPO CONSULTA</th>
                                    <th class="bag-info text-green size-14 no-wrap">ADJUNTO</th>
                                    <th class="bag-info text-green size-14 no-wrap">FECHA CONSULTA</th>
                                    <th class="bag-info text-green size-14 no-wrap">NÚMERO REGISTRO SANITARIO</th>
                                    <th class="bag-info text-green size-14 no-wrap">NÚMERO REGISTRO EXPEDIENTE</th>
                                    <th class="bag-info text-green size-14 no-wrap">FECHA VENCTO. REG. INVIMA</th>
                                    <th class="bag-info text-green size-14 no-wrap">ESTADO REGISTRO</th>
                                    <th class="bag-info text-green size-14 no-wrap">COMENTARIO</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- TAB ALERTAS -->
            <div class="tab-pane fade" id="dvConsultasAlertas" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="container-fluid">
                    <div class="row align-items-center mb-2">
                        <div class="col-md-3">
                            <button class="btn btn-outline-success btn-sm shadow-sm w-100" id="btnExportar2">Exportar a Excel</button>
                        </div>
                        <div class="col-md-9">
                            <input type="text" class="form-control form-control-sm shadow-sm" placeholder="Filtrar registros..." id="filtroConsultas2" autocomplete="off">
                        </div>
                    </div>
                    <div class="mt-2" style="overflow: auto;" id="contenedorTablaAlertas">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LOADING DEL MÓDULO -->
    <div id="loaderInvima" class="" style="display: none;"></div>

    <!-- MODAL -->
    <div class="modal fade" id="modalVistaArchivos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="min-width: 80%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="visorPDF">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php echo (rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php echo (rand()); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
    <script type="text/javascript" src="../controllers/RegistrosInvima.js?<?php echo (rand()); ?>"></script>
</body>

<!-- DataTables JS -->
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<!-- DataTables FixedHeader JS -->
<script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
<!-- DataTables Buttons JS -->
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

</html>