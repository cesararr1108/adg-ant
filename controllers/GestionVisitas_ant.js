// JavaScript Document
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
	var a = document.createElement('a');

	a.download = 'https://dfnas.pwmultiroma.com/evidencias_gestion_programacion/'+archivo;
	a.target = '_blank';
	a.href= 'https://dfnas.pwmultiroma.com/evidencias_gestion_programacion/'+archivo;
	a.click();
				
	/*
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
				
			}
		  }).fail(function(data){
			  console.error(data);
		  });*/
	
}



const mostarEvidencias=async (id,id_usuario)=>{
	
	try{

		data={

			link:'../models/ProgramacionCliente.php',
			op  :'obtener_ftp',
			id,
			id_usuario
		}		

		const resp=await enviarPeticion(data);

		if(resp.length==0){ $("#collapseExample").html(`<div class="alert alert-danger"><i class="
glyphicon glyphicon-exclamation-sign m-2"></i> Sin evidencias!</div>`);
		 return ;				  
		}
		
		$("canvas").hide();
		
		resp.forEach((img)=>{
			
		    $(".botones_acction"+img.idx).show(); 
		    $("#evidencia"+img.idx).addClass("subido");
			
			const imagen = new Image();
			imagen.src = img.img;				 

			// Dibuja la imagen en el canvas aquí
			const canvas = document.getElementById('evidencia'+img.idx);
		    const ctx = canvas.getContext('2d');
			imagen.onload = function() {
			  ctx.drawImage(imagen, 0, 0);
			};
			canvas.style.display = "block";
	    })		
	}catch(e){
		console.error(e)
	}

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
		   mostarEvidencias(ob,data[0].ID_V);
		   $("#venta_concluida_por").val(data[0].VENTA_CONCLUIDA_POR);
		   $("#llego_completo").val(data[0].LLEGO_COMPLETO);
		   $("#llego_pedido").val(data[0].LLEGO_PEDIDO);
		   $("#precio_acordado").val(data[0].PRECIO_ACORDADO);
		   $("#llego_buen_estado").val(data[0].LLEGO_BUEN_ESTADO);
		   $("#g_tipo_prog").val($.trim(data[0].TIPO_PROGRAMACION)); 
		   //Cliente
		   $("#g_fecha").html(data[0].FECHA_VISITA);
		   $("#g_cliente").html(data[0].NOMBRES);
		   $("#g_razon").html(data[0].RAZON_COMERCIAL);
		   $("#g_ciudad").html(data[0].CIUDAD);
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
}