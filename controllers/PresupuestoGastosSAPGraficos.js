// =============================================
// GRÁFICOS - PresupuestoGastosSAP (Highcharts)
// =============================================

/**
 * Consultar datos para gráficos
 */
async function consultarGraficos() {

    const tipo = $('#grafTipo').val();
    const organizacion = $('#grafOrganizacion').val();
    const oficinasSeleccionadas = $('#grafOficina').val();
    const anio = $('#grafAnio').val();
    const periodoDesde = $('#grafPeriodoDesde').val();
    const periodoHasta = $('#grafPeriodoHasta').val();

    let oficina = '0';
    if (Array.isArray(oficinasSeleccionadas) && oficinasSeleccionadas.length > 0) {
        if (oficinasSeleccionadas.includes('0')) {
            oficina = '0';
        } else {
            oficina = oficinasSeleccionadas.join(',');
        }
    }

    $('#contenedorGrafico').html('<div class="text-center py-5"><i class="fa fa-spinner fa-spin fa-3x"></i><p class="mt-3">Consultando datos...</p></div>');

    try {
        let op = 'ConsultarGraficos';
        if (tipo === '2') {
            op = 'ConsultarDesviacionNacional';
        } else if (tipo === '3') {
            op = 'ConsultarDesviacionesCentrosCostos';
        } else if (tipo === '4') {
            op = 'ConsultarRankingCentrosCostos';
        }

        if (tipo === '2') {
            $('#tituloGrafico').html('<i class="fa fa-chart-column"></i> Desviación nacional consolidada (base vs ajustada)');
        } else if (tipo === '3') {
            $('#tituloGrafico').html('<i class="fa fa-chart-column"></i> Desviaciones por centro de costos');
        } else if (tipo === '4') {
            $('#tituloGrafico').html('<i class="fa fa-ranking-star"></i> Ranking de centros de costo por desviación');
        } else {
            $('#tituloGrafico').html('<i class="fa fa-gauge-high"></i> Indicador de Cumplimiento General');
        }

        const params = new URLSearchParams({
            op: op,
            organizacion: organizacion,
            oficina: oficina,
            anio: anio,
            periodo_desde: periodoDesde,
            periodo_hasta: periodoHasta
        });

        const response = await fetch('../models/PresupuestoGastosSAPGraficos.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: params.toString()
        });

        const data = await response.json();
        console.log('[GRAFICOS] Respuesta:', data);
        if (data.debug) {
            console.log('[GRAFICOS] SQL:', data.debug.sql);
            console.log('[GRAFICOS] Error:', data.debug.error);
        }

        if (data.success) {
            if (tipo === '2') {
                renderizarDesviacionNacional(data.data);
            } else if (tipo === '3') {
                renderizarDesviacionesCentrosCostos(data.data);
            } else if (tipo === '4') {
                renderizarRankingCentrosCostos(data.data);
            } else {
                renderizarIndicadorCumplimiento(data.data);
            }
        } else {
            $('#contenedorGrafico').html('<div class="alert alert-danger">Error: ' + (data.error || 'No se pudieron obtener los datos') + '</div>');
        }

    } catch (error) {
        console.error('Error consultando gráficos:', error);
        $('#contenedorGrafico').html('<div class="alert alert-danger">Error al consultar los datos</div>');
    }
}

function renderizarDesviacionesCentrosCostos(data) {

    const items = (data && data.items) ? data.items : [];
    const periodoDesde = data ? data.periodo_desde : null;
    const periodoHasta = data ? data.periodo_hasta : null;
    const anio = data ? data.anio : null;

    $('#contenedorGrafico').empty();

    if (!items || items.length === 0) {
        $('#contenedorGrafico').html('<div class="alert alert-warning">No hay datos para los filtros seleccionados</div>');
        return;
    }

    const meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const rangoTexto = `${meses[parseInt(periodoDesde)]} a ${meses[parseInt(periodoHasta)]} ${anio}`;

    const categories = items.map(d => d.centro);
    const pres = items.map(d => (parseFloat(d.presupuesto) || 0));
    const ejec = items.map(d => (parseFloat(d.ejecutado) || 0));

    const pctData = items.map(d => {
        const pct = (parseFloat(d.indicador) || 0);
        let color = '#198754';
        if (pct > 90 && pct <= 100) {
            color = '#fd7e14';
        } else if (pct > 100) {
            color = '#dc3545';
        }

        return {
            y: pct,
            marker: {
                enabled: true,
                radius: 4,
                fillColor: color,
                lineColor: color
            }
        };
    });

    Highcharts.chart('contenedorGrafico', {
        chart: {
            zoomType: 'x'
        },
        title: {
            text: `Desviaciones por centro de costos - ${rangoTexto}`
        },
        xAxis: {
            type: 'category',
            categories: categories,
            crosshair: true,
            labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        yAxis: [{
            title: { text: 'Valor en pesos' },
            labels: {
                formatter: function () {
                    return '$' + Highcharts.numberFormat(this.value, 0);
                }
            }
        }, {
            title: { text: 'Indicador de ejecución (%)' },
            labels: {
                formatter: function () {
                    return Highcharts.numberFormat(this.value, 0) + '%';
                }
            },
            opposite: true
        }],
        tooltip: {
            shared: true,
            formatter: function () {

                const cat = (this.points && this.points.length > 0)
                    ? (this.points[0].category ?? this.points[0].key)
                    : (categories && typeof this.x === 'number' ? categories[this.x] : this.x);

                let s = `<b>${cat}</b><br/>`;
                (this.points || []).forEach(p => {
                    if (p.series.type === 'spline') {
                        s += `<span style="color:${p.color}">●</span> ${p.series.name}: <b>${Highcharts.numberFormat(p.y, 1)}%</b><br/>`;
                    } else {
                        s += `<span style="color:${p.color}">●</span> ${p.series.name}: <b>$${Highcharts.numberFormat(p.y, 0)}</b><br/>`;
                    }
                });
                return s;
            }
        },
        plotOptions: {
            column: {
                grouping: true,
                borderWidth: 0
            }
        },
        series: [
            { name: 'Presupuesto inicial', type: 'column', data: pres, color: '#0d6efd' },
            { name: 'Ejecutado real', type: 'column', data: ejec, color: '#fd7e14' },
            {
                name: 'Indicador ejecución',
                type: 'spline',
                yAxis: 1,
                data: pctData,
                color: '#6c757d',
                dashStyle: 'Dash',
                marker: { enabled: true }
            }
        ],
        credits: { enabled: false }
    });
}

function renderizarDesviacionNacional(data) {
    const items = (data && data.items) ? data.items : [];
    const periodoDesde = data ? data.periodo_desde : null;
    const periodoHasta = data ? data.periodo_hasta : null;
    const anio = data ? data.anio : null;

    $('#contenedorGrafico').empty();

    if (!items || items.length === 0) {
        $('#contenedorGrafico').html('<div class="alert alert-warning">No hay datos para los filtros seleccionados</div>');
        return;
    }

    const meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const rangoTexto = `${meses[parseInt(periodoDesde)]} a ${meses[parseInt(periodoHasta)]} ${anio}`;

    const oficinasSel = $('#grafOficina').val() || [];
    const mostrarAgrupadoOrg = !Array.isArray(oficinasSel) || oficinasSel.length === 0 || oficinasSel.includes('0');
    const orgSel = $('#grafOrganizacion').val();
    const orgNombre = (orgSel === '1') ? 'MULTIDROGAS' : (orgSel === '2') ? 'ROMA' : 'NACIONAL';

    let categories = [];
    let base = [];
    let ajustada = [];

    if (mostrarAgrupadoOrg) {
        const sumBase = items.reduce((acc, d) => acc + ((parseFloat(d.desviacion_base) || 0) / 1000000), 0);
        const sumAjust = items.reduce((acc, d) => acc + ((parseFloat(d.desviacion_ajustada) || 0) / 1000000), 0);
        categories = [orgNombre];
        base = [sumBase];
        ajustada = [sumAjust];
    } else {
        categories = items.map(d => d.oficina_nombre || d.oficina);
        base = items.map(d => ((parseFloat(d.desviacion_base) || 0) / 1000000));
        ajustada = items.map(d => ((parseFloat(d.desviacion_ajustada) || 0) / 1000000));
    }

    const diferencia = base.map((b, i) => b - (ajustada[i] || 0));

    Highcharts.chart('contenedorGrafico', {
        chart: {
            type: 'column'
        },
        title: {
            text: mostrarAgrupadoOrg
                ? `Desviación nacional consolidada (millones) - ${orgNombre} - ${rangoTexto}`
                : `Desviación nacional consolidada (millones) - ${rangoTexto}`
        },

        xAxis: {
            categories: categories,
            crosshair: true
        },
        yAxis: [{
            title: {
                text: 'Desviación (millones)'
            },
            labels: {
                formatter: function () {
                    return Highcharts.numberFormat(this.value, 0);
                }
            }
        }, {
            title: {
                text: 'Diferencia (millones)'
            },
            labels: {
                formatter: function () {
                    return Highcharts.numberFormat(this.value, 0);
                }
            },
            opposite: true
        }],
        tooltip: {
            shared: true,
            valueDecimals: 2,
            valueSuffix: ' M'
        },
        plotOptions: {
            column: {
                grouping: true,
                borderWidth: 0
            }
        },
        series: [
            { name: 'Desviación base', type: 'column', data: base, color: '#0d6efd' },
            { name: 'Desviación ajustada', type: 'column', data: ajustada, color: '#dc3545' },
            {
                name: 'Diferencia (base - ajustada)',
                type: 'spline',
                yAxis: 1,
                data: diferencia,
                color: '#198754',
                marker: { enabled: true, radius: 3 },
                tooltip: { valueSuffix: ' M' }
            }
        ],
        credits: { enabled: false }
    });
}

/**
 * Renderizar indicador de cumplimiento con semáforo usando Highcharts
 */
function renderizarIndicadorCumplimiento(data) {

    const cumplimiento = data.cumplimiento;
    const ejecutado = data.ejecutado;
    const presupuestado = data.presupuestado;
    const periodoDesde = data.periodo_desde;
    const periodoHasta = data.periodo_hasta;
    const anio = data.anio;

    let color, estado;
    if (cumplimiento <= 90) {
        color = '#28a745';
        estado = 'ÓPTIMO';
    } else if (cumplimiento <= 100) {
        color = '#ffc107';
        estado = 'PRECAUCIÓN';
    } else {
        color = '#dc3545';
        estado = 'SOBREGASTO';
    }

    $('#contenedorGrafico').empty();

    const max = 150;
    const value = Math.min(parseFloat(cumplimiento) || 0, max);
    const meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const rangoTexto = `${meses[parseInt(periodoDesde)]} a ${meses[parseInt(periodoHasta)]} ${anio}`;

    const infoHtml = `
        <div class="row">
            <div class="col-md-5">
                <div id="hcGauge" style="height: 320px;"></div>
            </div>
            <div class="col-md-7">
                <div class="row text-center mt-3">
                    <div class="col-6">
                        <div class="border rounded p-3 bg-light">
                            <h6 class="text-muted mb-1">Ejecutado</h6>
                            <h4 class="text-primary mb-0">$${formatearNumero(ejecutado)}</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 bg-light">
                            <h6 class="text-muted mb-1">Presupuestado</h6>
                            <h4 class="text-success mb-0">$${formatearNumero(presupuestado)}</h4>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <span class="badge bg-secondary fs-6">
                        <i class="fa fa-calendar"></i> ${rangoTexto}
                    </span>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-center gap-3">
                        <span class="badge" style="background-color: #28a745;">≤90% Óptimo</span>
                        <span class="badge" style="background-color: #ffc107; color: #000;">90-100% Precaución</span>
                        <span class="badge" style="background-color: #dc3545;">>100% Sobregasto</span>
                    </div>
                </div>
            </div>
        </div>
    `;

    $('#contenedorGrafico').html(infoHtml);

    Highcharts.chart('hcGauge', {
        chart: {
            type: 'solidgauge'
        },
        title: {
            text: null
        },
        pane: {
            center: ['50%', '60%'],
            size: '100%',
            startAngle: -90,
            endAngle: 90,
            background: {
                backgroundColor: '#e9ecef',
                innerRadius: '60%',
                outerRadius: '100%',
                shape: 'arc'
            }
        },
        tooltip: {
            enabled: false
        },
        yAxis: {
            min: 0,
            max: max,
            stops: [
                [0.6, '#28a745'],
                [0.6667, '#ffc107'],
                [1, '#dc3545']
            ],
            lineWidth: 0,
            tickWidth: 0,
            minorTickInterval: null,
            tickAmount: 2,
            title: {
                y: -70,
                text: estado
            },
            labels: {
                y: 16
            }
        },
        plotOptions: {
            solidgauge: {
                dataLabels: {
                    y: 5,
                    borderWidth: 0,
                    useHTML: true,
                    format: '<div style="text-align:center"><span style="font-size:36px">{y:.1f}%</span></div>'
                }
            }
        },
        series: [{
            name: 'Cumplimiento',
            data: [value]
        }],
        credits: { enabled: false }
    });
}

function formatearNumero(numero) {
    return new Intl.NumberFormat('es-CO', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(numero);
}

// Oficinas para gráficos
$(document).off('change', '#grafOrganizacion').on('change', '#grafOrganizacion', function() {

    const org = $(this).val();
    let opciones = '<option value="0">Todas</option>';

    if (org === '1') {
        opciones += '<option value="1100">1100 - MONTERIA</option>';
        opciones += '<option value="1200">1200 - CARTAGENA</option>';
    } else if (org === '2') {
        opciones += '<option value="2100">2100 - MEDELLIN</option>';
        opciones += '<option value="2200">2200 - BOGOTA</option>';
        opciones += '<option value="2300">2300 - CALI</option>';
        opciones += '<option value="2400">2400 - BQUILLA</option>';
    }

    $('#grafOficina').html(opciones);
});

// Si el usuario selecciona "Todas" en multiselect, limpiar las demás
$(document).off('change', '#grafOficina').on('change', '#grafOficina', function() {
    const vals = $(this).val() || [];
    if (Array.isArray(vals) && vals.includes('0') && vals.length > 1) {
        $(this).val(['0']);
    }
});

/**
 * Renderizar Gráfica 4: Ranking de centros de costo por desviación
 */
function renderizarRankingCentrosCostos(data) {
    const items = (data && data.items) ? data.items : [];
    const periodoDesde = data ? data.periodo_desde : null;
    const periodoHasta = data ? data.periodo_hasta : null;
    const anio = data ? data.anio : null;

    $('#contenedorGrafico').empty();

    if (!items || items.length === 0) {
        $('#contenedorGrafico').html('<div class="alert alert-warning">No hay datos para los filtros seleccionados</div>');
        return;
    }

    const meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const rangoTexto = `${meses[parseInt(periodoDesde)]} a ${meses[parseInt(periodoHasta)]} ${anio}`;

    // Limitar a top 20 centros con mayor desviación
    const topItems = items.slice(0, 20);
    
    console.log('[RANKING] Items recibidos:', items.length);
    console.log('[RANKING] Primer item:', items[0]);

    const categories = topItems.map(d => d.centro_costo);
    console.log('[RANKING] Categories:', categories);
    const desviaciones = topItems.map(d => {
        const desv = parseFloat(d.desviacion) || 0;
        return {
            y: desv / 1000000, // Convertir a millones
            color: desv > 0 ? '#dc3545' : '#198754' // Rojo si sobregasto, verde si ahorro
        };
    });

    Highcharts.chart('contenedorGrafico', {
        chart: {
            type: 'bar',
            height: Math.max(500, topItems.length * 25)
        },
        title: {
            text: `Ranking de centros de costo por desviación - ${rangoTexto}`
        },
        subtitle: {
            text: 'Top 20 centros con mayor desviación del presupuesto inicial (en millones)'
        },
        xAxis: {
            type: 'category',
            categories: categories,
            title: {
                text: 'Centro de Costo'
            },
            labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        yAxis: {
            title: {
                text: 'Desviación (millones)'
            },
            labels: {
                formatter: function () {
                    return Highcharts.numberFormat(this.value, 1) + ' M';
                }
            },
            plotLines: [{
                value: 0,
                color: '#666',
                width: 2,
                zIndex: 4
            }]
        },
        tooltip: {
            formatter: function () {
                const desv = this.y;
                const desvPesos = desv * 1000000;
                const item = topItems[this.point.index];
                const ejecutado = parseFloat(item.ejecutado) || 0;
                const presupuesto = parseFloat(item.presupuesto_inicial) || 0;
                const pctDesv = presupuesto !== 0 ? ((ejecutado - presupuesto) / presupuesto * 100) : 0;
                
                // Usar category en lugar de this.x para obtener el nombre del centro
                const centroCosto = this.point.category || item.centro_costo || this.x;
                
                return `<b>${centroCosto}</b><br/>` +
                       `Desviación: <b>$${Highcharts.numberFormat(desvPesos, 0)}</b><br/>` +
                       `Presupuesto: <b>$${Highcharts.numberFormat(presupuesto, 0)}</b><br/>` +
                       `Ejecutado: <b>$${Highcharts.numberFormat(ejecutado, 0)}</b><br/>` +
                       `% Desviación: <b>${Highcharts.numberFormat(pctDesv, 1)}%</b>`;
            }
        },
        plotOptions: {
            bar: {
                dataLabels: {
                    enabled: true,
                    formatter: function () {
                        return Highcharts.numberFormat(this.y, 1) + ' M';
                    }
                }
            }
        },
        legend: {
            enabled: false
        },
        series: [{
            name: 'Desviación',
            data: desviaciones,
            colorByPoint: true
        }],
        credits: { enabled: false }
    });
}

// Exponer para onclick="consultarGraficos()" en la vista
window.consultarGraficos = consultarGraficos;

// Inicializar oficinas al cargar la vista
$(function() {
    if ($('#grafOrganizacion').length) {
        $('#grafOrganizacion').trigger('change');
    }
});