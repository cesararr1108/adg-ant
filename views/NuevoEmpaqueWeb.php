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
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/NuevoEmpaqueWeb.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-treeview/1.2.0/bootstrap-treeview.min.js"></script>


<title>SW</title>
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
</style>
</head>
<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
<input type="hidden" id="usuario" value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"];} ?>" readonly>
<input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled/>
<table class="table table-striped" width="100%">  
<tr>
<td id="Menu_separacion">
   <div class="row">
    <div class="col-sm-4">
        <h3>PRE EMPAQUE de Facturas</h3>
    </div> 
    </div>
   <div class="row">
   <div class="form-group">
    <label for="Almacen" class="col-sm-1 col-form-label col-form-label-sm">Almacen:</label>
    <div class="col-sm-2">
      <select id="Almacen" class="form-control input-sm"></select> 
        <br>
    </div> 
    <label for="canasta" class="col-sm-1 col-form-label col-form-label-sm">Canasta:</label>
    <div class="col-sm-3">
      <input type="text" class="form-control form-control-sm" id="canasta">
        <br>
    </div> 
  </div> 

  </div>  
   <div class="row"> <label for="nfactura" class="col-sm-1 col-form-label col-form-label-sm">OT:</label>
  <div class="col-sm-2">  

      <input type="text" class="form-control form-control-sm" id="ot" readonly>
        <br>
   </div>  
   <label for="nfactura" class="col-sm-1 col-form-label col-form-label-sm">FACTURA:</label>
    <div class="col-sm-3">
      <input type="text" class="form-control form-control-sm" id="nfactura" readonly>
        <br>
   </div>  

  </div>  
    
   <div class="row">
   </div>
   </td>
   </tr>
 </table>  

 
<table class="table table-striped" width="100%">  
<tr>
<td id="Menu_separacion">
   <div class="row">
    <div class="col-sm-4">
        <h3>POST EMPAQUE de Facturas</h3>
    </div> 
    </div>
   <div class="row">
   <div class="form-group">
    
    <label for="factura" class="col-sm-1 col-form-label col-form-label-sm">Factura:</label>
    <div class="col-sm-3">
      <input type="text" class="form-control form-control-sm" id="factura">
        <br>
    </div> 
  </div> 
  </div>  
    

  </div>  
    
   <div class="row">
   </div>
   </td>
   </tr>
 </table>  

   <div data-role="content" id="InformacionCanasta"></div>
   <div></div>
    <div class="container">
  <div id="tree"></div>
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