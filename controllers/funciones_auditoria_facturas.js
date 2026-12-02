/**
 * Funciones para la terminación y corrección de auditoría de facturas
 * Implementadas para complementar el flujo de auditoría
 */

$(document).ready(function () {
    // Manejador del botón Terminar Auditoría
    $("#btnTerminarAuditoria").click(function() {
        console.log('Click en Terminar Auditoría detectado');
        sweetAlert({
            title: 'Procesando',
            text: 'Verificando ítems pendientes...',
            type: 'info',
            showConfirmButton: false,
            timer: 1500
        });
        verificarItemsPendientes();
    });

    // Manejador para seleccionar un ítem a corregir
    $(document).on('click', '.btn-corregir-item', function() {
        const codigoMaterial = $(this).data('codigo');
        const posicion = $(this).data('posicion');
        mostrarFormCorreccion(codigoMaterial, posicion);
    });

    // Manejador para guardar la corrección de un ítem
    $("#btnGuardarCorreccion").click(function() {
        guardarCorreccionItem();
    });

    // Manejador para finalizar la auditoría desde el modal
    $("#btnFinalizarAuditoria").click(function() {
        finalizarAuditoria();
    });

    // Manejar el evento enter en el campo EAN de corrección
    $("#eanCorreccion").keypress(function(event) {
        if (event.which === 13) {
            event.preventDefault();
            buscarEANCorreccion();
        }
    });
});

/**
 * Verifica si hay ítems pendientes o incorrectos en la auditoría
 */
async function verificarItemsPendientes() {
    console.log('=== FUNCIÓN verificarItemsPendientes EJECUTADA ===');
    try {
        // Obtener valores de los campos necesarios
        const tipoFactura = $("#displayTipoFactura").text();
        const numeroFactura = $("#displayNumeroFactura").text();
        const numeroAuditoria = $("#numeroAuditoria").val();
        const oficina = $("#Oficina").val();

        console.log('Valores obtenidos:', { tipoFactura, numeroFactura, numeroAuditoria, oficina });

        // Validar que haya una factura cargada
        if (!tipoFactura || !numeroFactura || !numeroAuditoria) {
            console.error('No hay factura cargada para auditar');
            sweetAlert({
                title: 'Error',
                text: 'No hay una factura cargada para auditar',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }
        
        // Validar que la oficina esté definida
        if (!oficina) {
            console.error('La oficina no está definida');
            sweetAlert({
                title: 'Error',
                text: 'La oficina no está definida. Por favor, seleccione una oficina',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            $("#btnTerminarAuditoria").html('<i class="bi bi-check-circle"></i> Terminar Auditoría');
            $("#btnTerminarAuditoria").prop("disabled", false);
            return;
        }

        // Mostrar spinner mientras se procesa
        $("#btnTerminarAuditoria").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...');
        $("#btnTerminarAuditoria").prop("disabled", true);

        console.log('Consultando detalles de factura...');
        
        // Consultar los ítems de la factura para verificar el estado
        let facturaDetalleResponse;
        try {
            facturaDetalleResponse = await $.ajax({
                url: '../models/Auditoria_facturas.php',
                type: 'POST',
                data: {
                    op: 'Factura_detalle',
                    tipo_factura: tipoFactura,
                    numero_factura: numeroFactura,
                    fecha_inicio: '2000-01-01',
                    fecha_fin: '2050-12-31',
                    oficina: oficina
                },
                dataType: 'json'
            });
            console.log('Respuesta de Factura_detalle recibida:', facturaDetalleResponse);
        } catch (ajaxError) {
            console.error('Error en la llamada AJAX a Factura_detalle:', ajaxError);
            throw new Error('Error al obtener detalles de la factura: ' + (ajaxError.message || 'Error desconocido'));
        }
        
        if (!facturaDetalleResponse || !Array.isArray(facturaDetalleResponse)) {
            console.error('La respuesta de Factura_detalle no es un array válido:', facturaDetalleResponse);
            throw new Error('La respuesta del servidor no tiene el formato esperado');
        }

        console.log('Actualizando tabla de productos...');
        // Actualizar la tabla principal con los datos más recientes
        try {
            await actualizarTablaProductos();
            console.log('Tabla de productos actualizada correctamente');
        } catch (tablaError) {
            console.error('Error al actualizar tabla de productos:', tablaError);
            // Continuamos a pesar del error para intentar completar el proceso
        }

        console.log('Filtrando ítems pendientes...');
        // Filtrar ítems pendientes o incorrectos (donde cantidad facturada != cantidad auditada)
        const itemsPendientes = facturaDetalleResponse.filter(item => {
            const cantidadFacturada = parseFloat(item.CANTIDAD) || 0;
            const cantidadAuditada = parseFloat(item.CANTIDAD_AUDITADA) || 0;
            return cantidadFacturada !== cantidadAuditada;
        });

        console.log(`Se encontraron ${itemsPendientes.length} ítems pendientes`);

        if (itemsPendientes.length === 0) {
            console.log('No hay ítems pendientes, procediendo a finalizar la auditoría automáticamente...');
            
            // No hay pendientes, finalizar la auditoría directamente sin mostrar el modal
            const tipoFactura = $("#displayTipoFactura").text();
            const numeroFactura = $("#displayNumeroFactura").text();
            const numeroAuditoria = $("#numeroAuditoria").val();
            
            // Mostrar alerta de procesamiento
            sweetAlert({
                title: 'Procesando',
                text: 'Finalizando auditoría automáticamente...',
                type: 'info',
                showConfirmButton: false
            });
            
            // Llamar a finalizarAuditoria directamente
            const parametros = {
                op: 'FinalizarAuditoria',
                numero_auditoria: numeroAuditoria,
                tipo_factura: tipoFactura,
                numero_factura: numeroFactura
            };
            
            console.log('===== FINALIZANDO AUDITORÍA AUTOMÁTICAMENTE =====');
            console.log('Parámetros:', parametros);
            
            // Ejecutar la finalización
            $.post('../models/Auditoria_facturas.php', parametros, function(response) {
                console.log('Respuesta de finalización:', response);
                
                try {
                    // Si la respuesta viene como string, convertirla a objeto
                    if (typeof response === 'string') {
                        response = JSON.parse(response);
                    }
                    
                    if (response && response.success) {
                        sweetAlert.close();
                        sweetAlert({
                            title: '\u00c9xito',
                            text: 'Auditor\u00eda finalizada correctamente',
                            type: 'success',
                            confirmButtonText: 'Aceptar'
                        });
                        
                        // Limpiar completamente la interfaz después de finalizar
                        console.log('Limpiando la interfaz de usuario...');
                        setTimeout(() => {
                            // Ocultar contenedores
                            $("#invoiceInfoContainer").hide();
                            $("#productAuditContainer").hide();
                            $("#auditDetailSection").hide();
                            
                            // Limpiar el formulario y elementos de datos
                            $("#auditForm")[0].reset();
                            $("#ean").val('');
                            $("#cantidad").val('');
                            $("#codigo_material").val('');
                            $("#numeroAuditoria").val('');
                            
                            // Limpiar tablas
                            $("#productAuditTableBody").empty();
                            
                            // Limpiar textos de display
                            $("#displayTipoFactura").text('');
                            $("#displayNumeroFactura").text('');
                            $("#displayNombres").text('');
                            $("#displayCliente").text('');
                            
                            console.log('Interfaz de usuario limpiada correctamente');
                            
                            // Si hay un formulario de búsqueda, mostrarlo
                            if ($("#searchFormContainer").length) {
                                $("#searchFormContainer").show();
                            }
                        }, 1500); // Esperar un poco para asegurar que el usuario vea el mensaje de éxito
                    } else {
                        console.error('Error al finalizar:', response);
                        sweetAlert({
                            title: 'Error',
                            text: response && response.error ? response.error : 'Ocurrió un error al finalizar la auditoría',
                            type: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                } catch (error) {
                    console.error('Error al procesar la respuesta:', error);
                    sweetAlert({
                        title: 'Error',
                        text: 'Ocurrió un error al procesar la respuesta del servidor',
                        type: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
                
                // Restaurar el botón principal
                $("#btnTerminarAuditoria").html('<i class="bi bi-check-circle"></i> Terminar Auditoría');
                $("#btnTerminarAuditoria").prop("disabled", false);
            });
            
        } else {
            // Hay pendientes, mostrar modal con los ítems
            console.log('Mostrando modal de ítems pendientes...');
            mostrarModalItemsPendientes(itemsPendientes);
            
            // Restaurar el botón principal después de mostrar el modal
            $("#btnTerminarAuditoria").html('<i class="bi bi-check-circle"></i> Terminar Auditoría');
            $("#btnTerminarAuditoria").prop("disabled", false);
        }
    } catch (error) {
        console.error('Error al verificar ítems pendientes:', error);
        $("#btnTerminarAuditoria").html('<i class="bi bi-check-circle"></i> Terminar Auditoría');
        $("#btnTerminarAuditoria").prop("disabled", false);
        
        sweetAlert({
            title: 'Error',
            text: 'Ocurrió un error al verificar los ítems pendientes: ' + error.message,
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Muestra el modal con los ítems pendientes o incorrectos
 */
function mostrarModalItemsPendientes(items) {
    // Limpiar la tabla y el formulario de corrección
    $("#itemsPendientesTableBody").empty();
    $("#correccionItemContainer").hide();
    $("#eanCorreccion").val('');
    $("#cantidadCorreccion").val('');
    $("#posicionCorreccion").val('');
    $("#codigoMaterialCorreccion").val('');

    // Llenar la tabla con los ítems pendientes
    items.forEach(item => {
        const cantidadFacturada = parseFloat(item.CANTIDAD) || 0;
        const cantidadAuditada = parseFloat(item.CANTIDAD_AUDITADA) || 0;
        const diferencia = cantidadFacturada - cantidadAuditada;
        let estado = 'Pendiente';
        let claseBadge = 'bg-warning';
        
        if (cantidadAuditada > cantidadFacturada) {
            estado = 'Excedido';
            claseBadge = 'bg-danger';
        } else if (cantidadAuditada > 0 && cantidadAuditada < cantidadFacturada) {
            estado = 'Incompleto';
            claseBadge = 'bg-warning';
        } else if (cantidadAuditada === 0) {
            estado = 'No auditado';
            claseBadge = 'bg-secondary';
        }

        $("#itemsPendientesTableBody").append(`
            <tr>
                <td>${item.CODIGO_MATERIAL}</td>
                <td>${item.DESCRIPCION}</td>
                <td>${cantidadFacturada}</td>
                <td>${cantidadAuditada}</td>
                <td><span class="badge ${claseBadge}">${estado}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary btn-corregir-item" data-codigo="${item.CODIGO_MATERIAL}" data-posicion="${item.POSICION_FACTURA || ''}">
                        <i class="bi bi-pencil"></i> Corregir
                    </button>
                </td>
            </tr>
        `);
    });

    // Mostrar el modal
    const modal = new bootstrap.Modal(document.getElementById('ModalItemsPendientes'));
    modal.show();
}

/**
 * Muestra el formulario de corrección para un ítem específico
 */
function mostrarFormCorreccion(codigoMaterial, posicion) {
    $("#codigoMaterialCorreccion").val(codigoMaterial);
    $("#posicionCorreccion").val(posicion);
    $("#eanCorreccion").val('').focus();
    $("#cantidadCorreccion").val('');
    $("#correccionItemContainer").show();
}

/**
 * Busca un EAN para la corrección de un ítem
 */
async function buscarEANCorreccion() {
    try {
        const ean = $("#eanCorreccion").val().trim();
        const codigoMaterial = $("#codigoMaterialCorreccion").val();
        
        if (!ean) {
            sweetAlert({
                title: 'Error',
                text: 'Debe ingresar un código EAN',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }
        
        // Consultar información del EAN
        const eanResponse = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'CargarEAN',
                ean: ean
            },
            dataType: 'json'
        });
        
        if (!eanResponse || eanResponse.length === 0) {
            sweetAlert({
                title: 'Error',
                text: 'Código EAN no encontrado en el sistema',
                type: 'error',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                $("#eanCorreccion").val('').focus();
            });
            return;
        }
        
        // Verificar que el EAN corresponda al código material que se está corrigiendo
        console.log('DEPURACIÓN DE CÓDIGOS:');
        console.log('Código del EAN escaneado (eanResponse[0].CODIGO_MATERIAL):', eanResponse[0].CODIGO_MATERIAL);
        console.log('Código material a corregir (codigoMaterial):', codigoMaterial);
        console.log('Código material sin primer caracter (codigoMaterial.substring(1)):', codigoMaterial.substring(1));
        console.log('¿Son iguales?', eanResponse[0].CODIGO_MATERIAL === codigoMaterial.substring(1));
        console.log('Tipos de datos:', typeof eanResponse[0].CODIGO_MATERIAL, typeof codigoMaterial.substring(1));
        
        if (eanResponse[0].CODIGO_MATERIAL !== codigoMaterial.substring(1)) {
            sweetAlert({
                title: 'Error',
                text: `El EAN escaneado corresponde al material ${eanResponse[0].CODIGO_MATERIAL}, pero debe corregir el material ${codigoMaterial}`,
                type: 'error',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                $("#eanCorreccion").val('').focus();
            });
            return;
        }
        
        // El EAN es correcto, solicitar cantidad
        $("#cantidadCorreccion").focus();
        
    } catch (error) {
        console.error('Error al buscar EAN para corrección:', error);
        sweetAlert({
            title: 'Error',
            text: 'Ocurrió un error al buscar el código EAN',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Guarda la corrección de un ítem
 */
async function guardarCorreccionItem() {
    try {
        const ean = $("#eanCorreccion").val().trim();
        const cantidad = parseFloat($("#cantidadCorreccion").val());
        const codigoMaterial = $("#codigoMaterialCorreccion").val();
        const posicion = $("#posicionCorreccion").val();
        const tipoFactura = $("#displayTipoFactura").text();
        const numeroFactura = $("#displayNumeroFactura").text();
        const numeroAuditoria = $("#numeroAuditoria").val();
        
        // Validaciones
        if (!ean || isNaN(cantidad) || cantidad <= 0) {
            sweetAlert({
                title: 'Error',
                text: 'Debe ingresar un código EAN y una cantidad válida',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }
        
        // Mostrar spinner
        $("#btnGuardarCorreccion").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...');
        $("#btnGuardarCorreccion").prop("disabled", true);
        
        // Actualizar directamente la cantidad auditada (reemplazar, no sumar)
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Actualizar_cantidad_auditoria',
                numero_factura: numeroFactura,
                posicion_factura: posicion,
                cantidad: cantidad,
                numero_auditoria: numeroAuditoria,
                codigo_material: codigoMaterial,
                ean: ean,
                tipo_factura: tipoFactura,
                estado: "CORRECCION MANUAL"
            },
            dataType: 'json'
        });
        
        // Restaurar botón
        $("#btnGuardarCorreccion").html('<i class="bi bi-save"></i> Guardar Corrección');
        $("#btnGuardarCorreccion").prop("disabled", false);
        
        if (response && response.success) {
            sweetAlert({
                title: '\u00c9xito',
                text: 'Corrección guardada correctamente',
                type: 'success',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                // Ocultar el formulario de corrección
                $("#correccionItemContainer").hide();
                
                try {
                    // Verificar ítems pendientes (que internamente ya actualiza la tabla de productos)
                    verificarItemsPendientes();
                } catch (err) {
                    console.error('Error al refrescar datos:', err);
                    // Si falla, al menos intentar actualizar la tabla principal
                    actualizarTablaProductos();
                }
            });
        } else {
            sweetAlert({
                title: 'Error',
                text: response.error || 'Ocurrió un error al guardar la corrección',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
        }
    } catch (error) {
        console.error('Error al guardar corrección:', error);
        $("#btnGuardarCorreccion").html('<i class="bi bi-save"></i> Guardar Corrección');
        $("#btnGuardarCorreccion").prop("disabled", false);
        
        sweetAlert({
            title: 'Error',
            text: 'Ocurrió un error al guardar la corrección',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Actualiza la tabla principal de productos con los datos más recientes
 */
async function actualizarTablaProductos() {
    try {
        const tipoFactura = $("#displayTipoFactura").text();
        const numeroFactura = $("#displayNumeroFactura").text();
        const oficina = $("#Oficina").val();

        if (!tipoFactura || !numeroFactura) {
            console.error('No hay factura seleccionada para actualizar tabla');
            return;
        }

        // Mostrar un indicador de carga en la tabla
        $("#productAuditTableBody").html('<tr><td colspan="5" class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></td></tr>');

        // Cargar los datos actualizados
        const facturaDetalleResponse = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Factura_detalle',
                tipo_factura: tipoFactura,
                numero_factura: numeroFactura,
                fecha_inicio: '2000-01-01',
                fecha_fin: '2050-12-31',
                oficina: oficina
            },
            dataType: 'json'
        });

        // Limpiar la tabla
        $("#productAuditTableBody").empty();

        if (!facturaDetalleResponse || facturaDetalleResponse.length === 0) {
            $("#productAuditTableBody").html('<tr><td colspan="5" class="text-center">No se encontraron productos</td></tr>');
            return;
        }

        // Llenar la tabla con los datos actualizados
        facturaDetalleResponse.forEach(item => {
            const cantidadFacturada = parseFloat(item.CANTIDAD) || 0;
            const cantidadAuditada = parseFloat(item.CANTIDAD_AUDITADA) || 0;
            let estado = 'Pendiente';
            let claseBadge = 'bg-warning';
            
            if (cantidadFacturada === cantidadAuditada) {
                estado = 'Correcto';
                claseBadge = 'bg-success';
            } else if (cantidadAuditada > cantidadFacturada) {
                estado = 'Excedido';
                claseBadge = 'bg-danger';
            } else if (cantidadAuditada > 0 && cantidadAuditada < cantidadFacturada) {
                estado = 'Incompleto';
                claseBadge = 'bg-warning';
            } else if (cantidadAuditada === 0) {
                estado = 'No auditado';
                claseBadge = 'bg-secondary';
            }

            $("#productAuditTableBody").append(`
                <tr>
                    <td>${item.CODIGO_MATERIAL}</td>
                    <td>${item.DESCRIPCION}</td>
                    <td style="display:none;">${cantidadFacturada}</td>
                    <td>${cantidadAuditada}</td>
                    <td><span class="badge ${claseBadge}">${estado}</span></td>
                </tr>
            `);
        });
    } catch (error) {
        console.error('Error al actualizar tabla de productos:', error);
        $("#productAuditTableBody").html('<tr><td colspan="5" class="text-center">Error al cargar los datos</td></tr>');
    }
}

/**
 * Finaliza la auditoría de la factura
 */
function finalizarAuditoria() {
    const tipoFactura = $("#displayTipoFactura").text();
    const numeroFactura = $("#displayNumeroFactura").text();
    const numeroAuditoria = $("#numeroAuditoria").val();

    if (!tipoFactura || !numeroFactura || !numeroAuditoria) {
        sweetAlert({
            title: 'Error',
            text: 'No hay una factura cargada para finalizar',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
        return;
    }

    // Confirmar la acción usando la API de SweetAlert v1
    sweetAlert({
        title: '¿Está seguro?',
        text: 'Va a finalizar la auditoría de esta factura. ¿Desea continuar?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, finalizar',
        cancelButtonText: 'Cancelar',
        closeOnConfirm: false,
        closeOnCancel: true
    }, function(isConfirm) {
        if (!isConfirm) {
            return;
        }
        
        // Mostrar spinner
        const btnText = $("#btnFinalizarAuditoria").length > 0 ? 
            $("#btnFinalizarAuditoria") : $("#btnTerminarAuditoria");
        btnText.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...');
        btnText.prop("disabled", true);
        
        // Mostrar los parámetros que se envían al finalizar la auditoría
        const parametros = {
            op: 'FinalizarAuditoria',
            numero_auditoria: numeroAuditoria,
            tipo_factura: tipoFactura,
            numero_factura: numeroFactura
        };
        
        console.log('===== PARAMETROS ENVIADOS A FinalizarAuditoria =====');
        console.log('URL:', '../models/Auditoria_facturas.php');
        console.log('Operación:', parametros.op);
        console.log('Número de auditoría:', parametros.numero_auditoria);
        console.log('Tipo de factura:', parametros.tipo_factura);
        console.log('Número de factura:', parametros.numero_factura);
        console.log('=============================================');
        
        // Llamar al endpoint para finalizar la auditoría
        $.post('../models/Auditoria_facturas.php', parametros, function(response) {
            console.log('Respuesta recibida:', response);
            
            // Restaurar botón
            btnText.html('<i class="bi bi-check-circle"></i> Finalizar Auditoría');
            btnText.prop("disabled", false);
            
            // Procesar la respuesta
            try {
                // Si la respuesta viene como string, convertirla a objeto
                if (typeof response === 'string') {
                    response = JSON.parse(response);
                }
                
                if (response && response.success) {
                    // Cerrar el SweetAlert de "procesando"
                    sweetAlert.close();
                    
                    // Cerrar modal si está abierto
                    if ($("#ModalItemsPendientes").hasClass('show')) {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('ModalItemsPendientes'));
                        if (modal) {
                            modal.hide();
                        }
                    }
                    
                    sweetAlert.close();
                    sweetAlert({
                        title: '\u00c9xito',
                        text: 'Auditor\u00eda finalizada correctamente',
                        type: 'success',
                        confirmButtonText: 'Aceptar'
                    });

                    // Actualizar la tabla de productos antes de limpiar
                    actualizarTablaProductos().then(() => {
                        // Limpiar el formulario y ocultar elementos
                        $("#auditDetailSection").hide();
                        $("#auditForm")[0].reset();
                        $("#productAuditTableBody").empty();
                        $("#displayTipoFactura").text("");
                        $("#displayNumeroFactura").text("");
                        $("#btnFinalizarAuditoria").prop("disabled", true);
                    });
                } else {
                    sweetAlert({
                        title: 'Error',
                        text: response && response.error ? response.error : 'Ocurrió un error al finalizar la auditoría',
                        type: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            } catch (error) {
                console.error('Error al procesar la respuesta:', error);
                sweetAlert({
                    title: 'Error',
                    text: 'Ocurrió un error al procesar la respuesta del servidor',
                    type: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        });
    });
}

/**
 * Limpia la pantalla de auditoría y reinicia el formulario
 */
function limpiarPantallaAuditoria() {
    // Limpiar valores de los campos de formulario
    $("#ean").val('');
    $("#cantidad").val('');
    $("#codigo_material").val('');
    $("#numeroAuditoria").val('');
    
    // Limpiar valores mostrados
    $("#displayTipoFactura").text('');
    $("#displayNumeroFactura").text('');
    $("#displayCliente").text('');
    
    // Limpiar tabla de productos
    $("#tablaProductosAuditoria tbody").empty();
    
    // Ocultar contenedores
    $("#invoiceInfoContainer").hide();
    $("#productAuditContainer").hide();
    $("#auditDetailContainer").hide();
    
    // Mostrar formulario de búsqueda inicial
    $("#searchFormContainer").show();
    
    // Eliminar clases de alerta si existen
    $("#alertaAuditoria").hide();
}