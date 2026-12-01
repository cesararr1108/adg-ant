<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
require( "../models/funciones.php" );
session_start();
Redireccionar();
?>
<!doctype html>

<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta charset="utf-8">
    <!------------------------------------------------------------------------------------------------------------------>
    <link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet"
        href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>">
    <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="../resources/select2/css/select2.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@100&display=swap">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="../resources/fontawesome-free-6.1.2-web/css/all.css">
    <!------------------------------------------------------------------------------------------------------------------>

    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js?<?php  echo(rand()); ?>">
    </script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
    <script type="text/javascript" src="../controllers/Logros_lideres.js?<?php  echo(rand()); ?>"></script>


    <!------------------------------------------------------------------------------------------------------------------>
    <title>Logros Lideres</title>
    <style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .centro {
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        z-index: 999;
    }

    .card {
        border-radius: 5px;
        box-shadow: 7px;
        padding: 5px;
        height: auto;
        border: 1px solid #DDDDDD;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card i {
        margin-right: 4px
    }

    .card:hover {
        cursor: pointer;
        background-color: #CDE7FF;
    }

    .card_selected {
        border: 2px solid #0075C0;
    }

    .canvas {
        width: 99%;
        min-width: 200px;
        border: 1 solid #C5C5C5;
        height: 200px;
        border-radius: 5px;
    }

    .btn-flotante {
        position: absolute;
        top: -5px;
        right: -3px;
        border: none;
        border-radius: 50%;
        text-align: center;
        z-index: 999;
        border: 1px solid #D34447;
    }

    .btn-flotante-d {
        position: absolute;
        top: -5px;
        right: 40px;
        border: none;
        border-radius: 50%;
        text-align: center;
        z-index: 999;
        border: 1px solid #7EB185;
    }

    .form-control-plaintext {
        border: none;
        outline: none;
        background-color: #FFFFFF;
    }

    .modal-header {
        position: sticky;
        top: 0;
        z-index: 9999;
        background-color: #FFFFFF;
    }

    html {
        font-family: 'Noto Sans', sans-serif;
    }

    .porcentajes {
        text-align: center;
        font-family: Baskerville, "Palatino Linotype", Palatino, "Century Schoolbook L", "Times New Roman", "serif";
        font-weight: 600;
        color: black;
    }

    .progress-bar {
        text-align: center;
    }

    .btn-icon-fa {
        width: 39px;
        height: 39px;
        font-size: 18px
    }

    #g_potencial {
        border-color: #FF4649
    }

    .ml-1 {
        margin-left: 10px;
    }

    .swal2-popup {
        font-size: 16px;
        /* Cambia el tamaño de la fuente según tus preferencias */
    }

    @media screen and (max-width: 568px) {

        /* Agrega aquí tus estilos para pantallas pequeñas */
        /*.btn-head{
		display: block;
		width: 100%;
		text-align: left;
	}*/
        .btn-head span {
            display: none
        }

        #alerta-iniciar-gestion {
            display: none
        }

        .floatingButton {
            padding: 2px;
            font: 11px;
        }

        .venta_concluida_por {
            display: block;
            width: 100%;
        }

        .modal-dialog {
            width: 100%;
            margin: 0 auto;
        }

        #abrir-pw-cotizacion,
        #abrir-pw-pedido {
            display: block;
            width: 100%
        }
    }

    .dialog-gestion {
        margin: 0 auto;
        width: 80%;
        background-color: #A6A3A3
    }

    .iframe {
        width: 99%;
        border: none
    }

    .ui-datepicker-calendar {
        display: none;
    }

    .btn-disabled {
        opacity: 0.5;
        pointer-events: none;
    }

    .modal-body {
        overflow-y: auto;
        /* Habilitar scroll en el contenido del modal */
    }

    #paso2 {
        max-height: 400px;
        /* Limitar la altura del paso 2 */
        overflow-y: auto;
        /* Habilitar scroll en el paso 2 */
    }

    h3 {
        font-size: 18px;
        /* Ajusta el tamaño de las preguntas si es necesario */
        word-wrap: break-word;
        /* Asegúrate de que el texto no se desborde */
    }
    </style>
</head>

<body>
    <input type="hidden" name="IdVendedor" id="IdVendedor" value="<?php echo $_SESSION["ses_Id"]; ?>" readonly />
    <input type="hidden" name="Rol" id="Rol" value="<?php echo $_SESSION["ses_RolesId"] ; ?>" readonly />
    <input type="hidden" name="Org" id="Org" value="<?php echo $_SESSION["ses_NumOrg"]  ; ?>" readonly />
    <input type="hidden" id="idUser" value="<?php echo $_SESSION["ses_Id"]; ?>" readonly />
    <input type="hidden" id="login" value="<?php echo trim($_SESSION["ses_Login"]); ?>" readonly />
    <input type="hidden" name="IdCliente" id="IdCliente" readonly />
    <input type="hidden" id="potencial_tmp" value="0" readonly />
    <div class="panel with-nav-tabs panel-info">
        <div class="panel-heading">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#DvFormLogros_consulta" data-toggle="tab">LOGROS Y GESTION</a></li>
                <li id="btnGestion"><a href="#DvCrearcomentarios" data-toggle="tab">COMENTARIOS </a></li>
            </ul>
        </div>
        <div class="panel-body">
            <div class="tab-content">
                <div class="tab-pane fade in active" id="DvFormLogros_consulta">
                    <table class="form" align="center" width="100%">
                        <thead>
                        </thead>
                        <thead>
                            <tr>
                                <th align="center" colspan="2">Filtro de Consulta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Fecha inicial <input type="text" class="form-control" id="fhIni" readonly /></td>
                                <td>Fecha final <input type="text" class="form-control" id="fhFin" readonly /></td>
                            </tr>
                            <tr>
                                <td>
                                    <button onclick="Listar_logros()" class="btn btn-primary mb-3">Listar
                                        Logros</button>
                                    <button id="BtnNuevo_logro" class="btn btn-success mb-3">Nuevo Logros MES</button>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <div id="contenido_listado_programacion">
                    <table class="table table-bordered" id="Logros_programados">
                        <thead>
                            <tr>
                                <th align="center" colspan="2">Listado de Programacion de logros</th>
                            </tr>
                        </thead>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOMBRE LIDER</th>
                                <th>PERIODO</th>
                                <th>FECHA INICIAL</th>
                                <th>FECHA FINAL</th>
                                <th>FECHA CREACION</th>
                                <th>JEFE DIRECTO</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id='detalle_logros_programados'>
                            <!-- Datos serán insertados aquí -->
                        </tbody>
                    </table>
                </div>                
                <div id="contenido_editar_cuestionario">

                </div>
                </div>
                <div class="tab-pane fade in " id="DvCrearcomentarios">
                <table class="form" align="center" width="100%">
                        <thead>
                        </thead>
                        <thead>
                            <tr>
                                <th align="center" colspan="2">Filtro de Consulta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Fecha inicial <input type="text" class="form-control" id="fhInicalifica" readonly /></td>
                                <td>Fecha final <input type="text" class="form-control" id="fhFincalifica" readonly /></td>
                            </tr>
                            <tr>
                                <td>
                                    <button onclick="Listar_logros_calificar()" class="btn btn-primary mb-3">Listar
                                        Logros a Calificar</button> 
                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <div id="contenido_listado_programacion_calificar">
                    <table class="table table-bordered" id="Logros_programados_calificar">
                        <thead>
                            <tr>
                                <th align="center" colspan="2">Listado de Programacion de logros</th>
                            </tr>
                        </thead>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOMBRE LIDER</th>
                                <th>PERIODO</th>
                                <th>FECHA CREACION</th>
                                <th>JEFE DIRECTO</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id='detalle_logros_programados_calificar'>
                            <!-- Datos serán insertados aquí -->
                        </tbody>
                    </table>
                </div> 
                <div id="contenido_editar_cuestionario_calificando">

</div>  
                </div>
                
              </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" id="ModalLogros_crear">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">CREAR CUESTIONARIO Y EXPLICACION DE LOGROS</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="width: 100%; max-height: 500px; overflow-y: auto;">
                    <!-- Paso 1 -->
                    <div id="paso1">
                        <div class="form-group">
                            <label for="usuario_logros">Usuario:</label>
                            <input type="text" id="buscauario_logros" value="<?php echo $_SESSION["ses_Login"]; ?>"
                                readonly class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="periodo">Periodo:</label>
                            <select id="periodo" class="form-control">
                                <option value="MES">MES</option>
                                <option value="TRIMESTRAL">TRIMESTRAL</option>
                                <option value="SEMESTRAL">SEMESTRAL</option>
                                <option value="ANUAL">ANUAL</option>
                            </select>
                        </div> 
                        <div class="form-group">
                            <label for="fhIni2">Fecha inicial:</label>
                            <input type="text" id="fhIni2" class="form-control"> 
                        </div>
                        <div class="form-group"> 
                            <label for="fhFin2">Fecha Final:</label>
                            <input type="text" id="fhFin2" class="form-control"> 
                        </div>
                        <div class="form-group">
                            <label for="id_jefe_directo">Jefe Directo:</label>
                            <input type="text" id="buscaid_jefe_directo" class="form-control">
                            <input type="hidden" id="id_jefe_directo" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="id_comentarista1">Comentarista 1:</label>
                            <input type="text" id="buscaid_comentarista1" class="form-control">
                            <input type="hidden" id="id_comentarista1" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="id_comentarista2">Comentarista 2:</label>
                            <input type="text" id="buscaid_comentarista2" class="form-control">
                            <input type="hidden" id="id_comentarista2" class="form-control">
                        </div>
                        <button type="button" id="btnSiguiente" class="btn btn-primary">Siguiente</button>
                    </div>


                    <!-- Paso 2 (contenedor con scroll para preguntas) -->
                    <div id="paso2" style="display:none; max-height: 400px; overflow-y: auto;">
                        <!-- Aquí se agregarán las preguntas con la función Listar_preguntas() -->
                    </div>
                    <button type="button" id="btnAtras" class="btn btn-primary">Atras</button>

                </div>
                <div class="modal-footer">
                    <button type="button" onclick="Crear_logros_usuario()" id="btnGuardar_Logro"
                        class="btn btn-primary">Guardar</button>

                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    <!--Modal de boletas-->
    <!--FIN MODAL DE GESTION DE GEOREFERENCIACION------>
</body>

</html>