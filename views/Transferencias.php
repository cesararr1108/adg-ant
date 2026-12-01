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
<title>Transferencias por proveedor</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/menu/font-awesome.min.css" >
<link type="text/css" rel="stylesheet" href="../resources/css/Multiple-select.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/Multiple-select.js"></script>
<script type="text/javascript" src="../controllers/Transferencias.js?<?php  echo(rand()); ?>" ></script>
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
 <input type="hidden"   id="Tipo_rpto"       value="<?php if(!empty($_GET["rpto"] ))           { echo $_POST["rpto"] ;}else{echo 0;} ?>"readonly>
 <!-- hideen de busqueda autocompletable -->
 <input class="" id="cop_sap_pro" type="hidden" readonly />
 <input class="" id="cop_sap_usu" type="hidden" readonly />
 <br>
 <table id="tb_opciones" width="100%" align="center" class="form"> 
    <thead>
       <tr><th>SELECCIONE EL REPORTE QUE DESEA CONSULTA</th></tr>
       <tr><td>&nbsp;</td></tr>
       <tr><th>PEDIDOS</th></tr>
    </thead>
    <tbody>
           <tr style="display:" id="r1">
             <td>
              <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span> TRANSFERENCIAS POR PROVEEDOR
             </td>
           </tr>
           <tr style="display:" id="r2">
             <td>
              <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>TRANSFERENCIAS POR PROVEEDOR POR USUARIO
             </td>
           </tr>
           <tr style="display:" id="r3">
             <td>
               <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>TRANSFERENCIAS POR PROVEEDOR POR USUARIO POR CLIENTE
             </td>
           </tr>
           <!--<tr style="display:" id="r4"><td>Trans. por proveedor por usuario por cliente por producto</td></tr>-->
           <tr style="display:" id="r5">
             <td>
              <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>TRANSFERENCIAS POR DEPARTAMENTO
             </td>
           </tr>
           <!--<tr style="display:" id="r6"><td>Transferencias por día</td></tr>
           <tr style="display:" id="r7"><td>Transferencias por mes</td></tr>-->
           <tr style="display:" id="r8">
            <td>
             <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>TRANSFERENCIAS POR MUNICIPIO
            </td>
           </tr>
           <!--<tr style="display:" id="r9"><td>Transferencias por Periodo</td></tr>-->
           <thead><tr><th>FACTURACIÓN</th></tr></thead>
           <tr style="display:" id="r10">
            <td>
              <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>
              TRANSFERENCIAS POR PROVEEDOR POR USUARIO POR CLIENTE POR PRODUCTO
            </td>
           </tr>
     <tbody>
 </table>
 
 
 <table class="form" width="100%" align="center" style="display:none" id="tb_rpto">
    <thead>
       <tr>
          <td colspan="6" bgcolor="#EFEFEF">
            <button type="button" class="btn btn-default" aria-label="Left Align" id="regresar">
              <span class="glyphicon glyphicon-th" aria-hidden="true"></span> Menu
            </button>
          </td>
       </tr>
       <tr>
          <th colspan="6"><span id="Span_tp_rpte"></span></th>
       </tr>  
      </thead> 
      <tbody>
       <tr>
          <td>Trasferencistas</td>
          <td colspan="5"><select id="dpto" class="selectpicker"></select></td>
       </tr>
       <tr>
          <td>Organización</td>
          <td colspan="5"><select class="form-control" id="Slc_organizacion"></select>
          </td>
       </tr>
       <tr>
          <td>Oficina</td>
          <td colspan="5"><select class="form-control" id="Slc_oficina"></select>
          </td>
       </tr>
       <tr id="row_f">
          <td>Fecha&nbsp;inicial</td>
          <td><input type="text" class="form-control" id="TxtFechaIni"  readonly ></td>
       </tr>
       <tr id="row_f">
          <td>Fecha&nbsp;Final</td>
          <td><input type="text" class="form-control" id="TxtFechaFin" readonly ></td>
       </tr>
       <tr id="row_p" >
          <td>Proveedor </td>
          <td colspan="5"><input type="text" class="form-control" id="TxtProveedor" placeholder="Escriba el proveedor"  ></td>
       </tr>
       <tr  id="row_u"  style="display:none">
          <td>Usuario </td>
          <td colspan="5"><input type="text" class="form-control" id="TxtUsuario" placeholder="Escriba el usuario"  ></td>
       </tr>
       <tr  id="row_c" style="display:none">
          <td>Cliente <input class="form-control" id="cop_sap_cli" type="hidden" readonly /></td>
          <td colspan="5"><input type="text" class="form-control" id="TxtCliente" placeholder="Escriba el cliente"  ></td>
       </tr>
       <tr>
          <td colspan="2">
          <button class="btn btn-success" id="BtnConsultar" >Consultar</button>
          <button class="btn btn-info" id="BtnConsultar" onClick="fnExcelReport('tableInfo')" >Exportar</button></td>
       </tr>
   </tbody>
 </table>
 <div id="result">
 </div>
</body>
</html>
