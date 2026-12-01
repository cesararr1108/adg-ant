function cargarVendedor(){
	
 oficina  =$("#SlcOficina").val();
 org      =$("#TxtOrg").val();	
 $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op        : "CARGAR_VEN",
					   oficina      : oficina,
					   org:org
					   }),
			dataType : "json",
			async    : false,
			success  : function(data){
				
				if(data.length>0){
					 p="<option value='0'>Todos</option>";
					 
					 for(var i=0;i<data.length;i++){
						 d=data[i];
						 p+='<option value="'+d.codigo_sap+'">'+d.nombres+'</option>';
					 }
					 $("#SlcVendedores").html(p);
				}
			}
 }).always(function(data){
   console.log(data);
 });
}
//
function Descricipcionestado(estado){
	estado=$.trim(estado);
	des='';
	switch (estado){
		 case "I":// REGISTRADAS
		   des='Registrada';
		 break;
		 case "E"://ENTREGADAS A CARTERA
		   des='Entregada';
		 break;
		 case "F"://RECIBIDAS POR PARTE DEL VENDEDOR
		   des='Recibida';
		 break;
		 case "X":
		   des='Sin registrar';
		 break;
	}
	return des;
}

//
function CargarFacturas(){
  
  fecha_ini   =$('#TxtFechaIni').val();
  fecha_fin   =$('#TxtFechaFin').val();
  cod_sap_ven =$("#SlcVendedores").val();
  oficina     =$("#SlcOficina").val();
  numero      =$("#TxtNumFactura").val();
  cod_sap_cli =$("#TxtCopSapCli").val();
  org=$("#TxtOrg").val();
  //verifico el tipo de busqueda
  //si es de las factura de despachos o las facturas que se le entregaron a los vendedores
  tipo=$("#SlcProceso").val();

  $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op        : "P_FACTURAS_REGISTRO_S",
					   fecha_ini    : fecha_ini,
					   fecha_fin    : fecha_fin,
					   cod_sap_ven  : cod_sap_ven,
					   oficina      : oficina,
					   cod_sap_cli  : cod_sap_cli,
					   numero       : numero,
					   org          : org,
					   tipo         : tipo
					   }),
			dataType : "json",
			async    : false,
			success  : function(data){
				
				//verifico si existe la factura
				if(data.length>0){
					 //verifico si 
					 tb='<table class="from Facturas_tr"  width="100%">'+
					        '<thead>'+
							    '<tr>'+
								    '<th>Cliente</th>'+
									'<th>Numero Factura</th>'+
									'<th>Fecha factura</th>'+
									'<th>Fecha Registro</th>'+
									'<th>Usuario Registro</th>'+
									'<th>Facha Finalizado</th>'+
									'<th>Usuario Finalizado</th>'+
									'<th>Estado</th>'+
								 '</tr>'+
								'</thead>';
					t_idx=7;
					  for(var i=0;i<data.length;i++){
						  d=data[i];
						  tb+='<tr tabindex="'+t_idx+'" id=fila_'+t_idx+'>'+
						         '<td>'+d.CLIENTE+'</td>'+/*0*/
								 '<td>'+d.NUMERO_FACTURA+'</td>'+/*1*/
								 '<td>'+d.FECHA_FACTURA+'</td>'+/*2*/
								 '<td>'+d.FECHA_REGISTRO+'</td>'+/*3*/
								 '<td>'+d.USUARIO_REGISTRO+'</td>'+/*4*/
								 '<td>'+d.FECHA_FINALIZADO+'</td>'+/*5*/
								 '<td>'+d.USUARIO_FINALIZADO+'</td>';//6
							
								 switch ($.trim(d.ESTADO)){
									 case "D"://FACTURA FIRMADA Y REGISTRADA EN DESPACHO
									   tb+='<td><div class="estado_reg_fact estado_D" title="'+Descricipcionestado(d.ESTADO)+'">D</div></td>';//7
									 break;
									 case "E"://FACTURA ENTREGADA AL VENDEDOR
									   tb+='<td><div class="estado_reg_fact estado_E"  title="'+Descricipcionestado(d.ESTADO)+'">E </div></td>';//7
									 break;
									 case "F":// FACTURA FINALIZADA PUEDE SER UNA QUE VINO DEDESPACHO O UNA QUE VINO DEL VENDEOR
									   tb+='<td><div class="estado_reg_fact estado_F"  title="'+Descricipcionestado(d.ESTADO)+'">F</div></td>';//7
									 break;
									 case "X":
									  tb+='<td><div class="estado_reg_fact estado_X"  title="Sin  registrar">X</div></td>';
									 break;
								 }//sw
								tb+='<td style="display:none">'+d.ID_REG+'</td>';
							 tb+= '</tr>';
							   t_idx=t_idx+1;
					  }//for
					  $("#Registro_agregado").html(tb);
					  $("#table_tmp").html("");
				}else{
				   	 swal('Oops!','No se encontraron resultados!','warning');
					 return false;	
				}
			}
     }).fail(function(data){
		 console.log(data); 
	 });;
}
//
function FacturaAgregada(num){
	 sw=0;
	 $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op       : "T_REGISTRO_FACTRAS_S",
					   num      : num
					   }),
			dataType : "json",
			async    : false,
			success  : function(data){
			
				if(data.length>0){//existe
				   sw=1;
				}
			}
      }).fail(function(data){
	      console.log(data);
		  alert("Error al verificar la factura "+data);
		  return false;
	  });
	 return sw;
}

//
function ComprobarFactura(num){
  
  sw=0;
  $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op       : "BUSCAR_FACTURA_REGISTRO",
					   num      : num
					   }),
			dataType : "json",
			async    : false,
			success  : function(data){
	
				if(data.length>0){//existe
				   for(var i=0;i<data.length;i++){
					   d=data[i];
					   //verifico si la oficina de la factura 
					   /*if(d.OFICINA_VENTAS!=$("#TxtOfc").val()){
						   sw=2;
					   }*/
				   }
				   
				}else{
				   sw=1;	
				}
			}
      }).fail(function(data){
		  console.log("busqueda de factura en registro "+data);
		  $("#TxtNumFactura").val("");
		  return false;
	  });;
	 return sw;
}
//
function ListarFactInsert(){

	 $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op          : "L_T_REGISTRO_FACTURAS"
					   }),
			dataType : "json",
			async    : false,
			beforeSend: function(){
			  $("#TxtNumFacturaDes").attr("disabled",true);
			},
			success  : function(data){
				 //alert(data);
				 if(data.length>0){
					tb='<table class="form" width="100%">'+
					     '<thead>'+
						    '<tr>'+
							  '<th>Cliente</th>'+
							  '<th>N° Factura</th>'+
							  '<th>Vendedor</th>'+
							  '<th>Fecha</th>'+
							  '<th>Estado</th>'+
							'</tr>'+
						  '</thead>';
					 for(var i =0;i<data.length;i++){
					    d=data[i];
						tb+='<tr>'+
						      '<td>'+d.CLIENTE+'</td>'+
							  '<td>'+d.NUMERO_FACTURA+'</td>'+
							  '<td>'+d.VENDEDOR+'</td>'+
							  '<td>'+d.FECHA_REGISTRO+'</td>'+
							  '<td class="factura_agregada">&nbsp;</td>'+
							 '</tr>';
					 }
					 //for
					 $("#Registro_agregado_des").html(tb);
					 $("#TxtNumFacturaDes").focus();
					 $("#TxtNumFacturaDes").val("");
					  $("#TxtNumFacturaDes").attr("disabled",false);

				 }else{
					   $("#TxtNumFacturaDes").val(""); 
					   $("#TxtNumFacturaDes").attr("disabled",false);   
				 }
			}
	 }).always(function(data){
		 console.log(data);
	 });
}
//
function DatosFinalizacion(id){
	d="";
	 $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op          : "P_REGISTRO_FINALIZADOS",
					   id          : id
					   }),
			dataType : "json",
			async    : false,
			success  : function(data){
				
				d=data;
			}
	 });
	 return d;
}
//
function ActualizarRegistro(id_reg,id_fila,estado){
	
	//alert(id_reg+'    '+id_fila+'    '+estado);
	 $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op          : "P_REGISTRO_FACTURAS_U",
					   id          : id_reg,
					   estado      : estado
					   }),
			dataType : "html",
			beforeSend: function(){
				$(".blqe").attr("disabled",true);
			},
			async    : false,
			success  : function(data){
				alert(data);
				 if(data>0){
					  $("#"+id_fila).find("td").eq(7).find("div").removeClass("estado_E");
					  $("#"+id_fila).find("td").eq(7).find("div").addClass("estado_F");
					  $("#"+id_fila).find("td").eq(7).find("div").html(estado);
					  $("#"+id_fila).find("td").eq(8).html(data);
					  // consulto los datoss de fecha y usuario de finalizacion
					  datos=DatosFinalizacion(data);
					  for(var i=0;i<datos.length;i++){
						  d=datos[i];
						  $("#"+id_fila).find("td").eq(5).html(d.FECHA_FINALIZADO);
						  $("#"+id_fila).find("td").eq(6).html(d.USUARIO_FINALIZADO);
					  }//FOR
				      $("#TxtNumFactura").val("");
					  $("#"+id_fila).focus();
					  setTimeout(function(){
						  $("#TxtNumFactura").focus();
					  },1000);
					  $(".blqe").attr("disabled",false);
				 }else{
					$(".blqe").attr("disabled",false);
					alert(data); 
				 }
			}
	 }).fail(function(data){
		 console.log(data);
	    $(".blqe").attr("disabled",false);
	 });
}
//
function RegistrarFactura(num,id_fila){

 id_usuario=$("#TxtIdu").val();
 tipo=$("#SlcProceso").val();
if(tipo=='r'){// ESTE ESTADO ES CUANDO SE LE ENTREGA AL VENDEDOR
	estado='E';
}else{        //ESTE CUANDO SE REGISTRA EN DESPACHO
   estado='D';	
}
 $.ajax({     
			url      : "../models/RegistroFacturas.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op          : "P_REGISTRO_FACTURAS_I",
					   numero      : num,
					   id_usuario  : id_usuario,
					   oficina     : $("#TxtOfc").val(),
					   estado      : estado
					   }),
			dataType : "html",
			beforeSend: function(){
				$(".blqe").attr("disabled",true);
			},
			async    : false,
			success  : function(data){
			   
				if(data>0){
					
					if($("#TxtRol").val()!=17){//despachos
						ListarFactInsert();
						$("#TxtNumFacturaDes").attr("disabled",false);
						$("#TxtNumFacturaDes").focus();
					}else{
					      //cartera	
						  //verifico si la
							  if(tipo=='r'){
								  //consulto los datos de id_usuario_embio
								  //se cambia el estado
								  $("#"+id_fila).find("td").eq(7).find("div").removeClass("estado_X");
								  $("#"+id_fila).find("td").eq(7).find("div").addClass("estado_E");
								  $("#"+id_fila).find("td").eq(7).find("div").text("E");
								  $("#"+id_fila).find("td").eq(8).html(data);
								  datos=DatosFinalizacion(data);
								  for(var i=0;i<datos.length;i++){
									  d=datos[i];
									  $("#"+id_fila).find("td").eq(5).html(d.FECHA_REGISTRO);
									  $("#"+id_fila).find("td").eq(6).html(d.USUARIO_REGISTRO);
								  }//for
								  
								  $("#TxtNumFactura").val("");
								  $("#"+id_fila).focus();
								   setTimeout(function(){
									  $("#TxtNumFactura").focus();
								  },800);
								  $(".blqe").attr("disabled",false);
							  }// if(tipo=='r'){
					   }
					
				}//
				else{
				   	 swal('Oops!','No se guardo el registro  error:\n'+data+'!','warning');
					 $("#TxtNumFactura").val("");
					 $(".blqe").attr("disabled",true);
					 return false;					     	
				}
			}
 }).fail(function(data){
	 console.log(data);
	 
	 $(".blqe").attr("disabled",false);
 });;
}

function DesOficina(ofc){
	des='';
	switch (parseInt(ofc)){
		case 1100:des='Montería'; break;
		case 1200:des='Cartagena'; break;
		case 2100:des='Medellín'; break;
		case 2200:des='Bogotá'; break;
	}
	return des;
}

$(function(){
cargarVendedor();	
//
//
if($("#TxtRol").val()!=17 && $("#TxtRol").val()!=48 && $("#TxtRol").val()!=72 ){
  ListarFactInsert();  
  activaTab("despachos");
  $("#TxtNumFacturaDes").focus();
}else{
  $("#livendedores").removeClass("disabled disabledTab");
  $("#btnvendedores").attr("data-toggle","tab");	
  activaTab("vendedores");
  $("#TxtNumFactura").focus();
}
function activaTab(tab){
    $('.nav-tabs a[href="#' + tab + '"]').tab('show');
};


//si es despacho solo permito registrar
if($("#TxtRol").val()!=17 && $("#TxtRol").val()!=48  && $("#TxtRol").val()!=72){
	$(".ocultos").hide();
}else{
   	$(".ocultos").show();
}
//
 $('#TxtCliente').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/PW-SAP.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
							org  : $("#SlcOficina").val(),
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
				$(this).val(ui.item.razon_comercial);
				$('#TxtCliente').addClass("NitTrue");
				$("#TxtCopSapCli").val(ui.item.codigo_sap);
			}
 });
//
$('#TxtCliente').keyup(function(){
	texto=$.trim($(this).val());
	if(texto==""){
	   $('#TxtCliente').removeClass("NitTrue");
	   $("#TxtCopSapCli").val("");
	}
});



if($("#TxtRol").val()==1 ){
	//verifico la organizacion
	if($("#TxtOrg").val()==1000){
		p='<option value="0">Montería/Cartagena</option>'+
		  '<option value="1100">Montería</option>'+
		  '<option value="1200">Cartagena</option>';
	}else{
	   p='<option value="0">Medellín/Bogotá</option>'+
		  '<option value="2100">Medellín</option>'+
		  '<option value="2200">Bogotá</option>';
	}
	$("#SlcOficina").html(p);
}else{
	des='';
	switch (parseInt($("#TxtOfc").val())){
		case 1100:des='Montería'; break;
		case 1200:des='Cartagena'; break;
		case 2100:des='Medellín'; break;
		case 2200:des='Bogotá'; break;
	}
	 p='<option value="'+$("#TxtOfc").val()+'">'+des+'</option>';
	 $("#SlcOficina").html(p);
}


$("#SlcOficina").change(function(){
	cargarVendedor();
});
//
$("#SlcProceso").change(function(){
  CargarFacturas();
});

//
$('#TxtFechaIni,#TxtFechaFin').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'mm-dd-yy',
		 width:100,
		 heigth:100
 }).datepicker("setDate", new Date());
//
$("#BtnConsultar").click(function(){
CargarFacturas();
});
//registro de factura

//
$("#SlcProceso").change(function(){
	if($(this).val()=='r'){
	   $(".blq").attr("disabled",false);
	}else{
		 $(".blq").attr("disabled",true);
	}
});

//
$(".NumFactura").keyup(function(e){
	numero      =$.trim($(this).val());
	tecla = $(document.all) ? e.keyCode : e.which;
	if(tecla==13){
		
		if(numero!=""){
			//verifico si la factura existe
			//comprobar si existe y si es da la oficina 
			
			switch (ComprobarFactura(numero)){
				 case 1:
				    	swal('Oops!','Este numero de factura no existe!. Por favor verifique','warning');
						$(".NumFactura").val();
						return false;
				 break;
				 case 2:
				 		swal('Oops!','La factura no es de la oficina de '+DesOficina($("#TxtOfc").val()),'warning');
						$(".NumFactura").val("");
						return false;
			     break;
				 case 0:
				        if($("#TxtRol").val()!=17){// todos los que no sea de cartera solo pueden insertar 
							//verifico si ya esta agrgada a t_registro factura
						
						    if(FacturaAgregada(numero)==0){
							   //inserto el registro
							   RegistrarFactura(numero,'');
							   $("#TxtNumFacturaDes").focus();
							}else{
									 swal('Oops!','Esta factura ya se encuentra registrada','warning');
									 $(".NumFactura").val("");
									 return false;								
							     }
						
						 }else{
							 
							   
								 //valido si hay datos en la tabla de cargados
								 if($("#Registro_agregado").html()!=""){
									 //verifico si es una tabla lo cargado
									 filas=$("#Registro_agregado table").length;
									 if(filas>0){
										 //si hay filas verifico si el n de factura esta en la tabla  y el estado que tiene
										 existe=false;
								
										 $(".Facturas_tr tr:gt(0)").each(function(index, element) {
											 fila=$(this).attr("id");
											 num_x=$.trim($(this).find("td").eq(1).html());
											 estado   =$.trim($(this).find("td").eq(7).find("div").text());
											
											 if(num_x==numero){
												 existe=true;
												 //verifico el estado
												 switch (estado){
													 case "X":
														RegistrarFactura(numero,fila);
													 break;
													 case "D":
													   id_det=$.trim($(this).find("td").eq(8).html());
													    ActualizarRegistro(id_det,fila,'F');
													 break;
													 case "E":
														//DEBO FINALIZAR
														id_det=$.trim($(this).find("td").eq(8).html());
			
														if(id_det>0){
														  ActualizarRegistro(id_det,fila,'F');
														  return false;
														}else{
															swal('Oops!','No se encontro #id de registro! ','warning');
															return false;  	
														}
														
													 break;
													 case "F":
														//ALERTAR QUE YA HA SIDO ENTREGADA DEL VENDEDOR
														swal('Oops!','Esta factura ya fue firmada y entregada por el vendedor ','warning');
														$(this).val("");
														return false;
													 break;
												 }//SW
												return false;
											 }
										});
										// si existe
										
										
										
									 }else{
										  swal('Oops!','Debe listar las facturas ','warning');
										  $(".NumFactura").val("");
										  return false; 
									 }
								 }else{
									 swal('Oops!','Debe cargar las facturas registradas','warning');
									 $(".NumFactura").val("");
									 return false;
								 }
							 
							 
							 
						 }   
				 break;
			}//switch (

		}else{

				/*  $.ajax({     
							url      : "../models/RegistroFacturas.php",
							global   : false,
							type     : "POST",
							data     : ({
									   op          : "BUSCAR_FACTURA",
									   numero      : numero
									   }),
							dataType : "json",
							async    : false,
							success  : function(data){
				
								if(data.length>0){
									tb='<table class="form" width="100%">'+
										 '<thead>'+
											'<tr>'+
											  '<th>Cliente</th>'+
											  '<th>N° Factura</th>'+
											  '<th>Vendedor</th>'+
											  '<th>Estado</th>'+
											'</tr>'+
										  '</thead>';
									 for(var i =0;i<data.length;i++){
										d=data[i];
										tb+='<tr>'+
											  '<td>'+d.CLIENTE+'</td>'+
											  '<td>'+d.NUMERO_FACTURA+'</td>'+
											  '<td>'+d.VENDEDOR+'</td>'+
											  '<td class="factura_agregada">&nbsp;</td>'+
											 '</tr>';
									 }//for
									 $("#table_tmp").html(tb);
									 $("#TxtNumFactura").val("");
								}//data.lenght
						}
				  });*/
			}
	}//tecla
   
});

});