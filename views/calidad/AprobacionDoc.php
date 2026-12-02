<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 session_start();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../controllers/calidad/AprobacionDoc.js?<?php  echo(rand()); ?>"></script>
<title>Aprobacion de Documentos</title>

</head>

<body >
<input type="hidden"  id="org"       value="<?php echo $_SESSION["ses_NumOrg"]; ?>"    readonly />
<input type="hidden"  id="oficina"   value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden"  id="IdRol"     value="<?php echo $_SESSION["ses_RolesId"]; ?>"   readonly  />
<input type="hidden"  id="Id"        value="0"      readonly />
<div id="DivBusqueda"  style="background-color:#ffffff;display:" >
   <table class="form" width="100%">
         <thead>
              <tr>
                 <th colspan="3">APROBACION DE DOCUMENTOS </th>
              </tr>   
         </thead>
         <tbody>
              <tr>
                <td>Oficina</td>
                <td><select id="SlcOficina" class="form-control"></select></td>
                <td><button class="btn btn-default" id="BtnListar" >Buscar</button></td>
              </tr>
         </tbody>        
    </table>
    <div id="Pendientes">
       
     </div>
    
</div>

<div id="ModalAdjuntos" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header alert-info">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">EDICIÓN DE DOCUMENTOS</h4>
      </div>
      <div class="modal-body">
          <table class="form" cellpadding="1" cellspacing="0" width="100%" align="center">
             <tr>
               <thead>
                  <th colspan="2">EDICION DE DOCUMENTOS</th>
               </thead>
             </tr> 
              <tr>
                <td colspan="2"><hr></td>
              </tr>
              <tr>
                 <td colspan="2">
                     <div id="Listado_archivos">
                         
                     </div>
                 </td>
              </tr>
           </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
    </div>
 </div>
  
 <!--   -->
 
  
</body>
</html>