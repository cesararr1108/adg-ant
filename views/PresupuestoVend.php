<?php
include( '../models/funciones.php' );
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
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
	<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
    <script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<title>Presupuesto por vendedor</title>
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../controllers/PresupuestoVend.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
html {
    font-size: 0.8rem
}
.nav-tabs-primary {
    padding : 5px 3px;
    background-color: #D9EDF7;
    color: #31708F;
    font-weight : bold;
    font-size : 14px;
    text-align: justify;
    min-width : 30px;
}
</style>
</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0108 - 	CONTROL DE PRESUPUESTO POR ZONA</div>
<input type="hidden" id="TxtOrg"     value="<?php if(!empty($_SESSION["ses_NumOrg"])){ echo $_SESSION["ses_NumOrg"];} ?>" readonly/>
<input type="hidden" id="TxtIdu"     value="<?php if(!empty($_SESSION["ses_Id"]))    { echo $_SESSION["ses_Id"];    } ?>" readonly>
<input type="hidden" id="TxtIdDpto"  value="<?php if(!empty($_SESSION["ses_DepId"])) { echo $_SESSION["ses_DepId"]; } ?>" readonly/>
<input type="hidden" id="TxtRol" value="<?php if(!empty($_SESSION["ses_RolesId"])) { echo $_SESSION["ses_RolesId"]; } ?>" readonly/>
<table width="100%" border="0" class="form" align="center">
  <thead>
    <tr>
      <th colspan="7">CONTROL DE PRESUPUESTO POR ZONA</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>OFICINA</td>
      <td><select class="form-control" id="oficina">
        </select></td>
    </tr>
    <tr>
      <td>LIDER COMERCIAL <br> <small class="text-danger">Deben de estar asociados en el 0129</small></td>
      <td><select class="form-control" id="lideres-comerciales">
        </select></td>
    </tr>
   <!-- <tr>
        <td>Grupo 1</td>
        <td>
          <select class="form-control " id="grupos1"></select>
        </td>
    </tr>
    <tr>
        <td>Grupo 2</td>
        <td>
          <select class="form-control " id="grupos2"></select>
        </td>
    </tr>-->
    <tr>
      <td>CONDICIÓN DE SELECCIÓN</td>
      <td><select id="SlcCond" class="form-control">
          <option value="1">Rango de fechas</option>
          <option value="2" selected>Mensual</option>
        </select></td>
    </tr>
    <tr>
      <td>AÑO</td>
      <td><select id="ano" class="form-control">
        </select></td>
    </tr>
    <tr>
      <td>PERIODO</td>
      <td><select id="meses" class="form-control">
        </select></td>
    </tr>
    <tr>
      <td>FECHA INICIAL</td>
      <td><input type="text" class="form-control" id="fhIni"></td>
    </tr>
    <tr>
      <td>FECHA FINAL</td>
      <td><input type="text" class="form-control" id="fhFin"></td>
    </tr>
    <tr>
      <td colspan="2"><div class="btn-group" role="group" aria-label="...">
          <div class="btn-group" role="group">
            <button id="" type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Consultas <span class="caret"></span> </button>
            <ul class="dropdown-menu">
              <li><a href="#" id="btn_consultar_mes">Mes</a></li>
              <li><a href="#" id="btn_consultar_anio">Año</a></li>
            </ul>
          </div>
          <div class="btn-group" role="group">
            <button id="btn_presupuesto" type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Presupuesto Ventas <span class="caret"></span> </button>
            <ul class="dropdown-menu">
              <li><a href="#" id="btn_subir">Subir</a></li>
              <li><a href="#" id="btn_consultar_detalle" onClick="CumplimientoVentasTotal();">Descargar detalle periodo</a></li>
              <li><a href="#" id="btn_modal_meta_volante">Modificar Meta Volante</a></li>
            </ul>
          </div>
          <div class="btn-group" role="group">
            <button id="btn_convenios" type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Presupuesto Cartera <span class="caret"></span> </button>
            <ul class="dropdown-menu">
              <li><a href="#" id="btn_convenios_subir">Subir Acuerdos</a></li>
              <li><a href="#" id="btn_convenios_autorizar">Autorizar Acuerdos</a></li>
              <li><a href="#" id="btn_consultar_detalle_cartera" onClick="DetalleCarteraAsigando();">Descargar detalle periodo</a></li>
            </ul>
          </div>
          <button class="btn btn-default" id="btn_limpiar">Limpiar</button>
          <button class="btn btn-success" id="btn_exportar"> <i class="fa fa-file-excel m-1" style="margin: 3px"></i>&nbsp;Excel</button>
        </div></td>
    </tr>
  </tbody>
</table>
<div class="alert alert-warning"><i class="fa-regular fa-bell fa-shake"></i>&nbsp;<B>IMPORTANTE!</B> El ingreso de presupuesto por zona esta activo hasta el dia 2 de cada mes.</div>
<div id="result"></div>
<div id="ModalMetaVolante" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">CONFIGURACION DE PORCENTAJES META VOLANTE</h4>
      </div>
      <div class="modal-body"> 
        <!-- Modal Cuerpo-->
        <table width="100%" border="0" class="form" align="center">
          <thead>
            <tr>
              <th colspan="7">PARTICIPACIÓN META VOLANTE</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>OFICINA</td>
              <td><select class="form-control" id="OficinaVolante">
                </select></td>
            </tr>
            <tr>
              <td>META 1 (1 al 7)</td>
              <td><div class="input-group">
                  <input type="text" class="form-control" id="txtpcj1" onKeyPress="return vnumeros(event)">
                  <span class="input-group-addon" id="basic-addon1">%</span> </div></td>
            </tr>
            <tr>
              <td>META 2 (8 al 14)</td>
              <td><div class="input-group">
                  <input type="text" class="form-control" id="txtpcj2" onKeyPress="return vnumeros(event)">
                  <span class="input-group-addon" id="basic-addon1">%</span> </div></td>
            </tr>
            <tr>
              <td>META 3 (15 al 21)</td>
              <td><div class="input-group">
                  <input type="text" class="form-control" id="txtpcj3" onKeyPress="return vnumeros(event)">
                  <span class="input-group-addon" id="basic-addon1">%</span> </div></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" onClick="GuardarParticipacionVolante()" id="btnGuardarParticipacion">Guardar</button>
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalAutorizarConvenios" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">AUTORIZACIÓN DE CONVENIOS DE CARTERA</h4>
      </div>
      <div class="modal-body"> 
        <!-- Modal Cuerpo-->
        <table width="100%" class="form">
          <tr>
            <td>OFICINA DE VENTAS</td>
            <td><select id="UpOfiConvenio" class="form-control">
              </select></td>
            <td><span class="glyphicon glyphicon-asterisk alert-success">Autorizados</span></br>
              <span class="glyphicon glyphicon-asterisk alert-danger">Sin Autorizar</span></td>
          </tr>
        </table>
        <div id="ResultConvenios"></div>
      </div>
      <div class="modal-footer"> <span id="totAutorizarConvenios"></span> <span id="totAutorizarPresupuesto"></span>
        <button class="btn btn-success" onClick="AutorizarConvenios('T');" id="btnAutorizarTodo">Autorizar Todo</button>
        <button class="btn btn-warning" onClick="AutorizarConvenios('M');" id="btnAutorizarMarcado">Autorizar Marcados</button>
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalSubirConvenios" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">SUBIR CONVENIOS DE CARTERA</h4>
      </div>
      <div class="modal-body"> 
        <!-- Modal Cuerpo-->
        <div class="alert alert-warning" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only"></span><b>Información General</b></br>
          <b>1.)</b>En caso de actualización de datos solo se tendrán en cuenta los convenios que aun no han sido autorizados</br>
          <b>2.)</b>Los registros señalados en rojo es porque <b>NO</b> estan dentro del presupuesto o no pertenece a esa organización.</br>
          <b>3.)</b>Solo se pueden modificar los convenios que no esten autorizados. </div>
        <table width="100%" class="form">
          <tr>
            <td>Año</td>
            <td><select id="UpAnoConvenio" class="form-control" disabled>
              </select></td>
          </tr>
          <tr>
            <td>Mes</td>
            <td><select id="UpMesConvenio" class="form-control" disabled>
              </select></td>
          </tr>
          <tr>
            <td>CSV [Codigo SAP,Valor]</td>
            <td><input type="file" id="fileConvenios" name="fileConvenios" class="form-control" readonly></td>
          </tr>
        </table>
        <div id="ResultImportConvenios"></div>
      </div>
      <div class="modal-footer"> <span id="totImportadoConvenios"></span>
        <button class="btn btn-success" onClick="SubirConvenios();">Subir</button>
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalSubirPresupuesto" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">SUBIR PRESUPUESTO DE VENTAS</h4>
      </div>
      <div class="modal-body"> 
        <!-- Modal Cuerpo-->
        <table width="100%" class="form">
          <tr>
            <td>Año</td>
            <td><select id="UpAno" class="form-control">
              </select></td>
          </tr>
          <tr>
            <td>Mes</td>
            <td><select id="UpMes" class="form-control">
              </select></td>
          </tr>
          <tr>
            <td>Oficina</td>
            <td><select id="UpOfi" class="form-control">
              </select></td>
          </tr>
          <tr>
            <td>CSV [zona,valor]</td>
            <td><input type="file" id="filename" name="filename" class="form-control" readonly></td>
          </tr>
        </table>
        <div id="ResultImport"></div>
      </div>
      <div class="modal-footer"> <span id="totImportado"></span>
        <button class="btn btn-success" data-dismiss="modal" onClick="SubirPresupuesto();">Subir</button>
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!---->
<div id="ModalDetallePresupuesto" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="TitleDetallePresupuesto"></h4>
      </div>
      <div class="modal-body" id="DetalleVentas"> </div>
      <div class="modal-footer"> <span id="totImportado"></span>
        <button class="btn btn-success" data-dismiss="modal" onClick="fnExcelReport('TablePresupuestoDetalle')">Descargar</button>
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!---->
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>