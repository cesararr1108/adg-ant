$(function(){
	$('#Oficina').on('change', function() {
		var selectedValue = $(this).val();
	   
		// Agrega tus condiciones para asignar el nuevo título
		if (selectedValue == '1100') {
		  newTitle = 'Monteria';
		} else if (selectedValue == '1200') {
			newTitle = 'Cartagena';
		  }
		  else if (selectedValue == '2100') {
			newTitle = 'Medellin';
		  }
		  else if (selectedValue == '2200') {
			newTitle = 'Bogota';
		  }
		  else if (selectedValue == '2300') {
			newTitle = 'Cali';
		  }
		  else if (selectedValue == '2400') {
			newTitle = 'Barranquilla';
		  }
	  
		$('#Titulo_ciudad').text(newTitle);
	  });
 switch ($.trim($("#org").val())){
  case "1000":
	  op='<option value="1100">Oficina Montería</option>'+
		 '<option value="1200">Oficina Cartagena</option>';
	  $("#Oficina").html(op);
  break;
  case "2000":
	  op='<option value="2100">Oficina Medellín</option>'+
	  '<option value="2200">Oficina Bogotá</option>'+
	  '<option value="2300">Oficina Cali</option>'+
	  '<option value="2400">Oficina Barranquilla</option>';
	  $("#Oficina").html(op);	 
  break;
}
 // Seleccionar por defecto el valor de oficina_venta solo si existe en las opciones
 var oficinaVenta = $.trim($("#oficina_venta").val());
 if (oficinaVenta && $("#Oficina option[value='" + oficinaVenta + "']").length > 0) {
	 $("#Oficina").val(oficinaVenta).trigger('change');
 }	  
 // --- Auto-scroll + refresh cycle ---
 var SCROLL_STEP_INTERVAL = 100; // cada 100ms se mueve un poco
 scrollTimerId = null;
 var autoScrollActivo = false; // Por defecto detenido

 // Obtener duración del scroll según el slider (1=lento 20s, 10=rápido 2s)
 function getScrollDuration() {
	var vel = parseInt($('#range-scroll-speed').val()) || 5;
	return 22000 - (vel * 2000); // vel 1=20s, vel 5=12s, vel 10=2s
 }

 // Actualizar label del slider
 $('#range-scroll-speed').on('input', function() {
	$('#lbl-scroll-speed').text($(this).val());
 });

 // Botón para iniciar/detener autoscroll
 $('#btn-toggle-scroll').on('click', function() {
	if (autoScrollActivo) {
		autoScrollActivo = false;
		if (scrollTimerId) { clearInterval(scrollTimerId); scrollTimerId = null; }
		$('#icon-toggle-scroll').removeClass('fa-circle-play').addClass('fa-circle-stop');
		$('#txt-toggle-scroll').text('Scroll Detenido');
		$(this).removeClass('btn-success').addClass('btn-danger');
	} else {
		autoScrollActivo = true;
		$('#icon-toggle-scroll').removeClass('fa-circle-stop').addClass('fa-circle-play');
		$('#txt-toggle-scroll').text('Scroll Activo');
		$(this).removeClass('btn-danger').addClass('btn-success');
		iniciarCicloScroll();
	}
 });

 function refrescarDatos() {
	actualizarEstadoExtension_telev();
	actualizarEstadoExtension_transf();
	actualizarEstadoExtension_cartera();
 }

 function iniciarCicloScroll() {
	// Scroll to top instantly
	window.scrollTo(0, 0);

	// Wait a brief moment for content to render, then start scrolling
	setTimeout(function() {
		if (!autoScrollActivo) return;
		var scrollDuration = getScrollDuration();
		var totalHeight = document.body.scrollHeight - window.innerHeight;
		if (totalHeight <= 0) {
			// Nothing to scroll, just wait and refresh
			setTimeout(function() {
				if (!autoScrollActivo) return;
				refrescarDatos();
				iniciarCicloScroll();
			}, scrollDuration);
			return;
		}

		var totalSteps = scrollDuration / SCROLL_STEP_INTERVAL;
		var pixelsPerStep = totalHeight / totalSteps;
		var currentStep = 0;

		scrollTimerId = setInterval(function() {
			currentStep++;
			var targetY = Math.min(pixelsPerStep * currentStep, totalHeight);
			window.scrollTo(0, targetY);

			if (currentStep >= totalSteps) {
				clearInterval(scrollTimerId);
				scrollTimerId = null;
				// Reached bottom: refresh data, then restart cycle
				setTimeout(function() {
					if (!autoScrollActivo) return;
					refrescarDatos();
					// Small delay to let new data render before scrolling again
					setTimeout(function() {
						if (!autoScrollActivo) return;
						iniciarCicloScroll();
					}, 2000);
				}, 500);
			}
		}, SCROLL_STEP_INTERVAL);
	}, 1000);
 }

 // Initial data load
 refrescarDatos();

 // Auto-scroll NO inicia por defecto, se activa con el botón

 // Función para obtener la hora actual
 function obtenerHoraActual() {
    var fechaHoraActual = new Date();
    var horaActual = fechaHoraActual.toLocaleTimeString();
    return horaActual;
  }

  // Actualizar la hora actual cada segundo
  setInterval(function() {
    var horaActual = obtenerHoraActual();
    $("#hora-actual").text("Hora actual:"+horaActual);
  }, 1000); // Actualizar cada 1 segundo (1000 milisegundos)

  // Mostrar la hora actual inicialmente
  var horaActualInicial = obtenerHoraActual();
  $("#hora-actual").text("Hora actual:"+horaActualInicial);


  

 });

 function calcularDiferenciaMinutos(fecha1, fecha2) {
	// Convertir las cadenas de fecha en objetos Date()
	var fechaObjeto1 = (fecha1 instanceof Date) ? fecha1 : new Date(fecha1);
	var fechaObjeto2 = (fecha2 instanceof Date) ? fecha2 : new Date(fecha2);
	
	// Calcular la diferencia en milisegundos entre las fechas
	var diferenciaMilisegundos = fechaObjeto2 - fechaObjeto1;
	
	// Calcular la diferencia en minutos
	var minutosDiferencia = Math.floor(diferenciaMilisegundos / (1000 * 60));
	
	return minutosDiferencia;
  }
  
   

  
 var scrollTimerId;

 function h(v) {
	return String(v ?? '').replace(/[&<>"']/g, function(c) {
		return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]);
	});
 }

 function normalizarColor(v) {
	if (!v) return '';
	return String(v);
 }

 function claseEstado(estado, estado_canal) {
	if (estado_canal === 'Up') return 'text-bg-success';
	if (estado_canal === 'Ring') return 'text-bg-warning';
	if (estado === 'online') return 'text-bg-primary';
	if (estado === 'offline') return 'text-bg-danger';
	if (estado === 'unknown') return 'text-bg-danger';
	return 'text-bg-secondary';
 }

 function iconoTelefono(estado, estado_canal) {
	if (estado_canal === 'Up') return 'fa-solid fa-phone-volume';
	if (estado_canal === 'Ring') return 'fa-solid fa-phone fa-shake';
	if (estado === 'online') return 'fa-solid fa-phone';
	return 'fa-solid fa-phone-slash';
 }

 function traducirEstadoEndpoint(estado) {
	if (!estado) return '—';
	switch (String(estado)) {
		case 'online': return 'Disponible';
		case 'offline': return 'Desconectado';
		case 'unknown': return 'Desconocido';
		default: return String(estado);
	}
 }

 function traducirEstadoCanal(estado_canal) {
	if (!estado_canal) return '—';
	switch (String(estado_canal)) {
		case 'Up': return 'En llamada';
		case 'Ring': return 'Sonando';
		case 'Down': return 'Libre';
		case 'Ringing': return 'Sonando';
		default: return String(estado_canal);
	}
 }

 function claseIconoEstado(estado, estado_canal) {
	if (estado_canal === 'Up') return 'text-success';
	if (estado_canal === 'Ring') return 'text-warning';
	if (estado === 'online') return 'text-primary';
	if (estado === 'offline') return 'text-danger';
	if (estado === 'unknown') return 'text-secondary';
	return 'text-secondary';
 }

 function renderTarjeta(extension, info) {
	var ext_name = info.ext_name ?? '';
	var estado = info.state ?? '';
	var estado_canal = info.channel?.state ?? '';
	var numero_conectado = info.channel?.connected_number ?? '';
	var minutos = info.channel?.minutos ?? 0;
	var ultima_llamada = info.channel?.last_call_time ?? '';
	var fecha_estado_usuarios = info.estado_usuario?.FECHA_ACTUAL ?? '';
	var estado_usuarios = info.estado_usuario?.ESTADO ?? '';
	var color_usuarios = normalizarColor(info.estado_usuario?.COLOR ?? '');

	var ahora = new Date();
	var minutosDiferencia = calcularDiferenciaMinutos(ultima_llamada, ahora);
	var minutos_estado_usuario = calcularDiferenciaMinutos(fecha_estado_usuarios, ahora);

	if (estado === 'offline' || estado === 'unknown') {
		minutosDiferencia = NaN;
	}

	var claseMin = '';
	if (!isNaN(minutosDiferencia) && minutosDiferencia >= 15 && estado === 'online') {
		claseMin = 'parpadea text';
	}

	var minTxt = isNaN(minutosDiferencia) ? '—' : (minutosDiferencia + ' min');
	var minEstadoUsuarioTxt = isNaN(minutos_estado_usuario) ? '—' : (minutos_estado_usuario + ' min');

	var badgeClass = claseEstado(estado, estado_canal);
	var telIcon = iconoTelefono(estado, estado_canal);
	var telIconClass = claseIconoEstado(estado, estado_canal);
	var estadoTxt = traducirEstadoEndpoint(estado);
	var estadoCanalTxt = traducirEstadoCanal(estado_canal);

	var headerStyle = color_usuarios ? ('style="background-color:' + h(color_usuarios) + '"') : '';
	var headerTextClass = color_usuarios ? 'text-white' : 'text-body';
	var headerBgClass = color_usuarios ? '' : 'bg-light';

	return (
		'<div class="col-12 col-sm-6 col-md-3">' +
			'<div class="card shadow-sm h-100 border-0 monitor-card">' +
				'<div class="card-header py-2 ' + headerBgClass + ' ' + headerTextClass + '" ' + headerStyle + '>' +
					'<div class="fw-semibold">' +
						h(minEstadoUsuarioTxt) + ' en ' + h(estado_usuarios) +
					'</div>' +
				'</div>' +
				'<div class="card-body py-2">' +
					'<div class="d-flex justify-content-between align-items-start gap-2">' +
						'<div class="min-w-0">' +
							'<div class="fw-bold fs-4 lh-1">' + h(extension) + '</div>' +
							'<div class="text-muted text-truncate">' + h(ext_name) + '</div>' +
						'</div>' +
						'<div class="text-end">' +
							'<span class="badge ' + badgeClass + ' fs-6">' + h(estadoTxt) + '</span>' +
							'<div class="mt-2"><i class="' + h(telIcon) + ' fa-2x ' + h(telIconClass) + ' monitor-icon"></i></div>' +
						'</div>' +
					'</div>' +

					'<div class="mt-2">' +
						'<div class="d-flex justify-content-between"><span class="text-muted">Acción</span><span class="fw-semibold">' + h(estadoCanalTxt) + '</span></div>' +
						'<div class="d-flex justify-content-between"><span class="text-muted">Llamando</span><span class="fw-semibold">' + h(numero_conectado || '—') + '</span></div>' +
						'<div class="d-flex justify-content-between"><span class="text-muted">Tiempo</span><span class="fw-semibold">' + h((minutos || 0) + ' min') + '</span></div>' +
						'<div class="d-flex justify-content-between"><span class="text-muted">Última</span><span class="fw-semibold">' + h(ultima_llamada || '—') + '</span></div>' +						
						'<div class="mt-1 ' + h(claseMin) + '">' + h(minTxt) + '</div>' +
					'</div>' +
				'</div>' +
			'</div>' +
		'</div>'
	);
 }

 function renderSeccion(titulo, data, targetId) {
	var entries = data || {};
	var keys = Array.isArray(entries) ? entries.map(function(_, i){ return i; }) : Object.keys(entries);
	var count = keys.length;
	var cards = '';
	var tituloNorm = String(titulo || '').toLowerCase();
	var headerClass = 'bg-dark text-white';
	var tituloIcon = 'fa-solid fa-circle-nodes';
	if (tituloNorm.indexOf('televentas') !== -1) {
		headerClass = 'bg-primary text-white';
		tituloIcon = 'fa-solid fa-headset';
	} else if (tituloNorm.indexOf('cartera') !== -1) {
		headerClass = 'bg-success text-white';
		tituloIcon = 'fa-solid fa-wallet';
	} else if (tituloNorm.indexOf('transferenc') !== -1) {
		headerClass = 'bg-warning text-dark';
		tituloIcon = 'fa-solid fa-right-left';
	}
	$.each(entries, function(extension, info) {
		cards += renderTarjeta(extension, info);
	});

	$(targetId).html(
		'<div class="card shadow-lg border-0 monitor-seccion">' +
			'<div class="card-header py-2 ' + headerClass + '">' +
				'<div class="d-flex align-items-center justify-content-between">' +
					'<div class="fw-semibold fs-5"><i class="' + h(tituloIcon) + ' me-2"></i>' + h(titulo) + '</div>' +
					'<span class="badge text-bg-light fs-6">' + h(count) + '</span>' +
				'</div>' +
			'</div>' +
			'<div class="card-body">' +
				'<div class="row g-3">' + cards + '</div>' +
			'</div>' +
		'</div>'
	);
 }

   // Agregar evento on click al botón cerrar dentro de su elemento padre
   $("#parent_element").on("click", "#cerrar_iframe", function() {
    if (scrollTimerId) { clearInterval(scrollTimerId); scrollTimerId = null; }
  }); 
   function actualizarEstadoExtension_telev() {
	  var Oficina = $("#Oficina").val(); 
	   $.ajax({
		   url: "../models/Monitor_ext.php",				 
	   type: "POST", 
		   dataType: "json",	  
		   data: {
			   op   : "Monitor_extensiones",
			   Oficina  : Oficina,
			   tipo_ext  : 'televentas'
		   },
		   success: function(data) {
			   renderSeccion('TELEVENTAS', data, '#estado-extension_televentas');
		   }
	   });
   }

function actualizarEstadoExtension_cartera() {
	var Oficina = $("#Oficina").val();
	$.ajax({
		url: "../models/Monitor_ext.php",
		type: "POST",
		dataType: "json",
		data: {
			op: "Monitor_extensiones",
			Oficina: Oficina,
			tipo_ext: 'cartera'
		},
		success: function(data) {
			renderSeccion('CARTERA', data, '#estado-extension_cartera');
		}
	});
}

function actualizarEstadoExtension_transf() {
	var Oficina = $("#Oficina").val();
	$.ajax({
		url: "../models/Monitor_ext.php",
		type: "POST",
		dataType: "json",
		data: {
			op: "Monitor_extensiones",
			Oficina: Oficina,
			tipo_ext: 'transferencistas'
		},
		success: function(data) {
			renderSeccion('TRANSFERENCISTAS', data, '#estado-extension_transferencistas');
		}
	});
}
