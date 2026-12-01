$(function(){   
  $("#btnAtras").hide();
  $("#fhIni").val(FechaActual());
  $("#fhFin").val(FechaActual()); 
  $("#fhIni2").val(obtenerFechaActual()); 
  $("#fhFin2").val(obtenerFechaActual()); 
  $("#fhInicalifica").val(obtenerFechaActual()); 
  $("#fhFincalifica").val(obtenerFechaActual()); 

  
  $('#fhIni, #fhFin, #fhIni2, #fhFin2, #fhInicalifica, #fhFincalifica').datepicker({
    format: "dd/mm/yyyy",     // Formato para mostrar día, mes y año
    startView: "days",        // Empieza la vista en días
    minViewMode: "days",      // Modo de vista mínima en días
    language: "es",           // Establece el idioma a español
    autoclose: true           // Cierra el selector automáticamente después de seleccionar
});

Listar_preguntas()
// Manejar botón siguiente
$("#btnAtras").click(function() {
  $("#paso1").slideDown();  // Oculta el paso 1

  $("#paso2").slideUp();  // Muestra el paso 2
  $("#btnAtras").hide();
});

$("#btnSiguiente").click(function() {
  $("#paso1").slideUp();  // Oculta el paso 1

  $("#paso2").slideDown();  // Muestra el paso 2
  $("#btnAtras").show();
});
$("#BtnNuevo_logro").click(function() { 
  $("#ModalLogros_crear").modal("show");
});


$("#login").val($("#login").val())
// Manejar botón guardar
$("#btnGuardar").click(function() {
  // Aquí puedes manejar la lógica para guardar los datos
  alert("Datos guardados!");
  // Opcionalmente, puedes cerrar el modal después de guardar
  $('#ModalLogros_crear').modal('hide');
});

$("#buscaid_jefe_directo").autocomplete({
  source: function (request, response) {
    $.ajax({
      url: "../models/Logros_lideres.php",
      method: 'POST',
      dataType: 'json',
      data: {
        query: request.term,
        op: 'Buscar_jefe'
      },
      success: function (data) {
        response($.map(data, function (item) {
          return {
            label: item.nombres+' '+item.apellidos+' '+item.login,
            value: item.nombres,
            id: item.id
          };
        }));
      }
    });
  },
  minLength: 6, // Número mínimo de caracteres antes de activar la búsqueda
  select: function (event, ui) {
    $('#buscaid_jefe_directo').val(ui.item.label);
     $('#id_jefe_directo').val(ui.item.id);
    return false;
  }
});
$("#buscaid_comentarista1").autocomplete({
  source: function (request, response) {
    $.ajax({
      url: "../models/Logros_lideres.php",
      method: 'POST',
      dataType: 'json',
      data: {
        query: request.term,
        op: 'Buscar_jefe'
      },
      success: function (data) {
        response($.map(data, function (item) {
          return {
            label: item.nombres+' '+item.apellidos+' '+item.login,
            value: item.nombres,
            id: item.id
          };
        }));
      }
    });
  },
  minLength: 6, // Número mínimo de caracteres antes de activar la búsqueda
  select: function (event, ui) {
    $('#buscaid_comentarista1').val(ui.item.label);
     $('#id_comentarista1').val(ui.item.id);
    return false;
  }
});
$("#buscaid_comentarista2").autocomplete({
  source: function (request, response) {
    $.ajax({
      url: "../models/Logros_lideres.php",
      method: 'POST',
      dataType: 'json',
      data: {
        query: request.term,
        op: 'Buscar_jefe'
      },
      success: function (data) {
        response($.map(data, function (item) {
          return {
            label: item.nombres+' '+item.apellidos+' '+item.login,
            value: item.nombres,
            id: item.id
          };
        }));
      }
    });
  },
  minLength: 6, // Número mínimo de caracteres antes de activar la búsqueda
  select: function (event, ui) {
    $('#buscaid_comentarista2').val(ui.item.label);
     $('#id_comentarista2').val(ui.item.id);
    return false;
  }
});


});
function obtenerFechaActual() {
  // Crear un objeto Date con la fecha y hora actuales
  var fecha = new Date();
  
  // Obtener el día, mes y año actuales
  var dia = String(fecha.getDate()).padStart(2, '0'); // Añade un 0 si el día tiene un solo dígito
  var mes = String(fecha.getMonth() + 1).padStart(2, '0'); // Los meses empiezan desde 0, por eso se suma 1
  var anio = fecha.getFullYear();
  
  // Formatear la fecha en "dd/mm/yyyy"
  return dia + '/' + mes + '/' + anio;
}

// Ejemplo de uso
var fechaActual = obtenerFechaActual();
console.log(fechaActual); // Imprime la fecha actual en formato dd/mm/yyyy



function Listar_logros() {
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Logros_lideres.php",
      async: true,
      dataType: "json",
      data: { op: 'Listar_logros',  fechaFin: $("#fhFin").val() , fechaIni: $("#fhIni").val(), Rol: $("#Rol").val() },
      success: function(data) {
          // Limpia el contenido del tbody solo una vez
          $('#detalle_logros_programados').empty();  

          data.forEach(function(item) { 
              var row = '<tr>' +
                  '<td>' + item.ID + '</td>' +
                  '<td>' + item.USUARIO + '</td>' +
                  '<td>' + item.PERIODO + '</td>' +
                  '<td>' + item.FECHA_INICIAL + '</td>' +
                  '<td>' + item.FECHA_FINAL + '</td>' +
                  '<td>' + item.FECHA + '</td>' +
                  '<td>' + item.JEFE_DIRECTO + '</td>' +
                  '<td><button class="btn btn-success btn-sm" onclick="Listar_logros_gestionar(\'' + item.ID + '\')"><i class="fas fa-cog"></i> Gestionar</button></td>' +
                  '<td></td>' +
                  '<td></td>' +
                  '</tr>';
               
              // Agregar la nueva fila a la tabla
              $('#detalle_logros_programados').append(row);
          });

          console.log('Datos actualizados en la tabla');   

      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data) {
      console.error("Fail: ", data);
  });
}


function Listar_logros_calificar() {
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Logros_lideres.php",
      async: true,
      dataType: "json",
      data: { op: 'Listar_logros_calificar',  fechaIni: $("#fhInicalifica").val() , fechaFin: $("#fhFincalifica").val()   , idUser: $("#idUser").val()  },
      success: function(data) {
          // Limpia el contenido del tbody solo una vez
          $('#detalle_logros_programados_calificar').empty();  

          data.forEach(function(item) { 
              var row = '<tr>' +
                  '<td>' + item.ID + '</td>' +
                  '<td>' + item.USUARIO + '</td>' +
                  '<td>' + item.PERIODO + '</td>' +
                  '<td>' + item.FECHA + '</td>' +
                  '<td>' + item.JEFE_DIRECTO + '</td>' +
                  '<td><button class="btn btn-success btn-sm" onclick="Listar_logros_gestionar_calificar(\'' + item.ID + '\')"><i class="fas fa-cog"></i> Gestionar</button></td>' +
                  '<td></td>' +
                  '<td></td>' +
                  '</tr>';
               
              // Agregar la nueva fila a la tabla
              $('#detalle_logros_programados_calificar').append(row);
          });

          console.log('Datos actualizados en la tabla');   

      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data) {
      console.error("Fail: ", data);
  });
}
function Listar_preguntas() {
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/Logros_lideres.php",
        async: true,
        dataType: "json",
        data: { op: 'Listar_preguntas'  },
        success: function(data) { 
          $('#paso2').append('<h1>CUESTIONARIO QUE SE AGREGARA</h3>');
            data.forEach(function(item) { 
                var contenido = '<div class="form-group">'+
                '<h3 id="'+item.ID_PREGUNTA+'">'+item.ID_PREGUNTA+"."+item.PREGUNTA+'</h3>'+
                '</div>';
                
                // Agregar la nueva fila a la tabla
                $('#paso2').append(contenido);
            }); 
 
        },
        error: function(xhr, status, error) {
            console.error("Error: " + error);
        }
    }).fail(function(data) {
        console.error("Fail: ", data);
    });
}

function Listar_logros_gestionar(id) {
  $.ajax({
    url: "../models/Logros_lideres.php",
    type: 'POST',
    dataType: 'json',
    data: { op: 'Listar_logros_gestionar', id: id },
    success: function(data) {
        console.log(data);
        
        // Generar el encabezado del formulario
        let encabezado = `
            <div class="form-group">
                <label for="nombre_lider">Nombre del Líder del Proceso:</label>
                <input type="text" class="form-control" id="nombre_lider" value="${data[0].NOMBRES} ${data[0].APELLIDOS}" readonly>
            </div>
            <div class="form-group">
                <label for="periodo">Período:</label>
                <input type="text" class="form-control" id="periodo" value="${data[0].PERIODO}" readonly>
            </div>
            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="text" class="form-control" id="fecha" value="${data[0].FECHA}" readonly>
            </div>
        `;
        
        // Añadir encabezado al formulario
        $('#contenido_editar_cuestionario').html(encabezado);
        
        // Crear tabla para el detalle
        let tablaDetalle = `
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th COLSPAN="2">Pregunta</th>
                    <th>Explicación</th>
                    <th>Cifra</th>
                    <th>Comentario Jefe</th>
                    <th>Fecha Comentario Jefe</th>
                    <th>Comentario Otro 1</th>
                    <th>Fecha Comentario Otro 1</th>
                    <th>Comentario Otro 2</th>
                    <th>Fecha Comentario Otro 2</th>
                </tr>
            </thead>
            <tbody>
        `;
    
        let currentQuestion = null;
    
        data.forEach(function(detalle) {
            if (currentQuestion !== detalle.PREGUNTA) {
                currentQuestion = detalle.PREGUNTA;
                tablaDetalle += `
                <tr>
                    <td colspan="10">
                        <h4>${detalle.ID_PREGUNTA}. ${detalle.PREGUNTA}</h4>
                        
                    </td>
                </tr>
            `;
            }
            if(detalle.ID_EXPLICACION>1){tablaDetalle += `
              <tr>
                  <td colspan="1">${detalle.ID_EXPLICACION} </td>
                  <td colspan="1"> <button class="btn btn-danger btn-sm" onclick="Eliminar_detalle_adicional(${detalle.ID_DETALLE},${detalle.ID_ENCABEZADO},)">
                    <i class="fas fa-minus"></i>  </button></td>
                  <td><input type="text" class="form-control" id="p${detalle.ID_PREGUNTA}exp${detalle.ID_EXPLICACION}" value="${detalle.EXPLICACION || ''}" 
                  onblur="actualizarDetalle(${detalle.ID_DETALLE}, 'EXPLICACION', this.value,${detalle.ID_ENCABEZADO})"></td>
                  <td><input type="number" class="form-control" id="p${detalle.ID_PREGUNTA}exp${detalle.ID_EXPLICACION}cifra" value="${detalle.CIFRAS || ''}" 
                  onblur="actualizarDetalle(${detalle.ID_DETALLE}, 'CIFRAS', this.value,${detalle.ID_ENCABEZADO})"></td>
                  <td><input type="text" class="form-control" id="comentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_JEFE || ''}"  readonly></td>
                  <td><input type="text" class="form-control" id="fecha_comentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_JEFE || ''}"  readonly></td>
                  <td><input type="text" class="form-control" id="comentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_1 || ''}"  readonly></td>
                  <td><input type="text" class="form-control" id="fecha_comentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_1 || ''}"  readonly></td>
                  <td><input type="text" class="form-control" id="comentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_2 || ''}"  readonly></td>
                  <td><input type="text" class="form-control" id="fecha_comentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_2 || ''}"  readonly></td>
              </tr>
          `;}
            else
            {
            tablaDetalle += `
                <tr>
                    <td>${detalle.ID_EXPLICACION}</td>
                    <td><button class="btn btn-success btn-sm" onclick="Crear_detalle_adicional(${detalle.ID_PREGUNTA},${detalle.ID_ENCABEZADO})">
                            <i class="fas fa-plus"></i> <!-- ícono de "+" -->
                        </button></td>
                    <td><input type="text" class="form-control" id="explicacion-${detalle.ID_DETALLE}" value="${detalle.EXPLICACION || ''}" 
                    onblur="actualizarDetalle(${detalle.ID_DETALLE}, 'EXPLICACION', this.value,${detalle.ID_ENCABEZADO})"></td>
                    <td><input type="number" class="form-control" id="cifras-${detalle.ID_DETALLE}" value="${detalle.CIFRAS || ''}" 
                    onblur="actualizarDetalle(${detalle.ID_DETALLE}, 'CIFRAS', this.value,${detalle.ID_ENCABEZADO})"></td>
                    <td><input type="text" class="form-control" id="comentario_jefe-${detalle.ID_DETALLE}" value="${detalle.COMENTARIO_JEFE || ''}"   readonly></td>
                    <td><input type="text" class="form-control" id="fecha_comentario_jefe-${detalle.ID_DETALLE}" value="${detalle.FECHA_COMENTARIO_JEFE || ''}"  readonly></td>
                    <td><input type="text" class="form-control" id="comentario_otro_1-${detalle.ID_DETALLE}" value="${detalle.COMENTARIO_OTRO_1 || ''}"  readonly></td>
                    <td><input type="text" class="form-control" id="fecha_comentario_otro_1-${detalle.ID_DETALLE}" value="${detalle.FECHA_COMENTARIO_OTRO_1 || ''}"  readonly></td>
                    <td><input type="text" class="form-control" id="comentario_otro_2-${detalle.ID_DETALLE}" value="${detalle.COMENTARIO_OTRO_2 || ''}"  readonly></td>
                    <td><input type="text" class="form-control" id="fecha_comentario_otro_2-${detalle.ID_DETALLE}" value="${detalle.FECHA_COMENTARIO_OTRO_2 || ''}" readonly></td>
                </tr>
            `;}
        });
    
        tablaDetalle += `</tbody></table>`;
    
        // Añadir tabla de detalles al formulario
        $('#contenido_editar_cuestionario').append(tablaDetalle);
    },
    error: function(error) {
        console.log("Error en la petición AJAX:", error);
    }
  });
}
function Listar_logros_gestionar_calificar(id) {
  $.ajax({
    url: "../models/Logros_lideres.php",
    type: 'POST',
    dataType: 'json',
    data: { op: 'Listar_logros_gestionar', id: id },
    success: function(data) {
        console.log(data);
        
        // Generar el encabezado del formulario
        let encabezado = `
            <div class="form-group">
                <label for="nombre_lider">Nombre del Líder del Proceso:</label>
                <input type="text" class="form-control" id="nombre_lider" value="${data[0].NOMBRES} ${data[0].APELLIDOS}" readonly>
            </div>
            <div class="form-group">
                <label for="periodo">Período:</label>
                <input type="text" class="form-control" id="periodo" value="${data[0].PERIODO}" readonly>
            </div>
            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="text" class="form-control" id="fecha" value="${data[0].FECHA}" readonly>
            </div>
        `;
        
        // Añadir encabezado al formulario
        $('#contenido_editar_cuestionario_calificando').html(encabezado);
        
        // Crear tabla para el detalle
        let tablaDetalle = `
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th COLSPAN="2">Pregunta</th>
                    <th>Explicación</th>
                    <th>Cifra</th>
                    <th>Comentario Jefe</th>
                    <th>Fecha Comentario Jefe</th>
                    <th>Comentario Otro 1</th>
                    <th>Fecha Comentario Otro 1</th>
                    <th>Comentario Otro 2</th>
                    <th>Fecha Comentario Otro 2</th>
                </tr>
            </thead>
            <tbody>
        `;
    
        let currentQuestion = null;
        var usu_califica=$("#idUser").val();
        data.forEach(function(detalle) {
            if (currentQuestion !== detalle.PREGUNTA) {
                currentQuestion = detalle.PREGUNTA;
                tablaDetalle += `
                <tr>
                    <td colspan="10">
                        <h4>${detalle.ID_PREGUNTA}. ${detalle.PREGUNTA}</h4>
                        
                    </td>
                </tr>
            `;
            }
            tablaDetalle += `
              <tr>
                  <td colspan="1">${detalle.ID_EXPLICACION} </td>
                  <td colspan="1">  </td>
                  <td><input type="text" class="form-control" id="pp${detalle.ID_PREGUNTA}exp${detalle.ID_EXPLICACION}" value="${detalle.EXPLICACION || ''}" 
                   readonly></td>
                  <td><input type="number" class="form-control" id="pp${detalle.ID_PREGUNTA}exp${detalle.ID_EXPLICACION}cifra" value="${detalle.CIFRAS || ''}" 
                   readonly></td> 
          `; 
          
          if(usu_califica==detalle.ID_JEFE_DIRECTO){
            tablaDetalle += `<td><input type="text" class="form-control" id="pcomentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_JEFE || ''}" 
            onblur="actualizarDetalle_calificar(${detalle.ID_DETALLE}, 'COMENTARIO_JEFE', this.value,${detalle.ID_ENCABEZADO})"></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_JEFE || ''}" 
             readonly></td>
            <td><input type="text" class="form-control" id="pcomentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_1 || ''}" 
             readonly></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_1 || ''}" 
             readonly></td>
            <td><input type="text" class="form-control" id="pcomentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_2 || ''}" 
             readonly></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_2 || ''}" 
             readonly></td>
        </tr>
    `; 
          }
          
          if(usu_califica==detalle.ID_COMENTARISTA1){
            tablaDetalle += `<td><input type="text" class="form-control" id="pcomentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_JEFE || ''}"  readonly></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_JEFE || ''}"  readonly></td>
            <td><input type="text" class="form-control" id="pcomentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_1 || ''}" 
            onblur="actualizarDetalle_calificar(${detalle.ID_DETALLE}, 'COMENTARIO_OTRO_1', this.value,${detalle.ID_ENCABEZADO})"></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_1 || ''}"  readonly></td>
            <td><input type="text" class="form-control" id="pcomentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_2 || ''}" readonly></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_2 || ''}"   readonly></td>
        </tr>
    `; 
          }
          if(usu_califica==detalle.ID_COMENTARISTA2){
            tablaDetalle += `<td><input type="text" class="form-control" id="pcomentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_JEFE || ''}"  readonly></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_jefe${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_JEFE || ''}" readonly></td>
            <td><input type="text" class="form-control" id="pcomentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_1 || ''}"  readonly></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_otro_1${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_1 || ''}"  readonly></td>
            <td><input type="text" class="form-control" id="pcomentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.COMENTARIO_OTRO_2 || ''}" 
            onblur="actualizarDetalle_calificar(${detalle.ID_DETALLE}, 'COMENTARIO_OTRO_2', this.value,${detalle.ID_ENCABEZADO})"></td>
            <td><input type="text" class="form-control" id="pfecha_comentario_otro_2${detalle.ID_PREGUNTA}" value="${detalle.FECHA_COMENTARIO_OTRO_2 || ''}"  readonly></td>
        </tr>
    `; 
          }

           
        });
    
        tablaDetalle += `</tbody></table>`;
    
        // Añadir tabla de detalles al formulario
        $('#contenido_editar_cuestionario_calificando').append(tablaDetalle);
    },
    error: function(error) {
        console.log("Error en la petición AJAX:", error);
    }
  });
}

// Función para actualizar detalles en tiempo real
function Eliminar_detalle_adicional(idDetalle,id) {
  $.ajax({
    url: "../models/Logros_lideres.php",
    type: 'POST',
    data: {
      op: 'Eliminar_detalle_adicional',
      idDetalle: idDetalle 
    },    async: false,  // Hacer la solicitud síncrona

    success: function(data) {
      if(data[0].success==true){
      console.log(data[0].message);} else {      console.log(data[0].message, error);
      }
    },
    error: function(error) {
     }
  });
  Listar_logros_gestionar(id);
}
function actualizarDetalle(idDetalle, campo, valor, id) {
  $.ajax({
    url: "../models/Logros_lideres.php",
    type: 'POST',
    data: {
      op: 'Actualizar_logro',
      idDetalle: idDetalle,
      campo: campo,
      valor: valor
    },
    success: function(response) {
      if(response[0].campo==valor){
      console.log("Actualización exitosa:", response);} else {      console.log("Error en la actualización:", error);
      }
    },
    error: function(error) {
      console.log("Error en la actualización:", error);
    }
  });
  Listar_logros_gestionar(id);
}

function actualizarDetalle_calificar(idDetalle, campo, valor, id) {
  $.ajax({
    url: "../models/Logros_lideres.php",
    type: 'POST',
    data: {
      op: 'Actualizar_logro',
      idDetalle: idDetalle,
      campo: campo,
      valor: valor
    },
    success: function(response) {
      if(response[0].campo==valor){
      console.log("Actualización exitosa:", response);} else {      console.log("Error en la actualización:", error);
      }
    },
    error: function(error) {
      console.log("Error en la actualización:", error);
    }
  });
  Listar_logros_gestionar_calificar(id);
}
function Crear_detalle_adicional(idpregunta,idcuestionario) {
  $.ajax({
    url: "../models/Logros_lideres.php",
    type: 'POST',
    data: {
      op: 'Crear_detalle_adicional',
      idpregunta: idpregunta,
      idcuestionario: idcuestionario 
    },async: false,  // Hacer la solicitud síncrona

    success: function(response) {
      if(response[0].campo==valor){
      console.log("Actualización exitosa:", response);
    } else {      console.log("Error en la actualización:", error);
      }
    },
    error: function(error) {
      console.log("Error en la actualización:", error);
    }
  });
  Listar_logros_gestionar(idcuestionario);
}

function Crear_logros_usuario() {
    $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/Logros_lideres.php",
        async: true,
        dataType: "json",
        data: { op: 'Crear_logros_usuarios',periodo:'MES',idjefe:$("#id_jefe_directo").val(),idusuario:$("#idUser").val(),id_comentarista1:$("#id_comentarista1").val(),id_comentarista2:$("#id_comentarista2").val(),fhIni2:$("#fhIni2").val(),fhFin2:$("#fhFin2").val()},
        success: function(data) {  
              console.log(data[0].ID_INSERTADO+'inserte ')
              
              Swal.fire({
                title: 'Cuestionario creado',
                text: `Se agregaron datos de logro iniciales, por favor diligenciar el formulario creado. El id de cuestionario es ${data[0].ID_INSERTADO}`,
                icon: 'success',
                confirmButtonText: 'OK'
            });              
 
        },
        error: function(xhr, status, error) {
            console.error("Error: " + error);
        }
    }).fail(function(data) {
        console.error("Fail: ", data);
    });
}
