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
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script> 
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../controllers/Puntos_pw.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>


<!------------------------------------------------------------------------------------------------------------------>
<title>Puntos pw</title>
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
.ui-datepicker-calendar {
    display: none;
}.btn-disabled {
    opacity: 0.5;
    pointer-events: none;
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
      <li class="active"><a href="#DvFormConsultaBoletas" data-toggle="tab">Consulta boleteria</a></li>
      <li id="btnGestion"><a href="#DvCrearSorteo" data-toggle="tab">Crear Sorteo <span class="badge table-danger" id="n_prog">0</span></a></li>
     </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane fade in active" id="DvFormConsultaBoletas">
        <table class="form" align="center" width="100%">
          <thead>
            <tr>
              <td colspan="2" align="center"><div id="Notificacion" class="alert alert-danger" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only">Error:</span>LOS DATOS SUMINISTRADOS VIENEN DE SAP. </div></td>
            </tr>
          </thead>
          <thead>
            <tr>
              <th align="center" colspan="2">Filtro de Consulta</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Organizacion</td>
              <td ><select name="select_org" id="select_org" class="form-control">
                  <option value="1000">MULTIDROGAS</option>
                  <option value="2000">ROMA</option>
                </select></td>  
            <tr>
              <td>Fecha Evento</td>
              <td ><input type="text" class="form-control"  id="fhIni" readonly  /></td>       
             </tr> 
            <tr>
              <td>  <button onclick="Listar_sorteos()" class="btn btn-primary mb-3">Listar Sorteos</button>  </td>
              
            </tr>   
          <thead>
            <tr>
              <th align="center" colspan="2">Sorteos</th>
            </tr>
          </thead>
          <table class="table table-bordered hide" id="sorteosTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sorteo</th>
                    <th>Fecha Inicial</th>
                    <th>Fecha Final</th>
                    <th>ORGANIZACION</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id='sorteosTable'> 
                <!-- Datos serán insertados aquí -->
            </tbody> 
        </table>
        
        <table class="table table-bordered hide" id="sorteosTableDetalleEncabezado">
            <thead>
                <tr>
                    <th>SORTEO</th>
                    <th>CODIGO_SAP</th>
                    <th>NOMBRE</th>
                    <th>COMPRAS REALIZADAS</th>
                    <th>BOLETAS</th>
                </tr>
            </thead> 
            <tbody id='sorteosTableDetalle'>
                <!-- Datos serán insertados aquí -->
            </tbody>
        </table> 
          </tbody>
          
        </table>
      </div>
      <div class="tab-pane fade" id="DvCrearSorteo">
        <div id="DvCrearSorteo" style="width: 100%">
            <table class="form" align="center" width="100%">
              <thead>
                <tr>
                  <td colspan="2" align="center"><div id="Notificacion" class="alert alert-danger" role="alert"> <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> <span class="sr-only">Error:</span>CREAR NUEVO SORTEO</div></td>
                </tr>
              </thead>
              <thead>
                <tr>
                  <th align="center" colspan="2">CREAR</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Organizacion</td>
                  <td ><select name="select_org2" id="select_org2" class="form-control">
                      <option value="1000">MULTIDROGAS</option>
                      <option value="2000">ROMA</option>
                    </select></td>   
                <tr>
                  <td>Fecha Inicio</td>
                  <td ><input type="text" class="form-control"  id="fhIni2" readonly  /></td> 
                </tr> 
                <tr>
                  <td>Fecha Final</td>
                  <td ><input type="text" class="form-control"  id="fhFin2" readonly  /></td> 
                </tr> 
                <tr>
                  <td>NOMBRE SORTEO</td>
                  <td ><input type="text" class="form-control"  id="nombre_sorteo"  /></td> 
                </tr>   
                <tr>
                  <td>NOMBRE SORTEO</td>
                  <td ><button onclick="Guardar_sorteo_nuevo()" class="btn btn-success mb-3">GUARDAR</button></td> 
                </tr>   
                
                </tbody> 
            </table>
        </div>
      </div>  
    </div>
  </div>
</div>     

<!--Modal de boletas-->	
<div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" id="ModalBoletas">
	  <div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<h5 class="modal-title">Impresión Boletas</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
			  <span aria-hidden="true">&times;</span>
			</button>
		  </div>
		  <div class="modal-body" id="ModalBody" style="width: 100%; height: 400px;"></div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
		  </div>
		</div>
	  </div>
	</div>
<!--Modal de boletas-->	
<!--FIN MODAL DE GESTION DE GEOREFERENCIACION------>
</body>
</html>