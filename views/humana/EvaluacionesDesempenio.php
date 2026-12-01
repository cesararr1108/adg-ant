<?php session_start(); ?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <link type="text/css" rel="stylesheet"
        href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
    <!-- 
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
-->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles">
    <link rel="stylesheet" type="text/css" href="../../resources/css/Generales.css?<?php  echo(rand()); ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
        integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link type="text/css" rel="stylesheet" href="../../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
    <link type="text/css" rel="stylesheet" href="../../resources/select2/css/select2.css">
    <!-- CSS only -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Edu+SA+Beginner:wght@500&display=swap" rel="stylesheet">
    <style>
    #result_list_evaluaciones {
        font-family: 'Edu SA Beginner', cursive;
    }

    .datos tr td {
        font-size: 0.8em
    }

    .swal2-popup {
        font-size: 0.9rem !important;
    }

    .option_select_competencias_list {
        text-shadow: 0 1px 0 rgba(0, 0, 0, 0.4);
        margin: 40px;
        color: #3A3A3A;
    }

    .comp_asoc_rol {
        background: #FF9FA6;
    }

    .comp_asic_proceso {
        background: #A5C0FF;
    }

    .ui-menu-item {
        /*	background-color: #509FFF*/
    }

    .autompletable {

        border: none;
        outline: none;
        width: 100%;
        border-radius: none;
        height: 30px;
        margin: none;
        padding: 9px;
        border-bottom: 1px solid #B1B1B1;
        border-right: 1px solid #EDEDED;
    }

    .autompletable:focus {
        background-color: #DBF6FF;
    }

    .autompletable:hover {
        background-color: #AFEBFF;
    }

    .list_table_colaboradores {
        border: 1px solid #DDDDDD;
    }

    .required {

        text-align: center;
        outline: none;
        font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif";
        font-weight: 600;
        color: #FF4F51
    }

    .required option {
        text-align: left;
    }



    .select2,
    .required {
        border: none;
    }

    .list_table_colaboradores tr td:first-child {
        text-align: center;
        border-radius: 30px;
    }


    .parpadea {
        content: :'Requerido',
            animation-name: parpadeo;
        animation-duration: 1s;
        animation-timing-function: linear;
        animation-iteration-count: infinite;
        border-bottom: #C70003 0.5px solid;
        -webkit-box-shadow: -1px -1px 5px -1px #FF5C5C;
        box-shadow: -1px -1px 5px -1px #FF5C5C;
        -webkit-animation-name: parpadeo;
        -webkit-animation-duration: 0.5s;
        -webkit-animation-timing-function: linear;
        -webkit-animation-iteration-count: infinite;
    }

    @-moz-keyframes parpadeo {
        0% {
            opacity: 1.0;
        }

        50% {
            opacity: 0.0;
        }

        100% {
            opacity: 1.0;
        }
    }

    @-webkit-keyframes parpadeo {
        0% {
            opacity: 1.0;
        }

        50% {
            opacity: 0.0;
        }

        100% {
            opacity: 1.0;
        }
    }

    @keyframes parpadeo {
        0% {
            opacity: 1.0;
        }

        50% {
            opacity: 0.0;
        }

        100% {
            opacity: 1.0;
        }
    }

    body {
        overflow: auto
    }

    .danger-status {
        color: #FFC3EA;
    }

    .success-status {
        color: #96FF80;
    }

    .warning-status {
        color: #FCFF97;
    }

    .text-evaluado {
        color: transparent;
        text-shadow: 0 0 10px rgba(0, 0, 0, 1);
    }
    </style>
    <!--  FIN CSS -->

    <!-- JS -->

    <title>Evaluaciones de desempeño </title>
</head>

<body>
    <input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>"
        readonly />
    <input type="hidden" id="id" value="0" readonly />
    <input type="hidden" id="Ofi"
        value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly />
    <input type="hidden" id="tmp" readonly />
    <input type="hidden" value="<?php if(!empty($_SESSION["ses_RolesId"])){echo  $_SESSION["ses_RolesId"];} ?>" id="Rol"
        readonly />
    <input type="text" value="<?php if(!empty($_SESSION["ses_DepId"])){echo  $_SESSION["ses_DepId"];} ?>" id="Dpto"
        readonly />
    <br>
    <div class="alert alert-danger text-white p-1" role="alert" id="tmp_encuesta" style="display: none">
        <center>
            <h4 class="text-dark">
                <strong><i class="glyphicon glyphicon-time p-1  " style="font-size: 18px"></i></strong>
                Existen una encuesta pediente por procesar!.
            </h4>
            <button type="button" class="btn btn-sm btn-success" id="loadStore">
                &nbsp; Cargar<i class="glyphicon glyphicon-ok text-success"></i>
            </button>
            <button type="button" class="btn btn-sm btn-danger" id="removeStorage">
                &nbsp; Descartar<i class="glyphicon glyphicon-remove text-danger"></i>
            </button>
        </center>
    </div>


    <div id="div_errores_csv" class="modalDialog" style="display: none">
        <br>
        <div class="row p-2">
            <div class="col-4"><img src="../../resources/images/no-read-file.jpg" class="img-fluid" /></div>
            <div class="col-8">
                <div id="div_errores_csv_html"></div>

            </div>
        </div>
        <div class="row p-2 m-3">
            <div class="col-12 ">
                <button class="btn btn-danger" onClick="cerrarWindowErrores()">Regresar</button>
            </div>
        </div>

    </div>


    <!-- Modal -->
    <div class="modal fade " id="exampleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="">Modificación de evaluador</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_detalle_evaluacion" value="0" readonly />
                    <input type="hidden" id="edit_id_encuesta" class="text-warning" value="0" readonly />
                    <input type="hidden" id="edit_id_evaluado" class="text-primary" value="0" readonly />
                    <input type="hidden" id="tipo_evaluador" class="text-danger" value="" readonly />
                    <form onSubmit="false">
                        <div class="form-group row">
                            <label for="edit_busqueda" class="col-3 col-form-label">Búsqueda</label>
                            <div class="col-9">
                                <input type="text" class="form-control" id="edit_busqueda" value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-12">
                                <div id="result_search_user" style="max-height: 400px ; overflow: auto"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="edit_identificacion" class="col-3 col-form-label">Identificacion</label>
                            <div class="col-9">
                                <input type="text" class="form-control" readonly id="edit_identificacion" value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="edit_nombres" class="col-sm-3 col-form-label">Nombres y apellidos</label>
                            <div class="col-sm-9">
                                <input type="text" readonly class="form-control form-control-plaintext"
                                    id="edit_nombres">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="edit_codigo_sap" class="col-3 col-form-label">Codigo sap</label>
                            <div class="col-9">
                                <input type="text" readonly class="form-control form-control-plaintext"
                                    id="edit_codigo_sap" value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="edit_id" class="col-sm-3 col-form-label">Id</label>
                            <div class="col-sm-9">
                                <input type="text" readonly class="form-control form-control-plaintext" id="edit_id">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="edit_pcj_respuesta" class="col-3 col-form-label">Peso % respuesta</label>
                            <div class="col-9">
                                <input type="number" class="form-control " readonly id="edit_pcj_respuesta" value="">
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="asignarUsuario">Guardar</button>
                </div>
            </div>
        </div>
    </div>



    <div id="preview_csv" style="display: none">

        <div class="alert alert-light text-center">

            <div class="row">
                <div class="col-2">
                    <button class="btn btn-sm btn-light float-left border-1" id="back_preview_csv"><i
                            class="fa fa-arrow-left text-danger"></i></button>
                    <button class="btn btn-sm btn-light float-left border-1 " id="procesar">
                        <i class="fa fa-spinner text-info"></i>
                        <span class="spinner-border spinner-border-sm text-info" role="status" style="display: none"
                            aria-hidden="true"></span> Procesar
                    </button>
                </div>
                <div class="col-8">
                    <h4 id="titulo_csv_loader text-info"><i class="fa fa-file-csv text-info"></i> Datos cargados del
                        archivo csv</h4>

                    <div id="barra_progreso" style="display: none">
                        <h4 class="text-center text-info">Procesando...</h4><br>
                        <div class="progress">
                            <div class="progress-bar bg-info" id="progreso" role="progressbar" style="width: 0%"
                                aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                    </div>

                </div>
                <div class="col-2"></div>
            </div>
        </div>
        <div class="row">

            <div class="col-8">

                <div class=" botones_filtros ">
                    <button class="btn alert-success flex-column" nClick="filtrarTablaCsv(1)">
                        <i class="fa fa-check fa-1px"></i>
                        <span>Encontrados (<span class="column_success"></span>)</span>
                    </button>
                    <button class="btn alert-info " onClick="filtrarTablaCsv(2)">
                        <i class="fa fa-eye-slash fa-1px"></i>
                        <span>No encontrados(<span class="column_info"></span>)</span>
                    </button>
                    <button class="btn alert-warning " onClick="filtrarTablaCsv(3)">
                        <i class="fa fa-exclamation-circle fa-1px"></i>
                        <span>multiples usuarios(<span class="column_warning"></span>)</span>
                    </button>
                    <button class="btn alert-danger " onClick="filtrarTablaCsv(4)">
                        <i class="fa fa-window-close fa-1px"></i>
                        <span>Error de sistema(<span class="column_danger"></span>)</span>
                    </button>
                    <button class="btn alert-secondary" onClick="filtrarTablaCsv(0)">
                        <i class="fa fa-reply-all fa-1px"></i>
                        <span>Todos(<span class="column_secondary"></span>)</span>
                    </button>
                </div>

            </div>
            <div class="col-4">
                <div class="input-group p-1 ">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon1"><i class="fa fa-search"
                                id="icons_filter_table_html_csv"></i></span>
                    </div>
                    <input type="text" class="form-control btn-block" placeholder="Filtro" id="filter_table_html_csv"
                        aria-label="" aria-describedby="basic-addon1">
                    <button id="export_csv" class="btn btn-sm btn-success"><i class="fa fa-file-excel"></i></button>
                </div>
            </div>
        </div>

        <br>
        <div id="data_preview_csv" style="overflow: scroll"></div>
        <div id="data_preview_csv2" style="overflow: scroll; display: none"></div>
        <div id="loading_gif" style="width: 100%; z-index: 1000; height: 300px; display: none;
	  justify-content: center;">
            <img src="../../resources/images/proccess.gif" class="img-fluid" />
        </div>
    </div>


    <div class="container-fluid" id="contenedor_general">

        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" style="display: <?php  if($_SESSION["ses_RolesId"]!=1){ 'none';} ?>">
                <a class="nav-link active" data-toggle="tab" href="#envaluaciones" id="a_envaluaciones" role="tab"
                    aria-controls="envaluaciones" aria-selected="true">Creacion Evaluaciones <i
                        class="fa fa-plus"></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#seguimiento" role="tab" aria-controls="seguimiento"
                    aria-selected="false">Seguimiento &nbsp;<i class="fa fa-eye"></i></a>
            </li>
            <li class="nav-item" style="display: <?php  if($_SESSION["ses_RolesId"]!=1){ 'none';} ?>">
                <a class="nav-link" data-toggle="tab" id="a_resultados" href="#resultados" role="tab"
                    aria-controls="resultados" aria-selected="false">Modificación &nbsp;<i class="fa fa-pencil"
                        aria-hidden="true"></i></a>
            </li>
            <li class="nav-item" style="display: <?php  if($_SESSION["ses_RolesId"]!=1){ 'none';} ?>">
                <a class="nav-link" data-toggle="tab" id="a_estadisticas" href="#estadisticas" role="tab"
                    aria-controls="estadisticas" aria-selected="false">Estadisticas &nbsp;<i class="fa fa-chart-column"
                        aria-hidden="true"></i></a>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="envaluaciones" role="tabpanel" aria-labelledby="home-tab">

                <br>
                <div class="p-2 m-2">
                    <button class="btn btn-success btn-sm border-0" id="guardarEncuesta"><i
                            class="fa fa-paper-plane"></i>&nbsp;<b>Guardar</b></button>
                    <button class="btn btn-sm btn-secondary border-1" id="nuevaEncuesta"><i
                            class="fa fa-file text-black-10"></i>&nbsp;<b>Nuevo</b></button>
                </div>


                <div class="accordion" id="accordionExample">
                    <div class="card">
                        <div class="card-header" id="headingOne">
                            <h2 class="mb-0">
                                <button class="btn btn-info btn-block" type="button" data-toggle="collapse"
                                    data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <i class="fa fa-file"></i> Datos generales
                                </button>
                            </h2>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                            data-parent="#accordionExample">
                            <div class="card-body">

                                <table class="table table-sm" cellpadding="3" cellspacing="0" width="90%">
                                    <tbody>

                                        <tr>
                                            <td>TITULO</td>
                                            <td><input type="text" class="form-control form-control-sm"
                                                    id="enc_titulo" /></td>
                                        </tr>
                                        <tr style="display: none">
                                            <td><label>OFICINA</label></td>
                                            <td>

                                                <select class="form-control form-control-sm" id="enc_oficinas">
                                                    <option value="1100">1100: Monteria</option>
                                                    <option value="1200">1200: Cartagena</option>
                                                    <option value="2100">2100: Medellin</option>
                                                    <option value="2200">2200: Bogota</option>
                                                    <option value="2300">2300: Cali</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr style="display:none">
                                            <td>ROL ESTRATEGICO</td>
                                            <td>
                                                <select class="form-control form-control-sm"
                                                    id="enc_roles_estrategicos"></select>
                                            </td>
                                        </tr>
                                        <tr style="display: none">
                                            <td># DE COLABORADORES</td>
                                            <td>
                                                <!-- <span id="enc_numero_colaboradores"></span>-->
                                                <input type="text" readonly value="0"
                                                    class="form-control form-control-sm"
                                                    id="enc_numero_colaboradores" />
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>PERIODO</td>
                                            <td>
                                                <select class="form-control form-control-sm" id="enc_periodo">
                                                    <option value="S">SEMESTRAL</option>
                                                    <option value="A">ANUAL</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>CLASE DE EVALUACION</td>
                                            <td>
                                                <select class="form-control form-control-sm" id="enc_clase_evaluacion">
                                                    <option value="P">PROMOCION</option>
                                                    <option value="S">SEGUIMIENTO CARGO NUEVO</option>
                                                    <option value="E">EVALUACIÓN PERIODICA</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-center"><i
                                                    class="fa-solid fa-calendar-days m-1"></i> PERIODO EVALUADO!</td>
                                        </tr>
                                        <tr>
                                            <td><label>FECHA INICIAL</label></td>
                                            <td><input type="text" id="p_fecha_inicial"
                                                    class="form-control form-control-sm" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td><label>FECHA FINAL</label></td>
                                            <td><input type="text" id="p_fecha_final"
                                                    class="form-control form-control-sm" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-center"> <i
                                                    class="fa-solid fa-calendar-days p-1"></i> FECHAS DE EVALUACION</td>
                                        </tr>
                                        <tr>
                                            <td>FECHA INICIAL</td>
                                            <td><input type="text" readonly id="enc_fecha_inicial"
                                                    class="form-control form-control-sm" /></td>
                                        </tr>
                                        <tr>
                                            <td>FECHA FINAL</td>
                                            <td><input type="text" readonly id="enc_fecha_final"
                                                    class="form-control form-control-sm" /></td>
                                        </tr>
                                    </tbody>
                                </table>



                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" id="headingTwo">
                            <h2 class="mb-0">
                                <button class="btn btn-info btn-block collapsed" type="button" data-toggle="collapse"
                                    data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"
                                    id="a_detalle_encuesta">
                                    <i class="fa fa-user-group"></i> Evaluados
                                </button>
                            </h2>

                            <div class="row">
                                <div class="col-2">
                                    Cargar CSV <input type="checkbox" data-toggle="toggle"
                                        data-onstyle="outline-primary" data-offstyle="outline-info"
                                        id="check_cargar_csv">
                                </div>
                                <div class="col-5">
                                    <div style="display:none" id="div_input_file">
                                        <input type="file" class="form-control" id="archivo">
                                    </div>
                                </div>
                                <div class="col-5">
                                    <input type="search" id="filtro_colaboradores" class="form-control form-control-sm"
                                        placeholder="Buscar..." />
                                </div>
                            </div>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                            data-parent="#accordionExample">
                            <div class="card-body">

                                <div class="alert alert-danger" id="loading_add_fila" style="display: none">CARGANDO
                                    FILAS ...</div>
                                <div id="table_evaluadores">
                                    <table class="list_table_colaboradores" width="100%" cellpadding="0" cellspacing="0"
                                        border="0">
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="seguimiento" role="tabpanel" aria-labelledby="profile-tab">

                <div class="container-fluid" id="general_list_eva">

                    <h5 class="text-center">LISTADO DE EVALUACIONES</h5>

                    <div class="form-group">

                        <!--<div class="row p-1">

						<div class="col-12">
							<lable class="p-1" for="filter_descripcion"><i class="fa fa-list p-1"></i> Titulo</lable>
							<input type="text" class="form-control form-control-sm" id="filter_descripcion" >

						</div>

					</div>	-->
                        <div class="row p-1">
                            <div class="col-12">
                                <h5>Fecha del periodo evaluado</h5>
                            </div>
                        </div>
                        <div class="row p-1">

                            <div class="col-6">
                                <label class="p-1" for="filter_fecha_ini"><i
                                        class="fa fa-calendar p-1 text-primary"></i>Fecha inicial</label>
                                <input type="text" class="form-control form-control-sm" id="filter_fecha_ini"
                                    value="01-01-2024" placeholder="dd-mm-yyyy">
                            </div>
                            <div class="col-6">
                                <label class="p-1" for="filter_fecha_fin"><i
                                        class="fa fa-calendar p-1 text-primary"></i>Fecha final</label>
                                <input type="text" class="form-control form-control-sm" id="filter_fecha_fin"
                                    value="30-04-2024" placeholder="dd-mm-yyyy">
                            </div>

                        </div>

                        <div class="row p-1">

                            <div class="col-2 p-2">
                                <lable class="p-1 m-1" for="filter_estado"><i
                                        class="fa fa-flag p-1 text-danger"></i>Estado</lable>
                                <select class="form-control form-control-sm m-2" id="filter_estado">
                                    <option value="">Todas</option>
                                    <option value="P">Pendientes</option>
                                    <option value="I">Inactivos</option>
                                    <option value="R">Realizados</option>
                                </select>
                            </div>
                            <div class="col-2 p-2">
                                <lable class="p-1 m-1 p-1" for="oficinas-seg">Oficinas</lable>
                                <select class="form-control" id="oficinas-seg"></select>
                            </div>
                            <div class="col-4 p-2">
                                <lable class="p-1 m-1 p-1" for="filter_estado">Dpto</lable>
                                <select class="form-control form-control-sm m-2" id="filtro-dto-seg-evaluaciones">

                                </select>
                            </div>
                            <div class="col-4 p-2">
                                <lable class="p-1 m-1 p-1" for="filter_estado">Filtro búsqueda</lable>
                                <input type="text" class="form-control form-control-sm m-2" id="filtro-seg-evaluaciones"
                                    placeholder="area/nombre" />
                            </div>

                        </div>
                        <div class="row p-1">
                            <div class="col-md-6">
                                <label>Datos por evaluadores</label>
                                <div class="btn-group-sm">

                                    <div class="row">

                                        <div class="col-5">
                                            <div class="btn-group-sm p-1 m-1">
                                                <button class="btn btn-sm btn-outline-danger btn-filtros-seg"><i
                                                        class="fa fa-eye-slash" aria-hidden="true"></i>Inactivas<span
                                                        class="m-1" id="span-inactivas-seg"></span>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning btn-filtros-seg"><i
                                                        class="fa fa-eye" aria-hidden="true"></i>Activas<span
                                                        class="m-1" id="span-activas-seg"></span>
                                                </button>
                                                <button class="btn btn-sm btn-success" id="descargar-faltantes-seg"><i
                                                        class="fa fa-file-excel"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-7">
                                            <div class="btn-group-sm p-1 m-1 ">
                                                <button class="btn btn-sm btn-outline-success btn-filtros-seg"><i
                                                        class="fa fa-check" aria-hidden="true"></i>Finaliazadas <span
                                                        class="m-1" id="span-finalizadas-seg"></span>
                                                </button>
                                                <button class="btn btn-sm btn-outline-dark btn-filtros-seg"><i
                                                        class="fa fa-check" aria-hidden="true"></i>Total evaluadores
                                                    <span class="m-1" id="span-totales-seg"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Datos por evaluación</label>
                                <div class="btn-group-sm ">
                                    <div class="row">
                                        <div class="col-12">
                                            <button class="btn btn-sm btn-outline-danger btn-filtros2-seg"><i
                                                    class="fa fa-ban" aria-hidden="true"></i>Incompletas <span
                                                    class="m-1" id="span-incompleta-seg"></span>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success btn-filtros2-seg"><i
                                                    class="fa fa-check" aria-hidden="true"></i>Completas <span
                                                    class="m-1" id="span-completas-seg"></span>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info btn-filtros2-seg"><i
                                                    class="fa fa-check" aria-hidden="true"></i>Total evaluaciones <span
                                                    class="m-1" id="span-total-evaluaciones-seg"></span>
                                            </button>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button class="btn btn-info btn-sm m-2" id="buscar_evaluaciones"><i
                                        class="fa fa-search"></i> Buscar</button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div id="result_list_evaluaciones"></div>
                        </div>
                        <br>
                        <br>
                        <br>
                    </div>
                </div>
                <div id="div_list_detail_env" class="container-fluid" style="display: none">

                    <div class="card alert-info alert text-center">
                        PERSONAS PARTICIPANTES , EVALUACIÓN DE DESEMPEÑO # <span class=""
                            id="numero_evaluacion_detalle"></span>
                    </div>

                    <div class="row">
                        <div class="col-2">
                            <br>
                            <button class="btn btn-sm btn-danger" id="back_general_list_eva"><i
                                    class="	fa fa-arrow-left"></i>&nbsp; Regresar</button>
                        </div>
                        <div class="col-10">
                            <br>
                            <input type="text" id="filter_user_evaluados"
                                placeholder="Escriba el nombre  cédula del empleado" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <br>
                            <div id="list_detail_env"></div>

                            <div id="detalle_respuestas_eva" class="card" style="display: none">
                                <div class="alert alert-info">
                                    <h4>Detalle de respuestas de evaluación de desempeño <b><span
                                                id="nombre_evaluador"></span></b></h4>
                                </div>
                                <br>
                                <div id="respuestas_evaluacion">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade " id="resultados" role="tabpanel" aria-labelledby="home-tab">

                <div class="card ">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-4" for="fecha_inicial_p_estadistica1">Fecha inicial perodio</label>
                            <div class="col-8">
                                <input class="form-control fecha_filtros_estadisticas1 form-control-sm"
                                    id="fecha_inicial_p_estadistica1" autocomplete="off" value="01-01-2023"
                                    placeholder="dd-mm-yyyy">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-4" for="fecha_final_p_estadistica1">Fecha final perodio</label>
                            <div class="col-8">
                                <input class="form-control form-control-sm fecha_filtros_estadisticas1"
                                    id="fecha_final_p_estadistica1" autocomplete="off" value="31-07-2023"
                                    placeholder="dd-mm-yyyy">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-4" for="estado_estadistica1">Estado</label>
                            <div class="col-8">
                                <select class="form-control" id="estado_estadistica1">
                                    <option value="">Todas</option>
                                    <option value="I">Pendientes por activar</option>
                                    <option value="P">Pendientes por realizar</option>
                                    <option value="R">Realizadas</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-4" for="oficina_estadistica1">Oficina </label>
                            <div class="col-8">
                                <select class="form-control" id="oficina_estadistica1">
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-12">
                                <button class="btn btn-sm btn-info" id="consultar_estadistica1"><i
                                        class="fa fa-search m-1"></i> Consultar</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-8">

                                    <div class="btn-group-sm" role="group">
                                        <button class="btn btn-outline-danger btn-sm"
                                            onClick="FiltrarEstadosEstadistica1('I')">
                                            <i class="fa fa-eye-slash m-1"></i>Inactivos
                                            <span id="inactivos" class="badge badge-light m-1">0</span>
                                        </button>
                                        <button class="btn btn-outline-warning btn-sm"
                                            onClick="FiltrarEstadosEstadistica1('P')">
                                            <i class="fa fa-warning m-1"></i>Pendientes
                                            <span id="pendientes" class="badge badge-light m-1">0</span></button>
                                        <button class="btn btn-outline-success btn-sm"
                                            onClick="FiltrarEstadosEstadistica1('R')">
                                            <i class="fa fa-check m-1"></i>Realizadas
                                            <span class="badge badge-light m-1" id="realizado">0</span></button>
                                        <button class="btn btn-outline-dark btn-sm" disabled>
                                            <i class="fa fa-check m-1"></i>Total
                                            <span class="badge badge-light m-1" id="totales">0</span></button>
                                        <button class="btn btn-outline-primary btn-sm" disabled>
                                            <i class="fa fa-pencil m-1"></i>Evaluaciones
                                            <span class="badge badge-light m-1"
                                                id="totales_evaluaciones">0</span></button>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i class="fa fa-search"></i></div>
                                        </div>
                                        <input type="text" class="form-control form-control-sm"
                                            id="filtro_estadistica1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" style="display: none">
                            <div class="row">
                                <div class="col-3">
                                    <div class="card">
                                        <div class="card-title">
                                            Estados general
                                        </div>
                                        <canvas class="card-body" id="card1">

                                        </canvas>
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="card">
                                        <div class="card-title">
                                            Numero de evaluados por cargos
                                        </div>
                                        <canvas class="card-body" id="card2">

                                        </canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row p-1 m-1">
                            <div id="result_estadistica1" style="width: 100%"></div>
                        </div>
                    </div><!-- card  -->
                </div>
            </div>
            <div class="tab-pane fade show" id="estadisticas" role="tabpanel" aria-labelledby="home-tab">
                <h4>Estadisticas</h4>
            </div>

            <!-- Modal -->
            <div class="modal fade show" id="dialogComportamientosObs" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg " style="width: 95%">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="">Promedios ponderados comportamientos</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div id="data_comportamientos_est1"></div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>



            <script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
            <script src="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
            <script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>">
            </script>
            <script type="text/javascript" src="../../lib/js/jquery.mask.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
            <script type="text/javascript" src="../../resources/select2/js/select2.full.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script type="text/javascript" src="../../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
            <script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
            <script type="text/javascript" src="../../controllers/humana/Storage.js?<?php  echo(rand()); ?>"></script>

            <script type="text/javascript" src="../../controllers/humana/Encuesta.js?<?php  echo(rand()); ?>"></script>
            <script type="text/javascript"
                src="../../controllers/humana/evaluaciones-des-reportes.js?<?php  echo(rand()); ?>"></script>
</body>

</html>