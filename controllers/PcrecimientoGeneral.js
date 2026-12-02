let ArrPlanes = new Array();
let ArrCliNotas = new Array();

function LoadImg(texto) {
  let n = 0;
  const html = `
    <center>
      <figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>
      <figcaption>${texto}</figcaption>
      <figcaption id="txtTimer">${n}</figcaption>
    </center>
  `;

  $(".centrado-porcentual").html(html).show();
  $("#Bloquear").show();

  // Timer
  const l = document.getElementById("txtTimer");
  const timerId = setInterval(() => {
    l.innerHTML = n;
    n++;
  }, 1000);

  // Optional: Clear timer when hiding or stopping
  // Example of stopping timer if needed in future
  // $(".centrado-porcentual").on('hide.bs.modal', () => clearInterval(timerId));
}


function UnloadImg() {
  $("#Bloquear").hide();
  $(".centrado-porcentual").hide();
  $(".centrado-porcentual").on('hide.bs.modal', () => clearInterval(timerId));
  $(".form-control").attr("disabled", false);
}

const cargarUsuario = async () => {
  const data = {
    link: "../models/PcrecimientoGeneral.php",
    op: "cargar_ven",
    cod_sap: $("#codigo_sap").val(),
    rol: $("#rol").val()
  };
  try {
    const resp = await enviarPeticion(data);
    resp.forEach(function (d) {
      $("#vendedor").text(d.NOMBRES + '  ' + d.APELLIDOS);
    })
  } catch (e) {
    console.log(e);
  }
}

const mostarTablaConsulta = async () => {
  const oficina = $("#oficina_ventas").val();
  const filtrar = oficina !== '2000' && oficina !== '1000';
  let tablaHtml = '';
  let tbody = '';
  let cont = 0;
  let totCompras = 0;
  let totNotas = 0;
  let totVlrNotas = 0;
  ArrCliNotas.forEach(function (d) {
    const editable = ($.trim($('#rol').val()) == 1 || $.trim($('#rol').val()) == 118) && d.nota_numero == 0;
    const trClass = editable ? `ondblclick="editarFila('${d.codigo_sap}')"` : `ondblclick="Swal.fire('Oops','Este cliente ya posee una nota o no es posible su edición','error')"`;

    if ((!filtrar) || (filtrar && oficina == d.oficina_codigo)) {
      tbody += `
        <tr ${trClass}>
          <td>${d.codigo_sap}</td>
          <td>${d.cliente}</td>
          <td>${d.televendedor}</td>
          <td>${d.oficina}</td>
          <td style="background-color:#FFC2B7">${formatNum(d.monto1, '$')}</td>
          <td>${d.pcj1}%</td>
          <td style="background-color:#F6FF9C;">${formatNum(d.monto2, '$')}</td>
          <td>${d.pcj2}%</td>
          <td style="background-color:#CCFFD3;">${formatNum(d.monto3, '$')}</td>
          <td>${d.pcj3}%</td>
          <td style="background-color:#58CBE8;">${formatNum(d.monto4, '$')}</td>
          <td>${d.pcj4}%</td>
          <td style="background-color:#454545;color:#F0F0F0;font-weight:700;">${formatNum(d.compras, '$')}</td>
          <td style="font-weight:700;">${formatNum(d.falta, '$')}</td>
          <td style="background-color:${d.color};font-weight:700;">${d.nota_pcj}%</td>
          <td>${formatNum(d.nota_valor, '$')}</td>
          <td style="display:none">${d.codigo_sap_lab}</td>
          <td style="display:none">${d.id}</td>
          <td>${d.nota_numero}</td>
        </tr>`;
      cont++;
      totCompras += parseFloat(d.compras);
      totVlrNotas += parseFloat(d.nota_valor);
      if (d.nota_pcj > 0) {
        totNotas++;
      }
    }
  });

  if (cont > 0) {

    let cardsHtml = `<div class="row">
							 <div class="col-md-3">
								<div class="card">
									<div class="card-header text-center bg-default">
										<i class="fa-solid fa-user-tie"></i>
										<b>Total de clientes</b>
									</div>
									<div class="card-body text-center">${cont}</div>
								</div>
							 </div>
							 <div class="col-md-3">
								<div class="card">
									<div class="card-header text-center bg-default">
										<i class="fa-solid fa-sack-dollar"></i>
										<b>Valor total ventas</b>
									</div>
									<div class="card-body text-center">${formatNum(totCompras)}</div>
								</div>
							 </div>
							 <div class="col-md-3">
								<div class="card">
									<div class="card-header text-center bg-default">
										<i class="fa-regular fa-clipboard"></i>
										<b>Clientes con notas</b>
									</div>
									<div class="card-body text-center">${totNotas}</div>
								</div>
							 </div>
							 <div class="col-md-3">
								<div class="card">
									<div class="card-header text-center bg-default">
										<i class="fa-solid fa-comment-dollar"></i>
										<b>Valor total Notas</b>
									</div>
									<div class="card-body text-center">${formatNum(totVlrNotas)}</div>
								</div>
							 </div>
					</div><hr>`;
    tablaHtml = `${cardsHtml}<table class="form tabla_r" border="0" cellpadding="4" cellspacing="0" width="100%">
                        <thead>
                          <tr>
                            <th>CODIGO</th>
                            <th>CLIENTE</th>
                            <th>TELEVENDEDOR</th>
                            <th>OFICINA</th>
                            <th>COMPRA1</th>
                            <th>NOTA1</th>
                            <th>COMPRA2.</th>
                            <th>NOTA2</th>
                            <th>COMPRA3</th>
                            <th>NOTA3</th>
                            <th>COMPRA4</th>
                            <th>NOTA4</th>
                            <th>COMPRAS</th>
                            <th>FALTA</th>
                            <th>NOTA%</th>
                            <th>VLR.NOTA</th>
                            <th>NOTA.SAP</th>
                          </tr>
                        </thead>
                        <tbody>
                          ${tbody}
                        </tbody>
                      </table>`;
  } else {
    tablaHtml = `<div class="alert alert-danger" role="alert">
					<i class="fa-solid fa-circle-info fa-beat"></i>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
			     </div>`;
  }


  $("#resultados").html(tablaHtml);
};

const Consultar = async () => {
  ArrCliNotas = [];

  let plan_crecimiento = $("#planes").val();
  const dataPlan = buscarPlanId(plan_crecimiento);
  let codigo_sap = $("#codigo_sap").val();
  let rol = $("#rol").val();
  let ano = '';
  let mesIni = '';
  let mesFin = '';

  if (dataPlan != undefined) {
    ano = dataPlan.anio;
    mesIni = dataPlan.mesIni;
    mesFin = dataPlan.mesFin;
  }
  const data = {
    link: "../models/PcrecimientoGeneral.php",
    op: "cargar_datos",
    plan_crecimiento,
    codigo_sap,
    rol,
    ano,
    mesIni,
    mesFin
  };
  LoadImg('Consultando información...');
  try {
    const resp = await enviarPeticion(data);  console.log(resp)
    console.log({
      resp
    })
    if (resp.length > 0) {
      ArrCliNotas = resp.map(d => {
        let nota = 0;
        let color = "";
        let valor_pcj = 0;
        const compras = parseFloat(d.COMPRAS);
        const monto1 = parseFloat(d.MONTO1);
        const monto2 = parseFloat(d.MONTO2);
        const monto3 = parseFloat(d.MONTO3);
        const monto4 = parseFloat(d.MONTO4);
        const pcj1 = d.PCJ1;
        const pcj2 = d.PCJ2;
        const pcj3 = d.PCJ3;
        const pcj4 = d.PCJ4;

        let falta = 0;
        if (compras >= monto1 && monto1 > 0) {
          nota = pcj1;
          color = "#FFC2B7";
        }
        if (compras >= monto2 && monto2 > 0) {
          nota = pcj2;
          color = "#F6FF9C";
        }
        if (compras >= monto3 && monto3 > 0) {
          nota = pcj3;
          color = "#CCFFD3";
        }
        if (compras >= monto4 && monto4 > 0) {
          nota = pcj4;
          color = "#58CBE8";
        }
        valor_pcj = compras * (nota / 100);
        return {
          codigo_sap: d.CODIGO_SAP,
          cliente: d.CLIENTE,
          televendedor: d.TELEVENDEDOR,
          oficina_codigo: d.OFICINA_VENTAS,
          oficina: d.OFICINA_NOMBRE,
          monto1: monto1,
          pcj1: pcj1,
          monto2: monto2,
          pcj2: pcj2,
          monto3: monto3,
          pcj3: pcj3,
          monto4: monto4,
          pcj4: pcj4,
          compras: compras,
          falta: (monto1 - compras),
          nota_pcj: nota,
          nota_valor: Math.round(valor_pcj),
          nota_numero: d.NUMERO_NOTA,
          codigo_sap_lab: d.CODIGO_SAP_LAB,
          id: d.ID,
          color: color
        };
      });
      ArrCliNotas.sort((a, b) => b.nota_valor - a.nota_valor);
      await mostarTablaConsulta(ArrCliNotas);
    } else {
      $("#resultados").html(`<div class="alert alert-danger" role="alert">
								<i class="fa-solid fa-circle-info fa-beat"></i>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
    }
  } catch (e) {
    console.error(e);
    $("#resultados").html(`<div class="alert alert-danger" role="alert">
								<i class="fa-solid fa-circle-info fa-beat"></i>  HA OCURRIDO UN ERROR
							  </div>`);
  }
  UnloadImg();
};

const GruposArticulos = async () => {
  const data = {
    link: "../models/PcrecimientoGeneral.php",
    op: "cargar_grupos"
  };
  try {
    const resp = await enviarPeticion(data);
    var grupos = ''
    resp.forEach(function (d) {
      grupos += '<option value="' + d.GRUPO_ARTICULO + '">' + d.GRUPO_ARTICULO + ' - ' + d.DESCRIPCION1 + '</option>';
    });
    $("#txtGrupos").html(grupos);
  } catch (e) {
    console.log(e);
  }
}

const CargarPlanes = async () => {
  try {
    var options = `<option value="0">SELECCIONE UN PLAN</option>`;
    const data = {
      link: "../models/PcrecimientoGeneral.php",
      op: "cargar_planes",
      estado: $("#estadoPlanes").val(),
      anio: $("#anio_vigencia").val()
    }
    const resp = await enviarPeticion(data);
    if (resp.length > 0) {
      options += resp.map(function (plan) {
        ArrPlanes.push({
          'id': plan.ID_PLAN,
          'mesIni': plan.MES_INI,
          'mesFin': plan.MES_FIN,
          'anio': plan.ANO
        });
        return '<option value="' + plan.ID_PLAN + '">' + plan.ID_PLAN + ' - ' + plan.CODIGO_SAP_LAB + ' - ' + plan.NOMBRES + ' DE (' + obtenerNombreMes(plan.MES_INI) + ' A ' + obtenerNombreMes(plan.MES_FIN) + ')</option>';
      }).join('');
    }
    $("#planes").html(options);
  } catch (e) {
    console.error(error);
  }
}

function obtenerNombreMes(numeroMes) {
  var meses = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];
  return meses[numeroMes - 1];
}

function BuscarProv(codigo) {
  $.ajax({
    type: "POST",
    url: "../models/PcrecimientoGeneral.php",
    dataType: "json",
    data: {
      op: "cargar_proveedor",
      codigo: codigo
    },
    async: false,
    success: function (data) {
      if (data.length > 0) {
        $("#txtProveedor").val(data[0].CODIGO_SAP);
        $("#SpanNombreIdentProv").text(data[0].NOMBRES);
        $("#SpanNombreIdentProv").show();
      } else {
        $("#txtProveedor").val('');
        $("#SpanNombreIdentProv").text('');
        $("#SpanNombreIdentProv").hide();
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
}

const ValidarProv = async (codigo) => {
  let SAP = false;
  const data = {
    link: "../models/PcrecimientoGeneral.php",
    op: "cargar_proveedor",
    codigo: codigo
  };
  try {
    const resp = await enviarPeticion(data);
    if (data.length > 0) {
      SAP = true;
    } else {
      SAP = false;
    }
  } catch (e) {
    console.log(e);
  }
}

function clienteRepetidoEnArray(array) {
  var clientesUnicos = new Set();
  for (var i = 0; i < array.length; i++) {
    var cliente = array[i].CLIENTE;
    if (clientesUnicos.has(cliente)) {
      return true;
    }
    clientesUnicos.add(cliente);
  }
  return false;
}
const Guardar = async () => {
  var codigoP = $("#txtProveedor").val();
  var mesIni = $("#mesIni").val();
  var mesFin = $("#mesFin").val();
  if (ValidarProv(codigoP)) {
    var Grupos = new Array();
    $("#txtGrupos option").each(function () {
      if ($(this).is(":selected")) {
        Grupos.push($(this).val());
      }
    });
    if (Grupos.length > 0) {
      var cont = 0;
      var contMat = 0;
      var ArrayDetalle = [];
      var ArrayMateriales = []; //Materiales excluidos
      $("#tdClientesPlan tr:gt(0)").each(function (index, element) {
        ArrayDetalle.push({
          'OFICINA': parseInt($.trim($(this).find("td").eq(0).html())),
          'CLIENTE': parseInt($.trim($(this).find("td").eq(1).html())),
          'MONTO1': parseInt($.trim($(this).find("td").eq(2).html())),
          'MONTO2': parseInt($.trim($(this).find("td").eq(3).html())),
          'MONTO3': parseInt($.trim($(this).find("td").eq(4).html())),
          'MONTO4': parseInt($.trim($(this).find("td").eq(5).html())),
          'PCJ1': parseInt($.trim($(this).find("td").eq(6).html())),
          'PCJ2': parseInt($.trim($(this).find("td").eq(7).html())),
          'PCJ3': parseInt($.trim($(this).find("td").eq(8).html())),
          'PCJ4': parseInt($.trim($(this).find("td").eq(9).html()))
        });
        cont++;
      });
      $("#tdMatExcluidosPlan tr:gt(0)").each(function (index, element) {
        ArrayMateriales.push({
          'MATERIAL': parseInt($.trim($(this).find("td").eq(0).html()))
        });
        contMat++;
      });

      if (clienteRepetidoEnArray(ArrayDetalle)) {
        Swal.fire('Operación cancelada', 'Existen clientes repetidos en el archivo, verifique e intente nuevamente.', 'error');
        return;
      }

      if (cont > 0) {
        LoadImg('Creando plan de crecimiento');
        const data = {
          link: "../models/PcrecimientoGeneral.php",
          op: "guardar_plan",
          codigo: codigoP,
          Grupos: Grupos,
          Detalle: JSON.stringify(ArrayDetalle),
          mesIni,
          mesFin,
          materiales: JSON.stringify(ArrayMateriales)
        };
        const resp = await enviarPeticion(data);
        Swal.fire(
          resp.Tipo,
          resp.Msj + ' ' + resp.Id,
          resp.Tipo
        );
        Limpiar();
        UnloadImg();
      } else {
        Swal.fire('Error', 'Debe seleccionar un archivo de clientes y montos', 'error');
      }
    } else {
      Swal.fire('Error', 'Debe seleccionar por lo menos un grupo de articulos', 'error');
    }
  } else {
    Swal.fire('Error', 'Codigo de laboratorio invalido', 'error');
  }
}

const Limpiar = () => {
  $("#txtProveedor").val('');
  $("#SpanNombreIdentProv").text('');
  $("#SpanNombreIdentProv").hide();
  $("#dvResultPlan").html('');
  $("#txtGrupos").val('');
  $("#txtFile").val('');
  $("#txtFileMateriales").val('');
  $("#dvResultPlanMateriales").html('');
  CargarPlanes();
}
const limpiarEditar = () => {
  $("#e_codigo").val('');
  $("#e_cliente").text('');
  $("#e_televendedor").text('');
  $("#e_oficina").text('');
  $("#e_monto1").val('');
  $("#e_nota1").val('');
  $("#e_monto2").val('');
  $("#e_nota2").val('');
  $("#e_monto3").val('');
  $("#e_nota3").val('');
  $("#e_monto4").val('');
  $("#e_nota4").val('');
}
const eliminarPlan = async () => {

  await Consultar();
  if (ArrCliNotas.length == 0) {
    Swal.fire("Oops", "No hay nada que eliminar.", "error");
    return;
  }
  let tieneNota = false;
  for (const d of ArrCliNotas) {
    if (parseFloat(d.nota_numero) !== 0) {
      tieneNota = true;
      break;
    }
  }
  if (tieneNota) {
    Swal.fire("Oops", "Al menos un cliente posee nota, no es posible eliminarlo.", "error");
    return;
  }

  var plan = $("#planes").val();
  var planT = $("#planes option:selected").text();
  if (plan != '' && plan != null) {
    const swalWithBootstrapButtons = Swal.mixin({
      customClass: {
        confirmButton: "btn btn-success m-1",
        cancelButton: "btn btn-danger m-1"
      },
      buttonsStyling: false
    });
    swalWithBootstrapButtons.fire({
      title: "Esta seguro de eliminar este plan?",
      text: "La operación no puede ser reversada.!",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Si, continuar!",
      cancelButtonText: "No, cancelar!",
      reverseButtons: true
    }).then(async (result) => {
      if (result.isConfirmed) {
        try {
          const data = {
            link: "../models/PcrecimientoGeneral.php",
            op: "elimina_plan",
            codigo: plan
          }
          const resp = await enviarPeticion(data);
          Swal.fire(resp.Tipo,
            resp.Msj + ' ' + resp.Id,
            resp.Tipo
          );
          Limpiar();
          CargarPlanes();
          Consultar();
        } catch (e) {
          console.log(e);
          Swal.fire('Error', 'No fue posible eliminar el plan, verifique e intente nuevamente.', 'error');
          return;
        }

      } else if (
        result.dismiss === Swal.DismissReason.cancel
      ) {
        swalWithBootstrapButtons.fire({
          title: "Cancelado",
          text: "Operación cancelada",
          icon: "error"
        });
      }
    });
  } else {
    swal('Oops', 'No hay nada que eliminar', 'info');
  }
}

const editarFila = (codigo_sap) => {
  const d = ArrCliNotas.find(item => item.codigo_sap == codigo_sap);
  $("#id_enc").val(d.id);
  $("#codigo_lab").val(d.codigo_sap_lab);
  $("#e_codigo").val(d.codigo_sap);
  $("#e_cliente").text(d.cliente);
  $("#e_televendedor").text(d.televendedor);
  $("#e_oficina").text(d.oficina);
  $("#e_monto1").val(d.monto1);
  $("#e_nota1").val(d.pcj1);
  $("#e_monto2").val(d.monto2);
  $("#e_nota2").val(d.pcj2);
  $("#e_monto3").val(d.monto3);
  $("#e_nota3").val(d.pcj3);
  $("#e_monto4").val(d.monto4);
  $("#e_nota4").val(d.pcj4);
  //
  $("#tp_acc").val(0);
  $("#ModalEditar").modal("show");
  $("#Guardar").val("Editar");
}

const editarCampos = async () => {
  const codigoLab = $("#codigo_lab").val();
  if (codigoLab) {
    const data = {
      link: "../models/PcrecimientoGeneral.php",
      op: "editar",
      id: $("#id_enc").val(),
      cod_sap: $("#e_codigo").val(),
      cop1: unformatNum($("#e_monto1").val()),
      nt1: $("#e_nota1").val(),
      cop2: unformatNum($("#e_monto2").val()),
      nt2: $("#e_nota2").val(),
      cop3: unformatNum($("#e_monto3").val()),
      nt3: $("#e_nota3").val(),
      cop4: unformatNum($("#e_monto4").val()),
      nt4: $("#e_nota4").val()
    };

    try {
      const resp = await enviarPeticion(data);

      if (resp.Id > 0) {
        Swal.fire("Excelente", "Se editó correctamente el registro", "success");
        $("#ModalEditar").modal("hide");
        limpiarEditar();
        Consultar();
      } else {
        Swal.fire("Error", `No se pudo editar el registro: ${resp.Error}`, "error");
      }
    } catch (error) {
      console.error(error);
      Swal.fire("Error", "No se pudo editar el registro. Por favor, inténtalo de nuevo más tarde.", "error");
    }
  } else {
    Swal.fire("Advertencia", "Por favor, ingresa el código del laboratorio.", "warning");
  }
};


const eliminarCliente = async () => {
  id = $("#id_enc").val();
  if (id > 0) {
    const data = {
      link: "../models/PcrecimientoGeneral.php",
      op: "eliminar",
      id: id
    }
    try {
      const resp = await enviarPeticion(data);
      if (resp.Id > 0) {
        await Consultar();
        Swal.fire("Excelente", "Registro eliminado correctamente!", "success");
        $("#ModalEditar").modal("hide");
        limpiarEditar();
      } else {
        Swal.fire("Error", "Registro no pudo ser eliminado!", "error");
      }

    } catch (e) {
      console.log(e);
      Swal.fire("Error", "Registro no pudo ser eliminado!", "error");
    }
  }

}

const agregarCliente = async () => {
  await Consultar();
  if (ArrCliNotas.length == 0) {
    Swal.fire("Oops", "No es posible adicionar el cliente.", "error");
    return;
  }
  let tieneNota = false;
  for (const d of ArrCliNotas) {
    if (parseFloat(d.nota_numero) !== 0) {
      tieneNota = true;
      break;
    }
  }
  if (tieneNota) {
    Swal.fire("Oops", "Al menos un cliente posee nota, no es posible agregar uno nuevo.", "error");
    return;
  }
  if ($("#oficina_ventas").val() == '1000' || $("#oficina_ventas").val() == '2000') {
    Swal.fire("Oops", "Debe seleccionar una oficina, no es posible adicionar un cliente a todas las oficinas.", "error");
    return;
  }
  limpiarEditar();
  $("#tp_acc").val(1);
  $("#ModalEditar").modal("show");
  $("#Guardar").val("Agregar");

}

const buscarCodigoSap = async (cod) => {
  const data = {
    link: "../models/PcrecimientoGeneral.php",
    op: "cliente",
    cod: cod
  }
  try {
    const resp = await enviarPeticion(data);
    if (resp.length > 0) {
      resp.forEach(function (d, i) {
        $("#e_codigo").val(d.CODIGO_SAP);
        $("#e_cliente").text(d.CLIENTE);
        $("#e_televendedor").text(d.TELEVENDEDOR);
        $("#e_oficina").text($("#oficina_ventas option:selected").text());
      })
    } else {
      limpiarEditar();
      Swal.fire('Oops', 'Sin coincidencias', 'error');
    }
  } catch (e) {
    console.log(e);
  }
}

const InsertarCampos = async () => {
  const codigo_sap = $("#e_codigo").val();

  // Verificar si el código SAP ya existe en ArrCliNotas
  if (ArrCliNotas.some(item => item.codigo_sap === codigo_sap)) {
    Swal.fire('Error', 'El cliente seleccionado ya se encuentra en el plan', 'error');
    limpiarEditar();
    return;
  }

  // Verificar que todos los campos necesarios estén llenos
  if (!codigo_sap || unformatNum($("#e_monto1").val()) <= 0) {
    Swal.fire("Oops", "Faltan campos por llenar", "warning");
    return;
  }

  const data = {
    link: "../models/PcrecimientoGeneral.php",
    op: "insert",
    codigo_lab: $("#codigo_lab").val(),
    cod_sap: codigo_sap,
    cliente: $("#e_cliente").text(),
    televendedor: $("#e_televendedor").text(),
    oficina: $("#oficina_ventas").val(),
    cop1: unformatNum($("#e_monto1").val()),
    nt1: $("#e_nota1").val(),
    cop2: unformatNum($("#e_monto2").val()),
    nt2: $("#e_nota2").val(),
    cop3: unformatNum($("#e_monto3").val()),
    nt3: $("#e_nota3").val(),
    cop4: unformatNum($("#e_monto4").val()),
    nt4: $("#e_nota4").val(),
    id: $("#planes").val()
  };

  try {
    const resp = await enviarPeticion(data);
    if (resp.Id > 0) {
      Swal.fire("Excelente", "Se insertó correctamente el registro", "success");
      $("#ModalEditar").modal("hide");
      limpiarEditar();
      Consultar();
    } else {
      Swal.fire("Error", "No se pudo insertar el registro", "error");
    }
  } catch (error) {
    console.error(error);
    Swal.fire("Error", "No se pudo insertar el registro. Por favor, inténtalo de nuevo más tarde.", "error");
  }
};

const buscarPlanId = (id) => {
  return ArrPlanes.find(function (plan) {
    return plan.id === id;
  });
};


const validarGenerarNotas = () => {
  ArrClitable = ArrCliNotas.filter(function (item) {
    return parseFloat(item.nota_valor) > 0 && parseFloat(item.nota_numero) == 0;
  });

  if (ArrClitable.length > 0) {
    let tab = `<table class="table" cellpadding="4" cellspacing="0" width="100%">
					<thead>
					 <tr>
					 <th>Codigo</th>
					<th>Cliente</th>
					<th>Valor Nota</th>
					</tr>
					</thead>
					<tbody>`;
    let vTotal = 0;
    ArrClitable.forEach(function (d, i) {
      tab += `<tr>
				 <td>${d.codigo_sap}</td>
				 <td>${d.cliente}</td>
				 <td>${formatNum(d.nota_valor)}</td>
			   </tr>`;
      vTotal += parseFloat(d.nota_valor);
    })
    tab += `</tbody></table>`;
    $("#clientesNotas").html(tab);
    $("#txtValorTotalNota").val(formatNum(vTotal));
    $("#ModalNotas").modal('show');
  } else {
    Swal.fire('Oops', 'Ningun cliente cumple con las condiciones o no hay datos en pantalla', 'error');
  }


}
const validaCuentaContable = async (cuenta) => {
  var datos;
  try {
    const data = {
      link: "../models/PcrecimientoGeneral.php",
      op: "valida_cuenta",
      cuenta
    }
    datos = await enviarPeticion(data);
  } catch (e) {
    Swal.fire('Error', 'No se pudo determinar la cuenta', 'error');
    return;
  }
  return datos;
}
const validaSaldoFondo = async (cuenta) => {
  var datos;
  try {
    const data = {
      link: "../models/PcrecimientoGeneral.php",
      op: "valida_saldo_fondo",
      cuenta
    }
    datos = await enviarPeticion(data);
  } catch (e) {
    Swal.fire('Error', 'No se pudo determinar la cuenta', 'error');
    return;
  }
  return datos;
}


const contabilizarNotas = async () => {
  // Filtrar las notas que cumplen con ciertos criterios
  ArrClitable = ArrCliNotas.filter(function (item) {
    return parseFloat(item.nota_valor) > 0 && parseFloat(item.nota_numero) == 0;
  });

  // Obtener los valores de los campos comunes
  var organizacion = $("#Organizacion").val();
  var nota_fecha_doc = $("#fhDocumento").val();
  var nota_fecha_cont = $("#fhContabilizacion").val();
  var nota_cuenta_mayor = $("#txtCuentaMayor").val();
  var nota_texto1 = $("#txtTexto1").val();
  var nota_texto2 = $("#txtTexto2").val();
  var nota_centro_beneficio = $("#txtCentroBeneficio").val();
  var nota_centro_costo = $("#txtCentroCosto").val();
  var id_plan = $("#planes").val();
  var vlrTotalNotas = parseFloat(unformatNum($("#txtValorTotalNota").val()));
  var fecha_cont_parts = nota_fecha_cont.split('-');
  var nota_fecha_cont_per = new Date(fecha_cont_parts[2], fecha_cont_parts[1] - 1, fecha_cont_parts[0]);
  var periodo_cont = nota_fecha_cont_per.getMonth() + 1;
  var cont_error = 0;
  var completedRequests = 0;

  // Validar los campos antes de continuar
  if (!nota_cuenta_mayor || !nota_texto1 || !nota_texto2) {
    Swal.fire('Error', 'Debe completar todos los campos', 'error');
    return;
  }
  // Validar cuenta contable
  /* const cuentaContable = await validaCuentaContable(nota_cuenta_mayor);
   if (cuentaContable.length == 0) {
     Swal.fire('Error', 'La cuenta seleccionada no existe.', 'error');
     return;
   }*/
  //Validar saldo de fondo en caso de que sea una cuenta que inicia en 2815
  /* let saldoFondo;
   if (nota_cuenta_mayor.substring(0, 4) == '2815') {
     saldoFondo = await validaSaldoFondo(nota_cuenta_mayor);
     if (saldoFondo.length == 0) {
       Swal.fire('Error', 'No fue posible obtener el saldo, verifique e intente nuevamente.', 'error');
       return;
     } else {
       let saldo = parseFloat(saldoFondo[0].SALDO);
       if (saldo < 0) {
         saldo = (saldo * -1);
         if (saldo < vlrTotalNotas) {
           Swal.fire('Error', `El valor total de las notas es superior al saldo disponible del fondo ${formatNum(saldo)}`, 'error');
           return;
         }
       } else {
         Swal.fire('Error', `Cuenta ${nota_cuenta_mayor} sin fondos disponibles.`, 'error');
         return;
       }
     }
   }*/
  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success m-1",
      cancelButton: "btn btn-danger m-1"
    },
    buttonsStyling: false
  });
  swalWithBootstrapButtons.fire({
    title: "Esta seguro?",
    text: "Esta operación no puede ser reversada.!",
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Si, continuar!",
    cancelButtonText: "No, cancelar!",
    reverseButtons: true
  }).then(async (result) => {
    if (result.isConfirmed) {
      LoadImg('Generando notas...');
      // Iterar sobre las notas filtradas
      for (let i = 0; i < ArrClitable.length; i++) {
        var d = ArrClitable[i];
        var codigo_sap = d.codigo_sap;
        var nota_valor = d.nota_valor;

        try {
          // Enviar la petición para generar la nota
          const data = {
            link: "../models/WS-NOTAS-PLANES.php",
            id_plan,
            codigo_sap,
            nota_valor,
            organizacion,
            nota_fecha_doc,
            nota_fecha_cont,
            periodo_cont,
            nota_cuenta_mayor,
            nota_texto1,
            nota_texto2,
            nota_centro_beneficio,
            nota_centro_costo
          }
          const resp = await enviarPeticion(data);
          if (resp.error) {
            cont_error++;
          }
        } catch (e) {
          console.warn(e);
        } finally {
          completedRequests++;
          // Verificar si todas las solicitudes han sido completadas
          if (completedRequests === ArrClitable.length) {
            //Se valida si la cantidad de nota es mayor a los errores
            if (ArrClitable.length > cont_error) {
              enviarMail(id_plan);
            }
            await Consultar();
            if (cont_error === 0) {
              Swal.fire('Excelente', 'Todas las notas fueron generadas correctamente', 'success');
            } else {
              Swal.fire('Oops', cont_error + ' notas a clientes no pudieron ser generadas, por favor verificar e intentar nuevamente.', 'warning');
            }

            $("#ModalNotas").modal('hide');
          }
        }
      }
    } else if (
      result.dismiss === Swal.DismissReason.cancel
    ) {
      swalWithBootstrapButtons.fire({
        title: "Cancelado",
        text: "Operación cancelada",
        icon: "error"
      });
    }
  });

}

const enviarMail = async (id) => {
  try {
    const data = {
      link: "../models/PcrecimientoGeneral.php",
      id,
      op: 'enviar_mail'
    };
    const resp = await enviarPeticion(data);
  } catch (error) {
    console.log(error);
  }

}

function exportToExcel(data, filename) {
  // Crear el contenido del archivo XML
  let excelContent = '<?xml version="1.0"?>\n';
  excelContent += '<?mso-application progid="Excel.Sheet"?>\n';
  excelContent += '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">\n';
  excelContent += '<Worksheet ss:Name="Sheet1">\n';
  excelContent += '<Table>\n';

  // Iterar sobre los datos y agregar cada fila a la tabla
  data.forEach(row => {
    excelContent += '<Row>\n';
    row.forEach(cell => {
      excelContent += `<Cell><Data ss:Type="String">${cell}</Data></Cell>\n`;
    });
    excelContent += '</Row>\n';
  });

  excelContent += '</Table>\n';
  excelContent += '</Worksheet>\n';
  excelContent += '</Workbook>';

  // Crear un enlace para descargar el archivo
  const encodedUri = encodeURI('data:application/vnd.ms-excel,' + excelContent);
  const link = document.createElement('a');
  link.setAttribute('href', encodedUri);
  link.setAttribute('download', filename + '.xls');
  document.body.appendChild(link);
  link.click();
}

const liquidarPlan = () => {
  var plan = $("#planes").val();
  var planT = $("#planes option:selected").text();
  let tieneNota = false;
  for (const d of ArrCliNotas) {
    if (parseFloat(d.nota_numero) !== 0) {
      tieneNota = true;
      break;
    }
  }
  if (!tieneNota) {
    Swal.fire("Oops", "No es posible liquidar un plan si por lo menos un cliente tiene nota.", "error");
    return;
  }
  if (plan != '' && plan != null && plan != 0) {
    const swalWithBootstrapButtons = Swal.mixin({
      customClass: {
        confirmButton: "btn btn-success m-1",
        cancelButton: "btn btn-danger m-1"
      },
      buttonsStyling: false
    });
    swalWithBootstrapButtons.fire({
      title: "Esta seguro de liquidar este plan?",
      text: "La operación no puede ser reversada.!",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Si, continuar!",
      cancelButtonText: "No, cancelar!",
      reverseButtons: true
    }).then(async (result) => {
      if (result.isConfirmed) {
        try {
          const data = {
            link: "../models/PcrecimientoGeneral.php",
            op: "liquidar_plan",
            idpPlan: plan
          }
          const resp = await enviarPeticion(data);
          if (resp.status) {
            Swal.fire('Excelente', 'Plan liquidado correctamente', 'success');
          } else {
            Swal.fire('Error', 'No fue posible liquidar el plan, verifique e intente nuevamente.', 'error');
          }
          Limpiar();
          CargarPlanes();
          Consultar();
        } catch (e) {
          Swal.fire('Error', 'No fue posible liquidar el plan, verifique e intente nuevamente.', 'error');
          return;
        }

      } else if (
        result.dismiss === Swal.DismissReason.cancel
      ) {
        swalWithBootstrapButtons.fire({
          title: "Cancelado",
          text: "Operación cancelada",
          icon: "error"
        });
      }
    });
  } else {
    Swal.fire('Error', 'No hay planes para liquidar', 'error');
  }
}
$(function () {
  // Lista de roles permitidos Administrador, Auxiliar y gerente de mercadeo.
  const rolesPermitidos = [1, 6, 118];
  const rolActual = parseInt($("#rol").val());
  $("#tabCreacion, #Eliminar, #generarNotas, #liquidarPlan, #addCliente").hide();
	
  if (rolesPermitidos.includes(rolActual)) {
    if (parseInt($("#estadoPlanes").val()) === 1) {
      $(".btn-planes-liquidados").hide();
    } else {
      $(".btn-planes-liquidados").show();
    }
    $("#estadoPlanes").change(function () {
      if (parseInt($(this).val()) === 1) {
        $(".btn-planes-liquidados").hide();
      } else {
        $(".btn-planes-liquidados").show();
      }
    });
    $("#tabCreacion, #Eliminar, #addCliente, #generarNotas, #liquidarPlan").show();
  }
	
  $("#EliminarCliente").click(function () {
    eliminarCliente()
  })
  carga_mes('mesIni');
  carga_mes('mesFin');
  carga_anios('anio');
  carga_anios('anio_vigencia');

  Ofc = OficinasVentas('S');
  $("#oficina_ventas").html(Ofc);

  $("#txtProveedor").focusout(function () {
    dato = $.trim($(this).val());
    BuscarProv(dato);
  });
  GruposArticulos();
  $("#Exportar").click(function () {
    if (ArrCliNotas.length > 0) {
      var wb = XLSX.utils.book_new(); // Crear un nuevo libro de Excel      
      var ws = XLSX.utils.json_to_sheet(ArrCliNotas); // Convertir el array en una hoja de Excel      
      XLSX.utils.book_append_sheet(wb, ws, "Hoja1"); // Añadir la hoja al libro      
      XLSX.writeFile(wb, "plan_crecimiento.xlsx"); // Guardar el libro como un archivo Excel
    } else {
      Swal.fire('Oops', 'No hay datos para exportar', 'error');
    }
  });
  $("#e_codigo").keyup(function (e) {
    tecla = (document.all) ? e.keyCode : e.which; // 2
    cod = $.trim($(this).val());
    if (tecla == 13) {
      if (cod != "") {
        buscarCodigoSap(cod);
      }
    }
  });
  $("#filtro").keyup(function (e) {
    let tecla = (document.all) ? e.keyCode : e.which;
    if (tecla == 13) {
      let texto = $.trim($(this).val()).toUpperCase();
      if (texto != "") {
        if (texto.length >= 2) {
          $(".tabla_r tbody tr").each(function () {
            let encontrado = false;
            $(this).find("td").each(function () {
              let valor = $.trim($(this).text()).toUpperCase();
              if (valor.indexOf(texto) !== -1) {
                encontrado = true;
                return false;
              }
            });
            if (encontrado) {
              $(this).show("slow");
            } else {
              $(this).hide("slow");
            }
          });
        } else {
          $(".tabla_r tr:gt(0)").show("slow");
        }
      } else {
        $(".tabla_r tr:gt(0)").show("slow");
      }
    }
  });


  //------nuevo para carga de archivo plano 
  $("#txtFile").val('');
  $("#txtFile").change(function (e) {
    var ext = $("input#txtFile").val().split(".").pop().toLowerCase();
    if ($.inArray(ext, ["csv"]) == -1) {
      Swal.fire('Oops', 'Solo se permiten archivos CSV', 'error');
      $("#txtFile").val('');
      return false;
    }
    if (e.target.files != undefined) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var csvval = e.target.result.split("\n");
        var det = `<table class="form" width="100%" id="tdClientesPlan">
					 <thead>
					   <tr>
						 <th>OFICINA</th>
						 <th>CLIENTE</th>
						 <th>MONTO1</th>
						 <th>MONTO2</th>
						 <th>MONTO3</th>
						 <th>MONTO4</th>
						 <th>PCJ1</th>
						 <th>PCJ2</th>
						 <th>PCJ3</th>
						 <th>PCJ4</th>
					   </tr>
					 </thead>
					 <tbody>`;

        for (var i = 0; i < csvval.length; i++) {
          var row = csvval[i];
          if (row !== '') {
            var col = row.split(/[;,]/);
            det += `<tr>
              <td>${$.trim(col[0])}</td>
              <td>${$.trim(col[1])}</td>
              <td>${$.trim(col[2])}</td>
              <td>${$.trim(col[3])}</td>
              <td>${$.trim(col[4])}</td>
              <td>${$.trim(col[5])}</td>
              <td>${$.trim(col[6])}</td>
              <td>${$.trim(col[7])}</td>
              <td>${$.trim(col[8])}</td>
              <td>${$.trim(col[9])}</td>
            </tr>`;
          }
        }
        det += '</tbody></table>';
        $("#dvResultPlan").html(det);

      };
      reader.readAsText(e.target.files.item(0));
    }
    return false;
  });

  $("#txtFileMateriales").val('');
  $("#txtFileMateriales").change(function (e) {
    var ext = $("input#txtFileMateriales").val().split(".").pop().toLowerCase();
    if ($.inArray(ext, ["csv"]) == -1) {
      Swal.fire('Oops', 'Solo se permiten archivos CSV', 'error');
      $("#txtFile").val('');
      return false;
    }
    if (e.target.files != undefined) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var csvval = e.target.result.split("\n");
        var det = `<table class="form" width="100%" id="tdMatExcluidosPlan">
					 <thead>
					   <tr>
						 <th>CODIGO MATERIAL</th>
					   </tr>
					 </thead>
					 <tbody>`;

        for (var i = 0; i < csvval.length; i++) {
          var row = csvval[i];
          if (row !== '') {
            var col = row.split(/[;,]/);
            det += `<tr>
                     <td>${$.trim(col[0])}</td>
                    </tr>`;
          }
        }
        det += '</tbody></table>';
        $("#dvResultPlanMateriales").html(det);

      };
      reader.readAsText(e.target.files.item(0));
    }
    return false;
  });


  $("#generarNotas").click(function () {
    validarGenerarNotas();
  });
  $("#addCliente").click(function () {
    agregarCliente();
  });
  $("#Eliminar").click(function () {
    eliminarPlan();
  });
  $("#Consultar").click(function () {
    Consultar();
  });
  $("#liquidarPlan").click(function () {
    liquidarPlan();
  });

  $("#Guardar").click(function () {
    if ($("#tp_acc").val() == 1) {
      InsertarCampos();
    } else {
      editarCampos();
    }
  });
  $("#oficina_ventas,#planes").change(function () {
    Consultar();
  });
  CargarPlanes();

  $("#estadoPlanes, #anio_vigencia").change(async function () {
    await CargarPlanes();
    Consultar();
  });

  $("#txtGrupos").select2({
    placeholder: 'Grupos de articulos'
  });


  //Fechas para campos de notas
  $("#fhContabilizacion,#fhDocumento,#fhPagoProv").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  }).datepicker("setDate", new Date());
  $("#btnGuardarNota").click(function () {
    contabilizarNotas();
  })
});
