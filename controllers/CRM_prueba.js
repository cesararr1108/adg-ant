// JavaScript DocumentFlimpiar

$(function(){
    /*ENTORNO DE PRUEBAS*/
	//OpenPay.setId('mbq4wbhlkbzyrdsxz4bv'); 
	//OpenPay.setApiKey('pk_ae48f92fcc484925a30ac8c15df565d8');  
    /*ENTORNO PRODUCTIVO*/
	OpenPay.setId('mvijfc4bcmqodphboqi9'); 
	OpenPay.setApiKey('pk_c7c481e39ff0497a8dccad5150e427b0');  
    OpenPay.setSandboxMode(false);// set false to go production
     $('#ModalPagos').on('hidden.bs.modal', function (e) {
         Listar_pagos();    

})
	$("#fechaiAcu,#fechafAcu").datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100});
 $("#fechaiAcu,#fechafAcu").val(FechaActualAmd());
//Carga de crm de cliente en caso de tener usuario
var DepId = $("#DepId").val(); 
	if(DepId==10){
		CargarClienteLogin()
		$("#div-busqueda").hide();
		$("#dvDirecciones").hide();
	}
		
//Tabulacion de pestañas de seleccion
	$("#tabs").tabs({
	    activate: function (event, ui) {
		var activeTab = $('#tabs').tabs('option', 'active');
		switch(activeTab){
		 case 2:{Cartera();}break;
 		}
	  }
	});		
//Fin de tabulacion 
//Limpieza e inicializacion de variables
 Limpiar();
//Evento de cambio de departamento para actualizar las ciudades
$("#slcDtpo").on('change',function(){
	Ciudades();
});
$("#actualizar_pagos").on('click',function(){
  Listar_pagos();
});
$("#btn3").on('click',function(){
  Cartera();
});
$("#Tipopartidas,#anio").change(function(){
  Cartera();
});
carga_anios('anio')
$('#InpMaterial').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/CRM.php",
						dataType: "json",
						data: {
							term : request.term,
							op   : 'B_MATERIALES',
							cliente : $("#txtCodigo").val()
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
			  ConsultarFacturas(ui.item.CODIGO_MATERIAL);
			}
});
//Filtro de busqueda.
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
				$("#txtLatitud").val(ui.item.LATITUD);
				$("#txtLongitud").val(ui.item.LONGITUD);
				var direccion = ui.item.LATITUD+','+ui.item.LONGITUD;
				console.log(GoogleKeyApis+'   -   '+direccion);
				var mapa = '<iframe width="100%" height="400" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
                $("#Mapa").html(mapa); 
				$("#txtCreado").val(ui.item.FECHA_CREACION);
				$("#txtFhNacimiento").val(ui.item.FECHA_NACIMIENTO);
				$("#txtNit").val(ui.item.NIT);
				$("#txtDigito").val(ui.item.NIT_DIGITO);
				$("#txtTipoNit").val(ui.item.NIT_TIPO);
				$("#txtPerfil").val(ui.item.PERFIL_TRIBUTARIO);
				$("#txtCodigo").val(ui.item.CODIGO_SAP);
				$("#txtSexo").val(ui.item.SEXO);
				$("#txtNombres").val(ui.item.NOMBRES);
				$("#txtRazon").val(ui.item.RAZON);
				$("#txtTel1").val(ui.item.TELEFONO1);
				$("#txtTel2").val(ui.item.TELEFONO2);
				$("#txtTel3").val(ui.item.TELEFONO3);
				$("#txtMail").val(ui.item.EMAIL);
				$("#txtCupo").val(formatNum(ui.item.CUPO_CREDITO,'$'));
				$("#txtCondicion").val(ui.item.CONDICION_PAGO);
				$("#txtTelevendedor").val(ui.item.TELEVENDEDOR);
				$("#txtVendedor").val(ui.item.VENDEDOR);
				$("#txtLista").val(ui.item.LISTA);
				$("#txtSector").val(ui.item.SECTOR);
				$("#txtCanal").val(ui.item.CANAL_DISTRIBUCION);
				$("#txtOficina").val(ui.item.OFICINA_VENTAS);
				$("#txtZonaVenta").val(ui.item.ZONA_VENTAS);
				$("#txtDireccion").val(ui.item.DIRECCION);
				$("#txtCiudad").val(ui.item.CIUDAD);
				$("#txtDepartamento").val(ui.item.DEPARTAMENTO);
				if(ui.item.CONTROLADOS == 1){$("#chkAControlados").attr('checked',true);}else{$("#chkAControlados").attr('checked',false);}
				if(ui.item.INSTITUCIONAL== 1){$("#chkInstitucionales").attr('checked',true);}else{$("#chkInstitucionales").attr('checked',false);}
				if(ui.item.AUTORETENEDOR== 1){$("#chkAutoretenedor").attr('checked',true);}else{$("#chkAutoretenedor").attr('checked',false);}
				if(ui.item.EXCENTO_CREE== 1){$("#chkCree").attr('checked',true);}else{$("#chkCree").attr('checked',false);}
				if(ui.item.GRAN_CONTRIBUYENTE== 1){$("#chkGranContrib").attr('checked',true);}else{$("#chkGranContrib").attr('checked',false);}
				if(ui.item.RESPONSABLE_ICA== 1){$("#chkICA").attr('checked',true);}else{$("#chkICA").attr('checked',false);}
				if(ui.item.EXCENTO_IVA== 1){$("#chkIVA").attr('checked',true);}else{$("#chkIVA").attr('checked',false);}
				var rol = $.trim($("#Rol").val());
				if(rol == 17 || rol == 1){ ///la modificacion de direcciones alternas solo es para administradores y gerentes de cartera
				  $("#libtn2").removeClass("disabled disabledTab");
				  $("#btn2").attr("data-toggle","tab");
				}
				$("#libtn3,#libtn4,#libtn5,#libtn6,#libtn7").removeClass("disabled disabledTab");
				$("#btn3,#btn4,#btn5,#btn6,#btn7").attr("data-toggle","tab");
				Direcciones();
			    Listar_acuerdos();
                Listar_pagos();
			}
		});
 //Fin de filtro de busqueda
 
 CardarAf();
	
if($("#Rol").val()=='1' || $("#Rol").val()=='3')
					{$("#divCreaAcuerdo").show();} else  	
					{$("#divCreaAcuerdo").hide();} 
if($("#Rol").val()=='1' || $("#Rol").val()=='17')
					{$("#docTercero").show();} else  	
					{$("#docTercero").hide();} 
	
	$("#btnBPagare").click(function(){
    $("#ModalPagare").modal("show");
    ListarPagare()
});	$("#boton_pago").click(function(){
    $("#ModalPagos").modal("show");
 });
	
if($("#Organizacion").val()!='1000')
{  
    $("#libtn7").remove();
}
   
   
   
}); 
/*FUNCIONES*/
 //funcion que carga la imagen de "cargando..."
function LoadImg(texto){
	 html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".form-control").attr("disabled",true);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
}
 
function Pagos(){
  	if($("#nombre_pagador").val()=='')
		{
   			swal("Cancelado", "Se debe diligenciar el nombre de quien realiza el pago para continuar!", "error");  
		}
	else if($("#apellido_pagador").val()=='')
		{
   			swal("Cancelado", "Se debe diligenciar el apellido de quien realiza el pago para continuar!", "error");  
		}
	else if($("#email_pagador").val()=='')
		{
   			swal("Cancelado", "Se debe diligenciar el correo de quien realiza el pago para continuar!", "error");  
		}
	else if($("#telefono_pagador").val()=='')
		{
   			swal("Cancelado", "Se debe diligenciar el telefono de quien realiza el pago para continuar!", "error");  
		}
 	else if($("#valor_pagador").val()=='')
		{
   			swal("Cancelado", "Se debe diligenciar el valor a cancelar de quien realiza el pago para continuar!", "error");  
		}
	else  
	{
		var id='';
	 $.ajax({
		     type      : "POST",
		     encoding  : "UTF-8",
		     url       : "../models/Pagos.php",
		     async     : false,
		     dataType  : "html",
		     beforeSend: function(){$("#Aficiones").html("<h3>CARGANDO...</h3>");},
		     data: {
		             op:     			"Guardar_token",
		             opcion:     		"INSERT",
		             codigo_sap:  			$("#txtCodigo").val(),
		             nombre_pagador:  		$("#nombre_pagador").val(),
		             apellido_pagador:  	$("#apellido_pagador").val(),
		             email_pagador:  		$("#email_pagador").val(),
		             telefono_pagador:  	$("#telefono_pagador").val(),
		             departamento_pagador:  $("#departamento_pagador").val(),
		             ciudad_pagador:  	    $("#ciudad_pagador").val(),
		             direccion_pagador:  	$("#direccion_pagador").val(),
		             valor_pagador:  		$("#valor_pagador").val() 
		     },
		     success: function(data){
 			  console.log(data); 
				 id=data;
	     	}
	  }).fail(function(data){
		 //console.log(data);
		//  $("#Aficiones").html("<h3>ERROR..."+data+"</h3>");
	  });
	if(isNaN(id))
		{
		swal("Cancelado", "Se genero al crear el token se aborta la operacion!", "error"); 	
		}
		else
		{
			alert()
	 $.ajax({
		     type      : "POST",
		     encoding  : "UTF-8",
		     url       : "../models/Pagos.php",
		     async     : false,
		     dataType  : "html",
		     beforeSend: function(){
				 $("#Aficiones").html("<h3>CARGANDO...</h3>");},
		     data: {
		             op:     			"Pagos",
		             id:  	id,
		             nombre_pagador:  	$("#nombre_pagador").val(),
		             apellido_pagador:  $("#apellido_pagador").val(),
		             email_pagador:  	$("#email_pagador").val(),
		             telefono_pagador:  $("#telefono_pagador").val(),
		             telefono_pagador:  	$("#telefono_pagador").val(),
		             departamento_pagador:  $("#departamento_pagador").val(),
		             ciudad_pagador:  	    $("#ciudad_pagador").val(),
		             direccion_pagador:  	$("#direccion_pagador").val(),
		             valor_pagador:  	$("#valor_pagador").val() 
		     },
		     success: function(data){
				 console.log(data)
             swal('Excelente!','Seras dirigido al sitio del banco para realizar tu pago seguro!','success');
			 console.log(data['orderid']+'<---link')

			  console.log(data['orderid']);
		      console.log(data['redirect_url']);
			  window.open(data['redirect_url']);
 
                 $("#ModalPagos").modal("hide");
	     	}
	  }).fail(function(data){
		 //console.log(data);
		//  $("#Aficiones").html("<h3>ERROR..."+data+"</h3>");
	  });
	}
}
}


function CardarAf(){
  	
	 $.ajax({
		     type      : "POST",
		     encoding  : "UTF-8",
		     url       : "../models/CRM.php",
		     async     : true,
		     dataType  : "json",
		     beforeSend: function(){$("#Aficiones").html("<h3>CARGANDO...</h3>");},
		     data: {
		             op:"Load_Aficiones" 
		     },
		     success: function(data){
			   
			   if(data.length>0){
				   tb='<table class="table_af" cellpadding="0" cellspacing="3" width="100%">';
				   tb+='<tr>';
				  for(var i=0;i<data.length;i++){
					  d=data[i];
					  tb+='<td ><label>'+d.AFICION+'</label>&nbsp;&nbsp;<input  type="checkbox"  name="aficiones" value="'+d.ID+'"  class="InputG" /></td>';
				  }//for
				  tb+='</tr>';
				  $("#Aficiones").html(tb);
			   }else{
				   $("#Aficiones").html("<h4>Sin resultados</h4>"); 
			   }
	     	}
	  }).fail(function(data){
		  console.log(data);
		  $("#Aficiones").html("<h3>ERROR..."+data+"</h3>");
	  });
	
}


function GuardarComer(){
//valido edad
    Slc_crm_cargos_id   =$("#Slc_crm_cargos_id").val();
   	crm_edad_vinculo     =$("#crm_edad_vinculo").val();
	crm_e_0_10           =$("#crm_e_0_10").val();
	crm_e_10_15          =$("#crm_e_10_15").val();
	crm_e_11_16          =$("#crm_e_11_16").val();
	crm_e_16_25          =$("#crm_e_16_25").val();
	Slc_crm_vendedores   =$("#Slc_crm_vendedores").val();
	Slc_crm_valor_inv    =$("#Slc_crm_valor_inv").val();
	Slc_crm_vlr_prom_vent=$("#Slc_crm_vlr_prom_vent").val();
	Slc_crm_copidroguista=$("#Slc_crm_copidroguista").val();
	Slc_crm_area         =$("#Slc_crm_area").val();
	Slc_crm_valor_inv    =$("#Slc_crm_valor_inv").val();
	Slc_crm_domicilio    =$("#Slc_crm_domicilio").val();
}



function LimpiarMateriales(){
  $("#InpMaterial").val('');
  $("#dvResultFact").html('');
  $("#InpMaterial").focus();
}
function ConsultarFacturas(material){
	var codigo = $("#txtCodigo").val();
	//alert(codigo);
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'S_FACTURAS',
		   material:material,
		   codigo:codigo
		},
		success: function(data){
		   if(data!='' && data !=null){
				var tabla ='<table class="table">'+
							'<thead>'+
							 '<tr>'+
							  '<th>N° PEDIDO</th>'+
							  '<th>FECHA PEDIDO</th>'+
							  '<th>TIPO FACT.</th>'+
							  '<th>N° FACTURA</th>'+
							  '<th>FECHA FACT.</th>'+
							  '<th>NOTAS</th>'+
							 '</tr>'+
							'</thead>'+
							'<tbody>';
				for(var i=0; i<=data.length-1; i++){
					tabla+='<tr onclick="Verfactura(\''+data[i].NUMERO_FACTURA+'\')">'+
							  '<td>'+data[i].NUMERO+'</td>'+
							  '<td>'+data[i].FECHA_PEDIDO+'</td>'+
							  '<td>'+data[i].TIPO_FACTURA+'</td>'+
							  '<td>'+data[i].NUMERO_FACTURA+'</td>'+
							  '<td>'+data[i].FECHA_INICIO+'</td>'+
							  '<td>'+data[i].NOTA+'</td>'+
							'</tr>';
				}
				tabla+='</tbody></table>';
				$("#dvResultFact").html(tabla);
			}else{
			    $("#dvResultFact").html("<h3>No existe este material en ninguna de las facturas asociadas al cliente</h3>");
			}
		}
	});
}
function Listar_acuerdos(){
	var codigo = $("#txtCodigo").val();
	var org    = $("#Organizacion").val();
	//alert(codigo);
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
			LoadImg('CARGANDO INFORMACION...');  
		},
		data: {
		   op:'B_ACUERDOS',
 		   codigo:codigo,
 		   org:org
		},
		success: function(data){
		   if(data!='' && data !=null){
 				var tabla ='<table class="table">'+
							'<thead>'+
							 '<tr>'+
 							  '<th>N°</th>'+
							  '<th>NOMBRE</th>'+
							  '<th>FECHA INI</th>'+
							  '<th>FECHA FIN</th>'+
							  '<th>INCENTIVO %</th>'+
							  '<th>MONTO $</th>'+
							  '<th>OBSERVACIONES</th>'+
							  '<th>FACTURADO</th>'+
							  '<th>CUMPLIMIENTO</th>'+
							  '<th></th>'+
 							 '</tr>'+
							'</thead>'+
							'<tbody>';
				for(var i=0; i<=data.length-1; i++){
					console.log(data)
					tabla+='<tr ondblclick="Veracuerdos(\''+data[i].ADJUNTO+'\')">'+
 							  '<td>'+data[i].NUMERO+'</td>'+
							  '<td>'+data[i].NOMBRES+'</td>'+
							  '<td>'+data[i].FECHA_INI+'</td>'+
							  '<td>'+data[i].FECHA_FIN+'</td>'+
							  '<td>'+data[i].INCENTIVO+'</td>'+
							  '<td>'+formatNum(data[i].MONTO,'$')+'</td>'+
							  '<td>'+data[i].OBSERVACION+'</td>'+	
							  '<td>'+formatNum(data[i].vlr,'$')+'</td>'+
							  '<td>'+formatNum(redondear((data[i].vlr/data[i].MONTO)*100,2))+'%</td>';
					if($("#Rol").val()=='1')
					{
						tabla+='<td align="center"><span onClick="DelAcuerdo(\''+data[i].ID+'\')" class="glyphicon glyphicon-remove " style="font-size: 22px; color: red;"></span><b>'+
 							'</tr>';}
					else{
						tabla+='<td class="hidden" align="center"><span onClick="DelAcuerdo(\''+data[i].ID+'\')" class="glyphicon glyphicon-remove " style="font-size: 22px; color: red;"></span><b>'+
 							'</tr>';}
					 
				}
				tabla+='</tbody></table>';
				$("#dvResultAcu").html(tabla);
			}else{
			    $("#dvResultAcu").html("<h3>No existen acuerdos</h3>");
			}
		}
	}).done(function() {
	  UnloadImg();
   })
}
function Listar_pagos(){
	var codigo = $("#txtCodigo").val();
	var org    = $("#Organizacion").val();
    if(codigo>0){
	//alert(codigo);
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Pagos.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
			LoadImg('CARGANDO INFORMACION...');  
		},
		data: {
		   op:'B_PAGOS',
 		   codigo:codigo 
		},
		success: function(data){
            estado='';
            
		   if(data!='' && data !=null){
 				var tabla ='<table class="table">'+
							'<thead>'+
							 '<tr>'+
 							  '<th>N°</th>'+
							  '<th>CODIGO SAP</th>'+
							  '<th>NOMBRE PAGADOR</th>'+
							  '<th>APELLIDO PAGADOR</th>'+
							  '<th>EMAIL</th>'+
							  '<th>VALOR</th>'+
							  '<th>ESTADO</th>'+
 							 '</tr>'+
							'</thead>'+
							'<tbody>';
				for(var i=0; i<=data.length-1; i++){
                    if(data[i].estado_transaccion=='completed'){estado='Pago exitoso';}
                    else
                    if(data[i].estado_transaccion=='failed'){estado='Fallida';}
                    else
                    if(data[i].estado_transaccion=='charge_pending'){estado='A la espera del pago';}
                        
 					console.log(data)
					tabla+='<tr>'+
 							  '<td>'+data[i].id+'</td>'+
							  '<td>'+data[i].codigo_sap+'</td>'+
							  '<td>'+data[i].nombre_pagador+'</td>'+
							  '<td>'+data[i].apellido_pagador+'</td>'+
							  '<td>'+data[i].email_pagador+'</td>'+
							  '<td>'+formatNum(data[i].valor_pagador,'$')+'</td>'+
 							  '<td>'+estado+'</td>'; 
					estado=''; 
				}
				tabla+='</tbody></table>';
				$("#dvResultpagos").html(tabla);
			}else{
			    $("#dvResultpagos").html("<h3>No existen Pagos para este cliente</h3>");
			}
		}
	}).done(function() {
	  UnloadImg();
   })
    }
}
function redondear(numero, digitos){
    let base = Math.pow(10, digitos);
    let entero = Math.round(numero * base);
    return entero / base;
}
function ListarPagare(){
	var codigo = $("#txtCodigo").val();
     $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_PAGARES',
 		   codigo:codigo
		},
		success: function(data){
			console.log(data)
		   if(data!='' && data !=null){
 				var tabla ='<table class="table">'+
							'<thead>'+
							 '<tr>'+
 							  '<th>#</th>'+
 							 '</tr>'+
							'</thead>'+
							'<tbody>';
				for(var i=0; i<=data.length-1; i++){
					tabla+='<tr ondblclick="Verpagare(\''+data[i].ADJUNTO+'\')">'+
 							  '<td>'+data[i].ID+'</td>'+ 
					          '</tr>';}
					 
				
				tabla+='</tbody></table>';
				$("#DlgInfoDet").html('');
				$("#DlgInfoDet").html(tabla);
		   }
			 else
			 {
			    $("#DlgInfoDet").html("<h3>No existen RESULTADOS</h3>");
			}
		}
 	});
}
function Veracuerdos(archivo){ 
	$("#ContenidoPDF").html('<embed src="../resources/acuerdos/'+archivo+'" frameborder="0" width="100%" height="400px">');
	$("#ModalPDF").modal("show");					  
 
}
function Verpagare(archivo){ 
	$("#ContenidoPDF").html('<embed src="../resources/pagare/'+archivo+'" frameborder="0" width="100%" height="400px">');
	$("#ModalPDF").modal("show");					  
 
}
function Verfactura(num){
 if(!isNaN(num)){ 
	$("#ContenidoPDF").html('<embed src="../resources/tcpdf/Factura.php?num='+parseInt(num)+'" frameborder="0" width="100%" height="400px">');
	$("#ModalPDF").modal("show");					  
 }else{
   swal("Cancelado", "El documento no contiene un numero de referencia valido!", "error");  
 }
}
function Departamentos(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},

		data: {
		   op:'B_DEPARTAMENTOS'
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].DEPARTAMENTO+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#slcDtpo").html(option);
			Ciudades();
		}
 });
}
function Ciudades(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_CIUDADES',
		   dpto:$("#slcDtpo").val()
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].CIUDAD+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#slcCiudad").html(option);
		}
 });
}
function Direcciones(){
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_DIRECCIONES',
		   codigo:$("#txtCodigo").val()
		},
		success: function(data){
			if(data!='' && data !=null){
			var tabla ='<table class="table" >'+
			            '<thead>'+
						 '<tr>'+
						  '<th>DIRECCION</th>'+
						  '<th>DEPARTAMENTO</th>'+
						  '<th>CIUDAD</th>'+
						  '<th align="center">ELIMINAR</th>'+
						 '</tr>'+
						'</thead>'+
						'<tbody>';
			for(var i=0; i<=data.length-1; i++){
				tabla+='<tr>'+
				          '<td>'+data[i].DIRECCION+'</td>'+
						  '<td>'+data[i].DPTO+'</td>'+
						  '<td>'+data[i].CIUDAD+'</td>'+
						  '<td align="center"><span onClick="DelDireccion(\''+data[i].ID+'\')" class="glyphicon glyphicon-remove " style="font-size: 22px; color: red;"></span><b></b></td>'+
						'</tr>';
		    }
			tabla+='</tbody></table>';
			$("#dvResultDir").html(tabla);
			}else{
			$("#dvResultDir").html("<h3>No existen direcciones alternas para este cliente</h3>");
			}
		}
 });
}
function DelAcuerdo(id){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "html",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'D_ACUERDOS',
		   id:id
		},
		success: function(data){//alert(data);
		  if(data==1){
		    swal('Excelente!','Acuerdo eliminado correctamente!','success');
			Listar_acuerdos();
		  }else{
		    swal('Oops!','Error al intentar eliminar este contrato!','error');
		  }
		}
});
}
function DelDireccion(id){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "html",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'D_DIRECCIONES',
		   id:id
		},
		success: function(data){//alert(data);
		  if(data==1){
		    swal('Excelente!','Direccion eliminada correctamente!','success');
			Direcciones();
		  }else{
		    swal('Oops!','Error al intentar eliminar esta direccion!','error');
		  }
		}
});
}
//Cartera del cliente
function Cartera(){
	console.log('codigo : '+$("#txtCodigo").val());
	console.log('org    : '+$("#Organizacion").val());
	console.log('DepId  : '+$("#DepId").val());
	console.log('tipo   : '+$("#Tipopartidas").val());
	console.log('anio   : '+$("#anio").val());
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		   LoadImg('Cargando...');
		},
		data: {
		   op     : 'B_CARTERA',
		   codigo : $("#txtCodigo").val(),
		   org    : $("#Organizacion").val(),
		   DepId  : $("#DepId").val(),
		   tipo   : $("#Tipopartidas").val(),
		   anio   : $("#anio").val()
			
		},
		success: function(data){ 
			if(data!='' && data !=null){
			var detalle = '';
			var total   = 0;
			var mora    = '';
			var ver     = '';
			var cont    = 0;
			var vlrMora = 0;
			var style   = '';
			if($("#DepId").val() == 10 || $("#DepId").val() == 11 || $("#DepId").val() == 13 /*|| $("#DepId").val() == 7*/){
			  style = 'style="display:none;"';
			}
			for(var i=0; i<=data.length-1; i++){
				if(parseInt(data[i].DEMORA)>0){
					mora = 'style="background-color:#F77577"';
					vlrMora = vlrMora+parseFloat(data[i].IMPORTE);
				}else{
			        mora = 'style="background-color:#75F7A8"';
				}
				if($.trim(data[i].CLASE_DOCUMENTO) == 'RV'){
					ver = '<span onClick="Verfactura(\''+$.trim(data[i].REFERENCIA)+'\')" class="glyphicon glyphicon-eye-open" style="font-size: 22px; color: green;"></span>';
				}else if($.trim(data[i].CLASE_DOCUMENTO) == 'DZ'){
			       ver = '<span onClick="Verfactura(\''+$.trim(data[i].REFERENCIA_FACTURA)+'\')" class="glyphicon glyphicon-eye-open" style="font-size: 22px; color: green;"></span>';
				}else{
				   ver = '';
				}
				detalle+='<tr>'+
				          '<td>'+data[i].NUMERO_DOCUMENTO+'</td>'+
						  '<td>'+data[i].REFERENCIA+'</td>'+
						  '<td>'+data[i].CLASE_DOCUMENTO+'</td>'+
						  '<td>'+ver+'</td>'+
						  '<td>'+data[i].FECHA_BASE+'</td>'+
						  '<td '+style+'>'+data[i].FECHA_PAGO+'</td>'+
						  '<td '+style+'>'+data[i].CONDICION_PAGO+'</td>'+
						  '<td '+style+' '+mora+' >'+data[i].DEMORA+'</td>'+
						  '<td '+style+'>'+data[i].DIAS+'</td>'+
						  '<td>'+formatNum(data[i].IMPORTE,'$')+'</td>'+
						  '<td>'+formatNum(parseFloat(data[i].VNETO)+parseFloat(data[i].BASE_PP),'$')+'</td>'+
						  '<td>'+data[i].TEXTO+'</td>'+
						  '<td>'+data[i].REFERENCIA_FACTURA+'</td>'+
						'</tr>';
			   total +=parseFloat(data[i].IMPORTE);
			   cont++;
		    }
			
			
			var tabla ='<table class="table">'+
			            '<thead>'+
						 '<tr>'+
						  '<th>VALOR TOTAL : '+formatNum(total,'$')+'</th>'+
						  '<th>PARTIDAS    : '+cont+'</th>'+
						  '<th>VALOR MORA  : '+formatNum(vlrMora,'$')+'</th>'+
						  '<th colspan="10"></th>'+
						 '</tr>'+
						 '<tr>'+
						  '<th>DOCUMENTO</th>'+
						  '<th>REFERENCIA</th>'+
						  '<th>CLASE</th>'+
						  '<th>VER</th>'+
						  '<th>FECHA BASE</th>'+
						  '<th '+style+'>FECHA PAGO</th>'+
						  '<th '+style+'>CONDICION</th>'+
						  '<th '+style+'>DEMORA</th>'+
						  '<th '+style+'>DIA</th>'+
						  '<th>IMPORTE</th>'+
						  '<th>BASE PP</th>'+
						  '<th>TEXTO</th>'+
						  '<th>REF FACTURA</th>'+
						'</tr>'+
						'</thead>'+
						'<tbody>'+
						detalle+
			            '</tbody>'+
						'<thead>'+
						 '<tr>'+
						  '<th>VALOR TOTAL : '+formatNum(total,'$')+'</th>'+
						  '<th>PARTIDAS : '+cont+'</th>'+
						  '<th>VALOR MORA : '+formatNum(vlrMora,'$')+'</th>'+
						  '<th colspan="10"></th>'+
						 '</tr>'+
						'</thead>'+
					  '</table>';
			$("#dvResultCartera").html(tabla);
			}else{
			   $("#dvResultCartera").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>EL CLIENTE NO POSEE DOCUMENTOS PENDIENTES'+									                                        '</div>');
			}
			UnloadImg();
		}
 }).fail(function(data){
   console.log(data);
 })
}
//Guardar direcciones alternativas
function GuardarDireccion(){
$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "html",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'G_DIRECCIONES',
		   codigo:$("#txtCodigo").val(),
		   dpto : $("#slcDtpo").val(),
		   mpio : $("#slcCiudad").val(),
		   dir  : $("#txtDir_alt").val()
		},
		success: function(data){
		  if(data==1){
		    swal('Excelente!','Direccion almacenada correctamente!','success');
			$("#txtDir_alt").val('')
			Direcciones();
		  }else{
		    swal('Oops!','Error al intentar almacenar esta direccion!','error');
		  }
		}
});
}
//Guardar pagare
function GuardarPagare(){
	var nombre="";
 	if($("#pagarePDF").val()!=''){ 
		uploadAjax('pagarePDF','pagare'); 	
		$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "html",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'G_PAGARES',
		   c_sap:$("#txtCodigo").val(),
			adj : $("#npagarePDF").val()
		},
		success: function(data){
			console.log(data)
		  if(data==1){
		    swal('Excelente!','El acuerdo se guardo correctamente!','success');
			  
		  }else{
		    swal('Oops!','Error al intentar almacenar este acuerdo!','error');
		  }
		}
});
 }else{console.log('No se sube pdf. Selecciona uno primero')}
		console.log('Inicio almacenamiento del registro')

}
//Guardar acuerdo comercil
function GuardarAcuerdo(){
	var nombre="";
 	if($("#acuerdoPDF").val()!=''){ 
		uploadAjax('acuerdoPDF','acuerdo');
		$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/CRM.php",
		async:true,
		dataType: "html",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'G_ACUERDOS',
		   c_sap:$("#txtCodigo").val(),
		   acu :$("#numeroAcu").val(),
		   f_ini : $("#fechaiAcu").val(),
		   f_fin: $("#fechafAcu").val(),
		   mont : $("#montoAcu").val(),
		   inc  : $("#incenAcu").val(),
		   obs  : $("#obsAcu").val() ,
			adj : $("#nacuerdoPDF").val()
		},
		success: function(data){
			console.log(data)
		  if(data==1){
		    swal('Excelente!','El acuerdo se guardo correctamente!','success');
			
 Listar_acuerdos();
		  }else{
		    swal('Oops!','Error al intentar almacenar este acuerdo!','error');
		  }
		}
});
								  
	}else{console.log('No se sube imagen. Selecciona una primero')}
	
 	console.log('Inicio almacenamiento del registro')

}

function uploadAjax(caja,tipo){
var inputFileImage = document.getElementById(caja);
var file = inputFileImage.files[0];
var data = new FormData();
data.append('archivo',file);
data.append('op','subir');
data.append('tipo',tipo);
data.append('codigo',$("#txtCodigo").val());
data.append('numero',$("#numeroAcu").val());
var url = "../models/CRM.php";
$.ajax({
        url:url,
        type:"POST",
        contentType:false,
        data:data,
        processData:false,
        cache:false,
		async:false,
		success: function(data)
		{ console.log(data)
			$("#n"+caja).val(data) 
		}
	   });
}
function Limpiar(){
	$("#Organizacion").val(parent.parent.$("#org").val());	
	$("#Tipopartidas").val('S');
	$("#txtCliente").val('');
	$("#txtCliente").focus();
	$("#txtCreado").val('');
	$("#txtFhNacimiento").val('');
	$("#txtNit").val('');
	$("#txtDigito").val('');
	$("#txtTipoNit").val('');
	$("#txtPerfil").val('');
	$("#txtCodigo").val('');
	$("#txtSexo").val('');
	$("#txtNombres").val('');
	$("#txtRazon").val('');
	$("#txtTel1").val('');
	$("#txtTel2").val('');
	$("#txtTel3").val('');
	$("#txtMail").val('');
	$("#txtCupo").val('');
	$("#txtCondicion").val('');
	$("#txtTelevendedor").val('');
	$("#txtVendedor").val('');
	$("#txtLista").val('');
	$("#txtSector").val('');
	$("#txtCanal").val('');
	$("#txtOficina").val('');
	$("#txtZonaVenta").val('');
	$("#txtDireccion").val('');
	$("#txtCiudad").val('');
	$("#txtDepartamento").val('');
	$("#chkAControlados").attr('checked',false);
	$("#chkInstitucionales").attr('checked',false);
	$("#chkAutoretenedor").attr('checked',false);
	$("#chkCree").attr('checked',false);
	$("#chkGranContrib").attr('checked',false);
	$("#chkICA").attr('checked',false);
	$("#chkIVA").attr('checked',false);
	Departamentos();
	$("#InpMaterial").val('');
	$("#libtn2,#libtn3,#libtn4,#libtn5,#libtn6").addClass("disabled disabledTab");
	$("#btn2,#btn3,#btn4,#btn5,#btn6").removeAttr("data-toggle","tab");
	$("#Mapa").html('');
}
function btnRecibo(){
  alert();
}
function LoadImg(texto){
	 html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".form-control").attr("disabled",true);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
}

function CargarClienteLogin(){

  	//$("#txtSexo").attr('readonly', true); 
	 $.ajax({
		     type      : "POST",
		     encoding  : "UTF-8",
		     url       : "../models/CRM.php",
		     async     : true,
		     dataType  : "json",
		     beforeSend: function(){$("#Aficiones").html("<h3>CARGANDO...</h3>");},
		     data: {
		             op  			:"CargarClienteLogin",
		             id_cliente 	:$("#IdUser").val(),
		             org	        :$("#org").val()
				 
		     },
		     success: function(data){
			   $("#txtCreado").val(data[0].FECHA_CREACION);
				$("#txtFhNacimiento").val(data[0].FECHA_NACIMIENTO);
				$("#txtNit").val(data[0].NIT);
				$("#txtDigito").val(data[0].NIT_DIGITO);
				$("#txtTipoNit").val(data[0].NIT_TIPO);
				$("#txtPerfil").val(data[0].PERFIL_TRIBUTARIO);
				$("#txtCodigo").val(data[0].CODIGO_SAP);
				$("#txtSexo").val(data[0].SEXO);
				$("#txtNombres").val(data[0].NOMBRES);
				$("#txtRazon").val(data[0].RAZON);
				$("#txtTel1").val(data[0].TELEFONO1);
				$("#txtTel2").val(data[0].TELEFONO2);
				$("#txtTel3").val(data[0].TELEFONO3);
				$("#txtMail").val(data[0].EMAIL);
				$("#txtCupo").val(formatNum(data[0].CUPO_CREDITO,'$'));
				$("#txtCondicion").val(data[0].CONDICION_PAGO);
				$("#txtTelevendedor").val(data[0].TELEVENDEDOR);
				$("#txtVendedor").val(data[0].VENDEDOR);
				$("#txtLista").val(data[0].LISTA);
				$("#txtSector").val(data[0].SECTOR);
				$("#txtCanal").val(data[0].CANAL_DISTRIBUCION);
				$("#txtOficina").val(data[0].OFICINA_VENTAS);
				$("#txtZonaVenta").val(data[0].ZONA_VENTAS);
				$("#txtDireccion").val(data[0].DIRECCION);
				$("#txtCiudad").val(data[0].CIUDAD);
				$("#txtDepartamento").val(data[0].DEPARTAMENTO);
				if(data[0].CONTROLADOS == 1){$("#chkAControlados").attr('checked',true);}else{$("#chkAControlados").attr('checked',false);}
				if(data[0].INSTITUCIONAL== 1){$("#chkInstitucionales").attr('checked',true);}else{$("#chkInstitucionales").attr('checked',false);}
				if(data[0].AUTORETENEDOR== 1){$("#chkAutoretenedor").attr('checked',true);}else{$("#chkAutoretenedor").attr('checked',false);}
				if(data[0].EXCENTO_CREE== 1){$("#chkCree").attr('checked',true);}else{$("#chkCree").attr('checked',false);}
				if(data[0].GRAN_CONTRIBUYENTE== 1){$("#chkGranContrib").attr('checked',true);}else{$("#chkGranContrib").attr('checked',false);}
				if(data[0].RESPONSABLE_ICA== 1){$("#chkICA").attr('checked',true);}else{$("#chkICA").attr('checked',false);}
				if(data[0].EXCENTO_IVA== 1){$("#chkIVA").attr('checked',true);}else{$("#chkIVA").attr('checked',false);}
				var rol = $.trim($("#Rol").val());
				if(rol == 17 || rol == 1){ ///la modificacion de direcciones alternas solo es para administradores y gerentes de cartera
				  $("#libtn2").removeClass("disabled disabledTab");
				  $("#btn2").attr("data-toggle","tab");
				}
				$("#libtn3,#libtn4,#libtn5,#libtn6,#libtn7").removeClass("disabled disabledTab");
				$("#btn3,#btn4,#btn5,#btn6,#btn7").attr("data-toggle","tab");
				Direcciones();
				 $("#divCreaAcuerdo").hide()
				 Listar_acuerdos();
		 
	     	}
	  }).fail(function(data){
		  console.log(data);
		  $("#Aficiones").html("<h3>ERROR..."+data+"</h3>");
	  });
	
			    
	
}