function BuscarClientes(){
	
	var codigo_sap=$("#codigo_sap").val();
	
	$.ajax({
			encoding:"UTF-8",
			url		: "../models/ClientesBp.php",
			global	: false,
			type	: "POST",
			data 		: ({ op      : "S",codigo_sap:codigo_sap}),
			dataType	: "json",
			beforeSend	: function(){
			   $("#Result").html('<div class="alert alert-success">Cargando...</div>');
			},
			async:true,
			success: function(data){
				
				
				if(data.length>0){
					
					tb='<table class="table table-striped">'+
						'<thead>'+
							'<tr>'+
								'<th>CODIGO SAP</th>'+
								'<th>NIT</th>'+
								'<th>NOMBRES</th>'+
								'<th>RAZON COMERCIAL</th>'+
								'<th>CIUDAD</th>'+
								'<th>LISTA</th>'+
							'</tr>'+
						  '</thead>'+
						'<tbody>';
								
						
					
					for(var i=0;i<data.length;i++){
						
						var d=data[i];
						
						tb+='<tr>'+
								'<td>'+d.codigo_sap+'</td>'+
								'<td>'+d.nit+'</td>'+
								'<td>'+d.nombres+'</td>'+
								'<td>'+d.razon_comercial+'</td>'+
								'<td>'+d.ciudad+'</td>'+
								'<td>'+d.lista+'</td>'+
							'</tr>';
					}
					tb+='</tbody>';
					tb+='</table>';
					
					$("#Result").html(tb);
					
					
				}else{
					$("#Result").html('<div class="alert alert-danger">Sin resultados</div>');
				}
			}
		}).fail(function(data){
		 	console.error(data);
		$("#Result").html('<div class="alert alert-danger">'+data.responseText+'</div>');
	 });
	
}



$(function(){
	
		 $('#cliente').autocomplete({
			source : function(request,response){
					$.ajax({
						type: "POST",
						url: "../models/ProgramacionCliente.php",
						dataType: "json",
						data:{
							op:"Clientes",
							term: request.term
						},
						success:function(data){
							response(data);
						}
					}).fail(function(data){
						console.error(data);
					});  
				},
			minLength: 2,
			search : function(){/*$(this).addClass('cargando');*/},
			open   : function(){/*$(this).removeClass('cargando');*/},
			select : function(event,ui){
					 $('#nombres').val(ui.item.nombres);
					 $('#nit').val(ui.item.nit);
					 $('#razon_comercial').val(ui.item.razon_comercial);
					 $('#codigo_sap').val(ui.item.codigo_sap);
			}
	 });
	
	
	$("#buscar").click(function(){
		
		BuscarClientes();
		
	});
	
	$("#exportar").click(function(){
		
		fnExcelReport('Result');
		
	});
	
	
});


