<?php 
 /*DESARROLLADO POR ING CRISTIAN BULA 09-12-2016*/
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>
<html>
<head> 

<title>Modulo de pedidos WEB - SAP</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/blitzer/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/daterangepicker/daterangepicker.css">

<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="https://maps.google.com/maps/api/js?v=3&language=es&key=AIzaSyAiEVx_nyyrkNci_hWB_fMuUAkKn_OH_b8"></script>
<script type="text/javascript" src="../lib/js/GoogleMapsPropios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/moment/moment.min.js"></script>
<script type="text/javascript" src="../resources/daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../resources/inputmask/min/jquery.inputmask.bundle.min.js"></script>
<script>

(function ($, document) {
    var keys = {a:65,b:66,c:67,d:68,e:69,f:70,g:71,h:72,i:73,j:74,k:75,l:76,m:77,n:78,o:79,p:80,q:81,r:82,s:83,t:84,u:85,v:86,w:87,x:88,y:89,z:90,"0":48,"1":49,"2":50,"3":51,"4":52,"5":53,"6":54,"7":55,"8":56,"9":57,f1:112,f2:113,f3:114,f4:115,f5:116,f6:117,f7:118,f8:119,f9:120,f10:121,f11:122,f12:123,shift:16,ctrl:17,control:17,alt:18,option:18,opt:18,cmd:224,command:224,fn:255,"function":255,backspace:8,osxdelete:8,enter:13,"return":13,space:32,spacebar:32,esc:27,escape:27,tab:9,capslock:20,capslk:20,"super":91,windows:91,insert:45,"delete":46,home:36,end:35,pgup:33,pageup:33,pgdn:34,pagedown:34,left:37,up:38,right:39,down:40,"!":49,"@":50,"#":51,"$":52,"%":53,"^":54,"&":55,"*":56,"(":57,")":48,"`":96,"~":96,"-":45,_:45,"=":187,"+":187,"[":219,"{":219,"]":221,"}":221,"\\":220,"|":220,";":59,":":59,"'":222,'"':222,",":188,"<":188,".":190,">":190,"/":191,"?":191};
    $.key = $.fn.key = function (code, fn) {
        if (!(this instanceof $)) { return $.fn.key.apply($(document), arguments); }

        var i = 0,
            cache = [];

        return this.on({
            keydown: function (e) {
                var key = e.which;
                if (cache[cache.length - 1] === key) return;
                cache.push(key);

                i = key === code[i] || ( typeof code === 'string' && key === keys[code.split("+")[i]] ) ? i + 1 : 0;
                if ( i === code.length || ( typeof code === 'string' && code.split('+').length === i ) ) {
                    fn(e, cache);
                    i = 0;
                }
            },
            keyup: function () {
                i = 0;
                cache = [];
            }
        });
    };
})(jQuery, document);
</script>
<script type="text/javascript" src="../controllers/PW-LAF.js?<?php  echo(rand()); ?>"></script>  


<style>
    [data-notify] { z-index: 9999 !important; }
	/*.loading_cliente{
		background: url('../resources/icons/Spinner-1s-200px.gif');
		background-repeat: no-repeat;
		background-size: 30px 30px;
		background-position: left;
		padding-left: 32px;
	}
	.table_laf_select{
		background-color: #EBCCD1;
	}*/
	.datos tbody tr td{
		font-size: 0.6em;
		padding: 1px;
	}
	.swal2-popup {
  		font-size: 1.5rem !important;
	}
</style>
<!------------------------------------------------------------------------------------------------------------------>

</head>
<body>

<div id="data"></div>
 <input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
 <input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
 <input type="hidden" id="CodigoSAP" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
 <input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
 <input type="hidden" id="Ofi" value="<?php if(!empty($_SESSION["ses_OfcVentas"] )){ echo $_SESSION["ses_OfcVentas"] ;}?>" readonly>
 <input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
 <input type="hidden" id="Nit" value="<?php if(!empty($_SESSION["ses_Nit"] )){ echo $_SESSION["ses_Nit"] ;}?>" readonly>
 <input type="hidden" id="AbrirVentas" value="<?php if(!empty($_GET["eve"] )){ echo $_GET["eve"] ;}?>" readonly>

<div class="panel with-nav-tabs panel-danger" style="min-width:100%;">
<div class="panel-heading">
    <ul class="nav nav-tabs">
        <li class="active" id="liTerceros"><a href="#dvClientes" data-toggle="tab">Cliente</a></li>
        <li class="disabled disabledTab" id="liProductos"><a href="#dvProductos" id="btnProductos">Productos</a></li>
        <li class="disabled disabledTab" id="liPedidos">
        	<a href="#dvPedidos"   id="btnPedidos">Pedido<span class=" badge  bg-danger" id="n_ped_temp"></span>
       		</a>
        <li class="dropdown">
            <a href="#" data-toggle="dropdown">Gestión <span class="caret"></span></a>
            <ul class="dropdown-menu" role="menu">
                <li role="separator"><b>Pedidos</b></li>
                <li><a href="#dvRecuperar" id="btnTemporales" data-toggle="tab"><span class="glyphicon glyphicon-menu-right"></span>Propios</a></li>
                <li><a href="#dvRecuperarTerceros" id="btnTempTerceros" data-toggle="tab"><span class="glyphicon glyphicon-menu-right"></span>Terceros</a></li>
            </ul>
        </li>
        
       
    </ul>
</div>
<div class="panel-body">
<div class="tab-content">
    <div class="tab-pane fade in active" id="dvClientes">
           <div id="dvCentros"></div>
           <table id="tb_tercero"  class="form_laf" width="100%" align="center" cellpadding="5" cellspacing="0">
            <thead>
              <tr>
               <th colspan="3" align="center">SELECCION DE CLIENTES PARA PEDIDOS LAF</th>
              </tr>
            </thead>
            <tbody>
             <tr> 
              <td width="30%">Cliente</td>
              <td width="69%"><input type="text" id="txt_cliente"  class="form-control" placeholder="Busqueda de clientes" ></td>
              <td id="colCliente"></td>
             </tr> 
             <tr>
              <td>Oficina Ventas (Bodega)</td>
              <td colspan="2"><select id="txt_oficina" class="form-control"></select></td>
             </tr>
             </tr>
              <td>Destinatario</td>
              <td colspan="2"><select id="txt_destinatario" class="form-control"></select></td>
             </tr>
             <tr> 
              <td>Telefono</td>
              <td colspan="2"><input type="text" id="txt_tel" class="form-control" readonly></td>
             </tr>
             <tr id="trCupo">
              <td>Cupo Credito</td>
              <td colspan="2"><input type="text" id="txt_cupo" class="form-control" readonly></td>
             </tr>
             <tr id="trCondicion"> 
              <td>Plazo</td>
              <td colspan="2"><input type="text" id="txt_plazo" class="form-control" readonly/></td>
             </tr>
             <tr> 
            	  <thead>
             	    <th colspan="2" align="center" class="alert-danger">SELECCION DE MEDICO</th>
                  </thead>
             </tr>
             <tr>
             	<td>Medico</td>
             	<td><input type="hidden" readonly id="id_medico" value="0" ></inpu> <input type="text" class="form-control datos_med" id="text_busqueda_med"  disabled placeholder="nombre medico/reg med/ced."> </td>
             </tr>
             <tr>
             	<td>Consultorio</td>
             	<td><input type="text" class="form-control datos_med" id="text_consultorio" readonly ></td>
             </tr>
             <tr>
             	<td >Especialidad</td>
             	<td><input type="text" class="form-control datos_med border border-warning" id="text_especialidad" readonly ></td>
             </tr>
             <tr>
              <td colspan="2" align="center">
                <button type="button" class="btn btn-default" id="btnLimpiar" onClick="Limpiar();">
                  <span class="glyphicon glyphicon-file" aria-hidden="true"></span> Nuevo
                </button>
                <button type="button" class="btn btn-default" id="btnMas" data-toggle="modal" data-target="#ModalMasCliente" onClick="Comportamiento()">
                  <span class="glyphicon glyphicon-list" aria-hidden="true"></span> Mas
                </button>
                 <button type="button" class="btn btn-default btnTerceros">
                  <span class="glyphicon glyphicon-user" aria-hidden="true"></span>Terceros
                </button>
              </td>
             </tr>
            </tbody>
           </table>  
                             
                                      
          <div id="ModalTerceros" class="modal fade bd-example-modal-lg" role="dialog">
              <div class="modal-dialog modal-lg" style="width: 90%">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">ADMINISTRACION DE TERCEROS CLIENTES/MEDICOS</h4>
                  </div>
                  <div class="modal-body">    
                  
                   <!-- <iframe id="IframeCrearMedico" src="CreacionMedico.php" width="100%" style="border: none;"></iframe>-->
                  
                  
                     <div class="panel with-nav-tabs panel-danger" id="formulario_terceros">
                         <div class="panel-heading">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#dvTerceros" data-toggle="tab">Terceros</a></li>
                                    <li class=""><a href="#dvMedicos" data-toggle="tab">Medicos</a></li>
                               </ul>
                         </div>
                         <div class="panel-body">
                            <div class="tab-content">
                              <div class="tab-pane fade in active" id="dvTerceros">
                                 <form class="" id="form_terceros"  onSubmit="return false">
                                 	
                               	  <input type="hidden" readonly id="id_tercero" value="0">
                                  <table class="table " cellpadding="2" cellspacing="1" width="100%">
                                  	<tr>
                                  		<td>Perfil</td>
                                  		<td colspan="2"><select class="form-control form-control-sm" id="tercero_perfil_tri">
                                  			
                                  			<option value="N" selected>Persona natural</option>
                                  			<option value="J">Persona jueridica</option>
                                  		</select></td>
                                  	</tr>
                                    <tr>
                                  		<td>Tipo doc</td>
                                  		<td colspan="2">
											<select class="form-control form-control-sm" id="tercero_tipo_doc">
												<option value="CC" selected>Cédula de ciudadania(CC)</option>
												<option value="TI">Tarjeta identidad(TI)</option>
												<option value="CE">Cédula extranjera(CE)</option>
											</select>
                                  		</td>
                                  	</tr>
                                   	<tr>
                                  		<td>Nit/Cédula</td>
                                  		<td width="60%"><input type="text" autocomplete="off" class="form-control form-control-sm tab_terceros" id="tercero_nit" maxlength="16" tabindex="1" onKeyPress="return vnumeros(event)">
                                  		</td>
                                  		<td width="5%">
                                  				<input type="text" autocomplete="off" class="form-control form-control-sm"  maxlength="1" style="width: 40px;" onKeyPress="return vnumeros(event)" id="tercero_digito" value="0" >
                                  		</td>
                                  	 
                                  	</tr>
                                      <tr  id="tr_ter_razon_comercial">
                                  		<td>Razón comercial</td>
                                  		<td colspan="2"><input type="text" autocomplete="off" maxlength="20" class="form-control form-control-sm tab_terceros" tabindex="2" id="tercero_razon_comercial"></td>
                                  	</tr>
                                    <tr>
                                  		<td>Nombres</td>
                                  		<td colspan="2"><input type="text" autocomplete="off" maxlength="20" class="form-control form-control-sm tab_terceros" tabindex="3" id="tercero_nombres"></td>
                                  	</tr>
                                    <tr>
                                  		<td>Apellidos</td>
                                  		<td colspan="2"><input type="text" autocomplete="off" class="form-control tab_terceros" tabindex="4" id="tercero_apellidos"></td>
                                  	</tr>
                                    <tr>
                                  		<td>Celular</td>
                                  		<td colspan="2"><input type="text" autocomplete="off" class="form-control tab_terceros" tabindex="5"  id="tercero_celular" onKeyPress="return vnumeros(event)"></td>
                                  	</tr>
                                  	<tr>
                                  		<td>Dirección</td>
                                  		<td colspan="2"><input type="text" autocomplete="off" class="form-control form-control-sm tab_terceros" tabindex="6"  id="tercero_direccion"></td>
                                  	</tr>
                                   	<tr>
                                  		<td>Email</td>
                                  		<td colspan="2"><input type="text" autocomplete="off" class="form-control form-control-sm tab_terceros" tabindex="7"  id="tercero_email"></td>
                                  	</tr>
                                   	<tr>
                                  		<td>Cumpleaños</td>
                                  		<td  colspan="2"> 
                                  			
                                  			<table cellpadding="0" cellspacing="0" width="100%">
                                  				<tr>
                                                    <td>Año</td>
                                  					<td>                                  		
													  <select class="form-control form-control-sm" id="tercero_anio"></select>
                                  					</td>
                                                    <td>Mes</td>
                                  					<td>                                  		
													  <select class="form-control form-control-sm" id="tercero_mes"></select>
                                  					</td>
                                  					<td>Dia</td>
                                  					<td>
                                  					   <select class="form-control form-control-sm" id="tercero_dia"></select>	
                                  					</td>
                                  					
                                  				</tr>
                                  			</table>
                                  		</td>
                                  	</tr>
                                  	<tr>
                                  		<td>Genero</td>
                                  		<td colspan="2"><select class="form-control form-control-sm" id="tercero_sexo">
                                  			<option value="">Prefiero no decir</option>
                                  			<option value="M">Masculino</option>
                                  			<option value="F">Femenino</option>
                                  		</select></td>
                                  	</tr>
                                  	<tr>
                                  		<td class="" colspan="3">
                                  			<button class="btn btn-danger tab_terceros" tabindex="8" onKeyUp="KeyCargarCliente(event)"   id="cliente_nuevo">Cargar cliente</button>
                                  		</td>
                                  	</tr>
								  </table>  
                                    </form>
                                   
                              </div>
                              <div class="tab-pane fade in" id="dvMedicos">                                
  
                              <iframe src="CreacionMedico.php?sol_mod=1" width="100%" height="400px" style="border: none;"></iframe>
                                
                              </div>
                              <div class="tab-pane fade in" id="dvListarMedicos">
                                   
                                   <table class=" " cellpadding="0" cellspacing="0" width="100%">
                                   		<tr>
                                   			<td>Buscar</td> 
                                   			<td><input type="search" id="filtro_medicos" class="form-control " placeholder="Nit/Nombre/Epecializacion" ></td>
                                   			<td><button class="btn btn-success" id="Buscar_medicos">
                                   				<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>Listar todos
                                   			</button></td>
                                   		</tr>
                                   		<tr>
                                   			<td colspan="2">
                                   				
                                   				<div id="result_medios">
                                   					
                                   				</div>
                                   			</td>
                                   		</tr>

                                   </table>
                                   
                              </div>  
                            </div>
                         </div>
                      </div>  
                  </div>
                  <div class="modal-footer">
                    <!--<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>-->
                  </div>
                </div>
              </div>
            </div> 
           
           
           <div id="ModalMasCliente" class="modal fade bd-example-modal-lg" role="dialog">
              <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">INFORMACION ADICIONAL DE CLIENTE</h4>
                  </div>
                  <div class="modal-body">          
                   <table class="form_laf" width="100%">
                      <tbody>
                        <tr>
                          <td>Codigo</td>
                          <td><input type="text" id="txt_codigoSap" class="form-control" readonly></td>
                        <tr> 
                        </tr>
                        <tr> 
                          <td>Nit</td>
                          <td><input type="text" id="txt_nit" class="form-control" readonly></td>
                        </tr>
                        <tr> 
                          <td>Ciudad</td>
                          <td><input type="text" id="txt_ciudad" class="form-control" readonly></td>
                        </tr>
                          <td>Direccion</td>
                          <td><input type="text" id="txt_dir" class="form-control" readonly></td>
                        </tr>
                        <tr> 
                          <td>Vendedor</td>
                          <td><input type="text" id="txt_vendedor" class="form-control" readonly></td>
                       </tr>
                       <tr> 
                          <td>Televendedor</td>
                          <td><input type="text" id="txt_televendedor" class="form-control" readonly></td>
                       </tr>
                       <tr>
                          <td>Lista Precios</td>
                          <td><input type="text" id="txt_lista" class="form-control" readonly></td>
                       </tr>
                       <tr>
                          <td>Condicion de Pago</td>
                          <td><input type="text" id="txt_condicion" class="form-control" readonly></td>
                       </tr>
                       <tr> 
                          <td>Institucionales</td>
                          <td><input type="text" id="txt_institucional" class="form-control" readonly>
                       </tr>
                       <tr>     
                          <td>Controlados</td>
                          <td><input type="text" id="txt_controlado" class="form-control" readonly></td>
                       </tr>    
                       <tr>
                          <td>Descuento Financiero %</td>
                          <td><input type="text" id="txt_descuento" class="form-control" readonly/></td>
                       </tr>
                       
						 <tr>
						  <td>Email</td>
						  <td colspan="2"><input type="text" id="txt_mail" class="form-control" readonly></td>
						 </tr>
						 <tr id="trTipoPed"> 
						  <td>Pedido de Integración</td>
						  <td colspan="2">
						   <select id="TxtIntegracion" class="form-control">
							 <option value="N" selected>NO</option>
							 <option value="S">SI</option>
						   </select>
						  </td>
						 </tr>
                       </tbody>
                      </table>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div> 
       <!---FIN DIV CLIENTES-------------------------------------------------------------------------------------------->
    </div>
    <div class="tab-pane fade" id="dvProductos"> 
       <!---INICIO DIV PRODUCTOS---------------------------------------------------------------------------------------->
             <div class="container_vtotal">
          <table class="tableinfo_laf" align="center">
            <thead>
              <tr>
                <th align="center">&nbsp; &nbsp; &nbsp;VALOR TOTAL PEDIDO - <input type="text" id="txt_total" class="sin_borde" readonly disabled></th>
              </tr>
            </thead>
          </table>
          </div>
          <table class="form" width="100%">
           <tr>
             <td colspan="2">
               <div id="n_resultados" class="n_resultados"></div>
             </td>
           </tr>
           <tr>
               <td width="95%"><input type="text" id="txt_bproductos" autocomplete="off" placeholder="F2 - Descripción de producto : Nombre - Codigo - Grupo" class="form-control" ></td>       
               <td width="5%" align="center">
                 <button type="button" class="btn btn-default" id="btnMas" data-toggle="modal" data-target="#ModalAjustesBusqueda">
                  <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                </button>
               </td>
            </tr>
          </table> 
          <div id="ModalAjustesBusqueda" class="modal fade bd-example-modal-lg" role="dialog">
              <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Configuracion de busqueda</h4>
                  </div>
                  <div class="modal-body">
                      <table class="form_laf" width="100%">
                       <tr>
                           <td>Stock</td>
                           <td><div id="DvChkStock" class="DivCheckBox DivCheckBoxTrue"></div></td>
                       </tr>
                       <tr>
                           <td>Descuentos</td>
                           <td><div id="DvChkDctos" class="DivCheckBox"></div></td>
                       </tr>
                       <tr>
                           <td>Bonificados</td>
                           <td><div id="DvChkBonif" class="DivCheckBox"></div></td>
                       </tr>
                       <tr>
                           <td>KIT'S</td>
                           <td><div id="DvChkKits"  class="DivCheckBox"></div></td>
                       </tr>
                       <tr>
                           <td>Numero Temporal</td>
                           <td align="center"><input type="text" id="txt_numero" value="0" class="form-control" readonly></td>
                       </tr>
                       <tr>
                           <td>Numero SAP</td>
                           <td align="center"><input type="text" id="txt_numero_sap" class="form-control" readonly></td>
                       </tr>
                       <tr>
                           <td>Importar Plano [codigo,cantidad]</td>
                           <td align="center"><input type="file" id="filename" name="filename" class="form-control" readonly></td>
                       </tr>
                     </table>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div> 
             <div id="dvResultProductos" ></div>	


       <!---FIN DIV PRODUCTOS------------------------------------------------------------------------------------------->
    </div>
    <div class="tab-pane fade" id="dvPedidos">
       <!---INICIO DIV PEDIDOS------------------------------------------------------------------------------------------>
            <div id="ModalInfoBonificados" class="modal fade bd-example-modal-lg" role="dialog">
              <div class="modal-dialog modal-lg">
                <!-- Modal content-->
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">INFORMACION DE BONIFICADOS</h4>
                  </div>
                      <div class="modal-body" id="ContenidoInfoBonificados"></div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div>   
        <div id="dvResultPedidos"></div>
       <!---FIN DIV PEDIDOS--------------------------------------------------------------------------------------------->
    </div>
    <div class="tab-pane fade" id="dvRecuperar">
       <!---RECUPERAR PEDIDOS PROPIOS----------------------------------------------------------------------------------->
        <div id="DvRecuperables"></div>
       <!---FIN RECUPERAR PEDIDOS PROPIOS------------------------------------------------------------------------------->
    </div>
    <div class="tab-pane fade" id="dvRecuperarTerceros">
       <!---RECUPERAR PEDIDOS DE TERCEROS------------------------------------------------------------------------------->
              <input type="hidden" id="txtCodigoSAP" readonly disabled>
              <table class="form_laf" align="center" width="100%">
                  <thead>
                   <tr>
                    <th colspan="3">PEDIDOS DE TERCEROS</th>
                   </tr>
                  </thead>
                  <tbody>
                   <tr>
                    <td>Cliente</td>
                    <td><input type="text" id="txtCliente" placeholder= "Cliente" class="form-control"></td>
                   </tr>
                   <tr style="display:none;">
                    <td>Zona de ventas</td>
                    <td><select id="txtZonas" class="form-control"></select></td>
                   </tr>
                   <tr>
                    <td>Clase de Pedido</td>
                    <td>
                     <select id="txtClasePedido" class="form-control">
                      <option value="ZLAF">ZLAF - PEDIDOS LAF</option>
                     </select>
                    </td>
                   </tr>	
                   <tr>
                    <td>Fechas Inicial</td>
                    <td colspan="2"><input type="text" id="txtFecha1" placeholder="Fecha Inicial" class="form-control"></td>
                   </tr>
                   <tr>
                    <td>Fechas Final</td>
                    <td colspan="2"><input type="text" id="txtFecha2" placeholder="Fecha Final" class="form-control"></td>
                   </tr>
                   <tr>
                    <td>Oficina de ventas</td>
                    <td colspan="2">
                       <select id="FiltroOficinaVentas" class="form-control">
                        
                       </select>
                    </td>
                   </tr>
                   <tr>
                    <td colspan="3">
                      <button class="btn btn-info btn-sm" onClick="GestionPedidos();">Buscar</button>
                      <button class="btn btn-default btn-sm" onClick="LimpiarGestionPedido();">Limpiar</button>
                    </td>
                   </tr>
                  </tbody>
                 </table>
                 <div class="btn-group" role="group" aria-label="...">
                          <button type="button" class="btn btn-sm btn-danger"  onClick="FiltrosTipoPedidos('T')"><b>T</b>emporal</button>
                          <button type="button" class="btn btn-sm btn-warning" onClick="FiltrosTipoPedidos('P')"><b>P</b>edido</button>
                          <button type="button" class="btn btn-sm btn-success" onClick="FiltrosTipoPedidos('E')"><b>E</b>ntrega</button>
                          <button type="button" class="btn btn-sm btn-info"    onClick="FiltrosTipoPedidos('O')"><b>O</b>rden</button>
                          <button type="button" class="btn btn-sm btn-primary" onClick="FiltrosTipoPedidos('F')"><b>F</b>actura</button>
                          <button type="button" class="btn btn-sm btn-default" onClick="FiltrosTipoPedidos('A')"><b>TODOS</b></button>
                 </div>
                 <div id="VtotalTerceros"></div>
                 <div id="DvRecuperablesTerceros"></div>
       <!---FIN RECUPERAR PEDIDOS DE TERCEROS--------------------------------------------------------------------------->
    </div>
    
</div>
</div>
</div>

   <!-------------------------MENU DE OPCIONES PARA PEDIDOS---------------------------------------------------------------------->
    <div id="ModalOpciones" class="modal fade bd-example-modal-md" role="dialog">
      <div class="modal-dialog modal-md">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Menú</h4>
          </div>
          <div class="modal-body" id="ContenidoModalOpciones">
                 <!--inputs ocultos---> 
                  <input type="hidden" id="ped_valor_total"  disabled readonly>
                  <input type="hidden" id="ped_destinatario" disabled readonly>
                  <input type="hidden" id="ped_bodega"       disabled readonly>
                  <input type="hidden" id="ped_codigo_sap"   disabled readonly>
                  <input type="hidden" id="ped_transferido"  disabled readonly>
                  <input type="hidden" id="ped_gestion"      disabled readonly>
                  <div class="container-liquid">
                      <div class="row">
                        <div class="col-md-4">  
                         <div class="panel panel-danger">
                          <div class="panel-heading">Opciones</div>                        
                            <ul class="list-group" >
                              <button type="button" id="btnMenu1" class="list-group-item"  onClick="Guardar('D')" title="Guardar Directo">
                               <span class="glyphicon glyphicon-floppy-disk" style="" aria-hidden="true"></span> Guardar
                              </button>                        
                              <button type="button" id="btnMenu2" class="list-group-item" title="Recuperar pedido" onClick="RecuperarPedido()">
                                <span class="glyphicon glyphicon-repeat" style="" aria-hidden="true"></span> Recuperar
                              </button>
                              <button type="button" id="btnMenu3" class="list-group-item" onClick="VisualizarPedido()" title="Visualizar PDF">
                                <span class="glyphicon glyphicon-file" style="" aria-hidden="true"></span> Visualizar
                              </button>
                              <button type="button" id="btnMenu4" class="list-group-item" onClick="Rastreo()" title="Rastreo de pedido">
                               <span class="glyphicon glyphicon-screenshot" style="" aria-hidden="true"></span> Rastreo
                              </button> 
                              <button type="button" id="btnMenu5" class="list-group-item" onClick="EliminarPedido()" title="Eliminar">
                               <span class="glyphicon glyphicon-trash" style="" aria-hidden="true"></span> Eliminar
                              </button>
                              <button type="button" id="btnMenu6" class="list-group-item" onClick="Entregas()" title="Generar entregas">
                               <span class="glyphicon glyphicon-check" style="" aria-hidden="true"></span> Entregas
                              </button>
                              <button type="button" id="btnMenu7" class="list-group-item" onClick="Ordenes()" title="Generar OT">
                               <span class="glyphicon glyphicon-shopping-cart" style="" aria-hidden="true"></span> OT - Logistica
                              </button>
                              <button type="button" id="btnMenu8" class="list-group-item"   title="Generar Factura">
                               <span class="glyphicon glyphicon-list-alt" style="" aria-hidden="true"></span> Factura
                              </button> 
                              <button type="button" id="btnMenu9" class="list-group-item"   title="Refrescar">
                               <span class="glyphicon glyphicon-refresh" style="" aria-hidden="true"></span> Refrescar
                              </button>                        
                            </ul>
                           </div>                   
                        </div>
                        <div class="col-md-8" id="Result">
                         <div class="panel panel-danger">
                           <div class="panel-heading">Flujo de documentos</div>
                            <table class="form" width="100%">
                              <tr>
                               <td>Pedido ADG</td>
                               <td><input type="text" id="ped_numero" class="form-control" disabled readonly></td>
                              </tr>
                              <tr>
                               <td>Pedido SAP</td>
                               <td><input type="text"  id="ped_numero_sap" class="form-control" disabled readonly></td>
                              </tr>
                              <tr>
                               <td>Entrega</td>
                               <td><input type="text"  id="ped_entrega"  class="form-control" disabled readonly></td>
                              </tr>
                              <tr>
                               <td>Orden</td>
                               <td><input type="text"  id="ped_ot" class="form-control" disabled readonly></td>
                              </tr>
                              <tr>
                               <td>Factura</td>
                               <td><input type="text" id="ped_factura" class="form-control" disabled readonly></td>
                              </tr>
                              <tr>
                               <td>Notas</td>
                               <td><textarea id="NotasRapidas" placeholder="Notas de pedidos" class="notas"></textarea></td>
                              </tr>
                              <tr>
                               <td colspan="2">
                                 <button type="button" class="list-group-item"  onClick="NotaRapida();" id="btnNotaRapida">
                                   <spam class="glyphicon glyphicon-check" ></spam>  Salvar Nota
                                 </button>
                               </td>
                              </tr>
                            </table>       
                           </div>
                        </div>
                      </div>
                  </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
     </div>
  <!-----------------------------VISUALIZAR PDF FACTURA----------------------------------------------------------------------------->
    <div id="ModalPDFfactura" class="modal bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">VISUALIZAR FACTURA</h4>
          </div>
          <div class="modal-body" id="ContenidoPDFfactura"> 
          	  <iframe width="100%" height="500px" frameborder="0" src="" id="iframe_fac"></iframe>             
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-success" id="btnGenerarFactura" onClick="ExcelFactura();">Descargar Excel</button>
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
 <!----------------------------INFORMACION DE MATERIALES-------------------------------------------------------------------->
   <div id="ModalInfoMaterial" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">INFORMACION DE MATERIALES</h4>
          </div>
          <div class="modal-body" id="ContenidoInfoMateriales">              
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div> 
 <!-------------------------RASTREO DE PEDIDOS - TRAZABILIDAD----------------------------------------------------------------->
    <div id="ModalRastreo" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">SEGUIMIENTO / RASTREO DE PEDIDOS</h4>
          </div>
          <div class="modal-body pre-scrollable">
            <table class="form_laf" width="100%">
            <tbody>
                <tr><td>Organización</td><td id="txt_org"></td></tr>
                <tr><td>Bodega</td><td id="txt_bodega"></td></tr>
                <tr><td>Nombres</td><td id="txt_nombres"></td></tr>
                <tr><td>Identificación</td><td id="txt_nit"></td></tr>
                <tr><td>Codigo Interno:</td><td id="txt_cod_sap"></td></tr>
                <tr><td>Direcciòn:</td><td id="txt_direccion"></td> </tr>
                <!-----------------PEDIDO-------------------------------------------------------->             
                <tr>
                 <td colspan="4"><b>PEDIDO</b></td>
                </tr>
                <tr>
                 <td>Numero Pedido</td>
                 <td id="txt_num_ped"></td>
                </tr>
                <tr>
                 <td>Usuario Pedido</td>
                 <td id="txt_usuario_ped"></td>
                </tr>
                <tr>
                 <td>Fecha</td>
                 <td id="txt_fecha_ped"></td>
                </tr>
                <tr>
                 <td>Usuario OT</td>
                 <td id="txt_usuario_ot"></td>
                </tr>	
                 <!-----------------ENTREGAS-------------------------------------------------------->             
                <tr>
                 <td colspan="4"><b>ENTREGA</b></td>
                </tr>
                <tr>
                 <td>Numero entrega</td>
                 <td id="txt_num_ent"></td>
                </tr>
                <tr>
                 <td>Usuario Entrega</td>
                 <td id="txt_usuario_ent"></td>
                </tr>
                <tr>
                 <td>Fecha</td>
                 <td id="txt_fecha_ent"></td>
                </tr>	
                <!-----------------SEPARACION-------------------------------------------------------->                  
                <tr><td colspan="4"><b>SEPARACION</b></td></tr>
                <tr>
                  <td>Usuario</td>
                  <td id="txt_usuario_sep"></td>
                </tr>
                <tr>
                  <td>Numero OT.</td>
                  <td id="txt_numero_ot"></td>
                </tr>
                <tr>
                  <td>Fecha OT</td>
                  <td id="txt_fecha_ot"></td>
                </tr>
                <tr>
                  <td>Fecha Inicio</td>
                  <td id="txt_fecha_ini_ot"></td>
                </tr>
                <tr>
                  <td>Fecha Fin</td>
                  <td id="txt_fecha_fin_ot"></td>
                </tr>
                <!-----------------FACTURACION-------------------------------------------------------->
                <tr><td colspan="3"><b>FACTURACION</b></td></tr>
                <tr>
                  <td>Usuario</td>
                  <td id="txt_usuario_fact"></td>
                </tr>
                <tr>
                  <td>Numero/Tipo</td>
                  <td id="txt_numero_fact"></td>
                </tr>
                <tr>
                  <td>Fecha Inicio</td>
                  <td id="txt_fecha_ini_fact"></td>
                </tr>
                <tr>
                  <td>Fecha Fin</td>
                  <td id="txt_fecha_fin_fact"></td>
                </tr>
                <!-----------------EMPAQUE-------------------------------------------------------->
                <tr><td colspan="3"><b>EMPAQUE</b></td></tr>
                <tr>
                  <td>Usuario</td>
                  <td id="txt_usuario_emp"></td>
                </tr>
                <tr>
                  <td>Fecha Inicio</td>
                  <td id="txt_fecha_ini_emp"></td>
                </tr>
                <tr>
                  <td>Fecha Fin</td>
                  <td id="txt_fecha_fin_emp"></td>
                </tr>
                <tr>
                  <td>N° Bolsas</td>
                  <td id="txt_bolsas_emp"></td>
                </tr>
                <tr>
                  <td>N° Paquetes</td>
                  <td id="txt_paquetes_emp"></td>
                </tr>
                <tr>
                  <td>N° Cajas</td>
                  <td id="txt_cajas_emp"></td>
                </tr>    
                <!-----------------TRANSPORTE-------------------------------------------------------->
                <tr><td colspan="6"><b>TRANSPORTE</b></td></tr>
                <tr>
                  <td>Usuario</td>
                  <td id="txt_usr_ent" colspan="3"></td>
                </tr>
                <tr>
                  <td>Fecha Inicio</td>
                  <td id="txt_fhini_ent"></td>
                </tr>
                <tr>
                  <td>Fecha Fin</td>
                  <td id="txt_fhfin_ent"></td>
                </tr>    
                <tr> 
                  <td># Guia</td>
                  <td id="txt_guia">'+data[0].GUIA+'</td>
                </tr>
                <tr>  
                  <td align="left">Nota</td>
                  <td id="txt_nota"></td>
                </tr>
            </tbody>
            </table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    

    <!-------------------------MENU DE ENTREGAS---------------------------------------------------------------------------------------->
    <div id="ModalEntregas" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">ENTREGA DE PEDIDO</h4>
          </div>
          <div class="modal-body pre-scrollable">
            <table class="form_laf" width="100%">
             <thead>
              <th>POS</th>
              <th>CODIGO</th>
              <th>DESCRIPCION</th>
              <th>CANTIDAD</th>
              <th>PEDIDO</th>
              <th>DESCUENTO</th>
              <th>ENTREGA</th>
              <th>ANULAR</th>
             </thead>
             <tbody id="tdDetalleEntregas">
             </tbody>
            </table>
          </div>
          <div class="modal-footer">
            <p align="left" id="valor_entrega"></p>
            <button type="button" class="btn btn-success" onClick="ModificarEntrega();">Editar/Guardar</button>
            <button type="button" class="btn btn-danger" onClick="EliminarEntrega();">Eliminar</button>
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
     <!-----------------------------VISUALIZAR PDF PEDIDO----------------------------------------------------------------------------->
     <div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg" >
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">VISUALIZAR PEDIDO</h4>
          </div>
          <div class="modal-body pre-scrollable"  id="ContenidoPDF" > 
             <iframe width="100%" height="500px" frameborder="0" src="" id="iframe_ped"></iframe>  
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    
    <!-------------------------MENU DE ORDENES DE TRANSPORTE----------------------------------------------------------------------------->
    <div id="ModalOrdenes" class="modal fade bd-example-modal-lg" role="dialog">
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">ORDEN DE TRANSPORTE</h4>
          </div>
          <div class="modal-body pre-scrollable">
            <table class="form_laf" width="100%">
             <thead>
              <th>POS</th>
              <th>CODIGO</th>
              <th>DESCRIPCION</th>
              <th>CANTIDAD</th>
              <th>LOTE</th>
              <th>OT</th>
              <th>ANULAR</th>
              <th>UBICACION</th>
             </thead>
             <tbody id="tdDetalleOrdenes">
             </tbody>
            </table>
          </div>
          <div class="modal-footer">
            <p align="left" id="valor_orden"></p>
            <button type="button" class="btn btn-warning" id="btnConfirmarOT" onClick="ConfirmarOT();">Confirmar y facturar</button>
            <button type="button" class="btn btn-danger" id="btnEliminaOT" onClick="EliminarOT();">Eliminar</button>
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>

        </div>
      </div>
    </div>
  <!------------------------------------------------------------------------------------------------>
    
   
<!-- MEDIOS DE PAGO -->
   <div id="ModalPagos" class="modal fade bd-example-modal-lg" role="dialog" >
      <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">MEDIOS DE PAGO</h4>
          </div>
          <div class="modal-body">
             <div class="row">
               <div class="col-md-4">
                    <ul class="list-group" >     
                        <button type="button" class="list-group-item">
                          <spam class="glyphicon glyphicon-usd" ></spam> EFECTIVO
                        </button>
                        <button type="button" class="list-group-item">
                         <spam class="glyphicon glyphicon-credit-card" ></spam>  TARJETA
                        </button>
                        <button type="button" class="list-group-item">
                         <spam class="glyphicon glyphicon-transfer" ></spam>  TRANSFERENCIA
                        </button>
                    </ul>
                    <div class="row">
                             <div class="col-md-12">
                                 <label>::.Valor Bruto</label>
                                 <input type="text"  id="VBrutoPagos" class="form-control" readonly disabled>
                             </div>
                    </div>
                    <div class="row">
                          <div class="col-md-12"> 
                              <label>::.Valor IVA</label>
                              <input type="text"  id="VIvaPagos" class="form-control" readonly disabled>
                          </div>
                    </div>
                    <div class="row">                    	
                         <div class="col-md-12">
                             <label>::.Valor Total</label>
                             <input type="text"  id="VTotalPagos" class="form-control" readonly disabled>
                         </div>
                    </div>
               </div>
               <div class="col-md-8">
               
               </div> 
             </div>
             <div class="row">
              <div class="col-md-12"><hr></div>
             </div>
             <div class="row">
                 <div class="col-md-4">
                 
                    <div class="input-group input-group-lg">
                      <span class="input-group-addon alert alert-danger" id="">Total</span>
                      <input type="text" class="form-control" placeholder="" id="VtotalPagoT" aria-describedby="sizing-addon1" readonly disabled>
                    </div>
                 </div>   
                 <div class="col-md-4">
                    <div class="input-group input-group-lg">
                      <span class="input-group-addon alert alert-success" id="">Aplicado</span>
                      <input type="text" class="form-control" placeholder="" id="VtotalPagoA" aria-describedby="sizing-addon1" readonly disabled>
                    </div>
                 </div>   
                 <div class="col-md-4">
                    <div class="input-group input-group-lg">
                      <span class="input-group-addon alert alert-info" id="">Cambio</span>
                      <input type="text" class="form-control" placeholder="" id="VtotalPagoC" aria-describedby="sizing-addon1" readonly disabled>
                    </div>
                 </div>                
             </div>
             
          </div>
          <div class="modal-footer">
             <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div> 
  <!------------------------------------------------------------------------------------------------>       
  <div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>  
     

</body> 
</html>