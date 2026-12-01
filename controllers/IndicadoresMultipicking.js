/**
 * Controlador para los indicadores de Multipicking
 */

// Variables globales para almacenar los totales de separacion
var globalTotalOts_separacion = 0;
var globalTotalHoras_separacion = 0;
var globalTotalMinutos_separacion = 0;
var globalTotalSku_separacion = 0;
var globalTotalUnidades_separacion = 0;
var globalTotalProdOt_separacion = 0;
var globalTotalProdSku_separacion = 0;
var globalTotalTiempoMinutosPorOt_separacion = 0;
var productividad_separacion_sku_minutos = 0;
var productividad_separacion_unidades_minutos = 0;

// Variables globales para bonificación de consolidación
var globalTotalesPorSeparador_separacion = [];
var globalMejorTotal_separacion = 0;

// Variables globales para indicador de consolidación
var globalTotalOts_consolidacion = 0;
var globalTotalCanastas_consolidacion = 0;
var globalTotalHoras_consolidacion = 0;
var globalTotalMinutos_consolidacion = 0;
var globalTotalSku_consolidacion = 0;
var globalTotalUnidades_consolidacion = 0;
var globalSumaCanastasPorOt_consolidacion = 0;
var globalMejorProductividadCanasta_consolidacion = 0;

// Variables globales para indicador de empaque
var globalTotalOts_empaque = 0;
var globalTotalHoras_empaque = 0;
var globalTotalMinutos_empaque = 0;
var globalTotalSku_empaque = 0;
var globalTotalUnidades_empaque = 0;
var globalTotalProdOt_empaque = 0;
var globalTotalProdSku_empaque = 0;
var globalTotalProdUnd_empaque = 0;

// Variables globales para bolsas de bonificación
var bonificacionMaximaSeparacion = 390258;
var bonificacionMaximaConsolidacion = 292693;
var bonificacionMaximaEmpaque = 260171;

// Variable para controlar si hay un informe en proceso
var informeEnProceso = false;

/**
 * Función para activar/desactivar los botones durante un proceso
 * @param {boolean} estado - true para bloquear botones, false para habilitarlos
 */
function toggleBotones(estado) {
    informeEnProceso = estado;
    $("button").prop('disabled', estado);
}

$(document).ready(function() {
    // Inicializar los eventos para actualizar las variables globales de bonificación
    $("#bonificacionSeparacion").on("change", function() {
        bonificacionMaximaSeparacion = parseInt($(this).val()) || 390258;
        console.log("Bonificación máxima de separación actualizada:", bonificacionMaximaSeparacion);
    });
    
    $("#bonificacionConsolidacion").on("change", function() {
        bonificacionMaximaConsolidacion = parseInt($(this).val()) || 292693;
        console.log("Bonificación máxima de consolidación actualizada:", bonificacionMaximaConsolidacion);
    });
    
    $("#bonificacionEmpaque").on("change", function() {
        bonificacionMaximaEmpaque = parseInt($(this).val()) || 260171;
        console.log("Bonificación máxima de empaque actualizada:", bonificacionMaximaEmpaque);
    });
    
    // Event listeners para los botones de tiempo en cola
    $("#btnTiempoColaSeparacion").on("click", function() {
        tiempo_cola_separacion();
    });
    
    $("#btnTiempoColaConsolidacion").on("click", function() {
        tiempo_cola_consolidacion();
    });
    
    $("#btnTiempoColaEmpaque").on("click", function() {
        tiempo_cola_empaque();
    });
    
    // Inicializar datepickers
    $("#fhIni").datepicker({
        dateFormat: 'yy-mm-dd',
        maxDate: '+0d',
        showButtonPanel: true,
        currentText: "Hoy",
        closeText: "Cerrar"
    });
    
    $("#fhFin").datepicker({
        dateFormat: 'yy-mm-dd',
        maxDate: '+0d',
        showButtonPanel: true,
        currentText: "Hoy",
        closeText: "Cerrar"
    });
    
    // Establecer las fechas por defecto (día actual)
    let today = new Date();
    let formattedDate = today.getFullYear() + '-' + 
                        ('0' + (today.getMonth() + 1)).slice(-2) + '-' + 
                        ('0' + today.getDate()).slice(-2);
    
    $("#fhIni").val(formattedDate);
    $("#fhFin").val(formattedDate);
    
    // Eventos para los botones de indicadores
    $("#btn_indicador_separacion").on("click", function() {
        Indicador_separacion();
    });
    
    $("#btn_indicador_consolidacion").on("click", function() {
        Indicador_consolidacion();
    });
    
    $("#btnLiquidar").click(function () {
        LiquidarOT();
    });
    
    // Nueva función para cargar la productividad por subprocesos
    $("#btnProductividadSubproceso").click(function() {
        productividad_subproceso();
    });
    
    // Manejador para el botón de productividad por proceso
    $("#btnProductividadProceso").click(function() {
        Indicador_productividad();
    });
});

/**
 * Muestra indicadores de productividad por proceso
 */
function Indicador_productividad() {
    // Validar que se hayan seleccionado fechas
    if($("#fhIni").val() === "" || $("#fhFin").val() === "") {
        alert("Por favor, seleccione un rango de fechas");
        return;
    }
    
    // Obtener datos ya cargados previamente o alertar al usuario que necesita ejecutar los procesos primero
    let haySeparacion = globalTotalOts_separacion > 0;
    let hayConsolidacion = globalTotalOts_consolidacion > 0;
    let hayEmpaque = globalTotalOts_empaque > 0;
    
    if (!haySeparacion && !hayConsolidacion && !hayEmpaque) {
        alert("No hay datos disponibles. Por favor, ejecute primero los procesos de separación, consolidación y empaque.");
        return;
    }
    
    // Crear tabla de productividad por proceso usando las variables globales
    const tableHtml = `
        <h3 class="text-center mb-3">PRODUCTIVIDAD POR PROCESO</h3>
        <table id="tblProductividadProceso" class="table table-striped table-bordered nowrap" style="width:100%">
            <thead>
                <tr class="text-center bg-dark text-white">
                    <th>PROCESO</th>
                    <th>OTs</th>
                    <th>SKUs</th>
                    <th>UNIDADES</th>
                    <th>CANASTAS</th>
                    <th>HORAS</th>
                    <th>OTs/HORA</th>
                    <th>SKUs/HORA</th>
                    <th>UNDs/HORA</th>
                </tr>
            </thead>
            <tbody>
                ${haySeparacion ? `
                <tr>
                    <td><strong>SEPARACIÓN</strong></td>
                    <td>${globalTotalOts_separacion}</td>
                    <td>${globalTotalSku_separacion}</td>
                    <td>${globalTotalUnidades_separacion}</td>
                    <td>N/A</td>
                    <td>${globalTotalHoras_separacion.toFixed(2)}</td>
                    <td>${globalTotalProdOt_separacion.toFixed(2)}</td>
                    <td>${globalTotalProdSku_separacion.toFixed(2)}</td>
                    <td>${(globalTotalUnidades_separacion / globalTotalHoras_separacion).toFixed(2)}</td>
                </tr>` : ''}
                ${hayConsolidacion ? `
                <tr>
                    <td><strong>CONSOLIDACIÓN</strong></td>
                    <td>${globalTotalOts_consolidacion}</td>
                    <td>${globalTotalSku_consolidacion}</td>
                    <td>${globalTotalUnidades_consolidacion}</td>
                    <td>${globalTotalCanastas_consolidacion}</td>
                    <td>${globalTotalHoras_consolidacion.toFixed(2)}</td>
                    <td>${(globalTotalOts_consolidacion / globalTotalHoras_consolidacion).toFixed(2)}</td>
                    <td>${(globalTotalSku_consolidacion / globalTotalHoras_consolidacion).toFixed(2)}</td>
                    <td>${(globalTotalUnidades_consolidacion / globalTotalHoras_consolidacion).toFixed(2)}</td>
                </tr>` : ''}
                ${hayEmpaque ? `
                <tr>
                    <td><strong>EMPAQUE</strong></td>
                    <td>${globalTotalOts_empaque}</td>
                    <td>${globalTotalSku_empaque}</td>
                    <td>${globalTotalUnidades_empaque}</td>
                    <td>N/A</td>
                    <td>${globalTotalHoras_empaque.toFixed(2)}</td>
                    <td>${globalTotalProdOt_empaque.toFixed(2)}</td>
                    <td>${globalTotalProdSku_empaque.toFixed(2)}</td>
                    <td>${globalTotalProdUnd_empaque.toFixed(2)}</td>
                </tr>` : ''}
            </tbody>
        </table>
    `;
    
    // Mostrar la tabla
    $("#tabla_productividad_subproceso").html(tableHtml);
    
    // Inicializar DataTable
    $("#tblProductividadProceso").DataTable({
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
        },
        searching: false,
        paging: false,
        info: false
    });
}

/**
 * Calcula y muestra la productividad por subproceso (Separación, Consolidación y Empaque)
 */
function productividad_subproceso() {
    // Validar que se hayan seleccionado fechas
    if($("#fhIni").val() === "" || $("#fhFin").val() === "") {
        alert("Por favor, seleccione un rango de fechas");
        return;
    }
    
    // Mostrar mensaje de carga
    $("#tabla_productividad_subproceso").html('<div class="alert alert-info">Cargando datos...</div>');
    
    // Obtener valores de los filtros
    let fechai = $("#fhIni").val();
    let fechaf = $("#fhFin").val();
    let almacen = $("#Almacen").val(); // Corregido - A mayúscula
    
    // Realizar la petición AJAX para obtener los datos
    $.ajax({
        url: "../models/IndicadoresMultipicking.php",
        type: "POST",
        data: {
            op: "productividad_subproceso", // Corregido de 'proceso' a 'op'
            almacen: almacen,
            fhIni: fechai,  // Corregido de 'fechai' a 'fhIni' para coincidir con el PHP
            fhFin: fechaf   // Corregido de 'fechaf' a 'fhFin' para coincidir con el PHP
        },
        dataType: "json",
        success: function(data) {
            // Verificar si hay datos
            if (!data || data.length === 0) {
                $("#tabla_productividad_subproceso").html('<div class="alert alert-warning">No se encontraron datos para el período seleccionado.</div>');
                return;
            }
            
            // Extraer los datos recibidos
            const totalOts = parseInt(data[0].TOTAL_OTS) || 0;
            const otSeparadas = parseInt(data[0].OT_SEPARADAS) || 0;
            const otConsolidadas = parseInt(data[0].OT_CONSOLIDADAS) || 0;
            const otEmpacadas = parseInt(data[0].OT_EMPACADAS) || 0;
            
            // Calcular los porcentajes de productividad
            const prodSeparacion = totalOts > 0 ? (otSeparadas / totalOts) * 100 : 0;
            const prodConsolidacion = totalOts > 0 ? (otConsolidadas / totalOts) * 100 : 0;
            const prodEmpaque = totalOts > 0 ? (otEmpacadas / totalOts) * 100 : 0;
            
            // Construir HTML de la tabla de productividad
            const tableHtml = `
            <h3 class="text-center mb-3">PRODUCTIVIDAD POR SUBPROCESO</h3>
            <table id="tblProductividadSubproceso" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="text-center" style="background-color:#8064A2; color:white;">
                        <th>INDICADOR</th>
                        <th>CÁLCULO</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background-color:#E6CCEB;">
                        <td>PRODUCTIVIDAD SEPARACIÓN</td>
                        <td class="text-center">${prodSeparacion.toFixed(2)}%</td>
                        <td>Mide el número de pedidos SEPARADOS respecto al número total de pedidos pendiente por SEPARAR</td>
                    </tr>
                    <tr style="background-color:#E6CCEB;">
                        <td>PRODUCTIVIDAD CONSOLIDACIÓN</td>
                        <td class="text-center">${prodConsolidacion.toFixed(2)}%</td>
                        <td>Mide el número de pedidos CONSOLIDADOS respecto al número total de pedidos pendiente por CONSOLIDAR</td>
                    </tr>
                    <tr style="background-color:#E6CCEB;">
                        <td>PRODUCTIVIDAD EMPAQUE</td>
                        <td class="text-center">${prodEmpaque.toFixed(2)}%</td>
                        <td>Mide el número de pedidos EMPACADOS respecto al número total de pedidos pendiente por EMPACAR</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Resumen de OTs</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Total OTs:</strong> ${totalOts}</p>
                            <p><strong>OTs Separadas:</strong> ${otSeparadas}</p>
                            <p><strong>OTs Consolidadas:</strong> ${otConsolidadas}</p>
                            <p><strong>OTs Empacadas:</strong> ${otEmpacadas}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h4 class="mb-0">OTs pendientes</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Pendientes de Separación:</strong> ${parseInt(data[0].OT_PENDIENTES_SEPARACION) || 0}</p>
                            <p><strong>Pendientes de Consolidación:</strong> ${parseInt(data[0].OT_PENDIENTES_CONSOLIDACION) || 0}</p>
                            <p><strong>Pendientes de Empaque:</strong> ${parseInt(data[0].OT_PENDIENTES_EMPAQUE) || 0}</p>
                        </div>
                    </div>
                </div>
            </div>
            `;
            
            // Insertar la tabla en el DOM
            $("#tabla_productividad_subproceso").html(tableHtml);
            
            // Inicializar DataTable
            $("#tblProductividadSubproceso").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                searching: false,
                paging: false,
                info: false
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al cargar los datos:", error);
            $("#tabla_productividad_subproceso").html('<div class="alert alert-danger">Error al cargar los datos. Por favor, intente de nuevo.</div>');
        }
    });
}

/**
 * Función para obtener los indicadores de separación
 * Llama al modelo Indicador_separacion_nuevo y crea una tabla con datatables
 */
/**
 * Crea la tabla de bonificación de consolidación
 * @param {Array} data - Datos de los separadores
 * @param {number} totalSku - Total de SKUs
 * @param {number} totalUnidades - Total de unidades
 * @returns {string} HTML de la tabla de bonificación
 */
function crearTablaBonificacion(data, totalSku, totalUnidades) {
    // Crear la estructura de la tabla de bonificación
    let tablaBonificacionHtml = `
    <h3 class="text-center mb-3">BONIFICACIÓN DE SEPARACIÓN - BOLSA: $<span id="valorBolsaSeparacion">${bonificacionMaximaSeparacion.toLocaleString()}</span></h3>
    <table id="tblBonificacionSeparacion" class="table table-striped table-bordered nowrap" style="width:100%">
        <thead>
            <tr>
                <th>BONIFICACIÓN</th>
                <th>60%</th>
                <th>40%</th>
                <th>100%</th>
                <th>PARTICIPACIÓN / EL MEJOR</th>
                <th>VALOR A LIQUIDAR</th>
            </tr>
            <tr>
                <th>PPH POR SEPARADOR</th>
                <th>SKU</th>
                <th>CANTIDAD</th>
                <th>TOTAL</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>`;
    
    // Variables para almacenar el mejor total
    let mejorTotal = 0;
    let totalesPorSeparador = [];
    
    // Primera pasada para calcular totales y encontrar el mejor
    data.forEach(function(row) {
        let skuCount = parseInt(row.SKU) || 0;
        let unidades = parseInt(row.UND) || 0;
        
        let porcentajeSku = calcularPorcentajeSku(skuCount, totalSku);
        let porcentajeCantidad = calcularPorcentajeCantidad(unidades, totalUnidades);
        let total = porcentajeSku + porcentajeCantidad;
        
        totalesPorSeparador.push({
            usuario: row.USUARIO || '',
            porcentajeSku: porcentajeSku,
            porcentajeCantidad: porcentajeCantidad,
            total: total
        });
        
        // Actualizar el mejor total
        if (total > mejorTotal) {
            mejorTotal = total;
        }
    });
    
    // Segunda pasada para construir las filas de la tabla con el porcentaje respecto al mejor
    totalesPorSeparador.forEach(function(sep) {
        let participacion = calcularParticipacionMejorTotal(sep.total, mejorTotal);
        
        // Determinar la clase CSS según el porcentaje (rojo < 50%, amarillo < 80%, verde >= 80%)
        let participacionNumeric = parseFloat(participacion);
        let colorClass = '';
        if (participacionNumeric < 50) {
            colorClass = 'table-danger';
        } else if (participacionNumeric < 80) {
            colorClass = 'table-warning';
        } else {
            colorClass = 'table-success';
        }
        
        tablaBonificacionHtml += `
        <tr>
            <td>${sep.usuario}</td>
            <td>${sep.porcentajeSku.toFixed(2)}%</td>
            <td>${sep.porcentajeCantidad.toFixed(2)}%</td>
            <td>${sep.total.toFixed(2)}%</td>
            <td class="${colorClass}">${participacion}</td>
            <td class="text-right">$${(parseFloat(participacion.replace('%', '')) / 100 * bonificacionMaximaSeparacion).toLocaleString(undefined, {maximumFractionDigits: 0})}</td>
        </tr>`;
    });
    
    // Cierre de la tabla
    tablaBonificacionHtml += `
        </tbody>
    </table>
    `;
    
    // Almacenar los valores en variables globales para uso posterior
    globalTotalesPorSeparador_separacion = totalesPorSeparador;
    globalMejorTotal_separacion = mejorTotal;
    
    return tablaBonificacionHtml;
}

function Indicador_separacion() {
    // Mostrar spinner o mensaje de carga
    $("#tabla_medicion_separacion").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
    
    // Obtener los valores de los filtros
    let fechaInicio = $("#fhIni").val();
    let fechaFin = $("#fhFin").val();
    let almacen = $("#Almacen").val();
    
    // Validar que las fechas estén seleccionadas
    if (!fechaInicio || !fechaFin) {
        alert("Por favor, seleccione las fechas de inicio y fin");
        return;
    }
    
    // Actualizar valor de bonificación máxima desde el campo
    bonificacionMaximaSeparacion = parseInt($("#bonificacionSeparacion").val()) || 390258;
    
    // Llamar al modelo para obtener los datos
    $.ajax({
        url: "../models/IndicadoresMultipicking.php",
        type: "POST",
        data: {
            op: "Indicador_separacion_nuevo",
            fhIni: fechaInicio,
            fhFin: fechaFin,
            almacen: almacen
        },
        dataType: "json",
        success: function(data) {
            // Mostrar datos en la consola para depuración
            console.log("Datos recibidos del modelo:", JSON.stringify(data, null, 2));
            
            if (!data || data.length === 0) {
                $("#tabla_medicion_separacion").html('<div class="alert alert-warning">No se encontraron datos para el período seleccionado.</div>');
                return;
            }
            
            // Construcción de la tabla con título
            let tableHtml = `
            <h3 class="text-center mb-3">INDICADOR SEPARACIÓN</h3>
            <table id="tblIndicadorSeparacion" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>SEPAR</th>
                        <th>OTS</th>
                        <th>HRS</th>
                        <th>MIN</th>
                        <th>SKU</th>
                        <th>UND</th>
                        <th>% PROC</th>
                        <th>PROD OT</th>
                        <th>PROD SKU</th>
                        <th>PROD UND</th>
                        <th>MIN/OT</th>
                        <th>% MEJOR</th>
                    </tr>
                </thead>
                <tbody>
            `;
            
            // Almacenar el mejor valor de productividad por SKU para los cálculos
            let mejorProductividadSku = 0;
            let totalOts = 0;
            let totalHoras = 0;
            let totalUnidades = 0;
            let totalSku = 0;
            
            // Primera pasada para calcular totales y encontrar la mejor productividad por SKU
            data.forEach(function(row) {
                totalOts += parseInt(row.NUM_OTS) || 0;
                totalHoras += parseFloat(row.HORAS_PICKING) || 0;
                totalUnidades += parseInt(row.UND) || 0;
                totalSku += parseInt(row.SKU) || 0;
                
                // Cálculo de productividad por SKU
                let horasPicking = parseFloat(row.HORAS_PICKING) || 0;
                let unidades = parseInt(row.UND) || 0;
                let skuCount = parseInt(row.SKU) || 0;
                let prodSku = calcularProductividadPorSku(skuCount, horasPicking);
                
                // Actualizar la mejor productividad por SKU si corresponde
                if (prodSku > mejorProductividadSku) {
                    mejorProductividadSku = prodSku;
                }
            });
            
            // Segunda pasada para construir las filas de la tabla
            data.forEach(function(row) {
                // Asegurar que todos los valores numéricos son válidos, si no, usar 0
                let numOts = parseInt(row.NUM_OTS) || 0;
                let horasPicking = parseFloat(row.HORAS_PICKING) || 0;
                let unidades = parseInt(row.UND) || 0;
                let skuCount = parseInt(row.SKU) || 0;
                
                // Depuración: Mostrar valores para cada fila antes de los cálculos
                console.log('Fila datos brutos:', {
                    usuario: row.USUARIO,
                    numOts_original: row.NUM_OTS,
                    numOts_parsed: numOts,
                    horasPicking_original: row.HORAS_PICKING,
                    horasPicking_parsed: horasPicking,
                    unidades_original: row.UND,
                    unidades_parsed: unidades,
                    sku_original: row.SKU,
                    sku_parsed: skuCount
                });
                
                // Cálculos según las fórmulas requeridas
                let tiempoMinutos = calcularTiempoMinutos(horasPicking);
                let pedProcesados = calcularPedidosProcesados(numOts, totalOts);
                let prodOt = calcularProductividadPorOt(numOts, horasPicking);
                let prodSku = calcularProductividadPorSku(skuCount, horasPicking);
                let prodUnd = calcularProductividadPorUnidades(unidades, horasPicking);
                let tmpMinutos = calcularTiempoMinutosPorOt(horasPicking, numOts);
                let participacionMejorSku = calcularParticipacionMejorSku(prodSku, mejorProductividadSku);
                
                // Depuración: Mostrar los resultados de los cálculos
                console.log('Cálculos para usuario ' + row.USUARIO + ':', {
                    tiempoMinutos,
                    pedProcesados,
                    prodOt,
                    prodSku,
                    prodUnd,
                    tmpMinutos,
                    participacionMejorSku,
                    mejorProductividadSku
                });
                
                // Agregar la fila a la tabla
                tableHtml += `
                <tr>
                    <td>${row.USUARIO || ''}</td>
                    <td>${numOts}</td>
                    <td>${horasPicking.toFixed(2)}</td>
                    <td>${tiempoMinutos.toFixed(2)}</td>
                    <td>${skuCount}</td>
                    <td>${unidades}</td>
                    <td>${pedProcesados}</td>
                    <td>${prodOt.toFixed(2)}</td>
                    <td>${prodSku.toFixed(2)}</td>
                    <td>${prodUnd.toFixed(2)}</td>
                    <td>${tmpMinutos.toFixed(2)}</td>
                    <td>${participacionMejorSku}</td>
                </tr>
                `;
            });
            
            // Calcular totales finales
            let totalMinutos = calcularTiempoMinutos(totalHoras);
            let totalProdOt = calcularProductividadPorOt(totalOts, totalHoras);
            let totalProdSku = calcularProductividadPorSku(totalSku, totalHoras);
            let totalProdUnd = calcularProductividadPorUnidades(totalUnidades, totalHoras);
            let totalTiempoMinutosPorOt = calcularTiempoMinutosPorOt(totalHoras, totalOts);
            
            // Actualizar variables globales para uso en otras funciones
            globalTotalOts_separacion = totalOts;
            globalTotalHoras_separacion = totalHoras;
            globalTotalMinutos_separacion = totalMinutos;
            globalTotalSku_separacion = totalSku;
            globalTotalUnidades_separacion = totalUnidades;
            globalTotalProdOt_separacion = totalProdOt;
            globalTotalProdSku_separacion = totalProdSku;
            globalTotalProdUnd_separacion = totalProdUnd;
            globalTotalTiempoMinutosPorOt_separacion = totalTiempoMinutosPorOt;
            
            // Calcular los promedios de productividad para usar en la fórmula de tiempo en cola
            // Estos valores serán SKUs/minuto y unidades/minuto
            globalPromedioTotalProdSku_separacion = globalTotalSku_separacion / globalTotalMinutos_separacion;
            globalPromedioTotalProdUnd_separacion = globalTotalUnidades_separacion / globalTotalMinutos_separacion;
            
            // Actualizar la productividad_separacion_sku_minutos basada en globalTotalProdSku_separacion (convertir SKUs por hora a SKUs por minuto)
            productividad_separacion_sku_minutos = globalTotalProdSku_separacion / 60;
            
            // Actualizar la productividad_separacion_unidades_minutos basada en globalTotalProdUnd_separacion (convertir unidades por hora a unidades por minuto)
            productividad_separacion_unidades_minutos = globalTotalProdUnd_separacion / 60;
            
            // Para depuración: mostrar los valores globales
            console.log("Variables globales de separacion actualizadas:", {
                globalTotalOts_separacion,
                globalTotalHoras_separacion,
                globalTotalMinutos_separacion,
                globalTotalSku_separacion,
                globalTotalUnidades_separacion,
                globalTotalProdOt_separacion,
                globalTotalProdSku_separacion,
                globalTotalProdUnd_separacion,
                globalTotalTiempoMinutosPorOt_separacion,
                globalPromedioTotalProdSku_separacion,
                globalPromedioTotalProdUnd_separacion,
                productividad_separacion_sku_minutos,
                productividad_separacion_unidades_minutos
            });
            
            // Agregar fila de totales
            tableHtml += `
                </tbody>
                <tfoot>
                    <tr class="table-primary font-weight-bold">
                        <td><strong>TOTAL</strong></td>
                        <td><strong>${totalOts}</strong></td>
                        <td><strong>${totalHoras.toFixed(2)}</strong></td>
                        <td><strong>${totalMinutos.toFixed(2)}</strong></td>
                        <td><strong>${totalSku}</strong></td>
                        <td><strong>${totalUnidades}</strong></td>
                        <td><strong>100%</strong></td>
                        <td><strong>${totalProdOt.toFixed(2)}</strong></td>
                        <td><strong>${totalProdSku.toFixed(2)}</strong></td>
                        <td><strong>${totalProdUnd.toFixed(2)}</strong></td>
                        <td><strong>${totalTiempoMinutosPorOt.toFixed(2)}</strong></td>
                        <td><strong>-</strong></td>
                    </tr>
                </tfoot>
            </table>
            `;
            
            // Crear la tabla de bonificación de consolidación
            let tablaBonificacionHtml = crearTablaBonificacion(data, totalSku, totalUnidades);
            
            // Crear tabla adicional para las ponderaciones
            let tablaPonderacionesHtml = `
            <br><br>
            <h3 class="text-center mb-3">PONDERACIONES SKU Y CANTIDAD</h3>
            <table id="tblPonderaciones" class="table table-striped table-bordered nowrap" style="width:100%; max-width: 600px; margin: 0 auto;">
                <thead>
                    <tr class="table-primary">
                        <th></th>
                        <th>VALOR</th>
                        <th>PONDERACIÓN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>SKU</strong></td>
                        <td>${totalSku}</td>
                        <td>60%</td>
                    </tr>
                    <tr>
                        <td><strong>CANTIDAD</strong></td>
                        <td>${totalUnidades}</td>
                        <td>40%</td>
                    </tr>
                </tbody>
            </table>`;
            
            // Insertar las tres tablas en el DOM
            $("#tabla_medicion_separacion").html(tableHtml + "<br><br>" + tablaBonificacionHtml + tablaPonderacionesHtml);
            
            // Inicializar DataTable para la primera tabla
            $("#tblIndicadorSeparacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
            
            // Inicializar DataTable para la segunda tabla
            $("#tblBonificacionSeparacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                order: [[4, 'desc']]  // Ordenar por la quinta columna (índice 4) de mayor a menor
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al cargar los datos:", error);
            $("#tabla_medicion_separacion").html('<div class="alert alert-danger">Error al cargar los datos. Por favor, intente de nuevo.</div>');
        }
    });
}

/**
 * Función para obtener los indicadores de consolidación
 * Llama al modelo Indicador_consolidacion_nuevo y crea una tabla con datatables
 */
function Indicador_consolidacion() {
    // Mostrar spinner o mensaje de carga
    $("#tabla_medicion_consolidacion").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
    
    // Obtener los valores de los filtros
    let fechaInicio = $("#fhIni").val();
    let fechaFin = $("#fhFin").val();
    let almacen = $("#Almacen").val();
    
    // Validar que las fechas estén seleccionadas
    if (!fechaInicio || !fechaFin) {
        alert("Por favor, seleccione las fechas de inicio y fin");
        return;
    }
    
    // Actualizar valor de bonificación máxima desde el campo
    bonificacionMaximaConsolidacion = parseInt($("#bonificacionConsolidacion").val()) || 292693;
    
    // Llamar al modelo para obtener los datos
    $.ajax({
        url: "../models/IndicadoresMultipicking.php",
        type: "POST",
        data: {
            op: "Indicador_consolidacion_nuevo",
            fhIni: fechaInicio,
            fhFin: fechaFin,
            almacen: almacen
        },
        dataType: "json",
        success: function(data) {
            console.log("Datos recibidos del modelo (Consolidación):", JSON.stringify(data, null, 2));
            
            if (!data || data.length === 0) {
                $("#tabla_medicion_consolidacion").html('<div class="alert alert-warning">No se encontraron datos para el período seleccionado.</div>');
                return;
            }
            
            // Variables para almacenar los totales
            let totalOts = 0;
            let totalCanastas = 0;
            let totalHoras = 0;
            let totalMinutos = 0;
            let totalSku = 0;
            let totalUnidades = 0;
            let totalCanastasPorOt = 0;
            let mejorProductividadCanasta = 0;
            
            // Primera pasada: calcular totales y valores intermedios para cada fila
            const rowsWithCalculations = data.map(row => {
                // Parsear valores y manejar valores nulos
                const canastas = parseInt(row.NUMERO_CANASTAS) || 0;
                const ots = parseInt(row.TOTAL_OTS) || 0;
                const horas = parseFloat(row.HORAS) || 0;
                const skuCount = parseInt(row.SKU) || 0;
                const unidades = parseInt(row.UNIDADES) || 0;
                
                // Calcular tiempo en minutos
                const minutos = calcularTiempoMinutos(horas);
                
                // Calcular canastas por OT
                const canastasPorOt = calcularCanastasPorOt(canastas, ots);
                
                // Calcular productividad por canasta
                const prodCanasta = calcularProductividadPorCanasta(canastasPorOt, horas);
                
                // Calcular tiempo por hora
                const tiempoPorHora = calcularTiempoPorHora(horas, ots);
                
                // Acumular totales
                totalOts += ots;
                totalCanastas += canastas;
                totalHoras += horas;
                totalMinutos += minutos;
                totalSku += skuCount;
                totalUnidades += unidades;
                totalCanastasPorOt += canastasPorOt;
                
                // Actualizar mejor productividad por canasta
                if (prodCanasta > mejorProductividadCanasta) {
                    mejorProductividadCanasta = prodCanasta;
                }
                
                // Devolver fila con valores calculados
                return {
                    ...row,
                    canastas,
                    ots,
                    horas,
                    minutos,
                    skuCount,
                    unidades,
                    canastasPorOt,
                    prodCanasta,
                    tiempoPorHora
                };
            });
            
            // Actualizar variables globales
            globalTotalOts_consolidacion = totalOts;
            globalTotalCanastas_consolidacion = totalCanastas;
            globalTotalHoras_consolidacion = totalHoras;
            globalTotalMinutos_consolidacion = totalMinutos;
            globalTotalSku_consolidacion = totalSku;
            globalTotalUnidades_consolidacion = totalUnidades;
            globalSumaCanastasPorOt_consolidacion = totalCanastasPorOt;
            globalMejorProductividadCanasta_consolidacion = mejorProductividadCanasta;
            
            // Log de todas las variables globales
            console.log("Variables globales de consolidación actualizadas:", {
                totalOts,
                totalCanastas,
                totalHoras,
                totalMinutos,
                totalSku,
                totalUnidades,
                totalCanastasPorOt,
                mejorProductividadCanasta
            });
            
            // Segunda pasada: calcular métricas que dependen de los totales
            let tableRows = '';
            rowsWithCalculations.forEach(row => {
                // Calcular canastas por operario
                const canastasPorOperario = calcularCanastasPorOperario(row.canastasPorOt, totalCanastasPorOt);
                
                // Calcular participación respecto al mejor en canastas
                const participacionMejorCanastas = calcularParticipacionMejorCanastas(row.prodCanasta, mejorProductividadCanasta);
                
                // Determinar la clase CSS para la columna de participación
                const participacionNumeric = parseFloat(participacionMejorCanastas);
                let colorClass = '';
                if (participacionNumeric < 50) {
                    colorClass = 'table-danger';
                } else if (participacionNumeric < 80) {
                    colorClass = 'table-warning';
                } else {
                    colorClass = 'table-success';
                }
                
                // Crear la fila de la tabla
                tableRows += `
                <tr>
                    <td>${row.NOMBRES || ''}</td>
                    <td>${row.ots}</td>
                    <td>${row.canastas}</td>
                    <td>${row.horas.toFixed(1)}</td>
                    <td>${row.minutos.toFixed(2)}</td>
                    <td>${row.skuCount}</td>
                    <td>${row.unidades}</td>
                    <td>${canastasPorOperario}</td>
                    <td>${row.prodCanasta.toFixed(2)}</td>
                    <td>${row.tiempoPorHora.toFixed(2)}</td>
                    <td class="${colorClass}">${participacionMejorCanastas}</td>
                </tr>`;
                
                console.log("Cálculos para fila:", {
                    usuario: row.NOMBRES,
                    canastas: row.canastas,
                    ots: row.ots,
                    canastasPorOt: row.canastasPorOt,
                    canastasPorOperario,
                    prodCanasta: row.prodCanasta,
                    tiempoPorHora: row.tiempoPorHora,
                    participacionMejorCanastas
                });
            });
            
            // Calcular valores totales y promedios para la fila final
            const totalProdCanasta = totalCanastasPorOt > 0 && totalHoras > 0 ? 
                (totalCanastasPorOt / totalHoras).toFixed(2) : "0.00";
                
            const totalTiempoPorHora = totalHoras > 0 && totalOts > 0 ? 
                (totalHoras / totalOts).toFixed(2) : "0.00";
            
            // Calcular promedios de horas y minutos por operario
            const numOperarios = rowsWithCalculations.length;
            const promedioHoras = numOperarios > 0 ? (totalHoras / numOperarios).toFixed(1) : "0.0";
            const promedioMinutos = numOperarios > 0 ? (totalMinutos / numOperarios).toFixed(2) : "0.00";
                
            // Almacenar estos valores calculados en variables globales para uso posterior
            globalTotalProdCanasta_consolidacion = parseFloat(totalProdCanasta);
            globalTotalTiempoPorHora_consolidacion = parseFloat(totalTiempoPorHora);
            globalPromedioHoras_consolidacion = parseFloat(promedioHoras);
            globalPromedioMinutos_consolidacion = parseFloat(promedioMinutos);
            
            // Log de todas las variables globales después de que todas están definidas
            console.log("Variables globales de consolidación actualizadas:", {
                totalOts,
                totalCanastas,
                totalHoras,
                totalMinutos,
                totalSku,
                totalUnidades,
                totalCanastasPorOt,
                mejorProductividadCanasta,
                totalProdCanasta: globalTotalProdCanasta_consolidacion,
                totalTiempoPorHora: globalTotalTiempoPorHora_consolidacion
            });
            
            // Construcción de la tabla con título
            let tableHtml = `
            <h3 class="text-center mb-3">INDICADOR CONSOLIDACIÓN</h3>
            <table id="tblIndicadorConsolidacion" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>CONSOLIDA</th>
                        <th>OTS</th>
                        <th>CANASTAS</th>
                        <th>HRS</th>
                        <th>MIN</th>
                        <th>SKU</th>
                        <th>UND</th>
                        <th>CANASTAS X OPE</th>
                        <th>PROD X CANASTA</th>
                        <th>TMP X HORA</th>
                        <th>% MEJOR</th>
                    </tr>
                </thead>
                <tbody>
                    ${tableRows}
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th>TOTALES</th>
                        <th>${totalOts}</th>
                        <th>${totalCanastas}</th>
                        <th>${promedioHoras}</th>
                        <th>${promedioMinutos}</th>
                        <th>${totalSku}</th>
                        <th>${totalUnidades}</th>
                        <th>100.00%</th>
                        <th>${totalProdCanasta}</th>
                        <th>${totalTiempoPorHora}</th>
                        <th>-</th>
                    </tr>
                </tfoot>
            </table>
            `;
            
            // Insertar la tabla en el DOM
            $("#tabla_medicion_consolidacion").html(tableHtml);
            
            // Inicializar DataTable para la tabla
            $("#tblIndicadorConsolidacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
            
            // Ahora construir la segunda tabla para bonificación de consolidación
            let bonificacionRows = '';
            let mejorTotalParticipacion = 0;
            
            // Calcular todos los totales primero para encontrar el máximo
            const operariosConTotales = rowsWithCalculations.map(row => {
                const otsPonderados = calcularPorcentajeOts(row.ots, totalOts); // 50% de participación OTS
                const canastasOtPonderados = calcularPorcentajeCanastasOt(row.canastasPorOt, globalSumaCanastasPorOt_consolidacion); // 50% de participación CANASTAS/OT
                const totalPonderado = otsPonderados + canastasOtPonderados;
                
                if (totalPonderado > mejorTotalParticipacion) {
                    mejorTotalParticipacion = totalPonderado;
                }
                
                return {
                    ...row,
                    otsPonderados,
                    canastasOtPonderados,
                    totalPonderado
                };
            });
            
            // Almacenar el mejor total en una variable global
            globalMejorTotalParticipacion_consolidacion = mejorTotalParticipacion;
            
            // Generar las filas de la tabla de bonificación
            operariosConTotales.forEach(row => {
                const participacionMejor = calcularParticipacionMejorTotal(row.totalPonderado, mejorTotalParticipacion);
                
                // Determinar la clase CSS para la columna de participación
                const participacionNumeric = parseFloat(participacionMejor);
                let colorClass = '';
                if (participacionNumeric < 50) {
                    colorClass = 'table-danger';
                } else if (participacionNumeric < 80) {
                    colorClass = 'table-warning';
                } else {
                    colorClass = 'table-success';
                }
                
                // Calcular el valor monetario basado en el porcentaje de participación
                const porcentajeParticipacion = parseFloat(participacionMejor.replace('%', '')) / 100;
                const valorBonificacion = porcentajeParticipacion * bonificacionMaximaConsolidacion;
                
                bonificacionRows += `
                <tr>
                    <td>${row.NOMBRES || ''}</td>
                    <td>${row.otsPonderados.toFixed(2)}%</td>
                    <td>${row.canastasOtPonderados.toFixed(2)}%</td>
                    <td>${row.totalPonderado.toFixed(2)}%</td>
                    <td class="${colorClass}">${participacionMejor}</td>
                    <td class="text-right">$${valorBonificacion.toLocaleString(undefined, {maximumFractionDigits: 0})}</td>
                </tr>`;
            });
            
            // Construir la tabla de bonificación
            let bonificacionHtml = `
            <h3 class="text-center mb-3 mt-5">BONIFICACIÓN DE CONSOLIDACIÓN - BOLSA: $<span id="valorBolsaConsolidacion">${bonificacionMaximaConsolidacion.toLocaleString()}</span></h3>
            <table id="tblBonificacionConsolidacion" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>CONSOLIDA</th>
                        <th>OTS<br>50%</th>
                        <th>CANASTAS/OT<br>50%</th>
                        <th>TOTAL<br>100%</th>
                        <th>% MEJOR</th>
                        <th>VALOR A LIQUIDAR</th>
                    </tr>
                </thead>
                <tbody>
                    ${bonificacionRows}
                </tbody>
            </table>
            `;
            
            // Agregar la tabla de bonificación después de la tabla principal
            $("#tabla_medicion_consolidacion").append(bonificacionHtml);
            
            // Inicializar DataTable para la tabla de bonificación
            $("#tblBonificacionConsolidacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                order: [[4, 'desc']]  // Ordenar por la columna % MEJOR (índice 4) de mayor a menor
            });
            
            // Agregar la tercera tabla para ponderaciones de SKU y CANTIDAD
            const tablaPonderaciones = `
            <h3 class="text-center mb-3 mt-5">PONDERACIONES SKU Y CANTIDAD</h3>
            <table id="tblPonderacionesConsolidacion" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>CONCEPTO</th>
                        <th>VALOR</th>
                        <th>PONDERACIÓN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>SKU</td>
                        <td>${totalSku}</td>
                        <td>60%</td>
                    </tr>
                    <tr>
                        <td>CANTIDAD</td>
                        <td>${totalUnidades}</td>
                        <td>40%</td>
                    </tr>
                </tbody>
            </table>
            `;
            
            // Agregar la tabla de ponderaciones después de la tabla de bonificación
            $("#tabla_medicion_consolidacion").append(tablaPonderaciones);
            
            // Inicializar DataTable para la tabla de ponderaciones
            $("#tblPonderacionesConsolidacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al cargar los datos:", error);
            $("#tabla_medicion_consolidacion").html('<div class="alert alert-danger">Error al cargar los datos. Por favor, intente de nuevo.</div>');
        }
    });
}

/**
 * Función para obtener los indicadores de empaque
 * Llama al modelo Indicador_empaque_nuevo y crea una tabla con datatables
 */
function Indicador_empaque() {
    // Mostrar spinner o mensaje de carga
    $("#tabla_medicion_empaque").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
    
    // Obtener los valores de los filtros
    let fechaInicio = $("#fhIni").val();
    let fechaFin = $("#fhFin").val();
    let almacen = $("#Almacen").val();
    
    // Validar que las fechas estén seleccionadas
    if (!fechaInicio || !fechaFin) {
        alert("Por favor, seleccione las fechas de inicio y fin");
        return;
    }
    
    // Llamar al modelo para obtener los datos
    $.ajax({
        url: "../models/IndicadoresMultipicking.php",
        type: "POST",
        data: {
            op: "Indicador_empaque_nuevo",
            fhIni: fechaInicio,
            fhFin: fechaFin,
            almacen: almacen
        },
        dataType: "json",
        success: function(data) {
            console.log("Datos recibidos del modelo (Empaque):", JSON.stringify(data, null, 2));
            
            if (!data || data.length === 0) {
                $("#tabla_medicion_empaque").html('<div class="alert alert-warning">No se encontraron datos para el período seleccionado.</div>');
                return;
            }
            
            // Variables para almacenar los totales
            let totalOts = 0;
            let totalHoras = 0;
            let totalMinutos = 0;
            let totalSku = 0;
            let totalUnidades = 0;
            let mejorProductividadOt = 0;
            let mejorProductividadSku = 0;
            let mejorProductividadUnd = 0;
            
            // Primera pasada: calcular totales y valores intermedios para cada fila
            const rowsWithCalculations = data.map(row => {
                // Parsear valores y manejar valores nulos
                const ots = parseInt(row.OT) || 0;
                const unidades = parseInt(row.UNIDADES) || 0;
                const sku = parseInt(row.SKU) || 0;
                const totalSegundos = parseInt(row.TIEMPO_NETO_SEGUNDOS) || 0;
                
                // Calcular horas y minutos
                const horas = parseFloat(row.HORAS) || totalSegundos / 3600; // Usar HORAS del SQL o calcular
                const minutos = calcularTiempoMinutos(horas);
                
                // Calcular productividades
                const prodOt = calcularProductividadPorOt(ots, horas);
                const prodSku = calcularProductividadPorSku(sku, horas);
                const prodUnd = calcularProductividadPorUnidades(unidades, horas);
                const tmpMinutos = calcularTiempoMinutosPorOt(minutos, ots);
                
                // Actualizar mejores productividades
                if (prodOt > mejorProductividadOt) mejorProductividadOt = prodOt;
                if (prodSku > mejorProductividadSku) mejorProductividadSku = prodSku;
                if (prodUnd > mejorProductividadUnd) mejorProductividadUnd = prodUnd;
                
                // Acumular totales
                totalOts += ots;
                totalHoras += horas;
                totalMinutos += minutos;
                totalSku += sku;
                totalUnidades += unidades;
                
                // Devolver fila con valores calculados
                return {
                    ...row,
                    ots,
                    horas,
                    minutos,
                    sku,
                    unidades,
                    prodOt,
                    prodSku,
                    prodUnd,
                    tmpMinutos
                };
            });
            
            // Actualizar variables globales
            globalTotalOts_empaque = totalOts;
            globalTotalHoras_empaque = totalHoras;
            globalTotalMinutos_empaque = totalMinutos;
            globalTotalSku_empaque = totalSku;
            globalTotalUnidades_empaque = totalUnidades;
            globalMejorProductividadOt_empaque = mejorProductividadOt;
            globalMejorProductividadSku_empaque = mejorProductividadSku;
            globalMejorProductividadUnd_empaque = mejorProductividadUnd;
            
            // Log de todas las variables globales
            console.log("Variables globales de empaque actualizadas:", {
                totalOts,
                totalHoras,
                totalMinutos,
                totalSku,
                totalUnidades,
                mejorProductividadOt,
                mejorProductividadSku,
                mejorProductividadUnd
            });
            
            // Segunda pasada: calcular métricas que dependen de los totales
            let tableRows = '';
            rowsWithCalculations.forEach(row => {
                // Calcular pedidos procesados
                const pedProcesados = calcularPedidosProcesados(row.ots, totalOts);
                
                tableRows += `
                <tr>
                    <td>${row.NOMBRES || ''}</td>
                    <td>${row.ots}</td>
                    <td>${row.horas.toFixed(1)}</td>
                    <td>${row.minutos.toFixed(2)}</td>
                    <td>${row.sku}</td>
                    <td>${row.unidades}</td>
                    <td>${pedProcesados}</td>
                    <td>${row.prodOt.toFixed(2)}</td>
                    <td>${row.prodSku.toFixed(2)}</td>
                    <td>${row.prodUnd.toFixed(2)}</td>
                    <td>${row.tmpMinutos.toFixed(2)}</td>
                </tr>`;
                
                console.log("Cálculos para fila (Empaque):", {
                    usuario: row.NOMBRES,
                    ots: row.ots,
                    horas: row.horas,
                    minutos: row.minutos,
                    sku: row.sku,
                    unidades: row.unidades,
                    pedProcesados,
                    prodOt: row.prodOt,
                    prodSku: row.prodSku,
                    prodUnd: row.prodUnd,
                    tmpMinutos: row.tmpMinutos
                });
            });
            
            // Calcular valores para la fila de totales
            const totalProdOt = totalHoras > 0 ? (totalOts / totalHoras).toFixed(2) : "0.00";
            const totalProdSku = totalHoras > 0 ? (totalSku / totalHoras).toFixed(2) : "0.00";
            const totalProdUnd = totalHoras > 0 ? (totalUnidades / totalHoras).toFixed(2) : "0.00";
            const totalTmpMinutos = totalOts > 0 ? (totalMinutos / totalOts).toFixed(2) : "0.00";
            
            // Almacenar estos valores calculados en variables globales para uso posterior
            globalTotalOts_empaque = totalOts;
            globalTotalHoras_empaque = totalHoras;
            globalTotalMinutos_empaque = totalMinutos;
            globalTotalSku_empaque = totalSku;
            globalTotalUnidades_empaque = totalUnidades;
            globalTotalProdOt_empaque = parseFloat(totalProdOt);
            globalTotalProdSku_empaque = parseFloat(totalProdSku);
            globalTotalProdUnd_empaque = parseFloat(totalProdUnd);
            globalTotalTmpMinutos_empaque = parseFloat(totalTmpMinutos);
            
            // Construcción de la tabla con título
            let tableHtml = `
            <h3 class="text-center mb-3">INDICADOR EMPAQUE</h3>
            <table id="tblIndicadorEmpaque" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>EMPACADOR</th>
                        <th>OTS</th>
                        <th>HRS</th>
                        <th>MIN</th>
                        <th>SKU</th>
                        <th>UND</th>
                        <th>PED PROCESADOS</th>
                        <th>PROD X OT</th>
                        <th>PROD X SKU</th>
                        <th>PROD X UND</th>
                        <th>TMP - MINUTOS</th>
                    </tr>
                </thead>
                <tbody>
                    ${tableRows}
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th>TOTALES</th>
                        <th>${totalOts}</th>
                        <th>${totalHoras.toFixed(1)}</th>
                        <th>${totalMinutos.toFixed(2)}</th>
                        <th>${totalSku}</th>
                        <th>${totalUnidades}</th>
                        <th>100.00%</th>
                        <th>${totalProdOt}</th>
                        <th>${totalProdSku}</th>
                        <th>${totalProdUnd}</th>
                        <th>${totalTmpMinutos}</th>
                    </tr>
                </tfoot>
            </table>
            
            <h3 class="text-center mb-3 mt-4">BONIFICACIÓN DE EMPAQUE - BOLSA: $<span id="valorBolsaEmpaque">${bonificacionMaximaEmpaque.toLocaleString()}</span></h3>
            <table id="tblBonificacionEmpaque" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="text-center">
                        <th rowspan="2">PPH POR EMPACADOR</th>
                        <th colspan="3" class="text-center">BONIFICACIÓN DE EMPAQUE</th>
                        <th rowspan="2">TOTAL</th>
                        <th rowspan="2">VALOR A LIQUIDAR</th>
                    </tr>
                    <tr class="text-center">
                        <th style="background-color:#FFEB9C">30%</th>
                        <th style="background-color:#C6E0B4">50%</th>
                        <th style="background-color:#BDD7EE">20%</th>
                    </tr>
                    <tr>
                        <th>EMPACADOR</th>
                        <th class="text-center">CANT DE OT</th>
                        <th class="text-center">DATOS SKU</th>
                        <th class="text-center">DATOS CANT</th>
                        <th class="text-center">TOTAL</th>
                        <th class="text-center">VALOR A LIQUIDAR</th>
                    </tr>
                </thead>
                <tbody>
                ${rowsWithCalculations.map(row => {
                    // Cálculos de bonificación
                    const bonusOts = (row.ots / totalOts) * 30;
                    const bonusSku = (row.sku / totalSku) * 50;
                    const bonusUnidades = (row.unidades / totalUnidades) * 20;
                    const bonusTotal = bonusOts + bonusSku + bonusUnidades;
                    
                    return `
                    <tr>
                        <td>${row.NOMBRES || ''}</td>
                        <td>${bonusOts.toFixed(2)}%</td>
                        <td>${bonusSku.toFixed(2)}%</td>
                        <td>${bonusUnidades.toFixed(2)}%</td>
                        <td>${bonusTotal.toFixed(2)}%</td>
                        <td class="text-right">$${(bonusTotal/100 * bonificacionMaximaEmpaque).toLocaleString(undefined, {maximumFractionDigits: 0})}</td>
                    </tr>`;
                }).join('')}
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <th>TOTAL</th>
                        <th>30.00%</th>
                        <th>50.00%</th>
                        <th>20.00%</th>
                        <th>100.00%</th>
                        <th>$${bonificacionMaximaEmpaque.toLocaleString()}</th>
                    </tr>
                </tfoot>
            </table>
            `;
            
            // Insertar la tabla en el DOM
            $("#tabla_medicion_empaque").html(tableHtml);
            
            // Inicializar DataTable para la tabla principal
            $("#tblIndicadorEmpaque").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
            
            // Inicializar DataTable para la tabla de bonificación
            $("#tblBonificacionEmpaque").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
            
            // Crear y mostrar la tabla de ponderaciones
            const tablaPonderaciones = `
            <h3 class="text-center mb-3 mt-4">PONDERACIONES SKU Y CANTIDAD</h3>
            <table id="tblPonderacionesEmpaque" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="text-center">
                        <th>CONCEPTO</th>
                        <th>VALOR</th>
                        <th>PONDERACIÓN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="text-center">
                        <td>SKU</td>
                        <td>${totalSku}</td>
                        <td>50%</td>
                    </tr>
                    <tr class="text-center">
                        <td>CANTIDAD</td>
                        <td>${totalUnidades}</td>
                        <td>20%</td>
                    </tr>
                    <tr class="text-center">
                        <td>FACTURAS</td>
                        <td>${totalOts}</td>
                        <td>30%</td>
                    </tr>
                </tbody>
            </table>
            `;
            
            // Añadir la tabla al final del contenedor
            $("#tabla_medicion_empaque").append(tablaPonderaciones);
            
            // Inicializar DataTable para la tabla de ponderaciones
            $("#tblPonderacionesEmpaque").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                searching: false,
                paging: false,
                info: false
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al cargar los datos:", error);
            $("#tabla_medicion_empaque").html('<div class="alert alert-danger">Error al cargar los datos. Por favor, intente de nuevo.</div>');
        }
    });
}

/**
 * Función para mostrar el tiempo en cola de las OTs pendientes de separación
 */
function tiempo_cola_separacion() {
    console.log("Función tiempo_cola_separacion iniciada");
    
    // Verificar si las variables de productividad tienen valores
    console.log("Variables de productividad:", {
        productividad_separacion_sku_minutos: productividad_separacion_sku_minutos,
        productividad_separacion_unidades_minutos: productividad_separacion_unidades_minutos
    });
    
    // Si las variables de productividad no tienen valores, debemos ejecutar primero el indicador de separación
    if (productividad_separacion_sku_minutos === 0 || productividad_separacion_unidades_minutos === 0) {
        console.log("Las variables de productividad no están inicializadas. Ejecutando Indicador_separacion() primero.");
        alert("Es necesario calcular primero los indicadores de separación para obtener los tiempos de productividad.");
        Indicador_separacion();
        return;
    }
    // Crear un nuevo contenedor para la información de tiempo en cola si no existe
    if ($("#tabla_tiempo_cola_separacion").length === 0) {
        $("#tabla_medicion_separacion").after('<div id="tabla_tiempo_cola_separacion" class="mt-4"></div>');
    }
    
    // Mostrar spinner o mensaje de carga en el contenedor de tiempo en cola
    $("#tabla_tiempo_cola_separacion").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
    
    // Limpiar solo las otras secciones que no son de separación
    $("#tabla_medicion_consolidacion").html('');
    $("#tabla_medicion_empaque").html('');
    
    // Obtener el valor del almacén y fechas por compatibilidad con el modelo PHP
    let almacen = $("#Almacen").val();
    let fechaInicio = $("#fhIni").val() || '';
    let fechaFin = $("#fhFin").val() || '';
    
    // Verificar que el almacén esté seleccionado
    if (!almacen) {
        alert("Por favor, seleccione un almacén");
        return;
    }
    
    // Llamar al endpoint del modelo
    console.log("Enviando petición AJAX con parámetros:", {
        op: 'tiempo_cola_separacion',
        almacen: almacen,
        fhIni: fechaInicio,
        fhFin: fechaFin
    });
    
    $.ajax({
        url: '../models/IndicadoresMultipicking.php',
        type: 'POST',
        dataType: 'json',
        data: {
            op: 'tiempo_cola_separacion',
            almacen: almacen,
            fhIni: fechaInicio,
            fhFin: fechaFin
        },
        success: function(data) {
            console.log("Datos recibidos del servidor:", data);
            
            // Verificar si hay un mensaje de error en la respuesta
            if (data && data.error) {
                console.error("Error del servidor:", data.mensaje);
                $("#tabla_tiempo_cola_separacion").html('<div class="alert alert-danger">Error: ' + data.mensaje + '</div>');
                return;
            }
            
            // Verificar si hay datos
            if (!data || data.length === 0) {
                $("#tabla_tiempo_cola_separacion").html('<div class="alert alert-info">No hay OTs pendientes en cola de separación.</div>');
                return;
            }
            
            // Inicializar variables para los cálculos totales
            let totalTiempoEspera = 0;
            let totalOTs = data.length;
            
            // Crear la tabla de tiempos en cola
            let tableHtml = `
            <h3 class="text-center mb-3">TIEMPO EN COLA - SEPARACIÓN</h3>
            <table id="tblTiempoColaSeparacion" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="table-primary">
                        <th>OT</th>
                        <th>TIEMPO ACUMULADO (MINUTOS)</th>
                    </tr>
                </thead>
                <tbody>`;
            
            // Variable para acumular tiempos de espera
            let tiempoAcumulado = 0;
            
            // Iterar sobre los datos y calcular el tiempo de espera para cada OT
            data.forEach(function(row, index) {
                // Convertir los datos a números
                const skuSinTocar = parseInt(row.SKU) || 0;
                const cantidadSinTocar = parseInt(row.CANTIDAD) || 0;
                
                // Calcular el tiempo de espera según la fórmula:
                // TIEMPO_ESPERA_TOTAL = ((SKU_SIN_TOCAR * 60) / PRODUCTIVIDAD_SKU_POR_HORA) + ((PRODUCTOS_SIN_TOCAR * 60) / PRODUCTIVIDAD_UNIDADES_POR_HORA)
                const tiempoEsperaSKU = (skuSinTocar * 60) / globalTotalProdSku_separacion;
                const tiempoEsperaUnidades = (cantidadSinTocar * 60) / globalTotalProdUnd_separacion;
                const tiempoEspera = tiempoEsperaSKU + tiempoEsperaUnidades;
                
                // Acumular el tiempo para esta OT
                tiempoAcumulado += tiempoEspera;
                
                // Mostrar cálculo detallado en consola
                console.log(`OT ${row.NUMERO_OT} - Cálculo de tiempo de espera:`);
                console.log(`  SKUs sin tocar: (${skuSinTocar} * 60) / Prod. SKU por hora: ${globalTotalProdSku_separacion.toFixed(2)} = ${tiempoEsperaSKU.toFixed(2)} minutos`);
                console.log(`  Unidades sin tocar: (${cantidadSinTocar} * 60) / Prod. unidades por hora: ${globalTotalProdUnd_separacion.toFixed(2)} = ${tiempoEsperaUnidades.toFixed(2)} minutos`);
                console.log(`  Tiempo total: ${tiempoEsperaSKU.toFixed(2)} + ${tiempoEsperaUnidades.toFixed(2)} = ${tiempoEspera.toFixed(2)} minutos`);
                console.log(`  Tiempo acumulado: ${tiempoAcumulado.toFixed(2)} minutos`);
                console.log('-----------------------------------');
                
                // Acumular para el total general
                totalTiempoEspera += tiempoEspera;
                
                // Añadir fila a la tabla con tiempo acumulado
                tableHtml += `
                <tr>
                    <td>${row.NUMERO_OT}</td>
                    <td>${tiempoAcumulado.toFixed(2)}</td>
                </tr>`;
            });
            
            // El TIEMPO DE ESPERA SEPARACIÓN (TES) es el tiempo acumulado total del último registro
            // El PROMEDIO es el tiempo acumulado dividido entre el número de OTs
            const tiempoPromedioAcumulado = tiempoAcumulado / totalOTs;
            
            // Añadir filas de totales y promedios
            tableHtml += `
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <th colspan="1">TIEMPO DE ESPERA SEPARACIÓN (TES)</th>
                        <th>${tiempoAcumulado.toFixed(2)}</th>
                    </tr>
                    <tr class="table-info">
                        <th>PROMEDIO</th>
                        <th>${tiempoPromedioAcumulado.toFixed(2)}</th>
                    </tr>
                </tfoot>
            </table>
            `;
            
            // Mostrar la tabla en el DOM
            $("#tabla_tiempo_cola_separacion").html(tableHtml);
            
            // Inicializar DataTable
            $("#tblTiempoColaSeparacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al obtener datos de tiempo en cola:", error);
            console.log("Respuesta del servidor:", xhr.responseText);
            
            let errorMsg = error;
            try {
                // Intentar analizar si la respuesta es JSON
                const responseJson = JSON.parse(xhr.responseText);
                if (responseJson && responseJson.mensaje) {
                    errorMsg = responseJson.mensaje;
                }
            } catch (e) {
                // Si la respuesta no es JSON, usar el texto de respuesta
                if (xhr.responseText) {
                    // Limpiar cualquier HTML de la respuesta
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = xhr.responseText;
                    errorMsg = tempDiv.textContent || tempDiv.innerText || error;
                }
            }
            
            $("#tabla_tiempo_cola_separacion").html('<div class="alert alert-danger">Error al cargar los datos: ' + errorMsg + '</div>');
            // Mantener visible la información de separación que ya estaba cargada
        }
    });
}

/**
 * Función para mostrar el tiempo en cola de las OTs pendientes de empaque
 */
function tiempo_cola_empaque() {
    console.log("Función tiempo_cola_empaque iniciada");
    
    // Verificar si las variables de productividad tienen valores
    console.log("Variables de productividad empaque:", {
        tiempoPorMinutos: globalTotalTmpMinutos_empaque
    });
    
    // Si las variables de productividad no tienen valores, debemos ejecutar primero el indicador de empaque
    if (typeof globalTotalTmpMinutos_empaque === 'undefined' || globalTotalTmpMinutos_empaque === 0) {
        console.log("Las variables de productividad no están inicializadas. Ejecutando Indicador_empaque() primero.");
        alert("Es necesario calcular primero los indicadores de empaque para obtener los tiempos de productividad.");
        Indicador_empaque();
        return;
    }
    
    // Crear un nuevo contenedor para la información de tiempo en cola si no existe
    if ($("#tabla_tiempo_cola_empaque").length === 0) {
        $("#tabla_medicion_empaque").after('<div id="tabla_tiempo_cola_empaque" class="mt-4"></div>');
    }
    
    // Mostrar spinner o mensaje de carga en el contenedor de tiempo en cola
    $("#tabla_tiempo_cola_empaque").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
    
    // Ya no limpiamos las otras secciones para permitir visualizar múltiples indicadores
    
    // Obtener el valor del almacén y fechas por compatibilidad con el modelo PHP
    let almacen = $("#Almacen").val();
    let fechaInicio = $("#fhIni").val() || '';
    let fechaFin = $("#fhFin").val() || '';
    
    // Verificar que el almacén esté seleccionado
    if (!almacen) {
        alert("Por favor, seleccione un almacén");
        return;
    }
    
    // Llamar al endpoint del modelo
    console.log("Enviando petición AJAX con parámetros:", {
        op: 'tiempo_cola_empaque',
        almacen: almacen,
        fhIni: fechaInicio,
        fhFin: fechaFin
    });
    
    // Antes de hacer la llamada AJAX, realizamos un log para depuración
    console.log("URL del endpoint:", '../models/IndicadoresMultipicking.php');
    
    $.ajax({
        url: '../models/IndicadoresMultipicking.php',
        type: 'POST',
        // Cambiamos dataType a text para manejar la respuesta manualmente
        // y evitar que jQuery intente parsear automáticamente un JSON inválido
        dataType: 'text',
        data: {
            op: 'tiempo_cola_empaque',
            almacen: almacen,
            fhIni: fechaInicio,
            fhFin: fechaFin
        },
        success: function(responseText) {
            console.log("Respuesta cruda del servidor:", responseText);
            
            // Limpiar la respuesta por si acaso contiene caracteres no deseados
            responseText = responseText.trim();
            console.log("Respuesta después de trim:", responseText);
            
            let data;
            try {
                // Intentar parsear la respuesta como JSON
                data = JSON.parse(responseText);
                console.log("Datos parseados correctamente:", data);
                
                // Verificar si hay un mensaje de error en la respuesta
                if (data && data.error) {
                    console.error("Error del servidor:", data.mensaje);
                    $("#tabla_tiempo_cola_empaque").html('<div class="alert alert-danger">Error: ' + data.mensaje + '</div>');
                    return;
                }
                
                // Verificar si hay datos
                if (!data || data.length === 0) {
                    $("#tabla_tiempo_cola_empaque").html('<div class="alert alert-info">No hay OTs pendientes en cola de empaque.</div>');
                    return;
                }
            } catch (e) {
                console.error("Error al parsear JSON:", e);
                console.error("Texto que causó el error:", responseText);
                $("#tabla_tiempo_cola_empaque").html('<div class="alert alert-danger">Error al procesar la respuesta del servidor. Consulta la consola para más detalles.</div>');
                return;
            }
            
            // Inicializar variables para los cálculos totales
            let totalTiempoEspera = 0;
            let totalOTs = data.length;
            
            // Crear la tabla de tiempos en cola
            let tableHtml = `
            <h3 class="text-center mb-3">TIEMPO EN COLA - EMPAQUE</h3>
            <table id="tblTiempoColaEmpaque" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="table-primary">
                        <th>OT</th>
                        <th>TIEMPO ACUMULADO (MINUTOS)</th>
                    </tr>
                </thead>
                <tbody>`;
            
            // Variable para acumular tiempos de espera
            let tiempoAcumulado = 0;
            
            // Iterar sobre los datos y calcular el tiempo de espera para cada OT según la posición
            data.forEach(function(row, index) {
                // Nueva fórmula de cálculo de tiempo de espera:
                // TIEMPO_ESPERA = (TMP_MINUTOS_EMPAQUE / CANTIDAD_TOTAL_OTS)
                const tiempoEspera = globalTotalTmpMinutos_empaque / totalOTs;
                
                // Acumular el tiempo para esta OT
                tiempoAcumulado += tiempoEspera;
                
                // Mostrar cálculo detallado en consola
                console.log(`OT ${row.NUMERO_OT} - Cálculo de tiempo de espera:`);
                console.log(`  TMP MINUTOS: ${globalTotalTmpMinutos_empaque.toFixed(2)}`);
                console.log(`  Total OTs: ${totalOTs}`);
                console.log(`  Tiempo de espera (minutos): ${globalTotalTmpMinutos_empaque.toFixed(2)} / ${totalOTs} = ${tiempoEspera.toFixed(2)}`);
                console.log(`  Tiempo acumulado: ${tiempoAcumulado.toFixed(2)} minutos`);
                console.log('-----------------------------------');
                
                // Acumular para el total general
                totalTiempoEspera += tiempoEspera;
                
                // Añadir fila a la tabla con tiempo acumulado
                tableHtml += `
                <tr>
                    <td>${row.NUMERO_OT}</td>
                    <td>${tiempoAcumulado.toFixed(2)}</td>
                </tr>`;
            });
            
            // El TIEMPO DE ESPERA EMPAQUE (TEE) es el tiempo acumulado total del último registro
            // El PROMEDIO es el tiempo acumulado dividido entre el número de OTs
            const tiempoPromedioAcumulado = tiempoAcumulado / totalOTs;
            
            // Añadir filas de totales y promedios
            tableHtml += `
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <th colspan="1">SUMATORIA DEL TIEMPO DE ESPERA DE LAS OT (EMPAQUE)</th>
                        <th>${tiempoAcumulado.toFixed(2)}</th>
                    </tr>
                    <tr class="table-info">
                        <th>PROMEDIO DEL TIEMPO DE ESPERA DE LAS OT (EMPAQUE)</th>
                        <th>${tiempoPromedioAcumulado.toFixed(2)}</th>
                    </tr>
                    <tr class="table-light">
                        <th colspan="2" class="text-start"><small><strong>Fórmula:</strong> SUMA(TMP_MINUTOS_EMPAQUE / CANTIDAD_TOTAL_OTS) / CANTIDAD_TOTAL_OTS</small></th>
                    </tr>
                </tfoot>
            </table>
            `;
            
            // Insertar la tabla en el contenedor
            $("#tabla_tiempo_cola_empaque").html(tableHtml);
            
            // Inicializar la tabla con DataTables
            $("#tblTiempoColaEmpaque").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al obtener datos de tiempo en cola:", error);
            console.log("Respuesta del servidor:", xhr.responseText);
            
            let errorMsg = error;
            try {
                // Intentar analizar si la respuesta es JSON
                const responseJson = JSON.parse(xhr.responseText);
                if (responseJson && responseJson.mensaje) {
                    errorMsg = responseJson.mensaje;
                }
            } catch (e) {
                // Si la respuesta no es JSON, usar el texto de respuesta
                if (xhr.responseText) {
                    // Limpiar cualquier HTML de la respuesta
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = xhr.responseText;
                    errorMsg = tempDiv.textContent || tempDiv.innerText || error;
                }
            }
            
            $("#tabla_tiempo_cola_empaque").html('<div class="alert alert-danger">Error al cargar los datos: ' + errorMsg + '</div>');
            // Mantener visible la información de empaque que ya estaba cargada
        }
    });
}

/**
 * Función para mostrar el tiempo en cola de las OTs pendientes de consolidación
 */
/**
 * Función para mostrar los índices de saturación de subprocesos
 * Ejecuta secuencialmente los indicadores de separación, consolidación y empaque,
 * y finalmente muestra la tabla de saturación con los datos recopilados
 */
function Indicador_saturacion() {
    console.log("Función Indicador_saturacion iniciada");
    
    // Resetear informeEnProceso para asegurarse que no esté bloqueado
    informeEnProceso = false;
    
    // Mostrar mensaje de inicio del proceso
    $("#tabla_saturacion").html('<div class="alert alert-info">Ejecutando indicadores en secuencia: Separación, Consolidación, Empaque y finalmente Saturación...</div>');
    
    // Iniciar la secuencia ejecutando primero la separación
    ejecutarSecuenciaSaturacion();
}

/**
 * Ejecuta los indicadores de forma secuencial y al final muestra la tabla de saturación
 */
function ejecutarSecuenciaSaturacion() {
    // Paso 1: Ejecutar separación
    console.log("Iniciando secuencia: Paso 1 - Ejecutando Indicador_separacion()");
    $("#tabla_saturacion").html('<div class="alert alert-info">Paso 1/4: Procesando indicador de Separación...</div>');
    
    // Ejecutar Separación con callback
    ejecutarIndicadorConCallback('separacion', function() {
        // Paso 2: Ejecutar consolidación
        console.log("Secuencia: Paso 2 - Ejecutando Indicador_consolidacion()");
        $("#tabla_saturacion").html('<div class="alert alert-info">Paso 2/4: Procesando indicador de Consolidación...</div>');
        
        ejecutarIndicadorConCallback('consolidacion', function() {
            // Paso 3: Ejecutar empaque
            console.log("Secuencia: Paso 3 - Ejecutando Indicador_empaque()");
            $("#tabla_saturacion").html('<div class="alert alert-info">Paso 3/4: Procesando indicador de Empaque...</div>');
            
            ejecutarIndicadorConCallback('empaque', function() {
                // Paso 4: Mostrar tabla de saturación
                console.log("Secuencia: Paso 4 - Generando tabla de saturación");
                $("#tabla_saturacion").html('<div class="alert alert-info">Paso 4/4: Generando tabla de Saturación...</div>');
                
                // Esperar un momento para asegurarnos que todos los datos están disponibles
                setTimeout(function() {
                    mostrarTablaSaturacion();
                }, 1000);
            });
        });
    });
}

/**
 * Función auxiliar para ejecutar un indicador y continuar con el callback cuando termine
 */
function ejecutarIndicadorConCallback(tipo, callback) {
    // Guardar el estado actual de informeEnProceso
    const estadoAnterior = informeEnProceso;
    
    // Resetear para poder ejecutar el indicador
    informeEnProceso = false;
    
    // Función que verificará periódicamente si el indicador ha terminado
    const verificarCompletado = function() {
        if (!informeEnProceso) {
            console.log(`Indicador de ${tipo} completado, continuando secuencia...`);
            callback();
        } else {
            console.log(`Esperando a que termine el indicador de ${tipo}...`);
            setTimeout(verificarCompletado, 500);
        }
    };
    
    // Ejecutar el indicador correspondiente
    switch (tipo) {
        case 'separacion':
            Indicador_separacion();
            break;
        case 'consolidacion':
            Indicador_consolidacion();
            break;
        case 'empaque':
            Indicador_empaque();
            break;
    }
    
    // Esperar un momento para que el indicador establezca informeEnProceso = true
    setTimeout(function() {
        // Comprobar periódicamente si el indicador ha terminado
        verificarCompletado();
    }, 500);
}

/**
 * Función auxiliar para mostrar la tabla de saturación usando los datos disponibles
 */
function mostrarTablaSaturacion() {
    console.log("Generando tabla de saturación con datos disponibles");
    
    // Mostrar mensaje de carga para confirmar que llegamos a este punto
    $("#tabla_saturacion").html('<div class="alert alert-info">Cargando tabla de saturación...</div>');
    
    // Imprimir valores de las variables globales para depuración
    console.log("=== VALORES ACTUALES DE VARIABLES GLOBALES ===");
    console.log("SEPARACIÓN: SKU:", globalTotalSku_separacion, "| Unidades:", globalTotalUnidades_separacion, "| OTs:", globalTotalOts_separacion);
    console.log("CONSOLIDACIÓN: SKU:", globalTotalSku_consolidacion, "| Unidades:", globalTotalUnidades_consolidacion, "| OTs:", globalTotalOts_consolidacion, "| Canastas:", globalTotalCanastas_consolidacion);
    console.log("EMPAQUE: SKU:", globalTotalSku_empaque, "| Unidades:", globalTotalUnidades_empaque, "| OTs:", globalTotalOts_empaque);
    console.log("=====================================");
    
    try {
        // Definir valores máximos teóricos según la imagen compartida
        const maxCanastas = 1286;
        const maxOT = 361;
        const maxSKU = 7452;
        const maxCantidad = 65107;
        
        // Datos para totales del día (tomamos el máximo valor entre los procesos)
        // Si no hay datos, usamos valores predeterminados
        const totalSKU = Math.max(
            globalTotalSku_separacion || 0,
            globalTotalSku_consolidacion || 0,
            globalTotalSku_empaque || 0
        );
        
        const totalUnidades = Math.max(
            globalTotalUnidades_separacion || 0,
            globalTotalUnidades_consolidacion || 0,
            globalTotalUnidades_empaque || 0
        );
        
        const totalOT = Math.max(
            globalTotalOts_separacion || 0,
            globalTotalOts_consolidacion || 0,
            globalTotalOts_empaque || 0
        );
        
        // Para canastas, usamos el total de consolidación que es donde se manejan principalmente
        const totalCanastas = globalTotalCanastas_consolidacion || 0;
        
        // Calcular porcentajes para cada subproceso
        const calcularPorcentaje = (valor, total) => {
            if (!valor || !total || total === 0) return 0;
            return ((valor / total) * 100).toFixed(0);
        };
        
        // Valores para cada proceso (usando 0 como predeterminado)
        const skuSeparacion = globalTotalSku_separacion || 0;
        const unidadesSeparacion = globalTotalUnidades_separacion || 0;
        const otSeparacion = globalTotalOts_separacion || 0;
        
        const skuConsolidacion = globalTotalSku_consolidacion || 0;
        const unidadesConsolidacion = globalTotalUnidades_consolidacion || 0;
        const otConsolidacion = globalTotalOts_consolidacion || 0;
        const canastaConsolidacion = globalTotalCanastas_consolidacion || 0;
        
        // Verificar si los datos de empaque existen, si no, usar valores de la sesión anterior si están disponibles
        const skuEmpaque = globalTotalSku_empaque || window.sessionStorage.getItem('skuEmpaque') || 0;
        const unidadesEmpaque = globalTotalUnidades_empaque || window.sessionStorage.getItem('unidadesEmpaque') || 0;
        const otEmpaque = globalTotalOts_empaque || window.sessionStorage.getItem('otEmpaque') || 0;
        
        // Guardar valores en sessionStorage para uso futuro
        if (globalTotalSku_empaque) window.sessionStorage.setItem('skuEmpaque', globalTotalSku_empaque);
        if (globalTotalUnidades_empaque) window.sessionStorage.setItem('unidadesEmpaque', globalTotalUnidades_empaque);
        if (globalTotalOts_empaque) window.sessionStorage.setItem('otEmpaque', globalTotalOts_empaque);
        
        // Crear tabla HTML
        const tableHTML = `
        <div class="table-responsive mt-4">
            <h3 class="text-center mb-3">ÍNDICE DE SATURACIÓN DE SUBPROCESOS</h3>
            <table id="tblSaturacion" class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th></th>
                        <th>SKU</th>
                        <th>Unidades</th>
                        <th>OT</th>
                        <th>Canastas</th>
                        <th>Capacidad Ponderada</th>
                        <th>Capacidad Máxima Teórica</th>
                        <th>Índice Saturación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-secondary">
                        <th>TOTAL DEL DÍA</th>
                        <td>${totalSKU}</td>
                        <td>${totalUnidades}</td>
                        <td>${totalOT}</td>
                        <td>${totalCanastas}</td>
                        <td>${totalSKU + totalUnidades + totalOT + totalCanastas}</td>
                        <td>${maxSKU + maxCantidad + maxOT + maxCanastas}</td>
                        <td>${(((totalSKU + totalUnidades + totalOT + totalCanastas) / (maxSKU + maxCantidad + maxOT + maxCanastas)) * 100).toFixed(2)}%</td>
                    </tr>
                    <tr style="background-color: #ffff00;">
                        <th>SEPARACIÓN</th>
                        <td>${skuSeparacion} <br><strong>60%</strong></td>
                        <td>${unidadesSeparacion} <br><strong>40%</strong></td>
                        <td>${otSeparacion} <br><strong>0%</strong></td>
                        <td>0 <br><strong>0%</strong></td>
                        <td>${skuSeparacion + unidadesSeparacion}</td>
                        <td>${Math.round(0.60 * maxSKU + 0.40 * maxCantidad)}</td>
                        <td>${(((skuSeparacion + unidadesSeparacion) / Math.round(0.60 * maxSKU + 0.40 * maxCantidad)) * 100).toFixed(2)}%</td>
                    </tr>
                    <tr style="background-color: #ffa500;">
                        <th>CONSOLIDACIÓN</th>
                        <td>${skuConsolidacion} <br><strong>0%</strong></td>
                        <td>${unidadesConsolidacion} <br><strong>0%</strong></td>
                        <td>${otConsolidacion} <br><strong>50%</strong></td>
                        <td>${canastaConsolidacion} <br><strong>50%</strong></td>
                        <td>${otConsolidacion + canastaConsolidacion}</td>
                        <td>${Math.round(0.50 * maxOT + 0.50 * maxCanastas)}</td>
                        <td>${(((otConsolidacion + canastaConsolidacion) / Math.round(0.50 * maxOT + 0.50 * maxCanastas)) * 100).toFixed(2)}%</td>
                    </tr>
                    <tr style="background-color: #90ee90;">
                        <th>EMPAQUE</th>
                        <td>${skuEmpaque} <br><strong>50%</strong></td>
                        <td>${unidadesEmpaque} <br><strong>20%</strong></td>
                        <td>${otEmpaque} <br><strong>30%</strong></td>
                        <td>0 <br><strong>0%</strong></td>
                        <td>${skuEmpaque + unidadesEmpaque + otEmpaque}</td>
                        <td>${Math.round(0.50 * maxSKU + 0.20 * maxCantidad + 0.30 * maxOT)}</td>
                        <td>${(((skuEmpaque + unidadesEmpaque + otEmpaque) / Math.round(0.50 * maxSKU + 0.20 * maxCantidad + 0.30 * maxOT)) * 100).toFixed(2)}%</td>
                    </tr>
                </tbody>
            </table>
            <div class="row mt-3">
                <div class="col">
                    <p><strong>Fórmula:</strong> % = (Valor del subproceso / Total del día) * 100</p>
                </div>
            </div>
        </div>`;
        
        // Mostrar la tabla en el contenedor
        console.log("Insertando tabla en #tabla_saturacion");
        $("#tabla_saturacion").html(tableHTML);
        
        // Inicializar DataTable
        $("#tblSaturacion").DataTable({
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            paging: false,
            searching: false,
            info: false
        });
    } catch (e) {
        console.error("Error al procesar datos de saturación:", e);
        $("#tabla_saturacion").html('<div class="alert alert-danger">Error al procesar los datos: ' + e.message + '</div>');
    }
    
    console.log("Función mostrarTablaSaturacion completada");
}

function tiempo_cola_consolidacion() {
    console.log("Función tiempo_cola_consolidacion iniciada");
    
    // Verificar si las variables de productividad tienen valores
    console.log("Variables de productividad consolidación:", {
        tiempoPorHora: globalTotalTiempoPorHora_consolidacion
    });
    
    // Si las variables de productividad no tienen valores, debemos ejecutar primero el indicador de consolidación
    if (typeof globalTotalTiempoPorHora_consolidacion === 'undefined' || globalTotalTiempoPorHora_consolidacion === 0) {
        console.log("Las variables de productividad no están inicializadas. Ejecutando Indicador_consolidacion() primero.");
        alert("Es necesario calcular primero los indicadores de consolidación para obtener los tiempos de productividad.");
        Indicador_consolidacion();
        return;
    }
    
    // Crear un nuevo contenedor para la información de tiempo en cola si no existe
    if ($("#tabla_tiempo_cola_consolidacion").length === 0) {
        $("#tabla_medicion_consolidacion").after('<div id="tabla_tiempo_cola_consolidacion" class="mt-4"></div>');
    }
    
    // Mostrar spinner o mensaje de carga en el contenedor de tiempo en cola
    $("#tabla_tiempo_cola_consolidacion").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
    
    // Ya no limpiamos las otras secciones para permitir visualizar múltiples indicadores de tiempo en cola
    
    // Obtener el valor del almacén y fechas por compatibilidad con el modelo PHP
    let almacen = $("#Almacen").val();
    let fechaInicio = $("#fhIni").val() || '';
    let fechaFin = $("#fhFin").val() || '';
    
    // Verificar que el almacén esté seleccionado
    if (!almacen) {
        alert("Por favor, seleccione un almacén");
        return;
    }
    
    // Llamar al endpoint del modelo
    console.log("Enviando petición AJAX con parámetros:", {
        op: 'tiempo_cola_consolidacion',
        almacen: almacen,
        fhIni: fechaInicio,
        fhFin: fechaFin
    });
    
    // Antes de hacer la llamada AJAX, realizamos un log para depuración
    console.log("URL del endpoint:", '../models/IndicadoresMultipicking.php');
    
    $.ajax({
        url: '../models/IndicadoresMultipicking.php',
        type: 'POST',
        // Cambiamos dataType a text para manejar la respuesta manualmente
        // y evitar que jQuery intente parsear automáticamente un JSON inválido
        dataType: 'text',
        data: {
            op: 'tiempo_cola_consolidacion',
            almacen: almacen,
            fhIni: fechaInicio,
            fhFin: fechaFin
        },
        success: function(responseText) {
            console.log("Respuesta cruda del servidor:", responseText);
            
            // Limpiar la respuesta por si acaso contiene caracteres no deseados
            responseText = responseText.trim();
            console.log("Respuesta después de trim:", responseText);
            
            let data;
            try {
                // Intentar parsear la respuesta como JSON
                data = JSON.parse(responseText);
                console.log("Datos parseados correctamente:", data);
                
                // Verificar si hay un mensaje de error en la respuesta
                if (data && data.error) {
                    console.error("Error del servidor:", data.mensaje);
                    $("#tabla_tiempo_cola_consolidacion").html('<div class="alert alert-danger">Error: ' + data.mensaje + '</div>');
                    return;
                }
                
                // Verificar si hay datos
                if (!data || data.length === 0) {
                    $("#tabla_tiempo_cola_consolidacion").html('<div class="alert alert-info">No hay OTs pendientes en cola de consolidación.</div>');
                    return;
                }
            } catch (e) {
                console.error("Error al parsear JSON:", e);
                console.error("Texto que causó el error:", responseText);
                $("#tabla_tiempo_cola_consolidacion").html('<div class="alert alert-danger">Error al procesar la respuesta del servidor. Consulta la consola para más detalles.</div>');
                return;
            }
            
            // Inicializar variables para los cálculos totales
            let totalTiempoEspera = 0;
            let totalOTs = data.length;
            
            // Crear la tabla de tiempos en cola
            let tableHtml = `
            <h3 class="text-center mb-3">TIEMPO EN COLA - CONSOLIDACIÓN</h3>
            <table id="tblTiempoColaConsolidacion" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="table-primary">
                        <th>OT</th>
                        <th>TIEMPO ACUMULADO (MINUTOS)</th>
                    </tr>
                </thead>
                <tbody>`;
            
            // Variable para acumular tiempos de espera
            let tiempoAcumulado = 0;
            
            // Iterar sobre los datos y calcular el tiempo de espera para cada OT según la posición
            data.forEach(function(row, index) {
                // Nueva fórmula de cálculo de tiempo de espera:
                // TIEMPO_ESPERA = (TMP_X_HORA_CONSOLIDACION / CANTIDAD_TOTAL_OTS) * 60 (en minutos)
                const tiempoEsperaHoras = globalTotalTiempoPorHora_consolidacion / totalOTs;
                const tiempoEspera = tiempoEsperaHoras * 60; // Convertir horas a minutos
                
                // Acumular el tiempo para esta OT
                tiempoAcumulado += tiempoEspera;
                
                // Mostrar cálculo detallado en consola
                console.log(`OT ${row.NUMERO_OT} - Cálculo de tiempo de espera:`);
                console.log(`  TMP X HORA: ${globalTotalTiempoPorHora_consolidacion.toFixed(2)}`);
                console.log(`  Total OTs: ${totalOTs}`);
                console.log(`  Tiempo de espera (horas): ${globalTotalTiempoPorHora_consolidacion.toFixed(2)} / ${totalOTs} = ${tiempoEsperaHoras.toFixed(2)}`);
                console.log(`  Tiempo de espera (minutos): ${tiempoEsperaHoras.toFixed(2)} * 60 = ${tiempoEspera.toFixed(2)} minutos`);
                console.log(`  Tiempo acumulado: ${tiempoAcumulado.toFixed(2)} minutos`);
                console.log('-----------------------------------');
                
                // Acumular para el total general
                totalTiempoEspera += tiempoEspera;
                
                // Añadir fila a la tabla con tiempo acumulado
                tableHtml += `
                <tr>
                    <td>${row.NUMERO_OT}</td>
                    <td>${tiempoAcumulado.toFixed(2)}</td>
                </tr>`;
            });
            
            // El TIEMPO DE ESPERA CONSOLIDACION (TEC) es el tiempo acumulado total del último registro
            // El PROMEDIO es el tiempo acumulado dividido entre el número de OTs
            const tiempoPromedioAcumulado = tiempoAcumulado / totalOTs;
            
            // Añadir filas de totales y promedios
            tableHtml += `
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <th colspan="1">TIEMPO DE ESPERA CONSOLIDACION (TEC)</th>
                        <th>${tiempoAcumulado.toFixed(2)}</th>
                    </tr>
                    <tr class="table-info">
                        <th>PROMEDIO</th>
                        <th>${tiempoPromedioAcumulado.toFixed(2)}</th>
                    </tr>
                    <tr class="table-light">
                        <th colspan="2" class="text-start"><small><strong>Fórmula:</strong> SUMA(TMP_X_HORA_CONSOLIDACION / CANTIDAD_TOTAL_OTS) * 60 / CANTIDAD_TOTAL_OTS</small></th>
                    </tr>
                </tfoot>
            </table>
            `;
            
            // Insertar la tabla en el contenedor
            $("#tabla_tiempo_cola_consolidacion").html(tableHtml);
            
            // Inicializar la tabla con DataTables
            $("#tblTiempoColaConsolidacion").DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: -1,  // Mostrar todos los registros
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al obtener datos de tiempo en cola:", error);
            console.log("Respuesta del servidor:", xhr.responseText);
            
            let errorMsg = error;
            try {
                // Intentar analizar si la respuesta es JSON
                const responseJson = JSON.parse(xhr.responseText);
                if (responseJson && responseJson.mensaje) {
                    errorMsg = responseJson.mensaje;
                }
            } catch (e) {
                // Si la respuesta no es JSON, usar el texto de respuesta
                if (xhr.responseText) {
                    // Limpiar cualquier HTML de la respuesta
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = xhr.responseText;
                    errorMsg = tempDiv.textContent || tempDiv.innerText || error;
                }
            }
            
            $("#tabla_tiempo_cola_consolidacion").html('<div class="alert alert-danger">Error al cargar los datos: ' + errorMsg + '</div>');
            // Mantener visible la información de consolidación que ya estaba cargada
        }
    });
}