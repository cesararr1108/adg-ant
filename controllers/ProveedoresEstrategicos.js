$(document).ready(function() {
  $('#Agregar_presupuestos').on('click', function() {
    var inputArchivo = $('#archivo')[0];
    if (inputArchivo.files.length > 0) {
        var archivo = inputArchivo.files[0];
        var lector = new FileReader();
        lector.onload = function(e) {
            var contenidoCSV = e.target.result;
            mostrarTabla(contenidoCSV);
        };
        lector.readAsText(archivo);
    } else {
        alert("Por favor, seleccione un archivo CSV.");
    }
});

  obtenerOficinasVentas('N','oficina',0);  
  obtenerOficinasVentas('N', 'oficina_select', 0);
  obtenerOficinasVentas('N','oficina_seguimiento',0);
  carga_mes('mes_seguimiento');
  carga_anios('anio_seguimiento');
  carga_mes('mes');
  carga_anios('anio');
  carga_mes('mes_select');
  carga_anios('anio_select');
  $("#buscar_grupo_padre").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: "../models/ProveedoresEstrategicos.php",
        method: 'POST',
        dataType: 'json',
        data: {
          query: request.term,
          op: 'Buscar_padre'
        },
        success: function (data) {
          response($.map(data, function (item) {
            return {
              label: item.NOMBRES,
              value: item.NOMBRES,
              grupo_articulo: item.CODIGO_SAP
            };
          }));
        }
      });
    },
    minLength: 6, 
    select: function (event, ui) {
       $('#buscar_grupo_padre').val(ui.item.label);
       $('#grupo_padre').val(ui.item.grupo_articulo);
      return false;
    }
  });
  $("#buscar_zona").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: "../models/ProveedoresEstrategicos.php",
        method: 'POST',
        dataType: 'json',
        data: {
          query: request.term,
          op: 'Buscar_zona',
          oficina: $('#select_oficina').val() 
        },
        success: function (data) {
          response($.map(data, function (item) {
            return {
              label: item.ZONA_VENTAS+'-'+item.ZONA_DESCRIPCION,
              value: item.ZONA_DESCRIPCION,
              zona: item.ZONA_VENTAS
            };
          }));
        }
      });
    },
    minLength: 3,  
    select: function (event, ui) {
       $('#buscar_zona').val(ui.item.label);
       $('#zona').val(ui.item.zona);
      return false;
    }
  });
  
$("#buscar_grupo_hijo").autocomplete({
  source: function (request, response) {
    $.ajax({
      url: "../models/ProveedoresEstrategicos.php",
      method: 'POST',
      dataType: 'json',
      data: {
        query: request.term,
        op: 'Buscar_grupo'
      },
      success: function (data) {
        response($.map(data, function (item) {
          return {
            label: item.DESCRIPCION1,
            value: item.DESCRIPCION1,
            grupo_articulo: item.GRUPO_ARTICULO
          };
        }));
      }
    });
  },
  minLength: 6,  
  select: function (event, ui) {
     $('#buscar_grupo_hijo').val(ui.item.label);
     $('#grupo_hijo').val(ui.item.grupo_articulo);
    return false;
  }
});
$("#Iniciar_creacion").click(function() {
  Crear_seguimiento_proveedor_estrategico();
});
$("#Agregar_laboratorio").click(function() {
  Agregar_grupos_seguimiento()
});
$("#Crear_plantilla_csv").click(function() {
  Crear_plantilla()
});
$("#Buscar_seguimiento").click(function() {
  Consultar_seguimiento();
});
setTimeout(function() {    
  Listar_seguimiento_select();
  Listar_seguimiento_select_b ();
}, 2000);

$('#select_seguimiento').change(function(){
   
  Listar_grupos_en_seguimiento()
  });
  $('#oficina_select, #mes_select, #anio_select').change(function(){
   
    Listar_seguimiento_select ()    
   });
  $('#oficina_seguimiento, #mes_seguimiento, #anio_seguimiento').change(function(){
   
     Listar_seguimiento_select_b ()    
  });
  
  var observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
         if (mutation.type === 'childList') {
             Listar_grupos_en_seguimiento();
        }
    });
});

 var config = { childList: true };
observer.observe($('#select_seguimiento')[0], config);  
})

function Listar_grupos_en_seguimiento() {
  var id_seguimiento = $('#select_seguimiento').val();

   if (!id_seguimiento) {
    console.error('Error: El id_seguimiento no está presente.');
    
    $('#contenedorDeListado').empty();
    return;
  }

  $.ajax({
      url: "../models/ProveedoresEstrategicos.php",
      method: 'POST',
      data: {
          op: 'Listar_grupos_en_seguimiento',
          id_seguimiento: id_seguimiento
      },
      dataType: 'json',
      success: function(data) {
          if (data.status === "success") {
              var datos = data.data;
               construirArbol(datos);
          } else {
              console.error("Error: " + data.message);
          }
      },
      error: function(jqXHR, textStatus, errorThrown) {
          console.error('Error al realizar la solicitud AJAX:', textStatus, errorThrown);
      }
  });
}
function construirArbol(datos) {
  var arbol = {};

   if (!datos || datos.length === 0) {
     $('#contenedorDeListado').empty();
    return;
  }

   datos.sort(function(a, b) {
    return a.GRUPO_PADRE.length - b.GRUPO_PADRE.length;
  });

   for (var i = 0; i < datos.length; i++) {
    var grupoPadre = datos[i].GRUPO_PADRE;
    var grupoHijo = datos[i].GRUPO_HIJO;

    if (!arbol[grupoPadre]) {
      arbol[grupoPadre] = { hijos: [] };
    }

    arbol[grupoPadre].hijos.push(grupoHijo);
  }

   var htmlArbol = '<div id="Listado_de_laboratorios" class="d-sm-flex align-items-start justify-content-between mb-4">';
  
  for (var grupoPadre in arbol) {
    htmlArbol += '<ul class="list-group mr-3">';
    htmlArbol += '<li class="list-group-item">' + grupoPadre;
    htmlArbol += construirSubarbol(arbol[grupoPadre].hijos);
    htmlArbol += '</li></ul>';
  }

  htmlArbol += '</div>';

   $('#contenedorDeListado').html(htmlArbol);
}
function construirSubarbol(hijos) {
  var htmlSubarbol = '<ul class="list-group">';
  for (var i = 0; i < hijos.length; i++) {
    htmlSubarbol += '<li class="list-group-item">' + hijos[i] + '</li>';
  }
  htmlSubarbol += '</ul>';
  return htmlSubarbol;
}

function Crear_plantilla() {
	 
   var id_seguimiento = $('#select_seguimiento').val();

  $.ajax({
      url: "../models/ProveedoresEstrategicos.php",
      method: 'POST',
      data: {
          op: 'Crear_plantilla',
          id_seguimiento: id_seguimiento,
          delimitadorArchivo: delimitadorArchivo 
      },
      dataType: 'json',
      success: function(data) {
          if (data.status === 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Éxito',
              text: "Plantilla CSV creada con éxito, verficar las descargas"
          });
               

              var link = document.createElement('a');
              link.href = 'data:text/csv;charset=utf-8,' + encodeURI(data.csv);
              link.target = '_blank';
              link.download = 'plantilla.csv';
              document.body.appendChild(link);
              link.click();
              document.body.removeChild(link);
          } else {
              console.error("Error al crear la plantilla CSV: " + data.message);
          }
      },
      error: function() {
          console.error('Error al realizar la solicitud AJAX');
      }
  });
}


 


function Crear_seguimiento_proveedor_estrategico(){
  var oficina = $('#oficina').val();
  var descripcion = $('#descripcion_seguimiento').val();
  var mes = $('#mes').val();
  var anio = $('#anio').val();
  $.ajax({
    url: "../models/ProveedoresEstrategicos.php",
    method: 'POST',
    data: {
        op: 'Crear_seguimiento_proveedor_estrategico',
        descripcion: descripcion,
        oficina: oficina,
        mes: mes,
        anio: anio
    },
    dataType: 'json',
    success: function(data) {
      if (data.status === "success") {
         Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: data.message
        });
    } else {
         Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al insertar en la base de datos: ' + data.message
        });
    }
  } 
}); 
}
function Agregar_grupos_seguimiento(){ 
  var id_seguimiento = $('#select_seguimiento').val();
  var padre = $('#grupo_padre').val();
  var hijo = $('#grupo_hijo').val(); 

   if (!padre) {
    Swal.fire({
        icon: 'warning',
        title: 'Alerta',
        text: 'No puede continuar porque no ha seleccionado laboratorio padre.'
    });
    return; 
}
if (!hijo) {
  Swal.fire({
      icon: 'warning',
      title: 'Alerta',
      text: 'No puede continuar porque no ha seleccionado un lab hijo.'
  });
  return;  
}
if (!id_seguimiento) {
  Swal.fire({
      icon: 'warning',
      title: 'Alerta',
      text: 'No puede continuar porque no ha seleccionado un evento.'
  });
  return;  
}
  else{

  $.ajax({
      url: "../models/ProveedoresEstrategicos.php",
      method: 'POST',
      data: {
          op: 'Agregar_grupos_seguimiento', 
          id_seguimiento: id_seguimiento,
          padre: padre,
          hijo: hijo
      },
      dataType: 'json',
      success: function(data) {
          if (data.status === "success") {
               Swal.fire({
                  icon: 'success',
                  title: 'Éxito',
                  text: data.message
              });
              
  Listar_grupos_en_seguimiento();
          } else {
               Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'Error al insertar en la base de datos: ' + data.message
              });
          }
      }
      
  });
}
}


function Listar_seguimiento_select (){
  var oficina = $('#oficina_select').val();
   var mes = $('#mes_select').val();
  var anio = $('#anio_select').val();
  $.ajax({
    url: "../models/ProveedoresEstrategicos.php",
    method: 'POST',
    data: {
        op: 'Listar_seguimiento_select',
        oficina: oficina,
        mes: mes,
        anio: anio
    },
    dataType: 'json',
    success: function(data) {
      $('#select_seguimiento').empty();

      if (data.status === "success") {
        var datos = data.data;
        
       for (var i = 0; i < datos.length; i++) {
        $('#select_seguimiento').append($('<option>', {
            value: datos[i].ID,
            text: datos[i].ID+'-'+datos[i].DESCRIPCION
        }));
    }
    } else {
        console.error("Error: " + data.message);
    }
  }
  
});
}

function Listar_seguimiento_select_b (){
  var oficina = $('#oficina_seguimiento').val();
   var mes = $('#mes_seguimiento').val();
  var anio = $('#anio_seguimiento').val();
  $.ajax({
    url: "../models/ProveedoresEstrategicos.php",
    method: 'POST',
    data: {
        op: 'Listar_seguimiento_select',
        oficina: oficina,
        mes: mes,
        anio: anio
    },
    dataType: 'json',
    success: function(data) {
      $('#select_seguimiento_b').empty();
      if (data.status === "success") {
        var datos = data.data;
        for (var i = 0; i < datos.length; i++) {
        $('#select_seguimiento_b').append($('<option>', {
            value: datos[i].ID,
            text: datos[i].ID+'-'+datos[i].DESCRIPCION
        }));
    }
    } else {
        console.error("Error: " + data.message);
    }
  }
  
});
}
function obtenerSeparadorDecimal() {
   const numero = 1.1;
  const formatoNumero = new Intl.NumberFormat().formatToParts(numero);
  return formatoNumero.find(part => part.type === 'decimal').value;
}
function mostrarTabla(contenidoCSV) {
   $('#tablaPresupuestos').empty();

   var filas = contenidoCSV.split('\n');

   var encabezados = filas[0].split(delimitadorArchivo);
  var encabezadoHTML = '<thead><tr>';

   for (var i = 0; i < encabezados.length; i++) {
      encabezadoHTML += '<th>' + encabezados[i] + '</th>';
  }

   encabezadoHTML += '<th class="zona-columna">DESCRIPCION</th>';
  encabezadoHTML += '</tr></thead>';
  $('#tablaPresupuestos').append(encabezadoHTML);
   var cuerpoHTML = '<tbody>';
  for (var j = 1; j < filas.length; j++) {
      var datos = filas[j].split(delimitadorArchivo);
      cuerpoHTML += '<tr>';

       for (var k = 0; k < datos.length; k++) {
          cuerpoHTML += '<td>' + datos[k] + '</td>';
      }

       cuerpoHTML += '<td class="zona-columna"></td>';
      cuerpoHTML += '</tr>';
  }
  cuerpoHTML += '</tbody>';
  $('#tablaPresupuestos').append(cuerpoHTML);
  
  var subir='<button class="btn btn-success ml-4" onclick="Guardar_presupuestos() ">'+
  '<i class="fas fa-plus"></i> Subir'+
  '</button>';
  $('#tablaPresupuestos').append(subir);


   Buscar_zona_ind();
}
 
function Buscar_zona_ind() {
   $('.zona-columna').each(function (index) {
      if (index === 0) {
          return;
      }
      var zona = $(this).siblings().eq(0).text();
      var fila = $(this).closest('tr');
      $.ajax({
          url: "../models/ProveedoresEstrategicos.php",
          type: 'POST',
          data: {
              op: 'Buscar_zona_ind',
              zona: zona
          },
          success: function (response) {
              var data = JSON.parse(response);
              if (data.status === 'success') {
                   fila.find('.zona-columna').text(data.data[0].ZONA_DESCRIPCION);

                   var segundaColumna = fila.find('td:eq(0)'); 
                  fila.find('.zona-columna').insertAfter(segundaColumna);

                   var encabezado = $('#tablaPresupuestos thead tr');
                  var segundaColumnaEncabezado = encabezado.find('th:eq(0)'); 
                  encabezado.find('.zona-columna').insertAfter(segundaColumnaEncabezado);
              } else {
                  fila.remove();
              }
          },
          error: function (error) {
              console.error('Error en la solicitud AJAX:', error);
          }
      });
  });
}
function Guardar_presupuestos() {
  var datos = [];

  $('#tablaPresupuestos tbody tr').each(function () {
      var fila = $(this);
      var zona = fila.find('td:eq(0)').text();

      datos.push({
          zona: zona,
          pres1: obtenerValorPresupuesto(fila, 1),
          pres2: obtenerValorPresupuesto(fila, 2),
          pres3: obtenerValorPresupuesto(fila, 3),
          pres4: obtenerValorPresupuesto(fila, 4),
          pres5: obtenerValorPresupuesto(fila, 5),
          pres6: obtenerValorPresupuesto(fila, 6),
          pres7: obtenerValorPresupuesto(fila, 7),
          pres8: obtenerValorPresupuesto(fila, 8),
          pres9: obtenerValorPresupuesto(fila, 9),
          pres10: obtenerValorPresupuesto(fila, 10)
      });
  });

  console.log(datos);
  var id_seguimiento = $('#select_seguimiento').val();
  $.ajax({
      url: "../models/ProveedoresEstrategicos.php",
      type: 'POST',
      data: {
          op: 'Guardar_presupuestos',
          id_seguimiento: id_seguimiento,
          datos: datos
      },
      success: function (response) {
        var responseData = JSON.parse(response);
    
        if (responseData.status === 'success') {
           Swal.fire({
              icon: 'success',
              title: 'Éxito',
              text: responseData.message,
          });
      } else {
           Swal.fire({
              icon: 'error',
              title: 'Error',
              text: responseData.message,
          });
      }
    }
    
  });
}
function Formato_moneda(valor) { 
  return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP' }).format(valor);
}
function Consultar_seguimiento() {
  var anio = $('#oficina_seguimiento').val();
  var mes = $('#mes_seguimiento').val();
  var oficina = $('#anio_seguimiento').val();
  var id_seguimiento  = $('#select_seguimiento_b').val();
  
  if (!id_seguimiento) {
    Swal.fire({
      icon: 'error',
      title: 'Errot',
      text: 'Falta el evento o no existe',
  });
    return;
  }
  
  $.ajax({
    url: "../models/ProveedoresEstrategicos.php",
    type: 'POST',
    data: {
      op: 'Consultar_seguimiento',
      oficina : oficina,
      mes : mes,
      anio : anio,
      id_seguimiento  : id_seguimiento  

    },
    success: function (response) {
       var jsonData = JSON.parse(response);
       if (jsonData.status === "error") {
        $('#Informe_seguimiento').html("<p>No existe información para mostrar.</p>");
      } else if (jsonData.status === "success") {
       var tableHtml = '<table id="Tabla_seguimientos" class="table table-bordered" ><tbody>';
       var headers = Object.keys(jsonData.data[0]);
      tableHtml += '<tr>';
      headers.forEach(function (header, index) {
        tableHtml += '<th>' + header + '</th>';
      });
      tableHtml += '</tr>';
      jsonData.data.forEach(function (rowData) {
        tableHtml += '<tr>';
        headers.forEach(function (key, index) {
          if (key.startsWith('CUMPLI')) {
            var eqIndex = parseInt(key.replace('CUMPLI', ''));  
            var cuotaKey = 'CUOTA' + eqIndex;
            var javKey = findJAVKey(headers, eqIndex);  
            var cumpliKey = 'CUMPLI' + eqIndex;
            var eqNumerator = parseFloat(rowData[javKey]);
            var eqDenominator = parseFloat(rowData[cuotaKey]);
            var eqResult = isNaN(eqNumerator) || isNaN(eqDenominator) ? 'NaN' : ((eqNumerator / eqDenominator) * 100).toFixed(2) + '%';
             rowData[cumpliKey] = eqResult;
            }
          tableHtml += '<td>' + rowData[key] + '</td>';
        });
        tableHtml += '</tr>';
      });
      tableHtml += '</tbody></table>';
      tableHtml = Eliminar_encabezados_prefijados(tableHtml);
      $('#Informe_seguimiento').html(tableHtml);
      $('#Tabla_seguimientos tbody tr').each(function (i, row) {
         $(row).find('td').each(function (j, cell) {
           if (j % 3 !== 0) {
             var valorOriginal = $(cell).text();
            $(cell).text(Formato_moneda(valorOriginal));
          }
        });
      });
      
$('#Tabla_seguimientos tbody tr').each(function (i, row) {
  $(row).find('td').each(function (j, cell) {
     if (j != 0 && j % 3 == 0) {    var valor = parseFloat($(cell).text());

     if (valor >= 0 && valor <= 50) {
      $(cell).addClass('bg-danger');
    } else if (valor > 50 && valor < 100) {
      $(cell).addClass('bg-warning');
    } else {
      $(cell).addClass('bg-success');
    } 
  }
  });
});
}   
    }
  });
}

 function findJAVKey(headers, eqIndex) {
  for (var i = 0; i < headers.length; i++) {
    if (headers[i].includes('JAV') && headers[i].includes(eqIndex)) {
      return headers[i];
    }
  }
  return '';  
}
function Eliminar_encabezados_prefijados(tablaHtml) {
   var $tabla = $(tablaHtml);

   $tabla.find('th').each(function () {
     var textoSinNumeros = $(this).text().replace(/\d/g, '');

     var textoSinGuionBajo = textoSinNumeros.replace(/_/g, ' ');

     var palabrasAEliminar = ['JAV', 'LABORATORIOS', 'LABORATORIO'];
    for (var i = 0; i < palabrasAEliminar.length; i++) {
      textoSinGuionBajo = textoSinGuionBajo.replace(palabrasAEliminar[i], '');
    }

     $(this).text(textoSinGuionBajo);
  });

   return $tabla.prop('outerHTML');
}
function obtenerValorPresupuesto(fila, indice) {
   var valor = fila.find('td:gt(' + indice + ')').first().text().trim();
  return valor !== '' ? valor : '0';
}
function obtenerDelimitadorArchivo() {
  const separadorDecimal = obtenerSeparadorDecimal();

   if (separadorDecimal === ',') {
    return ';';   
  } else {
    return ',';   
  }
}

function formatCurrency(valor) {
   return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP' }).format(valor);
}
const delimitadorArchivo = obtenerDelimitadorArchivo(); 