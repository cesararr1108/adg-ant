link ='../models/TiposReuniones.php';

const mostrarForm =(id,tipo,estado,obligatoria,dias_gracia,n_min,color)=>{
	console.log(estado)
	$("#id").val(id);
	$("#tipo").val(tipo).focus();
	$("#obligatoria").val(obligatoria);
	$("#dias_gracia").val(dias_gracia);
	$("#n_min").val(n_min);
	$("#estado").val(estado);
	$("#color").val(color);
}

const listarTipos =async ()=>{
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
						<th>TIPO</th>
						<th>OBLIGATORIA</th>
						<th>DIAS GRACIA</th>
						<th>N° MIN</th>
						
						<th>FECHA CREACION</th>
						<th>COLOR</th>
						<th></th>
						<th></th>
					</tr>
				</thead>
			<tbody>`

		resp.forEach((item,idx)=>{
			tabla+=`<tr>
						<td>${(idx+1)}</td>
						<td>${item.tipo}</td>
						<td>${item.obligatoria}</td>
						<td>${item.dias_gracia}</td>
						<td>${item.n_min}</td>
						<td>${item.fecha_creacion}</td>
						<td><i class="fa-solid fa-circle" style="color:${item.color}"></i></td>
						<td><button class="btn btn-sm btn-danger" onclick="eliminar(${item.id})"><i class="fa-regular fa-trash-can"></i></button></td>
						<td><button class="btn btn-sm btn-warning" onclick="mostrarForm(${item.id},'${item.tipo}',${item.estado},'${item.obligatoria}',${item.dias_gracia},${item.n_min},'${item.color}')"><i class="fa-regular fa-pen-to-square"></i></button></td>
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
	$("#tipo").val("").focus();
	$("#obligatoria").val('N');
	$("#dias_gracia").val("0");
	$("#n_min").val("0");
	$("#id").val(0);
	$("#estado").val(1);
	$("#color").val("");
}

htmlGuardar ='<i class="fa fa-save "></i> Guardar'

const guardar =async ()=>{
	
	try{
		data={
			op:'I',
			link,
			tipo 		:$("#tipo").val(),
			obligatoria :$("#obligatoria").val(),
			dias_gracia : isNaN( parseInt($("#dias_gracia").val())) ? 0 :$("#dias_gracia").val(),
			n_min 		:isNaN( parseInt($("#n_min").val())) ? 0 :$("#n_min").val(),
			estado 		:$("#estado").val(),
			color 		:$("#color").val()
		}
		$("#guardar").html(`<i class="fa-solid fa-circle-notch fa-spin m-1"></i>Guardando`).attr("disabled",true);
		const resp = await enviarPeticion(data);	
		$("#guardar").html(htmlGuardar).attr("disabled",false);;
		if(resp.ok){

		  Swal.fire("Ok",resp.mensaje,"success");
			listarTipos();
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
		id,
		tipo 		:$("#tipo").val(),
		obligatoria :$("#obligatoria").val(),
		dias_gracia :$("#dias_gracia").val(),
		n_min 		:$("#n_min").val(),
		estado 		:$("#estado").val(),
		color 		:$("#color").val()
	}
	
	const resp = await enviarPeticion(data);
	if(resp.ok){
	  Swal.fire("Ok",resp.mensaje,"success");
		listarTipos()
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
				id
			}

			const resp = await enviarPeticion(data);
			  console.log(resp);
			if(resp.ok){
			  Swal.fire("Ok",resp.mensaje,"success");
				listarTipos()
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
	listarTipos();
	
	$("#nuevo").click(function(){
		limpiar();
	})

	
	$("#guardar").click(function(){
		tipo=$("#tipo").val()
		id=$("#id").val();
		if(tipo.length>0){

		 
			 if(id>0){
				 editar(id);
			 }else{
				 guardar();
			 }
			
		}else{
			Swal.fire("Ups","Debe digitar el tipo","error")
		}
		
	});
});