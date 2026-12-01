// JavaScript Document
$(function(){
	$("#Organizacion").val(parent.parent.$("#org").val());
	$("#fhIni,#fhFin").val(FechaActual());
	$("#fhIni,#fhFin").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
	 var option = '';
	 $("#OficinaVenta").html(OficinasVentas('S'));

});

function BuscarClientes(){
	
	
 $.ajax({
			encoding:"UTF-8",
			url: "../models/RptClientesCreados.php",
			global: false,
			type: "POST",
			error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
			},
			data : ({ 
			 op      : "B_CLIENTES_CREADOS",
			 org     : $("#Organizacion").val(),
			 fh_ini  : $("#fhIni").val(),
			 fh_fin  : $("#fhFin").val(),
			 oficina : $("#OficinaVenta").val() 
			}),
			dataType: "json",
			beforeSend: function(){
			   $("#Result").html('<div class="loader"></div>');
			},
			async:true,
			success: function(data){//alert(data);
		        if(data!='' && data !=null){
			    var detalle = '';
				var cont    = 0;
				for(var i=0; i<=data.length-1; i++){
				     detalle+='<tr>'+
								'<td>'+data[i].CODIGO_SAP+'</td>'+
								'<td>'+data[i].NIT+'</td>'+
								'<td>'+data[i].NOMBRES+'</td>'+
								'<td>'+data[i].RAZON_COMERCIAL+'</td>'+
								'<td>'+data[i].ZONA_VENTAS+'</td>'+								
								'<td>'+data[i].ZONA_DESCRIPCION+'</td>'+
								'<td>'+data[i].OFICINA_VENTAS+'</td>'+
								'<td>'+data[i].FECHA_CREACION+'</td>'+
								'<td>'+data[i].USUARIO_CREACION+'</td>'+
								'<td>'+formatNum(data[i].CUPO_CREDITO,'$')+'</td>'+
								'<td>'+data[i].CONDICION_PAGO+'</td>'+
								'<td>'+data[i].CIUDAD+'</td>'+
								'<td>'+data[i].TELEFONOS+'</td>'+
						 		'<td>'+data[i].LISTA+'</td>'+
							   '</tr>';
					 cont++;
				}
				var tabla ='<table class="form" align="center" width="100%">'+
			               '<thead>'+
						    '<tr>'+
							  '<th colspan="13">CANTIDAD DE REGISTROS ENCONTRADOS: '+cont+'</th>'+
							'</tr>'+
						    '<tr>'+
							  '<th>CODIGO_SAP</th>'+
							  '<th>NIT</th>'+
							  '<th>NOMBRES</th>'+
							  '<th>RAZON COMERCIAL</th>'+
							  '<th>COD ZONA</th>'+
							  '<th>ZONA</th>'+
							  '<th>OFICINA VENTAS</th>'+
							  '<th>FECHA CREA.</th>'+
							  '<th>USUARIO CREA.</th>'+
							  '<th>CUPO</th>'+
							  '<th>CONDICION</th>'+
							  '<th>DEPARTAMENTO</th>'+
							  '<th>TELEFONO</th>'+
								'<th>LISTA</th>'+
							'</tr>'+
						   '</thead>'+
						   '<tbody>'+detalle+
						   '</tbody>'+
						   '</table>';
				$("#Result").html(tabla);
				}else{
				 $("#Result").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
				}
			} 
	  });
}
