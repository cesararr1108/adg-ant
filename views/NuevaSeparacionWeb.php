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
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"
        integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <!-- Optional theme -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css"
        integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
    <!-- Fin Bootstrap Css -->
    <link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>" />
    <!--<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>-->
    <link type="text/css" rel="stylesheet"
        href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>" />
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>">
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/ion.sound.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../controllers/NuevaSeparacionWeb.js?<?php  echo(rand()); ?>"></script>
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
        .glyphicon.spinning {
    animation: spin 1s infinite linear;
    -webkit-animation: spin2 1s infinite linear;
}

@keyframes spin {
    from { transform: scale(1) rotate(0deg); }
    to { transform: scale(1) rotate(360deg); }
}

@-webkit-keyframes spin2 {
    from { -webkit-transform: rotate(0deg); }
    to { -webkit-transform: rotate(360deg); }
}
    </style>
</head>

<body>
<input type="hidden" id="Calle" value="<?php if(!empty($_SESSION["ses_Calle"])) {echo $_SESSION["ses_Calle"];} ?>" readonly>
<input type="hidden" id="Calle_asignada" value="" readonly>
     <input type="hidden" id="Calles_en_operacion" readonly>
    <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo
        $_SESSION["ses_NumOrg"];} ?>" readonly>
    <input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo
        $_SESSION["ses_OfcVentas"];} ?>" readonly>
    <input type="hidden" id="CodBarras" onKeyPress="CodigoBarra(event)" readonly disabled />
    <input type="hidden" id="usuario" value="<?php if(!empty($_SESSION["ses_Id"])) {echo $_SESSION["ses_Id"];} ?>"
    readonly>
    <input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled />
    <div class="container-fluid bg-primary">
        <div class="row">
            <div class="col-sm-3"> 
                <div class="btn-group">
                    <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="glyphicon glyphicon-cog" aria-hidden="true"></span> Cargar OT <span
                            class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="#" onClick="BuscarPedidos()"><span class="glyphicon glyphicon-calendar"
                                    aria-hidden="true"></span> Pendientes</a></li>
                        <li><a href="#" onClick="BuscarSinFin()"><span class="glyphicon glyphicon-list-alt"
                                    aria-hidden="true"></span> Sin finalizar</a></li>
                    </ul>
                </div>
                <button type="button" id="btnstop" class="btn btn-sm  btn-danger" aria-label="Left Align"
                    onClick="Stop();">
                    <span class="glyphicon glyphicon-stop" aria-hidden="true"></span> Fin
                </button>
            </div>
            <div class="col-sm-3">  
                <div class="form-group row">
                    <label for="Almacen" class="col-sm-4 col-form-label">Almacen:</label>
                    <div class="col-sm-8">
                        <select id="Almacen" class="form-control"></select>
                    </div>
                </div>
             
            </div>
            <div class="col-sm-2">  
                <div class="form-group row">
                    <label for="CantProd" class="col-sm-6 col-form-label">Productos:</label>
                    <div class="col-sm-6">
                        <input type="text" id="CantProd" value="0" readonly class="form-control"/>
                    </div>
                </div>
             
            </div> 
            <div class="col-sm-2">  
                <div class="form-group row">
                    <label for="CantSep" class="col-sm-6 col-form-label">Separados:</label>
                    <div class="col-sm-6">
                        <input type="text" id="CantSep" value="0" readonly class="form-control"/>
                    </div>
                </div>
             
            </div>
            <div class="col-sm-2">  
                <div class="form-group row">
                    <label for="Faltantes" class="col-sm-6 col-form-label">Faltantes:</label>
                    <div class="col-sm-6">
                        <input type="text" id="Faltantes" value="0" readonly class="form-control"/>
                    </div>
                </div>
            </div>    
        </div>
    </div> 


    <div class="container-fluid" id="Menu_multipicking">
        <div class="row">
            <div class="col">
                <h3>Separacion de Materiales</h3>
            </div>
            <hr class="my-4">
            <div class="col-sm-3">  
                <div class="form-group row">
                    <label for="lista_canastas" class="col-sm-4 col-form-label">Canastas:</label>
                    <div class="col-sm-8">
                        <select id="lista_canastas" class="form-control input-sm">
                    </div>
                </div>                
            </div>
            <div class="col-sm-3">  
                <div class="form-group row">
                    <label for="lista_canastas" class="col-sm-4 col-form-label">Canastas:</label>
                    <div class="col-sm-8">
                        <select id="lista_canastas" class="form-control input-sm">
                    </div>
                </div>                
            </div>
            <div class="col">  
                <div class="form-group row">
                     <div class="col-sm-8">     
                            <button type="button" class="btn btn-sm  btn-success" aria-label="Left Align"
                                onClick="AbrirModalAddCanasta()">
                                <span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Agregar Canasta
                            </button>   
                            <button type="button" class="btn btn-sm  btn-danger" aria-label="Left Align"
                                onClick="AbrirModalElimCanasta();">
                                <span class="glyphicon glyphicon-trash" aria-hidden="true"></span> Eliminar Canasta
                            </button> <button type="button" class="btn btn-sm btn-default" aria-label="Left Align"
                                onClick="AbrirModalBandaCanasta();">
                                <span class="glyphicon glyphicon-road" aria-hidden="true"></span> ENVIAR A BANDA
                            </button> 
                            <label id='calles_separadas'></label>          
                    </div>
                </div>                
            </div>
            <div class="col-sm-4 ">
                            <label for="ubicacion" class="col-sm-4 col-form-label">Ubicacion:</label>
                            <div class="input-group">
                                <input  id="ubicacion" type="text" class="form-control input-sm">
                                <span class="input-group-btn "><button type="button" class="btn btn-sm  btn-warning"
                                        aria-label="Left Align" onClick="Limpiar_ubicacion();"></span>
                                <span class="glyphicon glyphicon-erase" style="font-size:18px"
                                    aria-hidden="true"></span>
                            </div>
                            </button>
            </div> 
            <div class="col-sm-3">  
                <div class="form-group row">
                            <label for="material" class="col-sm-4 col-form-label">Material:</label>
                    <div class="col-sm-8">
                            <input type="text" class="form-control input-sm" id="material">
                    </div>
                </div>                
            </div> 
        </div> 
    </div> 
    
    <div class="container-fluid">
    <div class="table-responsive">
        <table class="table">

        

    </table>
    </div>
    <div data-role="content" id="lista"></div>
    <div data-role="content" id="listaAlt"></div>
    <!--Modal-->
    <div id="ModalPendientes" class="modal fade bd-example-modal-lg" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ORDENES PENDIENTES</h4>
                </div>
                <div class="modal-body" id="ContenidoPendientes"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal-->
    <!--Modal-->
    <div id="ModalAddCanasta" class="modal fade bd-example-modal-lg" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">AGREGAR NUEVA CANASTA</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-4">Nueva Canasta:</div>
                        <div class="col-sm-4"><input type="text" id="Nueva_canasta" class="form-control input-sm" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Modal-->
    <!--Modal-->
    <div id="ModalElimCanasta" class="modal fade bd-example-modal-lg" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ELIMINAR CANASTA EN SEPARACION</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-4">Eliminar Canasta:</div>
                        <div class="col-sm-4"><input type="text" id="Eliminar_canastai" class="form-control input-sm" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Modal-->
    <div id="ModalBandaCanasta" class="modal fade bd-example-modal-lg" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ENVIAR CANASTA A BANDA</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-4">ENVIAR A BANDA Canasta:</div>
                        <div class="col-sm-4"><input type="text" id="Banda_canastai" class="form-control input-sm" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Modal-->
    <div id="ModalSinFin" class="modal fade bd-example-modal-lg" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ORDENES SIN FINALIZAR</h4>
                </div>
                <div class="modal-body" id="ContenidoSinFin"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--Fin Modal-->
    <div id="Bloquear" style="display:none;"></div>  
   <div class="centrado-porcentual"><div class="glyphicon glyphicon-refresh spinning" role="status" style="display:none;"> </div> 
</body> ...
</div>
</html>