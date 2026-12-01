// JavaScript Document
$(function() {
 	$("#fecha_ini").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'dd-mm-yy',
	  width:100,
	  heigth:100,
	});
	$("#fecha_fin").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'dd-mm-yy',
	  width:100,
	  heigth:100,
	});		
	$("#fecha_ini").val(FechaActual());
	$("#fecha_fin").val(FechaActual());
	
	 
}); 
function Consultar(){
 	
    $.ajax({
		url: "../models/Informe_materiales_requeridos.php",
		global: false,
		type: "POST",
		data : ({ 
			op     : 'CONSULTAR', 
			fh_ini : $("#fecha_ini").val(),
		  	fh_fin : $("#fecha_fin").val() 
			
		}),
		beforeSend: function(){
 		},
		dataType : "json",
		async	 : true,	
		success: function(data){	
            
		   if(data!='' && data !=null){
			var tabla='<table class="table" align="center" width="100%">'+
			           '<thead>'+
					    '<tr>'+
						  '<th>DESCRIPCION</th>'+
						  '<th>LABORATORIO</th>'+
						  '<th>PRESENTACION</th>'+
						  '<th>PROGRAMO</th>'+
						  '<th>FECHA</th>'+
 						 '</tr>'+
						'</thead>'+
						'<tbody>'; 
			for(var i=0; i<=data.length-1; i++){
				console.log(data)
				 
			   tabla+='<tr>'+
			            '<td>'+data[i].DESCRIPCION+'</td>'+
						'<td>'+data[i].LABORATORIO+'</td>'+
						'<td>'+data[i].PRESENTACION+'</td>'+
						'<td>'+data[i].NOMBRES+'</td>'+ 
						'<td>'+data[i].FECHA_VISITO+'</td>'+ 
			        '</tr>';
 			}
			 
			tabla+='</tbody>'+
			       '<thead>'+
				   '</table>';
			$("#Result").html(tabla); 
		  }else{
		    $("#Result").html('<div class="alert alert-danger" role="alert">'+
								  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
								  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									  
							  '</div>');
		  }   
	   	}
	}).always(function(data){
		console.log(data);
		//UnloadImg();
	}); 
}
    