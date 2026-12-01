<?php
include( '../models/funciones.php' );
include( '../lib/librerias_cabecera.php' );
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
<title>Comisiones en Ventas V.01</title>
<link rel="stylesheet" href="../resources/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="../resources/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
<link rel="stylesheet" href="../resources/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<link rel="stylesheet" href="../resources/plugins/adminlte.min.css">
<link rel="stylesheet" href="../resources/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="../resources/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
<link rel="stylesheet" href="../resources/plugins/daterangepicker/daterangepicker.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="../resources/plugins/DataTables/datatables.min.css"/>
<script type="text/javascript" src="../controllers/ComisionesVentas.js?<?php  echo(rand()); ?>"></script>
<style>
html {
    font-size: 0.9em
}
.datos tbody {
}
</style>
</head>
<body>
<input type="hidden" id="TxtOrg"    value="<?php if(!empty($_SESSION["ses_NumOrg"])) { echo $_SESSION["ses_NumOrg"];} ?>" readonly/>
<input type="hidden" id="TxtIdu"    value="<?php if(!empty($_SESSION["ses_Id"]))     { echo $_SESSION["ses_Id"];    } ?>" readonly>
<input type="hidden" id="TxtIdDpto" value="<?php if(!empty($_SESSION["ses_DepId"]))  { echo $_SESSION["ses_DepId"]; } ?>" readonly/>
<input type="hidden" id="TxtRol"    value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];}?>" readonly/>
<table width="100%" border="0" class="form" align="center">
  <thead>
    <tr>
      <th colspan="7">COMISIONES EN VENTAS V.01</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>MES</td>
      <td><select id="meses" class="form-control">
        </select></td>
    </tr>
    <tr>
      <td>AÑO</td>
      <td><select id="ano" class="form-control">
        </select></td>
    </tr>
    <tr>
      <td>OFICINA</td>
      <td><select class="form-control" id="oficina">
        </select></td>
    </tr>
    <tr>
      <td colspan="2"><div class="btn-group" role="group" aria-label="...">
          <div class="btn-group" role="group">
            <button id="" type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Consultas </button>
            <ul class="dropdown-menu">
              <li><a href="#" id="btn_consultar_mes" onClick="Consultar();">Mes</a></li>
              <li><a href="#" id="btn_consultar_mes_ven" onClick="ConsultarRutas(1);">Informe Visitas vendedor</a></li>
              <li><a href="#" id="btn_consultar_mes_tel" onClick="ConsultarRutas(2);">Informe llamadas televendedor</a></li>
            </ul>
          </div>
          <div class="btn-group" role="group">
            <button id="btn_presupuesto" type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Comisiones </button>
            <ul class="dropdown-menu">
              <li><a href="#" id="btn_subir">Subir</a></li>
              <li><a href="#" id="btn_consultar_detalle" onClick="CumplimientoVentasTotal(event);">Descargar detalle periodo</a></li>
            </ul>
          </div>
          <button class="btn btn-default" id="btn_limpiar" onClick="Limpiar();">Limpiar</button>
        </div></td>
    </tr>
    <tr>
      <td colspan="2">
    <tr>
      <td colspan="2"><h3 id="titulo_reporte" style="text-align: center"></h3>
        <br>
        <div class="row" id="">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box"> <span class="info-box-icon bg-dark elevation-1">T</span>
              <div class="info-box-content"> <span class="info-box-text">Total programaciones realizadas</span>
                <h4><span class="info-box-number" id="legend_total_programadas"></span></h4>
                <span class="info-box-text my-1 " id="span_legend_total_programadas"></span> </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box"> <span class="info-box-icon bg-danger elevation-1">P</span>
              <div class="info-box-content"> <span class="info-box-text">Total programaciones sin gestión</span>
                <h4><span class="info-box-number" id="legend_total_p"></span></h4>
                <span class="info-box-text my-1 " id="span_legend_total_p"></span> </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box"> <span class="info-box-icon bg-warning elevation-1">V</span>
              <div class="info-box-content"> <span class="info-box-text">Total programaciones con <span id="tipo_programadas_select"> </span> sin contacto real </span>
                <h4><span class="info-box-number" id="legend_total_v"></span></h4>
                <span class="info-box-text my-1 " id="span_legend_total_v"></span> </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box"> <span class="info-box-icon bg-success elevation-1">C</span>
              <div class="info-box-content"> <span class="info-box-text">Programadas con contacto real</span>
                <h4><span class="info-box-number" id="legend_total_c"> </span></h4>
                <span class="info-box-text my-1" id="span_legend_total_c"></span> </div>
            </div>
          </div>
        </div></td>
    </tr>
    </td>
    
    </tr>
    
  </tbody>
</table>
<div id="Resultados" style="width: 2300px"></div>
<div id="ModalSubirComision" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">SUBIR COMISIONES DE VENTA</h4>
      </div>
      <div class="modal-body"> 
        <!-- Modal Cuerpo-->
        <div class="alert alert-warning" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only"></span><b>Información General</b></br>
          <b>1.)</b>En caso de subir varias veces el archivo correspondiente al mismo mes se sobrescribe la información</br>
          <b>2.)</b>Los valores deben ir sin formato es decir sin simbolos, puntos o comas.</br>
          <b>3.)</b>El archivo a importar es CSV delimitado por comas, sin encabezados.</br>
        </div>
        <table width="100%" class="form">
          <tr>
            <td>CSV [Codigo SAP,Valor Comision, Valor Novedades]</td>
            <td><input type="file" id="fileComision" name="fileComision" class="form-control" readonly></td>
          </tr>
        </table>
        <div id="ResultImport"></div>
      </div>
      <div class="modal-footer"> <span id="totImportado"></span>
        <button class="btn btn-success" onClick="SubirComisiones();">Subir</button>
        <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>