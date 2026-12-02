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
<title>Ventas por WEB</title>
    <!-- Latest compiled and minified CSS -->
    <link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
    <link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
	<link href="../lib/exportar_html_excel/dist/css/tableexport.css" rel="stylesheet" type="text/css">
<!------------------------------------------------------------------------------------------------------
    <!------------------------------------------------------------------------------------------------------------------>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
	<script src="../lib/exportar_html_excel/FileSaver.min.js"></script>	
	<script src="../lib/exportar_html_excel/Blob.min.js"></script>
	<script src="../lib/exportar_html_excel/xls.core.min.js"></script>
	<script src="../lib/exportar_html_excel/dist/js/tableexport.js"></script>
    <script type="text/javascript" src="../controllers/VentasWEB.js?<?php  echo(rand()); ?>" ></script>.
 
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
<h1></h1>

 <table cellpadding="10" cellspacing="3" width="40%" id="tb_opciones" align="center" class="table"> 
    <thead>
       <tr class="titulos">
          <th> <h4>SELECCIONE EL REPORTE QUE DESEA CONSULTAR</h4></th>
       </tr>
       <tr style="display:" class="titulos">
         <td >&nbsp;</td>
       </tr>
       <tr style="display:" id="r1" class=""><td style="cursor: pointer;"><span class="glyphicon glyphicon-align-left" aria-hidden="true"></span> PEDIDOS WEB FACTURADOS</td></tr>
       <?php
	     if(!empty($_SESSION["ses_RolesId"])) {
			 if($_SESSION["ses_RolesId"]!=14){
				 //
				 echo '<tr style="display:" id="r2" class=""><td style="cursor: pointer;"><span class="glyphicon glyphicon-align-left" aria-hidden="true"></span> COMPRAS CLIENTES AA A B</td></tr>';
			 }
		 }
	   ?>
       
      <!-- <tr style="display:" id="r3" class=""><td><span>3.</span>Clientes que hacen su primera compra</td></tr>
       <tr style="display:" id="r4" class=""><td><span>4.</span>Compras de clientes durante el mes</td></tr>-->
     
    </thead>
 </table> 
 <table class="table" width="100%" align="center" style="display:none" id="tb_rpto">
 <input type="hidden" id="op">   
     <thead>
       <tr>
          <th colspan="2"><span id="Span_tp_rpte"></span></th>
       </tr>
    </thead>
       <tr>
          <td>Organización</td>
          <td><select class="form-control" id="Slc_organizacion"></select></td>
       </tr>
       <tr>
          <td>Oficina</td>
          <td><select class="form-control" id="Slc_oficina"></select></td>
       </tr>
       <tr id="row_f">
          <td>Fecha Inicial</td>
          <td><input type="text" class="form-control" id="fechai"></td>
	   </tr>
       <tr id="row_f">
          <td>Fecha Final</td>
          <td><input type="text" class="form-control" id="fechaf"></td>
	   </tr> 
       <tr>
          <td>Tipo</td>
          <td>
			   <select name="tipo" class="form-control" id="tipo">
            <option value="1">TODOS</option>
            <option value="ZPWC">ZPWC - CLIENTES</option>
            <option value="ZPWT">ZPWT - TRANSFERENCISTAS</option> 
               </select>
		  </td>
       </tr>
      
       <!--<tr id="row_v" >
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
       </tr>-->
       <tr>
          <td colspan="2">			 
			  <button class="btn btn-sm btn-danger" id="regresar" >
			    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>  Regresar
			  </button>
			  <button class="btn btn-sm btn-info" id="BtnConsultar" onclick="Consultar();" >Consultar</button>
			  <button class="btn btn-sm btn-success"  id="exportar" >Exportar</button>
		  </td>
       </tr>

 </table>
 <div id="result">
 </div>
</body>
</html>
