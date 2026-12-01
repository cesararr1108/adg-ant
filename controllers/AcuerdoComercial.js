function ZonasVentas(callback) {
  $.ajax({
    url: "../models/AcuerdoComercial.php",
    global: false,
    type: "POST",
    data: ({
      op: "ZonasVentas",
      ofi_ventas: $("#Oficinas").val()
    }),
    dataType: "json",
    success: function (data) {
      var tmp = '';
      var zonas = '';
      // Agrega la opción "TODAS LAS ZONAS" primero
      tmp = '<option value="TODAS">TODAS LAS ZONAS</option>';
      // Agrega las zonas obtenidas de la solicitud AJAX
      for (var i = 0; i < data.length; i++) {
        tmp += '<option value="' + data[i].ZONA_VENTAS + '">' + data[i].ZONA_VENTAS + ' - ' + data[i].ZONA_DESCRIPCION + '</option>';
      }
      zonas += tmp;
      if (typeof callback === 'function') {
        callback(zonas);
      }
    }
  }).fail(function (data) {
    console.error(data);
  });
}

$(function () {
  carga_anios('anio');
  var option = OficinasVentas('S');
  $("#Oficinas").html(option);

  ZonasVentas(function (zonas) {
    $("#zona").html(zonas);
  });

  $("#Oficinas").change(function () {
    ZonasVentas(function (zonas) {
      $("#zona").html(zonas);
    });
  });

  $("#Oficinas,#zona,#anio").change(function () {
    $("#dvResult").html('');
  });
});

function Exportar(div) {
  if ($("#" + div).html() != '') {
    window.open('data:application/vnd.ms-excel,' + encodeURIComponent($("#" + div).html()));
    e.preventDefault();
  } else {
    swal('Oops..!', 'No hay nada que exportar', 'warning');
  }
}

// FUNCIÓN PARA MONTAR EL LOADING
function LoadImg(texto = "Cargando...") {
  let n = 0;

  const html = `
  <img src="../resources/icons/preloader.gif" alt="Cargando..." />
  <figcaption style="font-size: 23px; margin-bottom: 5px; font-weight: bold; text-align: center;">${texto}</figcaption>
  <figcaption id="txtTimer" style="font-weight: bold;">0</figcaption>`;

  const loader = document.getElementById("loaderCRM");
  loader.innerHTML = html;
  loader.style.display = "flex";

  window.timerInterval = setInterval(() => {
    if (document.getElementById("txtTimer")) document.getElementById("txtTimer").textContent = ++n;
  }, 1000);
}
// FUNCIÓN PARA DESMONTAR EL LOADING
function UnloadImg() {
  clearInterval(window.timerInterval);
  const loader = document.getElementById("loaderCRM");
  loader.style.display = "none";
  loader.innerHTML = "";
}


function ConsultarAcuerdos() {
  let Rol = $("#RolId").val();
  let UsrLogin = $("#UsrLogin").val();

  $.ajax({
    type: "POST",
    url: "../models/AcuerdoComercial.php",
    dataType: "json",
    data: {
      op: 'ConsultarAcuerdos',
      org: $("#Organizacion").val(),
      ofc: $("#Oficinas").val(),
      anio: $("#anio").val(),
      zona: $("#zona").val()
    },
    beforeSend: function () {
      LoadImg('CARGANDO INFORMACIÓN...');
    },
    success: function (data) {

      if (!data || data.length === 0) {
        $("#dvResult").html(`
					<div class="alert alert-danger">
						No existen resultados para las condiciones seleccionadas
					</div>
				`);
        UnloadImg();
        return;
      }

      let montoTotal = 0;
      let cumpleTotal = 0;
      let detalle = '';

      data.forEach(d => {

        // normalizar valores numericos
        let monto = parseFloat(d.monto) || 0;
        let cumple = parseFloat(d.cumplimiento) || 0;

        montoTotal += monto;
        cumpleTotal += cumple;

        detalle += `
					<tr>
						<td>${d.id}</td>
						<td>${d.codigo_sap}</td>
						<td>${d.nombres}</td>
						<td>${d.razon_comercial}</td>
						<td>${d.fecha_creacion}</td>
						<td>${d.fecha_ini}</td>
						<td>${d.fecha_fin}</td>
						<td>${d.incentivo}</td>
						<td>${formatNum(monto,'$')}</td>
						<td>${formatNum(cumple,'$')}</td>
						<td>${formatNum(monto - cumple,'$')}</td>
						<td>${formatNumberES(d.pcj_cumplimiento,4,'%')}</td>
						<td>${d.numero}</td>
						<td>${d.observacion}</td>
						<td align="center"  style="display:flex; justify-content:center; gap:8px; align-items:center;">
							<img src="../resources/icons/pdf.png" width="30" height="30" onclick="VerPDF('${d.adjunto}')"/>							
                        ${ (Rol == 1) ? `<br> <button class="btn btn-outline-warning btn-sm mt-1" onclick="CambiarPDF(${d.id},'${d.adjunto}')"> Editar </button>` : '' }
							
						</td>
						<td>${d.oficina_ventas}</td>
						<td>${d.zona}</td>
						${ (Rol == 1) ? ` <td align="center"> <button class="btn btn-outline-danger btn-sm" onclick="Eliminar(${d.id})"> Eliminar </button> </td>` : '' }
					</tr>`;
      });

      let pcjTotal = (cumpleTotal / montoTotal) * 100;

      let tabla = `
				<table class="table table-bordered table-hover table-sm mt-3" width="100%" id="table_result"> 
					<thead>
						<tr>
							<th class="size-th-2 bag-info" colspan="8">TOTAL GENERAL</th>
							<th class="size-th-2 bag-info">${formatNum(montoTotal,'$')}</th>
							<th class="size-th-2 bag-info">${formatNum(cumpleTotal,'$')}</th>
							<th class="size-th-2 bag-info">${formatNum(montoTotal-cumpleTotal,'$')}</th>
							<th class="size-th-2 bag-info">${formatNumberES(pcjTotal,2,'%')}</th>
							<th class="size-th-2 bag-info" colspan="6"></th>
						</tr>

						<tr>
							<th class="size-th-2 bag-info">ID</th>
							<th class="size-th-2 bag-info">CODIGO</th>
							<th class="size-th-2 bag-info">NOMBRES</th>
							<th class="size-th-2 bag-info">RAZON</th>
							<th class="size-th-2 bag-info">CREACION</th>
							<th class="size-th-2 bag-info">INICIO</th>
							<th class="size-th-2 bag-info">FIN</th>
							<th class="size-th-2 bag-info">INCENTIVO</th>
							<th class="size-th-2 bag-info">MONTO</th>
							<th class="size-th-2 bag-info">CUMPLIMIENTO</th>
							<th class="size-th-2 bag-info">DIFERENCIA</th>
							<th class="size-th-2 bag-info">PCJ</th>
							<th class="size-th-2 bag-info">NUMERO</th>
							<th class="size-th-2 bag-info">OBSERVACION</th>
							<th class="size-th-2 bag-info">ADJUNTO</th>
							<th class="size-th-2 bag-info">OFICINA</th>
							<th class="size-th-2 bag-info">ZONA</th>
							${ (Rol==1) ? `<th class="size-th-2 bag-info">ELIMINAR</th>` : '' }
						</tr>
					</thead>

					<tbody>${detalle}</tbody>
				</table>`;

      $("#dvResult").html(tabla);
        activarFiltroTabla();

      UnloadImg();
    }
  });
}
function activarFiltroTabla() {
    const input = document.getElementById("filtro");
    const tabla = document.getElementById("table_result");

    if (!input || !tabla) return;

    input.addEventListener("keyup", function () {
        let filtro = this.value.toLowerCase();
        let filas = tabla.querySelectorAll("tbody tr");

        filas.forEach(fila => {
            let textoFila = fila.textContent.toLowerCase();
            fila.style.display = textoFila.includes(filtro) ? "" : "none";
        });

        // ⚠ Llamas tu función de recalcular totales filtrados
        recalcularTotalesFiltrados();
    });
}
function recalcularTotalesFiltrados() {

    let montoTotal = 0;
    let cumpleTotal = 0;

    let filasVisibles = document.querySelectorAll("#table_result tbody tr:not([style*='display: none'])");

    filasVisibles.forEach(fila => {
        let monto = fila.querySelector("td:nth-child(9)").innerText.replace(/\$|\.|,/g,'');
        let cumple = fila.querySelector("td:nth-child(10)").innerText.replace(/\$|\.|,/g,'');
        
        montoTotal += parseFloat(monto) || 0;
        cumpleTotal += parseFloat(cumple) || 0;
    });

    let pcj = montoTotal > 0 ? (cumpleTotal / montoTotal * 100) : 0;

    // Actualizar totales
    document.getElementById("monto_1").innerText = formatNum(montoTotal, "$");
    document.getElementById("monto_2").innerText = formatNum(montoTotal, "$");

    document.getElementById("cumple_1").innerText = formatNum(cumpleTotal, "$");
    document.getElementById("cumple_2").innerText = formatNum(cumpleTotal, "$");

    document.getElementById("diferencia_1").innerText = formatNum(montoTotal - cumpleTotal, "$");
    document.getElementById("diferencia_2").innerText = formatNum(montoTotal - cumpleTotal, "$");

    document.getElementById("total_1").innerText = formatNumberES(pcj, 2) + "%";
    document.getElementById("total_2").innerText = formatNumberES(pcj, 2) + "%";
}

function CambiarPDF(id, adjunto) {
  Swal.fire({
    title: "Cambiar PDF Acuerdo id #"+id,
    html: `
			<input type="file" id="nuevo_pdf" accept="application/pdf" class="form-control">
		`,
    showCancelButton: true,
    confirmButtonText: "Actualizar",
    cancelButtonText: "Cancelar",
    preConfirm: () => {
      let file = document.getElementById('nuevo_pdf').files[0];
      if (!file) {
        Swal.showValidationMessage('Debe seleccionar un archivo PDF');
        return false;
      }
      return file;
    }
  }).then((res) => {

    if (res.isConfirmed) {
      let file = res.value;

      let formData = new FormData();

      formData.append('archivo', file);
      formData.append("id", id);
      formData.append("adjunto", adjunto);
      formData.append('op', 'CambiarPDF');
      formData.append('tipo', 'acuerdo');
      formData.append('codigo', $("#txtCodigo").val());
      formData.append('numero', $("#numeroAcu").val());
      const url = "../models/AcuerdoComercial.php";

      $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (r) {
          let res = JSON.parse(r);
          if (res.ok) {
            Swal.fire("OK", res.msg, "success");
            ConsultarAcuerdos();
          } else {
            Swal.fire("Error", res.msg, "error");
          }
        }

      });
    }
  });
}

function Eliminar(id) {
  swal({
    title: 'Eliminar acuerdo comercial',
    text: "Realmente desea eliminar el acuerdo # " + id + "?",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#82ED81",
    cancelButtonColor: "#FFA3A4",
    confirmButtonText: "SI",
    cancelButtonText: "NO",
    closeOnConfirm: false,
    closeOnCancel: false
  }).then((result) => {
    if (result.value) {
      $.ajax({
        type: "POST",
        encoding: "UTF-8",
        url: "../models/AcuerdoComercial.php",
        async: false,
        dataType: "html",
        error: function (OBJ, ERROR, JQERROR) {},
        beforeSend: function () {},
        data: {
          op: "D_ACUERDO_COMERCIAL",
          id: id
        },
        success: function (data) {
          if (data == 1) {
            swal('Excelente', 'Acuerdo eliminado con éxito', 'success');
            ConsultarAcuerdos();
          } else {
            swal('Error', 'No fue posible eliminar el acuerdo', 'error');
          }

        }
      }).fail(function (data) {
        console.error(data);
      });
    }
  });
}

function VerPDF(src) {
  $("#ContenidoPDF").html('<embed src="../resources/acuerdos/' + src + '" frameborder="0" width="100%" height="400px">');
  $("#ModalPDF").modal("show");
}
