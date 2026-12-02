// JavaScript Document
$(function(){
	//$("#Organizacion").val(parent.parent.$("#org").val());
  // var option = OficinasVentas('N');
  $("#almacen").html(Almacenes($("#oficina").val()));
  $("#fhIni,#fhFin").datepicker({
		   changeMonth: true,
		   changeYear: true,
		   monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		   monthNamesShort : ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		   dateFormat: 'yy-mm-dd',
		   width:100,
		   heigth:100
   }); 
}); 
function graficar_separacion(data) {
  var nombres = []; // Array para almacenar los nombres
  var productividad = []; // Array para almacenar la productividad

  for (var i = 0; i < data.length; i++) {
	  nombres.push(data[i].NOMBRES);
	  // Utiliza parseFloat para forzar la conversión a números float
	  productividad.push(parseFloat(data[i].PRODUCTIVIDAD));
  }

  Highcharts.chart('grafica_separacion', {
	  chart: {
		  type: 'column'
	  },
	  title: {
		  align: 'left',
		  text: 'PRODUCTIVIDAD EN LA SEPARACION'
	  },
	  subtitle: {
		  align: 'left' 
	  },
	  accessibility: {
		  announceNewData: {
			  enabled: true
		  }
	  },
	  xAxis: {
		  type: 'category',
		  categories: nombres // Utiliza los nombres como categorías en el eje X
	  },
	  yAxis: {
		  title: {
			  text: 'Porcentaje de Productividad'
		  }
	  },
	  legend: {
		  enabled: false
	  },
	  plotOptions: {
		  series: {
			  borderWidth: 0,
			  dataLabels: {
				  enabled: true,
				  format: '{point.y:.1f}%'
			  }
		  }
	  },
	  tooltip: {
		  headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
		  pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> productivo<br/>'
	  },
	  series: [
		  {
			  name: 'Nombres', // Cambia el nombre de la serie
			  colorByPoint: true,
			  data: productividad.map(function (valor, index) {
				  return {
					  name: nombres[index],
					  y: valor,
					  drilldown: nombres[index] // Puedes cambiar esto si tienes una estructura diferente de datos
				  };
			  })
		  }
	  ]
  });
} 

function graficar_consolidacion(data) {
  var nombres = []; // Array para almacenar los nombres
  var productividad = []; // Array para almacenar la productividad

  for (var i = 0; i < data.length; i++) {
	  nombres.push(data[i].NOMBRES);
	  // Utiliza parseFloat para forzar la conversión a números float
	  productividad.push(parseFloat(data[i].TOTAL_OTS));
  }

  Highcharts.chart('grafica_consolidacion', {
	  chart: {
		  type: 'column'
	  },
	  title: {
		  align: 'left',
		  text: 'PRODUCTIVIDAD EN LA CONSOLIDADOR'
	  },
	  subtitle: {
		  align: 'left' 
	  },
	  accessibility: {
		  announceNewData: {
			  enabled: true
		  }
	  },
	  xAxis: {
		  type: 'category',
		  categories: nombres // Utiliza los nombres como categorías en el eje X
	  },
	  yAxis: {
		  title: {
			  text: 'Porcentaje de Productividad'
		  }
	  },
	  legend: {
		  enabled: false
	  },
	  plotOptions: {
		  series: {
			  borderWidth: 0,
			  dataLabels: {
				  enabled: true,
				  format: '{point.y:.1f}%'
			  }
		  }
	  },
	  tooltip: {
		  headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
		  pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> productivo<br/>'
	  },
	  series: [
		  {
			  name: 'Nombres', // Cambia el nombre de la serie
			  colorByPoint: true,
			  data: productividad.map(function (valor, index) {
				  return {
					  name: nombres[index],
					  y: valor,
					  drilldown: nombres[index] // Puedes cambiar esto si tienes una estructura diferente de datos
				  };
			  })
		  }
	  ]
  });
} 
function Consultar_separacion(){
$.ajax({
  encoding:"UTF-8",
  url: "../models/IndicadoresMultipicking.php",
  global: false,
  type: "POST",
  error: function(OBJ, ERROR, JQERROR){
	   alert(JQERROR);
  },
  data : ({ 
   op      : 'Indicador_separacion_multipicking',
   fhIni   : $("#fhIni").val(),
   fhFin   : $("#fhFin").val(),
   almacen : $("#Almacen").val()
   
  }),
  beforeSend: function(){
	$("#resultados").html('<div class="loader"></div>');
  },
  dataType: "json",
  async:true,
  success: function(data){ 
	  console.log(data);
	if(data!='' && data !=null){
	  var items=0;
	  var productos=0;
	  var segundos=0;
	  var minutos=0;
	  var items60=0;
	  var productos40=0;
	  var productividad=0;
			var tabla = '<table class="form" align="center" id="tbResultados">'+
						 '<thead>'+
						  '<tr>'+
						   '<th>SEPARACION</th>'+
						   '<th>ITEMS</th>'+
						   '<th>PRODUCTOS</th>'+ 
						   '<th>SEGUNDOS</th>'+ 
						   '<th>MINUTOS</th>'+ 
						   '<th>ITEMS 60%</th>'+
						   '<th>PRODUCTOS 40%</th>'+
						   '<th>EFICIENCIA/ITEM</th>'+ 
						   '<th>EFICIENCIA/PRODUCTO</th>'+  
						   '<th>EFICIENCIA</th>'+
						   '</tr>'+
						 '</thead>'+
						 '<body>';
						 var data_grafica = [];
						 for(var i = 0; i < data.length; i++) {
						  items += parseInt(data[i].ITEMS);
						  productos += parseInt(data[i].PRODUCTOS); 
						  segundos +=parseInt(data[i].SEG_PICK);
						  minutos +=parseInt(data[i].MIN_PICK);
						  items60 +=((data[i].ITEMS/items) * 0.6 * 100);
					  }
						  console.log(items)
						  for(var i = 0; i < data.length; i++) { 
					  
							  tabla += '<tr>' +
							  '<td>' + data[i].NOMBRES + '</td>' +
							  '<td>' + data[i].ITEMS + '</td>' +
							  '<td>' + data[i].PRODUCTOS + '</td>' +
							  '<td>' + data[i].SEG_PICK + '</td>' +
							  '<td>' + data[i].MIN_PICK+ '</td>' +
							  '<td>' + ((data[i].ITEMS/items) * 0.6 * 100).toFixed(2)  + '%</td>'+
							  '<td>' + ((data[i].PRODUCTOS/productos) * 0.4 * 100).toFixed(2)  + '%</td>'+
							  '<td>' + ((data[i].ITEMS / data[i].SEG_PICK) * 100).toFixed(2) + '%</td>' +
							  '<td>' + ((data[i].PRODUCTOS / data[i].SEG_PICK) * 100).toFixed(2) + '%</td>'+
'<td>' + (( ((data[i].PRODUCTOS / productos) * 0.4 * 100) + ((data[i].ITEMS / items) * 0.6 * 100) ).toFixed(2)) + '%</td>'
						  '</tr>';
						  data_grafica.push({
							  NOMBRES: data[i].NOMBRES,
							  PRODUCTIVIDAD: ((data[i].PRODUCTOS/productos) * 0.4 * 100).toFixed(2)+((data[i].ITEMS/items) * 0.6 * 100).toFixed(2)
						  });
					  } 
					  graficar_separacion(data_grafica);
  

					  tabla += '<tr>' +
					  '<td colspan="1"> TOTALES</td>' +
					  '<td>' + items + '</td>' +
					  '<td>' + productos + '</td>' + 
					  '<td>' + segundos + '</td>' + 
					  '<td>' + minutos + '</td>' + 
					  '<td>' + 60 + '%</td>' + 
					  '<td>' + 40 + '%</td>' + 
				  '</tr>';	
			 tabla+='</body>'+
					'</table>';
			 $("#resultados_separacion").html(tabla); 
	  }else{
		  $("#resultados_separacion").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
	  }
	  Consultar_separacion_subproceso()
  }
});

}



function Consultar_separacion_subproceso(){
	$.ajax({
	   encoding:"UTF-8",
	   url: "../models/IndicadoresMultipicking.php",
	   global: false,
	   type: "POST",
	   error: function(OBJ, ERROR, JQERROR){
			alert(JQERROR);
	   },
	   data : ({ 
		op      : 'Indicador_separacion_multipicking',
		fhIni   : $("#fhIni").val(),
		fhFin   : $("#fhFin").val(),
		almacen : $("#Almacen").val()
		
	   }),
	   beforeSend: function(){
		 $("#resultados").html('<div class="loader"></div>');
	   },
	   dataType: "json",
	   async:true,
	   success: function(data){ 
		   console.log(data);
		 if(data!='' && data !=null){
		   var items=0;
		   var productos=0;
		   var separada=0;
		   var minutos=0;
		   var segundos=0; 
				 var tabla = '<table class="form" align="center" id="tbResultados2">'+
							  '<thead>'+
							   '<tr>'+
								'<th>USUARIO</th>'+
								 '<th>PRODUCTOS</th>'+ 
								'<th>SEPARADOS</th>'+ 
								'<th>% SEPARADOS</th>'+ 
								'<th>%ASIGNADOS DEL TOTAL</th>'+
								'<th>% SEPARADOS DEL TOTAL</th>'+ 
								'</tr>'+
							  '</thead>'+
							  '<body>';
							   for(var i = 0; i < data.length; i++) {
							   items += parseInt(data[i].ITEMS);
							   productos += parseInt(data[i].PRODUCTOS); 
							   separada +=parseInt(data[i].SEPARADA); 
						   }
							   console.log(items)
							   for(var i = 0; i < data.length; i++) { 
						   
								   tabla += '<tr>' +
								   '<td>' + data[i].NOMBRES + '</td>' +
									'<td>' + data[i].PRODUCTOS + '</td>' +
								   '<td>' + data[i].SEPARADA + '</td>' +
								   '<td>' + ((data[i].SEPARADA/data[i].PRODUCTOS)*100).toFixed(2) + '</td>' +
								   '<td>' + ((data[i].PRODUCTOS/productos)  * 100).toFixed(2)  + '%</td>'+
								   '<td>' + ((data[i].SEPARADA/productos)*100).toFixed(2) + '</td>' + 
							   '</tr>'; 
						   } 
		 
	
						   tabla += '<tr>' +
						   '<td colspan="1"> TOTALES</td>' +
						   '<td>' + productos + '</td>' +
						   '<td>' + separada + '</td>' +  
						   '<td>' + ((separada/productos)*100).toFixed(2)  + '</td>' +  
					   '</tr>';	
				  tabla+='</body>'+
						 '</table>';
				  $("#resultados_separacion_subproceso").html(tabla); 
		   }else{
			   $("#resultados_separacion_subproceso").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
		   }
	   
	   }
	});
   
   }
   function Indicador_separacion_monteria() {
    $.ajax({
        encoding: "UTF-8",
        url: "../models/IndicadoresMultipicking.php",
        global: false,
        type: "POST",
        error: function (OBJ, ERROR, JQERROR) {
            alert(JQERROR);
        },
        data: ({
            op: 'Indicador_separacion_monteria',
            fhIni: $("#fhIni").val(),
            fhFin: $("#fhFin").val(),
            almacen: $("#Almacen").val()
        }),
        beforeSend: function () {
            $("#resultados").html('<div class="loader"></div>'); // Indicador de carga
        },
        dataType: "json",
        async: true,
        success: function (data) {
            console.log(data);

            if (data != '' && data != null) {
                var total_productos = 0;
                var total_items = 0;
                var total_participacion_items_40 = 0;
                var total_participacion_productos_60 = 0;
                var total_participacion_total = 0;

                // Construcción inicial de la tabla
                var tabla = '<table class="form" align="center" id="tbResultados2">' +
                    '<thead>' +
                    '<tr>' +
                    '<th>USUARIO</th>' +
                    '<th>ITEMS</th>' +
                    '<th>PRODUCTOS</th>' +
                    '<th>PARTICIPACION_ITEMS_40%</th>' +
                    '<th>PARTICIPACION_PRODUCTOS_60%</th>' +
                    '<th>PARTICIPACION_TOTAL</th>' +
                    '</tr>' +
                    '</thead>' +
                    '<tbody>';

                // Iteración sobre el array de datos
                $.each(data, function (index, registro) {
                    // Acumular los valores de las columnas
                    total_productos += parseFloat(registro.PRODUCTOS);
                    total_items += parseFloat(registro.ITEMS);
                    total_participacion_items_40 += parseFloat(registro.PARTICIPACION_ITEMS_40);
                    total_participacion_productos_60 += parseFloat(registro.PARTICIPACION_PRODUCTOS_60);
                    total_participacion_total += parseFloat(registro.PARTICIPACION_TOTAL);

                    // Llenar la fila de la tabla con los valores del JSON
                    tabla += '<tr>' +
                        '<td>' + registro.USUARIO + '</td>' +
                        '<td>' + registro.ITEMS + '</td>' +
                        '<td>' + registro.PRODUCTOS + '</td>' +
                        '<td>' + parseFloat(registro.PARTICIPACION_ITEMS_40).toFixed(2) + '%</td>' +
                        '<td>' + parseFloat(registro.PARTICIPACION_PRODUCTOS_60).toFixed(2) + '%</td>' +
                        '<td>' + parseFloat(registro.PARTICIPACION_TOTAL).toFixed(2) + '%</td>' +
                        '</tr>';
                });

                // Añadir la fila de totales
                tabla += '<tr style="font-weight:bold; background-color:#f0f0f0;">' +
                    '<td>TOTAL CONSOLIDADO</td>' +
                    '<td>' + total_items + '</td>' +
                    '<td>' + total_productos + '</td>' +
                    '<td>' + total_participacion_items_40.toFixed(2) + '%</td>' +
                    '<td>' + total_participacion_productos_60.toFixed(2) + '%</td>' +
                    '<td>' + total_participacion_total.toFixed(2) + '%</td>' +
                    '</tr>';

                // Cierre de la tabla
                tabla += '</tbody></table>';

                // Agregar la tabla al contenedor de resultados
                $("#resultados_separacion_monteria").html(tabla);

            } else {
                // Mensaje si no hay datos
                $("#resultados_separacion_monteria").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
            }
        }
    });
}


function Consultar_consolidacion(){
  $.ajax({
	 encoding:"UTF-8",
	 url: "../models/IndicadoresMultipicking.php",
	 global: false,
	 type: "POST",
	 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
	 },
	 data : ({ 
	  op      : 'Indicador_consolidacion',
	  fhIni   : $("#fhIni").val(),
	  fhFin   : $("#fhFin").val(),
	  almacen : $("#Almacen").val()
	  
	 }),
	 beforeSend: function(){
	   $("#resultados").html('<div class="loader"></div>');
	 },
	 dataType: "json",
	 async:true,
	 success: function(data){ 
	  graficar_consolidacion(data);
		 console.log(data);
	   if(data!='' && data !=null){
			   var tabla = '<table class="form" align="center" id="tbResultados">'+
							'<thead>'+
							 '<tr>'+
							  '<th>CONSOLIDACION</th>'+
							  '<th>NUMERO_CANASTAS</th>'+
							  '<th>TOTAL_OTS</th>'+ 
							  '<th>TOTAL MIN</th>'+ 
							  '<th>TOTAL SEG</th>'+ 
							  '</tr>'+
							'</thead>'+
							'<body>';
				 for(var i=0; i<=data.length-1; i++){
					  tabla+='<tr>'+
							 '<td>'+data[i].NOMBRES+'</td>'+
							 '<td>'+data[i].NUMERO_CANASTAS+'</td>'+
							 '<td>'+data[i].TOTAL_OTS+'</td>'+
							 '<td>'+data[i].MIN_CONSO+'</td>'+
							 '<td>'+data[i].SEG_CONSO+'</td>'+
							 '</tr>';
				 }					
				tabla+='</body>'+
					   '</table>';
				$("#resultados_consolidacion").html(tabla);
			   
 
		 }else{
			 $("#resultados_consolidacion").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
		 }
	 
	 }
  });
 
 }