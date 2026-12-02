
const  tabInput =(e,ob)=>{

 const tecla = (document.all) ? e.keyCode : e.which;  
 const valor = $.trim($(ob).val())
 let fila    = $(ob).parent().parent();
 
 if(valor.length==0){  return ; }

	if(tecla==13){
	    
		input= $(ob).parent().next().find("input");
		 
		if(input){
		   input.focus().select();
		}
	   
		if($(ob).hasClass("codigo")){
		   buscarMaterial(valor,fila)
		 }
		if($(ob).hasClass("fechas")){
		   addFila(ob)
		 }
		
	}

}


const validarForm=(fila)=>{

   valido =true;	
	
  if(fila!='undefined'){
	  
	  //codigo
	  const codigo	=fila.find("td").eq(1).find("input").val();
	  const cantidad=fila.find("td").eq(4).find("input").val();
	  const lote	=$.trim(fila.find("td").eq(5).find("input").val());
	  let   fecha   =$.trim(fila.find("td").eq(6).find("input").val());
	  const regex   = /\//i;
      fecha=fecha.replace(regex, '-');
      isNan=isNaN(Date.parse(fecha));
	
	  if( codigo.length!=10 ){ 
		  Swal.fire("Error","El código no es correcto","warning"); 
		  return ;
		  valido=false; 
	  }
	  
	  if(isNaN(cantidad) || cantidad==0){ 
		  Swal.fire("Error","Cantidad no valida","warning"); 
		  return ; 
		  valido=false; 
	  }
	  
	  if(lote==''){
		 Swal.fire("Error","Debe digitar el lote","warning"); 
		  return ;
		  valido=false; 
	  }
	  
	  if(isNan){
		 Swal.fire("Error","Formato de fecha no valido","warning"); 
		  return ;
		  valido=false; 
	  }

  }
  return valido;
}


function removeRow(ob){
	$(ob).parent().parent().remove();
	$(".datos tbody tr").each(function(index){
		$(this).find("td").eq(0).html(index+1)
	})
}



const buscarMaterial=async (codigo,fila)=>{
	
	if(codigo!=''){
	   
		data={
			codigo:codigo,
			op:'buscarMaterial',
			link:'../models/CartaAprobacion.php'
		}
		const materiales =await enviarPeticion(data);
		
		if(materiales.length>0){
		    m=materiales[0];
			fila.find("td").eq(2).find("input").val(m.material);
			fila.find("td").eq(3).find("input").val(m.proveedor);
			
		 }else{
			 Swal.fire("Alerta","No se encontro el material","error")
		 }
	}
	
}

var bloqueo_fila=false;

function edit(ob){
	bloqueo_fila=!bloqueo_fila;
	$(ob).parent().parent().find("td").find("input").prop("disabled",bloqueo_fila);
}


function addFila(ob){
	
	const valido=validarForm($(ob).parent().parent());
    nFila=$(".datos tbody tr").length;
	
	if(valido){
		  
		  $(ob).parent().parent().find("td").find("input").prop("disabled",true);
		
		 btn_delete=`
			<button class="btn btn-sm btn-default" onclick="edit(this)"  ><i class="glyphicon glyphicon-pencil p-1 text-warning"></i>
			</button>
			<button class="btn btn-sm btn-default" onclick="removeRow(this)"  ><i class="glyphicon glyphicon-trash p-1 text-danger"></i>
			</button>`;
		$(".datos tbody tr:last").find("td").eq( $(".datos tbody tr:last").find("td").length-1 ).html(btn_delete) 

		 $(".addRow").remove();

		 let  fila =`
					<tr>
						<td>${nFila+1}</td>
						<td><input class="form-control codigo" type="text" onKeyUp="tabInput(event,this)" ></td>
						<td><input class="form-control" type="text"  onKeyUp="tabInput(event,this)" readonly  /></td>
						<td><input class="form-control" readonly onKeyUp="tabInput(event,this)"  /></td>
						<td><input class="form-control"  onKeyUp="tabInput(event,this)"></td>
						<td><input class="form-control"  onKeyUp="tabInput(event,this)"></td>
						<td><input class="form-control fechas" type="date"  onKeyUp="tabInput(event,this)"></td>
						<td valign="middle">
							<button class="btn btn-sm btn-default addRow" onclick="addFila(this)"  >
								<i class="glyphicon glyphicon-plus p-1 text-success"></i>
							</button>
						</td>
					</tr>`;
		  $(".datos tbody").append(fila);
		  $(".datos tbody tr:last").find("td").eq(1).find("input").focus();
	}

}

function NombreFichero(fic) {
  fic = fic.split('\\');
  return fic[fic.length-1];
}

function validarFormGeneral(){
	
	const NombArchivo=NombreFichero($("#archivo").val());
	let valido=true;
	nfilas =$(".datos tbody tr").length;
	
	rep =[{
		valido : true,
		mensajes : []
	}];
	
	listaMsj =[];
	
	if($("#nit").val()=='0' || $("#nit").val()=='' ){
	   	listaMsj.push({mensaje:'Debe cargar un proveedor'})
		rep[0].valido=false;
	}
	
	
	if(NombArchivo==''){
		listaMsj.push({mensaje:'Debe cargar un archivo adjunto'})
		rep[0].valido=false;
	}
	
	
	if(nfilas.length==1){
	     listaMsj.push({mensaje:'Debe cargar al menos un producto'})
		 rep[0].valido=false;
	 }
	
$(".datos tbody tr").each(function(index){
	
	if(nfilas==1){
	    btn =$(this).find("td").eq(7).find("button").find("i").hasClass("glyphicon-plus");
	 }else{
		  btn =$(this).find("td").eq(7).find("button").find("i").hasClass("glyphicon-trash");
	 }
   
		
   if(btn ){
		const codigo   =$.trim($(this).find("td").eq(1).find("input").val());
		const cantidad =parseInt($(this).find("td").eq(4).find("input").val());
		const lote     =$.trim($(this).find("td").eq(5).find("input").val());
		const fecha    =$.trim($(this).find("td").eq(6).find("input").val());
		
		if(codigo.length!=10){
		   listaMsj.push({mensaje:'El código de la fila '+(index+1)+' no es valido'})
		   rep[0].valido=false;
		}
		if(isNaN(cantidad) || cantidad==0){
		   listaMsj.push({mensaje:'El cantidad de la fila '+(index+1)+' no es valido'})
		   rep[0].valido=false;
		}
		if(lote.length==0){
		  listaMsj.push({mensaje:'El lote de la fila '+(index+1)+' no es valido'})
		  rep[0].valido=false;
		}
		if(fecha=='' || fecha.indexOf("d")!=-1 || fecha.indexOf("m")!=-1 || fecha.indexOf("a")!=-1){  
		   listaMsj.push({mensaje:'La fecha de la fila '+(index+1)+' no es valido'})
		   rep[0].valido=false;
		}		   
   }
  });
	
   rep[0].mensajes= listaMsj;
   return rep;
}

const nombreProveedor=async (nit)=>{
	
	try{
		data={
			op :'nombreProveedor',
			url:'../models/CartaAprobacion.php',
			nit:$("#nit").val(),
			link:'../models/CartaAprobacion.php'
		}
		const proveedor= await enviarPeticion(data);

		$("#proveedor").val($.trim(proveedor.nombre)).prop("disabled",true);	
		$("#nit").prop("disabled",true);
		$("#oficina").prop("disabled",true)

	}catch(e){
		console.error(e);
	}

}


const GuardarDatos=async (dataReq)=>{

try{
	$("#FinProceso").modal("show");
	$(".nuevo").attr("disabled",true)
	const respEnc= await enviarPeticion(dataReq);//envia la peticion ajax

	if(respEnc[0].id>0){
		
		d={
			op:'insert_det' ,
			detalle:dataReq.detalle,
			id:respEnc[0].id,
			link:'../models/CartaAprobacion.php'
		};	
	    let respDet= await enviarPeticion(d);//envia la peticion ajax 
		
		$(".list-group-item-1").html(`<i class="glyphicon glyphicon-ok text-success" style="font-size:18px"></i> Registros guardados`);
		$("#loading_save").remove();
		
		//subir archivo adnunto
		
				
		 const Arch      = document.getElementById("archivo");
		 const file      = Arch.files[0];
		 let data      = new FormData();
		  data.append('archivo',file);
		  data.append('op','UPLOAD');
		  data.append('id',respEnc[0].id);
			
		
		subirFtp(data,respEnc[0].id)
		.then(resp=>{console.log(resp)
			$(".list-group-item-2").html(`<i class="glyphicon glyphicon-ok text-success" style="font-size:18px"></i> Archivo cargado`);
			$(".nuevo").attr("disabled",false)
		})
		.catch(e=>{ console.warn(e);});
		
	}else{
		
	}	
	 	
}catch(e){
		console.error(e);
	$("#FinProceso .modal-dialog").html(`<div class="alert alert-danger">Se genero un error ${e.message}</div>`);
	$(".nuevo").attr("disabled",false)
}

}


function estructuraData(){
	
	let data={};
	
	data.link='../models/CartaAprobacion.php';
	data.op='insertar_enc';
	data.usuario_id =$("#idUser").val();
	data.codigo_sap =$("#codigo_sap").val();
	data.observacion =$("#observacion").val()
	data.anexo       =NombreFichero($("#archivo").val());
	data.oficina     =$("#num_ofi").val();
	data.org         =$("#num_org").val();
	let detalle=[];
	
	$(".datos tbody tr").each(function(){
		
		const codigo_material   =$.trim($(this).find("td").eq(1).find("input").val());
		const material  		=$.trim($(this).find("td").eq(2).find("input").val());
		const cantidad 			=parseInt($(this).find("td").eq(4).find("input").val());
		const lote     			=$.trim($(this).find("td").eq(5).find("input").val());
		const fecha_vencimiento =$.trim($(this).find("td").eq(6).find("input").val());
		
		if(codigo_material!=''){
			d={
				codigo_material,
				cantidad,
				lote,
				fecha_vencimiento,
				material
			};

			detalle.push(d);		   
		 }
	});
	
	data.detalle=detalle;
	
	return data;
	
}

function mostrarErrores(resp){
	
	li='<ul class="list-group">';
	resp[0].mensajes.forEach(mensaje=>{
		li+=`<li class="list-group-item"><i class="glyphicon glyphicon-alert text-danger"></i>&nbsp; ${mensaje.mensaje}</li>`;
	});
	li+='</ul>';
	$("#lis_msj").html(li);
	$("#listadoErrores").modal("show")
}


function actualizarAdjunto(ob,id){

	try{
		const file      = ob.files[0];
		let data      = new FormData();
		data.append('archivo',file);
		data.append('op','UPLOAD');
		data.append('id',id);
		console.log({data,id});
		$(ob).parent().html(`<div class="lds-ring"style="width:26px; height:26px"><div></div><div></div><div></div><div></div></div>`);
		a='';
		subirFtp(data,id)
		.then(resp=>{
			console.log(resp);
			if(resp[0].ok){
				  buscarSol({
					op:'buscar',
					filtro:'',
					estado:$("#estado").val(),
					fecha_inicial:$("#fecha_inicial").val(),
					fecha_final:$("#fecha_final").val()
				  })
				 
			}
		})	
	}catch(e){ console.log(e)
		$(ob).parent().html(`<input type="file" onchange="actualizarAdjunto(this,${id})" class="input-type-file-tr" value="" /> `)
	}

	
}


const  eliminarSol = async (ob,adjunto,sw_adjunto,id)=>{
	
	$(ob).attr("disabled",true)
	try{
		data={
			op:'delete_sol',
			adjunto,
			sw_adjunto,
			id
		}
		const respuesta=await enviarPeticion(data);
		console.log(respuesta)
		resp=respuesta[0].ok;

		if(resp){
			$(ob).parent().parent().remove();  
		}		
		$(ob).attr("disabled",false)
	}catch(e){
		console.error(e)
		$(ob).attr("disabled",false)
	}


}

const obtenerPendientes =async ()=>{
	
  const respuesta= await enviarPeticion(data);
	
  if(respuesta.length>0){
	  
	  tabla=`<table class="table table-striped">
			   <thead>
				  
			   </thead>`
  }
}

function modalMotivoRechazo(ob){

	$("#div_motivo_rechazo").val('').val( $(ob).find("span").text() );
	$("#modalMotivoRechazo").modal("show");
	
}


const buscarSol=async (data)=>{
	
	const respuesta= await enviarPeticion(data);
	console.log(respuesta);
	if(respuesta.length>0){
	   
		tabla =` <table class="table">
				  <thead>
					<tr>
					  <th>#</th>
					  <th>Fecha</th>
					  <th>Usuario</th>
					  <th>Proveedor</th>
					  <th>Oficina</th>
 					  <th>Organizacion</th>
					  <th>Usuario aprobado</th>
					  <th>Fecha aprobado</th>
					  <th>Estado</th>
					  <th></th>
					  <th></th>
					  <th></th>
					  <th></th>
					</tr>
				  </thead>
				<tbody>`
		respuesta.forEach((item,index)=>{

		 estado='';
		 if(item.estado=='A'){
		  estado=`<i class="glyphicon glyphicon-ok-sign text-center text-success" style="font-size:18px"></i>`	
		 }
		  tabla+=`<tr>
				   <td>${index+1}</td>
				   <td>${item.fecha}</td>
				   <td>${item.usuario}</td>
				   <td>${item.proveedor}</td>
				   <td>${item.oficina}</td>
				   <td>${item.organizacion}</td>
				   <td>${item.usuario_aprueba}</td>
				   <td>${item.fecha_aprueba}</td>
				   <td align="center">${estado}</td> `;
			if(item.estado=='R'){
			   tabla+=`<td><button class="btn btn-sm " onclick="modalMotivoRechazo(this)"><i class="glyphicon glyphicon-comment
 text-warning"></i><span style="display:none" >${item.motivo_rechazo}</span></button></td>` ;
			 }else{
				 tabla+='<td></td> '
			 }
			
		  	if(item.sw_adjunto==1){
			  tabla+=`<td align="center"><a class="btn btn-sm" href="https://www.pwmultiroma.com/documentos/0310/${item.adjunto}"><i class="glyphicon glyphicon-save text-primary"></i></a></td>` 
			 }else{
				 
				 if(item.permiso_upload){
					tabla+=`<td><input type="file" onchange="actualizarAdjunto(this,${item.id})" class="input-type-file-tr" value="" /> </td>`
			     }else{
					 tabla+=`<td></td>`
				 }
			 }
			
		  	tabla+=`
				   <td><button onclick="buscarDetalle(${item.id},'${'../models/CartaAprobacion.php'}')" class="btn btn-sm btn-defaul"><i class="glyphicon glyphicon-list text-info"></i></button></td>`;
			
			if(item.estado!='P' ){
			   	tabla+=`<td></td>`
			}else{
				
				if($("#rol").val()==1 || $("#rol").val()==5 ){
					tabla+=`<td><button class="btn btn-sm btn-defaul text-danger" onclick="eliminarSol(this,'${item.adjunto}',${item.sw_adjunto},${item.id})"><i class="glyphicon glyphicon-trash"></i></button></td>`				      
				}

			}
			
			tabla+=`<td></td>`
			tabla+= `</tr>`
			
		});
		
		tabla+=`</tbody>
				</table>`
		
		$("#result").html(tabla);
		
		if($("#estado").val()=='R'){
		   $("#result thead tr").append('<td></td>');
		  }
		
		
	}else{
		$("#result").html("<div class='alert alert-danger'>Sin resultados!</div>");
	}
	
}


const subirFtp= async (data,id)=>{

 return new Promise((resolve,reject)=>{
		
 	$.ajax({
			url        : "../models/CartaAprobacion.php",
			type       : 'POST',
			contentType: false,
			data       : data,
			processData: false,  
		    cache      : false,
			async      : true,
		    dataType   : "json",
			success    : function(data){
			  resolve(data);
			}

	}).fail(function(data){
       reject(data);
	});		
		
   })	
	
}





const SolPendientes =async ()=>{
	
	fecha_inicial='2023-01-01'
	fecha_final=$("#fecha_final").val();
	estado='P';
	filtro='';
	
	dataReq={
		op:'buscar',
		filtro,
		estado,
		fecha_inicial,
		fecha_final,
		link:'../models/CartaAprobacion.php'
	}

	const respuesta = await enviarPeticion(dataReq);
	
	if(respuesta.length==0){
	 $("#ModalPendientes").modal("hide");  return;
	}
	
	
	if(!$("#ModalPendientes").is(":visible")){
	  $("#ModalPendientes").modal("show"); 
	 }
	
	let div=`<h3 class="text-center"> <i class="fa fa-clock m-1 text-info" style="font-size: 22px"></i>Solicitudes pendientes</h3>
		  <br>`;

	respuesta.forEach(item=>{
	 disabled_btn='disabled';
	
	if($("#rol").val()==5 || $("#rol").val()==1){
		
		 if(estado=='P'){
		   disabled_btn="";	
		 }	
			   
	 }

		
	 div+=`	  <div class="card-body bg-white ">
				  <div class="row shadow-sm">
					<div class="col-4 text-left"><h4>Fecha</h4></div>
					<div class="col-4 text-center"><h4>Proveedor</h4></div>
					<div class="col-4 text-center"><h4>Usuario</h4></div>
				  </div>
				  <div class="row shadow-sm">
					 <!-- <div class="col-1 text-left "><input type="checkbox"  ></div> -->
					  <div class="col-4 text-left ">${item.fecha}</div>
					  <div class="col-4 text-left ">${item.proveedor}</div>
					  <div class="col-4 text-left ">${item.usuario}</div>	  
				  </div>
				<div class="row">
					<div class="col-8"></div>	
					<div class="col-4 text-right mt-3">

						<div class="btn-group btn-group-sm fila-${item.id}" role="group" aria-label="Basic example">
							<button ${disabled_btn} class="btn btn-success float-left" title="Aprobar solicitud" onclick="aprobarSol(${item.id})"><i class="fa fa-check"></i></button>
							<button ${disabled_btn} class="btn btn-danger float-left"  title="Rechazar solicitud"  onclick="RechazarSol(${item.id})"><i class="fa fa-times"></i></button>
							<button ${disabled_btn} class="btn btn-default float-left" onclick="buscarDetalle(${item.id},'${'../models/CartaAprobcion.php'}')"><i class="fa fa-list text-info"></i></button>
							<button class="btn btn-default float-left"><a class="" href="https://www.pwmultiroma.com/documentos/0310/${item.adjunto}"><i class="glyphicon glyphicon-save text-primary"></i></a></button>
						</div>
					</div>
				</div>
			  </div>`
		
	})
	
	$(".body-moda-pendientes").html(div);
	
	
}





$(function(){

obtenerOficinasVentas('N','oficina',$("#num_ofi").val());
	
$("#oficina").change(function(){
	oficina=$(this).val();
	oficina=oficina.substr(0,1);
	$("#org").val(oficina+"000")
});
	
  if($("#rol").val()!=5 && $("#rol").val()!=1){
	  $("#btn1").remove()
	  $("#crear").remove();
	  $("#btn2 a[href='#buscar']").trigger("click")
	  $("#btn2").addClass("active");
	  $("#oficina").prop("disabled",true);
	  $("#nit").prop("disabled",true);
	  $("#proveedor").prop("disabled",true)
	  nombreProveedor();  
  }

 $('#nit').autocomplete({
			source : function(request,response){
					$.ajax({
						type: "POST",
						url: "../models/CartaAprobacion.php",
						dataType: "json",
						data:{
							op:"busquedaTer",
							term: request.term
						},
						success:function(data){
							response(data);
						}
					}).fail(function(data){
						console.error(data);
					});  
				},
			minLength: 2,
			search : function(){/*$(this).addClass('cargando');*/},
			open   : function(){/*$(this).removeClass('cargando');*/},
			select : function(event,ui){
				$('#proveedor').val(ui.item.nombre);
				setTimeout(function(){
					 $('#nit').val(ui.item.nit);
				},100)				
					 
			}
	 });

   $('#nit').keyup(function(){
	   
	   nit=$.trim($(this).val());
	   
	   if(nit.length==0){
		 $("#proveedor").val("");
		 $("#nit").val("");
	  }
   })

  if($("#rol").val()==1 && $("#rol").val()==5){
	   SolPendientes();	 
  }	
	

  $("#guardar").click(function(){
	 
	  const respValido=validarFormGeneral();

	   if(respValido[0].valido){

			  const dataSend=estructuraData();
			  GuardarDatos(dataSend);
		      
	  }else{
		  mostrarErrores(respValido);
	  }
  });
	
$(".nuevo").click(function(){
    
	$(".datos tbody tr").remove();
	$(".datos tbody").html(`
	 <tr>
		<td>1</td>
		<td><input class="form-control codigo" type="text" onKeyUp="tabInput(event,this)" ></td>
		<td><input class="form-control" type="text"  onKeyUp="tabInput(event,this)" readonly  /></td>
		<td><input class="form-control" readonly onKeyUp="tabInput(event,this)"  /></td>
		<td><input class="form-control"  onKeyUp="tabInput(event,this)"></td>
		<td><input class="form-control"  onKeyUp="tabInput(event,this)"></td>
		<td><input class="form-control fechas" type="date"  onKeyUp="tabInput(event,this)" ></td>
		<td valign="middle">
				<button class="btn btn-sm btn-default addRow" onclick="addFila(this)" ><i class="glyphicon glyphicon-plus p-1 text-success"></i>
				</button>
		</td>
	   </tr>
	`);
	$("#observacion").val("");
	$("#archivo").val("");
	$("#nit").val("");
	$("#proveedor").val("");
	
});

	
	
$("#consultar").click(function(){
   filtro        =$.trim($(this).val());
   estado        =$("#estado").val();
   fecha_inicial =$("#fecha_inicial").val()
   fecha_final   =$("#fecha_final").val(),
   material 	 =$("#material").val();
	data={
		op:'buscar',
		filtro,
		estado,
		fecha_inicial,
		fecha_final,
		material,
		link:'../models/CartaAprobacion.php'
	}
	console.log(data);
	buscarSol(data);
})	
	
function padTo2Digits(num) {
  return num.toString().padStart(2, '0');
}

function formatDate(date) {
  return (
    [
      date.getFullYear(),
      padTo2Digits(date.getMonth() + 1),
      padTo2Digits(date.getDate()),
    ].join('-') +
    ' ' +
    [
      padTo2Digits(date.getHours()),
      padTo2Digits(date.getMinutes()),
    ].join(':')
  );
}
const [date, time] = formatDate(new Date()).split(' ');	
f_inicial = document.getElementById('fecha_inicial');
f_final = document.getElementById('fecha_final');
f_inicial.value = date;
f_final.value = date;
	

	
})