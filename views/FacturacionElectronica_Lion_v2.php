<?php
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
<title></title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../controllers/FacturacionElectronica_Lion_v2.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
[data-notify] {
    z-index: 9999 !important;
}
</style>
<style>
/* Compatibilidad BS3-BS5 */
.pre-scrollable { max-height: 340px; overflow-y: scroll; }
.modal-header { display: flex; align-items: center; justify-content: space-between; }
.modal-header .btn-close { order: 2; }
.modal-header .modal-title { order: 1; }
table.form td, table.form th { padding: 6px 8px; vertical-align: middle; }
table.form thead th { background: #0d6efd; color: #fff; text-align: center; padding: 10px; }
select.form-control { appearance: auto; -webkit-appearance: menulist; -moz-appearance: menulist; background-image: none; }
.btn-group.open .dropdown-menu { display: block; }
.caret { display: inline-block; width: 0; height: 0; vertical-align: middle; border-top: 4px solid; border-right: 4px solid transparent; border-left: 4px solid transparent; }
.dropdown-menu li { list-style: none; }
.dropdown-menu li a { display: block; padding: 6px 16px; cursor: pointer; text-decoration: none; color: #212529; }
.dropdown-menu li a:hover { background: #f8f9fa; }
.modal.in { display: block !important; opacity: 1 !important; }
.modal.fade.in .modal-dialog { transform: translate(0, 0); }
.modal-backdrop.in { opacity: 0.5; }
body.modal-open { overflow: hidden; }
.modal-footer .row { width: 100%; }
.modal-footer { flex-wrap: wrap; }
</style>
</head>
<body>
<input type="hidden" id="Rol"          value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<!-- <div id="data" style="width: 100%; height: 500px;"></div>-->
<table class="form" width="100%" id="filtros">
  <thead>
    <tr>
      <th colspan="4">FACTURACIÓN ELECTRÓNICA</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="display:none;">Token Empresa:</td>
      <td style="display:none;"><input type="text" class="form-control form-control-sm" id="tokenEmpresa" name="tokenEmpresa" readonly disabled></td>
      <td style="display:none;">Token Password: </td>
      <td style="display:none;"><input type="text" class="form-control form-control-sm" id="tokenPassword" name="tokenPassword" readonly disabled></td>
    </tr>
    <?php
/* =============================================================
   MODO HABILITACIÓN + TESTSETID — oculto en producción
   Para reactivar: quitar style="display:none" del <tr>
   ============================================================= */
?>
<tr style="display:none;">
  <td>Modo habilitación</td>
  <td>
    <label style="font-weight: normal; margin: 0;">
      <input type="checkbox" id="chkPruebas" /> Usar Set de Pruebas (TestSet)
    </label>
  </td>
  <td>TestSetId</td>
  <td><input type="text" class="form-control form-control-sm" id="txtTestSetId" placeholder="TestSetId UUID"></td>
</tr>
<tr>
  <td>Organización</td>
    <td><select id="Organizacion" name="Organizacion" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
        <?php
        $org = "";
        if ( !empty( $_SESSION[ "ses_NumOrg" ] ) ) {
          $org = $_SESSION[ "ses_NumOrg" ];
        }
        if ( $org == "1000" ) {
          echo '<option value="1000">Multidrogas</option>';
        } else {
          echo '<option value="2000">Roma</option>';
        }
        // Fecha mínima habilitada de consulta por organización
        $lk_fh_ini_min = ( $org == "1000" ) ? '2026-05-26' : '2026-07-07';
        ?>
      </select></td>
    <td>Tipo Documento</td>
    <td><select id="TipoDoc" name="TipoDoc" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
        <option value="RV">RV - FACTURAS</option>
        <option value="DA">DA - DEVOLUCIONES</option>
        <option value="NC">NC - NOTAS DE CREDITO</option>
        <option value="ND">ND - NOTAS DE DEBITO</option>
        <option value="DE">DE - DOCUMENTO DE SOPORTE</option>
      </select></td>
  </tr>
  <tr>
    <td>Fecha Inicio</td>
    <td><input type="date" id="fhIni" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm" min="<?php echo $lk_fh_ini_min; ?>"></td>
    <td>Fecha Fin</td>
    <td><input type="date" id="fhFin" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm"></td>
  </tr>
  <tr>
    <td>Estado </td>
    <td><select id="estado" name="estado" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
        <option value="0">TODOS</option>
        <option value="200">EXITOSO</option>
        <option value="300" selected>NO ENVIADO</option>
      </select></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td>Tipo documento</td>
    <td><select id="txt_TipoDoc" class="form-control form-control-sm">
        <?php
        $org = "";
        if ( !empty( $_SESSION[ "ses_NumOrg" ] ) ) {
          $org = $_SESSION[ "ses_NumOrg" ];
        }
        if ( $org == "1000" ) {
          echo '<option value="">TODOS</option>';
          echo '<option value="FA">FA</option>';
          echo '<option value="FE">FE</option>';
          echo '<option value="FI">FI</option>';
          echo '<option value="FO">FO</option>';
          echo '<option value="FU">FU</option>';
          echo '<option value="FC">FC</option>';
          echo '<option value="FS">FS</option>';
        } else {
          echo '<option value="">TODOS</option>';
          echo '<option value="FA">FA</option>';
          echo '<option value="LE">LE</option>';
          echo '<option value="FI">FI</option>';
          echo '<option value="FO">FO</option>';
          echo '<option value="FU">FU</option>';
          echo '<option value="CC">CC</option>';
          echo '<option value="CR">CR</option>';
        }
        ?>
      </select></td>
    <td>Folios Restantes</td>
    <td><input type="text" id="txtFolios" class="form-control form-control-sm" disabled readonly></td>
  </tr>
  <tr>
    <td colspan="4"><button class="btn btn-info btn-sm" type="button" onClick="EnviarTodo()" id="btnEnviarTodo"> <span class="bi bi-send" aria-hidden="true"></span> Enviar Todo </button>
      <button class="btn btn-warning btn-sm" type="button" onClick="RefrescarTodo()" id="btnRefrescarTodo"> <span class="bi bi-arrow-clockwise" aria-hidden="true"></span> Refrescar Todos </button>
      <button class="btn btn-success btn-sm" type="button" onClick="Consultar()"> <span class="bi bi-search" aria-hidden="true"></span> Consultar </button></td>
  </tr>
  </tbody>
  
</table>

<?php
/* =============================================================
   DEBUG LYONFE — oculto en producción
   Para reactivar: cambiar clase d-none por d-flex en div#lyonfe_debug_toggle
   ============================================================= */
?> 
<!-- Control de debug LyonFE -->
<div id="lyonfe_debug_toggle" class="d-flex align-items-center mb-2" style="padding: 8px 12px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 4px;">
  <label style="font-weight: normal; margin: 0; cursor: pointer;">
    <input type="checkbox" id="chkLyonDebug"> Activar modo debug LyonFE
  </label>
  <span id="lyonfe_debug_status" class="badge bg-secondary ms-2">Apagado</span>
</div>

<!-- Panel de detalles de debug LyonFE -->
<div id="lyonfe_debug_panel" class="card card-body bg-light mb-2" style="display:none;">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <strong><i class="bi bi-bug"></i> Detalles debug</strong>
  </div>
  <div class="row g-2">
    <div class="col-md-6">
      <label class="form-label small">Payload enviado (JSON)</label>
      <textarea id="lyonfe_debug_payload" class="form-control form-control-sm" rows="10" readonly></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label small">Respuesta recibida (JSON)</label>
      <textarea id="lyonfe_debug_response" class="form-control form-control-sm" rows="10" readonly></textarea>
    </div>
  </div>
  <div class="mt-2">
    <label class="form-label small">URL / Endpoint</label>
    <input type="text" id="lyonfe_debug_url" class="form-control form-control-sm" readonly>
  </div>
</div>

<div id="cont_general" style="padding:3px ; margin:3px;">
  <div id="Result" style="overflow:scroll;  height:800px;"></div>
  <hr>
</div>
<div id="ModalInfo" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
        <h4 class="modal-title">Información documento</h4>
      </div>
      <div class="modal-body pre-scrollable" id="ModalContenido"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!-------------------------------------------------------------------------------------------------------->
<div id="ModalDetalleFactura" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
        <h4 class="modal-title">DETALLE DE FACTURA</h4>
      </div>
      <div class="modal-body pre-scrollable" id="ModalContenidoDetalleFactura"> </div>
      <div class="modal-footer">
        <div class="row g-2 align-items-center">
          <div class="col-3">
            <input type="date" id="fhFact"  class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
          </div>
          <div class="col-3">
            <input type="hidden" id="NumFact" readonly>
          </div>
          <div class="col-3">
            <input type="hidden" id="tipoFact" readonly>
          </div>
          <div class="col-3">
            <?php
                $user = "";
                if ( !empty( $_SESSION[ "ses_Login" ] ) ) {
                  $user = $_SESSION[ "ses_Login" ];
                }
                if ( $user == 'VCUELLOV' || $user == 'ADMIN' || $user == 'CARROYO' || $user == 'LCANO'){
                    echo '<button type="button" class="btn btn-warning" onClick="ActualizarFecha()">Actualizar</button>';
                }
            ?>
            <!--  <button type="button" class="btn btn-warning" onClick="ActualizarFecha()">Actualizar</button>-->
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-------------------------------------------------------------------------------------------------------->
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>