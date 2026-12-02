// JavaScript Document
$(function(){
  Transferencistas();
  Ventas();
  $("#IdTransfer").on('change',function(){
	  Ventas();
  });
});

function Transferencistas(){
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RifasRomaTrans.php",
		async:false,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'USUARIO'
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].LOGIN+'">'+data[i].NOMBRES+'</option>';
			}
			$("#IdTransfer").html(option);
		}
 });
}
function Ventas(){
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RifasRomaTrans.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'VENTAS',
		   login:$("#IdTransfer").val()
		},
		success: function(data){
			if(data!='' && data !=null){
			 var tabla ='<table class="form" align="center">'+
			              '<thead>'+
						   '<tr>'+
						    '<th>#PEDIDO</th>'+
							'<th>#SAP</th>'+
							'<th>#FACTURA</th>'+
							'<th>CLIENTE</th>'+
							'<th>RAZON</th>'+
							'<th>VALOR</th>'+
						   '</tr>'+
						  '</thead>'+
						  '<tbody>';
			 var totCumple = 0;
			 var totClientes = 0;
			for(var i=0; i<=data.length-1; i++){
				var color  = '#FB6365';
				if(data[i].numero_factura!=0){
				  color  = '#6BF772';
				  totClientes++;
				  totCumple += parseFloat(data[i].valor_total);
				}
				tabla+='<tr>'+
						   '<td>'+data[i].numero+'</td>'+
						   '<td>'+data[i].numero_sap+'</td>'+
						   '<td>'+data[i].numero_factura+'</td>'+
						   '<td>'+data[i].cliente+'</td>'+
						   '<td>'+data[i].razon+'</td>'+
						   '<td bgcolor="'+color+'">'+formatNum(data[i].valor_total,'$')+'</td>'+
						  '</tr>';
			}
			var boletas = 0;
			if(parseInt(totClientes)>=50 && parseFloat(totCumple)>=5000000){
			  boletas = ((parseFloat(totCumple)-5000000)/500000)+1;
			}
			tabla+='</tbody>'+
			       '<thead>'+
				    '<tr>'+
					 '<th colspan="5">CLIENTES IMPACTADOS '+totClientes+'</th>'+
					 '<th>'+formatNum(totCumple,'$')+'</th>'+
					'</tr>'+
					'<tr>'+
					 '<th colspan="6">NUMERO DE BOLETAS OBTENIDAS '+boletas+'</th>'+
					'</tr>'+
				   '</thead>'+
		           '</table>'; 
					
			   $("#Result").html(tabla);  
			}else{
			   $("#Result").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
			}
		}
 });
}