<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 //echo $_SESSION["ses_DepId"];
?>
<!--
 MODULO SEGUIMIENTO DE SHOPING DE PRECIOS
 Fecha:10-01-2020
 Ingeniero:Javier Perez Cumplido
-->
<!doctype html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Seguimiento_shoping_precios.js?<?php  echo(rand()); ?>"></script>
<title></title>
</head>
<body bgcolor="#FFFFFF">
<input type="hidden" id="Organizacion" value="<?php echo $_SESSION["ses_OfcVentas"];?>" readonly>
<input type="hidden" id="RolId" value="<?php echo $_SESSION["ses_RolesId"];?>" readonly>
<input type="hidden" id="Ofi" value="<?php echo $_SESSION["ses_OfcVentas"];?>" readonly>
<table class="form" align="center" id="HistorialOpciones" width="100%">
 <thead>	
  <tr>
   <th colspan="6">SEGUIMIENTO SHOPING DE PRECIOS</th>
  </tr>
 </thead>
 <tbody> 
  <tr>
  <tr>
    <td>Proveedor</td>
    <td colspan="3"><select class="form-control" id="proveedor"></select></td> 
  </tr>
  <tr>
    <td >Fecha Inicial:</td>
    <td colspan="6"><input type="text" class="form-control" readonly id="fecha_ini" size="10"></td>
  </tr>
  <tr>
    <td>Fecha Final:</td>
    <td colspan="6"><input type="text" class="form-control" readonly id="fecha_fin" size="10"></td>
  </tr> 
 <tr>
   <td>Oficina</td>
   <td>
	<select id="TxtOficina" class="form-control" /></select>
   </td>
  </tr> 
  <tr>
    <td>Estado:</td>
    <td colspan="3"><select class="form-control" id="estado">
		<option value="0">TODOS</option>
		<option value="GESTION">GESTION</option>
		<option value="SIN_GESTION">SIN GESTION</option>
		</select></td> 
  </tr>
  <tr>
   <td colspan="6">
    <input type="button" class="btn btn-info btn-sm" onclick="Consultar();" value="Consultar" />
    <input type="button" class="btn btn-success btn-sm" id="btn_exportar" onclick="Exportar();" value="Exportar" />
    </td>
  </tr>         
 </tbody>
</table>
</br>
<div id="Result"></div>
<div id="Result_exp" class="hidden"></div>
<div id="ModalGestionar" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">GESTION DE MATERIAL</h4>
          </div>
          <div class="modal-body pre-scrollable">
            <table class="form" width="100%">
             <thead>  
				 <input type="hidden" id="shoping_id_update" readonly> 
				 <input type="hidden" id="shoping_grupo" readonly> 
				 <input type="hidden" id="shoping_codmaterial" readonly> 
				 <input type="hidden" id="shoping_descripcion" readonly> 
                 <tr>
					<td>Solicitud:</td>
                    <td colspan="3">
							<select class="form-control" id="solicitud">
 								<option value="DESCUENTO">DESCUENTO</option>
								<option value="OFERTA">OFERTA</option>
								<option value="LLEVARLO AL PRECIO">LLEVARLO AL PRECIO</option>
								<option value="SOLTAR PREPACK AL PRECIO">SOLTAR PREPACK</option>
								<option value="AMARRE">AMARRE</option>
								<option value="PREPACK">PREPACK</option>
 						</select>
					</td>                				 
				 </tr>
				 <tr>
					<td>Respuesta:</td>
                    <td colspan="3">
							<select class="form-control" id="respuesta">
 								<option value="DESCUENTO">DESCUENTO</option>
								<option value="OFERTA">OFERTA</option>
								<option value="LLEVARLO AL PRECIO">LLEVARLO AL PRECIO</option>
								<option value="SOLTAR PREPACK AL PRECIO">SOLTAR PREPACK</option>
								<option value="AMARRE">AMARRE</option>
								<option value="PREPACK">PREPACK</option>
								<option value="NADA OBTENIDO">NADA OBTENIDO</option>
                             </select>
					</td>                 
				 </tr> 
                <tr>
					<td>Resultado:</td> 
                    <td colspan="3">
						<input type="text" id="resultado" class="form-control"> 

					</td> 
                </tr>    
             </thead> 
            </table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-success" onClick="GuardarGestion();" id="Guardo_gestion">Guardar</button>
             <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
 
</body>
</html>