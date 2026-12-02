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
  <meta charset="utf-8" content="" http-equiv="content-type">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>

<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/blockUi.js"></script>
<script type="text/javascript" src="../controllers/CrearPermisos.js?<?php  echo(rand()); ?>"></script>
</head>

<body>
<input type="hidden" id="IdPermiso" readonly />
   <table cellpadding="5" width="100%" cellspacing="0" border="1" class="form" id="TbGeneral">
      <thead>
          <tr>
             <th width="40%">Creacion de Permisos</th>
             <th width="60%">Lista de permisos</th>
          </tr>
        </thead>
          <tbody>
              <tr>
                 <td valign="top">
                      <table cellpadding="5" width="100%" cellspacing="0" border="1" class="form">

                        <tbody>
                            <tr>
                              <td>Titulo Permiso</td>
                              <td><input type="text" autofocus class="InputG" id="TxtTitulo" tabindex="1" size="30%" placeholder="titulo del permiso" /></td>
                            </tr>
                            <tr>
                            <td>Descripcion permiso</td>
                              <td><input type="text" class="InputG" id="TxtDescripcion" tabindex="2" size="55%" placeholder="descripcion" /></td>
                            </tr>
                            <tr>
                             <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                               <td colspan="2" valign="top">
                                  <button class="btn_general NewG" id="btnNuevo" ><span>Nuevo</span></button>&nbsp;<button class="btn_general GuardarG" id="btnGuardar" ><span id="SpanButtonText">Guardar</span></button> &nbsp;<button class="btn_general DeleteG" id="btnEliminar" ><span>Eliminar</span></button>
                               </td>
                            </tr>
                        </tbody>
                      </table>
                 </td>
                 <td valign="top">
                     <!--<input type="text" id="TxtFiltro" class="InputG" size="40" placeholder="Escriba para filtrar" />-->
                     <table width="100%" cellpadding="5"  cellspacing="0" border="1" class="form" id="TbPermisos" > 
                        <thead>
                          <tr>
                             <th width="3%">ID</th>
                             <th width="30%">TITULO</th>
                             <th width="67%">DESCRIPCION</th>
                          </tr>
                        </thead>
                     </table>
                     <h3 id="HAlert" style="display:none">No se han encontrado coincidencias</h3>
                 </td>
              </tr>
              
          </tbody>
      
   </table>
</body>
</html>