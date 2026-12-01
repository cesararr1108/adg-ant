<?php  session_start(); ?>
<html>
<head> 
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Registros de cartas</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css" >
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css" >

<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js"></script>
<script type="text/javascript" src="../lib/js/FuncionesCalidad.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js"></script>
<script type="text/javascript" src="../resources/plugins/moment/moment.min.js"></script>

<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../controllers/CartaAprobacion.js?<?php rand();  ?>"></script>  
<style>
.swal2-popup {
  font-size: 1.3rem !important;
}
.modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}

	
.lds-ring {
  display: inline-block;
  position: relative;
  width: 30px;
  height: 30px;
}
.lds-ring div {
  box-sizing: border-box;
  display: block;
  position: absolute;
  width: 34px;
  height: 34px;
  margin: 8px;
  border: 3px solid #565656;
  border-radius: 50%;
  animation: lds-ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
  border-color: #565656 transparent transparent transparent;
}
.lds-ring div:nth-child(1) {
  animation-delay: -0.45s;
}
.lds-ring div:nth-child(2) {
  animation-delay: -0.3s;
}
.lds-ring div:nth-child(3) {
  animation-delay: -0.15s;
}
@keyframes lds-ring {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}
	
.list-group-item{
	border: none;
}
	.modal-footer{
		border: none
	}


</style>
<!------------------------------------------------------------------------------------------------------------------>
</head>
<body>
<input type="hidden" id="codigo_sap" value="<?php echo $_SESSION["ses_CodSap"]  ?>"  readonly>
<input type="hidden" id="num_ofi" value="<?php echo $_SESSION["ses_OfcVentas"]  ?>"  readonly>
<input type="hidden" id="num_org" value="<?php echo $_SESSION["ses_NumOrg"]  ?>"  readonly>
<input type="hidden" id="idUser" value="<?php echo $_SESSION["ses_Id"];  ?>"  readonly>
<input type="hidden" id="rol" value="<?php echo $_SESSION["ses_RolesId"];  ?>"  readonly>
</br>

	
	
<div class="modal fade " 
id="modal_detalle_sol" 
tabindex="-1" 
role="dialog"  
aria-hidden="true"
data-keyboard="false"
data-backdrop="static"
href="#"
	 style="z-index: 9999"
 >
  <div class="modal-dialog" style="color: " role="dialog">
    <div class="modal-content">
      <div class="modal-header text-center">
        Productos solicitud #<span id="id_sol"></span>
      </div>
      <div class="modal-body">
		 
         <div id="result_detalle"></div>
      </div>
      <div class="modal-footer">
		<a class="btn btn-danger"  data-dismiss="modal"  >Cerrar</a>
      </div>
    </div>
  </div>
</div>
		
	

<div class="modal fade " 
id="listadoErrores" 
tabindex="-1" 
role="dialog"  
aria-hidden="true"
data-keyboard="false"
data-backdrop="static"
href="#"
 >
  <div class="modal-dialog" style="color: " role="dialog">
    <div class="modal-content">
      <div class="modal-header text-center">
         Mensaje de validación
      </div>
      <div class="modal-body">
		 
         <div id="lis_msj"></div>
      </div>
      <div class="modal-footer">
		<a class="btn btn-danger"  data-dismiss="modal"  >Cerrar</a>
      </div>
    </div>
  </div>
</div>
	

<div class="modal fade " 
id="FinProceso" 
tabindex="-1" 
role="dialog"  
aria-hidden="true"
data-keyboard="false"
data-backdrop="static"
 >
  <div class="modal-dialog"  style="width: 50%" role="dialog">
    <div class="modal-content " style="width: 90%">
      <div class="card-title text-center"><h4>Estado de transacción</h4></div>
      <div class="modal-body">
		  <center>
			 <ul class="list-group" style=" width: 60%;">
				<li class="list-group-item list-group-item-1 text-left">
				   <div class="lds-ring" id="loading_save" style="padding-right: 50px; margin-bottom: 10px;"><div></div><div></div><div></div><div></div></div><span>Guardando registros</span> 
				</li>
				<li class="list-group-item list-group-item-2 text-left" >
				   <div class="lds-ring" id="loading_file" style="padding-right: 50px;margin-bottom: 10px;"><div></div><div></div><div></div><div></div></div> Subiendo archivo adjunto
				</li>
			  </ul>		  
		 </center>
      </div>
      <div class="modal-footer">
	   <center><a class="btn btn-success nuevo"  data-dismiss="modal" id="ok"  > Aceptar</a></center>	
      </div>
    </div>
  </div>
</div>	
	


<div class="modal fade " 
id="modalMotivoRechazo" 
tabindex="-1" 
role="dialog"  
aria-hidden="true"
data-keyboard="false"
data-backdrop="static"
 >
  <div class="modal-dialog"  style="width: 50%" role="dialog">
    <div class="modal-content " style="width: 90%">
 
      <div class="modal-body">
		
		  <textarea class="form-control" readonly id="div_motivo_rechazo"></textarea>
      </div>
      <div class="modal-footer">
	   <center><a class="btn btn-success nuevo"  data-dismiss="modal" id="ok"  > Aceptar</a></center>	
      </div>
    </div>
  </div>
</div>		
	
	
<div class="modal fade " 
id="ModalPendientes" 
tabindex="-1" 
role="dialog"  
aria-hidden="true"
data-keyboard="false"
data-backdrop="static"
 >
  <div class="modal-dialog modal-lg"   role="dialog">
    <div class="modal-content " >

      <div class="modal-body body-moda-pendientes" >

      </div>
      <div class="modal-footer">
	   <center><a class="btn btn-success nuevo"  data-dismiss="modal" id="ok"  > Aceptar</a></center>	
      </div>
    </div>
  </div>
</div>		
	
	
<div class="container-fluid">
	

	<h5 class=" text-center" role="alert" > SOLICITUD CARTA DE COMPROMISO </h5>

	<div  id="Formulario" class="container-fluid" >
	<div class="panel with-nav-tabs panel-info">
	<div class="panel-heading">			
	  <ul class="nav nav-tabs">
		<li id="btn1" class="active"><a href="#crear" data-toggle="tab"> <i class="glyphicon glyphicon-send m-1"></i> &nbsp;Nueva solicitud</a></li>
		<!--<li id="btn2"><a href="#pendientes" data-toggle="tab"> <i class="glyphicon glyphicon-question-sign m-1"></i>&nbsp;Pendientes <span class="badge bg-danger" style="background-color: #FD3639">0</span></a></li>-->  
		<li id="btn2"><a href="#buscar" data-toggle="tab"> <i class="glyphicon glyphicon-search m-1"></i>&nbsp;Buscar solicitudes</a></li>         
	   </ul>
	 </div>

	<div class="panel-body">
		<div class="tab-content">
			<div class="tab-pane fade in active" id="crear">
			   <table class="table table-sm tableHoverDisabled" cellpadding="5" cellspacing="0">
					 <tr>
						<td colspan="2" class="text-right" ><label > Fecha  </label><input id="fecha" value="<?php echo  date("d-m-Y H:m:i") ?>" class="form-control text-right" readonly type="text" />
						</td>
					  </tr>	
				  <tr>
					<td><label>Datos de usuario</label></td>
					<td>
						<div class="row">
						  <div class="col-md-4 col-sm-4">
							<label>Nombre de usuario:</label>
								<input value="<?php
										echo $_SESSION["ses_Usuario"];
										   ?>" type="text"class="form-control " id="usuario"  readonly >								
										</div>
										<div class="col-md-4 col-sm-4">
										  <label>Nit proveedor:</label>
										  <input id="nit"  class="form-control " type="text"
										  value=""   >

										</div>
										<div class="col-md-4 col-sm-4">
											<label>Proveedor:</label>
											<input class="form-control" id="proveedor" type="text" value="" readonly></div>
									</div>
									<div class="row">

										<div class="col-sm-4">
										  <label>Oficina:</label>
										  <select id="oficina" class="form-control"></select>
										</div>
										<div class="col-sm-4">
										  <label>Organización:</label>
										  <input class="form-control border-0" id="org" style="text"
												value="<?php
													    $org=$_SESSION["ses_NumOrg"];
													    $primer_digito=substr($org,0,1);
													   echo $primer_digito.'000';
													   
													   ?>" readonly
												 />
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<td>Observación</td>
								<td><textarea class="form-control alert-warning" id="observacion" rows="3"></textarea></td>
							</tr>
							<tr>
								<td><label>Anexo (Obligatorio)</label></td>
								<td><input type="file" class="form-control" value="" id="archivo"> </td>
							</tr>
							<tr>
								<td colspan="2">
									<button class="btn btn-sm btn-default nuevo"><i class="glyphicon glyphicon-unchecked"> </i>&nbsp;Nuevo</button>
									<button class="btn btn-sm btn-info text-right" id="guardar"><i class="glyphicon glyphicon-save m-2"></i> &nbsp;Guardar</button>
								</td>
							</tr>
						</table>
						<table class="table table-sm table-striped table-hover datos" cellpadding="0" cellspacing="0">
							<thead>
								<tr>
									<th width="1%">Fila</th>
									<th width="10%">Código</th>
									<th width="30%">Material</th>
									<th width="15%">Proveedor</th>
									<th width="10%">Cantidad</th>
									<th width="10%">Lote</th>
									<th width="15%">Vencimiento</th>
									<th width="7%"></th>
								</tr>

							</thead>
							<tbody>
							<tr>
								<td>1</td>
								<td><input class="form-control codigo" type="text" onKeyUp="tabInput(event,this)" ></td>
								<td><input class="form-control" type="text"  onKeyUp="tabInput(event,this)" readonly  /></td>
								<td><input class="form-control" readonly onKeyUp="tabInput(event,this)"  /></td>
								<td><input class="form-control"  onKeyUp="tabInput(event,this)"></td>
								<td><input class="form-control"  onKeyUp="tabInput(event,this)"></td>
								<td><input class="form-control fechas" type="date" min="<?php  echo  date("Y-m-d") ?>"  onKeyUp="tabInput(event,this)" ></td>
								<td valign="middle">
									<button class="btn btn-sm btn-default addRow" onclick="addFila(this)" ><i class="glyphicon glyphicon-plus p-1 text-success"></i>
									</button>
								</td>
							</tr>						
							</tbody>
						</table>


					</div>
					<div class="tab-pane fade in" id="buscar">
						<div class="row">
							<table class="table table-sm">
								<tr>
								  <td>proveedor</td>
								  <td><input type="text"  id="busqueda" class="form-control" placeholder="Nit/Nombre"></td>
								</tr>
								<tr>
									<td>Material</td>
									<td><input type="text" class="form-control" placeholder="codigo/descripcion" id="material" /></td>
								</tr>
								<tr>
								 <td>Estdo</td> 
								 <td>
									 <select class="form-control" id="estado">
										 <option value="P">Pendientes</option>
										 <option value="A">Aprobadas</option>
										 <option value="R">Rechazadas</option>
									 </select>
								 </td>
								</tr>
								<tr>
									<td>Fecha inicial</td>
									<td><input type="date" class="form-control" id="fecha_inicial" ></td>
								</tr>
								<tr>
									<td>Fecha final</td>
									<td><input type="date" class="form-control" id="fecha_final" ></td>
								</tr>
								<tr>
									<td colspan="2">
									<button class="btn btn-info" id="consultar">
										<i class="glyphicon glyphicon-search"></i>&nbsp;Buscar</button>
									</td>
								</tr>
							</table>

						</div>
						<div  id="result" ></div>
					</div>
					<div class="tab-pane fade in" id="pendientes">

						<h2>SOLICITUDES PENDIENTES ?</h2>
						<br>
						<div id="result_pendientes">
						</div>

					</div>
				</div>
			</div>

		</div>

	</div>	
	
</div>

</body> 
</html>