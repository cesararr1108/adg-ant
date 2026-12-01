<?php
  include('../models/funciones.php'); 
  include('../lib/librerias_cabecera.php');
  
   session_start();
   Redireccionar(); 
?><!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="../resources/fontawesome/css/all.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600|Open+Sans:400,600,700" rel="stylesheet">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- jQuery UI -->
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

<!-- Estilos de jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/smoothness/jquery-ui.css">
<script src="https://code.highcharts.com/highcharts.js"></script>

	<script type="text/javascript" src="../controllers/Historial_estados.js?<?php  echo(rand()); ?>"></script>

 </head>
<body> 
  <input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>" id="org" readonly/>
        <div class="container-fluid">
                 <h1 class="dash-title text-center"><b>HISTORIAL DE ESTADOS USUARIOS</b></h1>
                <div class="row">
                   <div class="col-lg-4"> 
                   <label for="Oficina" class="input-group-text">Oficina:</label>
                    <select id="Oficina" class="input-group-text form-control sm"></select>
                   </div>
                   <div class="col-lg-3"> 
                   <label for="Rol" class="input-group-text">Rol:</label>
                    <select id="Rol" class="input-group-text form-control sm"></select>
                   </div>
                   <div class="col-lg-2"> 
                   <label for="Rango" class="input-group-text">Rango:</label>
                   <input id="FhIni" type="text" class="input-group-text form-control sm">
                   </div>
                   <div class="col-lg-2"> 
                   <label for="Rango" class="input-group-text">-</label>
                   <input id="FhFin" type="text" class="input-group-text form-control sm">
                   </div>
                </div>     
                <div id="contenido"></div>             
                <div id="grafica"></div>
                <div class="row">
                <div class="col-lg-2"><label>Habiles</label>
                <input id="Habiles" type="text" class="input-group-text form-control sm"  readonly></div>  
                <div class="col-lg-2">  <label>Sabados</label>
                <input id="Sabado" type="text" class="input-group-text form-control sm"  readonly></div>  
                <div class="col-lg-2">  <label>Horas laborales</label>
                <input id="Horas_laborales" type="text" class="input-group-text form-control sm" readonly></div>  
                </div>  
            <main class="dash-content">
                <div class="container-fluid col-lg-12">
                <h1 class="dash-title col-lg-6" id="Titulo_ciudad"></h1>
                <h1 class="dash-title col-lg-6" id="hora-actual"></h1>
                    <div class="row">
                        <div id="estado-extension_televentas"></div>
                        <div id="estado-extension_transferencistas"></div>               
                        <div id="estado-extension_cartera" class="col-lg-12"></div>               
                    </div>
                </div>
            </main>
        </div>
     </body>
</html>

 