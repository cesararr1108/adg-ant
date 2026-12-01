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
<meta charset="utf-8" content="" http-equiv="content-type">
<title>Ventas por vendedores</title>
<link type="text/css" rel="stylesheet" href="../resources/css/menu/font-awesome.min.css" >
<link type="text/css" rel="stylesheet" href="../resources/css/Multiple-select.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>

<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/Multiple-select.js"></script>
<script type="text/javascript" src="../controllers/VentasVen.js?<?php  echo(rand()); ?>" ></script>
<style>
body{
background-color:#ffffff;	
}
</style>
</head>

<body>
 <input type="hidden"   id="Organizacion"    value="<?php if(!empty($_SESSION["ses_NumOrg"]))  { echo $_SESSION["ses_NumOrg"];}  ?>"    readonly>
 <input type="hidden"   id="Txtdpto"         value="<?php if(!empty($_SESSION["ses_DepId"]))   { echo $_SESSION["ses_DepId"];}   ?>"      readonly>
 <input type="hidden"   id="TxtRolId"        value="<?php if(!empty($_SESSION["ses_RolesId"])) { echo $_SESSION["ses_RolesId"];} ?>"    readonly>
 <input type="hidden"   id="TxtIdu"          value="<?php if(!empty($_SESSION["ses_Id"]))      { echo $_SESSION["ses_Id"];}      ?>"    readonly>
 <input type="hidden"   id="TxtCodSap"       value="<?php if(!empty($_SESSION["ses_CodSap"] )) { echo $_SESSION["ses_CodSap"] ;} ?>"    readonly>
 <input type="hidden"   id="Tipo_rpto"       value="<?php if(!empty($_GET["rpto"] ))           { echo $_GET["rpto"] ;}else{echo 0;} ?>"readonly>
 <!-- hideen de busqueda autocompletable -->
 <input class="" id="cop_sap_ven" type="hidden" readonly />
 <input class="" id="cop_sap_cli" type="hidden" readonly />
 <input class="" id="cop_sap_lab" type="hidden" readonly />
 <br>
<h1>ESTE MÓDULO AÚN ESTA EN DESARROLLO</h1>

 <table class="" cellpadding="10" cellspacing="3" width="40%" id="tb_opciones" align="center"> 
    <thead>
       <tr class="">
          <th> <h4>SELECCIONE EL REPORTE QUE DESEA CONSULTAR</h4></th>
       </tr>
       <tr style="display:" class="">
         <td >&nbsp;</td>
       </tr>
       <tr style="display:" id="r1" class=""><td ><span>1.</span>Ventas por vendedor por mes</td></tr>
       <?php
	     if(!empty($_SESSION["ses_RolesId"])) {
			 if($_SESSION["ses_RolesId"]!=14){
				 //
				 echo '<tr style="display:" id="r2" class=""><td ><span>2.</span>Ventas por laboratorio</td></tr>';
			 }
		 }
	   ?>
       
       <tr style="display:" id="r3" class=""><td><span>3.</span>Ventas por laboratorio por vendedor</td></tr>
     
    </thead>
 </table>
 
 
 <table class="form" cellpadding="10" cellspacing="0" border="0" width="30%" align="center" style="display:none" id="tb_rpto">
    <thead>
       <tr>
          <td colspan="5" bgcolor="#EFEFEF"><button class="btn_general  Regresar" id="regresar" >Regresar</button></td>
       </tr>
       <tr>
          <th colspan="5"><span id="Span_tp_rpte"></span></th>
       </tr>
       <tr>
          <td>Organización</td>
          <td colspan="4"><select class="InputG" id="Slc_organizacion">
          
          </select>
          </td>
       </tr>
       <tr>
          <td>Oficina</td>
          <td colspan="4"><select class="InputG" id="Slc_oficina">
          
          </select>
          </td>
       </tr>
       <tr id="row_f">
          <td>Año</td>
          <td><select name="meses" class="InputG" id="meses"></select></td>
          <td>Mes</td>
          <td><select name="ano" class="InputG" id="ano" ></select></td>
          <td></td>
       </tr>
      
       <tr id="row_v" >
          <td>Vendedor </td>
          <td colspan="4"><input type="text" class="InputG auto" id="TxtVendedor" size="50" placeholder="Escriba el vendedor"  ></td>
       </tr>
       <tr  id="row_c"  >
          <td>Cliente </td>
          <td colspan="4"><input type="text" class="InputG auto" id="TxtCliente" size="50" placeholder="Escriba el cliente"  /></td>
       </tr>
       <tr id="row_l">
          <td>Laboratorio</td>
          <td colspan="4"><input type="text" class="InputG auto" id="TxtLab" size="50" placeholder="Escriba el Laboratorio"  /></td>
       </tr>
       <tr>
          <td colspan="2"><button class="btn_general EnviarE" id="BtnConsultar" >Consultar</button></td>
          <td></td>
          <td colspan="2"><button class="btn_general " id="BtnConsultar" onClick="fnExcelReport('result')" >Exportar</button></td>
       </tr>
    </thead>
 </table>
 <div id="result">
 </div>
</body>
</html>
