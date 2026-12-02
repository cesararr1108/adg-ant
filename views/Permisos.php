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
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Permisos.css?<?php  echo(rand()); ?>"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/blockUi.js"></script>
<script type="text/javascript" src="../controllers/Permisos.js?<?php  echo(rand()); ?>"></script>
<title>Permisos de Usuarios</title>
</head>

<body>
<input type="hidden"  id="IdRolActual" readonly value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"];} ?>" />
<input type="hidden" id="TxtRolesId" readonly />
<input type="hidden" id="TxtModulos_id" readonly />
<h2>ASIGNACION DE PERMISOS A MODULOS</h2>
<table cellpadding="6" class="form" cellspacing="0" border="1" id="" width="100%">
   <thead>
     <th width="25%">ROLES</th>
     <th width="25%">MODULOS</th>
     <th width="50%">PERMISOS</th>
    </thead>
   <tr>
     <td valign="top">

        <div id="DivRoles">
         
        </div>
     </td>
     <td rowspan="2" valign="top">
    
        <div id="DivModulos">
          
        </div>
     </td>
     <td rowspan="2" valign="top">
        <div id="DivPermisos">
        </div>
     </td>
   </tr>
   <tr>
     <td valign="top">
        <span>Usuarios encontrados</span>
        <hr>
        <div id="DivUsuariosRles"></div>
     </td>
   </tr>
</table>
 
</body>
</html>
