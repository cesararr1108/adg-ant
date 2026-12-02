<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
?>
<!doctype html>
<html>
<head> 
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>PQRS</title>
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
<script type="text/javascript" src="../controllers/PQRS_WEB.js?<?php  echo(rand()); ?>"></script>
</head> 
<body>
<input type="hidden" id="cod_sap" value="<?php if(!empty($_SESSION["ses_CodSap"])){echo $_SESSION["ses_CodSap"]; }else{ echo "0";} ?>" />
<input type="hidden" id="Org" value="<?php if(!empty($_GET["org"])){echo $_GET["org"];}else{echo '1000';} ?>"  readonly>
<input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
<div class="panel with-nav-tabs panel-info" id="MyIframe">
    <div class="panel-heading">
        <ul class="nav nav-tabs">            
            <li class="active"><a href="#dvSolicitud" data-toggle="tab" id="btnSolicitud">SOLICITUDES PQRSF</a></li>
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
          <div id="dvSolicitud" class="tab-pane fade in active">
          <div class="row">
           <div class="col-lg-6">
            <div class="panel panel-info">
              <div class="panel-heading">DATOS DE CLIENTE</div>
                <table class="form" align="center" width="100%">
                 <tbody>
                  <tr>
                   <td>Organización</td>
                   <td>
                     <select id="Organizacion" class="form-control">
                          <option value="1000" selected>COMERCIALIZADORA MULTIDROGAS</option>
                          <option value="2000">DISTRIBUIDORA ROMA</option>
                     </select>
                   </td>
                  </tr>
                  <tr>
                   <td>Oficina (Bodega)</td>
                   <td><select id="slc_oficina" class="form-control"> </select></td>
                  </tr>
                  <tr>
                   <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span>  Cliente</td>
                   <td><input type="text"  class="form-control" id="TxtCliente" placeholder="Búsqueda código, nit, nombres, razón comercial"></td>
                  </tr>
                  <tr>
                   <td>Codigo Cliente</td>
                   <td><input type="text"  class="form-control" id="TxtCodigo" readonly></td>
                  </tr>
                  <tr>
                   <td>Vendedor</td>
                   <td><input type="text" readonly class="form-control" id="TxtVendedor" size="40"></td>
                  </tr>
                </tbody>
                </table>   
            </div>   
 </div>  
 <div class="col-lg-6">
   <div class="panel panel-info">
    <div class="panel-heading">DATOS DE PQRSF</div>
        <table class="form" align="center" width="100%">
        <tbody>
         <tr>
           <td>Área</td>
           <td><select id="slc_area" class="form-control"></select></td>
          </tr>
          <tr>
           <td>Tipo</td>
           <td>
              <select id="slc_tipo" class="form-control" disabled>
                 <option value="1">Petición</option>
                 <option value="2">Queja</option>
                 <option value="3">Reclamo</option>
                 <option value="4">Sugerencia</option>
                 <option value="5">Felicitaciones</option>
              </select>
           </td>
          </tr>
          <tr>
           <td>Novedad</td>
           <td><select id="slc_causal" class="form-control" disabled></select></td>
          </tr>
          <tr id="trFact">
           <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Número Factura</td>
           <td><input type="text" id="NumFactura" placeholder="Numero factura" maxlength="10" class="form-control" onKeyPress="return vnumeros_guion(event)"></td>
          </tr>
          <tr>
           <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Telefono</td>
           <td>
             <input disabled type="text" class="form-control" id="Txttelefono" maxlengtd="20" placeholder="Teléfono" onKeyPress="return vnumeros_guion(event)"></td>
          </tr>
          <tr>
           <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Email</td>
           <td><input disabled type="email" class="form-control" id="TxtEmail"  maxlengtd="150"  placeholder="Email" size="40"></td>
          </tr>
          <tr>
           <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Asunto</td>
           <td><input disabled type="text" class="form-control" id="Txtasunto" maxlengtd="255" placeholder="Asunto" size="40"></td>
          </tr>
          <tr>
           <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> Causal</td>
           <td><textarea  disabled type="text" cols="60" rows="5"  class="notas" id="TxtMensaje"  maxlengtd="3000"></textarea></td>
          </tr>
           <tr>
           <td>Adjunto PDF I</td>
           <td>
             <div class="input-group input-group-sm">
                <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>
                <input type="file" readonly disabled class="form-control" id="adjunto1" onchange="return fileValidation('adjunto1')">
             </div>
           </td>
          </tr>
          <tr>
           <td>Adjunto PDF II</td>
           <td>
             <div class="input-group input-group-sm">
                <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>
                <input type="file" readonly disabled class="form-control" id="adjunto2" onchange="return fileValidation('adjunto2')">
             </div>
           </td>
          </tr>
           <tr>
           <td><span class="glyphicon glyphicon-asterisk alert-danger" aria-hidden="true"></span> CAPTCHA</td>
           <td>
   
                <div class="input-group input-group-sm">
                    <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-refresh" onClick="CargarCaptcha()" ></i></span>
                    <canvas id="capatcha"  style="width:100%;  border: 1px solid #ccc; float:left; " height="43"></canvas>
                </div>
                <br>
                <div class="input-group input-group-sm">
                    <span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-pencil"></i></span>
                    <input type="text" name="contra" id="valorCapt" class="form-control" placeholder="Escribe el texto de la imagen" disabled required>
                </div>

           
           </td>
          </tr>
          <tr>
           <td colspan="2">
              <button class="btn btn-primary" id="btn_enviar" >Enviar</button>
              <button class="btn btn-default" id="btn_limpiar" onClick="Limpiar()">Nuevo</button>
           </td>
          </tr>
         </tbody>
        </table>
     </div>
 </div>
</div>
          </div>
        </div>
    </div> 
</div> 
</body>
</html>