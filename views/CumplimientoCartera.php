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
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Seguimiento Gestión Cartera</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.min.css" rel="stylesheet">
   <link rel="stylesheet" href="../resources/plugins/select2/css/select2.min.css">
   <link rel="stylesheet" href="../resources/plugins/daterangepicker/daterangepicker.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.min.css">
   <link rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
   <style>
      .text-green {
         color: #055160 !important;
      }

      .bag-info {
         background-color: #cff4fc !important;
      }

      .border {
         border: 1px solid #9eeaf9 !important;
      }

      .p-title {
         padding: 8px 5px;
      }

      .size-15 {
         font-size: 15px;
      }

      label {
         font-size: smaller;
      }

      .text-normal {
         font-weight: normal;
      }

      #loaderCartera {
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

      #loaderCartera img {
         max-width: 500px;
         height: 300px;
         margin-bottom: 10px;
      }

      #select2-txtGestores-results,
      #select2-txtZonas-results,
      #motivosCartera,
      #SlcOficina {
         font-size: 13px;
      }

      .select2-selection__rendered>li {
         font-size: 13px !important;
      }

      .size-th {
         font-size: 14px !important;
         color: #055160 !important;
      }

      .text-green {
         color: #055160 !important;
      }

      .text-yellow {
         color: #e7b008 !important;
      }

      .text-orange {
         color: #fd7e14;
      }

      .bag-info {
         background-color: #cff4fc !important;
      }

      .size-13 {
         font-size: 13px;
      }

      .size-14 {
         font-size: 14px;
      }

      .no-wrap {
         padding: 0;
         line-height: 2;
         white-space: nowrap;
         overflow: hidden;
         text-overflow: ellipsis;
      }

      table.dataTable,
      table.dataTable th,
      table.dataTable td {
         border: 1px solid #ccc;
         border-collapse: collapse;
         padding: 0;
      }

      table.dataTable {
         border-spacing: 0;
      }

      table.dataTable>thead>tr>th,
      table.dataTable>tbody>tr>td {
         padding: 5px !important;
      }

      table.dataTable tbody td {
         padding: 5px 10px;
      }

      .vertical {
         vertical-align: middle;
      }

      .vertical-top {
         vertical-align: top;
      }

      .fs-mediana {
         font-size: medium;
      }

      .w-70 {
         width: 70%;
      }

      .fw-500 {
         font-weight: 500;
      }
   </style>
</head>

<body>
   <input type="hidden" id="Organizacion" value="<?php echo (!empty($_SESSION["ses_NumOrg"])) ? $_SESSION["ses_NumOrg"] : ""; ?>" readonly />
   <input type="hidden" id="oficina" value="<?php echo (!empty($_SESSION["ses_OfcVentas"])) ? $_SESSION["ses_OfcVentas"] : ""; ?>" readonly />
   <input type="hidden" id="TxtRolId" value="<?php echo (!empty($_SESSION["ses_RolesId"])) ? $_SESSION["ses_RolesId"] : ""; ?>" readonly />
   <input type="hidden" id="TxtIdu" value="<?php echo (!empty($_SESSION["ses_Id"])) ? $_SESSION["ses_Id"] : ""; ?>" readonly />
   <input type="hidden" id="TxtCodSap" value="<?php echo (!empty($_SESSION["ses_CodSap"])) ? $_SESSION["ses_CodSap"] : ""; ?>" readonly />
   <input type="hidden" id="Rol" value="<?php echo (!empty($_SESSION["ses_RolesId"])) ? $_SESSION["ses_RolesId"] : ""; ?>" readonly>

   <div id="" class="alert alert-info" style="font-weight: 500;"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0421 - SEGUIMIENTO GESTION CARTERA</div>

   <div class="tabs-header">
      <ul class="nav nav-tabs" id="borderedTab" role="tablist">
         <li class="nav-item" id="liCreacion" role="presentation">
            <button class="nav-link active size-15"
               id="tabCreacion"
               data-bs-toggle="tab"
               data-bs-target="#dvCreacion"
               type="button"
               role="tab"
               aria-controls="dvCreacion"
               aria-selected="true">
               Asignación de Tareas
            </button>
         </li>

         <li class="nav-item" id="liSeguimiento" role="presentation">
            <button class="nav-link size-15"
               id="tabSeguimiento"
               data-bs-toggle="tab"
               data-bs-target="#dvSeguimiento"
               type="button"
               role="tab"
               aria-controls="dvSeguimiento"
               aria-selected="false">
               Gestión y Seguimiento
            </button>
         </li>

         <li class="nav-item d-none" id="liProyeccion" role="presentation">
            <button class="nav-link size-15"
               id="tabProyeccion"
               data-bs-toggle="tab"
               data-bs-target="#dvProyeccion"
               type="button"
               role="tab"
               aria-controls="dvProyeccion"
               aria-selected="false">
               Proyección Cierre Cartera
            </button>
         </li>

         <li class="nav-item d-none" id="liProyeccionDos" role="presentation">
            <button class="nav-link size-15"
               id="tabProyeccionDos"
               data-bs-toggle="tab"
               data-bs-target="#dvProyeccionDos"
               type="button"
               role="tab"
               aria-controls="dvProyeccionDos"
               aria-selected="false">
               Proyección Cierre Cartera Oficinas
            </button>
         </li>
      </ul>
   </div>
   <div class="tab-content" id="borderedTabContent">
      <!-- TAB ASIGNACIÓN -->
      <div class="tab-pane fade p-2 show active" id="dvCreacion" role="tabpanel">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-md-3">
                  <label for="nombreTarea">Nombre Tarea</label>
               </div>
               <div class="col-md-9">
                  <input type="text" class="form-control form-control-sm shadow-sm" placeholder="Nombre Tarea" autocomplete="off" id="nombreTarea">
               </div>
            </div>
            <div class="row mb-2">
               <div class="col-md-3">
                  <label for="SlcOficina">Oficina</label>
               </div>
               <div class="col-md-9">
                  <select name="SlcOficina" class="form-select form-select-sm shadow-sm" id="SlcOficina"></select>
               </div>
            </div>
            <div class="row mb-2">
               <div class="col-md-3">
                  <label for="txtGestores">Gestores</label>
               </div>
               <div class="col-md-9">
                  <select name="txtGestores" class="form-select form-select-sm shadow-sm" multiple id="txtGestores"></select>
               </div>
            </div>
            <div class="row align-items-center mb-2">
               <div class="col-md-3">
                  <label for="fechaVencimiento">Fecha Vencimiento</label>
               </div>
               <div class="col-md-9">
                  <div class="row">
                     <div class="col-md-6">
                        <label for="">Desde</label>
                        <input type="date" class="form-control form-control-sm shadow-sm" id="fechaVencimiento1">
                     </div>
                     <div class="col-md-6">
                        <label for="">Hasta</label>
                        <input type="date" class="form-control form-control-sm shadow-sm" id="fechaVencimiento2">
                     </div>
                  </div>
               </div>
            </div>
            <div class="row align-items-center mb-2">
               <div class="col-md-3">
                  <label for="fechaGestión">Última Fecha Gestión</label>
               </div>
               <div class="col-md-9">
                  <div class="row">
                     <div class="col-md-6">
                        <label for="">Desde</label>
                        <input type="date" class="form-control form-control-sm shadow-sm" id="fechaGestion1">
                     </div>
                     <div class="col-md-6">
                        <label for="">Hasta</label>
                        <input type="date" class="form-control form-control-sm shadow-sm" id="fechaGestion2">
                     </div>
                  </div>
               </div>
            </div>
            <div class="row mb-2">
               <div class="col-md-3">
                  <label for="txtZonas">Zonas Ventas</label>
               </div>
               <div class="col-md-9">
                  <select name="txtZonas" class="form-select form-select-sm shadow-sm" multiple id="txtZonas"></select>
               </div>
            </div>
            <div class="row mb-3">
               <div class="col-md-3">
                  <label for="motivosCartera">Motivos Cartera</label>
               </div>
               <div class="col-md-9">
                  <select name="motivosCartera" class="form-select form-select-sm shadow-sm" id="motivosCartera"></select>
               </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
               <button class="btn btn-outline-secondary btn-sm" id="limpiar">
                  <i class="fa-solid fa-eraser fa-lg me-2"></i>
                  Limpiar
               </button>
               <button class="btn btn-outline-primary btn-sm" id="procesar">
                  <i class="fa-solid fa-play fa-lg me-2"></i>
                  Procesar
               </button>
            </div>
         </div>
         <hr>
      </div>
      <!-- TAB GESTIÓN -->
      <div class="tab-pane p-1 fade show" id="dvSeguimiento" role="tabpanel">
         <div class="container-fluid" id="contenedorCamposFiltros">
            <div class="row">
               <div class="col-md-12">
                  <div class="row mb-2">
                     <div class="col-md-3">
                        <label for="SlcOficina2">Oficina</label>
                     </div>
                     <div class="col-md-9">
                        <select name="SlcOficina2" class="form-select form-select-sm shadow-sm" id="SlcOficina2"></select>
                     </div>
                  </div>
                  <div class="row mb-2">
                     <div class="col-md-3">
                        <label for="txtGestores2">Gestores</label>
                     </div>
                     <div class="col-md-9">
                        <select name="txtGestores2" class="form-select form-select-sm shadow-sm" id="txtGestores2"></select>
                     </div>
                  </div>
                  <div class="row mb-2">
                     <div class="col-md-3">
                        <label for="meses">Mes</label>
                     </div>
                     <div class="col-md-9">
                        <select name="meses" class="form-select form-select-sm shadow-sm" id="meses"></select>
                     </div>
                  </div>
                  <div class="row mb-2">
                     <div class="col-md-3">
                        <label for="ano">Año</label>
                     </div>
                     <div class="col-md-9">
                        <select name="ano" class="form-select form-select-sm shadow-sm" id="ano"></select>
                     </div>
                  </div>
                  <div class="row mb-2 d-none">
                     <div class="col-md-3">
                        <label for="Clasificaciones">Clasificaciones</label>
                     </div>
                     <div class="col-md-9">
                        <select id="Clasificaciones" class="form-select form-select-sm shadow-sm">
                           <option value="-">TODAS</option>
                           <option value="AA">AA</option>
                           <option value="A">A</option>
                           <option value="B">B</option>
                           <option value="C">C</option>
                           <option value="D">D</option>
                           <option value="E">E</option>
                        </select>
                     </div>
                  </div>
                  <div class="row d-none">
                     <div class="col-md-3">
                        <label for="Clasificaciones">Clase de Pedido</label>
                     </div>
                     <div class="col-md-9">
                        <select id="txtClasePedido" class="form-select form-select-sm shadow-sm" style="width:100%">
                           <option value="T" selected>TODOS</option>
                           <option value="ZPWA">ZPWA - ADMINISTRADOR</option>
                           <option value="ZPWV">ZPWV - VENDEDOR</option>
                           <option value="ZPWL">ZPWL - TELEVENDEDOR</option>
                           <option value="ZPWP">ZPWP - PROVEEDOR</option>
                           <option value="ZPWT">ZPWT - TRANSFERENCISTA</option>
                           <option value="ZPWC">ZPWC - CLIENTE</option>
                           <option value="ZPIC">ZPIC - INTEGRACION COMERCIAL</option>
                        </select>
                     </div>
                  </div>
               </div>
            </div>
            <div class="mt-2">
               <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" id="btn_consultar">
                  <i class="fa-solid fa-magnifying-glass"></i>
                  Consultar
               </button>
            </div>
            <hr>
         </div>

         <div class="container-fluid mt-3" id="contenedorTablaTareas"></div>

         <div class="container-fluid mt-5" id="FilaTotales" style="display: none;">
            <div class="row">
               <div class="col-md-4">
                  <div class="card">
                     <div class="card-header text-center bag-info text-green">
                        <i class="fas fa-calendar-check"></i>
                        <b>DIAS LABORALES</b>
                     </div>
                     <div class="card-body">
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Días del mes</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="p_dias_laborales"></span></div>
                        </div>
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Días transcurridos</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="p_dias_transcurridos"></span></div>
                        </div>
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Días restantes</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="p_dias_restantes"></span></div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="card">
                     <div class="card-header text-center bag-info text-green">
                        <i class="fas fa-dollar-sign"></i>
                        <b>PRESUPUESTO DE CARTERA</b>
                     </div>
                     <div class="card-body">
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Presupuesto</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="p_pres_cartera"></span></div>
                        </div>
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Recaudado</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="p_cump_cartera"></span></div>
                        </div>
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Cumplimiento</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="p_pcj_cartera"></span></div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="card">
                     <div class="card-header text-center bag-info text-green">
                        <i class="fas fa-calendar-check"></i>
                        <b>RECAUDO META</b>
                     </div>
                     <div class="card-body">
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Presupuesto</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="meta_pres_cartera"></span></div>
                        </div>
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Valor recaudo real</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="meta_recaudo_cartera"></span></div>
                        </div>
                        <div class="row">
                           <div class="col-6 col-sm-6 col-md-6 text-green">Cumplimiento recaudo real</div>
                           <div class="col-6 col-sm-6 col-md-6"><span class="fs-mediana fw-semibold" id="meta_cumple_cartera"></span></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <hr>
         </div>

         <div class="container-fluid mt-5" id="contenedorTablaObjetivosDetalle" style="overflow-y: auto; height: 50vh; border-bottom: 1px solid #CCC;"></div>
         <div class="container-fluid mt-5" id="contenedorTablaObjetivos"></div>
         <div class="container-fluid mt-5" id="contenedorTablaCarteraEdades"></div>
         <div class="container-fluid mt-5" id="contenedorTablaRecaudoZona"></div>

         <div class="container-fluid mt-5 d-none" id="contenedorTablaGestion">
            <h5 class="text-green text-center">RECIBOS APLICADOS - GESTIONES REALIZADAS</h5>
            <div style="overflow: auto;">
               <table class="table table-bordered table-hover table-sm w-100" id="tablaGestion"></table>
            </div>
            <hr>
         </div>

         <div class="container-fluid mt-5">
            <div class="row d-none" id="seccionFiltro">
               <div class="col-md-10">
                  <input type="text" class="form-control form-control-sm shadow-sm" placeholder="Filtro de búsqueda..." autocomplete="off" id="filtroBusqueda">
               </div>
               <div class="col-md-2">
                  <button class="btn btn-outline-success btn-sm w-100" id="exportar">
                     <i class="fa-solid fa-file-excel fa-lg me-2"></i>
                     Exportar a Excel
                  </button>
               </div>
            </div>
            <div class="mt-2" id="result" style="overflow-y: auto; height: 85vh;"></div>
         </div>
      </div>
      <!-- TAB PROYECCIÓN -->
      <div class="tab-pane p-1 fade show" id="dvProyeccion" role="tabpanel">
         <div class="container-fluid mt-3" id="contenedorTablaProyeccion">
            <div class="d-none" id="seccionProyeccionZonas">
               <h5 class="text-green text-center mb-3">PROYECCIÓN DE CIERRE CARTERA POR ZONA</h5>
               <table class="table table-hover" id="tablaCartera">
                  <thead class="table-light" style="position: sticky; top: 0; left: 0; z-index: 1;">
                     <tr>
                        <th class="text-green size-15 fw-500">ZONA</th>
                        <th class="text-green size-15 fw-500">DESCRIPCIÓN</th>
                        <th class="text-green size-15 fw-500">VENCIDO</th>
                        <th class="text-green size-15 fw-500">SEMANA 1</th>
                        <th class="text-green size-15 fw-500">SEMANA 2</th>
                        <th class="text-green size-15 fw-500">SEMANA 3</th>
                        <th class="text-green size-15 fw-500">SEMANA 4</th>
                        <th class="text-green size-15 fw-500">SEMANA 5</th>
                        <th class="text-green size-15 fw-500">TOTAL</th>
                     </tr>
                  </thead>
                  <tbody></tbody>
                  <tfoot></tfoot>
               </table>
            </div>

            <div class="mt-5 d-none" id="seccionProyeccionGestores">
               <h5 class="text-green text-center mb-3">PROYECCIÓN DE CIERRE CARTERA POR GESTOR</h5>
               <table class="table table-hover" id="tablaCartera2">
                  <thead class="table-light">
                     <tr>
                        <th class="text-green size-15 fw-500">CÓDIGO GESTOR</th>
                        <th class="text-green size-15 fw-500">NOMBRE GESTOR</th>
                        <th class="text-green size-15 fw-500">VENCIDO</th>
                        <th class="text-green size-15 fw-500">SEMANA 1</th>
                        <th class="text-green size-15 fw-500">SEMANA 2</th>
                        <th class="text-green size-15 fw-500">SEMANA 3</th>
                        <th class="text-green size-15 fw-500">SEMANA 4</th>
                        <th class="text-green size-15 fw-500">SEMANA 5</th>
                        <th class="text-green size-15 fw-500">TOTAL</th>
                     </tr>
                  </thead>
                  <tbody></tbody>
                  <tfoot></tfoot>
               </table>
            </div>
         </div>
      </div>
      <!-- TAB PROYECCIÓN DOS -->
      <div class="tab-pane p-1 fade show" id="dvProyeccionDos" role="tabpanel">
         <div class="container-fluid mt-3" id="contenedorTablaProyeccionDos">
            <div class="d-none" id="seccionProyeccionZonasDos">
               <h5 class="text-green text-center mb-3">PROYECCIÓN DE CIERRE CARTERA POR OFICINA</h5>
               <table class="table table-hover" id="tablaCarteraOficina">
                  <thead class="table-light">
                     <tr>
                        <th class="text-green size-15 fw-500" colspan="2">OFICINA</th>
                        <th class="text-green size-15 fw-500">VENCIDO</th>
                        <th class="text-green size-15 fw-500">SEMANA 1</th>
                        <th class="text-green size-15 fw-500">SEMANA 2</th>
                        <th class="text-green size-15 fw-500">SEMANA 3</th>
                        <th class="text-green size-15 fw-500">SEMANA 4</th>
                        <th class="text-green size-15 fw-500">SEMANA 5</th>
                        <th class="text-green size-15 fw-500">TOTAL</th>
                     </tr>
                  </thead>
                  <tbody></tbody>
                  <tfoot></tfoot>
               </table>
            </div>            
         </div>
      </div>
   </div>

   <!-- DIV PARA RENDERIZAR EL LOADING -->
   <div id="loaderCartera" class="" style="display: none;"></div>

   <!-- MODAL LISTADO DE TAREAS GESTOR -->
   <div class="modal fade" id="modalTareas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="min-width: 95%;">
         <div class="modal-content">
            <div class="modal-header">
               <h1 class="modal-title fs-5 text-green" id="exampleModalLabel">TAREAS GESTOR</h1>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="contenedorTereasModal" style="overflow-x: auto;">

            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-outline-danger btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
         </div>
      </div>
   </div>
   <!-- MODAL PARA IFRAME DE GESTIÓN PROGRAMACIÓN -->
   <div class="modal fade" id="modalGestionIframe" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-fullscreen">
         <div class="modal-content">
            <div class="modal-body">
               <iframe id="iframeGestion" src="" style="width: 100%; height: 80vh; border: none;"></iframe>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-outline-danger btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
         </div>
      </div>
   </div>

   <script src="../resources/plugins/jquery/jquery.js"></script>
   <script src="../resources/plugins/jquery-ui/jquery-ui.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
   <script src="../resources/plugins/moment/moment.min.js"></script>
   <script src="../resources/plugins/daterangepicker/daterangepicker.js"></script>
   <script src="../resources/plugins/select2/js/select2.full.min.js"></script>
   <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
   <script type="text/javascript" src="../lib/js/funciones.js"></script>
   <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script>
   <script type="text/javascript" src="../controllers/CumplimientoCartera.js?<?php echo (rand()); ?>"></script>
</body>

</html>