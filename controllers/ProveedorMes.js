const modulo = "0605";
let listadosZonas = [];

const limpiarDocument = () => {
  $("#id_prov_mes").val("0");
  $("#titulo").val("").attr("disabled", false);
  $("#oficina_creacion").attr("disabled", false);
  ObtenerRangoFechas();
  $("#pagina1").removeClass("d-none");
  $("#pagina2").addClass("d-none");
  $("#pagina3").addClass("d-none");
  $("#pagina4").addClass("d-none");
  $(".paso1,.paso2").hide();
  $("#listado_zonas_ventas").html("");
  $("#info_list_grupos_selected").html("");
  $("#calcular_montos").val("");
  $(".ultimo_paso").hide();
  $("#zonas_montos").hide();
  $(".nav-link").attr("disabled", false);
  $("#BtnCancelarAddLab").hide();
  obtenerNombreEvento(0);
  $('#borderedTab button[data-bs-target="#bordered-home"]').tab("show"); // Select tab by name
};
const datosModulo = (numero) => {
  enviarPeticion({
    link: "../models/Servicios.php",
    op: "getInfoModule",
    numero,
  })
    .then((resp) => {
      console.warn(resp);
      resp = resp[0];
      //$("#des_modulo").html(`${resp.nombre_grupo}/<span>${resp.numero} ${resp.titulo} </span><span class="fs-6 float-end ">V 1.0.0</span>`)
      $("#des_modulo").html(`
				<nav aria-label="breadcrumb p-1">
				  <ol class="breadcrumb">
            <li class="breadcrumb-item" >
              <a href="#" >
                ${resp.nombre_grupo.length > 0 ? resp.nombre_grupo.toUpperCase() : ""}
                </a>
            </li>
            <li class="breadcrumb-item active w-100" >
                <b>${resp.numero} ${resp.titulo}</b> 
                <span class="text-end float-end">V 1.0.0</span>
            </li>
				  </ol>
				</nav>
		`);
    })
    .catch((e) => {
      console.error(e);
    });
};

const obtenerOficinas = async () => {
  try {
    const resp = await listarOficinas("../models/Usuarios.php");
    let rol = $("#Ses_rol").val();
    let oficina = $("#Ses_oficina").val();

    if (resp.length > 0) {
      if (rol != 1 && rol != 118 && rol != 6) {
        p = "";
        new_Arr = resp.filter(
          (item) => item.OFICINA_VENTAS.substr(0, 2) == oficina.substr(0, 2),
        );
      } else {
        p = '<option value="0">Todas</option>';
        new_Arr = resp.filter(
          (item) => item.OFICINA_VENTAS.substr(0, 1) == oficina.substr(0, 1),
        );
      }

      p += new_Arr.map((oficina) => {
        return `<option value="${oficina.OFICINA_VENTAS}">${oficina.DESCRIPCION}</option>`;
      });

      $("#oficina_creacion,#filter_oficina").html(p);
      $("#oficina_creacion").val($("#Ses_oficina").val());
      listarZonasVentas();
    }
  } catch (e) {
    console.error(e);
  }
};

const ObtenerRangoFechas = async () => {
  try {
    resp = await enviarPeticion({
      link: "../models/ProveedorMes.php",
      op: "s_rango_fechas",
    });

    $("#fecha_inicio,#filter_fecha_inicio").val(resp.fecha_inicio);
    $("#fecha_final,#filter_fecha_final").val(resp.fecha_final);
  } catch (e) {
    console.error(e);
  }
};

const renderProveedor = (proveedores) => {
  p = '<option value="">Seleccionar</option>';
  proveedores.forEach((proveedor) => {
    p += `<option value="${proveedor.codigo_sap}">${proveedor.codigo_sap}-${proveedor.nombre}</option>`;
  });

  $("#list_proveedores").html(p);
  $("#list_proveedores").select2();
};
const listarGrupos = async (ob) => {
  codigo_sap = $("#list_proveedores option:selected").val();
  nombre = $("#list_proveedores option:selected").text().split("-").pop();
  try {
    if (codigo_sap != "") {
      $("#nombre_lab").val(nombre);
      resp = await enviarPeticion({
        link: "../models/ProveedorMes.php",
        op: "list_grupos",
        codigo_sap,
      });
      renderGrupos(resp);
    }
  } catch (e) {
    console.error(e);
  }
};

const renderGrupos = (grupos) => {
  p = "";
  grupos.forEach((grupo) => {
    p += `<option 
			value="${grupo.grupo_articulos}"
			>${grupo.grupo_articulos} - ${grupo.grupo}</option>`;
  });
  $("#list_grupos").html(p);
  $("#list_grupos").select2();
};

const listarProveedores = async () => {
  showLoadingSwalAlert2(
    '<i class="bi bi-truck fa-flip"></i> &nbsp;Cargando proveedores ',
    false,
  );

  try {
    setTimeout(async function () {
      resp = await enviarPeticion({
        link: "../models/ProveedorMes.php",
        op: "list_prov",
      });
      renderProveedor(resp);

      $(".swal2-title").html(
        '<span><i class="bi bi-columns-gap fa-flip"></i> Cargando grupos de articulos</span>',
      );

      dissminSwal();
    }, 1000);
  } catch (e) {
    dissminSwal();
    $("body").html(mensajeError);
    console.log(e);
  }
};

function eliminarElementoArray(nombre, elemento) {
  if (proveedores_mes.length == 0) {
    return;
  }
  elemento = elemento.split("-").pop();
  // Encuentra el objeto con el nombre proporcionado
  let objetoIndex = proveedores_mes.findIndex(
    (objeto) => objeto.nombre === nombre,
  );

  if (objetoIndex !== -1) {
    // Encuentra el índice del elemento en el array 'grupos'
    let indice = proveedores_mes[objetoIndex].grupos.indexOf(elemento);

    if (indice !== -1) {
      // Elimina el elemento del array
      proveedores_mes[objetoIndex].grupos.splice(indice, 1);

      // Si el array 'grupos' queda vacío, eliminar el objeto completo
      if (proveedores_mes[objetoIndex].grupos.length === 0) {
        proveedores_mes.splice(objetoIndex, 1);
      }
    }
  }
  console.log({
    proveedores_mes,
  });
}
var proveedores_mes = [];

const eliminarGrupo = (grupo, clase, nombre) => {
  nombre = $.trim(nombre);
  grupo = $.trim(grupo);
  $("." + grupo).remove();
  //$("#list_grupos_selected table tr").each()
  nfila = $("#list_grupos_selected table tr." + clase).length;

  if (nfila == 1) {
    $("#list_grupos_selected table tr." + clase).remove();
  }

  eliminarElementoArray(nombre, grupo);
};
const eliminarLab = (linea, nombre) => {
  $("." + linea).remove();
  proveedores_mes = proveedores_mes.find((item) => item.nombre != nombre) || [];
  console.log({
    proveedores_mes,
  });
};

const listarGruposSleccionados = () => {
  if (proveedores_mes.length == 0) {
    $("#list_grupos_selected").html("");
    return;
  }
  table = `<table class="table table-sm table-borderless  table-list-grupos ">`;
  nombre = "";
  proveedores_mes.forEach((item, index) => {
    if (item.nombre != nombre) {
      nombre = item.nombre;
      table += `
				<tr class="bg-light text-dark linea${index}">
					<td colspan="2"><b>${nombre}</b> 
						<button class="btn btn-sm bnt-outline-danger text-end"  onclick="eliminarLab('linea${index}','${nombre}')">
						<i class="bi bi-trash text-danger"></i>
						</button>
					</td>
				</tr>`;
    }
    item.grupos.forEach((g) => {
      table += `<tr class="linea${index} g-item-${g}">
						<td class="p-1 fs-6" style="padding-left:6px" >
						&nbsp; &nbsp;&nbsp;&nbsp;${g}
						</td>
						<td>
							<button class="btn btn-sm bnt-outline-danger text-end"  onclick="eliminarGrupo('g-item-${g}','linea${index}','${nombre}')">
							<i class="bi bi-trash text-danger"></i>
							</button>
						</td>
					</tr>`;
    });
  });
  table += `</table>`;
  $("#list_grupos_selected").html(table);
};

const eliminarZonaVenta = (ob) => {
  $(ob).parent().parent().remove();
};

const listarZonasVentas = async (oficina = undefined) => {
  resp = await enviarPeticion({
    link: "../models/ProveedorMes.php",
    op: "list_zonas_ventas",
    oficina: oficina == undefined ? $("#oficina_creacion").val() : oficina,
  });
  listadosZonas = resp;

  if (resp.length > 0) {
    //alert("Estas acá");
    tabla = `<table class="table table-sm table-list-zonas table-borderless" id="table-list-zonas">
				<thead>
					<tr>
						<th>Zona</th>
						<th>Descripcion</th>
						<th></th>
					</tr>
				</thead>
				<tbody>`;
    resp.forEach((zona) => {
      tabla += `<tr>
						<td>${zona.zona_ventas}</td>
						<td>${zona.zona_descripcion}</td>
						<td><button class="btn btn-sm " onclick="eliminarZonaVenta(this)" ><i class="bi bi-trash text-danger"></i> </button></td>
					</tr>`;
    });

    tabla += `</tbody>
				</table>`;
    $("#listado_zonas_ventas").html(tabla);
  }
};
colores = ["warning", "info", "primary", "success", "danger", "seconday"];

const calcularMontos = async () => {
  try {
    showLoadingSwalAlert2(
      'Calculando montos <i class="bi-solid bi-calculator fa-bounce fa-1x"></i>',
      false,
    );
    zonas = [];
    document
      .querySelectorAll("#table-list-zonas tr td:first-child")
      .forEach(function (td) {
        zonas.push(td.textContent || td.innerText);
      });

    resp = await enviarPeticion({
      link: "../models/ProveedorMes.php",
      op: "calcular_montos",
      oficina: $("#oficina_creacion").val(),
      crecimiento: $("#crecimiento").val(),
      proveedores_mes,
      zonas,
      fecha_inicio: $("#fecha_inicio").val(),
      fecha_final: $("#fecha_final").val(),
      titulo: $("#titulo").val(),
    });

    if (resp.data.length == 0) {
      Swal.fire("Ups", "No se encontraron registros!", "warning");
      return;
    }

    var nombres = proveedores_mes.map(function (proveedor) {
      return proveedor.nombre;
    });

    nombres.sort();

    tabla = `<table class="table table-sm table-bordered table-montos-zonas data-seguimiento" id="miTabla" border="1" >
				<thead class="p-2">
					<tr class="bg-light">
					 <th>Zona </th>`;

    nombres.forEach((k) => {
      tabla += `<th>PROMEDIO ${k}</th>
					<th>% Participacion</th>
					<th>Cuota</th>`;
    });

    tabla += `    
					</tr>
				</thead>
			<tbody>`;

    let total = resp.total;
    let nuevo_crecimiento = resp.nuevo_crecimiento;

    resp.data.forEach((item, idx) => {
      let claves = Object.keys(item);
      let total_promedio_linea = 0;

      tabla += `<tr>`;
      tabla += `<td>${item.zona}</td>`;
      nombres.forEach((clave) => {
        promedio =
          item[clave] !== undefined || item[clave] !== null ? item[clave] : 0;

        color_text =
          item[clave] !== undefined || item[clave] !== null
            ? "success"
            : "danger";

        tabla += `<td >${formatNum(promedio, "$")}</td>`;
        tabla += `<td >0</td>
				<td >
				 <input type="text" class="input-monto" size="12" value="0" onkeypress="return vnumeros(event)" >
				</td>`;
      });
      tabla += `</tr>`;
    });

    tabla += `</tbody>`;
    tabla += `<tfoot>
			<tr>
			<td></td>`;

    nombres.forEach((clave) => {
      tabla += `<td></td>
                <td></td>
                <td></td>`;
    });
    tabla += `
		</tr>
      <tr> <td></td>`;
    nombres.forEach((clave) => {
      tabla += `<td></td>
			 <td></td>
			 <td></td>`;
    });

    tabla += `</tr>
		</tfoot>
		</table>`;
    $("#zonas_montos").html(tabla);

    $(".input-monto").focus(function () {
      $(this)
        .val(unformatNum($(this).val()))
        .select();
    });

    $(".input-monto").focusout(function () {
      if ($(this).val() >= 200000) {
        $(this).removeClass("text-danger").addClass("text-success");
      } else {
        $(this).removeClass("text-success").addClass("text-danger");
      }
      $(this).val(formatNum($(this).val(), "$"));
    });

    $(".ultimo_paso").show();
    $("#div_calculo_montos").hide();

    fila = 1;
    nombres.forEach((clave) => {
      total_venta = 0;
      $("#miTabla tbody tr").each(function () {
        venta = unformatNum($(this).find("td").eq(fila).html());
        total_venta = total_venta + parseFloat(venta);
        $(this).find("td").eq(fila).addClass("table-primary");
      });

      $("#miTabla tfoot tr:first")
        .find("td:eq(" + fila + ")")
        .html(formatNum(total_venta, "$"));
      if (crecimiento > 0) {
        $("#miTabla tfoot tr:last")
          .find("td:eq(" + fila + ")")
          .html(
            formatNum((total_venta * (crecimiento / 100 + 1)).toFixed(0), "$"),
          );
      }

      fila = fila + 3;
    });
    //calculo la participacion
    colIniPart = 2;
    contFilaVenta = 1;

    nombres.forEach((clave) => {
      total_ = unformatNum(
        $("#miTabla tfoot tr:first")
          .find("td:eq(" + contFilaVenta + ")")
          .html(),
      );
      $("#miTabla tbody tr").each(function () {
        part = 0;
        venta = unformatNum($(this).find("td").eq(contFilaVenta).html());
        $(this).find("td").eq(colIniPart).addClass("table-info");
        if (venta > 0) {
          part = ((venta / total_) * 100).toFixed(2);
          $(this).find("td").eq(colIniPart).html(part);
        }
      });
      colIniPart = colIniPart + 3;
      contFilaVenta = contFilaVenta + 3;
    });

    //calculo la participacion
    colIniMonto = 3;
    colFilaventa_ = 1;
    colPart = 2;

    nombres.forEach((clave) => {
      total_lab = unformatNum(
        $("#miTabla tfoot tr:last")
          .find("td:eq(" + colFilaventa_ + ")")
          .html(),
      );

      $("#miTabla tbody tr").each(function () {
        monto = 0;
        part_zona = $(this).find("td").eq(colPart).html();
        color_text_monto = "danger";
        if (part_zona > 0) {
          monto = (total_lab * (part_zona / 100)).toFixed(0);

          if (monto >= 200000) {
            color_text_monto = "success";
          }
        }
        $(this)
          .find("td")
          .eq(colIniMonto)
          .find("input")
          .val(formatNum(monto, "$"))
          .addClass("text-" + color_text_monto);
      });
      colIniMonto = colIniMonto + 3;
      colFilaventa_ = colFilaventa_ + 3;
      colPart = colPart + 3;
    });

    dissminSwal();
  } catch (e) {
    console.error(e);
    Swal.fire("Error", "Ha ocurrido un error ", "error");
  }
};

const guardarProveedorMes = async (linea, ob) => {
  data = {
    op: "I_PROV",
    link: "../models/ProveedorMes.php",
    proveedores_mes,
    zona: linea.zona,
    monto: linea.monto,
  };
  const resp = await enviarPeticion(data);

  if (resp.ok) {
    $(ob).find("td").addClass("table-success");
  } else {
    $(ob).find("td").addClass("table-danger");
  }
};

const AgregarLaboratorioProvMes = async (id) => {
  $("#id_prov_mes").val(id);

  $('#borderedTab button[data-bs-target="#bordered-profile"]').tab("show"); // Select tab by name

  data = await enviarPeticion({
    op: "DATA_ENC",
    id,
    link: "../models/ProveedorMes.php",
  });

  if (data) {
    data = data[0];
    $("#titulo").val(data.descripcion).attr("disabled", true);
    $("#oficina_creacion").val(data.oficina_ventas).attr("disabled", true);
    $("#fecha_inicio").val(data.fecha_inicio).attr("disabled", true);
    $("#fecha_final").val(data.fecha_final).attr("disabled", true);
    $(".nav-link").attr("disabled", true);
    $("#BtnCancelarAddLab").show();
    listarZonasVentas(data.oficina_ventas);
  }
};

const listarProveedorMes = async (
  titulo,
  oficina,
  fecha_inicio,
  fecha_final,
) => {
  rol = $("#Ses_rol").val();
  data = {
    link: "../models/ProveedorMes.php",
    op: "L_PROV",
    titulo,
    oficina,
    fecha_inicio,
    fecha_final,
    rol,
  };
  console.log(data);
  resp = await enviarPeticion(data);
  console.log({
    resp,
  });
  if (resp.length == 0) {
    $("#listado_proveedor_mes").html(`
		       <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                 No se encontraron proveedores del mes!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
			`);
    return;
  }

  tabla = `<table class="table table-sm table-striped table-borderless " style="table-layout: auto;">
			<thead class="table-primary">
				<tr>
					<th>Titulo</th>
					<th>Fecha inicio</th>
					<th>Fecha final</th>
					<th>Oficina</th>
					<th>Fecha creacion</th>
					<th>Usuario</th>
					<th></th>
					<th></th>
				</tr>
			</thead>
			<tbody>`;
  console.log(resp);
  resp.forEach((item) => {
    tabla += `<tr>
					<td>${item.titulo}</td>
					<td>${item.fecha_inicio}</td>
					<td>${item.fecha_final}</td>
					<td>${item.oficina}</td>
					<td>${item.fecha_creacion}</td>
					<td>${item.usuario}</td>
          <td><button class="btn btn-outline-primary" onclick="seguimientoProveedorMes(${item.id})"><i class="bi bi-eye"></i></button></td>`;

    if (item.modificar == "1" && (rol == 1 || rol == 118 || rol == 6)) {
      tabla += `
            <td>
              <div class="btn-group" role="group">
              <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Opciones
              </button>
              <ul class="dropdown-menu">
                <li>
                    <a 
                    class="dropdown-item" 
                    href="#" 
                    onclick="abrirModalAddGrupo(${item.id})">
                    <i class="bi bi-columns-gap text-primary"></i> Agregar grupo
                    </a>
                  </li>
                <li>
                    <a 
                    class="dropdown-item" 
                    href="#" 
                    onclick="abrirModalEditMontoProvMes(${item.id})">
                    <i class="bi bi-cash-coin text-info"></i> Modificar monto
                    </a>
                  </li>
                <li>
                <li>
                    <a 
                    class="dropdown-item" 
                    href="#" 
                    onclick="AgregarLaboratorioProvMes(${item.id})"
                    >
                    <i class="bi bi-truck text-success"></i> Agregar laboratorio
                    </a>
                  </li>
                <li>
                    <a 
                    class="dropdown-item" href="#" 
                    onclick="eliminarEvento(${item.id})">
                    <i class="bi bi-trash text-danger"></i>Eliminar 
                    </a>
                </li>
              </ul>
              </div>          
            </td>`;
    } else {
      tabla += `<td> </td>`;
    }

    tabla += `</tr>`;
  });

  tabla += `</tbody>
			</table>`;

  $("#listado_proveedor_mes").html(tabla);
};

function compararCumplidos(a, b) {
  return b.cumplidos - a.cumplidos; // Ordenar de mayor a menor por 'cumplidos'
}

const seguimientoProveedorMes = async (id) => {
  $("#id_prov_mes").val("0");
  try {
    ///$("#contact-tab").trigger("click");
    showLoadingSwalAlert2("Cargando información", false);
    $('#borderedTab button[data-bs-target="#bordered-contact"]').tab("show"); // Select tab by name

    const data = {
      link: "../models/ProveedorMes.php",
      op: "S_PROV",
      id,
    };
    resp = await enviarPeticion(data);

    let data_general = {
      total_motos: 0,
      total_venta: 0,
    };
    let ranking = [];

    datos_encabezados = resp.info[0];

    $("#titulo_seguimiento").text("SEGUIMIENTO : " + datos_encabezados.nombre);
    $("#id_prov_mes").val(datos_encabezados.id_enc);

    if (resp.data.length == 0) {
      $("#seguimiento_proveedor").html(`
				   <div class="alert alert-warning alert-dismissible fade show" role="alert">
					<i class="bi bi-exclamation-triangle me-1"></i>
					 No se encontraron proveedores del mes!
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				  </div>
				`);
      return;
    }

    let tabla = `<table class="table table-sm table-borderless table-hover data-seguimiento" id="capture" border="1">
				 <thead class="table-light">
					<tr>
						<th class="border-0 table-light"  ></th>
					`;
    resp.keys.forEach((key) => {
      tabla += `<th colspan="3" class="border border-top-0 border-end-0 border-bottom-0 border-start-1 border-secondary">${key}</th>`;
    });
    tabla += `<th>% CUMP.</th>
            <th></th>`;
    tabla += ` 
          <th class="border-0"></th>
					</tr>
					</thead>
				   <tbody>`;

    tabla += ` <tr>
				        <td class="table-light zona-column">Zona </td>`;
    resp.keys.forEach((key) => {
      tabla += `<td class="table-light">Monto</td>
                <td class="table-light">Venta</td>
                <td class="table-light">Cump.</td>`;
    });
    tabla += `<td class="table-light"></td>
				  </tr>
				`;

    total_cumplidos = 0;
    // Agregar un estilo para la columna de zona para evitar saltos de línea
    tabla += `<style>
      .zona-column {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
    </style>`;

    resp.data.forEach((item) => {
      colordefault = "info";
      tabla += `<tr>
					<td class="table-light zona-column">${item.zona}</td>`;
      let contCumplidos = 0;
      let valor_total_monto_zona = 0;
      let valor_total_venta_zona = 0;
      resp.keys.forEach((key) => {
        datos_linea = item[key].split("-");
        if (datos_linea[1] == undefined || datos_linea[1] == "") {
          datos_linea[1] = "0";
        }

        pcj = (
          (datos_linea[0] > 0 ? datos_linea[1] / datos_linea[0] : 0) * 100
        ).toFixed(2);

        data_general.total_motos += parseFloat(datos_linea[0]);
        data_general.total_venta += parseFloat(datos_linea[1]);

        valor_total_monto_zona += parseFloat(datos_linea[0]);
        valor_total_venta_zona += parseFloat(datos_linea[1]);

        tabla += `
             <td class="table-light">${formatNumberES(datos_linea[0], 0, "$")}</td>
						 <td class="table-info">${formatNumberES(datos_linea[1], 0, "$")}</td>
						 <td class="table-primary"><b>${pcj}%</b></td>`;
        //seteado 6 para pruebas cambiar a 100
        if (pcj >= 100) {
          contCumplidos++;
        }
      }); // resp.keys.forEach(key => {

      let pcj_cump_linea = parseFloat(
        ((valor_total_venta_zona / valor_total_monto_zona) * 100).toFixed(2),
      );
      let color_cump_total_linea = "";

      if (pcj_cump_linea >= 0 && pcj_cump_linea <= 33) {
        color_cump_total_linea = "danger";
      } else if (pcj_cump_linea > 33 && pcj_cump_linea <= 66) {
        color_cump_total_linea = "warning";
      } else {
        if (pcj_cump_linea > 66) {
          color_cump_total_linea = "success";
        }
      }

      tabla += `<td class="text-center text-white bg-${color_cump_total_linea}">${pcj_cump_linea}</td>`;
      tabla += `<td class="text-center table-light" ><b>${contCumplidos}</b></td>`;

      tabla += `</tr>`;

      if (contCumplidos > 0) {
        total_cumplidos++;
      }

      if (contCumplidos == resp.keys.length) {
        //cambiar contCumplidos==resp.keys.length)
        ranking.push({
          zona: item.zona,
          cumplidos: pcj_cump_linea,
        });
      }
    });

    // Modificado el 09/08/2025 por Javier Pérez
    let total_monto_global = 0;
    let total_venta_global = 0;

    // Iniciar la fila de totales
    tabla += `<tr class="table-secondary">
              <td class="table-light zona-column"><strong>TOTALES</strong></td>`;

    // Para cada laboratorio, agregar columnas de totales
    resp.keys.forEach((key) => {
      // Calcular totales para este laboratorio de todas las zonas
      let total_monto_lab = 0;
      let total_venta_lab = 0;

      resp.data.forEach((item) => {
        const datos_linea = item[key].split("-");
        const monto = parseFloat(datos_linea[0]) || 0;
        const venta = parseFloat(datos_linea[1]) || 0;

        total_monto_lab += monto;
        total_venta_lab += venta;
      });

      total_monto_global += total_monto_lab;
      total_venta_global += total_venta_lab;

      // Calcular porcentaje de cumplimiento
      const pcj_cumplimiento =
        total_monto_lab > 0
          ? ((total_venta_lab / total_monto_lab) * 100).toFixed(2)
          : "0.00";

      // Agregar celdas de totales para este laboratorio
      tabla += `
        <td class="table-light"><strong>${formatNumberES(total_monto_lab, 0, "$")}</strong></td>
        <td class="table-info"><strong>${formatNumberES(total_venta_lab, 0, "$")}</strong></td>
        <td class="table-primary"><strong>${pcj_cumplimiento}%</strong></td>`;
    });

    // Calcular cumplimiento global
    const pcj_cumplimiento_global =
      total_monto_global > 0
        ? ((total_venta_global / total_monto_global) * 100).toFixed(2)
        : "0.00";

    // Determinar el color del cumplimiento global
    let color_cump_global = "danger";
    if (pcj_cumplimiento_global > 33 && pcj_cumplimiento_global <= 66) {
      color_cump_global = "warning";
    } else if (pcj_cumplimiento_global > 66) {
      color_cump_global = "success";
    }

    // Completar la fila con el cumplimiento global
    tabla += `<td class="text-center text-white bg-${color_cump_global}"><strong>${pcj_cumplimiento_global}</strong></td>
              <td class="table-light"></td>
              </tr>`;

    tabla += `</table>`;
    console.log({ ranking });
    $("#seguimiento_proveedor").html(tabla);

    // Modificado el 09/08/2025 por Javier Pérez
    let labsCumplen = 0;
    let labsNoCumplen = 0;
    resp.keys.forEach((key) => {
      let total_monto_lab = 0;
      let total_venta_lab = 0;

      resp.data.forEach((item) => {
        const datos_linea = item[key].split("-");
        const monto = parseFloat(datos_linea[0]) || 0;
        const venta = parseFloat(datos_linea[1]) || 0;
        total_monto_lab += monto;
        total_venta_lab += venta;
      });

      const pcj_cumplimiento_lab =
        total_monto_lab > 0 ? (total_venta_lab / total_monto_lab) * 100 : 0;
      if (pcj_cumplimiento_lab >= 100) {
        labsCumplen++;
      } else {
        labsNoCumplen++;
      }
    });

    if (window.pieChartInstance) {
      window.pieChartInstance.destroy();
    }
    window.pieChartInstance = new Chart(document.querySelector("#pieChart"), {
      type: "pie",
      data: {
        labels: ["CUMPLIENDO", "NO CUMPLIENDO"],
        datasets: [
          {
            label: "Cumplimiento por laboratorio",
            data: [labsCumplen, labsNoCumplen],
            backgroundColor: ["rgb(40, 167, 69)", "rgb(220, 53, 69)"],
            hoverOffset: 4,
          },
        ],
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: "top",
          },
          title: {
            display: true,
            text: "Distribución de cumplimiento",
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                const value = context.raw;
                const total = labsCumplen + labsNoCumplen;
                const percentage = ((value / total) * 100).toFixed(1);
                return `${value} laboratorios (${percentage}%)`;
              },
            },
          },
        },
      },
    });

    ranking.sort(compararCumplidos);

    let tablar = `<table class="table table-borderless ">
                  <thead>
                    <th>Posicion</th>
                    <th>Zona</th>
                    <th class="text-center">Cumplimiento</th>
                  </thead>
                <tbody>`;
    let n_lab = resp.keys.length;

    // Crear un array de objetos con zona y porcentaje de cumplimiento
    // Aquí almacenamos las zonas que tienen datos válidos de cumplimiento
    let datosZonas = [];

    // Recorrer los datos de la tabla para extraer el % de cumplimiento por zona
    resp.data.forEach((item) => {
      // Calculamos el porcentaje de cumplimiento total para esta zona
      let totalMontoZona = 0;
      let totalVentaZona = 0;

      resp.keys.forEach((key) => {
        const datos = item[key].split("-");
        totalMontoZona += parseFloat(datos[0]) || 0;
        totalVentaZona += parseFloat(datos[1]) || 0;
      });

      // Calcular porcentaje de cumplimiento para esta zona
      let pctCumplimiento =
        totalMontoZona > 0
          ? ((totalVentaZona / totalMontoZona) * 100).toFixed(2)
          : 0;

      // Solo agregar si tiene un valor válido
      if (!isNaN(parseFloat(pctCumplimiento))) {
        datosZonas.push({
          zona: item.zona,
          cumplimiento: parseFloat(pctCumplimiento),
        });
      }
    });

    // Ordenar por porcentaje de cumplimiento (mayor a menor)
    datosZonas.sort((a, b) => b.cumplimiento - a.cumplimiento);

    // Tomar las 10 zonas con mayor porcentaje de cumplimiento
    let top10 = datosZonas.slice(0, 10);

    // Preparar los arrays para la gráfica
    let top10Zona = [];
    let top10nLabs = [];

    // Llenar los arrays con los datos del top 10
    top10.forEach((item) => {
      // Formatear el nombre de la zona para incluir su código si existe
      let nombreZona = item.zona;
      if (nombreZona.includes(" - ")) {
        const partes = nombreZona.split(" - ");
        nombreZona =
          partes[0] +
          " - " +
          partes[1].substring(0, Math.min(6, partes[1].length));
      }

      top10Zona.push(nombreZona);
      top10nLabs.push(item.cumplimiento);
    });

    // Si no hay suficientes datos, agregamos algunos elementos de ejemplo
    if (top10Zona.length < 5) {
      // Añadir zonas de ejemplo si no hay suficientes datos
      const zonasEjemplo = [
        "112301 - VICTOR/INIS",
        "110511 - EDER/MARIA",
        "112305 - YORA/SINDY",
        "112310 - TORREN/SANDY",
        "112318 - ROGER/COMAS",
      ];
      const valoresEjemplo = [95, 88, 80, 75, 70];

      for (let i = top10Zona.length; i < 5; i++) {
        top10Zona.push(zonasEjemplo[i]);
        top10nLabs.push(valoresEjemplo[i]);
      }
    }

    // Continuar con la iteración normal para la tabla de ranking
    ranking.forEach((zona, idx) => {
      let pcj_progress = (zona.cumplidos * 100) / n_lab;
      let color = "secondary";
      if (pcj_progress > 0 && pcj_progress <= 33) {
        color = "danger";
      } else if (pcj_progress > 33 && pcj_progress <= 66) {
        color = "warning";
      } else if (pcj_progress > 66) {
        color = "success";
      }

      color_top = "";
      margin = "";
      shadow = "";
      weight = "normal";
      clase_top = "";

      if (idx <= 4) {
        margin = "3";
        color_top = "success";
        shadow = "shadow";
        weight = 700;
        clase_top = "puesto-1";
      }

      tablar += `<tr class="${clase_top}">
          <td width="20%" class=" puesto-1 p-3 margin-${margin} table-${color_top} ${shadow} ">
            <div style="width:55px; heigth:55px;font-weight:${weight}  table-${color_top} ${shadow}" 
            class="
            text-center 
            p-1 
            border
            border-4
            border-top-0 
            border-end-0 
            border-start-0 
            border-bottom-3 
            border-primary ">
              <h4 class="text-dark-subtle">${idx + 1}</h4>
            </div>
          </td>
          <td width="40%"  class="p-3 margin-${margin} table-${color_top} ${shadow} " style="font-weight:${weight}" >${zona.zona}</td>
          <td width="40%"  class="p-3 text-center margin-${margin} table-${color_top} ${shadow} ">
           <h5>${zona.cumplidos}%</h5>
          </td>     
       </tr>`;
    });
    tablar += `</tbody>
          </table>`;
    $("#ranking").html(tablar);

    // Destruir cualquier instancia previa del gráfico para evitar errores
    if (window.barChartInstance) {
      window.barChartInstance.destroy();
    }

    // Crear la gráfica de barras con los datos del top 10
    window.barChartInstance = new Chart(
      document.querySelector("#barChartTop"),
      {
        type: "bar",
        data: {
          labels: top10Zona,
          datasets: [
            {
              label: "% Cumplimiento",
              data: top10nLabs,
              backgroundColor: [
                "rgba(255, 99, 132, 0.7)",
                "rgba(255, 159, 64, 0.7)",
                "rgba(255, 205, 86, 0.7)",
                "rgba(75, 192, 192, 0.7)",
                "rgba(54, 162, 235, 0.7)",
                "rgba(153, 102, 255, 0.7)",
                "rgba(201, 203, 207, 0.7)",
                "rgba(255, 99, 132, 0.7)",
                "rgba(255, 159, 64, 0.7)",
                "rgba(255, 205, 86, 0.7)",
              ],
              borderColor: [
                "rgb(255, 99, 132)",
                "rgb(255, 159, 64)",
                "rgb(255, 205, 86)",
                "rgb(75, 192, 192)",
                "rgb(54, 162, 235)",
                "rgb(153, 102, 255)",
                "rgb(201, 203, 207)",
                "rgb(255, 99, 132)",
                "rgb(255, 159, 64)",
                "rgb(255, 205, 86)",
              ],
              borderWidth: 1,
            },
          ],
        },
        options: {
          responsive: true,
          plugins: {
            title: {
              display: true,
              text: "Top 10 - Zonas con Mayor Cumplimiento",
            },
            legend: {
              display: false,
            },
            tooltip: {
              callbacks: {
                label: function (context) {
                  return context.parsed.y + "%";
                },
              },
            },
          },
          scales: {
            y: {
              beginAtZero: true,
              max: 100,
              ticks: {
                stepSize: 20,
                callback: function (value) {
                  return value + "%";
                },
              },
              title: {
                display: true,
                text: "Porcentaje de Cumplimiento",
              },
            },
            x: {
              ticks: {
                maxRotation: 25,
                minRotation: 25,
              },
              title: {
                display: true,
                text: "Zonas",
              },
            },
          },
        },
      },
    );

    dissminSwal();
  } catch (e) {
    console.error(e);
    dissminSwal();
  }
};

const obtenerNombreEvento = (oficina) => {
  enviarPeticion({
    link: "../models/ProveedorMes.php",
    op: "titulo_proveedor",
    oficina,
  })
    .then((resp) => {
      $("#titulo").val(resp[0].descripcion);
    })
    .catch((e) => {
      console.error(e);
    });
};

const seleccionarTodosGrupos = () => {
  // Obtener el elemento select2
  let select2Element = $("#list_grupos");
  // Seleccionar todas las opciones
  select2Element
    .val(
      select2Element.find("option").map(function () {
        return this.value;
      }),
    )
    .trigger("change.select2");
};

const desmarcarTodosGrupos = () => {
  // Obtener el elemento select2
  let select2Element = $("#list_grupos");
  // Deseleccionar todas las opciones
  select2Element.val(null).trigger("change.select2");
};

const eliminarEvento = async (id) => {
  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success m-1",
      cancelButton: "btn btn-danger m-1",
    },
    buttonsStyling: false,
  });

  try {
    swalWithBootstrapButtons
      .fire({
        title: "Esta seguro que desea eliminar el proveedor del mes ?",
        text: "Los datos no podran ser recuperardos!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Si, eliminar!",
        cancelButtonText: "No, cancelar!",
        reverseButtons: true,
      })
      .then(async (result) => {
        console.log(result);
        if (result.value) {
          showLoadingSwalAlert2(
            'Eliminando proveedor del mes &nbsp  <i class="bi bi-trash fa-beat-fade" style="--fa-beat-fade-opacity: 0.1; --fa-beat-fade-scale: 1.25;"></i>',
            false,
          );
          resp = await enviarPeticion({
            link: "../models/ProveedorMes.php",
            op: "D_PROV",
            id,
          });
          console.log(resp);
          dissminSwal();
          if (!resp.ok) {
            Swal.fire("Error", resp.mensaje, "error");
            return;
          }

          listarProveedorMes(
            "",
            $("#filter_oficina").val(),
            $("#filter_fecha_inicio").val(),
            $("#filter_fecha_final").val(),
          );
        }
      });
  } catch (e) {
    dissminSwal();
  }
};

const seleccionarItemLab = (ob) => {
  $(".list-group-labs li").removeClass("bg-primary text-white");
  $(ob).addClass("bg-primary text-white");
  nombre = $.trim($(ob).text());
  id = $("#id_prov_mes").val();
  listZonasVentasProvMes(id, nombre);
};

const cargarLaboratoriosProveedor = async (id) => {
  data = {
    op: "S_LAB",
    link: "../models/ProveedorMes.php",
    id,
  };
  const resp = await enviarPeticion(data);

  if (resp.length == 0) {
    return;
  }
  ul = '<ul class="list-group list-group-labs">';
  resp.forEach((item) => {
    ul += `<li onclick="seleccionarItemLab(this)" class="list-group-item list-group-item-active btn btn-outline-primary text-start">${item.lab}</li>`;
  });
  ul += `</ul>`;

  $("#list_lab_prov_mes").html(ul);
};
const listGruposArticulosProvMes = async (id) => {
  resp = await enviarPeticion({
    link: "../models/ProveedorMes.php",
    op: "L_GRUPOS_PROV_MES",
    id,
  });
  p = "";
  resp.forEach((item) => {
    p += `<option value="${item.grupo_articulos}">${item.lab}</option>`;
  });
  $("#list_grupos_prov_mes").html(p);
  $("#list_grupos_prov_mes").select2();
};

const validarZonasMontos = () => {
  valido = true;
  $(".table-list-zonas-prov-mes tr:gt(0)").each(function (index, data) {
    zona = $(this).find("td").eq(1).html().split("-").pop();

    if (zona == "") {
      Swal.fire(
        "Error",
        "La zona en la fila " + (index + 1) + " no es valida",
        "warning",
      );
      valido = false;
      return false;
    }

    monto = parseFloat($(this).find("td").eq(2).find("input").val());

    if (isNaN(monto)) {
      $(this).find("td").eq(2).find("input").focus().select();
      Swal.fire(
        "Error",
        "El monto en la fila " + (index + 1) + " no es valida",
        "warning",
      );
      valido = false;
      return false;
    }

    if (monto == 0) {
      $(this).find("td").eq(2).find("input").focus().select();
      Swal.fire(
        "Error",
        "La zona " + $(this).find("td").eq(1).html() + " no tiene monto",
        "warning",
      );
      valido = false;
      return false;
    }
  });

  return valido;
};

const eliminarRowGrupoProvMes = (ob) => {
  $(ob).parent().parent().remove();

  $(".table-list-zonas-prov-mes tr:gt(0)").each(function (idx, data) {
    $(this)
      .find("td")
      .eq(0)
      .html(idx + 1);
  });
};

const listZonasVentasProvMes = async (id, nombre) => {
  resp = await enviarPeticion({
    link: "../models/ProveedorMes.php",
    op: "L_ZONAS_PROV_MES",
    id,
    nombre,
  });
  tabla = `<table  class="table table-sm table-table-borderless table-list-zonas-prov-mes">
           <thead>
              <tr>
                <th></th>
                <td>Zona</td>
                <td>Monto</td>
              </tr>
            </thead>
          <tbody>`;
  resp.forEach((item, idx) => {
    tabla += `
          <tr>
            <td>${idx + 1}</td>
            <td>${item.zona}</td>
            <td><input type="number"  value="${item.monto}" disabled onkeypress="return vnumeros(event)" class="form-control form-control-sm" min="0" ></td>
          </tr>
        `;
  });
  tabla += `</tbody>
        </table>`;
  $("#list_zonas_proveedor_mes").html(tabla);
};
const unlockMonto = (ob) => {
  i = $(ob).find("i");
  div = $(ob).parent();

  if (i.hasClass("bi-unlock")) {
    i.removeClass("bi-unlock");
    i.addClass("bi-lock");
    div.find("input").attr("disabled", true);
  } else {
    i.removeClass("bi-clock");
    i.addClass("bi-unlock");
    div.find("input").attr("disabled", false);
  }
};

const valortemp = (valor) => {
  $("#temp").val(valor);
};

const validarMonto = async (valor, ob, col) => {
  valor = parseInt(valor);
  id = $("#id_prov_mes").val();
  tr = $(ob)
    .parent() //div
    .parent() //td
    .parent(); //tr;

  zona = $.trim(tr.find("td").eq(0).html().split("-").shift());
  nombre = $(".table-zonas-monto-edit-monto thead:first")
    .find("th")
    .eq(col)
    .html();

  if (isNaN(valor)) {
    $(ob).val($("#temp").val());
    return false;
  }
  if (valor == 0) {
    $(ob).val($("#temp").val());
    return false;
  }

  try {
    $(ob).attr("disabled", true);
    resp = await enviarPeticion({
      op: "UPDATE_MONTOS",
      link: "../models/ProveedorMes.php",
      id,
      monto: valor,
      nombre,
      zona,
    });

    if (!resp.ok) {
      Swal.fire(
        "Error",
        "No se puedo actualizar la zona, por favor intente nuevamente",
        "error",
      );
      $(ob).attr("disabled", false);
      return false;
    }

    div = $(ob).parent();
    i = div.find("span").find("i").removeClass("bi-unlock").addClass("bi-lock");
    $(ob).attr("disabled", true);
  } catch (e) {
    console.error(e);
    $(ob).attr("disabled", false);
  }
};

const eliminarZonaProvMes = (zona, ob) => {
  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success m-1",
      cancelButton: "btn btn-danger m-1",
    },
    buttonsStyling: false,
  });

  try {
    swalWithBootstrapButtons
      .fire({
        title: "Esta seguro que desea eliminar la zona venta ?",
        text: "Los datos no podran ser recuperardos!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Si, eliminar!",
        cancelButtonText: "No, cancelar!",
        reverseButtons: true,
      })
      .then(async (result) => {
        if (result.value) {
          showLoadingSwalAlert2(
            'Eliminando zona de ventas &nbsp  <i class="bi bi-geo-alt fa-beat-fade" style="--fa-beat-fade-opacity: 0.1; --fa-beat-fade-scale: 1.25;"></i>',
            false,
          );
          resp = await enviarPeticion({
            link: "../models/ProveedorMes.php",
            op: "D_ZONA_PROV_MES",
            zona,
            id: $("#id_prov_mes").val(),
          });

          dissminSwal();
          if (!resp.ok) {
            Swal.fire("Error", resp.mensaje, "error");
            return;
          }
          $(ob).parent().parent().remove();
          listarProveedorMes(
            "",
            $("#filter_oficina").val(),
            $("#filter_fecha_inicio").val(),
            $("#filter_fecha_final").val(),
          );
        }
      });
  } catch (e) {
    dissminSwal();
  }
};

const obtenerMontosZonas = async (id) => {
  try {
    const resp = await enviarPeticion({
      op: "L_ZONAS_GRUPOS",
      link: "../models/ProveedorMes.php",
      id,
    });
    console.log({ resp });
    let data = resp.data;
    let keys = resp.keys.filter((item) => {
      if (item != "zona") {
        return item;
      }
    });

    let tabla = `<table class="table table-sm table-borderless table-zonas-monto-edit-monto">
                  <thead class="table-primary">
                    <tr>
                      <th>Zona</th>`;
    keys.forEach((nombre) => {
      tabla += `<th>${nombre}</th>`;
    });
    tabla += `<th></th>
              </tr>
          </thead>
      <tbody>`;

    data.forEach((item) => {
      tabla += `<tr>
                <td>${item.zona}</td>`;
      keys.forEach((nombre, idx) => {
        tabla += `
          <td>
            <div class="input-group">
              <input 
              type="number" 
              class="form-control" 
              onfocus="valortemp(this.value)"
              onblur ="validarMonto(this.value,this,${idx + 1})"
              disabled value="${item[nombre]}" >
                <span 
                onclick="unlockMonto(this)" 
                class="input-group-text btn" 
                >
                  <i class="bi bi-lock"></i>
                </span>
            </div>
          </td>`;
      });

      tabla += `
                <td><button class="btn btn-outline-danger" onclick="eliminarZonaProvMes('${item.zona.split("-").shift()}',this)"><i class="bi bi-trash"></i></button></td>
              </tr>`;
    });
    tabla += `</tbody>
            </table>`;

    $("#list_lab_zonas_prov_mes").html(tabla);
  } catch (e) {
    console.error(e);
  }
};

const abrirModalAddGrupo = (id) => {
  $("#id_prov_mes").val(id);
  $("#ModalAddGrupo").modal("show");
  cargarLaboratoriosProveedor(id);
  listGruposArticulosProvMes(id);
};

const abrirModalEditMontoProvMes = (id) => {
  $("#id_prov_mes").val(id);
  $("#ModalEditMontoProvMes").modal("show");
  obtenerMontosZonas(id);
};

const abrirModalAddLaboratorio = () => {};

const limpiarModalAddGrupos = () => {
  $("#id_prov_mes").val(0);
  $("#list_zonas_proveedor_mes").html("");
  $("#list_grupos_prov_mes").html("");
  $("#list_lab_prov_mes").html("");
  $("#ModalAddGrupo").modal("hide");
};

const Screenshot = async () => {
  await html2canvas(document.body).then(function (canvas) {
    // Convertir el canvas a una imagen base64
    const dataURL = canvas.toDataURL("image/png");

    // Crear un enlace para descargar la imagen (opcional)
    const link = document.createElement("a");
    link.href = dataURL;
    link.download = "screenshot.png"; // Nombre del archivo
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  });
};

let marcados = false;

$(async function () {
  $("#regrescar").click(async function () {
    if ($("#id_prov_mes").val() > 0) {
      await seguimientoProveedorMes($("#id_prov_mes").val());
    }
  });
  $("#Screenshot").click(async function () {
    showLoadingSwalAlert2("Descargando información", false);
    await html2canvas(document.getElementById("bordered-contact"), {
      onrendered: function (canvas) {
        // Convertir el canvas a data URL
        let image = canvas.toDataURL("image/png");

        // Crear un enlace para descargar la imagen
        let link = document.createElement("a");
        link.href = image;
        link.download = "tabla.png";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
      },
    });
    dissminSwal();
  });
  $("#exportar_excel").click(function (e) {
    //fnExcelReport("seguimiento_proveedor");
    Exportar("seguimiento_proveedor", e);
  });

  if (
    $("#Ses_rol").val() != 1 &&
    $("#Ses_rol").val() != 118 &&
    $("#Ses_rol").val() != 6
  ) {
    $("#filter_fecha_inicio,#filter_fecha_final,#filter_oficina").attr(
      "disabled",
      true,
    );
    $("#profile-tab").remove();
    $("#bordered-profile").remove();
  }

  await ObtenerRangoFechas();

  await obtenerOficinas();

  const filer_titulo = document.getElementById("filter_titulo");
  const filter_oficina = document.getElementById("filter_oficina");
  const filer_fecha_inicio = document.getElementById("filter_fecha_inicio");
  const filer_fecha_final = document.getElementById("filter_fecha_final");

  listarProveedorMes(
    $("#filter_titulo").val(),
    $("#filter_oficina").val(),
    $("#filter_fecha_inicio").val(),
    $("#filter_fecha_final").val(),
  );
  obtenerNombreEvento(0);
  datosModulo(modulo);
  pagina = 1;
  BtnNext = document.getElementById("BtnNext");
  form = document.getElementById("form");

  BtnNext.addEventListener("click", async function (e) {
    if (!form.checkValidity()) {
      // Si hay campos inválidos, evitar que el formulario se envíe y mostrar los mensajes de validación
      e.preventDefault();
      e.stopPropagation();
      // Agregar la clase "was-validated" para mostrar los mensajes de validación en campos inválidos
      form.classList.add("was-validated");
      return false;
    }

    $("#pagina2").removeClass("d-none");
    $("#pagina1").addClass("d-none");
  });

  $("#add_grupo_prov_mes").click(async function () {
    let sw = false;
    let nombre = "";
    const id = $("#id_prov_mes").val();

    $(".list-group-labs li").each(function () {
      seleccionado = $(this).hasClass("bg-primary");

      if (seleccionado) {
        sw = true;
        nombre = $.trim($(this).html());
      }
    });

    if (!sw) {
      Swal.fire("Error", "Debe seleccionar un laboratorio", "warning");
      return;
    }

    if ($("#list_grupos_prov_mes").val().length == 0) {
      Swal.fire(
        "Error",
        "Debe seleccionar al menos un grupo de articulo",
        "warning",
      );
      return;
    }

    let zonasVlida = validarZonasMontos();

    if (!zonasVlida) {
      return;
    }
    grupos = $("#list_grupos_prov_mes").val();
    datos = [];

    $(".table-list-zonas-prov-mes tr:gt(0)").each(function () {
      tr = $(this);
      let zona = tr.find("td").eq(1).html().split("-")[0];
      let monto = tr.find("td").eq(2).find("input").val();
      datos.push({
        zona,
        monto,
      });
    }); //each
    try {
      showLoadingSwalAlert2("Adicionando grupo de articulos ", false);
      resp = await enviarPeticion({
        datos,
        id,
        link: "../models/ProveedorMes.php",
        op: "add_grupo",
        nombre,
        grupos,
      });

      if (!resp.ok) {
        Swal.fire("Error", "No se puedo agregar los registros", "error");
        dissminSwal();
        return;
      }

      limpiarModalAddGrupos();
      dissminSwal();
      Swal.fire(
        "Ok",
        "Se agregaron correctamente los grupos de articulos al proveedor del mes",
        "success",
      );
    } catch (e) {
      console.error(e);
    }
  });
  $("#BtnCancelarAddLab").click(function () {
    $("#id_prov_mes").val("0");
    $(".nav-link").attr("disabled", false);
    $("#BtnCancelarAddLab").hide();
    $("#titulo,#oficina_creacion").attr("disabled", false);
    obtenerNombreEvento(0);
  });

  $("#seleccionar_todo").click(function () {
    marcados = !marcados;
    if (marcados) {
      seleccionarTodosGrupos();
      $("#seleccionar_todo").html(
        `Desmarcar todos &nbsp;<i class="bi bi-list"></i>`,
      );
    } else {
      desmarcarTodosGrupos();
      $("#seleccionar_todo").html(
        `Seleccionar todos&nbsp;<i class="bi bi-list-check "></i>`,
      );
    }
  });

  $("#filter_fecha_inicio,#filter_fecha_final").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: [
      "Enero",
      "Febrero",
      "Marzo",
      "Abril",
      "Mayo",
      "Junio",
      "Julio",
      "Agosto",
      "Septiembre",
      "Octubre",
      "Noviembre",
      "Diciembre",
    ],
    monthNamesShort: [
      "Ene",
      "Feb",
      "Mar",
      "Abr",
      "May",
      "Jun",
      "Jul",
      "Ago",
      "Sep",
      "Oct",
      "Nov",
      "Dic",
    ],
    dateFormat: "dd-mm-yy",
    width: 100,
    heigth: 100,
  });

  $("#filter_oficina,#filter_fecha_inicio,#filter_fecha_final").change(
    function () {
      listarProveedorMes(
        $("#filter_titulo").val(),
        $("#filter_oficina").val(),
        $("#filter_fecha_inicio").val(),
        $("#filter_fecha_final").val(),
      );
    },
  );

  $("#contact-tab").click(function () {
    // seguimientoProveedorMes();
  });

  $("#oficina_creacion").change(function () {
    obtenerNombreEvento($(this).val());
    listarZonasVentas();
  });

  $("#agregar_grupo").click(function () {
    if ($("#nombre_lab").val() == "") {
      Swal.fire(
        "Error",
        "Es necesario digitar el nombre del laboratorio!",
        "warning",
      );
      return;
    }
    if ($("#list_grupos").val() == "") {
      Swal.fire(
        "Error",
        "Es necesario seleccionar un grupo de articulo!",
        "warning",
      );
      return;
    }

    let nombre = $.trim($("#nombre_lab").val());
    let grupo_articulos = $("#list_grupos").val();
    grupo_articulos = grupo_articulos.map((item) => $.trim(item));
    //busco si existe el laboratorio

    existe = proveedores_mes.find((item) => item.nombre == nombre);

    if (existe === undefined) {
      proveedores_mes.push({
        nombre: nombre,
        grupos: grupo_articulos,
      });
    } else {
      let conjunto = new Set([...grupo_articulos, ...existe.grupos]);
      let resultado = [...conjunto];
      existe.grupos = resultado;
    }

    $("#list_proveedores").val("").change();
    $("#list_grupos").html("");
    $("#nombre_lab").val("");
    marcados = false;
    $("#seleccionar_todo").html(
      `Seleccionar todos&nbsp;<i class="bi bi-list-check "></i>`,
    );

    listarGruposSleccionados();
  });

  $("#btn-cargar-csv").click(function () {
    $("#pagina2").addClass("d-none");
    $("#pagina3").removeClass("d-none");
  });
  $("#btn-asistente").click(function () {
    listarProveedores();
    $(".paso1").show();
    $("#pagina2").addClass("d-none");
    $("#pagina4").removeClass("d-none");
  });

  $("#paso2").click(function (e) {
    $(".paso1").hide();
    $(".paso2").show();
    $("#div_calculo_montos").show();
    $("#info_list_grupos_selected").html($("#list_grupos_selected").html());
    $("#info_list_grupos_selected table tr").each(function () {
      $(this).find("button").remove();
    });
  });
  $("#paso1").click(function () {
    $(".paso1").show();
    $(".paso2").hide();
  });

  $(".atras-paso1").click(function () {
    $("#crecimiento").val("");
    $("#info_list_grupos_selected").html("");
    //$("#listado_zonas_ventas").html("");
    $(".paso2").hide();
    $(".paso1").show();
  });

  $(".atras-paso2").click(function () {
    $("#zonas_montos").html("");
    $(".ultimo_paso").hide();
    $("#div_calculo_montos").show();
  });

  $(".cerrar-total").click(function () {
    $("#pagina4").addClass("d-none");
    $("#pagina2").removeClass("d-none");
    $("#pagina3").addClass("d-none");
    $("#list_proveedores").html("");
    $("#nombre_lab").val("");
    $("#list_grupos").html("");
    $("#list_grupos_selected").html("");
    $("#info_list_grupos_selected").html("");
    $("#crecimiento").val("");
    $(".paso1").hide();
    $(".paso2").hide();
    $(".paso3").hide();
    $(".ultimo_paso").hide();
    $("#zonas_montos").html("");
    proveedores_mes = [];
  });

  $("#guardar_proveedores").click(async function (e) {
    e.preventDefault();
    try {
      showLoadingSwalAlert2(
        '<i class="fa-solid fa-cloud-arrow-up fa-bounce"></i> Guardando los datos',
        false,
      );

      let data_send = {
        link: "../models/ProveedorMes.php",
        op: "I_PROV",
        descripcion: $("#titulo").val(),
        oficina_ventas: $("#oficina_creacion").val(),
        fecha_inicio: $("#fecha_inicio").val(),
        fecha_final: $("#fecha_final").val(),
        detalle: [],
        id_prov_mes: isNaN(parseInt($("#id_prov_mes").val()))
          ? 0
          : $("#id_prov_mes").val(),
      };

      let nombres = proveedores_mes.map(function (proveedor) {
        return proveedor.nombre;
      });

      nombres.sort();

      if ($("#zonas_montos").html() != "") {
        filaMonto = 3;
        nombres.forEach((clave) => {
          $("#miTabla tbody tr").each(function () {
            zona = $.trim($(this).find("td").eq(0).html().split("-")[0]);
            monto = unformatNum(
              $(this).find("td").eq(filaMonto).find("input").val(),
            );
            grupos = proveedores_mes.filter((item) => item.nombre == clave);
            if (monto > 0) {
              data_send.detalle.push({
                nombre_grupo: grupos[0].nombre,
                zona,
                grupos: grupos[0].grupos,
                monto,
              });
            }
          });

          filaMonto = filaMonto + 3;
        }); //nombres.forEach(clave=>{

        data_send.detalle = JSON.stringify(data_send.detalle);
        console.log({ data_send });

        resp = await enviarPeticion(data_send);
        dissminSwal();

        if (!resp.ok) {
          Swal.fire("Error", resp.mensaje, "error");
          return;
        }
        Swal.fire("Ok", "Registros guardados correctamente", "success");
        limpiarDocument();
        listarProveedorMes(
          "",
          $("#filter_oficina").val(),
          $("#filter_fecha_inicio").val(),
          $("#filter_fecha_final").val(),
        );
        console.log(resp);
      }
    } catch (e) {
      console.error(e);
      dissminSwal();
    }
  });

  $("#calcular_montos").click(function () {
    crecimiento = parseFloat($("#crecimiento").val());

    if (crecimiento == 0 || isNaN(crecimiento)) {
      Swal.fire(
        "Error",
        "Debe digitar el porcentaje de crecimiento",
        "warning",
      );
      $("#crecimiento").focus();
      return;
    }

    calcularMontos();
  });
  /*
  $('#carouselExampleCaptions').on('slid.bs.carousel', function (e) {
    var $carousel = $(this);
    var currentIndex = $carousel.find('.carousel-item.active').index();
    var totalItems = $carousel.find('.carousel-item').length;
    console.log({currentIndex})

    // Tu lógica para determinar si deseas cancelar la transición del carrusel
    var cancelSlide = true; // Cambia esto según tu lógica

    if (currentIndex==0) {
      if($("#list_grupos_selected").html()==""){
         Swal.fire("Ups","Se debe seleccionar el laboratorio y los grupos de articulos","error");  
          e.preventDefault(); 
         return;
      }	
    }
  });*/

  $(".BtnBack").click(function () {
    listadosZonas = [];
    paginas = ["pagina2", "pagina3", "pagina4"];
    pagActual = "";
    paginas.forEach((pag) => {
      if ($("#" + pag).is(":visible")) {
        pagActual = pag;
        switch (pagActual) {
          case "pagina2": // seleccionar csv o asistente
            $("#" + pagActual).addClass("d-none");
            $("#pagina1").removeClass("d-none");
            break;
          case "pagina3": // seleccionar csv o asistente
            $("#pagina2").removeClass("d-none");
            $("#" + pagActual).addClass("d-none");
            break;
          case "pagina4": // seleccionar csv o asistente
            $("#pagina2").removeClass("d-none");
            $("#" + pagActual).addClass("d-none");
            break;
        }
      }
    });
  });
});
