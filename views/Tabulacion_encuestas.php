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
<meta charset="utf-8">
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
<title>Tabulación de encuestas</title>
<!--<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Multiple-select.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php echo(rand()); ?>" >	
	
	
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
<script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/Multiple-select.js"></script>-->

<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/css/Multiple-select.css"/>
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>	
<script type="text/javascript" src="../lib/js/Multiple-select.js"></script>
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../controllers/Tabulacion_encuestas.js?<?php  echo(rand()); ?>"></script>
</head> 
<body>
 <input type="hidden" id="TxtOrg"     value="<?php  if(!empty($_SESSION["ses_NumOrg"])){ echo $_SESSION["ses_NumOrg"];} ?>"  readonly/>
 <input type="hidden" id="TxtIdu"     value="<?php  if(!empty($_SESSION["ses_Id"]))    { echo $_SESSION["ses_Id"];    } ?>"  readonly/>
 <input type="hidden" id="TxtIdDpto"  value="<?php  if(!empty($_SESSION["ses_DepId"])) { echo $_SESSION["ses_DepId"];} ?>"   readonly/>
 <div class="panel panel-info">
    <div class="panel-heading">TABULACIÓN DE ENCUESTAS</div>

	 <table width="100%" border="0" class="form" align="center">
	
	 <tbody>
	  <tr>
		<td>MES INICIAL</td>
		<td><select id="mes_ini" class="form-control"></select></td>
	  </tr>	
	  <tr>
		<td>MES FINAL</td> 
		<td><select id="mes_fin" class="form-control"></select></td> 
	  </tr>	 
	  <tr>
		<td>AÑO</td> 
		<td><select id="ano" class="form-control"></select></td>
	  </tr>
	  <tr>
		<td>OFICINA VENTAS</td>
		<td colspan="6"><select class="form-control" id="oficina"></select></td>
	  </tr>
	  <tr>
		<td>ROL</td>
		<td colspan="6"><select name="rol" id="rol"></select></td>
	  </tr>
	  <tr>	 
		<td colspan="2"><button type="button" class="btn btn-success" id="btn_consultar">Consultar</button></td> 
	  </tr>
	 </tbody>
	</table>
</div>		
<div class="panel with-nav-tabs panel-info" id="DvTabs" style="display: none;">
		<div class="panel-heading">
			<ul class="nav nav-tabs">
			   <li id="d1" class="active"><a href="#tabidx1"  data-toggle="tab">TABULACION DE FATOS</a></li>
			   <li id="d2"><a href="#tabidx2" data-toggle="tab">GRAFICA VISITAS</a></li>
			   <li id="d3"><a href="#tabidx3" data-toggle="tab">GRAFICA % TOTALES</a></li>  
			</ul>
		</div>
		<div class="panel-body">
			<div class="tab-content">
				<div class="tab-pane fade in active" id="tabidx1"><div id="result"></div></div>
				<div class="tab-pane fade" id="tabidx2"><div id="grafica"></div></div>
				<div class="tab-pane fade" id="tabidx3">
					<div id="g_serv"></div>
					<div id="g_surti"></div>
					<div id="g_precios"></div>	  
				</div>
			</div>
		</div>
</div>

</body>
</html>