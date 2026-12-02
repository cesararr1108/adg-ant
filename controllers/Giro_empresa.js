// JavaScript Document
$(document).ready(function() {
    $("#FhFin,#FhIni").datepicker({
        changeMonth: true,
        changeYear: true,
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        dateFormat: 'yy-mm-dd',
        width: 100,
        height: 100
    });
    
    $("#FhFin,#FhIni").val(FechaActualAmd());
    
    // Asegúrate de que estas funciones están definidas en tu código
    ComprasIngreso();
    PedidosFacturacion();
    PedidosFacturacionINCZPIC();
    PedidosFacturacionTipos();
});
function PedidosFacturacionINCZPIC(){
	var filtro="";
	if ($('#miCheckbox').is(':checked')) {
filtro=1;
	}
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/Giro_empresa.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
		 },
		 data: {
			 op   : "Pedidoszpic/Facturacion" ,
			 filtro : filtro,
			 fechai : $("#FhIni").val(),
			 fechaf : $("#FhFin").val()

		 },
		 async:false,
		 success: function(data){
		  console.log(data) 			
		  Graficar_barras('Facturacionzpic',data,'Todos los Pedidos/Facturacion','Pedidos/Facturacion','PEDIDOS','FACTURACION');  
		 }
	 }).fail(function(data){
		 console.log(data);
	 });
 }
 
function PedidosFacturacion(){
	var filtro="";
	if ($('#miCheckbox').is(':checked')) {
filtro=1;
	}
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/Giro_empresa.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
		 },
		 data: {
			 op   : "Pedidos/Facturacion" ,
			 filtro : filtro,
			 fechai : $("#FhIni").val(),
			 fechaf : $("#FhFin").val()

		 },
		 async:false,
		 success: function(data){
		  console.log(data) 			
		  Graficar_barras('Facturacion',data,'Pedidos/Facturacion','Pedidos/Facturacion','PEDIDOS','FACTURACION');  
		 }
	 }).fail(function(data){
		 console.log(data);
	 });
 }
 
function ComprasIngreso(){
	var filtro="";
if ($('#miCheckbox').is(':checked')) {
filtro=1;
}
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/Giro_empresa.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
		 },
		 data: {
			 op   : "Compras/Ingreso_mercancia" ,
			 filtro : filtro,
			 fechai : $("#FhIni").val(),
			 fechaf : $("#FhFin").val()
		 },
		 async:false,
		 success: function(data){
		  console.log(data) 			
		  Graficar_barras('Compras',data,'OC Generadas/Ingreso merc (A COSTO)','COMPRAS','COMPRAS','INGRESO');  
		 }
	 }).fail(function(data){
		 console.log(data);
	 });
 }
 function Compras(){
	var filtro="";
	if ($('#miCheckbox').is(':checked')) {
filtro=1;
	}
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/Giro_empresa.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
		 },
		 data: {
			 op   : "Compras" ,
			 filtro : filtro,
			 fechai : $("#FhIni").val(),
			 fechaf : $("#FhFin").val()
		 },
		 async:false,
		 success: function(data){
		  console.log(data) 			
		  Graficar_barras('Compras',data,'ORDENES DE COMPRA','COMPRAS');  
		 }
	 }).fail(function(data){
		 console.log(data);
	 });
 }
 
function Ingreso_mercancia(){
	var filtro="";
	if ($('#miCheckbox').is(':checked')) {
filtro=1;
	}
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/Giro_empresa.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
		 },
		 data: {
			 op   : "Ingreso_mercancia" ,
			 filtro : filtro,
			 fechai : $("#FhIni").val(),
			 fechaf : $("#FhFin").val()
		 },
		 async:false,
		 success: function(data){
		  console.log(data) 			
		  Graficar_barras('Ingreso',data,'MERCANCIA INGRESADA','INGRESADO','','');  
		 }
	 }).fail(function(data){
		 console.log(data);
	 });
 } 
   function Graficar_barras(iddiv,data,titulo,ejex,v1,v2) {
	// Convierte los datos del objeto en un array de Highcharts utilizando $.map()
	var chartData = $.map(data, function(obj) {
		return {
		  name: obj.ALMACEN,
		  y: [obj.CTOTAL, obj.ITOTAL],
		  color: getRandomColor()
		};
	  });
	  
	  Highcharts.chart(iddiv, {
		chart: {
			type: "column",
 		  },
		title: {
		  text: titulo,
		  y: 10,
		  
		  margin : 50
		},
		xAxis: {
		  categories: $.map(chartData, function(d) {
			return d.name;
		  }),
		},
		yAxis: {
		  title: {
			text: "VALORES",
		  },
		  labels: {
			formatter: function() {
			  return "$ " + Highcharts.numberFormat(this.value, 0, ".", ",");
			},
		  },
		},
		plotOptions: {
			column: {
			  grouping: true,
			  dataLabels: {
				style: {
					fontSize: "10px", // ajusta el tamaño de la fuente a 12 píxeles
				  },
				crop:false,
				enabled: true,
				align: 'left',
 				//verticalAlign: "middle",
				rotation: -90, 
				format: "${point.y:,.0f}",
				color: "#0a0a0a ",
				overflow: "visible" // Agregado
			  },
			},
		  },
		  
		colors: $.map(chartData, function(d) {
		  return d.color;
		}),
		series: [
		  {
			name: v1,
			data: $.map(chartData, function(d) {
			  return d.y[0];
			}),
			stack: v1, // Apila las columnas de CTotal
		  },
		  {
			name: v2,
			data: $.map(chartData, function(d) {
			  return d.y[1];
			}),
			stack: v1, // Apila las columnas de ITotal
		  },
		],
	  });
	  
	}
  
  function getRandomColor() {
  var letters = '0123456789ABCDEF';
  var color = '#';
  for (var i = 0; i < 6; i++) {
    color += letters[Math.floor(Math.random() * 16)];
  }
  return color;
} 

//Codigo Christian

function PedidosFacturacionTipos(){
	var filtro = "";
	if ($('#miCheckbox').is(':checked')) {
       filtro = 1;
	}
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/Giro_empresa.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  //alert(JQERROR);
		 },
		 data: {
			 op   : "Pedidos/Facturacion/Tipos" ,
			 filtro : filtro,
			 fechai : $("#FhIni").val(),
			 fechaf : $("#FhFin").val()
		 },
		 async:false,
		 success: function(data){	
			console.log(data)	
		  //Graficar_barras('FacturacionTipos',data,'Pedidos/Facturacion','Pedidos/Facturacion','PEDIDOS','FACTURACION'); 
		 GraficoMultibarras(data);
		 }
	 }).fail(function(data){
		 console.log(data);
	 });
 }

 function GraficoMultibarras(data) {
    const seriesData = data.reduce((acc, curr) => {
        let serie = acc.find(item => item.name === curr.CLASE);
        if (!serie) {
            serie = { name: curr.CLASE, data: [] };
            acc.push(serie);
        }
        serie.data.push({ name: curr.ALMACEN, y: parseFloat(curr.CTOTAL) });
        return acc;
    }, []);

    // Crear el gráfico
    Highcharts.chart('FacturacionTipos', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'CTOTAL por Clase y Almacén'
        },
        xAxis: {
            type: 'category',
            title: {
                text: 'Almacén'
            }
        },
        yAxis: {
            title: {
                text: 'CTOTAL'
            },
            labels: {
                formatter: function() {
                    return '$ ' + Highcharts.numberFormat(this.value, 0, '', ' ');
                }
            }
        },
        series: seriesData,
        plotOptions: {
            column: {
                dataLabels: {
                    enabled: true,
                    formatter: function() {
                        return '$ ' + Highcharts.numberFormat(this.y, 0, '', ' ');
                    },
                    style: {
                        fontWeight: 'bold'
                    },
                    verticalAlign: 'top',
                    inside: false,
					crop:false,
 					align: 'left',
					 //verticalAlign: "middle",
					rotation: -90, 
					format: "${point.y:,.0f}",
					color: "#0a0a0a ",
					overflow: "visible" // Agregado
                }
            },
			
        }
    });
}
 