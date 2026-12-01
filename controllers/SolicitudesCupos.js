var ArrCli  = new Array();
var ArrExport  = new Array();
$(function(){
   var option = OficinasVentas('S');
   $("#Oficinas,#OficinasRpt").html(option);
	var oficina = $("#OficinasRpt").val();
	ZonasVentas(oficina);
	$("#OficinasRpt").change(function(){
		ZonasVentas($(this).val());
	});
   $("#fhIni,#fhFin").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'yy-mm-dd',
	  width:100,
	  heigth:100,
	});
	$("#fhIni,#fhFin").datepicker('setDate', new Date());
	
   $(".ClassNumero").maskMoney({
            selectAllOnFocus: true, //evento onkeyup 
            prefix: '$',
            thousands: '.',
            decimal: ',',
            allowZero: true,
            precision: 0
          });
   Terceros();
   Limpiar();
   //-------------------------
	carga_anios('anio');
	carga_mes('meses');
	$("#anio, #meses, #estados,#Oficinas").change(function(){
		ConsultarSolicitudes();	   
	});		   
   //-------------------------
   $('#b_cliente').autocomplete({
			  source : function(request,response) {
				Arr_cli = ArrCli;
				valor   = $.trim($('#b_cliente').val());
				 if(validarSiNumero(valor)==1){
					 Arr_cli  = FiltrarCli(valor,Arr_cli,1); 
				 }else{
						 div_cadena=valor;
						 div_cadena=div_cadena.split(" ");
						 for(var x=0;x<div_cadena.length;x++){
						   expr     = $.trim(div_cadena[x]); 
						   Arr_cli  = FiltrarCli(expr,Arr_cli,2);
						 }
				 }
				response(Arr_cli.slice(0, 10));
			},
			maxResults :10,
			minLength: 3,
			search   : function(){},
			open     : function(event, ui){
			},
			select   : function(event, ui){
				$("#codigo_sap").val(ui.item.codigo_sap);
				$("#r_social").val(ui.item.razon_comercial);
				$("#nit").val(ui.item.nit);
				$("#bodega").val(ui.item.bodega);
				$("#dpto").val(ui.item.departamento);
				$("#mpio").val(ui.item.ciudad);
				$("#cupo").val(formatNum(ui.item.cupo_credito,'$'));
				$("#lista").val(ui.item.lista);			
				
			}
		});
	
	$("#btn_guardar").click(function () {
       GuardarSolicitud();         
    });
	$("#libtn2").click(function(){
	   ConsultarSolicitudes();
	});
	$("#btn_guarda_gestion").click(function(){
		CambiarEstado();
	});
	
	$("#ges_estado").change(function(){
		if($(this).val() == 'R'){
			$("#trCausalRechazo").show();
		}else{
			$("#trCausalRechazo").hide();
		}
	});
	$("#btnExport").click(function(){
			// Ejemplo de datos en formato JSON
			const jsonData = ArrExport;
			// Crear una hoja de cálculo en formato XLSX
			const workbook = XLSX.utils.book_new();
			const worksheet = XLSX.utils.json_to_sheet(jsonData);
			XLSX.utils.book_append_sheet(workbook, worksheet, 'Datos');
			// Convertir el libro de trabajo a un Blob
			const excelBlob = new Blob([s2ab(XLSX.write(workbook, { bookType: 'xlsx', type: 'binary' }))], {
			  type: 'application/octet-stream'
			});
			// Guardar el Blob como archivo Excel
			saveAs(excelBlob, 'datos.xlsx');

	})
});

// Función para convertir una cadena a un ArrayBuffer
function s2ab(s) {
  const buf = new ArrayBuffer(s.length);
  const view = new Uint8Array(buf);
  for (let i = 0; i < s.length; i++) {
    view[i] = s.charCodeAt(i) & 0xFF;
  }
  return buf;
}

//Cargue de zonas de ventas
function ZonasVentas(oficina){
    $.ajax({
			type    : "POST",
			url     : "../models/SolicitudesCupos.php",
			async   : false,
			dataType: "json",
			beforeSend : function(){
			},
			data: {
				op      : "S_ZONAS_VENTA",
				oficina : oficina
			},
			success: function(data){ 
			   var zonas = '';
			   if(data.length > 0){
					 zonas = '<option value="0">000000 - TODAS</option>'; 		
				   for(var i=0;i<data.length;i++){
					   zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
				   }//for	
			   }else{
			     zonas = '<option value="999999">NO TIENE ZONA ASIGNADA SOLICITAR AL ADMINISTRADOR</option>';
			   }
			   $("#ZonasRpt").html(zonas);
			}
	}).fail(function(data){
		console.error(data);
	});
}
//Verificacion de si es numero o si son letras
function validarSiNumero(numero){
	x=0;
	if (/^([0-9])*$/.test(numero)){
	   x=1;
	}
	return x;
}
//Filtro de Array de clientes segun campo de busqueda
function FiltrarCli(expr,ArrayCli,op){
	expresion = new RegExp(expr, "i");	//
	switch (parseInt(op)){
		//por codigo
		case 1:	
		  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.codigo_sap));		  //
		  if(filtro.length==0){
			  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.nit));
		  }
		  if(filtro.length==0){
			  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.telefonos));
		  }
		break;
		//por descripcion 
		case 2:
		  filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.nombres));
		  if(filtro.length==0){
			filtro    = ArrayCli.filter(ArrayCli => expresion.test(ArrayCli.razon_comercial));   
		  }
		break;
	}	
	return filtro;
}
//funcion que carga la imagen de "cargando..."
function LoadImg(texto){
	var n = 0; 
	html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
			'<figcaption id="txtTimer">'+n+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
	//Timer	
	var l = document.getElementById("txtTimer");
	window.setInterval(function(){
	  l.innerHTML = n;
	  n++;
	},1000);
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
}
function Terceros(){	
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/SolicitudesCupos.php",
		async:true,
		dataType: "json",
		beforeSend: function(){
			LoadImg('Cargando clientes...');
		},
		data: {
		   op  : 'B_TERCEROS',
		   org : $("#Organizacion").val()
		},
		success: function(data){
			if(data.length>0){
						
					  for(var i=0;i<data.length;i++){
						 d=data[i];
						 det={
								 'value'                :d.value,
								 'nombres'		        :d.nombres,
								 'razon_comercial'      :d.razon_comercial , 
								 'codigo_sap' 		    :$.trim(d.codigo_sap),
								 'nit'            		:$.trim(d.nit),
								 'email'      		    :d.email,
								 'telefonos'            :d.telefonos,
								 'cupo_credito'         :d.cupo_credito,
								 'direccion'    		:d.direccion,
								 'ciudad'     		    :d.ciudad,
							     'departamento'         :d.departamento,
								 'bodega'               :d.bodega,
								 'bodega_desc'          :d.bodega_desc,
								 'lista'                :d.lista,
								 'condicion_pago'     	:d.condicion_pago,
								 'vendedor'     		:d.vendedor,
								 'televendedor'         :d.televendedor
						 }//det
						 ArrCli.push(det);
					 }//for 
			
		}//			
	 }
	}).error(function(error){
	console.log(error);		
	}).always(function(){
		UnloadImg();
	});
}
function CausalesAumentoCupo(){	
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/SolicitudesCupos.php",
		async:true,
		dataType: "json",
		beforeSend: function(){
			
		},
		data: {
		   op  : 'B_CAUSALES_AUMENTO_CUPO'
		},
		success: function(data){
			let options = '<option value="">SIN ASIGNAR</option>';
			if(data.length>0){
				
				for(var i=0; i<=data.length-1; i++){
					options+='<option value="'+data[i].id+'">'+data[i].causal+'</option>';
				}
				$("#causal").html(options);
			}
		}
	});
}

async function GuardarSolicitud(){
	let codigo_sap  = $.trim($("#codigo_sap").val());
	let causal      = $.trim($("#causal").val());
	let comentario  = $.trim($("#comentario").val());
	let cupo_sol    = unformatNum($.trim($("#cupo_sugerido").val()));
	let cupo_actual = unformatNum($.trim($("#cupo").val()));
    let org         = $("#Organizacion").val();
	let prioridad   = $("#prioridad").val();
	let FechaActual = FechaActualAmd();
	
	//--Adjunto
	let sw          = 0;
	let NombreAdj   = codigo_sap+'_'+org+'_'+FechaActual+'_'+cupo_sol;
	const inputFile = document.getElementById('adjuntos');
	let archivo     = inputFile.files[0];	
	if($("#adjuntos").val()!=''){
			
			var respuesta   =  await subirArchivos(archivo, { 
											 validateSize:false,
											 maxSize:0, 
											 validateExt:false,
											 typesFile:{ document:['pdf'] },
											 ruta:'web/SolicitudesCuposCredito'
											}, 
											{ 
											 cambio_nombre : true,
											 nuevo_nombre  : NombreAdj
											} );	
		console.log(respuesta);
		   if(!respuesta.ok){
			   sw = 1;
		   }
	}
	//--Adjunto
	if(sw == 0){
		if(codigo_sap != ''){
			if(causal!=''){
				if(cupo_sol !='' && cupo_sol > 0){
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/SolicitudesCupos.php",
						async:true,
						dataType: "json",
						beforeSend: function(){

						},
						data: {
						   op  : 'G_SOLICITUD_CUPO',
							codigo_sap  : codigo_sap,
							causal      : causal,
							comentario  : comentario,
							cupo_sol    : cupo_sol,
							cupo_actual : cupo_actual,
							org         : org,
							prioridad   : prioridad,
							adjunto     : NombreAdj 
						},
						success: function(data){console.log(data);
							if(!data.error){
								swal('Excelente',data.msj,'success');
								Limpiar();
							}else{
								swal('Error',data.msj,'error');
							}
						}
					});
				}else{
					swal('Oops','El cupo solicitado es invalido.','error');
				}

			}else{
				swal('Oops','Debe seleccionar una causal.','error');
			}
		}else{
			swal('Oops','Debe seleccionar un cliente.','error');
		}
	}else{
	  swal('Oops','Hubo un error al cargar el archivo.','error');	
	}
	
}

function Limpiar(){
	$("form input:text, textarea,input:file").val('');	
	CausalesAumentoCupo();	
}

function VisualizarPDF(name){
	$("#ContenidoPDF").html('<embed src="https://app.pwmultiroma.com/web/SolicitudesCuposCredito/'+name+'.pdf" frameborder="0" width="100%" height="400px">');
	$("#ModalPDF").modal("show");
}
function ConsultarSolicitudes(){
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/SolicitudesCupos.php",
		async:true,
		dataType: "json",
		beforeSend: function(){
			LoadImg('Cargando solicitudes...');
		},
		data: {
		   op      : 'S_SOLICITUD_CUPO',
		   org     : $("#Organizacion").val(),
		   anio    : $("#anio").val(),
		   mes     : $("#meses").val(),
		   estado  : $("#estados").val(),
		   oficina : $("#Oficinas").val()
		},
		success: function(data){ 
			if(data!='' && data !=null){
				    var idRol = $("#rol").val();
					var tabla = '<table class="table" width="100%" id="table_result">'+
								  '<thead>'+
									'<tr>'+
									 '<th>OFICINA</th>'+
									 '<th>FECHA</th>'+
									 '<th>CODIGO</th>'+
									 '<th>RAZON</th>'+
									 '<th>NOMBRES</th>'+
									 '<th>CUPO SOLICITADO</th>'+
						             '<th>LISTA</th>'+
									 '<th>SOLICITA</th>'+
									 '<th>ZONA</th>'+
						             '<th>CAUSAL</th>'+
						             '<th>ESTADO</th>'+
									 '<th>GESTION</th>';
							if(idRol == 48 || idRol == 1 || idRol == 17  || idRol == 72){
						      tabla+='<th>DEL</th>';
							}
							tabla+='</tr>'+
								  '</thead>'+
								  '<tbody>';
				   ArrExport = [];
				   for(var i=0; i<=data.length-1; i++){
					   let d = data[i];
					   //JSON para la exportacion de la informacion
					   
					   det={
							'SOCIEDAD'		    :d.organizacion_ventas,
							'OFICINA'		    :d.oficina_ventas,
							'ZONA'		        :d.zona_ventas,
							'ZONA DESCRIPCION'	:d.zona_descripcion,
						    'LISTA'             :d.lista,
							'CODIGO SAP'        :d.codigo_sap,
							'NOMBRES'		    :d.nombres,
							'RAZON SOCIAL'		:d.razon_comercial,
							'CUPO ACTUAL'		:formatNumberES(d.cupo_actual),
							'CUPO SOLICITADO'	:formatNumberES(d.cupo_solicitado),
							'CUPO AUTORIZADO'	:formatNumberES(d.cupo_autorizado),
							'USUARIO SOLICITA'	:d.usuario_solicita,
							'FECHA SOLICITA'	:d.fecha_solicita,
							'ESTADO'		    :d.estado,
						    'CAUSAL'            :d.causal,
 							'PROMEDIO VENTA TRIMESTRE':formatNumberES(d.prom_venta_3mes)

						 }//det
						 ArrExport.push(det);
					    //--Datos de tabla
					    var estilo = '';
					    var priority = '';
					    switch(data[i].estado){
							case 'S':{estilo = 'circle-s';}break;
							case 'R':{estilo = 'circle-r';}break;
							case 'A':{estilo = 'circle-a';}break;
						}
					    switch(data[i].prioridad){
							case '1':{priority = '<i class="fa-solid fa-star" style="color: #fd1717;"></i>'; }break;
							case '2':{priority = '<i class="fa-solid fa-star" style="color: #fdf517;"></i>'; }break;
							case '3':{priority = '<i class="fa-solid fa-star" style="color: #17fd7a;"></i>'; }break;
						}
					     tabla+='<tr>'+
						          /*0*/  '<td>'+priority+' '+data[i].oficina_ventas+'</td>'+
						          /*1*/  '<td>'+data[i].fecha_solicita+'</td>'+
								  /*2*/  '<td>'+data[i].codigo_sap+'</td>'+
								  /*3*/  '<td>'+data[i].razon_comercial+'</td>'+
								  /*4*/  '<td>'+data[i].nombres+'</td>'+
								  /*5*/  '<td>'+formatNum(data[i].cupo_solicitado,'$')+'</td>'+
							      /*6*/  '<td>'+data[i].lista+'</td>'+
								  /*7*/  '<td>'+data[i].usuario_solicita+'</td>'+ 
								  /*8*/  '<td>'+data[i].zona_ventas+' - '+data[i].zona_descripcion+'</td>'+			
							      /*9*/  '<td>'+data[i].causal+'</td>'+ 
							      /*10*/ '<td style="display:none;">'+data[i].comentario+'</td>'+ 
							      /*11*/ '<td align="center"><div class="'+estilo+'">'+data[i].estado+'</div></td>'+					
								  /*12*/ '<td align="center" onClick="AbrirGestion(this);">'+
											'<button type="button" class="btn btn-default btn-sm" aria-label="Left Align" >'+
											  '<span class="glyphicon glyphicon-send" aria-hidden="true">'+'</span>'+
											'</button>'+
										 '</td>'+
								  /*13*/ '<td style="display:none;">'+data[i].id+'</td>'+
							      /*14*/ '<td style="display:none;">'+data[i].comentario_modifica+'</td>'+
							      /*15*/ '<td style="display:none;">'+data[i].usuario_modifica+'</td>'+
							      /*16*/ '<td style="display:none;">'+data[i].fecha_modifica+'</td>'+
					              /*17*/ '<td style="display:none;">'+data[i].cupo_autorizado+'</td>'+
					              /*18*/ '<td style="display:none;">'+data[i].causal_rechazo+'</td>'+
					              /*19*/ '<td style="display:none;">'+data[i].prom_venta_3mes+'</td>'+
							      /*20*/ '<td style="display:none;">'+data[i].adjunto+'</td>';
								if( idRol == 1 || idRol == 17 || idRol == 72  || idRol == 73){ 
									if(data[i].estado == 'S'){
										tabla+='<td align="center" onClick="EliminarSol('+data[i].id+',this);">'+
												'<button type="button" class="btn btn-danger btn-sm" aria-label="Left Align" >'+
												  '<span class="glyphicon glyphicon-trash" aria-hidden="true">'+'</span>'+
												'</button>';
									}else{
										tabla+='<td align="center">'+
												'<button type="button" class="btn btn-danger btn-sm" aria-label="Left Align" disabled >'+
												  '<span class="glyphicon glyphicon-trash" aria-hidden="true">'+'</span>'+
												'</button>';
									}
								 
								}
								  tabla+='</tr>'; 
				   }
				   tabla+='</tbody></table>';
				   $("#dvResultSolicitudes").html(tabla);
				   theTable = $("#table_result");
					$("#filtro").keyup(function() {
					  $.uiTableFilter(theTable, this.value);
					});
			}else{
			   $("#dvResultSolicitudes").html(`<div class="alert alert-danger" role="alert">
												  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
												  <span class="sr-only"></span> <b>NO HAY REGISTROS PARA LAS CONDICIONES SELECCIONADAS</b>
											   </div>`);
			}
		}
	}).always(function(){
		UnloadImg();
	});
}
function EliminarSol(id){
	swal({
		  title  : "Esta seguro de eliminar esta solicitud?",   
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
				type: "POST",
				encoding:"UTF-8",
				url: "../models/SolicitudesCupos.php",
				async:false,
				dataType: "json",
				error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
				},
				beforeSend: function(){},
				data: {
				   op : 'D_SOLICITUD_CUPO',
				   id : id
				},
				success: function(data){
					if(!data.error){
						swal('Excelente',data.msj,'success');
						ConsultarSolicitudes();
						Limpiar();
					}else{
						swal('Error',data.msj,'error');
					}					
				}
			});
		  }else{
			 swal("Cancelado", "La operacion ha sido cancelada!", "error");  
		  }
		});
	
}
function AbrirGestion(obj){
	var ob = $(obj).parent();
	//datos de solicitud
	$("#dv_nombres").html(ob.find('td').eq(3).html());
	$("#dv_razon").html(ob.find('td').eq(4).html());
	$("#dv_cupo_solicitado").html(ob.find('td').eq(5).html());
	$("#dv_causal").html(ob.find('td').eq(9).html());
	$("#dv_comentarios").html(ob.find('td').eq(10).html());
	$("#dv_promedio3mes").html(formatNum(ob.find('td').eq(19).html(),'$'));
	//--datos de gestion
	let estado = ob.find('td').eq(11).find('div').html();
	let rol    = $.trim($("#rol").val());
	$("#ges_estado").val(estado);
	$("#ges_id").val(ob.find('td').eq(13).html());
    $("#tdAdjunto").html(`<button type="button" class="btn btn-default" onClick="VisualizarPDF('${ob.find('td').eq(20).html()}')" title="Ver Adjunto">
							<i class="fa-solid fa-paperclip"></i> Ver Adjunto
						  </button> `);
	if(estado != 'S'){
		$("#ges_estado").attr('disabled',true);
		$("#ges_cupo").attr('disabled',true);
		$("#ges_comentario").attr('disabled',true);
		$("#btn_guarda_gestion").hide();
		//------
		$("#ges_comentario").val(ob.find('td').eq(14).html());
		$("#ges_usuario").html(ob.find('td').eq(15).html());
		$("#ges_fecha").html(ob.find('td').eq(16).html());
		$("#ges_cupo").val(formatNum(ob.find('td').eq(17).html(),'$'));		
		
		if(estado == 'R'){
			$("#trCausalRechazo").show();
			$("#ges_causal_rechazo").val(ob.find('td').eq(18).html());
			$("#ges_causal_rechazo").attr('disabled',true)
		}else{
			$("#trCausalRechazo").hide();
			$("#ges_causal_rechazo").attr('disabled',false);
		}
		
	}else{
		$("#trCausalRechazo").hide();
		$("#ges_comentario").val('');
		$("#ges_usuario").html('');
		$("#ges_fecha").html('');
		$("#ges_cupo").val('$0');	
		if(rol == 1 || rol == 17 || rol == 72 || rol == 73){ //Administradores, gerencia administrativa, gerencia de cartera
			$("#ges_estado").attr('disabled',false);
			$("#ges_cupo").attr('disabled',false);
			$("#ges_comentario").attr('disabled',false);
			$("#btn_guarda_gestion").show();
		}else{
			$("#ges_estado").attr('disabled',true);
			$("#ges_cupo").attr('disabled',true);
			$("#ges_comentario").attr('disabled',true);
			$("#btn_guarda_gestion").hide();    
		} 
		
	}
	
	
	$("#ModalGestion").modal('show');
}

function CambiarEstado(){
	let id         = $("#ges_id").val();
	let estado     = $("#ges_estado").val();	
	let estado_txt = $("#ges_estado option:selected").text();
	let comentario = $("#ges_comentario").val();
	let cupo       = unformatNum($("#ges_cupo").val());
	let causal_rechazo = 0;
	
	
	
	if(estado != 'S'){
		if(estado == 'R'){causal_rechazo = $("#ges_causal_rechazo").val();}
		swal({
		  title              : "Esta seguro actualizar?",   
		  text               : "La solicitud quedara con estado : "+estado_txt+" y con cupo : "+formatNum(cupo,'$')+"?",   
		  type               : "question",    
		  showCancelButton   : true,   
		  confirmButtonColor : "#82ED81",   
		  cancelButtonColor  : "#FFA3A4",
		  confirmButtonText  : "Aceptar",   
		  cancelButtonText   : "Cancelar",   
		  closeOnConfirm     : true,   
		  closeOnCancel      : false
		}).then((result) => {
		  if (result.value) {
			 $.ajax({
				type: "POST",
				encoding:"UTF-8",
				url: "../models/SolicitudesCupos.php",
				async:false,
				dataType: "json",
				error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
				},
				beforeSend: function(){},
				data: {
				   op             : 'U_SOLICITUD_CUPO',
				   id             : id,
				   estado         : estado,
				   comentario     : comentario,
			  	   cupo           : cupo,
				   causal_rechazo : causal_rechazo
				},
				success: function(data){ console.log(data);
					if(!data.error){
						swal('Excelente',data.msj,'success');
						ConsultarSolicitudes();
						Limpiar();
					}else{
						swal('Error',data.msj,'error');
					}				
					$("#ModalGestion").modal('hide');
				}
			});
		  }else{
			 swal("Cancelado", "La operacion ha sido cancelada!", "error");  
		  }
		});
	}else{
		 swal("Cancelado", "Debe autorizar o rechazar la solicitud!", "error");  
	}
	
	
}

function ReporteResumen(){
	let fhIni   = $("#fhIni").val();
	let fhFin   = $("#fhFin").val();
	let zona    = $("#ZonasRpt").val();
	let oficina = $("#OficinasRpt").val();
	$.ajax({
				type: "POST",
				encoding:"UTF-8",
				url: "../models/SolicitudesCupos.php",
				async:false,
				dataType: "json",
				error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
				},
				beforeSend: function(){},
				data: {
				   op      : 'S_REPORTE_RESUMEN',
				   fhIni   : fhIni,
				   fhFin   : fhFin,
				   zona    : zona,
				   oficina : oficina
				},
				success: function(data){ console.log(data);
				    if (data.length > 0) {
							var tabla=	`<table class="table" width="100%" id="table_result">
											<thead>
												<tr>
													<th>ID</th>
													<th>CAUSAL</th>
													<th>CANTIDAD</th>
													<th>CUPO SOLICITADO</th>
													<th>GESTIONADAS</th>
													<th>CUMPTO GESTIONADAS</th>
													<th>CUPO AUTORIZADO</th>
													<th>CUMPTO CUPOS SOLICITADOS</th>
												</tr>
											</thead>
											<tbody>`;
						    var totCantidad = 0;
						    var totSolicitado = 0;
						    var totGestionadas = 0;
						    var totAutorizado = 0;
						    var totCumplimiento = 0;
							data.forEach(function (row) {
								totCantidad    += parseInt(row.cantidad);
								totSolicitado  += parseFloat(row.cupo_solicitado);
								totGestionadas += parseInt(row.gestionadas);
								totAutorizado  +=  parseFloat(row.cupo_autorizado);
								
								tabla += `<tr>
											<td>${row.id_causal}</td>
											<td>${row.causal}</td>
											<td>${row.cantidad}</td>
											<td>${formatNumberES(row.cupo_solicitado,0,'$')}</td>
											<td>${row.gestionadas}</td>
											<td>${formatNumberES((row.cump_gestionada*100),2,'%')}</td>
											<td>${formatNumberES(row.cupo_autorizado,0,'$')}</td>
											<td>${formatNumberES((row.cump_cupos*100),2,'%')}</td>
										</tr>`;
							});
						    tabla += `</tbody>                              
									  <thead>
										<tr>
											<th colspan="2">TOTALES</th>
											<th>${totCantidad}</th>
											<th>${formatNumberES(totSolicitado,0,'$')}</th>
											<th>${totGestionadas}</th>
											<th>${formatNumberES(((totGestionadas/totCantidad)*100),2,'%')}</th>
											<th>${formatNumberES(totAutorizado,0,'$')}</th>
											<th>${formatNumberES(((totAutorizado/totSolicitado)*100),2,'%')}</th>
										</tr>
									  </thead> 
									  </table>`;
                            $("#dvResultReportes").html(tabla);
					} else {
						    $("#dvResultReportes").html(`<div class="alert alert-danger" role="alert">
																	<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
																	<span class="sr-only">Error:</span>
																	NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
																  </div>`);
				    }
					
				}
			});
}