let ArrProv = new Array();

function LoadArrayProv() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/Notas.php",
    dataType: "json",
    async: true,
    beforeSend: function () {
      LoadImg('CARGANDO PROVEEDORES...');
    },
    data: {
      op: "S_TERCEROS_PROV"
    },
    success: function (data) {
      if (data.length > 0) {
        for (var i = 0; i < data.length; i++) {
          d = data[i];
          det = {
            'value': $.trim(d.codigo_sap) + '|' + d.nombres + '|' + d.razon,
            'nombres': d.nombres,
            'nit': d.nit,
            'razon_comercial': d.razon,
            'codigo_sap': $.trim(d.codigo_sap)
          } //det
          ArrProv.push(det);
        } //for   for(var i=0;i<data.length;i++){				

      } //				

    }
  }).done(function () {
    UnloadImg();
  }).fail(function (data) {
    console.error(data);
  });
}

function LoadImg(texto = "Cargando...") {
  let n = 0;

  const html = `
    <img src="../resources/icons/preloader.gif" alt="Cargando..." />
    <figcaption style="font-size: 25px; margin-bottom: 5px; font-weight: bold;">${texto}</figcaption>
    <figcaption id="txtTimer" style="font-weight: bold;">0</figcaption>`;

  const loader = document.getElementById("loaderNota");
  loader.innerHTML = html;
  loader.style.display = "flex";

  window.timerInterval = setInterval(() => {
    if (document.getElementById("txtTimer"))
      document.getElementById("txtTimer").textContent = ++n;
  }, 1000);
}

function UnloadImg() {
  clearInterval(window.timerInterval);
  const loader = document.getElementById("loaderNota");
  loader.style.display = "none";
  loader.innerHTML = "";
}

function validarSiNumero(numero) {
  x = 0;
  if (/^([0-9])*$/.test(numero)) {
    x = 1;
  }
  return x;
}

function FiltrarProv(expr, ArrayProv, op) {
  expresion = new RegExp(expr, "i"); //

  switch (parseInt(op)) {
    //por codigo
    case 1:
      filtro = ArrayProv.filter(ArrayProv => expresion.test(ArrayProv.codigo_sap)); //
      if (filtro.length == 0) {
        filtro = ArrayProv.filter(ArrayProv => expresion.test(ArrayProv.nit));
      }
      break;
      //por descripcion 
    case 2:
      filtro = ArrayProv.filter(ArrayProv => expresion.test(ArrayProv.nombres));
      if (filtro.length == 0) {
        filtro = ArrayProv.filter(ArrayProv => expresion.test(ArrayProv.razon_comercial));
      }
      break;
  }
  return filtro;
}

function GuardarSolicitud() {

  //Datos proveedor
  let Codigo = $("#txtCodigoProv").val();
  let vlrNegocio = parseFloat($("#txtVlrNegocio").val());
  let Nota = $("#txtNotas").val();

  //Datos contables
  let Cuenta = $("#txtCuentaMayor").val();
  let CentroCosto = $("#txtCentroCosto").val();
  let CentroBeneficio = $("#txtCentroBeneficio").val();
  let Texto1 = $("#txtTexto1").val();
  let Texto2 = $("#txtTexto2").val();

  //Organización
  let Organizacion = $("#Organizacion").val();

  //Validación de campos obligatorios
  if (
    Codigo !== ""
    && vlrNegocio !== ""
    && Cuenta !== ""
  ) {

    Swal.fire({
      title: "¿Está seguro de guardar esta solicitud?",
      text: "Después de aceptar no podrá reversar la operación!",
      icon: "warning",
      confirmButtonColor: "#82ED81",
      cancelButtonColor: "#FFA3A4",
      confirmButtonText: "Enviar!",
      cancelButtonText: "No Enviar",
      showLoaderOnConfirm: true,
      showCancelButton: true,
    }).then((result) => {

      if (result.value) {

        //Validación de carga de imagen
        let swImg = 0;
        let NombreImg = "";

        if ($("#txtImgSoporte").val() != "") {

          let respImg = uploadImagen("txtImgSoporte");

          if (!respImg.status) {
            swImg = 1;
          } else {
            NombreImg = respImg.nombre;
          }
        }

        if (swImg == 0) {

          $.ajax({
            type: "POST",
            encoding: "UTF-8",
            url: "../models/notasProveedores.php",
            dataType: "json",
            data: {
              op: "G_SOLICITUD",
              Codigo: Codigo,
              vlrNegocio: vlrNegocio,
              NombreImg: NombreImg,
              Nota: Nota,
              Cuenta: Cuenta,
              CentroCosto: CentroCosto,
              CentroBeneficio: CentroBeneficio,
              Texto1: Texto1,
              Texto2: Texto2,
              Organizacion: Organizacion
            },
            async: false,
            success: function (data) { //console.log(data);
              if (!data.error) {
                Swal.fire('Excelente', data.mensaje + ' ' + data.id, 'success');
                Limpiar();
              } else {
                Swal.fire('Error', data.mensaje, 'error');
              }
            }
          });

        } else {
          Swal.fire(
            'Opps',
            'Hubo un error al cargar la imagen, se cancela el guardado. Verifique e intente nuevamente.',
            'warning'
          );
        }

      }
    });

  } else {
    Swal.fire('Opps', 'Campos incompletos, verifique e intente nuevamente!!', 'warning');
  }

}

function uploadImagen(input) {
  var inputFileImage = document.getElementById(input);
  var file = inputFileImage.files[0];
  var data = new FormData();
  var date = new Date();
  var nombre = 'IMG_' + date.getDate() + date.getDay() + date.getFullYear() + date.getSeconds();
  data.append('archivo', file);
  data.append('op', 'U_IMAGEN');
  data.append('nombre', nombre);
  let respuesta;
  $.ajax({
    url: "../models/notasProveedores.php",
    type: "POST",
    contentType: false,
    data: data,
    processData: false,
    cache: false,
    dataType: "json",
    async: false,
    success: function (data) {
      respuesta = data;
    }
  });
  return respuesta;
}

function ConsultarSolicitudes() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/notasProveedores.php",
    dataType: "json",
    data: {
      op: "S_SOLICITUD",
      anio: $("#Anio").val(),
      fhini: $("#FhInicial").val(),
      fhfin: $("#FhFinal").val(),
      estado: $("#Estado").val(),
      organizacion: $("#Organizacion").val(),
      codigo: $("#FiltroCodigo").val()
    },
    beforeSend: function () {
      LoadImg('CARGANDO SOLICITUDES...');
    },
    async: true,
    success: function (data) {

      if (data.length > 0) {

        let tabla = `
         <table class="table table-sm table-striped table-hover table-bordered align-middle" id="tablaSolicitudes">
            <thead>
              <tr>
                <th>ID</th>
                <th>Organización</th>
                <th>Código SAP</th>
                <th>Proveedor</th>
                <th>Valor</th>                
                <th>Notas</th>
                <th>Usuario Crea</th>
                <th>Fecha Crea</th>             
                <th class="text-center">Estado</th>
                <th class="text-center">Soporte</th>
                <th class="text-center">Opciones</th>
              </tr>
            </thead>
            <tbody>
        `;

        data.forEach(function (row) {

          let estadoBadge = '';

          if (row.numero_nota !== null && row.numero_nota !== '' && row.numero_nota !== 0) {
            estadoBadge = `<span class="badge bg-primary">Contabilizada</span>`;
          } else if (row.anulada == 1) {
            estadoBadge = `<span class="badge bg-danger">Anulada</span>`;
          } else {
            estadoBadge = `<span class="badge bg-success">Activa</span>`;
          }


          tabla += `
            <tr>
              <td>${row.id}</td>
              <td>${row.organizacion}</td>
              <td>${row.codigo_sap}</td>
              <td>${row.razon} ${row.nombres}</td>
              <td>${formatNum(row.valor, '$')}</td>             
              <td>${row.notas}</td>
              <td>${row.usuario_crea}</td>
              <td>${row.fecha_crea}</td>      
              <td class="text-center">${estadoBadge}</td>
              <td align="center">
                  <button class="btn btn-outline-primary btn-sm" onclick="VerSoporte('${row.soporte}')">
                    <i class="fa-solid fa-image"></i>
                  </button>
              </td> 
            <td align="center">
              <button class="btn btn-light btn-sm" 
                      onclick="AbrirOpciones(JSON.parse(decodeURIComponent('${encodeURIComponent(JSON.stringify(row))}')))">
                <i class="fa-solid fa-grip"></i>
              </button>
            </td>

            </tr>`;
        });

        tabla += `</tbody></table>`;
        $("#dvGestionSolicitudes").html(tabla);

        activarFiltroTabla();


      } else {
        $("#dvGestionSolicitudes").html(`
          <div class="alert alert-danger" role="alert">
            No existen resultados para las condiciones seleccionadas.
          </div>
        `);
      }

    }
  }).done(function () {
    UnloadImg();
  }).error(function () {});

}

function AbrirOpciones(data) {

  let estado = 0;
  if (data.numero_nota !== null && data.numero_nota !== '' && data.numero_nota !== 0) {
    estado = 2;
  } else if (data.anulada == 1) {
    estado = 1;
  } else {
    estado = 0;
  }

  if (estado === 0) {
    $("#BtnUpdate,#BtnAnular,#BtnAprobar").show();
  } else {
    $("#BtnUpdate,#BtnAnular,#BtnAprobar").hide();
  }

  $("#optUsuCrea").val(data.usuario_crea);
  $("#optFechaCrea").val(data.fecha_crea);
  $("#optUsuAprueba").val(data.usuario_aprueba);
  $("#optFechaAprueba").val(data.fecha_aprueba);
  $("#optNotaCredito").val(data.numero_nota);
  $("#optNotas").val(data.notas);
  $("#optId").val(data.id);
  $("#optCuentaMayor").val(data.cuenta);
  $("#optCentroCosto").val(data.ceco);
  $("#optCentroBeneficio").val(data.cebe);
  $("#optTexto1").val(data.texto1);
  $("#optTexto2").val(data.texto2);
  $("#modalOpciones").modal('show');
}

function VerSoporte(ruta) {
  if (!ruta || ruta === '') {
    Swal.fire("Sin soporte", "No hay archivo de soporte asociado", "warning");
    return;
  }
  ruta = '../../ImagenesNotasProveedores/' + ruta;
  // Setea la imagen en el modal
  $("#imgSoporte").attr("src", ruta);

  // Abre el modal
  var myModal = new bootstrap.Modal(document.getElementById('modalSoporte'));
  myModal.show();
}

function updSolicitud() {
  const Cuenta = $("#optCuentaMayor").val();
  const CentroCosto = $("#optCentroCosto").val();
  const CentroBeneficio = $("#optCentroBeneficio").val();
  const Texto1 = $("#optTexto1").val();
  const Texto2 = $("#optTexto2").val();
  const id = $("#optId").val();

  Swal.fire({
    title: '¿Confirmar actualización?',
    text: '¿Está seguro de que desea actualizar la solicitud?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Sí, actualizar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33'
  }).then((result) => {

    if (result.isConfirmed) {

      $.ajax({
        type: "POST",
        url: "../models/notasProveedores.php",
        dataType: "json",
        data: {
          op: "U_SOLICITUD",
          id: id,
          Cuenta: Cuenta,
          CentroCosto: CentroCosto,
          CentroBeneficio: CentroBeneficio,
          Texto1: Texto1,
          Texto2: Texto2
        },
        success: function (data) {
          if (!data.error) {
            Swal.fire(
              'Actualización exitosa',
              data.mensaje + ' ' + data.id,
              'success'
            );
            ConsultarSolicitudes();
          } else {
            Swal.fire(
              'Error',
              data.mensaje,
              'error'
            );
          }
        },
        error: function () {
          Swal.fire(
            'Error',
            'No fue posible actualizar la solicitud. Intente nuevamente.',
            'error'
          );
        }
      });

    }

  });
}

function anularSolicitud() {
  const id = $("#optId").val();
  Swal.fire({
    title: '¿Confirmar actualización?',
    text: '¿Está seguro de que desea anular la solicitud?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Sí, anular',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33'
  }).then((result) => {

    if (result.isConfirmed) {

      $.ajax({
        type: "POST",
        url: "../models/notasProveedores.php",
        dataType: "json",
        data: {
          op: "ANULAR_SOLICITUD",
          id: id
        },
        success: function (data) {
          if (!data.error) {
            Swal.fire(
              'Anulación exitosa',
              data.mensaje + ' ' + data.id,
              'success'
            );
            ConsultarSolicitudes();
            $("#modalOpciones").modal('hide');
          } else {
            Swal.fire(
              'Error',
              data.mensaje,
              'error'
            );
          }
        },
        error: function (e) {
          console.log(e);
          Swal.fire(
            'Error',
            'No fue posible actualizar la solicitud. Intente nuevamente.',
            'error'
          );
        }
      });

    }

  });

}

function aprobarSolicitud() {
  let id = $("#optId").val();
  let numDoc = $("#optNotaCredito").val();
  if (id != 0) {
    if (numDoc == 0) {
      $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/WS-NOTAS-PROV.php",
        dataType: "json",
        beforeSend: function () {
          LoadImg('CREANDO NOTA...');
        },
        data: {
          id: id
        },
        async: true,
        success: function (data) {
          console.log(data);
          if (!data.error) {

            Swal.fire({
              title: '<strong>Excelente!</strong>',
              icon: 'success',
              html: `<table class="form" align="center">
							 <tr>
								 <td><b>NOTA PROVEEDOR</b></td>
								 <td>${data.nota}</td>
							 </tr>
						 </table>`,
              showCloseButton: false,
              showCancelButton: false,
              focusConfirm: false,
              footer: ''
            });

            $("#modalOpciones").modal('hide');
            ConsultarSolicitudes();
          } else {
            Swal.fire("Oops..!", data.mensaje + ' - ' + data.msj, "error");
          }
        }
      }).done(function (done) {
        console.log(done);
        UnloadImg();
      }).fail(function (error) {
        console.log(error);
        UnloadImg();
      })
    } else {
      Swal.fire('Error', 'No es posible contabilizar una nota ya creada', 'error');
    }
  } else {
    Swal.fire('Error', 'Ocurrio un error no se encontro el Id de la nota a generar, verifique e intente nuevamente ', 'error');
  }
}

function activarFiltroTabla() {
  $("#filtroTablaSolicitudes").off("keyup").on("keyup", function () {
    const value = $(this).val().toLowerCase();
    $("#tablaSolicitudes tbody tr").each(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
  });
}

function Limpiar() {

  // -------- Datos proveedor --------
  $("#txtCodigoProv").val("");
  $("#txtVlrNegocio").val("");
  $("#txtNotas").val("");

  // -------- Datos contables --------
  $("#txtCuentaMayor").val("");
  $("#txtCentroCosto").val("");
  $("#txtCentroBeneficio").val("");
  $("#txtTexto1").val("");
  $("#txtTexto2").val("");

  // -------- Organización --------
  $("#Organizacion").prop("selectedIndex", 0);

  // -------- Soporte --------
  $("#txtImgSoporte").val("");

  // -------- Estados visuales (si aplica) --------
  $(".is-invalid").removeClass("is-invalid");
  $(".is-valid").removeClass("is-valid");

  // -------- Enfocar primer campo --------
  $("#txtCodigoProv").focus();
  ConsultarSolicitudes();
}

$(function () {
  LoadArrayProv();
  //Autocompletar Proveedores
  $('#txtProv').autocomplete({
    source: function (request, response) {
      Arr_prov = ArrProv;
      valor = $.trim($("#txtProv").val());

      if (validarSiNumero(valor) == 1) {
        Arr_prov = FiltrarProv(valor, Arr_prov, 1);
      } else {
        div_cadena = valor;
        div_cadena = div_cadena.split(" ");
        for (var x = 0; x < div_cadena.length; x++) {
          expr = $.trim(div_cadena[x]);
          Arr_prov = FiltrarProv(expr, Arr_prov, 2);
        }
      }
      response(Arr_prov.slice(0, 10));
    },
    maxResults: 10,
    minLength: 3,
    search: function () {},
    open: function (event, ui) {},
    select: function (event, ui) {
      $("#txtCodigoProv").val(ui.item.codigo_sap);
    }
  });

  $('#FhInicial, #FhFinal').datepicker({
    autoclose: true,
    multidate: false,
    changeMonth: true,
    changeYear: true,
    useCurrent: true,
    dateFormat: 'yy-mm-dd'
  }).datepicker("setDate", new Date());
  $("#FhInicial, #FhFinal, #Estado").change(function () {
    ConsultarSolicitudes();
  });

  $("#BtnUpdate").click(function () {
    updSolicitud();
  });
  $("#BtnAnular").click(function () {
    anularSolicitud();
  });
  $("#BtnAprobar").click(function () {
    aprobarSolicitud();
  });

  $("#btnExportar").off("click").on("click", function () {

    let csv = [];
    let rows = document.querySelectorAll("#tablaSolicitudes tr");

    for (let i = 0; i < rows.length; i++) {
      let row = [];
      let cols = rows[i].querySelectorAll("th, td");

      for (let j = 0; j < cols.length; j++) {
        let text = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, "").replace(/,/g, ".");
        row.push('"' + text + '"');
      }
      csv.push(row.join(","));
    }

    let csvFile = new Blob([csv.join("\n")], {
      type: "text/csv;charset=utf-8;"
    });
    let link = document.createElement("a");

    link.href = URL.createObjectURL(csvFile);
    link.download = "Solicitudes_Notas_Proveedores.csv";
    link.style.display = "none";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  });
  Limpiar();
})
