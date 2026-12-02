$(function () {
  if ($.trim($("#Organizacion").val()) == '1000') {
    //Codigos suministrados por HKA factory
    $("#tokenEmpresa").val('69df52632e7d2c033fdcbc921d26df7bd4de6b64');
    $("#tokenPassword").val('466a9955eb1cc0fcb9b55dc2dc53ee40949dcaca');
    // Establecer fecha máxima para fhIni
    var input = document.getElementById('fhIni');
    if (input) {
      input.setAttribute('max', '2026-05-26');
      input.value = '2026-05-26'; // Set default to max date
 
      input.addEventListener('change', function () {
        var value = input.value;
        if (value && new Date(value) >= new Date('2026-05-27')) {
          input.value = '2026-05-26';
          alert('Para esta organización, la fecha inicial debe ser anterior a 27/05/2026.');
        }
      });
    }
  } else {
    //Codigos suministrados por HKA factory
    $("#tokenEmpresa").val('84d44a5cdd4e7604fce154c938a0ce2aaea62997');
    $("#tokenPassword").val('3c53a6402ec51e6fa860d9e3b68158ecb1aeb2d7');
    // Establecer fecha máxima para fhIni
    var input = document.getElementById('fhIni');
    if (input) {
      input.setAttribute('max', '2026-07-06');
      input.value = '2026-07-06'; // Set default to max date

      input.addEventListener('change', function () {
        var value = input.value;
        if (value && new Date(value) >= new Date('2026-07-07')) {
          input.value = '2026-07-06';
          alert('Para esta organización, la fecha inicial debe ser anterior a 07/07/2026.');
        }
      });
    }
  } 
  h_scr = $(document).height() - ($(document).height() * 0.12);
  h_div_t = $("#totales").height();
  h_filtros = $("#filtros").height();
  $("#tabs").tabs({});
   $("#fhFin,#fhIni,#Organizacion,#TipoDoc,#Estado").change(function () {
    id = $(this).attr("id");
    if (id == 'TipoDoc') {
      if ($(this).val() == 'NC') {
        $("#RangoNumeracion").val("CM7D-1");
      }
      if ($(this).val() == 'RV') {
        $("#RangoNumeracion").val("FM7D-1");
      }
    }
    Consultar();
  });
  Consultar();
  FoliosRestantes();
});

function Consultar() {
  $.ajax({
    url: "../models/FacturacionElectronica.php",
    global: false,
    type: "POST",
    contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
    beforeSend: function () {
      LoadImg('Consultando información...');
    },
    data: ({
      op: 'consulta_documentos',
      org: $("#Organizacion").val(),
      fhIni: $("#fhIni").val(),
      estado: $("#estado").val(),
      Prefijo: $("#txt_TipoDoc").val(),
      tipo: $("#TipoDoc").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      var xml = '';
      var pdf = '';
      var proc = '';

      if (data != '' && data != null) {

        var tabla = `<table align="center" width="100%" id="tdResult1" class="table table-sm table-striped">
                        <thead class="thead-light">
                          <tr>
                            <th>SOCIEDAD</th>
                            <th>TIPO</th>
                            <th>CLASE</th>
                            <th>USUARIO</th>
                            <th>FECHA</th>
                            <th>CODIGO</th>
                            <th>PREFIJO</th>
                            <th>NUMERO</th>
                            <th>CLIENTE</th>
                            <th>EMAIL</th>
                            <th>PROCESAR</th>
                            <th>OPCIONES</th>
                            <th>STATUS</th>
                            <th>FECHA HORA</th>
                            <th>RANGO</th>
                          </tr>
                        </thead>
                        <tbody>`;

        var cont = 0;
        var tipo = '';
        var option = '';
        for (var i = 0; i <= data.length - 1; i++) {
          cont++;
          if ($.trim(data[i].COD_RESP) == '7200002') {
            xml = '<a href="../Modelo/XML_FIRMADOS/' + $.trim(data[i].ARCHIVO) + '" download="' + $.trim(data[i].ARCHIVO) + '" ></a>';
            if (data[i].TIPO == 1) {
              var archivo = $.trim(data[i].ARCHIVO).split('.');
              var nombrePDF = archivo[0] + '.pdf';
              pdf = '<a href="../Resources/TCPDF/Reportes/Factura.php?num=' + data[i].REFERENCIA + '&tipo=I"></a>';
            } else if (data[i].TIPO == 2) {
              var archivo = $.trim(data[i].ARCHIVO).split('.');
              var nombrePDF = archivo[0] + '.pdf';
              pdf = '<a href="../Resources/TCPDF/Reportes/Devolucion.php?num=' + data[i].REFERENCIA + '&tipo=I"></a>';
            }

          } else {
            xml = '';
            pdf = '';
          }
          var rol = $("#Rol").val();
          var disabled = '';
          if (
            rol != 26
            && rol != 1
            && rol != 23 //gerente logistico 
            && rol != 22 //auxiliar empaque
            && rol != 45 //Auxiliar facturador
            && rol != 41 //auxiliar empaque y facturacion
            && rol != 6 //Auxiliar de mercadeo
            && rol != 118 //gerente de mercadeo
            && rol != 113 //Compras mercadeo
          ) {
            disabled = 'disabled';
            $("#btnEnviarTodo").attr('disabled', true)
          }
          if ($.trim(data[i].CODIGO) == '200') {
            proc = '<button class="btn btn-info btn-sm" type="button" onClick="Swal.fire(\'Excelente\',\'Documento exitoso\',\'success\')">Exitosa</button>';
          } else if ($.trim(data[i].CODIGO) == '201') {
            proc = '<button class="btn btn-warning btn-sm" type="button" onClick="Swal.fire(\'Excelente\',\'Documento Enviado\',\'success\')">Enviado</button>';
          } else {
            proc = '<button class="btn btn-success btn-sm" type="button" onClick="GenerarProceso(this)" ' + disabled + '>Enviar</button>';
          }

          if (tipo != data[i].PREFIJO) {
            option += '<option value="' + data[i].PREFIJO + '">' + data[i].PREFIJO + '</option>';
          }
          tabla += ` <tr onDblClick="DetalleFactura(this)">
                        <!-- 00 -->
                        <td>${data[i].SOCIEDAD}</td>
                        <!-- 01 -->
                        <td>${data[i].TIPO}</td>
                        <!-- 02 -->
                        <td>${data[i].CLASE}</td>
                        <!-- 03 -->
                        <td>${data[i].USUARIO}</td>
                        <!-- 04 -->
                        <td>${data[i].FECHA}</td>
                        <!-- 05 -->
                        <td>${data[i].NUMERO}</td>
                        <!-- 06 -->
                        <td>${data[i].PREFIJO}</td>
                        <!-- 07 -->
                        <td>${data[i].REFERENCIA}</td>
                        <!-- 08 -->
                        <td>${data[i].CLIENTE}</td>
                        <!-- 09 -->
                        <td>${data[i].EMAIL}</td>
                        <!-- 10 -->
                        <td align="center">${proc}</td>
                        <!-- 11 -->
                        <td align="center">
                          <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <span class="glyphicon glyphicon-th"></span> <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                              <li><a onClick="Status(this)"><span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span> INFORMACION</a></li>
                              <li><a onClick="ActualizarStatus(this)"><span class="glyphicon glyphicon-refresh" aria-hidden="true"></span> REFRESCAR</a></li>
                              <li class="alert-danger"><a onClick="Descargas(this,'pdf')"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> PDF</a></li>
                              <li class="alert-success"><a onClick="Descargas(this,'xml')"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> XML</a></li>
                              <li class="alert-info"><a onClick="SendEmail(this)"><span class="glyphicon glyphicon-send" aria-hidden="true"></span> ENVIAR</a></li>
                            </ul>
                          </div>
                        </td>
                        <td>${$.trim(data[i].CODIGO)} - ${$.trim(data[i].MENSAJE)}</td>
                        <td>${data[i].FECHA_HORA}</td>
                        <td>${data[i].RANGO}</td>
                      </tr>`;

        }
        tabla += '</table>';
        $("#Result").html(tabla);
        $("#totales").html('Total documentos : ' + cont);
      } else {
        $("#Result").html(`<div class="alert alert-danger" role="alert">
                            <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                              <span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
                            </div>`);
      }
    }
  }).always(function (data) {
    UnloadImg();
  }).fail(function (data) {});
}

function DetalleFactura(ob) {
  var num = $.trim($(ob).find('td').eq(7).html());
  var tipo = $.trim($(ob).find('td').eq(2).html());
  let op = '';
  if (tipo == 'NC') {
    op = 's_nota_credito';
  } else {
    op = 's_detalle_factura';
  }
  $.ajax({
    url: "../models/FacturacionElectronica.php",
    global: false,
    type: "POST",
    contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
    beforeSend: function () {
      //LoadImg('Consultando información...');  
    },
    data: ({
      op: op,
      num: num,
      tipo: tipo
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data != '' && data != null) {
        if (tipo == 'NC') {
          let fecha = data[0].FECHA_HORA;
          let numNc = data[0].NUMERO_DOCUMENTO;
          $("#fhFact").val(fecha);
          $("#NumFact").val(numNc);
          $("#tipoFact").val(tipo);
          $("#ModalContenidoDetalleFactura").html(`<div class="alert alert-info" role="alert"> 
           										   ACTUALIZACION DE NOTA CRÉDITO
												 </div>`);

        } else {
          var fecha = '';
          var numero = '';
          var tabla = `<table align="center" width="100%" id="tdResult2" class="table table-sm table-striped">
						<thead class="thead-light">
							<tr>
								<th>POSICION</th>
								<th>CODIGO</th>
								<th>DESCRIPCION</th>
								<th>VUNITARIO</th>
								<th>VDESCUENTO</th>
								<th>VNETO</th>
								<th>ELIMINAR</th>
							</tr>
						</thead>
						<tbody>`;

          for (var i = 0; i <= data.length - 1; i++) {
            tabla += `<tr>
                        <td>${data[i].POSICION_FACTURA}</td>
                        <td>${data[i].CODIGO_MATERIAL}</td>
                        <td>${data[i].DESCRIPCION}</td>
                        <td>${formatNum(data[i].VALOR_UNITARIO, '$')}</td>
                        <td>${formatNum(data[i].VALOR_DESCUENTO, '$')}</td>
                        <td>${formatNum(data[i].VALOR_NETO, '$')}</td>
                        <td align="center">
                          <button class="btn btn-danger btn-sm" type="button" onClick="EliminarPosicion('${data[i].POSICION_FACTURA}', '${data[i].CODIGO_MATERIAL}', '${data[i].NUMERO_FACTURA}', this)">
                            <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                          </button>&nbsp;
                        </td>
                      </tr>`;

            fecha = data[i].FECHA;
            numero = data[i].NUMERO_FACTURA;
          }
          tabla += '</table>';
          $("#fhFact").val(fecha);
          $("#NumFact").val(numero);
          $("#tipoFact").val(tipo);
          $("#ModalContenidoDetalleFactura").html(tabla);
        }
      } else {
        $("#ModalContenidoDetalleFactura").html(`<div class="alert alert-danger" role="alert"> 
           										   NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
												 </div>`);
      }
      $("#ModalDetalleFactura").modal("show");
    }
  }).fail(function (data) {
    console.log(data);
  });

}

function EliminarPosicion(pos, cod, num, ob) {
  $.ajax({
    url: '../models/FacturacionElectronica.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      op: "d_detalle_factura",
      pos: pos,
      cod: cod,
      num: num
    }),
    dataType: "html",
    async: false,
    success: function (data) {
      if (data == 1) {
        $(ob).parent().parent().remove();
      }
    }
  }).fail(function (data) {
    console.log(data);
  });
}

function ActualizarFecha() {
  var fecha = $("#fhFact").val();
  var numero = $("#NumFact").val();
  var tipo = $("#tipoFact").val();
  $.ajax({
    url: '../models/FacturacionElectronica.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      op: "u_fecha_factura",
      fecha: fecha,
      numero: numero,
      tipo: tipo
    }),
    dataType: "html",
    async: false,
    success: function (data) {
      console.log(data);
      if (data == 1) {
        Swal.fire('Excelente', 'Fecha actualizada', 'success');
      }
    }
  }).fail(function (data) {
    console.log(data);
  });


}

function Status(ob) {
  var obj = $(ob).parent().parent().parent().parent().parent();
  var doc = $.trim(obj.find("td").eq(5).html());
  $("#ModalInfo").modal("show");

  $.ajax({
    url: "../models/FacturacionElectronica.php",
    global: false,
    type: "POST",
    contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
    beforeSend: function () {},
    data: ({
      op: 'status_documentos',
      org: $("#Organizacion").val(),
      doc: doc
    }),
    dataType: "json",
    async: true,
    success: function (data) {
      if (data != '' && data != null) {
        let tabla = `<table class="form" width="100%">
                    <tbody>`;
        for (let i = 0; i <= data.length - 1; i++) {
          let span = '';
          if (data[i].CODIGO === '200') {
            span = `
              <td colspan="2" class="alert-success">
                <span class="alert-success glyphicon glyphicon-ok-sign" aria-hidden="true"></span> Exitoso
              </td>
            `;
          } else {
            span = `
              <td colspan="2" class="alert-warning">
                <span class="alert-warning glyphicon glyphicon-remove-sign" aria-hidden="true"></span> Con errores
              </td>
            `;
          }
          tabla += `
          <tr>${span}</tr>
          <tr>
            <td>NUMERO</td>
            <td>${data[i].NUMERO}</td>
          </tr>
          <tr>
            <td>CODIGO</td>
            <td>${data[i].CODIGO}</td>
          </tr>
          <tr>
            <td>MENSAJE</td>
            <td>${data[i].MENSAJE}</td>
          </tr>
          <tr>
            <td>FECHA</td>
            <td>${data[i].FECHA}</td>
          </tr>
          <tr>
            <td>TIPO</td>
            <td>${data[i].TIPO}</td>
          </tr>
          <tr>
            <td>CUFE</td>
            <td>${data[i].CUFE}</td>
          </tr>
          <tr><td colspan="2"><hr/></td></tr>
        `;
        }
        tabla += `
        </tbody>
      </table>
    `;
        $("#ModalContenido").html(tabla);
      } else {
        $("#ModalContenido").html(`
      <div class="alert alert-danger" role="alert">
        <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
        <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
      </div>
    `);
      }

    }
  });


}


function GenerarProceso(ob) {
  var boton = $(ob);
  var obj = $(ob).parent().parent();
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var Email = $.trim(obj.find("td").eq(9).html());
  var rango = $.trim(obj.find("td").eq(14).html());


  if (boton.hasClass("btn-info")) {
    Swal.fire('Excelente', 'Documento exitoso', 'success');
  } else {

    if (VerificarDoc(doc, ref) == 0) {

      var tokenEmpresa = $.trim($("#tokenEmpresa").val());
      var tokenPassword = $.trim($("#tokenPassword").val());
      var enviarAdjunto = 0;
      var RangoNumeracion = rango;
      var consecutivoDocumento = '';
      if (tipo == 1) { //Facturas
        consecutivoDocumento = prefix + ref;
      } else if (tipo == 2) { //Devoluciones
        consecutivoDocumento = prefix + doc;
      } else if (tipo == 6) { //Documento soporte
        consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10));
      } else { //Notas
        consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
      }


      //Tipos de documentos 
      //1 : Factura
      //2 : Devolucion
      //3 : Nota Credito

      var _link = '';
      switch ($.trim($("#TipoDoc").val())) {
        case 'RV':
          _link = '../../DEMO/ProcesarFacturasPruebas.php';
          break;
        case 'DA':
          _link = '../../DEMO/ProcesarDevolucion.php';
          break;
        case 'NC':
          _link = '../../DEMO/ProcesarNotas.php';
          break;
        case 'DE':
          _link = '../../DEMO/ProcesarDocumentoSoporte.php';
          break;

      }
      console.log(`tokenEmpresa         : ${tokenEmpresa}
                  tokenPassword        : ${tokenPassword}
                  RangoNumeracion      : ${RangoNumeracion}
                  consecutivoDocumento : ${consecutivoDocumento}
                  enviarAdjunto        : ${enviarAdjunto}
                  correo               : ${Email}
                  Check                : 0
                  factura              : ${ref}
                  documento            : ${doc}
                  soc                  : ${soc}
                  _link                 :${_link} `);

      $.ajax({
        url: _link,
        type: "POST",
        encoding: "UTF-8",
        onbeforeunload: function () {},
        error: function () {},
        beforeSend: function () {
          boton.attr("disabled", true);
          $.trim(obj.find("td").eq(12).html('Enviando información...'));
        },
        data: ({
          tokenEmpresa: tokenEmpresa,
          tokenPassword: tokenPassword,
          RangoNumeracion: RangoNumeracion,
          consecutivoDocumento: consecutivoDocumento,
          enviarAdjunto: enviarAdjunto,
          correo: Email,
          Check: 0,
          factura: ref, //numero de factura,
          documento: doc,
          soc: soc
        }),
        dataType: "json",
        async: true,
        success: function (data) {
          console.log(data);

          codigo = String(data.codigo);
          mensaje = '';
          switch ($.trim($("#TipoDoc").val())) {
            case 'RV':
              mensaje = String(data.mensaje);

              if (data.reglasValidacionDIAN != null) {
                if (Array.isArray(data.reglasValidacionDIAN.string)) {
                  for (var x = 0; x <= data.reglasValidacionDIAN.string.length - 1; x++) {
                    mensaje += data.reglasValidacionDIAN.string[x];
                  }
                } else {
                  mensaje += data.reglasValidacionDIAN.string;
                }
              }
              break;
            case 'DA':
              mensaje = String(data.mensaje);
              if (data.reglasValidacionDIAN != null) {
                console.log('entro');
                if (Array.isArray(data.reglasValidacionDIAN.string)) {
                  for (var x = 0; x <= data.reglasValidacionDIAN.string.length - 1; x++) {
                    mensaje += data.reglasValidacionDIAN.string[x];
                  }
                } else {
                  mensaje += data.reglasValidacionDIAN.string;
                }
              }
              break;
            case 'NC':
              mensaje = String(data.mensaje);
              break;
            case 'DE':
              mensaje = String(data.mensaje);
              if (data.reglasValidacionDIAN != null) {
                if (Array.isArray(data.reglasValidacionDIAN.string)) {
                  for (var x = 0; x <= data.reglasValidacionDIAN.string.length - 1; x++) {
                    mensaje += data.reglasValidacionDIAN.string[x];
                  }
                } else {
                  mensaje += data.reglasValidacionDIAN.string;
                }
              }
              break;

          }
          //console.log(mensaje);
          consecutivo = data.consecutivoDocumento;
          cufe = data.cufe;
          tipo = $.trim($("#TipoDoc").val());
          numero = doc;

          if (codigo == 200) {
            $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
            $("input,select,button").attr("disabled", false);
            //consecutivo
            boton.removeClass("btn-success");
            boton.addClass("btn-info");
            boton.text("Exitosa");
          } else if (codigo == 201) {
            $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
            $("input,select,button").attr("disabled", false);
            //consecutivo
            boton.removeClass("btn-success");
            boton.addClass("btn-warning");
            boton.text("Enviado");
          } else {
            $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
            $("input,select,button").attr("disabled", false);
          }
          GuardarResDian(tipo, numero, codigo, mensaje, consecutivo, cufe);
          //Consultar();
          boton.attr("disabled", false);

        }
      }).always(function (data) {
        UnloadImg();
      }).fail(function (data) {
        console.log(data);
        $("input,select,button").attr("disabled", false);
      });
    } else {
      Swal.fire('Oops', 'Documento enviado previamente', 'warning');
      // Consultar();
    }

  }

}


function VerificarDoc(doc, ref) {

  var sw = 0;

  $.ajax({
    url: '../models/FacturacionElectronica.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      op: "V_DOC",
      doc: doc,
      ref: ref
    }),
    dataType: "json",
    async: true,
    success: function (data) {

      if (data.length) {

        sw = 1;
      }
    }
  }).fail(function (data) {
    console.log(data);
  });
  return sw;
}

function GuardarResDian(tipo, numero, codigo, mensaje, consecutivo, cufe) {

  $.ajax({
    url: '../models/FacturacionElectronica.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      op: "I",
      tipo: tipo,
      numero: numero,
      codigo: codigo,
      mensaje: mensaje,
      consecutivo: consecutivo,
      cufe: cufe
    }),
    dataType: "html",
    async: true,
    success: function (data) {

      if (data > 0) {

      }
    }
  });

}


function LoadImg(texto) {
  html = '<center>'
    + '<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'
    + '<figcaption>' + texto + '</figcaption>'
    + '</center>';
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


function SendEmail(ob) {
  var obj = $(ob).parent().parent().parent().parent().parent();
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var Email = $.trim(obj.find("td").eq(9).html());
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());
  var tokenPassword = $.trim($("#tokenPassword").val());

  if (tipo == 1) { //Facturas
    consecutivoDocumento = prefix + ref; //SETT1
  } else if (tipo == 2) { //Devoluciones
    consecutivoDocumento = prefix + doc; //SETT1
  } else { //Notas
    consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
    console.log('Consecutivo : ' + consecutivoDocumento);
  }

  Swal.fire({
    title: 'Enviar email a cliente',
    input: 'text',
    inputAttributes: {
      autocapitalize: 'off'
    },
    showCancelButton: true,
    confirmButtonText: 'Enviar',
    showLoaderOnConfirm: true,
    preConfirm: (mail) => {
      if (mail != '') {
        $.ajax({
          url: '../../DEMO/EnviarMail.php',
          type: "POST",
          encoding: "UTF-8",
          data: ({
            tokenEmpresa: tokenEmpresa,
            tokenPassword: tokenPassword,
            consecutivoDocumento: consecutivoDocumento,
            tipo: tipo,
            numero: doc,
            sociedad: soc,
            mail: mail
          }),
          dataType: "json",
          async: false,
          success: function (data) {
            console.log(data);
            if (data.codigo == 200) {
              Swal.fire('Excelente', data.resultado + ' - ' + data.mensaje, 'success');
            } else {
              Swal.fire('Error', data.resultado + ' - ' + data.mensaje, 'error');
            }

          }
        }).always(function (data) {
          console.log(data);
        })
      } else {
        Swal.fire('Error', 'Campo de correo vacio', 'error');
      }
    },
  }).then((result) => {

  })

}

function Descargas(ob, tipoDesc) {

  var boton = $(ob);
  var obj = $(ob).parent().parent().parent().parent().parent();

  //alert(obj.html());
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var Email = $.trim(obj.find("td").eq(9).html());
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());
  var tokenPassword = $.trim($("#tokenPassword").val());

  if (tipo == 1) { //Facturas
    consecutivoDocumento = prefix + ref; //SETT1
  } else if (tipo == 2) { //Devoluciones
    consecutivoDocumento = prefix + doc; //SETT1
  } else if (tipo == 6) { //Documento soporte
    consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); //SETT1
  } else { //Notas
    consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
    console.log('Consecutivo : ' + consecutivoDocumento);
  }

  $.ajax({
    url: '../../DEMO/DescargarDocumento.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      tokenEmpresa: tokenEmpresa,
      tokenPassword: tokenPassword,
      consecutivoDocumento: consecutivoDocumento,
      tipo: tipo,
      numero: doc,
      sociedad: soc,
      tipoDesc: tipoDesc
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data);
      if (data[0].error == false) {
        var url = "../../DEMO/documentos/" + data[0].doc;
        var anchor = document.createElement('a');
        anchor.href = url;
        anchor.download = data[0].doc;
        document.body.appendChild(anchor);
        anchor.click();
      } else {
        Swal.fire('Error', 'Documento no encontrado', 'error');
      }
    }
  });
}


function ActualizarStatus(ob) {

  var boton = $(ob);

  var obj = $(ob).parent().parent().parent().parent().parent();
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var Email = $.trim(obj.find("td").eq(9).html());
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());
  var tokenPassword = $.trim($("#tokenPassword").val());

  if (tipo == 1) { //Facturas
    consecutivoDocumento = prefix + ref; //SETT1
  } else if (tipo == 2) { //Devoluciones
    consecutivoDocumento = prefix + doc; //SETT1
  } else if (tipo == 6) { //Documento soporte
    consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); //SETT1
  } else { //Notas		
    consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
  }

  $.ajax({
    url: '../../DEMO/ActualizarStatus.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      tokenEmpresa: tokenEmpresa,
      tokenPassword: tokenPassword,
      consecutivoDocumento: consecutivoDocumento,
      tipo: tipo,
      numero: doc,
      sociedad: soc
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data);
      codigo = data.codigo;
      mensaje = String(data.mensajeDocumento);
      consecutivo = String(data.consecutivo);
      cufe = String(data.cufe);
      GuardarResDian(prefix, doc, codigo, mensaje, consecutivo, cufe)
      if (codigo == 200) {

        $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
        $("input,select,button").attr("disabled", false);
        boton.removeClass("btn-success");
        obj.find("td").eq(10).find('button').addClass("btn-info");
        obj.find("td").eq(10).find('button').text("Exitosa");
      } else if (codigo == 201) {

        $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
        $("input,select,button").attr("disabled", false);
        obj.find("td").eq(10).find('button').removeClass("btn-success");
        obj.find("td").eq(10).find('button').addClass("btn-warning");
        obj.find("td").eq(10).find('button').text("Enviado");

      } else {

        $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
        $("input,select,button").attr("disabled", false);
      }

    }
  }).always(function (data) {
    console.log(data);
  })
}

function EnviarTodo() {
  $("#tdResult1 tr:gt(0)").each(function (index, element) {
    var fila = $(this);
    var codigo = fila.find("td").eq(13).html();
    if (codigo != '200' && codigo != '201') {
      fila.find("td").eq(10).find('button').click();
      //setTimeout(console.log(fila.find("td").find('button').html()+' '+fila.find("td").eq(5).html()), 5000);
    }
  });

}

function RefrescarTodo() {
  var filas = $("#tdResult1 tr:gt(0)").toArray();
  var total = filas.length;
  var procesados = 0;
  var actualizados = 0;
  var errores = 0;
  var indice = 0;

  $("#btnRefrescarTodo").attr("disabled", true);
  $("#btnEnviarTodo").attr("disabled", true);

  $.notify({
    icon: 'glyphicon glyphicon-refresh',
    message: 'Refrescando estados: 0 de ' + total
  }, {
    type: 'info',
    allow_dismiss: false,
    showProgressbar: false,
    delay: 0,
    placement: { from: 'top', align: 'right' },
    template: '<div data-notify="container" class="col-xs-4 alert alert-{0}" role="alert" id="notifyRefrescar">' +
      '<span data-notify="icon"></span> <span data-notify="message">{2}</span>' +
      '</div>'
  });

  function procesarSiguiente() {
    if (indice >= filas.length) {
      $("#btnRefrescarTodo").attr("disabled", false);
      $("#btnEnviarTodo").attr("disabled", false);
      $("#notifyRefrescar").fadeOut(400, function(){ $(this).remove(); });
      Swal.fire('Proceso finalizado',
        'Actualizados: ' + actualizados + '<br>Errores: ' + errores + '<br>Total procesados: ' + procesados,
        'info');
      return;
    }

    var fila = $(filas[indice]);
    var codigoActual = $.trim(fila.find("td").eq(12).html()).split(' - ')[0];

    if (codigoActual == '200') {
      procesados++;
      indice++;
      $("#notifyRefrescar").find('[data-notify="message"]').html('Refrescando estados: ' + procesados + ' de ' + total);
      procesarSiguiente();
      return;
    }

    var tipo = parseInt($.trim(fila.find("td").eq(1).html()));
    var doc = $.trim(fila.find("td").eq(5).html());
    var prefix = $.trim(fila.find("td").eq(6).html());
    var ref = $.trim(fila.find("td").eq(7).html());
    var soc = parseInt($.trim(fila.find("td").eq(0).html()));
    var tokenEmpresa = $.trim($("#tokenEmpresa").val());
    var tokenPassword = $.trim($("#tokenPassword").val());
    var consecutivoDocumento = '';

    if (tipo == 1) {
      consecutivoDocumento = prefix + ref;
    } else if (tipo == 2) {
      consecutivoDocumento = prefix + doc;
    } else if (tipo == 6) {
      consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10));
    } else {
      consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
    }

    fila.find("td").eq(12).html('Refrescando...');

    $.ajax({
      url: '../../DEMO/ActualizarStatus.php',
      type: "POST",
      encoding: "UTF-8",
      data: ({
        tokenEmpresa: tokenEmpresa,
        tokenPassword: tokenPassword,
        consecutivoDocumento: consecutivoDocumento,
        tipo: tipo,
        numero: doc,
        sociedad: soc
      }),
      dataType: "json",
      async: true,
      success: function (data) {
        var codigo = data.codigo;
        var mensaje = String(data.mensajeDocumento);
        var consecutivo = String(data.consecutivo);
        var cufe = String(data.cufe);

        GuardarResDian(prefix, doc, codigo, mensaje, consecutivo, cufe);
        fila.find("td").eq(12).html(codigo + ' - ' + mensaje);

        if (codigo == 200) {
          fila.find("td").eq(10).find('button').removeClass("btn-success");
          fila.find("td").eq(10).find('button').addClass("btn-info");
          fila.find("td").eq(10).find('button').text("Exitosa");
          actualizados++;
        } else if (codigo == 201) {
          fila.find("td").eq(10).find('button').removeClass("btn-success");
          fila.find("td").eq(10).find('button').addClass("btn-warning");
          fila.find("td").eq(10).find('button').text("Enviado");
          actualizados++;
        } else {
          errores++;
        }

        procesados++;
        indice++;
        $("#notifyRefrescar").find('[data-notify="message"]').html('Refrescando estados: ' + procesados + ' de ' + total);
        procesarSiguiente();
      },
      error: function () {
        errores++;
        procesados++;
        indice++;
        fila.find("td").eq(12).html('Error al refrescar');
        $("#notifyRefrescar").find('[data-notify="message"]').html('Refrescando estados: ' + procesados + ' de ' + total);
        procesarSiguiente();
      }
    });
  }

  procesarSiguiente();
}

function FoliosRestantes() {
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());
  var tokenPassword = $.trim($("#tokenPassword").val());
  $.ajax({
    url: '../../DEMO/ConsultaFolios.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      tokenEmpresa: tokenEmpresa,
      tokenPassword: tokenPassword
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (parseInt(data.foliosRestantes) <= 2000) {
        $("#txtFolios").css('background', '#E0797B');
      } else {
        $("#txtFolios").css('background', '#79E0A0');
      }
      $("#txtFolios").val(formatNum(parseInt(data.foliosRestantes)));
    }
  }).fail(function (data) {
    console.log(data);
  });


}
