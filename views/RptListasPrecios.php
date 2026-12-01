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
<title>Listas de precios - SAP</title>
<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">-->
	<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
    <link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
    <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
    <!------------------------------------------------------------------------------------------------------------------>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
	<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
    <script type="text/javascript" src="../controllers/RptListasPrecios.js?<?php  echo(rand()); ?>"></script>
<body>
<input type="hidden" id="Organizacion" value="" readonly>
<input type="hidden" id="RolesId" value="<?php if(!empty($_SESSION["ses_RolesId"])) { echo $_SESSION["ses_RolesId"]; }else{ echo 0; } ?>" readonly>
<input type="hidden" id="Nit" value="<?php if(!empty($_SESSION["ses_NitPro"])) { echo $_SESSION["ses_NitPro"]; }else{ echo 0; } ?>" readonly>
</br>
<div class="container-fluid">
 <div class="row">
   <div class="col-lg-6">
        <div class="panel panel-info">
         <div class="panel-heading">Condiciones Regulares</div>
          <table class="form" align="center" width="100%">
             <tbody>
              <tr>
               <td>Oficina de ventas</td>
               <td><select id="Oficina" class="form-control"></select></td>
               <td>Lista</td>
               <td><select id="Lista" class="form-control"></select></td>
              </tr>
              <tr>
               <td>Inventario (Stock)</td>
               <td>
                 <select id="stock" class="form-control">
                  <option value="0">TODOS</option>
                  <option value="1" selected>CON STOCK</option>
                  <option value="2">SIN STOCK</option>
                 </select>
               </td>
               <td>Controlados</td>
               <td>
                <select id="controlados" class="form-control">
                  <option value="0" selected>TODOS</option>
                  <option value="1">SI</option>
                  <option value="2">NO</option>
                 </select>
               </td>
              </tr>
			  <tr>
			    <td colspan="4"><input type="text" class="form-control" id="filtro" placeholder="Filtro de materiales"></td>
			  </tr>
             </tbody>
            </table>
        </div>
   </div>
   <div class="col-lg-6" id="FiltrosAdicionales">
     <div class="panel panel-info">
       <div class="panel-heading">Condiciones Bonificados y descuentos</div>
          <table class="form" align="center" width="100%">
            <tbody>
             <tr>
               <td>Institucionales</td>
               <td>
                <select id="instucionales" class="form-control">
                  <option value="0" selected>TODOS</option>
                  <option value="1">SI</option>
                  <option value="2">NO</option>
                 </select>
               </td>
               <td>Grupo Articulos</td>
               <td><select id="Grupo" class="form-control"></select></td>
              </tr>
              <tr>
               <td>Bonificados</td>
               <td>
                <select id="bonificados" class="form-control">
                  <option value="0" selected>TODOS</option>
                  <option value="1">SI</option>
                  <option value="2">NO</option>
                </select>
               </td>
               <td>Descuentos</td>
               <td>
                <select id="descuentos" class="form-control">
                  <option value="0" selected>TODOS</option>
                  <option value="1">SI</option>
                  <option value="2">NO</option>
                </select>
               </td>        
              </tr>
              <tr>
               <td>Inventario (Stock) Bonificado</td>
               <td>
                 <select id="stockBon" class="form-control">
                  <option value="0" selected>TODOS</option>
                  <option value="1">CON STOCK</option>
                  <option value="2">SIN STOCK</option>
                 </select>
               </td>
              </tr>
             </tbody> 
           </table>
     </div>
   </div> 
  </div>
  <div class="row">
     <div class="col-lg-12">
		<button type="button" class="btn btn-default" aria-label="Left Align" onClick="Consultar();">
		<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Buscar
		</button>
		<button type="button" class="btn btn-success" aria-label="Left Align" onClick="PhpExcel();">
		<span class="glyphicon glyphicon-import" aria-hidden="true"></span> Exportar
		</button>
	 </div>
  </div>
 </div>
<div id="resultados"></div>
<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>