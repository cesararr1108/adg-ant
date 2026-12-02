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
<link type="text/css" rel="stylesheet" href="../../resources/css/Generales.css?<?php  echo(rand()); ?>" >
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
<script type="text/javascript" src="../../controllers/calidad/ControlDocumentos.js?<?php  echo(rand()); ?>"></script>
<title>Control de documentos</title>
</head>
<body>
<input type="hidden" id="org"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="oficina"     value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden" id="IdRol"       value="<?php echo $_SESSION["ses_RolesId"]; ?>" readonly  />
<input type="hidden" readonly id="Id" value="0" />
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#Tab1" data-toggle="tab">Doc. Pendientes <span  class="badge" id="span_1"></span></a></li>
            <li><a href="#Tab2" data-toggle="tab">Doc. En Revisión <span class="badge" id="span_2"></span></a></li>
            <li><a href="#Tab3" data-toggle="tab">Doc. En Exposición <span class="badge" id="span_3"></span></a></li>       
            <li><a href="#Tab4" data-toggle="tab">Doc. Aprobación <span class="badge" id="span_6"></span></a></li>       
        </ul>
    </div>
    <div class="panel-body">    
    <div class="tab-content">
      <div class="tab-pane fade in active" id="Tab1">
        <div class="row mb-3">
          <div class="col">
            <select class="form-control form-select ofi_pendientes mt-2" id=""></select>
            <button class="btn btn-success" id="consultar-pendientes">Consultar</button>    
          </div>
        </div>
        <div class="" id="Pendientes"></div>
      </div>
      <div class="tab-pane fade in" id="Tab2">
        <div class="row mb-3">
          <div class="col">
            <select class="form-control form-select ofi_pendientes mt-2" id=""></select>
            <button class="btn btn-success" id="consultar-revision">Consultar</button>    
          </div>
        </div>
       <div class="" id="Revision"></div>
      </div>
      <div class="tab-pane fade in" id="Tab3">
        <div class="row mb-3">
          <div class="col">
            <select class="form-control form-select ofi_pendientes mt-2" id=""></select>
            <button class="btn btn-success" id="consultar-exposicion">Consultar</button>    
          </div>
        </div>
       <div class="" id="Exposicion"></div>
      </div>
      <div class="tab-pane fade in" id="Tab4">
          <div class="col">
            <select class="form-control form-select ofi_pendientes mt-2" id=""></select>
            <button class="btn btn-success" id="consultar-aprobacion">Consultar</button>    
          </div>
          <br>
       <div class="" id="Aprobacion"></div>
      </div>
    </div>
    </div>
</div>    


<!--<div id="DivBusqueda"  style="background-color:#ffffff;display:" >
   <table class="form" cellpadding="2" cellspacing="0" border="1" align="center">
        
          <thead>
              <tr>
                <th>Oficina</th>
                <td><select id="SlcOficina" class="InputG">

                </select></td>
                <td>&nbsp;</td>
                <td><button class="btn_general BuscarG" id="BtnListar" >Buscar</button></td>
                <td></td>
                <td><button class="btn_general Regresar" id="Atras" >Atras</button></td>
             </tr>
          </thead>
        
    </table>
     <hr>
     
     <br>
     
       
          
</div>-->

 <div id="ModalAdjuntos" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header alert-info">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">EDICIÓN DE DOCUMENTOS</h4>
      </div>
      <div class="modal-body">
            <input type="hidden"  id="Id_doc" readonly />
            <input type="hidden"  class="id_arch_Adjunto"  readonly />
            <input type="hidden"  id="cod_documento"       readonly />
            <input type="hidden"  id="nombre_adjun"       readonly />
               <table class="form" width="100%">
                  <tr class="tr_archivos">
                      <td>Adjunto</td>
                      <td><input type="file" class="form-control" id="Adjunto" /><div id="des_adjunto"></div> </td>
                  </tr>
                  <tr class="tr_archivos">
                     <td colspan="2"><button class="btn btn-success" id="UploadAdj">ENVIAR</button></td>
                  </tr> 
                  <tr>
                    <th colspan="2">ARCHIVOS ADJUNTOS</th>
                  </tr>
                  <tr>
                     <td colspan="2">
                         <div id="Listado_archivos"></div>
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
<div id="Adjuntos" style="display:none">
</div>
  
 <!--   -->
 <div id="ModalComentarios" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header alert-warning">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">COMENTARIOS DE DOCUMENTOS</h4>
      </div>
      <div class="modal-body">
            <table class="form" width="100%">
               <tr>
                 <td>Comentarios</td>
                 <td>
                   <input type="hidden" readonly id="id_documento" />
                    <textarea class="notas" id="Txtcomentarios" cols="50" rows="3"></textarea>
                 </td>
               </tr>
               <tr>
                 <td align="left" colspan="2"><button class="btn btn-success" id="BtnInsertComent">Comentar</button></td>
               </tr>
               <tr>
                  <td colspan="2">
                     <div id="Listado_comentarios" style="overflow:auto; height:180px; width:100%; border:1px solid #CBCBCB">
                        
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
 <!----------->
 
 
 
 <div id="ModalDistribuciones" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header alert-success">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">DISTRIBUCION Y VIGENCIA DE DOCUMENTOS</h4>
      </div>
      <div class="modal-body">
         <input type="hidden" id="id_doc" value="0" readonly>
		 <input type="hidden" id="doc_ref" value="0" readonly>
         <input type="hidden" id="InputTipoSol" value="" readonly>
          <table class="form" width="100%">
           <tr>
             <td colspan="4"><span id="archiv_adjunto_enviado"></span></td>
           </tr>
           <tr>
              <td>Fecha de vigencia</td>
              <td colspan="3">
                 <input type="text"  class="form-control" id="TxtFecha_vigencia" size="10" readonly />
              </td>
           </tr>
           <tr>
              <td>Versión</td>
              <td><span id="doc_cod"></span></td>
              <td><input type="text"  class="form-control" id="TxtVersion" size="3"  readonly /></td>
              <td><input type="text"  class="form-control" id="TxtCodDoc" readonly onKeyPress="return vnumeros(event)" size="3"  /></td>
           </tr>
           <tr>
              <td>Observaciones</td>
              <td colspan="3">
                <textarea cols="40" rows="5" id="Observaciones" class="notas"></textarea>
              </td>
           </tr>
           <tr>
             <td colspan="4"><button class="btn btn-success" id="BtnGuardarV">Guardar</button></td>
           </tr>
         </table>    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
    </div>
 </div>
 <div id="distribuciones" style="display:none">
     
 </div> 
</body>
</html>