<?php 
session_start();
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 ///echo $_SESSION["ses_NitPro"];
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>PLAN CRECIMIENTO GENFAR</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/RptMontosGenfar.js?<?php  echo(rand()); ?>"></script>
</head>
<style>
 .vendedor{
	font-family:"Gill Sans", "Gill Sans MT", "Myriad Pro", "DejaVu Sans Condensed", Helvetica, Arial, sans-serif;
	font-size:18px;
	text-align:left;
	font-weight:800;
 }
</style>

<body <?php 
  if((int)date("m")>6){
	 echo "display:none"; 
  }
 ?>>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";}   ?>"  />
<input type="hidden" id="codigo_sap" value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"];}else{ "0";}   ?>"  />
<input type="hidden" id="login" value="<?php if(!empty($_SESSION["ses_Login"] )){ echo $_SESSION["ses_Login"];}else{ "0";}   ?>"  />
<input type="hidden" id="oficina"       value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />

 <table class="form" border="0" cellpadding="4" cellspacing="0" width="100%">
<thead> 
  <tr>
     <th colspan="10">PLAN DE CRECIMIENTO</th>
  </tr>
  <tr>
     <td colspan="10" >
       <span class="vendedor" id="vendedor"></span>
     </td>
  </tr>
  <tbody> 
     <tr>
        <td>Oficina:</td>
        <td><select name="select" id="oficina_ventas" class="form-control"></select></td>      
        <td>Año:</td>
        <td><select class="form-control" id="ano"></select></td>
        <td>Mes</td>
        <td><select class="form-control" id="mes"></select></td>
        <td>Buscar Cliente:</td>
        <td><input id="cliente" class="form-control" type="text" size="40" placeholder="COD. SAP / NOMBRE" /></td>
        <td><button class="btn btn-success" id="Exportar">Exportar</button></td>
     </tr>
     <tr>
      <td colspan="9"> <hr></td>
     </tr>
     <tr>
       <td colspan="10">
        <div id="resultados"></div>
       </td>
     </tr>
  </tbody>
</thead>
</table>


<div id="dialog" style="display:none">

   <input type="hidden" id="codigo_lab" value="60001021" readonly />
   <input type="hidden"
 id="tp_acc" readonly value="0" />   
 <input type="hidden"
 id="id_enc" readonly value="0" /> 
  <table width="250" border="1" class="form" align="center">
  <tbody>
    <tr>
      <thead>
        <th colspan="2">EDITAR CLIENTE</th>
      </thead>
    </tr>
    <tr>
      <td>Codigo Sap</td>
      <td><input  id="e_codigo" class="InputG editCli" /></td>
    </tr>
    <tr>
      <td>Cliente</td>
      <td><span id="e_cliente"></span></td>
    </tr>
    <tr>
      <td>Televendedor</td>
      <td><span id="e_televendedor"></span></td>
    </tr>
    <tr>
      <td>Bodega</td>
      <td><span id="e_oficina"></span></td>
    </tr>
    <tr>
      <td>Compra Opc1</td>
      <td><input  id="e_monto1" class="InputG editCli" required /></td>
    </tr>
    <tr>
      <td>Compra Opc2</td>
      <td><input  id="e_monto2" class="InputG editCli" required /></td>
    </tr>
    <tr>
      <td>Compra Opc3</td>
      <td><input  id="e_monto3" class="InputG editCli" required /></td>
    </tr>
    <tr>
      <td>Nota opc1</td>
      <td><input  id="e_nota1" class="InputG editCli" required /></td>
    </tr>
    <tr>
      <td>Nota opc2</td>
      <td><input  id="e_nota2" class="InputG editCli" required /></td>
    </tr>
    <tr>
      <td>Nota opc3</td>
      <td><input  id="e_nota3" class="InputG" required /></td>
    </tr>
    <tr>
      <td>
        <input type="submit" id="Guardar" class="btn_general GuardarG"  value="Guardar">
      </td>
      <td>
        <button id="Eliminar" class="btn_general DeleteG">Eliminar</button>
      </td>
    </tr>
  </tbody>
</table>


</div>


</body>
</html>