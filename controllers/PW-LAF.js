var OfcN = OficinasVentas('N');
function InfoBon(descripcion,desc_bonificado_n,stock,stock_bonificado,condicion,stock_prepack){
	Swal.fire({
	  title : 'BONIFICADO',
	  html  : '<table border="0" class="form" width="100%">'+
			   '<tr>'+
				'<td colspan="4" align="center"><b>CONDICION OFERTA : '+condicion+'</b></td>'+
			   '</tr>'+
			   '<tr>'+
				'<td align="left"><b>REGULAR</b></td>'+
				'<td align="left">'+descripcion+'</td>'+
				'<td align="left"><b>STOCK</b></td>'+
				'<td align="left">'+stock+'</br>'+
			   '</tr>'+
			   '<tr>'+
				'<td align="left" width="20%"><b>BONIFICADO</b></br>'+
				'<td align="left">'+desc_bonificado_n+'</td>'+
				'<td align="left"><b>STOCK</b></td>'+
				'<td align="left">'+stock_bonificado+'</b>'+
			   '</tr>'+
			   '<tr>'+
				'<td colspan="4" align="center"><b>OFERTAS DISPONIBLES : '+stock_prepack+'</b></td>'+
			   '</tr>'+
			   '</table>',
	  showCloseButton: true,
	  confirmButtonText:'Cerrar'
	});
}
function VerificaPedido(){
 var num = $("#txt_numero").val();
 if(num > 0){
  $.ajax({
	encoding:"UTF-8",
	url: "../models/PW-LAF.php",
	type: "POST",
	async:true,
	dataType: "json",
	error: function(OBJ, ERROR, JQERROR){
	 alert(JQERROR);
	},
	data: {
		op  : "S_VERIFICA_PEDIDO",
		num : num
	},
	success: function(data){	 
	  if(data == ''){
	    var numsap = $.trim($("#txt_numero_sap").val());
		if(numsap != 0){
		   EliminarSAP(numsap,0);
		}
		$("#txt_total").val('$0');
		$("#txt_numero").val('0');
		$("#txt_numero_sap").val('0')
	  }
	}
  });
 }
}

//-----nuevas funciones para verificacion de pedidos
function VerficarPedido(numTMP){
	var result = 0;
     $.ajax({ 
			type: "POST",
			encoding:"UTF-8",
			url: "../models/PW-LAF.php",
			global: false,
			error: function(OBJ, ERROR, JQERROR){
			},
			beforeSend: function(){
			},
			data : ({
				op     : 'VERIFY_PEDIDO',
				numTMP : numTMP
			}),
			dataType: "json",
			async:false,
			success: function(data){
				result = data[0].ESTADO;
			}
	 }).always(function(data){
	   console.log('Estado pedido : '+data);
	 });
	 return result;
}

///********
function Entregas(){
	var Num    = $.trim($("#ped_entrega").val()); 	
	var NumTmp = $.trim($("#ped_numero").val());
	var NumPed = $.trim($("#ped_numero_sap").val());
	if(Num == '0'){
		if(NumPed != '0'){
				Swal.fire({
					 title : "El pedido no posee entrega, desea crearla?",   
					 text  : "Despues de aceptar no podra reversar la operacion!",   
					 icon  : "question",   
					 showCancelButton: true,   
					 confirmButtonColor: "#82ED81",   
					 cancelButtonColor: "#FFA3A4",
					 confirmButtonText: "Aceptar",   
					 cancelButtonText : "Cancelar",   
					 closeOnConfirm: true,   
					 closeOnCancel: false
				}).then((result) => {
				  if(result.value) {				  
						 $.ajax({ 
							type: "POST",
							encoding:"UTF-8",
							url: "../models/WS-PW.php",
							global: false,
							error: function(OBJ, ERROR, JQERROR){
							 alert(JQERROR+" ");
							},
							data : ({
								op     : 'CREA_ENTREGAS',
								numero : $.trim($("#ped_numero_sap").val())
							}),
							dataType: "json",
							async:false,
							success: function(data){
								if(data.Tipo != 'S'){
									Swal.fire("Error",data.Msj,"error");  
								}else{
									Swal.fire("Excelente",data.Msj,"success");
								}	
								var delayInMilliseconds = 2000; //1 segundo
								setTimeout(function() {
									//Temporales propios
									Temporales();
									//Temporales de terceros
									GestionPedidos();
								    //Actualizacion de datos en modal
									consultaOpciones(NumTmp);
									//------------------------------
								}, delayInMilliseconds);
								
							}
						}).done(function(data){
							//console.log(data);	
						}); 				  
				  }else{
					  Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");  
				  }
				});
		}else{
			Swal.fire("Error", "El pedido temporal no ha sido guardado!", "error");  
		}
		
	}else{
	  $.ajax({ 
			type: "POST",
			encoding:"UTF-8",
			url: "../models/PW-SAP.php",
			global: false,
			error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR+" ");
			},
			data : ({
				op     : 'S_ENTREGA',
				numero : $.trim($("#ped_numero_sap").val()) 
			}),
			dataType: "json",
			async:false,
			success: function(data){
				//$("#ModalOpciones").modal("hide");
				var detalle = '';
				var clas = '';
				var Pneto = 0;
				for(var i=0; i<=data.length-1; i++){
				  if(parseInt(data[i].ENTREGA)== 0){clas = 'class="alert-danger"';}else{clas = '';}
				  detalle+='<tr '+clas+'>'+
				             '<td>'+data[i].POSICION+'</td>'+
				             '<td>'+data[i].CODIGO_MATERIAL+'</td>'+
							 '<td>'+data[i].DESCRIPCION+'</td>'+
							 '<td><input type="text" value="'+data[i].CANTIDAD+'" class="form-control" size="2%"></td>'+
							 '<td>'+data[i].CANT_PED+'</td>'+
							 '<td>'+data[i].DESCUENTO+'%</td>'+
							 '<td>'+data[i].ENTREGA+'</td>'+
							 '<td align="center"><input type="checkbox"/></td>'+							 
				           '</tr>';
					Pneto = Pneto+parseFloat((data[i].PNETO));
				}
			    $("#tdDetalleEntregas").html(detalle);
				$("#ModalEntregas").modal("show");
				$("#valor_entrega").html('<b>VALOR ENTREGADO : '+formatNum(Pneto,'$')+'</b>');
				
			}
		}).done(function(data){
			//console.log(data);	
		}); 	
	}
}

function Ordenes(){
	var entrega = $.trim($("#ped_entrega").val());
	var NumTmp  = $.trim($("#ped_numero").val());
	var almacen = '';
	switch($.trim($("#ped_bodega").val())){
	   case '1100': almacen = 'D02'; break; //Monteria
	   case '1200': almacen = 'C02'; break; //Cartagena 
	   case '2100': almacen = 'M02'; break; //Medellin
	   case '2200': almacen = 'B02'; break; //Bogota
	   case '2300': almacen = 'L02'; break; //Cali
	}
	if(entrega!=0 && entrega!=''){
	var Num = $.trim($("#ped_ot").val()); 	
	if(Num == '0'){
		Swal.fire({
				 title : "El pedido no posee Orden de transporte, desea crearla?",   
				 text  : "Despues de aceptar no podra reversar la operacion!",   
				 icon  : "question",   
				 showCancelButton: true,   
				 confirmButtonColor: "#82ED81",   
				 cancelButtonColor: "#FFA3A4",
				 confirmButtonText: "Aceptar",   
				 cancelButtonText : "Cancelar",  
				 closeOnConfirm: true,   
				 closeOnCancel: false
			}).then((result) => {
			  if(result.value) {
					  $.ajax({ 
							type: "POST",
							encoding:"UTF-8",
							url: "../models/WS-PW.php",
							global: false,
							error: function(OBJ, ERROR, JQERROR){
							 alert(JQERROR+" ");
							},
							data : ({
								op     : 'CREA_ORDENES',
								almacen : almacen,
								entrega : entrega
							}),
							dataType: "json",
							async:false,
							success: function(data){ //alert(data);
								if(data.Tipo != 'S'){
									Swal.fire("Error",data.Msj, "error");  
								}else{
									Swal.fire("Excelente",data.Msj, "success");  
								}	
								var delayInMilliseconds = 2000; //1 segundo
								setTimeout(function() {
								    //Temporales propios
									Temporales();
								    //Temporales de terceros
									GestionPedidos();
									//Actualizacion de datos en modal
									consultaOpciones(NumTmp);
									//------------------------------
								},delayInMilliseconds);
								}
						}).done(function(data){
							//console.log(data);	
						}); 
			  }else{
				  Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");  
			  }
			});
		
	}else{
	  $.ajax({ 
			type: "POST",
			encoding:"UTF-8",
			url: "../models/PW-LAF.php",

			global: false,
			error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR+" ");
			},
			data : ({
				op     : 'S_ORDEN',
				numero : Num
			}),
			dataType: "json",
			async:false,
			success: function(data){
				//$("#ModalOpciones").modal("hide");
				var detalle = '';
				var clas    = '';
				var Pneto   = 0;
				for(var i=0; i<=data.length-1; i++){
				  if(parseInt(data[i].ENTREGA)== 0){clas = 'class="alert-danger"';}
				  detalle+='<tr '+clas+'>'+
				             '<td>'+data[i].posicion_ot+'</td>'+
				             '<td>'+data[i].codigo_material+'</td>'+
							 '<td>'+data[i].descripcion+'</td>'+
							 '<td><input type="text" value="'+data[i].cantidad+'" class="form-control" size="2%"></td>'+
							 '<td>'+data[i].lote+'</td>'+
							 '<td>'+data[i].numero_ot+'</td>'+
							 '<td align="center"><input type="checkbox"/></td>'+
							 '<td align="center">'+data[i].ubicacion+'</td>'+
				           '</tr>';
					 Pneto = Pneto+parseFloat((data[i].pneto));
				}
			    $("#tdDetalleOrdenes").html(detalle);
				$("#ModalOrdenes").modal("show");
				$("#valor_orden").html('<b>VALOR ORDEN : '+formatNum(Pneto,'$')+'</b>');
				
			}
		}).done(function(data){
			//console.log(data);	
		}); 	
	}
	}else{
	  Swal.fire('Error','El pedido no tiene entrega, no se puede generar OT','error');
	}
}
function EliminarOT(){
	var almacen = '';
	switch($.trim($("#ped_bodega").val())){
       case '1100': almacen = 'D02'; break; //Monteria
	   case '1200': almacen = 'C02'; break; //Cartagena 
	   case '2100': almacen = 'M02'; break; //Medellin
	   case '2200': almacen = 'B02'; break; //Bogota
	   case '2300': almacen = 'L02'; break; //Cali
	}
     $.ajax({ 
		type: "POST",
		encoding:"UTF-8",
		url: "../models/WS-PW.php",
		global: false,
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR+" ");
		},
		data : ({
			op  : 'ELIMINA_OT',
			ot  : $.trim($("#ped_ot").val()),
			alm : almacen
		}),
		dataType: "json",
		async:false,
		success: function(data){ //alert(data);
		    
			if(data.Tipo != 'S'){
				Swal.fire("Error",data.Msj, "error");  				
			}else{
				Swal.fire("Excelente",data.Msj, "success"); 
				//Temporales propios
				Temporales();
				//Temporales de terceros
				GestionPedidos();
				$("#ModalOrdenes").modal("hide"); 
			}	
			
		}
	}).done(function(data){
		//console.log(data);	
	}); 
}

//-----CONFIRMACION DE ORDER DE TRANSPORTE OT PROCESO NUEVO
function ConfirmarOT(){
	var almacen = '';
	var orden   = $.trim($("#ped_ot").val());
	console.log($.trim($("#ped_bodega").val()));
	switch($.trim($("#ped_bodega").val())){
       case '1100': almacen = 'D02'; break; //Monteria
	   case '1200': almacen = 'C02'; break; //Cartagena 
	   case '2100': almacen = 'M02'; break; //Medellin
	   case '2200': almacen = 'B02'; break; //Bogota
	   case '2300': almacen = 'L02'; break; //Cali
	}
	$("#ModalOrdenes").modal('hide');

    
	Swal.fire({
		 title : "Desea confirmar y facturar esta OT "+almacen+"-"+orden+"?",   
		 text  : "Despues de aceptar no podra reversar la operacion!",   
		 icon  : "question",   
		 showCancelButton: true,   
		 confirmButtonColor: "#82ED81",   
		 cancelButtonColor: "#FFA3A4",
		 confirmButtonText: "Aceptar",   
		 cancelButtonText : "Cancelar",  
		 closeOnConfirm: true,   
		 closeOnCancel: false
	}).then((result) => {
	  if(result.value) {		   
	    $.ajax({ 
			type: "POST",
			encoding:"UTF-8",
			url: "../models/WS-PWLAF.php",
			global: false,
			error: function(OBJ, ERROR, JQERROR){
			 console.log(JQERROR+" "+ERROR+" "+OBJ);
			},
			beforeSend: function(){
			   LoadImg('CONFIRMANDO Y FACTURANDO...');  
			},
			data : ({
				op  : 'CONFIRMACION_OT',
				ot  : orden,
				alm : almacen
			}),
			dataType: "json",
			async:false,
			success: function(data){ //console.log(data);
			  var msj  = '';
			  for(var i=0; i<=data.length-1; i++){
			    if(data[i].Tipo == 'S'){				  
				  msj+= data[i].Msj+' ';
				}else{
				  Swal.fire("Error",data[i].Msj,"error");  
				  return false;
				}
			  }
			  Swal.fire("Excelente",msj,"success");  
			  GestionPedidos();				
			}
		}).always(function(data){
			///console.log(data);	
			UnloadImg();
			
		});
	  }else{
		  Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");  
	  }
	});
    /*  */
}
//------------FIN CONFIRMACION DE OT
function LimpiarGestionPedido(){
	$("#txtCodigoSAP").val('');
	$("#txtCliente").val('');
	$("#txtFecha1,#txtFecha2").val(FechaActual());
	$("#DvRecuperablesTerceros").html('');
	$("#VtotalTerceros").html('');
}
//---------------------Funcion de informacion adicional del producto (codigo,descripcion,fecha y lotes)
function InfoMaterial(pcodigo,pvalor,piva,pdcto,pdesc,pstock,op){  
///alert(pcodigo+' - '+pvalor+' - '+piva+' - '+pdcto+' - '+pdesc+' - '+pstock+' - '+op);
   /*
     op : 0 informacion de material
	 op : 1 informacion de kits
   */
  var cod = pcodigo;
  //Valor Bruto
  var vunit = pvalor;
  //Porcentaje IVA
  var iva   = parseInt(piva);
  //Porcentaje descuento
  var dcto  = parseInt(pdcto);
  //Organizacion
  var org = $("#Organizacion").val();
  //Oficina de ventas
  var ofi = $("#txt_oficina").val();
  //Lista de precios
  var lst = $("#txt_lista").val();
  //Tipo de informacion
  var opc = op == 0 ? 'B_INFO_MATERIAL' : 'B_INFO_KIT'; 
  //Neto sin descuento
  var v1 = Math.round(parseFloat(vunit)-((parseFloat(vunit)*dcto)/100));  
  //Valor impuesto
  var v2 = Math.round(v1*(iva/100));
  //Valor descuento
  var v3 = Math.round((parseFloat(vunit)*dcto)/100);    
  //Dto financiero
  var dtoPP = parseInt($("#txt_descuento").val());
 //alert(vunit+'-'+iva+'-'+dcto+'-'+v1+'-'+v2+'-'+v3);return false;
  var v4 = 0;
  if(cod.substring(0,1) != 9){
	//v4 = Math.round((v1+v2)-((v1+v2)*(dtoPP/100)));
    v4 = Math.round((v1-((v1 / (1+(v2/100))) * (parseInt(dtoPP)/100))));

  }
  var idfila = $("#IDF"+pcodigo).val();
  
  $("#huella_codmaterial").val(cod);
  $("#huella_descripcion").val(pdesc);
  $("#huella_dcto").val(dcto);
  $("#huella_stock").val(pstock);
 
  $("#shoping_codmaterial").val(cod);
  $("#shoping_descripcion").val(pdesc);
  $("#shoping_preciomaterial").val(formatNum(vunit,'$'));
 //alert(opc);
  $.ajax({
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		type: "POST",
		error: function(OBJ, ERROR, JQERROR){
			 //alert(JQERROR);
		},
		data : ({ 
		 op: opc,
		 cod:cod,
		 org:org,
		 ofi:ofi,
		 lst:lst

		}),
		dataType: "json",
		async:true,
		success: function(data){		 
		// alert(JSON.stringify(data)); return false;
		 if(op == 0){
				 var ins  = (data[0].INSTITUCIONAL==1) ? 'SI' : 'NO';
				 var ctrl = (data[0].CONTROLADO==1) ? 'SI' : 'NO';
				 var tabla ='<div class="container-fluid">'+
									'<div class="row">'+
										'<div class="col-lg-6">'+
											'<div class="panel panel-danger">'+
											   '<div class="panel-heading">DATOS BASICOS</div>'+
											      '<table class="form" width="100%" align="center">'+
													'<tbody>'+
													  '<tr>'+
													   '<td colspan="2" align="center"><img src="'+data[0].RUTA+'" class="img-responsive" width="460" height="345"></td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>CODIGO</b></td>'+
													   '<td>'+data[0].CODIGO_MATERIAL+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>TEXTO CORTO</b></td>'+
													   '<td>'+data[0].DESCRIPCION+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>REGISTRO INFO</b></td>'+
													   '<td>'+data[0].CODIGO_SAP+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>TEXTO LARGO</b></td>'+
													   '<td>'+data[0].DESCRIPCION2+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>LABORATORIO</b></td>'+
													   '<td>'+data[0].LAB+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>INVIMA</b></td>'+
													   '<td>'+data[0].INVIMA+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>EAN</b></td>'+
													   '<td>'+data[0].EAN+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>EMBALAJE</b></td>'+
													   '<td>'+data[0].EMBALAJE+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>FECHA CREACIÓN</b></td>'+
													   '<td>'+data[0].FECHA_CREACION+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>DIAS CREACIÓN</b></td>'+
													   '<td>'+data[0].DIAS_CREACION+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>CONTROLADO</b>: '+ctrl+'</td>'+
													   '<td><b>INSTITUCIONAL</b> :'+ins+'</td>'+
													 '</tr>'+
													'</tbody>'+
												  '</table>'+
											'</div>'+											
										'</div>'+
										'<div class="col-lg-6">'+
										    '<div class="panel panel-danger">'+
										     '<div class="panel-heading">DATOS DE VENTA</div>'+
											      '<table class="form" width="100%" align="center">'+
													'<tbody>'+											  
													 '<tr>'+
													   '<td><b>VLR BRUTO</b></td>'+
													   '<td>'+formatNum(vunit,'$')+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>VLR NETO SIN IVA</b></td>'+
													   '<td>'+formatNum(v1,'$')+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>VLR NETO FINANCIERO</b></td>'+
													   '<td>'+formatNum(v4,'$')+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>VLR DESCUENTO</b></td>'+
													   '<td>'+formatNum(v3,'$')+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>VLR IVA</b></td>'+
													   '<td>'+formatNum(v2,'$')+'</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>PORCENTAJE DCTO</b></td>'+
													   '<td>'+dcto+'%</td>'+
													 '</tr>'+
													 '<tr>'+
													   '<td><b>PORCENTAJE IVA</b></td>'+
													   '<td>'+iva+'%</td>'+
													 '</tr>'+
													'</tbody>'+
												  '</table>'+
											'</div>'+
										'</div>'+
										'<div class="col-lg-6">'+
										    '<div class="panel panel-danger">'+
										       '<div class="panel-heading">DATOS DE INGRESO</div>'+
											     '<table class="form_laf" width="100%" align="center">'+
													'<thead>'+											  
														 '<tr>'+
														   '<th>CENTRO/ALMACEN - LOTE/VENCIMIENTO</th>'+
														   '<th>STOCK</th>'+
														 '</tr>'+
													'</thead>'+
													'<tbody>';
											     for(var i=0; i<=data.length-1; i++){
													tabla+='<tr>'+
															'<td>'+data[i].CENTRO_SUMINISTRADOR+' | '+data[i].ALMACEN+' - '+data[i].LOTE+'  |  '+data[i].VENCIMIENTO+'</td>'+
															'<td>'+data[i].STOCK+'</td>'+
														   '</tr>'
												 }
												 
									 tabla+='</tbody>'+ 
									       '</table>'
									      '</div>'+
									    '</div>'+
									'</div>'+
							 '</div>';
					
			
		  }else{//tabla de contenido de kits
		    var tabla = '<table class="form_laf" width="100%" align="center">'+
						 '<thead>'+
						   '<tr>'+
						     '<th>CODIGO</th>'+
							 '<th>DESCRIPCION</th>'+
							 '<th>VALOR</th>'+
							 '<th>%IVA</th>'+
							 '<th>%DCTO</th>'+
							 '<th>VALOR NETO</th>'+
							 '<th>CANTIDAD</th>'+
							 '<th>VALOR TOTAL</th>'+
						   '</tr>'+
						  '</thead>'+
					  '<tbody>';
		     for(var i=0; i<=data.length-1; i++){
				tabla+='<tr>'+
						'<td>'+data[i].CODIGO_MATERIAL+'</td>'+
						'<td>'+data[i].DESCRIPCION+'</td>'+
						'<td>'+formatNum(data[i].VALOR_UNITARIO,'$')+'</td>'+
						'<td>'+data[i].IVA+'</td>'+
						'<td>'+data[i].DESCUENTO+'</td>'+
						'<td>'+formatNum(data[i].VALOR_NETO,'$')+'</td>'+
						'<td>'+data[i].CANTIDAD+'</td>'+
						'<td>'+formatNum((parseFloat(data[i].VALOR_NETO)*parseInt(data[i].CANTIDAD)),'$')+'</td>'+
					   '</tr>'
			 }
			 tabla+='</tbody>'+
					'</table>';
		 }
		    $('#ContenidoInfoMateriales').html(tabla);
			$('#ModalInfoMaterial').modal('show');
		}
  });
}
function FiltrosTipoPedidos(tipo){
	//8
 var valor = 0;
 var valor_total = 0;
 if(tipo == 'A'){
	  $("#tableRescueTerceros tr:gt(0)").each(function(index, element) {
	     $(this).show();
		 //console.log('-='+$(this).find("td").eq(4).html())
		    valor   = $.trim(unformatNum($(this).find("td").eq(4).html()));
			 valor_total += parseFloat(valor);
		 
	  })
	  $("#VtotalTerceros").html('<div class="alert alert-danger" role="info"><b>VALOR TOTAL: '+formatNum(valor_total,'$')+'</b></div>');;
 }else{
	 $("#tableRescueTerceros tr:gt(0)").each(function(index, element) {
		  tipoPed = $.trim($(this).find("td").eq(8).html());
		  
		  if(tipoPed != tipo){
			$(this).hide();
		  }else{
			$(this).show();
			valor   = $.trim(unformatNum($(this).find("td").eq(4).html()));
			valor_total += parseFloat(valor);
		  }	
	 });
	  $("#VtotalTerceros").html('<div class="alert alert-danger" role="info"><b>VALOR TOTAL: '+formatNum(valor_total,'$')+'</b></div>');
 }
}
function Destinatarios(codSap,ciudad,direccion){ 
	
	$.ajax({
			url     : "../models/PW-LAF.php",
			global  : false,
			type    : "POST",
			data   : ({ 
						 op    : "B_DESTINATARIO",
						 codSap: $.trim(codSap)
			}),
		beforeSend:function(){
			$("#txt_destinatario").attr("disabled",true);
		},
		dataType:	"json",
		async	:	true,
		success	: function(data){// alert(JSON.stringify(data));
		
			
		    var destino = '<option value="0" selected>Principal - '+ciudad+' - '+direccion+'</option>';
			
			if(data.length>0){
				
				d=data[0];
				
				if(!d.error){
				   	
					datos=d.data;
					
					for(var i=0; i<datos.length;i++){
							destino+= '<option value="'+datos[i].id+'">alterna '+i+' - '+datos[i].direccion+'</option>';
					}
					
					$("#txt_destinatario").html(destino);
				
				}else{
					Swal.fire('Error',d.mensaje,'error');
				}
				
			}else{
				Swal.fire('Alerta!','No se generaron datos de Destinatario','warning');
			}
			$("#txt_destinatario").attr("disabled",false);

			//$("#txt_destinatario select").val(0);
		}
	}).fail(function(data){
		//console.log(data);
		$("#txt_destinatario").attr("disabled",false);
	});
}



/**/
function Limpiar(){
	$("#txt_cliente").focus();
	//Organizacion de ventas traida desde el menu
	$("#Organizacion").val(parent.parent.$("#org").val());
	//Datos del pedido
	$("#txt_bproductos").val('');
	$("#txt_total").val('$0');
	$("#txt_numero").val('0');
	$("#txt_numero_sap").val('0');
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
	
	$("#txt_codigoSap").val('');
	$("#txt_institucional").val('');
	$("#txt_controlado").val('');
	$("#txt_destinatario").html('');
	$("#txt_destinatario").attr('disabled',false);
	//Deshabilitar pestañas---------------------------------
		$("#liProductos").addClass("disabled disabledTab");
		$("#btnProductos").removeAttr("data-toggle","tab");
		$("#liPedidos").addClass("disabled disabledTab");
		$("#btnPedidos").removeAttr("data-toggle","tab");
	//------------------------------------------------------
	$('#txt_cliente').prop('readonly', false);
	$("#txt_oficina").attr('disabled',false);
	var DepId = $("#Dpto").val(); 
	if(DepId == 10){
	 //CargarClienteNit($("#Nit").val(),'c');		
	}else{
	 $('#txt_cliente').val('');
	}
	//Control de visualizacion de cupo de credito 
	if(DepId != 10 //Clientes 
	&& DepId != 11 //Transferencistas Internas
	&& DepId != 13 //Transferencistas Externas
	&& DepId != 9){//Proveedores
		$("#trCondicion").show();
		$("#trCupo").show();
		$("#trTipoPed").hide();
		$("#btnEstadisticas").show();
	}else{
	    $("#trCondicion").hide();
		$("#trCupo").hide();
		$("#trTipoPed").hide();
		$("#btnEstadisticas").hide();
	}
	//Control de visualizacion de eventos de mercadeo
	if(DepId != 11 //Transferencistas Internas
	&& DepId != 13 //Transferencistas Externas
	&& DepId != 9){//Proveedores
		$('[href="#dvEventos"]').closest('li').show();
		$("#separadorEventos").show();
	}else{
		$('[href="#dvEventos"]').closest('li').hide();
		$("#separadorEventos").hide();
	}
	if($.trim($("#Rol").val()) == 9 || $.trim($("#Rol").val()) == 11){ //Transferencistas y proveedores
	   $("#btnEditar").hide();
	   $("#btnTempTerceros").hide();
	   $("#btnAddEntregas").hide();
	   $("#separadorEntregas").hide();
	   //$("#btListaFacts").hide();
	   $("#separadorFacturas").hide();
	   $("#btnMenu5").hide();
	   $("#btnMenu6").hide();
	   $("#btnMenu7").hide();
	   $("#btnMenu8").hide();
	}else if($.trim($("#Rol").val()) == 10){// Clientes
	   $("#btnEditar").hide();
	   $("#btnTempTerceros").hide();
	   $("#btnAddEntregas").hide();
	   $("#separadorEntregas").hide();
	   $("#btnMenu5").hide();
	   $("#btnMenu6").hide();
	   $("#btnMenu7").hide();
	   $("#btnMenu8").hide();
	}
	//alert($.trim($("#Rol").val()) )
	//---eliminar pedidos y eliminar OT
	if($.trim($("#Rol").val()) == 1  || $.trim($("#Rol").val()) == 3  || $.trim($("#Rol").val()) == 13 ){
	  $("#btnMenu5").show();
	  $("#btnEliminaOT").show();
	}else{
	  $("#btnMenu5").hide();
	  $("#btnEliminaOT").hide();
	}
	//------------------------------------------------
	$(".form-control").attr("disabled",false);
	$("#n_resultados").text("");
	
	var oficina = '';
	if(parent.parent.$("#org").val() == '1000'){
	  oficina = '<option value="1100">MONTERIA</option>'+
	            '<option value="1200">CARTAGENA</option>';
	}else{
	  oficina = '<option value="2100">MEDELLIN</option>'+
	            '<option value="2200">BOGOTA</option>';
	}
	$("#OficinaEntregas").html(oficina);
	$("#TxtIntegracion").val('N');
	$("#TxtIntegracion").attr('disabled',false);
	/*limpiar formulario de laf*/
	$("#txt_oficina_laf").val("");
	$("#txt_destinatario_laf").val("");
	$("#txt_tel_laf").val("");
	$("#txt_mail_laf").val("");
	$("#txt_cupo_laf").val("");
	$("#txt_plazo_laf").val("");
	$("#tb_tercero_laf").hide();
	$("#tb_tercero").show();
}

//Funcion de activacion de Tabs
function activaTab(tab){
    $('.nav-tabs a[href="#' + tab + '"]').tab('show');
}

function validarSiNumero(numero){
	x=0;
	if (/^([0-9])*$/.test(numero)){
	   x=1;
	}
	return x;
 }
/****************************************************/

function DataPedidosLaf(numero){
	
	  $.ajax({
			url		: "../models/PW-LAF.php",
			global	: false,
			type	: "POST",
			data 	: ({ 
			 			op 			: "I_PED_LAF",
						id_medico	: $("#id_medico").val(),
						txt_nit		: $("#txt_nit").val(),
						numero_tmp  : numero
			}),
			dataType: "html",
			async	: true,
			success	: function(data){}
		  
	  }).fail(function(data){
		  console.error(data);
	  });
	
}
//********************************************************

function EliminarPW(numero){
	
  $.ajax({ 
	type     : "POST",
	url      : "../models/PW-LAF.php",
	global   : false,
	data     : ({
		op     : 'D_PEDIDO',
		numero : numero
	}),
	dataType: "html",
	async:true,
	success: function(data){
		if(data==0){
		  Swal.fire("Excelente", "Pedido eliminado correctamente!", "success"); 
		  DeleteAllItem(numero);
		  Temporales();
		}else{
		   Swal.fire("Error", "Error al intentar eliminar pedido!", "error");  
		}
	}
  }).fail(function(data){
	 console.error(data);	
  });
}

//*********************************************************

function EliminarPedido(){	
	var numero     = $.trim($("#ped_numero").val()); 
	var opc        = $.trim($("#ped_transferido").val()); 
	var numero_sap = $.trim($("#ped_numero_sap").val()); 
	var gestion    = $.trim($("#ped_gestion").val());
    $("#ModalOpciones").modal("hide");
   Swal.fire({
         title : "Desea eliminar el pedido #"+numero,   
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
	  if (result.value) {
		 if(opc == 0){
			EliminarPW(numero);
		 }else{
		    EliminarSAP(numero_sap,numero);
		 }
		 if(gestion == 'T'){
			 GestionPedidos();
		 }else if(gestion == 'P'){
		   Temporales();
		 }
		 //activaTab("dvClientes");
		 Limpiar();
	  }else{
		  Swal.fire("Cancelado", "La operacion ha sido cancelada!", "error");  
	  }
	});
}

//Envio de Email de anulacion de pedidos
function EnviarMailAnulacion(tipo,numero,texto){
 $.ajax({ 
	type	: "POST",
	url     : "../models/PW-LAF.php",
	global	: false,
	data : ({
		  op  : "EMAIL",
		  tipo 		: tipo,
		  numero 	: numero,
		  texto  	: texto
	}),
	dataType: "html",
	async	:true,
	success	: function(data){
		
	}
 }).fail(function(data){
	 console.error(data);	
  });
}


function EliminarSAP(numero_sap,numero){
 $.ajax({ 
	type		: "POST",
	encoding	:"UTF-8",
	url			: "../models/WS-PWLAF.php",
	global		: false,
	data : ({
		op     : 'ELIMINAR',
		numero : numero_sap
	}),
	dataType: "json",
	async:false,
	success: function(data){
		if(data.Tipo != 'S'){
		  Swal.fire("Error",data.Msj, "error");  
		}else{


		  EnviarMailAnulacion('E',numero,'Pedido eliminado');
		  EliminarPW(numero);		
		}		
	}
}).fail(function(data){
	console.error(data);	
}); 
}

function NotaRapida(){	
 var nota  = $.trim($("#NotasRapidas").val());
 var nump  = $.trim($("#ped_numero").val());
 var nums  = $.trim($("#ped_numero_sap").val());
 var entr  = $.trim($("#ped_entrega").val());
 //if(entr == '' || entr == 0 || entr == '0'){
   $.ajax({ 
        type: "POST",
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		data : ({ 
		   op   : "U_NOTAS",
		   nota : nota,
		   nump : nump
		}),
		dataType: "html",
		async:false,
		success: function(data){
			if(nums!=0){
			  Guardar('D');
			}else{
			  Swal.fire('Excelente','Nota actualizada con éxito.','success');
			}
		}
	});
 /*}else{
   Swal.fire('Opps','El pedido ya posee entrega, no puede modificarse la nota!','error');
 }*/
}


//*********************************************************
//---------------------------Funcion para insercion del encabezado del pedido
function InsertarEncabezado(){
 var numero  = 0;  
 var usuario = $("#UsrLogin").val();
 var tipoPed = $("#TxtIntegracion").val();
 if(usuario!=''){ 	
	  $.ajax({
			encoding:"UTF-8",
			url: "../models/PW-LAF.php",
			global: false,
			type: "POST",
			data : ({ 
			 op                   : "I_PEDIDO_ENCABEZADO",
			 organizacion_ventas  : $("#Organizacion").val(),
			 oficina_ventas       : $("#txt_oficina").val(),
			 canal_distribucion   : 20,
			 codigo_sap           : $("#txt_codigoSap").val(),
			 destinatario         : $("#txt_destinatario").val(),
			 tipoPed              : tipoPed
			}),
			dataType: "html",
			async:false,
			success: function(data){
		       if((data)>0){
			     numero = data;
				 $("#liPedidos").removeClass("disabled disabledTab");
				 $("#btnPedidos").attr("data-toggle","tab");
				 DataPedidosLaf(numero);
			   }else{
			     Swal.fire('Error','ERROR: Al insertar el encabezado del pedido','error');
			   }
			} 
	  }).fail(function(data){
		  console.error(data);
	  });
 }
 return numero;
}

//---------------------------Funcion que inserta el detalle 
function InsertarDetalle(NumPed,codigo,cant,vlr_unitario,descuento,totalfila,iva){
  var numero = 0;
  $.ajax({
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		type: "POST",
		data : ({ 
			 op           : "I_PEDIDO_DETALLE",
			 NumPed       : NumPed,
			 codigo       : codigo,
			 cant         : cant,
			 vlr_unitario : vlr_unitario,
			 vlr_total    : totalfila,
			 descuento    : descuento,
			 iva          : iva,
			 lista        : $("#txt_lista").val(),
			 oficina      : $("#txt_oficina").val(),
			 canal        : '20'
		}),
		dataType : "html",
		async    : false,
		success: function(data){ //alert(data); return false;
		   if(!isNaN(data)>0){
			 numero = data;
			 //ModificarArray(cant,totalfila,numero,codigo);
		   }else{
		     Swal.fire('error','ERROR: Al insertar el producto - '+codigo,'error');
		   }
		} 
  }).fail(function(data){
	  console.error(data);
  });
  return numero;
}



//Funcion que elimina el detalle del pedido 
function EliminarDetalle(idfila,codigo){
	//alert(idfila+' - '+codigo);
    $.ajax({
		url		: "../models/PW-LAF.php",
		global	: false,
		type	: "POST",
		data 	: ({ 
			op        : "D_PEDIDO_DETALLE",
			idfila    : idfila,
			numero    : $("#txt_numero").val(),
			oficina   : $("#txt_oficina").val(),
			codigo    : $.trim(codigo),
			lista     : $("#txt_lista").val(),
			canal     : '20'
		}),
		dataType: "html",
		async:false,
		success: function(data){
		    if(data>0){
				DeleteAllItem($("#txt_numero").val());
				//modifico
				//ModificarArray(0,0,0,codigo);
			}else{
				
			}		    
			VerificaPedido();			
		}
	}).fail(function(data){
		console.error(data);
	});
}



function DeleteAllItem(numero){
	
    $.ajax({
		url		: "../models/PW-LAF.php",
		global	: false,
		type	: "POST",
		data 	: ({ 
			op        : "V_UTL_COD",
			numero    : numero,
		}),
		dataType: "html",
		async:false,
		success: function(data){//alert(data);
			console.warn(data);
		    if(data>0){
				//modifico
				//ModificarArray(0,0,0,codigo);
			}else{
				
			}		    
			VerificaPedido();			
		}
	}).fail(function(data){
		console.error(data);
	});	
	
}

/****************************************************/
//funcion que carga la imagen de "cargando..."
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

//funcion que desbloquea la pantalla
function UnlockScreen(cadena){
 		  $(".centrado-porcentual").html(' <center><img src="../resources/icons/llorar.png"   /></center><br><center><h3 style="width:90%; padding-left:0; margin-left:0">AL PARECER HA OCURRIDO UN ERROR AL CARGAR LOS '+cadena+', POR FAVOR VUELVE A INTENTARLO</h3>  </center><br>'); 
		  $(".form-control").attr("disabled",false);
		setInterval(DesbloquearPantalla,3000);	
}

function tab_table(ob,e){
	
	tecla = (document.all) ? e.keyCode : e.which; 
	
	fila=$(ob).parent().parent();
	
	fila_sig=fila.next();
	fila_ant=fila.prev();
	
	switch(tecla){
		
		case 38:
			if(fila_ant){
				fila_ant.find("td").find("input").focus();
				fila_ant.find("td").find("input").select();
				return;
			}
			
		break;
		case 40:
			
			if(fila_sig){
				fila_sig.find("td").find("input").focus();
				fila_sig.find("td").find("input").select();
				return;
			}
			
		break;
		case 13:
			if(fila_sig){
				fila_sig.find("td").find("input").focus();
				fila_sig.find("td").find("input").select();
				return;
			}
		break;
	}
	
	e.preventDefault();
	
}
//****************************************************

function select_fila(ob){
	
	$(".table_laf tr").find("td").removeClass("table_laf_select");
	$(ob).parent().parent().find("td").addClass("table_laf_select");
	
}
//*********************************************************

//--------------Funcion que actualiza el detalle del pedido
function ActualizarDetalle(idfila,cant,totalfila,codigo){	
	$.ajax({
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		type: "POST",
		data : ({ 
			op        : "U_PEDIDO_DETALLE",
			idfila    : idfila,
			cant      : cant,
			vlr_total : totalfila,
			oficina   : $("#txt_oficina").val(),
			codigo    : codigo,
			numero    : $("#txt_numero").val(),
			lista     : $("#txt_lista").val(),
			canal     : '20'
		}),
		dataType : "html",
		async    : false,
		success: function(data){// console.log(data);
		 // ModificarArray(cant,totalfila,idfila,codigo);
		}
	}).fail(function(data){
		console.error(data);
	});
}
//*********************************************************
function AddProducto(pcodigo,
					 pvalor,
					 piva,
					 pdcto,
					 pcant,
					 pneto,
					 pstock,
					 pvrlped,
					 pidped,
					 pbonifica,
					 pcantbon,
					 pcantreg,
					 pstobon){ 
	
					 
  var oficina         = $("#txt_oficina").val();
  var codigo          = pcodigo;
  var cant            = isNaN(pcant) || pcant == ''  ? 0 : parseInt(pcant); 
  //Variables de control de envio de bonificacion-
  var Bonifica        = pbonifica;
  var CantBonifica    = pcantbon;
  var CantRegular     = parseInt(pcantreg);
  var StockBonifica   = pstobon;     
  //Verificacion de aumento de cantidad segun bonificacion
  if((cant > 0) && (cant < CantRegular)){
	if(confirm("Este producto tiene una oferta "+CantRegular+" + "+CantBonifica+" desea aumentar su cantidad para que no deje perder esta promoción")){ 
		cant = CantRegular; 
		$("#CAF"+pcodigo).val(cant);
	}
  }
  var vlr_unitario    = pvalor;
  var iva             = piva;
  var descuento       = pdcto;    
  var precio          = pneto;
  var stock           = parseInt(pstock);
  var totalfila       = parseFloat(precio)*parseInt(cant);
  var totalped        = unformatNum($("#txt_total").val());
  var totalfila_antes = isNaN(unformatNum($('#TOF'+pcodigo).val())) || unformatNum($('#TOF'+pcodigo).val()) =='' ? 0 : unformatNum($('#TOF'+pcodigo).val());
  var NumPed          = $("#txt_numero").val();
  var idfila          = 'IDF'+pcodigo;  
  //----------------------------------------------
  //return false;
  //console.warn(cant);
  if(cant>0){//validacion de cantidad mayor a cero
	    var CantRegalar = parseInt(parseInt(parseInt(cant)/parseInt(CantRegular))*parseInt(CantBonifica));
		var swb = 0;		
		if(parseInt(Bonifica)==1){
			if(CantRegalar<=parseInt(StockBonifica)){
			  swb = 0;
		    }else{
				swal({
					  title : 'INFORMACIÓN',
					  type  : 'info',
					  html  : '<table border="0"  width="100%">'+
							   '<tr>'+
								'<td colspan="4" align="justify">'+
								       'Señor usuario, tenga en cuenta que la cantidad disponible de bonificado'+
									   ' es inferior a la ingresada, lo que significa que solo llegarán <b>'+StockBonifica+'</b> '+
									   'unidades de bonificación, si no esta de acuerdo con esto por favor modificar '+
									   'la cantidad de producto valorado.'+
							    '</td>'+
							   '</tr>'+
							   '</table>',
					  showCloseButton: true,
					  confirmButtonText:'Ok'
					});
		    }
		}else{
			swb = 0;
		}
	    totalped = (totalped-totalfila_antes) + totalfila;
		$("#TOF"+pcodigo).val(formatNum(totalfila,'$'));
		$("#txt_total").val(formatNum(totalped,'$'));
		//------------Encabezado----------------------------------------------------------------------------
		if(NumPed == 0){
		  //Se inserta el encabezado
		   NumPed = InsertarEncabezado();
		   $("#txt_numero").val(NumPed);
		}
		//-----------Detalle--------------------------------------------------------------------------------
     	if($("#"+idfila).val() == 0){
		   //Se inserta la fila 
			idfila = InsertarDetalle(NumPed,codigo,cant,vlr_unitario,descuento,totalfila,iva);
			$("#IDF"+pcodigo).val(idfila);//
		}else{
		  //Se actualiza la fila
		    var id = $("#IDF"+pcodigo).val();
			ActualizarDetalle(id,cant,totalfila,codigo);
		}

  }else{
	  //Elimina
		totalped = totalped - totalfila_antes;
		$("#txt_total").val(formatNum(totalped,'$'));
		$("#CAF"+pcodigo).val(''); // input catidad
		$("#TOF"+pcodigo).val(''); // input total
		//Se elimina la fila 
	  	//console.log($('#IDF'+pcodigo).val()+'   '+pcodigo);
		EliminarDetalle($('#IDF'+pcodigo).val(),pcodigo);
		$("#IDF"+pcodigo).val(0);  // input id fila
  }
}


//---------------------------------Funcion para busqueda de productos 
function BuscarProductos(){
	
 var desc   = $.trim($("#txt_bproductos").val());
 var bodega = $("#txt_oficina").val();
 var lista  = $("#txt_lista").val();
 var numero = $("#txt_numero").val();
 var eps    = $("#txt_institucional").val();

 var ctrl   = $("#txt_controlado").val();
 var top    = $("#txt_reg").val();
 var orden  = $("#txt_orden").val(); 
 /*------------Filtros de busqueda-------------------------------------------------*/
 var f_sto  = 0;
 var f_dto  = 0;
 var f_bon  = 0;
 var f_bar  = 0;
 if($("#DvChkStock").hasClass('DivCheckBoxTrue')){f_sto = 1;}
 if($("#DvChkDctos").hasClass('DivCheckBoxTrue')){f_dto = 1;}
 if($("#DvChkBonif").hasClass('DivCheckBoxTrue')){f_bon = 1;}
 if($("#DvChkBarras").hasClass('DivCheckBoxTrue')){f_bar = 1;}
 var TipoPed = $("#TxtIntegracion").val();
 /*-----------Filtro de caso para productos regulares o Kits-----------------------*/
  var op_sw = 'B_PRODUCTOS';
  var op_inf = 0;
  if($("#DvChkKits").hasClass('DivCheckBoxTrue')){op_sw = 'B_PRODUCTOS_KIT'; op_inf = 1;}
 /*--------------------------------------------------------------------------------*/
   $.ajax({
			type    : "POST",
			encoding: "UTF-8",
			url     : "../models/PW-LAF.php",
			async   : true,
			dataType: "json",
		beforeSend  : function(){
		  // LoadImg('CARGANDO PORTAFOLIO...'); 
			$("#txt_bproductos").attr("disabled",true);
			d=new Date();
			//console.log(d);
		},
		data: {
			op     : op_sw,
			desc   : desc,
			bodega : bodega,
			lista  : lista,
			numero : numero,
			eps    : eps,
			ctrl   : ctrl,
			f_sto  : f_sto,
			f_dto  : f_dto,
			f_bon  : f_bon,
			f_bar  : f_bar,
			top    : top,
			orden  : orden,
			TipoPed:TipoPed
		},
		success: function(data){  // swal('',data,'');     
			//console.log(data);
		
			var n=1;
			cl='glyphicon-triangle-bottom';
			
			if($("#DvChkKits").hasClass('DivCheckBoxTrue')){op_sw = 'B_PRODUCTOS_KIT'; op_inf = 1;}	
  				var tabla = '<table class="table_laf table-sm datos" cellpadding="1" cellspacing="0" align="center" width="100%" id="tableProd">'+
						  '<thead>'+
							'<tr>'+
							 '<th data-breakpoints="xs"><span>CODIGO</span></th>';
							   if (parseInt(n)==1){
						         tabla+='<th onclick="ordenar(1,this)" class="glyphicon '+cl+' ordenArr">DESCRIPCION</th>';
							   }else{
							     tabla+='<th onclick="ordenar(1,this)" class=" ordenArr">DESCRIPCION</th>'; 
							   }
							   if(parseInt(n)==2){
							     tabla+='<th data-breakpoints="xs" onclick="ordenar(2,this)" class="glyphicon '+cl+' ordenArr">VALOR</th>';
							   }else{
								 tabla+='<th data-breakpoints="xs" onclick="ordenar(2,this)" class=" ordenArr">VALOR</th>'; 
							   }
							     tabla+='<th data-breakpoints="xs">IVA</th>';
							   if (parseInt(n)==3){
								 tabla+='<th data-breakpoints="xs" onclick="ordenar(3,this)" class="glyphicon '+cl+' ordenArr">DCTO</th>';
							   }else{
								 tabla+='<th data-breakpoints="xs" onclick="ordenar(3,this)" class="ordenArr">DCTO</th>';
							   }
							     tabla+='<th data-breakpoints="xs">VNETO</th>';
							   if(parseInt(n)==4){
							     tabla+='<th data-breakpoints="xs" onclick="ordenar(4,this)" class="glyphicon '+cl+' ordenArr">STOCK</th>';
							   }else{
								 tabla+='<th data-breakpoints="xs" onclick="ordenar(4,this)" class="ordenArr">STOCK</th>'; 
							   }
							 
							 tabla+='<th style="width:20px;">CANTIDAD</th>'+
							 '<th style="width:120px;" data-breakpoints="xs">TOTAL</th>'+
							 '<th data-visible="false">ID</th>'+ /**/
							 '<th data-breakpoints="xs">INFO</th>';
							 /*if($("#Rol").val()=='10' || $("#Dpto").val()=='11'){} else {
								 tabla+='<th data-breakpoints="xs">SHOPING</th>';
							 }*/
							 tabla+='</tr>'+
						  '</thead>'+
						  '<tbody>';
			
			 var op_inf = 0;
			 var Bonifica = 0; 
			 idx_tab=i+100;
		   for(var i=0;i<data.length;i++){
			   d=data[i];	
			   
			   
			  	//variable creada para saber si el producto esta o no bonificado
				if(d.cant_pedido == 0){
								d.cant_pedido = '';
								d.vlr_pedido  = '';
				}else{// d.vlr_pedido  = formatNum(d.vlr_pedido,'$');
					   }
			   //****************************************************************

				 if(d.bonificado !=0 && (parseInt(d.stock_bonificado)>=parseInt(d.cant_bonificado))){
					Bonifica = 1;

					img = '<img src="../resources/icons/regalo.png" width="24" heigth="24"'+'onclick="InfoBon(\''+d.descripcion+'\',\''+d.desc_bonificado_n+'\',\''+d.stock+'\',\''+d.stock_bonificado+'\',\''+d.condicion_b+'\',\''+d.stock_prepack+'\')" align="absmiddle">';
				 }else{
						 Bonifica = 0;
						 img      = '';
					   }

				var img_desc = '';
				if(parseInt(d.descuento_adg) > 0){
				  img_desc = '<span class="glyphicon glyphicon-star-empty alert-warning" aria-hidden="true"></span> <b>%</b> ';
				}else{
				  img_desc = '';
				}
		
			   tabla+='<tr >'+
					  /*0*/ '<td>'+d.codigo_material+'</td>'+
					  /*1*/ '<td>'+img+' '+img_desc+ ' '+d.descripcion+'</td>'+
					  /*2*/ '<td style="background-color:#64D4F7">'+formatNum(d.valor_unitario,'$')+'</td>'+
					  /*3*/ '<td>'+d.iva+'</td>'+
					  /*4*/ '<td>'+d.descuento+'</td>'+
					  /*5*/ '<td style="background-color:#95F3E8">'+formatNum(d.valor_neto,'$')+'</td>'+
					  /*6*/ '<td>'+d.stock+'</td>'+
					  /*7*/ '<td>'+
						      '<input type="text" id="CAF'+d.codigo_material+'" onKeyPress="return vnumeros(event)" '+
							      'value="'+d.cant_pedido+'" class="form-control  form-control-sm" onfocus="select_fila(this)" autocomplete="off"  onkeyup="tab_table(this,event)" tabindex="'+(idx_tab+1)+'"'+
							      'onBlur="AddProducto(\''+$.trim(d.codigo_material)+'\',\''+
								                           $.trim(d.valor_unitario)+'\',\''+
														   $.trim(d.iva)+'\',\''+
														   $.trim(d.descuento)+'\',this.value,\''+
														   $.trim(d.valor_neto)+'\',\''+
														   $.trim(d.stock)+'\',\''+
														   $.trim(d.vlr_pedido)+'\',\''+
														   $.trim(d.id_pedido)+'\',\''+
														   $.trim(Bonifica)+'\',\''+
														   $.trim(d.cant_bonificado)+'\',\''+
														   $.trim(d.cant_regular)+'\',\''+
														   $.trim(d.stock_bonificado)+'\')" >'+
						    '</td>'+
					  /*8*/ '<td>'+'<input type="text" class="form-control" id="TOF'+d.codigo_material+'" value="'+formatNum(d.vlr_pedido,'$')+'" disabled readonly>'+
							'</td>'+					 
					  /*9*/ '<td>'+
					            '<input type="text" class="form-control" value="'+d.id_pedido+'" id="IDF'+d.codigo_material+'" disabled readonly>'+
							'</td>'+		
					 /*10*/ '<td>'+
								'<button type="button" class="btn btn-default"  onClick="InfoMaterial(\''+$.trim(d.codigo_material)+'\',\''+
																												$.trim(d.valor_unitario,'$')+'\',\''+
																												$.trim(d.iva)+'\',\''+
																												$.trim(d.descuento)+'\',\''+
																												$.trim(d.descripcion)+'\',\''+
																												$.trim(d.stock)+'\','+
																												op_inf+')">'+
								  '<span class="glyphicon glyphicon-plus" aria-hidden="true"></span>'+
								'</button>'+
							'</td>';
							
							/*if($("#Rol").val()=='10' || $("#Dpto").val()=='11'){} 
			   				else {
								
								tabla+='<td>'+'<button type="button" class="btn btn-default" onClick="ShopingPrecios(\''+$("#txt_codigoSap").val()+'\',\''+
																							$.trim(d.codigo_material)+'\',\''+
																							$.trim(d.valor_unitario)+'\',\''+
																							$.trim($("#txt_lista").val())+'\',\''+
																							$.trim($("#UsrLogin").val())+'\','+
																							op_inf+')">'+
			                     '<span class="glyphicon glyphicon-star" aria-hidden="true"></span></button>'+
								'</td>';
							}*/
					    tabla+='</tr>';
				}//for(var i=0; i<=filas.length; i++){

				tabla+='</tbody>'+ 
					'</table>';
				$("#dvResultProductos").html(tabla);
				$('#tableProd').footable();
				$("#txt_bproductos").attr("disabled",false);
			    $("#tableProd tbody tr:first").find("td").find("input").focus();
				d = new Date();
			   // console.error(d);
				
		}
   }).fail(function(data){
		console.error(data);
	   $("#txt_bproductos").attr("disabled",false);

  });
}
//*******************************************

function CargarClienteSAP(Numero){//alert(Numero);
	$.ajax({
		type	: "POST",
		encoding: "UTF-8",
		url		: "../models/PW-LAF.php",
		dataType: "json",
		data: {
			op     : "B_CLIENTE_SAP",
			Numero : Numero
		},
		async:false,
		success: function(data){//alert(data);return false;
		  if(data!='' && data!=null){
		        $('#txt_cliente').val(data[0].value);
			    $("#txt_nit").val(data[0].nit);
				$("#txt_dir").val(data[0].direccion);
				$("#txt_tel").val(data[0].telefonos);
				$("#txt_mail").val(data[0].email);
				$("#txt_ciudad").val(data[0].ciudad);
				$("#txt_cupo").val(formatNum(data[0].cupo_credito,'$'));
				$("#txt_oficina").html('<option value="'+data[0].bodega+'">'+data[0].bodega_desc+'</option>');
				$("#txt_condicion").val(data[0].condicion_pago);
				$("#txt_lista").val(data[0].lista);
				$("#txt_vendedor").val(data[0].vendedor);
				$("#txt_televendedor").val(data[0].televendedor);
				$("#txt_codigoSap").val(data[0].codigo_sap);				
				$("#txt_descuento").val(data[0].descuento_financiero);
				$("#txt_plazo").val(data[0].dias_pago+' dias');				
				$("#txt_destinatario").attr('enable',true);
				$('#txt_cliente').prop('readonly', true);
				Destinatarios(data[0].codigo_sap,data[0].ciudad,data[0].direccion);
				if(data[0].institucional == 1){$("#txt_institucional").val('SI');}else{$("#txt_institucional").val('NO');}
				if(data[0].controlados == 1){$("#txt_controlado").val('SI');}else{$("#txt_controlado").val('NO');}
				//Activacion de tabs de productos
					$("#liProductos").removeClass("disabled disabledTab");
					$("#btnProductos").attr("data-toggle","tab");
				//-----------------------------------
				$("#ModalEditarPedidos").modal("hide");
		  }else{
		    swal('Error','No existe este numero de pedido','error');
		  }
		}
	});
}

function Rastreo(){
if($("#ped_numero_sap").val()!='' && $("#ped_numero_sap").val()>0){
$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RastreoPedido.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {

			op     : "TRAZABILIDAD",
			numero : $("#ped_numero_sap").val()
		},
		async:false,
		success: function(data){
			$("#txt_org").html(data[0].ORG);
			$("#txt_bodega").html(data[0].BODEGA);
			$("#txt_nit").html(data[0].NIT);
			$("#txt_cod_sap").html(data[0].CODIGO_SAP);
			$("#txt_nombres").html(data[0].NOMBRES+'-'+data[0].RAZON_COMERCIAL);
			$("#txt_direccion").html(data[0].DIRECCION);
			$("#txt_num_ped").html(data[0].NUMERO);
			$("#txt_usuario_ped").html(data[0].USUARIO);
			$("#txt_fecha_ped").html(data[0].FECHA_PEDIDO);
			$("#txt_usuario_ot").html(data[0].USUARIO_OT);
			
			$("#txt_num_ent").html(data[0].NUMERO_ENTREGA);
			$("#txt_usuario_ent").html(data[0].USUARIO_ENTREGA);
			$("#txt_fecha_ent").html(data[0].FECHA_ENTREGA);
			
			$("#txt_usuario_sep").html(data[0].USUARIO_SEPARA);
			$("#txt_numero_ot").html(data[0].NUMERO_OT);
			$("#txt_fecha_ot").html(data[0].FECHA_OT);
			$("#txt_fecha_ini_ot").html(data[0].INI_SEP);
			$("#txt_fecha_fin_ot").html(data[0].FIN_SEP);
			
			$("#txt_usuario_fact").html(data[0].USUARIO_FACT);
			$("#txt_numero_fact").html(data[0].NUMERO_FACT);
			$("#txt_fecha_ini_fact").html(data[0].INI_FACT);
			$("#txt_fecha_fin_fact").html(data[0].FIN_FACT);
			
			$("#txt_usuario_emp").html(data[0].USUARIO_EMPAQUE);
			$("#txt_fecha_ini_emp").html(data[0].FINI_EMPAQUE);
			$("#txt_fecha_fin_emp").html(data[0].FFIN_EMPAQUE);
			$("#txt_bolsas_emp").html(data[0].N_BOLSAS);
			$("#txt_paquetes_emp").html(data[0].N_PAQUETES);
			$("#txt_cajas_emp").html(data[0].N_CAJAS);
			
			$("#txt_").html(data[0].USUARIO_DESP);
			$("#txt_fhini_ent").html(data[0].INI_TRANS);
			$("#txt_fhfin_ent").html(data[0].FIN_TRANS);
			$("#txt_guia").html(data[0].GUIA);
			$("#txt_nota").html(data[0].NOTA_ENTREGA);
		 
			 //$("#ModalOpciones").modal("hide");
			 $("#ModalRastreo").modal("show");
		 }
	});
  }else{
    Swal.fire('Oops','No esposible rastrear un pedido temporal','warning');
  }
}

//**************************************************************

function VisualizarPedido(){
	var num = $.trim($("#ped_numero").val());
	url='../resources/tcpdf/pedidos.php?ped='+num+'&tipo=V';
	$("#iframe_ped").attr("src",url);
	$("#ModalPDF").modal("show");
}
function VisualizarFactura(num){
 var url = '';	
 	if(num!=0){
		Swal.fire({title: "Desea incluir la informacion de domiciliario?",   
			text : "",   
			icon : "question", 		
			confirmButtonColor: "#82ED81",   
			cancelButtonColor: "#FFA3A4",
			confirmButtonText: "Incluir",   
			cancelButtonText: "No Incluir",   
			showLoaderOnConfirm: true,
			showCancelButton: true,  
		  }).then((result) => {
			  if (result.value){
				url = '../resources/tcpdf/factura_tirilla_html.php?num='+num+'&domi=S';
				//$("#ModalOpciones").modal("hide");		
				$("#iframe_fac").attr("src",url);
				$("#ModalPDFfactura").modal("show");	
			  }else{
				url = '../resources/tcpdf/factura_tirilla_html.php?num='+num+'&domi=N';
				//$("#ModalOpciones").modal("hide");		
				$("#iframe_fac").attr("src",url);
				$("#ModalPDFfactura").modal("show");	
			  }
		  });
		
	}else{
		Swal.fire('error','El pedido seleccionado no posee factura','error');
	}
} 

//*******************************************
function RecuperarPedido(){
	//---------------------------------------------------------
	var numero        = $.trim($("#ped_numero").val());
	var valor         = $.trim($("#ped_valor_total").val());
	var destinatario  = $.trim($("#ped_destinatario").val());
	var bodega        = $.trim($("#ped_bodega").val());
	var codigo_sap    = $.trim($("#ped_codigo_sap").val());
	var transferido   = $.trim($("#ped_transferido").val());
	var numero_sap    = $.trim($("#ped_numero_sap").val());	
	var entrega       = $.trim($("#ped_entrega").val());
	var DepId         = $.trim($("#Dpto").val()); 
	if(entrega == 0){	
		//--------------------------------------------------------------		
		$("#txt_numero").val(numero);
		$("#txt_numero_sap").val(numero_sap);
		$("#txt_total").val(formatNum(valor,'$')); 
		//---------------------------------------------------------
		$("#liPedidos").removeClass("disabled disabledTab");
		$("#btnPedidos").attr("data-toggle","tab");		
		$("#ModalOpciones").modal("hide");	
		activaTab('dvPedidos');
		//---------------------------------------------------------
		if(DepId == 10){	
		  $("#txt_cliente").val(codigo_sap);
		 // BuscarProductos();
		}else{
		  CargarCliente(codigo_sap,'c');
		  $("#txt_oficina").html(OfcN);	
		  $("#txt_oficina option[value='"+bodega+"']").attr("selected", true);
		  $("#txt_oficina").attr('disabled',true);
		  $("#txt_oficina").attr('readonly',true);
		 // BuscarProductos();
		  
	  	}

		
		//--------------------------------------------------------------		
		ListarPedido();
		$("#txt_destinatario").val(destinatario);
		$("#txt_destinatario").attr('disabled',true);
		$("#txt_destinatario").attr('readonly',true);
		//BuscarProductos();	 se cancela por hacer el proceso dos veces
		//---------------------------------------------------------
	}else{
      Swal.fire('Cancelado','No es posible recuperar un pedido con procesos posteriores.','error');
	}
}


function CargarCliente(codSAP,sw){	
	$.ajax({
		   type    : "POST",
		   encoding: "UTF-8",
		   url     : "../models/PW-LAF.php",
		   dataType: "json",
		   async   : true,
		   data: {
					op   : "B_CLIENTE",
					org  : $("#Organizacion").val(),
					sw   : 'a',
					term : codSAP,
				},
		  success: function(data){
			   //console.log(data);
			    for(var i=0;i<data.length;i++){
					d=data[0];
					$('#txt_cliente').val(d.value);
					$("#txt_nit").val(d.nit);
					$("#txt_dir").val(d.direccion);
					$("#txt_tel").val(d.telefonos);
					$("#txt_mail").val(d.email);
					$("#txt_ciudad").val(d.ciudad);
					$("#txt_cupo").val(formatNum(d.cupo_credito,'$'));
					$("#txt_oficina").html('<option value="'+d.bodega+'">'+d.bodega_desc+'</option>');
					$("#txt_condicion").val(d.condicion_pago);
					$("#txt_lista").val(d.lista);
					$("#txt_vendedor").val(d.vendedor);
					$("#txt_televendedor").val(d.televendedor);
					$("#txt_codigoSap").val(d.codigo_sap);
					$("#txt_descuento").val(d.descuento_financiero);
					$("#txt_plazo").val(d.dias_pago+' dias');
					$("#txt_destinatario").attr('enable',true);
					$('#txt_cliente').prop('readonly', true);		
					Destinatarios(d.codigo_sap,d.ciudad,d.direccion);	
					if(d.institucional == 1){$("#txt_institucional").val('SI');}else{$("#txt_institucional").val('NO');}
					if(d.controlados == 1){$("#txt_controlado").val('SI');}else{$("#txt_controlado").val('NO');}
				}
			BuscarProductos();
		  }
	});
	
	

}

//********************************************************


//------------------Listar pedido temporal 
function ListarPedido(){
$("#dvResultProductos").html("");
var numero = $("#txt_numero").val();
//alert(numero+'--'+$("#txt_oficina").val()+'--'+$("#txt_lista").val());
$.ajax({
		type	: "POST",
		url		: "../models/PW-LAF.php",
		global	:false,
		async	:true,
		dataType: "json",
		beforeSend: function(){
		   LoadImg('CARGANDO PEDIDO...');  
		},
		data: {
			op     : "S_PEDIDO_DETALLE",
			numero : numero
		},
		success: function(data){//alert(data);return false;
		
		  $("#n_ped_temp").text(data.length);
			
		  if(data!='' && data !=null){
			            var cont    = 0;
						var vtotal  = 0;
						var vunit   = 0;
						var vneto   = 0;
						var vbruto  = 0;
						var ctotal  = 0;
						var tabla   = '';
						var detalle = '';
						var notas   = '';
						var style   = '';
						for(var i=0; i<=data.length-1; i++){
							cont++;
							vtotal+=parseInt(data[i].valor_total);
							vunit +=parseInt(data[i].valor_unitario);
							vneto +=parseInt(data[i].valor_neto);
							ctotal+=parseInt(data[i].cantidad);
							vbruto+=parseInt(data[i].valor_bruto)*parseInt(data[i].cantidad);
							notas  = data[i].notas;
							var Bonifica = 0; //variable creada para saber si el producto esta o no bonificado
							if(data[i].cantidad == 0){
								data[i].cantidad = '';
								data[i].valor_total  = '';
							}else{
								data[i].valor_total  = formatNum(data[i].valor_total,'$');
							}
							if(data[i].bonificado !=0 && (parseInt(data[i].stock_bonificado)>=parseInt(data[i].cant_bonificado))){
							   Bonifica = 1;
							   img = '<img src="../resources/icons/regalo.png" width="24" heigth="24"'+'onclick="InfoBon(\''+data[i].descripcion+'\',\''+
																										   data[i].desc_bonificado+'\',\''+
																										   data[i].stock+'\',\''+
																										   data[i].stock_bonificado+'\',\''+
																										   data[i].condicion_b+'\',\''+
																										   data[i].stock_prepack+'\')" align="absmiddle">';
							}else{
							   Bonifica = 0;
							   img = '';
							}
							if(parseInt(data[i].stock)<parseInt(data[i].cantidad)){
							 style = 'style = "background-color:#FB8A8B;"';
							}else{
						     style = '';
							}
						  //Nueva validacion para codigos bonificados.
						  var clase = ''; 
						  var acces = '';
						  var msj   = '';
						  if(data[i].codigo.substr(0,1)=='2' || data[i].codigo.substr(0,1)=='3' || data[i].tipo == 'K'){
						    clase = 'class="aler alert-warning"'; 
							acces = 'readonly disabled';
							msj   = '<b><i>(GRATIS)</i></b>'
						  }
						  if(data[i].tipo == 'K'){
						    clase = 'class="aler alert-info"'; 
							acces = 'readonly disabled';

							msj   = '<b><i>(KIT)</i></b>'
						  }
						  //-----------------------------------------
						  detalle+='<tr '+clase+'>'+
								   '<td>'+data[i].codigo+'</td>'+
								   '<td>'+img+' '+data[i].descripcion+' '+msj+'</td>'+
								   '<td>'+formatNum(data[i].valor_unitario,'$')+'</td>'+
								   '<td>'+data[i].iva+'</td>'+
								   '<td>'+data[i].descuento+'</td>'+
								   '<td>'+formatNum(data[i].valor_neto,'$')+'</td>'+
								   '<td>'+data[i].stock+'</td>'+
								   '<td>'+
									  '<input '+acces+' '+style+' type="number" id="CAF'+data[i].codigo+'" onKeyPress="return vnumeros(event)" '+
										  'value="'+data[i].cantidad+'" class="form-control" tabindex="'+(i+1)+'"'+
										  'onBlur="AddProducto(\''+$.trim(data[i].codigo)+'\',\''+
																   $.trim(data[i].valor_unitario)+'\',\''+
																   $.trim(data[i].iva)+'\',\''+
																   $.trim(data[i].descuento)+'\',this.value,\''+
																   $.trim(data[i].valor_neto)+'\',\''+
																   $.trim(data[i].stock)+'\',\''+
																   $.trim(data[i].valor_total)+'\',\''+
																   $.trim(data[i].id)+'\',\''+
																   $.trim(Bonifica)+'\',\''+
																   $.trim(data[i].cant_bonificado)+'\',\''+
																   $.trim(data[i].cant_regular)+'\',\''+
																   $.trim(data[i].stock_bonificado)+'\');ListarPedido();" >'+
						           '</td>'+
								   '<td>'+
								     '<input type="text" class="form-control" id="TOF'+data[i].codigo+'" value="'+data[i].valor_total+'" disabled readonly>'+
								   '</td>'+
								   '<td>'+
									 '<input type="text" class="form-control" id="IDF'+data[i].codigo+'" value="'+data[i].id+'" disabled readonly>'+
									'</td>'+
								  '</tr>';
						}
				
		      var NumPed      = $.trim($("#txt_numero").val());
		      var NumPedSAP   = $.trim($("#txt_numero_sap").val());


			  var Rol         = $.trim($("#Rol").val());
			  var btnEliminar = '';
			  if(NumPedSAP == 0){
			      btnEliminar = '<button type="button" class="btn btn-danger btn-sm" onClick="EliminarPW(\''+NumPed+'\'); Limpiar(); activaTab(\'dvClientes\');">'+
								 '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span> Eliminar'+ 
								'</button> ';
			  }else{
				 if(Rol == 1 || Rol == 3 || Rol == 21 || Rol == 13){//1:Administrador | 3:Gerente de ventas | 21:Coordinador pw | 13:Coordinador Televentas
			     btnEliminar = '<button type="button" class="btn btn-danger btn-sm" onClick="EliminarSAP(\''+NumPedSAP+'\',\''+NumPed+'\'); Limpiar(); activaTab(\'dvClientes\');">'+
								 '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span> Eliminar'+ 
								'</button> ';
				 }
			  }
         
				tabla  = '<table class="table_laf" width="100%">'+
				               '<body>'+
							    '<tr>'+
								  '<td colspan="2"><textarea id="Pnotas" class="notas" onblur="UpdNotas(this)" placeholder="Notas de pedido" >'+notas+'</textarea></td>'+
								'</tr>'+
								'<tr>'+
								  '<td>'+
								    '<button type="button" class="btn btn-success btn-sm" onClick="Guardar(\'N\');">'+
									  '<span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar'+ 
									'</button>'+
								  '</td>'+
								  '<td align="right">'+
								    btnEliminar+
								  '</td>'+
								'</tr>'+
								'<tr><td>Subtotal</td><td>'+formatNum(vbruto,'$')+'</td></tr>'+
								'<tr><td>Vlr IVA</td><td>'+formatNum(vtotal-vbruto,'$')+'</td></tr>'+
								'<tr><td>Vlr Total</td><td>'+formatNum(vtotal,'$')+'</td></tr>'+
								'<tr><td>Items</td><td>'+cont+'</td></tr>'+
								'<tr><td>Productos</td><td>'+ctotal+'</td></tr>'+								
							   '</tbody>'+
							'</table>';							 
						tabla+='<table class="table_laf" align="center" id="tablaConfirmar">'+
						    	'<thead>'+
								'<tr>'+
								 '<th data-breakpoints="xs">CODIGO</th>'+
								 '<th>DESCRIPCION</th>'+
								 '<th data-breakpoints="xs">VALOR</th>'+
								 '<th data-breakpoints="xs">IVA</th>'+
								 '<th data-breakpoints="xs">DCTO</th>'+
								 '<th data-breakpoints="xs">VNETO</th>'+
								 '<th data-breakpoints="xs">STOCK</th>'+
								 '<th style="width:20px;">CANTIDAD</th>'+
								 '<th style="width:120px;" data-breakpoints="xs">TOTAL</th>'+
								 '<th data-visible="false">ID</th>'+
							    '</tr>'+
						       '</thead>'+
								 '<tbody>'+detalle+'</tbody>'+
								'</table>';
						$("#dvResultPedidos").html(tabla);
						$('#tablaConfirmar').footable();
						
		  }else{
		    $("#dvResultPedidos").html('<div class="alert alert-danger" role="alert">'+
								  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
								  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									  
								 '</div>');
		  }
		}
   }).done(function() {
	  UnloadImg();
  }).fail(function(data){
	console.error(data);
});
}
//******************************************************

//Funcion para guardar pedido en SAP------------------------------------
function Guardar(opc){
  var numero = 0;
  if (opc == 'D'){
      numero    = $.trim($("#ped_numero").val());
  }else{ 
      numero    = $.trim($("#txt_numero").val());
  }
  
  var op        = ''; 
  var numeroSAP = 0;
  if(VerficarPedido(numero) == 0){
     op = 'NUEVO';
  }else{
	 op = 'MODIFICAR';
     numeroSAP = NumeroSAP(numero);
  }
 
 //alert(op+' - '+numeroSAP)
  if(numero!='' && numero > 0){
	  Swal.fire({title: "Esta seguro de enviar el pedido numero "+numero+"?",   
	        text : "Despues de aceptar no podra reversar la operacion!",   
			icon : "warning", 		
			confirmButtonColor: "#82ED81",   
			cancelButtonColor: "#FFA3A4",
			confirmButtonText: "Enviar!",   
			cancelButtonText: "No Enviar",   
			showLoaderOnConfirm: true,
			showCancelButton: true,  
		  }).then((result) => {
		  if (result.value){
			         $.ajax({ 
						type: "POST",
							encoding:"UTF-8",
							url: "../models/WS-PWLAF.php",
							global: false,
							error: function(OBJ, ERROR, JQERROR){
							// alert(JQERROR+" ");
							console.log(JQERROR);
							},
						    beforeSend: function(){
							   LoadImg('GUARDANDO...');  
							},
							data : ({
								op     : op,
								numero : numero,
								numeroSAP : numeroSAP
							}),
							dataType: "json",
							async:true,
							success: function(data){
							    if(data.Tipo == 'S'){
								  Swal.fire("Excelente!", data.Msj, "success");
								  if(opc == 'D'){
								    consultaOpciones(numero);
								  }else{
								    activaTab("dvClientes");
								    Limpiar();
								  }
								  return false;
								}else{
								   Swal.fire("Oops..!", data.Msj, "error");
								   return false;
								}								
							}
						}).always(function(data){
						   UnloadImg();
						  // console.log(data);	
					    });
				 }else {     
				   Swal.fire("Cancelado", "La operacion de guardado de pedido ha sido cancelada!", "error");   
				 } 
	  })
  }

}

//*************************************************************************

function UpdNotas(ob){
 var nota  = $.trim($(ob).val());
 var nump  = $.trim($("#txt_numero").val());
 if(nump!=''){
   $.ajax({ 
        type		: "POST",
		encoding	:"UTF-8",
		url			: "../models/PW-LAF.php",
		global: false,
		data : ({ 
		   op   : "U_NOTAS",
		   nota : nota,
		   nump : nump
		}),
		dataType: "html",
		async	: false,
		success	: function(data){//console.log(data);
		}
	});

 }
}

//-----------------------------Pedidos temporales pendientes por recuperar
function Temporales(){
   $.ajax({ 
        type: "POST",
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		beforeSend: function(){
		   LoadImg('CARGANDO...');  
		},
		data : ({ 
		   op  : "S_TEMPORALES"
		}),
		dataType: "json",
		async	:true,
		success: function(data){//alert(data);return false;
			//console.log(data);
		 if(data!='' && data !=null){
			var tabla = '<div class="alert alert-warning alert-dismissible" role="alert">'+
						  '<strong>NOTA!</strong> Todos los pedidos que se encuentran para recuperación cuentan con una validez de 24 horas,'+
							   'transcurrido este tiempo serán eliminados de manera automática por nuestro sistema.'+
						 '</div>'+
						 '<div class="btn-group" role="group" aria-label="...">'+
							  '<button type="button" class="btn btn-sm btn-danger"><b>T</b>emporal</button>'+
							  '<button type="button" class="btn btn-sm btn-warning"><b>P</b>edido</button>'+
							  '<button type="button" class="btn btn-sm btn-success"><b>E</b>ntrega</button>'+
							  '<button type="button" class="btn btn-sm btn-info"><b>O</b>rden</button>'+
							  '<button type="button" class="btn btn-sm btn-primary"><b>F</b>actura</button>'+
						 '</div>'+
						 '<div id="VtotalPropios"></div>';
			   tabla += '<table class="table_laf" align="center" id="tableRescue">'+
			             '<thead>'+
						   '<tr>'+
						    '<th>Fecha/Hora</th>'+
						    '<th data-breakpoints="xs">Bodega</th>'+
							'<th data-breakpoints="xs">Numero</th>'+
							'<th>Nombres</th>'+
							'<th data-breakpoints="xs">Valor</th>'+
							'<th data-breakpoints="xs">Destinatario</th>'+							
							'<th data-breakpoints="xs">Transferido</th>'+
							'<th data-breakpoints="xs">Opciones</th>'+
						   '</tr>'+
						 '</thead>'+
						 '<body>';
			var cont  = 0;
			var total = 0;
			var usr   = '';
			var visualizar = '';
			for(var i=0; i<=data.length-1; i++){
				var transfer = '';
				if(data[i].transferido==1){
					if($.trim(data[i].entrega) != '0'){
						if($.trim(data[i].ot) != '0'){
							if($.trim(data[i].factura) != '0'){
								transfer = '<button type="button" class="btn btn-primary btn-sm" onClick="Swal.fire(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
									  '<span aria-hidden="true"><b>F</b></span>'+
									'</button>';
							}else{
						transfer = '<button type="button" class="btn btn-info btn-sm" onClick="Swal.fire(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
									  '<span aria-hidden="true"><b>O</b></span>'+
									'</button>';
							}
						}else{
						transfer = '<button type="button" class="btn btn-success btn-sm" onClick="Swal.fire(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
									  '<span aria-hidden="true"><b>E</b></span>'+
								   '</button>';
						}
					}else{
					  transfer = '<button type="button" class="btn btn-warning btn-sm" onClick="Swal.fire(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
								   '<span aria-hidden="true"><b>P</b></span>'+
								 '</button>';
					}
				 
				}else{
				 transfer = '<button type="button" class="btn btn-danger btn-sm" onClick="Swal.fire(\'Oops\',\'Pendiente por transferir\',\'error\');">'+
							  '<span aria-hidden="true"><b>T</b></span>'+
							'</button>';
				}
				tabla+='<tr>'+				        
				         '<td>'+data[i].fecha_pedido+'</td>'+
						 '<td>'+data[i].bodega+'</td>'+
				         '<td>'+data[i].numero+'</td>'+
						 '<td>'+data[i].cliente+'</td>'+
						 '<td>'+formatNum(data[i].valor_total,'$')+'</td>'+
						 '<td>'+data[i].destinatario+'</td>'+			
						 '<td align="center" width="4%">'+transfer+'</td>'+						
						 '<td align="center" width="4%">'+
							 '<button type="button" class="btn btn-default btn-sm" onClick="AbrirOpciones(\''+$.trim(data[i].numero)+'\');" title="Menu de opciones">'+
							  '<span class="glyphicon glyphicon-th" aria-hidden="true"></span>'+
							'</button>'+
						 '</td>'+
						'</tr>';
						
						
	
				cont++;
				total += parseFloat(data[i].valor_total);
			}
			tabla+='</tbody>'+
			        '</table>';
			
			 $("#DvRecuperables").html(tabla);		
			 $('#tableRescue').footable();	 
			 $("#VtotalPropios").html('<div class="alert alert-danger" role="info"><b>VALOR TOTAL: '+formatNum(total,'$')+'</b></div>');
		 }else{
			 $("#DvRecuperables").html('<div class="alert alert-danger" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									  
									 '</div>');
		 }
		 
		}
	}).done(function(){UnloadImg();}).fail(function(data){
	   console.error(data);
   }).fail(function(data){
	   console.error(data);
   });
}




//*****************************************************
function NumeroSAP(numTMP){
	var result = 0;
     $.ajax({ 
			type: "POST",
			encoding:"UTF-8",
			url: "../models/PW-SAP.php",
			global: false,
			error: function(OBJ, ERROR, JQERROR){
			},
			beforeSend: function(){
			},
			data : ({
				op     : 'NUMERO_SAP',
				numTMP : numTMP
			}),
			dataType: "json",
			async:false,
			success: function(data){
				result = data[0].NUMERO_SAP;
			}
	 }).always(function(data){
	  // console.log(data);
	 });
	 return result;
}

//*****************************************************
function consultaOpciones(pedido){
     $.ajax({ 
        type: "POST",
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){ 
		},
		data : ({ 
		   op      : "S_GESTION_PEDIDOS_UNICO",
		   pedido  : pedido
		}),
		dataType: "json",
		async:true,
		success: function(data){
		     $("#ped_gestion").val(data[0].factura);
			 $("#ped_numero").val(data[0].numero);
			 $("#ped_valor_total").val(data[0].valor_total);
			 $("#ped_destinatario").val(data[0].destinatario);
			 $("#ped_bodega").val(data[0].oficina_ventas);
			 $("#ped_codigo_sap").val(data[0].codigo_sap);
			 $("#ped_transferido").val(data[0].transferido);
			 $("#ped_numero_sap").val(data[0].numero_sap);	
			 $("#ped_entrega").val(data[0].entrega);
			 $("#ped_ot").val(data[0].ot);	
			 $("#ped_factura").val(data[0].factura);	
			 $("#NotasRapidas").val(data[0].notas);
			 if(data[0].entrega == 0){	
			   $("#NotasRapidas").attr('disabled',false);
			   $("#btnNotaRapida").attr('disabled',false);
			 }else{
			   $("#NotasRapidas").attr('disabled',true);
			   $("#btnNotaRapida").attr('disabled',true);
			 }
		}
	 });
}
function AbrirOpciones(numero){ 
	 consultaOpciones(numero);
	 $("#ModalOpciones").modal("show");
}


//*****************************************************

function GestionPedidos(){
$.ajax({ 
        type: "POST",
		encoding:"UTF-8",
		url: "../models/PW-LAF.php",
		global: false,
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		   LoadImg('CARGANDO...');  
		},
		data : ({ 
		   op      : "S_GESTION_PEDIDOS",
		   zona    : $.trim($("#txtZonas").val()),
		   codigo  : $.trim($("#txtCodigoSAP").val()),
		   fh1     : $.trim($("#txtFecha1").val()),
		   fh2     : $.trim($("#txtFecha2").val()),
		   clase   : $.trim($("#txtClasePedido").val()),
		   oficina : $.trim($("#FiltroOficinaVentas").val())
		}),
		dataType: "json",
		async:true,
		success: function(data){//alert(data);$("#DvRecuperablesTerceros").html(data);		return false;
		 if(data!='' && data !=null){
			var tabla = '<table class="form_laf" align="center" id="tableRescueTerceros">'+
			             '<thead>'+
						   '<tr>'+
						    '<th>Fecha/Hora</th>'+
						    '<th data-breakpoints="xs">Bodega</th>'+
							'<th data-breakpoints="xs">Clase - Numero</th>'+
							'<th>Nombres</th>'+
							'<th data-breakpoints="xs">Valor</th>'+
							'<th data-breakpoints="xs">Destinatario</th>'+							
							'<th data-breakpoints="xs">Transferido</th>'+
							'<th data-breakpoints="xs">Opciones</th>'+
							'<th data-breakpoints="xs">Tipo</th>'+
						   '</tr>'+
						 '</thead>'+
						 '<body>';
			var cont  = 0;
			var total = 0;
			var usr   = '';
			var visualizar = '';
			for(var i=0; i<=data.length-1; i++){
				var transfer = '';
				var btnText  = '';
				if(data[i].transferido==1){
					if($.trim(data[i].entrega) != '0'){
						if($.trim(data[i].ot) != '0'){
						if($.trim(data[i].factura) != '0'){
								transfer = '<button type="button" class="btn btn-primary btn-sm" onClick="swal(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
									  '<span aria-hidden="true"><b>F</b></span>'+
									'</button>';
									btnText = 'F';
							}else{
						transfer = '<button type="button" class="btn btn-info btn-sm" onClick="swal(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
									  '<span aria-hidden="true"><b>O</b></span>'+
									'</button>';
									btnText = 'O';
							}
						}else{
						transfer = '<button type="button" class="btn btn-success btn-sm" onClick="swal(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
									  '<span aria-hidden="true"><b>E</b></span>'+
								   '</button>';
								   btnText = 'E';
						}
					}else{
					  transfer = '<button type="button" class="btn btn-warning btn-sm" onClick="swal(\'Excelente\',\'Pedido N° '+data[i].numero_sap+'\',\'success\',);">'+
								   '<span aria-hidden="true"><b>P</b></span>'+
								 '</button>';
								 btnText = 'P';
					}
				}else{
				 transfer = '<button type="button" class="btn btn-danger btn-sm" onClick="swal(\'Oops\',\'Pendiente por transferir\',\'error\');">'+
							  '<span aria-hidden="true"><b>T</b></span>'+
							'</button>';
							btnText = 'T';
				}
				tabla+='<tr>'+
				         '<td>'+data[i].fecha_pedido+'</td>'+
						 '<td>'+data[i].bodega+'</td>'+
				         '<td>'+data[i].clase+' - '+data[i].numero_sap+'</td>'+
						 '<td>'+data[i].cliente+'</td>'+
						 '<td>'+formatNum(data[i].valor_total,'$')+'</td>'+
						 '<td>'+data[i].destinatario+'</td>'+			
						 '<td align="center" width="4%">'+transfer+'</td>'+						
						 '<td align="center" width="4%">'+
							 '<button type="button" class="btn btn-default btn-sm" onClick="AbrirOpciones(\''+$.trim(data[i].numero)+'\');" title="Menu de opciones">'+
							  '<span class="glyphicon glyphicon-th" aria-hidden="true"></span>'+
							'</button>'+
						 '</td>'+
						 '<td>'+btnText+'</td>'+
						'</tr>';
				cont++;
				total += parseFloat(data[i].valor_total);
			}
             tabla+='</tbody>'+
			        '</table>';
			 $("#VtotalTerceros").html('<div class="alert alert-danger" role="info"><b>VALOR TOTAL: '+formatNum(total,'$')+'</b></div>');
			 $("#DvRecuperablesTerceros").html(tabla);		
			 $('#tableRescueTerceros').footable();	
		 }else{
			 $("#VtotalTerceros").html('');

			 $("#DvRecuperablesTerceros").html('<div class="alert alert-danger" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									  
									 '</div>');
		 }
		 
		}
	}).done(function(){
	  UnloadImg();
	});
}

/*   */
function BuscarCliente(dato,opc){
	
	
	 $.ajax({
			url		: "../models/PW-LAF.php",
			global	: false,
			type	: "POST",
			data 	: ({op:'S_TER', dato:dato,opc:opc}),
			dataType: "json",
			async	: true,
		 	beforeSend:function(){
				$(".tab_terceros").attr("readonly","readonly");	
			},
			success: function(data){
			 //alert(data);
				//console.log(data);
				if(data.length>0){
					
						d=data[0];
						
						$("#id_tercero").val(d.id);
						$("#tercero_perfil_tri").val(d.perfil_tributario);
						$("#tercero_tipo_doc").val(d.nit_tipo);
						$("#tercero_nit").val(d.nit);
						$("#tercero_digito").val(d.nit_digito);
						$("#tercero_razon_comercial").val(d.razon_comercial);
					    $("#tercero_nombres").val(d.nombres);
						$("#tercero_apellidos").val(d.apellidos);
						$("#tercero_celular").val(d.telefono1);
						$("#tercero_email").val(d.email);
						$("#tercero_direccion").val(d.direccion);
						 if(d.fecha_cumpleano!=''){
							fecha_cumple=d.fecha_cumpleano;
							fecha_cumple=fecha_cumple.split("-");
							$("#tercero_dia").val(fecha_cumple[0]);
							$("#tercero_dia").trigger("change");
							$("#tercero_mes").val(fecha_cumple[1]);
							$("#tercero_mes").trigger("change");
						 }
						$("#tercero_sexo").val(d.sexo);
					    
					
				}else{
					//limpio el formulario
					LimpiarCliente();
				}
				$(".tab_terceros").attr("readonly",false);	
			}
	}).fail(function(data){
		 console.error(data);
		$(".tab_terceros").attr("readonly",false);	
	 });	
}



 function enter2tab(e) {
	
       if (e.keyCode == 13) {
		  
           cb = parseInt($(this).attr('tabindex'));
    			console.log($(':input[tabindex=\'' + (cb + 1) + '\']').attr("id"));
           if ($(':input[tabindex=\'' + (cb + 1) + '\']') != null) {  
               $(':input[tabindex=\'' + (cb + 1) + '\']').focus();
               $(':input[tabindex=\'' + (cb + 1) + '\']').select();
               e.preventDefault();
    		   return false;
               
           }else{
			
			    if ($('button[tabindex=\'' + (cb + 1) + '\']') != null) {
				   $('button[tabindex=\'' + (cb + 1) + '\']').focus();
				   $('button[tabindex=\'' + (cb + 1) + '\']').select();
				   e.preventDefault();
					 return false;
				}
		   }
       }
   }



function KeyCargarCliente(e){
	
	tecla = (document.all) ? e.keyCode : e.which;
	
	if(tecla==13){
		CrearCliente();
	}
}


function CrearCliente(){
	
	var id					=$("#id_tercero").val();
	var nit					=$("#tercero_nit").val();
	var nit_digito			=$("#tercero_digito").val();
	var nit_tipo			=$("#tercero_tipo_doc").val();
	var perfil				=$("#tercero_perfil_tri").val();
	var razon_comercial		=$("#tercero_razon_comercial").val();
	var tercero_nombres 	=$("#tercero_nombres").val();
	var tercero_apellidos	=$("#tercero_apellidos").val();
	var tercero_celular		=$("#tercero_celular").val();
	var tercero_direccion	=$("#tercero_direccion").val();
	var tercero_email		=$("#tercero_email").val();
	var tercero_cumpleanos	=$("#tercero_dia").val()+'-'+$("#tercero_mes").val();
	var tercero_sexo		=$("#tercero_sexo").val();
	var bloqueo=0;
	var Organizacion		=$("#Organizacion").val();
	var oficina				=$("#Ofi").val();
	
	
	if(id>0){
		opc='U_TER';
	}else{
		opc='I_TER';
	}
	
	 $.ajax({
			url		: "../models/PW-LAF.php",
			global	: false,
			type	: "POST",
			data 	: ({op					:opc, 
						id					:id,
					    nit					:nit,
					    nit_tipo			:nit_tipo,
						nit_digito			:nit_digito,
					   	perfil				:perfil,
						nombres				:tercero_nombres,
						apellidos			:tercero_apellidos,
						razon_comercial		:razon_comercial,
						telefono1			:tercero_celular,
						telefono2			:'',
						direccion			:tercero_direccion,
						email				:tercero_email,
						fecha_cumpleano		:tercero_cumpleanos,
						bloqueo				:bloqueo,
						sexo				:tercero_sexo,
						dpto				:'',
						ciudad				:'',
						Organizacion		:Organizacion,
						oficina				:oficina,
						codigo_sap			:'10242273'
					   }),
			dataType: "json",
			async	: true,
		    beforeSend:function(){
				$(".tab_terceros").attr("disabled",true);
			},
			success: function(data){
			 //alert(data);
				//console.log(data);
				if(data.length>0){
					
					
					$("#ModalTerceros").modal("hide");
					LimpiarCliente();
					$("#tercero_nit").val("");
					/*********************************/
					$("#txt_nit").val(nit);
					$("#txt_codigoSap").val('10242273');
					$("#txt_oficina").val(oficina);
					$("#txt_destinatario").html('<option value="0">'+tercero_direccion+'</option>');
					$("#txt_tel").val(tercero_celular);
					$("#txt_mail").val(tercero_email);
					$("#txt_cupo").val(0);
					$("#txt_plazo").val(0);
					$("#txt_dir").val(tercero_direccion);
					if(nit_tipo=='J'){
						$("#txt_cliente").val(razon_comercial);
					}else{
						$("#txt_cliente").val(nit+' '+tercero_nombres+' '+tercero_apellidos);
					}
					
				}else{
					//limpio el formulario
					Swal.fire("Alerta","No se pudo cargar el tercero","warning");
				}
				$(".tab_terceros").attr("disabled",false);
			}
	}).fail(function(data){
		 console.error(data);
		 $(".tab_terceros").attr("disabled",false);
	 });	
	
}



function LimpiarCliente(){
	
	$("#id_tercero").val("0");
	
	$("#tercero_digito").val("0");
	$("#tercero_tipo_doc").val();
	$("#tercero_perfil_tri").val("N");
	$("#tercero_razon_comercial").val("");
	$("#tr_ter_razon_comercial").hide();
	$("#tercero_nombres").val("");
	$("#tercero_apellidos").val("");
	$("#tercero_celular").val("");
	$("#tercero_direccion").val("");
	$("#tercero_email").val("");
	$("#tercero_dia").val("01")
	$("#tercero_mes").val("01");
	$("#tercero_mes").trigger("change");
	$("#tercero_dia").trigger("change");
	$("#tercero_sexo").val("");	
	
}


function TerceroDefault(){
	
	
	$.ajax({
			type	: "POST",
			encoding: "UTF-8",
			url		: "../models/PW-LAF.php",
			dataType: "json",
			data	: {
						term : '10242273',
						op   : 'S_CLIENTE',
						dato : '10242273',
						org  : $("#Organizacion").val(),
						sw   : 's'
			},
			success: function(data){
				
				
				var d=data[0];
				$("#txt_cliente").val(d.value);
				$("#TxtIntegracion").attr('disabled',true); 
				$("#txt_nit").val(d.nit);
				$("#txt_dir").val(d.direccion);
				$("#txt_tel").val(d.telefonos);
				$("#txt_mail").val(d.email);
				$("#txt_ciudad").val(d.ciudad);
				$("#txt_cupo").val(formatNum(d.cupo_credito,'$'));
				//-------------------------------------------------------------------------------------------------------------
				$("#txt_oficina").html(OfcN);	
				$("#txt_oficina option[value='"+d.bodega+"']").attr("selected", true);
				//-------------------------------------------------------------------------------------------------------------
				$("#txt_condicion").val(d.condicion_pago);
				$("#txt_lista").val(d.lista);
				$("#txt_vendedor").val(d.vendedor);
				$("#txt_televendedor").val(d.televendedor);
				$("#txt_codigoSap").val(d.codigo_sap);
				$("#txt_descuento").val(d.descuento_financiero);
				$("#txt_plazo").val(d.dias_pago+' dias');
				Destinatarios(d.codigo_sap,d.ciudad,d.direccion);
				
				if(d.institucional 	== 1){$("#txt_institucional").val('SI');}else{$("#txt_institucional").val('NO');}
				if(d.controlados 	== 1){$("#txt_controlado").val('SI');}else{$("#txt_controlado").val('NO');}
				$("#liProductos").removeClass("disabled disabledTab");
				$("#btnProductos").attr("data-toggle","tab");
				$(".datos_med").attr("disabled",false);
				//-----------------------------------
				//CargarEvento();
				//BuscarProductos();
				//-----------------------------------	
			
			}
	}).fail(function(data){
		 console.error(data);
	});		
		
	
}


function cargarMedico(id){
	
	if(id>0){
		
		 $.ajax({
			type		: 	"POST",
			encoding	:	"UTF-8",
			url			: 	"../models/PW-LAF.php",
			async		:	true,
			dataType	: 	"json",
			beforeSend	: 	function(){
				
			},
			data: {
			   op:'S_MEDICO',opc:2,dato:id
			},
			success: function(data){
				//console.log(data);
				if(data.length>0){
					
					d=data[0];
					$("#id_medico").val(d.id);
					$("#text_busqueda_med").val(d.value);
					$("#text_consultorio").val(d.consultorio);
					$("#text_especialidad").val(d.especializacion);
					$("#ModalTerceros").modal("hide");
				}
				
			}
		 }).fail(function(data){
			 console.error(data);
		 });
		
	}else{
		
		Swal.fire("error","No se ha enviado un identificador de medico","error");
	}
	
	$("#ModalTerceros").modal("show");
	LimpiarCliente()
	
}

function WSInvenTotal(){
 var numero = $("#txt_numero").val();
	
 if(numero>0){
	
	 $.ajax({
			encoding:"UTF-8",
			url: "../models/WS-INVENT-TOTAL.php",
			global: false,
			type: "POST",
			data : ({ 
			 numero:numero
			}),
			dataType: "html",
			async:true,
			success: function(data){
			 //alert(data);
			}
		});
 }
}

$(function(){

	h=$(window).height()*0.8;
	$("#IframeCrearMedico").height(h);
	
    tb = $('.tab_terceros');
    $(tb).keypress(enter2tab);
	
		
	$("#btnTemporales").click(function(){
	  Temporales();
	});
	
	$("#btnPedidos").click(function(){
	  WSInvenTotal();
	  ListarPedido();
	});
	
	$("#FiltroOficinaVentas").change(function(){
	   GestionPedidos();	
	});
	
	$("#btnMenu8").click(function(){
	  var num = $.trim($("#ped_factura").val());
	  VisualizarFactura(num);
	});
	$("#btnMenu9").click(function(){
	  var num = $.trim($("#ped_numero").val());
	  consultaOpciones(num);
	  $.notify({// options
			icon:    'glyphicon glyphicon-warning-sign',
			title: '<strong>ACTUALIZAR INFO PEDIDO '+num+'</strong></br>',
			message: 'Ejecutado correctamente',
			url: '',
			target: '_blank'
		},{// settings	
			delay : 2000,
			type: 'success',
			animate: {
				enter: 'animated fadeInDown',
				exit: 'animated fadeOutUp'
			},
		});
	})
	carga_anios('tercero_anio');
	carga_mes('tercero_mes');	
	carga_dias('tercero_dia',$("#tercero_mes").val(),$("#tercero_anio").val());
	$("#tercero_anio, #tercero_mes").change(function(){ 
	  $("#tercero_dia").html('') 
	  carga_dias('tercero_dia',$("#tercero_mes").val(),$("#tercero_anio").val());
	})
	
	
	$("#txtFecha1,#txtFecha2").val(FechaActual());
	$("#txtFecha1,#txtFecha2").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
	$.key('f2',function(){
		var sw = 0;
		if($("#liProductos").hasClass("disabled")){
			sw = 1;
			//verifico si esta en la pestaña 
			if(!$("#liTerceros").hasClass("disabled")){
				$("#txt_cliente").focus();
				$("#txt_cliente").select();
			}	
		}
		if(sw==0){
			activaTab("dvProductos");
			$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
				var target = e.target.attributes.href.value;
				$(target +' #txt_bproductos').focus();
			});
			$('#txt_bproductos').focus();
			$("#txt_bproductos").val('');
		}	
	});
		
	
	$("#FiltroOficinaVentas,#txt_oficina_laf").html(OficinasVentas('N'));	
	$(".btnTerceros").click(function(){
        $("#ModalTerceros").modal("show");
        setTimeout(function(){
				$("#tercero_nit").focus();
		},500);
	});	


	$('#txt_cliente').keyup(function(){

		var dato=$.trim($(this).val());

		if(dato.length==0){
			Limpiar();
			$(this).removeClass('loading_cliente');
		}
	});
	
	$('#txt_cliente').focusout(function(){
		
		dato=$.trim($(this).val());
		
		if(dato.length==0){
			TerceroDefault();
		}
	});
	
	
	$("#tercero_nit").focusout(function(){
		
		dato=$.trim($(this).val());	
	
		if(dato.length>0){
			BuscarCliente(dato,1);/* parametros dato=nit,cedula opc=1 busca por nit 2 por nombres */
		}
	});
	

	
	$("#cliente_nuevo").click(function(){
		
		v=ValidarFormTercero();
		
		if(v){
			CrearCliente();
		}
		
	});	
	
	$(".DivCheckBox").click(function(){
		 var id = $(this).attr('id');
		 if($(this).hasClass('DivCheckBoxTrue')){
			$(this).removeClass('DivCheckBoxTrue');
		 }else{
			$(this).addClass('DivCheckBoxTrue');
		 }
		 //id del div
		 id = $(this).attr("id");
		 if(id=='DvChkKits'){
			BuscarProductos(); 
		 }
	});
	$("#txt_bproductos").keyup(function(e){
		
		tecla = (document.all) ? e.keyCode : e.which;
		valor = $.trim($(this).val()); 
		if(valor!=""){
			 if($(this).val().length>2){ 
			   if(tecla== 13 ){ 
				 //verifico si solo son numer
				  //busco por codigo sap o codigo de barras
				  if(validarSiNumero(valor)==1){
					  //busco por codigo de barras
					  BuscarProductos(); 
				  }else{
					BuscarProductos();  
				  }

			  } 
		   }		
		}else{
			$("#dvResultProductos").html("");
			$("#n_resultados").text("");
		}  

	});	
		
	
   /*busqueda de terceros*/
		$('#txt_cliente,#txtCliente').autocomplete({
			
			 source : function(request,response) {
				    
				 	/*detecto si solo son numeros*/
				     if(validarSiNumero(request.term)==1){
						 sw = 'n'; 	
					 }else{
						 sw = '';
					 }
						
					ajax=$.ajax({
							type	: "POST",
							encoding: "UTF-8",
							url		: "../models/PW-LAF.php",
							dataType: "json",
							data	: {
									term : request.term,
									op   : 'S_CLIENTE',
									dato : request.term,
									org  : $("#Organizacion").val(),
									sw   : sw
								},
							success: function(data){
									response(data);
									ajax=null;
							}
				  	}).fail(function(data){
				    	console.error(data);
				  	});
				},
			minLength: 4,
			search  : function(){$(this).addClass('loading_cliente');},
			open    : function(){$(this).removeClass('loading_cliente');},
			select : function(event, ui){
				        var IdCaja = $(this).attr('id');
						
						if(IdCaja == 'txtCliente'){
							$("#txtCodigoSAP").val(ui.item.codigo_sap);
						}else{
							$("#TxtIntegracion").attr('disabled',true); 						
							$("#txt_nit").val(ui.item.nit);
							$("#txt_dir").val(ui.item.direccion);
							$("#txt_tel").val(ui.item.telefonos);
							$("#txt_mail").val(ui.item.email);
							$("#txt_ciudad").val(ui.item.ciudad);
							$("#txt_cupo").val(formatNum(ui.item.cupo_credito,'$'));
							//-------------------------------------------------------------------------------------------------------------
							$("#txt_oficina").html(OfcN);	
							$("#txt_oficina option[value='"+ui.item.bodega+"']").attr("selected", true);
							//-------------------------------------------------------------------------------------------------------------
							$("#txt_condicion").val(ui.item.condicion_pago);
							$("#txt_lista").val(ui.item.lista);
							$("#txt_vendedor").val(ui.item.vendedor);
							$("#txt_televendedor").val(ui.item.televendedor);
							$("#txt_codigoSap").val(ui.item.codigo_sap);
							$("#txt_descuento").val(ui.item.descuento_financiero);
							$("#txt_plazo").val(ui.item.dias_pago+' dias');
							Destinatarios(ui.item.codigo_sap,ui.item.ciudad,ui.item.direccion);
							if(ui.item.institucional == 1){$("#txt_institucional").val('SI');}else{$("#txt_institucional").val('NO');}
							if(ui.item.controlados == 1){$("#txt_controlado").val('SI');}else{$("#txt_controlado").val('NO');}
							//Activacion de tabs de productos
							$("#liProductos").removeClass("disabled disabledTab");
							$("#btnProductos").attr("data-toggle","tab");
							$(".datos_med").attr("disabled",false);
							//-----------------------------------
							//CargarEvento();
							//BuscarProductos();
							//-----------------------------------	
							activaTab('dvProductos');
					
							setTimeout(function(){
								$("#txt_bproductos").attr("disabled",false);
								$("#txt_bproductos").focus();
							},500)
						}

			}
		});
	
		$('#text_busqueda_med').autocomplete({
			
			 source : function(request,response) {
				   
					ajax=$.ajax({
							type	: "POST",
							encoding: "UTF-8",
							url		: "../models/PW-LAF.php",
							dataType: "json",
							data	: {
									term : request.term,
									op   : 'S_MEDICO_AUTO',
									org  : $("#Organizacion").val()
								},
							success: function(data){
									response(data);
									ajax=null;
							}
				  	}).fail(function(data){
				    	console.error(data);
				  	});
				},
			minLength: 4,
			search  : function(){$(this).addClass('loading_cliente');},
			open    : function(){$(this).removeClass('loading_cliente');},
			select : function(event, ui){
				
				$("#id_medico").val(ui.item.id);
				$("#text_consultorio").val(ui.item.consultorio);
				$("#text_especialidad").val(ui.item.especialidad);
			}
		});	
	
	$('#text_busqueda_med').keyup(function(){
		
		var dato=$.trim($(this).val());
		
		if(dato.length==0){
			$("#nit_medico").val(0);
			$("#text_consultorio").val("");
			$("#text_especialidad").val("");		
		}
	});
	
	
	TerceroDefault();
	
});



