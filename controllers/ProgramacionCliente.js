// JavaScript Document
//FUNCIONES PARA MONTAR EVIDENCIAS DW WP
// JavaScript Document
//
var Excepciones = ['43', '23358'];
urlProg = "../models/ProgramacionCliente.php";


const PrevisualizarImagen = (pasteEvent, callback) => {

  if (pasteEvent.clipboardData == false) {
    if (typeof (callback) == "function") {
      callback(undefined);
    }
  };

  var items = pasteEvent.clipboardData.items;

  if (items == undefined) {
    if (typeof (callback) == "function") {
      callback(undefined);
    }
  };

  for (var i = 0; i < items.length; i++) {
    // Skip content if not image
    if (items[i].type.indexOf("image") == -1) continue;
    // Retrieve image on clipboard as blob
    var blob = items[i].getAsFile();

    if (typeof (callback) == "function") {
      callback(blob);
    }
  }
}


//FUNCION QUE PEGA UNA IMAGEN COPIADA EN EL PORTAPAPELES CON CANVAS

const pasteClipboard = (e, id) => {

  PrevisualizarImagen(e, function (imageBlob) {
    // If there's an image, display it in the canvas
    if (imageBlob) {
      var canvas = document.getElementById(id);
      var ctx = canvas.getContext('2d');

      // Create an image to render the blob on the canvas
      var img = new Image();

      // Once the image loads, render the img on the canvas
      img.onload = function () {
        // Update dimensions of the canvas with the dimensions of the image
        canvas.width = this.width;
        canvas.height = this.height;

        // Draw the image
        ctx.drawImage(img, 0, 0);

        canvas.classList.add("lleno");

      };

      // Crossbrowser support for URL
      var URLObj = window.URL || window.webkitURL;

      // Creates a DOMString containing a URL representing the object given in the parameter
      // namely the original Blob
      img.src = URLObj.createObjectURL(imageBlob);
    }
  });

}


function DescargarFtp(idx) {


  id = $("#g_vis_id").val();
  id_usuario = $("#idUser").val();
  archivo = "evidencia_whatsapp_" + id + "_" + id_usuario + "-" + idx + ".png";

  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: "descargar_evidencia",
      archivo: archivo
    }),
    dataType: "html",
    async: false,
    beforeSend: function () {

    },
    success: function (data) {

      var a = document.createElement('a');

      a.download = 'https://app.pwmultiroma.com/web/evidencias_gestion_programacion/' + archivo;
      a.target = '_blank';
      a.href = 'https://app.pwmultiroma.com/web/evidencias_gestion_programacion/' + archivo;
      a.click();

    }
  }).fail(function (data) {
    console.error(data);
  });

}


//OBTIENE EL CONEXTO DE UN CAVAS
const getContextCanvas = (id) => {

  canvas = document.getElementById(id);
  return canvas.getContext('2d');
}

const deleteConextoCanvas = (idx) => {

  canvas = document.getElementById("evidencia" + idx);
  let contexto = canvas.getContext('2d');
  contexto.clearRect(0, 0, canvas.width, canvas.height);
  canvas.classList.remove("lleno");
  //e.preventDefault();
}

//sube al servidor una imagen al servidor 
const ServiceUploadFiles = (data) => {

  return new Promise((resolve, reject) => {


    $.ajax({
      url: data.url,
      global: false,
      type: "POST",
      data: ({
        op: data.op,
        imagen: data.imagen,
        id_gestion: data.id_gestion,
        idx: data.idx
      }),
      dataType: "json",
      async: true,
      success: function (data) {
        resolve(data)
      }
    }).fail(function (error) {
      reject(error)
      console.error(error)
    })

  });

}


const guardarEvidencias = async (id, Arrevidencias) => {

  ids = ['evidencia1', 'evidencia2', 'evidencia3'];

  try {

    data = {
      link: urlProg,
      op: 'U_ENV_WP',
      evidencias: Arrevidencias,
      id
    }
    const resp = await enviarPeticion(data);

    ids.forEach((item, idx) => {
      $("#" + item).removeClass("subido").removeClass("lleno");
      $(".botones_acction" + (idx + 1)).hide();
      $(".canvas").show();
      deleteConextoCanvas((idx + 1))
    })


  } catch (e) {
    console.error(e)
  }

}


const eliminarSoporte = async (idx, e) => {

  data = {
    idx,
    link: urlProg,
    op: 'delete_ftp',
    id: $("#g_vis_id").val()
  }

  const resp = await enviarPeticion(data);

  if (resp.ok) {
    $("#evidencia" + idx).removeClass("subido").removeClass("lleno");
    $(".botones_acction" + idx).hide();
    $(".canvas").show();
    deleteConextoCanvas(idx)
  }

}

const subirImagen = async (id, idx) => {

  try {
    const $canvas = document.getElementById(id);
    const img = $canvas.toDataURL("image/png");

    dataReq = {
      imagen: img,
      url: urlProg,
      op: 'subirImgWhatsApp',
      id_gestion: $("#g_vis_id").val(),
      idx
    }

    $("button,a,select,input").prop("disabled", true);
    resp = await ServiceUploadFiles(dataReq)

    if (resp.ok) {

      $(".botones_acction" + idx).show();
      //  $("#evidencia"+idx).hide()
      $(".card_p" + idx).find("canvas").addClass("subido");
    }
    $("button,a,select,input").prop("disabled", false);

  } catch (e) {
    console.error(e)
    $("button,a,select,input").prop("disabled", false)
    $(".card_p" + idx).html('<div class="alert alert-danger"><i class="fa fa-alert"></i>Ha ocurrido un error al guardar esta imagen</div>');
  }


}

const mostrarEvidencias = async (id) => {

  try {

    id_usuario = $("#idUser").val();

    data = {

      link: urlProg,
      op: 'obtener_ftp',
      id
    }

    const resp = await enviarPeticion(data);

    if (resp.length > 0) {

      $("#collapseExample").trigger("click");

      resp.forEach((img) => {
        console.warn(img)
        $(".botones_acction" + img.idx).show();
        $("#evidencia" + img.idx).addClass("subido");
        $("#evidencia" + img.idx).addClass("lleno");
        const imagen = new Image();
        imagen.src = img.img;
        // Dibuja la imagen en el canvas aquí
        const canvas = document.getElementById('evidencia' + img.idx);
        const ctx = canvas.getContext('2d');
        imagen.onload = function () {
          ctx.drawImage(imagen, 0, 0);

          //deleteFileLocal("evidencia_whatsapp_"+id+"_"+id_usuario+"-"+img.idx+".png");
        };
      })

    }
  } catch (e) {
    console.error(e)
  }

}

const deleteFileLocal = async (archivo) => {

  try {
    data = {

      link: urlProg,
      op: 'delete_local',
      archivo: archivo
    }

    const resp = await enviarPeticion(data);


  } catch (e) {
    console.error(e)
  }

}

const horasReprogramarHoy = async () => {

  try {
    const data = {
      op: 'reprogramar_hoy',
      link: urlProg
    }
    const respuesta = await enviarPeticion(data);
    console.log(respuesta)
    let p = '';

    if (respuesta.length > 0) {

      respuesta.forEach(hora => {
        p += `<option value="${hora}">${hora}</option>`
      });
      $("#g_reprogramar_hoy").html(p);
    }
  } catch (e) {
    console.error(e)
  }
}

var mostrarHorarios = false;
var mostrarFecha = false;

//valida que programaciones tiene el cliente y quien la hizo 
const validarProgramacionesClientes = async (codigo_sap, fechas = []) => {


  try {

    if (fechas.length == 0) {
      throw 'No se envio la fecha';
      return;
    }

    const data = {
      op: 'list_programaciones_clientes',
      link: urlProg,
      codigo_sap,
      fecha_ini: fechas[0],
      fecha_fin: fechas[fechas.length - 1]
    }

    const resp = await enviarPeticion(data);

    if (resp.length > 0) {

      let tabla = `<table class="table">
						  <thead>
							<tr>
								<th>#</th>
								<th>Fecha visita</th>
								<th>Usuario</th>
								<th>Rol</th>
								<th>Estado</th>
								<th>Fecha creación</th>
							</tr>
							</thead>`
      resp.forEach((item, index) => {

        if (item.estado_visita == 'C') {
          estado = 'Contactado y gestionado';
        }
        if (item.estado_visita == 'P') {
          estado = 'Pendiente por contactar';
        }
        if (item.estado_visita == 'V') {
          estado = 'Gestionada sin contacto';
        }

        tabla += `<tr>
						<td>${(index+1)}</td>
						<td>${item.fecha_visita}</td>
						<td>${item.usuario}</td>
						<td>${item.rol}</td>
						<td>${estado}</td>
						<td>${item.fecha_programacion}</td>
					</tr>`
      })

      tabla += `</table>`

      $("#list-programaciones-cliente").html(tabla);
      $("#programaciones-cliente").text($("#B_Cliente").val());
      $("#ModalProgramacionesCliente").modal("show");
    }

  } catch (e) {
    console.error(e)
  }


}

const reprogramarHoy = async () => {
  try {

    let tipo = $(".btn-tipo-gestion button.btn-info").text().trim();

    const data = {
      op: 'update_reprogramar_hoy',
      link: urlProg,
      id: $("#g_vis_id").val(),
      hora: $("#g_reprogramar_hoy").val(),
      tipo: tipo,
      nota: $("#g_nota_general").val()
    }
    console.log(data)
    const respuesta = await enviarPeticion(data);

    if (respuesta.ok) {
      Swal.fire("Ok", respuesta.mensaje, "success");
      $("#myModal").modal("hide");
      Consultar();
    } else {
      Swal.fire("Error", respuesta.mensaje, "error");
    }


  } catch (e) {
    Swal.fire("Error", "Error al generar la petición", "error");
    console.error(e)
  }
}

const reprogramarFecha = async () => {
  try {

    let tipo = $(".btn-tipo-gestion button.btn-info").text();

    const data = {
      op: 'update_reprogramar_fecha',
      link: urlProg,
      id: $("#g_vis_id").val(),
      fecha: $("#g_reprogramar_fecha").val(),
      tipo: tipo,
      nota: $("#g_nota_general").val()
    }
    const respuesta = await enviarPeticion(data);

    if (respuesta.ok) {
      Swal.fire("Ok", respuesta.mensaje, "success");
      $("#myModal").modal("hide");
      Consultar();
    } else {
      Swal.fire("Error", respuesta.mensaje, "error");
    }

  } catch (e) {
    console.error(e);
    Swal.fire("Error", "Error al generar la petición", "error");
  }
}

const presupuestoCartera = (codigo_sap) => {
  try {

    $("#p_cartera,#c_cartera").html(`<div class="spinner-border"></div>`);
    enviarPeticion({
        link: urlProg,
        op: 's_presupuesto_cartera',
        codigo_sap
      })
      .then(respuesta => {

        console.error({
          respuesta
        })
        $("#p_cartera,#c_cartera").html(`$0`);
        $("#pcj_cartera").text("0%");

        if (respuesta.length > 0) {

          $("#p_cartera").text(formatNum(respuesta[0].presupuesto, '$'));
          $("#c_cartera").text(formatNum(respuesta[0].recaudo, '$'));

          pcj = 0;

          if (respuesta[0].recaudo > 0) {
            pcj = Math.round(((respuesta[0].recaudo / respuesta[0].presupuesto) * 100) * 100) / 100
          }

          $("#pcj_cartera").text(pcj + "%");
        }
      })
      .catch(e => {
        console.error(e)
      })

  } catch (e) {
    console.error(e)
  }
}

const presupuestoVentas = async (codigo_sap) => {

  try {

    $("#p_ventas,#c_ventas").html(`<div class="spinner-border"></div>`);
    enviarPeticion({
        link: urlProg,
        op: 's_presupuesto_ventas',
        codigo_sap
      })
      .then(respuesta => {

        $("#p_ventas,#c_ventas").html(`$0`);
        $("#pcj_ventas").text("0%");

        if (respuesta.length > 0) {

          console.warn({
            respuesta
          })
          $("#p_ventas").text(formatNum(respuesta[0].presupuesto, '$'));
          $("#c_ventas").text(formatNum(respuesta[0].ejecutado, '$'));

          pcj = 0;

          if (respuesta[0].ejecutado > 0) {
            pcj = Math.round(((respuesta[0].ejecutado / respuesta[0].presupuesto) * 100) * 100) / 100
          }

          $("#pcj_ventas").text(pcj + "%");

        }

      })
      .catch(e => {
        console.error(e)
      })


  } catch (e) {
    console.error(e)
  }
}


const InfocupoCredito = async (codigo_sap) => {

  try {
    const data = {
      link: urlProg,
      op: 's_cupos_credito',
      org: $("#g_org_cliente").val(),
      codigo_sap
    }
    $("#cupo_credito,#cupo_utilizado,#cupo_disponible").html(`Obteniendo info ...`);
    const respuesta = await enviarPeticion(data);

    $("#cupo_credito").html(formatNum(respuesta.cupo_credito, '$'));
    $("#cupo_utilizado").html(formatNum(respuesta.cupo_utilizado, '$'));
    $("#cupo_disponible").html(formatNum(respuesta.cupo_disponible, '$'));
  } catch (e) {
    console.error(e)
    $("#cupo_credito,#cupo_utilizado,#cupo_disponible").html(`Error`);
  }

}

const previwImage = (querySelectorImg, querySelectorImgCanvas, e) => {

  //const imageInput = document.getElementById("input_file_img_env1");
  const $imageInput = document.querySelector(querySelectorImg);
  const canvas = document.getElementById(querySelectorImgCanvas);
  const ctx = canvas.getContext("2d");
  const file = e.target.files[0];

  if (file && file.type.startsWith("image")) {
    const reader = new FileReader();

    reader.onload = function (e) {
      const img = new Image();
      img.onload = function () {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
      };
      img.src = e.target.result;
    };
    canvas.classList.add("lleno");
    reader.readAsDataURL(file);

  }
}

const cargarMotivosNoVenta = async () => {

  try {
    data = {
      link: '../models/ProgramacionCliente.php',
      op: "cargarMotivosNoVenta"
    }

    resp = await enviarPeticion(data)
    console.log({
      resp
    })
    if (resp.length > 0) {
      p = '<option value="">Seleccione</option>';
      resp.forEach(item => {
        p += `<option value="${item.id}">${item.motivo}</option>`
      })
      $("#motivo_no_venta").html(p);
    }

  } catch (e) {
    console.error(e)
  }
}

async function cargarGps(){
  await initLocationProcedure();
}

//*******************************************
$(function () { 
  parent.$(".floating-button").remove();
  /*****OBTENER COORDENADAS DE UBICACION********************************************/
  cargarGps();

  cargarMotivosNoVenta();

  var Rol = $("#Rol").val();
  //valido el rol si es cartera debo ocultar todas las sessiones de comercial
  if (Rol == 48 || Rol == 19) {
    $(".section-comercial").hide();
  } else {
    $(".section-comercial").show();
  }


  $("#a_datos_compras").click(function () {

    const respuesta = {
      CODIGO_SAP_CLI: $("#g_codigo_sap").val(),
      ORGANIZACION_VENTAS: $("#g_org_cliente").val()
    }

    if (respuesta.CODIGO_SAP_CLI != '0') {

      //  ultimoContacto(respuesta.CODIGO_SAP_CLI,$("#idUser").val())

      // presupuestoCartera(respuesta.CODIGO_SAP_CLI);

      // presupuestoVentas(respuesta.CODIGO_SAP_CLI);

      //muestra los datos estadisticos 
      $(".load_gfx_top_productos").show()
      TopProductosCompradosCliente(20,
        respuesta.CODIGO_SAP_CLI,
        $("#Org").val(),
        true, {
          orientacion: 'v',
          propLabel: 'descripcion',
          valorLabel: 'cantidad',
          idCanvas: 'gfx_top_productos'
        }
      );
      $(".load_gfx_top_productos").hide()
      $(".load_gfx_compras_mes").show()

      ventasSemestral(respuesta.CODIGO_SAP_CLI,
        $("#Org").val(),
        true, {
          orientacion: 'h',
          propLabel: '',
          valorLabel: '',
          idCanvas: 'gfx_compras_mes'
        });
      $(".load_gfx_compras_mes").hide()

      $(".load_gfx_programacion_mes").show();
      HistoriaProgClientes(
        respuesta.CODIGO_SAP_CLI,
        $("#Org").val(),
        true, {
          orientacion: 'h',
          propLabel: 'mes',
          valorLabel: 'n',
          idCanvas: 'gfx_programacion_mes'
        }
      );
      $(".load_gfx_programacion_mes").hide();


    }

  })
  $("#motivo_no_venta,#motivo_no_venta_cartera_saldo,#motivo_no_venta_cartera,#g_reprogramar_hoy").select2();

  if ($("#Org").val() == '2000') {
    $("#title_surtido").html("<b>SURTIDO</b><br>Que tal el surtido de Roma ?");
    $("#title_servicio").html("<b>SERVICIO</b><br>Que tal el servicio de Roma ?");
    $("#title_precio").html("<b>PRECIO</b><br>Que tal el precio de Roma ?");
  } else {
    $("#title_surtido").html("<b>SURTIDO</b><br>Que tal el surtido de Multidrogas ?");
    $("#title_servicio").html("<b>SERVICIO</b><br>Que tal el servicio de Multidrogas ?");
    $("#title_precio").html("<b>PRECIO</b><br>Que tal el precio de Multidrogas ?");
  }

  const isMobile = /iPhone|iPad|iPod|Android|webOS|BlackBerry|Windows Phone/i.test(navigator.userAgent);

  if (isMobile) {
    // Código a ejecutar si el agente de usuario indica que es un dispositivo móvil
    $("#div_input_file_img_env1,#div_input_file_img_env2,#div_input_file_img_env3").show();

  } else {
    $("#div_input_file_img_env1,#div_input_file_img_env2,#div_input_file_img_env3").hide();
    //$("#evidencia1,#evidencia2,#evidencia3").show();

  }


  $("#g_potencial").focus(function () {
    $(this).val(unformatNum($(this).val()));
    $("#potencial_tmp").val(unformatNum($(this).val()));
    $(this).select();
  })


  $("#g_potencial").focusout(function () {
    if(isNaN(parseFloat($(this).val())) || $(this).val()==0){
      $(this).val(formatNum( $("#potencial_tmp").val(), '$'));
      return ;
    }
    $(this).val(formatNum($(this).val(), '$'));
  })

  $("#guardar_reprogramar").click(function () {

    const selectedTipoG = $(".btn-tipo-gestion button").hasClass("btn-info");

    if (!selectedTipoG) {
      Swal.fire("Alerta", "Por favor seleccione el tipo de gestion que se hizo", "warning");
      $(".btn-tipo-gestion button:nth-child(1)").focus();
      return;
    }

    if ($.trim($("#g_nota_general").val()) == '') {
      Swal.fire("Alerta", "Indique una nota para reprogramar!", "warning");
      $("#g_nota_general").focus();
      return;
    }

    if ($("#reprogramar_horarios").is(":visible")) {
      reprogramarHoy();
    }
    if ($("#reprogramar_fechas").is(":visible")) {

      if ($("#g_reprogramar_fecha").val() == '') {
        Swal.fire("Alerta", "Debe seleccionar la fecha de programacion!", "warning");
        return;
      }
      reprogramarFecha();
    }

  })

  //****************************************************************
  $("#reprogramrHoy").click(function () {
    mostrarHorarios = !mostrarHorarios;
    mostrarFecha = false;
    $("#reprogramar_fechas").hide();
    if (mostrarHorarios) {
      $("#reprogramar_horarios").show();
      $("#guardar_reprogramar").show();
    } else {
      $("#reprogramar_horarios").hide();
      $("#guardar_reprogramar").hide();
    }
    horasReprogramarHoy();
  });
  $("#reprogramarFechas").click(function () {
    mostrarHorarios = false;
    mostrarFecha = !mostrarFecha;
    $("#reprogramar_horarios").hide();
    if (mostrarFecha) {
      $("#reprogramar_fechas").show();
      $("#guardar_reprogramar").show();
    } else {
      $("#reprogramar_fechas").hide();
      $("#guardar_reprogramar").hide();
    }

  });

  /**********************************************************************************/
  //--------------------------------------------------------------------------------

  $("#venta_concluida_por").change(function () {

    if ($(this).val() == 'Whatsapp') {
      $("#evidencias_wp,#subirImgenes").attr("disabled", false);
      $("#collapseExample").show()
    } else {
      $("#evidencias_wp,#subirImgenes").attr("disabled", true);
      $("#collapseExample").hide()
    }
  })

  $(".canvas").click(function (e) {
    id = $(this).attr("id");
    idx = id.split("").pop();
    canvas = document.getElementById(id);
    contexto = canvas.getContext('2d');
    classsName = canvas.className;


    if (classsName.indexOf("subido") == -1) {
      $(".card_evidencias div > canvas").removeClass("card_selected");
      $(this).addClass("card_selected");
    }

    if (classsName.indexOf("lleno") != -1 && classsName.indexOf("subido") == -1) {
      deleteConextoCanvas(idx);
    }

  })

  $("#subirImgenes").click(function (e) {

    ids = ['evidencia1', 'evidencia2', 'evidencia3'];

    let evidencias_wp = [];

    ids.forEach((id, idx) => {
      $canvas = document.getElementById(id);
      contexto = $canvas.getContext('2d');
      classsName = $canvas.className;

      if (classsName.indexOf("lleno") != -1 && classsName.indexOf("subido") == -1) {
        subirImagen(id, idx + 1);
        evidencias_wp.push(idx + 1);
      }
    })


    if (evidencias_wp.length > 0) {
      guardarEvidencias($("#g_vis_id").val(), evidencias_wp)
    }

    //mostarEvidencias($("#g_vis_id").val());

  });

  $(".download").click(function () {
    idx = $(this).attr("id").split("-").pop();
    DescargarFtp(idx)
  });


  $(".delete").click(function (e) {

    idx = $(this).attr("id").split("-").pop();
    eliminarSoporte(idx, e);
  })

  window.addEventListener("paste", function (e) {

    canvaSlected = document.querySelectorAll("canvas");

    canvaSlected.forEach(canva => {

      if (canva.getAttribute("class").indexOf("card_selected") != -1) {

        pasteClipboard(e, canva.id)
      }

    })

  });
  //*****************************************************
  //*****************************************************

  $("#btnGestion").click(function () {
    Consultar();

  });

  $("#btnGestionPosVenta").click(function () {
    ConsultarPosVenta();
  });

  //$('.table').footable();	
  Limpiar();
  $("#Fecha").val(FechaActual());

  var FechaAct = new Date(); // Obtener la fecha actual

  FechaAct.setDate(FechaAct.getDate() + 1);

  $("#g_reprogramar_fecha").datepicker({
    startDate: FechaAct
  });
  //Consultar();
  ActivarAgregar();
  $('#Fecha').datepicker({
    startDate: $("#Fecha").val(),
    multidate: true,
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    format: 'dd-mm-yyyy',
    width: 100,
    heigth: 100,

  });
  $('#Fecha').change(function () {
    //Consultar();
    ActivarAgregar();
  });
  $('#Vtipo').change(function () {
    ActivarAgregar();
  });
  /*----------------------- Funcion de autocompletado para busqueda de Clientes --------------------------------*/
  $('#B_Cliente').autocomplete({
    source: function (request, response) {
      $.ajax({
        type: "POST",
        url: urlProg,
        dataType: "json",
        data: {
          op: "Clientes",
          term: request.term
        },
        success: function (data) {
          response(data);
        }
      }).fail(function (data) {
        console.error(data);
      });
    },
    minLength: 2,
    search: function () {
      /*$(this).addClass('cargando');*/
    },
    open: function () {
      /*$(this).removeClass('cargando');*/
    },
    select: function (event, ui) {
      $('#NombreCliente').val(ui.item.nombres);
      $('#NitCliente').val(ui.item.nit);
      $('#RazonCliente').val(ui.item.razon_comercial);
      $('#IdCliente').val(ui.item.codigo_sap);
      $('#TipoCliente').val(ui.item.grupo);
      //valido las programaciones de ese cliente
      fecha = $("#Fecha").val().split(",");
      validarProgramacionesClientes(ui.item.codigo_sap, fecha)
    }
  });
  $("#B_Cliente").focus();


  $("#Search").click(function () {
    $('#ModalSearchCliente').modal("show");
    Clientes_zona()

  });
  $("#add").click(function () {
    $('#ModalAddClietne').modal("show");
  });

  $("#insert").click(function () {

    if ($.trim($("#ImpCliente").val()) != "") {

      if ($.trim($("#ImpTelefono").val()) != "") {

        if ($.trim($("#ImpDireccion").val() != "")) {

          if ($.trim($("#ImpGestion").val() != "")) {
            AgregarProgramacion();
          } else {
            alert("Ingrese una descripción de la gestión");
          }

        } else {
          alert("Digite la dirrección ");
        }
      } else {
        alert("Digite el nombre o razon comercial del cliente");
      }
    } else {
      alert("Digite el nombre del cliente");
    }
  });


  $("#btAgregar").click(function () {
    Agregar();
  });


  //
  $("#dias").change(function () {
    CargarVentas();
  });

  /**/
  //$("#g_criterio_cartera").hide();
  $("#g_criterio_venta").hide();
  $("#CVentas").hide();
  $("#CCartera").hide();
  $("#CJuridica").hide();
  $("#CGerente").hide();

  $("#g_pidio").change(function () {
    if ($(this).val() == 'N') {
      $("#g_criterio_venta").show();
    } else {
      $("#g_criterio_venta").hide();
    }
  });
  $("#g_recaudo").change(function () {
    if ($(this).val() == 'N') {
      $("#g_criterio_cartera").show();
    } else {
      $("#g_criterio_cartera").hide();
    }
  });
  /**/

  ConsultarPosVenta();
  Consultar();


  //------------------------
  actualizarElementoSegunPermisos("0405", "#0405");
  actualizarElementoSegunPermisos("0401", "#0401");
  actualizarElementoSegunPermisos("0405", "#0405G");
  actualizarElementoSegunPermisos("0401", "#0401G");
  $("#0405,#0401,#0405G,#0401G").click(function () {
    let id = $(this).attr('id')
    let url = '';
    let title = '';

    switch (id) {
      case '0405':
        url = 'RecibosCaja.php';
        title = '0405 - RECIBOS DE PAGO';
        break;
      case '0401':
        url = 'CRM.php';
        title = '0401 - CRM';
        break;
      case '0405G':
        url = 'RecibosCaja.php';
        title = '0405 - RECIBOS DE PAGO';
        break;
      case '0401G':
        url = 'CRM.php';
        title = '0401 - CRM';
        break;
    }
    $("#ModalHipervinculo").modal("show")
    $("#span-titulo-modulo-hipervinculo").text(title);
    $("#iframeHipervinculo").attr('src', url).show();
  });


  /*Inicio código de Christian bula 2024-03-14 para editar los objetivos de la gestion*/
  $("#btn-upd-obj-ven").click(function () {
    actualizarObjetivos('V');
  });
  $("#btn-upd-obj-car").click(function () {
    actualizarObjetivos('C');
  });
  $("#btn-upd-obj-jur").click(function () {
    actualizarObjetivos('J');
  });
  /*Fin código de Christian bula 2024-03-14 para editar los objetivos de la gestion*/

});


const actualizarObjetivos = async (op) => {
  let campoObj = '';
  let texto = '';
  let idGestion = $("#g_vis_id").val();
  switch (op) {
    case 'V':
      campoObj = 'OBJETIVO_VENTA';
      texto = $.trim($("#g_obj_ven").val());
      break;
    case 'C':
      campoObj = 'OBJETIVO_CARTERA';
      texto = $.trim($("#g_obj_car").val());
      break;
    case 'J':
      campoObj = 'OBJETIVO_JURIDICA';
      texto = $.trim($("#g_obj_jur").val());
      break;
  }
  if (campoObj != '' && texto != '' && idGestion!='') {
    try {
      data = {
        link: urlProg,
        op: 'updateObjetivos',
        campoObj,
        texto,
		idGestion
      }
      const resp = await enviarPeticion(data);
      if(resp.ok){
		  Swal.fire('Excelente',resp.mensaje,'success');
	  }else{
		   Swal.fire('Oops',resp.mensaje,'error');
	  }

    } catch (e) {
      console.error(e)
    }
  }
}

//-------Permisos de accesos directos
function obtenerPermisos(modulo) {
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "../models/Notas.php",
      dataType: "json",
      data: {
        op: "S_PERMISOS",
        rol: $("#Rol").val(),
        modulo: modulo,
      },
      success: function (data) {
        if (Array.isArray(data) && data.some((d) => d.chck === 'S')) {
          resolve(true);
        } else {
          resolve(false);
        }
      },
      error: function (xhr, textStatus, errorThrown) {
        console.error("Error en la solicitud AJAX:", errorThrown);
        reject(errorThrown);
      },
    });
  });
}

function actualizarElementoSegunPermisos(modulo, elementoId) {
  obtenerPermisos(modulo).then((tienePermisos) => {
    const $elemento = $(elementoId);
    if (tienePermisos) {
      $elemento.show();
    } else {
      $elemento.hide();
    }
  });
}
//-------Permisos de accesos directos
//
function removerSelect(cod) {

  $(".cl_encuesta tr").each(function (index, element) {
    tmp = $(this).find("td").eq(0).html();
    if (tmp == cod) {
      $(this).remove();
    }
  });
}

//FUNCIONES DE POS VENTAS    
//************************************
function Fila_seleccionada(ob) {
  fila_actual = $(ob);
  clase_fila_a = fila_actual.attr("class");
  cod_sap = fila_actual.find("td").eq(5).html();
  cliente = fila_actual.find("td").eq(3).html();
  //verifico cuantos hay seleccionado
  cont_c = 0;
  $(".facturas_efectivas tr:gt(0)").each(function () {
    cl = $(this).attr("class");
    if (cl != undefined) {
      if (cl.indexOf("fila_seleccionada") != -1) {
        cont_c = cont_c + 1;
      }
    }

  });

  //
  if (cont_c >= 5) {
    if (clase_fila_a.indexOf("fila_seleccionada") == -1) {
      alert("Ya se seleccionaron todos los clientes permitidos");
      return false;
    } else {
      fila_actual.removeClass("fila_seleccionada");
      removerSelect(cod_sap);
    }

  } else {
    //verifico la clase del items seleccionado
    //si esta seleccionado lo deselecciono
    if (clase_fila_a.indexOf("fila_seleccionada") != -1) {
      fila_actual.removeClass("fila_seleccionada");
      removerSelect(cod_sap);
    } else {
      fila_actual.addClass("fila_seleccionada");
      tr = '<tr>'
        + '<td>' + cod_sap + '</td>'
        + '<td>' + cliente + '</td>'
        + '</tr>';

      $(".cl_encuesta").append(tr);
    }
  }


}

function CargarVentas() {

  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: 'CargarVentas',
      dias: 10 //$("#dias").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      //  alert(data);
      //  return false;
      tb = '<table class="form facturas_efectivas"  width="100%">'
        + '<tr>'
        + '<thead>'
        + '<th>Fecha</th>'
        + '<th>N° Fact</th>'
        + '<th>N° Pedido</th>'
        + '<th>Cliente</th>'
        + '<th>Valor Fact</th>'
        + '</thead>'
        + '</tr>';
      tb += '<tbody>';
      if (data.length > 0) {
        for (var i = 0; i < data.length; i++) {
          d = data[i];
          tb += '<tr onclick="Fila_seleccionada(this)" class="filas_f">'
            + '<td>' + d.fecha + '</td>'
            + '<td>' + d.n_factura + '</td>'
            + '<td>' + d.n_pedido + '</td>'
            + '<td>' + d.cliente + '</td>'
            + '<td>' + d.valor_factura + '</td>'
            + '<td style="display:none">' + d.valor_factura + '</td>'
            + '</tr>';
          $("#fecha_anterior").text(d.ayer);
        } //for
        tb += '</tbody>';
        tb += '</table>';
        $("#reslut_ventas").html(tb);
      } else {
        $("#reslut_ventas").html("<h3>No se encontraron resultados</h3>");
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
}
//LISTA LAS ZONAS DE VENTAS EXISTENTES EN LA OFICINA DEL USUARIO
function Carga_zonas() {

  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: "Listar_zonas"
    }),
    dataType: "json",
    async: false,
    success: function (data) { //alert(data); return false;
      if (data.length > 0) {

        op = '';
        for (var i = 0; i < data.length; i++) {
          var d = data[i];
          op += '<option value="' + d.ZONA_VENTAS + '">' + d.ZONA_DESCRIPCION + '</option>';
        }
        $("#zona").html(op);
        S
      } //data.length
    }
  });
  Carga_clientes_zona()
}
//CARGA DE CLIENTES QUE PERTENENCEN A UNA ZONA
function Carga_clientes_zona() {
  var tb;
  var clase
  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: 'Clientes_zona_2',
      zona: $("#zona").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data)
      if (data.length > 0) {
        for (var i = 0; i < data.length; i++) {
          d = data[i];
          if (d.PROGRAMADA_MES == 0) {
            clase = 'alert alert-danger';
          } else {
            clase = 'alert alert-success"';
          }
          tb += '<tr onclick="Selec_cliente(this)" class="filas_f ' + clase + '">'
            + '<td>' + d.codigo_sap + '</td>'
            + '<td>' + d.razon_comercial + '</td>'
            + '<td style="display:none">' + d.nit + '</td>'
            + '<td>' + d.ULTIMA_VISITA + '</td>'
            + '<td>' + d.PROGRAMADA_MES + '</td>'
            + '</tr>';
        } //for 
        $("#ListaClientes").html('');
        $("#ListaClientes").html(tb);
      } else {
        $("#ListaClientes").html("<h3>No se encontraron resultados</h3>");
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
}

function Clientes_zona() {
  if ($("#Rol").val() == 11) {
    var busqueda = '<tr>'
      + '<td>ZONA (Busqueda)</td>'
      + '<td colspan="3">   <select class="form-control" id="zona"  onChange="Carga_clientes_zona()"></select></td>'
      + '</tr>';
    $("#modal_clientes").html('');
    $("#modal_clientes").html(busqueda);
    Carga_zonas();


  } else {
    var tb;
    var clase
    $.ajax({
      url: urlProg,
      global: false,
      type: "POST",
      data: ({
        op: 'Clientes_zona'
      }),
      dataType: "json",
      async: false,
      success: function (data) {
        console.log(data)
        if (data.length > 0) {
          for (var i = 0; i < data.length; i++) {
            d = data[i];
            if (d.PROGRAMADA_MES == 0) {
              clase = 'alert alert-danger';
            } else {
              clase = 'alert alert-success"';
            }
            tb += '<tr onclick="Selec_cliente(this)" class="filas_f ' + clase + '">'
              + '<td>' + d.codigo_sap + '</td>'
              + '<td>' + d.razon_comercial + '</td>'
              + '<td style="display:none">' + d.nit + '</td>'
              + '<td>' + d.ULTIMA_VISITA + '</td>'
              + '<td>' + d.PROGRAMADA_MES + '</td>'
              + '</tr>';
          } //for 
          $("#ListaClientes").html('');
          $("#ListaClientes").html(tb);
        } else {
          $("#ListaClientes").html("<h3>No se encontraron resultados</h3>");
        }
      }
    }).fail(function (data) {
      console.error(data);
    });
  }
}

function Selec_cliente(ob) {
  fila_actual = $(ob);
  clase_fila_a = fila_actual.attr("class");
  cod_sap = fila_actual.find("td").eq(0).html();
  cliente = fila_actual.find("td").eq(1).html();
  nit = fila_actual.find("td").eq(2).html();
  $('#NombreCliente').val(cliente);
  $('#NitCliente').val(nit);
  $('#RazonCliente').val(cliente);
  $('#IdCliente').val(cod_sap);
  $('#ModalSearchCliente').modal("hide");
}

//*************************************************
/*--------------------------------------------FUNCIONES--------------------------------------------------------*/
function ActivarAgregar() {
  var fecha = $("#Fecha").val();
  var arrayFecha = fecha.split(',');
  for (var i = 0; i < arrayFecha.length; i++) {
    //console.log(arrayFecha[i] + " / "); 
    if ((ComparaFecha(arrayFecha[i])) || ($("#Vtipo").val() == 'I')) {
      $("#btAgregar").attr('disabled', false);
      $("#Notificacion").hide();
      console.log(arrayFecha[i] + " permitida ");
    } else {
      $("#btAgregar").attr('disabled', true);
      $("#Notificacion").show();
      console.log(arrayFecha[i] + " no permitida ");
      break;
    }
  }

}

function Limpiar() {
  $("#B_Cliente").val('');
  $("#TipoCliente").val('');
  $("#NombreCliente").val('');
  $("#TeleCliente").val('');
  $("#RazonCliente").val('');
  $('#IdCliente').val('');
  $('#ObjVentas').val('');
  $('#ObjCartera').val('');
  $('#ObjJuridica').val('');
  $('#Notas').val('');
  $("#IdCliente").val('');
  $("#venta_concluida_por").val('')
  $("#Img_guardada").prop("src", "");
}

function ComparaFecha(fh) {
  var sw = '';
  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: 'ComparaFecha',
      fh: fh
    }),
    dataType: "html",
    async: false,
    success: function (data) {
      sw = data;
    }
  }).fail(function (data) {
    console.error(data);
  });
  if (sw == 0) {
    return true;
  } else {
    return false;
  }
}

function CallBack() {
  Consultar();
  $("#IframeGestion").dialog('close').remove();
}

function mensajeAlert(msj) {
  Swal.fire("Ok", msj, "info")
}

function Consultar() {
  //Creacion de fila e insercion de informacion en la tabla
  //alert($("#Fecha").val());
  var id = $("#IdVendedor").val();
  var fh = $("#Fecha").val();
  Block('DvFormProg');
  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: "Consultar",
      id: id,
      fh: fh
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data)
      $("#DvProg").html('');
      if (data != '') {

        $("#n_prog").text(data.length);

        var cont = 0;
        var tabla = '<table class="table table-sm" id="tdProgramacion" width="100%">'
          + '<thead  style="width:100%;">'
          + '<tr>'
          + '<th data-breakpoints="xs">ID</th>'
          + '<th data-breakpoints="xs">FECHA</th>'
          + '<th data-breakpoints="xs">IC</th>'
          + '<th data-breakpoints="xs">Nit</th>'
          + '<th>Nombres</th>'
          + '<th data-breakpoints="xs">Razón Social</th>'
          + '<th data-breakpoints="xs">Población</th>'
          + '<th data-breakpoints="xs">Tipo Visita</th>'
          + '<th data-breakpoints="xs">Razon Visita</th>'
          + '<th data-breakpoints="xs">Notas</th>'
          + '<th data-breakpoints="xs">Est.</th>'
          + '<th data-breakpoints="xs">Pidio.</th>'
          + '<th>Gest.</th>'
          + '<th></th>'
          + '<th>Ubic.</th>'
          + '<th>Del.</th>'
          + '</tr>'
          + '</thead>'
          + '<tbody>';

        razon_visita = '';

        estado_gestion = ''


        for (var i = 0; i <= data.length - 1; i++) {
          var estado = '';
          var eliminar = '';
          ClassColor = '';

          //valida si una programacion se puede eliminar
          let btn_disabled_eliminar = "";


          if (data[i].ELIMINAR_PROG == 0) {
            btn_disabled_eliminar = "none"
          }

          if($("#Rol").val()!=1 && $("#Rol").val()!=3 && $("#Rol").val()!=13 && $("#Rol").val()!=17
          && $("#Rol").val()!=72
          && $("#Rol").val()!=12
          && $("#Rol").val()!=14
            ){
            btn_disabled_eliminar="none";
          }


          switch (data[i].ESTADO_VISITA) {
            case 'P':
              {
                estado = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'
                + '</button>';
              }
              break;
            case 'V':
              {
                estado = '<button type="button" class="btn btn-info btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-ok-sign" aria-hidden="true"></span>'
                + '</button>';
              }
              break;
            case 'C':
              {
                estado = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'
                + '</button>';
              }
              break;
          }
          /*
          if(data[i].comentario_ventas!='' || data[i].comentario_cartera!=''){
          	estado = "<img src='../resources/images/iemail.png' align='absmiddle' width='12' height='12'/>";
          }*/

          switch ($.trim(data[i].PIDIO_VENTA)) {
            case "S":
              pidio = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'
                + '</button>';
              break;
            case "N":
              pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'
                + '</button>';
              break;
            default:
              pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'
                + '</button>';
              break;
          }
          console.log({
            estado_visita:data[i].ESTADO_VISITA
          })

          if (data[i].ESTADO_VISITA == 'P') {
            lat0 = $("#lat").val();
            lng0 = $("#lng").val();
          } else {
            lat0 = data[i].LATITUD_VIS;
            lng0 = data[i].LONGITUD_VIS;
          }


          var lat1 = data[i].LATITUD_CLI;
          var lng1 = data[i].LONGITUD_CLI;
          var km = Georeferencia2(
            data[i].LATITUD_VIS,
            data[i].LONGITUD_VIS,
            data[i].LATITUD_CLI,
            data[i].LONGITUD_CLI,
            data[i].TIPO_GESTION,
            data[i].INTERLOCUTOR,
            data[i].ID
          );

            console.log({
              TIPO_GESTION:data[i].TIPO_GESTION
            })
          if (data[i].TIPO_GESTION == 'P') {

            if (lat0 != '0' && lng0 != '0' && lat1 != '0' && lng1 != '0') {
              if (((parseFloat(km) >= 0 && parseFloat(km) <= 1) && data[i].ESTADO_VISITA != 'P')
                || (parseFloat(km) > 0 && parseFloat(km) <= 1)) {
                ClassColor = 'btn-success';
              } else {
                ClassColor = 'btn-danger';
              }
            } else {
              ClassColor = 'btn-danger';
            }
          } else {
            ClassColor = 'btn-info';
          }


          ///onClick="AbrirGestion('+data[i].ID_V+')"
          /*
						 if(razon_visita=='' || razon_visita!=data[i].RAZON_IMPREVISTO){
						   tabla+='<tr><td colspan="16"><div class=" alert-success">'+data[i].RAZON_IMPREVISTO+'</div></td></tr>';	
							  razon_visita=data[i].RAZON_IMPREVISTO;
					     }*/

          if (estado_gestion != data[i].ESTADO_VISITA) {

            estado_gestion = data[i].ESTADO_VISITA;

            if (estado_gestion == 'P') {
              tabla += `<tr >
									    <td colspan="16" class=" alert-danger"> Pendientes</td>
									   </tr>`
            }
            if (estado_gestion == 'V') {
              tabla += `<tr >
									    <td colspan="16" class=" alert-info"><p>Gestionadas no contactadas</p></td>
									   </tr>`
            }
            if (estado_gestion == 'C') {
              tabla += `<tr >
									    <td colspan="16" class=" alert-success"><p>Contactadas</p></td>
									   </tr>`
            }

          }

          tabla += '<tr>'
            + '<td>' + data[i].ID_V + '</td>'
            + '<td>' + data[i].FECHA_VISITA + '</td>'
            + '<td>' + data[i].INTERLOCUTOR + '</td>'
            + '<td>' + data[i].NIT + '</td>'
            + '<td>' + data[i].NOMBRES + '</td>'
            + '<td>' + data[i].RAZON_COMERCIAL + '</td>'
            + '<td>' + data[i].CIUDAD + '</td>'
            + '<td>' + data[i].TIPO_PROGRAMACION + '</td>'
            + '<td>' + data[i].RAZON_IMPREVISTO + '</td>'
            + '<td>' + data[i].NOTAS + '</td>'
            + '<td align="center">' + estado + '</td>'
            + '<td align="center">' + pidio + '</td>'
            + '<td align="center" width="5%">'
            + '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align" onClick="AbrirGestion(' + data[i].ID + ')">'
            + '<span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>'
            + '</button>'
            + '</td>';
          /* if(data[i].FECHA_INI_GESTION == '' || data[i].FECHA_INI_GESTION == null){
									 tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="IniciarGestion('+data[i].ID+')">'+
													  '<span class="glyphicon glyphicon-play" aria-hidden="true"> </span>'+
													'</button>'+
												 '</td>';
										 tabla+=`<td></td>`
									 }else{
									   tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="">'+
													  '<span class="glyphicon glyphicon-stop" aria-hidden="true"></span> '+data[i].FECHA_INI_GESTION+
													'</button>'+
												 '</td>';
									 }*/

          if (data[i].REPROGRAMADO == "2" || data[i].REPROGRAMADO == "1") {

  
            if (data[i].INDICAR_REPROGRAMADO == "1" && data[i].REPROGRAMADO == "2") {
              tabla += `<td onclick="mensajeAlert('Reprogramado para ${data[i].FECHA_HORA_REPROGRAMADO}')"><i class="fa-regular fa-calendar-plus text-info"></i></td>`
            }
            if (data[i].INDICAR_REPROGRAMADO == "1" && data[i].REPROGRAMADO == "1") {
              tabla += `<td onclick="mensajeAlert('Reprogramado para hoy a las ${data[i].HORA_REPROGRAMADO}')"><i class="fa-regular fa-calendar-plus text-danger"></i></td>`
            }

          } else {
            tabla += `<td></td>`
          }

          tabla += '<td align="center" width="5%">'
            + '<button type="button" class="btn btn-default btn-xs ' + ClassColor + '" aria-label="Left Align" onClick="Georeferencia(\'' + lat0 + '\',\''
            + lng0 + '\',\''
            + data[i].LATITUD_CLI + '\',\''
            + data[i].LONGITUD_CLI + '\',\''
            + data[i].TIPO_GESTION + '\',\''
            + data[i].INTERLOCUTOR + '\',\''
            + data[i].ID + '\')">'
            + '<span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>'
            + '</button>'
            + '</td>'
            + '<td align="center" width="5%">'
            + '<button  style="display:' + btn_disabled_eliminar + '" type="button" class="btn btn-danger btn-xs" aria-label="Left Align" onClick="Eliminar(' + data[i].ID + ')">'
            + '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'
            + '</button>'
            + '</td>'
            + '</tr>';
          cont++;
        }


        tabla += ''
          + '<tr>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td><b>Total:</b></td>'
          + '<td>' + cont + '</td>'
          + '<td></td>'
          + '<td></td>'
          + '</tr>'
          + '</tbody>'
          + '</table>';
        Limpiar();
        $("#DvProg").html(tabla);
        $('.table').footable();
        $('table.footable').find('td[colspan]').siblings().remove();

      } else {
        $("#DvProg").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS'
          + '</div>');
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
  UnBlock();
}


async function FacturasDiaClienteTel(codigo_sap, fecha) {

  return await new Promise((resolve, reject) => {

    $.ajax({
      url: urlProg,
      global: false,
      type: "POST",
      data: ({
        op: "FacturasDiaClienteTel",
        codigo_sap: codigo_sap,
        fecha: fecha
      }),
      dataType: "json",
      async: true,
      success: function (data) {
        resolve(data);
      }
    }).fail(function (data) {
      console.error(data);
      reject(data);
    });

  });
}


function ConsultarPosVenta() {
  //Creacion de fila e insercion de informacion en la tabla
  //alert($("#Fecha").val());
  var id = $("#IdVendedor").val();
  var fh = $("#Fecha").val();
  Block('DvProgPosVenta');
  $.ajax({
    url: urlProg,
    global: false,
    type: "POST",
    data: ({
      op: "ConsultarPosVenta",
      id: id,
      fh: fh
    }),
    dataType: "json",
    beforeSend: function () {
      $("#DvProgPosVenta").html('<div class="alert alert-warning">Cargando...</div>');
    },
    async: true,
    success: function (data) {

      $("#DvProgPosVenta").html('');
      if (data.length > 0) {

        $("#n_pos_ventas").html(data.length);

        var cont = 0;
        var tabla = '<table class="table" id="tdProgramacion">'
          + '<thead>'
          + '<tr>'
          + '<th data-breakpoints="xs">ID</th>'
          + '<th data-breakpoints="xs">FECHA</th>'
          + '<th data-breakpoints="xs">IC</th>'
          + '<th data-breakpoints="xs">Nit</th>'
          + '<th>Nombres</th>'
          + '<th data-breakpoints="xs">Razón Social</th>'
          + '<th data-breakpoints="xs">Población</th>'
          + '<th data-breakpoints="xs">Tipo Visita</th>'
          + '<th data-breakpoints="xs">Razon Visita</th>'
          + '<th data-breakpoints="xs">Notas</th>'
          + '<th data-breakpoints="xs">Est.</th>'
          + '<th data-breakpoints="xs">Pidio.</th>'
          + '<th>Gest.</th>'
          + '<th></th>'
          + '<th>Ubic.</th>'
          + '<th>Del.</th>'
          + '</tr>'
          + '</thead>'
          + '<tbody>';

        razon_visita = '';

        for (var i = 0; i <= data.length - 1; i++) {
          var estado = '';
          var eliminar = '';


          switch (data[i].ESTADO_VISITA) {
            case 'P':
              {
                estado = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'
                + '</button>';
              }
              break;
            case 'V':
              {
                estado = '<button type="button" class="btn btn-info btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-ok-sign" aria-hidden="true"></span>'
                + '</button>';
              }
              break;
            case 'C':
              {
                estado = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'
                + '</button>';
              }
              break;
          }
          /*
          if(data[i].comentario_ventas!='' || data[i].comentario_cartera!=''){
          	estado = "<img src='../resources/images/iemail.png' align='absmiddle' width='12' height='12'/>";
          }*/
          console.log(estado);
          switch ($.trim(data[i].PIDIO_VENTA)) {
            case "S":
              pidio = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'
                + '</button>';
              break;
            case "N":
              pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'
                + '</button>';
              break;
            default:
              pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'
                + '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'
                + '</button>';
              break;
          }
          var lat0 = /* data[i].LATITUD_VIS*/ $("#lat").val();
          var lng0 = /*data[i].LONGITUD_VIS*/ $("#lng").val();


          var lat1 = data[i].LATITUD_CLI;
          var lng1 = data[i].LONGITUD_CLI;
          var km = Georeferencia2(lat0, lng0, data[i].LATITUD_CLI, data[i].LONGITUD_CLI);
          console.log({
            TIPO_GESTION: data[i].TIPO_GESTION 
          })
          if (data[i].TIPO_GESTION == 'P') {
            if (lat0 != '0' && lng0 != '0' && lat1 != '0' && lng1 != '0') {
              if (parseFloat(km) <= 1) {
                ClassColor = 'btn-success';
              } else {
                ClassColor = 'btn-danger';
              }
            } else {
              ClassColor = 'btn-danger';
            }
          } else {
            ClassColor = 'btn-info';
          }

          ///onClick="AbrirGestion('+data[i].ID_V+')"
          /*
						 if(razon_visita=='' || razon_visita!=data[i].RAZON_IMPREVISTO){
						   tabla+='<tr><td colspan="16"><div class="alert alert-success">'+data[i].RAZON_IMPREVISTO+'</div></td></tr>';	
							  razon_visita=data[i].RAZON_IMPREVISTO;
					     }*/

          tabla += '<tr>'
            + '<td>' + data[i].ID_V + '</td>'
            + '<td>' + data[i].FECHA_VISITA + '</td>'
            + '<td>' + data[i].INTERLOCUTOR + '</td>'
            + '<td>' + data[i].NIT + '</td>'
            + '<td>' + data[i].NOMBRES + '</td>'
            + '<td>' + data[i].RAZON_COMERCIAL + '</td>'
            + '<td>' + data[i].CIUDAD + '</td>'
            + '<td>' + data[i].TIPO_PROGRAMACION + '</td>'
            + '<td>' + data[i].RAZON_IMPREVISTO + '</td>'
            + '<td>' + data[i].NOTAS + '</td>'
            + '<td align="center">' + estado + '</td>'
            + '<td align="center">' + pidio + '</td>'
            + '<td align="center" width="5%">'
            + '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align" onClick="AbrirGestion(' + data[i].ID + ')">'
            + '<span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>'
            + '</button>'
            + '</td>';
          /*if(data[i].FECHA_INI_GESTION == '' || data[i].FECHA_INI_GESTION == null){
									 tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="IniciarGestion('+data[i].ID+')">'+
													  '<span class="glyphicon glyphicon-play" aria-hidden="true"> </span>'+
													'</button>'+
												 '</td>';
										 
										 tabla+=`<td></td>`
									 }else{
									   tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="">'+
													  '<span class="glyphicon glyphicon-stop" aria-hidden="true"></span> '+data[i].FECHA_INI_GESTION+
													'</button>'+
												 '</td>';
									 }*/
          tabla += `<td></td>`

          tabla += '<td align="center" width="5%">'
            + '<button type="button" class="btn btn-default btn-xs ' + ClassColor + '" aria-label="Left Align" onClick="Georeferencia(\'' + data[i].LATITUD_VIS + '\',\''
            + data[i].LONGITUD_VIS + '\',\''
            + data[i].LATITUD_CLI + '\',\''
            + data[i].LONGITUD_CLI + '\',\''
            + data[i].TIPO_GESTION + '\',\''
            + data[i].INTERLOCUTOR + '\',\''
            + data[i].ID + '\')">'
            + '<span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>'
            + '</button>'
            + '</td>'
            + '<td align="center" width="5%">'
            + '<button  type="button" class="btn btn-danger btn-xs" aria-label="Left Align" onClick="Eliminar(' + data[i].ID + ')">'
            + '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'
            + '</button>'
            + '</td>'
            + '</tr>';
          cont++;
        }
        tabla += '<tr>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td></td>'
          + '<td>Total Programados</td>'
          + '<td>' + cont + '</td>'
          + '</tr>'
          + '</tbody>'
          + '</table>';
        Limpiar();
        $("#DvProgPosVenta").html(tabla);

        $('.table').footable();

      } else {
        $("#DvProgPosVenta").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS'
          + '</div>');
      }
    }
  }).fail(function (data) {
    console.error(data);
    $("#DvProgPosVenta").html('<div class="alert alert-warning">' + data.responseText + '</div>');
  });
  UnBlock();
}


///INicio de gestion de visitas
function IniciarGestion(id) {

  if (id == 0) {
    id = $("#g_vis_id").val();
  }
  var id_vendedor = $("#IdVendedor").val();

  // Primero validar si hay gestiones pendientes
  $.ajax({
    url: urlProg,
    type: "POST",
    data: ({
      op: "ValidarGestionPendiente",
      id_vendedor: id_vendedor
    }),
    dataType: "json",
    async: true,
    success: function (respuesta) {
      if (respuesta.tiene_pendiente) {
        Swal.fire({
          icon: 'warning',
          title: 'Gestión pendiente',
          text: 'No es posible iniciar una gestión nueva ya que aún no se ha finalizado la gestión con el cliente ' + respuesta.cliente_en_gestion,
          confirmButtonText: 'Entendido'
        });
      } else {
        // Si no hay gestiones pendientes, proceder a iniciar
        ejecutarIniciarGestion(id);
      }
    }
  }).fail(function (data) {
    console.error(data);
    Swal.fire('Oops..!', 'Error al validar gestiones pendientes', 'error');
  });
}

function ejecutarIniciarGestion(id) {
  $.ajax({
    url: urlProg,
    type: "POST",
    data: ({
      op: "IniciarGestion",
      id: id
    }),
    beforeSend: function () {
      $("#alerta-iniciar-gestion").html(`  <i class="fa-solid fa-spinner fa-spin-pulse"></i> Actualizando...`)
    },
    dataType: "html",
    async: true,
    success: function (data) {

      $("#alerta-iniciar-gestion").html(`<i class="fa fa-play" ></i>&nbsp;Iniciar gestión`)

      if (data == 1) {
        //Swal.fire('Excelente!','Gestión iniciada correctamente','success');
        Swal.fire({
          position: 'top-end',
          icon: 'success',
          title: 'Gestión iniciada correctamente',
          showConfirmButton: false,
          timer: 1500
        })
        $("#myModal").find("button:not(.no-bloquear),input,select,textarea").attr("disabled", false)
        $("#iniciar-gestion").attr("disabled", true)
        $("#iniciar-gestion").find("i").removeClass("fa-play").addClass("fa-stop")
        $("#alerta-iniciar-gestion").hide()

        //solo vendedores tienen acceso a modificar el potencial de compra 	
/*
        if ($("#Rol").val() == 14) {
          $("#g_potencial").attr("disabled", false);
        } else {
          $("#g_potencial").attr("disabled", true);
        }*/
        if (($("#Rol").val() != 14 && $("#Rol").val() != 1) 
        && Excepciones.includes(($("#IdVendedor").val())) == false
        //&& respuesta.CODIGO_SAP_CLI!='10253204'
        ) {
          $("#g_potencial").attr("disabled", true);
        }


      } else {
        Swal.fire('Oops..!', 'Error al intentar iniciar la gestión!', 'error');
      }
    }
  }).fail(function (data) {
    console.error(data);
    $("#alerta-iniciar-gestion").html(`<i class="fa fa-play" ></i>&nbsp;Iniciar gestión`)
  });
}

///INICIO GEORREFERENCIACION
function VerMapa(tipo) {
  var direccion = '';


  var lat1 = $("#latcli").html();
  var lng1 = $("#loncli").html();
  var lat2 = $("#latvis").html();
  var lng2 = $("#lonvis").html();
  if (tipo == 'C') { //cliente
    direccion = $("#latcli").html() + ',' + $("#loncli").html();

  } else {
    direccion = $("#latvis").html() + ',' + $("#lonvis").html();

  }
  /* var mapa = '<iframe width="100%" height="400" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';*/
  //alert('MapaGoogle'+'-'+lat1+'-'+lng1+'-'+lat2+'-'+lng2);
  initMapMarker('MapaGoogle', lat1, lng1, lat2, lng2)
  //$("#MapaGoogle").html(mapa);
}

function Georeferencia(lat0, lng0, lat1, lng1, gestion, codigo, id_vis) {

  console.warn({
    lat0,
    lng0,
    lat1,
    lng1,
    gestion,
    codigo,
    id_vis
  });

    
  if(lat1=='0'){
    lat1=lat0;
  }
  if(lng1=='0'){
    lng1=lng0;
  }

  $("#CoordCli").val($.trim(codigo));
  $("#CoordVis").val($.trim(id_vis));
  var km = '';
  var status = '<button type="button" class="btn btn-danger btn-sm" aria-label="Left Align">'
    + '<span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>'
    + '</button>';
  if (gestion == 'P') {
    if (lat0 != '0' && lng0 != '0' && lat1 != '0' && lng1 != '0') {
      km = getKilometros(lat0, lng0, lat1, lng1);

      if (parseFloat(km) <= 1) {
        status = '<button type="button" class="btn btn-success btn-sm" aria-label="Left Align">'
          + '<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>'
          + '</button>';
      }
    } else {
      km = 'NA';
    }
  } else {
    status = '<button type="button" class="btn btn-info btn-sm" aria-label="Left Align">'
      + '<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>'
      + '</button>';
  }

  $("#gdiferencia").html(km);
  $("#gestado").html(status);
  $("#latvis").html(lat0);
  $("#lonvis").html(lng0);

  $("#latcli").html(lat1);
  $("#loncli").html(lng1);
  $("#ModalGeoreferencia").modal("show");
  VerMapa('V');
}
getKilometros = function (lat1, lon1, lat2, lon2) {
  rad = function (x) {
    return x * Math.PI / 180;
  }
  var R = 6378.137; //Radio de la tierra en km
  var dLat = rad(lat2 - lat1);
  var dLong = rad(lon2 - lon1);
  var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(dLong / 2) * Math.sin(dLong / 2);
  var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  var d = R * c;
  return d.toFixed(3); //Retorna tres decimales
}

function Georeferencia2(lat0, lng0, lat1, lng1 , gestion, codigo, id_vis) {
/*
  var km = '';

  if (lat0 != '0' && lng0 != '0' && lat1 != '0' && lng1 != '0') {
    km = getKilometros(lat0, lng0, lat1, lng1);
    if (isNaN(km)) {
      km = 0;
    }

  } else {
    km = 0;
  }
  return km;*/

  $("#CoordCli").val($.trim(codigo));
  $("#CoordVis").val($.trim(id_vis));
  var km = '';
  var status = '<button type="button" class="btn btn-danger btn-sm" aria-label="Left Align">'
    + '<span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>'
    + '</button>';
  if (gestion == 'P') {
    if (lat0 != '0' && lng0 != '0' && lat1 != '0' && lng1 != '0') {
      km = getKilometros(lat0, lng0, lat1, lng1);

      if (parseFloat(km) <= 1) {
        status = '<button type="button" class="btn btn-success btn-sm" aria-label="Left Align">'
          + '<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>'
          + '</button>';
      }
    } else {
      km = 'NA';
    }
  } else {
    status = '<button type="button" class="btn btn-info btn-sm" aria-label="Left Align">'
      + '<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>'
      + '</button>';
  }

  $("#gdiferencia").html(km);
  $("#gestado").html(status);
  $("#latvis").html(lat0);
  $("#lonvis").html(lng0);
  $("#latcli").html(lat1);
  $("#loncli").html(lng1);
  //$("#ModalGeoreferencia").modal("show");
  VerMapa('V');
 return km;
} ///FIN GEORREFERENCIACION

const consultarProductosSugeridos = async (idGestion) => {

  resetProductosSugeridos(false);

  data = {
    op: 'ConsularProductosSugeridos',
    link: urlProg,
    id: idGestion
  }
  productos = await enviarPeticion(data);

  if (productos.length > 0) {


    op = [
      'CAJA',
      'TABLETA',
      'JARABE',
      'CAPSULA',
      'SACHET',
      'FRASCO',
      'UNGUENTO',
      'AMPOLLA',
      'TUBO',
      'OTRO'
    ];

    div = `<div  class="padre col-md-12 insertado">`

    productos.forEach(producto => {

      div += `
			  <div class="col-xs-12 col-sm-4 col-md-4 colum-1" >
				   <input type="text" class="form-control cl_prod_sug" value="${producto.descripcion}">
			   </div>
			   <div class="col-xs-12 col-sm-3 col-md-3 colum-2">
					<select name="" class="form-control cl_prod_sug"> `;
      for (o of op) {

        if (producto.presentacion == o) {
          div += `<option value="${o}" selected>${o}</option>`
        } else {
          div += `<option value="${o}">${o}</option>`
        }
      }

      div += `</select>
			   </div>
			   <div class="col-xs-12 col-sm-3 col-md-3 colum-3" >
					<input type="text" class="form-control laboratorio cl_prod_sug" value=${producto.lab}"" >
			   </div>
			   <div class="col-xs-12 col-sm-2 col-md-2 colum-4"> 
				   <button class="btn btn-sm btn-default add-productos-sug cl_prod_sug" onClick="addFilaProductosSugeridos(this)" ><i class="fa fa-plus text-info"></i></button>
		<button class="btn btn-sm btn-default remove-prod-sug"  onclick="removeFilaProductosSugeridos(this,${producto.id})"><i class="fa fa-minus text-danger"></i></button>
			   </div>`
    });
    div += `</div>`

    $(".row_productos_sugeridos").prepend(div);
  }

}

const autocompleteLab = () => {

  $('.laboratorio').autocomplete({
    source: function (request, response) {
      $.ajax({
        type: "POST",
        url: urlProg,
        dataType: "json",
        data: {
          op: "list_proveedor",
          term: request.term
        },
        success: function (data) {
          response(data);
        }
      }).fail(function (data) {
        console.error(data);
      });
    },
    minLength: 2,
    search: function () {
      /*$(this).addClass('cargando');*/
    },
    open: function () {
      /*$(this).removeClass('cargando');*/
    },
    select: function (event, ui) {

    }
  });

}

const resetProductosSugeridos = (disabled = false) => {

  $(".row_productos_sugeridos div").remove();

  let html = `
		<div class="padre col-md-12">
			<div class="col-xs-12 col-sm-4 col-md-4 colum-1">
					<input type="text" class="form-control cl_prod_sug">
			</div>
			<div class="col-xs-12 col-sm-3 col-md-3 colum-2">
				<select name="" class="form-control cl_prod_sug">
					<option value="CAJA">CAJA</option>
					<option value="TABLETA">TABLETA</option>
					<option  value="JARABE">JARABE</option>
					<option  value="CAPSULA">CAPSULA</option>
					<option  value="SACHET">SACHET</option>
					<option  value="FRASCO">FRASCO</option>
					<option  value="UNGUENTO">UNGUENTO</option>
					<option  value="AMPOLLA">AMPOLLA</option>
					<option  value="TUBO">TUBO</option>
					<option  value="OTRO">OTRO</option>
				</select>
			</div>
			<div class="col-xs-12 col-sm-3 col-md-3 colum-3">
				<input type="text" class="form-control laboratorio cl_prod_sug" >
			</div>
			<div class="col-xs-12 col-sm-2 col-md-2 colum-4">
				<button class="btn btn-sm btn-default add-productos-sug cl_prod_sug" onclick="addFilaProductosSugeridos(this)" ><i class="fa fa-plus text-info"></i></button>
				<button class="btn btn-sm btn-default remove-prod-sug cl_prod_sug"  onclick="removeFilaProductosSugeridos(this)"><i class="fa fa-minus text-danger"></i></button>
			</div>
		</div>
		`;

  $(".row_productos_sugeridos").append(html);
  $(".cl_prod_sug").attr("disabled", disabled);
  autocompleteLab();
}
/*muestra oculta las opciones de por las que no se hizo venta*/
const compotenteMotivosNoVenta = (hubo_venta = 0, motivo_no_venta = '', motivo_no_venta_cartera = '', motivo_no_venta_cartera_saldo = '') => {
  // reinicia el componente
  $(".hubo_venta button").removeClass("btn-info").prop("disabled", false);
  $(".row_motivo_no_venta").hide();
  $("#motivo_no_venta").val("");
  $(".row_motivos_cartera").hide();
  $("#motivo_no_venta_cartera").val("");
  $(".row_motivos_cartera_saldo").hide();
  $("#motivo_no_venta_cartera_saldo").val("");
  $("#valor_pedidos_tomados").val("$0");

  if (hubo_venta == 1) {
    $(".hubo_venta button:nth-child(1)").addClass("btn-info").prop("disabled", false);
    //llamo la funcion que busca la venta
    valorPedidosDia('');
  } else if (hubo_venta == 2) {
    $(".hubo_venta button:nth-child(2)").addClass("btn-info").prop("disabled", true);
    $(".row_motivo_no_venta").show();
    $("#motivo_no_venta").val(motivo_no_venta);
    if (motivo_no_venta == 4) {
      $(".row_motivos_cartera").show();
      $("#motivo_no_venta_cartera").val(motivo_no_venta_cartera);
      if (motivo_no_venta_cartera == 1) {
        $(".row_motivos_cartera_saldo").hide();
        $("#motivo_no_venta_cartera_saldo").val(motivo_no_venta_cartera_saldo);
      }
    }

  }

}

// componente tipo de gestion
const componenteTipoGestion = (tipo, bloquear = false) => {
  //resetea
  $(".venta_concluida_por").removeClass("btn-info");
  $(".card_evidencias").hide();
  switch (tipo) {

    case "LLamada":
      $(".card_evidencias button:nth-child(1)").addClass("btn-info");
      break;
    case "Whatsapp":
      $(".card_evidencias button:nth-child(2)").addClass("btn-info");
      break;
    case "Visita":
      $(".card_evidencias button:nth-child(3)").addClass("btn-info");
      break;
    case "No gestionado":
      $(".card_evidencias button:nth-child(4)").addClass("btn-info");
      break;
  }

  $(".venta_concluida_por").prop("disabled", bloquear)
}

//compotente pos 
const resetComponentePos = () => {
  //resetea
  $(".btn-pos").removeClass("btn-info");
  $("#g_surtido").val("");
  $("#t_surtido").val("");
  $("#g_servicio").val("");
  $("#t_servicio").val("");
  $("#g_precio").val("");
  $("#t_precio").val("");

}

const resetComponeteEvidenciasWhatsApp = (bloquear = false) => {
  ids = ['evidencia1', 'evidencia2', 'evidencia3'];

  ids.forEach((item, idx) => {
    $("#" + item).removeClass("subido").removeClass("lleno").removeClass("card_selected");
    $(".botones_acction" + (idx + 1)).hide();
    $(".canvas").show();
    deleteConextoCanvas((idx + 1))
  });
  $(".canvas").prop("disabled", bloquear);
}

const bloquearCamposGestion = () => {

  resetComponeteEvidenciasWhatsApp(true);
  resetProductosSugeridos(true);
  compotenteMotivosNoVenta();
  componenteTipoGestion('', true);
  $("#g_potencial").prop("disabled", true);
  $(".btn-contesto").prop("disabled", true);
  $(".btn-hubo-contacto").prop("disabled", true);
  $("#nombre_contacto").prop("disabled", true);
  $(".btn-hubo-venta").prop("disabled", true);
  $(".btn-pos,.btn-pos2").prop("disabled", true);
  $("#g_log_car").val("").prop("disabled", true);
  $("#g_log_jur").val("").prop("disabled", true);
  $(".btn-logro-objetivo").prop("disabled", true);
  $(".btn-invito_evento").prop("disabled", true);
  $(".btn-head").prop("disabled", true);
  $("#g_nota_general").prop("disabled", true);
}

const limpiarCamposGesion = () => {

  resetComponeteEvidenciasWhatsApp(false);
  resetProductosSugeridos(false);
  compotenteMotivosNoVenta();
  componenteTipoGestion('', false);
  $("#g_vis_id").val("0");
  $("#g_tipo_prog").val("");
  $("#g_codigo_sap").val("");
  $("#g_ciudad").val("");
  $("#g_fecha").val("");
  $("#g_cliente").val("");
  $("#g_razon").val("");
  $("#g_vendedor").val("");
  $("#g_email").val("");
  $("#g_potencial").val("");
  //$("#txt").val("");
  //$("#lat").val("0");
  //$("#lng").val("0");
  //venta
  $("#g_obj_ven").val("");
  $(".btn-hubo-contacto").removeClass("btn-info");
  $(".btn-contesto").removeClass("btn-info");
  $("#nombre_contacto").val("");
  $(".btn-pos i").removeClass("fa-check");
  $(".btn-pos2").val("");
  $("#t_surtido").val("");
  $("#t_precio").val("");
  $("#t_servicio").val("");
  $("#g_obj_car").val("");
  $("#g_log_car").val("");
  $("#g_obj_jur").val("");
  $("#g_log_jur").val("");
  $(".btn-invito_evento").removeClass("btn-info");
  $(".btn-logro-objetivo").removeClass("btn-info");
  $("#g_nota_general").val("");
  $("#reprogramar_horarios").hide();
  $("#reprogramar_fechas").hide();
  $("#guardar_reprogramar").hide();
  $("#g_reprogramar_fecha").val("");
  $("#div_g_fecha_reprogramada").hide();
  $("#g_fecha_reprogramada").text('');
  $("#p_cartera").html('')
  $("#c_cartera").html('')
  $("#p_ventas").html('')
  $("#c_ventas").html('')
  $("#potencial_tmp").val(0);
  $("#g_cartera").val("");
  $("#g_cartera_saldos").val("");
  $(".row_motivos_cartera_saldo2").hide();
  $("#p_cartera").html("");
  $("#pcj_cartera").html("");
  $("#c_cartera").html("");
  $("#p_ventas").html("");
  $("#pcj_ventas").html("");
  $("#c_ventas").html("");
  $("#g_telefono").html("");
  $("#g_org_cliente").val("0");
  $("#emailCliente").val("");
  $("#cupo_credito").html(formatNum(0, '$'));
  $("#cupo_utilizado").html(formatNum(0, '$'));
  $("#cupo_disponible").html(formatNum(0, '$'));
  $("#cartera_10_dias").val("$0");
  $("#btn-tomar-pedido").hide();
  $("#alerta-long-lat").hide();

}


const top10_materiales = (codigo_sap, org) => {

  let ano = new Date().getFullYear();
  let mes = new Date().getMonth() - 5;

  return new Promise((resolve, reject) => {

    $.ajax({
      type: "POST",
      url: "../models/PW-SAP.php",
      beforeSend: function () {},
      data: ({
        op: 'B_TOP20_MATERIALES',
        cod: codigo_sap,
        org: org,
        ano: ano,
        mes: mes
      }),
      dataType: "json",
      async: true,
      success: function (data) {
        resolve(data);

      }
    }).fail(function (error) {
      reject(error);
    });
  });

}


const ultimoContacto = async (codigo_sap, id_usuario) => {

  try {
    data = {
      link: urlProg,
      op: 'ultimocontacto',
      codigo_sap,
      id_usuario
    }
    const resp = await enviarPeticion(data);
    console.log({
      resp
    })
    if (resp) {
      $("#nombre_contacto").val(resp.nombre_contacto)
    }

  } catch (e) {
    console.error(e)
  }

}
const contarVisitas = (codigo_sap) => {

  return enviarPeticion({
    op: 'cont_visitas_cliente',
    link: '../models/ProgramacionCliente.php',
    codigo_sap
  })
} 

//ESTOY HACIENDO LO DEL CORREO
const AbrirGestion = async (idGestion) => {

  $('#myModal').modal('show');

  limpiarCamposGesion();

  try {

    //await showLoadingSwalAlert2();
    ///LIMPIA LOS CAMPOS DE EVIDENCIAS DE WHATSAPP
    $("#listFacturasPosVenta").html('');
    resetComponeteEvidenciasWhatsApp();
    resetProductosSugeridos();
    compotenteMotivosNoVenta();
    componenteTipoGestion();


    const data = {
      op: 'GestionVisitas',
      link: urlProg,
      id: idGestion
    }

    let respuesta = await enviarPeticion(data);

    respuesta = respuesta[0];

    if (respuesta.length == 0) {
      Swal.fire("Alerta", "No se encontraron datos relacionados, por favor consulte al area de sistemas", "warning");
      return;
    }


    if (respuesta.DIAS_FALTANTES > 0 || (respuesta.ESTADO == 'C' || respuesta.ESTADO == 'V')) {
      Swal.fire("Alerta", "No se puede gestionar programaciones de fechas pasadas,posteriores,contactadas o gestionadas", "warning");
      bloquearCamposGestion();
      $("#guardar-gestion").attr("disabled", true);

      return;
    }


    if (respuesta.FECHA_INI_GESTION != '1900-01-01') {
      $("#myModal").find("button:not(.no-bloquear),input,select,textarea").attr("disabled", false)
      $("#iniciar-gestion").attr("disabled", true)
      $("#iniciar-gestion").find("i").removeClass("fa-play").addClass("fa-stop")
      $("#alerta-iniciar-gestion").hide();
    } else {
      $("#myModal").find("button:not(.no-bloquear),input,select,textarea").attr("disabled", true);
      $("#iniciar-gestion").find("i").removeClass("fa-stop").addClass("fa-play")
      $("#alerta-iniciar-gestion").show();
      $("#iniciar-gestion").attr("disabled", false);
      /*Inicio código de Christian bula 2024-03-14 para editar los objetivos de la gestion*/
      if (respuesta.ESTADO_VISITA === 'P') {
        $("#g_obj_ven,#g_obj_car, #g_obj_jur").attr("disabled", false);
        $("#btn-upd-obj-ven,#btn-upd-obj-car,#btn-upd-obj-jur").attr("disabled", false);
      }

      /*Fin código de Christian bula 2024-03-14 para editar los objetivos de la gestion*/
    }

    //BLOQUEA LA GESTION SI FUE REPROGRAMADO	

    if (respuesta.REPROGRAMADO == "2") { //se reprograma para otro dia 
      if (respuesta.VALIDAR_REPROGRAMAR == 1) {
        $("#g_fecha_reprogramada").text(respuesta.FECHA_HORA_REPROGRAMADO);
        bloquearCamposGestion();
        $("#div_g_fecha_reprogramada").show();
      }
    }

    //asigno datos hidden
    $("#g_vis_id").val(idGestion);
    $("#g_tipo_prog").val(respuesta.TIPO_PROGRAMACION);
    $("#g_codigo_sap").val(respuesta.CODIGO_SAP);
    $("#g_org_cliente").val(respuesta.ORGANIZACION_VENTAS);

    //Cliente
    $("#g_fecha").html(respuesta.FECHA_VISITA);
    $("#g_cliente").html(respuesta.NOMBRES);
    $("#g_razon").html(respuesta.RAZON_COMERCIAL);
    $("#g_ciudad").html(respuesta.CIUDAD);
    $("#g_potencial").val(formatNum(respuesta.POTENCIAL, '$')).attr("disabled",false);
    $("#g_telefono").html(respuesta.TELEFONO);
    $("#emailCliente").val(respuesta.EMAIL);
    //Vendedor
    $("#g_usr_id_vis").val(respuesta.ID_V);
    $("#g_vendedor").html(respuesta.NOMBRE_VENDEDOR);
    $("#g_email").html(respuesta.EMAIL_VENDEDOR);
    //CONTACTO Y VENTAS
    $("#g_obj_ven").val(respuesta.OBJETIVO_VENTA); //Objetivo de ventas	
    $("#g_obj_car").val(respuesta.OBJETIVO_CARTERA);
    $("#g_obj_jur").val(respuesta.OBJETIVO_JURIDICA);

    //const ult=ultimoContacto(respuesta.CODIGO_SAP_CLI, $("#idUser").val());
    if (respuesta.CODIGO_SAP_CLI != '0') {

      //ultimoContacto(respuesta.CODIGO_SAP_CLI, $("#idUser").val())

      presupuestoCartera(respuesta.CODIGO_SAP_CLI);
      // console.log("consultas de sap")
      presupuestoVentas(respuesta.CODIGO_SAP_CLI);

      //carteraMas10dias(respuesta.CODIGO_SAP_CLI, respuesta.ORGANIZACION_VENTAS);

      cargarFacturasPosVenta(respuesta.CODIGO_SAP_CLI);

      //InfocupoCredito(respuesta.CODIGO_SAP_CLI); consulta v_cartera 

    }

    //Tipo de gestion 
    switch (respuesta.VENTA_CONCLUIDA_POR.trim()) {
      case "LLamada":
        $(".btn-tipo-gestion button:nth-child(1)").addClass("btn-info");
        break;
      case "Whatsapp":
        $(".btn-tipo-gestion button:nth-child(2)").addClass("btn-info");
        $(".card_evidencias").show();
        mostrarEvidencias(idGestion);
        break;
      case "Visita":
        $(".btn-tipo-gestion button:nth-child(3)").addClass("btn-info");
        break;
      case "No gestionado":
        $(".btn-tipo-gestion button:nth-child(4)").addClass("btn-info");
        break;
    }
    //COMTESTO LLAMADA O SE HIZO LA VISITA
    if (respuesta.CONTESTO.trim() != '') {
      $('.btn-contesto:contains("' + respuesta.CONTESTO.trim() + '")').addClass("btn-info");
    }


    if (respuesta.CONTESTO.trim() == 'S') {

      if (respuesta.ESTADO_VISITA == 'C') { //hubo contacto
        $('.btn-hubo-contacto:contains("Si")').addClass("btn-info");
        $("#nombre_contacto").val(respuesta.NOMBRE_CONTACTO);

        if (respuesta.CODIGO_SAP_CLI != '0' && respuesta.CODIGO_SAP_CLI != '') {
          $("#btn-tomar-pedido").show();
        }

      } else {
        $('.btn-hubo-contacto:contains("No")').addClass("btn-info");
        $("#nombre_contacto").val(respuesta.NOMBRE_CONTACTO);
        $("#btn-tomar-pedido").hide();
      }

      $("#motivo_no_venta").val(respuesta.RAZON_NO_VENTA);
      $("#motivo_no_venta_cartera").val(respuesta.MOTIVOS_CARTERA);
      $("#motivo_no_venta_cartera_saldo").val(respuesta.MOTIVOS_SALDO_VENCIDO);
      if (respuesta.PIDIO_VENTA == 'S') {
        $('.btn-hubo-venta:contains("Si")').addClass("btn-info");
        $(".opciones_hubo_venta").show();
        $(".row_valor_venta").show();
        $(".row_motivo_no_venta").hide();
        $(".row_motivos_cartera").hide();
        $(".row_motivos_cartera_saldo").hide();

      } else {
        $('.btn-hubo-venta:contains("No")').addClass("btn-info");
        $(".row_valor_venta").hide();
        $(".row_motivo_no_venta").show();

        if ($("#motivo_no_venta").val() == 4) {
          $(".row_motivos_cartera").show();

          if ($("#motivo_no_venta_cartera").val() == 1) {
            $(".row_motivos_cartera_saldo").show();
          } else {
            $(".row_motivos_cartera_saldo").hide();
          }
        } else {
          $(".row_motivos_cartera").hide();
        }
      }
      //pos

      if (respuesta.LLEGO_PEDIDO == 'S') {
        $(".btn-pos-llego-tiempo button:nth-child(2)").find("i").addClass("fa-check");
      }
      if (respuesta.LLEGO_PEDIDO == 'N') {
        $(".btn-pos-llego-tiempo button:nth-child(3)").find("i").addClass("fa-check");
      }
      if (respuesta.LLEGO_PEDIDO == 'NR') {
        $(".btn-pos-llego-tiempo button:nth-child(1)").find("i").addClass("fa-check");
      }

      if (respuesta.LLEGO_COMPLETO == 'S') {
        $(".btn-pos-llego-completo button:nth-child(2)").find("i").addClass("fa-check");
      }
      if (respuesta.LLEGO_COMPLETO == 'N') {
        $(".btn-pos-llego-completo button:nth-child(3)").find("i").addClass("fa-check");
      }
      if (respuesta.LLEGO_COMPLETO == 'NR') {
        $(".btn-pos-llego-completo button:nth-child(1)").find("i").addClass("fa-check");
      }

      if (respuesta.PRECIO_ACORDADO == 'S') {
        $(".btn-pos-precio button:nth-child(2)").find("i").addClass("fa-check");
      }
      if (respuesta.PRECIO_ACORDADO == 'N') {
        $(".btn-pos-precio button:nth-child(3)").find("i").addClass("fa-check");
      }
      if (respuesta.PRECIO_ACORDADO == 'NR') {
        $(".btn-pos-precio button:nth-child(1)").find("i").addClass("fa-check");
      }

      if (respuesta.LLEGO_BUEN_ESTADO == 'S') {
        $(".btn-pos-buen-estado button:nth-child(2)").find("i").addClass("fa-check");
      }
      if (respuesta.LLEGO_BUEN_ESTADO == 'N') {
        $(".btn-pos-buen-estado button:nth-child(3)").find("i").addClass("fa-check");
      }
      if (respuesta.LLEGO_BUEN_ESTADO == 'NR') {
        $(".btn-pos-buen-estado button:nth-child(1)").find("i").addClass("fa-check");
      }

      //Encuesta Ventas
      $("#g_precio").val(respuesta.PRECIO_VENTA); //Precio
      $("#g_servicio").val(respuesta.SERVICIO_VENTA); //Servicio
      $("#g_surtido").val(respuesta.SURTIDO_VENTA); //Surtido
      $("#g_pidio").val(respuesta.PIDIO_VENTA); //Pidio
      //Textos
      $("#t_precio").val(respuesta.TEXTO_PRECIO);
      $("#t_surtido").val(respuesta.TEXTO_SURTIDO);
      $("#t_servicio").val(respuesta.TEXTO_SERVICIO);

      $("#g_log_car").val(respuesta.LOGRO_CARTERA);
      $("#g_cartera").val(respuesta.G_CARTERA);

      if (respuesta.G_CARTERA == 1) {
        $(".row_motivos_cartera_saldo2").show();
      }
      $("#g_cartera_saldos").val(respuesta.G_CARTERA_SALDOS);

      $("#g_log_jur").val(respuesta.LOGRO_JURIDICA);

      if (respuesta.INVITO_EVENTO != '') {
        $(".btn-invito_evento:contains('" + respuesta.INVITO_EVENTO + "')").addClass("btn-info");
      }
      if (respuesta.LOGRO_OBJETIVO != '') {
        $(".btn-logro-objetivo:contains('" + respuesta.LOGRO_OBJETIVO + "')").addClass("btn-info");
      }
      consultarProductosSugeridos(respuesta.ID);
    }

    $("#g_nota_general").val(respuesta.NOTA_GENERAL_GESTION);

    if (respuesta.CONTESTO.trim() == 'N') {

      $('.btn-hubo-contacto:contains("No")').addClass("btn-info").attr("disabled", true);
      if (respuesta.PIDIO_VENTA == 'N') {
        $('.btn-hubo-venta:contains("No")').addClass("btn-info").attr("disabled", true);;
      }
      $(".btn-pos-llego-tiempo button:nth-child(1)").find("i").addClass("fa-check")
      $(".btn-pos-llego-completo button:nth-child(1)").find("i").addClass("fa-check")
      $(".btn-pos-precio button:nth-child(1)").find("i").addClass("fa-check")
      $(".btn-pos-buen-estado button:nth-child(1)").find("i").addClass("fa-check");
      resetProductosSugeridos(true);
      $("#g_log_car").attr("disabled", true);
      $("#g_log_jur").attr("disabled", true);
      $(".btn-logro-objetivo:contains('No')").addClass("btn-info").attr("disabled", true);
    }

    //dissminSwal();
    //solo vendedores tienen acceso a modificar el potencial de compra 	


    if (($("#Rol").val() == 14 || $("#Rol").val() == 1) 
       && Excepciones.includes(($("#IdVendedor").val())) == false
       //&& respuesta.CODIGO_SAP_CLI!='10253204'
    ) {

    if (respuesta.CODIGO_SAP_CLI != '0') {

      //si la gestion es presencial 
      if (respuesta.TIPO_GESTION == 'P' ) { 

        contarVisitas(respuesta.CODIGO_SAP_CLI)
          .then(resp => {
            console.warn({
              resp
            })
            if (resp.n > 1) {

              if (respuesta.LATITUD == '0' || respuesta.LONGITUD == '0') {
                $("#iniciar-gestion").attr("disabled", true);
                $("#guardar-gestion").attr("disabled", true);
                $("#alerta-long-lat").find("span").text("No se detecto coordenadas del clientes, por favor solicitar actualizar las coordenadas.")
                $("#alerta-long-lat").show();
                return;

              }

              if ($("#lng").val() == '0' || $("#lat").val() == '0') {
                $("#iniciar-gestion").attr("disabled", true);
                $("#guardar-gestion").attr("disabled", true);
                $("#alerta-long-lat").find("span").text("No se ha detectado tús coordenadas actuales, por favor verifica el GPS del dispositivo.");
                $("#alerta-long-lat").show();
                return;

              }
              c = {
                lat_actual: $("#lat").val(),
                long_act: $("#lng").val(),
                lat_cli: respuesta.LATITUD,
                long_cli: respuesta.LONGITUD
              }

              km = Georeferencia2($("#lat").val(), $("#lng").val(), respuesta.LATITUD, respuesta.LONGITUD,respuesta.TIPO_GESTION,respuesta.CODIGO_SAP_CLI,idGestion);
              console.log({
                km
              })
              if (parseFloat(km) > 1) {
                $("#iniciar-gestion").attr("disabled", true);
                $("#guardar-gestion").attr("disabled", true);
                $("#alerta-long-lat").find("span").html("El sistema detecto que no te encuetras en el punto. <br> <small>tus coordenadas Lat :" + $("#lat").val() + ", long =" + $("#lng").val() + " </small> <br> <small>Coordenadas del cliente  Lat :" + respuesta.LATITUD + " , long:" + respuesta.LONGITUD + "</small><br><small class='text-danger'>Distancia " + km + "</small>");
                $("#alerta-long-lat").show();
                return;
              }

            }
          })
      }// 

    }
    } else {
      $("#g_potencial").attr("disabled", true);
    }

  } catch (e) {
    console.error(e)
  }

}


function uploadAjax() {
  var inputFileImage = document.getElementById('Imgevidencia');
  var file = inputFileImage.files[0];
  var data = new FormData();
  var date = new Date();
  var nombre = 'IMG_' + $.trim($("#GrupoArticulo").val()) + date.getDate() + date.getDay() + date.getFullYear() + date.getSeconds();
  data.append('archivo', file);
  data.append('op', 'SUBIR');
  data.append('nombre', nombre);
  var url = urlProg;
  $.ajax({
    url: url,
    type: "POST",
    contentType: false,
    data: data,
    processData: false,
    cache: false,
    success: function (data) {
      console.log(data)
      if (data != "true") {
        nombre = '';
      }
    }
  }).always(function (data) {
    console.log(data);
  });
  return nombre;
}

function ContactoCliente() {
  Swal.fire({
    title: "Hubo contacto con el cliente?",
    text: "Despues de aceptar no podra reversar la operacion!",
    type: "question",
    showCancelButton: true,
    confirmButtonColor: "#82ED81",
    cancelButtonColor: "#FFA3A4",
    confirmButtonText: "Si, hubo",
    cancelButtonText: "No, Hubo",
    closeOnConfirm: true,
    closeOnCancel: false
  }).then((result) => {
    if (result.value) {
      Guardar(1);
    } else {
      Guardar(0);
    }
  });
}

const agregarProductoSugerido = async (data) => {

  try {
    const respuesta = await enviarPeticion(data);

    if (!respuesta.ok) {
      console.log("error al guardar ", data)
    }
  } catch (e) {
    console.error(e)
  }


}

const dataProductosSugeridos = (id_programacion) => {

  let productos = [];
  let link = urlProg;
  let op = 'Guardar_material_sugerido';

  $(".row_productos_sugeridos div.padre").each(function (index) {

    if (!$(this).hasClass("insertado")) {
      let colum1 = $(this).find("div.colum-1");
      let colum2 = $(this).find("div.colum-2");
      let colum3 = $(this).find("div.colum-3");
      let colum4 = $(this).find("div.colum-4");

      let descripcion = colum1.find("input").val().trim();
      let presentacion = colum2.find("select").val();
      let laboratorio = colum3.find("input").val().trim().split("-").shift();

      if (laboratorio == undefined) {
        laboratorio = colum3.find("input").val()
      }

      if (descripcion != '' && presentacion != '' && laboratorio.length != '') {

        agregarProductoSugerido({
          descripcion,
          presentacion,
          laboratorio,
          id_programacion,
          op,
          link
        })
      }
    }

  });

}


const validacionGestion = () => {

  //tipo de gestion  fa-car-on:visita fa-whatsapp:whatsapp fa-phone:llamada
  const tipo_gestion = $(".btn-tipo-gestion button");
  let des_tipo = '';
  const potencial = unformatNum($("#g_potencial").val());
  const Rol = $.trim($("#Rol").val());
  let sw = true;


  let llego_pedido = null;
  let llego_completo = null;
  let precio_acordado = null;
  let llego_buen_estado = null;


  if (
    potencial == 0 && (
      Rol == 14 //Ventas
    )
  ) {
    sw = false;
    Swal.fire('Oops..!', "Debe diligenciar el campo del potencial", 'error');
    return;
  }

  tipo_gestion.each(function () {

    if ($(this).attr("class").indexOf("btn-info") != -1) {
      des_tipo = $(this).text().trim()
    }

  })
  //para todos los roles
  if (des_tipo == '') {
    Swal.fire("Validación", "Debe seleccionar el tipo de gestión", "warning");
    sw = false;
    return;
  }
  //valida si se monto una imagen de wp para todos los roles
  if (des_tipo == 'WhatsApp') {
    //valido si no hay imagenes cargadas    
    let cont = 0;

    $(".card_evidencias canvas").each(function (index) {
      canva = $(this);

      if (canva.attr("class").indexOf("lleno") != -1) {
        cont++;
      }
    })

    if (cont == 0) {
      Swal.fire("Valiación", "Debe cargar una imagen de evidencia de gestión por WhatsApp", "warning");
      sw = false;
      return;
    }
    //valida si hay facturas en pos venta 
    n_fact_pos_Ventas =$("#table-list-facturas tbody tr").length ;

    if(n_fact_pos_Ventas>0){

    }

  }


  //valido si contesto 
  const btn_contesto = $(".btn-contesto.btn-info").attr("class") == undefined ? 'U'
    : $(".btn-contesto.btn-info").text().trim() == 'Si' ? 'S' : 'N';
  const btn_hubo_contacto = $(".btn-hubo-contacto.btn-info").attr("class") == undefined ? 'U'
    : $(".btn-hubo-contacto.btn-info").text().trim() == 'Si' ? 'S' : 'N';
  const btn_hubo_venta = $(".btn-hubo-venta.btn-info").attr("class") == undefined ? 'U'
    : $(".btn-hubo-venta.btn-info").text().trim() == 'Si' ? 'S' : 'N';
  const recaudo_cartera = $(".btn_recaudo.btn-info").text().trim() == 'Si' ? 'S' : 'N';

  const btn_logro_objetivo = $(".btn-logro-objetivo.btn-info").attr("class") == undefined ? 'U'
    : $(".btn-logro-objetivo.btn-info").text().trim() == 'Si' ? 'S' : 'N';

  if (btn_contesto == 'U') {
    Swal.fire("Valiacion", "Debe indicar si el cliente contesto", "warning");
    sw = false;
    return;
  }
  if (btn_hubo_contacto == 'U') {
    Swal.fire("Valiacion", "Debe indicar si hubo contacto con el cliente", "warning");
    sw = false;
    return;
  }


  if (btn_contesto == 'S') {
    //valid que reponda los requeridos

    if ($("#nombre_contacto").val().trim() == '') {
      Swal.fire("Validación", "Debe digitar el nombre del contacto", "warning");
      sw = false;
      return;
    }


    //solo para televentas y ventas y transferencistas 

    if (Rol == 12 || Rol == 11 || Rol == 14) {

      if (btn_hubo_venta == 'U') {
        Swal.fire("Valiacion", "Debe indicar si hubo venta", "warning");
        sw = false;
        return;
      }

      if (btn_hubo_venta == 'N') {

        if ($("#motivo_no_venta").val() == '') {
          Swal.fire("Validación", "Debe seleccionar el motivo de no venta", "warning");
          sw = false;
          return;
        }

        if ($("#motivo_no_venta").val() == 4) {
          if ($("#motivo_no_venta_cartera").val() == '') {
            Swal.fire("Validación", "Debe seleccionar el motivo de cartera", "warning");
            sw = false;
            return;
          }
        }

        if ($("#motivo_no_venta_cartera").val() == 1) {
          if ($("#motivo_no_venta_cartera_saldo").val() == '') {
            Swal.fire("Validación", "Debe seleccionar el motivo del saldo vencido", "warning");
            sw = false;
            return;
          }
        }
      }

    }
    
    //MANEJO CON BOTONES 
    //POS VENTA  
    //solo para  ventas y televentas 


    if (Rol == 14 || Rol == 12 || Rol == 1) {

      llego_pedido        = $(".btn-pos-llego-tiempo").find("button i").hasClass("fa-check") ? true : false;
      llego_completo      = $(".btn-pos-llego-completo").find("button i").hasClass("fa-check") ? true : false;
      precio_acordado     = $(".btn-pos-precio").find("button i").hasClass("fa-check") ? true : false;
      llego_buen_estado   = $(".btn-pos-buen-estado").find("button i").hasClass("fa-check") ? true : false;

      console.log({
        llego_pedido,llego_completo,precio_acordado,llego_buen_estado
      })
      if (!llego_pedido) {
        Swal.fire("Validación", "Debe reponder si el pedido llego a tiempo.", "warning");
        sw = false;
        return;
      }
      if (!llego_completo) {
        Swal.fire("Validación", "Debe reponder si el pedido llego completo.", "warning");
        sw = false;
        return;
      }
      if (!precio_acordado) {
        Swal.fire("Validación", "Debe reponder si el pedido llego con el precio acordado.", "warning");
        sw = false;
        return;
      }
      if (!llego_buen_estado) {
        Swal.fire("Validación", "Debe reponder si el pedido llego en buen estado.", "warning");
        sw = false;
        return;
      }

      //valido la ecuesta 
      const surtido_venta = $("#g_surtido").val();
      const servicio_venta = $("#g_servicio").val();
      const precio_venta = $("#g_precio").val();
      console.log({
        surtido_venta,servicio_venta,precio_venta
      })
      if(surtido_venta==null){
        Swal.fire("Validación", "Debe indicar la encuesta sobre el surtido.", "warning");
        sw = false;
        $("#g_surtido").focus();
        return;  
      }
      if(servicio_venta==null){
        Swal.fire("Validación", "Debe indicar la encuesta sobre el servicio.", "warning");
        sw = false;
        $("#g_servicio").focus();
        return;  
      }
      if(precio_venta==null){
        Swal.fire("Validación", "Debe indicar la encuesta sobre el precio.", "warning");
        sw = false;
        $("#g_precio").focus();
        return;  
      }

    }

    /*
		if(recaudo_cartera=='N'){
			if($("#g_criterio_cartera").val()=='0'){
			  	Swal.fire("Validación","Debe seleccionar el motivo de no recaudo","warning");
				sw =false;
				return ;    
			}
		}*/

    if (btn_logro_objetivo == 'U') {

      if ($("#Rol").val() == 17 || $("#Rol").val() == 72) {
        Swal.fire("Validación", "Debe indicar si se logró el objetivo de cartera.", "warning");
      } else {
        Swal.fire("Validación", "Debe indicar si se logró el objetivo de venta.", "warning");
      }

      $(".btn-logro-objetivo").focus();
      sw = false;
      return;
    }
  }

  return sw;

}

const respuestaFaceButton = (clase) => {

  respuesta = $("." + clase).find("button i.fa-check").attr("class");
  if (respuesta == undefined) return;
  return respuesta.indexOf("fa-face-meh-blank") != -1 ? 'NR' : respuesta.indexOf("fa-face-smile") != -1 ? 'S' : 'N'
}

let cambio_potencial = 0;

const guardarGesion = async () => {

  try {
    cambio_potencial = 0;
    const id = $("#g_vis_id").val();
    let selectedTipoG = $(".btn-tipo-gestion button").hasClass("btn-info");

    if (!selectedTipoG) {
      Swal.fire("Alerta", "Por favor seleccione el tipo de gestion que se hizo", "warning");
      $(".btn-tipo-gestion button:nth-child(1)").focus();
      return;
    }

    if ($("#reprogramar_horarios").is(":visible")) {
      reprogramarHoy();
      return;
    }
    if ($("#reprogramar_fechas").is(":visible")) {

      if ($("#g_reprogramar_fecha").val() == '') {
        Swal.fire("Alerta", "Debe seleccionar la fecha de programacion!", "warning");
        return;
      }
      reprogramarFecha();
      return;
    }

    //btnTipoGestion=$(".btn-tipo-gestion button.btn.info").find("i").hasClass("fa-xmark");

    const tipo_gestion = $(".btn-tipo-gestion .btn-info").find("i").attr("class");

    if (tipo_gestion.indexOf("fa-xmark") == -1) {
      const valido = validacionGestion();
      if (!valido) {
        return;
      }

    }


    if (tipo_gestion.indexOf("fa-car-on") != -1) {
      tipoG = 'Visita';
    } else if (tipo_gestion.indexOf("fa-whatsapp") != -1) {
      tipoG = 'Whatsapp';
    } else if (tipo_gestion.indexOf("fa-phone") != -1) {
      tipoG = 'LLamada';
    } else {
      tipoG = 'No gestionado';
    }

    const contesto = $(".btn-contesto.btn-info").text().trim() == 'Si' ? 'S' : 'N';
    //valido si contesto 
    const hubo_contacto = $(".btn-hubo-contacto.btn-info").text().trim() == 'Si' ? '1' : '0';
    const hubo_venta = $(".btn-hubo-venta.btn-info").text().trim() == 'Si' ? 'S' : 'N';
    //OPCIONES no venta 
    const motivo_no_venta = $("#motivo_no_venta").val();
    const motivo_no_venta_cartera = $("#motivo_no_venta_cartera").val();
    const motivo_no_venta_cartera_saldo = $("#motivo_no_venta_cartera_saldo").val();
    const nota_general_gestion = $("#g_nota_general").val().trim();
    //recaudo 


    const logro_objetivo = $(".btn-logro-objetivo.btn-info").text().trim() == 'Si' ? 'S' : 'N';
    const invito_evento = $(".btn-invito_evento.btn-info").text().trim() == 'Si' ? 'S' : 'N';
    const venta_concluida_x = tipoG;
    const nombre_contacto = $("#nombre_contacto").val();
    const recaudo_cartera = '' /*$(".btn_recaudo.btn-info").text().trim()       =='Si' ? 'S' :'N'*/ ;
    const motivo_no_recaudo = '0';
    const logro_cartera = $("#g_log_car").val()
    const tipo_recaudo = '';
    const pidio_venta = hubo_venta;
    const motivo_no_pidio = $("#motivo_no_venta").val();
    const surtido_venta = $("#g_surtido").val();
    const servicio_venta = $("#g_servicio").val();
    const precio_venta = $("#g_precio").val();
    const logro_venta = /*$("#g_log_ven").val()*/ '';
    const comen_venta = /*$("#g_comen_ven").val()*/ '';
    const logro_juridica = $("#g_log_jur").val();
    //POS VENTA
    const llego_pedido = respuestaFaceButton('btn-pos-llego-tiempo');
    const llego_completo = respuestaFaceButton('btn-pos-llego-completo');
    const precio_acordado = respuestaFaceButton('btn-pos-precio');
    const llego_buen_estado = respuestaFaceButton('btn-pos-buen-estado');

    /* si se 
    const llego_pedido      = $("#llego_pedido").val();
    const llego_completo    = $("#llego_completo").val();
    const precio_acordado   = $("#precio_acordado").val();
    const llego_buen_estado = $("#llego_buen_estado").val();*/
    //COMENTARIO VENTAS
    const texto_surtido = $("#t_surtido").val();
    const texto_servicio = $("#t_servicio").val();
    const texto_precio = $("#t_precio").val();
    const latitud = $("#lat").val();
    const longitud = $("#lng").val();
    const contacto = hubo_contacto;
    const potencial = unformatNum($("#g_potencial").val());
    const codigo_sap = $.trim($("#g_codigo_sap").val());
    const op = 'Actualizar';
    const link = urlProg;
    let sw_gestion_realizada = true;

    const potencial_anterior = $("#potencial_tmp").val();
    const g_cartera = $("#g_cartera").val();
    const g_cartera_saldos = $("#g_cartera_saldos").val();

    if (unformatNum($("#g_potencial").val()) != unformatNum($("#potencial_tmp").val()) && unformatNum($("#potencial_tmp").val()) > 0) {
      cambio_potencial = 1;
    }


    //----Nuevo para guardar los objetivos 
    const obj_cartera = $("#g_obj_car").val();
    const obj_juridica = $("#g_obj_jur").val();
    const obj_ventas = $("#g_obj_ven").val();

    data_send = {
      op,
      link,
      id,
      venta_concluida_x,
      nombre_img_evidencia: '',
      motivo_no_recaudo,
      recaudo_cartera,
      logro_cartera,
      tipo_recaudo,
      pidio_venta,
      motivo_no_pidio,
      surtido_venta,
      servicio_venta,
      precio_venta,
      logro_venta,
      comen_venta,
      logro_juridica,
      llego_pedido,
      llego_completo,
      precio_acordado,
      llego_buen_estado,
      texto_surtido,
      texto_servicio,
      texto_precio,
      latitud,
      longitud,
      sw_gestion_realizada,
      contacto,
      potencial,
      codigo_sap,
      logro_objetivo,
      invito_evento,
      contesto,
      nombre_contacto,
      motivo_no_venta,
      motivo_no_venta_cartera,
      motivo_no_venta_cartera_saldo,
      nota_general_gestion,
      cambio_potencial,
      potencial_anterior,
      g_cartera_saldos,
      g_cartera,
      //----nuevo objetivos
      obj_cartera,
      obj_juridica,
      obj_ventas
    }

    $("button,input,select,textarea").prop("disabled", true);

    respuesta = await enviarPeticion(data_send);

    if (respuesta.ok) {

      //guarda las evidencias de wp	
      ids = ['evidencia1', 'evidencia2', 'evidencia3'];
      let evidencias_wp = [];

      ids.forEach((id, idx) => {
        $canvas = document.getElementById(id);
        contexto = $canvas.getContext('2d');
        classsName = $canvas.className;

        if (classsName.indexOf("lleno") != -1 && classsName.indexOf("subido") == -1) {
          subirImagen(id, idx + 1);
          evidencias_wp.push(idx + 1);
        }
      })

      if (evidencias_wp.length > 0) {
        guardarEvidencias($("#g_vis_id").val(), evidencias_wp)
      }

      //guarda la factura que se le hizo pos venta
      insertarFacturaPosVenta();
      dataProductosSugeridos(id);
      limpiarCamposGesion();
      Swal.fire("Exitoso!", "Se guardo la gestion correctamente", "success");
      $('#myModal').modal('hide');
      Consultar();

    } else {
      Swal.fire("Error!", "Se genero un error al guardar los datos , por favor intente nuevamente", "error");
      console.log(respuesta)
    }

    $("button,input,select,textarea").prop("disabled", false);
  } catch (e) {
    console.error(e);
    Swal.fire("Error!", "Se genero un error al guardar los datos , por favor intente nuevamente", "error");
    $("button,input,select,textarea").prop("disabled", false);
  }

}


function GuardarAnt(contacto) {


  //Aqui se guarda la gestion realizada
  var id = $("#g_vis_id").val();
  let g_tipo_prog = $("#g_tipo_prog").val();
  //EVIDENCIA
  var venta_concluida_x = $("#venta_concluida_por").val();

  /* if($("#Imgevidencia").val()!=''){
   var nombre_img_evidencia     = uploadAjax();	

   }
   else
   {  nombre_img_evidencia
	    var nombre_img_evidencia ='undefined';
   }*/
  //CARTERA
  var recaudo_cartera = $("#g_recaudo").val();
  var motivo_no_recaudo = $("#g_criterio_cartera").val();
  var tipo_recaudo = $("#TipoRecaudo").val();
  var logro_cartera = $("#g_log_car").val();
  //VENTAS
  var pidio_venta = $("#g_pidio").val();
  var motivo_no_pidio = $("#g_criterio_venta").val();
  var servicio_venta = $("#g_servicio").val();
  var precio_venta = $("#g_precio").val();
  var surtido_venta = $("#g_surtido").val();

  var texto_surtido = $("#t_surtido").val();
  var texto_servicio = $("#t_servicio").val();
  var texto_precio = $("#t_precio").val();

  var logro_venta = $("#g_log_ven").val();
  var comen_venta = $("#g_comen_ven").val();
  //JURIDICA   
  var logro_juridica = $("#g_log_jur").val();
  var usr_id = $("#g_usr_id").val();
  var usr_id_vis = $("#g_usr_id_vis").val();
  //ENCUESTAS DE POSVENTA
  var llego_pedido = $("#llego_pedido").val();
  var llego_completo = $("#llego_completo").val();
  var precio_acordado = $("#precio_acordado").val();
  var llego_buen_estado = $("#llego_buen_estado").val();

  //Coordenadas de ubicacion al momento de hacer la gestion 

  var latitud = $("#lat").val();
  var longitud = $("#lng").val();

  let sw_gestion_realizada = 1;
  let potencial = unformatNum($("#g_potencial").val());


  let sw = true;

  //VALIDA VENTA CONCLUIDA
  let canal = $("#venta_concluida_por").val();

  if (contacto == 1) {
    if (canal == '') {
      Swal.fire('Oops..!', "Debe indicar el tipo de gestión ( whatsapp,llamada,visita!", 'error');
      sw = false;
    }
  }


  if (llego_pedido === null || llego_completo === null || llego_buen_estado === null) {
    sw = false;
    Swal.fire('Oops..!', "Debe completar los datos de POSVENTA!", 'error');
  }


  if (sw) {

    if (usr_id == usr_id_vis) {

      $.ajax({
        url: urlProg,
        global: false,
        type: "POST",
        data: ({
          op: 'Actualizar',
          id: id,
          venta_concluida_x: venta_concluida_x,
          nombre_img_evidencia: '',
          motivo_no_recaudo: motivo_no_recaudo,
          recaudo_cartera: recaudo_cartera,
          logro_cartera: logro_cartera,
          tipo_recaudo: tipo_recaudo,
          pidio_venta: pidio_venta,
          motivo_no_pidio: motivo_no_pidio,
          surtido_venta: surtido_venta,
          servicio_venta: servicio_venta,
          precio_venta: precio_venta,
          logro_venta: logro_venta,
          comen_venta: comen_venta,
          logro_juridica: logro_juridica,
          llego_pedido: llego_pedido,
          llego_completo: llego_completo,
          precio_acordado: precio_acordado,
          texto_surtido: texto_surtido,
          texto_servicio: texto_servicio,
          texto_precio: texto_precio,
          latitud: latitud,
          longitud: longitud,
          llego_buen_estado: llego_buen_estado,
          sw_gestion_realizada: sw_gestion_realizada,
          contacto: contacto,
          potencial: potencial,
          codigo_sap: codigo_sap
        }),
        dataType: "html",
        async: false,
        success: function (data) {

          if (data == 1) {

            ids = ['evidencia1', 'evidencia2', 'evidencia3'];

            let evidencias_wp = [];

            ids.forEach((id, idx) => {
              $canvas = document.getElementById(id);
              contexto = $canvas.getContext('2d');
              classsName = $canvas.className;

              if (classsName.indexOf("lleno") != -1 && classsName.indexOf("subido") == -1) {
                subirImagen(id, idx + 1);
                evidencias_wp.push(idx + 1);
              }
            })


            if (evidencias_wp.length > 0) {
              guardarEvidencias($("#g_vis_id").val(), evidencias_wp)
            }

            Swal.fire('Excelente!', 'Información guardada satisfactoriamente!', 'success');
            Consultar();
            $('#myModal').modal('hide');

          } else {
            Swal.fire('Oops..!', 'Error al actualizar registro verifique e intente nuevamente!', 'error');
          }
        }
      }).always(function (data) {
        console.log(data);
      });
    } else {
      Swal.fire('Error!', 'La informacion base no se modifica!', 'error');
    }
  }


}
//
function limpiarImp() {

  $("#ImpTelefono").val("");
  $("#ImpCliente").val("");
  $("#ImpDireccion").val("");
  $("#ImpGestion").val("");

}
//
function AgregarProgramacion() {

  var fecha = $("#Fecha").val();
  var nombres = $("#NombreCliente").val();
  var telefono = $("#ImpTelefono").val();
  var razon = $("#ImpCliente").val();
  var id = $('#IdCliente').val();
  var ciudad = $('#CiudadCliente').val();
  var bloqueo = $('#BloqueoCliente').val();
  var objventas = $('#ObjVentas').val();
  var objcartera = $('#ObjCartera').val();
  var objJuridica = $('#ObjJuridica').val();
  var tipo = $('#Vtipo').val();
  var RazonVis = $('#RazonVisita').val();
  var IdVendedor = $('#IdVendedor').val();
  var notas = $('#ImpGestion').val();
  var direccion = $('#ImpDireccion').val();
  var arrayFecha = fecha.split(',');
  for (var i = 0; i < arrayFecha.length; i++) {
    console.log(arrayFecha[i] + " / ");
    $.ajax({
      url: urlProg,
      global: false,
      type: "POST",
      data: ({
        op: "Agregar2",
        idven: IdVendedor,
        eId: id,
        eFecha: arrayFecha[i],
        mobj_ventas: objventas,
        mobj_cartera: objcartera,
        mobj_juridica: objJuridica,
        TipoVisita: tipo,
        RazonVisita: RazonVis,
        mobj_notas: notas,
        razon: razon,
        direccion: direccion,
        telefono: telefono
      }),
      dataType: "html",
      async: false,
      success: function (data) {

        if (data == 1) {
          Swal.fire('Excelente!', 'Información guardada satisfactoriamente!', 'success');
          $('#imp_form').dialog("close");
          limpiarImp();
          Consultar();
        } else {
          Swal.fire('Oops..!', 'Error al insertar el registro, verifique e intente nuevamente!', 'error');
        }
      }
    }).fail(function (data) {
      console.error(data);
    });
  }


}

function Eliminar(id) {
  Swal.fire({
    title: "Esta seguro de eliminar este registro?",
    text: "Despues de aceptar no podra reversar la operacion!",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#82ED81",
    cancelButtonColor: "#FFA3A4",
    confirmButtonText: "Aceptar",
    cancelButtonText: "Cancelar",
    closeOnConfirm: true,
    closeOnCancel: false
  }).then((result) => {
    if (result.value) {
      $.ajax({
        url: urlProg,
        global: false,
        type: "POST",
        data: ({
          op: "Eliminar",
          id: id
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          if (data == 1) {
            Swal.fire('Excelente!', 'Programacion eliminada correctamente', 'success');
            Consultar();
          } else {
            Swal.fire('Oops..!', 'Error al intentar eliminar programacion!', 'error');
          }
        }
      }).fail(function (data) {
        console.error(data);
      });
    } else {
      Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");
    }
  });
}

function Agregar() {
  var fecha = $("#Fecha").val();
  var nombres = $("#NombreCliente").val();
  var nit = $("#NitCliente").val();
  var razon = $("#RazonCliente").val();
  var id = $('#IdCliente').val();
  var ciudad = $('#CiudadCliente').val();
  var bloqueo = $('#BloqueoCliente').val();
  var objventas = $('#ObjVentas').val();
  var objcartera = $('#ObjCartera').val();
  var objJuridica = $('#ObjJuridica').val();
  var tipo = $('#Vtipo').val();
  var RazonVis = $('#RazonVisita').val();
  var IdVendedor = $('#IdVendedor').val();
  var notas = $('#Notas').val();
  var TipoGestion = $('#VtipoGestion').val();
  var punto_encuentro = $('input:checkbox[name=punto_encuentro]:checked').val();
  if (punto_encuentro == undefined) {
    punto_encuentro = '';
  }
  var arrayFecha = fecha.split(',');
  //Validacion de informacion y campos obligatorios  
  if (id != '' && IdVendedor != '') {
    if (objventas != "") {
      if (objcartera != "") {
        if (objJuridica != "") {
          //Recorro arreglo fecha y inserto registro en bd
          for (var i = 0; i < arrayFecha.length; i++) {
            console.log(arrayFecha[i] + " / ");
            //Insercion en la base de datos
            $("#btAgregar").attr('disabled', true);
            //alert(punto_encuentro);
            $.ajax({
              url: urlProg,
              global: false,
              type: "POST",
              data: ({
                op: "Agregar",
                idven: IdVendedor,
                eId: id,
                eFecha: arrayFecha[i],
                mobj_ventas: objventas,
                mobj_cartera: objcartera,
                mobj_juridica: objJuridica,
                TipoVisita: tipo,
                RazonVisita: RazonVis,
                mobj_notas: notas,
                TipoGestion: TipoGestion,
                punto_encuentro: punto_encuentro
              }),
              dataType: "html",
              async: false,
              success: function (data) {
                if (data == 1) {
                  Consultar();
                  $("#btAgregar").attr('disabled', false);
                  $("#B_Cliente").focus();
                  Swal.fire('Excelente', 'Cliente programado.', 'success');
                } else {
                  Swal.fire('Error', data, 'error');
                }
              }
            }).fail(function (data) {
              console.error(data);
            });
            //Fin de la insercion en la base de datos
          }
        } else {
          Swal.fire('Obligatorio', 'Indique el objetivo en juridica.', 'error');
          $("#ObjJuridica").focus();
        }
      } else {
        Swal.fire('Obligatorio', 'Indique el objetivo en cartera.', 'error');
        $("#ObjCartera").focus();
      }
    } else {
      Swal.fire('Obligatorio', 'Indique el objetivo en ventas.', 'error');
      $("#ObjVentas").focus();
    }
  } else {
    Swal.fire('Obligatorio', 'Existen campos obligatorios vacios verifique e intente nuevamente', 'error');
  }

}

function ActualizarCoordenadas() {
  var lat = $.trim($("#latvis").html());
  var lng = $.trim($("#lonvis").html());
  var cod = $.trim($("#CoordCli").val());
  var id = $.trim($("#CoordVis").val());
  var sw = 0;
  if (lat != 0 && lng != 0) {
    $.ajax({
      url: urlProg,
      global: false,
      type: "POST",
      data: ({
        op: "ActualizarCoordenadas",
        lat: lat,
        lng: lng,
        cod: cod,
        id: id
      }),
      dataType: "html",
      async: false,
      success: function (data) {
        if (data == 1) {
          Swal.fire('Excelente', 'Solicitud realizada con exito.', 'success');
        } else {
          Swal.fire('Error', 'Su solicitud no pudo ser realizada, verifique e intente nuevamente', 'error');
        }
      }
    }).fail(function (data) {
      console.error(data);
    });
  } else {
    Swal.fire('Error', 'No es posible actualizar coordenadas en cero', 'error');
  }
}
