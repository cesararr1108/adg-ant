<?php session_start(); ?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="yes" name="mobile-web-app-capable">
    <meta content="#000" name="theme-color">
    <meta content="#000" name="msapplication-TileColor">
    <meta content="#000" name="apple-mobile-web-app-status-bar-style">
    <meta content="Convocatoria" name="apple-mobile-web-app-title">
    <title>Registro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css">
    <link rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../resources/select2/css/select2.css" />
    <link rel="stylesheet" href="../resources/bdatoootstrap/bootstrap-5.0.2-dist/css/select2-bootstrap-5-theme.min.css">
    <link rel="stylesheet" href="../lib/SweetAlert2/SweetAlert2.css">
    <style>
        .fondo,
        .formulario {
            height: 100vh;
        }
    </style>
</head>

<body class="bg-light">
    <div class="card-title text-center pt-2 mb-2">
        <h2>Registro de usuario para Passport</h2>
    </div>
    <div class="container-fluid h-100">
        <div clasS="row mb-2">
            <div class="col-12">
                <select class="form-control form-control-sm w-100" id="list_evento">
                </select>
            </div>
        </div>
        <div class="row">
            <div class="card  p-1">
                <div class="card-body">
                    <div class="card-title"><i class="fa fa-info-circle"></i>&nbsp;Datos de conexión para el día del
                        eveneto</div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="mb-2">Link</label>
                                <div class="input-group mb-0"> <span class="input-group-text" id=""> <i
                                            class="fa-solid fa-wifi"></i> </span>
                                    <input type="text" readonly id="" value="http://172.16.0.3"
                                        class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="mb-2">Nombre de la WIFI</label>
                                <div class="input-group mb-0"> <span class="input-group-text" id="basic-addon1"> <i
                                            class="fa-solid fa-wifi"></i> </span>
                                    <input type="text" readonly id="" value="EVENTOS"
                                        class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="mb-2">Clave de la WIFI</label>
                                <div class="input-group mb-0"> <span class="input-group-text" id="basic-addon1"> <i
                                            class="fa-solid fa-key"></i> </span>
                                    <input type="text" readonly value="roma2024" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-md-8 ">
                <div class="row bg-white shadow-sm">
                    <div class="col">
                        <img src="https://www.pwmultiroma.com/ImagenesPublicitarias/IMG_21520255421.png?<?php echo rand(); ?>"
                            height="500" class="img-fluid">
                    </div>

                </div>

            </div>
            <div class="col-md-4 formulario mt-3">
                <div class="mb-3">
                    <label class="mb-2">Laboratorio al que representas</label>
                    <div class="input-group mb-3">
                        <select class="form-select" style="width:90%" id="labs">
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="mb-2">Tú cédula</label>
                    <div class="input-group mb-0"> <span class="input-group-text" id="basic-addon1"> <i
                                class="fa-regular fa-address-card"></i></span>
                        <input type="number" id="identificacion" class="form-control ">
                    </div>
                    <small class="text-danger opacity-75">La cédula será tú usuario y tu contraseña en el
                        sistema</small>
                </div>
                <div class="mb-3">
                    <label class="mb-2">Nombres</label>
                    <div class="input-group"> <span class="input-group-text" id="basic-addon1"> <i
                                class="fa-solid fa-signature"></i> </span>
                        <input type="text" id="nombres" class="form-control " maxlength="40">
                    </div>
                    <small class="text-danger opacity-75">Máximo 40 caracteres</small>
                </div>
                <div class="mb-3">
                    <button class="btn btn-outline-success" id="enviar"><i class="fa-regular fa-paper-plane"></i>
                        &nbsp;Enviar</button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
    <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.js"></script>
    <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
    <script type="text/javascript" src="../lib/SweetAlert2/SweetAlert2.js"></script>
    <script type="text/javascript" src="../resources/fontawesome-free-6.1.2-web/js/all.js"></script>
    <script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
    <script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>
    <script type="text/javascript" src="../controllers/RegistroProveedoresFeria.js?<?php echo rand(); ?>"></script>
</body>

</html>