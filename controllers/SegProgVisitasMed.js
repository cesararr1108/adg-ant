
var items_prog=new Array();

function CargarVisitadores(){
	
		
	
	
		 $.ajax({
			type		: 	"POST",
			encoding	:	"UTF-8",
			url			: 	"../models/SegProgVisitasMed.php",
			async		:	true,
			dataType	: 	"json",
			beforeSend	: 	function(){
				
			},
			data: { op:'C_V' ,rol:$("#Rol").val(),oficina:$("#oficinas").val() },
			success: function(data){
				
				var p='<option value="0">Todos</option>';
				
				if(data.length>0){
					
					for(var i=0;i<data.length;i++){
						
						var d=data[i];
						p+='<option value="'+d.id+'">'+d.nombres+'  '+d.apellidos+'</option>';
						
					}

				}
				
				p+='</option>';
				
				$("#funcionario").html(p);
				
			}
		 }).fail(function(data){
			 console.error(data);
		 });
	
}

function CargarRol(){

	$.ajax({
			type		: 	"POST",
			encoding	:	"UTF-8",
			url			: 	"../models/SegProgVisitasMed.php",
			async		:	true,
			dataType	: 	"json",
			beforeSend	: 	function(){
				
			},
			data: { op:'roles' },
			success: function(data){
				
				if(data.length>0){
					
					var p='';
					
					for(var i=0;i<data.length;i++){
						var d=data[i];
						p+='<option value="'+d.id+'">'+d.titulo+'</option>';
					}
					
					$("#roles").html(p);
				}
			}
		 }).fail(function(data){
			 console.error(data);
		 });
}


function AbrirGestion(ob){
	
	tr_next=$(ob).parent().parent().next();
	i=$(ob).find("i");
	if(tr_next.is(":visible")){
		tr_next.hide();
		i.addClass("fa-plus");
		i.removeClass("fa-minus");
	}else{
		tr_next.show();
		i.addClass("fa-minus");
		i.removeClass("fa-plus");
	}
}

function Vlrtemp(valor){
	
	$("#tmp").val(valor);
	
}


function ActRevision(ob){
	
  var tr	=$(ob).parent().parent().parent().parent().parent().parent();
  var texto	=$(ob).val();
  var cl	=$(ob).attr("class");
  var sw	=0;
  var vlr_ant=$("#tmp").val();
	
  if(cl.indexOf("cl_impacto")!=-1){sw=1; }
  if(cl.indexOf("cl_neg")!=-1){sw=2; }
  if(cl.indexOf("cl_seg")!=-1){sw=3; }
	
  var id=tr.find("td").eq(0).html();
	

	
 	   $.ajax({
			 url      : "../models/ProgVisitaMed.php",
			 global   : false,
			 type     : "POST",
			 data     : ({ op:'U_REV',id:id,texto:texto ,sw:sw
			 }),
		 	 beforeSend:function(){
				 $(ob).attr("disabled",true);
			 },
			 dataType : "json",
			 async    : true,
			 success  : function(data){	
				  console.log(data);
				 if(data.length>0){
					 
					 d=data[0];
					 
					 if(d.error){
						 
						 Swal.fire("error","Error al actualizar los datos!","error");
						 $(ob).val(vlr_ant); 
						 
					 }
				 }else{
					 	 Swal.fire("error","Error al actualizar los datos!","error");
						 $(ob).val(vlr_ant); 
				 }
				  $(ob).attr("disabled",false);
			 }
	   }).fail(function(data){
		    console.error(data);
		    $(ob).attr("disabled",false);
		   Swal.fire("error","Error al actualizar los datos!","error");
		    $(ob).val(vlr_ant);
	   });
	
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

function CargarVisitas(){
	
	var fecha_ini=$("#fecha_ini").val();
	var fecha_final=$("#fecha_final").val();
			
	   $.ajax({
			 url      : "../models/ProgVisitaMed.php",
			 global   : false,
			 type     : "POST",
			 data     : ({ op:'S_PROG','estado':'G',fecha_ini:fecha_ini, fecha_final:fecha_final,id:$("#funcionario").val(),mod:0
			 }),
		 	 beforeSend:function(){
				  $("#result").html('<div class="alert alert-success">Cargando...</div>');
			 },
			 dataType : "json",
			 async    : true,
			 success  : function(data){	
				
				 items_prog=data;
				 
				 if(data.length>0){
					 
					 tb='<table class="table table-sm" width="100%">'+
						   '<thead>'+
						 	 '<tr>'+
						 	   '<th>#</th>'+
						       '<th>Médico</th>'+
						 	   '<th>Consultorio</th>'+
						 	   '<th>Fecha prog</th>'+
						 	   '<th>Fecha vis</th>'+
						       '<th>Estado</th>'+
						       '<th>Motivo</th>'+
						 	   '<th>Obj imp</th>'+
						 	   '<th>Obj neg</th>'+
						 	   '<th>Obj seg</th>'+
						 	   '<th>Ubi</th>'+
						 	   '<th></th>'+
							   '<th>Visitador</th>'+
						   '</thead>'+
						 '<tbody>';
					 
					 for(var i=0;i<data.length;i++){
						
						var  d=data[i];
						 
						 motivo='danger';
						 
						 switch($.trim(d.motivo_visita)){
							 
							 case "I":
								 motivo='Impacto';
							 break;
							 case "N":
								 motivo='Negociacion';
							 break;
							 case "S":
								 motivo='Seguimiento';
							 break;
						 }//
						 
						 if(d.sw_logro_imp=='S'){ sw_logro_imp='success'}else{sw_logro_imp='danger';}
						 if(d.sw_logro_neg=='S'){ sw_logro_neg='success'}else{sw_logro_neg='danger';}
						 if(d.sw_logro_seg=='S'){ sw_logro_seg='success'}else{sw_logro_seg='danger';}
						 
						 if((d.longitud!='' && d.longitud!='0') && (d.latitud!='' && d.latitud!='0')){
							 
							 ubi='success';
						 }else{
							 ubi='danger';
						 }
						 
						 
						 if(d.estado=='P'){
							 cl_estado='alert-danger'
						 }else if(d.estado=='G'){
							 cl_estado='alert-info';
						 }else{
							  cl_estado='alert-success';
						 }
						 
						 tb+='<tr ondblclick="Gestionar('+i+')">'+
							 	'<td>'+(i+1)+'</td>'+
							 	'<td>'+d.nombres+'</td>'+
							 	'<td>'+d.consultorio+'</td>'+
							 	'<td>'+d.fecha_hora+'</td>'+
							 	'<td>'+d.fecha_gestion+'</td>'+
							 	'<td><div style="width:30px;padding:4px;margin:0 auto" class="img-circle text-center '+cl_estado+'"><b>'+d.estado+'</b></div></td>'+
							 	'<td>'+motivo+'</td>'+
							 	'<td class="text-center"><i class="fa fa-circle text-'+sw_logro_imp+'"></i></td>'+
							 	'<td class="text-center"><i class="fa fa-circle text-'+sw_logro_neg+'"></i></td>'+
							 	'<td class="text-center"><i class="fa fa-circle text-'+sw_logro_seg+'"></i></td>'+
							 	'<td><i class="fa fa-circle text-center text-'+ubi+'"></i></td>'+
							 	'<td><button class="btn btn-sm btn-default" onclick="AbrirGestion(this)"><i class="fa fa-plus" ></i></button></td>'+
							 	'<td>'+d.visitador+'</td>'+
							 '</tr>'+
							 '<tr class="" style="display:none">'+
							  '<td style="display:none">'+d.id+'</td>'+
							  '<td colspan="12">'+
							 	'<table width="100%">'+
							 		'<tr>'+
										'<td width="10%"><b>IMPACTO</b></td>'+
										'<td width="20%">'+d.objetivo_impacto+'</td>'+
										'<td width="30%">'+d.logro_impacto+'</td>'+
										'<td width="40%"><textarea class="form-control alert-warning cl_impacto"  onblur="ActRevision(this)" onfocus="Vlrtemp(this.value)">'+d.obs_impacto_jefe+'</textarea></td>'+
							 		'</tr>'+
							 		'<tr>'+
							 			'<td width="10%"><b>NEGOCIACION</b></td>'+
										'<td width="20%">'+d.objetivo_negociacion+'</td>'+
										'<td width="30%">'+d.logro_negociacion+'</td>'+ 
										'<td width="40%"><textarea class="form-control alert-warning cl_neg"  onblur="ActRevision(this)" onfocus="Vlrtemp(this.value)">'+d.obs_negociacion_jefe+'</textarea></td>'+
							 		'</tr>'+
							 		'<tr>'+
							 			'<td width="10%"><b>SEGUIMIENTO</b></td>'+
										'<td width="20%">'+d.objetivo_seguimiento+'</td>'+
										'<td width="30%">'+d.logro_seguimiento+'</td>'+
										'<td width="40%"><textarea class="form-control alert-warning cl_seg"  onblur="ActRevision(this)" onfocus="Vlrtemp(this.value)" >'+d.obs_seguimiento_jefe+'</textarea></td>'+
							 		'</tr>'+
							 	'</table>'+
							   '</td>'+
							 '</tr>';
						 
					 }
					 tb+='<tr>'+
						 	'<td>'+(i)+'</td>'+
						    '<td colspan="11"></td>'+
						 '</tr>';
					 tb+='</tbody>';
					 tb+='</table>';
					 
					 $("#result").html(tb);
				 }else{
					 $("#result").html('<div class="alert alert-danger">Sin resultados</div>');
				 }
			 }
	   }).fail(function(data){
		   console.error(data);
		    $("#result").html('<div class="alert alert-danger">'+data.responseText+'</div>');
	   });
}

$(function(){
   CargarRol();
	CargarVisitadores();
   $("#oficinas").html(OficinasVentas('N'));
   $('#fecha_ini,#fecha_final').datepicker();		
   $('#fecha_ini,#fecha_final').datepicker("setDate", new Date() );
	
	
	$("#consultar").click(function(){
		CargarVisitas();
	});
   
});