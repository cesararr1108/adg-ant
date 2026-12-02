const consultarCuentas = async () => {
  try {
    const resp = await enviarPeticion({
      op: "s_cuentas",
      link: "../models/balancePrueba.php"
    });
    if (!resp || resp.length === 0) {
      console.warn("No se encontraron cuentas");
      return;
    }
    const $select = $("#slcCuentas");
    $select.empty();
    $select.append(new Option("Seleccione una cuenta", "", true, false));
    resp.forEach(cuenta => {
      const text = `${cuenta.SAKNR} - ${cuenta.DESCRIP} `;
      $select.append(new Option(text, cuenta.SAKNR));
    });

    $select.trigger("change");

  } catch (error) {
    console.error("Error al consultar cuentas:", error);
  }
};


const LoadImg = async (texto) => {
  const html = `
  <center>
    <figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>
    <figcaption>${texto}</figcaption>
  </center>`;

  $(".centrado-porcentual").html(html);
  $(".form-control").attr("disabled", true);
  $(".centrado-porcentual").show();
  $("#Bloquear").show();

  return Promise.resolve();
}
const UnloadImg = async () => {
  $("#Bloquear").hide();
  $(".centrado-porcentual").hide();
  $(".form-control").attr("disabled", false);

  return Promise.resolve();
}

const consultarBalance = async () => {
  try {
    LoadImg("Consultando balance...");

    // Obtener valores de los filtros
    const anio = $("#slcAnio").val();
    const sociedad = $("#slcOrg").val();
    const mes_ini = parseInt($("#slcMesIni").val());
    const mes_fin = parseInt($("#slcMesFin").val());
    if (!mes_ini || !mes_fin) {
      Swal.fire("Atención", "Debe seleccionar el mes inicial y final.", "warning");
      UnloadImg();
      return;
    }

    if (mes_ini > mes_fin) {
      Swal.fire("Atención", "El mes inicial no puede ser mayor que el mes final.", "error");
      UnloadImg();
      return;
    }

    if (!anio) {
      Swal.fire("Atención", "Debe seleccionar el año.", "warning");
      UnloadImg();
      return;
    }
    if (!sociedad) {
      Swal.fire("Atención", "Debe seleccionar una organización o sociedad.", "warning");
      UnloadImg();
      return;
    }
    const cuentas = $("#slcCuentas").val() || [];

    if (cuentas.length === 0) {
      Swal.fire("Atención", "Debe seleccionar por lo menos una cuenta.", "error");
      UnloadImg();
      return;
    }

    const resp = await enviarPeticion({
      op: "s_balance",
      link: "../models/balancePrueba.php",
      cuentas,
      sociedad,
      mes_ini,
      mes_fin,
      anio
    });

    if (!resp || resp.length === 0) {
      $("#contenedorTabla").empty();
      $("#contenedorTabla").html(`<div class="alert alert-danger" role="alert">
                                                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                                    <span class="sr-only">Error:</span>
                                                    No existen resultados para las condiciones seleccionadas.
                                                  </div>`);
      UnloadImg();
      return;
    }
    crearTablaBalance(resp);

  } catch (error) {
    console.error("Error al consultar balance:", error);
    Swal.fire("Error", "Ocurrió un error al consultar el balance.", "error");
  } finally {
    UnloadImg();
  }
};


const crearTablaBalance = async (data) => {
  $("#contenedorTabla").empty();
  const tabla = $(`
    <table id="tblBalance" class="table table-sm align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th>Cuenta</th>
          <th>Descripción</th>
          <th>Cuenta Contrap.</th>
          <th>Documento</th>
          <th>Referencia</th>
          <th>Nombres</th>
          <th>Año</th>
          <th>Mes</th>
          <th>Débito</th>
          <th>Crédito</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot class="table-light fw-bold text-end">
        <tr>
          <td colspan="8" class="text-center">TOTALES</td>
          <td id="totalDebito"></td>
          <td id="totalCredito"></td>
        </tr>
      </tfoot>
    </table>
  `);

  let totalDebito = 0;
  let totalCredito = 0;

  const tbody = tabla.find("tbody");

  $.each(data, (i, row) => {
    const debito = parseFloat(row.DEBITO) || 0;
    const credito = parseFloat(row.CREDITO) || 0;

    totalDebito += debito;
    totalCredito += credito;

    const tr = $(`
      <tr>
        <td>${row.CUENTA}</td>
        <td>${row.DESCRIP}</td>
        <td>${row.CUENTA_CONTRAPARTIDA}</td>
        <td>${row.BELNR}</td>
        <td>${row.DOC_REFERENCIA}</td>
        <td>${row.NOMBRES}</td>
        <td class="text-center">${row.ANIO}</td>
        <td class="text-center">${row.MES}</td>
        <td>${formatNumber(debito)}</td>
        <td>${formatNumber(credito)}</td>
      </tr>
    `);

    tbody.append(tr);
  });

  tabla.find("#totalDebito").text(formatNumber(totalDebito));
  tabla.find("#totalCredito").text(formatNumber(totalCredito));

  $("#contenedorTabla").append(tabla);
  if ($.fn.DataTable.isDataTable('#tblBalance')) {
    $('#tblBalance').DataTable().destroy();
  }
  if ($.fn.DataTable) {
    $("#tblBalance").DataTable({
      paging: true,
      searching: true,
      order: [
        [0, "asc"]
      ],
      language: {
        url: "//cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
      },
      dom: 'Bfrtip',
      buttons: [{
          extend: 'copyHtml5',
          text: '<i class="fa fa-copy"></i> Copiar',
          className: 'btn btn-secondary btn-sm'
        },
        {
          extend: 'excelHtml5',
          text: '<i class="fa fa-file-excel"></i> Excel',
          className: 'btn btn-success btn-sm'
        }
        /*,
              {
                extend: 'csvHtml5',
                text: '<i class="fa fa-file-csv"></i> CSV',
                className: 'btn btn-info btn-sm'
              },
              {
                extend: 'pdfHtml5',
                text: '<i class="fa fa-file-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm',
                orientation: 'landscape',
                pageSize: 'A4',
                title: 'Balance de Prueba'
              },
              {
                extend: 'print',
                text: '<i class="fa fa-print"></i> Imprimir',
                className: 'btn btn-primary btn-sm'
              }*/
      ]
    });
  }

}

function formatNumber(num) {
  return num.toLocaleString("es-CO", {
    minimumFractionDigits: 2
  });
}

$(function () {
  (async () => {
    await LoadImg('Cargando espere...');
    carga_anios('slcAnio');
    carga_mes('slcMesIni');
    carga_mes('slcMesFin');
    $("#slcCuentas").select2({
      placeholder: 'Seleccione una o varias cuentas',
      language: "es"
    });
    await consultarCuentas();
    await UnloadImg()
  })();

  $("#btn-consultar").click(async function () {
    await consultarBalance();
  })
});
