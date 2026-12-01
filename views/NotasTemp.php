<?php
/*DESARROLLADO POR ING CRISTIAN BULA 09-12-2022*/
/*ACTUALIZACION ING CRISTIAN BULA 02-09-2024*/
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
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
<title>Notas</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V5/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet"  href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>" />
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css">
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css">
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/Bootstrap/V5/js/bootstrap.bundle.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/NotasTemp.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
.modal-lg {
    width: 80%;
}
[data-notify] {
    z-index: 9999 !important;
}
md-toast.md-error-toast-theme {
    background-color: #3B3B3B;
    position: 'top right'
}
select option {
    color: "#000000";
}
.circle {
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    font-size: 1.4rem;
    font-weight: bold;
}
.status-s {
    background: #C8C8C8;
    color: black;
}
.status-a {
    background: #3DEC62;
    color: white;
}
.status-r {
    background: #BA0808;
    color: white;
}
.status-i {
    background: orange;
    color: white;
}
.status-g {
    background: #00C5CC;
    color: white;
}
.status-d {
    background: #BF43E9;
    color: white;
}
.status-c {
    background: #0B0EBD;
    color: white;
}
/*Tipos autorizaciones*/
.tipo-n {
    background: #3DEC62;
    color: white;
}
.tipo-p {
    background: #00C5CC;
    color: white;
}
.tipo-s {
    background: #CCB600;
    color: white;
}
/*Divs stilos colores*/
.div-style {
    width: 100px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    font-size: 1.4rem;
    font-weight: bold;
}
#dvGestionSolicitudes {
    display: flex;
    flex-direction: column;
    min-width: 100%;
    overflow-x: auto;
}
/* Estilo visual para secciones */
.card-header i {
    opacity: 0.8;
}
.card-header {
    font-weight: 600;
    font-size: 0.95rem;
    color: #055160;
    Background-color: #cff4fc;
    border-color: #b6effb;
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
    /* Mantiene fondo blanco */
    color: #055160;
    border-bottom: 2px solid #0dcaf0;/* Línea inferior en hover */
}
.bs-callout {
    padding: 20px;
    margin: 20px 0;
    border: 1px solid #eee;
    border-left-width: 5px;
    border-radius: 3px;
    border-left-color: #5bc0de;
}
/* Estilos cargando Hecho por Jhon */
#loaderNota {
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
#loaderNota img {
    max-width: 500px;
    height: 300px;
    margin-bottom: 10px;
}
</style>
</head>

<body>
<!--Campos ocultos de informacion -->
<input type="hidden" id="RolId"
        value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];}?>" readonly>
<input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>"
        readonly>
<input type="hidden" id="Organizacion"
        value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<!--Campos ocultos de informacion -->
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0629 - ADMINISTRACIÓN DE NOTAS</div>
<ul class="nav nav-tabs" id="myTab" role="tablist">
  <!-- Tab 1: Solicitud -->
  <li class="nav-item" role="presentation" id="liSolicitud">
    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#dvSolicitud"
                type="button" role="tab" aria-controls="dvSolicitud" aria-selected="true"><i
                    class="fas fa-edit"></i>&nbsp;Solicitud</button>
  </li>
  <!-- Tab 2: Gestión -->
  <li class="nav-item" role="presentation" id="liGestion">
    <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#dvGestion" type="button"
                role="tab" aria-controls="dvGestion" aria-selected="true"><i
                    class="fas fa-check"></i>&nbsp;Gestión</button>
  </li>
  <!-- Tab 3: Seguimiento -->
  <li class="nav-item" id="liSeguimiento" role="presentation">
    <button class="nav-link disabled" id="seguimiento-tab" data-bs-toggle="tab" data-bs-target="#dvSeguimiento"
                type="button" role="tab" aria-controls="dvSeguimiento" aria-selected="false"
                onclick="ConsultarSolicitudes()"> <i class="fas fa-chart-bar"></i>&nbsp; <span
                    class="btn-text">Seguimiento</span> </button>
  </li>
  <!-- Tab 4: Notas Anuladas -->
  <li class="nav-item " id="liNotasAnuladas" role="presentation">
    <button class="nav-link disabled" id="notas-anuladas-tab" data-bs-toggle="tab"
                data-bs-target="#dvNotasAnuladas" type="button" role="tab" aria-controls="dvNotasAnuladas"
                aria-selected="false"> <i class="fas fa-ban"></i>&nbsp; <span class="btn-text">Notas Anuladas</span> </button>
  </li>
  <!-- Tab 5: Evidencia Notas -->
  <li class="nav-item disabled" id="liEviNotas" role="presentation">
    <button class="nav-link disabled" id="evidencia-nota-tab" data-bs-toggle="tab"
                data-bs-target="#dvEvidenciaNota" type="button" role="tab" aria-controls="dvEvidenciaNota"
                aria-selected="false"> <i class="fas fa-clipboard-list"></i>&nbsp; <span class="btn-text">Evidencia
    Notas</span> </button>
  </li>
</ul>
<div class="tab-content container-fluid" id="myTabContent">
  <div class="tab-pane fade show active" id="dvSolicitud" role="tabpanel" aria-labelledby="solicitud-tab">
    <div class="row">
      <div class="col-sm-4">
        <div class="card mt-3">
          <div class="card-header"><i class="fa-solid fa-user"></i> Selección de Cliente</div>
          <div style="width: 100%; height: 550px;">
            <table class="table table-sm" width="100%">
              <tbody>
                <tr>
                  <td>Tipo Negocio</td>
                  <td><select class="form-select form-select-sm" id="SlcTipoNegocio">
                      <option value="">SELECCIONE</option>
                      <option value="G">GERENCIA</option>
                      <option value="P">PROVEEDOR</option>
                      <option value="M">MERCADEO</option>
                      <option value="C">COMERCIAL</option>
                      <option value="O">COMPRAS</option>
                    </select></td>
                </tr>
                <tr>
                  <td>Tipo de gestión</td>
                  <td><select class="form-select form-select-sm" id="SlcTipoGestion">
                      <option value="">SELECCIONE</option>
                      <option value="G">GERENCIA</option>
                      <option value="P">PROVEEDOR</option>
                      <option value="M">MERCADEO</option>
                      <option value="C">COMERCIAL</option>
                      <option value="O">COMPRAS</option>
                    </select></td>
                </tr>
                <tr>
                  <td>Cliente</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtCliente"
                                                autocomplete="off"></td>
                </tr>
                <tr>
                  <td>Codigo SAP</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtCodigo"
                                                readonly disabled></td>
                </tr>
                <tr>
                  <td>Oficina</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtOficina"
                                                readonly disabled></td>
                </tr>
                <tr>
                  <td>Lista</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtLista"
                                                readonly disabled></td>
                </tr>
                <tr id="trNumEntrega" style="display:none">
                  <td>Número de Entrega</td>
                  <td><div class="input-group input-group-sm">
                      <input type="text" class="form-control form-control-sm" id="txtNumEntrega"
                                                placeholder="Digite la entrega" autocomplete="off">
                      <button class="btn btn-outline-secondary" type="button" id="btnBuscarEntrega"
                                                title="Buscar grupos de artículos de la entrega"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div></td>
                </tr>
                <tr>
                  <td>Grupo Articulo</td>
                  <td><select id="SlcGrupoArticulo" class="form-control form-control-sm" multiple
                                                style="width:100%">
                    </select></td>
                </tr>
                <tr>
                  <td>Valor Negocio</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtVlrNegocio"
                                                onKeyPress="return vnumeros(event)"></td>
                </tr>
                <tr>
                  <td>Descuento %</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtDescuento"
                                                onKeyPress="return vnumeros_puntocoma(event)"></td>
                </tr>
                <tr>
                  <td>Valor Descuento</td>
                  <td><input type="text" class="form-control form-control-sm" id="txtVlrDescuento"
                                                onKeyPress="return vnumeros(event)" readonly disabled></td>
                </tr>
                <tr>
                  <td>Soporte (Imagen JPG - JPEG - PNG)</td>
                  <td><input type="file" class="form-control form-control-sm" id="txtImgSoporte"></td>
                  <!--accept="image/jpg"--> 
                </tr>
                <tr>
                  <td colspan="2"><textarea id="txtNotas" placeholder="Notas opcionales"
                                                class="form-control notas"
                                                style="background:#FFC; border: 1px solid #FC0; border-radius: 5px"></textarea></td>
                </tr>
                <tr>
                  <td colspan="2" align="center"><button class="btn btn-sm btn-outline-secondary"
                                                id="btnLimpiar" onClick="Limpiar()"><i
                                                    class="fa-solid fa-rotate-right"></i> Limpiar</button>
                    <button class="btn btn-sm btn-outline-primary" id="btnCargarLab"
                                                onClick=" CargarProductos()"> <i
                                                    class="fa-solid fa-right-from-bracket"></i> Cargar
                    Productos</button>
                    <button class="btn btn-sm btn-outline-success" id="btnGuardar"
                                                onClick="GuardarSolicitud()"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-sm-8">
        <div class="card mt-3">
          <div class="card-header"><i class="fa-solid fa-list-ul"></i> Selección de Materiales</div>
          <table class="table table-sm" align="center" id="">
            <thead>
              <tr>
                <td><input type="text" class="form-control form-control-sm"
                                            id="filtroTablaMateriales" placeholder="Filtro de búsqueda"
                                            autocomplete="off"></td>
                <td><input type="file" class="form-control form-control-sm" id="archivoPlano"
                                            placeholder=""></td>
                <td><button type="button" class="btn btn-sm btn-outline-secondary"
                                            aria-label="Left Align" id="listarSeleccionados"> <i
                                                class="fa-solid fa-clipboard-list"></i> Listar </button></td>
              </tr>
            </thead>
          </table>
          <div id="dvResultMateriales" style="width: 100%; height: 550px; overflow-y: scroll;"> </div>
        </div>
      </div>
    </div>
  </div>
  <div class="tab-pane fade" id="dvGestion" role="tabpanel" aria-labelledby="gestion-tab"> 
    <!--<div class="tab-pane fade in" id="dvGestion">-->
    <div class="container-fluid mt-3">
      <div class="row g-2 mb-3">
        <div class="col-md-4 col-lg-2">
          <label for="FhInicial" class="form-label">Fecha Inicial</label>
          <div class="input-group input-group-sm">
            <input type="text" id="FhInicial" class="form-control form-control-sm" readonly>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <label for="FhFinal" class="form-label">Fecha Final</label>
          <div class="input-group input-group-sm">
            <input type="text" id="FhFinal" class="form-control form-control-sm" readonly>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <label for="Oficinas" class="form-label">Oficina</label>
          <div class="input-group input-group-sm">
            <select id="Oficinas" class="form-select form-select-sm">
            </select>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <label for="tnegocio" class="form-label">Tipo</label>
          <div class="input-group input-group-sm">
            <select class="form-select form-select-sm" id="tnegocio">
              <option value="">SELECCIONE</option>
              <option value="G">GERENCIA</option>
              <option value="P">PROVEEDOR</option>
              <option value="M">MERCADEO</option>
              <option value="C">COMERCIAL</option>
              <option value="O">COMPRAS</option>
            </select>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <label for="tgestion" class="form-label">Tipo Gestión</label>
          <div class="input-group input-group-sm">
            <select class="form-select form-select-sm" id="tgestion">
              <option value="">SELECCIONE</option>
              <option value="G">GERENCIA</option>
              <option value="P">PROVEEDOR</option>
              <option value="M">MERCADEO</option>
              <option value="C">COMERCIAL</option>
              <option value="O">COMPRAS</option>
            </select>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <label for="Estado" class="form-label">Estado</label>
          <div class="input-group input-group-sm">
            <select id="Estado" class="form-select form-select-sm">
              <option value="">TODOS</option>
              <option value="S">S - SOLICITADO</option>
              <option value="A">A - AUTORIZADO</option>
              <option value="R">R - RECHAZADO</option>
              <option value="G">G - GESTIONADO</option>
              <option value="D">D - DILIGENCIADO</option>
              <option value="C">C - CONTABILIZADO</option>
              <option value="I">I - INCONSISTENTE</option>
            </select>
          </div>
        </div>
      </div>
      <div class="row g-2 align-items-center mb-3">
        <div class="col-md-8">
          <input type="text" placeholder="Filtro de búsqueda" class="form-control form-control-sm"
                            id="filtroTablaSolicitudes" name="filtroTablaSolicitudes" autocomplete="off">
        </div>
        <div class="col-md-4 text-md-end text-center">
          <button type="button" class="btn btn-outline-info btn-sm me-1" id="btnInformacion"> <i
                                class="fa-solid fa-circle-info"></i> Información </button>
          <button type="button" class="btn btn-outline-secondary btn-sm me-1" id="btnFacturaDescuentos"> <i class="fa-solid fa-magnifying-glass"></i> Facturas </button>
          <button type="button" class="btn btn-outline-success btn-sm" id="btnExportar"> <i
                                class="fa-regular fa-file-excel"></i> Excel </button>
        </div>
      </div>
      <div id="dvGestionSolicitudes"> </div>
    </div>
  </div>
  <div class="tab-pane fade" id="dvSeguimiento" role="tabpanel" aria-labelledby="seguimiento-tab">
    <div class="p-3 bg-white border rounded-2 position-relative mt-3 bs-callout">
      <h5 class="bs-callout bs-callout-info">Informes consolidados de negociaciones.</h5>
      <p class="mb-0">Tenga en cuenta que el rango de fechas está basado en la gestión</p>
    </div>
    <br>
    <div class="row">
      <div class="col-sm-6">
        <div class="bs-callout bs-callout-info" id="callout3">
          <h4 class="mb-1 fw-semibold text-info">Participación de negocios por tipos</h4>
        </div>
        <figure class="highcharts-figure">
          <div id="GrParticipacionTipos"></div>
          <p id="GrDescTipos" class="highcharts-description"></p>
        </figure>
      </div>
      <div class="col-sm-6">
        <div class="bs-callout bs-callout-info" id="callout3">
          <h4>Administración de recursos por usuario</h4>
        </div>
        <table class="table table-sm" width="100%">
          <tr>
            <td><div class="input-group"> <span class="input-group-text" style="width:200px;"
                                        id="basic-addon1"> <i class="fa-solid fa-user"></i> Usuario </span>
                <input type="text" id="SegUsuario" class="form-control"
                                        value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>"
                                        readonly>
                <button class="btn btn-sm btn-secondary" id="" type="button"><b>...</b></button>
              </div></td>
          </tr>
          <tr>
            <td><div class="input-group"> <span class="input-group-text bg-success text-white"
                                        style="width:200px;" id="basic-addon1"> <i class="fa-solid fa-coins"></i> Recurso </span>
                <input type="text" id="SegPresupuesto" class="form-control"
                                        onKeyPress="return vnumeros(event)">
                <button class="btn btn-sm btn-secondary" id="btnGuardarRecurso"
                                        type="button"><b>Guardar!</b></button>
              </div></td>
          </tr>
          <tr>
            <td><div class="input-group"> <span class="input-group-text bg-warning text-dark"
                                        style="width:200px;" id="basic-addon1"> <i class="fa-solid fa-coins"></i> Ejecución </span>
                <input type="text" id="SegEjecucion" class="form-control" readonly>
                <button class="btn btn-sm btn-secondary" id="" type="button"><b>...</b></button>
              </div></td>
          </tr>
          <tr>
            <td><div class="input-group"> <span class="input-group-text bg-danger text-white"
                                        style="width:200px;" id="basic-addon1"> <i class="fa-solid fa-coins"></i> Disponible </span>
                <input type="text" id="SegDisponible" class="form-control" readonly>
                <button class="btn btn-sm btn-secondary" id="" type="button"><b>...</b></button>
              </div></td>
          </tr>
        </table>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-6">
        <div class="bs-callout bs-callout-info" id="callout4">
          <h4 class="mb-1 fw-semibold text-info">Estado de solicitudes</h4>
        </div>
        <figure class="highcharts-figure">
          <div id="GrEstadoSolicitudes"></div>
          <p id="GrDescEstadoSolicitudes" class="highcharts-description"></p>
        </figure>
      </div>
      <div class="col-sm-6">
        <div class="bs-callout bs-callout-info" id="callout5">
          <h4 class="mb-1 fw-semibold text-info">Valores notas por usuarios - (No proveedores)</h4>
        </div>
        <figure class="highcharts-figure">
          <div id="GrNotasUsuarios"></div>
          <p id="GrDescNotasUsuarios" class="highcharts-description"></p>
        </figure>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-6">
        <div class="bs-callout bs-callout-info" id="callout6">
          <h4 class="mb-1 fw-semibold text-info">Notas por grupos - (Solo proveedores)</h4>
        </div>
        <div id="GrNotasGrupos"></div>
      </div>
      <div class="col-sm-6"></div>
    </div>
  </div>
  <div class="tab-pane fade" id="dvNotasAnuladas" role="tabpanel" aria-labelledby="notas-anuladas-tab">
    <div class="bs-callout bs-callout-info">
      <h4><i class="fa-solid fa-calendar-xmark me-2 text-info"></i>Consulta de Notas Anuladas</h4>
    </div>
    <div class="row g-2 mb-3">
      <div class="col-12 col-md-6 col-lg-2">
        <label class="form-label mb-1"> Fecha Inicial </label>
        <input type="text" id="FhInicialAnuladas" class="form-control form-control-sm" readonly>
      </div>
      <div class="col-12 col-md-6 col-lg-2">
        <label class="form-label mb-1"> Fecha Final </label>
        <input type="text" id="FhFinalAnuladas" class="form-control form-control-sm" readonly>
      </div>
      <div class="col-12 col-md-6 col-lg-2">
        <label class="form-label mb-1"> Oficina </label>
        <select id="OficinasAnuladas" class="form-select form-select-sm">
          <option value="">TODAS</option>
        </select>
      </div>
      <div class="col-12 col-md-6 col-lg-2">
        <label class="form-label mb-1"> Tipo </label>
        <select class="form-select form-select-sm" id="tnegocioAnuladas">
          <option value="">SELECCIONE</option>
          <option value="G">GERENCIA</option>
          <!-- <option value="P">PROVEEDOR</option> -->
          <option value="M">MERCADEO</option>
          <option value="C">COMERCIAL</option>
          <option value="O">COMPRAS</option>
        </select>
      </div>
      <div class="col-12 col-md-6 col-lg-2">
        <label class="form-label mb-1"> Tipo Gestión </label>
        <select class="form-select form-select-sm" id="tgestionAnuladas">
          <option value="">SELECCIONE</option>
          <option value="G">GERENCIA</option>
          <!-- <option value="P">PROVEEDOR</option>  -->
          <option value="M">MERCADEO</option>
          <option value="C">COMERCIAL</option>
          <option value="O">COMPRAS</option>
        </select>
      </div>
      <div class="col-12 col-md-6 col-lg-2 align-self-end d-grid">
        <button type="button" class="btn btn-primary btn-sm" id="btnConsultarAnuladas"> <i
                            class="fa-solid fa-magnifying-glass me-1"></i> Consultar </button>
      </div>
      <div id="resulTbNtAnuladas"></div>
    </div>
  </div>
  <div class="tab-pane fade" id="dvEvidenciaNota" role="tabpanel" aria-labelledby="evidencia-nota-tab"> 
    <!-- Header mejorado -->
    <div class="bs-callout bs-callout-info mb-4">
      <h4 class="mb-1"> <i class="fa-solid fa-file-lines me-2 text-info"></i> Consulta Reporte de Notas </h4>
      <small class="text-muted">Seleccione el rango de años y la oficina para generar el
      reporte</small> </div>
    
    <!-- Formulario de filtros -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body p-4">
        <div class="row g-3 align-items-end">
          <div class="col-6 col-md-3 col-lg-2">
            <label class="form-label fw-semibold mb-2"> <i
                                    class="fa-regular fa-calendar me-1 text-primary"></i> Año Inicial </label>
            <select id="FhInicialEvNt" class="form-select form-select-sm">
              <option value="2023">2023</option>
              <option value="2024">2024</option>
              <option value="2025" selected>2025</option>
            </select>
          </div>
          
          <!-- Año Final -->
          <div class="col-6 col-md-3 col-lg-2">
            <label class="form-label fw-semibold mb-2"> <i
                                    class="fa-regular fa-calendar me-1 text-primary"></i> Año Final </label>
            <select id="FhFinalEvNt" class="form-select form-select-sm">
              <option value="2023">2023</option>
              <option value="2024">2024</option>
              <option value="2025" selected>2025</option>
            </select>
          </div>
          
          <!-- Oficina -->
          <div class="col-6 col-md-3 col-lg-2">
            <label class="form-label fw-semibold mb-2"> <i
                                    class="fa-solid fa-building me-1 text-primary"></i> Oficina <span
                                    class="text-danger">*</span> </label>
            <select id="OficinasEvNt" class="form-select form-select-sm" required>
              <option value="" disabled selected>Seleccione una oficina</option>
            </select>
          </div>
          <!-- Grupo de Articulo -->
          <div class="col-12 col-md-6 col-lg-3">
            <label class="form-label fw-semibold mb-2"> <i
                                    class="fa-solid fa-building me-1 text-primary"></i> Grupo de Articulo <span
                                    class="text-danger">*</span> </label>
            <select id="GrupoArtEvNt" class="form-select form-select-sm" multiple style="width:100%">
            </select>
          </div>
          
          <!-- Botón de consulta -->
          <div class="col-6 col-md-2 col-lg-2">
            <button type="button" class="btn btn-primary btn-sm w-100 py-2 fw-semibold shadow-sm"
                                id="btnEvidenciaNota" style="transition: all 0.3s ease;"
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(13, 110, 253, 0.3)'"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)'"> <i class="fa-solid fa-magnifying-glass me-2"></i> Generar Reporte </button>
          </div>
        </div>
      </div>
    </div>
    <hr class="my-4 opacity-25">
    <div class="results-container">
      <div id="resultEvidenciaNota" class="fade-in"></div>
    </div>
  </div>
</div>
<!-------------MODALS ---------------------->

<div id="ModalOpciones" class="modal fade bd-example-modal-xl" role="dialog">
  <div class="modal-dialog modal-xl"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><b>Gestion de solicitud</b></h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="">
        <div class="row">
          <div class="col-sm-12">
            <div class="alert alert-danger" id="CallOutInfoCliente"></div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="card mb-3">
              <div class="card-header"> <i class="fa-solid fa-briefcase"></i> Datos del negocio </div>
              <input type="hidden" id="GesUsrNegocio" class="form-control form-control-sm" disabled readonly>
              <input type="hidden" id="GesUsrModifica" class="form-control form-control-sm" disabled readonly>
              <input type="text" id="GesId" class="form-control form-control-sm" disabled readonly>
              <input type="hidden" id="GesNotaFondo" class="form-control form-control-sm" disabled readonly>
              <input type="hidden" id="GesFecha" class="form-control form-control-sm" disabled readonly>
              <input type="hidden" id="GesEstado" class="form-control form-control-sm" disabledr eadonly>
              <input type="hidden" id="GesOficinaVentas" class="form-control form-control-sm" disabled readonly>
              <table class="table table-sm" width="100%">
                <tr>
                  <td>Tipo Negocio</td>
                  <td><div class="row" style="display:none">
                      <div class="col-xs-2">
                        <input type="text" id="GesTipoNegocio"
                                                        class="form-control form-control-sm" disabled readonly>
                      </div>
                      <div class="col-xs-10">
                        <input type="text" id="GesTipoNegocioDesc"
                                                        class="form-control form-control-sm" disabled readonly>
                      </div>
                    </div>
                    <select class="form-control form-control-sm" id="SlcGesTipoNegocio">
                      <option value="G">G - GERENCIA</option>
                      <option value="P">P - PROVEEDOR</option>
                      <option value="M">M - MERCADEO</option>
                      <option value="C">C - COMERCIAL</option>
                      <option value="O">O - COMPRAS</option>
                    </select></td>
                </tr>
                <tr>
                  <td>Codigo Cliente</td>
                  <td><input type="text" id="GesCodigoSAP" class="form-control form-control-sm"
                                                disabled readonly></td>
                </tr>
                <tr>
                  <td>Condición Pago</td>
                  <td><input type="text" id="GesCondicionPago"
                                                class="form-control form-control-sm" disabled readonly></td>
                </tr>
                <tr>
                  <td>Descuento PP</td>
                  <td><input type="text" id="GesDescuentoPP" class="form-control form-control-sm"
                                                disabled readonly></td>
                </tr>
                <tr>
                  <td>Laboratorio Negocio</td>
                  <td><div class="row">
                      <div class="col-xs-6 mb-2">
                        <input type="text" id="GesLabNegocio"
                                                        class="form-control form-control-sm" disabled readonly>
                      </div>
                      <div class="col-xs-6" id="TdSoporte"> </div>
                    </div>
                </tr>
                <tr>
                  <td>Descuento</td>
                  <td><input type="text" id="GesDescuento"
                                                onKeyPress="return vnumeros_puntocoma(event)"
                                                class="form-control form-control-sm" disabled readonly></td>
                </tr>
                <tr>
                  <td>Valor Negocio Solicitado</td>
                  <td><input type="text" id="GesVlrNegocio" onKeyPress="return vnumeros(event)"
                                                class="form-control form-control-sm" disabled readonly></td>
                </tr>
                <tr>
                  <td>Valor descuento Solicitado</td>
                  <td><input type="text" id="GesVlrDescuento" class="form-control form-control-sm"
                                                disabled readonly></td>
                </tr>
                <tr>
                  <td>Valor Negocio Facturado</td>
                  <td><input type="text" id="GesVlrNegocioFac" onKeyPress="return vnumeros(event)"
                                                class="form-control form-control-sm" disabled readonly></td>
                </tr>
                <tr>
                  <td>Valor descuento Facturado</td>
                  <td><input type="text" id="GesVlrDescuentoFac"
                                                class="form-control form-control-sm" disabled readonly></td>
                </tr>
                <tr>
                  <td>Notas</td>
                  <td><textarea id="GesNotas" placeholder="Nota" class="form-control notas"
                                                style="background:#FFC; border: 1px solid #FC0; border-radius: 5px"></textarea></td>
                </tr>
                <tr>
                  <td colspan="2"><button type="button" id="BtnAnular"
                                                class="btn btn-sm btn-outline-danger"> <i
                                                    class="fa-solid fa-circle-minus"></i> Anular Solicitud </button>
                    &nbsp;
                    <button type="button" id="BtnUpdate" class="btn btn-sm btn-outline-success"
                                                style="display: none"><i class="fa-solid fa-floppy-disk"></i> Guardar</button></td>
                </tr>
              </table>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card mb-3">
              <div class="card-header"> 
                <i class="fa-solid fa-briefcase"></i> Datos de Facturación 
                
              </div>
              <table class="table table-sm" width="100%">
                <tr>
                  <td>Numero de Factura</td>
                  <td><input type="text" id="GesNumFact" class="form-control form-control-sm"
                                                disabled readonly autocomplete="off"></td>
                </tr>
                <tr>
                  <td>Valor Neto</td>
                  <td><input type="text" id="GesVlrFact" class="form-control form-control-sm"
                                                disabled readonly></td>
                </tr>
                <tr>
                  <td>Valor Neto PP</td>
                  <td><input type="text" id="GesVlrFactPP" class="form-control form-control-sm"
                                                disabled readonly></td>
                </tr>
                <tr>
                  <td colspan="2">
                    <button type="button" 
                            id="BtnFactura"                  
                            class="btn btn-sm btn-outline-secondary" 
                            style="display: none" >
                       <i class="fa-solid fa-floppy-disk"></i> Guardar 
                    </button>
                    <button type="button" id="BtnFinCarga" class="btn btn-sm btn-success"
                                                style="display: none"> <span class="fa fa-gavel"
                                                    aria-hidden="true"></span> Finalizar Facturas </button>
                    <button type="button" id="btnCrearDoc" class="btn btn-sm btn-primary"
                                                style="display: none"> <span class="glyphicon glyphicon-check"
                                                    aria-hidden="true"></span> Gestión Nota </button></td>
                </tr>
              </table>
              <div id="dvResultFacturas"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="card mb-3">
              <div class="card-header"> <i class="fa-solid fa-clipboard-check"></i> Datos de gestión </div>
              <div id="dvPanelGestion" class="text-break small">
                <table class="table table-sm " width="100%">
                  <tbody>
                    <tr>
                      <td>Usuario <span id="usuarioARI"></span></td>
                      <td id="UsuAutoriza"></td>
                      <td>Fecha <span id="fechaARI"></span></td>
                      <td id="FhAutoriza"></td>
                    </tr>
                    <tr>
                      <td>Usuario Ingresa Factura</td>
                      <td id="UsuFactura"></td>
                      <td>Fecha Ingreso Factura</td>
                      <td id="FhFactura"></td>
                    </tr>
                    <tr>
                      <td>Usuario Diligencia Nota</td>
                      <td id="UsuNota"></td>
                      <td>Fecha Diligencia Nota</td>
                      <td id="FhNota"></td>
                    </tr>
                    <tr>
                      <td>Usuario Aprueba</td>
                      <td id="UsuAprueba"></td>
                      <td>Fecha Aprueba</td>
                      <td id="FhAprueba"></td>
                    </tr>
                    <tr>
                      <td>Usuario Anula</td>
                      <td id="UsuAnula"></td>
                      <td>Fecha Aprueba</td>
                      <td id="FhAnula"></td>
                    </tr>
                    <tr>
                      <td>Usuario Mod. Soporte</td>
                      <td id="UsuModSop"></td>
                      <td>Fecha Mod. Soporte</td>
                      <td id="FhUsuModSop"></td>
                    </tr>
                    <tr id="filaInconsistencia">
                      <td>Usuario Crea Inconsistencia</td>
                      <td id="UsuInconsistencia"></td>
                      <td>Fecha Crea Inconsistencia</td>
                      <td id="FhInconsistencia"></td>
                    </tr>
                    <tr id="filaInconsistencia2">
                      <td>Comentario</td>
                      <td colspan="3" id="comenInconsistencia" style="color: #ef0606; font-weight: 700;"></td>
                    </tr>
                  </tbody>
                </table>
                <div class="d-flex justify-content-end p-2">
                  <button class="btn btn-outline-success btn-sm d-none" title="Click aquí para indicar que la inconsistencia ha siso corregida!!!" id="btnOk">
                    <i class="fa-solid fa-circle-check"></i>
                    Inconsistencia Check
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="card mb-3">
              <div class="card-header"> <i class="fa-solid fa-boxes-stacked"></i> Datos de materiales </div>
              <div id="dvPanelMateriales"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" id="FootAutorizacion" style="display: none;">
        <div class="dropdown">
          <button class="btn btn-sm btn-success dropdown-toggle" type="button" id="dropdownMenuButton1"
                            data-bs-toggle="dropdown" aria-expanded="false"> <i class="fa-solid fa-square-check"></i> Autorizar </button>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            <li><a class="dropdown-item" id="btnAutorizaNota" style="cursor: pointer">Nota Crédito</a> </li>
            <li><a class="dropdown-item" id="btnAutorizaPed" style="cursor: pointer">Dcto Pedido</a> </li>
            <li><a class="dropdown-item d-none" id="btnInconsistencia" style="cursor: pointer">Crear Inconsistencia</a> </li>
          </ul>
        </div>
        <button type="button" class="btn btn-sm btn-danger" id="btnRechazar"><i
                            class="fa-solid fa-circle-xmark"></i> Rechazar </button>
      </div>
    </div>
  </div>
</div>
</div>
<div id="ModalPDF" class="modal fade bd-example-modal-xl" role="dialog">
  <div class="modal-dialog modal-xl"> 
    <!--   <div class="modal fade" id="ModalPDF" tabindex="-1" aria-labelledby="ModalPDFLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">VISUALIZAR DOCUMENTO</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="height: 400px;" id="ContenidoPDF"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalInconsistencia" class="modal fade bd-example-modal-xl" role="dialog">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">COMENTARIO INCONSISTENCIA</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <textarea id="comentarioInconsistencia" class="form-control shadow-sm" style="background-color: #FFF6D7; font-size: 13px;" placeholder="Deje aquí la inconsistencia encontrada en la solicitud"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-primary btn-sm" id="btnGuardarInconsistencia">Guardar</button>
        <button type="button" class="btn btn-sm btn-outline-danger btn-sm" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalListarProductosSeleccionados" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-scrollable"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">PRODUCTOS SELECCIONADOS</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="ContenidoProductosSeleccionados"> </div>
      <div class="modal-footer">
        <div class="row">
          <div class="col-8 text-left" id="TotalListaProductos"></div>
          <div class="col-4">
            <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="ModalNotas" tabindex="-1" aria-labelledby="ModalNotasLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content"> 
      
      <!-- HEADER -->
      <div class="modal-header">
        <h5 class="modal-title" id="ModalNotasLabel">ADMINISTRACIÓN DE NOTAS</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" id="">
        <div class="row">
          <div id="dvcol1" class="col-md-6">
            <div class="card border-info mb-3" id="PanelCliente">
              <div class="card-header"> <i class="fa-solid fa-file-pen"></i> Creación de notas </div>
              <table class="table table-sm" width="100%">
                <thead>
                  <tr>
                    <th colspan="2">DATOS DE CLIENTE</th>
                  </tr>
                </thead>
                <tr>
                  <td>Seleccionar Descuento</td>
                  <td><div class="form-check">
                      <input class="form-check-input" type="radio" name="flexRadio"
                                                    id="Radio1" value="0">
                      <label class="form-check-label" for="Radio1"> Descuento Solicitado </label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="flexRadio"
                                                    id="Radio2" value="1">
                      <label class="form-check-label" for="Radio2"> Descuento Facturado </label>
                    </div></td>
                </tr>
                <tr>
                  <td>Valor Nota</td>
                  <td><input type="text" id="txtValorNota" class="form-control form-control-sm"
                                                readonly disabled></td>
                </tr>
                <tr>
                  <td>Numero documento</td>
                  <td><input type="text" id="txtNumDoc" class="form-control form-control-sm"
                                                readonly disabled></td>
                </tr>
                <tr>
                  <td>Fecha Documento</td>
                  <td><input type="text" id="fhDocumento"
                                                class="form-control form-control-sm input-notas" readonly></td>
                </tr>
                <tr>
                  <td>Fecha Contabilización</td>
                  <td><input type="text" id="fhContabilizacion"
                                                class="form-control form-control-sm input-notas" readonly></td>
                </tr>
                <tr>
                  <td>Cuenta Mayor</td>
                  <td><input type="text" id="txtCuentaMayor"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Centro Costo</td>
                  <td><input type="text" id="txtCentroCosto"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Centro Beneficio</td>
                  <td><input type="text" id="txtCentroBeneficio"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Texto 1</td>
                  <td><input type="text" id="txtTexto1"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Texto 2</td>
                  <td><input type="text" id="txtTexto2"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
              </table>
            </div>
          </div>
          <div class="col-md-6">
              <div class="card border-info mb-3" id="PanelProveedor">
              <div class="card-header"><span class="fa-solid fa-file-pen" aria-hidden="true"></span> Creación de notas proveedor</div>
              <table class="table table-sm" width="100%">
                <thead>
                  <tr>
                    <th colspan="2">DATOS DE PROVEEDOR</th>
                  </tr>
                </thead>
                <tr>
                  <td>Numero documento</td>
                  <td><input type="text" id="txtNumDocProv" class="form-control form-control-sm"
                                                readonly disabled></td>
                </tr>
                <tr>
                  <td>Cuenta Mayor</td>
                  <td><input type="text" id="txtCuentaMayorProv"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Proveedor</td>
                  <td><input type="text" id="txtCodigoProv"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Fecha Pago</td>
                  <td><input type="text" id="fhPagoProv"
                                                class="form-control form-control-sm input-notas" readonly></td>
                </tr>
                <tr>
                  <td>Centro Costo</td>
                  <td><input type="text" id="txtCentroCostoProv"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Centro Beneficio</td>
                  <td><input type="text" id="txtCentroBeneficioProv"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Texto 1</td>
                  <td><input type="text" id="txtTexto1Prov"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
                <tr>
                  <td>Texto 2</td>
                  <td><input type="text" id="txtTexto2Prov"
                                                class="form-control form-control-sm input-notas"></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <div class="col-md-4"> </div>
        <div class="col-md-4">
          <label class="form-label" for="SlcTipoAplicacion">Tipo de aplicación</label>    
          <select id="SlcTipoAplicacion" class="form-select form-select-sm" style="display: none;">
            <option value="0">Sin Fondo - Proveedor</option>
            <option value="1">Con Fondo</option>
          </select>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-success" id="btnGuardarNota"> <i
                                class="fa-solid fa-floppy-disk"></i> Guardar </button>
          <button type="button" class="btn btn-sm btn-primary" id="btnAprobarNota"> <i
                                class="fa-solid fa-check-to-slot"></i> Aprobar </button>
          <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal"> <i
                                class="fa-solid fa-xmark"></i> Cerrar </button>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="ModalImagen" tabindex="-1" aria-labelledby="ModalImagenLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg"> 
      
      <!-- HEADER -->
      <div class="modal-header">
        <h5 class="modal-title" id="ModalImagenLabel"> <i class="fas fa-image me-2"></i> Imagen de soporte </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" id="ContenidoImagen" align="center"></div>
      <div class="modal-footer">
        <div class="input-group">
          <div class="row">
            <div class="col-md-9">
              <input type="file" class="form-control form-control-sm" id="txtImgSoporteAdicional">
            </div>
            <div class="col-md-3">
              <button type="button" class="btn btn-sm btn-danger" aria-label="Left Align"
                                    onClick="UpdImg()"> <span class="glyphicon glyphicon-paperclip"
                                        aria-hidden="true"></span> Actualizar </button>
            </div>
          </div>
        </div>
        <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="ModalInfo" tabindex="-1" aria-labelledby="ModalInfoLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content shadow"> 
      
      <!-- HEADER -->
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="ModalInfoLabel"> <i class="fas fa-circle-info me-2"></i> Información de Tipos y Estados </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      
      <!-- BODY -->
      <div class="modal-body"> 
        
        <!-- Panel Estados -->
        <div class="card mb-3">
          <div class="card-header">
            <h6 class=""><i class="fas fa-clipboard-check me-2"></i>Estado de la solicitud</h6>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle text-sm">
              <tbody>
                <tr>
                  <td class="text-center"><div class="circle status-s">S</div></td>
                  <td><strong>Solicitado</strong></td>
                  <td>Es el estado inicial de la solicitud, tan pronto es montada al sistema</td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle status-a">A</div></td>
                  <td><strong>Autorizado</strong></td>
                  <td>El departamento asignado acepta las condiciones del negocio</td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle status-g">G</div></td>
                  <td><strong>Gestionado</strong></td>
                  <td>Cuando el solicitante adjunta las facturas y da paso a la gestión de la nota </td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle status-d">D</div></td>
                  <td><strong>Diligenciado</strong></td>
                  <td>A la espera de la aprobación y contabilización de la nota</td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle status-c">C</div></td>
                  <td><strong>Contabilizado</strong></td>
                  <td>Finaliza todo el flujo del proceso con la contabilización de la nota en SAP </td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle status-r">R</div></td>
                  <td><strong>Rechazado</strong></td>
                  <td>El departamento asignado no acepta las condiciones del negocio</td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle status-i">I</div></td>
                  <td><strong>Inconsistente</strong></td>
                  <td>El gestor considera que hay algún detalle inadecuado en la solicitud</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- Panel Tipos -->
        <div class="card mb-3">
          <div class="card-header">
            <h6 class=""><i class="fas fa-tags me-2"></i>Tipos de negocio</h6>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle text-sm">
              <tbody>
                <tr>
                  <td class="text-center"><div class="circle tipo-s">?</div></td>
                  <td><strong>Sin Asignar</strong></td>
                  <td>Tipo de solicitud sin asignación por parte del responsable</td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle tipo-n">N</div></td>
                  <td><strong>Nota</strong></td>
                  <td>Solicitud autorizada con descuento sobre nota</td>
                </tr>
                <tr>
                  <td class="text-center"><div class="circle tipo-p">P</div></td>
                  <td><strong>Pedido</strong></td>
                  <td>Solicitud autorizada por descuentos sobre pedidos. En este caso, aquí
                    finaliza el proceso</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      
      <!-- FOOTER -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"> <i
                            class="fas fa-times me-1"></i> Cerrar </button>
      </div>
    </div>
  </div>
</div>
<div id="ModalInfoFacturas" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="tituloInfoFacturas"
        aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg rounded-3">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloInfoFacturas"> <i class="fas fa-receipt me-2"></i> Consulta de
          descuentos en facturas </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="txtConsultaFactura" class="form-label fw-bold"> <i
                                class="fa-solid fa-building me-2"></i>Factura </label>
          <input type="text" class="form-control form-control-lg" id="txtConsultaFactura"
                            placeholder="Digite el número de factura y presione Enter">
        </div>
        <div id="ResultFacturaDescuentos" class="mt-4"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-info" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL PARA VER SOPORTE NOTAS ANULADAS -->
<div class="modal fade" id="ModalImagen2" tabindex="-1" aria-labelledby="ModalImagenLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg"> 
      
      <!-- HEADER -->
      <div class="modal-header">
        <h5 class="modal-title" id="ModalImagenLabel"> <i class="fas fa-image me-2"></i> Imagen de soporte </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      
      <!-- BODY -->
      <div class="modal-body text-center">
        <div id="ContenidoImagen2" class="d-flex justify-content-center align-items-center flex-wrap"> 
          <!-- Aquí se insertará la imagen dinámicamente --> 
        </div>
      </div>
      
      <!-- FOOTER -->
      <div class="modal-footer bg-light">
        <div class="container-fluid px-0">
          <div class="row g-3 align-items-center"> </div>
          <div class="row mt-3">
            <div class="col text-end">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="fas fa-times me-1"></i> Cerrar </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- FIN MODAL PARA VER SOPORTE NOTAS ANULADAS --> 
<!-----------------------------------> 
<!-- <div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div> -->
<div id="Bloquear" style="display:none;"></div>
<div id="loaderNota" class="" style="display: none;"></div>
</body>
</html>