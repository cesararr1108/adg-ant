$(function () {
  let rol = $("#Rol").val();
  let usr = $("#UsrLogin").val();
  let NitPro = $.trim($("#NitPro").val());
  if ((rol != 9 && rol != 11) || usr == 'LABABBOT04' || usr == 'JSUAREZG2' || 'LPROCAPSADMON' || 'LBBUSSIELABINCO') {
    $("#tbConsultaPrincipal").show();
    $("#dvInfo").hide();
    if (rol != 9 && rol != 11) {
      GruposArticulos();
    } else {
		var option = '';
		switch (NitPro){
			//Abbot
			case '860002134':{option = '<option value="ABTN0022">ABTN0022 - ABBOT-NUT-LECHES</option>';}break;	
			//Bussie - labinco
			case '800174633':{option = `<option value="LBC01631">LABINCO - LINEA OTC</option>
										<option value="LBC01630">LABINCO</option>
										<option value="ALCO4020">BUSSIE - ALCON</option>
										<option value="BUSISO20">BUSSIE - ISODINE</option>
										<option value="BUSM0431">BUSSIE - MARCA</option>
										<option value="BUSMSD10">BUSSIE - MSD</option>
										<option value="BUSO0432">BUSSIE - OTC</option>
										<option value="BUSR0433 ">BUSSIE - RECIPE</option>`;}break;	
			//Procaps
			case '890106527':{option = `<option value="PCPB2320">PROCAPS - BIOTEC</option>
        <option value="PCPC2322">PROCAPS - CONSUMO</option>
        <option value="PCPE2326">PROCAPS - EYE ZUL</option>
        <option value="PCPF2324">PROCAPS - FARMIONI</option>
        <option value="PCPG2321">PROCAPS - COLMED</option>
        <option value="PCPM2323">PROCAPS - FARMA</option>
        <option value="PCPM2324">PROCAPS - INSTITUCIONA</option>`;
}break;	//Procaps
case '900199922':{option = `<option value="GENO1170">GENOMMA</option>  `;
}break;	//GENOMMA
		}
       
      $("#slcGrupo").html(option);
    }
  } else {
    $("#tbConsultaPrincipal").hide();
    $("#dvInfo").show();
  }


  $("#slcOficina").html(OficinasVentas('N'));
  $("#txtFechaFin,#txtFechaIni").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  });
  $("#txtFechaFin,#txtFechaIni").val(FechaActual());
  $("#btnConsultar").click(function () {
    Consultar();
  });
});

//Imagen de carga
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

function GruposArticulos() {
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
    async: true,
    success: function (data) {
      var option = '';
      for (var i = 0; i <= data.length - 1; i++) {
        option += '<option value="' + data[i].GRUPO_ARTICULO + '">' + data[i].GRUPO_ARTICULO + ' - ' + data[i].DESCRIPCION1 + '</option>'
      }
      $("#slcGrupo").html(option);
    }
  });
}

function Consultar() {
  $.ajax({
    type: "POST",
    encoding: "UTF-8",
    url: "../models/RptVentasxGrupo.php",
    dataType: "json",
    beforeSend: function () {
      LoadImg('CONSULTANDO INFORMACION...');
    },
    data: {
      op: "S_CONSULTAR_VENTAS",
      fecha_ini: $("#txtFechaIni").val(),
      fecha_fin: $("#txtFechaFin").val(),
      grupo: $("#slcGrupo").val(),
      oficina: $("#slcOficina").val()
    },
    async: true,
    success: function (data) {
      console.log(data);
      if (data.length > 0) {
        var tabla = `<table class="table table-sm" align="center" id="tablaMateriales">
								  <thead>
								    <tr>
                                     <th>OFICINA</th>
									 <th>FECHA</th>
									 <th>CODIGO_SAP</th>
                                     <th>GRUPO</th>
									 <th>NIT</th>
									 <th>NOMBRES</th>
                                     <th>CONDICION</th>
                                     <th>DIAS</th>
                                     <th>DESCUENTO</th>
									 <th>RAZON</th>
									 <th>FACTURA</th>
									 <th>CODIGO</th>
									 <th>DESCRIPCION</th>
                                     <th>EAN</th>
									 <th>CANTIDAD</th>
                                     <th>VALOR</th>
									 <th>TOTAL</th>
                                     <th>CIUDAD</th>
									 <th>ZONA</th>
                                     <th>DESCRIPCION</th>
									</tr>
								 </thead>
								 <tbody>`;
        data.forEach(function (row) {
          tabla += `<tr>
						<td>${row.OFICINA_VENTAS}</td>
						<td>${row.FECHA}</td>
						<td>${row.CODIGO_SAP}</td>
                        <td>${row.GRUPO_CLIENTE} - ${row.DESCRIPCION_GRUPO_CLIENTE}</td>
						<td>${row.NIT}</td>
						<td>${row.NOMBRES}</td>
                        <td>${row.CONDICION}</td>
                        <td>${row.DIAS}</td>
                        <td>${row.DESCUENTO}</td>
						<td>${row.RAZON_COMERCIAL}</td>
						<td>${row.NUMERO_FACTURA}</td>
						<td>${row.CODIGO_MATERIAL}</td>
						<td>${row.DESCRIPCION}</td>
                        <td>${row.EAN}</td>
						<td>${row.CANTIDAD}</td>
						<td>${formatNum(row.VALOR_UNITARIO,'$')}</td>
						<td>${formatNum(row.VALOR_TOTAL,'$')}</td>
						<td>${row.CIUDAD}</td>
						<td>${row.ZONA_VENTAS}</td>
						<td>${row.ZONA_DESCRIPCION}</td>
					</tr>`;
        });
        tabla += `</tbody></table>`;
        $("#dvResultMateriales").html(tabla);

        $("#tablaMateriales").tableExport({
          formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
          position: 'botton', // Posicion que se muestran los botones puedes ser: (top, bottom)
          bootstrap: true, //Usar lo estilos de css de bootstrap para los botones (true, false)
          fileName: "VENTAS POR GRUPO DE ARTICULOS POR FECHAS", //Nombre del archivo 
        });

      } else {
        $("#dvResultMateriales").html(`<div class="alert alert-danger" role="alert">
                                                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                                    <span class="sr-only">Error:</span>
                                                    NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
                                                  </div>`);
      }

    }
  }).done(function () {
    UnloadImg();
  });
}
