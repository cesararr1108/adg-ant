<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Compras WEB Clientes</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<link href="../lib/exportar_html_excel/dist/css/tableexport.css" rel="stylesheet" type="text/css">
<style>
	.swal2-popup {
		font-size: 1.5rem !important;
	}
</style>	
</head>
<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) { echo $_SESSION["ses_NumOrg"];} ?>"  readonly />
<input type="hidden" id="TxtRolId"     value="<?php if(!empty($_SESSION["ses_RolesId"])){ echo $_SESSION["ses_RolesId"];} ?>" readonly />
<input type="hidden" id="TxtIdu"       value="<?php if(!empty($_SESSION["ses_Id"]))     { echo $_SESSION["ses_Id"];}      ?>" readonly />
<input type="hidden" id="TxtCodSap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"] ;} ?>" readonly />
<input type="hidden" id="Rol"          value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>	
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0715 - COMPRAS WEB CLIENTES</div>
	
 <table width="100%" class="form">
  <tbody>
	 <tr>
		<td>AÑO</td> 
		<td><select class="form-control form-sm" id="SlcAnio"></select></td>
	 </tr>
	 <!--<tr>
		<td>MES</td> 
		<td><select class="form-control form-sm" id="SlcMes"></select></td>
	 </tr>-->
	 <tr>
	   <td>OFICINA</td>
	   <td><select id="SlcOficina" class="form-control "></select></td>
	 </tr>
	 <!--<tr>
	   <td>ZONA VENTAS</td>
	   <td><select id="SlcZonas" class="form-control "></select></td>
	 </tr>-->
	 <tr>   
		<td colspan="2">
		  <button class="btn btn-sm btn-success" id="Consultar" >
			<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
			<span>Consultar</span>
		  </button>
		</td>
	 </tr>
	</tbody>
 </table>
 <table width="100%" border="0" class="table" summary="Tabla consolidada">
  <thead>
	<tr>
		<th>DATOS</th>
		<th>AÑO</th>
		<th>MES</th>
	</tr>
  </thead>	  
  <tbody>
    
    <tr>
      <td>VALOR PRESUPUESTO</td>
      <td id="presupuesto_anio">&nbsp;</td>
      <td id="presupuesto_mes">&nbsp;</td>
    </tr>
    <tr>
      <td>VALOR EJECUTADO</td>
      <td id="ejec_ano">&nbsp;</td>
      <td id="ejec_mes">&nbsp;</td>
    </tr>
    <tr>
      <td>CUMPLIMIENTO %</td>
      <td id="cum_anio">&nbsp;</td>
      <td id="cum_mes">&nbsp;</td>
    </tr>
	<thead>  
	  <tr><th colspan="3"></th></tr>  
	</thead>
	<!--<tr>
      <td>VENTA GENERAL</td>
      <td id="venta_general_anio">&nbsp;</td>
      <td id="venta_general_mes">&nbsp;</td>
    </tr>-->
    <tr>
      <td>PARTICIPACIÓN VR VENTA WEB VS VR VENTA GENERAL %</td>
      <!--<td id="participacion_anio">&nbsp;</td>-->
      <td id="participacion_mes" colspan="2">&nbsp;</td>
    </tr>
	<thead>  
	  <tr><th colspan="3"></th></tr>  
	</thead>
    <tr>
      <td>VALOR VENTA WEB AÑO ANTERIOR</td>
      <td id="ejec_ano_ant">&nbsp;</td>
      <td id="ejec_mes_ant">&nbsp;</td>
    </tr>
    <tr>
      <td>VALOR VENTA WEB AÑO ACTUAL</td>
      <td id="ejec_ano_act">&nbsp;</td>
      <td id="ejec_mes_act">&nbsp;</td>
    </tr>
    <tr>
      <td>VARIACIÓN %</td>
      <td id="variacion_ano">&nbsp;</td>
      <td id="variacion_mes">&nbsp;</td>
    </tr>
	<thead>  
	  <tr><th colspan="3"></th></tr>  
	</thead>
    <tr>
      <td>CANTIDAD DE CLIENTES CON USUARIO</td>
      <td colspan="2" id="cli_con_user">&nbsp;</td>
    </tr>
	<tr>
      <td>CANTIDAD DE CLIENTES SIN USUARIO</td>
      <td colspan="2" id="cli_sin_user">&nbsp;</td>
    </tr>
    <tr>
      <td>CANTIDAD DE CLIENTES CON USUARIO Y COMPRA</td>
      <td colspan="2" id="cli_con_com">&nbsp;</td>
    </tr>
    <tr>
      <td>CANTIDAD DE CLIENTES CON USUARIO SIN COMPRA</td>
      <td colspan="2" id="cli_sin_com">&nbsp;</td>
    </tr>
	<thead>  
	  <tr><th colspan="3"></th></tr>  
	</thead>
    <tr>
      <td>CANTIDAD DE CLIENTES FIDELIZADOS</td>
      <td colspan="2" id="can_fidelizados">&nbsp;</td>
    </tr>
    <tr>
      <td>CUMPLIMIENTO % FIDELIZADOS <b>(FIDELIZADOS / CLIENTES CON USUARIO Y COMPRA)</b></td>
      <td colspan="2" id="cump_fidelizados">&nbsp;</td>
    </tr>
  </tbody>
</table>
			
<div id="dvResult"></div>	
	
<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
	
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>	

	
<script src="../lib/exportar_html_excel/FileSaver.min.js"></script>	
<script src="../lib/exportar_html_excel/Blob.min.js"></script>
<script src="../lib/exportar_html_excel/xls.core.min.js"></script>
<script src="../lib/exportar_html_excel/dist/js/tableexport.js"></script>	
	
<script type="text/javascript" src="../controllers/ComprasWebClientes.js?<?php  echo(rand()); ?>"></script>
</body>
</html>