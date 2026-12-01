let hot;
let label_informe;
let tipo_grafico = "MES"; // Valor inicial
/**
 * Controlador simplificado para restricciones de usuario en Estado de Resultados
 */

// Configuración de usuarios con restricciones específicas
const userRestrictions = {
    'MSANTANAB': {
        organizacion: '2000',
        oficina: '2400',
        organizacionLabel: 'ROMA',
        oficinaLabel: 'BARRANQUILLA'
    },
    'KPACHECOB': {
        organizacion: '1000',
        oficina: '1200',
        organizacionLabel: 'MULTIDROGAS',
        oficinaLabel: 'CARTAGENA'
    },
    'MCARRENOC': {
        organizacion: '2000',
        oficina: '2200',
        organizacionLabel: 'ROMA',
        oficinaLabel: 'BOGOTA'
    },
    'CGARZON': {
        organizacion: '2000',
        oficina: '2300',
        organizacionLabel: 'ROMA',
        oficinaLabel: 'CALI'
    }
};


/**
 * EstadoResultado Controller Simplificado
 */
const EstadoResultado = {
    /**
     * Inicializar restricciones de usuario
     */
    init() {
        this.applyUserRestrictions();
    },

    /**
     * Aplicar restricciones según el usuario actual
     */
    applyUserRestrictions() {
        const usuario = $('#Usuario').val()?.trim();
    
        if (userRestrictions[usuario]) {
            const restriction = userRestrictions[usuario];
    
            this.restrictOrganizacion(restriction.organizacion, restriction.organizacionLabel);
    
            setTimeout(() => {
                this.restrictOficina(restriction.oficina, restriction.oficinaLabel);
            }, 100);
        }
    },    

    /**
     * Restringir opciones de organización
     */
    restrictOrganizacion(restrictedOrg, organizacionLabel) {
        const $organizacion = $('#organizacion');
        if ($organizacion.length === 0) return;

        $organizacion.empty();
        $organizacion.append($('<option>', {
            value: restrictedOrg,
            text: organizacionLabel,
            selected: true
        }));
    },

    /**
     * Restringir opciones de oficina
     */
    restrictOficina(restrictedOfc, oficinaLabel) {
        const $oficina = $('#oficina');
        if ($oficina.length === 0) return;

        $oficina.empty();
        $oficina.append($('<option>', {
            value: restrictedOfc,
            text: oficinaLabel,
            selected: true
        }));
    }
};

// Inicializar cuando el DOM esté listo
$(document).ready(function() {
    EstadoResultado.init();
});

// También inicializar después de que Ajax cargue contenido dinámico
$(document).on('load', function() {
    EstadoResultado.init();
});

// Exportar para uso global si es necesario
window.EstadoResultado = EstadoResultado;
Handsontable.renderers.registerRenderer("monedaRenderer", function (instance, td, row, col, prop, value, cellProperties) {
    const formatearMoneda = (valor) => {
        return new Intl.NumberFormat("es-CO", { style: "currency", currency: "COP", minimumFractionDigits: 0 }).format(valor);
    };

    td.innerHTML = formatearMoneda(value || 0);
    td.style.color = value < 0 ? "red" : "black";
    td.style.fontWeight = "bold";
});

const calcularValoresFinancieros = (data) => {
   //   const getSaldo = (grupo) => Math.abs(data.find(item => item.GRUPO_CUENTA == grupo)?.SALDO_ACTUAL || 0);
        const getSaldo = (grupo) => (data.find(item => item.GRUPO_CUENTA == grupo)?.SALDO_ACTUAL || 0);
        const sumarSaldo = (filtro) => data
        .filter(item => String(item.GRUPO_CUENTA).startsWith(filtro))
        .reduce((sum, item) => sum + (item.SALDO_ACTUAL || 0), 0); 
   //   .reduce((sum, item) => sum + Math.abs(item.SALDO_ACTUAL || 0), 0);

  const ventasNetas = getSaldo(4135) - getSaldo(4175);
  const ingresostelef = getSaldo(4210410501);
  console.log(ingresostelef)
  const utilidadBruta = ventasNetas + ingresostelef - getSaldo(6135);
  const gastosAdministrativos = sumarSaldo("51");
  const gastosVentas = sumarSaldo("52");
  const utilidadOperativa = utilidadBruta - gastosAdministrativos - gastosVentas;
  const otrosIngresos = sumarSaldo("42")-ingresostelef;
  const otrosGastos = sumarSaldo("53");
  const utilidadNeta = utilidadOperativa + otrosIngresos - otrosGastos;
 
  return { ventasNetas, utilidadBruta, gastosAdministrativos, gastosVentas, utilidadOperativa, otrosIngresos, otrosGastos, utilidadNeta };
};
// Función para formatear números como pesos colombianos
function formatCOP(number) {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(number);
}

// Función principal que crea gráfica y tabla
// Función principal que crea gráfica y tabla
function createChartAndTable(resp) {
    // Limpiar contenedores anteriores
    $('#grafica1').html('');
    $('#grafica2').html('');
    $('#grafica3').html('');
    $('#grafica4').html('');
    $('#grafica5').html('');
    $('#grafica6').html('');
    $('#grafica7').html('');
    $('#grafica8').html('');
    $('#grafica9').html('');
    $('#tablaPivot').html('');
    $('#tablaPivot2').html('');

    // Procesar datos para Highcharts (gráfica 1 y tabla)
    const categories = resp.map(item => `${item.MesLetras} ${item.Semana}`); 
    const gastosAdministrativos = resp.map(item => parseFloat(item.Gastos_Administrativos));
    const ventaNeta = resp.map(item => parseFloat(item.Venta_Neta));
    const IngresosTeleferias = resp.map(item => parseFloat(item.IngresosTeleferias));

    // Calcular la participación de gastos administrativos sobre venta neta (en porcentaje)
    const participacionGastos = resp.map(item => {
        const vn = parseFloat(item.Venta_Neta);
        return vn !== 0 ? (parseFloat(item.Gastos_Administrativos) / vn * 100) : 0;
    });
    // Calcular la variación semanal de los Gastos Administrativos
    const variacionGastosAdministrativos = gastosAdministrativos.map((valor, index) => {
        if (index === 0) return 0; // Primera semana, sin variación
        const anterior = gastosAdministrativos[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });

    // Calcular la variación semanal de la Participación de Gastos Administrativos
    const variacionParticipacionGastos = participacionGastos.map((valor, index) => {
        if (index === 0) return 0; // Primera semana sin variación
        const anterior = participacionGastos[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    // Calcular variación semanal para Venta Neta (grafica1)
    const variacionVenta = ventaNeta.map((valor, index) => {
        if (index === 0) return 0; // Primera semana no tiene variación
        const anterior = ventaNeta[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });  
    if(tipo_grafico =='SEMANA'){ label_informe='Semana';}else {label_informe='Mes';}
    // Crear gráfica Highcharts en grafica1
    console.log(categories[0]);Highcharts.chart('grafica1', {
        chart: { 
            type: 'column',
            zoomType: 'xy',     
            height: window.innerHeight * 0.8 // Ajusta la altura a 80% del tamaño de la pantalla
        },
        title: { text: 'Análisis de Resultados por ' + label_informe },
        xAxis: {
            categories: categories,
            crosshair: true,
            title: { text: 'Periodo (Mes - ' + label_informe + ')' }
        },
        yAxis: [{
            title: { text: 'Valores COP' },
            labels: {
                formatter: function() {
                    return formatCOP(this.value).replace('COP', '');
                }
            }
        }, {
            title: { text: 'Variación (%)' },
            labels: {
                format: '{value}%'
            },
            opposite: true
        }],
        tooltip: {
            shared: true,
            formatter: function() {
                let tooltip = `<b>${categories[this.x]}</b><table>`;
                this.points.forEach(point => {
                    const valor = point.series.name === 'Variación Venta' 
                        ? `${point.y.toFixed(2)}%` 
                        : formatCOP(point.y);
                    tooltip += `
                        <tr>
                            <td style="color:${point.color}">●</td>
                            <td style="text-align:left">${point.series.name}:</td>
                            <td style="text-align:right; padding-left:10px">
                                ${valor}
                            </td>
                        </tr>`;
                });
                return tooltip + '</table>';
            }
        },
        series: [{
            name: 'Venta Neta',
            data: ventaNeta,
            color: '#7CB5EC',
            yAxis: 0,
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return formatCOP(this.y);
                },
                inside: true,
                rotation: 0, // Texto en vertical
                verticalAlign: 'middle',
                align: 'center',
                style: {
                    fontSize: '14px', // Aumenta el tamaño de fuente aquí
                    fontWeight: 'bold',
                    color: 'white'
                }
            }
        }, {
            name: 'Variación Venta',
            type: 'line',
            data: variacionVenta,
            color: '#FF0000',
            marker: { symbol: 'diamond' },
            yAxis: 1,
            tooltip: {
                valueDecimals: 2,
                valueSuffix: '%'
            },
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px', // Aumenta el tamaño de fuente aquí
                    fontWeight: 'bold'
                }
            }
        }]
    });
    
    
    // Crear la gráfica nueva en grafica2: Utilidad Bruta y su variación semanal
    // Extraer la serie de Utilidad Bruta
    const utilidadBruta = resp.map(item => parseFloat(item.Utilidad_Bruta));
    // Calcular variación semanal para Utilidad Bruta
    const variacionUtilidadBruta = utilidadBruta.map((valor, index) => {
        if (index === 0) return 0; // primera semana sin variación
        const anterior = utilidadBruta[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    Highcharts.chart('grafica2', {
        chart: {
            zoomType: 'xy',
            height: window.innerHeight * 0.8 // Ajusta la altura a 80% del tamaño de la pantalla
        },
        title: {
            text: 'Utilidad Bruta ' + label_informe + ' y Variación'
        },
        xAxis: {
            categories: categories,
            crosshair: true,
            title: { text: 'Periodo (Mes - ' + label_informe + ')' }
        },
        yAxis: [{
            title: { text: 'Utilidad Bruta (COP)' },
            labels: {
                formatter: function() {
                    return formatCOP(this.value).replace('COP', '');
                }
            }
        }, {
            title: { text: 'Variación (%)' },
            opposite: true,
            labels: {
                format: '{value}%'
            }
        }],
        tooltip: {
            shared: true,
            formatter: function() {
                let tooltip = `<b>${categories[this.x]}</b><table>`;
                this.points.forEach(point => {
                    let valor;
                    if (point.series.name === 'Variación Utilidad Bruta') {
                        valor = `${point.y.toFixed(2)}%`;
                    } else {
                        valor = formatCOP(point.y);
                    }
                    tooltip += `
                        <tr>
                            <td style="color:${point.color}">●</td>
                            <td style="text-align:left">${point.series.name}:</td>
                            <td style="text-align:right; padding-left:10px">
                                ${valor}
                            </td>
                        </tr>`;
                });
                return tooltip + '</table>';
            }
        },
        series: [{
            name: 'Utilidad Bruta',
            type: 'column',
            data: utilidadBruta,
            color: '#7CB5EC',
            tooltip: { valuePrefix: '$' },
            yAxis: 0,
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return formatCOP(this.y);
                },
                inside: true,          // Coloca el texto dentro de la barra
                rotation: 0,         // Texto en vertical
                verticalAlign: 'middle', // Centrado en la barra
                align: 'center',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold',
                    color: 'white'      // Para que sea visible sobre la barra
                }
            }
        }, {
            name: 'Variación Utilidad Bruta',
            type: 'spline',
            data: variacionUtilidadBruta,
            color: '#FF9900',
            marker: { symbol: 'circle' },
            tooltip: { valueSuffix: '%' },
            yAxis: 1,
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',    // Redondea a 2 decimales y agrega '%'
                align: 'center',
                verticalAlign: 'top',  // Coloca el texto arriba del punto
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });

// Crear la gráfica en el div 'grafica3'
Highcharts.chart('grafica3', {
    chart: {
        zoomType: 'xy',
        height: window.innerHeight * 0.8 // Ajusta la altura a 80% del tamaño de la pantalla
    },
    title: {
        text: 'Evolución y Participación de Gastos Administrativos'
    },
    xAxis: {
        categories: categories,
        crosshair: true,
        title: {
            text: 'Periodo (Mes - ' + label_informe + ')'
        }
    },
    yAxis: [{
        title: {
            text: 'Variación Gastos Administrativos (%)'
        },
        labels: {
            format: '{value}%'
        }
    }, {
        title: {
            text: 'Variación Participación (%)'
        },
        opposite: true,
        labels: {
            format: '{value}%'
        }
    }],
    tooltip: {
        shared: true,
        formatter: function() {
            let tooltip = `<b>${categories[this.x]}</b><table>`;
            this.points.forEach(point => {
                tooltip += `
                    <tr>
                        <td style="color:${point.color}">●</td>
                        <td style="text-align:left">${point.series.name}:</td>
                        <td style="text-align:right; padding-left:10px">${point.y.toFixed(2)}%</td>
                    </tr>`;
            });
            return tooltip + '</table>';
        }
    },
    series: [{
        name: 'Variación Gastos Administrativos',
        type: 'spline',
        data: variacionGastosAdministrativos,
        yAxis: 0,
        tooltip: {
            valueSuffix: '%'
        },
        marker: {
            symbol: 'circle'
        },
        color: '#FF9900',
        dataLabels: {
            enabled: true,
            format: '{y:.2f}%',  // Redondeado a 2 decimales y con %
            align: 'center',
            verticalAlign: 'top', // Coloca el valor arriba del punto
            style: {
                fontSize: '14px',
                fontWeight: 'bold'
            }
        }
    }, {
        name: 'Variación Participación Gastos Administrativos',
        type: 'spline',
        data: variacionParticipacionGastos,
        yAxis: 1,
        tooltip: {
            valueSuffix: '%'
        },
        marker: {
            symbol: 'diamond'
        },
        color: '#00CCFF',
        dataLabels: {
            enabled: true,
            format: '{y:.2f}%',  // Redondeado a 2 decimales y con %
            align: 'center',
            verticalAlign: 'top', // Coloca el valor arriba del punto
            style: {
                fontSize: '14px',
                fontWeight: 'bold'
            }
        }
    }]
});


    // ================================
    // Gráfica 4: Evolución y Participación de Gastos de Ventas
    // ================================
    const gastosVentas = resp.map(item => parseFloat(item.Gastos_Ventas));
    const variacionGastosVentas = gastosVentas.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = gastosVentas[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    const participacionGastosVentas = resp.map(item => {
        const vn = parseFloat(item.Venta_Neta);
        return vn !== 0 ? (parseFloat(item.Gastos_Ventas) / vn * 100) : 0;
    });
    const variacionParticipacionGastosVentas = participacionGastosVentas.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = participacionGastosVentas[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    Highcharts.chart('grafica4', {
        chart: { 
            zoomType: 'xy',
            height: window.innerHeight * 0.8  
        },
        title: { text: 'Evolución y Participación de Gastos de Ventas' },
        xAxis: { 
            categories: categories, 
            crosshair: true, 
            title: { text: 'Periodo (Mes - ' + label_informe + ')' } 
        },
        yAxis: [{
            title: { text: 'Variación Gastos de Ventas (%)' },
            labels: { format: '{value}%' }
        }, {
            title: { text: 'Variación Participación (%)' },
            opposite: true,
            labels: { format: '{value}%' }
        }],
        tooltip: { shared: true },
        series: [{
            name: 'Variación Gastos de Ventas',
            type: 'spline',
            data: variacionGastosVentas,
            yAxis: 0,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'circle' },
            color: '#FF9900',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',  // Redondea a 2 decimales y agrega el símbolo '%'
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }, {
            name: 'Variación Participación Gastos Ventas',
            type: 'spline',
            data: variacionParticipacionGastosVentas,
            yAxis: 1,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'diamond' },
            color: '#00CCFF',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });
    

    // ================================
    // Gráfica 5: Utilidad Operativa
    // ================================
    const utilidadOperativa = resp.map(item => parseFloat(item.UtilidadOperativa));
    const variacionUtilidadOperativa = utilidadOperativa.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = utilidadOperativa[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    Highcharts.chart('grafica5', {
        chart: { 
            zoomType: 'xy',
            height: window.innerHeight * 0.8
        },
        title: { text: 'Utilidad Operativa ' + label_informe + ' y Variación' },
        xAxis: { 
            categories: categories, 
            crosshair: true, 
            title: { text: 'Periodo (Mes - ' + label_informe + ')' } 
        },
        yAxis: [{
            title: { text: 'Utilidad Operativa (COP)' },
            labels: { 
                formatter: function() { 
                    return formatCOP(this.value).replace('COP',''); 
                } 
            }
        }, {
            title: { text: 'Variación (%)' },
            opposite: true,
            labels: { format: '{value}%' }
        }],
        tooltip: { shared: true },
        series: [{
            name: 'Utilidad Operativa',
            type: 'column',
            data: utilidadOperativa,
            yAxis: 0,
            tooltip: { valuePrefix: '$' },
            color: '#7CB5EC',
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return formatCOP(this.y);
                },
                inside: true,
                rotation: 0,       // Texto en vertical
                verticalAlign: 'middle',
                align: 'center',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold',
                    color: 'white'
                }
            }
        }, {
            name: 'Variación Utilidad Operativa',
            type: 'spline',
            data: variacionUtilidadOperativa,
            yAxis: 1,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'circle' },
            color: '#FF0000',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });
    
    // ================================
    // Gráfica 6: Otros Ingresos
    // ================================
    const otrosIngresos = resp.map(item => parseFloat(item.OtrosIngresos));
    const variacionOtrosIngresos = otrosIngresos.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = otrosIngresos[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    const participacionOtrosIngresos = resp.map(item => {
        const vn = parseFloat(item.Venta_Neta);
        return vn !== 0 ? (parseFloat(item.OtrosIngresos) / vn * 100) : 0;
    });
    const variacionParticipacionOtrosIngresos = participacionOtrosIngresos.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = participacionOtrosIngresos[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    Highcharts.chart('grafica6', {
        chart: { 
            zoomType: 'xy',
            height: window.innerHeight * 0.8
        },
        title: { text: 'Evolución y Participación de Otros Ingresos' },
        xAxis: { 
            categories: categories, 
            crosshair: true, 
            title: { text: 'Periodo (Mes - ' + label_informe + ')' } 
        },
        yAxis: [{
            title: { text: 'Variación Otros Ingresos (%)' },
            labels: { format: '{value}%' }
        }, {
            title: { text: 'Variación Participación (%)' },
            opposite: true,
            labels: { format: '{value}%' }
        }],
        tooltip: { shared: true },
        series: [{
            name: 'Variación Otros Ingresos',
            type: 'spline',
            data: variacionOtrosIngresos,
            yAxis: 0,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'circle' },
            color: '#FF9900',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',  // Redondea a 2 decimales y agrega %
                align: 'center',
                verticalAlign: 'top', // Coloca el valor arriba del punto
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }, {
            name: 'Variación Participación Otros Ingresos',
            type: 'spline',
            data: variacionParticipacionOtrosIngresos,
            yAxis: 1,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'diamond' },
            color: '#00CCFF',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',
                align: 'center',
                verticalAlign: 'top', // Coloca el valor arriba del punto
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });
    

    // ================================
    // Gráfica 7: Otros Gastos
    // ================================
    const otrosGastos = resp.map(item => parseFloat(item.OtrosGastos));
    const variacionOtrosGastos = otrosGastos.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = otrosGastos[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    const participacionOtrosGastos = resp.map(item => {
        const vn = parseFloat(item.Venta_Neta);
        return vn !== 0 ? (parseFloat(item.OtrosGastos) / vn * 100) : 0;
    });
    const variacionParticipacionOtrosGastos = participacionOtrosGastos.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = participacionOtrosGastos[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    Highcharts.chart('grafica7', {
        chart: { 
            zoomType: 'xy',
            height: window.innerHeight * 0.8
        },
        title: { text: 'Evolución y Participación de Otros Gastos' },
        xAxis: { 
            categories: categories, 
            crosshair: true, 
            title: { text: 'Periodo (Mes - ' + label_informe + ')' } 
        },
        yAxis: [{
            title: { text: 'Variación Otros Gastos (%)' },
            labels: { format: '{value}%' }
        }, {
            title: { text: 'Variación Participación (%)' },
            opposite: true,
            labels: { format: '{value}%' }
        }],
        tooltip: { shared: true },
        series: [{
            name: 'Variación Otros Gastos',
            type: 'spline',
            data: variacionOtrosGastos,
            yAxis: 0,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'circle' },
            color: '#FF9900',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',  // Muestra el valor con 2 decimales y el símbolo '%'
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }, {
            name: 'Variación Participación Otros Gastos',
            type: 'spline',
            data: variacionParticipacionOtrosGastos,
            yAxis: 1,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'diamond' },
            color: '#00CCFF',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });
    

    // ================================
    // Gráfica 8: Utilidad Neta
    // ================================
    const utilidadNeta = resp.map(item => parseFloat(item.UtilidadNeta));
    const variacionUtilidadNeta = utilidadNeta.map((valor, index) => {
        if (index === 0) return 0;
        const anterior = utilidadNeta[index - 1];
        return anterior !== 0 ? ((valor - anterior) / anterior * 100) : 0;
    });
    Highcharts.chart('grafica8', {
        chart: { 
            zoomType: 'xy',
            height: window.innerHeight * 0.8
        },
        title: { text: 'Utilidad Neta ' + label_informe + ' y Variación' },
        xAxis: { 
            categories: categories, 
            crosshair: true, 
            title: { text: 'Periodo (Mes - ' + label_informe + ')' } 
        },
        yAxis: [{
            title: { text: 'Utilidad Neta (COP)' },
            labels: { 
                formatter: function() { 
                    return formatCOP(this.value).replace('COP',''); 
                } 
            }
        }, {
            title: { text: 'Variación (%)' },
            opposite: true,
            labels: { format: '{value}%' }
        }],
        tooltip: { shared: true },
        series: [{
            name: 'Utilidad Neta',
            type: 'column',
            data: utilidadNeta,
            yAxis: 0,
            tooltip: { valuePrefix: '$' },
            color: '#7CB5EC',
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return formatCOP(this.y);
                },
                inside: true,
                rotation: 0,
                verticalAlign: 'middle',
                align: 'center',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold',
                    color: 'white'
                }
            }
        }, {
            name: 'Variación Utilidad Neta',
            type: 'spline',
            data: variacionUtilidadNeta,
            yAxis: 1,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'circle' },
            color: '#FF0000',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%',
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });
    

    // ================================
    // Gráfica 9: EBITDA y Margen EBITDA
    // Se asume que en resp existen campos: UtilidadOperativa, Amortizacion y Depreciacion
    // ================================
    const utilidadOperativaData = resp.map(item => parseFloat(item.UtilidadOperativa));
    const amortizacion = resp.map(item => parseFloat(item.Amortizacion) || 0);
    const depreciacion = resp.map(item => parseFloat(item.Depreciacion) || 0);
    const EBITDA = utilidadOperativaData.map((uo, index) => uo + amortizacion[index] + depreciacion[index]);
    const margenEBITDA = EBITDA.map((ebitda, index) => {
        const vn = parseFloat(resp[index].Venta_Neta);
        return vn !== 0 ? (ebitda / vn * 100) : 0;
    });
    Highcharts.chart('grafica9', {
        chart: { 
            zoomType: 'xy',
            height: window.innerHeight * 0.8
        },
        title: { text: 'EBITDA y Margen EBITDA' },
        xAxis: { 
            categories: categories, 
            crosshair: true, 
            title: { text: 'Periodo (Mes - ' + label_informe + ')' } 
        },
        yAxis: [{
            title: { text: 'EBITDA (COP)' },
            labels: { 
                formatter: function() { 
                    return formatCOP(this.value).replace('COP',''); 
                } 
            }
        }, {
            title: { text: 'Margen EBITDA (%)' },
            opposite: true,
            labels: { format: '{value}%' }
        }],
        tooltip: { shared: true },
        series: [{
            name: 'EBITDA',
            type: 'spline',
            data: EBITDA,
            yAxis: 0,
            tooltip: { valuePrefix: '$' },
            marker: { symbol: 'circle' },
            color: '#7CB5EC',
            dataLabels: {
                enabled: true,
                formatter: function() {
                    return formatCOP(this.y);
                },
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }, {
            name: 'Margen EBITDA',
            type: 'spline',
            data: margenEBITDA,
            yAxis: 1,
            tooltip: { valueSuffix: '%' },
            marker: { symbol: 'diamond' },
            color: '#FF9900',
            dataLabels: {
                enabled: true,
                format: '{y:.2f}%', // Redondeado a 2 decimales y con símbolo '%'
                align: 'center',
                verticalAlign: 'top',
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                }
            }
        }]
    });  
    console.log(tipo_grafico)  
    if(tipo_grafico =='SEMANA'){  
        
   $table=Tabla_semana(resp);
    }else { 
        $table=Tabla_mes(resp);}

    // Finalmente, agregar las tablas a los contenedores correspondientes en el DOM
// Se asume que el contenedor de la primera tabla es '#tablaPivot' y la segunda es '#tablaPivot2'
$('#tablaPivot').append($table);

}


 


// Función para consultar y cargar datos
const ConsultarEstadoResultadoMes = async () => {
    try {
        // Mostrar el overlay de carga
        $("#loadingOverlay").fadeIn();

        const resp = await enviarPeticion({
            link: "../models/Estado_resultado.php",
            op: "Estado_resultado_mes",
            org: $("#organizacion").val(),
            anio: $("#anio").val()
        });

        // Ocultar el overlay de carga
        $("#loadingOverlay").fadeOut();
        var oficinaTexto = $("#organizacion option:selected").html();
        $("#titulo").html("<h1 class='text-center'>ESTADO DE RESULTADO MENSUAL " +oficinaTexto+ "</h1>");

        if (resp && resp.length > 0) {
            createChartAndTable(resp);
        } else {
            console.error('Datos vacíos o no válidos');
        }

    } catch (error) {
        $("#loadingOverlay").fadeOut();
        console.error('Error al obtener datos:', error);
    }
};


// Función para consultar y cargar datos
const ConsultarEstadoResultadoMesOficina = async () => {
    try {
        // Mostrar el overlay de carga
        $("#loadingOverlay").fadeIn();

        const resp = await enviarPeticion({
            link: "../models/Estado_resultado.php",
            op: "Estado_resultado_mes_oficina",
            org: $("#organizacion").val(),
            oficina : $("#oficina").val(),
            anio : $("#anio").val()
        });

        // Ocultar el overlay de carga
        $("#loadingOverlay").fadeOut();
// Asignar el título
var oficinaTexto = $("#organizacion option:selected").html()+' '+$("#oficina option:selected").html();
$("#titulo").html("<h1 class='text-center'>ESTADO DE RESULTADO MENSUAL " +oficinaTexto+ "</h1>");

        if (resp && resp.length > 0) {
            createChartAndTable(resp);
        } else {
            console.error('Datos vacíos o no válidos');
        }

    } catch (error) {
        $("#loadingOverlay").fadeOut();
        console.error('Error al obtener datos:', error);
    }
};
// Función para consultar y cargar datos
const ConsultarEstadoResultadoSemanaOficina = async () => {
    try {
        // Mostrar el overlay de carga
        $("#loadingOverlay").fadeIn();

        const resp = await enviarPeticion({
            link: "../models/Estado_resultado.php",
            op: "Estado_resultado_semana_oficina",
            org: $("#organizacion").val(),
            oficina : $("#oficina").val(),
            anio : $("#anio").val()
        });
        var oficinaTexto = $("#organizacion option:selected").html()+' '+$("#oficina option:selected").html();
        $("#titulo").html("<h1 class='text-center'>ESTADO DE RESULTADO SEMANAL " +oficinaTexto+ "</h1>");

        // Ocultar el overlay de carga
        $("#loadingOverlay").fadeOut();

        if (resp && resp.length > 0) {
            createChartAndTable(resp);
        } else {
            console.error('Datos vacíos o no válidos');
        }

    } catch (error) {
        $("#loadingOverlay").fadeOut();
        console.error('Error al obtener datos:', error);
    }
};
const ConsultarEstadoResultadoSemana = async () => {
    try {
        $("#loadingOverlay").fadeIn(); // Mostrar overlay

        const resp = await enviarPeticion({
            link: "../models/Estado_resultado.php",
            op: "Estado_resultado_semana",
            org: $("#organizacion").val(),
            anio: $("#anio").val()
        });

        $("#loadingOverlay").fadeOut(); // Ocultar overlay
        var oficinaTexto = $("#organizacion option:selected").html();
        $("#titulo").html("<h1 class='text-center'>ESTADO DE RESULTADO SEMANAL " +oficinaTexto+ "</h1>");

        if (resp && resp.length > 0) {
            createChartAndTable(resp);
        } else {
            console.error('Datos vacíos o no válidos');
        }

    } catch (error) {
        $("#loadingOverlay").fadeOut();
        console.error('Error al obtener datos:', error);
    }
};
const ConsultarEstadoResultado = async () => {
    const resp = await enviarPeticion({
        link: "../models/Estado_resultado.php",
        op: "Estado_resultado_hoy",  org : $("#organizacion").val() 
    });
    const resp2 = await enviarPeticion({
        link: "../models/Estado_resultado.php",
        op: "Nombres_cuentas"
    });

    const valoresFinancieros = calcularValoresFinancieros(resp);
    
    const cuentasMap = {};
    resp2.forEach(cuenta => {
        cuentasMap[cuenta.CUENTA] = cuenta.DESCRIPCION;
    });

    resp.forEach(item => {
      item.DESCRIPCION_CUENTA = cuentasMap[item.GRUPO_CUENTA] || "No definida";
      const saldoPositivo = Math.abs(item.SALDO_ACTUAL);
  
      if (item.GRUPO_CUENTA == 4135 || item.GRUPO_CUENTA == 4175) {
          item.PORCENTAJE = valoresFinancieros.ventasNetas !== 0 
              ? ((saldoPositivo / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%" 
              : "0%";
      } else if (item.GRUPO_CUENTA == 6135) {
          item.PORCENTAJE = valoresFinancieros.ventasNetas !== 0
              ? ((saldoPositivo / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
              : "0%";
      } else {
          item.PORCENTAJE = valoresFinancieros.utilidadBruta !== 0 
              ? ((saldoPositivo / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%" 
              : "0%";
      }
  });
  

    // Insertar "VENTAS NETAS" después de la cuenta 4175
    let index4175 = resp.findIndex(item => item.GRUPO_CUENTA == 4175);
    if (index4175 !== -1) {
        resp.splice(index4175 + 1, 0, {
            GRUPO_CUENTA: "",
            DESCRIPCION_CUENTA: "VENTAS NETAS",
            DEBITO_ACTUAL: "",
            CREDITO_ACTUAL: "",
            SALDO_ACTUAL: valoresFinancieros.ventasNetas,
            SALDO_FINAL: valoresFinancieros.ventasNetas,
            PORCENTAJE: "100%"
        });
    }

    // Insertar "UTILIDAD BRUTA" después de la cuenta 6135
    let index6135 = resp.findIndex(item => item.GRUPO_CUENTA == 6135);
    if (index6135 !== -1) {
        resp.splice(index6135 + 1, 0, {
            GRUPO_CUENTA: "",
            DESCRIPCION_CUENTA: "UTILIDAD BRUTA",
            DEBITO_ACTUAL: "",
            CREDITO_ACTUAL: "",
            SALDO_ACTUAL: valoresFinancieros.utilidadBruta,
            SALDO_FINAL: valoresFinancieros.utilidadBruta,
            PORCENTAJE:  ((valoresFinancieros.utilidadBruta/valoresFinancieros.ventasNetas)*100).toFixed(2) + "%"
        });
    }
    // Insertar "GASTOS ADMINISTRATIVOS" después de "UTILIDAD BRUTA"
let indexUtilidadBruta = resp.findIndex(item => item.DESCRIPCION_CUENTA == "UTILIDAD BRUTA");
if (indexUtilidadBruta !== -1) {
    resp.splice(indexUtilidadBruta + 1, 0, {
        GRUPO_CUENTA: "",
        DESCRIPCION_CUENTA: "GASTOS ADMINISTRATIVOS",
        DEBITO_ACTUAL: "",
        CREDITO_ACTUAL: "",
        SALDO_ACTUAL: valoresFinancieros.gastosAdministrativos,
        SALDO_FINAL: valoresFinancieros.gastosAdministrativos,
        PORCENTAJE: ((valoresFinancieros.gastosAdministrativos / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
    });
}
// Encontrar el índice de la última cuenta que comienza con "51"
let indexUltima51 = [...resp].reverse().findIndex(item => String(item.GRUPO_CUENTA).startsWith("51"));
if (indexUltima51 !== -1) {
    // Como `findIndex` en `reverse()` da posición relativa, la ajustamos al índice real
    indexUltima51 = resp.length - 1 - indexUltima51;

    // Insertar "GASTOS DE VENTA" después de la última cuenta "51"
    resp.splice(indexUltima51 + 1, 0, {
        GRUPO_CUENTA: "",
        DESCRIPCION_CUENTA: "GASTOS DE VENTA",
        DEBITO_ACTUAL: "",
        CREDITO_ACTUAL: "",
        SALDO_ACTUAL: valoresFinancieros.gastosVentas,
        SALDO_FINAL: valoresFinancieros.gastosVentas,
        PORCENTAJE: ((valoresFinancieros.gastosVentas / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
    });
}
// Encontrar el índice de la última cuenta que comienza con "52"
let indexUltima52 = [...resp].reverse().findIndex(item => String(item.GRUPO_CUENTA).startsWith("52"));
if (indexUltima52 !== -1) {
    // Ajustar el índice para reflejar la posición real en el array original
    indexUltima52 = resp.length - 1 - indexUltima52;

    // Calcular UTILIDAD OPERATIVA
    const utilidadOperativa = valoresFinancieros.utilidadBruta - valoresFinancieros.gastosAdministrativos - valoresFinancieros.gastosVentas;
    
    // Insertar "UTILIDAD OPERATIVA" después de la última cuenta "52"
    resp.splice(indexUltima52 + 1, 0, {
        GRUPO_CUENTA: "",
        DESCRIPCION_CUENTA: "UTILIDAD OPERATIVA",
        DEBITO_ACTUAL: "",
        CREDITO_ACTUAL: "",
        SALDO_ACTUAL: utilidadOperativa,
        SALDO_FINAL: utilidadOperativa,
        PORCENTAJE: ((utilidadOperativa / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
    });
}
// Insertar "OTROS INGRESOS" después de "UTILIDAD OPERATIVA"
let indexUtilidadOperativa = resp.findIndex(item => item.DESCRIPCION_CUENTA === "UTILIDAD OPERATIVA");
if (indexUtilidadOperativa !== -1) {
    resp.splice(indexUtilidadOperativa + 1, 0, {
        GRUPO_CUENTA: "",
        DESCRIPCION_CUENTA: "OTROS INGRESOS",
        DEBITO_ACTUAL: "",
        CREDITO_ACTUAL: "",
        SALDO_ACTUAL: valoresFinancieros.otrosIngresos,
        SALDO_FINAL: valoresFinancieros.otrosIngresos,
        PORCENTAJE: ((valoresFinancieros.otrosIngresos / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
    });
}

// Buscar la última cuenta que comienza con "42"
let indexUltima42 = -1;
for (let i = resp.length - 1; i >= 0; i--) {
    if (String(resp[i].GRUPO_CUENTA).startsWith("42")) {
        indexUltima42 = i;
        break;
    }
}

// Insertar "OTROS GASTOS" después de la última cuenta "42"
if (indexUltima42 !== -1) {
    resp.splice(indexUltima42 + 1, 0, {
        GRUPO_CUENTA: "",
        DESCRIPCION_CUENTA: "OTROS GASTOS",
        DEBITO_ACTUAL: "",
        CREDITO_ACTUAL: "",
        SALDO_ACTUAL: valoresFinancieros.otrosGastos,
        SALDO_FINAL: valoresFinancieros.otrosGastos,
        PORCENTAJE: ((valoresFinancieros.otrosGastos / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
    });
}
// Buscar la última cuenta que comienza con "53"
let indexUltima53 = -1;
for (let i = resp.length - 1; i >= 0; i--) {
    if (String(resp[i].GRUPO_CUENTA).startsWith("53")) {
        indexUltima53 = i;
        break;
    }
}

// Insertar "UTILIDAD NETA" después de la última cuenta "53"
if (indexUltima53 !== -1) {
    resp.splice(indexUltima53 + 1, 0, {
        GRUPO_CUENTA: "",
        DESCRIPCION_CUENTA: "UTILIDAD NETA",
        DEBITO_ACTUAL: "",
        CREDITO_ACTUAL: "",
        SALDO_ACTUAL: valoresFinancieros.utilidadNeta,
        SALDO_FINAL: valoresFinancieros.utilidadNeta,
        PORCENTAJE: ((valoresFinancieros.utilidadNeta / valoresFinancieros.ventasNetas) * 100).toFixed(2) + "%"
    });
}

    const container = document.getElementById("EstadoResultado");

    if (hot) {
        hot.destroy();
    }

    hot = new Handsontable(container, {
        data: resp,
        colHeaders: ["Grupo Cuenta", "Descripción Cuenta", "Débito Actual", "Crédito Actual", "Saldo Actual", "Saldo Final", "Porcentaje"],
        columns: [
            { data: "GRUPO_CUENTA", type: "numeric" },
            { data: "DESCRIPCION_CUENTA", type: "text" },
            { data: "DEBITO_ACTUAL", type: "numeric", renderer: "monedaRenderer" },
            { data: "CREDITO_ACTUAL", type: "numeric", renderer: "monedaRenderer" },
            { data: "SALDO_ACTUAL", type: "numeric", renderer: "monedaRenderer" },
            { data: "SALDO_FINAL", type: "numeric", renderer: "monedaRenderer" },
            { data: "PORCENTAJE", type: "text" }
        ],
        rowHeaders: true,
        width: "100%",
        height: "auto",
        licenseKey: "non-commercial-and-evaluation",
        readOnly: true,
        hiddenColumns: {
            columns: [2, 3, 5], // Oculta Débito Actual (índice 2), Crédito Actual (índice 3) y Saldo Final (índice 5)
            indicators: false  // No muestra los indicadores de columnas ocultas
        }
    });
};
function Tabla_semana(resp) {
    // Construir arreglo de encabezados completo
    const headers = ['Indicador'];
    resp.forEach(item => {
        headers.push(
            `${item.MesLetras} ${item.Semana}`,
            ` %`
        );
    });
    
    // Definir el número de columnas por sección
    // Cada sección tendrá 17 columnas. En la primera sección se toman directamente 17,
    // en las siguientes secciones se fuerza que la primera columna sea "Indicador"
    // y se toman 16 columnas adicionales.
    const sectionSize = 17; // total columnas en la primera sección
    const extraSize = sectionSize - 1; // columnas extras (excluyendo la columna Indicador)
    
    // Función para construir el arreglo completo de celdas para una fila
    function buildRowCells(row) {
        let cells = [];
        // Primera celda: indicador (label)
        cells.push(row.label);
        // Agregar celdas de cada objeto en resp (2 celdas: valor y %)
        resp.forEach(item => {
            const value = parseFloat(item[row.key]);
            const ventaNetaItem = parseFloat(item.Venta_Neta);
            const formattedValue = formatCOP(value);
            let porcentaje = '0.00%';
            if (row.porcentaje) {
                const calc = ventaNetaItem !== 0 
                    ? row.porcentaje(value, item)
                    : (row.key === 'Venta_Neta' ? 100 : 0);
                porcentaje = (row.key === 'Venta_Neta' && ventaNetaItem === 0)
                    ? 'N/A'
                    : calc.toFixed(2) + '%';
            }
            cells.push(formattedValue);
            cells.push(porcentaje);
        });
        return cells;
    }

    // Definir las filas de datos
    const rows = [
        { key: 'Venta_Neta', label: 'Venta Neta', porcentaje: (v, item) => 100 },
        { key: 'Costo', label: 'Costo', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'IngresosTeleferias', label: 'Ingresos Teleferias', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'Utilidad_Bruta', label: 'Utilidad Bruta', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'Gastos_Administrativos', label: 'Gastos Administrativos', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'Gastos_Ventas', label: 'Gastos Ventas', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'UtilidadOperativa', label: 'Utilidad Operativa', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'OtrosIngresos', label: 'Otros Ingresos', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'OtrosGastos', label: 'Otros Gastos', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
        { key: 'UtilidadNeta', label: 'Utilidad Neta', porcentaje: (v, item) => (v / item.Venta_Neta * 100) }
    ];
    
    // Crear la tabla base
    const $table = $('<table>').addClass('pivot-table');
    
    // Total de columnas en el arreglo de encabezados
    const totalCols = headers.length;
    
    // Calcular la cantidad de secciones:
    // La primera sección usa "sectionSize" columnas y cada sección siguiente usará "extraSize" columnas adicionales.
    let totalSections = 1;
    if(totalCols > sectionSize){
        totalSections += Math.ceil((totalCols - sectionSize) / extraSize);
    }
    
    // Variable para llevar el índice de columnas que se han procesado
    // Para la primera sección, start = 0 y end = sectionSize
    let processed = 0;
    
    for (let section = 0; section < totalSections; section++) {
        let sectionHeaders;
        let start, end;
        if (section === 0) {
            start = 0;
            end = sectionSize;
            sectionHeaders = headers.slice(start, end);
            processed = end;
        } else {
            // Para secciones subsiguientes, forzamos que se incluya "Indicador" (índice 0)
            // y se toman extraSize columnas desde donde quedamos.
            start = processed;
            end = Math.min(processed + extraSize, totalCols);
            sectionHeaders = [headers[0]].concat(headers.slice(start, end));
            processed = end;
        }
        
        // Agregar separador visual entre secciones, excepto en la primera
        if (section > 0) {
            const $separator = $('<tr>').append($('<th colspan="' + sectionHeaders.length + '">').text(''));
            $table.append($separator);
        }
        
        // Construir encabezado de la sección
        const $headerRow = $('<tr>');
        sectionHeaders.forEach((header, index) => {
            const $th = $('<th>').text(header);
            // Si es la primera columna (que debería ser "Indicador"), se aplica el estilo
            if(index === 0){
                $th.css({
                    'font-weight': 'bold',
                    'font-size': '1.2em'
                });
            }
            $headerRow.append($th);
        });
        $table.append($headerRow);

       // Agregar filas para esta sección
        rows.forEach(row => {
            const fullRowCells = buildRowCells(row);
            let sectionCells;
            if (section === 0) {
                sectionCells = fullRowCells.slice(0, sectionSize);
            } else {
                sectionCells = [fullRowCells[0]].concat(fullRowCells.slice(start, end));
            }
            const $tr = $('<tr>');

            // Array de textos que requieren estilo especial
        const textosEspeciales = ['Venta Neta', 'Utilidad Bruta', 'Utilidad Operativa', 'Utilidad Neta'];

        // Dentro de tu función donde recorres las celdas
        sectionCells.forEach((cell, index) => {
            const $td = $('<td>').text(cell);

            // Aplicar estilo a la primera celda de cada fila (columna Indicador)
            if (index === 0) {
                if (textosEspeciales.includes(cell.trim())) {
                    $td.css({
                        'font-weight': 'bold',
                        'color': 'green',
                        'font-size': '1.2em'
                    });
                } else {
                    $td.css({
                        'font-weight': 'bold',
                        'font-size': '1.2em'
                    });
                }
            }

            // Verificar si la celda es un número negativo y aplicarle negrita
            const cellValue = parseFloat(cell.toString().replace(',', '')); // Elimina comas si hay formato numérico
            if (!isNaN(cellValue) && cellValue < 0) {
                $td.css('font-weight', 'bold');
                $td.css('color', 'red');
            }

            $tr.append($td);
        });


    $table.append($tr);
});

    }
    
    return $table;
}

function Tabla_mes(resp){
     
 // Construir arreglo de encabezados completo
const headers = ['Indicador'];
resp.forEach(item => {
    headers.push(
        `${item.MesLetras} ${item.Semana}`, 
        ` %`
    );
});
// Definir el índice de corte 
// (tabla 1: columnas 0 a splitIndex-1, tabla 2: a partir de splitIndex)
const splitIndex = 13;
const headersTable1 = headers.slice(0, splitIndex);
// Extraemos las columnas extras a partir del índice splitIndex
const extraHeaders = headers.slice(splitIndex);

// Crear la tabla completa
const $table = $('<table>').addClass('pivot-table');

// Armar encabezado de la parte 1
const $headerRow1 = $('<tr>');
headersTable1.forEach((header, index) => {
    // Si es la primera columna ("Indicador"), se le aplica estilo
    const $th = $('<th>');
    if(index === 0){
        $th.html(`<span style="font-weight:bold; font-size:1.2em;">${header}</span>`);
    } else {
        $th.text(header);
    }
    $headerRow1.append($th);
});
$table.append($headerRow1);

// Definir las filas de datos (para ambas secciones)
const rows = [
    { key: 'Venta_Neta', label: 'Venta Neta', porcentaje: (v, item) => 100 },
    { key: 'Costo', label: 'Costo', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'IngresosTeleferias', label: 'Ingresos Teleferias', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'Utilidad_Bruta', label: 'Utilidad Bruta', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'Gastos_Administrativos', label: 'Gastos Administrativos', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'Gastos_Ventas', label: 'Gastos Ventas', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'UtilidadOperativa', label: 'Utilidad Operativa', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'OtrosIngresos', label: 'Otros Ingresos', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'OtrosGastos', label: 'Otros Gastos', porcentaje: (v, item) => (v / item.Venta_Neta * 100) },
    { key: 'UtilidadNeta', label: 'Utilidad Neta', porcentaje: (v, item) => (v / item.Venta_Neta * 100) }
];

// Función para construir el arreglo completo de celdas para una fila
function buildRowCells(row) {
    let cells = [];
    // Primera celda: indicador (label) formateado en HTML
    cells.push(`<span style="font-weight:bold; font-size:1.2em;">${row.label}</span>`);
    // Agregar celdas de cada mes (2 celdas por objeto en resp: valor y %)
    resp.forEach(item => {
        const value = parseFloat(item[row.key]);
        const ventaNetaItem = parseFloat(item.Venta_Neta);
        const formattedValue = formatCOP(value);
        let porcentaje = '0.00%';
        if (row.porcentaje) {
            const calc = ventaNetaItem !== 0 
                ? row.porcentaje(value, item)
                : (row.key === 'Venta_Neta' ? 100 : 0);
            porcentaje = (row.key === 'Venta_Neta' && ventaNetaItem === 0) 
                ? 'N/A' 
                : calc.toFixed(2) + '%';
        }
        cells.push(formattedValue);
        cells.push(porcentaje);
    });
    return cells;
}

// Agregar filas para la parte 1 (primeros splitIndex celdas)
rows.forEach(row => {
    const rowCells = buildRowCells(row);
    const rowCellsTable1 = rowCells.slice(0, splitIndex);
    const $tr1 = $('<tr>');
    rowCellsTable1.forEach((cell, index) => {
        const $td = $('<td>');
        if(index === 0) {
            // Para la primera columna, interpretar el HTML (aplicar estilos)
            $td.html(cell);
        } else {
            $td.text(cell);
        }
        $tr1.append($td);
    });
    $table.append($tr1);
});

// Si existen columnas extras (más meses) se arma la segunda sección
if (extraHeaders.length > 0) {
    // (Opcional) Separador visual entre secciones
    const $separator = $('<tr>').append($('<th colspan="' + (extraHeaders.length + 1) + '">').text(''));
    $table.append($separator);
    
    // Encabezado para la segunda sección: se incluye "Indicador" y luego las columnas extras
    const headersTable2 = [headers[0]].concat(extraHeaders);
    const $headerRow2 = $('<tr>');
    headersTable2.forEach((header, index) => {
        const $th = $('<th>');
        if(index === 0){
            $th.html(`<span style="font-weight:bold; font-size:1.2em;">${header}</span>`);
        } else {
            $th.text(header);
        }
        $headerRow2.append($th);
    });
    $table.append($headerRow2);

    // Agregar filas de datos para la segunda sección:
    // Se toma la celda "Indicador" (posición 0) y las celdas a partir de splitIndex
    rows.forEach(row => {
        const rowCells = buildRowCells(row);
        const rowCellsTable2 = [rowCells[0]].concat(rowCells.slice(splitIndex));
        const $tr2 = $('<tr>');
        rowCellsTable2.forEach((cell, index) => {
            const $td = $('<td>');
            if(index === 0){
                $td.html(cell);
            } else {
                $td.text(cell);
            }
            $tr2.append($td);
        });
        $table.append($tr2);
    });
}

return $table;

}
$(function () {
    //ConsultarEstadoResultadoMes();
    $("#btnConsultar").click(async () => {
        const tiempo = $("#tiempo").val().toUpperCase();
        if (tiempo == "MES") {
            await ConsultarEstadoResultadoMes();
        } else if (tiempo == "SEMANA") {
            await ConsultarEstadoResultadoSemana();
        } else {
            console.error("Valor de tiempo no reconocido: " + tiempo);
        }
    });
    $("#btnConsultarOficina").click(async () => {
        const tiempo = $("#tiempo").val().toUpperCase();
        if (tiempo == "MES") {
            await ConsultarEstadoResultadoMesOficina();
        } else if (tiempo == "SEMANA") {
            await ConsultarEstadoResultadoSemanaOficina();
        } else {
            console.error("Valor de tiempo no reconocido: " + tiempo);
        }
    });


    
    $("#tiempo").change(function () {
        tipo_grafico = $(this).val(); // Asigna el valor seleccionado del select
     });

     $('#organizacion').on('change', function() {
        var org = $(this).val();
        var $oficina = $('#oficina');
        $oficina.empty(); // Limpiar opciones actuales
    
        if(org === '1000'){
            $oficina.append($('<option>', { value: '1100', text: 'MONTERIA' }));
            $oficina.append($('<option>', { value: '1200', text: 'CARTAGENA' }));
        } else if(org === '2000'){
            $oficina.append($('<option>', { value: '2100', text: 'MEDELLIN' }));
            $oficina.append($('<option>', { value: '2200', text: 'BOGOTA' }));
            $oficina.append($('<option>', { value: '2300', text: 'CALI' }));
            $oficina.append($('<option>', { value: '2400', text: 'BARRANQUILLA' }));
        }
    });
    
});
