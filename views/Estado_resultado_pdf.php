<?php
session_start();

// Datos para la validación
$secret = 'j4v1eRPerritocorriendo$%';
$data = 'estado_resultado';
$expectedToken = hash_hmac('sha256', $data, $secret);

// Validar el token enviado por GET
if (!isset($_GET['token']) || $_GET['token'] !== $expectedToken) {
    header('HTTP/1.1 403 Forbidden');
    exit('Acceso denegado.');
}

// Resto del código para generar el PDF...
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ESTADO DE RESULTADOS</title>
  <link rel="shortcut icon" href="">
  <!-- Fuentes y CSS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
  <link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
  <link rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php echo(rand()); ?>" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" />
  <link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="../resources/select2/css/select2.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.4/css/dataTables.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable@12.1.0/dist/handsontable.full.min.css">
  <style>
    #tablaPivot {
      margin-top: 30px;
      overflow-x: auto;
    }
    .pivot-table {
      border-collapse: collapse;    
      margin: auto;
    }
    .pivot-table th, .pivot-table td {
      border: 1px solid #ddd;
      padding: 6px;
      text-align: center;
      white-space: nowrap;
    }
    .pivot-table th {
      background-color: rgba(135, 145, 138, 0.32);
    }
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0, 0, 0, 0.5);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 1050;
      display: none;
    }
    .loading-content {
      width: 100vw;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      font-size: 24px;
      font-weight: bold;
      background: rgba(0, 0, 0, 0.42);
    } 

  </style>
</head>
<body>
  <div id="loadingOverlay" class="loading-overlay">
    <div class="loading-content">
      <div class="spinner-border text-light" role="status"></div>
      <span class="mt-2">Cargando información...</span>
    </div>
  </div>

  <div class="container-fluid my-4">
  <div class="alert alert-info">
      <i class="fa-solid fa-star fa-flip"></i>&nbsp; ESTADO DE RESULTADOS ONLINE
    </div>
    <!-- Inputs Hidden -->
    <input type="hidden" id="TxtRolId" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];} ?>" readonly>
    <input type="hidden" id="TxtIdu" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"];} ?>" readonly>
    <input type="hidden" id="TxtCodSap" value="<?php if(!empty($_SESSION["ses_CodSap"])) { echo $_SESSION["ses_CodSap"] ;} ?>" readonly>

    <div class="card">
      <div class="card-body">
        <div class="row g-3 d-none">
          <div class="col-md-4">
            <label for="anio" class="form-label">Año</label>
            <select class="form-control form-control-sm" id="anio">
              <option value="2026">2026</option> 
              <option value="2025">2025</option> 
            </select>
          </div>
          <div class="col-md-4">
            <label for="organizacion" class="form-label">Organización</label>
            <select class="form-control form-control-sm" id="organizacion">
              <option value="1000">MULTIDROGAS</option>
              <option value="2000">ROMA</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="oficina" class="form-label">Oficina</label>
            <select class="form-control form-control-sm" id="oficina">
            <option value="1100">MONTERIA</option>
            <option value="1200">CARTAGENA</option>  
            <option value="2100">MEDELLIN</option>
            <option value="2200">BOGOTA</option>  
            <option value="2300">CALI</option>
            <option value="2400">BARRANQUILLA</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="tiempo" class="form-label">Filtro de Tiempo</label>
            <select class="form-control form-control-sm" id="tiempo">
              <option value="MES">MES</option>
              <option value="SEMANA">SEMANAL</option>
            </select>
          </div>
          <div class="col-md-4 d-flex align-items-end">
            <div class="btn-group btn-group-sm">
              <button class="btn btn-info" id="btnConsultar">
                <i class="fa-regular fa-paper-plane"></i> Consultar Organización
              </button>
              <button class="btn btn-info" id="btnConsultarOficina">
                <i class="fa-regular fa-paper-plane"></i> Consultar Oficina
              </button>
            </div>
          </div>
        </div>

        <!-- Contenedores para contenido dinámico -->
           <div class="col-md-12" id="titulo"></div>
          <div class="col-md-12" id="tablaPivot"></div>
          <div class="col-md-12" id="tablaPivot2"></div>
          <div class="col-md-12" id="grafica1"></div>
          <div class="col-md-12" id="grafica2"></div>
          <div class="col-md-12" id="grafica3"></div>
          <div class="col-md-12" id="grafica4"></div>
          <div class="col-md-12" id="grafica5"></div>
          <div class="col-md-12" id="grafica6"></div>
          <div class="col-md-12" id="grafica7"></div>
          <div class="col-md-12" id="grafica8"></div>
          <div class="col-md-12" id="grafica9"></div>
          <div class="col-md-12" id="grafica10"></div>
          <div class="col-md-12" id="EstadoResultado"></div>
          <div class="col-md-12" id="TablaFinanciera"></div>
          <div class="col-md-12" id="Tablafinancieracompleta"></div>
          <div class="col-md-12" id="handsontable"></div>
       </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="../resources/plugins/jquery/jquery.min.js?<?php echo(rand()); ?>"></script>
  <script src="../resources/plugins/jquery-ui/jquery-ui.js?<?php echo(rand()); ?>"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php echo(rand()); ?>"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../controllers/humana/Storage.js"></script>
  <script src="../lib/js/servicios.js?<?php echo(rand()); ?>"></script>
  <script src="../lib/js/funciones.js?<?php echo(rand()); ?>"></script>
  <script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"></script>
  <script src="../resources/select2/js/select2.full.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/handsontable@12.1.0/dist/handsontable.full.min.js"></script>
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/modules/export-data.js"></script>
  <script src="https://code.highcharts.com/modules/accessibility.js"></script>
  <script src="../controllers/Estado_resultado_pdf.js?<?php echo(rand()); ?>"></script>
</body>
</html>
