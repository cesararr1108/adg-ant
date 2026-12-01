$(function () {
  Limpiar();
  Oficinas();
  Procesos();
  CargarCausal($("#slc_tipo").val());
  $("#fhIni,#fhFin,#fhIniResumen,#fhFinResumen").val(FechaActual());
  $("#fhIni,#fhFin,#fhIniResumen,#fhFinResumen").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  });
  $("#btnResumen").click(function(){
	  listarPqrsResumen();
  });
  $("#fhIniResumen,#fhFinResumen,#slc_oficina_filtro_resumen").change(function(){
	  listarPqrsResumen();
  })
  $("#btnHistorial").on('click', function () {
    //bloq(false);
    Limpiar();
    ListarPqrs();
  });
  $("#fhIni, #fhFin, #slc_tipo_historial,#slc_area_historial").change(function () {
    ListarPqrs();
  });
  //change	
  $("#btn_list_ofc").change(function () {
    CambiarCEDI($(this).val());
  });
  $("#Organizacion").change(function () {
    Oficinas();
  });
  $("#slc_oficina").change(function () {
    Procesos();
  });
  $("#slc_oficina_filtro").change(function () {
    ListarPqrs();
  });
  $("#trFact").hide();
  $("#slc_tipo").change(function () {
    CargarCausal($(this).val());
  });
  CargarCaptcha()
  CargarCausal($("#slc_tipo").val());

  if ($.trim($("#Dpto").val()) == 10) {
    $.ajax({
      type: "POST",
      encoding: "UTF-8",
      url: "../models/CRM.php",
      async: true,
      dataType: "json",
      beforeSend: function () {},
      data: {
        op: "CargarClienteLogin",
        id_cliente: $("#IdUser").val(),
        org: $("#Organizacion").val()

      },
      success: function (data) {//console.log({data});
        $('#TxtCliente').val(data[0].value);
        $("#TxtCodigo").val(data[0].CODIGO_SAP);
        $("#TxtVendedor").val(data[0].VENDEDOR);
        $("#slc_oficina").val(data[0].OFICINA_VENTAS);
        $("#slc_tipo, #slc_causal, #Txttelefono, #TxtEmail, #Txtasunto, #TxtMensaje, #adjunto1, #adjunto2, #valorCapt").attr('disabled', false);
        $("#Organizacion, #slc_oficina, #TxtCliente").attr('disabled', true);
      }
    }).fail(function (data) {
      console.log(data);
    });
  } else {
    $('#TxtCliente').autocomplete({
      source: function (request, response) {
        $.ajax({
          type: "POST",
          encoding: "UTF-8",
          url: "../models/CRM.php",
          dataType: "json",
          data: {
            term: request.term,
            op: 'B_CLIENTES',
            org: $("#Organizacion").val()
          },
          success: function (data) { //alert(data);
            response(data);
          }
        });
      },
      minLength: 3,
      search: function () {},
      open: function () {},
      select: function (event, ui) {
        $("#TxtCodigo").val(ui.item.CODIGO_SAP);
        $("#TxtVendedor").val(ui.item.VENDEDOR);
        $("#slc_tipo, #slc_causal, #Txttelefono, #TxtEmail, #Txtasunto, #TxtMensaje, #adjunto1, #adjunto2, #valorCapt").attr('disabled', false);
        $("#Organizacion, #slc_oficina, #TxtCliente").attr('disabled', true);
      }
    });
  }

  $("#btn_enviar").click(function () {
    if ($("#TxtCodigo").val() != "") {
      if ($("#Txttelefono").val() != "") {
        if ($("#TxtEmail").val() != "") {
          if ($("#Txtasunto").val() != "") {
            if ($("#TxtMensaje").val() != "") {
              if ($("#valorCapt").val() != "") {
                if ($("#slc_area").val() != 0) {
                  $.ajax({
                    url: '../models/captcha/VerifCaptha.php',
                    type: 'POST',
                    dataType: 'html',
                    async: false,
                    data: {
                      "valor": $("#valorCapt").val()
                    },
                    success: function (data) {
                      //si la captcha es correcta
                      if (data == "1") {
                        InsertarPqrs();
                      } else {
                        swal('Oops', 'La CAPTCHA no coincide', 'error');
                      }

                    }
                  });
                } else {
                  swal('Oops', 'Debe escoger un área válida', 'error');
                  $("#slc_area").focus();
                }
              } else {
                swal('Oops', 'Debe diligenciar la CAPTCHA', 'error');
                $("#valorCapt").focus();
              }
            } else {
              swal('Oops', 'Debe diligenciar la causal', 'error');
              $("#TxtMensaje").focus();
            }
          } else {
            swal('Oops', 'Debe diligenciar el Asunto', 'error');
            $("#Txtasunto").focus();
          }
        } else {
          swal('Oops', 'Debe diligenciar el Email', 'error');
          $("#TxtEmail").focus();
        }
      } else {
        swal('Oops', 'Debe diligenciar el telefono', 'error');
        $("#Txttelefono").focus();
      }
    } else {
      swal('Oops', 'Debe seleccionar un cliente', 'error');
      $("#TxtCliente").focus();
    }
  });

  $("#slc_causal").change(function () {

    getProccessId($(this).val())
      .then(resp => {
        $("#slc_area").val(resp.proceso);
      })
      .catch(e => console.error(e))

  });

});

async function getProccessId(causal_id) {

  return new Promise((resolve, reject) => {

    $.ajax({
      url: "../models/Pqrs.php",
      global: false,
      type: "POST",
      data: ({
        op: "S_PROCESOS_X_CAUSAL",
        causal_id: causal_id,

      }),
      dataType: "json",
      async: true,
      success: function (data) {
        resolve(data);
      }
    }).fail(function (e) {
      reject(e);
    });
  })

}

function Procesos() {
  $.ajax({
    url: "../models/Pqrs.php",
    global: false,
    type: "POST",
    data: ({
      op: "C_PROCESOS",
      org: $("#Organizacion").val(),
      oficina: $("#slc_oficina").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      var op1 = '<option value="A">Todas</option>';
      var op2 = '<option value="0">Seleccione Area</option>';
      for (var i = 0; i < data.length; i++) {
        op1 += '<option value="' + data[i].cod + '">' + data[i].cod + ' - ' + data[i].proceso + '</option>';
        op2 += '<option value="' + data[i].cod + '">' + data[i].cod + ' - ' + data[i].proceso + '</option>';
      }
      $("#slc_area_historial").html(op1);
      $("#slc_area").html(op2);
    }
  });
}

function Oficinas() {
  var op = '';
  var org = $("#Organizacion").val();
  if (org == '1000') {
    $("#Slc_Organizacion").html('<option value="1000" selected>COMERCIALIZADORA MULTIDROGAS</option>');
  } else {
    $("#Slc_Organizacion").html('<option value="2000">DISTRIBUIDORA ROMA</option>');
  }
  const OfcS = OficinasVentas('N');
  $("#slc_oficina,#slc_oficina_filtro,#slc_oficina_filtro_resumen").html(OfcS);
}


async function getCausales() {

  return new Promise((resolve, reject) => {

    $.ajax({
      url: "../models/CausalesPqrs.php",
      global: false,
      type: "POST",
      data: ({
        op: "get_causales"
      }),
      dataType: "json",
      async: true,
      success: function (data) {
        resolve(data);
      }
    }).fail(function (data) {
      reject(data);
    });

  })

}

function CargarCausal(tp) {
  var op = '';
  switch (parseInt(tp)) {
    case 1:
      op += '<option value="0">No aplica</option>';
      $("#trFact").hide();
      $("#slc_causal").html(op);
      break;
    case 2:
      op += '<option value="0">No aplica</option>';
      $("#trFact").hide();
      $("#slc_causal").html(op);
      break;
    case 3:
      op += `<option value="0">- Seleccione novedad -</option>
                     <option value="1">Faltante</option>
					 <option value="2">Sobrante</option>
					 <option value="3">Avería</option>
					 <option value="4">Producto Cambiado</option>
					 <option value="5">Servicio</option>
					 <option value="6">Falta de Factura</option>
					 <option value="7">Demora en la Entrega</option>
					 <option value="8">Próximo a Vencer</option>
					 <option value="9">No Pedido</option>
					 <option value="10">Diferencia de Precio</option>
					 <option value="11">Entrega Trocada</option>
					 <option value="12">Mal Empaque</option>
					 <option value="13">Alteración</option>
					 <option value="14">Filtración</option>
					 <option value="15">Llegó sin Bonificación</option>`;

      $("#slc_causal").html(op);
      $("#trFact").show();
      break;
    case 4:
      op += '<option value="0">No aplica</option>';
      $("#trFact").hide();
      $("#slc_causal").html(op);
      break;
  } // switch

}

function Limpiar() {

  $("#Txttelefono").val("");
  $("#TxtMensaje").val("");
  $("#Txtasunto").val("");
  $("#TxtEmail").val("");
  if ($.trim($("#Dpto").val()) != 10) {
    $("#TxtCodigo, #TxtCliente, #TxtVendedor").val("");
    $("#TxtCliente").focus();
    $("#slc_tipo, #slc_causal, #Txttelefono, #TxtEmail, #Txtasunto, #TxtMensaje, #adjunto1, #adjunto2,#valorCapt").attr('disabled', true);
    $("#Organizacion, #slc_oficina, #TxtCliente").attr('disabled', false);
  }
  $("#adjunto1").val('');
  $("#adjunto2").val('');
}

//Realiza la peticion AJAX
function CargarCaptcha() {
  $.ajax({
      url: '../models/captcha/captcha2.php',
      type: 'post',
      dataType: 'text',
      async: false,
      data: {
        "capt": "visto"
      }
    })
    .done(function (data) {
      if (data) {
        var visto = $.parseJSON(data);
        //Canva Graficamos el texto devuelto por 
        //el servidor
        var canva = document.getElementById("capatcha");
        var dibujar = canva.getContext("2d");
        canva.width = canva.width;
        dibujar.fillStyle = "#2594D1";
        dibujar.font = '20pt "NeoPrint M319"';
        dibujar.fillText(visto.retornar, 6, 39);
        console.log(data);
      }


      //console.log(data);
    })
    .fail(function () {
      console.log("error");
    })
    .always(function () {
      console.log("complete");
    });

}

function InsertarPqrs() {
  var fact = $("#NumFactura").val();
  var tipo = $("#slc_tipo").val();
  var sw = 0;
  if (tipo == 3) {
    if (fact != '') {
      if (fact.length >= 8) {
        sw = 0;
      } else {
        sw = 1;
      }
    } else {
      sw = 2;
    }
  } else {
    sw = 0;
  }
  if (sw == 0) {
    Codigo_sap = $("#TxtCodigo").val();
    org = $("#Organizacion").val();
    oficina = $("#slc_oficina").val();
    tipo = $("#slc_tipo").val();
    asunto = $("#Txtasunto").val();
    email = $("#TxtEmail").val();
    msj = $("#TxtMensaje").val();
    tel = $("#Txttelefono").val();
    causal = $("#slc_causal").val();
    vendedor = $("#TxtVendedor").val();
    nfact = $("#NumFactura").val();
    adjname1 = uploadAjax('adjunto1');
    adjname2 = uploadAjax('adjunto2');
    area = $("#slc_area").val();

    if (tipo == 3) {
      if (causal == 0) {
        swal('Oops!', 'No se ha seleccionado una novedad valida!', 'warning');
        return;
      }
    }

    $.ajax({
      url: "../models/Pqrs.php",
      global: false,
      type: "POST",
      error: function () {
        // bloq(false);
      },
      beforeSend: function () {
        //bloq(true);
      },

      data: ({
        op: "I",
        Codigo_sap: Codigo_sap,
        org: org,
        oficina: oficina,
        tipo: tipo,
        asunto: asunto,
        email: email,
        msj: msj,
        tel: tel,
        causal: causal,
        vendedor: vendedor,
        nfact: nfact,
        adjname1: adjname1,
        adjname2: adjname2,
        area: area
      }),
      dataType: "html",
      async: false,
      success: function (data) { //alert(data);
        console.log(data);
        if (data > 0) {
          swal('Ticket #' + data, 'Tu solicitud ha sido enviada satisfactoriamente!', 'success');
          Limpiar();
          Email($.trim(data), 'P')
        } else {
          swal('Oops!', 'No se puedo enviar la solicitud!', 'warning');
        }
      }
    }).fail(function (data) {
      console.log(data);
      // bloq(false);
    });
  } else if (sw == 1) {
    swal('Oops', 'El numero de la factura debe tener minimo 10 digitos', 'error');
  } else {
    swal('Oops', 'Debe digitar un numero de factura', 'error');
  }
}


function uploadAjax(idtxt) {
  var inputFileImage = '';
  var file = '';
  var data = '';
  var date = '';
  var nombre = '';

  if ($("#" + idtxt).val() != '') {
    inputFileImage = document.getElementById(idtxt);
    file = inputFileImage.files[0];
    data = new FormData();
    date = new Date();
    nombre = idtxt + '_pqrs_' + date.getDate() + date.getDay() + date.getFullYear() + date.getSeconds();
    data.append('archivo', file);
    data.append('op', 'SUBIR');
    data.append('nombre', nombre);
    $.ajax({
      url: "../models/Pqrs.php",
      type: "POST",

      contentType: false,
      data: data,
      processData: false,
      cache: false,
      dataType: "json",
      async: false,
      success: function (data) { //alert(data['status']);alert(data['nombre']);
        if (data['status'] != true) {
          nombre = '';
        } else {
          nombre = data['nombre'];
        }
      }
    }).always(function (data) {
      //console.log(data);
    });
  }
  return nombre;
}

function fileValidation(idtxt) {
  var fileInput = document.getElementById(idtxt);
  var filePath = fileInput.value;
  var allowedExtensions = /(.pdf)$/i; ////(.jpg|.jpeg|.png|.pdf)$/i;
  if (!allowedExtensions.exec(filePath)) {
    swal('Oops', 'Solo se permiten archivos con extension PDF.', 'error');
    fileInput.value = '';
    return false;
  } else {
    return true;
  }
}


const listarPqrsResumen = async () => {
  const data = {
    link: "../models/Pqrs.php",
    op: "C_PQRS_RESUMEN",
    cod_sap: $("#cod_sap").val(),
    oficina: $("#slc_oficina_filtro_resumen").val(),
    fhIni: $("#fhIniResumen").val(),
    fhFin: $("#fhFinResumen").val(),
  };
  const resp = await enviarPeticion(data);
  if(resp.length > 0){
	   var tb = `<table class="table table-striped table-light table-hover" id="table_result">
					<thead>
						<tr>
							<th scope="col">Codigo SAP</th>
							<th scope="col">Razon Comercial</th>
							<th scope="col">Oficina</th>
							<th scope="col">Causal</th>
							<th scope="col">Cantidad</th>
						</tr>
					</thead>
					<tbody>`;
	  let cont = 0; 
	  resp.forEach(function(row,index){
		  tb+=`<tr>
				<td>${row.CODIGO_SAP}</td>
				<td>${row.RAZON_COMERCIAL}</td>
				<td>${row.OFICINA_VENTAS}</td>
				<td>${row.DESCRIPCION_CAUSAL}</td>
				<td>${row.CANTIDAD}</td>
			  </tr>`;
		  cont+= parseInt(row.CANTIDAD); 
	  });
	  tb+=`</tbody>
		   <thead>
			   <tr>
				<th colspan="4">Total:</th>
				<th>${cont}</th>
			   </tr> 
		   </thead>
           </table>`;
	  $("#dvResumenList").html(tb);
  }else{
	  $("#dvResumenList").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span>NO EXISTEN REGISTROS PARA LAS CONDICIONES SELECCIONADAS
								</div>`);
  }
}
//--------------------------------------------------------
//           Inicio de Tab Historial                   ---
//--------------------------------------------------------

function ListarPqrs() {
  $.ajax({
    url: "../models/Pqrs.php",
    global: false,
    type: "POST",
    data: ({
      op: "C_PQRS",
      cod_sap: $("#cod_sap").val(),
      oficina: $("#slc_oficina_filtro").val(),
      fhIni: $("#fhIni").val(),
      fhFin: $("#fhFin").val(),
      tipo: $("#slc_tipo_historial").val(),
      dpto: $("#Dpto").val(),
      area: $("#slc_area_historial").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data)
      if (data.length > 0) {
        var cl = '';
        var tb = `<table class="table table-striped table-light table-hover" id="table_result">
									  <thead>
										<tr>
										  <th scope="col">Ticket</th>
										  <th scope="col">Cliente</th>
										  <th scope="col">Razon Comercial</th>
										  <th scope="col">Fecha</th>
										  <th scope="col">Tipo</th> 										  
										  <th scope="col">Asunto</th>
										  <th scope="col">Correo</th>
										  <th scope="col">Teléfono</th>
										  <th scope="col">Estado</th>
										  <th scope="col">Factura</th>
										  <th scope="col">SAP</th>
										  <th scope="col">Area</th>
										  <th scope="col" colspan="2">Adjuntos</th>
										  <th scope="col">Zona</th>
										  <th scope="col">Descripción</th>
										  <th scope="col">Tiempo</th>
										  <th scope="col">Novedad</th>
										</tr>
									  </thead>
									  <tbody>`;

        for (var i = 0; i < data.length; i++) {
          d = data[i];

          color_fila = '';

          switch ($.trim(d.ESTADO)) {
            case "P":
              cl = 'E_pendiente';
              color_fila = 'danger';
              break;
              /* case "V":cl='E_visto';break;*/
            case "S":
              cl = 'E_solucionado';
              color_fila = 'success'; /*$("#finalizar").show(); $("#enviar").hide();*/
              break;
              /*case "A":cl='E_aprobado'; break;*/
            case "T":
              cl = 'E_visto';
              color_fila = 'info';
              break;

            case "I":
              cl = 'E_visto';
              color_fila = 'warning';
              break; //PQRS INIICADA
          }

          var adj1 = '';
          var adj2 = '';
          if ($.trim(data[i].ADJUNTO2) == '') {
            adj2 = '<button type="button" class="btn btn-default btn-sm" aria-label="Left Align" title="No hay adjunto" disabled>'
              + '<span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span>'
              + '</button>';
          } else {
            adj2 = '<a href="' + $.trim(data[i].ADJUNTO2) + '" download>'
              + '<button type="button" class="btn btn-default btn-sm" aria-label="Left Align">'
              + '<span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span>'
              + '</button>'
              + '</a>';
          }
          if ($.trim(data[i].ADJUNTO1) == '') {
            adj1 = '<button type="button" class="btn btn-default btn-sm" aria-label="Left Align" title="No hay adjunto" disabled>'
              + '<span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span>'
              + '</button>';
          } else {
            adj1 = '<a href="' + $.trim(data[i].ADJUNTO1) + '" download>'
              + '<button type="button" class="btn btn-default btn-sm" aria-label="Left Align">'
              + '<span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span>'
              + '</button>'
              + '</a>';
          }

          if (d.HORAS <= 60) {
            tiempo = 'Min'
          } else {
            d.HORAS = parseInt(d.HORAS / 60);
            tiempo = 'Horas';
          }

          tb += '<tr onDblClick="MostrarDetalles(this)" >'
            + '<td  class="alert-' + color_fila + '">' + d.ID + '</td>'
            + /*0*/ '<td  class="alert-' + color_fila + '">' + d.NOMBRES + '</td>'
            + /*1*/ '<td  class="alert-' + color_fila + '">' + d.RAZON_COMERCIAL + '</td>'
            + /*2*/ '<td  class="alert-' + color_fila + '">' + d.FECHA_SOLICITUD + '</td>'
            + /*3*/ '<td  class="alert-' + color_fila + '">' + d.TIPO + '</td>'
            + /*4*/ '<td  class="alert-' + color_fila + '">' + d.ASUNTO + '</td>'
            + /*5*/ '<td  class="alert-' + color_fila + '">' + d.EMAIL + '</td>'
            + /*6*/ '<td  class="alert-' + color_fila + '">' + d.TELEFONO + '</td>'
            + /*7*/ '<td  class="alert-' + color_fila + '"><div class="' + cl + ' circulo_estado" >' + d.ESTADO + '</div></td>'
            + /*8*/ '<td style="display:none;">' + d.MENSAJE + '</td>'
            + /*9*/ '<td style="display:none;">' + d.FECHA_FIN + '</td>'
            + /*10*/ '<td style="display:none;">' + d.USUARIO_FIN + '</td>'
            + /*11*/ '<td style="display:none;">' + d.RESPUESTA + '</td>'
            + /*12*/ '<td style=""  class="alert-' + color_fila + '">' + d.N_FACTURA + '</td>'
            + /*13*/ '<td style="display:none;">' + d.OFICINA_VENTAS + '</td>'
            + /*14*/ '<td style="display:none;">' + d.CAUSAL + '</td>'
            + /*15*/ '<td style="display:none;">' + d.VENDEDOR + '</td>'
            + /*16*/ '<td class="alert-' + color_fila + '">' + d.CODIGO_SAP + '</td>'
            + /*17*/ '<td class="alert-' + color_fila + '"><b>' + d.PROCESO + '</b></td>'
            + /*18*/ '<td class="alert-' + color_fila + '" style="">' + adj1 + '</td>'
            + /*19*/ '<td class="alert-' + color_fila + '" style="">' + adj2 + '</td>'
            + /*20*/ '<td class="alert-' + color_fila + '" style="display:none;">' + $.trim(data[i].ADJUNTO3) + '</td>'
            + /*21*/ '<td style="display:none;">' + $.trim(data[i].ADJUNTO4) + '</td>'
            + /*22*/ '<td class="alert-' + color_fila + '"> ' + d.ZONA_VENTAS + '</td>'
            + /*23*/ '<td class="alert-' + color_fila + '">' + d.ZONA_DESCRIPCION + '</td>'
            + /*24*/ '<td class="alert-' + color_fila + '" style="display:none;">' + d.ESTADO + '</td>'
            + /*25*/ '<td class="alert-' + color_fila + '">' + d.HORAS + ' ' + tiempo + '</td>'
            + /*24*/ '<td class="alert-' + color_fila + '">' + d.DESCRIPCION_CAUSAL + '</td>'
            + /*4*/ '</tr>';

        }
        tb += '</tbody>';
        tb += '</table>';
        $("#historial").html(tb);
        theTable = $("#table_result");
        $("#txtFiltro").keyup(function () {
          $.uiTableFilter(theTable, this.value);
        });

      } else {
        $("#historial").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN REGISTROS PARA LAS CONDICIONES SELECCIONADAS' + '</div>');
      }
    }
  }).always(function (data) {
    console.log(data);
  });
}

function MostrarDetalles(ob) {
  var obj = $(ob);
  $("#trTicket").html(obj.find('td').eq(0).html());
  $("#trCliente").html(obj.find('td').eq(1).html());
  $("#trAsunto").html(obj.find('td').eq(5).html());
  $("#trMensaje").html(obj.find('td').eq(9).html());
  $("#trEstado").val($.trim(obj.find('td').eq(8).find('div').html()));
  $("#FechaFin").html($.trim(obj.find('td').eq(10).html()));
  $("#UsuarioFin").html($.trim(obj.find('td').eq(11).html()));
  $("#trNfac").html($.trim(obj.find('td').eq(13).html())); //num	 
  $("#TxtRespuesta").val($.trim(obj.find('td').eq(12).html()));
  //VARIABLES PARA EL CORREO
  $("#trOficina").val($.trim(obj.find('td').eq(14).html()));
  $("#trTipo").val($.trim(obj.find('td').eq(4).html()));
  $("#trEmail").val($.trim(obj.find('td').eq(5).html()));
  $("#trTelefono").val($.trim(obj.find('td').eq(7).html()));
  $("#trCausal").val($.trim(obj.find('td').eq(7).html()));
  $("#trVendedor").val($.trim(obj.find('td').eq(16).html()));
  $("#trNfactura").val($.trim(obj.find('td').eq(13).html()));


  Adj3 = $.trim(obj.find('td').eq(21).html());
  Adj4 = $.trim(obj.find('td').eq(22).html());

  if (Adj3 != '') {
    $("#tdDocPDF1").html('<a href="' + $.trim(Adj3) + '" download>'
      + '<button type="button" class="btn btn-default btn-sm" aria-label="Left Align">'
      + '<span class="glyphicon glyphicon-cloud-download" aria-hidden="true"></span> Descargar'
      + '</button>'
      + '</a>');
  } else {
    if ($.trim(obj.find('td').eq(8).find('div').html()) != 'S') {
      $("#tdDocPDF1").html('<div class="input-group input-group-sm">'
        + '<span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>'
        + '<input type="file"  class="form-control" id="adjunto_rpta1" onchange="return fileValidation(\'adjunto_rpta1\')">'
        + '</div>');
    } else {
      $("#tdDocPDF1").html('<button type="button" class="btn btn-default btn-sm" aria-label="Left Align">'
        + '<span class="glyphicon glyphicon-alert" aria-hidden="true"></span> Sin Adjunto'
        + '</button>');
    }
  }
  if (Adj4 != '') {
    $("#tdDocPDF2").html('<a href="' + $.trim(Adj4) + '" download>'
      + '<button type="button" class="btn btn-default btn-sm" aria-label="Left Align">'
      + '<span class="glyphicon glyphicon-cloud-download" aria-hidden="true"></span> Descargar'
      + '</button>'
      + '</a>');
  } else {
    if ($.trim(obj.find('td').eq(8).find('div').html()) != 'S') {
      $("#tdDocPDF2").html('<div class="input-group input-group-sm">'
        + '<span  class="input-group-addon" id="sizing-addon1" ><i class="glyphicon glyphicon-paperclip"></i></span>'
        + '<input type="file" class="form-control" id="adjunto_rpta2" onchange="return fileValidation(\'adjunto_rpta2\')">'
        + '</div>');
    } else {
      $("#tdDocPDF2").html('<button type="button" class="btn btn-default btn-sm" aria-label="Left Align">'
        + '<span class="glyphicon glyphicon-alert" aria-hidden="true"></span> Sin Adjunto'
        + '</button>');
    }
  }

  if ($.trim(obj.find('td').eq(8).find('div').html()) == 'S') {
    $("#dtnGuardar").hide();
    $("#btn_list_ofc").hide();
    $("#btn_list_action").hide();
    $("#dtnIniciar").hide();
    $("#trFechaFin").show();
    $("#trUsrFin").show();
    $("#TxtRespuesta").attr('disabled', false);
  } else {
    if ($("#Dpto").val() != '10') {
      $("#dtnGuardar").show();
      $("#dtnIniciar").show();
      $("#btn_list_ofc").show();
      $("#btn_list_action").show();
    } else {
      $("#dtnGuardar").hide();
      $("#dtnIniciar").hide();
      $("#btn_list_action").hide();
      $("#btn_list_ofc").hide();
      $("#TxtRespuesta").attr('disabled', true);
    }
    $("#trFechaFin").hide();
    $("#trUsrFin").hide();
  }
  estado = obj.find('td').eq(25).html();

  if (estado == 'I') {
    $("#dtnIniciar").attr("disabled", true);
  }

  //-----------------------------------------------------
  var area = $.trim(obj.find('td').eq(18).find('div').html());
  $("#btn_list_ofc").html(OficinasVentas('N'));
  $("#btn_list_ofc").val($.trim(obj.find('td').eq(14).html()));
  $.ajax({
    url: "../models/Pqrs.php",
    global: false,
    type: "POST",
    data: ({
      op: "C_PROCESOS",
      org: $("#Organizacion").val(),
      oficina: $("#slc_oficina").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      var op = '';
      for (var i = 0; i < data.length; i++) {
        console.log($.trim(data[i].cod) + '!=' + area)
        if ($.trim(data[i].cod) != area) {
          op += '<li><a href="#" onclick="Transferir(\'' + data[i].cod + '\',\'' + data[i].proceso + '\',\'' + obj.find('td').eq(0).html() + '\')">' + data[i].proceso + '</a></li>';
        }
      }
      $("#btn_list").html(op);
    }
  });
  //-----------------------------------------------------
  $("#dvResolver").modal('show');
}

function CambiarCEDI(ofc) {
  var id = $.trim($("#trTicket").html());

  swal({
    title: 'Desea transferir a oficina ' + ofc + '?',
    text: "",
    type: 'question',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Si',
    cancelButtonText: 'No'
  }).then((result) => {
    if (result.value) {
      $.ajax({
        url: "../models/Pqrs.php",
        global: false,
        type: "POST",
        data: ({
          op: 'TRANSFERIR_OFC',
          ofc: ofc,
          id: id
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          console.log(data)
          if (data > 0) {
            swal('Excelente', 'La PQRS se transfirio correctamente', 'success');
            ListarPqrs();
            Email($.trim(id), 'T');
          } else {
            swal('Error', 'Ocurrió un error \n Error:' + data, 'error');
          }
        }
      });
    }
  });
}

function Transferir(cod, proceso, id) {
  swal({
    title: 'Desea transferir a ' + proceso + '?',
    text: "",
    type: 'question',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Si',
    cancelButtonText: 'No'
  }).then((result) => {
    if (result.value) {
      $.ajax({
        url: "../models/Pqrs.php",
        global: false,
        type: "POST",
        data: ({
          op: 'TRANSFERIR',
          area: cod,
          id: id
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          console.log(data)
          if (data > 0) {
            swal('Excelente', 'La PQRS se transfirio correctamente', 'success');
            ListarPqrs();
            Email($.trim(id), 'T');
          } else {
            swal('Error', 'Ocurrió un error \n Error:' + data, 'error');
          }
        }
      });
    }
  });
}

function IniciarPqrs() {

  let id = $.trim($("#trTicket").html());

  $.ajax({
    url: "../models/Pqrs.php",
    type: "POST",
    data: ({
      op: '_ININICAR_PQRS',
      id: id
    }),
    dataType: "html",
    async: false,
    success: function (data) {

      if (data > 0) {
        $("#dtnIniciar").attr("disabled", true);
        swal('Ok', 'PQRS iniciada', 'success');
        $("#dvResolver").modal('hide');
        ListarPqrs();
      } else {
        swal('Oops', 'No se pudo iniciar la PQRS solucionada', 'error');
      }
    }
  }).fail(function (e) {
    console.error(e);
  });

}


function ResolverPqrs() {
  var id = $.trim($("#trTicket").html());
  var rpt = $.trim($("#TxtRespuesta").val());
  var status = $.trim($("#trEstado").val());
  // VARIABLES PARA EL CORREO
  Codigo_sap = $("#cod_sap").val();
  org = $("#Organizacion").val();
  oficina = $("#trOficina").val();
  tipo = $("#trTipo").val();
  asunto = $("#TrAsunto").html();
  email = $("#trEmail").val();
  msj = $("#trMensaje").html();
  tel = $("#TrTelefono").val();

  causal = $("#TrCausal").val();
  vendedor = $("#TrVendedor").val();
  nfact = $("#trNfactura").val();

  adjname1 = uploadAjax('adjunto_rpta1');
  adjname2 = uploadAjax('adjunto_rpta2');

  if (id = !'' && rpt != '') {
    if (status != 'S') {
      //alert('Id : '+$.trim($("#trTicket").html()));
      $.ajax({
        url: "../models/Pqrs.php",
        global: false,
        type: "POST",
        data: ({
          op: "U_PQRS",
          id: $.trim($("#trTicket").html()),
          rpt: $.trim($("#TxtRespuesta").val()),
          adjname1: adjname1,
          adjname2: adjname2
        }),
        dataType: "html",
        async: false,
        success: function (data) { //alert('data'+data);
          if (data == 1) {
            swal('Excelente', 'PQRS actualizada con exito', 'success');
            $("#dvResolver").modal('hide');
            ListarPqrs();
            Email($.trim($("#trTicket").html()), 'S');
          } else {
            swal('Oops', 'Error al intentar actualizar PQRS\n' + data, 'error');
          }
        }
      });
    } else {
      swal('Oops', 'No se puede,guardar una PQRS solucionada', 'error');
    }
  } else {
    swal('Oops', 'Datos incompletos o incorrectos', 'error');
  }
}

function Email(id, estado) {
  /*
    P : PENDIENTE,
    T : TRANSFERIDO,
    S : SOLUCIONADO
  */
  $.ajax({
    url: "../models/Pqrs.php",
    global: false,
    type: "POST",
    error: function () {},
    beforeSend: function () {},
    data: ({
      op: "Email",
      id: id,
      clase: estado
    }),
    dataType: "html",
    async: true,
    success: function (data) {
      console.log(data);

    }
  });
}

function VerPolitica() {
  var org = $("#Slc_Organizacion").val();
  if (org == '2000') {
    $("#ContenidoPDF").html('<embed src="../resources/Documentos/politica_devolucion_roma.pdf" frameborder="0" width="100%" height="400px">');
  } else {
    $("#ContenidoPDF").html('<embed src="../resources/Documentos/politica_devolucion_cm.pdf" frameborder="0" width="100%" height="400px">');
  }
  $("#ModalPDF").modal('show');
}
