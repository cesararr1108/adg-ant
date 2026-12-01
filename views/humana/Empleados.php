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
  <meta charset="utf-8">
  <link type="text/css" rel="stylesheet" href="../../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
  <link type="text/css" rel="stylesheet" href="../../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>" />
  <link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>" />
  <link type="text/css" rel="stylesheet" href="../../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>" />
  <link type="text/css" rel="stylesheet" href="../../resources/css/Animate.css?<?php  echo(rand()); ?>">
  <link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet" />
  <!------------------------------------------------------------------------------------------------------------------>
  <script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/jquery.uitablefilter.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
  <script type="text/javascript" src="../../controllers/humana/Empleados.js?<?php  echo(rand()); ?>"></script>
  <title>Modulo creacion de EMPLEADOS WEB</title>
</head>

<body>
  <input id="Idusu" type="hidden" readonly />
  <input id="IdOrganizacion" type="hidden" readonly />
  <div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
      <ul class="nav nav-tabs">
        <li class="active"><a href="#DivBusqueda" data-toggle="tab">Búsqueda</a></li>
        <li id="libtn3"><a href="#DivCompensatorio" data-toggle="tab" id="btn2">Compensatorio</a></li>
      </ul>
    </div>
    <div class="panel-body">
      <div class="tab-content">
        <div class="tab-pane fade in active" id="DivBusqueda">
          <div class="container-fluid">
			  <div class="row">
			  <table width="100%" class="form" id="FormBusquedaUsu">
            <tbody>
              <tr>
                <td>Organizacion</td>
                <td>
                  <select class="form-control" id="SlcOrganizacion">
                    <option value="1000">MULTIDROGAS</option>
                    <option value="2000">ROMA</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Oficina</td>
                <td>
                  <select class="form-control" id="SlcOficinaVentas">
                    <option value='1100'>Monteria</option>
                    <option value='1200'>Cartagena</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Estado</td>
                <td>
                  <select class="form-control" id="Stado">
                    <option value="L">LABORANDO</option>
                    <option value="D">DESVINCULADO</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Filtro</td>
                <td><input type="text" class="form-control" id="TxtBuscarUsuario" placeholder="Escriba el usuario..."></td>
              </tr>
              <tr>
                <td colspan="2">
                  <button class="btn btn-default" id="Buscar_empleados">
                    <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    <span>Listar Todos</span>
                  </button>
                  <button class="btn btn-success" id="ExportUserAll">
                    <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
                    <span>Exportar</span>
                  </button>
                  <button class="btn btn-success" id="BtnNewEmpleado">
                    <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
                    <span>Nuevo Empleado</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          <div id="OpBusquedas"></div>
        </div>
      </div> 
			</div>
         <div  class="tab-pane fade" id="DivCompensatorio">
          <div class="row">
			  <table width="100%" class="form" id="FormBusquedacompensatorios">
            <tbody>
              <tr>
                <td>Organizacion</td>
                <td>
                  <select class="form-control" id="SlcOrganizacion2">
                    <option value="1000">MULTIDROGAS</option>
                    <option value="2000">ROMA</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>Oficina</td>
                <td>
                  <select class="form-control" id="SlcOficinaVentas2">
                    <option value='1100'>Monteria</option>
                    <option value='1200'>Cartagena</option>
                  </select>
                </td>
              </tr>
			<tr>
			  <td>Fecha Inicial</td>
			  <td><input type="date" id="fcompensatorioi" class="form-control" /></td>
			</tr>
			<tr>
			  <td>Fecha Final</td>
			  <td><input type="date" id="fcompensatoriof" class="form-control" /></td>
			</tr>
			<tr>
			  <td>Nombre</td>
			  <td><input type="text" id="txtnombrecompensa" class="form-control" /></td>
			</tr>
              <tr>
                <td colspan="2">
                  <button class="btn btn-default" id="Buscar_compensatorios">
                    <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    <span>Buscar</span>
                  </button>
                  <button class="btn btn-success" id="BtnNewCompensatorio">
                    <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
                    <span>Nuevo Compensatorio</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          <div id="OpBusquedas2"></div>
        </div>
      </div>
    </div>
  </div>
  <div id="ModalEmpleado" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">TRATAMIENTO DE EMPLEADO</h4>
        </div>
        <div class="modal-body">
          <div id="DivCreacion">
            <div class="container-fluid">
              <div class="row">
                <div class="col-lg-12">
                  <div class="panel panel-info">
                    <div class="panel-heading">DATOS EMPLEADO</div>
                    <table class="form" align="center" width="100%">
                      <tbody>
                        <tr>
                          <td>
                            <input type="hidden" id="id_empleado" />
                            <img src="../../resources/humana/fotos/150.png" alt="..." class="img-rounded" id="foto" style="width: 150px; height: 150px; margin-top: 25px;">
                          </td>
                          <td>
                            <input type="file" id="fotoJPG" name="fotoJPG" class="form-control" accept="image/jpeg" readonly>
                          </td>
                        </tr>
                        <tr>
                          <td>Identificacion</td>
                          <td>
                            <input type="text" id="nit" size="30" class="form-control" placeholder="Identificacion" tabindex="3" />
                            <span id="SpanNombreIdent" class="DescrpIdents" style="display:none"></span>
                          </td>
                        </tr>
                        <tr>
                          <td>Oficina</td>
                          <td><select class="form-control" id="oficina_empleado" name="oficina_empleado">
                              <option value="1100">Multidrogas Monteria</option>
                              <option value="1200">Multidrogas Cartagena</option>
                              <option value="2100">Roma Medellin</option>
                              <option value="2200">Roma Bogota</option>
                            </select></td>
                        </tr>
                        <tr>
                          <td>Nombres</td>
                          <td><input type="text" id="nombres" class="form-control" placeholder="Nombres" tabindex="4" /></td>
                        </tr>
                        <tr>
                          <td>Apellidos</td>
                          <td><input type="text" id="apellidos" class="form-control" placeholder="Apellidos" tabindex="5" /></td>
                        </tr>
                        <tr>
                          <td>Direccion</td>
                          <td><input type="text" id="direccion" class="form-control" placeholder="Direccion" tabindex="6" /></td>
                        </tr>
                        <tr>
                          <td>Ciudad</td>
                          <td><input type="text" id="ciudad" class="form-control" placeholder="Ciudad" tabindex="7" /></td>
                        </tr>
                        <tr>
                          <td>Departamento</td>
                         <td><input type="text" id="departamento" class="form-control" placeholder="Departamento" tabindex="7" /></td>

                        </tr>
                        <tr>
                          <td>Cargo</td>
                          <td>
							  <select class="form-control" id="cargo">
								<option value="AS">AUXILIAR SISTEMAS</option>
								<option value="AL">AUXLIAR LOGISTICO</option>
								<option value="AC">AUXILIAR COMPRAS</option>
								<option value="AM">AUXILIAR MERCADEO</option>
								<option value="AT">AUXILIAR TESORERIA</option>
								<option value="AV">AUXILIAR VENTAS</option>
								<option value="AV">VENDEDOR</option>
								<option value="AV">TELEVENDEDOR</option>
								<option value="JS">JEFE DE SISTEMAS</option>
								<option value="JL">JEFE LOGISTICA</option>
								<option value="JC">JEFE COMPRAS</option>
								<option value="JL">JEFE CONTABILIDAD</option>
								<option value="JL">JEFE MERCADEO</option>
								<option value="JL">JEFE TALENTO HUM</option>
								<option value="JL">JEFE TESORERIA</option>
								<option value="JL">JEFE VENTAS</option>
							  </select>
						  </td>
                        </tr>
                        <tr>
                          <td>Biometrico</td>
                          <td><input type="text" id="txtBiometrico" class="form-control" placeholder="" tabindex="8" /></td>
                        </tr>
                        <tr>
                          <td>ID BIOMETRICO</td>
                          <td><input type="text" id="id_biometrico" class="form-control" placeholder="ID BIOMETRICO" readonly /></td>
                        </tr>
                        <tr>
                          <td>Celular</td>
                          <td>
                            <input type="text" id="celular" class="form-control" placeholder="Celular" tabindex="9" />
                          </td>
                        </tr>
                        <tr>
                          <td>Horario entrada</td>
                          <td>
                            <input type="time" id="hora_ini" class="form-control" />
                          </td>
                        </tr>
                        <tr>
                          <td>Horario salida</td>
                          <td>
                            <input type="time" id="hora_sal" class="form-control" />
                          </td>
                        </tr>
                        <tr>
                          <td>Email</td>
                          <td><input type="text" id="email" class="form-control" placeholder="Correo Electronico" tabindex="12" /></td>
                        </tr>
                        <tr>
                          <td>Fecha Nacimiento</td>
                          <td><input type="text" name="nacimiento" id="nacimiento" class="form-control" readonly></td>
                        </tr>
                        <tr>
                          <td>Hijos</td>
                          <td>
                            <select name="hijos" id="hijos" class="form-control">
                              <option value="S">SI</option>
                              <option value="N" selected>NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td>Sexo</td>
                          <td>
                            <select class="form-control" id="sexo" name="sexo">
                              <option value="M">MASCULINO</option>
                              <option value="F">FEMENINO</option>
                              <option value="P" selected>PREFIERO NO DECIRLO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td>ESTADO</td>
                          <td>
                            <select class="form-control" id="estado" name="estado">
                              <option value="L">LABORANDO</option>
                              <option value="D">DESVINCULADO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td colspan="5" align="center">
                            <button class="btn btn-success" id="btnGuardar"><span id="SpanBtnGuardar">Guardar</span></button>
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
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <div id="ModalCompensatorio" class="modal fade bd-example-modal-lg" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">CREAR COMPENSATORIO</h4>
        </div>
        <div class="modal-body">
          <div id="DivCreacionCompensatorio">
            <div class="container-fluid">
              <div class="row">
                <div class="col-lg-12">
                  <div class="panel panel-info">
                    <div class="panel-heading">EMPLEADO</div>
                    <table class="form" align="center" width="100%">
                      <tbody>
                        <tr>
                          <td>Empleado</td>
                          <td><input type="text" id="txtEmpleado" class="form-control" placeholder="" /></td>
                        </tr>
                        <tr>
                          <td>ID Empleado</td>
                          <td><input type="text" id="id_emp" class="form-control" placeholder="ID EMPLEADO" readonly /><input type="hidden" id="id_biometrico_emp" /><input type="hidden" id="oficina_compensatorio" /></td>
                        </tr>
                        <tr>
                          <td>DIAS disponibles</td>
                          <td><input type="text" id="tiempo_compensable" class="form-control" readonly /></td>
                        </tr>
                        <tr>
                          <td>Fecha Compensatorio</td>
                          <td><input type="date" id="fcompensatorio" class="form-control" /></td>
                        </tr>
                        <tr>
                          <td colspan="5" align="center">
                            <button class="btn btn-success" id="btnGuardarcomp"><span id="SpanBtnGuardar">Guardar</span></button>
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
        <div class="modal-footer">
          <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <div id="Bloquear" style="display:none;"></div>
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>

</html>