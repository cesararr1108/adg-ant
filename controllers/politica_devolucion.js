
/* LISTA LOS LABORATORIOS*/
async function getLaboratorios(){
	
	return await new Promise(  (resolve,reject)=>{
		
	  	$.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"getLaboratorios"}),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
					resolve(data);	
				}
			}).fail(function(data){
				reject(data);
			});	
		
	});
	
}


async function GetCategoriasDevolucion(){

	return await new Promise(  (resolve,reject)=>{
		  $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"GetCategoriasDevolucion"}),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
  					resolve(data);	
				}
			}).fail(function(data){
					reject(data);
		});
	});
	
}


async function getCausalesDevoluciones(){
	
	return await new Promise(  (resolve,reject)=>{
		  $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"getCausalesDevoluciones"}),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
  					resolve(data);	
				}
			}).fail(function(data){
					reject(data);
		});
	});	
	
	
}

function extraer(){
 
let c= document.getElementById("SlcLaboratorios").value;
document.getElementById("codigolaboratorio").value=c;

}
$(document).ready(function(){
	document.getElementById("SlcLaboratorios").onchange = function() {
    extraer();
}; 
});


async function SubirArchivoPoliticaDev(){
	
	return await new Promise(  (resolve,reject)=>{
		
		resolve(true);
		
	});
	
}


async function InsertarPoliticaDev(descripcion,codigo_sap,id_categoria,id_causal,archivo,fecha,observacion){
	
	return await new Promise(  (resolve,reject)=>{
		
		 $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({
				  			op			:"InsertarPoliticaDev",
						   	descripcion	:descripcion,
						   	codigo_sap	:codigo_sap,
						   	id_categoria:id_categoria,
						   	id_causal	:id_causal,
						   	archivo		:archivo,
						   	fecha		:fecha,
				  			observacion:observacion
						  }),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
					
  					resolve(data);	
					
				}
			}).fail(function(data){
					reject(data);
		});
		
	});
}





 function ModificarPoliticaDev(id,fila){
	  
		  $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"ModificarPoliticaDev",
						   id:id
						  }),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{ 

					if(data.length>0){
						
						data=data[0];

						$("#oculto").val(data.id);
						$("#SlcLaboratorios").val(data.codigo_sap);
						$("#codigolaboratorio").val(data.codigo_sap);
						$("#SlcCategorias").val(data.id_categoria);
						$("#observacion").val(data.observacion);
						$("#SlcCausales").val(data.id_causal);
						
						//$("#archivo").val(data.archivo);
						$("#fecha").val(data.fecha);
						$("#SlcLaboratorios,#SlcCategorias,#SlcCausales").trigger("change");
						$('.nav a[href="#crear"]').tab('show');

					}else{
						Swal.fire("Error","No se encontraron datos!","error");
					}

				}
			}).fail(function(data){
				console.error(data);	
		});
	
	
	
}


function EliminarPoliticaDev(id,fila){

	 $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"EliminarPoliticaDev",
						  id:id
						  }),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
  					
					if(!data[0].error){
					      
						$(fila).parent().parent().remove();
					}else{
						Swal.fire("Error","Se genero un error al eliminar","error");
					}
				}
			}).fail(function(data){
				
	});

}




function validar(cod){
	var valido=true;
	if(cod.length===0){
			alert("SELECCIONE LA DESCRIPCION DEL CODIGO SAP")
			$('#SlcLaboratorios').focus()
		    valido=false;
		}
	return valido;
}


function deleteFile(archivo){
	
		
   $.ajax({     
		    url		: 	"../models/politica_devolucion.php",
			global	: 	false,
			type	: 	"POST",
			data 	: 	({op:"d_file",file:archivo}),
			dataType: 	"html",
			async	:	true,
			success	: function(data)
			{ 
				console.log(data);
			}
		  }).fail(function(data){
			  console.error(data);
		  });
}




function DescargarFtp(archivo){
	
   $.ajax({     
		    url		: 	"../models/politica_devolucion.php",
			global	: 	false,
			type	: 	"POST",
			data 	: 	({op:"FTP_D",archivo:archivo}),
			dataType: 	"html",
			async	:	false,
		    beforeSend:function(){
				
			},
			success	: function(data)
			{ 
						console.log(data);
						var a = document.createElement('a');

						a.download = archivo;
						a.target = '_blank';
						a.href= data;
						a.click();
				 		deleteFile(archivo);
				
			}
		  }).fail(function(data){
			  console.error(data);
		  });
	
}


 function search(b){
	 
	
		  $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"search",
						  buscar:b}),
			  beforeSend:function(){
				  //algo
				  $("#result").html("<div class='alert alert-warning'><i class='fa fa-spinner' aria-hidden='true'></i> Cargando </div>");
			  },
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
					let resp = `<table class="table table-striped" >

						<thead  class="thead-dark" style="width:100%">
							<tr>
								 <th>ID</th>
								 <th>laboratorio</th>
								 <th>Código SAP</th>
								 <th>Tiempo de devolución</th>
								 <th>Causal</th>
								 <th>Observacion</th>
								 <th>Anexo pdf</th>
								 <th>Fecha actualización</th>
								  <th>Usuario</th>
								 <th>Eliminar</th>
								 <th>modificar</th>
							</tr>
						</thead>
						<tbody id="tbody">

						</tbody> `; console.log(data);
					data.forEach(data=>{
			        resp+=`
							<tr id_devolucion= ${data.id}>
							   <td>${data.id}</td>
							   <td>${data.descripcion}</td>
							   <td>${data.codigo_sap}</td>
							   <td>${data.categoria}</td>
							   <td>${data.dev_causal}</td>
							   <td>${data.observacion}</td>
							   <td><button class="btn btn-default"  onclick="DescargarFtp(\'${data.archivo}\')">${data.archivo}</button></td>
							   <td>${data.fecha}</td>
							   <td>${data.usuario}</td>
							   <td><button class="btn btn-danger" onclick="EliminarPoliticaDev(${data.id},this)"><i class="glyphicon glyphicon-trash"></i></button></td>
							   <td><button class="btn btn-warning" onclick="ModificarPoliticaDev(${data.id},this);"><i class="glyphicon glyphicon-pencil"></i></button></td>
                			 </tr>	`;

					});
					
					resp+=`</table>`;
					
					$("#result").html(resp);
  					
				}
			}).fail(function(data){
					console.error(data);
		});
	
	
	
}


async function edicion(id,descripcion,codigo_sap,id_categoria,id_causal,archivo,fecha,observacion){
      
	return await new Promise((resolve,reject)=>{
		
		
		 $.ajax({     
			  url      : "../models/politica_devolucion.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"edicion",
						   id				:id,
						   descripcion		:descripcion,
						   codigo_sap		:codigo_sap,
						   id_categoria		:id_categoria,
						   id_causal		:id_causal,
						   archivo			:archivo,
						   fecha			:fecha,
						   observacion:observacion
						  }),
			  dataType : "json",
			  async    : true,
			  success  : function(data)
				{
					resolve(data);
				}
			}).fail(function(data){
					reject(data);
		});		
	})

		
	
}


function limpiarForm(){
	
	$("#oculto").val("0");
	$("#SlcLaboratorios").val("");
	$("#SlcLaboratorios").change();
	$("#codigolaboratorio").val("");
	$("#SlcCategorias").val("");
	$("#SlcCategorias").change();
	$("#SlcCausales").val("");
	$("#SlcCausales").change();
	$("#fecha").val("");
	$("#archivo").val("");
}

$(function(){
	let editar = false;
	$("#tabla").hide();
	$("#guardarcambio").hide();
	
	let p='';
	
	getLaboratorios()
	.then( data =>{
		
		data.forEach( i=>{
			p+='<option value="'+i.codigo_sap+'">'+i.lab+'</option>';
		})
		//llenar el option
		$("#SlcLaboratorios").html(p);
		
	})
	.catch( err=>{
		alert("Error al traer los datos de laboratorio");
	});
	
	$("#SlcLaboratorios").select2();
	
  	
	let p2='';
	
	GetCategoriasDevolucion()
	.then( data =>{
		
		data.forEach( i=>{
			p2+='<option value="'+i.id+'">'+i.categoria+'</option>';
		})
		//llenar el option
		$("#SlcCategorias").html(p2);
		
	})
	.catch( err=>{
		alert("Error al traer los datos de categorias");
	});
	
	$("#SlcCategorias").select2();
	
	
	let p3='';
	
	getCausalesDevoluciones()
	.then( data =>{
		
		data.forEach( i=>{
			p3+='<option value="'+i.id+'">'+i.causal+'</option>';
		})
		//llenar el option
		$("#SlcCausales").html(p3);
		
	})
	.catch( err=>{
		alert("Error al traer los datos de causales");
		console.error(err);
	});
	
	//$("#SlcCausales").select2();	

	$("#guardar").click(function(){
		
		let  ide				= $("#oculto").val();
		let descripcion 	= $("#SlcLaboratorios option:selected").text();
		let codigo_sap  	= $("#codigolaboratorio").val();
		let id_categoria 	= $("#SlcCategorias").val();
		let id_causal		= $("#SlcCausales").val();
		let fecha 			= $("#fecha").val();
		let observacion 	= $("#observacion").val();
		
		let archivo   = NombreFichero($("#archivo").val());
		
		if(archivo!=''){
		   
				let Arch      = document.getElementById("archivo");
				let file      = Arch.files[0];
				let data      = new FormData();
				data.append('archivo',file);
				data.append('op','FTP');


				 $.ajax({
							   url        : "../models/politica_devolucion.php",
							   type       : 'POST',
							   contentType: false,
							   data       : data,
							   processData: false,  
							   cache      : false,
							   beforeSend : function(){

							  },
							   async      : false,
							   success    : function(data){
								  console.log(data);
							   }

				}).fail(function(data){
                     
				 });
			
	
			
			if(ide>0){
				
				edicion(ide,descripcion,codigo_sap,id_categoria,id_causal,archivo,fecha,observacion)
				.then( resp=>{
				  	
				    d=resp[0];
				  
				    if(!d.error){
					   
						Swal.fire("Ok!","Se guardo correctamente el registro!","success");
						limpiarForm();
						
					}else{
						Swal.fire("Error!","Error al guardar !","error");
					}
				  
				 })
				.catch(err=>{
				  console.error(err);
				  Swal.fire("Error!",err,"error");
			    });
			   
			}else{
				
			  InsertarPoliticaDev(descripcion,codigo_sap,id_categoria,id_causal,archivo,fecha,observacion)
				 .then( resp=>{
				  	
				    d=resp[0];
				  
				    if(!d.error){
					   
						Swal.fire("Ok!","Se guardo correctamente el registro!","success");
						limpiarForm();
						
					}else{
						Swal.fire("Error!","Error al guardar !","error");
					}
				  
				 })
				.catch(err=>{
				  console.error(err);
				  Swal.fire("Error!",err,"error");
			    });
			}
			
		}else{
			
			Swal.fire("Error","Debe selccionar un archivo de devolucion en formato PDF","error");
			
		}		
				
	});
	
	$("#busqueda").keyup(function(e){
		tecla = (document.all) ? e.keyCode : e.which;
		if(tecla===13){
			var buscar=$("#busqueda").val();
		    search(buscar);
		}
	});
	
	
	
	$("#consultar").click(function(){
		var buscar=$("#busqueda").val();
		search(buscar);
	});
	
});
