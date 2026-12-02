<?php
session_start();
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Plan de crecimiento general</title>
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
<script type="text/javascript" src="../controllers/PcrecimientoGeneral.js?<?php  echo(rand()); ?>"></script>
</head>

<style>
.vendedor {
    font-family: "Gill Sans", "Gill Sans MT", "Myriad Pro", "DejaVu Sans Condensed", Helvetica, Arial, sans-serif;
    font-size: 18px;
    text-align: left;
    font-weight: 800;
}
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

<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0604 - PLAN DE CRECIMIENTO</div>
<input type="hidden" id="rol"         value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";} ?>"/>
<input type="hidden" id="codigo_sap"  value="<?php if(!empty($_SESSION["ses_CodSap"] )) { echo $_SESSION["ses_CodSap"];}else{ "0";}?>"/>
<input type="hidden" id="login"       value="<?php if(!empty($_SESSION["ses_Login"] ))  { echo $_SESSION["ses_Login"];}else{ "0";} ?>"/>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden"  id="zona" readonly />
<div class="card-body"> 
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabSeguimiento" data-bs-toggle="tab" data-bs-target="#dvSeguimiento" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-solid fa-person-running"></i> Seguimiento</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="tabCreacion" data-bs-toggle="tab" data-bs-target="#dvCreacion" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="fa-solid fa-plus"></i> Creación</button>
    </li>
  </ul>
  <div class="tab-content pt-2" id="borderedTabContent">
    <div class="tab-pane fade show active" id="dvSeguimiento" role="tabpanel" aria-labelledby="home-tab">
      <div id="dvSegContent1">
        <table class="form-new" border="0" cellpadding="4" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th colspan="9">PLANES DE CRECIMIENTO</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="9" ><span class="vendedor" id="vendedor"></span></td>
            </tr>
            <tr>
              <td>AÑO PLAN</td>
              <td><select class="form-control" id="anio_vigencia" >
                </select></td>
            </tr>
            <tr>
              <td>ESTADO</td>
              <td><select class="form-control" id="estadoPlanes" >
                  <option value="0">VIGENTES</option>
                  <option value="1">LIQUIDADOS</option>
                </select></td>
            </tr>
            <tr>
              <td>PLANES</td>
              <td><select class="form-control" id="planes" >
                </select></td>
            </tr>
            <tr>
              <td>OFICINA</td>
              <td><select class="form-control" id="oficina_ventas" >
                </select></td>
            </tr>
            <tr>
              <td>ENCONTRAR</td>
              <td><input id="filtro" class="form-control" type="text" size="40" placeholder="FILTRO DE BÚSQUEDA" /></td>
            </tr>
            <tr>
              <td colspan="2"><div class="btn-group" role="group" aria-label="Basic example">
                  <button class="btn btn-outline-secondary" id="Consultar"><i class="fa-solid fa-magnifying-glass"></i> Consultar</button>
                  <button class="btn btn-outline-danger btn-planes-liquidados" id="Eliminar"><i class="fa-solid fa-trash"></i> Eliminar</button>
                  <button class="btn btn-outline-success" id="Exportar"><i class="fa-solid fa-file-excel"></i> Exportar</button>
                  <button class="btn btn-outline-primary btn-planes-liquidados" id="addCliente"><i class="fa-solid fa-user-tie"></i> Agregar Cliente</button>
                  <button class="btn btn-outline-info btn-planes-liquidados" id="generarNotas"><i class="fa-solid fa-list-check"></i> Generar Notas</button>
                  <button class="btn btn-outline-warning btn-planes-liquidados" id="liquidarPlan"> <i class="fa-solid fa-flag"></i> Liquidar Plan</button>
                </div></td>
            </tr>
            <tr>
              <td colspan="9"><div id="resultados"></div>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="tab-pane fade show" id="dvCreacion" role="tabpanel" aria-labelledby="home-tab">
      <table class="form" border="0" cellpadding="4" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th colspan="9">PLANES DE CRECIMIENTO</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>MES INICIAL</td>
            <td><select class="form-control" id="mesIni">
              </select></td>
          </tr>
          <tr>
            <td>MES FINAL</td>
            <td><select class="form-control" id="mesFin">
              </select></td>
          </tr>
          <tr>
            <td>CODIGO PROVEEDOR</td>
            <td><input type="text" class="form-control" id="txtProveedor">
              <span id="SpanNombreIdentProv" class="DescrpIdents" style="display:none"></span></td>
          </tr>
          <tr>
            <td>GRUPOS ARTICULOS</td>
            <td><select class="form-control" id="txtGrupos"  multiple style="width:100%">
              </select></td>
          </tr>
          <tr>
            <td>ARCHIVO CLIENTES</td>
            <td><input type="file" class="form-control" id="txtFile">
              <b>ESTRUCTURA : [OFICINA,CODIGO_SAP,MONTO1,MONTO2,MONTO3,MONTO4,PCJ1,PCJ2,PCJ3,PCJ4]</b></td>
          </tr>
          <tr>
            <td>ARCHIVO PRODUCTOS EXCLUIDOS (Opcional)</td>
            <td><input type="file" class="form-control" id="txtFileMateriales">
              <b>ESTRUCTURA : [CODIGO_MATERIAL]</b></td>
          </tr>
          <tr>
            <td colspan="2"><button class="btn btn-outline-success" onClick="Guardar();"><i class="fa-regular fa-paper-plane"></i> Guardar</button>
			  <button class="btn btn-outline-secondary" onClick="Limpiar();"><i class="fa-regular fa-file"></i> Nuevo</button></td>
          </tr>
        </tbody>
      </table>
      <div class="row">
        <div class="col-md-8">
          <div class="card">
            <div class="card-header text-center bg-default"><i class="fa-regular fa-clipboard"></i> Clientes </div>
            <div id="dvResultPlan"></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-header text-center bg-default"><i class="fa-regular fa-clipboard"></i> Materiales (excluidos)</div>
            <div id="dvResultPlanMateriales"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="ModalEditar" class="modal fade" aria-hidden="true" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalToggleLabel">EDITAR CLIENTE</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="codigo_lab" value=""  readonly/>
        <input type="hidden" id="tp_acc"     value="0" readonly/>
        <input type="hidden" id="id_enc"     value="0" readonly/>
        <table width="100%" border="1" class="form" align="center">
          <tbody>
            <tr>
          <thead>
          <th colspan="2">EDITAR CLIENTE</th>
            </thead>
          </tr>
          <tr>
            <td>CODIGO SAP (Enter para cargar datos)</td>
            <td><input  id="e_codigo" class="form-control editCli" /></td>
          </tr>
          <tr>
            <td>CLIENTE</td>
            <td><span id="e_cliente"></span></td>
          </tr>
          <tr>
            <td>TELEVENDEDOR</td>
            <td><span id="e_televendedor"></span></td>
          </tr>
          <tr>
            <td>BODEGA</td>
            <td><span id="e_oficina"></span></td>
          </tr>
          <thead>
          <th colspan="2">COMPRAS</th>
            </thead>
          <tr>
            <td>COMPRA OPC1</td>
            <td><input  id="e_monto1" class="form-control editCli" required /></td>
          </tr>
          <tr>
            <td>COMPRA OPC2</td>
            <td><input  id="e_monto2" class="form-control editCli" required /></td>
          </tr>
          <tr>
            <td>COMPRA OPC3</td>
            <td><input  id="e_monto3" class="form-control editCli" required /></td>
          </tr>
          <tr>
            <td>COMPRA OPC4</td>
            <td><input  id="e_monto4" class="form-control editCli" required /></td>
          </tr>
          <thead>
          <th colspan="2">NOTAS</th>
            </thead>
          <tr>
            <td>NOTA OPC1</td>
            <td><input  id="e_nota1" class="form-control editCli" required /></td>
          </tr>
          <tr>
            <td>NOTA OPC2</td>
            <td><input  id="e_nota2" class="form-control editCli" required /></td>
          </tr>
          <tr>
            <td>NOTA OPC3</td>
            <td><input  id="e_nota3" class="form-control" required /></td>
          </tr>
          <tr>
            <td>NOTA OPC4</td>
            <td><input  id="e_nota4" class="form-control" required /></td>
          </tr>
          </tbody>
          
        </table>
      </div>
      <div class="modal-footer">
        <input type="submit" id="Guardar" class="btn btn-success"  value="Guardar">
        <button id="EliminarCliente" class="btn btn-danger">Eliminar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!---Modal de notas ----->
<div id="ModalNotas" class="modal fade" aria-hidden="true" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalToggleLabel">ADMINISTRACIÓN DE NOTAS</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-header text-center bg-default"><i class="fa-regular fa-clipboard"></i> Creación de notas </div>
              <table class="form" width="100%">
                <tr>
                  <td>Fecha Documento</td>
                  <td><input type="text" id="fhDocumento" class="form-control input-notas" readonly ></td>
                </tr>
                <tr>
                  <td>Fecha Contabilización</td>
                  <td><input type="text" id="fhContabilizacion" class="form-control input-notas" readonly ></td>
                </tr>
                <tr>
                  <td>Cuenta Mayor</td>
                  <td><input type="text" id="txtCuentaMayor" class="form-control input-notas"></td>
                </tr>
                <tr>
                  <td>Centro Costo</td>
                  <td><input type="text" id="txtCentroCosto" class="form-control input-notas"></td>
                </tr>
                <tr>
                  <td>Centro Beneficio</td>
                  <td><input type="text" id="txtCentroBeneficio" class="form-control input-notas"></td>
                </tr>
                <tr>
                  <td>Texto 1</td>
                  <td><input type="text" id="txtTexto1" class="form-control input-notas"></td>
                </tr>
                <tr>
                  <td>Texto 2</td>
                  <td><input type="text" id="txtTexto2" class="form-control input-notas"></td>
                </tr>
                <tr>
                  <td><b>VALOR TOTAL NOTAS</b></td>
                  <td><input type="text" id="txtValorTotalNota" class="form-control input-notas" readonly></td>
                </tr>
              </table>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card">
              <div class="card-header text-center bg-default"><i class="fa-solid fa-user-tie"></i> Clientes Notas</div>
              <div id="clientesNotas"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="row">
          <div class="col-md-12">
            <button type="button" class="btn btn-success" id="btnGuardarNota"> <i class="fa-regular fa-paper-plane"></i> Generar Notas </button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cerrar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="Bloquear" style="display:none;"></div>
<div class="centrado-porcentual"></div>
</body>
</html>