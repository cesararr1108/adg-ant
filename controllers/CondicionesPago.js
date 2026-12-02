

function nuevo(){
	
	$("#condicion").val("");
	$("#dias").val("0");
	$("#dto").val("0");
	$("#dias_gracia").val("0"); 	
	$("#id").val(0);
	$("#busqueda").val("");
}


async function InsertarRegistroCondicion(){
	

	const condicion		=$.trim($("#condicion").val());
	const dias			=$("#dias").val();
	const dto			=$("#dto").val();
	const dias_gracia	=$("#dias_gracia").val(); 
	
	return await new Promise((resolve,reject)=>{
	
		
		$.ajax({
				url		: "../models/CondicionesPago.php",
				global	: false,
				type	: "POST",
				data : ({ 
					op  : "InsertarRegistroCondicion",
				    condicion	:condicion,
					dias		:dias,
					dto			:dto,
					dias_gracia	:dias_gracia
				}),
				dataType: 	"json",
				async	:	true,
				success: function(data){
					resolve(data);console.log(data);
				}
				}).fail(function(data){
					reject(data); console.error(data);
				});		
		
	});
	
	
}


async function listarCondiciones(condicion){
	
	
	return await new Promise((resolve,reject)=>{
	
	
		$.ajax({
				url		: "../models/CondicionesPago.php",
				global	: false,
				type	: "POST",
				data : ({ 
					op  : "listarCondiciones",
				    condicion	:condicion
				}),
				dataType: 	"json",
				async	:	true,
				success: function(data){
					resolve(data);
				}
				}).fail(function(data){
					reject(data);console.error(data);
				});		
		
	});	
	
}

function validarForm(){

	
	const condicion		=$.trim($("#condicion").val());
	const dias			=parseInt($.trim($("#dias").val()));
	const dto			=$("#dto").val();
	const dias_gracia	=parseInt($("#dias_gracia").val()); 
	let sw=true;
	
	
	if(condicion.length!=4){
		
		Swal.fire("Error","La condicion de pago debe contener estrictamente 4 caracteres!","error");
		sw=false;
		
	}
	
	if(dias==''){

		Swal.fire("Error","Los dias de pago no deben ser vacios","error");
		sw=false;		
		
    }
	if(dto==''){

		Swal.fire("Error","El descuento no deben ser vacio","error");
		sw=false;		
		
    }
	
	if(dias_gracia==''){

		Swal.fire("Error","Los dias de gracias no deben ser vacios","error");
		sw=false;		
		
    }
	
	
	return sw;
}



function CargarCondicion(ob){
	
	let fila=$(ob);

	
	const condicion		=$.trim(fila.find("td").eq(0).html());
	const dias			=$.trim(fila.find("td").eq(1).html());
	const descuento		=$.trim(fila.find("td").eq(2).html());
	const dias_gracia	=$.trim(fila.find("td").eq(3).html());
	
	$("#condicion").val(condicion);
	$("#dias").val(dias);
	$("#dto").val(descuento);
	$("#dias_gracia").val(dias_gracia);
	$('.nav-tabs a[href="#principal"]').tab('show');
	
}




$(function(){
	
	nuevo();
	
	$("#guardar").click(function(){
		
		let  guardar=validarForm();

		
		if(guardar){
			
		    $("input,button").attr("disabled",true);
			
			InsertarRegistroCondicion()
			.then(resp=>{
				
				 if(!resp[0].error){
				    Swal.fire("Ok",resp[0].mensaje,"success");
			     }else{
					  Swal.fire("Error",resp[0].mensaje,"error");
				 }
				
				 $("input,button").attr("disabled",false);
				
			}).catch(err=>{
					  Swal.fire("Ok",err.responseText,"error");
					 $("input,button").attr("disabled",false);
			});
			
		}else{
			
		}
		
	});
	
	
	$("#nuevo").click(function(){
		nuevo();
		$("#condicion").focus();
	});

	
	$("#busqueda_total").click(function(){
		
		listarCondiciones('')
			.then(resp=>{

					tb='<table class="table">'+
						'<thead>'+
							'<tr>'+
								'<th>Condicion</th>'+
								'<th>Dias</th>'+
								'<th>Descuento</th>'+
								'<th>Dias gracia</th>'+
							'</tr>'+
						'</thead>'+
					'<tbody>';

					resp.forEach( d=>{

						tb+='<tr onclick="CargarCondicion(this)">'+
								 '<td>'+d.condicion+'</td>'+
								 '<td>'+d.dias+'</td>'+
								 '<td>'+d.dto+'</td>'+
								 '<td>'+d.dias_gracia+'</td>'+
							'</tr>';

					});

					tb+='</tbody>';
					tb+='</table>';

					$("#result").html(tb);

			});
	});
	
	
	$("#condicion").keyup(function(){
		
		valor=$.trim($(this).val());
		
		
		if(valor.length>0){
		   
			listarCondiciones(valor)
			.then(resp=>{
				dato=resp[0];
				
				$("#condicion").val(dato.condicion);
				$("#dias").val(dato.dias);
				$("#dto").val(dato.dto);
				$("#dias_gracia").val(dato.dias_gracia);
				$("#dias").focus();
			}).fail(err=>{
				console.error(err);
			});
			
		}else{
			
				$("#dias").val("0");
				$("#dto").val("0");
				$("#dias_gracia").val("0"); 	
				$("#id").val(0);
				$("#busqueda").val("");
		}
		
	});
	 
	$("#busqueda").keyup(function(){
		
		let dato=$.trim($(this).val());
		
		listarCondiciones(dato)
		.then(resp=>{
			console.log(resp);
	
			tb='<table class="table">'+
				'<thead>'+
					'<tr>'+
						'<th>Condicion</th>'+
						'<th>Dias</th>'+
						'<th>Descuento</th>'+
						'<th>Dias gracia</th>'+
					'</tr>'+
				'</thead>'+
			'<tbody>';
			
			resp.forEach( d=>{
				
				tb+='<tr onclick="CargarCondicion(this)">'+
						 '<td>'+d.condicion+'</td>'+
						 '<td>'+d.dias+'</td>'+
						 '<td>'+d.dto+'</td>'+
						 '<td>'+d.dias_gracia+'</td>'+
				 	'</tr>';
				
			});
			
			tb+='</tbody>';
			tb+='</table>';
			
			$("#result").html(tb);
			
		})
		.catch(err=>{
			$("#result").html('<div class="alert alert-danger"> '+err.responseText+'</div>');
			console.log(err);
		});
		
	});
	
	
});