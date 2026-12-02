let ArrCli = new Array();
let ArrProd = new Array();
const LoadArrayCli = async () => {
  const data = {
    op: "S_CLIENTE",
    link: '../models/GestionDescuentos.php'
  };
  LoadImg('Cargando clientes...');
  try {
    const resp = await enviarPeticion(data);
    resp.forEach((d) => {
      det = {
        'value': d.nombres + '|' + d.razon_comercial,
        'nombres': d.nombres,
        'razon_comercial': d.razon_comercial,
        'codigo_sap': $.trim(d.codigo_sap)
      } //det
      ArrCli.push(det);
    })
  } catch (error) {
    console.error('Error al cargar clientes:', error);
  } finally {
    UnloadImg();
  }
};

const tomarProductosPP = () => {
  ArrProd = [];

  $('#dataTable tbody tr').each(function () {
    const cells = $(this).find('td');
    const codigo = cells.eq(0).text();
    const pcj = cells.eq(1).text();
    ArrProd.push({
      codigo,
      pcj
    });
  });

  const nprod = ArrProd.length;
  if (nprod > 0) {
    $("#txtProductosArray").html(`<b>Se adicionaron ${nprod} materiales por selección múltiple!</b>`);
  } else {
    $("#txtProductosArray").html('');
  }
  $("#modalMultiple").modal('hide');
}

const validarProducto = async (codigo) => {
  try {
    const data = {
      op: "VERIFICAR_MATERIAL",
      link: '../models/GestionDescuentos.php',
      codigo: codigo
    };
    const resp = await enviarPeticion(data);
    return resp.length;
  } catch (e) {
    console.log(e);
  }
}
//HECHO POR CESAR
const GruposClientes = async () => {
  let data = {
    op: 'S_GRUPOS_CLIENTES',
    link: '../models/GestionDescuentos.php'
  }
  try {
    const resp = await enviarPeticion(data);
    if (resp.length > 0) {
      let op = `<option value="*">000 - TODOS LOS GRUPOS</option>`;
      resp.forEach(function (d, i) {
        op += `<option value="${d.GRUPO}">${d.GRUPO} - ${d.DESCRIPCION}</option>`
      })
      $("#SlcGrupoCliente").html(op);
    }
  } catch (error) {
    console.log(error);
  }

}
const consultarHistorial = async () => {

  try {
    data = {
      op: 'S_HISTORIAL',
      link: '../models/GestionDescuentos.php',
      oficina: $("#audi_oficinas").val(),
      fecha_inicial: $("#audi_fecha_inicial").val(),
      fecha_final: $("#audi_fecha_final").val(),
      cliente: $("#audi_codigo_sap_cliente").val(),
      material: $("#audi_codigo_material").val(),
      calse_pedido: $("#audi_clase_dto").val()
    }
    $("#result_auditoria").html(`<div class="alert alert-info"><span class="spinner-border"></span> Cargando ...</div>`)
    const result = await enviarPeticion(data);

    if (result.length == 0) {
      $("#result_auditoria").html(`<div class="alert alert-warning"><i class="fa fa-info"></i> No se encontraron resultados</div>`);
      return;
    }

    let tabla = `<table class="table table-sm">
					 <thead>
                        <tr>
							<th>#</th>
							<th>Codigo material</th>
							<th>Material</th>
							<th>Laboratorio</th>
							<th>Descuento</th>
							<th>Tipo</th>
							<th>Clase pedido</th>
							<th>Fecha inicio</th> 
							<th>Fecha fin</th>
							<th>Oficina</th>
							<th>Lista</th> 
							<th>Cliente</th>
							<th>Usuario creación</th>
							<th>Usuario eliminacion</th>
							<th>Fecha eliminacion</th>
						</tr>
					 </thead>
					<tbody>`

    result.forEach((item, index) => {

      tabla += `<tr>
						<td>${index}</td>
						<td>${item.codigo_material}</td>
						<td>${item.material}</td>
						<td>${item.lab}</td>
						<td>${item.descuento}</td>
						<td>${item.tipo_descuento}</td>
						<td>${item.clase_pedido}</td>
						<td>${item.fecha_inicio}</td>
						<td>${item.fecha_final}</td>
						<td>${item.oficina_ventas}</td>
						<td>${item.lista}</td>
						<td>${item.cliente}</td>
						<td>${item.usuario_creacion}</td>
						<td>${item.usuario_eliminacion}</td>
						<td>${item.fecha_eliminacion}</td>
					</tr>`
    });

    tabla += `</tbody>
				</table>`

    $("#result_auditoria").html(tabla);

  } catch (e) {
    console.error(e)
    $("#result_auditoria").html(`<div class="alert alert-danger"><i class="fa fa-warning"></i> Error al consultar los datos</div>`);
    return;
  }

}

const validarDescuento = async (data) => {

  const respuesta = await enviarPeticion(data);

  if (respuesta.length == 0) {

  }

}

const calcularSolapamiento = () => {

}


function ConsultarDescuentos() {
  var oficina = $("#SlcOficinaLista").val();
  var fhini = $("#fecha_ini_lista").val();
  var fhfin = $("#fecha_fin_lista").val();
  var org = $.trim($("#org").val());

  $.ajax({
    url: "../models/GestionDescuentos.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('CONSULTANDO INFORMACION...');
    },
    data: ({
      op: "S_DES",
      oficina: oficina,
      fhini: fhini,
      fhfin: fhfin,
      org: org
    }),
    dataType: "json",
    async: true,
    success: function (data) {
      if (data.length > 0) {
        var tabla = `<table border="0" width="100%" align="center" class="form" id = "table_descuentos">
							  <thead>
								  <tr>
								    <th>ID</th>
								    <th>CODIGO</th>
				                    <th>DESCRIPCION</th>
				                    <th>GRUPO</th>
									<th>TIPO</th>
									<th>DESCUENTO</th>
									<th>FECHA INICIAL</th>
									<th>FECHA FINAL</th>
									<th>CLASE</th>
									<th>LISTA</th>
									<th>OFICINA</th>
									<th>ORGANIZACION</th>
									<th>CREACION</th>
									<th>USUARIO</th>
				                    <th>CLIENTE</th>
									<th>GRUPO</th>
									<th>ELIMINAR</th>
				                    <th><input type="checkbox" id="selectAll" class="form-control" onclick="MarcarFilas(this)"/></th>               
								 </tr>
							 </thead>
						 <tbody>`;
        for (var i = 0; i <= data.length - 1; i++) {
          var d = data[i];
          tabla += `<tr>
						<td>${d.ID}</td>
						<td>${d.CODIGO_MATERIAL}</td>
				        <td>${d.DESCRIPCION}</td>
				        <td>${d.GRUPO_ARTICULOS}</td>
						<td>${d.TIPO_DESCUENTO}</td>
						<td>${d.DESCUENTO}</td>
						<td>${d.FECHA_INICIAL}</td>
						<td>${d.FECHA_FINAL}</td>
						<td>${d.CLASE_PEDIDO}</td>
						<td>${d.LISTA}</td>
						<td>${d.OFICINA_VENTAS}</td>
						<td>${d.ORGANIZACION_VENTAS}</td>
						<td>${d.FECHA_CREACION}</td>
						<td>${d.USUARIO_CREACION}</td>
				        <td>${d.CODIGO_SAP}</td>
				        <td>${d.GRUPO}</td>
						<td>
						    <button type="button" class="btn btn-danger btn-sm" onClick="EliminarDescuento(${data[i].ID});">
							  <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
							</button>
					    </td>
				        <td><input type="checkbox" class="form-control"/></td>				       
					   </tr>`;
        }
        tabla += `</tbody></table>`;
        $("#result_descuentos").html(tabla);
        $("#txtFiltro").keyup(function () {
          theTable = $("#table_descuentos > tbody > tr");
          var value = $(this).val().toLowerCase();
          theTable.filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
          });
        });
      } else {
        $("#result_descuentos").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
          + '</div>');
      }
    }
  }).always(function (data) {
    UnloadImg();
  }); //$.ajax({	
}

function MarcarFilas(ob) {
  let chequeado = $(ob).is(':checked');
  if (chequeado) {
    $("#table_descuentos > tbody > tr").each(function (row) {
      let visible = $(this).is(':visible');
      if (visible) {
        $(this).find('td').eq(17).find('input').prop('checked', true);
      } else {
        $(this).find('td').eq(17).find('input').prop('checked', false);
      }
    });
  } else {
    $("#table_descuentos > tbody > tr").each(function (row) {
      let visible = $(this).is(':visible');
      if (visible) {
        $(this).find('td').eq(17).find('input').prop('checked', false);
      } else {
        $(this).find('td').eq(17).find('input').prop('checked', true);
      }
    });
  }
}

function EliminarSeleccionados() {
  let cont = 0;
  $("#table_descuentos > tbody > tr").each(function (row) {
    let chequeado = $(this).find('td').eq(17).find('input').is(':checked');
    if (chequeado) {
      cont++;
    }
  });
  if (cont > 0) {
    swal({
      title: "Esta seguro de eliminar estos " + cont + " descuentos?",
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
        $("#table_descuentos > tbody > tr").each(function (row) {
          let chequeado = $(this).find('td').eq(17).find('input').is(':checked');
          if (chequeado) {
            let id = $(this).find('td').eq(0).html();
            $.ajax({
              url: "../models/GestionDescuentos.php",
              global: false,
              type: "POST",
              data: ({
                op: "D_DES",
                id: id
              }),
              dataType: "html",
              async: false,
              success: function (data) {
                if (data == 1) {
                  ConsultarDescuentos();
                }

              }
            }).always(function (data) {
              console.log(data);
            });
          }
        });

      }
    });
  } else {
    swal('Opps', 'No hay nada chequeado, verifique e intente nuevamente.', 'error');
  }

}

function EliminarDescuento(id) {
  swal({
    title: "Esta seguro de eliminar este descuento?",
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
        url: "../models/GestionDescuentos.php",
        global: false,
        type: "POST",
        data: ({
          op: "D_DES",
          id: id,
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          if (data == 1) {
            swal("Excelente", "Descuento eliminado", "success");
            ConsultarDescuentos();
          } else {
            swal("Error", "Ocurrio un error al intentar eliminar el descuento", "error");
          }

        }
      }).always(function (data) {
        console.log(data);
      }); //$.ajax({
    }
  });
}

function VerificarReg(numero, tb) {
  if (tb.indexOf(numero) == -1) {
    return numero;
  } else {
    reg = Math.round(Math.random() * (1 - 9999999999) + 1);
    VerificarReg(reg, tb);
  }
}

function PrepararInsercion() {
  var cod = $("#codigos").val();
  var cod = cod.split("\n");
  for (var j = 0; j < cod.length; j++) {
    c = cod[j];
    //reviso la longitud

  }
}

const GuardarDescuento = async () => {
  var codigo = $.trim($("#codigo").val());
  var tipo = $("#SlcTpDes").val();
  var desc = parseInt($.trim($("#descuento").val()));
  var lista = $("#SlcLista").val();
  var oficina = $("#SlcOficina").val();
  var clase = $("#SlcClasePed").val();
  var fhini = $("#fecha_ini").val();
  var fhfin = $("#fecha_fin").val();
  var CodigoSAP = $("#txtCodigoSap").val();
  var centro = "";
  var org = $.trim($("#org").val());
  var grupo = $.trim($("#SlcGrupoCliente").val());
  switch (oficina) {
    case '2400':
      centro = 'RQ01';
      break;
    case '2300':
      centro = 'RC01';
      break;
    case '2100':
      centro = 'RM01';
      break;
    case '2200':
      centro = 'RB01';
      break;
    case '1100':
      centro = 'MM01';
      break;
    case '1200':
      centro = 'MC01';
      break;
  }
  const isProdValid = await validarProducto(codigo);
  var registro = Math.round(Math.random() * (1 - 9999999999) + 1);
  if ((desc > 0 && isProdValid > 0) || ArrProd.length > 0) {
    try {
      const data = {
        link: "../models/GestionDescuentos.php",
        op: "I_DES",
        codigo: codigo,
        tipo: tipo,
        desc: desc,
        lista: lista,
        oficina: oficina,
        org: org,
        centro: centro,
        registro: registro,
        fhini: fhini,
        fhfin: fhfin,
        clase: clase,
        CodigoSAP: CodigoSAP,
        grupo: grupo,
        descArr: ArrProd
      };
      const resp = await enviarPeticion(data);
      if (resp == 0) {
        swal("Excelente", "Descuento asignado", "success");
        Limpiar();
      } else {
        swal("Error", "Ocurrio un error al intentar asignar el descuento a uno o varios productos valide: " + data, "error");
      }
    } catch (e) {
      swal("Error", "Ha ocurrido un error interno " + e, "error");
      console.log(e);
    }
  } else {
    swal("Error", "Debe digitar el descuento y un producto válido.", "error");
  }

}

function SubirDescuentosCSV() {
  LoadImg('SUBIENDO INFORMACION...');
  setTimeout(function () {
    $(".table_datos_csv tr:gt(0)").each(function (index, element) {
      var tipo = $("#SlcTpDesPlano").val();
      var fila = $(this);
      var codigo = $.trim(fila.find("td").eq(0).html());
      var desc = $.trim(fila.find("td").eq(1).html());
      var fhini = $.trim(fila.find("td").eq(2).html());
      var fhfin = $.trim(fila.find("td").eq(3).html());
      var clase = $.trim(fila.find("td").eq(4).html());
      var lista = $.trim(fila.find("td").eq(5).html());
      var oficina = $.trim(fila.find("td").eq(6).html());
      var org = $.trim(fila.find("td").eq(7).html());
      var centro = $.trim(fila.find("td").eq(8).html());
      var registro = $.trim(fila.find("td").eq(9).html());
      var CodigoSap = $.trim(fila.find("td").eq(10).html());
      var grupo = $.trim(fila.find("td").eq(11).html());
      var descArr = [];

      $.ajax({
        url: "../models/GestionDescuentos.php",
        global: false,
        type: "POST",
        data: ({
          op: "I_DES",
          codigo: codigo,
          tipo: tipo,
          desc: desc,
          lista: lista,
          oficina: oficina,
          org: org,
          centro: centro,
          registro: registro,
          fhini: fhini,
          fhfin: fhfin,
          clase: clase,
          CodigoSAP: CodigoSap,
          grupo: grupo,
          descArr: descArr
        }),
        dataType: "html",
        async: false,
        beforeSend: function () {

        },
        success: function (data) {
          if (data == 0) {
            fila.find("td").eq(12).css("background-color", "green");
            fila.find("td").eq(12).html('OK');
          } else {
            fila.find("td").eq(12).css("background-color", "red");
            fila.find("td").eq(12).html(data);
          }
        }
      }).always(function (data) {}); //$.ajax

    }); //$(".table
    UnloadImg();
    swal('Proceso finalizado!', 'Se ha procesado todo el archivo', 'info'); // */
  }, 2000);

}

function LimpiarDescuentosCSV() {
  $("#tabla_csv").html("");
  $("#csv").val("");
}

function Limpiar() {
  $("#codigo").val("");
  $("#descuento").val("");
  $("#txtCodigoSap").val("");
  $("#txtCliente").val("");
  ArrProd = [];
  $("#txtProductosArray").html('');
  $("#dataTable tbody").empty();
  GruposClientes();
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
$(function () {
  $("#btn-sel-multiple").click(() => {
    $("#modalMultiple").modal('show');
  });
  $("#btn-close").click(() => {
    ArrProd = [];
    $("#txtProductosArray").html('');
    $("#modalMultiple").modal('hide');
    $('#dataTable tbody').empty();
  });
  $("#btn-clean").click(() => {
    $('#dataTable tbody').empty();
  });
  $("#btn-tomar").click(() => {
    tomarProductosPP();
  });

  $('#btn-paste').on('click', async function () {
    try {
      const clipboardText = await navigator.clipboard.readText();
      const rows = clipboardText.trim().split('\n');
      const isValid = rows.every(row => row.split('\t').length === 2);
      if (!isValid) {
        swal('Oops!', 'El contenido del portapapeles debe tener dos columnas.', 'error');
        return;
      }
      $('#dataTable tbody').empty();
      rows.forEach(async row => {
        const [codigo, pcj] = row.trim().split('\t');
        const isInteger = Number.isInteger(Number(pcj)) && Number(pcj) > 0;

        if (isInteger) {
          const status = await validarProducto(codigo);
          if (status > 0) {
            $('#dataTable tbody').append(`<tr><td>${codigo}</td><td>${pcj}</td></tr>`);
          }
        }
      });
    } catch (err) {
      console.error('Error al leer el portapapeles: ', err);
    }
  });


  LoadArrayCli();
  $("#consultar_historial").click(function () {
    consultarHistorial();
  });
  GruposClientes();
  $("#SlcGrupoCliente").change(function () {
    if ($(this).val() != '*') {
      $("#txtCliente,#txtCodigoSap").val('');
      $("#txtCliente,#txtCodigoSap").attr('disabled', true)
    } else {
      $("#txtCliente,#txtCodigoSap").val('');
      $("#txtCliente,#txtCodigoSap").attr('disabled', false)
    }
  });
  $('#audi_cliente').autocomplete({
    source: function (request, response) {
      Arr_cli = ArrCli;
      valor = $.trim($("#audi_cliente").val());
      if (validarSiNumero(valor) == 1) {
        Arr_cli = FiltrarCli(valor, Arr_cli, 1);
      } else {
        div_cadena = valor;
        div_cadena = div_cadena.split(" ");
        for (var x = 0; x < div_cadena.length; x++) {
          expr = $.trim(div_cadena[x]);
          Arr_cli = FiltrarCli(expr, Arr_cli, 2);
        }
      }
      response(Arr_cli.slice(0, 10));
    },
    minLength: 2,
    select: function (event, ui) {
      $('#audi_codigo_sap_cliente').val(ui.item.codigo_sap);
    }
  });

  $('#audi_material').autocomplete({
    source: function (request, response) {
      $.ajax({
        type: "POST",
        url: "../models/GestionDescuentos.php",
        dataType: "json",
        data: {
          op: "S_MATERIAL",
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
    select: function (event, ui) {
      $('#audi_codigo_material').val(ui.item.codigo_material);
    }
  });

  $("#audi_material").keyup(function () {
    let valor = $.trim($(this).val());
    if (valor.length == 0) {
      $("#audi_codigo_material").val("");
    }
  });

  $("#audi_cliente").keyup(function () {
    let valor = $.trim($(this).val());
    if (valor.length == 0) {
      $("#audi_codigo_sap_cliente").val("");
    }
  });


  $("#SlcOficinaLista,#SlcOficina,#audi_oficinas").html(OficinasVentas('S'));
  $("#nuevo").click(function () {
    $("#tabla_csv").html("");
    $("#csv").val('');
  });
  //Filtro de busqueda
  $('#txtCliente').autocomplete({
    source: function (request, response) {
      Arr_cli = ArrCli;
      valor = $.trim($("#txtCliente").val());
      if (validarSiNumero(valor) == 1) {
        Arr_cli = FiltrarCli(valor, Arr_cli, 1);
      } else {
        div_cadena = valor;
        div_cadena = div_cadena.split(" ");
        for (var x = 0; x < div_cadena.length; x++) {
          expr = $.trim(div_cadena[x]);
          Arr_cli = FiltrarCli(expr, Arr_cli, 2);
        }
      }
      response(Arr_cli.slice(0, 10));
    },
    minLength: 3,
    search: function () {},
    open: function () {},
    select: function (event, ui) {
      $("#txtCodigoSap").val(ui.item.codigo_sap);
    }
  });

  //fecha
  $('#fecha_ini,#fecha_fin,#fecha_ini_lista,#fecha_fin_lista,#audi_fecha_inicial,#audi_fecha_final').datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  });

  $('#fecha_ini,#fecha_fin,#fecha_ini_lista,#fecha_fin_lista,#audi_fecha_inicial,#audi_fecha_final').datepicker('setDate', new Date()); //
  var listas = "<option value='*' selected>Todas</option>";
  for (var i = 1; i < 100; i++) {
    var ln = (String(i)).length;
    var op = '';
    if (ln == 1) {
      op = '0' + String(i);
    } else {
      op = i;
    }
    listas += '<option value="' + op + '">' + op + '</option>';
  }
  $("#SlcLista").html(listas);

  //change
  $("#csv").change(function (e) {
    var ext = $("#csv").val().split(".").pop().toLowerCase();
    $("#tabla_csv").html("");
    if ($.inArray(ext, ["csv"]) == -1) {
      alert('Solo se permiten archivos CSV');
      $("#csv").val('');

      return false;
    }
    //
    if (e.target.files != undefined) {

      var reader = new FileReader();

      reader.onload = function (e) {
        var csvval = e.target.result.split("\n");
        $("#tabla_csv").html("");
        var tabla = ` <table border='0' width='100%' align='center' class='form table_datos_csv'>
							  <thead>
								  <tr>
								    <th>CODIGO</th>
									<th>DESCUENTO</th>
									<th>FECHA INICIAL</th>
									<th>FECHA FINAL</th>
									<th>CLASE</th>
									<th>LISTA</th>
									<th>OFICINA</th>
									<th>ORGANIZACION</th>
									<th>CENTRO</th>
									<th>REGISTRO</th>
				                    <th>CLIENTE</th>
    								<th>GRUPO</th>
									<th>NOTIFICACION</th>
								 </tr>
							 </thead>
						 <tbody>`;

        num_grupo = 0;
        des_nom_g = "";
        option_s = "";
        cont_g = 0;
        cont_long_arc = 1;
        array_grupos = "";
        if (parseInt(csvval[0].split(',').length) == 9) { //verifica si la primera fila tien todas las col				 
          for (var i = 0; i < csvval.length; i++) {
            var row = csvval[i];
            //si la cila no esta vacia
            if (row != '') {
              var col = row.split(',');
              //solo agrega las filas que tienen las 6 columnas
              if (col.length == 9) {

                var cont_long_arc = cont_long_arc + 1;
                var centro = "";
                var org = "";
                //alert(col[4]);
                if ($.trim(col[6]) == '2100' || $.trim(col[6]) == '2200' || $.trim(col[6]) == '2300' || $.trim(col[6]) == '2400') {
                  org = "2000";
                  if ($.trim(col[6]) == '2100') {
                    centro = 'RM01';
                  }
                  if ($.trim(col[6]) == '2200') {
                    centro = 'RB01';
                  }
                  if ($.trim(col[6]) == '2300') {
                    centro = 'RC01';
                  }
                  if ($.trim(col[6]) == '2400') {
                    centro = 'RQ01';
                  }
                }
                if ($.trim(col[6]) == '1100' || $.trim(col[6]) == '1200') {
                  org = "1000";
                  if ($.trim(col[6]) == '1100') {
                    centro = 'MM01';
                  }
                  if ($.trim(col[6]) == '1200') {
                    centro = 'MC01';
                  }
                }
                if ($.trim(col[6]) == '*') {
                  org = $.trim($("#org").val());
                  centro = '*';
                }
                reg = Math.round(Math.random() * (1 - 9999999999) + 1);
                reg = VerificarReg(Math.abs(reg), tabla);

                tabla += "<tr class='tp_g" + col[3] + "'>"
                  + "<td>" + col[0] + "</td>"
                  + /*CODIGO    0*/ "<td>" + col[1] + "</td>"
                  + /*DESCUENTO 1*/ "<td>" + col[2] + "</td>"
                  + /*FECHA INI 2*/ "<td>" + col[3] + "</td>"
                  + /*FECHA FIN 3*/ "<td>" + col[4] + "</td>"
                  + /*CLASE     4*/ "<td>" + col[5] + "</td>"
                  + /*LISTA     5*/ "<td>" + col[6] + "</td>"
                  + /*OFICINA   6*/ "<td>" + org + "</td>"
                  + /*ORGANIZACION 7*/ "<td>" + centro + "</td>"
                  + /*CENTRO    8*/ "<td>" + reg + "</td>"
                  + /*REGISTRO 9*/ "<td>" + col[7] + "</td>"
                  + /*CLIENTE   10*/ "<td>" + col[8] + "</td>"
                  + /*GRUPO   11*/ "<td></td>"
                  + /*ERROR 12*/ "</tr>";

              } //if(col.length==7)
              else {
                alert("las columnas de la fila " + i + " no estan completas por favor revise \n  FILA:" + col[0] + "," + col[1] + "," + col[2] + "," + col[3] + "," + col[4]);
                $("#csv").val('');
                return false;
              }
            } //
          } //FOR	

          $("#tabla_csv").html(tabla);
        } else {
          swal('Oops!', 'El archivo CSV debe contener 9 columnas', 'error'); // 
          $("#csv").val('');
          return false;
        }
      }
      reader.readAsText(e.target.files.item(0));

    }
    return false;

  });
});
