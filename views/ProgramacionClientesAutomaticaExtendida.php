<?php session_start(); ?>
<!doctype html>
<html>

<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <link rel="shortcut icon" href="">
  <meta charset="utf-8">
  <title>Proveedor del mes</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
  <link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
  <link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
  <link type="text/css" rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php echo (rand()); ?>" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
  <link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" />
  <link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="../resources/select2/css/select2.css">
  <style>
    .table-list-zonas,
    .table-list-grupos tr td {
      font-size: 0.9rem;
    }

    html {
      font-size: 0.9rem;
      font-family: 'DynaPuff'
    }
    .select2-container{
		   z-index: 9999;
	  }

    .carousel-control-next {
      color: #5C5C5C;
      cursor: pointer;
    }

    .carousel-control-prev {
      color: #5C5C5C !important;
      cursor: pointer !important;
    }

    .input-monto {
      padding: 4px;
      border-radius: 5px;
      border: 1px solid #D4DEFF;
      outline-color: none;
      outline: none;
    }

    .data-seguimiento thead th {
      position: sticky;
      top: 0;
    }

    .puesto-1 {
      position: sticky;
      top: 0;
    }
  </style>
</head>

<body>
  <input type="hidden" id="Ses_oficina" value="<?php if (!empty($_SESSION["ses_OfcVentas"])) {
                                                  echo  $_SESSION["ses_OfcVentas"];
                                                } else {
                                                  echo '';
                                                }  ?>" readonly />
  <input type="hidden" id="Ses_rol" value="<?php if (!empty($_SESSION["ses_RolesId"])) {
                                              echo  $_SESSION["ses_RolesId"];
                                            } else {
                                              echo '';
                                            }  ?>" readonly />
     <pre id="output"></pre>

  <script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php echo (rand()); ?>"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../controllers/humana/Storage.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
  <script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"></script>
  <script src="../resources/select2/js/select2.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>

  <script type="text/javascript" src="../controllers/ProgramacionClientesAutomaticaExtendida.js?<?php echo (rand()); ?>"></script>
</body>

</html>