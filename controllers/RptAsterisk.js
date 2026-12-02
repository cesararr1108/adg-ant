// JavaScript Document
$(function(){
switch ($.trim($("#org").val())){
  case "1000":
	  op='<option value="1100">Montería</option>'+
		 '<option value="1200">Cartagena</option>';
	  $("#Ofi").html(op); 
  break;
  case "2000":
	  op='<option value="2100">Medellín</option>'+
	  '<option value="2200">Bogotá</option>'+ 
	  '<option value="2300">Cali</option>'+
	  '<option value="2400">Barranquilla</option>';
	  $("#Ofi").html(op);	 
  break;
}	 
$("#FhFin,#FhIni").datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100});
 $("#FhFin,#FhIni").val(FechaActualAmd());
 $("#Ofi").change(function(){
   ListarExt(0);	
 })
 ListarExt(0);
 Limpiar();
});
function Limpiar(){
  $("#ResultExt").html('');
  $("#container").html('');
  $("#detalle").html('');
  $("#Info2").html('');
}
function ListarExt(opc){
 var ofi = $("#Ofi").val(); 
 //alert(ofi);
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptAsterisk.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
			op   : "listar_ext",
			ofi:ofi
		},
		async:false,
		success: function(data){//alert(data); return false;
		  if(opc=='0'){
				var option = '<option value="TODAS">TODAS</option>';
				for(var i=0; i<=data.length-1; i++){
				  option += '<option value="'+data[i].ext+'">'+data[i].ext+'-'+data[i].nombre+'</option>'
				}
				$("#ext").html(option);
		  }else{
		    var tabla ='<table class="form" align="center" id="tdExt">'+
			            '<thead>'+
						 '<tr>'+
						   '<th>Extension</th>'+
						   '<th>Nombre</th>'+
						 '</tr>'+
						'</thead>'+
						'<tbody>';
			for(var i=0; i<=data.length-1; i++){
				  tabla +='<tr>'+ 
				            '<td>'+data[i].ext+'</td>'+
							'<td>'+data[i].nombre+'</td>'+
						   '</td>';
			}
			tabla+='</tbody></table>';
			$("#ResultExt").html(tabla);
		    fnExcelReport('tdExt');
		  
		  }
		}
    }).fail(function(data){
		console.log(data);
	});
}

function Consultar(){
   Limpiar();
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
			op   : "fecha_llamada",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val(),
			ext  : $("#ext").val(),
			ofi  : ofi
		},
		async:false,
		success: function(data){
           console.log(data) 
		   var contestada = 0;
		   var no_contestada = 0;
		   var fallida = 0;
		   var ocupado = 0;
		   var total   = 0;
		   var tot_seg = 0;
		   var tot_min = 0;
		   var tot_min_real = 0;
		   var tiempo_x_marcar = 18; 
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
				           '<td>'+data[i].description.replace('"', '').replace('"','')+'</td>'+
						   '<td>'+data[i].dst+'</td>'+
						   '<td>'+(parseFloat(data[i].duracion_seg)+parseFloat(tiempo_x_marcar))+'</td>'+
						   '<td>'+data[i].duracion_min+'</td>'+
						   '<td>'+((parseFloat(data[i].duracion_seg)+parseFloat(tiempo_x_marcar))/60)+'</td>'+
						   '<td>'+data[i].fecha_inicial+'</td>'+
						   '<td>'+data[i].fecha_final+'</td>'+
						   '<td>'+data[i].disposition+'</td>'+
						  '</tr>';	
				tot_min +=	parseFloat(data[i].duracion_min);
 				tot_seg +=	parseFloat(parseFloat(data[i].duracion_seg)+parseFloat(tiempo_x_marcar));				   
		     }
              tot_min_real=tot_seg/60;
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
									'<th>Duracion Real (Min)</th>'+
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
									'<td>'+formatNum(tot_min_real)+'</td>'+
									'<td align="center" colspan="2">--</td>'+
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
    }).always(function(data){
		console.log(data);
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
		 alert(JQERROR);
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
		 alert(JQERROR);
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
		 alert(JQERROR);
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