
$(function() {
	if($("#RolId").val()=='1' || $("#RolId").val()=='5'   ){
			$("#solicitud").attr('disabled', false);
			$("#respuesta").attr('disabled', false);
			$("#resultado").prop('readonly', false); 
			 
		} else {
			$("#solicitud").attr('disabled', true);
			$("#respuesta").attr('disabled', true); 
			$("#resultado").prop('readonly', true);
			$("#Guardo_gestion").attr('disabled', true);
			
		}  
		OfcS = OficinasVentas('N');
	$("#TxtOficina").append(OfcS);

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
 	$("#fecha_fin,#fecha_ini").val(FechaActualAmd()); 
	//--------------------------------------------------------------------
 	
 });	

            
function Consultar(){
	oficina=$("#TxtOficina").val();
    $.ajax({
		url: "../models/Seguimiento_devoluciones.php",
		global: false,
		type: "POST",
		data : ({ 
			op     : 'Consultar',
 			oficina		  : $("#TxtOficina").val(),
 			fh_ini 		  : $("#fecha_ini").val(),
		  	fh_fin 		  : $("#fecha_fin").val() 
			
		}),
		dataType : "json",
		async	 : false,	
		success: function(data){
		
		   if(data!='' && data !=null){ 
			var tabla2 = `<table class="table" align="center">
							<thead>
							 <tr>
							   <th>PEDIDO</th>
							   <th>TIPO</th>					  
							   <th>NUMERO</th>					  
							   <th>CODSAP</th>
							   <th>RAZON SOCIAL</th>
							   <th>VALOR</th>
                               <th>ZONA</th>
                               <th>ZONA DESCRIPCIÓN</th>
			                 </tr>
			                </thead>
			                <tbody>`;
			   for(var i=0; i<=data.length-1; i++){				   
				   tabla2+=`<tr>
							 <td>${data[i].NUMERO_PEDIDO}</td>
							 <td>${data[i].TIPO_FACTURA}</td>
							 <td>${data[i].NUMERO_FACTURA}</td>
							 <td>${data[i].CODIGO_SAP}</td>
							 <td>${data[i].RAZON_COMERCIAL}</td>
							 <td>${formatNum(data[i].VALORT,'$')}</td>
                             <td>${data[i].ZONA_VENTAS}</td>
							 <td>${data[i].ZONA_DESCRIPCION}</td>
						   </tr>` ;  
 			}
			tabla2+= `</tbody></table>`;
			$("#Result").html(tabla2);
		  }else{
		    $("#Result").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+								  
										 '</div>');
		  } 
	
	   	}
	}).
	fail(function(data){
		console.log(data);
	});
}
          