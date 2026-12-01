function CambiarEstados(estado, ob, id_fila) {
  estado = $.trim($(ob).text());
  switch (estado) {
    case "P":
      ne = "T";
      break;
    case "E":
      ne = "E";
      break;
  }

  if (estado == "P") {
    //capturo los datos basicos de la peticion 
    fila = $("#fila" + id_fila);
    //nit 
    var id = fila.find("td").eq(1).html();
    var nit_f = fila.find("td").eq(6).html();
    var drog_f = fila.find("td").eq(8).html();
    var cedula = '';
    var solicitante = fila.find("td").eq(12).html();
    var email = fila.find("td").eq(10).html();
    var celular = fila.find("td").eq(11).html();
    var cop_sap = fila.find("td").eq(15).html();
    var org_cli = fila.find("td").eq(16).html();
    var nombres = fila.find("td").eq(17).html();
    var apellidos = '';
    var ofc_cli = fila.find("td").eq(19).html();
    var email_ven = fila.find("td").eq(20).html();
    var contacto = fila.find("td").eq(13).html();
    var nombres_cliente = fila.find("td").eq(9).html();


    $("#span_nit").text("");
    $("#span_celular").text("");
    $("#span_codigo_sap").text("");
    $("#span_drogueria").text("");
    $("#span_cedula").text("");
    $("#usuario").removeClass("NitTrue");
    $("#usuario").val("");
    $("#clave").val("");
    $("#span_email").text("");
    $("#id_fila").val("");
    $("#id_reg").val("");
    $("#cop_sap").val("");
    $("#org_cli").val("");
    $("#span_nombres").text("");
    $("#span_apellidos").text("");
    $("#ofc_cli").val("");
    $("#span_email_ven").val("");
    $("#span_contacto").text("");
    //---------------------------------------------------------
    $("#span_nit").text(nit_f);
    $("#span_codigo_sap").text(cop_sap);
    $("#span_celular").text(celular);
    $("#span_drogueria").text(drog_f);
    $("#span_email").text(email);
    $("#id_fila").val(id_fila);
    $("#id_reg").val(id_fila);
    $("#cop_sap").val(cop_sap);
    $("#span_cedula").text(cedula);
    $("#org_cli").val(org_cli);
    $("#span_nombres").text(nombres_cliente);
    $("#span_apellidos").text(apellidos);
    $("#ofc_cli").val(ofc_cli);
    $("#span_email_ven").text(email_ven);
    $("#existe").val("0");
    $("#usuario").focus();
    $("#span_contacto").text(contacto);

    $("#ModalEmail").modal('show');

  }

}

function Anular(ob) {

}

function ValidarUsuario() {
  var user = $.trim($("#usuario").val());
  var sw = false;


  $.ajax({
    url: "../models/Usuarios.php",
    global: false,
    type: "POST",
    data: ({
      op: "3",
      dato: user,
      tbp: 'u'
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.length > 0) {
        $("#usuario").removeClass("NitTrue");
        $("#existe").val(1);
        sw = true;
      } else {
        $("#usuario").addClass("NitTrue");
        $("#existe").val(0);
        sw = false;
      }
    }
  });

  return sw;
}

function Eliminar(ob, id, pag) {
  Swal.fire({
    title: "Desea anular esta solicitud?",
    text: "Después de aceptar no podrá reversar la operación!",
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
        url: "../models/Solicitudes_web.php",
        global: false,
        type: "POST",
        data: ({
          op: "ANULAR",
          id: id

        }),
        dataType: "html",
        async: false,
        success: function (data) {
          if (data > 0) {
            alert("la solicitud ha sido anulada");
            CargarSolicitudes(pag);
          } else {
            Swal.fire("error", "No se puedo anular la solicitud!", "error");
          }
        }
      });
    } else {
      Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");
    }
  });

}

//
function CargarSolicitudes(pag) {

  org = $("#Org").val();
  fecha_ini = $("#fecha_inicial").val();
  fecha_fin = $("#fecha_final").val();
  estado = $("#estado").val();

  $.ajax({
    url: "../models/Solicitudes_web.php",
    global: false,
    type: "POST",
    data: ({
      op: "LISTAR",
      org: org,
      fecha_ini: fecha_ini,
      fecha_fin: fecha_fin,
      estado: estado,
      pag: pag
    }),
    dataType: "json",
    error: function (xhr, status, err) {

    },
    async: false,
    success: function (data) {

      //alert(data);
      //return false;
      if (data.length > 0) {
        let tb = `<table class="form-new" border="0" cellpadding="4" cellspacing="0" width="100%">
				  <thead>
					<tr>
					  <th>FILA</th>
					  <th>NÚMERO</th>
					  <th>ORG</th>
					  <th>OFICINA</th>
					  <th>FECHA_SOL.</th>
					  <th>FECHA_ENVÍO</th>
					  <th>NIT</th>
					  <th>CÓDIGO_SAP</th>
					  <th>RAZÓN_COMERCIAL</th>
					  <th>NOMBRE_CLIENTE</th>
					  <th>CORREO</th>
					  <th>CELULAR</th>
					  <th>SOLICITA</th>
					  <th>CONTACTO</th>
					  <th>ESTADO</th>
					  <th>GRUPO_CLIENTE</th>
					  <th>ELIMINAR</th>
					</tr>
				  </thead>
				  <tbody>`;

        var id_reg = 0;
        data.forEach(d => {
          let paginas_total = d.n_reg;
          let fecha_envio = d.fecha_envio;
          let e, cl, an = "",
            cln = "green",
            title;

          switch ($.trim(d.estado)) {
            case "P":
              e = 1;
              cl = "orange";
              title = "Actualizar estado a Terminado";
              fecha_envio = "";
              break;
            case "E":
              e = 2;
              cl = "green";
              title = "Usuario creado y enviado";
              break;
            case "A":
              e = 0;
              cl = "red";
              an = "A";
              cln = "red";
              title = "Petición anulada";
              break;
          }

          let des_org = d.organizacion === 1000 ? "CM" : "ROMA";

          tb += `
        <tr id="fila${d.id}">
            <td>${d.n_filas}</td>
            <td>${d.id}</td>
            <td>${des_org}</td>
            <td>${d.oficina_desc}</td>
            <td>${d.fecha}</td>
            <td>${fecha_envio}</td>
            <td>${d.nit}</td>
            <td>${d.cod_sap}</td>
            <td>${d.drogueria}</td>
            <td>${d.nombres_cliente}</td>
            <td>${d.email}</td>
            <td>${d.telefono}</td>
            <td>${d.solicitante}</td>
            <td>${d.contacto}</td>
            <td>
                <div class="estados_sol ${cl}" onclick="${$.trim(d.estado) === 'P' ? `CambiarEstados('${d.estado}', this, ${d.id})` : ''}" title="${title}">
                    ${d.estado}
                </div>
            </td>
            <td style="display:none">${d.cod_sap}</td>
            <td style="display:none">${d.organizacion}</td>
            <td style="display:none">${d.nombres}</td>
            <td style="display:none">${d.apellidos}</td>
            <td style="display:none">${d.oficina}</td>
            <td style="display:none">${d.email_ven}</td>
			<td align="center">${d.grupo}</td>
            ${$.trim(d.estado) === "P" ? `
                <td align="center">
                    <button class="btn btn-danger btn-sm" onclick="Eliminar(this, ${d.id}, ${pag})">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </td>` : `<td align="center">
								<button class="btn btn-danger btn-sm" disabled>
								   <i class="fa-regular fa-trash-can"></i>
								</button>
							</td>`}
        </tr>`;
        });


        // Actualización del contenido HTML con los resultados
        $("#resultados").html(tb);

        // Generación del HTML para la paginación
        let tabla_paginas = ` <hr>
								<table class="form" align="center" id="table_paginas" style="cursor:pointer">
									<thead>
										<tr>`;

        for (let j = 1; j <= Math.ceil(paginas_total / 30); j++) {
          let isActive = j === pag ? 'style="background-color:#69B504;"' : '';
          tabla_paginas += `
                <th id="pag${j}" ${isActive} onclick="CargarSolicitudes(${j});">
                    ${j}
                </th>`;
        }

        tabla_paginas += `</tr>
							</thead>
						</table>`;

        // Actualización del HTML para la paginación
        $("#Paginacion").html(tabla_paginas);

      } else {
        $("#Paginacion").html("");
        $("#resultados").html(`<div class="alert alert-danger" role="alert">
					<i class="fa-solid fa-circle-info fa-beat"></i>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
			     </div>`);
      }
    } //data
  }).fail(function (data) {
    console.error(data);
  });

}
//
function ActualizarEstado() {

  $.ajax({
    url: "../models/Solicitudes_web.php",
    global: false,
    type: "POST",
    data: ({
      op: "CAMBIAR_ESTADO",
      id: $("#id_reg").val()
    }),
    dataType: "html",
    error: function (xhr, status, err) {
      console.error(this.props.url, status, err.toString());
    },
    async: false,
    success: function (data) {
      if (data > 0) {
        $(ob).text(ne);
        $(ob).removeClass("orange");
        $(ob).addClass("green");
      }
    }
  });
}
//
function EnviarCorreo() {

  var fila = $("#fila" + $("#id_fila").val());

  $.ajax({
    url: "../models/Solicitudes_web.php",
    global: false,
    type: "POST",
    data: ({
      op: "ENVIAR_EMAIL",
      usuario: $("#usuario").val(),
      clave: $("#clave").val(),
      email: $("#span_email").text(),
      id_reg: $("#id_reg").val(),
      nit: $("#span_nit").text(),
      cop_sap: $("#cop_sap").val(),
      cedula: $("#span_cedula").text(),
      solicitante: $("#span_solicitante").text(),
      drogueria: $("#span_drogueria").text(),
      email_ven: $("#span_email_ven").text()
    }),
    dataType: "json",
    async: false,
    success: function (data) {


      if ($.trim(data.Tipo) == 'success') {

        Swal.fire("Ok", "El usuario y contraseña de envio correctamente!", "success");
        CargarSolicitudes(1);
        $("#span_nit").text("");
        $("#span_drogueria").text("");
        $("#span_solicitante").text("");
        $("#usuario").removeClass("NitTrue");
        $("#usuario").val("");
        $("#clave").val("");
        $("#span_email").text("");
        $("#id_fila").val("");
        $("#id_reg").val("");
        $("#cop_sap").val("");
        $("#span_cedula").text("");
        $("#org_cli").val("");
        $("#DatosEmail").dialog("close");
        //ActualizarEstado();   
      } else {
        Swal.fire("Algo salio mal!", "No se puedo enviar el correo, por favor intente nuevamente!", "error");
      }
    }
  });

}

function validarEmail(email) {


  let datos = [];

  $.ajax({
    url: "../models/Solicitudes_web.php",
    type: "POST",
    data: ({
      op: "validarEmail",
      email: email,
    }),
    dataType: "json",
    async: false,
    success: function (data) {

      datos = data;
    }
  }).fail(function (data) {
    console.error(data);
  });

  return datos;

}


function CrearUsuario() {


  if ($("#existe").val() == 1) {

    EnviarCorreo();
    return;

  }

  const correoValido = validarEmail($.trim($("#span_email").text()));

  if (correoValido.length == 0) {

    var Login = $.trim($("#usuario").val());
    var Nombres = $.trim($("#nombres_usuario").val());
    var Apellidos = $.trim($("#apellidos_usuario").val());
    var Clave = $.trim($("#clave").val());
    var Email = $.trim($("#span_email").text());
    var IdDpto = 10; //clientes
    var CodSap = $.trim($("#cop_sap").val());
    var Estado = 'A';
    var OrgVentas = $.trim($("#org_cli").val());
    var Ident = $.trim($("#span_nit").text());
    var IdentProv = 0;
    var IdRoles = 10;
    var OfiVent = $.trim($("#ofc_cli").val());
    var SolCambio = 1;
    var Celular = $.trim($("#span_celular").text());
    var Ext = 0;
    /*-----nuevos campos*/
    var fhNace = '01-01-1800';
    var sexo = 'P';
    var hijos = 'N';

    //----------------------------------------------------------
    $.ajax({
      url: "../models/Usuarios.php",
      global: false,
      type: "POST",
      data: ({
        op: 4,
        IdUsu: $("#TxtIdu").val(),
        Login: Login,
        Nombres: Nombres,
        Apellidos: Apellidos,
        Clave: Clave,
        Email: Email,
        IdDpto: IdDpto,
        CodSap: CodSap,
        Estado: Estado,
        OrgVentas: OrgVentas,
        Ident: Ident,
        IdentProv: IdentProv,
        IdRoles: IdRoles,
        OfiVent: OfiVent,
        SolCambio: SolCambio,
        Celular: Celular,
        UpdPass: 1,
        Ext: Ext,
        fhNace: fhNace,
        sexo: sexo,
        hijos: hijos,
        Calle: 0,
        zona: 0,
        UsuSAP: ''
      }),
      dataType: "html",
      async: false,
      success: function (data) {
        //console.log(data)
        if (data > 0) {
          Swal.fire('Excelente', 'Se guardó correctamente el usuario!', 'success');
          $("#ModalEmail").modal('hide');
          EnviarCorreo();
        } else {
          Swal.fire('Error', 'Ocurrió un error al insertar el usuario! \n Error:' + data, 'error');
        }
      }
    });


  } else {

    $("#result_valid_email").html('');

    let tabla = '<table class="table">'
      + '<thead>'
      + '<tr>'
      + '<th>Fecha creacion</th>'
      + '<th>Usuario</th>'
      + '<th>Nombres</th>'
      + '<th>Apellidos</th>'
      + '<th>Oficina ventas</th>'
      + '<th>Codigo sap</th>'
      + '<th>Rol</th>'
      + '</tr>'
      + '</thead>';

    tabla += '<tbody>';
    correoValido.forEach(item => {

      tabla += '<tr>'
        + '<td>' + item.fecha_creacion + '</td>'
        + '<td>' + item.usuario + '</td>'
        + '<td>' + item.nombres + '</td>'
        + '<td>' + item.apellidos + '</td>'
        + '<td>' + item.oficina_venta + '</td>'
        + '<td>' + item.codigo_sap + '</td>'
        + '<td>' + item.rol + '</td>'
        + '</tr>';

    });

    tabla += '</tbody>';
    tabla += '</table>';

    $("#result_valid_email").html(tabla);
    $("#ModalValidarEmail").modal("show");
  }

}
$(function () {
  //
  $("#usuario").keyup(function () {
    if ($.trim($("#usuario").val()) == "") {
      $(this).removeClass("NitTrue");
    }
  });


  $("#usuario").focusout(function () {

    let existe_usuario = ValidarUsuario();
    let insertar = false;


    if (existe_usuario) {

      if (confirm("EL usuario ya existe creado, desea solo enviar el correo de confirmacion de usuario al siguiente correo " + $("#span_email").text() + "?. \n si tiene alguna duda entre al modulo 0201-Usuarios e intente cargar a " + $("#usuario").val())) {
        insertar = true;
      } else {
        $("#usuario").val("");
      }

    }

  });

  //enviar email con los datos de usuario 
  //cambiar el estado de la petición
  $("#enviar").click(function () {

    if ($("#nombres_usuario").val() != '') {

      if ($("#apellidos_usuario").val() != '') {

        //valido que los campos no esten vacios
        if ($.trim($("#usuario").val()) != "") {

          if ($.trim($("#clave").val()) != "") {

            CrearUsuario();

          } else {
            Swal.fire("", "Debe digitar la clave!", "error");
            $("#clave").focus();

          }
        } else {
          Swal.fire("", "Debe digitar el usuario!", "error");
          $("#usuario").focus();
        }

      } else {
        Swal.fire("", "Debe digitar los apellidos !", "error");
        $("#apellidos_usuario").focus();
      }

    } else {
      Swal.fire("", "Debe digitar los nombres !", "error");
      $("#nombres_usuario").focus();
    }


  });
  //
  $("#usuario").focusout(function () {
    if ($.trim($("#usuario").val()) != "") {
      ValidarUsuario();
    }
  });
  //
  $("#cancelar").click(function () {
    $("#DatosEmail").dialog("close");
    $("#span_drogueria").text("");
    $("#span_nit").text("");
    $("#span_solicitante").text("");
    $("#usuario").val("");
    $("#clave").val("");
    $("#id").val("");
    $("#cop_sap").val("");
    $("#usuario").removeClass("NitTrue");
  });

  $("#Consultar").click(function () {
    CargarSolicitudes(1);
  });

  $('#fecha_inicial,#fecha_final').datepicker({
    changeMonth: true,
    changeYear: true,
    gotoCurrent: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy'
  });
  $('#fecha_inicial,#fecha_final').datepicker('setDate', new Date());
  //
});
