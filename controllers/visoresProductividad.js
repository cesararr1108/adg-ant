

/**
 * Controlador para los Visores de Productividad
 */
$(document).ready(function () {
    console.log("Visores de Productividad - Sistema Iniciado");

    // Establecer fecha de hoy por defecto
    var hoy = new Date().toISOString().split('T')[0];
    $('#visor-fecha').val(hoy);

    // Cargar oficinas usando la misma función global del sistema (funciones.js)
    $('#visor-oficina').html(OficinasVentas('N'));

    // Al cambiar oficina: recargar almacenes en cascada
    $('#visor-oficina').on('change', function () {
        $('#visor-almacen').html(Almacenes($('#visor-oficina').val()));
    });
    // Cargar almacenes iniciales según la oficina por defecto cargada
    $('#visor-almacen').html(Almacenes($('#visor-oficina').val()));

    // Cargar datos al cambiar de tab
    $('#visorTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var tab = e.target.getAttribute('data-bs-target');
        if (tab === '#separacion-pane') cargarSeparacion();
        if (tab === '#empaque-pane') cargarEmpaque();
    });

    // Polling automático cada 5 minutos
    setInterval(function () {
        var tabActivo = $('#visorTabs button.active').attr('data-bs-target');
        if (tabActivo === '#separacion-pane') cargarSeparacion();
        if (tabActivo === '#empaque-pane') cargarEmpaque();
    }, 300000);
});

/**
 * Dispara la carga de todos los visores según el tab activo
 */
function actualizarTodo() {
    var tab = $('#visorTabs button.active').attr('data-bs-target');
    if (tab === '#separacion-pane') cargarSeparacion();
    if (tab === '#empaque-pane') cargarEmpaque();
    // Aquí se agregarán las demás
}

/* ============================================================
   SEPARACIÓN
   ============================================================ */
function cargarSeparacion() {
    var alm = $('#visor-almacen').val();
    var fh  = $('#visor-fecha').val();

    if (!alm || !fh) {
        $('#tabla-separacion-body').html(
            '<tr><td colspan="9" class="text-center text-warning py-3">Seleccione almacén y fecha.</td></tr>'
        );
        return;
    }

    // Convertir fecha de YYYY-MM-DD a DD-MM-YYYY (formato que espera el modelo)
    var partes = fh.split('-');
    var fechaFmt = partes[2] + '-' + partes[1] + '-' + partes[0];

    $('#tabla-separacion-body').html(
        '<tr><td colspan="9" class="text-center text-muted py-3">' +
        '<div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Cargando datos...</td></tr>'
    );

    $.ajax({
        type    : 'POST',
        url     : '../models/visoresProductividad.php',
        dataType: 'json',
        data    : {
            op  : 'SEPARACION',
            alm : alm,
            fh1 : fechaFmt,
            fh2 : fechaFmt
        },
        success: function (res) {
            
            // Si el servidor devolvió un error explícito (ej: fallo de SQL)
            if (res.status === 'error') {
                $('#tabla-separacion-body').html(
                    '<tr><td colspan="9" class="text-center text-danger py-4">' +
                    '<b>Error (PHP):</b> ' + res.message + 
                    '</td></tr>'
                );
                $('#sep-resumen').text('');
                console.error("Detalle del error:", res);
                return;
            }

            var rawData = res.data;

            if (!rawData) {
                $('#tabla-separacion-body').html(
                    '<tr><td colspan="9" class="text-center text-muted py-4 fst-italic">Sin registros para los filtros seleccionados.</td></tr>'
                );
                $('#sep-resumen').text('');
                return;
            }

            // Forzar que siempre sea un Array (por si PHP devuelve un objeto plano con 1 solo registro)
            var data = Array.isArray(rawData) ? rawData : [rawData];

            if (data.length === 0) {
                $('#tabla-separacion-body').html(
                    '<tr><td colspan="9" class="text-center text-muted py-4 fst-italic">Sin registros para los filtros seleccionados.</td></tr>'
                );
                $('#sep-resumen').text('');
                return;
            }

            // Calcular productividad ponderada y ordenar de mayor a menor
            for (var i = 0; i < data.length; i++) {
                // Extraer el puntaje real calculando sobre la regla vieja (Items venía sobre 50 y Prod sobre 20)
                var pItemsViejo    = parseFloat(data[i].P_ITEMS)    || 0;
                var pProductosViejo= parseFloat(data[i].P_PRODUCTOS)|| 0;

                
                // Llevarlos a escala 100% y aplicar la nueva regla (Items 60% y Productos 40%)
                // Formula simplificada: (x / 50) * 100 * 0.6 = x * 1.2
                // Formula simplificada: (x / 20) * 100 * 0.4 = x * 2.0
                var pItemsNuevo = pItemsViejo * 1.2;
                var pProductosNuevo = pProductosViejo * 2.0;

                data[i]._pItemsNuevo = pItemsNuevo;
                data[i]._pProductosNuevo = pProductosNuevo;
                data[i]._productividad = Math.round((pItemsNuevo + pProductosNuevo) * 100) / 100;
            }
            
            data.sort(function (a, b) { return b._productividad - a._productividad; });

            var filas       = '';
            var cumplidos   = 0;
            var total       = data.length;

            for (var i = 0; i < total; i++) {
                var d    = data[i];
                var prod = d._productividad;
                var cumple = prod >= 80;
                if (cumple) cumplidos++;

                var prodClass   = cumple ? 'prod-cumple'   : 'prod-nocumple';
                var estadoHtml  = cumple
                    ? '<span class="estado-cumple">Cumpliendo</span>'
                    : '<span class="estado-nocumple">No Cumple</span>';

                var pItems     = Math.round((d._pItemsNuevo || 0) * 100) / 100;
                var pProductos = Math.round((d._pProductosNuevo || 0) * 100) / 100;
                var pedidosSep = d.PEDIDOS    || 0;
                var pedPend    = d.PEDIDOS_PEND !== undefined ? d.PEDIDOS_PEND : '-';
                var itemsHora  = d.ITEMS_HORA  !== undefined ? d.ITEMS_HORA   : '-';

                filas +=
                    '<tr>' +
                        '<td><span class="posicion-badge">' + (i + 1) + '</span></td>' +
                        '<td class="text-start"><strong>' + (d.USUARIO || '') + '</strong>' +
                            (d.NOMBRES ? '<br><small class="text-muted">' + d.NOMBRES + '</small>' : '') +
                        '</td>' +
                        '<td>' + pItems     + '%</td>' +
                        '<td>' + pProductos + '%</td>' +
                        '<td>' + pedPend    + '</td>' +
                        '<td>' + pedidosSep + '</td>' +
                        '<td>' + itemsHora  + '</td>' +
                        '<td class="' + prodClass + ' fs-6">' + prod + '%</td>' +
                        '<td>' + estadoHtml + '</td>' +
                    '</tr>';
            }

            $('#tabla-separacion-body').html(filas);

            // Resumen en el footer
            var nocumple = total - cumplidos;
            $('#sep-resumen').text(
                total + ' operarios | ' + cumplidos + ' cumpliendo | ' + nocumple + ' no cumplen'
            );

            // Actualizar timestamp
            var ahora = new Date();
            $('#ultima-actualizacion').text(
                'Última actualización: ' +
                ahora.getHours().toString().padStart(2, '0') + ':' +
                ahora.getMinutes().toString().padStart(2, '0') + ':' +
                ahora.getSeconds().toString().padStart(2, '0')
            );

            // Cargar widgets inferiores
            cargarWidgetsSeparacion(alm, fechaFmt);

        },
        error: function (xhr, status, err) {
            $('#tabla-separacion-body').html(
                '<tr><td colspan="9" class="text-center text-danger py-3">' +
                '<strong>Error al consultar datos.</strong> Abre la consola (F12) para ver el error exacto.' +
                '</td></tr>'
            );
            console.error('Error SEPARACION:', err);
            console.error('Respuesta cruda del servidor:', xhr.responseText);
        }
    });
}

function cargarWidgetsSeparacion(alm, fechaFmt) {
    // 1. Pie Chart de Ponderación (siempre estático: 60% Items / 40% Productos)
    Highcharts.chart('chartPonderacion', {
        chart: { type: 'pie', backgroundColor: 'transparent', margin: [0, 0, 0, 0] },
        title: { text: null },
        credits: { enabled: false },
        plotOptions: {
            pie: {
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b><br>{point.y}%',
                    style: { fontSize: '11px', textOutline: 'none' }
                },
                showInLegend: false
            }
        },
        series: [{
            name: 'Ponderación',
            data: [
                { name: 'Ítems', y: 60, color: '#2b7fb8' },
                { name: 'Productos', y: 40, color: '#f59e0b' }
            ]
        }]
    });

    // 2. Calcular ayer y hoy en formato DD-MM-YYYY para el SP
    var hoy      = new Date();
    var ayer     = new Date(hoy); ayer.setDate(ayer.getDate() - 1);

    function fmtDDMMYYYY(d) {
        return (d.getDate().toString().padStart(2,'0')) + '-' +
               ((d.getMonth()+1).toString().padStart(2,'0')) + '-' +
               d.getFullYear();
    }

    var fhAyer = fmtDDMMYYYY(ayer);
    var fhHoy  = fmtDDMMYYYY(hoy);

    // Leer la oficina del selector (siempre disponible en la barra de filtros)
    var oficina = $('#visor-oficina').val() || '';

    $.ajax({
        type: 'POST',
        url: '../models/visoresProductividad.php',
        dataType: 'json',
        data: { op: 'PEDIDOS_LOGISTICA_TODO', alm: alm, fh1: fhAyer, fh2: fhHoy, oficina: oficina },
        success: function (res) {
            if (!res || res.status === 'error') {
                console.error("Error PEDIDOS_SIN_SEPARAR:", res ? res.message : 'Sin respuesta');
                return;
            }

            var todos = res.data;
            if (!todos) todos = [];
            if (!Array.isArray(todos)) todos = [todos];

            // === Filtro idéntico al de GestionLogistica: tabla-danger = sin separar ===
            var sinSeparar = [];
            for (var i = 0; i < todos.length; i++) {
                var d = todos[i];
                if (d.USR_PICKING === '' && d.USUARIO_EMPAQUE === '' &&
                    d.USUARIO_FACTURA === '' && d.TRANSPORTADOR === '') {
                    sinSeparar.push(d);
                }
            }

        
            // === Agrupar por FECHA_OT ===
            var porDia = {};
            var pedMasAntiguo = null;

            for (var j = 0; j < sinSeparar.length; j++) {
                var row  = sinSeparar[j];
                var fOT  = (row.FECHA_OT || '').split(' ')[0]; // solo la fecha
                if (!fOT) fOT = 'Sin fecha';

                if (!porDia[fOT]) porDia[fOT] = 0;
                porDia[fOT]++;

                // Pedido más antiguo = HORA_OT más temprana (string HH:MM)
                if (!pedMasAntiguo || (row.HORA_OT || '') < (pedMasAntiguo.HORA_OT || '')) {
                    pedMasAntiguo = row;
                }
            }

            // === Bar Chart ===
            var colores  = ['#2b7fb8', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6'];
            var cats     = [];
            var vals     = [];
            var idx      = 0;
            for (var dia in porDia) {
                cats.push(dia);
                vals.push({ y: porDia[dia], color: colores[idx % colores.length] });
                idx++;
            }

            Highcharts.chart('chartPedidosDia', {
                chart: { type: 'column', backgroundColor: 'transparent' },
                title: { text: null },
                credits: { enabled: false },
                xAxis: { categories: cats, crosshair: true, labels: { style: { fontSize: '10px' } } },
                yAxis: { min: 0, title: { text: null } },
                legend: { enabled: false },
                plotOptions: {
                    column: { dataLabels: { enabled: true }, borderWidth: 0, borderRadius: 3 }
                },
                series: [{ name: 'Sin separar', data: vals }]
            });

            // === Widget Hora de Separación ===
            // Calculamos la hora actual
            var dateAhora = new Date();
            var horaActualFmt = dateAhora.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
            $('#hora-actual-display').text(horaActualFmt);

            if (pedMasAntiguo) {
                var horaOT = pedMasAntiguo.HORA_OT || '--:--';
                // Formatear si viene en 24h
                var displayTime = horaOT;
                if (horaOT.includes(':')) {
                    var parts = horaOT.split(':');
                    var h = parseInt(parts[0], 10);
                    var m = parts[1];
                    var ampm = h >= 12 ? 'PM' : 'AM';
                    h = h % 12;
                    h = h ? h : 12; // el 0 es 12
                    displayTime = (h < 10 ? '0'+h : h) + ':' + m + ' ' + ampm;
                }
                
                $('#hora-separacion-display').text(displayTime.replace('AM', 'a. m.').replace('PM', 'p. m.'));
                $('#hora-separacion-antiguo').text('OT: ' + pedMasAntiguo.NUMERO_OT);
                // Si hay un pedido antiguo mostrar rojo el badge
                $('#hora-separacion-antiguo').removeClass('bg-success text-success border-success').addClass('bg-danger text-danger border-danger');
            } else {
                $('#hora-separacion-display').text('--:--');
                $('#hora-separacion-antiguo').text('Al Día');
                // Si no hay pedidos antiguos poner el badge verde en Exito
                $('#hora-separacion-antiguo').removeClass('bg-danger text-danger border-danger').addClass('bg-success text-success border-success');
            }
        },
        error: function (xhr) {
            console.error('Error PEDIDOS_SIN_SEPARAR (raw):', xhr.responseText);
        }
    });
}

/* ============================================================
   EMPAQUE
   ============================================================ */
function cargarEmpaque() {
    var fechaFmt = $('#visor-fecha').val();
    var alm = $('#visor-almacen').val();
    if (!fechaFmt || !alm) return;

    var partes = fechaFmt.split('-');
    var d = partes[2] + '-' + partes[1] + '-' + partes[0];

    // 1. Mostrar loading
    $('#tabla-empaque-body').html('<tr><td colspan="10" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><br>Calculando indicadores...</td></tr>');
    $('#emp-resumen').text('Cargando...');

    var oficinaCode = $('#visor-oficina').val();
    
    // 2. Traer datos de Rendimiento
    $.ajax({
        type: 'POST',
        url: '../models/visoresProductividad.php',
        dataType: 'json',
        data: {
            op: 'EMPAQUE',
            alm: oficinaCode, // El SP P_INDICADOR_EMPAQUE extrañamente exige la oficina (Ej: 2100) en el parámetro @ALMACEN
            fh1: d,
            fh2: d
        },
        success: function (res) {
            if (!res || res.status === 'error') {
                $('#tabla-empaque-body').html('<tr><td colspan="10" class="text-center text-danger py-4">Error cargando datos.</td></tr>');
                return;
            }

            var rawData = res.data;
            if (typeof rawData === 'string' && rawData.trim() === ']') { rawData = []; }
            if (typeof rawData === 'string') {
                try { rawData = JSON.parse(rawData); } catch(e) { rawData = []; }
            }

            var data = Array.isArray(rawData) ? rawData : [rawData];

            if (data.length === 0 || !data[0]) {
                $('#tabla-empaque-body').html('<tr><td colspan="10" class="text-center text-muted py-4 fst-italic">Sin registros para los filtros seleccionados.</td></tr>');
                $('#emp-resumen').text('');
                return;
            }

            // Calcular productividad para el % relativo
            var maxProductividad = 0;
            for (var i = 0; i < data.length; i++) {
                // Sacamos valores base (SQL los da en 50/30/20)
                var pItemsViejo    = parseFloat(data[i].P_ITEMS)    || 0;
                var pFacturasViejo = parseFloat(data[i].P_FACTURAS) || 0;
                var pProductosViejo= parseFloat(data[i].P_PRODUCTOS)|| 0;

                // Como tú pediste que Ítems=50, Facturas=30 y Unidades=20, ¡el mismo peso del viejo sistema es válido para esta vez!
                var pItemsNuevo    = pItemsViejo; 
                var pFacturasNuevo = pFacturasViejo; 
                var pProductosNuevo= pProductosViejo; 

                data[i]._pItemsNuevo = pItemsNuevo;
                data[i]._pFacturasNuevo = pFacturasNuevo;
                data[i]._pProductosNuevo = pProductosNuevo;

                var totalProd = Math.round((pItemsNuevo + pFacturasNuevo + pProductosNuevo) * 100) / 100;
                data[i]._productividadAbsoluta = totalProd;
                if (totalProd > maxProductividad) maxProductividad = totalProd;
            }

            // Aplicamos productividad relativa si se requiere (o usar la absoluta basada en los topes)
            // Calcularemos según tu PDF como (Puntaje/100)*100 lo que da el mismo número si la escala es 100.
            for (var i = 0; i < data.length; i++) {
                data[i]._productividad = data[i]._productividadAbsoluta; 
            }
            
        
            data.sort(function (a, b) { return b._productividad - a._productividad; });

            // 3. Traer consolidados para Pedidos Pendientes y +3 Horas ANTES de pintar
            var md = $('#visor-oficina').val() || '';
            $.ajax({
                type: 'POST',
                url: '../models/visoresProductividad.php',
                dataType: 'json',
                data: { op: 'PEDIDOS_LOGISTICA_TODO', alm: alm, fh1: d, fh2: d, oficina: md },
                success: function(resGlobal) {
                    var pedGlobal = [];
                    if (resGlobal && resGlobal.status !== 'error' && resGlobal.data) {
                        pedGlobal = typeof resGlobal.data === 'string' ? JSON.parse(resGlobal.data) : resGlobal.data;
                        pedGlobal = Array.isArray(pedGlobal) ? pedGlobal : [pedGlobal];
                    }

                    var totalPendientes = 0;
                    var pedidos3Horas = 0;
                    var dateAhora = new Date(); // para calcular las 3 horas

                    for (var r = 0; r < pedGlobal.length; r++) {
                        var g = pedGlobal[r];
                        var uFact = (g.USUARIO_FACTURA || '').toString().trim();
                        var uEmp  = (g.USUARIO_EMPAQUE || '').toString().trim();
                        var trans = (g.TRANSPORTADOR || '').toString().trim();

                        if (uFact !== '' && uEmp === '' && trans === '') {
                            totalPendientes++;
                            
                        
                            // Check 3 hours delay since Factura
                            if (g.FECHA_FACTURA_FIN && g.HORA_FECHA_FACTURA_FIN) {
                                // g.FECHA_FACTURA_FIN typically like "20-04-2026"
                                // g.HORA_FECHA_FACTURA_FIN typically like "14:30"
                                var fFactArr = g.FECHA_FACTURA_FIN.split('-');
                                if (fFactArr.length === 3) {
                                    var fFact = new Date(fFactArr[2], parseInt(fFactArr[1])-1, fFactArr[0]);
                                    var hParts = g.HORA_FECHA_FACTURA_FIN.split(':');
                                    fFact.setHours(parseInt(hParts[0]||0), parseInt(hParts[1]||0), 0);
                                    
                                    var diffMinutos = (dateAhora - fFact) / (1000 * 60);
                                    if (diffMinutos >= 180) { // 3 hours
                                        pedidos3Horas++;
                                    }
                                }
                            }
                        }
                    }

                    var filas       = '';
                    var cumplidos   = 0;
                    var total       = data.length;

                    for (var i = 0; i < total; i++) {
                        var dEmp = data[i];
                        var prod = dEmp._productividad;
                        var cumple = prod >= 80;
                        if (cumple) cumplidos++;

                        var prodClass   = cumple ? 'prod-cumple'   : 'prod-nocumple';
                        var estadoHtml  = cumple
                            ? '<span class="estado-cumple">Cumpliendo</span>'
                            : '<span class="estado-nocumple">No Cumple</span>';

                        var pItems     = Math.round((dEmp._pItemsNuevo || 0) * 100) / 100;
                        var pFacturas  = Math.round((dEmp._pFacturasNuevo || 0) * 100) / 100;
                        var pProductos = Math.round((dEmp._pProductosNuevo || 0) * 100) / 100;
                        var itemsHora  = Math.round((parseFloat(dEmp.ITEMS)/8)*100)/100; 
                        
                        filas += '<tr>';
                        filas += '<td class="text-center"><span class="posicion-badge">' + (i + 1) + '</span></td>';
                        filas += '<td><div class="fw-bold" style="color:#0ea5e9;">' + dEmp.USUARIO + '</div><small class="text-muted">' + (dEmp.NOMBRES || 'N/A') + '</small></td>';
                        filas += '<td class="text-center fw-semibold">' + (dEmp.ITEMS || 0) + '</td>';
                        filas += '<td class="text-center fw-semibold">' + (dEmp.PRODUCTOS || 0) + '</td>';
                        filas += '<td class="text-center fw-semibold">' + (dEmp.FACTURAS || 0) + '</td>';
                        filas += '<td class="text-center">' + itemsHora + '</td>';
                        filas += '<td class="text-center fw-semibold text-danger">' + totalPendientes + '</td>';
                        filas += '<td class="text-center fw-semibold text-warning">' + pedidos3Horas + '</td>';
                        filas += '<td class="text-center"><strong class="' + prodClass + '" style="font-size:1.1rem;">' + prod + '%</strong></td>';
                        filas += '<td class="text-center">' + estadoHtml + '</td>';
                        filas += '</tr>';
                    }

                    $('#tabla-empaque-body').html(filas);
                    var nocumplidos = total - cumplidos;
                    $('#emp-resumen').text(total + ' operarios | ' + cumplidos + ' cumpliendo | ' + nocumplidos + ' no cumplen');
                    
                    cargarWidgetsEmpaque(alm, d);
                }
            });
        },
        error: function(xhr) {
            $('#tabla-empaque-body').html('<tr><td colspan="10" class="text-center text-danger py-4">Fallo de conexión.</td></tr>');
            console.error('Error AJAX Empaque:', xhr);
        }
    });
}

function cargarWidgetsEmpaque(alm, fechaFmt) {
    // 1. Pie Chart estático de Empaque (50% Ítems, 30% Facturas, 20% Unidades)
    Highcharts.chart('chartPonderacionEmpaque', {
        chart: { type: 'pie', backgroundColor: 'transparent', margin: [0, 0, 0, 0] },
        title: { text: null },
        credits: { enabled: false },
        plotOptions: {
            pie: {
                dataLabels: { enabled: true, format: '<b>{point.name}</b><br>{point.y}%', style: { fontSize: '11px', textOutline: 'none' } },
                showInLegend: false
            }
        },
        series: [{
            name: 'Ponderación',
            data: [
                { name: 'Ítems', y: 50, color: '#2b7fb8' },
                { name: 'Facturas', y: 30, color: '#f59e0b' },
                { name: 'Unidades', y: 20, color: '#10b981' }
            ]
        }]
    });

    var hoy = new Date();
    var ayer = new Date(hoy); ayer.setDate(ayer.getDate() - 1);

    function fmtDDMMYYYY(d) {
        return (d.getDate().toString().padStart(2,'0')) + '-' + ((d.getMonth()+1).toString().padStart(2,'0')) + '-' + d.getFullYear();
    }

    var fhAyer = fmtDDMMYYYY(ayer);
    var fhHoy  = fmtDDMMYYYY(hoy);
    var oficina = $('#visor-oficina').val() || '';

    // Peticion global
    $.ajax({
        type: 'POST',
        url: '../models/visoresProductividad.php',
        dataType: 'json',
        data: { op: 'PEDIDOS_LOGISTICA_TODO', alm: alm, fh1: fhAyer, fh2: fhHoy, oficina: oficina },
        success: function (res) {
            if (!res || res.status === 'error') { return; }
            var data = res.data;
            if (typeof data === 'string') { try { data = JSON.parse(data); } catch(e) { data = []; } }
            if (typeof data === 'string' && data.trim() === ']') data = [];
            data = Array.isArray(data) ? data : [data];

            var porDia = {};
            var pedMasAntiguo = null;

            for (var i = 0; i < data.length; i++) {
                var d = data[i];
                // LÓGICA DE EMPAQUE PENDIENTE: Facturado, pero SIN empacar.
                var uFact = (d.USUARIO_FACTURA || '').toString().trim();
                var uEmp  = (d.USUARIO_EMPAQUE || '').toString().trim();
                var trans = (d.TRANSPORTADOR || '').toString().trim();

                if (uFact !== '' && uEmp === '' && trans === '') {
                    var fOT = (d.FECHA_OT || '').split(' ')[0]; // Conserva el formato nativo del SP
                    if (!fOT) fOT = 'Sin fecha';

                    if (!porDia[fOT]) porDia[fOT] = 0;
                    porDia[fOT]++;

                    // Determinamos el más antiguo usando un objeto Date real
                    var parseFecha = function(fechaStr, horaStr) {
                        if (!fechaStr) return new Date();
                        var f = fechaStr.split(' ')[0].replace(/\//g, '-').split('-');
                        var h = (horaStr || '00:00').split(':');
                        if (f.length < 3) return new Date();
                        // Asumiendo formato DD-MM-YYYY para parseo. Si viene en YYYY-MM-DD, detectamos longitud
                        if (f[0].length === 4) { // YYYY-MM-DD
                            return new Date(parseInt(f[0]), parseInt(f[1])-1, parseInt(f[2]), parseInt(h[0]||0), parseInt(h[1]||0), 0);
                        } else { // DD-MM-YYYY
                            return new Date(parseInt(f[2]), parseInt(f[1])-1, parseInt(f[0]), parseInt(h[0]||0), parseInt(h[1]||0), 0);
                        }
                    };

                    if (!pedMasAntiguo) {
                        pedMasAntiguo = d;
                    } else {
                        var dAntiguoActual = parseFecha(pedMasAntiguo.FECHA_OT, pedMasAntiguo.HORA_OT);
                        var dNuevoIterado  = parseFecha(d.FECHA_OT, d.HORA_OT);
                        if (dNuevoIterado < dAntiguoActual) {
                            pedMasAntiguo = d;
                        }
                    }
                }
            }

            var colores  = ['#2b7fb8', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6'];
            var cats     = [];
            var vals     = [];
            var idx      = 0;
            for (var dia in porDia) {
                cats.push(dia);
                vals.push({ y: porDia[dia], color: colores[idx % colores.length] });
                idx++;
            }

            // Gráfico Barras
            Highcharts.chart('chartPedidosDiaEmpaque', {
                chart: { type: 'column', backgroundColor: 'transparent' },
                title: { text: null },
                credits: { enabled: false },
                xAxis: { categories: cats, crosshair: true, labels: { style: { fontSize: '10px' } } },
                yAxis: { min: 0, title: { text: null } },
                legend: { enabled: false },
                plotOptions: { column: { dataLabels: { enabled: true }, borderWidth: 0, borderRadius: 3 } },
                series: [{ name: 'Pendientes Empaque', data: vals }]
            });

            // Hora Actual
            var dateAhora = new Date();
            $('#empaque-hora-actual').text(dateAhora.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true }));

            // Pedido Más Antiguo
            if (pedMasAntiguo) {
                var horaOT = pedMasAntiguo.HORA_OT || '--:--';
                var displayTime = horaOT;
                if (horaOT.includes(':')) {
                    var h = parseInt(horaOT.split(':')[0], 10);
                    var m = horaOT.split(':')[1];
                    var ampm = h >= 12 ? 'PM' : 'AM';
                    h = h % 12; h = h ? h : 12;
                    displayTime = (h < 10 ? '0'+h : h) + ':' + m + ' ' + ampm;
                }
                
                $('#empaque-hora-antiguo-display').text(displayTime.replace('AM', 'a. m.').replace('PM', 'p. m.'));
                $('#empaque-hora-antiguo-badge').text('OT: ' + pedMasAntiguo.NUMERO_OT);
                $('#empaque-hora-antiguo-badge').removeClass('bg-success text-success border-success').addClass('bg-danger text-danger border-danger');
            } else {
                $('#empaque-hora-antiguo-display').text('--:--');
                $('#empaque-hora-antiguo-badge').text('Al Día').removeClass('bg-danger text-danger border-danger').addClass('bg-success text-success border-success');
            }

        }
    });
}

