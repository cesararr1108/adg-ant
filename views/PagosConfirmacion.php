<?php
    // PagosConfirmacion.php - Vista de confirmación para pagos con Openpay
    
    // Iniciar sesión para recuperar datos del pago
    session_start();
    
    // Verificar si hay un ID de transacción en la URL
    $transactionId = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_SANITIZE_STRING) : null;
    
    // Recuperar datos de la sesión si están disponibles
    $paymentResponse = isset($_SESSION['payment_response']) ? $_SESSION['payment_response'] : null;
    
    // Si no hay datos en sesión ni ID en URL, posiblemente es un acceso directo no autorizado
    if (!$transactionId && !$paymentResponse) {
        header('Location: ../index.php');
        exit;
    }
    
    // Si hay datos en sesión, usarlos para mostrar más detalles
    $amount = isset($paymentResponse['amount']) ? $paymentResponse['amount'] : 'N/A';
    $status = isset($paymentResponse['status']) ? $paymentResponse['status'] : 'completado';
    $authorization = isset($paymentResponse['authorization']) ? $paymentResponse['authorization'] : 'N/A';
    
    // Usar ID de transacción de la sesión si no está en la URL
    if (!$transactionId && isset($paymentResponse['transaction_id'])) {
        $transactionId = $paymentResponse['transaction_id'];
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pago - Openpay Colombia</title>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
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
            max-width: 800px;
            width: 100%;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideInUp 0.5s ease;
        }
        
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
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
        
        .payment-body {
            padding: 30px;
        }
        
        .success-icon {
            font-size: 5rem;
            color: #4caf50;
            margin-bottom: 1.5rem;
            animation: pulseIcon 1.5s ease infinite;
        }
        
        @keyframes pulseIcon {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .transaction-details {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 1.5rem;
            background-color: #fff;
            margin: 1.5rem auto;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #666;
            font-weight: 500;
        }
        
        .detail-value {
            font-weight: 600;
            color: #333;
        }
        
        .badge {
            display: inline-block;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
            color: #fff;
        }
        
        .bg-success {
            background-color: #4caf50;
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
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3949ab 0%, #1a237e 100%);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #303f9f 0%, #1a237e 100%);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-outline-primary {
            background: transparent;
            color: #3949ab;
            border: 1px solid #3949ab;
        }
        
        .btn-outline-primary:hover {
            background: rgba(57, 73, 171, 0.1);
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .receipt-btn {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .security-badges {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
            border-top: 1px solid #eee;
            padding-top: 20px;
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
        
        .message-box {
            text-align: center;
            margin: 30px 0;
        }
        
        .message-box p {
            margin: 10px 0;
            color: #555;
            font-size: 15px;
        }
        
        /* Estilo para centrar el contenido */
        .text-center {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        /* Estilos mejorados para el ícono de éxito */
        .success-icon {
            font-size: 6rem;
            color: #4caf50;
            margin: 0 auto 1.5rem;
            display: block;
            animation: pulseIcon 1.5s ease infinite;
        }
        
        /* Estilo para el título de transacción exitosa */
        .text-center h3 {
            font-size: 1.8rem;
            color: #3949ab;
            margin-bottom: 1.5rem;
            width: 100%;
            text-align: center;
        }
    </style> 
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h2>¡Pago Confirmado!</h2>
            <p>Tu pago ha sido procesado correctamente</p>
        </div>
        
        <div class="payment-body">
            <div class="text-center">
                <div style="width: 100%; text-align: center;">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h3>Transacción Exitosa</h3>
                </div>
                
                <?php if ($transactionId): ?>
                    <div class="transaction-details">
                        <h4>Detalles de la Transacción</h4>
                        
                        <div class="detail-row">
                            <div class="detail-label">ID de Transacción:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($transactionId); ?></div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-label">Fecha y Hora:</div>
                            <div class="detail-value"><?php echo date('d/m/Y H:i:s'); ?></div>
                        </div>
                        
                        <?php if (isset($amount) && $amount !== 'N/A'): ?>
                        <div class="detail-row">
                            <div class="detail-label">Monto:</div>
                            <div class="detail-value">$<?php echo number_format((float)$amount, 2, ',', '.'); ?> COP</div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="detail-row">
                            <div class="detail-label">Estado:</div>
                            <div class="detail-value">
                                <span class="badge bg-success"><?php echo ucfirst($status); ?></span>
                            </div>
                        </div>
                        
                        <?php if (isset($authorization) && $authorization !== 'N/A'): ?>
                        <div class="detail-row">
                            <div class="detail-label">Autorización:</div>
                            <div class="detail-value"><?php echo htmlspecialchars($authorization); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <div class="message-box">
                    <p>Hemos enviado un comprobante de pago a tu correo electrónico.</p>
                    <p>Si tienes alguna pregunta sobre tu transacción, no dudes en contactarnos.</p>
                </div>
                
                <div class="receipt-btn">
                    <?php if ($transactionId): ?>
                        <button class="btn btn-outline-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Imprimir Comprobante
                        </button>
                    <?php endif; ?>
                    <a href="/index.php" class="btn btn-primary">
                        <i class="fas fa-home"></i> Volver a Inicio
                    </a>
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
                        <img src="https://resources.openpay.co/logos/openpay-color.svg" alt="OpenPay" height="20">
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
