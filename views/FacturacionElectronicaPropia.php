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
<title></title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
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
<script type="text/javascript" src="../controllers/FacturacionElectronicaPropia.js?<?php  echo(rand()); ?>"></script>
</head>
<body> 
<!-- <div id="data" style="width: 100%; height: 500px;"></div>-->
    <table class="form" width="100%" id="filtros">
    <thead>
     <tr>
      <th colspan="8">FACTURACIÓN ELECTRÓNICA</th>
     </tr>
    </thead>
    <tbody>
    <tr>
        <td>Organización</td>
        <td> 
         <select id="Organizacion" name="Organizacion" class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
             <?php 
                $org = "";
                if(!empty($_SESSION["ses_NumOrg"])) {$org = $_SESSION["ses_NumOrg"];} 
                if($org == "1000"){  echo '<option value="1">Multidrogas</option>';
                }else{ echo '<option value="2">Roma</option>';
                }
             ?>         
         </select>
        </td> 
     </tr>
     <tr>   
        <td>Año</td>
        <td><select  id="Anio"  class="form-control"></select></td>
     </tr>
     <tr>
        <td>Mes</td>
        <td><select  id="Mes"  class="form-control"></select></td>
     </tr>
     <tr>   
        <td>Dia</td>
        <td><select  id="Dia"  class="form-control"></select></td>
     </tr>
     <tr>   
        <td>Status</td>
        <td>
           <select  id="Status"  class="form-control">
             <option value="T" selected>Todas</option>
             <option value="1">Enviadas</option>
             <option value="0">Pendientes</option>
           </select>
        </td>
     </tr>
    <tr>
     <td colspan="8">
        <button class="btn btn-success btn-sm" type="button" onClick="Consultar()">Consultar</button>
        <button class="btn btn-info btn-sm" type="button" onClick="EnviarCorreoMasivo()">Envio Masivo Emails</button>
     </td>
    </tr>
    <tr>
     <td colspan="2">
       <div id="totales" style="height:50px; 
                       width:99%;                        
                       bottom:0;
                       font-size:20px;
                       margin:0 auto;
                       text-align:right;
                       font-family:Gotham, 'Helvetica Neue', Helvetica, Arial, sans-serif;
                       font-weight:900;
                       padding:2px;	"></div>
     </td>
    </tr>
    <tr>
     <td colspan="2">
       <div id="div_espera"></div>
     </td>
    </tr>
    </tbody>
    </table>
        <div id="cont_general" style="padding:3px ; margin:3px;">
        <div id="Result" style="overflow:scroll;  height:800px;"></div>
        <div><hr></div>    
        
        <!--      <div id="totales" style="height:50px; 
                       width:99%; 
                       position:absolute; 
                       bottom:0;
                       font-size:20px;
                       margin:0 auto;
                       text-align:right;
                       font-family:Gotham, 'Helvetica Neue', Helvetica, Arial, sans-serif;
                       font-weight:900;
                       padding:2px;	"></div>-->
        </div>

    <div id="ModalInfo" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Información documento</h4>
          </div>
          <div class="modal-body pre-scrollable" id="ModalContenido">
           
          </div>
          <div class="modal-footer">
           <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    
     <div id="ModalContenidoPDF" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">VISUALIZAR PDF</h4>
          </div>
          <div class="modal-body" id="ContenidoPDF">              
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>