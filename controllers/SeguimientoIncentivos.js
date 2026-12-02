const porcentajeFDV = 88;
const porcentajeMercadeo = 5;
const porcentajeGerComer = 3;
const porcentajeCoorContac = 2;
const porcentajeCoorComer = 2;
let coordinadores;
let gerenteMercadeo;
let gerenteVentas;
let coordContact;
let zonasParejas;
let itemsArrays = [];

// FUNCIÓN CONFIRMAR ACCIONES
const confirmAlert = async (title, text) => {
   const result = await Swal.fire({
      title: `${title}`,
      text: `${text}`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Aceptar',
      cancelButtonText: 'Cancelar'
   });
   return result;
}

const meses = {
   "01": "ENERO",
   "02": "FEBRERO",
   "03": "MARZO",
   "04": "ABRIL",
   "05": "MAYO",
   "06": "JUNIO",
   "07": "JULIO",
   "08": "AGOSTO",
   "09": "SEPTIEMBRE",
   "10": "OCTUBRE",
   "11": "NOVIEMBRE",
   "12": "DICIEMBRE"
}
// FUNCIÓN LIMPIAR
const limpiar = () => {
   const oficinas = OficinasVentas('S');
   $("#oficina").html(oficinas);
   getGruposArticulos();
   $('#cuotaValores').val("");
   $('#cuotaImpactos').val("");
   $('#seguimiento').val("");
   seteoFechas();
}
// FUNCIÓN SETEO DE FECHAS ACTUALES
const seteoFechas = () => {
   $('#fechaInicial, #fechaFinal').datepicker({
      autoclose: true,
      multidate: false,
      changeMonth: true,
      changeYear: true,
      useCurrent: true,
      dateFormat: 'yy-mm-dd'
   }).datepicker("setDate", new Date());
}
// OBTENER LOS GRUPOS DE ARTICULOS
const getGruposArticulos = async () => {
   const resp = await enviarPeticion({
      op: "G_GRUPOS_ARTICULOS",
      link: "../models/SeguimientoIncentivos.php"
   });

   let grupos = `<option value="">0000 - TODOS</option>`;
   resp.data.forEach(item => grupos += `<option value="${item.GRUPO_ARTICULO.trim()}">${item.GRUPO_ARTICULO} - ${item.DESCRIPCION1}</option>`);
   $('#proveedor').html(grupos);
}
// FUNCIÓN OBTENER LOS BENEFICARIOS DE LA NOTA
const getBeneficiarios = async (oficina) => {
   const resp = await enviarPeticion({
      op: "G_BENEFICIARIOS",
      link: "../models/SeguimientoIncentivos.php",
      oficina
   });
   gerenteMercadeo = resp.data.filter(item => item.ROL === "118");
   coordinadores = resp.data.filter(item => item.ROL === "44");
   gerenteVentas = resp.data.filter(item => item.ROL === "3");
   coordContact = resp.data.filter(item => item.ROL === "13");
}

const getBeneficiarios2 = async (oficina) => {
   const resp = await enviarPeticion({
      op: "G_BENEFICIARIOS_2",
      link: "../models/SeguimientoIncentivos.php",
      oficina
   });

   const zonasConsolidado = {};
   resp.data.forEach(item => {
      const zona = item.ZONA_VENTAS?.trim();
      if (!zona) return;

      if (!zonasConsolidado[zona]) {
         zonasConsolidado[zona] = [];
      }
      
      const existe = zonasConsolidado[zona].some(persona => persona.ID === item.ID);
      if (!existe) {
         zonasConsolidado[zona].push({
            ID: item.ID,
            IDENTIFICACION: item.IDENTIFICACION,
            NOMBRE: item.NOMBRE,
            ROL: item.ROL
         });
      }
   });

   const resultadoFinal = Object.entries(zonasConsolidado).map(([zona, integrantes]) => ({
      zona,
      integrantes
   }));

   zonasParejas = resultadoFinal.filter(item => item.integrantes.length == 2);
}
// OBTENER Y CALCULAR DATOS COORDINADORES
const resumenDatosCoordinadores = (zonas, cuotaActual, valorNota) => {
   const zonasPorCoordinador = {};
   const resumen = [];

   coordinadores.forEach(item => {
      if (!zonasPorCoordinador[item.ID]) {
         zonasPorCoordinador[item.ID] = {
            ID: item.ID,
            NOMBRE: item.NOMBRE,
            IDENTIFICACION: item.IDENTIFICACION,
            ZONAS: new Set(),
         };
      }
      zonasPorCoordinador[item.ID].ZONAS.add(item.ZONA_VENTAS);
   });

   for (const idCoordinador in zonasPorCoordinador) {
      const datosUsuario = zonasPorCoordinador[idCoordinador];
      let cantidad = 0, valorNeto = 0, costoInterno = 0, impactos = 0;

      datosUsuario.ZONAS.forEach(zona => {
         const datosZona = zonas.find(z => z.ZONA === zona);
         if (datosZona) {
            cantidad += parseInt(datosZona.CANTIDAD);
            valorNeto += parseInt(datosZona.VALOR_NETO);
            costoInterno += parseInt(datosZona.COSTO_INTERNO);
            impactos += parseInt(datosZona.IMPACTOS);
         }
      });

      let pcz = (costoInterno * 100) / cuotaActual;
      let pnz = (valorNeto * 100) / cuotaActual;
      let valorPorcentaNotaC = (valorNota * pcz) / 100;
      let valorPorcentaNotaN = (valorNota * pnz) / 100;
      let totalNotaCoordinadorC = (valorPorcentaNotaC * 2) / 100;
      let totalNotaCoordinadorN = (valorPorcentaNotaN * 2) / 100;

      resumen.push({
         ID: datosUsuario.ID,
         NOMBRE: datosUsuario.NOMBRE,
         IDENTIFICACION: datosUsuario.IDENTIFICACION,
         TOTAL_CANTIDAD: cantidad,
         TOTAL_VALOR_NETO: valorNeto,
         TOTAL_COSTO_INTERNO: costoInterno,
         TOTAL_IMPACTOS: impactos,
         PORCENTAJE_COSTO_ZONAS: pcz.toFixed(2),
         PORCENTAJE_NETO_ZONAS: pnz.toFixed(2),
         VALOR_PORCENTAJE_NOTA_C: Math.round(valorPorcentaNotaC),
         VALOR_PORCENTAJE_NOTA_N: Math.round(valorPorcentaNotaN),
         TOTAL_NOTA_COORD_C: Math.round(totalNotaCoordinadorC),
         TOTAL_NOTA_COORD_N: Math.round(totalNotaCoordinadorN),
      });
   }

   return resumen;
}
// FUNCIÓN GUARDAR DATOS BASE
const guardarDatosBase = async () => {
   const orgVentas = $('#numOrg').val();
   const oficinaVentas = $('#oficina').val();
   const proveedorDos = $('#proveedor').val().join('-');
   const proveedor = proveedorDos.split("-")[0];
   const cuotaValor = $('#cuotaValores').val().replace(/^\$|\.|,/g, "");
   const cuotaImpactos = $('#cuotaImpactos').val();
   const tipoSeguimiento = $('#seguimiento').val();
   const fechaInicio = $('#fechaInicial').val();
   const fechaFinal = $('#fechaFinal').val();

   if (oficinaVentas === "2000" || !proveedor || !cuotaValor || !cuotaImpactos || !tipoSeguimiento) {
      Swal.fire("Campos requeridos", "Se deben diligenciar todos los campos para guardar", "error");
      return;
   }

   const result = await confirmAlert("Guardar Datos", "Se guardarán los datos diligenciados... ¿Han sido verificados y confirmados?");
   if (!result.isConfirmed) return;

   const resp = await enviarPeticion({
      op: "I_DATOS_BASE",
      link: "../models/SeguimientoIncentivos.php",
      orgVentas,
      oficinaVentas,
      proveedor,
      proveedorDos,
      cuotaValor,
      cuotaImpactos,
      tipoSeguimiento,
      fechaInicio,
      fechaFinal
   });

   if (resp.ok) {
      Swal.fire("Guardar Datos", "Se guardaron los datos correctamente", "success");
      getDatosBase();
      getDatosBaseConNotas();
      limpiar();
   }
}
// FUNCIÓN PARA OBTENER RESUMEN INCETIVOS
const getResumenIncentivos = async () => {
   const organizacion = $('#numOrg').val();

   const resp = await enviarPeticion({
      op: "G_RESUMEN",
      link: "../models/SeguimientoIncentivos.php",
      organizacion
   });

   if (resp.data.length) {
      let tablaResumen = `
      <table class="table table-bordered table-hover table-sm mx-auto" id="tablaResumen2" style="width: 60%;">
            <thead class="table-info">        
               <tr>
                  <th>LABORATORIO</th>
                  <th>CONCEPTO</th>
                  <th>DOCUMENTO</th>
                  <th>VALOR FINAL</th>                       
               </tr>
            </thead>
            <tbody>`;

      const totalValorFinal = resp.data.reduce((acumulado, item) => acumulado + parseFloat(item.VALOR_FINAL), 0);

      resp.data.forEach(item => {
         let mes = (parseInt(item.MES) < 10) ? `0${item.MES}` : `${item.MES}`;
         const concepto = `INCENTIVO FDV ${meses[mes]} ${item.ANIO}`;
         tablaResumen += `
         <tr>
            <td class="custom-td">${item.LABORATORIO}</td>
            <td class="custom-td">${concepto}</td>
            <td class="custom-td-2">${item.DOCUMENTO}</td>
            <td class="custom-td-2">${formatNum(item.VALOR_FINAL, "$")}</td>                        
         </tr>`;
      });
      tablaResumen += `
            </tbody>
            <tfoot class="table-info">        
               <tr>
                  <td class="text-green" colspan="3">TOTAL</td>
                  <td class="text-green">${formatNum(totalValorFinal, "$")}</td>                                                  
               </tr>
            </tfoot>                       
      </table>`;
      $('#contenedorTablaResumen').html(tablaResumen);
   } else {
      const texto = `<p class="lead text-center">Resumen no disponible, Aún no se registra incentivo!!!</p>`;
      $('#contenedorTablaResumen').html(texto);
   }
}
// FUNCIÓN PARA OBTENER LOS DATOS BASE
const getDatosBase = async () => {
   const organizacion = $('#numOrg').val();
   const oficina = $('#oficinaHidden').val();
   const resp = await enviarPeticion({
      op: "G_DATOS_BASE",
      link: "../models/SeguimientoIncentivos.php",
      organizacion,
      oficina
   });

   let elementos = ``;
   resp.data.forEach(item => {
      elementos += `
      <tr>
         <td class="custom-td-2">${item.ID}</td>
         <td class="custom-td">${item.OFICINA_VENTAS} - ${item.CIUDAD}</td>
         <td class="custom-td">${item.PROVEEDOR}</td>
         <td class="custom-td">${item.PROVEEDOR_2}</td>
         <td class="custom-td">${item.DESCRIPCION1}</td>
         <td class="custom-td-2">${formatNum(item.CUOTA_VALOR, "$")}</td>
         <td class="custom-td-2">${item.CUOTA_IMPACTOS}</td>
         <td class="custom-td">${item.TIPO_SEGUIMIENTO}</td>
         <td class="custom-td-2">${item.FECHA_INICIO}</td>
         <td class="custom-td-2">${item.FECHA_FINAL}</td>
         <td><button class="btn btn-success custom-btn seguimiento"><i class="fa-solid fa-eye custom-fa"></i></button></td>
         <td><button class="btn btn-warning custom-btn editar"><i class="fa-solid fa-pen-to-square custom-fa"></i></button></td>              
      </tr>`;
   });
   $('#tablaIncentivos tbody').html(elementos);

   getResumenIncentivos();

   $('#tablaIncentivos').on('click', '.seguimiento', function () {
      const fila = $(this).closest('tr').find('td');
      const item = {
         organizacion: $('#numOrg').val(),
         idSeguimiento: fila.eq(0).text(),
         oficina: fila.eq(1).text().split('-')[0].trim(),
         grupoArticulo: fila.eq(2).text(),
         grupoArticulo2: fila.eq(3).text(),
         descProveedor: fila.eq(4).text(),
         cuota: fila.eq(5).text(),
         impacto: fila.eq(6).text(),
         tipoSeguimiento: fila.eq(7).text(),
         fechaInicio: fila.eq(8).text(),
         fechaFinal: fila.eq(9).text()
      }

      sessionStorage.ItemSeguimiento = JSON.stringify(item);
      getBeneficiarios(item.oficina);
      gestionarSeguimiento(item);
   });

   $('#tablaIncentivos').on('click', '.editar', function () {
      const fila = $(this).closest('tr').find('td');

      const item = {
         idSeguimiento: fila.eq(0).text(),
         cuota: fila.eq(5).text(),
         impacto: fila.eq(6).text(),
         fechaInicio: fila.eq(8).text(),
         fechaFinal: fila.eq(9).text()
      }

      sessionStorage.ItemActualizar = JSON.stringify(item);

      $('#cuotaValor').val(item.cuota);
      $('#cuotaImpacto').val(item.impacto);
      $('#fechaInicioEdi').val(item.fechaInicio);
      $('#fechaFinalEdi').val(item.fechaFinal);
      $('#modalSeguimiento').modal('show');
   });
}
// FUNCIÓN PARA OBTENER LOS DATOS BASE CON NOTAS DISPOONIBLES
const getDatosBaseConNotas = async () => {
   const organizacion = $('#numOrg').val();
   const oficina = $('#oficinaHidden').val();
   const { data } = await enviarPeticion({
      op: "G_DATOS_BASE_CON_NOTAS",
      link: "../models/SeguimientoIncentivos.php",
      organizacion,
      oficina
   });   

   let elementos = ``;
   data.forEach(item => {
      elementos += `
      <tr>
         <td class="custom-td-2">${item.ID}</td>
         <td class="custom-td">${item.OFICINA_VENTAS} - ${item.CIUDAD}</td>
         <td class="custom-td">${item.PROVEEDOR}</td>
         <td class="custom-td">${item.PROVEEDOR_2}</td>
         <td class="custom-td">${item.DESCRIPCION1}</td>
         <td class="custom-td-2">${formatNum(item.CUOTA_VALOR, "$")}</td>
         <td class="custom-td-2">${item.CUOTA_IMPACTOS}</td>
         <td class="custom-td">${item.TIPO_SEGUIMIENTO}</td>
         <td class="custom-td-2">${item.FECHA_INICIO}</td>
         <td class="custom-td-2">${item.FECHA_FINAL}</td>
         <td><button class="btn btn-success custom-btn seguimientoDos"><i class="fa-solid fa-eye custom-fa"></i></button></td>
      </tr>`;
   });

   $('#tablaIncentivosDos tbody').html(elementos);

   getBeneficiarios(oficina);

   $('#tablaIncentivosDos').on('click', '.seguimientoDos', function () {
      const fila = $(this).closest('tr').find('td');
      const item = {
         organizacion: $('#numOrg').val(),
         idSeguimiento: fila.eq(0).text(),
         oficina: fila.eq(1).text().split('-')[0].trim(),
         grupoArticulo: fila.eq(2).text(),
         grupoArticulo2: fila.eq(3).text(),
         descProveedor: fila.eq(4).text(),
         cuota: fila.eq(5).text(),
         impacto: fila.eq(6).text(),
         tipoSeguimiento: fila.eq(7).text(),
         fechaInicio: fila.eq(8).text(),
         fechaFinal: fila.eq(9).text()
      }

      getBeneficiarios(item.oficina);

      const itemExistente = itemsArrays.find(i => i.idSeguimiento === item.idSeguimiento);
      if (itemExistente) return;

      itemsArrays.push(item);
      Swal.fire("Liquidación de Incentivos", "Se agregó el incentivo correctamente", "success");
   });
}
// FUNCIÓN PARA GESTIONAR SEGUIMIENTO
const gestionarSeguimiento = async (item) => {
   try {
      showLoadingSwalAlert2("Cargando los datos... Espere un momento", false, true);

      const { idSeguimiento, organizacion, oficina, grupoArticulo2, descProveedor, cuota, impacto, tipoSeguimiento, fechaInicio, fechaFinal } = item;
      let zona = oficina.substring(0, 2);
      let fechaRappelsMes = fechaInicio.split("-")[1];
      let fechaRappelsAnio = fechaInicio.split("-")[0];

      let fechaInicioSTR = fechaInicio.split('-');
      let fechaFinalSTR = fechaFinal.split('-');
      fechaInicioSTR = `${fechaInicioSTR[0]}${fechaInicioSTR[1]}${fechaInicioSTR[2]}`;
      fechaFinalSTR = `${fechaFinalSTR[0]}${fechaFinalSTR[1]}${fechaFinalSTR[2]}`;

      let grupoArray = grupoArticulo2.split("-");
      let grupoArrayIN = grupoArray.map(item => `'${item}'`).join(", ");

      $('#seguimientoOculto').val(idSeguimiento);

      const resp = await enviarPeticion({
         op: "G_DATOS_SEGUIMIENTO",
         link: "../models/SeguimientoIncentivos.php",
         organizacion,
         zona,
         grupoArticulo: grupoArrayIN,
         fechaInicio: fechaInicioSTR,
         fechaFinal: fechaFinalSTR
      });

      resp.data = resp.data.filter(item => item.ZONA !== "212002" && item.ZONA !== "210090" && item.ZONA !== "210092" && item.ZONA !== "210093");

      const cuotaLimpia = parseFloat(cuota.replace(/^\$|\.|,/g, ""));
      let cuotaActual = 0;
      if (tipoSeguimiento === "VALOR NETO") cuotaActual = resp.data.reduce((acumulado, item) => acumulado + parseFloat(item.VALOR_NETO), 0);
      else cuotaActual = resp.data.reduce((acumulado, item) => acumulado + parseFloat(item.COSTO_INTERNO), 0);
      const impactoActual = resp.data.reduce((acumulado, item) => acumulado + parseFloat(item.IMPACTOS), 0);
      const cantidadActual = resp.data.reduce((acumulado, item) => acumulado + parseFloat(item.CANTIDAD), 0);
      let difCuota = 0;
      let difImpacto = 0;
      let signo = "";
      let signo2 = "";

      if (cuotaLimpia > cuotaActual) {
         difCuota = cuotaLimpia - cuotaActual;
         signo = "Menos";
      } else {
         difCuota = cuotaActual - cuotaLimpia;
         signo = "Mas";
      }

      if (parseInt(impacto) > impactoActual) {
         difImpacto = parseInt(impacto) - impactoActual;
         signo2 = "Menos";
      } else {
         difImpacto = impactoActual - parseInt(impacto);
         signo2 = "Mas";
      }

      const porcCuota = cuotaActual * 100 / cuotaLimpia;
      const porcImpacto = impactoActual * 100 / parseInt(impacto);

      $('#nav-profile-tab').attr('disabled', false);
      $('#nav-profile-tab-2').attr('disabled', false);
      $('#nav-profile-tab').click();

      $('#cuota').text(cuota);
      $('#cuotaActual').text(formatNum(cuotaActual, "$"));
      $('#difCuota').text(`${signo}: ${formatNum(difCuota, "$")}`);
      $('#porcCuota').text(porcCuota.toFixed(2) + "%");
      $('#impacto').text(impacto);
      $('#impactoActual').text(impactoActual);
      $('#porcImpacto').text(porcImpacto.toFixed(2) + "%");
      $('#difImpacto').text(`${signo2}: ${difImpacto}`);

      let datosResumen = ``;
      resp.data.forEach(item => {
         let VN = formatNum(item.VALOR_NETO, "$");
         let CI = formatNum(item.COSTO_INTERNO, "$");
         datosResumen += `
         <tr>
            <td class="custom-td-2">${item.ZONA}</td>
            <td class="custom-td">${item.ZONA_DESCRIPCION}</td>
            <td class="custom-td-2">${item.CANTIDAD}</td>
            <td class="custom-td-2">${item.IMPACTOS}</td>
            <td class="custom-td-2">${(tipoSeguimiento === "VALOR NETO") ? VN : CI}</td>
         </tr>`;
      });
      $('#tablaResumen tbody').html(datosResumen);
      $('#totalResumen').text(formatNum(cuotaActual, "$"));
      $('#totalImpactos').text(impactoActual);
      $('#totalCantidad').text(cantidadActual);
      $('#descProveedor').text(descProveedor);
      $('#contenedorTablaLiquidacion').html(``);
      $('#contenedorTablaLiquidacionZonas').html(``);
      $('#numeroNota').val("");
      $('#valorNota').val("");

      const resp2 = await enviarPeticion({
         op: "G_DATOS_NOTAS",
         link: "../models/SeguimientoIncentivos.php",
         idSeguimiento
      });

      const { NUMERO_NOTA, VALOR_NOTA } = resp2.data[0];

      if (NUMERO_NOTA !== "0" || VALOR_NOTA !== "0") {
         $('#numeroNota').val(NUMERO_NOTA);
         $('#valorNota').val(formatNum(VALOR_NOTA, "$"));

         const resumen = resumenDatosCoordinadores(resp.data, cuotaActual, VALOR_NOTA);
         let totalCoordinadores = 0;
         if (tipoSeguimiento === "VALOR NETO") totalCoordinadores = resumen.reduce((acumulado, item) => acumulado + item.TOTAL_NOTA_COORD_N, 0);
         else totalCoordinadores = resumen.reduce((acumulado, item) => acumulado + item.TOTAL_NOTA_COORD_C, 0);
         const mercadeo = (parseFloat(VALOR_NOTA) * porcentajeMercadeo) / 100;
         const gerenciaC = (parseFloat(VALOR_NOTA) * porcentajeGerComer) / 100;
         const coordCont = (parseFloat(VALOR_NOTA) * porcentajeCoorContac) / 100;
         const liquidacG = parseFloat(VALOR_NOTA) - mercadeo - gerenciaC - coordCont - totalCoordinadores;

         let thCoords = ``;
         let tdCoords = ``;
         let tdCoords2 = ``;

         const renderTemplatesCoords = (identificacion, nombre, valorNota) => `
            <tr>
               <td class="custom-td-2">${identificacion}</td>
               <td class="custom-td">${nombre}</td>
               <td class="custom-td-2">${formatNum(Math.round(valorNota), "$")}</td>                    
            </tr>`;

         const renderTemplatesCoords2 = (id1, id2, name1, name2, valor1) => `
            <tr>
               <td class="${(id1) ? 'custom-td-2' : 'custom-td text-danger'}">${id1 || "NO DISPONIBLE"}</td>
               <td class="custom-td ${(name1) ? '' : 'text-danger'}">${name1 || "NO DISPONIBLE"}</td>
               <td class="custom-td-2">${formatNum(Math.round(valor1), "$")}</td>                    
            </tr>
            <tr>
               <td class="${(id2) ? 'custom-td-2' : 'custom-td text-danger'}">${id2 || "NO DISPONIBLE"}</td>
               <td class="custom-td ${(name2) ? '' : 'text-danger'}">${name2 || "NO DISPONIBLE"}</td>
               <td class="custom-td-2">${formatNum(Math.round(valor1), "$")}</td>                    
            </tr>`;

         if (resumen.length) {
            resumen.forEach((item, index) => {
               const neto = item.TOTAL_NOTA_COORD_N;
               const costo = item.TOTAL_NOTA_COORD_C;
               thCoords += `<th>COORDINADOR COMERCIAL ${index + 1} (${porcentajeCoorComer}%)</th>`;
               tdCoords += `
               <td>
                  <div class="d-flex gap-2 align-items-center">
                     <p class="m-0">${item.NOMBRE.split(' ')[0]}:</p>
                     <p class="m-0">${formatNum(Math.round((tipoSeguimiento === "VALOR NETO") ? neto : costo), "$")}</p>
                  </div>
               </td>`;

               tdCoords2 += renderTemplatesCoords(item.IDENTIFICACION, item.NOMBRE, item.TOTAL_NOTA_COORD_N);
            });
         }

         const tablaLiquidacion = `
         <table class="table table-bordered table-sm mx-auto" id="tablaLiquidacion" style="width: 100%;">
            <thead class="table-info">
               <tr>
                  <th>VALOR NOTA</th>
                  <th>NÚMERO NOTA</th>
                  <th>LIQUIDACIÓN FDV (${porcentajeFDV}%)</th>                      
                  <th>MERCADEO (${porcentajeMercadeo}%)</th>
                  <th>GERENCIA COMERCIAL (${porcentajeGerComer}%)</th>
                  <th>COORDINADOR CONTACT CENTER (${porcentajeCoorContac}%)</th>
                  ${thCoords}
               </tr>
            </thead>
            <tbody>
               <tr>
                  <td>${formatNum(VALOR_NOTA, "$")}</td>
                  <td>${NUMERO_NOTA}</td>
                  <td>${formatNum(Math.round(liquidacG), "$")}</td>
                  <td>${formatNum(Math.round(mercadeo), "$")}</td>
                  <td>${formatNum(Math.round(gerenciaC), "$")}</td>
                  <td>${formatNum(Math.round(coordCont), "$")}</td>
                  ${tdCoords}
               </tr>
            </tbody>                       
         </table>`;
         $('#contenedorTablaLiquidacion').html(tablaLiquidacion);        

         let tablaLiquidacionZonas = `
         <table class="table table-bordered table-hover table-sm mx-auto" id="tablaLiquidacionZonas" style="width: 60%;">
            <thead class="table-info">
               <tr>
                  <th colspan="4">RAPPELS</th>
                  <th class="custom-td" colspan="4">${descProveedor} ${meses[fechaRappelsMes]} ${fechaRappelsAnio}</th>                           
               </tr>
               <tr>
                  <th colspan="8" style="background-color: white;"></th>                            
               </tr>
               <tr>
                  <th>ZONA</th>
                  <th>NOMBRE ZONA</th>
                  <th>VALORES</th>
                  <th>% LIQUIDACIÓN</th>                            
                  <th>VALOR ZONA</th>
                  <th>VALOR X CADA UNO</th>                            
               </tr>
            </thead>
            <tbody>`;

         let tablaLiquidacionConsolidados = `
         <div class="d-flex gap-2 align-items-center justify-content-between mb-2" style="width: 60%; margin: 0 auto;">
            <h5 class="text-center text-green m-0">CONSOLIDADO BENEFICIARIOS - LIQUIDACIÓN</h5>
            <button class="btn btn-outline-success btn-sm shadow-sm" id="btnExportarConsolidado">
               Exportar a Excel
            </button>         
         </div>
         <table class="table table-bordered table-hover table-sm mx-auto" id="tablaLiquidacionZonasConsolidado" style="width: 60%;">
            <thead class="table-info">
               <tr>
                  <th>CEDULA</th>
                  <th>BENEFICIARIO</th>
                  <th>VALOR INCENTIVO</th>
               </tr>
            </thead>
            <tbody> 
            ${renderTemplatesCoords(gerenteMercadeo[0]?.IDENTIFICACION, gerenteMercadeo[0]?.NOMBRE, mercadeo)}
            ${renderTemplatesCoords(gerenteVentas[0]?.IDENTIFICACION, gerenteVentas[0]?.NOMBRE, gerenciaC)}
            ${renderTemplatesCoords(coordContact[0]?.IDENTIFICACION, coordContact[0]?.NOMBRE, coordCont)}
            ${tdCoords2}`;

         if (tipoSeguimiento === "VALOR NETO") {
            resp.data.forEach(item => {
               const ZI = zonasParejas.filter(itemPareja => itemPareja.zona === item.ZONA);
               const i1 = ZI[0]?.integrantes[0] || "";
               const i2 = ZI[0]?.integrantes[1] || "";
               const porcentajeVenta = (parseInt(item.VALOR_NETO) / cuotaActual) * 100;
               const incentivoZona = (liquidacG * porcentajeVenta) / 100;
               const valorCadaVendedor = incentivoZona / 2;

               tablaLiquidacionZonas += `
               <tr>
                  <td class="custom-td-2">${item.ZONA}</td>
                  <td class="custom-td">${item.ZONA_DESCRIPCION}</td>
                  <td class="custom-td-2">${formatNum(item.VALOR_NETO, "$")}</td>
                  <td class="custom-td-2">${porcentajeVenta.toFixed(2)}%</td>
                  <td class="custom-td-2">${formatNum(Math.round(incentivoZona), "$")}</td>
                  <td class="custom-td-2">${formatNum(Math.round(valorCadaVendedor), "$")}</td>                               
               </tr>`;

               tablaLiquidacionConsolidados += renderTemplatesCoords2(i1.IDENTIFICACION, i2.IDENTIFICACION, i1.NOMBRE, i2.NOMBRE, valorCadaVendedor);
            });
            tablaLiquidacionZonas += `</tbody></table>`;
            $('#contenedorTablaLiquidacionZonas').html(tablaLiquidacionZonas);

            tablaLiquidacionConsolidados += `</tbody></table>`;
            $('#contenedorTablaLiquidacionConsolidados').html(tablaLiquidacionConsolidados);
         } else {
            resp.data.forEach(item => {
               const ZI = zonasParejas.filter(itemPareja => itemPareja.zona === item.ZONA);
               const i1 = ZI[0]?.integrantes[0] || "";
               const i2 = ZI[0]?.integrantes[1] || "";
               const porcentajeVenta = (parseFloat(item.COSTO_INTERNO) / cuotaActual) * 100;
               const incentivoZona = (liquidacG * porcentajeVenta) / 100;
               const valorCadaVendedor = incentivoZona / 2;

               tablaLiquidacionZonas += `
               <tr>
                  <td class="custom-td-2">${item.ZONA}</td>
                  <td class="custom-td">${item.ZONA_DESCRIPCION}</td>
                  <td class="custom-td-2">${formatNum(item.COSTO_INTERNO, "$")}</td>
                  <td class="custom-td-2">${porcentajeVenta.toFixed(2)}%</td>
                  <td class="custom-td-2">${formatNum(Math.round(incentivoZona), "$")}</td>
                  <td class="custom-td-2">${formatNum(Math.round(valorCadaVendedor), "$")}</td>                            
               </tr>`;

               tablaLiquidacionConsolidados += renderTemplatesCoords2(i1.IDENTIFICACION, i2.IDENTIFICACION, i1.NOMBRE, i2.NOMBRE, valorCadaVendedor);
            });
            tablaLiquidacionZonas += `</tbody></table>`;
            $('#contenedorTablaLiquidacionZonas').html(tablaLiquidacionZonas);

            tablaLiquidacionConsolidados += `</tbody></table>`;
            $('#contenedorTablaLiquidacionConsolidados').html(tablaLiquidacionConsolidados);
         }
      } else {
         const texto = `<p class="lead text-center">Liquidación no disponible, aún no se fija el valor de la nota!!!</p>`;
         $('#contenedorTablaLiquidacion').html(texto);
      }

   } catch (error) {
      console.log(error);
   } finally {
      dissminSwal();
   }
}
// FUNCIIONALIDAD PARA LIQUIDAR VARIOS CONVENIOS
const liquidarVariosConvenios = async (arrayItems) => {
   if (!arrayItems.length) {
      Swal.fire("Liquidación de Incentivos", "Se debe seleccionar al menos un incentivo para realizar la liquidación", "error");
      return;
   }

   const result = await confirmAlert("Liquidación de Incentivos", "Se liquidarán los incentivos seleccionados... ¿Desea continuar?");
   if (!result.isConfirmed) return;

   const resultados = [];

   for (const item of arrayItems) {
      try {
         const {
            idSeguimiento,
            organizacion,
            oficina,
            grupoArticulo2,
            descProveedor,
            cuota,
            impacto,
            tipoSeguimiento,
            fechaInicio,
            fechaFinal
         } = item;

         let zona = oficina.substring(0, 2);

         let fechaInicioSTR = fechaInicio.replaceAll("-", "");
         let fechaFinalSTR = fechaFinal.replaceAll("-", "");

         let grupoArrayIN = grupoArticulo2
            .split("-")
            .map(g => `'${g}'`)
            .join(", ");

         const resp = await enviarPeticion({
            op: "G_DATOS_SEGUIMIENTO",
            link: "../models/SeguimientoIncentivos.php",
            organizacion,
            zona,
            grupoArticulo: grupoArrayIN,
            fechaInicio: fechaInicioSTR,
            fechaFinal: fechaFinalSTR
         });

         const data = resp.data.filter(i => i.ZONA !== "212002");

         const cuotaLimpia = parseFloat(cuota.replace(/^\$|\.|,/g, ""));

         const cuotaActual = data.reduce((acc, i) =>
            acc + parseFloat(
               tipoSeguimiento === "VALOR NETO"
                  ? i.VALOR_NETO
                  : i.COSTO_INTERNO
            ), 0);

         const resp2 = await enviarPeticion({
            op: "G_DATOS_NOTAS",
            link: "../models/SeguimientoIncentivos.php",
            idSeguimiento
         });

         const { NUMERO_NOTA, VALOR_NOTA } = resp2.data[0];

         if (VALOR_NOTA === "0") continue;

         const valorNota = parseFloat(VALOR_NOTA);

         const mercadeo = (valorNota * porcentajeMercadeo) / 100;
         const gerencia = (valorNota * porcentajeGerComer) / 100;
         const contact = (valorNota * porcentajeCoorContac) / 100;

         const resumen = resumenDatosCoordinadores(data, cuotaActual, valorNota);

         const totalCoords = resumen.reduce((acc, r) =>
            acc + (tipoSeguimiento === "VALOR NETO"
               ? r.TOTAL_NOTA_COORD_N
               : r.TOTAL_NOTA_COORD_C), 0);

         const fdv = valorNota - mercadeo - gerencia - contact - totalCoords;

         const beneficiarios = [];

         if (gerenteMercadeo[0]) {
            beneficiarios.push({
               cedula: gerenteMercadeo[0].IDENTIFICACION,
               nombre: gerenteMercadeo[0].NOMBRE,
               valor: Math.round(mercadeo),
               rol: "MERCADEO"
            });
         }

         if (gerenteVentas[0]) {
            beneficiarios.push({
               cedula: gerenteVentas[0].IDENTIFICACION,
               nombre: gerenteVentas[0].NOMBRE,
               valor: Math.round(gerencia),
               rol: "GERENCIA"
            });
         }

         if (coordContact[0]) {
            beneficiarios.push({
               cedula: coordContact[0].IDENTIFICACION,
               nombre: coordContact[0].NOMBRE,
               valor: Math.round(contact),
               rol: "CONTACT CENTER"
            });
         }

         // coordinadores
         resumen.forEach(r => {
            beneficiarios.push({
               cedula: r.IDENTIFICACION,
               nombre: r.NOMBRE,
               valor: Math.round(
                  tipoSeguimiento === "VALOR NETO"
                     ? r.TOTAL_NOTA_COORD_N
                     : r.TOTAL_NOTA_COORD_C
               ),
               rol: "COORDINADOR"
            });
         });

         data.forEach(d => {
            const ZI = zonasParejas.find(z => z.zona === d.ZONA);
            if (!ZI) return;

            const base = tipoSeguimiento === "VALOR NETO"
               ? parseFloat(d.VALOR_NETO)
               : parseFloat(d.COSTO_INTERNO);

            const porcentaje = base / cuotaActual;
            const incentivoZona = fdv * porcentaje;
            const valorCada = incentivoZona / 2;

            ZI.integrantes.forEach(p => {
               if (!p) return;

               beneficiarios.push({
                  cedula: p.IDENTIFICACION,
                  nombre: p.NOMBRE,
                  valor: Math.round(valorCada),
                  rol: "VENDEDOR",
                  zona: d.ZONA
               });
            });
         });

         resultados.push({
            idSeguimiento,
            proveedor: descProveedor,
            numeroNota: NUMERO_NOTA,
            valorNota,
            beneficiarios
         });

      } catch (error) {
         console.error("Error en seguimiento:", item.idSeguimiento, error);
      }
   }

   return resultados;
}
// CONSOLIDAR BENEFICIARIOS POR CÉDULA
const consolidarPro = (beneficiarios) => {
   const mapa = {};

   beneficiarios.forEach(b => {
      const key = `${b.cedula}-${b.rol}`;

      if (!mapa[key]) {
         mapa[key] = { ...b };
      } else {
         mapa[key].valor += b.valor;
      }
   });

   return Object.values(mapa);
};
// GENERAR PDF DE LIQUIDACIÓN DE VARIOS CONVENIOS
const generarPDF = (resultados) => {
   const { jsPDF } = window.jspdf;
   const doc = new jsPDF();

   let y = 15;

   resultados.forEach((convenio, index) => {
      const {
         proveedor,
         numeroNota,
         valorNota,
         beneficiarios
      } = convenio;

      doc.setFont("helvetica", "bold");
      doc.setFontSize(13);
      doc.text(`LIQUIDACIÓN DE INCENTIVOS`, 10, y);

      y += 6;

      doc.setDrawColor(0);
      doc.line(10, y, 200, y);

      y += 6;

      doc.setFontSize(10);
      doc.setFont("helvetica", "normal");

      doc.text(`Proveedor:`, 10, y);
      doc.setFont("helvetica", "bold");
      doc.text(`${proveedor}`, 35, y);

      y += 5;

      doc.setFont("helvetica", "normal");
      doc.text(`Número de Nota:`, 10, y);
      doc.setFont("helvetica", "bold");
      doc.text(`${numeroNota}`, 45, y);

      y += 5;

      doc.setFont("helvetica", "normal");
      doc.text(`Valor Nota:`, 10, y);
      doc.setFont("helvetica", "bold");
      doc.text(`$${valorNota.toLocaleString()}`, 35, y);

      y += 8;

      const body = beneficiarios.map(b => [
         b.cedula || "N/A",
         b.nombre || "N/A",
         `$${b.valor.toLocaleString()}`
      ]);

      doc.autoTable({
         startY: y,
         head: [["CÉDULA", "NOMBRE", "VALOR"]],
         body,
         theme: "grid",
         styles: {
            font: "helvetica",
            fontSize: 9,
            cellPadding: 2
         },
         headStyles: {
            fillColor: [40, 40, 40],
            textColor: 255,
            fontStyle: "bold"
         }
      });

      const total = beneficiarios.reduce((acc, b) => acc + b.valor, 0);

      y = doc.lastAutoTable.finalY + 6;

      doc.setFont("helvetica", "bold");
      doc.setFontSize(11);
      doc.text(`TOTAL INCENTIVO: $${total.toLocaleString()}`, 10, y);

      y += 12;

      if (y > 260 && index < resultados.length - 1) {
         doc.addPage();
         y = 15;
      }
   });

   if (resultados.length > 1) {
      const todos = resultados.flatMap(r => r.beneficiarios);
      const consolidado = consolidarPro(todos);
   
      doc.addPage();
   
      doc.setFont("helvetica", "bold");
      doc.setFontSize(13);
      doc.text("RESUMEN GENERAL DE BENEFICIARIOS", 10, 15);
   
      doc.line(10, 18, 200, 18);
   
      const bodyResumen = consolidado.map(b => [
         b.cedula,
         b.nombre,
         `$${b.valor.toLocaleString()}`
      ]);
   
      doc.autoTable({
         startY: 22,
         head: [["CÉDULA", "NOMBRE", "TOTAL"]],
         body: bodyResumen,
         styles: {
            font: "helvetica",
            fontSize: 9
         },
         headStyles: {
            fillColor: [0, 102, 204],
            textColor: 255
         }
      });     
   }

   doc.save("Liquidacion_Incentivos.pdf");
};
// FUNCIÓN PARA GESTONAR DATOS DE LA NOTA
const gestionarDatosNota = async () => {
   const idSeguimiento = $('#seguimientoOculto').val();
   const numeroNota = $('#numeroNota').val();
   const valorNota = $('#valorNota').val().replace(/^\$|\.|,/g, "");

   const item = JSON.parse(sessionStorage.ItemSeguimiento);

   if (!numeroNota || !valorNota) {
      Swal.fire("Campos requeridos", "Se debe diligenciar el número y valor de la nota", "error");
      return;
   }

   const resp = await enviarPeticion({
      op: "G_DATOS_NOTAS",
      link: "../models/SeguimientoIncentivos.php",
      idSeguimiento
   });

   const { NUMERO_NOTA, VALOR_NOTA } = resp.data[0];

   if (NUMERO_NOTA === "0" || VALOR_NOTA === "0") {
      const result = await confirmAlert("Asignar Datos Nota", "Se asignará al seguimiento los datos relacionados a la nota");
      if (!result.isConfirmed) return;

      const confirmUpdate = await enviarPeticion({
         op: "U_DATOS_NOTA",
         link: "../models/SeguimientoIncentivos.php",
         idSeguimiento,
         numeroNota,
         valorNota
      });
      if (confirmUpdate.ok) {
         $('#numeroNota').val("");
         $('#valorNota').val("");
         Swal.fire("Asignar Datos Nota", "Se asignaron los datos de la nota correctamente", "success");
         gestionarSeguimiento(item);
      }
   } else {
      const result = await confirmAlert("Actualizar Datos Nota", "Ya existe número y valor de la nota, ¿Está seguro(a) de realizar el cambio de los datos asignados?");
      if (!result.isConfirmed) return;

      const confirmUpdate = await enviarPeticion({
         op: "U_DATOS_NOTA",
         link: "../models/SeguimientoIncentivos.php",
         idSeguimiento,
         numeroNota,
         valorNota
      });
      if (confirmUpdate.ok) {
         $('#numeroNota').val("");
         $('#valorNota').val("");
         Swal.fire("Actualizar Datos Nota", "Se actualizaron los datos de la nota correctamente", "success");
         gestionarSeguimiento(item);
      }
   }

   getResumenIncentivos();
}
// FUNCIÓN PARA ACTUALIZAR LOS DATOS BASE
const actualizarDatos = async () => {
   let { idSeguimiento, cuota, impacto, fechaInicio, fechaFinal } = JSON.parse(sessionStorage.ItemActualizar);
   cuota = cuota.replace(/^\$|\.|,/g, "");
   const cuotaValor = $('#cuotaValor').val().replace(/^\$|\.|,/g, "");
   const cuotaImpacto = $('#cuotaImpacto').val();
   const fechaInicioEdi = $('#fechaInicioEdi').val();
   const fechaFinalEdi = $('#fechaFinalEdi').val();

   if (cuota === cuotaValor && impacto === cuotaImpacto && fechaInicio === fechaInicioEdi && fechaFinal === fechaFinalEdi) {
      $('#modalSeguimiento').modal('hide');
      return;
   }

   const result = await confirmAlert("Actualizar Datos", "Se actualizarán los datos... ¿Desea continuar?");
   if (!result.isConfirmed) return;

   const resp = await enviarPeticion({
      op: "U_DATOS_BASE",
      link: "../models/SeguimientoIncentivos.php",
      idSeguimiento,
      cuotaValor,
      cuotaImpacto,
      fechaInicioEdi,
      fechaFinalEdi
   });

   if (resp.ok) {
      Swal.fire("Actualizar Datos", "Los datos se actualizaron correctamente", "success");
      getDatosBase();
      getDatosBaseConNotas();
      $('#nav-profile-tab').attr('disabled', true);
      $('#nav-profile-tab-2').attr('disabled', true);
      $('#modalSeguimiento').modal('hide');
   }
}

const getZonasVentas = async () => {
   const resp = await enviarPeticion({
      op: "G_ZONAS_VENTAS",
      link: "../models/SeguimientoVisitas.php"
   });

   let zonas = `<option value="">--Seleccione la zona--</option>`;
   let filtro = $('#oficinaConsulta').val();

   let zona = filtro.substring(0, 2);
   let zonasFiltradas = '';

   if (zona == 10 || zona == 20) zonasFiltradas = resp.filter(item => item.ZONA_VENTAS.substring(0, 1) === filtro.substring(0, 1));
   else zonasFiltradas = resp.filter(item => item.ZONA_VENTAS.substring(0, 2) === filtro.substring(0, 2));

   zonasFiltradas.forEach(item => {
      zonas += `<option value="${item.ZONA_VENTAS}">${item.ZONA_VENTAS} - ${item.ZONA_DESCRIPCION}</option>`;
   });

   $('#zonaConsulta, #zonaAsignar').html(zonas);
}

const getUsuarios = async () => {
   const oficina = $('#oficinaHidden').val();
   const organizacion = $('#numOrg').val();

   const { data } = await enviarPeticion({
      op: "G_USUARIOS",
      link: "../models/SeguimientoIncentivos.php",
      oficina,
      organizacion
   });

   let usuarios = `<option value="">--Seleccione el usuario--</option>`;

   data.forEach(item => {
      usuarios += `<option value="${item.ID}">${item.NOMBRE}</option>`;
   });

   $('#usuarioAsignar').html(usuarios);
}

const getUsuariosXZona = async () => {
   const zonaSeleccionada = $('#zonaConsulta').val();

   if (!zonaSeleccionada) {
      Swal.fire("Campo requerido", "Se debe seleccionar una zona para consultar los usuarios", "error");
      return;
   }

   try {
      const { data } = await enviarPeticion({
         op: "G_USUARIOS_ZONAS",
         link: "../models/SeguimientoIncentivos.php",
         zona: zonaSeleccionada
      });

      if (data.length) {
         let tabla = `         
         <table class="table table-bordered table-hover table-sm mx-auto" id="tablaUsuariosZona" style="width: 60%;">
               <thead class="table-info">
                  <tr>
                     <th class="text-green">N°</th>
                     <th class="text-green">NOMBRE USUARIO</th>
                     <th class="text-green">ROL QUE DESEMPEÑA</th>
                     <th class="text-green text-center">ESTADO ACTUAL</th>
                     <th class="text-green text-center">ACCIONES</th>
                  </tr>
               </thead>
               <tbody>`;

         data.forEach((item, index) => {
            const clase = (item.ESTADO === "ACTIVO") ? "text-success" : "text-danger";

            tabla += `
            <tr>
               <td class="custom-td">${index + 1}</td>
               <td class="custom-td">${item.NOMBRE}</td>
               <td class="custom-td">${item.ROL}</td>
               <td class="custom-td text-center ${clase} fw-bold">${item.ESTADO}</td>
               <td class="text-center">
                  <button class="btn btn-outline-warning btn-sm estado" data-id="${item.ID}" ${(item.ESTADO === "INACTIVO") ? 'disabled' : ''} title="Con esta opción se puede inactivar el usuario, hágalo solo si el usuaro ya no hace parte de la empresa, recuerde que al inactivar el usuario este no podrá acceder al sistema... Si tiene dudas, mejor consulte con el área de talento humano y/o sistemas">
                     <i class="fa-solid fa-toggle-off"></i>
                  </button>

                  <button class="btn btn-outline-danger btn-sm eliminar-asociacion" data-id="${item.ID}" title="Con esta opción se puede eliminar la asociación del usuario a la zona">
                     <i class="fa-solid fa-trash"></i>
                  </button>
               </td>
            </tr>`;
         });
         tabla += `</tbody></table>`;
         $('#contenedorTablaUsuariosZonas').html(tabla);
      } else {
         $('#contenedorTablaUsuariosZonas').html(`<p class="lead text-center">No hay usuarios asociados a esta zona</p>`);
      }
   } catch (error) {
      console.log(error);
   }
}

const inactivarUsuario = async (idUsuario) => {
   const result = await confirmAlert("Inactivar Usuario", "¿Está seguro(a) de inactivar este usuario? Recuerde que al inactivarlo este no podrá acceder al sistema... Si tiene dudas, mejor consulte con el área de talento humano y/o sistemas... ¿Desea continuar?");
   if (!result.isConfirmed) return;

   try {
      const { ok } = await enviarPeticion({
         op: "INACTIVAR_USUARIO",
         link: "../models/SeguimientoIncentivos.php",
         idUsuario
      });

      if (ok) {
         Swal.fire("Inactivar Usuario", "El usuario se inactivó correctamente", "success");
         getUsuariosXZona();
      }
   } catch (error) {
      console.log(error);
   }
}

const eliminarAsociacionUsuario = async (idUsuario, zona) => {
   const result = await confirmAlert("Eliminar Asociación de Usuario", "¿Está seguro(a) de eliminar la asociación de este usuario a la zona?... ¿Desea continuar?");
   if (!result.isConfirmed) return;

   try {
      const { ok } = await enviarPeticion({
         op: "ELIMINAR_ASOCIACION_USUARIO",
         link: "../models/SeguimientoIncentivos.php",
         idUsuario,
         zona
      });

      if (ok) {
         Swal.fire("Eliminar Asociación de Usuario", "La asociación del usuario a la zona se eliminó correctamente", "success");
         getUsuariosXZona();
      }
   } catch (error) {
      console.log(error);
   }
}

const guardarUsuario = async () => {
   const usuarioAsignar = $('#usuarioAsignar').val();
   const zonaAsignar = $('#zonaAsignar').val();

   if (!usuarioAsignar || !zonaAsignar) {
      Swal.fire("Campos requeridos", "Se debe seleccionar usuario y zona para guardar", "error");
      return;
   }

   const { data } = await enviarPeticion({
      op: "VALIDAR_USUARIOS_ZONAS",
      link: "../models/SeguimientoIncentivos.php",
      idUsuario: usuarioAsignar,
      zona: zonaAsignar
   });

   if (parseInt(data[0].CANTIDAD) > 0) {
      Swal.fire("Asociación existente", "La asociación entre el usuario y la zona ya existe", "error");
      return;
   }

   const result = await confirmAlert("Guardar Datos", "Se guardarán los datos diligenciados... ¿Han sido verificados y confirmados?");
   if (!result.isConfirmed) return;

   const resp = await enviarPeticion({
      op: "GARDAR_USUARIO_ZONA",
      link: "../models/SeguimientoIncentivos.php",
      idUsuario: usuarioAsignar,
      zona: zonaAsignar
   });

   if (resp.ok) {
      Swal.fire("Guardar Datos", "Se guardaron los datos correctamente", "success");
      $('#modalAsignarUsuarios').modal('hide');
      $('#usuarioAsignar').val("");
      $('#zonaAsignar').val("");
   }
}

// EJECUCIÓN DE FUNCIONALIDADES
$(function () {
   getDatosBase();
   getDatosBaseConNotas();
   
   setTimeout(() => {
      $("#oficina").select2();
      $('#proveedor').select2({
         placeholder: "Seleccione uno o varios grupo de articulos",
         allowClear: true
      });
   }, 500);
   
   const oficinas = OficinasVentas('S');
   const oficinas2 = OficinasVentas('N');
   $("#oficina").html(oficinas);
   $("#oficinaConsulta").html(oficinas2);

   getZonasVentas();
   getUsuarios();
   
   seteoFechas();
   
   getGruposArticulos();  
   
   getBeneficiarios2($('#oficinaHidden').val());

   $('#oficinaConsulta').change(function () {
      getZonasVentas();
   });

   $('#cuotaValores, #valorNota, #cuotaValor').on('input', function () {
      let value = $(this).val().replace(/[^0-9]/g, '');
      if (value) value = parseFloat(value).toLocaleString('es-ES', { minimumFractionDigits: 0 });
      if (value) $(this).val("$" + value);
      else $(this).val("");
   });

   $("#cuotaImpactos, #numeroNota, #cuotaImpacto").on("input", function () {
      this.value = this.value.replace(/\D/g, "");
   });

   $('#nav-profile-tab').attr('disabled', true);
   $('#nav-profile-tab-2').attr('disabled', true);

   $('#guardarDatos').click(function () {
      guardarDatosBase();
   });

   $('#guardarNota').click(function () {
      gestionarDatosNota();
   });

   $('#actualizarDatos').click(function () {
      actualizarDatos();
   });

   $('#liquidarConvenios').click(async function () {
      const resultado = await liquidarVariosConvenios(itemsArrays);
      generarPDF(resultado);
   });

   $(document).on('click', '#btnExportarConsolidado', function () {
      const table = document.getElementById('tablaLiquidacionZonasConsolidado');
      const wb = XLSX.utils.table_to_book(table);
      XLSX.writeFile(wb, 'Consolidado_Beneficiarios_Liquidacion.xlsx');
   });

   $('#consultarZona').click(function () {
      getUsuariosXZona();
   });

   $('#btnAsigarUsuario').click(function () {
      $('#modalAsignarUsuarios').modal('show');
   });

   $('#agregarUsuario').click(function () {
      guardarUsuario();
   });

   $(document).on('click', '.estado', function () {
      const idUsuario = $(this).data('id');
      inactivarUsuario(idUsuario);
   });

   $(document).on('click', '.eliminar-asociacion', function () {
      const idUsuario = $(this).data('id');
      const zona = $('#zonaConsulta').val();
      eliminarAsociacionUsuario(idUsuario, zona);
   });
});