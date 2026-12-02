function enviarPeticionAjax(data) {
  return new Promise((resolve, reject) => {
    $.ajax({
      url: data.url,
      type: "POST",
      beforeSend: function () {},
      data: (data),
      dataType: "json",
      async: false,
      success: function (data) {
        resolve(data);
      }
    }).fail(function (error) {
      console.error(error);
    })

  });

}

var zonas_ventas = [];

async function obtenerZonasPorUsuarios() {
  const data = {
    url: '../models/ComisionesVentas.php',
    op: 'obtenerZonasPorUsuarios'
  }
  zonas_ventas = await enviarPeticionAjax(data);
}

function buscarZona(id) {

  const filtro = zonas_ventas.filter(zona => zona.id == id);
  let span = '';
  let n_zonas = filtro.length - 1;

  filtro.forEach((zona, index) => {
    guion = '';
    if (index < n_zonas) {
      guion = '-';
    }
    span += `<span>${zona.zona_ventas}</span>${guion}`
  });
  return span;
}

$(function () {

  obtenerZonasPorUsuarios();

  carga_mes('meses');
  carga_anios('ano');

  OfcN = OficinasVentas('N');
  $("#oficina").html(OfcN);

  $("#btn_subir").on('click', function () {
    $("#ModalSubirComision").modal("show");
  });
  //--------CARGUE DE CONVENIOS DE CARTERA------------------------------------------------------------------------
  $("#fileComision").val('');
  $("#fileComision").change(function (e) {
    var ext = $("input#fileComision").val().split(".").pop().toLowerCase();
    if ($.inArray(ext, ["csv"]) == -1) {
      alert('Solo se permiten archivos CSV');
      $("#fileComision").val('');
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
            detalle += '<tr>'
              + '<td>' + col[0] + '</td>'
              + '<td>' + formatNum(col[1], '$') + '</td>'
              + '<td>' + formatNum(col[2], '$') + '</td>'
              + '<td>' + formatNum(col[3], '$') + '</td>'
              + '</tr>';
          }

        } //fin for
        if (detalle != '') {
          var tb = '<table class="form" width="100%" id="tdImport">'
            + '<thead>'
            + '<tr>'
            + '<th>ZONA</th>'
            + '<th>COMISION</th>'
            + '<th>NOVEDADES</th>'
            + '<th>RODAMIENTO</th>'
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
});

function Limpiar() {
  carga_mes('meses');
  carga_anios('ano');
  $("#Resultados").html('');
  $("#legend_total_programadas").html('');
  $("#legend_total_p").html('');
  $("#legend_total_c").html('');
  $("#legend_total_v").html('');
  $("#titulo_reporte").html('');
}

function SubirComisiones() {
  var mes = $.trim($("#meses").val());
  var anio = $.trim($("#ano").val());
  var ofc = $.trim($("#oficina").val());
  var org = $.trim($("#TxtOrg").val());
  var IdUsr = $.trim($("#TxtIdu").val());
  $("#tdImport tr:gt(0)").each(function (index, element) {
    zona = $.trim($(this).find('td').eq(0).html());
    comision = $.trim(unformatNum($(this).find('td').eq(1).html()));
    novedad = $.trim(unformatNum($(this).find('td').eq(2).html()));
    rodamiento = $.trim(unformatNum($(this).find('td').eq(3).html()));
    if (zona != '' && zona != 0) {
      $.ajax({
        url: "../models/ComisionesVentas.php",
        global: false,
        type: "POST",
        error: function () {},
        beforeSend: function () {},
        data: ({
          op: "COMISIONES_I",
          zona: zona,
          mes: mes,
          anio: anio,
          org: org,
          ofc: ofc,
          comision: comision,
          novedad: novedad,
          rodamiento: rodamiento,
          IdUsr: IdUsr
        }),
        dataType: "html",
        async: false,
        success: function (data) {
          //alert(data);
        }
      }).always(function (data) {
        console.log(data);
      });
    }
  });
  $("#ModalSubirComision").modal('hide');
  swal("Import Finalizado", "Se han cargado todos los registros!", "success");
}


function CumplimientoVentasTotal(e) {

  Exportar('Resultados', e);

} 

function Consultar() {
  var mes = $.trim($("#meses").val());
  var anio = $.trim($("#ano").val());
  var ofc = $.trim($("#oficina").val());
  var org = $.trim($("#TxtOrg").val());
  $.ajax({
    url: "../models/ComisionesVentas.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      $("#Resultados").html('');
      LoadImg('Consultando información,este reporte puede tardar varios minutos.');
    },
    data: ({
      op: "COMISIONES_S",
      mes: mes,
      anio: anio,
      org: org,
      ofc: ofc
    }),
    dataType: "json",
    error: function (request, status, err) {
      if (status == "timeout") {
        alert("Su petición demoro mas de lo permitido");
      } else {
        // another error occured  
        console.log(request);
        console.log(status);
        console.log(err);
        alert("error: " + request + status + err);
      }
    },
    async: true,
    success: function (data) {
      if (data.length > 0) {
        const verde = 'style="background-color:#BAFCCE; text-align: center"';
        const amarillo = 'style="background-color:#EEFBB3; text-align: center"';
        const naranja = 'style="background-color:#FBE9AB; text-align: center"';
        const morado = 'style="background-color:#FBB0EA; text-align: center"';
        const rojo = 'style="background-color:#FFB7B8; text-align: center"';
        const azul = 'style="background-color:#B5F6FF; text-align: center"';

        let tb = `<table id="TablePresupuesto" class="table">
					  <thead>
						<tr>
						  <th colspan="6" ${verde}><b>COMISION</b></th>
						  <th colspan="5" ${amarillo}><b>VENTAS 35%</b></th>
						  <th colspan="5" ${naranja}><b>RECAUDO 35%</b></th>
						  <th colspan="5" ${morado}><b>IMPACTOS 15%</b></th>
						  <th colspan="5" ${rojo}><b>PROGRAMACION 15%</b></th>
						  <th ${azul}><b>TOTAL 100%</b></th>
						</tr>
						<tr>
						  <th ${verde}>Zona</th>
						  <th ${verde}>Descripción</th>
						  <th ${verde} data-breakpoints="xs">Comision</th>
						  <th ${verde} data-breakpoints="xs">Novedad</th>
						  <th ${verde} data-breakpoints="xs">Neta</th>
						  <th ${verde} data-breakpoints="xs">Rodamiento</th>
						  <th ${amarillo} data-breakpoints="xs">Presup.</th>
						  <th ${amarillo} data-breakpoints="xs">Ventas</th>
						  <th ${amarillo} data-breakpoints="xs">Cumpli.</th>
						  <th ${amarillo} data-breakpoints="xs">Premio.</th>
						  <th ${amarillo} data-breakpoints="xs">Premio +100%.</th>
						  <th ${naranja} data-breakpoints="xs">Presup.</th>
						  <th ${naranja} data-breakpoints="xs">Recaudo</th>
						  <th ${naranja} data-breakpoints="xs">Cumpli.</th>
						  <th ${naranja} data-breakpoints="xs">Premio.</th>
						  <th ${naranja} data-breakpoints="xs">Premio +100%.</th>
						  <th ${morado} data-breakpoints="xs">Clientes</th>
						  <th ${morado} data-breakpoints="xs">Impactos</th>
						  <th ${morado} data-breakpoints="xs">Cumpli.</th>
						  <th ${morado} data-breakpoints="xs">Premio.</th>
						  <th ${morado} data-breakpoints="xs">Premio +100%.</th>
						  <th ${rojo} data-breakpoints="xs">Programados</th>
						  <th ${rojo} data-breakpoints="xs">Gestionados</th>
						  <th ${rojo} data-breakpoints="xs">Cumpli.</th>
						  <th ${rojo} data-breakpoints="xs">Premio.</th>
						  <th ${rojo} data-breakpoints="xs">Premio +100%.</th>
						  <th ${azul}>TOTAL Incentivo</th>
						</tr>
					  </thead>
					  <tbody>`;

        var t_comision = 0;
        var t_novedades = 0;
        var t_neto = 0;
        var t_rodamiento = 0;
        var t_pventas = 0;
        var t_cventas = 0;
        var p_cventas = 0;
        var i_cventas = 0;

        var t_pcartera = 0;
        var t_ccartera = 0;
        var p_ccartera = 0;
        var i_ccartera = 0;

        var t_clientes = 0;
        var t_impactos = 0;
        var p_impactos = 0;
        var i_impactos = 0;

        var t_programados = 0;
        var t_gestionados = 0;
        var p_programados = 0;
        var i_programados = 0;

        for (var i = 0; i <= data.length - 1; i++) {
          d = data[i];
          tb += `<tr>
				  <td>${d.ZONA_VENTAS}</td>
				  <td>${d.ZONA_DESCRIPCION}</td>
				  <td>${formatNum(d.VALOR_COMISION, '$')}</td>
				  <td>${formatNum(d.VALOR_NOVEDADES, '$')}</td>
				  <td>${formatNum(d.COMISION_NETA, '$')}</td>
				  <td>${formatNum(d.VALOR_RODAMIENTO, '$')}</td>
				  <td>${formatNum(d.PRESUPUESTO_VENTAS, '$')}</td>
				  <td>${formatNum(d.CUMPLIMIENTO_VENTAS, '$')}</td>
				  <td>${d.PCJ_C_VENTAS}%</td>
				  <td ${amarillo}>${formatNum(d.VLR_C_VENTAS, '$')}</td>
				  <td ${amarillo}>${formatNum(d.VLR_PREMIO_VENTAS, '$')}</td>
				  <td>${formatNum(d.P_RECAUDO, '$')}</td>
				  <td>${formatNum(d.C_RECAUDO, '$')}</td>
				  <td>${d.PCJ_C_RECAUDO}%</td>
				  <td ${naranja}>${formatNum(d.VLR_C_RECAUDO, '$')}</td>
				  <td ${naranja}>${formatNum(d.VLR_PREMIO_RECAUDO, '$')}</td>
				  <td>${d.CLIENTES}</td>
				  <td>${d.IMPACTOS}</td>
				  <td>${d.PCJ_C_IMPACTOS}%</td>
				  <td ${morado}>${formatNum(d.VLR_C_IMPACTOS, '$')}</td>
				  <td ${morado}>0</td>
				  <td>${d.C_PROGRAMADOS}</td>
				  <td>${d.C_GESTIONADOS}</td>
				  <td>${d.PCJ_C_GESTIONADOS}%</td>
				  <td ${rojo}>${formatNum(d.VLR_C_GESTIONADOS, '$')}</td>
				  <td ${rojo}>0</td>
				  <td ${azul}>${formatNum(
					(parseFloat(d.VLR_C_VENTAS) + 
					 parseFloat(d.VLR_C_RECAUDO) + 
					 parseFloat(d.VLR_C_IMPACTOS) + 
					 parseFloat(d.VLR_C_GESTIONADOS)), 
					'$'
				  )}</td>
				</tr>`;


          t_comision += parseFloat(d.VALOR_COMISION);
          t_novedades += parseFloat(d.VALOR_NOVEDADES);
          t_neto += parseFloat(d.COMISION_NETA);
          t_rodamiento += parseFloat(d.VALOR_RODAMIENTO);
          t_pventas += parseFloat(d.PRESUPUESTO_VENTAS);
          t_cventas += parseFloat(d.CUMPLIMIENTO_VENTAS);
          t_pcartera += parseFloat(d.P_RECAUDO);
          t_ccartera += parseFloat(d.C_RECAUDO);
          t_clientes += parseFloat(d.CLIENTES);
          t_impactos += parseFloat(d.IMPACTOS);
          t_programados += parseFloat(d.C_PROGRAMADOS);
          t_gestionados += parseFloat(d.C_GESTIONADOS);

          i_cventas += parseFloat(d.VLR_C_VENTAS);
          i_ccartera += parseFloat(d.VLR_C_RECAUDO);
          i_impactos += parseFloat(d.VLR_C_IMPACTOS);
          i_programados += parseFloat(d.VLR_C_GESTIONADOS);

        }
        p_cventas = t_cventas / t_pventas;
        p_cventas = Math.round((p_cventas + Number.EPSILON) * 100) / 100;
        p_ccartera = t_ccartera / t_pcartera;
        p_ccartera = Math.round((p_ccartera + Number.EPSILON) * 100) / 100;
        p_impactos = t_impactos / t_clientes;
        p_impactos = Math.round((p_impactos + Number.EPSILON) * 100) / 100;
        p_programados = t_gestionados / t_programados;
        p_programados = Math.round((p_programados + Number.EPSILON) * 100) / 100;
        var total_incentivo = parseFloat(i_cventas) + parseFloat(i_ccartera) + parseFloat(i_impactos) + parseFloat(i_programados);
        tb += `<tr>
				  <th ${verde} colspan="2">TOTALES</th>
				  <th ${verde}>${formatNum(t_comision, '$')}</th>
				  <th ${verde}>${formatNum(t_novedades, '$')}</th>
				  <th ${verde}>${formatNum(t_neto, '$')}</th>
				  <th ${verde}>${formatNum(t_rodamiento, '$')}</th>
				  <th ${amarillo}>${formatNum(t_pventas, '$')}</th>
				  <th ${amarillo}>${formatNum(t_cventas, '$')}</th>
				  <th ${amarillo}>${p_cventas}%</th>
				  <th ${amarillo}>${formatNum(i_cventas, '$')}</th>
				  <th>0</th>
				  <th ${naranja}>${formatNum(t_pcartera, '$')}</th>
				  <th ${naranja}>${formatNum(t_ccartera, '$')}</th>
				  <th ${naranja}>${p_ccartera}%</th>
				  <th ${naranja}>${formatNum(i_ccartera, '$')}</th>
				  <th>0</th>
				  <th ${morado}>${formatNum(t_clientes, '')}</th>
				  <th ${morado}>${formatNum(t_impactos, '')}</th>
				  <th ${morado}>${p_impactos}%</th>
				  <th ${morado}>${formatNum(i_impactos, '$')}</th>
				  <th>0</th>
				  <th ${rojo}>${formatNum(t_programados, '')}</th>
				  <th ${rojo}>${formatNum(t_gestionados, '')}</th>
				  <th ${rojo}>${p_programados}%</th>
				  <th ${rojo}>${formatNum(i_programados, '$')}</th>
				  <th>0</th>
				  <th ${azul}>${formatNum(total_incentivo, '$')}</th>
				</tr>
				</tbody>
				</table>`;

        $("#Resultados").html(tb);
      } else {
        $("#Resultados").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
          + '</div>');
      }
      //alert(data);
    }
  }).always(function (data) {
    console.log(data);
    UnloadImg();
  });
}

function ConsultarRutas(tipo) {

  if (tipo == 1) {
    $("#tipo_programadas_select").text("visitas");
    $("#titulo_reporte").text('Informe de visitas por vendedor');
    tipo_usuario = 'Vendedor';
    text_promedio = ' vistas ';
  } else {
    $("#tipo_programadas_select").text("llamadas");
    $("#titulo_reporte").text('Informe de llamadas por televendedor');
    tipo_usuario = 'Televendedor';
    text_promedio = ' llamadas ';
  }

  var mes = $.trim($("#meses").val());
  var anio = $.trim($("#ano").val());
  var ofc = $.trim($("#oficina").val());
  var org = $.trim($("#TxtOrg").val());
  $.ajax({
    url: "../models/ComisionesVentas.php",
    global: false,
    type: "POST",
    beforeSend: function () {
      $("#Resultados").html('');
      LoadImg('Consultando información, por favor espere.');
    },
    data: ({
      op: "S_PROGRAMACION_RUTAS",
      mes: mes,
      anio: anio,
      org: org,
      ofc: ofc,
      tipo: tipo
    }),
    dataType: "json",
    error: function (request, status, err) {
      if (status == "timeout") {
        alert("Su petición demoro mas de lo permitido");
      } else {
        // another error occured  
        console.log(request);
        console.log(status);
        console.log(err);
      }
    },
    async: true,
    success: function (data) {

      if (data.length > 0) {
        var tb = `<table class="table table-sm datos" width="100%">
				  <thead>
					<tr>
					  <th>ID</th>
					  <th>Zona</th>
					  <th>${tipo_usuario}</th>
					  <th align="left" valign="top">Panel <br>de clientes</th>
					  <th>Cantidad <br>de impactos.</th>
					  <th>Porcentaje <br> Impactados.</th>
					  <th valign="top">N° de clientes <br>programados.</th>
					  <th>Porcentaje <br>de visitas.</th>
					  <th valign="top">N° Programaciones.</th>
					  <th>Dias Hábiles</th>
					  <th>Dias Transcurridos (Cálculo)</th>
					  <th valign="top">Programaciones <br>no gestionadas.</th>
					  <th>Porcentaje Prog sin<br>gestión.</th>
					  <th>Programaciones con<br>visitas.</th>
					  <th>Porcentaje Prog con<br>visitas.</th>
					  <th>Programaciones con<br>contacto.</th>
					  <th>Porcentaje Prog con<br>contacto.</th>
					  <th>Cant visitas <br>georeferenciadas.</th>
					  <th>Porcentaje <br>de ejecución.</th>
					  <th>Prom ${text_promedio} <br>contactadas día.</th>
					  ${tipo === 1 ? '<th>Prom visitas <br>Georeferenciadas día</th>' : ''}
					</tr>
				  </thead>
				  <tbody>`;


		cant_panel = 0,
		cant_total_cli = 0,
		cant_total_prog = 0,
		cant_total_p = 0,
		cant_total_c = 0,
		cant_total_v = 0;
		cant_geo = 0;
		cant_impatadas = 0;

        tot_status = 0;
        tot_cant = 0;
        dias_habiles = 0;

        for (var i = 0; i <= data.length - 1; i++) {

          var pcj_imp = 0;
          d = data[i];

          cant_geo = cant_geo + parseInt(data[i].CANT_GEO);
          cant_impatadas = cant_impatadas + parseInt(data[i].CANT_IMP);

          cant_panel = cant_panel + parseInt(d.PANEL);
          cant_total_cli = cant_total_cli + parseInt(d.CANT_CLI);
          cant_total_prog = cant_total_prog + parseInt(d.CANT_PRO);

          cant_total_p = cant_total_p + parseInt(d.CANT_P);
          cant_total_v = cant_total_v + parseInt(d.CANT_V);
          cant_total_c = cant_total_c + parseInt(d.CANT_C);

          tot_status = tot_status + parseInt(d.TOTAL_STATUS);
          tot_cant = tot_cant + parseInt(d.TOTAL_CANT);
          dias_habiles = data[i].DIAS_HABILES;
		  dias_habiles_hoy = data[i].DIAS_HABILES_HOY;

          pcj_imp = (data[i].CANT_IMP / data[i].PANEL) * 100;
          // pcj_imp=Math.round( pcj_imp*100)/100;
          pcj_imp = formatNumberES(pcj_imp, 2, '%')

          let pcj_c, pcj_v, pcj_p = 0;
          let total_p = data[i].CANT_PRO;

          if (total_p > 0) {
            pcj_p = formatNumberES(((data[i].CANT_P / total_p) * 100), 2, '%')

            pcj_v = formatNumberES(((data[i].CANT_V / total_p) * 100), 2, '%')

            pcj_c = formatNumberES(((data[i].CANT_C / total_p) * 100), 2, '%')
          }
          //----------------------------------------------------------------------------- 
          promedio_visitas_diarias = (data[i].CANT_C / data[i].DIAS_HABILES_HOY);
          promedio_visitas_diarias = formatNumberES(promedio_visitas_diarias, 2, '');
          //----------------------------------------------------------------------------- 
          promedio_geo_diarias = (data[i].CANT_GEO / data[i].DIAS_HABILES_HOY);
          promedio_geo_diarias = formatNumberES(promedio_geo_diarias, 2, '');

          tb += `<tr>
				  <td>${data[i].ID_USUARIO}</td>
				  <td>${buscarZona(data[i].ID_USUARIO)}</td>
				  <td>${data[i].NOMBRES}</td>
				  <td>${data[i].PANEL}</td>
				  <td>${data[i].CANT_IMP}</td>
				  <td>${pcj_imp}</td>
				  <td>${data[i].CANT_CLI}</td>
				  <td>${formatNumberES(data[i].PRC_VIS, 2, '%')}</td>
				  <td>${data[i].CANT_PRO}</td>
				  <td class="table-info">${dias_habiles}</td>
				  <td class="table-info">${dias_habiles_hoy}</td>
				  <td class="table-danger">${data[i].CANT_P}</td>
				  <td class="bg-danger"><b>${pcj_p}</b></td>
				  <td class="table-warning">${data[i].CANT_V}</td>
				  <td class="bg-warning"><b>${pcj_v}</b></td>
				  <td class="table-success">${data[i].CANT_C}</td>
				  <td class="bg-success"><b>${pcj_c}</b></td>
				  <td class="table-info">${data[i].CANT_GEO}</td>
				  <td class="bg-info">${formatNumberES(data[i].PRC_EFEC, 2, '%')}</td>
				  <td class="table-dark">${promedio_visitas_diarias}</td>
				  ${tipo === 1 ? `<td class="table-dark">${promedio_geo_diarias}</td>` : ''}
				</tr>`;
        } ///FIN FOR
        tb += '</tbody>';

        pcj_total_p = formatNumberES((cant_total_p / cant_total_prog) * 100, 2, '%');
        pcj_total_v = formatNumberES((cant_total_v / cant_total_prog) * 100, 2, '%');
        pcj_total_c = formatNumberES((cant_total_c / cant_total_prog) * 100, 2, '%');
        pcj_total_impactados = (cant_impatadas / cant_total_cli) * 100;

        pcj_total_impactados = formatNumberES(pcj_total_impactados, 2, '%')
        pcj_total_visitas = (cant_geo / cant_total_prog) * 100
        pcj_total_visitas = formatNumberES(pcj_total_visitas, 2, '%');


        pcj_total_ejecucion = formatNumberES((tot_status / tot_cant) * 100, 2, '%');
        pcj_prom_contactadas = formatNumberES((cant_total_c / dias_habiles), 2, '');
        pcj_prom_geolocalizadas = formatNumberES((cant_geo / dias_habiles), 2, '');

        $("#span_legend_total_programadas").html(`<h5 style="color:#8E8E8E"><b>100</b></h5>`);
        $("#span_legend_total_p").html(`<h5 style="color:#8E8E8E"><b>${pcj_total_p}</b></h5>`);
        $("#span_legend_total_v").html(`<h5 style="color:#8E8E8E"><b>${pcj_total_v}</b></h5>`);
        $("#span_legend_total_c").html(`<h5 style="color:#8E8E8E"><b>${pcj_total_c}</b></h5>`);


        $("#legend_total_programadas").html(cant_total_prog);
        $("#legend_total_p").html(cant_total_p);
        $("#legend_total_c").html(cant_total_c);
        $("#legend_total_v").html(cant_total_v);

        tb += `<tbody>
						<tr class="alert-dark">
							<td  class="alert-info" colspan="3"></td>
							<td  class="alert-info">${cant_panel}</td>
							<td  class="alert-info">${cant_impatadas}</td>
							<td  class="alert-info">${pcj_total_impactados}</td>
							<td  class="alert-info">${cant_total_cli}</td>
							<td  class="alert-info">${pcj_total_visitas}</td>
						    <td  class="alert-info">${cant_total_prog}</td>
							<td  class="alert-info"></td>
							<td  class="alert-info"></td>
						    <td  class="alert-info">${cant_total_p}</td>
							<td  class="alert-info">${pcj_total_p}</td>
						    <td  class="alert-info">${cant_total_v}</td>
							<td  class="alert-info">${pcj_total_v}</td>
						    <td  class="alert-info">${cant_total_c}</td>
							<td  class="alert-info">${pcj_total_c}</td>
							<td  class="alert-info">${cant_geo}</td>
							<td  class="alert-info">${pcj_total_ejecucion}</td>
							<td  class="alert-info">${pcj_prom_contactadas}</td>
						
						</tr>
					</tbody>`
        tb += '</table>';
		  /*	<td  class="alert-info">${pcj_prom_geolocalizadas}</td>*/
        $("#Resultados").html(tb);
      } else {

      }
    }
  }).always(function (data) {
    console.log(data);
    UnloadImg();
  }).fail(function (error) {
    console.error(error);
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
