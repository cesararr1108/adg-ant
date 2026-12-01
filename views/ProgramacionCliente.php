<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
require( "../models/funciones.php" );
session_start();
Redireccionar();
?>
<!doctype html>

<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<!------------------------------------------------------------------------------------------------------------------>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" type="text/css"  href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link rel="stylesheet" type="text/css"  href="../resources/select2/css/select2.css" >
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@100&display=swap" >
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700&display=swap" rel="stylesheet">
<link href="../resources/fontawesome-free-6.1.2-web/css/all.css">
<!------------------------------------------------------------------------------------------------------------------> 

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script> 
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/estadistica-clientes.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/nuevo-programacion_clientes.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/ProgramacionCliente.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 

<!------------------------------------------------------------------------------------------------------------------>
<title>Programacion de Clientes</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
}
.centro {
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    z-index: 999;
}
.card {
    border-radius: 5px;
    box-shadow: 7px;
    padding: 5px;
    height: auto;
    border: 1px solid #DDDDDD;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card i {
    margin-right: 4px
}
.card:hover {
    cursor: pointer;
    background-color: #CDE7FF;
}
.card_selected {
    border: 2px solid #0075C0;
}
.canvas {
    width: 99%;
    min-width: 200px;
    border: 1 solid #C5C5C5;
    height: 200px;
    border-radius: 5px;
}
.btn-flotante {
    position: absolute;
    top: -5px;
    right: -3px;
    border: none;
    border-radius: 50%;
    text-align: center;
    z-index: 999;
    border: 1px solid #D34447;
}
.btn-flotante-d {
    position: absolute;
    top: -5px;
    right: 40px;
    border: none;
    border-radius: 50%;
    text-align: center;
    z-index: 999;
    border: 1px solid #7EB185;
}
.form-control-plaintext {
    border: none;
    outline: none;
    background-color: #FFFFFF;
}
.modal-header {
    position: sticky;
    top: 0;
    z-index: 9999;
    background-color: #FFFFFF;
}
html {
    font-family: 'Noto Sans', sans-serif;
}
.porcentajes {
    text-align: center;
    font-family: Baskerville, "Palatino Linotype", Palatino, "Century Schoolbook L", "Times New Roman", "serif";
    font-weight: 600;
    color: black;
}
.progress-bar {
    text-align: center;
}
.btn-icon-fa {
    width: 39px;
    height: 39px;
    font-size: 18px
}
#g_potencial {
    border-color: #FF4649
}
.ml-1 {
    margin-left: 10px;
}
.swal2-popup {
    font-size: 16px; /* Cambia el tamaño de la fuente según tus preferencias */
}

@media screen and (max-width: 568px) {
/* Agrega aquí tus estilos para pantallas pequeñas */
	/*.btn-head{
		display: block;
		width: 100%;
		text-align: left;
	}*/
.btn-head span {
    display: none
}
#alerta-iniciar-gestion {
    display: none
}
.floatingButton {
    padding: 2px;
    font: 11px;
}
.venta_concluida_por {
    display: block;
    width: 100%;
}
.modal-dialog {
    width: 100%;
    margin: 0 auto;
}
#abrir-pw-cotizacion, #abrir-pw-pedido {
    display: block;
    width: 100%
}
}
.dialog-gestion {
    margin: 0 auto;
    width: 80%;
    background-color: #A6A3A3
}
.iframe {
    width: 99%;
    border: none
}
</style>
</head>
<body>
<input type="hidden" name="IdVendedor" id="IdVendedor" value="<?php echo $_SESSION["ses_Id"]; ?>" readonly />
<input type="hidden" name="Rol" id="Rol" value="<?php echo $_SESSION["ses_RolesId"] ; ?>" readonly />
<input type="hidden" name="Org" id="Org" value="<?php echo $_SESSION["ses_NumOrg"]  ; ?>" readonly />
<input type="hidden"  id="idUser" value="<?php echo $_SESSION["ses_Id"]; ?>" readonly />
<input type="hidden"  id="login" value="<?php echo trim($_SESSION["ses_Login"]); ?>" readonly />
<input type="hidden" name="IdCliente"  id="IdCliente" readonly/>
<input type="hidden"  id="potencial_tmp" value="0" readonly/>
<div class="panel with-nav-tabs panel-info">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
      <li class="active"><a href="#DvFormProg" data-toggle="tab">Programación</a></li>
      <li id="btnGestion"><a href="#DvGestion" data-toggle="tab">Gestión <span class="badge table-danger" id="n_prog">0</span></a></li>
      <li id="btnGestionPosVenta"> <a href="#DvGestionPosVenta" data-toggle="tab">Gestión Post Venta <span class="badge text-bg-secondary" id="n_pos_ventas">0</span></a> </li>
      <li class="dropdown"> <a href="#" data-toggle="dropdown">Ir a <span class="caret"></span></a>
        <ul class="dropdown-menu" role="menu">
          <li> <a href="#" id="0405" data-toggle="tab"><span class="glyphicon glyphicon-menu-right"></span>0405 - Recibos de Pago</a></li>
          <li> <a href="#" id="0401" data-toggle="tab"><span class="glyphicon glyphicon-menu-right"></span>0401 - CRM</a> </li>
        </ul>
      </li>
    </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane fade in active" id="DvFormProg">
        <table class="form" align="center" width="100%">
          <thead>
            <tr>
              <td colspan="2" align="center"><div id="Notificacion" class="alert alert-danger" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only">Error:</span>LA PROGRAMACIÓN DEBE SER REALIZADA ANTES DE LAS 8:00 A.M. LUEGO SOLO IMPREVISTOS. </div></td>
            </tr>
          </thead>
          <thead>
            <tr>
              <th align="center" colspan="2">Datos de programación</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Fecha Programación</td>
              <td ><input readonly type="text" placeholder="Fecha" id="Fecha" class="form-control" /></td>
            </tr>
            <tr>
              <td>Búsqueda Cliente</td>
              <td><input type="text" class="form-control" placeholder="Búsqueda de Cliente (Nit,Razón,Nombres)" id="B_Cliente"/>
                <div class="row">
                  <div class="col-lg-12 col-md-7 col-sm-12"></div>
                  <div class="col-lg-6 col-md-6 col-sm-12">
                    <button class="btn btn-default text-left btn-block" id="Search"> <span class="glyphicon glyphicon-search text-left" aria-hidden="true"></span>Búsqueda. avanzada </button>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-12">
                    <button class="btn btn-default text-left btn-block" id="add"> <span class="glyphicon glyphicon-plus text-left" aria-hidden="true"></span> Nuevo </button>
                  </div>
                </div></td>
            </tr>
            <tr>
              <td>Nombres Cliente</td>
              <td ><input type="text" class="form-control" placeholder="Nombres Cliente" id="NombreCliente" readonly disabled/></td>
            </tr>
            <tr>
              <td>Nit Cliente</td>
              <td ><input type="text" class="form-control" placeholder="Nit Cliente" id="NitCliente" readonly disabled/></td>
            </tr>
            <tr>
              <td>Razón Social</td>
              <td ><input type="text" class="form-control"  placeholder="Razón Cliente" id="RazonCliente" readonly disabled/></td>
            </tr>
            <tr>
              <td>Tipo Cliente</td>
              <td ><input type="text" class="form-control"  placeholder="Tipo Cliente" id="TipoCliente" readonly disabled/></td>
            </tr>
            <tr>
              <td>Tipo Visita</td>
              <td ><select name="Vtipo" id="Vtipo" class="form-control">
                  <option value="P">Programada</option>
                  <option value="I">Imprevista</option>
                </select></td>
            </tr>
            <tr>
              <td>Tipo Gestión</td>
              <td ><select name="Vtipo" id="VtipoGestion" class="form-control">
                  <option value="P">Presencial</option>
                  <option value="V">Virtual</option>
                </select></td>
            </tr>
            <tr>
              <td>Motivo de Visita</td>
              <td ><select name="RazonVisita" id="RazonVisita" class="form-control">
                  <option value="V" selected="selected">Ventas</option>
                  <option value="C">Cartera</option>
                  <option value="P">PQRS</option>
                  <option value="S">PosVenta</option>
                  <option value="O">Otro</option>
                </select></td>
            </tr>
            <tr>
              <td>PUNTO DE ENCUENTRO</td>
              <td ><div class="checkbox">
                  <label>
                    <input name="punto_encuentro" type="checkbox" value="P">
                    PUNTO DE ENCUETRO</label>
                </div></td>
            </tr>
          <thead>
            <tr>
              <th align="center" colspan="2">Objetivos de visita</th>
            </tr>
          </thead>
          <tr>
            <td colspan="2"><div class="row">
                <div class="col-lg-4">
                  <textarea name="ObjVentas"   id="ObjVentas"   placeholder="Ventas"   class="form-control"></textarea>
                </div>
                <div class="col-lg-4">
                  <textarea name="ObjCartera"  id="ObjCartera"  placeholder="Cartera"  class="form-control"></textarea>
                </div>
                <div class="col-lg-4">
                  <textarea name="ObjJuridica" id="ObjJuridica" placeholder="Juridica" class="form-control"></textarea>
                </div>
              </div>
          </tr>
          <tr>
            <td ><textarea class="notas" id="Notas" placeholder="Digite aqui sus notas adicionales"></textarea></td>
            <td><button class="btn btn-default btn-sm" title="Click aqui para agregar un cliente a la programación"  id="btAgregar"> <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Agregar </button></td>
          </tr>
          </tbody>
          
        </table>
      </div>
      <div class="tab-pane fade" id="DvGestion">
        <div id="DvProg" style="width: 100%"></div>
      </div>
      
      <!--  gestion pos venta  -->
      <div class="tab-pane fade" id="DvGestionPosVenta">
        <div id="DvProgPosVenta"></div>
      </div>
    </div>
  </div>
</div>
<div id="ModalPedidos" class="modal" role="dialog"  style="z-index: 99999; margin-top: 0; background-color: #C0C0C0; padding: 0"
		aria-hidden="true"
		data-keyboard="false"
		data-backdrop="static">
  <div class="modal-dialog modal-lg" style="width: 100%;height: 99vh; margin:0; " > 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="padding: 1px; margin: 1px; font-size: 12px">
        <h4 class="modal-title"><span id="span-titulo-modulo">Pedido web</span> <i class="fas fa-question-circle btn btn-primary" id="btn-pos-venta-header"></i> <span id="alerta-pos-venta" class=" alerta-pos-venta alert text-danger" 
					  style="position: ABSOLUTE; right: 15px; top: -20px;display: none;cursor: pointer"> <i id="hacer_pos_venta" class="fa fa-times img-rounded text-danger"  
					   style="margin: 2px"
			         ></i> </span> </h4>
      </div>
      <div class="modal-body" >
        <div class="row row_iframe">
          <div class="col-md-12 col-iframe-left"  >
            <iframe class="iframe" src="" style="display: none; font-size: 1rem"></iframe>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="padding: 3px;">
        <button type="button" class="btn btn-danger btn-sm " style="margin-right: 10px" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalHipervinculo" class="modal" role="dialog"  style="z-index: 99999; margin-top: 0; background-color: #C0C0C0; padding: 0"
		aria-hidden="true"
		data-keyboard="false"
		data-backdrop="static">
  <div class="modal-dialog modal-lg" style="width: 100%;height: 99vh; margin:0; " > 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="padding: 1px; margin: 1px; font-size: 12px">
        <h4 class="modal-title"><span id="span-titulo-modulo-hipervinculo">Pedido web</span></h4>
      </div>
      <div class="modal-body" >
        <div class="row row_iframe">
          <div class="col-md-12 col-iframe-left"  >
            <iframe class="iframe" id="iframeHipervinculo" style="display: none; font-size: 1rem"></iframe>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="padding: 3px;">
        <button type="button" class="btn btn-danger btn-sm " style="margin-right: 10px" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalProgramacionesCliente" class="modal" role="dialog"  
		aria-hidden="true"
		data-keyboard="false"
		data-backdrop="static">
  <div class="modal-dialog modal-lg" > 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><span id="span-titulo-modulo">Programaciones de visitas y llamadas de <span id="programaciones-cliente"></span></span> </h4>
      </div>
      <div class="modal-body" >
        <div class="row">
          <div class="col-md-12 col-iframe-left" id="list-programaciones-cliente" > </div>
        </div>
      </div>
      <div class="modal-footer" style="padding: 3px;">
        <button type="button" class="btn btn-danger btn-sm " style="margin-right: 10px" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- NUEVA GESTION DE PROGRAMACION --> 

<!-- Modal -->
<div class="modal fade bd-example-modal-lg" id="myModal" role="dialog">
  <div class="modal-dialog modal-lg" style="width: 100%">
    <div class="modal-content" id="content-gestion"  style="overflow: auto">
      <div class="modal-header" style="-webkit-box-shadow: 0px 13px 14px -15px rgba(161,161,161,1);
-moz-box-shadow: 0px 13px 14px -15px rgba(161,161,161,1);
box-shadow: 0px 13px 14px -15px rgba(161,161,161,1);">
        <button type="button" class="close no-bloquear" data-dismiss="modal">×</button>
        <h4 class="modal-title text-center"><i class="fa fa-setting"></i>&nbsp;GESTIÓN DE VISITAS - LLAMADAS</h4>
        <div class="alert alert-warning" id="alerta-iniciar-gestion"> <i class="fa fa-warning" style="margin: 1px"></i>Debe iniciar la gestión para continuar </div>
        <div class="alert alert-danger" id="alerta-long-lat" style="display: none">
          <h4><i class="fa fa-warning" style="margin: 1px"></i><span id=""></span></h4>
        </div>
        <div class="btn-group btn-group-sm d-sm-block d-md-none" role="group" aria-label="..."> 
          <!-- Botón Iniciar gestión -->
          <button class="btn btn-sm btn-success btn-head no-bloquear" id="iniciar-gestion" onclick="IniciarGestion(0)" style="margin: 2px; text-align: left"> <i class="fa fa-play"></i>&nbsp;<span>Iniciar gestión</span> </button>
          
          <!-- Botón Guardar -->
          <button class="btn btn-sm btn-info btn-head" id="guardar-gestion" style="margin: 2px; text-align: left" onclick="guardarGesion();" disabled="disabled"> <i class="fa fa-save"></i>&nbsp;<span>Guardar</span> </button>
          
          <!-- Botón Reprogramar para hoy -->
          <button class="btn btn-sm btn-info btn-head" style="margin: 2px" id="reprogramrHoy" disabled="disabled"> <i class="fa fa-calendar"></i>&nbsp;<span>Reprogramar para hoy</span> </button>
          
          <!-- Botón Reprogramar -->
          <button class="btn btn-sm btn-info btn-head" id="reprogramarFechas" style="margin: 2px" disabled="disabled"> <i class="fa fa-calendar"></i>&nbsp; <span>Reprogramar</span> </button>
          
          <!-- Botón 0405 - Recibos de pago -->
          <button class="btn btn-sm btn-default btn-head" id="0405G" style="margin: 2px" disabled="disabled"> <i class="fa-solid fa-cash-register text-danger"></i> <span>0405 - Recibos de pago</span> </button>
          
          <!-- Botón 0401 - CRM -->
          <button class="btn btn-sm btn-default btn-head" id="0401G" style="margin: 2px" disabled="disabled"> <i class="fa-solid fa-user-group text-info"></i><span>0401 - CRM</span> </button>
        </div>
        <div class="row" id="divReprogramar" style="width: 50%; margin: 0 auto; padding: none">
          <div class="row">
            <div class="col-md-12">
              <div class="col-md-12  btn-group btn-group-md" id="reprogramar_horarios"  style="display: none">
                <div class="list-group-item">
                  <label>
                  <h4>Seleccione la hora a reprogramar</h4>
                  </label>
                  <select id="g_reprogramar_hoy" class="form-control" style="width: 100%">
                  </select>
                </div>
              </div>
              <div class="col-md-12  btn-group btn-group-md" id="reprogramar_fechas" style="display: none">
                <div class="list-group-item">
                  <label>
                  <h4>Seleccione el dia</h4>
                  </label>
                  <input type="text" class="form-control" id="g_reprogramar_fecha" readonly >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="alert alert-danger" role="alert" id="div_g_fecha_reprogramada">
          <h5>
            <label><i class="glyphicon glyphicon-exclamation-sign"></i></label>
            Este cliente ha sido reprogramado para el <span id="g_fecha_reprogramada"></span>
            </sapan>
          </h5>
        </div>
        <ul class="nav nav-tabs">
          <li class="active"><a data-toggle="tab" href="#home"><i class="fa fa-pencil-ruler"></i>&nbsp; Gestión</a></li>
          <li><a data-toggle="tab" id="a_datos_compras" href="#menu1"><i class="fa fa-chart-bar"></i>&nbsp;Datos de compra</a></li>
        </ul>
      </div>
      <div class="modal-body"  style="padding: 4px">
        <div class="tab-content">
          <div id="home" class="tab-pane fade in active">
            <input type="hidden" id="g_vis_id"      values="" readonly>
            <input type="hidden" id="g_tipo_prog"   values="" readonly>
            <input type="hidden" id="g_codigo_sap"  values="" readonly>
            <input type="hidden" id="g_org_cliente" value="0" readonly>
            <input type="hidden" id="emailCliente"  value=""  readonly>
            <div class="row">
              <div class="col-xs-12 col-md-5 col-sm-12"> <b>Programación</b>
                <div class="form-group row">
                  <div class="col-sm-12 col-xs-12 col-md-8  ">
                    <div  class="form-control-plaintext ml-1" id="g_ciudad"></div>
                    <div  class="form-control-plaintext ml-1" id="g_fecha"></div>
                  </div>
                  <div class="col-sm-12 col-xs-12 col-md-4 "> </div>
                </div>
                <b>Cliente</b>
                <div class="form-group row" >
                  <div class="col-sm-12 col-xs-12 col-md-8" >
                    <div  class="form-control-plaintext ml-1" id="g_cliente"></div>
                    <div  class="form-control-plaintext ml-1" id="g_razon"></div>
                    <span style="font-weight: 400">Teléfono:</span>
                    <div  class="form-control-plaintext ml-1" id="g_telefono"></div>
                  </div>
                  <div class="col-sm-12 col-xs-12 col-md-4" > </div>
                </div>
                <b>Atiende</b>
                <div class="form-group row">
                  <div class="col-sm-12 col-xs-12 col-md-8" >
                    <div class="form-control-plaintext ml-1" id="g_vendedor"></div>
                    <div class="form-control-plaintext ml-1"  id="g_email"></div>
                  </div>
                  <div class="col-sm-12 col-xs-12 col-md-4"> </div>
                </div>
                <b class="text-danger section-comercial">*Potencial de compra (<small>Valor promedio mes de compra </small> )</b>
                <div class="form-group row section-comercial">
                  <div class="col-sm-12 col-xs-12 col-md-12">
                    <input type="text" class="form-control" id="g_potencial" onKeyPress="return vnumeros(event)">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-xs-12 col-md-6"> Estado GPS </div>
                  <div class="col-xs-6 col-sm-6 col-xs-12 col-md-6">
                    <input type="text" class="form-control form-control-plaintext m-1" id="txt" value="0" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-xs-12 col-md-6">Latitud</div>
                  <div class="col-xs-6 col-sm-6 col-xs-12 col-md-6">
                    <input type="text" class="form-control form-control-plaintext" id="lat" value="0" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-xs-12 col-md-6"> Longitud </div>
                  <div class="col-xs-6 col-xs-12 col-md-6">
                    <input type="text" class="form-control form-control-plaintext" id="lng" value="0" readonly>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-12">
                    <p><b>Datos cupo de crédito</b></p>
                  </div>
                  <div class="col-sm-12">
                    <table class="table " width="100%" border="1" style="border-collapse: collapse">
                      <thead class="btn-info">
                        <tr>
                          <td>Cupo crédito</td>
                          <td>Cupo Utilizado</td>
                          <td>Disponible</td>
                        </tr>
                      </thead>
                      <tr>
                        <td width="33%" id="cupo_credito"></td>
                        <td width="33%" id="cupo_utilizado"></td>
                        <td width="33%" id="cupo_disponible"></td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
              <div class="col-md-7 col-sm-12 col-xs-12">
                <div id="map_canvas" style="height: 296px" ></div>
                <br>
                <table  width="100%" class=""  cellpadding="6" cellspacing="0">
                  <tbody>
                    <tr>
                      <td colspan="3" class="btn-info" style="padding: 6px"><i class="fas fa-money-check"></i>&nbsp; Presupuesto y cumplimiento de cartera</td>
                    </tr>
                    <tr>
                      <td>Presupuesto</td>
                      <td id="p_cartera"></td>
                      <td rowspan="2"><h4 class="porcentajes" id="pcj_cartera"></h4></td>
                    </tr>
                    <tr>
                      <td>Cumplimiento</td>
                      <td  id="c_cartera" ></td>
                    </tr>
                    <tr>
                      <td class="btn-info" colspan="3"  style="padding: 6px"><i class="fa fa-cart-shopping"></i>&nbsp; Presupuesto y cumplimiento de ventas</td>
                    </tr>
                    <tr>
                      <td>Presupuesto</td>
                      <td id="p_ventas"></td>
                      <td rowspan="2"><h4 class="porcentajes" id="pcj_ventas"></h4></td>
                    </tr>
                    <tr>
                      <td>Cumplimiento</td>
                      <td id="c_ventas"></td>
                    </tr>
                  </tbody>
                </table>
                <div class="row">
                  <div class="col-sm-12">
                    <table class="table " width="100%" border="1" style="border-collapse: collapse">
                      <thead class="btn-info">
                        <tr>
                          <td class="btn-info">Cartera a mas de 10 dias</td>
                          <th class="btn-info"></th>
                        </tr>
                      </thead>
                      <tr>
                        <td><input type="text" class="form-control" id="cartera_10_dias" readonly value="0" /></td>
                        <td><button class="btn btn-light btn-sm"><i class="fa fa-eyes "></i></button></td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <!-- -->
            <div class="row section-comercial">
              <div class="col-md-12">
                <div class="alert alert-default text-left "><i class="fa fa-cart-shopping"></i>&nbsp;<b>CONTACTO Y VENTA</b></div>
              </div>
              <div class="col-md-12">
                <div class="form-group row">
                  <div class="col-xs-3 col-sm-3 col-md-2"> Objetivo de ventas </div>
                  <div class="col-xs-9 col-sm-9 col-md-10">
                    <textarea name="g_obj_ven"  class="form-control"  id="g_obj_ven"></textarea>
                    <button type="button" class="btn btn-warning btn-sm" id="btn-upd-obj-ven"> <span class="glyphicon glyphicon-flash" aria-hidden="true"></span> Actualizar solo objetivo </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12"> 
                <!-- GESTION  -->
                <div class="form-group row">
                  <div class="col-xs-3 col-sm-3 col-md-2"> Tipo de gestión </div>
                  <div class="col-xs-9 col-sm-9 col-md-10">
                    <div class="btn-group btn-group-sm btn-tipo-gestion" role="group" aria-label="...">
                      <button class="btn btn-sm btn-default venta_concluida_por">
                      <h5><b><i class="fa fa-phone text-info"></i></b>&nbsp;LLamada</h5>
                      </button>
                      <button class="btn btn-sm btn-default venta_concluida_por">
                      <h5><b><i class="fa-brands fa-whatsapp text-success"></i></b>&nbsp;WhatsApp</h5>
                      </button>
                      <button class="btn btn-sm btn-default venta_concluida_por">
                      <h5><i class="fa fa-car-on text-primary"></i>&nbsp;Visita</h5>
                      </button>
                      <button class="btn btn-sm btn-default venta_concluida_por">
                      <h5><i class="fa-solid fa-xmark text-primary"></i>&nbsp;No gestionado</h5>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="card_evidencias container-fluid"  style="display: none; margin-bottom: 10px;"  id="collapseExample">
                <h4 class="pc_evidencia">Haz clic sobre los recuadros y presiona ctrl+v</h4>
                <div class="row pc_evidencia">
                  <div class="col-xs-6 col-sm-4 col-lg-3 card_p1 card  " style="display: flex; align-items: center">
                    <div class="row m-2 botones_acction1 centro" style="display: none" >
                      <button class="btn btn-default download " id="button-download-1"><i class="fa fa-download m-1 text-success"></i></button>
                      <button class="btn btn-default delete " id="button-delete-1"><i class="fa fa-trash m-1 text-danger"></i></button>
                    </div>
                    <div class="row">
                      <div class="col-md-12 ">
                        <canvas class="canvas" id="evidencia1"></canvas>
                      </div>
                    </div>
                  </div>
                  <div class="col-xs-6 col-sm-4 col-lg-3 card_p2 card"  >
                    <div class="row m-2 botones_acction2 centro" style="display: none">
                      <button class="btn btn-default download " id="button-download-2"><i class="fa fa-download m-1 text-success"></i></button>
                      <button class="btn btn-default delete " id="button-delete-2"><i class="fa fa-trash m-1 text-danger"></i></button>
                    </div>
                    <div class="row">
                      <div class="col-md-12 ">
                        <canvas class="canvas" id="evidencia2"></canvas>
                      </div>
                    </div>
                  </div>
                  <div class="col-xs-6 col-sm-4 col-lg-3 card_p3 card" >
                    <div class="row m-2 botones_acction3 centro"  style="display: none">
                      <button class="btn btn-default download " id="button-download-3"> <i class="fa fa-download m-1 text-success"></i> </button>
                      <button class="btn btn-default delete " id="button-delete-3"> <i class="fa fa-trash m-1 text-danger"></i> </button>
                    </div>
                    <div class="row">
                      <div class="col-md-12 ">
                        <canvas class="canvas" id="evidencia3"></canvas>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row movil_evidencia">
                  <div class="col-md-4">
                    <div id="div_input_file_img_env1" class="row" style="display: none"  >
                      <div class="col-md-12">
                        <label>Evidencia 1</label>
                        <input type="file" id="input_file_img_env1" onChange="previwImage('#input_file_img_env1','evidencia1',event)" class="form-control">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div id="div_input_file_img_env2" accept="image/*" class="row" style="display: none"  >
                      <div class="col-md-12">
                        <label>Evidencia 2</label>
                        <input type="file" accept="image/*" id="input_file_img_env2" onChange="previwImage('#input_file_img_env2','evidencia2',event)"  class="form-control">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div id="div_input_file_img_env3" class="row" style="display: none"  >
                      <div class="col-md-12">
                        <label>Evidencia 3</label>
                        <input type="file"  accept="image/*" id="input_file_img_env3" onChange="previwImage('#input_file_img_env3','evidencia3',event)"  class="form-control">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group row">
                  <div class="col-xs-3 col-sm-3 col-md-2 text-danger"> *Contestó? </div>
                  <div class="col-xs-9 col-sm-9 col-md-10 btns-contesto">
                    <div class="btn-group btn-group-md " role="group" aria-label="...">
                      <button class="btn btn-sm btn-default m-1 btn-contesto">Si</button>
                      <button class="btn btn-sm btn-default m-1 btn-contesto">No</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group row">
                  <div class="col-xs-3 col-sm-3 col-md-2 text-danger"> *Hubo contacto? </div>
                  <div class="col-xs-3 col-sm-3 col-md-3">
                    <div class="btn-group btn-group-md hubo_contacto" role="group" aria-label="...">
                      <button class="btn btn-sm btn-default m-1 btn-hubo-contacto" disabled>Si</button>
                      <button class="btn btn-sm btn-default m-1 btn-hubo-contacto" disabled>No</button>
                    </div>
                  </div>
                  <div class="col-xs-6 col-sm-6 col-md-7 "> <span >
                    <div class="">
                      <label class="text-danger" id="label_nombre_contacto"  style="display: none">*Obligatorio</label>
                      <input class="form-control" id="nombre_contacto"  type="text" placeholder="Nombre contacto">
                    </div>
                    <div class="section-comercial" style="margin: 5px">
                      <div class="btn-group-sm row" id="btn-tomar-pedido" style="display: none">
                        <div class="col-sm-6">
                          <button class="btn btn-danger" disabled id="abrir-pw-pedido"> <i class="fa fa-shopping-cart m-1" style="margin: 4px"></i>Tomar pedido(No disponible) </button>
                        </div>
                        <div class="col-sm-6">
                          <button class="btn btn-warning" id="abrir-pw-cotizacion"><i class="fa fa-file m-1" style="margin: 4px"></i>Cotización</button>
                        </div>
                      </div>
                    </div>
                    </span> </div>
                </div>
              </div>
            </div>
            <div class="row section-comercial">
              <div class="col-md-12">
                <div class="form-group row">
                  <div class="col-xs-3 col-sm-3 col-md-2 text-danger"> *Hubo venta? </div>
                  <div class="col-xs-9 col-sm-9 col-md-10">
                    <div class="btn-group btn-group-md hubo_venta" role="group" aria-label="...">
                      <button class="btn btn-sm btn-default m-1 btn-hubo-venta" disabled>Si</button>
                      <button class="btn btn-sm btn-default m-1 btn-hubo-venta" disabled>No</button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-12 opciones_hubo_venta" style="display: none">
                <div class="row ">
                  <div class="col-md-12">
                    <div class="form-group row row_valor_venta" style="display: none">
                      <div class="col-xs-3 col-sm-3 col-md-2 "> Venta realizada </div>
                      <div class="col-xs-9 col-sm-9 col-md-10" >
                        <input type="text" id="valor_pedidos_tomados" readonly value="0" class="form-control-plaintext">
                        <br>
                        <span class="alert-danger text-danger" style="display: none">El valor mostrado corresponde a los pedidos montados por tú usuario </span> </div>
                    </div>
                  </div>
                </div>
                <div class="form-group row row_motivo_no_venta" style="display: none">
                  <div class="col-xs-3 col-sm-3 col-md-2"> Motivo </div>
                  <div class="col-xs-9 col-sm-9 col-md-10">
                    <select class="form-control" id="motivo_no_venta" style="width: 100%">
                      <!-- <option value="">Seleccione</option>
					 <option value="1">No da explicación</option>
					 <option value="2">No se logra contacto directo con el propietario o encargado de las compras</option>
					 <option value="3">No ha recibido visita del vendedor</option>
					 <option value="4">Temas de Cartera</option>
					 <option value="5">Precios Altos</option>
					 <option value="6">Aplaza Pedido</option>
					 <option value="7">No tiene Faltantes</option>
					 <option value="8">PQRSF Sin resolver</option>
					 <option value="9">Pedido pendiente de entrega</option>
					 <option value="10">Demoran demasiado en las entregas</option>
					 <option value="11">Ya hizo pedido HOY a la empresa</option>
					 <option value="12">Hizo Pedido a otro proveedor</option>
					 <option value="13">La gestión es por Cartera</option>
					 <option value="14">La gestión es por Pos venta</option>
					 <option value="15">Cotización</option>
					 <option value="16">Tomo pedido por web</option>
					 <option value="17">No habia inventario</option>
					 <option value="19">Monto flete</option>
					 <option value="18">Otro</option>-->
                    </select>
                  </div>
                </div>
                <div class="form-group row row_motivos_cartera" style="display: none">
                  <div class="col-xs-3 col-sm-3 col-md-2"> Motivos por cartera </div>
                  <div class="col-xs-9 col-sm-9 col-md-10">
                    <select class="form-control" id="motivo_no_venta_cartera" style="width: 100%" disabled>
                        <option value="">Seleccione</option>
                        <option value="1">SALDO VENCIDO</option>
                        <option value="2">CUPO EXCEDIDO</option>
                        <option value="3">PENDIENTE TRAMITE DOCUMENTOS</option>
                        <option value="4">OTRAS CAUSAS DE CARTERA</option>
                        <option value="5">NO CONTACTADO</option>
                        <option value="6">RENUENTE</option>
                        <option value="7">SE REPORTA ESTADO DE CUENTA</option>
                        <option value="8">CONCILIACION DE CARTERA</option>
                        <option value="9">CONCILIACION DE UN PAGO</option>
                        <option value="10">SE DEJO MENSAJE</option>
                        <option value="11">VOLVER A LLAMAR</option>
                        <option value="12">NO TIENE COMO PAGAR</option>
                        <option value="13">REPORTAR CIFIN</option>
                        <option value="14">PASAR A COBRO PREJURIDICO</option>
                        <option value="15">PASAR A COBRO JURIDICO</option>
                        <option value="16">COMPROMISO DE PAGO</option>
                        <option value="17">SEGUIMIENTO COMPROMISO DE PAGO INCUMPLIDO</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row row_motivos_cartera_saldo" style="display: none">
                  <div class="col-xs-3 col-sm-3 col-md-2"> Por saldo vencido </div>
                  <div class="col-xs-9 col-sm-9 col-md-10">
                    <select class="form-control" id="motivo_no_venta_cartera_saldo" style="width: 100%" disabled>
                      <option value="">Seleccione</option>
                      <option value="1">Solicita acuerdo de pago</option>
                      <option value="2">No tiene forma de pagar</option>
                      <option value="3">Solicita estado de cartera</option>
                      <option value="4">Pago por  programar</option>
                      <option value="5">Pago ya realizado</option>
                      <option value="6">Otro</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            
            <!--  POS VENTA -->
            <div class="row section-comercial">
              <div class="col-md-5">
                <div class="row">
                  <div class="col-md-12">
                    <h4 class="text-center alert alert-default"><!--<i class="fa fa-phone" aria-hidden="true"></i>&nbsp;--> <img id="ImgVentas" src="../resources/icons/ProgVentas.png" width="35" height="35" title="Sin comentarios" align="absmiddle" onClick="Comentario('V');">PosVenta</h4>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <h5>Factura para realizar pos venta</h5>
                    <div >
                      <table class="form" cellpadding="6" cellspacing="0" border="0" width="100%" id="table-list-facturas">
                        <thead class="bg-primary">
                          <tr>
                            <th>Numero</th>
                            <th>Fecha</th>
                            <th>Valor</th>
                            <th></th>
                            <th>PosVenta</th>
                          </tr>
                        </thead>
                        <tbody>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="row " style="margin-top: 8px">
                  <div class="col-md-12">
                    <div class="form-group row">
                      <div class="col-xs-7 col-sm-6 col-md-6 " style="text-align: left">
                        <label>No hubo POS-VENTA</label>
                      </div>
                      <div class="col-xs-5 col-sm-5 col-md-5 text-danger" style="text-align: left">
                        <input class="form-checkbox checkbox" id="no-pos-venta" type="checkbox">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-md-6 text-danger"> *LLego en el tiempo acordado? </div>
                  <div class="col-xs-6 col-sm-6 col-md-6 ">
                    <div class="btn-group btn-group-md btn-pos-llego-tiempo" role="group" aria-label="...">
                      <button class="btn btn-default btn-pos btn-icon-fa"  title="No responde"> <i class="fa-sharp fa-solid fa-face-meh-blank text-warning"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa"title="Si"> <i class="fa-solid fa-face-smile text-success"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa" title="No"> <i class="fa-solid fa-face-angry text-danger"></i> </button>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-md-6 text-danger"> *Lo facturado llego completo? </div>
                  <div class="col-xs-6 col-sm-6 col-md-6">
                    <div class="btn-group btn-group-md btn-pos-llego-completo" role="group" aria-label="...">
                      <button class="btn btn-default btn-pos btn-icon-fa"  title="No responde"> <i class="fa-sharp fa-solid fa-face-meh-blank text-warning"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa" title="Si"> <i class="fa-solid fa-face-smile text-success"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa" title="No"> <i class="fa-solid fa-face-angry text-danger"></i> </button>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-md-6 text-danger"> *LLego al precio acordado? </div>
                  <div class="col-xs-6 col-sm-6 col-md-6 ">
                    <div class="btn-group btn-group-md btn-pos-precio" role="group" aria-label="...">
                      <button class="btn btn-default btn-pos btn-icon-fa" title="No responde"> <i class="fa-sharp fa-solid fa-face-meh-blank text-warning"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa" title="Si"> <i class="fa-solid fa-face-smile text-success"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa" title="No"> <i class="fa-solid fa-face-angry text-danger"></i> </button>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-6 col-sm-6 col-md-6 text-danger"> *LLego en buen estado? </div>
                  <div class="col-xs-6 col-sm-6 col-md-6 ">
                    <div class="btn-group btn-group-md btn-pos-buen-estado" role="group" aria-label="...">
                      <button class="btn btn-default btn-pos btn-icon-fa"  title="No responde"> <i class="fa-sharp fa-solid fa-face-meh-blank text-warning"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa"  title="Si"> <i class="fa-solid fa-face-smile text-success"></i> </button>
                      <button class="btn btn-default btn-pos btn-icon-fa"  title="No"> <i class="fa-solid fa-face-angry text-danger"></i> </button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-7">
                <div class="col-md-12">
                  <h4 class="text-center alert alert-default"><!--<i class="fa fa-phone" aria-hidden="true"></i>&nbsp;--> <img id="ImgVentas" src="../resources/icons/monitoreo.png" width="35" height="35" title="Sin comentarios" align="absmiddle" >Su nivel de satisfacción con relación a:</h4>
                </div>
                <div class="form-group row">
                  <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="title_surtido"> Surtido </div>
                  <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                    <div class="" role="group" aria-label="...">
                      <select id="g_surtido" class="form-control btn-pos2">
                        <option value="N" selected>N/R</option>
                        <option value="E">Excelente</option>
                        <option value="B">Bueno</option>
                        <option value="R">Regular</option>
                      </select>
                      <input type="text" id="t_surtido" class="form-control" maxlength="30" placeholder="Comentario Surtido">
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="title_servicio"> Servicio </div>
                  <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                    <div class=" " role="group" aria-label="...">
                      <select id="g_servicio" class="form-control btn-pos2">
                        <option value="N" selected>N/R</option>
                        <option value="E">Excelente</option>
                        <option value="B">Bueno</option>
                        <option value="R">Regular</option>
                      </select>
                      <input type="text" id="t_servicio" class="form-control" maxlength="30" placeholder="Comentario Servicio">
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="title_precio"> Precio </div>
                  <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                    <div class="" role="group" aria-label="...">
                      <select id="g_precio" class="form-control btn-pos2">
                        <option value="N" selected>N/R</option>
                        <option value="E">Excelente</option>
                        <option value="B">Bueno</option>
                        <option value="R">Regular</option>
                      </select>
                      <input type="text" id="t_precio" class="form-control" maxlength="30" placeholder="Comentario Precio">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <hr>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group row">
                  <?php

                  if ( $_SESSION[ "ses_RolesId" ] == 17 || $_SESSION[ "ses_RolesId" ] == 72 ) {
                    echo '<div class="col-xs-4 col-sm-4 col-md-4 text-danger">*Se logró el objetivo de cartera ?';
                  } else {
                    echo '<div class="col-xs-4 col-sm-4 col-md-4 text-danger">*Se logró el objetivo de ventas? ';
                  }
                  ?>
                </div>
                <div class="col-xs-8 col-sm-8 col-md-8 ">
                  <div class="btn-group btn-group-sm logro_objetivo" role="group" aria-label="...">
                    <button class="btn btn-sm btn-default m-1 btn-logro-objetivo" >Si</button>
                    <button class="btn btn-sm btn-default m-1 btn-logro-objetivo" >No</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="form-group row">
              <div class="col-md-12">
                <div class="col-xs-4 col-sm-4 col-md-4"> Se invito a evento comercial? </div>
                <div class="col-xs-8 col-sm-8 col-md-8 ">
                  <div class="btn-group btn-group-sm invito_evento" role="group" aria-label="...">
                    <button class="btn btn-sm btn-default m-1 btn-invito_evento">Si</button>
                    <button class="btn btn-sm btn-default m-1 btn-invito_evento">No</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!--  ENCUESTA -->
          <div class="row section-comercial"> 
            <!-- SUGERENCIA DE REFERENCIAS -->
            
            <div class="row">
              <div class="col-md-12 ">
                <h4 class="text-left alert alert-default "><i class="fa fa-box-open"></i> &nbsp;Productos-sugeridos-codificacion</h4>
              </div>
            </div>
            <div class="row row_productos_sugeridos">
              <div  class="padre col-md-12">
                <div class="col-xs-12 col-sm-4 col-md-4 colum-1 " >
                  <input type="text" class="form-control cl_prod_sug">
                </div>
                <div class="col-xs-12 col-sm-3 col-md-3 colum-2">
                  <select name="" class="form-control cl_prod_sug">
                    <option value="CAJA">CAJA</option>
                    <option value="TABLETA">TABLETA</option>
                    <option  value="JARABE">JARABE</option>
                    <option  value="CAPSULA">CAPSULA</option>
                    <option  value="SACHET">SACHET</option>
                    <option  value="FRASCO">FRASCO</option>
                    <option  value="UNGUENTO">UNGUENTO</option>
                    <option  value="AMPOLLA">AMPOLLA</option>
                    <option  value="TUBO">TUBO</option>
                    <option  value="OTRO">OTRO</option>
                  </select>
                </div>
                <div class="col-xs-12 col-sm-3 col-md-3 colum-3" >
                  <input type="text" class="form-control laboratorio cl_prod_sug" >
                </div>
                <div class="col-xs-12 col-sm-2 col-md-2 colum-4">
                  <button class="btn btn-sm btn-default add-productos-sug cl_prod_sug" onClick="addFilaProductosSugeridos(this)" ><i class="fa fa-plus text-info"></i></button>
                </div>
              </div>
            </div>
            <hr>
          </div>
          <div class="row">
            <div class="col-md-12">
              <h4 class="text-center alert alert-default"><!--<i class="fa fa-credit-card-alt " aria-hidden="true"></i>&nbsp;--><img id="ImgCartera" title="Sin comentarios" src="../resources/icons/ProgCartera.png" width="35" height="35" align="absmiddle" onClick="Comentario('C');">CARTERA</h4>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <div class="col-xs-3 col-sm-3 col-md-2">Objetivo</div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <textarea class="form-control" id="g_obj_car"></textarea>
                  <button type="button" class="btn btn-warning btn-sm" id="btn-upd-obj-car"> <span class="glyphicon glyphicon-flash" aria-hidden="true"></span> Actualizar solo objetivo </button>
                </div>
              </div>
              <br>
            </div>
            <div class="col-md-12">
              <div class="form-group row row_motivos_cartera2" >
                <div class="col-xs-3 col-sm-3 col-md-2"> Motivos por cartera </div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <select class="form-control" id="g_cartera" disabled>
                        <option value="">Seleccione</option>
                        <option value="1">SALDO VENCIDO</option>
                        <option value="2">CUPO EXCEDIDO</option>
                        <option value="3">PENDIENTE TRAMITE DOCUMENTOS</option>
                        <option value="4">OTRAS CAUSAS DE CARTERA</option>
                        <option value="5">NO CONTACTADO</option>
                        <option value="6">RENUENTE</option>
                        <option value="7">SE REPORTA ESTADO DE CUENTA</option>
                        <option value="8">CONCILIACION DE CARTERA</option>
                        <option value="9">CONCILIACION DE UN PAGO</option>
                        <option value="10">SE DEJO MENSAJE</option>
                        <option value="11">VOLVER A LLAMAR</option>
                        <option value="12">NO TIENE COMO PAGAR</option>
                        <option value="13">REPORTAR CIFIN</option>
                        <option value="14">PASAR A COBRO PREJURIDICO</option>
                        <option value="15">PASAR A COBRO JURIDICO</option>
                        <option value="16">COMPROMISO DE PAGO</option>
                        <option value="17">SEGUIMIENTO COMPROMISO DE PAGO INCUMPLIDO</option>
                  </select>
                </div>
              </div>
              <div class="form-group row row_motivos_cartera_saldo2" style="display:none ">
                <div class="col-xs-3 col-sm-3 col-md-2"> Por saldo vencido </div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <select class="form-control form-select" id="g_cartera_saldos" disabled>
                    <option value="">Seleccione</option>
                    <option value="1">Solicita acuerdo de pago</option>
                    <option value="2">No tiene forma de pagar</option>
                    <option value="3">Solicita estado de cartera</option>
                    <option value="4">Pago por  programar</option>
                    <option value="5">Pago ya realizado</option>
                    <option value="6">Otro</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group row">
                <div class="col-xs-3 col-sm-3 col-md-2">Logro</div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <textarea class="notas form-control" id="g_log_car"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <h4 class="text-center alert alert-default"><!--<i class="fa fa-book" aria-hidden="true"></i>-->&nbsp;<img id="ImgJuridica" src="../resources/icons/ProgJuridica.png" title="Sin comentarios" width="35" height="35" align="absmiddle" onClick="Comentario('J');">JURIDICA</h4>
            </div>
            <div class="col-md-12">
              <div class="form-group row">
                <div class="col-xs-3 col-sm-3 col-md-2">Objetivo juridica</div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <textarea class="form-control" id="g_obj_jur" ></textarea>
                  <button type="button" class="btn btn-warning btn-sm" id="btn-upd-obj-jur"> <span class="glyphicon glyphicon-flash" aria-hidden="true"></span> Actualizar solo objetivo </button>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group row">
                <div class="col-xs-3 col-sm-3 col-md-2">Logro</div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <textarea class="form-control notas" id="g_log_jur" ></textarea>
                </div>
              </div>
              <hr>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <div class="col-xs-3 col-sm-3 col-md-2">
                  <label>Nota general</label>
                </div>
                <div class="col-xs-9 col-sm-9 col-md-10">
                  <textarea class="form-control" id="g_nota_general" cols="10" rows="4"></textarea>
                </div>
              </div>
              <br>
            </div>
          </div>
        </div>
        <div id="menu1" class="tab-pane fade">
          <h4>Productos mas comprados(top 20)</h4>
          <p>
          <div class="alert alert-info load_gfx_top_productos" style="display: none">Cargando...</div>
          <canvas id="gfx_top_productos"></canvas>
          </p>
          <h4>Promedio de compra mes a mes(ultimos 12 meses)</h4>
          <p>
          <div class="alert alert-info load_gfx_compras_mes" style="display: none">Cargando...</div>
          <canvas id="gfx_compras_mes"></canvas>
          </p>
          <h4> Contacto real  semana a semana</h4>
          <p >
          <div class="alert alert-info load_gfx_programacion_mes" style="display: none">Cargando...</div>
          <canvas id="gfx_programacion_mes"></canvas>
          </p>
        </div>
        <div id="menu2" class="tab-pane fade">
          <h3>Presupuesto cartera</h3>
          <p>
          <table class="table table-striped">
          </table>
          </p>
        </div>
      </div>
    </div>
    <!-- MODAL BODY --> 
  </div>
</div>
</div>
<div id="ModalAddClietne" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">CLIENTES NO CREADOS</h4>
      </div>
      <div class="modal-body"> 
        <!-- Modal Cuerpo-->
        <table class="form" width="100%">
          <tr>
          <thead>
          <th colspan="2"></th>
            </thead>
          </tr>
          <tr>
            <td>TELEFONO</td>
            <td><input type="text" class="form-control" id="ImpTelefono" maxlength="13" onKeyPress="return vnumeros(event)"  /></td>
          </tr>
          <tr>
            <td>CLIENTE</td>
            <td><input type="text" class="form-control" id="ImpCliente" /></td>
          </tr>
          <tr>
            <td>DIRECCION</td>
            <td><input type="text" class="form-control" id="ImpDireccion"/></td>
          </tr>
          <tr>
            <td>GESTIÓN</td>
            <td><textarea t class="form-control" id="ImpGestion" cols="50%" rows="4" ></textarea></td>
          </tr>
        </table>
        <!-- Modal Cuerpo--> 
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="insert">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div id="ModalSearchCliente" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">CLIENTES</h4>
      </div>
      <div class="modal-body" >
        <div id="modal_clientes"></div>
        <!-- Modal Cuerpo-->
        <table class="form" width="100%">
          <tr>
          <thead>
          <th >SAP</th>
            <th>RAZON SOCIAL</th>
            <th  style="display:none">NIT</th>
            <th>ULT PROG</th>
            <th>CANT MES</th>
            </thead>
          </tr>
          <tbody id="ListaClientes">
          </tbody>
        </table>
        <!-- Modal Cuerpo--> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!--INICIO MODAL DE GESTION DE GEOREFERENCIACION------>
<div id="ModalGeoreferencia" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg dialog-gestion"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">GEOREFERENCIACIÓN DE VISITA</h4>
      </div>
      <div class="modal-body">
        <div id="Notificacion" class="alert alert-warning" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only">INFO : </span>LA PROGRAMACIÓN CON GESTIÓN VIRTUAL NO TIENE EN CUENTA LA GEOLOCALIZACIÓN. </div>
        <input type="hidden" id="CoordCli" class="form-control" readonly disabled>
        <input type="hidden" id="CoordVis" class="form-control" readonly disabled>
        <table class="form" width="100%">
          <thead>
          </thead>
          <tbody>
            <tr>
              <th colspan="3">UBICACIÓN CLIENTE</th>
            </tr>
            <tr>
              <td>LATITUD - LONGITUD</td>
              <td id="latcli"></td>
              <td id="loncli"></td>
              <td align="center"><button type="button" class="btn btn-default btn-sm" aria-label="Left Align" onClick="VerMapa('C')"> <img src="https://maps.google.com/mapfiles/ms/icons/red-dot.png" width="16" height="16"> </button></td>
            </tr>
            <tr>
              <th colspan="3">UBICACIÓN VISITA</th>
            </tr>
            <tr>
              <td>LATITUD - LONGITUD</td>
              <td id="latvis"></td>
              <td id="lonvis"></td>
              <td align="center"><button type="button" class="btn btn-default btn-sm" aria-label="Left Align" onClick="VerMapa('V')"> <img src="https://maps.google.com/mapfiles/ms/icons/green-dot.png" width="16" height="16"> </button></td>
            </tr>
            <tr>
              <th colspan="4">ESTADO</th>
            </tr>
            <tr>
              <td>DIFERENCIA DISTANCIA</td>
              <td colspan="3" id="gdiferencia"></td>
            </tr>
            <tr>
              <td>ESTADO</td>
              <td colspan="3" id="gestado"></td>
            </tr>
            <tr>
              <td colspan="4" align="center"><hr>
                <button type="button" class="btn btn-info btn-sm" aria-label="Left Align" onClick="ActualizarCoordenadas()"> SOLICITAR ACTUALIZACIÓN DE COORDENADAS DE CLIENTE SEGÚN VISITA ACTUAL </button>
                <hr></td>
            </tr>
          </tbody>
        </table>
        <div id="MapaGoogle" style="width: 100%; height: 350px;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!--FIN MODAL DE GESTION DE GEOREFERENCIACION------>
</body>
</html>