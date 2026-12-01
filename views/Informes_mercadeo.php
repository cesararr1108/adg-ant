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
<title>Ventas por organizacion</title>

<link rel="stylesheet" href="../lib/plugins_copifam/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
<link rel="stylesheet" href="../lib/plugins_copifam/select2/css/select2.min.css">
<link rel="stylesheet" href="../lib/dist/css/adminlte.min.css">

<script src="../lib/plugins_copifam/jquery/jquery.js"></script>
<script src="../lib/plugins_copifam/jquery-ui/jquery-ui.min.js"></script>
<script src="../lib/plugins_copifam/moment/moment.min.js"></script>

    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script src="../lib/plugins_copifam/select2/js/select2.full.min.js"></script>

<!-- Bootstrap 4 -->
<script src="../lib/plugins_copifam/bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="../controllers/Informes_mercadeo.js?<?php  echo(rand()); ?>"></script>
<style>
  .textbox2
  {
  height : 200px;
  }
  
  .textbox:focus
  {
  color: #2E3133;
  border-color: #FBFFAD;
  }
 </style>
 </head>
<body>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly disabled/>
 <table align="center" class="form" width="100%">
  <thead>
   <tr>
    <th colspan="6">INFORME DE CUMPLIMIENTO PROVEEDORES</th>
   </tr>
  </thead>
  <tbody>
   <tr>
    <!--<td>Oficina (Bodega)</td>
    <td colspan="3"><select id="oficina" class="form-control"></select></td>-->
    <td>Rapel</td>
    <td colspan="3"><select id="rapel"  multiple   ></select></td>
   </tr>
   <tr>
    <td>Año</td>
    <td colspan="3"><select id="ano" class="form-control"></select></td>
   </tr>
   <tr>
    <td>Año comparar</td>
    <td colspan="3"><select id="ano2" class="form-control"></select></td>
   </tr>
   <tr>
    <td>Mes</td>
    <td><select id="mes" class="form-select textbox2" size="12"  multiple aria-label="multiple select example"></select> </td>
   </tr>
   <tr>
   <td colspan="42">
     <input id='correr' type="button" value="Rotacion e impactos " onClick="Cumplimiento_proveedores();Ejecutar();Impactos();" class="btn btn-default"/>
    </td>
   </tr>
  </tbody>
 </table>
 <div class="container-fluid">
 <div class="row">
    <div id="Resultado" class="col-lg-4"></div>
    <div id="Resultado2" class="col-lg-4"></div>
    <div id="Resultado3" class="col-lg-4"></div>
    <div id="Resultado8" class="col-lg-4"></div>
    <div id="Resultado9" class="col-lg-4"></div>
    <div id="Resultado4" class="col-lg-4"></div>
    <div id="Resultado5" class="col-lg-4"></div>
    <div id="Resultado6" class="col-lg-4"></div>
    <div id="Resultado7" class="col-lg-4"></div>
    <div id="Resultado10" class="col-lg-4"></div>
</div></div>
 <div id="dvResult2"></div>
 <div id="dvResult3"></div>
 <table width="100%" border="0">
 <tr>
   <td width="100%"><div id="container"></div></td>
   <td width="100%"></td>
 </tr>
 </table>

 <div class="d-flex justify-content-center">
      <div id="Cargando"  class="spinner-border" role="status">
    <span class="sr-only">Loading...</span>
  </div>
</div>
</body>
</html>