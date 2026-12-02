<?php
header( "Cache-Control: no-cache, must-revalidate" );
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" );
include( '../models/funciones.php' );
session_start();
Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Balance de prueba</title>

<!-- ========== BOOTSTRAP 5 ========== -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ========== DATATABLES + BOOTSTRAP 5 ========== -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<!-- ========== PLUGINS ADICIONALES ========== -->
<link rel="stylesheet" href="../resources/select2/css/select2.css">
<link rel="stylesheet" href="../resources/fontawesome/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="../resources/css/Animate.css?<?php echo rand(); ?>">
<link rel="stylesheet" href="../resources/css/imgPre.css">
<style>
.swal2-popup {
    font-size: 1rem !important;
}
.select2-container--default .select2-selection--multiple, .select2-container--default .select2-selection--single {
    height: calc(1.8125rem + 2px) !important;
    font-size: .875rem !important;
    border: 1px solid #ced4da !important;
    border-radius: .25rem !important;
}
.table {
    border-radius: 4px;
    border: solid 1px #e6e6e6;
    font-family: Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
}
.table a {
    color: #055160;
    text-decoration: none;
}
.table thead tr th, .table tfoot tr td {
    padding: 6px 4px;
    background-color: #cff4fc;
    color: #055160;
    font-weight: bold;
    font-size: 14px;
    text-align: left;
    min-width: 30px;
    border-bottom: 2px solid #a6e1ec;
}
.table tbody tr td {
    transition: all 250ms ease-in-out;
    padding: 8px 6px;
    word-wrap: break-word;
    border-bottom: solid 1px #f1f1f1;
    font-size: 13px;
    color: #333;
}
.table tbody tr:nth-child(odd) {
    background-color: #fff;
}
.table tbody tr:nth-child(even) {
    background-color: #fafafa;
}
.table tbody tr:hover td {
    background-color: #fff;
    color: #055160;
    border-bottom: 2px solid #0dcaf0;
}
</style>
</head>

<body>
<div class="alert alert-info fw-medium"> <i class="fa-solid fa-star fa-flip"></i>&nbsp;0420 - BALANCE DE PRUEBA </div>
<div class="container-fluid">
  <div class="card">
    <div class="card-header bg-transparent"><b>Filtros de búsqueda</b></div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-2"> <span>Sociedad</span>
          <select id="slcOrg" class="form-select form-select-sm">
            <option value="1000">Multidrogas de Colombia</option>
            <option value="2000">Distribuidora Roma</option>
          </select>
        </div>
        <div class="col-2"> <span>Año</span>
          <select id="slcAnio" class="form-select form-select-sm">
          </select>
        </div>
        <div class="col-2"> <span>Mes Inicial</span>
          <select id="slcMesIni" class="form-select form-select-sm">
          </select>
        </div>
        <div class="col-2"> <span>Mes Final</span>
          <select id="slcMesFin" class="form-select form-select-sm">
          </select>
        </div>
        <div class="col-4"> <span>Cuentas</span>
          <select id="slcCuentas" class="form-select form-select-sm" multiple style="width:100%">
          </select>
        </div>
      </div>
      <div class="row mt-3 g-3">
        <div class="col-3">
          <button class="btn btn-sm btn-outline-primary" id="btn-consultar">Consultar</button>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3" id="contenedorTabla"></div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual"></div>

<!-- ========== JS CORE ========== --> 
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 

<!-- ========== DATATABLES + BOOTSTRAP + BUTTONS ========== --> 
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script> 
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script> 
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script> 
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script> 
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script> 
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script> 

<!-- ========== LIBRERÍAS EXPORTACIÓN ========== --> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> 

<!-- ========== PLUGINS ADICIONALES ========== --> 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> 
<script src="../resources/select2/js/select2.full.min.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script> 

<!-- ========== ARCHIVOS DEL PROYECTO ========== --> 
<script src="../lib/js/funciones.js?<?php echo rand(); ?>"></script> 
<script src="../lib/js/servicios.js?<?php echo rand(); ?>"></script> 
<script src="../controllers/balancePrueba.js?<?php echo rand(); ?>"></script>
</body>
</html>
