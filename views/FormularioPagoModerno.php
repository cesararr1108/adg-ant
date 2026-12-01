<?php
// FormularioPagoModerno_Simple.php - Versión simplificada del formulario de pagos
include('../models/funciones.php');
session_start();
Redireccionar();
?>  
<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selección de Método de Pago</title>
    <!-- jQuery -->
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
    <!-- Incluir OpenPay JS -->    
    <script type="text/javascript" src="https://resources.openpay.co/openpay.v1.min.js"></script>
    <script type='text/javascript' src="https://resources.openpay.co/openpay-data.v1.min.js"></script>
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Tipografía Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            max-width: 800px;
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
            font-weight: 700;
            letter-spacing: 0.3px;
            margin-bottom: 10px;
        }
        
        .payment-header p {
            font-size: 14px;
            font-weight: 400;
            opacity: 0.85;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #1a237e;
            margin-bottom: 6px;
        }

        .section-title i {
            color: #3949ab;
            margin-right: 8px;
        }

        .section-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 22px;
        }

        /* Tarjeta de estado del pago (comprobante) */
        .status-card {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 35px 30px;
            margin-top: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .status-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 30px;
        }

        .status-icon.success { background-color: #e8f5e9; color: #2e7d32; }
        .status-icon.error   { background-color: #fdecea; color: #c62828; }

        .status-card h3 {
            font-size: 22px;
            font-weight: 600;
            color: #212121;
            margin-bottom: 8px;
        }

        .status-card > p {
            color: #666;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .status-details {
            max-width: 400px;
            margin: 0 auto;
            text-align: left;
            border-top: 1px solid #eee;
        }

        .status-details .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .detail-row .detail-label { color: #777; }

        .detail-row .detail-value {
            color: #212121;
            font-weight: 600;
            text-align: right;
            word-break: break-all;
        }

        .detail-value.mono {
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }

        /* Mensajes de estado (verificando, esperando, error) */
        .alert {
            border-radius: 10px;
            padding: 22px 24px;
            border: 1px solid transparent;
            text-align: center;
        }

        .alert h3 { font-size: 18px; font-weight: 600; margin-bottom: 10px; }
        .alert h3 i { margin-right: 8px; }
        .alert p { font-size: 14px; margin-bottom: 8px; }

        .alert-info    { background-color: #e8eaf6; border-color: #c5cae9; color: #283593; }
        .alert-success { background-color: #e8f5e9; border-color: #c8e6c9; color: #1b5e20; }
        .alert-warning { background-color: #fff8e1; border-color: #ffecb3; color: #7c5c10; }
        .alert-danger  { background-color: #fdecea; border-color: #f5c6cb; color: #b71c1c; }

        .progress {
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar { background-color: #3949ab; height: 100%; }
        .progress-bar.bg-warning { background-color: #f0ad4e; }

        .mt-3 { margin-top: 15px; }
        .text-muted { color: #6b7280; }

        .openpay-logo {
            display: block;
            width: min(180px, 60%);
            height: auto;
            margin: 18px auto 0;
        }
        
        .payment-body {
            padding: 30px;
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
        
        /* Estilos más destacados para selección */
        .payment-method-option.selected {
            border-color: #3949ab !important;
            background-color: rgba(57, 73, 171, 0.2) !important;
            box-shadow: 0 0 15px rgba(57, 73, 171, 0.5) !important;
            transform: translateY(-5px);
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
            background-color: #fff;
            border: 1px solid #3949ab;
            color: #3949ab;
        }

        .btn-secondary:hover {
            background-color: #eef0ff;
        }

        .terms-dialog {
            width: min(680px, calc(100% - 40px));
            max-height: 85vh;
            margin: auto;
            padding: 0;
            border: 0;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }

        .terms-dialog::backdrop {
            background-color: rgba(0,0,0,0.55);
        }

        .terms-dialog-header,
        .terms-dialog-footer {
            padding: 18px 24px;
        }

        .terms-dialog-header {
            border-bottom: 1px solid #ddd;
        }

        .terms-dialog-body {
            padding: 24px;
            overflow-y: auto;
            line-height: 1.6;
            color: #333;
        }

        .terms-dialog-body p,
        .terms-dialog-body ul {
            margin-bottom: 16px;
        }

        .terms-dialog-body ul {
            padding-left: 24px;
        }

        .terms-dialog-footer {
            border-top: 1px solid #ddd;
            text-align: right;
        }

        .contact-footer {
            padding: 22px 30px;
            background-color: #f5f7fa;
            border-top: 1px solid #ddd;
            color: #333;
            text-align: center;
            line-height: 1.6;
        }

        .contact-footer h2 {
            margin-bottom: 8px;
            color: #1a237e;
            font-size: 20px;
        }

        .contact-footer a {
            color: #3949ab;
            text-decoration: none;
        }

        .contact-footer a:hover {
            text-decoration: underline;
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
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h2>Seleccione su método de pago</h2>
            <p>Elija la opción con la que desea realizar su pago de forma rápida y segura</p>
        </div>
        <div class="payment-body">
            <!-- Contenedor principal para la selección de método de pago -->
            <div id="payment-method-selection">
                <div class="payment-methods-container">
                    <div class="payment-method-option" id="card-payment-method" style="display: none;">
                        <div class="payment-method-icon">
                            <i class="fas fa-credit-card fa-3x"></i>
                        </div>
                        <h4>Tarjeta de Crédito/Débito</h4>
                        <p>Pague con Visa, Mastercard, American Express y otras tarjetas</p>
                    </div>
                    
                    <div class="payment-method-option" id="pse-payment-method">
                        <div class="payment-method-icon">
                            <i class="fas fa-university fa-3x"></i>
                        </div>
                        <h4>PSE - Pagos en Línea <?php
                            $nombresOrg = array('1000' => 'MULTIDROGAS', '2000' => 'DF ROMA');
                            $numOrg = isset($_SESSION["ses_NumOrg"]) ? trim((string)$_SESSION["ses_NumOrg"]) : '';
                            echo isset($nombresOrg[$numOrg]) ? $nombresOrg[$numOrg] : $numOrg;
                        ?></h4>
                        <p>Pague directamente desde su cuenta bancaria</p>
                        <img class="openpay-logo" src="https://www.openpay.co/_ipx/_/img/header/openpay-color.svg" alt="Openpay">
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary" id="continue-with-selected-method" disabled>Continuar con el método seleccionado</button>
                    <button type="button" class="btn btn-secondary" id="show-terms">Conocer términos y condiciones</button>
                </div>
            </div>
            
            <!-- Contenedor para la tarjeta (inicialmente oculto) -->
            <div id="credit-card-container" style="display: none;">
                <h3 class="text-center mb-2">Ingrese los datos de su tarjeta</h3>
                
                <!-- Tarjeta con efecto flip -->
                <div class="card-container">
                    <div class="credit-card" id="credit-card">
                        <!-- Frente de la tarjeta -->
                        <div class="credit-card-front">
                            <div class="card-chip"></div>
                            <div class="card-brand"><i class="fas fa-credit-card"></i></div>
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
                
                <!-- Formulario para ingresar los datos de la tarjeta -->
                <form id="payment-form">
                    <!-- Campos ocultos necesarios para OpenPay -->
                    <input type="hidden" name="token_id" id="token_id">
                    <input type="hidden" name="device_session_id" id="device_session_id">
                    <input type="hidden" name="org" id="org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" >
                    <input type="hidden" name="brand" id="brand">
                    <input type="hidden" name="card_type" id="card_type">
                    
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="card_holder_name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Nombre del Titular</label>
                        <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                            id="card_holder_name" placeholder="Como aparece en la tarjeta" autocomplete="off" data-openpay-card="holder_name" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="card_number" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Número de Tarjeta</label>
                        <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                            id="card_number" autocomplete="off" data-openpay-card="card_number" required>
                    </div>
                    
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Fecha de Expiración</label>
                                <div style="display: flex; gap: 15px;">
                                    <div style="flex: 1;">
                                        <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                            placeholder="MM" data-openpay-card="expiration_month" required maxlength="2">
                                    </div>
                                    <div style="flex: 1;">
                                        <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                            placeholder="AA" data-openpay-card="expiration_year" required maxlength="2">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <div>
                                <label for="cvv2" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Código de Seguridad</label>
                                <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="cvv2" placeholder="CVV" autocomplete="off" data-openpay-card="cvv2" required maxlength="4">
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="button" class="btn btn-primary" id="back-to-payment-methods">Regresar</button>
                        <button type="submit" class="btn btn-primary" id="pay-button" style="margin-left: 10px;">Continuar</button>
                    </div>
                </form>
            </div>
            
            <!-- Contenedor para datos personales y de pago (inicialmente oculto) -->
            <div id="personal-data-container" style="display: none;">
                <h3 class="text-center mb-2">Ingrese sus datos personales y de pago</h3>
                
                <form id="personal-data-form">
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="customer_name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Nombre</label>
                                <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="customer_name" name="customer_name" required>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="customer_last_name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Apellido</label>
                                <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="customer_last_name" name="customer_last_name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="customer_email" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Email</label>
                                <input type="email" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="customer_email" name="customer_email" required>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="customer_phone" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Teléfono</label>
                                <input type="tel" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="customer_phone" name="customer_phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Campos de departamento y ciudad -->
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="departamento" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Departamento</label>
                                <select style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="departamento" name="departamento" required>
                                    <option value="">Seleccione departamento</option>
                                </select>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="ciudad" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Ciudad</label>
                                <select style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                    id="ciudad" name="ciudad" required disabled>
                                    <option value="">Seleccione ciudad</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Campo de dirección -->
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="direccion" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Dirección</label>
                        <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                            id="direccion" name="direccion" placeholder="Ej: Calle 123 # 45-67, Apto 101" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="payment_amount" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Valor a pagar</label>
                        <input type="number" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                            id="payment_amount" name="payment_amount" min="1" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="total_amount" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Total a pagar (con 2.30% de servicios + IVA)</label>
                        <input type="number" style="width: 100%; padding: 12px 15px; border: 1px solid #28a745; border-radius: 8px; font-size: 14px; background-color: #f8fff9;" 
                            id="total_amount" name="total_amount" readonly>
                        <div id="card-fee-info" style="margin-top: 5px; padding: 8px; background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 4px; font-size: 12px; color: #856404;">
                            <i class="fas fa-info-circle"></i> Se aplicará un costo adicional del 2.30% + IVA (19%) por concepto de servicios de la pasarela de pagos.
                        </div>
                        <div id="amount-breakdown" style="margin-top: 8px; font-size: 12px; color: #666;">
                            <div>Valor base: $<span id="base-amount-display">0</span></div>
                            <div>Costo pasarela (2.30%): $<span id="fee-amount-display">0</span></div>
                            <div>IVA del costo (19%): $<span id="iva-amount-display">0</span></div>
                            <div><strong>Total: $<span id="total-amount-display">0</span></strong></div>
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="payment_description" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Descripción</label>
                        <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                            id="payment_description" name="payment_description" value="Abono cliente CODIGO_SAP:<?php if(!empty($_SESSION["ses_CodSap"])) {echo  $_SESSION["ses_CodSap"];} ?>" required>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="button" class="btn btn-primary" id="back-to-card">Regresar</button>
                        <button type="button" class="btn btn-primary" id="process-payment-btn" style="margin-left: 10px;">Pagar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contenedor de PSE -->
        <div id="pse-container" style="display: none;" class="payment-container">
            <div class="payment-body">
                <h3 class="section-title"><i class="fas fa-university"></i> Pago por PSE</h3>
                <p class="section-description">Complete los siguientes datos para realizar su pago de forma segura a través de PSE.</p>
                
                <form id="pse-form" class="payment-form">
                    <!-- Datos personales -->
                    <div class="form-section">
                        <h4>Datos personales</h4>
                        
                        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <div style="flex: 1;">
                                <div class="form-group">
                                    <label for="pse_nombre" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Nombre</label>
                                    <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                        id="pse_nombre" name="nombre" required>
                                </div>
                            </div>
                            <div style="flex: 1;">
                                <div class="form-group">
                                    <label for="pse_apellido" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Apellido</label>
                                    <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                        id="pse_apellido" name="apellido" required>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <div style="flex: 1;">
                                <div class="form-group">
                                    <label for="pse_email" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Email</label>
                                    <input type="email" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                        id="pse_email" name="email" required>
                                </div>
                            </div>
                            <div style="flex: 1;">
                                <div class="form-group">
                                    <label for="pse_telefono" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Teléfono</label>
                                    <input type="tel" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                        id="pse_telefono" name="telefono" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="pse_documento" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Documento de identidad</label>
                            <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                id="pse_documento" name="documento" required>
                        </div>
                        
                        <!-- Campos de departamento y ciudad -->
                        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                            <div style="flex: 1;">
                                <div class="form-group">
                                    <label for="pse_departamento" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Departamento</label>
                                    <select style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                        id="pse_departamento" name="departamento" required>
                                        <option value="">Seleccione departamento</option>
                                    </select>
                                </div>
                            </div>
                            <div style="flex: 1;">
                                <div class="form-group">
                                    <label for="pse_ciudad" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Ciudad</label>
                                    <select style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                        id="pse_ciudad" name="ciudad" required disabled>
                                        <option value="">Seleccione ciudad</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Campo de dirección -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="pse_direccion" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Dirección</label>
                            <input type="text" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                id="pse_direccion" name="direccion" placeholder="Ej: Calle 123 # 45-67, Apto 101" required>
                        </div>
                    </div>
                    
                    <!-- Datos del pago -->
                    <div class="form-section" style="margin-top: 30px;">
                        <h4>Datos del pago</h4>
                        
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="pse_monto" style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;">Monto</label>
                            <input type="number" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" 
                                id="pse_monto" name="monto" min="1" required>
                        </div>
                        
                        <!-- Campo oculto para descripción -->
                        <input type="hidden" id="pse_descripcion" name="descripcion" value="ORG:<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>-SAP:<?php if(!empty($_SESSION["ses_CodSap"])) {echo  $_SESSION["ses_CodSap"];} ?>">
                        
                        <!-- Campo oculto para código SAP -->
                        <input type="hidden" id="pse_codsap" name="codsap" value="<?php if(!empty($_SESSION["ses_CodSap"])) {echo $_SESSION["ses_CodSap"];} ?>">
                        <input type="hidden" name="org" id="pse_org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo $_SESSION["ses_NumOrg"];} ?>" >
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="button" class="btn btn-secondary" id="back-to-payment-methods-from-pse">Regresar</button>
                        <button type="button" class="btn btn-primary" id="process-pse-btn" style="margin-left: 10px;">Pagar con PSE</button>
                    </div>
                </form>
                
                <div id="pse-result-container" style="display: none; margin-top: 20px;">
                    <div id="pse-result"></div>
                </div>
            </div>
        </div>
        <footer class="contact-footer">
            <h2>Contáctanos</h2>
            <p><strong>Montería:</strong></p>
            <p>Km 3 vía Planeta Rica, Parque Logístico San Jerónimo, lotes 4 y 5</p>
            <p>Correo: <a href="mailto:sistemas@multidrogas.com">sistemas@multidrogas.com</a></p>
            <p>Teléfono: <a href="tel:+573107450518">310 745 0518</a></p>
            <p><a href="../resources/Plantilla_Politica_Privacidad_Sitio_Web.pdf" target="_blank" rel="noopener noreferrer"><i class="fas fa-shield-alt"></i> Políticas de privacidad</a></p>
        </footer>
    </div>

    <dialog class="terms-dialog" id="terms-dialog" aria-labelledby="terms-dialog-title">
        <div class="terms-dialog-header">
            <h2 id="terms-dialog-title">Términos y condiciones</h2>
        </div>
        <div class="terms-dialog-body">
            <p><strong>Métodos de pago:</strong></p>
            <p>Los métodos de pago disponibles en el sitio web de www.pwmultiroma.com son:</p>
            <ul>
                <li>Pagos en línea (tarjeta de crédito o débito, PSE, pagos en efectivo en tiendas aliadas) mediante la pasarela de pagos Openpay.</li>
            </ul>
            <p>Desde nuestro Ecommerce no capturamos, almacenamos ni transmitimos datos transaccionales. Para esto contamos con los servicios de Openpay, que es una plataforma de pagos certificada; que garantiza la seguridad de todas las transacciones por medio de software de encriptación, procedimientos de validación y medidas robustas de protección de datos a nivel bancario (certificación PCI nivel 1). Por eso realizar los pagos en nuestro sitio web es seguro.</p>
            <p>Si su pago es con PSE, la pasarela de pagos Openpay se encarga de comunicarlo directamente con su banco a través de ACH, al pagar a través de este canal, está utilizando los procesos de seguridad de su propio banco quien es el que valida su clave principal y segunda clave si es el caso.</p>
        </div>
        <div class="terms-dialog-footer">
            <button type="button" class="btn btn-primary" id="close-terms">Cerrar</button>
        </div>
    </dialog>
    
    <script>
        // Variables globales para las llaves de OpenPay
        let openpayConfig = {
            merchantId: '',
            publicKey: '',
            isSandbox: true,
            configured: false
        };
        
        $(document).ready(function() {
            // Inicializar OpenPay con valores de prueba para empezar
            getOpenpayKeys();

            const termsDialog = document.getElementById("terms-dialog");
            $("#show-terms").on("click", function() {
                termsDialog.showModal();
            });
            $("#close-terms").on("click", function() {
                termsDialog.close();
            });
            termsDialog.addEventListener("click", function(event) {
                if (event.target === termsDialog) {
                    termsDialog.close();
                }
            });
            
            // Selección de método de pago
            $(".payment-method-option").on("click", function() {
                // Quitar selección de todas las opciones
                $(".payment-method-option").removeClass("selected");
                
                // Marcar la opción seleccionada
                $(this).addClass("selected");
                
                // Habilitar el botón de continuar
                $("#continue-with-selected-method").prop("disabled", false);
            });
            
            // Continuar con el método seleccionado
            $("#continue-with-selected-method").on("click", function() {
                // Verificar qué método fue seleccionado
                if ($("#card-payment-method").hasClass("selected")) {
                    // Mostrar el formulario de tarjeta
                    $("#payment-method-selection").hide();
                    $("#credit-card-container").show().addClass("fade-in");
                } else if ($("#pse-payment-method").hasClass("selected")) {
                    // Mostrar el formulario PSE
                    $("#payment-method-selection").hide();
                    $("#pse-container").show().addClass("fade-in");
                }
            });
            
            // Navegación entre formularios
            $("#back-to-payment-methods").on("click", function() {
                $("#credit-card-container").hide();
                $("#payment-method-selection").show().addClass("fade-in");
            });
            
            $("#back-to-payment-methods-from-pse").on("click", function() {
                $("#pse-container").hide();
                $("#payment-method-selection").show().addClass("fade-in");
            });
            
            $("#back-to-card").on("click", function() {
                $("#personal-data-container").hide();
                $("#credit-card-container").show().addClass("fade-in");
            });
            
            // Procesar pago PSE
            $("#process-pse-btn").off("click.psePayment").on("click.psePayment", function() {
                const boton = $(this);
                if (boton.prop("disabled")) return;

                boton.prop("disabled", true);
                if (!validatePseForm()) {
                    boton.prop("disabled", false);
                    return;
                }

                boton.html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
                processPsePay();
            });
            
            // Cargar los departamentos al inicio para ambos formularios
            cargarDepartamentos();
            
            // Evento change para departamento en formulario de tarjeta
            $("#departamento").on("change", function() {
                const deptoId = $(this).val();
                if (deptoId) {
                    cargarCiudades(deptoId);
                } else {
                    $("#ciudad").empty().append('<option value="">Seleccione ciudad</option>');
                    $("#ciudad").prop("disabled", true);
                }
            });
            
            // Evento change para departamento en formulario PSE
            $("#pse_departamento").on("change", function() {
                const deptoId = $(this).val();
                if (deptoId) {
                    cargarCiudadesPSE(deptoId);
                } else {
                    $("#pse_ciudad").empty().append('<option value="">Seleccione ciudad</option>');
                    $("#pse_ciudad").prop("disabled", true);
                }
            });
            
            $("#back-to-card").on("click", function() {
                $("#personal-data-container").hide();
                $("#credit-card-container").show().addClass("fade-in");
            });
            
            // Procesamiento del pago al hacer clic en "Pagar"
            $("#process-payment-btn").on("click", function() {
                if (validatePersonalDataForm()) {
                    createCharge();
                }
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
            
            // Efecto flip de la tarjeta al hacer clic en CVV
            $("#cvv2").on("focus", function() {
                $("#credit-card").addClass("flipped");
            });
            
            $("#cvv2").on("blur", function() {
                $("#credit-card").removeClass("flipped");
            });
            
            $("#cvv2").on("input", function() {
                const cvv = $(this).val() || "•••";
                $("#card-display-cvv").text(cvv);
            });
            
            // Manejar envío del formulario de tarjeta
            $("#payment-form").on("submit", function(e) {
                e.preventDefault();
                
                if (!openpayConfig.configured) {
                    alert("OpenPay no ha sido configurado");
                    return;
                }
                
                // Mostrar indicador de carga en el botón
                $("#pay-button").prop("disabled", true);
                $("#pay-button").html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
                
                // Crear token usando los datos del formulario
                OpenPay.token.create({
                    "card_number": document.querySelector("[data-openpay-card=card_number]").value,
                    "holder_name": document.querySelector("[data-openpay-card=holder_name]").value,
                    "expiration_year": document.querySelector("[data-openpay-card=expiration_year]").value,
                    "expiration_month": document.querySelector("[data-openpay-card=expiration_month]").value,
                    "cvv2": document.querySelector("[data-openpay-card=cvv2]").value
                }, success_callback, error_callback);
            });
        });
        
        // Función para validar el formulario de datos personales
        function validatePersonalDataForm() {
            let isValid = true;
            
            // Validar campos requeridos
            $("#personal-data-form input[required]").each(function() {
                if ($(this).val().trim() === '') {
                    isValid = false;
                    $(this).css('border-color', '#dc3545');
                } else {
                    $(this).css('border-color', '#ddd');
                }
            });
            
            // Validar email con expresión regular
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const email = $("#customer_email").val().trim();
            if (email && !emailRegex.test(email)) {
                isValid = false;
                $("#customer_email").css('border-color', '#dc3545');
            }
             
            // Validar que el monto sea un número positivo
            const amount = parseFloat($("#payment_amount").val());
            if (isNaN(amount) || amount <= 0) {
                isValid = false;
                $("#payment_amount").css('border-color', '#dc3545');
            }
            
            // Mostrar mensaje de error si no es válido
            if (!isValid) {
                alert("Por favor complete correctamente todos los campos requeridos");
            }
            
            return isValid;
        }
        
        // Función para procesar el pago con la tarjeta
        function createCharge() {
            // Verificar que tengamos un token y device_session_id
            const token_id = $("#token_id").val();
            const deviceSessionId = $("#device_session_id").val();
            
            if (!token_id) {
                alert("No se ha generado un token de tarjeta válido");
                return;
            }
            
            if (!deviceSessionId) {
                alert("No se ha generado un ID de dispositivo");
                return;
            }
            
            // Mostrar indicador de carga
            $("#process-payment-btn").prop("disabled", true);
            $("#process-payment-btn").html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
            
            // Obtener datos del formulario
            const datos = {
                nombre: $("#customer_name").val(),
                apellido: $("#customer_last_name").val(),
                email: $("#customer_email").val(),
                telefono: $("#customer_phone").val(),
                monto: parseFloat($("#total_amount").val()) || parseFloat($("#payment_amount").val()),
                descripcion: $("#payment_description").val(),
                token_id: token_id,
                deviceId: deviceSessionId,
                brand: $("#brand").val(),
                card_type: $("#card_type").val(),
                org: $("#org").val(),  
                op: "Crear_cargo_tarjeta"
            };
            
            console.log("Enviando petición de cargo:", datos);
            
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
                    // Ocultar indicador de carga
                    $("#process-payment-btn").prop("disabled", false);
                    $("#process-payment-btn").html('Pagar');
                    
                    console.log("Respuesta del cargo:", resp);
                    
                    try {
                        // Parsear respuesta si es necesario
                        let respObj;
                        if (typeof resp === 'string') {
                            respObj = JSON.parse(resp);
                        } else {
                            respObj = resp;
                        }
                        
                        // Verificar si hay error en la respuesta
                        if (respObj && respObj.error) {
                            // Mostrar error
                            alert("Error en el procesamiento del pago: " + respObj.error);
                            return;
                        }
                        
                        // Mostrar éxito
                        $("#personal-data-container").html(`
                            <div class="alert alert-success" style="padding: 20px; margin-top: 20px;">
                                <h3><i class="fas fa-check-circle"></i> Pago procesado correctamente</h3>
                                <p>Su pago ha sido procesado exitosamente.</p>
                                <p><strong>ID de transacción:</strong> ${respObj.id || 'N/A'}</p>
                                <p><strong>Estado:</strong> ${respObj.status || 'Completado'}</p>
                                <p><strong>Monto:</strong> $${datos.monto.toLocaleString('es-CO')}</p>
                                <hr>
                                <div class="text-center">
                                    <button type="button" class="btn btn-primary" onclick="location.reload();">Realizar otro pago</button>
                                </div>
                            </div>
                        `);
                    } catch (e) {
                        console.error("Error al procesar la respuesta:", e);
                        alert("Error al procesar la respuesta del servidor");
                    }
                },
                error: function(xhr, status, error) {
                    // Ocultar indicador de carga
                    $("#process-payment-btn").prop("disabled", false);
                    $("#process-payment-btn").html('Pagar');
                    
                    console.error("Error en la llamada AJAX:", error);
                    alert("Error en la comunicación con el servidor: " + error);
                }
            });
        }
        
        // Función para obtener las llaves de OpenPay
        function getOpenpayKeys() {
            // Obtener ID de organización
            const orgId = $("#org").val();
            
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
                    // Mostrar la respuesta para depuración
                    console.log("Respuesta de llaves OpenPay:", resp);
                    
                    try {
                        // Parsear respuesta si es necesario
                        let respObj;
                        if (typeof resp === 'string') {
                            if (!resp.trim()) {
                                console.error("Respuesta vacía del servidor");
                                return;
                            }
                            respObj = JSON.parse(resp);
                        } else {
                            respObj = resp;
                        }
                        
                        // Verificar si hay error en la respuesta
                        if (respObj && respObj.error) {
                            console.error("Error en la respuesta del servidor:", respObj.error);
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
                        } else {
                            console.warn("Faltan datos necesarios para configurar OpenPay");
                            // Usar datos de prueba como fallback
                            openpayConfig.merchantId = 'mzdtln0bmtms6o3kck8f';
                            openpayConfig.publicKey = 'pk_f0660ad5a39241464f297eb1f8272eae';
                            openpayConfig.isSandbox = true;
                            configureOpenPay();
                        }
                    } catch (e) {
                        console.error("Error al procesar la respuesta:", e);
                        // Usar datos de prueba como fallback
                        openpayConfig.merchantId = 'mzdtln0bmtms6o3kck8f';
                        openpayConfig.publicKey = 'pk_f0660ad5a39241464f297eb1f8272eae';
                        openpayConfig.isSandbox = true;
                        configureOpenPay();
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error en la llamada AJAX:", error);
                    
                    // Usar datos de prueba como fallback
                    openpayConfig.merchantId = 'mzdtln0bmtms6o3kck8f';
                    openpayConfig.publicKey = 'pk_f0660ad5a39241464f297eb1f8272eae';
                    openpayConfig.isSandbox = true;
                    configureOpenPay();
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
                
                return true;
            } catch (e) {
                console.error("Error al configurar OpenPay:", e);
                return false;
            }
        }
        
        // Callback de éxito para la generación de token
        function success_callback(response) {
            console.log("Token creado exitosamente:", response);
            
            // Obtener los datos del token
            const token_id = response.data.id;
            const card_brand = response.data.card.brand || '';
            const card_type = response.data.card.type || '';
            
            // Guardar todos los valores en los campos hidden
            $("#token_id").val(token_id);
            $("#brand").val(card_brand);
            $("#card_type").val(card_type);
            
            // Mostrar mensaje discreto de éxito
            const successMsg = $("<div class='alert alert-success' style='margin-bottom: 15px;'>");
            successMsg.html(`Token generado exitosamente. <strong>Marca:</strong> ${card_brand}, <strong>Tipo:</strong> ${card_type}`);
            $("#payment-form").prepend(successMsg);
            
            // Reactivar botón y cambiar etiqueta
            $("#pay-button").prop("disabled", false);
            $("#pay-button").html('Continuar');
            
            // Mostrar el siguiente paso - formulario de datos personales
            $("#credit-card-container").hide();
            $("#personal-data-container").show().addClass("fade-in");
            
            // Enfocar el primer campo del formulario de datos personales
            $("#customer_name").focus();
            
            // Configurar cálculo automático del total con 2.30% + IVA
            setupCardFeeCalculation();
        }
        
        // Callback de error para la generación de token
        function error_callback(response) {
            console.error("Error al generar token:", response);
            
            // Extraer mensaje de error
            const errorMsg = response.data ? response.data.description : 'Error desconocido';
            
            // Mostrar error
            alert("Error al generar token: " + errorMsg);
            
            // Reactivar botón
            $("#pay-button").prop("disabled", false);
            $("#pay-button").html('Continuar');
        }
        
        // Función para configurar el cálculo automático del cargo por pasarela
        function setupCardFeeCalculation() {
            // Calcular cuando cambie el valor base
            $("#payment_amount").on("input", function() {
                const baseAmount = parseFloat($(this).val()) || 0;
                
                if (baseAmount > 0) {
                    // Calcular 2.30% adicional
                    const feeAmount = baseAmount * 0.023;
                    // Calcular IVA del 19% sobre el costo de la pasarela
                    const ivaAmount = feeAmount * 0.19;
                    const totalAmount = baseAmount + feeAmount + ivaAmount;
                    
                    // Actualizar displays
                    $("#base-amount-display").text(baseAmount.toLocaleString('es-CO'));
                    $("#fee-amount-display").text(feeAmount.toFixed(2));
                    $("#iva-amount-display").text(ivaAmount.toFixed(2));
                    $("#total-amount-display").text(totalAmount.toFixed(2));
                    
                    // Actualizar campo total (solo lectura)
                    $("#total_amount").val(totalAmount.toFixed(2));
                    
                    // Mostrar información
                    $("#card-fee-info").show();
                    $("#amount-breakdown").show();
                } else {
                    // Ocultar información si no hay monto
                    $("#card-fee-info").hide();
                    $("#amount-breakdown").hide();
                    $("#total_amount").val('');
                }
            });
            
            // Calcular inicialmente si ya hay un valor
            $("#payment_amount").trigger("input");
        }
        
        // Función para validar el formulario de datos personales
        function validatePersonalDataForm() {
            let isValid = true;
            
            // Validar campos requeridos
            $("#personal-data-form input[required]").each(function() {
                if ($(this).val().trim() === '') {
                    isValid = false;
                    $(this).css('border-color', '#dc3545');
                } else {
                    $(this).css('border-color', '#ddd');
                }
            });
            
            // Validar selects requeridos
            $("#personal-data-form select[required]").each(function() {
                if ($(this).val() === '' || $(this).val() === null) {
                    isValid = false;
                    $(this).css('border-color', '#dc3545');
                } else {
                    $(this).css('border-color', '#ddd');
                }
            });
            
            // Validar email con expresión regular
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const email = $("#customer_email").val().trim();
            if (email && !emailRegex.test(email)) {
                isValid = false;
                $("#customer_email").css('border-color', '#dc3545');
            }
            
            // Validar que el monto sea un número positivo
            const amount = parseFloat($("#payment_amount").val());
            if (isNaN(amount) || amount <= 0) {
                isValid = false;
                $("#payment_amount").css('border-color', '#dc3545');
            }
            
            // Mostrar mensaje de error si no es válido
            if (!isValid) {
                alert("Por favor complete correctamente todos los campos requeridos");
            }
            
            return isValid;
        }
        
        // Función para procesar el pago con la tarjeta
        function createCharge() {
                // Obtener token_id y device_session_id usando jQuery
                const token_id = $("#token_id").val();
                const device_session_id = $("#device_session_id").val();
                const card_brand = $("#brand").val();
                const card_type = $("#card_type").val();
                
                // Validar token
                if (!token_id) {
                    alert("No se ha generado un token de tarjeta válido");
                    return;
                }
                
                // Verificar que tengamos el device_session_id
                if (!device_session_id) {
                    alert("No se ha generado un ID de dispositivo");
                    return;
                }
                
                // Mostrar indicador de carga
                $("#process-payment-btn").prop("disabled", true);
                $("#process-payment-btn").html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
                
                // Obtener datos del formulario de datos personales
                const nombre = $("#customer_name").val();
                const apellido = $("#customer_last_name").val();
                const email = $("#customer_email").val();
                const telefono = $("#customer_phone").val();
                const monto = parseFloat($("#total_amount").val()) || parseFloat($("#payment_amount").val());
                const descripcion = $("#payment_description").val();
                
                // Datos de ubicación
                const departamento = $("#departamento option:selected").text();
                const ciudad = $("#ciudad").val();
                const direccion = $("#direccion").val();
                
                // Obtener el valor de organización
                const orgId = $("#org").val();
                
                // Datos para la petición
                const datos = {
                    // Datos del cliente
                    nombre: nombre,
                    apellido: apellido,
                    email: email,
                    telefono: telefono,
                    departamento: departamento,
                    ciudad: ciudad,
                    direccion: direccion,
                    
                    // Datos específicos de la tarjeta
                    token_id: token_id,
                    deviceId: device_session_id,
                    brand: card_brand,
                    card_type: card_type,
                    
                    // Datos del pago
                    monto: monto,
                    descripcion: descripcion,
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
                            // Mostrar la respuesta completa para depuración
                            console.log("Respuesta completa recibida:", resp);
                            
                            // Parsear respuesta si es necesario
                            let respObj;
                            if (typeof resp === 'string') {
                                try {
                                    respObj = JSON.parse(resp);
                                    console.log("Respuesta parseada:", respObj);
                                } catch (parseError) {
                                    console.error("Error al parsear la respuesta JSON:", parseError);
                                    throw new Error("Formato de respuesta inválido");
                                }
                            } else {
                                respObj = resp;
                            }
                            
                            // Añadir depuración adicional
                            console.log("Tipo de respObj:", typeof respObj);
                            console.log("Contenido de respObj:", JSON.stringify(respObj));
                            console.log("Propiedades de respObj:", Object.keys(respObj));
                            
                            // Extraer los datos de la respuesta (puede estar anidada)
                            if (respObj.data) {
                                console.log("Datos anidados encontrados en .data");
                                respObj = respObj.data;
                            } else if (respObj.response) {
                                console.log("Datos anidados encontrados en .response");
                                respObj = respObj.response; 
                            } else if (respObj.result) {
                                console.log("Datos anidados encontrados en .result");
                                respObj = respObj.result;
                            }
                            
                            if (!respObj) {
                                throw new Error("Respuesta vacía o inválida del servidor");
                            }
                            
                            // Verificar si la transacción fue exitosa
                            const isSuccess = respObj && respObj.success === true;
                            
                            // Mostrar el panel de resultados con toda la información disponible
                            $("#personal-data-container").html(`
                                ${isSuccess ? `
                                <div class="alert alert-success" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-check-circle"></i> Pago procesado correctamente</h3>
                                    <p>Su pago ha sido procesado exitosamente.</p>
                                    <p><strong>ID de transacción:</strong> ${respObj.id || 'N/A'}</p>
                                    <p><strong>Autorización:</strong> ${respObj.authorization || 'N/A'}</p>
                                    <p><strong>Estado:</strong> ${respObj.status || 'Completado'}</p>
                                    <p><strong>Fecha:</strong> ${respObj.operation_date || new Date().toISOString()}</p>
                                    <p><strong>Monto:</strong> $${(respObj.amount || datos.monto).toLocaleString('es-CO')} ${respObj.currency || 'COP'}</p>
                                </div>
                                ` : `
                                <div class="alert alert-danger" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-exclamation-circle"></i> Error en el procesamiento del pago</h3>
                                    <p>Se presentó un error con este pago. Vuelva a intentarlo.</p>
                                    <p><strong>Mensaje:</strong> ${respObj.error || 'Error no especificado'}</p>
                                </div>
                                `}
                                
                                ${isSuccess ? `
                                <div class="card mt-3">
                                    <div class="card-header bg-light">
                                        <strong>Información de la tarjeta</strong>
                                    </div>
                                    <div class="card-body">
                                        ${respObj.card ? `
                                            <p><strong>Tipo:</strong> ${respObj.card.type || 'N/A'}</p>
                                            <p><strong>Marca:</strong> ${respObj.card.brand || 'N/A'}</p>
                                            <p><strong>Número:</strong> ${respObj.card.card_number || '****'}</p>
                                            <p><strong>Titular:</strong> ${respObj.card.holder_name || 'N/A'}</p>
                                            <p><strong>Banco:</strong> ${respObj.card.bank_name || 'N/A'}</p>
                                        ` : 'Información de tarjeta no disponible'}
                                    </div>
                                </div>
                                ` : ''}
                                
                                <div class="card mt-3">
                                    <div class="card-header bg-light">
                                        <strong>Respuesta del servidor</strong>
                                    </div>
                                    <div class="card-body">
                                        <pre style="white-space: pre-wrap; word-break: break-all; max-height: 300px; overflow-y: auto;">${JSON.stringify(respObj, null, 2)}</pre>
                                    </div>
                                </div>
                                
                                <hr>
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-${isSuccess ? 'primary' : 'danger'}" onclick="location.reload();">${isSuccess ? 'Realizar otro pago' : 'Intentar nuevamente'}</button>
                                </div>
                            `);
                            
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
        
        // Función para cargar departamentos desde el servidor
        function cargarDepartamentos() {
            $.ajax({
                url: '../models/FormularioPagoModerno.php',
                type: 'POST',
                dataType: 'json',
                data: { op: 'DEPARTAMENTOS' },
                success: function(response) {
                    if (response && response.length > 0) {
                        // Limpiar y añadir opción por defecto
                        $("#departamento").empty().append('<option value="">Seleccione departamento</option>');
                        $("#pse_departamento").empty().append('<option value="">Seleccione departamento</option>');
                        
                        // Ordenar alfabéticamente los departamentos
                        response.sort(function(a, b) {
                            return a.DEPARTAMENTO.localeCompare(b.DEPARTAMENTO);
                        });
                        
                        // Agregar opciones al select para ambos formularios
                        $.each(response, function(i, depto) {
                            $("#departamento").append(`<option value="${depto.ID_DEPTO}">${depto.DEPARTAMENTO}</option>`);
                            $("#pse_departamento").append(`<option value="${depto.ID_DEPTO}">${depto.DEPARTAMENTO}</option>`);
                        });
                        
                        // Habilitar los selects
                        $("#departamento").prop("disabled", false);
                        $("#pse_departamento").prop("disabled", false);
                        
                        console.log('Departamentos cargados correctamente para ambos formularios');
                    } else {
                        console.error('No se recibieron datos de departamentos');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar departamentos:', error);
                }
            });
        }

        // Función para cargar ciudades según el departamento seleccionado (formulario de tarjeta)
        function cargarCiudades(deptoId) {
            $.ajax({
                url: '../models/FormularioPagoModerno.php',
                type: 'POST',
                dataType: 'json',
                data: { 
                    op: 'CIUDAD', 
                    depto: deptoId 
                },
                success: function(response) {
                    if (response && response.length > 0) {
                        // Limpiar y añadir opción por defecto
                        $("#ciudad").empty().append('<option value="">Seleccione ciudad</option>');
                        
                        // Ordenar alfabéticamente las ciudades
                        response.sort(function(a, b) {
                            return a.MUNICIPIO.localeCompare(b.MUNICIPIO);
                        });
                        
                        // Agregar opciones al select
                        $.each(response, function(i, ciudad) {
                            $("#ciudad").append(`<option value="${ciudad.MUNICIPIO}">${ciudad.MUNICIPIO}</option>`);
                        });
                        
                        // Habilitar el select
                        $("#ciudad").prop("disabled", false).trigger('change');
                        console.log('Ciudades cargadas para formulario de tarjeta');
                    } else {
                        console.error('No se recibieron datos de ciudades para el departamento:', deptoId);
                        $("#ciudad").empty().append('<option value="">No hay ciudades disponibles</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar ciudades:', error);
                }
            });
        }

        // Función para cargar ciudades según el departamento seleccionado (formulario PSE)
        function cargarCiudadesPSE(deptoId) {
            $.ajax({
                url: '../models/FormularioPagoModerno.php',
                type: 'POST',
                dataType: 'json',
                data: { 
                    op: 'CIUDAD', 
                    depto: deptoId 
                },
                success: function(response) {
                    if (response && response.length > 0) {
                        // Limpiar y añadir opción por defecto
                        $("#pse_ciudad").empty().append('<option value="">Seleccione ciudad</option>');
                        
                        // Ordenar alfabéticamente las ciudades
                        response.sort(function(a, b) {
                            return a.MUNICIPIO.localeCompare(b.MUNICIPIO);
                        });
                        
                        // Agregar opciones al select
                        $.each(response, function(i, ciudad) {
                            $("#pse_ciudad").append(`<option value="${ciudad.MUNICIPIO}">${ciudad.MUNICIPIO}</option>`);
                        });
                        
                        // Habilitar el select
                        $("#pse_ciudad").prop("disabled", false).trigger('change');
                        console.log('Ciudades cargadas para formulario PSE');
                    } else {
                        console.error('No se recibieron datos de ciudades para el departamento (PSE):', deptoId);
                        $("#pse_ciudad").empty().append('<option value="">No hay ciudades disponibles</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar ciudades PSE:', error);
                }
            });
        }
        
        // Función para validar el formulario de PSE
        function validatePseForm() {
            let isValid = true;
            
            // Validar campos requeridos
            $("#pse-form input[required]").each(function() {
                if ($(this).val().trim() === '') {
                    isValid = false;
                    $(this).css('border-color', '#dc3545');
                } else {
                    $(this).css('border-color', '#ddd');
                }
            });
            
            // Validar selects requeridos
            $("#pse-form select[required]").each(function() {
                if ($(this).val() === '' || $(this).val() === null) {
                    isValid = false;
                    $(this).css('border-color', '#dc3545');
                } else {
                    $(this).css('border-color', '#ddd');
                }
            });
            
            // Validar email con expresión regular
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const email = $("#pse_email").val().trim();
            if (email && !emailRegex.test(email)) {
                isValid = false;
                $("#pse_email").css('border-color', '#dc3545');
            }
            
            // Validar que el monto sea un número positivo
            const amount = parseFloat($("#pse_monto").val());
            if (isNaN(amount) || amount <= 0) {
                isValid = false;
                $("#pse_monto").css('border-color', '#dc3545');
            }
            
            // Mostrar mensaje de error si no es válido
            if (!isValid) {
                alert("Por favor complete correctamente todos los campos requeridos");
            }
            
            return isValid;
        }
        
        // Botón para ir al portal bancario si la redirección automática no ocurrió.
        // El link PSE de Openpay es de un solo uso y vence ~20 minutos después de crearse (due_date);
        // pasado ese tiempo, reutilizarlo genera 409 "order_id has already been processed".
        function botonIrAPagar() {
            const url = localStorage.getItem('pse_redirect_url') || '';
            if (!url.startsWith('http')) return '';
            const ts = parseInt(localStorage.getItem('pse_redirect_ts') || '0', 10);
            const VIGENCIA_MS = 20 * 60 * 1000;
            if (ts && (Date.now() - ts) > VIGENCIA_MS) {
                return `<div class="text-center mt-3">
                            <p class="text-muted">El enlace de pago ya expiró. Debe generar un nuevo pago.</p>
                            <button type="button" class="btn btn-primary" onclick="limpiarPagoPendiente();">Realizar un nuevo pago</button>
                        </div>`;
            }
            return `<div class="text-center mt-3">
                        <a href="${url}" target="_blank" rel="noopener" class="btn btn-primary"><i class="fas fa-external-link-alt"></i> Ir a pagar al portal bancario</a>
                    </div>`;
        }

        // Limpia el estado del pago pendiente y reinicia el formulario
        function limpiarPagoPendiente() {
            localStorage.removeItem('pse_payment_pending');
            localStorage.removeItem('pse_order_id');
            localStorage.removeItem('pse_redirect_url');
            localStorage.removeItem('pse_redirect_ts');
            localStorage.removeItem('pse_redirect_clicked');
            location.reload();
        }

        // Función para registrar eventos del flujo PSE en el log del servidor
        function registrarLogPse(evento, detalle) {
            try {
                $.ajax({
                    url: '../models/FormularioPagoModerno.php',
                    type: 'POST',
                    data: {
                        op: 'LOG_PSE',
                        evento: evento,
                        detalle: typeof detalle === 'string' ? detalle : JSON.stringify(detalle)
                    }
                });
            } catch (e) {
                console.error('No se pudo registrar el log PSE:', e);
            }
        }

        // Función para procesar el pago PSE
        function processPsePay() {
            // Mostrar indicador de carga
            $("#process-pse-btn").prop("disabled", true);
            $("#process-pse-btn").html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
            
            // Obtener datos del formulario
            const datos = {
                nombre: $("#pse_nombre").val(),
                apellido: $("#pse_apellido").val(),
                email: $("#pse_email").val(),
                telefono: $("#pse_telefono").val(),
                monto: parseFloat($("#pse_monto").val()),
                descripcion: $("#pse_descripcion").val(),
                documento: $("#pse_documento").val(),
                departamento: $("#pse_departamento option:selected").text(),
                ciudad: $("#pse_ciudad").val(),
                direccion: $("#pse_direccion").val(),
                org: $("#pse_org").val(),
                codsap: $("#pse_codsap").val(),
                op: "Pago_pse"
            };
            
            console.log("Enviando petición PSE:", datos);
            registrarLogPse('SOLICITUD_ENVIADA', { monto: datos.monto, descripcion: datos.descripcion, documento: datos.documento });
            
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
                    // Ocultar indicador de carga
                    console.log("Respuesta del pago PSE:", resp);
                    
                    try {
                        // Añadir depuración adicional
                        console.log("Tipo de resp:", typeof resp);
                        console.log("Contenido de resp:", resp);
                        
                        // Parsear respuesta si es necesario
                        let respObj;
                        if (typeof resp === 'string') {
                            try {
                                respObj = JSON.parse(resp);
                                console.log("Respuesta parseada:", respObj);
                            } catch (parseError) {
                                console.error("Error al parsear la respuesta JSON:", parseError);
                                throw new Error("Formato de respuesta inválido");
                            }
                        } else {
                            respObj = resp;
                        }
                        
                        // Verificar si hay URL de redirección PSE
                        const hasPseUrl = respObj && respObj.url;
                        
                        // Considerar cualquier respuesta con URL como exitosa para PSE
                        const isSuccess = respObj && (respObj.success === true || respObj.status === 'completed' || hasPseUrl);

                        if (hasPseUrl) {
                            registrarLogPse('LINK_GENERADO', { order_id: respObj.order_id || 'N/A', url: respObj.url });
                        } else {
                            registrarLogPse(isSuccess ? 'RESPUESTA_SIN_URL' : 'ERROR_RESPUESTA', { respuesta: JSON.stringify(respObj).substring(0, 1500) });
                        }
                        
                        // Mostrar un contenedor de resultados
                        $("#pse-form").hide();
                        $("#pse-result").html(`
                            ${hasPseUrl ? `
                                <div class="alert alert-info" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-university"></i> Pago PSE en proceso</h3>
                                    <p>Su solicitud de pago ha sido generada correctamente.</p>
                                    <p>Para completar el pago, el portal bancario PSE se abrirá en una nueva ventana en 3 segundos...</p>
                                    <p>Si no se abre automáticamente, use el botón de abajo. Mantenga esta ventana abierta para ver la confirmación del pago.</p>
                                    <div class="progress mt-3" style="height: 5px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                                    </div>
                                    <div class="text-center mt-4">
                                        <a href="${respObj.url}" id="pse-redirect-btn" target="_blank" rel="noopener" class="btn btn-primary btn-lg">
                                            <i class="fas fa-external-link-alt"></i> Ir ahora al portal bancario
                                        </a>
                                    </div>
                                    <p class="mt-3"><strong>ID de operación:</strong> ${respObj.order_id || 'N/A'}</p>
                                </div>
                            ` : isSuccess ? `
                                <div class="alert alert-success" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-check-circle"></i> Solicitud de pago PSE procesada</h3>
                                    <p>Se ha generado correctamente su solicitud de pago.</p>
                                    <p><strong>ID de operación:</strong> ${respObj.id || respObj.order_id || 'N/A'}</p>
                                </div>
                            ` : `
                                <div class="alert alert-danger" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-exclamation-circle"></i> Error en la solicitud de pago</h3>
                                    <p>Se presentó un error con este pago. Vuelva a intentarlo.</p>
                                    <p><strong>Mensaje:</strong> ${respObj.error || 'Error no especificado'}</p>
                                </div>
                            `}
                            
                            <hr>
                            <div class="text-center mt-4">
                                ${!hasPseUrl ? `<button type="button" class="btn btn-${isSuccess ? 'primary' : 'danger'}" onclick="location.reload();">${isSuccess ? 'Realizar otro pago' : 'Intentar nuevamente'}</button>` : ''}
                            </div>
                        `);
                        $("#pse-result-container").show();
                        
                        // Si hay URL de redirección a PSE, configurar redirección automática
                        if (hasPseUrl) {
                            console.log("URL de PSE detectada, configurando redirección automática:", respObj.url);
                            
                            // Registrar que se abrirá la ventana
                            localStorage.setItem('pse_redirect_url', respObj.url);
                            localStorage.setItem('pse_redirect_ts', String(Date.now()));
                            localStorage.setItem('pse_order_id', respObj.order_id || '');
                            localStorage.setItem('pse_payment_pending', 'true');
                            
                            // Abrir automáticamente después de un breve retraso en una NUEVA ventana,
                            // manteniendo esta página abierta para seguir verificando el estado del pago
                            setTimeout(function() {
                                registrarLogPse('REDIRECCION_AUTOMATICA', { order_id: respObj.order_id || 'N/A' });
                                const ventanaPago = window.open(respObj.url, '_blank');
                                if (!ventanaPago) {
                                    // Ventana emergente bloqueada: el usuario puede usar el botón manual
                                    registrarLogPse('POPUP_BLOQUEADO', { order_id: respObj.order_id || 'N/A' });
                                }
                            }, 3000);
                            
                            // Añadir manejador de evento para el botón manual
                            $("#pse-redirect-btn").on('click', function(e) {
                                // No es necesario prevenir el comportamiento predeterminado ya que es un enlace
                                localStorage.setItem('pse_redirect_clicked', 'true');
                                registrarLogPse('REDIRECCION_MANUAL', { order_id: respObj.order_id || 'N/A' });
                            });
                            
                            // Iniciar verificación automática del estado del pago
                            startPaymentStatusPolling(respObj.order_id);
                        }
                        
                    } catch (e) {
                        console.error("Error al procesar la respuesta:", e);
                        registrarLogPse('ERROR_PROCESAR_RESPUESTA', { mensaje: e.message, respuesta: String(resp).substring(0, 1500) });
                        alert("Error al procesar la respuesta del servidor: " + e.message);
                        $("#process-pse-btn").prop("disabled", false);
                        $("#process-pse-btn").html('Pagar con PSE');
                    }
                },
                error: function(xhr, status, error) {
                    // Ocultar indicador de carga
                    $("#process-pse-btn").prop("disabled", false);
                    $("#process-pse-btn").html('Pagar con PSE');
                    
                    console.error("Error en la llamada AJAX:", error);
                    registrarLogPse('ERROR_AJAX', { estado: status, error: String(error), http: xhr.status });
                    alert("Error en la comunicación con el servidor: " + error);
                }
            });
        }
        
        // Variable global para controlar el intervalo de polling
        let paymentPollingInterval = null;
        
        // Función para verificar el estado del pago automáticamente
        function startPaymentStatusPolling(orderId) {
            console.log("Iniciando verificación automática del estado del pago:", orderId);
            
            // Limpiar cualquier intervalo previo
            if (paymentPollingInterval) {
                clearInterval(paymentPollingInterval);
            }
            
            // Verificar cada 5 segundos
            paymentPollingInterval = setInterval(function() {
                checkPaymentStatus(orderId);
            }, 5000);
            
            // Hacer la primera verificación inmediatamente
            checkPaymentStatus(orderId);
        }
        
        // Función para consultar el estado del pago
        function checkPaymentStatus(orderId) {
            console.log("Verificando estado del pago:", orderId);
            
            $.ajax({
                url: "https://app.pwmultiroma.com/adg/models/Crear_pago_openpay.php",
                type: "POST",
                data: {
                    op: "Consultar_estado_pago",
                    order_id: orderId
                },
                crossDomain: true,
                xhrFields: {
                    withCredentials: true
                },
                success: function(resp) {
                    console.log("Estado del pago recibido:", resp);
                    
                    try {
                        // Verificar si la respuesta está vacía
                        if (!resp || resp === '' || resp.trim() === '') {
                            console.log("Respuesta vacía del servidor, el pago aún está en proceso");
                            // Mostrar mensaje de espera
                            $("#pse-result").html(`
                                <div class="alert alert-warning" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-clock"></i> Esperando que termine la operación...</h3>
                                    <p>Estamos esperando la confirmación del banco.</p>
                                    <p><strong>ID de operación:</strong> ${orderId}</p>
                                    ${botonIrAPagar()}
                                    <div class="progress mt-3" style="height: 5px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar" style="width: 100%"></div>
                                    </div>
                                    <p class="mt-3 text-muted"><small>La verificación se realiza automáticamente cada 5 segundos. Por favor no cierre esta ventana.</small></p>
                                </div>
                            `);
                            return;
                        }
                        
                        let statusObj;
                        if (typeof resp === 'string') {
                            statusObj = JSON.parse(resp);
                        } else {
                            statusObj = resp;
                        }

                        // Si el cargo ya fue creado, usar su URL pse_capture (reutilizable hasta el due_date)
                        // en lugar de la URL de checkout, que es de un solo uso y genera 409 al reabrirse.
                        if (statusObj && statusObj.payment_method_url && String(statusObj.payment_method_url).indexOf('http') === 0) {
                            localStorage.setItem('pse_redirect_url', statusObj.payment_method_url);
                        }
                        
                        // Verificar si el objeto está vacío o no tiene status
                        if (!statusObj || typeof statusObj !== 'object') {
                            console.log("Respuesta inválida, esperando confirmación del banco");
                            $("#pse-result").html(`
                                <div class="alert alert-warning" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-clock"></i> Esperando que termine la operación...</h3>
                                    <p>Estamos esperando la confirmación del banco.</p>
                                    <p><strong>ID de operación:</strong> ${orderId}</p>
                                    ${botonIrAPagar()}
                                    <div class="progress mt-3" style="height: 5px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar" style="width: 100%"></div>
                                    </div>
                                    <p class="mt-3 text-muted"><small>La verificación se realiza automáticamente cada 5 segundos. Por favor no cierre esta ventana.</small></p>
                                </div>
                            `);
                            return;
                        }
                        
                        // Verificar si el pago está completado
                        if (statusObj.status === 'completed' || statusObj.status === 'charge_pending') {
                            console.log("Pago completado o pendiente de confirmación");
                            registrarLogPse('PAGO_FINALIZADO', { order_id: orderId, estado: statusObj.status });
                            
                            // Detener el polling
                            if (paymentPollingInterval) {
                                clearInterval(paymentPollingInterval);
                                paymentPollingInterval = null;
                            }
                            
                            // Limpiar localStorage
                            localStorage.removeItem('pse_payment_pending');
                            localStorage.removeItem('pse_order_id');
                            
                            // Mostrar mensaje de éxito con el detalle completo de la operación
                            $("#pse-result").html(`
                                <div class="status-card fade-in">
                                    <div class="status-icon success"><i class="fas fa-check"></i></div>
                                    <h3>¡Pago completado exitosamente!</h3>
                                    <p>Su pago ha sido procesado correctamente. Conserve esta información como comprobante.</p>
                                    <div class="status-details">
                                        <div class="detail-row"><span class="detail-label">ID de operación</span><span class="detail-value mono">${orderId}</span></div>
                                        ${statusObj.id_transaction ? `<div class="detail-row"><span class="detail-label">Transacción</span><span class="detail-value mono">${statusObj.id_transaction}</span></div>` : ''}
                                        ${statusObj.authorization ? `<div class="detail-row"><span class="detail-label">Autorización</span><span class="detail-value mono">${statusObj.authorization}</span></div>` : ''}
                                        <div class="detail-row"><span class="detail-label">Estado</span><span class="detail-value">${statusObj.status === 'completed' ? 'Completado' : 'Pendiente de confirmación'}</span></div>
                                        ${statusObj.amount ? `<div class="detail-row"><span class="detail-label">Monto</span><span class="detail-value">$${parseFloat(statusObj.amount).toLocaleString('es-CO')} ${statusObj.currency || 'COP'}</span></div>` : ''}
                                        ${(statusObj.operation_date || statusObj.event_date) ? `<div class="detail-row"><span class="detail-label">Fecha</span><span class="detail-value">${statusObj.operation_date || statusObj.event_date}</span></div>` : ''}
                                        ${statusObj.method ? `<div class="detail-row"><span class="detail-label">Método de pago</span><span class="detail-value">${String(statusObj.method).toLowerCase() === 'bank_account' ? 'Transferencia PSE' : statusObj.method}</span></div>` : ''}
                                        ${statusObj.description ? `<div class="detail-row"><span class="detail-label">Descripción</span><span class="detail-value">${statusObj.description}</span></div>` : ''}
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-primary" onclick="location.reload();">Realizar otro pago</button>
                                    </div>
                                </div>
                            `);
                            
                        } else if (statusObj.status === 'failed' || statusObj.status === 'cancelled') {
                            console.log("Pago fallido o cancelado");
                            registrarLogPse('PAGO_NO_COMPLETADO', { order_id: orderId, estado: statusObj.status });
                            
                            // Detener el polling
                            if (paymentPollingInterval) {
                                clearInterval(paymentPollingInterval);
                                paymentPollingInterval = null;
                            }
                            
                            // Limpiar localStorage
                            localStorage.removeItem('pse_payment_pending');
                            localStorage.removeItem('pse_order_id');
                            
                            // Mostrar mensaje de error
                            $("#pse-result").html(`
                                <div class="status-card fade-in">
                                    <div class="status-icon error"><i class="fas fa-times"></i></div>
                                    <h3>Pago no completado</h3>
                                    <p>El pago fue ${statusObj.status === 'cancelled' ? 'cancelado' : 'rechazado'}. Puede intentarlo nuevamente.</p>
                                    <div class="status-details">
                                        <div class="detail-row"><span class="detail-label">ID de operación</span><span class="detail-value mono">${orderId}</span></div>
                                    </div>
                                    <div class="text-center mt-4">
                                        <button type="button" class="btn btn-primary" onclick="location.reload();">Intentar nuevamente</button>
                                    </div>
                                </div>
                            `);
                            
                        } else {
                            // Pago aún en proceso
                            console.log("Pago en proceso, estado:", statusObj.status);
                            
                            // Actualizar mensaje con indicador de verificación
                            $("#pse-result").html(`
                                <div class="alert alert-info" style="padding: 20px; margin-top: 20px;">
                                    <h3><i class="fas fa-sync fa-spin"></i> Verificando estado del pago...</h3>
                                    <p>Estamos verificando el estado de su pago automáticamente.</p>
                                    <p><strong>ID de operación:</strong> ${orderId}</p>
                                    ${botonIrAPagar()}
                                    <p><strong>Estado actual:</strong> ${statusObj.status || 'En proceso'}</p>
                                    <div class="progress mt-3" style="height: 5px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                                    </div>
                                    <p class="mt-3 text-muted"><small>La verificación se realiza automáticamente cada 5 segundos</small></p>
                                </div>
                            `);
                        }
                        
                    } catch (e) {
                        console.error("Error al procesar el estado del pago:", e);
                        // No mostrar error al usuario, continuar verificando
                        $("#pse-result").html(`
                            <div class="alert alert-warning" style="padding: 20px; margin-top: 20px;">
                                <h3><i class="fas fa-clock"></i> Esperando que termine la operación...</h3>
                                <p>Estamos esperando la confirmación del banco.</p>
                                <p><strong>ID de operación:</strong> ${orderId}</p>
                                    ${botonIrAPagar()}
                                <div class="progress mt-3" style="height: 5px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar" style="width: 100%"></div>
                                </div>
                                <p class="mt-3 text-muted"><small>La verificación se realiza automáticamente cada 5 segundos. Por favor no cierre esta ventana.</small></p>
                            </div>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error al consultar el estado del pago:", error);
                    // No mostrar error, mostrar mensaje de espera
                    $("#pse-result").html(`
                        <div class="alert alert-warning" style="padding: 20px; margin-top: 20px;">
                            <h3><i class="fas fa-clock"></i> Esperando que termine la operación...</h3>
                            <p>Estamos esperando la confirmación del banco.</p>
                            <p><strong>ID de operación:</strong> ${orderId}</p>
                                    ${botonIrAPagar()}
                            <div class="progress mt-3" style="height: 5px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" role="progressbar" style="width: 100%"></div>
                            </div>
                            <p class="mt-3 text-muted"><small>La verificación se realiza automáticamente cada 5 segundos. Por favor no cierre esta ventana.</small></p>
                        </div>
                    `);
                }
            });
        }
        
        // Al cargar la página, verificar si hay un pago pendiente
        $(document).ready(function() {
            const pendingPayment = localStorage.getItem('pse_payment_pending');
            const orderId = localStorage.getItem('pse_order_id');
            
            if (pendingPayment === 'true' && orderId) {
                console.log("Pago pendiente detectado al cargar la página:", orderId);
                
                // Ocultar el formulario y mostrar el contenedor de resultados
                $("#payment-method-selection").hide();
                $("#pse-form").hide();
                $("#pse-container").show();
                $("#pse-result-container").show();
                
                // Mostrar mensaje inicial
                $("#pse-result").html(`
                    <div class="alert alert-info" style="padding: 20px; margin-top: 20px;">
                        <h3><i class="fas fa-sync fa-spin"></i> Verificando estado del pago...</h3>
                        <p>Estamos verificando el estado de su pago automáticamente.</p>
                        <p><strong>ID de operación:</strong> ${orderId}</p>
                                    ${botonIrAPagar()}
                        <div class="progress mt-3" style="height: 5px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                        </div>
                    </div>
                `);
                
                // Iniciar el polling
                startPaymentStatusPolling(orderId);
            }
        });
    </script>
</body>
</html>
