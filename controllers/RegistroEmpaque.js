function CargarEmpacador(){
    sw=false;
	id=$("#TxtIdu").val();
	if(id>0){
  	$.ajax({     
		  url      : "../models/Empaque.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			         op:"s_listar_empacador",
					 bodega : $("#TxtOficina").val(),
					 id:id
		  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data){ 
			   if(data.length>0){
				   var op1 = '';
				   var op2 = '';
				   for(var i=0;i<data.length;i++){
				      d=data[i];
					  op1 +='<option value="'+d.ID+'">'+d.NOMBRES+'</option>';
					  op2 +='<option value="'+d.BODEGA+'">'+d.NOMBRE_BODEGA+'</option>';
				   }//for
				   $("#TxtOficina").html(op2);
				   $("#TxtEmpacador").html(op1);
			   }
			}
		});
	}
}
//

function Limpiar(){
	var op = '';
    switch ($("#TxtOrg").val()){
	 case "1000":
	   op='<option value="1100">Montería</option>'+
	 	  '<option value="1200">Cartagena</option>';
	 break;
	 case "2000":
	   op='<option value="2100">Medellín</option>'+
		  '<option value="2200">Bogotá</option>';
	 break;
	 default:
	   op="<option>sin organización</option>";
	 break;
    }
    $("#TxtOficina").html(op);
	CargarEmpacador();
	$("#TxtCod_sap_cliente").val("");
	$("#TxtNit").val("");
	$("#TxtCliente").val("");
	$("#TxtDpto").val("");
	$("#TxtCiudad").val("");
	$("#numero_h").val("");	
	$("#id_reg_empaque").val("");
	$("#SlcCajas").attr("disabled",true);
	$("#SlcPaquetes").attr("disabled",true);
	$("#TxtSerialcaja").attr("disabled",true);
	$("#TxtNbolsas").attr("disabled",true);
	$("#TxtSerialP").attr("disabled",true);
    $("#SlcCajas").val(1);
	$("#SlcPaquetes").val(1);
	$("#TxtSerialcaja").val(0);
	$("#TxtNbolsas").val(0);
	$("#TxtSerialP").val(0);
	$("#BtnProceso").removeClass("StopG");
	$("#BtnProceso").addClass("StartG");
	$("#BtnProceso").text("Iniciar");
	$(".Fechas").hide();
	$("#fecha_inicio").val(""); 
    $("#fecha_fin").val("");
	$("#TxtNFactura").val("");
	$("#TxtNFactura").focus();
	$("#BtnProceso").show();
	$("#BtnProcesoEditar").hide();
	
	$("#SlcLista").val("");
	$("#SlcPcj").val("");
	$("#SlcVfactura").val("");
	$("#SlcVfletes").val("");
	$("#SlcVActual").val("");
	$("#SlcVCompensa").val("");
	
	$("#SlcCajas").val("1");
	$("#SlcPaquetes").val("");
	$("#TxtSerialcaja").val("");
	$("#TxtNbolsas").val("");
}
//
function CargarDatosFactura(){
    sw=false;
	numero=$("#TxtNFactura").val();
		$.ajax({     
			  url      : "../models/Empaque.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"s_cargar_datos_factura",numero:numero}),
			  dataType : "json",
			  async    : false,
			  success  : function(data){ //alert(data);return false;
				   if(data.length>0){
					   for(var i=0;i<data.length;i++){
						  d=data[i];
						  if($.trim(d.bodega) == $.trim($("#TxtOficina").val())){
						     if(d.id_reg_empaque > 0){
							    if(d.id_usuario == $("#TxtEmpacador").val()){
									
								       $("#TxtNit").val(d.nit);
									   $("#TxtCliente").val(d.razon_comercial);
									   $("#TxtDpto").val(d.departamento);
									   $("#TxtCiudad").val(d.ciudad);
									   $("#numero_h").val(d.numero);
									   $("#TxtCod_sap_cliente").val(d.codigo_sap);
									   DatosFletes(d.codigo_sap);
									   $("#TxtEmpacador").val(d.id_usuario);
									   $("#id_reg_empaque").val(d.id_reg_empaque);
									   $("#BtnProceso").text("Finalizar");
									   $("#BtnProceso").removeClass("StartG");
									   $("#BtnProceso").addClass("StopG");
									   $("#SlcCajas").attr("disabled",false);
									   $("#SlcPaquetes").attr("disabled",false);
									   $("#TxtSerialcaja").attr("disabled",false);
									   $("#TxtNbolsas").attr("disabled",false);
									   $("#TxtSerialP").attr("disabled",false);
									   $("#SlcCajas").val(d.n_cajas);
									   $("#SlcPaquetes").val(d.n_paquetes);

									  if(d.estado == 'T'){
										   $("#BtnProceso").attr("disabled",true);
										   $("#SlcCajas").attr("disabled",true);
										   $("#SlcPaquetes").attr("disabled",true);
										   $("#TxtSerialcaja").attr("disabled",true);
										   $("#TxtNbolsas").attr("disabled",true);
										   $("#TxtSerialP").attr("disabled",true);											   
										   $(".Fechas").show(); 
										   $("#fecha_inicio").val(d.fecha_inicio); 
										   $("#fecha_fin").val(d.fecha_fin); 
									   }else{
										   $(".Fechas").hide();
									   }
								}else{
										console.log("rol ",$("#Rol").val());
									if( $("#Rol").val()!='1' && $("#Rol").val()!='23' ){
									  swal('Oops','La factura ya fue empacada por otro usuario','error');
									  $("#TxtNFactura").val('');
									  $("#TxtNFactura").focus();
									  	
										
									}else{
										    //carga los datos de el empaque
										   //$("#BtnProceso")..text();
										   $("#TxtNit").val(d.nit);
										   $("#TxtCliente").val(d.razon_comercial);
										   $("#TxtDpto").val(d.departamento);
										   $("#TxtCiudad").val(d.ciudad);
										   $("#numero_h").val(d.numero);
										   $("#TxtCod_sap_cliente").val(d.codigo_sap);
										   DatosFletes(d.codigo_sap);
										   $("#TxtEmpacador").val(d.id_usuario);
										   $("#id_reg_empaque").val(d.id_reg_empaque);
										  
										
										   $("#BtnProceso").hide();
										   $("#BtnProcesoEditar").show();
										   $("#SlcCajas").attr("disabled",false);
										   $("#SlcPaquetes").attr("disabled",false);
										   //$("#TxtSerialcaja").attr("disabled",false);
										   //$("#TxtNbolsas").attr("disabled",false);
										   //$("#TxtSerialP").attr("disabled",false);
										   $("#SlcCajas").val(d.n_cajas);
										   $("#SlcPaquetes").val(d.n_paquetes);										
										
										 }

								}
							 }else{
							      $("#TxtNit").val(d.nit);
								  $("#TxtCliente").val(d.razon_comercial);
								  $("#TxtDpto").val(d.departamento);
								  $("#TxtCiudad").val(d.ciudad);
								  $("#numero_h").val(d.numero);
								  $("#TxtCod_sap_cliente").val(d.codigo_sap);
								  DatosFletes(d.codigo_sap);
							 }
							  
						  }else{
						    swal('Oops','La factura no corresponde a la bodega seleccionada','error');
						  }
						/*  alert(d.id_usuario+' != '+$("#TxtEmpacador").val());
						  if($.trim(d.bodega) == $.trim($("#TxtOficina").val())){
									  $("#TxtNit").val(d.nit);
									  $("#TxtCliente").val(d.razon_comercial);
									  $("#TxtDpto").val(d.departamento);
									  $("#TxtCiudad").val(d.ciudad);
									  $("#numero_h").val(d.numero);
									  $("#TxtCod_sap_cliente").val(d.codigo_sap);
									  if(d.id_reg_empaque>0){
										   $("#TxtEmpacador").val(d.id_usuario);
										   $("#id_reg_empaque").val(d.id_reg_empaque);
										   $("#BtnProceso").text("Finalizar");
										   $("#BtnProceso").removeClass("StartG");
										   $("#BtnProceso").addClass("StopG");
										   $("#SlcCajas").attr("disabled",false);
										   $("#SlcPaquetes").attr("disabled",false);
										   $("#TxtSerialcaja").attr("disabled",false);
										   $("#TxtNbolsas").attr("disabled",false);
										   $("#TxtSerialP").attr("disabled",false);
										   $("#SlcCajas").val(d.n_cajas);
										   $("#SlcPaquetes").val(d.n_paquetes);
										   if(d.estado=='T' || d.id_usuario!=$("#TxtEmpacador").val()){
											   $("#BtnProceso").attr("disabled",true);
											   $("#SlcCajas").attr("disabled",true);
											   $("#SlcPaquetes").attr("disabled",true);
											   $("#TxtSerialcaja").attr("disabled",true);
											   $("#TxtNbolsas").attr("disabled",true);
											   $("#TxtSerialP").attr("disabled",true);											   
											   $(".Fechas").show(); 
											   $("#fecha_inicio").val(d.fecha_inicio); 
											   $("#fecha_fin").val(d.fecha_fin); 
										   }else{
											   $(".Fechas").hide();
										   }
									  }
						  }else{
						    swal('Oops','La factura no corresponde a la bodega seleccionada','error');
						  }
						 // return false;*/
					   }//for
				   }else{
					    swal('Oops!','No se encontraron resultados!','warning');
						//return false;
				   }
				}
			}).done(function(data){console.log(data);});
/*	}*/
}
//
function DatosFletes(codigo_sap){
 $.ajax({     
	  url      : "../models/Empaque.php",
	  global   : false,
	  type     : "POST",
	  data     : ({    
	                   op         : "s_fletes",
					   codigo_sap : codigo_sap
			     }),
	  dataType : "json",
	  async    : false,
	  success  : function(data){ console.log(data);
		   if(data.length > 0){
			  $("#SlcLista").val(data[0].lista);
			  $("#SlcPcj").val(data[0].porcentaje+'%');
			  $("#SlcVfactura").val(formatNum(data[0].facturado,'$'));
			  $("#SlcVfletes").val(formatNum(data[0].fletes,'$'));
			  var vlr_actual = Math.round(data[0].facturado *(data[0].porcentaje/100));
			  $("#SlcVActual").val(formatNum(vlr_actual,'$'));
			  var vlr_compensa = Math.round(vlr_actual - data[0].fletes);
			  if(vlr_compensa >= 0){
				  $("#SlcVCompensa").css("background-color", "7AE995");
			  }else{
				  $("#SlcVCompensa").css("background-color", "F48B8D"); 
			  }
			  $("#SlcVCompensa").val(formatNum(vlr_compensa,'$'));  
		   }
	  }
	 }); 
}
//
function IniciarProceso(){
	
	 n_factura  =$("#numero_h").val();
	 //id_ser     =$("#TxtIdu").val();
	 id_ser     =$("#TxtEmpacador").val(); 
	 cod_sap_emp=$("#TxtCod_sap_emp").val();
	 cod_sap_cli=$("#TxtCod_sap_cliente").val();
	 n_cajas    =$("#SlcCajas").val();
	 n_paquetes =$("#SlcPaquetes").val();
	 org        =$("#TxtOrg").val();
	 ofc        =$("#TxtOficina").val();
	 s_caja     =$("#TxtSerialcaja").val();
	 n_bolas    =$("#TxtNbolsas").val();
	 s_p        =$("#TxtSerialP").val();
	 //
	$.ajax({     
			  url      : "../models/Empaque.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"I_registro_empaque",
			                   n_factura   :n_factura,
							   id_ser      :id_ser,
							   n_cajas     :n_cajas,
							   n_paquetes  :n_paquetes,
							   cod_sap_emp :cod_sap_emp,
							   cod_sap_cli :cod_sap_cli,
							   org         :org,
							   ofc         :ofc,
							   s_caja      :s_caja,
							   n_bolas     :n_bolas,
							   s_p         :s_p
							   }),
			  dataType : "html",
			  async    : false,
			  success  : function(data){ console.log(data); //alert(data);
				   if(parseInt(data)>0){
					   $("#id_reg_empaque").val(data);
					   $("#BtnProceso").text("Finalizar");
					   $("#BtnProceso").removeClass("StartG");
					   $("#BtnProceso").addClass("StopG");
					   $("#SlcCajas").attr("disabled",false);
					   $("#SlcPaquetes").attr("disabled",false);
				       $("#TxtSerialcaja").attr("disabled",false);
					   $("#TxtNbolsas").attr("disabled",false);
					   $("#TxtSerialP").attr("disabled",false);
					   
				   }else{
					   swal('Oops!','No se pudo guardar el registro! \n'+data,'warning');
				   }
				}
		});
}
//
function FinalizarProceso(){


	 n_cajas    =$("#SlcCajas").val();
	 n_paquetes =$("#SlcPaquetes").val();
	 id         =$("#id_reg_empaque").val();
	 //
	 swal({
			 title : "Finalizar empaque #"+id,   
			 text  : "Desea finalizar el empaque de esta factura?",   
			 type  : "warning",   
			 showCancelButton: true,   
			 confirmButtonColor: "#82ED81",   
			 cancelButtonColor: "#FFA3A4",
			 confirmButtonText: "Aceptar",   
			 cancelButtonText : "Cancelar", 
			 html: '<select id="SlcNotaEmpaque" class="InputG">'+
			         '<option value="0">CURSO NORMAL</option>'+
					 '<option value="1">ESPERA ANEXO</option>'+
					 '<option value="2">NO DA MONTO</option>'+
					 '<option value="3">ENVIAR MAÑANA</option>'+
					 '<option value="4">ESPERA CONSIGNACION</option>'+
					 '<option value="5">RECOGEN EN DESPACHOS</option>'+
					 '<option value="6">PAQUETE DE OTRA BODEGA</option>'+
				   '</select>',  
			 closeOnConfirm: true,   
			 closeOnCancel: false
		}).then((result) => {
		  if (result.value) {
						 $.ajax({     
						  url      : "../models/Empaque.php",
						  global   : false,
						  type     : "POST",
						  data     : ({op:"U_registro_empaque",
										   id          :id,
										   n_cajas     :n_cajas,
										   n_paquetes  :n_paquetes,
										   id_opc      : $("#SlcNotaEmpaque").val()
										   }),
						  dataType : "html",
						  async    : false,
						  success  : function(data){ //alert(data);
							   if(parseInt(data) > 0){		
							       DireccionAlterna(id);						   
								   Limpiar();
								   $("#TxtNFactura").val("");
								   $("#TxtNFactura").focus();
								  
							   }else{
								   swal('Oops!','No se pudo finalizar el proceso de empaque!','warning');
							   }
							}
						 }); 
		  }else{
			  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
		  }
		});  
}

function DireccionAlterna(id){
	
   $.ajax({     
	  url      : "../models/Empaque.php",
	  global   : false,
	  type     : "POST",
	  data     : ({    
	                   op : "s_direccion_alterna",
					   id : id
			     }),
	  dataType : "json",
	  async    : false,
	  success  : function(data){ 
		   if(parseInt(data[0].codigo_direccion) == 0){
			   swal('','Proceso finalizado!','success');
		   }else{
		       swal({
					title: "Factura con dirección alterna",   
					text : "Ubicar con respcto a la siguiente dirección!",   
					type : "success",   
					html : '<table class="form" width="100%">'+
					        '<tbody>'+
							  '<tr>'+
							   '<td><b>CIUDAD</b></td>'+
							   '<td>'+data[0].ciudad+'</td>'+
							  '<tr>'+   
							  '<tr>'+
							   '<td><b>DEPARTAMENTO</b></td>'+
							   '<td>'+data[0].dpto+'</td>'+
							  '<tr>'+   
							  '<tr>'+
							   '<td><b>DIRECCIÓN</b></td>'+
							   '<td>'+data[0].direccion+'</td>'+
							  '<tr>'+  
							 '</tbody>'+
							'</table>'
				});
		   }
		}
	 }); 
}


function editarEmpaque(){

  n_f_h=$("#numero_h").val();//me indica que se ha cargado datos	
  cajas =$("#SlcCajas").val();
  paquetes= $("#SlcPaquetes").val();
	
  $.ajax({     
	  url      : "../models/Empaque.php",
	  global   : false,
	  type     : "POST",
	  data     : ({    
	                 op : "editar_empaque",
					 n_f_h : n_f_h,
		  			 cajas:cajas,
		  			 paquetes:paquetes
			     }),
	  dataType : "html",
	  async    : false,
	  success  : function(data){ 
		  
		  
		  if(data>0){
			  Limpiar();
			  $("#BtnProceso").show();
			  $("#BtnProcesoEditar").hide();
		 }else{
			 swal("Error","No se puedo actualizar","error");
		 }
		  
	  }
	 }).fail(function(data){
		   console.error(data);
	 });
}

$(document).ready(function() {
  Limpiar();
  CargarEmpacador(); 
  //
  $("#TxtOficina").change(function(){
	CargarEmpacador();
  });
  $("#TxtNFactura").keyup(function(e){
	  tecla = $(document.all) ? e.keyCode : e.which;
	  dato  = $.trim($(this).val());
	  if($.trim(dato)!=""){
		  
	    if(tecla==13){
	       CargarDatosFactura();
		}
		
	  }/*else{
		  Limpiar();
	  }*/
  });  
  //
  /*$("#TxtNFactura").focusout(function(){
	  dato  = $.trim($(this).val());
	  if(dato!=""){
		  CargarDatosFactura();
	  }
  });
  */
  //
  $("#BtnProcesoEditar").click(function(){
	
	 n_f_h=$("#numero_h").val();//me indica que se ha cargado datos
	 if(n_f_h!=""){
		 if($("#id_reg_empaque").val()>0){
			 
			 editarEmpaque()
		 }
	 }
	  
	  
  });
	
 	$("#TxtNFactura").keyup(function(){
		
	  valor=$.trim($(this).val());
     
	  if(valor.length==0){
	      $("#BtnProcesoEditar").hide(); 
		  $("#BtnProceso").show();
		  Limpiar()
	  }
		
		
	});
	
	
	
  $("#BtnProceso").click(function(){
	 n_f_h=$("#numero_h").val();//me indica que se ha cargado datos
	 if(n_f_h!=""){
		 if($("#id_reg_empaque").val()>0){
		   FinalizarProceso();
		 }else{
		   IniciarProceso();	 
		 }
		 
	 }else{
		  swal('Oops!','Debe cargar una factura!','warning'); 
	 }
  });
  /*var option = '';
  for(var i=1;i<=99;i++){
    option +='<option value="'+i+'">'+i+'</option>';
  }
  $("#SlcCajas,#SlcPaquetes").html(option);*/
  //
});