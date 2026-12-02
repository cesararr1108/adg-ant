let hot = '';
let hotCSV = '';
let csvFilasValidas = [];

const LoadImg = (texto) => {
  let n = 0;
  const html = `
    <center>
      <figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>
      <figcaption>${texto}</figcaption>
      <figcaption id="txtTimer">${n}</figcaption>
    </center>
  `;

  $(".centrado-porcentual").html(html).show();
  $("#Bloquear").show();

  const l = document.getElementById("txtTimer");
  const timerId = setInterval(() => {
    l.innerHTML = n;
    n++;
  }, 1000);
}


const UnloadImg = () => {
  $("#Bloquear").hide();
  $(".centrado-porcentual").hide();
  $(".centrado-porcentual").on('hide.bs.modal', () => clearInterval(timerId));
  $(".form-control").attr("disabled", false);
}
const consultar = async () => {
  LoadImg('Consultando información...');
  const anio = $("#anio_vigencia").val();
  const sociedad = $("#Organizacion").val();
  const resp = await enviarPeticion({
    link: "../models/PcrecimientoRoma.php",
    op: 'cargar_datos',
    anio: anio,
    sociedad: sociedad
  });

  if (resp.length > 0) {
    let colWidthsArr = [];
    let colHeadersArr = [];
    let columnsArr = [];
    const table = document.getElementById("handsontable");
    colHeadersArr = [
      'Año',
      'Zona',
      'Código',
      'Razón',
      'Nombres',
      'Cuota1',
      'Pcj1',
      'Cuota2',
      'Pcj2',
      'Venta Neta',
      'Nota %',
      'Nota Valor'
    ];
    columnsArr = [{
      data: "anio",
      type: "text",
      readOnly: true
    }, 
    {
      data: "zona",
      type: "text",
      readOnly: true
    }
    ,{
      data: "codigo_sap",
      type: "text",
      readOnly: true
    }, {
      data: "razon_comercial",
      type: "text",
      readOnly: true
    }, {
      data: "nombres",
      type: "text",
      readOnly: true
    }, {
      data: "cuota_1",
      type: "numeric",
      readOnly: true,
      numericFormat: {
        pattern: '0,0 $',
        culture: 'es-ES',
      }
    }, {
      data: "pcj_1",
      type: "text",
      readOnly: true
    }, {
      data: "cuota_2",
      type: "numeric",
      readOnly: true,
      numericFormat: {
        pattern: '0,0 $',
        culture: 'es-ES',
      }
    }, {
      data: "pcj_2",
      type: "text",
      readOnly: true
    }, {
      data: "p_neto",
      type: "numeric",
      readOnly: true,
      numericFormat: {
        pattern: '0,0 $',
        culture: 'es-ES',
      }
    }, {
      data: "nota",
      type: "text",
      readOnly: true
    }, {
      data: "valor_pcj",
      type: "numeric",
      readOnly: true,
      numericFormat: {
        pattern: '0,0 $',
        culture: 'es-ES',
      }
    }];

    // Agregar las filas con los datos
    let descripcion = '';
    let inicia = '';
    let finaliza = '';
    resp.forEach(item => {

      let nota = 0;
      let color = '';
      let compras = parseFloat(item.p_neto);
      let cuota1 = parseFloat(item.cuota_1);
      let cuota2 = parseFloat(item.cuota_2);
      if (compras >= cuota1) {
        nota = item.pcj_1;
        color = "#13c77c";
      }
     /* if (compras >= cuota2) {
        nota = item.pcj_2;
        color = "#F6FF9C";
      }*/
      let valor_pcj = ( item.cuota_1 * (nota / 100)).toFixed(0);
      inicia = item.fecha_inicial;
      finaliza = item.fecha_final;
      descripcion = item.descripcion;
      item.nota = nota;
      item.color = color;
      item.valor_pcj = valor_pcj;
    });

    hot = new Handsontable(table, {
      data: resp,
      height: $(window).height() - 10,
      autoColumnSize: true,
      stretchH: 'all',
      colHeaders: colHeadersArr,
      columns: columnsArr,
      colResize: true,
      dropdownMenu: true,
      hiddenColumns: {
        indicators: true,
      },
      search: true,
      contextMenu: false,
      multiColumnSorting: true,
      filters: true,
      rowHeaders: false, //columna numerada con indice
      autoWrapCol: true,
      autoWrapRow: true,
      licenseKey: "non-commercial-and-evaluation",
      language: 'es-MX', // Puedes usar 'es' para español
      afterChange: function (changes, source) {
        if (source === 'edit') {
          this.undo(); // Deshacer el cambio realizado
        }
      }
    });


    let alert = `<div class="alert alert-info" role="alert">
                    <b>${descripcion}</b></br>
                    <b>Inicia : </b> ${inicia}</br>
                    <b>Finaliza : </b> ${finaliza}</br>
				 </div>`;
    $("#tabla-container").html(alert);


  } else {
    $('#tabla-container').html(`<div class="alert alert-danger" role="alert">
								<i class="fa-solid fa-circle-info fa-beat"></i>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
  }
  UnloadImg()
}

/* =====================================================================
   NUEVO: Carga de CSV para T_PLAN_CRECIMIENTO_CMROMA
   ===================================================================== */

// Columnas esperadas del CSV, en el mismo orden que la tabla (sin ID)
const CSV_COLUMNAS = ['ANIO','ZONA', 'ORGANIZACION', 'CODIGO_SAP', 'CUOTA_1', 'PCJ_1',
  'CUOTA_2', 'PCJ_2', 'FECHA_INICIAL', 'FECHA_FINAL', 'DESCRIPCION'
];

// Descarga una plantilla CSV vacía con los encabezados correctos
const descargarPlantillaCSV = () => {
  const contenido = CSV_COLUMNAS.join(',') + '\n' +
    '2026,0001,0001234,10000000,2.5,20000000,4,2026-01-01,2026-12-31,Plan de crecimiento ejemplo\n';
  const blob = new Blob([contenido], {
    type: 'text/csv;charset=utf-8;'
  });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = 'plantilla_plan_crecimiento_cmroma.csv';
  link.click();
  URL.revokeObjectURL(link.href);
}

// Convierte una fecha en 'AAAA-MM-DD' o 'DD/MM/AAAA' a 'AAAA-MM-DD'. Devuelve null si es inválida.
const normalizarFechaCSV = (valor) => {
  if (!valor) return null;
  valor = String(valor).trim();

  // Formato AAAA-MM-DD
  let m = valor.match(/^(\d{4})-(\d{2})-(\d{2})$/);
  if (m) return valor;

  // Formato DD/MM/AAAA
  m = valor.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
  if (m) {
    const dia = m[1].padStart(2, '0');
    const mes = m[2].padStart(2, '0');
    return `${m[3]}-${mes}-${dia}`;
  }
  return null;
}

// Valida y normaliza las filas parseadas del CSV. Devuelve { filasValidas, errores }
const validarFilasCSV = (filas) => {
  const errores = [];
  const filasValidas = [];
  const organizacionSesion = $("#Organizacion").val();

  filas.forEach((fila, idx) => {
    const numFila = idx + 2; // +2 porque la fila 1 es el encabezado
    const anio = String(fila.ANIO || '').trim();
    const organizacion = String(fila.ORGANIZACION || '').trim() || organizacionSesion;
    const codigoSap = String(fila.CODIGO_SAP || '').trim();
    const cuota1 = fila.CUOTA_1 === '' || fila.CUOTA_1 === undefined ? null : parseFloat(fila.CUOTA_1);
    const pcj1 = fila.PCJ_1 === '' || fila.PCJ_1 === undefined ? null : parseFloat(fila.PCJ_1);
    const cuota2 = fila.CUOTA_2 === '' || fila.CUOTA_2 === undefined ? null : parseFloat(fila.CUOTA_2);
    const pcj2 = fila.PCJ_2 === '' || fila.PCJ_2 === undefined ? null : parseFloat(fila.PCJ_2);
    const fechaInicial = normalizarFechaCSV(fila.FECHA_INICIAL);
    const fechaFinal = normalizarFechaCSV(fila.FECHA_FINAL);
    const descripcion = String(fila.DESCRIPCION || '').trim();

    if (!/^\d{4}$/.test(anio)) errores.push(`Fila ${numFila}: ANIO inválido ("${fila.ANIO}")`);
    if (!organizacion) errores.push(`Fila ${numFila}: ORGANIZACION vacía y no hay organización de sesión`);
    if (!codigoSap) errores.push(`Fila ${numFila}: CODIGO_SAP vacío`);
    if (fila.CUOTA_1 !== '' && fila.CUOTA_1 !== undefined && isNaN(cuota1)) errores.push(`Fila ${numFila}: CUOTA_1 inválida`);
    if (fila.PCJ_1 !== '' && fila.PCJ_1 !== undefined && isNaN(pcj1)) errores.push(`Fila ${numFila}: PCJ_1 inválida`);
    if (fila.CUOTA_2 !== '' && fila.CUOTA_2 !== undefined && isNaN(cuota2)) errores.push(`Fila ${numFila}: CUOTA_2 inválida`);
    if (fila.PCJ_2 !== '' && fila.PCJ_2 !== undefined && isNaN(pcj2)) errores.push(`Fila ${numFila}: PCJ_2 inválida`);
    if (!fechaInicial) errores.push(`Fila ${numFila}: FECHA_INICIAL inválida ("${fila.FECHA_INICIAL}")`);
    if (!fechaFinal) errores.push(`Fila ${numFila}: FECHA_FINAL inválida ("${fila.FECHA_FINAL}")`);

    filasValidas.push({
      anio, organizacion, codigo_sap: codigoSap,
      cuota_1: cuota1, pcj_1: pcj1, cuota_2: cuota2, pcj_2: pcj2,
      fecha_inicial: fechaInicial, fecha_final: fechaFinal, descripcion
    });
  });

  return { filasValidas, errores };
}

// Previsualiza el CSV seleccionado en un Handsontable de solo lectura
const previsualizarCSV = () => {
  const archivo = document.getElementById('csvFile').files[0];
  if (!archivo) {
    $("#csvValidacionContainer").html(`<div class="alert alert-warning">Selecciona primero un archivo CSV.</div>`);
    return;
  }

  Papa.parse(archivo, {
    header: true,
    skipEmptyLines: true,
    complete: function (resultado) {
      const { filasValidas, errores } = validarFilasCSV(resultado.data);
      csvFilasValidas = errores.length === 0 ? filasValidas : [];

      if (errores.length > 0) {
        const listaErrores = errores.map(e => `<li>${e}</li>`).join('');
        $("#csvValidacionContainer").html(`
          <div class="alert alert-danger">
            <b>Se encontraron ${errores.length} error(es). Corrige el CSV y vuelve a intentar:</b>
            <ul>${listaErrores}</ul>
          </div>`);
        $("#btnGuardarCSV").attr('disabled', true);
      } else {
        $("#csvValidacionContainer").html(`<div class="alert alert-success">${filasValidas.length} fila(s) listas para guardar.</div>`);
        $("#btnGuardarCSV").attr('disabled', false);
      }

      const contenedor = document.getElementById('handsontableCSV');
      if (hotCSV) hotCSV.destroy();
      hotCSV = new Handsontable(contenedor, {
        data: filasValidas,
        height: 350,
        colHeaders: ['Año', 'Organización', 'Código SAP', 'Cuota 1', 'Pcj 1', 'Cuota 2', 'Pcj 2', 'Fecha inicial', 'Fecha final', 'Descripción'],
        columns: [
          { data: 'anio', readOnly: true },
          { data: 'organizacion', readOnly: true },
          { data: 'codigo_sap', readOnly: true },
          { data: 'cuota_1', type: 'numeric', readOnly: true },
          { data: 'pcj_1', type: 'numeric', readOnly: true },
          { data: 'cuota_2', type: 'numeric', readOnly: true },
          { data: 'pcj_2', type: 'numeric', readOnly: true },
          { data: 'fecha_inicial', readOnly: true },
          { data: 'fecha_final', readOnly: true },
          { data: 'descripcion', readOnly: true }
        ],
        stretchH: 'all',
        rowHeaders: false,
        licenseKey: 'non-commercial-and-evaluation',
        language: 'es-MX'
      });
    },
    error: function (err) {
      $("#csvValidacionContainer").html(`<div class="alert alert-danger">No se pudo leer el archivo: ${err.message}</div>`);
    }
  });
}

// Envía las filas ya validadas al backend para insertarlas
const guardarCSV = async () => {
  if (!csvFilasValidas.length) {
    $("#csvResultadoContainer").html(`<div class="alert alert-warning">No hay filas válidas para guardar. Previsualiza el CSV primero.</div>`);
    return;
  }

  LoadImg('Guardando registros...');
  const resp = await enviarPeticion({
    link: "../models/PcrecimientoRoma.php",
    op: 'guardar_csv',
    datos: JSON.stringify(csvFilasValidas)
  });
  UnloadImg();

  if (resp && resp.ok) {
    $("#csvResultadoContainer").html(`<div class="alert alert-success">${resp.insertados} registro(s) insertado(s) correctamente.</div>`);
    if (resp.errores && resp.errores.length > 0) {
      const lista = resp.errores.map(e => `<li>${e}</li>`).join('');
      $("#csvResultadoContainer").append(`<div class="alert alert-warning"><b>Algunas filas no se insertaron:</b><ul>${lista}</ul></div>`);
    }
    $("#btnGuardarCSV").attr('disabled', true);
    csvFilasValidas = [];
  } else {
    const mensaje = (resp && resp.mensaje) ? resp.mensaje : 'Ocurrió un error al guardar.';
    $("#csvResultadoContainer").html(`<div class="alert alert-danger">${mensaje}</div>`);
  }
}

/* =================== FIN NUEVO: Carga de CSV =================== */


$(function () {
  LoadImg('Cargando');
  carga_anios('anio_vigencia');
  $("#btnConsultar").click(function () {
    consultar();
  });

  const searchField = document.querySelector('#filtro');

  // add a search input listener
  searchField.addEventListener('keyup', (event) => {
    const search = hot.getPlugin('search');
    const queryResult = search.query(event.target.value);
    hot.render();
  });
  $('#btnExportar').on('click', async function () {
    try {
      const data = hot.getData();
      const headers = hot.getColHeader();
      const exportData = [headers, ...data];
      const worksheet = XLSX.utils.aoa_to_sheet(exportData);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, 'Datos');
      XLSX.writeFile(workbook, 'datos_plan_crecimiento.xlsx');
    } catch (error) {
      console.error('Error durante la exportación:', error);
    }
  });

  // Eventos de la nueva pestaña de carga CSV
  $('#btnPlantillaCSV').on('click', descargarPlantillaCSV);
  $('#btnPreviewCSV').on('click', previsualizarCSV);
  $('#btnGuardarCSV').on('click', guardarCSV);

  UnloadImg()
});