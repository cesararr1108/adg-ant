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
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="../controllers/humana/Empleados.js?<?php  echo(rand()); ?>"></script>
<title>Modulo creacion de EMPLEADOS WEB</title>
</head>
<body>
<input id="Idusu" type="hidden" readonly /> 
<input id="IdOrganizacion" type="hidden" readonly/> 
<div class="panel with-nav-tabs panel-info">
<div class="panel-heading">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#DivCreacion" data-toggle="tab">Creacion</a></li>
        <li id="libtn2"><a href="#DivBusqueda"  data-toggle="tab" id="btn2">Búsqueda</a></li>
    </ul>
</div>  
<div class="panel-body">
    <div class="tab-content">   
        <div class="tab-pane fade in active" id="DivCreacion">
           <div class="container-fluid">
            <div class="row">                
                   <div class="col-lg-12">
                     <div class="panel panel-info">
                      <div class="panel-heading">DATOS EMPLEADO</div>
                         <table  class="form" align="center" width="100%">
                           <tbody>
                               <tr>
                                 <td>
                                   <img src="../resources/humana/fotos/10678690420.jpg" alt="..." class="img-rounded" id="foto">
                                  </td>
                                 <td>
                                   <input type="file" id="fotoJPG" name="fotoJPG" class="form-control" readonly>		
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
                                <td><input type="text" id="TxtNombres" class="form-control" placeholder="Nombres" tabindex="4" /></td>
                               </tr>
                               <tr>
                                <td>Apellidos</td>
                                <td><input type="text" id="TxtApellidos" class="form-control" placeholder="Apellidos" tabindex="5"  /></td>
                               </tr>
                               <tr>
                                <td>Direccion</td>
                                <td><input type="text" id="TxtDireccion" class="form-control" placeholder="Direccion" tabindex="6"  /></td>
                               </tr>
                               <tr>
                                <td>Ciudad</td>
                                <td><input type="text" id="TxtCiudad" class="form-control" placeholder="Ciudad" tabindex="7"  /></td>
                               </tr>
                               <tr>
                                <td>Departamento</td>
                                <td><input type="text" id="TxtDepartamento" class="form-control" placeholder="Departamento" tabindex="8"  /></td>
                               </tr>
                               <tr>  
                                 <td>Celular</td>
                                 <td>
                                  <input type="text" id="TxtCelular" class="form-control" placeholder="Celular" tabindex="9"/>
                                 </td>
                               </tr> 
                               <tr>  
                                 <td>Horario entrada</td>
                                 <td>
                                  <input type="time" id="Horaini" class="form-control" placeholder="Entrada" tabindex="10"/>
                                 </td>
                               </tr> 
                               <tr>  
                                 <td>Horario salida</td>
                                 <td>
                                  <input type="time" id="Horasal" class="form-control" placeholder="Salida" tabindex="11"/>
                                 </td>
                               </tr> 
                               <tr>
                                <td>Email</td>
                                <td><input type="text" id="TxtEmail" class="form-control" placeholder="Correo Electronico" tabindex="12"  /></td>
                               </tr> 
                               <tr>
                                 <td>Fecha Nacimiento</td>
                                 <td><input type="date" name="fhNacimiento" id="fhNacimiento" class="form-control" readonly></td>
                               </tr>
                               <tr>
                                 <td>Hijos</td>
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
                                 <button class="btn btn-default"  id="btnNuevo">Nuevo</button>
                                 <button class="btn btn-success"  id="btnGuardar"><span id="SpanBtnGuardar">Guardar</span></button>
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
                <td>Estado</td>
                <td>
                 <select class="form-control" id="Stado">
                  <option value="A">ACTIVOS</option>
                  <option value="I">INACTIVOS</option>
                 </select>
                </td>
             </tr>
             <tr>   
                <td colspan="2">
                  <button class="btn btn-default" id="ListUserAll">
                    <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    <span>Listar Todos</span>
                  </button>
                  <button class="btn btn-success"   id="ExportUserAll">
                    <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
                    <span>Exportar</span>
                  </button>
                </td>
             </tr>
            </tbody>
         </table>
         <div id="OpBusquedas"></div>      
        </div>
    </div> 
</div>   
</div>
<div id="Bloquear" style="display:none;"></div>  
<div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>