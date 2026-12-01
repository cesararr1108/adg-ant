//DOM
$(function(){

$("#filtro-herramienta").change(function(){
    console.log("Valor con this:", this.value);
})
document.getElementById('archivo').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const visualizador = document.getElementById('visualizador');
    const placeholder = document.getElementById('visualizador-placeholder');

    if (file) {
        // Creamos una URL para el archivo local
        const fileURL = URL.createObjectURL(file);
        
        // Mostramos el iframe y ocultamos el placeholder
        visualizador.src = fileURL;
        visualizador.style.display = 'block';
        placeholder.style.display = 'none';
    }
});
$('#empleado').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type	: "POST",
						encoding:"UTF-8",
						url		: "../models/soportes_humana.php",
						dataType: "json",
						data: {
							term 	: request.term,
							op   	: 'SU',
							dato 	: $("#empleado").val()
						},
						success: function(data){//alert(data);
							//console.log(data);
							response(data);
						}
					}).fail(function(data){
						console.log(data);
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
			    $("#IdResp").val(ui.item.id);//
				
			}
});	
$("#filtro-empleado-nombre").autocomplete({
        source: function(request, response) {
           
            $.ajax({
                url: '../models/soportes_humana.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    op: 'SU', 
                    dato: request.term 
                },
                success: function(data) {
                    response($.map(data, function(item) {
                        return {
                            label: item.usuario, 
                            value: item.usuario, 
                            id: item.id       
                        };
                    }));
                }
            });
        },
        minLength: 2, 
        select: function(event, ui) {
        
            $("#filtro-empleado-valor").val(ui.item.value); 
            
            console.log("Empleado seleccionado:", ui.item.value, "(ID:", ui.item.id, ")");
        },
        change: function(event, ui) {
            if (!ui.item) {
                $("#filtro-empleado-valor").val("");
            }
        }
    });
    $('#btnConsultarHist').on('click', consultarHistorial);
    $("#btnLimpiar").on('click', limpiarFormulario);
	$("#empleado").keyup(function(){
	texto=$.trim($(this).val());
	if(texto==""){
		$("#IdResp").val("0");
	}
});
$('#fecha_entrega, #filtro-fecha').datepicker({dateFormat: "dd-mm-yy" });
$('#fecha_entrega, #filtro-fecha').datepicker('setDate', new Date());
$('#btnGuardar').on('click', function() {
        InsertarDatos();
    });
})

//FUNCIONES
function InsertarDatos() {

    let empleado = $("#empleado").val();
    let fechaEntrega = $("#fecha_entrega").val();
    let herramienta = $("#herramienta").val();
    let archivoInput = $('#archivo')[0].files[0]; 
    if (!empleado || !fechaEntrega || !herramienta) {
        Swal.fire(
            'Campos incompletos',
            'Por favor, asegúrate de llenar los campos: Empleado, Fecha de Entrega y Elemento Entregado.',
            'warning'
        );
        return; 
    }
    if (!archivoInput) {
        Swal.fire(
            'Falta el archivo',
            'Debes adjuntar el archivo de cargo para poder guardar.',
            'warning'
        );
        return; 
    }
    let formData = new FormData();
    formData.append('op', 'INSERTAR_SOPORTE'); 
    formData.append('empleado', empleado);
    formData.append('fecha_entrega', fechaEntrega);
    formData.append('elemento_entregado', herramienta);
    formData.append('archivo', archivoInput); 
    $.ajax({
        url: '../models/soportes_humana.php', 
        type: 'POST',
        data: formData,
        dataType: 'json', 
        processData: false, 
        contentType: false, 
  
        beforeSend: function() {
            Swal.fire({
                title: 'Guardando...',
                text: 'Por favor, espera mientras se suben los datos y el archivo.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },

        success: function(response) {
            Swal.close();
            console.log("Respuesta del servidor:", response);

           
            if (response && response.status === 'success') {
                Swal.fire(
                    '¡Éxito!',
                    response.message || 'Los datos se guardaron correctamente.',
                    'success'
                );
                limpiarFormulario(); 
            } else {
                Swal.fire(
                    'Error',
                    response.message || 'Ocurrió un error al guardar los datos.',
                    'error'
                );
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.close(); 
            console.error("Error en la petición AJAX:", textStatus, errorThrown);
            console.error("Respuesta del servidor (raw):", jqXHR.responseText);
            Swal.fire(
                'Error de Conexión',
                'No se pudo comunicar con el servidor. Revisa la consola para más detalles.',
                'error'
            );
        }
    });
}


function limpiarFormulario() {
    $('#empleado').val('');
    $('#fecha_entrega').val('');
    $('#herramienta').val('');
    $('#archivo').val(''); 

    const visualizador = document.getElementById('visualizador');
    const placeholder = document.getElementById('visualizador-placeholder');
    visualizador.src = '';
    visualizador.style.display = 'none';
    placeholder.style.display = 'block';
}


function consultarHistorial() {
    let empleadoFiltro = $("#empleado").val();
    let fechaFiltro = $("#fecha_entrega").val();
    let herramientaFiltro = $("#filtro-herramienta").val();

        $.ajax({
        url: '../models/soportes_humana.php',
        type: 'POST',
        dataType: 'json',
        data: {
            op: 'CONSULTAR_HISTORIAL',
            empleado: empleadoFiltro,
            fecha_entrega: fechaFiltro,
            herramienta: herramientaFiltro
        },
        beforeSend: function() {
           
            $("#btnConsultarHist").prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Consultando...');
        },
        success: function(response) {
            console.log("Respuesta del servidor:", response);

            if (response.status === 'success') {
                console.log(response);
                construirTablaHistorial(response.data);
            } else {
                Swal.fire('Error', response.message || 'No se pudo cargar el historial.', 'error');
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire('Error de Conexión', 'No se pudo comunicar con el servidor.', 'error');
            console.error("Error en AJAX:", textStatus, errorThrown);
        },
        complete: function() {
            $("#btnConsultarHist").prop('disabled', false).html('<i class="fas fa-search me-1"></i>Consultar');
        }
    });
}

function cargarFiltroEmpleados() {
    $.ajax({
        url: '../models/soportes_humana.php', 
        type: 'POST',
        dataType: 'json',
        data: { op: 'SU' }, 
        success: function(response) {
            if (response.status === 'success') {
                const selectEmpleado = $('#filtro-empleado');
                selectEmpleado.empty().append('<option value="">-- Todos --</option>'); 
                response.data.forEach(function(empleado) {
                    selectEmpleado.append(`<option value="${empleado.valor}">${empleado.texto}</option>`);
                });
            }
        },
        error: function() {
            console.error("No se pudo cargar la lista de empleados.");
        }
    });
}

function construirTablaHistorial(datos) {
    let tablaHtml = '';
    let cuerpoTabla = $('#historial-tbody'); 
    cuerpoTabla.empty(); 

    $('#contador-registros').text(datos.length + ' Registros');
    cuerpoTabla.empty();
    if (datos.length > 0) {
             datos.forEach(function(fila, index) {
            const rutaSoporte = `../resources/Soportes/${fila.SOPORTE}`;
            const nombreEmpleado = fila.EMPLEADO || 'N/A';
            const nombreArchivo = fila.SOPORTE;

            tablaHtml += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${nombreEmpleado}</td>
                    <td>${fila.HERRAMIENTA || 'N/A'}</td>
                    <td>${fila.FECHA_ENTREGA_FORMAT || 'N/A'}</td>
                    <td class="text-center">
                        <button 
                            class="btn btn-sm btn-outline-primary" 
                            title="Ver Soporte" 
                            onclick="abrirModalVisualizador('${rutaSoporte}', '${nombreEmpleado}', '${nombreArchivo}')">
                            <i class="fas fa-eye"></i> Ver
                        </button>
                    </td>
                </tr>
            `;
        });
    } else {
        tablaHtml = '<tr><td colspan="5" class="text-center text-danger">No se encontraron registros con los filtros aplicados.</td></tr>';
    }
    cuerpoTabla.html(tablaHtml);
}

function abrirModalVisualizador(rutaArchivo, nombreEmpleado, nombreArchivo) {
    const modal = new bootstrap.Modal(document.getElementById('visualizadorModal'));
    const iframe = document.getElementById('iframe-soporte');
    const tituloModal = document.getElementById('visualizadorModalLabel');
    const enlaceDescarga = document.getElementById('enlace-descarga-soporte');


    tituloModal.textContent = `Soporte de: ${nombreEmpleado}`; 
    iframe.src = rutaArchivo; 
    enlaceDescarga.href = rutaArchivo; 
    enlaceDescarga.download = nombreArchivo; 
    modal.show();
    document.getElementById('visualizadorModal').addEventListener('hidden.bs.modal', function () {
        iframe.src = 'about:blank';
    }, { once: true }); 
}






