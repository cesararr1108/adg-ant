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
						  buscar:'',
						  codigo_sap:b
						  }),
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
						 <th>Obervacion</th>
						 <th>Anexo pdf</th>
						 <th>Fecha actualización</th>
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
							   <td><button class="btn btn-default"  onclick="DescargarFtp(\'${data.archivo}\')"><i class="glyphicon glyphicon-cloud-download text-success"></></button></td>
							   <td>${data.fecha}</td>
                			 </tr>	`;

					});
					
					resp+=`</table>`;
					
					$("#result").html(resp);
  					
				}
			}).fail(function(data){
					console.error(data);
		});
	
	
	
}


$(function(){
	
	let p='<option value="">Seleccionar</option>';
	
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
	
	
	$("#consultar").click(function(){
		
		let b =$("#SlcLaboratorios").val()
		search(b);
		
	});
})