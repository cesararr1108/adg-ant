<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../models/funciones.php' );
session_start();
Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Imagenes Publicitarias</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<!--<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>-->

<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script> 
<script type="text/javascript" src="../controllers/ImagenesPublicitarias.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="CodigoSAP" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
<input type="hidden" id="UsrId" value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"];}?>" readonly>
<input type="hidden" id="Ofi" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" id="Nit" value="<?php if(!empty($_SESSION["ses_Nit"] )){ echo $_SESSION["ses_Nit"] ;}?>" readonly>
<div class="panel with-nav-tabs panel-info">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
      <li id="btn1" class="active"><a href="#dvCreacion" data-toggle="tab">NUEVO</a></li>
      <li id="btn2"><a href="#dvLista" data-toggle="tab">LISTAR</a></li>
    </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane fade in active" id="dvCreacion">
        <input type="hidden" id="IdPublicidad" value="0" readonly>
        <table class="form" align="center" width="100%">
          <thead>
            <tr>
              <th colspan="2">MONTAJE DE BANNER PUBLICITARIO</th>
              <th > <H5 class="text-center"><i class="glyphicon glyphicon-eye-open"></i> Vista previa</H5></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td width="20%">Tipo de publicidad</td>
              <td width="30%"><select class="form-control" id="tipo">
                  <option value="L" >Inicio de sesión</option>
                  <option value="M">Menú ADG</option>
                  <option value="P">0102-Pedidos ADG</option>
                </select></td>
              <td rowspan="6" width="50%"><center>
                  <img  id="imgPreview" style="display: flex; align-content: center ; justify-content: ; " class="img-responsive">
                </center></td>
            </tr>
            <tr>
              <td>Laboratorio</td>
              <td><select id="GrupoArticulo" class="form-control">
                </select></td>
            </tr>
            <tr>
              <td>Fecha Inicial</td>
              <td><input type="text" id="FhInicial" class="form-control"></td>
            </tr>
            <tr>
              <td>Fecha Final</td>
              <td><input type="text" id="FhFinal" class="form-control"></td>
            </tr>
            <tr>
              <td>Imagen - Dimensiones <b>2016 x 1512 Pixeles</b></td>
              <td><form action="#"
							method="POST"
							enctype="multipart/form-data">
                  <input type="file" accept="image/*" type="file" id="ImgPublicidad" class="form-control" accept="image/png"  onchange="previewImage(event, '#imgPreview')">
                </form></td>
            </tr>
            <tr>
              <td>Descripcion</td>
              <td><textarea id="Descripcion" placeholder="Descripcion de la publicidad..." class="notas" cols="40" rows="20"></textarea></td>
            </tr>
            <tr>
              <td colspan="2" align="right"><div class="btn-group btn-group-sm" role="group" aria-label="...">
                  <button onclick="Guardar();" class="btn btn-success"> <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar </button>
                  <button onclick="Limpiar();" class="btn btn-default"> <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> Limpiar </button>
                </div></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="dvLista">
        <table class="form" align="left" align="center" width="100%">
        <thead>
          <tr>
            <th>AÑO</th>
            <th>MES</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><select id="ano" class="form-control">
              </select></td>
            <td><select id="mes" class="form-control">
              </select></td>
          </tr>
        </tbody>
        </table>
        <div id="Result"></div>
        <div id="dvGestionEvento" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg"> 
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">GESTION DE EVENTOS</h4>
              </div>
              <div class="modal-body"> 
                <!-- Modal Cuerpo-->
                <input type="hidden" id="IdEvento" readonly>
                <table class="form" align="center" width="100%">
                  <thead>
                    <tr>
                      <th colspan="2"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td colspan="2"><div id="dvDescripcion"></div></td>
                    </tr>
                    <tr>
                      <td>Documento</td>
                      <td><input type="text" class="form-control" id="Documento"></td>
                    </tr>
                    <tr>
                      <td>Fecha envio Contabilidad</td>
                      <td><input type="text" class="form-control" id="FhContable"></td>
                    </tr>
                    <tr>
                      <td>Fecha envio Proveedor</td>
                      <td><input type="text" class="form-control" id="FhProveedor"></td>
                    </tr>
                    <tr>
                      <td>Valor Total</td>
                      <td><input type="text" class="form-control" id="Vtotal" onKeyPress="return vnumeros(event)"></td>
                    </tr>
                    <tr>
                      <td>Valor Mercadeo</td>
                      <td><input type="text" class="form-control" id="Vmercadeo" onKeyPress="return vnumeros(event)"></td>
                    </tr>
                  </tbody>
                </table>
                <!-- Modal Cuerpo--> 
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-success" onClick="GuardarGestion();">Enviar</button>
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
