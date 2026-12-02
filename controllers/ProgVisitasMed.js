
//GEOLOCALIZACION

function ServiceStatus(){
    initLocationProcedure();
    var direccion = ',';
	var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+
	           '&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
	$("#map_canvas").html(mapa); 
	//----------------------------------
}
function UbicarMarcador(){
    var direccion = $("#lat").val()+','+$("#lng").val();
	var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+
	           '&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
	$("#map_canvas").html(mapa); 	
}

function HoraActual(){
	
	
	$.post('../models/ProgVisitaMed.php', 
		  { op: "h_i"},
		  function(data){
				console.log(data);
				date=data.split(":");
				h=date[0];
				m=date[1];
		
				if(h!='08'){
					$("#Notificacion").show();
					$("#medico_tipo_prog").val("I").attr("disabled",true);
				}else{
					$("#Notificacion").hide();
					$("#medico_tipo_prog").val("P").attr("disabled",false);
					if(m!='00'){
						$("#Notificacion").show().attr("disabled",true);
						$("#medico_tipo_prog").val("I");
					}
				}
				
			}).fail(function(data){
		console.error(data);
	});
}

function CargarVisitas(id){
	
	fecha=$("#fecha_prog").val();
	
	
}

function Limpiar(){
	
	$("#id_medico").val("0");
	$("#id").val("0");
	$("#medico").val("");
	$('#fecha_prog').datepicker("setDate", new Date() );
	$("#medico_motivo").val("");
	$("#medico_identificacion").val("");
	$("#medico_nombre").val("");
	$("#medico_especialidad").val("");
	$("#medico_objetivo").val("");
	$("#medico_objetivo2").val("");
	$("#medico_objetivo3").val("");
	$("#medico_nota").val("");
	$("#medico_consultorio").val("");
	$("#medico_direccion").val("");
	HoraActual();
	$('.nav-tabs a[href="#dvProg"]').tab('show');
	$('a[href="#dvProg"]').trigger("click");
	direccion=',';
	var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
	$("#map_canvas").html(mapa); 
}


function CrearProg(){
	
	
	var id_medico			=	$("#id_medico").val();
	var fecha_prog			=	$("#fecha_prog").val();
	var tipo_vista			=	$("#medico_tipo_prog").val();
	var medico_motivo		=	$("#medico_motivo").val();
	var medico_objetivo		=	$("#medico_objetivo").val();
	var medico_objetivo2	=	$("#medico_objetivo2").val();
	var medico_objetivo3	=	$("#medico_objetivo3").val();
	var medico_nota			=	$("#medico_nota").val();
	var id					=	$("#id").val();
	if(id>0){
		opc='U_PROG';
	}else{
		opc='I_PROG';
	}
	
	   $.ajax({
			 url      : "../models/ProgVisitaMed.php",
			 global   : false,
			 type     : "POST",
			 data     : ({ op				:opc,
						  id				:id,
						  id_medico			:id_medico,
						  fecha_prog		:fecha_prog,
						  tipo_vista		:tipo_vista,
						  medico_motivo		:medico_motivo,
						  medico_objetivo	:medico_objetivo,
						  medico_objetivo2	:medico_objetivo2,
						  medico_objetivo3	:medico_objetivo3,
						  medico_nota		:medico_nota
			 }),
		 	 beforeSend:function(){
				 $(".form-prog").attr("disabled",true);
			 },
			 dataType : "json",
			 async    : true,
			 success  : function(data){	
				 	console.log(data);
				  if(data.length>0){

						  d=data[0];
						  
						  if(!d.error){
							  Swal.fire("Ok","Se guardo correctamente el registro!","success");
							  Limpiar();
							  ListarProg();
						  }else{
							   Swal.fire("error","Error al guardar el registro!","error");
						  }
					  
				  }else{
					  Swal.fire("error","Erro al guardar el registro!","error");
				  }
				  $(".form-prog").attr("disabled",false);
			 }
	   }).fail(function(data){
		   console.error(data);
		    $(".form-prog").attr("disabled",false);
	   });
	
}

var items_prog=new Array();


function MostrarProg(i){
	
	Limpiar();
	d=items_prog[i];
	$("#id").val(d.id);
	$("#id_medico").val(d.id_medico);
	$("#fecha_prog").val(d.fecha_prog);
	$("#medico").val(d.nit+'  '+d.nombres);
	$("#medico_identificacion").val(d.nit);
	$("#medico_nombre").val(d.nombres);
	$("#medico_especialidad").val(d.especialidad);
	$("#medico_tipo_prog").val(d.tipo_visita);
	$("#medico_motivo").val(d.motivo_visita);
	$("#medico_objetivo").val(d.objetivo_impacto);
	$("#medico_objetivo2").val(d.objetivo_negociacion);
	$("#medico_objetivo3").val(d.objetivo_seguimiento);
	$("#medico_nota").val(d.nota);
	$("#medico_consultorio").val(d.consultorio);
	$("#medico_direccion").val(d.direccion);
	$('.nav-tabs a[href="#dvProg"]').tab('show');
	$('a[href="#dvProg"]').trigger("click");
	if(d.latitud!='0' && d.longitud!='0'){
		var direccion=d.latitud+','+d.longitud;
		var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
		$("#map_canvas").html(mapa); 					
	}
	items_prog=[];
	
	ListarProg();
}

/*GESTION */


function EliminarGestion(ob,id){
	
	Swal.fire({
			  title: 'Desea eliminar la programación?',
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
						url			: 	"../models/ProgVisitaMed.php",
						async		:	true,
						dataType	: 	"json",
						beforeSend	: 	function(){
							$(ob).attr("disabled",true);
						},
						data: {
						   op:'D_PROG',id:id
						},
						success: function(data){
							
							if(id>0){
								$(ob).parent().parent().remove();
								ListarProg();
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


function ListarProg(){
	
	  items_prog=[];
		
	   $.ajax({
			 url      : "../models/ProgVisitaMed.php",
			 global   : false,
			 type     : "POST",
			 data     : ({ op:'S_PROG','estado':'P',id:0,mod:1
			 }),
		 	 beforeSend:function(){
				 
			 },
			 dataType : "json",
			 async    : true,
			 success  : function(data){	
				 
				 items_prog=data;
				 $("#n_pendientes").text(data.length);
				 if(data.length>0){
					 
					 tb='<br><table class="table  table_laf">'+
						 	'<thead >'+
						 		'<tr>'+
						 			'<th>#</th>'+
						 			'<th>Fecha Prog</th>'+
						 			'<th>Id medico</th>'+
						 			'<th>Medico</th>'+
						 			'<th>Consultorio</th>'+
						 			'<th>Tipo visita</th>'+
						 			'<th>Fecha Cracion</th>'+
						 			'<th align="center">Estado</th>'+
						 			'<th></th>'+
								    '<th></th>'+
								    '<th></th>'+
						 		'</tr>'+
						 	'</thead>'+
						 	'<tbody>';
					 
					 for(var i=0;i<data.length;i++){
						 
						 d=data[i];
						 
						 
						 if(d.tipo_visita=='P'){
							 tipo_prog='Programada'
						 }else{
							 tipo_prog='Imprevista'
						 }
						 motivo=''
						 
						 if(d.estado=='P'){
							 cl_estado='alert-danger'
						 }else{
							 cl_estado='alert-success'
						 }
						 
						 tb+='<tr>'+
							 	'<td>'+(i+1)+'</td>'+
							 	'<td>'+d.fecha_prog+'</td>'+
							 	'<td>'+d.nit+'</td>'+
							 	'<td>'+d.nombres+'</td>'+
							 	'<td>'+d.consultorio+'</td>'+
							 	'<td>'+tipo_prog+'</td>'+
							 	'<td>'+d.fecha_hora+'</td>'+
							 	'<td><div style="width:30px;padding:4px;margin:0 auto" class="img-circle text-center '+cl_estado+'"><b>'+d.estado+'</b></div></td>'+
							 	'<td><button class="btn btn-sm btn-warning" onclick="MostrarProg('+i+')" title="Editar"><i class="fa fa-pencil"></i></button></td>'+
							 	'<td><button class="btn btn-sm btn-success" onclick="Gestionar('+i+')" title="Gestionar"><i class="fa fa-share"></i></button></td>'+
							    '<td><button class="btn btn-sm btn-danger" onclick="EliminarGestion(this,'+d.id+')" title="Eliminar"><i class="fa fa-trash"></i></button></td>'+
							 '</tr>';
						 
						 
					 }//
					 tb+='</tbody>';
					 tb+='<tr>'+
						 	'<td>'+(i)+'</td>'+
						 	'<td colspan="10"></td>'+
						 '</tr>';
					 
					 tb+='</table>';
					 
					 $("#result_gestion").html(tb);
					 
				 }else{
					 div='<div class="alert alert-danger">No tienes programaciones pendientes por gestionar</div>';
					 $("#result_gestion").html(div);
				 }
				 
			 }
	   }).fail(function(data){
		   console.error(data);
	   });
}


function validarForm(){
	
	sw=true;
	
	if($("#id_medico").val()=='0' || $("#id_medico").val()==''){
		
		Swal.fire("Alerta","Debe cargar un medico","warning");
		sw=false;
		return false;
	}
	
	if($("#medico_objetivo").val()=='' ){
		
		Swal.fire("Alerta","Debe escribir el objetivo de la visita","warning");
		sw=false;
		return false;
	}
	
	if($("#medico_objetivo").val().length<5){
	    Swal.fire("Alerta","El numero de caracteres del objetivo debe ser mayor a 5","warning");
		sw=false;
		return false;
	}
	return sw;
	
}

function LimpiarFormGestion(){
	
	$("#id").val("");
	$("#gestion_nit").val("");
	$("#gestion_nombre").val("");
	$("#gestion_especialidad").val("");
	$("#gestion_fecha").val("");
	$("#gestion_nota").val("");
	$("#sw_logro_imp").val("");
	$("#sw_logro_neg").val("");
	$("#sw_logro_seg").val("");
	$("#gestion_objetivo").val("");
	$("#logro_objetivo").val("");
	$("#gestion_objetivo2").val("");
	$("#logro_objetivo2").val("");
	$("#gestion_objetivo3").val("");
	$("#logro_objetivo4").val("");
	$("#gestion_nota").val("");
	$("#lat_gestion").val("");
	$("#lng_gestion").val("");
	$("#gestion_consultorio").val("");
	$("#gestion_direccion").val("");
	$("#gestion_obs").val("");
}

function validarFormGestion(){
	
	
}



function Gestionar(i){
	
	d=items_prog[i];
	
	
	$("#id").val(d.id);
	$("#gestion_fecha").val(d.fecha_prog);
	$("#gestion_nit").val(d.nit);
	$("#gestion_nombre").val(d.nombres);
	$("#gestion_especialidad").val(d.especialidad);
	$("#gestion_objetivo").val(d.objetivo_impacto);
	$("#gestion_objetivo2").val(d.objetivo_negociacion);
	$("#gestion_objetivo3").val(d.objetivo_seguimiento);
	$("#logro_objetivo").val(d.logro_impacto);
	$("#logro_objetivo2").val(d.logro_negociacion);
	$("#logro_objetivo3").val(d.logro_seguimiento);
	$("#sw_logro_imp").val(d.sw_logro_imp);
	$("#sw_logro_neg").val(d.sw_logro_neg);
	$("#sw_logro_seg").val(d.sw_logro_seg);
	$("#gestion_obs").val(d.gestion_nota);
	$("#gestion_nota").val(d.nota);
	$("#gestion_consultorio").val(d.consultorio);
	$("#gestion_direccion").val(d.direccion);
	$("#ModalGestion").modal("show");
    $("#lat").val(d.latitud);
	$("#lng").val(d.longitud);
	var direccion=d.latitud+','+d.longitud;
	
	url='https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19"';
	
	var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
	$("#map_canvas2").html(mapa); 					
	
	
}

/*GESTION*/
function InsertarGestion(){
	
	
	var sw_logro_imp	=$("#sw_logro_imp").val();
	var sw_logro_neg	=$("#sw_logro_neg").val();
	var sw_logro_seg	=$("#sw_logro_seg").val();
	var logro_objetivo	=$("#logro_objetivo").val();
	var logro_objetivo2	=$("#logro_objetivo2").val();
	var logro_objetivo3	=$("#logro_objetivo3").val();
	var gestion_nota	=$("#gestion_obs").val();	
	var id_prog			=$("#id").val();
	var estado='P';
	
	if(sw_logro_imp!="" 	|| 
	  sw_logro_neg!=""  	||
	  sw_logro_seg !="" 	||
	  logro_objetivo!="" 	||
	  logro_objetivo2!="" 	||
	  logro_objetivo3!="" 	||
	  gestion_nota!=""	
	  ){
		estado='G';
	}
	
	   $.ajax({
			 url      : "../models/ProgVisitaMed.php",
			 global   : false,
			 type     : "POST",
			 data     : ({ op				:'I_GEST',
						  id_prog			:id_prog,
						  sw_logro_imp		:sw_logro_imp,
						  sw_logro_neg		:sw_logro_neg,
						  sw_logro_seg		:sw_logro_seg,
						  logro_objetivo	:logro_objetivo,
						  logro_objetivo2	:logro_objetivo2,
						  logro_objetivo3	:logro_objetivo3,
						  gestion_nota		:gestion_nota,
	   					  estado			:estado
			 }),
		 	 beforeSend:function(){
				 $(".gestion_form").attr("disabled",true);
			 },
			 dataType : "json",
			 async    : true,
			 success  : function(data){	
				 
				 
				 if(data.length>0){
					 
					 d=data[0];
					 
					 if(!d.error){
						 Swal.fire("Ok",d.mensaje,"success");
						 LimpiarFormGestion();
						 $("#ModalGestion").modal("hide");
						 ListarProg();
					 }else{
						 Swal.fire("Error",d.mensaje,"error");
					 }
					 
				 }else{
					  Swal.fire("Error","Error al general la petición","error");
				 }
				 
				 $(".gestion_form").attr("disabled",false);
			 }
	   }).fail(function(data){
		   console.error(data);
		   $(".gestion_form").attr("disabled",false);
	   });
	
}

$(function(){
  ServiceStatus();
  HoraActual();
  ListarProg();
	
	$("#guardar").click(function(){
		
		v=validarForm();
		
		if(v){
			CrearProg();
		}
	});
	
	$("#GuardarGestion").click(function(){
		
		if($("#id").val()>0){
			InsertarGestion();
		}
	
	});

	
   $('#fecha_prog').datepicker({
	 minDate: '-0d',
    });		
	$('#fecha_prog').datepicker("setDate", new Date() );
	
	
		/*busqueda de terceros*/
		$('#medico').autocomplete({
			
			 source : function(request,response) {
				    
					ajax=$.ajax({
							type	: "POST",
							encoding: "UTF-8",
							url		: "../models/PW-LAF.php",
							dataType: "json",
							data	: {
									    op:'S_MEDICO',opc:3,dato : $.trim(request.term),
								},
							success: function(data){console.log(data);
									response(data);
									ajax=null;
							}
				  	}).fail(function(data){
				    	console.error(data);
				  	});
				},
			minLength: 2,
			search  : function(){$(this).addClass('loading_cliente');},
			open    : function(){$(this).removeClass('loading_cliente');},
			select : function(event, ui){
					
				CargarVisitas(ui.item.id_medico);
				$("#id_medico").val(ui.item.id_medico);
				$("#medico_identificacion").val(ui.item.nit);
				$("#medico_nombre").val(ui.item.nombres);
				$("#medico_especialidad").val(ui.item.especializacion);
				$("#medico_consultorio").val(ui.item.consultorio);
				$("#medico_direccion").val(ui.item.direccion);
				
				if(ui.item.latitud!='0' && ui.item.longitud!='0'){
					 var direccion=ui.item.latitud+','+ui.item.longitud;
					 var mapa = '<iframe width="100%" height="300" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+
							   '&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';
					$("#map_canvas").html(mapa); 					
				}

			}
		});	
	
	$('#medico').keyup(function(){
		
		dato=$.trim($(this).val());
		
		if(dato.length==0){
			HoraActual();
			LimpiarFormGestion();
			Limpiar();
  			  
		}
		
	});
	
	
});