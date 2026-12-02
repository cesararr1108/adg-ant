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
<title>Plan de Oro SANOFI</title>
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
<script type="text/javascript" src="../controllers/POroSanofi.js?<?php  echo(rand()); ?>"></script>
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
<input type="hidden" id="oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"];}else{ "0";}   ?>"  />

 <table class="form" border="0" cellpadding="4" cellspacing="0" width="100%">
<thead> 
  <tr>
     <th colspan="10">PLAN DE ZAFIRO OPELLA</th>
  </tr>
  <tr>
     <td colspan="10" >
       <span class="vendedor" id="vendedor"></span>
     </td>
  </tr>
  <tbody> 
     <tr>       
        <td>Oficina:</td>
        <td><select name="select"  id="oficina_ventas" class="form-control"></select></td>       
     </tr> 
        
        <td>Año:</td>
        <td><select class="form-control" id="ano" disabled></select></td>
    </tr>
    <tr> 
        <td>MesIni:</td>
        <td><select class="form-control" id="mesIni" disabled></select></td>
   </tr> 
   <tr>   
        <td>MesFin:</td>
        <td><select class="form-control" id="mesFin" disabled></select></td>
   </tr>
   <tr>   
        <td>Buscar Cliente:</td>
        <td><input id="cliente" class="form-control" type="text" size="40" placeholder="COD. SAP / NOMBRE" /></td>
  </tr>
  <tr>  
        <td colspan="2"><button class="btn btn-success" id="Exportar">Exportar</button></td>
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

 <div id="dialog" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">EDICIÓN DE REGISTRO</h4>
          </div>
          <div class="modal-body pre-scrollable">
                  <input type="hidden" id="codigo_lab" value="60000970" readonly />
                  <input type="hidden" id="tp_acc" readonly value="0" />   
                  <input type="hidden" id="id_enc" readonly value="0" /> 
                  <table width="100%" class="form" align="center">
                  <tbody>
                    <tr>
                      <thead>
                        <th colspan="2">EDITAR CLIENTE</th>
                      </thead>
                    </tr>
                    <tr>
                      <td>Codigo Sap</td>
                      <td><input  id="e_codigo" class="form-control editCli" readonly/></td>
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
                      <td><input  id="e_monto1" class="form-control editCli" required /></td>
                    </tr>
                    <tr>
                      <td>Compra Opc2</td>
                      <td><input  id="e_monto2" class="form-control editCli" required /></td>
                    </tr>
                    <tr>
                      <td>Compra Opc3</td>
                      <td><input  id="e_monto3" class="form-control editCli" required /></td>
                    </tr>
                    <tr>
                      <td>Nota opc1</td>
                      <td><input  id="e_nota1" class="form-control editCli" required /></td>
                    </tr>
                    <tr>
                      <td>Nota opc2</td>
                      <td><input  id="e_nota2" class="form-control editCli" required /></td>
                    </tr>
                    <tr>
                      <td>Nota opc3</td>
                      <td><input  id="e_nota3" class="form-control" required /></td>
                    </tr>
                  </tbody>
                </table>
          </div>
          <div class="modal-footer">
             <input type="submit" id="Guardar" class="btn btn-success"  value="Guardar">
             <button type="button" id="Eliminar" class="btn btn-danger">Eliminar</button>
             <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

</body>
</html>