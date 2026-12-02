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
  <title>Gestion de pedidos</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"
    integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
  <link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php echo (rand()); ?>" />
  <link type="text/css" rel="stylesheet"
    href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php echo (rand()); ?>" />
  <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php echo (rand()); ?>" />
  <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php echo (rand()); ?>">
  <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script>
  <script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script>
  <script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script>
  <script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script>
  <script type="text/javascript" src="../controllers/RptIndicadorLogistica.js?<?php echo (rand()); ?>"></script>
</head>

<body>

  <!-- Modal-->
  <div class="modal fade" id="mi_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span><span class="sr-only">Cerrar</span>
          </button>
          <h4 class="modal-title" id="myModalLabel"></h4>
        </div>
        <div class="modal-body">
          <div class="row" style="padding:15px" id="detalle_ot">

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>



  <input type="hidden" id="Organizacion" disabled readonly>
  <table class="form" align="center" width="100%">
    <thead>
      <tr>
        <th colspan="3">INDICADORES DE GESTION DE LOGISITA</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Almacen</td>
        <td><select id="Almacen" class="form-control"></select></td>
      </tr>
      <tr>
        <td>Fecha Inicial</td>
        <td><input type="text" class="form-control" id="fhIni" placeholder="fecha Inicio"></td>
      </tr>
      <tr>
        <td>Fecha Final</td>
        <td><input type="text" class="form-control" id="fhFin" placeholder="fecha Fin"></td>
      </tr>
      <tr>
        <td>Valor Bolsa</td>
        <td><input type="text" class="form-control" id="vlrBolsa" placeholder="Valor Bolsa"
            onKeyPress="return vnumeros(event)"></td>
      </tr>
      <tr>
        <td>Grafica</td>
        <td>
          <select id="tipoGrafica" class="form-control">
            <option value="barra">Barras</option>
            <option value="pie">Torta</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>COMPARATIVO ENTRE BODEGAS</td>
        <td>
          <input type="checkbox" name="comparativo" id="comparativo">
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <button onClick="Separacion();" class="btn btn-default" id="btn_separacion">
            <img src="../resources/icons/rastreo/separacion.png" width="80px" height="56px"></br><b>SEPARACION</b>
          </button>
          <button onClick="Facturacion();" class="btn btn-default" id="btn_facturacion">
            <img src="../resources/icons/rastreo/facturacion.png" width="80px" height="56px"></br><b>FACTURACION</b>
          </button>
          <button onClick="Empaque();" class="btn btn-default" id="btn_empaque">
            <img src="../resources/icons/rastreo/empaque.png" width="80px" height="56px"></br><b>EMPAQUE</b>
          </button>
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
              aria-expanded="false">
              <img src="../resources/icons/rastreo/despacho.png" width="80px" height="56px"></br><b>DESPACHOS</b>
              <span class="caret"></span>
            </button>
            <ul class="dropdown-menu">
              <li><a onClick="Despachos(0);">MOSTRAR TODO</a></li>
              <li role="separator" class="divider"></li>
              <li><a onClick="Despachos(1);"><b>INTERNOS</b></a></li>
              <li><a onClick="Despachos(2);"><b>EXTERNOS</b></a></li>
            </ul>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
  </br>
  <div id="container" style="min-width: 300px; height: 400px; margin: 0 auto"></div>
  <div id="container2" style="min-width: 300px; height: 400px; margin: 0 auto; display:none"></div>
  <div id="Result"></div>
  <br>
  <div id="Result2"></div>
</body>

</html>