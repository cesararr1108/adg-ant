const laboratorio = async (id) => {
  try {
    resp = [];
    resp = await enviarPeticion({
      link: "../models/RegistroProveedoresFeria.php",
      op: "labs",
      id,
    });


    if (resp.length > 0) {
      p = '<option value="">Seleccionar</option>';
      resp.forEach((element) => {
        p += `<option value="${element.codigo_sap}">${element.nit}-${element.nombres} -- info(${element.n_info})</option>`;
      });

      $("#labs").html(p);
      $("#labs").select2();
    }
  } catch (e) {
    console.error(e);
  }
};

const validar = async (valor) => {
  data = {
    link: "../models/RegistroProveedoresFeria.php",
    op: "validar",
    identificacion: valor,
  };

  resp = await enviarPeticion(data);

  if (resp.existe) {
    Swal.fire("Ups", "Ya se encuentra registrado ! ", "warning");
    return;
  }
};

const listarEventos = async () => {
  try {
    resp = await enviarPeticion({
      link: "../models/RegistroProveedoresFeria.php",
      op: "list_evento",
    });

    p = "";

    resp.forEach((item) => {
      if (item.id == 272) {
        p += `<option value="${item.id}">${item.id}-${item.nombre}</option>`;
      }
      // p+=`<option value="${item.id}">${item.id}-${item.nombre}</option>`
    });
    $("#list_evento").html(p);
    laboratorio($("#list_evento").val());
  } catch (e) {
    console.error(e);
  }
};
$(function () {
  showLoadingSwalAlert2("Cargando...", false);
  listarEventos();

  $("#enviar").click(async function () {
    try {
      console.log({
        labs: $("#labs").val(),
      });
      if ($("#labs").val() == "") {
        Swal.fire("Validación", "Debe seleccionar el nit", "warning");
        return;
      }
      if (
        $("#identificacion").val() == "" ||
        $("#identificacion").val().length < 5
      ) {
        Swal.fire("Validación", "Cédula no valida", "warning");
        return;
      }

      if ($("#nombres").val().length < 5) {
        Swal.fire(
          "Validación",
          "Los nombres deben tener al menos 5 caracteres",
          "warning",
        );
        return;
      }

      data = {
        codigo_sap: $("#labs").val(),
        nombres: $("#nombres").val(),
        identificacion: $("#identificacion").val(),
        link: "../models/RegistroProveedoresFeria.php",
        op: "i",
        id_evento: $("#list_evento").val(),
      };
      console.log({
        data,
      });
      showLoadingSwalAlert2("Guardando información", false);
      resp = await enviarPeticion(data);

      if (!resp.ok) {
        dissminSwal();
        Swal.fire("Error", "No se pudo guardar el registro", "error");
        return;
      }
      dissminSwal();
      Swal.fire("Ok", "Registro guardado", "success");
      $("#labs").val("").trigger("change");
      $("#nombres").val("");
      $("#identificacion").val("");

      console.log(data);
    } catch (e) {
      console.error(e);
      Swal.fire("Error", "No se pudo guardar el registro", "error");
      dissminSwal();
    }
  });

  $("#identificacion").focusout(function () {
    valor = $(this).val();

    if (valor.length > 0) {
      validar(valor);
    }
  });

  dissminSwal();
});
