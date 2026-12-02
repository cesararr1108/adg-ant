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
<title>Historial por visitas</title>
<!-- Latest compiled and minified CSS -->

<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
<!-- Fin Bootstrap Css -->
<link type="text/css" rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css" >
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../lib/js/StaticHead.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../controllers/HistorialVisitas.js?<?php  echo(rand()); ?>"></script>
<style>
.fixed{position:fixed;top:0; width:100%}
.margen{margin-top:50px}
</style>
</head> 
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0111 - HISTORIAL DE VISITAS POR MES</div>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"]))   {echo  $_SESSION["ses_NumOrg"];} ?>"    id="org"     readonly/>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_RolesId"]))  {echo  $_SESSION["ses_RolesId"];} ?>"   id="Rol"     readonly/>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_Id"]))       {echo  $_SESSION["ses_Id"];} ?>"        id="IdUsu"   readonly/>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_OfcVentas"])){echo  $_SESSION["ses_OfcVentas"];} ?>" id="Oficina" readonly/>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_Login"])){echo  $_SESSION["ses_Login"];} ?>" id="usuario" readonly/>
<table width="100%" class="form" >
   <tbody>
     <thead>
      <tr>
        <th colspan="4">HISTORIAL DE VISITAS POR MES</th>
      </tr>
      </thead>
      <tr>
        <td>Organización</td>
        <td><select class="form-control" id="SlcOrg"></select></td>
      </tr>
      
      <tr>
         <td>Funcionario</td>
         <td><select class="form-control" id="Slctpfn"></select></td>
      </tr>
      <tr>
         <td><span id="TxtFuncionario"></span></td>
         <td><select class="form-control" id="Slcfn"></select></td>
      </tr>
      <tr>
        <td>Año</td>
        <td><select name="ano" class="form-control" id="ano"></select></td>
      </tr>
      <tr>
        <td>Mes</td>
        <td><select id="meses" class="form-control"></select></td>
      </tr>
      <tr>
        <td colspan="4" align="left">
          <button class="btn btn-default btn-sm" id="btnConsultar">Consultar</button>
          <button class="btn btn-success btn-sm" onClick="fnExcelReport('tb_result');" id="Exportar">Exportar</button>
        </td>
      </tr>

   </tbody>
</table>

<div id="result">

</div>
<div id="div_tmp"></div>
	
	<div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>
