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
	  '<option value="2300">Cali</option>';
	  $("#Ofi").html(op);	 
  break;
 }	
});
function ConsumoMin(){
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
			op   : "consumo_min",
			fh1  : $("#FhIni").val(),
			fh2  : $("#FhFin").val(),
			ofi  : ofi
		},
		async:false,
		success: function(data){//alert(data); return false;
			 var fijo  = 0;
			 var tigo  = 0;
			 var uff   = 0;
			 var virgin   = 0;
			 var claro = 0;
			 var movis = 0;
			 var detalle ='';
		    for(var i=0; i<=data.length-1; i++){
			  detalle+='<tr>'+
				          '<td>'+data[i].src+'</td>'+
						  '<td>'+(data[i].clid.replace('"','')).replace('"','')+'</td>'+
						  '<td>'+data[i].fijo+'</td>'+
						  '<td>'+data[i].tigo+'</td>'+
						  '<td>'+data[i].uff+'</td>'+
						  '<td>'+data[i].virgin+'</td>'+
						  '<td>'+data[i].claro+'</td>'+
						  '<td>'+data[i].movistar+'</td>'+
						'</tr>'; //alert(fijo);
			    fijo+=parseInt(data[i].fijo); 
				tigo+=parseInt(data[i].tigo); 
				uff+=parseInt(data[i].uff);
				virgin+=parseInt(data[i].virgin); 
				claro+=parseInt(data[i].claro); 
				movis+=parseInt(data[i].movistar);  
				  
		    }
			//grafica de pastel 
			var pluginArrayArg = new Array();
			var dato = new Object();
			dato.name = 'FIJO'; 
			dato.y    = fijo;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'TIGO'; 
			dato.y    = tigo;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'UFF'; 
			dato.y    =  uff;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'VIRGIN'; 
			dato.y    =  virgin;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'CLARO'; 
			dato.y    =  claro;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var dato = new Object();
			dato.name = 'MOVISTAR'; 
			dato.y    =  movis;
			pluginArrayArg.push(dato);
			//----------------------------------------------------------
			var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
			//alert(JSON.stringify(pluginArrayArg));
			Grafica(jsonArray);
			var tabla ='<table class="form" align="center">'+
			             '<thead>'+
						   '<tr>'+
						     '<th>EXT</th>'+
							 '<th>DESCRIPCION</th>'+
							 '<th>FIJO</th>'+
							 '<th>TIGO</th>'+
							 '<th>UFF</th>'+
							 '<th>VIRGIN</th>'+
							 '<th>CLARO</th>'+
							 '<th>MOVISTAR</th>'+
						   '</tr>'+
						  '</thead>'+
						  '<tbody>'+
						  '<tr>'+
						     '<td colspan="2" align="center">-TOTALES-</td>'+
							 '<td>'+fijo+'</td>'+
							 '<td>'+tigo+'</td>'+
							 '<td>'+uff+'</td>'+
							 '<td>'+virgin+'</td>'+
							 '<td>'+claro+'</td>'+
							 '<td>'+movis+'</td>'+
						   '</tr>'+
						   detalle+
			              '</tbody>'+
			            '</table>';
			$("#Result").html(tabla);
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
        text: 'CONSUMO DE MINUTOS POR OPERADORES'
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