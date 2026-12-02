// JavaScript Document
$(function(){
  $("#Oficina").html(OficinasVentas('N'));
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
  $("#txtMaterial").val('');
  $("#txtCodigoMaterial").val('');
  $("#dvResult").html('');
  $("#txtFhfin,#txtFhini").datepicker('setDate', new Date());
  $("#txtMaterial").focus();
};

function ConsultarFaltantes(){
	var material = $("#txtCodigoMaterial").val();
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/HuellasFaltantes.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		 LoadImg('Consultando información...')
		},
		data: {
		   op       : 'B_FALTANTES',
		   material : material,
		   ofi      : $("#Oficina").val(),
		   fh1      : $("#txtFhini").val(),
		   fh2      : $("#txtFhfin").val()
		},
		success: function(data){console.log(data);
		   if(data!='' && data !=null){
				
				var detal    = '';
				var detalSAP = '';
				var cont     = 0;
				var centro   = '';
				for(var i=0; i<=data.length-1; i++){
					var css = '';
					if(data[i].tipo == 'H'){
					  css = ' style="background-color:#F8D588"';
					}else{
					
					}
					
					switch(data[i].oficina){
					  case '1100':{ centro = 'MM01';}break;
					  case '1200':{ centro = 'MC01';}break;
					  case '2100':{ centro = 'RM01';}break;
					  case '2200':{ centro = 'RB01';}break;
					  case '2300':{ centro = 'RC01';}break;
					  case '2400':{ centro = 'RQ01';}break;
					}
					
					detalSAP += '<tr>'+
							      '<td>'+centro+'</td>'+
								  '<td>'+data[i].fecha_pedido+'</td>'+
								  '<td>'+data[i].codigo_material+'</td>'+
								  '<td>'+data[i].numero+'</td>'+
								  '<td>'+data[i].cantidad+'</td>'+
								  '<td>'+data[i].codigo_vendedor+'</td>'+ 
								'</tr>';
					
					detal+='<tr '+css+'>'+
							  '<td>'+data[i].oficina+'</td>'+
							  '<td>'+data[i].numero+'</td>'+
							  '<td>'+data[i].fecha_pedido+'</td>'+
							  '<td>'+data[i].valor_unitario+'</td>'+ 
							  '<td>'+data[i].descuento+'</td>'+ 
							  '<td>'+data[i].iva+'</td>'+ 
							  '<td>'+data[i].codigo_material+'</td>'+ 
							  '<td>'+data[i].cantidad+'</td>'+ 
							  '<td>'+data[i].stock_actual+'</td>'+ 
							  '<td>'+data[i].diferencia+'</td>'+ 
							  '<td>'+data[i].descripcion+'</td>'+ 
							  '<td>'+data[i].codigo_sap+'</td>'+ 
							  '<td>'+data[i].nombre_cliente+'</td>'+ 
							  '<td>'+data[i].razon_cliente+'</td>'+ 
							  '<td>'+data[i].usuario_ped+'</td>'+ 
							  '<td>'+data[i].codigo_vendedor+'</td>'+ 
							  '<td>'+data[i].nombre_vendedor+'</td>'+ 
							  '<td>'+data[i].tipo+'</td>'+
							'</tr>';
					cont++;
				}
				
				
				var tabla2 = '<table class="table" width="100%" id="tdResult2">'+
								 '<thead>'+
								  '<tr>'+
									   '<th>CENTRO </th>'+
									   '<th>FECHA </th>'+
									   '<th>MATERIAL </th>'+
									   '<th>PEDIDO </th>'+
									   '<th>CANTIDAD  </th>'+
									   '<th>SOLICITANTE</th>'+
								  '</tr>'+
								 '</thead>'+
								   detalSAP+
								 '<tbody>'+
								 '</tbody>'+
								'</table>';
				 var tabla ='<table class="table" width="100%" id="tdResult">'+
							 '<thead>'+
							  '<tr>'+
							   '<th colspan="16"></th>'+
							   '<th>NProds</th>'+
							   '<th>'+cont+'</th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>Oficina</th>'+
							   '<th>Numero</th>'+
							   '<th>Fecha</th>'+
							   '<th>VUnitario.</th>'+
							   '<th>Dcto</th>'+
							   '<th>IVA</th>'+
							   '<th>Codigo</th>'+
							   '<th>Cantidad</th>'+
							   '<th>Stock</th>'+
							   '<th>Diferencia</th>'+
							   '<th>Desc</th>'+
							   '<th>Cod.Cliente</th>'+
							   '<th>Nombre</th>'+
							   '<th>Razón</th>'+
							   '<th>Usuario</th>'+
							   '<th>Cod.Vendedor</th>'+
							   '<th>Nombre</th>'+
							   '<th>Tipo</th>'+
							  '</tr>'+
							 '</thead>'+
							   detal+
							 '<tbody>'+
							 '</tbody>'+
							'</table>';
				$("#dvResult").html(tabla);
				$("#dvResult2").html(tabla2);
			}else{
			    $("#dvResult").html("<h3>No existe este material en los parametros de Busqueda ingresados</h3>");
			}
			UnloadImg()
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

function LoadImg(texto){
	var n = 0; 
	html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
			'<figcaption id="txtTimer">'+n+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".form-control").attr("disabled",true);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
	//Timer	
	var l = document.getElementById("txtTimer");
	window.setInterval(function(){
	  l.innerHTML = n;
	  n++;
	},1000);
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
}