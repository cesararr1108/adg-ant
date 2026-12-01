const modulo = '0606';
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
  $("#crecimiento").val("");
  $("#calcular_montos").val("");
  $(".ultimo_paso").hide();
  $("#zonas_montos").hide().html("");
  $(".nav-link").attr("disabled", false)
  $("#BtnCancelarAddLab").hide();
  $("#list_grupos_selected").html("");
  $("#cuota_proveedor").val("");
  $("#list_grupos").html("").trigger("change");
  proveedores_mes = [];
  obtenerNombreEvento(0);
  $('#borderedTab button[data-bs-target="#bordered-home"]').tab('show') // Select tab by name

}
const datosModulo = (numero) => {

  enviarPeticion({
    link: '../models/Servicios.php',
    op: 'getInfoModule',
    numero
  })
    .then(resp => {
      console.warn(resp);
      resp = resp[0]
      //$("#des_modulo").html(`${resp.nombre_grupo}/<span>${resp.numero} ${resp.titulo} </span><span class="fs-6 float-end ">V 1.0.0</span>`)
      $("#des_modulo").html(`
				<nav aria-label="breadcrumb p-1">
				  <ol class="breadcrumb">
            <li class="breadcrumb-item" >
              <a href="#" >
                ${resp.nombre_grupo.length > 0 ? resp.nombre_grupo.toUpperCase() : ''}
                </a>
            </li>
            <li class="breadcrumb-item active w-100" >
                <b>${resp.numero} ${resp.titulo}</b> 
                <span class="text-end float-end">V 1.0.0</span>
            </li>
				  </ol>
				</nav>
		`)
    })
    .catch(e => {
      console.error(e)
    })
}

const obtenerOficinas = async () => {

  try {

    const resp = await listarOficinas('../models/Usuarios.php')
    let rol = $("#Ses_rol").val()
    let oficina = $("#Ses_oficina").val()

    if (resp.length > 0) {


      if (rol != 1 && rol != 118 && rol != 6) {
        p = '';
        new_Arr = resp.filter(item => item.OFICINA_VENTAS.substr(0, 2) == oficina.substr(0, 2))
      } else {
        p = '<option value="0">Todas</option>';
        new_Arr = resp.filter(item => item.OFICINA_VENTAS.substr(0, 1) == oficina.substr(0, 1))
      }

      p += new_Arr.map(oficina => {
        return `<option value="${oficina.OFICINA_VENTAS}">${oficina.DESCRIPCION}</option>`
      })

      $("#oficina_creacion,#filter_oficina").html(p);
      $("#oficina_creacion").val($("#Ses_oficina").val());
      listarZonasVentas();
    }
  } catch (e) {
    console.error(e)
  }

}

const ObtenerRangoFechas = async () => {

  try {
    resp = await enviarPeticion({
      link: '../models/ConvencionProveedor.php',
      op: 's_rango_fechas'
    });

    $("#fecha_inicio,#filter_fecha_inicio").val(resp.fecha_inicio);
    $("#fecha_final,#filter_fecha_final").val(resp.fecha_final);


  } catch (e) {
    console.error(e)
  }
}

const renderProveedor = (proveedores) => {
  p = '<option value="">Seleccionar</option>';
  proveedores.forEach(proveedor => {
    p += `<option value="${proveedor.codigo_sap}">${proveedor.codigo_sap}-${proveedor.nombre}</option>`
  })

  $("#list_proveedores").html(p)
  $("#list_proveedores").select2();
}
const listarGrupos = async (ob) => {

  codigo_sap = $("#list_proveedores option:selected").val()
  nombre = $("#list_proveedores option:selected").text().split("-").pop();
  try {

    if (codigo_sap != '') {
      $("#nombre_lab").val(nombre);
      resp = await enviarPeticion({
        link: '../models/ConvencionProveedor.php',
        op: 'list_grupos',
        codigo_sap
      });
      renderGrupos(resp);
    }

  } catch (e) {
    console.error(e);
  }

}

const renderGrupos = (grupos) => {

  p = '';
  grupos.forEach(grupo => {
    p += `<option 
			value="${grupo.grupo_articulos}"
			>${grupo.grupo_articulos} - ${grupo.grupo}</option>`
  })
  $("#list_grupos").html(p);
  $("#list_grupos").select2();
}

const listarProveedores = async () => {
  showLoadingSwalAlert2('<i class="bi bi-truck fa-flip"></i> &nbsp;Cargando proveedores ', false);

  try {
    setTimeout(async function () {
      resp = await enviarPeticion({
        link: '../models/ConvencionProveedor.php',
        op: 'list_prov'
      });
      renderProveedor(resp);

      $(".swal2-title").html('<span><i class="bi bi-columns-gap fa-flip"></i> Cargando grupos de articulos</span>');

      dissminSwal();
    }, 1000)
  } catch (e) {
    dissminSwal();
    $("body").html(mensajeError);
    console.log(e)
  }
}

function eliminarElementoArray(nombre, elemento) {

  if (proveedores_mes.length == 0) {
    return;
  }
  elemento = elemento.split("-").pop();
  // Encuentra el objeto con el nombre proporcionado
  let objetoIndex = proveedores_mes.findIndex(objeto => objeto.nombre === nombre);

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
    proveedores_mes
  })
}
var proveedores_mes = [];

const eliminarGrupo = (grupo, clase, nombre) => {

  nombre = $.trim(nombre);
  grupo = $.trim(grupo);
  $("." + grupo).remove();
  //$("#list_grupos_selected table tr").each()
  nfila = $("#list_grupos_selected table tr." + clase).length;

  if (nfila == 1) {
    $("#list_grupos_selected table tr." + clase).remove()
  }

  eliminarElementoArray(nombre, grupo)
}
const eliminarLab = (linea, nombre) => {
  $("." + linea).remove()
  proveedores_mes = proveedores_mes.find(item => item.nombre != nombre) || [];
  console.log({
    proveedores_mes
  })
}

const listarGruposSleccionados = () => {

  if (proveedores_mes.length == 0) {
    $("#list_grupos_selected").html('');
    return;
  }
  table = `<table class="table table-sm table-borderless  table-list-grupos ">`
  nombre = '';
  proveedores_mes.forEach((item, index) => {

    if (item.nombre != nombre) {
      nombre = item.nombre
      table += `
				<tr class="bg-light text-dark linea${index}">
					<td colspan="2"><b>${nombre}</b> 
						<button class="btn btn-sm bnt-outline-danger text-end"  onclick="eliminarLab('linea${index}','${nombre}')">
						<i class="bi bi-trash text-danger"></i>
						</button>
					</td>
				</tr>`
    }
    item.grupos.forEach(g => {
      table += `<tr class="linea${index} g-item-${g}">
						<td class="p-1 fs-6" style="padding-left:6px" >
						&nbsp; &nbsp;&nbsp;&nbsp;${g}
						</td>
						<td>
							<button class="btn btn-sm bnt-outline-danger text-end"  onclick="eliminarGrupo('g-item-${g}','linea${index}','${nombre}')">
							<i class="bi bi-trash text-danger"></i>
							</button>
						</td>
					</tr>`
    })

  })
  table += `</table>`
  $("#list_grupos_selected").html(table);
}

const eliminarZonaVenta = (ob) => {
  $(ob).parent().parent().remove();
}


const listarZonasVentas = async (oficina = undefined) => {
  console.log({ oficina })
  resp = await enviarPeticion({
    link: '../models/ConvencionProveedor.php',
    op: 'list_zonas_ventas',
    oficina: oficina != undefined ? oficina : $("#oficina_creacion").val()
  });
  console.log(resp)
  listadosZonas = resp;

  if (resp.length > 0) {
    tabla = `<table class="table table-sm table-list-zonas table-borderless" id="table-list-zonas">
				<thead>
					<tr>
						<th>Zona</th>
						<th>Descripcion</th>
						<th></th>
					</tr>
				</thead>
				<tbody>`
    resp.forEach(zona => {
      tabla += `<tr>
						<td>${zona.zona_ventas}</td>
						<td>${zona.zona_descripcion}</td>
						<td><button class="btn btn-sm " onclick="eliminarZonaVenta(this)" ><i class="bi bi-trash text-danger"></i> </button></td>
					</tr>`
    })

    tabla += `</tbody>
				</table>`
    $("#listado_zonas_ventas").html(tabla);
  }

}
colores = ['warning', 'info', 'primary', 'success', 'danger', 'seconday'];

const calcularMontos = async () => {

  try {

    showLoadingSwalAlert2('Calculando montos <i class="bi-solid bi-calculator fa-bounce fa-1x"></i>', false)
    zonas = [];
    document.querySelectorAll('#table-list-zonas tr td:first-child').forEach(function (td) {
      zonas.push(td.textContent || td.innerText)
    });

    resp = await enviarPeticion({
      link: '../models/ConvencionProveedor.php',
      op: 'calcular_montos',
      oficina: $("#oficina_creacion").val(),
      crecimiento: $("#crecimiento").val(),
      proveedores_mes,
      zonas,
      fecha_inicio: $("#fecha_inicio").val(),
      fecha_final: $("#fecha_final").val(),
      titulo: $("#titulo").val()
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

    nombres.forEach(k => {
      tabla += `<th>PROMEDIO ${k}</th>
					<th>% Participacion</th>
					<th>Cuota</th>`
    })

    tabla += `    
					</tr>
				</thead>
			<tbody>`

    let total = resp.total;
    let nuevo_crecimiento = resp.nuevo_crecimiento;

    resp.data.forEach((item, idx) => {

      let claves = Object.keys(item);

      let total_promedio_linea = 0;

      tabla += `<tr>`
      tabla += `<td>${item.zona}</td>`
      nombres.forEach(clave => {
        clave = clave.toUpperCase();
        promedio = item[clave] != undefined && item[clave] != null ? item[clave] : 0;

        color_text = item[clave] !== undefined && item[clave] != null ? 'success' : 'danger';

        tabla += `<td >${formatNum(promedio, '$')}</td>`;
        tabla += `<td >0</td>
				<td >
				 <input type="text" class="input-monto" size="12" value="0" onkeypress="return vnumeros(event)" >
				</td>`;
      })
      tabla += `</tr>`
    });

    tabla += `</tbody>`;
    tabla += `<tfoot>
			<tr>
			<td></td>`;

    nombres.forEach(clave => {
      tabla += `<td></td>
                <td></td>
                <td></td>`
    });
    tabla += `
		</tr>
      <tr> <td></td>`;
    nombres.forEach(clave => {
      tabla += `<td></td>
			 <td></td>
			 <td></td>`;
    });

    tabla += `</tr>
		</tfoot>
		</table>`
    $("#zonas_montos").html(tabla);

    $(".input-monto").focus(function () {
      $(this).val(unformatNum($(this).val())).select()
    });
    /*
     $(".input-monto").focusout(function(){
 
       if($(this).val()>=200000){
         $(this).removeClass("text-danger").addClass("text-success")
       }else{
         $(this).removeClass("text-success").addClass("text-danger")
       }
       $(this).val( formatNum($(this).val(),'$') )
     })*/


    $(".ultimo_paso").show();
    $("#div_calculo_montos").hide();

    fila = 1;
    nombres.forEach(clave => {

      cuota_ = proveedores_mes.find(item => item.nombre == clave)
      console.log({ cuota_ })
      cuota_ = cuota_.cuota

      total_venta = 0;
      $("#miTabla tbody tr").each(function () {
        venta = unformatNum($(this).find("td").eq(fila).html());
        total_venta = total_venta + parseFloat(venta);
        $(this).find("td").eq(fila).addClass("table-primary")
      })

      $("#miTabla tfoot tr:first").find("td:eq(" + fila + ")").html(formatNum(total_venta, '$'));
      // if (crecimiento > 0) {
      // $("#miTabla tfoot tr:last").find("td:eq(" + fila + ")").html(formatNum((total_venta * ((crecimiento / 100) + 1)).toFixed(0), '$'));
      $("#miTabla tfoot tr:last").find("td:eq(" + fila + ")").html(formatNum(cuota_, '$'));
      // }

      fila = fila + 3;
    });
    //calculo la participacion
    colIniPart = 2;
    contFilaVenta = 1;

    nombres.forEach(clave => {

      total_ = unformatNum($("#miTabla tfoot tr:first").find("td:eq(" + contFilaVenta + ")").html());
      $("#miTabla tbody tr").each(function () {
        part = 0;
        venta = unformatNum($(this).find("td").eq(contFilaVenta).html());
        $(this).find("td").eq(colIniPart).addClass("table-info")
        if (venta > 0) {
          part = ((venta / total_) * 100).toFixed(2);
          $(this).find("td").eq(colIniPart).html(part)

        }

      })
      colIniPart = colIniPart + 3;
      contFilaVenta = contFilaVenta + 3;
    });

    //calculo la participacion
    colIniMonto = 3;
    colFilaventa_ = 1;
    colPart = 2;

    nombres.forEach(clave => {

      total_lab = unformatNum($("#miTabla tfoot tr:last").find("td:eq(" + colFilaventa_ + ")").html());

      $("#miTabla tbody tr").each(function () {
        monto = 0;
        part_zona = ($(this).find("td").eq(colPart).html());
        color_text_monto = 'danger'
        if (part_zona > 0) {
          console.log({
            total_lab, part_zona
          })
          monto = (total_lab * (part_zona / 100)).toFixed(0)

          if (monto >= 1000000) {
            color_text_monto = 'success'
          }

        }
        $(this).find("td").eq(colIniMonto).find("input").val(formatNum(monto, '$'))
          .addClass("text-" + color_text_monto)

      })
      colIniMonto = colIniMonto + 3;
      colFilaventa_ = colFilaventa_ + 3;
      colPart = colPart + 3;
    });


    dissminSwal();

  } catch (e) {
    console.error(e)
    Swal.fire("Error", "Ha ocurrido un error ", "error");
  }

}

const guardarProveedorMes = async (linea, ob) => {

  data = {
    op: 'I_PROV',
    link: '../models/ConvencionProveedor.php',
    proveedores_mes,
    zona: linea.zona,
    monto: linea.monto
  }
  const resp = await enviarPeticion(data);

  if (resp.ok) {
    $(ob).find("td").addClass("table-success")
  } else {
    $(ob).find("td").addClass("table-danger")
  }
}


const AgregarLaboratorioProvMes = async (id) => {

  $("#id_prov_mes").val(id);

  $('#borderedTab button[data-bs-target="#bordered-profile"]').tab('show') // Select tab by name

  data = await enviarPeticion({
    op: 'DATA_ENC',
    id,
    link: '../models/ConvencionProveedor.php'
  });

  if (data) {
    data = data[0];
    $("#titulo").val(data.descripcion).attr("disabled", true);
    $("#oficina_creacion").val(data.oficina_ventas).attr("disabled", true);;
    $("#fecha_inicio").val(data.fecha_inicio).attr("disabled", true);;
    $("#fecha_final").val(data.fecha_final).attr("disabled", true);;
    $(".nav-link").attr("disabled", true)
    $("#BtnCancelarAddLab").show();
    listarZonasVentas(data.oficina_ventas);
  }
}


const listarProveedorMes = async (titulo, oficina, fecha_inicio, fecha_final) => {

  rol = $("#Ses_rol").val();
  data = {
    link: '../models/ConvencionProveedor.php',
    op: 'L_PROV',
    titulo,
    oficina,
    fecha_inicio,
    fecha_final,
    rol
  }

  resp = await enviarPeticion(data);
  console.log({
    resp
  })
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
			<thead class="table-info">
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
			<tbody>`
  console.log(resp)
  resp.forEach(item => {
    console.log({
      item
    })
    tabla += `<tr>
					<td>${item.titulo}</td>
					<td>${item.fecha_inicio}</td>
					<td>${item.fecha_final}</td>
					<td>${item.oficina}</td>
					<td>${item.fecha_creacion}</td>
					<td>${item.usuario}</td>
          <td><button class="btn btn-outline-primary" onclick="seguimientoProveedorMes(${item.id})"><i class="bi bi-eye"></i></button></td>`;

    if (item.modificar == '1' && (rol == 1 || rol == 118 || rol == 6)) {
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
      tabla += `<td> </td>`
    }


    tabla += `</tr>`
  });

  tabla += `</tbody>
			</table>`

  $("#listado_proveedor_mes").html(tabla);
}

function compararCumplidos(a, b) {
  return b.cumplimiento - a.cumplimiento; // Ordenar de mayor a menor por 'cumplidos'
}


const seguimientoProveedorMes = async (id) => {

  try {
    ///$("#contact-tab").trigger("click");
    showLoadingSwalAlert2('Cargando información', false);
    $('#borderedTab button[data-bs-target="#bordered-contact"]').tab('show') // Select tab by name

    const data = {
      link: '../models/ConvencionProveedor.php',
      op: 'S_PROV',
      id
    }
    resp = await enviarPeticion(data);
    console.log({ resp })


    let data_general = {
      total_motos: 0,
      total_venta: 0
    }
    let ranking = []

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

    let periodo = resp.periodo
    let peridodo_transcurrido = resp.peridodo_transcurrido;

    let tabla = `<table class="table table-sm table-bordered table-hover data-seguimiento" border="1">
				 <thead class="table-light">
					<tr>
						<th class="border-0" ></th>
					`;
    resp.keys.forEach(key => {
      tabla += `<th colspan="5" class="border border-top-0 border-end-0 border-bottom-0 border-start-1 border-secondary">${key}</th>`
    })
    tabla += `<th>% CUMP.</th>`
    tabla += ` 
          <th class="border-0"></th>
					</tr>
					</thead>
				   <tbody>`;

    tabla += ` <tr>
				        <td>Zona </td>`;
    resp.keys.forEach(key => {
      tabla += `<td>Monto</td>
                <td>Venta</td>
                <td>Cump.</td>
                <td>Cuota mes.</td>
                <td>Debieras ir.</td>`
    })
    tabla += `<td></td>
               <td>Total cump</td>
				  </tr>
				`;

    total_cumplidos = 0;
    cump_general = 0;

    //let resultado = resp.data.filter(elemento => zonas_ventas_asociadas.includes(elemento.zona));

    let resultado = [];

    if ($("#Ses_rol").val() == 14 || $("#Ses_rol").val() == 12) {
      resultado = resp.data.filter(elemento =>
        zonas_ventas_asociadas.some(zona => $.trim(zona.ZONA_VENTAS) == $.trim(elemento.zona.split("-").shift()))
      );
    } else {
      resultado = resp.data;
    }


    if (resultado.length == 0) {
      console.error("No se encontraron resultados")
      return;
    }

    resultado.forEach(item => {

      colordefault = 'info';
      tabla += `
       <tr>
					<td>${item.zona}</td>`
      let contCumplidos = 0;
      let valor_total_monto_zona = 0;
      let valor_total_venta_zona = 0;


      resp.keys.forEach(key => {

        datos_linea = item[key].split("*");
        venta = 0;
        monto = datos_linea[0];

        if (datos_linea[1] != undefined || datos_linea[1] != '') {
          venta = datos_linea[1];
        }

        pcj = ((monto > 0 ? venta / monto : 0) * 100).toFixed(2);

        data_general.total_motos += parseFloat(monto);
        data_general.total_venta += parseFloat(venta);

        valor_total_monto_zona += parseFloat(monto);
        valor_total_venta_zona += parseFloat(venta);

        cuota_mensual = monto / periodo;
        venta_ideal = cuota_mensual * peridodo_transcurrido;
        color_cumplio = 'table-primary'
        color_texto = 'text-dark'
        if (pcj >= 100) {
          contCumplidos++;
          color_cumplio = 'table-success';
          color_texto = 'text-success'
        }

        tabla += `
                <td class="table-light">${formatNumberES(monto, 0, '$')}</td>
                <td class="table-danger">${formatNumberES(venta, 0, '$')}</td>
                <td class="${color_cumplio} ${color_texto}"><b>${pcj}%</b></td>
                <td class="table-seuccess">${formatNumberES(cuota_mensual, 0, '$')}</td>
                <td class="table-info">${formatNumberES(venta_ideal, 0, '$')}</td>`
        //seteado 6 para pruebas cambiar a 100

      });// resp.keys.forEach(key => {

      let pcj_cump_linea = parseFloat(((valor_total_venta_zona / valor_total_monto_zona) * 100).toFixed(2));
      let color_cump_total_linea = '';

      if (pcj_cump_linea >= 0 && pcj_cump_linea <= 33) {
        color_cump_total_linea = 'danger'
      } else if (pcj_cump_linea > 33 && pcj_cump_linea <= 66) {
        color_cump_total_linea = 'warning'
      } else {
        if (pcj_cump_linea > 66) {
          color_cump_total_linea = 'success'
        }
      }

      tabla += `<td class="${color_cump_total_linea}">${pcj_cump_linea}%</td>`

      /* tabla+= `<td class="text-center text-white bg-${color_cump_total_linea}">${pcj_cump_linea}</td>`*/
      tabla += `<td class="text-center"><b>${contCumplidos}</b></td>`
      tabla += `</tr>`;
      /*
      ranking.push({
          zona: item.zona,
          cumplimiento: pcj_cump_linea,
          contCumplidos
      });*/

    });//recorrido de los resultados



    resp.data.forEach(item => {

      let contCumplidos = 0;
      let valor_total_venta_zona2 = 0
      let valor_total_monto_zona2 = 0;

      resp.keys.forEach(key => {
        datos_linea = item[key].split("*");
        venta = 0;
        monto = datos_linea[0];

        if (datos_linea[1] != undefined || datos_linea[1] != '') {
          venta = datos_linea[1];
        }

        pcj = ((monto > 0 ? venta / monto : 0) * 100).toFixed(2);

        if (pcj >= 100) {
          contCumplidos++;
        }
        valor_total_monto_zona2 += parseFloat(monto);
        valor_total_venta_zona2 += parseFloat(venta);

      });

      let pcj_cump_linea = parseFloat(((valor_total_venta_zona2 / valor_total_monto_zona2) * 100).toFixed(2));

      ranking.push({
        zona: item.zona,
        cumplimiento: pcj_cump_linea,
        contCumplidos
      });

    });
    tabla += `</table>`;

    $("#seguimiento_proveedor").html(tabla);

    cum = ((data_general.total_venta / data_general.total_motos) * 100).toFixed(0);
    cumplido = cum;
    no_cumplido = 100 - cum;

    new Chart(document.querySelector('#pieChart'), {
      type: 'pie',
      data: {
        labels: [
          'Cumplimiento',
          'Faltante',
        ],
        datasets: [{
          label: 'Cumplimiento general',
          data: [cumplido, no_cumplido],
          backgroundColor: [
            'rgb(255, 99, 132)',
            'rgb(54, 162, 235)',
            'rgb(255, 205, 86)'
          ],
          hoverOffset: 4
        }]
      }
    });

    ranking.sort(compararCumplidos);

    let tablar = `<table class="table table-borderless ">
                  <thead>
                    <th>Posicion</th>
                    <th>Zona</th>
                    <th class="text-center">% Cumplimiento</th>
                    <th class="text-center"># Cumplimiento</th>
                  </thead>
                <tbody>`
    let n_lab = resp.keys.length;

    let top10Zona = [];
    let top10cump = [];

    ranking.forEach((zona, idx) => {

      if (idx < 10) {
        top10Zona.push(zona.zona)
        top10cump.push(zona.cumplimiento);
      }

      margin = ''
      shadow = ''
      weight = 'normal'
      clase_top = '';

      if (idx <= 4) {
        margin = "3";
        color_top = 'success';
        shadow = 'shadow';
        weight = 700;
        clase_top = 'puesto-1'
      }


      tablar += `<tr class="${clase_top}">
          <td width="20%" class=" puesto-1 p-3 ">
            <div 
            class="
            text-center 
            p-1 
            border
            border-4
            border-top-0 
            border-end-0 
            border-start-0 
            border-bottom-3 
            border-primary " style="background-color:white">
              <h4 class="text-dark-subtle">${(idx + 1)}</h4>
            </div>
          </td>
          <td width="40%"  class="p-3 " style="background-color:white" >${zona.zona}</td>
          <td width="40%"  class="p-3 text-center " style="background-color:white">
           <h5>${zona.cumplimiento}%</h5>
          </td>    
          <td style="background-color:white">
              <h5>${zona.contCumplidos}</h5>
          </td> 
       </tr>`
    })
    tablar += `</tbody>
          </table>`
    $("#ranking").html(tablar);

    new Chart(document.querySelector('#barChartTop'), {
      type: 'bar',
      data: {
        labels: top10Zona,
        datasets: [{
          label: 'Top 10',
          data: top10cump,
          backgroundColor: [
            'rgba(255, 99, 132, 0.2)',
            'rgba(255, 159, 64, 0.2)',
            'rgba(255, 205, 86, 0.2)',
            'rgba(75, 192, 192, 0.2)',
            'rgba(54, 162, 235, 0.2)',
            'rgba(153, 102, 255, 0.2)',
            'rgba(201, 203, 207, 0.2)'
          ],
          borderColor: [
            'rgb(255, 99, 132)',
            'rgb(255, 159, 64)',
            'rgb(255, 205, 86)',
            'rgb(75, 192, 192)',
            'rgb(54, 162, 235)',
            'rgb(153, 102, 255)',
            'rgb(201, 203, 207)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });

    dissminSwal();
  } catch (e) {
    console.error(e);
    dissminSwal();
  }

}

const obtenerNombreEvento = (oficina) => {

  enviarPeticion({
    link: '../models/ConvencionProveedor.php',
    op: 'titulo_proveedor',
    oficina
  })
    .then(resp => {
      $("#titulo").val(resp[0].descripcion);
    })
    .catch(e => {
      console.error(e)
    })
}

const seleccionarTodosGrupos = () => {
  // Obtener el elemento select2
  let select2Element = $('#list_grupos');
  // Seleccionar todas las opciones
  select2Element.val(
    select2Element
      .find('option')
      .map(function () { return this.value; }))
    .trigger('change.select2');
}

const desmarcarTodosGrupos = () => {
  // Obtener el elemento select2
  let select2Element = $('#list_grupos');
  // Deseleccionar todas las opciones
  select2Element
    .val(null)
    .trigger('change.select2');
}

const eliminarEvento = async (id) => {

  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success m-1",
      cancelButton: "btn btn-danger m-1"
    },
    buttonsStyling: false
  });

  try {
    swalWithBootstrapButtons.fire({
      title: "Esta seguro que desea eliminar el proveedor del mes ?",
      text: "Los datos no podran ser recuperardos!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Si, eliminar!",
      cancelButtonText: "No, cancelar!",
      reverseButtons: true
    }).then(async (result) => {
      console.log(result)
      if (result.value) {
        showLoadingSwalAlert2('Eliminando proveedor del mes &nbsp  <i class="bi bi-trash fa-beat-fade" style="--fa-beat-fade-opacity: 0.1; --fa-beat-fade-scale: 1.25;"></i>', false)
        resp = await enviarPeticion({
          link: '../models/ConvencionProveedor.php',
          op: 'D_PROV',
          id
        })
        console.log(resp)
        dissminSwal();
        if (!resp.ok) {
          Swal.fire("Error", resp.mensaje, "error");
          return;
        }

        listarProveedorMes('', $("#filter_oficina").val(), $("#filter_fecha_inicio").val(), $("#filter_fecha_final").val())

      }
    });
  } catch (e) {
    dissminSwal();
  }

}

const seleccionarItemLab = (ob) => {
  $(".list-group-labs li").removeClass("bg-primary text-white")
  $(ob).addClass("bg-primary text-white");
  nombre = $.trim($(ob).text());
  id = $("#id_prov_mes").val()
  listZonasVentasProvMes(id, nombre);
}

const cargarLaboratoriosProveedor = async (id) => {

  data = {
    op: 'S_LAB',
    link: '../models/ConvencionProveedor.php',
    id
  }
  const resp = await enviarPeticion(data);

  if (resp.length == 0) {
    return;
  }
  ul = '<ul class="list-group list-group-labs">';
  resp.forEach(item => {
    ul += `<li onclick="seleccionarItemLab(this)" class="list-group-item list-group-item-active btn btn-outline-primary text-start">${item.lab}</li>`
  })
  ul += `</ul>`

  $("#list_lab_prov_mes").html(ul);
}
const listGruposArticulosProvMes = async (id) => {

  resp = await enviarPeticion({
    link: '../models/ConvencionProveedor.php',
    op: 'L_GRUPOS_PROV_MES',
    id
  });
  p = '';
  resp.forEach(item => {
    p += `<option value="${item.grupo_articulos}">${item.lab}</option>`
  })
  $("#list_grupos_prov_mes").html(p);
  $("#list_grupos_prov_mes").select2();
}

const validarZonasMontos = () => {


  valido = true;
  $(".table-list-zonas-prov-mes tr:gt(0)").each(function (index, data) {
    zona = $(this).find("td").eq(1).html().split("-").pop();

    if (zona == '') {
      Swal.fire("Error", "La zona en la fila " + (index + 1) + " no es valida", "warning");
      valido = false;
      return false;
    }

    monto = parseFloat($(this).find("td").eq(2).find("input").val());

    if (isNaN(monto)) {
      $(this).find("td").eq(2).find("input").focus().select()
      Swal.fire("Error", "El monto en la fila " + (index + 1) + " no es valida", "warning");
      valido = false;
      return false;
    }

    if (monto == 0) {
      $(this).find("td").eq(2).find("input").focus().select()
      Swal.fire("Error", "La zona " + $(this).find("td").eq(1).html() + " no tiene monto", "warning");
      valido = false;
      return false;
    }

  })

  return valido;
}

const eliminarRowGrupoProvMes = (ob) => {
  $(ob).parent().parent().remove();

  $(".table-list-zonas-prov-mes tr:gt(0)").each(function (idx, data) {
    $(this).find("td").eq(0).html(idx + 1)
  })
}

const listZonasVentasProvMes = async (id, nombre) => {

  resp = await enviarPeticion({
    link: '../models/ConvencionProveedor.php',
    op: 'L_ZONAS_PROV_MES',
    id,
    nombre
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
            <td>${(idx + 1)}</td>
            <td>${item.zona}</td>
            <td><input type="number"  value="${item.monto}" disabled onkeypress="return vnumeros(event)" class="form-control form-control-sm" min="0" ></td>
          </tr>
        `
  })
  tabla += `</tbody>
        </table>`
  $("#list_zonas_proveedor_mes").html(tabla);

}
const unlockMonto = (ob) => {

  i = $(ob).find("i");
  div = $(ob).parent();

  if (i.hasClass("bi-unlock")) {
    i.removeClass("bi-unlock");
    i.addClass("bi-lock");
    div.find("input").attr("disabled", true)
  } else {
    i.removeClass("bi-clock");
    i.addClass("bi-unlock");
    div.find("input").attr("disabled", false)
  }

}

const valortemp = (valor) => {
  $("#temp").val(valor);
}

const validarMonto = async (valor, ob, col) => {

  valor = parseInt(valor)
  id = $("#id_prov_mes").val();
  tr = $(ob)
    .parent()//div
    .parent()//td
    .parent()//tr;

  zona = $.trim(tr.find("td").eq(0).html().split("-").shift());
  nombre = $(".table-zonas-monto-edit-monto thead:first").find("th").eq(col).html();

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
      op: 'UPDATE_MONTOS',
      link: '../models/ConvencionProveedor.php',
      id,
      monto: valor,
      nombre,
      zona
    });
    console.log({ resp });
    if (resp.existe) {
      if (!resp.ok) {
        Swal.fire("Error", "No se puedo actualizar la zona, por favor intente nuevamente", "error");
        $(ob).attr("disabled", false);
        return false;
      }

      div = $(ob).parent();
      i = div.find("span").find("i").removeClass("bi-unlock").addClass("bi-lock");
      $(ob).attr("disabled", true);

    } else {

      datos = resp.datos;
      grupo_art = '';
      $("#modalAddMont-id_enc").val(id);
      $("#modalAddMont-zona").val(zona);
      $("#modalAddMont-monto").val(valor);

      datos.forEach(item => {
        $("#modalAddMont-nombre").val(item.nombre);
        $("#modalAddMont-cuota").val(item.cuota);

        grupo_art += item.grupo_articulos

      });
      $("#modalAddMont-grupos-articulos").html(grupo_art);
      //abrir modal para agregar la cuota  
      $("#modalAgregarMonto").modal("show");
    }


  } catch (e) {
    console.error(e)
    $(ob).attr("disabled", false)
  }

}

const eliminarZonaProvMes = (zona, ob) => {


  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success m-1",
      cancelButton: "btn btn-danger m-1"
    },
    buttonsStyling: false
  });

  try {
    swalWithBootstrapButtons.fire({
      title: "Esta seguro que desea eliminar la zona venta ?",
      text: "Los datos no podran ser recuperardos!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Si, eliminar!",
      cancelButtonText: "No, cancelar!",
      reverseButtons: true
    }).then(async (result) => {

      if (result.value) {
        showLoadingSwalAlert2('Eliminando zona de ventas &nbsp  <i class="bi bi-geo-alt fa-beat-fade" style="--fa-beat-fade-opacity: 0.1; --fa-beat-fade-scale: 1.25;"></i>', false)
        resp = await enviarPeticion({
          link: '../models/ConvencionProveedor.php',
          op: 'D_ZONA_PROV_MES',
          zona,
          id: $("#id_prov_mes").val()
        })

        dissminSwal();
        if (!resp.ok) {

          Swal.fire("Error", resp.mensaje, "error");
          return;
        }
        $(ob).parent().parent().remove();
        listarProveedorMes('', $("#filter_oficina").val(), $("#filter_fecha_inicio").val(), $("#filter_fecha_final").val())

      }
    });
  } catch (e) {
    dissminSwal();
  }
}

const obtenerMontosZonas = async (id) => {

  try {
    const resp = await enviarPeticion(
      {
        op: 'L_ZONAS_GRUPOS',
        link: '../models/ConvencionProveedor.php',
        id
      }
    );
    console.log({ resp })
    let data = resp.data;
    let keys = resp.keys.filter((item) => {
      if (item != 'zona') {
        return item;
      }
    })

    let tabla = `<table class="table table-sm table-borderless table-zonas-monto-edit-monto" >
                  <thead class="table-info">
                    <tr>
                      <th>Zona</th>`;
    keys.forEach(nombre => {
      tabla += `<th>${nombre}</th>`
    });
    tabla += `<th></th>
              </tr>
          </thead>
      <tbody>`

    data.forEach(item => {
      tabla += `<tr>
                <td>${item.zona}</td>`
      keys.forEach((nombre, idx) => {

        tabla += `
          <td>
            <div class="input-group">
              <input 
              type="number" 
              class="form-control form-control-sm" 
              onfocus="valortemp(this.value)"
              onblur ="validarMonto(this.value,this,${(idx + 1)})"
              disabled value="${item[nombre]}" >
                <span 
                onclick="unlockMonto(this)" 
                class="input-group-text btn" 
                >
                  <i class="bi bi-lock"></i>
                </span>
            </div>
          </td>`
      });

      tabla += `
                <td><button class="btn btn-outline-danger" onclick="eliminarZonaProvMes('${item.zona.split("-").shift()}',this)"><i class="bi bi-trash"></i></button></td>
              </tr>`
    })
    tabla += `</tbody>
            </table>`

    $("#list_lab_zonas_prov_mes").html(tabla);
  } catch (e) {
    console.error(e)
  }

}

const abrirModalAddGrupo = (id) => {
  $("#id_prov_mes").val(id);
  $("#ModalAddGrupo").modal("show");
  cargarLaboratoriosProveedor(id);
  listGruposArticulosProvMes(id);
}

const abrirModalEditMontoProvMes = (id) => {
  $("#id_prov_mes").val(id);
  $("#ModalEditMontoProvMes").modal("show");
  obtenerMontosZonas(id);
}

const abrirModalAddLaboratorio = () => {

}

const limpiarModalAddGrupos = () => {
  $("#id_prov_mes").val(0);
  $("#list_zonas_proveedor_mes").html('');
  $("#list_grupos_prov_mes").html('');
  $("#list_lab_prov_mes").html('');
  $("#ModalAddGrupo").modal("hide");
}


const seguimientoGeneral = async (id) => {

  try {
    ///$("#contact-tab").trigger("click");
    showLoadingSwalAlert2('Cargando información', false);
    resp = await enviarPeticion({
      link: '../models/ConvencionProveedor.php',
      op: 'S_GENERAL',
      fecha_inicio: $("#seg-gen-fecha_inicial").val(),
      fecha_final: $("#seg-gen-fecha_final").val(),
      org: $("#seg-gen-org").val()
    });


    if (resp.length > 0) {

      total_cuota = 0;
      total_venta = 0;

      table = `<table class="table table-sm table-borderless table-striped">
              <thead class="table-primary p-2">
                <th>Laboratorio</th>
                <th>Cuota</th>
                <th>Venta</th>
                <th>Cumplimiento</th>
              </thead>
            <tbody>`
      resp.forEach(item => {

        cump = /*(item.CUOTA/item.VENTA).toFixed(2)*/ item.CUMP;
        if (cump >= 0 && cump <= 33) {
          color = 'danger';
        } else if (cump > 33 && cump <= 66) {
          color = 'warning'
        } else if (cump > 66) {
          color = 'success'
        }

        total_cuota += parseFloat(item.CUOTA);
        total_venta += parseFloat(item.VENTA);

        table += `<tr>
            <td>${item.LAB}</td>
            <td>${formatNumberES(item.CUOTA, 0, '$')}</td>
            <td>${formatNumberES(item.VENTA, 0, '$')}</td>
            <td class="table-${color}">${cump}%</td>
          </tr>`
      })
      table += `</tbody>`;
      cump_total = ((total_venta / total_cuota) * 100).toFixed(2);

      table += `<tfoot>
                  <td class="text-rigth">Total</td>
                  <td>${formatNumberES(total_cuota, 0, '$')}</td>
                  <td>${formatNumberES(total_venta, 0, '$')}</td>
                  <td>${formatNumberES(cump_total, 2, '')}</td>
                </tfoot>`

      table += `</table>`

      $("#result_general").html(table);
    }

    dissminSwal()

  } catch (e) {
    console.error(e)
    dissminSwal()
  }
}

let marcados = false;
let zonas_ventas_asociadas = [];

const obtenerZonas = async () => {

  const resp = await enviarPeticion({
    op: 'S_ZONAS_VENTAS',
    link: '../models/ConvencionProveedor.php'
  });

  if ($("#Ses_rol").val() == 14 || $("#Ses_rol").val() == 12) {
    if (resp.length == 0) {
      Swal.fire("Ups", "No se detecto la zona de ventas", "error");
      return
    }
  }


  if (resp.length > 0) {
    zonas_ventas_asociadas = resp;
  }

}



$(async function () {

  await obtenerZonas();
  console.log({ zonas_ventas_asociadas })
  if ($("#Ses_rol").val() != 1
    && $("#Ses_rol").val() != 118
    && $("#Ses_rol").val() != 6) {
    //$("#filter_fecha_inicio,#filter_fecha_final,#filter_oficina").attr("disabled", true);
    $("#profile-tab").remove();
    $("#bordered-profile").remove();
  }

  await ObtenerRangoFechas();

  await obtenerOficinas();

  const filer_titulo = document.getElementById('filter_titulo');
  const filter_oficina = document.getElementById('filter_oficina');
  const filer_fecha_inicio = document.getElementById('filter_fecha_inicio');
  const filer_fecha_final = document.getElementById('filter_fecha_final');

  listarProveedorMes(
    $("#filter_titulo").val(),
    $("#filter_oficina").val(),
    $("#filter_fecha_inicio").val(),
    $("#filter_fecha_final").val()
  );
  obtenerNombreEvento(0);
  datosModulo(modulo);
  pagina = 1;
  BtnNext = document.getElementById('BtnNext');
  form = document.getElementById('form');

  BtnNext.addEventListener('click', async function (e) {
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

  $("#seg-gen-org").html(`<option value="${$("#Ses_org").val()}">${$("#Ses_org").val()}</option>`);
  var fecha_inicial = new Date('06-01-2026').toISOString().slice(0, 10);
  var fecha_final = new Date('11-30-2026').toISOString().slice(0, 10);
  // Asignar la fecha actual al campo de fecha
  document.getElementById('seg-gen-fecha_inicial').value = fecha_inicial;
  document.getElementById('seg-gen-fecha_final').value = fecha_final;

  $("#guardar-add-monto").click(async function () {

    try {
      id_enc = $("#modalAddMont-id_enc").val();
      zona = $("#modalAddMont-zona").val();
      nombre = $.trim($("#modalAddMont-nombre").val());
      cuota = $.trim($("#modalAddMont-cuota").val());
      monto = $.trim($("#modalAddMont-monto").val());
      grupo_articulos = $.trim($("#modalAddMont-grupos-articulos").html());

      if (isNaN(parseInt(id_enc)) || id_enc == 0) {
        Swal.fire("Error", "Id no valido", "warning");
        return;
      }
      if (zona == '') {
        Swal.fire("Error", "No se detecto la zona de ventas", "warning");
        return;
      }
      if (nombre == '') {
        Swal.fire("Error", "No se detecto el nombre del laboratorio", "warning");
        return;
      }
      if (cuota == '' || cuota == '0') {
        Swal.fire("Error", "No se detecto la cuota para el laboratorio " + nombre, "warning");
        return;
      }
      if (isNaN(parseInt(monto)) || monto == 0) {
        Swal.fire("Error", "Monto no valido", "warning");
        return;
      }

      resp = await enviarPeticion({
        op: 'ADD-MONTO',
        link: '../models/ConvencionProveedor.php',
        id_enc,
        zona,
        nombre,
        cuota,
        monto,
        grupo_articulos
      });
      console.log({ resp })

      if (resp.ok) {
        Swal.fire("Ok", "Se actualizo correctamente el registro", "success");
        $("#modalAgregarMonto").modal("hide");
        $("#ModalEditMontoProvMes").modal("hide");
        $("#modalAddMont-id_enc").val("0");
        $("#modalAddMont-zona").val("");
        $("#modalAddMont-nombre").val("");
        $("#modalAddMont-cuota").val("");
        $("#modalAddMont-monto").val("");
        $("#modalAddMont-grupos-articulos").html("");
      } else {
        Swal.fire("Error", "Ha ocurrido un error al actualizar el registro", "error");
      }

    } catch (e) {
      console.error(e);
      Swal.fire("Error", "Ha ocurrido un error al actualizar el registro", "error");
    }

  })

  $("#seg-gen-excel").click(function (e) {
    Exportar('result_general', e)
  })

  $("#seg-gen-consultar").click(function () {
    seguimientoGeneral();
  })

  $("#add_grupo_prov_mes").click(async function () {

    let sw = false;
    let nombre = '';
    const id = $("#id_prov_mes").val()

    $(".list-group-labs li").each(function () {
      seleccionado = $(this).hasClass("bg-primary");

      if (seleccionado) {
        sw = true;
        nombre = $.trim($(this).html());
      }
    })

    if (!sw) {

      Swal.fire("Error", "Debe seleccionar un laboratorio", "warning");
      return;
    }

    if ($("#list_grupos_prov_mes").val().length == 0) {

      Swal.fire("Error", "Debe seleccionar al menos un grupo de articulo", "warning");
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
      let zona = tr.find("td").eq(1).html().split("-")[0]
      let monto = tr.find("td").eq(2).find("input").val();
      datos.push({
        zona,
        monto
      });

    });//each
    try {
      showLoadingSwalAlert2('Adicionando grupo de articulos ', false)
      resp = await enviarPeticion({
        datos,
        id,
        link: '../models/ConvencionProveedor.php',
        op: 'add_grupo',
        nombre,
        grupos
      });


      if (!resp.ok) {
        Swal.fire("Error", "No se puedo agregar los registros", "error");
        dissminSwal();
        return;
      }

      limpiarModalAddGrupos();
      dissminSwal();
      Swal.fire("Ok", "Se agregaron correctamente los grupos de articulos al proveedor del mes", "success");

    } catch (e) {
      console.error(e)
    }


  })
  $("#BtnCancelarAddLab").click(function () {
    $("#id_prov_mes").val("0");
    $(".nav-link").attr("disabled", false)
    $("#BtnCancelarAddLab").hide();
    $("#titulo,#oficina_creacion").attr("disabled", false)
    obtenerNombreEvento(0);
  })


  $("#seleccionar_todo").click(function () {
    marcados = !marcados;
    if (marcados) {
      seleccionarTodosGrupos();
      $("#seleccionar_todo").html(`Desmarcar todos &nbsp;<i class="bi bi-list"></i>`);
    } else {
      desmarcarTodosGrupos();
      $("#seleccionar_todo").html(`Seleccionar todos&nbsp;<i class="bi bi-list-check "></i>`);
    }
  })

  $('#filter_fecha_inicio,#filter_fecha_final').datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  });


  $("#filter_oficina,#filter_fecha_inicio,#filter_fecha_final").change(function () {

    listarProveedorMes(
      $("#filter_titulo").val(),
      $("#filter_oficina").val(),
      $("#filter_fecha_inicio").val(),
      $("#filter_fecha_final").val()
    );
  })

  $("#contact-tab").click(function () {
    // seguimientoProveedorMes();
  })

  $("#oficina_creacion").change(function () {
    obtenerNombreEvento($(this).val());
    listarZonasVentas();
  });

  $("#agregar_grupo").click(function () {

    if ($("#nombre_lab").val() == '') {
      Swal.fire("Error", "Es necesario digitar el nombre del laboratorio!", "warning");
      return;
    }
    if ($("#list_grupos").val() == '') {
      Swal.fire("Error", "Es necesario seleccionar un grupo de articulo!", "warning");
      return;
    }
    if (isNaN(parseInt($("#cuota_proveedor").val())) || $("#cuota_proveedor").val() == 0) {
      Swal.fire("Error", "Debe digitar la cuota del proveedor!", "warning");
      return;
    }
    let nombre = $.trim($("#nombre_lab").val());
    let grupo_articulos = $("#list_grupos").val();
    let cuota_proveedor = $.trim($("#cuota_proveedor").val());
    grupo_articulos = grupo_articulos.map(item => $.trim(item))//obtengo en un array los grupos de articulos
    //busco si existe el laboratorio

    existe = proveedores_mes.find(item => item.nombre == nombre);//valido si ya ha sido agregado

    if (existe === undefined) {
      proveedores_mes.push({
        nombre: nombre,
        cuota: cuota_proveedor,
        grupos: grupo_articulos
      });
    } else {
      let conjunto = new Set([...grupo_articulos, ...existe.grupos]);//si ya ha sido agregado lo unifica 
      let resultado = [...conjunto];
      existe.grupos = resultado;
    }
    console.log({
      proveedores_mes
    })
    $("#list_proveedores").val("").change();
    $("#list_grupos").html("");
    $("#nombre_lab").val("");
    $("#cuota_proveedor").val("");
    marcados = false;
    $("#seleccionar_todo").html(`Seleccionar todos&nbsp;<i class="bi bi-list-check "></i>`);

    listarGruposSleccionados();

  })

  $("#btn-cargar-csv").click(function () {
    $("#pagina2").addClass("d-none");
    $("#pagina3").removeClass("d-none");
  })
  $("#btn-asistente").click(function () {
    listarProveedores();
    $(".paso1").show();
    $("#pagina2").addClass("d-none");
    $("#pagina4").removeClass("d-none");
  })

  $("#paso2").click(function (e) {
    $(".paso1").hide();
    $(".paso2").show();
    $("#div_calculo_montos").show();
    $("#info_list_grupos_selected").html($("#list_grupos_selected").html());
    $("#info_list_grupos_selected table tr").each(function () {
      $(this).find("button").remove();
    })
  })
  $("#paso1").click(function () {
    $(".paso1").show();
    $(".paso2").hide();
  })

  $(".atras-paso1").click(function () {
    $("#crecimiento").val("");
    $("#info_list_grupos_selected").html("");
    //$("#listado_zonas_ventas").html("");
    $(".paso2").hide();
    $(".paso1").show();
  })

  $(".atras-paso2").click(function () {
    $("#zonas_montos").html('')
    $(".ultimo_paso").hide();
    $("#div_calculo_montos").show()
  })

  $(".cerrar-total").click(function () {

    $("#pagina4").addClass("d-none");
    $("#pagina2").removeClass("d-none");
    $("#pagina3").addClass("d-none");
    $("#list_proveedores").html("");
    $("#nombre_lab").val("");
    $("#list_grupos").html('');
    $("#list_grupos_selected").html('')
    $("#info_list_grupos_selected").html('');
    $("#crecimiento").val("");
    $(".paso1").hide();
    $(".paso2").hide();
    $(".paso3").hide();
    $(".ultimo_paso").hide();
    $("#zonas_montos").html('');
    proveedores_mes = [];
  })

  $("#guardar_proveedores").click(async function (e) {
    e.preventDefault();
    try {
      showLoadingSwalAlert2('<i class="fa-solid fa-cloud-arrow-up fa-bounce"></i> Guardando los datos', false)

      let data_send = {
        link: '../models/ConvencionProveedor.php',
        op: 'I_PROV',
        descripcion: $("#titulo").val(),
        oficina_ventas: $("#oficina_creacion").val(),
        fecha_inicio: $("#fecha_inicio").val(),
        fecha_final: $("#fecha_final").val(),
        detalle: [],
        id_prov_mes: isNaN(parseInt($("#id_prov_mes").val())) ? 0 : $("#id_prov_mes").val()
      };

      let nombres = proveedores_mes.map(function (proveedor) {
        return proveedor.nombre;
      });

      nombres.sort();

      if ($("#zonas_montos").html() != '') {
        filaMonto = 3;
        nombres.forEach(clave => {

          $("#miTabla tbody tr").each(function () {

            zona = $.trim($(this).find("td").eq(0).html().split("-")[0]);
            monto = unformatNum($(this).find("td").eq(filaMonto).find("input").val())
            grupos = proveedores_mes.filter(item => item.nombre == clave);

            if (monto > 0) {
              data_send.detalle.push({
                nombre_grupo: grupos[0].nombre,
                zona,
                grupos: grupos[0].grupos,
                cuota: grupos[0].cuota,
                monto
              })
            }

          });

          filaMonto = filaMonto + 3;

        }); //nombres.forEach(clave=>{

        data_send.detalle = JSON.stringify(data_send.detalle);

        resp = await enviarPeticion(data_send);
        console.log({
          resp
        })
        dissminSwal();

        if (!resp.ok) {
          Swal.fire("Error", resp.mensaje, "error");
          return;
        }
        Swal.fire("Ok", "Registros guardados correctamente", "success");
        limpiarDocument();
        listarProveedorMes('', $("#filter_oficina").val(), $("#filter_fecha_inicio").val(), $("#filter_fecha_final").val())
      }
    } catch (e) {
      console.error(e)
      dissminSwal();
    }

  })


  $("#calcular_montos").click(function () {

    crecimiento = parseFloat($("#crecimiento").val())
    /*
    if (crecimiento == 0 || isNaN(crecimiento)) {
      Swal.fire("Error", "Debe digitar el porcentaje de crecimiento", "warning");
      $("#crecimiento").focus();
      return;
    }
*/
    calcularMontos();
  })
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
    paginas = ['pagina2', 'pagina3', 'pagina4']
    pagActual = '';
    paginas.forEach(pag => {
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

  })
})
