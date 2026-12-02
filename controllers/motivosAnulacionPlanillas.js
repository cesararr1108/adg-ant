link ='../models/motivosAnulacionPlanillas.php';

const mostrarForm =(id,motivo,estado)=>{
	$("#id").val(id);
	$("#motivo").val(motivo).focus();
	$("#estado").val(estado);
}

const listarMotivos =async ()=>{
	data={
		op:'S',
		link
	}
	
	try{
		const resp = await enviarPeticion(data);

		$("#resultados").html(`
			 <div class="alert alert-warning d-flex align-items-center" role="alert">
			  <i class="fa-solid fa-circle-notch fa-spin"></i>
			  <div>
			   Cargando !
			  </div>
			</div>`); 	


		if(resp.length==0){
		  $("#resultados").html(`
			 <div class="alert alert-danger d-flex align-items-center" role="alert">
			   <i class="fa-solid fa-triangle-exclamation"></i>
			  <div>
			   Sin resultados!
			  </div>
			</div>`); 
			return ;
		}

		tabla =`<table class="table table-sm table-striped table-hover table-bordered">
				<thead class="table-primary">
					<tr>
						<th>#</th>
						<th>MOTIVO</th>
						<th>FECHA CREACION</th>
						<th></th>
						<th></th>
					</tr>
				</thead>
			<tbody>`

		resp.forEach((item,idx)=>{
			tabla+=`<tr>
						<td>${(idx+1)}</td>
						<td>${item.motivo}</td>
						<td>${item.fecha_creacion}</td>
						<td><button class="btn btn-sm btn-danger" onclick="eliminar(${item.id})"><i class="fa-regular fa-trash-can"></i></button></td>
						<td><button class="btn btn-sm btn-warning" onclick="mostrarForm(${item.id},'${item.motivo}',${item.estado})"><i class="fa-regular fa-pen-to-square"></i></button></td>
					</tr>`

		});

		tabla+=`</table>`;

		$("#resultados").html(tabla);		
	}catch(e){
	   $("#resultados").html(`
		 <div class="alert alert-danger d-flex align-items-center" role="alert">
		  <i class="fa-solid fa-circle-notch fa-spin"></i>
		  <div>
		   Error al procesar los datos !
		  </div>
		</div>`); 	
		console.error(e);
	}
	

}

const limpiar =()=>{
	$("#motivo").val("").focus();
	$("#id").val(0);
	$("#estado").val(1)
}

htmlGuardar ='<i class="fa fa-save "></i> Guardar'

const guardar =async ()=>{
	
	try{
		data={
			op:'I',
			link,
			motivo :$("#motivo").val(),
			estado :$("#estado").val()
		}
		$("#guardar").html(`<i class="fa-solid fa-circle-notch fa-spin m-1"></i>Guardando`).attr("disabled",true);
		const resp = await enviarPeticion(data);	
		$("#guardar").html(htmlGuardar).attr("disabled",false);;
		if(resp.ok){

		  Swal.fire("Ok",resp.mensaje,"success");
			listarMotivos();
			limpiar();
		}else{
			Swal.fire("Ups",resp.mensaje,"error"); 
		}	
		
	}catch(e){
		console.error(e)
		Swal.fire("Error","Error interno","error");
	   $("#guardar").html(htmlGuardar).attr("disabled",false);;	
	};
}

const editar =async (id)=>{
	data={
		op:'U',
		link,
		motivo :$("#motivo").val(),
		id ,
		estado :$("#estado").val()
	}
	
	const resp = await enviarPeticion(data);
	if(resp.ok){
	  Swal.fire("Ok",resp.mensaje,"success");
		listarMotivos()
		limpiar();
	}else{
		Swal.fire("Ups",resp.mensaje,"error"); 
	}
}

const eliminar =async(id)=>{
	
	try{
		Swal.fire({
		  title: "Desea eliminar el registro?",
		  showDenyButton: true,
		  showCancelButton: true,
		  confirmButtonText: "Si",
		  denyButtonText: `No`
		}).then(async (result) => { console.log(result)
		  /* Read more about isConfirmed, isDenied below */
		  if (result.value) {

			data={
				op:'D',
				link,
				id,
				motivo:$("#motivo").val()
			}

			const resp = await enviarPeticion(data);
			  console.log(resp);
			if(resp.ok){
			  Swal.fire("Ok",resp.mensaje,"success");
				listarMotivos()
				limpiar();
			}else{
				Swal.fire("Ups",resp.mensaje,"error"); 
			}  

		  } else if (result.isDenied) {
			Swal.fire("Changes are not saved", "", "info");
		  }
		});			
	}catch(e){
		console.error(e)
	}


}

//<i class="fa fa-save m-2"></i> Guardar

$(function(){
	listarMotivos();
	
	$("#nuevo").click(function(){
		limpiar();
	})
	
	$("#guardar").click(function(){
		motivo=$("#motivo").val()
		id=$("#id").val();
		if(motivo.length>0){
		 
			 if(id>0){
				 editar(id);
			 }else{
				 guardar();
			 }
			
		}else{
			Swal.fire("Ups","Debe digitar el motivo","error")
		}
		
	});
});