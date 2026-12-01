<?php 
 /*DESARROLLADO POR ING CRISTIAN BULA 12-08-2020*/
  header("Cache-Control: no-cache, must-revalidate");
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); 
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Aviso de devoluciones SAP</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" > 


<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/AvisoDevolucion.js?<?php  echo(rand()); ?>"></script>  
<style>
 .Seleccion{
	 background-color:#ebccd1;
 }
 .fullscreen-modal .modal-dialog {
  margin: 0;
  margin-right: auto;
  margin-left: auto;
  width: 100%;
}
@media (min-width: 768px) {
  .fullscreen-modal .modal-dialog {
    width: 850px;
  }
}
@media (min-width: 992px) {
  .fullscreen-modal .modal-dialog {
    width: 970px;
  }
}
@media (min-width: 1200px) {
  .fullscreen-modal .modal-dialog {
     width: 1400px;
  }
}
.swal2-container{
	z-index: 99999;
}	
	
</style>
</head>
<body>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
 <input type="hidden" id="RolId" value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];}?>" readonly>
 <input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
        <div class="panel with-nav-tabs panel-info">
            <div class="panel-heading">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#dvClientes" data-toggle="tab">Cliente</a></li>
                <li class="disabled disabledTab" id="liFactura"><a href="#dvFactura" id="btnFactura">Facturas</a></li>
                <li id=""><a href="#dvGestion" id="btnGestion" data-toggle="tab">Gestión</a></li>     
            </ul>
            </div>
            <div class="panel-body">
            <div class="tab-content">
                <div class="tab-pane fade in active" id="dvClientes">
                   <div class="panel panel-info">
                   <div class="panel-heading">SELECCIÓN DE CLIENTE</div>
                    <table id="" class="form" width="100%" align="center">
                        <tbody>

                         <tr> 
                          <td>Cliente</td>
                          <td><input type="text" id="txt_cliente" class="form-control" placeholder="Busqueda de clientes" tabindex="1"></td>
                         </tr> 
                          <tr>
                          <td>Codigo SAP</td>
                          <td><input type="text" id="txt_codigoSap" class="form-control" readonly></td>
                         </tr>
                         <tr>
                          <td>Nit</td>
                          <td><input type="text" id="txt_nit" class="form-control" readonly></td>
                         </tr>
                          </tr>
                          <td>Dirección</td>
                          <td><input type="text"id="txt_dir" class="form-control" readonly></td>
                         </tr>
                         <tr> 
                          <td>Telefono</td>
                          <td><input type="text" id="txt_tel" class="form-control" readonly></td>
                         </tr>
                         <tr>
                          <td>Email</td>
                          <td><input type="text" id="txt_mail" class="form-control" readonly></td>
                         </tr>
                         <tr>
                          <td>Factura</td>
                          <td><input type="text" id="txt_factura" class="form-control" readonly></td>
                         </tr>
					     <tr>
                          <td>Número Aprobación PQRS</td>
                          <td><select id="txt_pqrs" class="form-control" readonly></select></td>
                         </tr>
						 <tr>
							 <td>Oficina</td>
							 <td>
							 	<select class="form-control" id="Oficinas">
								</select>
							 </td>
						 </tr>
                         <tr>
                           <td colspan="2">
                            <button type="button" class="btn btn-success" id="btnConsultar" onClick="ConsultarFactura();">
                              <span class="glyphicon glyphicon-search" aria-hidden="true"></span> Consultar
                            </button>
                            <button type="button" class="btn btn-default" id="btnLimpiar" onClick="Limpiar();">
                              <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Nuevo
                            </button>         
                           </td>
                         </tr>
                        </tbody>
                       </table>
                     </div>                       
                </div> <!--DIV CLIENTES-->
                <div class="tab-pane fade in" id="dvFactura">
                    <div class="panel panel-info">
                      <div class="panel-heading">SELECCIÓN DE MATERIALES</div>
                      <table class="form" width="100%">
                      <tbody>
                      <tr>	
                        <td colspan="2">
                          <input type="text" placeholder="Filtro de búsqueda" size="60" class="form-control" id="filtro" name="filtro">
                        </td>
                      </tr>
                      <tr> 
                        <td><b>SUBTOTAL</b></td>
                        <td><input type="text" id="TxtSubtotal" class="form-control" readonly></td>
                      </tr>
                      <tr> 
                        <td><b>IVA</b></td>
                        <td><input type="text" id="TxtIva" class="form-control" readonly></td>
                      </tr>
                      <tr> 
                        <td><b>TOTAL</b></td>
                        <td><input type="text" id="TxtTotal" class="form-control" readonly></td>
                      </tr>
                      <tr>
                        <td colspan="2">
                          <textarea class="notas" id="NotasAviso"></textarea>
                        </td>
                      </tr>
                      <tr>
                        <td colspan="2">
                          <button type="button" class="btn btn-success" id="btnConfirmar" onClick="Confirmar();">
                              <span class="glyphicon glyphicon-flag" aria-hidden="true"></span> Confirmar
                          </button>
                        </td>
                      </tr>
                      </tbody>
                      </table>
                      <div class="modal-body" id="DetalleModalFactura"></div>
                    </div>
                </div>
                <div class="tab-pane fade in" id="dvGestion">
                 <table width="100%">
                   <tr>
                       <td width="80%"><input type="text" placeholder="Filtro de búsqueda" class="form-control" id="filtro2" name="filtro2"></td>
                       <td><select id="MultiMes" class="form-control"></select></td>
                       <td><select id="MultiAnio" class="form-control"></select></td>
                   </tr>
                 </table>
                 </br>
                 <div id="dvResultAvisos" style="overflow-y:scroll; overflow-x:hidden; height:500px;">
                 </div>
                </div>
            </div>
            </div>
        </div>
    <!--MODAL DE SELECCION DE FACTURA-->
    <div class="modal fullscreen-modal fade bd-example-modal-lg" id="ModalDetalleAviso" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <!--<div id="ModalDetalleAviso" class="modal fade bd-example-modal-lg" role="dialog">-->
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">DETALLE DE AVISO</h4>               
              </div>               
              <div class="modal-body">  
              <input type="text" id="TxtIdModal"       class="form-control" readonly>
              <table width="100%" class="form">
               <thead>
                <tr>
                 <th width="5%">ESTADO</th>
                 <th>USUARIO</th>
                 <th>FECHA</th>
                </tr>
               </thead>
                <tr>
                 <td>
                    <button class="btn btn-warning btn-xs" type="button">
                       <span class="glyphicon glyphicon-hand-right" aria-hidden="true"></span>
                     </button>
                 </td>               
                 <td id="TxtSolicitaModal"></td>                
                 <td id="TxtSolicitaFechaModal"></td>
                </tr>
                <tr>
                 <td>
                   <button class="btn btn-success btn-xs" type="button">
                      <span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
                   </button>
                 </td>               
                 <td id="TxtAutorizaModal"></td>                
                 <td id="TxtAutorizaFechaModal"></td>
                </tr>
                <tr>
                 <td>
                   <button class="btn btn-danger btn-xs" type="button">
                     <span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>
                   </button>
                 </td>               
                 <td id="TxtRechazaModal"></td>                
                 <td id="TxtRechazaFechaModal"></td>
                </tr>
                <tr>
                 <td colspan="3"> <textarea class="notas" id="NotasAvisoDetalle" readonly></textarea></td>
                </tr>
              </table>   
              <div id="DetalleModalAviso"></div>
              </div>
              <div class="modal-footer">
                <button  type="button" class="btn btn-danger"  onClick="UpdateAviso('R');" id="btnRechaAviso">Rechazar</button>
                <button type="button" class="btn btn-success" onClick="UpdateAviso('A');" id="btnAutorizarAviso">Autorizar</button>
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div> 
        
       <!--MODAL DE SELECCION DE FACTURA-->  
       <div id="Bloquear" style="display:none;"></div>  
       <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
       <!--MODAL DE VISUALIZACION DE PDF-->  
       <div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
       <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">VISUALIZAR AVISO DE DEVOLUCION</h4>
          </div>
          <div class="modal-body" id="ContenidoPDF">              
          </div>
          <div class="modal-footer">
           <div class="btn-group" role="group" aria-label="...">
            <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Cerrar</button>
           </div>
          </div>
        </div>
      </div>
    </div>
</body>
</html>
