<?php
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
	include('../models/funciones.php');
	session_start();
	Redireccionar();
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con Tarjeta</title>
    <!-- Librerías necesarias para OpenPay Colombia -->
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
    <script type="text/javascript" src="https://resources.openpay.co/openpay.v1.min.js"></script>
    <script type='text/javascript' src="https://resources.openpay.co/openpay-data.v1.min.js"></script>
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .payment-container {
            max-width: 1000px;
            width: 100%;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .payment-header {
            background: linear-gradient(135deg, #3949ab 0%, #1a237e 100%);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }
        
        .payment-header h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .payment-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .payment-steps {
            display: flex;
            justify-content: space-around;
            padding: 15px 0;
            background-color: rgba(255,255,255,0.1);
            margin-top: 15px;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: white;
            color: #3949ab;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 5px;
            position: relative;
            z-index: 2;
        }
        
        .step.active .step-number {
            background-color: #4caf50;
            color: white;
        }
        
        .step-label {
            font-size: 12px;
            color: white;
        }
        
        .step-connector {
            position: absolute;
            top: 15px;
            height: 2px;
            background-color: white;
            width: 100%;
            left: 50%;
            opacity: 0.3;
        }
        
        .payment-body {
            padding: 30px;
        }
        
        .payment-form-step {
            display: none;
        }
        
        .payment-form-step.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #3949ab;
            outline: none;
            box-shadow: 0 0 0 3px rgba(57, 73, 171, 0.1);
        }
        
        /* Estilos para la tarjeta con efecto flip */
        .card-container {
            width: 350px;
            height: 220px;
            position: relative;
            perspective: 1000px;
            margin: 30px auto;
        }
        
        .credit-card {
            width: 100%;
            height: 100%;
            position: absolute;
            transform-style: preserve-3d;
            transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            cursor: pointer;
        }
        
        .credit-card.flipped {
            transform: rotateY(180deg);
        }
        
        .credit-card-front, .credit-card-back {
            width: 100%;
            height: 100%;
            position: absolute;
            backface-visibility: hidden;
            border-radius: 15px;
            overflow: hidden;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .credit-card-front {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .credit-card-back {
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            color: white;
            transform: rotateY(180deg);
        }
        
        .card-number {
            font-size: 20px;
            letter-spacing: 2px;
            text-align: center;
            margin-top: 20px;
            font-family: 'Courier New', monospace;
        }
        
        .card-holder {
            text-transform: uppercase;
            font-size: 14px;
        }
        
        .card-expiration {
            font-size: 14px;
        }
        
        .card-expiration span {
            font-weight: bold;
        }
        
        .card-brand {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
        }
        
        .card-chip {
            width: 50px;
            height: 40px;
            background: linear-gradient(135deg, #ffd700 0%, #b8860b 100%);
            border-radius: 5px;
        }
        
        .card-black-strip {
            height: 50px;
            background-color: #000;
            margin: 20px -20px;
        }
        
        .card-signature {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }
        
        .card-signature-strip {
            flex: 1;
            height: 40px;
            background-color: #f1f1f1;
            margin-right: 10px;
            display: flex;
            align-items: center;
            font-family: 'Brush Script MT', cursive;
            font-size: 20px;
            padding-left: 10px;
            color: #555;
        }
        
        .card-cvv {
            width: 60px;
            height: 40px;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            color: #333;
        }
        
        .card-info {
            font-size: 12px;
            opacity: 0.8;
            text-align: center;
            margin-top: 10px;
        }
        
        /* Estilos para botones */
        .btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: none;
            padding: 12px 25px;
            font-size: 14px;
            line-height: 1.5;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            margin: 5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3949ab 0%, #1a237e 100%);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #303f9f 0%, #1a237e 100%);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #78909c 0%, #546e7a 100%);
            color: white;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #607d8b 0%, #455a64 100%);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-test {
            background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
            color: white;
        }
        
        .btn-test:hover {
            background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-column {
            flex: 1;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-4 {
            margin-top: 25px;
        }
        
        .mb-2 {
            margin-bottom: 10px;
        }
        
        .security-badges {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        
        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #555;
        }
        
        .security-badge i {
            font-size: 16px;
            color: #3949ab;
        }
        
        /* Estilos para métodos de pago */
        .payment-methods-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px 0;
        }
        
        .payment-method-option {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 25px;
            width: calc(50% - 10px);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-method-option:hover {
            border-color: #3949ab;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .payment-method-option.selected {
            border-color: #3949ab;
            background-color: rgba(57, 73, 171, 0.05);
        }
        
        .payment-method-icon {
            margin-bottom: 15px;
            color: #3949ab;
        }
        
        .payment-method-option h4 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .payment-method-option p {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>"  id="org" readonly/>
    <div class="payment-container">
        <div class="payment-header">
            <h2>Pago con Tarjeta</h2>
            <p>Realiza tu pago de manera segura y rápida</p>
        </div>
        <div class="payment-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <div class="step-label">Datos Personales</div>
            </div>
            <div class="step-connector"></div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-label">Método de Pago</div>
            </div>
            <div class="step-connector"></div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-label">Datos del Pago</div>
            </div>
            <div class="step-connector"></div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-label">Confirmación</div>
            </div>
        </div>
        <div class="payment-body">
            <div class="payment-form-step active">
                <h3 class="mb-2">Información del Pago</h3>
                <form action="../models/ProcesarPago.php" method="POST" id="payment-form">
                    <input type="hidden" name="token_id" id="token_id">
                    <input type="hidden" name="device_session_id" id="device_session_id">
                    <input type="hidden" name="amount" id="card-amount">
                    <input type="hidden" name="description" id="card-description">
                    <input type="hidden" name="customer_name" id="card-name">
                    <input type="hidden" name="last_name" id="card-last-name">
                    <input type="hidden" name="email" id="card-email">
                    <input type="hidden" name="phone_number" id="card-phone">
                    
                    <!-- Primera parte: Información básica -->
                    <div class="step-content" id="step1-content">
                        <div class="form-group">
                            <label for="amount">Monto a Pagar (COP)</label>
                            <input type="number" class="form-control" id="amount" name="amount" min="1" step="0.01" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Descripción</label>
                            <input type="text" class="form-control" id="description" name="description" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-column">
                                <div class="form-group">
                                    <label for="name">Nombre</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="form-column">
                                <div class="form-group">
                                    <label for="last_name">Apellidos</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-column">
                                <div class="form-group">
                                    <label for="email">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="form-column">
                                <div class="form-group">
                                    <label for="phone_number">Teléfono</label>
                                    <input type="tel" class="form-control" id="phone_number" name="phone_number" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-test" id="fill-test-data">Llenar con datos de prueba</button>
                            <button type="button" class="btn btn-primary" id="next-to-payment-method">Continuar</button>
                        </div>
                    </div>
                    
                    <!-- Segunda parte: Selección de método de pago -->
                    <div class="step-content" id="step2-content" style="display: none;">
                        <h3 class="mb-4">Seleccione su método de pago</h3>
                        
                        <div class="payment-methods-container">
                            <div class="payment-method-option" id="card-payment-method" style="cursor: pointer; user-select: none;" onclick="selectPaymentMethod('card')">
                                <div class="payment-method-icon">
                                    <i class="fas fa-credit-card fa-3x"></i>
                                </div>
                                <h4>Tarjeta de Crédito/Débito</h4>
                                <p>Pague con Visa, Mastercard, American Express y otras tarjetas</p>
                            </div>
                            
                            <div class="payment-method-option" id="pse-payment-method" style="cursor: pointer; user-select: none;" onclick="selectPaymentMethod('pse')">
                                <div class="payment-method-icon">
                                    <i class="fas fa-university fa-3x"></i>
                                </div>
                                <h4>PSE - Pagos en Línea</h4>
                                <p>Pague directamente desde su cuenta bancaria</p>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-secondary" id="back-to-step1-from-method">Regresar</button>
                            <button type="button" class="btn btn-primary" id="continue-with-selected-method" disabled>Continuar con el método seleccionado</button>
                        </div>
                    </div>
                    
                    <!-- Tercera parte: Tarjeta con efecto flip -->
                    <div class="step-content" id="step3-content" style="display: none;">
                        <!-- Tarjeta con efecto flip -->
                        <div class="card-container">
                            <div class="credit-card" id="credit-card">
                                <!-- Frente de la tarjeta -->
                                <div class="credit-card-front">
                                    <div class="card-chip"></div>
                                    <div class="card-brand"><i class="fab fa-cc-visa"></i></div>
                                    <div class="card-number" id="card-display-number">•••• •••• •••• ••••</div>
                                    <div style="display: flex; justify-content: space-between;">
                                        <div class="card-holder">
                                            <div style="font-size: 10px;">TITULAR</div>
                                            <div id="card-display-name">NOMBRE DEL TITULAR</div>
                                        </div>
                                        <div class="card-expiration">
                                            <div style="font-size: 10px;">VÁLIDA HASTA</div>
                                            <div><span id="card-display-month">MM</span>/<span id="card-display-year">AA</span></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Reverso de la tarjeta -->
                                <div class="credit-card-back">
                                    <div class="card-black-strip"></div>
                                    <div class="card-signature">
                                        <div class="card-signature-strip">Firma</div>
                                        <div class="card-cvv" id="card-display-cvv">•••</div>
                                    </div>
                                    <div class="card-info">
                                        Pago procesado a través de OpenPay<br>
                                        Transacción segura con encriptación de 256 bits
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Formulario de tarjeta -->
                        <div class="form-group">
                            <label for="card_holder_name">Nombre del Titular</label>
                            <input type="text" class="form-control" id="card_holder_name" placeholder="Como aparece en la tarjeta" autocomplete="off" data-openpay-card="holder_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="card_number">Número de Tarjeta</label>
                            <input type="text" class="form-control" id="card_number" autocomplete="off" data-openpay-card="card_number" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-column">
                                <div class="form-group">
                                    <label>Fecha de Expiración</label>
                                    <div class="form-row">
                                        <div class="form-column">
                                            <input type="text" class="form-control" placeholder="MM" data-openpay-card="expiration_month" required maxlength="2">
                                        </div>
                                        <div class="form-column">
                                            <input type="text" class="form-control" placeholder="AA" data-openpay-card="expiration_year" required maxlength="2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-column">
                                <div class="form-group">
                                    <label for="cvv2">Código de Seguridad</label>
                                    <input type="text" class="form-control" id="cvv2" placeholder="CVV" autocomplete="off" data-openpay-card="cvv2" required maxlength="4">
                                </div>
                            </div>
                        </div>
                        
                        <div class="security-badges">
                            <div class="security-badge">
                                <i class="fas fa-lock"></i>
                                <span>Pago 100% seguro</span>
                            </div>
                            <div class="security-badge">
                                <i class="fas fa-shield-alt"></i>
                                <span>Encriptación de 256 bits</span>
                            </div>
                            <div class="security-badge">
                                <img src="../resources/images/openpay.png" alt="OpenPay" height="20">
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-secondary" id="back-to-step2">Regresar</button>
                            <button type="button" class="btn btn-test" id="fill-test-card">Llenar tarjeta de prueba</button>
                            <button type="button" class="btn btn-primary" id="pay-button">Pagar ahora</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        // Función para seleccionar el método de pago
        function selectPaymentMethod(method) {
            // Remover selección de todos los métodos
            $(".payment-method-option").removeClass("selected");
            
            // Marcar el método seleccionado
            if (method === 'card') {
                $("#card-payment-method").addClass("selected");
            } else if (method === 'pse') {
                $("#pse-payment-method").addClass("selected");
            }
            
            // Habilitar el botón para continuar
            $("#continue-with-selected-method").prop("disabled", false);
        }
        $(document).ready(function() {
            // Configuración de OpenPay para Colombia
            OpenPay.setId('mbq4wbhlkbzyrdsxz4bv');
            OpenPay.setApiKey('pk_ae48f92fcc484925a30ac8c15df565d8');
            OpenPay.setSandboxMode(true); // true para pruebas, false para producción
            
            // Generar el ID de dispositivo
            var deviceSessionId = OpenPay.deviceData.setup("payment-form", "device_session_id");
            
            // Efecto flip de la tarjeta al hacer clic en CVV
            $("#cvv2").on("focus", function() {
                $("#credit-card").addClass("flipped");
            });
            
            $("#cvv2").on("blur", function() {
                $("#credit-card").removeClass("flipped");
            });
            
            // Actualización en vivo de los datos de la tarjeta
            $("#card_holder_name").on("input", function() {
                const name = $(this).val() || "NOMBRE DEL TITULAR";
                $("#card-display-name").text(name.toUpperCase());
            });
            
            $("#card_number").on("input", function() {
                let number = $(this).val();
                
                // Detectar tipo de tarjeta y actualizar ícono
                const firstDigit = number.charAt(0);
                if (firstDigit === '4') {
                    $(".card-brand").html('<i class="fab fa-cc-visa"></i>');
                } else if (firstDigit === '5') {
                    $(".card-brand").html('<i class="fab fa-cc-mastercard"></i>');
                } else if (firstDigit === '3') {
                    $(".card-brand").html('<i class="fab fa-cc-amex"></i>');
                } else {
                    $(".card-brand").html('<i class="fas fa-credit-card"></i>');
                }
                
                // Formatear número con espacios
                if (number) {
                    if (number.length > 16) number = number.substr(0, 16);
                    number = number.replace(/\s/g, '').replace(/(.{4})/g, "$1 ").trim();
                    $("#card-display-number").text(number);
                } else {
                    $("#card-display-number").text("•••• •••• •••• ••••");
                }
            });
            
            $("[data-openpay-card=expiration_month]").on("input", function() {
                const month = $(this).val() || "MM";
                $("#card-display-month").text(month);
            });
            
            $("[data-openpay-card=expiration_year]").on("input", function() {
                const year = $(this).val() || "AA";
                $("#card-display-year").text(year);
            });
            
            $("#cvv2").on("input", function() {
                const cvv = $(this).val() || "•••";
                $("#card-display-cvv").text(cvv);
            });
            
            // Navegación entre pasos
            $("#next-to-payment-method").on("click", function() {
                if (validateStep1()) {
                    // Transferir datos a los campos ocultos
                    $("#card-amount").val($("#amount").val());
                    $("#card-description").val($("#description").val());
                    $("#card-name").val($("#name").val());
                    $("#card-last-name").val($("#last_name").val());
                    $("#card-email").val($("#email").val());
                    $("#card-phone").val($("#phone_number").val());
                    
                    // Cambiar paso
                    $("#step1-content").hide();
                    $("#step2-content").show();
                    
                    // Actualizar indicadores de paso
                    $(".step").removeClass("active");
                    $(".step:nth-child(3)").addClass("active");
                }
            });
            
            // Selección de método de pago - implementación mejorada
            $(document).on("click", ".payment-method-option", function() {
                console.log("Método de pago clickeado: " + $(this).attr('id'));
                $(".payment-method-option").removeClass("selected");
                $(this).addClass("selected");
                $("#continue-with-selected-method").prop("disabled", false);
            });
            
            // También agregar clicks directos a cada opción
            $("#card-payment-method").click(function(e) {
                console.log("Click directo en tarjeta");
                $(".payment-method-option").removeClass("selected");
                $(this).addClass("selected");
                $("#continue-with-selected-method").prop("disabled", false);
                e.stopPropagation(); // Evitar propagación
            });
            
            $("#pse-payment-method").click(function(e) {
                console.log("Click directo en PSE");
                $(".payment-method-option").removeClass("selected");
                $(this).addClass("selected");
                $("#continue-with-selected-method").prop("disabled", false);
                e.stopPropagation(); // Evitar propagación
            });
            
            // Continuar con el método seleccionado
            $("#continue-with-selected-method").on("click", function() {
                // Verificar qué método fue seleccionado
                if ($("#card-payment-method").hasClass("selected")) {
                    // Ir al paso de tarjeta
                    $("#step2-content").hide();
                    $("#step3-content").show();
                    
                    // Actualizar indicadores de paso
                    $(".step").removeClass("active");
                    $(".step:nth-child(5)").addClass("active");
                } else if ($("#pse-payment-method").hasClass("selected")) {
                    // Aquí iría la lógica para PSE
                    alert("El método PSE está en desarrollo. Por favor seleccione Tarjeta de Crédito/Débito.");
                }
            });
            
            // Volver al paso 1 desde paso 2 (selección de método)
            $("#back-to-step1-from-method").on("click", function() {
                $("#step2-content").hide();
                $("#step1-content").show();
                
                // Actualizar indicadores de paso
                $(".step").removeClass("active");
                $(".step:nth-child(1)").addClass("active");
            });
            
            // Volver al paso 2 desde paso 3 (tarjeta)
            $("#back-to-step2").on("click", function() {
                $("#step3-content").hide();
                $("#step2-content").show();
                
                // Actualizar indicadores de paso
                $(".step").removeClass("active");
                $(".step:nth-child(3)").addClass("active");
            });
            
            // Validación del paso 1
            function validateStep1() {
                let isValid = true;
                $("#step1-content input[required]").each(function() {
                    if ($(this).val().trim() === '') {
                        isValid = false;
                        $(this).addClass("is-invalid");
                    } else {
                        $(this).removeClass("is-invalid");
                    }
                });
                
                if (!isValid) {
                    alert("Por favor complete todos los campos obligatorios");
                }
                
                return isValid;
            }
            
            // Botón para llenar datos de prueba
            $("#fill-test-data").click(function() {
                $("#amount").val("50000");
                $("#description").val("Prueba de pago OpenPay Colombia");
                $("#name").val("Juan");
                $("#last_name").val("Pérez Rodríguez");
                $("#email").val("prueba@correo.co");
                $("#phone_number").val("3001234567");
            });
            
            // Botón para llenar datos de tarjeta de prueba
            $("#fill-test-card").click(function() {
                $("#card_holder_name").val("Juan Pérez Rodríguez").trigger("input");
                $("#card_number").val("4111111111111111").trigger("input");
                $("[data-openpay-card=expiration_month]").val("12").trigger("input");
                $("[data-openpay-card=expiration_year]").val("28").trigger("input");
                $("#cvv2").val("123").trigger("input");
            });
            
            // Manejo del pago con tarjeta
            $('#pay-button').on('click', function(event) {
                event.preventDefault();
                $("#pay-button").prop("disabled", true);
                $("#pay-button").html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
                
                OpenPay.token.extractFormAndCreate('payment-form', successCallback, errorCallback);
            });
            
            // Callback de éxito al crear el token
            var successCallback = function(response) {
                var token_id = response.data.id;
                $('#token_id').val(token_id);
                $('#payment-form').submit();
            };
            
            // Callback de error al crear el token
            var errorCallback = function(response) {
                var desc = response.data.description != undefined ? 
                    response.data.description : response.message;
                    
                alert("ERROR [" + response.status + "] " + desc);
                
                $("#pay-button").prop("disabled", false);
                $("#pay-button").html('Pagar ahora');
            };
        });
    </script>
</body>
</html> 