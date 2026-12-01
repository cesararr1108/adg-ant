<?php
include( '../models/funciones.php' );
session_start();
Redireccionar();

?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Administracion de convenios de compras</title>
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<!--<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >-->
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >
<link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.css" >
<!------------------------------------------------------------------------------------------------------------------> 
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?1905557934"></script> 
<script type="text/javascript" src="../lib/SweetAlert2_V10/dist/sweetalert2.all.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script> 
<script src="https://code.highcharts.com/highcharts.js"></script> 
<script src="https://code.highcharts.com/modules/exporting.js"></script> 
<script src="https://code.highcharts.com/modules/export-data.js"></script> 
<script src="https://code.highcharts.com/modules/accessibility.js"></script> 
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script> 
<script type="text/javascript" src="../resources/select2/js/i18n/es.js"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script> 
<script type="text/javascript" src="../controllers/ConveniosCompras.js?<?php  echo(rand()); ?>"></script>
<style>
.swal2-popup {
    font-size: 1.5rem !important;
}

html {
    font-size: 0.8rem
}
[data-notify] {
    z-index: 9999 !important;
}
.notas {
    background: #FFC;
    border: 1px solid #FC0;
    border-radius: 5px;
    font-size: 10px;
    font: "Courier New", Courier, monospace;
    padding: 5px;
    width: 100%;
    height: 40px;
}
.form {
    border-radius: 3px;
    border : solid 1px #f1f1f1;
    font-family: Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
    transition: all .5s ease-in-out;
}
.form a {
    color: #fff;
}
.form thead tr th, .form tfoot tr td {
    padding : 5px 3px;
    background-color: #cff4fc;
    ;
    color : #31708F;
    font-weight : bold;
    font-size : 13px;
    text-align : justify;
    min-width : 10px;
}
.form tbody tr td {
    transition : all 400ms ease-in;
    -webkit-transition: all 400ms ease-in;
    -moz-transition : all 400ms ease-in;
    -o-transition : all 400ms ease-in;
    -ms-transition : all 400ms ease-in;
    padding : 5px 5px;
    word-wrap : break-word;
    border : solid 0px #fff;
    border-bottom : solid 1px #fff;
    border-top : solid 1px #f1f1f1;
    border-right : solid 1px #f1f1f1;
    font-size : 12px;
}
.form tbody tr:nth-child(odd) {
    background-color: #fff;
    cursor : pointer;
}
.form tbody tr:nth-child(even) {
    background-color: #fafafa;
    cursor : pointer;
}
</style>
</head>
<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0312 - ADMINISTRACIÓN DE CONVENIOS</div>
<div class="card-body"> 
  <!-- Bordered Tabs -->
  <ul class="nav nav-tabs nav-tabs-bordered alert alert-info p-0" id="borderedTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tabCreacion" data-bs-toggle="tab" data-bs-target="#dvCreacion" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="fa-solid fa-plus"></i> Creación</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="tabSeguimiento" data-bs-toggle="tab" data-bs-target="#dvSeguimiento" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-solid fa-person-running"></i> Seguimiento</button>
    </li>
  </ul>
  <div class="tab-content " id="borderedTabContent">
    <div class="tab-pane fade show active" id="dvCreacion" role="tabpanel">
      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header alert-info">CONDICIONES GENERALES DE CONVENIO</div>
            <table class="form" width="100%">
              <tr>
                <td>Sociedad</td>
                <td><select id="inSociedad" class="form-control">
                  </select></td>
              </tr>
              <tr>
                <td>Grupo de articulos</td>
                <td><select id="inGrupoArticulo" class="form-control" multiple style="width:100%">
                  </select></td>
              </tr>
              <tr>
                <td>Descripcion</td>
                <td><input type="text" id="txtDescripcion" class="form-control text-uppercase" autocomplete="off"></td>
              </tr>
              <tr>
                <td>Periodo</td>
                <td><div class="row">
                    <div class="col-md-6">
                      <label for="fhInicio"><b>Fecha inicial</b></label>
                      <input type="text" id="fhInicio" class="form-control" readonly>
                    </div>
                    <div class="col-md-6">
                      <label for="fhFinal"><b>Fecha final</b></label>
                      <input type="text" id="fhFinal" class="form-control" readonly>
                    </div>
                  </div></td>
              </tr>
              <tr style="display: none">
                <td><i class="fa-solid fa-percent"></i> Rebate Volumen Compras Mensual</td>
                <td><input type="text" id="rebateMes" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Rebate Volumen Compras Trimestre</td>
                <td><input type="text" id="rebateTrimestre" class="form-control form-percent"></td>
              </tr>
              <tr style="display: none">
                <td><i class="fa-solid fa-percent"></i> Rebate Volumen Compras Semestre</td>
                <td><input type="text" id="rebateSemestre" class="form-control form-percent"></td>
              </tr>
              <tr style="display: none">
                <td><i class="fa-solid fa-percent"></i> Rebate Volumen Compras Año</td>
                <td><input type="text" id="rebateAnio" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Rebate manejo de linea (Codificación)</td>
                <td><input type="text" id="rebateCodificacion" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Rebate x rotacion</td>
                <td><input type="text" id="rebateRotacion" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Rebate x informacion</td>
                <td><input type="text" id="rebateInformacion" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Rebate no devoluciones</td>
                <td><input type="text" id="rebateDevoluciones" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Dinamica Comercial</td>
                <td><input type="text" id="rebateDinamica" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Manejo dias inventario</td>
                <td><input type="text" id="rebateInventario" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Distribucion numerica /impactos</td>
                <td><input type="text" id="rebateImpactos" class="form-control form-percent"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-percent"></i> Logistica</td>
                <td><input type="text" id="rebateLogistica" class="form-control form-percent"></td>
              </tr>
            </table>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header alert-info">OBJETIVOS TRIMESTRALES POR IMPACTOS</div>
            <table class="form" width="100%">
              <tr>
                <td><i class="fa-solid fa-hashtag"></i> Objetivo Impactos (Q1)
                  <input type="text" id="Q1Impactos" class="form-control form-percent m-1"></td>
                <td><i class="fa-solid fa-hashtag"></i> Objetivo Impactos (Q2)
                  <input type="text" id="Q2Impactos" class="form-control form-percent m-1"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-hashtag"></i> Objetivo Impactos (Q3)
                  <input type="text" id="Q3Impactos" class="form-control form-percent m-1"></td>
                <td><i class="fa-solid fa-hashtag"></i> Objetivo Impactos (Q4)
                  <input type="text" id="Q4Impactos" class="form-control form-percent m-1"></td>
              </tr>
              <tr style="display: none">
                <td><i class="fa-solid fa-hashtag"></i> Objetivo Impactos Año</td>
                <td><input type="text" id="anioImpactos" class="form-control form-percent"></td>
              </tr>
            </table>
          </div>
          <div class="card">
            <div class="card-header alert-info">OBJETIVOS TRIMESTRALES POR COMPRAS</div>
            <table class="form" width="100%">
              <tr>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Compras (Q1)
                  <input type="text" id="Q1" class="form-control form-percent m-1"></td>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Compras (Q2)
                  <input type="text" id="Q2" class="form-control form-percent m-1"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Compras (Q3)
                  <input type="text" id="Q3" class="form-control form-percent m-1"></td>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Compras (Q4)
                  <input type="text" id="Q4" class="form-control form-percent m-1"></td>
              </tr>
              <tr style="display: none">
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Compras Año</td>
                <td><input type="text" id="objetivoAnio" class="form-control form-percent"></td>
              </tr>
            </table>
          </div>
          <div class="card">
            <div class="card-header alert-info">OBJETIVOS TRIMESTRALES POR ROTACION</div>
            <table class="form" width="100%">
              <tr>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Rotación (Q1)
                  <input type="text" id="Q1Rotacion" class="form-control form-percent m-1"></td>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Rotación (Q2)
                  <input type="text" id="Q2Rotacion" class="form-control form-percent m-1"></td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Rotación (Q3)
                  <input type="text" id="Q3Rotacion" class="form-control form-percent"></td>
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Rotación (Q4)
                  <input type="text" id="Q4Rotacion" class="form-control form-percent"></td>
              </tr>
              <tr style="display: none">
                <td><i class="fa-solid fa-dollar-sign"></i> Objetivo Rotación Año</td>
                <td><input type="text" id="anioRotacion" class="form-control form-percent"></td>
              </tr>
            </table>
          </div>
          <div class="card">
            <table class="form" width="100%">
              <tr>
                <td width="50%"><label for="txtNotas">Notas</label>
                  <textarea class="notas" id="txtNotas"></textarea></td>
                <td><label for="adjunto">PDF Convenio</label>
                  <input type="file" id="adjunto" name="adjunto" class="form-control" accept=".pdf"></td>
              </tr>
              <tr>
                <td colspan="2"><button class="btn btn-outline-success" id="btnGuardar"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
				  <button class="btn btn-outline-secondary" id="btnLimpiar"><i class="fa-regular fa-file"></i> Limpiar</button></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane fade show " id="dvSeguimiento" role="tabpanel" >
      <button class="btn btn-outline-dark" id="" onClick="buscarConvenios();"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
      <div id="dvResult"></div>
    </div>
  </div>
</div>

<!-- Modal -->
	
<div class="modal fade" id="modalDetConvenio" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"  aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="titulo-convenio"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"> 
        <!--Oculto por el momento-->
        <div class="row">
          <div class="col-md-9">
            <div class="card">
              <div class="card-header alert-info">CUMPLIMIENTO TRIMESTRAL GRAFICO</div>
              <div class="card-body">
                <div id="imgContainer1" style="height: 474px;"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card">
              <div class="card-header alert-info">CUMPLIMIENTO TOTAL AÑO</div>
              <div class="card-body">
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioCumplimientoTotal"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                        <p class="mb-0">Valor</p>
                      </div>
                    </div>
                  </li>
                  <div class="card-header alert-info d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>SELL IN</b> </div>
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioObj"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                        <p class="mb-0">Objetivo </p>
                      </div>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioCompra"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>
                        <p class="mb-0">Compras</p>
                      </div>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioCumpleCompras"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                        <p class="mb-0">Cumpto.</p>
                      </div>
                    </div>
                  </li>
                  <div class="card-header alert-info d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>SELL OUT</b> </div>
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioObjVentas"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                        <p class="mb-0">Objetivo</p>
                      </div>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioVentas"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-solid fa-chart-line text-primary fa-2x"></i>
                        <p class="mb-0">Ventas</p>
                      </div>
                    </div>
                  </li>
                  <li class="list-group-item">
                    <div class="row">
                      <div class="col-sm-9">
                        <h4 class="h3 mb-0 me-4" id="detAnioCumpleVentas"></h4>
                      </div>
                      <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                        <p class="mb-0">Cumpto.</p>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!--Oculto por el momento-->
        <div class="row mb-4">
          <div class="col-md-12"> 
            <!--Division-->
            <div class="card">
              <div class="card-body alert-info d-flex justify-content-between align-items-center">
                <div><i class="fa-solid fa-cart-shopping text-info fa-2x"></i>&nbsp;<b>COMPRAS MES A MES</b></div>
                <i class="btn btn-outline-info fa-solid fa-circle-arrow-down" id="btn-div-mes"></i> </div>
            </div>
            <!--Division-->
            <div id="dvComprasMensuales" style="display: none"></div>
          </div>
        </div>
        <div class="row mb-4">
          <div class="col-md-12"> 
            
            <!--Division-->
            <div class="card">
              <div class="card-body alert-info d-flex justify-content-between align-items-center">
                <div><i class="fa-solid fa-flag-checkered text-info fa-2x"></i>&nbsp;<b>SEGUIMIENTO REBATES TRIMESTRALES</b></div>
                <i class="btn btn-outline-info fa-solid fa-circle-arrow-down" id="btn-div-trimestre"></i> </div>
            </div>
            <!--Division-->
            
            <div class="row mb-4" id="dvComprasTrimestrales" style="display: none;">
              <div class="col-md-3">
                <div class="card">
                  <div class="card-header alert-light d-flex align-items-center">
                    <div> <b>PRIMER TRIMESTRE Q1</b> </div>
                  </div>
                  <div class="card-header alert-success d-flex align-items-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR VOLUMEN DE COMPRAS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbCompras1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1Obj"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1Compra"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>
                          <p class="mb-0">Compras</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbCompras1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1Cumple"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO LINEA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbManejo1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbManejo1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR NO DEVOLUCIONES</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDevoluciones1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDevoluciones1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR DINAMICA COMERCIAL</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDinamica1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDinamica1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO DIAS INVENTARIO</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbInventario1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbInventario1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR LOGISTICA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbLogistica1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbLogistica1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-primary d-flex align-items-center"><i class="fa-solid fa-person-circle-check fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR IMPACTOS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbImpactos1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1ObjImpactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1Impactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-person-circle-check text-primary fa-2x"></i>
                          <p class="mb-0">Impactos</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbImpactos1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleImpactos1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-danger d-flex align-items-center"><i class="fa-solid fa-chart-line text-danger fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR ROTACION</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbVentas1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1ObjRotacion"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ1Ventas"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-chart-line text-primary fa-2x"></i>
                          <p class="mb-0">Ventas</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbRotacion1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleVentas1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-warning d-flex align-items-center"><i class="fa-solid fa-cash-register text-warning fa-2x"></i>&nbsp;
                    <div> <b>VALOR TOTAL REBATE Q1</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrTotalRbQ1"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-circle-dollar-to-slot text-warning fa-2x"></i>
                          <p class="mb-0">Cobro</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card">
                  <div class="card-header alert-light d-flex align-items-center">
                    <div> <b>SEGUNDO TRIMESTRE Q2</b> </div>
                  </div>
                  <div class="card-header alert-success d-flex align-items-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR VOLUMEN DE COMPRAS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbCompras2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2Obj"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2Compra"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>
                          <p class="mb-0">Compras</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbCompras2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2Cumple"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO LINEA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbManejo2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbManejo2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR NO DEVOLUCIONES</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDevoluciones2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDevoluciones2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR DINAMICA COMERCIAL</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDinamica2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDinamica2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO DIAS INVENTARIO</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbInventario2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbInventario2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR LOGISTICA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbLogistica2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbLogistica2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-primary d-flex align-items-center"><i class="fa-solid fa-person-circle-check fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR IMPACTOS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbImpactos2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2ObjImpactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2Impactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-person-circle-check text-primary fa-2x"></i>
                          <p class="mb-0">Impactos</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbImpactos2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleImpactos2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-danger d-flex align-items-center"><i class="fa-solid fa-chart-line text-danger fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR ROTACION</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbVentas2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2ObjRotacion"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ2Ventas"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-chart-line text-primary fa-2x"></i>
                          <p class="mb-0">Ventas</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbRotacion2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleVentas2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-warning d-flex align-items-center"><i class="fa-solid fa-cash-register text-warning fa-2x"></i>&nbsp;
                    <div> <b>VALOR TOTAL REBATE Q2</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrTotalRbQ2"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-circle-dollar-to-slot text-warning fa-2x"></i>
                          <p class="mb-0">Cobro</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card">
                  <div class="card-header alert-light d-flex align-items-center">
                    <div> <b>TERCER TRIMESTRE Q3</b> </div>
                  </div>
                  <div class="card-header alert-success d-flex align-items-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR VOLUMEN DE COMPRAS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbCompras3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3Obj"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3Compra"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>
                          <p class="mb-0">Compras</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbCompras3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3Cumple"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO LINEA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbManejo3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbManejo3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR NO DEVOLUCIONES</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDevoluciones3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDevoluciones3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR DINAMICA COMERCIAL</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDinamica3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDinamica3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO DIAS INVENTARIO</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbInventario3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbInventario3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR LOGISTICA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbLogistica3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbLogistica3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-primary d-flex align-items-center"><i class="fa-solid fa-person-circle-check fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR IMPACTOS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbImpactos3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3ObjImpactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3Impactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-person-circle-check text-primary fa-2x"></i>
                          <p class="mb-0">Impactos</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbImpactos3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleImpactos3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-danger d-flex align-items-center"><i class="fa-solid fa-chart-line text-danger fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR ROTACION</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbVentas3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3ObjRotacion"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ3Ventas"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-chart-line text-primary fa-2x"></i>
                          <p class="mb-0">Ventas</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbRotacion3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleVentas3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-warning d-flex align-items-center"><i class="fa-solid fa-cash-register text-warning fa-2x"></i>&nbsp;
                    <div> <b>VALOR TOTAL REBATE Q3</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrTotalRbQ3"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-circle-dollar-to-slot text-warning fa-2x"></i>
                          <p class="mb-0">Cobro</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-md-3">
                <div class="card">
                  <div class="card-header alert-light d-flex align-items-center">
                    <div> <b>CUARTO TRIMESTRE Q4</b> </div>
                  </div>
                  <div class="card-header alert-success d-flex align-items-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR VOLUMEN DE COMPRAS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbCompras4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4Obj"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4Compra"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-brands fa-shopify text-success fa-2x"></i>
                          <p class="mb-0">Compras</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbCompras4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4Cumple"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO LINEA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbManejo4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbManejo4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR NO DEVOLUCIONES</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDevoluciones4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDevoluciones4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR DINAMICA COMERCIAL</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbDinamica4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbDinamica4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR MANEJO DIAS INVENTARIO</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbInventario4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbInventario4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-success d-flex align-items-center"> <i class="fa-solid fa-circle-chevron-right"></i>&nbsp; <b>REBATE POR LOGISTICA</b> </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbLogistica4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbLogistica4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-primary d-flex align-items-center"><i class="fa-solid fa-person-circle-check fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR IMPACTOS</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbImpactos4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4ObjImpactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4Impactos"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-person-circle-check text-primary fa-2x"></i>
                          <p class="mb-0">Impactos</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbImpactos4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleImpactos4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-danger d-flex align-items-center"><i class="fa-solid fa-chart-line text-danger fa-2x"></i>&nbsp;
                    <div> <b>REBATE POR ROTACION</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrRbVentas4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-sack-dollar text-warning fa-2x"></i>
                          <p class="mb-0">Valor</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4ObjRotacion"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-bullseye text-danger fa-2x"></i>
                          <p class="mb-0">Objetivo</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="detQ4Ventas"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-chart-line text-primary fa-2x"></i>
                          <p class="mb-0">Ventas</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="pcjRbRotacion4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-handshake text-info fa-2x"></i>
                          <p class="mb-0">Convenio</p>
                        </div>
                      </div>
                    </li>
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="cumpleVentas4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-percent text-secondary fa-2x"></i>
                          <p class="mb-0">Cumpto.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div class="card-header alert-warning d-flex align-items-center"><i class="fa-solid fa-cash-register text-warning fa-2x"></i>&nbsp;
                    <div> <b>VALOR TOTAL REBATE Q4</b> </div>
                  </div>
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                      <div class="row">
                        <div class="col-sm-9">
                          <h4 class="h3 mb-0 me-4" id="vlrTotalRbQ4"></h4>
                        </div>
                        <div class="col-sm-3 text-center"><i class="fa-solid fa-circle-dollar-to-slot text-warning fa-2x"></i>
                          <p class="mb-0">Cobro</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!---en caso de otra fila aqui es la vuelta------> 
      </div>
       <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!---Modal PDF------>
<div class="modal fade" id="ModalAdjunto" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Documento adjunto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="ContainerPDF"> </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
