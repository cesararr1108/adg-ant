 // Usar $(document).ready como estándar
 $(document).ready(function() {
	$('#txtCliente').autocomplete({
		source: function (request, response) {
		  $.ajax({
			type: "POST",
			encoding: "UTF-8",
			url: "../models/GestionLogisticaMultipickin_CAMBIOS.php",
			dataType: "json",
			data: {
			  term: request.term,
			  op: 'B_CLIENTES',
			  org: $("#Organizacion").val()
			},
			success: function (data) {
			  var clientes = $.map(data, function (item) {
				return {
				  label: item.value,         // Texto que aparece en lista desplegable
				  value: item.value,         // Lo que queda en el input después de seleccionar
				  CODIGO_SAP: item.CODIGO_SAP // Extra data para el input oculto
				};
			  });
			  response(clientes);
			}
		  });
		},
		minLength: 3,
		select: function (event, ui) {
		  // Este se llena automáticamente
		  $("#txtCliente").val(ui.item.value);
		  // Aquí llenas el input #Cliente con CODIGO_SAP
		  $("#Cliente").val(ui.item.CODIGO_SAP);
		}
	  });
	  $('#btnClear').on('click', function() {
		$('#txtCliente').val('');
		$('#Cliente').val('');
	  });
	 
	  
	  
    // Asignar valor a input Organización
 
    // Inicializar Datepickers usando jQuery UI moderno
    const datepickerOptions = {
        changeMonth: true,
        changeYear: true,
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        dateFormat: 'yy-mm-dd'
    };
    $("#fh_ini, #fh_fin, #fh_ini_po, #fh_fin_po, #fh_ini_audit, #fh_fin_audit").datepicker(datepickerOptions).datepicker("setDate", new Date());


    // Datos oficina-almacén
    const datos = {
        "1100": {
            oficina: { value: "1100", descripcion: "MONTERIA" },
            almacen: { value: "D01", descripcion: "Monteria Distribucion" }
        },
        "1200": {
            oficina: { value: "1200", descripcion: "CARTAGENA" },
            almacen: { value: "C01", descripcion: "Cartagena Distribucion" }
        }
    };

    // Inicializar selects
    function inicializarSelects() {
        const codigo = $("#Oficina_temp").val().trim();
        const datosOficina = datos[codigo];

        const selects = [
            { select: $("#oficina"), data: datosOficina ? datosOficina.oficina : null },
            { select: $("#almacen"), data: datosOficina ? datosOficina.almacen : null },
            { select: $("#oficina_po"), data: datosOficina ? datosOficina.oficina : null },
            { select: $("#almacen_po"), data: datosOficina ? datosOficina.almacen : null },
            { select: $("#oficina_audit"), data: datosOficina ? datosOficina.oficina : null },
            { select: $("#almacen_audit"), data: datosOficina ? datosOficina.almacen : null }
        ];

        selects.forEach(({ select, data }) => {
            select.empty();
            if (data) {
                select.append(new Option(data.descripcion, data.value));
            } else {
                select.append(new Option("No disponible", ""));
            }
        });
		
		Zonas()
    }

    inicializarSelects();
 
    // Filtro simple usando jQuery (eliminar $.uiTableFilter obsoleto)
    $("#filtro").on("keyup", function() {
        const value = $(this).val().toLowerCase();
        $("#td_result tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Guardar edición OT
    $("#Guardar_edicion_ot").on("click", function() {
        Guardar_edicion_ot();
    });

    // Asignar Separador
    $("#asignarSeparadorBtn").on("click", function() {
        const seleccionados = [];
        const numero_ot_list = [];

        $(".select-ot:checked").each(function() {
            seleccionados.push({
                numero_ot: $(this).data("numero_ot"),
                ubicacion: $(this).data("ubicacion"),
                almacen: $(this).data("almacen")
            });
            numero_ot_list.push($(this).data("numero_ot"));
        });

        if (seleccionados.length > 0) {
            const numero_ot_string = numero_ot_list.join(", ");

            Traer_separadores(function(selectHTML) {
                Swal.fire({
                    title: 'Asignar Separador',
                    html: `<p>Se aplicará el cambio a las siguientes OT: ${numero_ot_string}</p>${selectHTML}`,
                    focusConfirm: false,
                    preConfirm: () => document.getElementById('selectSeparadores').value,
                    showCancelButton: true,
                    confirmButtonText: 'Asignar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "POST",
                            url: "../models/GestionLogisticaMultipickin.php",
                            data: {
                                op: "Asignar_separador_ot",
                                ot_data: JSON.stringify(seleccionados),
                                separador: result.value
                            },
                            success: function(response) {
                                const parsed = JSON.parse(response);
                                if (parsed.status === "success") {
                                    Swal.fire('Éxito', 'Separador asignado correctamente', 'success');
                                } else {
                                    const errores = parsed.errores.map(e => `OT: ${e.numero_ot}, Error: ${e.error}`).join("\n");
                                    Swal.fire('Error', `Algunas OTs no pudieron procesarse:\n${errores}`, 'error');
                                }
                                Consultar_ot_sin_iniciar();
                            },
                            error: function(xhr, status, error) {
                                Swal.fire('Error', `${status} - ${error}`, 'error');
                            }
                        });
                    }
                });
            });
        } else {
            Swal.fire('Advertencia', 'No se seleccionó ninguna OT', 'warning');
        }
    });

    // Asignar Prioridad
    $("#asignarPrioridadBtn").on("click", function() {
        const seleccionados = [];
        const numero_ot_list = [];

        $(".select-ot:checked").each(function() {
            seleccionados.push({
                numero_ot: $(this).data("numero_ot"),
                almacen: $(this).data("almacen")
            });
            numero_ot_list.push($(this).data("numero_ot"));
        });

        if (seleccionados.length > 0) {
            const numero_ot_string = numero_ot_list.join(", ");

            Swal.fire({
                title: 'Asignar Prioridad',
                html: `<p>Se aplicará el cambio a las siguientes OT: ${numero_ot_string}</p>
                       <select id="prioridad_select" class="swal2-select">
                           <option value="1">1 - Baja</option>
                           <option value="2">2 - Media</option>
                           <option value="3">3 - Alta</option>
                           <option value="4">4 - Muy Alta</option>
                           <option value="5">5 - Crítica</option>
                       </select>`,
                focusConfirm: false,
                preConfirm: () => document.getElementById('prioridad_select').value,
                showCancelButton: true,
                confirmButtonText: 'Asignar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "../models/GestionLogisticaMultipickin.php",
                        data: {
                            op: "Cambio_prioridad_ot",
                            ot_data: JSON.stringify(seleccionados),
                            prioridad: result.value
                        },
                        success: function(response) {
                            Swal.fire('Éxito', 'Prioridad cambiada correctamente', 'success');
                            Consultar_ot_sin_iniciar();
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error', `${status} - ${error}`, 'error');
                        }
                    });
                }
            });
        } else {
            Swal.fire('Advertencia', 'No se seleccionó ninguna OT', 'warning');
        }
    });
	
});
function Zonas(callback) { 
    $.ajax({
        type: "POST",
        url: "../models/GestionLogisticaMultipickin_CAMBIOS.php", // Verifica que sea .php, no .js
        dataType: "json",
        data: {
            op: "Zonas",
            oficina: $("#oficina_po").val()
        },
        success: function(data) {
            var selectHTML = '<optgroup label="Zonas">';

            if (data && data.length > 0) {
                data.forEach(function(item) {
                    selectHTML += `<option value="${item.ZONA_VENTAS}">${item.ZONA_VENTAS} - ${item.ZONA_DESCRIPCION}</option>`;
                });
            } else {
                selectHTML += '<option disabled>No hay zonas disponibles</option>';
            }

            selectHTML += '</optgroup>';

            // Insertar las opciones en el select
            $('#multiple-select-zona').html(selectHTML);

            // Si quieres usar un plugin como Select2 o similar para mejor UI:
            $('#multiple-select-zona').select2({
                placeholder: "Seleccionar Zona",
                width: '100%'
            });

            // Callback si es necesario
            if (typeof callback === 'function') {
                callback();
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                title: 'Error al consultar zonas',
                text: error,
                icon: 'error'
            });
        }
    });
}

function Traer_separadores(callback) {
    $.ajax({
        type: "POST",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        data: {
            op: "SEPARADORES_MULTIPICKING",
            almacen:  $("#almacen").val() 
        },
        success: function(data) {
			var selectHTML = '';
			if (data && data.length > 0) {
				selectHTML += '<select id="selectSeparadores" name="separador" class="swal2-select">';
				data.forEach(function(item) {
					selectHTML += `<option value="${item.ID}">${item.LOGIN}</option>`;
				});
				selectHTML += '</select>';
			} else {
				selectHTML = '<p>No se encontraron separadores.</p>';
			}
			callback(selectHTML);
		}		
    });
}


function Estado_canastas_ot_general(ot, operacion, divResultado, modalID, columnas) {
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        data: {
            op: operacion,
            ot: ot
        },
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al consultar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
        },
        success: function(data) {
            let table = '<table class="table table-bordered table-hover"><tr>';
            
            // Generar encabezados
            columnas.forEach(col => {
                table += `<th>${col.header}</th>`;
            });
            table += '</tr>';
            
            // Generar filas
            data.forEach(row => {
                table += '<tr>';
                columnas.forEach(col => {
                    table += `<td>${row[col.field]}</td>`;
                });
                table += '</tr>';
            });
            table += '</table>';

            $(`#${divResultado}`).html(table);
            $(`#${modalID}`).modal('show');
        }
    });
}
function Estado_canastas_ot_empaque(ot) {
    Estado_canastas_ot_general(
        ot,
        "ESTADOS_CANASTAS_EMPAQUE",
        "Resultado_empaque",
        "modal_gestion_ot_empaque",
        [
            {header: "OT", field: "OT"},
            {header: "Usuario", field: "USUARIO"},
            {header: "Canasta", field: "CANASTA"},
            {header: "Estado", field: "ESTADO"},
            {header: "Calles", field: "CALLE"},
            {header: "Calle Consolidado", field: "CALLE_CONSOLIDADO"},
            {header: "Inicio", field: "FECHAI_EMPAQUE"},
            {header: "Fin", field: "FECHAF_EMPAQUE"}
        ]
    );
}

function Estado_canastas_ot(ot) {
    Estado_canastas_ot_general(
        ot,
        "ESTADOS_CANASTAS",
        "Resultado_consolidacion",
        "modal_gestion_ot_consolidacion",
        [
            {header: "OT", field: "OT"},
            {header: "Usuario", field: "USUARIO"},
            {header: "Canasta", field: "CANASTA"},
            {header: "Estado", field: "ESTADO"},
            {header: "Calle", field: "CALLE"},
            {header: "Calle Consolidado", field: "CALLE_CONSOLIDADO"},
            {header: "Fecha Consolidado", field: "FECHA_CONSOLIDADO"}
        ]
    );
}


function Estado_separado_calle(ot,calle) {
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        error: function(OBJ, ERROR, JQERROR) {
			Swal.fire({
				title: 'Error al consultar',
				text: ERROR + ' - ' + JQERROR,
				icon: 'error'
			});
		}
		,
        beforeSend: function () {
         },
        data: {
            op: "ESTADOS_SEPARADO_CALLE",
            ot: ot,
			calle:calle
        },
        async: true,
        success: function (data) {    
			var table = '<table class="table table-bordered table-hover">';
			table += '<tr><th>OT</th><th>CODIGO</th><th>DESCRIPCION</th><th>CANTIDAD</th><th>SEPARADA</th><th>UBICACION</th></tr>'; 
		
			if (data.length > 0) {
				for (var i = 0; i < data.length; i++) {
					table += '<tr>';
					table += '<td>' + data[i].NUMERO_OT + '</td>';
					table += '<td>' + data[i].CODIGO_MATERIAL + '</td>';
					table += '<td>' + data[i].DESCRIPCION + '</td>';
					table += '<td>' + data[i].CANTIDAD + '</td>';
					table += '<td>' + data[i].CANTIDAD_SEPARADA + '</td>';
					table += '<td>' + data[i].UBICACION_PROCEDE + '</td>'; 
					table += '</tr>';
				}
			} else {
				table += '<tr><td colspan="6" class="text-center">No hay registros para esta calle.</td></tr>';
			}
			
			table += '</table>';
			$('#Resultado_consolidacion').html(table);
			$("#modal_gestion_ot_consolidacion").modal('show');
		}
		
    });
}


  function Cargar_ot_a_editar(tdElement){
	  var ot = $(tdElement).closest("tr").find("td:eq(6) b").text();
	  console.log(ot)
	  $.ajax({     
		url: "../models/GestionLogisticaMultipickin.php",
		type: "POST",
		data: {
			op: "Cargar_ot_a_editar",
			ot: ot
		},
		dataType: "json",
		async: true,
		success: function(data) { 
			if (data[0].INICIADO == 0) {
				for (var i = 0; i < data.length; i++) { 
					$("#cambio_ot").val(data[i].NUMERO_OT);
					$("#cambio_prioridad").val(data[i].PRIORIDAD);
					$("#tipo_picking").val(data[i].MULTIPICKING);
				}
				$("#modal_gestion_ot").modal('show');
			} else {
				Swal.fire({
					title: 'Atención',
					text: 'No se puede cambiar el estado de una OT que ya ha iniciado el proceso de Multipicking.',
					icon: 'error'
				});
			}
		},
		error: function(xhr, status, error) {
			Swal.fire({
				title: 'Error',
				text: 'Error al cargar la OT: ' + error,
				icon: 'error'
			});
		}
	});
	
  }function Guardar_edicion_ot(tdElement){
	  var ot = $("#cambio_ot").val();
	  var tipo = $("#tipo_picking").val();
	  var prioridad = $("#cambio_prioridad").val();
	  $.ajax({     
		  url      : "../models/GestionLogisticaMultipickin.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op : "Guardar_edicion_ot",
					  ot : ot,
					  tipo : tipo,
					  prioridad : prioridad
					 }),
		  dataType : "json",
		  async    : false,
		  success: function(data){ 
			Swal.fire({
				title: 'Edición guardada',
				text: 'Los cambios fueron guardados correctamente.',
				icon: 'success'
			});
		}
		
  }).always(function(data){
	 console.log(data);
  });
  $("#modal_gestion_ot").modal('hide');
  
  }
  function Exportar_estado_picking(){ 
    $.ajax({
        type: "POST",
        encoding:"UTF-8",
        url: "../models/GestionLogisticaMultipickin.php",
        dataType: "json",
        error: function(OBJ, ERROR, JQERROR) {
			Swal.fire({
				title: 'Error al consultar',
				text: ERROR + ' - ' + JQERROR,
				icon: 'error'
			});
		},
        beforeSend: function(){
            LoadImg('Cargando información');
        },
        data: {
            op      : "ESTADO_PICKING",
            fh_ini  : $("#fh_ini").val(),
            fh_fin  : $("#fh_fin").val(),
            alm     : $("#almacen").val()
        },
        async:true,
        success: function(data) {
            // Convertir los datos JSON a formato CSV
            let csv = convertirJSONaCSV(data);
            // Crear un objeto Blob con el contenido CSV
            let blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            // Crear un objeto URL para el Blob
            let url = URL.createObjectURL(blob);
            // Crear un enlace de descarga
            $('<a>', {
                href: url,
                download: 'datos_picking.csv',
                style: 'display: none;'
            }).appendTo('body')[0].click();
            // Liberar el objeto URL
            URL.revokeObjectURL(url);
        }
	}).always(function(){
		UnloadImg();
	});
}

function convertirJSONaCSV(jsonData) {
    let csv = '';
    // Encabezados
    let encabezados = Object.keys(jsonData[0]);
    csv += encabezados.join(';') + '\n';
    // Filas
    jsonData.forEach(function(item) {
        let fila = [];
        encabezados.forEach(function(header) {
            fila.push(item[header]);
        });
        csv += fila.join(';') + '\n';
    });
    return csv;
}
function Consultar_ot_sin_iniciar(){ 
	var zonasSeleccionadas = $("#multiple-select-zona").val(); // Esto te devuelve un array con las zonas seleccionadas
    
	$.ajax({
		type: "POST",
		encoding: "UTF-8",
		url: "../models/GestionLogisticaMultipickin_CAMBIOS.php",
		dataType: "json",
		data: {
			op: "Consultar_ot_sin_iniciar",
			fh_ini: $("#fh_ini_po").val(),
			fh_fin: $("#fh_fin_po").val(),
			organizacion: $("#Organizacion").val(),
			alm: $("#almacen_po").val(),
            zonas: zonasSeleccionadas,
            hora: $("#hora").val() ,
            Cliente: $("#Cliente").val()
		},
		async: true,
		beforeSend: function(){
			LoadImg('Cargando información');
		},
		success: function(data){
			console.log(data);
			if(data && data.length > 0){
				var groupedData = {};
	
				// Agrupar datos por NUMERO_OT
				for(var i = 0; i < data.length; i++) {
					var numeroOt = data[i].NUMERO_OT;
					
					if(!groupedData[numeroOt]) {
						groupedData[numeroOt] = {
							ALMACEN: data[i].ALMACEN,							
							CIUDAD: data[i].CIUDAD,
							PRODUCTOS: 0,
							ITEMS: 0,
							UBICACION: [],
							FECHA_CREACION: data[i].FECHA_CREACION,
							NOTA: '',
							PRIORIDAD: data[i].PRIORIDAD
						};
					}
					
					groupedData[numeroOt].PRODUCTOS += parseInt(data[i].PRODUCTOS);
					groupedData[numeroOt].ITEMS += parseInt(data[i].ITEMS);
					groupedData[numeroOt].UBICACION.push(data[i].UBICACION);
	
					var notaDecodificada;
					try {
						notaDecodificada = decodeURIComponent(escape(data[i].NOTA));
					} catch (e) {
						notaDecodificada = data[i].NOTA;
					}
	
					groupedData[numeroOt].NOTA = notaDecodificada;
				}
	
				// Construir la tabla usando Bootstrap
				var tabla = '<table class="table table-bordered table-hover table-sm align-middle text-center" id="table_result_sin_iniciar">' +
							'<thead class="table-primary">' +
							'<tr>' +
							'<th scope="col" class="align-middle text-center">' +
							'<input type="checkbox" class="form-check-input" id="selectAll">' +
							'</th>' +
							'<th scope="col" class="align-middle text-center">OT</th>' +
							'<th scope="col" class="align-middle text-center">ALMACÉN</th>' +
							'<th scope="col" class="align-middle text-center">CIUDAD</th>' +
							'<th scope="col" class="align-middle text-center">CANTIDAD</th>' +
							'<th scope="col" class="align-middle text-center">SKU</th>' +
							'<th scope="col" class="align-middle text-center">UBICACIÓN</th>' +
							'<th scope="col" class="align-middle text-center">FECHA</th>' +
							'<th scope="col" class="align-middle text-center" colspan="2">NOTA</th>' +
							'<th scope="col" class="align-middle text-center">PRIORIDAD</th>' +
							'</tr>' +
							'</thead>' +
							'<tbody>';


for (var ot in groupedData) {
var row = groupedData[ot];
tabla += '<tr>' +
	'<td><input type="checkbox" class="form-check-input select-ot" data-numero_ot="' + ot + '" data-almacen="' + row.ALMACEN + '" data-ubicacion="' + row.UBICACION.join(',') + '"></td>' +
	'<td>' + ot + '</td>' +
	'<td>' + row.ALMACEN + '</td>' +
	'<td>' + row.CIUDAD + '</td>' +
	'<td>' + row.PRODUCTOS + '</td>' +
	'<td>' + row.ITEMS + '</td>' +
	'<td>' + row.UBICACION.join(',') + '</td>' +
	'<td>' + row.FECHA_CREACION + '</td>' +
	'<td colspan="2">' + row.NOTA + '</td>' +
	'<td>' + row.PRIORIDAD + '</td>' +
	'</tr>';
}

tabla += '</tbody></table>';

$('#result_sin_iniciar').html(tabla);

			} else {
                $('#result_sin_iniciar').html('<div class="alert alert-info text-center py-3"><i class="fas fa-info-circle me-2"></i>No se encontraron registros con los filtros seleccionados</div>');
			}
		 
    // Seleccionar todos
    $('#selectAll').on('change', function() {
        var isChecked = $(this).is(':checked');
        $('.select-ot').prop('checked', isChecked);
    });

    // Si algún hijo se desmarca, desmarcar el principal
    $('.select-ot').on('change', function() {
        if (!$(this).is(':checked')) {
            $('#selectAll').prop('checked', false);
        } else {
            // Si todos están marcados, marcar el principal
            if ($('.select-ot:checked').length === $('.select-ot').length) {
                $('#selectAll').prop('checked', true);
            }
        }
    });
        },
        error: function(OBJ, ERROR, JQERROR) {
			Swal.fire({
				title: 'Error al consultar',
				text: ERROR + ' - ' + JQERROR,
				icon: 'error'
			});
		}
		
    }).always(function(){
        UnloadImg();
    });
}

function Filtrodroparis(){ 
    var zonasSeleccionadas = $("#multiple-select-zona").val();
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin_CAMBIOS.php",
        dataType: "json", // Cambiado a json
        data: {
            op: "Filtrodroparis",
            fh_ini: $("#fh_ini_po").val(),
            fh_fin: $("#fh_fin_po").val(),
            organizacion: $("#Organizacion").val(),
            alm: $("#almacen_po").val(),
            zonas: zonasSeleccionadas,
            hora: $("#hora").val()  
        },
        async: true,
        beforeSend: function(){
            LoadImg('Cargando información');
        },
        success: function(data){
            console.log(data);
            // Verificar si data es string (por si el servidor no envía json)
            if(typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                } catch(e) {
                    console.error("Error al parsear JSON:", e);
                    data = null;
                }
            }
            
            if(data && Array.isArray(data) && data.length > 0){
                var groupedData = {};
    
                // Agrupar datos por NUMERO_OT
                for(var i = 0; i < data.length; i++) {
                    var numeroOt = data[i].NUMERO_OT;
                    
                    if(!groupedData[numeroOt]) {
                        groupedData[numeroOt] = {
                            ALMACEN: data[i].ALMACEN,                            
                            CIUDAD: data[i].CIUDAD,
                            PRODUCTOS: 0,
                            ITEMS: 0,
                            UBICACION: [],
                            FECHA_CREACION: data[i].FECHA_CREACION,
                            NOTA: '',
                            PRIORIDAD: data[i].PRIORIDAD
                        };
                    }
                    
                    groupedData[numeroOt].PRODUCTOS += parseInt(data[i].PRODUCTOS);
                    groupedData[numeroOt].ITEMS += parseInt(data[i].ITEMS);
                    groupedData[numeroOt].UBICACION.push(data[i].UBICACION);
    
                    var notaDecodificada;
                    try {
                        notaDecodificada = decodeURIComponent(escape(data[i].NOTA));
                    } catch (e) {
                        notaDecodificada = data[i].NOTA;
                    }
    
                    groupedData[numeroOt].NOTA = notaDecodificada;
                }
    
                // Construir la tabla usando Bootstrap
                var tabla = '<table class="table table-bordered table-hover table-sm align-middle text-center" id="table_result_sin_iniciar">' +
                            '<thead class="table-primary">' +
                            '<tr>' +
                            '<th scope="col" class="align-middle text-center">' +
                            '<input type="checkbox" class="form-check-input" id="selectAll">' +
                            '</th>' +
                            '<th scope="col" class="align-middle text-center">OT</th>' +
                            '<th scope="col" class="align-middle text-center">ALMACÉN</th>' +
                            '<th scope="col" class="align-middle text-center">CIUDAD</th>' +
                            '<th scope="col" class="align-middle text-center">CANTIDAD</th>' +
                            '<th scope="col" class="align-middle text-center">SKU</th>' +
                            '<th scope="col" class="align-middle text-center">UBICACIÓN</th>' +
                            '<th scope="col" class="align-middle text-center">FECHA</th>' +
                            '<th scope="col" class="align-middle text-center" colspan="2">NOTA</th>' +
                            '<th scope="col" class="align-middle text-center">PRIORIDAD</th>' +
                            '</tr>' +
                            '</thead>' +
                            '<tbody>';

                for (var ot in groupedData) {
                    var row = groupedData[ot];
                    tabla += '<tr>' +
                        '<td><input type="checkbox" class="form-check-input select-ot" data-numero_ot="' + ot + '" data-almacen="' + row.ALMACEN + '" data-ubicacion="' + row.UBICACION.join(',') + '"></td>' +
                        '<td>' + ot + '</td>' +
                        '<td>' + row.ALMACEN + '</td>' +
                        '<td>' + row.CIUDAD + '</td>' +
                        '<td>' + row.PRODUCTOS + '</td>' +
                        '<td>' + row.ITEMS + '</td>' +
                        '<td>' + row.UBICACION.join(',') + '</td>' +
                        '<td>' + row.FECHA_CREACION + '</td>' +
                        '<td colspan="2">' + row.NOTA + '</td>' +
                        '<td>' + row.PRIORIDAD + '</td>' +
                        '</tr>';
                }

                tabla += '</tbody></table>';
                $('#result_sin_iniciar').html(tabla);

                // Seleccionar todos
                $('#selectAll').on('change', function() {
                    var isChecked = $(this).is(':checked');
                    $('.select-ot').prop('checked', isChecked);
                });

                // Si algún hijo se desmarca, desmarcar el principal
                $('.select-ot').on('change', function() {
                    if (!$(this).is(':checked')) {
                        $('#selectAll').prop('checked', false);
                    } else {
                        // Si todos están marcados, marcar el principal
                        if ($('.select-ot:checked').length === $('.select-ot').length) {
                            $('#selectAll').prop('checked', true);
                        }
                    }
                });
            } else {
                $('#result_sin_iniciar').html('<div class="alert alert-info text-center py-3"><i class="fas fa-info-circle me-2"></i>No se encontraron registros con los filtros seleccionados</div>');
                // Limpiar checkboxes si los hay
                $('.select-ot, #selectAll').prop('checked', false);
            }
        },
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al consultar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
            $('#result_sin_iniciar').html('<div class="alert alert-danger text-center py-3"><i class="fas fa-exclamation-triangle me-2"></i>Error al cargar los datos</div>');
        }
    }).always(function(){
        UnloadImg();
    });
}

function Filtrocopifam(){ 
    var zonasSeleccionadas = $("#multiple-select-zona").val();
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/GestionLogisticaMultipickin_CAMBIOS.php",
        dataType: "json", // Cambiado a json
        data: {
            op: "Filtrocopifam",
            fh_ini: $("#fh_ini_po").val(),
            fh_fin: $("#fh_fin_po").val(),
            organizacion: $("#Organizacion").val(),
            alm: $("#almacen_po").val(),
            zonas: zonasSeleccionadas,
            hora: $("#hora").val()  
        },
        async: true,
        beforeSend: function(){
            LoadImg('Cargando información');
        },
        success: function(data){
            console.log(data);
            // Verificar si data es string (por si el servidor no envía json)
            if(typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                } catch(e) {
                    console.error("Error al parsear JSON:", e);
                    data = null;
                }
            }
            
            if(data && Array.isArray(data) && data.length > 0){
                var groupedData = {};
    
                // Agrupar datos por NUMERO_OT
                for(var i = 0; i < data.length; i++) {
                    var numeroOt = data[i].NUMERO_OT;
                    
                    if(!groupedData[numeroOt]) {
                        groupedData[numeroOt] = {
                            ALMACEN: data[i].ALMACEN,                            
                            CIUDAD: data[i].CIUDAD,
                            PRODUCTOS: 0,
                            ITEMS: 0,
                            UBICACION: [],
                            FECHA_CREACION: data[i].FECHA_CREACION,
                            NOTA: '',
                            PRIORIDAD: data[i].PRIORIDAD
                        };
                    }
                    
                    groupedData[numeroOt].PRODUCTOS += parseInt(data[i].PRODUCTOS);
                    groupedData[numeroOt].ITEMS += parseInt(data[i].ITEMS);
                    groupedData[numeroOt].UBICACION.push(data[i].UBICACION);
    
                    var notaDecodificada;
                    try {
                        notaDecodificada = decodeURIComponent(escape(data[i].NOTA));
                    } catch (e) {
                        notaDecodificada = data[i].NOTA;
                    }
    
                    groupedData[numeroOt].NOTA = notaDecodificada;
                }
    
                // Construir la tabla usando Bootstrap
                var tabla = '<table class="table table-bordered table-hover table-sm align-middle text-center" id="table_result_sin_iniciar">' +
                            '<thead class="table-primary">' +
                            '<tr>' +
                            '<th scope="col" class="align-middle text-center">' +
                            '<input type="checkbox" class="form-check-input" id="selectAll">' +
                            '</th>' +
                            '<th scope="col" class="align-middle text-center">OT</th>' +
                            '<th scope="col" class="align-middle text-center">ALMACÉN</th>' +
                            '<th scope="col" class="align-middle text-center">CIUDAD</th>' +
                            '<th scope="col" class="align-middle text-center">CANTIDAD</th>' +
                            '<th scope="col" class="align-middle text-center">SKU</th>' +
                            '<th scope="col" class="align-middle text-center">UBICACIÓN</th>' +
                            '<th scope="col" class="align-middle text-center">FECHA</th>' +
                            '<th scope="col" class="align-middle text-center" colspan="2">NOTA</th>' +
                            '<th scope="col" class="align-middle text-center">PRIORIDAD</th>' +
                            '</tr>' +
                            '</thead>' +
                            '<tbody>';

                for (var ot in groupedData) {
                    var row = groupedData[ot];
                    tabla += '<tr>' +
                        '<td><input type="checkbox" class="form-check-input select-ot" data-numero_ot="' + ot + '" data-almacen="' + row.ALMACEN + '" data-ubicacion="' + row.UBICACION.join(',') + '"></td>' +
                        '<td>' + ot + '</td>' +
                        '<td>' + row.ALMACEN + '</td>' +
                        '<td>' + row.CIUDAD + '</td>' +
                        '<td>' + row.PRODUCTOS + '</td>' +
                        '<td>' + row.ITEMS + '</td>' +
                        '<td>' + row.UBICACION.join(',') + '</td>' +
                        '<td>' + row.FECHA_CREACION + '</td>' +
                        '<td colspan="2">' + row.NOTA + '</td>' +
                        '<td>' + row.PRIORIDAD + '</td>' +
                        '</tr>';
                }

                tabla += '</tbody></table>';
                $('#result_sin_iniciar').html(tabla);

                // Seleccionar todos
                $('#selectAll').on('change', function() {
                    var isChecked = $(this).is(':checked');
                    $('.select-ot').prop('checked', isChecked);
                });

                // Si algún hijo se desmarca, desmarcar el principal
                $('.select-ot').on('change', function() {
                    if (!$(this).is(':checked')) {
                        $('#selectAll').prop('checked', false);
                    } else {
                        // Si todos están marcados, marcar el principal
                        if ($('.select-ot:checked').length === $('.select-ot').length) {
                            $('#selectAll').prop('checked', true);
                        }
                    }
                });
            } else {
                $('#result_sin_iniciar').html('<div class="alert alert-info text-center py-3"><i class="fas fa-info-circle me-2"></i>No se encontraron registros con los filtros seleccionados</div>');
                // Limpiar checkboxes si los hay
                $('.select-ot, #selectAll').prop('checked', false);
            }
        },
        error: function(OBJ, ERROR, JQERROR) {
            Swal.fire({
                title: 'Error al consultar',
                text: ERROR + ' - ' + JQERROR,
                icon: 'error'
            });
            $('#result_sin_iniciar').html('<div class="alert alert-danger text-center py-3"><i class="fas fa-exclamation-triangle me-2"></i>Error al cargar los datos</div>');
        }
    }).always(function(){
        UnloadImg();
    });
}



function Filtrocopifam(){ 
	var zonasSeleccionadas = $("#multiple-select-zona").val(); // Esto te devuelve un array con las zonas seleccionadas
    
	$.ajax({
		type: "POST",
		encoding: "UTF-8",
		url: "../models/GestionLogisticaMultipickin_CAMBIOS.php",
		dataType: "json",
		data: {
			op: "Filtrocopifam",
			fh_ini: $("#fh_ini_po").val(),
			fh_fin: $("#fh_fin_po").val(),
			organizacion: $("#Organizacion").val(),
			alm: $("#almacen_po").val(),
            zonas: zonasSeleccionadas,
            hora: $("#hora").val()  
		},
		async: true,
		beforeSend: function(){
			LoadImg('Cargando información');
		},
		success: function(data){
			console.log(data);
			if(data && data.length > 0){
				var groupedData = {};
	
				// Agrupar datos por NUMERO_OT
				for(var i = 0; i < data.length; i++) {
					var numeroOt = data[i].NUMERO_OT;
					
					if(!groupedData[numeroOt]) {
						groupedData[numeroOt] = {
							ALMACEN: data[i].ALMACEN,							
							CIUDAD: data[i].CIUDAD,
							PRODUCTOS: 0,
							ITEMS: 0,
							UBICACION: [],
							FECHA_CREACION: data[i].FECHA_CREACION,
							NOTA: '',
							PRIORIDAD: data[i].PRIORIDAD
						};
					}
					
					groupedData[numeroOt].PRODUCTOS += parseInt(data[i].PRODUCTOS);
					groupedData[numeroOt].ITEMS += parseInt(data[i].ITEMS);
					groupedData[numeroOt].UBICACION.push(data[i].UBICACION);
	
					var notaDecodificada;
					try {
						notaDecodificada = decodeURIComponent(escape(data[i].NOTA));
					} catch (e) {
						notaDecodificada = data[i].NOTA;
					}
	
					groupedData[numeroOt].NOTA = notaDecodificada;
				}
	
				// Construir la tabla usando Bootstrap
				var tabla = '<table class="table table-bordered table-hover table-sm align-middle text-center" id="table_result_sin_iniciar">' +
							'<thead class="table-primary">' +
							'<tr>' +
							'<th scope="col" class="align-middle text-center">' +
							'<input type="checkbox" class="form-check-input" id="selectAll">' +
							'</th>' +
							'<th scope="col" class="align-middle text-center">OT</th>' +
							'<th scope="col" class="align-middle text-center">ALMACÉN</th>' +
							'<th scope="col" class="align-middle text-center">CIUDAD</th>' +
							'<th scope="col" class="align-middle text-center">CANTIDAD</th>' +
							'<th scope="col" class="align-middle text-center">SKU</th>' +
							'<th scope="col" class="align-middle text-center">UBICACIÓN</th>' +
							'<th scope="col" class="align-middle text-center">FECHA</th>' +
							'<th scope="col" class="align-middle text-center" colspan="2">NOTA</th>' +
							'<th scope="col" class="align-middle text-center">PRIORIDAD</th>' +
							'</tr>' +
							'</thead>' +
							'<tbody>';


for (var ot in groupedData) {
var row = groupedData[ot];
tabla += '<tr>' +
	'<td><input type="checkbox" class="form-check-input select-ot" data-numero_ot="' + ot + '" data-almacen="' + row.ALMACEN + '" data-ubicacion="' + row.UBICACION.join(',') + '"></td>' +
	'<td>' + ot + '</td>' +
	'<td>' + row.ALMACEN + '</td>' +
	'<td>' + row.CIUDAD + '</td>' +
	'<td>' + row.PRODUCTOS + '</td>' +
	'<td>' + row.ITEMS + '</td>' +
	'<td>' + row.UBICACION.join(',') + '</td>' +
	'<td>' + row.FECHA_CREACION + '</td>' +
	'<td colspan="2">' + row.NOTA + '</td>' +
	'<td>' + row.PRIORIDAD + '</td>' +
	'</tr>';
}

tabla += '</tbody></table>';

$('#result_sin_iniciar').html(tabla);

			} else {
                $('#result_sin_iniciar').html('<div class="alert alert-info text-center py-3"><i class="fas fa-info-circle me-2"></i>No se encontraron registros con los filtros seleccionados</div>');
			}
		 
    // Seleccionar todos
    $('#selectAll').on('change', function() {
        var isChecked = $(this).is(':checked');
        $('.select-ot').prop('checked', isChecked);
    });

    // Si algún hijo se desmarca, desmarcar el principal
    $('.select-ot').on('change', function() {
        if (!$(this).is(':checked')) {
            $('#selectAll').prop('checked', false);
        } else {
            // Si todos están marcados, marcar el principal
            if ($('.select-ot:checked').length === $('.select-ot').length) {
                $('#selectAll').prop('checked', true);
            }
        }
    });
        },
        error: function(OBJ, ERROR, JQERROR) {
			Swal.fire({
				title: 'Error al consultar',
				text: ERROR + ' - ' + JQERROR,
				icon: 'error'
			});
		}
		
    }).always(function(){
        UnloadImg();
    });
}





  
  function Consultar_estado_picking(){
	   $("#icono_gay1").remove()
	   $("#icono_gay2").remove()
	   $("#icono_gay3").remove()
	   $.ajax({
		  type: "POST",
		  encoding:"UTF-8",
		  url: "../models/GestionLogisticaMultipickin_CAMBIOS.php",
		  dataType: "json",
		  error: function(OBJ, ERROR, JQERROR){
			Swal.fire({
				title: 'Error al consultar',
				text: ERROR + ' - ' + JQERROR,
				icon: 'error'
			});
					  },
		  beforeSend: function(){
		   LoadImg('Cargando información');
		  },
		  data: {
			  op      : "ESTADO_PICKING2",
			  fh_ini  : $("#fh_ini").val(),
			  fh_fin  : $("#fh_fin").val(),
			  alm     : $("#almacen").val()
		  },
		  async:true,
		  success: function(data){
			  console.log(data); //return false;
			  if(data!='' && data !=null){
					  var tabla = '<table class="tablexpand" align="center" width="100%" id="td_result">'+
									'<thead class="tabla-con-encabezado" width="100%">'+
									  '<tr>'+
									  '<td colspan="15" bgcolor="#FF4D70" align="center"><b>INFORMACION DE OTS</b></td>'+
									  '<td colspan="6" bgcolor="#FF8CEF" align="center"><b>INFORMACION DE CONSOLIDACION</b></td>'+
									  '<td colspan="4" bgcolor="#75F7B8" align="center"><b>EMPAQUE</b></td>'+
									  '<td colspan="4" bgcolor="#FFE9BF" align="center"><b>DESPACHO</b></td>'+
									  '</tr>'+
									  '<tr>'+
									   '<th>SAP</th>'+
									   '<th>ALMACEN</th>'+
									   '<th>DPTO</th>'+
									   '<th>CIUDAD</th>'+
									   '<th>NOTA</th>'+
									   '<th>FECHA</th>'+
									   '<th>OT</th>'+									 
									   '<th>CALLE</th>'+
									   '<th>CANTIDAD</th>'+ 
									   '<th>SKU</th>'+
									   '<th>SEPARADA</th>'+
									   '<th>USUARIO</th>'+
									   '<th>INI PICKING</th>'+
									   '<th>FIN PICKING</th>'+
									   '<th>MIN PICKING</th>'+
									   '<th>FACTURA</th>'+
									   '<th>CONSOLIDO</th>'+
									   '<th>CALLE</th>'+
									   '<th>INI CONSO</th>'+
									   '<th>FIN CONSO</th>'+
									   '<th>MIN CONSO</th>'+
									   '<th>EMPACO</th>'+
									   '<th>INICIO</th>'+
									   '<th>FINALIZO</th>'+
									   '<th>MIN EMPAQ</th>'+
									   '<th>DESPACHADO</th>'+
									   '<th>FECHAI</th>'+
									   '<th>FECHAF</th>'+
									   '<th>TIEMPO</th>'+
									  '</tr>'+
									'</thead>'+
									'<tbody id="td_body">';
					  var tot_items     = 0;					
					  var tot_produ     = 0;
					  var items         = 0;
					  var productos     = 0;
					  var separados     = 0;
					  var num_ots       = 0;
					  var min           = 0;
					  var minconso      = '';
					  var tot_min       = 0;
					  var ot_ant        = '';
					  var color         = '';
					  var color_ot      = '';
					  color_separadas = '';
					  var estado_o      = '';
					  var cont_total    = 0;
					  var cont_pedidos      = 0;
					  var cont_separado      = 0;
					  var cont_pendconsolidar =0;
					  var cont_consolidando =0;
					  var cont_consolidado      = 0;
					  var cont_factura      = 0;
					  var cont_empacando      = 0;
					  var cont_empacado      = 0;
					  var cont_despachando      = 0;
					  var cont_despachado      = 0;
					  var clase_filtro = '';
					 for(var i=0; i<=data.length-1; i++)
					 {
					   var css = '';
					   if(data[i].NUMERO_OT!=ot_ant)
					   {
						if(productos-separados >0)
							{
								color_separadas='#fb3121';
							}
							else
							{
								color_separadas=color;
							}
						cont_total++;
 						if(i>0)
						{
							color='#64C9FC';
							tabla+= '<tr  class="'+clase_filtro+'">'+
							'<td colspan="8" bgcolor='+color+'></td>'+
							'<td bgcolor='+color+'><b>'+productos+'</b></td>'+
							'<td bgcolor='+color+'><b>'+items+'</b></td>'+
							'<td bgcolor='+color+'><b>'+separados+'</b></td>'+
							'<td colspan="3" bgcolor='+color+'></td>'+
							'<td bgcolor='+color+'><b>'+(min / 60).toFixed(2)+'</b></td>'+
							'<td colspan="16" bgcolor='+color+'></td>'+
							'</tr>';							
							color='';

						} 
  
						ot_ant=parseInt(data[i].NUMERO_OT);
						tot_items+=parseInt(items);
						tot_produ+=parseInt(productos);
						tot_min+=parseInt(min);
						items=parseInt(data[i].ITEMS);
						productos=parseInt(data[i].PRODUCTOS);
						separados=parseInt(data[i].SEPARADAS);
						min=parseInt(data[i].MIN_PICK);
						minconso=data[i].MIN_CONSO;
						 
						color_ot='#FFFFFF';
						//NO HA INICIADO LA SEPARACION OT INTACTA
						if(data[i].ESTADO_OT == 'PEDIDOS' )
						{		
							cont_pedidos++;
							color_ot='#FF4D70'; 
							clase_filtro='pendiente';
						}  
						//SEPARANDO
						console.log(data[i].ESTADO_OT)
						if( data[i].ESTADO_OT=='SEPARANDO' )
						{	
							cont_separado++;												
							color_ot='#FFA750';
							clase_filtro='separando';
						} 
						//POR CONSOLIDAR
						if( data[i].ESTADO_OT=='PEND_CONSOLIDAR')
						{	
							cont_pendconsolidar++;							
							color_ot='#FF8CEF'; 
							clase_filtro='pendconsolidar';
						}
						//CONSOLIDANDO
						if( data[i].ESTADO_OT =='CONSOLIDANDO' )
						{	
							cont_consolidando++;							
							color_ot='#FF8CEF'; 
							clase_filtro='consolidando';
						}
						//CONSOLIDADO
						if(data[i].ESTADO_OT =='CONSOLIDADO' )
						{	
							cont_consolidado++;						
							color_ot='#B262A7'; 
						    clase_filtro='consolidado';
						}
						//FACTURADO
						if(data[i].ESTADO_OT =='FACTURADO' && data[i].INI_EMPAQ =='' )
						{	
							cont_factura++;						
							color_ot='#K269A7'; 
						    clase_filtro='facturado';
						}
					
						//EMPACANDO
						if(data[i].SEPARADOR != '-' && data[i].INI_PICK!='' && data[i].FIN_PICK !='' && data[i].NUMERO_FACTURA !='' && data[i].INI_EMPAQ !='' && data[i].FIN_EMPAQ =='')
						{	
							cont_empacando++;
							color_ot='#75F7B8';
							clase_filtro='empacando';
						}
						//EMPACADO 
						if(data[i].SEPARADOR != '-' && data[i].INI_PICK!='' && data[i].FIN_PICK !='' && data[i].NUMERO_FACTURA !='' && data[i].INI_EMPAQ !='' && data[i].FIN_EMPAQ !='' && data[i].INICIO_DESPACHO ==''  )
						{	
							cont_empacado++;
							color_ot='#46946E';
							clase_filtro='empacado'; 
						}
						
						//DESPACHANDO
						if(data[i].SEPARADOR != '-' && data[i].INI_PICK!='' && data[i].FIN_PICK !='' && data[i].NUMERO_FACTURA !='' && data[i].INI_EMPAQ !='' && data[i].FIN_EMPAQ !='' && data[i].INICIO_DESPACHO !='' && data[i].FIN_DESPACHO =='')
						{	
							cont_despachando++;
							color_ot='#1CBBFF';
							clase_filtro='despachando'; 
						}
						//DESPACHADO
						if(data[i].SEPARADOR != '-' && data[i].INI_PICK!='' && data[i].FIN_PICK !='' && data[i].NUMERO_FACTURA !='' && data[i].INI_EMPAQ !='' && data[i].FIN_EMPAQ !='' && data[i].INICIO_DESPACHO !='' && data[i].FIN_DESPACHO !='' )
						{	
							cont_despachado++;
							color_ot='#1382B2';
							clase_filtro='despachado'; 
						}
						
						//CALLE SIN INICIAR SEPARACION
						if(data[i].SEPARADOR == '-')
						{
							color='#FF4D70';
						}
						//CALLE EN SEPARACION 
						if(data[i].SEPARADOR!='-' && data[i].FIN_PICK == '')
						{
							color='#EDFA56';
						} 
						//CALLE SEPARADA
						if(data[i].SEPARADOR!='-' && data[i].FIN_PICK != '')
						{
							color='#5DF553';
						}
						var nota = data[i].NOTA ? data[i].NOTA.toUpperCase() : '';

						tabla+= '<tr class="'+clase_filtro+'" width="100%" style="background-color: '+color_ot+';">'+
						'<td><b>'+data[i].CODIGO_SAP+'</b></td>'+
						'<td><b>'+data[i].ALMACEN+'</b></td>'+
						'<td><b>'+data[i].DEPARTAMENTO+'</b></td>'+
						'<td><b>'+data[i].CIUDAD+'</b></td>'+
						'<td><b>'+nota+'</b></td>'+
						'<td width="100%"><b>'+data[i].FECHA_CREACION+'</b></td>'+
						'<td onclick="Cargar_ot_a_editar(this);"><b>'+data[i].NUMERO_OT+'</b></td>'+
						'<th><b>┐</b></th>'+
						'<th>CANTIDAD</th>'+ 
						'<th>SKU</th>'+
						'<th>SEPARADA</th>'+
						'<th>USUARIO</th>'+ 
						'<td><b>'+data[i].INI_PICKING_GENERAL+'</b></td>'+
						'<td><b>'+data[i].FIN_PICKING_GENERAL+'</b></td>'+
						'<th>MIN PICK</th>'+ 
						'<th>'+data[i].NUMERO_FACTURA+'</th>'+ 
						'<th>'+data[i].CONSOLIDO+'</th>'+ 
						'<th>'+data[i].CALLE_CONSOLIDADO+'</th>'+ 
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')"><b>'+data[i].INI_CONSO+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')"><b>'+data[i].FIN_CONSO+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')"><b>'+(minconso / 60).toFixed(2)+'</b></td>'+
						'<td onclick="Estado_canastas_ot_empaque('+data[i].NUMERO_OT+')"><b>'+data[i].EMPACO+'</b></td>'+
						'<td onclick="Estado_canastas_ot_empaque('+data[i].NUMERO_OT+')"><b>'+data[i].INI_EMPAQ+'</b></td>'+
						'<td onclick="Estado_canastas_ot_empaque('+data[i].NUMERO_OT+')"><b>'+data[i].FIN_EMPAQ+'</b></td>'+
						'<td><b>'+(data[i].MIN_EMPAQ / 60).toFixed(2) +'</b></td>'+
						'<td><b>'+data[i].TRANSPORTADOR+'</b></td>'+
						'<td><b>'+data[i].INICIO_DESPACHO+'</b></td>'+
						'<td><b>'+data[i].FIN_DESPACHO+'</b></td>'+
						'<td><b>'+(data[i].MINUTOS_DESPACHO / 60).toFixed(2)+'</b></td>'+
						'</tr>';
						if(parseInt(data[i].PRODUCTOS)-parseInt(data[i].SEPARADAS) >0)
							{
								color_separadas='#fb3121';
							}
							else
							{
								color_separadas=color;
							}
						tabla+= '<tr class="'+clase_filtro+'">'+
						'<td colspan="7" bgcolor='+color+'></td>'+
						'<td bgcolor='+color+'><b>'+data[i].CALLES+'</b></td>'+
						'<td onclick="Estado_separado_calle('+data[i].NUMERO_OT+',\''+data[i].CALLES+'\')" bgcolor='+color+'><b>'+data[i].PRODUCTOS+'</b></td>'+
						'<td bgcolor='+color+'><b>'+data[i].ITEMS+'</b></td>'+ 
						'<td bgcolor='+color_separadas+'><b>'+data[i].SEPARADAS+'</b></td>'+ 
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].SEPARADOR+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].INI_PICK+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].FIN_PICK+'</b></td>'+
						'<td bgcolor='+color+'><b>' + (data[i].MIN_PICK / 60).toFixed(2) + '</b></td>'
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'>'+data[i].NUMERO_FACTURA+'</td>'+
						'<td bgcolor='+color+'><b>'+data[i].CONSOLIDO+'</b></td>'+
						'<td bgcolor='+color+'><b>'+data[i].CALLE_CONSOLIDADO+'</b></td>'+
						'<td colspan="7" bgcolor="'+color+'"</b></td>'+  
						'</tr>';
					  }
					  else
					  if(data[i].NUMERO_OT==ot_ant)
					  {
						
						//CALLE SIN INICIAR SEPARACION
						if(data[i].SEPARADOR == '-')
						{
							color='#FF4D70';
						}
						//CALLE EN SEPARACION 
						if(data[i].SEPARADOR!='-' && data[i].FIN_PICK == '')
						{
							color='#EDFA56';
						} 
						//CALLE SEPARADA
						if(data[i].SEPARADOR!='-' && data[i].FIN_PICK != '')
						{
							color='#5DF553';
						}
						items+=parseInt(data[i].ITEMS);
						productos+=parseInt(data[i].PRODUCTOS);
						separados+=parseInt(data[i].SEPARADAS);
						min+=parseInt(data[i].MIN_PICK);
						'<td bgcolor='+color+'><b>' + (data[i].MIN_PICK / 60).toFixed(2) + '</b></td>'

						//CALLE SEPARADA
						if(parseInt(data[i].PRODUCTOS)-parseInt(data[i].SEPARADAS) >0)
							{
								color_separadas='#fb3121';
							}
							else
							{
								color_separadas=color;
							}
						tabla+= '<tr class="'+clase_filtro+'" bgcolor='+color+'>'+
						'<td colspan="7" bgcolor='+color+'></td>'+
						'<td bgcolor='+color+'><b>'+data[i].CALLES+'</b></td>'+		 
						'<td onclick="Estado_separado_calle('+data[i].NUMERO_OT+',\''+data[i].CALLES+'\')" bgcolor='+color+'><b>'+data[i].PRODUCTOS+'</b></td>'+
						'<td bgcolor='+color+'><b>'+data[i].ITEMS+'</b></td>'+
						'<td bgcolor='+color_separadas+'><b>'+data[i].SEPARADAS+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].SEPARADOR+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].INI_PICK+'</b></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].FIN_PICK+'</b></td>'+
						'<td bgcolor='+color+'><b>' + (data[i].MIN_PICK / 60).toFixed(2) + '</b></td>'
						'<td bgcolor='+color+'></td>'+
						'<td onclick="Estado_canastas_ot('+data[i].NUMERO_OT+')" bgcolor='+color+'><b>'+data[i].CONSOLIDO+'</b></td>'+
						'<td bgcolor='+color+'><b>'+data[i].CALLE_CONSOLIDADO+'</b></td>'+
						'<td colspan="7" bgcolor="'+color+'"</b></td>'+  
						'</tr>';
					  }
					  if(i==data.length-1)
					  {
						if(parseInt(data[i].PRODUCTOS)-parseInt(data[i].SEPARADAS) >0)
							{
								color_separadas='#fb3121';
							}
							else
							{
								color_separadas=color;
							}
						color='#64C9FC';
						tabla+= '<tr  class="'+clase_filtro+'">'+
						'<td colspan="8" bgcolor='+color+'></td>'+
						'<td bgcolor='+color+'><b>'+productos+'</b></td>'+
						'<td bgcolor='+color+'><b>'+items+'</b></td>'+
						'<td bgcolor='+color_separadas+'><b>'+separados+'</b></td>'+
						'<td colspan="3" bgcolor='+color+'></td>'+
						'<td bgcolor='+color+'><b>'+(min / 60).toFixed(2)+'</b></td>'+
						
						'<td colspan="16" bgcolor='+color+'></td>'+
						'</tr>';
					  }
					}  
					 tabla+='</tbody></table>';
					 $("#result").html(tabla);	 
					 var CantTotal=cont_pedidos+cont_separado+cont_pendconsolidar+cont_consolidando+cont_factura+cont_empacando+cont_empacado+cont_despachando+cont_despachado;
					 $("#CantTotal").text(CantTotal);
					 $("#CantPedido").text(cont_pedidos);
					 $("#CantSeparado").text(cont_separado);
					 $("#CantpendConsolidar").text(cont_pendconsolidar);
					 $("#CantConsolidando").text(cont_consolidando); 
					 $("#CantConsolidado").text(cont_consolidado); 
					 $("#CantFacturado").text(cont_factura);
					 $("#CantEmpacado").text(cont_empacado); 
					 $("#CantEmpacando").text(cont_empacando); 
					 $("#CantDespachando").text(cont_despachando);
					 $("#CantDespachado").text(cont_despachado);
 
			  }else{
				 $("#result").html('<div class="alert alert-danger" role="alert">'+
											'<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
											'<span class="sr-only">Error:</span>SIN RESULTADOS '+									                                        '</div>');
			  }
		  }
	  }).always(function(){
		  UnloadImg();
	  });
  }
  var hexDigits = new Array("0","1","2","3","4","5","6","7","8","9","a","b","c","d","e","f"); 
  //Function to convert rgb color to hex format
  function rgb2hex(rgb) {
   rgb = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
   return "#" + hex(rgb[1]) + hex(rgb[2]) + hex(rgb[3]);
  }
  function hex(x) {
	return isNaN(x) ? "00" : hexDigits[(x - x % 16) / 16] + hexDigits[x % 16];
   }
  function FiltroColor(clase){
	$("#td_body tr").each(function(index, element) {
	  var existe =$(this).hasClass(clase);
	  
	  if (existe || clase == '#CCCCCC'){
		$(this).show();
	  }else{
		$(this).hide();
	  } 
	});
  }
  function FiltroHora(tipo){
	$("#td_body tr").each(function(index, element) {
	  var OTHora     = $.trim($(this).find("td").eq(40).html());
	  var OTDespacho = $.trim($(this).find("td").eq(34).html());
	  var OTZona     = $.trim($(this).find("td").eq(41).html());
	  var Hora = '';
		  if(tipo == 'C'){Hora = $("#hora_ciudad").val();}else{Hora = $("#hora_poblacion").val();}
			  if(OTHora<=Hora && OTDespacho == '' && OTZona == tipo){
				 $(this).show();
			  }else{
				 $(this).hide();
			  }
	});
  }
  function LoadImg(texto){
	   html='<center>'+
			  '<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
			  '<figcaption>'+texto+'</figcaption>'+
			'</center>';
	  $(".centrado-porcentual").html(html);
	  $(".form-control").attr("disabled",true);
	  $(".centrado-porcentual").show();
	  $("#Bloquear").show();
  }
  function UnloadImg(){
	  $("#Bloquear").hide();
	  $(".centrado-porcentual").hide();
	  $(".form-control").attr("disabled",false);
  }

// Función para guardar las OTs auditables seleccionadas
function GuardarAuditables() {
    // Verificar si hay checkboxes seleccionados
    const seleccionados = [];
    
    // Verificar el valor de oficina_audit antes de usarlo
    const oficina_audit_valor = $("#oficina_audit").val();
    console.log('Valor de #oficina_audit:', oficina_audit_valor);
    
    if (!oficina_audit_valor) {
        console.warn('ADVERTENCIA: oficina_audit no tiene valor o está vacío');
        // Mostrar el elemento en la consola para depuración
        console.log('Elemento #oficina_audit:', document.getElementById('oficina_audit'));
    }
    
    $(".audit-row-check:checked").each(function() {
        // Obtener datos de la fila seleccionada
        const checkbox = $(this);
        const fila = checkbox.closest('tr');
        
        seleccionados.push({
            OT: checkbox.val(),
            oficina_audit: oficina_audit_valor
        });
    });
    
    if (seleccionados.length === 0) {
        Swal.fire({
            title: 'Advertencia',
            text: 'No ha seleccionado ninguna OT para guardar',
            icon: 'warning'
        });
        return;
    }
    
    // Mostrar confirmación antes de guardar
    Swal.fire({
        title: '¿Confirmar operación?',
        text: `Se guardarán ${seleccionados.length} OT(s) auditables. ¿Desea continuar?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, guardar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Enviar datos al servidor mediante AJAX
            // Mostrar la estructura completa de los datos para depuración
            console.log('DATOS A ENVIAR:', JSON.stringify(seleccionados, null, 2));
            
            $.ajax({
                type: "POST",
                url: "../models/GestionLogisticaMultipickin.php",
                data: {
                    op: "GUARDAR_AUDITABLES",
                    ot_data: JSON.stringify(seleccionados)
                },
                beforeSend: function() {
                    LoadImg('Guardando registros auditables...');
                },
                success: function(response) {
                    try {
                        const result = JSON.parse(response);
                        
                        if (result.status === "success") {
                            Swal.fire({
                                title: 'Éxito',
                                text: 'Los registros auditables fueron guardados correctamente',
                                icon: 'success'
                            }).then(() => {
                                // Recargar la tabla para reflejar los cambios
                                Consultar_auditoria();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: result.message || 'Ocurrió un error al guardar los registros',
                                icon: 'error'
                            });
                        }
                    } catch (e) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Error al procesar la respuesta del servidor',
                            icon: 'error'
                        });
                        console.error(e, response);
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error',
                        text: `${status}: ${error}`,
                        icon: 'error'
                    });
                }
            }).always(function() {
                UnloadImg();
            });
        }
    });
}