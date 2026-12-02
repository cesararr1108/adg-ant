const gruposArticulos = async () => {
  const data = {
    link: "../models/Eventos.php",
    op: "B_GARTICULOS"
  }
  try {
    const resp = await enviarPeticion(data);
    let options = ``;
    resp.forEach(function (d) {
      options += '<option value="' + d.GRUPO_ARTICULO + '">' + d.GRUPO_ARTICULO + ' - ' + d.DESCRIPCION1 + '</option>'
    })
    $("#slcGrupo").html(options);
  } catch (e) {
    console.log(e);
  }

}
const centrosDistribucion = async () => {
  const org = $("#Organizacion").val();
  const data = {
    link: "../models/stockADGvsSAP.php",
    op: "s_centros",
    org: org
  }
  try {
    const resp = await enviarPeticion(data);
    let options = ``;
    resp.forEach(function (d) {
      options += '<option value="' + d.centro_suministrador + '-' + d.almacen + '"> CENTRO: ' + d.centro_suministrador + ' - ALMACEN : ' + d.almacen + '</option>'
    })
    $("#slcCentros").html(options);
  } catch (e) {
    console.log(e);
  }
}

const consultarStock = async () => {
  LoadImg('Consultando información en SAP...');
  let slctCentros = $("#slcCentros").val().split('-');
  let centro = slctCentros[0];
  let almacen = slctCentros[1];
  let material = $("#txtCodigoMaterial").val().trim();
  let org = $("#Organizacion").val();
  let grupos = [];
  $("#slcGrupo option").each(function () {
    if ($(this).is(':selected')) {
      grupos.push($(this).val().trim());
    }
  })
  const data = {
    link: "../models/stockADGvsSAP.php",
    op: "s_stock",
    org: org,
    centro: centro,
    almacen: almacen,
    grupos: grupos,
    material: material
  }

  try {
    const resp = await enviarPeticion(data);
    crearTabla(resp);
    UnloadImg()
  } catch (e) {
    console.log(e);
    UnloadImg()
  }
}

function LoadImg(texto) {
  html = '<img src="../resources/icons/preloader.gif" class="img-fluid "/><div>' + texto + '</div>';
  $(".centrado-porcentual").html(html);
  $(".form-control").attr("disabled", true);
  $(".centrado-porcentual").show();
  $("#Bloquear").show();
}

function UnloadImg() {
  $("#Bloquear").hide();
  $(".centrado-porcentual").hide();
  $(".form-control").attr("disabled", false);
}

function crearTabla(datos) {
  // Crear la tabla
  var tabla = $('<table>')
    .attr('id', 'tabla-inventario')
    .addClass('display nowrap')
    .css('width', '100%');

  // Crear el encabezado
  var thead = $('<thead>');
  var encabezado = $('<tr>');

  encabezado.append($('<th>').text('Código'));
  encabezado.append($('<th>').text('Descripción'));
  encabezado.append($('<th>').text('Grupo'));
  encabezado.append($('<th>').text('Centro'));
  encabezado.append($('<th>').text('Almacén'));
  encabezado.append($('<th>').text('Stock ADG'));
  encabezado.append($('<th>').text('Stock SAP'));
  encabezado.append($('<th>').text('Diferencia'));

  thead.append(encabezado);
  tabla.append(thead);

  // Añadir la tabla al contenedor
  $('#contenedor-tabla').empty().append(tabla);

  // Inicializar DataTable con botones de exportación
  $('#tabla-inventario').DataTable({
    dom: 'Bfrtip', // Mostrar botones, filtro, información y paginación
    buttons: [{
        extend: 'copy',
        text: '<i class="fas fa-copy"></i> Copiar',
        className: 'btn btn-secondary btn-sm'
      },
      {
        extend: 'csv',
        text: '<i class="fas fa-file-csv"></i> CSV',
        className: 'btn btn-info btn-sm'
      },
      {
        extend: 'excel',
        text: '<i class="fas fa-file-excel"></i> Excel',
        className: 'btn btn-success btn-sm'
      }/*,
      {
        extend: 'pdf',
        text: '<i class="fas fa-file-pdf"></i> PDF',
        className: 'btn btn-danger btn-sm'
      },
      {
        extend: 'print',
        text: '<i class="fas fa-print"></i> Imprimir',
        className: 'btn btn-warning btn-sm'
      }*/
    ],
    data: datos,
    columns: [{
        data: 'codigo'
      },
      {
        data: 'descripcion'
      },
      {
        data: 'grupo'
      },
      {
        data: 'centro'
      },
      {
        data: 'almacen'
      },
      {
        data: 'stockADG'
      },
      {
        data: 'stockSAP'
      },
      {
        data: 'diferencia',
        render: function (data, type, row) {
          if (type === 'display' || type === 'export') {
            if (data < 0) {
              return '<span style="color:red; font-weight:bold;">' + data + '</span>';
            } else if (data > 0) {
              return '<span style="color:green; font-weight:bold;">' + data + '</span>';
            }
          }
          return data;
        }
      }
    ],
    responsive: true,
    pageLength: 10,
    language: {
      buttons: {
        copyTitle: 'Copiar al portapapeles',
        copySuccess: {
          _: '%d filas copiadas',
          1: '1 fila copiada'
        },
        excel: 'Excel',
        pdf: 'PDF',
        print: 'Imprimir',
        csv: 'CSV'
      },
      search: "Buscar:",
      lengthMenu: "Mostrar _MENU_ registros por página",
      info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
      paginate: {
        first: "Primera",
        last: "Última",
        next: "Siguiente",
        previous: "Anterior"
      }
    }
  });
}


$(function () {
  const Org = $("#Organizacion").val();
  if (Org == '1000') {
    $("#slcOrganizacion").html('<option value="1000">COMERCILIZADORA MULTIDROGAS DE COLOMBIA</option>');
  } else {
    $("#slcOrganizacion").html('<option value="2000">DISTRIBUIDORA FARMACÉUTICA ROMA</option>');
  }
  $("#slcGrupo").select2({
    placeholder: 'Seleccione uno o varios grupos',
    language: "es"
  });
  gruposArticulos();
  centrosDistribucion();
  $("#Consultar").click(function () {
    consultarStock();
  });
  $("#Exportar").click(function () {
    if ($("#resultados").html() == '') {
      Swal.fire('Oops', 'No hay nada que exportar.', 'error');
    } else {
      fnExcelReport('tableResult');
    }
  })

});
