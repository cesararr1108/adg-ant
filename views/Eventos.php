<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!--
 Desarrollado por: Inge Cristian Bula martinez
 Fecha  : 2017-07-15
 Modulo : Control de eventos de mercadeo
-->
<!doctype html>
<html>
<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Eventos mercadeo</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../lib/js/jquery.keyz.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?1991462313"></script>
<script type="text/javascript" src="../controllers/Eventos.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Organizacion" value="" readonly>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0601 - EVENTOS MERCADEO</div>	
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li id="btn1" class="active"><a href="#dvCreacion" data-toggle="tab">EVENTOS</a></li>
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
            <div class="tab-pane fade in active" id="dvCreacion">
			
			  <table class="form" align="center" width="100%">
                     <thead>
                      <tr>
                       <th colspan="5">REVISION DE EVENTOS</th>
                      </tr>
                     </thead>
                     <tbody>
						 <tr>
						  <td width="22%">Oficina</td>
						  <td colspan="4"><select class="form-control" id="SlcOficina"></select></td>
						 </tr>
						 <tr>
						  <td>Grupo</td>
						  <td colspan="4"><select class="form-control" id="SlcGrupo"></select></td>
						 </tr>
						 <tr>
						  <td>Año</td>
						  <td colspan="4"><select class="form-control" id="SlcAnio"></select></td>
						 </tr>
						 <tr>
						  <td>Mes</td>
						  <td colspan="4"><select class="form-control" id="SlcMes"></select></td>
						 </tr>
						 <tr>
						  <td>Dias</td>
						  <td width="8%">Dia Inicial</td>
						  <td width="9%"><select class="form-control" id="SlcDiaIni"></select></td>
						  <td width="7%">Dia Final</td>
						  <td width="9%"><select class="form-control" id="SlcDiaFin"></select></td>
						 </tr>
						 <tr>
						  <td colspan="5">
							 <button class="btn btn-info btn-sm" onClick="Consultar();">
								 <i class="fa-solid fa-magnifying-glass"></i> Consultar
							 </button>
						  </td>
						 </tr>
					</tbody>
				  </table>
				
				
				
				<figure class="highcharts-figure">
					<div id="container"></div>
					<p class="highcharts-description"></p>
				</figure>
				
				<div class="" id="DvResult"></div>
			
			</div>
     </div>
    </div>  
 </div>
</body>
</html>