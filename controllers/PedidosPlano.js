var arrayData = [];

$(function () {
  $("#filename").val('');
  $("#filename").change(function (e) {
    var file = e.target.files[0];
    if (!file) {
      return false;
    }
    var reader = new FileReader();
    reader.onload = function (e) {
      var csvData = e.target.result;
      var rows = csvData.split("\n");
      var codigoSAP = '';
      let productos = 0;
      loadImg('Cargando datos del archivo');
      rows.forEach(function (row) {
        if (row.trim() !== '') {
          var col = row.split(',');

          if (codigoSAP != col[0]) {
            arrayData.push({
              codigoSAP: col[0],
              materiales: [{
                codigo: $.trim(col[1]),
                cantidad: parseInt($.trim(col[2]))
              }]
            });
            codigoSAP = col[0];
          } else {
            arrayData[arrayData.length - 1].materiales.push({
              codigo: $.trim(col[1]),
              cantidad: parseInt($.trim(col[2]))
            });
          }
        }
        productos++;
      });
      let clientes = arrayData.length;

      Swal.fire('Archivo cargado', `${clientes} clientes, ${productos} productos`, 'success');
    };
    reader.readAsText(file);

    return false;
  });


  //Funciones de botones
  $("#btnProcesar").click(function () {
    procesarArchivo();
  });
  $("#btnLimpiar").click(function () {
    limpiar();
  });
});

const limpiar = () => {
  arrayData = [];
  $("#filename").val('');
  $("#dvData1").html('');
  $("#dvData2").html('');
}
const procesarArchivo = async () => {
  let datosProceso = [];
  let datosError = [];

  if (arrayData.length > 0) {
    try {
      let cont = 1;
      let codigos = arrayData.length;
      for (const d of arrayData) {
        loadImg(`Procesando codigo  ${d.codigoSAP} - ${cont} de ${codigos}`);
        const tercero = await validarTercero(d.codigoSAP);
        if (tercero.length > 0) {
          const materiales = await agruparYSumar(d.materiales);
          const result = await insertarEncabezado(tercero[0], materiales);
          datosProceso.push(result);
        } else {
          datosError.push({
            codigo: d.codigoSAP
          });
        }
        cont++
        unloadImg();
      }

      mostrarDatos(datosProceso, datosError);

    } catch (error) {
      console.error('Error al procesar archivo:', error);
      Swal.fire('Oops', 'Hubo un error al procesar los datos' + JSON.stringify(error), 'error');
    }

  } else {
    Swal.fire('Oops', 'No hay datos que procesar', 'error');
  }


}

const agruparYSumar = async (array) => {
  const resultado = {};
  array.forEach(item => {
    const {
      codigo,
      cantidad
    } = item;
    if (resultado[codigo]) {
      resultado[codigo] += cantidad;
    } else {
      resultado[codigo] = cantidad;
    }
  });
  const resultadoFinal = Object.keys(resultado).map(codigo => ({
    codigo,
    cantidad: resultado[codigo]
  }));

  return resultadoFinal;
}

const mostrarDatos = (datosProceso, datosError) => {
  // Generar tabla de pedidos correctos
  let tb1 = `<div class="alert alert-success"><i class="fa-regular fa-circle-check"></i>&nbsp; Pedidos cargados correctamente.</div>
					<table class="table" id="" border="0" cellpadding="4" cellspacing="0" width="100%">
					<thead>
                       <tr>
						<th>Cliente</th>
						<th>Organizacion</th>    
						<th>Oficina</th>    
						<th>N.Pedido</th>    
						<th>Prod.Plano</th>    
						<th>Prod.Pedido</th>    
					  </tr>
					</thead>
					<tbody>`
  datosProceso.forEach(function (d) {
    tb1 += `<tr>
				<td>${d.cliente}</td>
				<td>${d.organizacion}</td>
				<td>${d.oficina}</td>
				<td>${d.numero_pedido}</td>
				<td>${d.productos_plano}</td>
				<td>${d.productos_pedido}</td>
			  </tr>`;
  })
  tb1 + `</tbody></table>`;
  $("#dvData1").html(tb1);
  // Generar tabla de errores
  let tb2 = `<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i>&nbsp; Terceros no encontrados</div>
					<table class="table" id="" border="0" cellpadding="4" cellspacing="0" width="100%">
					<thead>
                       <tr>
						<th>Codigo SAP</th>  
					  </tr>
					</thead>
					<tbody>`
  datosError.forEach(function (d) {
    tb2 += `<tr>
			    <td>${d.codigo}</td>
			  </tr>`;
  });
  tb2 + `</tbody></table>`;
  $("#dvData2").html(tb2);
}

const validarTercero = async (codigo) => {
  const data = {
    link: "../models/PedidosPlano.php",
    op: "b_cliente",
    codigo: codigo
  };
  try {
    const resp = await enviarPeticion(data);
    return resp;
  } catch (e) {
    console.log(e);
  }
}

const validarProducto = async (codigo, bodega, lista, codigoSap, grupo1) => {
  const data = {
    link: "../models/PedidosPlano.php",
    op: "b_productos",
    codigo,
    bodega,
    lista,
    codigoSap,
    grupo1
  };
  const resp = await enviarPeticion(data);
  return resp[0];
}

const insertarEncabezado = async (datos, detalle) => {
  const isChecked = $('#slcEvento').prop('checked');
  let tipoPed = 'N';
  if (isChecked) {
    tipoPed = 'S';
  }
  const data = {
    link: "../models/PW-SAP.php",
    op: "I_PEDIDO_ENCABEZADO",
    organizacion_ventas: datos.organizacion_ventas,
    oficina_ventas: datos.oficina_ventas,
    canal_distribucion: datos.canal_distribucion,
    codigo_sap: datos.codigo_sap,
    destinatario: 0,
    tipoPed: tipoPed

  };

  try {
    // Creación de encabezado del pedido 
    const numPed = await enviarPeticion(data);
    let cantProd = detalle.length;
    let cantProdG = 0;

    if (!isNaN(numPed) && numPed > 0) {
      // Creación del detalle del pedido
      await Promise.all(detalle.map(async function (d, i) {
        const material = await validarProducto(d.codigo, datos.oficina_ventas, datos.lista, datos.codigo_sap, datos.grupo1);
        if (!material) {
          // Si material es undefined o null, omitir el resto del código y continuar con la siguiente iteración.
          return;
        }
        const dataDet = {
          link: "../models/PW-SAP.php",
          op: "I_PEDIDO_DETALLE",
          NumPed: numPed,
          codigo: material.codigo_material,
          cant: d.cantidad,
          vlr_unitario: material.valor_unitario,
          vlr_total: material.valor_neto * d.cantidad,
          descuento: material.descuento,
          iva: material.iva,
          oficina: datos.oficina_ventas,
          lista: datos.lista
        };

        const detResp = await enviarPeticion(dataDet);
        if (!isNaN(detResp) && detResp > 0) {
          cantProdG++;
        }
      }));
    }

    const result = {
      cliente: datos.cliente,
      organizacion: datos.organizacion_ventas,
      oficina: datos.oficina_ventas,
      numero_pedido: numPed,
      productos_plano: cantProd,
      productos_pedido: cantProdG
    };

    return result;
  } catch (error) {
    console.error('Error al insertar encabezado:', JSON.stringify(error) );
    throw error; // Propagamos el error hacia arriba para manejarlo en un nivel superior si es necesario
  }
}

const loadImg = async (html = ``, icono = `<img src="../resources/icons/preloader.gif" class="img-fluid "/>`) => {
  const contenidoHTML = `${icono}&nbsp;<b>${html}</b>`;
  const configuracionSwal = {
    html: contenidoHTML,
    showConfirmButton: false, // Oculta el botón de confirmación
    allowOutsideClick: false, // Evita cerrar el modal haciendo clic afuera
    allowEscapeKey: false, // Evita cerrar el modal presionando la tecla Esc
    showCloseButton: false, // Muestra el botón de cierre
    background: 'transparent', // Establece el fondo transparente
    backdrop: `rgba(0,250,450,0.4)`,
    customClass: {
      popup: 'background', // Aplica una clase CSS personalizada para eliminar los bordes
    }
  };
  Swal.fire(configuracionSwal);
}

const unloadImg = async () => {
  Swal.close();
}
