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
  cargarListas();
  gruposArticulos();
  $("#Consultar").click(function () {
    comparaPrecios();
  });
  $("#Exportar").click(function () {
    if ($("#resultados").html() == '') {
      Swal.fire('Oops', 'No hay nada que exportar.', 'error');
    } else {
      fnExcelReport('tableResult');
    }
  })

});

const cargarListas = async () => {
  const data = {
    link: "../models/ComparaPrecios.php",
    op: "consulta_listas",
    org: $("#slcOrganizacion").val()
  };
  try {
    const resp = await enviarPeticion(data);
    let options = `<option value="0">TODAS LAS LISTAS</option>`;
    resp.forEach(function (d) {
      options += `<option value="${d.lista}">${d.lista}</option>`;
    })
    $("#slcLista").html(options);
  } catch (e) {
    console.log(e);
  }
}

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


const comparaPrecios = async () => {
  var grupos = new Array();

  $("#slcGrupo option").each(function () {
    if ($(this).is(":selected")) {
      grupos.push($(this).val());
    }
  });
  var lista = $("#slcLista").val();
  var codigo = $.trim($("#txtCodigoMaterial").val());

  if (grupos.length == 0 && lista == 0 && codigo == '') {
    Swal.fire('Oops', 'Debe seleccionar por lo menos un filtro para continuar.', 'error');
    return;
  }

  const data = {
    link: "../models/ComparaPrecios.php",
    op: "compara_precios",
    org: $("#slcOrganizacion").val(),
    grupos,
    lista,
    codigo
  };
  try {
    LoadImg('Consultando información, por favor espere');
    const resp = await enviarPeticion(data);
    let tablaHtml = '';

    if (resp.data.length > 0) {
      let thead = '';
      let tbody = '';
      resp.key.forEach(function (d) {
        thead += `<th>${d}</th>`;
      });
      thead += `<th>DIFERENCIAS</th>`;
      resp.data.forEach(function (item) {
        tbody += '<tr>';
        resp.key.forEach(function (key) {
          tbody += '<td>' + item[key] + '</td>';
        });
        const dif = compararCampos(item);
        let color = 'style="background-color: coral"';
        if (dif == 'NO') {
          color = 'style="background-color: aquamarine"';
        }
        tbody += '<td ' + color + '>' + dif + '</td>';
        tbody += '</tr>';

      });
      tablaHtml = `<table class="form tabla_r" id="tableResult" border="0" cellpadding="4" cellspacing="0" width="100%">
					<thead>
						<tr>${thead}</tr>                        
					</thead>
					<tbody>
					  ${tbody}
					</tbody>
				   </table>`;

    } else {
      tablaHtml = `<div class="alert alert-danger" role="alert">
					<i class="fa-solid fa-circle-info fa-beat"></i>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
			     </div>`;
    }
    $("#resultados").html(tablaHtml);
    UnloadImg();
  } catch (e) {
    console.log(e);
    UnloadImg();
  }
}

function compararCampos(data) {
  var camposFijos = ["CODIGO", "DESCRIPCION", "GRUPO", "NOMBRE", "LISTA"];
  camposFijos.forEach(function (campo) {
    delete data[campo];
  });
  var valores = Object.values(data);
  var sw = valores.every(function (valor) {
    return parseFloat(valor) === parseFloat(valores[0]);
  });
  return sw ? 'NO' : 'SI';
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
