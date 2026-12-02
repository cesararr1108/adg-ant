<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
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
<meta charset="utf-8">
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css"/>
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link href="../lib/exportar_html_excel/dist/css/tableexport.css" rel="stylesheet" type="text/css">
	
	
	
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script src="https://unpkg.com/qrious@4.0.2/dist/qrious.js"></script>

<script src="../lib/exportar_html_excel/FileSaver.min.js"></script>	
<script src="../lib/exportar_html_excel/Blob.min.js"></script>
<script src="../lib/exportar_html_excel/xls.core.min.js"></script>
<script src="../lib/exportar_html_excel/dist/js/tableexport.js"></script>

<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Usuarios.js?<?php  echo(rand()); ?>"></script>
<title>Modulo de pedidos WEB</title>
</head>
<body>
<input id="Idusu" type="hidden" readonly /> 
<input id="IdOrganizacion" type="hidden" readonly/> 
<input id="Ses_rol" type="hidden" readonly value="<?php 
									 if(!empty($_SESSION["ses_RolesId"])){
										 echo $_SESSION["ses_RolesId"];
									 }else{
										 echo '0';
									 }
									 ?>"  /> 
<div class="panel with-nav-tabs panel-info">
<div class="panel-heading">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#DivUsuarios" data-toggle="tab">Usuarios</a></li>
        <li ><a href="#DivBusqueda"  data-toggle="tab" >Búsqueda</a></li>
        <li><a href="#DivFidelizados"  data-toggle="tab" >Fidelizados</a></li>
        <li   style="display:<?php
                if($_SESSION["ses_RolesId"]!=1 && $_SESSION["ses_RolesId"]!=8){
                    echo  'none';
                }else{
                  echo '';
                }
                
                ?>" 
          id="libtn4"><a href="#DivRolesEstrategicos"   data-toggle="tab" id="btn4">Usuarios/Roles e.</a></li>
        <li   style="display:<?php
                if($_SESSION["ses_RolesId"]!=1 && $_SESSION["ses_RolesId"]!=8){
                    echo  'none';
                }else{
                  echo '';
                }
                
                ?>" 
          id="libtn5"><a href="#DivBiometrico"   data-toggle="tab" id="btn5">Biometrico</a></li>
    </ul>
</div>  
<div class="panel-body">
     <div id="ModalInfo" class="modal fade bd-example-modal-lg" role="dialog">
          <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">HISTORIAL DE MODIFICACIONES</h4>
              </div>
              <div class="modal-body">   
                <table width="100%" class="form">
                  <thead>
                     <tr>
                       <th colspan="2" align="center"></th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Usuario Crea</td>
                        <td id="I_UsrCrea"></td>
                     </tr>
                     <tr>
                        <td>Nombres Crea</td>
                        <td id="I_NombreCrea"></td>
                     </tr>
                     <tr>
                        <td>Fecha Crea</td>
                        <td id="I_FechaCrea"></td>
                     </tr>
                   </tbody> 
                 </table>
                 <div id="DlgInfoDet"></div>           
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div> 
    <div class="tab-content">   
        <div class="tab-pane fade in active" id="DivUsuarios">
           <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <div class="panel panel-info">
                      <div class="panel-heading">DATOS DE ACCESO</div>
                           <table  class="form" align="center" width="100%">
                             <tbody> 
                               <tr>
                                 <td>Dpto.</td>
                                 <td><select name="SlcDpto" class="form-control sm" id="SlcDpto"></select></td>
                               </tr>
                               <tr>
                                 <td>Usuario</td>
                                 <td>
                                  <input type="text" autofocus id="TxtUsuario" class="form-control sm" placeholder="Nombre de usuario" tabindex="1"/>
                                 </td>
                               </tr>
                               <tr id="TrIdentProv" style="display:none">
                                 <td>Ident. Proveedor</td>
                                 <td>
                                   <input type="text" id="TxtIdentProv" size="30" class="form-control sm" placeholder="Ident. Proveedor" tabindex="2" /> 
                                   <span id="SpanNombreIdentProv" class="DescrpIdents" style="display:none"></span>
                                 </td>      
                               </tr>
                               <tr>
                                 <td>Clave</td>
                                 <td><input type="password" id="TxtClave" class="form-control sm" size="30" placeholder="Contraseña" tabindex="6" /></td>
                               </tr>
                               <tr>
                                 <td>Estado</td>
                                 <td>
                                    <select id="SlcEstado" class="form-control sm" tabindex="11">
                                      <option value="A">ACTIVO</option>
                                      <option value="I">INACTIVO</option>
                                    </select>
                                 </td>
                               </tr>
                               <tr>
                                 <td>Organizacion</td>
                                 <td><select name="SlcOrganizacion" class="form-control sm" id="SlcOrganizacion" tabindex="4" /></select></td>
                               </tr>
                               <tr>
                                 <td>Oficina de Ventas</td>
                                 <td>
                                   <select name="SlcOficinaVentas" class="form-control sm" id="SlcOficinaVentas" tabindex="5" />
                                   <div style="width:150px; height:22px; border:1px solid #fffff" id="span_ofi_vent"></div>
                                 </td>
                               </tr>
                               <tr>
                                 <td><label for="SolCambia">Solicita Cambio</label></td>
                                 <td>
                                   <select name="SolCambio" class="form-control" id="SolCambio">
                                    <option value="0">NO</option>
                                    <option value="1" selected>SI</option>
                                   </select>
                                 </td>
                               </tr>
                               <tr>
                                 <td>Zona Ventas</td>
                                 <td>
                                   <select id="txtZonas" class="form-control" multiple style="width:100%"></select>
                                 </td>
                               </tr>                                
                              <tr>
                                 <td>Calle</td>
                                 <td>
                                   <input type="text" name="Calle" id="Calle" class="form-control">
                                 </td>
                               </tr>
                               <tr>
                                  <td>Consolidador</td>
                                  <td>
                                  <select class="form-control form-sm" id="Sentido_Consolidador">
                                    <option value="P">PARES</option>
                                    <option value="I">IMPARES</option>
                                  </select>
                                  </td>
                              </tr> 
                               <tr>
                                 <td>Rol</td>
                                 <td><select name="SlcRoles" class="form-control" id="SlcRoles"  tabindex="12"></select></td>
                               </tr>
                               <tr>
                                 <td>Usuario SAP</td>
                                 <td><input type="text" id="TxtUsuarioSAP" class="form-control" placeholder="Usuario SAP" tabindex="11"/></td>
                               </tr>
                              </tbody>
                            </table>
                    </div>
                   </div>
                   <div class="col-lg-6">
                     <div class="panel panel-info">
                      <div class="panel-heading">DATOS PERSONALES</div>
                         <table  class="form" align="center" width="100%">
                           <tbody>
                             <tr>  
                                 <td>Celular(SMS)</td>
                                 <td>
                                  <input type="text" id="TxtCelular" class="form-control" placeholder="Celular" tabindex="13"/>
                                 </td>
                               </tr>
                               <tr>
                                 <td>Identificacion</td>
                                 <td>
                                   <input type="text" id="TxtIdent" size="30" class="form-control" placeholder="Identificacion" tabindex="3"  />
                                   <span id="SpanNombreIdent" class="DescrpIdents" style="display:none"></span>
                                 </td>
                               </tr>                    
                               <tr>
                                <td>Nombres</td>
                                <td><input type="text" id="TxtNombres" class="form-control" placeholder="Nombres" tabindex="7" /></td>
                               </tr>
                               <tr>
                                <td>Apellidos</td>
                                <td><input type="text" id="TxtApellidos" class="form-control" placeholder="Apellidos" tabindex="8"  /></td>
                               </tr>
                               <tr>
                                <td>Email</td>
                                <td><input type="text" id="TxtEmail" class="form-control" placeholder="Correo Electronico" tabindex="9"  /></td>
                               </tr>
                               <tr>
                                <td>Cod Sap.</td>
                                <td>
                                 <input type="text" id="TxtCodSap" class="form-control" placeholder="Codigo Sap" readonly disabled tabindex="10"/>
                                </td>
                               </tr>
                               <tr>
                                <td>Grupo.</td>
                                <td>
                                 <input type="text" id="TxtGrupo1" class="form-control"  readonly disabled tabindex="11"/>
                                </td>
                               </tr> 
                               <tr>
                                <td>Grupo2.</td>
                                <td>
                                 <input type="text" id="TxtGrupo2" class="form-control"  readonly disabled tabindex="12"/>
                                </td>
                               </tr>
                               <tr>
                                <td>Grupo3.</td>
                                <td>
                                 <input type="text" id="TxtGrupo3" class="form-control"  readonly disabled tabindex="12"/>
                                </td>
                               </tr> 
                               <tr>
                                 <td>Extension</td>
                                 <td><input type="text" name="Ext" id="Ext" class="form-control" onKeyPress="return vnumeros(event)"></td>
                               </tr>
                               <tr>
                                 <td>Fecha Nacimiento</td>
                                 <td><input type="text" name="fhNacimiento" id="fhNacimiento" class="form-control" readonly></td>
                               </tr>
                               <tr>
                                 <td>Tiene Hijos?</td>
                                 <td>
                                   <select name="Hijos" id="Hijos" class="form-control">
                                      <option value="S">SI</option>
                                      <option value="N" selected>NO</option>
                                   </select>
                                 </td>
                               </tr>
                               <tr>
                                 <td>Sexo</td>
                                 <td>

                                    <select class="form-control" id="Sexo" name="Sexo">
                                      <option value="M">MASCULINO</option>
                                      <option value="F">FEMENINO</option>
                                      <option value="P" selected>PREFIERO NO DECIRLO</option>

                                    </select>
                                  </td>
                               </tr>
                               
                               <tr>
                                <td colspan="5" align="center">
                                <div class="btn-group" role="group" aria-label="...">
                                 <button class="btn btn-sm btn-default"  id="btnNuevo">
                                   <span class="glyphicon glyphicon-repeat"></span> Nuevo
                                 </button>
                                 <button class="btn btn-sm btn-success"  id="btnGuardar">
                                   <span id="SpanBtnGuardar" class="glyphicon glyphicon-floppy-disk">Guardar</span> 
                                 </button>
                                 <button class="btn btn-sm btn-danger"  id="btnEliminar" onClick="EliminarUsuario();">
                                   <span class="glyphicon glyphicon-trash"></span> Eliminar
                                 </button>
                                 <button class="btn btn-sm btn-primary"  id="btnEmparejar" onClick="Emparejar();">
                                   <span class="glyphicon glyphicon-flash"></span> Emparejar NIT
                                 </button>
                                 <button class="btn btn-sm btn-info" id="btnBInfo">
                                   <span class="glyphicon glyphicon-info-sign"></span> Info
                                 </button></br></br>
                                 <img alt="Código QR" id="codigo">
                                 </div>
                                </td>
                               </tr> 
                           </tbody>
                         </table> 
                    </div>
                 </div>
            </div>
           </div>
        </div>
        <div class="tab-pane fade in" id="DivBusqueda">
         <table width="100%" class="form" id="FormBusquedaUsu">
          <tbody>
             <tr>
                <td>Filtro</td> 
                <td><input type="text" class="form-control" id="TxtBuscarUsuario"  placeholder="Escriba el usuario..."></td>
             </tr>
             <tr>
                <td>Organización</td>
                <td>
                 <select class="form-control form-sm" id="org_filtro">
					 <option value="">TODAS</option>
					 <option value="1000">1000</option>
					 <option value="2000">2000</option>
                 </select>
                </td>
             </tr>
             <tr>
                <td>Estado</td>
                <td>
                 <select class="form-control form-sm" id="Stado">
				  <option value="">TODOS</option>
                  <option value="A">ACTIVOS</option>
                  <option value="I">INACTIVOS</option>
                 </select>
                </td>
             </tr>
             
             <tr>
               <td>Dpto</td>
              <td>
                <select id="txtDptoFiltro" class="form-control " multiple style="width:100%"></select>
              </td>
             </tr>
             <tr>   
                <td colspan="2">
                  <button class="btn btn-sm btn-default" id="ListUserAll">
                    <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    <span>Listar Todos</span>
                  </button>
                </td>
             </tr>
            </tbody>
         </table>
         <div id="OpBusquedas"></div>      
        </div>
        <div class="tab-pane fade in" id="DivFidelizados">
			 <table width="100%" class="form" id="FormBusquedaUsu">
			  <tbody>
				 <tr>
					<td>Año</td> 
					<td><select class="form-control form-sm" id="SlcAnioFidelizados"></select></td>
				 </tr>
				 <tr>
				   <td>Oficina de ventas</td>
				  <td>
					<select id="SlcOficinaVentasFidelizados" class="form-control "></select>
				  </td>
				 </tr>
				 <tr>   
					<td colspan="2">
					  <button class="btn btn-sm btn-success" id="ConsultarFidelizados" >
						<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
						<span>Consultar</span>
					  </button>
					</td>
				 </tr>
				</tbody>
			 </table>
			
			<div id="dvResultFidelizados"></div>
		</div>
    <div class="tab-pane fade in " id="DivRolesEstrategicos"> 
         
    <div class="row">
        <div class="col-md-12">
           <label>Oficina</label>
           <select class="form-control" id="oficina-roles-usuarios"></select>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
           <label>Roles estrategicos</label>
           <select class="form-control" id="roles-estrategicos"></select>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
           <label>Proceso</label>
           <select class="form-control" id="procesos"></select>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
           <label>Cargos</label>
           <select class="form-control" id="cargos"></select>
        </div>
      </div>
        <div class="row">
          <div class="col-md-12">
            <br>
            <button class="btn btn-sm btn-success" id="consultar-roles-usuarios"><i class="fa-regular fa-search"></i> Consultar</button>
          </div>
      </div>
      <div class="row">
        <div class="col-md-6">
           <label>Filtro</label>
           <input type="text" class="form-control" id="filtro-roles-usuarios" />
        </div>
        <div class="col-md-6">
          <label>Exportar</label><br>
          <button class="btn btn-success btn-sm" id="exportar-roles-usuarios">Excel</button>
        </div>
      </div>
      <br>
      <div id="result-usuarios-roles"></div>
       
    </div>	 
    <div class="tab-pane fade in " id="DivBiometrico"> 
  <ul class="nav nav-tabs">
        <li class="active"><a href="#DivUsuariosB" data-toggle="tab">Creacion</a></li>
        <li ><a href="#DivBusquedaB"  data-toggle="tab" >Búsqueda</a></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade in active" id="DivUsuariosB">
            <div class="row">
               <div class="col">
                  <label>Ultimo ID</label>
                  <input type="number" id="ultimoId" class="form-control" placeholder="Ultimo ID" readonly />
               </div>
            </div>
            <div class="row container">
                <div class="col-md-12">
                  <label>Departamento</label>
                  <select class="form-control" id="Deptid"></select>
                </div> 
                <div class="col-md-12">
                  <label>Usuario</label>
                  <input type="text" class="form-control" id="Userid" />
                </div>
                <div class="col-md-12">
                  <label>Nombre</label>
                  <input type="text" class="form-control" id="Name" />
                </div>
                <div class="col-md-12">
                  <label>Sexo</label>
                  <select class="form-control" id="Sex">
                    <option value="M">MASCULINO</option>
                    <option value="F">FEMENINO</option>
                  </select>
                </div>
                <div class="col-md-12">
                  <label>Contraseña</label>
                  <input type="text" class="form-control" id="Pwd" /> 
                </div>
                <div class="col-md-12">
                  <label>Telefono</label>
                  <input type="text" class="form-control" id="Telephone" />
                </div>
                <div class="col-md-12">
                  <label>Celular</label>
                  <input type="text" class="form-control" id="Mobile" />
                </div>
                <div class="col-md-12">
                  <label>Grupo</label>
                  <select class="form-control" id="Groupid"></select>
                      <option value="1">Administrador</option>
                      <option value="2">Usuario</option>
                  </select>
                </div>
                <div class="col-md-12">
                  <button class="btn btn-success" id="btn-crear-biometrico">Crear</button>
                </div>
          </div>
              <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">...</div>
        </div>
        <div class="tab-pane fade" id="DivBusquedaB" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
          <div class="row">
            <div class="col-md-12">
              <label>Departamento</label>
              <select class="form-control" id="Deptid-busqueda"></select>
            </div>
            <div class="col-md-12">
              <label>Usuario</label>
              <input type="text" class="form-control" id="Userid-busqueda" />
            </div>
            <div class="col-md-12">
              <button class="btn btn-success" id="btn-consultar-biometrico">Consultar</button>
            </div>
          </div>
          <br>
          <div id="result-biometrico"></div>
      </div>
    </div>   
</div>
<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>


<div

  style="display:<?php
     if($_SESSION["ses_RolesId"]!=1 && $_SESSION["ses_RolesId"]!=8){
        echo  'none';
     }else{
      echo '';
     }
     
     ?>"
id="ModalRolesUsuariosRoles" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Asignar rol</h4>
      </div>
      <div class="modal-body">  
           <label> Id de usuario</label>
           <input type="number"  class="form-control" id="id_usuario_rol" readonly />
           <label>Usuario</label>
           <input type="text"  class="form-control" id="nombres_usuario_rol" readonly />
            <br>
            <h5 id="h-rol">Seleccione un rol</h5>
            <select class="form-control" id="select-roles-estrategicos">
            </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="asignarRol">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div> 


<div id="ModalRolesUsuariosProcesos" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Asignar proceso</h4>
      </div>
      <div class="modal-body">   
          <label> Id de usuario</label>
           <input type="number"  class="form-control" id="id_usuario_proceso" readonly />
           <label>Usuario</label>
           <input type="text"  class="form-control" id="nombres_usuario_proceso" readonly />
            <br>
            <h5 id="h-proceso">Seleccione un proceso</h5>
            <select class="form-control" id="select-procesos">
            </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="asignarProceso">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div> 



<div id="ModalRolesUsuariosCargos" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Asignar cargos</h4>
      </div>
      <div class="modal-body">   
           <label> Id de usuario</label>
           <input type="number"  class="form-control" id="id_usuario_cargos" readonly />
           <label>Usuario</label>
           <input type="text"  class="form-control" id="nombres_usuario_cargos" readonly />
            <br>
            <h5 id="h-cargo">Seleccione un cargo</h5>
            
            <select class="form-control" id="select-cargos">
            </select>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="asignarCargo">Guardar</button>
        <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div> 



</body>
</html>