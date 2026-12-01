// JavaScript Document
$(document).ready(function(e) {
//carga de funciones	
$("#almacen").html(Almacenes($("#oficina").val()));
 Monitor_surtido();
 setInterval(function() {
    Monitor_surtido();
}, 30000);
});


function Monitor_surtido(){
	$.ajax({
		 type: "POST",
		 encoding:"UTF-8",
		 url: "../models/MonitorStockMinimoUbicaciones.php",
		 dataType: "json",
		 error: function(OBJ, ERROR, JQERROR){
		  alert(JQERROR);
		 },
		 data: {
			 op   : "Monitor_stock_minimo" ,
			 almacen : $("#almacen").val() 

		 },
		 async:false,
		 success: function(data){
		  console.log(data) 
		  if(data!='' && data !=null){
     	  var tabla = '<table class="table table-striped table-bordered table-hover">'+
		  '<thead  class="h4">'+
			'<tr>'+
			'<td><b>MATERIAL</b></td>'+
			'<td><b>DESCRIPCION</b></td>'+
			'<td><b>LOTE</b></td>'+
			'<td><b>UBICACION</b></td>'+
			'<td><b>STOCK</b></td>'+
			'<td><b>STOCK MIN</b></td>'+
			'<td><b>STOCK VOL</b></td>'+
			'</tr>'+
		  '</thead>'+
		  '<tbody id="td_body">';		 
		  for(var i=0; i<=data.length-1; i++)
		  {
			tabla+= '<tr class="intermitente">'+
						'<td><b class="h5">'+data[i].MATERIAL+'</b></td>'+
						'<td><b class="h5">'+data[i].DESCRIPCION+'</b></td>'+
						'<td><b class="h5">'+data[i].LOTE+'</b></td>'+
						'<td><b class="h5">'+data[i].UBICACION+'</b></td>'+
						'<td><b class="h5">'+parseInt(data[i].STOCK_ACTUAL)+'</b></td>'+
						'<td><b class="h5">'+parseInt(data[i].STOCK_MINIMO)+'</b></td>'+
						'<td><b class="h5">'+parseInt(data[i].STOCK_VOL)+'</b></td>'+  
						'</tr>'; 
		  }
		  tabla+= '</tbody>'+'</table>';
		  $("#informe").html(tabla);
		} 
		else{
		$("#informe").html('<div class="alert alert-danger" role="alert">'+
								   '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
								   '<span class="sr-only">Error:</span>SIN RESULTADOS '+									                                        '</div>');
	 }
	 }
	 }).fail(function(data){
		 console.log(data);
	 });
 }
 