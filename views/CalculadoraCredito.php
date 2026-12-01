<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT");
include('../models/funciones.php');
session_start();
Redireccionar();
?>
<!doctype html>
<html lang="es">

<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>0423 - Calculadora de Crédito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="../resources/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <style>
        html { font-size: 0.9em; }
        label { font-size: smaller; }
        .text-green { color: #055160 !important; }
        .bag-info { background-color: #cff4fc !important; }
        .size-th { font-size: 14px !important; color: #055160 !important; }
        .size-12 { font-size: 12px; }
        .size-13 { font-size: 13px; }
        .no-wrap { white-space: nowrap; }
        .cupoInicial { background-color: #038703 !important; color: whitesmoke; font-weight: 500; }
        .tabla-fija thead th { position: sticky; top: 0; background: #fff; z-index: 1; }
        .tabla-scroll { max-height: 60vh; overflow-y: auto; }
        .btn-info-formula { cursor: pointer; font-size: 0.7rem; vertical-align: middle; margin-left: 4px; color: #0d6efd; }
        .btn-info-formula:hover { color: #0a58ca; }
        .popover { max-width: 500px; }
        .popover-body { font-size: 0.8rem; white-space: pre-line; }
        .table-ordenable thead th[data-sort] { cursor: pointer; user-select: none; }
        .icono-orden { font-size: 0.7rem; opacity: 0.5; }

        #loaderCalcu {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background-color: rgba(255, 255, 255, 0.8);
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        #loaderCalcu img {
            max-width: 500px;
            height: 300px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <input type="hidden" id="Organizacion" value="<?php echo (!empty($_SESSION["ses_NumOrg"])) ? $_SESSION["ses_NumOrg"] : ""; ?>" readonly />
    <input type="hidden" id="oficina" value="<?php echo (!empty($_SESSION["ses_OfcVentas"])) ? $_SESSION["ses_OfcVentas"] : ""; ?>" readonly />
    <input type="hidden" id="TxtRolId" value="<?php echo (!empty($_SESSION["ses_RolesId"])) ? $_SESSION["ses_RolesId"] : ""; ?>" readonly />
    <input type="hidden" id="TxtIdu" value="<?php echo (!empty($_SESSION["ses_Id"])) ? $_SESSION["ses_Id"] : ""; ?>" readonly />
    <input type="hidden" id="TxtCodSap" value="<?php echo (!empty($_SESSION["ses_CodSap"])) ? $_SESSION["ses_CodSap"] : ""; ?>" readonly />
    <input type="hidden" id="Rol" value="<?php echo (!empty($_SESSION["ses_RolesId"])) ? $_SESSION["ses_RolesId"] : ""; ?>" readonly>
    <input type="hidden" id="compraProveedoresValor">
    <input type="hidden" id="banderaTab" value="1">

    <div class="container-fluid py-3">

        <!-- Título -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h1 class="h4 mb-0">
                <i class="fa-solid fa-calculator text-primary me-2"></i>
                0423 - Calculadora de Crédito
            </h1>
            <button class="btn btn-outline-primary btn-sm shadow-sm" id="btnLimpiar">
                <i class="fa-solid fa-broom me-1"></i> Limpiar
            </button>
        </div>

        <div class="alert alert-primary">
            <i class="fa-solid fa-circle-info me-1"></i>
            Para cupos &gt; 50 MM, diligenciar variables financieras y revisar la calificación A-D.
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="borderedTab" role="tablist">
            <li class="nav-item" id="liCero" role="presentation">
                <button class="nav-link active" id="tabCero" data-bs-toggle="tab" data-bs-target="#dvCero" type="button" role="tab" aria-controls="dvCero" aria-selected="true">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Búsqueda de Análisis
                </button>
            </li>
            <li class="nav-item" id="liUno" role="presentation">
                <button class="nav-link" id="tabUno" data-bs-toggle="tab" data-bs-target="#dvUno" type="button" role="tab" aria-controls="dvUno" aria-selected="false">
                    <i class="fa-solid fa-sack-dollar me-1"></i> Calculadora Cupo Inicial
                </button>
            </li>
            <li class="nav-item" id="liDos" role="presentation">
                <button class="nav-link" id="tabDos" data-bs-toggle="tab" data-bs-target="#dvDos" type="button" role="tab" aria-controls="dvDos" aria-selected="false">
                    <i class="fa-solid fa-arrow-trend-up me-1"></i> Calculadora Aumento de Cupo
                </button>
            </li>
            <li class="nav-item" id="liTres" role="presentation">
                <button class="nav-link" id="tabTres" data-bs-toggle="tab" data-bs-target="#dvTres" type="button" role="tab" aria-controls="dvTres" aria-selected="false">
                    <i class="fa-solid fa-chart-line me-1"></i> Análisis Financiero
                </button>
            </li>
        </ul>

        <div class="tab-content border border-top-0 rounded-bottom p-3 bg-white" id="borderedTabContent">

            <!-- TAB 0: BÚSQUEDA -->
            <div class="tab-pane fade show active" id="dvCero" role="tabpanel">
                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> Búsqueda de Análisis Guardados</div>
                    <div class="card-body">
                        <div class="row g-2 mb-3">
                            <div class="col-md-3">
                                <label for="tipoBusqueda">Tipo de Análisis</label>
                                <select id="tipoBusqueda" class="form-select form-select-sm shadow-sm">
                                    <option value="INICIAL">Cupo Inicial</option>
                                    <option value="AUMENTO">Aumento de Cupo</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="codigoBusqueda">Código SAP</label>
                                <select id="codigoBusqueda" class="form-select form-select-sm shadow-sm"></select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" id="btnBuscarHistorial" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-search me-1"></i> Buscar
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive tabla-scroll">
                            <table class="table table-sm table-striped table-hover table-bordered align-middle tabla-fija" id="tablaHistorial">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Código SAP</th>
                                        <th>NIT</th>
                                        <th>Razón Comercial</th>
                                        <th>Nombres</th>
                                        <th>Fecha Guardado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 1: CALCULADORA CUPO INICIAL -->
            <div class="tab-pane fade" id="dvUno" role="tabpanel">

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-building me-1"></i> Información General</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label for="nitInicial">NIT</label>
                                <input type="text" id="nitInicial" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-3">
                                <label for="razonComercialInicial">Razón Comercial</label>
                                <input type="text" id="razonComercialInicial" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-3">
                                <label for="nombresInicial">Nombres</label>
                                <input type="text" id="nombresInicial" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-3">
                                <label for="organizacionInicial">Organización</label>
                                <input type="text" id="organizacionInicial" class="form-control form-control-sm shadow-sm" value="<?php echo (!empty($_SESSION["ses_NumOrg"])) ? $_SESSION["ses_NumOrg"] : ""; ?>" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="codigoSapInicial">Código SAP</label>
                                <input type="text" id="codigoSapInicial" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-3">
                                <label for="fechaGuardadoInicial">Fecha de Guardado</label>
                                <input type="text" id="fechaGuardadoInicial" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-star me-1"></i> 1. Score</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="score1">Categoría Score Externo <i class="fa-solid fa-circle-info btn-info-formula" data-info="scoreExterno"></i></label>
                                <select id="score1" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="A">A - ≥800 / Riesgo muy bajo</option>
                                    <option value="B">B - 701-799 / Riesgo bajo</option>
                                    <option value="C">C - 600-700 / Riesgo medio</option>
                                    <option value="D">D - 500-599 / Riesgo alto</option>
                                    <option value="E">E - ≤500 / Riesgo crítico</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="score2">Categoría Score Interno <i class="fa-solid fa-circle-info btn-info-formula" data-info="scoreInterno"></i></label>
                                <select id="score2" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="A">A - Riesgo muy bajo</option>
                                    <option value="B">B - Riesgo bajo</option>
                                    <option value="C">C - Riesgo medio</option>
                                    <option value="D">D - Riesgo alto</option>
                                    <option value="E">E - Riesgo crítico</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoMaximo">Cupo Máximo Matriz (MM)</label>
                                <input type="text" id="cupoMaximo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="nivelRiesgo">Nivel de Riesgo</label>
                                <input type="text" id="nivelRiesgo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorRiesgo">Factor de Riesgo</label>
                                <input type="text" id="factorRiesgo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-cart-shopping me-1"></i> 2. Capacidad de Compra</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="compraMensual">Compra Mensual Estimada (MM)</label>
                                <input type="text" id="compraMensual" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="perfilCliente">Perfil Cliente</label>
                                <select id="perfilCliente" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="1">NUEVO</option>
                                    <option value="2">RESPALDADO</option>
                                    <option value="3">ESTRATÉGICO</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="plazoPago">Plazo de Pago</label>
                                <select id="plazoPago" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="30">30</option>
                                    <option value="60">60</option>
                                    <option value="90">90</option>
                                    <option value="120">120</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="multiplicador">Multiplicador Compra</label>
                                <input type="text" id="multiplicador" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoCapacidad">Cupo por Capacidad (MM)</label>
                                <input type="text" id="cupoCapacidad" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="compraProveedores">Compras Mensuales Otros Proveedores (MM)</label>
                                <input type="text" id="compraProveedores" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="cupoProveedores">Cupo por Proveedores (MM)</label>
                                <input type="text" id="cupoProveedores" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-hourglass-half me-1"></i> 3. Antigüedad</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="rangoAntiguedad">Rango de Antigüedad</label>
                                <select id="rangoAntiguedad" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="1">&gt; 5 AÑOS</option>
                                    <option value="2">2-5 AÑOS</option>
                                    <option value="3">&lt; 2 AÑOS</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="factorAntiguedad">Factor Antigüedad</label>
                                <input type="text" id="factorAntiguedad" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-file-invoice-dollar me-1"></i> 4. Análisis Financiero</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="activoCorriente">Activo Corriente</label>
                                <input type="text" id="activoCorriente" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="pasivoCorriente">Pasivo Corriente</label>
                                <input type="text" id="pasivoCorriente" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="capitalTrabajo">Capital de Trabajo</label>
                                <input type="text" id="capitalTrabajo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="liquidez">Liquidez Corriente</label>
                                <input type="text" id="liquidez" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="activoTotal">Activo Total</label>
                                <input type="text" id="activoTotal" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="pasivoTotal">Pasivo Total</label>
                                <input type="text" id="pasivoTotal" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="endeudamiento">Endeudamiento</label>
                                <input type="text" id="endeudamiento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="ventasNetas">Ventas Netas</label>
                                <input type="text" id="ventasNetas" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="utilidadNeta">Utilidad Neta</label>
                                <input type="text" id="utilidadNeta" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="margen">Margen Neto</label>
                                <input type="text" id="margen" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="calificacion">Calificación Financiera</label>
                                <input type="text" id="calificacion" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorFinanciero">Factor Financiero</label>
                                <input type="text" id="factorFinanciero" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoAjusFinanciero">Cupo Ajustado Financiero (MM) <i class="fa-solid fa-circle-info btn-info-formula" data-info="cupoAjusFinanciero"></i></label>
                                <input type="text" id="cupoAjusFinanciero" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-flag-checkered me-1"></i> 5. Resultado</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="cupoAjusRiesgo">Cupo Ajustado por Riesgo (MM) <i class="fa-solid fa-circle-info btn-info-formula" data-info="cupoAjusRiesgo"></i></label>
                                <input type="text" id="cupoAjusRiesgo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoAjusAntiguedad">Cupo Ajustado por Antigüedad (MM) <i class="fa-solid fa-circle-info btn-info-formula" data-info="cupoAjusAntiguedad"></i></label>
                                <input type="text" id="cupoAjusAntiguedad" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoInicial">Cupo Inicial Sugerido (MM) <i class="fa-solid fa-circle-info btn-info-formula" data-info="cupoInicial"></i></label>
                                <input type="text" id="cupoInicial" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="rangoSugerido">Rango Sugerido <i class="fa-solid fa-circle-info btn-info-formula" data-info="rangoSugerido"></i></label>
                                <input type="text" id="rangoSugerido" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-shield-halved me-1"></i> 6. Garantías del Crédito</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="tipoCliente">Tipo de Cliente</label>
                                <select id="tipoCliente" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="1">PERSONA NATURAL</option>
                                    <option value="2">SAS</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="rangoCupo">Rango de Cupo <i class="fa-solid fa-circle-info btn-info-formula" data-info="rangoCupo"></i></label>
                                <input type="text" id="rangoCupo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="codeudor">Codeudor Requerido <i class="fa-solid fa-circle-info btn-info-formula" data-info="codeudor"></i></label>
                                <input type="text" id="codeudor" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="avalista">Avalista con Bien Raíz <i class="fa-solid fa-circle-info btn-info-formula" data-info="avalista"></i></label>
                                <input type="text" id="avalista" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="estadoFinanciero">Estados Financieros <i class="fa-solid fa-circle-info btn-info-formula" data-info="estadoFinanciero"></i></label>
                                <input type="text" id="estadoFinanciero" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="hipoteca">Hipoteca Requerida <i class="fa-solid fa-circle-info btn-info-formula" data-info="hipoteca"></i></label>
                                <input type="text" id="hipoteca" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="revision">Revisión Jurídica <i class="fa-solid fa-circle-info btn-info-formula" data-info="revision"></i></label>
                                <input type="text" id="revision" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="valorComercial">Valor Comercial Bien Ofrecido</label>
                                <input type="text" id="valorComercial" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="minimoExigido">Mínimo Exigido <i class="fa-solid fa-circle-info btn-info-formula" data-info="minimoExigido"></i></label>
                                <input type="text" id="minimoExigido" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="suficiencia">Suficiencia Patrimonial <i class="fa-solid fa-circle-info btn-info-formula" data-info="suficiencia"></i></label>
                                <input type="text" id="suficiencia" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="aplicariaGarantia">¿Aplica Garantía Real? <i class="fa-solid fa-circle-info btn-info-formula" data-info="aplicariaGarantia"></i></label>
                                <input type="text" id="aplicariaGarantia" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body text-end">
                        <button type="button" id="btnGuardarInicial" class="btn btn-success shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Análisis
                        </button>
                    </div>
                </div>

            </div>

            <!-- TAB 2: CALCULADORA AUMENTO DE CUPO -->
            <div class="tab-pane fade" id="dvDos" role="tabpanel">

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-building me-1"></i> Información General</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label for="codigoAumento">Código SAP</label>
                                <input type="text" id="codigoAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="nitAumento">NIT</label>
                                <input type="text" id="nitAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="razonComercialAumento">Razón Comercial</label>
                                <input type="text" id="razonComercialAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="nombresAumento">Nombres</label>
                                <input type="text" id="nombresAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="organizacionAumento">Organización</label>
                                <input type="text" id="organizacionAumento" class="form-control form-control-sm shadow-sm" value="<?php echo (!empty($_SESSION["ses_NumOrg"])) ? $_SESSION["ses_NumOrg"] : ""; ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="fechaGuardadoAumento">Fecha de Guardado</label>
                                <input type="text" id="fechaGuardadoAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-user-tag me-1"></i> 1. Datos de Entrada</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="codigo">Código Cliente</label>
                                <div class="d-flex align-items-center gap-1">
                                    <select id="codigo" class="form-select form-select-sm shadow-sm"></select>
                                    <span class="d-none" id="spanBtn">
                                        <button class="btn btn-outline-primary btn-sm" title="Ver detalle de facturas" id="btnDetalle" type="button">
                                            <i class="fa-solid fa-list"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="regional">Regional</label>
                                <input type="text" id="regional" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoActual">Cupo Actual</label>
                                <input type="text" id="cupoActual" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="plazoPago2">Plazo Pago</label>
                                <input type="text" id="plazoPago2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cicloSin">Ciclos Completos Sin Mora <i class="fa-solid fa-circle-info btn-info-formula" data-info="cicloSin"></i></label>
                                <input type="text" id="cicloSin" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="moraProm">Mora Promedio en Ciclos Analizados <i class="fa-solid fa-circle-info btn-info-formula" data-info="moraProm"></i></label>
                                <input type="text" id="moraProm" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="scoreCifin">Score CIFIN Vigente</label>
                                <input type="text" id="scoreCifin" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="promedioUltimo">Promedio Mensual Compras Últimos 4 Meses <i class="fa-solid fa-circle-info btn-info-formula" data-info="promedioUltimo"></i></label>
                                <input type="text" id="promedioUltimo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="promedioPrevio">Promedio Mensual Compras 4 Meses Previos <i class="fa-solid fa-circle-info btn-info-formula" data-info="promedioPrevio"></i></label>
                                <input type="text" id="promedioPrevio" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="exposicionTeorica">Exposición Teórica por Plazo <i class="fa-solid fa-circle-info btn-info-formula" data-info="exposicionTeorica"></i></label>
                                <input type="text" id="exposicionTeorica" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="fechaAumento">Fecha Último Aumento de Cupo</label>
                                <input type="text" id="fechaAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="cupoObjetivo">Cupo Objetivo</label>
                                <input type="text" id="cupoObjetivo" class="form-control form-control-sm shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-list-check me-1"></i> 2. Condiciones Habilitantes</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="sinCartera">¿Sin Cartera Vencida &gt; 5 Días?</label>
                                <input type="text" id="sinCartera" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="sinMarcaje">¿Sin Marcajes Activos de Reducción de Cupo? <i class="fa-solid fa-circle-info btn-info-formula" data-info="sinMarcaje"></i></label>
                                <input type="text" id="sinMarcaje" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="sinAcuerdo">¿Ha Incumplido Acuerdos de Pago?</label>
                                <select id="sinAcuerdo" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="enVigilancia">¿Se Encuentra en Vigilancia?</label>
                                <select id="enVigilancia" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="sinAumento">¿Se le Ha Hecho Aumento de Cupo en los Últimos 3 Meses? <i class="fa-solid fa-circle-info btn-info-formula" data-info="sinAumento"></i></label>
                                <input type="text" id="sinAumento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-scale-balanced me-1"></i> 3. Capacidad Financiera</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="razonCorriente2">Razón Corriente</label>
                                <input type="text" id="razonCorriente2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="endeudamiento2">Endeudamiento(%)</label>
                                <input type="text" id="endeudamiento2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="capitalPositivo">¿Capital de Trabajo Positivo?</label>
                                <select id="capitalPositivo" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="utilidadPositiva">¿Utilidad Neta Positiva Último Ejercicio?</label>
                                <select id="utilidadPositiva" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-square-poll-vertical me-1"></i> 4. Resultados</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="cumpleHabilitantes">Cumple Habilitantes <i class="fa-solid fa-circle-info btn-info-formula" data-info="cumpleHabilitantes"></i></label>
                                <input type="text" id="cumpleHabilitantes" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorEstabi">Factor Estabilidad <i class="fa-solid fa-circle-info btn-info-formula" data-info="factorEstabi"></i></label>
                                <input type="text" id="factorEstabi" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorComport">Factor Comportamiento de Pago <i class="fa-solid fa-circle-info btn-info-formula" data-info="factorComport"></i></label>
                                <input type="text" id="factorComport" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorScore">Factor Score Externo <i class="fa-solid fa-circle-info btn-info-formula" data-info="factorScore"></i></label>
                                <input type="text" id="factorScore" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="indiceUtili">Índice de Utilización Ajustado por Plazo <i class="fa-solid fa-circle-info btn-info-formula" data-info="indiceUtili"></i></label>
                                <input type="text" id="indiceUtili" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorUtili">Factor Utilización <i class="fa-solid fa-circle-info btn-info-formula" data-info="factorUtili"></i></label>
                                <input type="text" id="factorUtili" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="tasaCreci">Tasa de Crecimiento <i class="fa-solid fa-circle-info btn-info-formula" data-info="tasaCreci"></i></label>
                                <input type="text" id="tasaCreci" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorCreci">Factor Crecimiento <i class="fa-solid fa-circle-info btn-info-formula" data-info="factorCreci"></i></label>
                                <input type="text" id="factorCreci" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="requiereEva">¿Requiere Evaluación Financiera? <i class="fa-solid fa-circle-info btn-info-formula" data-info="requiereEva"></i></label>
                                <input type="text" id="requiereEva" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="numeroCriterios">N° Criterios Financieros Cumplidos <i class="fa-solid fa-circle-info btn-info-formula" data-info="numeroCriterios"></i></label>
                                <input type="text" id="numeroCriterios" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="factorFinan">Factor Financiero <i class="fa-solid fa-circle-info btn-info-formula" data-info="factorFinan"></i></label>
                                <input type="text" id="factorFinan" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="aumentoBase">Aumento Base <i class="fa-solid fa-circle-info btn-info-formula" data-info="aumentoBase"></i></label>
                                <input type="text" id="aumentoBase" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="aumentoSin">Aumento Sin Factor Financiero <i class="fa-solid fa-circle-info btn-info-formula" data-info="aumentoSin"></i></label>
                                <input type="text" id="aumentoSin" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="aumentoFinal">Aumento Ajustado Final <i class="fa-solid fa-circle-info btn-info-formula" data-info="aumentoFinal"></i></label>
                                <input type="text" id="aumentoFinal" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="topeTecnico">Tope Técnico <i class="fa-solid fa-circle-info btn-info-formula" data-info="topeTecnico"></i></label>
                                <input type="text" id="topeTecnico" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="aumentoSugerido">Aumento Final Sugerido <i class="fa-solid fa-circle-info btn-info-formula" data-info="aumentoSugerido"></i></label>
                                <input type="text" id="aumentoSugerido" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="nuevoCupo">Nuevo Cupo Sugerido <i class="fa-solid fa-circle-info btn-info-formula" data-info="nuevoCupo"></i></label>
                                <input type="text" id="nuevoCupo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="semaforo">Semáforo Elegibilidad <i class="fa-solid fa-circle-info btn-info-formula" data-info="semaforo"></i></label>
                                <input type="text" id="semaforo" class="form-control form-control-sm shadow-sm" disabled>
                                <p class="text-muted m-0" id="textSmall" style="font-size: x-small;"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-shield-halved me-1"></i> 5. Garantías</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="tipoCliente2">Tipo Cliente</label>
                                <select id="tipoCliente2" class="form-select form-select-sm shadow-sm">
                                    <option value="">--Seleccione--</option>
                                    <option value="1">PERSONA NATURAL</option>
                                    <option value="2">SAS</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="rangoCupo2">Rango de Cupo <i class="fa-solid fa-circle-info btn-info-formula" data-info="rangoCupo2"></i></label>
                                <input type="text" id="rangoCupo2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="codeudor2">Codeudor Requerido <i class="fa-solid fa-circle-info btn-info-formula" data-info="codeudor2"></i></label>
                                <input type="text" id="codeudor2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="avalista2">Avalista con Bien Raíz <i class="fa-solid fa-circle-info btn-info-formula" data-info="avalista2"></i></label>
                                <input type="text" id="avalista2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="estadoFinanciero2">Estados Financieros <i class="fa-solid fa-circle-info btn-info-formula" data-info="estadoFinanciero2"></i></label>
                                <input type="text" id="estadoFinanciero2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="hipoteca2">Hipoteca Requerida <i class="fa-solid fa-circle-info btn-info-formula" data-info="hipoteca2"></i></label>
                                <input type="text" id="hipoteca2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="revision2">Revisión Jurídica <i class="fa-solid fa-circle-info btn-info-formula" data-info="revision2"></i></label>
                                <input type="text" id="revision2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="valorComercial2">Valor Comercial Bien Ofrecido</label>
                                <input type="text" id="valorComercial2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="minimoExigido2">Mínimo Exigido <i class="fa-solid fa-circle-info btn-info-formula" data-info="minimoExigido2"></i></label>
                                <input type="text" id="minimoExigido2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="suficiencia2">Suficiencia Patrimonial <i class="fa-solid fa-circle-info btn-info-formula" data-info="suficiencia2"></i></label>
                                <input type="text" id="suficiencia2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="aplicaGaran">¿Aplica Garantía Real? <i class="fa-solid fa-circle-info btn-info-formula" data-info="aplicaGaran"></i></label>
                                <input type="text" id="aplicaGaran" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body text-end">
                        <button type="button" id="btnGuardarAumento" class="btn btn-success shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Análisis
                        </button>
                    </div>
                </div>

            </div>

            <!-- TAB 3: ANÁLISIS FINANCIERO -->
            <div class="tab-pane fade" id="dvTres" role="tabpanel">

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-file-invoice-dollar me-1"></i> 1. Análisis Financiero</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="activoCorriente2">Activo Corriente</label>
                                <input type="text" id="activoCorriente2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="activoTotal2">Activo Total</label>
                                <input type="text" id="activoTotal2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="inventario">Inventario</label>
                                <input type="text" id="inventario" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="pasivoCorriente2">Pasivo Corriente</label>
                                <input type="text" id="pasivoCorriente2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="pasivoTotal2">Pasivo Total</label>
                                <input type="text" id="pasivoTotal2" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="pasivoNoCorriente">Pasivo No Corriente</label>
                                <input type="text" id="pasivoNoCorriente" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="patrimonio">Patrimonio Neto</label>
                                <input type="text" id="patrimonio" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="utilidades">Utilidades del Ejercicio</label>
                                <input type="text" id="utilidades" class="form-control form-control-sm shadow-sm">
                            </div>
                            <div class="col-md-4">
                                <label for="ventasNetas2">Ventas Netas</label>
                                <input type="text" id="ventasNetas2" class="form-control form-control-sm shadow-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-droplet me-1"></i> 2. Indicadores de Liquidez</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="capitalTrabajo2">Capital de Trabajo</label>
                                <input type="text" id="capitalTrabajo2" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="razonCorriente">Razón Corriente</label>
                                <input type="text" id="razonCorriente" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="pruebaAcida">Prueba Ácida</label>
                                <input type="text" id="pruebaAcida" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-scale-unbalanced me-1"></i> 3. Indicadores de Endeudamiento</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="endeudamientoTotal">Endeudamiento Total</label>
                                <input type="text" id="endeudamientoTotal" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="endeudamientoCorto">Endeudamiento a Corto Plazo</label>
                                <input type="text" id="endeudamientoCorto" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="endeudamientoLargo">Endeudamiento a Largo Plazo</label>
                                <input type="text" id="endeudamientoLargo" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="apalancamiento">Apalancamiento Total</label>
                                <input type="text" id="apalancamiento" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-info-subtle fw-bold"><i class="fa-solid fa-chart-pie me-1"></i> 4. Indicadores de Rentabilidad</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="margenUtilidad">Margen de Utilidad Bruta</label>
                                <input type="text" id="margenUtilidad" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="roa">ROA</label>
                                <input type="text" id="roa" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="roe">ROE</label>
                                <input type="text" id="roe" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                            <div class="col-md-4">
                                <label for="margenNeto">Margen Neto</label>
                                <input type="text" id="margenNeto" class="form-control form-control-sm shadow-sm" disabled>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- LOADING DEL MÓDULO -->
    <div id="loaderCalcu" style="display: none;"></div>

    <!-- MODAL DETALLE DE FACTURAS Y CICLOS -->
    <div class="modal fade" id="modalDetalles" tabindex="-1" aria-labelledby="modalDetallesLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="min-width: 95%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 text-green" id="modalDetallesLabel">
                        <i class="fa-solid fa-file-invoice me-1"></i> Detalle de Facturas y Ciclos
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5 class="text-green"><i class="fa-solid fa-rotate me-1"></i> Ciclos Analizados</h5>
                    <div class="mb-5" id="contenedorCiclos"></div>
                    <h5 class="text-green"><i class="fa-solid fa-file-lines me-1"></i> Detalle de Facturas</h5>
                    <div id="contenedorDetalle"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../resources/plugins/jquery/jquery.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script type="text/javascript" src="../lib/js/funciones.js"></script>
    <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
    <script type="text/javascript" src="../controllers/CalculadoraCredito.js?<?php echo (rand()); ?>"></script>
</body>

</html>
