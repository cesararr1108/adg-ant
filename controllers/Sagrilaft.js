var ArrCiudades = new Array();
var ArrDepartamentos = new Array();
var ArrActividades = new Array();
$(function () {
  LoadArrayCiudades();
  LoadArrayDepartamentos();
  LoadArrayActividades();
});

const docsDel = (id, option) => {
  Swal.fire({
    title: "¿Esta seguro?",
    text: "Esto no tiene reversa!",
    icon: "question",
    confirmButtonColor: "#82ED81",
    cancelButtonColor: "#FFA3A4",
    confirmButtonText: "Si,continuar",
    cancelButtonText: "No,cancelar",
    showLoaderOnConfirm: true,
    showCancelButton: true,
  }).then(async (result) => {
    if (result.value) {
      const data = {
        link: "../models/Sagrilaft.php",
        op: "D_DOC_SAGRILAFT",
        id: id,
        option: option
      };
      LoadImg('Guardando información...');
      try {
        const resp = await enviarPeticion(data);
        if (resp.status) {
          Swal.fire('Excelente', resp.msg, 'success');
          $('.form-cliente').val('');
        } else {
          Swal.fire('Error', resp.msg, 'error');
        }
        if (option == 1) {
          documentoSagrilaft();
        } else {
          tercerosDocs();
        }

        UnloadImg();
      } catch (e) {
        console.error(e);
        UnloadImg();
      }
    } else {
      Swal.fire('Cancelado', 'Eliminación cancelada!', 'warning');
    }
  });
}

const verPDF = async (id, titulo) => {
  const pdfUrl = 'https://app.pwmultiroma.com/sagrilaft/' + id + '.pdf';
  const iframe = $('<iframe>', {
    src: pdfUrl,
    frameborder: 0,
    width: '100%',
    height: '100%',
    allowfullscreen: true,
  });
  $("#modal-body-pdf").empty();
  $("#modal-body-pdf").append(iframe);
  $("#modal-tittle-pdf").empty();
  $("#modal-tittle-pdf").append(titulo);
  $("#ModalPDF").modal('show');
}

function EmpleadoAntiguedad_s() {
  var table = `<table class="form" width="100%">
				<thead>
					<tr>
						<td colspan="4">
							<div class="alert alert-default" role="alert">
								<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
								<span class="sr-only">Error:</span> Administración de antiguedad de empleados.
							</div>
						</td>
					</tr>
					<tr>
						<th>ID</th>
						<th>INICIO ANTIGUEDAD</th>
						<th>FIN ANTIGUEDAD</th>
						<th>RIESGO</th>
					</tr>
				</thead>
				<tbody>`;

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_ANTIGUEDAD",
      organizacion: $("#Organizacion").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {
          table += `<tr>
						<td>${data[i].id }</td>
						<td><input type="text" class="form-control" size="1" value="${data[i].inicio}"></td>
						<td><input type="text" class="form-control" size="1" value="${data[i].fin}"></td>
						<td>${data[i].riesgo}</td>'
					</tr>`;
        }
        table += `</body>
				  <tfoot>
					  <tr>
						  <th colspan="4">
							<button class="btn btn-success btn-sm">Guardar</button>
						  </th>
					  </tr>
				  </tfoot>
				  </table>`;
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
      }

    }
  });

}

function EmpleadoRecursos_s() {
  var table = `<table class="form" width="100%">
				<thead>
					<tr>
						<td colspan="4">
							<div class="alert alert-default" role="alert">
								<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
								<span class="sr-only">Error:</span> Administración de cargos que manejan recursos en la compañia.
							</div>
						</td>
					</tr>
					<tr>
						<th>ID</th>
						<th>DESCRIPCION</th>
						<th>RECURSOS</th>
						<th>RIESGO</th>
					</tr>
				</thead>
				<tbody>`;

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_RECURSOS",
      organizacion: $("#Organizacion").val()
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {
          var color = '';

          let op0 = '<option value="0">0 - SIN ASIGNAR</option>';
          let op1 = '<option value="1">1 - BAJO</option>';
          let op2 = '<option value="2">2 - MODERADO</option>';
          let op3 = '<option value="3">3 - CRITICO</option>';


          switch (parseInt(data[i].RIESGO)) {
            case 1:
              {
                color = 'style="background-color: green;"';
                op1 = '<option value="1" selected>1 - BAJO</option>';
              }
              break;
            case 2:
              {
                color = 'style="background-color: yellow;"';
                op2 = '<option value="2" selected>2 - MODERADO</option>';
              }
              break;
            case 3:
              {
                color = 'style="background-color: red;""';
                op3 = '<option value="3" selected>3 - CRITICO</option>';
              }
              break;
            default:
              {
                op0 = '<option value="0" selected>0 - SIN ASIGNAR</option>';
              }
          }

          let colorec = '';
          let opc0 = '<option value="">SIN ASIGNAR</option>';
          let opc1 = '<option value="NO">NO - BAJO</option>';
          let opc2 = '<option value="SI">SI - ALTO</option>';
          switch (data[i].RECURSO) {
            case 'NO':
              {
                colorec = 'style="background-color: green;"';
                opc1 = '<option value="NO" selected>NO - BAJO</option>';
              }
              break;
            case 'SI':
              {
                colorec = 'style="background-color: red;"';
                opc2 = '<option value="SI" selected>SI - ALTO</option>';
              }
              break;

          }
          table += '<tr>'
            + '<td>' + data[i].CODIGO + '</td>'
            + '<td>' + data[i].DESCRIPCION + '</td>'
            + '<td ' + colorec + '>'
            + '<select onChange="UpdateRiesgoCargos(1,\'' + data[i].CODIGO + '\',this)" class="form-control">' + opc0 + opc1 + opc2 + '</select>'
            + '</td>'
            + '<td ' + color + '>'
            + '<select onChange="UpdateRiesgoCargos(2,\'' + data[i].CODIGO + '\',this)" class="form-control form-control-sm">' + op0 + op1 + op2 + op3 + '</select>'
            + '</td>'
            + '</tr>';
        }
        table += '</body>'
          + '</table>';
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
      }

    }
  });

}

function UpdateRiesgoCargos(opc, id, ob) {
  var id = id;
  var valor = $(ob).val();

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "U_RECURSOS",
      opc: opc,
      id: id,
      valor: valor
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.error) {
        Swal.fire('Oops', data.descripcion, 'error');
      } else {
        Swal.fire('Excelente', data.descripcion, 'success');
      }
      EmpleadoRecursos_s();
    }
  });
}

function EmpleadoJurisdiccion_s() {
  var table = `<table class="table" width="100%">
				<thead>
					<tr>
						<td colspan="4">
							<div class="alert alert-default" role="alert">
								<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
								<span class="sr-only">Error:</span> Administración de riesgos segun la jurisdiccion.
							</div>
						</td>
					</tr>
					<tr>
						<th>COD.DEPARTAMENTO</th>
						<th>DEPARTAMENTO</th>
						<th>COD.CIUDAD</th>
						<th>CIUDAD</th>
						<th>RIESGO</th>
					</tr>
				</thead>
				<tbody>`;

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_JURISDICCION"
    }),
    dataType: "json",
    async: false,
    success: function (data) { // console.log({data});
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {
          var color = '';
          let op0 = '<option value="0">0 - SIN ASIGNAR</option>';
          let op1 = '<option value="1">1 - BAJO</option>';
          let op2 = '<option value="2">2 - MODERADO</option>';
          let op3 = '<option value="3">3 - CRITICO</option>';

          switch (parseInt(data[i].riesgo)) {
            case 1:
              {
                color = 'style="background-color: green;"';
                op1 = '<option value="1" selected>1 - BAJO</option>';
              }
              break;
            case 2:
              {
                color = 'style="background-color: yellow;"';
                op2 = '<option value="2" selected>2 - MODERADO</option>';
              }
              break;
            case 3:
              {
                color = 'style="background-color: red;""';
                op3 = '<option value="3" selected>3 - CRITICO</option>';
              }
              break;
            default:
              {
                op0 = '<option value="0" selected>0 - SIN ASIGNAR</option>';
              }
          }
          table += '<tr>'
            + '<td>' + data[i].cod_dpto + '</td>'
            + '<td>' + data[i].departamento + '</td>'
            + '<td>' + data[i].cod_ciudad + '</td>'
            + '<td>' + data[i].ciudad + '</td>'
            + '<td ' + color + '>'
            + '<select onChange="UpdateRiesgoJurisdiccion(\'' + data[i].cod_dpto + '\',\'' + data[i].cod_ciudad + '\',this)" class="form-control form-control-sm">' + op0 + op1 + op2 + op3 + '</select>'
            + '</td>'
            + '</tr>';
        }
        table += '</body>'
          + '<tfoot>'
          + '<tr>'
          + '<th colspan="4">'
          + '<button class="btn btn-success btn-sm">Guardar</button>'
          + '</th>'
          + '</tr>'
          + '</tfoot>'
          + '</table>';
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
      }

    }
  });

}

function EmpleadoMatriz_s() {
  var table = `<table class="table" width="100%" id = "TablaEmpleados">
		           <thead>
		            <tr>
					  <td colspan="16">
		                <div class="alert alert-default" role="alert">
						  <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
						  <span class="sr-only">Error:</span> Matriz de riesgo para empleados SAGRILAFT.</br></br>
		                  <button type="button" class="btn btn-primary" onclick="VerEscala(\'E\');" aria-label="Left Align">
						   <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Ver escala de riesgo
						  </button>
					   </div>
		              </td>
					</tr>
                     <tr>
					   <th colspan="11"><input type="text" class="form-control" id="filtroTablaEmpleados" placeholder="Filtro de búsqueda"></th>
					 </tr>
		             <tr>
		                <th>Riesgo</th>
						<th>Nit</th>
						<th>Nombres</th>
						<th>Cargo</th>
						<th>Vinculación</th>
		                <th>Criticidad</th>
						<th>Ciudad</th>
						<th>Departamento</th>
						<th>Ingreso</th>
						<th>Recursos</th>
						<th>Antiguedad</th>						
		             </tr>
		           </thead>
		           <tbody>`;
  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_MATRIZ_EMPLEADO"
    }),
    beforeSend: function () {
      LoadImg('CARGANDO INFORMACIÓN...');
    },
    dataType: "json",
    async: true,
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (row) {
          let colorRiesgo = `<button type="button" class="btn btn-primary btn-riesgo" onclick="Verinfo('${row.CODIGO_SAP}')">
												<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Falta Info.
											   </button>`;
          //RIESGO JURISDICCION-------------------------------------------------------------------------
          let expresion = new RegExp(row.CIUDAD, "i");

          let filtro = ArrCiudades.filter(ArrCiudades => expresion.test(ArrCiudades.descripcion));
          let riesgoJursidiccion = '';
          if (filtro.length > 0) {
            riesgoJursidiccion = filtro[0].riesgo;
          } else {
            console.log(row);
          }

          //RIESGO ANTIGUERDAD--------------------------------------------------------------------------
          let riesgoAntiguedad = 0;
          if (row.ANTIGUEDAD <= 5) {
            riesgoAntiguedad = 1;
          } else if (row.ANTIGUEDAD > 5 && row.ANTIGUEDAD < 10) {
            riesgoAntiguedad = 2;
          } else {
            riesgoAntiguedad = 3;
          }
          //RIESGO RECURSOS------------------------------------------------------------------------------
          let riesgoRecurso = 1;
          if (row.RECURSO == 'SI') {
            riesgoRecurso = 3;
          }
          //SUMATORIA DE RIESGOS-------------------------------------------------------------------------
          let sumRiesgo = parseInt(riesgoJursidiccion) + parseInt(riesgoAntiguedad) + parseInt(riesgoRecurso) + parseInt(row.RIESGO);
          if (parseInt(row.RIESGO) > 0 && row.RECURSO != '') {
            if (sumRiesgo <= 4) {
              colorRiesgo = `<button type="button" class="btn btn-success btn-riesgo" onclick="Verinfo('${row.CODIGO_SAP}')">
													<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Bajo.
												   </button>`;
            } else if (sumRiesgo > 4 && sumRiesgo < 9) {
              colorRiesgo = `<button type="button" class="btn btn-warning btn-riesgo" onclick="Verinfo('${row.CODIGO_SAP}')">
													<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Moderado.
												   </button>`;
            } else if (sumRiesgo >= 9) {
              colorRiesgo = `<button type="button" class="btn btn-danger btn-riesgo" onclick="Verinfo('${row.CODIGO_SAP}')">
													<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Critico.
												   </button>`;
            }
          }

          table += `<tr>
                                        <td>${colorRiesgo}</td>
										<td>${row.IDENTIFICACION}</td>
										<td>${row.NOMBRES}</td>
										<td>${row.CARGO}</td>
                                        <td>${row.VINCULACION}</td>
										<td>${row.RIESGO}</td>
										<td>${row.CIUDAD}</td>
										<td>${row.DPTO}</td>
										<td>${row.FH_CONTRATO}</td>
										<td>${row.RECURSO}</td>
										<td>${row.ANTIGUEDAD}</td>
									  </tr>
									  <tr>
										<td colspan="12" style="display:none;" id="tr_${row.CODIGO_SAP}">
										 <table width="100%">
										   <body>
											 <tr>
											   <td width="20%"><b>Riesgo Antiguedad</b></td>
											   <td>${riesgoAntiguedad}</td>
											 </tr>
                                             <tr>
											   <td><b>Riesgo cargo</b></td>
											   <td>${row.RIESGO}</td>
											 </tr>
                                             <tr>
											   <td><b>Riesgo Jurisdiccion</b></td>
											   <td>${riesgoJursidiccion}</td>
											 </tr>
                                             <tr>
											   <td><b>Riesgo Manejo Recursos</b></td>
											   <td>${riesgoRecurso}</td>
											 </tr>
                                             <tr>
											   <td><b>Sumatoria de Riesgos</b></td>
											   <td>${sumRiesgo}</td>
											 </tr>
										   </body>
										 </table>
										</td>
									  </tr>`;
        });
        table += `</tbody>
						     </table>`;
        $("#FormResult").html(table);
        $("#filtroTablaEmpleados").keyup(function () {
          theTable = $("#TablaEmpleados > tbody > tr");
          var value = $(this).val().toLowerCase();
          theTable.filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
          });
        });

      }
    }
  }).done(function () {
    UnloadImg();
  });


}

function ClienteMatriz_s() {
  var table = `<table class="table" width="100%" id="TablaClientes">
		           <thead>
		            <tr>
					  <td colspan="4">
		                <div class="alert alert-default" role="alert">
						  <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
						  <span class="sr-only">Error:</span> Matriz de riesgo para clientes SAGRILAFT.</br></br>
		                  <button type="button" class="btn btn-primary" onclick="VerEscala(\'C\');" aria-label="Left Align">
						   <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Ver escala de riesgo
						  </button>
					   </div>
		              </td>
					</tr>
                     <tr>
					   <th colspan="11"><input type="text" class="form-control" id="filtroTablaClientes" placeholder="Filtro de búsqueda"></th>
					 </tr>
		             <tr>
		                <th>Riesgo</th>
						<th>Código</th>
						<th>Razón</th>
		                <th>NIT</th>
		                <th>Tipo Cliente</th>
		                <th>Tipo Persona</th>
		                <th>Ciudad</th>
		                <th>Departamento</th>
		                <th>Pais</th>
		                <th>Condición Pago</th>
		                <th>Cupo</th>
		             </tr>
		           </thead>
		           <tbody>`;
  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_MATRIZ_CLIENTE"
    }),
    beforeSend: function () {
      LoadImg('CARGANDO INFORMACIÓN MATRIZ DE CLIENTE...');
    },
    dataType: "json",
    async: true,
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (row) {

          let sumRiesgo = parseInt(row.riesgo_jurisdiccion) + parseInt(row.riesgo_ciiu) + parseInt(row.riesgo_cond_pago) + parseInt(row.riesgo_cupo) + parseInt(row.riesgo_consumo) + parseInt(row.riesgo_tipo_cliente);

          let colorRiesgo = `<button type="button" class="btn btn-primary btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
											<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Falta Info.
										   </button>`;
          if (row.riesgo_jurisdiccion > 0 && row.riesgo_ciiu > 0 && row.riesgo_cond_pago > 0 && row.riesgo_cupo > 0 && row.riesgo_consumo > 0 && row.riesgo_tipo_cliente > 0) {

            if (sumRiesgo <= 8) {
              colorRiesgo = `<button type="button" class="btn btn-success btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
												<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Bajo.
											   </button>`;
            } else if (sumRiesgo > 8 && sumRiesgo < 14) {
              colorRiesgo = `<button type="button" class="btn btn-warning btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
												<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Moderado.
											   </button>`;
            } else if (sumRiesgo >= 14) {
              colorRiesgo = `<button type="button" class="btn btn-danger btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
												<span class="glyphicon glyphicon-dashboard"  aria-hidden="true"></span> Critico.
											   </button>`;
            }

          }

          table += `<tr>
                                    <td align="center">${colorRiesgo}</td>
									<td>${row.codigo_sap}</td>
									<td>${row.razon_social}</td>
									<td>${row.nit}</td>
									<td>${row.tipo_cliente}</td>
									<td>${row.tipo_persona}</td>
									<td>${row.ciudad}</td>
									<td>${row.dpto}</td>
									<td>${row.pais}</td>
									<td>${row.desc_condicion}</td>
									<td>${formatNum(row.cupo_credito,'$')}</td>
                                  </tr>
                                  <tr>
                                    <td colspan="12" style="display:none;" id="tr_${row.codigo_sap}">
                                     <table width="100%">
                                       <body>
                                         <tr>
                                           <td><b>Actividad Económica</b></td>
                                           <td>${row.actividad_economica}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Promedio consumo</b></td>
                                           <td>${formatNum(row.consumo,'$')}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Riesgo Jurisdicción</b></td>
                                           <td>${row.riesgo_jurisdiccion}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Riesgo Actividad Económica</b></td>
                                           <td>${row.riesgo_ciiu}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Riesgo Forma de Pago</b></td>
                                           <td>${row.riesgo_cond_pago}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Riesgo Cupo de Crédito</b></td>
                                           <td>${row.riesgo_cupo}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Riesgo Consumo</b></td>
                                           <td>${row.riesgo_consumo}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Riesgo Tipo Cliente</b></td>
                                           <td>${row.riesgo_tipo_cliente}</td>
                                         </tr>
                                         <tr>
                                           <td><b>Total Riesgos</b></td>
                                           <td>${sumRiesgo}</td>
                                         </tr>
                                       </body>
                                     </table>
                                    </td>
                                  </tr>`;
        });
        table += '</tbody>'
          + '</table>';
        $("#FormResult").html(table);
        $("#filtroTablaClientes").keyup(function () {
          theTable = $("#TablaClientes > tbody > tr");
          var value = $(this).val().toLowerCase();
          theTable.filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
          });
        });
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
      }
    }
  }).done(function () {
    UnloadImg();
  });

}

function Verinfo(codigo) {
  $("#tr_" + codigo).toggle();
}

function ClienteCondicionPago_s() {
  var table = '<table class="table" width="100%">'
    + '<thead>'
    + '<tr>'
    + '<td colspan="4">'
    + '<div class="alert alert-default" role="alert">'
    + '<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>'
    + '<span class="sr-only">Error:</span> Administración de riesgos segun la condición de pago.'
    + '</div>'
    + '</td>'
    + '</tr>'
    + '<tr>'
    + '<th>CONDICION</th>'
    + '<th>DESCRIPCION</th>'
    + '<th>DESCUENTO</th>'
    + '<th>DIAS</th>'
    + '<th>RIESGO</th>'
    + '</tr>'
    + '</thead>'
    + '<tbody>';

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_CONDICIONES_PAGO_CLIENTE"
    }),
    dataType: "json",
    async: false,
    success: function (data) { //console.log({data});
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {

          let op0 = '<option value="0">0 - SIN ASIGNAR</option>';
          let op1 = '<option value="1">1 - BAJO</option>';
          let op2 = '<option value="2">2 - MODERADO</option>';
          let op3 = '<option value="3">3 - CRITICO</option>';
          var color = '';
          switch (parseInt(data[i].riesgo)) {
            case 1:
              {
                color = 'style="background-color: green;"';
                op1 = '<option value="1" selected>1 - BAJO</option>';
              }
              break;
            case 2:
              {
                color = 'style="background-color: yellow;"';
                op2 = '<option value="2" selected>2 - MODERADO</option>';
              }
              break;
            case 3:
              {
                color = 'style="background-color: red;""';
                op3 = '<option value="3" selected>3 - CRITICO</option>';
              }
              break;
            default:
              {
                op0 = '<option value="0" selected>0 - SIN ASIGNAR</option>';
              }
              break;
          }

          table += '<tr>'
            + '<td>' + data[i].condicion + '</td>'
            + '<td>' + data[i].descripcion + '</td>'
            + '<td>' + parseInt(data[i].descuento) + '</td>'
            + '<td>' + parseInt(data[i].dias) + '</td>'
            + '<td ' + color + '>'
            + '<select onChange="UpdateRiesgoCondicion(\'' + data[i].condicion + '\',this)" class="form-control form-control-sm">' + op0 + op1 + op2 + op3 + '</select>'
            + '</td>'
            + '</tr>';
        }
        table += '</body>'
          + '<tfoot>'
          + '<tr>'
          + '<th colspan="4">'
          + '<button class="btn btn-success btn-sm">Guardar</button>'
          + '</th>'
          + '</tr>'
          + '</tfoot>'
          + '</table>';
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
      }

    }
  });
}


function ActividadEconomica_s() {
  var table = '<table class="table" width="100%">'
    + '<thead>'
    + '<tr>'
    + '<td colspan="4">'
    + '<div class="alert alert-default" role="alert">'
    + '<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>'
    + '<span class="sr-only">Error:</span> Administración de actividades economicas.'
    + '</div>'
    + '</td>'
    + '</tr>'
    + '<tr>'
    + '<th>ID</th>'
    + '<th>CODIGO</th>'
    + '<th>ACTIVIDAD</th>'
    + '<th>RIESGO</th>'
    + '</tr>'
    + '</thead>'
    + '<tbody>';

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_ACTIVIDAD_ECONOMICA"
    }),
    dataType: "json",
    async: false,
    success: function (data) { //console.log({data});
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {

          let op0 = '<option value="0">0 - SIN ASIGNAR</option>';
          let op1 = '<option value="1">1 - BAJO</option>';
          let op2 = '<option value="2">2 - MODERADO</option>';
          let op3 = '<option value="3">3 - CRITICO</option>';
          var color = '';
          switch (parseInt(data[i].RIESGO)) {
            case 1:
              {
                color = 'style="background-color: green;"';
                op1 = '<option value="1" selected>1 - BAJO</option>';
              }
              break;
            case 2:
              {
                color = 'style="background-color: yellow;"';
                op2 = '<option value="2" selected>2 - MODERADO</option>';
              }
              break;
            case 3:
              {
                color = 'style="background-color: red;""';
                op3 = '<option value="3" selected>3 - CRITICO</option>';
              }
              break;
            default:
              {
                op0 = '<option value="0" selected>0 - SIN ASIGNAR</option>';
              }
              break;
          }

          table += '<tr>'
            + '<td>' + data[i].ID + '</td>'
            + '<td>' + data[i].CODIGO + '</td>'
            + '<td>' + data[i].DESCRIPCION + '</td>'
            + '<td ' + color + '>'
            + '<select onChange="UpdateRiesgoActividad(\'' + data[i].ID + '\',this)" class="form-control form-control-sm">' + op0 + op1 + op2 + op3 + '</select>'
            + '</td>'
            + '</tr>';
        }
        table += '</body>'
          + '</table>';
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
          + '</div>');
      }

    }
  });
}


function CupoCredito_s(tipo) {
  var table = `<table class="table" width="100%" id="tableCupoCreditos">
				<thead>
					<tr>
						<td colspan="5">
							<div class="alert alert-default" role="alert">
								<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
								<span class="sr-only">Error:</span> Administración de riesgos segun el cupo de crédito.
							</div>
						</td>
					</tr>
					<tr>
						<th>ID</th>
						<th>CUPO INICIAL</th>
						<th>CUPO FINAL</th>
						<th>TIPO</th>
						<th>RIESGO</th>
					</tr>
				</thead>
				<tbody>`;
  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_RIESGOS_CUPO",
      tipo: tipo
    }),
    dataType: "json",
    async: false,
    success: function (data) { //console.log({data});
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {
          var color = '';
          table += `<tr>
					  <td>${data[i].ID}</td>
					  <td><input class="form-control" type="text"  onKeyPress="return vnumeros(event)" value="${data[i].CUPO_INICIAL}"></td>
					  <td><input class="form-control" type="text"  onKeyPress="return vnumeros(event)" value="${data[i].CUPO_FINAL}"></td>
					  <td>${data[i].TIPO}</td>
					  <td>${data[i].RIESGO}</td>
      				</tr>`;
        }
        table += `</body>
					<tfoot>
						<tr>
							<th colspan="4">
								<button class="btn btn-success btn-sm" onclick="UpdateCuposRiesgos()">Guardar</button>
							</th>
						</tr>
					</tfoot>
					</table>`;
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							   </div>`);
      }


    }
  });
}

function Transacciones_s(tipo) {
  var table = '<table class="table" width="100%" id="tableTransaccionesRiesgos">'
    + '<thead>'
    + '<tr>'
    + '<td colspan="4">'
    + '<div class="alert alert-default" role="alert">'
    + '<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>'
    + '<span class="sr-only">Error:</span> Administración de riesgos segun el valor de las transacciones.'
    + '</div>'
    + '</td>'
    + '</tr>'
    + '<tr>'
    + '<th>ID</th>'
    + '<th>MONTO INICIAL</th>'
    + '<th>MONTO FINAL</th>'
    + '<th>TIPO</th>'
    + '<th>RIESGO</th>'
    + '</tr>'
    + '</thead>'
    + '<tbody>';
  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_RIESGOS_TRANSACCIONES",
      tipo: tipo
    }),
    dataType: "json",
    async: false,
    success: function (data) { //console.log({data});
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {
          var color = '';
          table += '<tr>'
            + '<td>' + data[i].ID + '</td>'
            + '<td><input class="form-control" type="text"  onKeyPress="return vnumeros(event)" value="' + data[i].MONTO_INICIAL + '"></td>'
            + '<td><input class="form-control" type="text"  onKeyPress="return vnumeros(event)" value="' + data[i].MONTO_FINAL + '"></td>'
            + '<td>' + data[i].TIPO + '</td>'
            + '<td>' + data[i].RIESGO + '</td>'
            + '</tr>';
        }
        table += '</body>'
          + '<tfoot>'
          + '<tr>'
          + '<th colspan="4">'
          + '<button class="btn btn-success btn-sm" onclick="UpdateTransaccionesRiesgos()">Guardar</button>'
          + '</th>'
          + '</tr>'
          + '</tfoot>'
          + '</table>';
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
          + '</div>');
      }

    }
  });
}

function TipoClientes_s() {
  var table = '<table class="table" width="100%">'
    + '<thead>'
    + '<tr>'
    + '<td colspan="4">'
    + '<div class="alert alert-default" role="alert">'
    + '<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>'
    + '<span class="sr-only">Error:</span> Administración de riesgos segun el tipo (grupo) de clientes.'
    + '</div>'
    + '</td>'
    + '</tr>'
    + '<tr>'
    + '<th>GRUPO</th>'
    + '<th>DESCRIPCION</th>'
    + '<th>RIESGO</th>'
  '</tr>'
  + '</thead>'
  + '<tbody>';

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_GRUPO_CLIENTE"
    }),
    dataType: "json",
    async: false,
    success: function (data) { //console.log({data});
      if (data.length > 0) {
        for (var i = 0; i <= data.length - 1; i++) {

          let op0 = '<option value="0">0 - SIN ASIGNAR</option>';
          let op1 = '<option value="1">1 - BAJO</option>';
          let op2 = '<option value="2">2 - MODERADO</option>';
          let op3 = '<option value="3">3 - CRITICO</option>';
          var color = '';
          switch (parseInt(data[i].riesgo)) {
            case 1:
              {
                color = 'style="background-color: green;"';
                op1 = '<option value="1" selected>1 - BAJO</option>';
              }
              break;
            case 2:
              {
                color = 'style="background-color: yellow;"';
                op2 = '<option value="2" selected>2 - MODERADO</option>';
              }
              break;
            case 3:
              {
                color = 'style="background-color: red;""';
                op3 = '<option value="3" selected>3 - CRITICO</option>';
              }
              break;
            default:
              {
                op0 = '<option value="0" selected>0 - SIN ASIGNAR</option>';
              }
              break;
          }

          table += '<tr>'
            + '<td>' + data[i].grupo + '</td>'
            + '<td>' + data[i].descripcion + '</td>'
            + '<td ' + color + '>'
            + '<select onChange="UpdateRiesgoGrupo(\'' + data[i].grupo + '\',this)" class="form-control form-control-sm">' + op0 + op1 + op2 + op3 + '</select>'
            + '</td>'
            + '</tr>';
        }
        table += '</body>'
          + '<tfoot>'
          + '<tr>'
          + '<th colspan="4">'
          + '<button class="btn btn-success btn-sm">Guardar</button>'
          + '</th>'
          + '</tr>'
          + '</tfoot>'
          + '</table>';
        $("#FormResult").html(table);
      } else {
        $("#FormResult").html('<div class="alert alert-danger" role="alert">'
          + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
          + '<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
          + '</div>');
      }

    }
  });
}
//-----
function UpdateRiesgoGrupo(id, ob) {
  var id = id;
  var riesgo = $(ob).val();

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "U_GRUPO_CLIENTE",
      id: id,
      riesgo: riesgo
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.error) {
        Swal.fire('Oops', data.descripcion, 'error');
      } else {
        Swal.fire('Excelente', data.descripcion, 'success');
      }
      TipoClientes_s();
    }
  });
}

function UpdateTransaccionesRiesgos() {
  $("#tableTransaccionesRiesgos tbody tr").each(function () {
    var id = $.trim($(this).find('td').eq(0).html());
    var monto_ini = $.trim($(this).find('td').eq(1).find('input').val());
    var monto_fin = $.trim($(this).find('td').eq(2).find('input').val());
    var tipo = $.trim($(this).find('td').eq(3).html());

    $.ajax({
      encoding: "UTF-8",
      url: "../models/Sagrilaft.php",
      global: false,
      type: "POST",
      data: ({
        op: "U_RIESGOS_TRANSACCIONES",
        id: id,
        monto_ini: monto_ini,
        monto_fin: monto_fin,
        tipo: tipo
      }),
      dataType: "html",
      async: false,
      success: function (data) {
        if (data.error) {
          Swal.fire('Oops', data.descripcion, 'error');
        } else {
          Swal.fire('Excelente', data.descripcion, 'success');
        }

      }
    });
  });
}
//Actualizaciones de riesgos
function UpdateCuposRiesgos() {
  $("#tableCupoCreditos tbody tr").each(function () {
    var id = $.trim($(this).find('td').eq(0).html());
    var cupo_ini = $.trim($(this).find('td').eq(1).find('input').val());
    var cupo_fin = $.trim($(this).find('td').eq(2).find('input').val());
    var tipo = $.trim($(this).find('td').eq(3).html());

    $.ajax({
      encoding: "UTF-8",
      url: "../models/Sagrilaft.php",
      global: false,
      type: "POST",
      data: ({
        op: "U_CUPO_CREDITO",
        id: id,
        cupo_ini: cupo_ini,
        cupo_fin: cupo_fin,
        tipo: tipo
      }),
      dataType: "json",
      async: false,
      success: function (data) {
        if (data.error) {
          Swal.fire('Oops', data.descripcion, 'error');
        } else {
          Swal.fire('Excelente', data.descripcion, 'success');
        }

      }
    });
  });
}

function UpdateRiesgoActividad(id, ob) {
  var id = id;
  var riesgo = $(ob).val();

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "U_ACTIVIDAD_ECONOMICA",
      id: id,
      riesgo: riesgo
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.error) {
        Swal.fire('Oops', data.descripcion, 'error');
      } else {
        Swal.fire('Excelente', data.descripcion, 'success');
      }
      ActividadEconomica_s();
    }
  });
}


function UpdateRiesgoCondicion(condicion, ob) {
  var condicion = condicion;
  var riesgo = $(ob).val();
  console.log({
    op: "U_CONDICIONES_PAGO_CLIENTE",
    condicion: condicion,
    riesgo: riesgo
  });
  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "U_CONDICIONES_PAGO_CLIENTE",
      condicion: condicion,
      riesgo: riesgo
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.error) {
        Swal.fire('Oops', data.descripcion, 'error');
      } else {
        Swal.fire('Excelente', data.descripcion, 'success');
      }
      ClienteCondicionPago_s();
    }
  });

}

function UpdateRiesgoJurisdiccion(dpto, ciudad, ob) {

  var dpto = dpto;
  var ciudad = ciudad;
  var riesgo = $(ob).val();

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "U_CIUDADES_RIESGO",
      dpto: dpto,
      ciudad: ciudad,
      riesgo: riesgo
    }),
    dataType: "json",
    async: false,
    success: function (data) {
      if (data.error) {
        Swal.fire('Oops', data.descripcion, 'error');
      } else {
        Swal.fire('Excelente', data.descripcion, 'success');
      }
      EmpleadoJurisdiccion_s();
    }
  });
}

function VerEscala(tipo) {
  if (tipo == 'E') { //Empleado
    $("#ModalRiesgoEmp").modal("show");
  } else if (tipo == 'C') {
    $("#ModalRiesgoCli").modal("show");
  } else if (tipo == 'P') {
    $("#ModalRiesgoProv").modal("show");
  }

}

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


function LoadArrayCiudades() {
  $.ajax({
    type: "POST",
    url: "../models/Sagrilaft.php",
    dataType: "json",
    async: false,
    beforeSend: function () {},
    data: {
      op: "S_CIUDADES",
    },
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (d) {
          ArrCiudades.push({
            'ciudad': d.ciudad,
            'descripcion': d.descripcion,
            'departamento': d.departamento,
            'pais': d.pais,
            'id': d.id,
            'tipo_zona': d.tipo_zona,
            'riesgo': d.riesgo
          });
        });
      }

    }
  });
}

function LoadArrayDepartamentos() {
  $.ajax({
    type: "POST",
    url: "../models/Sagrilaft.php",
    dataType: "json",
    async: false,
    beforeSend: function () {},
    data: {
      op: "S_DEPARTAMENTOS",
    },
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (d) {
          ArrDepartamentos.push({
            'descripcion': d.descripcion,
            'codigo': d.departamento
          });
        });

      }

    }
  });
}

function LoadArrayActividades() {
  $.ajax({
    type: "POST",
    url: "../models/Sagrilaft.php",
    dataType: "json",
    async: false,
    beforeSend: function () {},
    data: {
      op: "S_ACTIVIDADES",
    },
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (d) {
          ArrActividades.push({
            'descripcion': d.descripcion,
            'codigo': d.codigo
          });
        });

      }

    }
  });
}

function ProveedorMatriz_s() {
  var table = `<table class="table" width="100%" id = "TablaProveedores">
		           <thead>
		            <tr>
					  <td colspan="16">
		                <div class="alert alert-default" role="alert">
						  <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
						  <span class="sr-only">Error:</span> Matriz de riesgo para proveedores SAGRILAFT.</br></br>
		                  <button type="button" class="btn btn-primary" onclick="VerEscala(\'P\');" aria-label="Left Align">
						   <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Ver escala de riesgo
						  </button>
					   </div>
		              </td>
					</tr>
                     <tr>
					   <th colspan="12"><input type="text" class="form-control" id="filtroTablaProveedores" placeholder="Filtro de búsqueda"></th>
					 </tr>
		             <tr>
		                <th>Riesgo</th>
 						<th>Codigo</th>
						<th>Nit</th>
						<th>Nombres</th>
						<th>Codigo CIIU</th>
						<th>Actividad Economica</th>
		                <th>Tipo Persona</th>
						<th>Ciudad</th>
						<th>Departamento</th>
						<th>Forma Pago</th>
						<th>Promedio Compras</th>
						<th>Ultima Orden</th>						
		             </tr>
		           </thead>
		           <tbody>`;
  $.ajax({
    type: "POST",
    url: "../models/Sagrilaft.php",
    dataType: "json",
    async: true,
    beforeSend: function () {
      LoadImg('CARGANDO Y ACTUALIZANDO INFORMACION DE PROVEEDORES...');
    },
    data: {
      op: "S_MATRIZ_PROVEEDORES",
    },
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (row) {

          sumRiesgo = parseInt(row.riesgo_jurisdiccion) + parseInt(row.riesgo_cond_pago) + parseInt(row.riesgo_tipo_servicio) + parseInt(row.riesgo_compras);
          colorRiesgo = '';
          if (sumRiesgo <= 7) {
            colorRiesgo = `<button type="button" class="btn btn-success btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
							  <span class="glyphicon glyphicon-dashboard" aria-hidden="true"></span> Bajo.
						   </button>`;
          } else if (sumRiesgo > 7 && sumRiesgo <= 11) {
            colorRiesgo = `<button type="button" class="btn btn-warning btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
							  <span class="glyphicon glyphicon-dashboard" aria-hidden="true"></span> Moderado.
						   </button>`;
          } else if (colorRiesgo > 11) {
            colorRiesgo = `<button type="button" class="btn btn-danger btn-riesgo" onclick="Verinfo('${row.codigo_sap}')">
							  <span class="glyphicon glyphicon-dashboard" aria-hidden="true"></span> Critico.
						   </button>`;
          }

          table += `<tr>
						<td>${colorRiesgo}</td>
						<td>${row.codigo_sap}</td>
						<td>${row.nit}</td>
						<td>${row.razon_social}</td>
						<td>${row.ciiu}</td>
						<td>${row.actividad_economica}</td>
						<td>${row.tipo_persona}</td>
						<td>${row.ciudad}</td>
						<td>${row.dpto}</td>
						<td>${row.desc_condicion}</td>
						<td>${formatNum( row.compras,'$')}</td>
						<td>-</td>
					</tr>
					<tr>
						<td colspan="12" style="display:none;" id="tr_${row.codigo_sap}">
						 <table width="100%">
						   <body>
							 <tr>
							   <td width="20%"><b>Riesgo Jurisdicción</b></td>
							   <td>${row.riesgo_jurisdiccion}</td>
							 </tr>
							 <tr>
							   <td><b>Riesgo forma Pago</b></td>
							   <td>${row.riesgo_cond_pago}</td>
							 </tr>
							 <tr>
							   <td><b>Riesgo tipo servicio</b></td>
							   <td>${row.riesgo_tipo_servicio}</td>
							 </tr>
							 <tr>
							   <td><b>Riesgo promedio compra mensual</b></td>
							   <td>${row.riesgo_compras}</td>
							 </tr>
							 <tr>
							   <td><b>Sumatoria de Riesgos</b></td>
							   <td>${sumRiesgo}</td>
							 </tr>
						   </body>
						 </table>
						</td>
					  </tr>`;
        });
        table += `</tbody>
				 </table>`;
        $("#FormResult").html(table);
        $("#filtroTablaProveedores").keyup(function () {
          theTable = $("#TablaProveedores > tbody > tr");
          var value = $(this).val().toLowerCase();
          theTable.filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
          });
        });
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
								</div>`);
      }

    }
  }).done(function () {
    UnloadImg();
  });
}

function ProveedorJurisdiccion_s() {
  var table = `<table class="table" width="100%" id="TableProveedoresJurisdiccion">
				<thead>
					<tr>
						<td colspan="4">
							<div class="alert alert-default" role="alert">
								<span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
								<span class="sr-only">Error:</span> Administración de proveedores (Jurisdiccion & CIIU)
							</div>
						</td>
					</tr>
					<tr>
					   <th colspan="12"><input type="text" class="form-control" id="filtroTableProveedoresJurisdiccion" placeholder="Filtro de búsqueda"></th>
					 </tr>
					<tr>
						<th>Codigo</th>
						<th>Razón</th>
						<th>Departamento</th>
						<th>Ciudad</th>
						<th>CIIU (Actividad)</th>
						<th>Actualizar</th>
					</tr>
				</thead>
				<tbody>`;

  $.ajax({
    encoding: "UTF-8",
    url: "../models/Sagrilaft.php",
    global: false,
    type: "POST",
    data: ({
      op: "S_JURISDICCION_PROV"
    }),
    beforeSend: function () {
      LoadImg('CARGANDO INFORMACIÓN...');
    },
    dataType: "json",
    async: true,
    success: function (data) {
      if (data.length > 0) {
        data.forEach(function (row) {
          var slcCiudad = crearSelectCiudades(row.cod_ciudad, row.cod_dpto, row.codigo_sap);
          var slcDpto = crearSelectDpto(row.cod_dpto, row.codigo_sap);
          var slcCIIU = crearSelectCIIU(row.actividad_economica);
          table += `<tr>
						<td>${row.codigo_sap}</td>
						<td>${row.razon_social}</td>
						<td>${slcDpto}</td>
						<td id="trId${row.codigo_sap}">${slcCiudad}</td>
						<td>${slcCIIU}</td>
						<td align="center">
							<button type="button" class="btn btn-info" data-dismiss="modal" onclick="updateJurisdiccionProv(this)">
								<span class="glyphicon glyphicon-send" aria-hidden="true"></span>
							</button>
						</td>
					  </tr>`;
        });
        table += `</tbody>
				 </table>`;
        $("#FormResult").html(table);
        $("#filtroTableProveedoresJurisdiccion").keyup(function () {
          theTable = $("#TableProveedoresJurisdiccion > tbody > tr");
          var value = $(this).val().toLowerCase();
          theTable.filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
          });
        });
      } else {
        $("#FormResult").html(`<div class="alert alert-danger" role="alert">
								  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
								  <span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
							  </div>`);
      }

    }
  }).done(function () {
    UnloadImg();
  });

}

function crearSelectDpto(codDpto, codSap) {
  var idSlc = "slcDpto" + $.trim(codSap);
  var selectHTML = `<select onchange="crearSelectCiudades('','',${codSap},1)" class="form-control form-control-sm" id="${idSlc}">`;
  var sw = 0;
  ArrDepartamentos.forEach(function (depto) {
    var selected = '';
    if (depto.codigo === $.trim(codDpto)) {
      selected = 'selected';
      sw = 1;
    }
    selectHTML += '<option value="' + depto.codigo + '" ' + selected + '>' + depto.descripcion + '</option>';
  });
  if (sw == 0) {
    selectHTML += '<option value="" selected>Seleccionar</option>';
  }

  selectHTML += '</select>';
  return selectHTML;
}

function crearSelectCiudades(codCiudad, codDpto, codSap, option = 0) {
  /*El option se utiliza depende si se llama desde la creacion de la tabla o en el evento chage del dpto*/

  var selectHTML = `<select class="form-control form-control-sm">`;
  var sw = 0;
  if (option === 0) {
    ArrCiudades.forEach(function (dato) {
      if (dato.departamento === $.trim(codDpto)) {
        var selected = '';
        if (dato.ciudad === $.trim(codCiudad)) {
          selected = 'selected';
          sw = 1;
        }
        selectHTML += '<option value="' + dato.ciudad + '" ' + selected + '>' + dato.descripcion + '</option>';
      }
    });
    if (sw == 0) {
      selectHTML += '<option value="" selected>Seleccionar</option>';
    }

    selectHTML += '</select>';
  } else {
    codDpto = $("#slcDpto" + codSap).val();
    ArrCiudades.forEach(function (dato) {
      if (dato.departamento === $.trim(codDpto)) {
        selectHTML += '<option value="' + dato.ciudad + '">' + dato.descripcion + '</option>';
      }
    });
    selectHTML += '</select>';
    $("#trId" + $.trim(codSap)).html(selectHTML);
  }

  return selectHTML;
}

function crearSelectCIIU(actividad) {
  var selectHTML = `<select class="form-control form-control-sm">`;
  var sw = 0;
  ArrActividades.forEach(function (dato) {
    var selected = '';
    if (dato.codigo === $.trim(actividad)) {
      selected = 'selected';
      sw = 1;
    }
    selectHTML += '<option value="' + dato.codigo + '" ' + selected + '>' + dato.codigo + ' - ' + dato.descripcion + '</option>';
  });
  if (sw == 0) {
    selectHTML += '<option value="" selected>Seleccionar</option>';
  }

  selectHTML += '</select>';
  return selectHTML;
}

function updateJurisdiccionProv(ob) {
  var obj = $(ob).parent().parent();
  var codigo_sap = obj.find('td').eq(0).html();
  var departamento = obj.find('td').eq(2).find('select').val();
  var ciudad = obj.find('td').eq(3).find('select').val();
  var ciiu = obj.find('td').eq(4).find('select').val();

  Swal.fire({
    title: '¿Realmente desea actualizar este proveedor?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Actualizar',
    cancelButtonText: 'Cancelar',
    cancelButtonColor: '#d33',
    showLoaderOnConfirm: true,
    preConfirm: () => {
      $.ajax({
        type: "POST",
        url: "../models/Sagrilaft.php",
        dataType: "json",
        async: false,
        beforeSend: function () {},
        data: {
          op: "U_PROVEEDOR",
          codigo_sap,
          departamento,
          ciudad,
          ciiu
        },
        success: function (data) {
          if (data.OK) {
            Swal.fire('Excelente', data.Msg, 'success')
          } else {
            Swal.fire('Error', data.Msg, 'error')
          }
        },
        error: function (xhr, status, error) {
          console.error(xhr.responseText);
          Swal.fire('Error!', 'Se ha producido un error actualizando los datos', 'error');
        }
      })
    }
  });

}

function Cliente_doc() {
  $("#FormResult").load('SagrilaftDocCliente.php');
}

function Empleados_doc() {
  $("#FormResult").load('SagrilaftDocEmpleado.php');
}

function Proveedores_doc() {
  $("#FormResult").load('SagrilaftDocProveedor.php');
}

function Documentos_Sagrilaft() {
  $("#FormResult").load('SagrilaftDocumentos.php');
}
