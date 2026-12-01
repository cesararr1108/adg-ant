const documentoSagrilaft = async () => {
  const data = {
    link: "../models/Sagrilaft.php",
    op: "S_DOC_SAGRILAFT"
  };
  LoadImg('Consultando información...');
  try {
    const resp = await enviarPeticion(data);
    if (resp.length > 0) {
      let table = `<table class="form" width="100%" id="tablaDocs">
						<thead>
							<tr>
								<th>Id</th>
								<th>Tipo</th>
								<th>Descripción</th>
								<th>Notas</th>
								<th>Fecha</th>
								<th>Documento</th>
								<th>Eliminar</th>
							</tr>
						</thead>
						<tbody>`;
      resp.forEach((d) => {
        table += `<tr>
					    <td>${d.id}</td>
						<td>${d.tipo}</td>
						<td>${d.desc_tipo}</td>
						<td>${d.notas}</td>
						<td>${d.fecha_hora}</td>
						<td align="center">
							<button type="button" class="btn btn-info" onclick="verPDF('${d.archivo}','');">
							  <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
							</button>
						</td>
                        <td align="center">
							<button type="button" class="btn btn-danger" onclick="docsDel(${d.id},1);">
							  <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
							</button>
						</td>
					</tr>`
      });
      table += `</tbody></table>`;
      $("#result").html(table);

    } else {
      $("#result").html(`<div class="alert alert-danger" role="alert">
								<i class="fa-solid fa-circle-info fa-beat"></i>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
    }
    UnloadImg();
  } catch (e) {
    console.error(e);
    UnloadImg();
    $("#result").html(`<div class="alert alert-danger" role="alert">
								<i class="fa-solid fa-circle-info fa-beat"></i>  HA OCURRIDO UN ERROR
							  </div>`);
  }
}


const formatoFechaNumerico = () => {
  let now = new Date();
  let year = now.getFullYear();
  let month = ('0' + (now.getMonth() + 1)).slice(-2); // Sumamos 1 porque los meses van de 0 a 11
  let day = ('0' + now.getDate()).slice(-2);
  let hours = ('0' + now.getHours()).slice(-2);
  let minutes = ('0' + now.getMinutes()).slice(-2);
  let seconds = ('0' + now.getSeconds()).slice(-2);
  let numericDateTime = `${year}${month}${day}${hours}${minutes}${seconds}`;
  return numericDateTime;
}

const subirPDF = async (idInput, id) => {
  const inputFile = document.getElementById(idInput);
  let archivo = inputFile.files[0];
  return await subirArchivos(archivo, {
    validateSize: false,
    maxSize: 0,
    validateExt: false,
    typesFile: {
      pdf: []
    },
    ruta: 'sagrilaft'
  }, {
    cambio_nombre: true,
    nuevo_nombre: id
  });
}

const DocsIns = async () => {
  var tipoDoc = $("#slcTipoDoc").val();
  var file1 = $("#file1").val();
  var notas = $("#txtNotas").val();
  let nombreDoc = 'doc_sagrilaft_' + formatoFechaNumerico();

  if (file1 == '') {
    Swal.fire('Oops', 'No ha cargado ningun archivo', 'error');
    return;
  } else {
    let resFile1 = await subirPDF('file1', nombreDoc);
    if (!resFile1.ok) {
      Swal.fire('Oops', 'Hubo un error al cargar el archivo, valide e intente nuevamente ', 'error');
      return;
    }
  }
  const data = {
    link: "../models/Sagrilaft.php",
    op: "I_DOC_SAGRILAFT",
    tipo: tipoDoc,
    archivo: nombreDoc,
    notas: notas
  };
  LoadImg('Guardando información...');
  try {
    const resp = await enviarPeticion(data);
    if (resp.status) {
      Swal.fire('Excelente', resp.msg, 'success');
      $('.form-cliente').val('');
    } else {
      Swal.fire('Error', resp.msg, 'error');
    }
    UnloadImg();
  } catch (e) {
    console.error(e);
    UnloadImg();
    $("#result").html(`<div class="alert alert-danger" role="alert">
								<i class="fa-solid fa-circle-info fa-beat"></i>  HA OCURRIDO UN ERROR
							  </div>`);
  }
}


$(function () {
  $("#btn-guardar").click(() => {
    DocsIns();
    $('.class-limpiar-form').val('');
  });
  $("#btn-limpiar").click(() => {
    $('.class-limpiar-form').val('');
  });
  $("#btn-consultar").click(() => {
    documentoSagrilaft();
  });
  $('#filtro').on('keyup', function () {
    var valor = $(this).val().toLowerCase(); // Convertimos a minúsculas
    $('#tablaDocs tbody tr').filter(function () { // Filtramos las filas de la tabla
      $(this).toggle($(this).text().toLowerCase().indexOf(valor) > -1); // Mostramos u ocultamos según coincidencia
    });
  });
})
