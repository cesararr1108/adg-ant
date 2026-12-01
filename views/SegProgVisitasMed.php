<?php 
 /*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>
<html>
<head> 

<title>Modulo de pedidos WEB - SAP</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/blitzer/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >

<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/daterangepicker/daterangepicker.css">
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css">

<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script>
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../resources/moment/moment.min.js"></script>
<script type="text/javascript" src="../resources/daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../resources/inputmask/min/jquery.inputmask.bundle.min.js"></script>
<script type="text/javascript" src="../controllers/SegProgVisitasMed.js?<?php  echo(rand()); ?>"></script>  


<style>

	.loading_cliente{
		background: url('../resources/icons/Spinner-1s-200px.gif');
		background-repeat: no-repeat;
		background-size: 30px 30px;
		background-position: left;
		padding-left: 32px;
	}
	.table_laf_select{
		background-color: #EBCCD1;
	}
	.datos tbody tr td{
		font-size: 0.6em;
		padding: 1px;
	}
	.swal2-popup {
  		font-size: 1.6rem !important;
	}
</style>
<!------------------------------------------------------------------------------------------------------------------>

</head>
<body>

 <input type="hidden" id="Dpto" 			value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
 <input type="hidden" id="Organizacion" 	value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
 <input type="hidden" id="CodigoSAP" 		value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
 <input type="hidden" id="UsrLogin" 		value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
 <input type="hidden" id="Ofi" 			value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
 <input type="hidden" id="Rol" 			value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
 <input type="hidden" id="Nit" 			value="<?php if(!empty($_SESSION["ses_Nit"] )){ echo $_SESSION["ses_Nit"] ;}?>" readonly>
 <input type="hidden" id="AbrirVentas" value="<?php if(!empty($_GET["eve"] )){ echo $_GET["eve"] ;}?>" readonly>
 <input type="hidden" id="tmp" readonly value="">
<!-- <input type="text" id="TipoPedido" value="PW" readonly>-->
<br>
	<table class="table table-sm table_laf" cellpadding="2" cellspacing="0">
		
		<thead>
			<tr>
				<th colspan="2" class="text-center" align="center" style="text-align: center" >SEGUIMIENTO DE PROG DE VISITAS MEDICAS</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>Oficinas</td>
				<td><select class="form-control" id="oficinas"></select></td>
			</tr>
			<tr>
				<td>Rol</td>
				<th><select id="roles" class="form-control"></select></th>
			</tr>
			<tr>
				<td>Funcionario</td>
				<td><select id="funcionario" class="form-control"></select></td>
			</tr>
			<tr>
				<td>Fecha inicial</td>
				<td><input type="text" id="fecha_ini" class="form-control" readonly></td>
			</tr>
			<tr>
				<td>Fecha final</td>
				<td><input type="text" id="fecha_final" class="form-control" readonly></td>
			</tr>
			<tr>
				<td colspan="2">
				    <button class="btn btn-danger" id="consultar">Consultar</button>
				    <button class="btn btn-success" id="exportar">Exportar</button>
				</td>
			</tr>
		</tbody>
		
		
	</table>
	<div id="result"></div>
	
	
<div class=" modal in bd-example-modal-xl" id="ModalGestion" tabindex="-1" role="dialog" aria-hidden="true"  >
  <div class="modal-dialog  modal-xl " style="min-width:90%; ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-tasks" aria-hidden="true"></i> &nbsp;Gestión de Programación</h5>
      </div>
      <div class="modal-body">
			
    		<div class="row">
    			<div class="col-9">
					<table class="table table-sm" cellpadding="5" cellspacing="1" border="0" width="100%">
						<tr>
							<td width="20%">Nit</td>
							<td width="80%"><input type="text" id="gestion_nit" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Nombres</td>
							<td><input type="text" id="gestion_nombre" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Especialización</td>
							<td><input type="text" id="gestion_especialidad" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Fecha</td>
							<td><input type="text" id="gestion_fecha" readonly class="form-control" ></td>
						</tr>
						<tr>
							<td>Nota</td>
							<td><textarea id="gestion_nota" readonly class="form-control alert-warning"></textarea></td>
						</tr>
						<tr>
							<td>Logó Impacto?</td>
							<td>
								<select class="form-control gestion_form" id="sw_logro_imp" readonly>
									<option value="">Seleccione</option>
									<option value="N">NO</option>
									<option value="S">SI</option>
								</select>
								
							</td>
						</tr>
						<tr>
							<td>Logró Negoziacion?</td>
							<td>
								<select class="form-control gestion_form" id="sw_logro_neg" readonly>
									<option value="">Seleccione</option>
									<option value="N">NO</option>
									<option value="S">SI</option>
								</select>
								
							</td>
						</tr>
						<tr>
							<td>Logró seguimiento?</td>
							<td>
								<select class="form-control gestion_form" id="sw_logro_seg" readonly>
									<option value="">Seleccione</option>
									<option value="N">NO</option>
									<option value="S">SI</option>
								</select>
								
							</td>
						</tr>
						<tr>
						  <td colspan="2">
						  	
						    <div class="row">
						  		<div class="col-md-6 col-sm-12">
						  			
						  			<label for="gestion_objetivo">Objetivo Impacto</label>
						  			<textarea id="gestion_objetivo" readonly class="form-control"></textarea>
						  			
						  		</div>
						  		<div class="col-md-6  col-sm-12">
						  			<label for="gestion_objetivo">Logro Impacto</label>
						  			<textarea id="logro_objetivo"  class="form-control alert-warning gestion_form" readonly></textarea>
						  			
						  		</div>
							  </div>
				
						 
								<div class="row">
									<div class="col-md-6  col-sm-12">

										<label for="gestion_objetivo2">Objetivo negociazión</label>
										<textarea id="gestion_objetivo2" readonly class="form-control" ></textarea>

									</div>
									<div class="col-md-6  col-sm-12">
										<label for="logro_objetivo2">Logro Negoziación</label>
										<textarea id="logro_objetivo2"  class="form-control alert-warning gestion_form" readonly></textarea>

									</div>
								</div>
								
						 
								<div class="row">
									<div class="col-md-6  col-sm-12">

										<label for="gestion_objetivo3">Objetivo seguimiento</label>
										<textarea id="gestion_objetivo3"  class="form-control" readonly></textarea>

									</div>
									<div class="col-md-6  col-sm-12">
										<label for="logro_objetivo3">Logro segimiento</label>
										<textarea id="logro_objetivo3"   class="form-control alert-warning gestion_form" readonly></textarea>

									</div>
								</div>								
								
						  </td>
					  </tr>
					  <tr>
					  	<td class="" colspan="2">
					  		<div class="row">
								<div class="col-md-12">

									<label for="gestion_nota">Nota</label>
									<textarea id="gestion_obs"  class="form-control alert-warning gestion_form" readonly></textarea>

								</div>
							</div>
					  	</td>
					  </tr>
					  <tr>
					  	<td colspan="2"><hr></td>
					  </tr>
					</table>
    				
    			</div>
    			<div class="col-3">
					<div class="panel-heading">GEOLOCALIZACION</div> 
						 <div id="map_canvas2" ></div>
					     <br>
						 <table class="form" width="100%">
						    <tr>
						    	<td>Longitud</td>
						    	<td><input class="form-control form-control-sm" id="lat" readonly></td>
						    </tr>
						    <tr>
						    	<td>Latitud</td>
						    	<td><input class="form-control form-control-sm" id="lng" readonly></td>
						    </tr>
							<tr>
								<td>Consultorio</td>
								<td><input class="form-control form-control-sm" id="gestion_consultorio" readonly></td>
							</tr>
							<tr>
								<td>Dirección</td>
								<td><input class="form-control form-control-sm" id="gestion_direccion" readonly></td>
							</tr>
							   
						</table>
    			</div>
    		</div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>	
	
</body>
</html>
