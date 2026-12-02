<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
    require("../models/funciones.php");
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
<link type="text/css" rel="stylesheet" href="../resources/css/Permisos.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/ModulosPermisos.css?<?php  echo(rand()); ?>"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/blockUi.js"></script>
<script type="text/javascript" src="../controllers/ModulosPermisos.js?<?php  echo(rand()); ?>"></script>
<title>Modulos Permisos</title>
</head>

<body>
<br>
<input id="TxtIdModulo" type="hidden" readonly />
<input id="TxtIdPermiso" type="hidden" readonly />
  <table id="TrGeneral" cellpadding="5" cellspacing="0" class="form" width="98%" border="1"  align="center">
      <thead>
         <tr>
           <th width="40%"> 
              MODULOS
           </th>
           <th width="60%">
               PERMISOS ASOCIADOS
           </th>
         </tr>
         </thead>
         <tbody>
         <tr>
            <td  valign="top" height="50%" >
            <div style="max-height:370px; overflow:auto">
               <table class="form" cellpadding="5" cellspacing="0" width="100%" id="TbModulos" > 
                  <thead>
                     <tr>
                        <th width="10%">NUMERO</th>
                        <th width="90%">TITULO</th>
                     </tr>
                  </thead>
               </table>
               </div>
            </td>
            <td rowspan="2" valign="top">
             <div style="max-height:600px; overflow:auto">
               <table width="100%" cellpadding="5" cellspacing="0" id="TbAsociados">
                  <thead>
                    <tr>
                     <th width="3%">Id</th>
                     <th width="27%">Titulo</th>
                     <th width="70%">Descripcion</th>
                    </tr>
                  </thead>
               </table>
               </div>
            </td>
         </tr>
         <tr>
            <td  valign="top" height="50%" >&nbsp;
            <div></div>
             <div style="max-height:320px;overflow:auto">
                 <table width="100%" class="form" cellpadding="5" cellspacing="0" id="TbPermisos" > 
                    <thead>
                    <tr>
                       <th width="10%">Id</th>
                       <th width="90%">Permisos</th>
                    </tr>
                    </thead>

                 </table>
              </div>
              <hr style="background-color:#E5E5E5">
              <button id="btnEnviar" class="btn_general EnviarE" ><span>Enviar</span></button> 
            </td>
         </tr>
      </tbody>
       
  </table>
</body>
</html>