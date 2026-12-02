// JavaScript Document
$(function(){
  carga_anios('ano');
  carga_mes('mes');
  var $option = '';
  $option = OficinasVentas('S');
  $("#oficina").html($option);
});
function ConsultarVentas() {
	var chk = 0;
	if($("#chkMeses").is(':checked')){
	  chk = 1;
	}
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptVentasOrganizacion.php",
		async:true,
		dataType: "json",
		beforeSend: function(){
		  $("#dvResult").html(`<div class="alert alert-info">Cargando ... </div>`);
		  toggleDisabled(false)
		},
		data: {
		   op       : 'C_VENTAS',
		   org      : $("#Organizacion").val(),
		   oficina  : $("#oficina").val(),
		   mes      : $("#mes").val(),
		   ano      : $("#ano").val(),
		   chk      : chk 
		},
		success: function(data){ 
		
			//alert(data);
		   toggleDisabled(false)
		   if(data!='' && data !=null){
				
				var detal  = '';
				var cont   = 0;
				var vtotal = 0;
				var pluginArrayArg = new Array();
				
				if(chk == 0){//un solo mes
					for(var i=0; i<=data.length-1; i++){
					 var dato = new Object();
						 dato.name = data[i].BODEGA;
						 dato.y    = Math.round(data[i].P_TOTAL*100)/100;
						 pluginArrayArg.push(dato);
					}
				}else{//todos los meses
						var bodega  = '';
						var data2   = data;
						for(var i=0; i<=data.length-1; i++){
							
						   var dato = new Object();
						   if(bodega!=data[i].BODEGA){
							  dato.name = data[i].BODEGA;
							  var det = new Array();
								for(var j=0; j<=data2.length-1; j++){
								  if(data2[j].BODEGA == data[i].BODEGA){
									det.push(Math.round(data2[j].P_TOTAL*100)/100);
								  }
							   }
							  dato.data = det;
							  pluginArrayArg.push(dato);
						   }
						   bodega = data[i].BODEGA
						}
				}
				
				var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
				
				//alert(JSON.stringify(pluginArrayArg));
				
			    Grafica(chk,jsonArray,'VENTAS POR OFICINAS DE VENTAS','container');
				
				//return false;
				
				for(var i=0; i<=data.length-1; i++){
					detal+='<tr onclick="">'+
							  '<td>'+data[i].MES+'</td>'+
							  '<td>'+data[i].OFICINA_VENTAS+'</td>'+
							  '<td>'+data[i].BODEGA+'</td>'+
							  '<td>'+formatNum(data[i].P_TOTAL,'$')+'</td>'+
							'</tr>';
					vtotal += parseFloat(data[i].P_TOTAL); 
					cont++;
				}
				 var tabla ='<table class="table" width="50%" align="center">'+
							 '<thead>'+
							 '<tr>'+
							   '<th colspan="4">VENTAS POR OFICINA DE VENTAS</th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>CODIGO</th>'+
							   '<th>OFICINA</th>'+
							   '<th>VALOR</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+
							   detal+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th colspan="3">Total</th>'+
							   '<th>'+formatNum(vtotal,'$')+'</th>'+
							  '</tr>'+
							 '</thead>'+
							'</table>';
				$("#dvResult").html(tabla);
			}else{
			    $("#dvResult").html("<h3>No existen registros para las condiciones seleccionadas.</h3>");
			}
		}
	}).fail(function(data){ 
		toggleDisabled(false)
		 $("#dvResult").html(` <div class="alert alert-danger">Se produjo un error</div> `);
	});
}


function toggleDisabled(sw){
	$("input,select,button").prop("disabled",sw)
}

function Cumplimiento_presupuesto_ventas(){ 
    $.ajax({
		type: "POST",
		url: "../models/RptVentasOrganizacion.php",
		async:true,
		dataType: "json",
		beforeSend: function(){
		  $("#dvResult").html(`<div class="alert alert-info">Cargando ... </div>`);
		  toggleDisabled(false)
		},
		data: {
		   op       : 'CUMPLIMIENTO_PRESUPUESTO_VENTAS',
		   org      : $("#Organizacion").val(),
		   oficina  : $("#oficina").val(),
		   mes      : $("#mes").val(),
		   ano      : $("#ano").val() 
		},
		success: function(data){   console.log(data);
								
		   toggleDisabled(false)
		   if(data!='' && data !=null){
				
			var detal  = '';
			var cont   = 0;
			var vtotal1 =0;
			var vtotal2 =0;
			var vtotal2  =0;
			var vtotal3  =0;
			var vtotal4  =0;
			var vtotal5 =0;
			var vtotal6 =0;
			var vtotal7 = 0;
			   var vtotal8 = 0;
			var deberia_llevar = 0;
			var estado ='';
			var pluginArrayArg = new Array();
			const timeElapsed = Date.now();
			const today = new Date(timeElapsed);
			
			var tabla_v ='<table class="table" width="50%" align="center">'+
			'<thead>'+ 
			'<tr>'+
			 '<th>MES:</th>'+
			 '<th>'+$("#mes").val()+ ' - '+$("#ano").val()+'</th>'+
			 '<th>FECHA ACTUAL</th>'+
			 '<th>'+today.toDateString()+'</th>'+
			 '<th>FECHA INICIAL</th>'+
			 '<th>'+data[0].ini_mes+'</th>'+
			 '<th>FECHA FINAL</th>'+
			 '<th>'+data[0].fin_mes+'</th>'+
			'</tr>'+
			'<tr>'+
			 '<th>DOMINGOS:</th>'+
			 '<th>'+data[0].domingos+'</th>'+
			 '<th>FESTIVOS:/</th>'+
			 '<th>'+data[0].festivos+'</th>'+
			 '<th>DIAS HABILES</th>'+
			 '<th>'+data[0].dias_habiles_mes+'</th>'+
			 '<th>DIAS HABILES TRANSCURRIDOS</th>'+
			 '<th>'+data[0].dias_habiles_hoy+'</th>'+
			'</tr>'+
			'<tr>'+
			 '<th>DIAS TOTALES MES:</th>'+
			 '<th>'+data[0].dias_mes+'</th>'+
			 '<th colspan="6">&nbsp;</th>'+
			'</tr>'+
			'</thead>'+  
		   '</table>';
			
			for(var i=0; i<=data.length-1; i++){
				deberia_llevar=(data[i].PRESUPUESTO_VENTA/data[i].dias_habiles_mes)*data[i].dias_habiles_hoy;
				
				vtotal1 += parseFloat(data[i].PRESUPUESTO_VENTA); 
				vtotal2 += parseFloat(data[i].c_ventas); 
				vtotal3 += (((data[i].c_ventas/data[i].PRESUPUESTO_VENTA))*100); 
				vtotal4 += Math.round(deberia_llevar); 
				vtotal5 += deberia_llevar/data[i].PRESUPUESTO_VENTA; 
				vtotal6 += data[i].c_ventas-deberia_llevar; 
				vtotal7 += ((data[i].c_ventas/deberia_llevar)-1); 
				
				vtotal8 +=Math.round(data[i].c_ventas-deberia_llevar);

				if((data[i].PRESUPUESTO_VENTA-data[i].c_ventas)<0){estado="CUMPLE";}else {estado="DEFICIT";}
				detal+='<tr onclick="">'+
						  '<td>'+data[i].sede+'</td>'+
						  '<td>'+formatNum(data[i].PRESUPUESTO_VENTA,'$')+'</td>'+
						  '<td>'+formatNum(data[i].c_ventas,'$')+'</td>'+
						  '<td>'+parseFloat((((data[i].c_ventas/data[i].PRESUPUESTO_VENTA))*100)).toFixed(2)+'%</td>'+
						  '<td>'+formatNum(Math.round(deberia_llevar) ,'$')+'</td>'+ 
						  '<td>'+parseFloat((((deberia_llevar/data[i].PRESUPUESTO_VENTA))*100)).toFixed(2)+'%</td>'+ 
						  '<td>'+formatNum(Math.round(data[i].c_ventas-deberia_llevar),'$')+'</td>'+ 
						  '<td>'+parseFloat(((Math.round(data[i].c_ventas)/Math.round(deberia_llevar))-1)*100).toFixed(2)+'%</td>'+ 
						  '<td>'+estado+'</td>'+
						  '</tr>';
						cont++;
			}
			if((vtotal6)>0){estado="CUMPLE";}else {estado="DEFICIT";}

			 var tabla= tabla_v+'<table class="table" width="50%" align="center">'+
						 '<thead>'+
						 '<tr>'+
						   '<th colspan="9">SEGUIMIENTO CUMPLIMIENTO DE PRESUPUESTO DE VENTAS</th>'+
						  '</tr>'+
						  '<tr>'+
						   '<th>SEDE</th>'+
						   '<th>PRESUPUESTO VENTA</th>'+
						   '<th>VENTA</th>'+
						   '<th>% CUMP</th>'+
						   '<th colspan="2">DEBERIAMOS LLEVAR</th>'+
						   '<th colspan="2">DIFERENCIA VS DEBERIAMOS LLEVAR</th>'+
						   '<th>ESTADO</th>'+
						  '</tr>'+
						 '</thead>'+ 
						 '<tbody>'+
						   detal+
						 '</tbody>'+
						 '<thead>'+
						  '<tr>'+
						   '<th >Total</th>'+
						   '<th>'+formatNum(vtotal1,'$')+'</th>'+
						   '<th>'+formatNum(vtotal2,'$')+'</th>'+
						   '<th>'+formatNum(parseFloat((vtotal2/vtotal1)*100).toFixed(2),'')+'%</th>'+
						   '<th>'+formatNum(vtotal4,'$')+'</th>'+
						   '<th>'+'</th>'+  
						   '<th>'+formatNum(Math.round(vtotal8),'$')+'</th>'+
						   '<th>'+formatNum(parseFloat((vtotal7/data.length)*100).toFixed(2),'')+'%</th>'+
						   '<th>'+estado+'</th>'+
						  '</tr>'+
						 '</thead>'+
						'</table>';
			$("#dvResult").html(tabla);

			/***PARTE 2 */
			var detal  = '';
			var cont   = 0;
			var vtotal1 =0;
			var vtotal2 =0;
			var vtotal2  =0;
			var vtotal3  =0;
			var vtotal4  =0;
			var vtotal5 =0;
			var vtotal6 =0;
			var vtotal7 = 0;
			var deberia_llevar = 0;
			var estado ='';
			var pluginArrayArg = new Array();
			
			 
			
			for(var i=0; i<=data.length-1; i++){
				deberia_llevar=(data[i].PRESUPUESTO_VENTA/data[i].dias_habiles_mes)*data[i].dias_habiles_hoy;
				
				vtotal1 += parseFloat(data[i].PRESUPUESTO_VENTA); 
				vtotal2 += parseFloat(data[i].c_ventas); 
				vtotal3 += (data[i].c_ventas/data[i].dias_habiles_hoy); 
				vtotal4 += (data[i].c_ventas/data[i].dias_habiles_hoy)*data[i].dias_habiles_mes; 
				vtotal5 += parseFloat(((data[i].c_ventas/data[i].dias_habiles_hoy)*data[i].dias_habiles_mes)/data[i].PRESUPUESTO_VENTA*100);  

				if((data[i].PRESUPUESTO_VENTA-data[i].c_ventas)<0){estado="CUMPLIO";}else {estado="DEFICIT";}
				detal+='<tr onclick="">'+
						  '<td>'+data[i].sede+'</td>'+
						  '<td>'+formatNum(data[i].PRESUPUESTO_VENTA,'$')+'</td>'+
						  '<td>'+formatNum(data[i].c_ventas,'$')+'</td>'+
						  '<td>'+formatNum(Math.round((data[i].c_ventas/data[i].dias_habiles_hoy)),'$')+'</td>'+
						  '<td>'+formatNum(Math.round((data[i].c_ventas/data[i].dias_habiles_hoy)*data[i].dias_habiles_mes),'$')+'</td>'+ 
						  '<td>'+parseFloat((((data[i].c_ventas/data[i].dias_habiles_hoy)*data[i].dias_habiles_mes)/data[i].PRESUPUESTO_VENTA)*100).toFixed(2)+'%</td>'+  
						  '</tr>';
						cont++;
			}
			if((vtotal6)<0){estado="CUMPLIO";}else {estado="DEFICIT";}

			 var tabla ='<table class="table" width="50%" align="center">'+
						 '<thead>'+
						 '<tr>'+
						   '<th colspan="9">PROYECCION DE CUMPLIMIENTO DE PRESUPUESTO DE VENTAS SEGUN PROMEDIO</th>'+
						  '</tr>'+
						  '<tr>'+
						   '<th>SEDE</th>'+
						   '<th>PRESUPUESTO</th>'+
						   '<th>EJECUTADO</th>'+
						   '<th>PROMEDIO DIA</th>'+
						   '<th>CUMPL PROYECTADO</th>'+
						   '<th>% CUMPL</th>'+
						  '</tr>'+
						 '</thead>'+ 
						 '<tbody>'+
						   detal+
						 '</tbody>'+
						 '<thead>'+
						  '<tr>'+
						   '<th >Total</th>'+
						   '<th>'+formatNum(vtotal1,'$')+'</th>'+
						   '<th>'+formatNum(vtotal2,'$')+'</th>'+
						   '<th>'+formatNum(Math.round(vtotal3 ),'$')+'</th>'+
						   '<th>'+formatNum(Math.round(vtotal4),'$')+'</th>'+ 
						   '<th>'+formatNum(parseFloat(vtotal5/data.length).toFixed(2),'')+'%</th>'+
 						  '</tr>'+
						 '</thead>'+
						'</table>';
			$("#dvResult2").html(tabla);

			/***PARTE 3 */
			var detal  = '';
			var cont   = 0;
			var vtotal1 =0;
			var vtotal2 =0;
			var vtotal2  =0;
			var vtotal3  =0;
			var vtotal4  =0;
			var vtotal5 =0;
			var vtotal6 =0;
			var vtotal7 = 0;
			var deberia_llevar = 0;
			var estado ='';
			var pluginArrayArg = new Array();
			
			var dia_faltantes=0;
			var suma_promedios=0;
			for(var i=0; i<=data.length-1; i++){
				deberia_llevar=(data[i].PRESUPUESTO_VENTA/data[i].dias_habiles_mes)*data[i].dias_habiles_hoy;
			    dia_faltantes=Math.round(data[0].dias_habiles_mes-data[0].dias_habiles_hoy);

				vtotal1 += parseFloat(data[i].PRESUPUESTO_VENTA); 
				vtotal2 += parseFloat(data[i].c_ventas); 
				vtotal3 +=  (((data[i].PRESUPUESTO_VENTA-data[i].c_ventas))/dia_faltantes); 
				vtotal4 += ((data[i].c_ventas/data[i].dias_habiles_hoy)*data[i].dias_habiles_mes).toFixed(2); 
				vtotal5  = Math.round(data[i].dias_habiles_mes-data[i].dias_habiles_hoy);  
				//alert(data[i].qwerty)
				if((data[i].PRESUPUESTO_VENTA-data[i].c_ventas)<0){estado="CUMPLIO";}else {estado="DEFICIT";}
				detal+='<tr onclick="">'+
						  '<td>'+data[i].sede+'</td>'+
						  '<td>'+formatNum(data[i].PRESUPUESTO_VENTA,'$')+'</td>'+
						  '<td>'+formatNum(data[i].c_ventas,'$')+'</td>'+
						  '<td>'+formatNum(Math.round(((data[i].PRESUPUESTO_VENTA-data[i].c_ventas))/dia_faltantes),'$')+'</td>'+
						  '<td>'+formatNum(data[i].PRESUPUESTO_VENTA,'$')+'</td>'+
						  '<td>100%</td>'+  
						  '</tr>';
						cont++;
			}
			if((vtotal6)<0){estado="CUMPLIO";}else {estado="DEFICIT";}

			 var tabla ='<table class="table" width="50%" align="center">'+
						 '<thead>'+
						 '<tr>'+
						   '<th colspan="9">PROYECCION DIARIA PARA CUMPLIR PRESUPUESTO DE VENTAS AL 100%</th>'+
						  '</tr>'+
						  '<tr>'+
						   '<th>SEDE</th>'+
						   '<th>PRESUPUESTO</th>'+
						   '<th>EJECUTADO</th>'+
						   '<th>FACTOR DIARIO</th>'+
						   '<th>CUMPL PROYECTADO 100%</th>'+
						   '<th>% CUMPL</th>'+
						  '</tr>'+
						 '</thead>'+ 
						 '<tbody>'+
						   detal+
						 '</tbody>'+
						 '<thead>'+
						  '<tr>'+
						   '<th >Total</th>'+
						   '<th>'+formatNum(vtotal1,'$')+'</th>'+
						   '<th>'+formatNum(vtotal2,'$')+'</th>'+
						   '<th>'+formatNum(Math.round(vtotal3),'$')+'</th>'+
						   '<th>'+formatNum(vtotal1,'$')+'</th>'+
						   '<th>100%</th>'+
 						  '</tr>'+
						 '</thead>'+
						'</table>';
			$("#dvResult3").html(tabla);


			}else{
			    $("#dvResult").html("<h3>No existen registros para las condiciones seleccionadas.</h3>");
			}

			
		}
	}).fail(function(data){
		console.error(data)
		toggleDisabled(false)
	});
}

function Grafica(op,jsonArray,titulo,container){
  $("#container").empty(); 
  if(op==1){
	   
		Highcharts.chart('container', {
			chart: {
				type: 'line'
			},
			title: {
				text: 'VENTAS MENSUALES POR OFICINAS'
			},
			subtitle: {
				text: 'COMPORTAMIENTOS'
			},
			xAxis: {
				categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
			},
			yAxis: {
				title: {
					text: 'Valor ventas'
				}
			},
			plotOptions: {
				line: {
					dataLabels: {
						enabled: false
					},
					enableMouseTracking: true
				}
			},
			series: jsonArray
		});
  }else{
	  
	  //'VENTAS POR OFICINA MES '+$("#mes").val()
	  Highcharts.chart('container', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'VENTAS POR OFICINA MES '+$("#mes").val()
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                style: {
                    color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                }
            }
        }
    },
    series: [{
        name: 'Participación',
        colorByPoint: true,
        data: jsonArray
    }]
});
  }
    
}