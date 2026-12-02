<?php
// Prueba_pagos.php - Prueba de integración con OpenPay 
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pruebas de Pago OpenPay</title>
    <!-- jQuery -->
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
  <script src="https://resources.openpay.co/openpay.v1.min.js"></script>
  <script src="https://resources.openpay.co/openpay-data.v1.min.js"></script>
    <style>
        .result-container {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        .json-display {
            font-family: monospace;
            white-space: pre-wrap;
            background-color: #eee;
            padding: 10px;
            border-radius: 5px;
        }
        .spinner-border {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">Pruebas de Pago OpenPay</h1>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Consultar Llaves OpenPay</h3>
            </div>
            <div class="card-body">
                <p class="card-text">Esta prueba consulta las llaves de OpenPay y configura el SDK.</p>
                <div class="mb-3">
                    <label for="org-id" class="form-label">ID de Organización</label>
                    <input type="text" class="form-control" id="org-id" value="1000">
                </div>
                <button id="get-openpay-keys" class="btn btn-success">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" id="keys-spinner" style="display: none;"></span>
                    Obtener Llaves OpenPay
                </button>
                
                <div class="result-container" id="keys-result" style="display: none;">
                    <h4>Respuesta:</h4>
                    <div class="json-display" id="keys-response"></div>
                    
                    <div class="mt-3" id="openpay-config-status">
                        <div class="alert alert-info">OpenPay no configurado aún</div>
                    </div>
                </div>
                
                <!-- Formulario oculto para prueba de tarjeta -->
                <div id="payment-form-container" style="display: none;" class="mt-4 p-3 border rounded bg-light">
                    <h5>Formulario de Prueba para Token OpenPay</h5>
                    <form id="payment-form">
                        <input type="hidden" name="token_id" id="token_id">
                        <input type="hidden" name="device_session_id" id="device_session_id">
                        
                        <div class="mb-3">
                            <label for="card_holder_name" class="form-label">Nombre del titular</label>
                            <input type="text" class="form-control" id="card_holder_name" data-openpay-card="holder_name" value="Juan Pérez">
                        </div>
                        
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Número de tarjeta</label>
                            <input type="text" class="form-control" id="card_number" data-openpay-card="card_number" value="4111111111111111">
                        </div>
                        
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Mes</label>
                                    <input type="text" class="form-control" data-openpay-card="expiration_month" value="12">
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Año</label>
                                    <input type="text" class="form-control" data-openpay-card="expiration_year" value="28">
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="cvv2" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv2" data-openpay-card="cvv2" value="123">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Generar Token</button>
                    </form>
                    
                    <div class="mt-3">
                        <h6>Resultado Token:</h6>
                        <div id="token-result" class="json-display"></div>
                        
                        <div id="charge-section" class="mt-4" style="display: none;">
                            <h6 class="mb-3">Realizar cargo con el token:</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Monto</label>
                                    <input type="number" class="form-control" id="charge-amount" value="10000">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Descripción</label>
                                    <input type="text" class="form-control" id="charge-description" value="Prueba cargo tarjeta">
                                </div>
                            </div>
                            <button type="button" class="btn btn-success mt-3" id="create-charge-btn">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" id="charge-spinner" style="display: none;"></span>
                                Crear cargo
                            </button>
                            
                            <div class="mt-3" id="charge-result-container" style="display: none;">
                                <h6>Resultado del cargo:</h6>
                                <div id="charge-result" class="json-display"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0">Prueba de Pago PSE</h3>
            </div>
            <div class="card-body">
                <p class="card-text">Esta prueba realiza una llamada a Crear_pago_openpay.php con los datos de prueba para la opción Pago_pse.</p>
                <button id="test-pse-payment" class="btn btn-primary">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" id="pse-spinner"></span>
                    Probar Pago PSE
                </button>
                
                <div class="result-container" id="pse-result" style="display: none;">
                    <h4>Respuesta:</h4>
                    <div class="json-display" id="pse-response"></div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title mb-0">Datos de Prueba</h3>
            </div>
            <div class="card-body">
                <h5>Datos del cliente:</h5>
                <pre class="json-display">
{
    "nombre": "Pedro",
    "apellido": "Gutierrez",
    "email": "pedro.gutierrez@company.co",
    "telefono": "571983873875",
    "departamento": "Medellín",
    "ciudad": "Antioquia",
    "direccion": "Avenida 7r bis #144-28 Apartamento 423"
}
                </pre>
                
                <h5>Datos del pago:</h5>
                <pre class="json-display">
{
    "monto": 10000, 
    "descripcion": "pago pse", 
    "iva": "0",
    "org-id": "1000",
    "op": "Pago_pse"
}
                </pre>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Variables globales para las llaves de OpenPay
            let openpayConfig = {
                merchantId: '',
                publicKey: '',
                isSandbox: true,
                configured: false
            };
            
            // Función para obtener las llaves de OpenPay
            function getOpenpayKeys() {
                // Mostrar spinner
                $("#keys-spinner").show();
                $("#get-openpay-keys").attr("disabled", true);
                
                // Obtener ID de organización
                const orgId = $("#org-id").val();
                
                // Datos para la llamada
                const datos = {
                    org: orgId,
                    op: "Consultar_llaves_openpay"
                };
                
                // Realizar llamada AJAX
                $.ajax({
                    url: "https://app.pwmultiroma.com/adg/models/Crear_pago_openpay.php",
                    type: "POST",
                    data: datos,
                    crossDomain: true,
                    xhrFields: {
                        withCredentials: true
                    },
                    success: function(resp) {
                        // Ocultar spinner
                        $("#keys-spinner").hide();
                        $("#get-openpay-keys").attr("disabled", false);
                        
                        // Mostrar la respuesta cruda para debugging
                        console.log("Respuesta cruda:", resp);
                        let respObj;
                            
                        // Parsear respuesta con manejo robusto de errores
                        try {
                            // Si es una cadena, intentar parsearla como JSON
                            if (typeof resp === 'string') {
                                // Verificar si hay contenido
                                if (!resp.trim()) {
                                    throw new Error("Respuesta vacía del servidor");
                                }
                                respObj = JSON.parse(resp);
                            } else {
                                // Ya es un objeto
                                respObj = resp;
                            }
                            
                            // Mostrar respuesta formateada
                            $("#keys-response").text(JSON.stringify(respObj, null, 2));
                            $("#keys-result").show();
                            
                            // Verificar si hay error en la respuesta
                            if (respObj && respObj.error) {
                                $("#openpay-config-status").html(
                                    `<div class="alert alert-danger">Error del servidor: ${respObj.error}</div>`
                                );
                                return;
                            }
                            
                            // Verificar si tenemos las llaves necesarias
                            if (respObj && respObj.MerchantId && respObj.LlavePublica) {
                                // Guardar en la configuración
                                openpayConfig.merchantId = respObj.MerchantId;
                                openpayConfig.publicKey = respObj.LlavePublica;
                                openpayConfig.isSandbox = respObj.Entorno && respObj.Entorno.toLowerCase() !== 'produccion';
                                
                                // Configurar OpenPay
                                configureOpenPay();
                                
                                // Mostrar formulario de prueba de tarjeta
                                $("#payment-form-container").show();
                            } else {
                                $("#openpay-config-status").html(
                                    `<div class="alert alert-danger">Error: Faltan datos necesarios para configurar OpenPay</div>`
                                );
                            }
                        } catch (e) {
                            console.error("Error al procesar la respuesta:", e);
                            $("#openpay-config-status").html(
                                `<div class="alert alert-danger">Error al procesar la respuesta: ${e.message}</div>`
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        // Ocultar spinner
                        $("#keys-spinner").hide();
                        $("#get-openpay-keys").attr("disabled", false);
                        
                        // Mostrar error
                        $("#keys-response").html(`<div class="alert alert-danger">Error: ${error}</div>`);
                        $("#keys-result").show();
                        console.error("Error en la llamada AJAX:", xhr, status, error);
                    }
                });
            }
            
            // Función para configurar OpenPay con las llaves obtenidas
            function configureOpenPay() {
                try {
                    // Configurar OpenPay con las llaves obtenidas
                    OpenPay.setId(openpayConfig.merchantId);
                    OpenPay.setApiKey(openpayConfig.publicKey);
                    OpenPay.setSandboxMode(openpayConfig.isSandbox);
                    
                    // Generar el ID de dispositivo (debe hacerse después de configurar OpenPay)
                    var deviceSessionId = OpenPay.deviceData.setup("payment-form", "device_session_id");
                    
                    // Establecer el ID en el campo oculto y marcar como configurado
                    $("#device_session_id").val(deviceSessionId);
                    openpayConfig.configured = true;
                    
                    // Log del ID generado
                    console.log("Device Session ID generado:", deviceSessionId);
                    
                    // Actualizar estado en la UI
                    $("#openpay-config-status").html(`
                        <div class="alert alert-success">
                            <p><strong>OpenPay configurado correctamente:</strong></p>
                            <ul>
                                <li>Merchant ID: ${openpayConfig.merchantId}</li>
                                <li>Modo: ${openpayConfig.isSandbox ? 'Sandbox' : 'Producción'}</li>
                                <li>Device Session ID: ${deviceSessionId}</li>
                            </ul>
                        </div>
                    `);
                    
                    return true;
                } catch (e) {
                    console.error("Error al configurar OpenPay:", e);
                    $("#openpay-config-status").html(
                        `<div class="alert alert-danger">Error al configurar OpenPay: ${e.message}</div>`
                    );
                    return false;
                }
            }
            
            // Manejar evento submit del formulario de prueba
            $("#payment-form").on("submit", function(e) {
                e.preventDefault();
                
                if (!openpayConfig.configured) {
                    $("#token-result").html(`<div class="alert alert-danger">OpenPay no ha sido configurado</div>`);
                    return;
                }
                
                // Crear token
                OpenPay.token.create({
                    "card_number": document.querySelector("[data-openpay-card=card_number]").value,
                    "holder_name": document.querySelector("[data-openpay-card=holder_name]").value,
                    "expiration_year": document.querySelector("[data-openpay-card=expiration_year]").value,
                    "expiration_month": document.querySelector("[data-openpay-card=expiration_month]").value,
                    "cvv2": document.querySelector("[data-openpay-card=cvv2]").value
                }, success_callback, error_callback);
            });
            
            // Callback de éxito para la generación de token
            function success_callback(response) {
                console.log("Token creado exitosamente:", response);
                const token_id = response.data.id;
                
                // Usar jQuery para establecer el valor del token
                $("#token_id").val(token_id);
                
                // Mostrar respuesta usando template literal más limpio
                $("#token-result").html(`
                    <div class="alert alert-success">
                        <p><strong>Token creado exitosamente:</strong> ${token_id}</p>
                        <pre>${JSON.stringify(response.data, null, 2)}</pre>
                    </div>
                `);
                
                // Mostrar la sección de cargo con animación
                $("#charge-section").slideDown(300);
            }
            
            // Callback de error para la generación de token
            function error_callback(response) {
                console.error("Error al generar token:", response);
                
                // Extraer mensaje de error
                const errorMsg = response.data ? response.data.description : 'Error desconocido';
                
                // Mostrar error con mejor formato
                $("#token-result").html(`
                    <div class="alert alert-danger">
                        <p><strong>Error al generar token:</strong> ${errorMsg}</p>
                        <pre>${JSON.stringify(response, null, 2)}</pre>
                    </div>
                `);
            }
            
            // Función para realizar la llamada AJAX a Crear_pago_openpay.php con datos de prueba
            function testPsePago() {
                // Mostrar spinner
                $("#pse-spinner").show();
                $("#test-pse-payment").attr("disabled", true);
                
                // Datos de prueba
                var datos = {
                    // Datos del cliente
                    nombre: "Pedro",
                    apellido: "Gutierrez",
                    email: "pedro.gutierrez@company.co",
                    telefono: "571983873875",
                    departamento: "Medellín",
                    ciudad: "Antioquia",
                    direccion: "Avenida 7r bis #144-28 Apartamento 423",
                    
                    // Datos del pago
                    monto: 10000,
                    descripcion: "pago pse",
                    iva: "0",
                    org: "1000",
                    op: "Pago_pse"
                };
                
                // Realizar llamada AJAX
                $.ajax({
                    url: "https://app.pwmultiroma.com/adg/models/Crear_pago_openpay.php",
                    type: "POST",
                    data: datos,
                    crossDomain: true,
                    xhrFields: {
                        withCredentials: true // Permite enviar cookies en peticiones cross-domain
                    },
                    success: function(resp) {
                        // Ocultar spinner
                        $("#pse-spinner").hide();
                        $("#test-pse-payment").attr("disabled", false);
                        
                        // Mostrar respuesta
                        var responseText = typeof resp === 'string' ? resp : JSON.stringify(resp, null, 2);
                        $("#pse-response").text(responseText);
                        $("#pse-result").show();
                        
                        // Verificar si hay una URL de redirección y mostrar botón
                        try {
                            var respObj = typeof resp === 'string' ? JSON.parse(resp) : resp;
                            if (respObj && respObj.url) {
                                // Crear botón de redirección
                                var redirectButton = '<div class="mt-3"><a href="' + respObj.url + '" target="_blank" class="btn btn-success">Ir a la página de pago</a></div>';
                                $("#pse-result").append(redirectButton);
                            }
                        } catch (e) {
                            console.error("Error al procesar la respuesta JSON:", e);
                        }
                    },
                    error: function(xhr, status, error) {
                        // Ocultar spinner
                        $("#pse-spinner").hide();
                        $("#test-pse-payment").attr("disabled", false);
                        
                        // Mostrar error
                        $("#pse-response").html('<div class="alert alert-danger">Error: ' + error + '</div>');
                        $("#pse-result").show();
                        console.error("Error en la llamada AJAX:", xhr, status, error);
                    }
                });
            }
            
            // Función para crear cargo con el token generado
            function createCharge() {
                // Obtener token_id y device_session_id usando jQuery
                const token_id = $("#token_id").val();
                const device_session_id = $("#device_session_id").val();
                
                // Validar token
                if (!token_id) {
                    $("#charge-result")
                        .html(`<div class="alert alert-warning">Debe generar un token primero</div>`)
                        .parent().show();
                    return;
                }
                
                // Verificar que tengamos el device_session_id
                if (!device_session_id) {
                    $("#charge-result").html(`
                        <div class="alert alert-warning">
                            <p>El Device Session ID aún no ha sido generado.</p>
                            <p>Por favor espere unos segundos y vuelva a intentarlo.</p>
                        </div>
                    `);
                    $("#charge-result-container").show();
                    console.warn("El device_session_id no ha sido generado todavía");
                    return;
                }
                
                // Mostrar el device_session_id que se va a usar
                console.log("Usando device_session_id:", device_session_id);
                
                // Mostrar spinner y deshabilitar botón
                $("#charge-spinner").show();
                $("#create-charge-btn").prop("disabled", true);
                
                // Obtener datos del formulario
                const amount = $("#charge-amount").val();
                const description = $("#charge-description").val();
                const orgId = $("#org-id").val();
                
                // Datos para la petición
                const datos = {
                    // Datos del cliente (los mismos de la prueba PSE)
                    nombre: "Pedro",
                    apellido: "Gutierrez",
                    email: "pedro.gutierrez@company.co",
                    telefono: "571983873875",
                    departamento: "Medellín",
                    ciudad: "Antioquia",
                    direccion: "Avenida 7r bis #144-28 Apartamento 423",
                    
                    // Datos específicos del cargo
                    token_id: token_id,
                    deviceId: device_session_id,
                    monto: amount,
                    descripcion: description,
                    org: orgId,
                    op: "Crear_cargo_tarjeta"
                };
                
                console.log("Enviando petición de cargo:", datos);
                
                // Configuración común de la solicitud AJAX
                const ajaxSettings = {
                    url: "https://app.pwmultiroma.com/adg/models/Crear_pago_openpay.php",
                    type: "POST",
                    data: datos,
                    crossDomain: true,
                    xhrFields: { withCredentials: true },
                    // Handlers para inicio y finalización independientemente del resultado
                    beforeSend: function() {
                        $("#charge-spinner").show();
                        $("#create-charge-btn").prop("disabled", true);
                    },
                    complete: function() {
                        $("#charge-spinner").hide();
                        $("#create-charge-btn").prop("disabled", false);
                    }
                };
                
                // Realizar la llamada AJAX con manejo de promesas
                $.ajax(ajaxSettings)
                    .done(function(resp) {
                        console.log("Respuesta del cargo:", resp);
                        
                        // Función para mostrar el contenedor de resultados
                        const showResults = function(content) {
                            $("#charge-result").html(content);
                            $("#charge-result-container").slideDown(300);
                        };
                        
                        // Procesar respuesta
                        try {
                            // Parsear respuesta si es necesario
                            let respObj = (typeof resp === 'string' && resp.trim()) ? JSON.parse(resp) : resp;
                            
                            if (!respObj) {
                                throw new Error("Respuesta vacía o inválida del servidor");
                            }
                            
                            // Preparar el HTML para la respuesta
                            let resultHtml = '';
                            
                            // Agregar mensaje de estado según el resultado
                            if (respObj.success || respObj.status === 'completed') {
                                resultHtml += `
                                    <div class="alert alert-success mb-3">
                                        <p><strong>Cargo creado exitosamente</strong></p>
                                        <p>ID: ${respObj.id || 'N/A'}</p>
                                        <p>Autorización: ${respObj.authorization || 'N/A'}</p>
                                        <p>Estado: ${respObj.status || 'N/A'}</p>
                                    </div>
                                `;
                            } else if (respObj.error) {
                                resultHtml += `<div class="alert alert-danger mb-3">Error: ${respObj.error}</div>`;
                            }
                            
                            // Agregar la respuesta JSON formateada
                            resultHtml += `<pre>${JSON.stringify(respObj, null, 2)}</pre>`;
                            showResults(resultHtml);
                            
                        } catch (e) {
                            console.error("Error al procesar la respuesta del cargo:", e);
                            showResults(`<div class="alert alert-danger">Error al procesar respuesta: ${e.message}</div>`);
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error("Error en la llamada AJAX del cargo:", xhr.responseText);
                        $("#charge-result").html(`<div class="alert alert-danger">Error: ${error}</div>`);
                        $("#charge-result-container").slideDown(300);
                    });
            }
            
            // Asignar eventos a los botones
            $("#get-openpay-keys").on("click", function() {
                getOpenpayKeys();
            });
            
            $("#test-pse-payment").on("click", function() {
                testPsePago();
            });
            
            $("#create-charge-btn").on("click", function() {
                createCharge();
            });
        });
    </script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>