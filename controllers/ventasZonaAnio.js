 let hot = '';
 const consultar = async () => {
   try {

     showLoadingSwalAlert2('Consultando información en SAP...', false, true);
     let anio = $("#anios").val();
     let sociedad = $("#Organizacion").val();
     const resp = await enviarPeticion({
       link: "../models/ventasZonaAnio.php",
       anio: anio,
       sociedad: sociedad
     });
     $("#contResultados").html(`<br><div class="alert alert-warning"><i class="fa-solid fa-circle-info"></i> ${resp.length} registros encontados</div>`);
     let colWidthsArr = [];
     let colHeadersArr = [];
     let columnsArr = [];
     const example = document.getElementById("handsontable");
     colHeadersArr = ['SAP', 'NIT', 'CLIENTE', 'TRATAMIENTO', 'LISTA', 'ZONA', 'OFICINA', 'VENDEDOR', 'ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];
     // colWidthsArr = [80, 80, 60, 200, 500, 200, 100, 150, 150];
     columnsArr = [{
         data: "SAP",
         type: "text",
         readOnly: true
       },
       {
         data: "NIT",
         type: "text",
         readOnly: true
       },
       {
         data: "NOMBRE_CLIENTE",
         type: "text",
         readOnly: true
       },
       {
         data: "TRATAMIENTO",
         type: "text",
         readOnly: true
       },
       {
         data: "LISTA",
         type: "text",
         readOnly: true
       },
       {
         data: "ZONA_VENTAS",
         type: "text",
         readOnly: true
       },
       {
         data: "OFICINA",
         type: "text",
         readOnly: true
       },
       {
         data: "VENDEDOR",
         type: "text",
         readOnly: true
       },
       {
         data: 'ENERO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'FEBRERO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'MARZO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'ABRIL', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'MAYO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'JUNIO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'JULIO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'AGOSTO', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'SEPTIEMBRE', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'OCTUBRE', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'NOVIEMBRE', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       },
       {
         data: 'DICIEMBRE', // Aquí debes colocar el nombre del campo o la propiedad de los datos
         type: 'numeric',
         readOnly: true,
         className: 'text-center',
         validator: function (value, callback) {
           // Validar si el valor es un número entero
           if (Number.isInteger(Number(value))) {
             callback(true); // Valor válido
           } else {
             callback(false); // Valor no válido
           }
         },
         renderer: function (instance, td, row, col, prop, value, cellProperties) {
           // Verificar que el valor es numérico antes de formatear
           const formattedValue = value !== undefined && value !== null
             ? '$' + new Intl.NumberFormat('es-ES', {
               style: 'decimal',
               minimumFractionDigits: 0, // Sin decimales
               maximumFractionDigits: 0 // Sin decimales
             }).format(value)
             : ''; // Si no hay valor, dejar la celda vacía

           td.innerHTML = formattedValue; // Coloca el valor formateado en la celda
           return td;
         }
       }
     ]
     hot = new Handsontable(example, {
       data: resp,
       height: $(window).height() - 10,
       autoColumnSize: true, // Ajuste dinámico del tamaño de columna
       stretchH: 'all', // Esto permite que las columnas se estiren proporcionalmente
       colHeaders: colHeadersArr,
       columns: columnsArr,
       colResize: true,
       dropdownMenu: true,
       hiddenColumns: {
         indicators: true,
       },
       contextMenu: true,
       multiColumnSorting: true,
       filters: true,
       rowHeaders: true,
       autoWrapCol: true,
       autoWrapRow: true,
       licenseKey: "non-commercial-and-evaluation",
       afterChange: function (changes, source) {
         if (source === 'edit') {
           this.undo(); // Deshacer el cambio realizado
         }
       }
     });


     $("#handsontable").addClass("full-screen");
     dissminSwal();
   } catch (e) {
     console.log(e);
     dissminSwal();
   }


 }

 $(function () {
   $('#btnExport').on('click', async function () {
     try {
       const data = hot.getData(); // Obtiene los datos
       const headers = hot.getColHeader(); // Obtiene los encabezados
       const exportData = [headers, ...data];

       // Recorremos los datos para convertir valores numéricos si es necesario
       const processedData = exportData.map(row =>
         row.map(cell => {
           if (!isNaN(cell) && cell !== null && cell !== '') {
             return Number(cell); // Convierte valores numéricos
           }
           return cell; // Deja los demás valores como están
         })
       );
       // Crea la hoja de trabajo con los datos procesados
       const worksheet = XLSX.utils.aoa_to_sheet(processedData);
       const workbook = XLSX.utils.book_new();
       XLSX.utils.book_append_sheet(workbook, worksheet, 'Datos');

       // Escribe el archivo Excel
       XLSX.writeFile(workbook, 'datos.xlsx');
     } catch (error) {
       console.error('Error durante la exportación:', error);
     }
   });
   carga_anios('anios');
   $("#btnConsultar").click(async () => {
     await consultar();
   });
 })
