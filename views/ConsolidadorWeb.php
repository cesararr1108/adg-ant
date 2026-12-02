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
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
<!-- Fin Bootstrap Css -->
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<!--<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>-->
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/ion.sound.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/ConsolidadorWeb.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-treeview/1.2.0/bootstrap-treeview.min.js"></script>


<title>CONSOLIDADOR WEB</title>
<style>
.grilla {
    color: black;
    background: #fff;
    border: 1px solid #b4b4b4;
    font: bold 13px helvetica;
    padding: 0;
    margin-top:10px;
    width: 100%;
    -webkit-border-radius: 8px;
}
.grilla tr td {
    color: #666;
    border-bottom: 1px solid #b4b4b4;
    border-right: 1px solid #b4b4b4;
    padding: 13px; 
}       
.grilla tr td:last-child {
    border-right: none;
}
.grilla tr:last-child td {
    border-bottom: none;
}
.ClassSeparar{
background-color:#0AFF85;
}
.ClassQuitarSeparar{
background-color:#FFF;
} 
.swal2-popup {
  font-size: 1.5rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}
[data-notify] { z-index: 9999 !important; }
.glyphicon.spinning {
    animation: spin 1s infinite linear;
    -webkit-animation: spin2 1s infinite linear;
}
.input-OT {
    font-weight: bold;
    font-size: 20px;
}
.custom-bg {
            background-color: #FF0000; /* Cambia #FF0000 al color que desees */
}
.second-bg {
            background-color: #d9d9e3; /* Cambia #FF0000 al color que desees */
        }

@keyframes spin {
    from { transform: scale(1) rotate(0deg); }
    to { transform: scale(1) rotate(360deg); }
}

@-webkit-keyframes spin2 {
    from { -webkit-transform: rotate(0deg); }
    to { -webkit-transform: rotate(360deg); }
}
</style>
</head>
<body>
<input type="hidden" id="Calle" value="<?php if(!empty($_SESSION["ses_Calle"])) {echo  $_SESSION["ses_Calle"];} ?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
 <input type="hidden" id="usuario" value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"];} ?>" readonly>
<input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled/>
<div id="Menu_separacion" class="container-fluid">
   <div class="row">
      <div class="col-sm-4">
          <h3>Consolidador de Canastas</h3>
      </div> 
   </div>
   <div class="row col-md-2 col-md-offset-0">
       <label for="Almacen" class="  col-form-label col-form-label-sm">Almacen:</label>
       <select id="Almacen" class="form-control input-sm"></select> 
    </div>   
   <div class="row col-md-2 col-md-offset-0">
      <label for="canasta" class="col-form-label col-form-label-sm">Canasta:</label>
      <input type="text" class="form-control form-control-sm" id="canasta">
    </div>   
    </br>
    </br>
    </br>
    <div class="row col-md-4 col-md-offset-0">
      <label for="ot" class="col-form-label col-form-label-sm">OT:</label>
      <input type="text" class="input-OT form-control form-control-sm" id="ot" readonly>
   </div>   
   <div class="row col-md-2 col-md-offset-0">
   <label for="nfactura" class="col-sm-1 col-form-label col-form-label-sm">FACTURA:</label>
    <input type="text" class="form-control form-control-sm" id="nfactura" readonly>
   </div>    
 
   <div class="row col-sm-2 col-md-offset-0">
      <label for="canasta" class="col-form-label col-form-label-sm">UBICACION CONSOLIDACION:</label>
      <input type="text" class="form-control form-control-sm" id="calle_consolidado" readonly> 
      </div>     
    </br>
    </br>
    </br>
    <div class="row text-center"> 
      <div class="btn-group">
      <button type="button" class="btn btn-success" id="BtnModalprefactura" >Facturar</button>
      <button type="button" class="btn btn-danger" id="BtnModalliberarcanasta">Liberar Canasta</button>
      <?php if ($_SESSION["ses_OfcVentas"]==1200){echo '<button type="button" class="btn btn-success" id="sincronizar">SINCRONIZAR</button>';}?>
      <!--<button type="button" class="btn btn-success" id="sincronizar">SINCRONIZAR</button>-->
      </div>      
</div>      
 
   <div data-role="content" id="InformacionCanasta"></div>
   <div class="container-fluid ">
    <div class="text-center">    <div class="glyphicon glyphicon-refresh spinning glyphicon-lg" role="status"></div>
 </div> 
   </div>
   <div data-role="content" id="listaAlt"></div>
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
                      <div class="col-sm-4"><input type="text" id="Nueva_canasta" class="form-control input-sm"/></div> 
                  </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>  
    <!--Modal-->
        <div id="Modalprefactura" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">VALIDAR CANASTAS PRE FACTURA</h4>
              </div>
                  <div class="modal-body">
                   <div class="row">
                        <div class="col-sm-4">Canasta:</div>
                        <div class="col-sm-4"><input type="text" id="Canasta_prefactura" class="form-control input-sm"/></div>
                    </div>
                   <div class="row">
                   <div class="col-sm-4"></div>
                   <div class="col-sm-4" id="container_prefactura"></div>                  
                   <div class="col-sm-4"></div>

                    </div>
                  </div>
              <div class="modal-footer">
              <button type="button" class="btn btn-success" data-dismiss="modal" id="btn_modal_facturar">FACTURAR</button>
              <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>  
    <!--Modal-->
    <!--Modal-->
        <div id="ModalLiberarCanasta" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">LIBERAR CANASTAS</h4>
              </div>
                  <div class="modal-body">
                   <div class="row">
                        <div class="col-sm-4">CANASTA:</div>
                        <div class="col-sm-4"><input type="text" id="Canasta_liberar" class="form-control input-sm"/></div>
                    </div>
                   <div class="row">
                   <div class="col-sm-4"></div>
                   <div class="col-sm-4" id="container_liberar"></div>                  
                   <div class="col-sm-4"></div>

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
   
</body>
</html>