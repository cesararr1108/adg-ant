<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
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
<title>Presupuesto</title>
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?1905557934"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/Solicitudes_web.js?<?php  echo(rand()); ?>"></script>
<style>
.estados_sol.orange {
    background-color: orange;
    color: white;
    padding: 5px;
    border-radius: 5px;
    text-align: center;
}
.estados_sol.green {
    background-color: green;
    color: white;
    padding: 5px;
    border-radius: 5px;
    text-align: center;
}
</style>
</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0206 - SOLICITUDES WEB</div>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) { echo $_SESSION["ses_NumOrg"];}  ?>"  readonly />
<input type="hidden" id="TxtRolId"     value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];} ?>" readonly />
<input type="hidden" id="TxtIdu"       value="<?php if(!empty($_SESSION["ses_Id"]))     { echo $_SESSION["ses_Id"];}      ?>" readonly />
<input type="hidden" id="TxtCodSap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"] ;} ?>" readonly />
<table class="form-new" width="100%	">
  <thead class="thead-light">
    <tr>
      <th colspan="3" class="text-center">SOLICITUDES DE CREACIÓN DE USUARIOS WEB</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Organización</td>
      <td><select class="form-control" id="Org">
          <option value="1000">CM</option>
          <option value="2000">ROMA</option>
          <option value="0" selected>TODOS</option>
        </select></td>
      <td rowspan="4"><div class="text-center"> <strong>LEYENDA</strong>
          <table class="form-new mt-2" width="100%">
            <tbody>
              <tr>
                <td>Pendiente</td>
                <td><div class="estados_sol orange">P</div></td>
              </tr>
              <tr>
                <td>Terminado</td>
                <td><div class="estados_sol green">E</div></td>
              </tr>
            </tbody>
          </table>
          <button class="btn btn-success mt-2" id="Consultar"><i class="fa-regular fa-paper-plane"></i>&nbsp;Consultar</button>
        </div></td>
    </tr>
    <tr>
      <td>Fecha Inicio</td>
      <td><input type="text" id="fecha_inicial" class="form-control" readonly></td>
    </tr>
    <tr>
      <td>Fecha Final</td>
      <td><input type="text" id="fecha_final" class="form-control" readonly></td>
    </tr>
    <tr>
      <td>Estado</td>
      <td><select class="form-control" id="estado">
          <option value="P">PENDIENTES</option>
          <option value="C">CANCELADAS</option>
          <option value="E">TERMINADAS</option>
          <option value="T" selected>TODOS</option>
        </select></td>
    </tr>
  </tbody>
</table>
<div id="resultados" style="border:1px solid #0000"></div>
<div id="Paginacion"></div>
<div id="ModalValidarEmail" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">El email digitado ya se encuentra registrado</h4>
      </div>
      <div class="modal-body" >
        <div id="result_valid_email"></div>
      </div>
    </div>
  </div>
</div>
<div id="ModalEmail" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">USUARIO Y CONTRASEÑA SOLICITADA</h4>
		  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="Contenido">
        <input type="hidden" id="id_reg"  readonly>
        <input type="hidden" id="id_fila" readonly>
        <input type="hidden" id="cop_sap" readonly>
        <input type="hidden" id="org_cli" readonly>
        <input type="hidden" id="ofc_cli" readonly>
        <input type="hidden" id="existe" value="0" readonly>
        <table  width="100%" class="form"  align="center">
          <thead>
            <tr>
              <th colspan="3">USUARIO Y CONTRASEÑA SOLICITADA</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>NIT</td>
              <td><span id="span_nit"></span></td>
            </tr>
            <tr>
              <td>CODIGO SAP</td>
              <td><span id="span_codigo_sap"></span></td>
            </tr>
            <tr>
              <td>DROGUERÍA</td>
              <td><span id="span_drogueria"></span></td>
            </tr>
            <tr style="display: none">
              <td>CÉDULA</td>
              <td><span id="span_cedula"></span></td>
            </tr>
            <tr>
              <td>NOMBRES</td>
              <td><span id="span_nombres"></span></td>
            </tr>
            <tr style="display: none">
              <td>APELLIDOS</td>
              <td><span id="span_apellidos"></span></td>
            </tr>
            <tr>
              <td>CORREO</td>
              <td><span id="span_email"></span></td>
            </tr>
            <tr>
              <td>CORREO VENDEDOR</td>
              <td><span id="span_email_ven"></span></td>
            </tr>
            <tr>
              <td>TELEFONO</td>
              <td><span id="span_celular"></span></td>
            </tr>
            <tr>
              <td>CONTACTO</td>
              <td><span id="span_contacto"></span></td>
            </tr>
            <tr>
              <td colspan="2"><h4 style="text-align:center" class="alert-danger">POR FAVOR INDIQUE USUARIO Y CONTRASEÑA</h4></td>
            </tr>
            <tr>
              <td>NOMBRES</td>
              <td><input  id="nombres_usuario" class="form-control" type="text" maxlength="30"  /></td>
            </tr>
            <tr>
              <td>APELLIDOS</td>
              <td><input  id="apellidos_usuario" class="form-control" type="text"  maxlength="30" /></td>
            </tr>
            <tr>
              <td>USUARIO</td>
              <td><input  id="usuario" class="form-control" type="text"/></td>
            </tr>
            <tr>
              <td>CONTRASEÑA</td>
              <td><input  id="clave" class="form-control" type="text"/></td>
            </tr>
            <tr>
              <td colspan="2"><button id="enviar"   class="btn btn-success">Enviar</button>
                <button id="cancelar" class="btn btn-danger">Cancelar</button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>