<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once '../../models/funciones.php';
conectar();


header( "Cache-Control: no-cache, must-revalidate" );
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" );
function tieneAccesoIndicadores($rol_id) {
    if (empty($rol_id)) {
        return false;
    }

    $query = "SELECT proceso_id FROM T_ROLES WHERE ID = " . intval($rol_id);
    $resultado = GenerarArray($query, ""); // Usando tu función

    // Si la consulta devuelve algo y el proceso_id no es nulo o 0, tiene acceso.
    if (!empty($resultado) && !empty($resultado[0]['proceso_id'])) {
        return true;
    }
    return false;
}

$rolUsuario = isset($_SESSION["ses_RolesId"]) ? $_SESSION["ses_RolesId"] : 0;
$puedeVerModulo = tieneAccesoIndicadores($rolUsuario);


?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<link type="text/css" rel="stylesheet" href="../../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?1905557934"></script> 
<script type="text/javascript" src="../../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../../resources/select2/js/i18n/es.js"></script> 
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../../controllers/calidad/Indicadores.js?<?php  echo(rand()); ?>"></script>
<title>Documentos Legales</title>
</head>
<input type="hidden" id="Rol" value="<?php echo isset($_SESSION['ses_RolesId']) ? htmlspecialchars($_SESSION['ses_RolesId']) : ''; ?>" readonly>
<body style="<?php echo $puedeVerModulo ? 'display:block;' : 'display:none;'; ?>">
    <?php if (!$puedeVerModulo) {
        // Si no tiene acceso, podemos matar la ejecución y mostrar un mensaje.
        die('<div class="alert alert-danger">No tienes permiso para acceder a este módulo.</div>');
} ?>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;11403 - INDICADORES DE PROCESOS</div>
<input type="hidden" id="org"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="oficina"     value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden" id="IdRol" value="<?php echo $_SESSION["ses_RolesId"]; ?>" readonly />
<input type="hidden" id="user" value="<?php echo  $_SESSION["ses_Login"]; ?>" readonly />
<input type="hidden" readonly id="CambioSrc" value="0" />
<input type="hidden" readonly id="TxtSrc" value="" />
<input type="hidden" readonly id="CambioSrc2" value="0" />
<input type="hidden" readonly id="TxtSrc2" value="" />
<input type="hidden" readonly id="IdInd" value="0" />
<div class="card-body"> 
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#Tab1" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-solid fa-list-ul"></i> Listado Indicadores</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link"  data-bs-toggle="tab" data-bs-target="#Tab2" type="button" role="tab" aria-controls="profile" aria-selected="false" id="BloqView" style="display: none;"><i class="fa-solid fa-plus"></i> Creación/Modificación</button>
    </li>
  </ul>
  <div class="tab-content pt-2" id="borderedTabContent">
    <div class="tab-pane fade show active" id="Tab1" role="tabpanel" aria-labelledby="home-tab"> <span>Seleccione Año</span>
      <select id="anios" class="form-select form-select-sm">
      </select>
      <div id="ListarIndicadores"></div>
    </div>
    <div class="tab-pane fade show " id="Tab2" role="tabpanel" aria-labelledby="home-tab">
      <div class="alert alert-danger" role="alert" id="alertar" style="display: none"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only">Error:</span> EL TIEMPO MAXIMO PARA SUBIR INDICADORES YA EXPIRO </div>
      <table width="100%" class="form-new" id="Form">
        <thead>
          <tr>
            <th colspan="2">INDICADORES</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td align="left">Oficina</td>
            <td colspan="4" align="left"><select id="SlcOficinaP" class="form-control"  style="width:100%">
              </select></td>
          </tr>
          <tr>
            <td align="left">Proceso</td>
            <td colspan="4" align="left"><select name="SlcTiproceso" class="form-control" id="SlcTiproceso">
              </select></td>
          </tr>
          <tr>
            <td>Fecha inicial</td>
            <td><input type="text" id="TxtP1" class="form-control" onKeyPress="return exclusion(event)"/></td>
          </tr>
          <tr>
            <td>Fecha Final</td>
            <td><input type="text" id="TxtP2" class="form-control" onKeyPress="return exclusion(event)"/></td>
          </tr>
          <tr>
            <td align="left">Indicador</td>
            <td colspan="4" align="left"><span id="des_archivo"></span>
              <input id="Farchivo" type="file" class="form-control"  /></td>
          </tr>
          <tr>
            <td align="left">Anexos I</td>
            <td colspan="4" align="left"><span id="des_archivo2"></span>
              <input id="Farchivo2" type="file" class="form-control"  /></td>
          </tr>
          <tr>
            <td align="left">Anexos II</td>
            <td colspan="4" align="left"><span id="des_archivo3"></span>
              <input id="Farchivo3" type="file" class="form-control"  /></td>
          </tr>
          <tr>
            <td colspan="5"><hr></td>
          </tr>
          <tr id="TrListUserRol" style="display:none">
            <td colspan="5"><span>Ultimos </span>
              <div id="ListUserRol" class="ListUser"></div></td>
          </tr>
          <tr>
            <td colspan="5"></td>
          </tr>
          <tr>
            <td colspan="5" align="center" valign="bottom"><?php
            if ( $_SESSION[ "ses_RolesId" ] == 1 || $_SESSION[ "ses_Login" ] == 'GPOVEA' ) {
              echo '<button class="btn btn-sm btn-outline-primary" id="btnNuevo" ><span>Nuevo</span></button>';
            }
            ?>
              <button class="btn btn-sm btn-outline-success" id="btnGuardar" ><span id="SpanButtonText">Guardar</span></button>
              <?php
              if ( $_SESSION[ "ses_RolesId" ] == 1 || $_SESSION[ "ses_Login" ] == 'GPOVEA' ) {
                echo '<button class="btn btn-sm btn-outline-danger" id="btnEliminar" ><span>Eliminar</span></button>';
              }
              ?>
              <button class="btn btn-sm btn-outline-info" id="btnBuscar" ><span>Buscar</span></button></td>
          </tr>
        </tbody>
      </table>
      <div id="DivBusqueda"  style="background-color:#ffffff;display:none" >
        <table class="form" cellpadding="2" cellspacing="0" border="1" align="center">
          <tbody>
            <tr>
              <th>Oficina</th>
              <td><select id="Slcoficina" class="form-control">
                </select></td>
            </tr>
            <tr>
              <th>Fecha Inicial</th>
              <td><input type="text" readonly id="fecha_ini" class="form-control"/></td>
            </tr>
            <tr>
              <th>Fecha Final</th>
              <td><input type="text" readonly id="fecha_fin" class="form-control"/></td>
            </tr>
            <tr>
              <td colspan="2"><button class="btn btn-success" id="BtnListar" >Buscar</button>
                <button class="btn btn-default" id="Atras" > <span class="glyphicon glyphicon-step-backward" aria-hidden="true"></span> Atras </button></td>
            </tr>
          </tbody>
        </table>
        <hr>
        <div id="Result"></div>
      </div>
    </div>
  </div>
</div>
</body>
</html>