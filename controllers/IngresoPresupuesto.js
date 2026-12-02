function LoadImg(texto) {
 const html = `<center>
					<figure><img src="../resources/icons/preloader.gif" class="img-responsive" /></figure>
					<figcaption>${texto}</figcaption>
			   </center>`;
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

function PermisosZonas() {
  var rol = $("#TxtRolId").val();
  var sw = 0;
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/PW-SAP.php",
    async: false,
    dataType: "json",
    error: function (OBJ, ERROR, JQERROR) {},
    beforeSend: function () {},
    data: {
      op: "S_PERMISO_ZONA",
      rol: rol
    },
    success: function (data) {
      if (data.length > 0) {
        sw = 1
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
  return sw;
}

function ZonasVentas() {

  var sw = PermisosZonas();
  var idUsr = $("#TxtIdu").val();
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/PW-SAP.php",
    async: false,
    dataType: "json",
    error: function (OBJ, ERROR, JQERROR) {},
    beforeSend: function () {},
    data: {
      op: "S_ZONAS_VENTA",
      sw: sw,
      idUsr: idUsr
    },
    success: function (data) {

      var zonas = '';
      if (data.length > 0) {
        for (var i = 0; i < data.length; i++) {
          zonas += '<option value="' + data[i].zona + '">' + data[i].zona + ' - ' + data[i].descripcion + '</option>';
        } //for	
      } else {
        zonas = '<option value="999999">NO TIENE ZONA ASIGNADA SOLICITAR AL ADMINISTRADOR</option>';
      }
      $("#txtZonas").html(zonas);
    }
  }).fail(function (data) {
    console.error(data);
  });
}

function BloquearInput() {
  $("#meses").attr("disabled", true);
  $("#ano").attr("disabled", true);
  $("#btn_consultar").attr("disabled", true);
}
//
function DesbloquearInput() {
  $("#meses").attr("disabled", false);
  $("#ano").attr("disabled", false);
  $("#btn_consultar").attr("disabled", false);
}
//
function Calculo(op, vlr) {

  parcial = parseFloat(unformatNum($(".total_page").text()));
  total = parseFloat(unformatNum($(".total_presu").text()));
  switch ($.trim(op)) {
    case "A":
      parcial = parcial + parseFloat(vlr);
      total = total + parseFloat(vlr);
      break;
    case "Q":
      parcial = parcial - parseFloat(vlr);
      total = total - parseFloat(vlr);
      break;
  }
  $(".total_page").text(formatNum(parcial, '$'));
  $(".total_presu").text(formatNum(total, '$'));
}
//
function InsertarFila(ob) {

  var fila = $(ob).parent().parent();
  var cod_sap_cli = fila.find("td").eq(9).html();
  var vlr = fila.find("td").eq(7).find("input").val();
  var cod_sap_ven = fila.find("td").eq(13).html();
  var zona_ventas = fila.find("td").eq(14).html();
  var mes = $("#meses").val();
  var anio = $("#ano").val();
  var organizacion = $("#Organizacion").val();
  var nota = fila.find("td").eq(12).find("textarea").val();
  var zona = $("#txtZonas").val();
  const grupos1 = $.trim(fila.find("td").eq(5).find("span").text());
  const grupos2 = $.trim(fila.find("td").eq(6).find("span").text());


  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    error: function () {
      swal("Error", "Error al enviar los datos!", "error");
      fila.find("td").eq(7).find("input").val('$0');
    },
    beforeSend: function () {
      BloquearInput();
    },

    data: ({
      op: "I_presupuesto",
      codigo_sap_cliente: cod_sap_cli,
      codigo_sap_vendedor: cod_sap_ven,
      usuario_id: $("#TxtIdu").val(),
      mes: mes,
      anio: anio,
      presupuesto: vlr,
      organizacion: organizacion,
      nota: nota,
      zona_ventas: zona_ventas,
      grupos1,
      grupos2
    }),
    dataType: "html",
    async: false,
    success: function (data) { //lert(data);
      if (data > 0) {
        fila.find("td").eq(8).html(data);
        fila.find("td").eq(7).find("input").addClass("Chk_presupuesto");
        fila.find("td").eq(10).html(vlr);
        Calculo('A', vlr);
        DesbloquearInput();
      } else {
        swal("Error", "No se pudo insertar el registro!", "error");
        DesbloquearInput();
        fila.find("td").eq(10).html(0);
      }
    }
  }).always(function (data) {
    console.log(data);
  });
}

//
function ActualizarFila(ob) {

  var fila = $(ob).parent().parent();
  var id_det = $.trim(fila.find("td").eq(8).html());
  var cod_sap_cli = fila.find("td").eq(9).html(); //6
  var vlr = unformatNum(fila.find("td").eq(7).find("input").val()); //
  var vlr_ant = fila.find("td").eq(10).html(); //7
  var cod_sap_ven = fila.find("td").eq(13).html();
  var zona_ventas = fila.find("td").eq(14).html();
  var mes = $("#meses").val();
  var anio = $("#ano").val();
  var organizacion = $("#Organizacion").val();
  var nota = fila.find("td").eq(12).find("textarea").val();
  const grupos1 = $.trim(fila.find("td").eq(5).find("span").text());
  const grupos2 = $.trim(fila.find("td").eq(6).find("span").text());

  if (vlr == "") {
    vlr = 0;
  }
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    data: ({
      op: "U_presupuesto",
      id_det: id_det,
      codigo_sap_cliente: cod_sap_cli,
      zona_ventas: zona_ventas,
      codigo_sap_vendedor: cod_sap_ven,
      usuario_id: $("#TxtIdu").val(),
      mes: mes,
      anio: anio,
      presupuesto: vlr,
      organizacion: organizacion,
      nota: nota,
      grupos1,
      grupos2
    }),
    dataType: "html",
    async: false,
    error: function () {
      swal("Error", "Error al enviar los datos!", "error");
      fila.find("td").eq(7).find("input").val(formatNum(vlr_ant, '$'));
    },
    success: function (data) { //alert(data); return false;

      if (data > 0) {
        fila.find("td").eq(7).find("input").addClass("Chk_presupuesto");
        fila.find("td").eq(10).html(vlr);
        Calculo('Q', vlr_ant);
        Calculo('A', vlr);

      } else {
        swal("Error", "No se puedo actualizar el registro!", "error");
        fila.find("td").eq(7).find("input").val(formatNum(vlr_ant, '$'));
      }
    }
  }).always(function (data) {
    console.log(data);
  });
}
//
function EliminarFila(fila) {

  id_det = fila.find("td").eq(8).html();
  vlr = unformatNum(fila.find("td").eq(7).find("input").val());

  vlr_ant = fila.find("td").eq(8).html();
  if (vlr == "") {
    vlr = 0;
  }

  if (id_det > 0) {

    $.ajax({
      url: "../models/Presupuesto.php",
      global: false,
      type: "POST",
      data: ({
        op: "D_presupuesto",
        id_det: id_det
      }),
      dataType: "html",
      async: false,
      error: function () {
        swal("Error", "Error al enviar los datos!", "error");
        fila.find("td").eq(5).find("input").val(formatNum(vlr_ant, '$'));
      },
      success: function (data) {
        if (data > 0) {
          fila.find("td").eq(5).find("input").removeClass("Chk_presupuesto");
          fila.find("td").eq(6).html("");
          fila.find("td").eq(8).html(0);
          Calculo('Q', vlr_ant);
        } else {
          swal("Error", "No se puedo eliminar el registro!", "error");
          fila.find("td").eq(5).find("input").val(formatNum(vlr_ant, '$'));

        }
      }
    });
  } else {

  }

}
//
function validarAccion(ob) {
  fila = $(ob).parent().parent();
  nota = $.trim($(ob).val());
  id = fila.find("td").eq(8).html();
  vlr = unformatNum(fila.find("td").eq(7).find("input").val());

  if (id > 0) {
    if (vlr == 0 && nota == "") {
      EliminarFila(fila);
    } else {
      ActualizarFila(ob);
    }

  } else {
    if (nota != "") {
      InsertarFila(ob);
    }

  }
}
//
function agregarformato(ob) {
  // verifico si el valor es 0 o si es vacio
  vlr = $(ob).val();
  fila = $(ob).parent().parent();
  //ubico el id de la fila 
  id_det = $.trim(fila.find("td").eq(8).html()); // pos 6
  nota = fila.find("td").eq(12).find("textarea").val();
  if (vlr != "") {

    if (!isNaN(vlr)) {
      // significa que es un numero

      if (vlr > 0) {
        // si es >0 entonces modifico la fila si esta aregada

        if (id_det > 0) {
          ActualizarFila(ob);
        } else {
          InsertarFila(ob);
        }
      } else {
        // si no es mayor que 0 entonces verifico si ya esta fila ha sido agregada
        if (id_det > 0) {
          //significa que esta agregado en la fila
          //verifico si hay nota
          if (nota == "") {
            EliminarFila(fila);
          } else {
            ActualizarFila(ob);
          }

        }
      }

    } else { // es vacio el campo
      if (id_det > 0) {
        //significa que esta agregado en la fila
        if (nota == "") {
          EliminarFila(fila);
        } else {
          ActualizarFila(ob);
        }
      }
      $(ob).val(0);
    }
  } else {

    if (id_det > 0) {
      if (nota == "") {
        EliminarFila(fila);
      } else {
        ActualizarFila(ob);
      }

    }
    $(ob).val(0);
  }

  $(ob).val(formatNum($(ob).val(), '$'));
  return false;
  //VERIFICO SI TIENE LA CLASE 
}
//
function quitarformato(ob) {

  vlr = unformatNum($(ob).val());
  $(ob).val(vlr);
  $(ob).select();
  return false;
}
//ajustado 28-07-2026
function NextFila(ob, e) {
  tecla = $(document.all) ? e.keyCode : e.which; // 2
  fila = $(ob).parent().parent();
  switch (parseInt(tecla)) {
    case 13:
      fila.next().find("td").eq(7).find("input").focus();
      return false;
      break;
    case 40:
      fila.next().find("td").eq(7).find("input").focus();
      return false;
      break;
    case 38:
      fila.prev().find("td").eq(7).find("input").focus();
      return false;
      break;
  }
}
// 
function ListarClientes(pag) {
  var codZona = $("#txtZonas").val();
  var mes = $("#meses").val();
  var anio = $("#ano").val();
  var PagActual = pag;
  $.ajax({
      url: "../models/Presupuesto.php",
      global: false,
      type: "POST",
      data: ({
        op: "s_ListaClientes",
        cod_zona: codZona,
        mes: mes,
        anio: anio,
        pag: pag
      }),
      dataType: "json",
      async: true,
      beforeSend: function () {
        LoadImg('CONSULTANDO INFORMACIÓN...');
        ValidarDate();
      },

      success: function (data) {
        console.log(data)
        if (data.length > 0) {
          sw_d = false;
          cont = 0;
          let tb = `<table width="100%" class="form-new">
						<thead>
							<tr>
								<th>#</th>
								<th>Clientes</th>
								<th>Razón social</th>
								<th>Departamento</th>
								<th>Ciudad</th>
                <th>Grupo 1</th>
                <th>Grupo 2</th>
								<th>Proyectado Ventas</th>
								<th>Cod. Sap</th>
								<th>Nota</th>
								<th>Clasificación</th>
							</tr>
						</thead>
						<tbody>`;

          vlr_parcial = 0;
          paginas_total = 0;
          valor_total = 0;
          let disabled = "";
          if (bl_g) {
            disabled = "readonly";
          }
          data.forEach((d) => {
            tb += `<tr>
                      <td>${d.n_filas}</td><!-- 0-->
                      <td>${d.nombres}</td><!-- 1-->
                      <td>${d.razon_comercial}</td><!-- 2-->
                      <td>${d.departamento}</td><!-- 3-->
                      <td>${d.ciudad}</td><!-- 4-->
                      <td><span class=" p-2">${d.grupo1}</span></td><!-- 5-->
                      <td><span class=" p-2">${d.grupo2}</span></td><!-- 6-->
          
          `
			   switch (d.clasificacion) {
              case 'AA':
					clasificacion = '<span class="badge rounded-pill text-white bg-success">AA</span>';
                break;
              case 'A':
					clasificacion = '<span class="badge rounded-pill text-white bg-primary">A</span>';
                break;
              case 'B':
					clasificacion = '<span class="badge rounded-pill text-white bg-info">B</span>';
                break;
              case 'C':
					clasificacion = '<span class="badge rounded-pill text-white bg-warning">C</span>';
                break;
              case 'D':
					clasificacion = '<span class="badge rounded-pill text-white bg-danger">D</span>';
                break;
              case 'E':
					clasificacion = '<span class="badge rounded-pill text-white bg-danger">E</span>';
                break;
            }

            if (d.id_presupuesto == 0) {
              tb += `<td>
                        <input type="text" ${disabled} 
                            onkeypress="return vnumeros(event)" 
                            class="form-control form-control-sm" 
                            value="$0" 
                            onfocus="quitarformato(this)" 
                            onblur="agregarformato(this)" 
                            onkeyup="NextFila(this, event)" />
                      </td><!-- 7-->`;
            } else {
              tb += `<td>
                        <input type="text" ${disabled}
                            onkeypress="return vnumeros(event)"
                            class="Chk_presupuesto form-control form-control-sm " 
                            value="${formatNum(parseFloat(d.valor_presupuesto), '$')}"
                            onfocus="quitarformato(this)"
                            onblur="agregarformato(this)"
                            onkeyup="NextFila(this, event)" />
                      </td><!-- 7-->`;

            }


            tb += ` <td style="display:none;">${d.id_presupuesto}</td> <!-- 8 -->
                    <td>${d.codigo_sap_cliente}</td> <!-- 9 -->
                    <td style="display:none;">${parseFloat(d.valor_presupuesto)}</td> <!-- 10 -->
                    <td style="display:none;">${parseFloat(d.codigo_sap_cliente)}</td> <!-- 11 -->
                    <td width="20%">
                      <textarea class="form-control form-control-sm alert-warning text-left"
                            onkeypress="return exclusion(event)"
                            onblur="validarAccion(this)">
                        ${d.nota}
                      </textarea>
                    </td> <!-- 12 -->
                    <td style="display:none;">${d.codigo_vendedor}</td> <!-- 13 -->
                    <td style="display:none;">${d.zona_ventas}</td> <!-- 14 -->
                    <td align="center">${clasificacion}</td> <!-- 15 -->
					</tr>`;

            vlr_parcial = vlr_parcial + parseFloat(d.valor_presupuesto);
            paginas_total = d.total_reg;
            valor_total = (d.valor_total);
          }) //for
          tb += `<thead>
                    <tr>
                      <th style="text-align:right" colspan="6">Total por página:</th>
                      <th><div class="total_page">${formatNum(vlr_parcial, '$')}</div></th>
                      <th colspan="2">&nbsp;</th>
                    </tr>
                    <tr>
                      <th style="text-align:right" colspan="6">Total presupuestado:</th>
                      <th><div class="total_presu">${formatNum(valor_total, '$')}</div></th>
                      <th colspan="2">&nbsp;</th>
                    </tr>
				          </thead>
				</table>`;

          $("#result").html(tb);
          //
       let tabla_paginas = `<table class="form" align="center" id="table_paginas" style="cursor:pointer">
							<thead>
								<tr>
									${Array.from({ length: Math.ceil(paginas_total / 20) }, (_, j) => {
										const pageNumber = j + 1;
										const isActive = pageNumber === pag;
										const backgroundColor = isActive ? 'background-color:#69B504;' : '';
										return `<th id="pag${pageNumber}" style="${backgroundColor}" onclick="ListarClientes(${pageNumber});">${pageNumber}</th>`;
									}).join('')}
								</tr>
							</thead>
						</table>`;

          $("#Paginacion").html(tabla_paginas);
        } //data.length
        else {
         $("#result").html(`<div class="alert alert-danger" role="alert">
								<i class="fa-regular fa-face-sad-tear"></i> Sin resultados para las condiciones seleccionadas.
							</div>`);

        }
      }
    }).always(function (data) {
      UnloadImg();
    })
    .fail(function (e) {
      console.error(e)
    })

}
var bl_g = false;

function ValidarDate() {
  m = $("#meses").val();
  a = $("#ano").val();
  sw = false;
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    data: ({
      op: "Validar_fecha_actual",
      m: m,
      a: a
    }),
    dataType: "html",
    async: false,
    success: function (data) {
      // Modificado para siempre permitir la edición del presupuesto
      // independientemente de la fecha actual
      bl_g = false; // Siempre permite edición
      
      // Código original comentado:
      // if (data == "1") {
      //   bl_g = false;
      // } else {
      //   bl_g = true;
      // }
    }
  });
}

$(document).ready(function (e) {
  carga_anios('ano');
  carga_mes('meses');
  //-----------------------------------------
  $("#SlcOficina").html(OficinasVentas('N'));
  $("#SlcOficina").change(function () {
    ZonasVentas()
  });
  ZonasVentas()
  // consulta la informacion
  $("#btn_consultar").click(function () {
    ListarClientes(1);
  });
  $("#meses").change(function () {
    ValidarDate();
  });
  $("#ano").change(function () {
    ValidarDate();
  });

});
