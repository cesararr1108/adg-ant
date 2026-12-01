<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta charset="utf-8">
    <title>Empaque</title>
    <!-- Latest compiled and minified CSS -->
    <link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
    <!-- Fin Bootstrap Css -->
    <link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
    <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
    <script type="text/javascript" src="../controllers/RegistroEmpaque.js?<?php  echo rand(); ?>"></script>
</head> 
<body>
<input type="hidden" id="TxtOrg"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="TxtCod_sap_emp" value="<?php echo $_SESSION["ses_CodSap"]; ?>" readonly />
<input type="hidden" id="TxtIdu"         value="<?php if(!empty($_SESSION["ses_Id"])){echo $_SESSION["ses_Id"];} ?>" readonly />
<input type="hidden" id="TxtIdDpto"      value="<?php echo $_SESSION["ses_DepId"]; ?>" readonly/>
<input type="hidden" id="Rol"          value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="id_reg_empaque" readonly/>
<input type="hidden" id="numero_h"       readonly/>
<input type="hidden" id="numero_factura" readonly/>
 <table class="form" width="50%" align="center">
 <thead>
   <tr><th colspan="4">REGISTRO DE EMPAQUE</th></tr>
 </thead>
 <tbody>
  <tr>
    <td>BODEGA</td>
    <td colspan="3">
     <select id="TxtOficina" class="form-control"></select>
    </td>
   </tr>
  <tr>
    <td>EMPACADOR</td>
    <td colspan="3"><select class="form-control" id="TxtEmpacador"></select></td>
   </tr>
   <tr>
    <td>N°&nbsp;FACTURA</td>
    <td colspan="3"><input type="text" class="form-control" id="TxtNFactura" onKeyPress="return vnumeros(event)" autofocus /></td>
   </tr>
   <tr>
      <td>CÓDIGO SAP</td>
      <td colspan="3"><input type="text"  id="TxtCod_sap_cliente" class="form-control" readonly/></td>
   </tr>
   <tr>
      <td>NIT</td>
      <td colspan="3"><input type="text" id="TxtNit" class="form-control" readonly/></td>
   </tr>
   <tr>
      <td>CLIENTE</td>
      <td colspan="3"><input type="text" id="TxtCliente" class="form-control" size="50" readonly/></td>
      </tr>
   <tr>
      <td>DEPARTAMENTO</td>
      <td colspan="3"><input type="text" id="TxtDpto" class="form-control" readonly /></td>
      </tr>
   <tr>
      <td>CIUDAD</td>
      <td colspan="3"><input type="text" id="TxtCiudad"  class="form-control" readonly /></td>
   </tr>
   <tr class="Fechas" style="display:none">
     <td>FECHA INICIO</td>
     <td><input type="text" class="form-control" id="fecha_inicio" readonly /></td>
     <td>FECHA FINALIZACIÓN</td>
     <td><input type="text" class="form-control" id="fecha_fin" readonly /></td>
   </tr>
   <thead>
       <tr>
        <th colspan="4">FLETES VS FACTURACION</th>
       </tr>
   </thead>
    <tr>
     <td>LISTA</td>
     <td><input type="text" id="SlcLista" class="form-control" readonly disabled /></td>
     <td>PORCENTAJE AUTORIZADO</td>
     <td><input type="text" id="SlcPcj" class="form-control" readonly disabled/></td>
    </tr>
    <tr>
     <td>VALOR FACTURADO</td>
     <td><input type="text" id="SlcVfactura" class="form-control" readonly disabled /></td>
     <td>VALOR FLETES</td>
     <td><input type="text" id="SlcVfletes" class="form-control" readonly disabled/></td>
    </tr>
    <tr>
     <td>VALOR AUTORIZADO</td>
     <td><input type="text" id="SlcVActual" class="form-control" readonly disabled /></td>
     <td>VALOR COMPENSACIÓN</td>
     <td><input type="text" id="SlcVCompensa" class="form-control" readonly disabled/></td>
    </tr>
   <thead>
       <tr>
        <th colspan="4">DATOS DE EMPAQUE</th>
       </tr>
   </thead>
   <tr>
     <td>CAJAS</td>
     <td><input type="text" id="SlcCajas" class="form-control" onKeyPress="return vnumeros(event)" /></td>
     <td>PAQUETES</td>
     <td><input type="text" id="SlcPaquetes" class="form-control" onKeyPress="return vnumeros(event)"/></td>
   </tr>
   <tr>
     <td>SERIAL CAJA</td>
     <td><input type="text" id="TxtSerialcaja" class="form-control" onKeyPress="return exclusion(event)" value="0"/></td>
     <td>N° BOLSAS</td>
     <td><input type="text" id="TxtNbolsas" class="form-control" onKeyPress="return vnumeros(event)" value="0" /></td>
    </tr>
    <tr>
     <td>SERIAL P.</td>
     <td><input type="text" id="TxtSerialP" class="form-control" onKeyPress="return exclusion(event)" value="0"/></td>
     <td colspan="2" align="left">
       <button class="btn_general StartG scl" id="BtnProceso">Iniciar</button>
	   <button class="btn_general StartG scl" id="BtnProcesoEditar" style="display: none">Editar</button>
       <button class="btn_general NewG scl" onClick="Limpiar();">Limpiar</button>
     </td>
    </tr> 
</tbody>
</table>
<div id="result"></div>

</body>
</html>
