// JavaScript Document
$(function(){
 $("#FhFin,#FhIni").datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100});
 $("#FhFin,#FhIni").val(FechaActualAmd());
 switch ($.trim($("#org").val())){
  case "1000":
	  op='<option value="1100">Montería</option>'+
		 '<option value="1200">Cartagena</option>';
	  $("#Ofi").html(op);
  break;
  case "2000":
	  op='<option value="2100">Medellín</option>'+
	  '<option value="2200">Bogotá</option>'+
	  '<option value="2300">Cali </option>'+
	  '<option value="2400">Barranquilla </option>';
	  $("#Ofi").html(op);	 
  break;
 }	 
 }); 



function Tiempo_al_aire_total(){
//   /Limpiar(); 
   var ofi = $("#Ofi").val(); 
   var grupos = $("#grupos").val(); 
   $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		},
		data: {
			op   : "Tiempo_al_aire_total",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val(),
 			ofi  : ofi,
 			grupos  : grupos
		},
		async:false,
		success: function(data){//alert(data);
			console.log(data)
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
									'<th colspan="4">TOTAL TIEMPO AL AIRE TOTAL</th>'+ 
								   '</tr>'+
                                    '<tr>'+
									'<th>EXT</th>'+
									'<th>NOMBRE</th>'+
									'<th>TIEMPO</th>'+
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
						   '<td>'+Math.round(data[i].dura/60)+'</td>'+
 						  '</tr>';	 
                tot_min+=parseInt(data[i].dura);

 		     }
								  tabla += '<tr><td colspan="2">TOTAL</td><td>'+Math.round(tot_min/60)+'</td></tr></tbody>'+
								  '</table>';
			 
		
			 $("#container").html(tabla);
  		  }else{
		     $("#container").html('');
			 $("#detalle").html('');
               
			 //$("#Info2").html('');
			 swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}   


function Tiempo_al_aire_total_detalle(){
//   /Limpiar();
   var ofi = $("#Ofi").val();    
   var grupos = $("#grupos").val(); 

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
			op   : "Tiempo_al_aire_total_detalle",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val(),
 			ofi  : ofi,
 			grupos  : grupos
		},
		async:false,
		success: function(data){//alert(data);
			console.log(data)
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
									'<th colspan="4">DETALLE TIEMPO AL AIRE </th>'+ 
								   '</tr>'+
                                    '<tr>'+
									'<th>EXT</th>'+
									'<th>NOMBRE</th>'+
									'<th>TIEMPO</th>'+
									'<th>TIPO</th>'+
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
						   '<td>'+Math.round(data[i].dura/60)+'</td>'+
						   '<td>'+data[i].estado+'</td>'+
 						  '</tr>';	 
 		     tot_min+=parseInt(data[i].dura);}
								 
								  tabla += '<tr><td colspan="2">TOTAL</td><td>'+Math.round(tot_min/60)+'</td></tr></tbody>'+
								  '</table>';
			 
		
			 $("#container").html(tabla);
  		  }else{
		     $("#container").html('');
			 $("#detalle").html('');
               
			 //$("#Info2").html('');
			 swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
    }).always(function(data){
		console.log(data);
	});

}   


function ConsultarLlamadasGrupos(){

 var grplist = $("#grupos").val();
 var data    = grplist.split('-');
 var cadena  = '';
 for(var i=0; i<=data.length-1; i++){
    cadena+= data[i]+',';
 }
 //alert(cadena);
 //return false;
 var ofi = $("#Ofi").val();
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		//  $("#Result").html('<div class="loader"></div>');
		},
		data: {
			op   : "grupo_llamada",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val(),
			tipo : $("#tipo").val(),
			ext  : cadena,
			ofi  : ofi
		},
		async:false,
		success: function(data){
			//alert(data);
		//	return false;
		   var contestada = 0;
		   var no_contestada = 0;
		   var fallida = 0;
		   var ocupado = 0;
		   var total   = 0;
		   var tot_seg = 0;
		   var tot_min = 0;
		  if(data!='' && data!=null){ 
			 var detalle = '';
		     for(var i=0; i<=data.length-1; i++){
				 
				 switch(data[i].disposition){
			       case 'CONTESTADA':{contestada++;}break;
				   case 'OCUPADO':{ocupado++;}break;
				   case 'FALLIDA':{fallida++;}break;
				   case 'NO CONTESTADO':{no_contestada++;}break;
				 }
				 total++;
				 detalle +='<tr>'+
				           '<td>'+data[i].clid+'</td>'+
						   '<td>'+data[i].dst+'</td>'+
						   '<td>'+data[i].duracion_seg+'</td>'+
						   '<td>'+data[i].duracion_min+'</td>'+
						   '<td>'+data[i].fecha_inicial+'</td>'+
						   '<td>'+data[i].fecha_final+'</td>'+
						   '<td>'+data[i].disposition+'</td>'+
						  '</tr>';	
				tot_min +=	parseInt(data[i].duracion_min);
				tot_seg +=	parseInt(data[i].duracion_seg);				   
		     }
			  var tabla1 ='<table class="form" align="center" width="100%">'+
								   '<thead>'+
								   '<tr>'+
									'<th>CONTESTADAS</th>'+
									'<th>OCUPADAS</th>'+
									'<th>NO CONTESTADAS</th>'+
									'<th>TOTAL</th>'+
								   '</tr>'+
								  '</thead>'+
								  '<tbody>'+
									'<tr>'+
									  '<td align="center">'+contestada+'</td>'+
									  '<td align="center">'+ocupado+'</td>'+
									  '<td align="center">'+no_contestada+'</td>'+
									  '<td align="center">'+total+'</td>'+
									'</tr>'+
								   '</tbody>'+
								  '</table>';
			//grafica de pastel 
			var pluginArrayArg = new Array();
			var dato = new Object();
			dato.name = 'CONTESTADAS'; 
			dato.y    = contestada;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'OCUPADAS'; 
			dato.y    = ocupado;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'NO_CONTESTADAS'; 
			dato.y    = no_contestada;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
			//alert(JSON.stringify(pluginArrayArg));
			Grafica(jsonArray);
			//----------------------------------------------------------
			///fin de grafica de pastel					 
			var tabla2 = '<table class="form" align="center" width="100%">'+
								  '<thead>'+
								   '<tr>'+
									'<th>Emisor</th>'+
									'<th>Receptor</th>'+
									'<th>Duracion (Seg)</th>'+
									'<th>Duracion (Min)</th>'+
									'<th>Inicio Llamada</th>'+
									'<th>Fin Llamada</th>'+
									'<th>Estado</th>'+
								   '</tr>'+
								  '</thead>'+
								  '<tbody>'+
								  '<tr>'+
									'<td align="center" colspan="2">--TOTALES--</td>'+
									'<td>'+formatNum(tot_seg)+'</td>'+
									'<td>'+formatNum(tot_min)+'</td>'+
									'<td align="center" colspan="3">--</td>'+
								   '</tr>'+
									detalle+
								  '</tbody>'+
								  '</table>';
			 $("#detalle").html(tabla1);
			 $("#Info2").html(tabla2);
		  }else{
		     $("#container").html('');
			 $("#detalle").html('');
			 $("#Info2").html('');
			 swal('Ops','No existen datos para las condiciones seleccionadas!','error');
		  }
		
				  
		}
 });
}
function Grafica(jsonArray){

 Highcharts.chart('container', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'CONSOLIDADO DE LLAMADAS'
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