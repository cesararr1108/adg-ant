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
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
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
<script type="text/javascript" src="../controllers/FacturacionElectronica.js?<?php  echo(rand()); ?>"></script>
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
      <td>Token Empresa:</td>
      <td><input type="text" class="form-control form-control-sm" id="tokenEmpresa" name="tokenEmpresa" readonly disabled></td>
      <td>Token Password: </td>
      <td><input type="text" class="form-control form-control-sm" id="tokenPassword" name="tokenPassword" readonly disabled></td>
    </tr>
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
    <td>Fecha </td>
    <td><input type="date" id="fhIni" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm" <?php echo ( $org != "1000" ) ? 'max="2026-07-06"' : ''; ?>></td>
    <td>Estado </td>
    <td><select id="estado" name="estado" class="form-control form-control-sm" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
        <option value="0">TODOS</option>
        <option value="200">EXITOSO</option>
        <option value="300" selected>NO ENVIADO</option>
      </select></td>
    <!--<td>Fecha Final</td>
    <td><input type="date" id="fhFin" class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm"></td>--> 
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
    <td colspan="4"><button class="btn btn-info btn-sm" type="button" onClick="EnviarTodo()" id="btnEnviarTodo"> <span class="glyphicon glyphicon-send" aria-hidden="true"></span> Enviar Todo </button>
      <button class="btn btn-warning btn-sm" type="button" onClick="RefrescarTodo()" id="btnRefrescarTodo"> <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Refrescar Todos </button>
      <button class="btn btn-success btn-sm" type="button" onClick="Consultar()"> <span class="glyphicon glyphicon-search" aria-hidden="true"></span> Consultar </button></td>
  </tr>
  </tbody>
  
</table>
<div id="cont_general" style="padding:3px ; margin:3px;">
  <div id="Result" style="overflow:scroll;  height:800px;"></div>
  <hr>
</div>
<div id="ModalInfo" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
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
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">DETALLE DE FACTURA</h4>
      </div>
      <div class="modal-body pre-scrollable" id="ModalContenidoDetalleFactura"> </div>
      <div class="modal-footer">
        <div class="row-">
          <div class="col-xs-3">
            <input type="date" id="fhFact"  class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
          </div>
          <div class="col-xs-3">
            <input type="text" id="NumFact"  class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm" readonly>
          </div>
          <div class="col-xs-3">
            <input type="text" id="tipoFact"  class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm" readonly>
          </div>
          <div class="col-xs-3">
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