
function limpiar(){
	
	$("#titulo").val("");
	$("#id").val(0);
	buscar('');
}

function insert(){
	
	var titulo=$.trim($("#titulo").val());
	
	 $.ajax({     
		  url      : "../models/MotivosCancelacionPed.php",
		  type     : "POST",
		  data     : ({op:"I",titulo:titulo,estado:'A'}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ 
				if(data.length>0){
					
					d=data[0];
					
					if(!d.error){
						swal('Ok','Se guardo correctamente el registro','success');
						limpiar(); 
						buscar('');
					}else{
						swal('Error','Error al realziar la petición','error');
					}
				 }	
			}
		 }).fail(function(data){
			 console.error(data);
		 });
}

function cambiarEstado(){
	
}


function update(){

	var titulo=$.trim($("#titulo").val());
	var estado=$.trim($("#estado").val());
	
	 $.ajax({     
		  url      : "../models/MotivosCancelacionPed.php",
		  type     : "POST",
		  data     : ({op:"U",titulo:titulo,estado:estado}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ 
				if(data.length>0){
					
					var d=data[0];
					
					if(!d.error){
						swal('Ok','Se actualizo correctamente el registro','success');
						limpiar();   
					}else{
						swal('Error','Error al realziar la petición','error');
					}
				 }	
			}
		 }).fail(function(data){
			 console.error(data);
		 });
	
}

function Cargar(ob){
	
	fila=$(ob);
	
	id		=$.trim(fila.find("td").eq(0).html());
	titulo	=$.trim(fila.find("td").eq(1).html());
	
	$("#id").val(id);
	$("#titulo").val(titulo);
	//*******************************************
	
		
	//******************************************
	
}


function eliminar(id){
	
	
 if(confirm("")){
	 
	 $.ajax({     				
		  url      : "../models/MotivosCancelacionPed.php",
		  type     : "POST",
		  data     : ({op:"D",id:id}),
		  dataType : "json",
		  async    : true,
		  success  : function(data)
			{ console.log(data);
				d=data[0];
				if(!d.error){
				  buscar('');
				}
			}
		 }).fail(function(data){
			 console.error(data);
		 });		
		
		
	}
	
}


function editar(ob){
	
	
	fila=$(ob).parent().parent();
	
	id    =fila.find("td").eq(0).html();
	titulo=fila.find("td").eq(1).html();
	
	$("#id").val(id);
	$("#titulo").val(titulo);
	$("#guardar").text("Actualizar");
	$("#guardar").removeClass("btn-success");
	$("#guardar").addClass("btn-warning");
	
}


function buscar(dato){
	
	 $.ajax({     				
		  url      : "../models/MotivosCancelacionPed.php",
		  type     : "POST",
		  data     : ({op:"S",dato:dato}),
		  dataType : "json",
		  async    : true,
		  success  : function(data)
			{ 
				console.log(data);
				if(data.length>0){
				   
					tb='<table class="table table-bordered" style="width:70%" align="center">'+
							'<thead>'+
								'<tr>'+
									'<th>Id</th>'+
									'<th>Titulo</th>'+
									'<th></th>'+
									'<th></th>'+
								'</tr>'+
							'</thead>'+
						'<tbody>';	
					
					data.forEach((fila)=>{
							
						tb+='<tr onclick="Cargar(this)">'+
								'<td>'+fila.id+'</td>'+
								'<td>'+fila.titulo+'</td>'+
								'<td><button class="btn btn-sm btn-default" onclick="editar(this)"><i style="color:orange" class="glyphicon glyphicon-pencil"></i></button></td>'+
								'<td><button class="btn btn-sm btn-default" onclick="eliminar('+fila.id+')"><i style="color:red" class="glyphicon glyphicon-trash"></i></button></td>'+
							'</tr>';
					});
					
					tb+='</tbody>'+
						'</table>';
					
					$("#result").html(tb);
					
				 }else{
					 
					 $("#result").html("");
					 
				 }
			}
		 }).fail(function(data){
			 console.error(data);
		 });
}


$(function(){
	
	
	buscar('');
	
	$("#guardar").click(function(){
		
		if($.trim($("#titulo").val()!='')){
			
			if($("#id").val()>0){
			    update();
			 }else{
				 insert();
			 }
		   
		   $("#guardar").removeClass("btn-warning");
		   $("#guardar").addClass("btn-success");
		}else{
			Swal.fire('Alerta','Debe digitar el titulo','error');
		}
		
		
	});
	
	
	$("#buscar").click(function(){
		buscar('');
	});
	
	$("#filtro").keyup(function(){
		
		dato=$.trim($(this).val());
		
		if(dato.length>0){
			
			buscar(dato);
			
		/*
			$(".datos_concepto tr:gt(0)").each(function(){

				tr=$(this);

				titulo=tr.find("td").eq(1).html();

				if(titulo.indexOf(dato)!=-1){

					tr.show();

				 }else{
					 tr.hide();
				 }

			});			
			*/
		 }else{
			 $(".datos_concepto tr:gt(0)").show();
			 $("#id").val(0);
			 $("#guardar").text('GUARDAR');
			 $("#guardar").removeClass("btn-warning");
			 $("#guardar").addClass("btn-success");
		 }
		
	});
	
	$("#insertar").click(function(){
		
		var dato=$.trim($("#titulo").val());
		var id	=$("#id").val();
		
		if(id==0){
			
			if(dato.length>0){
			   insert();
			 }
			
		 }else{
			 if(dato.length>0){
			   update();
			 }
			 
		 }

		
	});
	
});