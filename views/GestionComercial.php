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
<title>Gestion Comerial</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
<!-- Fin Bootstrap Css -->
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/GestionComercial.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="IdUsuario" value="<?php echo trim($_SESSION["ses_Id"]); ?>" readonly />
<input type="hidden" id="Oficina"   value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
<div class="container"><h2>GESTION DE LIDERES COMERCIALES</h2></div>
<div id="exTab2" class="container">	
    <ul class="nav nav-tabs  panel-primary">
        <li class="active"> <a id="tab1" href="#1" data-toggle="tab">Programación</a></li>
        <li><a href="#2" id="tab2" data-toggle="tab">Gestion</a></li>
        <li><a href="#3" id="tab3" data-toggle="tab">-</a></li>
        <li><a href="#4" id="tab4" data-toggle="tab">Reportes</a></li>
    </ul>
    <div class="tab-content ">
	 <div class="tab-pane active" id="1">
       <div class="alert alert-success" role="alert">
        <span class="glyphicon glyphicon-menu-right" aria-hidden="true"></span>
        Registro de información
       </div>
          <select class="form-control" id="TipoProg">
           <option value="S" selected>INDIVIDUAL</option>
           <option value="N">PLANO</option>
          </select>
          <select class="form-control" id="Tipo">
           <option value="PROGRAMADA" selected>PROGRAMADA</option>
           <option value="IMPREVISTO">IMPREVISTO</option>
          </select>
          <hr>
          <div id="op1">
              <select class="form-control" id="Funcion">
                <option value="1">01 - Capacitar a la fuerza de ventas.</option>
                <option value="2">02 - Controlar a través de ADG las visitas de los ejecutivos de venta a clientes</option>
                <option value="3">03 - Cumplir la programación de visitas</option>
                <option value="4">04 - Liderar reuniones con otras áreas</option>
                <option value="5">05 - Mantener relaciones directas con los clientes Pareto, en especial del Grupo de droguerías</option> 
                <option value="6">06 - Propuestas de estrategias innovadoras que generen valor en la relación con el cliente</option>
                <option value="8">08 - Realizar análisis mensual de ventas por productos o marcas en cada uno de los distintos mercados</option>
                <option value="9">09 - Realizar negociaciones con proveedores.</option>
                <option value="10">10 - Realizar negociaciones puntuales con clientes.</option>
                <option value="11">11 - Reporte semanal de novedades</option>
                <option value="12">12 - Velar por el cumplimiento del presupuesto de ventas.</option>
                <option value="13">13 - Seguimiento a rutas productivas.</option>
                <option value="14">14 - Acciones para el desarrollo de las ventas a través de la pw.</option>
                <option value="15">15 - Actividades Proveedores Convenio Año.</option>
              </select>
			 <input type="hidden" id="Fecha_hoy"  value="<?php echo date("d/m/Y");?>">
 			 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
             <input type="date" id="fecha" step="1"   value="<?php echo date("d/m/Y");?>" class="form-control">
          </div>
          <div id="op2">    
              <div class="form-group">
                <div class="input-group input-file" name="Fichier1">
                    <span class="input-group-btn">
                        <button class="btn btn-default btn-choose" type="button">Seleccionar</button>
                    </span>
                    <input type="text" class="form-control" placeholder='Selecciona archivo CSV...' />
                    <span class="input-group-btn">
                        <button class="btn btn-info btn-reset" type="button">Limpiar</button>
                    </span>
                </div>
               </div>
          </div> 
          <input type="button" class="btn btn-success" value="Guardar" onClick="Validar_programacion();">
          </br>
          </br>
          <div id="DatosImportados"></div> 
     </div>
	 <div class="tab-pane" id="2">
         <div class="alert alert-warning" role="alert">
          <span class="glyphicon glyphicon-menu-right" aria-hidden="true"></span>
          Gestion de programación
         </div>
         <label>
             Fecha Inicial:
        </label>
         <input type="date" id="Fechai"  value="<?php echo date("Y-m-01");?>" class="form-control" onChange="BuscarProgramados()">
         <label>
             Fecha final:
        </label>
         <input type="date" id="Fechaf"  value="<?php echo date("Y-m-d");?>" class="form-control" onChange="BuscarProgramados()">
         <input type="hidden" id="Fecha_hoy"  value="<?php echo date("Y-m-d");?>">
         <hr>
         <div id="ResultConsulta"></div>
	 </div>
     <div class="tab-pane" id="3">
		</br>
        <fieldset>
        <legend>Parametros de filtro</legend>
        <table class="form" align="center" width="100%"> 
         <tr>
           <td>Comerciales</td>
           <td>
             <select id="comerciales" class="InputG">
              </select>
           </td>
         </tr> 
         <tr>
           <td>Tipo</td>
           <td>
             <select id="BsTipo" class="InputG">
              <option value="">TODOS</option>
              <option value="PROGRAMADA">PROGRAMADA</option>
              <option value="IMPREVISTO">IMPREVISTO</option>
             </select>
           </td>
         </tr>
          <tr>
           <td>Estado</td>
           <td>
             <select id="BsEstado" class="InputG">
              <option value="T">TODOS</option>
              <option value="1">REALIZADA</option>
              <option value="">NO REALIZADA</option>
             </select>
           </td>
         </tr> 
         <tr>
            <td>Fecha Inicial</td>
            <td colspan="5"><input type="date" id="BsfhIni" align="left" class="InputG"></td>
         </tr>
         <tr>
            <td>Fecha Final</td>
            <td colspan="5"><input type="date" id="BsfhFin" align="left" class="InputG"></td>
         </tr>
         <tr>
            <td colspan="6">
             <button onclick="BuscarProgramados_gerencia();" class="btn_general BuscarG">Consultar</button>
             <button id="Exportar" class="btn_general ExpEx">Exportar</button>
             <button onclick="LimpiarReportes();" class="btn_general NewG">Limpiar</button>
            </td>
         </tr>
        </table>
        </fieldset> 
          <div class="modal-body" id="BuscarProgramados_gerencia">
              
          </div>         
	 </div>
	<div class="tab-pane" id="4">
		</br>
        <fieldset>
        <legend>Parametros de filtro</legend>
        <table class="form" align="center" width="100%"> 
         <tr>
           <td>Comerciales</td>
           <td>
             <select id="comerciales2" class="InputG">
              </select>
           </td>
         </tr> 
		<tr>            
			<td>CASO</td>
			<td>  <select class="form-control" id="Caso_rep">
                <option value="1">01 - Capacitar a la fuerza de ventas.</option>
                <option value="2">02 - Controlar a través de ADG las visitas de los ejecutivos de venta a clientes</option>
                <option value="3">03 - Cumplir la programación de visitas</option>
                <option value="4">04 - Liderar reuniones con otras áreas</option>
                <option value="5">05 - Mantener relaciones directas con los clientes Pareto, en especial del Grupo de droguerías</option>
                <option value="6">06 - Propuestas de estrategias innovadoras que generen valor en la relación con el cliente</option>
                <option value="8">08 - Realizar análisis mensual de ventas por productos o marcas en cada uno de los distintos mercados</option>
                <option value="9">09 - Realizar negociaciones con proveedores.</option>
                <option value="10">10 - Realizar negociaciones puntuales con clientes.</option>
                <option value="11">11 - Reporte semanal de novedades</option>
                <option value="12">12 - Velar por el cumplimiento del presupuesto de ventas.</option>
                <option value="13">13 - Seguimiento a rutas productivas.</option>
                <option value="14">14 - Acciones para el desarrollo de las ventas a través de la pw.</option>
                <option value="15">15 - Actividades Proveedores Convenio Año.</option>
              </select></td> 
    			</tr>
         <tr>
            <td>Fecha Inicial</td>
            <td colspan="5"><input type="date" id="fechai_rep" align="left" class="InputG"></td>
         </tr>
         <tr>
            <td>Fecha Final</td>
            <td colspan="5"><input type="date" id="fechaf_rep" align="left" class="InputG"></td>
         </tr>
         <tr>
            <td colspan="6">
             <button onclick="Reporte();" class="btn_general BuscarG">Consultar</button>
             <button id="Exportar_b"  class="btn_general ExpEx">Exportar</button>
             <button onclick="LimpiarReportes();" class="btn_general NewG">Limpiar</button>
            </td>
         </tr>
        </table>
        </fieldset> 
          <div class="modal-body" id="Reporte_gerencia">
              
          </div>         
	 </div>
 </div>
  
<div id="ModalGestion1" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title" id="titulo_gestion"></h4>
          </div>
          <div class="modal-body" id="body_gestion">
              
          </div>
          <div class="modal-footer" id="footer_gestion">
          </div>
        </div>
      </div>
    </div>
  
<div id="ModalGestion2" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title" id="titulo_gestion2"></h4>
          </div>
          <div class="modal-body" id="body_gestion2">
              
          </div>
          <div class="modal-footer" id="footer_gestion2">
          </div>
        </div>
      </div>
    </div>
</div>

</body>
</html>
