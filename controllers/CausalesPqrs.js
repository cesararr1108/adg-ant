var oficinas=OficinasVentas('');

async function getProccess(){
	
	return new Promise((resolve,reject)=>{
		
		$.ajax({
			url: "../models/Pqrs.php",
			global: false,
			type: "POST",
			data : ({
					 op      : "C_PROCESOS", 
					 org     : $("#Organizacion").val(),
					 oficina : $("#oficinas").val()
					}),
			dataType: "json",
			async:true,
			success: function(data){
				resolve(data);
			}
		}).fail(function(data){
			reject(data);
		});
		
	})
	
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

async function getCausalesId(id){
	
	return new Promise((resolve,reject)=>{
		
		$.ajax({
			url: "../models/CausalesPqrs.php",
			global: false,
			type: "POST",
			data : ({ op      : "get_causales_id",id:id}),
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


async function SaveCausal(data){

	return new Promise((resolve,reject)=>{
		
		$.ajax({
			url: "../models/CausalesPqrs.php",
			global: false,
			type: "POST",
			data : (data),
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

async function UpdateCausal(data){
	

	return new Promise((resolve,reject)=>{
		
		$.ajax({
			url: "../models/CausalesPqrs.php",
			global: false,
			type: "POST",
			data : (data),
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




function RenderProccess(data){
	
	if(data.length==0) return '<option value="">Sin resultados</option>';
	
	p='<option value="A">Todas</option>';
	
	data.forEach(item=>{
		
		p+=`<option value=${item.cod}>${item.cod}-${item.proceso}</option>`
		
	});
	
	return p;
}

async function deleteCausal(id){
	
	return new Promise((resolve,reject)=>{
		$.ajax({
			url: "../models/CausalesPqrs.php",
			global: false,
			type: "POST",
			data : ({ op      : "delete_causal" ,id:id}),
			dataType: "json",
			async:true,
			success: function(data){
				resolve(data);
			}
		}).fail(function(data){
			reject(data);
		});		
		
	
	})
	
}


//confirmar eliminar causal

async function confirmDelete(id,ob){

	if(id>0){
		
		const fila=$(ob).parent().parent();
		
		Swal.fire({
		  title: 'Estas seguro que deseas eliminar el registro?',
		  text: $(fila).find("td").eq(1).html(),
		  icon: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Si!'
		}).then((result) => {
			
		  if (result.value) {
			  
				deleteCausal(id)
				.then(resp=>{

					if(resp.ok){
						Swal.fire("Ok","Registro eliminado correctamente","success") ;
						$(fila).remove();
						renderListCausales();
					}else{
						Swal.fire("Error","Se produjo un error al intentar eliminar el registro","error");
					}
				})
				.error(e=>console.error(e));			
		  }
		})

		
	}else{
		Swal.fire("Error","No se detecto el id de la causal","error");
	}
	
} 

//
function renderData(id){
	
	getCausalesId(id)
	.then(resp=>{
		
		clearFrom();
		
		resp.forEach(item=>{
			$("#procesos").val(item.proceso);
			$("#causal").val(item.causal);
			$("#id").val(item.id);
		})
	})
	
}

function clearFrom(){
	
	$("#id").val("0");
	$("#causal").val("");
	$("#procesos").val("A");
	
}

function renderListCausales(){
	
	/*listado de causales*/
	getCausales()
	.then(causales=>{
		console.log(causales);
		let table= `<table class="table table-sm  table-hover table-bordered">
						<thead class="encabezado_data" style="background-color:#ffffff;z-index:999">
							<tr>
								<th>ID</th>
								<th>CAUSAL</th>
								<th>PROCESO</th>
								<th></th>
								<th></th>
							</tr>
						</thead>
					<tbody>` ;
		
		proceso_id =0;
		
		causales.forEach(causal=>{
			
			if(proceso_id!=causal.proceso){
				
			  proceso_id=causal.proceso;
			  table+=`<tr>
						<td colspan="5"><div class="bg-primary text-white p-2">${causal.des_proceso}</div></td>
					  </tr>`;
				
			}
			table+=`<tr>
						<td>${causal.id}</td>
						<td>${causal.causal}</td>
						<td>${causal.des_proceso}</td>
						<td width="5%" align="center"><button class="btn btn-light btn-sm" onclick="confirmDelete(${causal.id},this)"><i class="fa fa-trash m-1 text-danger"></i></button></td>
						<td width="5%" align="center"><button class="btn btn-light btn-sm" onclick="renderData(${causal.id},this)"><i class="fa fa-pencil m-1 text-warning"></i></button></td>
					</tr>`
		});
		
		table+=`</tbody>
				</table>`;
		
		$("#resultados").html(table);
		
	})
	.catch(e=> console.error(e))	
	
}

$(function(){
	$("#oficinas").html(oficinas);
	
	getProccess()
	.then(resp=>{
		
		const options=RenderProccess(resp);
		$("#procesos").html(options);
		
	})
	.catch(err=> console.error(err));
		   
	renderListCausales();

	
	$("#guardar").click(function(){
		
		let id=$("#id").val();
		
		const data={
			'id'	:$("#id").val(),
			'causal':$("#causal").val(),
			'proceso':$("#procesos").val()
		}
		
		if(id>0){
		   
			data['op']='update_causal';
			UpdateCausal(data)
			.then(resp=>{
				
				if(resp.ok){
				   clearFrom();
					Swal.fire("Ok","Se actualizo correctamente el registro","success");
					renderListCausales();
				}else{
					Swal.fire("Error","Error al actualizar el registro","error");
				}
				
			})
			.catch(e=>console.error(e));
			
		}else{
			data['op']='insert_causal';
			
			SaveCausal(data)
			.then(resp=>{
				
				if(resp.ok){
				   clearFrom();
					Swal.fire("Ok","Se guardo correctamente el registro","success");
					renderListCausales();
				}else{
					Swal.fire("Error","Error al guardar el registro","error");
				}			
				
			})
			.catch(e=>{
				console.error(e);
			})
		}
		
	});
	
})