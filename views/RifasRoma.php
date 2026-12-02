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
    <title>Rifas Virtuales</title>
    <link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
    <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
    <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
    <script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
    <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
    <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
    <script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
    <script type="text/javascript" src="../controllers/RifasRoma.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
  <input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
  <input type="hidden" id="Organizacion" value="2000" readonly>
  <input type="hidden" id="CodigoSAP" value="<?php if(!empty($_SESSION["ses_CodSap"])){ echo $_SESSION["ses_CodSap"];}?>" readonly>
  <input type="hidden" id="UsrLogin" value="<?php if(!empty($_SESSION["ses_Login"])){ echo $_SESSION["ses_Login"];}?>" readonly>
<table class="form" align="center" width="100%">
    <thead>
     <tr>
      <th colspan="2">CONSULTA EL ESTADO DEL GRAN EVENTO VIRTUAL ROMA</th>
     </tr>
    </thead>
    <tbody>
     <tr>
      <td>NOMBRES</td>
      <td><input type="text" id="TxtNombres" class="InputG" style="width:100%;"></td>
     </tr>
     <tr>
      <td>NIT</td>
      <td><input type="text" id="TxtNit" class="InputG" style="width:100%;"></td>
     </tr>
     <tr>
      <td>CODIGO SAP</td>
      <td><input type="text" id="TxtCodigo" class="InputG" style="width:100%;"></td>
     </tr>
     <tr>
       <td colspan="2" align="center">
        <input type="button" value="Click para buscar un nuevo cliente" id="btnLimpiar" class="btn_general BuscarG"  onClick="Limpiar();">
       </td>
     </tr>
    </tbody>
   </table>
   <div id="dvResult"></div>
</body>
</html>