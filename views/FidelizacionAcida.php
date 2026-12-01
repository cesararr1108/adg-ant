<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!doctype html>
<html>
<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Presupuesto</title>
  <title>Inventario actual</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../resources/plugins/fontawesome-free/css/all.min.css">
  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="../resources/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../resources/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

 <link rel="stylesheet" href="../resources/plugins/adminlte.min.css">
	
  <link rel="stylesheet" href="../resources/plugins/select2/css/select2.min.css">
  <!-- Theme style -->
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../resources/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../resources/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../resources/plugins/sweetalert2/sweetalert2.css">
  <link rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css">

  <link rel="stylesheet" type="text/css" href="../resources/plugins/DataTables/datatables.min.css"/>
	
  <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs_v2.css?<?php  echo(rand()); ?>" >

</head>
<body>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) { echo $_SESSION["ses_NumOrg"];} ?>"  readonly />
 <input type="hidden" id="TxtRolId"     value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];} ?>" readonly />
 <input type="hidden" id="TxtIdu"       value="<?php if(!empty($_SESSION["ses_Id"]))     { echo $_SESSION["ses_Id"];}      ?>" readonly />
 <input type="hidden" id="TxtCodSap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"] ;} ?>" readonly />
 <input type="hidden" id="Rol"          value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<table width="100%" border="0" class="form" align="center">
 <thead>
  <tr>
   <th colspan="11">FIDELIZACION ÁCIDA DE CLIENTES</th>
  </tr>
 </thead>
 <tbody>
  <tr>
   <td>Oficina</td>
   <td><select name="SlcOficina" class="form-control form-control-sm" id="SlcOficina"></select></td>
  </tr>
  <tr>
   <td>Zona Ventas </br><b><i>(Opción todas se excluyen módulo 0412)</i></b></td>
   <td><select name="txtZonas" class="form-control form-control-sm" id="txtZonas" ></select></td>
  </tr>
  <tr> 
   <td>Mes</td>
   <td><select name="meses" class="form-control form-control-sm" id="meses"></select></td>
  </tr> 
  <tr>
   <td>Año</td>
   <td><select name="ano" class="form-control form-control-sm" id="ano"></select></td>
  </tr>   
  <tr> 
   <td>Clasificaciones</td>
   <td><select id="Clasificaciones" class="form-control form-control-sm">
        <option value="-">TODAS</option>
        <option value="AA">AA</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
	    <option value="D">D</option>
	    <option value="E">E</option>
     </select>
   </td>
  </tr>
  <tr>
	<td>Clase de Pedido</td>
	<td>
	 <select id="txtClasePedido" class="form-control form-control-sm" style="width:100%">
	  <option value="T" selected>TODOS</option>
	  <option value="ZPWA">ZPWA - ADMINISTRADOR</option>
	  <option value="ZPWV">ZPWV - VENDEDOR</option>
	  <option value="ZPWL">ZPWL - TELEVENDEDOR</option>
	  <option value="ZPWP">ZPWP - PROVEEDOR</option>
	  <option value="ZPWT">ZPWT - TRANSFERENCISTA</option>
	  <option value="ZPWC">ZPWC - CLIENTE</option>
	  <option value="ZPIC">ZPIC - INTEGRACION COMERCIAL</option>
	 </select>
	</td> 
  </tr>	  
  <!--<thead>
  <tr>
   <th colspan="11">RANGO DE FECHAS CARTERA</th>
  </tr>
 </thead>
 <tr>
  <td>Filtro fechas</td>
  <td>
     <select id="FiltroFechas" class="form-control form-control-sm">
        <option value="S">SI</option>
        <option value="N" selected>NO</option>
     </select>
  </td>
 </tr>
 <tr>
  <td>Fecha Inicial</td>
  <td><input type="text" class="form-control form-control-sm" id="fhIni"></td>
 </tr>
 <tr>
  <td>Fecha Final</td>
  <td><input type="text" class="form-control form-control-sm" id="fhFin"></td>
 </tr>-->
  <tr>
   <td colspan="2">  
     <button type="button" class="btn btn-info btn-sm" id="btn_consultar">Consultar</button>
<!--     <button type="button" class="btn btn-success btn-sm" id="btn_exportar">Exportar</button>-->
   </td> 
  </tr>
  <tr><td colspan="11"><hr></td></tr>
 </tbody>
</table>
	
	
	<div class="row" id="FilaTotales" style="display:none;">
		<div class="col-12 col-sm-6 col-md-3">
			<div class="info-box">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-dollar-sign"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">PRESUPUESTO DE VENTAS</span>
                <span class="info-box-number" id="p_pres_venta">
                </span>
              </div>
            </div>
		</div>
		<div class="col-12 col-sm-6 col-md-3">
			<div class="info-box">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-dollar-sign"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">CUMPLIMIENTO DE VENTAS</span>
                <span class="info-box-number" id="p_cump_venta">
                </span>
              </div>
            </div>
		</div>
		<div class="col-12 col-sm-6 col-md-3">
			<div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-dollar-sign"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">PRESUPUESTO DE CARTERA</span>
                <span class="info-box-number" id="p_pres_cartera">
                </span>
              </div>
            </div>
		</div>
		<div class="col-12 col-sm-6 col-md-3">			
			<div class="info-box">
              <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-dollar-sign"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">CUMPLIMIENTO DE CARTERA</span>
                <span class="info-box-number" id="p_cump_cartera">
                </span>
              </div>
            </div>
		</div>
	</div>
	<div id="ConsolidadoAcidez">
		

	</div>
	
<div id="result"></div>
<table id="TableView" class="table display nowrap" width="100%">
	
	<tfoot>
		<tr>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
		    <th>&nbsp;</th>
		</tr>
	</tfoot>
</table>



<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual " ></div> 
	
<script src="../resources/plugins/jquery/jquery.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../resources/plugins/jquery-ui/jquery-ui.min.js"></script>	
<!-- Bootstrap 4 -->
<script src="../resources/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../resources/plugins/moment/moment.min.js"></script>	
<!-- daterangepicker -->
<script src="../resources/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../resources/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="../resources/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../resources/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<script src="../resources/plugins/select2/js/select2.full.min.js"></script>
<!-- AdminLTE for demo purposes -->

<script type="text/javascript" src="../resources/plugins/DataTables/datatables.min.js"></script>
	
<script type="text/javascript" src="../lib/js/funciones.js"></script>
	
	<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../controllers/FidelizacionAcida.js?"<?php  echo(rand()); ?>"></script>	

	
</body>
</html>