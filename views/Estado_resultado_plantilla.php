<?php
require( "../models/funciones.php" );
session_start();
Redireccionar();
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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    :root {
      --primary-color: #007bff;
      --primary-dark: #0056b3;
      --secondary-color: #6c757d;
      --light-bg: #f8f9fa;
      --success-color: #28a745;
      --info-color: #17a2b8;
      --warning-color: #ffc107;
      --danger-color: #dc3545;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0f2f5;
      min-height: 100vh;
    }
    
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
      margin-bottom: 1.5rem;
      transition: all 0.3s ease;
    }
    
    .card:hover {
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    
    .card-header {
      background-color: #ffffff;
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      padding: 1rem 1.5rem;
      border-radius: 10px 10px 0 0;
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .form-label {
      font-weight: 500;
      margin-bottom: 0.5rem;
      color: #495057;
    }
    
    .form-control {
      border-radius: 8px;
      border: 1px solid #ced4da;
      padding: 0.5rem 0.75rem;
      transition: all 0.2s ease;
    }
    
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .form-control-sm {
      height: calc(1.5em + 0.5rem + 2px);
      padding: 0.25rem 0.5rem;
      font-size: 0.875rem;
      line-height: 1.5;
    }
    
    .btn {
      border-radius: 8px;
      padding: 0.5rem 1rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    
    .btn-primary:hover {
      background-color: var(--primary-dark);
      border-color: var(--primary-dark);
    }
    
    .btn-success {
      background-color: var(--success-color);
      border-color: var(--success-color);
    }
    
    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }
    
    .btn i {
      margin-right: 0.5rem;
    }
    
    .alert-info {
      background-color: rgba(23, 162, 184, 0.1);
      border-color: rgba(23, 162, 184, 0.2);
      color: var(--info-color);
      border-radius: 10px;
      padding: 1rem 1.25rem;
      display: flex;
      align-items: center;
    }
    
    .alert-info i {
      font-size: 1.5rem;
      margin-right: 0.75rem;
      color: var(--info-color);
    }
    
    #tablaPivot {
      margin-top: 30px;
      overflow-x: auto;
      border-radius: 8px;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .pivot-table {
      border-collapse: collapse;    
      margin: auto;
      width: 100%;
    }
    
    .pivot-table th, .pivot-table td {
      border: 1px solid #e9ecef;
      padding: 10px;
      text-align: center;
      white-space: nowrap;
    }
    
    .pivot-table th {
      background-color: #f8f9fa;
      color: #495057;
      font-weight: 600;
      position: sticky;
      top: 0;
      z-index: 1;
    }
    
    .pivot-table tr:nth-child(even) {
      background-color: rgba(0, 0, 0, 0.02);
    }
    
    .pivot-table tr:hover {
      background-color: rgba(0, 123, 255, 0.03);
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
      backdrop-filter: blur(3px);
    }
    
    .loading-content {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      font-size: 1.25rem;
      font-weight: 500;
      background: rgba(0, 0, 0, 0.6);
      padding: 2rem 3rem;
      border-radius: 15px;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.2);
    }
    
    .loading-content .spinner-border {
      width: 3rem;
      height: 3rem;
    }
    
    #grafica1, #grafica2, #grafica3, #grafica4, 
    #grafica5, #grafica6, #grafica7, #grafica8, 
    #grafica9, #grafica10 {
      margin-top: 2rem;
      background-color: #fff;
      border-radius: 10px;
      padding: 1rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    @media (max-width: 767.98px) {
      .btn {
        width: 100%;
        margin-bottom: 0.5rem;
      }
    }
  </style>
</head>
<body>
  <!-- Overlay de carga con efecto blur -->
  <div id="loadingOverlay" class="loading-overlay">
    <div class="loading-content">
      <div class="spinner-border text-light" role="status"></div>
      <span class="mt-2">Cargando información...</span>
    </div>
  </div>

  <!-- Barra de navegación superior -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard Financiero
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#">Estado de Resultados</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Balance General</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Flujo de Efectivo</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid py-4">
    <!-- Inputs Hidden - Manteniendo los mismos IDs -->
    <input type="hidden" id="TxtRolId" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];} ?>" readonly>
    <input type="hidden" id="TxtIdu" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"];} ?>" readonly>
    <input type="hidden" id="TxtCodSap" value="<?php if(!empty($_SESSION["ses_CodSap"])) { echo $_SESSION["ses_CodSap"] ;} ?>" readonly>
    
    <!-- Encabezado con título e información -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="alert alert-info">
          <i class="fa-solid fa-chart-column"></i>
          <span class="fw-bold ms-2">ESTADO DE RESULTADOS ONLINE</span>
        </div>
      </div>
    </div>
    
    <!-- Tarjeta de filtros -->
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fa-solid fa-filter me-2"></i> Filtros de consulta</h5>
        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilters">
          <i class="fa-solid fa-chevron-down"></i>
        </button>
      </div>
      <div class="card-body collapse show" id="collapseFilters">
        <div class="row g-3">
          <!-- Primera fila de filtros -->
          <div class="col-md-3">
            <label for="anio" class="form-label">Año</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
              <select class="form-control form-control-sm" id="anio">
                <option value="2025">2025</option>
                <option value="2024">2024</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <label for="organizacion" class="form-label">Organización</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-building"></i></span>
              <select class="form-control form-control-sm" id="organizacion">
                <option value="1000">EMPRESA1</option>
                <option value="2000">EMPRESA2</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <label for="oficina" class="form-label">Oficina</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
              <select class="form-control form-control-sm" id="oficina">
                <option value="1100">SEDE1</option>
                <option value="1200">SEDE2</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <label for="tiempo" class="form-label">Filtro de Tiempo</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-regular fa-clock"></i></span>
              <select class="form-control form-control-sm" id="tiempo">
                <option value="MES">MES</option>
                <option value="SEMANA">SEMANAL</option>
              </select>
            </div>
          </div>
          
          <!-- Botones de acción -->
          <div class="col-12 mt-4">
            <div class="d-flex flex-wrap gap-2 justify-content-end">
              <button class="btn btn-primary" id="btnConsultar">
                <i class="fa-solid fa-magnifying-glass"></i> Consultar Organización
              </button>
              <button class="btn btn-success" id="btnConsultarOficina">
                <i class="fa-solid fa-magnifying-glass-location"></i> Consultar Oficina
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tarjeta para resultados -->
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0"><i class="fa-solid fa-chart-pie me-2"></i> Resultados</h5>
      </div>
      <div class="card-body">
        <!-- Contenedores para contenido dinámico - Manteniendo los mismos IDs -->
        <div class="row">
          <div class="col-12 mb-3" id="titulo"></div>
          
          <!-- Tablas -->
          <div class="col-12 mb-4" id="tablaPivot"></div>
          <div class="col-12 mb-4" id="tablaPivot2"></div>
          
          <!-- Gráficas - Se mantienen los mismos IDs pero mejoramos la estructura -->
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica1" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica2" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica3" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica4" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica5" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica6" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica7" class="chart-container"></div>
          </div>
          <div class="col-12 col-lg-6 mb-4">
            <div id="grafica8" class="chart-container"></div>
          </div>
          <div class="col-12 mb-4">
            <div id="grafica9" class="chart-container"></div>
          </div>
          <div class="col-12 mb-4">
            <div id="grafica10" class="chart-container"></div>
          </div>
          
          <!-- Otros contenedores de resultados -->
          <div class="col-12 mb-4" id="EstadoResultado"></div>
          <div class="col-12 mb-4" id="TablaFinanciera"></div>
          <div class="col-12 mb-4" id="Tablafinancieracompleta"></div>
          <div class="col-12 mb-4" id="handsontable"></div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Footer -->
  <footer class="bg-dark text-light py-3 mt-5">
    <div class="container-fluid text-center">
      <p class="mb-0">© <?php echo date('Y'); ?> Estado de Resultados Online | Versión 1.0</p>
    </div>
  </footer>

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
  <script src="../controllers/Estado_resultado_plantilla.js?<?php echo(rand()); ?>"></script>
</body>
</html>
