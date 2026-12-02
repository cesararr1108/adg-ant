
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
		//console.log(data);		 
		var canva=document.getElementById("capatcha2");
		var dibujar=canva.getContext("2d");
		canva.width = canva.width;
		dibujar.fillStyle="#2594D1";
		dibujar.font='20pt "NeoPrint M319"';
		dibujar.fillText(visto.retornar,6,39);
	 }


   	//console.log(data);
   })
   .fail(function(data) {
   	console.log(data);
   });
   
}


/****************************************************************/
function ValidarNit(){
	nit=$.trim($("#nit").val());
	x=0;
	$.ajax({
			url   : "../models/Solicitudes_web.php",
			global: false,
			type  : "POST",
			data  : ({ op:"VERIFICAR" ,nit  :nit}),
			dataType: "json",
			async   : false,
			success : function(data){//alert(data);			    
				if(data.length>0){
					x=1;
				}else{
				  x=0;	
				}
																
			}
															
	});
	return x;
}



function email(codigo_sap,cedula,nombres,apellidos,correo,telefono,org,nit,correo2,drogueria,contacto){
	 
	 $.ajax({
			  url    : "../models/Solicitudes_web.php",
			  global : false,
			  type   : "POST",
			  data  : ({ 
						 op: "EMAIL",
						 codigo_sap :codigo_sap,
						 cedula     :cedula,
						 nombres    :nombres,
						 apellidos  :apellidos,
						 correo     :correo,
						 telefono   :telefono,
						 org        :org,
						 nit        :nit,
						 correo2    :correo2,
						 drogueria  :drogueria,
				  		 contacto   :contacto
					  }),
			dataType: "html",
			async   : false,
			success : function(data){//alert(data);
			
			      
			}
	 });
}


//
function BuscarNit(){
  nit=$("#nit").val();
  if($.trim(nit)!=""){
	   $.ajax({
			    url   : "../models/Solicitudes_web.php",
			    global: false,
				type  : "POST",
						  data : ({ 
						            op: "BUSCAR",nit:nit
						 }),
				dataType: "json",
				async:false,
				error: function(){
					$("#nit").removeClass("NitTrue");
					$("#register-form input:not(.nit),select").attr("disabled",true);
				},
				success: function(data){
			       ///alert(data);return false;
					
				    if(data.length>0){
				        html="";
						CargarCaptcha();
					    for(var i =0;i<data.length;i++){
							d=data[i];
							if(d.ORGANIZACION_VENTAS==1000){des_org="CM";}else{des_org="ROMA";}
							html+='<option value="'+d.ORGANIZACION_VENTAS+'">'+des_org+'</>';
							$("#TxtCod_sap").val(d.CODIGO_SAP);
							$("#TxtOficina").val(d.OFICINA_VENTAS);
						
						}//FOR
						 $("#organizacion").html(html);
						$("#nit").addClass("NitTrue");
						$("#register-form input,select").attr("disabled",false);
					}else{
						 Swal.fire(
						  'Error!',
						  'No se encontró el nit '+$("#nit").val()+'!',
						  'warning'
						);
						 $("#nit").removeClass("NitTrue");
						 $("#register-form input:not(.nit),select").attr("disabled",true);
						 $("#register-form input:not(.nit),select").val("");
						 $("#TxtOficina").val("");
						 $("#organizacion").html("");

					}
				}//DATA
	   });
  }
}

function validarEmail(valor,tipo) {
	//valor = email a validar
	//tipo  = si se desea validar la estructura del correo o si se requiere adicional validar si esta en nuestra base.
	//        (0 == sin validacion interna || 1 = con validacion interna)
	var sw = false;
	if (/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/.test(valor)){		
	     if(tipo == 1){
			  $.ajax({
					url      : "../models/Login.php",
					type     : 'POST',
					dataType : 'json',
					async    : false,
					data     : {
						op    : "ValidaCorreo",
						email : valor
					},
					success: function(data){ 
						if(data.length > 0){
						   sw = true;
						   $LOGIN = data[0].login;
						   $NAME  = data[0].nombres;
						   $ORG   = data[0].org;
						}
					}
			  });
		  }else{
	         sw = true;
		  }
	} 
    return sw;
}


//
function enter2tab(e)
{
 if (e.keyCode == 13) 
 {
  cb = parseInt($(this).attr('tabindex'));
  if ($(':input[tabindex=\'' + (cb + 1) + '\']') != null) 
  {
   $(':input[tabindex=\'' + (cb + 1) + '\']').focus();
   $(':input[tabindex=\'' + (cb + 1) + '\']').select();
   e.preventDefault();
   return false;
  }
 }
} 


$(document).ready(function(){	
	
	
	
	 //FOCUSOUT
	 $("#nit").focusout(function(){
		 vlr=$.trim($(this).val());
			if(vlr!=""){
				if(ValidarNit()>0){
					alert("El nit "+$("#nit").val()+" , ya se encuentra asociado a una cuenta de ADG!. Por favor verifique o consulte con el administrador del sistema");
					$("#nit").val("");
					$("#nit").focus();
				}else{
					BuscarNit();
				}
				//
			}else{
				$("#register-form input:not(.nit),select").attr("disabled",true);
				$("#register-form input").val("");
				$("#organizacion").html("");
				$("#TxtOficina").val("");
				$("#nit").removeClass("NitTrue");
			}
	 });
	
	
 $("#nit").keyup(function(e){
	var tecla = (document.all) ? e.keyCode : e.which;
	vlr=$.trim($(this).val());
	if(vlr!=""){
	  if(tecla==13){
		BuscarNit();
	   }
	}else{
	  $("#register-form input").val("");
	  $("#register-form input:not(.nit),select").attr("disabled",true);
	  $("#organizacion").html("");
	  $("#TxtOficina").val("");
	  $("#nit").removeClass("NitTrue");
	}

 });

$("#register-submit").click(function(){	
   if($("#TxtCod_sap").val()!=""){	
	   
	 if($("#nit").val()!=""){	
		 
		 if($("#drogueria").val()!=""){	
			 
			if($("#cedula").val()!=""){	
				
				 if($("#nombres").val()!=""){
					 
					 if($("#apellidos").val()!=""){
					 
					  if($("#contacto").val()!=""){
						 
						  if($("#email").val()!=""){
							  
							   if($("#telefono").val()!=""){
								   
								   if(validarEmail($("#email").val(),0)){
								       $.ajax({
											url     : '../models/captcha/VerifCaptha.php',
											type    : 'POST',
											dataType: 'html',
											async:false,
											data    : {"valor": $("#valorCapt").val()},
											success: function(data){
												//si la captcha es correcta
												if(data=="1"){
														nit       =$("#nit").val();
														cedula    =$("#cedula").val();
														nombres   =$("#nombres").val();
														apellidos =$("#apellidos").val();
														codigo_sap=$("#TxtCod_sap").val();
														correo    =$("#email").val();
														telefono  =$("#telefono").val();
														org       =$("#organizacion").val();//organizacion en la que solicita el usuario
														oficina   =$("#TxtOficina").val();
														correo2   =$("#email2").val();
														drogueria =$("#drogueria").val();
														contacto  =$("#contacto").val();
													
														$.ajax({
																url   : "../models/Solicitudes_web.php",
																global: false,
																type  : "POST",
																data  : ({ 
																			op: "INSERTAR",
																			codigo_sap : codigo_sap,
																			cedula     : cedula,
																			nombres    : nombres,
																			apellidos  : apellidos,
																			correo     : correo,
																			telefono   : telefono,
																			org        : org,
																			nit        : nit,
																			correo2    : correo2,
																			drogueria  : drogueria,
																			oficina    : oficina,
																			contacto   : contacto
																		}),
															dataType: "html",
															async   : false,
															success : function(data){
																		 if(data>0){
																			 //swal('','','success');
																			 Swal.fire(
																				  'Correcto!',
																				  'Tu solicitud ha sido enviada satisfactoriamente!',
																				  'success'
																			 );
																			 $("#register-form input").val("");	
																			 $("#organizacion").html("");
																			 $("#TxtOficina").val("");
																			 $("#register-form input:not(.nit),select").attr("disabled",true);
																			 $('#login-form-link').trigger("click");
																			 $("#User").focus();
																			 email(codigo_sap,cedula,nombres,apellidos,correo,telefono,org,nit,correo2,drogueria,contacto);
																		 }else{
																			  Swal.fire(
																				  'Correcto!',
																				  'No se puedo enviar la solicitud! '+data,
																				  'warning'
																				);
																		 }
																	}
														
															}).fail(function(data){
																console.log(data); 
															});//$.ajax({ |
														
													}//data==1  
													else{
														alert("Por favor digite los caracteres de la imagen nuevamente!");
														CargarCaptcha();
													}
												}//data

								  });//ajax 
								   }//if(validarEmail)
							   }//if($("#telefono").val()!=""){
						  }//if($("#email").val()!=""){
					  }
					}
				 }//if($("#nombres").val()!=""){
			}//f($("#cedula").val()!=""){
		   }
		}//if($("#nit").val()!=""){
   }//if($("#TxtCod_sap").val()!=""){
 });
	
CargarCaptcha();

});