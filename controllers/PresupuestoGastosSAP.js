/**
 * Controlador: PresupuestoGastosSAP.js
 * Maneja las peticiones AJAX al modelo
 */

$(function(){
    // Inicialización al cargar la página
    console.log('PresupuestoGastosSAP Controller cargado');
    
    // Evento change para el selector de organización
    $('#organizacion').on('change', function() {
        var org = $(this).val();
        console.log('Organización seleccionada:', org);
        
        // Actualizar oficinas según organización
        actualizarOficinas(org);
        
        // Cargar centros de costo en el select
        cargarCentrosCostoSelect(org);
    });
    
    // Evento change para el selector de oficina
    $('#oficina').on('change', function() {
        var oficina = $(this).val();
        console.log('Oficina seleccionada:', oficina);
        
        // Filtrar centros de costo según la oficina
        filtrarCentrosCostoSelectPorOficina(oficina);
    });
    
    
    // Evento change para el selector de centro de costo
    $('#centro_costo').on('change', function() {
        var centro = $(this).val();
        console.log('Centro de costo seleccionado:', centro);
        
        // Cargar cuentas según centro de costo
        cargarCuentasSelect(centro);
    });
    
    // Evento change para el selector de cuenta
    $('#cuenta').on('change', function() {
        var cuenta = $(this).val();
        console.log('Cuenta seleccionada:', cuenta);
    });
});

/**
 * Función para actualizar las oficinas según la organización seleccionada
 */
function actualizarOficinas(org){
    var oficinasHtml = '<option value="0">Todas</option>';
    
    if(org == '0') {
        // Todas las oficinas
        oficinasHtml += '<option value="1100">1100 MONTERIA</option>';
        oficinasHtml += '<option value="1200">1200 CARTAGENA</option>';
        oficinasHtml += '<option value="2100">2100 MEDELLIN</option>';
        oficinasHtml += '<option value="2200">2200 BOGOTA</option>';
        oficinasHtml += '<option value="2300">2300 CALI</option>';
        oficinasHtml += '<option value="2400">2400 BQUILLA</option>';
    } else if(org == '1') {
        // Solo oficinas de 1000
        oficinasHtml += '<option value="1100">1100 MONTERIA</option>';
        oficinasHtml += '<option value="1200">1200 CARTAGENA</option>';
    } else if(org == '2') {
        // Solo oficinas de 2000
        oficinasHtml += '<option value="2100">2100 MEDELLIN</option>';
        oficinasHtml += '<option value="2200">2200 BOGOTA</option>';
        oficinasHtml += '<option value="2300">2300 CALI</option>';
        oficinasHtml += '<option value="2400">2400 BQUILLA</option>';
    }
    
    $('#oficina').html(oficinasHtml);
}

/**
 * Función para filtrar centros de costo en el select según la oficina seleccionada
 */
function filtrarCentrosCostoSelectPorOficina(oficina){
    // Definir centros por oficina
    var centrosPorOficina = {
        '1100': ['1V002','1V006','1V007','1V008','1A009','1A010','1A018','1A016'],
        '1200': ['1V003','1V009','1V010','1V011','1V024','1V025','1V026','1V033'],
        '2100': ['2A013','2V007','2V008','2V009','2A009','2A010'],
        '2200': ['2V016','2V010','2V011','2V012','2V013','2V020','2V018'],
        '2300': ['2CA02','2CA18','2CA16','2CA14','2CA15','2CA09','2CA10','2CA06'],
        '2400': ['2V032','2V046','2V037','2V031','2V039','2V033','2V040','2V038']
    };
    
    // Si es "Todas" (0), mostrar todos los centros
    if(oficina == '0') {
        $('#centro_costo option').not('[value="todos"]').show();
    } else {
        // Obtener centros de la oficina seleccionada
        var centrosOficina = centrosPorOficina[oficina] || [];
        
        // Filtrar opciones del select
        $('#centro_costo option').not('[value="todos"]').each(function(){
            var centro = $(this).val();
            
            if(centrosOficina.includes(centro)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        
        // Resetear a "Todos" si la opción seleccionada quedó oculta
        if($('#centro_costo option:selected').is(':hidden')){
            $('#centro_costo').val('todos');
        }
    }
}

/**
 * Función para mostrar loading con Bootstrap 5.3
 */
function mostrarCargando(texto){
    // Crear overlay con spinner de Bootstrap
    var loadingHtml = '<div id="loading-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">' +
                      '<div class="text-center">' +
                      '<div class="spinner-border text-light" role="status" style="width: 4rem; height: 4rem;">' +
                      '<span class="visually-hidden">Cargando...</span>' +
                      '</div>' +
                      '<div class="mt-3 text-white fs-5">' +
                      '<i class="bi bi-hourglass-split"></i> ' + texto +
                      '</div>' +
                      '</div>' +
                      '</div>';
    
    $('body').append(loadingHtml);
    $(".form-control, .form-select, .btn").prop("disabled", true);
}

/**
 * Función para ocultar loading
 */
function ocultarCargando(){
    $('#loading-overlay').remove();
    $(".form-control, .form-select, .btn").prop("disabled", false);
}

/**
 * Función principal para consultar presupuesto
 */
function ConsultarPresupuesto(){
    // Validar campos
    if(!$("#organizacion").val()){
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe seleccionar una organización'
        });
        return false;
    }
    if(!$("#anio").val()){
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe seleccionar un año'
        });
        return false;
    }
    if(!$("#periodo_inicial").val()){
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe seleccionar el periodo inicial'
        });
        return false;
    }
    if(!$("#periodo_final").val()){
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe seleccionar el periodo final'
        });
        return false;
    }
    
    // Validar que periodo inicial sea menor o igual al final
    var periodoInicial = parseInt($("#periodo_inicial").val());
    var periodoFinal = parseInt($("#periodo_final").val());
    
    if(periodoInicial > periodoFinal){
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'El periodo inicial no puede ser mayor que el periodo final'
        });
        return false;
    }
    
    // Obtener centro seleccionado del select
    var centroSeleccionado = $('#centro_costo').val();
    console.log('Centro a enviar en AJAX:', centroSeleccionado);
    
    // Obtener cuenta seleccionada del select
    var cuentaSeleccionada = $('#cuenta').val();
    console.log('Cuenta a enviar en AJAX:', cuentaSeleccionada);
    
    // Obtener estado de ejecución seleccionado
    var estadoEjecucion = $('#estado_ejecucion').val();
    console.log('Estado ejecución a enviar en AJAX:', estadoEjecucion);
    
    // Realizar petición AJAX
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/PresupuestoGastosSAP.php",
        async: true,
        dataType: "json",
        beforeSend: function(){
            mostrarCargando('CARGANDO INFORMACIÓN...');  
        },
        data: {
            op: 'ConsultarPresupuesto',
            organizacion: $("#organizacion").val(),
            anio: $("#anio").val(),
            periodo_inicial: $("#periodo_inicial").val(),
            periodo_final: $("#periodo_final").val(),
            centro: centroSeleccionado || '',
            oficina: $("#oficina").val() || '0',
            cuenta: cuentaSeleccionada || 'todas',
            estado_ejecucion: estadoEjecucion || 'todos'
        },
        success: function(data){
            ocultarCargando();
            
            if(data.success){
                // Mostrar resultados
                MostrarResultados(data.data);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.error || 'Error al consultar los datos'
                });
            }
        },
        error: function(xhr, status, error){
            ocultarCargando();
            console.error('Error AJAX:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al procesar la solicitud'
            });
        }
    });
}

/**
 * Función para mostrar los resultados
 */
function MostrarResultados(data){
    var orgTexto = data.organizacion == '0' ? 'Todos' : (data.organizacion == '1' ? '1000' : '2000');
    var periodoInicial = parseInt(data.periodo_inicial);
    var periodoFinal = parseInt(data.periodo_final);
    
    // Obtener información de centro de costo seleccionado
    var centroTexto = 'Todos';
    if (data.centro && data.centro !== 'todos' && data.centro !== '' && data.centro !== null) {
        var centroOption = $('#centro_costo option[value="' + data.centro + '"]');
        centroTexto = centroOption.length > 0 ? centroOption.text() : data.centro;
    }
    
    // Obtener información de cuenta seleccionada
    var cuentaTexto = 'Todas';
    if (data.cuenta && data.cuenta !== 'todas' && data.cuenta !== '' && data.cuenta !== null) {
        var cuentaOption = $('#cuenta option[value="' + data.cuenta + '"]');
        cuentaTexto = cuentaOption.length > 0 ? cuentaOption.text() : data.cuenta;
    }
    
    // Información de filtros aplicados
    var infoHtml = '<div class="alert alert-info mb-3">' +
                   '<strong>Filtros aplicados:</strong><br>' +
                   '<i class="bi bi-building"></i> Organización: ' + orgTexto + ' | ' +
                   '<i class="bi bi-calendar-event"></i> Año: ' + data.anio + ' | ' +
                   '<i class="bi bi-calendar-range"></i> Periodos: ' + periodoInicial + ' - ' + periodoFinal + '<br>' +
                   '<i class="bi bi-diagram-3"></i> Centro de Costo: ' + centroTexto + ' | ' +
                   '<i class="bi bi-cash-coin"></i> Cuenta: ' + cuentaTexto +
                   '</div>';
    
    // Si hay registros, mostrar tabla
    if(data.registros && data.registros.length > 0){
        var tablaHtml = '<div class="table-responsive">' +
                        '<table class="table table-striped table-hover table-bordered table-sm">' +
                        '<thead class="table-success">' +
                        '<tr>' +
                        '<th rowspan="2">Centro</th>' +
                        '<th rowspan="2">Cuenta</th>' +
                        '<th rowspan="2" class="text-end">GASTO</th>' +
                        '<th rowspan="2" class="text-end">PRESUPUESTO</th>' +
                        '<th rowspan="2" class="text-end">PRESUP. AJUSTADO</th>' +
                        '<th colspan="2" class="text-center">DESVIACIÓN BASE</th>' +
                        '<th colspan="2" class="text-center">DESVIACIÓN AJUSTADA</th>' +
                        '</tr>' +
                        '<tr>' +
                        '<th class="text-end">Valor</th>' +
                        '<th class="text-end">%</th>' +
                        '<th class="text-end">Valor</th>' +
                        '<th class="text-end">%</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>';
        
        // Recorrer registros y calcular suma total
        var sumaTotal = 0;
        var sumaPTotal = 0;
        var sumaPAjustado = 0;
        var sumaVarAbsoluta = 0;
        var sumaDesviacionBase = 0;
        var sumaDesviacionAjustada = 0;
        
        data.registros.forEach(function(registro){
            var gasto = parseFloat(registro.TOTAL) || 0;
            var presupuesto = parseFloat(registro.PTOTAL) || 0;
            var presupuestoAjustado = parseFloat(registro.PAJUSTADO) || presupuesto; // Si no hay ajustado, usar el presupuesto inicial
            sumaTotal += gasto;
            sumaPTotal += presupuesto;
            sumaPAjustado += presupuestoAjustado;
            
            // Calcular indicador de ejecución (GASTO / PRESUPUESTO * 100)
            var indEjecucion = presupuesto !== 0 ? (gasto / presupuesto) * 100 : 0;
            
            // Calcular desviación base
            // Valor: Ejecutado - Presupuesto inicial
            var desviacionBaseValor = gasto - presupuesto;
            // Porcentaje: ((Ejecutado - Presupuesto inicial) / Presupuesto inicial) × 100
            var desviacionBasePorcentaje = presupuesto !== 0 ? ((gasto - presupuesto) / presupuesto) * 100 : 0;
            sumaDesviacionBase += desviacionBaseValor;
            
            // Calcular desviación ajustada
            // Valor: Ejecutado - Presupuesto ajustado
            var desviacionAjustadaValor = gasto - presupuestoAjustado;
            // Porcentaje: ((Ejecutado - Presupuesto ajustado) / Presupuesto ajustado) × 100
            var desviacionAjustadaPorcentaje = presupuestoAjustado !== 0 ? ((gasto - presupuestoAjustado) / presupuestoAjustado) * 100 : 0;
            sumaDesviacionAjustada += desviacionAjustadaValor;
            
            var centro = registro.CENTRO || '';
            var cuentaDescripcion = (registro.CUENTA || '');
            if(registro.DESCRIPCION) {
                cuentaDescripcion += ' - ' + registro.DESCRIPCION;
            }
            
            // Verificar si hay ajuste aprobado (presupuesto diferente de presupuesto ajustado, puede ser + o -)
            var tieneAjusteAprobado = Math.abs(presupuesto - presupuestoAjustado) > 0.01;
            var iconoAprobacion = tieneAjusteAprobado ? 
                '<i class="bi bi-check-circle-fill text-success" title="Ajuste de presupuesto aprobado por Gerente Administrativo" style="cursor: help;"></i> ' : '';
            
            // Determinar color para desviación base (positivo = sobregasto = rojo, negativo = ahorro = verde)
            var colorDesviacionBase = desviacionBaseValor > 0 ? 'text-danger' : 'text-success';
            
            // Determinar color para desviación ajustada (positivo = sobregasto = rojo, negativo = ahorro = verde)
            var colorDesviacionAjustada = desviacionAjustadaValor > 0 ? 'text-danger' : 'text-success';
            
            tablaHtml += '<tr>' +
                        '<td>' + iconoAprobacion + centro + '</td>' +
                        '<td>' + cuentaDescripcion + '</td>' +
                        '<td class="text-end"><strong>' + formatearNumero(gasto) + '</strong></td>' +
                        '<td class="text-end">' + formatearNumero(presupuesto) + '</td>' +
                        '<td class="text-end">' + formatearNumero(presupuestoAjustado) + '</td>' +
                        '<td class="text-end ' + colorDesviacionBase + '">' + formatearNumero(desviacionBaseValor) + '</td>' +
                        '<td class="text-end ' + colorDesviacionBase + '">' + formatearNumero(desviacionBasePorcentaje) + '%</td>' +
                        '<td class="text-end ' + colorDesviacionAjustada + '">' + formatearNumero(desviacionAjustadaValor) + '</td>' +
                        '<td class="text-end ' + colorDesviacionAjustada + '">' + formatearNumero(desviacionAjustadaPorcentaje) + '%</td>' +
                        '</tr>';
        });
        
        // Calcular desviación base total
        var desviacionBasePorcentajeTotal = sumaPTotal !== 0 ? ((sumaTotal - sumaPTotal) / sumaPTotal) * 100 : 0;
        var colorDesviacionBaseTotal = sumaDesviacionBase > 0 ? 'text-danger' : 'text-success';
        
        // Calcular desviación ajustada total
        var desviacionAjustadaPorcentajeTotal = sumaPAjustado !== 0 ? ((sumaTotal - sumaPAjustado) / sumaPAjustado) * 100 : 0;
        var colorDesviacionAjustadaTotal = sumaDesviacionAjustada > 0 ? 'text-danger' : 'text-success';
        
        // Agregar fila de totales
        tablaHtml += '<tr class="table-primary">' +
                    '<td colspan="2"><strong>TOTAL</strong></td>' +
                    '<td class="text-end"><strong>' + formatearNumero(sumaTotal) + '</strong></td>' +
                    '<td class="text-end"><strong>' + formatearNumero(sumaPTotal) + '</strong></td>' +
                    '<td class="text-end"><strong>' + formatearNumero(sumaPAjustado) + '</strong></td>' +
                    '<td class="text-end ' + colorDesviacionBaseTotal + '"><strong>' + formatearNumero(sumaDesviacionBase) + '</strong></td>' +
                    '<td class="text-end ' + colorDesviacionBaseTotal + '"><strong>' + formatearNumero(desviacionBasePorcentajeTotal) + '%</strong></td>' +
                    '<td class="text-end ' + colorDesviacionAjustadaTotal + '"><strong>' + formatearNumero(sumaDesviacionAjustada) + '</strong></td>' +
                    '<td class="text-end ' + colorDesviacionAjustadaTotal + '"><strong>' + formatearNumero(desviacionAjustadaPorcentajeTotal) + '%</strong></td>' +
                    '</tr>';
        
        tablaHtml += '</tbody></table></div>' +
                     '<div class="d-grid gap-2 mt-3">' +
                     '<button class="btn btn-success" onclick="ExportarExcel()">' +
                     '<i class="bi bi-file-earmark-excel"></i> Exportar a Excel' +
                     '</button>' +
                     '</div>';
        
        $("#presupuesto-contenido").html(infoHtml + tablaHtml);
    } else {
        $("#presupuesto-contenido").html(infoHtml + '<div class="alert alert-warning">' +
                                        '<i class="bi bi-exclamation-triangle"></i> No se encontraron registros con los filtros seleccionados' +
                                        '</div>');
    }
}

/**
 * Función para formatear números
 */
function formatearNumero(numero){
    return new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(numero);
}

/**
 * Función para exportar a Excel
 */
function ExportarExcel(){
    if($("#presupuesto-contenido").html() != '' && $("#presupuesto-contenido table").length > 0){
        window.open('data:application/vnd.ms-excel,' + encodeURIComponent($("#presupuesto-contenido").html()));
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Oops..!',
            text: 'No hay nada que exportar'
        });
    }
}

/**
 * Función para cargar centros de costo en el select desde SAP HANA
 */
function cargarCentrosCostoSelect(organizacion){
    $.ajax({
        type: "POST",
        url: "../models/PresupuestoGastosSAP.php",
        dataType: "json",
        data: {
            op: 'ObtenerCentrosCosto',
            organizacion: organizacion == '1' ? '1000' : (organizacion == '2' ? '2000' : '0')
        },
        beforeSend: function(){
            $('#centro_costo').html('<option value="todos">Cargando...</option>');
            $('#cuenta').html('<option value="todas">Todas</option>');
        },
        success: function(data){
            if(data.success && data.centros && data.centros.length > 0){
                console.log('Centros cargados:', data.centros.length);
                var html = '<option value="todos" selected>Todos</option>';
                
                // Filtrar centros según la organización
                data.centros.forEach(function(centro){
                    var incluir = false;
                    var primerCaracter = centro.CENTRO.substring(0, 1);
                    
                    if(organizacion == '0') {
                        // Mostrar todos
                        incluir = true;
                    } else if(organizacion == '1' && primerCaracter === '1') {
                        // Solo MULTIDROGAS (1000)
                        incluir = true;
                    } else if(organizacion == '2' && primerCaracter === '2') {
                        // Solo ROMA (2000)
                        incluir = true;
                    }
                    
                    if(incluir) {
                        html += '<option value="' + centro.CENTRO + '">' + centro.CENTRO + ' - ' + centro.DESCRIPCION + '</option>';
                    }
                });
                
                $('#centro_costo').html(html);
                console.log('Select de centros actualizado');
                
                // Cargar cuentas para "Todos" por defecto
                cargarCuentasSelect('todos');
            } else {
                console.log('No se encontraron centros o array vacío');
                $('#centro_costo').html('<option value="todos">Todos</option>');
                $('#cuenta').html('<option value="todas">Todas</option>');
            }
        },
        error: function(){
            $('#centro_costo').html('<option value="todos">Todos</option>');
            $('#cuenta').html('<option value="todas">Todas</option>');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al cargar centros de costo',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
}

/**
 * Función para cargar cuentas en el select según el centro de costo
 */
function cargarCuentasSelect(centro){
    var organizacion = $('#organizacion').val();
    var orgSAP = organizacion == '1' ? '1000' : (organizacion == '2' ? '2000' : '0');
    
    $.ajax({
        type: "POST",
        url: "../models/PresupuestoGastosSAP.php",
        dataType: "json",
        data: {
            op: 'ObtenerCuentas',
            organizacion: orgSAP,
            centro: centro
        },
        beforeSend: function(){
            $('#cuenta').html('<option value="todas">Cargando...</option>');
        },
        success: function(data){
            if(data.success && data.cuentas && data.cuentas.length > 0){
                console.log('Cuentas cargadas:', data.cuentas.length);
                var html = '<option value="todas" selected>Todas</option>';
                
                data.cuentas.forEach(function(cuenta){
                    html += '<option value="' + cuenta.CUENTA + '">' + cuenta.CUENTA + ' - ' + cuenta.DESCRIPCION + '</option>';
                });
                
                $('#cuenta').html(html);
                console.log('Select de cuentas actualizado');
            } else {
                console.log('No se encontraron cuentas o array vacío');
                $('#cuenta').html('<option value="todas">Todas</option>');
            }
        },
        error: function(){
            $('#cuenta').html('<option value="todas">Todas</option>');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al cargar cuentas',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
}

// ============================================
// FUNCIONES DE AUTORIZACIONES
// ============================================

const idRol = parseInt($('#Rol').val());

// FUNCIÓN CONFIRM ACCIONES
const confirmAlert = async (title, text) => {
    const result = await Swal.fire({
        title: `${title}`,
        text: `${text}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
    });
    return result;
}

// TEMPLATES TDS AUTORIZACIONES
const templateTds = (item, sw) => {
    const presupuesto = parseFloat(item.PRESUPUESTO) || 0;
    const ejecutado = parseFloat(item.EJECUTADO) || 0;
    const sobregasto = ejecutado - presupuesto;
    // Si presupuesto es 0 y hay ejecutado, es 100% sobregasto (nivel 2)
    const porcentajeSobregasto = presupuesto > 0 ? (sobregasto / presupuesto) * 100 : (ejecutado > 0 ? 100 : 0);
    const montoAprobado = sobregasto > 0 ? sobregasto : 0;
    
    // Determinar color y nivel según porcentaje
    // Nivel 2 si sobregasto > 20% O si presupuesto es 0 con ejecutado
    const esNivel2 = porcentajeSobregasto > 20 || (presupuesto === 0 && ejecutado > 0);
    let colorClass = '';
    let nivelTexto = '';
    if (!esNivel2) {
        colorClass = 'text-success';
        nivelTexto = 'Gerente Administrativo (≤20%)';
    } else {
        colorClass = 'text-danger';
        nivelTexto = 'Gerencia General (>20%)';
    }
    
    // Botón para ver soporte (solo en historial si existe)
    let botonSoporte = '-';
    if (sw === 2 && item.SOPORTE) {
        botonSoporte = `<button class="btn btn-outline-info btn-sm btn-ver-soporte" data-soporte="${item.SOPORTE}" 
        style="padding: 2px 6px;" title="Ver Soporte"><i class="fa-solid fa-file-pdf"></i></button>`;
    }
    
    // Template para Autorizaciones Pendientes (sw === 1)
    if (sw === 1) {
        return `
<tr>
    <td class="size-14 vertical no-wrap">${item.LOG_ID}</td>
    <td class="size-14 vertical no-wrap">${item.MANDT}</td>
    <td class="size-14 vertical no-wrap">${item.KOSTL}</td>
    <td class="size-14 vertical no-wrap">${item.HKONT}</td>
    <td class="size-13 vertical no-wrap">${item.ESTADO}</td>
    <td class="size-14 vertical no-wrap">${item.ERDAT}</td>
    <td class="size-14 vertical no-wrap">${item.ERZET}</td>
    <td class="size-13 vertical no-wrap">${item.ERNAM}</td>
    <td class="size-14 vertical no-wrap">${item.BUKRS}</td>
    <td class="size-14 vertical no-wrap text-end">${presupuesto.toLocaleString('es-CO')}</td>
    <td class="size-14 vertical no-wrap text-end">${ejecutado.toLocaleString('es-CO')}</td>
    <td class="size-13 vertical no-wrap text-center ${colorClass}"><strong>${porcentajeSobregasto.toFixed(2)}%</strong></td>
    <td class="text-center">
        <button class="btn btn-outline-primary btn-sm btn-actualizar" data-id="${item.LOG_ID}" 
        style="padding: 2px 6px;" title="Autorizar"><i class="fa-solid fa-check"></i></button>
        <button class="btn btn-outline-danger btn-sm btn-rechazar" data-id="${item.LOG_ID}" 
        style="padding: 2px 6px;" title="Rechazar"><i class="fa-solid fa-times"></i></button>
    </td>
</tr>`;
    }
    
    // Template para Historial (sw === 2)
    // Calcular días entre fecha solicitud y aprobación
    let diasDiferencia = '-';
    if (item.ERDAT && item.FECHA_AUTORIZA) {
        const fechaSolicitud = new Date(item.ERDAT.replace(/(\d{4})(\d{2})(\d{2})/, '$1-$2-$3'));
        const fechaAprobacion = new Date(item.FECHA_AUTORIZA);
        if (!isNaN(fechaSolicitud) && !isNaN(fechaAprobacion)) {
            const diffTime = Math.abs(fechaAprobacion - fechaSolicitud);
            diasDiferencia = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        }
    }
    
    // Botón para ver justificación
    let botonJustificacion = '-';
    if (item.NOTA && item.NOTA.trim() !== '') {
        botonJustificacion = `<button class="btn btn-outline-secondary btn-sm btn-ver-nota" data-nota="${item.NOTA.replace(/"/g, '&quot;')}" 
        style="padding: 2px 6px;" title="Ver Justificación"><i class="fa-solid fa-comment-dots"></i></button>`;
    }
    
    // Estado con badge de color
    let estadoBadge = '-';
    let estadoColor = 'secondary';
    let estadoTexto = item.ESTADO || '-';
    
    if (item.ESTADO === 'P') {
        estadoColor = 'warning';
        estadoTexto = 'Pendiente';
    } else if (item.ESTADO === 'A') {
        estadoColor = 'success';
        estadoTexto = 'Aprobado';
    } else if (item.ESTADO === 'U') {
        estadoColor = 'info';
        estadoTexto = 'Utilizado';
    } else if (item.ESTADO === 'R') {
        estadoColor = 'danger';
        estadoTexto = 'Rechazado';
    }
    
    estadoBadge = `<span class="badge bg-${estadoColor}">${estadoTexto}</span>`;
    
    return `
<tr>
    <td class="size-14 vertical no-wrap">${item.LOG_ID}</td>
    <td class="size-14 vertical no-wrap text-center">${estadoBadge}</td>
    <td class="size-14 vertical no-wrap">${item.KOSTL}</td>
    <td class="size-14 vertical no-wrap">${item.HKONT}</td>
    <td class="size-13 vertical no-wrap">${nivelTexto}</td>
    <td class="size-13 vertical no-wrap">${item.USUARIO_AUTORIZA || '-'}</td>
    <td class="size-14 vertical no-wrap">${item.ERDAT || '-'}</td>
    <td class="size-14 vertical no-wrap">${item.FECHA_AUTORIZA || '-'}</td>
    <td class="size-14 vertical no-wrap text-center">${diasDiferencia}</td>
    <td class="size-14 vertical no-wrap text-end">${presupuesto.toLocaleString('es-CO')}</td>
    <td class="size-14 vertical no-wrap text-end">${ejecutado.toLocaleString('es-CO')}</td>
    <td class="size-14 vertical no-wrap text-end ${colorClass}">${montoAprobado.toLocaleString('es-CO')}</td>
    <td class="size-13 vertical no-wrap text-center ${colorClass}"><strong>${porcentajeSobregasto.toFixed(2)}%</strong></td>
    <td class="text-center">${botonSoporte}</td>
    <td class="text-center">${botonJustificacion}</td>
</tr>`;
};

// FUNCIÓN OBTENER AUTORIZACIONES PENDIENTES
const getAutorizacionesPendientes = async () => {
    try {
        const sociedad = $('#filtroSociedadPendientes').val() || '';
        const fechaDesde = $('#filtroFechaDesdePendientes').val() || '';
        const fechaHasta = $('#filtroFechaHastaPendientes').val() || '';
        
        const params = new URLSearchParams({
            op: 'G_AUTORIZACIONES_PENDIENTES',
            sociedad: sociedad,
            fechaDesde: fechaDesde,
            fechaHasta: fechaHasta
        });
        
        const response = await fetch('../models/PresupuestoGastosSAP.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: params.toString()
        });
        const data = await response.json();

        if (data.data && data.data.length) {
            let elementos = ``;
            data.data.forEach(item => elementos += templateTds(item, 1));
            $('#tablaAutorizaciones tbody').html(elementos);
        } else {
            const msgHtml = `<tr><td colspan="13" class="lead text-center">No hay datos disponibles</td></tr>`;
            $('#tablaAutorizaciones tbody').html(msgHtml);
        }

        $('#tablaAutorizaciones').on('click', '.btn-actualizar', async function () {
            if (idRol === 1 || idRol === 73 || idRol === 26) {
                const idAutorizar = $(this).attr('data-id');
                console.log('[AUTORIZACIONES] Click autorizar. idRol=', idRol, 'LOG_ID=', idAutorizar);
                
                try {
                    // Obtener datos del item desde la fila de la tabla
                    const $row = $(this).closest('tr');
                    const presupuestoText = $row.find('td').eq(9).text().replace(/,/g, '');
                    const ejecutadoText = $row.find('td').eq(10).text().replace(/,/g, '');
                    const presupuesto = parseFloat(presupuestoText) || 0;
                    const ejecutado = parseFloat(ejecutadoText) || 0;
                    const sobregasto = ejecutado - presupuesto;
                    // Si presupuesto es 0 y hay ejecutado, es 100% sobregasto (nivel 2)
                    const porcentajeSobregasto = presupuesto > 0 ? (sobregasto / presupuesto) * 100 : (ejecutado > 0 ? 100 : 0);
                    
                    // Determinar nivel de autorización: nivel 2 si sobregasto > 20% O si presupuesto es 0 con ejecutado
                    const esNivel2 = porcentajeSobregasto > 20 || (presupuesto === 0 && ejecutado > 0);
                    const nivelTexto = esNivel2 ? 'Nivel 2 (>20% - Gerencia General)' : 'Nivel 1 (≤20% - Gerente Administrativo)';
                    
                    console.log('[AUTORIZACIONES] Presupuesto:', presupuesto, 'Ejecutado:', ejecutado, 'Sobregasto %:', porcentajeSobregasto.toFixed(2), 'Nivel:', nivelTexto);
                    
                    let file = null;
                    
                    // Solo pedir archivo si es nivel 2
                    if (esNivel2) {
                        console.log('[AUTORIZACIONES] Nivel 2 detectado. Solicitando archivo de soporte...');
                        const result = await Swal.fire({
                            title: 'Adjuntar Soporte de Autorización',
                            icon: 'info',
                            html: `
                                <div style="text-align: left; padding: 15px;">
                                    <p><strong>LOG_ID:</strong> ${idAutorizar}</p>
                                    <p class="text-danger"><strong>${nivelTexto}</strong></p>
                                    <p class="text-muted" style="margin-bottom: 20px;"><small>Sobregasto: ${porcentajeSobregasto.toFixed(2)}% - Requiere soporte de Gerencia General</small></p>
                                    
                                    <label for="swal-input-file" style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">
                                        Seleccione el archivo de soporte:
                                    </label>
                                    <input type="file" id="swal-input-file" accept=".pdf,.jpg,.jpeg,.png" 
                                           style="display: block; width: 100%; padding: 12px; border: 2px solid #4CAF50; border-radius: 6px; font-size: 14px; background-color: #f9f9f9; cursor: pointer;">
                                    <p style="margin-top: 10px; font-size: 13px; color: #666;">
                                        <i class="fa fa-info-circle"></i> Formatos: PDF, JPG, JPEG, PNG (Máx. 5MB)
                                    </p>
                                </div>
                            `,
                            width: '550px',
                            focusConfirm: false,
                            showCancelButton: true,
                            confirmButtonText: 'Continuar <i class="fa fa-arrow-right"></i>',
                            cancelButtonText: 'Cancelar',
                            confirmButtonColor: '#28a745',
                            preConfirm: () => {
                                const fileInput = document.getElementById('swal-input-file');
                                const file = fileInput ? fileInput.files[0] : null;
                                
                                if (!file) {
                                    Swal.showValidationMessage('Debe seleccionar un archivo');
                                    return false;
                                }
                                
                                const ext = file.name.split('.').pop().toLowerCase();
                                if (!['pdf', 'jpg', 'jpeg', 'png'].includes(ext)) {
                                    Swal.showValidationMessage('Solo se permiten archivos PDF, JPG, JPEG o PNG');
                                    return false;
                                }
                                
                                if (file.size > 5 * 1024 * 1024) {
                                    Swal.showValidationMessage('El archivo no debe superar 5MB');
                                    return false;
                                }
                                
                                return file;
                            }
                        });
                        
                        file = result.value;
                        console.log('[AUTORIZACIONES] Archivo seleccionado:', file ? file.name : 'cancelado');
                        if (!file) return; // Usuario canceló
                    } else {
                        console.log('[AUTORIZACIONES] Nivel 1 detectado. No se requiere archivo de soporte.');
                    }

                    // Solicitar justificación (para ambos niveles)
                    console.log('[AUTORIZACIONES] Solicitando justificación...');
                    const htmlJustificacion = esNivel2 ? `
                        <div style="text-align: left; padding: 15px;">
                            <p><strong>Archivo seleccionado:</strong> ${file.name}</p>
                            <p style="margin-bottom: 20px; color: #666;"><small>Tamaño: ${(file.size / 1024).toFixed(2)} KB</small></p>
                            
                            <label for="swal-justificacion" style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">
                                Justificación de la aprobación (opcional):
                            </label>
                            <textarea id="swal-justificacion" 
                                      placeholder="Ingrese la justificación de la aprobación..." 
                                      style="width: 100%; height: 100px; padding: 12px; border: 1px solid #d9d9d9; border-radius: 6px; font-size: 14px; resize: vertical;"></textarea>
                        </div>
                    ` : `
                        <div style="text-align: left; padding: 15px;">
                            <p><strong>LOG_ID:</strong> ${idAutorizar}</p>
                            <p class="text-success"><strong>${nivelTexto}</strong></p>
                            <p style="margin-bottom: 20px; color: #666;"><small>Sobregasto: ${porcentajeSobregasto.toFixed(2)}% - No requiere soporte adicional</small></p>
                            
                            <label for="swal-justificacion" style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">
                                Justificación de la aprobación (opcional):
                            </label>
                            <textarea id="swal-justificacion" 
                                      placeholder="Ingrese la justificación de la aprobación..." 
                                      style="width: 100%; height: 100px; padding: 12px; border: 1px solid #d9d9d9; border-radius: 6px; font-size: 14px; resize: vertical;"></textarea>
                        </div>
                    `;
                    
                    const { value: justificacion } = await Swal.fire({
                        title: 'Justificación de Aprobación',
                        html: htmlJustificacion,
                        width: '550px',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#d33',
                        confirmButtonText: '<i class="fa fa-check"></i> Autorizar',
                        cancelButtonText: 'Cancelar',
                        preConfirm: () => {
                            const el = document.getElementById('swal-justificacion');
                            return el ? el.value : '';
                        }
                    });
                    
                    console.log('[AUTORIZACIONES] Justificación:', justificacion);
                    if (justificacion === undefined) return; // Usuario canceló

                    // Enviar al servidor
                    Swal.fire({
                        title: 'Procesando...',
                        html: esNivel2 ? 'Subiendo archivo y autorizando item' : 'Autorizando item',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const formData = new FormData();
                    formData.append('op', esNivel2 ? 'U_AUTORIZACION_NIVEL2' : 'U_AUTORIZACION');
                    formData.append('idAutorizar', idAutorizar);
                    if (esNivel2 && file) {
                        formData.append('soporte', file);
                    }
                    formData.append('nota', justificacion || '');

                    console.log('[AUTORIZACIONES] Enviando POST', esNivel2 ? 'U_AUTORIZACION_NIVEL2' : 'U_AUTORIZACION');
                    const response = await fetch('../models/PresupuestoGastosSAP.php', {
                        method: 'POST',
                        body: formData
                    });

                    const resp = await response.json();
                    console.log('[AUTORIZACIONES] Respuesta:', resp);

                    if (resp.ok) {
                        const mensajeExito = esNivel2 ? `${resp.msg}<br><small>Archivo: ${file.name}</small>` : resp.msg;
                        Swal.fire({
                            icon: "success",
                            title: "Excelente",
                            html: mensajeExito,
                            timer: 3000
                        });
                        getAutorizacionesPendientes();
                        getAutorizaciones();
                    } else {
                        Swal.fire("Error", resp.msg || "Error al autorizar el item", "error");
                    }
                } catch (e) {
                    console.error('[AUTORIZACIONES] Error en flujo autorizar:', e);
                    Swal.fire('Error', 'Error en el flujo de autorización. Revise consola.', 'error');
                }
            } else {
                Swal.fire("Acceso Denegado", "No tiene permisos para autorizar items", "error");
            }
        });

        // Evento click para RECHAZAR
        $('#tablaAutorizaciones').on('click', '.btn-rechazar', async function () {
            if (idRol === 1 || idRol === 73 || idRol === 26) {
                const idRechazar = $(this).attr('data-id');
                console.log('[AUTORIZACIONES] Click rechazar. idRol=', idRol, 'LOG_ID=', idRechazar);
                
                const { value: justificacion } = await Swal.fire({
                    title: 'Rechazar Solicitud',
                    html: `
                        <div style="text-align: left; padding: 15px;">
                            <p><strong>LOG_ID:</strong> ${idRechazar}</p>
                            <p class="text-danger" style="margin-bottom: 20px;"><strong>¿Está seguro de rechazar esta solicitud?</strong></p>
                            
                            <label for="swal-justificacion-rechazo" style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">
                                Motivo del rechazo (requerido):
                            </label>
                            <textarea id="swal-justificacion-rechazo" 
                                      placeholder="Ingrese el motivo del rechazo..." 
                                      style="width: 100%; height: 100px; padding: 12px; border: 1px solid #d9d9d9; border-radius: 6px; font-size: 14px; resize: vertical;"></textarea>
                        </div>
                    `,
                    width: '550px',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="fa fa-times"></i> Rechazar',
                    cancelButtonText: 'Cancelar',
                    preConfirm: () => {
                        const el = document.getElementById('swal-justificacion-rechazo');
                        const valor = el ? el.value.trim() : '';
                        if (!valor) {
                            Swal.showValidationMessage('Debe ingresar el motivo del rechazo');
                            return false;
                        }
                        return valor;
                    }
                });
                
                if (!justificacion) return; // Usuario canceló
                
                Swal.fire({
                    title: 'Procesando...',
                    html: 'Rechazando solicitud',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                try {
                    const response = await fetch('../models/PresupuestoGastosSAP.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: `op=U_RECHAZAR&idRechazar=${encodeURIComponent(idRechazar)}&nota=${encodeURIComponent(justificacion)}`
                    });

                    const resp = await response.json();
                    console.log('[AUTORIZACIONES] Respuesta rechazo:', resp);

                    if (resp.ok) {
                        Swal.fire({
                            icon: "success",
                            title: "Rechazado",
                            text: resp.msg,
                            timer: 3000
                        });
                        getAutorizacionesPendientes();
                        getAutorizaciones();
                    } else {
                        Swal.fire("Error", resp.msg || "Error al rechazar el item", "error");
                    }
                } catch (e) {
                    console.error('[AUTORIZACIONES] Error en flujo rechazar:', e);
                    Swal.fire('Error', 'Error en el flujo de rechazo. Revise consola.', 'error');
                }
            } else {
                Swal.fire("Acceso Denegado", "No tiene permisos para rechazar items", "error");
            }
        });
    } catch (error) {
        console.log(error);
    }
}

// FUNCIÓN OBTENER AUTORIZACIONES
const getAutorizaciones = async () => {
    try {
        const estado = $('#filtroEstadoHistorial').val() || 'A';
        const centro = ($('#filtroCentroHistorial').val() || '').toUpperCase();
        const cuenta = ($('#filtroCuentaHistorial').val() || '').toUpperCase();
        const fechaDesde = $('#filtroFechaDesde').val() || '';
        const fechaHasta = $('#filtroFechaHasta').val() || '';
        
        const params = new URLSearchParams({
            op: 'G_AUTORIZACIONES',
            estado: estado,
            centro: centro,
            cuenta: cuenta,
            fechaDesde: fechaDesde,
            fechaHasta: fechaHasta
        });
        
        const response = await fetch('../models/PresupuestoGastosSAP.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: params.toString()
        });
        const data = await response.json();

        if (data.data && data.data.length) {
            let elementos = ``;
            data.data.forEach(item => elementos += templateTds(item, 2));
            $('#tablaAutorizaciones2 tbody').html(elementos);
        } else {
            const msgHtml = `<tr><td colspan="15" class="lead text-center">No hay datos disponibles</td></tr>`;
            $('#tablaAutorizaciones2 tbody').html(msgHtml);
        }

        $('#tablaAutorizaciones2').off('click', '.btn-ver-soporte').on('click', '.btn-ver-soporte', function() {
            const rutaSoporte = $(this).attr('data-soporte');
            if (rutaSoporte) {
                const nombreArchivo = rutaSoporte.split('/').pop();
                const extension = nombreArchivo.split('.').pop().toLowerCase();
                const urlArchivo = '../uploads/autorizacion_gastos/' + nombreArchivo;
                
                let contenidoHtml = '';
                if (extension === 'pdf') {
                    contenidoHtml = `<iframe src="${urlArchivo}" style="width: 100%; height: 500px; border: none;"></iframe>`;
                } else {
                    contenidoHtml = `<img src="${urlArchivo}" style="max-width: 100%; max-height: 500px; border-radius: 8px;">`;
                }
                
                Swal.fire({
                    title: 'Soporte de Autorización',
                    html: contenidoHtml,
                    width: '80%',
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'swal-wide'
                    }
                });
            } else {
                Swal.fire('Error', 'No se encontró el archivo de soporte', 'error');
            }
        });

        $('#tablaAutorizaciones2').off('click', '.btn-ver-nota').on('click', '.btn-ver-nota', function() {
            const nota = $(this).attr('data-nota');
            if (nota) {
                Swal.fire({
                    title: 'Justificación de Aprobación',
                    html: `<div style="text-align: left; padding: 10px; background: #f8f9fa; border-radius: 8px; max-height: 300px; overflow-y: auto;">
                        <p style="white-space: pre-wrap; margin: 0;">${nota}</p>
                    </div>`,
                    icon: 'info',
                    confirmButtonText: 'Cerrar',
                    width: '500px'
                });
            } else {
                Swal.fire('Info', 'No hay justificación registrada', 'info');
            }
        });
    } catch (error) {
        console.log(error);
    }
}

// FUNCIÓN PARA MOSTRAR MODAL DE CARGA DE ARCHIVO
const mostrarModalCargaArchivo = async (idAutorizar, porcentaje) => {
    console.log('[AUTORIZACIONES][NIVEL2] mostrarModalCargaArchivo() start. LOG_ID=', idAutorizar, 'porcentaje=', porcentaje);
    // Paso 1: Solicitar archivo
    console.log('[AUTORIZACIONES][NIVEL2] Paso 1: abrir modal archivo');
    const { value: file } = await Swal.fire({
        title: 'Adjuntar Soporte de Autorización',
        html: `
            <div style="text-align: left; padding: 15px;">
                <p><strong>LOG_ID:</strong> ${idAutorizar}</p>
                <p><strong>Sobregasto:</strong> ${porcentaje.toFixed(2)}%</p>
                <p class="text-muted" style="margin-bottom: 20px;"><small>Adjunte el correo de autorización de Gerencia General</small></p>
                
                <label for="swal-input-file" style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">
                    Seleccione el archivo de soporte:
                </label>
                <input type="file" id="swal-input-file" accept=".pdf,.jpg,.jpeg,.png" 
                       style="display: block; width: 100%; padding: 12px; border: 2px solid #4CAF50; border-radius: 6px; font-size: 14px; background-color: #f9f9f9; cursor: pointer;">
                <p style="margin-top: 10px; font-size: 13px; color: #666;">
                    <i class="fa fa-info-circle"></i> Formatos: PDF, JPG, JPEG, PNG (Máx. 5MB)
                </p>
            </div>
        `,
        width: '550px',
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Continuar <i class="fa fa-arrow-right"></i>',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#28a745',
        preConfirm: () => {
            const fileInput = document.getElementById('swal-input-file');
            const file = fileInput.files[0];
            
            if (!file) {
                Swal.showValidationMessage('Debe seleccionar un archivo');
                return false;
            }
            
            const ext = file.name.split('.').pop().toLowerCase();
            if (!['pdf', 'jpg', 'jpeg', 'png'].includes(ext)) {
                Swal.showValidationMessage('Solo se permiten archivos PDF, JPG, JPEG o PNG');
                return false;
            }
            
            if (file.size > 5 * 1024 * 1024) {
                Swal.showValidationMessage('El archivo no debe superar 5MB');
                return false;
            }
            
            return file;
        }
    });

    console.log('[AUTORIZACIONES][NIVEL2] Paso 1: modal archivo cerró. file=', file ? { name: file.name, size: file.size, type: file.type } : file);
    if (!file) return; // Usuario canceló

    // Paso 2: Solicitar justificación
    console.log('[AUTORIZACIONES][NIVEL2] Paso 2: abrir modal justificación');
    const { value: justificacion } = await Swal.fire({
        title: 'Justificación de Aprobación',
        html: `
            <div style="text-align: left; padding: 15px;">
                <p><strong>Archivo seleccionado:</strong> ${file.name}</p>
                <p style="margin-bottom: 20px; color: #666;"><small>Tamaño: ${(file.size / 1024).toFixed(2)} KB</small></p>
                
                <label for="swal-justificacion" style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">
                    Justificación de la aprobación (opcional):
                </label>
                <textarea id="swal-justificacion" 
                          placeholder="Ingrese la justificación de la aprobación..." 
                          style="width: 100%; height: 100px; padding: 12px; border: 1px solid #d9d9d9; border-radius: 6px; font-size: 14px; resize: vertical; font-family: Arial, sans-serif;"></textarea>
            </div>
        `,
        width: '550px',
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-check"></i> Autorizar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#28a745',
        preConfirm: () => {
            return document.getElementById('swal-justificacion').value;
        }
    });

    console.log('[AUTORIZACIONES][NIVEL2] Paso 2: modal justificación cerró. justificacion=', justificacion);
    if (justificacion === undefined) return; // Usuario canceló

    const formValues = { file: file, justificacion: justificacion || '' };

    if (formValues) {
        console.log('[AUTORIZACIONES][NIVEL2] Enviando FormData a U_AUTORIZACION_NIVEL2. LOG_ID=', idAutorizar, 'nota.length=', (formValues.justificacion || '').length);
        const formData = new FormData();
        formData.append('op', 'U_AUTORIZACION_NIVEL2');
        formData.append('idAutorizar', idAutorizar);
        formData.append('soporte', formValues.file);
        formData.append('nota', formValues.justificacion || '');

        Swal.fire({
            title: 'Procesando...',
            html: 'Subiendo archivo y autorizando item',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch('../models/PresupuestoGastosSAP.php', {
                method: 'POST',
                body: formData
            });

            const resp = await response.json();

            if (resp.ok) {
                Swal.fire({
                    icon: 'success',
                    title: 'Excelente',
                    html: `${resp.msg}<br><small>Archivo: ${file.name}</small>`,
                    timer: 3000
                });
                getAutorizacionesPendientes();
                getAutorizaciones();
            } else {
                Swal.fire('Error', resp.msg || 'Error al autorizar con soporte', 'error');
            }
        } catch (error) {
            console.error(error);
            Swal.fire('Error', 'Error al procesar la solicitud', 'error');
        }
    }
};

// Cargar autorizaciones al cambiar a las pestañas correspondientes
$('#tab-autorizaciones').on('click', function() {
    getAutorizacionesPendientes();
});

$('#tab-historial').on('click', function() {
    getAutorizaciones();
});
