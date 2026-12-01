<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php'); 
  include('../lib/librerias_cabecera.php');
 session_start();
 Redireccionar(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>MONITOR DE SURTIDO</title>
    <script type="text/javascript" src="../controllers/Monitor_surtido.js?<?php  echo(rand()); ?>"></script>
    <style>
  .intermitente {
    background-color: red;
    color: black; 
    animation: intermitente 1s alternate infinite; /* Animación intermitente */
  }

  @keyframes intermitente {
    0% {
      background-color: red;
      color: black; 
    }
    100% {
      background-color: white;
      color: black; 
    }
  }
</style>
</head>
<body> 
<input type="hidden" value="<?php if(!empty($_SESSION["ses_OfcVentas"]))   {echo  $_SESSION["ses_OfcVentas"];} ?>" id="oficina" readonly/>
    <div class="container">
        <div class="row">
        <div class="col-md-12">  
                <label for="miSelector" >Selecciona el almacen:</label>
                <select id="almacen"  class="form-control">
                 </select> 
            </div>
        </div>
   </div>
   <div class="row">
         <div class="col-md-12 text-center"><h2><b>MATERIALES PCK CON STOCK INFERIOR A MINIMO X UBICACION</b></h2></div>
           <div class="col-md-12 table-responsive" id="informe" ></div></div>
</body>
</html>