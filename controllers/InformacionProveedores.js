$(function () {
  $("#slcGrupoArticulo").select2({
    placeholder: 'Seleccione uno o varios grupos',
    language: "es",
    theme: 'bootstrap4'
  });
  gruposArticulos();
  $("#btnGuardar").click(function () {
    guardar();
  });
  $("#btnLimpiar").click(function () {
    limpiar();
  });
  $("#btnInfoFormato").click(function () {
    verInfoFormato();
  });
  listar();
}) 


const gruposArticulos = async () => {
  try {
    const data = {
      link: "../models/Eventos.php",
      op: "B_GARTICULOS"
    }
    const resp = await enviarPeticion(data);
    let option = ``;
    resp.forEach(function (d) {
      option += '<option value="' + d.GRUPO_ARTICULO + '">' + d.GRUPO_ARTICULO + ' - ' + d.DESCRIPCION1 + '</option>'
    });
    $("#slcGrupoArticulo").html(option);
  } catch (e) {
    console.log(e);
  }
}

const limpiar = () => {
  $("#txtCorreos").val('');
  $("#txtProveedor").val('');
  $("#slcFormato").val(1);
  $("#slcInventario").val('S');
  gruposArticulos();
}

const guardar = async () => {
  var grupos = new Array();
  var email = $("#txtCorreos").val();
  var proveedor = $("#txtProveedor").val();
  var formato = $("#slcFormato").val();
  var inventario = $("#slcInventario").val();
  $("#slcGrupoArticulo option").each(function () {
    if ($(this).is(":selected")) {
      grupos.push($(this).val());
    }
  });

  if (grupos.length == 0) {
    Swal.fire('Oops', 'No ha seleccionado ningun grupo!', 'error');
    return;
  }

  if (!email) {
    Swal.fire('Oops', 'Debe diligenciar el campo de email.', 'error');
    return;
  }
  if (!proveedor) {
    Swal.fire('Oops', 'Debe diligenciar el campo de proveedor.', 'error');
    return;
  }
  try {
    const data = {
      link: "../models/InformacionProveedores.php",
      op: "G_INFORMACION",
      grupos,
      email,
      proveedor,
      formato,
      inventario
    }
    const resp = await enviarPeticion(data);
    if (!resp.error) {
      Swal.fire('Excelente!', resp.mensaje, 'success');
    } else {
      Swal.fire('Error!', resp.mensaje, 'error');
    }
    listar();
    limpiar();
  } catch (e) {
    console.log(e);
  }
}

const listar = async () => {
  try {
    const data = {
      link: "../models/InformacionProveedores.php",
      op: "S_INFORMACION"
    }
    const resp = await enviarPeticion(data);
    if (resp.length > 0) {
      var tabla = `<table class="table table-sm table-hover table-bordered" align="center" width="200px">
					  <thead>
						<tr> 
						 <th>ELIMINAR</th>
						 <th>ENVIAR</th>
						 <th>ID</th> 
						 <th>PROVEEDOR</th>
						 <th>FORMATO</th>
						 <th>INVENTARIO</th>
						 <th>CORREOS</th>
						 <th>GRUPOS</th>
						
						</tr>
					 </thead>
					 <tbody>`;
      resp.forEach(function (row) {
        tabla += `<tr>
						<td align="center"><button class="btn btn-sm btn-outline-danger" onclick="eliminar(${row.id})"><i class="fa-solid fa-trash-can"></i></button></td>
						<td align="center"><button class="btn btn-sm btn-outline-info" onclick="send(${row.id})"><i class="fa-regular fa-paper-plane"></i></button></td>
						<td>${row.id}</td>
						<td>${row.proveedor}</td>
						<td>${row.formato}</td>
						<td>${row.inventario}</td>
						<td>${row.correos}</td>
						<td>${row.grupos_articulo}</td>						
					</tr>`
      });
      tabla += `</tbody></table>`;
      $("#dvResult").html(tabla);
    } else {
      $("#dvResult").html(`<div class="alert alert-danger" role="alert"><i class="fa-solid fa-triangle-exclamation"></i> No existen resultados para condiciones seleccionadas</div>`);
    }

  } catch (e) {
    console.log(e);
  }
} 

const send = async (id) => {
   try {
    const data = {
      link: "../../ReportesAutomaticos/informacionProveedoresMail_Ind.php",
      op: "SEND_INFORMACION",
      id
    }
    Swal.fire({
      title: "Esta seguro de reenviar el correo de este proveedor?",
      text: "Despues de aceptar no podra reversar la operacion!",
      icon: "warning",
      confirmButtonColor: "#82ED81",
      cancelButtonColor: "#FFA3A4",
      confirmButtonText: "Enviar!",
      cancelButtonText: "No enviar",
      showLoaderOnConfirm: true,
      showCancelButton: true,
    }).then(async (result) => {
      if (result.value) {
        const resp = await enviarPeticion(data);
        if (!resp.error) {
          Swal.fire('Excelente!', resp.mensaje, 'success');
        } else {
          Swal.fire('Error!', resp.mensaje, 'error');
        }
        listar();
        limpiar();
      } else {
        Swal.fire('Cancelado!', 'Operación cancelada', 'info');
      }
    });
  } catch (e) {
    console.log(e);
  }
}
const verInfoFormato = () => {
  var formato = $("#slcFormato").val();
  var info = {};
  info['1'] = {
    titulo: 'Formato 1 - XLS Corto',
    rotacion: '<b>Columnas:</b> Doc.Comercial, Oficina, Material, Descripción Material, Cantidad, Valor Neto, Rappels, Grupo Artículo, Zona',
    inventario: ''
  };
  info['2'] = {
    titulo: 'Formato 2 - XLS Largo',
    rotacion: '<b>Columnas:</b> Material, Descripción Material, Cantidad, Costo Interno, Valor Neto, Rappels, Grupo Artículo, Oficina, Zona, Descripción Zona, Usuario, Tratamiento',
    inventario: ''
  };
  info['3'] = {
    titulo: 'Formato 3 - Multidrogas',
    rotacion: '<b>Hoja Rotación:</b> Mes, Año, Oficina, Material, Descripción, Cantidad, Descripción Zona, Rappel, Grupo Artículo',
    inventario: '<b>Hoja Inventario:</b> Material, Descripción, Rotación, Stock Libre de utilización, Costo Total, Bodega, Centro, Grupo Artículo'
  };
  info['4'] = {
    titulo: 'Formato 4 - Multidrogas Extendido',
    rotacion: '<b>Hoja Rotación:</b> Mes, Año, Oficina, Material, Descripción, Cantidad, Valor Bruto, Cod Cliente, NIT Cliente, Nombre Cliente, Tratamiento, Usuario, Zona, Descripción Zona, Poblacion, Direccion, Rappel, Grupo Artículo, Grupo Cli-1',
    inventario: '<b>Hoja Inventario:</b> Material, Descripción, Rotación, Stock Libre de utilización, Costo Total, Bodega, Centro, Grupo Artículo'
  };
  var f = info[formato];
  if (f) {
    var html = '<div style="text-align:left;font-size:13px;">' + f.rotacion;
    if (f.inventario) html += '<hr>' + f.inventario;
    html += '</div>';
    Swal.fire({ title: f.titulo, html: html, icon: 'info', confirmButtonText: 'Cerrar', width: '600px' });
  }
}

const eliminar = async (id) => {
  try {
    const data = {
      link: "../models/InformacionProveedores.php",
      op: "D_INFORMACION",
      id
    }
    Swal.fire({
      title: "Esta seguro de eliminar este registro?",
      text: "Despues de aceptar no podra reversar la operacion!",
      icon: "warning",
      confirmButtonColor: "#82ED81",
      cancelButtonColor: "#FFA3A4",
      confirmButtonText: "Eliminar!",
      cancelButtonText: "No eliminar",
      showLoaderOnConfirm: true,
      showCancelButton: true,
    }).then(async (result) => {
      if (result.value) {
        const resp = await enviarPeticion(data);
        if (!resp.error) {
          Swal.fire('Excelente!', resp.mensaje, 'success');
        } else {
          Swal.fire('Error!', resp.mensaje, 'error');
        }
        listar();
        limpiar();
      } else {
        Swal.fire('Cancelado!', 'Operación cancelada', 'info');
      }
    });
  } catch (e) {
    console.log(e);
  }
}
