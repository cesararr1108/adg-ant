let DataProveedores =[];
let DataGrupos      =[];
const link ='../models/ProveedoresGrupos.php';

const mensajeError=()=>{
	return `
			<div class="container   m-3">
			<div class="alert alert-danger d-flex align-items-center m-2 " role="alert">
			  <h2><i class="fa-regular fa-face-dizzy"></i></h2>
			  <div>
				<h3 class="text-center"> &nbsp;Ha ocurrido un error</h3>
			  </div>
			</div>
			</div>`
}

const listarGrupos=async (codigo_sap='')=>{

	resp= await enviarPeticion({
		link,
		op:'list_grupos',
		codigo_sap
	});
	renderGrupos(resp);
}

const renderGrupos =(grupos)=>{

	p ='';
	grupos.forEach(grupo=>{
		p+=`<option 
			value="${grupo.grupo_articulo}"
			>${grupo.grupo_articulo} - ${grupo.descripcion2}</option>`
	})
	$("#grupos").html(p);
	$("#grupos").select2();
}


const renderProveedor=(proveedores)=>{
	p ='<option value="">Seleccionar</option>';
	proveedores.forEach(proveedor=>{

		p+=`<option value="${proveedor.codigo_sap}">${proveedor.codigo_sap}-${proveedor.nombres}</option>`
	})

	$("#proveedores").html(p)
	$("#proveedores").select2();	
}

const listarProveedores=async ()=>{
	showLoadingSwalAlert2('<i class="bi bi-truck fa-flip"></i> &nbsp;Cargando proveedores ',false);

	try{
		setTimeout(async function(){
				resp= await enviarPeticion({
					link,
					op:'list_prov'
				});
				renderProveedor(resp);
			
				$(".swal2-title").html('<span><i class="bi bi-columns-gap fa-flip"></i> Cargando grupos de articulos</span>'); 
				
				dissminSwal();		
		},1000)	
	}catch(e){
		dissminSwal();
		$("body").html(mensajeError);
		console.log(e)
	}
}


const asociar=async ()=>{
	showLoadingSwalAlert2('<i class="bi bi-cloud-arrow-up fa-bounce"></i> &nbsp;Guardando datos ',false);
	
	resp= await enviarPeticion({
		link,
		op			:'I',
		codigo_sap	:$("#proveedores").val(),
		grupo		:$("#grupos").val(),
		nombre		:$("#nombre").val()
	});
	
	if(resp.ok){
		Swal.fire("Ok","Se inserto correctamente el registro","success");
		await listarGrupos();
		$("#proveedores").val("");
	}else{
		Swal.fire("Error","Ha ocurrido un error el insertar el registro","error");
	}
}

const listarAsociados =async ()=>{
	
	try{
		resp =await enviarPeticion({
			link ,
			op:'list-asociados'
		});
		console.log(resp)
		if(resp.length>0){

			tabla =`<table class="table">
					<thead>
						<tr>
							<th>Proveedor</th>
							<th>Codigo sap</th>
							<th>Grupos de articulos</th>
							<th>Usuario</th>
						</tr>
					</thead>
				<tbody>`

			resp.forEach(item=>{
				
				grupos = item.grupos.map(gru=>{
					return `<span class="btn btn-sm p-1 badge rounded-pill bg-danger" onclick="deleteGrupo('${item.codigo_sap}','${gru.grupos}')">${gru.grupos}</span><br>`
				})
				
				tabla+=`<tr>
							<td>${item.nombres}</td>
							<td>${item.codigo_sap}</td>
							<td>${grupos}</td>
							<td>${item.usuario}</td>
							<td><button class="btn btn-sm btn-outline btn-outline-danger"><i class="bi bi-trash"></i></button></td>
						</tr>`
			});
			tabla+=`</table>`
			$("#list-asociados").html(tabla);
		}		
	}catch(e){
		console.error(e);
	}

}

const deleteGrupo= (codigo_sap,grupo_articulo)=>{
	
	grupo_articulo= $.trim(grupo_articulo.split(" ")[0]);

	Swal.fire({
	  title: "Estas seguro que desea eliminar el grupo de articulo asociado?",
	  showDenyButton: true,
	  showCancelButton: true,
	  confirmButtonText: "Si",
	  denyButtonText: `No`
	}).then(async (result) => {
	  /* Read more about isConfirmed, isDenied below */
	  if (result.value) {
		resp =await enviarPeticion({
			op:'D_GRUPO',
			link,
			codigo_sap,
			grupo_articulo
		});
		console.log(resp);
		if(resp.ok){
			Swal.fire({
				position: "top-end",
				icon: "success",
				title: "Registro eliminado",
				showConfirmButton: false,
				timer: 1200
			});
			if($("#proveedores").val()!=''){
				listarGrupos('');
				listarAsociados();
			}
		}else{
			Swal.fire("Error","No se puedo eliminar el registro","error");
		}		
		
	  }
	});

}

const validarProveedor =async (codigo_sap)=>{

	try{
	resp=await enviarPeticion({
		link,
		op:'V_PROV',
		codigo_sap
		})
		console.log(resp)
		if(resp.ok){
			$("#nombre").val($.trim(resp.nombre)).attr("disabled",true);
		}else{
			$("#nombre").val('').attr("disabled",false);
		}
	}catch(e){
		console.error(e)
	}

}

$(function(){
	listarProveedores();
	listarAsociados();
	$("#grupos").change(function(){
		if($(this).val()=='Seleccionar'){
		  return false;   
		}
	})
	
	$("#proveedores").change(async function(){
			  validarProveedor($("#proveedores").val());
		await listarGrupos( $("#proveedores").val() );
	})
	
	$("#asociar").click(function(){
		
		if($("#proveedores").val()!=''){
			
		  if($.trim($("#nombre").val())!=''){
			  
		   if($("#grupos").val().length>0){
			   asociar();
			   listarAsociados();
			   listarProveedores();
			   listarGrupos('');
			   $("#nombre").val('').attr("disabled",false);
		   } else{
			   Swal.fire("Error","Debe seleccionar los grupos de articulos","warning"); 
		   }  
		  }else{
			 Swal.fire("Error","Debe digitar el nombre del laboratorio","warning"); 
		  }
			
		}else{
			Swal.fire("Error","Debe seleccionar el proveedor","warning")
		}
		
	});
})