<?php 
  header("Cache-Control: no-cache, must-revalidate"); 
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); 
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!--
 Desarrollado por: Inge Cristian Bula martinez
 Fecha  : 2023-08-02
 Modulo : Solicitudes de aumentos de cupos
-->
<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Solicitudes de Cupos</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../lib/MaskMoney/jquery.maskMoney.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>	
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
	
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>


<script type="text/javascript" src="../controllers/SolicitudesCupos.js?<?php  echo(rand()); ?>"></script>

<style>
	.circle-s {
		background: #EEC832;
		border-radius: 50%;
		width: 30px;
		height: 30px;
		display: flex;
		justify-content: center;
		align-items: center;
		text-align: center;
		font-size: 1.4rem;
		font-weight: bold;
	}
	.circle-r {
		background: #F3183A;
		border-radius: 50%;
		width: 30px;
		height: 30px;
		display: flex;
		justify-content: center;
		align-items: center;
		text-align: center;
		font-size: 1.4rem;
		font-weight: bold;
		color: white;
	}
	.circle-a {
		background: #1DE15F;
		border-radius: 50%;
		width: 30px;
		height: 30px;
		display: flex;
		justify-content: center;
		align-items: center;
		text-align: center;
		font-size: 1.4rem;
		font-weight: bold;
		color: white;
	}
</style>	
</head>
<body>
 <input type="hidden" id="Organizacion" value="<?php  if(!empty($_SESSION["ses_NumOrg"])){ echo $_SESSION["ses_NumOrg"];}else{ echo 0;}?>" readonly>
 <input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
 <input type="hidden" id="rol"  value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";}   ?>"  />
 

<div class="panel with-nav-tabs panel-info">
<div class="panel-heading">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#dvNueva" data-toggle="tab"><span class="glyphicon glyphicon-edit" aria-hidden="true">&nbsp;Solicitudes</a></li>
        <li id="libtn2"><a href="#dvGestion" data-toggle="tab" id="btn2"><span class="glyphicon glyphicon-check" aria-hidden="true">&nbsp;Gestion</a></li>  
		<li id="libtn3"><a href="#dvReportes" data-toggle="tab" id="btn3"><span class="glyphicon glyphicon-stats" aria-hidden="true">&nbsp;Reportes</a></li>  
    </ul>
</div>  
<div class="panel-body">
<div class="tab-content"> 
  <div class="tab-pane fade in active" id="dvNueva">  
	  <form action="">
   <div class="container-fluid">     
      <div class="row">
		 <div class="col-lg-12">
			<div class="alert alert-info" role="alert">
			  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
			  <span class="sr-only"></span> <b>SOLICITUD AUMENTOS DE CUPOS DE CARTERA</b>
		 </div>
		</div>
        <div class="col-lg-6">
			
        <table class="form" width="100%">
          <thead>
            <tr>
              <th colspan="2">SELECCIÓN DE CLIENTE</th>
            </tr>
          </thead>
          <tbody>
          <tr>
            <td width="30%">CLIENTE</td>
            <td><input type="text" name="b_cliente" id="b_cliente" class="form-control"></td>
          </tr>
		  <tr>
            <td>CODIGO SAP</td>
            <td><input type="text" name="codigo_sap" id="codigo_sap" class="form-control" readonly disabled></td>
          </tr>
          <tr>
            <td>RAZON SOCIAL</td>
            <td><input type="text" name="r_social" id="r_social" class="form-control" readonly disabled></td>
          </tr>
          <tr>
            <td>NIT</td>
            <td><input type="text" name="nit" id="nit" class="form-control" readonly disabled></td>
          </tr>
          <tr>
            <td>OFICINA DE VENTAS</td>
            <td><input type="text" name="bodega" id="bodega" class="form-control" readonly disabled></td>
          </tr>
          <tr>
            <td>DEPARTAMENTO</td>
            <td><input type="text" name="dpto" id="dpto" class="form-control" readonly disabled></td>
          </tr>
          <tr>
            <td>MUNICIPIO</td>
            <td><input type="text" name="mpio" id="mpio" class="form-control" readonly disabled></td>
          </tr>
         
          </tbody>
        </table></div>
        <div class="col-lg-6">
          <table class="form" width="100%">
          <thead>
            <tr>
              <th colspan="2">DATOS COMERCIALES</th>
            </tr>
          </thead>
           <tbody>
			   <tr>
                <td width="30%">CUPO ACTUAL</td>
                <td><input type="text" name="cupo" id="cupo" class="form-control" readonly disabled></td>
              </tr>
			  <tr>
                <td>LISTA PRECIOS</td>
                <td><input type="text" name="lista" id="lista" class="form-control" readonly disabled></td>
              </tr>
			  <tr>
                <td>CAUSAL</td>
                <td>
					 <select id="causal" class="form-control">
					 </select>
				</td>
              </tr>
              <tr>
                <td>CUPO SUGERIDO</td>
                <td><input type="text" name="cupo_sugerido" id="cupo_sugerido" class="form-control ClassNumero" onKeyPress="return vnumeros(event)" value="0"></td>
              </tr>
			  <tr>
                <td>COMENTARIOS</td>
                <td><textarea class="notas" id="comentario" maxlength="250"></textarea></td>
              </tr>
			   <tr>
                <td>ADJUNTO (PDF)</td>
                <td><input type="file" name="adjuntos" id="adjuntos" class="form-control"></td>
              </tr>
			   <tr>
                <td>PRIORIDAD</td>
                <td>
				  <select class="form-control" id="prioridad">
				   <option value="3">3 - Baja</option>
				   <option value="2">2 - Media</option>
				   <option value="1">1 - Alta</option>
				  </select>	  
				</td>
              </tr>
               <td colspan="2" align="center">
                <input type="button" class="btn btn-success" value="Guardar" id="btn_guardar">
                <input type="button" class="btn btn-default" value="Limpiar" onClick="Limpiar();">
               </td>
             </tr>
           </tbody>
          </table>
        </div>
    </div>
   </div>       
	</form>       
  </div>
  <div class="tab-pane fade in" id="dvGestion">
    <table class="form" width="100%">
     <tbody>
      <tr>
       <td><select id="anio" class="form-control"></select></td>
       <td><select id="meses" class="form-control"></select></td>
       <td>
         <select id="estados" class="form-control">
          <option value="T">Todos los estados</option>
          <option value="S">Solicitadas</option>
          <option value="A">Aprobadas</option>
          <option value="R">Rechazadas</option>
         </select>
       </td>
       <td><select id="Oficinas" class="form-control"></select></td>
       <td><input type="text" placeholder="Filtro de búsqueda" size="60" class="form-control" id="filtro" name="filtro"></td>  
	   <td>
		   <button type="button" class="btn btn-default" aria-label="Left Align" id="btnExport">
			  <i class="fa-regular fa-file-excel" style="color: #4dc534;"></i> Exportar
			</button>
	   </td>  
      </tr>
     </tbody>
    </table>
     <div id="dvResultSolicitudes"></div>
  </div>
 <div class="tab-pane fade in" id="dvReportes">
 <table class="form" width="100%">
     <tbody>
      <tr>
       <td><input type="text" class="form-control" readonly id="fhIni" size="10"></td>
       <td><input type="text" class="form-control" readonly id="fhFin" size="10"></td>       
       <td><select id="OficinasRpt" class="form-control"></select></td>
	   <td><select id="ZonasRpt" class="form-control"></select></td>
	   <td><input type="button" class="btn btn-default" value="Consultar" onClick="ReporteResumen()"></td>
      </tr>
     </tbody>
    </table>
	</br>
	<!--<div class="row">
		<div class="col-md-6">
		   <figure class="highcharts-figure">
				<div id="Gr1"></div>
				<p id="GrDesc1" class="highcharts-description"></p>
		   </figure>
		</div>
		<div class="col-md-6">
		   <figure class="highcharts-figure">
				<div id="Gr2"></div>
				<p id="GrDesc2" class="highcharts-description"></p>
		   </figure>
		</div>	
	</div>	-->
     <div id="dvResultReportes"></div>
	
 </div>
</div>
</div>
</div>

<div id="ModalGestion" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">GESTION SOLICITUD</h4>
      </div>
      <div class="modal-body">
		  <input type="hidden" id="ges_id" value="" class="form-control" disabled readonly>
		  <div class="panel panel-info">
               <div class="panel-heading">SOLICITUD</div>  
			   <table class="form" width="100%">
				   <tbody>
					   <tr>
						  <td width="30%">NOMBRES</td>
						  <td id="dv_nombres"></td> 
					   </tr>
					   <tr>
						  <td>RAZON</td>
						  <td id="dv_razon"></td> 
					   </tr>
					    <tr>
						  <td>PROMEDIO COMPRA TRIMESTRAL</td>
						  <td id="dv_promedio3mes"></td> 
					   </tr>
					   <tr>
						  <td>CUPO SOLICITADO</td>
						  <td id="dv_cupo_solicitado"></td> 
					   </tr>
					   <tr>
						  <td>CAUSAL</td>
						  <td id="dv_causal"></td> 
					   </tr>
					   <tr>
						  <td>COMENTARIOS</td>
						  <td id="dv_comentarios"></td> 
					   </tr>
					   <tr>
						  <td>ADJUNTO</td>
						  <td id="tdAdjunto"></td> 
					   </tr>
				   </tbody>	   
			   </table>	   
		  </div>
		  <div class="panel panel-info">
               <div class="panel-heading">GESTIÓN</div>  
			   <table class="form" width="100%">
				   <tbody>
					   <tr>
						  <td width="30%">ESTADO</td>
						  <td>
						    <select id="ges_estado" class="form-control">
							  <option value="S" selected>SOLICITADO</option>
							  <option value="A">APROBADO</option>
							  <option value="R">RECHAZADO</option>
							 </select> 
						  </td> 
					   </tr>
					   <tr id="trCausalRechazo" style="display:none">
						  <td width="30%">CAUSAL RECHAZO</td>
						  <td>
						    <select id="ges_causal_rechazo" class="form-control">
							  <option value="1">No cumple politica</option>
							  <option value="2">Falta autorizacion documental</option>
							  <option value="3">Cliente con mal habito de pago</option>
							  <option value="4">Bajo score</option>
							  <option value="5">Reportado en listas restrictivas</option>
							  <option value="6">Presenta mora con otros proveedores</option>
							  <option value="7">Promedios de compras bajo</option>
							  <option value="8">Conocimiento previo del cliente (Gerencia General otros)</option>
							  <option value="9">Otro</option>
							</select> 
						  </td> 
					   </tr>
					   <tr>
						  <td>COMENTARIO</td>
						  <td><textarea class="notas" id="ges_comentario" maxlength="250"></textarea></td> 
					   </tr>
					   <tr>
						  <td>CUPO AUTORIZADO</td>
						  <td><input type="text" name="ges_cupo" id="ges_cupo" class="form-control ClassNumero" onKeyPress="return vnumeros(event)" value="0"></td> 
					   </tr>
					   <tr>
						  <td>USUARIO GESTION</td>
						  <td id="ges_usuario"></td> 
					   </tr>
					   <tr>
						  <td>FECHA GESTION</td>
						  <td id="ges_fecha"></td> 
					   </tr>
				   </tbody>	   
			   </table>	   
		  </div>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-success" id="btn_guarda_gestion">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div> 
 <!-----------------------------VISUALIZAR PDF PEDIDO----------------------------------------------------------------------------->
    <div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">VISUALIZAR</h4>
          </div>
          <div class="modal-body" id="ContenidoPDF">              
          </div>
          <div class="modal-footer">
           <div class="btn-group" role="group" aria-label="...">
            <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Cerrar</button>
           </div>
          </div>
        </div>
      </div>
    </div>
<!------------------------------------------------------------------------------------------------>       
  <div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>  
</body>
</html>