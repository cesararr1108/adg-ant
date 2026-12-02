
let arrayRequest={};
let total_preguntas =0;
var idUser=0;//id del usuario
var Ide	=0;//id de la evaluacion
var Idt	=0;//id del tipo de evaluador

var ArrLeyendas=[
	
	'<b>(1): Deficiente (Se evidencia en un 0% de veces):</b> Presenta nula evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose por fuera de los parámetros y expectativas de la organización.',
	'<b>(2): Insatisfactorio (Se evidencia en un 0,1 a 39.9% de veces):</b>Presenta una escasa evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose muy por debajo de los parámetros y expectativas de la organización.',
	'<b>(3):Aceptable (Se evidencia en un 40% a un 79,9% de veces ):</b> Presenta una esporádica evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose dentro de los mínimos parámetros y expectativas de la organización.',
	'<b>(4): Bueno (Se evidencia en un 80% al 95% de veces):</b> Presenta una sólida y constante evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose dentro de los parámetros y expectativas de la organización',
	'<b>(5): Excelente ( Se evidencia en un 95,1% a 100% de veces):</b> Presenta una permanente evidencia del comportamiento asociado a la competencia evaluada en su desempeño, superando los parámetros y expectativas de la organización. Produce resultados mas allá de lo esperado agregando valor.'
	
];		


//SERVICIO
async function getEvaluacionByUser(id,id_evaluacion,id_tipo_evaluador,id_det){
	
	return new Promise((resolve,reject)=>{
	
		$.ajax({
			url		:  url_api+'encuesta/getEvaluacionByUser/'+id+'/'+id_evaluacion+'/'+id_tipo_evaluador+'/'+id_det,
			type	: "GET",
			dataType: "json",
			async	: true,
			success : function(data){
		
				resolve(data);

			}
			}).fail(function(data){
				reject(data);
			});
		});	   
	
}

//GUARDA LOS RESULTADOS DE LA EVALUACION 
async function setRequest(data){

	return new Promise((resolve,reject)=>{
		
		$.ajax({
			url		:  url_api+'respuestasevaluaciones/create',
			type	: "POST",
			data	:  ({data}),
			dataType: "json",
			async	: true,
			success : function(resp){ 
				resolve(resp);

			}
			}).fail(function(error){
				reject(error);
			});
	});			  

}

//ELIMINA LAS RESPUESTAS DE UN USUARIO EN CALIDAD X , DE UNA EVALUACION
async function deleteRespEvaluacion(data){
	
	return new Promise((resolve,reject)=>{
		
		$.ajax({
				url		:  url_api+'respuestasevaluaciones/delete',
				type	: "POST",
				data	:  ({data}),
				dataType: "json",
				async	: true,
				success : function(resp){
					console.log(resp);
					resolve(resp);

				}
		}).fail(function(error){console.error(error);
				reject(error);
			});
	});
	
}  

async function updateDatosEvaluacion(data){

	return new Promise((resolve,reject)=>{

		$.ajax({
			url		:  url_api+'respuestasevaluaciones/updateDatosEvaluacion',
			type	: "POST",
			data	:  (data),
			dataType: "json",
			async	: true,
			success : function(resp){ 
				resolve(resp);
			}
			}).fail(function(error){
				reject(error);
			});
	});			  
		   
	
}


function getParameterByName(name) {
     name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
     regex = new RegExp("[\\?&]" + name + "=([^&#]*)");
     results = regex.exec(location.search);
    return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
}

var list_comportamientos =new Array();


function Calificar(calificacion){
	
	puntaje_total=5;
	
}


function validarNotasVacias(idx,id_competencia){
	
	sw=true;
	
	$(`.item_pregunta_${id_competencia} textarea`).each(function(index){
		
		textarea=$(this);
		
		ExisteClase=textarea.hasClass("nota_"+idx+"_"+id_competencia);
		
		if(!ExisteClase){
		   
			if(textarea.is(":visible")){

				if(textarea.val().length===0){
				  Swal.fire("Alerta","No se digito la nota en la respuesta de la pregunta ","warning"); 
				  sw=false;
				}

			}			
			
		 }
	
	});
	
	return sw;
}

function addRequestToArray(id_competencia,index,calificacion,id_comportamiento,id_tipo_competencia){
	
	try{
		//const result=arrayRequest.find(i=>i.index==index);
		const propiedad_name='request_eval_'.concat(index+'_'+id_competencia,'');
		let nota =$(".addNota_"+index+"_"+id_competencia).find("textarea").val();

		let isEmpty = Object.entries(arrayRequest).length === 0;

		nuevoItem={};
		
		switch(id_tipo_competencia){
			case 1: tipo_competencia='CORPORATIVAS'; tp='C'; break;
			case 2: tipo_competencia='ESTRATEGICAS'; tp='E';break;	   
			case 3: tipo_competencia='POR PROCESOS'; tp='P';break;	   
	    }
		
		Datositem={
			'id_evaluacion':Ide,
			'id_comportamiento':id_comportamiento,
			'id_competencia':id_competencia,
			'calificacion':calificacion,
			'nota':nota,
			'id_usuario':idUser,
			'des_competencia': $(".p_competencia_"+id_competencia).text(),
			'tipo_evaluador_id' :Idt,
			'tipo_respuesta':'C',
			'des_comportamiento': $(".comportamiento_"+id_comportamiento).text(),
			'des_tipo_competencia':tipo_competencia,
			'tipo_competencia':tp,
			'id_enc_det':IdDet
		}

		if(isEmpty){

		   arrayRequest[propiedad_name]=Datositem;

		}else{

			 let existe_key=arrayRequest.hasOwnProperty(propiedad_name);

			 if(existe_key){
				  //remplazo
				 arrayRequest[propiedad_name]=Datositem;

			 }else{

				  nuevoItem[propiedad_name]=Datositem;

				  Object.assign(arrayRequest,nuevoItem);
			 }
			//si existe la propiedad

		}

		console.log(arrayRequest);		
	}catch(e){
		$("#view_errors").show();
	    $("#pag_1").hide();
		$("#loading_evaluacion").hide();
		$(".container").show();
		return;
	}

}

function removeRequestToArray(id_competencia,index,calificacion,id_comportamiento){
	//
	
	/*const result=arrayRequest.find(i=>i.index==index && i.id_comp==id_competencia);
	if(result.length>0){
	   arrayRequest=result
	 }else{
		arrayRequest=[] ;
	 }
	*/
	const propiedad_name='request_eval_'.concat(index+'_'+id_competencia,'');
	console.log(propiedad_name);
	delete arrayRequest[propiedad_name]
	
	console.log(arrayRequest[propiedad_name]);
	console.log(arrayRequest);

}


function ActualizarNota(index,id_competencia,ob){
	
	let nota=$(ob).val();
	const propiedad_name='request_eval_'.concat(index+'_'+id_competencia,'');
	arrayRequest[propiedad_name].nota=nota;;
}


function CheckRequest(ob,classToRemove,index,calificacion,id_competencia,id_comportamiento,nPreguntas,id_tipo_competencia){
	 console.log({
		 ob,classToRemove,index,calificacion,id_competencia,id_comportamiento,nPreguntas,id_tipo_competencia
	 });
	isChecked=false;

	const valido= validarNotasVacias(index,id_competencia);
	
	if(valido){
		

		 if(calificacion <=3){

			$(".addNota_"+index+"_"+id_competencia).fadeIn(50);
			$(".addNota_"+index+"_"+id_competencia).focus().select();

		 }else{
			 $(".addNota_"+index+"_"+id_competencia).fadeOut(50);
			 $(".addNota_"+index+"_"+id_competencia).find("textarea").val('');
			
		 }	

		$(".padre_btn_request"+index+"_"+id_competencia).find("button").find("i.fa-check").fadeOut();
		$(".padre_btn_request"+index+"_"+id_competencia).find("button").find("i").not(".fa-check").fadeIn(50);


		if($(ob).find("i.fa-check").is(":visible")){
		   $(ob).find("i.fa-check").fadeOut(50);
		   $(ob).find("i.fa-face-"+classToRemove).fadeIn(50);
		   $(ob).removeClass("border-info");
		   $(".addNota_"+index+"_"+id_competencia).fadeOut(50);
		   $(".addNota_"+index+"_"+id_competencia).find("textarea").val('');
		   removeRequestToArray(id_competencia,index,calificacion,id_comportamiento)
		 }else{
			 $(ob).parent().find("button").removeClass("border-info");
			 $(ob).find("i.fa-check").fadeIn(50);
			 $(ob).find("i.fa-face-"+classToRemove).fadeOut(50);
			 $(ob).addClass("border-info");
			 //agrega al array
			 addRequestToArray(id_competencia,index,calificacion,id_comportamiento,id_tipo_competencia);
		 }
		 posXY=$(ob).offset();
		//baja el scroll
		// $(window) .scrollTop(posXY.top-120).slideDown()
		//.animation(top,posXY.top-120)

		
	}

}//

function addRequestFrom2ToArray(index,ob){
	
	id_comportamiento=index+100;// se adiciona 100 al index porque sera el mismo id de competencia , ya que estas preguntas no estan detro de la tabla de competencias se suma 100 para que no cruce con los id de esa tabla 
	const id=$(ob).attr("id");
	const propiedad_name='request_eval_'.concat(index+'_0','');
	let des_competencia='';
	let sw=true;
	
	try{
		//const result=arrayRequest.find(i=>i.index==index);
		switch(id){
			   
			case "fortalezas":
				nota=$(ob).val();
				calificacion=0;
				des_competencia='Fortalezas a resaltar';
				
			break;
			case "oportunidades":
				nota=$(ob).val();
				calificacion=0;
				des_competencia='Oportunidades de Mejoras Identificadas';
			
			break;
			case "potencial":
				

				if($(ob).val()==0 || $(ob).val()==4){
					
					$(".div_potencial").fadeOut(100);//103
					$("#cargo_ocupar").val("");//104
					$("#capacitaciones").val("");//105
					$("#tiempo_cargo").val("0");//106
					
					if($(ob).val()==0 ){
						removeRequestToArray(0,index,calificacion,id_comportamiento);//103
						sw=false;
					}
					index++;
					removeRequestToArray(0,index,calificacion,id_comportamiento);	//104
					index++;
					removeRequestToArray(0,index,calificacion,id_comportamiento);	//105
					index++;
					removeRequestToArray(0,index,calificacion,id_comportamiento);	//106
					
				}else{
					$(".div_potencial").fadeIn(100);//103
				}

				nota='';
				calificacion=$(ob).val();
				des_competencia='Tiene capacidad y conocimiento para ocupar posiciones superiores';
					
			break;
			case "cargo_ocupar":
				nota=$(ob).val();
				calificacion=0;
				des_competencia='Qué otro cargo podría ocupar?';
			break;
			case "capacitaciones":
				nota=$(ob).val();
				calificacion=0;
				des_competencia='Qué entrenamiento requiere para asumir un nuevo cargo?'
			break;
			case "tiempo_cargo":
				nota='';
				calificacion=$(ob).val();
				des_competencia='En cuanto tiempo considera que podría estar listo para asumir otro cargo?';
			break;
			case "observaciones_generales":
				nota=$(ob).val();
				calificacion=0;
				des_competencia='Si presenta alguna observación, por favor regístrela en este espacio'
			break;
		}
		
		if(sw){
			
			let isEmpty = Object.entries(arrayRequest).length === 0;

			nuevoItem={};

			Datositem={
				'id_evaluacion'		:Ide,
				'id_comportamiento'	:id_comportamiento,
				'id_competencia'	:0,
				'calificacion'		:calificacion,
				'nota'				:nota,
				'id_usuario'		:idUser,
				'des_competencia'	:des_competencia,
				'tipo_evaluador_id' :Idt,
				'tipo_respuesta'	:'L',
				'id_enc_det':IdDet
			}

			if(isEmpty){

			   arrayRequest[propiedad_name]=Datositem;

			}else{

				 let existe_key=arrayRequest.hasOwnProperty(propiedad_name);

				 if(existe_key){
					  //remplazo
					 arrayRequest[propiedad_name]=Datositem;

				 }else{

					  nuevoItem[propiedad_name]=Datositem;

					  Object.assign(arrayRequest,nuevoItem);
				 }
				//si existe la propiedad

			}			      
		}

		console.log(arrayRequest);
	///addRequestToArray(0,index,calificacion,id_comportamiento);
  }catch(e){
	  console.error(e);
  }

}




function tabPages2(ob,pagina){
	
	sw=true;
	btn			=$(ob);
	$(window).scrollTop(10);
	id_div_btn	=btn.parent().attr("id");
	isAtras		=btn.hasClass("atras");
	

	if(pagina>=5){ 
		$(".paginas_adicionales").show(); 
	}else{
			$(".paginas_adicionales").hide();
	}	
	
	if(!isAtras){
		
		switch(pagina){

			case 1:
				fortalezas		=	$.trim($("#fortalezas").val());
				oportunidades	=	$.trim($("#oportunidades").val());		   	

				if(fortalezas.length==0){ 
					Swal.fire("error","El campo fortalezas debe ser diligenciado","error");sw=false; 
					return;
				}

				if(oportunidades.length==0){ 
					Swal.fire("error","El campo oportunidades debe ser diligenciado","error"); sw=false;
					return;
				}

			break;
			case 2:

				const potencial		=	$("#potencial").val();

				if(potencial=='0'){  
					Swal.fire("error","Debe seleccionar una opcion en el POTENCIAL DE DESARROLLO","error"); sw=false; return;
				}

				if(potencial<=3){

				   //valido cargo1
					if($("#cargo_ocupar").val()==''){
						Swal.fire("error","Debe digitar el cargo ue podria ocupar el evaluado","error");  
						sw=false; return;  
					}
					//cargo 2}¿
					if($("#capacitaciones").val()==''){
						Swal.fire("error","Debe digitar las capacitaciones que se requieren para el nuevo cargo","error");  
						sw=false; return;  
					}
					//tiempo 
					if($("#tiempo_cargo").val()=='0'){

						 Swal.fire("error","Debe seleccionar el tiempo para asumir el nuevo cargo","error");  
						 sw=false; return;  

					}

				 }

			break;
			case 3:

				const observaciones	=	$.trim($("#observaciones_generales").val());
				if(observaciones.length==0){
					Swal.fire("error","Debe digitar alguna observacion final","error");  
					sw=false; return;
				}
			break;
			default:
				sw=true;

			break;

		}	   
	}

	
	if(sw){
	  

		btn			=$(ob);
		//$(window).scrollTop(10);
		clase	=btn.attr("class");
		isNext		=btn.hasClass("next");
		divActive	=$(".active");
		IdDivActive	=divActive.attr("id");
		NumeroPagina=parseInt(IdDivActive.split("_").pop());
		paginaSiguiente=NumeroPagina+1;

		if(NumeroPagina>1){
			paginaAnterior=  NumeroPagina-1; 
		}
		

		if(isNext){

			$(".paginas").fadeOut();
			$(".paginas").removeClass("active");
			$("#pag_"+paginaSiguiente).fadeIn();
			$("#pag_"+paginaSiguiente).addClass("active");

		}else{
				$(".paginas").fadeOut();
				$(".paginas").removeClass("active");
				$("#pag_"+paginaAnterior).fadeIn();
				$("#pag_"+paginaAnterior).addClass("active");	
			}			

		
	}
	
}



function tabPages(ob,pagina,tipo_competencia){

	btn			=$(ob);
	$(window).scrollTop(10);

	clase	=btn.attr("class");
	
	isAtras			=btn.hasClass("atras");
	isNext			=btn.hasClass("next");
	divActive		=$(".active");
	IdDivActive		=divActive.attr("id");
	
	NumeroPagina	=parseInt(IdDivActive.split("_").pop());
	paginaSiguiente	=NumeroPagina+1;
    paginaAnterior =0
		
	if( paginaSiguiente>2 && isNext){
	   	$(".row_leyendas").show();
		$("body").css("background","#F9F9F9");
		$(".container").addClass(".container-fluid");
		$(".column-progreso-evaluacion").show();
		$(".column-progreso-evaluacion").addClass("col-3");
		$(".column-progreso-evaluacion").show();
		$(".column-evaluacion").removeClass("col-12").addClass("col-9");
		$(".column-evaluacion").show();
		
	 }

	
	/*{
		$(".row_leyendas").hide();
		$("body").css("background","#F9F9F9");
		$(".container").removeClass(".container-fluid");
		$(".column-progreso-evaluacion").hide();
		$(".column-progreso-evaluacion").removeClass("col-3");
		$(".column-progreso-evaluacion").hide();
		$(".column-evaluacion").addClass("col-12").removeClass("col-9");
		$(".column-evaluacion").hide();	 
	 }*/

	if(NumeroPagina>1){
		paginaAnterior=  NumeroPagina-1; 
	}
	console.log({
		paginaAnterior,paginaSiguiente
	})

	if(isNext){	
		
		
		if(pagina>2){

			
			long_preguntas_pagina_actual =btn.parent().parent().parent().find("input").val();
			
			const IsValidForm=validarPreguntasPendientes(pagina,long_preguntas_pagina_actual,tipo_competencia);	
			
			if(IsValidForm){
				$(".paginas").fadeOut();
			    $(".paginas").removeClass("active");
				$("#pag_"+paginaSiguiente).fadeIn();
				$("#pag_"+paginaSiguiente).addClass("active");	
			 }else{
				 Swal.fire("Error","No se han contestado todas las preguntas","error");
				 return false;
			 }
			
		}else{
				$(".paginas").fadeOut();
			    $(".paginas").removeClass("active");
				$("#pag_"+paginaSiguiente).fadeIn();
				$("#pag_"+paginaSiguiente).addClass("active");		
		}
		

	}else{
		    $(".paginas").fadeOut();
			$(".paginas").removeClass("active");
			$("#pag_"+paginaAnterior).fadeIn();
			$("#pag_"+paginaAnterior).addClass("active");
		
			if(paginaAnterior<3){ console.log("debe ocultar progreso, y quitar col-6");
				$("body").css("background-color","#FFFFFF");
		$(".row_leyendas").hide();
		$("body").css("background","#F9F9F9");
		$(".container").removeClass(".container-fluid");
		$(".column-progreso-evaluacion").hide();
		$(".column-progreso-evaluacion").removeClass("col-3");
		$(".column-progreso-evaluacion").hide();
		$(".column-evaluacion").addClass("col-12").removeClass("col-9");
		$(".column-evaluacion").show();	 
			}
		    
		}	

}


//vista adicional a cada encuesta
  function viewHtmlAdicionalQuestions(){

		
	nPaginas=$(".container-paginas .paginas").length;
	PagNext=nPaginas+1;
	IdDet=getParameterByName('id_det');
	html ='';

	  
		     
	     html=`
			 <div class="card paginas " id="pag_${PagNext}" style="display:none">

				<div class="row p-2 m-2">
					<div class="col-12">
						<span class="text-danger">*Obligatorio</span>
					</div>
				</div>

				<h3 class="p-1 text-primary m-2">FORTALEZAS Y OPORTUNIDADES DE MEJORA </h3>
				<div class="row m-2">
					<div class="col-12 m-0 p-3 " >
						1 . De manera general, por favor describa a continuación las fortalezas a resaltar y/o oportunidades de mejora evidenciadas en el colaborador evaluado
					</div> 
				</div>
				<div class="row p-2 m-2">
					<div class="col-12">
						<label>-Fortalezas a resaltar *</label>
						<textarea class="form-control alert-warning" maxlength="1000" value="" rows="3" onblur="addRequestFrom2ToArray(1,this)" onfocus="" id="fortalezas">
						</textarea>
					</div>
				</div>
				<div class="row p-2 m-2">
					<div class="col-12">
						<label>-Oportunidades de Mejora Identificadas *</label>
						<textarea class="form-control alert-warning" value="" maxlength="1000" rows="3" onblur="addRequestFrom2ToArray(2,this)"  id="oportunidades">
						</textarea>
					</div>
				</div>

				<div class="row m-2 p-2">
					<div class="col-12">
						 <button  class="card-link 
													btn btn-light  
													btn-accion 
													atras"
											onclick="tabPages2(this,1)"
											><i class="fa fa-arrow-left m-1"></i>Atras</button>
						  <button class=" card-link btn 
													btn-primary 
													btn-accion next"
													onclick="tabPages2(this,1)"
											>Siguiente <i class="fa fa-arrow-right"></i></button> 
					 </div>
				 </div>
			 </div> `;
	
	PagNext++;
	
	html+=`
         <div class="card paginas" id="pag_${PagNext}" style="display:none">
		
			<div class="row  m-2">
				<div class="col-12 m-2">
					<span class="text-danger">*Obligatorio</span>
				</div>
			</div>
			<div clas="row m-2 p-2">
				<span class="p-1 text-primary m-2" style="font-size:22px"><b>POTENCIAL DE DESARROLLO:</b><small class="text-primary">
					Diligenciamiento exclusivo por parte del colaborador evaluado y el Jefe Inmediato
				</small></span>
			</div>
			<div class="text-dark m-2 p-1" style="color:#ABABAB">
				Esta sección permite proyectar el crecimiento dentro de la organización del colaborador evaluado 
			</div>
			<div class="row p-2 m-2">
				<div class="col-12 ">
					<label>1. Tiene capacidad y conocimiento para ocupar posiciones superiores</label>
					<br>

					<select class="form-control m-3 potencial" id="potencial" onChange="addRequestFrom2ToArray(3,this)">
						<option value="0" selected>Selecciones una opción</option>
						<option value="1"><b>Promovible de forma inmediata</b>: tiene capacidad y conocimiento para ocupar posiciones superiores</option>
						<option value="2"><b>Promovible en el futuro</b>: tiene capacidad para desempeñar posiciones superiores pero con entrenamiento previo</option>
						<option value="3"><b>Desarrollable</b>: Para asumir mayores responsibilidades debe tener mayor experiencia y capacitación</option>
						<option value="4" ><b>Ninguna de las anteriores</b>: Su perfil se ajusta exactamente a lo requerido al cargo que ocupa actualmente.</option>
				
					</select>
				</div>
			</div>
			<div class="row p-2 m-2 div_potencial"  style="display:none">

				<div class="col-12">
					<label>2. ¿Qué otro cargo podría ocupar?:<span class="text-danger">*</span></label>
					<input class="form-control" id="cargo_ocupar" value="" onblur="addRequestFrom2ToArray(4,this)" type="text" placeholder="Escriba una respuesta" maxlength="200">
				</div>
	
				<div class="col-12 m-2 p-2">
					<label>3. ¿Qué entrenamiento requiere para asumir un nuevo cargo?: <span class="text-danger">*</label>
					<input class="form-control" id="capacitaciones" onblur="addRequestFrom2ToArray(5,this)"  type="text" placeholder="Escriba una respuesta" maxlength="200" >	
				</div>
				<div class="col-12 p-2 m-2 div_potencial">
					<label>4. ¿En cuanto tiempo considera que podría estar listo para asumir otro cargo?: <span class="text-danger">*</label>
					<select class="form-control" id="tiempo_cargo" onchange="addRequestFrom2ToArray(6,this)" >
						<option value="0">Seleccionar una respuesta</option>
						<option value="1">1 mes</option>
						<option value="3">3 mes</option>
						<option value="6">6 mes</option>
						<option value="9">9 mes</option>
						<option value="12">1 año</option>
						<option value="13">Más de 1 año</option>
					</select>
				</div>
			</div>

			<div class="row m-2 p-2">
				<div class="col-12">
						<button  class="card-link 
										btn btn-light  
										btn-accion 
										atras"
								onclick="tabPages2(this,2)"
								><i class="fa fa-arrow-left m-1"></i>Atras</button>
						<button class=" card-link btn 
									   	btn-primary 
									   	btn-accion next"
										onclick="tabPages2(this,2)"
								>Siguiente <i class="fa fa-arrow-right"></i></button> 
				</div>
			</div>

		 </div>

	`;
	PagNext++;

	html+=`
			<div class="card paginas " id="pag_${PagNext}"  style="display:none"> 
				<div class="row  m-2">
					<div class="col-12 m-2">
						<span class="text-danger">*Obligatorio</span>
					</div>
				</div>
				<div clas="row m-2 p-2">
					<span class="p-1 text-primary m-2" style="font-size:22px"><b>OBSERVACIONES GENERALES DE LA EVALUACION DESEMPEÑO</b></span>
				</div>
				<div class="text-dark m-2 p-1" style="color:#ABABAB">
					En este espacio podra registrar cualquier comentario adicional que considere no se haya abordado a lo largo de la evaluación y que contribuya al mejoramiento del desempeño del colaborador evaluado
				</div>
				<div class="row m-2">
					<div class="col-12 m-0 p-3 " >
						1 .Si presenta alguna observacion, por favor registrela en este espacio
					</div> 
				</div>
				<div class="row p-2 m-2">
					<div class="col-12">
						<textarea onblur="addRequestFrom2ToArray(7,this)" value="" maxlength="1000" class="form-control alert-warning" rows="3" id="observaciones_generales">
						</textarea>
					</div>
				</div>
				<div class="row m-2 p-2">
					<div class="col-12">
							<button  class="card-link 
											btn btn-light  
											btn-accion 
											atras"
									onclick="tabPages2(this,3)"
									><i class="fa fa-arrow-left m-1"></i>Atras</button>
							<button class=" card-link btn 
											btn-primary 
											btn-accion next"
											onclick="tabPages2(this,3)"
									>Siguiente <i class="fa fa-arrow-right"></i></button> 
					</div>
				</div>
			</div>`;
	PagNext++;
	
	html+=`
<div class=" paginas "  id="pag_${PagNext}"  style="display:none;width:40%; margin:0 auto;">
				<h1 class="alert alert-danger text-center text-danger"><i class="fa-solid fa-triangle-exclamation"></i>&nbsp;PARA FINALIZAR DEBES DAR CLIC EN EL BOTON <b>GUARDAR</b></h1>
				<center><img src="../resources/images/thank_you.gif" style="height: 300px ; width: 370px; margin: 0 auto;" /></center>
				<div class="row">

					<div class="col-12 p-1 " style="width:96%">
						<br>
						<br>
						<center>
						  <div class="row">
								<div class="col-6">

									<button style="padding: 10px;font-size: 35px;" class="card-link 
												btn btn-light 
												btn-block
												btn-accion 
												atras"
										onclick="tabPages2(this,0)"
										><i class="fa fa-arrow-left m-1"></i>Atras</button>

								</div>
								<div class="col-6">
									<button style="padding: 10px;font-size: 35px;" class=" card-link btn 
												p-2
												btn-primary 
												btn-block
												btn-accion next"
												 onclick="GuardarRespuestas()"
										><b>GUARDAR</b> <i class="fa fa-paper-plane"></i></button> 
								</div>
						   </div>
							<br><br><br>
						   <div class="row">
								<div class="col-12 text-center">
										<button  class="card-link 
												btn  
												btn-block
												btn-danger"
										onclick="cerrarVentana()"
										><i class="fa fa-remove m-1"></i>No enviar, salir de aquí </button>

								</div>
						   </div>
						</center>
					</div>	
				</div>
		  </div> `

	return html;
}

function cerrarVentana(){
  window.close();
}


function capitalizarPrimeraLetra(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}

items_barra_progreso='';

function viewHtmlQuestions(preguntas){
	
	let id_competencia	=0;
	let html			='';
	let diferente		=false;
	let respuesta		=[];
	li_competencia='';
	
	nPreguntas=preguntas.length;

	preguntas.forEach((pregunta,index)=>{
							
		if(index>2){
			display='none'; 
		}else{
				display='';
			}		
		
if(id_competencia!=pregunta.COMPETENCIAS_ID){
	
	
 if(pregunta.DES_TIPO_COMPETENCIA=='CORPORATIVAS'){ id_tipo_competencia=1; }
 if(pregunta.DES_TIPO_COMPETENCIA=='ESTRATEGICAS'){ id_tipo_competencia=2; }
 if(pregunta.DES_TIPO_COMPETENCIA=='POR PROCESOS'){ id_tipo_competencia=3; }
	
html+=`
<hr>
	<h4 class="text-primary text-center h_tipo_competencia_${pregunta.DES_TIPO_COMPETENCIA}" 
      style="margin-top:5px; font-style:italic;" >
     <i class="fa-solid fa-award m-1" 
     style="font-size:30px;" ></i> COMPETENCIA ${pregunta.DES_TIPO_COMPETENCIA}</h4>
	<p class="text-info text-center p_competencia_${pregunta.COMPETENCIAS_ID}">${pregunta.COMPETENCIA.toLowerCase()}</p>` ; 
	
	id_competencia=pregunta.COMPETENCIAS_ID;
			
	items_barra_progreso+=`						
	<li class="li_${pregunta.TIPO_COMPETENCIA}"  >
	  <table class="table table-sm" align="left"  >
		<tr>
		<td class="text-dark-50" style="font-size:0.9em"> 
			<b>COMPETENCIA ${pregunta.DES_TIPO_COMPETENCIA}</b><br> ${pregunta.COMPETENCIA.toLowerCase()}
		</td>
		<td valign="middle" class="text-dark-50"  >
			<!--<i class="fa-sharp fa-solid fa-circle-check"  ></i>-->
			<i class="fa-sharp fa-solid fa-check-double"style="font-size:22px;display:none"></i>
		</td>
	   </tr>
	  </table>
	 </li> `
}
		
if(index>0){display='none';}else{ display=''; }
		
html+=` 
<div class="" style="width:100%">
<div class="col-12 item_pregunta_${id_competencia} p-1"  >
   <div class="row m-2" style="width:90%">
	<div class="col-12 m-4 p-0 comportamiento_${pregunta.ID}" >${index+1}. ${capitalizarPrimeraLetra(pregunta.COMPORTAMIENTO.toLowerCase())}</div> 
	</div>
<div class="row m-2" style="margin-top:10px">
<div class="col-12 padre_btn_request${index}_${id_competencia}"  >
<button onclick="CheckRequest(this,\'angry\',${index},1,${id_competencia},${pregunta.ID},${nPreguntas},${id_tipo_competencia})" 
class="btn 
		alert-light 
		pos_0 
		p-2 btn 
		text-danger 
		text-left 
		border-light 
		m-2 
		questions 
		questions_${index}_${id_competencia}"
>
	<i class="fa-solid fa-face-angry"></i>
	<i style="display:none" class="fa-solid fa-check"></i> Deficiente
</button>

<button 		   onclick="CheckRequest(this,\'dizzy\',${index},2,${id_competencia},${pregunta.ID},${nPreguntas},${id_tipo_competencia})" 
 class="btn 
		alert-light 
		pos_1 p-3 
		btn 
		text-warning 
		text-left 
		border-light m-2 
		questions 
		questions_${index}_${id_competencia}"
>
   <i class="fa-solid fa-face-dizzy"></i>
   <i style="display:none" class="fa-solid fa-check"></i>
	Insatisfactorio
</button>
								
<button  onclick="CheckRequest(this,\'meh\',${index},3,${id_competencia},${pregunta.ID},${nPreguntas},${id_tipo_competencia})" 
class="btn 
		alert-light 
		pos_2 
		p-3 btn
		text-primary 
		text-left 
		border-light 
		m-2 
		questions 
		questions_${index}_${id_competencia}"
>
  <i class="fa-solid fa-face-meh"></i>
  <i style="display:none" class="fa-solid fa-check"></i>
   Aceptable
</button>
								
<button  onclick="CheckRequest(this,\'smile\',${index},4,${id_competencia},${pregunta.ID},${nPreguntas},${id_tipo_competencia})"     
  class="btn 
		alert-light 
		pos_3 
		p-3 
		btn 
		text-info 
		text-left 
		border-light 
		m-2 
		questions 
		questions_${index}_${id_competencia}"
>
<i class="fa-solid fa-face-smile"></i>
<i style="display:none" class="fa-solid fa-check"></i>
Bueno
</button>
							
<button   
onclick="CheckRequest(this,\'grin-stars\',${index},5,${id_competencia},${pregunta.ID},${nPreguntas},${id_tipo_competencia})" 
class="btn 
		alert-light 
		pos_4 
		p-3 
		btn 
		text-success 
		text-left 
		border-light 
		m-2 
		questions 
		questions_${index}_${id_competencia}"
>
<i class="fa-solid fa-face-grin-stars"></i>
<i style="display:none" class="fa-solid fa-check"></i>
	Excelente
</button>
</div>
</div>
 <div class="row p-1 m-2"  >
	<div class="col-11 p-1 addNota_${index}_${id_competencia}" style="display:none" >
	   <textarea onblur="ActualizarNota(${index},${id_competencia},this)" rows="3" 
			class="
				form-control 
				text-dark 
				alert-warning 
				rounded m-2 
				nota_${index}_${id_competencia}
			" 
		placeholder="Debe ingresar una observación con respecto a su calificación"></textarea>
	</div>
   </div>
  </div>
  </div><hr>`;
});

	respuesta.push(html,items_barra_progreso);
	//return html;
	return respuesta;
}

function GetLongitudObjeto(objeto){
	let   ObjetcPropies=Object.values(objeto);
	return ObjetcPropies.length;
}

//function valida si todas las preguntas fueron contestadas
function validarPreguntasPendientes(pagina,longPreguntasActual,tipo_competencia){
	

  contestadas	=0;
  sw			=false;
  no_focus		=false;
	
  $(".paginas:visible button.questions").each(function(){
	  
	  btn=$(this);
	  
	  i=btn.find("i.fa-check");

	  if(i.is(":visible")){
		
		contestadas++;
		  
		if(!no_focus){
			 btn.focus();
		}
		 no_focus=true;
	  } 
	  
  })

	
  if(contestadas==longPreguntasActual){
	  sw=true;
	  //
	  $(".items_progreso_encuesta li.li_"+tipo_competencia).each(function(){
		  
		  $(this).find("table tr td").removeClass("text-dark-50");
		  $(this).find("table tr td").addClass("text-success");
		  $(this).find("table tr td i").fadeIn();
	  })
  }
	
  return sw;
	
}



function componentsFinEncuesta(){
	
	//$(".container-paginas").hide();
	$("body").html($(".gracias").html());
	
}

async function revesrsarOperacion(id_evaluacion,id_usuario,id_tipo_evaluador_id){

	return new Promise((resolve,reject)=>{
		
		
		$.ajax({
			url		:  URL+'respuestasevaluaciones/delete/'+id_evaluacion+"/"+id_usuario+"/"+id_tipo_evaluador_id,
			type	: "GET",
			dataType: "json",
			async	: true,
			success : function(resp){ 
				resolve(resp); console.log(resp);

			}
			}).fail(function(error){
				reject(error);console.error(error)
			});		
		
		
	})
	
}

async function procesarGuardadoRespuesas(numeroRequest,data,numero_registros){
	
  return new Promise((resolve,reject)=>{
	  
	data.forEach((item,index)=>{
			
	    setRequest(item)
		.then(resp=>{
			
			if(index==numero_registros){
						
				data_updat={
					'id_evaluacion'		:Ide,
					'id_usuario'		:idUser,
					'id_tipo_evaluador'	:Idt,
					id_enc_det:IdDet
				}

				updateDatosEvaluacion(data_updat).catch(e=>console.error(e)) 
						
				//mostrar ventana de agradecimiento y opcion de salir
				componentsFinEncuesta();
				
			}
				
		})
		.catch(e=>{
			  
				reject({cont_errores});
				
			})
	});		  
	  
 })	
	
}

 async function GuardarRespuestas(){
	
	numeroRequest=GetLongitudObjeto(arrayRequest);

	data=Object.values(arrayRequest);

	numero_registros=data.length-1;
	
	if(numero_registros==0){
	    Swal.fire("Error","No hay preguntas respondidas","warning");
		return;
	 }
	 
	errors		=[];
	cont_errores=0;
	
	windowLoading();
	//guardar= await procesarGuardadoRespuesas(numeroRequest,data,numero_registros);
	guardar=setRequest( data );			
	guardar.then(resp=>{
		
		windowLoadingHide();
		componentsFinEncuesta();
		
		data_updat={
					'id_evaluacion'		:Ide,
					'id_usuario'		:idUser,
					'id_tipo_evaluador'	:Idt,
					 id_enc_det :IdDet
		};

		updateDatosEvaluacion(data_updat)
	})
	.catch(e=>{console.log(e);
		viewWindowError();	
		windowLoadingHide();
		//revesrsarOperacion(Ide,idUser,Idt);
		
	});

}

function viewWindowError(){
	
	$(".container-paginas").hide();
	$("#window_errors").fadeIn(100);
	
}

function windowLoading(){
	
	$(".container-paginas").hide();
	$("#loading").show();
}

function windowLoadingHide(){
	
	$(".container-paginas").show();
 	$("#loading").hide();
}


$(function(){
	/*
	$("body").html(`
	<center><img src="http://supercomputo.com.co/web/images/pagina-en-mantenimiento.jpg" width="600"  height="400" ></center>
`);
	return ;*/

	try{
		
		 idUser =getParameterByName('idUser');//id del usuario
		 Ide	=getParameterByName('Ide');//id de la evaluacion
		 Idt	=getParameterByName('Idt');//id del tipo de evaluador
		 IdDet	=getParameterByName('id_det');//id del detalle de la evaluacion

if(idUser!='' && Idt!='' && Ide!='' && IdDet!=''){

$("#numero_eva").text(Ide);   
console.warn({idUser,Ide,Idt,IdDet});	
	
getEvaluacionByUser(idUser,Ide,Idt,IdDet)
.then(resp=>{ console.log(resp);
	if(resp.length==1){
	resp=resp[0]; 
				 
	/*if( $.trim(resp.N_RESPUESTAS)>0 ){
						  
		Swal.fire("Error","Esta evaluacion ya fue realizada","error");
		$("#loading_evaluacion").hide()
		return ;
	}*/
			 
	if(resp.length==0){
		$("#loading_evaluacion").fadeOut(50); 
		$("#div_sin_resultados").fadeIn(200);
	}
				 									 
					 //console.log(isNaN(resp.ID_ROL));
if(isNaN(parseInt(resp.ID_ROL))){
    $("#view_errors").fadeIn(100);
	$("#pag_1").fadeOut(100);
	$("#loading_evaluacion").fadeOut(100);
	$(".container-paginas").fadeIn(100);
	$(".des_error_load_evaluacion").html(`No te han asignado el <span class="font-weight-bold">rol</span> al que perteneces. Por favor comunicar al area de Talento humando y vuelva a intentarlo`);
	 return;
}
if(isNaN( parseInt(resp.ID_PROCESO) )){
	$("#view_errors").fadeIn(100);
	$("#pag_1").fadeOut(100);
	$("#loading_evaluacion").fadeOut(100);
	$(".container-paginas").fadeIn(100);
	$(".des_error_load_evaluacion").html(`No te han asignado el <span class="font-weight-bold">proceso</span> al que perteneces. Por favor comunicar al area de Talento humando. `);
	return;
}
					 
if($.trim(resp.USUARIO)!=$.trim(resp.EVALUADO) ){// estoy evaluando
	$("#div_persona_evaluar").show();
	$("#tipo_evaluacion").text("EVALUACION ");
	$("#persona_evaluar").text(resp.EVALUADO.toLowerCase()).addClass("p_competencia");
}else{ //autoevaluacion
		$("#div_persona_evaluar").hide();
	    $("#tipo_evaluacion").text("AUTO-EVALUACION ");
}

	$("#pag_1").show();
	$("#loading_evaluacion").hide();
	$("#view_errors").hide();
	$(".container-paginas").show();
	$("#nombres").val(resp.NOMBRES);
	$("#apellidos").val(resp.APELLIDOS);
	$("#rol").val(resp.ROL);
	$("#proceso").val(resp.PROCESO);
	$("#oficina").val(resp.DES_OFICINA);
	$("#organizacion").val(resp.DES_ORG);
	$("#cargo").val(resp.CARGO);
	$("#en_calidad").text(resp.CALIDAD_DE);
	$("#nombres_evaluado").text(resp.NOMBRES+'  '+resp.APELLIDOS);
					 //carga las prguntas de ese rol 
					 
	let tipo_comp	='';
	let html		=``;
	let utl_pag	=2;
	let pos		=0;
	let tempArray	=new Array();
					// console.log("resp.ID_ROL",resp.ID_ROL);
					 
listarComportamientoByRol(resp.ID_ROL,IdDet)
.then(compRol=>{ 
	
	console.warn(resp.ID_ROL,IdDet);
	total_preguntas=compRol.length;
	tipo_comp=$.trim(compRol[0].TIPO_COMPETENCIA);
						
   compRol.forEach((competencia)=>{
	// console.log(tipo_comp+'  '+$.trim(competencia.TIPO_COMPETENCIA));
	if(tipo_comp!=$.trim(competencia.TIPO_COMPETENCIA) ){
			// tempArray.pop();
			list_comportamientos[pos]=tempArray;
			pos++;
			tipo_comp=$.trim(competencia.TIPO_COMPETENCIA);
			tempArray=[];
		}
		tempArray.push(competencia); 
							  
	});//for
						 
	list_comportamientos[pos]=tempArray;
	pos++;
						 //busco los componetes las competencias 
	listarComportamientoByProcesos(resp.ID_PROCESO)
	.then(CompProcess=>{
		total_preguntas=total_preguntas+CompProcess.length;
		list_comportamientos[pos]=CompProcess;
							 
		const total_paginas=list_comportamientos.length-1;

		let btn_final=``;

list_comportamientos.forEach((item,index)=>{
								
	if(item.length>0){
	  console.error(item);
	   long_x_pagina=item.length;

		//htmlQuestions=viewHtmlQuestions(item);
		respQuestions=viewHtmlQuestions(item);
		htmlQuestions=respQuestions[0];
		barra_progreso=respQuestions[1];
		utl_pag++; 
       //htmlAdd=viewHtmlAdicionalQuestions();	

html+=`
  <div class="row">
   <div class="col-12">
     <div class="card p-2 paginas" id="pag_${utl_pag}" style="display:none;width:100%">
		<input type="hidden" class="input_long_preguntas" readonly " value="${long_x_pagina}" />
      ${htmlQuestions}
       <div class="row ">
	     <div class="col-7 col-outset-4 " id="lg_${long_x_pagina}"><br><br>
		<button  class="card-link btn btn-light btn-accion atras" onclick="tabPages(this,${utl_pag})">
			<i class="fa fa-arrow-left m-1"></i>Atras</button>
			<button class="card-link btn btn-primary btn-accion next " onclick="tabPages(this,${utl_pag},'${item[0].TIPO_COMPETENCIA}')">
                  Siguiente <i class="fa fa-arrow-right"></i>
              </button> 
			</div>
		</div><!-- <div class="row ">  -->
		<br><br>
	   </div>
</div>
</div>`;							   
}

});
							 
$(".container-paginas").append(html);

$(".container-paginas").append(viewHtmlAdicionalQuestions());
$.ajax({     
		    url		: 	url_api+'comportamientos/respuestasCompetencias/',/* url o donde esta el php que va a ejecutar la consulta sql */
			type	: 	'GET',/* tipo de dato enviado , como se envia */
			data 	: 	({
				id_det:IdDet
			}),
			dataType: 	"json",/*tipo de dato de respuesta*/
			async	:	false,
			success	: function(data)/*respuesta */
			{ console.log(data);
				if(data.length>0){
					
					data.forEach(item=>{
						
						if(item.ID_COMPORTAMIENTO==101){
						    $("#fortalezas").val(item.NOTA).attr("disabled",true);  
						}
						if(item.ID_COMPORTAMIENTO==102){
						    $("#oportunidades").val(item.NOTA).attr("disabled",true);  
						}
						
						if(item.ID_COMPORTAMIENTO==103){
							$("#potencial").val(item.CALIFICACION).trigger("change").attr("disabled",true);  ;
						}
						if(item.ID_COMPORTAMIENTO==104){
						  $("#cargo_ocupar").val(item.NOTA).attr("disabled",true); ;	
						}
						if(item.ID_COMPORTAMIENTO==105){
						  $("#capacitaciones").val(item.NOTA).attr("disabled",true); ;	
						}
						if(item.ID_COMPORTAMIENTO==106){
						  $("#tiempo_cargo").val(item.CALIFICACION).attr("disabled",true); ;	
						}
						if(item.ID_COMPORTAMIENTO==107){
						  $("#observaciones_generales").val(item.NOTA).attr("disabled",true); ;	
						}
					})
				}
			}
}).fail(function(error){
	console.error(error)
});
							//$(".container-paginas").append(items_barra_progreso);
							// 
$(".items_progreso_encuesta").html(barra_progreso);
							 
							//$(".paginas").height( $(document).height()*0.90);
							//viewHtmlAdicionalQuestions();  

$("button.questions").mouseover(function(e){
	e.preventDefault();

	clase			=$(this).attr("class");
	console.log(clase)
	/*SplitClass		=clase.split(" ");
    ultimaClase		=SplitClass.pop();
	UltimaClaseSplit=ultimaClase.split("_");
	numeroIndex		=UltimaClaseSplit[1];
	console.log({clase5:SplitClass[5]});
    SplitClass[5]	=SplitClass[5].replace("text","alert");
    ClassPosBtn		=SplitClass[2];
    SplitPosBtn		=ClassPosBtn.split("_");
    posicionBoton	=SplitPosBtn[1];*/
	
		$(".leyendas")
		.removeClass("alert-danger")
		.removeClass("alert-warning")
		.removeClass("alert-primary")
		.removeClass("alert-info")
		.removeClass("alert-success")
	
	if(clase.indexOf("pos_0")!=-1){
	  
		$(".leyendas").addClass("alert-danger").show();
		$(".leyendas").html(ArrLeyendas[0])
	}
	if(clase.indexOf("pos_1")!=-1){
	  
		$(".leyendas").addClass("alert-warning").show();
		$(".leyendas").html(ArrLeyendas[1])
	}
	if(clase.indexOf("pos_2")!=-1){
	  
		$(".leyendas").addClass("alert-primary").show();
		$(".leyendas").html(ArrLeyendas[2])
	}
	if(clase.indexOf("pos_3")!=-1){
	  
		$(".leyendas").addClass("alert-info").show();
		$(".leyendas").html(ArrLeyendas[3])
	}
	if(clase.indexOf("pos_4")!=-1){
	  
		$(".leyendas").addClass("alert-success").show();
		$(".leyendas").html(ArrLeyendas[4])
	}
	
	$(this).find("i").addClass('fa-size-large');
	$(this).addClass("border-info").show();	
	
	/*
	$(".leyendas")
		.removeClass("alert-danger")
		.removeClass("alert-warning")
		.removeClass("alert-primary")
		.removeClass("alert-info")
		.removeClass("alert-success")

	$(".leyendas").addClass(SplitClass[5]).show();
								

	//$(".leyendas_"+numeroIndex).html(ArrLeyendas[posicionBoton])
	console.log(ArrLeyendas[posicionBoton])
	$(".leyendas").html(ArrLeyendas[posicionBoton])
*/
});
							 
$("textarea").focus(function(){			
  $(this).val( $.trim($(this).val()) );
});
							 
$("button.questions").mouseout(function(e){ 

	$(this).find("i").removeClass('fa-size-large');
	$(this).removeClass("border-info").removeClass("rounded");

	$(".leyendas")
	.removeClass("alert-danger")
	.removeClass("alert-warning")
	.removeClass("alert-primary")
	.removeClass("alert-info")
    .removeClass("alert-success")
    .html("")

	})
							
}).catch(e=>console.error(e));

}).catch(e=> console.error(e))
		
}
				 
})
.catch(e=>{
				 console.error(e);
				 $("#view_errors").show();
				 $("#pag_1").hide();
				 $("#loading_evaluacion").hide();
				 $(".container").show();
				 
				 if(e.status){
					$(".des_error_load_evaluacion").text('Error codigo '+e.status+' , Ocurrio un error del lado del servidor');
				}else{
					$(".des_error_load_evaluacion").text(' Ocurrio un error al momento de cargar la información');
				}
				 
				 return;
			 })
		}else{
				 $("#view_errors").show();
				 $("#pag_1").hide();
				 $("#loading_evaluacion").hide();
				 $(".container").show();
				 return;
		}

		$(".salir").click(function(){
			window.close();
		});
		
		

		
	}catch(e){
		console.error(e);
		$("#view_errors").show();
	    $("#pag_1").hide();
		$("#loading_evaluacion").hide();
		$(".container").show();
		return;
	}
	
})