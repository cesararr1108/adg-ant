$(function () {
  $("#txtBusquedaTercero").autocomplete({
    source: function (request, response) {
      $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/Sagrilaft.php",
        dataType: "json",
        data: {
          term: request.term,
          op: 'B_TERCEROS_PROV'
        },
        success: function (data) {
          response(data);
        }
      }).fail(function (error) {
        console.log(error);
      });
    },
    minLength: 3,
    select: function (event, ui) {
      $("#txtTipoDocumento").val(ui.item.nit_tipo);
      $("#txtNumeroDocumento").val(ui.item.nit);
      $("#txtNombres").val(ui.item.nombres);
      $("#txtRegional").val(ui.item.nombre_oficina);
      $("#txtFechaCreacion").val(ui.item.fecha_creacion);
      $("#txtCodigoSAP").val(ui.item.codigo_sap);
      $("#txtOficina").val(ui.item.oficina_ventas);
    }
  });

  $("#btn-limpiar-cliente").click(function () {
    $('.form-cliente').val('');
  });
  $("#btn-consultar-cliente").click(function () {
    tercerosDocs();
  });
  $("#btn-guardar-cliente").click(function () {
    tercerosDocsIns();
  });
  $('#filtro').on('keyup', function () {
    var valor = $(this).val().toLowerCase(); // Convertimos a minúsculas
    $('#tablaDocs tbody tr').filter(function () { // Filtramos las filas de la tabla
      $(this).toggle($(this).text().toLowerCase().indexOf(valor) > -1); // Mostramos u ocultamos según coincidencia
    });
  });

});

const tercerosDocs = async () => {
  const data = {
    link: "../models/Sagrilaft.php",
    op: "B_TERCEROS_DOC",
    tipo: 'P'
  };
  LoadImg('Consultando información...');
  try {
    const resp = await enviarPeticion(data);
    if (resp.length > 0) {
      let table = `<table class="form" width="100%" id="tablaDocs">
						<thead>
							<tr>
								<th>Id</th>
								<th>Nit Tipo</th>
								<th>Nit</th>
								<th>Nombres</th>
								<th>Fecha Creación</th>
								<th>Tipo</th>
								<th>Sociedad</th>
								<th>Oficina</th>
								<th>Nombre Oficina</th>
								<th>Codigo SAP</th>
								<th>Lista Restrictiva</th>
								<th>PEP</th>
								<th>Accionistas</th>
								<th>Carta Sagrilaft</th>
								<th>TTO Datos</th>
								<th>Eliminar</th>
							</tr>
						</thead>
						<tbody>`;
      resp.forEach((d) => {
        table += `<tr>
					    <td>${d.id}</td>
						<td>${d.nit_tipo}</td>
						<td>${d.nit}</td>
						<td>${d.nombres}</td>
						<td>${d.fecha_creacion}</td>
						<td>${d.tipo}</td>
						<td>${d.organizacion_ventas}</td>
						<td>${d.oficina_ventas}</td>
						<td>${d.nombre_oficina}</td>
						<td>${d.codigo_sap}</td>
						<td align="center">
							<button type="button" class="btn btn-info" onclick="verPDF('${d.doc_lista_restrictiva}','Resultado de la consulta de la lista restrictiva - ${d.nombres} ')">
							  <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
							</button>
						</td>
						<td align="center">
							<button type="button" class="btn btn-info" onclick="verPDF('${d.doc_pep}','PEP - ${d.nombres} ')">
							  <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
							</button>
						</td>
						<td align="center">
							<button type="button" class="btn btn-info" onclick="verPDF('${d.doc_accionistas}','Certificado de participación de accionistas - ${d.nombres} ')">
							  <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
							</button>
						</td>
						<td align="center">
							<button type="button" class="btn btn-info" onclick="verPDF('${d.doc_carta_sagrilaft}','Carta SAGRILAFT - ${d.nombres}')">
							  <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
							</button>
						</td>
    					<td align="center">
							<button type="button" class="btn btn-info" onclick="verPDF('${d.doc_tto_datos}','Tratamiento de datos personales, que va en la solicitud de crédito - ${d.nombres}')">
							  <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
							</button>
						</td>
						<td align="center">
							<button type="button" class="btn btn-danger" onclick="docsDel(${d.id},2);">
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
    nuevo_nombre: idInput + '_' + id
  });

}
const tercerosDocsIns = async () => {
  var codigoSAP = $("#txtCodigoSAP").val();
  var oficina = $("#txtOficina").val();
  var file1 = $("#file1").val();
  var file2 = $("#file2").val();
  var file3 = $("#file3").val();
  var file4 = $("#file4").val();
  var file5 = $("#file5").val();

  if (codigoSAP == '') {
    Swal.fire('Oops', 'No ha cargado un cliente', 'error');
    return;
  }
  if (file1 == '') {
    Swal.fire('Oops', 'No ha cargado el resultado de la consulta de la lista restrictiva', 'error');
    return;
  } else {
    let resFile1 = await subirPDF('file1', codigoSAP);
    if (!resFile1.ok) {
      Swal.fire('Oops', 'Hubo un error al cargar el archivo 1, valide e intente nuevamente ', 'error');
      return;
    }

  }
  if (file2 != '') {
    let resFile1 = await subirPDF('file2', codigoSAP);
    if (!resFile1.ok) {
      Swal.fire('Oops', 'Hubo un error al cargar el archivo 2, valide e intente nuevamente ', 'error');
      return;
    }

  }
  if (file3 != ''){
    let resFile1 = await subirPDF('file3', codigoSAP);
    if (!resFile1.ok) {
      Swal.fire('Oops', 'Hubo un error al cargar el archivo 3, valide e intente nuevamente ', 'error');
      return;
    }

  }
  if (file4 == '') {
    Swal.fire('Oops', 'No ha cargado la carta SAGRILAFT', 'error');
    return;
  } else {
    let resFile1 = await subirPDF('file4', codigoSAP);
    if (!resFile1.ok) {
      Swal.fire('Oops', 'Hubo un error al cargar el archivo 4, valide e intente nuevamente ', 'error');
      return;
    }

  }
  if (file5 == '') {
    Swal.fire('Oops', 'No ha cargado el tratamiento de datos personales, que va en la solicitud de crédito', 'error');
    return;
  } else {
    let resFile1 = await subirPDF('file5', codigoSAP);
    if (!resFile1.ok) {
      Swal.fire('Oops', 'Hubo un error al cargar el archivo 5, valide e intente nuevamente ', 'error');
      return;
    }

  }
  const data = {
    link: "../models/Sagrilaft.php",
    op: "I_TERCEROS_DOC",
    codigoSap: codigoSAP,
    oficina: oficina,
    tipo: 'P'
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
