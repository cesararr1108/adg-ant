// JavaScript Document
$(function(){
// el usuario es un cliente  	
if($("#TxtRol").val()==10){
//bloqueo la busqueda de clientes y lo cargo al usuario logueado
$("#txtCliente").attr("disabled",true);
 
 $.ajax({
		type: "POST",
		url: "../models/FacturasClientes.php",
		async:false,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		  
		},
		data: {
		   op       : 'B_CLIENTE'
		},
		success: function(data){
			
			for(var i=0;i<data.length;i++){
			   d=data[i];
			   $("#txtCliente").val(d.CLIENTE);
			   $("#txtCodigo").val(d.CODIGO_SAP);
			}
		}
 }).fail(function(data){
	 console.log(data); 
 });
}
	
 $("#Organizacion").val(parent.parent.$("#org").val());
 $("#txtFhfin,#txtFhini").datepicker({
		 changeMonth: true,
		 changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100
 });
 $("#txtFhfin,#txtFhini").datepicker('setDate', new Date());
 $('#txtCliente').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/CRM.php",
						dataType: "json",
						data: {
							term : request.term,
							op   : 'B_CLIENTES',
							org  : $("#Organizacion").val()
						},
						success: function(data){//alert(data);
							response(data);
						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				$("#txtCodigo").val(ui.item.CODIGO_SAP);
				$("#txtNit").val(ui.item.NIT);
				$("#txtRazon").val(ui.item.RAZON);
			}
 });
 $('#txtMaterial').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/CRM.php",
						dataType: "json",
						data: {
							term : request.term,
							op   : 'B_MATERIALES_SC'
						},
						success: function(data){//alert(data);
							response(data);
						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
			  $("#txtCodigoMaterial").val(ui.item.CODIGO_MATERIAL);
			}
});
});

function Limpiar(){
 $("#txtNit").val('');
 $("#txtCodigo").val('');
 $("#txtRazon").val('');
 $("#txtMaterial").val('');
 $("#txtCodigoMaterial").val('');
 $("#txtCliente").val('');
 $("#dvResult").html('');
 $("#txtFhfin,#txtFhini").datepicker('setDate', new Date());
 $("#txtCliente").focus();
};

function ConsultarFacturas(){
	var codigo = $("#txtCodigo").val();
	var material = $("#txtCodigoMaterial").val();
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/FacturasClientes.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		   $("#dvResult").html('<div class="loader"></div>');
		},
		data: {
		   op       : 'B_FACTURAS',
		   codigo   : codigo,
		   material : material,
		   org      : $("#Organizacion").val(),
		   fh1      : $("#txtFhini").val(),
		   fh2      : $("#txtFhfin").val()
		},
		success: function(data){
		   if(data!='' && data !=null){
				
				var detal = '';
				var cont  = 0;
				for(var i=0; i<=data.length-1; i++){
					detal+='<tr onclick="Verfactura(\''+data[i].NUMERO_FACTURA+'\')">'+
							  '<td>'+data[i].CODIGO_SAP+'</td>'+
							  '<td>'+data[i].CLIENTE+'</td>'+
							  '<td>'+data[i].RAZON+'</td>'+
							  '<td>'+data[i].NUMERO_PEDIDO+'</td>'+
							  '<td>'+data[i].USR_PEDIDO+'</td>'+
							  '<td>'+data[i].FECHA_PEDIDO+'</td>'+							  
							  '<td>'+data[i].TIPO_FACTURA+'</td>'+
							  '<td>'+data[i].NUMERO_FACTURA+'</td>'+
							  '<td>'+data[i].FECHA_FACTURA+'</td>'+
							'</tr>';
					cont++;
				}
				 var tabla ='<table class="table" width="100%">'+
							 '<thead>'+
							  '<tr>'+
							   '<th colspan="7"></th>'+
							   '<th>N° REGISTROS</th>'+
							   '<th>'+cont+'</th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>CODIGO</th>'+
							   '<th>CLIENTE</th>'+
							   '<th>RAZON</th>'+
							   '<th>PEDIDO</th>'+
							   '<th>USR.PEDIDO</th>'+
							   '<th>FH.PEDIDO</th>'+
							   '<th>TIPO FACTURA</th>'+
							   '<th>FACTURA</th>'+
							   '<th>FH. FACTURA</th>'+
							  '</tr>'+
							 '</thead>'+
							   detal+
							 '<tbody>'+
							 '</tbody>'+
							'</table>';
				$("#dvResult").html(tabla);
			}else{
			    $("#dvResult").html("<h3>No existe este material en ninguna de las facturas asociadas al cliente</h3>");
			}
		}
	});
}
function Verfactura(num){

	swal({title : "Desea visualizar la factura #"+num,   
	      text  : "Despues de aceptar no podra reversar la operacion!",   
	      type  : "warning",   
	      showCancelButton: true,   
	      confirmButtonColor: "#82ED81",   
	      cancelButtonColor: "#FFA3A4",
	      confirmButtonText: "Aceptar",   
	      cancelButtonText : "Cancelar",   
	      closeOnConfirm: true,   
	      closeOnCancel: false
        }).then((result) => {
	    if(result.value){
		  $('<iframe id="pdfactura" src="../resources/tcpdf/Factura.php?num='+num+'" />').dialog({	 		
					title	: "Factura de venta", 
					width	: $(document).width()-30,
					height	: $(document).height()-10,	
					modal	: true,		
		  }).width( $(document).width()-10).height($(document).height() - 10);
	    }else{
		  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
	    }
	});
}