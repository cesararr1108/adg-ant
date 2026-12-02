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
<title>Mensajeria</title>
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
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/RegistroFacturas.js?<?php  echo(rand()); ?>"></script>
</head> 
<body>
<input type="hidden" id="TxtRol"         value="<?php echo @$_SESSION["ses_RolesId"]; ?>" readonly />
<input type="hidden" id="TxtOrg"         value="<?php echo @$_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="TxtOfc"         value="<?php echo @$_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden" id="TxtIdu"         value="<?php  if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"];} ?>" readonly /> 
<input type="hidden" id="TxtCopSapCli" readonly value="0">
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">            
            <li class="active" id="lidespachos"><a href="#despachos"  data-toggle="tab" id="btndespachos">Despachos</a></li>
            <li class="disabled disabledTab" id="livendedores"><a href="#vendedores" id="btnvendedores">Vendedores</a></li>
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
          <div id="despachos" class="tab-pane fade in active">
           <table  class="form" width="100%">        
               <tr>
                 <td>Numero Factura</td>
                 <td>
                  <input id="TxtNumFacturaDes" type="text" class="form-control NumFactura blqe" placeholder="N° factura" onKeyPress="return exclusion(event)" tabindex="6">
                 </td>
               </tr>
               <tr>
                 <td colspan="2"><div id="Registro_agregado_des"></div></td>
               </tr>
           </table>
          </div>
          <div class="tab-pane fade in" id="vendedores">
            <table class="form" width="100%">
              <thead>
                 <tr>
                    <th colspan="5">REGISTRO DE FACTURAS</th>
                 </tr>
              </thead>
              <tbody>
                <tr>
                 <td>Proceso:</td>
                 <td><select id="SlcProceso" class="form-control blqe">
                   <option value="v" selected>Validar Despachos</option>
                   <option  value="r">Registro y envio</option>
                 </select></td>
                 <td colspan="2"></td>
                </tr>
                <tr class="ocultos">
                   <td>Oficina</td>
                   <td><select id="SlcOficina" class="form-control blq blqe" tabindex="1"  disabled></select></td>
                   <td>Vendedores</td>
                   <td><select id="SlcVendedores" class="form-control blq blqe" style="width:250px" tabindex="2" disabled ></select></td>
                   <td align="center" >
                    <input  type="text" id="TxtCliente"  class="form-control blq blqe"  placeholder="Buscar Cliente" size="40" tabindex="3" disabled> </td>
                </tr>
                <tr class="ocultos">
                  <td>Fecha Inicial</td>
                  <td><input id="TxtFechaIni"  type="text" class="form-control blqe" size="10" tabindex="4"  ></td>
                  <td>Fecha Fin</td>
                  <td><input id="TxtFechaFin"  type="text" class="form-control blqe" size="10" tabindex="5"  ></td>
                  <td><button class="btn btn-default blqe" id="BtnConsultar"> Consultar</button></td>
                </tr>
                <tr>
                  <td>Numero Factura</td>
                  <td ><input id="TxtNumFactura"  type="text" class="form-control NumFactura blqe" placeholder="Digite N° factura" size="30" onKeyPress="return exclusion(event)"  tabindex="6" ></td>
                  <td colspan="3"><div id="table_tmp"></div></td>
                </tr>
                
                
                <tr>
                  <td colspan="5"><div id="Registro_agregado"></div></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
    </div>
</div>
 <!--<div id="tabs">
    <ul>
        <li id="1"><a href="#vendedores">Vendedores</a></li>
        <li id="2"><a href="#despachos">Despachos</a></li>
     </ul>
     <div id="vendedores">          
            
     </div>
     <div id="despachos">
       
     </div>
 </div>
-->

</body>
</html>
