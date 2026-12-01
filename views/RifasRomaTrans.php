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
    <script type="text/javascript" src="../lib/js/jquery.uitablefilter.js?<?php  echo(rand()); ?>"></script>
    <script type="text/javascript" src="../controllers/RifasRomaTrans.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
<input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
<table align="center" class="form">
  <thead>
   <tr>
     <th colspan="2">RIFA VIRTUAL MAYO 2017 TRANSFERENCISTAS ROMA</th>
   </tr>
  </thead>
  <tbody>
   <tr>
    <td>Transferencista</td>
    <td><select id="IdTransfer"></select></td>
   </tr>
  </tbody>
</table>
<div id="Result"></div>
</body>
</html>