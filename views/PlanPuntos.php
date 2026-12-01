<?php
/*DESARROLLADO POR ING CRISTIAN BULA 22-10-2021*/
header( "Cache-Control: no-cache, must-revalidate" );
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" );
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
<title>Modulo Plan de puntos web</title>
<!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link rel="stylesheet"  href="../resources/plugins/DataTables/datatables.min.css"  >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/PlanPuntos.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/plugins/DataTables/datatables.min.js"></script> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script> 
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-lazyload/17.1.1/lazyload.min.js"></script>
<style>
.swal2-popup {
    font-size: 1rem !important;
}
html {
    font-size: 0.8rem
}
.custom-modal-width {
    max-width: 95%;
}
.points-badge-green {
    display: inline-block;
    background-color: #27ae60;
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: bold;
}
.points-badge-red {
    display: inline-block;
    background-color: #AE263F;
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-weight: bold;
}
</style>
<!------------------------------------------------------------------------------------------------------------------>

</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0627 - PLAN DE PUNTOS</div>
<input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="CodigoSAP" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
<input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<input type="hidden" id="Ofi" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="Nit" value="<?php if(!empty($_SESSION["ses_Nit"] )){ echo $_SESSION["ses_Nit"] ;}?>" readonly>
<input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"] )){ echo $_SESSION["ses_Id"] ;}?>" readonly>
<input type="hidden" id="txt_codigo" class="form-control" disabled readonly>
<input type="hidden" id="txt_desc" class="form-control" disabled readonly>
<div class="card-body"> 
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabCreacion" data-bs-toggle="tab" data-bs-target="#dvCreacion" type="button" role="tab" aria-controls="dvCreacion" aria-selected="true"> <i class="fa-solid fa-plus"></i> Creación </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="tabListar" data-bs-toggle="tab" data-bs-target="#dvListar" type="button" role="tab" aria-controls="dvListar" aria-selected="false"> <i class="fa-solid fa-list-check"></i> Listar Planes </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="tabRedencion" data-bs-toggle="tab" data-bs-target="#dvRedencion" type="button" role="tab" aria-controls="dvRedencion" aria-selected="false"> <i class="fa-solid fa-diagram-predecessor"></i> Redenciones </button>
    </li>
  </ul>
  <div class="tab-content pt-2" id="borderedTabContent">
    <div class="tab-pane fade show active" id="dvCreacion" role="tabpanel" aria-labelledby="tabCreacion">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th colspan="2">PLAN DE PUNTOS</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="font-weight-bold">Oficina Ventas</td>
              <td><select class="form-control form-control-sm" id="txt_oficina">
                </select></td>
            </tr>
            <tr>
              <td class="font-weight-bold">Material (Obsequio)</td>
              <td><input type="text" id="txt_material" class="form-control form-control-sm"></td>
            </tr>
            <tr>
              <td class="font-weight-bold">Fecha Inicial</td>
              <td><input type="text" id="txt_fhini" class="form-control form-control-sm" readonly></td>
            </tr>
            <tr>
              <td class="font-weight-bold">Fecha Final</td>
              <td><input type="text" id="txt_fhfin" class="form-control form-control-sm" readonly></td>
            </tr>
            <tr>
              <td class="font-weight-bold">Valor Punto</td>
              <td><input type="text" id="txt_vlr" class="form-control form-control-sm" readonly></td>
            </tr>
            <tr>
              <td class="font-weight-bold">Total Puntos</td>
              <td><input type="text" id="txt_puntos" class="form-control form-control-sm" onKeyPress="return vnumeros(event)" autocomplete="off"></td>
            </tr>
            <tr>
              <td colspan="2"><button type="button" class="btn btn-success btn-sm mr-2" id="btnGuardar" onClick="GuardarPlan()"> <i class="fa-solid fa-floppy-disk"></i> Guardar </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btnLimpiar" onClick="Limpiar()"> <i class="fa-solid fa-file"></i> Nuevo </button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="tab-pane fade" id="dvListar" role="tabpanel" aria-labelledby="tabListar">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>AÑO</th>
            <th>MES</th>
            <th>BODEGA</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><select id="txt_slano" class="form-select">
              </select></td>
            <td><select id="txt_slmes" class="form-select">
              </select></td>
            <td><select id="txt_slbodega" class="form-select">
              </select></td>
          </tr>
        </tbody>
      </table>
      <div id="Result"></div>
    </div>
    <div class="tab-pane fade" id="dvRedencion" role="tabpanel" aria-labelledby="tabRedencion">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>AÑO</th>
            <th>MES</th>
            <th>BODEGA</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><select id="txtRano" class="form-select">
              </select></td>
            <td><select id="txtRmes" class="form-select">
              </select></td>
            <td><select id="txtRbodega" class="form-select">
              </select></td>
          </tr>
        </tbody>
      </table>
      <div id="ResultRedenciones"></div>
    </div>
  </div>
</div>
<div class="modal fade" id="ModalSeguimiento" tabindex="-1" aria-labelledby="ModalSeguimientoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-lg-down custom-modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalSeguimientoLabel">SEGUIMIENTO PLAN DE PUNTOS</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" id="bodyseguimiento"> 
        <!-- Contenido --> 
      </div>
      <div class="modal-footer">
        <p class="me-auto" id="valor_entrega"></p>
        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>