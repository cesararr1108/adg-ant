<?php
include('../models/funciones.php');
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
  <title>Administracion de convenios de compras</title>
  <!-- Latest compiled and minified CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link type="text/css" rel="stylesheet"
    href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php echo (rand()); ?>" />
  <link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css">
  <link type="text/css" rel="stylesheet"
    href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php echo (rand()); ?>" />
  <link rel="stylesheet" href="../resources/plugins/DataTables/datatables.min.css">
  <!------------------------------------------------------------------------------------------------------------------>
  <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php echo (rand()); ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
    crossorigin="anonymous"></script>
  <script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../controllers/GestionLogistica.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/plugins/DataTables/datatables.min.js"></script>
  <script type="text/javascript" charset="utf8"
    src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8"
    src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8"
    src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-lazyload/17.1.1/lazyload.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <style>
    .swal2-popup {
      font-size: 1.5rem !important;
    }

    html {
      font-size: 0.8rem
    }
  </style>
</head>

<body>
  <input type="hidden" id="USUARIO"  value="<?php  echo  $_SESSION["ses_Login"]; ?>" />
  <div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0501 - GESTIÓN LOGÍSTICA</div>
  <input type="hidden" id="Organizacion" value="" readonly>
  <div class="card-body">
    <!-- Bordered Tabs -->
    <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tabCreacion" data-bs-toggle="tab" data-bs-target="#dvCreacion" type="button"
          role="tab" aria-controls="profile" aria-selected="false"><i class="fa-solid fa-plus"></i> Seguimiento de
          pedidos</button>
      </li>
    </ul>
    <div class="tab-content " id="borderedTabContent">
      <div class="tab-pane fade show active" id="dvCreacion" role="tabpanel">
        <table class="table" width="100%">
          <thead>
            <tr>
              <th colspan="6">GESTIÓN LOGISTICA</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Oficina</td>
              <td><select id="oficina" class="form-control">
                </select></td>
              <td>Almacen</td>
              <td><select id="almacen" class="form-control">
                </select></td>
            </tr>
            <tr>
              <td>Fecha Inicial</td>
              <td><input type="text" id="fh_ini" class="form-control"></td>
              <td>Fecha Final</td>
              <td><input type="text" id="fh_fin" class="form-control"></td>
            </tr>
            <tr>
              <td>Corte Población</td>
              <td><input type="time" id="hora_poblacion" class="form-control" readonly></td>
              <td>Corte Ciudad</td>
              <td><input type="time" id="hora_ciudad" class="form-control" readonly></td>
            </tr>
            <tr>
              <td>Filtro de Búsqueda</td>
              <td><input type="text" id="filtro" class="form-control" placeholder="Filtro" autocomplete="off"></td>
              <td>
                <div class="form-check form-switch">
                  <label for="chkFeria"><b>Pedido Feria?</b></label>
                  <input class="form-check-input" type="checkbox" id="chkFeria">
                </div>
              </td>
              <td colspan="2">
                <div class="btn-group" role="group" aria-label="">
                  <button class="btn btn-outline-secondary" type="button" onClick="FiltroColor('')"> Todos <span
                      class="badge bg-secondary" id="CantTotal"></span> </button>
                  <button class="btn btn-outline-danger" type="button" onClick="FiltroColor('table-danger')"> Pedidos
                    <span class="badge bg-secondary" id="CantPedido"></span> </button>
                  <button class="btn btn-outline-warning" type="button" onClick="FiltroColor('table-warning')"> Separado
                    <span class="badge bg-secondary" id="CantSeparado"></span> </button>
                  <button class="btn btn-outline-success" type="button" onClick="FiltroColor('table-success')">
                    Facturado <span class="badge bg-secondary" id="CantFacturado"></span> </button>
                  <button class="btn btn-outline-info" type="button" onClick="FiltroColor('table-info')"> Empacado <span
                      class="badge bg-secondary" id="CantEmpacado"></span> </button>
                  <div class="btn-group" role="group">
                    <button id="btnGroupDrop1" type="button" class="btn btn-outline-primary dropdown-toggle"
                      data-bs-toggle="dropdown" aria-expanded="false"> Despachos <span class="badge bg-primary"
                        id="CantDespachado"></span> </button>
                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                      <li><a class="dropdown-item" onClick="FiltroColor('table-primary');">Despachado</a></li>
                      <li><a class="dropdown-item" onClick="FiltroHora('C');">Sin despachar Ciudad</a></li>
                      <li><a class="dropdown-item" onClick="FiltroHora('P');">Sin despachar Poblacion</a></li>
                    </ul>
                  </div>
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="2"><button class="btn btn-outline-secondary" onClick="Consultar();"><i
                    class="fa-solid fa-magnifying-glass"></i> Consultar</button>
                <button class="btn btn-outline-success"onclick="exportarExcel('result', 'Gestion logistica ')"><i
                    class="fa-regular fa-file-excel"></i> Exportar</button>
              </td>
            </tr>
          </tbody>
        </table>
        <div id="result"></div>
      </div>
    </div>
  </div>

  <!-- Modal -->

</body>

</html>