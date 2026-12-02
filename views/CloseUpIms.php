<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 include('../lib/librerias_cabecera.php');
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
<meta charset="utf-8" content="" http-equiv="content-type">
<script type="text/javascript" src="../controllers/CloseUpIMS.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" value="<?php echo  $_SESSION["ses_NumOrg"]; ?>" id="Organizacion" />
<table class="form" width="100%" align="center">
  <thead>
     <tr>
        <th colspan="2">Informe de Close UP IMS</th>
        
     </tr>
  </thead>
  <tr>
     <td>Fecha Inicial</td>
     <td><input class="form-control" type="text" id="fecha_ini" ></td>
  </tr>
    <tr>
     <td>Fecha Final</td>
     <td><input class="form-control" type="text" id="fecha_fin" ></td>
  </tr>
  <tr>
    <td>Organización</td>
    <td><select class="form-control" id="Org">
         <option value="1000">1000-Multidrogas</option>
         <option value="2000">2000-Roma</option>
    </select></td>
  </tr>
  <tr>
     <td>Oficina de Ventas</td>
     <td>
         <select id="ofc_ventas" class="form-control">
         </select>
     </td>
  </tr>
  <tr>
     <td>Tipo reporte</td>
     <td>
         <select id="pos_act" class="form-control">
           <option value="1">FACMES</option>
           <option value="2">MAECLI</option>
           <option value="3">MAEPRO</option>
         </select>
     </td>
  </tr>
  <tr>
    <td colspan="2">
       <button id="Consultar" class="btn btn-default">Consultar</button>
       <button id="Exportar" class="btn btn-success">Exportar</button>
    </td>
   
  </tr>
</table>
<hr>
<div id="Result"></div>
</body>
</html>
