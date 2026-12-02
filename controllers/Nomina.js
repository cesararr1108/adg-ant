$(function () {
  $("#txtCodigoSAP").keypress(function (e) {
    if (e.which == 13) {
      LoadEmpleado();
    }
  });

  $("#btnGeneraColilla").click(function () {
    VisualizarFactura();
  });
  $("#btnGeneraCarta").click(function () {
    VisualizarCarta()
  });

  var ses_CodSap = $("#ses_CodSap").val();
  var RolId = $("#RolId").val();
  if (RolId != 1 && RolId != 112) {
    $("#txtCodigoSAP").val(ses_CodSap);
    $("#txtCodigoSAP").attr({
      'disabled': true,
      'readonly': true
    });
    LoadEmpleado();
  } else {
    $("#txtCodigoSAP").val('');
    $("#txtCodigoSAP").attr({
      'disabled': false,
      'readonly': false
    });
  }
});
//Imagen de carga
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
//Carga de clientes
function LoadEmpleado() {
  let codigo = $("#txtCodigoSAP").val();
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/Nomina.php",
    dataType: "json",
    async: true,
    beforeSend: function () {
      LoadImg('CARGANDO EMPLEADO...');
    },
    data: {
      op: "S_EMPLEADO",
      codigo: codigo
    },
    success: function (data) {
      if (data.length > 0) {
        $("#txtNombres").val(data[0].NOMBRES);
        $("#txtTipoidentificacion").val(data[0].TIPO_IDENTIFICACION);
        $("#txtIdentificacion").val(data[0].IDENTIFICACION);
        $("#txtfhIngreso").val(data[0].INICIO_CONTRATO);
        $("#txtSalario").val(formatNum(data[0].SALARIO, '$'));
        $("#txtDireccion").val(data[0].DIRECCION);
        $("#txtCiudad").val(data[0].CIUDAD);
        $("#txtSalud").val(data[0].DESC_SALUD);
        $("#txtCaja").val(data[0].DESC_CAJA);
        $("#txtARL").val(data[0].DESC_ARL);
        $("#txtCuentaBanco").val(data[0].NUMERO_CUENTA);
        PeriodosNomina(codigo);
      }


    }
  }).done(function () {
    UnloadImg();
  }).fail(function (data) {
    console.error(data);
  });
}

function PeriodosNomina(codigo) {

  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/Nomina.php",
    dataType: "json",
    async: true,
    beforeSend: function () {

    },
    data: {
      op: "S_PERIODOS",
      codigo: codigo
    },
    success: function (data) {
      var option = '';
      for (var i = 0; i <= data.length - 1; i++) {
        option += '<option value="' + data[i].FECHA + '">' + data[i].FECHA + '</option>';
      }
      $("#slcPeriodo").html(option);
    }
  });

}

function VisualizarFactura() {
  $("#ModalPDF").modal("hide");
  let periodo = $("#slcPeriodo").val();
  let codigo = $("#txtCodigoSAP").val();
  if (!isNaN(codigo) && codigo!='') {
    $("#ContenidoPDF").html('<embed src="../resources/tcpdf/ColillaPago.php?codigo=' + parseInt(codigo) + '&periodo=' + periodo + '" frameborder="0" width="100%" height="400px">');
    $("#ModalPDF").modal("show");
  } else {
    Swal.fire("Cancelado", "Debe seleccionar un empleado válido!", "error");
  }
}

function VisualizarCarta() {
  $("#ModalPDF").modal("hide");
  let codigo = $("#txtCodigoSAP").val();
  let tipo = $("#slcTipoCarta").val();
  if (!isNaN(codigo) && codigo!='') {
    if (tipo != 0) {
      $("#ContenidoPDF").html('<embed src="../resources/tcpdf/CertificadoLaboral.php?codigoSAP=' + parseInt(codigo) + '&tipo=' + tipo + '" frameborder="0" width="100%" height="400px">');
      $("#ModalPDF").modal("show");
    } else {
      Swal.fire("Cancelado", "Debe seleccionar un tipo de carta", "error");
    }
  } else {
    Swal.fire("Cancelado", "Debe seleccionar un empleado válido!", "error");
  }
}
