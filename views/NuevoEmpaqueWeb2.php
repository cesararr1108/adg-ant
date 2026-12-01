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
  <title>Modulo de pedidos WEB - SAP</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/footable/css/footable.standalone.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />


  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/footable/js/footable.min.js"></script>

  <script src="../lib/js/ion.sound.js?<?php echo (rand()); ?>"></script>
  <script src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../controllers/NuevoEmpaqueWeb2.js?<?php echo (rand()); ?>"></script>
  <title>EMPAQUE MULTIPICKING</title>

  <style>
    .consolidador-input {
      font-weight: bold;
      /* Texto en negrita */
      font-size: 30;
      /* Texto en negrita */
      color: #8a2be2;
      /* Texto color verde */
      background-color: white;
      /* Fondo amarillo */
    }

    .ot-input {
      font-weight: bold;
      /* Texto en negrita */
      font-size: 30;
      /* Texto en negrita */
      color: #2ecc71;
      /* Texto color verde */
      background-color: white;
      /* Fondo amarillo */
    }

    .factura-input {
      font-weight: bold;
      /* Texto en negrita */
      font-size: 30;
      /* Texto en negrita */
      color: #f39c12;
      /* Texto color verde */
      background-color: white;
      /* Fondo amarillo */
    }

    .canasta-input {
      font-weight: bold;
      /* Texto en negrita */
      font-size: 30;
      /* Texto en negrita */
      color: #800080;
      /* Texto color verde */
      background-color: white;
      /* Fondo amarillo */
    }

    .texto-input {
      font-weight: bold;
      /* Texto en negrita */
      font-size: 15;
      /* Texto en negrita */
      color: black;
      /* Texto color verde */
    }

    /* Fondo gris semi-transparente que cubre toda la pantalla */
    .spinner-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      /* Gris oscuro semitransparente */
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      /* Asegura que el spinner esté sobre otros elementos */
    }

    /* Estilo para el spinner 3 veces más grande */
    .spinner-lg {
      width: 150px;
      /* 3 veces el tamaño estándar (aproximadamente) */
      height: 150px;
      /* 3 veces el tamaño estándar (aproximadamente) */
    }

    /* Estilo para el texto debajo del spinner */
    .loading-text {
      color: white;
      /* Texto blanco */
      margin-top: 20px;
      /* Espacio entre el spinner y el texto */
      font-size: 1.2rem;
      /* Tamaño de fuente del texto */
      font-weight: bold;
      /* Opcional: hace que el texto sea más llamativo */
    }
  </style>
</head>

<body>
  <input type="hidden" id="Organizacion" value="<?php if (!empty($_SESSION["ses_NumOrg"])) {
                                                  echo  $_SESSION["ses_NumOrg"];
                                                } ?>" readonly>
  <input type="hidden" id="Oficina" value="<?php if (!empty($_SESSION["ses_OfcVentas"])) {
                                              echo  $_SESSION["ses_OfcVentas"];
                                            } ?>" readonly>
  <input type="hidden" id="usuario" value="<?php if (!empty($_SESSION["ses_Id"])) {
                                              echo  $_SESSION["ses_Id"];
                                            } ?>" readonly>
  <input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled />


  <div  class="container-fluid">
    <div class="row"> 
      <div class="col-sm-12">
        <h3>EMPAQUE MULTIPICKING </h3>
      </div>
      <div class="card">
        <div class="card-body">
          <div class="row">

          <div class="col-sm-8">
              <div class="input-group mb-3">
                <span class="input-group-text  texto-input ">ALMACEN:</span>
                <select id="Almacen" class="form-control"></select>
              </div>
            </div> 
            <div class="col-sm-4">
              <div class="input-group mb-3">
                <span class="input-group-text  texto-input ">EMPACANDO:</span>
                <input id="empacador_factura" class="form-control canasta-input" readonly/>
              </div>
            </div>  
            <div class="col-sm-4">
              <div class="input-group mb-3">
                <span class="input-group-text texto-input  ">CANASTA:</span>
                <input type="text" id="canasta" class="form-control canasta-input"/>
              </div>
            </div>

            <div class="col-sm-4">
              <div class="input-group mb-2">
                <span class="input-group-text texto-input ">OT:</span>
                <input type="text" id="ot" class="form-control ot-input" readonly />
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group mb-2">
                <span class="input-group-text texto-input ">FACTURA:</span>
                <input type="text" id="nfactura" class="form-control ot-input" readonly/>
              </div>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
  <div data-role="content" id="InformacionCanasta"></div>
 


  <div  class="container-fluid">
    <div class="row"> 
      <div class="col-sm-12">
        <h3>PROCESO POST EMPAQUE MULTIPICKING</h3>
      </div>
      <div class="card">
        <div class="card-body">
          <div class="row">

          <div class="col-sm-8">
              <div class="input-group mb-3">
                <span class="input-group-text  texto-input ">FACTURA:</span>
                <input id="factura" class="form-control"/>
              </div>
            </div> 
              
          </div>
        </div>
      </div>
    </div>
  </div> 
  <!--Modal-->
  <div id="ModalPendientes" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">ORDENES PENDIENTES</h4>
        </div>
        <div class="modal-body" id="ContenidoPendientes"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!--Fin Modal-->
  <!--Modal-->
  <div id="ModalAddCanasta" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">AGREGAR NUEVA CANASTA</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-4">Nueva Canasta:</div>
            <div class="col-sm-4"><input type="text" id="Nueva_canasta" class="form-control input-sm" /></div>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!--Modal-->
  <div id="ModalSinFin" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">ORDENES SIN FINALIZAR</h4>
        </div>
        <div class="modal-body" id="ContenidoSinFin"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!--Fin Modal-->
  <div id="Bloquear" style="display:none;"></div>
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
  <div id="ModalRotulo" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">ROTULO DE DESPACHOS</h4>
        </div>
        <div class="modal-body">
          <!-- Modal Cuerpo-->
          <div id="ResultImport"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-info" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</body>

</html>