$(function () {
  // Modificado para siempre mostrar los botones de subir presupuesto
  // independientemente del día del mes
  $("#btn_subir").show();
  $("#btn_convenios_subir").show();
  
  // Código original comentado:
  // var fecha = new Date();
  // var DiaActual = fecha.getDate();
  // if (parseInt(DiaActual) >= 1 && parseInt(DiaActual) <= 3) {
  //   $("#btn_subir").show();
  //   $("#btn_convenios_subir").show();
  // } else {
  //   $("#btn_subir").hide();
  //   $("#btn_convenios_subir").hide();
  // }

  $("#oficina").on('change',function(){
    lideresComerciales($(this).val())
  })

  $("#btn_consultar_mes").click(function () {
    ListarCumplimientos(1);
  });
  $("#btn_consultar_anio").click(function () {
    ConsultarAnio();
  });
  $("#btn_limpiar").click(function () {
    $("#result").html('');
  });
  $("#btn_subir").click(function () {
    $("#filename").val('');
    $("#ResultImport").html('');
    $("#totImportado").html('');
    $("#ModalSubirPresupuesto").modal('show');
  });
  $("#btn_convenios_subir").click(function () {
    $("#fileConvenios").val('');
    $("#ResultImportConvenios").html('');
    $("#totImportadoConvenios").html('');
    $("#ModalSubirConvenios").modal('show');
  });
  $("#UpOfiConvenio").on('change', function () {
    $("#totAutorizarConvenios").html('');
    $("#totAutorizarPresupuesto").html('');
    ConsultarConvenios();
  });
  $("#btn_convenios_autorizar").click(function () {
    ConsultarConvenios();
  });

  $("#OficinaVolante").html(OficinasVentas('N'));
  $("#OficinaVolante").change(function () {
    ConsultaMetasoficina();
  })
  $("#btn_modal_meta_volante").click(function () {
    ConsultaMetasoficina();
    $("#ModalMetaVolante").modal('show');
  });
  carga_mes('meses');
  carga_mes_next('UpMes');
  carga_anios('UpAno');
  carga_anios('ano');
  carga_mes('UpMesConvenio');
  carga_anios('UpAnoConvenio');
  lideresComerciales('0');
  //verifico la organizacion de ventas para determinar la oficina
  $("#oficina,#UpOfiConvenio").html(OficinasVentas('S'));

  $("#btn_exportar").click(function () {
    Exportar('result');
  });


  $("#UpOfi").html(OficinasVentas('N'));
  //-------CARQUE DE PRESUPUESTO DE VENTAS-----------------------------------------------------------------------	
  $("#filename").val('');
  $("#filename").change(function (e) {
    var ext = $("input#filename").val().split(".").pop().toLowerCase();
    if ($.inArray(ext, ["csv"]) == -1) {
      alert('Solo se permiten archivos CSV');
      $("#filename").val('');
      return false;
    }
    if (e.target.files != undefined) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var csvval = e.target.result.split("\n");
        var detalle = '';
        var vtotal = 0;
        var ArrayZonas = new Array();
        ArrayZonas = ZonasVentas();


        for (var i = 0; i < csvval.length; i++) { //for 1		
          var row = csvval[i];
          if (row != '') {
            var col = row.split(',');
            vtotal += parseFloat(col[1]);
            if (ArrayZonas.includes(col[0])) {
              detalle += '<tr>'
                + '<td>' + col[0] + '</td>'
                + '<td>' + formatNum(col[1], '$') + '</td>'
                + '</tr>';
            } else {
              swal("Alerta", "No se encontro '" + $.trim(col[0]) + "' esta zona de ventas corrija el archivo e intente nuevamente!", "error");
              $("#ModalSubirPresupuesto").modal('hide');
            }


          }

        } //fin for
        if (detalle != '') {
          var tb = '<table class="form" width="100%" id="tdImportPress">'
            + '<thead>'
            + '<tr>'
            + '<th>Zona</th>'
            + '<th>Valor</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>'
            + detalle
            + '</tbody>'
            + '</table>';
          $("#ResultImport").html(tb);
          $("#totImportado").html('<b>Total : ' + formatNum(vtotal, '$') + '</b>');
        }

      };
      reader.readAsText(e.target.files.item(0));
    }
    return false;
  });
  //--------CARGUE DE CONVENIOS DE CARTERA------------------------------------------------------------------------
  $("#fileConvenios").val('');
  $("#fileConvenios").change(function (e) {
    var ext = $("input#fileConvenios").val().split(".").pop().toLowerCase();
    if ($.inArray(ext, ["csv"]) == -1) {
      alert('Solo se permiten archivos CSV');
      $("#fileConvenios").val('');
      return false;
    }
    if (e.target.files != undefined) {
      var reader = new FileReader();
      reader.onload = function (e) {
        var csvval = e.target.result.split("\n");
        var detalle = '';
        var vtotal = 0;
        for (var i = 0; i < csvval.length; i++) { //for 1		
          var row = csvval[i];
          if (row != '') {
            var col = row.split(',');
            vtotal += parseFloat(col[1]);
            var dato = ConsultaPresupuesto($.trim(col[0]));
            var razon = '';
            var valor = '';
            var id = 0;
            var color = '';
            if (dato != '' && dato != null) {
              razon = dato[0].razon_comercial;
              valor = dato[0].valor;
              id = dato[0].id;
            }
            if (id == 0) {
              color = 'style="background-color: #F88D8F;"';
            }
            detalle += '<tr ' + color + '>'
              + '<td>' + col[0] + '</td>'
              + '<td>' + formatNum(col[1], '$') + '</td>'
              + '<td>' + razon + '</td>'
              + '<td>' + formatNum(valor) + '</td>'
              + '</tr>';
            console.log(dato);
          }

        } //fin for
        if (detalle != '') {
          var tb = '<table class="form" width="100%" id="tdImportConvenio">'
            + '<thead>'
            + '<tr>'
            + '<th>Código SAP</th>'
            + '<th>Valor Convenio</th>'
            + '<th>Nombres</th>'
            + '<th>Valor Presupuesto</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>'
            + detalle
            + '</tbody>'
            + '</table>';
          $("#ResultImportConvenios").html(tb);
          $("#totImportadoConvenios").html('<b>Total : ' + formatNum(vtotal, '$') + '</b>');
        }

      };
      reader.readAsText(e.target.files.item(0));
    }
    return false;
  });
  //--Control de autorizacion solo Administradores y gerencia administrativa 
  const rol = $("#TxtRol").val();
  const rolesPermitidos = ['1', '18','73'];

  if (rolesPermitidos.includes(rol)) {
    $("#btnAutorizarTodo").show();
    $("#btnAutorizarMarcado").show();
  } else {
    $("#btnAutorizarTodo").hide();
    $("#btnAutorizarMarcado").hide();
  }


  //Nuevo codigo para el filtro de nuevas condiciones de cartera
  var cond = $("#SlcCond").val();
  if (cond == 1) {
    $(".opc2").hide();
  } else {
    $(".opc1").hide();
  }
  $("#SlcCond").change(function () {
    if ($(this).val() == 1) {
      $("#fhIni, #fhFin").attr('disabled', false);
    } else {
      $("#fhIni, #fhFin").attr('disabled', true);
    }
  });
  $("#fhIni,#fhFin").val(FechaActual2());
  $("#fhIni,#fhFin").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'yy-mm-dd',
    width: 100,
    heigth: 100
  });

  grupos(1);
  grupos(2);
  
});

const  grupos =async (grupo)=>{

   try {
      const resp = await enviarPeticion({
        link : '../models/Presupuesto.php',
        op:'grupo',
        grupo
      })
      let id = ''
      console.log({
         resp 
      })
      if(resp.length>0){
         p=`<option value="">Todos</option>`

          resp.forEach(element => {
            switch(grupo){
              case 1:
                   p+=`<option value="${element.grupo}">${element.grupo}-${element.descripcion}</option>`
                   id='grupos1'
              break;
              case 2:
                   p+=`<option value="${element.grupo2}">${element.grupo2}-${element.descripcion}</option>`
                   id='grupos2'
              break;
            }
            
         });
         
         $("#"+id).html(p)
      }
   } catch (error) {
    console.error({
      error
    })
   }
}

function ZonasVentas() {
  var datos = new Array();
  $.ajax({
    type: "POST",
    url: "../models/Presupuesto.php",
    async: false,
    dataType: "json",
    beforeSend: function () {},
    data: {
      op: "S_ZONAS_VENTA",
      sw: 1,
      idUsr: 0,
      oficina: $("#TxtOrg").val()
    },
    success: function (data) {
      ArrProd = [];
      for (var i = 0; i < data.length; i++) {
        d = data[i];
        datos.push(d.zona);
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
  return datos;
}
//

function ConsultaMetasoficina() {
  var oficina = $("#OficinaVolante").val();
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    error: function () {},
    beforeSend: function () {},
    data: ({
      op: "S_META_VOLANTE_OFICINA",
      oficina: oficina
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      console.log(data);
      $("#txtpcj1").val(parseInt(data[0].META1));
      $("#txtpcj2").val(parseInt(data[0].META2));
      $("#txtpcj3").val(parseInt(data[0].META3));

    }
  });
}

function ConsultaPresupuesto(codigo) {
  var datos = '';
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    error: function () {},
    beforeSend: function () {},
    data: ({
      op: "s_presupuesto_cartera",
      codigo: codigo,
      mes: $.trim($("#UpMesConvenio").val()),
      anio: $.trim($("#UpAnoConvenio").val()),
      org: $.trim($("#TxtOrg").val())
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      datos = data;
    }
  }).always(function (data) {
    console.log(data);
  });
  return datos;
}

function carga_mes_next(ob) {
  var meses = new Array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');
  var mes_actual = new Date().getMonth() + 1;
  var option = '';
  for (var i = mes_actual; i <= 12; i++) {
    if (mes_actual == i) {
      option += "<option value='" + i + "' selected='selected'>" + meses[i] + " (Actual)</option>";
    } else {
      option += '<option value="' + i + '">' + meses[i] + '</option>';
    }
  }
  $("#" + ob).html(option);
}

//funcion que carga la imagen de "cargando..."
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

function SubirConvenios() {
  var mes = $.trim($("#UpMesConvenio").val());
  var anio = $.trim($("#UpAnoConvenio").val());
  var org = $.trim($("#TxtOrg").val());
  var IdUsr = $.trim($("#TxtIdu").val());
  let codigo = '';
  let valor = 0;
  $("#tdImportConvenio tr:gt(0)").each(function (index, element) {
    codigo = $.trim($(this).find('td').eq(0).html());
    valor = $.trim(unformatNum($(this).find('td').eq(1).html()));
    if (codigo != '' && codigo != 0) {
      $.ajax({
        url: "../models/Presupuesto.php",
        global: false,
        type: "POST",
        error: function () {},
        beforeSend: function () {},
        data: ({
          op: "I_convenios_presupuesto",
          codigo: codigo,
          mes: mes,
          anio: anio,
          org: org,
          valor: valor,
          IdUsr: IdUsr
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          console.log(data);
        }
      }).always(function (data) {
        console.log(data);
      });
    }
  });
  $("#ModalSubirConvenios").modal('hide');
}

function SubirPresupuesto() {
  var mes = $.trim($("#UpMes").val());
  var anio = $.trim($("#UpAno").val());
  var org = $.trim($("#TxtOrg").val());

  $("#tdImportPress tr:gt(0)").each(function (index, element) {
    zona = $.trim($(this).find('td').eq(0).html());
    valor = $.trim(unformatNum($(this).find('td').eq(1).html()));
    if (zona != '' && zona != 0) {
      $.ajax({
        url: "../models/Presupuesto.php",
        global: false,
        type: "POST",
        error: function () {},
        beforeSend: function () {},

        data: ({
          op: "I_asg_presupuesto",
          zona: zona,
          mes: mes,
          anio: anio,
          org: org,
          valor: valor
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          //alert(data);
        }
      });
    }
  });
}


function ListarCumplimientos(pag) {

  var oficina = $("#oficina").val();
  var org = $("#TxtOrg").val();
  var mes = $("#meses").val();
  var anio = $("#ano").val();
  var rol = $("#TxtRol").val();
  var codSap = $("#TxtIdu").val();
  var cond = $("#SlcCond").val();
  var fhIni = $("#fhIni").val();
  var fhFin = $("#fhFin").val();

  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('Consultando datos');
    },
    data: ({
      op: "s_cumplimiento_presupuesto",
      oficina: oficina,
      mes: mes,
      anio: anio,
      pag: pag,
      org: org,
      rol: rol,
      codSap: codSap,
      cond: cond,
      fhFin: fhFin,
      fhIni: fhIni
    }),
    dataType: "json",
    async: true,
    success: function (data) { // console.log(data); return false;


      //aplico filtro de responsable de zona 
      let nuevo_array = data;
      if($("#lideres-comerciales").val()!=''){
         nuevo_array = data.filter(item=> item.responsable_id ==$("#lideres-comerciales").val() )
      }
var agrupado = {};

$.each(nuevo_array, function(i, item) {

    var responsableId = item.responsable_id;

    if (!agrupado[responsableId]) {

        agrupado[responsableId] = {
            responsable_id: responsableId,
            responsable_nombre: item.responsable_nombre,

            meta1: 0,
            meta2: 0,
            meta3: 0,

            p_recaudo: 0,
            c_recaudo: 0,
            c_recaudo_real: 0,

            p_ventas: 0,
            c_ventas: 0,
            c_ventas_1_7: 0,
            c_ventas_8_14: 0,
            c_ventas_15_21: 0,

            p_proyectado: 0,
            devoluciones: 0
        };
    }

    agrupado[responsableId].meta1 += parseFloat(item.meta1) || 0;
    agrupado[responsableId].meta2 += parseFloat(item.meta2) || 0;
    agrupado[responsableId].meta3 += parseFloat(item.meta3) || 0;

    agrupado[responsableId].p_recaudo += parseFloat(item.p_recaudo) || 0;
    agrupado[responsableId].c_recaudo += parseFloat(item.c_recaudo) || 0;
    agrupado[responsableId].c_recaudo_real += parseFloat(item.c_recaudo_real) || 0;

    agrupado[responsableId].p_ventas += parseFloat(item.p_ventas) || 0;
    agrupado[responsableId].c_ventas += parseFloat(item.c_ventas) || 0;
    agrupado[responsableId].c_ventas_1_7 += parseFloat(item.c_ventas_1_7) || 0;
    agrupado[responsableId].c_ventas_8_14 += parseFloat(item.c_ventas_8_14) || 0;
    agrupado[responsableId].c_ventas_15_21 += parseFloat(item.c_ventas_15_21) || 0;

    agrupado[responsableId].p_proyectado += parseFloat(item.p_proyectado) || 0;
    agrupado[responsableId].devoluciones += parseFloat(item.devoluciones) || 0;

});

var resultado = [];

$.each(agrupado, function(id, item) {
    resultado.push(item);
});

console.log({resultado});
      if (nuevo_array.length > 0) {
        let tb = `<table id="TablePresupuesto" class="table">
					<thead>
						<tr>
							<td class="bg-info text-white" colspan="13" align="center"><b>VENTAS</b></td>
							<td class="bg-warning text-white" colspan="3" align="center"><b>DEVOLUCIONES</b></td>
							<td class="bg-success text-white" colspan="6" align="center"><b>CARTERA</b></td>
						</tr>
						<tr>
							<td class="bg-info text-white"><b>ZONA</b></td>
							<td class="bg-info text-white"><b>DESCRIPCION</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>ASIGNADO</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>PROYECTADO</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>VENTAS</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>CUMPLIMIENTO</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>DETALLE</b></td>
							<!-- Metas volantes -->
							<td class="bg-info text-white" data-breakpoints="xs"><b><b>META.VOLANTE.1</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>%CUMPTO</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>META.VOLANTE.2</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>%.CUMPTO</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>META.VOLANTE.3</b></td>
							<td class="bg-info text-white" data-breakpoints="xs"><b>%.CUMPTO</b></td>

							<td class="bg-warning text-white" data-breakpoints="xs"><b>DEVOLUCIONES</b></td>
							<td class="bg-warning text-white" data-breakpoints="xs"><b>%DEVOLUCIONES</b></td>
							<td class="bg-warning text-white" data-breakpoints="xs"><b>DETALLE</b></td>

							<!-- Metas volantes -->
							<td class="bg-success text-white" data-breakpoints="xs"><b>ASIGNADO</b></td>
							<td class="bg-success text-white" data-breakpoints="xs"><b>RECAUDO</b></td>
							<td class="bg-success text-white" data-breakpoints="xs"><b>PENDIENTE</b></td>
							<td class="bg-success text-white" data-breakpoints="xs"><b>CUMPTO</b></td>
							<td class="bg-success text-white" data-breakpoints="xs"><b>CUMPTO.REAL</b></td>
							<td class="bg-success text-white" data-breakpoints="xs"><b>DETALLE</b></td>
						</tr>
					</thead>
					<tbody>`;

        //Variables
        //Presupuesto
        var p_ventas_tot = 0;
        var p_recaudo_tot = 0;
        var p_proyectado_tot = 0;
        //Ventas
        var c_ventas_tot = 0;
        var c_recaudo_tot = 0;
        //Cumplimienti
        var c_recaudo_pcj = 0;
        var c_ventas_pcj = 0;
        //Devoluciones
        var c_devoluciones_tot = 0;
        //-------------------------------

        for (var i = 0; i <= nuevo_array.length - 1; i++) {
          d = nuevo_array[i];
          //Cumplimiento de ventas------------------------------
          var CumpVentas = 0;
          var color_v = '';
          var class_v = '';
          if (parseFloat(d.p_ventas) > 0) {
            CumpVentas = ((d.c_ventas) * 100 / d.p_ventas);
            CumpVentas = Round(CumpVentas, 2);
            if (CumpVentas >= 100) {
              color_v = '<span class="glyphicon glyphicon-chevron-up">' + CumpVentas + '</span>';
              class_v = 'class="alert-success"';
            } else {
              color_v = '<span class="glyphicon glyphicon-chevron-down">' + CumpVentas + '</span>';
              class_v = 'class="alert-danger"';
            }
          } else {
            color_v = '<span class="glyphicon glyphicon-chevron-right">' + CumpVentas + '</span>';
            class_v = 'class="alert-warning"';
          }
          //-----------------------------------------------------
          //Cumplimeinto de cartera 
          var CumpCart = 0;
          var CumpCartReal = 0;
          var color_c = '';
          var color_c_real = '';
          var class_c = '';
          if (parseFloat(d.p_recaudo) > 0) {
            CumpCart = ((d.c_recaudo) * 100 / d.p_recaudo);
            CumpCart = Round(CumpCart, 2);
            if (CumpCart >= 100) {
              color_c = '<span class="glyphicon glyphicon-chevron-up">' + CumpCart + '</span>';
              class_c = 'class="alert-success"';
            } else {
              class_c = 'class="alert-danger"';
              color_c = '<span class="glyphicon glyphicon-chevron-down">' + CumpCart + '</span>';
            }

            //----cumplimiento real--------------------------------------------------------------------------
            CumpCartReal = ((parseFloat(d.p_recaudo) - parseFloat(d.c_recaudo_real)) * 100 / d.p_recaudo);
            CumpCartReal = Round(CumpCartReal, 2);

            if (CumpCartReal >= 100) {
              color_c_real = '<span class="glyphicon glyphicon-chevron-up">' + CumpCartReal + '</span>';
              class_c_real = 'class="alert-success"';
            } else {
              class_c_real = 'class="alert-danger"';
              color_c_real = '<span class="glyphicon glyphicon-chevron-down">' + CumpCartReal + '</span>';
            }
            //-------------------------------------------------------------------------------------------------
          } else {
            color_c = '<span class="glyphicon glyphicon-chevron-right">' + CumpCart + '</span>';
            class_c = 'class="alert-warning"';
            color_c_real = '<span class="glyphicon glyphicon-chevron-right">' + CumpCart + '</span>';
            class_c_real = 'class="alert-warning"';
          }
          if (d.n_cal_p != 'S') {
            p_ventas_tot += parseFloat(d.p_ventas);
            p_recaudo_tot += parseFloat(d.p_recaudo);
            c_ventas_tot += parseFloat(d.c_ventas);
            c_recaudo_tot += parseFloat(d.c_recaudo);
            p_proyectado_tot += parseFloat(d.p_proyectado);
            color_recaudo = '';
            c_devoluciones_tot += parseFloat(d.devoluciones);

          } else {
            color_recaudo = 'class="alert-danger"';
          }

          var cumpto_m1 = 0;
          var cumpto_m2 = 0;
          var cumpto_m3 = 0;

          if ((d.p_ventas * (d.meta1 / 100)) > 0) {
            cumpto_m1 = Round((d.c_ventas_1_7 / (d.p_ventas * (d.meta1 / 100))) * 100, 2)
          }

          if ((d.p_ventas * (d.meta2 / 100)) > 0) {
            cumpto_m2 = Round((d.c_ventas_8_14 / (d.p_ventas * (d.meta2 / 100))) * 100, 2)
          }

          if ((d.p_ventas * (d.meta3 / 100)) > 0) {
            cumpto_m3 = Round((d.c_ventas_15_21 / (d.p_ventas * (d.meta3 / 100))) * 100, 2)
          }

          var meta1 = Math.round((d.p_ventas * (d.meta1 / 100)));
          var meta2 = Math.round((d.p_ventas * (d.meta2 / 100)));
          var meta3 = Math.round((d.p_ventas * (d.meta3 / 100)));
          var pcjDev = 0;
          if ((d.devoluciones * -1) > 0) {
            pcjDev = ((d.devoluciones * -1) / (parseFloat(d.c_ventas) + parseFloat(d.devoluciones * -1))) * 100;
            pcjDev = parseFloat(pcjDev.toFixed(3));
          }

          tb += `<tr>
					<td>${d.zona_ventas}</td>
					<td>${d.zona_descripcion}<br><span class="badge rounded-pill text-white bg-success">${d.responsable_nombre}</span></td>
					<td>${formatNum(d.p_ventas, '$')}</td>
					<td>${formatNum(d.p_proyectado, '$')}</td>
					<td>${formatNum(d.c_ventas, '$')}</td>
					<td ${class_v}>${color_v}</td>
					<td>
						<button class="btn btn-small btn-default" onclick="ListarDetalleCumplimiento('${d.zona_ventas}', 'V')">
							<span class="glyphicon glyphicon-list"></span>
						</button>
					</td>
					<td>${formatNum(meta1, '$')}</td>
					<td>${cumpto_m1}</td>
					<td>${formatNum(meta2, '$')}</td>
					<td>${cumpto_m2}</td>
					<td>${formatNum(meta3, '$')}</td>
					<td>${cumpto_m3}</td>
					<td>${formatNum(d.devoluciones, '$')}</td>
					<td>${pcjDev}%</td>
					<td>
					    <button class="btn btn-small btn-default" onclick="ListarDetalleCumplimiento('${d.zona_ventas}', 'D')">
							<span class="glyphicon glyphicon-list"></span>
						</button>
					</td>
					<td ${color_recaudo}>${formatNum(d.p_recaudo, '$')}</td>
					<td>${formatNum(d.c_recaudo, '$')}</td>
					<td class="alert-info">${formatNum(d.c_recaudo_real, '$')}</td>
					<td ${class_c}>${color_c}</td>
					<td ${class_c_real}>${color_c_real}</td>
					<td>
						<button class="btn btn-small btn-default" onclick="ListarDetalleCumplimiento('${d.zona_ventas}', 'C')">
							<span class="glyphicon glyphicon-list"></span>
						</button>
					</td>
				</tr>`;


        }
        //Porcentaje de cumplimiento total de presupuesto de ventas
        if (c_ventas_tot > 0) {
          if (p_ventas_tot > 0) {
            c_ventas_pcj = (c_ventas_tot * 100) / p_ventas_tot;
            c_ventas_pcj = Round(c_ventas_pcj, 2);
          } else {
            c_ventas_pcj = 0;
          }
        } else {
          c_ventas_pcj = 0;
        }
        //Porcentaje de cumplimiento total de presupuesto de Cartera
        if (c_recaudo_tot > 0) {
          if (p_recaudo_tot > 0) {
            c_recaudo_pcj = (c_recaudo_tot * 100) / p_recaudo_tot;
            c_recaudo_pcj = Round(c_recaudo_pcj, 2);
          } else {
            c_recaudo_pcj = 0;
          }
        } else {
          c_recaudo_pcj = 0;
        }
        var ofi = $("#oficina").val();
        ofi = ofi.substr(0, 2);

        tb += `</tbody>
				<thead>
					<tr>
						<td class="bg-info text-white"></td>
						<td class="bg-info text-white"></td>
						<td class="bg-info text-white"><b>${formatNum(p_ventas_tot, '$')}</b></td>
						<td class="bg-info text-white"><b>${formatNum(p_proyectado_tot, '$')}</b></td>
						<td class="bg-info text-white"><b>${formatNum(c_ventas_tot, '$')}</b></td>
						<td class="bg-info text-white"><b>${c_ventas_pcj}</b></td>
						<td class="bg-info text-white">
							<button class="btn btn-small btn-default" onclick="ListarDetalleCumplimiento('${ofi}', 'V')">
								<span class="glyphicon glyphicon-list"></span>
							</button>
						</td>
						<td class="bg-info text-white"></td>
<td class="bg-info text-white"></td>
						<td class="bg-info text-white"></td>
						<td class="bg-info text-white"></td>
						<td class="bg-info text-white"></td>
						<td class="bg-info text-white"></td>
						<td class="bg-warning text-white"></td>
						<td class="bg-warning text-white"><b>${formatNum(c_devoluciones_tot,'$')}</b></td>
						<td class="bg-warning text-white">
							<button class="btn btn-small btn-default" onclick="ListarDetalleCumplimiento('${ofi}', 'D')">
								<span class="glyphicon glyphicon-list"></span>
							</button>
						</td>
						<td class="bg-success text-white"><b>${formatNum(p_recaudo_tot, '$')}</b></td>
						<td class="bg-success text-white"><b>${formatNum(c_recaudo_tot, '$')}</b></td>
						<td class="bg-success text-white"></td>
						<td class="bg-success text-white"><b>${c_recaudo_pcj}</b></td>
						<td class="bg-success text-white"></td>
						<td class="bg-success text-white">
							<button class="btn btn-small btn-default" onclick="ListarDetalleCumplimiento('${ofi}', 'C')">
								<span class="glyphicon glyphicon-list"></span>
							</button>
						</td>
					</tr>
				</thead>
				</table>`;


        $("#result").html(tb);

      } else {
        swal("Alerta", "No se encontraron registros!", "error");
      }
      UnloadImg();
    } // data
  }).always(function (data) {
    //console.log(data);
  });
}

function CumplimientoVentasTotal() {
  var mes = $("#meses").val();
  var ano = $("#ano").val();
  var org = $("#TxtOrg").val();
  var zona = $("#oficina").val().substring(0, 2);
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('Consultando datos');
    },
    data: ({
      op: "s_cumplimiento_presupuesto_detalle_cliente",
      mes: mes,
      ano: ano,
      org: org,
      zona: zona
    }),
    dataType: "json",
    async: true,
    success: function (data) {
      var cabecera = {
        codigo_sap: 'CODIGO',
        nombres: 'NOMBRES',
        razon_comercial: 'RAZON',
        zona_ventas: 'ZONA',
        zona_descripcion: 'ZONA DESCRIPCION',
        fecha: 'FECHA',
        numero: 'NUMERO',
        valor: 'VALOR'
      };
      var items = data;
      var hoy = new Date();
      var fecha = hoy.getDay() + '-' + (hoy.getMonth() + 1) + '-' + hoy.getFullYear() + '-'
        + hoy.getHours() + '_' + hoy.getMinutes() + '_' + hoy.getSeconds();

      var nombre = 'detalle_ventas_' + fecha;
      exportCSVFile(cabecera, items, nombre);
    }
  }).always(function (data) {
    console.log(data);
    UnloadImg();
  });
}
/******************************************************************************************************/

function convertToCSV(objArray) {
  const array = typeof objArray != "object" ? JSON.parse(objArray) : objArray;
  let str = "";

  for (let i = 0; i < array.length; i++) {
    let line = "";
    for (let index in array[i]) {
      if (line != "") line += ",";
      line += array[i][index];
    }
    str += line + "\r\n";
  }
  return str;
}

function exportCSVFile(headers, items, fileName) {
  if (headers) {
    items.unshift(headers);
  }
  const jsonObject = JSON.stringify(items);
  const csv = convertToCSV(jsonObject);
  const exportName = fileName + ".csv" || "export.csv";
  const blob = new Blob([csv], {
    type: "text/csv;charset=utf-8;"
  });
  if (navigator.msSaveBlob) {
    navigator.msSaveBlob(blob, exportName);
  } else {
    const link = document.createElement("a");
    if (link.download !== undefined) {
      const url = URL.createObjectURL(blob);
      link.setAttribute("href", url);
      link.setAttribute("download", exportName);
      link.style.visibility = "hidden";
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }
  }
}

/******************************************************************************************************/


function ListarDetalleCumplimiento(zona, tipo) {
  let org = $("#TxtOrg").val();
  let mes = $("#meses").val();
  let ano = $("#ano").val();
  let titulo = '';
  switch (tipo) {
    case 'V':
      titulo = 'DETALLE DE VENTAS';
      break;
    case 'C':
      titulo = 'DETALLE DE CARTERA';
      break;
    case 'D':
      titulo = 'DETALLE DE DEVOLUCIONES';
      break;
  }
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('Consultando datos');
    },
    data: ({
      op: "s_detalle_cumplimiento_ventas",
      mes: mes,
      ano: ano,
      org: org,
      zona: zona,
      tipo: tipo
    }),
    dataType: "json",
    async: true,
    success: function (data) {
      if (data != '' && data != null) {
        var tb = `<table id="TablePresupuestoDetalle" class="table">
					<thead>
						<tr>
							<th>Zona</th>
							<th>Descripción</th>
							<th data-breakpoints="xs">Codigo</th>
							<th data-breakpoints="xs">Cliente</th>
							<th data-breakpoints="xs">Fecha</th>
							<th data-breakpoints="xs">Documento</th>
							<th data-breakpoints="xs">Valor</th>
						</tr>
					</thead>
					<tbody>`;

        for (var i = 0; i < data.length; i++) {
          var d = data[i];
          tb += `<tr>
					<td>${d.zona_ventas}</td>
					<td>${d.zona_descripcion}</td>
					<td>${d.codigo_sap}</td>
					<td>${d.cliente}</td>
					<td>${d.fecha}</td>
					<td>${d.numero}</td>
					<td>${formatNum(d.valor, '$')}</td>
				</tr>`;
        }

        tb += `</tbody></table>`;

        $("#DetalleVentas").html(tb);

      } else {
        $("#DetalleVentas").html(`<div class="alert alert-danger" role="alert">
									<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
									<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
								</div>`);

      }
      $("#TitleDetallePresupuesto").html(titulo);
      $("#ModalDetallePresupuesto").modal("show");
      UnloadImg();
    }
  }).always(function (data) {
    console.log(data);
  });
}

function ConsultarAnio() {
  var org = $.trim($("#TxtOrg").val());
  var anio = $.trim($("#ano").val());
  var anio_ant = parseInt($.trim($("#ano").val())) - 1;
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('Consultando datos');
    },
    data: ({
      op: "s_cumplimiento_presupuesto_anio",
      anio: $.trim($("#ano").val()),
      org: org
    }),
    dataType: "json",
    async: true,

    success: function (data) {
      var ofcMonteria = '';
      var ofcCartagena = '';
      var ofcMedellin = '';
      var ofcBogota = '';
      var ofcCali = '';
      var ofcQuilla = '';
      //variaciones
      var var_mon = 0;
      var var_car = 0;
      var var_med = 0;
      var var_bog = 0;
      var var_cal = 0;
      var var_quilla = 0;
      //--------------------------------
      var vtotal_ant_mon = 0;
      var vtotal_ant_car = 0;
      var vtotal_mon = 0;
      var vtotal_car = 0;
      var vtotal_quilla = 0;

      var vtotal_ant_med = 0;
      var vtotal_ant_bog = 0;
      var vtotal_ant_cal = 0;
      var vtotal_ant_quilla = 0;
      var vtotal_med = 0;
      var vtotal_bog = 0;
      var vtotal_cal = 0;
      var vtotal_quilla = 0;
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {
          var d = data[i];
          if (org == '1000') {
            if (d.oficina_ventas == '1100') {
              ofcMonteria += '<tr>'
                + '<td>' + d.mes_desc + '</td>'
                + '<td>' + formatNum(d.valor_anterior, '$') + '</td>'
                + '<td>' + formatNum(d.valor, '$') + '</td>'
                + '<td>' + Round(d.variacion, 2) + '</td>'
                + '</tr>';
              vtotal_mon += parseFloat(d.valor);
              vtotal_ant_mon += parseFloat(d.valor_anterior);
            } else {
              ofcCartagena += '<tr>'
                + '<td>' + d.mes_desc + '</td>'
                + '<td>' + formatNum(d.valor_anterior, '$') + '</td>'
                + '<td>' + formatNum(d.valor, '$') + '</td>'
                + '<td>' + Round(d.variacion, 2) + '</td>'
                + '</tr>';
              vtotal_car += parseFloat(d.valor);
              vtotal_ant_car += parseFloat(d.valor_anterior);
            }
          } else {
            if (d.oficina_ventas == '2100') {
              ofcMedellin += '<tr>'
                + '<td>' + d.mes_desc + '</td>'
                + '<td>' + formatNum(d.valor_anterior, '$') + '</td>'
                + '<td>' + formatNum(d.valor, '$') + '</td>'
                + '<td>' + Round(d.variacion, 2) + '</td>'
                + '</tr>';
              vtotal_med += parseFloat(d.valor);
              vtotal_ant_med += parseFloat(d.valor_anterior);
            } else if (d.oficina_ventas == '2200') {
              ofcBogota += '<tr>'
                + '<td>' + d.mes_desc + '</td>'
                + '<td>' + formatNum(d.valor_anterior, '$') + '</td>'
                + '<td>' + formatNum(d.valor, '$') + '</td>'
                + '<td>' + Round(d.variacion, 2) + '</td>'
                + '</tr>';
              vtotal_bog += parseFloat(d.valor);
              vtotal_ant_bog += parseFloat(d.valor_anterior);
            } else if (d.oficina_ventas == '2300') {
              ofcCali += '<tr>'
                + '<td>' + d.mes_desc + '</td>'
                + '<td>' + formatNum(d.valor_anterior, '$') + '</td>'
                + '<td>' + formatNum(d.valor, '$') + '</td>'
                + '<td>' + Round(d.variacion, 2) + '</td>'
                + '</tr>';
              vtotal_cal += parseFloat(d.valor);
              vtotal_ant_cal += parseFloat(d.valor_anterior);
            } else if (d.oficina_ventas == '2400') {
              ofcQuilla += '<tr>'
                + '<td>' + d.mes_desc + '</td>'
                + '<td>' + formatNum(d.valor_anterior, '$') + '</td>'
                + '<td>' + formatNum(d.valor, '$') + '</td>'
                + '<td>' + Round(d.variacion, 2) + '</td>'
                + '</tr>';
              vtotal_quilla += parseFloat(d.valor);
              vtotal_ant_quilla += parseFloat(d.valor_anterior);
            }
          }
        } //fin for

        if (org == '1000') {
          var_mon = Round((parseFloat(vtotal_mon) / parseFloat(vtotal_ant_mon)) - 1, 2);
          var_car = Round((parseFloat(vtotal_car) / parseFloat(vtotal_ant_car)) - 1, 2);
          var panel = '<div class="container-fluid">'
            + '<div class="row">'
            + '<div class="col-lg-6">'
            + '<div class="panel panel-info">'
            + '<div class="panel-heading">OFICINA MONTERIA</div>'
            + '<table class="form" width="100%">'
            + '<thead>'
            + '<tr>'
            + '<th>MES</th>'
            + '<th>VALOR AÑO ' + anio_ant + '</th>'
            + '<th>VALOR AÑO ' + anio + '</th>'
            + '<th>VARIACIÓN</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>' + ofcMonteria + '</tbody>'
            + '<thead>'
            + '<tr>'
            + '<th>TOTALES</th>'
            + '<th>' + formatNum(vtotal_ant_mon, '$') + '</th>'
            + '<th>' + formatNum(vtotal_mon, '$') + '</th>'
            + '<th>' + var_mon + '</th>'
            + '</tr>'
            + '</thead>'
            + '</table>'
            + '</div>'
            + '</div>'
            + '<div class="col-lg-6">'
            + '<div class="panel panel-info">'
            + '<div class="panel-heading">OFICINA CARTAGENA</div>'
            + '<table class="form" width="100%">'
            + '<thead>'
            + '<tr>'
            + '<th>MES</th>'
            + '<th>VALOR AÑO ' + anio_ant + '</th>'
            + '<th>VALOR AÑO ' + anio + '</th>'
            + '<th>VARIACIÓN</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>' + ofcCartagena + '</tbody>'
            + '<thead>'
            + '<tr>'
            + '<th>TOTALES</th>'
            + '<th>' + formatNum(vtotal_ant_car, '$') + '</th>'
            + '<th>' + formatNum(vtotal_car, '$') + '</th>'
            + '<th>' + var_car + '</th>'
            + '</tr>'
            + '</thead>'
            + '</table>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>';
        } else {
          var_med = Round((parseFloat(vtotal_med) / parseFloat(vtotal_ant_med)) - 1, 2);
          var_bog = Round((parseFloat(vtotal_bog) / parseFloat(vtotal_ant_bog)) - 1, 2);
          var_cal = Round((parseFloat(vtotal_cal) / parseFloat(vtotal_ant_cal)) - 1, 2);
          var_quilla = Round((parseFloat(vtotal_quilla) / parseFloat(vtotal_ant_quilla)) - 1, 2);
          var panel = '<div class="container-fluid">'
            + '<div class="row">'
            + '<div class="col-lg-6">'
            + '<div class="panel panel-info">'
            + '<div class="panel-heading">OFICINA MEDELLIN</div>'
            + '<table class="form" width="100%">'
            + '<thead>'
            + '<tr>'
            + '<th>MES</th>'
            + '<th>VALOR AÑO ' + anio_ant + '</th>'
            + '<th>VALOR AÑO ' + anio + '</th>'
            + '<th>VARIACIÓN</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>' + ofcMedellin + '</tbody>'
            + '<thead>'
            + '<tr>'
            + '<th>TOTALES</th>'
            + '<th>' + formatNum(vtotal_ant_med, '$') + '</th>'
            + '<th>' + formatNum(vtotal_med, '$') + '</th>'
            + '<th>' + var_med + '</th>'
            + '</tr>'
            + '</thead>'
            + '</table>'
            + '</div>'
            + '</div>'
            + '<div class="col-lg-6">'
            + '<div class="panel panel-info">'
            + '<div class="panel-heading">OFICINA BOGOTA</div>'
            + '<table class="form" width="100%">'
            + '<thead>'
            + '<tr>'
            + '<th>MES</th>'
            + '<th>VALOR AÑO ' + anio_ant + '</th>'
            + '<th>VALOR AÑO ' + anio + '</th>'
            + '<th>VARIACIÓN</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>' + ofcBogota + '</tbody>'
            + '<thead>'
            + '<tr>'
            + '<th>TOTALES</th>'
            + '<th>' + formatNum(vtotal_ant_bog, '$') + '</th>'
            + '<th>' + formatNum(vtotal_bog, '$') + '</th>'
            + '<th>' + var_bog + '</th>'
            + '</tr>'
            + '</thead>'
            + '</table>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '<div class="row">'
            + '<div class="col-lg-6">'
            + '<div class="panel panel-info">'
            + '<div class="panel-heading">OFICINA CALI</div>'
            + '<table class="form" width="100%">'
            + '<thead>'
            + '<tr>'
            + '<th>MES</th>'
            + '<th>VALOR AÑO ' + anio_ant + '</th>'
            + '<th>VALOR AÑO ' + anio + '</th>'
            + '<th>VARIACIÓN</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>' + ofcCali + '</tbody>'
            + '<thead>'
            + '<tr>'
            + '<th>TOTALES</th>'
            + '<th>' + formatNum(vtotal_ant_cal, '$') + '</th>'
            + '<th>' + formatNum(vtotal_cal, '$') + '</th>'
            + '<th>' + var_cal + '</th>'
            + '</tr>'
            + '</thead>'
            + '</table>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '<div class="row">'
            + '<div class="col-lg-6">'
            + '<div class="panel panel-info">'
            + '<div class="panel-heading">OFICINA BARRAQUILLA</div>'
            + '<table class="form" width="100%">'
            + '<thead>'
            + '<tr>'
            + '<th>MES</th>'
            + '<th>VALOR AÑO ' + anio_ant + '</th>'
            + '<th>VALOR AÑO ' + anio + '</th>'
            + '<th>VARIACIÓN</th>'
            + '</tr>'
            + '</thead>'
            + '<tbody>' + ofcQuilla + '</tbody>'
            + '<thead>'
            + '<tr>'
            + '<th>TOTALES</th>'
            + '<th>' + formatNum(vtotal_ant_quilla, '$') + '</th>'
            + '<th>' + formatNum(vtotal_quilla, '$') + '</th>'
            + '<th>' + var_quilla + '</th>'
            + '</tr>'
            + '</thead>'
            + '</table>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>'
            + '</div>';

        }
        $("#result").html(panel);
      } else {
        swal("Alerta", "No se encontraron registros!", "error");
      }
      UnloadImg();
    } // data
  }).always(function (data) {
    console.log(data);
  });
}

function ConsultarConvenios() {
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('Consultando datos');
    },
    data: ({
      op: "S_convenios_presupuesto",
      oficina: $("#UpOfiConvenio").val()
    }),
    dataType: "json",
    async: true,
    success: function (data) {
      if (data != '' && data != null) {
        var tb = '<table id="TableConveniosDetalle" class="table">'
          + '<thead>'
          + '<tr>'
          + '<th>CODIGO</th>'
          + '<th>RAZÓN</th>'
          + '<th>CONVENIO</th>'
          + '<th>PRESUPUESTO</th>'
          + '<th>SOLICITA</th>'
          + '<th colspan="2">ESTADO</th>'
          + '</tr>'
          + '</thead>'
          + '<tbody>';
        for (var i = 0; i <= data.length - 1; i++) {
          d = data[i];
          var status = '';
          var chk = '';
          if (d.ESTADO == 'E') {
            status = '<span class="glyphicon glyphicon-asterisk alert-danger"></span>';
          } else {
            status = '<span class="glyphicon glyphicon-asterisk alert-success"></span>';
            chk = 'checked disabled'
          }
          tb += '<tr>'
            + '<td>' + d.CODIGO_SAP + '</td>'
            + '<td>' + d.NOMBRES + '</td>'
            + '<td>' + formatNum(d.VALOR_CONVENIO, '$') + '</td>'
            + '<td>' + formatNum(d.VALOR_PRESUPUESTO, '$') + '</td>'
            + '<td>' + d.USUARIO + '</td>'
            + '<td>' + status + '</td>'
            + '<td align="center"><input type="checkbox" aria-label="..." ' + chk + '></td>'
            + '<td style="display:none;">' + d.ID + '</td>'
            + '<td style="display:none;">' + d.ESTADO + '</td>'
            + '</tr>';
        }
        tb += '</tbody>'
          + '</table>';
        $("#ResultConvenios").html(tb);

      } else {
        $("#ResultConvenios").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
          + '</div>');
      }
      $("#ModalAutorizarConvenios").modal("show");
      UnloadImg();
    }
  }).always(function (data) {
    console.log(data);
  });
}

function AutorizarConvenios(opc) {
  var datos = Array();
  if (opc == 'T') { //Autorizar todo
    $("#TableConveniosDetalle tr:gt(0)").each(function (index, element) {
      var id = $.trim($(this).find('td').eq(7).html());
      datos.push(id);
    });
  } else { //Autorizar seleccionados
    $("#TableConveniosDetalle tr:gt(0)").each(function (index, element) {
      var id = $.trim($(this).find('td').eq(7).html());
      var status = $.trim($(this).find('td').eq(8).html());
      var chk = $.trim($(this).find('td').eq(6).find('input').is(':checked'));
      if (status == 'E' && chk == 'true') {
        datos.push(id);
      }
    });
  }
  if (datos.length > 0) {
    $.ajax({
      url: "../models/Presupuesto.php",
      global: false,
      type: "POST",
      beforeSend: function () {
        LoadImg('Actualizando datos');
      },
      data: ({
        op: "U_convenios_presupuesto",
        datos: datos
      }),
      dataType: "html",
      async: true,
      success: function (data) {
        swal('Excelente', 'Datos actualizados : ' + data, 'success');
      }
    }).always(function (data) {
      console.log(data);
      UnloadImg();
    });
  } else {
    swal('Oops', 'No hay seleccion que actualizar.', 'warning');
  }
}

function DetalleCarteraAsigando() {
  //
  var mes = $("#meses").val();
  var ano = $("#ano").val();
  var org = $("#TxtOrg").val();
  var zona = $("#oficina").val().substring(0, 2);
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      LoadImg('Consultando datos');
    },
    data: ({
      op: "s_detalle_cartera_asignado",
      mes: mes,
      ano: ano,
      zona: zona
    }),
    dataType: "json",
    async: true,
    success: function (data) {
      var cabecera = {
        anio: 'ANIO',
        mes: 'MES',
        codigo_sap: 'CODIGO',
        nombres: 'NOMBRES',
        razon_comercial: 'RAZON',
        zona_ventas: 'ZONA',
        zona_descripcion: 'ZONA DESCRIPCION',
        valor: 'VALOR'
      };
      var items = data;
      var hoy = new Date();
      var fecha = hoy.getDay() + '-' + (hoy.getMonth() + 1) + '-' + hoy.getFullYear() + '-'
        + hoy.getHours() + '_' + hoy.getMinutes() + '_' + hoy.getSeconds();

      var nombre = 'detalle_cartera_' + fecha;
      exportCSVFile(cabecera, items, nombre);
    }
  }).always(function (data) {
    console.log(data);
    UnloadImg();
  });
}


function GuardarParticipacionVolante() {
  var pcj1 = $("#txtpcj1").val();
  var pcj2 = $("#txtpcj2").val();
  var pcj3 = $("#txtpcj3").val();
  var oficina = $("#OficinaVolante").val();

  var rol = $.trim($("#TxtRol").val());

  if (rol == 3 || rol == 1) {
    if (pcj1 > 0 && pcj2 > 0 && pcj3 > 0) {
      $.ajax({
        url: "../models/Presupuesto.php",
        global: false,
        type: "POST",
        beforeSend: function () {
          LoadImg('Consultando datos');
        },
        data: ({
          op: "U_META_VOLANTE_OFICINA",
          pcj1: pcj1,
          pcj2: pcj2,
          pcj3: pcj3,
          oficina: oficina
        }),
        dataType: "json",
        async: true,
        success: function (data) {
          if (!data.error) {
            swal('Excelente', data.mensaje, 'success');
          } else {
            swal('Error', data.mensaje, 'error');
          }
        }
      }).always(function (data) {
        console.log(data);
        UnloadImg();
      });
    } else {
      swal('Error', 'El porcentaje de meta no puede ser cero', '');
    }
  } else {
    swal('Oops', 'Solo gerentes comerciales y administradores pueden hacer esta actualizacion.', 'error');
  }


}


const lideresComerciales =async (oficina)=>{
    try {
        const resp = await enviarPeticion({
             link :'../models/ZonasLideresComerciales.php',
             op:'listar-lideres',
             oficina
        });

        let p =  `<option value="">Todos</optin>`;

        if(resp.length >0 ){
            resp.forEach(element => {
                p+=`<option value="${element.id}">${element.oficina_ventas} - ${element.nombres} (${element.rol})</option>`
            });
        }
        $("#lideres-comerciales").html(p);

    } catch (error) {
        console.error({error})
    }
}