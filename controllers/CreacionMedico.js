var listados_medicos='';

function Departamentos(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Solicitudes.php",
		async:true,
		dataType: "json",
		beforeSend: function(){},
		data: {
		   op:'B_DEPARTAMENTOS'
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].DEPARTAMENTO+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#medico_dpto").html(option);
			Ciudades();
		}
 }).fail(function(data){
	 console.error(data);
 });
}


function Ciudades(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Solicitudes.php",
		async:true,
		dataType: "json",
		beforeSend: function(){},
		data: {
		   op:'B_CIUDADES',
		   dpto:$("#medico_dpto").val()
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].CIUDAD+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#medico_ciudad").html(option);
		}
 }).fail(function(data){
	 console.error(data);
 });
}

function MedicosEspecialidades(){
	 $.ajax({
			type: "POST",
			encoding:"UTF-8",
			url: "../models/PW-LAF.php",
			async:true,
			dataType: "json",
			beforeSend: function(){},
			data: {
			   op:'B_MEDICOS_ESPECIALIDAD'
			},
			success: function(data){
				option ='<option value="0">Selecciones</option>';
				for(var i=0; i<=data.length-1; i++){
					option +='<option value="'+data[i].ID+'">'+data[i].DESCRIPCION+'</option>';
				}
				$("#medico_especialidad").html(option);
			}
	 }).fail(function(data){
		 console.error(data);
	 });
}

//GEOLOCALIZACION

function ServiceStatus(){
    initLocationProcedure();
    var direccion = $("#lat").val()+','+$("#lng").val();
	var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
	$("#map_canvas").html(mapa); 
	//----------------------------------
}
function UbicarMarcador(){
    var direccion = $("#lat").val()+','+$("#lng").val();
	var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+
	           '&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
	$("#map_canvas").html(mapa); 	
}

function vemail(cadena){
	cadena=cadena.toLocaleLowerCase();
	return cadena.match(/^[_a-z0-9-]+(.[_a-z0-9-]+)*@[a-z0-9-]+(.[a-z0-9-]+)*(.[a-z]{2,3})+$/)

}// valida email con ; al final

/****************************************************************/
//
function validarFormMedico(){
	
	
	var sw=true;
	
	
	if($.trim($("#medico_identificacion").val())==''){
		sw=false;
		Swal.fire("Alerta","Digite algun tipo de identificacion para el  médico","warning");
		return false;
	}
	
	if($.trim($("#medico_nombres").val())==''){
		sw=false;
		Swal.fire("Alerta","Digite el nombre del médico","warning");
		return false;
	}
	
	if($.trim($("#medico_telefono").val())=='' || $.trim($("#medico_telefono").val())=='0'){
		sw=false;
		Swal.fire("Alerta","Digite un celular o  teléfono","warning");
		return false;
	}
	
	if($.trim($("#medico_email").val())==''){
		sw=false;
		Swal.fire("Alerta","Digite un celular o  teléfono","warning");
		return false;
	}
	if(!vemail($.trim($("#medico_email").val()))){
		sw=false;
		Swal.fire("Alerta","Formato no valido del email","warning");
		return false;
	}
	if($.trim($("#medico_consultorio").val())==''){
		sw=false;
		Swal.fire("Alerta","Debe digitar el nombre del  consultorio","warning");
		return false;
	}
	
	if($.trim($("#medico_direccion").val())==''){
		sw=false;
		Swal.fire("Alerta","Debe digitar la dirección del consultorio","warning");
		return false;
	}
	if($.trim($("#medico_secretaria_email").val())!=''  && !vemail($.trim($("#medico_secretaria_email").val()))){
		sw=false;
		Swal.fire("Alerta","Formato no valido del email","warning");
		return false;
	}
	
	return sw;
}



function LimpiarFormMedicos(){
	
	$("#medico_especialidad").val("0");
	$("#medico_especialidad").trigger("change");
	$("#medico_nombres").val("");
	$("#medico_telefono").val("");
	$("#medico_email").val("");
	$("#medico_celular").val("");
    $("#medico_consultorio").val("");
    $("#medico_direccion").val("");
	$("#medico_secretaria").val("");
    $("#medico_secretaria_email").val("");
	$("#medico_fnace").val("");
	$("#medico_fnace").inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });
	$("#lng").val("");
	$("#lat").val("");
	$("#BtnEditId").attr("disabled",true);
	$("#map_canvas").html("");
	$("#id_medico").val("0");
}

function MostrarMedico(i){
	

	d=listados_medicos[i];
	console.log(d);
	if(d.id_medico>0){
	
		$("#id_medico").val(d.id_medico);
		$("#medico_oficina").val(d.cod_oficina);
		$("#medico_especialidad").val(d.id_especializad);
		$("#medico_especialidad").trigger("change");
		$("#medico_identificacion").val(d.nit);
		$("#medico_nombres").val(d.nombres);
		$("#medico_telefono").val(d.telefono);
		$("#medico_email").val(d.email);
		$("#medico_celular").val(d.celular);
		$("#medico_dpto").val(d.departamento);
		$("#medico_ciudad").val(d.ciudad);
		$("#medico_consultorio").val(d.consultorio);
		$("#medico_direccion").val(d.direccion);
		$("#medico_fnace").val(d.fecha);
		$("#medico_secretaria").val(d.secretaria);
		$("#medico_secretaria_email").val(d.email_secretaria);	
		activaTab("dvMedicos");
		$("#result_medios").html("");
		$("#filtro_medicos").val("");
		$("#BtnEditId").attr("disabled",false);

		if(d.latitud!='0' && d.latitud!=''){
			$("#lat").val(d.latitud);
		}

		if(d.longitud!='0' && d.longitud!=''){
			$("#lng").val(d.longitud);
		}

		if(d.longitud!='0' && d.longitud!='' && d.latitud!='0' && d.latitud!=''){

		
			var direccion = $("#lat").val()+','+$("#lng").val();
			var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+
					   '&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
			$("#map_canvas").html(mapa);
		}


		listados_medicos=[];		

	}
	
	
}


//Funcion de activacion de Tabs
function activaTab(tab){
    $('.nav-tabs a[href="#' + tab + '"]').tab('show');
}

function EliminarMedico(id,ob){
	

	Swal.fire({
			  title: 'Desea eliminar el médico?',
			  text: "",
			  icon: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Si!'
			}).then((result) => { 
			  if (result.value) {
					 $.ajax({
						type		: 	"POST",
						encoding	:	"UTF-8",
						url			: 	"../models/PW-LAF.php",
						async		:	true,
						dataType	: 	"json",
						beforeSend	: 	function(){
							$(ob).attr("disabled",true);
						},
						data: {
						   op:'D_MEDICO',id:id
						},
						success: function(data){
							
							if(id>0){
								$(ob).parent().parent().remove();
							}else{
								Swal.fire("Error",data,'error');
							}
							$(ob).attr("disabled",false);
						}
					 }).fail(function(data){
						 console.error(data);
						 $(ob).attr("disabled",false);
					 });;
				 
			  }
			})
	
}

function BuscarMedico(dato,opc,obj){
	
	listados_medicos=[];

	 $.ajax({
			type		: 	"POST",
			encoding	:	"UTF-8",
			url			: 	"../models/PW-LAF.php",
			async		:	true,
			dataType	: 	"json",
			beforeSend	: 	function(){
				$(".form-medico").attr("disabled",true);
			},
			data: {
			   op:'S_MEDICO',opc:opc,dato:dato
			},
			success: function(data){
				console.log(data);
				if(data.length>0){
					
					
					listados_medicos=data;
					
					tb='<table class="table table-sm table-striped table_laf ">'+
							'<thead >'+
								'<tr>'+
									'<th>Ident</th>'+
									'<th>Especialidad</th>'+
									'<th>Nombres</th>'+
									'<th>Telefono</th>'+
									'<th>Celular</th>'+
									'<th>Dirección</th>'+
									'<th>Consultorio</th>'+
									'<th>Geo</th>'+
									'<th>Usuario</th>'+
									'<th></th>'+
									'<th></th>'+
								'</tr>'+	
							'</thead>'+
						'<tbody>';
					
					
					for(var i=0;i<data.length;i++){
						
						
						var d=data[i];
						if(obj!='T'){
							
								$("#id_medico").val(d.id_medico);
								$("#medico_oficina").val(d.cod_oficina);
								$("#medico_especialidad").val(d.id_especializad);
								$("#medico_especialidad").trigger("change");
								$("#medico_identificacion").val(d.nit);
								$("#medico_nombres").val(d.nombres);
								$("#medico_telefono").val(d.telefono);
								$("#medico_email").val(d.email);
								$("#medico_celular").val(d.celular);
								$("#medico_dpto").val(d.departamento);
								$("#medico_ciudad").val(d.ciudad);
								$("#medico_consultorio").val(d.consultorio);
								$("#medico_direccion").val(d.direccion);
								$("#medico_fnace").val(d.fecha);
								$("#medico_secretaria").val(d.secretaria);
								$("#medico_secretaria_email").val(d.email_secretaria);
								$("#BtnEditId").attr("disabled",false);
							
							if(d.latitud!='0' && d.longitud!='0'){
								direccion = d.latitud+','+d.longitud;
								mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+
										   '&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
								$("#map_canvas").html(mapa);
							}	
						}

						
						if(obj=='T'){
							
							if(d.latitud!='' && d.latitud!='0' && d.longitud!='' && d.longitud!='0' ){
								icon_geo='<i class="fa fa-check text-success"></i>';
							}else{
								icon_geo='<i class="fa fa-times text-danger"></i>';
							}
							
							tb+='<tr >'+
									'<td>'+d.nit+'</td>'+
									'<td>'+d.especializacion+'</td>'+
									'<td>'+d.nombres+'</td>'+
									'<td>'+d.telefono+'</td>'+
									'<td>'+d.celular+'</td>'+
									'<td>'+d.direccion+'</td>'+
									'<td>'+d.consultorio+'</td>'+
									'<td><b>'+icon_geo+'</b></td>'+
									'<td><b>'+d.usuario+'</b></td>'+
									'<td><button class="btn btn-sm btn-warning" onclick="MostrarMedico('+i+')"><i class="fas fa-pencil"></i></button></td>'+
									'<td><button class="btn btn-sm btn-danger" onclick="EliminarMedico('+d.id_medico+',this)"><i class="fas fa-trash"></i></button></td>'+
									
								'</tr>';
							
						}
						
					}//for
					
					if(obj=='T'){
						tb+='</tbody>';
						tb+='</table>';
						LimpiarFormMedicos();
						
						$("#result_medios").html(tb);
						
					}
					
				}else{
					
					LimpiarFormMedicos();
				}
				$(".form-medico").attr("disabled",false);
			}
	 }).fail(function(data){
		 console.error(data);
		 $(".form-medico").attr("disabled",false);
	 });	
}



function GuardarMedico(){
	
	
	var sw=validarFormMedico();
	
	
	if(sw){
		
		var oficina				=$("#medico_oficina").val();
		var especialidad		=$("#medico_especialidad").val();
		var identificacion		=$("#medico_identificacion").val();
		var nombres				=$("#medico_nombres").val();
		var telefono			=$("#medico_telefono").val();
		var medico_email		=$("#medico_email").val();
		var medico_celular		=$("#medico_celular").val();
		var medico_ciudad		=$("#medico_ciudad").val();
		var medico_dpto			=$("#medico_dpto").val();
		var medico_consultorio	=$("#medico_consultorio").val();
		var medico_direccion	=$("#medico_direccion").val();
		var medico_fnace		=$("#medico_fnace").val();
		var medico_secretaria	=$("#medico_secretaria").val();
		var mdecio_email_secre  =$("#medico_secretaria_email").val();
		var id_medico			=$("#id_medico").val();
		var	longitud=$("#lng").val();
		var latitud=$("#lat").val();
		var org					=$("#Organizacion").val();
		
		if(id_medico>0){
			opc='U_MEDICO';
		}else{
			opc='I_MEDICO';
		}
		
		
	   $.ajax({
			 url      : "../models/PW-LAF.php",
			 global   : false,
			 type     : "POST",
			 data     : ({ op				:opc,
						  org				:org,
						  oficina			:oficina,
						  especialidad		:especialidad,
						  identificacion	:identificacion,
						  nombres			:nombres,
						  telefono			:telefono,
						  medico_email		:medico_email,
						  medico_celular	:medico_celular,
						  medico_ciudad		:medico_ciudad,
						  medico_dpto		:medico_dpto,
						  medico_consultorio:medico_consultorio,
						  medico_direccion	:medico_direccion,
						  medico_fnace		:medico_fnace,
						  medico_secretaria	:medico_secretaria,
						  mdecio_email_secre:mdecio_email_secre,
						  id_medico			:id_medico,
						  latitud			:latitud,
						  longitud			:longitud
			 }),
		 	 beforeSend:function(){
				 $(".form-medico").attr("disabled",true);
			 },
			 dataType : "json",
			 async    : true,
			 success  : function(data){	
				 
				  if(data.length>0){
					  
					  d=data[0];
					  
					  if(d.error){
						  
						  Swal.fire("Error",d.mensaje,"error");
						  
					  }else{
						   
						  Swal.fire("Ok","Se creo correctamente el médico","success");
						  LimpiarFormMedicos();
						  $("#medico_identificacion").val("");
						  
						  if($("#call_back").val()>0){
							  parent.cargarMedico(d.id);
						  }
						  
					  }
				  }
				 
				 $(".form-medico").attr("disabled",false);
			 }
	   }).fail(function(data){
		   console.error(data);
		   $(".form-medico").attr("disabled",false);
	   });
		
	}
	
}


function ID_seg(){
	$.post('../models/ProgVisitaMed.php',{op:'SIG_ID'},function(data){
		console.log(data);
		$("#medico_identificacion").val(data);
	}).fail(function(data){

	});
	
}

function UpdateNit(nit){
	
	$.post('../models/ProgVisitaMed.php',{op:'UP_IDE',nit:nit,id:$("#id_medico").val()},function(data){
		console.log(data);
		if(data>0){
			$("#medico_identificacion").val($("#edit_identificacion").val());
			$("#edit_identificacion").val("");
			$("#ModalEditId").modal("hide");
			Swal.fire("Ok","Se actualizo correctamente el dato!","success");
		}else{
			Swal.fire("Error","Error al actualizar!","error");
		}
		
	}).fail(function(data){
		console.error(data);
		Swal.fire("Error","Error al actualizar!","error");
	});	
}


$(function(){
	
/*****************************************/
	//MEDICOS Y CLIENTES
	
	 Departamentos();
	 MedicosEspecialidades();
	
	 $("#medico_especialidad,#medico_dpto,#medico_ciudad").select2();
	
	 $("#NuevoMedico").click(function(){
		 LimpiarFormMedicos();
		 $("#medico_identificacion").val("");
		// $("#medico_identificacion").focus();
	 });
	
	 $("#medico_dpto").on('change',function(){
	  Ciudades();
     });
	
	 $("#medico_oficina").html(OficinasVentas('N'));
	
	$("#medico_fnace").inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });	
	
	$("#GuardarMedico").click(function(){
		GuardarMedico();
	});
	
	$("#medico_identificacion").focusout(function(){
		
		dato=$.trim($(this).val());
		
		if(dato!=''){
			BuscarMedico(dato,1,'I');// nit , opc: 1 buscar por nit 2:por id, DONDE CARGAR I:INPUST T:TABLA
		}
		
	});
	
	$("#filtro_medicos").keyup(function(e){
		
		dato=$.trim($(this).val());
		console.log(dato.length);
		if(dato.length>2){
			BuscarMedico(dato,3,'T');// nit , opc: 1 buscar por nit 2:por id, DONDE CARGAR I:INPUST T:TABLA
		}else{
			$("#result_medios").html('');
		}
		
	});
	
	$("#Buscar_medicos").click(function(){
		BuscarMedico('',0,'T');// nit , opc: 1 buscar por nit 2:por id, DONDE CARGAR I:INPUST T:TABLA
	});
	
	
	$("#sig").click(function(){
		ID_seg();
		$("#medico_identificacion").trigger("focusout");
	});
	
	$("#BtnEditId").click(function(){
		
		if($("#id_medico").val()>0){
		   $("#ModalEditId").modal("show");
		   $("#edit_identificacion").val($("#medico_identificacion").val());	
		}
		
	});
	
	$("#ActId").click(function(){
		
		if($.trim($("#edit_identificacion").val())!=''){
			UpdateNit($.trim($("#edit_identificacion").val()));
		}
	});
	
		
	
});