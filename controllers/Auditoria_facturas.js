$(document).ready(function() {
    // Show empacador selection modal on page load
    showEmpacadorModal();
    
    // Manejar tecla Enter en campo EAN
    $(document).on('keypress', '#ean', function(e) {
        if(e.which == 13) { // Enter key
            e.preventDefault();
            procesarEAN();
        }
    });
    
    // Manejar clic en botón Guardar Auditoría
    $(document).on('click', '#btnGuardarAuditoria', function() {
        procesarEAN();
    });
    
    // El botón Terminar Auditoría es manejado por funciones_auditoria_facturas.js
    // Para evitar duplicados, este manejador se ha eliminado de aquí
    
    // El botón Finalizar Auditoría es manejado por funciones_auditoria_facturas.js
    // Para evitar duplicados, este manejador se ha eliminado de aquí
    
    // Handle the selection of empacador
    $("#btnSeleccionarEmpacador").on("click", function() {
        const selectedEmpacador = $("#listempacador").val();
        const selectedEmpacadorText = $("#listempacador option:selected").text();
        
        if (selectedEmpacador) {
            // Save selected empacador to hidden input
            $("#Empacador").val(selectedEmpacador);
            
            // Update empacador name in navbar
            $("#empacadorName").text(selectedEmpacadorText);
            
            // Close the modal
            const empacadorModal = bootstrap.Modal.getInstance(document.getElementById('ModalSeleccionEmpacador'));
            empacadorModal.hide();
            
            // Show confirmation message
            sweetAlert({
                title: 'Empacador seleccionado',
                text: 'Se ha seleccionado el empacador correctamente',
                type: 'success',
                confirmButtonText: 'Continuar'
            });
        } else {
            // Show error if no empacador selected
            sweetAlert({
                title: 'Error',
                text: 'Debe seleccionar un empacador',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
        }
    });
    
    // Click on empacador name to change empacador
    $("#empacadorDisplay").on("click", function() {
        showEmpacadorModal();
    });
    
    // Handle Pendientes button click
    $("#btnPendientes").on("click", function() {
        showPendientesModal();
    });
    
    // Handle Sin finalizar button click
    $("#btnSinFinalizar").on("click", function() {
        showSinFinalizarModal();
    });
    
    // Handle click on pendientes factura row
    $(document).on("click", "#facturasTableBody tr", function() {
        const numeroAuditoria = $(this).data("numero-auditoria");
        const tipoFactura = $(this).data("tipo-factura");
        const numeroFactura = $(this).data("numero-factura");
        
        // Store values in hidden inputs in the confirmation modal
        $("#numeroAuditoria").val(numeroAuditoria); // Usar directamente numeroAuditoria
        $("#confirmTipoFactura").val(tipoFactura);
        $("#confirmNumeroFactura").val(numeroFactura);
        
        // Update confirmation message
        $("#confirmFacturaInfo").text(`${tipoFactura} - ${numeroFactura}`);
        
        // Hide pendientes modal
        const pendientesModal = bootstrap.Modal.getInstance(document.getElementById('ModalFacturasPendientes'));
        pendientesModal.hide();
        
        // Show confirmation modal
        const confirmacionModal = new bootstrap.Modal(document.getElementById('ModalConfirmacionAuditoria'));
        confirmacionModal.show();
    });
    
    // Handle click on sin finalizar factura row or ver-factura button
    $(document).on("click", "#facturasSinFinalizarTableBody tr, #facturasSinFinalizarTableBody .ver-factura", function(e) {
        // If clicking on the button, get the parent row
        const row = $(this).hasClass('ver-factura') ? $(this).closest('tr') : $(this);
        
        // Get data from row
        const tipoFactura = row.data("tipo-factura");
        const numeroFactura = row.data("numero-factura");
        const numeroAuditoria = row.data("numero-auditoria"); // Obtener el número de auditoría
        
        console.log('Factura sin finalizar seleccionada:', {
            tipoFactura,
            numeroFactura,
            numeroAuditoria
        });
        
        // Almacenar el numero_auditoria en el campo oculto global 
        $("#numeroAuditoria").val(numeroAuditoria);
        
        // Hide sin finalizar modal
        const sinFinalizarModal = bootstrap.Modal.getInstance(document.getElementById('ModalFacturasSinFinalizar'));
        sinFinalizarModal.hide();
        
        // Load invoice information directly
        loadFacturaInfo(tipoFactura, numeroFactura);
        
        // Prevent event bubbling if clicked on button
        if ($(this).hasClass('ver-factura')) {
            e.stopPropagation();
        }
    });
    
    // Handle iniciar auditoria button click
    $("#btnIniciarAuditoria").on("click", function() {
        iniciarAuditoria();
    });
});

/**
 * Function to display the empacador selection modal and load empacadores
 */
function showEmpacadorModal() {
    // Fetch empacadores list from the server
    fetchEmpacadores();
    
    // Initialize and show the modal using Bootstrap 5 syntax
    const empacadorModal = new bootstrap.Modal(document.getElementById('ModalSeleccionEmpacador'));
    empacadorModal.show();
}

/**
 * Function to fetch empacadores list via AJAX
 */
async function fetchEmpacadores() {
    try {
        // Get oficina value from hidden input
        const oficina = $("#Oficina").val();
        
        // Show loading indicator in select
        $("#listempacador").html('<option value="">Cargando empacadores...</option>');
        
        // Make AJAX request to fetch empacadores
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Listar_empacadores',
                oficina: oficina
            },
            dataType: 'json'
        });
        
        // Clear and populate the select dropdown
        $("#listempacador").empty();
        
        // Add default option
        $("#listempacador").append('<option value="">-- Seleccione un empacador --</option>');
        
        // Add options for each empacador
        if (response && response.length > 0) {
            response.forEach(function(empacador) {
                $("#listempacador").append(`<option value="${empacador.ID}">${empacador.LOGIN}</option>`);
            });
        } else {
            // Handle case when no empacadores are found
            $("#listempacador").html('<option value="">No se encontraron empacadores</option>');
            
            sweetAlert({
                title: 'Advertencia',
                text: 'No se encontraron empacadores para esta oficina',
                type: 'warning',
                confirmButtonText: 'Aceptar'
            });
        }
    } catch (error) {
        console.error('Error fetching empacadores:', error);
        
        // Handle error
        $("#listempacador").html('<option value="">Error al cargar empacadores</option>');
        
        sweetAlert({
            title: 'Error',
            text: 'Error al cargar la lista de empacadores',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Function to show modal with invoices in progress (sin finalizar)
 */
async function showSinFinalizarModal() {
    try {
        // Get empacador ID and oficina values
        const empacadorId = $("#Empacador").val();
        const oficina = $("#Oficina").val();
        
        // Check if empacador is selected
        if (!empacadorId) {
            sweetAlert({
                title: 'Error',
                text: 'Debe seleccionar un empacador primero',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }
        
        // Show loading message
        $("#facturasSinFinalizarTableBody").html('<tr><td colspan="3" class="text-center">Cargando facturas en auditoría...</td></tr>');
        
        // Initialize and show the modal
        const sinFinalizarModal = new bootstrap.Modal(document.getElementById('ModalFacturasSinFinalizar'));
        sinFinalizarModal.show();
        
        // Fetch invoices in progress
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'BuscarSinFin',
                Empacador: empacadorId,
                oficina: oficina
            },
            dataType: 'json'
        });
        
        // Clear and populate the table
        $("#facturasSinFinalizarTableBody").empty();
        
        // Add rows for each invoice
        if (response && response.length > 0) {
            response.forEach(function(factura) {
                $("#facturasSinFinalizarTableBody").append(`
                    <tr style="cursor:pointer" 
                        data-numero-auditoria="${factura.NUMERO_AUDITORIA}" 
                        data-tipo-factura="${factura.TIPO_FACTURA}" 
                        data-numero-factura="${factura.NUMERO_FACTURA}">
                        <td>${factura.TIPO_FACTURA}</td>
                        <td>${factura.NUMERO_FACTURA}</td>
                        <td><button class="btn btn-sm btn-info ver-factura"><i class="bi bi-eye"></i> Ver</button></td>
                    </tr>
                `);
            });
        } else {
            $("#facturasSinFinalizarTableBody").html('<tr><td colspan="3" class="text-center">No se encontraron facturas en auditoría</td></tr>');
        }
    } catch (error) {
        console.error('Error fetching sin finalizar invoices:', error);
        
        // Handle error
        $("#facturasSinFinalizarTableBody").html('<tr><td colspan="3" class="text-center">Error al cargar facturas en auditoría</td></tr>');
        
        sweetAlert({
            title: 'Error',
            text: 'Error al cargar la lista de facturas en auditoría',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Function to show modal with pending invoices
 */
async function showPendientesModal() {
    try {
        // Get empacador ID and oficina values
        const empacadorId = $("#Empacador").val();
        const oficina = $("#Oficina").val();
        
        // Check if empacador is selected
        if (!empacadorId) {
            sweetAlert({
                title: 'Error',
                text: 'Debe seleccionar un empacador primero',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }
        
        // Show loading message
        $("#facturasTableBody").html('<tr><td colspan="3" class="text-center">Cargando facturas pendientes...</td></tr>');
        
        // Initialize and show the modal
        const pendientesModal = new bootstrap.Modal(document.getElementById('ModalFacturasPendientes'));
        pendientesModal.show();
        
        // Fetch pending invoices
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'BuscarFactura',
                Empacador: empacadorId,
                oficina: oficina
            },
            dataType: 'json'
        });
        
        // Clear and populate the table
        $("#facturasTableBody").empty();
        
        // Add rows for each invoice
        if (response && response.length > 0) {
            response.forEach(function(factura) {
                $("#facturasTableBody").append(`
                    <tr style="cursor:pointer" 
                        data-numero-auditoria="${factura.NUMERO_AUDITORIA}" 
                        data-tipo-factura="${factura.TIPO_FACTURA}" 
                        data-numero-factura="${factura.NUMERO_FACTURA}">
                        <td>${factura.NUMERO_AUDITORIA}</td>
                        <td>${factura.TIPO_FACTURA}</td>
                        <td>${factura.NUMERO_FACTURA}</td>
                    </tr>
                `);
            });
        } else {
            // Handle case when no invoices are found
            $("#facturasTableBody").html('<tr><td colspan="3" class="text-center">No se encontraron facturas pendientes</td></tr>');
        }
    } catch (error) {
        console.error('Error fetching pending invoices:', error);
        
        // Handle error
        $("#facturasTableBody").html('<tr><td colspan="3" class="text-center">Error al cargar facturas pendientes</td></tr>');
        
        sweetAlert({
            title: 'Error',
            text: 'Error al cargar la lista de facturas pendientes',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Function to load invoice information
 */
async function loadFacturaInfo(tipoFactura, numeroFactura) {
    try {
        // Show loading spinner
        $("#mainContainer").html('<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>');
        
        // El número de auditoría ahora ya debería estar en #numeroAuditoria
        const numeroAuditoriaActual = $("#numeroAuditoria").val();
        console.log('Número de auditoría actual antes de cargar factura:', numeroAuditoriaActual);
        
        // Fetch factura information
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Factura_encabezado',
                tipo_factura: tipoFactura,
                numero_factura: numeroFactura,
                numero_auditoria: tempNumeroAuditoria // Pasar el número de auditoría al backend
            },
            dataType: 'json'
        });
        
        // Process and display factura information
        if (response && response.length > 0) {
            const factura = response[0];
            
            // Asegurarnos de que tenemos un número de auditoría válido
            // Prioridad: 1) De la respuesta del backend, 2) Del valor actual en #numeroAuditoria, 3) Valor vacío
            const numeroAuditoriaFinal = factura.NUMERO_AUDITORIA || numeroAuditoriaActual || '';
            console.log('Número de auditoría final a usar:', numeroAuditoriaFinal);
            
            // Create HTML for factura info
            // Crear un input oculto para el número de auditoría que se usará en todas las operaciones
            let facturaHtml = `
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5>Información de Factura</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <p><strong>Tipo Factura:</strong> ${factura.TIPO_FACTURA}</p>
                            </div>
                            <div class="col-md-3">
                                <p><strong>Número Factura:</strong> ${factura.NUMERO_FACTURA}</p>
                            </div>
                            <div class="col-md-3">
                                <p><strong>Cliente:</strong> ${factura.NOMBRES || 'No disponible'}</p>
                            </div>
                            <div class="col-md-3">
                                <p><strong>N° Auditoría:</strong> ${numeroAuditoriaFinal}</p>
                                <input type="hidden" id="numeroAuditoria" value="${numeroAuditoriaFinal}">
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Display factura info
            $("#mainContainer").html(facturaHtml);
            
            // Show the product audit container
            $("#productAuditContainer").show();
            
            // Clear previous inputs
            $("#material_busqueda").val("");
            $("#codigo_material").val("");
            $("#cantidad").val("");
            
            // Try to load invoice products details
            loadFacturaDetalles(tipoFactura, numeroFactura);
        } else {
            // Handle case when no factura info is found
            $("#mainContainer").html('<div class="alert alert-warning">No se encontró información para esta factura</div>');
        }
    } catch (error) {
        console.error('Error loading factura info:', error);
        
        // Handle error
        $("#mainContainer").html('<div class="alert alert-danger">Error al cargar la información de la factura</div>');
        
        sweetAlert({
            title: 'Error',
            text: 'Error al cargar la información de la factura',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Function to start the audit process
 */
async function iniciarAuditoria() {
    try {
        // Get values from confirmation modal
        const numeroAuditoria = $("#numeroAuditoria").val(); // Usar directamente numeroAuditoria
        const tipoFactura = $("#confirmTipoFactura").val();
        const numeroFactura = $("#confirmNumeroFactura").val();
        
        // First update fecha_inicio in T_AUDITORIA_FACTURACION_ENCABEZADO
        await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'IniciarAuditoria',
                numero_auditoria: numeroAuditoria
            },
            dataType: 'json'
        });
        
        // Close the confirmation modal
        const confirmacionModal = bootstrap.Modal.getInstance(document.getElementById('ModalConfirmacionAuditoria'));
        confirmacionModal.hide();
        
        // Load invoice details
        await loadFacturaInfo(tipoFactura, numeroFactura);
        
        // Show success message
        sweetAlert({
            title: 'Éxito',
            text: 'Se ha iniciado la auditoría de la factura correctamente',
            type: 'success',
            confirmButtonText: 'Continuar'
        });
        
    } catch (error) {
        console.error('Error starting audit:', error);
        
        // Handle error
        sweetAlert({
            title: 'Error',
            text: 'Error al iniciar la auditoría de la factura',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Function to load invoice information
 */
async function loadFacturaInfo(tipoFactura, numeroFactura) {
    try {
        // Fetch invoice details
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Factura_encabezado',
                tipo_factura: tipoFactura,
                numero_factura: numeroFactura
            },
            dataType: 'json'
        });
        
        if (response && response.length > 0) {
            const facturaInfo = response[0];
            
            // Populate the invoice info container
            $("#displayTipoFactura").text(facturaInfo.TIPO_FACTURA);
            $("#displayNumeroFactura").text(facturaInfo.NUMERO_FACTURA);
            $("#displayNombres").text(facturaInfo.NOMBRES);
            
            // Show the containers
            $("#invoiceInfoContainer").show();
            $("#productAuditContainer").show();
            
            // Clear previous inputs
            $("#material_busqueda").val("");
            $("#codigo_material").val("");
            $("#cantidad").val("");
            
            // Load product details
            loadFacturaDetalles(tipoFactura, numeroFactura);
        } else {
            throw new Error('No se encontró información de la factura');
        }
    } catch (error) {
        console.error('Error loading invoice information:', error);
        throw error;
    }
}
/**
 * Function to load invoice product details
 */
async function loadFacturaDetalles(tipoFactura, numeroFactura) {
    try {
        // Get current date in YYYY-MM-DD format for query params
        const today = new Date();
        const fechaInicio = '2020-01-01'; // Fecha fija para asegurar que cargue todos los datos
        const fechaFin = today.toISOString().split('T')[0]; // Fecha actual en formato YYYY-MM-DD
        const oficina = $("#Oficina").val();
        
        // Show loading message in table
        $("#productAuditTableBody").html('<tr><td colspan="5" class="text-center"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Cargando detalles de productos...</td></tr>');
        
        // Fetch product details
        const response = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Factura_detalle',
                tipo_factura: tipoFactura,
                numero_factura: numeroFactura,
                fecha_inicio: fechaInicio,
                fecha_fin: fechaFin,
                oficina: oficina
            },
            dataType: 'json'
        });
        
        // Clear and populate the table
        $("#productAuditTableBody").empty();
        
        if (response && response.length > 0) {
            response.forEach(function(producto) {
                // Determine status based on quantities
                let estado = '';
                // Convertir a números para comparación correcta
                let cantidadAuditada = parseFloat(producto.CANTIDAD_AUDITADA || 0);
                let cantidadEsperada = parseFloat(producto.CANTIDAD);
                
                if (cantidadAuditada === 0) {
                    estado = '<span class="badge bg-warning">Pendiente</span>';
                } else if (cantidadAuditada === cantidadEsperada) {
                    estado = '<span class="badge bg-success">Correcto</span>';
                } else if (cantidadAuditada < cantidadEsperada) {
                    estado = '<span class="badge bg-info">En proceso</span>'; // Nuevo estado intermedio
                } else if (cantidadAuditada > cantidadEsperada) {
                    estado = '<span class="badge bg-danger">Incorrecto</span>'; // Solo para cuando el conteo excede lo esperado
                }
                
                // Add row
                $("#productAuditTableBody").append(`
                    <tr data-codigo="${producto.CODIGO_MATERIAL}">
                        <td>${producto.CODIGO_MATERIAL}</td>
                        <td>${producto.DESCRIPCION}</td>
                        <td style="display:none;">${producto.CANTIDAD}</td>
                        <td>${cantidadAuditada}</td>
                        <td>${estado}</td>
                    </tr>
                `);
            });
            
            // Rows are clickable but no action is performed
            $("#productAuditTableBody tr").css('cursor', 'default');
        } else {
            // Handle case when no products are found
            $("#productAuditTableBody").html('<tr><td colspan="5" class="text-center">No se encontraron productos para esta factura</td></tr>');
        }
    } catch (error) {
        console.error('Error loading product details:', error);
        
        // Handle error
        $("#productAuditTableBody").html('<tr><td colspan="5" class="text-center">Error al cargar los detalles de productos</td></tr>');
        
        sweetAlert({
            title: 'Error',
            text: 'Ocurrió un error al cargar los detalles de productos',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    }
}

/**
 * Procesar EAN y realizar las verificaciones para guardar la auditoría
 */
async function procesarEAN() {
    try {
        const ean = $("#ean").val().trim();
        const tipoFactura = $("#displayTipoFactura").text();
        const numeroFactura = $("#displayNumeroFactura").text();
        // No leemos cantidad aquí porque aún no está establecida
        
        // Validaciones
        if (!ean) {
            sweetAlert({
                title: 'Error',
                text: 'Debe ingresar un código EAN',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            return;
        }
        
        // Mostrar spinner
        $("#btnGuardarAuditoria").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...');
        $("#btnGuardarAuditoria").prop("disabled", true);
        
        // 1. Consultar información del EAN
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
                // Limpiar el campo EAN cuando se cierra el mensaje de error
                $("#ean").val("").focus();
            });
            $("#btnGuardarAuditoria").html('<i class="bi bi-save"></i> Guardar');
            $("#btnGuardarAuditoria").prop("disabled", false);
            return;
        }
        
        // Guardar código material y obtener cantidad del response
        const codigoMaterial = eanResponse[0].CODIGO_MATERIAL;
        const cantidadEAN = eanResponse[0].CANTIDAD || 1; // Usar cantidad del EAN o 1 si no viene
        $("#codigo_material").val(codigoMaterial);
        $("#cantidad").val(cantidadEAN); // Establecer cantidad desde respuesta de CargarEAN
        
        // 2. Verificar si existe en la factura
        const facturaDetalleResponse = await $.ajax({
            url: '../models/Auditoria_facturas.php',
            type: 'POST',
            data: {
                op: 'Codigo_material-Factura_detalle',
                codigo_material: codigoMaterial,
                numero_factura: numeroFactura
            },
            dataType: 'json'
        });
        
        if (!facturaDetalleResponse || facturaDetalleResponse.length === 0) {
            // El producto no está en la factura, registrar en el log con estado "ERROR NO ESTA EN FACTURA"
            const numeroAuditoria = $("#numeroAuditoria").val();
            
            // Registrar el error en el log de auditoría
            try {
                await $.ajax({
                    url: '../models/Auditoria_facturas.php',
                    type: 'POST',
                    data: {
                        op: 'Sumar_cantidad_auditoria',
                        numero_factura: numeroFactura,
                        posicion_factura: '0', // No hay posición válida
                        cantidad: parseFloat($("#cantidad").val()),
                        numero_auditoria: numeroAuditoria,
                        codigo_material: codigoMaterial,
                        ean: ean,
                        tipo_factura: $("#displayTipoFactura").text(),
                        estado: "ERROR NO ESTA EN FACTURA" // Estado cuando el producto no está en la factura
                    },
                    dataType: 'json'
                });
            } catch (err) {
                // Ignorar errores en el registro del log
            }
            
            sweetAlert({
                title: 'Error',
                text: 'Este producto no se encuentra en la factura actual',
                type: 'error',
                confirmButtonText: 'Aceptar'
            });
            $("#btnGuardarAuditoria").html('<i class="bi bi-save"></i> Guardar');
            $("#btnGuardarAuditoria").prop("disabled", false);
            return;
        }
        
        // Procesar según las reglas
        // Buscar la primera posición con cantidad disponible
        let actualizado = false;
        let itemsDisponibles = [];
        
        for (const item of facturaDetalleResponse) {
            const cantidadDisponible = parseFloat(item.CANTIDAD) - parseFloat(item.CANTIDAD_AUDITADA || 0);
            // Leer la cantidad ACTUALIZADA del campo (no la que teníamos al inicio)
            const cantidadAuditada = parseFloat($("#cantidad").val());
            
            // Guardar item y su cantidad disponible para análisis
            itemsDisponibles.push({
                posicion: item.POSICION_FACTURA,
                disponible: cantidadDisponible,
                total: parseFloat(item.CANTIDAD)
            });
            
            // Si la cantidad disponible es mayor o igual a la cantidad a auditar
            if (cantidadDisponible >= cantidadAuditada) {
                // Actualizar esta posición
                try {
                    // Obtener el número de auditoría del input oculto en el encabezado
                    const numeroAuditoria = $("#numeroAuditoria").val();
                    
                    console.log('Usando número de auditoría:', numeroAuditoria);
                    
                    if (!numeroAuditoria) {
                        console.warn('Número de auditoría no disponible');
                    }
                    
                    const response = await $.ajax({
                        url: '../models/Auditoria_facturas.php',
                        type: 'POST',
                        data: {
                            op: 'Sumar_cantidad_auditoria',
                            numero_factura: numeroFactura,
                            posicion_factura: item.POSICION_FACTURA,
                            cantidad: cantidadAuditada,
                            numero_auditoria: numeroAuditoria,
                            codigo_material: codigoMaterial,
                            ean: ean,
                            tipo_factura: $("#displayTipoFactura").text(),
                            estado: "BIEN PRODUCTO CORRECTO" // Estado correcto cuando producto está en factura y cantidad es correcta
                        },
                        dataType: 'json'
                    });
                    
                    // Log respuesta para depurar
                    console.log('Respuesta Sumar_cantidad_auditoria (primera posición):', response);
                    actualizado = true;
                    break;
                } catch (error) {
                    console.error('Error en la actualización:', error);
                    // Continuar con el procesamiento aunque haya error
                }
            }
        }
        
        // Si no encontramos una posición con suficiente cantidad disponible
        if (!actualizado) {
            // Calcular cantidad total disponible sumando todas las posiciones
            let cantidadTotalDisponible = 0;
            itemsDisponibles.forEach(item => {
                cantidadTotalDisponible += item.disponible;
            });
            
            // Leer la cantidad ACTUALIZADA del campo (no la que teníamos al inicio)
            const cantidadAuditada = parseFloat($("#cantidad").val());
            
            // Log para depuración
            console.log('Diagnóstico de cantidades:', {
                itemsDisponibles,
                cantidadTotalDisponible,
                cantidadAuditada,
                codigoMaterial
            });
            
            // Si la cantidad total disponible es mayor o igual a la cantidad a auditar
            if (cantidadTotalDisponible >= cantidadAuditada) {
                let cantidadRestante = cantidadAuditada;
                
                // Distribuir la cantidad entre las posiciones disponibles
                for (const item of itemsDisponibles) {
                    if (item.disponible > 0) {
                        const cantidadActualizar = Math.min(cantidadRestante, item.disponible);
                        
                        // Obtener el número de auditoría del input oculto en el encabezado
                        const numeroAuditoria = $("#numeroAuditoria").val();
                        
                        console.log('Distribuyendo cantidad - Usando número de auditoría:', numeroAuditoria);
                        
                        if (!numeroAuditoria) {
                            console.warn('Número de auditoría no disponible en distribucíon de cantidad');
                        }
                        
                        const response = await $.ajax({
                            url: '../models/Auditoria_facturas.php',
                            type: 'POST',
                            data: {
                                op: 'Sumar_cantidad_auditoria',
                                numero_factura: numeroFactura,
                                posicion_factura: item.posicion,
                                cantidad: cantidadActualizar,
                                numero_auditoria: numeroAuditoria,
                                codigo_material: codigoMaterial,
                                ean: ean,
                                tipo_factura: $("#displayTipoFactura").text(),
                                estado: "BIEN PRODUCTO CORRECTO" // Estado correcto para distribución de cantidad
                            },
                            dataType: 'json'
                        });
                        
                        // Log respuesta para depurar
                        console.log('Respuesta Sumar_cantidad_auditoria (distribución):', response);
                        
                        cantidadRestante -= cantidadActualizar;
                        if (cantidadRestante <= 0) {
                            break;
                        }
                    }
                }
                
                actualizado = true;
            } else {
                // Mostrar mensaje de error pero permitir guardar
                sweetAlert({
                    title: 'Advertencia',
                    text: 'La cantidad ingresada excede la cantidad disponible para auditar. Se guardará la auditoría pero las cantidades exceden lo facturado.',
                    type: 'warning',
                    confirmButtonText: 'Continuar'
                }).then(() => {
                    // Limpiar el campo EAN cuando se cierra el mensaje de advertencia
                    $("#ean").val("").focus();
                    // Actualizar la primera posición encontrada con toda la cantidad
                    if (itemsDisponibles.length > 0) {
                        // Obtener el número de auditoría del input oculto en el encabezado
                        const numeroAuditoria = $("#numeroAuditoria").val();
                        const codigoMaterial = $("#codigo_material").val();
                        const ean = $("#ean").val();
                        
                        console.log('Caso advertencia - Usando número de auditoría:', numeroAuditoria);
                        
                        $.ajax({
                            url: '../models/Auditoria_facturas.php',
                            type: 'POST',
                            data: {
                                op: 'Sumar_cantidad_auditoria',
                                numero_factura: numeroFactura,
                                posicion_factura: itemsDisponibles[0].posicion,
                                cantidad: cantidadAuditada,
                                numero_auditoria: numeroAuditoria,
                                codigo_material: codigoMaterial,
                                ean: ean,
                                tipo_factura: $("#displayTipoFactura").text(),
                                estado: "SE EXEDE UND DE FACTURA" // Estado cuando la cantidad excede lo disponible
                            },
                            dataType: 'json'
                        }).then((response) => {
                            // Log respuesta para depurar
                            console.log('Respuesta Sumar_cantidad_auditoria (caso advertencia):', response);
                            
                            // Recargar detalles de la factura
                            loadFacturaDetalles(tipoFactura, numeroFactura);
                        });
                    }
                });
                
                $("#btnGuardarAuditoria").html('<i class="bi bi-save"></i> Guardar');
                $("#btnGuardarAuditoria").prop("disabled", false);
                return;
            }
        }
        
        // Si se actualizó correctamente, simplemente recargar sin mostrar mensaje
        if (actualizado) {
            // Limpiar campos
            $("#ean").val('').focus();
            $("#cantidad").val('');
            $("#codigo_material").val('');
            
            // Recargar detalles de la factura
            loadFacturaDetalles(tipoFactura, numeroFactura);
        }
    } catch (error) {
        console.error('Error al procesar EAN:', error);
        sweetAlert({
            title: 'Error',
            text: 'Ocurrió un error al procesar el código EAN',
            type: 'error',
            confirmButtonText: 'Aceptar'
        });
    } finally {
        // Restaurar botón
        $("#btnGuardarAuditoria").html('<i class="bi bi-save"></i> Guardar');
        $("#btnGuardarAuditoria").prop("disabled", false);
    }
}
