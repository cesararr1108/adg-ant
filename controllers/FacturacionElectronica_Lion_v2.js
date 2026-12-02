$(function () {
  // DEBUG LYONFE — forzado a false en producción (ignorar localStorage y query params)
  // Para reactivar: restaurar el bloque original con URLSearchParams y localStorage
  window.LIONFE_DEBUG = false;
  try { localStorage.removeItem('LIONFE_DEBUG'); } catch(e) {}

  // window.LYONFE_TEST = (function () {
  //   try {
  //     var p = new URLSearchParams(window.location.search);
  //     if (p.get('lyonTest') === '1') return true;
  //   } catch (e) {}
  //   try {
  //     return localStorage.getItem('LYONFE_TEST') === '1';
  //   } catch (e) {}
  //   return false;
  // })();
  window.LYONFE_TEST = false;
  try { localStorage.removeItem('LYONFE_TEST'); } catch(e) {}

  window.LYONFE_TESTSETID = (function () {
    try {
      var p = new URLSearchParams(window.location.search);
      var v = p.get('testSetId');
      if (v && String(v).trim() !== '') return String(v).trim();
    } catch (e) {}
    return '57c14a7b-1740-400f-afa4-3322ba35019e';
  })();

  function loadTokenEmpresa() {
    var soc = $.trim($("#Organizacion").val());
    console.log('loadTokenEmpresa org seleccionada:', soc);
    if (!soc) {
      console.warn('No hay organización seleccionada, no se carga token');
      return;
    }
    $.ajax({
      url: '../models/FacturacionElectronica_Lion_v2.php',
      type: 'POST',
      data: {
        op: 'get_config_lyon',
        sociedad: soc
      },
      dataType: 'json',
      async: true,
      success: function (res) {
        console.log('Respuesta get_config_lyon:', res);
        if (res && res.success) {
          $("#tokenEmpresa").val(res.token || '');
          console.log('Token LyonFE cargado para org', soc, ':', res.token);
        } else {
          console.error('Respuesta inesperada de get_config_lyon', res);
        }
      },
      error: function (xhr, status, err) {
        console.error('No se pudo cargar config LyonFE para org', soc, status, err);
      }
    });
  }

  loadTokenEmpresa();

  // Panel de debug LyonFE
  function showLyonDebug(url, payload, response) {
    try {
      $('#lyonfe_debug_url').val(url || '');
      $('#lyonfe_debug_payload').val(payload ? JSON.stringify(payload, null, 2) : '');
      $('#lyonfe_debug_response').val(response ? JSON.stringify(response, null, 2) : '');
      $('#lyonfe_debug_panel').show();
    } catch (e) {
      console.error('Error mostrando debug LyonFE:', e);
    }
  }

  window.showLyonDebug = showLyonDebug;

  // DEBUG LYONFE — desactivado en producción
  // Para reactivar: comentar la línea window.LIONFE_DEBUG=false y descomentar updateLyonDebugToggle() y el $('#lyonfe_debug_toggle').show()
  window.LIONFE_DEBUG = false;
  try { localStorage.removeItem('LIONFE_DEBUG'); } catch(e) {}

  function updateLyonDebugToggle() {
    var active = window.LIONFE_DEBUG === true;
    $('#chkLyonDebug').prop('checked', active);
    $('#lyonfe_debug_panel').toggle(active);
    $('#lyonfe_debug_status')
      .text(active ? 'Encendido' : 'Apagado')
      .removeClass('bg-secondary bg-success')
      .addClass(active ? 'bg-success' : 'bg-secondary');
  }

  // updateLyonDebugToggle(); // desactivado en producción
  // $('#lyonfe_debug_toggle').show(); // desactivado en producción

  $('#chkLyonDebug').on('change', function () {
    window.LIONFE_DEBUG = $(this).is(':checked');
    try {
      localStorage.setItem('LIONFE_DEBUG', window.LIONFE_DEBUG ? '1' : '0');
    } catch (e) {}
    updateLyonDebugToggle();
  });

  h_scr = $(document).height() - ($(document).height() * 0.12);
  h_div_t = $("#totales").height();
  h_filtros = $("#filtros").height();
  $("#tabs").tabs({});
  $("#fhIni").val(FechaActual2());
  $("#fhFin").val(FechaActual2());
  $("#fhFin,#fhIni,#Organizacion,#TipoDoc,#Estado").change(function () {
    id = $(this).attr("id");
    if (id == 'Organizacion') {
      loadTokenEmpresa();
    }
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
  $("#txtFolios").val("ILIMITADOS").css('background', '#79E0A0');
  // Modo pruebas: sincronizar checkbox con estado guardado
  if (window.LYONFE_TEST === true) {
    $('#chkPruebas').prop('checked', true);
  }
  $('#chkPruebas').on('change', function () {
    window.LYONFE_TEST = $(this).is(':checked');
    try {
      localStorage.setItem('LYONFE_TEST', window.LYONFE_TEST ? '1' : '0');
    } catch (e) {}
    $('#txtTestSetId').prop('disabled', !window.LYONFE_TEST);
  });
  $('#txtTestSetId').val(window.LYONFE_TESTSETID || '');
  $('#txtTestSetId').prop('disabled', !window.LYONFE_TEST);
  $('#txtTestSetId').on('change', function () {
    var v = $.trim($(this).val());
    if (v !== '') {
      window.LYONFE_TESTSETID = v;
    }
  });
});

/**
 * Extrae el estado real devuelto por la DIAN dentro de la respuesta de LyonFE.
 * Soporta SendBillSyncResponse (síncrono), SendTestSetAsyncResponse (asíncrono)
 * y GetStatusResponse (lookup).
 */
function lk_dianStatusFromResponse(data) {
  var result = {
    codigo: null,
    mensaje: '',
    errorMessages: []
  };
  try {
    var body = data && data.ResponseDian && data.ResponseDian.Envelope && data.ResponseDian.Envelope.Body;
    if (!body) return result;

    var res = null;
    if (body.SendBillSyncResponse && body.SendBillSyncResponse.SendBillSyncResult) {
      res = body.SendBillSyncResponse.SendBillSyncResult;
    } else if (body.GetStatusResponse && body.GetStatusResponse.GetStatusResult) {
      res = body.GetStatusResponse.GetStatusResult;
    } else if (body.SendTestSetAsyncResponse && body.SendTestSetAsyncResponse.SendTestSetAsyncResult) {
      res = body.SendTestSetAsyncResponse.SendTestSetAsyncResult;
    }
    if (!res) return result;

    var isValid = String(res.IsValid || '').toLowerCase();
    var statusCode = String(res.StatusCode || '');
    var statusMessage = String(res.StatusMessage || '');
    var statusDescription = String(res.StatusDescription || '');

    if (isValid === 'true' || statusCode === '00') {
      result.codigo = '200';
    } else if (isValid === 'false' || (statusCode !== '' && statusCode !== '00')) {
      result.codigo = '400';
    }

    result.mensaje = statusMessage || statusDescription || '';

    if (res.ErrorMessage && res.ErrorMessage.string) {
      result.errorMessages = Array.isArray(res.ErrorMessage.string)
        ? res.ErrorMessage.string
        : [res.ErrorMessage.string];
    }
  } catch (e) {}
  return result;
}

function Consultar() {
  $.ajax({
    url: "../models/FacturacionElectronica_Lion_v2.php",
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
      fhFin: $("#fhFin").val(),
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
                            <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <span class="bi bi-grid-3x3-gap"></span> <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                              <li><a onClick="Status(this)"><span class="bi bi-info-circle" aria-hidden="true"></span> INFORMACION</a></li>
                              <li><a onClick="ActualizarStatus(this)"><span class="bi bi-arrow-clockwise" aria-hidden="true"></span> REFRESCAR</a></li>
                              <li class="alert-danger"><a onClick="Descargas(this,'pdf')"><span class="bi bi-file-earmark-pdf" aria-hidden="true"></span> PDF</a></li>
                              <li class="alert-success"><a onClick="Descargas(this,'xml')"><span class="bi bi-file-earmark-code" aria-hidden="true"></span> XML</a></li>
                              <li class="alert-info"><a onClick="SendEmail(this)"><span class="bi bi-send" aria-hidden="true"></span> ENVIAR</a></li>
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
                            <span class="bi bi-exclamation-triangle" aria-hidden="true"></span>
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
    url: "../models/FacturacionElectronica_Lion_v2.php",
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
                            <span class="bi bi-trash" aria-hidden="true"></span>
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
    url: '../models/FacturacionElectronica_Lion_v2.php',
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
    url: '../models/FacturacionElectronica_Lion_v2.php',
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
  var obj = $(ob).closest('tr');
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var clase = $.trim(obj.find("td").eq(2).html());
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var consecutivo = '';

  if (clase === 'RV' || tipo == 1) {
    consecutivo = prefix + ref;
  } else if (clase === 'DA' || tipo == 2) {
    consecutivo = prefix + doc;
  } else if (clase === 'DE' || tipo == 6) {
    consecutivo = 'SP' + parseInt(doc.substring(3, 10));
  } else if (clase === 'NC') {
    consecutivo = prefix + '44' + doc.substring(3, 10);
  } else if (clase === 'ND') {
    consecutivo = prefix + doc.substring(doc.length - 5);
  }

  $("#ModalInfo").modal("show");

  $.ajax({
    url: "../models/FacturacionElectronica_Lion_v2.php",
    global: false,
    type: "POST",
    contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
    beforeSend: function () {},
    data: ({
      op: 'status_documentos',
      org: soc,
      doc: doc,
      consecutivo: consecutivo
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
            <td>CONSECUTIVO</td>
            <td>${data[i].CONSECUTIVO}</td>
          </tr>
          <tr>
            <td>CUFE</td>
            <td>${data[i].CUFE}</td>
          </tr>
          <tr>
            <td>URL_XML</td>
            <td>${data[i].URL_XML || ''}</td>
          </tr>
          <tr>
            <td>URL_PDF</td>
            <td>${data[i].URL_PDF || ''}</td>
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
        <span class="bi bi-exclamation-triangle" aria-hidden="true"></span>
        <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
      </div>
    `);
      }

    }
  });


}


function GenerarProceso(ob) {
  console.log('LYONFE_DEBUG activo:', window.LIONFE_DEBUG === true);
  var boton = $(ob);
  var obj = $(ob).parent().parent();
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var claseFila = $.trim(obj.find("td").eq(2).html()); // RV, DA, NC, DE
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
      // Determinar consecutivo por CLASE mostrada en la fila
      if (claseFila === 'RV') {
        consecutivoDocumento = prefix + ref; // Facturas: prefijo + referencia
      } else if (claseFila === 'DA') {
        consecutivoDocumento = prefix + doc; // Devoluciones: prefijo + número
      } else if (claseFila === 'NC') {
        consecutivoDocumento = prefix + doc; // Notas crédito: prefijo + número
      } else if (claseFila === 'DE') {
        consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); // Documento soporte: SP + número recortado
      } else if (claseFila === 'ND') {
        consecutivoDocumento = prefix + doc.substring(doc.length - 5); // Notas débito: prefijo + últimos 5 dígitos
      } else if (tipo == 6) {
        consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); // Documento soporte legacy
      } else {
        // Fallback conservador
        consecutivoDocumento = prefix + doc;
      }


      //Tipos de documentos 
      //1 : Factura
      //2 : Devolucion
      //3 : Nota Credito
      //4 : Nota Debito

      var _link = '';
      // Determinar endpoint por CLASE de la fila (robusto ante cambios del select)
      if (claseFila === 'RV') {
        _link = '../../DEMO/procesarFacturasPruebas_lyonfe_v2.php';
      } else if (claseFila === 'NC') {
        _link = '../../DEMO/ProcesarNotasLion_v2.php';
      } else if (claseFila === 'DA') {
        _link = '../../DEMO/ProcesarDevolucionLion_v2.php';
      } else if (claseFila === 'DE') {
        _link = '../../DEMO/ProcesarDocumentoSoporte_Lyon_v2.php';
      } else if (claseFila === 'ND') {
        _link = '../../DEMO/ProcesarNotasDebitoLion_v2.php';
      } else {
        // Fallback al select como segunda fuente
        switch ($.trim($("#TipoDoc").val())) {
          case 'RV': _link = '../../DEMO/procesarFacturasPruebas_lyonfe_v2.php'; break;
          case 'NC': _link = '../../DEMO/ProcesarNotasLion_v2.php'; break;
          case 'DA': _link = '../../DEMO/ProcesarDevolucionLion_v2.php'; break;
          case 'DE': _link = '../../DEMO/ProcesarDocumentoSoporte_Lyon_v2.php'; break;
          default: _link = '../../DEMO/ProcesarNotasLion_v2.php'; break; // fallback seguro
        }
      }
      console.log(`tokenEmpresa         : ${tokenEmpresa} 
                  RangoNumeracion      : ${RangoNumeracion}
                  consecutivoDocumento : ${consecutivoDocumento}
                  enviarAdjunto        : ${enviarAdjunto}
                  correo               : ${Email}
                  Check                : 0
                  factura              : ${ref}
                  documento            : ${doc}
                  soc                  : ${soc}
                  _link                 :${_link} `);

      var pruebasFlag = (function () {
        try {
          if ($('#chkPruebas').length && $('#chkPruebas').prop('checked') === true) return 1;
        } catch (e) {}
        return (window.LYONFE_TEST === true) ? 1 : 0;
      })();

      var postData = {
        tokenEmpresa: tokenEmpresa,
        RangoNumeracion: RangoNumeracion,
        consecutivoDocumento: consecutivoDocumento,
        enviarAdjunto: enviarAdjunto,
        correo: Email,
        Check: 0,
        factura: ref,
        documento: doc,
        soc: soc,
        pruebas: pruebasFlag,
        testSetId: (pruebasFlag === 1) ? ($.trim($('#txtTestSetId').val()) || window.LYONFE_TESTSETID || '') : ''
      };

      // Campos requeridos para Nota Crédito en LyonFE (por CLASE de la fila: NC y DA en sociedad 1000)
      if (claseFila === 'NC') {
        postData.discrepancyresponsecode = 1;
        postData.discrepancyresponsedescription = 'NOTA CREDITO';
      } else if (claseFila === 'DA') {
        postData.discrepancyresponsecode = 1;
        postData.discrepancyresponsedescription = 'DEVOLUCIÓN PARCIAL DE MERCANCÍA';
      } else if (claseFila === 'ND') {
        postData.discrepancyresponsecode = 1;
        postData.discrepancyresponsedescription = 'NOTA DEBITO';
      }

      console.log('LYONFE postData (enviado al backend):', JSON.stringify(postData, null, 2));

      if (window.LIONFE_DEBUG === true) {
        postData.debug = 1;
        console.log('LIONFE_DEBUG postData:', JSON.stringify(postData, null, 2));
      }

      $.ajax({
        url: _link,
        type: "POST",
        encoding: "UTF-8",
        onbeforeunload: function () {},
        error: function (xhr, status, err) {
          try {
            var errData = null;
            try {
              errData = JSON.parse(xhr.responseText);
            } catch (e) {}
            if (window.LIONFE_DEBUG === true) {
              showLyonDebug(_link, postData, errData || { status: status, error: err, responseText: xhr.responseText });
            }
            console.log('LYONFE ajax error status:', status);
            console.log('LYONFE ajax error:', err);
            if (xhr && xhr.responseText) {
              console.log('LYONFE ajax responseText:', xhr.responseText);
            }
            var errorMsg = '';
            try {
              var errData = JSON.parse(xhr.responseText);
              if (errData && errData.error) {
                errorMsg = String(errData.error);
              } else if (errData && errData.mensaje) {
                errorMsg = String(errData.mensaje);
              } else if (errData && errData.message) {
                errorMsg = String(errData.message);
              }
            } catch (e) {
              errorMsg = xhr.responseText ? String(xhr.responseText).substring(0, 500) : err;
            }
            if (errorMsg !== '') {
              $.trim(obj.find("td").eq(12).html('0 - ' + errorMsg));
            }
            if (window.LIONFE_DEBUG === true && xhr && xhr.responseText) {
              Swal.fire({
                title: 'Debug LyonFE (error en envío)',
                html: '<textarea id="lionDebugError" style="width:100%;height:320px;">' + $('<div>').text(xhr.responseText).html() + '</textarea>',
                width: 900,
                confirmButtonText: 'Cerrar'
              });
            }
            $("input,select,button").attr("disabled", false);
            boton.attr("disabled", false);
          } catch (e) {}
        },
        beforeSend: function () {
          boton.attr("disabled", true);
          $.trim(obj.find("td").eq(12).html('Enviando información...'));
        },
        data: postData,
        dataType: "json",
        async: true,
        success: function (data) {
          console.log(data);
          if (window.LIONFE_DEBUG === true) {
            showLyonDebug(_link, postData, data);
          }

          if (data && data.payload) {
            try {
              console.log('LYONFE payload (armado en backend, NO necesariamente enviado):', JSON.stringify(data.payload, null, 2));
            } catch (e) {}
          } else if (window.LIONFE_DEBUG !== true) {
            console.log('LYONFE: para ver encabezado/detalle (payload), activa debug: localStorage.setItem(\'LIONFE_DEBUG\',\'1\') y recarga.');
          }

          if (window.LIONFE_DEBUG === true && data && data.debug === true) {
            try {
              console.log('LIONFE_DEBUG curl:', data.curl);
              console.log('LIONFE_DEBUG payload:', data.payload);
            } catch (e) {}
            Swal.fire({
              title: 'Debug LyonFE (no enviado)',
              html: '<textarea id="lionDebugOut" style="width:100%;height:320px;">' +
                (data.curl ? (data.curl + "\n\n") : '') +
                (data.payload ? JSON.stringify(data.payload, null, 2) : JSON.stringify(data, null, 2)) +
                '</textarea>',
              width: 900,
              confirmButtonText: 'Cerrar'
            });
            $.trim(obj.find("td").eq(12).html('DEBUG - no enviado'));
            $("input,select,button").attr("disabled", false);
            boton.attr("disabled", false);
            return;
          }

          // LyonFE puede responder con campos legacy (codigo/mensaje) o nuevos (code/message)
          codigo = (data && data.codigo != null) ? String(data.codigo) : ((data && data.code != null) ? String(data.code) : '');
          mensaje = '';

          // Respuesta LyonFE suele venir como { message: '...', ... } sin los campos legacy (codigo/mensaje).
          if (codigo === '' || codigo === 'undefined' || codigo === 'null') {
            try {
              if (data && typeof data.message === 'string' && data.message !== '') {
                mensaje = String(data.message);
                // Heurística: si LyonFE reporta "generada con éxito" asumir 200.
                codigo = (/exito|éxito|generad|enviado anteriormente/i.test(mensaje)) ? '200' : '0';
              }
            } catch (e) {}
          }

          // Verificar el estado real devuelto por la DIAN; no confiar solo en el mensaje de LyonFE.
          var dianStatus = lk_dianStatusFromResponse(data);
          if (dianStatus.codigo !== null) {
            codigo = dianStatus.codigo;
            if (dianStatus.mensaje !== '') {
              mensaje = dianStatus.mensaje;
            }
          }

          if (mensaje === '' || mensaje === 'undefined' || mensaje === 'null') {
            if (data && data.mensaje != null) {
              mensaje = String(data.mensaje);
            } else if (data && data.message != null) {
              mensaje = String(data.message);
            }
          }

          switch ($.trim($("#TipoDoc").val())) {
            case 'RV':
              if (data && data.mensaje != null && String(data.mensaje) !== 'undefined') {
                mensaje = String(data.mensaje);
              }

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
              mensaje = (data && data.message) ? String(data.message) : ((data && data.mensaje) ? String(data.mensaje) : '');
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
            case 'NC':
              mensaje = (data && data.message) ? String(data.message) : ((data && data.mensaje) ? String(data.mensaje) : '');
              break;
            case 'DE':
              mensaje = (data && data.message) ? String(data.message) : ((data && data.mensaje) ? String(data.mensaje) : '');
              if (data.reglasValidacionDIAN != null) {
                if (Array.isArray(data.reglasValidacionDIAN.string)) {
                  for (var x = 0; x <= data.reglasValidacionDIAN.string.length - 1; x++) {
                    mensaje += data.reglasValidacionDIAN.string[x];
                  }
                } else {
                  mensaje += data.reglasValidacionDIAN.string;
                }
              }
              if (dianStatus.errorMessages && dianStatus.errorMessages.length > 0) {
                mensaje += ' | ' + dianStatus.errorMessages.join(' | ');
              }
              break;

          }

          // Si LyonFE dice que ya fue enviado anteriormente, refrescar estado real antes de guardar
          if (mensaje && /enviado anteriormente/i.test(mensaje)) {
            console.log('Documento ' + doc + ' ya fue enviado anteriormente. Refrescando estado desde la web...');
            ActualizarStatus(ob);
            return;
          }

          //console.log(mensaje);
          consecutivo = (data && data.consecutivoDocumento != null) ? data.consecutivoDocumento : ((data && data.document_number != null) ? data.document_number : '');
          cufe = (data && data.cufe != null) ? data.cufe : ((data && data.CUFE != null) ? data.CUFE : ((data && data.cuds != null) ? data.cuds : ''));

          // Para DA/NC: LyonFE devuelve el CUDE/CUFE en data.cude o en QRStr (documentkey=...)
          if ((!cufe || cufe === '' || cufe === 'undefined') && (claseFila === 'DA' || claseFila === 'NC')) {
            if (data && data.cude) {
              cufe = String(data.cude);
            } else if (data && data.QRStr) {
              try {
                var mKey = String(data.QRStr).match(/documentkey=([a-f0-9]+)/i);
                if (mKey && mKey[1]) cufe = mKey[1];
              } catch (e) {}
            }
          }
          // Registrar el mismo tipo que tiene la fila (RV, DA, NC, DE)
          tipo = claseFila;
          numero = doc;

          // Si no vino consecutivo, usar el que se envió originalmente
          if ((!consecutivo || String(consecutivo) === 'undefined') && postData && postData.consecutivoDocumento) {
            consecutivo = String(postData.consecutivoDocumento);
          }
          // Si no vino consecutivo, intentar deducirlo desde los nombres de archivo XML/PDF (FES-PREFIXNUMBER)
          if ((!consecutivo || String(consecutivo) === 'undefined') && data && data.urlinvoicexml) {
            try {
              var mCons = String(data.urlinvoicexml).match(/-([A-Z]+)(\d+)\./);
              if (mCons && mCons[1] && mCons[2]) {
                consecutivo = String(mCons[1]) + String(mCons[2]);
              }
            } catch (e) {}
          }

          var zipKey = '';
          try {
            zipKey = data && data.ResponseDian && data.ResponseDian.Envelope && data.ResponseDian.Envelope.Body &&
              data.ResponseDian.Envelope.Body.SendTestSetAsyncResponse &&
              data.ResponseDian.Envelope.Body.SendTestSetAsyncResponse.SendTestSetAsyncResult &&
              data.ResponseDian.Envelope.Body.SendTestSetAsyncResponse.SendTestSetAsyncResult.ZipKey ?
              String(data.ResponseDian.Envelope.Body.SendTestSetAsyncResponse.SendTestSetAsyncResult.ZipKey) : '';
          } catch (e) {}

          var urlXml = (data && data.urlinvoicexml) ? String(data.urlinvoicexml) : '';
          var urlPdf = (data && data.urlinvoicepdf) ? String(data.urlinvoicepdf) : '';
          var qrStr = (data && data.QRStr) ? String(data.QRStr) : '';
          var testSetId = (pruebasFlag === 1) ? ((data && data.testSetId) ? String(data.testSetId) : (window.LYONFE_TESTSETID || '')) : '';
          var responseJson = '';
          try { responseJson = JSON.stringify(data); } catch (e) {}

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
          GuardarResDian(tipo, numero, codigo, mensaje, consecutivo, cufe, zipKey, urlXml, urlPdf, qrStr, testSetId, responseJson);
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
    url: '../models/FacturacionElectronica_Lion_v2.php',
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

function GuardarResDian(tipo, numero, codigo, mensaje, consecutivo, cufe, zipKey, urlXml, urlPdf, qrStr, testSetId, responseJson) {

  var postSave = {
    op: "I",
    tipo: tipo,
    numero: numero,
    codigo: codigo,
    mensaje: mensaje,
    consecutivo: consecutivo,
    cufe: cufe,
    zipKey: (zipKey || ''),
    urlXml: (urlXml || ''),
    urlPdf: (urlPdf || ''),
    qrStr: (qrStr || ''),
    testSetId: (testSetId || ''),
    responseJson: (responseJson || '')
  };

  console.log('LYONFE -> case I post (GuardarResDian):', JSON.stringify(postSave, null, 2));

  $.ajax({
    url: '../models/FacturacionElectronica_Lion_v2.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      op: postSave.op,
      tipo: postSave.tipo,
      numero: postSave.numero,
      codigo: postSave.codigo,
      mensaje: postSave.mensaje,
      consecutivo: postSave.consecutivo,
      cufe: postSave.cufe,
      zipKey: postSave.zipKey,
      urlXml: postSave.urlXml,
      urlPdf: postSave.urlPdf,
      qrStr: postSave.qrStr,
      testSetId: postSave.testSetId,
      responseJson: postSave.responseJson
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
  var obj = $(ob).closest('tr');
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var clase = $.trim(obj.find("td").eq(2).html());
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var Email = $.trim(obj.find("td").eq(9).html());
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());
  var tokenPassword = $.trim($("#tokenPassword").val());
  var number = '';

  // Organización 2000: NCC se consulta ante DIAN con prefijo NC.
  if (prefix === 'NCC' && soc === 2000) {
    prefix = 'NC';
  }

  if (tipo == 1) { //Facturas
    consecutivoDocumento = prefix + ref; //SETT1
    number = ref;
  } else if (tipo == 2) { //Devoluciones
    consecutivoDocumento = prefix + doc; //SETT1
    number = doc;
  } else if (tipo == 4 && clase === 'ND') { //Notas Débito
    consecutivoDocumento = prefix + doc.substring(doc.length - 5);
    console.log('Consecutivo : ' + consecutivoDocumento);
    number = doc.substring(doc.length - 5);
  } else if (tipo == 3) { //Notas Crédito
    consecutivoDocumento = prefix + doc;
    console.log('Consecutivo : ' + consecutivoDocumento);
    number = doc;
  } else if (tipo == 6) { //Documento soporte
    prefix = 'SP';
    number = parseInt(doc.substring(3, 10));
    consecutivoDocumento = 'SP' + number;
  } else { //Otros
    consecutivoDocumento = prefix + doc;
    number = doc;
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
          url: '../../DEMO/EnviarMail_Lyon_v2.php',
          type: "POST",
          encoding: "UTF-8",
          data: ({
            tokenEmpresa: tokenEmpresa,
            tipo: tipo,
            prefix: prefix,
            number: number,
            mail: mail,
            sociedad: soc
          }),
          dataType: "json",
          async: false,
          success: function (data) {
            console.log(data);
            if (window.LIONFE_DEBUG === true) {
              showLyonDebug('../../DEMO/EnviarMail_Lyon_v2.php', {
                tokenEmpresa: tokenEmpresa,
                tipo: tipo,
                prefix: prefix,
                number: number,
                mail: mail,
                sociedad: soc
              }, data);
            }
            if (data && data.success === true) {
              Swal.fire('Excelente', String(data.message || 'Correo enviado correctamente.'), 'success');
            } else {
              Swal.fire('Error', String((data && data.message) ? data.message : 'No fue posible enviar el correo.'), 'error');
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
  var obj = $(ob).closest('tr');

  //alert(obj.html());
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var clase = $.trim(obj.find("td").eq(2).html());
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var Email = $.trim(obj.find("td").eq(9).html());
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());
  var tokenPassword = $.trim($("#tokenPassword").val());

  // Organización 2000: NCC se consulta ante DIAN con prefijo NC.
  if (prefix === 'NCC' && soc === 2000) {
    prefix = 'NC';
  }

  if (tipo == 1) { //Facturas
    consecutivoDocumento = prefix + ref; //SETT1
  } else if (tipo == 2) { //Devoluciones
    consecutivoDocumento = prefix + doc; //SETT1
  } else if (tipo == 3) { //Notas Crédito
    consecutivoDocumento = prefix + doc; //SETT1
  } else if (tipo == 6) { //Documento soporte
    consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); //SETT1
  } else if (tipo == 4 && clase === 'ND') { //Notas Débito
    consecutivoDocumento = prefix + doc.substring(doc.length - 5);
  } else { //Otros
    consecutivoDocumento = prefix + doc;
  }

  $.ajax({
    url: '../../DEMO/Descargas_Lion_v2.php',
    type: "POST",
    encoding: "UTF-8",
    data: ({
      tokenEmpresa: tokenEmpresa,
      tipo: tipo,
      numero: doc,
      sociedad: soc,
      tipoDesc: tipoDesc,
      consecutivoDocumento: consecutivoDocumento
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data);
      if (window.LIONFE_DEBUG === true) {
        showLyonDebug('../../DEMO/Descargas_Lion_v2.php', {
          tokenEmpresa: tokenEmpresa,
          tipo: tipo,
          numero: doc,
          sociedad: soc,
          tipoDesc: tipoDesc,
          consecutivoDocumento: consecutivoDocumento
        }, data);
      }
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
  var obj = $(ob).closest('tr');
  var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
  var clase = $.trim(obj.find("td").eq(2).html());
  var doc = $.trim(obj.find("td").eq(5).html());
  var prefix = $.trim(obj.find("td").eq(6).html());
  var ref = $.trim(obj.find("td").eq(7).html());
  var soc = parseInt($.trim(obj.find("td").eq(0).html()));
  var tokenEmpresa = $.trim($("#tokenEmpresa").val());

  // Determinar el número a consultar según el tipo de documento
  var number = '';
  if (tipo == 1) { // Facturas
    number = ref;
  } else if (tipo == 6) { // Documento soporte
    prefix = 'SP';
    number = parseInt(doc.substring(3, 10));
  } else if (tipo == 4 && clase === 'ND' && soc === 1000) { // Nota débito org 1000
    prefix = 'ND';
    number = doc.substring(doc.length - 5);
  } else { // Devoluciones, Notas, DS org 2000
    number = doc;
  }

  // Organización 2000: NCC se consulta ante DIAN con prefijo NC.
  if (prefix === 'NCC' && soc === 2000) {
    prefix = 'NC';
  }

  // Mostrar estado de carga
  obj.find("td").eq(12).html('<span class="text-info">Consultando DIAN...</span>');

  var refreshPayload = {
    token: tokenEmpresa,
    prefix: prefix,
    number: number,
    sociedad: soc
  };

  console.log('LYONFE_REFRESH payload (enviado a ConsultarEstado_Lyon_v2.php):', JSON.stringify(refreshPayload, null, 2));

  if (window.LIONFE_DEBUG === true) {
    console.log('LIONFE_DEBUG refreshPayload:', JSON.stringify(refreshPayload, null, 2));
  }

  $.ajax({
    url: '../../DEMO/ConsultarEstado_Lyon_v2.php',
    type: "POST",
    encoding: "UTF-8",
    data: refreshPayload,
    dataType: "json",
    async: true,
    success: function (data) {
      if (window.LIONFE_DEBUG === true) {
        showLyonDebug('../../DEMO/ConsultarEstado_Lyon_v2.php', refreshPayload, data);
      }
      console.log('=== RESPUESTA COMPLETA LYONFE LOOKUP ===');
      console.log('Respuesta cruda (lyonfe_response):', data.lyonfe_response);
      console.log('Respuesta procesada:', data);
      console.log('=======================================');

      if (window.LIONFE_DEBUG === true && data) {
        Swal.fire({
          title: 'Debug LyonFE (Refrescar)',
          html: '<textarea id="lionDebugRefresh" style="width:100%;height:320px;">' +
            'PAYLOAD ENVIADO:\n' + JSON.stringify(refreshPayload, null, 2) + '\n\n' +
            'RESPUESTA PROCESADA:\n' + JSON.stringify(data, null, 2) + '\n\n' +
            'RESPUESTA LYONFE RAW:\n' + JSON.stringify(data.lyonfe_response || data, null, 2) +
            '</textarea>',
          width: 900,
          confirmButtonText: 'Cerrar'
        });
      }

      if (data.success === true) {
        var codigo = data.codigo || 0;
        var mensaje = String(data.mensaje || '');
        var cufe = String(data.cufe || '');
        var consecutivo = String(data.consecutivo || '');
        var qrStr = String(data.qrStr || '');
        var urlXml = String(data.urlXml || '');
        var urlPdf = String(data.urlPdf || '');
        var xmlFileName = String(data.xml_file_name || '');
        var statusCode = String(data.status_code || '');

        // Preparar datos para insertar en BD
        var datosInsertar = {
          tipo: tipo === 1 ? 'RV' : (tipo === 2 ? 'DA' : (tipo === 3 ? 'NC' : (tipo === 4 && clase === 'ND' ? 'ND' : 'DE'))),
          numero: doc,
          sociedad: soc,
          codigo: codigo,
          mensaje: mensaje,
          consecutivo: consecutivo,
          cufe: cufe,
          qrStr: qrStr,
          urlXml: urlXml,
          urlPdf: urlPdf,
          xmlFileName: xmlFileName,
          statusCode: statusCode
        };

        console.log('=== DATOS A INSERTAR EN T_FE_RESPUESTAS_DIAN ===');
        console.log(JSON.stringify(datosInsertar, null, 2));
        console.log('================================================');

        // Guardar resultado en base de datos local con datos completos
        // Orden: tipo, numero, codigo, mensaje, consecutivo, cufe, zipKey, urlXml, urlPdf, qrStr, testSetId, responseJson, sociedad
        var responseJson = '';
        try {
          responseJson = data && data.lyonfe_response ? JSON.stringify(data.lyonfe_response).substring(0, 4000) : '';
        } catch (e) {}
        GuardarResDian(datosInsertar.tipo,
                       datosInsertar.numero,
                       datosInsertar.codigo,
                       datosInsertar.mensaje,
                       datosInsertar.consecutivo,
                       datosInsertar.cufe,
                       datosInsertar.xmlFileName,  // zipKey (nombre del XML en DIAN)
                       datosInsertar.urlXml,       // urlXml
                       datosInsertar.urlPdf,       // urlPdf
                       datosInsertar.qrStr,        // qrStr <- CORREGIDO: ahora va en posición 10
                       datosInsertar.statusCode,   // testSetId (usamos statusCode DIAN)
                       responseJson,                // responseJson completo de LyonFE
                       datosInsertar.sociedad);    // sociedad

        // Actualizar visualización en la tabla
        obj.find("td").eq(12).html(codigo + ' - ' + mensaje);

        if (codigo == 200) {
          // Documento exitoso - actualizar botón de procesar
          var btnProcesar = obj.find("td").eq(10).find('button');
          btnProcesar.removeClass("btn-success");
          btnProcesar.addClass("btn-info");
          btnProcesar.text("Exitosa");
          Swal.fire('Estado actualizado', 'Documento procesado exitosamente por DIAN', 'success');
        } else if (codigo == 201) {
          // Documento en proceso
          var btnProcesar = obj.find("td").eq(10).find('button');
          btnProcesar.removeClass("btn-success");
          btnProcesar.addClass("btn-warning");
          btnProcesar.text("Enviado");
          Swal.fire('Estado actualizado', 'Documento en proceso', 'info');
        } else if (codigo == 300) {
          // Documento no registrado aún
          obj.find("td").eq(12).html('0 - No enviado a DIAN');
          Swal.fire('Estado consultado', 'Documento no registrado en DIAN', 'warning');
        } else {
          // Error u otro estado
          Swal.fire('Estado consultado', mensaje || 'Documento no encontrado', 'warning');
        }
      } else {
        // Error en la consulta
        obj.find("td").eq(12).html('Error al consultar');
        Swal.fire('Error', data.message || 'No se pudo consultar el estado', 'error');
      }
      $("input,select,button").attr("disabled", false);
    },
    error: function (xhr, status, error) {
      console.error('Error consultando estado:', error);
      obj.find("td").eq(12).html('Error de conexión');
      Swal.fire('Error', 'Error de conexión al consultar estado', 'error');
    }
  });
}

function EnviarTodo() {
  var filas = $("#tdResult1 tr:gt(0)").toArray();
  var indice = 0;

  function enviarSiguiente() {
    if (indice >= filas.length) {
      return;
    }

    var fila = $(filas[indice]);
    var codigo = fila.find("td").eq(13).html();
    indice++;

    if (codigo != '200' && codigo != '201') {
      fila.find("td").eq(10).find('button').click();
    }

    setTimeout(enviarSiguiente, 4000);
  }

  setTimeout(enviarSiguiente, 4000);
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
    icon: 'bi bi-arrow-clockwise',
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

    var soc = parseInt($.trim(fila.find("td").eq(0).html()));
    var tipo = parseInt($.trim(fila.find("td").eq(1).html()));
    var clase = $.trim(fila.find("td").eq(2).html());
    var doc = $.trim(fila.find("td").eq(5).html());
    var prefix = $.trim(fila.find("td").eq(6).html());
    var ref = $.trim(fila.find("td").eq(7).html());
    var tokenEmpresa = $.trim($("#tokenEmpresa").val());

    // Determinar número a consultar según tipo
    var number = '';
    if (tipo == 1) { // Facturas
      number = ref;
    } else if (tipo == 6) { // Documento soporte
      prefix = 'SP';
      number = parseInt(doc.substring(3, 10));
    } else if (tipo == 4 && clase === 'ND' && soc === 1000) { // Nota débito org 1000
      prefix = 'ND';
      number = doc.substring(doc.length - 5);
    } else { // Devoluciones, Notas, DS org 2000
      number = doc;
    }

    // Organización 2000: NCC se consulta ante DIAN con prefijo NC.
    if (prefix === 'NCC' && soc === 2000) {
      prefix = 'NC';
    }

    fila.find("td").eq(12).html('<span class="text-info">Consultando...</span>');

    var refreshPayload = {
      token: tokenEmpresa,
      prefix: prefix,
      number: number,
      sociedad: soc
    };

    console.log('LYONFE_REFRESH payload (RefrescarTodo, enviado a ConsultarEstado_Lyon_v2.php):', JSON.stringify(refreshPayload, null, 2));

    if (window.LIONFE_DEBUG === true) {
      console.log('LIONFE_DEBUG refreshPayload:', JSON.stringify(refreshPayload, null, 2));
    }

    $.ajax({
      url: '../../DEMO/ConsultarEstado_Lyon_v2.php',
      type: "POST",
      encoding: "UTF-8",
      data: refreshPayload,
      dataType: "json",
      async: true,
      success: function (data) {
        if (window.LIONFE_DEBUG === true) {
          showLyonDebug('../../DEMO/ConsultarEstado_Lyon_v2.php', refreshPayload, data);
        }
        console.log('=== RESPUESTA LYONFE LOOKUP (RefrescarTodo) ===');
        console.log('Prefix:', prefix, 'Number:', number);
        console.log('Respuesta cruda:', data.lyonfe_response);
        console.log('Respuesta procesada:', data);
        console.log('===============================================');

        if (data.success === true) {
          var codigo = data.codigo || 0;
          var mensaje = String(data.mensaje || '');
          var cufe = String(data.cufe || '');
          var consecutivo = String(data.consecutivo || '');
          var qrStr = String(data.qrStr || '');
          var urlXml = String(data.urlXml || '');
          var urlPdf = String(data.urlPdf || '');
          var xmlFileName = String(data.xml_file_name || '');
          var statusCode = String(data.status_code || '');

          // Preparar datos para insertar en BD
          var datosInsertar = {
            tipo: tipo === 1 ? 'RV' : (tipo === 2 ? 'DA' : (tipo === 3 ? 'NC' : (tipo === 4 && clase === 'ND' ? 'ND' : 'DE'))),
            numero: doc,
            sociedad: soc,
            codigo: codigo,
            mensaje: mensaje,
            consecutivo: consecutivo,
            cufe: cufe,
            qrStr: qrStr,
            urlXml: urlXml,
            urlPdf: urlPdf,
            xmlFileName: xmlFileName,
            statusCode: statusCode
          };

          console.log('=== DATOS A INSERTAR (RefrescarTodo) ===');
          console.log('Fila:', indice, 'de', total);
          console.log(JSON.stringify(datosInsertar, null, 2));
          console.log('=========================================');

          // Guardar en BD local con datos completos
          // Orden: tipo, numero, codigo, mensaje, consecutivo, cufe, zipKey, urlXml, urlPdf, qrStr, testSetId, responseJson, sociedad
          var responseJson = '';
          try {
            responseJson = data && data.lyonfe_response ? JSON.stringify(data.lyonfe_response).substring(0, 4000) : '';
          } catch (e) {}
          GuardarResDian(datosInsertar.tipo,
                          datosInsertar.numero,
                          datosInsertar.codigo,
                          datosInsertar.mensaje,
                          datosInsertar.consecutivo,
                          datosInsertar.cufe,
                          datosInsertar.xmlFileName,  // zipKey
                          datosInsertar.urlXml,       // urlXml
                          datosInsertar.urlPdf,       // urlPdf
                          datosInsertar.qrStr,        // qrStr <- CORREGIDO
                          datosInsertar.statusCode,   // testSetId
                          responseJson,                // responseJson completo de LyonFE
                          datosInsertar.sociedad);    // sociedad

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
        } else {
          fila.find("td").eq(12).html('Error al consultar');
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
        fila.find("td").eq(12).html('Error de conexión');
        $("#notifyRefrescar").find('[data-notify="message"]').html('Refrescando estados: ' + procesados + ' de ' + total);
        procesarSiguiente();
      }
    });
  }

  procesarSiguiente();
}

function FoliosRestantes_() {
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
