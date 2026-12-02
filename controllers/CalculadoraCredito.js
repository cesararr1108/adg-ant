/**
 * 0423 - Calculadora de Crédito (versión legacy actualizada).
 * Funcionalidades portadas del módulo migrado adg_2027 (0423):
 *  - Tab de búsqueda de análisis guardados (historial + ver + PDF).
 *  - Guardar análisis (cupo inicial y aumento de cupo).
 *  - Popovers explicativos de fórmulas (botones "i").
 *  - Tom Select con búsqueda remota para el código de cliente (reemplaza jQuery UI).
 *  - Tablas ordenables con encabezado fijo.
 *  - Consultas de promedios/cartera/ciclos vía HANA (generarArrayHana en el modelo).
 * Sin CSRF (módulo legacy). Peticiones vía enviarPeticion() de servicios.js.
 */

var API_LINK = '../models/CalculadoraCredito.php';
var PDF_LINK = '../resources/tcpdf/CalculadoraCredito.php';

// Matrices y factores de negocio (idénticos al legacy, no se modifica la lógica).
const matrizMaxCupo = {
    A: { A: 100000000, B: 80000000, C: 50000000, D: 20000000, E: 0 },
    B: { A: 80000000, B: 60000000, C: 40000000, D: 15000000, E: 0 },
    C: { A: 50000000, B: 40000000, C: 20000000, D: 10000000, E: 0 },
    D: { A: 20000000, B: 15000000, C: 10000000, D: 5000000, E: 0 },
    E: { A: 0, B: 0, C: 0, D: 0, E: 0 }
};

const niveles = { A: 1, B: 2, C: 3, D: 4, E: 5 };

const factores2 = { A: 1.2, B: 1, C: 0.8, D: 0.5, E: 0 };

const factores = { 1: '1', 2: '0,8', 3: '0,6', 4: '0,4', 5: '0' };

const capacidad = { '1': '1', '2': '1,2', '3': '1,5' };

const antiguedadDic = { '1': '1,2', '2': '1', '3': '0,7' };

var selectCodigo = null;
var selectCodigoBusqueda = null;
var datosCiclosGlobal = [];
var todosCiclosGlobal = [];
var guardandoAnalisisInicial = false;
var guardandoAnalisisAumento = false;

// ===================== HELPERS =====================

// Formato moneda COP sin decimales, reutilizando formatNum() de funciones.js.
function formatoMoneda(valor) {
    const numero = parseFloat(valor) || 0;
    return formatNum(Math.round(numero), '$ ');
}

// Convierte fecha SAP (YYYYMMDD) a formato Y-m-d.
function convertirFecha(fecha) {
    fecha = (fecha || '').toString();
    if (!/^\d{8}$/.test(fecha) || fecha === '00000000') return '';
    const ano = parseInt(fecha.substring(0, 4), 10);
    const mes = parseInt(fecha.substring(4, 6), 10);
    const dia = parseInt(fecha.substring(6, 8), 10);
    const fechaValidada = new Date(ano, mes - 1, dia);
    if (ano < 1 || fechaValidada.getFullYear() !== ano || fechaValidada.getMonth() !== mes - 1 || fechaValidada.getDate() !== dia) return '';
    return `${fecha.substring(0, 4)}-${fecha.substring(4, 6)}-${fecha.substring(6, 8)}`;
}

function notificar(titulo, mensaje, icono) {
    Swal.fire({
        title: titulo,
        text: mensaje,
        icon: icono || 'info',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
}

// Toma un valor de un input (moneda formateada o texto) y devuelve un float
// seguro (nunca NaN).
function valorNumerico(selector) {
    const valor = ($(selector).val() || '').toString();
    if (!valor.trim()) return 0;
    return parseFloat(valor.replace(/[^\d-]/g, '')) || 0;
}

function valorDecimalComa(selector) {
    const valor = ($(selector).val() || '').toString().trim();
    if (!valor) return 0;
    return parseFloat(valor.replace(',', '.')) || 0;
}

// FUNCIÓN PARA MONTAR EL LOADING
function LoadImg(texto) {
    texto = texto || 'Cargando...';
    const html = `
    <img src="../resources/icons/preloader.gif" alt="Cargando..." />
    <figcaption style="font-size: 23px; margin-bottom: 5px; font-weight: bold; text-align: center;">${texto}</figcaption>`;

    const loader = document.getElementById('loaderCalcu');
    loader.innerHTML = html;
    loader.style.display = 'flex';
}

// FUNCIÓN PARA DESMONTAR EL LOADING
function UnloadImg() {
    const loader = document.getElementById('loaderCalcu');
    loader.style.display = 'none';
    loader.innerHTML = '';
}

// Ordenamiento por click en encabezado (th[data-sort="numeric|text|decimal"]).
function hacerTablaOrdenable(tabla) {
    const $tabla = tabla instanceof jQuery ? tabla : $(tabla);
    if ($tabla.length === 0) return;

    $tabla.addClass('table-ordenable');
    $tabla.find('thead th[data-sort]').each(function () {
        if ($(this).find('.icono-orden').length === 0) {
            $(this).append(' <i class="fa-solid fa-sort icono-orden"></i>');
        }
    });

    $tabla.off('click.ordenable').on('click.ordenable', 'thead th[data-sort]', function () {
        const $th = $(this);
        const columna = $th.index();
        const tipo = $th.data('sort');
        const ascendente = !$th.hasClass('orden-asc');

        $th.closest('thead').find('th[data-sort]').removeClass('orden-asc orden-desc')
            .find('.icono-orden').attr('class', 'fa-solid fa-sort icono-orden');
        $th.addClass(ascendente ? 'orden-asc' : 'orden-desc')
            .find('.icono-orden').attr('class', 'fa-solid fa-sort-' + (ascendente ? 'up' : 'down') + ' icono-orden');

        const $tbody = $tabla.find('tbody');
        const filas = $tbody.find('tr').toArray();

        filas.sort(function (filaA, filaB) {
            const textoA = $(filaA).find('td').eq(columna).text().trim();
            const textoB = $(filaB).find('td').eq(columna).text().trim();
            let valorA, valorB;
            if (tipo === 'numeric') {
                valorA = parseFloat(textoA.replace(/[^\d-]/g, '')) || 0;
                valorB = parseFloat(textoB.replace(/[^\d-]/g, '')) || 0;
            } else if (tipo === 'decimal') {
                valorA = parseFloat(textoA.replace(/\./g, '').replace(',', '.')) || 0;
                valorB = parseFloat(textoB.replace(/\./g, '').replace(',', '.')) || 0;
            } else {
                valorA = textoA.toLowerCase();
                valorB = textoB.toLowerCase();
            }
            if (valorA < valorB) return ascendente ? -1 : 1;
            if (valorA > valorB) return ascendente ? 1 : -1;
            return 0;
        });

        $tbody.append(filas);
    });
}

// ===================== PETICIONES AL BACKEND =====================

async function obtenerDatosTercero(codigo) {
    try {
        const resp = await enviarPeticion({
            link: API_LINK,
            op: 'G_DATOS_TERCERO',
            codigo: (codigo || '').toUpperCase()
        });
        return resp.data || [];
    } catch (error) {
        console.log(error);
        return [];
    }
}

async function obtenerComprasTercero(codigo) {
    try {
        const resp = await enviarPeticion({
            link: API_LINK,
            op: 'G_COMPRAS_TERCERO',
            codigo
        });
        return resp.data || [];
    } catch (error) {
        console.log(error);
        return [];
    }
}

async function obtenerHistorial(tipo, codigoSap) {
    try {
        const params = { link: API_LINK, op: 'G_BUSCAR_HISTORIAL', tipo: tipo };
        if (codigoSap) params.codigo_sap = codigoSap;
        const resp = await enviarPeticion(params);
        return resp.data || [];
    } catch (error) {
        console.log(error);
        return [];
    }
}

async function obtenerAnalisis(tipo, id) {
    try {
        const resp = await enviarPeticion({
            link: API_LINK,
            op: 'G_OBTENER_ANALISIS',
            tipo,
            id
        });
        return resp.data || {};
    } catch (error) {
        console.log(error);
        return {};
    }
}

function cargarAnalisisEnFormulario(tipo, data) {
    // Bloquear controles inmediatamente para que el analisis cargado sea solo lectura,
    // incluso si la asignacion de valores falla mas adelante.
    setModoSoloLectura(true);

    const mapa = {
        'cupo_ajustado_riesgo': 'cupoAjusRiesgo',
        'cupo_ajustado_antiguedad': 'cupoAjusAntiguedad',
        'cupo_ajustado_financiero': 'cupoAjusFinanciero',
        'cupo_inicial': 'cupoInicial',
        'rango_sugerido': 'rangoSugerido',
        'rango_cupo': 'rangoCupo',
        'estado_financiero': 'estadoFinanciero',
        'revision_juridica': 'revision',
        'minimo_exigido': 'minimoExigido',
        'aplica_garantia': 'aplicariaGarantia',
        'promedio_ultimo': 'promedioUltimo',
        'promedio_previo': 'promedioPrevio',
        'exposicion_teorica': 'exposicionTeorica',
        'fecha_ultimo_aumento': 'fechaAumento',
        'cupo_objetivo': 'cupoObjetivo',
        'sin_cartera': 'sinCartera',
        'sin_marcaje': 'sinMarcaje',
        'sin_acuerdo': 'sinAcuerdo',
        'en_vigilancia': 'enVigilancia',
        'sin_aumento': 'sinAumento',
        'razon_corriente': 'razonCorriente2',
        'capital_positivo': 'capitalPositivo',
        'utilidad_positiva': 'utilidadPositiva',
        'cumple_habilitantes': 'cumpleHabilitantes',
        'factor_estabilidad': 'factorEstabi',
        'factor_comportamiento': 'factorComport',
        'factor_score': 'factorScore',
        'factor_utilizacion': 'factorUtili',
        'factor_crecimiento': 'factorCreci',
        'indice_utilizacion': 'indiceUtili',
        'numero_criterios': 'numeroCriterios',
        'requiere_evaluacion': 'requiereEva',
        'aumento_base': 'aumentoBase',
        'aumento_sin_ff': 'aumentoSin',
        'aumento_final': 'aumentoFinal',
        'tope_tecnico': 'topeTecnico',
        'aumento_sugerido': 'aumentoSugerido',
        'nuevo_cupo': 'nuevoCupo',
        'tipo_cliente2': 'tipoCliente2',
        'rango_cupo2': 'rangoCupo2',
        'codeudor2': 'codeudor2',
        'avalista2': 'avalista2',
        'estado_financiero2': 'estadoFinanciero2',
        'hipoteca2': 'hipoteca2',
        'revision2': 'revision2',
        'minimo_exigido2': 'minimoExigido2',
        'suficiencia2': 'suficiencia2',
        'aplica_garantia2': 'aplicaGaran',
        'cupo_actual': 'cupoActual',
        'ciclos_sin_mora': 'cicloSin',
        'mora_promedio': 'moraProm',
        'score_cifin': 'scoreCifin',
        'plazo_pago': 'plazoPago',
        'factor_financiero': 'factorFinanciero'
    };

    if (tipo === 'AUMENTO') {
        mapa['plazo_pago'] = 'plazoPago2';
        mapa['tipo_cliente'] = 'tipoCliente2';
        mapa['rango_cupo'] = 'rangoCupo2';
        mapa['codeudor'] = 'codeudor2';
        mapa['avalista'] = 'avalista2';
        mapa['estado_financiero'] = 'estadoFinanciero2';
        mapa['hipoteca'] = 'hipoteca2';
        mapa['revision_juridica'] = 'revision2';
        mapa['minimo_exigido'] = 'minimoExigido2';
        mapa['suficiencia'] = 'suficiencia2';
        mapa['aplica_garantia'] = 'aplicaGaran';
        mapa['factor_financiero'] = 'factorFinan';
        $('#organizacionAumento').val(data.organizacion || '');
        $('#fechaGuardadoAumento').val(data.fecha_guardado || '');
        $('#codigoAumento').val(data.codigo_sap || '');
        $('#nitAumento').val(data.nit || '');
        $('#razonComercialAumento').val(data.razon_comercial || '');
        $('#nombresAumento').val(data.nombres || '');
        new bootstrap.Tab(document.getElementById('tabDos')).show();
    } else {
        mapa['tipo_cliente'] = 'tipoCliente';
        $('#nitInicial').val(data.nit || '');
        $('#razonComercialInicial').val(data.razon_comercial || '');
        $('#nombresInicial').val(data.nombres || '');
        $('#codigoSapInicial').val(data.codigo_sap || '');
        $('#organizacionInicial').val(data.organizacion || '');
        $('#fechaGuardadoInicial').val(data.fecha_guardado || '');
        new bootstrap.Tab(document.getElementById('tabUno')).show();
    }

    Object.keys(data).forEach(key => {
        let id = mapa[key] || key.replace(/_([a-z0-9])/g, (g) => g[1].toUpperCase());
        const $el = $('#' + id);
        if ($el.length && data[key] !== null && data[key] !== undefined) {
            $el.val(data[key]).trigger('change');
        }
    });
}

async function obtenerCartera(codigo) {
    try {
        const { data } = await enviarPeticion({
            link: API_LINK,
            op: 'G_CARTERA',
            codigo
        });
        return data && data[0] ? data[0].SIN_CARTERA_VENCIDA_5_DIAS : '';
    } catch (error) {
        console.log(error);
        return '';
    }
}

async function obtenerUltimoAumento(codigo) {
    try {
        const { data } = await enviarPeticion({
            link: API_LINK,
            op: 'G_MESES',
            codigo
        });

        const ultimoAumento = data && data[0] ? data[0].LIMIT_CHG_DATE : null;

        if (ultimoAumento) {
            const fechaFormateada = convertirFecha(ultimoAumento);

            // Calcular diferencia en meses directamente en JS
            const fechaAumento = new Date(fechaFormateada);
            const hoy = new Date();
            const diffMeses = (hoy.getFullYear() - fechaAumento.getFullYear()) * 12
                + (hoy.getMonth() - fechaAumento.getMonth());
            const sinAumento = diffMeses > 3 ? 'NO' : 'SI';

            return { fechaFormateada, sinAumento };
        }

        return null;
    } catch (error) {
        console.log(error);
        return null;
    }
}

async function obtenerCiclos(codigo) {
    try {
        const { data } = await enviarPeticion({
            link: API_LINK,
            op: 'G_CICLOS',
            codigo
        });

        if (!data || !data.length) {
            $('#contenedorCiclos').html('<p class="text-muted">Sin ciclos para mostrar.</p>');
            return { contadorCiclos: 0, moraPromedio: 0 };
        }

        let tabla = `
        <div class="table-responsive tabla-scroll">
            <table class="table table-sm table-striped table-hover table-bordered align-middle tabla-fija" id="tablaCiclos">
                <thead>
                    <tr>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">NÚMERO CICLO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">DESDE</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">HASTA</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">TOTAL FACTURAS</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">FACTURAS CON MORA</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">FACTURAS SIN MORA</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">DÍAS MORA</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">ESTADO CICLO</th>
                    </tr>
                </thead>
                <tbody>`;

        data.forEach(item => {
            tabla += `
                <tr>
                    <td class="size-13">${item.CICLO_NUM ?? ''}</td>
                    <td class="size-13">${item.CICLO_DESDE ?? ''}</td>
                    <td class="size-13">${item.CICLO_HASTA ?? ''}</td>
                    <td class="size-13">${item.TOTAL_FACTURAS ?? 0}</td>
                    <td class="size-13">${item.FACTURAS_CON_MORA ?? 0}</td>
                    <td class="size-13">${item.FACTURAS_SIN_MORA ?? 0}</td>
                    <td class="size-13">${item.TOTAL_DIAS_MORA ?? 0}</td>
                    <td class="size-12 fw-semibold ${item.ESTADO_CICLO === '0' ? 'text-success' : 'text-danger'}">${item.ESTADO_CICLO_TEXT ?? ''}</td>
                </tr>`;
        });

        tabla += '</tbody></table></div>';
        $('#contenedorCiclos').html(tabla);
        hacerTablaOrdenable('#tablaCiclos');

        let contadorCiclos = 0;

        for (const item of data) {
            if (item.ESTADO_CICLO === '0') {
                contadorCiclos++;
            } else {
                break;
            }
        }

        const primerosCuatroCiclos = data.slice(0, 4);

        const sumaPromedios = primerosCuatroCiclos.reduce((acumulador, item) => {
            const diasMora = Number(item.TOTAL_DIAS_MORA) || 0;
            const facturasMora = Number(item.FACTURAS_CON_MORA) || 0;

            return acumulador + (facturasMora > 0 ? diasMora / facturasMora : 0);
        }, 0);

        const moraPromedio = Math.round(sumaPromedios / 4) || 0;

        // Guardar datos para los botones info
        datosCiclosGlobal = primerosCuatroCiclos.map(item => {
            const dm = Number(item.TOTAL_DIAS_MORA) || 0;
            const fmora = Number(item.FACTURAS_CON_MORA) || 0;
            return {
                ciclo: item.CICLO_NUM,
                desde: item.CICLO_DESDE,
                hasta: item.CICLO_HASTA,
                diasMora: dm,
                facturasMora: fmora,
                promCiclo: fmora > 0 ? (dm / fmora).toFixed(2) : '0'
            };
        });

        todosCiclosGlobal = data.map(item => ({
            ciclo: item.CICLO_NUM,
            desde: item.CICLO_DESDE,
            hasta: item.CICLO_HASTA,
            totalFacturas: Number(item.TOTAL_FACTURAS) || 0,
            facturasMora: Number(item.FACTURAS_CON_MORA) || 0,
            diasMora: Number(item.TOTAL_DIAS_MORA) || 0,
            estado: item.ESTADO_CICLO,
            estadoTexto: item.ESTADO_CICLO_TEXT
        }));

        return { contadorCiclos, moraPromedio };
    } catch (error) {
        console.log(error);
        return { contadorCiclos: 0, moraPromedio: 0 };
    }
}

async function obtenerDetalleCiclos(codigo) {
    try {
        const { data } = await enviarPeticion({
            link: API_LINK,
            op: 'G_DETALLE_CICLOS',
            codigo
        });

        if (!data || !data.length) {
            $('#contenedorDetalle').html('<p class="text-muted">Sin facturas para mostrar.</p>');
            return;
        }

        let tabla = `
        <div class="table-responsive tabla-scroll">
            <table class="table table-sm table-striped table-hover table-bordered align-middle tabla-fija" id="tablaDetalleCiclos">
                <thead>
                    <tr>
                        <th class="bag-info size-th no-wrap" data-sort="text">DOCUMENTO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">TIPO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">AÑO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">NOMBRE CLIENTE</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">CONDICIÓN</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">DÍAS</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">DÍAS PAGO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">FECHA BASE</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">FECHA VCTO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">FECHA PAGO</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">FECHA COMPEN.</th>
                        <th class="bag-info size-th no-wrap" data-sort="text">ESTADO</th>
                        <th class="bag-info size-th no-wrap" data-sort="numeric">IMPORTE</th>
                    </tr>
                </thead>
                <tbody>`;

        data.forEach(item => {
            tabla += `
                <tr>
                    <td class="size-13">${item.BELNR ?? ''}</td>
                    <td class="size-13">${item.BLART ?? ''}</td>
                    <td class="size-13">${item.GJAHR ?? ''}</td>
                    <td class="size-12">${item.NOMBRE_CLIENTE ?? ''}</td>
                    <td class="size-13">${item.CONDICION_PAGO ?? ''}</td>
                    <td class="size-13">${item.DIAS ?? ''}</td>
                    <td class="size-13">${item.DIAS_PAGO ?? ''}</td>
                    <td class="size-13">${item.FECHA_BASE ?? ''}</td>
                    <td class="size-13">${item.FECHA_VENCIMIENTO ?? ''}</td>
                    <td class="size-13">${item.FECHA_PAGO ?? ''}</td>
                    <td class="size-13">${item.FECHA_COMPENSACION ?? ''}</td>
                    <td class="size-12">${item.ESTADO ?? ''}</td>
                    <td class="size-13">${formatoMoneda(item.IMPORTE)}</td>
                </tr>`;
        });

        tabla += '</tbody></table></div>';
        $('#contenedorDetalle').html(tabla);
        hacerTablaOrdenable('#tablaDetalleCiclos');
    } catch (error) {
        console.log(error);
    }
}

// ===================== EJECUCIÓN DE LAS FUNCIONALIDADES =====================
$(function () {

    // ---------- CALCULADORA CUPO INICIAL ----------

    $('#score1, #score2').on('change', function () {
        const scoreExterno = $('#score1').val();
        const scoreInterno = $('#score2').val();

        if (!scoreExterno || !scoreInterno) {
            $('#cupoMaximo, #nivelRiesgo, #factorRiesgo, #cupoAjusRiesgo').val('').trigger('change');
            return;
        }

        const cupo = matrizMaxCupo?.[scoreExterno]?.[scoreInterno] ?? 0;
        const nivel = Math.max(niveles[scoreExterno], niveles[scoreInterno]);

        $('#cupoMaximo').val(formatoMoneda(cupo)).trigger('change');
        $('#nivelRiesgo').val(nivel);
        $('#factorRiesgo').val(factores[nivel]);

        if (scoreExterno === 'E' || scoreInterno === 'E') {
            $('#cupoAjusRiesgo').val(formatoMoneda(0)).trigger('change');
        } else {
            const cupoMaximoEnt = valorNumerico('#cupoMaximo');
            const factorRiesgo = valorDecimalComa('#factorRiesgo');

            $('#cupoAjusRiesgo').val(formatoMoneda(cupoMaximoEnt * factorRiesgo)).trigger('change');
        }
    });

    $('#perfilCliente').on('change', function () {
        const perfil = $('#perfilCliente').val();

        if (!perfil) {
            $('#multiplicador').val('').trigger('change');
            return;
        }

        $('#multiplicador').val(capacidad[perfil]).trigger('change');
    });

    $('#plazoPago, #compraMensual, #multiplicador').on('change', function () {
        const compraEntero = valorNumerico('#compraMensual');
        let multi = $('#multiplicador').val();
        const plazo = parseInt($('#plazoPago').val()) || 0;

        if (!multi || !compraEntero || !plazo) {
            $('#cupoCapacidad').val('').trigger('change');
            return;
        }

        multi = parseFloat(multi.replace(',', '.')) || 0;

        const cupo = compraEntero * (plazo / 30) * multi;

        $('#cupoCapacidad').val(formatoMoneda(cupo)).trigger('change');
    });

    $('#compraProveedores').on('input', function () {
        let valor = ($(this).val() || '').replace(/[^\d]/g, '');

        $('#compraProveedoresValor').val(valor);

        if (!valor) {
            $(this).val('');
            return;
        }

        $(this).val(formatoMoneda(Number(valor)));
    });

    $('#compraProveedores').on('change', function () {
        const compraProveedores = parseFloat($('#compraProveedoresValor').val()) || 0;

        if (!compraProveedores) {
            $('#cupoProveedores').val('').trigger('change');
            return;
        }

        const cupo = compraProveedores * 1.5;

        $('#cupoProveedores').val(formatoMoneda(cupo)).trigger('change');
    });

    $('#rangoAntiguedad').on('change', function () {
        const antiguedad = $('#rangoAntiguedad').val();

        if (!antiguedad) {
            $('#factorAntiguedad').val('').trigger('change');
            return;
        }

        $('#factorAntiguedad').val(antiguedadDic[antiguedad]).trigger('change');
    });

    $('#activoCorriente, #pasivoCorriente, #activoTotal, #pasivoTotal, #ventasNetas, #utilidadNeta, #valorComercial, #valorComercial2, #compraMensual').on('input', function () {
        let valor = ($(this).val() || '').replace(/[^\d]/g, '');

        if (!valor) {
            $(this).val('');
            return;
        }

        $(this).val(formatoMoneda(Number(valor)));
    });

    $('#activoCorriente2, #activoTotal2, #inventario, #pasivoCorriente2, #pasivoTotal2, #patrimonio, #utilidades, #ventasNetas2, #cupoObjetivo').on('input', function () {
        let valor = ($(this).val() || '').replace(/[^\d]/g, '');

        if (!valor) {
            $(this).val('');
            return;
        }

        $(this).val(formatoMoneda(Number(valor)));
    });

    $('#activoCorriente, #pasivoCorriente').on('change', function () {
        const activo = $('#activoCorriente').val();
        const pasivo = $('#pasivoCorriente').val();

        if (!activo || !pasivo) {
            $('#capitalTrabajo').val('').trigger('change');
            $('#liquidez').val('').trigger('change');
            return;
        }

        const activoEnt = valorNumerico('#activoCorriente');
        const pasivoEnt = valorNumerico('#pasivoCorriente');

        const capital = activoEnt - pasivoEnt;
        $('#capitalTrabajo').val(formatoMoneda(capital)).trigger('change');

        const liquidez = pasivoEnt ? (activoEnt / pasivoEnt).toFixed(1) : 0;
        $('#liquidez').val(liquidez).trigger('change');
    });

    $('#activoTotal, #pasivoTotal').on('change', function () {
        const activo = $('#activoTotal').val();
        const pasivo = $('#pasivoTotal').val();

        if (!activo || !pasivo) {
            $('#endeudamiento').val('').trigger('change');
            return;
        }

        const activoEnt = valorNumerico('#activoTotal');
        const pasivoEnt = valorNumerico('#pasivoTotal');

        const capital = activoEnt ? ((pasivoEnt / activoEnt) * 100).toFixed(1) : '0';

        $('#endeudamiento').val(`${capital}%`).trigger('change');
    });

    $('#ventasNetas, #utilidadNeta').on('change', function () {
        const ventas = $('#ventasNetas').val();
        const utilidad = $('#utilidadNeta').val();

        if (!ventas || !utilidad) {
            $('#margen').val('').trigger('change');
            return;
        }

        const ventasEnt = valorNumerico('#ventasNetas');
        const utilidadEnt = valorNumerico('#utilidadNeta');

        const margen = ventasEnt ? (utilidadEnt / ventasEnt) * 100 : 0;

        $('#margen').val(`${margen}%`).trigger('change');
    });

    $('#margen, #capitalTrabajo, #liquidez, #endeudamiento, #cupoMaximo').on('change', function () {
        const liquidez = $('#liquidez').val();
        const endeudamiento = $('#endeudamiento').val();
        const margen = $('#margen').val();
        const capital = $('#capitalTrabajo').val();
        const cupoMaximo = $('#cupoMaximo').val();

        if (!liquidez || !endeudamiento || !cupoMaximo || !margen || !capital) {
            $('#calificacion').val('').trigger('change');
            return;
        }

        const liquidezEnt = parseFloat($('#liquidez').val()) || 0;
        const endeudamientoEnt = valorNumerico('#endeudamiento');
        const cupoMaximoEnt = valorNumerico('#cupoMaximo');
        const margenEnt = valorNumerico('#margen');
        const capitalEnt = valorNumerico('#capitalTrabajo');

        if (cupoMaximoEnt <= 50000000) {
            $('#calificacion').val('NO APLICA').trigger('change');
            return;
        }

        if (liquidezEnt > 1.5 && endeudamientoEnt / 100 < 0.6 && margenEnt / 100 > 0.03 && capitalEnt > 0) {
            $('#calificacion').val('A').trigger('change');
        } else if (liquidezEnt >= 1.2 && endeudamientoEnt / 100 <= 0.75 && margenEnt / 100 > 0.01 && capitalEnt > 0) {
            $('#calificacion').val('B').trigger('change');
        } else if (liquidezEnt >= 1 && endeudamientoEnt / 100 <= 0.85 && margenEnt / 100 >= 0 && capitalEnt >= 0) {
            $('#calificacion').val('C').trigger('change');
        } else {
            $('#calificacion').val('D').trigger('change');
        }
    });

    $('#calificacion').on('change', function () {
        const calificacion = $('#calificacion').val();

        if (!calificacion) {
            $('#factorFinanciero').val('').trigger('change');
            return;
        }

        if (calificacion === 'NO APLICA') {
            $('#factorFinanciero').val('NO APLICA').trigger('change');
            return;
        }

        $('#factorFinanciero').val(factores2[calificacion] ?? 1).trigger('change');
    });

    $('#factorFinanciero, #cupoMaximo').on('change', function () {
        const factorFinanciero = $('#factorFinanciero').val();
        const cupoMaximo = $('#cupoMaximo').val();

        if (!cupoMaximo) {
            $('#cupoAjusFinanciero').val('').trigger('change');
            return;
        }

        if (factorFinanciero === '' || factorFinanciero === 'NO APLICA') {
            $('#cupoAjusFinanciero').val('').trigger('change');
            return;
        }

        const cupoMaximoEnt = valorNumerico('#cupoMaximo');
        const factorFinancieroEnt = parseFloat($('#factorFinanciero').val()) || 0;

        const cupoAjustado = cupoMaximoEnt * factorFinancieroEnt;

        $('#cupoAjusFinanciero').val(formatoMoneda(cupoAjustado)).trigger('change');
    });

    $('#factorAntiguedad, #cupoAjusRiesgo, #cupoMaximo, #cupoProveedores, #cupoCapacidad').on('change', function () {
        const factorAntiguedad = $('#factorAntiguedad').val();
        const cupoMaximo = $('#cupoMaximo').val();
        const cupoAjusRiesgo = $('#cupoAjusRiesgo').val();
        const cupoProveedores = $('#cupoProveedores').val();
        const cupoCapacidad = $('#cupoCapacidad').val();

        if (!factorAntiguedad || !cupoMaximo || !cupoAjusRiesgo || !cupoProveedores || !cupoCapacidad) {
            $('#cupoAjusAntiguedad').val('');
            return;
        }

        const cupoProveedoresEnt = valorNumerico('#cupoProveedores');
        const cupoAjusRiesgoEnt = valorNumerico('#cupoAjusRiesgo');
        const cupoCapacidadEnt = valorNumerico('#cupoCapacidad');
        const factorAntiguedadEnt = valorDecimalComa('#factorAntiguedad');

        const valorMinimo = Math.min(cupoCapacidadEnt, cupoProveedoresEnt, cupoAjusRiesgoEnt);
        const cupoAjusAntiguedad = valorMinimo * factorAntiguedadEnt;

        $('#cupoAjusAntiguedad').val(formatoMoneda(cupoAjusAntiguedad)).trigger('change');
    });

    $('#cupoAjusFinanciero, #cupoMaximo, #cupoAjusRiesgo, #cupoAjusAntiguedad, #cupoProveedores, #cupoCapacidad').on('change', function () {
        const valores = [
            valorNumerico('#cupoMaximo'),
            valorNumerico('#cupoCapacidad'),
            valorNumerico('#cupoProveedores'),
            valorNumerico('#cupoAjusRiesgo'),
            valorNumerico('#cupoAjusAntiguedad'),
            valorNumerico('#cupoAjusFinanciero')
        ];

        const valoresValidos = valores.filter(valor => valor > 0);

        const valorMinimo = valoresValidos.length > 0
            ? Math.min(...valoresValidos)
            : 0;

        $('#cupoInicial')
            .val(formatoMoneda(valorMinimo))
            .trigger('change')
            .addClass('cupoInicial');
    });

    $('#cupoInicial').on('change', function () {
        const cupoInicial = $('#cupoInicial').val();

        if (!cupoInicial) {
            $('#rangoSugerido').val('');
            return;
        }

        const cupoInicialEnt = valorNumerico('#cupoInicial');

        if (cupoInicialEnt <= 3000000) {
            $('#rangoSugerido').val('R1: ≤3M');
        } else if (cupoInicialEnt <= 5000000) {
            $('#rangoSugerido').val('R2: 3 a 5M');
        } else if (cupoInicialEnt <= 10000000) {
            $('#rangoSugerido').val('R3: 5 a 10M');
        } else if (cupoInicialEnt <= 20000000) {
            $('#rangoSugerido').val('R4: 10 a 20M');
        } else if (cupoInicialEnt <= 50000000) {
            $('#rangoSugerido').val('R5: 20 a 50M');
        } else if (cupoInicialEnt <= 100000000) {
            $('#rangoSugerido').val('R6: 50 a 100M');
        } else {
            $('#rangoSugerido').val('R7: >100M');
        }

        if (cupoInicialEnt < 20000000) {
            $('#rangoCupo').val('<20M');
        } else if (cupoInicialEnt < 50000000) {
            $('#rangoCupo').val('20M a 50M');
        } else if (cupoInicialEnt < 100000000) {
            $('#rangoCupo').val('50M a 100M');
        } else {
            $('#rangoCupo').val('≥100M');
        }

        $('#estadoFinanciero').val(cupoInicialEnt >= 50000000 ? 'SI' : 'NO');

        if (cupoInicialEnt >= 100000000) {
            $('#hipoteca').val('SI').trigger('change');
            $('#revision').val('SI').trigger('change');
        } else {
            $('#hipoteca').val('NO').trigger('change');
            $('#revision').val('NO').trigger('change');
        }
    });

    // Garantías personales según Política (matriz por monto + condiciones SAS).
    // Se recalcula al cambiar tipo de cliente O cupo inicial.
    $('#tipoCliente, #cupoInicial').on('change', function () {
        const cupoInicialEnt = valorNumerico('#cupoInicial');
        const tipoCliente = $('#tipoCliente').val();

        if (!tipoCliente || !cupoInicialEnt) {
            $('#codeudor').val('');
            $('#avalista').val('').trigger('change');
            return;
        }

        // Codeudor: SAS siempre representante legal; persona natural condicional < 20M
        if (tipoCliente === '2') {
            $('#codeudor').val('REPRESENTANTE LEGAL OBLIGATORIO');
        } else if (cupoInicialEnt < 20000000) {
            $('#codeudor').val('CONDICIONAL');
        } else {
            $('#codeudor').val('OBLIGATORIO');
        }

        // Avalista con bien raíz: SAS > 15M; persona natural >= 50M
        if (tipoCliente === '2') {
            $('#avalista').val(cupoInicialEnt <= 15000000 ? 'NO' : 'OBLIGATORIO').trigger('change');
        } else {
            $('#avalista').val(cupoInicialEnt < 50000000 ? 'NO' : 'OBLIGATORIO').trigger('change');
        }
    });

    $('#hipoteca, #avalista, #cupoInicial').on('change', function () {
        const avalista = $('#avalista').val();
        const hipoteca = $('#hipoteca').val();
        const cupoInicial = $('#cupoInicial').val();

        if (!avalista || !hipoteca || !cupoInicial) {
            $('#minimoExigido').val('');
            return;
        }

        const cupoInicialEnt = valorNumerico('#cupoInicial');

        if (avalista === 'OBLIGATORIO' || hipoteca === 'SI') {
            $('#minimoExigido').val(formatoMoneda(cupoInicialEnt * 1.5)).trigger('change');
            $('#aplicariaGarantia').val('SI');
        } else {
            $('#minimoExigido').val('NO APLICA').trigger('change');
            $('#aplicariaGarantia').val('NO');
        }
    });

    $('#minimoExigido, #valorComercial').on('change', function () {
        const minimoExigido = $('#minimoExigido').val();

        if (!minimoExigido) {
            $('#suficiencia').val('');
            return;
        }

        if (minimoExigido === 'NO APLICA') {
            $('#suficiencia').val('NO APLICA');
            return;
        }

        if (!$('#valorComercial').val() || valorNumerico('#valorComercial') === 0) {
            $('#suficiencia').val('FALTA VALOR DEL BIEN');
            return;
        }

        const valorComercial = valorNumerico('#valorComercial');
        const minimoExigidoEnt = valorNumerico('#minimoExigido');

        if (valorComercial >= minimoExigidoEnt) {
            $('#suficiencia').val('GARANTÍA SUFICIENTE');
        } else {
            $('#suficiencia').val('Garantía insuficiente - Reducir cupo o exigir respaldo adicional');
        }
    });

    // ---------- ANÁLISIS FINANCIERO (TAB 3) ----------

    $('#activoCorriente2, #pasivoCorriente2').on('change', function () {
        const activoCorriente = $('#activoCorriente2').val();
        const pasivoCorriente = $('#pasivoCorriente2').val();

        if (!activoCorriente || !pasivoCorriente) {
            $('#capitalTrabajo2, #razonCorriente').val('');
            return;
        }

        const activoCorrienteEnt = valorNumerico('#activoCorriente2');
        const pasivoCorrienteEnt = valorNumerico('#pasivoCorriente2');

        $('#capitalTrabajo2').val(formatoMoneda(activoCorrienteEnt - pasivoCorrienteEnt));
        $('#razonCorriente').val(pasivoCorrienteEnt ? (activoCorrienteEnt / pasivoCorrienteEnt).toFixed(2) : '0.00');
    });

    $('#activoCorriente2, #pasivoCorriente2, #inventario').on('change', function () {
        const activoCorriente = $('#activoCorriente2').val();
        const pasivoCorriente = $('#pasivoCorriente2').val();
        const inventario = $('#inventario').val();

        if (!activoCorriente || !pasivoCorriente || !inventario) {
            $('#pruebaAcida').val('');
            return;
        }

        const activoCorrienteEnt = valorNumerico('#activoCorriente2');
        const pasivoCorrienteEnt = valorNumerico('#pasivoCorriente2');
        const inventarioEnt = valorNumerico('#inventario');

        $('#pruebaAcida').val(pasivoCorrienteEnt ? ((activoCorrienteEnt - inventarioEnt) / pasivoCorrienteEnt).toFixed(2) : '0.00');
    });

    $('#activoTotal2, #pasivoTotal2').on('change', function () {
        const activoTotal = $('#activoTotal2').val();
        const pasivoTotal = $('#pasivoTotal2').val();

        if (!activoTotal || !pasivoTotal) {
            $('#endeudamientoTotal').val('');
            return;
        }

        const activoTotalEnt = valorNumerico('#activoTotal2');
        const pasivoTotalEnt = valorNumerico('#pasivoTotal2');

        $('#endeudamientoTotal').val(`${activoTotalEnt ? Math.round((pasivoTotalEnt / activoTotalEnt) * 100) : 0}%`);
    });

    $('#pasivoCorriente2, #patrimonio').on('change', function () {
        const pasivoCorriente = $('#pasivoCorriente2').val();
        const patrimonio = $('#patrimonio').val();

        if (!pasivoCorriente || !patrimonio) {
            $('#endeudamientoCorto').val('');
            return;
        }

        const pasivoCorrienteEnt = valorNumerico('#pasivoCorriente2');
        const patrimonioEnt = valorNumerico('#patrimonio');

        $('#endeudamientoCorto').val(`${patrimonioEnt ? Math.round((pasivoCorrienteEnt / patrimonioEnt) * 100) : 0}%`);
    });

    $('#patrimonio, #pasivoNoCorriente').on('change', function () {
        const pasivoNoCorriente = $('#pasivoNoCorriente').val();
        const patrimonio = $('#patrimonio').val();

        if (!pasivoNoCorriente || !patrimonio) {
            $('#endeudamientoLargo').val('');
            return;
        }

        const pasivoNoCorrienteEnt = valorNumerico('#pasivoNoCorriente');
        const patrimonioEnt = valorNumerico('#patrimonio');

        $('#endeudamientoLargo').val(patrimonioEnt ? (pasivoNoCorrienteEnt / patrimonioEnt).toFixed(2) : '0.00');
    });

    $('#pasivoTotal2, #patrimonio').on('change', function () {
        const pasivoTotal = $('#pasivoTotal2').val();
        const patrimonio = $('#patrimonio').val();

        if (!pasivoTotal || !patrimonio) {
            $('#apalancamiento').val('');
            return;
        }

        const pasivoTotalEnt = valorNumerico('#pasivoTotal2');
        const patrimonioEnt = valorNumerico('#patrimonio');

        $('#apalancamiento').val(patrimonioEnt ? (pasivoTotalEnt / patrimonioEnt).toFixed(2) : '0.00');
    });

    $('#pasivoCorriente2, #pasivoTotal2').on('change', function () {
        const pasivoTotal = $('#pasivoTotal2').val();
        const pasivoCorriente = $('#pasivoCorriente2').val();

        if (!pasivoCorriente || !pasivoTotal) {
            $('#pasivoNoCorriente').val(formatoMoneda(0));
            return;
        }

        const pasivoCorrienteEnt = valorNumerico('#pasivoCorriente2');
        const pasivoTotalEnt = valorNumerico('#pasivoTotal2');

        $('#pasivoNoCorriente').val(formatoMoneda(pasivoTotalEnt - pasivoCorrienteEnt)).trigger('change');
    });

    $('#utilidades, #ventasNetas2').on('change', function () {
        const utilidades = $('#utilidades').val();
        const ventasNetas = $('#ventasNetas2').val();

        if (!utilidades || !ventasNetas) {
            $('#margenUtilidad, #margenNeto').val('');
            return;
        }

        const utilidadesEnt = valorNumerico('#utilidades');
        const ventasNetasEnt = valorNumerico('#ventasNetas2');

        const margen = ventasNetasEnt ? ((utilidadesEnt / ventasNetasEnt) * 100).toFixed(2) : '0.00';

        $('#margenUtilidad').val(`${margen}%`);
        $('#margenNeto').val(`${margen}%`);
    });

    $('#utilidades, #activoTotal2').on('change', function () {
        const utilidades = $('#utilidades').val();
        const activoTotal = $('#activoTotal2').val();

        if (!utilidades || !activoTotal) {
            $('#roa').val('');
            return;
        }

        const utilidadesEnt = valorNumerico('#utilidades');
        const activoTotalEnt = valorNumerico('#activoTotal2');

        $('#roa').val(`${utilidadesEnt ? Math.round((activoTotalEnt / utilidadesEnt)) : 0}%`);
    });

    $('#utilidades, #patrimonio').on('change', function () {
        const utilidades = $('#utilidades').val();
        const patrimonio = $('#patrimonio').val();

        if (!utilidades || !patrimonio) {
            $('#roe').val('');
            return;
        }

        const utilidadesEnt = valorNumerico('#utilidades');
        const patrimonioEnt = valorNumerico('#patrimonio');

        $('#roe').val(`${patrimonioEnt ? Math.round((utilidadesEnt / patrimonioEnt) * 100) : 0}%`);
    });

    // ---------- CALCULADORA AUMENTO DE CUPO (TAB 2) ----------

    $('#plazoPago2, #promedioUltimo').on('change', function () {
        let plazoPago = $('#plazoPago2').val();
        const promedioUltimo = $('#promedioUltimo').val();

        if (!plazoPago || !promedioUltimo) {
            $('#exposicionTeorica').val('').trigger('change');
            return;
        }

        const promedioUltimoEnt = valorNumerico('#promedioUltimo');
        plazoPago = parseInt(plazoPago) || 0;

        $('#exposicionTeorica').val(formatoMoneda(promedioUltimoEnt * (plazoPago / 30))).trigger('change');
    });

    $('#cupoActual').on('change', function () {
        let cupoActual = $('#cupoActual').val();

        if (!cupoActual) {
            $('#sinMarcaje').val('').trigger('change');
            return;
        }

        $('#sinMarcaje').val(cupoActual.endsWith('0') ? 'SI' : 'NO').trigger('change');
    });

    $('#sinCartera, #sinMarcaje, #sinAcuerdo, #enVigilancia, #sinAumento').on('change', function () {
        const sinCartera = $('#sinCartera').val();
        const sinMarcaje = $('#sinMarcaje').val();
        const sinAcuerdo = $('#sinAcuerdo').val();
        const enVigilancia = $('#enVigilancia').val();
        const sinAumento = $('#sinAumento').val();

        if (!sinCartera || !sinMarcaje || !sinAcuerdo || !enVigilancia || !sinAumento) {
            $('#cumpleHabilitantes').val('').trigger('change');
            return;
        }

        if (sinCartera === 'SI' && sinMarcaje === 'SI' && sinAcuerdo === 'NO' && enVigilancia === 'NO' && sinAumento === 'NO') {
            $('#cumpleHabilitantes').val('SI').trigger('change');
        } else {
            $('#cumpleHabilitantes').val('NO').trigger('change');
        }
    });

    $('#cicloSin').on('change', function () {
        let cicloSin = $('#cicloSin').val();

        if (!cicloSin && cicloSin !== '0') {
            $('#factorEstabi').val('').trigger('change');
            return;
        }

        cicloSin = parseInt(cicloSin) || 0;

        if (cicloSin < 4) {
            $('#factorEstabi').val('0').trigger('change');
        } else if (cicloSin === 4) {
            $('#factorEstabi').val('1').trigger('change');
        } else if (cicloSin === 5) {
            $('#factorEstabi').val('1,1').trigger('change');
        } else {
            $('#factorEstabi').val('1,2').trigger('change');
        }
    });

    $('#moraProm').on('change', function () {
        let moraProm = $('#moraProm').val();

        if (!moraProm && moraProm !== '0') {
            $('#factorComport').val('').trigger('change');
            return;
        }

        moraProm = parseInt(moraProm) || 0;

        if (moraProm === 0) {
            $('#factorComport').val('1,2').trigger('change');
        } else if (moraProm <= 5) {
            $('#factorComport').val('1,1').trigger('change');
        } else if (moraProm <= 10) {
            $('#factorComport').val('1').trigger('change');
        } else if (moraProm <= 20) {
            $('#factorComport').val('0,8').trigger('change');
        } else {
            $('#factorComport').val('0').trigger('change');
        }
    });

    $('#scoreCifin').on('change', function () {
        let scoreCifin = $('#scoreCifin').val();

        if (!scoreCifin) {
            $('#factorScore').val('').trigger('change');
            return;
        }

        scoreCifin = parseInt(scoreCifin) || 0;

        if (scoreCifin >= 800) {
            $('#factorScore').val('1,2').trigger('change');
        } else if (scoreCifin >= 701) {
            $('#factorScore').val('1,1').trigger('change');
        } else if (scoreCifin >= 600) {
            $('#factorScore').val('1').trigger('change');
        } else if (scoreCifin >= 500) {
            $('#factorScore').val('0,8').trigger('change');
        } else {
            $('#factorScore').val('0').trigger('change');
        }
    });

    $('#cumpleHabilitantes, #cupoActual, #exposicionTeorica').on('change', function () {
        let cumpleHabilitantes = $('#cumpleHabilitantes').val();
        let cupoActual = $('#cupoActual').val();
        let exposicionTeorica = $('#exposicionTeorica').val();

        if (cumpleHabilitantes !== 'SI' || !cupoActual || !exposicionTeorica) {
            $('#indiceUtili').val('0').trigger('change');
            return;
        }

        const cupoActualEnt = valorNumerico('#cupoActual');
        const exposicionTeoricaEnt = valorNumerico('#exposicionTeorica');

        $('#indiceUtili').val(cupoActualEnt ? (exposicionTeoricaEnt / cupoActualEnt).toFixed(1).replace('.', ',') : '0').trigger('change');
    });

    $('#exposicionTeorica').on('change', function () {
        let exposicionTeorica = $('#exposicionTeorica').val();

        if (!exposicionTeorica) {
            $('#topeTecnico').val('').trigger('change');
            return;
        }

        const exposicionTeoricaEnt = valorNumerico('#exposicionTeorica');
        $('#topeTecnico').val(formatoMoneda(1.2 * exposicionTeoricaEnt)).trigger('change');
    });

    $('#indiceUtili').on('change', function () {
        let indiceUtili = ($('#indiceUtili').val() || '').replace(',', '.');

        if (!indiceUtili) {
            $('#factorUtili').val('').trigger('change');
            return;
        }

        indiceUtili = parseFloat(indiceUtili) || 0;

        if (indiceUtili >= 0.9) {
            $('#factorUtili').val('1,2').trigger('change');
        } else if (indiceUtili >= 0.8) {
            $('#factorUtili').val('1,1').trigger('change');
        } else if (indiceUtili >= 0.7) {
            $('#factorUtili').val('1').trigger('change');
        } else if (indiceUtili >= 0.6) {
            $('#factorUtili').val('0,8').trigger('change');
        } else {
            $('#factorUtili').val('0').trigger('change');
        }
    });

    $('#promedioUltimo, #promedioPrevio').on('change', function () {
        let promedioUltimo = $('#promedioUltimo').val();
        let promedioPrevio = $('#promedioPrevio').val();

        if (!promedioUltimo || !promedioPrevio) {
            $('#tasaCreci').val('').trigger('change');
            return;
        }

        const promedioUltimoEnt = valorNumerico('#promedioUltimo');
        const promedioPrevioEnt = valorNumerico('#promedioPrevio');

        if (promedioPrevioEnt === 0) {
            // Si no hay compras previas pero sí actuales → crecimiento máximo (>=25%)
            // Si ambos son 0 → sin datos
            if (promedioUltimoEnt > 0) {
                $('#tasaCreci').val('1,00').trigger('change');
            } else {
                $('#tasaCreci').val('0,00').trigger('change');
            }
            return;
        }

        $('#tasaCreci').val((promedioUltimoEnt / promedioPrevioEnt - 1).toFixed(2).replace('.', ',')).trigger('change');
    });

    $('#tasaCreci').on('change', function () {
        let tasaCreci = ($('#tasaCreci').val() || '').replace(',', '.');

        if (!tasaCreci) {
            $('#factorCreci').val('').trigger('change');
            return;
        }

        tasaCreci = parseFloat(tasaCreci) || 0;

        if (tasaCreci >= 0.25) {
            $('#factorCreci').val('1,2').trigger('change');
        } else if (tasaCreci >= 0.1) {
            $('#factorCreci').val('1,1').trigger('change');
        } else if (tasaCreci >= 0) {
            $('#factorCreci').val('1').trigger('change');
        } else {
            $('#factorCreci').val('0,8').trigger('change');
        }
    });

    $('#cupoObjetivo, #cupoActual, #aumentoSin').on('change', function () {
        const cupoObjetivo = $('#cupoObjetivo').val();
        const cupoActual = $('#cupoActual').val();

        if (!cupoObjetivo || !cupoActual) {
            $('#requiereEva').val('').trigger('change');
            return;
        }

        const aumentoSin = $('#aumentoSin').val() === '' ? 0 : valorNumerico('#aumentoSin');
        const cupoObjetivoEnt = valorNumerico('#cupoObjetivo');
        const cupoActualEnt = valorNumerico('#cupoActual');

        if (cupoObjetivoEnt > 50000000 || cupoActualEnt + aumentoSin > 50000000) {
            $('#requiereEva').val('SI').trigger('change');
        } else {
            $('#requiereEva').val('NO').trigger('change');
        }
    });

    $('#razonCorriente2, #endeudamiento2, #capitalPositivo, #utilidadPositiva, #requiereEva').on('change', function () {
        const requiereEva = $('#requiereEva').val();

        if (requiereEva === 'NO') {
            $('#numeroCriterios').val('NO APLICA').trigger('change');
            return;
        }

        const razonCorriente = valorDecimalComa('#razonCorriente2');
        const endeudamiento = parseFloat($('#endeudamiento2').val()) || 0;
        const capitalPositivo = $('#capitalPositivo').val();
        const utilidadPositiva = $('#utilidadPositiva').val();

        const porcentaje = endeudamiento <= 1 ? endeudamiento : endeudamiento / 100;

        const resultado = Number(razonCorriente >= 1.2) + Number(porcentaje <= 0.7) + Number(capitalPositivo === 'SI') + Number(utilidadPositiva === 'SI');

        $('#numeroCriterios').val(resultado).trigger('change');
    });

    $('#numeroCriterios, #requiereEva').on('change', function () {
        const requiereEva = $('#requiereEva').val();
        const numeroCriterios = parseInt($('#numeroCriterios').val()) || 0;

        if (requiereEva === 'NO') {
            $('#factorFinan').val('1').trigger('change');
            return;
        }

        if (numeroCriterios === 4) {
            $('#factorFinan').val('1,1').trigger('change');
        } else if (numeroCriterios === 3) {
            $('#factorFinan').val('1').trigger('change');
        } else {
            $('#factorFinan').val('0').trigger('change');
        }
    });

    $('#factorUtili, #cumpleHabilitantes, #exposicionTeorica, #cupoActual').on('change', function () {
        const factorUtili = valorDecimalComa('#factorUtili');
        const cumpleHabilitantes = $('#cumpleHabilitantes').val();
        const exposicionTeoricaEnt = valorNumerico('#exposicionTeorica');
        const cupoActualEnt = valorNumerico('#cupoActual');

        if (cumpleHabilitantes !== 'SI' || factorUtili === 0 || !exposicionTeoricaEnt || !cupoActualEnt) {
            $('#aumentoBase').val(formatoMoneda(0)).trigger('change');
            return;
        }

        const minimo = Math.min(exposicionTeoricaEnt * factorUtili, exposicionTeoricaEnt * 1.5) - cupoActualEnt;
        const maximo = Math.max(0, minimo);

        $('#aumentoBase').val(formatoMoneda(maximo)).trigger('change');
    });

    $('#aumentoBase, #factorEstabi, #factorComport, #factorScore, #factorUtili, #factorCreci').on('change', function () {
        const aumentoBaseEnt = valorNumerico('#aumentoBase');
        const factorEstabi = $('#factorEstabi').val();
        const factorComport = $('#factorComport').val();
        const factorScore = $('#factorScore').val();
        const factorUtili = $('#factorUtili').val();
        const factorCreci = $('#factorCreci').val();

        if (aumentoBaseEnt === 0 || !factorEstabi || !factorComport || !factorScore || !factorUtili || !factorCreci) {
            $('#aumentoSin').val(formatoMoneda(0)).trigger('change');
            return;
        }

        const factorEstabiEnt = valorDecimalComa('#factorEstabi');
        const factorComportEnt = valorDecimalComa('#factorComport');
        const factorScoreEnt = valorDecimalComa('#factorScore');
        const factorUtiliEnt = valorDecimalComa('#factorUtili');
        const factorCreciEnt = valorDecimalComa('#factorCreci');

        if (factorEstabiEnt === 0 || factorComportEnt === 0 || factorScoreEnt === 0 || factorUtiliEnt === 0 || factorCreciEnt === 0) {
            $('#aumentoSin').val(formatoMoneda(0)).trigger('change');
        } else {
            $('#aumentoSin').val(formatoMoneda(aumentoBaseEnt * factorEstabiEnt * factorComportEnt * factorScoreEnt * factorCreciEnt)).trigger('change');
        }
    });

    $('#aumentoSin, #factorFinan').on('change', function () {
        const aumentoSinEnt = valorNumerico('#aumentoSin');
        const factorFinan = $('#factorFinan').val();

        if (aumentoSinEnt === 0 || !factorFinan) {
            $('#aumentoFinal').val(formatoMoneda(0)).trigger('change');
            return;
        }

        const factorFinanEnt = valorDecimalComa('#factorFinan');
        $('#aumentoFinal').val(formatoMoneda(aumentoSinEnt * factorFinanEnt)).trigger('change');
    });

    $('#aumentoFinal, #topeTecnico, #cupoActual').on('change', function () {
        const aumentoFinalEnt = valorNumerico('#aumentoFinal');
        const topeTecnico = $('#topeTecnico').val();
        const cupoActual = $('#cupoActual').val();

        if (aumentoFinalEnt === 0 || !topeTecnico || !cupoActual) {
            $('#aumentoSugerido').val(formatoMoneda(0)).trigger('change');
            return;
        }

        const topeTecnicoEnt = valorNumerico('#topeTecnico');
        const cupoActualEnt = valorNumerico('#cupoActual');

        const minimo = Math.min(aumentoFinalEnt, topeTecnicoEnt - cupoActualEnt);
        const maximo = Math.max(0, minimo);

        $('#aumentoSugerido').val(formatoMoneda(maximo)).trigger('change');
    });

    $('#aumentoSugerido, #cupoActual').on('change', function () {
        const aumentoSugeridoEnt = valorNumerico('#aumentoSugerido');
        const cupoActualEnt = valorNumerico('#cupoActual');

        if (aumentoSugeridoEnt === 0 || !cupoActualEnt) {
            $('#nuevoCupo').val(formatoMoneda(0)).trigger('change');
            return;
        }

        $('#nuevoCupo').val(formatoMoneda(aumentoSugeridoEnt + cupoActualEnt)).trigger('change');
    });

    $('#nuevoCupo, #cupoActual, #cumpleHabilitantes, #factorEstabi, #factorComport, #factorScore, #factorUtili, #factorCreci, #requiereEva, #factorFinan, #topeTecnico').on('change', function () {
        const cumpleHabilitantes = $('#cumpleHabilitantes').val();
        const requiereEva = $('#requiereEva').val();
        const factorEstabi = valorDecimalComa('#factorEstabi');
        const factorComport = valorDecimalComa('#factorComport');
        const factorScore = valorDecimalComa('#factorScore');
        const factorUtili = valorDecimalComa('#factorUtili');
        const factorCreci = valorDecimalComa('#factorCreci');
        const factorFinan = valorDecimalComa('#factorFinan');
        const topeTecnicoEnt = valorNumerico('#topeTecnico');
        const cupoActualEnt = valorNumerico('#cupoActual');
        const nuevoCupoEnt = valorNumerico('#nuevoCupo');

        // Evaluar semáforo primero (no depende de nuevoCupo)
        if (cumpleHabilitantes !== 'SI' || factorEstabi === 0 || factorComport === 0 || factorScore === 0 || factorUtili === 0 || factorCreci === 0 || factorFinan === 0 || (topeTecnicoEnt && cupoActualEnt >= topeTecnicoEnt)) {
            $('#semaforo').val('ROJO').trigger('change');
            $('#semaforo').css('background-color', '#f18383');
        } else if (requiereEva === 'SI') {
            $('#semaforo').val('AMARILLO').trigger('change');
            $('#semaforo').css('background-color', '#f5f58e');
        } else {
            $('#semaforo').val('VERDE').trigger('change');
            $('#semaforo').css('background-color', '#76eb76');
        }

        // Garantías solo si hay nuevo cupo
        if (nuevoCupoEnt === 0 || !cupoActualEnt) {
            return;
        }

        if (nuevoCupoEnt < 20000000) {
            $('#rangoCupo2').val('<20M');
        } else if (nuevoCupoEnt < 50000000) {
            $('#rangoCupo2').val('20M–50M');
        } else if (nuevoCupoEnt < 100000000) {
            $('#rangoCupo2').val('50M–100M');
        } else {
            $('#rangoCupo2').val('≥100M');
        }

        $('#estadoFinanciero2').val(nuevoCupoEnt >= 50000000 ? 'SI' : 'NO');

        if (nuevoCupoEnt >= 100000000) {
            $('#hipoteca2').val('SI').trigger('change');
            $('#revision2').val('SI').trigger('change');
        } else {
            $('#hipoteca2').val('NO').trigger('change');
            $('#revision2').val('NO').trigger('change');
        }
    });

    $('#semaforo, #cupoActual, #topeTecnico').on('change', function () {
        const semaforo = $('#semaforo').val();
        const topeTecnicoEnt = valorNumerico('#topeTecnico');
        const cupoActualEnt = valorNumerico('#cupoActual');

        if (!semaforo) {
            $('#textSmall').text('');
            $('#semaforo').css('background-color', '#dee2e6');
            return;
        }

        if (semaforo === 'ROJO') {
            if (topeTecnicoEnt && cupoActualEnt >= topeTecnicoEnt) {
                $('#textSmall').text('No elegible: el cupo actual ya alcanzó o supera el tope técnico (1,5*promedio mensual 4m)');
            } else {
                $('#textSmall').text('No elegible: incumple habilitantes y/o algún factor quedó en 0');
            }
        } else if (semaforo === 'AMARILLO') {
            $('#textSmall').text('Elegible, pero requiere evaluación financiera (nuevo cupo proyectado > 50.000.000)');
        } else {
            $('#textSmall').text('Elegible para aumento de cupo');
        }
    });

    $('#tipoCliente2, #nuevoCupo').on('change', function () {
        const nuevoCupoEnt = valorNumerico('#nuevoCupo');
        const tipoCliente = $('#tipoCliente2').val();

        if (!tipoCliente || !nuevoCupoEnt) {
            $('#codeudor2').val('');
            return;
        }

        if (tipoCliente === '2') {
            $('#codeudor2').val('REPRESENTANTE LEGAL OBLIGATORIO');
        } else if (nuevoCupoEnt < 20000000) {
            $('#codeudor2').val('CONDICIONAL');
        } else {
            $('#codeudor2').val('OBLIGATORIO');
        }

        if (tipoCliente === '2') {
            $('#avalista2').val(nuevoCupoEnt <= 15000000 ? 'NO' : 'OBLIGATORIO').trigger('change');
        } else {
            $('#avalista2').val(nuevoCupoEnt < 50000000 ? 'NO' : 'OBLIGATORIO').trigger('change');
        }
    });

    $('#hipoteca2, #avalista2, #nuevoCupo').on('change', function () {
        const avalista = $('#avalista2').val();
        const hipoteca = $('#hipoteca2').val();
        const nuevoCupo = $('#nuevoCupo').val();

        if (!avalista || !hipoteca || !nuevoCupo) {
            $('#minimoExigido2').val('');
            return;
        }

        const nuevoCupoEnt = valorNumerico('#nuevoCupo');

        if (avalista === 'OBLIGATORIO' || hipoteca === 'SI') {
            $('#minimoExigido2').val(formatoMoneda(nuevoCupoEnt * 1.5)).trigger('change');
            $('#aplicaGaran').val('SI');
        } else {
            $('#minimoExigido2').val('NO APLICA').trigger('change');
            $('#aplicaGaran').val('NO');
        }
    });

    $('#minimoExigido2, #valorComercial2').on('change', function () {
        const minimoExigido = $('#minimoExigido2').val();

        if (minimoExigido === 'NO APLICA') {
            $('#suficiencia2').val('NO APLICA');
            return;
        }

        if (!$('#valorComercial2').val() || valorNumerico('#valorComercial2') === 0) {
            $('#suficiencia2').val('FALTA VALOR DEL BIEN');
            return;
        }

        const valorComercial = valorNumerico('#valorComercial2');
        const minimoExigidoEnt = valorNumerico('#minimoExigido2');

        if (valorComercial >= minimoExigidoEnt) {
            $('#suficiencia2').val('GARANTÍA SUFICIENTE');
        } else {
            $('#suficiencia2').val('Garantía insuficiente - Reducir cupo o exigir respaldo adicional');
        }
    });

    // ---------- BÚSQUEDA DE CLIENTE (Tom Select, reemplaza jQuery UI autocomplete) ----------

    if (document.getElementById('codigo')) {
        selectCodigo = new TomSelect('#codigo', {
            valueField: 'codigo_sap',
            labelField: 'label',
            searchField: ['label'],
            maxItems: 1,
            create: false,
            allowEmptyOption: true,
            placeholder: 'Buscar cliente por código o nombre (mín. 3 caracteres)...',
            shouldLoad: function (query) {
                return query.length >= 3;
            },
            load: function (query, callback) {
                obtenerDatosTercero(query).then(function (data) {
                    const opciones = (data || []).map(function (item) {
                        return {
                            codigo_sap: item.CODIGO_SAP,
                            label: `${item.CODIGO_SAP} - ${item.NOMBRES}`,
                            REGIONAL: item.REGIONAL,
                            CUPO_CREDITO: item.CUPO_CREDITO,
                            DIAS: item.DIAS,
                            NIT: item.NIT,
                            RAZON_COMERCIAL: item.RAZON_COMERCIAL,
                            NOMBRES: item.NOMBRES
                        };
                    });
                    callback(opciones);
                }).catch(function () {
                    callback();
                });
            },
            onItemAdd: async function (value) {
                const item = this.options[value];
                if (!item) return;

                $('#codigoAumento').val(value);
                $('#nitAumento').val(item.NIT || '');
                $('#razonComercialAumento').val(item.RAZON_COMERCIAL || '');
                $('#nombresAumento').val(item.NOMBRES || '');

                LoadImg('Obteniendo información...');
                try {
                    const data2 = await obtenerComprasTercero(value);
                    const item2 = await obtenerCiclos(value);
                    const sinCartera = await obtenerCartera(value);
                    const item3 = await obtenerUltimoAumento(value);

                    const promUlt = Math.round(parseFloat(data2[0]?.PROMEDIOULTIMOS4MESES) || 0);
                    const promPrev = Math.round(parseFloat(data2[0]?.PROMEDIO4MESESPREVIOS) || 0);
                    const cupoCredito = parseFloat(item.CUPO_CREDITO) || 0;
                    const dias = item.DIAS ?? '';

                    $('#promedioUltimo').val(formatoMoneda(promUlt)).trigger('change');
                    $('#promedioPrevio').val(formatoMoneda(promPrev)).trigger('change');
                    $('#regional').val(item.REGIONAL ?? '');
                    $('#cupoActual').val(formatoMoneda(cupoCredito)).trigger('change');
                    $('#plazoPago2').val(dias).trigger('change');
                    $('#cicloSin').val(item2.contadorCiclos).trigger('change');
                    $('#moraProm').val(item2.moraPromedio).trigger('change');
                    $('#sinCartera').val(sinCartera).trigger('change');
                    $('#fechaAumento').val(item3 ? item3.fechaFormateada : '').trigger('change');
                    $('#sinAumento').val(item3 ? item3.sinAumento : '').trigger('change');
                    $('#spanBtn').removeClass('d-none');
                } catch (error) {
                    console.log(error);
                    notificar('Error', 'No fue posible obtener la información del cliente.', 'error');
                } finally {
                    UnloadImg();
                }
            },
            onItemRemove: function () {
                $('#spanBtn').addClass('d-none');
            }
        });
    }

    // Tom Select para buscar por codigo SAP en el historial
    if (document.getElementById('codigoBusqueda')) {
        selectCodigoBusqueda = new TomSelect('#codigoBusqueda', {
            valueField: 'codigo_sap',
            labelField: 'label',
            searchField: ['label'],
            maxItems: 1,
            create: false,
            allowEmptyOption: true,
            placeholder: 'Buscar cliente por código o nombre (mín. 3 caracteres)...',
            shouldLoad: function (query) {
                return query.length >= 3;
            },
            load: function (query, callback) {
                obtenerDatosTercero(query).then(function (data) {
                    const opciones = (data || []).map(function (item) {
                        return {
                            codigo_sap: item.CODIGO_SAP,
                            label: item.CODIGO_SAP + ' - ' + item.NOMBRES
                        };
                    });
                    callback(opciones);
                }).catch(function () {
                    callback();
                });
            },
            onItemAdd: function () {
                cargarHistorial();
            },
            onItemRemove: function () {
                cargarHistorial();
            }
        });
    }

    $('#btnDetalle').on('click', async function () {
        const codigo = selectCodigo ? selectCodigo.getValue() : '';

        if (!codigo) {
            notificar('Atención', 'Seleccione primero un cliente.', 'warning');
            return;
        }

        LoadImg('Cargando...');
        await obtenerDetalleCiclos(codigo);
        UnloadImg();

        new bootstrap.Modal(document.getElementById('modalDetalles')).show();
    });

    // ---------- TABS / CONTROL DE PESTAÑA ACTIVA ----------

    $('#tabUno').on('click', function () {
        $('#banderaTab').val('1');
    });

    $('#tabDos').on('click', function () {
        $('#banderaTab').val('2');
    });

    $('#tabTres').on('click', function () {
        $('#banderaTab').val('3');
    });

    // ---------- LIMPIAR ----------

    $('#btnLimpiar').on('click', function () {
        Swal.fire({
            title: '¿Limpiar formulario?',
            text: 'Se perderán todos los datos ingresados en la calculadora.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, limpiar',
            cancelButtonText: 'Cancelar'
        }).then(function (resultado) {
            if (!resultado.isConfirmed) return;

            $('input, select, textarea').not('#TxtRolId, #TxtIdu, #TxtCodSap, #Organizacion, #oficina, #Rol').val('');
            $('input[type="checkbox"], input[type="radio"]').prop('checked', false);
            $('#contenedorCiclos, #contenedorDetalle').empty();
            $('#semaforo').css('background-color', '');
            $('#textSmall').text('');
            $('#spanBtn').addClass('d-none');
            $('#cupoInicial').removeClass('cupoInicial');
            datosCiclosGlobal = [];
            todosCiclosGlobal = [];

            if (selectCodigo) {
                selectCodigo.clear(true);
                selectCodigo.clearOptions();
            }

            setModoSoloLectura(false);

            notificar('Listo', 'Formulario limpiado correctamente.', 'success');
        });
    });

    // ===================== BOTONES INFO (i) - EXPLICACIÓN DE FÓRMULAS =====================

    function v(sel) { return $(sel).val() || ''; }
    function vn(sel) { return valorNumerico(sel); }
    function vdc(sel) { return valorDecimalComa(sel); }
    function fm(n) { return formatoMoneda(n); }

    const infoFormulas = {
        scoreExterno() {
            const sel = v('#score1');
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.75rem;">';
            html += '<thead class="table-light"><tr><th>Cat.</th><th>Score</th><th>Nivel de Riesgo</th><th>Descripción</th></tr></thead><tbody>';
            const filas = [
                ['A', '≥800', 'Riesgo muy bajo', 'Excelente comportamiento crediticio'],
                ['B', '701-799', 'Riesgo bajo', 'Buen comportamiento crediticio'],
                ['C', '600-700', 'Riesgo medio', 'Riesgo aceptable con restricciones'],
                ['D', '500-599', 'Riesgo alto', 'Riesgo elevado'],
                ['E', '≤500', 'Riesgo crítico', 'No apto para crédito']
            ];
            filas.forEach(f => {
                const activa = sel === f[0] ? ' class="table-primary fw-bold"' : '';
                html += `<tr${activa}><td>${f[0]}</td><td>${f[1]}</td><td>${f[2]}</td><td>${f[3]}</td></tr>`;
            });
            html += '</tbody></table>';
            if (sel) html += `<strong>Seleccionado:</strong> ${sel}`;
            else html += '<em>No se ha seleccionado categoría.</em>';
            return html;
        },
        scoreInterno() {
            const sel = v('#score2');
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.72rem;">';
            html += '<thead class="table-light"><tr><th>Cat.</th><th>Nivel</th><th>Características clave</th></tr></thead><tbody>';
            const filas = [
                ['A', 'Riesgo muy bajo', 'Sin moras previas reportadas en el último año. Trayectoria ≥2 años en el mercado. Facturas de otros proveedores ≥ $10M en condición de crédito. Concepto altamente favorable de referencias comerciales externas presentadas. Referencia interna favorable (si existe). Negocio consolidado y en crecimiento. Establecimiento con ubicación estable y verificable. Alto potencial de compras y crecimiento.'],
                ['B', 'Riesgo bajo', 'Máximo 1 mora previa ≤ 15 días en el último año. Antigüedad ≥2 años en el mercado. Facturas de otros proveedores ≥ 5 millones en condición de crédito. Concepto favorable de referencias comerciales externas presentadas. Referencia interna favorable (si existe). Negocio consolidado y formalizado. Volumen de compra esperado medio - alto.'],
                ['C', 'Riesgo medio', 'Máximo 3 moras previas ≤ 20 días en total en el último año. Antigüedad ≥2 años en el mercado o negocio reciente con respaldo. Facturas de otros proveedores entre $1M - $5M en condición de crédito. Referencias externas favorables. Referencia interna neutra o inexistente. Cliente nuevo con comportamiento estable.'],
                ['D', 'Riesgo alto', 'Más de 3 moras previas ≤ 30 días en total en el último año. Antigüedad ≤1 año en el mercado. Facturas de otros proveedores ≤ 1M en condición de crédito o compras principalmente de contado. Referencias externas no favorables o insuficientes. Referencia interna no favorable o inexistente. Negocio con baja formalización o poca evidencia de operación. Volumen de compra esperado bajo.'],
                ['E', 'Riesgo crítico', 'Moras > 30 días o incumplimientos reiterados en el último año. Antigüedad ≤ 1 año o negocio no consolidado. Sin historial de compras a crédito con otros proveedores. Referencias externas no favorables o inexistentes. Referencia interna negativa. Señales de alerta operativa o inconsistencia documental. No apto para crédito.']
            ];
            filas.forEach(f => {
                const activa = sel === f[0] ? ' class="table-primary fw-bold"' : '';
                html += `<tr${activa}><td>${f[0]}</td><td>${f[1]}</td><td style="max-width:380px;">${f[2]}</td></tr>`;
            });
            html += '</tbody></table>';
            if (sel) html += `<strong>Seleccionado:</strong> ${sel}`;
            else html += '<em>No se ha seleccionado categoría.</em>';
            return html;
        },
        cicloSin() {
            if (!todosCiclosGlobal.length) return 'Regla: se cuentan ciclos consecutivos sin mora desde el más reciente. Al encontrar uno con mora, se detiene.\n\nNo hay datos de ciclos.';
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.78rem;">';
            html += '<thead><tr><th>Ciclo</th><th>Desde</th><th>Hasta</th><th>Fact.</th><th>Con Mora</th><th>Días Mora</th><th>Estado</th><th></th></tr></thead><tbody>';
            let contador = 0, detuvo = false;
            todosCiclosGlobal.forEach(c => {
                const sinMora = c.estado === '0';
                let cuenta;
                if (sinMora && !detuvo) { contador++; cuenta = '✓'; }
                else if (!sinMora && !detuvo) { detuvo = true; cuenta = '<span class="text-danger fw-bold">✗ detiene</span>'; }
                else { cuenta = '—'; }
                const color = sinMora ? 'text-success' : 'text-danger';
                html += `<tr><td>${c.ciclo}</td><td>${c.desde}</td><td>${c.hasta}</td><td>${c.totalFacturas}</td><td class="${c.facturasMora > 0 ? 'text-danger fw-bold' : ''}">${c.facturasMora}</td><td class="${c.diasMora > 0 ? 'text-danger fw-bold' : ''}">${c.diasMora}</td><td class="${color} fw-semibold">${c.estadoTexto}</td><td>${cuenta}</td></tr>`;
            });
            html += '</tbody></table>';
            html += `<strong>Ciclos consecutivos sin mora:</strong> ${contador}`;
            return html;
        },
        exposicionTeorica() {
            const prom = v('#promedioUltimo'), plazo = v('#plazoPago2');
            if (!prom || !plazo) return 'Fórmula: Promedio Últimos 4 Meses × (Plazo Pago / 30)\nFaltan datos para calcular.';
            const promE = vn('#promedioUltimo'), plazoE = parseInt(plazo) || 0;
            return `Fórmula: Promedio Últimos 4 Meses × (Plazo Pago / 30)\n\n${fm(promE)} × (${plazoE} / 30) = ${fm(promE * (plazoE / 30))}`;
        },
        moraProm() {
            if (!datosCiclosGlobal.length) return 'Fórmula: promedio de (Días Mora / Facturas con Mora) de los primeros 4 ciclos, dividido entre 4.\n\nNo hay datos de ciclos.';
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.78rem;">';
            html += '<thead><tr><th>Ciclo</th><th>Desde</th><th>Hasta</th><th>Días Mora</th><th>Fact. Mora</th><th>Prom. Ciclo</th></tr></thead><tbody>';
            let suma = 0;
            datosCiclosGlobal.forEach(c => {
                const p = parseFloat(c.promCiclo) || 0;
                suma += p;
                html += `<tr><td>${c.ciclo}</td><td>${c.desde}</td><td>${c.hasta}</td><td>${c.diasMora}</td><td>${c.facturasMora}</td><td>${c.promCiclo}</td></tr>`;
            });
            html += '</tbody></table>';
            html += `<strong>Suma promedios:</strong> ${suma.toFixed(2)}\n`;
            html += `<strong>÷ 4 =</strong> ${(suma / 4).toFixed(2)}\n`;
            html += `<strong>Redondeado:</strong> ${Math.round(suma / 4)}`;
            return html;
        },
        sinMarcaje() {
            const cupo = v('#cupoActual');
            if (!cupo) return 'Se evalúa si el cupo actual termina en 0.\nFaltan datos.';
            return `Regla: el cupo actual termina en "0" → SI (sin marcaje)\n\nCupo actual: ${cupo}\nTermina en "0": ${cupo.endsWith('0') ? 'SÍ → SI' : 'NO → NO'}`;
        },
        sinAumento() {
            const fecha = v('#fechaAumento');
            if (!fecha) return 'Regla: ¿Se le ha hecho aumento en los últimos 3 meses?\nSI = sí le hicieron aumento, NO = no le han hecho\nFaltan datos.';
            const f = new Date(fecha), hoy = new Date();
            const diff = (hoy.getFullYear() - f.getFullYear()) * 12 + (hoy.getMonth() - f.getMonth());
            return `Regla: ¿Se le ha hecho aumento en los últimos 3 meses?\nSI = sí (diferencia ≤ 3), NO = no (diferencia > 3)\nPara cumplir habilitantes debe ser NO.\n\nFecha último aumento: ${fecha}\nFecha actual: ${hoy.toISOString().substring(0, 10)}\nDiferencia: ${diff} meses\n${diff <= 3 ? `${diff} ≤ 3 → SI (le hicieron aumento)` : `${diff} > 3 → NO (no le han hecho)`}`;
        },
        cumpleHabilitantes() {
            const sc = v('#sinCartera'), sm = v('#sinMarcaje'), sa = v('#sinAcuerdo'), ev = v('#enVigilancia'), su = v('#sinAumento');
            return `Regla: TODOS deben cumplir\n\n• Sin Cartera Vencida > 5 Días = ${sc} ${sc === 'SI' ? '✓' : '✗'}\n• Sin Marcajes Reducción = ${sm} ${sm === 'SI' ? '✓' : '✗'}\n• ¿Ha incumplido acuerdos? = ${sa} ${sa === 'NO' ? '✓ (NO = no ha incumplido)' : '✗ (SI = ha incumplido)'}\n• En Vigilancia = ${ev} ${ev === 'NO' ? '✓ (NO = no está)' : '✗ (SI = está en vigilancia)'}\n• Aumento últimos 3 meses = ${su} ${su === 'NO' ? '✓ (NO = no le hicieron)' : '✗ (SI = le hicieron aumento)'}\n\nResultado: ${v('#cumpleHabilitantes')}`;
        },
        factorEstabi() {
            const ciclos = v('#cicloSin');
            if (!ciclos && ciclos !== '0') return 'Fórmula: SI(ciclos < 4 → 0; 4 → 1; 5 → 1,1; ≥6 → 1,2)\nFaltan datos.';
            const c = parseInt(ciclos) || 0;
            return `Fórmula: SI(ciclos < 4 → 0; 4 → 1; 5 → 1,1; ≥6 → 1,2)\n\nCiclos sin mora: ${c}\n${c < 4 ? `${c} < 4 → 0` : c === 4 ? '4 → 1' : c === 5 ? '5 → 1,1' : `${c} ≥ 6 → 1,2`}`;
        },
        factorComport() {
            const mora = v('#moraProm');
            if (!mora && mora !== '0') return 'Fórmula: SI(mora=0 → 1,2; ≤5 → 1,1; ≤10 → 1; ≤20 → 0,8; >20 → 0)\nFaltan datos.';
            const m = parseInt(mora) || 0;
            let rango;
            if (m === 0) rango = '0 → 1,2';
            else if (m <= 5) rango = `${m} ≤ 5 → 1,1`;
            else if (m <= 10) rango = `${m} ≤ 10 → 1`;
            else if (m <= 20) rango = `${m} ≤ 20 → 0,8`;
            else rango = `${m} > 20 → 0`;
            return `Fórmula: SI(mora=0 → 1,2; ≤5 → 1,1; ≤10 → 1; ≤20 → 0,8; >20 → 0)\n\nMora promedio: ${m} días\n${rango}`;
        },
        factorScore() {
            const score = v('#scoreCifin');
            if (!score) return 'Fórmula: SI(score≥800 → 1,2; ≥701 → 1,1; ≥600 → 1; ≥500 → 0,8; <500 → 0)\nFaltan datos.';
            const s = parseInt(score) || 0;
            let rango;
            if (s >= 800) rango = `${s} ≥ 800 → 1,2`;
            else if (s >= 701) rango = `${s} ≥ 701 → 1,1`;
            else if (s >= 600) rango = `${s} ≥ 600 → 1`;
            else if (s >= 500) rango = `${s} ≥ 500 → 0,8`;
            else rango = `${s} < 500 → 0`;
            return `Fórmula: SI(score≥800 → 1,2; ≥701 → 1,1; ≥600 → 1; ≥500 → 0,8; <500 → 0)\n\nScore CIFIN: ${s}\n${rango}`;
        },
        indiceUtili() {
            const ch = v('#cumpleHabilitantes'), cupo = v('#cupoActual'), exp = v('#exposicionTeorica');
            if (ch !== 'SI' || !cupo || !exp) return 'Fórmula: SI(no cumple habilitantes O cupo vacío O exposición vacía → 0; sino → Exposición / Cupo)\n\nCondición no cumplida → 0';
            const cupoE = vn('#cupoActual'), expE = vn('#exposicionTeorica');
            const res = cupoE ? (expE / cupoE).toFixed(1) : '0';
            return `Fórmula: Exposición Teórica / Cupo Actual\n\n${fm(expE)} / ${fm(cupoE)} = ${res}`;
        },
        factorUtili() {
            const idx = (v('#indiceUtili') || '').replace(',', '.');
            if (!idx) return 'Fórmula: SI(índice≥0,9 → 1,2; ≥0,8 → 1,1; ≥0,7 → 1; ≥0,6 → 0,8; <0,6 → 0)\nFaltan datos.';
            const i = parseFloat(idx) || 0;
            let rango;
            if (i >= 0.9) rango = `${i} ≥ 0,9 → 1,2`;
            else if (i >= 0.8) rango = `${i} ≥ 0,8 → 1,1`;
            else if (i >= 0.7) rango = `${i} ≥ 0,7 → 1`;
            else if (i >= 0.6) rango = `${i} ≥ 0,6 → 0,8`;
            else rango = `${i} < 0,6 → 0`;
            return `Fórmula: SI(índice≥0,9 → 1,2; ≥0,8 → 1,1; ≥0,7 → 1; ≥0,6 → 0,8; <0,6 → 0)\n\nÍndice de utilización: ${i}\n${rango}`;
        },
        tasaCreci() {
            const u = v('#promedioUltimo'), p = v('#promedioPrevio');
            if (!u || !p) return 'Fórmula: Promedio Últimos 4M / Promedio 4M Previos - 1\nFaltan datos.';
            const uE = vn('#promedioUltimo'), pE = vn('#promedioPrevio');
            if (pE === 0) return 'Fórmula: Promedio Últimos 4M / Promedio 4M Previos - 1\n\nPromedio previo = 0 → no se puede calcular.';
            const tasa = (uE / pE - 1).toFixed(2);
            return `Fórmula: Promedio Últimos 4M / Promedio 4M Previos - 1\n\n${fm(uE)} / ${fm(pE)} - 1 = ${tasa}`;
        },
        factorCreci() {
            const tasa = (v('#tasaCreci') || '').replace(',', '.');
            if (!tasa) return 'Fórmula: SI(tasa≥0,25 → 1,2; ≥0,1 → 1,1; ≥0 → 1; <0 → 0,8)\nFaltan datos.';
            const t = parseFloat(tasa) || 0;
            let rango;
            if (t >= 0.25) rango = `${t} ≥ 0,25 → 1,2`;
            else if (t >= 0.1) rango = `${t} ≥ 0,1 → 1,1`;
            else if (t >= 0) rango = `${t} ≥ 0 → 1`;
            else rango = `${t} < 0 → 0,8`;
            return `Fórmula: SI(tasa≥0,25 → 1,2; ≥0,1 → 1,1; ≥0 → 1; <0 → 0,8)\n\nTasa de crecimiento: ${t}\n${rango}`;
        },
        requiereEva() {
            const obj = vn('#cupoObjetivo'), cupo = vn('#cupoActual'), aum = v('#aumentoSin') === '' ? 0 : vn('#aumentoSin');
            return `Fórmula: SI(Cupo Objetivo > 50MM O Cupo Actual + Aumento sin FF > 50MM → SI)\n\n• Cupo objetivo: ${fm(obj)} ${obj > 50000000 ? '> 50MM → SI' : '≤ 50MM'}\n• Cupo actual + Aumento sin FF: ${fm(cupo)} + ${fm(aum)} = ${fm(cupo + aum)} ${cupo + aum > 50000000 ? '> 50MM → SI' : '≤ 50MM'}\n\nResultado: ${v('#requiereEva')}`;
        },
        numeroCriterios() {
            const req = v('#requiereEva');
            if (req === 'NO') return 'No requiere evaluación financiera → NO APLICA';
            const rc = vdc('#razonCorriente2'), end = parseFloat($('#endeudamiento2').val()) || 0;
            const pct = end <= 1 ? end : end / 100;
            const cap = v('#capitalPositivo'), uti = v('#utilidadPositiva');
            const r1 = rc >= 1.2 ? 1 : 0, r2 = pct <= 0.7 ? 1 : 0, r3 = cap === 'SI' ? 1 : 0, r4 = uti === 'SI' ? 1 : 0;
            return `Fórmula: suma de criterios cumplidos (máx. 4)\n\n• Razón corriente ≥ 1,2: ${rc} ${r1 ? '✓ (+1)' : '✗ (0)'}\n• Endeudamiento ≤ 70%: ${(pct * 100).toFixed(0)}% ${r2 ? '✓ (+1)' : '✗ (0)'}\n• Capital de trabajo positivo: ${cap} ${r3 ? '✓ (+1)' : '✗ (0)'}\n• Utilidad neta positiva: ${uti} ${r4 ? '✓ (+1)' : '✗ (0)'}\n\nTotal: ${r1 + r2 + r3 + r4}`;
        },
        factorFinan() {
            const req = v('#requiereEva'), n = parseInt($('#numeroCriterios').val()) || 0;
            if (req === 'NO') return 'Fórmula: SI(no requiere evaluación → 1)\n\nNo requiere evaluación financiera → 1';
            let rango;
            if (n === 4) rango = '4 criterios → 1,1';
            else if (n === 3) rango = '3 criterios → 1';
            else rango = `${n} criterios (< 3) → 0`;
            return `Fórmula: SI(no requiere eva → 1; 4 criterios → 1,1; 3 → 1; <3 → 0)\n\nCriterios cumplidos: ${n}\n${rango}`;
        },
        aumentoBase() {
            const ch = v('#cumpleHabilitantes'), fu = vdc('#factorUtili'), exp = vn('#exposicionTeorica'), cupo = vn('#cupoActual');
            if (ch !== 'SI' || fu === 0) {
                let razon = [];
                if (ch !== 'SI') razon.push(`• Habilitantes = ${ch} (debe ser SI)`);
                if (fu === 0) razon.push(`• Factor Utilización = 0 (índice < 0,6 → necesita más compras relativas al cupo)`);
                return `Fórmula: MAX(0, MIN(Exposición×FactorUtili, Exposición×1,5) - Cupo)\n\nResultado: $ 0\n\nMotivo:\n${razon.join('\n')}\n\nPara que sea > 0 se requiere:\n• Cumplir habilitantes (SI)\n• Factor Utilización > 0 (índice ≥ 0,6)`;
            }
            const min = Math.min(exp * fu, exp * 1.5), diff = min - cupo, res = Math.max(0, diff);
            let texto = `Fórmula: MAX(0, MIN(Exposición×FactorUtili, Exposición×1,5) - Cupo)\n\nMIN(${fm(exp)} × ${fu}, ${fm(exp)} × 1,5)\n= MIN(${fm(exp * fu)}, ${fm(exp * 1.5)})\n= ${fm(min)}\n\n${fm(min)} - ${fm(cupo)} = ${fm(diff)}\nMAX(0, ${fm(diff)}) = ${fm(res)}`;
            if (res === 0) {
                texto += `\n\n¿Por qué da $ 0?\nLa exposición ajustada (${fm(min)}) es menor que el cupo actual (${fm(cupo)}).\nEl cupo actual ya cubre la necesidad del cliente.\n\nPara que sea > 0 necesita:\n• Mayor volumen de compras (exposición > cupo), o\n• Un cupo menor al actual`;
            }
            return texto;
        },
        aumentoSin() {
            const base = vn('#aumentoBase'), fe = vdc('#factorEstabi'), fc = vdc('#factorComport'), fs = vdc('#factorScore'), fu = vdc('#factorUtili'), fcr = vdc('#factorCreci');
            if (base === 0) {
                return `Fórmula: AumentoBase × F.Estabilidad × F.Comportamiento × F.Score × F.Crecimiento\n\nResultado: $ 0\n\nMotivo: Aumento Base = $ 0\n(ver explicación del Aumento Base para entender por qué)`;
            }
            if (fe === 0 || fc === 0 || fs === 0 || fu === 0 || fcr === 0) {
                let factores0 = [];
                if (fe === 0) factores0.push(`• F.Estabilidad = 0 (< 4 ciclos sin mora)`);
                if (fc === 0) factores0.push(`• F.Comportamiento = 0 (mora promedio > 20 días)`);
                if (fs === 0) factores0.push(`• F.Score = 0 (score < 500)`);
                if (fu === 0) factores0.push(`• F.Utilización = 0 (índice < 0,6)`);
                if (fcr === 0) factores0.push(`• F.Crecimiento = 0 (no aplica)`);
                return `Fórmula: AumentoBase × F.Estabilidad × F.Comportamiento × F.Score × F.Crecimiento\n\nResultado: $ 0\n\nMotivo: Factor(es) en 0 anulan el aumento:\n${factores0.join('\n')}`;
            }
            const res = base * fe * fc * fs * fcr;
            return `Fórmula: AumentoBase × F.Estabilidad × F.Comportamiento × F.Score × F.Crecimiento\n\n${fm(base)} × ${fe} × ${fc} × ${fs} × ${fcr}\n= ${fm(res)}`;
        },
        aumentoFinal() {
            const aum = vn('#aumentoSin'), ff = vdc('#factorFinan');
            if (aum === 0) return `Fórmula: Aumento sin FF × Factor Financiero\n\nResultado: $ 0\n\nMotivo: Aumento sin FF = $ 0\n(ver explicación anterior)`;
            if (ff === 0) return `Fórmula: Aumento sin FF × Factor Financiero\n\nResultado: $ 0\n\nMotivo: Factor Financiero = 0 (< 3 criterios financieros cumplidos)`;
            return `Fórmula: Aumento sin FF × Factor Financiero\n\n${fm(aum)} × ${ff} = ${fm(aum * ff)}`;
        },
        topeTecnico() {
            const exp = v('#exposicionTeorica');
            if (!exp) return 'Fórmula: 1,2 × Exposición Teórica\nFaltan datos.';
            const expE = vn('#exposicionTeorica');
            return `Fórmula: 1,2 × Exposición Teórica\n\n1,2 × ${fm(expE)} = ${fm(1.2 * expE)}\n\nSi el cupo actual ≥ tope técnico → semáforo ROJO (no elegible)`;
        },
        aumentoSugerido() {
            const af = vn('#aumentoFinal'), tope = vn('#topeTecnico'), cupo = vn('#cupoActual');
            if (af === 0) return `Fórmula: MAX(0, MIN(Aumento Ajustado, Tope Técnico - Cupo))\n\nResultado: $ 0\n\nMotivo: Aumento ajustado final = $ 0\n(ver explicaciones anteriores para entender la causa raíz)`;
            const margen = tope - cupo, min = Math.min(af, margen), res = Math.max(0, min);
            let texto = `Fórmula: MAX(0, MIN(Aumento Ajustado, Tope Técnico - Cupo))\n\nMIN(${fm(af)}, ${fm(tope)} - ${fm(cupo)})\n= MIN(${fm(af)}, ${fm(margen)})\n= ${fm(min)}\nMAX(0, ${fm(min)}) = ${fm(res)}`;
            if (res === 0 && af > 0) texto += `\n\n¿Por qué da $ 0?\nEl tope técnico (${fm(tope)}) - cupo (${fm(cupo)}) = ${fm(margen)}\nNo hay margen disponible bajo el tope.`;
            return texto;
        },
        nuevoCupo() {
            const aum = vn('#aumentoSugerido'), cupo = vn('#cupoActual');
            if (aum === 0) return `Fórmula: Cupo Actual + Aumento Sugerido\n\nResultado: $ 0\n\nMotivo: Aumento sugerido = $ 0 → no se proyecta nuevo cupo.\nEl cupo actual (${fm(cupo)}) se mantiene.`;
            return `Fórmula: Cupo Actual + Aumento Sugerido\n\n${fm(cupo)} + ${fm(aum)} = ${fm(cupo + aum)}`;
        },
        semaforo() {
            const ch = v('#cumpleHabilitantes'), fe = vdc('#factorEstabi'), fc = vdc('#factorComport'), fs = vdc('#factorScore'), fu = vdc('#factorUtili'), fcr = vdc('#factorCreci'), ff = vdc('#factorFinan');
            const tope = vn('#topeTecnico'), cupo = vn('#cupoActual'), req = v('#requiereEva');
            let detalle = 'Regla:\n• ROJO: no cumple habilitantes, algún factor=0, o cupo ≥ tope\n• AMARILLO: requiere evaluación financiera\n• VERDE: elegible\n\n';
            detalle += `Cumple habilitantes: ${ch}\n`;
            detalle += `Factores: estab=${fe}, comp=${fc}, score=${fs}, utili=${fu}, crec=${fcr}, finan=${ff}\n`;
            if (tope) detalle += `Tope técnico: ${fm(tope)}, Cupo actual: ${fm(cupo)} ${cupo >= tope ? '→ cupo ≥ tope' : '→ cupo < tope'}\n`;
            detalle += `Requiere evaluación: ${req}\n\nResultado: ${v('#semaforo')}`;
            return detalle;
        },
        rangoCupo2() {
            const nc = vn('#nuevoCupo');
            return `Fórmula: SI(cupo<20M → "<20M"; <50M → "20M–50M"; <100M → "50M–100M"; ≥100M)\n\nNuevo cupo: ${fm(nc)}\n${nc < 20000000 ? '< 20M → <20M' : nc < 50000000 ? '20M–50M' : nc < 100000000 ? '50M–100M' : '≥ 100M → ≥100M'}`;
        },
        codeudor2() {
            const tipo = v('#tipoCliente2'), nc = vn('#nuevoCupo');
            const tipoTxt = tipo === '2' ? 'SAS' : tipo === '1' ? 'Persona Natural' : 'No seleccionado';
            if (tipo === '2') return `Fórmula: SI(SAS → "Rep. Legal obligatorio")\n\nTipo: ${tipoTxt} → REPRESENTANTE LEGAL OBLIGATORIO`;
            return `Fórmula: SI(SAS → Rep. Legal; cupo<20M → Condicional; ≥20M → Obligatorio)\n\nTipo: ${tipoTxt}\nNuevo cupo: ${fm(nc)}\n${nc < 20000000 ? '< 20M → CONDICIONAL' : '≥ 20M → OBLIGATORIO'}`;
        },
        avalista2() {
            const tipo = v('#tipoCliente2'), nc = vn('#nuevoCupo');
            const tipoTxt = tipo === '2' ? 'SAS' : tipo === '1' ? 'Persona Natural' : 'No seleccionado';
            if (tipo === '2') return `Fórmula: SI(SAS; cupo≤15M → No; >15M → Obligatorio)\n\nTipo: ${tipoTxt}\nNuevo cupo: ${fm(nc)}\n${nc <= 15000000 ? '≤ 15M → NO' : '> 15M → OBLIGATORIO'}`;
            return `Fórmula: SI(No SAS; cupo<50M → No; ≥50M → Obligatorio)\n\nTipo: ${tipoTxt}\nNuevo cupo: ${fm(nc)}\n${nc < 50000000 ? '< 50M → NO' : '≥ 50M → OBLIGATORIO'}`;
        },
        estadoFinanciero2() {
            const nc = vn('#nuevoCupo');
            return `Fórmula: SI(cupo ≥ 50MM → SI; sino → NO)\n\nNuevo cupo: ${fm(nc)}\n${nc >= 50000000 ? '≥ 50MM → SI' : '< 50MM → NO'}`;
        },
        hipoteca2() {
            const nc = vn('#nuevoCupo');
            return `Fórmula: SI(cupo ≥ 100MM → SI; sino → NO)\n\nNuevo cupo: ${fm(nc)}\n${nc >= 100000000 ? '≥ 100MM → SI' : '< 100MM → NO'}`;
        },
        revision2() {
            const nc = vn('#nuevoCupo');
            return `Fórmula: SI(cupo ≥ 100MM → SI; sino → NO)\n\nNuevo cupo: ${fm(nc)}\n${nc >= 100000000 ? '≥ 100MM → SI' : '< 100MM → NO'}`;
        },
        minimoExigido2() {
            const av = v('#avalista2'), hip = v('#hipoteca2'), nc = vn('#nuevoCupo');
            if (av === 'OBLIGATORIO' || hip === 'SI') return `Fórmula: SI(avalista=Obligatorio O hipoteca=SI → cupo × 1,5)\n\nAvalista: ${av}, Hipoteca: ${hip}\n${fm(nc)} × 1,5 = ${fm(nc * 1.5)}`;
            return `Fórmula: SI(avalista=Obligatorio O hipoteca=SI → cupo × 1,5; sino → No aplica)\n\nAvalista: ${av}, Hipoteca: ${hip}\n→ NO APLICA`;
        },
        suficiencia2() {
            const min = v('#minimoExigido2'), vc = vn('#valorComercial2'), minE = vn('#minimoExigido2');
            if (min === 'NO APLICA') return 'Mínimo exigido = No aplica → No aplica';
            if (!v('#valorComercial2') || vc === 0) return 'Falta valor del bien para evaluar suficiencia.';
            return `Fórmula: SI(Valor Comercial ≥ Mínimo Exigido → Garantía suficiente)\n\nValor comercial: ${fm(vc)}\nMínimo exigido: ${fm(minE)}\n${vc >= minE ? `${fm(vc)} ≥ ${fm(minE)} → GARANTÍA SUFICIENTE` : `${fm(vc)} < ${fm(minE)} → Garantía insuficiente`}`;
        },
        aplicaGaran() {
            const av = v('#avalista2'), hip = v('#hipoteca2');
            return `Fórmula: SI(avalista=Obligatorio O hipoteca=SI → SI; sino → NO)\n\nAvalista: ${av}, Hipoteca: ${hip}\n${av === 'OBLIGATORIO' || hip === 'SI' ? '→ SI' : '→ NO'}`;
        },
        promedioUltimo() {
            const prom = v('#promedioUltimo');
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.78rem;">';
            html += '<thead><tr><th>Concepto</th><th>Descripción</th></tr></thead><tbody>';
            html += '<tr><td>Periodo</td><td>Últimos 4 meses completos (excluye el mes en curso)</td></tr>';
            html += '<tr><td>Documentos SAP</td><td>BLART = RV (Factura) o DA (Nota débito devolución)</td></tr>';
            html += '<tr><td>Importe mensual</td><td>SUM(CASE WHEN SHKZG = \'S\' THEN DMBTR*100 ELSE -DMBTR*100 END)</td></tr>';
            html += '<tr><td>Signos</td><td>S (Soll) suma, H (Haben) resta</td></tr>';
            html += '<tr><td>Divisor</td><td>4 meses</td></tr>';
            html += `<tr><td class="fw-bold">Promedio mostrado</td><td class="fw-bold">${prom || '—'}</td></tr>`;
            html += '</tbody></table>';
            return html;
        },
        promedioPrevio() {
            const prom = v('#promedioPrevio');
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.78rem;">';
            html += '<thead><tr><th>Concepto</th><th>Descripción</th></tr></thead><tbody>';
            html += '<tr><td>Periodo</td><td>4 meses anteriores a los últimos 4 (meses -8 a -5)</td></tr>';
            html += '<tr><td>Documentos SAP</td><td>BLART = RV (Factura) o DA (Nota débito devolución)</td></tr>';
            html += '<tr><td>Importe mensual</td><td>SUM(CASE WHEN SHKZG = \'S\' THEN DMBTR*100 ELSE -DMBTR*100 END)</td></tr>';
            html += '<tr><td>Signos</td><td>S (Soll) suma, H (Haben) resta</td></tr>';
            html += '<tr><td>Divisor</td><td>4 meses</td></tr>';
            html += `<tr><td class="fw-bold">Promedio mostrado</td><td class="fw-bold">${prom || '—'}</td></tr>`;
            html += '</tbody></table>';
            return html;
        },
        cupoAjusFinanciero() {
            const cupo = v('#cupoAjusFinanciero');
            const max = vn('#cupoMaximo'), factor = v('#factorFinanciero');
            if (!cupo || factor === 'NO APLICA' || factor === '') return 'Fórmula: Cupo Máximo × Factor Financiero\nFaltan datos o no aplica.';
            return `Fórmula: Cupo Máximo × Factor Financiero\n\n${fm(max)} × ${factor} = ${cupo}`;
        },
        cupoAjusRiesgo() {
            const cupo = v('#cupoAjusRiesgo');
            const max = vn('#cupoMaximo'), factor = v('#factorRiesgo');
            if (!cupo || !factor) return 'Fórmula: Cupo Máximo × Factor de Riesgo\nFaltan datos.';
            return `Fórmula: Cupo Máximo × Factor de Riesgo\n\n${fm(max)} × ${factor} = ${cupo}`;
        },
        cupoAjusAntiguedad() {
            const cupo = v('#cupoAjusAntiguedad');
            const cap = vn('#cupoCapacidad'), prov = vn('#cupoProveedores'), riesgo = vn('#cupoAjusRiesgo'), factor = v('#factorAntiguedad');
            if (!cupo) return 'Fórmula: MIN(Cupo Capacidad, Cupo Proveedores, Cupo Ajustado Riesgo) × Factor Antigüedad\nFaltan datos.';
            const min = Math.min(cap, prov, riesgo);
            return `Fórmula: MIN(Cupo Capacidad, Cupo Proveedores, Cupo Ajustado Riesgo) × Factor Antigüedad\n\nMIN(${fm(cap)}, ${fm(prov)}, ${fm(riesgo)}) = ${fm(min)}\n${fm(min)} × ${factor} = ${cupo}`;
        },
        cupoInicial() {
            const cupo = v('#cupoInicial');
            const max = vn('#cupoMaximo'), cap = vn('#cupoCapacidad'), prov = vn('#cupoProveedores'), riesgo = vn('#cupoAjusRiesgo'), ant = vn('#cupoAjusAntiguedad'), fin = vn('#cupoAjusFinanciero');
            if (!cupo) return 'Fórmula: Mínimo de todos los cupos ajustados > 0\nFaltan datos.';
            let html = '<table class="table table-sm table-bordered table-striped mb-2" style="font-size:0.78rem;">';
            html += '<thead><tr><th>Cupo</th><th>Valor</th></tr></thead><tbody>';
            html += `<tr><td>Cupo Máximo</td><td>${fm(max)}</td></tr>`;
            html += `<tr><td>Cupo Capacidad</td><td>${fm(cap)}</td></tr>`;
            html += `<tr><td>Cupo Proveedores</td><td>${fm(prov)}</td></tr>`;
            html += `<tr><td>Cupo Ajustado Riesgo</td><td>${fm(riesgo)}</td></tr>`;
            html += `<tr><td>Cupo Ajustado Antigüedad</td><td>${fm(ant)}</td></tr>`;
            html += `<tr><td>Cupo Ajustado Financiero</td><td>${fm(fin)}</td></tr>`;
            html += `<tr><td class="fw-bold">Mínimo (Cupo Inicial)</td><td class="fw-bold">${cupo}</td></tr>`;
            html += '</tbody></table>';
            return html;
        },
        rangoSugerido() {
            const cupo = v('#cupoInicial');
            if (!cupo) return 'Fórmula: según el Cupo Inicial\nFaltan datos.';
            const c = vn('#cupoInicial');
            let rango;
            if (c <= 3000000) rango = 'R1: ≤3M';
            else if (c <= 5000000) rango = 'R2: 3 a 5M';
            else if (c <= 10000000) rango = 'R3: 5 a 10M';
            else if (c <= 20000000) rango = 'R4: 10 a 20M';
            else if (c <= 50000000) rango = 'R5: 20 a 50M';
            else if (c <= 100000000) rango = 'R6: 50 a 100M';
            else rango = 'R7: >100M';
            return `Fórmula: según el Cupo Inicial\n\nCupo Inicial: ${fm(c)}\n→ ${rango}`;
        },
        rangoCupo() {
            const cupo = v('#cupoInicial');
            if (!cupo) return 'Fórmula: según el Cupo Inicial\nFaltan datos.';
            const c = vn('#cupoInicial');
            let rango;
            if (c < 20000000) rango = '<20M';
            else if (c < 50000000) rango = '20M a 50M';
            else if (c < 100000000) rango = '50M a 100M';
            else rango = '≥100M';
            return `Fórmula: según el Cupo Inicial\n\nCupo Inicial: ${fm(c)}\n→ ${rango}`;
        },
        codeudor() {
            const tipo = v('#tipoCliente'), cupo = v('#cupoInicial');
            if (!tipo || !cupo) return 'Fórmula: según Tipo de Cliente y Cupo Inicial\nFaltan datos.';
            const c = vn('#cupoInicial');
            let razon;
            if (tipo === '2') razon = 'SAS → REPRESENTANTE LEGAL OBLIGATORIO (firma como codeudor solidario)';
            else if (c < 20000000) razon = 'Persona Natural y cupo < 20M → CONDICIONAL\n(obligatorio si: cliente nuevo < 1 año, sin referencias comerciales verificables, referencias no favorables, o calificación D/E en score interno o externo)';
            else razon = 'Persona Natural y cupo ≥ 20M → OBLIGATORIO';
            return `Fórmula: según Tipo de Cliente y Cupo Inicial\n\nTipo: ${tipo === '2' ? 'SAS' : 'Persona Natural'}\nCupo Inicial: ${fm(c)}\n→ ${razon}`;
        },
        avalista() {
            const tipo = v('#tipoCliente'), cupo = v('#cupoInicial');
            if (!tipo || !cupo) return 'Fórmula: según Tipo de Cliente y Cupo Inicial\nFaltan datos.';
            const c = vn('#cupoInicial');
            let razon;
            if (tipo === '2' && c <= 15000000) razon = 'SAS y cupo ≤ 15M → NO (el representante legal firma como codeudor)';
            else if (tipo === '2') razon = 'SAS y cupo > 15M → OBLIGATORIO\n(el representante legal solo puede serlo si posee finca raíz a título personal y cumple los requisitos del inmueble)';
            else if (c < 50000000) razon = 'Persona Natural y cupo < 50M → NO';
            else razon = 'Persona Natural y cupo ≥ 50M → OBLIGATORIO';
            return `Fórmula: según Tipo de Cliente y Cupo Inicial\n\nTipo: ${tipo === '2' ? 'SAS' : 'Persona Natural'}\nCupo Inicial: ${fm(c)}\n→ ${razon}`;
        },
        estadoFinanciero() {
            const cupo = v('#cupoInicial');
            if (!cupo) return 'Fórmula: SI(Cupo Inicial ≥ 50M → SI; sino → NO)\nFaltan datos.';
            const c = vn('#cupoInicial');
            return `Fórmula: SI(Cupo Inicial ≥ 50.000.000 → SI; sino → NO)\n\nCupo Inicial: ${fm(c)}\n${c >= 50000000 ? '≥ 50M → SI' : '< 50M → NO'}`;
        },
        hipoteca() {
            const cupo = v('#cupoInicial');
            if (!cupo) return 'Fórmula: SI(Cupo Inicial ≥ 100M → SI; sino → NO)\nFaltan datos.';
            const c = vn('#cupoInicial');
            return `Fórmula: SI(Cupo Inicial ≥ 100.000.000 → SI; sino → NO)\n\nCupo Inicial: ${fm(c)}\n${c >= 100000000 ? '≥ 100M → SI' : '< 100M → NO'}`;
        },
        revision() {
            const cupo = v('#cupoInicial');
            if (!cupo) return 'Fórmula: SI(Cupo Inicial ≥ 100M → SI; sino → NO)\nFaltan datos.';
            const c = vn('#cupoInicial');
            return `Fórmula: SI(Cupo Inicial ≥ 100.000.000 → SI; sino → NO)\n\nCupo Inicial: ${fm(c)}\n${c >= 100000000 ? '≥ 100M → SI' : '< 100M → NO'}`;
        },
        minimoExigido() {
            const min = v('#minimoExigido');
            if (!min) return 'Fórmula: SI(Avalista=OBLIGATORIO O Hipoteca=SI → Cupo Inicial × 1,5; sino → NO APLICA)\nFaltan datos.';
            if (min === 'NO APLICA') return 'Fórmula: SI(Avalista=OBLIGATORIO O Hipoteca=SI → Cupo Inicial × 1,5; sino → NO APLICA)\n\nNo aplica garantía → NO APLICA';
            const cupo = vn('#cupoInicial');
            return `Fórmula: Cupo Inicial × 1,5\n\n${fm(cupo)} × 1,5 = ${min}`;
        },
        suficiencia() {
            const val = v('#valorComercial'), min = v('#minimoExigido');
            if (min === 'NO APLICA') return 'Fórmula: No aplica si el mínimo exigido es NO APLICA';
            if (!val || min === '') return 'Fórmula: SI(Valor Comercial ≥ Mínimo Exigido → Suficiente; sino → Insuficiente)\nFaltan datos.';
            const valE = vn('#valorComercial'), minE = vn('#minimoExigido');
            return `Fórmula: SI(Valor Comercial ≥ Mínimo Exigido → Suficiente; sino → Insuficiente)\n\nValor Comercial: ${fm(valE)}\nMínimo Exigido: ${fm(minE)}\n${valE >= minE ? '≥ → GARANTÍA SUFICIENTE' : '< → Garantía insuficiente'}`;
        },
        aplicariaGarantia() {
            const apl = v('#aplicariaGarantia');
            const aval = v('#avalista'), hip = v('#hipoteca');
            if (!aval || !hip) return 'Fórmula: SI(Avalista=OBLIGATORIO O Hipoteca=SI → SI; sino → NO)\nFaltan datos.';
            return `Fórmula: SI(Avalista=OBLIGATORIO O Hipoteca=SI → SI; sino → NO)\n\nAvalista: ${aval}\nHipoteca: ${hip}\n→ ${apl}`;
        }
    };

    // ---------- HISTORIAL / GUARDADO ----------

    async function cargarHistorial() {
        const tipo = $('#tipoBusqueda').val();
        const esInicial = tipo === 'INICIAL';
        const codigoSap = selectCodigoBusqueda ? selectCodigoBusqueda.getValue() : '';
        const datos = await obtenerHistorial(tipo, codigoSap);
        let html = '';
        datos.forEach(row => {
            html += `<tr>
                <td>${row.id}</td>
                <td>${row.codigo_sap || ''}</td>
                ${esInicial ? `<td>${row.nit || ''}</td><td>${row.razon_comercial || ''}</td><td>${row.nombres || ''}</td>` : ''}
                <td>${row.fecha_guardado || ''}</td>
                <td>
                    <a href="${PDF_LINK}?tipo=${encodeURIComponent(tipo)}&id=${row.id}" target="_blank" class="btn btn-sm btn-outline-danger">
                        <i class="fa-solid fa-file-pdf"></i>
                    </a>
                </td>
            </tr>`;
        });
        $('#tablaHistorial tbody').html(html || `<tr><td colspan="${esInicial ? 7 : 4}" class="text-center text-muted">Sin registros</td></tr>`);
        $('#tablaHistorial th:eq(2), #tablaHistorial th:eq(3), #tablaHistorial th:eq(4)').toggle(esInicial);
    }

    $('#btnBuscarHistorial').on('click', function () {
        // Al consultar el historial, asegurar que los controles no queden bloqueados
        setModoSoloLectura(false);
        cargarHistorial();
    });

    $('#btnGuardarInicial').on('click', async function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        const boton = $(this);
        if (boton.data('saving') || boton.prop('disabled')) return;
        boton.data('saving', true).prop('disabled', true);

        const mapeo = {
            'nitInicial': 'nit',
            'razonComercialInicial': 'razon_comercial',
            'nombresInicial': 'nombres',
            'codigoSapInicial': 'codigo_sap',
            'organizacionInicial': 'organizacion',
            'score1': 'score1',
            'score2': 'score2',
            'cupoMaximo': 'cupo_maximo',
            'nivelRiesgo': 'nivel_riesgo',
            'factorRiesgo': 'factor_riesgo',
            'compraMensual': 'compra_mensual',
            'perfilCliente': 'perfil_cliente',
            'plazoPago': 'plazo_pago',
            'multiplicador': 'multiplicador',
            'cupoCapacidad': 'cupo_capacidad',
            'compraProveedores': 'compra_proveedores',
            'cupoProveedores': 'cupo_proveedores',
            'rangoAntiguedad': 'rango_antiguedad',
            'factorAntiguedad': 'factor_antiguedad',
            'activoCorriente': 'activo_corriente',
            'pasivoCorriente': 'pasivo_corriente',
            'capitalTrabajo': 'capital_trabajo',
            'liquidez': 'liquidez',
            'activoTotal': 'activo_total',
            'pasivoTotal': 'pasivo_total',
            'endeudamiento': 'endeudamiento',
            'ventasNetas': 'ventas_netas',
            'utilidadNeta': 'utilidad_neta',
            'margen': 'margen',
            'calificacion': 'calificacion',
            'factorFinanciero': 'factor_financiero',
            'cupoAjusFinanciero': 'cupo_ajustado_financiero',
            'cupoAjusRiesgo': 'cupo_ajustado_riesgo',
            'cupoAjusAntiguedad': 'cupo_ajustado_antiguedad',
            'cupoInicial': 'cupo_inicial',
            'rangoSugerido': 'rango_sugerido',
            'tipoCliente': 'tipo_cliente',
            'rangoCupo': 'rango_cupo',
            'codeudor': 'codeudor',
            'avalista': 'avalista',
            'estadoFinanciero': 'estado_financiero',
            'hipoteca': 'hipoteca',
            'revision': 'revision_juridica',
            'valorComercial': 'valor_comercial',
            'minimoExigido': 'minimo_exigido',
            'suficiencia': 'suficiencia',
            'aplicariaGarantia': 'aplica_garantia'
        };

        const datos = {};
        Object.keys(mapeo).forEach(id => {
            const $el = $('#' + id);
            if (!$el.length) return;
            const val = $el.val();
            if (val === '' || val === null || val === undefined) return;
            datos[mapeo[id]] = val;
        });

        // Convertir montos formateados ($ 1.000.000) a numeros planos.
        // Los campos decimales (factores '0,8', liquidez '1.5', porcentajes '70%')
        // NO se convierten aqui: van tal cual y el modelo PHP los normaliza,
        // porque valorNumerico() les quitaria la coma/punto decimal.
        ['compraMensual', 'compraProveedores', 'cupoMaximo', 'cupoCapacidad', 'cupoProveedores',
         'activoCorriente', 'pasivoCorriente', 'capitalTrabajo', 'activoTotal',
         'pasivoTotal', 'ventasNetas', 'utilidadNeta',
         'cupoAjusFinanciero', 'cupoAjusRiesgo', 'cupoAjusAntiguedad', 'cupoInicial', 'valorComercial', 'minimoExigido'
        ].forEach(id => {
            if (datos[mapeo[id]]) {
                datos[mapeo[id]] = valorNumerico('#' + id).toString();
            }
        });

        try {
            const resp = await enviarPeticion({
                link: API_LINK,
                op: 'G_GUARDAR_ANALISIS',
                datos
            });
            if (resp.ok && resp.id) {
                Swal.fire('Guardado', `Análisis guardado con ID ${resp.id}`, 'success');
                $('#fechaGuardadoInicial').val(new Date().toISOString().substring(0, 19).replace('T', ' '));
                cargarHistorial();
            } else {
                Swal.fire('Error', resp.msg || 'No se pudo guardar', 'error');
            }
        } catch (error) {
            console.log(error);
            Swal.fire('Error', 'Error de conexión', 'error');
        } finally {
            boton.data('saving', false).prop('disabled', false);
        }
    });

    $('#btnGuardarAumento').on('click', async function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        const boton = $(this);
        if (boton.data('saving') || boton.prop('disabled')) return;
        boton.data('saving', true).prop('disabled', true);

        const mapeo = {
            'codigoAumento': 'codigo_sap',
            'nitAumento': 'nit',
            'razonComercialAumento': 'razon_comercial',
            'nombresAumento': 'nombres',
            'organizacionAumento': 'organizacion',
            'regional': 'regional',
            'cupoActual': 'cupo_actual',
            'plazoPago2': 'plazo_pago',
            'cicloSin': 'ciclos_sin_mora',
            'moraProm': 'mora_promedio',
            'scoreCifin': 'score_cifin',
            'promedioUltimo': 'promedio_ultimo',
            'promedioPrevio': 'promedio_previo',
            'exposicionTeorica': 'exposicion_teorica',
            'fechaAumento': 'fecha_ultimo_aumento',
            'cupoObjetivo': 'cupo_objetivo',
            'sinCartera': 'sin_cartera',
            'sinMarcaje': 'sin_marcaje',
            'sinAcuerdo': 'sin_acuerdo',
            'enVigilancia': 'en_vigilancia',
            'sinAumento': 'sin_aumento',
            'razonCorriente2': 'razon_corriente',
            'endeudamiento2': 'endeudamiento',
            'capitalPositivo': 'capital_positivo',
            'utilidadPositiva': 'utilidad_positiva',
            'cumpleHabilitantes': 'cumple_habilitantes',
            'factorEstabi': 'factor_estabilidad',
            'factorComport': 'factor_comportamiento',
            'factorScore': 'factor_score',
            'factorUtili': 'factor_utilizacion',
            'factorCreci': 'factor_crecimiento',
            'indiceUtili': 'indice_utilizacion',
            'factorFinan': 'factor_financiero',
            'numeroCriterios': 'numero_criterios',
            'requiereEva': 'requiere_evaluacion',
            'aumentoBase': 'aumento_base',
            'aumentoSin': 'aumento_sin_ff',
            'aumentoFinal': 'aumento_final',
            'topeTecnico': 'tope_tecnico',
            'aumentoSugerido': 'aumento_sugerido',
            'nuevoCupo': 'nuevo_cupo',
            'semaforo': 'semaforo',
            'tipoCliente2': 'tipo_cliente2',
            'rangoCupo2': 'rango_cupo2',
            'codeudor2': 'codeudor2',
            'avalista2': 'avalista2',
            'estadoFinanciero2': 'estado_financiero2',
            'hipoteca2': 'hipoteca2',
            'revision2': 'revision2',
            'minimoExigido2': 'minimo_exigido2',
            'suficiencia2': 'suficiencia2',
            'aplicaGaran': 'aplica_garantia2'
        };

        const datos = {};
        Object.keys(mapeo).forEach(id => {
            const $el = $('#' + id);
            if (!$el.length) return;
            const val = $el.val();
            if (val === '' || val === null || val === undefined) return;
            datos[mapeo[id]] = val;
        });

        // Convertir montos formateados a numeros
        ['cupoActual', 'promedioUltimo', 'promedioPrevio', 'exposicionTeorica', 'cupoObjetivo',
         'aumentoBase', 'aumentoSin', 'aumentoFinal', 'topeTecnico', 'aumentoSugerido', 'nuevoCupo',
         'minimoExigido2'
        ].forEach(id => {
            if (datos[mapeo[id]]) {
                datos[mapeo[id]] = valorNumerico('#' + id).toString();
            }
        });

        try {
            const resp = await enviarPeticion({
                link: API_LINK,
                op: 'G_GUARDAR_ANALISIS_AUMENTO',
                datos
            });
            if (resp.ok && resp.id) {
                Swal.fire('Guardado', `Análisis guardado con ID ${resp.id}`, 'success');
                $('#fechaGuardadoAumento').val(new Date().toISOString().substring(0, 19).replace('T', ' '));
                cargarHistorial();
            } else {
                Swal.fire('Error', resp.msg || 'No se pudo guardar', 'error');
            }
        } catch (error) {
            console.log(error);
            Swal.fire('Error', 'Error de conexión', 'error');
        } finally {
            boton.data('saving', false).prop('disabled', false);
        }
    });

// Guarda los estados originales de los controles para poder restaurarlos.
var controlesSoloLectura = [];

// Activa o desactiva el modo solo lectura en todos los controles de la calculadora.
// Afecta a TODOS los input/select/textarea del documento excepto los campos de sesion.
function setModoSoloLectura(soloLectura) {
    const $controles = $('input, select, textarea').not(
        '#Organizacion, #oficina, #TxtRolId, #TxtIdu, #TxtCodSap, #Rol'
    );

    if (soloLectura) {
        $controles.each(function () {
            const $el = $(this);
            const idx = controlesSoloLectura.findIndex(function (item) {
                return item.el === this;
            }, this);
            if (idx === -1) {
                controlesSoloLectura.push({ el: this, disabled: $el.prop('disabled') });
            }
            $el.prop('disabled', true);
        });
        if (selectCodigo) selectCodigo.disable();
    } else {
        controlesSoloLectura.forEach(function (item) {
            $(item.el).prop('disabled', item.disabled);
        });
        controlesSoloLectura = [];
        if (selectCodigo) selectCodigo.enable();
    }
}

    // Inicializar popovers en los botones info (manual para regenerar contenido siempre)
    document.querySelectorAll('.btn-info-formula').forEach(btn => {
        const key = btn.getAttribute('data-info');

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            // Cerrar otros popovers abiertos
            document.querySelectorAll('.btn-info-formula').forEach(other => {
                if (other !== btn) {
                    const otherPop = bootstrap.Popover.getInstance(other);
                    if (otherPop) { otherPop.dispose(); }
                }
            });

            // Destruir popover previo de este botón para regenerar contenido
            let popover = bootstrap.Popover.getInstance(btn);
            if (popover) {
                popover.dispose();
                return; // estaba abierto, solo cerrar
            }

            // Generar contenido fresco
            const fn = infoFormulas[key];
            const texto = fn ? fn() : 'Sin información disponible.';
            const contenido = texto.includes('<table') ? texto : `<pre style="margin:0;white-space:pre-wrap;font-size:0.78rem;">${texto}</pre>`;

            popover = new bootstrap.Popover(btn, {
                trigger: 'manual',
                placement: 'auto',
                html: true,
                sanitize: false,
                title: '<div class="d-flex justify-content-between align-items-center"><strong>Detalle del cálculo</strong><button type="button" class="btn-close btn-close-popover" aria-label="Cerrar"></button></div>',
                content: contenido
            });
            popover.show();
        });
    });

    // Cerrar popovers al hacer click fuera o en el boton X
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-close-popover')) {
            document.querySelectorAll('.btn-info-formula').forEach(btn => {
                const pop = bootstrap.Popover.getInstance(btn);
                if (pop) pop.dispose();
            });
            return;
        }
        if (!e.target.closest('.popover') && !e.target.classList.contains('btn-info-formula')) {
            document.querySelectorAll('.btn-info-formula').forEach(btn => {
                const pop = bootstrap.Popover.getInstance(btn);
                if (pop) pop.dispose();
            });
        }
    });
});
