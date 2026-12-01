var ArrMateriales = new Array();
$(function () {

  $("#txt_fhini,#txt_fhfin").datepicker({
    changeMonth: true,
    changeYear: true,
    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dateFormat: 'dd-mm-yy',
    width: 100,
    heigth: 100
  });
  Limpiar();
  LoadArrayMateriales();
  
  $('#txt_material').autocomplete({
  source: function (request, response) {
    const valor = $.trim(request.term);

    if (!valor || valor.length < 3 || !Array.isArray(ArrMateriales)) {
      response([]);
      return;
    }

    const filtrados = FiltrarArray(valor, ArrMateriales);
    response(filtrados.slice(0, 10));
  },
  minLength: 3,
  select: function (event, ui) {
    if (ui.item) {
      $('#txt_codigo').val(ui.item.codigo || '');
      $('#txt_desc').val(ui.item.descripcion || '');
    }
   }
  });


  $("#liListarPlan").click(function () {
    ListarPlan();
  });
  $("#txt_slbodega,#txt_slano,#txt_slmes").change(function () {
    ListarPlan();
  });

  $("#txtRano,#txtRmes,#txtRbodega").change(function () {
    listarRedimidos();
  });

});

// Inicio de funciones
function FiltrarArray(expr, ArrayMat) {
  if (validarSiNumero(expr) == 1) {
    op = 1;
  } else {
    op = 2;
  }
  expresion = new RegExp(expr, "i");
  switch (parseInt(op)) {
    case 1:
      filtro = ArrayMat.filter(ArrayMat => expresion.test(ArrayMat.codigo));
      break;
    case 2:
      filtro = ArrayMat.filter(ArrayMat => expresion.test(ArrayMat.descripcion));
      break;
  }
  return filtro;
}

function validarSiNumero(numero) {
  x = 0;
  if (/^([0-9])*$/.test(numero)) {
    x = 1;
  }
  return x;
}

const LoadArrayMateriales = async () => {
  try {
    const resp = await enviarPeticion({
      link: "../models/PlanPuntos.php",
      op: "S_MATERIALES"
    });
    if (resp.length > 0) {
      for (var i = 0; i < resp.length; i++) {
        d = resp[i];
        det = {
          'value': d.codigo_material + ' - ' + d.descripcion,
          'codigo': d.codigo_material,
          'descripcion': d.descripcion
        } //det
        ArrMateriales.push(det);
      } //for

    }
  } catch (e) {
    console.log(e);
  }
}

function Limpiar() {
  $("#txt_codigo").val('');
  $("#txt_desc").val('');
  $("#txt_oficina").html(OficinasVentas('S'));
  $("#txtRbodega").html(OficinasVentas('S'));
  $("#txt_fhini,#txt_fhfin").val(FechaActual());

  var ValorPunto = 0;
  if ($("#Organizacion").val() == 1000) {
    ValorPunto = 5000;
  } else {
    ValorPunto = 5000;
  }
  $("#txt_vlr").val(formatNum(ValorPunto, '$'))

  $("#txt_material").val('');
  $("#txt_puntos").val('');
  //----Listar Eventos
  $("#txt_slbodega").html(OficinasVentas('S'));
  carga_anios('txt_slano');
  carga_mes('txt_slmes');
  carga_anios('txtRano');
  carga_mes('txtRmes');
  ListarPlan();
  $("#txt_material").focus();
  listarRedimidos();
}

const ListarPlan = async () => {
  try {
    const resp = await enviarPeticion({
      link: "../models/PlanPuntos.php",
      op: "S_PLAN_PUNTOS",
      org: $.trim($("#Organizacion").val()),
      oficina: $.trim($("#txt_slbodega").val()),
      anio: $.trim($("#txt_slano").val()),
      mes: $.trim($("#txt_slmes").val())
    });

    if (resp.length > 0) {
      const tabla = `
                  <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                      <thead class="thead-dark">
                        <tr>
                          <th>ID</th>
                          <th>CODIGO</th>
                          <th>DESCRIPCION</th>
                          <th>INICIO</th>
                          <th>FIN</th>
                          <th>OFICINA</th>
                          <th>PUNTOS</th>
                          <th>VALOR PUNTO</th>
                          <th>TOTAL</th>
                          <th>VER</th>
                          <th>ELIMINAR</th>
                        </tr>
                      </thead>
                      <tbody>
                        ${resp.map(item => `
                          <tr>
                            <td>${item.id}</td>
                            <td>${item.codigo_material}</td>
                            <td>${item.descripcion}</td>
                            <td>${item.fecha_inicial}</td>
                            <td>${item.fecha_final}</td>
                            <td>${item.oficina_ventas}</td>
                            <td>${item.puntos}</td>
                            <td>${formatNum(item.valor_punto, '$')}</td>
                            <td>${formatNum(item.valor_total, '$')}</td>
                            <td align="center">
                              <button type="button" class="btn btn-info" onClick="VerSeguimiento(${item.organizacion_ventas},${item.puntos},'${item.codigo_material}')">
                                <i class="fa-solid fa-circle-plus"></i>
                              </button>
                            </td>
                            <td align="center">
                              <button type="button" class="btn btn-danger" onClick="EliminarPlan(${item.id})">
                               <i class="fa-solid fa-trash-can"></i>
                              </button>
                            </td>
                          </tr>
                        `).join('')}
                      </tbody>
                    </table>
                  </div>`;
      $("#Result").html(tabla);
    } else {
      $("#Result").html(`<div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <div>
                              <span class="visually-hidden">Error:</span>
                              NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
                            </div>
                          </div>`);
    }
  } catch (e) {
    console.log(e);
  }

}

function EliminarPlan(id) {
  Swal.fire({
    title: "¿Esta seguro de eliminar este plan?",
    text: "Despues de aceptar no se puede reversar!",
    icon: "question",
    confirmButtonColor: "#82ED81",
    cancelButtonColor: "#FFA3A4",
    confirmButtonText: "Si,continuar",
    cancelButtonText: "No,cancelar",
    showLoaderOnConfirm: true,
    showCancelButton: true,
  }).then(async (result) => {
    if (result.value) {
      try {
        const resp = await enviarPeticion({
          link: "../models/PlanPuntos.php",
          op: "D_PLAN_PUNTOS",
          id: id
        });
        if (resp == 1) {
          Swal.fire({
            icon: 'success',
            title: 'Excelente...',
            text: 'Plan de puntos eliminado!.'
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: resp
          });
        }
        ListarPlan();
      } catch (e) {
        console.log(e);
      }
    }
  });
}

const VerSeguimiento = async (org, puntosPlan, codigoMaterial) => {
  showLoadingSwalAlert2();
  try {
    const resp = await enviarPeticion({
      link: "../models/PlanPuntos.php",
      op: "S_PLAN_SEGUIMIENTO",
      org: org
    });

    if (resp.length > 0) {
      const tabla = `<div class="table-responsive">
                      <div class="mb-3">
                        <input type="text" id="filtroSeguimiento" class="form-control" placeholder="Filtrar por código, nombre o razón social...">
                      </div>
                      <table id="tablaSeguimiento" class="table table-striped table-bordered table-hover">
                        <thead class="thead-dark">
                          <tr>
                            <th>CODIGO</th>
                            <th>NOMBRES</th>
                            <th>RAZON</th>
                            <th>PUNTOS DISPONIBLES</th>
                            <th>REDIMIR</th>
                          </tr>
                        </thead>
                        <tbody>
                          ${resp.map(item => {               
                            const puedeRedimir = item.puntos_disponibles >= parseInt(puntosPlan);
                            const rowColor = puedeRedimir ? 'style="background-color: #d4edda;"' : '';
                            return `
                              <tr ${rowColor}>
                                <td>${item.codigo_sap}</td>
                                <td>${item.nombres}</td>
                                <td>${item.razon_comercial}</td>
                                <td>${item.puntos_disponibles}</td>
                                <td align="center"> 
                                  <button type="button" ${puedeRedimir ? '' : 'disabled'} 
                                    class="btn btn-sm ${puedeRedimir ? 'btn-success' : 'btn-secondary'}" 
                                    onClick="RedimirPuntos(${item.codigo_sap}, ${puntosPlan}, '${codigoMaterial}')">
                                    <i class="fa-solid fa-gift"></i>
                                  </button>
                                </td>
                              </tr>
                            `;
                          }).join('')}
                        </tbody>
                      </table>
                    </div>
                    <script>
                      $(document).ready(function() {
                        $("#filtroSeguimiento").on("keyup", function() {
                          const value = $(this).val().toLowerCase();
                          $("#tablaSeguimiento tbody tr").filter(function() {
                            $(this).toggle(
                              $(this).text().toLowerCase().indexOf(value) > -1
                            );
                          });
                        });
                      });
                    </script>`;
      $("#bodyseguimiento").html(tabla);
    } else {
      $("#bodyseguimiento").html(`<div class="alert alert-danger d-flex align-items-center" role="alert">
                                   <i class="fa-solid fa-triangle-exclamation"></i>
                                    <div>
                                      <span class="visually-hidden">Error:</span>
                                      NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
                                    </div>
                                  </div> `);
    }
    dissminSwal();
  } catch (e) {
    console.log(e);
    dissminSwal();
  }
  $("#ModalSeguimiento").modal('show');
}

function RedimirPuntos(CodigoSap, Puntos, Material) {
  Swal.fire({
    title: "¿Esta seguro de redimir " + Puntos + " puntos?",
    text: "Despues de aceptar no se puede reversar!",
    icon: "question",
    confirmButtonColor: "#82ED81",
    cancelButtonColor: "#FFA3A4",
    confirmButtonText: "Si,continuar",
    cancelButtonText: "No,cancelar",
    showLoaderOnConfirm: true,
    showCancelButton: true,
  }).then(async (result) => {
    if (result.value) {
      try {
        $("#ModalSeguimiento").modal('hide');
        showLoadingSwalAlert2();
        const resp = await enviarPeticion({
          link: "../models/PW-SAP.php",
          op: "I_CREAR_PEDIDO_REDENCION",
          codigo_sap: CodigoSap,
          puntos: Puntos,
          codigo_material: Material
        });
        if (!resp.error) {
          if (resp.cod_error == 0) {
            await enviarPeticion({
              link: "../models/PW-SAP.php",
              op: "MAIL_REDENCIONES",
              id: resp.numero
            });
            Swal.fire('Excelente!', 'Redención realizada con éxito.', 'success');
            listarRedimidos();
          } else {
            Swal.fire('Error', resp.mensaje, 'error');
          }
        } else {
          Swal.fire('Error', 'No fue posible crear su solicitud. Por favor, verifique e intente nuevamente. En caso de persistir el error, por favor, comuníquese con su ejecutivo comercial.', 'error');
        }

      } catch (error) {
        console.log(error);
        dissminSwal();
      }
    }
  });
}

const GuardarPlan = async () => {
  var org = $.trim($("#Organizacion").val());
  var oficina = $.trim($("#txt_oficina").val());
  var codigo = $.trim($("#txt_codigo").val());
  var fhini = $.trim($("#txt_fhini").val());
  var fhfin = $.trim($("#txt_fhfin").val());
  var vlrPunto = $.trim(unformatNum($("#txt_vlr").val()));
  var cantPunto = $.trim($("#txt_puntos").val());
  if (codigo) {
    if (vlrPunto) {
      if (cantPunto) {
        try {
          const resp = await enviarPeticion({
            link: "../models/PlanPuntos.php",
            op: "G_PLAN_PUNTOS",
            org: org,
            codigo: codigo,
            fhini: fhini,
            fhfin: fhfin,
            vlrPunto: vlrPunto,
            cantPunto: cantPunto,
            oficina: oficina
          });
          if (resp == 1) {
            Swal.fire({
              icon: 'success',
              title: 'Excelente...',
              text: 'Plan de puntos creado!.'
            });
            Limpiar();
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: resp
            });
          }
          $("#ModalSeguimiento").modal('hide');
        } catch (e) {
          console.log(e);
        }

      } else {
        Swal.fire({
          icon: 'warning',
          title: 'Oops...',
          text: 'Es necesario ingresar la cantidad de puntos!.'
        });
      }
    } else {
      Swal.fire({
        icon: 'warning',
        title: 'Oops...',
        text: 'Es necesario ingresar el valor del punto!.'
      });
    }
  } else {
    Swal.fire({
      icon: 'warning',
      title: 'Oops...',
      text: 'Es necesario ingresar un producto!.'
    });
  }
};

const listarRedimidos = async () => {
  try {
    const resp = await enviarPeticion({
      link: "../models/PlanPuntos.php",
      op: "LISTAR_REDIMIDOS",
      org: $.trim($("#Organizacion").val()),
      oficina: $.trim($("#txtRbodega").val()),
      anio: $.trim($("#txtRano").val()),
      mes: $.trim($("#txtRmes").val())
    });

    if (resp.length > 0) {
      const tabla = `<div class="table-responsive">
                          <table class="table table-striped table-bordered table-hover">
                            <thead class="thead-dark">
                              <tr>
                                <th>CODIGO SAP</th>
                                <th>NOMBRES</th>
                                <th>PUNTOS</th>
                                <th>MATERIAL</th>
                                <th>FECHA SOLICITUD</th>
                                <th>ESTADO</th>
                              </tr>
                            </thead>
                            <tbody>
                              ${resp.map(item => {
                               let estado= '';
                                if(item.estado == 'P'){
                                    estado = '<span class="points-badge-red">Pendiente</span>';
                                }else{
                                    estado = '<span class="points-badge-green">Redimido</span>';
                                }
                                return `
                                  <tr>
                                    <td>${item.codigo_sap}</td>
                                    <td> 
                                        <P>${item.nombres}</P>
                                        <small style="font-weight: bold">
                                            <span class="text-primary">${item.razon_comercial}</span>
                                        </small>
                                    </td>
                                    <td>${item.puntos}</td>
                                    <td>
                                        <P>${item.codigo_material}</P>
                                        <small style="font-weight: bold">
                                            <span class="text-primary">${item.material}</span>
                                        </small>
                                    </td>
                                    <td>${item.fecha_solicitud}</td>
                                    <td>${estado}</td>
                                  </tr>
                                `;
                              }).join('')}
                            </tbody>
                          </table>
                        </div>
                      `;
      $("#ResultRedenciones").html(tabla);
    } else {
      $("#ResultRedenciones").html(`<div class="alert alert-danger d-flex align-items-center" role="alert">
                                     <i class="fa-solid fa-triangle-exclamation"></i>
                                      <div>
                                        <span class="visually-hidden">Error:</span>
                                        NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
                                      </div>
                                    </div> `);
    }
  } catch (e) {
    console.log(e);
  }
}
