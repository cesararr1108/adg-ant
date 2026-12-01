<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!doctype html>
<html><head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>C.R.M</title>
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
<script type="text/javascript" src="../controllers/CRM_prueba.js?<?php  echo(rand()); ?>"></script>	
<script type="text/javascript" src="https://resources.openpay.co/openpay.v1.min.js"></script> 
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/vue/2.4.2/vue.min.js"> </script>

</head>
<body>
<input type="hidden" id="Organizacion" value="" readonly>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_DepId"]))  {echo  $_SESSION["ses_DepId"]; }?>"   id="DepId" readonly />
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>"  id="org" readonly/>
<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_Id"]))     {echo  $_SESSION["ses_Id"]; }?>"      id="IdUser" readonly />
<div class="panel with-nav-tabs panel-info">	
<div class="panel-heading">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#dvClientes" data-toggle="tab">Cliente</a></li>
        <li class="disabled disabledTab" id="libtn2"><a href="#dvDirecciones" id="btn2">Direccion</a></li>
        <li class="disabled disabledTab" id="libtn3"><a href="#dvCartera" id="btn3">Cartera</a></li>
        <li class="disabled disabledTab" id="libtn4"><a href="#dvPrdFact" id="btn4">Productos</a></li>
        <li style="display:none;" class="disabled disabledTab" id="libtn5"><a href="#dvComercial" id="btn5">Comercial</a></li>     
        <li class="disabled disabledTab" id="libtn6"><a href="#dvAcuerdosCom" id="btn6">Acuerdo Comercial</a></li>     
        <li class="disabled disabledTab" id="libtn7"><a href="#dvPagos" id="btn7">Pagos PSE</a></li>     
    </ul>
</div>  
<div class="panel-body">
<div class="tab-content">   
<div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">VISUALIZAR DOCUMENTO</h4>
              </div>
              <div class="modal-body" id="ContenidoPDF">              
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div> 
  <div class="tab-pane fade in active" id="dvClientes">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="panel panel-info">
                <div class="panel-heading">GENERALES</div>
					
                  <table class="form" width="100%" align="center">
                    <tr id="div-busqueda">
                        <td>Busqueda:</td>
                        <td><input type="text" id="txtCliente" placeholder="Buscar cliente" class="form-control" size="60"/></td>
                    </tr>
                    <tr>
                        <td>Creado el:</td>
                        <td><input type="text" id="txtCreado" placeholder="" size="10" class="form-control" readonly/></td>
                    </tr>
                    <tr>
                        <td>Fecha Nacimiento:</td>
                        <td><input type="text" id="txtFhNacimiento" placeholder="" size="10" class="form-control" readonly/></td>
                    </tr>
                    <tr>
                        <td>Sexo:</td>
                        <td>
                        <select id="txtSexo" class="form-control">
                        <option value="O">OTRO/NA</option>
                        <option value="M">MASCULINO</option>
                        <option value="F">FEMENINO</option>
                        </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Nombres:</td>
                        <td><input type="text" id="txtNombres" placeholder="" class="form-control" size="60" readonly/></td>
                    </tr>
                    <tr>
                        <td>Razon:</td>
                        <td colspan="5"><input type="text" id="txtRazon" placeholder="" class="form-control" size="60" readonly/></td>
                    </tr>
                    <tr>
                        <td>Telefono1:</td>
                        <td><input type="text" id="txtTel1" placeholder="" class="form-control" size="20" readonly/></td>
                    </tr>
                    <tr>
                        <td>Telefono2:</td>
                        <td><input type="text" id="txtTel2" placeholder="" class="form-control" size="20" readonly/></td>
                    </tr>
                    <tr> 
                        <td>Telefono3:</td>
                        <td><input type="text" id="txtTel3" placeholder="" class="form-control" size="20" readonly/></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td><input type="text" id="txtMail" placeholder="" class="form-control" size="60" readonly/></td>
                    </tr>
                  </table>
                </div>
                <div class="panel panel-info">
                <div class="panel-heading">CONDICIONES DEL TERCERO</div>
                    <table class="form"  align="center" width="100%">
                        <tr>
                            <td>Codigo SAP:</td>
                            <td><input type="text" id="txtCodigo" placeholder="" size="10" class="form-control" readonly/></td>
                        </tr>
                        <tr>
                            <td>Cupo Credito:</td>
                            <td><input type="text" id="txtCupo" placeholder="" class="form-control" size="22" readonly/></td>
                        </tr>
                        <tr>
                            <td>Condicion de Pago:</td>
                            <td><input type="text" id="txtCondicion" placeholder="" class="form-control" size="5" readonly/></td>
                        </tr>
                        <tr> 
                            <td>Lista Precios:</td>
                            <td><input type="text" id="txtLista" placeholder="" class="form-control" size="5" readonly/></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
				<div class="panel panel-info"> 
					<button class="btn btn-primary" onClick="Limpiar();">
                      <span class="glyphicon glyphicon-file"></span> Nuevo
                    </button>
					<button class="btn btn-success" onClick="GuardarPagare();">
                      <span class="glyphicon glyphicon-floppy-disk"></span> Guardar
                    </button>
                <br>
                <div class="panel panel-info" id="docTercero">
                    <div class="panel-heading">DOCUMENTOS DEL TERCERO</div>
                        <table class="form"  align="center" width="100%"  >
                            <tr id="tablaPagare">
                                <td>Pagaré:</td>
                                <td>
									<input type="file" id="pagarePDF" name="pagarePDF" class="form-control" readonly>
									<input type="text" id="npagarePDF" name="npagarePDF" class="hidden">
								</td>
                                  <td colspan="2"><button class="btn btn-success" id="btnBPagare">
                      <span class="glyphicon glyphicon-floppy-disk"></span> VISUALIZAR
                    </button></td>
                                 
                            </tr>
                        </table>
                </div>
                 <div class="panel panel-info">
                <div class="panel-heading">COMERCIAL</div>
                    <table class="form" width="100%">
                        <tr>
                            <td>Sector:</td>
                            <td><input type="text" id="txtSector" placeholder="" class="form-control" size="10" readonly/></td>
                        </tr>
                        <tr>
                            <td>Canal:</td>
                            <td><input type="text" id="txtCanal" placeholder="" class="form-control" size="10" readonly/></td>
                        </tr>
                        <tr>
                            <td>Oficina de Ventas:</td>
                            <td><input type="text" id="txtOficina" placeholder="" class="form-control" size="10" readonly/></td>
                        </tr>
                        <tr>
                            <td>Zona de Ventas:</td>
                            <td><input type="text" id="txtZonaVenta" placeholder="" class="form-control" size="20" readonly/></td>
                        </tr>
                        <tr>
                            <td>Televendedor:</td>
                            <td><input type="text" id="txtTelevendedor" placeholder="" class="form-control" size="60" readonly/></td>
                        </tr>
                        <tr>
                            <td>Vendedor:</td>
                            <td><input type="text" id="txtVendedor" placeholder="" class="form-control" size="60" readonly/></td>
                        </tr>
                    </table>
                </div>         
                <div class="panel panel-info">
                <div class="panel-heading">PERFIL TRIBUTARIO</div>
                    <table class="form"  align="center" width="100%">
                        <tr>
                            <td>Nit:</td>
                            <td colspan="4">
                                <input type="text" id="txtNit" class="form-control" title="Nit/Cedula" readonly/>
                                <input type="text" id="txtDigito"  size="2" class="form-control" title="Digito de verificacion" readonly/>
                            </td>
                        </tr>
                        <tr> 
                            <td>Tipo Nit</td> 
                            <td colspan="4">
                              <input type="text" id="txtTipoNit" size="2" class="form-control" title="Tipo de nit" readonly/>
                            </td>
                        </tr>
                        <tr>
                            <td>Perfil Tributario</td>
                            <td colspan="4">
                              <input type="text" id="txtPerfil" size="2" class="form-control" title="Perfil tributario" readonly/>
                            </td>
                        </tr>  
                        <tr>
                            <td><label>Excento IVA:</label><input type="checkbox" id="chkIVA" disabled></td>
                            <td><label>Excento Cree:</label><input type="checkbox" id="chkCree" disabled></td>
                            <td><label>Responsable ICA:</label><input type="checkbox" id="chkICA" disabled></td>
                            <td><label>Gran Contrib.:</label><input type="checkbox" id="chkGranContrib" disabled></td>
                            <td><label>Autoretenedor:</label><input type="checkbox" id="chkAutoretenedor" disabled></td>
                        </tr>
                    </table>
                </div>
                <div class="panel panel-info">
                <div class="panel-heading">CONTROL DE PRODUCTOS</div>
                    <table class="form" width="100%">
                        <tr>
                            <td>Controlados:</td>
                            <td><input type="checkbox" id="chkAControlados" disabled></td>
                        </tr>
                        <tr>
                            <td>Institucionales</td>
                            <td><input type="checkbox" id="chkInstitucionales" disabled></td>
                        </tr>
                    </table>
                </div>
                <div class="panel panel-info">
                <div class="panel-heading">UBICACIÓN GEOGRÁFICA</div>
                  <table width="100%" class="form">
                    <tr>
                     <td>Latitud</td>
                     <td><input type="text" id="txtLatitud" size="60" class="form-control"></td>
                    </tr>
                    <tr>
                     <td>Longitud</td>
                     <td><input type="text" id="txtLongitud" size="60" class="form-control"></td>
                    </tr>
                   <tr>                
					<td colspan="2"><div id="Mapa"></div></td>
                   </tr>
                 </table> 
                </div>
            </div>
        </div>    
      </div>
   </div>
   </div>
   <div class="tab-pane fade" id="dvDirecciones">
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-info">
                <div class="panel-heading">Direccion pincipal / SAP</div>
                  <table class="form" width="100%" align="center">
                    <tr>
                        <td>Direccion:</td>
        				<td><input type="text" id="txtDireccion" size="60" class="form-control" readonly></td>
                         <td>Departamento</td>
        				 <td><input type="text" id="txtDepartamento" class="form-control" readonly></td>	
                        <td>Ciudad</td>
       					<td><input type="text" id="txtCiudad" class="form-control" readonly></td>
                    </tr> 
                  </table>
                </div>
                <div class="panel panel-info">
                <div class="panel-heading">Direcciones alternativas / WEB</div>
                  <table class="form" width="100%" align="center">
                   <tr>
					<td>Direccion</td>
					<td colspan="2"><input type="tex" id="txtDir_alt" size="60" class="form-control"></td>
				   </tr>
				   <tr>
					<td>Departamento</td>
					<td colspan="2"><select id="slcDtpo" class="form-control"></select></td>
				   </tr>
				   <tr> 
					<td>Ciudad</td>
					<td><select id="slcCiudad" class="form-control"></select></td>
					<td><button class="btn btn-success" onClick="GuardarDireccion();"><span class="glyphicon glyphicon-plus" style="font-size: 15px;"></span><b></b></button></td>
				   </tr>
                  </table>
                </div>
				<div id="dvResultDir" class="table-responsive"></div>
            </div> 
        </div> 
   </div> 
 	
  <div class="tab-pane fade" id="dvCartera">
           <table class="form" width="100%">
           <thead>
            <tr> 
              <td><b>AÑO:</b>
                    <select id="anio" class="form-control"></select>
                </td>
            </tr>
            <tr>
                <td><b>TIPO PARTIDA:</b>
                    <select id="Tipopartidas" class="form-control">
                       <option value="S" selected>SIN COMPENSAR</option>
                       <option value="C">COMPENSADAS</option>
                    </select>
                </td>
            </tr>
            </thead> 
          </table></br>
        <div id="dvResultCartera" class="table-responsive"></div>
  </div>   
  <div class="tab-pane fade" id="dvPrdFact">
    <table align="center" class="table">
    <thead>
     <tr>
       <td>
         <b>Codigo Material</b>
         <input type="text" id="InpMaterial" class="form-control" placeholder="Escribir productos que desea buscar">
       </td> 
      </tr>
      <tr>  
	   <td colspan="2"><button class="btn btn-primary" onClick="LimpiarMateriales();"><span class="glyphicon glyphicon-erase" style="font-size: 15px;"></span><b>Limpiar</b></button></td>
     </tr>
    </thead>
   </table>
   <div id="dvResultFact" class="table-responsive"></div>
  </div>  
<!--    DATOS COMERCIALES -->
  <div class="tab-pane fade" id="dvAcuerdosCom">
  
                <div class="panel panel-info" id="divCreaAcuerdo">
                <div class="panel-heading">CREAR ACUERDO COMERCIAL</div>
                    <table class="form"  align="center" width="100%">
                        <tbody>
						<tr><td># Acuerdo:</td>
                            <td><input type="text" id="numeroAcu" placeholder="" class="form-control" /></td>
                            <td>Fecha Inicio:</td>
                            <td><input type="text" id="fechaiAcu" class="form-control"  readonly/></td>
                             <td>Fecha Fin:</td>
                            <td><input type="text" id="fechafAcu" class="form-control"  readonly/></td>
                       
                            <td>Monto del acuerdo:</td>
                            <td><input type="text" id="montoAcu" placeholder="" class="form-control" /></td>
                             <td>Insentivo acuerdo %:</td>
                            <td><input type="text" id="incenAcu" placeholder="" class="form-control" /></td>
                           </tr>
                         <tr> <td>Observaciones:</td>
                            <td colspan="9"><input type="text" id="obsAcu" placeholder="" class="form-control"/></td>
                        </tr>
                        <tr> 
                            <td>Acuerdo:</td>
                            <td><input type="file" id="acuerdoPDF" name="acuerdoPDF" class="form-control" readonly>									
								<input type="text" id="nacuerdoPDF" name="nacuerdoPDF" class="hidden"></td>
</td>
<td><button class="btn btn-success" onClick="GuardarAcuerdo();"><span class="glyphicon glyphicon-plus" style="font-size: 15px;"></span><b></b></button></td>                        </tr></tbody>
                    </table>
                </div>
                <div class="panel panel-info">
                <div class="panel-heading">ACUERDOS REALIZADOS</div>
                     <div id="dvResultAcu" class="table-responsive"></div>
                </div>
   <div id="dvResultAcu" class="table-responsive"></div>
  </div>
 <div class="tab-pane fade" id="dvPagos">
  
                <div class="panel panel-info" id="divCreapagos">
                <div class="panel-heading">REALIZAR PAGOS</div>
                    <table class="table-responsive"  align="center" width="100%">
                        <tbody>
						<tr><td colspan="2">
							<h1>Realizar pagos PSE</h1>
							<p>Por este medio podras realizar tus pagos a CM DE COLOMBIA de forma segura. </p>
							<img class="img" src="../resources/images/pse.png" id="boton_pago" width="234px">
							</td>
                            </tr>
                         
                 </tbody>
                    </table>
                    
              <div class="modal-footer">
                <button type="button" class="btn btn-info"  id="actualizar_pagos">ACTUALIZAR PAGOS</button>
              </div>
                </div> 
   <div id="dvResultpagos" class="table-responsive"></div>
  </div>
  <!--    DATOS COMERCIALES -->
  <div class="tab-pane fade" id="dvComercial">
     <table class="form" cellpadding="1" cellspacing="0" width="46%" align="left">
         <tr>
           <thead>
             <th colspan="2"></th>
           </thead>
         </tr>
         <tr>
           <td width="5%">Cargo&nbsp;Cliente</td>
           <td><select class="InputG" id="SlcCargo">
                  <option value="">Cargo 1</option>
                  <option value="">Cargo 2</option>
               </select>
           </td>
         </tr>
         <tr>
           <td>Edad&nbsp;vinculo</td>
           <td><input  id="Edad" size="2" maxlength="2" class="InputG"  /></td>
         </tr>
         <tr>
           <td >
           Edad/Hijos 
           </td>
           <td>
               <table>
                   <tr>
                      <td>Menos&nbsp;de&nbsp;5</td>
                      <td><input  type="text" size="2" name="" id="e_5_10"  class="InputG" /></td>
                      <td>5&nbsp;a&nbsp;10</td>
                      <td><input  type="text" size="2" name="" id="e_m_5"  class="InputG" /></td>
                      <td>11&nbsp;a&nbsp;16</td>
                      <td><input  type="text" size="2" name="" id="e_11_16"  class="InputG" /></td>
                      <td>mayor&nbsp;de&nbsp;25</td>
                      <td><input  type="text" size="2" name="" id="e_m_25"  class="InputG" /></td>
                   </tr>
                </table>
           </td>
           <td></td>
         </tr>
         <tr>
            <td>
              Aficiones
            </td>
            <td>

                  <table class="" cellpadding="0" cellspacing="3" width="200">

                    <tr>
                      <td><label>Deporte</label>&nbsp;&nbsp;<input  type="checkbox"  name="" id="aficion1"  class="InputG" /></td>
                      <td><label>Musica</label>&nbsp;&nbsp;<input  type="checkbox"   name="" id="aficion2"  class="InputG" /></td>
                      <td><label>Lectura</label>&nbsp;&nbsp;<input  type="checkbox"  name="" id="aficion3"  class="InputG" /></td>
                    </tr>
                  </table>
    
            </td>
         </tr>
         <tr>
            <td colspan="2">
              <fieldset>
                <legend>Caracteristicas del negocio</legend>
                      <table width="80%" style="border-color:transparent" border="0">
                         <tr>
                           <td>#vendedores</td>
                           <td><select class="InputG" id="Slcdependecias">
                                  <option value="1">1</option>
                                  <option value="2-3">2 a 3</option>
                                  <option value="4-6">4 a 6</option>
                                  <option value="4-6">mas de 6</option>
                           </select>
                           </td>
                           <td>Area mts2</td>
                           <td><select class="InputG" id="SlcArea">
                                  <option value="1">Menos de 50mts2</option>
                                  <option value="2">Entre 51 y 100mts2</option>
                                  <option value="3">Entre 101 y 150mts</option>
                                  <option value="4">Más de 150mts2</option>
                           </select>
                           
                           </td>
                         </tr>
                         <tr>
                           <td>Valor&nbsp;Inventario</td>
                           <td><select name="SlcInventaro" class="InputG" id="SlcInventaro">
                             <option value="1">5 a 6  millones</option>
                             <option value="2">de 6 a 10 millones</option>
                           </select></td>
                           <td>Domicilio</td>
                           <td><select name="SlcDomicilio" class="InputG" id="SlcDomicilio">
                             <option>Si</option>
                             <option>No</option>
                           </select></td>
                         </tr>
                         <tr>
                           <td>Valor prom. venta</td>
                           <td><select class="InputG" id="SlcPromedio">
                                  <option value="1">5 a 6  millones</option>
                                  <option value="2">de 6 a 10 millones</option>
                           </select>
                           </td>
                           <td>Edad de negocio
                           <td><select name="Slcedadnegocio" class="InputG" id="Slcedadnegocio">
                             <option value="1">1</option>
                             <option value="2">2</option>
                             <option value="3">3</option>
                             <option value="4">4</option>
                           </select></td>
                         </tr>
                         <tr>
                           <td>Copidrogas</td>
                           <td><select name="SlcCopi" class="InputG" id="SlcCopi">
                               <option>Si</option>
                               <option>No</option>
                           </select></td>
                           <td>Negocio con seguro
                           <td><select name="SlcSeguro" class="InputG" id="SlcSeguro">
                               <option>Si</option>
                               <option>No</option>
                           </select></td>
                         </tr>
                      </table>
                </fieldset>
            </td>
         </tr>

     </table>
     <table class="form" cellpadding="1" cellspacing="0" width="46%" align="right">
       <tr>
         <td>Primera Compra </td>
         <td><input type="text" id="TxtPcompra"  class="InputG" /></td>
         <td>Ultima Compra</td>
         <td><input type="text" id="TxtUcompra"  class="InputG" /></td>
       </tr>
       <tr>
         <td colspan="2">
            <fieldset>
               <legend>Venta</legend>
               
               <table class="form" cellpadding="1" cellspacing="0" >
                   <tr>
                     <td>Prom Tri. Ant.</td>
                     <td><input type="text"  class="InputG" id="TxtPtriAnt" /></td>
                   </tr>
                   <tr>
                     <td>Prom Mes ant..</td>
                     <td><input type="text"  class="InputG" id="TxtPmesAnt" /></td>
                   </tr>                   
               </table>
            </fieldset>
         </td>

       </tr>
     </table>
  </div>
 
</div>
	<div id="ModalPagare" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">PAGARES</h4>
              </div>
              <div class="modal-body">    
                 <div id="DlgInfoDet"></div>           
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div> 
	
	<div id="ModalPagos" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">FORMULARIO DE PAGOS PSE</h4>
				  <p>Recuerde que los campos marcados con (*) son obligatorios.</p>
              </div>
              <div class="modal-body ">    
 					<div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-user"> Nombres:</i></span>
					<input id="nombre_pagador" type="text" class="form-control" matinput placeholder="Nombres..">
					<span class="input-group-addon"><i class="glyphicon glyphicon-user"> Apellidos:</i></span>
					<input id="apellido_pagador" type="text" class="form-control" matinput placeholder="Apellidos..">
				  </div>  <br>
 					<div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-user"> Identificacion:</i></span>
					<input id="identi_pagador" type="number" class="form-control"   placeholder="Numero de identificacion" value="1067869042">
				  </div>    <br>
					<div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-earphone"> Telefono:</i></span>
					<input id="telefono_pagador" type="number" class="form-control"   placeholder="Telefono..">
 					<span class="input-group-addon"><i class="glyphicon glyphicon-envelope"> Correo:</i></span>
					<input id="email_pagador" type="text" class="form-control"  placeholder="Correo electronico">
				  </div>  <br>
					<div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-earphone"> Ciudad:</i></span>
					<input id="ciudad_pagador" type="text" class="form-control"   placeholder="Ciudad..">
 					<span class="input-group-addon"><i class="glyphicon glyphicon-envelope"> Departamento:</i></span>
					<input id="departamento_pagador" type="text" class="form-control"  placeholder="Departamento">
 					<span class="input-group-addon"><i class="glyphicon glyphicon-envelope"> Direccion:</i></span>
					<input id="direccion_pagador" type="text" class="form-control"  placeholder="Direccion">
				  </div>  <br>
				  <div class="input-group">
					<span class="input-group-addon"><i class="glyphicon glyphicon-usd"> Valor:</i></span>
					<input id="valor_pagador" type="number" class="form-control"  placeholder="Valor a pagar">
				  </div>  <br>       
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-success" onClick="Pagos();">PAGAR</button>
				  <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div> 
</div>
</div> 
  <div id="Bloquear" style="display:none;"></div>  
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>