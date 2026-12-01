const link_ = '../models/rptImpuestoIngreso.php';
const listarCentros = async () => {
  const data = {
    link: link_,
    op: 's_centros'
  };
  try {
    const resp = await enviarPeticion(data);
    let options = ``;
    resp.forEach((d) => {
      options += `<option value="${d.centro}">${d.centro} - ${d.descripcion}</option>`;
    });
    $("#centros").html(options);
  } catch (e) {
    console.log(e);
  }
}

const listarIngresos = async () => {
  const data = {
    link: link_,
    op: 's_ingresos',
    fhIni: $("#fhIni").val(),
    fhFin: $("#fhFin").val(),
    centro: $("#centros").val()
  };
  try {
    showLoadingSwalAlert2('Consultando información en SAP...', false, true);
    const resp = await enviarPeticion(data);
    $("#contResultados").html(`<br><div class="alert alert-warning"><i class="fa-solid fa-circle-info"></i> ${resp.length} registros encontados</div>`);

    let colHeadersArr = [];
    let columnsArr = [];
    const table = document.getElementById("handsontable");
    colHeadersArr = ['MATERIAL', 'DESCRIPCION', 'OC', 'FECHA OC', 'IMPUESTO OC', 'INDICADOR INGRESO', 'IMPUESTO INGRESO', 'FECHA INGRESO', 'DOC CONTABLE'];

    columnsArr = [{
      data: "MATERIAL",
      type: "text",
      readOnly: true
    }, {
      data: "DESCRIPCION",
      type: "text",
      readOnly: true
    }, {
      data: "ORDEN_COMPRA",
      type: "text",
      readOnly: true
    }, {
      data: "FECHA_ORDEN",
      type: "text",
      readOnly: true
    }, {
      data: "TAXIB",
      type: "text",
      readOnly: true
    }, {
      data: "MWSKZ",
      type: "text",
      readOnly: true
    }, {
      data: "TEXT1",
      type: "text",
      readOnly: true
    }, {
      data: "FECHA_INGRESO",
      type: "text",
      readOnly: true
    }, {
      data: "DOC_CONTABLE",
      type: "text",
      readOnly: true
    }];

    hot = new Handsontable(table, {
      data: resp,
      height: $(window).height() - 10,
      autoColumnSize: true, // Ajuste dinámico del tamaño de columna
      stretchH: 'all', // Esto permite que las columnas se estiren proporcionalmente
      colHeaders: colHeadersArr,
      columns: columnsArr,
      colResize: true,
      dropdownMenu: true,
      hiddenColumns: {
        indicators: true,
      },
      contextMenu: true,
      multiColumnSorting: true,
      filters: true,
      rowHeaders: true,
      autoWrapCol: true,
      autoWrapRow: true,
      licenseKey: "non-commercial-and-evaluation",
      afterChange: function (changes, source) {
        if (source === 'edit') {
          this.undo(); // Deshacer el cambio realizado
        }
      }
    });
    $("#handsontable").addClass("full-screen");
    dissminSwal();
  } catch (e) {
    console.log(e);
    dissminSwal();
  }
}

$(function () {
  listarCentros();
  var today = new Date();
  $("#fhIni,#fhFin").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  }).datepicker('setDate', today);
  $("#btnConsultar").click(() => {
    listarIngresos();
  });
  $('#btnExport').on('click', async function () {
    try {
      const data = hot.getData(); // Obtiene los datos
      const headers = hot.getColHeader(); // Obtiene los encabezados
      const exportData = [headers, ...data];

      // Recorremos los datos para convertir valores numéricos si es necesario
      const processedData = exportData.map(row =>
        row.map(cell => {
          if (!isNaN(cell) && cell !== null && cell !== '') {
            return Number(cell); // Convierte valores numéricos
          }
          return cell; // Deja los demás valores como están
        })
      );
      // Crea la hoja de trabajo con los datos procesados
      const worksheet = XLSX.utils.aoa_to_sheet(processedData);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, 'Datos');

      // Escribe el archivo Excel
      XLSX.writeFile(workbook, 'datos.xlsx');
    } catch (error) {
      console.error('Error durante la exportación:', error);
    }
  });
});
