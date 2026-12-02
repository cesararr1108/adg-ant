const mesesArray = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
const mesesArrayShort = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

// FUNCIÓN LOADING DE LA APP
function LoadImg2(texto = "Cargando...") {
   const html = `
   <img src="../resources/icons/preloader.gif" alt="Cargando..." />
   <figcaption style="font-size: 23px; margin-bottom: 5px; font-weight: bold; text-align: center;">${texto}</figcaption>`;

   const loader = document.getElementById("loaderCartera");
   loader.innerHTML = html;
   loader.style.display = "flex";
}
// FUNCIÓN PARA DESMONTAR LOADING
function UnloadImg2() {
   const loader = document.getElementById("loaderCartera");
   loader.style.display = "none";
   loader.innerHTML = "";
}
// FUNCIÓN PARA CORTAR TEXTO
function cortarTexto(texto, maxLongitud) {
   return texto.length > maxLongitud ? texto.slice(0, maxLongitud) + '...' : texto;
}
// FUNCIÓN PARA REALIZAR CONFIRMACIONES
const confirmAlert = async (title, text) => {
   const result = await Swal.fire({
      title: `${title}`,
      text: `${text}`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Aceptar',
      cancelButtonText: 'Cancelar',
   });
   return result;
}
// FORMATEAR FECHAS QUE VIENEN DE BASE DE DATOS
const formatDate = (dateString) => {
   const processedDateString = dateString.replace(/:(\d{3})([AP]M)/, " $2");
   const date = new Date(processedDateString);
   const options = {
      day: "numeric",
      month: "long",
      year: "numeric",
      hour: "numeric",
      minute: "numeric",
      hour12: true
   };
   return new Intl.DateTimeFormat("es-ES", options).format(date);
}
// FUNCIÓN PARA RESETEO DE CAMPOS
const limpiar = () => {
   $('#nombreTarea').val("");
   $("#SlcOficina").html(OficinasVentas('S'));
   $('#txtGestores, #txtZonas').val(null).trigger('change');
   const fechaActual = new Date().toISOString().split('T')[0];
   $('#fechaVencimiento1, #fechaVencimiento2, #fechaGestion1, #fechaGestion2').val(fechaActual);
}
// FUNCIÓN PARA FILTRAR TABLAS
const filtrar = (filtro, idTabla) => {
   const filas = document.querySelectorAll(`#${idTabla} tbody tr`);

   filas.forEach(fila => {
      const celdas = fila.querySelectorAll('td');
      const coincide = Array.from(celdas).some(td => td.textContent.toLowerCase().includes(filtro));

      fila.style.display = coincide ? '' : 'none';
   });
}
// EXPORTAR A EXCEL
function exportarExcel(nombreArchivo = "reporteCartera.xlsx", nombreHoja = "Datos", idTabla) {
   const tabla = document.getElementById(`${idTabla}`);
   if (!tabla) {
      console.log("No se encontró la tabla");
      return;
   }

   const wb = XLSX.utils.table_to_book(tabla, {
      sheet: nombreHoja,
      raw: true,
   });

   XLSX.writeFile(wb, nombreArchivo);
}
// OBTENER GESTORES DE CARTERA
const obtenerEncargados = async () => {
   const oficina = $('#oficina').val();
   try {
      const { data } = await enviarPeticion({ op: "G_GESTORES", link: "../models/CumplimientoCartera.php", oficina });
      let opciones = ``;
      let opciones2 = `<option value="0">--Seleccione--</option>`;
      data.forEach(item => opciones += `<option value="${item.CODIGO_ENCARGADO}">${item.NOMBRE_ENCARGADO}</option>`);
      data.forEach(item => opciones2 += `<option value="${item.CODIGO_ENCARGADO}">${item.NOMBRE_ENCARGADO}</option>`);
      $('#txtGestores').html(opciones);
      $('#txtGestores2').html(opciones2);
   } catch (error) {
      console.log(error);
   }
}
// OBTENER GESTORES DE CARTERA
const obtenerMotivosCartera = async () => {
   try {
      const { data } = await enviarPeticion({ op: "G_MOTIVOS", link: "../models/CumplimientoCartera.php" });
      let opciones = `<option value="">--Seleccionar Motivo--</option>`;
      data.forEach(item => opciones += `<option value="${item.ID}">${item.DESCRIPCION}</option>`);
      $('#motivosCartera').html(opciones);
   } catch (error) {
      console.log(error);
   }
}
// OBTENER TAREAS GESTOR
const getTareasGestor = async (gestor) => {
   try {
      const { data } = await enviarPeticion({ op: "G_TAREAS_GESTOR", link: "../models/CumplimientoCartera.php", gestor });
      if (data.length) {
         let tabla = `
         <h5 class="text-green text-center">LISTADO DE TAREAS</h5>
         <table class="table table-bordered table-hover table-sm w-100" id="tablaTareas">
            <thead>
               <tr>
                  <th class="bag-info size-th">NOMBRE TAREA</th>
                  <th class="bag-info size-th">FECHA</th>
                  <th class="bag-info size-th">CÓDIGO GESTOR</th>
                  <th class="bag-info size-th">GESTOR</th>
                  <th class="bag-info size-th text-center">DETALLE</th>
                  <th class="bag-info size-th text-center">ELIMINAR</th>
               </tr>
            </thead>
            <tbody>`;

         data.forEach(item => {
            tabla += `
            <tr>
               <td class="size-13 vertical fw-semibold">${item.NOMBRE_TAREA}</td>
               <td class="size-14 vertical fw-semibold">${item.FECHA}</td>
               <td class="size-14 vertical fw-semibold">${item.GESTOR}</td>
               <td class="size-13 vertical fw-semibold">${item.NOMBRE_GESTOR}</td>
               <td class="text-center">
                  <button class="btn btn-outline-primary btn-sm detalle" data-id="${item.ID}">
                     <i class="fa-solid fa-ellipsis fa-lg"></i>
                  </button>
               </td>
               <td class="text-center">
                  <button class="btn btn-outline-danger btn-sm eliminar" data-id="${item.ID}">
                     <i class="fa-solid fa-trash-can"></i>
                  </button>
               </td>
            </tr>`;
         });

         tabla += ` </tbody></table><hr>`;
         $('#contenedorTablaTareas').html(tabla);

         $('#tablaTareas').on('click', '.detalle', function () {
            debugger;
            const idTarea = this.getAttribute("data-id");
            getDetalleTarea(idTarea);
         });
      } else {
         $('#contenedorTablaTareas').html(`<p class="lead text-center">No hay tareas asignadas al gestor(a)</p>`);
      }
   } catch (error) {
      console.log(error);
   }
}
// OBTENER TAREAS GESTOR
const getDetalleTarea = async (idTarea) => {
   try {
      const { data } = await enviarPeticion({ op: "G_DETALLE_TAREA", link: "../models/CumplimientoCartera.php", idTarea });

      if (data.length) {
         let tabla = `
         <table class="table table-bordered table-hover table-sm w-100" id="tablaTareas">
            <thead>
               <tr>
                  <th class="bag-info size-th no-wrap">N°</th>
                  <th class="bag-info size-th no-wrap">CÓDIGO SAP</th>
                  <th class="bag-info size-th no-wrap">NOMBRE CLIENTE</th>
                  <th class="bag-info size-th no-wrap">RAZÓN COMERCIAL</th>
                  <th class="bag-info size-th no-wrap">TELÉFONO</th>
                  <th class="bag-info size-th no-wrap">ZONA</th>
                  <th class="bag-info size-th no-wrap">ÚLTIMA GESTIÓN</th>
                  <th class="bag-info size-th no-wrap">CLASE DOCUMENTO</th>
                  <th class="bag-info size-th no-wrap">NÚMERO FACTURA</th>
                  <th class="bag-info size-th no-wrap">FECHA PAGO</th>
                  <th class="bag-info size-th no-wrap">FECHA VENCIMIENTO</th>
                  <th class="bag-info size-th no-wrap">DÍAS MORA</th>
                  <th class="bag-info size-th no-wrap">VALOR</th>
                  <th class="bag-info size-th no-wrap">MOTIVO CARTERA</th>
                  <th class="bag-info size-th no-wrap text-center">GESTIÓN</th>
               </tr>
            </thead>
            <tbody>`;

         data.forEach((item, index) => {
            tabla += `
            <tr>
               <td class="size-14 vertical no-wrap">${index + 1}</td>
               <td class="size-14 vertical no-wrap">${item.CODIGO_SAP}</td>
               <td class="size-13 vertical no-wrap">${item.NOMBRE_CLIENTE}</td>
               <td class="size-13 vertical no-wrap">${item.RAZON_COMERCIAL}</td>
               <td class="size-14 vertical no-wrap">${item.TELEFONO}</td>
               <td class="size-13 vertical no-wrap">${item.ZONA_DESCRIPCION}</td>
               <td class="size-14 vertical no-wrap">${item.ULTIMA_GESTION}</td>
               <td class="size-14 vertical no-wrap">${item.CLASE_DOC}</td>
               <td class="size-14 vertical no-wrap">${item.NUM_FACTURA}</td>
               <td class="size-14 vertical no-wrap">${item.FECHA_PAGO}</td>
               <td class="size-14 vertical no-wrap">${item.FECHA_VENCIMIENTO}</td>
               <td class="size-14 vertical no-wrap">${item.DIAS_MORA}</td>
               <td class="size-14 vertical no-wrap">${formatNum(item.VALOR, "$")}</td>
               <td class="size-13 vertical no-wrap">${item.MOTIVO_CARTERA}</td>
               <td class="text-center">
                  <button class="btn btn-outline-primary btn-sm gestion" data-id="${item.ID}">
                     <i class="fa-solid fa-paper-plane fa-lg"></i>
                  </button>
               </td>
            </tr>`;
         });

         tabla += ` </tbody></table><hr>`;
         $('#contenedorTereasModal').html(tabla);
      } else {
         $('#contenedorTereasModal').html(`<p class="lead text-center">No hay datos disponibles</p>`);
      }
      $('#modalTareas').modal("show");
   } catch (error) {
      console.log(error);
   }
}
// OBTENER UN SOLO CODIGO SAP SI VIENE REPETIDO
function depurarDatosPorVencimiento(data) {
   const mapa = {};

   data.forEach(item => {
      if (Number(item.VALOR) <= 0) return;

      const codigo = item.CODIGO_SAP;
      const vencimientoActual = new Date(item.VENCIMIENTO);

      if (!mapa[codigo]) {
         mapa[codigo] = item;
      } else {
         const vencimientoGuardado = new Date(mapa[codigo].VENCIMIENTO);

         if (vencimientoActual < vencimientoGuardado) {
            mapa[codigo] = item;
         }
      }
   });

   return Object.values(mapa);
}
// OBTENER TAREAS QUE SE ASIGNARÁN A LAS GESTORAS
const getTareasGestores = async () => {
   const fechaVencimiento1 = $('#fechaVencimiento1').val();
   const fechaVencimiento2 = $('#fechaVencimiento2').val();
   const motivosCartera = $('#motivosCartera').val();
   const fechaGestion1 = $('#fechaGestion1').val();
   const fechaGestion2 = $('#fechaGestion2').val();
   const nombreTarea = $('#nombreTarea').val();
   let gestores = $('#txtGestores').val();
   const oficina = $('#SlcOficina').val();
   let zonas = $('#txtZonas').val();

   gestores = (gestores.length) ? gestores.map(item => `'${item}'`).join(', ') : "";
   zonas = (zonas.length) ? zonas.map(item => `'${item}'`).join(', ') : "";

   if (!nombreTarea || !gestores.length) {
      Swal.fire("Campos Requeridos", "El nombre de la tarea y el gestor(a) son requeridos", "error");
      return;
   }

   try {
      LoadImg2("Consultando Información...");
      const { ok, data } = await enviarPeticion({
         op: "G_TAREAS_GESTION",
         link: "../models/CumplimientoCartera.php",
         fechaVencimiento1,
         fechaVencimiento2,
         motivosCartera,
         fechaGestion1,
         fechaGestion2,
         nombreTarea,
         gestores,
         oficina,
         zonas
      });

      UnloadImg2();
      
      if (ok && data.length) {
         const datos = depurarDatosPorVencimiento(data);
         const result = await confirmAlert("Coincidencias", `Se encontraron ${datos.length} coincidencias para las condiciones seleccionadas... ¿Desea programar?`);
         if (!result.isConfirmed) return;
         
         const primeros45 = datos.slice().sort((a, b) => b.VALOR - a.VALOR).slice(0, 45);

         const respInsert = await enviarPeticion({
            op: "I_TAREAS_GESTION",
            link: "../models/CumplimientoCartera.php",
            nombreTarea,
            gestor: gestores.replaceAll("'", ""),
            datosTarea: JSON.stringify(primeros45)
         });

         if (respInsert.ok) {
            Swal.fire("Asignar Tareas", "Las tareas seleccionadas se guardaron correctamente", "success");
            const tareasProgramar = primeros45.map(item => {
               let fecha = new Date().toISOString().split('T')[0];

               const detalle = respInsert.arrayIds.find(x => x.codigoSap === item.CODIGO_SAP);

               return {
                  idUsuario: item.ID_USUARIO,
                  codigoSap: item.CODIGO_SAP,
                  fechaVisita: `${fecha} 00:00:00.000`,
                  objetivoVenta: "-",
                  objetivoCartera: "-",
                  tipoProgramacion: "P",
                  razonImprevisto: "C",
                  notas: "-",
                  objetivoJuridica: "-",
                  tipoRegistro: "R",
                  tipoGestion: "V",
                  idTareaProgramar: detalle ? detalle.idDetalle : null
               }
            });

            const respInsertProg = await enviarPeticion({
               op: "I_TAREAS_PROGRAMACION",
               link: "../models/CumplimientoCartera.php",
               datosTareaProgramacion: JSON.stringify(tareasProgramar)
            });
            console.log(respInsertProg);
         }
      } else {
         Swal.fire("Coincidencias", "No se encontraron coincidencias para las condiciones seleccionadas", "info");
      }

   } catch (error) {
      console.log(error);
      UnloadImg2();
   } finally {
      UnloadImg2();
   }
}
// FUNCIÓN PARA CONFIGURAR PERMISOS DE ACCESO DE ZONAS
async function PermisosZonas() {
   const rol = $("#Rol").val();
   let sw = 0;

   try {
      const data = await enviarPeticion({ op: "S_PERMISO_ZONA", link: "../models/PW-SAP.php", rol });
      if (data.length) sw = 1;

      return sw;
   } catch (error) {
      console.log(error);
   }
}
// CARGAR ZONAS DE VENTAS POR ROL
async function ZonasVentas(oficina) {
   const sw = await PermisosZonas();
   const idUsr = $("#TxtIdu").val();

   try {
      const data = await enviarPeticion({ op: "S_ZONAS_VENTA", link: "../models/Presupuesto.php", sw, idUsr, oficina });
      let zonas = ``;

      if (data.length) {
         data.forEach(item => zonas += `<option value="${item.zona}">${item.zona} - ${item.descripcion}</option>`);
      } else {
         zonas = `<option value="">NO TIENE ZONA ASIGNADA SOLICITAR AL ADMINISTRADOR</option>`;
      }
      $("#txtZonas").html(zonas);
   } catch (error) {
      console.log(error);
   }
}
// OBTENER TIME DEL SERVIDOR
async function CargarDate() {
   try {
      const { fecha } = await enviarPeticion({ op: "L_DATE", link: "../models/CumplimientoCartera.php" });
      if (fecha.length) {
         const datos = fecha.split("-");

         const max_m = parseInt(datos[0]);
         const max_a = parseInt(datos[1]);

         for (let i = max_a; i >= 2008; i--) {
            $("#ano").append(`<option value="${i}">${i}</option>`);
         }

         for (let j = 1; j <= 12; j++) {
            if (j == max_m) $("#meses").append(`<option value="${j}" selected>${ObtenerMes(j)}(Actual)</option>`);
            else $("#meses").append(`<option value="${j}">${ObtenerMes(j)}</option>`);
         }
      }
   } catch (error) {
      console.log(error);
   }
}
// OBTENER CARTERAS POR EDADES
const getCarteraEdades = async (organizacion, gestor, anio, mes) => {
   try {
      $('#contenedorTablaCarteraEdades').html(`<div class="lead text-center">Cargando cartera por edades...</div>`);
      const { data } = await enviarPeticion({
         op: "G_CARTERA_EDADES",
         link: "../models/CumplimientoCartera.php",
         organizacion,
         gestor,
         anio,
         mes
      });

      const {
         C_SIN_VENCER,
         C_1_30,
         C_31_60,
         C_61_90,
         C_91_120,
         C_120
      } = data[0];

      let tabla = `
      <h5 class="text-green text-center">CARTERA POR EDADES</h5>
      <table class="table table-bordered table-hover table-sm w-70 mx-auto" id="tablaEdadesCartera">
         <thead>
            <tr>
               <th class="bag-info size-th">CARTERA SIN VENCER</th>
               <th class="bag-info size-th">CARTERA 1 A 30</th>
               <th class="bag-info size-th">CARTERA 31 A 60</th>
               <th class="bag-info size-th">CARTERA 61 A 90</th>
               <th class="bag-info size-th">CARTERA 91 A 120</th>
               <th class="bag-info size-th">CARTERA 120</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td class="size-14 fw-semibold vertical">${formatNum(C_SIN_VENCER, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(C_1_30, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(C_31_60, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(C_61_90, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(C_91_120, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(C_120, "$")}</td>
            </tr>

         </tbody></table><hr>`;
      $('#contenedorTablaCarteraEdades').html(tabla);
   } catch (error) {
      console.log(error);
   }
}
// OBTENER OBJETIVOS DE CARTERA
const getObjetivosCartera = async (organizacion, gestor) => {
   try {
      $('#contenedorTablaObjetivos').html(`<div class="lead text-center">Cargando cartera vencida mayor 60 días...</div>`);
      const { data } = await enviarPeticion({
         op: "G_OBJETIVOS_CARTERA",
         link: "../models/CumplimientoCartera.php",
         organizacion,
         gestor
      });

      const {
         RECUPERACION,
         CUMPLIMIENTO,
         CARTERA_60_MES_ANTERIOR,
         CARTERA_60_MES_ACTUAL,
      } = data[0];

      const cumplimientoInt = +CUMPLIMIENTO;

      let tabla = `
      <h5 class="text-green text-center">OBJETIVO CARTERA VENCIDA</h5>
      <table class="table table-bordered table-hover table-sm w-70 mx-auto" id="tablaObjetivos">
         <thead>
            <tr>
               <th class="bag-info size-th">CARTERA MAYOR A 60 DÍAS MES ANTERIOR</th>
               <th class="bag-info size-th">CARTERA MAYOR A 60 DÍAS MES ACTUAL</th>
               <th class="bag-info size-th">RECUPERACIÓN</th>
               <th class="bag-info size-th">CUMPLIMIENTO</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td class="size-14 fw-semibold vertical">${formatNum(CARTERA_60_MES_ANTERIOR, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(CARTERA_60_MES_ACTUAL, "$")}</td>
               <td class="size-14 fw-semibold vertical">${formatNum(RECUPERACION, "$")}</td>
               <td class="size-14 fw-semibold vertical">${cumplimientoInt.toFixed(2)}</td>
            </tr>

         </tbody></table><hr>`;
      $('#contenedorTablaObjetivos').html(tabla);
   } catch (error) {
      console.log(error);
   }
}
// OBTENER OBJETIVOS CARTERAS POR EDADES DETALLE
const getObjetivosCarteraDetalle = async (gestor) => {
   try {
      $('#contenedorTablaObjetivosDetalle').html(`<div class="lead text-center">Cargando cartera vencida mayor 60 días...</div>`);
      const { data } = await enviarPeticion({
         op: "G_OBJETIVOS_CARTERA_DETALLE",
         link: "../models/CumplimientoCartera.php",
         gestor
      });      

      let tabla = `
      <h5 class="text-green text-center">OBJETIVO CARTERA VENCIDA DETALLE</h5>
      <table class="table table-bordered table-hover table-sm w-100 mx-auto" id="tablaObjetivosDetalle">
         <thead style="position: sticky; left: 0; top: 0;">
            <tr>
               <th class="bag-info size-th">N°</th>
               <th class="bag-info size-th">CÓDIGO SAP</th>
               <th class="bag-info size-th">NÚMERO DOC.</th>
               <th class="bag-info size-th">CLASE DOC.</th>
               <th class="bag-info size-th">FECHA CORTE</th>
               <th class="bag-info size-th">VALOR AL CORTE</th>
               <th class="bag-info size-th">DÍAS MORA AL CORTE</th>
               <th class="bag-info size-th">VALOR ACTUAL</th>
               <th class="bag-info size-th">DÍAS MORA ACTUAL</th>
               <th class="bag-info size-th">DIF. VALOR</th>
               <th class="bag-info size-th">ESTADO DOC.</th>
            </tr>
         </thead>
         <tbody>`;

      data.forEach((item, index) => {
         tabla += `
         <tr>
            <td class="size-14 fw-semibold vertical">${index + 1}</td>
            <td class="size-14 fw-semibold vertical">${item.CODIGO_SAP}</td>
            <td class="size-14 fw-semibold vertical">${item.NUMERO_DOCUMENTO}</td>
            <td class="size-13 fw-semibold vertical">${item.CLASE_DOCUMENTO}</td>
            <td class="size-14 fw-semibold vertical">${item.FECHA_SNAPSHOT}</td>
            <td class="size-14 fw-semibold vertical">${formatNum(item.VALOR_SNAPSHOT, "$")}</td>
            <td class="size-14 fw-semibold vertical">${item.DIAS_MORA_SNAPSHOT}</td>
            <td class="size-14 fw-semibold vertical">${formatNum(item.VALOR_ACTUAL, "$")}</td>
            <td class="size-14 fw-semibold vertical">${item.DIAS_MORA_ACTUAL}</td>
            <td class="size-14 fw-semibold vertical">${formatNum(item.DIFERENCIA_VALOR, "$")}</td>
            <td class="size-13 fw-semibold vertical">${item.ESTADO_DOCUMENTO}</td>
         </tr>`;
      });            

      tabla += `</tbody></table><hr>`;
      $('#contenedorTablaObjetivosDetalle').html(tabla);
   } catch (error) {
      console.log(error);
   }
}
// OBTENER RECAUDO ZONAS
const getRecaudoZonas = async (organizacion, gestor, zona, anio, mes) => {
   try {
      $('#contenedorTablaRecaudoZona').html(`<div class="lead text-center">Cargando recaudo por zonas...</div>`);
      const { data } = await enviarPeticion({
         op: "G_RECAUDO_ZONAS",
         link: "../models/CumplimientoCartera.php",
         organizacion,
         gestor,
         zona,
         anio,
         mes
      });

      if (data.length) {
         let tabla = `
         <h5 class="text-green text-center">RECAUDO POR ZONAS</h5>
         <table class="table table-bordered table-hover table-sm w-70 mx-auto" id="tablaRecaudoZona">
            <thead>
               <tr>
                  <th class="bag-info size-th">ZONA VENTAS</th>
                  <th class="bag-info size-th">PRESUPUESTO RECAUDO</th>
                  <th class="bag-info size-th">RECAUDO</th>
                  <th class="bag-info size-th">RECAUDO REAL</th>
               </tr>
            </thead>
            <tbody>`;

         data.forEach(item => {
            tabla += `
            <tr>
               <td class="size-13 vertical fw-semibold">${item.ZONA_DESCRIPCION}</td>
               <td class="size-14 vertical fw-semibold">${formatNum(item.P_RECAUDO, "$")}</td>
               <td class="size-14 vertical fw-semibold">${formatNum(item.C_RECAUDO, "$")}</td>
               <td class="size-14 vertical fw-semibold">${formatNum(item.C_RECAUDO_REAL_AJUSTADO, "$")}</td>
            </tr>`;
         });

         tabla += `</tbody></table><hr>`;
         $('#contenedorTablaRecaudoZona').html(tabla);
      }
   } catch (error) {
      console.log(error);
   }
}
// OBTENER PROYECCIÓN POR ZONAS Y POR GESTORES LLAMADO DE CONSULTAS
const getProyeccionCartera = async () => {
   const organizacion = $('#Organizacion').val();
   const idUsuario = $('#TxtIdu').val();
   const oficina = $('#oficina').val();
   const rol = $('#TxtRolId').val();
   const zona = oficina.substring(0, 2);
   try {
      LoadImg2("Cargando proyección... Espere un momento por favor");
      const { data } = await enviarPeticion({
         op: "G_PROYECCION_ZONAS_X",
         link: "../models/CumplimientoCartera.php",
         organizacion,
         idUsuario,
         zona,
         rol
      });

      pintarZonas(data);

      if (rol !== "14") {
         const { data: data2 } = await enviarPeticion({
            op: "G_PROYECCION_GESTOR_X",
            link: "../models/CumplimientoCartera.php",
            organizacion,
            zona
         });
   
         pintarGestores(data2);
      }
      
      sessionStorage.ValidarClickProyeccion = "S";
   } catch (error) {
      UnloadImg2();
      console.log(error);
   } finally {
      UnloadImg2();
   }
}
// OBTENER PROYECCIÓN POR ZONAS Y POR GESTORES LLAMADO DE CONSULTAS
const getProyeccionCarteraOficinas = async () => {
   const organizacion = $('#Organizacion').val();
   try {
      LoadImg2("Cargando proyección... Espere un momento por favor");
      const { data } = await enviarPeticion({
         op: "G_PROYECCION_OFICINAS",
         link: "../models/CumplimientoCartera.php",
         organizacion,
      });

      pintarOficinas(data);
      
      sessionStorage.ValidarClickProyeccionDos = "S";
   } catch (error) {
      UnloadImg2();
      console.log(error);
   } finally {
      UnloadImg2();
   }
}
// FUNCIONES AUXILIARES - FORMATEO DE NÚMEROS Y PORCENTAJES
function formatoMoneda(valor) {
   return new Intl.NumberFormat('es-CO').format(valor);
}

function formatoPorcentaje(valor) {
   return parseFloat(valor).toFixed(1) + "%";
}
// FUNCION PARA OBTENER CLASE DE COLOR SEGÚN EL VALOR Y RANGO DE PORCENTAJES
function obtenerClase(valor, max, min) {
   const v = Number(valor);
   const maxV = Number(max);
   const minV = Number(min);

   if (maxV === minV) {
      return "";
   }

   const rango = maxV - minV;
   const ratio = (v - minV) / rango; // 0 → mínimo, 1 → máximo

   if (ratio >= 0.9) {
      return "text-danger fw-bold";
   }

   if (ratio >= 0.7) {
      return "text-orange fw-bold";
   }

   if (ratio <= 0.2) {
      return "text-success fw-bold";
   }

   return "text-yellow fw-bold";
}
// FUNCION PARA PINTAR TABLA DE PROYECCIÓN POR OFICINAS
function pintarOficinas(data) {
   const tbody = document.querySelector("#tablaCarteraOficina tbody");
   tbody.innerHTML = "";

   const tFooter = document.querySelector("#tablaCarteraOficina tfoot");
   tFooter.innerHTML = "";

   const totalVencido = data.reduce((sum, item) => sum + Number(item.VENCIDO), 0);
   const totalS1 = data.reduce((sum, item) => sum + Number(item.S1), 0);
   const totalS2 = data.reduce((sum, item) => sum + Number(item.S2), 0);
   const totalS3 = data.reduce((sum, item) => sum + Number(item.S3), 0);
   const totalS4 = data.reduce((sum, item) => sum + Number(item.S4), 0);
   const totalS5 = data.reduce((sum, item) => sum + Number(item.S5), 0);
   const totalGeneral = data.reduce((sum, item) => sum + Number(item.TOTAL), 0);
   
   const porcVencido = (totalVencido * 100) / totalGeneral;
   const porcSemana1 = (totalS1 * 100) / totalGeneral;
   const porcSemana2 = (totalS2 * 100) / totalGeneral;
   const porcSemana3 = (totalS3 * 100) / totalGeneral;
   const porcSemana4 = (totalS4 * 100) / totalGeneral;
   const porcSemana5 = (totalS5 * 100) / totalGeneral;

   const porcentajesTotales = [porcVencido, porcSemana1, porcSemana2, porcSemana3, porcSemana4, porcSemana5];
   const maxPctTotal = Math.max(...porcentajesTotales);
   const minPctTotal = Math.min(...porcentajesTotales);

   data.forEach(zona => {
      const porcentajes = [
         zona.PCT_VENCIDO,
         zona.PCT_S1,
         zona.PCT_S2,
         zona.PCT_S3,
         zona.PCT_S4,
         zona.PCT_S5
      ];

      const maxPct = Math.max(...porcentajes);
      const minPct = Math.min(...porcentajes);

      const fila = document.createElement("tr");
      fila.style.cursor = "pointer";

      fila.innerHTML = `
      <td class="size-14" colspan="2">${zona.OFICINA}</td>

      <td> 
         $${formatoMoneda(zona.VENCIDO)}<br>
         <small class="${obtenerClase(zona.PCT_VENCIDO, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_VENCIDO)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S1)}<br>
         <small class="${obtenerClase(zona.PCT_S1, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S1)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S2)}<br>
         <small class="${obtenerClase(zona.PCT_S2, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S2)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S3)}<br>
         <small class="${obtenerClase(zona.PCT_S3, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S3)}</small>
      </td>

      <td> 
         $${formatoMoneda(zona.S4)}<br>
         <small class="${obtenerClase(zona.PCT_S4, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S4)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S5)}<br>
         <small class="${obtenerClase(zona.PCT_S5, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S5)}</small>
      </td>

      <td class="text-primary">$${formatoMoneda(zona.TOTAL)}</td>`;

      tbody.appendChild(fila);

      const filaDetalle = document.createElement("tr");
      filaDetalle.classList.add("collapse-row");

      filaDetalle.innerHTML = `
      <td colspan="9">
         <div id="detalle_${zona.OFICINA}" style="display: none;"></div>
      </td>`;

      tbody.appendChild(filaDetalle);

      // fila.addEventListener("click", () => cargarClientes(zona.ZONA_VENTAS));

      $('#seccionProyeccionZonasDos').removeClass("d-none");
   });

   const filaTotales = document.createElement("tr");
   filaTotales.innerHTML = `
   <th colspan="2" class="text-green fw-500">TOTAL GENERAL</th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalVencido)}<br>
      <small class="${obtenerClase(porcVencido, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcVencido)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS1)}<br>
      <small class="${obtenerClase(porcSemana1, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana1)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS2)}<br>
      <small class="${obtenerClase(porcSemana2, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana2)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS3)}<br>
      <small class="${obtenerClase(porcSemana3, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana3)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS4)}<br>
      <small class="${obtenerClase(porcSemana4, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana4)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS5)}<br>
      <small class="${obtenerClase(porcSemana5, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana5)}
      </small>
   </th>

   <th class="size-15 text-green fw-500 vertical-top">
      $${formatoMoneda(totalGeneral)}<br>
   </th>`;

   tFooter.appendChild(filaTotales);
}
// FUNCION PARA PINTAR TABLA DE PROYECCIÓN POR ZONAS
function pintarZonas(data) {
   const tbody = document.querySelector("#tablaCartera tbody");
   tbody.innerHTML = "";

   const tFooter = document.querySelector("#tablaCartera tfoot");
   tFooter.innerHTML = "";

   const totalVencido = data.reduce((sum, item) => sum + Number(item.VENCIDO), 0);
   const totalS1 = data.reduce((sum, item) => sum + Number(item.S1), 0);
   const totalS2 = data.reduce((sum, item) => sum + Number(item.S2), 0);
   const totalS3 = data.reduce((sum, item) => sum + Number(item.S3), 0);
   const totalS4 = data.reduce((sum, item) => sum + Number(item.S4), 0);
   const totalS5 = data.reduce((sum, item) => sum + Number(item.S5), 0);
   const totalGeneral = data.reduce((sum, item) => sum + Number(item.TOTAL), 0);
   
   const porcVencido = (totalVencido * 100) / totalGeneral;
   const porcSemana1 = (totalS1 * 100) / totalGeneral;
   const porcSemana2 = (totalS2 * 100) / totalGeneral;
   const porcSemana3 = (totalS3 * 100) / totalGeneral;
   const porcSemana4 = (totalS4 * 100) / totalGeneral;
   const porcSemana5 = (totalS5 * 100) / totalGeneral;

   const porcentajesTotales = [porcVencido, porcSemana1, porcSemana2, porcSemana3, porcSemana4, porcSemana5];
   const maxPctTotal = Math.max(...porcentajesTotales);
   const minPctTotal = Math.min(...porcentajesTotales);

   data.forEach(zona => {
      const porcentajes = [
         zona.PCT_VENCIDO,
         zona.PCT_S1,
         zona.PCT_S2,
         zona.PCT_S3,
         zona.PCT_S4,
         zona.PCT_S5
      ];

      const maxPct = Math.max(...porcentajes);
      const minPct = Math.min(...porcentajes);

      const fila = document.createElement("tr");
      fila.style.cursor = "pointer";

      fila.innerHTML = `
      <td>${zona.ZONA_VENTAS}</td>
      <td class="size-14">${zona.ZONA_DESCRIPCION}</td>

      <td> 
         $${formatoMoneda(zona.VENCIDO)}<br>
         <small class="${obtenerClase(zona.PCT_VENCIDO, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_VENCIDO)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S1)}<br>
         <small class="${obtenerClase(zona.PCT_S1, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S1)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S2)}<br>
         <small class="${obtenerClase(zona.PCT_S2, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S2)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S3)}<br>
         <small class="${obtenerClase(zona.PCT_S3, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S3)}</small>
      </td>

      <td> 
         $${formatoMoneda(zona.S4)}<br>
         <small class="${obtenerClase(zona.PCT_S4, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S4)}</small>
      </td>

      <td>
         $${formatoMoneda(zona.S5)}<br>
         <small class="${obtenerClase(zona.PCT_S5, maxPct, minPct)}">
         ${formatoPorcentaje(zona.PCT_S5)}</small>
      </td>

      <td class="text-primary">$${formatoMoneda(zona.TOTAL)}</td>`;

      tbody.appendChild(fila);

      const filaDetalle = document.createElement("tr");
      filaDetalle.classList.add("collapse-row");

      filaDetalle.innerHTML = `
      <td colspan="9">
         <div id="detalle_${zona.ZONA_VENTAS}" style="display: none;"></div>
      </td>`;

      tbody.appendChild(filaDetalle);

      fila.addEventListener("dblclick", () => cargarClientes(zona.ZONA_VENTAS));

      $('#seccionProyeccionZonas').removeClass("d-none");
   });

   const filaTotales = document.createElement("tr");
   filaTotales.innerHTML = `
   <th colspan="2" class="text-green fw-500">TOTAL GENERAL</th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalVencido)}<br>
      <small class="${obtenerClase(porcVencido, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcVencido)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS1)}<br>
      <small class="${obtenerClase(porcSemana1, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana1)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS2)}<br>
      <small class="${obtenerClase(porcSemana2, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana2)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS3)}<br>
      <small class="${obtenerClase(porcSemana3, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana3)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS4)}<br>
      <small class="${obtenerClase(porcSemana4, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana4)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS5)}<br>
      <small class="${obtenerClase(porcSemana5, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana5)}
      </small>
   </th>

   <th class="size-15 text-green fw-500 vertical-top">
      $${formatoMoneda(totalGeneral)}<br>
   </th>`;

   tFooter.appendChild(filaTotales);
}
// FUNCION PARA PINTAR TABLA DE PROYECCIÓN POR GESTORES
function pintarGestores(data) {
   const tbody = document.querySelector("#tablaCartera2 tbody");
   tbody.innerHTML = "";

   const tFooter = document.querySelector("#tablaCartera2 tfoot");
   tFooter.innerHTML = "";

   const totalVencido = data.reduce((sum, item) => sum + Number(item.VENCIDO), 0);
   const totalS1 = data.reduce((sum, item) => sum + Number(item.S1), 0);
   const totalS2 = data.reduce((sum, item) => sum + Number(item.S2), 0);
   const totalS3 = data.reduce((sum, item) => sum + Number(item.S3), 0);
   const totalS4 = data.reduce((sum, item) => sum + Number(item.S4), 0);
   const totalS5 = data.reduce((sum, item) => sum + Number(item.S5), 0);
   const totalGeneral = data.reduce((sum, item) => sum + Number(item.TOTAL), 0);

   const porcVencido = (totalVencido * 100) / totalGeneral;
   const porcSemana1 = (totalS1 * 100) / totalGeneral;
   const porcSemana2 = (totalS2 * 100) / totalGeneral;
   const porcSemana3 = (totalS3 * 100) / totalGeneral;
   const porcSemana4 = (totalS4 * 100) / totalGeneral;
   const porcSemana5 = (totalS5 * 100) / totalGeneral;

   const porcentajesTotales = [porcVencido, porcSemana1, porcSemana2, porcSemana3, porcSemana4, porcSemana5];
   const maxPctTotal = Math.max(...porcentajesTotales);
   const minPctTotal = Math.min(...porcentajesTotales);

   data.forEach(gestor => {
      const porcentajes = [
         gestor.PCT_VENCIDO,
         gestor.PCT_S1,
         gestor.PCT_S2,
         gestor.PCT_S3,
         gestor.PCT_S4,
         gestor.PCT_S5
      ];

      const maxPct = Math.max(...porcentajes);
      const minPct = Math.min(...porcentajes);

      const fila = document.createElement("tr");
      fila.style.cursor = "pointer";

      fila.innerHTML = `
      <td>${gestor.CODIGO_GESTOR}</td>
      <td class="size-14">${gestor.NOMBRE_GESTOR}</td>

      <td> 
         $${formatoMoneda(gestor.VENCIDO)}<br>
         <small class="${obtenerClase(gestor.PCT_VENCIDO, maxPct, minPct)}">
         ${formatoPorcentaje(gestor.PCT_VENCIDO)}</small>
      </td>

      <td>
         $${formatoMoneda(gestor.S1)}<br>
         <small class="${obtenerClase(gestor.PCT_S1, maxPct, minPct)}">
         ${formatoPorcentaje(gestor.PCT_S1)}</small>
      </td>

      <td>
         $${formatoMoneda(gestor.S2)}<br>
         <small class="${obtenerClase(gestor.PCT_S2, maxPct, minPct)}">
         ${formatoPorcentaje(gestor.PCT_S2)}</small>
      </td>

      <td>
         $${formatoMoneda(gestor.S3)}<br>
         <small class="${obtenerClase(gestor.PCT_S3, maxPct, minPct)}">
         ${formatoPorcentaje(gestor.PCT_S3)}</small>
      </td>

      <td> 
         $${formatoMoneda(gestor.S4)}<br>
         <small class="${obtenerClase(gestor.PCT_S4, maxPct, minPct)}">
         ${formatoPorcentaje(gestor.PCT_S4)}</small>
      </td>

      <td>
         $${formatoMoneda(gestor.S5)}<br>
         <small class="${obtenerClase(gestor.PCT_S5, maxPct, minPct)}">
         ${formatoPorcentaje(gestor.PCT_S5)}</small>
      </td>

      <td class="text-primary">$${formatoMoneda(gestor.TOTAL)}</td>`;

      tbody.appendChild(fila);

      const filaDetalle = document.createElement("tr");
      filaDetalle.classList.add("collapse-row");

      filaDetalle.innerHTML = `
      <td colspan="9">
         <div id="detalle_${gestor.CODIGO_GESTOR}" style="display: none;"></div>
      </td>`;

      tbody.appendChild(filaDetalle);

      fila.addEventListener("dblclick", () => cargarClientesGestores(gestor.CODIGO_GESTOR));

      $('#seccionProyeccionGestores').removeClass("d-none");
   });

   const filaTotales = document.createElement("tr");
   filaTotales.innerHTML = `
   <th colspan="2" class="text-green fw-500">TOTAL GENERAL</th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalVencido)}<br>
      <small class="${obtenerClase(porcVencido, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcVencido)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS1)}<br>
      <small class="${obtenerClase(porcSemana1, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana1)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS2)}<br>
      <small class="${obtenerClase(porcSemana2, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana2)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS3)}<br>
      <small class="${obtenerClase(porcSemana3, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana3)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS4)}<br>
      <small class="${obtenerClase(porcSemana4, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana4)}
      </small>
   </th>

   <th class="size-15 text-green fw-500">
      $${formatoMoneda(totalS5)}<br>
      <small class="${obtenerClase(porcSemana5, maxPctTotal, minPctTotal)}">
         ${formatoPorcentaje(porcSemana5)}
      </small>
   </th>

   <th class="size-15 text-green fw-500 vertical-top">
      $${formatoMoneda(totalGeneral)}<br>
   </th>`;

   tbody.appendChild(filaTotales);
}
// FUNCION PARA CARGAR DETALLE DE CLIENTES DE ACUERDO A LA ZONA
async function cargarClientes(zona) {
   const organizacion = $('#Organizacion').val();
   const contenedor = document.getElementById("detalle_" + zona);

   if (contenedor.dataset.cargado) {
      contenedor.style.display = contenedor.style.display === "none" ? "block" : "none";
      return;
   }

   try {
      LoadImg2("Cargando detalle de clientes para la zona " + zona);

      const { data } = await enviarPeticion({
         op: "G_CLIENTES_ZONAS",
         link: "../models/CumplimientoCartera.php",
         organizacion,
         zona
      });

      let idTabla = "tabla_" + zona;

      let html = `
      <table class="table table-hover table-sm table-bordered mt-2 tablaClientes" id="${idTabla}">
         <thead class="table-light">
            <tr>
               <th class="text-green size-14">CÓDIGO</th>
               <th class="text-green size-14">NOMBRE CLIENTE</th>
               <th class="text-green size-14">VENCIDO</th>
               <th class="text-green size-14">SEMANA 1</th>
               <th class="text-green size-14">SEMANA 2</th>
               <th class="text-green size-14">SEMANA 3</th>
               <th class="text-green size-14">SEMANA 4</th>
               <th class="text-green size-14">SEMANA 5</th>
               <th class="text-green size-14">TOTAL</th>
            </tr>
         </thead>
         <tbody>`;

      data.forEach(cli => {
         html += `
         <tr>
            <td class="size-14">${cli.CLIENTE}</td>
            <td class="size-13">${cli.NOMBRE_CLIENTE}</td>
            <td data-order="${cli.VENCIDO}" class="size-14">$${formatoMoneda(cli.VENCIDO)}</td>
            <td data-order="${cli.S1}" class="size-14">$${formatoMoneda(cli.S1)}</td>
            <td data-order="${cli.S2}" class="size-14">$${formatoMoneda(cli.S2)}</td>
            <td data-order="${cli.S3}" class="size-14">$${formatoMoneda(cli.S3)}</td>
            <td data-order="${cli.S4}" class="size-14">$${formatoMoneda(cli.S4)}</td>
            <td data-order="${cli.S5}" class="size-14">$${formatoMoneda(cli.S5)}</td>
            <td class="size-14">$${formatoMoneda(cli.TOTAL)}</td>
         </tr>`;
      });

      html += "</tbody></table>";

      contenedor.innerHTML = html;
      contenedor.style.display = "block";
      contenedor.dataset.cargado = true;

      if (!$.fn.DataTable.isDataTable('#' + idTabla)) {
         $('#' + idTabla).DataTable({
            paging: false,
            searching: false,
            ordering: true,
            info: false,
            responsive: false,
            language: {
               zeroRecords: "No se encontraron registros",
               infoEmpty: "No hay registros disponibles"
            }
         });
      }

   } catch (error) {
      console.error(error);
   } finally {
      UnloadImg2();
   }
}
// FUNCION PARA CARGAR DETALLE DE CLIENTES DE ACUERDO A LA ZONA
async function cargarClientesGestores(gestor) {
   const organizacion = $('#Organizacion').val();
   const oficina = $('#oficina').val();
   const zona = oficina.substring(0, 2);
   const contenedor = document.getElementById("detalle_" + gestor);

   if (contenedor.dataset.cargado) {
      contenedor.style.display = contenedor.style.display === "none" ? "block" : "none";
      return;
   }

   try {
      LoadImg2("Cargando detalle de clientes de " + gestor);
   
      const { data } = await enviarPeticion({
         op: "G_CLIENTES_GESTOR",
         link: "../models/CumplimientoCartera.php",
         organizacion,
         gestor,
         zona
      });

      let idTabla = "tabla_" + gestor;
   
      let html = `
      <table class="table table-hover table-sm table-bordered mt-2" id="${idTabla}">
         <thead class="table-light">
            <tr>
               <th class="text-green size-14">CÓDIGO</th>
               <th class="text-green size-14">NOMBRE CLIENTE</th>
               <th class="text-green size-14">VENCIDO</th>
               <th class="text-green size-14">SEMANA 1</th>
               <th class="text-green size-14">SEMANA 2</th>
               <th class="text-green size-14">SEMANA 3</th>
               <th class="text-green size-14">SEMANA 4</th>
               <th class="text-green size-14">SEMANA 5</th>
               <th class="text-green size-14">TOTAL</th>
            </tr>
         </thead>
         <tbody>`;
   
      data.forEach(cli => {
         html += `
         <tr>
            <td class="size-14">${cli.CLIENTE}</td>
            <td class="size-13">${cli.NOMBRE_CLIENTE}</td>
            <td data-order="${cli.VENCIDO}" class="size-14">$${formatoMoneda(cli.VENCIDO)}</td>
            <td data-order="${cli.S1}" class="size-14">$${formatoMoneda(cli.S1)}</td>
            <td data-order="${cli.S2}" class="size-14">$${formatoMoneda(cli.S2)}</td>
            <td data-order="${cli.S3}" class="size-14">$${formatoMoneda(cli.S3)}</td>
            <td data-order="${cli.S4}" class="size-14">$${formatoMoneda(cli.S4)}</td>
            <td data-order="${cli.S5}" class="size-14">$${formatoMoneda(cli.S5)}</td>
            <td class="size-14">$${formatoMoneda(cli.TOTAL)}</td>
         </tr>`;
      });
   
      html += "</tbody></table>";
   
      contenedor.innerHTML = html;
      contenedor.style.display = "block";
      contenedor.dataset.cargado = true;
      
      if (!$.fn.DataTable.isDataTable('#' + idTabla)) {
         $('#' + idTabla).DataTable({
            paging: false,
            searching: false,
            ordering: true,
            info: false,
            responsive: false,
            language: {
               zeroRecords: "No se encontraron registros",
               infoEmpty: "No hay registros disponibles"
            }
         });
      }
      
   } catch (error) {
      console.log(error);
   } finally {
      UnloadImg2();
   }
}
// RENDERIZAR GESTIÓN Y RECIBOS APLICADOS
async function generarTablaGestion(anio, mes, usuario, idUsuario) {
   const fechasMes = [];
   const totalDias = new Date(anio, mes, 0).getDate();
   const mesStr = mes.toString().padStart(2, "0");

   for (let d = 1; d <= totalDias; d++) {
      fechasMes.push(`${anio}-${mesStr}-${d.toString().padStart(2, "0")}`);
   }

   try {
      const { data, data2 } = await enviarPeticion({
         op: "G_GESTION_RECIBOS",
         link: "../models/CumplimientoCartera.php",
         idUsuario,
         usuario,
         anio,
         mes
      });

      const resultado = {};

      const crearFila = () => {
         const fila = {};
         fechasMes.forEach(f => fila[f] = 0);
         fila.total = 0;
         return fila;
      };

      [...data, ...data2].forEach(({ USUARIO, NOMBRES }) => {
         if (!resultado[USUARIO]) {
            resultado[USUARIO] = {
               nombres: NOMBRES,
               GESTIONES: crearFila(),
               RECIBOS: crearFila()
            };
         }
      });

      data.forEach(({ USUARIO, FECHA, CANTIDAD }) => {
         resultado[USUARIO].RECIBOS[FECHA] += +CANTIDAD;
      });

      data2.forEach(({ USUARIO, FECHA, CANTIDAD }) => {
         resultado[USUARIO].GESTIONES[FECHA] += +CANTIDAD;
      });

      Object.values(resultado).forEach(u => {
         ["GESTIONES", "RECIBOS"].forEach(tipo => {
            u[tipo].total = fechasMes.reduce(
               (s, f) => s + u[tipo][f], 0
            );
         });
      });

      const totalesPorFecha = {};
      fechasMes.forEach(f => totalesPorFecha[f] = 0);
      let totalGeneral = 0;

      Object.values(resultado).forEach(u => {
         ["GESTIONES", "RECIBOS"].forEach(tipo => {
            fechasMes.forEach(f => totalesPorFecha[f] += u[tipo][f]);
            totalGeneral += u[tipo].total;
         });
      });

      const table = document.getElementById("tablaGestion");

      let html = `<thead><tr>
      <th class="bag-info size-th no-wrap">NOMBRE</th>
      <th class="bag-info size-th no-wrap text-center">TIPO</th>`;

      fechasMes.forEach(f => html += `<th class="bag-info size-th no-wrap">${f}</th>`);
      html += `<th class="bag-info size-th no-wrap">TOTAL</th></tr></thead><tbody>`;

      Object.values(resultado).forEach(u => {
         ["GESTIONES", "RECIBOS"].forEach(tipo => {
            html += `<tr>
          <td class="size-13 no-wrap fw-semibold">${u.nombres}</td>
          <td class="size-13 no-wrap fw-semibold">${tipo}</td>`;

            fechasMes.forEach(f => html += `<td class=" size-14 text-center fw-semibold">${u[tipo][f]}</td>`);
            html += `<td class="size-14 text-center fw-semibold"><b>${u[tipo].total}</b></td></tr>`;
         });
      });

      html += `<tr class="bg-light font-weight-bold">
      <td colspan="2" class="size-14 text-center text-green fw-semibold">TOTAL GENERAL</td>`;

      fechasMes.forEach(f => html += `<td class="size-14 text-center text-green fw-semibold">${totalesPorFecha[f]}</td>`);
      html += `<td class="size-14 text-center"><b>${totalGeneral}</b></td></tr>`;

      html += "</tbody>";
      table.innerHTML = html;

      document.querySelector("#contenedorTablaGestion").classList.remove("d-none");
   } catch (error) {
      console.log(error);
   }
}
// FUNCIÓN PRINCIPAL PARA OBTENER LOS DATOS DE CARTERA
async function ConsultarPresupuesto() {
   let oficinaSubs = $("#SlcOficina2").val().substring(0, 2);
   let oficinaSubs2 = $("#SlcOficina2").val().substring(0, 1);
   let oficina = $("#SlcOficina2").val();
   let gestor = $('#txtGestores2').val();
   let Filtro = $("#FiltroFechas").val();
   let fhIni = $("#fhIni").val();
   let fhFin = $("#fhFin").val();
   let mes = $("#meses").val();
   let anio = $("#ano").val();
   const { ID: idUsuario, LOGIN: usuario } = JSON.parse(sessionStorage.DatosUsuario);

   const organizacion = (oficinaSubs2 === "2") ? "2000" : "1000";

   try {
      LoadImg2('Consultando Información...');

      const { data } = await enviarPeticion({
         op: "S_CUMPLIMIENTO_CARTERA",
         link: "../models/CumplimientoCartera.php",
         oficinaSubs,
         oficina,
         gestor, Filtro,
         fhIni, fhFin,
         mes, anio
      });

      UnloadImg2();

      if (data.length) {
         let total_presupuesto_cartera = 0;
         let total_recaudo = 0;
         let DiasLaborales = 0;
         let DiasLaboralesTranscurridos = 0;
         let TotalCupos = 0;
         let TotalCupoCompometido = 0;
         let TotalCartera_10_dias = 0;
         let TotalRecaudoReal = 0;

         $('#seccionFiltro').removeClass("d-none");

         let tabla = `
         <table class="table table-bordered table-hover table-sm w-100" id="tablaCartera">
            <thead style="position: sticky; left: 0; top: 0;">
               <tr>
                  <th class="bag-info size-th no-wrap">CÓDIGO SAP</th>
                  <th class="bag-info size-th no-wrap">NOMBRE CLIENTE</th>
                  <th class="bag-info size-th no-wrap">RAZÓN COMERCIAL</th>
                  <th class="bag-info size-th no-wrap">ZONA</th>
                  <th class="bag-info size-th no-wrap">ÚLTIMA GESTIÓN</th>
                  <th class="bag-info size-th no-wrap">MOTIVO CARTERA</th>
                  <th class="bag-info size-th no-wrap">PRESUPUESTO CARTERA</th>
                  <th class="bag-info size-th no-wrap">RECAUDO</th>
                  <th class="bag-info size-th no-wrap">RECAUDO REAL</th>
                  <th class="bag-info size-th no-wrap">DOC. MAS VENCIDO</th>
                  <th class="bag-info size-th no-wrap">FECHA VENCTO</th>
                  <th class="bag-info size-th no-wrap">DÍAS MORA</th>
                  <th class="bag-info size-th no-wrap">VALOR MORA</th>
                  <th class="bag-info size-th no-wrap">GESTIÓN</th>
               </tr>
            </thead>
            <tbody>`;

         data.forEach(item => {
            TotalCupoCompometido += parseFloat(item.cupoComprometido);
            TotalCartera_10_dias += parseFloat(item.cartera10Dias);
            TotalCupos += parseFloat(item.cupoCredito);

            TotalRecaudoReal += (parseFloat(item.presupuestoCartera) - parseFloat(item.recaudoReal));

            total_presupuesto_cartera += parseFloat(item.presupuestoCartera);
            DiasLaboralesTranscurridos = item.DiasLaboralesTranscurridos;
            total_recaudo += parseFloat(item.recaudo);
            DiasLaborales = item.DiasLaborales;

            const diasMora = (item.diasMora) ? item.diasMora : 0;
            const valorMora = (item.valorMora) ? item.valorMora : 0;
            const danger = (+diasMora > 0) ? 'text-danger' : "";

            tabla += `
            <tr>
               <td class="size-14 no-wrap fw-semibold">${item.codigoSap}</td>
               <td class="size-13 no-wrap fw-semibold" title="${item.nombres}">${cortarTexto(item.nombres, 45)}</td>
               <td class="size-13 no-wrap fw-semibold" title="${item.razonComercial}">${cortarTexto(item.razonComercial, 45)}</td>
               <td class="size-13 no-wrap fw-semibold">${item.zonaDescripcion}</td>
               <td class="size-14 no-wrap fw-semibold">${(item.ultimaGestion) ? formatDate(item.ultimaGestion).split(',')[0] : 0}</td>
               <td class="size-13 no-wrap fw-semibold">${item.motivoCartera}</td>
               <td data-order="${item.presupuestoCartera}" class="size-14 no-wrap fw-semibold">${formatNum(item.presupuestoCartera, "$")}</td>
               <td data-order="${item.recaudo}" class="size-14 no-wrap fw-semibold">${formatNum(item.recaudo, "$")}</td>
               <td data-order="${item.recaudoReal}" class="size-14 no-wrap fw-semibold">${formatNum(item.recaudoReal, "$")}</td>
               <td class="size-14 no-wrap fw-semibold">${(item.documentoMasVencido) ? item.documentoMasVencido : 0}</td>
               <td class="size-14 no-wrap fw-semibold">${(item.fechaVencimiento) ? item.fechaVencimiento : 0}</td>
               <td data-order="${diasMora}" class="size-14 no-wrap fw-semibold ${danger}">${diasMora}</td>
               <td data-order="${valorMora}" class="size-14 no-wrap fw-semibold">${formatNum(valorMora, "$")}</td>
               <td class="text-center">
                  <button class="btn btn-outline-primary btn-sm gestion-2" data-item='${JSON.stringify(item)}'>
                     <i class="fa-solid fa-paper-plane fa-lg"></i>
                  </button>
               </td>
            </tr>`;
         });

         tabla += `</tbody></table>`;

         $("#p_cump_cartera").html(formatNum(total_recaudo, '$'));
         $("#p_pres_cartera").html(formatNum(total_presupuesto_cartera, '$'));
         $("#p_pcj_cartera").html((Math.round(((total_recaudo / total_presupuesto_cartera) * 100) * 100) / 100) + '%');

         $("#p_dias_laborales").html(DiasLaborales);
         $("#p_dias_transcurridos").html(DiasLaboralesTranscurridos);
         $("#p_dias_restantes").html(parseFloat(DiasLaborales) - parseFloat(DiasLaboralesTranscurridos));

         $("#p_cupo_otorgados").html(formatNum(TotalCupos, '$'));
         $("#p_cupos_usados").html(formatNum(TotalCupoCompometido, '$'));
         $("#p_pcj_disponible").html((100 - Math.round(((TotalCupoCompometido / TotalCupos) * 100) * 100) / 100) + '%');

         $("#ven_cupo_comprometido").html(formatNum(TotalCupoCompometido, '$'));
         $("#ven_10_dias").html(formatNum(TotalCartera_10_dias, '$'));
         $("#ven_cartera_vencida").html((Math.round(((TotalCartera_10_dias / TotalCupoCompometido) * 100) * 100) / 100) + '%');

         $("#meta_pres_cartera").html(formatNum(total_presupuesto_cartera, '$'));
         $("#meta_recaudo_cartera").html(formatNum(TotalRecaudoReal, '$'));
         $("#meta_cumple_cartera").html((Math.round(((TotalRecaudoReal / total_presupuesto_cartera) * 100) * 100) / 100) + '%');

         $("#FilaTotales").show();
         $('#result').html(tabla);
         await getTareasGestor(gestor);
         await getObjetivosCarteraDetalle(gestor);
         await getObjetivosCartera(organizacion, gestor);
         await getCarteraEdades(organizacion, gestor, anio, mes);
         await getRecaudoZonas(organizacion, gestor, oficinaSubs, anio, mes);
         await generarTablaGestion(anio, mes, usuario, idUsuario);

         $('#tablaCartera').DataTable({
            paging: false,
            searching: false,
            ordering: true,
            info: false,
            responsive: false,
            language: {
               zeroRecords: "No se encontraron registros",
               infoEmpty: "No hay registros disponibles"
            }
         });

      } else {
         console.log("No hay datos disponibles");
         $("#FilaTotales").hide();
      }

   } catch (error) {
      console.log(error);
      UnloadImg2();
   }
}
// OBTENER DATOS DEL GESTOR EN GESTIÓN
const getUsuarioGestor = async (codigo) => {
   const { data } = await enviarPeticion({ op: "G_USUARIO", link: "../models/CumplimientoCartera.php", codigo });
   sessionStorage.DatosUsuario = JSON.stringify(data[0]);
}
// COMUNICACIÓN CON EL MÓDULO DE GESTIÓN DE VISITAS - PROGRAMACIÓN
function abrirGestionDesdeNuevoModulo(idProgramacion) {
   const origen = 'moduloCartera';
   const url = `ProgramacionCliente.php` + `?id=${idProgramacion}` + `&origen=${origen}`;

   const iframe = document.getElementById('iframeGestion');
   iframe.src = url;

   $('#modalGestionIframe').modal('show');
}


// EJECUCIÓN DE FUNCIONALIDADES AL CARGAR EL DOM
$(function () {
   const rol = parseInt($('#Rol').val());

   if (![1, 17, 73].includes(rol)) {
      $('#tabCreacion').hide();
      $('#tabSeguimiento').click();
   }

   if (rol === 4) {
      $('#tabSeguimiento').hide();
      $('#tabProyeccion').hide();
      $('#tabProyeccionDos').click();
   }

   if (rol === 14) {
      $('#tabSeguimiento').hide();
      $('#tabProyeccion').click();
   }

   if ([1, 3, 14, 4, 17, 44, 48, 72, 73].includes(rol)) {
      $('#liProyeccion').removeClass("d-none");
   }

   if ([1, 4, 73].includes(rol)) {
      $('#liProyeccionDos').removeClass("d-none");
   }

   sessionStorage.ValidarClickProyeccion = "N";
   sessionStorage.ValidarClickProyeccionDos = "N";

   $("#fhIni, #fhFin").val(FechaActual2());
   $("#fhIni, #fhFin").datepicker({
      changeMonth: true,
      changeYear: true,
      monthNames: mesesArray,
      monthNamesShort: mesesArrayShort,
      dateFormat: 'yy-mm-dd',
      width: 100,
      heigth: 100
   });

   if ($("#FiltroFechas").val() == 'N') $("#fhIni, #fhFin").attr('disabled', true);
   else $("#fhIni, #fhFin").attr('disabled', false);

   $("#FiltroFechas").change(function () {
      if ($("#FiltroFechas").val() == 'N') $("#fhIni, #fhFin").attr('disabled', true);
      else $("#fhIni, #fhFin").attr('disabled', false);
   });

   $("#SlcOficina2, #SlcOficina").html(OficinasVentas('S'));

   $("#SlcOficina").change(function () {
      ZonasVentas($(this).val());
   });

   $("#SlcOficina2").change(function () {
      ZonasVentas($(this).val());
   });

   ZonasVentas($("#Organizacion").val());
   CargarDate();
   obtenerEncargados();
   obtenerMotivosCartera();

   $('#txtGestores').select2({
      placeholder: "Seleccionar opciones"
   });

   $('#txtZonas').select2({
      placeholder: "Seleccionar opciones"
   });

   $('#dvCreacion > div > div:nth-child(3) > div.col-md-9 > span > span.selection > span > ul > li > input').css({
      "font-size": "13px"
   });

   $('#dvCreacion > div > div:nth-child(7) > div.col-md-9 > span > span.selection > span > ul > li > input').css({
      "font-size": "13px"
   });

   const fechaActual = new Date().toISOString().split('T')[0];
   $('#fechaVencimiento1, #fechaVencimiento2, #fechaGestion1, #fechaGestion2').val(fechaActual);

   $('#tabProyeccion').click(async function () {
      if (sessionStorage.ValidarClickProyeccion === "S") return;

      const result = await confirmAlert("", "Está por consultar la proyección de cierre de cartera por detalle de cliente, por gestor y por zona de ventas... El reporte puede tardar varios minutos en cargar debido al volumen de datos. ¿Desea continuar?");

      if (!result.isConfirmed) {
         $('#tabCreacion').click();
         return;
      }

      await getProyeccionCartera();
   });

   $('#tabProyeccionDos').click(async function () {
      if (sessionStorage.ValidarClickProyeccionDos === "S") return;

      const result = await confirmAlert("", "Está por consultar la proyección de cierre de cartera por oficinas... El reporte puede tardar varios minutos en cargar debido al volumen de datos. ¿Desea continuar?");

      if (!result.isConfirmed) {
         $('#tabCreacion').click();
         return;
      }

      await getProyeccionCarteraOficinas();
   });

   $('#procesar').click(function () {
      getTareasGestores();
   });

   $('#btn_consultar').click(function () {
      ConsultarPresupuesto();
   });

   $('#limpiar').click(function () {
      limpiar();
   });

   $('#nombreTarea').on('input', function () {
      this.value = this.value.toUpperCase();
   });

   $('#filtroBusqueda').keyup(function () {
      const filtro = this.value.toLowerCase();
      filtrar(filtro, "tablaCartera");
   });

   $('#filtroBusqueda2').keyup(function () {
      const filtro = this.value.toLowerCase();
      filtrar(filtro, "tablaContactados");
   });

   $('#exportar').click(function () {
      exportarExcel(undefined, undefined, "tablaCartera");
   });

   $('#txtGestores2').change(async function () {
      const codigo = this.value;
      getUsuarioGestor(codigo);
   });

   $(document).on('click', '.gestion', async function () {
      const idTarea = this.getAttribute("data-id");
      const { ID: idUsuario } = JSON.parse(sessionStorage.DatosUsuario);
      const { data } = await enviarPeticion({op: "G_ID_VISITA", link: "../models/CumplimientoCartera.php", idUsuario, idTarea});
      const { ID: idProgramacion } = data[0];
      abrirGestionDesdeNuevoModulo(idProgramacion);
   });

   $(document).on('click', '.gestion-2', async function () {
      const result = await confirmAlert("Visita Imprevista", "Ésta acción crea una programación de visita imprevista y comienza la gestión automáticamente... ¿Desea continuar?");
      if (!result.isConfirmed) return;

      const { codigoSap } = JSON.parse(this.getAttribute("data-item"));
      const { ID: idUsuario } = JSON.parse(sessionStorage.DatosUsuario);

      let fecha = new Date().toISOString().split('T')[0];

      const { idProgramacion } = await enviarPeticion({
         op: "I_VISITA_IMPREVISTA", 
         link: "../models/CumplimientoCartera.php", 
         idUsuario: idUsuario,
         codigoSap: codigoSap,
         fechaVisita: `${fecha} 00:00:00.000`,
         objetivoVenta: "-",
         objetivoCartera: "-",
         tipoProgramacion: "I",
         razonImprevisto: "C",
         notas: "-",
         objetivoJuridica: "-",
         tipoRegistro: "R",
         tipoGestion: "V",
      });
      abrirGestionDesdeNuevoModulo(idProgramacion);
   });

   $(document).on('click', '.eliminar', async function () {
      const result = await confirmAlert("Eliminar Tarea", "¿Ésta seguro(a) de eliminar la tarea?");
      if (!result.isConfirmed) return;

      const idTarea = this.getAttribute("data-id");

      const resp = await enviarPeticion({op: "D_TAREA", link: "../models/CumplimientoCartera.php", idTarea});
      if (resp.ok) {
         Swal.fire("Eliminar Tarea", "La tarea ha sido eliminada correctamente", "success");
      }
   });

   $("#toggleCartera").on("click", function () {
      $("#contenedorCamposFiltros").toggleClass("d-none");

      if ($("#contenedorCamposFiltros").hasClass("d-none")) {
         $(this).html(`<i class="fa-solid fa-plus"></i>`);
      } else {
         $(this).html(`<i class="fa-solid fa-minus"></i>`);
      }
   });
});