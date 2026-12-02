<?php
header( "Cache-Control: no-cache, must-revalidate" ); // HTTP/1.1
header( "Expires: Sat, 1 Jul 2000 05:00:00 GMT" ); // Fecha en el pasado
include( '../../models/funciones.php' );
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
<title>Maestro de documentos de calidad</title>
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
<script type="text/javascript" src="../../controllers/calidad/CalDocumentos.js?<?php  echo(rand()); ?>" ></script>
</head>
<body>
<input type="hidden" id="oficina"     value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden" id="org"         value="<?php echo $_SESSION["ses_NumOrg"]; ?>"      readonly />
<input type="hidden" id="rol"   value="<?php echo $_SESSION["ses_RolesId"]; ?>"      readonly />
<input type="hidden" id="usuario"   value="<?php echo $_SESSION["ses_Login"]; ?>"      readonly />
<div class="panel with-nav-tabs panel-info">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
      <li class="active"><a href="#Tab1" data-toggle="tab">Documentos</a></li>
      <!-- <li><a href="#Tab2" data-toggle="tab">Obsoletos</a></li>-->
    </ul>
  </div>
  <div class="panel-body"> 
    <!--Modal pdf-->
    <div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg"> 
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">VISUALIZACION DE DOCUMENTO</h4>
          </div>
          <div class="modal-body" id="ContenidoPDF"> </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    <!--Modal pdf-->
    <div class="tab-content">
      <div class="tab-pane fade in active" id="Tab1">
        <table class="form" width="100%">
          <tr>
            <td><label for="SlctTipoDoc">ESTADO DOCUMENTO :</label>
              <select id="SlctTipoDoc" class="form-control">
                <option value="V" selected>VIGENTES</option>
                <option value="O">OBSOLETOS</option>
                <option value="E">ANULADOS</option>
                <option value="D">EN DISTRIBUCION</option>
                <option value="A">APROBADOS</option>
              </select></td>
            <td><label for="SlctProceso">PROCESO DE GESTION :</label>
              <select id="SlctProceso" class="form-control"
                       <?php
                         if($_SESSION["ses_RolesId"]!=1 && $_SESSION["ses_RolesId"]!=8 && $_SESSION["ses_RolesId"]!=17 && $_SESSION["ses_RolesId"]!=118 && $_SESSION["ses_Login"]!='JEPADILLA'){
                              echo "disabled";
                         }
                       ?>
                 >
                <option value="A">TODOS</option>
                <option value="H">H-GESTION HUMANA</option>
                <option value="Q">Q-GESTION INTEGRADA</option>
                <option value="E">E-GESTION ESTRATEGICA</option>
                <option value="F">F-GESTION FINANCIERA</option>
                <option value="L">L-GESTION LOGISTICA</option>
                <option value="C">C-GESTION COMPRAS</option>
                <option value="M">M-GESTION MERCADEO</option>
                <option value="V">V-GESTION COMERCIAL</option>
                <option value="T">T.GESTION TECNOLOGIA</option>
                <?php
                if ( $_SESSION[ "org" ] != '2000' ) {
                  echo '<option value="D">D-GESTION TECNICA</option>';
                }
                ?>
              </select></td>
            <td><label for="sclTipoProceso">TIPO :</label>
              <select class="form-control" id="sclTipoProceso">
                <option value="A">TODOS</option>
                <option value="FR" title="FR">FR - FORMATO</option>
                <option value="PR" title="PR">PR - PROCESO</option>
                <option value="IN" title="IN">IN - INSTRUCTIVO</option>
                <option value="MA" title="MA">MA - MANUAL</option>
                <option value="AN" title="AN">AN - ANEXO</option>
                <option value="DE" title="DE">DE - DOCUMENTO EXTERNO</option>
                <option value="IF" title="IF">IF - INFORMES</option>
              </select></td>
          </tr>
		<tr>
			<td colspan="3">
			  <label for="txtFiltro">FILTRO :</label>
			  <input type="text" class="form-control" placeholder="Filtro general..." id="txtFiltro">
			</td>
		</tr>	
        </table>
        <div id="Result1"></div>
        <!---->
        <div id="ModalInfo" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg"> 
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">INFORMACION DE DOCUMENTOS</h4>
              </div>
              <div class="modal-body" id="ContenidoInfo"> </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade in" id="Tab2"> </div>
    </div>
  </div>
</div>
<div id="Adjuntos" style="display:none">
  <input type="hidden"  id="Id_doc"              readonly />
  <input type="hidden"  id="cod_documento"       readonly />
  <table class="form" cellpadding="1" cellspacing="0" width="80%" align="center ">
    <tr>
      <th colspan="2">ARCHIVOS ADJUNTOS</th>
    </tr>
    <tr>
      <td colspan="2"><div id="Listado_archivos"> </div></td>
    </tr>
  </table>
</div>
</body>
</html>
