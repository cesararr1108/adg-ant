<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  require("../models/funciones.php");
  session_start();
  Redireccionar();
?>
<!doctype html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<!------------------------------------------------------------------------------------------------------------------>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>

<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script>
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>

<script type="text/javascript" src="../controllers/ProgramacionCliente.js?<?php  echo(rand()); ?>"></script>

<!------------------------------------------------------------------------------------------------------------------>
<title>Programacion de Clientes</title>
	
	<style>
		.centro{
			display: flex;
			align-items: center;
			justify-content: center;
			position: absolute;
			z-index: 999;
		}
		.card{
			border-radius: 5px;
			box-shadow: 7px;
			padding: 5px;
			height: auto;
			border: 1px solid #DDDDDD;
			display: flex;
   			align-items: center;
			justify-content: center;
		}
		.card i{
			margin-right: 4px
		}
		
		.card:hover{
		  cursor: pointer; background-color: #CDE7FF;
	    }
		.card_selected{
			border:2px solid #0075C0;
		}
		.canvas{
			width: 99%;
			border: 1 solid #C5C5C5;
			height: 200px;
			border-radius: 5px;
		
			
		}
		.btn-flotante{
			position: absolute;
			top: -5px;
			right: -3px;
			border: none;
			border-radius: 50%;
			text-align: center;
			z-index: 999;
			border: 1px solid #D34447;
		}
		.btn-flotante-d{
			position: absolute;
			top: -5px;
			right: 40px;
			border: none;
			border-radius: 50%;
			text-align: center;
			z-index: 999;
			border: 1px solid #7EB185;
		}
	
	
	</style>	
	
</head>
<body>
<input type="hidden" name="IdVendedor" id="IdVendedor" value="<?php echo $_SESSION["ses_Id"]; ?>" readonly />
<input type="hidden" name="Rol" id="Rol" value="<?php echo $_SESSION["ses_RolesId"] ; ?>" readonly />
<input type="hidden" name="Org" id="Org" value="<?php echo $_SESSION["ses_NumOrg"]  ; ?>" readonly />
<input type="hidden"  id="idUser" value="<?php echo $_SESSION["ses_Id"]; ?>" readonly />
<input type="hidden" name="IdCliente"  id="IdCliente" readonly/>
<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#DvFormProg" data-toggle="tab">Programación</a></li>
            <li id="btnGestion"><a href="#DvGestion" data-toggle="tab">Gestión <span class="badge table-danger" id="n_prog">0</span></a></li>
			<li id="btnGestionPosVenta"><a href="#DvGestionPosVenta" data-toggle="tab">Gestión Post Venta <span class="badge text-bg-secondary" id="n_pos_ventas">0</span></a></li> 
        </ul>
    </div>
    <div class="panel-body">
        <div class="tab-content">
            <div class="tab-pane fade in active" id="DvFormProg">
                <table class="form" align="center" width="100%">
               
                  <thead>
                    <tr>
                      <td colspan="3" align="center">
                         <div id="Notificacion" class="alert alert-danger" role="alert">
                          <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                          <span class="sr-only">Error:</span>LA PROGRAMACION DEBE SER REALIZADA ANTES DE LAS 8:00 A.M. LUEGO SOLO IMPREVISTOS.		  
                         </div>
                      </td>
                    </tr>                    
                  </thead>     
                  <thead>
                    <tr>
                      <th align="center" colspan="3">Datos de programación</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Fecha Programación</td>
                      <td colspan="2"><input readonly type="text" placeholder="Fecha" id="Fecha" class="form-control" /></td>
                    </tr>
                    <tr>
                      <td>Buqueda Cliente</td>
                      <td><input type="text" class="form-control" placeholder="Busqueda de Cliente (Nit,Razon,Nombres)" id="B_Cliente"/> </td>
                      <td>
                        <button class="btn btn-default" id="Search">
                         <span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada
                        </button>
                        <button class="btn btn-default" id="add">
                         <span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Nuevo
                        </button>
                      </td>
                    </tr>
                    <tr>
                      <td>Nombres Cliente</td>
                      <td colspan="2">
                        <input type="text" class="form-control" placeholder="Nombres Cliente" id="NombreCliente" readonly disabled/>
                      </td>
                    </tr>
                    <tr>
                      <td>Nit Cliente</td>
                      <td colspan="2"><input type="text" class="form-control" placeholder="Nit Cliente" id="NitCliente" readonly disabled/></td>
                    </tr>
                    <tr>
                      <td>Razón Social</td>
                      <td colspan="2"><input type="text" class="form-control"  placeholder="Razón Cliente" id="RazonCliente" readonly disabled/></td>
                    </tr>
					<tr>
                      <td>Tipo Cliente</td>
                      <td colspan="2"><input type="text" class="form-control"  placeholder="Tipo Cliente" id="TipoCliente" readonly disabled/></td>
                    </tr>
                    <tr>
                      <td>Tipo Visita</td>
                      <td colspan="2"><select name="Vtipo" id="Vtipo" class="form-control">
                        <option value="P">Programada</option>
                        <option value="I">Imprevista</option>
                      </select></td>     
                    </tr>
                    <tr>
                      <td>Tipo Gestión</td>
                      <td colspan="2">
                       <select name="Vtipo" id="VtipoGestion" class="form-control">
                        <option value="P">Presencial</option>
                        <option value="V">Virtual</option>
                       </select>
                      </td>     
                    </tr>
                    <tr> 
                      <td>Motivo de Visita</td>
                      <td colspan="2">
                       <select name="RazonVisita" id="RazonVisita" class="form-control">
                        <option value="V" selected="selected">Ventas</option>
                        <option value="C">Cartera</option>
                        <option value="P">PQRS</option>
                        <option value="S">PosVenta</option>
                        <option value="O">Otro</option>
                       </select>
                      </td>
                    </tr>
                    <tr> 
                      <td>PUNTO DE ENCUENTRO</td>
                      <td colspan="2">
                      <div class="checkbox">
                        <label><input name="punto_encuentro" type="checkbox" value="P">PUNTO DE ENCUETRO</label>
                      </div>
                      </td>
                    </tr>
                  <thead>
                    <tr>
                      <th align="center" colspan="3">Objetivos de visita</th>
                    </tr>
                  </thead>
                  <tr>
                    <td colspan="3">                    
                     <div class="row">
                        <div class="col-lg-4">
                          <textarea name="ObjVentas"   id="ObjVentas"   placeholder="Ventas"   class="form-control"></textarea>
                        </div>
                        <div class="col-lg-4">
                          <textarea name="ObjCartera"  id="ObjCartera"  placeholder="Cartera"  class="form-control"></textarea>
                        </div>
                        <div class="col-lg-4">
                          <textarea name="ObjJuridica" id="ObjJuridica" placeholder="Juridica" class="form-control"></textarea>
                        </div>
                     </div>                    
                  </tr>
                  <tr>
                    <td colspan="2">
                      <textarea class="notas" id="Notas" placeholder="Digite aqui sus notas adicionales"></textarea>
                    </td>
                    <td>
                      <button class="btn btn-default btn-sm" title="Click aqui para agregar un cliente a la programación"  id="btAgregar">
                        <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Agregar
                      </button>
                    </td>
                  </tr>
                  </tbody>
                </table>
            </div>            
            <div class="tab-pane fade" id="DvGestion">
                <div id="DvProg"></div>

            </div>


			<!--  gestion pos venta  -->
			<div class="tab-pane fade" id="DvGestionPosVenta">
				<div id="DvProgPosVenta"></div>
			</div>

        </div>
    </div>
</div>

	                <!-- Modal -->
                <div class="modal fade bd-example-modal-lg" id="myModal" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">×</button>
                                <h4 class="modal-title">GESTION DE VISITAS - LLAMADAS</h4>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="g_vis_id"  readonly>
								<input type="hidden" id="g_tipo_prog" readonly>
								<input type="hidden" id="g_codigo_sap" readonly>
                                <table class="form" align="center" width="100%">
                                   <td colspan="2">
                                    <button class="btn btn-info form-control" onClick="ContactoCliente();">GUARDAR</button></td>
                                   </tr>
                                  <tr>
                                   <td colspan="2">
                                    <table width="100%" class="form">
                                     <tr>
                                      <td colspan="2" align="justify"><b>PROGRAMACION</b></td>
                                     </tr>
                                     <tr> 
                                      <td id="g_ciudad"></td>
                                      <td id="g_fecha"></td>
                                     </tr>
                                     <tr>
                                       <td colspan="2" align="justify"><b>CLIENTE</b></td>
                                     </tr>
                                     <tr>  
                                       <td id="g_cliente"></td>
                                       <td id="g_razon"></td>
                                     </tr>
                                     <tr>
                                      <td colspan="2" align="justify"><b>ATIENDE</b></td>
                                     </tr>
                                     <tr> 
                                      <td  id="g_vendedor"></td>
                                      <td id="g_email"></td>
                                     </tr>
									 <tr>
                                      <td colspan="2" align="justify"><b>POTENCIAL DE COMPRA CLIENTE</b></td>
                                     </tr>
									 <tr>
                                      <td colspan="2" align="justify">
									    <input type="text" class="form-control" id="g_potencial" onKeyPress="return vnumeros(event)">
									  </td>
                                     </tr>
                                    <tr>
                                      <th align="center" colspan="3"><b>COORDENADAS ACTUALES<b></th>
                                    </tr>
                               
                                      <tr class="no_posventa">
                                        <td>LATITUD</td>
                                        <td colspan="2"><input type="text" class="form-control" id="lat" value="0" readonly></td>
                                      </tr>   
                                      <tr class="no_posventa">
                                        <td>LONGITUD</td>
                                        <td colspan="2"><input type="text" class="form-control" id="lng" value="0" readonly></td>   
                                      </tr>
                                      <tr class="no_posventa">
                                        <td>OBSERVACIONES</td>
                                        <td colspan="2"><input type="text" class="form-control" id="txt" value="0" readonly></td>   
                                      </tr>
                                      <tr class="no_posventa">
                                        <td colspan="3">
                                             <div id="map_canvas" style="height:200px;"></div>
                                        </td>
                                      </tr>
                                    </table>
                                   </td>
                                  </tr>
                                  <tbody>
                                  <tr>
                                   <td colspan="2">
									   
									   <table width="100%">
                                        
                                             <tr class="no_posventa">
                                               <td align="center" valign="top" colspan="2"><img id="ImgVentas" src="../resources/icons/ProgVentas.png" width="35" height="35" title="Sin comentarios" align="absmiddle" onClick="Comentario('V');"><br>
                                                 <b>VENTAS</b></td>
                                             </tr>
                                             <tr class="no_posventa">
                                               <td>Tipo de gestión:</td>
                                               <td>
                                            <select id="venta_concluida_por" class="form-control">
                                             <option value="" selected></option>
                                             <option value="Whatsapp">Whatsapp</option>
                                             <option value="Visita">Visita</option>
                                             <option value="Llamada">Llamada</option>
                                            </select></td>
                                             </tr>
                                             <tr  class="no_posventa">
                                               <td>Evidencia:</td>
                                               <td>
                                                 <!--
                                                 <img class="img-thumbnail" id="Img_guardada" class="img-fluid" alt="Responsive image">
                                                 <input type="file" id="Imgevidencia" class="form-control" accept="image/jpg">-->
												   
												   
<button class="btn btn-success" id="evidencias_wp"  disabled style="float: right"><i class="fa-brands fa-whatsapp text-white "></i></button> 
	<hr>
												  
<div class="card_evidencias container-fluid"  style="display: none"  id="collapseExample">
	<h4>Haz clic sobre los recuadros y presiona ctrl+v</h4>
	<div class="row">
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p1 card">
			<div class="row m-2 botones_acction1 centro" style="display: none" >
		      <button class="btn btn-default download " id="button-download-1"><i class="fa fa-download m-1 text-success"></i></button>
			  <button class="btn btn-default delete " id="button-delete-1"><i class="fa fa-trash m-1 text-danger"></i></button>
			</div>
			<div class="row" style="display:">
				<div class="col-md-12 ">
					<canvas class="canvas" id="evidencia1"></canvas>
				</div>
			</div>
		</div>
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p2 card"  >
			<div class="row m-2 botones_acction2 centro" style="display: none">
		      <button class="btn btn-default download " id="button-download-2"><i class="fa fa-download m-1 text-success"></i></button>
			  <button class="btn btn-default delete " id="button-delete-2"><i class="fa fa-trash m-1 text-danger"></i></button>
			</div>
			<div class="row" style="display:">
				<div class="col-md-12 ">
					<canvas class="canvas" id="evidencia2"></canvas>
				</div>
			</div>
		</div>
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p3 card" >
			<div class="row m-2 botones_acction3 centro"  style="display: none"> >
		      <button class="btn btn-default download " id="button-download-3"><i class="fa fa-download m-1 text-success"></i></button>
			  <button class="btn btn-default delete " id="button-delete-3"><i class="fa fa-trash m-1 text-danger"></i></button>
			</div>
			<div class="row">
				<div class="col-md-12 ">
				<canvas class="canvas" id="evidencia3"></canvas>
				</div>
			</div>	
		</div>						  
 </div>
</div>												   
												   
                                               </td>
                                             </tr>
                                             <tr class="no_posventa">
                                               <td>Objetivos</td>
                                               <td><textarea name="g_obj_ven" readonly class="notas" id="g_obj_ven"></textarea></td>
                                             </tr>
                                             <tr >
                                               <td>Logros</td>
                                               <td><textarea name="g_log_ven" class="notas" id="g_log_ven"></textarea></td>
                                             </tr>
                                             <!--<tr>
                                               <td>Comentario de ventas</td>
                                               <td><textarea name="g_comen_ven" class="notas" id="g_comen_ven"></textarea></td>
                                             </tr>-->
                                           <tr class="no_posventa">
                                           <td>Surtido:</td>
                                           <td>
                                            <select id="g_surtido" class="form-control">
                                             <option value="N" selected>N/R</option>
                                             <option value="E">Excelente</option>
                                             <option value="B">Bueno</option>
                                             <option value="R">Regular</option>
                                            </select>
                                            <input type="text" id="t_surtido" class="form-control" maxlength="30" placeholder="Comentario Surtido">
                                           </td>
										   </tr>
                                          <tr class="no_posventa">   
                                           <td>Servicio:</td>
                                           <td>
                                            <select id="g_servicio" class="form-control">
                                             <option value="N" selected>N/R</option>
                                             <option value="E">Excelente</option>
                                             <option value="B">Bueno</option>
                                             <option value="R">Regular</option>
                                            </select>
                                            <input type="text" id="t_servicio" class="form-control" maxlength="30" placeholder="Comentario Servicio">
                                           </td>
                                           </tr>
                                           <tr class="no_posventa">
                                           <td>Precio:</td>
                                           <td>
                                            <select id="g_precio" class="form-control">
                                             <option value="N" selected>N/R</option>
                                             <option value="E">Excelente</option>
                                             <option value="B">Bueno</option>
                                             <option value="R">Regular</option>
                                            </select>
                                            <input type="text" id="t_precio" class="form-control" maxlength="30" placeholder="Comentario Precio">
                                           </td>
                                           </tr>
                                           <tr class="no_posventa">
                                           <td>Pidio</td>
                                           <td>
                                            <select id="g_pidio" class="form-control">
                                             <option value="S" selected>SI</option>
                                             <option value="N">NO</option>
                                            </select>
                                            <select id="g_criterio_venta" class="form-control">
                                                <option value="1">NO SE ENCONTRABA</option>
                                                <option value="2">NO TIENE FALTANTES</option>
                                                <option value="3">APLAZO PEDIDO</option>
                                                <option value="4">PIDE POR TELEFONO</option>
                                                <option value="5">SALDOS VENCIDOS</option>
                                                <option value="6">PRECIOS ALTOS</option>
                                                <option value="7">OTROS</option>
                                            </select>
                                           </td>
                                          </tr>
                                           <tr class="no_posventa">
                                             <td colspan="2" valign="TOP" >
                                               <fieldset id="producto_sugerido_codificacion" > <legend>Productos-sugeridos-codificacion</legend>
                                                 <table id="psc_contenedor" width="100%" cellpadding="0" cellspacing="0">
                                                   <thead>
                                                     <tr>
                                                       <td>Descripcion</td>
                                                       <td><textarea  class="notas" name="psc_descripcion[]"></textarea></td>
                                                       <td>Presentacion</td>
                                                       <td>
                                                        <select name="psc_presentacion[]" class="form-control">
                                                          <option value="CAJA">CAJA</option>
                                                          <option value="TABLETA">TABLETA</option>
                                                          <option  value="JARABE">JARABE</option>
                                                          <option  value="CAPSULA">CAPSULA</option>
                                                          <option  value="SACHET">SACHET</option>
                                                          <option  value="FRASCO">FRASCO</option>
                                                          <option  value="UNGUENTO">UNGUENTO</option>
                                                          <option  value="AMPOLLA">AMPOLLA</option>
                                                          <option  value="TUBO">TUBO</option>
                                                          <option  value="OTRO">OTRO</option>
                                                        </select>
                                                       </td>
													</tr>	 
													<tr>	 
                                                       <td>Laboratorio</td>
                                                        <td align="justify"><select name="GrupoArt[]" class="form-control GrupoArt"></select></td>
                                                         <td><button id="addmat" type="button" class="btn btn-default success"><span class="glyphicon glyphicon-plus"></span></button></td>
                                                     </tr>
                                                    </thead>
                                                 </table>
                                               
                                             </fieldset>
                                             </td>
                                           </tr>
                                           <tr>
                                             <td colspan="2" valign="TOP">
                                               <fieldset id="enc_pos_venta" > <legend>Pos-venta encuesta</legend>
                                                 <table width="100%" cellpadding="0" cellspacing="0">
                                                   <thead>
                                                     <tr>
                                                       <td>LLego en el tiempo acordado? (<span class="text-danger">Obligatorio</span>)</td>
                                                       <td>
                                                        <select id="llego_pedido" class="form-control">
                                                          <option value="NR">N/R</option>
                                                          <option value="S">Si</option>
                                                          <option  value="N">No</option>
                                                        </select>
                                                       </td>
                                                     </tr>
                                                     <tr>
                                                       <td>Lo facturado llego completo? (<span class="text-danger">Obligatorio</span>)</td>
                                                       <td>
                                                        <select id="llego_completo" class="form-control">
                                                          <option value="NR">N/R</option>
                                                          <option value="S">Si</option>
                                                          <option  value="N">No</option>
                                                        </select>
                                                       </td>
                                                     </tr>
                                                     <tr style="display: none">
														 <td>LLego al precio acordado? (<span class="text-danger">Obligatorio</span>)</td>
                                                       <td>
                                                         <select id="precio_acordado" class="form-control">
                                                          <option value="NR">N/R</option>
                                                          <option value="S">Si</option>
                                                          <option  value="N">No</option>
                                                        </select>
                                                       </td>
                                                     </tr>
                                                     <tr>
                                                       <td>LLego en buen estado? (<span class="text-danger">Obligatorio</span>)</td>
                                                       <td>
                                                         <select id="llego_buen_estado" class="form-control">
                                                          <option value="NR">N/R</option>
                                                          <option value="S">Si</option>
                                                          <option  value="N">No</option>
                                                        </select>
                                                       </td>
                                                     </tr>
                                                    </thead>
                                                 </table>
                                               
                                             </fieldset>
                                             </td>
                                           </tr>
									  	<tr  id="tr_facturas_pos_ventas">
									      <td colspan="2">
											   <h5 class="no_posventa">Facturas </h5>
											  
											  <div id="cargando_facturas_pos_venta" class="alert alert-success">CARGANDO FACTURAS...</div>
											  <div id="listFacturasPosVenta"></div>
										  </td>
									    </tr>
                                        </table>
											<table width="100%" class="no_posventa">
                                              <tr>
                                                  <td align="center" colspan="2">
                                                   <img id="ImgCartera" title="Sin comentarios" src="../resources/icons/ProgCartera.png" width="35" height="35" align="absmiddle" onClick="Comentario('C');"><br><b>CARTERA</b>
                                                  </td>
                                                 </tr>
                                                 <tr>
                                                  <td>Objetivos</td>
                                                  <td><textarea class="notas" id="g_obj_car" readonly></textarea></td>
                                                 </tr>
                                                 <tr>
                                                  <td>Logros</td>
                                                  <td><textarea class="notas" id="g_log_car"></textarea></td>
                                                 </tr>
                                              <tr>
                                                <td>Recaudo:</td>
                                               <td>
                                               
                                                 <select id="g_recaudo" class="form-control">
                                                 
                                                  <option value="S" selected>SI</option>
                                                  <option value="N">NO</option>
                                                 </select>
                                                 <select id="g_criterio_cartera" class="form-control">
                                                    <option value="1">NO TIENE DINERO</option>
                                                    <option value="2">NO SE ENCONTRABA</option>
                                                    <option value="3">NO TIENE CHEQUERA</option>
                                                    <option value="4">CONSIGNA</option>
                                                    <option value="5">APLAZA PAGO</option>
                                                    <option value="6">NO TIENE VENCIMIENTO</option>
                                                 </select>
                                               </td>
                                              </tr>
                                              <tr>
                                               <td>Tipo de Recaudo:</td>
                                               <td>
                                                 <select id="TipoRecaudo" class="form-control">
                                                  <option value="N" selected>N/R</option>
                                                  <option value="E">Efectivo</option>
                                                  <option value="H">Cheque</option>
                                                  <option value="C">Consignación</option>
                                                 </select>
                                               </td>
                                              </tr>
                                             </table>
									</td>
                                  </tr>
                                  <tr class="no_posventa">
                                  <td align="center"><img id="ImgJuridica" src="../resources/icons/ProgJuridica.png" title="Sin comentarios" width="35" height="35" align="absmiddle" onClick="Comentario('J');"><br><b>JURIDICA</b></td>
                                  </tr>
                                  <tr class="no_posventa">
                                  <td>
                                   <table width="100%">
                                     <tr><td>Objetivos:</td><td><textarea class="notas" id="g_obj_jur" readonly></textarea></td></tr>
                                     <tr><td>Logros:</td><td><textarea class="notas" id="g_log_jur"></textarea></td></tr>
                                   </table>
                                  </td>
                                  </tr>
                                  <tr class="no_posventa">
                                  <td align="center" colspan="2"><img id="ImgGerente" title="Sin comentarios" src="../resources/icons/ProgComentario.png" width="35" height="35" align="absmiddle" onClick="Comentario('G');"><br><b>GERENCIAL</b></td>
                                  </tr>
                                  </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                               <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal -->
	
	
<div id="ModalAddClietne" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">CLIENTES NO CREADOS</h4>
      </div>
      <div class="modal-body">
        <!-- Modal Cuerpo-->
         <table class="form" width="100%">
            <tr>
              <thead>
                 <th colspan="2"></th>              
              </thead>
            </tr>
            <tr>
              <td>TELEFONO</td>
              <td><input type="text" class="form-control" id="ImpTelefono" maxlength="13" onKeyPress="return vnumeros(event)"  /></td>
            </tr>
            <tr>
              <td>CLIENTE</td>
              <td><input type="text" class="form-control" id="ImpCliente" /></td>
            </tr>
             <tr>


              <td>DIRECCION</td>
              <td><input type="text" class="form-control" id="ImpDireccion"/></td>
            </tr> 
            <tr>
              <td>GESTIÓN</td>
              <td><textarea t class="form-control" id="ImpGestion" cols="50%" rows="4" ></textarea></td>
            </tr>           
        </table>
       <!-- Modal Cuerpo-->
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="insert">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div> 
<div id="ModalSearchCliente" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">CLIENTES</h4>
      </div>
      <div class="modal-body" >
		  <div id="modal_clientes"></div>
        <!-- Modal Cuerpo-->
         <table class="form" width="100%">
            <tr>
              <thead>
                 <th >SAP</th>              
                 <th>RAZON SOCIAL</th>              
                 <th  style="display:none">NIT</th>                  
                 <th>ULT PROG</th>               
                 <th>CANT MES</th>              
              </thead>
            </tr>
            <tbody id="ListaClientes">
            </tbody>           
        </table>
       <!-- Modal Cuerpo-->
      </div>
      <div class="modal-footer">
         <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>  

 <!--INICIO MODAL DE GESTION DE GEOREFERENCIACION------> 
    <div id="ModalGeoreferencia" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">GEOREFERENCIACIÓN DE VISITA</h4>
          </div>
          <div class="modal-body">
            <div id="Notificacion" class="alert alert-warning" role="alert">
              <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
              <span class="sr-only">INFO : </span>LA PROGRAMACIÓN CON GESTIÓN VIRTUAL NO TIENE EN CUENTA LA GEOLOCALIZACIÓN.		  
             </div>
             <input type="hidden" id="CoordCli" class="form-control" readonly disabled>
             <input type="hidden" id="CoordVis" class="form-control" readonly disabled>
            <table class="form" width="100%">
             <thead>
             </thead>
             <tbody>
              <tr>
                <th colspan="3">UBICACIÓN CLIENTE</th>
              </tr>
              <tr>
               <td>LATITUD - LONGITUD</td>
               <td id="latcli"></td>
               <td id="loncli"></td>
               <td align="center">
                 <button type="button" class="btn btn-default btn-sm" aria-label="Left Align" onClick="VerMapa('C')">
                  <img src="https://maps.google.com/mapfiles/ms/icons/red-dot.png" width="16" height="16">
                </button>
               </td>
              </tr>
              <tr>
                <th colspan="3">UBICACIÓN VISITA</th>
              </tr>
              <tr>
               <td>LATITUD - LONGITUD</td>
               <td id="latvis"></td>
               <td id="lonvis"></td>
               <td align="center">
                 <button type="button" class="btn btn-default btn-sm" aria-label="Left Align" onClick="VerMapa('V')">
                  <img src="https://maps.google.com/mapfiles/ms/icons/green-dot.png" width="16" height="16">
                </button>
               </td>
              </tr>
              <tr>
                <th colspan="4">ESTADO</th>
              </tr>
              <tr>
               <td>DIFERENCIA DISTANCIA</td>
               <td colspan="3" id="gdiferencia"></td>
              </tr>
              <tr>
               <td>ESTADO</td>
               <td colspan="3" id="gestado"></td>
              </tr>
              <tr>
               <td colspan="4" align="center">
               <hr>
                <button type="button" class="btn btn-info btn-sm" aria-label="Left Align" onClick="ActualizarCoordenadas()">
                  SOLICITAR ACTUALIZACIÓN DE COORDENADAS DE CLIENTE SEGÚN VISITA ACTUAL
                </button>
                <hr>
                </td>
              </tr>
             </tbody>
            </table>
            <div id="MapaGoogle" style="width: 100%; height: 350px;"></div>
          </div>   
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>  
    <!--FIN MODAL DE GESTION DE GEOREFERENCIACION------> 
</body>
</html>