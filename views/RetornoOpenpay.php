<?php 
session_start();
?>  

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resultado del pago</title>
  <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0; padding: 20px; font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
    }
    .payment-container { max-width: 800px; width: 100%; background-color: #fff; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); overflow: hidden; }
    .payment-header { background: linear-gradient(135deg, #3949ab 0%, #1a237e 100%); color: #fff; padding: 25px; text-align: center; position: relative; }
    .payment-header h2 { font-size: 24px; font-weight: 600; margin: 0 0 10px; }
    .payment-header p { font-size: 14px; opacity: .9; margin: 0; }
    .payment-body { padding: 30px; }
    .status-badge { display: inline-block; margin-top: 10px; padding: 6px 12px; border-radius: 999px; font-weight: 600; font-size: 13px; letter-spacing: .2px; background: #e5e7eb; color: #111827; }
    .status-success { background: #d1fae5; color: #065f46; }
    .status-danger { background: #fee2e2; color: #7f1d1d; }
    .status-warning { background: #fef3c7; color: #7c2d12; }
    .status-secondary { background: #e5e7eb; color: #111827; }
    .section-title { font-weight: 600; margin-bottom: 16px; color: #333; }
    .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .row { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 10px; background: #f9fafb; border: 1px solid #e5e7eb; }
    .label { font-size: 12px; color: #6b7280; }
    .value { font-weight: 600; color: #111827; }
    .actions { display: flex; gap: 12px; margin-top: 24px; }
    .btn { display: inline-block; font-weight: 500; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; text-decoration: none; }
    .btn-primary { background: linear-gradient(135deg, #3949ab 0%, #1a237e 100%); color: #fff; }
    .muted { color: #6b7280; }
    .waiting-panel {
      display: none;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      padding: 28px;
      border: 1px dashed #c5cae9;
      border-radius: 12px;
      background: #f8f9ff;
      margin-bottom: 20px;
      text-align: center;
    }
    .spinner {
      width: 46px; height: 46px;
      border: 4px solid #e8eaf6;
      border-top-color: #3949ab;
      border-radius: 50%;
      animation: girar 1s linear infinite;
    }
    @keyframes girar { to { transform: rotate(360deg); } }
    .waiting-title { font-weight: 600; color: #283593; font-size: 16px; }
    .waiting-text { font-size: 13px; color: #6b7280; max-width: 420px; }
    @media (max-width: 720px) { .grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="payment-container">
    <div class="payment-header">
      <h2>Resultado del Pago</h2>
      <p>Consulta del estado de tu transacción en Openpay</p>
      <span id="statusBadge" class="status-badge status-secondary">Consultando...</span>
    </div>
    <div class="payment-body">
      <h3 class="section-title">Detalle del pago</h3>
      <div id="message" class="muted" style="margin-bottom:16px; display:none;"></div>
      <div id="waitingPanel" class="waiting-panel">
        <div class="spinner"></div>
        <div class="waiting-title">Esperando la confirmación del banco</div>
        <div class="waiting-text">Estamos verificando el estado de su transacción automáticamente cada 5 segundos. Este proceso puede tardar unos instantes. Por favor no cierre esta ventana.</div>
      </div>
      <div id="resultGrid" class="grid" style="display:none;"></div>

      <div class="actions">
        <button id="refreshBtn" class="btn btn-primary" type="button">Actualizar estado</button>
        <a id="newPaymentBtn" href="FormularioPagoModerno.php" class="btn btn-primary" style="display:none;">Realizar otro pago</a>
      </div>
    </div>
  </div>
  <script>
    (function(){
      // Leer order_id desde la URL (también aceptamos 'orderid' por compatibilidad)
      const params = new URLSearchParams(window.location.search);
      const ORDER_ID = params.get('order_id') || params.get('orderid') || '';
      const API_URL = "https://app.pwmultiroma.com/adg/models/Crear_pago_openpay.php";
      const $badge = $("#statusBadge");
      const $grid = $("#resultGrid");
      const $msg = $("#message");
      const cls = { success: "status-success", danger: "status-danger", warning: "status-warning", secondary: "status-secondary" };

      function setBadge(label, klass){
        $badge.text(label).removeClass(Object.values(cls).join(' ')).addClass("status-badge "+klass);
      }

      function formatAmount(amount, currency){
        if (amount === undefined || amount === null || amount === '') return '';
        const n = Number(amount) || 0;
        return new Intl.NumberFormat('es-CO').format(n) + (currency? (' ' + currency) : '');
      }

      function computeStatusView(data){
        const status = (data.status||'').toLowerCase();
        const type = (data.type||'').toLowerCase();
        const err = (data.error_message||'').trim();
        if (status === 'completed' || type === 'charge.succeeded') return {label:'Pago exitoso', class:cls.success};
        if (status === 'failed' || status === 'declined' || type === 'charge.failed' || err) return {label:'Pago declinado', class:cls.danger};
        if (status === 'in_progress' || status === 'pending') return {label:'Pago en proceso', class:cls.warning};
        return {label:'Estado desconocido', class:cls.secondary};
      }

      function renderGrid(d){
        const rows = [];
        function row(label, value, fullRow=false){
          if (value === undefined || value === null || value === '') return '';
          return `<div class="row" ${fullRow? 'style="grid-column:1/-1"':''}><div class="label">${label}</div><div class="value">${value}</div></div>`;
        }
        rows.push(row('Monto', $('<div>').text(formatAmount(d.amount, d.currency||'COP')).html()));
        rows.push(row('Estado', $('<div>').text(d.status||'').html()));
        rows.push(row('Order ID', $('<div>').text(d.order_id||ORDER_ID).html()));
        rows.push(row('Tipo de evento', $('<div>').text(d.type||'').html()));
        rows.push(row('Fecha evento', $('<div>').text(d.event_date||'').html()));
        rows.push(row('Transacción', $('<div>').text(d.id_transaction||'').html()));
        rows.push(row('Autorización', $('<div>').text(d.authorization||'').html()));
        // Quitar Operacion (operation_type) y Tipo transacción (transaction_type)
        rows.push(row('Conciliado', $('<div>').text(d.conciliated||'').html()));
        rows.push(row('IVA', $('<div>').text(String(d.iva||'')).html()));
        // Quitar Creación (creation_date) y Operación (operation_date)
        rows.push(row('Descripción', $('<div>').text(d.description||'').html(), true));
        if ((d.error_message||'').trim()) rows.push(row('Mensaje de error', `<span style="color:#fca5a5;">${$('<div>').text(d.error_message).html()}</span>`, true));
        rows.push(row('Cliente', $('<div>').text(d.customer_id||'').html()));
        // Quitar Vencimiento (due_date)
        const methodLabel = (String(d.method||'').toLowerCase() === 'bank_account') ? 'Transferencia PSE' : (d.method||'');
        rows.push(row('Método', $('<div>').text(methodLabel).html()));
        rows.push(row('Tipo método', $('<div>').text(d.payment_method_type||'').html()));
        if ((d.payment_method_url||'').trim()) rows.push(row('URL pago', `<a class="btn secondary" target="_blank" rel="noopener" href="${encodeURI(d.payment_method_url)}">Abrir</a>`, true));
        $grid.html(rows.join(''));
      }

      let primeraConsulta = true;

      function fetchStatus(){
        if (!ORDER_ID){
          $msg.text('No se proporcionó orderid en la URL.').show();
          setBadge('Falta orderid', cls.danger);
          return;
        }
        // Solo en la primera consulta se muestra el estado "Consultando" para evitar parpadeo en cada refresco
        if (primeraConsulta){
          setBadge('Consultando...', cls.secondary);
          $msg.hide();
          $grid.hide();
          $('#waitingPanel').css('display','flex');
        }
        $.ajax({
          url: API_URL,
          type: 'POST',
          data: { 
            op: 'Consultar_estado_pago',
            order_id: ORDER_ID
          },
          crossDomain: true,
          xhrFields: { withCredentials: true },
          success: function(resp){
            primeraConsulta = false;
            let data = resp;
            if (typeof resp === 'string'){
              try { data = JSON.parse(resp); } catch(e){ data = { error: 'Respuesta inválida del servidor' }; }
            }
            if (data && !data.error){
              const v = computeStatusView(data);
              setBadge(v.label, v.class);
              renderGrid(data);
              $grid.show();
              // Mostrar el panel de espera solo mientras el pago siga en proceso
              const st = (data.status||'').toLowerCase();
              if (st === 'in_progress' || st === 'pending' || st === ''){
                $('#waitingPanel').css('display','flex');
              } else {
                $('#waitingPanel').hide();
              }
            } else {
              setBadge('Error', cls.danger);
              $('#waitingPanel').hide();
              $msg.text((data && data.error) ? data.error : 'No se pudo obtener el estado').show();
            }
          },
          error: function(xhr){
            setBadge('Error', cls.danger);
            $msg.text('Fallo la consulta: HTTP ' + xhr.status).show();
          }
        });
      }

      // Variable para controlar el polling
      let pollingInterval = null;
      
      // Función para iniciar polling automático
      function startPolling(){
        // Limpiar intervalo previo si existe
        if (pollingInterval) {
          clearInterval(pollingInterval);
        }
        
        // Verificar cada 5 segundos
        pollingInterval = setInterval(function(){
          fetchStatus();
        }, 5000);
        
        console.log("Polling automático iniciado - verificando cada 5 segundos");
      }
      
      // Función para detener polling
      function stopPolling(){
        if (pollingInterval) {
          clearInterval(pollingInterval);
          pollingInterval = null;
          console.log("Polling automático detenido");
        }
      }
      
      // Modificar fetchStatus para manejar el polling
      const originalFetchStatus = fetchStatus;
      fetchStatus = function(){
        originalFetchStatus();
      };
      
      // Sobrescribir el success de fetchStatus para detectar estados finales
      const originalAjax = $.ajax;
      $.ajax = function(options){
        if (options.url === API_URL && options.data && options.data.op === 'Consultar_estado_pago'){
          const originalSuccess = options.success;
          options.success = function(resp){
            let data = resp;
            if (typeof resp === 'string'){
              try { data = JSON.parse(resp); } catch(e){ data = { error: 'Respuesta inválida del servidor' }; }
            }
            
            // Verificar si el pago está en estado final
            const status = (data.status || '').toLowerCase();
            const type = (data.type || '').toLowerCase();
            
            if (status === 'completed' || type === 'charge.succeeded' || 
                status === 'failed' || status === 'declined' || type === 'charge.failed') {
              // Estado final alcanzado, detener polling
              stopPolling();
              console.log("Estado final detectado:", status || type);
              
              // Limpiar el estado del pago pendiente para que el formulario inicie limpio
              localStorage.removeItem('pse_payment_pending');
              localStorage.removeItem('pse_order_id');
              localStorage.removeItem('pse_redirect_url');
              localStorage.removeItem('pse_redirect_clicked');
              
              // Mostrar botón de realizar otro pago
              $('#newPaymentBtn').show();
              // Ocultar botón de actualizar
              $('#refreshBtn').hide();
            }
            
            // Llamar al success original
            if (originalSuccess) originalSuccess(resp);
          };
        }
        return originalAjax(options);
      };

      $('#refreshBtn').on('click', fetchStatus);

      // Al ir a realizar otro pago, garantizar que no quede estado pendiente guardado
      $('#newPaymentBtn').on('click', function(){
        localStorage.removeItem('pse_payment_pending');
        localStorage.removeItem('pse_order_id');
        localStorage.removeItem('pse_redirect_url');
        localStorage.removeItem('pse_redirect_clicked');
      });
      
      // Iniciar la primera consulta y el polling automático
      $(function(){
        fetchStatus();
        startPolling();
      });
    })();
  </script>
</body>
</html>