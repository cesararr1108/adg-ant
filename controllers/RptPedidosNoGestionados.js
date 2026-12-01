function CargarDatos(){
	
 $.ajax({     
		  url      : "../models/RptPedidosNoGestionados.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"1"}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{
				 if(data.length>0){
					 tb='<table class="form" align="center" id="tbPedidos" width="100%" >'+
							   '<thead> '+
									'<tr>'+
									 ' <th>Fecha Doc.</th>'+
									  '<th>Hora Doc.</th>'+
									  '<th>Clase Doc. Ventas</th>'+
									  '<th>Creado por</th>'+
									  '<th>Zona</th>'+
									  '<th>Nit</th>'+
									  '<th>Cliente</th>'+
									  '<th>Numero Doc.</th>'+
									  '<th>Desc. Status Global</th>'+
									  '<th>Valor Neto</th>'+
									  '<th>Televendedor</th>'+
								    '</tr>'+
								'</thead>';
					 for(var i=0;i<data.length;i++){
					    d=data[i];
						tb+='<tr>'+
						       '<td>'+d.fecha_pedido+'</td>'+
							   '<td>'+d.hora+'</td>'+
							   '<td>'+d.clase+'</td>'+
							   '<td>'+d.usuario+'</td>'+
							   '<td>'+d.zona+'</td>'+
							   '<td>'+d.nit+'</td>'+
							   '<td>'+d.razon_comercial+'</td>'+
							   '<td>'+d.numero+'</td>'+
							   '<td>'+d.estado+'</td>'+
							   '<td>'+d.valor+'</td>'+
							   '<td>'+d.televendedor+'</td>'+
							 '</tr>';
					 }//for
					 $("#resultados").html(tb);
				 }//lenght>0
				 else{
					 $("#resultados").html("Sin resultados"); 
				 }
			}
	 }).always(function(data){
		 console.log(data);
	 });;
}
$(function(){
	CargarDatos();
});