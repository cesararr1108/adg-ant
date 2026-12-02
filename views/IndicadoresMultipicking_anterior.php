<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
include('../models/funciones.php');
include('../lib/librerias_cabecera.php');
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
    <title>Reporte de indicadores Multipicking</title>
    <script type="text/javascript" src="../controllers/IndicadoresMultipicking.js?<?php echo (rand()); ?>"></script>
    <meta charset="UTF-8">

</head>

<body>
    <input type="hidden" value="<?php if (!empty($_SESSION["ses_OfcVentas"])) {
                                    echo  $_SESSION["ses_OfcVentas"];
                                } ?>" id="oficina" readonly />
    <input type="hidden" id="Organizacion" value="" readonly>
    <div class="container">


        <div class="row">
            <div class="col-sm-8">
                <div class="input-group mb-3">
                    <span class="input-group-text  texto-input ">ALMACEN:</span>
                    <select id="Almacen" class="form-control">
                        <option value="D01">Alm. Monteria</option>
                        <option value="C01">Alm. Cartagena</option>
                    </select>
                </div>
            </div>
            <table class="form" align="center" width="100%">
                <thead>
                </thead>
                <thead>
                    <tr>
                        <th align="center" colspan="2">
                            <h1 class="text-center">REPORTE DE RESULTADOS SEPARADOR</h1>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><label for="fhIni">Fecha inicial:</label>
                            <input type="text" class="form-control" id="fhIni" readonly />
                        </td>
                        <td><label for="fhFin">Fecha final:</label>
                            <input type="text" class="form-control" id="fhFin" readonly />
                        </td>

                    </tr>
                    <tr>
                        <td COLSPAN="2">
                        <input type="button" value="Consultar" class="btn btn-success " onClick="Consultar_separacion();Consultar_consolidacion();">
                        <input type="button" value="Separacion Monteria" class="btn btn-success " onClick="Indicador_separacion_monteria();">
                        <input type="button" value="Exportar" class="btn btn-success" onClick="fnExcelReport('tbResultados')">
                        </td>

                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <br>
    <br>
    <br>
    <div class="row">

        <table class="form" align="center" width="100%">
            <thead>
            </thead>
            <thead>
                <tr>
                    <th align="center" colspan="2">
                        <h1 class="text-center">INFORME DE SEPARACION</h1>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div id="resultados_separacion" class="col-lg-12"></div>        
                        <div id="resultados_separacion_monteria" class="col-lg-12"></div>

                    </td>
                </tr>
                <tr>
                    <td>
                        <div id="resultados_separacion_subproceso" class="col-lg-12"></div>
                    </td>

                </tr>
                <tr>
                    <td>
                        <div id="grafica_separacion"></div>
    </div>
    </td>

    </tr>
    <td>
        <div id="resultados_consolidacion" class="col-lg-12"></div>
        </div>
    </td>

    </tr>
    <td>
        <div id="grafica_consolidacion"></div>
        </div>
        </div>
    </td>

    </tr>
    </tbody>
    </table>

    <div class="col-lg-6">

    </div>
    </div>
    </div>

    <div class="row">

        <div class="col-lg-6">

        </div>
    </div>

</html>