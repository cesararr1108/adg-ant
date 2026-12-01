// JavaScript Document 
/*
<!--
 MODULO SEGUIMIENTO BONIFICADOS ZONAS
 Fecha:28-01-2020
 Ingeniero:Javier Perez Cumplido
-->*/
$(function() {
	$("#Organizacion").val(parent.parent.$("#org").val());
	$("#fecha_ini").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'yy-mm-dd',
	  width:100,
	  heigth:100,
	});
	$("#fecha_fin").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'yy-mm-dd',
	  width:100,
	  heigth:100,
	});		
 	$("#fecha_fin").val(FechaActualAmd()); 
	//--------------------------------------------------------------------
  //Listar_proveedor(); 
});	
          
function Consultar(){
	alert()
	 $.ajax({
		url: "../models/Bonificados_zonas.php",
		global: false,
		type: "POST",
		data : ({ 
			op     : 'Bonificados_zonas'  
			
		}),
		dataType : "json",
		async	 : false,	
		success: function(data){
			console.log(data)
		   if(data!='' && data !=null){
			var codigo_ant_padre = '';   
			var codigo_padre = '';   
			var codigo_2000 = '';   
			var codigo_3000 = '';   
			var codigo_4000 = '';   
			var codigo_8000 = '';  
			var ejecutado_2000 = '';   
			var ejecutado_3000 = '';   
			var ejecutado_4000 = '';   
			var ejecutado_8000 = '';   
 			var avance = 0;  
			var tabla='<table class="table" align="center" width="100%">'+
			           '<thead>'+
					    '<tr>'+
						  '<th>CODIGO ZONA</th>'+
						  '<th colspan=7>AMPLIAR</th>'+
						 '</tr>'+
						'</thead>'+
						'<tbody>'; 
 			for(var i=0; i<=data.length-1; i++){
				console.log( )
				codigo_ant_padre=codigo_padre	;
				codigo_padre=data[i].CODIGO_MATERIAL;
				
 				if(codigo_ant_padre==''){ 
					 tabla+='<tr>'+
 			            '<td>'+data[i].zona_ventas+'</td>'+ 
				   '</tr>'; 
					
					tabla+=  '<tr id="'+data[i].zona_ventas+'" >'+
					     		'<td colspan="8" align="center" class="form disabled">'+
							 		'<table width="100%"  align="right">'+
									'<tr>'+
									  '<th>CODIGO PADRE</th>'+
									  '<th colspan="3">CODIGO 2000</th>'+						  
									  '<th colspan="3">CODIGO 3000</th>'+						  
									  '<th colspan="3">CODIGO 4000</th>'+						  
									  '<th colspan="3">CODIGO 8000</th>'+ 
 							 		'</tr>'+
									'<tr>'+ 							  
						      		    '<th> </th>'+	 
 							  			'<th>CUOTA</th>'+
							  			'<th>EJECUTADO</th>'+						  
							  			'<th>% CUMPL</th>'+	  
							  			'<th>CUOTA</th>'+
							  			'<th>EJECUTADO</th>'+						  
							  			'<th>% CUMPL</th>'+	 
							  			'<th>CUOTA</th>'+
							  			'<th>EJECUTADO</th>'+						  
							  			'<th>% CUMPL</th>'+	 
							  			'<th>CUOTA</th>'+
							  			'<th>EJECUTADO</th>'+						  
							  			'<th>% CUMPL</th>'+	 
 							 		'</tr> '; 
					
 				if(data[i].TIPO_MATERIAL=='BON_2000'){
					codigo_2000=data[i].cant; 
					ejecutado_2000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_3000'){
					codigo_3000=data[i].cant; 
					ejecutado_3000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_4000'){
					codigo_4000=data[i].cant; 
					ejecutado_4000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_8000'){
					codigo_8000=data[i].cant; 
					ejecutado_8000=data[i].actual; 
				}
				} 
				
 				if(codigo_padre==codigo_ant_padre){
					codigo_padre=data[i].CODIGO_MATERIAL;
				if(data[i].TIPO_MATERIAL=='BON_2000'){
					codigo_2000=data[i].cant; 
					ejecutado_2000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_3000'){
					codigo_3000=data[i].cant; 
					ejecutado_3000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_4000'){
					codigo_4000=data[i].cant; 
					ejecutado_4000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_8000'){
					codigo_8000=data[i].cant; 
					ejecutado_8000=data[i].actual; 
				}
				} 
				 
 				if(codigo_padre!=codigo_ant_padre && codigo_ant_padre!='' ){
					  tabla+=
									'<tr>'+ 							  
						      		'<td>'+codigo_ant_padre+'</td>'+ 
							  			'<td>'+codigo_2000+'</td>'+
							  			'<td>'+ejecutado_2000+'</td>'+
							  			'<td>'+ejecutado_2000/codigo_2000+'</td>'+
							  			'<td>'+codigo_3000+'</td>'+
							  			'<td>'+ejecutado_3000+'</td>'+						  
							  			'<td>'+ejecutado_3000/codigo_3000+'</td>'+
							  			'<td>'+codigo_4000+'</td>'+
							  			'<td>'+ejecutado_4000+'</td>'+						  
							  			'<td>'+ejecutado_4000/codigo_4000+'</td>'+
							  			'<td>'+codigo_8000+'</td>'+
							  			'<td>'+ejecutado_8000+'</td>'+						  
							  			'<td>'+ejecutado_8000/codigo_8000+'</td>'+
 							 		'</tr> ' ;    
				  codigo_2000 = '';   
				  codigo_3000 = '';   
				  codigo_4000 = '';   
				  codigo_8000 = '';    
				  ejecutado_2000 = '';   
				  ejecutado_3000 = '';   
				  ejecutado_4000 = '';   
				  ejecutado_8000 = ''; 
 				 
				if(data[i].TIPO_MATERIAL=='BON_2000'){
					codigo_2000=data[i].cant; 
					ejecutado_2000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_3000'){
					codigo_3000=data[i].cant; 
					ejecutado_3000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_4000'){
					codigo_4000=data[i].cant; 
					ejecutado_4000=data[i].actual; 
				}
				if(data[i].TIPO_MATERIAL=='BON_8000'){
					codigo_8000=data[i].cant; 
					ejecutado_8000=data[i].actual; 
				}
				}  
			}
				  tabla+=
									'<tr>'+ 						
						      		'<td>'+codigo_ant_padre+'</td>'+ 
							  			'<td>'+codigo_2000+'</td>'+
							  			'<td>'+ejecutado_2000+'</td>'+
							  			'<td>'+ejecutado_2000/codigo_2000+'</td>'+
							  			'<td>'+codigo_3000+'</td>'+
							  			'<td>'+ejecutado_3000+'</td>'+						  
							  			'<td>'+ejecutado_3000/codigo_3000+'</td>'+
							  			'<td>'+codigo_4000+'</td>'+
							  			'<td>'+ejecutado_4000+'</td>'+						  
							  			'<td>'+ejecutado_4000/codigo_4000+'</td>'+
							  			'<td>'+codigo_8000+'</td>'+
							  			'<td>'+ejecutado_8000+'</td>'+						  
							  			'<td>'+ejecutado_8000/codigo_8000+'</td>'+
 							 		'</tr> </td></table>'+
						      '</th>'+ 
 							 '</tr>' ;  
					tabla+=  '</tbody>'+'</table>';
 				$("#Result").html(tabla);	 
 			}
			 else{
		    $("#Result").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
		  } }   
	    
	}).
	fail(function(data){
		console.log(data);
	});
}
 