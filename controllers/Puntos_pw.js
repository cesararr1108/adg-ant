$(function(){ 
  $("#select_org").val($("#Org").val());
  $("#select_org2").val($("#Org").val());
  var option = OficinasVentas('N');
  $("#select_Oficina").html(option);
  $("#select_Oficina2").html(option);
   $("#fhIni2").val(FechaActual());
  $("#fhFin2").val(FechaActual());
  var fecha_actual = new Date();
  var mes_actual = fecha_actual.getMonth() + 1; // Los meses en JavaScript van de 0 a 11
  var año_actual = fecha_actual.getFullYear();

  // Asegurarse de que el mes tenga dos dígitos
  mes_actual = mes_actual < 10 ? '0' + mes_actual : mes_actual;

  // Configurar el datepicker
  $('#fhIni').datepicker({
      format: "mm-yyyy",
      startView: "months",
      minViewMode: "months",
      language: "es",
      autoclose: true,
      startDate: año_actual + '-' + mes_actual, // Configura la fecha inicial
      viewMode: "months",
      minViewMode: "months"
  }).datepicker('setDate', new Date(año_actual, mes_actual - 1, 1)); // Establecer la fecha por defecto

  $('#fhIni2, #fhFin2').datepicker({
    format: "dd-mm-yyyy",     // Formato para mostrar día, mes y año
    startView: "days",        // Empieza la vista en días
    minViewMode: "days",      // Modo de vista mínima en días
    language: "es",           // Establece el idioma a español
    autoclose: true           // Cierra el selector automáticamente después de seleccionar
}).datepicker('setDate', new Date(año_actual, mes_actual - 1, 1));


  
});


function PDF_Boletas(oficina, id) {
  // Determinar la URL según el valor de archivoexc
  let baseUrl = '../resources/pdf/PDF_Boleta_pw.php';
  
  // Construir la URL con parámetros GET
  let url = `${baseUrl}?oficina=${encodeURIComponent(oficina)}&id=${encodeURIComponent(id)}`;
  
  // Configurar el iframe con la URL construida
  $("#ModalBody").html('<iframe width="100%" height="100%" id="tickets" src="'+url+'" />');
  
  // Mostrar el modal
  $("#ModalBoletas").modal("show");
}



function Listar_sorteos() {
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Puntos_pw.php",
      async: true,
      dataType: "json",
      data: { op: 'Listar_Sorteos', orga: $("#select_org").val(), fecha: $("#fhIni").val() },
      success: function(data) {
          // Limpia el contenido del tbody solo una vez
          $('#sorteosTable tbody').empty();
          
          // Recorre los datos y construye las filas de la tabla
          data.forEach(function(item) {
              var boton = '';
              
              if (item.estado == 'LIQUIDADO') {
                  boton = '<button id="consultar_evento_liquidado_' + item.id + '" onclick="Consultar_evento_liquidado(\'' + item.id + '\')" class="btn btn-primary mb-3">CONSULTAR LIQUIDADO</button>';
                  boton += '<button id="consultar_sorteo_' + item.id + '" onclick="PDF_Boletas(\'' + item.organizacion + '\',\'' + item.id + '\')" class="btn btn-primary mb-3">IMPRIMIR</button>';
              } else if (item.estado == 'ACTIVO') {
                  boton = '<button id="consultar_evento_activo_' + item.id + '" onclick="Consultar_evento_activo(\'' + item.organizacion + '\', \'' + item.fecha_inicial + '\', \'' + item.fecha_final + '\', \'' + item.id + '\')" class="btn btn-primary mb-3">ACTIVO</button>';
                  boton += '<button id="Liquidar_sorteo_' + item.id + '" onclick="Liquidar_sorteo_inicio(\'' + item.id + '\')" class="btn btn-success mb-3 btn-disabled">LIQUIDAR</button>';
              }

              var row = '<tr>' +
                  '<td>' + item.id + '</td>' +
                  '<td>' + item.sorteo + '</td>' +
                  '<td>' + item.fecha_inicial + '</td>' +
                  '<td>' + item.fecha_final + '</td>' +
                  '<td>' + item.organizacion + '</td>' +
                  '<td>' + boton + '</td>' +
                  '</tr>';
              
              // Agregar la nueva fila a la tabla
              $('#sorteosTable tbody').append(row);
          });
          $("#sorteosTable").removeClass('hide');

      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data) {
      console.error(data);
  });
}


function Consultar_evento_activo(orga,fechai,fechaf,id){
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Puntos_pw.php",
      async: true,
      dataType: "json",
      data: { op: 'Consultar_evento_activo', orga: orga, fechai:fechai, fechaf:fechaf },
      success: function(data){
          // Limpia el contenido del tbody
          $('#sorteosTableDetalle').empty(); 
          data.forEach(function(item) { 
              var row = '<tr>' +                  
                  '<td>' + id + '</td>' + 
                  '<td>' + item.CODIGO_SAP + '</td>' +
                  '<td>' + item.NOMBRE_CLIENTE + '</td>' +
                  '<td>' + formatNum2(Math.round(item.VENTA ),'$')+ '</td>' +
                  '<td>' + Math.round(item.VENTA / 500000) + '</td>' +
                  '</tr>';
              $('#sorteosTableDetalle').append(row);
              $("#consultar_evento_activo_"+id).addClass('btn-disabled');
              $("#Liquidar_sorteo_"+id).removeClass('btn-disabled');

          });
          $("#sorteosTableDetalleEncabezado").removeClass('hide'); 
      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data){
      console.error(data);
  });
} 

function Consultar_evento_liquidado(id){
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Puntos_pw.php",
      async: true,
      dataType: "json",
      data: { op: 'Consultar_evento_liquidado', id: id },
      success: function(data){
          // Limpia el contenido del tbody
          $('#sorteosTableDetalle').empty(); 
          data.forEach(function(item) { 
              var row = '<tr>' +                  
                  '<td>' + id + '</td>' + 
                  '<td>' + item.CODIGO_SAP + '</td>' +
                  '<td>' + item.NOMBRES + '</td>' +
                  '<td>' + formatNum2(item.COMPRAS ,'$')+ '</td>' +
                  '<td>' + item.BOLETAS + '</td>' +
                  '</tr>';
              $('#sorteosTableDetalle').append(row);
              $("#consultar_evento_activo_"+id).addClass('btn-disabled');
              $("#Liquidar_sorteo_"+id).removeClass('btn-disabled');
          });
          $("#sorteosTableDetalleEncabezado").removeClass('hide'); 
      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data){
      console.error(data);
  });
}



function Liquidar_sorteo_inicio(ide) {
  $("#sorteosTableDetalle").removeClass('hide');
  $('#sorteosTableDetalle tr').each(function() {
      var id = $(this).find('td').eq(0).text();
      var codigo_sap = $(this).find('td').eq(1).text();
      var compras = $(this).find('td').eq(3).text();
      var boletas = $(this).find('td').eq(4).text();
      Liquidar_sorteo(id, codigo_sap, compras, boletas, this);  // Pasar 'this' como row
  });
  Liquidar_sorteo_finalizar(ide);
}

function Liquidar_sorteo(id, codigo_sap, compras, boletas, row) {  // Recibir 'row' como parámetro
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Puntos_pw.php",
      async: true,
      dataType: "json",
      data: { op: 'Liquidar_sorteo', id: id, codigo_sap: codigo_sap, compras: unformatNum(compras), boletas: boletas },
      success: function(data) {
          console.log("Liquidación exitosa para ID: " + id);
          $(row).css('background-color', 'green');  // Usar 'row' para colorear la fila
      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data) {
      console.error(data);
  });
} 
function Guardar_sorteo_nuevo() {
  var sorteo = $("#nombre_sorteo").val();
  var fecha_inicial = $("#fhIni2").val();
  var fecha_final = $("#fhFin2").val();
  var orga = $("#select_org2").val();

  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Puntos_pw.php",
      async: true,
      dataType: "json",
      data: { 
          op: 'Guardar_sorteo_nuevo',  
          sorteo: sorteo, 
          fecha_inicial: fecha_inicial, 
          fecha_final: fecha_final, 
          orga: orga 
      },
      success: function(data) {
          if (data.status === "success") {
              Swal.fire({
                  title: '¡Éxito!',
                  text: 'El sorteo se guardó correctamente.',
                  icon: 'success',
                  confirmButtonText: 'OK'
              });
          } else {
              Swal.fire({
                  title: 'Error',
                  text: 'Hubo un problema al guardar el sorteo.',
                  icon: 'error',
                  confirmButtonText: 'OK'
              });
          }
      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
          Swal.fire({
              title: 'Error',
              text: 'Hubo un problema al guardar el sorteo.',
              icon: 'error',
              confirmButtonText: 'OK'
          });
      }
  }).fail(function(data) {
      console.error(data);
      Swal.fire({
          title: 'Error',
          text: 'Hubo un problema al guardar el sorteo.',
          icon: 'error',
          confirmButtonText: 'OK'
      });
  });
}


function Liquidar_sorteo_finalizar(id) {   
  $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/Puntos_pw.php",
      async: true,
      dataType: "json",
      data: { op: 'Liquidar_sorteo_finalizar', id: id },
      success: function(data) {
          console.log("Liquidación exitosa para ID: " + id); 
      },
      error: function(xhr, status, error) {
          console.error("Error: " + error);
      }
  }).fail(function(data) {
      console.error(data);
  });
}