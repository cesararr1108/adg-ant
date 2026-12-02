// JavaScript Document

urlProg ='../models/ProgramacionCliente.php';

const TemasCarteraVencimiento=[
	
	'Seleccione',
	'Saldo Vencido',
	'Cupo Excedido',
	'Pendiente tramite documentos',
	'Otros Causas de Cartera'
]

const TemasCartera=[
	
    'Seleccione',
	'Solicita acuerdo de pago',
	'No tiene forma de pagar',
	'Solicita estado de cartera',
	'Pago por  programar',
	'Pago ya realizado',
	'Otro',
];
let causalesNoventas=[];

const cargarMotivosNoVenta=async ()=>{
	
	try{
		data={
			link:'../models/ProgramacionCliente.php',
			op:"cargarMotivosNoVenta"
		}

		resp =await enviarPeticion(data)
		causalesNoventas=resp.map(ele=>ele.motivo); 
		
	
	}catch(e){
		console.error(e)
	}
}
cargarMotivosNoVenta();

console.log({causalesNoventas})

/*
const causalesNoventas=[
 'Seleccione',
 'No da explicación',
 'No se logra contacto directo con el propietario o encargado de las compras',
 'No ha recibido visita del vendedor',
 'Temas de Cartera',
 'Precios Altos',
 'Aplaza Pedido',
 'No tiene Faltantes',
 'PQRSF Sin resolver',
 'Pedido pendiente de entrega',
 'Demoran demasiado en las entregas',
 'Ya hizo pedido HOY a la empresa',
 'Hizo Pedido a otro proveedor',
 'La gestión es por Cartera',
 'La gestión es por Pos venta',
 'Cotización',
 'Tomo pedido por web',
 'No habia inventario',
 'Otro',
 'Monto flete',
];

*/
const coloresBootstrap=['success','info','primary','warning','danger'];

const selectIndexRandon=()=>{
  const randomIndex = Math.floor(Math.random() * coloresBootstrap.length);
  // Retornar el elemento del array correspondiente al índice aleatorio
  return coloresBootstrap[randomIndex];
}


const mostrarMotivosNoventas=()=>{
	
	let p='';
	causalesNoventas.forEach((option,index)=>{
		p+=`<option value="${index}">${option}</option>` 
	});
	$("#motivo_no_venta").html(p);
	
	p2='';
	TemasCarteraVencimiento.forEach((option,index)=>{
		p2+=`<option value="${index}">${option}</option>` 
	});
	$("#motivo_no_venta_cartera").html(p2);
	
	p3='';
	TemasCartera.forEach((option,index)=>{
		p3+=`<option value="${index}">${option}</option>` 
	});
	$("#motivo_no_venta_cartera_saldo").html(p3);
	
}
//
const mostarEvidencias=async (id,id_usuario)=>{
	
	try{
		
		data={

			link:urlProg,
			op  :'obtener_ftp',
			id,
			id_usuario
		}		
//console.log(data)
		const resp=await enviarPeticion(data);
		console.log({resp});
		if(resp.length==0){ 
		 return ;				  
		}

		resp.forEach((img)=>{
			console.log(img)
			const imagen = new Image();
			imagen.src = img.img;
			
			/*
			// Dibuja la imagen en el canvas aquí
			const canvas = document.getElementById('evidencia'+img.idx);
		    const ctx = canvas.getContext('2d');
			imagen.onload = function() {
			  ctx.drawImage(imagen, 0, 0);
			};
			canvas.style.display = "block";*/
			$(".a_evidencia"+img.idx).attr("href",img.img)
			$(".evidencia"+img.idx).attr("src",img.img)

	    })		
	}catch(e){
		console.error(e)
	}

}
const asignarColorSN =(id,res)=>{
	
	res=$.trim(res);
	
	if(res=='S'){
	   ob=$("#"+id+"  div.border:contains('Si')");
	   ob.removeClass("text-gris")
	   .addClass("text-success")
	   .addClass("border-selected")
	   .addClass("border-success");
	}else{
	   ob=$("#"+id+"  div.border:contains('No')");
	   ob.removeClass("text-gris")
	   .addClass("text-danger")
	   .addClass("border-selected")
	   .addClass("border-danger");	
	}
}

const asignarColorPosventa =(id,res)=>{
	
	res=$.trim(res);
	//console.log(res);
	if(res=='S' || res=='N'){
	   
		 if(res=='S'){
		   ob=$("#"+id+"  div.border:contains('Si')") ;
		   ob.removeClass("text-gris")
		   .addClass("text-success")
		   .addClass("border-selected")
		   .addClass("border-success");
		 }else{
		   ob=$("#"+id+"  div.border:contains('No')");
		   ob.removeClass("text-gris")
		   .addClass("text-danger")
		   .addClass("border-selected")
		   .addClass("border-danger");
		 } 
		 
	}else{
		 ob=$("#"+id+"  div.border:contains('NA')");
		   ob.removeClass("text-gris")
		   .addClass("text-dark")
		   .addClass("border-selected")
		   .addClass("border-secondary");
	}
    		 
}

const asignarColorPosVenta2=(id,res)=>{
	
	res=$.trim(res);
	
	switch(res){
		case "E":
			ob=$("#"+id+"  div.border:contains('Excelente')");
 			ob.removeClass("text-gris")
		   .addClass("text-success")
		   .addClass("border-selected")
		   .addClass("border-success")
		break;
		case "B":
			ob=$("#"+id+"  div.border:contains('Bueno')");
 			ob.removeClass("text-gris")
		   .addClass("text-warning")
		   .addClass("border-selected")
		   .addClass("border-warning");
		break;
		case "R":
			ob=$("#"+id+"  div.border:contains('Regular')");
 			ob.removeClass("text-gris")
		   .addClass("text-danger")
		   .addClass("border-selected")
		   .addClass("border-danger");
		break;
		default:
			ob=$("#"+id+"  div.border:contains('NA')");
 			/*ob.removeClass("text-gris")
		   .addClass("text-dark")
		   .addClass("border-selected")
		   .addClass("border-dark");*/
		break;
    }
}

const ListarProductosSugeridos=async (idGestion)=>{
	
	data={
		op	:'ConsularProductosSugeridos',
		link:urlProg,
		id	:idGestion
	}
	productos =await enviarPeticion(data);
	
	if(productos.length>0){
	  
		table=`<table class="table table-borderless">
				<thead>
				  <tr>
					 <th>#</th>
					 <th>Producto</th>
					 <th>Presentacion</th>
					 <th>Laboratorio</th>
				  </tr>
				</thead>
			  `
		productos.forEach((linea,idx)=>{
			
			table+=`<tr>
						 <td>${(idx+1)}</td>
						 <td>${linea.descripcion}</td>
						 <td>${linea.presentacion}</td>
						 <td>${linea.lab}</tf>
				    </tr>`
		})
		
		table+=`</table>`;
		$("#productos_sugeridos").html(table);
   }
}


const listarProgramacionMes =async (codigo_sap,usuario)=>{
	
	try{
		const data={
			link: urlProg,
			op  : "listVisitas",
			codigo_sap,
			usuario
		}	
		
		let respuesta= await enviarPeticion(data);
		// console.log(respuesta)
		
		let li='';
		
		 respuesta.forEach(prog=>{
			
			 color='';
			 
		    switch(prog.estado_visita){
				case "P": color='danger'; break;
				case "V": color='info';   break;	 
				case "C": color='success';break;	 
			}	 
			 
			li+=`			
             <li class="list-group list-group-item list-group-item-action list-group-item-sm">
				<div class="row">
					<div class="col-4 text-left" >${prog.fecha_visita}</div>
					<div class="col-2 text-center" ><div class="badge-${color} badge ">${prog.estado_visita}</div></div>
					<div class="col-6 text-right">${prog.venta.substring(0,20)}</div>
				</div>
			</li>` 
		 })
		
		$("#lista-programaciones").append(li);
	}catch(e){
		console.error(e)
	}
	
}

const estadisticaPostVenta=async (codigo_sap,org,id_usuario)=>{
		
	const data={
			op:'pos-venta',
			link:'../models/Estadistica-cliente.php',
			codigo_sap,
			org,
			id_usuario,
			fecha_ini	:$("#fecha_ini").val(),
			fecha_fin	:$("#fecha_fin").val()
	}
		
	let  respuesta = await enviarPeticion(data);
	console.warn({respuesta})
	if(respuesta.length>0){
		
		respuesta=respuesta[0];
		
		$(".llego_pedido_s").text(respuesta.llego_pedido_s+"%");
		$(".llego_pedido_n").text(respuesta.llego_pedido_n+"%");
		$(".llego_pedido_na").text(respuesta.llego_pedido_na+"%");
		
		$(".llego_completo_s").text(respuesta.llego_completo_s+"%");
		$(".llego_completo_n").text(respuesta.llego_completo_n+"%");
		$(".llego_completo_na").text(respuesta.llego_completo_na+"%");
		
		$(".precio_acordado_s").text(respuesta.precio_acordado_s+"%");
		$(".precio_acordado_n").text(respuesta.precio_acordado_n+"%");
		$(".precio_acordado_na").text(respuesta.precio_acordado_n+"%");
		
		$(".llego_buen_estado_s").text(respuesta.llego_buen_estado_s+"%");
		$(".llego_buen_estado_n").text(respuesta.llego_buen_estado_n+"%");
		$(".llego_buen_estado_na").text(respuesta.llego_buen_estado_na+"%");
		
		$(".surtido_venta_na").text(respuesta.surtido_venta_na+"%");
		$(".surtido_venta_e").text(respuesta.surtido_venta_e+"%");
		$(".surtido_venta_b").text(respuesta.surtido_venta_b+"%");
		$(".surtido_venta_r").text(respuesta.surtido_venta_r+"%");
		
		$(".servicio_venta_na").text(respuesta.servicio_venta_na+"%");
		$(".servicio_venta_e").text(respuesta.servicio_venta_e+"%");
		$(".servicio_venta_b").text(respuesta.servicio_venta_b+"%");
		$(".servicio_venta_r").text(respuesta.servicio_venta_r+"%");	
		
		$(".precio_venta_na").text(respuesta.precio_venta_na+"%");
		$(".precio_venta_e").text(respuesta.precio_venta_e+"%");
		$(".precio_venta_b").text(respuesta.precio_venta_b+"%");
		$(".precio_venta_r").text(respuesta.precio_venta_r+"%");	
	}
		
}

let comentarios ={
	comentario_venta:'',
	comentario_cartera:'',
	comentario_juridica:'',
	comentario_gerencia:''
} 

const actualizacionEstados =async (tipo,idvis)=>{

  const data={
	 link : urlProg,
	 op   : 'RevisionJefes',
	 tipo,
	 idvis
  }
 // console.log(data)
  const respuesta=await enviarPeticion(data);	
  
  if(respuesta.ok){
	  $(".msj-revision").show();
	  
	  area='';
	  
	  switch(tipo){
		case "V": area=" VENTAS "	; break;
		case "C": area=" CARTERA "	; break; 
		case "J": area=" JURIDICA "	; break; 
	  }
	  
	  $("#area-revision").text(area);
	  setTimeout(function(){
		   $(".msj-revision").hide();
	  },5000)
  }
}

const abrirGestion =async (id)=>{
	
	try{
		const data={
			link: urlProg,
			op  : "GestionVisitas",
			id
		}
		showLoadingSwalAlert2();
		let respuesta= await enviarPeticion(data);
			console.log(respuesta)
		if(respuesta.length==0){
		  return ;  
		}
		respuesta=respuesta[0];

			let tipo ='';
			//Revision al entrar a la gestion
			switch($("#g_rol_id").val()){
				case '1':{//Ventas
					if(respuesta.REVISION_VENTAS   == '0'){actualizacionEstados('V',id)}
				}break;
				case '3':{//Ventas
					if(respuesta.REVISION_VENTAS   == '0'){actualizacionEstados('V',id)}
				}break;
				case '13':{//Coordinadores contact center
					if(respuesta.REVISION_VENTAS   == '0'){actualizacionEstados('V',id)}
				}break;
				case '17':{//Cartera 
					if(respuesta.REVISION_CARTERA  == '0'){actualizacionEstados('C',id)}
				}break;
				case '18':{//Juridica
					if(respuesta.REVISION_JURIDICA == '0'){actualizacionEstados('J',id)}
				}break;
		  }//		
			
		   $("#g_fecha").text(respuesta.FECHA_VISITA);
		   $("#g_cliente").text(respuesta.NOMBRES);
		   $("#g_razon").text(respuesta.RAZON_COMERCIAL);
		   $("#g_ciudad").text(respuesta.CIUDAD);
		   
		   //Vendedor
		   $("#g_vis_id").val(id);
		   $("#g_vendedor").html(respuesta.NOMBRE_VENDEDOR);
		   $("#g_email").html(respuesta.EMAIL_VENDEDOR);
		   $("#g_usr_id_vis").val(respuesta.ID_V);
		   if(respuesta.ESTADO_VISITA!='V' && respuesta.ESTADO_VISITA!='C'){
			 $("#area-estado-gestion").show();
			 dissminSwal();
		     return;	  
		   }
		
		   mostarEvidencias(id,$("#g_usr_id_vis").val());
		   //
		   switch($.trim(respuesta.VENTA_CONCLUIDA_POR)){
			   case "Visita":
		       $(".tipo_gesion_v")
					   .removeClass("text-gris")
					   .addClass("text-success")
					   .addClass("border-selected")
					   .addClass("border-success");
			   break;
			   case "Whatsapp":
			       $(".tipo_gesion_w")
					   .removeClass("text-gris")
					   .addClass("text-success")
					   .addClass("border-selected")
					   .addClass("border-success");
			   break;
			   case "LLamada":
			       $(".tipo_gesion_l")
					   .removeClass("text-gris")
					   .addClass("text-success")
					   .addClass("border-selected")
					   .addClass("border-success");
			   break;
			   case "No gestionado":
			       $(".tipo_gesion_n")
					   .removeClass("text-gris")
					   .addClass("text-success")
					   .addClass("border-selected")
					   .addClass("border-success");
			   break;
		   }
			
		color_s_n ="";  
		
		//$("#g_contesto  div.border:contains('"+respuesta.CONTESTO.trim()+"')")				   
		asignarColorSN('g_contesto',respuesta.CONTESTO);	
		asignarColorSN('g_hubo_contacto',respuesta.CONTACTO);
		asignarColorSN('g_hubo_venta',respuesta.PIDIO_VENTA);
		
		if(respuesta.PIDIO_VENTA=='N'){
		   
			if(respuesta.MOTIVO_NO_PIDIO>0){

			   $(".motivos_no_ventas_select").show();

			   $("#motivo_no_venta").show();
			   $("#motivo_no_venta").val(respuesta.MOTIVO_NO_PIDIO);

			   if(respuesta.MOTIVO_NO_PIDIO==4){

				  $("#motivo_no_venta_cartera").show();
				  $("#motivo_no_venta_cartera").val(respuesta.MOTIVOS_CARTERA);

				  if(respuesta.MOTIVOS_CARTERA==1){
					 $("#motivo_no_venta_cartera_saldo").show();
					 $("#motivo_no_venta_cartera_saldo").val(respuesta.MOTIVOS_SALDO_VENCIDO);
				  }
			   }		
			}

		}
		
		
		asignarColorSN('logro_objetivo',respuesta.LOGRO_OBJETIVO);
		asignarColorSN('invito_evento',respuesta.INVITO_EVENTO); 
		asignarColorPosventa('g_tiempo_acordado',respuesta.LLEGO_PEDIDO);
		asignarColorPosventa('g_llego_completo',respuesta.LLEGO_COMPLETO);
		asignarColorPosventa('g_llego_precio_acordado',respuesta.PRECIO_ACORDADO);
		asignarColorPosventa('g_buen_estado',respuesta.LLEGO_BUEN_ESTADO);
		asignarColorPosVenta2('g_surtido',respuesta.SURTIDO_VENTA);
		asignarColorPosVenta2('g_servicio',respuesta.SERVICIO_VENTA);
		asignarColorPosVenta2('g_precio',respuesta.PRECIO_VENTA);
		
		$("#objetivo_cartera").val(respuesta.OBJETIVO_CARTERA);
		$("#logro_cartera").val(respuesta.LOGRO_CARTERA);
		$("#objetivo_juridica").val(respuesta.OBJETIVO_JURIDICA);
		$("#logro_juridica").val(respuesta.LOGRO_JURIDICA);
		//comentarios venta
		$("#nota-surtido").val(respuesta.TEXTO_SURTIDO);
		$("#nota-servicio").val(respuesta.TEXTO_SERVICIO);
		$("#nota-precio").val(respuesta.TEXTO_PRECIO);
		//POTENCIAL DE COMPRA
		$("#g_potencial").text(formatNumberES(respuesta.POTENCIAL,0,'$'));
		$("#g_potencial_ant").text(formatNumberES(respuesta.POTENCIAL_ANT,0,'$'));
		//FECHAS DE LA GESTION
		$("#g_fecha_ini").text(respuesta.FECHA_INI_GESTION);
		$("#g_fecha_final").text(respuesta.FECHA_VISITO);
		
		$("#g_nombre_contacto").text(respuesta.NOMBRE_CONTACTO);
		
		if(respuesta.ESTADO_VISITA=='C'){
		   estado_gestion='Contactada'
		}else if(respuesta.ESTADO_VISITA=='P'){
				 estado_gestion='No gestionada'
				 }else{
					 estado_gestion='Gestionada sin contacto'
				 }
		
		$("#g_estado_gestion").text(estado_gestion);
		
		//comentarios 
		comentarios.comentario_venta    =respuesta.COMENTARIO_VENTA;
		comentarios.comentario_cartera  =respuesta.COMENTARIO_CARTERA;
		comentarios.comentario_juridica =respuesta.COMENTARIO_JURIDICA;
		comentarios.comentario_gerencia =respuesta.COMENTARIO_GERENCIA;
		
		if(comentarios.comentario_venta!=''){
		   $(".flag-comment-ventas").show();  
		}
		if(comentarios.comentario_cartera!=''){
		   $(".flag-comment-cartera").show();  
		}
		if(comentarios.comentario_juridica!=''){
		   $(".flag-comment-juridica").show();  
		}
		if(comentarios.comentario_gerencia!=''){
		   $(".flag-comment-gerencial").show();  
		}
		
		ListarProductosSugeridos(id);
		presupuestoVentas(respuesta.CODIGO_SAP);
		presupuestoCartera(respuesta.CODIGO_SAP);
		
		listarProgramacionMes(respuesta.CODIGO_SAP,respuesta.ID_V)
		
		estadisticaPostVenta( respuesta.CODIGO_SAP,'2000',respuesta.ID_V );
		dissminSwal();
		
		if(respuesta.CODIGO_SAP!='0'){
		 
		HistoriaProgClientes (
							   respuesta.CODIGO_SAP,
							   $("#Org").val(),
							   true,
								{
									orientacion:'v',
									propLabel:'mes',
									valorLabel:'n',
									idCanvas:'gfx_programacion_mes'
								 }
							   );
 		ventasSemestral( respuesta.CODIGO_SAP,
						 $("#Org").val(),
						 true,
							{
								orientacion:'h',
								propLabel:'',
								valorLabel:'',
								idCanvas:'gfx_compras_mes'
							 });	
			
		}

		
		
	}catch(e){
		console.error(e);
		dissminSwal();
	}

}


const presupuestoCartera=async (codigo_sap)=>{
	try{
		data={
			link  	: urlProg,
			op		: 's_presupuesto_cartera',
			codigo_sap
		}
		
		$("#p_cartera,#c_cartera").html(`<div class="spinner-border"></div>`);
		const respuesta=await enviarPeticion(data);
		//console.log(respuesta[0].presupuesto)
		$("#p_cartera").text(formatNum(respuesta[0].presupuesto,'$'));
		$("#c_cartera").text(formatNum(respuesta[0].recaudo,'$'));
		
		pcj=0;
		
		if(respuesta[0].recaudo>0){
		   pcj= Math.round( ((respuesta[0].recaudo/respuesta[0].presupuesto )*100)*100 )/100
		}
		
		$("#pcj_cartera").text(pcj+"%");
		
		
		
	}catch(e){
		console.error(e)
	}
}


const presupuestoVentas= async (codigo_sap)=>{
	
	try{
		data={
			link  	: urlProg,
			op		: 's_presupuesto_ventas',
			codigo_sap
		}
		$("#p_venta,#c_venta").html(`<div class="spinner-border"></div>`);
		const respuesta=await enviarPeticion(data);
		
		$("#p_venta").text(formatNum(respuesta[0].presupuesto,'$'));
		$("#c_venta").text(formatNum(respuesta[0].ejecutado,'$'));
		
		pcj=0;
		
		if(respuesta[0].ejecutado>0){
		   pcj= Math.round( ((respuesta[0].ejecutado/respuesta[0].presupuesto )*100)*100 )/100
		}
		
		$("#pcj_venta").text(pcj+"%");
		
	}catch(e){
		console.error(e)
	}
}

const guardarComentarios=async ()=>{
	
	try{
		const data={
			op			:'Comentarios',
			link  		: urlProg,
			comentario	:$("#message-text").val(),
			idvis		:$("#g_vis_id").val(),
			tipo 		:$("#tipo_comentario").val()
		}
		$("input,textarea,select,button").attr("disabled",true)
		const respuesta=await enviarPeticion(data);
		$("input,textarea,select,button").attr("disabled",false)
		
		if(respuesta.ok){
		   Swal.fire("Mensaje de respuesta","Se agrego el comentario correctamente!","success")   
			
			if($("#tipo_comentario").val()=='CVentas'){
			   $(".flag-comment-ventas").show();  
			   comentarios.comentario_venta=$("#message-text").val()
			}
			if($("#tipo_comentario").val()=='CCartera'){
			   $(".flag-comment-cartera").show();
			   comentarios.comentario_cartera=$("#message-text").val()
			}	
			if($("#tipo_comentario").val()=='CJuridica'){
			   $(".flag-comment-juridica").show(); 
			   comentarios.comentario_juridica=$("#message-text").val()
			}
			if($("#tipo_comentario").val()=='CGerente'){
			   $(".flag-comment-gerencial").show();
			   comentarios.comentario_gerencia=$("#message-text").val()
			}
			
		}else{
			Swal.fire("Mensaje de respuesta","Se genrero un error al agregar el comentario!","error")   
		}
		$("#ModalComentarios").modal("hide");
		$("#tipo_comentario").val('');
		$("#des_tipo_comentario").text('');
		$("#message-text").val('');
		$("#ModalComentarios").modal("show");
		
	}catch(e){
		console.error(e)
		Swal.fire("Mensaje de respuesta","Error interno en el servidor","error") 
		$("input,textarea,select,button").attr("disabled",false)
	}

}

const  EnviarMail=async (id,dpto)=>{
	
	try{
		const data={
			link  : urlProg,
			op    : 'EnviarMail',
			idvis : id,
			dpto  : dpto
		}
		$("button,input,a").attr("disabled",true);
		const respuesta=await  enviarPeticion(data);
		$("button,input,a").attr("disabled",false);		
	}catch(e){
		console.error(e)
	}

}


$(function(){

	abrirGestion( $("#g_vis_id").val() );
	
	mostrarMotivosNoventas();
	
	$(".btn-comentario").click(function(){
		
		$("#message-text").val('');
		
		let id=$(this).attr("id");
		
		switch(id){
			case 'img-pos-venta':
				$("#des_tipo_comentario").text('venta');
				$("#tipo_comentario").val('CVentas');
				$("#message-text").val(comentarios.comentario_venta);
			break;
			case 'img-cartera':
				$("#des_tipo_comentario").text('cartera');
				$("#tipo_comentario").val('CCartera');
				$("#message-text").val(comentarios.comentario_cartera);
			break;
			case 'img-juridica':
				$("#des_tipo_comentario").text('juridica');
				$("#tipo_comentario").val('CJuridica');
				$("#message-text").val(comentarios.comentario_juridica);
			break;
			case 'img-gerencial':
				$("#des_tipo_comentario").text('gerencial');
				$("#tipo_comentario").val('CGerente');
				$("#message-text").val(comentarios.comentario_gerencia);
			break;
	    }
		
		$("#ModalComentarios").modal("show");
		
    });
	
	
	$("#cancelar-comentario").click(function(){
		$("#ModalComentarios").modal("hide");
		$("#tipo_comentario").val('');
		$("#des_tipo_comentario").text('');
		$("#message-text").val('');
	})
	$("#guardar-comentario").click(function(){
		
		const comentario=$.trim( $("#message-text").val() ) ;
		
		if($("#tipo_comentario").val()!=''){
		   
			if(comentario.length>0){
			   guardarComentarios()
			}
		}
	})	
	
});
/*
$(function(){
	$("#g_criterio_cartera").hide();
	$("#g_criterio_venta").hide();
	AbrirGestion($("#g_vis_id").val());
	$("#CVentas").hide();
	$("#CCartera").hide();
	$("#CJuridica").hide();
	$("#CGerente").hide();
    
    $("#g_pidio").change(function(){
         if($(this).val()=='N'){$("#g_criterio_venta").show();}else{$("#g_criterio_venta").hide();}
    });
    $("#g_recaudo").change(function(){
         if($(this).val()=='N'){$("#g_criterio_cartera").show();}else{$("#g_criterio_cartera").hide();}
    }); 
});

function Guardar(){
   //Aqui se guarda la gestion realizada
   var id                = $("#g_vis_id").val();
   let g_tipo_prog		 = $("#g_tipo_prog").val();
   //CARTERA
   var recaudo_cartera   = $("#g_recaudo").val();
   var motivo_no_recaudo = $("#g_criterio_cartera").val(); 
   var tipo_recaudo      = $("#TipoRecaudo").val();
   var logro_cartera     = $("#g_log_car").val();
   //VENTAS
   var pidio_venta       = $("#g_pidio").val();
   var motivo_no_pidio   = $("#g_criterio_venta").val();
   var servicio_venta    = $("#g_servicio").val();
   var precio_venta      = $("#g_precio").val();
   var surtido_venta     = $("#g_surtido").val();
   
   var texto_surtido     = $("#t_surtido").val();
   var texto_servicio    = $("#t_servicio").val();
   var texto_precio      = $("#t_precio").val();
   
   var logro_venta       = $("#g_log_ven").val();
   //JURIDICA   
   var logro_juridica    = $("#g_log_jur").val();
   var usr_id            = $("#g_usr_id").val();
   var usr_id_vis        = $("#g_usr_id_vis").val();
   //ENCUESTAS DE POSVENTA
   var llego_pedido     =$("#llego_pedido").val();
   var llego_completo   =$("#llego_completo").val();
   var precio_acordado  =$("#precio_acordado").val();
   var llego_buen_estado = $("#llego_buen_estado").val();
   let sw_gestion_realizada=1;
   let sw=true;
	
	if(g_tipo_prog='POSVENTA'){

		if(llego_pedido === null && 
		   llego_completo === null && 
		   llego_buen_estado === null
		  ){
		   	sw_gestion_realizada=0;
		   }else if(
		   	   llego_pedido === null ||
			   llego_completo === null ||
			   llego_buen_estado === null
		   ){
		
			   swal('Oops..!',"Debe completar los datos de POSVENTA!",'error'); 
			   sw=false;
		   }
		
	}
	
if(sw){
	
   if(usr_id == usr_id_vis){
	   
	   $.ajax({
			 url    : "../models/ProgramacionCliente.php",
			 global : false,
			 type   : "POST", 
			 data   : ({ 
				op                : 'Actualizar',
				id                : id,
				motivo_no_recaudo : motivo_no_recaudo,
				recaudo_cartera   : recaudo_cartera,
				logro_cartera     : logro_cartera,
				tipo_recaudo      : tipo_recaudo,
				pidio_venta       : pidio_venta,
				motivo_no_pidio   : motivo_no_pidio,
				surtido_venta     : surtido_venta,
				servicio_venta    : servicio_venta,
				precio_venta      : precio_venta,
				logro_venta       : logro_venta,
				logro_juridica    : logro_juridica,
				llego_pedido      : llego_pedido,
				llego_completo    : llego_completo,
				llego_buen_estado:llego_buen_estado,
				precio_acordado   : precio_acordado,
				texto_surtido     : texto_surtido,
				texto_servicio    : texto_servicio,
				texto_precio      : texto_precio,
				sw_gestion_realizada:sw_gestion_realizada
			 }),
			 dataType: "html",
			 async:false,
			 success: function(data){ 
			   if(data==1){
				swal('Excelente!','Información guardada satisfactoriamente!','success');
			   }else{
				swal('Oops..!','Error al actualizar registro verifique e intente nuevamente!','error'); 
			   }
			 }
	   }).always(function(data){
		  console.log(data); 
	   });
   }else{
    swal('Excelente!','La informacion base no se modifica!','success');
   }
}
 
}


const  deleteFileLocal=async (archivo)=>{
	
  try{
		data={

			link:'../models/ProgramacionCliente.php',
			op  :'delete_local',
			archivo:archivo
		}	

		const resp=await  enviarPeticion(data);
	  
	   
  }catch(e){
	  console.error(e)
  }
	
}


function DescargarFtp(idx,e){
	
		
	id=$("#g_vis_id").val();
	id_usuario=$("#g_usr_id").val();
	archivo= "evidencia_whatsapp_"+id+"_"+id_usuario+"-"+idx+".png";

	
   $.ajax({     
		    url		: 	"../models/ProgramacionCliente.php",
			global	: 	false,
			type	: 	"POST",
			data 	: 	({op:"descargar_evidencia",archivo:archivo}),
			dataType: 	"html",
			async	:	false,
		    beforeSend:function(){
				
			},
			success	: function(data)
			{ 
				var a = document.createElement('a');

				a.download = 'https://181.49.157.130:8056/evidencias_gestion_programacion/'+archivo;
				a.target = '_blank';
				a.href= 'https://181.49.157.130:8056/evidencias_gestion_programacion/'+archivo;
				a.click();
				
			}
		  }).fail(function(data){
			  console.error(data);
		  });
	
}





function AbrirGestion(ob){//alert(ob);
	$.ajax({
		 url : "../models/ProgramacionCliente.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
			op : "GestionVisitas",
			id : ob
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ //alert(data);	
			 console.log(data);
		   //ENCUESTA DE POSVENTA
		  // mostarEvidencias(ob,data[0].ID_V);
			 
		   //Cliente
		   $("#g_fecha").html(data[0].FECHA_VISITA);
		   $("#g_cliente").html(data[0].NOMBRES);
		   $("#g_razon").html(data[0].RAZON_COMERCIAL);
		   $("#g_ciudad").html(data[0].CIUDAD);			 
			 
			 
		   $("#venta_concluida_por").val(data[0].VENTA_CONCLUIDA_POR);
		   $("#llego_completo").val(data[0].LLEGO_COMPLETO);
		   $("#llego_pedido").val(data[0].LLEGO_PEDIDO);
		   $("#precio_acordado").val(data[0].PRECIO_ACORDADO);
		   $("#llego_buen_estado").val(data[0].LLEGO_BUEN_ESTADO);
		   $("#g_tipo_prog").val($.trim(data[0].TIPO_PROGRAMACION)); 

		   //Vendedor
		   $("#g_usr_id_vis").val(data[0].ID_V);
		   $("#g_vendedor").html(data[0].NOMBRE_VENDEDOR);
		   $("#g_email").html(data[0].EMAIL_VENDEDOR);
		   //Objetivos
		   $("#g_obj_ven").val(data[0].OBJETIVO_VENTA);//Ventas
		   $("#g_obj_car").val(data[0].OBJETIVO_CARTERA);//Cartera
		   $("#g_obj_jur").val(data[0].OBJETIVO_JURIDICA);//juridica
		   //Logros
		   $("#g_log_ven").val(data[0].LOGRO_VENTA);//Ventas
		   $("#g_log_car").val(data[0].LOGRO_CARTERA);//Cartera
		   $("#g_log_jur").val(data[0].LOGRO_JURIDICA);//juridica
		   //Textos
		   $("#t_precio").val(data[0].TEXTO_PRECIO);
		   $("#t_surtido").val(data[0].TEXTO_SURTIDO);
		   $("#t_servicio").val(data[0].TEXTO_SERVICIO);
		   //Comentarios Jefes
		   //Comentarios cartera
		   if(data[0].COMENTARIO_CARTERA!=''){
			   $("#ImgCartera").attr('src','../resources/icons/ProgCartera1.png');
			   $("#ImgCartera").attr('title','Tiene un comentario realizado por el Jefe de Cartera');
			   $("#g_comentario_cartera").html(data[0].COMENTARIO_CARTERA);
		   }
		   //Comentarios ventas
		   if(data[0].COMENTARIO_VENTA!=''){
			   $("#ImgVentas").attr('src','../resources/icons/ProgVentas1.png');
			   $("#ImgVentas").attr('title','Tiene un comentario realizado por el Jefe de Ventas');
			   $("#g_comentario_ventas").html(data[0].COMENTARIO_VENTA);
		   }
		   //Comentarios juridica
		   if(data[0].COMENTARIO_JURIDICA!=''){
			   $("#ImgJuridica").attr('src','../resources/icons/ProgJuridica1.png');
			   $("#ImgJuridica").attr('title','Tiene un comentario realizado por el Jefe Juridico');
			   $("#g_comentario_juridica").html(data[0].COMENTARIO_JURIDICA);
		   }
		   //Comentarios gerente general
		   if(data[0].COMENTARIO_GERENCIA!=''){
		     $("#ImgGerente").attr('src','../resources/icons/ProgComentario1.png');
			 $("#ImgGerente").attr('title','Tiene un comentario realizado por el Gerente General');
			 $("#g_comentario_gerente").html(data[0].COMENTARIO_GERENCIA);
		   }
		   //Encuesta Ventas
		   $("#g_precio").val(data[0].PRECIO_VENTA); //Precio
		   $("#g_servicio").val(data[0].SERVICIO_VENTA); //Servicio
		   $("#g_surtido").val(data[0].SURTIDO_VENTA);  //Surtido
		   $("#g_pidio").val(data[0].PIDIO_VENTA);    //Pidio
		   if(data[0].PIDIO_VENTA =='N'){
			 $("#g_criterio_venta").show(); 
		     $("#g_criterio_venta").val(data[0].MOTIVO_NO_PIDIO); 
		   }
		   //Encuesta Cartera
		   $("#g_recaudo").val(data[0].RECAUDO_CARTERA);
		   if(data[0].RECAUDO_CARTERA=='N'){
			 $("#g_criterio_cartera").show(); 
		     $("#g_criterio_cartera").val(data[0].MOTIVO_NO_RECAUDO);
		   }
		   $("#TipoRecaudo").val(data[0].TIPO_RECAUDO_CARTERA);
		   
		   
		   //Revision al entrar a la gestion
		   switch($("#g_rol_id").val()){
			   case '3':{//Ventas
				   if(data[0].REVISION_VENTAS   == '0'){ActualizarEstado('V',ob);}
			   }break;
			   case '13':{//Coordinadores contact center
				   if(data[0].REVISION_VENTAS   == '0'){ActualizarEstado('V',ob);}
			   }break;
			   case '17':{//Cartera
			        
			       if(data[0].REVISION_CARTERA  == '0'){ActualizarEstado('C',ob);}
			   }break;
			   case '18':{//Juridica
			       if(data[0].REVISION_JURIDICA == '0'){ActualizarEstado('J',ob);}
			   }break;
		   }//
		    //verifico el tipo de 
				
		    if($.trim(data[0].TIPO_PROGRAMACION)=='POSVENTA'){
			  
				$(".no_posventa").hide();
				
			}else{
				$(".no_posventa").show();
			}
		    
		 }
    });
}
function ActualizarEstado(tipo,idvis){
 $.ajax({
	     url : "../models/ProgramacionCliente.php",
		 global: false,
		 type: "POST",
		 data : ({ 
					op	  : 'RevisionJefes',
					tipo  : tipo,
					idvis : idvis
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){}
 });
}
function Comentario(op){
 var sw = 0;
 var dialog     = '';
 var id_vis     = $("#g_vis_id").val();
 var cliente    = $("#g_cliente").html();
 var fhvisita   = $("#g_fecha").html();
 var email      = $("#g_email")
 var objetivos  = '';
 var logros     = '';
 var comentario = '';
 switch(op){
  case 'V':{//Comentarios Ventas
	 if($("#g_rol_id").val()==3 || $("#g_rol_id").val()==13){
		 sw = 1;
		 $("#g_comentario_ventas").attr('readonly',false);
		 objetivos  = $("#g_obj_ven").val(); 
		 logros     = $("#g_log_ven").val();
		 comentario = "g_comentario_ventas";
	 }
	 dialog = 'CVentas';   
  }break;
  case 'C':{//Comentario Cartera
    if($("#g_rol_id").val()==17){
		 sw = 1;
		 $("#g_comentario_cartera").attr('readonly',false);
	 }
	 dialog = 'CCartera';
	 objetivos  = $("#g_obj_car").val(); 
	 logros     = $("#g_log_car").val();
	 comentario = "g_comentario_cartera";
  }break;
  case 'J':{//Cometario Juridica
    if($("#g_rol_id").val()==18){
		 sw = 1;
		 $("#g_comentario_juridica").attr('readonly',false);
	 }
	 dialog = 'CJuridica';
	 objetivos  = $("#g_obj_jur").val(); 
	 logros     = $("#g_log_jur").val();
	 comentario = "g_comentario_juridica";
  }break;
  case 'G':{//Comentario Gerente
    if($("#g_rol_id").val()==19 || $("#g_rol_id").val()==1 || $("#g_rol_id").val()==13){
		 sw = 1;
		 $("#g_comentario_gerente").attr('readonly',false);
	 }
	 dialog = 'CGerente';
	 comentario = "g_comentario_gerente";
  }break;
 }
 $("#"+dialog).dialog({ 
    title: 'Comentarios gerenciales',
    modal:true,
    width: 450,
    height: 400,
	buttons: {
	"Guardar":function(){		
				  if(sw==1){	 
					//Aqui se guarda el comentario
					 $.ajax({
							url : "../models/ProgramacionCliente.php",
							global: false,
							type: "POST",
							data : ({ 
								op			: 'Comentarios',
								tipo        : dialog,
								idvis		: id_vis,
								comentario  : $("#"+comentario).val(),
								email       : $("#g_email").html()
							}),
							dataType: "html",
							async:false,
							success: function(data){
							  if(data=='ok'){
								  swal('Excelente!','Comentario creado satisactoriamente!','success');
								  EnviarMail(id_vis,dialog);
							  }
							}	
					 });
				  }else{
					alert('Solo el jefe de esta area puede editar el contenido');
				  }
	}},
   resizable : false});
}

function EnviarMail(id,dpto){
 $.ajax({
		url : "../models/ProgramacionCliente.php",
		global: false,
		type: "POST",
		data : ({ 
			op    : 'EnviarMail',
			idvis : id,
			dpto  : dpto
		}),
		dataType: "html",
		async:false,
		success: function(data){
		  
		}	
 });
}*/