$(function(){	
    Limpiar();
	var org = $("#Org").val();
    $("#Organizacion").val(org);
    Oficinas();
	Procesos();
   //change	    
    $("#Organizacion").change(function(){
 	 Oficinas();   
	 Procesos();
    });
	$("#slc_oficina").change(function(){
	 Procesos();
	});
	$("#trFact").hide();
	$("#slc_tipo").change(function(){
		CargarCausal($(this).val());
	});
	CargarCaptcha()
    CargarCausal($("#slc_tipo").val());
	$('#TxtCliente').autocomplete({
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
				$("#TxtCodigo").val(ui.item.CODIGO_SAP);
				$("#TxtVendedor").val(ui.item.VENDEDOR);
				$("#slc_tipo, #slc_causal, #Txttelefono, #TxtEmail, #Txtasunto, #TxtMensaje, #adjunto1, #adjunto2, #valorCapt").attr('disabled',false);
				$("#Organizacion, #slc_oficina, #TxtCliente").attr('disabled',true);
			}
		});
	
     $("#btn_enviar").click(function(){
	   if($("#TxtCodigo").val()!=""){
		if($("#Txttelefono").val()!=""){
			if($("#TxtEmail").val()!=""){
				if($("#Txtasunto").val()!=""){
					if($("#TxtMensaje").val()!=""){					   
					    if($("#valorCapt").val()!=""){
							   if($("#slc_area").val()!=0){
						           	$.ajax({
											url     : '../models/captcha/VerifCaptha.php',
											type    : 'POST',
											dataType: 'html',
											async:false,
											data    : {"valor": $("#valorCapt").val()},
											success: function(data){
												//si la captcha es correcta
												if(data=="1"){
					                                InsertarPqrs();
												}else{
												  swal('Oops','La CAPTCHA no coincide','error');
												}
												
											}
										});
							  }else{
							   swal('Oops','Debe escoger un área válida','error');
							   $("#slc_area").focus();
							  }	
						}else{
						   swal('Oops','Debe diligenciar la CAPTCHA','error');
						   $("#valorCapt").focus();
						}					   
					}else{
					   swal('Oops','Debe diligenciar la causal','error');
					   $("#TxtMensaje").focus();
					}
				}else{
				   swal('Oops','Debe diligenciar el Asunto','error');
				   $("#Txtasunto").focus();
				}
			}else{
			   swal('Oops','Debe diligenciar el Email','error');
			   $("#TxtEmail").focus();
			}	
		}else{0
			swal('Oops','Debe diligenciar el telefono','error');
			$("#Txttelefono").focus();
		}
	   }else{
			swal('Oops','Debe seleccionar un cliente','error');
			$("#TxtCliente").focus();
		}
	});
	
	$("#slc_causal").change(function(){
		
		getProccessId($(this).val())
		.then(resp=>{
			$("#slc_area").val(resp.proceso);		
		})
		.catch(e=>console.error(e))
		
	});	
	
});


async function  getProccessId(causal_id){
	
	return new Promise((resolve,reject)=>{
		 
		$.ajax({
		url: "../models/Pqrs.php",
		global: false,
		type: "POST",
		data : ({
			     op      	: "S_PROCESOS_X_CAUSAL", 
		         causal_id  : causal_id,

				}),
		dataType: "json",
		async:true,
		success: function(data){
			resolve(data);
		}
		}).fail(function(e){
			reject(e);
		});
	})
	
}

function Oficinas(){
	var op = '';
	var org = $("#Organizacion").val();
	if(org == '1000'){
	   op = '<option value="1100">MONTERIA</option>'+
	        '<option value="1200">CARTAGENA</option>';	        
	}else{
	   op = '<option value="2100">MEDELLIN</option>'+
	        '<option value="2200">BOGOTA</option>'+
			'<option value="2300">CALI</option>';
	}
    $("#slc_oficina").html(op);		 
}



async function getCausales(){
	
	return new Promise((resolve,reject)=>{
		
		$.ajax({
			url: "../models/CausalesPqrs.php",
			global: false,
			type: "POST",
			data : ({ op      : "get_causales"}),
			dataType: "json",
			async	:true,
			success :function(data){
				resolve(data);
			}
		}).fail(function(data){
			reject(data);
		});		
		
	})
	
}



function CargarCausal(tp){
	var op='';
	switch (parseInt(tp)){
		case 1:
		      op+='<option value="0">No aplica</option>';
			  $("#trFact").hide();
		break;
		case 2:
		      op+='<option value="0">No aplica</option>';
			  $("#trFact").hide();
		break;
	    case 3:
		    /*  op+='<option value="1">Faltante</option>'+
				  '<option value="2">Sobrante</option>'+
				  '<option value="3">Averia</option>'+
				  '<option value="4">Producto Cambiado</option>'+
				  '<option value="5">Servicio</option>'+
				  '<option value="6">Falta de Factura</option>'+
				  '<option value="7">Demora en la Entrega</option>'+
				  '<option value="8">Proximo a Vencer</option>'+
				  '<option value="9">No pedido</option>'+
				  '<option value="10">Diferencia de precio</option>'+
				  '<option value="11">Entrega trocada</option>'+
				  '<option value="12">Mal empaque</option>';*/
				getCausales()
				.then(resp=>{
					console.log(resp);
				 	resp.forEach(item=>{
					
						op+=`<option value="${item.id}">${item.causal}</option>`
					 
				 	})
				 
				 	$("#slc_causal").html(op);
			 	})
				.catch(e=>console.error(e))
			
			$("#slc_causal").html(op);			
			
			  $("#trFact").show();
		break;
		case 4:
		  op+='<option value="0">No aplica</option>';
		  $("#trFact").hide();
		break;
	}// switch
	$("#slc_causal").html(op);
}
function Limpiar(){
	$("#slc_tipo, #slc_causal, #Txttelefono, #TxtEmail, #Txtasunto, #TxtMensaje, #adjunto1, #adjunto2,#valorCapt").attr('disabled',true);
	$("#Organizacion, #slc_oficina, #TxtCliente").attr('disabled',false);
	$("#Txttelefono").val("");
	$("#TxtMensaje").val("");
	$("#Txtasunto").val("");
	$("#TxtEmail").val("");	
	$("#TxtCodigo, #TxtCliente, #TxtVendedor").val("");
	$("#TxtCliente").focus();
	$("#adjunto1").val('');
	$("#adjunto2").val('');
}

//Realiza la peticion AJAX
function CargarCaptcha() {
	 $.ajax({
             url: '../models/captcha/captcha2.php',
   	         type: 'post',
   	         dataType: 'text',
			 async:false,
   	         data:{"capt":"visto"}
   })
   .done(function(data) {
     if(data){
		var visto=$.parseJSON(data);
		//Canva Graficamos el texto devuelto por 
		//el servidor
		var canva=document.getElementById("capatcha");
		var dibujar=canva.getContext("2d");
		canva.width = canva.width;
		dibujar.fillStyle="#2594D1";
		dibujar.font='20pt "NeoPrint M319"';
		dibujar.fillText(visto.retornar,6,39);
		console.log(data);		 
	 }


   	//console.log(data);
   })
   .fail(function() {
   	console.log("error");
   })
   .always(function() {
   	console.log("complete");
   });
   
}

function InsertarPqrs(){
     var fact = $("#NumFactura").val();
	 var tipo = $("#slc_tipo").val();
	 var sw   = 0;
	 if(tipo == 3){
		 if(fact!=''){
		   if(fact.length == 10){
			 sw = 0;
		   }else{
			 sw = 1;
		   }
	     }else{
		    sw = 2;
		 }
	 }else{
	   sw = 0;
	 }
	 if(sw == 0){
		 Codigo_sap = $("#TxtCodigo").val();
		 org        = $("#Organizacion").val();
		 oficina    = $("#slc_oficina").val();
		 tipo       = $("#slc_tipo").val();
		 asunto     = $("#Txtasunto").val();
		 email      = $("#TxtEmail").val();
		 msj        = $("#TxtMensaje").val();
		 tel        = $("#Txttelefono").val();
		 causal     = $("#slc_causal").val();
		 vendedor   = $("#TxtVendedor").val();
		 nfact      = $("#NumFactura").val();
		 adjname1   = uploadAjax('adjunto1');
		 adjname2   = uploadAjax('adjunto2');
		 area       = $("#slc_area").val();
		 
		
		 $.ajax({
					url: "../models/Pqrs.php",
					global: false,
					type: "POST",
					error: function(){
						// bloq(false);
					},
					beforeSend: function(){
						 //bloq(true);
					},
					
					data : ({ op         : "I", 
							  Codigo_sap : Codigo_sap,
							  org        : org,
							  oficina    : oficina,
							  tipo       : tipo,
							  asunto     : asunto,
							  email      : email,
							  msj        : msj,
							  tel        : tel,
							  causal     : causal,
							  vendedor   : vendedor,
							  nfact      : nfact,
							  adjname1   : adjname1,
							  adjname2   : adjname2,
							  area       : area 
							 }),
					dataType: "html",
					async:false,
					success: function(data){console.log(data);
						 if(data>0){
							swal('Ticket #'+data,'Tu solicitud ha sido enviada satisfactoriamente!','success');
							Limpiar();
							//Email(tipo,asunto,causal,org,oficina,Codigo_sap,tel,email,vendedor,msj,nfact,'E');						
						 }else{
							swal('Oops!','No se puedo enviar la solicitud!','warning');
						 }
					}
		 }).fail(function(data){
			 console.log(data);
			 // bloq(false);
		 });
	 }else if (sw == 1){
	   swal('Oops','El numero de la factura debe tener minimo 10 digitos','error');
	 }else{
	   swal('Oops','Debe digitar un numero de factura','error');
	 }
}


function uploadAjax(idtxt){
	var inputFileImage = '';
	var file           = '';
	var data           = '';
	var date           = '';
	var nombre         = '';
	
	if($("#"+idtxt).val() != ''){
		inputFileImage = document.getElementById(idtxt);
		file = inputFileImage.files[0];
		data = new FormData();
		date = new Date();
		nombre = idtxt+'_pqrs_'+date.getDate()+date.getDay()+date.getFullYear()+date.getSeconds();
		data.append('archivo',file);
		data.append('op','SUBIR');
		data.append('nombre',nombre);
		$.ajax({
			url         : "../models/Pqrs.php",
			type        : "POST",
			contentType : false,
			data        : data,
			processData : false,
			cache       : false,
			dataType    : "json",
			async       : false,
			success     : function(data){ //alert(data['status']);alert(data['nombre']);
				if(data['status'] != true){
				  nombre = '';
				}else{
				  nombre = data['nombre'];
				}
			}
		}).always(function(data){
			//console.log(data);
		});
	}
	return nombre;
}
function fileValidation(idtxt){ 
    var fileInput = document.getElementById(idtxt);
    var filePath = fileInput.value;
    var allowedExtensions = /(.pdf)$/i;///(.jpg|.jpeg|.png|.pdf)$/i;
    if(!allowedExtensions.exec(filePath)){
        swal('Oops','Solo se permiten archivos con extensión PDF.','error');
        fileInput.value = '';
        return false;
    }else{
        //Image preview
        /*if (fileInput.files && fileInput.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').innerHTML = '<img src="'+e.target.result+'"/>';
            };
            reader.readAsDataURL(fileInput.files[0]);
        }*/
		return true;
    }
}
function Procesos(){
	$.ajax({
		url: "../models/Pqrs.php",
		global: false,
		type: "POST",
		data : ({
			     op      : "C_PROCESOS", 
				 oficina : $("#slc_oficina").val()
				}),
		dataType: "json",
		async:false,
		success: function(data){ 
			 var op = '<option value="0">Seleccione Area</option>';
			 for(var i=0;i<data.length;i++){
			     op+='<option value="'+data[i].cod+'">'+data[i].cod+' - '+data[i].proceso+'</option>';
			 }
			 $("#slc_area").html(op);
		}
	});
}