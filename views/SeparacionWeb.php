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
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/SeparacionWeb.js?<?php  echo(rand()); ?>"></script>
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
</style>
</head>
<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
<input type="hidden" id="CodBarras" onKeyPress="CodigoBarra(event)" readonly disabled/>
<input type="hidden" id="usuario" value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"];} ?>" readonly>
<input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled/>
<table class="table table-striped" width="100%">
<tr>
<td>
   <div class="row">
    <div class="col-sm-3">
       <button type="button" class="btn btn-sm  btn-success" aria-label="Left Align" onClick="Play();">
          <span class="glyphicon glyphicon-play" aria-hidden="true"></span> Inicio
        </button>
        <button type="button" class="btn btn-sm  btn-danger" aria-label="Left Align" onClick="Stop();">
          <span class="glyphicon glyphicon-stop" aria-hidden="true"></span> Fin
        </button> 
       <div class="btn-group">
          <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
           <span class="glyphicon glyphicon-cog" aria-hidden="true"></span> Opciones <span class="caret"></span>
          </button>
          <ul class="dropdown-menu">    
            <li><a href="#" onClick="BuscarPedidos()"><span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> Pendientes</a></li>
            <li><a href="#" onClick="BuscarSinFin()"><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Sin finalizar</a></li>
          </ul>
        </div>   
    </div>
    <div class="col-sm-2"><select id="Almacen" class="form-control input-sm"></select></div>
    <div class="col-sm-1"><input type="text" id="tiempo" value="0" class="form-control input-sm" readonly/></div>
    <div class="col-sm-1"><input type="text" id="CantProd"  value="0" readonly class="form-control input-sm"/></div>
    <div class="col-sm-1"><input type="text" id="CantSep" value="0" readonly class="form-control input-sm"/></div>
    <div class="col-sm-1"><input type="text" id="Faltantes" value="0" readonly class="form-control input-sm"/></div>
   </div>
   </td>
   </tr>
 </table>
   <div data-role="content" id="lista"></div>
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
</body>
</html>