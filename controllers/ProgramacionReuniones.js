const link ='../ProgramacionReuniones.php';
let procesosSlected =[];
let usuariosSelected =[];
let emailParticipantes=[];
var calendar;

const eliminarTema =(ob)=>{
	$(ob).parent().remove();
}

const validarHoraActual =async ()=>{

  // Obtén la hora actual
  var ahora =await  new Date();
  var horaActual =await  ahora.getHours();
  var minutosActuales =await  ahora.getMinutes();

  // Formatea la hora actual en el formato "HH:mm"
  var horaFormateada = (horaActual < 10 ? '0' : '') + horaActual + ':' + (minutosActuales < 10 ? '0' : '') + minutosActuales;
  
  // Establece el atributo min del input para limitar la selección de horas
  document.getElementById('hora-inical').min = horaFormateada;
  document.getElementById('hora-final').min = horaFormateada;

}

    /* initialize the external events
     -----------------------------------------------------------------*/
    function ini_events(ele) {
      ele.each(function () {

        // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
        // it doesn't need to have a start or end
        var eventObject = {
          title: $.trim($(this).text()) // use the element's text as the event title
        }

        // store the Event Object in the DOM element so we can get to it later
        $(this).data('eventObject', eventObject)

        // make the event draggable using jQuery UI
        $(this).draggable({
          zIndex        : 1070,
          revert        : true, // will cause the event to go back to its
          revertDuration: 0  //  original position after the drag
        })
		  //<button class="btn btn-light btn-sm text-danger btn-remove-tema" ><i class="fa-regular fa-trash-can"></i></button>
		$(ele).addClass(" row  text-rigth border border-1 border-rigth rounded");
		$(ele).html( `<div onclick="eliminarTema(this)" class="col-10">${ $(ele).text()}</div><div class="col-2"></div>`);
      })
    }

//SERVICIOS  DE CARGA DE DATOS

var ArrayTiposReunions=[];
	
const listarTipos =async ()=>{
	data={
		op:'S',
		link:'../models/TiposReuniones.php'
	}
	
	try{
		const resp = await enviarPeticion(data);
		ArrayTiposReunions=resp;
		if(resp.length==0){
		  return ;   
		}
		p='<option value="">Seleccionar</option>';
		p2='<option value="0">Todas</option>';
		resp.forEach(tipo=>{
			p+=`<option value="${tipo.id}">${tipo.tipo}</option>`
			p2+=`<option value="${tipo.id}">${tipo.tipo}</option>`
		});
		
		$("#tipo").html(p);
		
		$("#his_clase_reunion").html(p2);
		//recorro los tipos de eventos para mostrar las leyendas
		let span=''
		ArrayTiposReunions.forEach(tipo=>{ 
			/*span+=`<span class="card text-white m-1 w-100 text-left" style="background-color:${tipo.color};"  >${tipo.tipo}</span>`*/
			span+=`<span class="m-1"><i class="fa-solid fa-circle" style="color:${tipo.color};"></i> ${tipo.tipo}</span><br>`
		})		
		$("#leyendas_colores").html(span);
		
	}catch(error){
		console.error(error)
	}
	
}


// Función para extraer el contenido dentro de paréntesis
function extraerContenido(texto) {
	
  var expresionRegular = /\((.*?)\)/g;
  var coincidencias = texto.match(expresionRegular);
  if (coincidencias) {
    // Eliminar paréntesis y devolver el contenido
    return coincidencias.map(function (match) {
      return match.replace(/\(|\)/g, '');
    });
  } else {
    return null;
  }
}

const eliminarProceso= (ob,id)=>{
	
	try{
		id_prog =$("#id").val();

		if(id_prog!='' && id_prog!='0'){
		
		   eliminarProcesoReunion(id)
			.then(resp=>{
			   dataListParticipantes()
				.then(usuario=>{ 
				   $("#list-usuarios").html('')
				   if(usuario.length>0){
					  usuario.forEach(usr=>{
						  renderUsuario(usr.id_participante,usr.nombres,usr.proceso,usr.id);
					  })
				   }
			   })
			   $(ob).remove();			   
		   })
		   .catch(e=>{
			   console.error(e)
		   })

		}else{
			nombre_proceso= $(ob).text().toUpperCase();
			procesosSlected=procesosSlected.filter( el=> el!=id);//elimina ese proceso de los procesos seleccionado
			renderProcesosSelect();//agrega los option al select de procesos

			//elimino los usuarios de ese proceso
			$("#list-usuarios div").each(function(){
				proceso_usuario =extraerContenido($.trim($(this).text()));
		
				if(proceso_usuario.indexOf(nombre_proceso)!=-1){
				   $(this).remove()
				 }
			})
				$(ob).remove()
		}
		validarUsuariosSelected();		
	}catch(e){
		console.error(e)
	}

}
/*
id   id del usuario o participante,
id_user_reunion id de la tabla t_hum_participantes_reunion
*/
const eliminarUsuario  =(ob,id,id_user_reunion)=>{
	
	if(id_user_reunion>0){
		
	   eliminarUsuarioReunion(id_user_reunion)
	   .then(resp=>{
		  
		 if(resp.ok){
		    usuariosSelected = usuariosSelected.filter(item=> item != parseInt(id))
			$(ob).remove()
		 }
	   })
	   .catch(err=>{
		   console.error(err)
	   })
		
	}else{
		usuariosSelected = usuariosSelected.filter(item=> item != parseInt(id))
		$(ob).remove()
	}
	
	validarUsuariosSelected();

}

 function obtenerFechaFormateada(fecha) {
    var dia = fecha.getDate();
    var mes = fecha.getMonth() + 1; // Los meses comienzan desde 0, así que sumamos 1
    var anio = fecha.getFullYear();

    // Asegúrate de que el día y el mes tengan dos dígitos
    dia = (dia < 10) ? '0' + dia : dia;
    mes = (mes < 10) ? '0' + mes : mes;

    // Formatea la fecha como día-mes-año
    return dia + '-' + mes + '-' + anio;
}


const filtrarProcesos =(data)=>{

   resp = data.filter(elemento =>   !procesosSlected.includes(elemento.id));
   return resp;
}


const validarUsuariosSelected =()=>{
	usuariosSelected.length ==0 ? $("#oficina").attr("disabled",false):$("#oficina").attr("disabled",true)
}
const validarProcesosSelect =()=>{ 
	/*
	if(procesosSlected.length>0 ){
	   $("#check_busqueda_user_procesos").show() 
    }else{ 
		$("#check_busqueda_user_procesos").hide()
		$("#cargar_user_procesos").prop("checked",false)
	}*/
}



const renderProcesosSelect =()=>{
	$("#procesos").html('');
	listarProcesos()
	.then(procesos=>{

		arr = filtrarProcesos(procesos);

		$("#procesos option").remove()
	    p=` <option value="0">Todos</option>`;
		$("#procesos").append(p);
		arr.forEach(proceso=>{
			p+=`<option value="${proceso.id}">${proceso.proceso}</option>`
		});
		$("#procesos").html(p);
		//validarProcesosSelect(); 
			
	})
	.catch(err=>{
		console.error(err)
	}) 
}

const validarFechaActual =async (fecha)=>{

  return enviarPeticion({
	   op:'validar_fecha',
	   fecha,
	   link:'../models/ProgramacionReuniones.php'
   });

}

 function listarProcesos(){
	
	 return enviarPeticion({
		 link:/*'https://app.pwmultiroma.com/Apiadg/index.php/procesos/search/'*/'../models/ProgramacionReuniones.php',
		 op  :'cargar_procesos'
	 });
}
//funciones de eliminado 
const eliminarObjetivoReunion = (id)=>{

	return enviarPeticion({
		link:'../models/ProgramacionReuniones.php',
		op:'eliminar_objetivo',
		id
	});
}

const eliminarUsuarioReunion = (id)=>{

	return enviarPeticion({
		link:'../models/ProgramacionReuniones.php',
		op:'eliminar_usuario',
		id
	});
}

const eliminarProcesoReunion=(id)=>{
	return enviarPeticion({
		link:'../models/ProgramacionReuniones.php',
		op:'eliminar_proceso_reunion',
		id,
		id_prog
	});
}

const InsertarProceso=async (idProg,id,proceso)=>{
  return  enviarPeticion(	data={
		link:'../models/ProgramacionReuniones.php',
		op:'insertar-proceso',
		idProg,
		id,
		proceso,
	    insertarUsuarios :$("#cargar_user_procesos").is(":checked")? 'S':'N'
	});
}

const addParticiapante = (participante,id_prog)=>{
	
	return  enviarPeticion({
		link 	:'../models/ProgramacionReuniones.php',
		op		:'insert-participante',
		participante,
		id_prog
	});
}


const cargarUsuariosPorProcesos = (proceso_id)=>{
	
	return  enviarPeticion({
			link    : '../models/ProgramacionReuniones.php',
			op      : 'cargar-usuarios-procesos',
			oficina : $("#oficina").val(),
			proceso_id: proceso_id
		})
}

const cargarProcesosReunion =(id_prog)=>{
	return  enviarPeticion({
			link    : '../models/ProgramacionReuniones.php',
			op      : 'cargar-procesos-reunion',
			id_prog
		})	
	
}

/*
const bloquearCamposModal =(sw)=>{
	$("#formularioReunion button,input,select").not(".cerrar-modal-reunion").attr("disabled",sw)
}*/
const bloquearCamposModal = (sw, clasesExcluidas=[]) => {
    const selector = "#formularioReunion button,input,select";
    clasesExcluidas.push(".cerrar-modal-reunion");
    const selectorExcluido = `${selector}`;

    $("#formularioReunion button,input,select").not(`${clasesExcluidas.join(",")}`).prop("disabled", sw);
	$(`#formularioReunion ${clasesExcluidas.join(",")}`).prop("disabled",false);
};

//colores =['danger','primary','success','warning','info','secondary','light','dark']

const obtenerIdEventTemp =(clases)=>{
	let id =0;
	const expresionRegular = /^id-event-calendar-/;
	clases.forEach((clase)=>{
		if (expresionRegular.test(clase)) {
		  id= clase;
		}
	})
	return id;
}

/*
 id del proceso de t_hum_procesos_prog
 proceso descripcion del proceso
 SwEliminar DETERMINA SI DESPUES DE HABER GUARDADO EL PROCESO SE PEUDE ELIMINAR 
*/
const renderProcesos =(id_proceso,proceso)=>{
	
	span= `<span id="span-proceso-${id_proceso}"  onclick="eliminarProceso(this,${id_proceso})"  class=" btn-outline-danger p-1 btn btn-sm m-1 " style=" font-weight: 500; ">${proceso}</span>`;
	$("#list-procesos").append(span);	
	procesosSlected.push( id_proceso );

}

const eliminarObjLi=(id,ob)=>{
	
		if(id!='0' && id!=''){
		   
		   //funcion que elimina un objetivo 
			eliminarObjetivoReunion(id)
			.then(resp=>{ 
				if(resp.ok){
				    $(ob).remove()
				}else{
					Swal.fire("Error",resp.mensaje,"error");
				}
			})
			.catch(e=>{
				console.error(e);
				Swal.fire("Error","Ha ocurrido un error","error");
			})
			
		}else{
			$(ob).remove()
			Swal.fire("Error","No se identifico un id de evento","error");
		}	
}

const  addObjetivoList=async (objetivo,id,sw_acciones,cumplio='-1')=>{
	//.id-objetivo- siempre debe ser la ultima clase
    // Crear el nuevo elemento <li> con el ícono
	icono='<i class="fa-regular fa-font-awesome m-1"></i>'
	color='primary'
	if(!sw_acciones){
		
		if(cumplio!='-1'){
		   icono='<i class="fa-solid fa-arrow-rotate-right"></i>'
			color='danger'
		 }
		
		$("#list-objetivos").append(`
		  <li onclick="eliminarObjLi(${id},this)" 
	class="list-group-item 
			list-group-item-active 
			btn 
			btn-block 
			text-left text-${color} 
			id-objetivo-${id}"
			>${icono} ${objetivo}</li>
		`) ;
		return ;
	}else{
			//lo inserta en la bd 
			data={
				link:'../models/ProgramacionReuniones.php',
				op:'insert-objetivos',
				objetivo,
				id_prog : $("#id").val()
			}

		  resp =await enviarPeticion(data);

		  if(resp.ok){
			$("#list-objetivos").append(`
			  <li onclick="eliminarObjLi(${resp.id},this)" 
				class="list-group-item 
				list-group-item-active 
				btn 
				btn-block 
				text-left text-${color}
				id-objetivo-${resp.id}"
				>${icono} ${objetivo}</li>
			`) ;

		  }		
	}	
	
}


const renderUsuario =(id,nombres,proceso,id_participante=0)=>{
	
	div=`<div onclick="eliminarUsuario(this,${id},${id_participante})" id="user-list-id-${id}" 
			class="btn-outline-primary p-1 m-1 w-100 text-left id-usuario-reunion-${id_participante}" 
				  style="font-weight: 500; ">${nombres} (${proceso})</div> `;
	$("#list-usuarios").append(div);
	$("#autocompletable-list-user").html('');
	$("#participantes").val('');
	usuariosSelected.push( id );
	validarUsuariosSelected();		
	
/*
  id_prog =$("#id").val();

  if(id_prog!='' && id_prog!='0'){
	  
	  //si id_participante ==0 debo insertar
	  if(id_participante==0){
		  addParticiapante(id,id_prog)
		  .then(resp=>{
			div=`<div onclick="eliminarUsuario(this,${id},${resp.id})" 
				class="btn-outline-primary p-1 m-1 w-100 text-left id-usuario-reunion-${resp.id}" 
					  style="font-weight: 500; ">${nombres}-${proceso}</div> `;
			$("#list-usuarios").append(div);
			$("#autocompletable-list-user").html('');
			$("#participantes").val('');
			validarUsuariosSelected();				  
			  
		  })
		  .catch(e=>{
			  console.error(e)
		  })
	  }else{
		
	  	div=`<div onclick="eliminarUsuario(this,${id},${id_participante})" id="user-list-id-${id}" 
			class="btn-outline-primary p-1 m-1 w-100 text-left id-usuario-reunion-${id_participante}" 
				  style="font-weight: 500; ">${nombres}-${proceso}</div> `;
		$("#list-usuarios").append(div);
		$("#autocompletable-list-user").html('');
		$("#participantes").val('');
		validarUsuariosSelected();		  
		  
	  }
  }else{
	  	div=`<div onclick="eliminarUsuario(this,${id},${id_participante})" id="user-list-id-${id}" 
			class="btn-outline-primary p-1 m-1 w-100 text-left id-usuario-reunion-${id_participante}" 
				  style="font-weight: 500; ">${nombres}-${proceso}</div> `;
				$("#list-usuarios").append(div);
				$("#autocompletable-list-user").html('');
				$("#participantes").val('');
				validarUsuariosSelected();	
  }
	*/
}

/*
sw_acciones indica si se inserta
*/
const  renderUsuarioFromTable=(id,nombres,proceso,id_participante=0)=>{
	
     id_prog =$("#id").val();
	
	if(id_prog!='0' && id_prog!=''){
	  //llama el servicio 
	  addParticiapante(id,id_prog)
	  .then(par=>{ 
		  if(par.ok){
			 renderUsuario(par.id_participante,par.nombres,par.proceso,par.id); 
			
	      }
	  })
	  .catch(e=>{
		  console.error(e)
	  })
   }else{
	   renderUsuario(id,nombres,proceso,0);

   }
   
	
	
   /*
	id_prog =$("#id").val();
	
	if(id_prog!='0' && id_prog!='' && sw_acciones){
	   //debe agregar
			addParticiapante(id,id_prog)
			.then(resp=>{

				if(resp.ok){
					div=`<div onclick="eliminarUsuario(this,${id},${resp.id})" 
					id="user-list-id-${id}" 
					class="btn-outline-primary p-1 m-1 w-100 text-left id-usuario-reunion-${id_user_reunion}" 
					  style="font-weight: 500; ">${nombres} (${proceso})</div> `;
					$("#list-usuarios").append(div);
					usuariosSelected.push(parseInt(id));
					$("#autocompletable-list-user").html('');
					$("#participantes").val('');
					validarUsuariosSelected();
				}else{
					Swal.fire("Error","No se pudo agregar el participante")
				}
			})
			.catch(e=>{
				console.error(e)
			})		   
		
	   	
	}else{
		div=`<div onclick="eliminarUsuario(this,${id},${id_user_reunion})" id="user-list-id-${id}" 
			class="btn-outline-primary p-1 m-1 w-100 text-left id-usuario-reunion-${id_user_reunion}" 
				  style="font-weight: 500; ">${nombres}-${proceso}</div> `;
				$("#list-usuarios").append(div);
				usuariosSelected.push(parseInt(id));
				$("#autocompletable-list-user").html('');
				$("#participantes").val('');
				validarUsuariosSelected();	
	}
	*/
}


const renderTableUsuarios =(data)=>{
	
	tabla =`<table class="table table-sm table-bordered table-striped table-hover">
				<thead class="table-primary">
					<tr>
						<th>Ident</th>
						<th>Nombres</th>
						<th>Cargo</th>
					</tr>
				</thead>
			<tbody>`
	
	data.forEach(usuario=>{
		
		tabla+=`<tr onclick="renderUsuarioFromTable(${usuario.id},'${usuario.nombres}','${usuario.proceso}',${usuario.id_participante})">
					<td>${usuario.id}</td>
					<td>${usuario.nombres+' '+usuario.apellidos}</td>
					<td>${usuario.proceso}</td>
				</tr>`
	})
	
	tabla+=`</tbody>
			</table>`
	
	$("#autocompletable-list-user").html(tabla);
}

const limpiarFormularioModal=()=>{
	
	$("#descargar_adjunto").text("")
	$("#vista_descargar_adjunto").hide();
	$("#vista_adjuntar_adjunto").show();
	
	$("#link_teans").val("NA")	
	$("#modal-reunion-progreso").hide();
	$("#btn-modal-reunion-retro").attr("disabled",true)
	$("#formularioReunion")[0].reset();   
	$("#list-procesos").html('');
	//$("#check_busqueda_user_procesos").hide();
	$("#cargar_user_procesos").attr("checked",true);
	$("#list-usuarios").html('');
	$("#list-objetivos li").remove();
	$("#color-modal").css("background-color","transparent");
	//$("#add-new-event").removeClass(UltimaClaseColorModal).addClass("btn-primary");
	form.classList.remove("was-validated");
	usuariosSelected=[];
    procesosSlected=[];
	renderProcesosSelect();
	emailParticipantes=[]
}

const validarProcesosCargados =()=>{
	sw=true;
	listPro = $("#list-procesos span").length;
	listObj = $("#list-objetivos li").length;
	listUser= $("#list-usuarios div").length;

	
	//objetivos son obligatorios
	if(listObj==0){
	   Swal.fire("Invalido","Debe indicar al menos un objetivo","warning"); 
	   sw=true;
	   return ;
	}
	
	return sw;
}


// Función para agregar un nuevo evento
function agregarEvento(evento) { 
  // Crear un nuevo objeto de evento
  var nuevoEvento = {
    title: evento.tema,
    start: evento.start,  // Puedes ajustar la fecha y hora según tus necesidades
    end: evento.end,
	id:evento.id,
	id_temp :evento.id_temp,
	tema:evento.tema,
	backgroundColor:evento.color,
	borderColor:evento.color  
    // Otras propiedades del evento
  };
  // Agregar el nuevo evento al calendario
  calendar.addEvent(nuevoEvento);
}


let eventosCargados = []; 


const listarEventosHistoria =()=>{
		data={
			fecha_inicial:$("#his_fecha_inicial").val(),
			fecha_final  :$("#his_fecha_final").val(),
			op:'cargar_eventos',
			link:'../models/ProgramacionReuniones.php',
			//para consultar historia ,
			tipo :$("#his_clase_reunion").val(),
			con_penientes :$("#his_con_pendientes").val()
		}	
	
}


const cargareventos =async  (fechaStart,fechaEnd,grid)=>{
	
 try{
		data={
			fechaStart,
			fechaEnd,
			grid,
			op:'cargar_eventos',
			link:'../models/ProgramacionReuniones.php',
		}

		const resp= await enviarPeticion(data);

		if(resp.length>0){
			 tb='';
			if(fechaStart=='' && fechaEnd==''){
			/*	
			  tb =`<table class="table table-sm table-bordered list-eventos-mes">
					<thead>
						<tr>
							<th></th>
							<th>Tema</th>
							<th>Fecha</th>
						</tr>
					</thead>
					<tbody>`;
				
				resp.forEach(evento=>{
				
				   tb+= `<tr onclick="cargarEventoPorId('${evento.id}')">
							<td class="text-center" ><i class="fa-solid fa-circle" style="color:${evento.color}"></i></td>
							<td>${evento.tema}</td>
							<td>${evento.fecha_reunion}<br><small class="text-rigth"><b>(${evento.hora_inicial.substr(0,5)})</b></small></td>
							<!--<td>			
							  <button  class="btn p-0 btn-sm btn-outline-danger btn-block btn-retroalimentar" >
								<i class="fa-solid fa-eye m-1"></i>
							  </button>
							</td> -->
						 </tr>`
					
				})
				
				tb+=`</tbody></table>`*/
					
					resp.forEach(evento=>{
						 evento.min_faltantes =parseInt(evento.min_faltantes)
						 texto  = 'Horas'  
						 tiempo = Math.round(evento.min_faltantes/60);// horas 
						
						 if(tiempo>24){
						    texto ='Dia'
							tiempo=Math.round(tiempo/24);
					      }else{
							  
							  if(tiempo<1){
								  texto='min'
								  tiempo= Math.round(tiempo/60);
							  }
						  }
						
						tb+=`<ul class="list-group list-group-sm ">
							  <li class="list-group-item d-flex justify-content-between align-items-start">
								<div class="ms-2 me-auto">
								  <div class="fw-bold">${evento.tema.substr(0,20)}...</div>
								  ${evento.fecha_reunion} ${evento.hora_inicial.substr(0,5)}
								</div>
								<span class="badge bg-danger rounded-pill">${tiempo} ${texto}</span>
							  </li>
							</ul>`							
					});

			   $("#eventos-calendar-view").html(tb);
			   return;
			 }
			
			
			 resp.forEach(evento=>{
				
				 if (!eventosCargados.includes(evento.id)) {
					   nuevoEvento = {
						title: evento.tema,
						start: evento.fecha_reunion+'T'+evento.hora_inicial,//Puedes ajustar la fecha y hora según tus necesidades
						end: evento.fecha_reunion+'T'+evento.hora_final,
						id:evento.id,
						id_temp :evento.id_temp,
						tema:evento.tema,
						color:evento.color,
						// Otras propiedades del evento
					  };
					agregarEvento(nuevoEvento);
					eventosCargados.push(evento.id);					 
				 }
			})  
		}	 
 }catch(e){
	 console.error(e)
 }

}

const eventoEnEjecucion =async ()=>{
	
	
	data={
		link 	:'../models/ProgramacionReuniones.php',
		op		:'evento_proceso',
	}
	resp=await enviarPeticion(data);
	
	
	if(resp.length>0){
		evento =resp[0];
		dif = ((evento.min_trasncurridos+evento.min_faltantes))>1 ? false:true;
		id= evento.id	
	//var eventos = calendar.getEvents();
	$("#tema-reuinon-proceso").text( evento.tema +' dirigida por '+ evento.capacitador);
	
		if(parseInt(evento.min_faltantes)>=0 || evento.estado=='F'){
		  // bloquearCamposModal(['gestionar-reunion']);
		   //muestro las opciones 

		}
		if(parseInt(evento.min_trasncurridos)>=0 && parseInt(evento.min_faltantes)<0){
			$("#div-evento-progreso").show();
			$("#modal-reunion-progreso").show();
		}else{
		   $("#div-evento-progreso").hide();
		   $("#modal-reunion-progreso").hide();
		   $("#tema-reuinon-proceso").text('')
		}
		
	}else{
	    $("#div-evento-progreso").hide();
	   $("#tema-reuinon-proceso").text('')
	}

}
eventoEnEjecucion();
setInterval(function(){
	eventoEnEjecucion();	
},5000)


const limpiarCamposInfoEvento =()=>{
	
	$("#info-modal-capacitador").val('');
	$("#info-modal-estado").val('');
	$("#info-modal-color").css("background-color","white");
	$("#info-modal-tema").val('');
	$("#info-modal-fecha").val('');
	$("#info-modal-hora-inicial").val('');
	$("#info-modal-hora-final").val('');
	$("#info-modal-oficina").val('');
	$("#info-modal-clase").val('');
	$("#info-modal-procesos").html('');
	$("#info-modal-objetivos").val('');
	$("#info-modal-descargar_adjunto").html("");
	$("#listaMisCompromisos").html("")
	$("#info-modal-participantes").html("")
}

const estadosObjetivos =[
	'<i class="fa-regular fa-face-sad-cry text-dark fa-2xl m-2 btn i-btn-estado-obj"></i>',
	'<i class="fa-regular fa-face-meh text-dark fa-2xl m-2 btn i-btn-estado-obj"></i>',
	'<i class="fa-regular fa-face-smile text-dark fa-2xl m-2 btn i-btn-estado-obj"></i>'
]

const RemoveRowCompromiso =(ob)=>{
	
    tabla =$(ob).parent().parent();
	tabla.remove();
}
//select-list-participantes-retro
 const clonarSelect =()=> {
      // Obtener el select original por su id
      let selectOriginal = document.getElementById('list-participantes-retro');
      // Clonar el select
      let selectClonado = selectOriginal.cloneNode(true);
      // Cambiar el id del select clonado (asegúrate de que sea único)
      AllSelectUsuario = document.querySelectorAll('.select-list-participantes-retro')
	  selectClonado.id = 'list-participantes-retro'+AllSelectUsuario.length+1;
	  selectClonado.disabled=false;
	  selectClonado.classList.add("select-list-participantes-retro")  
	  selectClonado.classList.add("form-no-disabled-retro")
      // Agregar el select clonado al documento
      //document.body.appendChild(selectClonado);
		return selectClonado.outerHTML;
}
 
 const resetTdCompromisos=(ob)=>{
	
	$(ob).parent().html(
	`
	<button onClick="cargarProximasReuniones(this)"  class="btn btn-outline-danger form-no-disabled-retro">
	<i class="fa fa-calendar-day"></i>
	</button>
	`);
	 $(objGeneral).parent().parent().find("td").eq(0).find("input").attr("disabled",false)
	 $(objGeneral).parent().parent().find("td").eq(1).find("select").attr("disabled",false)
}

 
 const seleccionarFecha=async (fecha,id)=>{
	 
	 let td=$(objGeneral).parent();
	 $(objGeneral).remove();
	 objGeneral=null
	 td.html(`<span  class="btn btn-sm">${fecha}</span>`);
	 
	 td.parent().find("td").eq(4).html(id)
	 
	 $("#modalProximasReuniones").modal("hide");
 }
 
 var objGeneral =null;
 
 const cargarProximasReuniones=async (ob)=>{
	 
	 compromiso =$(ob).parent().parent().find("td").eq(0).find("input").val();
	 respnsable =$(ob).parent().parent().find("td").eq(1).find("select").val();
	 
	 if(compromiso=='' || respnsable==''){
		 Swal.fire("Validacion","Debe seleccionar el compromiso y responsable ","warning")
	    return ;	
     }
	 
	 $("#modalProximasReuniones").modal("show");
	 objGeneral=ob;	 
	 
	 data={
		 link 	:'../models/ProgramacionReuniones.php',
		 op:'proximas',
		 tipo:$("#tipo").val()
	 }
	 
	 resp =await enviarPeticion(data);

	 
	let tb =`<table class="table table-sm table-hover table-striped">
			<thead>
			 <tr>
               <th>Fecha</th>
			   <th>Tema</th>
			   <th>Organizador</th>
			   <th></th>
			 </tr>
			</thead>
			<tbody>`;
	 
	 resp.forEach(reunion=>{
		 
		 tb+=`<tr onclick="seleccionarFecha('${reunion.fecha_reunion}','${reunion.id}')">
				<td><i class="fa-solid fa-circle" style="color:${reunion.color}"></i></td>
				<td>${reunion.fecha_reunion}( desde las ${reunion.hora_inicial.substr(0,5)} hasta ${reunion.hora_final.substr(0,5)})</td>
				<td>${reunion.tema}</td>
				<td>${reunion.organizador}</td>
			  </tr>`
	 })
	 
	 tb+=`</tbody></table>`
	 
	 $("#proximas-reuniones").html(tb);
 }
 
 const updateEstadoObjetivo =async (ob,e)=>{
	
	 try{
		inputCheck 	= $(ob);
		id 			= inputCheck.parent().parent().parent().find("td").eq(0).html();
		estado 		= inputCheck.val();
		id_nprog    = inputCheck.parent().parent().parent().find("td").eq(4).html();
		
		objetivo    = inputCheck.parent().parent().parent().find("td").eq(1).html();

		Swal.fire({
		  title: "Esta seguro que desea modificar el estado?",
		  text: "Una vez modificado , no podrá volver a cambiarlo!",
		  icon: "warning",
		  showCancelButton: true,
		  confirmButtonColor: "#3085d6",
		  cancelButtonColor: "#d33",
		  confirmButtonText: "Si!"
		}).then(async (result) => {
		  if (result.value) {
			 data={
				 id, 
				 estado, 
				 id_nprog ,
				 id_prog :$("#id").val(),
				 tipo	 :$("#tipo").val(),
				 objetivo,
				 link 	:'../models/ProgramacionReuniones.php',
				 op:'updateEstadoObj'
			 }
	
			 resp = await enviarPeticion(data);
		
		
			 if(!resp.ok){
			  e.preventDefault();
			  inputCheck.prop("checked",false)
				 return ;
		     }
			  /*
				 texo_explicativo=''
				if(obj.fecha_proxima_reunion=='NA'){
					texo_explicativo=`No fue reasignado <i class="fa-solid fa-circle-info m-1 text-primary" onclick="Swal.fire('Información','Esto sucede porque al momento de marcar el estado del objetivo, el sistema no encontró una reunión próxima del mismo tipo de la reunión actual','info')"></i>`
				 }  
				
			   tb+=`
					<td>Objetivo ${des_estado} <span class="alert alert-danger p-1"> <i class="fa-solid fa-circle-info m-1"></i>Pospuesto para el ${obj.fecha_proxima} de la reunion ${obj.tema_proxima}</span></td>
				<td>${obj.id_nprog}</td>`;			  
			  */
			  
			 inputCheck.parent().parent().find("input").attr("disabled",true);
			 des_estado='';
			 switch(estado){
				 case "1":
					 des_estado='no alcanzado'
				 break;
				 case "2":
					  des_estado='parcialmente alcanzado'
				 break;
				 case "3":
					  des_estado='alcanzado'
				 break;
		     }
			  
			 if(estado!='3'){
				 
				 if(resp.proximo_evento.length>0){
					item= resp.proximo_evento[0];
					 
						 if(item.fecha_reunion!=''){

							 inputCheck.parent().parent().parent().find("td").eq(3).html(`
								Objetivo ${des_estado} <span class="alert alert-danger p-1"> <i class="fa-solid fa-circle-info m-1"></i>Reasignado para el ${obj.fecha_reunion} de la reunion ${item.tema}</span>
							`);
							 inputCheck.parent().parent().parent().find("td").eq(4).html(item.id);
						  /* inputCheck.parent().parent().parent().find("td").eq(3).html(`
							<span class="alert alert-danger p-1"> <i class="fa-solid fa-circle-info m-1"></i>Pospuesto para el ${resp.proxima_reunion.fecha_reunion} de la reunion ${resp.proxima_reunion.tema}</span>`)*/
						  }  
					  }else{
							 texo_explicativo=`No fue reasignado <i class="fa-solid fa-circle-info m-1 text-primary" onclick="Swal.fire('Información','Esto sucede porque al momento de marcar el estado del objetivo, el sistema no encontró una reunión próxima del mismo tipo de la reunión actual','info')"></i>`
							 inputCheck.parent().parent().parent().find("td").eq(3).html(texo_explicativo);
						     inputCheck.parent().parent().parent().find("td").eq(4).html('');
					  }					 
					 
				 }else{
					  inputCheck.parent().parent().parent().find("td").eq(3).html(`<td>Objetivo ${des_estado}</td>`);
					  inputCheck.parent().parent().parent().find("td").eq(4).html('');
				 }
		     
			  
		  }else{
			  e.preventDefault();
			  inputCheck.prop("checked",false)
		  }
		});	 
		 
	 }catch(e){
		 console.error(e)
		 e.preventDefault();
		 inputCheck.prop("checked",false)
	 }

}
 
const dataListParticipantes =()=>{

	return  enviarPeticion({
		op:'cargar-participantes',
		link 		:'../models/ProgramacionReuniones.php',
		id:$("#id").val()
	});
}
 
 const eliminarCompromiso =(id,ob)=>{
	 
	 n_filas =$(".tabla-compromisos tbody tr").length;
	 

	 Swal.fire({
	  title: "Estas seguro que deseas eliminar este compromiso?",
	  text: "No podras recuperar esta información después!",
	  icon: "warning",
	  showCancelButton: true,
	  confirmButtonColor: "#3085d6",
	  cancelButtonColor: "#d33",
	  confirmButtonText: "Si!"
	}).then(async (result) => {
	  if (result.value) {
		  resp=await enviarPeticion({
			link 	:'../models/ProgramacionReuniones.php',
			op		:'eliminar_compromiso',
			id
		  });

		  if(resp.ok){
			
			 if(n_filas==1){
				 
			  tb= `<tr>
					<td><input type="text" class="form-control form-no-disabled-retro" placeholder="Descripcion del compromiso" ></td>
				<td>
				<select class="form-select form-no-disabled-retro select-list-participantes-retro" >
				<option value="">Seleccionar</option> `;
					 dataListParticipantes()
					 .then(resp=>{
						 resp.forEach(par=>{
							 tb+=`<option value="${par.id}">${par.nombres}</option>`; 
						 })
					 })
					 .catch(e=>{
						 console.error(e)
					 });
				tb+=`</select>
					</td>
						<td align="center" >
						  <button type="button"  onClick="cargarProximasReuniones(this)"  class="btn btn-outline-danger form-no-disabled-retro">
								<i class="fa-regular fa-calendar-check"></i>
						  </button>
						</td>
						<td align="center"><button type="button" class="btn btn-outline-primary form-no-disabled-retro" onClick="addRowCompromiso(this)"><i class="fa fa-plus-circle"></i></button></td>
						<td  align="center">
						<button type="button" onClick="guardarCompromiso(this)"  class="btn btn-outline-primary form-no-disabled-retro">
								<i class="fa-regular fa-floppy-disk"></i>
						</button>
						</td>
					</tr>
					`
				 
				  $(".tabla-compromisos tbody").html( tb);
	
			 }
	 	     $(ob).parent().parent().remove();
	      }else{
			  Swal.fire("Error","No se puedo eliminar el registro","error");
		  }
	  }
	});
 }

 //sw determina si ya pasaron 24 horas desde la realizacion de la reunion y bloquea los campos
 const cargarCompromisos =async (id,participantes,sw)=>{
	 
	$(".tabla-compromisos tbody tr").remove();
	try{
		 data={
			link 		:'../models/ProgramacionReuniones.php',
			op			:'list_compromisos', 
			id
		 }
	
		 const resp= await enviarPeticion(data);

		 compromisos   = resp.compromisos;
		 //participantes = resp.participantes;
		 disabled=''
		 if(!sw){
			disabled="disabled"
		 }
		 if(compromisos.length==0){
			tb=` <tr>
					<td>
						<input type="text"  ${disabled} class="form-control form-no-disabled-retro" placeholder="Descripcion del compromiso">
					</td>
				<td>
					<select  ${disabled} class="form-select form-no-disabled-retro select-list-participantes-retro" >
						<option value="">Seleccionar</option>
					`;
					  participantes.forEach(par=>{
						tb+=`<option value="${par.id_participante}">${par.nombres}</option>`;
					})				   
				tb+=`</select>
				</td>
				<td align="center" >
					<button type="button"  ${disabled} onClick="cargarProximasReuniones(this)"  class="btn btn-outline-danger form-no-disabled-retro">
						<i class="fa-regular fa-calendar-check"></i>
					</button>
				</td>
				<td align="center"><button  ${disabled} type="button" class="btn btn-outline-primary form-no-disabled-retro" onClick="addRowCompromiso(this)"><i class="fa fa-plus-circle"></i></button></td>
				<td style="display: none"></td>
				<td  align="center">
				 <button type="button"  ${disabled} onClick="guardarCompromiso(this)"  class="btn btn-outline-primary form-no-disabled-retro">
					<i class="fa-regular fa-floppy-disk"></i>
				</button>
			   </td>
			</tr>
			`;
	
			$(".tabla-compromisos tbody").html(tb);
			return ;
	     }
		
		 tr='';
		 compromisos.forEach(item=>{
		 	sw_delete=''
			 if($.trim(item.estado)==''){
			   sw_delete ="disabled";	
		     }
			 
			 tr+=`
				<tr>
				<td><input type="text"  ${disabled} class="form-control form-no-disabled-retro" value="${item.compromiso}" disabled ></td>
				<td>
					<select  ${disabled} class="form-select form-no-disabled-retro select-list-participantes-retro"  disabled>`;
			 		 tr+=`<option value="">Seleccionar</option>`
					 participantes.forEach(par=>{
						 selected=''
						 if(par.id_participante==item.responsable){ 
						   selected ='selected';	
					     }
						 tr+=`<option value="${par.id_participante}" ${selected} >${par.nombres}</option>`
					 })
			 
			 tr+=`	</select>
				</td>
				<td align="center" >
					<span class="btn btn-sm">${item.fecha_entrega}</span>
				</td>
				<td align="center">
					<button  ${disabled} type="button" class="btn btn-outline-primary form-no-disabled-retro" onClick="addRowCompromiso(this)">
						<i class="fa fa-plus-circle"></i>
					</button>
				</td>
				<td style="display: none">${item.id_prog_destino}</td>
				<td  align="center">
					<button  ${disabled} type="button" ${sw_delete} onClick="eliminarCompromiso(${item.id},this)"  class="btn btn-outline-danger form-no-disabled-retro">
						<i class="fa-regular fa-trash-can"></i>
					</button>
				</td>
			</tr>`
		  	 
		 });

		$(".tabla-compromisos tbody").prepend(tr)
		
	}catch(e){
		console.error(e)
	}	
 }
 
 const updateEstadoCompromiso=async(ob,id_compromiso)=>{
	
	 
	 	Swal.fire({
		  title: "Esta seguro que desea modificar el estado?",
		  text: "Una vez modificado , no podrá volver a cambiarlo!",
		  icon: "warning",
		  showCancelButton: true,
		  confirmButtonColor: "#3085d6",
		  cancelButtonColor: "#d33",
		  confirmButtonText: "Si!"
		}).then(async (result) => {
		  if (result.value) {
			  
			  try{
				 const resp = await enviarPeticion({
					op		:'update_estado_compromiso',
					link	:'../models/ProgramacionReuniones.php',
					id_compromiso ,
					estado :$(ob).val()
				 });

				 if(!resp.ok){
					 Swal.fire("Error","No se puedo actualizar el estado","error")
					 $(ob).val('');
					 return ;
				 }
				 $(ob).attr("disabled",true); 
			  }catch(e){
				  console.error(e)
			  }

		  }else{
			   $(ob).val('');
		  }
	   })
 }
 //sw determina si el compromiso se puede cambiar
 //sw lo determina si  la reunion esta ejecutandose o ya paso sw =true hasta 24 hora 
 const cargarCompromisosEntradas =async (id,sw)=>{
	 
	$("#listado-compromisos-reasignados").html('');
	data={
		op		:'s_compromisos_entradas',
		link	:'../models/ProgramacionReuniones.php',
		id_prog	:id
	} 
	resp =await enviarPeticion(data);
	
	tb =`<table class="table table-sm table-striped table-hover">
			<thead>
				<th>Compromiso</th>
				<th>Fecha entrega</th>
				<th>Responsable</th>
				<th>Tema reunion origen</th>
				<th>Fecha reunion de origen</th>
				<th></th>
			</thead>
		 <tbody>`
	
	 if(resp.length==0){
		  $("#listado-compromisos-reasignados").html(`
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                No se asignaron compromisor para cumplir en esta reunión!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
		`);
	 }
	    
		 resp.forEach(item=>{
			 
			
			 tb+=`<tr>
					<td>${item.compromiso}</td>
					<td>${item.fecha_entrega}</td>
					<td>${item.responsable}</td>
					<td>${item.tema_origen}</td>
					<td>${item.fecha_origen}</td>`;

			 if($.trim(item.estado)!='' && sw){
				 tb+=`<td> 
						<select class="form-select form-no-disabled-compromiso" disabled>
						 <option value="${item.estado}">${item.des_estado}</option>
					    </select>
					 </td>`
			 }else{
				 	tb+=`<td> 
						<select class="form-select form-no-disabled-compromiso" onchange="updateEstadoCompromiso(this,${item.id_compromiso})">
						 	<option value="">Sin definir</option>
							<option value="N">No</option>
							<option value="S">Si</option>
					    </select>
					 </td>`
			 }	

			 tb+=`</tr>`			 
			 
		 })
		 
		 tb+=`</tbody>
			</table>`
		 
		 $("#listado-compromisos-reasignados").html(tb);
    
 }
 
const guardarCompromiso=async (ob)=>{
	
	try{

		datosSend ={};
		td             = $(ob).parent();
		tr             = td.parent();
		btnGuardarComp = $(ob);
		
		compromiso 		= tr.find("td").eq(0).find("input").val()
		responsable		= tr.find("td").eq(1).find("select option:selected").val()
		fecha_entrega   = $.trim(tr.find("td").eq(2).find("span").text())
		idProgDestino    =$.trim(tr.find("td").eq(4).html())
		
		if(compromiso!='' && responsable!='' && fecha_entrega!='' && idProgDestino!=''){
			datosSend={
				compromiso,
				responsable,
				fecha_entrega,
				idProgDestino,
				idProgOrigen:$("#id").val(),
				link 		:'../models/ProgramacionReuniones.php',
				op			:'insert_compromisos',
			}	
			
	
			const resp =await enviarPeticion(datosSend);
		
			if(!resp.ok){
			   Swal.fire("Error","No se puedo guardar el registro!","error");
				return ;
			}

			btnGuardarComp.remove();

			tr.each(function(){
				$(this).find("input,select").attr("disabled",true)
			})	

			td.append(`
				<button type="button" onClick="eliminarCompromiso(${resp.id},this)"  class="btn btn-outline-danger form-no-disabled-retro">
					<i class="fa-regular fa-trash-can"></i>
				</button>
			`);	
			Swal.fire("Ok","Se guardo correctamente el registro!","success");
		
		   n_filas =$(".tabla-compromisos tbody tr").length;
			 
		  /* if(n_filas==1){

			tb+=`<tr>
					<td><input type="text" class="form-control form-no-disabled-retro" placeholder="Descripcion del compromiso" ></td>
				   <td>`;
			   
			dataListParticipantes()
			.then(resp=>{
				resp.forEach(par=>{
					tb+=`<option value="${par.id}">${par.nombres}</option>`; 
				})
			})
			.catch(e=>{
				console.error(e)
			});
		
		
		$(".tabla-compromisos tbody").append(tb);
	  }*/
			
	}else{Swal.fire("Alerta","No se llenaron todos los campos obligatorios","warning")}
	
  }catch(e){console.error(e)}	 
}

const addRowCompromiso=async (ob)=>{
	
 /* tabla =$(ob).parent().parent().parent();	
	
  tabla.append(
  	`<tr>
		<td><input type="text" class="form-control form-no-disabled-retro" placeholder="Descripcion del compromiso" ></td>
		<td>${clonarSelect()}</td>
		<td align="center" >
		  <button type="button"  onClick="cargarProximasReuniones(this)"  class="btn btn-outline-danger form-no-disabled-retro">
				<i class="fa-regular fa-calendar-check"></i>
		  </button>
		</td>
		<td align="center"><button type="button" class="btn  btn-outline-danger form-no-disabled-retro" onClick="RemoveRowCompromiso(this)"><i class="fa-solid fa-minus"></i></button></td>
		<td style="display:none"></td>
		<td  align="center">
		<button type="button" onClick="guardarCompromiso(this)"  class="btn btn-outline-primary form-no-disabled-retro">
				<i class="fa-regular fa-floppy-disk"></i>
		</button>
		</td>
	</tr>
	`
  );*/
	
	data={
		op:'cargar-participantes',
		link 		:'../models/ProgramacionReuniones.php',
		id:$("#id").val()
	}
	resp =await enviarPeticion(data);
	
	tb=` <tr>
			<td>
				<input type="text" class="form-control form-no-disabled-retro" placeholder="Descripcion del compromiso">
			</td>
		<td>
			<select class="form-select form-no-disabled-retro select-list-participantes-retro" >
				<option value="">Seleccionar</option>
			`;
			  resp.forEach(par=>{
				tb+=`<option value="${par.id}">${par.nombres}</option>`;
			})				   
		tb+=`</select>
		</td>
		<td align="center" >
			<button type="button" onClick="cargarProximasReuniones(this)"  class="btn btn-outline-danger form-no-disabled-retro">
				<i class="fa-regular fa-calendar-check"></i>
			</button>
		</td>
		<td align="center"><button type="button" class="btn btn-outline-primary form-no-disabled-retro" onClick="addRowCompromiso(this)"><i class="fa fa-plus-circle"></i></button></td>
		<td style="display: none"></td>
		<td  align="center">
		 <button type="button" onClick="guardarCompromiso(this)"  class="btn btn-outline-primary form-no-disabled-retro">
			<i class="fa-regular fa-floppy-disk"></i>
		</button>
	   </td>
	</tr>
	`;	
	$(".tabla-compromisos tbody").append(tb)
	
  //$(tabla).find("td").eq(1).find("select").attr("disabled",false)
	//$(".select-list-participantes-retro").select2();
}
const  descargarAdjunto =(btn)=>{

	const archivo=$(btn).text();	

	if(archivo!=''){
		const a = document.createElement('a');

		a.download 	= 'https://app.pwmultiroma.com/web/reuniones/'+archivo;
		a.target 	= '_blank';
		a.href		= 'https://app.pwmultiroma.com/web/reuniones/'+archivo;
		a.click();	
	
	}

}
/*
id id de la reunion tabla t_hum_prog_reuniones
*/
const cargarEventoPorId =async(id)=>{
	
	limpiarCamposInfoEvento();
	limpiarFormularioModal();
	$('#btn-modal-reunion-crear').trigger('click');
	
	data={
		link 	:'../models/ProgramacionReuniones.php',
		op		:'cargar_evento_id',
		id
	}
	resp = await enviarPeticion(data);
	data = resp.data_general;
	console.log(data)
	participantes 	= resp.participantes;
	objetivos 		= resp.objetivos;
	procesos		= resp.procesos;
	swAcciones  	=true;
	
	if(resp.length==0){
	   bloquearCamposModal(true,[]);
	   return ;
	}
	
	const evento=data[0];
	id				=evento.id;
	capacitador		=evento.capacitador;
	tema			=evento.tema;
	estado			=evento.estado;
	color			=evento.color;
	fecha_reunion	=evento.fecha_reunion;
	hora_inicial	=evento.hora_inicial.substr(0,8);
	hora_final		=evento.hora_final.substr(0,8);
	tipo			=evento.tipo;
	oficina			=evento.oficina;
	id_temp			=evento.id_temp;
	link_teans      =evento.link_teans;
	clase_reunion   =evento.clase_reunion
	condicion		=evento.condicion=='I' ? 'IMPREVISTO':'PROGRAMADA'
	virtual			=evento.link_teans =='NA'?'N':'S'
	archivo_adjunto =evento.archivo
	eliminarProcesosGuardados =true;
	swAcciones=true //controla si se pueden eliminar objetivos y participantes despues de haber empezado la reunion
	ClasesExcluir =['.btn-retroalimentar','.form-no-disabled-retro','.delete-reunion','.alert-dismissible','.form-no-disabled-compromiso','.btn-descargar-adjunto'] 
	GestionarPendientes=true;
	//el evento ya paso o esta en proceso
	if(evento.horas_faltantes<=0 ){
		//valido si ya pasaron 24 desde que inicio 
		if(evento.horas_faltantes<=(-24*60)){
		    //no permitir hacer la gestion
			ClasesExcluir=['.form-no-disabled-compromiso','.nav-link','.btn-descargar-adjunto'];
			GestionarPendientes=false;
		}else{
			ClasesExcluir.push('.nav-link','.btn-descargar-adjunto')
		}
		eliminarProcesosGuardados=false;
	}else{
		
		//aun se puede modificar 
		ClasesExcluir=['.form-no-disabled','.btn-guardar-reunion','.nav-link','.delete-reunion','.alert-dismissible','.form-no-disabled-compromiso'];
		GestionarPendientes=false;
	}

	//valido si ya pasaron 24 horas 
	//propietario 
	if(evento.es_propietario=='N'){ 
	    $("#info-modal-capacitador").val(capacitador);
		$("#info-modal-tema").text(tema);
		$("#info-modal-estado").val((estado) =='A'?  'Activo':'Finalizado');
		$("#info-modal-color").css("color",color);
		$("#info-modal-fecha").val(fecha_reunion);
		$("#info-modal-hora-inicial").val(hora_inicial);
		$("#info-modal-hora-final").val(hora_final);
		$("#info-modal-oficina").val(oficina);							   
		$("#info-modal-clase").val(clase_reunion);
		$("#info-modal-condicion").val(condicion);
		$("#info-modal-link-teans").text(link_teans);
		$("#info-modal-descargar_adjunto").text(archivo_adjunto)
		inforPar='';
		infoObjetivos=''
		infoProceso=''
		if(participantes.length>0){
			
			participantes.forEach(par=>{
				inforPar+=`<li class="list-group-item">${par.nombres}</li>`
			});
			$("#info-modal-participantes").html(inforPar);
		}else{
			$("#info-modal-participantes").html(`<li class="list-group-item">Todos</li>`);
		}	
		if(objetivos.length>0){
			objetivos.forEach(obj=>{
				infoObjetivos+=`<li class="list-group-item">${obj.objetivo}</li>`	
			})
			
			$("#info-modal-objetivos").html(infoObjetivos);
		}
		//procesos
		if(procesos.length>0){
			procesos.forEach(pro=>{ 
				infoProceso+=`<li class="list-group-item">${pro.des_proceso}</li>`	
			})
			$("#info-modal-procesos").html(infoProceso);
		}else{
			$("#info-modal-procesos").html(`<li class="list-group-item">Todos</li>`);
		}	
	    listaMisCompromisos ='';
	    enviarPeticion({
				op		:'s_compromisos_entradas',
				link	:'../models/ProgramacionReuniones.php',
				id_prog	:id
		}).then(resp=>{
			
			if(resp.length>0){
				resp.forEach(item=>{

					if(item.id_responsable == $("#UsrId").val()){
					   listaMisCompromisos+=`<li class="list-group-item"><b>${item.compromiso}</b></li>`
					}

				})
				$("#listaMisCompromisos").html(listaMisCompromisos)    
			}else{
				$("#listaMisCompromisos").html(`<li class="list-group-item">No tienes compromisos en esta reunion</li>`)
			}
		})
		.catch(e=>{
			console.log(e)
			$("#listaMisCompromisos").html('Error al cargar los datos ')
		})
		
		
	    $('#ModalViewReunion').modal('show');	
	 }else{
			$("#id").val(id);
			$("#id_temp").val(id_temp);
			$("#fecha_reunion").val(fecha_reunion);
			$("#tema").val(tema);
		 	$("#condicion").val(condicion);
			$("#hora_inicial").val(hora_inicial);
			$("#hora_final").val(hora_final);
			$("#tipo").val(clase_reunion);
			$("#oficina").val(oficina);
		    $("#virtual").val(virtual);
		    $("#link_teans").val(link_teans);
		 	$("#color-modal").css("background-color",color);
		 	
		    if(archivo_adjunto!=''){
			   	$("#vista_descargar_adjunto").show()
				$("#descargar_adjunto")
				.text(archivo_adjunto)
				$("#vista_adjuntar_adjunto").hide();
			}else{
				$("#vista_descargar_adjunto").hide()
				$("#descargar_adjunto")
				.text(archivo_adjunto)
				$("#vista_adjuntar_adjunto").show();
			}
		 
		 
			if(participantes.length>0){

				participantes.forEach(par=>{
					renderUsuario(par.id_participante,par.nombres,par.proceso,par.id);
				}) 
			}

			if(objetivos.length>0){
				
				tb=`<table class="table table-sm table-hover tabla-objetivos-reunion" style="width=50%">
						<thead>
						  <th></th>
						  <th></th>
						  <th></th>
						  <th></th>
						</thead>
					`
	
				objetivos.forEach((obj,idx)=>{
					
					 addObjetivoList(obj.objetivo,obj.id,false,obj.cumplio);
					
					 let check_input_1,check_input_2,check_input_3; 
					 let claseEdicon ="form-no-disabled-retro";
					 des_estado='Sin asignar';
					
					 switch(obj.cumplio){
								case "1" : check_input_1 ="checked"; des_estado ='No alcanzado';  break;
								case "2" : check_input_2 ="checked"; des_estado ='Parcialmente alcanzado';  break;
								case "3" : check_input_3 ="checked"; des_estado ='Alcanzado';  break;
					 }
					
			
					if(obj.cumplio>0 || !GestionarPendientes){
					   claseEdicon="";
					}
					
						 tb +=`<tr>
								 <td style="display:none">${obj.id}</td>
								 <td>${obj.objetivo}</td>
								<td>
							<div class="btn-group border-0" role="group" aria-label="Basic radio toggle button group">`;

						  tb+=`
							  <input type="radio" ${check_input_1} 
									 
									 class="btn-check ${claseEdicon} m-1 border-0" 
									 id="btnradio1${idx}"
									 name="btnradio${idx}"
									 autocomplete="off" 
								     value="1"
									 onchange="updateEstadoObjetivo(this,event)"
								>
							  <label class="btn btn-outline-danger m-1 border-0 p-2" for="btnradio1${idx}"><i class="fa-regular fa-face-sad-cry fa-2xl"></i></label>`;
						  idFila =idx +1;

						  tb+=`
								<input type="radio" ${check_input_2} 
									    class="btn-check ${claseEdicon} m-1   border-0" 
 										id="btnradio2${idx}"
										name="btnradio${idx}"
										autocomplete="off" 
										value="2"
										onchange="updateEstadoObjetivo(this,event)"
								>
								<label class="btn btn-outline-warning m-1 border-0 p-2" for="btnradio2${idx}"><i class="fa-regular fa-face-meh fa-2xl"></i></label>
							 `;

						 tb+=`
							  <input type="radio" ${check_input_3}
									class="btn-check ${claseEdicon} m-1   border-0" 
									id="btnradio3${idx}"
									name="btnradio${idx}"
									autocomplete="off" 
									value="3"
									onchange="updateEstadoObjetivo(this,event)"
								>
							   <label class="btn btn-outline-success m-1 border-0 p-2" for="btnradio3${idx}"><i class="fa-regular fa-face-grin-hearts fa-2xl"></i></label>
							</div>
						  </td>`;
						 //pos 3

					    obj.id_nprog=$.trim(obj.id_nprog);	 
						 
					   if(obj.id_nprog!='0' && obj.id_nprog!=''){
						   texo_explicativo=''
						  if(obj.fecha_proxima_reunion=='NA'){
							 texo_explicativo=`No fue reasignado <i class="fa-solid fa-circle-info m-1 text-primary" onclick="Swal.fire('Información','Esto sucede porque al momento de marcar el estado del objetivo, el sistema no encontró una reunión próxima del mismo tipo de la reunión actual','info')"></i>`
						  }  
						   
						 tb+=`
						  <td>Objetivo ${des_estado} <span class="alert alert-danger p-1"> <i class="fa-solid fa-circle-info m-1"></i>Reasignado para el ${obj.fecha_proxima} de la reunion ${obj.tema_proxima}</span></td>
						  <td>${obj.id_nprog}</td>`;
					   }else{
						   tb+=`<td>Estado ${des_estado}  </td>`
					   }
						 //pos 4
					     tb+=`<td></td>`
						 //pos 5
						
					   tb+=`</tr>`
					  
					});
					tb+=`</table>`;
			
				$("#nav-objetivos-reunion").html(tb);
			}

			if(procesos.length>0){

			   procesos.forEach(proceso=>{
				  renderProcesos(proceso.id_proceso,proceso.des_proceso);
			   }) 
			} 

		 renderProcesosSelect();

		//carga los compromisos generados en la reunion 
		  cargarCompromisos(id,participantes,GestionarPendientes);

		  cargarCompromisosEntradas(id,GestionarPendientes);
		 $('#ModalAddReunion').modal('show');
		 bloquearCamposModal(true,ClasesExcluir);
	 }

}

const actualizarFechaReunion =async (fecha,id,info)=>{
	
	try{
		data={
			link 	:'../models/ProgramacionReuniones.php',
			op		:'update_fecha_reunion',
			id,
			fecha
		}

		resp =await enviarPeticion(data);
		
		if(!resp.ok){
		   info.revert();
			return ;
		}		
	}catch(e){
		console.error(e)
		info.revert();
	}
}

const eliminarEvento=async (id)=>{
	data={
		link 	:'../models/ProgramacionReuniones.php',
		op		:'D',
		id,
	}
	resp =await enviarPeticion(data);
	
	if(resp.ok){
	    limpiarFormularioModal();
		limpiarCamposInfoEvento();
	    $('#ModalAddReunion').modal('hide');
	}else{
		Swal.fire("Error","No fue posible eliminar el registro","error")
	}
}

const listarCompromisos =async (id)=>{
	
	data={
		link 	:'../models/ProgramacionReuniones.php',
		op		:'S_CUMPLIMIENTO',
	    id,
	}
	resp = await enviarPeticion(data);
	
	if(resp.ok){
				
	}
	
}

const renderCalendar =()=>{
   eventosCargados=[];

   calendar = new FullCalendar.Calendar(calendarEl, {
      headerToolbar: {
        left: 'prev,next ,today',
        center: 'title',
        right: 'multiMonthYear,dayGridMonth,timeGridWeek,listWeek'
      },
	  themeSystem: 'bootstrap',
      initialView: 'dayGridMonth',
      editable: true,
      selectable: true,
      dayMaxEvents: true, // allow "more" link when too many events
	  initialDate: today.toISOString().split('T')[0],
	  views: {
         timeGridWeek: {
            slotLabelFormat: {
               hour: 'numeric',
               minute: '2-digit',
               omitZeroMinute: false,
               meridiem: 'short'
            }
         }
      },
      // multiMonthMaxColumns: 1, // guarantee single column
      // showNonCurrentDates: true,
      // fixedWeekCount: false,
      // businessHours: true,
      // weekends: false,
      droppable: true, // this allows things to be dropped onto the calendar
 	 /* validRange: {
         start: today.toISOString().split('T')[0] // Formato YYYY-MM-DD
      },*/
      drop: function(info) {
		   
			try{
				
				 limpiarFormularioModal();
				 let fecha 		= obtenerFechaFormateada(info.date)
				 let tema 		= info.draggedEl.innerText;	  
				 let ClaseId 	= obtenerIdEventTemp(  info.draggedEl.classList ) ;
				 let IdUnico	= ClaseId.split("-").pop();
				
				  validarFechaActual(fecha)
				  .then(resp=>{
					 
					  if(!resp.valida){
						  Swal.fire("Error","No se puede asignar reuniones a dias pasados","warning");
			
						   renderCalendar();
							mesActual = (today.getMonth() + 1).toString().padStart(2, '0'); // Obtener el mes actual y asegurar que tenga dos dígitos
							anoActual = today.getFullYear(); // Obtener el año actual
							//cargareventos();   
						 
						  return false;
					   }
					  	
					   $("#ModalAddReunion").modal("show");
					   $("#tema").val(tema);
					   $("#id_temp").val( IdUnico);
					   $("#fecha_reunion").val(fecha);
					})
					 .catch(e=>{
						console.error(e)
					})
			}catch(e){
				console.error(e)
			}
		  
      },
	  /*accion al hacer clic sobre la celda*/
 	  dateClick: async function (info) {
		
	   if(info.view.type=="timeGridWeek"){
		 return; 
	   }
		$('#btn-modal-reunion-crear').trigger('click');  
		
		limpiarFormularioModal();//limpia los campos del modal 
		limpiarCamposInfoEvento();
		const fechaClic = info.date;
		fecha =obtenerFechaFormateada(fechaClic)
		idUnico =Date.now();
		//const fechaValida = await validarFechaActual();
		validarFechaActual(fecha)
		.then(resp=>{
			//bloquearCamposModal(!resp.valida)
			if(resp.valida){
				
				if(resp.actual){
				  $("#condicion").val("IMPREVISTA"); 
				}else{
				  $("#condicion").val("PROGRAMADA"); 
				}
				
				$("#id").val(0);
				$("#id_temp").val(idUnico);
				$("#fecha_reunion").val( fecha)
				$('#ModalAddReunion').modal('show');
			}
		})
		.catch(err=>{
			console.error(err)
		}) 
      },
	  /* accion al hacer clic sobre el evento*/
	 eventClick: function (info) { 
		 
		 limpiarFormularioModal();
		 cargarEventoPorId(info.event.id);
	  },
	  eventDrop: function(info) {
		   var eventId = info.event.id;
		  currentStart = info.event.start;
		  currentStart = obtenerFechaFormateada(currentStart)
		  
		  
		  validarFechaActual(currentStart)
			.then(resp=>{
			  if(resp.valida){
			  	actualizarFechaReunion(currentStart,eventId,info)
			  }else{
				  info.revert();
			  }
			}).catch(e=>{
				console.error(e)
			});
	      
		  
	  },
	  datesSet: function (dateInfo) {

            if (dateInfo.view.type === 'timeGridWeek') {
              return ;  
            }
		 cargareventos(obtenerFechaFormateada(dateInfo.start),obtenerFechaFormateada(dateInfo.end), dateInfo.view.type);
	  },
	  locale: 'es',
      events: [ ],

    });

    calendar.render();	
	$(".fc-multiMonthYear-button").addClass("btn btn-sm btn-otuline-primary")
}

function copiarAlPortapapeles(texto) {
    // Crea un elemento de texto temporal
    const elementoTemporal = document.getElementById('link_teans');
    elementoTemporal.value.select();
    document.execCommand('copy');
}


const obtenerTokenApiGrph=()=>{
	
	$("input,button").attr("disabled",true)

	const clientId = '3696b4f0-8ffe-45f8-a436-5b894a50c15b';
	const client_credential = 'asG8Q~PXRLc4S_-NtFJqfWNOgUFozygQE1ln_aEP';
	const redirectUri = 'https://www.pwmultiroma.com/adg/views/obtenerTokenApiGraph.php'; 
	const scopes = ['openid', 'profile', 'User.Read', 'OnlineMeetings.ReadWrite','Calendars.ReadWrite']; 
	const authorizationUrl = `https://login.microsoftonline.com/common/oauth2/v2.0/authorize?client_id=${clientId}&client_credential=${client_credential}&response_type=token&redirect_uri=${encodeURIComponent(redirectUri)}&scope=${encodeURIComponent(scopes.join(' '))}`;

	// Abre la ventana emergente
	const ventanaEmergente = window.open(authorizationUrl, '_blank', 'width=400, height=400');

	// Espera a que la ventana se cierre
	const interval = setInterval(() => {
     if (ventanaEmergente.closed) {
		 fechaActual=new Date();
         clearInterval(interval);
		 $("input,button").attr("disabled",false)
         // Recupera el token de la URL de la ventana emergente
         const token  = obtenerTokenDesdeURL(ventanaEmergente.location.href);
         const expira = (fechaActual.getTime()+(3600 * 1000))
		guardarStorage({
			token,
			expira,
			actual:new Date()
		},'datosApi');
    }
}, 1000);

}


function obtenerTokenDesdeURL(url) {
    const tokenRegex = /access_token=(.*?)&/;
    const matches = url.match(tokenRegex);
    return matches && matches[1] ? matches[1] : null;
}

const validarObtenerToken =async ()=>{
	const fechaActual = new Date();
	const datosApi    = await  getStorage('datosApi');
	
	if(datosApi){
			
	   if (!isNaN(datosApi.expira)) {
		   console.log({
			   actual:fechaActual.getTime(),
			   api:datosApi.expira
		   })
		   if(fechaActual.getTime() > datosApi.expira ){ console.log("abre")
			  obtenerTokenApiGrph();
			   return ;
		  }
		   return ;
	   }
		obtenerTokenApiGrph();
	  return ;
	}

	 obtenerTokenApiGrph()
}
const crearEventoCalendarioTeans =async (onlineMeetingUrl,emails)=>{
	
	const graphApiUrl = `https://graph.microsoft.com/v1.0/me/events`;
	const datosApi    = getStorage('datosApi');
	const accessToken = datosApi.token;
	
	
	const fechaInput = document.getElementById('fecha_reunion').value;
	const horaInicio = document.getElementById('hora_inicial').value;
	const horaFin = document.getElementById('hora_final').value;
	
	const [dia, mes, anio] = fechaInput.split('-');
	// Crea la nueva fecha en formato "2024-02-02"
	const NuevafechaInput = `${anio}-${mes}-${dia}`;	
	
	fechaHoraInicial =NuevafechaInput+"T"+horaInicio+":00.2444915-05:00";
	fechaHoraFinal   =NuevafechaInput+"T"+horaFin+":00.2444915-05:00"

	//fechaHoraInicial = NuevafechaInput+"T"+horaInicio;
	//fechaHoraFinal   = NuevafechaInput+"T"+horaFin;

	// Detalles de la reunión con enlace de reunión de Teams
	const reunionDetails = {
	  subject: $("#tema").val(),
	  start: {
		dateTime: fechaHoraInicial, // Reemplaza con la fecha y hora de inicio deseada
		timeZone: 'UTC', // Ajusta la zona horaria según sea necesario
	  },
	  end: {
		dateTime: fechaHoraFinal, // Reemplaza con la fecha y hora de finalización deseada
		timeZone: 'UTC', // Ajusta la zona horaria según sea necesario
	  },
	  location: {
		displayName: 'Virtual y presencial',
	  },
	  onlineMeetingUrl: onlineMeetingUrl, // Reemplaza con el enlace de la reunión de Teams
	  isOnlineMeeting: true
	};
	
	if(emails.length>0){
		reunionDetails.attendees= emails;
	}
 
// Crea el evento en el calendario
await fetch(graphApiUrl, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    Authorization: `Bearer ${accessToken}`, // Asegúrate de incluir el token de acceso
  },
  body: JSON.stringify(reunionDetails),
})
  .then(response => response.json())
  .then(data => {
	 	
  })
  .catch(error => {
    console.error('Error al crear el evento:', error);
  });

}

const crearReuionTeans=async (emails)=>{
	
	const datosApi    = getStorage('datosApi');
	const accessToken = datosApi.token;
	const graphApiUrl = `https://graph.microsoft.com/v1.0/me/onlineMeetings`;

	// Obtén los valores de los campos de entrada
	const fechaInput = document.getElementById('fecha_reunion').value;
	const horaInicio = document.getElementById('hora_inicial').value;
	const horaFin = document.getElementById('hora_final').value;
	
	const [dia, mes, anio] = fechaInput.split('-');
	// Crea la nueva fecha en formato "2024-02-02"
	const NuevafechaInput = `${anio}-${mes}-${dia}`;	
	
	fechaHoraInicial =NuevafechaInput+"T"+horaInicio+":00.2444915-05:00";
	fechaHoraFinal   =NuevafechaInput+"T"+horaFin+":00.2444915-05:00"
	
	objTeans={
		"startDateTime": fechaHoraInicial, // Reemplaza con la fecha y hora de inicio deseada
		"endDateTime": fechaHoraFinal,   // Reemplaza con la fecha y hora de finalización deseada
		subject: $("#tema").val(),
	}

  try {

	await fetch(graphApiUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Authorization': `Bearer ${accessToken}`
			},
		   body: JSON.stringify(objTeans)
	  })
	  .then(response => response.json())
	  .then( async (data) => { 
		
			const reunionURL = data.joinWebUrl;
			$("#link_teans").val(reunionURL);
			await crearEventoCalendarioTeans(reunionURL,emails);
	  })
	  .catch(error => {
			console.error('Error al obtener detalles de la reunión:', error);
			if (error.response) {
				console.error('Respuesta del servidor:', error.response);
			}
	  });	  

  }catch(e){
	  console.error(e)
  }	
	
	
}

const obtenerEmailsParticipantes=()=>{
	
	return enviarPeticion({
		link :'../models/ProgramacionReuniones.php',
		op   :'obtenerEmails',
		usuarios:usuariosSelected
	})
	
}


function NombreFichero(fic) {
  fic = fic.split('\\');
  return fic[fic.length-1];
}



var form,listobjetivos,btnGuardar,today,containerEl,calendarEl,Draggable;

$(function (){
	 validarObtenerToken();
	 form  			= document.getElementById('formularioReunion');
	 form2  		= document.getElementById('formularioRetro');
	 formHis		= document.getElementById('formularioHis');
	 listobjetivos 	= document.getElementById('list-objetivos');
	 btnGuardar 	= document.getElementById('guardar');
	 btnConsultarHis= document.getElementById('consultar_historia');
	 today 			= new Date();
    /* initialize the calendar
     -----------------------------------------------------------------*/
    //Date for the calendar events (dummy data)

    var d    = today.getDate(),
        m    = today.getMonth(),
        y    = today.getFullYear()
	
    //var Calendar = FullCalendar.Calendar;
    Draggable = FullCalendar.Draggable;

    containerEl = document.getElementById('external-events');
    calendarEl  = document.getElementById('calendar');

	renderCalendar();
	
	listarTipos('');
	
	listarOficinas('../models/Usuarios.php')
	.then(oficinas=>{ 
	   p=` <option value="0">Todas</option>`;
		oficinas.forEach(oficina=>{
			p+=`<option value="${oficina.OFICINA_VENTAS}">${oficina.DESCRIPCION}</option>`;
		})
		$("#oficina").html(p);
	})
	.catch(err=>{
		console.error(err)
	})

	renderProcesosSelect();
	
	$("#limpiar_datos_usuarios").click(function(){
		$("#list-usuarios div").remove();
		usuariosSelected=[];
		$("#autocompletable-list-user").html('');
		validarUsuariosSelected();
	})
	
	formHis.addEventListener('submit',function(e){
	
			if (!form.checkValidity()) {
				  // Si hay campos inválidos, evitar que el formulario se envíe y mostrar los mensajes de validación
				  e.preventDefault();
				  e.stopPropagation();
				  // Agregar la clase "was-validated" para mostrar los mensajes de validación en campos inválidos
				  form.classList.add("was-validated");
				  return false;
			}
	});
	form.addEventListener('submit',function(e){
	
			if (!form.checkValidity()) {
				  // Si hay campos inválidos, evitar que el formulario se envíe y mostrar los mensajes de validación
				  e.preventDefault();
				  e.stopPropagation();
				  // Agregar la clase "was-validated" para mostrar los mensajes de validación en campos inválidos
				  form.classList.add("was-validated");
				  return false;
			}
	});

	btnGuardar.addEventListener('click',async  function(event) {
		
		showLoadingSwalAlert2('<i class="fa-regular fa-floppy-disk m-1 fa-flip"></i> Guardando la reunion',false)
		if($("#virtual").val()=='S'){
		   $("#link_teans").attr("required","required")	
		}else{
			$("#link_teans").attr("required","")	
		}
		try{
		    // Evitar que la página se recargue
			if (!form.checkValidity()) {
				  // Si hay campos inválidos, evitar que el formulario se envíe y mostrar los mensajes de validación
				  event.preventDefault();
				  event.stopPropagation();
				  // Agregar la clase "was-validated" para mostrar los mensajes de validación en campos inválidos
				  form.classList.add("was-validated");
				  dissminSwal();
				  return ;
			}
			
		    const valido=validarProcesosCargados();
		
			
			if(valido){
				const data		= $("#formularioReunion").serializeArrayAll();
				let dataRequest = formatearArrayRequest(data) || {};
				dataRequest.link= '../models/ProgramacionReuniones.php';
				
				
				if($("#id").val()!='' && $("#id").val()!='0'){
					 dataRequest.op='U';
				}else{
					 dataRequest.op='I';
					let listaObjetivos = document.querySelectorAll('#list-objetivos li');
					let listaUsuarios= document.querySelectorAll('#list-usuarios div');
					// Convertir la NodeList en un array
					let  arrayObjetivos    = Array.from( listaObjetivos );
					let  arrayUsuarios     = Array.from( listaUsuarios );

					dataRequest.objetivos= arrayObjetivos.map(item => item.textContent)
					dataRequest.usuarios = arrayUsuarios.map(item => parseInt(item.getAttribute('id').split("-").pop()) ) || []
					dataRequest.procesos = procesosSlected || []
					dataRequest.color    = $("#color-modal").css("background-color").toUpperCase()

					dataRequest.todos_participantes = arrayUsuarios.length		==0 ? 1 : 0;
					dataRequest.todos_procesos 		= procesosSlected.length	==0 ? 1 : 0;
				}
				
				//capturo los datos de retroalimentacion 
				//dataComp =obtenerDataCompromisos();

				bloquearCamposModal(true)
				 
				if($("#virtual").val()=='S'){
				  $(".swal2-title").html('<span><i class="bx bxl-microsoft-teams m-1 fa-flip"></i> Creando reunion en teans</span>');
				  //muestro los emails que se enviaran 
				  const emails =await obtenerEmailsParticipantes()
					
				  const attendees = emails.map( item => ({
						  emailAddress: { address: item.email }
				  }));					
					
				  await crearReuionTeans(attendees);
				  dataRequest.link_teans = $("#link_teans").val()			     
				}
				//valido si hay archivo para cargar
				
				NombreArchivo =NombreFichero($("#archivo").val());
				
				if(NombreArchivo!=''){
				     $(".swal2-title").html('<span><i class="fa-solid fa-cloud-arrow-up fa-flip m-1"></i> Subiendo archivo adjunto</span>'); 
					 let inputFileImage = document.getElementById('archivo');
					 let archivo = inputFileImage.files[0];
					
					 UploadFile=await   subirArchivos(archivo,{ 
									validateSize:false,
									maxSize:0, 
									validateExt:false,
									typesFile:{},
									ruta:'/web/reuniones'
						}, 
					 	params={} )
					  $(".swal2-title").html('<i class="fa-regular fa-floppy-disk m-1 fa-flip"></i> Guardando la reunion');
					  dataRequest.archivo =NombreArchivo;
				 }
				
				const respuesta=await enviarPeticion(dataRequest);
				dissminSwal()
				bloquearCamposModal(false)	
				
				if(respuesta.ok){
					
					Swal.fire("Ok","Se guardaron correctamente los datos!","success");
					limpiarFormularioModal();
					currentStart=calendar.view.currentStart;
					fechaStart  =obtenerFechaFormateada(calendar.view.currentStart);
					fechaEnd    =obtenerFechaFormateada(calendar.view.currentEnd);
					renderCalendar();
					cargareventos(fechaStart,fechaEnd, 'dayGridMonth');
					calendar.gotoDate(currentStart);
					cargareventos('','','');//carga los eventos del mes
					//eventosCargados.push(respuesta.id);
					$("#ModalAddReunion").modal("hide");
				}else{
					Swal.fire("Error","Ocurrio un error al guardar guardar los datos!","error");
				}			   
			}else{
				dissminSwal();
			}

		}catch(e){
			console.error(e)
			dissminSwal();
			bloquearCamposModal(false)
		}
	})
	
	
	btnConsultarHis.addEventListener('click',async  function(event) {
		try{
			if (!formHis.checkValidity()) {
				  // Si hay campos inválidos, evitar que el formulario se envíe y mostrar los mensajes de validación
				  event.preventDefault();
				  event.stopPropagation();
				  // Agregar la clase "was-validated" para mostrar los mensajes de validación en campos inválidos
				  formHis.classList.add("was-validated");
				  return ;
			}
			
			const data		= $("#formularioHis").serializeArrayAll();
			
			let dataRequest  = formatearArrayRequest(data) || {};
			dataRequest.link = '../models/ProgramacionReuniones.php'
			dataRequest.op   = 'listar_eventos_historia'
			showLoadingSwalAlert2('Consultando información',false)

			const resp= await enviarPeticion(dataRequest);
		
			
			if(resp.length==0){
			    $("#result-his").html(`
				  <div class="alert alert-warning alert-dismissible mt-2 fade show" role="alert">
					<i class="fa-solid fa-triangle-exclamation"></i>
					 Sin resultados!
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				  </div>
				`);
				dissminSwal();
				return ;
			}
			
			table=`<table class="table table-sm table-striped table-hover">
					 <thead>
						<tr>
							<th>Id</th>
							<th></th>
							<th>Tema</th>
							<th>Tipo</th>
							<th>Clase</th>
							<th>Fecha</th>
							<th>Min </th>
							<th>Objetivos</th>
							<th>Objetivos cumplidos</th>
							<th>Compromisos</th>
							<th>Asistentes</th>
							<th>Procesos</th>
							<th>Fecha creacion</th>
						</tr>
					 </thead>
					<tbody>`
			
			resp.forEach(item=>{
			 		
				table+=`<tr>
						    <td>${item.id}</td>
							<td><i class="fa-solid fa-circle"  style="color:${item.color}"></i></td>
							<td>${item.tema}</td>
							<td>${item.tipo}</td>
							<td>${item.condicion}</td>
							<td>${item.fecha_reunion}</td>
							<td>${item.min}</td>
							<td>${item.objetivos}</td>
							<td>${item.objetivos_alcanzados}</td>
							<td>${item.compromisos}</td>
							<td>${item.participantes}</td>
							<td>${item.procesos}</td>
							<td>${item.fecha_creacion}</td>
						</tr>`	
			})
			
			table+=`</tbody>
					</table>`
			
			$("#result-his").html(table);
			//result-his
			dissminSwal();
		}catch(e){
			dissminSwal();
			Swal.fire("Alerta","Ha ocurrido un error","warning")
			console.error(e)
		}
	});
	
	//$(".select-list-participantes-retro").select2();
	
	$("#tipo").change(function(){
		color = ArrayTiposReunions.filter( element => element.id == $(this).val() )
		$("#color-modal").css("background-color",color[0].color);
	});

	
	$("#procesos").change(function(){
		
		id_prog =$("#id").val();
		valor   =$(this).val();
		
		if(valor!='' && valor!='0'){

			if(id_prog!='' && id_prog!='0'){			
				
			   InsertarProceso(id_prog,valor,$("#procesos option:selected").text())
			   .then(resp=>{
				 if(resp.ok){
					 
			   		renderProcesos(valor,$("#procesos option:selected").text());
			   		renderProcesosSelect();						 
					 
				    dataListParticipantes()
					.then(usuario=>{
						//usuariosSelected()
						$("#list-usuarios").html('');
						if(usuario.length>0){
							usuario.forEach(usr=>{
								renderUsuario(usr.id_participante,usr.nombres,usr.proceso,usr.id);
							})
						}
					})
					 .catch(e=>{
						console.error(e)
					})
			     }  
			   })
				.catch(e=>{
				   console.error(e)
			   })
			}//if(id_prog!='' && id_prog!=''){
			else{
					renderProcesos(valor,$("#procesos option:selected").text());
					renderProcesosSelect();


					if($("#cargar_user_procesos").is(":checked")){
						 cargarUsuariosPorProcesos(valor)
						 .then(resp=>{
							 
						   resp = resp.filter(elemento =>{ 
								 return   !usuariosSelected.includes(parseInt(elemento.id))
						   });
							resp.forEach(usuario=>{
								 renderUsuario(usuario.id,usuario.nombres,usuario.proceso,0);
							})
						 })
					}
			}
		}
	});
	
	
	$("#cargar_user_procesos").change(function(){
		
		if($(this).is(":checked")){
			/*//elimino todos los cargados por procesos
		    $("#list-usuarios div").each(function(){
				if($(this).hasClass("cargado-por-check")){
					d=parseInt($(this).attr("id").split("-").pop());
					//lo elimino del array de usuarios seleccionados
					usuariosSelected=usuariosSelected.filter(item=> item!=id);
				    $(this).remove() ;
				}
			});*/
		  // cargarUsuariosPorProcesos('');
		}/*else{
			
			$("#list-usuarios div").each(function(){
				if($(this).hasClass("cargado-por-check")){
				   //capturo el id
				   //user-list-id-
				   id=parseInt($(this).attr("id").split("-").pop());
					//lo elimino del array de usuarios seleccionados
					usuariosSelected=usuariosSelected.filter(item=> item!=id);
				   $(this).remove() ;
				}
			})
		}
		console.log(usuariosSelected);*/
	})
	
	$("#participantes").keyup(async function(e){
	   filtro =$.trim($(this).val());
	   tecla = e.which || e.keyCode; 
		
	   if(filtro.length==0){
		   $("#autocompletable-list-user").html('') ;
		   return ;
	   }
	  
		if(tecla==13){
		   data={
			   op:'auto',
			   filtro,
			   oficina:$("#oficina").val(),
			   id_prog:$("#id").val(),
			   link :'../models/ProgramacionReuniones.php' 
		   }
		   resp =await enviarPeticion(data);
			//elimino lod usuarios ya cargados
		   resp = resp.filter(elemento =>{ 
			  return   !usuariosSelected.includes(parseInt(elemento.id))
		   });
			
		  if(resp.length==0){
			 $("#autocompletable-list-user").html('') ;
			 return ;
		  }	
		  renderTableUsuarios(resp);		  
	   }
		$(this).focus();
	})

$("#objetivos").keyup(function (e) {
	e.preventDefault();
    tecla 		= e.which || e.keyCode;
    objetivo 	= $.trim($(this).val());
    id		 	= 0;
    if (objetivo.length > 0) {
		
        if (tecla == 13) {
           
			
			
			if($("#id").val()!='0' && $("#id").val()!=''){
			   sw=true
			}else{
				sw=false;
			}
			addObjetivoList(objetivo,id,sw,'-1');
		
            // Limpiar el campo de entrada
            $(this).val('');
			return ;
        }
    }
});
	
  ini_events($('#external-events div.external-event'))
    // initialize the external events
    // -----------------------------------------------------------------

    new Draggable(containerEl, {
      itemSelector: '.external-event',
      eventData: function(eventEl) {
        
		var textoEvento = eventEl.innerText;  
		var idUnico = 'id-event-calendar-'+Date.now() ;
		  
        return {
          title: eventEl.innerText,
          backgroundColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
          borderColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
          textColor: window.getComputedStyle( eventEl ,null).getPropertyValue('color'),
		  tema:textoEvento,
		  id_temp:idUnico,
		  id_db : '0'
        };
      }
    });

	cargareventos(obtenerFechaFormateada(calendar.view.currentStart),obtenerFechaFormateada(calendar.view.currentEnd), 'dayGridMonth');
	//carga solo los evento del mes
	cargareventos('','','');

    /* ADDING EVENTS */
    var currColor = '#3c8dbc' //Red by default
	UltimaClaseColorModal=''
   $(".dropdown-menu-modal li").click(function(){
	   clases  	=$(this).attr('class');
	   $("#color-modal").removeClass(UltimaClaseColorModal);
	   UltimaClaseColorModal=clases.split(" ").shift();
	   $("#color-modal").addClass(clases.split(" ").shift());
   })
	UltimaClaseColor=''
   $(".dropdown-menu-inicio li").click(function(){
	   clases  	=$(this).attr('class');
	   $("#add-new-event").removeClass(UltimaClaseColor);
	   UltimaClaseColor=clases.split(" ").shift();
	   $("#add-new-event").addClass(clases.split(" ").shift());
   })	
	
    $('#add-new-event').click(function (e) {
      e.preventDefault()
      //Get value and make sure it is not null
      var val = $('#new-event').val()
      if (val.length == 0) {
        return
      }

      //Create events
      var event = $('<div />')
	  var buttonClasses = $(this).attr('class').split(" ");
	 
	   //buttonClasses=buttonClasses.filter(cl=>cl!='btn' && cl!='w-100')	
		
     /* event.css({
        'background-color': currColor,
        'border-color'    : currColor,
        'color'           : '#fff'
      }).addClass('external-event reunion-tema id-event-calendar-'+ Date.now())*/
	  event.addClass('external-event reunion-tema id-event-calendar-'+ Date.now()+' btn-outline-primary')
	  
      event.html(val)
      $('#external-events').prepend(event)

      //Add draggable funtionality
      ini_events(event)

      //Remove event from text input
      $('#new-event').val('')
    })
	
	$("#cerrar_evento").click(function(){
		//valido si tiene 
		currentStart=calendar.view.currentStart;
		fechaStart  =obtenerFechaFormateada(calendar.view.currentStart);
		fechaEnd    =obtenerFechaFormateada(calendar.view.currentEnd);
		renderCalendar();
		cargareventos(fechaStart,fechaEnd, 'dayGridMonth');
		calendar.gotoDate(currentStart);
	});
	
	$("#eliminar_evento").click(function(){
		//valido si tiene id
		if($("#id").val()!='' && $("#id").val()!='0'){
			
			Swal.fire({
				  title: "Desea eliminar el evento?",
				  text: "No podrá recuperar esta información!",
				  icon: "warning",
				  showCancelButton: true,
				  confirmButtonColor: "#3085d6",
				  cancelButtonColor: "#d33",
				  confirmButtonText: "Si!"
				}).then((result) => {
				  if (result.value) {
						eliminarEvento($("#id").val());
						currentStart=calendar.view.currentStart;
						fechaStart  =obtenerFechaFormateada(calendar.view.currentStart);
						fechaEnd    =obtenerFechaFormateada(calendar.view.currentEnd);
						renderCalendar();
						cargareventos(fechaStart,fechaEnd, 'dayGridMonth');
						calendar.gotoDate(currentStart);
				  }
				});		   
		}
	})
	
	$("#ModalAddReunion").on('hidden.bs.modal',function(){
		bloquearCamposModal(false);
	})
    validarHoraActual();
	//obtenerTokenApiGrph();
  })