<!doctype html>
<html>
<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta charset="utf-8">
  <title>Gestion Logistica</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
  <link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
  <link type="text/css" rel="stylesheet" href="../resources/css/Animate.css">
  <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css">
  <!------------------------------------------------------------------------------------------------------------------>
  <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
  <script type="text/javascript" src="../lib/js/funciones.js"></script>
  <script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
  <script type="text/javascript" src="../controllers/Seguimiento_pedidos.js"></script>
</head>
<body>
  <div class="container">
    <div class="row">
      <input type="hidden" id="Organizacion" value="" readonly>
      <div class="col-md-12">
        <table class="table">
          <thead>
            <tr>
              <th colspan="6">SEGUIMIENTO A PEDIDOS</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="col-md-2">Oficina</td>
              <td class="col-md-10"><select id="oficina" class="form-control"></select></td>
            </tr>
            <tr>
              <td class="col-md-2">Zona</td>
              <td class="col-md-10"><select id="zonas" class="form-control"></select></td>
            </tr>
            <tr>
              <td class="col-md-2">Fecha Inicial</td>
              <td class="col-md-10"><input type="text" id="fhini" class="form-control"></td>
            </tr>
            <tr>
              <td class="col-md-2">Fecha Final</td>
              <td class="col-md-10"><input type="text" id="fhfin" class="form-control"></td>
            </tr>
            <tr>
              <td class="col-md-2"></td>
              <td class="col-md-10">
                <input type="checkbox" id="soloPendientes" class="form-check-input" name="group1"><label for="soloPendientes" class="form-check-label">Solo pendientes</label>
              </td>
            </tr>
            <tr>
              <td class="col-md-2"></td>
              <td class="col-md-10">
                <input type="checkbox" id="soloPEntrega" class="form-check-input" name="group1"><label for="soloPEntrega" class="form-check-label">Solo pendientes Entrega</label>
              </td>
            </tr>
            <tr>
              <td class="col-md-2"></td>
              <td class="col-md-10">
                <input type="checkbox" id="soloPOt" class="form-check-input" name="group1"><label for="soloPOt" class="form-check-label">Solo pendientes OT</label>
              </td>
            </tr>
            <tr>
              <td class="col-md-2"></td>
              <td class="col-md-10">
                <input type="checkbox" id="soloPFact" class="form-check-input" name="group1"><label for="soloPFact" class="form-check-label">Solo pendientes FACTURA</label>
              </td>
            </tr>
            <tr>
              <td class="col-md-2"></td>
              <td class="col-md-10">
                <input type="checkbox" id="soloPEmpaque" class="form-check-input" name="group1"><label for="soloPEmpaque" class="form-check-label">Solo pendientes Empacar</label>
              </td>
            </tr>
            <tr>
              <td class="col-md-2" colspan="2">
                <input type="button" value="Consultar" class="btn btn-info" onClick="Consultar();">
                <input type="button" value="Exportar" class="btn btn-success" onClick="fnExcelReport('td_result');">
                <input type="button" value="Exportar csv" class="btn btn-success" onClick="Exportar_estado_picking();">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
   <div id="Resultado" class="col-md-12 table-responsive">

   <div id="Bloquear" style="display:none;"></div>
  <div class="centrado-porcentual" style="display:none;background-color:transparent; width:30%; height:250px"></div>
</body>
</html>