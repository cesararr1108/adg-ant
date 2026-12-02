// Helper para mostrar alertas custom
function mostrarAlertaCustom(titulo, mensaje, tipo = 'success', callback = null) {
  $("#alert_title").text(titulo);
  $("#alert_text").text(mensaje);
  
  const icon = $("#alert_icon");
  const iconCont = $("#alert_icon_container");
  const btn = $("#btn_accept_alert");
  
  if (tipo === 'success') {
    icon.attr('class', 'bi bi-check-circle text-4xl text-emerald-500');
    iconCont.attr('class', 'mx-auto flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 mb-4');
    btn.attr('class', 'w-full px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg text-sm transition-colors shadow-sm shadow-emerald-600/20');
  } else {
    icon.attr('class', 'bi bi-x-circle text-4xl text-red-500');
    iconCont.attr('class', 'mx-auto flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4');
    btn.attr('class', 'w-full px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg text-sm transition-colors shadow-sm shadow-red-600/20');
  }

  $("#alert_modal").css('display', 'flex');
  setTimeout(() => $("#alert_modal_content").removeClass('scale-95').addClass('scale-100'), 10);

  $("#btn_accept_alert").off('click').on('click', function() {
    $("#alert_modal_content").removeClass('scale-100').addClass('scale-95');
    setTimeout(() => {
      $("#alert_modal").hide();
      if (callback) callback();
    }, 150);
  });
}

const abrirGestion = async (codigo_sap, id, estado, valor_total = 0, valor_facturado = 0, mostrarGestion = true) => {
  // Mostrar u ocultar panel de Estado/Respuesta según el contexto
  if (mostrarGestion) {
    $("#panel-gestion").show();
    $("#actualizar_estado").show();
  } else {
    $("#panel-gestion").hide();
    $("#actualizar_estado").hide();
  }
  datosTercero(codigo_sap, id, estado, valor_total, valor_facturado);
  abrirModal();
}


const nota_documento = async (numero_documento, ob) => {

  try {
    const nota = $(ob).val();

    resp = await enviarPeticion({
      link: '../models/SolicitudesDesbloqueoPedidos.php',
      op: 'nota_documento_cartera',
      numero_documento,
      nota
    });
    console.log({
      resp
    })

    if (!resp.ok) {
      Swal.fire("Error", "Se genero un error", "error")
      $(ob).val("");
      return;
    }
  } catch (e) {
    console.error(e)
  }

}

const pendientes = async (estado, oficina_ventas) => {

  try {


    data = {
      link: '../models/SolicitudesDesbloqueoPedidos.php',
      op: 'listar',
      estado,
      oficina_ventas,
      numero_pedido: $("#numero_pedido").val()
    }

    LoadImg("Cargando solicitudes pendientes...");

    $("#pendientes").html(`<div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando </span>
           </div></div>`);

    resp = await enviarPeticion(data);

    UnloadImg();

    if (resp.length == 0) {
      $("#pendientes").html(`
            <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                No se encontrarón resultados!
            </div>

            `);
      return;
    }

    tabla = `   <div class="card tabla-estilo-wrapper">
                <table class="tabla-estilo ">
                <thead class="sticky-top">
                    <tr>
                        <th colspan="14"><i class="bi bi-calendar me-2"></i>  SOLICITUDES PENDIENTES <span>| HOY</span></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th>OFICINA</th>
                        <th>FECHA</th>
                        <th>HORA</th>
                        <th>ZONA </th>
                        <th>VENDEDOR</th>
                        <th>TELEVENDEDOR</th>
                        <th>SAP</th>
                        <th>CLIENTE</th>
                        <th>#PEDIDO</th>
                        <th>VALOR PEDIDO</th>
                        <th>OBSERVACIONES</th>
                        <th>ESTADO</th>
                        <th>GESTIÓN</th>
                    </tr>
                </thead>`

    resp.forEach((element, index) => {

      estado = '';

      switch (element.estado) {
        case "0":
          estado = '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#fef08a;color:#a16207;font-size:.7rem;font-weight:800;border:1.5px solid #fbbf24;">P</span>';
          break;
        case "1":
          estado = '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#e0f2fe;color:#0369a1;font-size:.7rem;font-weight:800;border:1.5px solid #7dd3fc;">V</span>';
          break;
        case "2":
          estado = '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#fee2e2;color:#b91c1c;font-size:.7rem;font-weight:800;border:1.5px solid #fca5a5;">R</span>';
          break;
        case "3":
          estado = '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:.7rem;font-weight:800;border:1.5px solid #86efac;">A</span>';
          break;
      }

      tabla += `<tr>
                <td>${(index+1)}</td>
                <td>${element.oficina_ventas}</td>
                <td>${element.fecha}</td>
                <td>${element.hora}</td>
                <td>${element.zona}</td>
                <td>${element.vendedor}</td>
                <td>${element.televendedor}</td>
                <td>${element.codigo_sap}</td>
                <td>${element.cliente}</td>
                <td>${element.numero}</td>
                <td>${formatNum(element.valor_pedido,'$')}</td>
                <td>${element.observacion}</td>
                <td class="text-center">${estado}</td>
                <td class="text-center"><button style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#0e7490,#164e63);color:white;border:none;cursor:pointer;transition:opacity .15s;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'" onclick="abrirGestion('${element.codigo_sap}',${element.id},'${element.estado}', ${element.valor_pedido || 0}, ${element.valor_facturado || 0})"><i class="fa-regular fa-paper-plane" style="font-size:.75rem;"></i></button></td>
            </tr>`
    });

    tabla += `</table></div>`

    $("#pendientes").html(tabla);
  } catch (e) {
    UnloadImg();
    console.error(e)
    $("#pendientes").html(`
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Error al generar la información!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        `);
  }
}


const datosTercero = async (codigo_sap, id, estado, valor_total_row = 0, valor_facturado_row = 0) => {

  try {
    limpiar();
    $("#id_sol").html(id);

    datosSol = await enviarPeticion({
      link: '../models/SolicitudesDesbloqueoPedidos.php',
      op: 'datos_sol',
      id
    });

    console.log("Datos Solicitud:", datosSol);

    if (!datosSol || datosSol.length == 0) {
      console.warn("No se encontraron datos detallados para esta solicitud (ID posiblemente nulo)");
      $("#valor_total_modal").html(formatNum(valor_total_row, '$'));
      $("#valor_facturado_modal").html(formatNum(valor_facturado_row, '$'));
    } else {
      $("#valor_total_modal").html(formatNum(datosSol[0].VALOR_PEDIDO || 0, '$'));
      $("#valor_facturado_modal").html(formatNum(datosSol[0].VALOR_FACTURADO || 0, '$'));

      // Usar el estado real de la BD como fuente de verdad
      const estadoReal = String(datosSol[0].ESTADO ?? estado ?? '0');
      $("#estado_final").val(estadoReal);

      const finalizado = (estadoReal === '2' || estadoReal === '3');
      $("#estado_final").prop('disabled', finalizado);
      $("#respuesta").prop('disabled', finalizado)
        .attr('placeholder', finalizado ? 'Solicitud finalizada — no se puede modificar' : 'Escriba la respuesta...');
      $("#actualizar_estado").prop('disabled', finalizado)
        .css('opacity', finalizado ? '0.45' : '1')
        .css('cursor', finalizado ? 'not-allowed' : 'pointer');
    }

    //datos del tercero 
    $(".loading_info").html(`<div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div></div>       
        `);


    tercero = await enviarPeticion({
      link: '../models/SolicitudesDesbloqueoPedidos.php',
      op: 'info',
      codigo_sap
    });

    console.log("Datos Tercero (info):", tercero);

    if (tercero.length == 0) {
      console.warn("No se encontró información básica para el tercero:", codigo_sap);
      $("#msj_error").html(`
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                 No se encontraron datos básicos del cliente!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            `).removeClass("d-none");
      return;
    }
    tercero.forEach(item => {
      $("#codigo_sap").html(item.CODIGO_SAP);
      $("#nit").html(item.NIT)
      $("#nombres").html(item.NOMBRES)
      $("#razon").html(item.RAZON_COMERCIAL)
      $("#cupo").html(formatNum(item.CUPO_CREDITO, '$'));
    })

	    const anioActual = parseInt($("#anio").val());
    const anioInicio = 2017;
    const promesas = [];

    LoadImg(`Consultando cartera (${anioInicio} - ${anioActual})...`);

    // Generar promesas de peticiones desde 2017 hasta el año actual
    for (let anio = anioInicio; anio <= anioActual; anio++) {
      promesas.push(enviarPeticion({
        link: "../models/CRM.php",
        op: 'B_CARTERA',
        codigo: codigo_sap,
        org: $("#Ses_org").val(),
        DepId: $("#Ses_dpto").val(),
        tipo: 'S',
        anio: anio
      }));
    }

    // Ejecutar todas en paralelo
    const resultados = await Promise.all(promesas);

    // Combinar y aplanar resultados (resp)
    const resp = resultados.flat().filter(item => item !== null && typeof item === 'object');

    console.log(`Cartera Combinada (${anioInicio}-${anioActual}):`, resp);

    UnloadImg();

    if (resp.length == 0) {
      $("#msj_error").html(`
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                 No se encontraron resultados!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            `);
      return;
    }

    cartera_total = Object.values(resp).reduce((t, n) => t + parseFloat(n.IMPORTE), 0);
    cart_vencida = resp.filter(item => item.DEMORA > 0)
    valor_cartera_vencida = Object.values(cart_vencida).reduce((t, n) => t + parseFloat(n.IMPORTE), 0);

    table_fact = `<div class='card tabla-estilo-wrapper' style='max-height: 70vh'>
                    <table class="tabla-estilo">
                          <thead class="sticky-top">
                              <tr>
                                  <th class="text-center">Documento</th>
                                  <th class="text-center">Referencia</th>
                                  <th class="text-center">Clase</th>
                                  <th class="text-center">Fecha base</th>
                                  <th class="text-center">Fecha pago</th>
                                  <th class="text-center">Demora</th>
                                  <th class="text-center">Importe</th>
                                  <th class="text-center">Nota</th>
                              </tr>
                          </thead>
                      <tbody>`
                      resp.forEach(item => {
                        let demoraStyle = 'background-color: #d4edda !important; color: #155724 !important; font-weight: bold !important;';


                        if (item.DEMORA > 0) {
                          demoraStyle = 'background-color: #f8d7da !important; color: #721c24 !important; font-weight: bold !important;';
                        }

                        table_fact += `<tr>
                                  <td class="text-center">${item.NUMERO_DOCUMENTO}</td>
                                  <td class="text-center">${item.REFERENCIA}</td>
                                  <td class="text-center">${item.CLASE_DOCUMENTO}</td>
                                  <td class="text-center">${item.FECHA_BASE}</td>
                                  <td class="text-center">${item.FECHA_PAGO}</td>
                                  <td style="${demoraStyle}">${item.DEMORA}</td>
                                  <td class="text-center"><b>${formatNum(item.IMPORTE,'$')}</b></td>`

                        if (estado == '') {
                          table_fact += `<td class="text-center">${item.NOTA}</td>`;
                        } else {
                          table_fact += `
                                                  <td><textarea class="form-control" rows="3"onblur="nota_documento('${item.NUMERO_DOCUMENTO}',this)" >${item.NOTA}</textarea></td>
                                              `
                        }

                        table_fact += `</tr>`
                      });

    table_fact += `</tbody></table></div>`


    await $("#list_facturas").html(table_fact);

    $("#cartera_actual").html(formatNum(cartera_total, '$'));
    $("#saldo_vencido").html(formatNum(valor_cartera_vencida, '$'));

  } catch (e) {
    UnloadImg();
    console.error(e)
    $("#list_coincidencias").html(`
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Error al general los datos
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
            `);
  }

}

const zonas = async () => {
  const data = {
    link: '../models/SolicitudesDesbloqueoPedidos.php',
    op: 'ZONAS'
  }

  resp = await enviarPeticion(data);

  rnuevo = resp.filter(item => item.zona_ventas.substring(0, 2) == $("#Ses_oficina").val().substring(0, 2))

  p = `<option value="" selected>Todas</option>`
  rnuevo.forEach(item => {
    p += `<option value="${item.zona_ventas}">${item.zona_ventas}-${item.zona_descripcion}</option>`
  })
  $("#zonas_ventas,#hist_zonas_ventas").html(p);
}


const limpiar = () => {

  $("#bandera_estado").html('');
  $("#id_sol").html('')
  $("#nit").html('')
  $("#nombres").html('')
  $("#razon").html('')
  $("#codigo_sap").html('')
  $("#cupo").html('')
  $("#cartera_actual").html('')
  $("#saldo_vencido").html('')
  $("#list_facturas").html('')
  $("#list_coincidencias").html('')
  $("#estado_final").val('0')
  $("#respuesta").val('')

}

$(async function () {
  //  await zonas();
  ;

  Oficinas = await enviarPeticion({
    link: "../models/Usuarios.php",
    op: "18"
  });

  var sesRol = $("#Ses_rol").val();
  var sesOficina = $("#Ses_oficina").val();
  var nuevasOfi = [];

   if(sesRol == '17' || sesRol == '72') {
    var primerDigito = sesOficina.substring(0, 1);
    
    if(primerDigito == '1') {
       nuevasOfi = Oficinas.filter(item => item.OFICINA_VENTAS == '1100' || item.OFICINA_VENTAS == '1200');
    } else if(primerDigito == '2') {
       nuevasOfi = Oficinas.filter(item => 
        item.OFICINA_VENTAS == '2100' || 
        item.OFICINA_VENTAS == '2200' || 
        item.OFICINA_VENTAS == '2300' || 
        item.OFICINA_VENTAS == '2400'
      );
    }

  } else {
    // Para otros roles, filtrar por oficina exacta
    nuevasOfi = Oficinas.filter(item => item.OFICINA_VENTAS == sesOficina);
  }
  p = ''

  nuevasOfi.forEach(item => {
    p += `<option value="${item.OFICINA_VENTAS}">${item.OFICINA_VENTAS}</option>`
  })

  $("#oficina_ventas, #hist_oficina_ventas, #hist_oficina_ventas_zpic").html(p);
  await pendientes('', $("#oficina_ventas").val())
  $("#consultar").click(async function () {
    await pendientes($("#estado").val(), $("#oficina_ventas").val());
  })

  $("#actualizar_estado").click(function () {
    try {
      // 1. Mostrar modal de confirmación custom
      const estadoTexto = $("#estado_final option:selected").text();
      $("#confirm_title").text(`¿Pasar a estado ${estadoTexto}?`);
      $("#confirm_modal").css('display', 'flex');
      
      // Animación de entrada
      setTimeout(() => {
        $("#confirm_modal_content").removeClass('scale-95').addClass('scale-100');
      }, 10);

      // 2. Limpiar eventos previos para evitar ejecuciones múltiples
      $("#btn_cancel_confirm, #btn_accept_confirm").off('click');

      // 3. Manejador Cancelar
      $("#btn_cancel_confirm").click(function() {
        $("#confirm_modal_content").removeClass('scale-100').addClass('scale-95');
        setTimeout(() => $("#confirm_modal").hide(), 150);
      });

      // 4. Manejador Aceptar
      $("#btn_accept_confirm").click(async function() {
        // Cerrar confirmación de inmediato
        $("#confirm_modal_content").removeClass('scale-100').addClass('scale-95');
        setTimeout(() => $("#confirm_modal").hide(), 150);

        try {
          const resp = await enviarPeticion({
            link: '../models/SolicitudesDesbloqueoPedidos.php',
            op: 'actualziar_estado', // Mantenemos el typo original del backend
            id: $.trim($("#id_sol").html()),
            respuesta: $("#respuesta").val(),
            estado: $("#estado_final").val()
          });

          if (!resp.ok) {
            mostrarAlertaCustom("Error", resp.mensaje, "error");
            return;
          }

          mostrarAlertaCustom("Actualizado", resp.mensaje, "success", () => {
            cerrarModal(); 
            limpiar();
            pendientes('', $("#oficina_ventas").val());
          });

        } catch (e) {
          mostrarAlertaCustom("Error", "Ha ocurrido un error al actualizar el estado", "error");
          console.error(e);
        }
      });

    } catch (e) {
      mostrarAlertaCustom("Error", "Ha ocurrido un error interno en la aplicacion", "error");
      console.error(e);
    }

  })

  $("#estado_final").change(function () {
    console.log({
      bandera: $("#bandera_estado").hasClass("bg-info"),
      estado: $(this).val()
    })
    if ($("#bandera_estado").hasClass("bg-info")
      || $("#bandera_estado").hasClass("bg-danger")
      || $("#bandera_estado").hasClass("bg-success")
    ) {
      if ($(this).val() == '0') {
        Swal.fire("Ups", "No se puede volver asignar este esado", "warning");

        if ($("#bandera_estado").hasClass("bg-info")) {
          $(this).val('1')
        } else if ($("#bandera_estado").hasClass("bg-danger")) {
          $(this).val('2')
        } else if ($("#bandera_estado").hasClass("bg-success")) {
          $(this).val('3')
        }
      }
      return;
    }

    if ($(this).val() != '0') {
      $("#respuesta").attr("readonly", false)
    } else {
      $("#respuesta").attr("readonly", true)
    }
  })

  $("#hist_consultar").click(async function () {

    try {
      data = {
        link: '../models/SolicitudesDesbloqueoPedidos.php',
        op: 'listar',
        fecha_ini: $("#hist_fecha_ini").val(),
        fecha_fin: $("#hist_fecha_fin").val(),
        oficina_ventas: $("#hist_oficina_ventas").val(),
        estado: $("#hist_estado").val(),
        numero_pedido: $("#numero_pedido").val(),
        historia: true
      }

      LoadImg("Consultando historial...");

      resp = await enviarPeticion(data);

      console.log(resp)

      UnloadImg(); 

      if (resp.length == 0) {
        $("#historial").html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    No se encontraron resultados
                </div>
                `);
        return;
      }

      tabla = `<div class=' card tabla-estilo-wrapper' style='max-height: 70vh'>
                <table class="tabla-estilo ">
                <thead class="sticky-top">
                <tr>
                    <th>FECHA SOL</th>
                    <th>HORA SOL</th>
                    <th>SOLICITANTE</th>
                    <th>ZONA</th>
                    <th>PEDIDO</th>
                    <th>VALOR PEDIDO</th>
                    <th>OBSERVACION</th>
                    <th>FECHA INICIO GESTION</th>
                    <th>FECHA FIN GESTION</th>
                    <th>USUARIO GESTION</th>
                    <th>ESTADO FINAL</th>
                    <th>RESPUESTA</th>
                    <th>GESTION</th>
                </tr>
            </thead>
            <tbody>`
      resp.forEach(item => {

        switch (item.estado) {
          case "0":
            estado = '<span style="display:inline-block;padding:2px 9px;border-radius:999px;font-size:.7rem;font-weight:700;background:#fef08a;color:#a16207;border:1.5px solid #fbbf24;">Solicitado</span>';
            break;
          case "1":
            estado = '<span style="display:inline-block;padding:2px 9px;border-radius:999px;font-size:.7rem;font-weight:700;background:#e0f2fe;color:#0369a1;border:1.5px solid #7dd3fc;">Validación</span>';
            break;
          case "2":
            estado = '<span style="display:inline-block;padding:2px 9px;border-radius:999px;font-size:.7rem;font-weight:700;background:#fee2e2;color:#b91c1c;border:1.5px solid #fca5a5;">Rechazada</span>';
            break;
          case "3":
            estado = '<span style="display:inline-block;padding:2px 9px;border-radius:999px;font-size:.7rem;font-weight:700;background:#dcfce7;color:#15803d;border:1.5px solid #86efac;">Aprobado</span>';
            break;
        }
        tabla += `<tr>
                    <td>${item.fecha_sol}</td>
                    <td>${item.hora}</td>
                    <td>${item.usuario_sol}</td>
                    <td>${item.zona}</td>
                    <td>${item.numero}</td>
                    <td>${item.valor_pedido}</td>
                    <td>${item.observacion}</td>
                    <td>${item.fecha_ini_gestion}</td>
                    <td>${item.fecha_fin_gestion}</td>
                    <td>${item.usuario_gestion}</td>
                    <td>${estado}</td>
                    <td>${item.respuesta}</td>
                    <td class="text-center"><button style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#0e7490,#164e63);color:white;border:none;cursor:pointer;transition:opacity .15s;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'" onclick="abrirGestion('${item.codigo_sap}',${item.id},'')" title="Ver gestión"><i class="fa-regular fa-paper-plane" style="font-size:.75rem;"></i></button></td>
                </tr>`
      })
      tabla += `</tbody></table></div>`
      $("#historial").html(tabla)
    } catch (e) {
      UnloadImg();
      console.error(e)
      Swal.fire("Error", "Se genero un error en el sistema", "error")
    }
  })
});

function LoadImg(texto) {
  const html =
    `<img src="../resources/icons/preloader.gif" style="width:500px;height:300px;object-fit:contain;" />` +
    `<span style="color:#fff;font-size:.85rem;font-weight:500;letter-spacing:.03em;margin-top:.25rem;">${texto}</span>`;
  $(".centrado-porcentual").html(html).css('display', 'flex');
  $(".form-control").attr("disabled", true);
  $("#Bloquear").hide(); // El overlay nuevo ya cubre toda la pantalla
}

function UnloadImg() {
  $(".centrado-porcentual").hide();
  $(".form-control").attr("disabled", false);
}

/* CONSOLIDADO DE VENTAS EN EVENTOS, IMPLEMENTACION POR JHON GRANADOS */

const cargarEventos = async () => {
  try {
    const data = {

      link: '../models/SolicitudesDesbloqueoPedidos.php',
      op: 'CARGAR_EVENTOS'
    }

    const resp = await enviarPeticion(data);

    let options = `<option value="">Seleccione un evento</option>`;
    
    if(resp.length > 0){
        resp.forEach(item => {
            options += `<option value="${item.ID}">${item.NOMBRE}</option>`;
        });
    }

    $("#evento_comercial").html(options);

  } catch (e) {
    console.error(e);
    Swal.fire("Error", "Error al cargar los eventos comerciales", "error");
  }
}

$(document).ready(function() {
    cargarEventos();
});
/* CONSOLIDADO DE VENTAS EN EVENTOS, IMPLEMENTACION POR JHON GRANADOS */
$("#hist_consultar_eventos").click(async function () {
  try {
    let estado = $("#hist_estado_eventos").val();
    const oficina_ventas = $("#hist_oficina_ventas_zpic").val();
    const evento_id = $("#evento_comercial").val();

    if (evento_id == "" || evento_id == null) {
      Swal.fire("Atención", "Debe seleccionar un evento comercial antes de consultar.", "warning");
      return;
    }

    if (!window.isRealTimeSearch) {
        LoadImg("Consultando");
    } else {
        // En búsqueda en tiempo real, mostramos algo sutil en el contenedor de la tabla
        $("#historial_eventos").html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                <span class="ms-2 text-muted" style="font-size:0.85rem;">Buscando...</span>
            </div>
        `);
    }
    
    // Reseteamos bandera para la siguiente vez
    const realTimeActive = window.isRealTimeSearch;
    window.isRealTimeSearch = false;

    // DEBUG: Verificar si el elemento existe y tiene valor
    console.log("Input Search found:", $("#hist_buscar_avanzada").length);
    console.log("Input Search value:", $("#hist_buscar_avanzada").val());

    const data = {
      link: '../models/SolicitudesDesbloqueoPedidos.php',
      op: 'listar_zpic',
      estado: estado || "", // Aseguramos que no vaya undefined
      oficina_ventas,
      evento_id,
      buscar_avanzada: $("#hist_buscar_avanzada").val()
    }

    console.log("Datos enviados a filtrar:", data);

    resp = await enviarPeticion(data);

    if (!realTimeActive) UnloadImg();

    console.log("Respuesta del servidor:", resp);

    if (resp.length == 0) {
      $("#historial_eventos").html(`
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                  No se encontraron resultados!
            </div>       
                `);
      return;
    }

    tabla = `<div class="tabla-estilo-wrapper" style="max-height:75vh;">
               <table id="tabla_eventos" class="tabla-estilo" style="width:100%;">
               <thead>
                   <tr>
                       <th class="text-center">OFICINA</th>
                       <th><i class="bi bi-person me-1"></i>NOMBRE</th>
                       <th class="text-center">SAP</th>
                       <th class="text-center">NIT</th>
                       <th>RAZÓN SOCIAL</th>
                       <th>VENDEDOR</th>
                       <th class="text-end" style="color:#0369a1;">VALOR TOTAL</th>
                       <th class="text-end" style="color:#15803d;">VALOR FACT.</th>
                       <th class="text-center">%</th>
                       <th class="text-end">CUPO</th>
                       <th class="text-end">CARTERA</th>
                       <th class="text-end">MORA</th>
                       <th>OBSERVACIONES</th>
                       <th class="text-center">ACCIÓN</th>
                   </tr>
               </thead>
             <tbody>`;
    resp.forEach((item, index) => {
      const pct = item.VALOR_TOTAL > 0 ? (item.VALOR_FACTURADO * 100) / item.VALOR_TOTAL : 0;
      const pctText = pct.toFixed(1) + '%';
      let pctBadge;
      if (pct >= 90) {
        pctBadge = `<span style="display:inline-block;padding:2px 7px;border-radius:999px;font-size:.7rem;font-weight:700;background:#dcfce7;color:#15803d;">${pctText}</span>`;
      } else if (pct >= 60) {
        pctBadge = `<span style="display:inline-block;padding:2px 7px;border-radius:999px;font-size:.7rem;font-weight:700;background:#fef9c3;color:#a16207;">${pctText}</span>`;
      } else {
        pctBadge = `<span style="display:inline-block;padding:2px 7px;border-radius:999px;font-size:.7rem;font-weight:700;background:#fee2e2;color:#b91c1c;">${pctText}</span>`;
      }

      const mora = parseFloat(item.MORA);
      const moraColor = mora < 0 ? '#dc2626' : '#15803d';

      tabla += `<tr>
                    <td class="text-center"><span style="display:inline-block;padding:1px 8px;border-radius:6px;font-size:.7rem;font-weight:600;background:#f1f5f9;color:#475569;">${item.OFICINA_VENTAS}</span></td>
                    <td style="font-weight:500;color:#1e293b;">${item.NOMBRE_CLIENTE}</td>
                    <td class="text-center" style="color:#6366f1;font-weight:600;font-family:monospace;">${item.CODIGO_CLIENTE}</td>
                    <td class="text-center" style="font-family:monospace;color:#64748b;">${item.NIT_CLIENTE}</td>
                    <td style="color:#374151;">${item.RAZON_CLIENTE}</td>
                    <td style="color:#64748b;">${item.NOMBRE_VENDEDOR}</td>
                    <td class="text-end" style="font-weight:600;color:#0369a1;">${formatNum(item.VALOR_TOTAL, '$')}</td>
                    <td class="text-end" style="font-weight:600;color:#15803d;">${formatNum(item.VALOR_FACTURADO, '$')}</td>
                    <td class="text-center">${pctBadge}</td>
                    <td class="text-end" style="color:#475569;">${formatNum(item.CUPO, '$')}</td>
                    <td class="text-end" style="color:#475569;">${formatNum(item.CARTERA, '$')}</td>
                    <td class="text-end" style="font-weight:600;color:${moraColor};">${formatNum(item.MORA, '$')}</td>
                    <td style="padding:4px 8px;"><input type="text" class="form-control form-control-sm obs-input" style="min-width:140px;font-size:.75rem;border-radius:6px;" value="${item.OBSERVACION2 || ''}" data-id="${item.ID}" data-pedido="${item.PEDIDO_ADG}" placeholder="..."></td>
                    <td class="text-center">
                      <button style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#0e7490,#164e63);color:white;border:none;cursor:pointer;transition:opacity .15s;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'" onclick="abrirGestion('${item.CODIGO_CLIENTE}',${item.ID || "''"  },'','${item.VALOR_TOTAL}','${item.VALOR_FACTURADO}', false)" title="Ver gestión">
                        <i class="bi bi-eye-fill" style="font-size:.75rem;"></i>
                      </button>
                    </td>
                </tr>`;
    });
    tabla += `</tbody></table></div>`;
    
    // Destruir instancia previa si existe
    if ($.fn.DataTable.isDataTable('#tabla_eventos')) {
        $('#tabla_eventos').DataTable().destroy();
    }

    $("#historial_eventos").html(tabla);

    // Inicializar DataTable
    $('#tabla_eventos').DataTable({
        paging: false,
        searching: false,
        ordering: true,
        info: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="bi bi-file-earmark-excel-fill me-1"></i> Exportar a Excel',
                className: 'btn-export-excel',
                title: 'Reporte_Solicitudes_Eventos_' + new Date().toLocaleDateString()
            }
        ],
        scrollX: true,
        scrollCollapse: true,
        columnDefs: [
            { orderable: false, targets: [12, 13] } // Obs y Acción no ordenables
        ]
    });

    // Event listener para auto-guardar observaciones
    $(".obs-input").on("change", async function() {
        const input = $(this);
        const id = input.data("id");
        const pedido = input.data("pedido");
        const observacion = input.val();

        input.addClass("border-warning"); // Indicador de "guardando"

        try {
            const data = {
                link: '../models/SolicitudesDesbloqueoPedidos.php',
                op: 'guardar_observacion',
                id: id,
                pedido: pedido,
                observacion: observacion
            };
            const resp = await enviarPeticion(data);
            if (resp.ok) {
                input.removeClass("border-warning").addClass("border-success");
                setTimeout(() => input.removeClass("border-success"), 2000);
            } else {
                input.removeClass("border-warning").addClass("border-danger");
                Swal.fire("Error", "No se pudo guardar la nota", "error");
            }
        } catch (e) {
            console.error(e);
            input.removeClass("border-warning").addClass("border-danger");
        }
    });

  } catch (e) {
    if (!window.isRealTimeSearch) UnloadImg();
    console.error(e)
    Swal.fire("Error", "Se genero un error en el sistema", "error")
  }
});

/* FUNCIONES DE COPIA, IMPLEMENTACION POR JHON GRANADOS */

const copiarTexto = (elementoId, etiqueta) => {
  const texto = $.trim($(`#${elementoId}`).text());
  if (texto === "") {
    Swal.fire("Ups", "No hay información para copiar", "warning");
    return;
  }

  navigator.clipboard.writeText(texto).then(() => {
    Swal.fire({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 2000,
      icon: 'success',
      title: `${etiqueta} copiado!`
    });
  }).catch(err => {
    console.error('Error al copiar: ', err);
  });
};

const copiarTodoCliente = () => {
  let info = "DATOS DEL CLIENTE\n";
  info += `NIT: ${$.trim($("#nit").text())}\n`;
  info += `Código sap: ${$.trim($("#codigo_sap").text())}\n`;
  info += `NOMBRES: ${$.trim($("#nombres").text())}\n`;
  info += `RAZÓN COMERCIAL: ${$.trim($("#razon").text())}\n`;
  info += `CUPO: ${$.trim($("#cupo").text())}\n`;
  info += `CARTERA ACTUAL: ${$.trim($("#cartera_actual").text())}\n`;
  info += `SALDO VENCIDO: ${$.trim($("#saldo_vencido").text())}\n`;
  info += `VALOR TOTAL: ${$.trim($("#valor_total_modal").text())}\n`;
  info += `VALOR FACTURADO: ${$.trim($("#valor_facturado_modal").text())}`;

  navigator.clipboard.writeText(info).then(() => {
    Swal.fire({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000,
      icon: 'success',
      title: "Toda la información ha sido copiada!"
    });
  }).catch(err => {
    console.error('Error al copiar todo: ', err);
  });
};
/* EVENTOS DE TECLADO Y BÚSQUEDA EN TIEMPO REAL */
window.currentSearchId = 0;
let searchTimer;
$(document).on("input", "#hist_buscar_avanzada", function() {
    const term = $(this).val().trim();
    
    clearTimeout(searchTimer);
    
    if (term.length === 0) {
        // Si está vacío, reseteamos de inmediato (es rápido)
        window.isRealTimeSearch = true;
        $("#hist_consultar_eventos").click();
    } else if (term.length >= 3) {
        searchTimer = setTimeout(() => {
            window.isRealTimeSearch = true;
            $("#hist_consultar_eventos").click();
        }, 400); 
    } else {
        // Si tiene 1 o 2 caracteres, no buscamos pero avisamos al usuario o limpiamos resultados obsoletos
        $("#historial_eventos").html(`
            <div class="alert alert-info m-3" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                Escriba al menos 3 caracteres para buscar...
            </div>
        `);
    }
});

$(document).on("keydown", "#hist_buscar_avanzada", function(e) {
    if (e.which == 13 || e.keyCode == 13) {
        e.preventDefault();
        const term = $(this).val().trim();
        if (term.length >= 3 || term.length === 0) {
            clearTimeout(searchTimer);
            window.isRealTimeSearch = false; 
            $("#hist_consultar_eventos").click();
        }
    }
});
