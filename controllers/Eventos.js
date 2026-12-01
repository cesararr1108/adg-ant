// JavaScript Document
$(function () {
  //Tabulacion de pestañas de seleccion
  $("#Organizacion").val(parent.parent.$("#org").val());
  carga_mes('SlcMes');
  carga_anios('SlcAnio');
  GrupoArticulo();
  OfcS = OficinasVentas('S');
  $("#SlcOficina").html(OfcS);
  CalcularDias();
  $("#SlcMes,#SlcAnio").change(function () {
    CalcularDias();
  })
  //Grafico();
  //Consultar();


});

function CalcularDias() {
  var diasMes = obtenerDiasDelMes($("#SlcAnio").val(), $("#SlcMes").val());
  var DiaIni = '';
  var DiaFin = '';
  diasMes.forEach(function (d, i) {
    if (i == 0) {
      DiaIni += `<option value="${d}" selected>${d}</option>`;
    } else {
      DiaIni += `<option value="${d}">${d}</option>`;
    }

    if (i == diasMes.length - 1) {
      DiaFin += `<option value="${d}" selected>${d}</option>`;
    } else {
      DiaFin += `<option value="${d}">${d}</option>`;
    }
  });
  $("#SlcDiaIni").html(DiaIni);
  $("#SlcDiaFin").html(DiaFin);
}

function GrupoArticulo() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/Eventos.php",
    dataType: "json",
    error: function (OBJ, ERROR, JQERROR) {
      alert(JQERROR);
    },
    data: {
      op: "B_GARTICULOS"
    },
    async: false,
    success: function (data) {
      var option = `<option value="">TODOS LOS GRUPOS</option>`

      data.forEach(function (d, i) {
        if ($.trim(d.GRUPO_ARTICULO) != '') {
          option += `<option value="${d.GRUPO_ARTICULO}">${d.DESCRIPCION1}</option>`
        }
      })

      $("#SlcGrupo").html(option);
    }
  });
}

function Consultar() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/Eventos.php",
    dataType: "json",
    error: function (OBJ, ERROR, JQERROR) {
      alert(JQERROR);
    },
    data: {
      op: "S_EVENTOS",
      oficina: $("#SlcOficina").val(),
      mes: $("#SlcMes").val(),
      anio: $("#SlcAnio").val(),
      grupo: $("#SlcGrupo").val(),
      org: $("#Organizacion").val(),
      diaIni: $("#SlcDiaIni").val(),
      diaFin: $("#SlcDiaFin").val()
    },
    async: false,
    success: function (data) {
      if (data.consolidado.length > 0) {


        let anio = $("#SlcAnio").val();
        let mes = $("#SlcMes").val();
        let dias = obtenerDiasDelMes(anio, mes);
        var ArrDesc = Array.from(dias);
        var ArrBoni = Array.from(dias);
        var DataReport = new Array();

        //Descuentos 
        ArrDesc.forEach(function (dia, i) {
          var sw = 0;
          data.consolidado.forEach(function (d, ind) {
            if ($.trim(d.TIPO) == 'DES') {

              if (dia == d.DIA) {
                ArrDesc[i] = parseInt(d.CANTIDAD);
                sw = 1;
              }

            }
          });

          if (sw == 0) {
            ArrDesc[i] = 0;
          }

        });
        DataReport.push({
          'name': 'Descuentos',
          'data': ArrDesc
        })
        //Bonificados

        ArrBoni.forEach(function (dia, i) { // console.log(dia);
          var sw = 0;
          data.consolidado.forEach(function (d, ind) {
            if ($.trim(d.TIPO) == 'BON') {

              if (dia == d.DIA) {
                ArrBoni[i] = parseInt(d.CANTIDAD);
                sw = 1;
              }

            }
          });

          if (sw == 0) {
            ArrBoni[i] = 0;
          }

        });

        DataReport.push({
          'name': 'Bonificados',
          'data': ArrBoni
        })


        Grafico(DataReport, dias);

        //----Tablas
        var DetBoni = '';
        var DetDesc = '';

        data.detalle.forEach(function (d, i) {
          if ($.trim(d.TIPO) == 'BON') {
            DetBoni += `<tr>
									<td>${d.GRUPO_ARTICULO}</td>
									<td>${d.GRUPO_DESCRIPCION}</td>
									<td>${d.OFICINA}</td>
									<td>${d.ANIO}</td>
									<td>${d.MES}</td>
									<td>${d.CANT_DIAS}</td>								
								</tr>`;
          } else {
            DetDesc += `<tr>
									<td>${d.GRUPO_ARTICULO}</td>
									<td>${d.GRUPO_DESCRIPCION}</td>
									<td>${d.OFICINA}</td>
									<td>${d.ANIO}</td>
									<td>${d.MES}</td>
									<td>${d.CANT_DIAS}</td>								
								</tr>`;
          }
        });

        var table = `<div class="row">
							<div class="col-md-6">
								<div class="panel panel-info">
									<div class="panel-heading">DESCUENTOS</div>
										<table class="form" align="center" width="100%">
											<thead>
												<th>GRUPO</th>
												<th>DESCRIPCION</th>
												<th>OFICINA</th>
												<th>AÑO</th>
												<th>MES</th>
												<th>CANTIDAD DIAS</th>
											</thead>
												${DetDesc}
											<tbody>
											</tbody>
										</table>
								</div>
							</div>
							<div class="col-md-6">
								<div class="panel panel-info">
									<div class="panel-heading">BONIFICADOS</div>
										<table class="form" align="center" width="100%">
											<thead>
												<th>GRUPO</th>
												<th>DESCRIPCION</th>
												<th>OFICINA</th>
												<th>AÑO</th>
												<th>MES</th>
												<th>CANTIDAD DIAS</th>
											</thead>
											<tbody>
												${DetBoni}
											</tbody>
										</table>
								</div>
							</div>
						</div>`;
        $("#DvResult").html(table);

      } else {
        $("#container").html('');
        $("#DvResult").html(`<div class="alert alert-danger" role="alert">
									<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
									<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
								 </div>`);
      }

    }
  });
}

function obtenerDiasDelMes(anio, mes) {
  const ultimoDia = new Date(anio, mes, 0).getDate();
  const diasDelMes = Array.from({
    length: ultimoDia
  }, (_, index) => index + 1);
  return diasDelMes;
}

function Grafico(DataReport, dias) {

  Highcharts.chart('container', {
    chart: {
      type: 'line'
    },
    title: {
      text: 'Cantidad de eventos diarios'
    },
    subtitle: {
      text: ''
    },
    xAxis: {
      categories: dias
    },
    yAxis: {
      title: {
        text: 'Eventos por dias.'
      }
    },
    plotOptions: {
      line: {
        dataLabels: {
          enabled: true
        },
        enableMouseTracking: false
      }
    },
    series: DataReport
  });

}
