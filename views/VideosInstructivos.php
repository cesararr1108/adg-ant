<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Videos</title>
    <link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V5/css/bootstrap.min.css?<?php echo(rand()); ?>">
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
    <link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
    <link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
    <!------------------------------------------------------------------------------------------------------------------>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
    <script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
    <script type="text/javascript" src="../controllers/VideosInstructivos.js?<?php  echo(rand()); ?>"></script>  
    <style>
	       .main{
				width:80%;
				margin:auto;
			}			
			h1{
				text-align: center;
			}			
			video{
				width:100%;
			}
			.contenedor-video{
				position:relative;
				overflow:hidden;
				padding-top:56.25%;
				border: 3px solid red;
			}			
			.contenedor-video iframe{
				position:absolute;
				top:0;
				left:0;
				width:100%;
				height:100%;
			
			}
	</style>
</head>
<body>
</br>
<h1>VIDEOS INSTRUCTIVOS A.D.G</h1><br>
<div class="container">
	<input class="form-control" id="busqueda" name="busqueda" placeholder="Escriba modulo a buscar" oninput="buscarModulos()">
</div>
<br>
<section class="main" id="DvVideos"></section>
	
</body>
</html>