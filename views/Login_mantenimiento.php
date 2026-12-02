<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sitio en Mantenimiento</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --text-color: #333;
            --light-text: #777;
            --background: #f9f9f9;
            --card-bg: #fff;
            --accent: #e74c3c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        .container {
            max-width: 800px;
            width: 100%;
            background-color: var(--card-bg);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeIn 1s ease-in-out;
        }

        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 30px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .content {
            padding: 40px 30px;
        }

        .maintenance-info {
            margin-bottom: 30px;
        }

        .maintenance-info h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .maintenance-info p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: var(--light-text);
            margin-bottom: 15px;
        }

        .timeline {
            background-color: rgba(52, 152, 219, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .timeline h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .timeline-item {
            display: flex;
            margin-bottom: 15px;
        }

        .timeline-icon {
            margin-right: 15px;
            color: var(--primary-color);
            font-size: 1.2rem;
            min-width: 24px;
            text-align: center;
        }

        .timeline-content h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .timeline-content p {
            font-size: 1rem;
            color: var(--light-text);
        }

        .contact-info {
            background-color: rgba(52, 152, 219, 0.05);
            border-radius: 10px;
            padding: 20px;
        }

        .contact-info h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .contact-icon {
            margin-right: 15px;
            color: var(--primary-color);
            font-size: 1.2rem;
            min-width: 24px;
            text-align: center;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background-color: #f5f5f5;
            color: var(--light-text);
            font-size: 0.9rem;
        }

        .countdown {
            text-align: center;
            margin: 30px 0;
        }

        .countdown h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .countdown-timer {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .countdown-item {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            padding: 15px;
            min-width: 80px;
            text-align: center;
        }

        .countdown-item span {
            font-size: 1.8rem;
            font-weight: bold;
            display: block;
        }

        .countdown-item p {
            font-size: 0.9rem;
            margin-top: 5px;
            opacity: 0.8;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .countdown-timer {
                flex-wrap: wrap;
            }

            .countdown-item {
                min-width: 70px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-tools"></i> Sitio en Mantenimiento</h1>
            <p>Estamos trabajando para mejorar tu experiencia</p>
        </div>

        <div class="content">
            <div class="maintenance-info">
                <h2>Mantenimiento Programado</h2>
                <p>Estamos realizando mejoras importantes en nuestro sistema para ofrecerte un mejor servicio. Durante este tiempo, algunas funcionalidades podrían no estar disponibles.</p>
                <p>Agradecemos tu paciencia y comprensión mientras trabajamos para mejorar tu experiencia.</p>
            </div>

            <div class="timeline">
                <h3>Calendario de Mantenimiento</h3>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Inicio del Mantenimiento</h4>
                        <p>Domingo, 8:00 AM</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Mantenimiento en Progreso</h4>
                        <p>Domingo - Lunes</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Finalización Estimada</h4>
                        <p>Lunes, 6:00 PM</p>
                    </div>
                </div>
            </div>

            <div class="countdown">
                <h3>Tiempo Restante Estimado</h3>
                <div class="countdown-timer" id="countdown">
                    <div class="countdown-item">
                        <span id="hours">00</span>
                        <p>Horas</p>
                    </div>
                    <div class="countdown-item">
                        <span id="minutes">00</span>
                        <p>Minutos</p>
                    </div>
                    <div class="countdown-item">
                        <span id="seconds">00</span>
                        <p>Segundos</p>
                    </div>
                </div>
            </div>

            <div class="contact-info">
                <h3>¿Necesitas Ayuda?</h3>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>comunicaciones@multidrogas.com</div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>&copy; CM DE COLOMBIA - DF ROMA. Todos los derechos reservados.</p>
        </div>
    </div>

    <script>
        // Establecer la fecha de finalización (Lunes a las 6:00 PM)
        const endDate = new Date();
        endDate.setDate(endDate.getDate() + (endDate.getDay() === 0 ? 1 : (8 - endDate.getDay()) % 7 + 1)); // Próximo lunes
        endDate.setHours(18, 0, 0, 0); // 6:00 PM

        function updateCountdown() {
            const now = new Date();
            const diff = endDate - now;

            if (diff <= 0) {
                document.getElementById('hours').textContent = '00';
                document.getElementById('minutes').textContent = '00';
                document.getElementById('seconds').textContent = '00';
                return;
            }

            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
        }

        // Actualizar el contador cada segundo
        updateCountdown();
        setInterval(updateCountdown, 1000);
    </script>
</body>
</html>