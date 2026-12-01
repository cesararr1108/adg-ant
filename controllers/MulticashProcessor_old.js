$(function() {
    console.log('Multicash Processor inicializado');
    
    // Event listeners
    $('#fileEncabezado').on('change', function() {
        handleFileSelection(this, 'encabezado');
    });
    
    $('#fileDetalle').on('change', function() {
        handleFileSelection(this, 'detalle');
    });
    
    $('#btnProcesar').on('click', function() {
        procesarArchivos();
    });
    
    $('#btnLimpiar').on('click', function() {
        limpiarFormulario();
    });
    
    $('#btnExportar').on('click', function() {
        exportarAExcel();
    });
    
    // Botones de OpenPay
    $(document).on('click', '#btnLimpiarSeleccion', function() {
        limpiarSeleccionOpenPay();
    });
    
    $(document).on('change', '#checkAllOpenPay', function() {
        const isChecked = $(this).prop('checked');
        $('.checkOpenPay').prop('checked', isChecked);
        calcularTotalSeleccionado();
    });
    
    $(document).on('change', '.checkOpenPay', function() {
        calcularTotalSeleccionado();
    });
    
    $(document).on('click', '#btnProcesarMulticash', function() {
        procesarYGenerarMulticash();
    });
    
    $(document).on('click', '#btnGenerarArchivoCreditos', function() {
        generarArchivoCreditos();
    });
    
    $(document).on('click', '#btnCargarOpenPay', function() {
        cargarTransaccionesOpenPayPendientes();
    });
    
    // Event listener para cuando se hace clic en la pestaña OPENPAY
    $(document).on('shown.bs.tab', '#tab-multicash', function (e) {
        console.log('Pestaña OPENPAY activada - Cargando transacciones pendientes...');
        configurarSelectOrganizacionOpenPay();
        cargarTransaccionesOpenPayPendientes();
    });
    
    // Event listener para cuando se hace clic en la pestaña HISTORIAL
    $(document).on('shown.bs.tab', '#tab-historial', function (e) {
        console.log('Pestaña HISTORIAL activada');
        configurarFiltrosHistorial();
    });
    
    // Event listener para botón buscar historial
    $(document).on('click', '#btnBuscarHistorial', function() {
        cargarHistorialMulticash();
    });
    
    // Event listener para cuando se hace clic en la pestaña CUENTAS
    $(document).on('shown.bs.tab', '#tab-cuentas', function (e) {
        console.log('Pestaña CUENTAS activada - Cargando cuentas...');
        cargarCuentasBanco();
    });
    
    // Formulario de cuentas banco
    $('#formCuentaBanco').on('submit', function(e) {
        e.preventDefault();
        guardarCuentaBanco();
    });
    
    $('#btnCancelarCuenta').on('click', function() {
        limpiarFormularioCuenta();
    });
    
    // Select de organización en pestaña OPENPAY
    $('#selectOrganizacionOpenPay').on('change', function() {
        const organizacion = $(this).val();
        if (organizacion) {
            cargarCuentasPorOrganizacion(organizacion);
            cargarTransaccionesOpenPayPendientes();
        } else {
            $('#selectCuentaOpenPay').html('<option value="">Primero seleccione una organización...</option>').prop('disabled', true);
            $('#tableOpenPay tbody').html('<tr><td colspan="7" class="text-center text-muted">Seleccione una organización</td></tr>');
            $('#totalOpenPay').text('0 registros');
            $('#totalValorOpenPay').text('$0.00');
            $('#totalSeleccionadoOpenPay').text('$0.00');
        }
    });
    
    // Click en las cajas de upload
    $('#uploadBoxEncabezado').on('click', function() {
        $('#fileEncabezado').click();
    });
    
    $('#uploadBoxDetalle').on('click', function() {
        $('#fileDetalle').click();
    });
});

/**
 * Maneja la selección de archivos
 */
function handleFileSelection(input, tipo) {
    const file = input.files[0];
    
    if (file) {
        const fileName = file.name;
        const fileSize = (file.size / 1024).toFixed(2);
        
        if (tipo === 'encabezado') {
            $('#fileEncabezadoName').html(`
                <i class="fa-solid fa-check-circle"></i> ${fileName} (${fileSize} KB)
            `).show();
            $('#uploadBoxEncabezado').addClass('file-loaded');
        } else {
            $('#fileDetalleName').html(`
                <i class="fa-solid fa-check-circle"></i> ${fileName} (${fileSize} KB)
            `).show();
            $('#uploadBoxDetalle').addClass('file-loaded');
        }
        
        console.log(`Archivo ${tipo} seleccionado:`, fileName);
    }
}

/**
 * Procesa los archivos cargados
 */
async function procesarArchivos() {
    const fileEncabezado = $('#fileEncabezado')[0].files[0];
    const fileDetalle = $('#fileDetalle')[0].files[0];
    
    // Validaciones
    if (!fileEncabezado) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Debe seleccionar el archivo de encabezado'
        });
        return;
    }
    
    if (!fileDetalle) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Debe seleccionar el archivo de detalle'
        });
        return;
    }
    
    try {
        showLoading('Leyendo archivos...');
        
        // Leer archivos
        const encabezadoContent = await leerArchivo(fileEncabezado);
        const detalleContent = await leerArchivo(fileDetalle);
        
        showLoading('Procesando información...');
        
        // Procesar encabezado
        const encabezadoData = procesarEncabezado(encabezadoContent);
        
        // Procesar detalle
        const detalleData = procesarDetalle(detalleContent);
        
        // Mostrar resultados
        mostrarEncabezado(encabezadoData);
        mostrarDetalle(detalleData);
        
        $('#btnExportar').show();
        
        // Verificar si ya existe en BD
        const cuenta = encabezadoData.cuenta;
        const consecutivo = encabezadoData.consecutivo_multicash;
        
        console.log('');
        console.log('========================================');
        console.log('=== VERIFICACIÓN DE ARCHIVO MULTICASH ===');
        console.log('========================================');
        console.log('Archivos cargados exitosamente');
        console.log('Cuenta:', cuenta);
        console.log('Consecutivo Multicash:', consecutivo);
        console.log('Verificando si ya existe en BD...');
        
        showLoading('Verificando archivo en base de datos...');
        
        const verificacionResponse = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'verificar_multicash_existente',
                cuenta: cuenta,
                consecutivo: consecutivo
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        console.log('');
        console.log('--- RESULTADO DE VERIFICACIÓN ---');
        console.log('Response completo:', JSON.stringify(verificacionResponse, null, 2));
        console.log('verificacionResponse.existe:', verificacionResponse.existe);
        
        if (verificacionResponse.existe) {
            console.log('');
            console.log('⚠️⚠️⚠️ ARCHIVO YA PROCESADO ANTERIORMENTE ⚠️⚠️⚠️');
            console.log('Detalles del registro existente:');
            console.log('  - Cuenta:', cuenta);
            console.log('  - Consecutivo:', consecutivo);
            console.log('  - Fecha procesamiento:', verificacionResponse.fecha_procesamiento);
            console.log('  - Usuario que procesó:', verificacionResponse.usuario_procesamiento);
            console.log('  - Total créditos:', verificacionResponse.total_creditos);
            console.log('  - Total débitos:', verificacionResponse.total_debitos);
            console.log('  - Total registros:', verificacionResponse.total_registros);
            console.log('========================================');
            
            const result = await Swal.fire({
                icon: 'warning',
                title: 'Archivo ya procesado',
                html: `
                    <p><strong>Este archivo Multicash ya fue procesado anteriormente:</strong></p>
                    <hr>
                    <p><strong>Cuenta:</strong> ${cuenta}</p>
                    <p><strong>Consecutivo:</strong> ${consecutivo}</p>
                    <p><strong>Fecha procesamiento:</strong> ${verificacionResponse.fecha_procesamiento}</p>
                    <p><strong>Usuario:</strong> ${verificacionResponse.usuario_procesamiento}</p>
                    <p><strong>Total registros:</strong> ${verificacionResponse.total_registros}</p>
                    <hr>
                    <p>Se descargarán los archivos generados anteriormente.</p>
                `,
                showCancelButton: true,
                confirmButtonText: 'Descargar Archivos',
                cancelButtonText: 'Ver Detalle',
                reverseButtons: true
            });
            
            // Limpiar y desactivar secciones de transacciones
            limpiarYDesactivarTransacciones();
            
            if (result.isConfirmed) {
                // Descargar archivos existentes
                await descargarArchivosExistentes(cuenta, consecutivo);
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                // Ver detalle del archivo procesado
                await mostrarDetalleArchivoProcesado(cuenta, consecutivo);
            }
        } else {
            console.log('');
            console.log('✓✓✓ ARCHIVO NO PROCESADO ANTERIORMENTE ✓✓✓');
            console.log('Este es un archivo nuevo, puede continuar con el proceso');
            console.log('========================================');
            
            // Reactivar secciones si estaban bloqueadas
            reactivarTransacciones();
            
            // Mostrar solo botón de procesar Multicash (débitos)
            $('#btnProcesarMulticash').show();
            
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: `Archivos procesados correctamente. ${detalleData.length} registros cargados.`,
                timer: 2000
            });
        }
        
    } catch (error) {
        hideLoading();
        console.error('Error al procesar archivos:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al procesar los archivos: ' + error.message
        });
    }
}

/**
 * Lee el contenido de un archivo
 */
function leerArchivo(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            resolve(e.target.result);
        };
        
        reader.onerror = function(e) {
            reject(new Error('Error al leer el archivo'));
        };
        
        reader.readAsText(file);
    });
}

/**
 * Procesa el contenido del archivo de encabezado
 * Formato: 13;0612040527;5858;23.07.25;COP;121853264.00;10752.00-;2190651.00;124033163;01;;;;;;;;18
 */
function procesarEncabezado(content) {
    const linea = content.trim().split('\n')[0];
    const campos = linea.split(';');
    
    return {
        tipo_registro: campos[0] || '',
        cuenta: campos[1] || '',
        consecutivo_multicash: campos[2] || '',
        fecha: campos[3] || '',
        moneda: campos[4] || '',
        total_creditos: campos[5] || '0',
        total_debitos: campos[6] || '0',
        total_cheques: campos[7] || '0',
        saldo_final: campos[8] || '0',
        codigo_cuenta: campos[9] || '',
        campo_10: campos[10] || '',
        campo_11: campos[11] || '',
        campo_12: campos[12] || '',
        campo_13: campos[13] || '',
        campo_14: campos[14] || '',
        campo_15: campos[15] || '',
        campo_16: campos[16] || '',
        total_registros: campos[17] || '0'
    };
}

/**
 * Procesa el contenido del archivo de detalle
 * Formato: 13;0612040527;5858;23.07.25;;;D28;;;/;459600.00;;;23.07.25;;;860003020;02;/;;7354;/;860003020;;;;;;;;;;;;;
 */
function procesarDetalle(content) {
    const lineas = content.trim().split('\n');
    const registros = [];
    
    lineas.forEach((linea, index) => {
        if (linea.trim() === '') return;
        
        const campos = linea.split(';');
        
        registros.push({
            num_linea: index + 1,
            tipo_registro: campos[0] || '',
            cuenta: campos[1] || '',
            consecutivo_multicash: campos[2] || '',
            fecha: campos[3] || '',
            campo_4: campos[4] || '',
            campo_5: campos[5] || '',
            tipo_transaccion: campos[6] || '',
            campo_7: campos[7] || '',
            campo_8: campos[8] || '',
            campo_9: campos[9] || '',
            valor: campos[10] || '0',
            campo_11: campos[11] || '',
            campo_12: campos[12] || '',
            fecha_efectiva: campos[13] || '',
            campo_14: campos[14] || '',
            campo_15: campos[15] || '',
            nit_tercero: campos[16] || '',
            oficina: campos[17] || '',
            campo_18: campos[18] || '',
            campo_19: campos[19] || '',
            referencia: campos[20] || '',
            campo_21: campos[21] || '',
            cuenta_tercero: campos[22] || ''
        });
    });
    
    return registros;
}

/**
 * Muestra la información del encabezado
 */
function mostrarEncabezado(data) {
    // Guardar datos globalmente
    window.encabezadoData = data;
    
    const html = `
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-hashtag"></i> Tipo de Registro:</div>
            <div class="info-value">${data.tipo_registro}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-university"></i> CUENTA:</div>
            <div class="info-value">${data.cuenta}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-file-invoice"></i> Consecutivo Multicash:</div>
            <div class="info-value">${data.consecutivo_multicash}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-calendar"></i> Fecha:</div>
            <div class="info-value">${data.fecha}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-money-bill"></i> Moneda:</div>
            <div class="info-value">${data.moneda}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-arrow-up"></i> Total Créditos:</div>
            <div class="info-value">${formatearNumero(data.total_creditos)}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-arrow-down"></i> Total Débitos:</div>
            <div class="info-value">${formatearNumero(data.total_debitos)}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-money-check"></i> Total Cheques:</div>
            <div class="info-value">${formatearNumero(data.total_cheques)}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-wallet"></i> Saldo Final:</div>
            <div class="info-value">${formatearNumero(data.saldo_final)}</div>
        </div>
        <div class="info-row">
            <div class="info-label"><i class="fa-solid fa-list-ol"></i> Total Registros:</div>
            <div class="info-value">${data.total_registros}</div>
        </div>
    `;
    
    // Guardar la fecha del encabezado para usarla en la consulta de OpenPay
    window.fechaEncabezado = data.fecha;
    
    $('#headerInfo').html(html);
    $('#contenedorEncabezado').slideDown();
}

/**
 * Muestra las tablas de detalle separadas por créditos y débitos
 */
function mostrarDetalle(data) {
    // Guardar datos globalmente
    window.detalleData = data;
    
    // Separar transacciones en créditos y débitos
    const creditos = [];
    const debitos = [];
    
    data.forEach((row) => {
        const esDebito = row.valor.includes('-');
        if (esDebito) {
            debitos.push(row);
        } else {
            creditos.push(row);
        }
    });
    
    // Crear encabezados de tabla
    const thead = `
        <tr>
            <th>#</th>
            <th>Tipo Reg</th>
            <th>CUENTA</th>
            <th>Consec. Multicash</th>
            <th>Fecha</th>
            <th>Tipo Trans.</th>
            <th>Valor</th>
            <th>Fecha Efectiva</th>
            <th>NIT Tercero</th>
            <th>Oficina</th>
            <th>Referencia</th>
            <th>Cuenta Tercero</th>
        </tr>
    `;
    
    // Mostrar tabla de créditos
    let tbodyCreditos = '';
    let totalCreditos = 0;
    
    creditos.forEach((row) => {
        const valorNumerico = parseFloat(row.valor.replace(/,/g, '').replace(/\s/g, ''));
        totalCreditos += valorNumerico;
        const valorFormateado = formatearNumero(row.valor);
        
        tbodyCreditos += `
            <tr>
                <td>${row.num_linea}</td>
                <td>${row.tipo_registro}</td>
                <td>${row.cuenta}</td>
                <td>${row.consecutivo_multicash}</td>
                <td>${row.fecha}</td>
                <td><span class="badge bg-success">${row.tipo_transaccion}</span></td>
                <td class="text-success fw-bold">${valorFormateado}</td>
                <td>${row.fecha_efectiva}</td>
                <td>${row.nit_tercero}</td>
                <td>${row.oficina}</td>
                <td>${row.referencia}</td>
                <td>${row.cuenta_tercero}</td>
            </tr>
        `;
    });
    
    $('#tableCreditosDetalle thead').html(thead);
    $('#tableCreditosDetalle tbody').html(tbodyCreditos);
    $('#totalCreditos').text(`${creditos.length} registros`);
    $('#totalValorCreditos').text(formatearNumero(totalCreditos.toString()));
    
    // Mostrar tabla de débitos
    let tbodyDebitos = '';
    let totalDebitos = 0;
    
    debitos.forEach((row) => {
        const valorNumerico = parseFloat(row.valor.replace(/,/g, '').replace(/\s/g, '').replace('-', ''));
        totalDebitos += valorNumerico;
        const valorFormateado = formatearNumero(row.valor);
        
        tbodyDebitos += `
            <tr>
                <td>${row.num_linea}</td>
                <td>${row.tipo_registro}</td>
                <td>${row.cuenta}</td>
                <td>${row.consecutivo_multicash}</td>
                <td>${row.fecha}</td>
                <td><span class="badge bg-danger">${row.tipo_transaccion}</span></td>
                <td class="text-danger fw-bold">${valorFormateado}</td>
                <td>${row.fecha_efectiva}</td>
                <td>${row.nit_tercero}</td>
                <td>${row.oficina}</td>
                <td>${row.referencia}</td>
                <td>${row.cuenta_tercero}</td>
            </tr>
        `;
    });
    
    $('#tableDebitosDetalle thead').html(thead);
    $('#tableDebitosDetalle tbody').html(tbodyDebitos);
    $('#totalDebitos').text(`${debitos.length} registros`);
    $('#totalValorDebitos').text('-' + formatearNumero(totalDebitos.toString()));
    
    // Calcular y mostrar resumen general
    const totalRegistros = data.length;
    const saldoNeto = totalCreditos - totalDebitos;
    
    $('#resumenTotalRegistros').text(totalRegistros);
    $('#resumenCreditos').text(formatearNumero(totalCreditos.toString()));
    $('#resumenDebitos').text('-' + formatearNumero(totalDebitos.toString()));
    
    // Mostrar saldo neto con color según sea positivo o negativo
    const saldoNetoElement = $('#resumenSaldoNeto');
    saldoNetoElement.text(formatearNumero(saldoNeto.toString()));
    
    if (saldoNeto >= 0) {
        saldoNetoElement.removeClass('text-danger').addClass('text-success');
    } else {
        saldoNetoElement.removeClass('text-success').addClass('text-danger');
    }
    
    // Mostrar contenedor
    $('#contenedorDetalle').slideDown();
}


/**
 * Carga transacciones OpenPay pendientes (independiente de archivos banco)
 * Filtra por la organización seleccionada
 */
async function cargarTransaccionesOpenPayPendientes() {
    try {
        const organizacion = $('#selectOrganizacionOpenPay').val();
        
        if (!organizacion) {
            $('#contenedorOpenPay').show();
            $('#tableOpenPay tbody').html('<tr><td colspan="7" class="text-center text-warning"><i class="fa-solid fa-exclamation-triangle"></i> Seleccione una organización para cargar transacciones</td></tr>');
            $('#totalOpenPay').text('0 registros');
            $('#totalValorOpenPay').text('$0.00');
            $('#totalSeleccionadoOpenPay').text('$0.00');
            $('#rangoFechas').text('-');
            return;
        }
        
        showLoading('Cargando transacciones OpenPay pendientes...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'consultar_openpay_pendientes',
                organizacion: organizacion
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            console.error('Error al cargar OpenPay pendientes:', response.message);
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: 'No se pudieron cargar las transacciones de OpenPay: ' + response.message,
                timer: 3000
            });
            return;
        }
        
        if (!response.data || response.data.length === 0) {
            $('#contenedorOpenPay').show();
            $('#tableOpenPay tbody').html('<tr><td colspan="7" class="text-center text-muted">No hay transacciones OpenPay pendientes para esta organización</td></tr>');
            $('#totalOpenPay').text('0 registros');
            $('#totalValorOpenPay').text('$0.00');
            $('#totalSeleccionadoOpenPay').text('$0.00');
            $('#rangoFechas').text('-');
            return;
        }
        
        // Mostrar transacciones
        mostrarOpenPay(response.data, response.fecha_inicial || '-', response.fecha_final || '-');
        
        console.log(`Cargadas ${response.data.length} transacciones OpenPay pendientes`);
        
    } catch (error) {
        hideLoading();
        console.error('Error al cargar transacciones OpenPay:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al cargar transacciones: ' + (error.responseJSON?.message || error.message)
        });
    }
}


/**
 * Muestra las transacciones de OpenPay en la tabla
 */
function mostrarOpenPay(data, fechaInicial, fechaFinal) {
    if (!data || data.length === 0) {
        console.log('No se encontraron transacciones de OpenPay en el rango de fechas');
        return;
    }
    
    // Guardar datos globalmente para uso posterior
    window.openPayData = data;
    
    // Ordenar por ID ascendente
    data.sort((a, b) => parseInt(a.id) - parseInt(b.id));
    
    // Mostrar rango de fechas
    $('#rangoFechas').text(`${fechaInicial} a ${fechaFinal}`);
    
    // Construir tabla
    let tbody = '';
    let totalValor = 0;
    
    data.forEach((row, index) => {
        const valor = parseFloat(row.valor || 0);
        totalValor += valor;
        
        tbody += `
            <tr data-index="${index}" data-valor="${valor}" data-id="${row.id}">
                <td class="text-center">
                    <input type="checkbox" class="checkOpenPay" data-index="${index}">
                </td>
                <td>${row.id || ''}</td>
                <td>${row.codigo_sap || ''}</td>
                <td>${row.organizacion || ''}</td>
                <td>${row.description || ''}</td>
                <td class="text-success fw-bold">${formatearNumero(valor.toString())}</td>
                <td>${row.fecha_hora || ''}</td>
            </tr>
        `;
    });
    
    $('#tableOpenPay tbody').html(tbody);
    $('#totalOpenPay').text(`${data.length} registros`);
    $('#totalValorOpenPay').text(formatearNumero(totalValor.toString()));
    $('#totalSeleccionadoOpenPay').text('$0.00');
    
    // Desmarcar el checkbox de seleccionar todos
    $('#checkAllOpenPay').prop('checked', false);
    
    // Mostrar contenedor
    $('#contenedorOpenPay').slideDown();
}

/**
 * Calcula el total de las filas seleccionadas en OpenPay
 */
function calcularTotalSeleccionado() {
    let totalSeleccionado = 0;
    let cantidadSeleccionada = 0;
    
    $('.checkOpenPay:checked').each(function() {
        const index = $(this).data('index');
        const fila = $(`tr[data-index="${index}"]`);
        const valor = parseFloat(fila.data('valor')) || 0;
        totalSeleccionado += valor;
        cantidadSeleccionada++;
    });
    
    $('#totalSeleccionadoOpenPay').text(formatearNumero(totalSeleccionado.toString()));
    
    // Actualizar estado del checkbox "Seleccionar todos"
    const totalChecks = $('.checkOpenPay').length;
    const checkedChecks = $('.checkOpenPay:checked').length;
    $('#checkAllOpenPay').prop('checked', totalChecks > 0 && totalChecks === checkedChecks);
    
    // El botón siempre está visible después de procesar archivos
    // No se oculta aunque no haya selección de OpenPay
}


/**
 * Limpia la selección de OpenPay
 */
function limpiarSeleccionOpenPay() {
    $('.checkOpenPay').prop('checked', false);
    $('#checkAllOpenPay').prop('checked', false);
    calcularTotalSeleccionado();
    // No ocultar el botón, siempre debe estar visible
    
    Swal.fire({
        icon: 'info',
        title: 'Selección Limpiada',
        text: 'Se ha limpiado la selección de transacciones',
        timer: 1500
    });
}

/**
 * Formatea números para visualización
 */
function formatearNumero(valor) {
    if (!valor) return '0.00';
    
    // Limpiar el valor
    let numero = valor.toString().replace(/\s/g, '');
    const esNegativo = numero.includes('-');
    numero = numero.replace('-', '');
    
    // Convertir a número
    const num = parseFloat(numero);
    if (isNaN(num)) return valor;
    
    // Formatear
    const formateado = num.toLocaleString('es-CO', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
    
    return esNegativo ? `-${formateado}` : formateado;
}

/**
 * Exporta los datos a Excel con múltiples hojas
 */
function exportarAExcel() {
    try {
        // Crear un nuevo libro de trabajo
        const wb = XLSX.utils.book_new();
        
        // Exportar tabla de créditos
        const tablaCreditos = document.getElementById('tableCreditosDetalle');
        const wsCreditos = XLSX.utils.table_to_sheet(tablaCreditos);
        XLSX.utils.book_append_sheet(wb, wsCreditos, "Créditos");
        
        // Exportar tabla de débitos
        const tablaDebitos = document.getElementById('tableDebitosDetalle');
        const wsDebitos = XLSX.utils.table_to_sheet(tablaDebitos);
        XLSX.utils.book_append_sheet(wb, wsDebitos, "Débitos");
        
        // Crear hoja de resumen
        const resumenData = [
            ['RESUMEN GENERAL DE TRANSACCIONES MULTICASH'],
            [''],
            ['Concepto', 'Valor'],
            ['Total Registros', $('#resumenTotalRegistros').text()],
            ['Total Créditos', $('#resumenCreditos').text()],
            ['Total Débitos', $('#resumenDebitos').text()],
            ['Saldo Neto', $('#resumenSaldoNeto').text()],
            [''],
            ['Cantidad de Créditos', $('#totalCreditos').text()],
            ['Cantidad de Débitos', $('#totalDebitos').text()]
        ];
        
        const wsResumen = XLSX.utils.aoa_to_sheet(resumenData);
        
        // Ajustar ancho de columnas
        wsResumen['!cols'] = [
            { wch: 30 },
            { wch: 20 }
        ];
        
        XLSX.utils.book_append_sheet(wb, wsResumen, "Resumen");
        
        // Generar nombre de archivo con fecha
        const fecha = new Date().toISOString().slice(0, 10);
        const nombreArchivo = `Multicash_${fecha}.xlsx`;
        
        // Descargar
        XLSX.writeFile(wb, nombreArchivo);
        
        Swal.fire({
            icon: 'success',
            title: 'Exportado',
            text: 'Archivo Excel generado con 3 hojas: Créditos, Débitos y Resumen',
            timer: 2000
        });
    } catch (error) {
        console.error('Error al exportar:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al exportar a Excel: ' + error.message
        });
    }
}

/**
 * Limpia el formulario y resultados
 */
function limpiarFormulario() {
    Swal.fire({
        title: '¿Está seguro?',
        text: 'Se limpiarán todos los datos cargados',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, limpiar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Limpiar inputs
            $('#fileEncabezado').val('');
            $('#fileDetalle').val('');
            
            // Limpiar nombres de archivos
            $('#fileEncabezadoName').hide();
            $('#fileDetalleName').hide();
            
            // Remover clases
            $('#uploadBoxEncabezado').removeClass('file-loaded');
            $('#uploadBoxDetalle').removeClass('file-loaded');
            
            // Ocultar contenedores
            $('#contenedorEncabezado').slideUp();
            $('#contenedorDetalle').slideUp();
            $('#btnExportar').hide();
            $('#btnProcesarMulticash').hide();
            
            Swal.fire({
                icon: 'success',
                title: 'Limpiado',
                text: 'Formulario limpiado correctamente',
                timer: 1500
            });
        }
    });
}

/**
 * Limpia y desactiva las secciones de transacciones cuando el archivo ya fue procesado
 */
function limpiarYDesactivarTransacciones() {
    console.log('Limpiando y desactivando secciones de transacciones...');
    
    // Limpiar tabla de transacciones positivas (créditos)
    $('#tableCreditosDetalle tbody').empty();
    $('#totalValorCreditos').text('$0.00');
    $('#totalCreditos').text('0 registros');
    
    // Limpiar tabla de transacciones negativas (débitos)
    $('#tableDebitosDetalle tbody').empty();
    $('#totalValorDebitos').text('$0.00');
    $('#totalDebitos').text('0 registros');
    
    // Limpiar resumen general
    $('#resumenTotalRegistros').text('0');
    $('#resumenCreditos').text('$0.00');
    $('#resumenDebitos').text('$0.00');
    $('#resumenSaldo').text('$0.00');
    
    // Desactivar secciones visualmente
    $('#contenedorDetalle').css('opacity', '0.5').css('pointer-events', 'none');
    
    console.log('Secciones de transacciones limpiadas y desactivadas');
}

/**
 * Reactiva las secciones de transacciones cuando se carga un archivo nuevo
 */
function reactivarTransacciones() {
    console.log('Reactivando secciones de transacciones...');
    
    // Reactivar secciones visualmente
    $('#contenedorDetalle').css('opacity', '1').css('pointer-events', 'auto');
    
    console.log('Secciones de transacciones reactivadas');
}

/**
 * Muestra overlay de carga
 */
function showLoading(texto) {
    $('#loadingText').text(texto || 'Procesando...');
    $('#loadingOverlay').css('display', 'flex');
}

/**
 * Oculta overlay de carga
 */
function hideLoading() {
    $('#loadingOverlay').hide();
}

// Variables globales para almacenar datos procesados
window.encabezadoData = null;
window.detalleData = null;

/**
 * Procesa y genera archivos Multicash
 * 1. Guarda en BD: encabezado, débitos y OpenPay seleccionados
 * 2. Actualiza t_log_openpay con cuenta y consecutivo
 * 3. Genera nuevos archivos de encabezado y detalle para descarga
 */
async function procesarYGenerarMulticash() {
    try {
        // Validar que existan datos
        if (!window.encabezadoData || !window.detalleData) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No hay datos de encabezado o detalle cargados'
            });
            return;
        }
        
        // Obtener cuenta y consecutivo
        const cuenta = window.encabezadoData.cuenta;
        const consecutivo = window.encabezadoData.consecutivo_multicash;
        // Obtener transacciones OpenPay seleccionadas (opcional, solo para guardar en BD)
        const openPaySeleccionados = [];
        $('.checkOpenPay:checked').each(function() {
            const index = $(this).data('index');
            const fila = $(`tr[data-index="${index}"]`);
            const openPayId = fila.data('id');
            const openPayRecord = window.openPayData.find(item => item.id == openPayId);
            if (openPayRecord) {
                openPaySeleccionados.push(openPayRecord);
            }
        });
        
        // Ya no es necesario validar selección de OpenPay
        // El archivo solo contendrá débitos (transacciones negativas)
        
        // Obtener solo los débitos del detalle
        const debitos = window.detalleData.filter(row => row.valor.includes('-'));
        
        // Preparar datos para enviar
        const datosEnvio = {
            op: 'procesar_multicash',
            encabezado: JSON.stringify(window.encabezadoData),
            debitos: JSON.stringify(debitos),
            openpay_seleccionados: JSON.stringify(openPaySeleccionados),
            usuario: $('#login').val()
        };
        
        showLoading('Procesando y guardando datos...');
        
        // Enviar al servidor
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: datosEnvio,
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        // PASO 3: Verificar que se guardó correctamente en la BD
        console.log('');
        console.log('========================================');
        console.log('=== VERIFICACIÓN POST-PROCESAMIENTO ===');
        console.log('========================================');
        console.log('Cuenta a buscar:', cuenta);
        console.log('Consecutivo a buscar:', consecutivo);
        console.log('Verificando registro guardado en BD...');
        
        showLoading('Verificando registro en base de datos...');
        
        const verificacionFinal = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'verificar_multicash_existente',
                cuenta: cuenta,
                consecutivo: consecutivo
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        console.log('');
        console.log('--- RESPUESTA DE LA CONSULTA ---');
        console.log('Response completo:', JSON.stringify(verificacionFinal, null, 2));
        console.log('verificacionFinal.existe:', verificacionFinal.existe);
        console.log('Tipo de existe:', typeof verificacionFinal.existe);
        
        if (verificacionFinal.existe === true) {
            console.log('');
            console.log('✓✓✓ REGISTRO ENCONTRADO EN BD ✓✓✓');
            console.log('Detalles del registro encontrado:');
            console.log('  - Cuenta:', cuenta);
            console.log('  - Consecutivo:', consecutivo);
            console.log('  - Fecha procesamiento:', verificacionFinal.fecha_procesamiento);
            console.log('  - Usuario:', verificacionFinal.usuario_procesamiento);
            console.log('  - Total créditos:', verificacionFinal.total_creditos);
            console.log('  - Total débitos:', verificacionFinal.total_debitos);
            console.log('  - Total registros:', verificacionFinal.total_registros);
            console.log('========================================');
            
            // Mostrar resultado exitoso con confirmación de BD
            Swal.fire({
                icon: 'success',
                title: '¡Proceso Completado y Verificado!',
                html: `
                    <p><strong>✓ Registros guardados exitosamente:</strong></p>
                    <p>Encabezado: 1 registro</p>
                    <p>Débitos: ${debitos.length} registros</p>
                    <p>OpenPay: ${openPaySeleccionados.length} registros</p>
                    <p>Registros OpenPay actualizados: ${response.openpay_actualizados}</p>
                    <hr>
                    <p><strong>✓ Verificación en Base de Datos:</strong></p>
                    <p>Cuenta: ${cuenta}</p>
                    <p>Consecutivo: ${consecutivo}</p>
                    <p>Fecha: ${verificacionFinal.fecha_procesamiento}</p>
                    <p>Total registros en BD: ${verificacionFinal.total_registros}</p>
                `,
                confirmButtonText: 'Descargar Archivos'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Generar y descargar archivos
                    generarYDescargarArchivos(response.archivo_encabezado, response.archivo_detalle);
                }
            });
        } else {
            console.log('');
            console.log('❌❌❌ REGISTRO NO ENCONTRADO EN BD ❌❌❌');
            console.log('Se buscó:');
            console.log('  - Cuenta:', cuenta);
            console.log('  - Consecutivo:', consecutivo);
            console.log('Pero NO se encontró ningún registro en multicash_encabezado');
            console.log('verificacionFinal.existe es:', verificacionFinal.existe);
            console.log('========================================');
            
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                html: `
                    <p>El proceso se completó pero no se pudo verificar el registro en la base de datos.</p>
                    <p><strong>Cuenta:</strong> ${cuenta}</p>
                    <p><strong>Consecutivo:</strong> ${consecutivo}</p>
                    <p>Por favor, verifique manualmente en la tabla multicash_encabezado.</p>
                `,
                confirmButtonText: 'Aceptar'
            });
        }
        
    } catch (error) {
        hideLoading();
        console.error('Error al procesar Multicash:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al procesar: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Descarga archivos Multicash existentes (ya procesados anteriormente)
 */
async function descargarArchivosExistentes(cuenta, consecutivo) {
    try {
        showLoading('Generando archivos...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'obtener_archivos_existentes',
                cuenta: cuenta,
                consecutivo: consecutivo
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        console.log('Archivos generados desde BD:', response);
        
        // Descargar archivos
        generarYDescargarArchivos(response.archivo_encabezado, response.archivo_detalle, consecutivo);
        
        Swal.fire({
            icon: 'success',
            title: 'Archivos descargados',
            text: 'Los archivos se han descargado correctamente'
        });
        
    } catch (error) {
        hideLoading();
        console.error('Error al descargar archivos:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al obtener archivos: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Muestra modal con detalle de débitos y créditos del archivo procesado
 */
async function mostrarDetalleArchivoProcesado(cuenta, consecutivo) {
    try {
        showLoading('Obteniendo detalle del archivo...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'obtener_detalle_multicash',
                cuenta: cuenta,
                consecutivo: consecutivo
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        // Construir tabla de débitos
        let tablaDebitos = '<table class="table table-sm table-bordered"><thead><tr><th>Línea</th><th>Tipo</th><th>Fecha</th><th>Valor</th><th>NIT</th></tr></thead><tbody>';
        let totalDebitos = 0;
        
        response.debitos.forEach(debito => {
            const valor = Math.abs(parseFloat(debito.valor));
            totalDebitos += valor;
            tablaDebitos += `
                <tr>
                    <td>${debito.num_linea || '-'}</td>
                    <td>${debito.tipo_transaccion}</td>
                    <td>${debito.fecha}</td>
                    <td class="text-end">$${valor.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                    <td>${debito.nit_tercero}</td>
                </tr>
            `;
        });
        tablaDebitos += '</tbody></table>';
        
        // Construir tabla de créditos (OpenPay)
        let tablaCreditos = '<table class="table table-sm table-bordered"><thead><tr><th>ID</th><th>Código SAP</th><th>Descripción</th><th>Valor</th></tr></thead><tbody>';
        let totalCreditos = 0;
        
        response.creditos.forEach(credito => {
            const valor = parseFloat(credito.valor);
            totalCreditos += valor;
            tablaCreditos += `
                <tr>
                    <td>${credito.openpay_id}</td>
                    <td>${credito.codigo_sap}</td>
                    <td>${credito.description}</td>
                    <td class="text-end">$${valor.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                </tr>
            `;
        });
        tablaCreditos += '</tbody></table>';
        
        const saldoFinal = totalCreditos - totalDebitos;
        
        // Mostrar modal con SweetAlert2
        await Swal.fire({
            title: 'Detalle del Archivo Multicash',
            html: `
                <div style="text-align: left; max-height: 500px; overflow-y: auto;">
                    <h5>Información General</h5>
                    <p><strong>Cuenta:</strong> ${cuenta}</p>
                    <p><strong>Consecutivo:</strong> ${consecutivo}</p>
                    <hr>
                    
                    <h5>Débitos (${response.debitos.length} registros)</h5>
                    ${tablaDebitos}
                    <p class="text-end"><strong>Total Débitos: $${totalDebitos.toLocaleString('es-CO', {minimumFractionDigits: 2})}</strong></p>
                    
                    <hr>
                    
                    <h5>Créditos - OpenPay (${response.creditos.length} registros)</h5>
                    ${tablaCreditos}
                    <p class="text-end"><strong>Total Créditos: $${totalCreditos.toLocaleString('es-CO', {minimumFractionDigits: 2})}</strong></p>
                    
                    <hr>
                    
                    <h5>Totales</h5>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Total Débitos:</strong></td>
                            <td class="text-end">$${totalDebitos.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Créditos:</strong></td>
                            <td class="text-end">$${totalCreditos.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                        </tr>
                        <tr class="table-primary">
                            <td><strong>Saldo Final:</strong></td>
                            <td class="text-end"><strong>$${saldoFinal.toLocaleString('es-CO', {minimumFractionDigits: 2})}</strong></td>
                        </tr>
                    </table>
                </div>
            `,
            width: '900px',
            showCancelButton: true,
            confirmButtonText: 'Descargar Archivos',
            cancelButtonText: 'Cerrar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Descargar archivos
                descargarArchivosExistentes(cuenta, consecutivo);
            }
        });
        
    } catch (error) {
        hideLoading();
        console.error('Error al obtener detalle:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al obtener detalle: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Genera archivo de créditos desde OpenPay
 */
async function generarArchivoCreditos() {
    try {
        // Validar organización seleccionada
        const organizacion = $('#selectOrganizacionOpenPay').val();
        if (!organizacion) {
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: 'Debe seleccionar una organización'
            });
            return;
        }
        
        // Validar cuenta seleccionada
        const cuenta = $('#selectCuentaOpenPay').val();
        if (!cuenta) {
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: 'Debe seleccionar una cuenta'
            });
            return;
        }
        
        // Validar que haya datos de OpenPay
        if (!window.openPayData || window.openPayData.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: 'No hay datos de OpenPay cargados'
            });
            return;
        }
        
        // Obtener transacciones OpenPay seleccionadas
        const openPaySeleccionados = [];
        $('.checkOpenPay:checked').each(function() {
            const index = $(this).data('index');
            const fila = $(`tr[data-index="${index}"]`);
            const openPayId = fila.data('id');
            const openPayRecord = window.openPayData.find(item => item.id == openPayId);
            if (openPayRecord) {
                openPaySeleccionados.push(openPayRecord);
            }
        });
        
        if (openPaySeleccionados.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: 'Debe seleccionar al menos una transacción de OpenPay para generar el archivo de créditos'
            });
            return;
        }
        
        showLoading('Generando archivos de créditos...');
        
        console.log('Datos a enviar:', {
            cuenta: cuenta,
            organizacion: organizacion,
            totalTransacciones: openPaySeleccionados.length,
            transacciones: openPaySeleccionados
        });
        
        // Llamar al backend para generar archivos
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'generar_archivo_creditos_openpay',
                cuenta: cuenta,
                organizacion: organizacion,
                transacciones: JSON.stringify(openPaySeleccionados)
            },
            dataType: 'json'
        });
        
        console.log('Respuesta del servidor:', response);
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        // Descargar archivos generados
        const consecutivo = response.consecutivo || organizacion;
        const contenidoEncabezado = response.contenido_encabezado;
        const contenidoDetalle = response.contenido_detalle;
        
        console.log('=== DESCARGA DE ARCHIVOS ===');
        console.log('Consecutivo recibido del backend:', response.consecutivo);
        console.log('Consecutivo a usar en nombres de archivo:', consecutivo);
        console.log('Organización:', organizacion);
        console.log('Cuenta:', cuenta);
        
        // Descargar encabezado
        const blobEncabezado = new Blob([contenidoEncabezado], { type: 'text/plain' });
        const urlEncabezado = window.URL.createObjectURL(blobEncabezado);
        const aEncabezado = document.createElement('a');
        aEncabezado.href = urlEncabezado;
        aEncabezado.download = `Multicash_OpenPay_Encabezado_${consecutivo}.txt`;
        console.log('Nombre archivo encabezado:', `Multicash_OpenPay_Encabezado_${consecutivo}.txt`);
        document.body.appendChild(aEncabezado);
        aEncabezado.click();
        document.body.removeChild(aEncabezado);
        window.URL.revokeObjectURL(urlEncabezado);
        
        // Esperar y descargar detalle
        setTimeout(() => {
            const blobDetalle = new Blob([contenidoDetalle], { type: 'text/plain' });
            const urlDetalle = window.URL.createObjectURL(blobDetalle);
            const aDetalle = document.createElement('a');
            aDetalle.href = urlDetalle;
            aDetalle.download = `Multicash_OpenPay_Detalle_${consecutivo}.txt`;
            console.log('Nombre archivo detalle:', `Multicash_OpenPay_Detalle_${consecutivo}.txt`);
            document.body.appendChild(aDetalle);
            aDetalle.click();
            document.body.removeChild(aDetalle);
            window.URL.revokeObjectURL(urlDetalle);
            
            Swal.fire({
                icon: 'success',
                title: 'Archivos Generados',
                html: `
                    <p>Los archivos de créditos se han generado correctamente</p>
                    <p><strong>Consecutivo:</strong> ${consecutivo}</p>
                    <p><strong>Total transacciones:</strong> ${openPaySeleccionados.length}</p>
                `,
                timer: 3000
            });
            
            // Recargar transacciones OpenPay
            cargarTransaccionesOpenPayPendientes();
        }, 500);
        
    } catch (error) {
        hideLoading();
        console.error('Error al generar archivo de créditos:', error);
        
        let mensajeError = 'Error desconocido';
        
        if (error.responseJSON && error.responseJSON.message) {
            mensajeError = error.responseJSON.message;
        } else if (error.responseText) {
            try {
                const jsonError = JSON.parse(error.responseText);
                mensajeError = jsonError.message || error.responseText;
            } catch (e) {
                mensajeError = error.responseText;
            }
        } else if (error.message) {
            mensajeError = error.message;
        } else if (error.statusText) {
            mensajeError = error.statusText;
        }
        
        console.log('Detalle del error:', {
            status: error.status,
            statusText: error.statusText,
            responseText: error.responseText,
            responseJSON: error.responseJSON
        });
        
        Swal.fire({
            icon: 'error',
            title: 'Error al generar archivo',
            text: mensajeError,
            footer: error.status ? `Código de error: ${error.status}` : ''
        });
    }
}

/**
 * Genera y descarga los archivos de encabezado y detalle
 */
function generarYDescargarArchivos(contenidoEncabezado, contenidoDetalle, consecutivo = null) {
    const consecutivoArchivo = consecutivo || window.encabezadoData.consecutivo_multicash;
    
    // Descargar archivo de encabezado
    const blobEncabezado = new Blob([contenidoEncabezado], { type: 'text/plain' });
    const urlEncabezado = window.URL.createObjectURL(blobEncabezado);
    const aEncabezado = document.createElement('a');
    aEncabezado.href = urlEncabezado;
    aEncabezado.download = `Multicash_Encabezado_${consecutivoArchivo}.txt`;
    document.body.appendChild(aEncabezado);
    aEncabezado.click();
    document.body.removeChild(aEncabezado);
    window.URL.revokeObjectURL(urlEncabezado);
    
    // Esperar un momento antes de descargar el segundo archivo
    setTimeout(() => {
        const blobDetalle = new Blob([contenidoDetalle], { type: 'text/plain' });
        const urlDetalle = window.URL.createObjectURL(blobDetalle);
        const aDetalle = document.createElement('a');
        aDetalle.href = urlDetalle;
        aDetalle.download = `Multicash_Detalle_${consecutivoArchivo}.txt`;
        document.body.appendChild(aDetalle);
        aDetalle.click();
        document.body.removeChild(aDetalle);
        window.URL.revokeObjectURL(urlDetalle);
        
        Swal.fire({
            icon: 'success',
            title: 'Archivos Descargados',
            text: 'Los archivos se han descargado correctamente',
            timer: 2000
        });
    }, 500);
}

// ============================================
// FUNCIONES PARA GESTIÓN DE CUENTAS BANCO
// ============================================

/**
 * Carga todas las cuentas banco desde la base de datos
 */
async function cargarCuentasBanco() {
    try {
        showLoading('Cargando cuentas banco...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'listar_cuentas_banco'
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            console.error('Error al cargar cuentas:', response.message);
            $('#tableCuentasBanco tbody').html('<tr><td colspan="5" class="text-center text-danger">Error al cargar cuentas</td></tr>');
            return;
        }
        
        mostrarCuentasBanco(response.data);
        
    } catch (error) {
        hideLoading();
        console.error('Error al cargar cuentas banco:', error);
        $('#tableCuentasBanco tbody').html('<tr><td colspan="5" class="text-center text-danger">Error al cargar cuentas</td></tr>');
    }
}

/**
 * Muestra las cuentas en la tabla
 */
function mostrarCuentasBanco(cuentas) {
    if (!cuentas || cuentas.length === 0) {
        $('#tableCuentasBanco tbody').html('<tr><td colspan="5" class="text-center text-muted">No hay cuentas registradas</td></tr>');
        $('#totalCuentas').text('0 cuentas');
        return;
    }
    
    let tbody = '';
    
    cuentas.forEach(cuenta => {
        const organizacionTexto = cuenta.ORGANIZACION === '1000' ? '1000 - Multidrogas' : '2000 - ROMA';
        const estadoBadge = cuenta.ESTADO == 0 
            ? '<span class="badge bg-success">Activo</span>' 
            : '<span class="badge bg-danger">Inactivo</span>';
        
        const btnEstado = cuenta.ESTADO == 0
            ? `<button class="btn btn-sm btn-warning" onclick="cambiarEstadoCuenta(${cuenta.ID}, 1)" title="Desactivar">
                <i class="fa-solid fa-ban"></i>
               </button>`
            : `<button class="btn btn-sm btn-success" onclick="cambiarEstadoCuenta(${cuenta.ID}, 0)" title="Activar">
                <i class="fa-solid fa-check"></i>
               </button>`;
        
        tbody += `
            <tr>
                <td>${cuenta.ID}</td>
                <td><strong>${cuenta.CUENTA}</strong></td>
                <td>${organizacionTexto}</td>
                <td class="text-center">${estadoBadge}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-primary" onclick="editarCuenta(${cuenta.ID}, '${cuenta.CUENTA}', '${cuenta.ORGANIZACION}')" title="Editar">
                            <i class="fa-solid fa-edit"></i>
                        </button>
                        ${btnEstado}
                    </div>
                </td>
            </tr>
        `;
    });
    
    $('#tableCuentasBanco tbody').html(tbody);
    $('#totalCuentas').text(`${cuentas.length} cuenta${cuentas.length !== 1 ? 's' : ''}`);
}

/**
 * Guarda una cuenta (crear o actualizar)
 */
async function guardarCuentaBanco() {
    const id = $('#cuentaId').val();
    const cuenta = $('#inputCuenta').val().trim();
    const organizacion = $('#selectOrganizacion').val();
    
    // Validaciones
    if (!cuenta) {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: 'Debe ingresar el número de cuenta'
        });
        return;
    }
    
    if (!organizacion) {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: 'Debe seleccionar una organización'
        });
        return;
    }
    
    try {
        showLoading('Guardando cuenta...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: id ? 'actualizar_cuenta_banco' : 'crear_cuenta_banco',
                id: id,
                cuenta: cuenta,
                organizacion: organizacion
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: response.message,
            timer: 2000
        });
        
        limpiarFormularioCuenta();
        cargarCuentasBanco();
        
    } catch (error) {
        hideLoading();
        console.error('Error al guardar cuenta:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al guardar la cuenta: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Edita una cuenta
 */
function editarCuenta(id, cuenta, organizacion) {
    $('#cuentaId').val(id);
    $('#inputCuenta').val(cuenta);
    $('#selectOrganizacion').val(organizacion);
    $('#tituloFormCuenta').text('Editar Cuenta Banco');
    $('#btnTextoGuardar').text('Actualizar Cuenta');
    
    // Scroll al formulario
    $('html, body').animate({
        scrollTop: $('#formCuentaBanco').offset().top - 100
    }, 500);
}

/**
 * Cambia el estado de una cuenta (activar/desactivar)
 */
async function cambiarEstadoCuenta(id, nuevoEstado) {
    const textoAccion = nuevoEstado == 0 ? 'activar' : 'desactivar';
    
    const result = await Swal.fire({
        title: '¿Está seguro?',
        text: `¿Desea ${textoAccion} esta cuenta?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, ' + textoAccion,
        cancelButtonText: 'Cancelar'
    });
    
    if (!result.isConfirmed) return;
    
    try {
        showLoading('Actualizando estado...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'cambiar_estado_cuenta',
                id: id,
                estado: nuevoEstado
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: response.message,
            timer: 2000
        });
        
        cargarCuentasBanco();
        
    } catch (error) {
        hideLoading();
        console.error('Error al cambiar estado:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al cambiar el estado: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Limpia el formulario de cuenta
 */
function limpiarFormularioCuenta() {
    $('#cuentaId').val('');
    $('#inputCuenta').val('');
    $('#selectOrganizacion').val('');
    $('#tituloFormCuenta').text('Nueva Cuenta Banco');
    $('#btnTextoGuardar').text('Guardar Cuenta');
}

/**
 * Carga las cuentas banco filtradas por organización
 */
async function cargarCuentasPorOrganizacion(organizacion) {
    try {
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'listar_cuentas_por_organizacion',
                organizacion: organizacion
            },
            dataType: 'json'
        });
        
        if (response.error) {
            console.error('Error al cargar cuentas:', response.message);
            $('#selectCuentaOpenPay').html('<option value="">Error al cargar cuentas</option>').prop('disabled', true);
            return;
        }
        
        const cuentas = response.data;
        
        if (!cuentas || cuentas.length === 0) {
            $('#selectCuentaOpenPay').html('<option value="">No hay cuentas activas para esta organización</option>').prop('disabled', true);
            return;
        }
        
        // Construir opciones del select
        let opciones = '<option value="">Seleccione una cuenta...</option>';
        cuentas.forEach(cuenta => {
            const orgTexto = cuenta.ORGANIZACION === '1000' ? 'OPENPAY CM' : 'OPENPAY ROMA';
            opciones += `<option value="${cuenta.CUENTA}">${cuenta.CUENTA} - ${orgTexto}</option>`;
        });
        
        $('#selectCuentaOpenPay').html(opciones).prop('disabled', false);
        
    } catch (error) {
        console.error('Error al cargar cuentas por organización:', error);
        $('#selectCuentaOpenPay').html('<option value="">Error al cargar cuentas</option>').prop('disabled', true);
    }
}

/**
 * Configura el select de organización en OpenPay según el rol del usuario
 */
function configurarSelectOrganizacionOpenPay() {
    const rol = $('#rol').val();
    const organizacionUsuario = $('#organizacion_usuario').val();
    
    // Si el rol no es 1 (admin), solo mostrar su organización
    if (rol != '1' && organizacionUsuario) {
        const orgTexto = organizacionUsuario === '1000' ? '1000 - Multidrogas' : '2000 - ROMA';
        $('#selectOrganizacionOpenPay').html(`<option value="${organizacionUsuario}">${orgTexto}</option>`);
        $('#selectOrganizacionOpenPay').val(organizacionUsuario).prop('disabled', true);
        
        // Cargar automáticamente las cuentas de su organización
        cargarCuentasPorOrganizacion(organizacionUsuario);
    }
}

/**
 * Configura los filtros del historial según el rol del usuario
 */
function configurarFiltrosHistorial() {
    const rol = $('#rol').val();
    const organizacionUsuario = $('#organizacion_usuario').val();

    // Si el rol no es 1 (admin), deshabilitar el select de organización y fijar su valor
    if (rol != '1' && organizacionUsuario) {
        const orgTexto = organizacionUsuario === '1000' ? '1000 - Multidrogas' : '2000 - ROMA';
        $('#filtroOrganizacion').html(`<option value="${organizacionUsuario}">${orgTexto}</option>`);
        $('#filtroOrganizacion').val(organizacionUsuario).prop('disabled', true);
        // El backend filtrará automáticamente por la organización del usuario
    } else {
        // Si es admin (rol 1), habilitar el select
        $('#filtroOrganizacion').prop('disabled', false);
    }

    // Establecer fecha fin como hoy
    const hoy = new Date().toISOString().split('T')[0];
    $('#filtroFechaFin').val(hoy);

    // Establecer fecha inicio como hace 30 días
    const hace30Dias = new Date();
    hace30Dias.setDate(hace30Dias.getDate() - 30);
    $('#filtroFechaInicio').val(hace30Dias.toISOString().split('T')[0]);
}

/**
 * Carga el historial de archivos Multicash procesados
 */
async function cargarHistorialMulticash() {
    try {
        showLoading('Cargando historial...');

        const organizacion = $('#filtroOrganizacion').val();
        const fechaInicio = $('#filtroFechaInicio').val();
        const fechaFin = $('#filtroFechaFin').val();

        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'listar_historial_multicash',
                organizacion: organizacion,
                fecha_inicio: fechaInicio,
                fecha_fin: fechaFin
            },
            dataType: 'json'
        });

        hideLoading();

        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }

        mostrarHistorial(response.data);

    } catch (error) {
        hideLoading();
        console.error('Error al cargar historial:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al cargar historial: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Muestra el historial en la tabla
 */
function mostrarHistorial(data) {
    const tbody = $('#tableHistorial tbody');
    tbody.empty();

    if (!data || data.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="10" class="text-center text-muted">No se encontraron registros</td>
            </tr>
        `);
        $('#totalHistorial').text('0 registros');
        return;
    }

    data.forEach(item => {
        const orgTexto = item.organizacion === '1000' ? 'Multidrogas' : 'ROMA';
        const totalCreditos = parseFloat(item.total_creditos || 0);
        const totalDebitos = parseFloat(item.total_debitos || 0);
        
        // Determinar color de fondo según si tiene créditos o débitos
        let colorFondo = '';
        if (totalCreditos > 0 && totalDebitos === 0) {
            colorFondo = 'background-color: #d4edda;'; // Verde claro para créditos
        } else if (totalDebitos > 0 && totalCreditos === 0) {
            colorFondo = 'background-color: #f8d7da;'; // Rojo claro para débitos
        } else if (totalCreditos > 0 && totalDebitos > 0) {
            colorFondo = 'background-color: #fff3cd;'; // Amarillo claro para mixto
        }

        const fila = `
            <tr style="${colorFondo}">
                <td style="width: 140px;"><strong>${item.consecutivo_multicash}</strong></td>
                <td style="width: 110px;">${item.cuenta}</td>
                <td style="width: 120px;"><span class="badge bg-info">${item.organizacion} - ${orgTexto}</span></td>
                <td style="width: 90px;">${item.fecha}</td>
                <td style="width: 110px;" class="text-end ${totalCreditos > 0 ? 'text-success fw-bold' : ''}">$${totalCreditos.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                <td style="width: 110px;" class="text-end ${totalDebitos > 0 ? 'text-danger fw-bold' : ''}">$${totalDebitos.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                <td style="width: 80px;" class="text-center">${item.total_registros}</td>
                <td style="width: 110px;">${item.usuario_procesamiento}</td>
                <td style="width: 150px;">${item.fecha_procesamiento}</td>
                <td style="width: 130px;" class="text-center">
                    <button class="btn btn-sm btn-info me-1" onclick="verDetalleHistorial('${item.consecutivo_multicash}', '${item.cuenta}')" title="Ver Detalle">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-success" onclick="descargarArchivosHistorial('${item.consecutivo_multicash}', '${item.cuenta}')" title="Descargar Archivos">
                        <i class="fa-solid fa-download"></i>
                    </button>
                </td>
            </tr>
        `;

        tbody.append(fila);
    });

    $('#totalHistorial').text(`${data.length} registro${data.length !== 1 ? 's' : ''}`);
}

/**
 * Ver detalle de un archivo Multicash
 */
async function verDetalleHistorial(consecutivo, cuenta) {
    try {
        showLoading('Cargando detalle...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'obtener_detalle_historial',
                consecutivo: consecutivo,
                cuenta: cuenta
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        mostrarModalDetalleHistorial(response.data, consecutivo);
        
    } catch (error) {
        hideLoading();
        console.error('Error al cargar detalle:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al cargar detalle: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Muestra el modal con el detalle del archivo Multicash
 */
function mostrarModalDetalleHistorial(data, consecutivo) {
    if (!data || data.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Sin Detalle',
            text: 'No se encontraron registros de detalle para este archivo'
        });
        return;
    }
    
    // Construir tabla HTML
    let tablaHTML = `
        <div style="max-height: 500px; overflow-y: auto;">
            <table class="table table-sm table-striped">
                <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                    <tr>
                        <th>Línea</th>
                        <th>Tipo</th>
                        <th>Código SAP</th>
                        <th>Organización</th>
                        <th>Descripción</th>
                        <th>Valor</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    let totalValor = 0;
    
    data.forEach(item => {
        const valor = parseFloat(item.valor || 0);
        totalValor += valor;
        const orgTexto = item.organizacion === '1000' ? 'Multidrogas' : 'ROMA';
        
        tablaHTML += `
            <tr>
                <td>${item.num_linea || '-'}</td>
                <td><span class="badge bg-secondary">${item.tipo_origen || '-'}</span></td>
                <td>${item.codigo_sap || '-'}</td>
                <td><span class="badge bg-info">${item.organizacion || '-'} - ${orgTexto}</span></td>
                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">${item.description || '-'}</td>
                <td class="text-end">$${valor.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                <td>${item.fecha || '-'}</td>
            </tr>
        `;
    });
    
    tablaHTML += `
                </tbody>
                <tfoot style="position: sticky; bottom: 0; background: white; font-weight: bold;">
                    <tr>
                        <td colspan="5" class="text-end">TOTAL:</td>
                        <td class="text-end">$${totalValor.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    
    Swal.fire({
        title: `Detalle: ${consecutivo}`,
        html: tablaHTML,
        width: '90%',
        confirmButtonText: 'Cerrar',
        customClass: {
            popup: 'swal-wide'
        }
    });
}

/**
 * Descarga los archivos de encabezado y detalle de un Multicash del historial
 */
async function descargarArchivosHistorial(consecutivo, cuenta) {
    try {
        showLoading('Generando archivos...');
        
        const response = await $.ajax({
            url: '../models/MulticashProcessor.php',
            type: 'POST',
            data: {
                op: 'generar_archivos_historial',
                consecutivo: consecutivo,
                cuenta: cuenta
            },
            dataType: 'json'
        });
        
        hideLoading();
        
        console.log('Response completo:', response);
        console.log('Contenido encabezado length:', response.contenido_encabezado?.length);
        console.log('Contenido detalle length:', response.contenido_detalle?.length);
        
        if (response.error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: response.message
            });
            return;
        }
        
        if (!response.contenido_encabezado || !response.contenido_detalle) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se recibió el contenido de los archivos'
            });
            return;
        }
        
        // Descargar archivo de encabezado
        console.log('Iniciando descarga de encabezado...');
        descargarArchivo(response.contenido_encabezado, `${consecutivo}_encabezado.txt`);
        
        // Descargar archivo de detalle con delay para evitar bloqueo del navegador
        setTimeout(() => {
            console.log('Iniciando descarga de detalle...');
            descargarArchivo(response.contenido_detalle, `${consecutivo}_detalle.txt`);
            
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Archivos Generados',
                    html: `
                        <p>Los archivos han sido procesados:</p>
                        <ul style="text-align: left; display: inline-block;">
                            <li><strong>${consecutivo}_encabezado.txt</strong></li>
                            <li><strong>${consecutivo}_detalle.txt</strong></li>
                        </ul>
                        <p class="mt-2"><small>Si no se descargaron automáticamente, revisa la configuración de descargas de tu navegador.</small></p>
                    `,
                    timer: 4000,
                    showConfirmButton: true,
                    confirmButtonText: 'OK'
                });
            }, 500);
        }, 500);
        
    } catch (error) {
        hideLoading();
        console.error('Error al descargar archivos:', error);
        console.error('Error completo:', JSON.stringify(error, null, 2));
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al descargar archivos: ' + (error.responseJSON?.message || error.message)
        });
    }
}

/**
 * Función auxiliar para descargar un archivo
 */
function descargarArchivo(contenido, nombreArchivo) {
    try {
        console.log(`Descargando archivo: ${nombreArchivo}`);
        console.log(`Tamaño del contenido: ${contenido.length} caracteres`);
        
        // Método 1: Intentar con Blob y createObjectURL
        try {
            const blob = new Blob([contenido], { type: 'text/plain;charset=utf-8' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            
            a.style.cssText = 'display:none;position:fixed;top:0;left:0;';
            a.href = url;
            a.download = nombreArchivo;
            a.target = '_blank';
            
            document.body.appendChild(a);
            
            // Forzar el click con un pequeño delay
            setTimeout(() => {
                a.click();
                console.log(`✓ Click ejecutado en: ${nombreArchivo}`);
                
                // Limpiar después
                setTimeout(() => {
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);
                    console.log(`✓ Limpieza completada: ${nombreArchivo}`);
                }, 200);
            }, 50);
            
        } catch (blobError) {
            console.error('Error con método Blob:', blobError);
            
            // Método 2: Fallback con data URI
            const dataUri = 'data:text/plain;charset=utf-8,' + encodeURIComponent(contenido);
            const a = document.createElement('a');
            a.href = dataUri;
            a.download = nombreArchivo;
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            console.log(`✓ Descarga con data URI: ${nombreArchivo}`);
        }
        
        console.log(`Archivo ${nombreArchivo} procesado para descarga`);
        
    } catch (error) {
        console.error(`Error al descargar ${nombreArchivo}:`, error);
        throw error;
    }
}
