
$(document).ready(function() {
  $('#btnGenerar').on('click', function() {
      // Obtener el valor del textarea, dividirlo por líneas y eliminar espacios en blanco
      const eanInput = $('#ean').val().trim();
      const eanList = eanInput.split('\n').map(ean => ean.trim()).filter(ean => ean !== "");

      if (eanList.length === 0) {
          alert("Por favor, ingrese al menos un código EAN.");
          return;
      }

      // Crear la solicitud AJAX para cada EAN
      let results = [];  // Array para almacenar los resultados

      eanList.forEach(ean => {
          $.ajax({
              url: "../models/javierean.php",
              type: "POST",
              data: { op: 'Buscar_OT', ean: ean },
              dataType: "json",
              async: false,  // Esto hará que cada solicitud se complete antes de pasar a la siguiente
              success: function(response) {
                  results = results.concat(response);
              },
              error: function() {
                  alert("Hubo un error al procesar el EAN: " + ean);
              }
          });
      });

      // Construir la tabla de resultados
      let table = '<table class="table table-striped table-bordered table-responsive-md">';
      table += '<thead class="thead-dark"><tr><th>Código Material</th><th>Descripción</th><th>EAN</th><th>GRUPO</th><th>LAB</th></tr></thead><tbody>';

      results.forEach(item => {
          table += `<tr><td>${item.CODIGO_MATERIAL}</td><td>${item.DESCRIPCION}</td><td>${item.ean}</td><td>${item.GRUPO_ARTICULOS}</td><td>${item.LAB}</td></tr>`;
      });

      table += '</tbody></table>';

      // Mostrar la tabla en el div con id "resultado"
      $('#resultado').html(table);
  });
});