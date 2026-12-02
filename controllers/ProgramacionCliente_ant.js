// JavaScript Document
//FUNCIONES PARA MONTAR EVIDENCIAS DW WP
// JavaScript Document
//
const PrevisualizarImagen=(pasteEvent, callback)=>{
	
	if(pasteEvent.clipboardData == false){
        if(typeof(callback) == "function"){
            callback(undefined);
        }
    };

    var items = pasteEvent.clipboardData.items;

    if(items == undefined){
        if(typeof(callback) == "function"){
            callback(undefined);
        }
    };

    for (var i = 0; i < items.length; i++) {
        // Skip content if not image
        if (items[i].type.indexOf("image") == -1) continue;
        // Retrieve image on clipboard as blob
        var blob = items[i].getAsFile();

        if(typeof(callback) == "function"){
            callback(blob);
        }
    }
}


//FUNCION QUE PEGA UNA IMAGEN COPIADA EN EL PORTAPAPELES CON CANVAS

const pasteClipboard=(e,id)=>{

    PrevisualizarImagen(e, function(imageBlob){
        // If there's an image, display it in the canvas
        if(imageBlob){
            var canvas = document.getElementById(id);
            var ctx = canvas.getContext('2d');
            
            // Create an image to render the blob on the canvas
            var img = new Image();

            // Once the image loads, render the img on the canvas
            img.onload = function(){
                // Update dimensions of the canvas with the dimensions of the image
                canvas.width = this.width;
                canvas.height = this.height;

                // Draw the image
                ctx.drawImage(img, 0, 0);
				
				canvas.classList.add("llena");

            };

            // Crossbrowser support for URL
            var URLObj = window.URL || window.webkitURL;

            // Creates a DOMString containing a URL representing the object given in the parameter
            // namely the original Blob
            img.src = URLObj.createObjectURL(imageBlob);
        }
    });	
	
}


function DescargarFtp(idx){
	
		
	id=$("#g_vis_id").val();
	id_usuario=$("#idUser").val();
	archivo= "evidencia_whatsapp_"+id+"_"+id_usuario+"-"+idx+".png";
	console.log(archivo)
	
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

				a.download = 'https://dfnas.pwmultiroma.com/evidencias_gestion_programacion/'+archivo;
				a.target = '_blank';
				a.href= 'https://dfnas.pwmultiroma.com/evidencias_gestion_programacion/'+archivo;
				a.click();
				
			}
		  }).fail(function(data){
			  console.error(data);
		  });
	
}



//OBTIENE EL CONEXTO DE UN CAVAS
const getContextCanvas=(id)=>{
  
	canvas =document.getElementById(id);
	return canvas.getContext('2d');
}

const deleteConextoCanvas=(idx)=>{

	canvas =document.getElementById("evidencia"+idx);
	let contexto=canvas.getContext('2d');
	contexto.clearRect(0,0,canvas.width,canvas.height);
	canvas.classList.remove("llena");
	//e.preventDefault();
}

//sube al servidor una imagen al servidor 
const ServiceUploadFiles=(data)=>{

 return new Promise((resolve,reject)=>{
		
	
		$.ajax({     
		    url		: 	data.url,
			global	: 	false,
			type	: 	"POST",
			data 	: 	({op        :data.op,
						  imagen	:data.imagen,
						  id_gestion:data.id_gestion,
						  idx		:data.idx
						 }),
			dataType: 	"json",
			async	:	true,
			success	: function(data)
			{ 
				resolve(data)
			}
		}).fail(function(error){
			reject(error)
			console.error(error)
		})
		
	});
	
}


const guardarEvidencias =async (id,Arrevidencias)=>{
	
	ids=['evidencia1','evidencia2','evidencia3'];
	
	try{

		data={
			link:'../models/ProgramacionCliente.php',
			op:'U_ENV_WP',
			evidencias:Arrevidencias,
			id
		}
		const resp=await enviarPeticion(data);	
		
		ids.forEach((item,idx)=>{
			$("#"+item).removeClass("subido").removeClass("lleno");
			$(".botones_acction"+(idx+1)).hide();
			$(".canvas").show();
			deleteConextoCanvas((idx+1))			
		})

	
	}catch(e){
		console.error(e)
	}
	
}


const eliminarSoporte=async (idx,e)=>{
	
	data={
		idx,
		link:'../models/ProgramacionCliente.php',
		op  :'delete_ftp',
		id  :$("#g_vis_id").val()
	}
	
	const resp=await enviarPeticion(data);
	
	if(resp.ok){
		$("#evidencia"+idx).removeClass("subido").removeClass("lleno");
		$(".botones_acction"+idx).hide();
		$(".canvas").show();
		deleteConextoCanvas(idx)
	}

}

const subirImagen =async (id,idx)=>{
	
	try{
		const $canvas= document.getElementById(id);
		const img    = $canvas.toDataURL("image/png");

		dataReq={
			imagen:img,
			url:'../models/ProgramacionCliente.php',
			op :'subirImgWhatsApp',
			id_gestion :$("#g_vis_id").val(),
			idx
		}

        $("button,a,select,input").prop("disabled",true);
		resp=await  ServiceUploadFiles(dataReq)
	
		if(resp.ok){
		   
		  $(".botones_acction"+idx).show();
		  //  $("#evidencia"+idx).hide()
		  $(".card_p"+idx).find("canvas").addClass("subido");
		}
		$("button,a,select,input").prop("disabled",false);
			
	}catch(e){
		    console.error(e)
		    $("button,a,select,input").prop("disabled",false)
			$(".card_p"+idx).html('<div class="alert alert-danger"><i class="fa fa-alert"></i>Ha ocurrido un error al guardar esta imagen</div>');
	}

	
}

const mostrarEvidencias=async (id)=>{
	console.log(id);
	try{

		id_usuario=$("#idUser").val();
		
		data={

			link:'../models/ProgramacionCliente.php',
			op  :'obtener_ftp',
			id
		}		

		const resp=await enviarPeticion(data);
		
		if(resp.length>0){
			
			$("#collapseExample").trigger("click");
			
			resp.forEach((img)=>{console.warn(img)
			   $(".botones_acction"+img.idx).show(); 
			   $("#evidencia"+img.idx).addClass("subido");
		 
				const imagen = new Image();
				imagen.src = img.img;				 
				// Dibuja la imagen en el canvas aquí
				const canvas = document.getElementById('evidencia'+img.idx);
				const ctx = canvas.getContext('2d');
				imagen.onload = function() {
				  ctx.drawImage(imagen, 0, 0);
				 
					//deleteFileLocal("evidencia_whatsapp_"+id+"_"+id_usuario+"-"+img.idx+".png");
				};
			})		

		}
	}catch(e){
		console.error(e)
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

//*******************************************
$(function(){

	/**********************************************************************************/
	//--------------------------------------------------------------------------------
	
	 $( "#evidencias_wp" ).click(function(){
		$( "#collapseExample" ).toggle();						 
	 })

	$("#venta_concluida_por").change(function(){
		
		if($(this).val()=='Whatsapp'){
		   $("#evidencias_wp,#subirImgenes").attr("disabled",false);
		    $("#collapseExample").show()
		}else{
			 $("#evidencias_wp,#subirImgenes").attr("disabled",true);
			 $("#collapseExample").hide()
		}
	})
	
	$(".canvas").click(function(e){
		id=$(this).attr("id");
		idx=id.split("").pop();
		canvas  =document.getElementById(id);
		contexto=canvas.getContext('2d');
		classsName = canvas.className;				
	
		
		if(classsName.indexOf("subido")==-1){
		   $(".card_evidencias div > canvas").removeClass("card_selected");
		   $(this).addClass("card_selected");
		 }

		if(classsName.indexOf("llena")!=-1 && classsName.indexOf("subido")==-1){
		   deleteConextoCanvas(idx);
	    }
		
	})
	
	$("#subirImgenes").click(function(e){
		
		ids=['evidencia1','evidencia2','evidencia3'];
		
		let evidencias_wp=[];
		
		ids.forEach((id,idx)=>{
			$canvas    = document.getElementById(id);
			contexto   = $canvas.getContext('2d');
			classsName = $canvas.className;

			if(classsName.indexOf("llena")!=-1 && classsName.indexOf("subido")==-1){
				subirImagen(id,idx+1);
				evidencias_wp.push(idx+1);
			}			
		})


		if(evidencias_wp.length>0){
		   guardarEvidencias($("#g_vis_id").val(),evidencias_wp)
		}
		
		//mostarEvidencias($("#g_vis_id").val());

	});
	
	$(".download").click(function(){
	    idx=$(this).attr("id").split("-").pop();
		DescargarFtp(idx)
	});
	
	
	$(".delete").click(function(e){
		
		idx=$(this).attr("id").split("-").pop();
		eliminarSoporte(idx,e);
	})	
	
	window.addEventListener("paste", function(e){
       
		canvaSlected =document.querySelectorAll("canvas");
		
		canvaSlected.forEach(canva=>{
			
			if(canva.getAttribute("class").indexOf("card_selected")!=-1){
			
				pasteClipboard(e,canva.id)
			}
			
		})
		
	});	
//*****************************************************
	//*****************************************************
	
	$("#g_potencial").focusout(function(){
		$(this).val(formatNum($(this).val()));
		
	})
	
	 $("#btnGestion").click(function(){
	   Consultar();
	
	 });
	 
	 $("#btnGestionPosVenta").click(function(){
	   ConsultarPosVenta();
	 });	
	
	 $('.table').footable();	
	 Limpiar();
	 $("#Fecha").val(FechaActual());
	 //Consultar();
	 ActivarAgregar();
	 $('#Fecha').datepicker({
			  startDate: $("#Fecha").val() ,
			 multidate: true,
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'], 
			 format: 'dd-mm-yyyy',
			 width:100,
			 heigth:100,
			
	 });
	 $('#Fecha').change(function(){
	  //Consultar();
	  ActivarAgregar();
	 });
	 $('#Vtipo').change(function(){
	  ActivarAgregar();
	 });
	 /*----------------------- Funcion de autocompletado para busqueda de Clientes --------------------------------*/
	 $('#B_Cliente').autocomplete({
			source : function(request,response){
					$.ajax({
						type: "POST",
						url: "../models/ProgramacionCliente.php",
						dataType: "json",
						data:{
							op:"Clientes",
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
					 $('#NombreCliente').val(ui.item.nombres);
					 $('#NitCliente').val(ui.item.nit);
					 $('#RazonCliente').val(ui.item.razon_comercial);
					 $('#IdCliente').val(ui.item.codigo_sap);
				     $('#TipoCliente').val(ui.item.grupo);
			}
	 });
	 $("#B_Cliente").focus();
	 
	 
	 $("#Search").click(function(){
		 $('#ModalSearchCliente').modal("show");
		 Clientes_zona()
	 
	 }); 
	 $("#add").click(function(){
		 $('#ModalAddClietne').modal("show");
	 });
	 
	 $("#insert").click(function(){
		 
		 if($.trim($("#ImpCliente").val())!=""){
			 
			 if($.trim($("#ImpTelefono").val())!=""){ 
			  
				 if($.trim($("#ImpDireccion").val()!="")){
					 
					 if($.trim($("#ImpGestion").val()!="")){ 
						 AgregarProgramacion();
					 }else{
						alert("Ingrese una descripción de la gestión"); 
					 }
					 
				 }else{
					  alert("Digite la dirrección ");
				 }
			 }else{
				 alert("Digite el nombre o razon comercial del cliente"); 
			 }
		 }else{
			alert("Digite el nombre del cliente"); 
		 }
	 });
	 
	 
	 $("#btAgregar").click(function(){
		   Agregar();
	 });
	 
	
	//
	$("#dias").change(function(){
		CargarVentas();
	});
	
	/**/
		$("#g_criterio_cartera").hide();
		$("#g_criterio_venta").hide();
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
	/**/
		/*****OBTENER COORDENADAS DE UBICACION********************************************/
		initLocationProcedure();
		ConsultarPosVenta();
	    Consultar();
	
	});
	
	//FUNCIONES DE POS VENTAS    
	//************************************
	function Fila_seleccionada(ob){
	fila_actual=$(ob);
	clase_fila_a=fila_actual.attr("class");	
	cod_sap=fila_actual.find("td").eq(5).html();
	cliente=fila_actual.find("td").eq(3).html();
	//verifico cuantos hay seleccionado
	cont_c=0;
	$(".facturas_efectivas tr:gt(0)").each(function(){
		 cl=$(this).attr("class");
		 if(cl!=undefined){
			if(cl.indexOf("fila_seleccionada")!=-1){
			 cont_c=cont_c+1;
			}
		 }
	
	});
	//
	function removerSelect(cod){
		
		$(".cl_encuesta tr").each(function(index, element) {
			 tmp=$(this).find("td").eq(0).html();
			 if(tmp==cod){
			   $(this).remove();
			 }
		});
	}
	
	//
	if(cont_c>=5){
		 if(clase_fila_a.indexOf("fila_seleccionada")==-1){
			alert("Ya se seleccionaron todos los clientes permitidos");
			return false;		 
		 }else{
			 fila_actual.removeClass("fila_seleccionada"); 
			 removerSelect(cod_sap);
		 }
	
	}else{
			//verifico la clase del items seleccionado
		  //si esta seleccionado lo deselecciono
		  if(clase_fila_a.indexOf("fila_seleccionada")!=-1){
			  fila_actual.removeClass("fila_seleccionada");
			  removerSelect(cod_sap);
		  }else{
			 fila_actual.addClass("fila_seleccionada");
			 tr='<tr>'+
					'<td>'+cod_sap+'</td>'+
					'<td>'+cliente+'</td>'+
				 '</tr>';
				 
			 $(".cl_encuesta").append(tr);
		  }
	}
	
	
	}
	
	function CargarVentas(){
		
		 $.ajax({
			 url : "../models/ProgramacionCliente.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op:'CargarVentas',
				dias : 10//$("#dias").val()
			 }),
			 dataType: "json",
			 async:false,
			 success: function(data){ 
			 //  alert(data);
			 //  return false;
			   tb='<table class="form facturas_efectivas"  width="100%">'+
						'<tr>'+
							'<thead>'+
							   '<th>Fecha</th>'+
							   '<th>N° Fact</th>'+
							   '<th>N° Pedido</th>'+
							   '<th>Cliente</th>'+
							   '<th>Valor Fact</th>'+
							 '</thead>'+
						'</tr>';
				tb+='<tbody>';			   
			   if(data.length>0){
				   for(var i=0;i<data.length;i++){
					   d=data[i];
					   tb+='<tr onclick="Fila_seleccionada(this)" class="filas_f">'+
							   '<td>'+d.fecha+'</td>'+
							   '<td>'+d.n_factura+'</td>'+
							   '<td>'+d.n_pedido+'</td>'+
							   '<td>'+d.cliente+'</td>'+
							   '<td>'+d.valor_factura+'</td>'+
							   '<td style="display:none">'+d.valor_factura+'</td>'+
							'</tr>';
						$("#fecha_anterior").text(d.ayer);
				   }//for
				 tb+='</tbody>';	
				 tb+='</table>';
				 $("#reslut_ventas").html(tb);	
			   }else{
				  $("#reslut_ventas").html("<h3>No se encontraron resultados</h3>");   
			   }
			 }
	 }).fail(function(data){
		 console.error(data);
	 }); 
	}
	//LISTA LAS ZONAS DE VENTAS EXISTENTES EN LA OFICINA DEL USUARIO
	function Carga_zonas()
	{
		
		$.ajax({     
			  url      : "../models/ProgramacionCliente.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op:"Listar_zonas"}),
			  dataType : "json",
			  async    : false,
			  success  : function(data)
				{ //alert(data); return false;
				  if(data.length>0){
			
					 op = '';
					 for(var i=0;i<data.length;i++){
						 var d=data[i];
						op+='<option value="'+d.ZONA_VENTAS+'">'+d.ZONA_DESCRIPCION+'</option>';
					 }
					 $("#zona").html(op);S
				   }//data.length
				}
			});
		Carga_clientes_zona()
	}
	//CARGA DE CLIENTES QUE PERTENENCEN A UNA ZONA
	function Carga_clientes_zona(){
		var tb;
		var clase
		 $.ajax({
			 url : "../models/ProgramacionCliente.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op:'Clientes_zona_2' ,
				 zona:$("#zona").val()
			 }),
			 dataType: "json",
			 async:false,
			 success: function(data){  	
				 console.log(data)
			   if(data.length>0){
				   for(var i=0;i<data.length;i++){
					   d=data[i];
					   if (d.PROGRAMADA_MES==0){clase='alert alert-danger';}else {clase='alert alert-success"';} 
					   tb+='<tr onclick="Selec_cliente(this)" class="filas_f '+clase+'">'+
							   '<td>'+d.codigo_sap+'</td>'+
								'<td>'+d.razon_comercial+'</td>'+
							   '<td style="display:none">'+d.nit+'</td>'+
							   '<td>'+d.ULTIMA_VISITA+'</td>'+
							   '<td>'+d.PROGRAMADA_MES+'</td>'+
							 '</tr>';
					}//for 
				 $("#ListaClientes").html('');	
				 $("#ListaClientes").html(tb);	
			   }else{
				  $("#ListaClientes").html("<h3>No se encontraron resultados</h3>");   
			   }
			 }
	 }).fail(function(data){
		 console.error(data);
	 });  
	}
	
	function Clientes_zona(){
		if($("#Rol").val()==11){
			var busqueda = '<tr>'+
				'<td>ZONA (Busqueda)</td>'+
				'<td colspan="3">   <select class="form-control" id="zona"  onChange="Carga_clientes_zona()"></select></td>'+
				'</tr>'; 
			 $("#modal_clientes").html('');
			$("#modal_clientes").html(busqueda);
			Carga_zonas();
			
			
		}
		else { 
		var tb;
		var clase
		 $.ajax({
			 url : "../models/ProgramacionCliente.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op:'Clientes_zona' 
			 }),
			 dataType: "json",
			 async:false,
			 success: function(data){  	
				 console.log(data)
			   if(data.length>0){
				   for(var i=0;i<data.length;i++){
					   d=data[i];
					   if (d.PROGRAMADA_MES==0){clase='alert alert-danger';}else {clase='alert alert-success"';} 
					   tb+='<tr onclick="Selec_cliente(this)" class="filas_f '+clase+'">'+
							   '<td>'+d.codigo_sap+'</td>'+
								'<td>'+d.razon_comercial+'</td>'+
							   '<td style="display:none">'+d.nit+'</td>'+
							   '<td>'+d.ULTIMA_VISITA+'</td>'+
							   '<td>'+d.PROGRAMADA_MES+'</td>'+
							 '</tr>';
					}//for 
				 $("#ListaClientes").html('');	
				 $("#ListaClientes").html(tb);	
			   }else{
				  $("#ListaClientes").html("<h3>No se encontraron resultados</h3>");   
			   }
			 }
	 }).fail(function(data){
		 console.error(data);
	 }); }
	}
	
	function Selec_cliente(ob){
		fila_actual=$(ob);
		clase_fila_a=fila_actual.attr("class");	
		cod_sap=fila_actual.find("td").eq(0).html();
		cliente=fila_actual.find("td").eq(1).html();
		nit=fila_actual.find("td").eq(2).html();  
		$('#NombreCliente').val(cliente);
		$('#NitCliente').val(nit);
		$('#RazonCliente').val(cliente);
		$('#IdCliente').val(cod_sap);
		$('#ModalSearchCliente').modal("hide");
	}
	
	//*************************************************
	/*--------------------------------------------FUNCIONES--------------------------------------------------------*/
	function ActivarAgregar(){
	  var fecha = $("#Fecha").val();
	  var arrayFecha  = fecha.split(',');
	  for (var i=0; i < arrayFecha.length; i++) {
						  //console.log(arrayFecha[i] + " / "); 
	  if((ComparaFecha(arrayFecha[i])) || ($("#Vtipo").val()=='I')){
	  $("#btAgregar").attr('disabled',false);
	  $("#Notificacion").hide();
		  console.log(arrayFecha[i] + " permitida "); 
	 }else{
	  $("#btAgregar").attr('disabled',true);
	  $("#Notificacion").show();
	  console.log(arrayFecha[i] + " no permitida ");
	  break; 
	 }
	  }
	
	}
	function Limpiar(){
	  $("#B_Cliente").val('');
	  $("#TipoCliente").val('');
	  $("#NombreCliente").val('');
	  $("#TeleCliente").val('');
	  $("#RazonCliente").val('');
	  $('#IdCliente').val('');
	  $('#ObjVentas').val('');
	  $('#ObjCartera').val('');
	  $('#ObjJuridica').val('');
	  $('#Notas').val('');
	  $("#IdCliente").val('');
  	  $("#venta_concluida_por").val('')
      $("#Img_guardada").prop("src","");
	}
	function ComparaFecha(fh){
	 var sw = '';
	 $.ajax({
			 url : "../models/ProgramacionCliente.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op:'ComparaFecha',
				fh : fh
			 }),
			 dataType: "html",
			 async:false,
			 success: function(data){ 
			   sw = data;
			 }
	 }).fail(function(data){
			console.error(data);
		});   
	 if(sw==0){
	   return true;
	 }else{
	   return false;
	 }
	}
	function CallBack(){
	  Consultar();
	  $("#IframeGestion").dialog('close').remove();	 
	 }
	
	function Consultar(){
		//Creacion de fila e insercion de informacion en la tabla
		//alert($("#Fecha").val());
		var id = $("#IdVendedor").val();
		var fh = $("#Fecha").val();
		Block('DvFormProg');
		$.ajax({
			 url : "../models/ProgramacionCliente.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op : "Consultar",
				id : id,
				fh : fh
			 }),
			 dataType: "json",
			 async:false,
			 success: function(data){ 		    
	console.log(data)
				$("#DvProg").html('');
				if(data!=''){
					
					$("#n_prog").text(data.length);
					
					var cont  = 0;
					var tabla = '<table class="table" id="tdProgramacion">'+
								 '<thead>'+
								   '<tr>'+
									 '<th data-breakpoints="xs">ID</th>'+
									 '<th data-breakpoints="xs">FECHA</th>'+
									 '<th data-breakpoints="xs">IC</th>'+
									 '<th data-breakpoints="xs">Nit</th>'+
									 '<th>Nombres</th>'+
									 '<th data-breakpoints="xs">Razón Social</th>'+
									 '<th data-breakpoints="xs">Población</th>'+
									 '<th data-breakpoints="xs">Tipo Visita</th>'+
									 '<th data-breakpoints="xs">Razon Visita</th>'+
									 '<th data-breakpoints="xs">Notas</th>'+
									 '<th data-breakpoints="xs">Est.</th>'+
									 '<th data-breakpoints="xs">Pidio.</th>'+
									 '<th>Gest.</th>'+
									 '<th>Iniciar</th>'+
									 '<th>Ubic.</th>'+
									 '<th>Del.</th>'+
								   '</tr>'+
								 '</thead>'+
								 '<tbody>';
					
					razon_visita='';
					
					for(var i=0; i<=data.length-1; i++){
						var estado = '';
						var eliminar = '';
						
					  //valida si una programacion se puede eliminar
					  let btn_disabled_eliminar ="";

					  if(data[i].ELIMINAR_PROG==0){
						 btn_disabled_eliminar="disabled" 
					  }						
						
						switch(data[i].ESTADO_VISITA){
						  case 'P':{estado = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'+
											 '</button>';}break;
						  case 'V':{estado = '<button type="button" class="btn btn-info btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-ok-sign" aria-hidden="true"></span>'+
											 '</button>';}break;
						  case 'C':{estado = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'+
											 '</button>';}break;		
						}
						/*
						if(data[i].comentario_ventas!='' || data[i].comentario_cartera!=''){
							estado = "<img src='../resources/images/iemail.png' align='absmiddle' width='12' height='12'/>";
						}*/
						
						switch ($.trim(data[i].PIDIO_VENTA)){
							case "S":pidio = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'+
											 '</button>';break;
							case "N":pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'+
											 '</button>';break;
							default :pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'+
											 '</button>'; break;
						}
						  var lat0 = data[i].LATITUD_VIS;
						  var lng0 = data[i].LONGITUD_VIS;
						  var lat1 = data[i].LATITUD_CLI;
						  var lng1 = data[i].LONGITUD_CLI;
						  var km   = Georeferencia2(data[i].LATITUD_VIS,data[i].LONGITUD_VIS,data[i].LATITUD_CLI,data[i].LONGITUD_CLI);
						  
						  if(data[i].TIPO_GESTION == 'P'){
							  if(lat0!='0' && lng0!='0' && lat1!='0' && lng1!='0'){
								  if(parseFloat(km) <= 1){
									ClassColor = 'btn-success';
								  }else{
									ClassColor = 'btn-danger';
								  }
							  }else{
								ClassColor = 'btn-danger';
							  }
						  }else{
							ClassColor = 'btn-info';
						  }
						
						///onClick="AbrirGestion('+data[i].ID_V+')"
						/*
						 if(razon_visita=='' || razon_visita!=data[i].RAZON_IMPREVISTO){
						   tabla+='<tr><td colspan="16"><div class="alert alert-success">'+data[i].RAZON_IMPREVISTO+'</div></td></tr>';	
							  razon_visita=data[i].RAZON_IMPREVISTO;
					     }*/
						
						 tabla += '<tr>'+
									 '<td>'+data[i].ID_V+'</td>'+
									 '<td>'+data[i].FECHA_VISITA+'</td>'+
									 '<td>'+data[i].INTERLOCUTOR+'</td>'+
									 '<td>'+data[i].NIT+'</td>'+
									 '<td>'+data[i].NOMBRES+'</td>'+
									 '<td>'+data[i].RAZON_COMERCIAL+'</td>'+
									 '<td>'+data[i].CIUDAD+'</td>'+
									 '<td>'+data[i].TIPO_PROGRAMACION+'</td>'+
									 '<td>'+data[i].RAZON_IMPREVISTO+'</td>'+
									 '<td>'+data[i].NOTAS+'</td>'+
									 '<td align="center">'+estado+'</td>'+
									 '<td align="center">'+pidio+'</td>'+
									 '<td align="center" width="5%">'+
										'<button type="button" class="btn btn-success btn-xs" aria-label="Left Align" onClick="AbrirGestion('+data[i].ID+')">'+
										  '<span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>'+
										'</button>'+
									 '</td>';
									 if(data[i].FECHA_INI_GESTION == '' || data[i].FECHA_INI_GESTION == null){
									   tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="IniciarGestion('+data[i].ID+')">'+
													  '<span class="glyphicon glyphicon-play" aria-hidden="true"> </span>'+
													'</button>'+
												 '</td>';
									 }else{
									   tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="">'+
													  '<span class="glyphicon glyphicon-stop" aria-hidden="true"></span> '+data[i].FECHA_INI_GESTION+
													'</button>'+
												 '</td>';
									 }
									 
									 
								tabla+='<td align="center" width="5%">'+
									   '<button type="button" class="btn btn-default btn-xs '+ClassColor+'" aria-label="Left Align" onClick="Georeferencia(\''+data[i].LATITUD_VIS+'\',\''+
							   data[i].LONGITUD_VIS+'\',\''+
							   data[i].LATITUD_CLI+'\',\''+
							   data[i].LONGITUD_CLI+'\',\''+
							   data[i].TIPO_GESTION+'\',\''+
							   data[i].INTERLOCUTOR+'\',\''+
							   data[i].ID+'\')">'+
										  '<span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>'+
										'</button>'+
									 '</td>'+
									 '<td align="center" width="5%">'+
									   '<button '+btn_disabled_eliminar+' type="button" class="btn btn-danger btn-xs" aria-label="Left Align" onClick="Eliminar('+data[i].ID+')">'+
										  '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'+
										'</button>'+
									 '</td>'+
									'</tr>';
						 cont++;
					}
					tabla+='<tr>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td><b>Total:</b></td>'+
							  '<td>'+cont+'</td>'+
						   '</tr>'+ 
						   '</tbody>'+
						   '</table>';
					Limpiar();
					$("#DvProg").html(tabla);
					$('.table').footable();
					
			   }else{
				  $("#DvProg").html('<div class="alert alert-danger" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS'+									  
									 '</div>');
			   }
			}		
		 }).fail(function(data){
			console.error(data);
		});  
		 UnBlock();
	}
	

    async  function FacturasDiaClienteTel(codigo_sap,fecha){
		
		return  await new Promise((resolve,reject)=>{

			$.ajax({
					 url   : "../models/ProgramacionCliente.php",
					 global: false,
					 type  : "POST", 
					 data  : ({ 
								op 			: "FacturasDiaClienteTel",
								codigo_sap 	: codigo_sap,
								fecha 		: fecha
					 }),
			 dataType: "json",
			 async:true,
			 success: function(data){ 
			 	resolve(data);
			 }
		}).fail(function(data){
		    console.error(data);
			reject(data);
		});
		
	});
}

	
	function ConsultarPosVenta(){
		//Creacion de fila e insercion de informacion en la tabla
		//alert($("#Fecha").val());
		var id = $("#IdVendedor").val();
		var fh = $("#Fecha").val();
		Block('DvProgPosVenta');
		$.ajax({
			 url : "../models/ProgramacionCliente.php",
			 global: false,
			 type: "POST", 
			 data : ({ 
				op : "ConsultarPosVenta",
				id : id,
				fh : fh
			 }),
			 dataType: "json",
			beforeSend:function(){
			  $("#DvProgPosVenta").html('<div class="alert alert-warning">Cargando...</div>');	
			},
			 async:true,
			 success: function(data){ 		    
				
				$("#DvProgPosVenta").html('');
				if(data.length>0){
					
					$("#n_pos_ventas").html(data.length);
					
					var cont  = 0;
					var tabla = '<table class="table" id="tdProgramacion">'+
								 '<thead>'+
								   '<tr>'+
									 '<th data-breakpoints="xs">ID</th>'+
									 '<th data-breakpoints="xs">FECHA</th>'+
									 '<th data-breakpoints="xs">IC</th>'+
									 '<th data-breakpoints="xs">Nit</th>'+
									 '<th>Nombres</th>'+
									 '<th data-breakpoints="xs">Razón Social</th>'+
									 '<th data-breakpoints="xs">Población</th>'+
									 '<th data-breakpoints="xs">Tipo Visita</th>'+
									 '<th data-breakpoints="xs">Razon Visita</th>'+
									 '<th data-breakpoints="xs">Notas</th>'+
									 '<th data-breakpoints="xs">Est.</th>'+
									 '<th data-breakpoints="xs">Pidio.</th>'+
									 '<th>Gest.</th>'+
									 '<th>Iniciar</th>'+
									 '<th>Ubic.</th>'+
									 '<th>Del.</th>'+
								   '</tr>'+
								 '</thead>'+
								 '<tbody>';
					
					razon_visita='';
					
					for(var i=0; i<=data.length-1; i++){
					  var estado = '';
					  var eliminar = '';
						
						

						switch(data[i].ESTADO_VISITA){
						  case 'P':{estado = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'+
											 '</button>';}break;
						  case 'V':{estado = '<button type="button" class="btn btn-info btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-ok-sign" aria-hidden="true"></span>'+
											 '</button>';}break;
						  case 'C':{estado = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'+
											 '</button>';}break;		
						}
						/*
						if(data[i].comentario_ventas!='' || data[i].comentario_cartera!=''){
							estado = "<img src='../resources/images/iemail.png' align='absmiddle' width='12' height='12'/>";
						}*/
						console.log(estado);
						switch ($.trim(data[i].PIDIO_VENTA)){
							case "S":pidio = '<button type="button" class="btn btn-success btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-ok-sign aria-hidden="true"></span>'+
											 '</button>';break;
							case "N":pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'+
											 '</button>';break;
							default :pidio = '<button type="button" class="btn btn-danger btn-xs" aria-label="Left Align">'+
											   '<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>'+
											 '</button>'; break;
						}
						  var lat0 = data[i].LATITUD_VIS;
						  var lng0 = data[i].LONGITUD_VIS;
						  var lat1 = data[i].LATITUD_CLI;
						  var lng1 = data[i].LONGITUD_CLI;
						  var km   = Georeferencia2(data[i].LATITUD_VIS,data[i].LONGITUD_VIS,data[i].LATITUD_CLI,data[i].LONGITUD_CLI);
						  
						  if(data[i].TIPO_GESTION == 'P'){
							  if(lat0!='0' && lng0!='0' && lat1!='0' && lng1!='0'){
								  if(parseFloat(km) <= 1){
									ClassColor = 'btn-success';
								  }else{
									ClassColor = 'btn-danger';
								  }
							  }else{
								ClassColor = 'btn-danger';
							  }
						  }else{
							ClassColor = 'btn-info';
						  }
						
						///onClick="AbrirGestion('+data[i].ID_V+')"
						/*
						 if(razon_visita=='' || razon_visita!=data[i].RAZON_IMPREVISTO){
						   tabla+='<tr><td colspan="16"><div class="alert alert-success">'+data[i].RAZON_IMPREVISTO+'</div></td></tr>';	
							  razon_visita=data[i].RAZON_IMPREVISTO;
					     }*/
						
						 tabla += '<tr>'+
									 '<td>'+data[i].ID_V+'</td>'+
									 '<td>'+data[i].FECHA_VISITA+'</td>'+
									 '<td>'+data[i].INTERLOCUTOR+'</td>'+
									 '<td>'+data[i].NIT+'</td>'+
									 '<td>'+data[i].NOMBRES+'</td>'+
									 '<td>'+data[i].RAZON_COMERCIAL+'</td>'+
									 '<td>'+data[i].CIUDAD+'</td>'+
									 '<td>'+data[i].TIPO_PROGRAMACION+'</td>'+
									 '<td>'+data[i].RAZON_IMPREVISTO+'</td>'+
									 '<td>'+data[i].NOTAS+'</td>'+
									 '<td align="center">'+estado+'</td>'+
									 '<td align="center">'+pidio+'</td>'+
									 '<td align="center" width="5%">'+
										'<button type="button" class="btn btn-success btn-xs" aria-label="Left Align" onClick="AbrirGestion('+data[i].ID+')">'+
										  '<span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>'+
										'</button>'+
									 '</td>';
									 if(data[i].FECHA_INI_GESTION == '' || data[i].FECHA_INI_GESTION == null){
									   tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="IniciarGestion('+data[i].ID+')">'+
													  '<span class="glyphicon glyphicon-play" aria-hidden="true"> </span>'+
													'</button>'+
												 '</td>';
									 }else{
									   tabla +='<td align="center" width="5%">'+
													'<button type="button" class="btn btn-default btn-xs" aria-label="Left Align" onClick="">'+
													  '<span class="glyphicon glyphicon-stop" aria-hidden="true"></span> '+data[i].FECHA_INI_GESTION+
													'</button>'+
												 '</td>';
									 }
									 
									 
								tabla+='<td align="center" width="5%">'+
									   '<button type="button" class="btn btn-default btn-xs '+ClassColor+'" aria-label="Left Align" onClick="Georeferencia(\''+data[i].LATITUD_VIS+'\',\''+
							   data[i].LONGITUD_VIS+'\',\''+
							   data[i].LATITUD_CLI+'\',\''+
							   data[i].LONGITUD_CLI+'\',\''+
							   data[i].TIPO_GESTION+'\',\''+
							   data[i].INTERLOCUTOR+'\',\''+
							   data[i].ID+'\')">'+
										  '<span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>'+
										'</button>'+
									 '</td>'+
									 '<td align="center" width="5%">'+
									   '<button  type="button" class="btn btn-danger btn-xs" aria-label="Left Align" onClick="Eliminar('+data[i].ID+')">'+
										  '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'+
										'</button>'+
									 '</td>'+
									'</tr>';
						 cont++;
					}
					tabla+='<tr>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td></td>'+
							  '<td>Total Programados</td>'+
							  '<td>'+cont+'</td>'+
						   '</tr>'+ 
						   '</tbody>'+
						   '</table>';
					Limpiar();
					$("#DvProgPosVenta").html(tabla);
					
					$('.table').footable();
					
			   }else{
				  $("#DvProgPosVenta").html('<div class="alert alert-danger" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS'+									  
									 '</div>');
			   }
			}		
		 }).fail(function(data){
			console.error(data);
			 $("#DvProgPosVenta").html('<div class="alert alert-warning">'+data.responseText+'</div>');	
		});  
		 UnBlock();
	}



	///INicio de gestion de visitas
	function IniciarGestion(id){
	   swal({title  : "Esta seguro de iniciar esta gestión?",   
			 text   : "Despues de aceptar no podra reversar la operacion!",   
			 type   : "warning",    
			 showCancelButton: true,   
			 confirmButtonColor: "#82ED81",   
			 cancelButtonColor: "#FFA3A4",
			 confirmButtonText: "Aceptar",   
			 cancelButtonText : "Cancelar",   
			 closeOnConfirm: true,   
			 closeOnCancel: false
		}).then((result) => {
		  if (result.value) {
			  $.ajax({
				 url : "../models/ProgramacionCliente.php",
				 global: false,
				 type: "POST", 
				 data : ({ 
					op : "IniciarGestion",
					id : id
				 }),
				 dataType: "html",
				 async:false,
				 success: function(data){
				   if(data == 1){
					swal('Excelente!','Gestión iniciada correctamente','success');
					Consultar();
				   }else{
					swal('Oops..!','Error al intentar iniciar la gestión!','error');
				   }
				 }
			  }).fail(function(data){
					console.error(data);
				});  
		  }else{
			  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
		  }
		});		
	}
	
	///INICIO GEORREFERENCIACION
	function VerMapa(tipo){
		var direccion = '';
		
		
		var lat1 = $("#latcli").html();
		var lng1 = $("#loncli").html();
		var lat2 = $("#latvis").html();
		var lng2 = $("#lonvis").html();
	  if(tipo == 'C'){//cliente
		direccion = $("#latcli").html()+','+$("#loncli").html();
		
	  }else{
		direccion = $("#latvis").html()+','+$("#lonvis").html();
		
	  }
	 /* var mapa = '<iframe width="100%" height="400" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key='+GoogleKeyApis+'&zoom=19" allowfullscreen></iframe>';*/
	 //alert('MapaGoogle'+'-'+lat1+'-'+lng1+'-'+lat2+'-'+lng2);
	 initMapMarker('MapaGoogle',lat1,lng1,lat2,lng2)
	  //$("#MapaGoogle").html(mapa);
	}
	function Georeferencia(lat0,lng0,lat1,lng1,gestion,codigo,id_vis){
	  $("#CoordCli").val($.trim(codigo));
	  $("#CoordVis").val($.trim(id_vis));
	  var km     = '';
	  var status = '<button type="button" class="btn btn-danger btn-sm" aria-label="Left Align">'+
					  '<span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>'+
					'</button>';
	  if(gestion == 'P'){
			  if(lat0!='0' && lng0!='0' && lat1!='0' && lng1!='0'){
				km = getKilometros(lat0,lng0,lat1,lng1);
				if(parseFloat(km) <= 1){
				  status = '<button type="button" class="btn btn-success btn-sm" aria-label="Left Align">'+
							  '<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>'+
						   '</button>';
				}	
			  }else{
				km = 'NA';
			  }
	  }else{
		 status = '<button type="button" class="btn btn-info btn-sm" aria-label="Left Align">'+
					'<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>'+
				  '</button>';  
	  }
	
	  $("#gdiferencia").html(km);
	  $("#gestado").html(status);
	  $("#latvis").html(lat0);
	  $("#lonvis").html(lng0);
	  $("#latcli").html(lat1);
	  $("#loncli").html(lng1);  
	  $("#ModalGeoreferencia").modal("show");
	  VerMapa('V');
	}
	 getKilometros = function(lat1,lon1,lat2,lon2){
		rad = function(x) {return x*Math.PI/180;} 
		var R = 6378.137; //Radio de la tierra en km
		var dLat = rad( lat2 - lat1 );
		var dLong = rad( lon2 - lon1 );
		var a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(dLong/2) * Math.sin(dLong/2);
		var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
		var d = R * c;
		return d.toFixed(3); //Retorna tres decimales
	 }
	function Georeferencia2(lat0,lng0,lat1,lng1){ 
	  
	  var km     = '';
	   
	  if(lat0!='0' && lng0!='0' && lat1!='0' && lng1!='0'){
		km = getKilometros(lat0,lng0,lat1,lng1);
		if(isNaN(km)){
		  km = 0;
		}
		
	   }else{
		 km = 0;
	   }
	   return km;
	}
	///FIN GEORREFERENCIACION
	
function AbrirGestion(ob){//alert(ob);
	
	$("#listFacturasPosVenta").html('');
	ids=['evidencia1','evidencia2','evidencia3'];
	
		ids.forEach((item,idx)=>{
			$("#"+item).removeClass("subido").removeClass("lleno").removeClass("card_selected");
			$(".botones_acction"+(idx+1)).hide();
			$(".canvas").show();
			deleteConextoCanvas((idx+1))			
		})	
	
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
		 success: function(data){ 
			console.log({id:ob});
	
		    mostrarEvidencias(ob);
			 
		    if($.trim(data[0].TIPO_PROGRAMACION)=='POSVENTA'){
			  
				$(".no_posventa").hide();
				$("#tr_facturas_pos_ventas").show();
				
				$("#cargando_facturas_pos_venta").show();
			

					FacturasDiaClienteTel(data[0].CODIGO_SAP,data[0].FECHA_PROGRAMACION)
					.then(factura_pos_ventas=>{
						
						
							
						if(factura_pos_ventas.length>0){


							resp=factura_pos_ventas[0];

							let tabla='<table class="table table-sm">'+
										'<thead>'+
											'<tr>'+

												'<th>Numero factura</th>'+
												'<th>Nit</th>'+
												'<th>Codigo sap</th>'+
												'<th>Nombres</th>'+
												'<th>Razón comercial</th>'+
												'<th>Dirección</th>'+
												'<th>Valor</th>'+
												'<th>Entrega</th>'+
											'</tr>'+
										'</thead>'+
									'<tbody>';

							factura_pos_ventas.forEach(d=>{
									
								let estado='<i class="fa fa-remove text-danger" ></i>';
									
								if(d.estado=='E'){
								   	estado='<i class="glyphicon glyphicon-check text-success" ></i>';
								 }else if(d.estado=='L'){
										  		estado='<i class="glyphicon glyphicon-arrow-left text-danger" ></i>';
										  }else if(d.estado=='D'){
												   estado='<i class="glyphicon glyphicon-plane text-warning" ></i>';
												  }

								tabla+='<tr>'+
											'<td>'+d.numero_factura+'</td>'+
											'<td>'+d.nit+'</td>'+
											'<td>'+d.codigo_sap+'</td>'+
											'<td>'+d.nombres+'</td>'+
											'<td>'+d.razon_comercial+'</td>'+
											'<td>'+d.direccion+'</td>'+
											'<td>'+d.valor_total+'</td>'+
											'<td align="center"><b>'+estado+'</b></td>'+
									   '</tr>';
							});	

							tabla+='</tbody>'+
								   '</table>';

							$("#listFacturasPosVenta").html(tabla);	
							$("#cargando_facturas_pos_venta").hide();


						 }else{
							 $("#listFacturasPosVenta").html('<div class="alert-danger alert">Sin resultados</div>');
							 $("#cargando_facturas_pos_venta").hide();
						 }


					})
					.catch(err=>{
							console.error(err);			
					});
				
			}else{
				$(".no_posventa").show();
				$("#tr_facturas_pos_ventas").hide();
			}
		  if($.trim(data[0].VENTA_CONCLUIDA_POR)=='Whatsapp'){
		    $("#evidencias_wp,#subirImgenes").attr("disabled",false);
			
		  }else{
			$("#evidencias_wp,#subirImgenes").attr("disabled",true);
		     
		   }
		   //ENCUESTA DE POSVENTA	
		   $("#g_vis_id").val(ob);	   
		   $("#g_codigo_sap").val(data[0].CODIGO_SAP);	
		   $("#venta_concluida_por").val(data[0].VENTA_CONCLUIDA_POR);
		   $("#venta_concluida_por").trigger("change");
		   var nombre="../models/ImagenesWhatsapp/"+data[0].NOMBRE_IMAGEN+".jpeg";
		   //alert(nombre)
		    $("#Img_guardada").prop("src",nombre);
			 
			$("#g_tipo_prog").val($.trim(data[0].TIPO_PROGRAMACION)); 
		   //$("#im").val(data[0].NOMBRE_IMAGEN);
		   $("#llego_completo").val(data[0].LLEGO_COMPLETO);
		   $("#llego_pedido").val(data[0].LLEGO_PEDIDO);
		   $("#precio_acordado").val(data[0].PRECIO_ACORDADO);
		   $("#llego_buen_estado").val(data[0].LLEGO_BUEN_ESTADO);

			
		   //Cliente
		   $("#g_fecha").html(data[0].FECHA_VISITA);
		   $("#g_cliente").html(data[0].NOMBRES);
		   $("#g_razon").html(data[0].RAZON_COMERCIAL);
		   $("#g_ciudad").html(data[0].CIUDAD);
		   $("#g_potencial").val(formatNum(data[0].POTENCIAL,'$'));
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
		   //Comentario
		   $("#g_comen_ven").val(data[0].COMENTARIO_VENTA);//Ventas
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
		   
		 }
    });
	$('#myModal').modal('show'); 
	
						

	
}
	
	/*
	var options = {
	  enableHighAccuracy: true,
	  timeout: 6000,
	  maximumAge: 0
	};
	var PosicionActual = new Array();
	
	 function GeoSuccess(position) {
		 
	  var posicion    = position.coords;
	
	 PosicionActual.push({'lng':posicion.longitude,'lat':posicion.latitude});
	  //PosicionActual.push({'lng':3,'lat':344});
	}
	
	function GeoError(error) {
	  console.log('ERROR(' + error.code + '): ' + error.message);
	}
	*/
	
function uploadAjax(){
	var inputFileImage = document.getElementById('Imgevidencia');
	var file = inputFileImage.files[0];
	var data = new FormData();
	var date = new Date();
	var nombre = 'IMG_'+$.trim($("#GrupoArticulo").val())+date.getDate()+date.getDay()+date.getFullYear()+date.getSeconds();
	data.append('archivo',file);
	data.append('op','SUBIR');
	data.append('nombre',nombre);
	var url = "../models/ProgramacionCliente.php";
	$.ajax({
		url:url,
		type:"POST",
		contentType:false,
		data:data,
		processData:false,
		cache:false,
		success: function(data){ 
			console.log(data)
			if(data != "true"){
			  nombre = '';
			}
		}
	}).always(function(data){
		console.log(data);
	});
	return nombre;
}

function ContactoCliente(){
	swal({ title   : "Hubo contacto con el cliente?",   
		 text   : "Despues de aceptar no podra reversar la operacion!",   
		 type   : "question",    
		 showCancelButton: true,   
		 confirmButtonColor: "#82ED81",   
		 cancelButtonColor: "#FFA3A4",
		 confirmButtonText: "Si, hubo",   
		 cancelButtonText : "No, Hubo",   
		 closeOnConfirm: true,   
		 closeOnCancel: false
	}).then((result) => {
	  if (result.value) {
		Guardar(1);
	  }else{
		Guardar(0);
	  }
	});		
}

function Guardar(contacto){ 
   //Aqui se guarda la gestion realizada
   var id           = $("#g_vis_id").val();
   let g_tipo_prog	= $("#g_tipo_prog").val();
   //EVIDENCIA
   var venta_concluida_x = $("#venta_concluida_por").val();

  /* if($("#Imgevidencia").val()!=''){
   var nombre_img_evidencia     = uploadAjax();	

   }
   else
   {
	    var nombre_img_evidencia ='undefined';
   }*/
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
   var comen_venta		 = $("#g_comen_ven").val();
   //JURIDICA   
   var logro_juridica    = $("#g_log_jur").val();
   var usr_id            = $("#g_usr_id").val();
   var usr_id_vis        = $("#g_usr_id_vis").val();
   //ENCUESTAS DE POSVENTA
   var llego_pedido      = $("#llego_pedido").val();
   var llego_completo    = $("#llego_completo").val();
   var precio_acordado   = $("#precio_acordado").val();
   var llego_buen_estado = $("#llego_buen_estado").val();
   
   //Coordenadas de ubicacion al momento de hacer la gestion 
      
   var latitud           = $("#lat").val();
   var longitud          = $("#lng").val();

   let sw_gestion_realizada=1;
   let potencial  = unformatNum($("#g_potencial").val());
   let codigo_sap = $.trim($("#Rol").val()); 
   let Rol        = $.trim($("#Rol").val()); 
   
   let sw=true;
   
	//VALIDA VENTA CONCLUIDA
	let canal =$("#venta_concluida_por").val();
	
	if(contacto==1){
		if(canal==''){
			 swal('Oops..!',"Debe indicar el tipo de gestión ( whatsapp,llamada,visita!",'error'); 
			 sw =false;    
		}
	}	
	
	
   if( llego_pedido === null || llego_completo === null || llego_buen_estado === null){
	     sw =false;
		 swal('Oops..!',"Debe completar los datos de POSVENTA!",'error'); 
    }
	
	
	if(
		 potencial == 0 && (
							 Rol == 12 || //Televentas
							 Rol == 14    //Ventas
						   )
	){
		sw =false;
		swal('Oops..!',"Debe diligenciar el campo del potencial",'error'); 
	}
	
	if(sw){
	   
		   if(usr_id == usr_id_vis){
			
			   $.ajax({
					 url    : "../models/ProgramacionCliente.php",
					 global : false,
					 type   : "POST", 
					 data   : ({ 
						op                   : 'Actualizar',
						id                   : id,
						venta_concluida_x    : venta_concluida_x,
						nombre_img_evidencia : '',
						motivo_no_recaudo    : motivo_no_recaudo,
						recaudo_cartera      : recaudo_cartera,
						logro_cartera        : logro_cartera,
						tipo_recaudo         : tipo_recaudo,
						pidio_venta          : pidio_venta,
						motivo_no_pidio      : motivo_no_pidio,
						surtido_venta        : surtido_venta,
						servicio_venta       : servicio_venta,
						precio_venta         : precio_venta,
						logro_venta          : logro_venta,
						comen_venta          : comen_venta,
						logro_juridica       : logro_juridica,
						llego_pedido         : llego_pedido,
						llego_completo       : llego_completo,
						precio_acordado      : precio_acordado,
						texto_surtido        : texto_surtido,
						texto_servicio       : texto_servicio,
						texto_precio         : texto_precio,
						latitud              : latitud,
						longitud             : longitud,
						llego_buen_estado    : llego_buen_estado,
						sw_gestion_realizada : sw_gestion_realizada,
						contacto             : contacto,
						potencial            : potencial,
						codigo_sap           : codigo_sap
					 }),
					 dataType: "html",
					 async:false,
					 success: function(data){ 
					
					   if(data==1){
						   
						ids=['evidencia1','evidencia2','evidencia3'];

						let evidencias_wp=[];

						ids.forEach((id,idx)=>{
							$canvas    = document.getElementById(id);
							contexto   = $canvas.getContext('2d');
							classsName = $canvas.className;

							if(classsName.indexOf("llena")!=-1 && classsName.indexOf("subido")==-1){
								subirImagen(id,idx+1);
								evidencias_wp.push(idx+1);
							}			
						})


						if(evidencias_wp.length>0){
						   guardarEvidencias($("#g_vis_id").val(),evidencias_wp)
						}						   
						   
						swal('Excelente!','Información guardada satisfactoriamente!','success');
						Consultar();
						$('#myModal').modal('hide'); 

					   }else{
						swal('Oops..!','Error al actualizar registro verifique e intente nuevamente!','error'); 
					   }
					 }
			   }).always(function(data){
				  console.log(data); 
			   });
		   }else{
			swal('Error!','La informacion base no se modifica!','error');
		   }	   
	   }
  

 
}
	//
	function limpiarImp(){
	 
	 $("#ImpTelefono").val("");	
	 $("#ImpCliente").val("");
	 $("#ImpDireccion").val("");
	 $("#ImpGestion").val("");
	 
	}
	//
	function AgregarProgramacion(){
		
	  var fecha       = $("#Fecha").val();
	  var nombres     = $("#NombreCliente").val();
	  var telefono    = $("#ImpTelefono").val();
	  var razon       = $("#ImpCliente").val();
	  var id          = $('#IdCliente').val();
	  var ciudad      = $('#CiudadCliente').val();
	  var bloqueo     = $('#BloqueoCliente').val();
	  var objventas   = $('#ObjVentas').val();
	  var objcartera  = $('#ObjCartera').val();
	  var objJuridica = $('#ObjJuridica').val();
	  var tipo        = $('#Vtipo').val();
	  var RazonVis    = $('#RazonVisita').val();
	  var IdVendedor  = $('#IdVendedor').val();
	  var notas       = $('#ImpGestion').val();
	  var direccion   = $('#ImpDireccion').val();
	  var arrayFecha  = fecha.split(',');
	  for (var i=0; i < arrayFecha.length; i++) {
						  console.log(arrayFecha[i] + " / ");	
	   $.ajax({
				url   : "../models/ProgramacionCliente.php",
				global: false,
				type: "POST", 
							 data : ({ 
								op				: "Agregar2",
								idven			: IdVendedor,
								eId				: id,
								eFecha			: arrayFecha[i],
								mobj_ventas		: objventas,
								mobj_cartera	: objcartera,
								mobj_juridica	: objJuridica,
								TipoVisita		: tipo,
								RazonVisita		: RazonVis,
								mobj_notas   	: notas,
								razon           :razon,
								direccion       :direccion,
								telefono        :telefono
							 }),
				dataType: "html",
				async:false,
				success: function(data){
					
					  if(data==1){
						swal('Excelente!','Información guardada satisfactoriamente!','success');
						$('#imp_form').dialog("close");
						limpiarImp();
						Consultar();
					   }else{
						swal('Oops..!','Error al insertar el registro, verifique e intente nuevamente!','error'); 
					   }
				  }		
				}).fail(function(data){
					console.error(data);
				}); 
		}
	   
	   
	}
	
	function Eliminar(id){
	  swal({ title  : "Esta seguro de eliminar este registro?",   
			 text   : "Despues de aceptar no podra reversar la operacion!",   
			 type   : "warning",    
			 showCancelButton: true,   
			 confirmButtonColor: "#82ED81",   
			 cancelButtonColor: "#FFA3A4",
			 confirmButtonText: "Aceptar",   
			 cancelButtonText : "Cancelar",   
			 closeOnConfirm: true,   
			 closeOnCancel: false
		}).then((result) => {
		  if (result.value) {
			  $.ajax({
				 url : "../models/ProgramacionCliente.php",
				 global: false,
				 type: "POST", 
				 data : ({ 
					op : "Eliminar",
					id : id
				 }),
				 dataType: "html",
				 async:false,
				 success: function(data){
				   if(data == 1){
					swal('Excelente!','Programacion eliminada correctamente','success');
					Consultar();
				   }else{
					swal('Oops..!','Error al intentar eliminar programacion!','error');
				   }
				 }
			  }).fail(function(data){
					console.error(data);
				});  
		  }else{
			  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
		  }
		});		
	}
	
	function Agregar(){
	  var fecha       = $("#Fecha").val();
	  var nombres     = $("#NombreCliente").val();
	  var nit         = $("#NitCliente").val();
	  var razon       = $("#RazonCliente").val();
	  var id          = $('#IdCliente').val();
	  var ciudad      = $('#CiudadCliente').val();
	  var bloqueo     = $('#BloqueoCliente').val();
	  var objventas   = $('#ObjVentas').val();
	  var objcartera  = $('#ObjCartera').val();
	  var objJuridica = $('#ObjJuridica').val();
	  var tipo        = $('#Vtipo').val();
	  var RazonVis    = $('#RazonVisita').val();
	  var IdVendedor  = $('#IdVendedor').val();
	  var notas       = $('#Notas').val();
	  var TipoGestion = $('#VtipoGestion').val();
	  var punto_encuentro   = $('input:checkbox[name=punto_encuentro]:checked').val();
	  if(punto_encuentro==undefined){punto_encuentro='';}
	  var arrayFecha  = fecha.split(',');
	  //Validacion de informacion y campos obligatorios  
	  if(id!='' && IdVendedor!=''){
		if(objventas!=""){
			if(objcartera!=""){
				if(objJuridica!=""){
					  //Recorro arreglo fecha y inserto registro en bd
						for (var i=0; i < arrayFecha.length; i++) {
						  console.log(arrayFecha[i] + " / ");						
						//Insercion en la base de datos
						$("#btAgregar").attr('disabled',true);
						//alert(punto_encuentro);
						$.ajax({
							 url : "../models/ProgramacionCliente.php",
							 global: false,
							 type: "POST", 
							 data : ({ 
								op				: "Agregar",
								idven			: IdVendedor,
								eId				: id,
								eFecha			: arrayFecha[i],
								mobj_ventas		: objventas,
								mobj_cartera	: objcartera,
								mobj_juridica	: objJuridica,
								TipoVisita		: tipo,
								RazonVisita		: RazonVis,
								mobj_notas   	: notas,
								TipoGestion     : TipoGestion,
								punto_encuentro : punto_encuentro
							 }),
							 dataType: "html",
							 async:false,
							 success: function(data){ 
							   if(data == 1){
								 Consultar();
								 $("#btAgregar").attr('disabled',false);
								 $("#B_Cliente").focus();
								 swal('Excelente','Cliente programado.','success'); 
							   }else{
								 swal('Error',data,'error');
							   }
							 }		
						 }).fail(function(data){
								console.error(data);
							});  
					   //Fin de la insercion en la base de datos
					   }
				}else{
					swal('Obligatorio','Indique el objetivo en juridica.','error'); 
					$("#ObjJuridica").focus();
				}
			}else{
				swal('Obligatorio','Indique el objetivo en cartera.','error'); 
				$("#ObjCartera").focus();
			}
		}else{
			swal('Obligatorio','Indique el objetivo en ventas.','error');
			$("#ObjVentas").focus();
		}
	  }else{
	   swal('Obligatorio','Existen campos obligatorios vacios verifique e intente nuevamente','error');
	  }
	  
	}
	
	function ActualizarCoordenadas(){
		var lat = $.trim($("#latvis").html());
		var lng = $.trim($("#lonvis").html());
		var cod = $.trim($("#CoordCli").val()); 
		var id  = $.trim($("#CoordVis").val()); 
		var sw  = 0;
		if(lat != 0 && lng != 0){
			$.ajax({
					 url : "../models/ProgramacionCliente.php",
					 global: false,
					 type: "POST", 
					 data : ({ 
						op	: "ActualizarCoordenadas",
						lat	: lat,
						lng : lng,
						cod : cod,
						id  : id 
					 }),
					 dataType: "html",
					 async:false,
					 success: function(data){ 
					   if(data == 1){
						 swal('Excelente','Solicitud realizada con exito.','success'); 
					   }else{
						 swal('Error','Su solicitud no pudo ser realizada, verifique e intente nuevamente','error'); 
					   }
					 }		
			}).fail(function(data){
				console.error(data);
			});  
		}else{
		  swal('Error','No es posible actualizar coordenadas en cero','error');
		}
	}
	
	