// JavaScript Document
$(function(){
	$("#Organizacion,#Organizacion").val(parent.parent.$("#org").val());
 	$("#fh_ini,#fh_fin,#fh_ini_po,#fh_fin_po").val();
	$('#fh_ini,#fh_fin,#fh_ini_po,#fh_fin_po').datepicker({
		   changeMonth: true,
		   changeYear: true,
		   monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		   monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		   dateFormat: 'yy-mm-dd',
		   width:100,
		   heigth:100}).datepicker("setDate",'now');;
  
		   const oficinaInput = document.getElementById("Oficina_temp");
		   const oficinaSelect = document.getElementById("oficina");
		   const almacenSelect = document.getElementById("almacen");
		   const oficinaPoSelect = document.getElementById("oficina_po");
		   const almacenPoSelect = document.getElementById("almacen_po");
   
		   // Mapeo de datos de oficina y almacén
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
   
		   // Función para inicializar los select con base en el valor del input oculto
		   function inicializarSelects() {
			   const codigo = oficinaInput.value.trim(); // Obtener el valor del input oculto
			   const datosOficina = datos[codigo]; // Buscar en el mapeo
   
			   // Limpiar las opciones actuales
			   oficinaSelect.innerHTML = "";
			   almacenSelect.innerHTML = "";
			   oficinaPoSelect.innerHTML = "";
			   almacenPoSelect.innerHTML = "";
   
			   if (datosOficina) {
				   // Actualizar la lista de opciones de oficina
				   const opcionOficina = document.createElement("option");
				   opcionOficina.value = datosOficina.oficina.value;
				   opcionOficina.textContent = datosOficina.oficina.descripcion;
				   oficinaSelect.appendChild(opcionOficina);
   
				   const opcionOficinaPo = document.createElement("option");
				   opcionOficinaPo.value = datosOficina.oficina.value;
				   opcionOficinaPo.textContent = datosOficina.oficina.descripcion;
				   oficinaPoSelect.appendChild(opcionOficinaPo);
   
				   // Actualizar la lista de opciones de almacén
				   const opcionAlmacen = document.createElement("option");
				   opcionAlmacen.value = datosOficina.almacen.value;
				   opcionAlmacen.textContent = datosOficina.almacen.descripcion;
				   almacenSelect.appendChild(opcionAlmacen);
   
				   const opcionAlmacenPo = document.createElement("option");
				   opcionAlmacenPo.value = datosOficina.almacen.value;
				   opcionAlmacenPo.textContent = datosOficina.almacen.descripcion;
				   almacenPoSelect.appendChild(opcionAlmacenPo);
			   } else {
				   // Si no hay datos para el código ingresado
				   const opcionVacia = document.createElement("option");
				   opcionVacia.textContent = "No disponible";
   
				   oficinaSelect.appendChild(opcionVacia.cloneNode(true));
				   almacenSelect.appendChild(opcionVacia.cloneNode(true));
				   oficinaPoSelect.appendChild(opcionVacia.cloneNode(true));
				   almacenPoSelect.appendChild(opcionVacia.cloneNode(true));
			   }
		   }
   
		   // Inicializar los select al cargar la página
		   inicializarSelects(); 

	 
 


	$("#almacen").on('change',function(){
	 });
	theTable = $("#td_result");
	$("#filtro").keyup(function() {
	  $.uiTableFilter(theTable, this.value);
	});
	 
	$("#Guardar_edicion_ot").on('click',function(){
	  Guardar_edicion_ot();
   });
   $("#asignarSeparadorBtn").on("click", function() {
    var seleccionados = [];
    var numero_ot_list = [];

    $(".select-ot:checked").each(function() {
        seleccionados.push({
            numero_ot: $(this).data("numero_ot"),
            ubicacion: $(this).data("ubicacion"),
            almacen: $(this).data("almacen")
        });
        numero_ot_list.push($(this).data("numero_ot"));
    });

    if (seleccionados.length > 0) {
        var numero_ot_string = numero_ot_list.join(", ");

        // Llama a Traer_separadores con un callback
        Traer_separadores(function(selectHTML) {
            Swal.fire({
                title: 'Asignar Separador',
                html: `<p>Se aplicará el cambio a las siguientes OT: ${numero_ot_string}</p>
                       ${selectHTML}`,
                focusConfirm: false,
                preConfirm: () => {
                    return document.getElementById('selectSeparadores').value;
                },
                showCancelButton: true,
                confirmButtonText: 'Asignar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    var separador = result.value;
                    $.ajax({
                        type: "POST",
                        url: "../models/GestionLogisticaMultipickin.php",
                        data: {
                            op: "Asignar_separador_ot",
                            ot_data: JSON.stringify(seleccionados),
                            separador: separador
                        },
                        success: function(response) {
							var parsedResponse = JSON.parse(response);
							if (parsedResponse.status === "success") {
								Swal.fire('Éxito', 'Separador asignado a todas las OTs seleccionadas', 'success');
							} else {
								var errores = parsedResponse.errores.map(e => `OT: ${e.numero_ot}, Error: ${e.error}`).join("\n");
								Swal.fire('Error al asignar separador', `Algunas OTs no pudieron procesarse:\n${errores}`, 'error');
							}
							Consultar_ot_sin_iniciar();
						},
						
                        error: function(OBJ, ERROR, JQERROR) {
                            Swal.fire('Error al asignar separador', ERROR + ' - ' + JQERROR, 'error');
                        }
                    });
                }
            });
        });
    } else {
        Swal.fire('Advertencia', 'No se seleccionó ninguna OT', 'warning');
    }
});

	//Asignar prioridad$(document).ready(function() {
    $("#asignarPrioridadBtn").on("click", function() {
        console.log('s');
        var seleccionados = [];
        var numero_ot_list = [];

        $(".select-ot:checked").each(function() {
            seleccionados.push({
                numero_ot: $(this).data("numero_ot"),
                almacen: $(this).data("almacen")
            });
            numero_ot_list.push($(this).data("numero_ot"));
        });

        if (seleccionados.length > 0) {
            var numero_ot_string = numero_ot_list.join(", ");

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
                preConfirm: () => {
                    return document.getElementById('prioridad_select').value;
                },
                showCancelButton: true,
                confirmButtonText: 'Asignar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    var prioridad = result.value;
                    $.ajax({
                        type: "POST",
                        url: "../models/GestionLogisticaMultipickin.php",
                        data: {
                            op: "Cambio_prioridad_ot",
                            ot_data: JSON.stringify(seleccionados),
                            prioridad: prioridad
                        },
                        success: function(response) {
                            console.log(response);
                            Swal.fire('Éxito', 'Prioridad cambiada correctamente', 'success');
                            Consultar_ot_sin_iniciar();
                        },
                        error: function(OBJ, ERROR, JQERROR) {
                            Swal.fire('Error al cambiar prioridad', ERROR + ' - ' + JQERROR, 'error');
                        }
                    });
                }
            });
        } else {
            Swal.fire('Advertencia', 'No se seleccionó ninguna OT', 'warning');
        }
    });
});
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
                selectHTML += '<select id="selectSeparadores" class="swal2-select">';
                for (var i = 0; i < data.length; i++) {
                    selectHTML += '<option value="' + data[i].ID + '">' + data[i].LOGIN + '</option>';
                }
                selectHTML += '</select>';
            } else {
                selectHTML = '<p>No se encontraron separadores.</p>';
            }
            
            // Llama al callback con el HTML generado
            callback(selectHTML);
        },
        error: function(xhr, status, error) {
            console.error("Error en la solicitud AJAX:", error);
            callback('<p>Error al cargar los separadores.</p>');
        }
    });
}


  function Estado_canastas_ot_empaque(ot) {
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
		},		
        beforeSend: function () {
         },
        data: {
            op: "ESTADOS_CANASTAS_EMPAQUE",
            ot: ot
        },
        async: true,
        success: function (data) {    
            // Crear una tabla HTML
			var table = '<table class="table table-bordered table-hover">';
            // Encabezados de la tabla 
            table += '<tr><th>OT</th><th>Usuario</th><th>Canasta</th><th>Estado</th><th>Calles</th><th>Calle Consolidado</th><th>Inicio</th><th>Fin</th></tr>';
            
            // Iterar sobre los datos para construir filas de la tabla
            for (var i = 0; i < data.length; i++) {
                table += '<tr>';
                table += '<td>' + data[i].OT + '</td>';
                table += '<td>' + data[i].USUARIO + '</td>';
                table += '<td>' + data[i].CANASTA + '</td>';
                table += '<td>' + data[i].ESTADO + '</td>';
                table += '<td>' + data[i].CALLE + '</td>';
                table += '<td>' + data[i].CALLE_CONSOLIDADO + '</td>';
                table += '<td>' + data[i].FECHAI_EMPAQUE + '</td>';
                table += '<td>' + data[i].FECHAF_EMPAQUE + '</td>';
                table += '</tr>';
            }
            table += '</table>';

            // Insertar la tabla en el div con ID "Resultado_consolidacion"
            $('#Resultado_empaque').html(table);
			$("#modal_gestion_ot_empaque").modal('show');
        }
    });
}

function Estado_canastas_ot(ot) {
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
            op: "ESTADOS_CANASTAS",
            ot: ot
        },
        async: true,
        success: function (data) {    
            // Crear una tabla HTML
			var table = '<table class="table table-bordered table-hover">';
            // Encabezados de la tabla
            table += '<tr><th>OT</th><th>Usuario</th><th>Canasta</th><th>Estado</th><th>Calle</th><th>Calle Consolidado</th><th>Fecha Consolidado</th></tr>';
            
            // Iterar sobre los datos para construir filas de la tabla
            for (var i = 0; i < data.length; i++) {
                table += '<tr>';
                table += '<td>' + data[i].OT + '</td>';
                table += '<td>' + data[i].USUARIO + '</td>';
                table += '<td>' + data[i].CANASTA + '</td>';
                table += '<td>' + data[i].ESTADO + '</td>';
                table += '<td>' + data[i].CALLE + '</td>';
                table += '<td>' + data[i].CALLE_CONSOLIDADO + '</td>';
                table += '<td>' + data[i].FECHA_CONSOLIDADO + '</td>';
                table += '</tr>';
            }
            table += '</table>';

            // Insertar la tabla en el div con ID "Resultado_consolidacion"
            $('#Resultado_consolidacion').html(table);
			$("#modal_gestion_ot_consolidacion").modal('show');
        }
    });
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
            // Crear una tabla HTML
			var table = '<table class="table table-bordered table-hover">';
            // Encabezados de la tabla
            table += '<tr><th>OT</th><th>CODIGO</th><th>DESCRIPCION</th><th>CANTIDAD</th><th>SEPARADA</th><th>UBICACION</th></tr>'; 
            // Iterar sobre los datos para construir filas de la tabla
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
            table += '</table>';

            // Insertar la tabla en el div con ID "Resultado_consolidacion"
            $('#Resultado_consolidacion').html(table);
			$("#modal_gestion_ot_consolidacion").modal('show');
        }
    });
}


  function Cargar_ot_a_editar(tdElement){
	  var ot = $(tdElement).closest("tr").find("td:eq(6) b").text();
	  console.log(ot)
	  $.ajax({     
		  url      : "../models/GestionLogisticaMultipickin.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op : "Cargar_ot_a_editar",
					  ot : ot
					 }),
		  dataType : "json",
		  async    : false,
		  success  : function(data){ 
			if(data[0].INICIADO==0)
			{
 			  for(var i=0; i<data.length; i++){ 
				  $("#cambio_ot").val(data[i].NUMERO_OT)
				  $("#cambio_prioridad").val(data[i].PRIORIDAD)
				  $("#tipo_picking").val(data[i].MULTIPICKING)
			  }
			  $("#modal_gestion_ot").modal('show');
			}
			else
			{
				Swal.fire({
					title: 'Atención',
					text: 'No se puede cambiar el estado de una OT que ya ha iniciado el proceso de Multipicking.',
					icon: 'error'
				});			}
		  }
  }).always(function(data){
	 console.log(data);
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
		  success  : function(data){ 
			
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
	$.ajax({
		type: "POST",
		encoding: "UTF-8",
		url: "../models/GestionLogisticaMultipickin.php",
		dataType: "json",
		data: {
			op: "Consultar_ot_sin_iniciar",
			fh_ini: $("#fh_ini_po").val(),
			fh_fin: $("#fh_fin_po").val(),
			alm: $("#almacen_po").val()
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
	
				// Construir la tabla
				var tabla = '<table class="tablexpand" id="table_result_sin_iniciar">' +
							'<thead class="tabla-con-encabezado" width="100%">' +
							'<tr>' +
							'<td colspan="1" bgcolor="#FF4D70" align="center"><b>Seleccionar</b></td>' +
							'<td colspan="1" bgcolor="#FF4D70" align="center"><b>OT</b></td>' +
							'<td colspan="1" bgcolor="#FF8CEF" align="center"><b>ALMACEN</b></td>' +
							'<td colspan="1" bgcolor="#FF8CEF" align="center"><b>CIUDAD</b></td>' +
							'<td colspan="1" bgcolor="#75F7B8" align="center"><b>PRODUCTOS</b></td>' +
							'<td colspan="1" bgcolor="#75F7B8" align="center"><b>ITEMS</b></td>' +
							'<td colspan="1" bgcolor="#75F7B8" align="center"><b>UBICACION</b></td>' +
							'<td colspan="1" bgcolor="#75F7B8" align="center"><b>FECHA</b></td>' +
							'<td colspan="2" bgcolor="#FFE9BF" align="center"><b>NOTA</b></td>' +
							'<td colspan="1" bgcolor="#FFE9BF" align="center"><b>PRIORIDAD</b></td>' +
							'</tr>' +
							'</thead>' +
							'<tbody>';
	
				for(var ot in groupedData) {
					var row = groupedData[ot];
					tabla += '<tr>' +
							 '<td align="center"><input type="checkbox" class="select-ot" data-numero_ot="'+ot+'" data-almacen="'+row.ALMACEN+'" data-ubicacion="'+row.UBICACION.join(',')+'"></td>'+
							 '<td align="center">' + ot + '</td>' +
							 '<td align="center">' + row.ALMACEN + '</td>' +
							 '<td align="center">' + row.CIUDAD + '</td>' +
							 '<td align="center">' + row.PRODUCTOS + '</td>' +
							 '<td align="center">' + row.ITEMS + '</td>' +
							 '<td align="center">' + row.UBICACION.join(',') + '</td>' +
							 '<td align="center">' + row.FECHA_CREACION + '</td>' +
							 '<td colspan="2" align="center">' + row.NOTA + '</td>' +
							 '<td align="center">' + row.PRIORIDAD + '</td>' +
							 '</tr>';
				}
	
				tabla += '</tbody></table>';
				$('#result_sin_iniciar').html(tabla);
			} else {
				$('#result_sin_iniciar').html('<p>No se encontraron registros.</p>');
			}
		 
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
		  url: "../models/GestionLogisticaMultipickin.php",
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
									   '<th>PRODUCTOS</th>'+ 
									   '<th>ITEMS</th>'+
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
						'<th>PRODUCTOS</th>'+ 
						'<th>ITEMS</th>'+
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