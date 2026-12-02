function BuscarDes(codigo){
	
	des=0;
	$("#tab_des tr").each(function(index, element) {
        cod=$.trim($(this).find("td").eq(0).html());
		if(cod==codigo){
			des=$(this).find("td").eq(1).html();
		}//if
    });
	return des;
}

function calculartotal(codigo_material,valor_unitario,cantidad,iva){
	
	var total=0;
	
	des   =BuscarDes(codigo_material);
	precio=valor_unitario-(valor_unitario*(des/100));
	precio=precio*((iva/100)+1);
	total =precio*cantidad;
	
	return total;
}

function BuscarLista(cod){

		$.ajax({     
			url      : "../models/mercaroma.php",
			global   : false,
			type     : "POST",
			data     : ({
						 op        : "listado",
						 cod       : cod  
			}),
			dataType : "json",
			async    : false,
			success  : function(data){
				//alert(data);
				//return false;
				if(data.length>0){
					
					
				
					for(var i=0;i<data.length;i++){
						 d=data[i];
						 
						//recorro la tabla a ver si existe y sumo
						$("#listado_prod tr:gt(0)").each(function(index, element) {
							
							x=$.trim($(this).find("td").eq(0).html());
							if(x==d.codigo_material){
								
								cant_act=parseInt($(this).find("td").eq(2).html());
								cant_act=cant_act+1;
								
								$(this).find("td").eq(2).html(cant_act);
								total=calculartotal(d.codigo_material,d.valor_unitario,cant_act,d.iva);
								total=Math.round(total);
								$(this).find("td").eq(5).html(formatNum(total));
							
								return false;
							}//if(cod==d.codigo_material){
							else{
								   total=calculartotal(d.codigo_material,d.valor_unitario,1,d.iva);
									total=Math.round(total);
									tb="<tr>"+
										 '<td>'+d.codigo_material+'</td>'+
										 '<td>'+d.descripcion+'</td>'+ 
										 '<td>'+1+'</td>'+
										 '<td>'+d.valor_unitario+'</td>'+ 
										 '<td>'+BuscarDes(d.codigo_material)+'</td>'+ 
										 '<td>'+total+'</td>'+
									  '</tr>';
										
								     $("#listado_prod").append(tb);
									 return false;
								}
								
						});
						  
					   
					}//for
					$("#codigo").val("");
					$("#codigo").focus();
					valot_t=0;
					$("#listado_prod tr:gt(0)").each(function(index, element) {
						t=unformatNum($(this).find("td").eq(5).html());
						valot_t=valor_t+parseFloat(t);
					});
					$("#total").text(formatNum(valot_t));
				}
			}
		});
}

function limpiartodo(){
   $("#listado_prod tr:gt(0)").remove();
 	$("#total").text("$0");
}


function Destinatarios(codSap,ciudad,direccion){ 
	$.ajax({
		encoding:"UTF-8",
		url: "../models/PW-SAP.php",
		global: false,
		type: "POST",
		error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR);
		},
		data : ({ 
		 op: "B_DESTINATARIO",
		 codSap:codSap
		}),
		dataType: "json",
		async:false,
		success: function(data){ ///alert(JSON.stringify(data));return false;
		    var destino = '<option value="0">Principal - '+ciudad+' - '+direccion+'</option>';
			if(data!=''){
				 for(var i=0; i<=data.length-1;i++){
					destino+= '<option value="'+data[i].id+'">alterna '+i+' - '+data[i].direccion+'</option>';
				 }
			}
			$("#txt_destinatario").html(destino);
		}
	}).responseText;
}
//
function Imprimir(codigo){
	window.open("../resources/pdf/tickets.php?codigo="+codigo,"");
	limpiar();
}

function limpiar(){
	
$("#Organizacion").val(parent.parent.$("#org").val());
	//Datos del pedido
	$("#txt_bproductos").val('');
	$("#txt_total").val('$0');
	$("#txt_numero").val('0');
	$("#codigo_sap").val('0');
	$("#dvResultProductos").html('');
	//--------------------------------
	
	$("#txt_descuento").val('');
	$("#txt_plazo").val('');
	$("#txt_nit").val('');
	$("#txt_dir").val('');
	$("#txt_tel").val('');
	$("#txt_mail").val('');
	$("#txt_ciudad").val('');
	$("#txt_cupo").val('');
	$("#txt_oficina").html('');
	$("#txt_condicion").val('');
	$("#txt_lista").val('');
	$("#txt_vendedor").val('');
	$("#txt_televendedor").val('');
	$('#txt_cliente').val('');
	$("#txt_codigoSap").val('');
	$("#txt_institucional").val('');
	$("#txt_controlado").val('');
	$("#txt_destinatario").html('');
	$("#txt_destinatario").attr('disabled',false);
	//Deshabilitar pestañas

	$('#txt_cliente').prop('readonly', false);
	$("#txt_oficina").attr('disabled',false);
	$("#refri").val(1);
	$("#comidas").val(1);	
}
//
function RegistrarCliente(){
	
	codigo_sap =$("#codigo_sap").val();
	comidas    =$("#comidas").val();
	refri      =$("#refri").val();
	oficina=$("#txt_oficina").val();
  	$.ajax({
		encoding:"UTF-8",
		url: "../models/mercaroma.php",
		global: false,
		type: "POST",
		error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR);
		},
		data : ({ 
		 op    : "1",
		 codigo_sap: codigo_sap,
		 comidas:comidas,
		 refri:refri,
		 oficina:oficina
		}),
		dataType: "html",
		async:false,
		success: function(data){ ///alert(JSON.stringify
		
		   if(data>0){
			 // Imprimir(codigo_sap);
			 alert("Registrado correctamente!");
			 limpiar();
		   }else{
			  alert("error la insertar el cliente \n"+data);   
		   }
		}
	});
}

function calcularb(venta){
	
	b=0;
	if(venta>0){
		b=venta/50000;
	}
	return parseInt((Math.round(b)))
}

function Entregado(cod,boletas,ob){
	
	fila=$(ob).parent().parent();

	
	$.ajax({

			url: "../models/mercaroma.php",
			global: false,
			type: "POST",
			error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
			},
			data : ({ 
			 op    : "3",
			 cod       : cod,
			 boletas   : boletas
			}),
		dataType: "html",
		async:false,
		success: function(data){ ///alert(JSON.stringify

		    if(data>0){
				fila.find("td").eq(6).html("ENTREGADO");
			}else{
				fila.find("td").eq(6).html("ERROR");
			}
		}
		
		});
	
}

function VerBoletas(cod){
	$.ajax({

			url: "../models/mercaroma.php",
			global: false,
			type: "POST",
			error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
			},
			data : ({ 
			 op    : "4",
			 cod       : cod
			}),
		dataType: "html",
		async:false,
		success: function(data){ ///alert(JSON.stringify

		}
		
	});
}

//
function BuscarClientes(){
	
	cedula=$("#cedula").val();

   	$.ajax({
		encoding:"UTF-8",
		url: "../models/mercaroma.php",
		global: false,
		type: "POST",
		error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR);
		},
		data : ({ 
		 op      : "2",
		 cedula  : cedula
		}),
		dataType: "json",
		async:false,
		success: function(data){ ///alert(JSON.stringify
		
		   tb='<table class="form" width="100%">'+
		        '<tr>'+
				   '<thead>'+
				      '<th>N°</th>'+
				      '<th>Codigo sap</th>'+
					  '<th>Nit</th>'+
					  '<th>Empleado</th>'+
					  '<th>Total</th>'+
					  '<th>Boletas</th>'+
					  '<th>entregado</th>'+
				   '</thead>'+
				'</tr>';
				
			  tb2='<table class="form" width="100%">'+
		        '<tr>'+
				   '<thead>'+
				      '<th>N°</th>'+
				      '<th>Codigo sap</th>'+
					  '<th>Nit</th>'+
					  '<th>Empleado</th>'+
					  '<th>Total</th>'+
					  '<th>Boletas</th>'+
				   '</thead>'+
				'</tr>';
				t_v1=0;
				t_v2=0;
				t_ac=0;
				t_ped=0;
				t_ped2=0;
				
				t_v1_2=0;
				t_v2_2=0;
				t_ac_2=0;
				t_ped_2=0;
				t_ped2_2=0;
				cont=1;
				cont2=1;
		   for(var i=0;i<data.length;i++){
			   d=data[i];
			

				   t_v1  =t_v1+parseFloat(d.VENTAS1);
				   t_ac  =t_ac+parseFloat(d.VENTAS_TOTAL);
				   t_ped =t_ped+parseFloat(d.PEDIDO);
                    boletas=calcularb(d.VENTAS_TOTAL);
				    tb+='<tr>'+
			          '<td>'+cont+'</td>'+
			          '<td>'+d.CODIGO_SAP+'</td>'+
					  '<td>'+d.NIT+'</td>'+
					  '<td>'+d.CLIENTE+'</td>'+
					  '<td>'+formatNum(d.VENTAS_TOTAL,'$')+'</td>'+
					  '<td>'+boletas+'</td>';
					  //alert(boletas+'   '+d.BOLETAS);
					  if(boletas==d.BOLETAS && d.BOLETAS!=0){
						  tb+='<td>Entregado</td>';
					  }else{
					       tb+='<td><button class=" " id="" onclick="Entregado('+d.CODIGO_SAP+','+boletas+',this)">Entregado</button></td>';
					  }
					 
				  tb+='</tr>';
				  cont=cont+1;
	
			 // alert(d.DIA);
			 
		   }//FOR
	       tb+='<tr>'+
					'<th colspan="4" align="right">TOTALES:</th>'+
					'<td><b>'+formatNum(t_ac,'$')+'</b></td>'+
					'<td></td>'+
					'<td></td>'+
				'</tr>';
				

		   
		   $("#pedidos").text(formatNum(t_ped,'$'));
		   $("#pedidos2").text(formatNum(t_ped2,'$'));
		   cumpl=(t_ped*100)/150000000;
		   cumpl=Math.round(cumpl);
		   
		   cumpl2=(t_ped2*100)/150000000;
		   cumpl2=Math.round(cumpl2);
		   
		   cumplt=((parseFloat(t_ped)+parseFloat(t_ped2))*100)/300000000;
		   cumplt=Math.round(cumplt);
		   
		   $("#cumplimiento").text(cumpl+"%");
		   $("#cumplimiento2").text(cumpl2+"%");
		   $("#cumplimientot").text(cumplt+"%");
		   $("#pedidost").text(formatNum((parseFloat(t_ped)+parseFloat(t_ped2)),'$'));
		   
		   
		   $("#asistencias").html(tb);
		   $("#asistencias").append("<hr>");
		   $("#cedula").val("");
	       $("#cedula").focus();
		}
	}).always(function(data){
		console.log(data);
	});; 	
	
}

//

$(function(){

$("#consultar").click(function(){
	BuscarClientes();
});
	
$("#codigo").keyup(function(e){
   tecla = (document.all) ? e.keyCode : e.which; // 2
   if(tecla==13){
	   cod=$.trim($(this).val());
	   BuscarLista(cod);
   }
});
	
	
	
$('.table').footable();
 $("#tabs").tabs();
$('#txt_cliente').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/PW-SAP.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
							org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){
							response(data);
						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				$("#codigo_sap").val(ui.item.codigo_sap);
				$("#txt_nit").val(ui.item.nit);
				$("#txt_dir").val(ui.item.direccion);
				$("#txt_tel").val(ui.item.telefonos);
				$("#txt_mail").val(ui.item.email);
				$("#txt_ciudad").val(ui.item.ciudad);
				$("#txt_cupo").val(formatNum(ui.item.cupo_credito,'$'));
				//-------------------------------------------------------------------------------------------------------------
					var bodega = '';                                                                                          
					var det_bodega = '';
					switch(ui.item.bodega){
					 case '1100':{bodega = '1200'; det_bodega='CARTAGENA';}break;
					 case '1200':{bodega = '1100'; det_bodega='MONTERIA';}break;
					 case '2100':{bodega = '2200'; det_bodega='BOGOTA';}break;
					 case '2200':{bodega = '2100'; det_bodega='MEDELLIN';}break;
					}
					$("#txt_oficina").html('<option value="'+ui.item.bodega+'" selected>'+ui.item.bodega_desc+'</option>'+
										   '<option value="'+bodega+'">'+det_bodega+'</option>');
				//-------------------------------------------------------------------------------------------------------------
				$("#txt_condicion").val(ui.item.condicion_pago);
				$("#txt_lista").val(ui.item.lista);
				$("#txt_vendedor").val(ui.item.vendedor);
				$("#txt_televendedor").val(ui.item.televendedor);
				$("#txt_codigoSap").val(ui.item.codigo_sap);
				$("#txt_descuento").val(ui.item.descuento_financiero+' %');
				$("#txt_plazo").val(ui.item.dias_pago+' dias');
				Destinatarios(ui.item.codigo_sap,ui.item.ciudad,ui.item.direccion);
				$("#btnContinuar").show();
				//$("#btnContinuar").focus();
				if(ui.item.institucional == 1){$("#txt_institucional").val('SI');}else{$("#txt_institucional").val('NO');}
				if(ui.item.controlados == 1){$("#txt_controlado").val('SI');}else{$("#txt_controlado").val('NO');}
				
				//CargarEvento();

			}
		});	

$("#btnContinuar").click(function(){
	
	if($("#codigo_sap").val()!=""){
		RegistrarCliente();
	}
});

});