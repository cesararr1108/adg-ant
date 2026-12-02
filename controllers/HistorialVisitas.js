//funcion que me trae el mes y ano actual
function CargarDate() {
  $.ajax({
    url: "../models/Presupuesto.php",
    global: false,
    type: "POST",
    data: ({
      op: "l_date"
    }),
    dataType: "html",
    async: false,
    success: function (data) {
      if (data != "") {
        datos = data.split("%&");

        max_a = parseInt(datos[1]);
        max_m = parseInt(datos[0]);

        for (var i = max_a; i >= 2008; i--) {

          $("#ano").append('<option value="' + i + '">' + i + '</option>');
        }
        for (var j = 1; j <= 12; j++) {

          if (j == max_m) {
            $("#meses").append('<option value="' + j + '" selected>' + ObtenerMes(j) + ' (Actual)</option>');
          } else {
            $("#meses").append('<option value="' + j + '">' + ObtenerMes(j) + '</option>');
          }


        }

      }
    }
  });

}
//
function CargarFuncionarios(id) {
  org = $("#SlcOrg").val();
  string = $("#Slctpfn option[value=" + $("#Slctpfn").val() + "]").text().toLowerCase();
  $("#TxtFuncionario").text(string.charAt(0).toUpperCase() + string.slice(1));
  usuario_id = $("#IdUsu").val();
  rol_a = $("#Rol").val();

  $.ajax({
    url: "../models/HistorialVisitas.php",
    global: false,
    type: "POST",
    data: ({
      op: "l_funcionarios",
      id: id,
      rol_a: rol_a,
      Org: org,
      usuario_id: usuario_id
    }),
    dataType: "json",
    async: false,
    success: function (data) { //alert(data);
      //return false;
      op = "";
      for (var i = 0; i < data.length; i++) {
        d = data[i];
        op += '<option value="' + d.codigo_sap + '">' + d.codigo_sap + ' - ' + d.usuario + '</option>';
      }
      $("#Slcfn").html(op);
    }
  });
}
//
function CargarTipoFn() {

  $.ajax({
    url: "../models/HistorialVisitas.php",
    global: false,
    type: "POST",
    data: ({
      op: "l_roles",
      rol: $("#Rol").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      op = "";
      for (var i = 0; i < data.length; i++) {
        d = data[i];
        op += '<option value="' + d.id + '">' + d.rol + '</option>';
      }

      $("#Slctpfn").html(op);
      CargarFuncionarios($("#Slctpfn").val());
    }
  });
}
//
function DiasMeses() {
  var x = 0;
  $.ajax({
    url: "../models/HistorialVisitas.php",
    global: false,
    type: "POST",
    data: ({
      op: "AllDay",
      anio: $("#ano").val(),
      mes: $("#meses").val()
    }),
    dataType: "html",
    async: false,
    success: function (data) {
      x = data;
    }
  });
  return x;
}
//
function RazonImprevisto(tp) {

  msj = "";
  switch ($.trim(tp)) {
    case "V":
      msj = "Ventas";
      break;
    case "C":
      msj = "Cartera";
      break;
    case "P":
      msj = "PQRS";
      break;
    case "S":
      msj = "PosVenta";
      break;
    case "O":
      msj = "Otro";
      break;
    default:
      msj = "";
      break;
  }
  return msj;
}
//
function SeleccionarFila(ob) {

  $(ob).parent().find("tr").each(function (index, element) {
    $(this).removeClass("FilaSelect");
  });
  $(ob).addClass("FilaSelect");
}

//
function CargarHistorial() {

  $("#btnConsultar").attr("disabled", true);
  //codigo sap vendedor 
  let codSap = $("#Slcfn").val();
  //organizacion o oficina
  let Org = $("#org").val();
  //mes 
  let mes = $("#meses").val();
  //año
  let anio = $("#ano").val();
  //dias de un mes
  let dias_mes = DiasMeses();
  console.log({
    op: "historial",
    codSap: codSap,
    Org: Org,
    mes: mes,
    anio: anio,
    tp_fn: $("#Slctpfn").val()
  });
  $.ajax({
    url: "../models/HistorialVisitas.php",
    global: false,
    type: "POST",
    data: ({
      op: "historial",
      codSap: codSap,
      Org: Org,
      mes: mes,
      anio: anio,
      tp_fn: $("#Slctpfn").val()
    }),
    dataType: "html",
    beforeSend: function () {
      LoadImg('CONSULTANDO INFORMACIÓN...');
    },
    error: function () {
      $("#btnConsultar").attr("disabled", false);
    },
    async: true,
    success: function (data) { // alert(data);
      if (data != "0") {

        $("#btnConsultar").attr("disabled", false);

        let tb = `<table class="table table-sm fijo" id="tb_result" border="0">
					<thead>
					  <tr>
						<th>Nit</th>
						<th>Cliente</th>
						<th>Razon Social</th>
						<th>Poblacion</th>
						<th>Pto.Ventas</th>
						<th>Ejecutado</th>
						<th>Nvisitas</th>
						<th>Condicion</th>
						<th>Lista</th>`;


        if (mes < 10) {
          mes = "0" + mes;
        }

        for (var j = 0; j < dias_mes; j++) {
          let dia = 1;
          if ((j + 1) < 9) {
            dia = "0" + (j + 1);
          } else {
            dia = (j + 1);
          }
          tb += '<th>' + (dia + "/" + mes + "/" + anio) + '</th>';

        } //

        tb += '</tr></thead><tbody>';
        let fila = data.split(";");
        let cod_sap_cli = "";
        let dc = "";
        for (var i = 0; i < fila.length; i++) {
          d = fila[i].split("%&");
          dia = 1;
          cont_visitas = 0;
         
          tb += `<tr onclick="SeleccionarFila(this)">
				<td>${d[0]}</td>
				<td>${d[1]}</td>
				<td>${d[2]}</td>
				<td>${d[3]}</td>
				<td>${formatNum(d[4], '$')}</td>
				<td>${formatNum(d[5], '$')}</td>
				<td></td>
				<td>${d[7]}</td>
				<td>${d[8]}</td>
				`;


          for (var p = 0; p < dias_mes; p++) {
            dat_part = d[9 + p];
            //alert(d[p]);
            if ($.trim(dat_part) == "na") {
              tb += '<td></td>';
            } else {
              dat_part = dat_part.split("-");
              //vistio
              visito = dat_part[1];
              //revision_cartera
              revision_cartera = dat_part[0];
              //revision_ventas
              revision_ventas = dat_part[2];
              //tipo_programacion
              tipo_programacion = dat_part[3];
              //horas
              hora = dat_part[4];
              //COMENTARIOS
              coment_ventas = dat_part[5];
              //
              coment_cartera = dat_part[6];
              //
              coment_gerencia = dat_part[7];
              //
              coment_imprevisto = RazonImprevisto(dat_part[8]);

              estado_visita = $.trim(dat_part[9]);
              //
              if (coment_ventas == "") {
                coment_ventas = '';
              } else {
                coment_ventas = coment_ventas;
              }
              if (coment_cartera == "") {
                coment_cartera = '';
              } else {
                coment_cartera = coment_cartera;
              }
              if (coment_gerencia == "") {
                coment_gerencia = '';
              }


              //**********************************
              //
              if (visito != "") {
                cl_vis = "active_true";
              } else {
                cl_vis = "active_false";
              }

              if (revision_cartera == "1") {
                cl_car = "active_true";
              } else {
                cl_car = "active_false";
              }
              //revision_ventas
              if (revision_ventas == "1") {
                cl_ven = "active_true";
              } else {
                cl_ven = "active_false";
              }
              //
              if ($.trim(tipo_programacion) == "P") {
                cl_tp = "time";
                tl_tp = "Visita programada razón :" + coment_imprevisto;
              } else {
                cl_tp = "untime";
                tl_tp = "Visita imprevista razón :" + coment_imprevisto;
              }
              icon_estado = '';
              cl_estado = '';
              cl_td = '';


              if (estado_visita == 'C') {
                icon_estado = '<i class="fa-solid fa-c text-success"></i>'
                cl_estado = '<i class="fa fa-circle text-success" style="font-size:9px"></i> Hubo contacto';
                cl_td = 'alert-success';
                cont_visitas++;
              } else if (estado_visita == 'V') {
                icon_estado = '<i class="fa-solid fa-v text-warning"></i>'
                cl_estado = '<i class="fa fa-circle text-warning" style="font-size:9px"></i> Gestionada';
                cont_visitas++;
              } else if (estado_visita == 'P') {
                icon_estado = '<i class="fa-solid fa-p text-danger"></i>'
                cl_estado = '<i class="fa fa-circle text-danger" style="font-size:9px"></i> Programada';
                cont_visitas++;
              }
              //

              tmp_tab = `<div class="rec_div"><b>${Fromatofecha(hora)}</b></div>
							<div class="rec_div ${cl_vis}">Visito</div>
							<div class="rec_div ${cl_ven}">R. Ventas</div>
							<div class="rec_div ${cl_car}">R. Cartera</div>
							<div class="rec_div ${cl_tp}">Prog.</div>
							<div>${cl_estado}</div>`;
              tb += `<td>${tmp_tab}</td>`;

            } //if($.trim(dat_part)=="na"){
            //if(i==2){return false;}
          } //for  

          tb += '</tr>';

        } //for


        tb += '</tbody></table>';

        $("#result").html(tb);

        //recorro la tabla y hago la maraña 
        nit = "";

        $("#result table  tbody tr").each(function (indextr, element) {
          //alert(indextr);
          filax = $(this).prev();
          filay = $(this);
          x = $.trim(filax.find("td").eq(0).html());
          nit = $.trim(filay.find("td").eq(0).html());

          if (nit == x) {
            cont = 0;
            $(filay).find("td:gt(" + 5 + ")").each(function (indextd, element) {

              actual = $.trim($(this).html());
              supr = $.trim(filax.find("td").eq(6 + indextd).html());
              //filax.find("td").eq(6+indextd).css("color","red");
              if (actual != "" && supr == "") {
                //$("#div_tmp").append(actual+"</br>");
                filax.find("td").eq(6 + parseInt(indextd)).html(actual);
                cont = cont + 1;
              }
            }); //
            //
            if (cont > 0) {
              filay.remove();
            }
            //alert(actual+'  &&  '+supr); 
          } //nit

        });
        $("#result table").stickyTableHeaders();
        $("#btnConsultar").attr("disabled", false);
        $("#result table  tbody tr").each(function (indextr, element) {
          tr = $(this);
          cont_viistas = 0;

          $(this).find("td").each(function (idx, data) {
            if (idx > 6) {
              if ($.trim($(this).html()) != '') {
                cont_viistas++;
              }
            }
          })
          $(this).find("td").eq(6).html(cont_viistas);
        });
      } // if(data.length>0){
      else {
        $("#result").html(`<div class="alert alert-danger" role="alert">
                             <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                             <span class="sr-only">Error:</span>No existen resultados
                           </div>`);
        $("#btnConsultar").attr("disabled", false);
      }

    }
  }).always(function (data) {
    UnloadImg();
  });
}

function LoadImg(texto) {
html = `<center>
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
$(document).ready(function (e) {


  CargarDate();
  var op = OficinasVentas('S');
  $("#SlcOrg").html(op);
  //cambio de organizacion 
  $("#SlcOrg").change(function () {
    if ($("#usuario").val() != "JGARCIAR" || $("#usuario").val() != "BGARCIA") {
      CargarFuncionarios($("#Slctpfn").val());
    }
  });

  //
  $("#Slctpfn").change(function () {
    CargarFuncionarios($(this).val());
  });
  //
  $("#btnConsultar").click(function () {
    if ($("#usuario").val() != "JGARCIAR" || $("#usuario").val() != "BGARCIA") {
      CargarHistorial();
    }
  });
  if ($("#usuario").val() != "JGARCIAR" || $("#usuario").val() != "BGARCIA") {
    CargarTipoFn();
  }
});
