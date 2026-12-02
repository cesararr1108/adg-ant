// JavaScript Document
/*
<!--
 MODULO PRESENTACION TIEMPO AL AIRE MONITORES
 Fecha:08-01-2020
 Ingeniero:Javier Perez Cumplido
-->*/

function formatNum(num,prefix){//Da formato moneda a un numero
    prefix = prefix || '';
    num += '';
    var splitStr = num.split('.');
    var splitLeft = splitStr[0];
    var splitRight = splitStr.length > 1 ? ',' + splitStr[1] : '';
    var regx = /(\d+)(\d{3})/;
    while (regx.test(splitLeft)){
       splitLeft = splitLeft.replace(regx, '$1' + '.' + '$2');
    }
    return prefix + splitLeft + splitRight;
}

function unformatNum(num) {//Quita formato moneda a un numero
	if(num!=''){
      return num.replace(/([^0-9\,\-])/g,'')*1;
    }else{
	  return num;
	}
} 
function redondearDecimales(numero, decimales) {
    numeroRegexp = new RegExp('\\d\\.(\\d){' + decimales + ',}');   // Expresion regular para numeros con un cierto numero de decimales o mas
    if (numeroRegexp.test(numero)) {         // Ya que el numero tiene el numero de decimales requeridos o mas, se realiza el redondeo
        return Number(numero.toFixed(decimales));
    } else {
        return Number(numero.toFixed(decimales)) === 0 ? 0 : numero;  // En valores muy bajos, se comprueba si el numero es 0 (con el redondeo deseado), si no lo es se devuelve el numero otra vez.
    }
}

// Función para verificar si una fecha es festivo en Colombia
function esFestivo(fecha) {
    // Array de festivos de Colombia (formato YYYY-MM-DD)
    // Actualizar este array cada año con los festivos correspondientes
    var festivos = [
        // 2025
        '2025-01-01', // Año Nuevo
        '2025-01-06', // Reyes Magos
        '2025-03-24', // San José
        '2025-04-17', // Jueves Santo
        '2025-04-18', // Viernes Santo
        '2025-05-01', // Día del Trabajo
        '2025-06-02', // Ascensión del Señor
        '2025-06-23', // Corpus Christi
        '2025-06-30', // Sagrado Corazón
        '2025-07-07', // San Pedro y San Pablo
        '2025-07-20', // Día de la Independencia
        '2025-08-07', // Batalla de Boyacá
        '2025-08-18', // Asunción de la Virgen
        '2025-10-13', // Día de la Raza
        '2025-11-03', // Todos los Santos
        '2025-11-17', // Independencia de Cartagena
        '2025-12-08', // Inmaculada Concepción
        '2025-12-25', // Navidad
        
        // 2024
        '2024-01-01', // Año Nuevo
        '2024-01-08', // Reyes Magos
        '2024-03-25', // San José
        '2024-03-28', // Jueves Santo
        '2024-03-29', // Viernes Santo
        '2024-05-01', // Día del Trabajo
        '2024-05-13', // Ascensión del Señor
        '2024-06-03', // Corpus Christi
        '2024-06-10', // Sagrado Corazón
        '2024-07-01', // San Pedro y San Pablo
        '2024-07-20', // Día de la Independencia
        '2024-08-07', // Batalla de Boyacá
        '2024-08-19', // Asunción de la Virgen
        '2024-10-14', // Día de la Raza
        '2024-11-04', // Todos los Santos
        '2024-11-11', // Independencia de Cartagena
        '2024-12-08', // Inmaculada Concepción
        '2024-12-25'  // Navidad
    ];
    
    var fechaStr = fecha.format('YYYY-MM-DD');
    return festivos.indexOf(fechaStr) !== -1;
}
$(function(){
	$("#fhIni,#fhFin").val(FechaActual2());
		$("#fhIni,#fhFin").datepicker({
				 changeMonth: true,
				 changeYear: true,
				 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
				 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
				 dateFormat: 'yy-mm-dd',
				 width:100,
				 heigth:100
		 });

switch ($.trim($("#org").val())){
  case "1000":
	  op='<option value="1100">Montería</option>'+
		 '<option value="1200">Cartagena</option>';
	  $("#Oficina").html(op);
  break;
  case "2000":
	  op='<option value="2100">Medellín</option>'+
	  '<option value="2200">Bogotá</option>'+
	  '<option value="2300">Cali</option>'+
	  '<option value="2400">Barranquilla</option>';
	  $("#Oficina").html(op);	 
  break;
}	 
  $("#Oficina").change(function(){
    console.log('cambio de oficina')	
 }) 

 }); 
function Consultar(){
    var oficina = $("#Oficina").val(); 
	
	// Calcular tiempo reglamentario total basado en el rango de fechas
	var fechaInicio = moment($("#fhIni").val());
	var fechaFin = moment($("#fhFin").val());
	var tiempo_reglamentario_total = 0;
	
	console.log('===== CÁLCULO TIEMPO REGLAMENTARIO TOTAL =====');
	console.log('Fecha inicio:', fechaInicio.format('YYYY-MM-DD'));
	console.log('Fecha fin:', fechaFin.format('YYYY-MM-DD'));
	
	// Iterar por cada día del rango
	var fechaActual = fechaInicio.clone();
	while (fechaActual.isSameOrBefore(fechaFin)) {
		var diaSemana = fechaActual.day(); // 0=Domingo, 6=Sábado
		var nombreDia = fechaActual.format('dddd');
		
		// Verificar si es festivo
		if (esFestivo(fechaActual)) {
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(FESTIVO): +0 min');
		} else if (diaSemana === 6) { // Sábado
			tiempo_reglamentario_total += 270;
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(Sábado): +270 min');
		} else if (diaSemana >= 1 && diaSemana <= 5) { // Lunes a Viernes
			tiempo_reglamentario_total += 450;
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, ': +450 min');
		} else { // Domingo
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(Domingo): +0 min');
		}
		
		fechaActual.add(1, 'days');
	}
	
	console.log('Tiempo reglamentario total del período:', tiempo_reglamentario_total, 'minutos');
	console.log('==============================================');
	
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		},
		data: {
			op   : "periodico_tiempo_aire",
			oficina  : oficina,
			fhIni : $("#fhIni").val(),
			fhFin  :  $("#fhFin").val()
		},
		async:false,
		success: function(data){
			console.log(data)
			//alert(data);
		   var detalle = '';
 		   var tot_min = 0;
			var tiempo_reglamentario= tiempo_reglamentario_total; // Usar el tiempo calculado para todo el período
 		  if(data!='' && data!=null){ 
			  var pluginArrayArg = new Array();
 		     for(var i=0; i<=data.length-1; i++){
				 var suma=0;
				 var suma_to=0;
				 suma=(parseFloat(data[i].tiempo_aire)+parseFloat(data[i].tiempo_recibidas))
				 suma_to = parseInt(data[i].llamadas)+parseInt(data[i].total_recibidas);
			 
			 console.log('========== FILA ' + (i+1) + ' ==========');
			 console.log('Televendedor:', data[i].clid.replace('"', '').replace('"',''));
			 console.log('Día de la semana:', data[i].dia);
			 console.log('Número de días:', data[i].dias);
			 console.log('Tiempo reglamentario:', tiempo_reglamentario, 'minutos');
			 console.log('Tiempo aire salientes:', data[i].tiempo_aire, 'minutos');
			 console.log('Tiempo aire recibidas:', data[i].tiempo_recibidas, 'minutos');
			 console.log('Tiempo total al aire (suma):', suma, 'minutos');
			 console.log('Cálculo: (' + suma + ' / ' + tiempo_reglamentario + ') × 100');
			 var porcentaje_cumplimiento = redondearDecimales((parseFloat(suma)/parseFloat(tiempo_reglamentario))*100,2);
			 console.log('% Cumplimiento aire:', porcentaje_cumplimiento + '%');
			 console.log('Total llamadas:', suma_to);
			 console.log('================================');
			 
 				 detalle +='<tr>'+
				           '<td>'+data[i].clid.replace('"', '').replace('"','')+'</td>'+
 						   '<td>'+parseFloat(suma)+'</td>'+ 
 						   '<td>'+porcentaje_cumplimiento+'%</td>'+ 
 						   '<td>'+data[i].numeros_marcados+'</td>'+ 
 						   '<td>'+data[i].llamadas+'</td>'+ 
 						   '<td>'+data[i].tiempo_recibidas+'</td>'+ 
 						   '<td>'+data[i].total_recibidas+'</td>'+ 
 						   '<td>'+suma_to+'</td>'+ 
 						  '</tr>';	
				tot_min +=	parseFloat(suma);
				 
				 //grafica de pastel 
					
					var dato = new Object();
					dato.name = data[i].clid.replace('"', '').replace('"',''); 
					dato.y    = redondearDecimales((parseFloat(suma)/parseFloat(tiempo_reglamentario))*100,2);
					dato.x    =  data[i].llamada;
				 
				 console.log(redondearDecimales((parseFloat(suma)/parseFloat(tiempo_reglamentario))*100,2))
					dato.drilldown   = null;
				 
                     
					pluginArrayArg.push(dato); 
					//----------------------------------------------------------
					///fin de grafica de pastel				
 		     }
			  
					//----------------------------------------------------------
					var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
					console.log(JSON.stringify(pluginArrayArg));
					Grafica(jsonArray);
			   var tabla1 = '<table class="form" align="center" width="100%">'+
								  '<thead>'+
								   '<tr>'+
									'<th colspan="6">TIEMPO AL AIRE EN VIVO - TELEVENTAS</th>'+ 
								   '</tr>'+
								   '<tr>'+
									'<th>TELEVENDEDOR</th>'+
									'<th>TIEMPO AL AIRE TOTAL</th>'+ 
									'<th>% CUMPLIMIENTO AIRE</th>'+ 
									'<th># MARCADOS</th>'+ 
									'<th># MARCADOS TOTAL</th>'+ 
									'<th># TIEMPO RECIBIDAS</th>'+ 
									'<th># LLAMADAS RECIBIDAS</th>'+ 
									'<th># LLAMADAS TOTAL</th>'+ 
								   '</tr>'+
								  '</thead>'+
								  '<tbody>'+
									detalle+
								  '<tr>'+
								  '<td align="center">--TOTALES--</td>'+
								  '<td>'+formatNum(tot_min)+'</td>'+
								  '<td>'+formatNum((tot_min/tiempo_reglamentario_total)*100)+' %</td>'+
 								   '</tr>'+
								  '</tbody>'+
								  '</table>';
		
 			 $("#Info").html(tabla1);
		  }else{ 
			// swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}



function Consultar2(){
    var oficina = $("#Oficina").val(); 
	
	// Calcular tiempo reglamentario total basado en el rango de fechas
	var fechaInicio = moment($("#fhIni").val());
	var fechaFin = moment($("#fhFin").val());
	var tiempo_reglamentario_total = 0;
	
	console.log('===== CÁLCULO TIEMPO REGLAMENTARIO TOTAL (TRANSFERENCISTAS) =====');
	console.log('Fecha inicio:', fechaInicio.format('YYYY-MM-DD'));
	console.log('Fecha fin:', fechaFin.format('YYYY-MM-DD'));
	
	// Iterar por cada día del rango
	var fechaActual = fechaInicio.clone();
	while (fechaActual.isSameOrBefore(fechaFin)) {
		var diaSemana = fechaActual.day(); // 0=Domingo, 6=Sábado
		var nombreDia = fechaActual.format('dddd');
		
		// Verificar si es festivo
		if (esFestivo(fechaActual)) {
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(FESTIVO): +0 min');
		} else if (diaSemana === 6) { // Sábado
			tiempo_reglamentario_total += 270;
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(Sábado): +270 min');
		} else if (diaSemana >= 1 && diaSemana <= 5) { // Lunes a Viernes
			tiempo_reglamentario_total += 450;
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, ': +450 min');
		} else { // Domingo
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(Domingo): +0 min');
		}
		
		fechaActual.add(1, 'days');
	}
	
	console.log('Tiempo reglamentario total del período:', tiempo_reglamentario_total, 'minutos');
	console.log('==================================================================');
	
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		}, 
		data: {
			op   : "periodico_tiempo_aire2",
			oficina  : oficina,
			fhIni : $("#fhIni").val(),
			fhFin  :  $("#fhFin").val()
		},
		async:false,
		success: function(data){
			console.log(data)
			//alert(data);
		   var detalle = '';
 		   var tot_min = 0;
			var tiempo_reglamentario= tiempo_reglamentario_total; // Usar el tiempo calculado para todo el período
 		  if(data!='' && data!=null){ 
			  var pluginArrayArg = new Array();
 		     for(var i=0; i<=data.length-1; i++){
				 var suma=0;
				 var suma_to=0;
				 suma=(parseFloat(data[i].tiempo_aire)+parseFloat(data[i].tiempo_recibidas))
				 suma_to = parseInt(data[i].llamadas)+parseInt(data[i].total_recibidas);
				 
				 console.log(suma_to);
				 
 				 detalle +='<tr>'+
				           '<td>'+data[i].clid.replace('"', '').replace('"','')+'</td>'+
 						   '<td>'+parseFloat(suma)+'</td>'+ 
 						   '<td>'+redondearDecimales((parseFloat(suma)/parseFloat(tiempo_reglamentario))*100,2)+'%</td>'+ 
 						   '<td>'+data[i].numeros_marcados+'</td>'+ 
 						   '<td>'+data[i].llamadas+'</td>'+ 
 						   '<td>'+data[i].tiempo_recibidas+'</td>'+ 
 						   '<td>'+data[i].total_recibidas+'</td>'+ 
 						   '<td>'+suma_to+'</td>'+ 
 						  '</tr>';	
				tot_min +=	parseFloat(suma);
					
				 
				 //grafica de pastel 
					
					var dato = new Object();
					dato.name = data[i].clid.replace('"', '').replace('"',''); 
					dato.y    = redondearDecimales((parseFloat(data[i].tiempo_aire)/parseFloat(tiempo_reglamentario))*100,2);
				 
				 console.log(redondearDecimales((parseFloat(data[i].tiempo_aire)/parseFloat(tiempo_reglamentario))*100,2))
					dato.drilldown   = null;
				 
                     
					pluginArrayArg.push(dato); 
					//----------------------------------------------------------
					///fin de grafica de pastel				
 		     }
			  
					//----------------------------------------------------------
					var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
					console.log(JSON.stringify(pluginArrayArg));
					Grafica2(jsonArray);
			   var tabla1 = '<table class="form" align="center" width="100%">'+
								  '<thead>'+
								   '<tr>'+
									'<th colspan="6">TIEMPO AL AIRE EN VIVO - TRANSFERENCISTAS</th>'+ 
								   '</tr>'+
								   '<tr>'+
									'<th>TELEVENDEDOR</th>'+
									'<th>TIEMPO AL AIRE TOTAL</th>'+ 
									'<th>% CUMPLIMIENTO AIRE</th>'+ 
									'<th># MARCADOS</th>'+ 
									'<th># MARCADOS TOTAL</th>'+ 
									'<th># TIEMPO RECIBIDAS</th>'+ 
									'<th># LLAMADAS RECIBIDAS</th>'+ 
									'<th># LLAMADAS TOTAL</th>'+ 
								   '</tr>'+
								  '</thead>'+
								  '<tbody>'+
									detalle+
								  '<tr>'+
									'<td align="center">--TOTALES--</td>'+
 									'<td>'+formatNum(tot_min)+'</td>'+
 								   '</tr>'+
								  '</tbody>'+
								  '</table>';
		
 			 $("#Info2").html(tabla1);
		  }else{ 
			 //swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}

function Consultar3(){
    var oficina = $("#Oficina").val(); 
	
	// Calcular tiempo reglamentario total basado en el rango de fechas
	var fechaInicio = moment($("#fhIni").val());
	var fechaFin = moment($("#fhFin").val());
	var tiempo_reglamentario_total = 0;
	
	console.log('===== CÁLCULO TIEMPO REGLAMENTARIO TOTAL (CARTERA) =====');
	console.log('Fecha inicio:', fechaInicio.format('YYYY-MM-DD'));
	console.log('Fecha fin:', fechaFin.format('YYYY-MM-DD'));
	
	// Iterar por cada día del rango
	var fechaActual = fechaInicio.clone();
	while (fechaActual.isSameOrBefore(fechaFin)) {
		var diaSemana = fechaActual.day(); // 0=Domingo, 6=Sábado
		var nombreDia = fechaActual.format('dddd');
		
		// Verificar si es festivo
		if (esFestivo(fechaActual)) {
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(FESTIVO): +0 min');
		} else if (diaSemana === 6) { // Sábado
			tiempo_reglamentario_total += 270;
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(Sábado): +270 min');
		} else if (diaSemana >= 1 && diaSemana <= 5) { // Lunes a Viernes
			tiempo_reglamentario_total += 450;
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, ': +450 min');
		} else { // Domingo
			console.log(fechaActual.format('YYYY-MM-DD'), '-', nombreDia, '(Domingo): +0 min');
		}
		
		fechaActual.add(1, 'days');
	}
	
	console.log('Tiempo reglamentario total del período:', tiempo_reglamentario_total, 'minutos');
	console.log('=========================================================');
	
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		},
		data: {
			op   : "periodico_tiempo_aire3",
			oficina  : oficina,
			fhIni : $("#fhIni").val(),
			fhFin  :  $("#fhFin").val()
		},
		async:false,
		success: function(data){
			console.log(data)
			//alert(data);
		   var detalle = '';
 		   var tot_min = 0;
			var tiempo_reglamentario= tiempo_reglamentario_total; // Usar el tiempo calculado para todo el período
 		  if(data!='' && data!=null){ 
			  var pluginArrayArg = new Array();
 		     for(var i=0; i<=data.length-1; i++){
				 var suma=0;
				 var suma_to=0;
				 suma=(parseFloat(data[i].tiempo_aire)+parseFloat(data[i].tiempo_recibidas))
				 suma_to = parseInt(data[i].llamadas)+parseInt(data[i].total_recibidas);
				 
				 console.log(suma_to);
				 
 				 detalle +='<tr>'+
				           '<td>'+data[i].clid.replace('"', '').replace('"','')+'</td>'+
 						   '<td>'+parseFloat(suma)+'</td>'+ 
 						   '<td>'+redondearDecimales((parseFloat(suma)/parseFloat(tiempo_reglamentario))*100,2)+'%</td>'+ 
 						   '<td>'+data[i].numeros_marcados+'</td>'+ 
 						   '<td>'+data[i].llamadas+'</td>'+ 
 						   '<td>'+data[i].tiempo_recibidas+'</td>'+ 
 						   '<td>'+data[i].total_recibidas+'</td>'+ 
 						   '<td>'+suma_to+'</td>'+ 
 						  '</tr>';	
				tot_min +=	parseFloat(suma);
					
				 
				 //grafica de pastel 
					
					var dato = new Object();
					dato.name = data[i].clid.replace('"', '').replace('"',''); 
					dato.y    = redondearDecimales((parseFloat(data[i].tiempo_aire)/parseFloat(tiempo_reglamentario))*100,2);
				 
				 console.log(redondearDecimales((parseFloat(data[i].tiempo_aire)/parseFloat(tiempo_reglamentario))*100,2))
					dato.drilldown   = null;
				 
                     
					pluginArrayArg.push(dato); 
					//----------------------------------------------------------
					///fin de grafica de pastel				
 		     }
			  
					//----------------------------------------------------------
					var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
					console.log(JSON.stringify(pluginArrayArg));
					Grafica3(jsonArray);
			   var tabla1 = '<table class="form" align="center" width="100%">'+
								  '<thead>'+
								   '<tr>'+
									'<th colspan="6">TIEMPO AL AIRE EN VIVO - CARTERA</th>'+ 
								   '</tr>'+
								   '<tr>'+
									'<th>TELEVENDEDOR</th>'+
									'<th>TIEMPO AL AIRE TOTAL</th>'+ 
									'<th>% CUMPLIMIENTO AIRE</th>'+ 
									'<th># MARCADOS</th>'+ 
									'<th># MARCADOS TOTAL</th>'+ 
									'<th># TIEMPO RECIBIDAS</th>'+ 
									'<th># LLAMADAS RECIBIDAS</th>'+ 
									'<th># LLAMADAS TOTAL</th>'+ 
								   '</tr>'+
								  '</thead>'+
								  '<tbody>'+
									detalle+
								  '<tr>'+
									'<td align="center">--TOTALES--</td>'+
 									'<td>'+formatNum(tot_min)+'</td>'+
 								   '</tr>'+
								  '</tbody>'+
								  '</table>';
		
 			 $("#Info3").html(tabla1);
		  }else{ 
			 //swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}




function Grafica(jsonArray){

 Highcharts.chart('container', {
    chart: { 
        type: 'column'
    },
    title: {
        text: 'TIEMPO AL AIRE EN VIVO - TELEVENTAS'
    },
    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> del total<br/>'
    },
    xAxis: {
        type: 'category'
    },
    yAxis: {
        title: {
            text: 'Cumplimiento de tiempo al aire por televendedor hoy'
        }

    },
    accessibility: {
        announceNewData: {
            enabled: true
        }
    },
    plotOptions: {
        series: {
            borderWidth: 0,
            dataLabels: {
                enabled: true,
                format: '{y}%'
            }  
        }
    },
    series: [{
        name: 'Televendedores',
        colorByPoint: true,
        data: jsonArray
    }]
});

}

function Grafica2(jsonArray){

 Highcharts.chart('container2', {
    chart: { 
        type: 'column'
    },
    title: {
        text: 'TIEMPO AL AIRE EN VIVO - TRANSFERENCISTA'
    },
    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> del total<br/>'
    },
    xAxis: {
        type: 'category'
    },
    yAxis: {
        title: {
            text: 'Cumplimiento de tiempo al aire por transferencistas hoy'
        }

    },
    accessibility: {
        announceNewData: {
            enabled: true
        }
    },
    plotOptions: {
        series: {
            borderWidth: 0,
            dataLabels: {
                enabled: true,
                format: '{y}%'
            }  
        }
    },
    series: [{
        name: 'TRANSFERECISTAS',
        colorByPoint: true,
        data: jsonArray
    }]
});

}

function Grafica3(jsonArray){

 Highcharts.chart('container3', {
    chart: { 
        type: 'column'
    },
    title: {
        text: 'TIEMPO AL AIRE EN VIVO - CARTERA'
    },
    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> del total<br/>'
    },
    xAxis: {
        type: 'category'
    },
    yAxis: {
        title: {
            text: 'Cumplimiento de tiempo al aire por cartera hoy'
        }

    },
    accessibility: {
        announceNewData: {
            enabled: true
        }
    },
    plotOptions: {
        series: {
            borderWidth: 0,
            dataLabels: {
                enabled: true,
                format: '{y}%'
            }  
        }
    },
    series: [{
        name: 'CARTERA',
        colorByPoint: true,
        data: jsonArray
    }]
});

}

function Consolidado_tiempo_aire(){
   Limpiar();
   var ofi = $("#Ofi").val(); 
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		},
		data: {
			op   : "Consolidado_tiempo_aire",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val(),
			ext  : $("#ext").val(),
			ofi  : ofi
		},
		async:false,
		success: function(data){//alert(data);
		    var contestada = 0;
		   var no_contestada = 0;
		   var fallida = 0;
		   var ocupado = 0;
		   var total   = 0;
		   var tot_seg = 0;
		   var tot_min = 0;			

			  var tabla ='<table class="form" align="center" width="100%">'+
								   '<thead>'+
								   '<tr>'+
									'<th colspan="4">TOTAL TIEMPO AL AIRE TELEVENTAS</th>'+ 
								   '</tr>'+
                                    '<tr>'+
									'<th>EXT</th>'+
									'<th>NOMBRE</th>'+
									'<th>TIEMPO</th>'+
									'<th>ESTADO</th>'+
								   '</tr>'+
								  '</thead>'+
								  '<tbody>';
            if(data!='' && data!=null){ 
             for(var i=0; i<=data.length-1; i++){
				  var detalle = '';
				 switch(data[i].disposition){
			       case 'CONTESTADA':{contestada++;}break;
				   case 'OCUPADO':{ocupado++;}break;
				   case 'FALLIDA':{fallida++;}break;
				   case 'NO CONTESTADO':{no_contestada++;}break;
				 }
 				 tabla +='<tr>'+
				           '<td>'+data[i].src+'</td>'+
						   '<td>'+data[i].nombre+'</td>'+
						   '<td>'+data[i].duracion_min+'</td>'+
						   '<td>'+data[i].disposition+'</td>'+
						  '</tr>';	 
 		     }
								  tabla += '</tbody>'+
								  '</table>';
			 
		
			 $("#consolidar_todo").html(tabla);
                consolidado_salientes();
                Consolidado_entrantes();
  		  }else{
		     $("#container").html('');
			 $("#detalle").html('');
			 $("#consolidar_todo").html('');
              
			 //$("#Info2").html('');
			 swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}   

function Consolidado_entrantes(){
   Limpiar();
   var ofi = $("#Ofi").val(); 
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json", 
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		},
		data: {
			op   : "Consolidado_entrantes",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val() ,
            ofi  : ofi
 		},
		async:false,
		success: function(data){//alert(data);
		   var contestada = 0;
		   var no_contestada = 0;
		   var fallida = 0;
		   var ocupado = 0;
		   var total   = 0;
		   var tot_seg = 0;
		   var tot_min = 0;			

			  var tabla ='<table class="form" align="center" width="100%">'+
								   '<thead>'+
								   '<tr>'+
									'<th colspan="4">CONSOLIDADO LLAMADAS ENTRANTES</th>'+ 
								   '</tr>'+
                                    '<tr>'+
									'<th>EXT</th>'+
									'<th>NOMBRE</th>'+
									'<th>TIEMPO</th>'+
									'<th>ESTADO</th>'+
								   '</tr>'+
								  '</thead>'+
								  '<tbody>';
            if(data!='' && data!=null){ 
             for(var i=0; i<=data.length-1; i++){
				  var detalle = '';
				 switch(data[i].disposition){
			       case 'CONTESTADA':{contestada++;}break;
				   case 'OCUPADO':{ocupado++;}break;
				   case 'FALLIDA':{fallida++;}break;
				   case 'NO CONTESTADO':{no_contestada++;}break;
				 }
 				 tabla +='<tr>'+
				           '<td>'+data[i].src+'</td>'+
						   '<td>'+data[i].nombre+'</td>'+
						   '<td>'+data[i].duracion_min+'</td>'+
						   '<td>'+data[i].disposition+'</td>'+
						  '</tr>';	 
 		     }
								  tabla += '</tbody>'+
								  '</table>';
			 

			 $("#consolidado_entrantes").html(tabla);
                consolidado_salientes();
                
 		  }else{
		     $("#container").html('');
			 $("#detalle").html('');
			 $("#consolidado_entrantes").html('');
			 //$("#Info2").html('');
			 swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}


function consolidado_salientes(){
   Limpiar();
   var ofi = $("#Ofi").val(); 
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json", 
		error: function(OBJ, ERROR, JQERROR){
		 console.log(JQERROR);
		},
		beforeSend: function(){
		},
		data: {
			op   : "Consolidado_entrantes",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val() ,
            ofi  : ofi
 		},
		async:false,
		success: function(data){//alert(data);
		   var contestada = 0;
		   var no_contestada = 0;
		   var fallida = 0;
		   var ocupado = 0;
		   var total   = 0;
		   var tot_seg = 0;
		   var tot_min = 0;			

			  var tabla ='<table class="form" align="center" width="100%">'+
								   '<thead>'+
								   '<tr>'+
									'<th colspan="4">CONSOLIDADO LLAMADAS SALIENTES</th>'+ 
								   '</tr>'+
                                    '<tr>'+
									'<th>EXT</th>'+
									'<th>NOMBRE</th>'+
									'<th>TIEMPO</th>'+
									'<th>ESTADO</th>'+
								   '</tr>'+
								  '</thead>'+
								  '<tbody>';
            if(data!='' && data!=null){ 
             for(var i=0; i<=data.length-1; i++){

				  var detalle = '';
				 switch(data[i].disposition){
			       case 'CONTESTADA':{contestada++;}break;
				   case 'OCUPADO':{ocupado++;}break;
				   case 'FALLIDA':{fallida++;}break;
				   case 'NO CONTESTADO':{no_contestada++;}break;
				 }
 				 tabla +='<tr>'+
				           '<td>'+data[i].src+'</td>'+
						   '<td>'+data[i].nombre+'</td>'+
						   '<td>'+data[i].duracion_min+'</td>'+
						   '<td>'+data[i].disposition+'</td>'+
						  '</tr>';	 
 		     }
								  tabla += '</tbody>'+
								  '</table>';
			 

			 $("#consolidado_salientes").html(tabla);
 		  }else{
		     $("#container").html('');
			 $("#detalle").html('');
			 $("#consolidado_salientes").html('');
			 //$("#Info2").html('');
			 swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}