var ArrCli = new Array();
var Causales = '';
var oficinas = OficinasVentas('');

$(function () {
  Limpiar();
  $("#Oficinas").html(oficinas);
  LoadArrayCli();
  LoadCausales();
  carga_anios('MultiAnio');
  carga_mes('MultiMes');

  $("#btnGestion").click(function () {
    ConsultarAvisos();
  });

  $("#TableResult tr:gt(0) > td > select").change(function () {
    tr = $(this).parent().removeClass("alert-danger")
  })

  $("#MultiMes,#MultiAnio").change(function () {
    ConsultarAvisos();

  });

  $('#txt_cliente').autocomplete({
    source: function (request, response) { //alert();
      Arr_cli = ArrCli;
      valor = $.trim($("#txt_cliente").val());
      //
      if (validarSiNumero(valor) == 1) {
        Arr_cli = FiltrarCli(valor, Arr_cli, 1);
      } else {
        div_cadena = valor;
        div_cadena = div_cadena.split(" ");
        //
        for (var x = 0; x < div_cadena.length; x++) {
          expr = $.trim(div_cadena[x]);
          Arr_cli = FiltrarCli(expr, Arr_cli, 2);
        } //for 
      }
      response(Arr_cli.slice(0, 10));
    },
    maxResults: 10,
    minLength: 3,
    search: function () {},
    open: function (event, ui) {},
    select: function (event, ui) {
      $("#txt_nit").val(ui.item.nit);
      $("#txt_dir").val(ui.item.direccion);
      $("#txt_tel").val(ui.item.telefonos);
      $("#txt_mail").val(ui.item.email);
      $("#txt_codigoSap").val(ui.item.codigo_sap);
      $("#txt_factura").attr('readonly', false);
      $("#txt_pqrs").attr('readonly', false);
      ConsultarPQRS(ui.item.codigo_sap);

    }
  });
});

function LoadArrayCli() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/RecibosCaja.php",
    dataType: "json",
    async: false,
    beforeSend: function () {
      LoadImg('CARGANDO CLIENTE...');
    },
    data: {
      op: "B_CLIENTE_RC",
      org: $("#Organizacion").val(),
      sw: 'a'
    },
    success: function (data) {


      if (data.length > 0) {

        for (var i = 0; i < data.length; i++) {
          d = data[i];
          det = {
            'value': d.nombres + '|' + d.razon_comercial,
            'nombres': d.nombres,
            'razon_comercial': d.razon_comercial,
            'codigo_sap': $.trim(d.codigo_sap),
            'nit': $.trim(d.nit),
            'email': d.email,
            'telefonos': d.telefonos,
            'cupo_credito': d.cupo_credito,
            'direccion': d.direccion,
            'ciudad': d.ciudad,
            'bodega': d.bodega,
            'bodega_desc': d.bodega_desc,
            'lista': d.lista,
            'condicion_pago': d.condicion_pago,
            'vendedor': d.vendedor,
            'televendedor': d.televendedor,
            'institucional': d.institucional,
            'controlados': d.controlados,
            'dias_pago': d.dias_pago,
            'descuento_financiero': d.descuento_financiero
          } //det
          ArrCli.push(det);
        } //for   for(var i=0;i<data.length;i++){

      } //				

    }
  }).done(function () {
    UnloadImg();
  }).fail(function (data) {
    console.log(data);
    UnlockScreen('TERCEROS');
  });
}

function ConsultarPQRS(codigo) {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/AvisoDevolucion.php",
    dataType: "json",
    async: false,
    beforeSend: function () {},
    data: {
      op: "S_PQRS_CLIENTE",
      codigo: codigo
    },
    success: function (data) {
      var pq = '<option value="0">Seleccione una PQRS</option>';
      if (data.length > 0) {
        for (var i = 0; i < data.length; i++) {
          pq += '<option value="' + data[i].ID + '">' + data[i].N_FACTURA + ' - ' + data[i].ASUNTO + '</option>';
        } //for	
      }
      $("#txt_pqrs").html(pq);
      $("#txt_pqrs").select2();
    }
  });
}

function ConsultarFactura() {
  var codigo = $("#txt_codigoSap").val();
  var factura = $("#txt_factura").val();
  var pqrs = $("#txt_pqrs").val();
  var oficina = $("#Oficinas").val();

  if (codigo != '') {

    if (factura != '') {
      $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/AvisoDevolucion.php",
        dataType: "json",
        async: false,
        beforeSend: function () {
          //LoadImg('CONSULTANDO INFORMACION...');  
        },
        data: {
          op: "CONSULTA_FACTURA",
          org: $("#Organizacion").val(),
          codigo: codigo,
          factura: factura,
          oficina: oficina
        },
        success: function (data) {
          console.log(data);
          if (data.length > 0) {
            var tabla = '<table class="table" align="center" id="TableResult" width="100%">'
              + '<thead>'
              + '<tr>'
              + '<th>CODIGO</th>'
              + '<th>DESCRIPCION</th>'
              + '<th>LOTE</th>'
              + '<th>VCTO</th>'
              + '<th>CANT</th>'
              + '<th>P.UNIT.</th>'
              + '<th>DCTO</th>'
              + '<th>IVA</th>'
              + '<th>P.NETO</th>'
              + '<th>TOTAL</th>'
              + '<th>CANT</th>'
              + '<th>MOTIVO</th>'
              + '<th>%PENA</th>'
              + '<th>TOT+PENA</th>'
              + '</tr>'
              + '</thead>'
              + '<body>';
            for (var i = 0; i <= data.length - 1; i++) {
              var spandev = '';
              var cant = 0;
              if (parseInt(data[i].CANT_DV) > 0) {
                spandev = '<span class="glyphicon glyphicon-share-alt"></span>';
              } else {
                spandev = '';
              }

              cant = parseInt(data[i].CANTIDAD) - parseInt(data[i].CANT_DV);

              tabla += '<tr>'
                + '<td>' + data[i].CODIGO_MATERIAL + '</td>'
                + '<td>' + spandev + ' ' + data[i].DESCRIPCION + '</td>'
                + '<td>' + data[i].LOTE + '</td>'
                + '<td>' + data[i].VENCIMIENTO + '</td>'
                + '<td>' + cant + '</td>'
                + '<td>' + formatNum(data[i].VALOR_UNITARIO, '$') + '</td>'
                + '<td>' + data[i].DESCUENTO + '</td>'
                + '<td>' + data[i].IVA + '</td>'
                + '<td>' + formatNum(data[i].P_NETO, '$') + '</td>'
                + '<td>' + formatNum(data[i].P_TOTAL, '$') + '</td>'
                + '<td width="7%"><input type="number" class="form-control" onBlur="AddMaterial(this)"></td>'
                + '<td width="13%"><select class="form-control" onChange="CambioCausal(this,1)">' + Causales + '</select></td>'
                + '<td width="4%"><input type="text" value="0" class="form-control" readonly></td>'
                + '<td width="7%"><input type="text" value="$0" class="form-control" readonly></td>'
                + '</tr>';
            }
            tabla += '</tbody>'
              + '</table>';
            $("#DetalleModalFactura").html(tabla);
            theTable = $("#TableResult");
            $("#filtro").keyup(function () {
              $.uiTableFilter(theTable, this.value);
            });
            $("#liFactura").removeClass("disabled disabledTab");
            $("#btnFactura").attr("data-toggle", "tab");
            activaTab('dvFactura');
          } else {
            swal('Error', 'No existe esta factura asociada a este cliente.', 'error');
          }
        }
      }).fail(function (data) {
        console.error(data);
      });
    } else {
      swal('Error', 'Debe digitar una factura!', 'error');
    }
  } else {
    swal('Error', 'Debe seleccionar un cliente!', 'error');
  }

}


/*************************************************************************************************/
/*CAMBIO DE CAUSAL TABLA PRINCIPAL*/
/*************************************************************************************************/
function CambioCausal(ob, tipo) {
  var valor = $(ob).val();
  var obj = $(ob).parent().parent();
  if (valor == 5) { //C - Próximo vencimiento de cliente
    obj.find('td').eq(12).find('input').val(30);
  } else {
    obj.find('td').eq(12).find('input').val(0);
  }
  if (tipo == 1) {
    CalcularTotales();
  } else {
    CalcularTotalesGestion();
  }

  //remuevo la clase alert-danger
  $(ob).parent().parent().find("td").removeClass("bg-warning")
}
/*************************************************************************************************/
/*ACTUALIZACION DE TOTALES CUANDO SE HACE LA GESTION DEL AVISO DE DFVOLUCION*/
/*************************************************************************************************/
function CalcularTotalesGestion() {
  var subtotal = 0;
  var vlriva = 0;
  var vlrtotal = 0;
  $("#TableResultGestion tr:gt(0)").each(function (index, element) {
    var vunitario = unformatNum($.trim($(this).find('td').eq(5).html()));
    var cantdev = $(this).find('td').eq(10).find('input').val();
    var iva = $.trim($(this).find('td').eq(7).html());
    var neto = unformatNum($.trim($(this).find('td').eq(8).html()));
    var pena = $(this).find('td').eq(12).find('input').val();
    if (pena > 0) {
      pena = (neto * (pena / 100));
    }
    var vtotal = Math.round(parseFloat(neto) - parseFloat(pena)) * parseInt(cantdev);
    if (isNaN(vtotal) || vtotal == '') {
      vtotal = 0;
    }
    //	console.log(vunitario+' - '+cantdev);
    if (cantdev != '' && cantdev > 0) {
      subtotal += parseInt(cantdev) * parseFloat(vunitario);
      vlriva += Math.round((parseFloat(vunitario) * (parseInt(iva) / 100)) * parseInt(cantdev));
      vlrtotal += vtotal;
    }
    $(this).find('td').eq(13).find('input').val(formatNum(vtotal, '$'))
  });
}
/*************************************************************************************************/
/*ACTUALIZACION DE DATOS CUANDO SE HACE UN CAMBIO EN LOS DATOS DEL AVISO CREADO*/
/*************************************************************************************************/
function AddMaterialGestion(ob) {
  var obj = $(ob).parent().parent();
  var cantdev = parseInt($(ob).val());
  var cantfac = parseInt($.trim(obj.find('td').eq(4).html()));
  if (cantdev != '' && cantdev > 0) {
    if (cantdev <= cantfac) {
      obj.attr('style', 'background-color:#ebccd1');
    } else {
      swal('Error', 'La cantidad devuelta no puede ser mayor a la cantidad facturada', 'error');
      obj.attr('style', 'background-color:#fafafa');
      $(ob).val('');
    }
  } else {
    obj.attr('style', 'background-color:#fafafa');
  }
  CalcularTotalesGestion();

}
/*************************************************************************************************/
/*ELIMINAR POSICION DE AVISO CREADO*/
/*************************************************************************************************/
function EliminarFilaGestion(id, ob) {
  $(ob).parent().parent().hide();

  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/AvisoDevolucion.php",
    dataType: "json",
    async: false,
    beforeSend: function () {
      //LoadImg('CONSULTANDO INFORMACION...');  
    },
    data: {
      op: "S_AVISO_DEV_DET_D",
      id: id
    },
    success: function (data) {
      if (data == 1) {
        $("#ModalDetalleAviso").modal('hide');
        ConsultarAvisos();
      }
    }
  });

}
/*************************************************************************************************/
/*ACTUALIZACION DE DATOS CUANDO SE AGREGA UN MATERIAL AL AVISO*/
/*************************************************************************************************/
function AddMaterial(ob) {
  var obj = $(ob).parent().parent();
  var cantdev = parseInt($(ob).val());
  var cantfac = parseInt($.trim(obj.find('td').eq(4).html()));
  if (cantdev != '' && cantdev > 0) {
    if (cantdev <= cantfac) {
      obj.attr('style', 'background-color:#ebccd1');
    } else {
      swal('Error', 'La cantidad devuelta no puede ser mayor a la cantidad facturada', 'error');
      obj.attr('style', 'background-color:#fafafa');
      $(ob).val('');
    }
  } else {
    obj.attr('style', 'background-color:#fafafa');
  }
  CalcularTotales();
}
/*************************************************************************************************/
/*ACTUALIZACION DE TOTALES CUANDO SE ESTA CREANDO POR PRIMERA VEZ EL AVISO*/
/*************************************************************************************************/
function CalcularTotales() {
  var subtotal = 0;
  var vlriva = 0;
  var vlrtotal = 0;
  $("#TableResult tr:gt(0)").each(function (index, element) {
    var vunitario = unformatNum($.trim($(this).find('td').eq(5).html()));
    var cantdev = $(this).find('td').eq(10).find('input').val();
    var iva = $.trim($(this).find('td').eq(7).html());
    var neto = unformatNum($.trim($(this).find('td').eq(8).html()));
    var pena = $(this).find('td').eq(12).find('input').val();

    if (pena > 0) {
      pena = (neto * (pena / 100));
    }
    var vtotal = Math.round(parseFloat(neto) - parseFloat(pena)) * parseInt(cantdev);
    if (isNaN(vtotal) || vtotal == '') {
      vtotal = 0;
    }
    //	console.log(vunitario+' - '+cantdev);
    if (cantdev != '' && cantdev > 0) {
      subtotal += parseInt(cantdev) * parseFloat(vunitario);
      vlriva += Math.round((parseFloat(vunitario) * (parseInt(iva) / 100)) * parseInt(cantdev));
      vlrtotal += vtotal;
    }
    $(this).find('td').eq(13).find('input').val(formatNum(vtotal, '$'))
    $("#TxtSubtotal").val(formatNum(subtotal, '$'));
    $("#TxtIva").val(formatNum(vlriva, '$'));
    $("#TxtTotal").val(formatNum(vlrtotal, '$'));
  });
}

function Limpiar() {
  $("#txt_nit").val('');
  $("#txt_dir").val('');
  $("#txt_tel").val('');
  $("#txt_mail").val('');
  $("#txt_codigoSap").val('');
  $("#txt_factura").val('');
  $("#txt_factura").attr('readonly', true);
  $('#txt_cliente').val('');
  $('#txt_cliente').focus();
  $("#DetalleModalFactura").html('');
  $("#TxtSubtotal").val('');
  $("#TxtIva").val('');
  $("#TxtTotal").val('');
  $("#NotasAviso").val('');
  $("#liFactura").addClass("disabled disabledTab");
  $("#btnFactura").attr("data-toggle", "");
  $("#txt_pqrs").val('');
  $("#txt_pqrs").attr('readonly', true);
}

function ShowMessageRechazo(ob) {

  fila = $(ob).parent().parent();

  estado = $.trim(fila.find("td").eq(12).html());

  if (estado == 2) {
    motivo = $.trim(fila.find("td").eq(18).html());
    swal("Motivo de rechazo", motivo, "warning");
  }
}


function ConsultarAvisos() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/AvisoDevolucion.php",
    dataType: "json",
    async: false,
    beforeSend: function () {
      //LoadImg('CONSULTANDO INFORMACION...');  
    },
    data: {
      op: "S_AVISO_DEV",
      rol: $("#RolId").val(),
      usr: $("#UsrLogin").val(),
      ano: $("#MultiAnio").val(),
      mes: $("#MultiMes").val()
    },
    success: function (data) {
      console.log(data);
      if (data.length > 0) {
        var tabla = '<table class="table" align="center" id="TableResult2" width="100%">'
          + '<thead>'
          + '<tr>'
          + '<th>ID</th>'
          + '<th>FECHA</th>'
          + '<th>CODIGO</th>'
          + '<th>NOMBRES</th>'
          + '<th>RAZON</th>'
          + '<th>FACTURA</th>'
          + '<th>SUBTOTAL</th>'
          + '<th>IVA</th>'
          + '<th>TOTAL</th>'
          + '<th>ESTADO</th>'
          + '<th>VENDEDOR</th>'
          + '<th>PQRS</th>'
          + '<th>PDF</th>'
          + '</tr>'
          + '</thead>'
          + '<body>';
        for (var i = 0; i <= data.length - 1; i++) {
          var estado = '';
          var color = '';
          if (data[i].ESTADO == 0) { //SOLICITADO 0
            estado = '<span class="glyphicon glyphicon-hand-right" aria-hidden="true"></span>';
            color = 'warning';
          } else if (data[i].ESTADO == 1) { //AUTORIZADO 1
            estado = '<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>';
            color = 'success';
          } else { //RECHAZADO 2
            estado = '<span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>';
            color = 'danger';
          }
          tabla += '<tr ondblclick="ConsultarAvisosDetalle(' + data[i].ID + ',this)">'
            + '<td>' + data[i].ID + '</td>'
            + '<td>' + data[i].FECHA + '</td>'
            + '<td>' + data[i].CODIGO_SAP + '</td>'
            + '<td>' + data[i].NOMBRES + '</td>'
            + '<td>' + data[i].RAZON_COMERCIAL + '</td>'
            + '<td>' + data[i].FACTURA + '</td>'
            + '<td>' + formatNum(data[i].VALOR_SUBTOTAL, '$') + '</td>'
            + '<td>' + formatNum(data[i].VALOR_IVA, '$') + '</td>'
            + '<td>' + formatNum(data[i].VALOR_TOTAL, '$') + '</td>'
            + '<td style="display:none;">' + data[i].USUARIO + '</td>'
            + '<td style="display:none;">' + data[i].NOTAS + '</td>'
            + '<td align="center">'
            + '<button class="btn btn-' + color + ' btn-xs" type="button"  onclick="ShowMessageRechazo(this)">' + estado + '</button>'
            + '</td>'
            + '<td style="display:none;">' + data[i].ESTADO + '</td>'
            + /*12*/ '<td style="display:none;">' + data[i].AUTORIZA + '</td>'
            + '<td style="display:none;">' + data[i].FECHA_AUTORIZA + '</td>'
            + '<td>' + data[i].VENDEDOR + '</td>'
            + '<td>' + data[i].ID_PQRS + '</td>'
            + '<td align="center">'
            + '<button type="button" class="btn btn-danger btn-sm" onClick="VisualizarAviso(\'' + data[i].ID + '\');">'
            + '<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>'
            + '</button>'
            + '</td>'
            + '<td style="display:none;">' + data[i].MOTIVO_RECHAZO + '</td>'
            + /*18*/ '</tr>';
        }
        tabla += '</tbody>'
          + '</table>';
        $("#dvResultAvisos").html(tabla);
        theTable = $("#TableResult2");
        $("#filtro2").keyup(function () {
          $.uiTableFilter(theTable, this.value);
        });
      } else {
        $("#dvResultAvisos").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS' + '</div>');
      }

    }
  }).fail(function (data) {
    console.error(data);
  });
}

function VisualizarAviso(num) {
  if (num != 0) {
    $("#ContenidoPDF").html('<embed src="../resources/tcpdf/AvisoDevolucion.php?num=' + num + '&tipo=V" frameborder="0" width="100%" height="400px">');
    $("#ModalPDF").modal("show");
  } else {
    Swal.fire('error', 'El pedido seleccionado no posee factura', 'error');
  }
}

function ConsultarAvisosDetalle(id, obj) {
  var fh_solicita = $(obj).find('td').eq(1).html();
  var solicita = $(obj).find('td').eq(9).html();
  var nota = $(obj).find('td').eq(10).html();
  var estado = $(obj).find('td').eq(12).html();
  var autoriza = $(obj).find('td').eq(13).html();
  var fh_autoriza = $(obj).find('td').eq(14).html();
  var id = $(obj).find('td').eq(0).html();
  var ReadOnly = '';
  $("#TxtSolicitaModal").html(solicita);
  $("#TxtSolicitaFechaModal").html(fh_solicita);
  if (estado == 1) {
    $("#btnAutorizarAviso").hide();
    $("#btnRechaAviso").hide();
    $("#TxtAutorizaFechaModal").html(fh_autoriza);
    $("#TxtAutorizaModal").html(autoriza);
    $("#TxtRechazaFechaModal").html('-');
    $("#TxtRechazaModal").html('-');
    ReadOnly = 'readonly disabled';
  } else if (estado == 2) {
    $("#btnAutorizarAviso").hide();
    $("#btnRechaAviso").hide();
    $("#TxtRechazaFechaModal").html(fh_autoriza);
    $("#TxtRechazaModal").html(autoriza);
    $("#TxtAutorizaFechaModal").html('-');
    $("#TxtAutorizaModal").html('-');
    ReadOnly = 'readonly disabled';
  } else {
    $("#btnAutorizarAviso").show();
    $("#btnRechaAviso").show();
    $("#TxtFechaModal").val('');
    $("#TxtAutorizaModal").val('');
  }
  $("#NotasAvisoDetalle").val(nota);
  $("#TxtIdModal").val(id);
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/AvisoDevolucion.php",
    dataType: "json",
    async: false,
    beforeSend: function () {
      //LoadImg('CONSULTANDO INFORMACION...');  
    },
    data: {
      op: "S_AVISO_DEV_DET",
      id: id
    },
    success: function (data) {
      console.log(data);
      if (data.length > 0) {
        var tabla = '<table class="table" align="center" id="TableResultGestion" width="100%">'
          + '<thead>'
          + '<tr>'
          + '<th>CODIGO</th>'
          + '<th>DESCRIPCION</th>'
          + '<th>LOTE</th>'
          + '<th>VCTO</th>'
          + '<th>CANT</th>'
          + '<th>UNIT</th>'
          + '<th>DCTO</th>'
          + '<th>IVA</th>'
          + '<th>NETO</th>'
          + '<th>TOTAL</th>'
          + '<th>REAL</th>'
          + '<th>MOTIVO</th>'
          + '<th>PENA</th>'
          + '<th>TOT+PENA</th>'
          + '<th>ELIMINAR</th>'
          + '</tr>'
          + '</thead>'
          + '<body>';
        for (var i = 0; i <= data.length - 1; i++) {
          var selected = '<select class="form-control input-sm" onChange="CambioCausal(this,2)" ' + ReadOnly + '>'
            + '<option value="' + data[i].IDMOTIVO + '">' + data[i].MOTIVO + ' seleccionado</option>' + Causales
            + '</select>';

          tabla += '<tr>'
            + '<td>' + data[i].CODIGO_MATERIAL + '</td>'
            + '<td>' + data[i].DESCRIPCION + '</td>'
            + '<td>' + data[i].LOTE + '</td>'
            + '<td>' + data[i].VENCIMIENTO + '</td>'
            + '<td>' + data[i].CANTIDAD + '</td>'
            + '<td>' + formatNum(data[i].VALOR_UNITARIO, '$') + '</td>'
            + '<td>' + data[i].DESCUENTO + '</td>'
            + '<td>' + data[i].IVA + '</td>'
            + '<td>' + formatNum(data[i].VALOR_NETO, '$') + '</td>'
            + '<td>' + formatNum(data[i].VALOR_TOTAL, '$') + '</td>'
            + '<td width="7%"><input type="text" value="' + data[i].CANTIDAD_REAL + '" onblur="AddMaterialGestion(this)" class="form-control input-sm" ' + ReadOnly + '></td>'
            + '<td>' + selected + '</td>'
            + '<td width="7%"><input type="text" class="form-control input-sm" value="' + data[i].PENA + '" readonly></td>'
            + '<td width="7%"><input type="text" class="form-control input-sm" value="' + formatNum(data[i].VPENA, '$') + '" readonly></td>'
            + '<td align="center">'
            + '<button type="button" ' + ReadOnly + ' class="btn btn-danger btn-xs" aria-label="Left Align" onclick="EliminarFilaGestion(\'' + data[i].ID_DET + '\',this)">'
            + '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'
            + '</button>'
            + '</td>'
            + '<td style="display:none">' + data[i].ID_DET + '</td>'
            + '</tr>';
        }
        tabla += '</tbody>'
          + '</table>';
        $("#DetalleModalAviso").html(tabla);
      } else {
        $("#DetalleModalAviso").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS' + '</div>');
      }

    }
  }).always(function (data) {
    console.log(data);
  });
  $("#ModalDetalleAviso").modal('show');

}


const validarAvisoDevolucion = () => {
  sw = true;
  $("#TableResult tr:gt(0)").each(function (index, element) {
    let motivo = $(this).find('td').eq(11).find('select').val();
    let cant = $(this).find('td').eq(4).html();
    let cant_input = parseInt($(this).find('td').eq(10).find('input').val());

    if (motivo == '0' && cant > 0 && cant_input > 0) {
      $(this).find('td').addClass("bg-warning");
      swal("Error", "Debe indicar el motivo de de devolucin de cada material. Fila " + (index + 1) + " codigo " + $(this).find("td").eq(0).html() + " " + $(this).find("td").eq(1).html(), "error");

      sw = false
      return false;

    }
  });
  return sw;
}

function Confirmar() {
  var cont = 0;
  var datos = '';

  valido = validarAvisoDevolucion();
  //console.log({valido});
  if (!valido) return;


  $("#TableResult tr:gt(0)").each(function (index, element) {
    var codigo = $.trim($(this).find('td').eq(0).html());
    var lote = $.trim($(this).find('td').eq(2).html());
    var vcto = $.trim($(this).find('td').eq(3).html());
    var vunitario = unformatNum($.trim($(this).find('td').eq(5).html()));
    var cantdev = $(this).find('td').eq(10).find('input').val();
    var dcto = $.trim($(this).find('td').eq(6).html());
    var iva = $.trim($(this).find('td').eq(7).html());
    var neto = unformatNum($.trim($(this).find('td').eq(8).html()));
    var motivo = $(this).find('td').eq(11).find('select').val();
    var pena = $(this).find('td').eq(12).find('input').val();
    var tpena = unformatNum($(this).find('td').eq(13).find('input').val());
    if (cantdev != '' && cantdev > 0) {
      datos += codigo + '|' + cantdev + '|' + lote + '|' + vcto + '|' + vunitario + '|' + dcto + '|' + iva + '|' + neto + '|' + motivo + '|' + pena + '|' + tpena + '$#';
      cont++;
    }
  });
  var codigo = $.trim($("#txt_codigoSap").val());
  var notas = $.trim($("#NotasAviso").val());
  var factura = $.trim($("#txt_factura").val());
  var pqrs = $.trim($("#txt_pqrs").val());
  if (cont > 0) {
    if (factura != '' && factura != '0') {
      if (codigo != '' && codigo != '0') {
        swal({
          title: "Esta seguro de crear este aviso de devolución?",
          text: "Despues de aceptar no podra reversar la operacion!",
          type: "warning",
          confirmButtonColor: "#82ED81",
          cancelButtonColor: "#FFA3A4",
          confirmButtonText: "Enviar!",
          cancelButtonText: "No Enviar",
          showLoaderOnConfirm: true,
          showCancelButton: true,
        }).then((result) => {
          if (result.value) {
            $.ajax({
              type: "POST",
              encoding: "UTF-8",
              url: "../models/AvisoDevolucion.php",
              dataType: "html",
              async: false,
              beforeSend: function () {
                //LoadImg('CONSULTANDO INFORMACION...');  
              },
              data: {
                op: "I_AVISO_DEV",
                codigo: codigo,
                notas: notas,
                factura: factura,
                detalle: datos,
                org: $("#Organizacion").val(),
                pqrs: pqrs,

              },
              success: function (data) {
                if (data > 0) {
                  swal('Excelente', 'Aviso con ticket N°' + data + ' creado satisfactoriamente.', 'success');
                  Limpiar();
                  activaTab('dvClientes');
                  EnviarMail(data, 'C');
                } else {
                  swal('Error', data, 'error');
                }
              }
            });

          } else {
            swal("Cancelado", "La operacion de guardado ha sido cancelada!", "error");
          }
        });
      } else {
        swal('Oops', 'Debe seleccionar un cliente', 'error');
      }
    } else {
      swal('Oops', 'Debe seleccionar una factura', 'error');
    }
  } else {
    swal('Oops', 'Debe seleccionar un material', 'error');
  }
  //alert(cont)
  //alert(datos);
}

function EnviarMail(num, tipo) {
  //C : Creacion de aviso
  //A : Autorizado
  //R : Rechazado
  var estado = '';
  switch (tipo) {
    case 'C':
      {
        estado = 'SOLICITADA';
      }
      break;
    case 'A':
      {
        estado = 'AUTORIZADA';
      }
      break;
    case 'R':
      {
        estado = 'RECHAZADA';
      }
      break;
  }
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/AvisoDevolucion.php",
    global: false,
    error: function (OBJ, ERROR, JQERROR) {},
    data: ({
      num: num,
      tipo: tipo,
      op: "S_AVISO_EMAIL",
      estado: estado
    }),
    dataType: "html",
    async: true,
    success: function (data) {
      //alert(data);
    }
  }).done(function (data) {
    console.log(data);
  });
}

function ActualizarAviso() {
  var idAvi = $("#TxtIdModal").val();
  $("#TableResultGestion tr:gt(0)").each(function (index, element) {
    var codigo = $.trim($(this).find('td').eq(0).html());
    var lote = $.trim($(this).find('td').eq(2).html());
    var vcto = $.trim($(this).find('td').eq(3).html());
    var cantAnt = $.trim($(this).find('td').eq(4).html());
    var vunitario = unformatNum($.trim($(this).find('td').eq(5).html()));
    var cantdev = $(this).find('td').eq(10).find('input').val();
    var dcto = $.trim($(this).find('td').eq(6).html());
    var iva = $.trim($(this).find('td').eq(7).html());
    var neto = unformatNum($.trim($(this).find('td').eq(8).html()));
    var motivo = $(this).find('td').eq(11).find('select').val();
    var pena = $(this).find('td').eq(12).find('input').val();
    var tpena = unformatNum($(this).find('td').eq(13).find('input').val());
    var iddet = $(this).find('td').eq(15).html();
    var datos = '';
    if (cantdev != '' && cantdev > 0) {
      // datos +=  codigo+'|'+cantdev+'|'+lote+'|'+vcto+'|'+vunitario+'|'+dcto+'|'+iva+'|'+neto+'|'+motivo+'|'+pena+'|'+tpena+'$#';
      //console.log(datos);
      $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/AvisoDevolucion.php",
        global: false,
        error: function (OBJ, ERROR, JQERROR) {},
        data: ({
          op: "U_AVISO_DEV_DET",
          motivo: motivo,
          cantdev: cantdev,
          tpena: tpena,
          idAvi: idAvi,
          iddet: iddet
        }),
        dataType: "html",
        async: true,
        success: function (data) {
          //alert(data);
        }
      }).done(function (data) {
        console.log(data);
      });
    }
  });
}


function UpdateAviso(estado) {
  var idRol = $("#RolId").val();
  var idAvi = $("#TxtIdModal").val();
  ActualizarAviso();
  let motivo_rechazo = '';

  if (idRol == 1 || idRol == 23 || idRol == 24) {

    if (estado == 'R') {
      motivo_rechazo = prompt('Digite el motivo de rechazo de la solicitud');

      if (motivo_rechazo == null || motivo_rechazo == '') {
        swal("Mensaje de validación", "Debe digitar el motivo de rechazo", "error");
        return;
      }
    }


    $.ajax({
      type: "POST",
      url: "../models/AvisoDevolucion.php",
      dataType: "html",
      async: false,
      beforeSend: function () {
        //LoadImg('CONSULTANDO INFORMACION...');  
      },
      data: {
        op: "U_AVISO_ESTADO",
        id: idAvi,
        estado: estado,
        motivo_rechazo
      },
      success: function (data) {
        if (data > 0) {
          if (estado == 'A') {
            swal('Excelente', 'Aviso autorizado satisfactoriamente.', 'success');
          } else {
            swal('Excelente', 'Aviso rechazada satisfactoriamente.', 'success');
          }
          EnviarMail(idAvi, estado)
        } else {
          swal('Error', data, 'error');
        }
        $("#ModalDetalleAviso").modal('hide');
        ConsultarAvisos();
      }
    });
  } else {
    swal('Opps', 'Sin permiso para esta operación.', 'error');
  }

}

function LoadCausales() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/AvisoDevolucion.php",
    dataType: "json",
    async: false,
    beforeSend: function () {
      //LoadImg('CONSULTANDO INFORMACION...');  
    },
    data: {
      op: "S_CAUSALES_DEV"
    },
    success: function (data) {
      Causales = '<option value="0">Seleccionar</option>';
      for (var i = 0; i <= data.length - 1; i++) {
        Causales += '<option value="' + data[i].ID + '">' + data[i].ID + ' - ' + data[i].CAUSAL + '</option>';
      }
    }
  });
}


//FUNCIONES DE CONFIGURACION

function FiltrarCli(expr, ArrayCli, op) {
  expresion = new RegExp(expr, "i"); //
  switch (parseInt(op)) {
    //por codigo
    case 1:
      filtro = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.codigo_sap)); //
      if (filtro.length == 0) {
        filtro = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.nit));
      }
      if (filtro.length == 0) {
        filtro = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.telefonos));
      }
      break;
      //por descripcion 
    case 2:
      filtro = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.nombres));
      if (filtro.length == 0) {
        filtro = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.razon_comercial));
      }
      break;
  }
  return filtro;
}

function validarSiNumero(numero) {
  x = 0;
  if (/^([0-9])*$/.test(numero)) {
    x = 1;
  }
  return x;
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

function activaTab(tab) {
  $('.nav-tabs a[href="#' + tab + '"]').tab('show');
};
