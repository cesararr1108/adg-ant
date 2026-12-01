<?php
/*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Gestion de descuentos WEB</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/GestionDescuentos.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<div class="panel with-nav-tabs panel-info">
<div class="panel-heading">
  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#descuentos"  id="a_descuentos">Producto</a></li>
    <li class=""><a data-toggle="tab" href="#descuentos_plano"  id="b_descuentos">Plano</a></li>
    <li class=""><a data-toggle="tab" href="#listar_descuentos" id="c_descuentos">Listar</a></li>
    <li class=""><a data-toggle="tab" href="#auditoria" id="c_auditoria"><i class="fa fa-search"></i>&nbsp; Auditoria</a></li>
    <!--<li class=""><a data-toggle="tab" href="#descuentos_grupo" id="c_descuentos">Grupo</a></li>
            <li class=""><a data-toggle="tab" href="#descuentos_feria" id="d_descuentos">Teleferias</a></li>-->
  </ul>
</div>
<div class="tab-content"> <br>
  <div id="descuentos" class="tab-pane fade in active">
    <div class="panel panel-info">
    <div class="panel-heading"><i class="fa-solid fa-table"></i>&nbsp;INFORMACION GENERAL</div>
    <table width="100%" class="form" align="center">
      <tbody>
        <tr>
          <td>TIPO DE DESCUENTO</td>
          <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-piggy-bank" style="width: 30px;"></i></span>
              <select class="form-control blog" id="SlcTpDes">
                <option value="PR">PRECIO</option>
                <option value="CO">COSTO</option>
              </select>
            </div></td>
        </tr>
        <tr>
          <td>CLASE DE PEDIDO</td>
          <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-check-double" style="width: 30px;"></i></span>
              <select class="form-control blog" id="SlcClasePed">
                <option value="*" selected>TODOS</option>
                <option value="ZPWA">ZPWA - ADMINISTRADOR</option>
                <option value="ZPWV">ZPWV - VENDEDOR</option>
                <option value="ZPWL">ZPWL - TELEVENDEDOR</option>
                <option value="ZPWP">ZPWP - PROVEEDOR</option>
                <option value="ZPWT">ZPWT - TRANSFERENCISTA</option>
                <option value="ZPWC">ZPWC - CLIENTE</option>
                <option value="ZPIC">ZPIC - INTEGRACION COMERCIAL</option>
                <option value="ZLAF">ZLAF - LINEA AMIGA FARMACEUTICA</option>
              </select>
            </div></td>
        </tr>
        <tr>
          <td>OFICINA</td>
          <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-building" style="width: 30px;"></i></span>
              <select id="SlcOficina" class="form-control" aria-describedby="basic-addon1">
              </select>
            </div></td>
        </tr>
        <tr>
          <td>LISTA</td>
          <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-list-ol" style="width: 30px;"></i></span>
              <select class="form-control blog" id="SlcLista">
              </select>
            </div></td>
        </tr>
        <tr>
          <td>FECHA INICIAL</td>
          <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-calendar-days" style="width: 30px;"></i></span>
              <input   type="text" class="form-control" id="fecha_ini" readonly />
            </div></td>
        </tr>
        <tr>
          <td>FECHA FINAL</td>
          <td><div class="input-group">
            <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-calendar-days" style="width: 30px;"></i></span>
            <input   type="text" class="form-control" id="fecha_fin" readonly /></td>
      </div>
      
      </tr>
      
      <tr>
        <td>DESCUENTO</td>
        <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-percent" style="width: 30px;"></i></span>
            <input   type="number" class="form-control" id="descuento" autocomplete="off"/>
          </div></td>
      </tr>
      <tr>
        <td>CODIGO MATERIAL</td>
        <td><span id="txtProductosArray"></span>
          <div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-brands fa-product-hunt" style="width: 30px;"></i></span>
            <input type="text" class="form-control" id="codigo" autocomplete="off"/>
            <span class="input-group-addon alert-warning" title="Selección múltiple" id="btn-sel-multiple"> <i class="fa-solid fa-arrow-up-right-from-square"></i> </span> </div></td>
      </tr>
      <tr>
        <td>CLIENTE</td>
        <td><div class="row">
            <div class="col-md-6">
              <div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-magnifying-glass" style="width: 30px;"></i></span>
                <input type="text" class="form-control" id="txtCliente" autocomplete="off"/>
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group"> <span class="input-group-addon" id="basic-addon1" ><i class="fa-solid fa-person" style="width: 30px;"></i></span>
                <input type="text" class="form-control" id="txtCodigoSap" autocomplete="off" readonly/>
              </div>
            </div>
          </div></td>
      </tr>
      <tr>
        <td>GRUPO CLIENTE</td>
        <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-people-group" style="width: 30px;"></i></span>
            <select class="form-control blog" id="SlcGrupoCliente">
            </select>
          </div></td>
      </tr>
      <tr>
        <td colspan="2"><button type="button" class="btn btn-info" onClick="GuardarDescuento();"> <i class="fa-regular fa-floppy-disk"></i>&nbsp;Guardar </button>
          <button type="button" class="btn btn-default" onClick="Limpiar();"> <i class="fa-regular fa-file"></i>&nbsp;Limpiar </button></td>
      </tr>
      </tbody>
      
    </table>
  </div>
</div>
<div id="descuentos_plano" class="tab-pane fade in">
  <table class="form" width="100%">
    <tbody>
      <tr>
        <td colspan="5"><h5><i class="fa-solid fa-circle-info"></i>&nbsp;<b>[ CODIGO ][ DESC ][ FECHA INICIAL DD-MM-AAAA ][ FECHA FINAL DD-MM-AAAA ][ CLASE ][ LISTA ][ OFICINA ][ CODIGO SAP ][ GRUPO ]</b></h5></td>
      </tr>
      <tr>
        <td>Tipo de descuento</td>
        <td><select class="form-control blog" id="SlcTpDesPlano">
            <option value="PR">PRECIO</option>
            <option value="CO">COSTO</option>
          </select></td>
        <td>Csv</td>
        <td><input  type="file" class="form-control" id="csv" ></td>
        <td><button type="button" class="btn btn-success"  onClick="SubirDescuentosCSV();"> <i class="fa-solid fa-arrow-up-from-bracket"></i>&nbsp;Subir </button>
          <button type="button" class="btn btn-default"  onClick="LimpiarDescuentosCSV();"> <i class="fa-regular fa-file"></i>&nbsp;Limpiar </button></td>
      </tr>
    </tbody>
  </table>
  <div id="tabla_csv"></div>
</div>
<div id="listar_descuentos" class="tab-pane fade in">
<table class="form" width="100%">
  <thead>
  <th colspan="9"></th>
    </thead>
  <tbody>
    <tr>
      <td>Filtro</td>
      <td><div class="input-group">
        <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-magnifying-glass" style="width: 30px;"></i></span>
        <input type="text" class="form-control" id="txtFiltro" autocomplete="off"/></td>
  </div>
  
  </td>
  
  <td>Oficina</td>
    <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-building" style="width: 30px;"></i></span>
        <select class="form-control blog" id="SlcOficinaLista">
        </select>
      </div></td>
    <td>Fecha Inicial</td>
    <td><div class="input-group">
      <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-calendar-days" style="width: 30px;"></i></span>
      <input type="text" class="form-control" id="fecha_ini_lista" readonly /></td>
  </div>
  
  <td>Fecha Final</td>
    <td><div class="input-group"> <span class="input-group-addon" id="basic-addon1"><i class="fa-solid fa-calendar-days" style="width: 30px;"></i></span>
        <input type="text" class="form-control" id="fecha_fin_lista" readonly />
      </div></td>
    <td><button type="button" class="btn btn-success"  onClick="ConsultarDescuentos();"><i class="fa-solid fa-floppy-disk"></i> Consultar</button>
      <button type="button" class="btn btn-danger"  onClick="EliminarSeleccionados();"><i class="fa-solid fa-trash"></i> Eliminar</button></td>
  </tr>
  </tbody>
  
  <tfoot>
  <th colspan="9"></th>
    </tfoot>
</table>
<div id="result_descuentos"></div>
</div>
<div id="auditoria" class="tab-pane fade in"> <br>
  <table class="table table-sm">
    <thead>
      <tr>
        <td>Oficina</td>
        <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-building" style="width: 30px;"></i></span>
            <select class="form-control" id="audi_oficinas">
            </select>
          </div></td>
      </tr>
      <tr>
        <td>Fecha inicial</td>
        <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-calendar-days" style="width: 30px;"></i></span>
            <input type="text" class="form-control" id="audi_fecha_inicial" readonly>
          </div></td>
      </tr>
      <tr>
        <td>Fecha final</td>
        <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-calendar-days" style="width: 30px;"></i></span>
            <input type="text" class="form-control" id="audi_fecha_final" readonly>
          </div></td>
      </tr>
      <tr>
        <td>Cliente</td>
        <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-magnifying-glass" style="width: 30px;"></i></span>
            <input type="text" class="form-control" id="audi_cliente">
          </div></td>
      </tr>
      <tr>
        <td>Material</td>
        <td><div class="input-group"> <span class="input-group-addon"><i class="fa-brands fa-product-hunt" style="width: 30px;"></i></span>
            <input type="text" class="form-control" id="audi_material">
          </div></td>
      </tr>
      <tr>
        <td>Clase pedido</td>
        <td><div class="input-group"> <span class="input-group-addon"><i class="fa-solid fa-check-double" style="width: 30px;"></i></span> 
            <!-- <input type="text" class="form-control" id="audi_calse_dto" value="" >-->
            <select id="audi_clase_dto" class="form-control">
              <option value="*" selected>TODOS</option>
              <option value="ZPWA">ZPWA - ADMINISTRADOR</option>
              <option value="ZPWV">ZPWV - VENDEDOR</option>
              <option value="ZPWL">ZPWL - TELEVENDEDOR</option>
              <option value="ZPWP">ZPWP - PROVEEDOR</option>
              <option value="ZPWT">ZPWT - TRANSFERENCISTA</option>
              <option value="ZPWC">ZPWC - CLIENTE</option>
              <option value="ZPIC">ZPIC - INTEGRACION COMERCIAL</option>
              <option value="ZLAF">ZLAF - LINEA AMIGA FARMACEUTICA</option>
            </select>
          </div></td>
      </tr>
      <tr>
        <td colspan="2"><button class="btn btn-info" id="consultar_historial"><i class="fa fa-search m-1"></i>&nbsp;Consultar</button></td>
      </tr>
    </thead>
  </table>
  <br>
  <div class="card">
    <input type="hidden" readonly id="audi_codigo_sap_cliente">
    <input type="hidden" readonly id="audi_codigo_material">
    <div id="result_auditoria"></div>
  </div>
</div>
</div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div css="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
<div id="modalMultiple" class="modal fade bd-example-modal-lg" role="dialog" data-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Selección Múltiple</h4>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> Solo se tendran en cuenta los códigos de materiales válidos y los porcentajes de descuentos enteros </div>
        <table id="dataTable" width="100%" class="table">
          <thead>
            <tr>
              <th>CÓDIGO</th>
              <th>%DESCUENTO</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <div class="btn-group">
          <button class="btn btn-default" id="btn-paste" title="Pegar de portapapeles"><i class="fa-regular fa-paste"></i></button>
          <button class="btn btn-default" id="btn-tomar" title="Tomar datos"><i class="fa-solid fa-share-from-square"></i></button>
          <button class="btn btn-default" id="btn-clean" title="Limpiar"><i class="fa-regular fa-file"></i></button>
          <button class="btn btn-danger"  id="btn-close" title="Cerrar"><i class="fa-regular fa-circle-xmark"></i></button>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>