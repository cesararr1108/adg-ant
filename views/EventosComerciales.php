<?php session_start(); ?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Eventos comerciales</title>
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

    .input-group-text {
        background-color: #FFFFFF !important;
    }

    .form-control {
        border: 1px solid #AFAFAF
    }

    .thead-list-eventos {
        position: sticky;
        top: 0;
        background-color: #ffffff;
        animation: 1s ease-in;
    }

    .rows-lab {
        border: 1px solid #F0F0F0;
        border-radius: 5px;
        margin: 2px;
        background-color: #F5F5F5
    }

    #tablaEventos thead tr th {
        font-size: .93rem !important;
        font-weight: 700;
    }

    .handsontable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        height: 30px;
        text-align: center;
        border: 1px solid #ccc !important;
        font-weight: 600;
        font-size: .8rem;
        text-align: left;
        color: red;
    }

    .handsontable th {
        border: 1px solid #ccc !important;
        font-weight: 500;
        font-size: .86rem;
        color: #055160;
    }

    .low-percentage {
        background-color: #ec7063 !important;
    }

    .medium-percentage {
        background-color: #f9e79f !important;
    }

    .high-percentage {
        background-color: #1abc9c !important;
    }

    #tablaOficinas thead tr th {
        font-weight: 700;
        color: #055160;
        text-transform: uppercase;
    }

    #tablaEventos thead tr th {
        font-weight: 700;
        color: #055160;
        text-transform: uppercase;
    }

    #tablaPresupuestoEvento thead tr th {
        font-weight: 700;
        color: #055160;
        text-transform: uppercase;
    }

    #tablaPresupuestoZona thead tr th {
        font-weight: 700;
        color: #055160;
        text-transform: uppercase;
    }

    #tablaDatos thead tr th {
        font-weight: 700;
        color: #055160;
        text-transform: uppercase;
    }

    #tablaOficinas tfoot tr td {
        font-weight: 400;
        font-size: larger;
    }

    .btn-bar {
        width: 120px;
    }

    select>option {
        font-size: 13px;
    }

    .no-wrap {
        padding: 0;
        line-height: 2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .text-green {
        color: #055160;
    }

    .size-16 {
        font-size: 16px;
        font-weight: 500 !important;
    }

    .size-15 {
        font-size: 15px;
    }

    .size-14 {
        font-size: 14px;
    }

    .size-13 {
        font-size: 13px;
    }

    /* Comienzan clases Jhon */
    .modal-header {
        color: #055160;
        Background-color: #cff4fc;
        border-color: #b6effb
    }

    .error-message {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .field-error {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }

    /* .currency-format {
        text-align: right;
    } */

    .loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }

    /* Estilos para Historial Eventos */
    /*Loader*/
    #loaderEventosComerciales {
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

    #loaderEventosComerciales img {
        max-width: 500px;
        height: 300px;
        margin-bottom: 10px;
    }

    .text-green {
        color: #055160 !important;
    }

    .bag-info {
        background-color: #cff4fc !important;
    }

    /*Fin Estilos para Historial Eventos */

    /*Menu opciones presupuesto mercadeo*/
    .dropdown-menu button.dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        transition: background-color 0.2s ease;
    }

    .dropdown-menu button.dropdown-item:hover {
        background-color: #f1f1f1;
    }

    .custom-modal-width {
        max-width: 85vw;
        width: 85vw;
    }

    .celda-acciones {
        white-space: nowrap;
    }

    #modalDetallesEvento .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }
    .ui-autocomplete {
    z-index: 99999999 !important; /* o más alto que el modal */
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

    <!-- VISTA GENERAL CREACIÓN - BÚSQUEDA EVENTO -->
    <div class="alert alert-info mb-2" style="font-weight: 500;"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0632 -
        EVENTOS COMERCIALES</div>
    <div class="container-fluid">
        <nav class="row p-1">
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
                    type="button" role="tab" aria-controls="nav-home" aria-selected="true"><i class="fa fa-pencil"></i>
                    &nbsp;Creación</button>
                <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                    type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><i
                        class="fa fa-search"></i>&nbsp;Búsqueda</button>
                <button class="nav-link" id="historial" data-bs-toggle="tab" data-bs-target="#nav-profile2"
                    type="button" role="tab" aria-controls="nav-profile2" aria-selected="false"><i
                        class="fa fa-search"></i>&nbsp;Historial</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div style="width: 95%; margin: 0 auto;">
                    <form class="form needs-validation mt-3" id="form" onsubmit="event.preventDefault();" novalidate>
                        <input type="hidden" id="org" name="organizacion_ventas" value="" readonly />
                        <input type="hidden" id="usuario" name="usuario" value="" readonly />
                        <input type="hidden" readonly id="id" value="0" name="id" />
                        <div class="card shadow-sm p-3">
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="m-1">Nombre del evento</label>
                                    <input type="text" class="form-control form-control-sm shadow-sm"
                                        placeholder="Nombre del evento" id="nombre" maxlength="255" minlength="10"
                                        name="nombre" required style="text-transform: uppercase;" />
                                    <div class="invalid-feedback"> El nombre es obligatorio! </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="m-1">Oficina</label>
                                    <select class="form-select form-select-sm shadow-sm" id="oficinas"
                                        name="oficina_ventas" required>
                                    </select>
                                    <div class="invalid-feedback"> Por favor seleccione la oficina! </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="m-1">Fecha inicio evento</label>
                                    <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                        name="fecha_inicio" id="fecha_inicial" required>
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="m-1">Fecha final evento</label>
                                    <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                        name="fecha_fin" id="fecha_final" required>
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="m-1">Fecha fin viajeros terrestre</label>
                                    <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                        name="fecha_fin_terrestre" id="fecha_fin_terrestre" required>
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="m-1">Fecha fin viajeros aéreos</label>
                                    <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                        name="fecha_fin_aereo" id="fecha_fin_aereo" required>
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <label class="m-1">Presupuesto min. Aereos</label>
                                    <input type="text"
                                        class="form-control form-control-sm fechas format-number shadow-sm"
                                        placeholder="Presupuesto min. Aereos" name="presupuesto_aereo"
                                        id="presupuesto_aereos" required onKeyPress="return vnumeros(event)">
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="m-1">Presupuesto min. Terrestres</label>
                                    <input type="text"
                                        class="form-control form-control-sm fechas format-number shadow-sm"
                                        placeholder="Presupuesto min. Terrestres" name="presupuesto_terrestre"
                                        id="presupuesto_terrestres" required onKeyPress=" return vnumeros(event)">
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label class="m-1">Fecha fin convocatoria</label>
                                    <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                        name="fecha_fin_convocatoria" id="fecha_fin_convocatoria" required>
                                    <div class="invalid-feedback"> Este campo es obligatorio! </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="m-1">Evento cierre</label>
                                    <div class="input-group mb-3 ">
                                        <select class="form-select form-select-sm shadow-sm" id="eventos_cierres"
                                            name="id_evento_cierre">
                                        </select>
                                        <span class="input-group-md" id="basic-addon1">
                                            <button type="button" style="height: 33px; display: flex;"
                                                class="btn btn-sm btn-outline-primary p-2 shadow-sm"
                                                id="add-evento-cierre"><i class="fa fa-plus-circle"></i></button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="m-1">Estado</label>
                                    <select class="form-select form-select-sm shadow-sm" name="estado" id="estado">
                                        <option value="A" selected>Activo</option>
                                        <option value="I">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row p-1">
                                <div class="card shadow-sm border-1 p-2 border-light">
                                    <h5 style="font-weight: 400;"><i class="fa-solid fa-location-dot"></i> Info de lugar
                                        y logistica</h5>
                                    <div class="row p-1">
                                        <div class="col-md-6">
                                            <label class="m-1">Lugar del sitio</label>
                                            <div class="input-group mb-3"> <span class="input-group-text text-primary">
                                                    <i class="fa-solid fa-hotel"></i> </span>
                                                <input class="form-control form-control-sm text-primary shadow-sm"
                                                    maxlength="60" id="info_lugar" name="info_lugar" required>
                                                <div class="invalid-feedback"> Por favor digite el lugar donde sera el
                                                    evento! </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="m-1">Dirección</label>
                                            <div class="input-group mb-3"> <span class="input-group-text text-primary">
                                                    <i class="fa-regular fa-map"></i> </span>
                                                <input class="form-control form-control-sm text-primary shadow-sm"
                                                    maxlength="60" id="info_direccion" name="info_direccion" required>
                                                <div class="invalid-feedback"> Por favor digite la dirección! </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row p-1">
                                        <div class="col-12">
                                            <label class="m-1">Premios</label>
                                            <div class="input-group mb-3"> <span class="input-group-text text-primary">
                                                    <i class="fa-solid fa-trophy"></i> </span>
                                                <textarea class="form-control text-primary shadow-sm" rows="2"
                                                    id="info_premios" maxlength="150" name="info_premios"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row p-1 mt-2">
                                <div class="col-md-8">
                                    <label class="m-1">Laboratorios participantes</label>
                                    <input type="file" class="form-control form-control-sm shadow-sm" id="lab-csv">
                                </div>
                                <div class="col-sm-6 mt-2 col-md-2 d-flex">
                                    <button type="button"
                                        class="btn btn-outline-success btn-sm w-100 align-self-end shadow-sm add-row-lab "
                                        id="add-row-lab"> <i class="fa-solid fa-plus"></i> Agregar </button>
                                </div>
                                <div class="col-sm-6 mt-2 col-md-2 d-flex">
                                    <button type="button"
                                        class="btn btn-outline-warning btn-sm w-100 align-self-end shadow-sm"
                                        onClick="limpiarListLab(1)"> <i class="fa-solid fa-broom"></i> Limpiar </button>
                                </div>
                            </div>
                            <div class="row" id="list-lab"></div>
                            <div class="row">
                                <div class="col m-1">
                                    <div class="card p-1 mt-2">
                                        <label class="m-1">Banner 1</label>
                                        <input type="file" class="form-control form-control-sm shadow-sm"
                                            onchange="previewImage(event, '#img-banner-1')" id="img_publicitaria_1"
                                            name="img_publicitaria_1">
                                        <img class="" src="" id="img-banner-1" width="100%" height="130">
                                        <label class="m-1">Banner 2</label>
                                        <input type="file" class="form-control form-control-sm shadow-sm"
                                            onchange="previewImage(event, '#img-banner-2')" id="img_publicitaria_2"
                                            name="img_publicitaria_2">
                                        <img class="" src="" id="img-banner-2" width="100%" height="130">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col m-1">
                                    <button class="btn btn-outline-success btn-sm shadow-sm" type="submit"
                                        id="guardar"><i class="fa-regular fa-floppy-disk"></i><span
                                            class="p-1">Guardar</span></button>
                                    <button class="btn btn-outline-secondary btn-sm shadow-sm" id="nuevo"
                                        type="reset"><i class="fa-solid fa-file-circle-plus"></i><span
                                            class="p-1">Nuevo</span></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="tab-pane fade p-2" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                <div style="width: 98%; margin: 0 auto;">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="m-1">Fecha inicio evento</label>
                            <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                name="sh_fecha_inicio" id="sh_fecha_inicio" required>
                        </div>
                        <div class="col-md-3">
                            <label class="m-1">Fecha final evento</label>
                            <input type="date" class="form-control form-control-sm fechas shadow-sm"
                                name="sh_fecha_final" id="sh_fecha_final" required>
                        </div>
                        <div class="col-md-3">
                            <label class="m-1">Estado</label>
                            <select class="form-select form-select-sm shadow-sm" id="sh_estado">
                                <option value="A">Activos</option>
                                <option value="I">Inactivos</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="m-1">Oficina</label>
                            <select name="sh_oficinas" id="sh_oficinas" class="form-select form-select-sm shadow-sm">
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="container-fluid mt-4">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control form-control-sm shadow-sm" id="filtro"
                                    placeholder="Nombre / Oficina / Usuario">
                                <span class="input-group-text text-primary">
                                    <button class="btn btn-sm btn-outline-primary" id="buscar-evento"><i
                                            class="fa-solid fa-search"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <h5 style="font-weight: 400; font-size: 16px; text-align: right;">TOTAL EVENTOS: <span
                                id="n-result-busqueda" style="font-size: 20px; font-weight: 700;">0</span></h5>
                        <div class="p-1" id="result"></div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade p-2" id="nav-profile2" role="tabpanel" aria-labelledby="nav-profile-tab">
                <div class="container-fluid py-4">
                    <!-- Sección de Filtros Principal -->
                    <div class="card shadow-sm p-3">
                        <div class="mb-4">
                            <div class="alert alert-warning d-flex justify-content-center align-items-center gap-3 mb-3 mt-2"
                                role="alert">
                                <svg class="svg-inline--fa fa-triangle-exclamation fa-xl" aria-hidden="true"
                                    focusable="false" data-prefix="fas" data-icon="triangle-exclamation" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M506.3 417l-213.3-364c-16.33-28-57.54-28-73.98 0l-213.2 364C-10.59 444.9 9.849 480 42.74 480h426.6C502.1 480 522.6 445 506.3 417zM232 168c0-13.25 10.75-24 24-24S280 154.8 280 168v128c0 13.25-10.75 24-23.1 24S232 309.3 232 296V168zM256 416c-17.36 0-31.44-14.08-31.44-31.44c0-17.36 14.07-31.44 31.44-31.44s31.44 14.08 31.44 31.44C287.4 401.9 273.4 416 256 416z">
                                    </path>
                                </svg>
                                <div style="font-weight: 500;"> Ten en cuenta que esta consulta puede tardar algunos
                                    segundos en completarse. Por
                                    favor, espera mientras se procesa la información. </div>
                            </div>

                            <!-- Filtros Principales -->
                            <div class="row g-3">
                                <div class="col-lg-2 col-md-4 col-sm-6">
                                    <label class="form-label" for="anioEvento"><i class="fas fa-calendar me-1"></i>
                                        Año</label>
                                    <select id="anioEvento" class="form-select form-select-sm">
                                        <option value="2020">2020</option>
                                        <option value="2021">2021</option>
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025" selected>2025</option>
                                        <option value="2026">2026</option>
                                        <option value="2027">2027</option>
                                        <option value="2028">2028</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <label class="form-label" for="oficinaEvento"><i class="fas fa-building me-1"></i>
                                        Oficina de Ventas</label>
                                    <select id="oficinaEvento" class="form-select form-select-sm">
                                    </select>
                                </div>

                                <!-- <div class="col-lg-3 col-md-4 col-sm-6">
                                    <label class="form-label" for="eventoEspecifico"><i class="fas fa-star me-1"></i>
                                        Evento
                                        Específico</label>
                                    <select id="eventoEspecifico" class="form-select form-select-sm">
                                        <option value="T">Todos los eventos</option>

                                    </select>
                                </div> -->

                                <div class="col-lg-2 col-md-4 col-sm-12">
                                    <label class="form-label d-none d-md-block invisible">Acciones</label>
                                    <div class="d-flex gap-2">
                                        <button type="button" id="btnConsultarHist"
                                            class="btn btn-primary btn-sm flex-fill"> <i
                                                class="fas fa-search me-1"></i>Consultar </button>
                                        <button type="button" id="btnLimpiar" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-undo"></i> </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4 opacity-25">
                    <!-- Contenedor de Resultados -->
                    <div id="HistorialEventosMer" class="mt-4"> </div>

                    <!-- Resumen de Resultados -->
                    <div class="mt-4" id="resumenResultados" style="display: none;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h6 class="mb-1"> <i class="fas fa-chart-bar me-2 text-primary"></i>Resumen de
                                    Resultados </h6>
                                <div class="d-flex flex-wrap gap-4"> <small class="text-muted"><strong
                                            id="totalEventos">0</strong> eventos
                                        encontrados</small> <small class="text-muted"><strong
                                            id="totalPresupuesto">$0</strong> presupuesto
                                        total</small> <small class="text-muted"><strong id="totalVentas">$0</strong>
                                        ventas
                                        totales</small> </div>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <button class="btn btn-outline-primary btn-sm me-2"> <i
                                        class="fas fa-download me-1"></i>Exportar </button>
                                <button class="btn btn-outline-secondary btn-sm"> <i
                                        class="fas fa-print me-1"></i>Imprimir </button>
                            </div>
                        </div>
                    </div>

                    <!-- Contenedor de Resultados -->
                    <!-- <div id="HistorialEventosMer" class="mt-4">
                       
                    </div> -->
                </div>
            </div>

            <!-- Template para los ítems de presupuesto -->
            <template id="itemTemplate">
                <div class="card mb-3 item-presupuesto" data-item-id="">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Descripción <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control item-descripcion"
                                    placeholder="Descripción del ítem" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Cantidad</label>
                                <input type="number" class="form-control item-cantidad" placeholder="0" min="0"
                                    step="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Valor Unidad</label>
                                <input type="text" class="form-control item-valor-unidad" placeholder="$0">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Presupuesto</label>
                                <input type="text" class="form-control item-presupuesto" placeholder="$0" readonly>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Ejecutado</label>
                                <input type="text" class="form-control item-ejecutado" placeholder="$0">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-danger btn-sm d-block btn-eliminar-item"> <i
                                        class="fas fa-trash"></i> </button>
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Proveedor</label>
                                <input type="text" class="form-control item-proveedor"
                                    placeholder="Nombre del proveedor">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Factura</label>
                                <input type="text" class="form-control item-factura" placeholder="Número de factura">
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
    <!-- MODAL SEGUIMIENTO EVENTOS -->
    <div class="modal fade animate__animated animate__fadeIn" id="modalSeguimiento" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="min-width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <h5></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5 class="mb-3" style="color: #055160; text-align: center; font-weight: 400;">CONSOLIDADOS POR
                        OFICINA</h5>
                    <div style="overflow: auto;" class="mb-3">
                        <table id="tablaOficinas" class="table table-bordered table-hover" style="width: 100%;">
                            <thead class="table-info">
                                <tr>
                                    <th>OFICINA</th>
                                    <th>VALOR PASSPORT</th>
                                    <th>VALOR FACTURADO</th>
                                    <th>VALOR PENDIENTE</th>
                                    <th>% CUMPLIMIENTO</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr style="background-color: #cff4fc;">
                                    <td class="size-16 text-green">TOTALES</td>
                                    <td class="size-16 text-green" id="tPassport"></td>
                                    <td class="size-16 text-green" id="tFacturado"></td>
                                    <td class="size-16 text-green" id="tPendiente"></td>
                                    <td class="size-16 text-green" id="tPorcentaje"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <nav class="row p-1">
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="tabConsolidados" data-bs-toggle="tab"
                                data-bs-target="#consolidados" type="button" role="tab" aria-controls="nav-home"
                                aria-selected="true"><i class="fa-solid fa-rectangle-list"></i>
                                &nbsp;Consolidados</button>
                            <button class="nav-link" id="tabDetalles" data-bs-toggle="tab" data-bs-target="#detalles"
                                type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><i
                                    class="fa-solid fa-bars"></i>&nbsp;Detalles</button>
                            <button class="nav-link" id="tabZonas" data-bs-toggle="tab" data-bs-target="#zonas"
                                type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><i
                                    class="fa-solid fa-location-dot"></i></i>&nbsp;Zonas</button>
                            <button class="nav-link" id="tabConsolidados2" data-bs-toggle="tab"
                                data-bs-target="#consolidados2" type="button" role="tab" aria-controls="nav-profile"
                                aria-selected="false"><i class="fa-solid fa-eye"></i>&nbsp;Seguimiento compras</button>
                        </div>
                    </nav>
                    <div class="tab-content " id="nav-tabContent">
                        <div class="tab-pane fade show active " id="consolidados" role="tabpanel"
                            aria-labelledby="nav-home-tab">
                            <div class="mb-2">
                                <button class="btn btn-outline-success btn-sm" id="btnExportConsolidado"> <i
                                        class="fa-solid fa-file-excel"></i> Exportar a Excel </button>
                            </div>
                            <div id="handsontable2"></div>
                        </div>
                        <div class="tab-pane fade" id="detalles" role="tabpanel" aria-labelledby="nav-profile-tab">
                            <div class="mb-2">
                                <button class="btn btn-outline-success btn-sm" id="btnExportDetalle"> <i
                                        class="fa-solid fa-file-excel"></i> Exportar a Excel </button>
                            </div>
                            <div id="handsontable1"></div>
                        </div>
                        <div class="tab-pane fade" id="zonas" role="tabpanel" aria-labelledby="nav-profile-tab">
                            <div class="mb-2">
                                <button class="btn btn-outline-success btn-sm" id="btnExportZona"> <i
                                        class="fa-solid fa-file-excel"></i> Exportar a Excel </button>
                            </div>
                            <div id="handsontable3"></div>
                        </div>
                        <div class="tab-pane fade" id="consolidados2" role="tabpanel" aria-labelledby="nav-profile-tab">
                            <div class="mb-2">
                                <button class="btn btn-outline-success btn-sm" id="btnExportConso2"> <i
                                        class="fa-solid fa-file-excel"></i> Exportar a Excel </button>
                            </div>
                            <div id="handsontable5"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DETALLE CONSOLIDADOS -->
    <div class="modal fade" id="modalDetalleConso" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xxl custom-modal-width modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <h5></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <button class="btn btn-outline-success btn-sm" id="btnExportDetalleConsolidado"> <i
                                class="fa-solid fa-file-excel"></i> Exportar a Excel </button>
                    </div>
                    <div id="handsontable4"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Presupuesto eventos mercadeo-->
    <div class="modal fade" id="modalPresupuestoMercadeo" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <!-- Usamos modal-xl en vez de min-width -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalPresupuestoMerc">Presupuesto Mercadeo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> </div>
            </div>
        </div>
    </div>

    <!-- MODAL ASIGNACIÓN PRESUPUESTO -->
    <div class="modal fade" id="modalPresupuesto" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" style="min-width: 80%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <h5 style="font-weight: 500; color: #055160;">ASIGNACIÓN DE PRESUPUESTO EVENTO <span
                                id="tituloModalPresu" style="font-size: medium;"></span></h5>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-flex justify-content-center align-items-center gap-3 mb-3 mt-2"
                        role="alert"> <i class="fa-solid fa-triangle-exclamation fa-xl"></i>
                        <div style="font-weight: 500;"> El presupuesto solo podrá cargarse en el sistema hasta el día
                            final de la convocatoria, a
                            las 5:00 PM </div>
                    </div>
                    <h5 class="text-center mb-3" style="color: #055160; font-weight: 400;">CREAR PRESUPUESTO EVENTO
                        OFICINA</h5>
                    <form class="mb-1" id="formularioPresupuesto">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="idEventoPresu">Evento</label>
                                    <input type="text" id="idEventoPresu" class="form-control form-control-sm shadow-sm"
                                        name="ID_EVENTO" readonly>
                                </div>
                                <div class="form-group mt-2">
                                    <label for="eventoAnterior">Evento anterior</label>
                                    <input type="text" id="eventoAnterior"
                                        class="form-control form-control-sm shadow-sm" name="EVENTO_ANTERIOR">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="oficinaPresupuesto">Oficina</label>
                                    <select class="form-select form-select-sm shadow-sm" name="OFICINA_VENTAS"
                                        id="oficinaPresupuesto">
                                    </select>
                                </div>
                                <div class="form-group mt-2">
                                    <label for="presupuesto">Presupuesto</label>
                                    <input type="text" id="presupuesto" class="form-control form-control-sm shadow-sm"
                                        name="PRESUPUESTO">
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="d-flex justify-content-end">
                        <button id="btnPresupuesto" class="btn btn-outline-primary btn-sm">Agregar</button>
                    </div>
                    <div class="mt-2" id="containerTablaPresupuesto"> </div>
                </div>
            </div>
        </div>
    </div>
    <!-- MODAL SEGUIMIENTO LABORATORIOS CONFIRMADOS -->
    <div class="modal fade" id="modalSeguimientoLabConfirmados" aria-labelledby="modalSeguimientoLabConfirmadosLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xxl custom-modal-width modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <!-- CABECERA -->
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSeguimientoLabConfirmadosLabel"> Seguimiento Laboratorios
                        Confirmados <span id="tituloModalLabConfirmados" style="font-size: medium;"></span> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <!-- Pega esto dentro de tu <div class="modal-body"> -->

                    <!-- Contenedor principal con Flexbox para los dos paneles -->
                    <div class="d-flex" id="panelMaestroDetalle" style="min-height: 70vh;">

                        <!-- ============================================= -->
                        <!-- PANEL IZQUIERDO (LISTA MAESTRA)               -->
                        <!-- ============================================= -->
                        <div class="p-3 bg-light" style="width: 40%; border-right: 1px solid #dee2e6;">
                            <h5 class="mb-3">Laboratorios</h5>
                            <input type="text" id="busquedaMaestro" class="form-control mb-3"
                                placeholder="🔍 Buscar laboratorio...">

                            <!-- Contenedor de la lista con scroll -->
                            <div id="listaMaestraLabs" class="list-group"
                                style="overflow-y: auto; height: calc(70vh - 100px);">
                                <!-- Loader inicial que se reemplazará con la lista -->
                                <div class="text-center p-5">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================= -->
                        <!-- PANEL DERECHO (FORMULARIO DE DETALLE)          -->
                        <!-- ============================================= -->
                        <div class="p-4" style="width: 60%;">
                            <div id="panelDetalleContenido">
                                <!-- Estado por defecto: Mensaje de bienvenida -->
                                <div id="panelDetalleVacio"
                                    class="text-center d-flex align-items-center justify-content-center h-100">
                                    <div> <i class="fas fa-arrow-left fa-3x text-muted mb-3"></i>
                                        <h4>Seleccione un laboratorio</h4>
                                        <p class="text-muted">Haga clic en un laboratorio de la lista para ver o editar
                                            los detalles de su participación.</p>
                                    </div>
                                </div>

                                <!-- Busca este formulario en tu HTML y reemplázalo con esta versión completa -->

                                <form id="formDetalleLab" class="d-none">
                                    <!-- Título dinámico -->
                                    <h4 id="nombreLabEnDetalle" class="mb-1 text-primary"></h4>
                                    <p id="codigoLabEnDetalle" class="text-muted mb-4"></p>

                                    <!-- IDs ocultos para la lógica de guardado -->
                                    <input type="hidden" id="detalle_id_evento">
                                    <input type="hidden" id="detalle_id_lab_confirmado">
                                    <input type="hidden" id="detalle_codigo_sap">

                                    <!-- Fila de Inputs -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_nombreStand" class="form-label">Nombre Stand <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="detalle_nombreStand" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_tipoStand" class="form-label">Tipo de Stand <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" id="detalle_tipoStand" required>
                                                <option value="" disabled>Seleccione...</option>
                                                <option value="GOLD">GOLD</option>
                                                <option value="SILVER">SILVER</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_contactoEjecutivo" class="form-label">Contacto
                                                Ejecutivo</label>
                                            <input type="text" class="form-control" id="detalle_contactoEjecutivo">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_responsable" class="form-label">Responsable</label>
                                            <input type="text" class="form-control" id="detalle_responsable">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_valorParticipacion" class="form-label">Valor
                                                Participación</label>
                                            <input type="text" class="form-control currency-format"
                                                id="detalle_valorParticipacion" placeholder="$0">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_premio" class="form-label">Premio</label>
                                            <input type="text" class="form-control currency-format" id="detalle_premio"
                                                placeholder="$0">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_valorTotal" class="form-label">Valor Total</label>
                                            <input type="text" class="form-control currency-format bg-light"
                                                id="detalle_valorTotal" placeholder="$0" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="detalle_tipoCobro" class="form-label">Tipo de Cobro</label>
                                            <select class="form-select" id="detalle_tipoCobro">
                                                <option value="" disabled>Seleccione...</option>
                                                <option value="NOTA">NOTA</option>
                                                <option value="FACTURA">FACTURA</option>
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="my-4">

                                    <!-- Botones de Acción -->
                                    <div class="d-flex justify-content-between">
                                        <button type="button" id="btnGuardarDetalle" class="btn btn-primary"> <i
                                                class="fas fa-save me-2"></i>Guardar Cambios </button>
                                        <button type="button" id="btnEliminarDetalle"
                                            class="btn btn-outline-danger d-none"> <i
                                                class="fas fa-trash-alt me-2"></i>Eliminar Confirmación </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Ranking del Evento -->
    <div class="modal fade" id="modalDetallesEvento" tabindex="-1" aria-labelledby="tituloModalDetalles"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalDetalles"> <i class="fas fa-chart-bar me-2"></i> Seguimiento
                        del Evento </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-4">
                        <h4 id="nombreEventoEnModal" class="text-primary"></h4>
                        <p class="text-muted">Análisis de rendimiento de clientes y oficinas.</p>
                    </div>

                    <!-- Contenedor ÚNICO para todo el contenido dinámico -->
                    <div id="contenidoDinamicoModal">
                        <!-- El loader O los gráficos irán aquí -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ASIGNACIÓN PRESUPUESTO ZONA -->
    <div class="modal fade" id="modalPresupuestoZona" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" style="min-width: 80%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <h5>ASIGNACIÓN DE PRESUPUESTO ZONA</h5>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-3">
                        <p style="margin: auto; font-weight: 700; color: #055160;">TOTAL PRESUPUESTO: <span
                                style="font-weight: 700; font-size: large;" id="totalPresupuesto">$0</span></p>
                        <button class="btn btn-outline-primary btn-sm" id="btnGuardarPresupuesto"> <i
                                class="fa-solid fa-floppy-disk"></i> Guardar </button>
                        <button class="btn btn-outline-danger btn-sm" id="btnEliminarPresupuesto1"> <i
                                class="fa-regular fa-trash-can"></i> Eliminar </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div id="containerTablaPresupuestoZona"> </div>
                </div>
            </div>
        </div>
    </div>
    <!-- MODAL PORTAFOLIO -->
    <div class="modal fade" id="modalPortafolio" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" style="min-width: 80%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">
                        <h5 style="font-weight: 500; color: #055160; text-transform: uppercase;">Asignación de
                            Portafolio Evento <span id="tituloModalPorta" style="font-size: medium;"></span></h5>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-3">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-flex justify-content-center align-items-center gap-3 mb-3 mt-2"
                        role="alert"> <i class="fa-solid fa-triangle-exclamation fa-xl"></i>
                        <div style="font-weight: 500;"> El portafolio de materiales solo podrá cargarse en el sistema
                            hasta el día final de la
                            convocatoria, a las 5:00 PM </div>
                    </div>
                    <div class="row shadow-sm py-2 w-90 mx-auto mb-3 mt-2" id=barraFiltros>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="archivo">Cargar portafolio</label>
                                <input type="file" class="form-control form-control-sm" accept=".csv" id="archivo">
                            </div>
                        </div>
                        <div class="col-md-8 align-self-end">
                            <div class="row">
                                <div class="col-md-3">
                                    <button class="btn btn-outline-warning btn-sm w-100" title="Cargar"
                                        id="btnCargarDatos"> <i class="fa-solid fa-arrow-up-from-bracket"></i> Cargar
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-outline-success btn-sm w-100" title="Guardar"
                                        id="btnGuardarDatos"> <i class="fa-solid fa-floppy-disk"></i> Guardar </button>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-outline-dark btn-sm w-100" title="Limpiar"
                                        id="btnLimpiarDatos"> <i class="fa-solid fa-eraser"></i> Limpiar </button>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-outline-primary btn-sm w-100" title="Ver portafolio"
                                        id="btnVerPortafolio"> <i class="fa-solid fa-briefcase"></i> Ver portafolio
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p id="errorMessages" style="color: red; font-weight: bold;"></p>
                    <div style="overflow: auto;">
                        <table id="tablaDatos" class="table table-sm table-bordered table-hover" style="width: 100%;">
                            <thead class="table-info">
                                <tr id="tableHeader"></tr>
                            </thead>
                            <tbody id="tableBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- MODAL CREACION DE EVENTOS DE CIERRES  -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Creación de eventos de cierre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label class="p-1">Nombre</label>
                    <input class="form-control" id="nombre_evento_cierre">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-outline-info" id="guardar_evento_cierre">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- MODAL LABORATORIOS -->
    <div class="modal fade bd-example-modal-lg" id="modal-labs" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog modal-xl">
            <form class="form needs-validation mt-3" id="form2" onsubmit="event.preventDefault();" novalidate>
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Laboratorios participantes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id-evento-modal" readonly>
                        <div class="row p-1">
                            <div class="col-9 ">
                                <label class="m-1 cl_input_csv_lab">Laboratorios participantes</label>
                                <input type="file" class="form-control cl_input_csv_lab" id="lab-csv-modal"
                                    name="lab-csv-modal">
                            </div>
                            <div class="col-1">
                                <label class="m-1 ">Agregar</label>
                                <center>
                                    <button type="button"
                                        class="btn btn-outline-success shadow-sm add-row-lab-modal "><i
                                            class="fa-solid fa-plus"></i></button>
                                </center>
                            </div>
                            <div class="col-2 text-center">
                                <label class="m-1">Eliminar lab</label>
                                <center>
                                    <button type="button" class="btn btn-outline-danger shadow-sm"
                                        onClick="EliminarLabsSave()"><i class="fa-solid fa-trash "></i></button>
                                </center>
                            </div>
                        </div>
                        <div class="row" id="list-lab-modal"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-outline-success" id="guardar-lab-modal"><i
                                class="fa-solid fa-flask"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-outline-danger" id="cancelar-lab-modal"
                            data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i>&nbsp;Cancelar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal para Detalles del Evento -->

    <div class="modal fade" id="modalDetallesEvento" tabindex="-1" aria-labelledby="tituloModalDetalles"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalDetalles"> <i class="fas fa-chart-bar me-2"></i> Seguimiento
                        del Evento </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-4">
                        <h4 id="nombreEventoEnModal" class="text-primary"></h4>
                        <p class="text-muted">Análisis de rendimiento de clientes y oficinas.</p>
                    </div>
                    <!-- Contenido dinámico -->
                    <div id="contenidoDinamicoModal">
                        <!-- Loader o gráficos -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <div id="loaderEventosComerciales" class="" style="display: none;"></div>
    <!-- ================== SCRIPTS JS ================== -->
    <!-- jQuery y jQuery UI (tus versiones base ) -->
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui.min.js"></script>
    <!-- DataTables (versión compatible) -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Bootstrap 5 -->
    <!-- <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
    <script type="text/javascript" src="../controllers/EventosComerciales.js?<?php echo  rand(); ?>" charset="utf-8">
    </script>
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