<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 session_start();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<link type="text/css" rel="stylesheet" href="../../lib/SweetAlert/sweet-alert.css"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<script type="text/javascript" src="../../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../controllers/calidad/SeguimientoPqrs.js?<?php  echo(rand()); ?>"></script>
<title>Grupos</title>
<style>
 /*body{
	background-color:#FFFFFF; 
 }*/
 
 
</style>
</head>

<body >
<input type="hidden" id="org"       value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="oficina"   value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />


<input type="hidden"  id="IdRol" value="<?php echo $_SESSION["ses_RolesId"]; ?>" readonly />

<div id="DivBusqueda"  style="background-color:#ffffff;display:" >
   <table class="form" cellpadding="2" cellspacing="0" border="1" align="center">

          <thead>

              <tr>
                <th>Oficina</th>
                <td><select id="Slcoficina" class="InputG">

                </select></td>
                <th>Dpto</th>
                <td>
                <select class="InputG" id="SlcDpto">
                </select>
                </td>
                <th>Fecha Inicial</th>
                <td><input type="text" readonly id="fecha_ini" class="InputG" size="8" /></td>
                <th>Fecha Final</th>
                <td><input type="text" readonly id="fecha_fin" class="InputG" size="8" /></td>
                <td>&nbsp;</td>
                <td><button class="btn_general BuscarG" id="BtnListar" >Buscar</button></td>
                <td></td>
                <td><button class="btn_general Regresar" id="Atras" >Atras</button></td>
             </tr>
              <tr>
                  <td><div class="E_pendiente circulo_estado" >P</div></td>
                  <td>Pendientes</td>
                  <td><div class="E_solucionado circulo_estado" >S</div></td>
                  <td>Solucionadas</td>
                  <td colspan="2">
                  
                  </td>
                  <td colspan="6"></td>
                </tr>
             
          </thead>
        
    </table>
     <hr>
     <div class=" " id="Result">
       
     </div>
</div>

<div   id="div_dptos" style=" display:none; width:90%;">
  
</div>
  
</body>
</html>