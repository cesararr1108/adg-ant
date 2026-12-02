$(function(){
	function loadTokenEmpresa() {
		var soc = $.trim($("#Organizacion").val());
		console.log('loadTokenEmpresa org seleccionada:', soc);
		if (!soc) {
			console.warn('No hay organización seleccionada, no se carga token');
			return;
		}
		$.ajax({
			url: '../models/ConsolidadorWeb2.php',
			type: 'POST',
			data: {
				op: 'get_config_lyon',
				sociedad: soc
			},
			dataType: 'json',
			async: true,
			success: function (res) {
				console.log('Respuesta get_config_lyon:', res);
				if (res && res.success) {
					$("#tokenEmpresa").val(res.token || '');
					console.log('Token LyonFE cargado para org', soc, ':', res.token);
				} else {
					console.error('Respuesta inesperada de get_config_lyon', res);
				}
			},
			error: function (xhr, status, err) {
				console.error('No se pudo cargar config LyonFE para org', soc, status, err);
			}
		});
	}

	loadTokenEmpresa();

	$("#Organizacion").change(function () {
		loadTokenEmpresa();
	});

	ion.sound({
		sounds: [
			{name: "beep"},
			{name: "error"}
		],
		path: "../lib/js/sounds/",
		preload: true,
		volume: 6.0
	});
	Limpiar();
    Almacenes();
    Listar_ubicacion_consolidacion();
	
	$("#BtnModalprefactura").hide();

	
	$("#canasta").on("keyup",function(ob){
	   tecla = (document.all) ? ob.keyCode : ob.which;
	   if(tecla==13){ 
			Usuario_consolida();	 
		}
   }); 
   $("#Canasta_prefactura").on("keyup",function(ob){
	  tecla = (document.all) ? ob.keyCode : ob.which;
	  if(tecla==13){ 
		Mostrar_canasta_de_ot()   
	   }
  }); 
  $("#sincronizar").on("click",function(ob){
  	   Sincronizar();   
  }); 
 
  $("#Canasta_liberar").on("keyup", function (ob) {
	tecla = (document.all) ? ob.keyCode : ob.which;
	if (tecla == 13) {
		// Obtener el valor ingresado
		const canastaIngresada = $("#Canasta_liberar").val().trim();

		// Verificar si la canasta está en la tabla
		const canastaExiste = $("#tabla_canastas_eliminar tbody tr").toArray().some(row => {
			return $(row).find("td:nth-child(2)").text().trim() === canastaIngresada;
		});

		if (!canastaExiste) {
			// Mostrar alerta si no está en la tabla
			Swal.fire({
				icon: "error",
				title: "Error",
				text: "La canasta no se encuentra entre las posibles por eliminar.",
				confirmButtonText: "Entendido"
			});
			return; // Salir sin ejecutar Liberar_canastas
		}

		// Si la canasta está en la tabla, ejecutar la función
		Liberar_canastas();
		Listar_canastas_que_puede_eliminar();
	}
});
//LIBERAR CANASTAS
$("#BtnModalliberarcanasta").on("click", function () {
     $("#ModalLiberarCanasta").modal('show');

     $("#ModalLiberarCanasta").on('shown.bs.modal', function () {
		Listar_canastas_que_puede_eliminar();
        $("#Canasta_liberar").val(''); // Limpia el campo
        $("#Canasta_liberar").focus(); // Establece el foco
    });
}); 
$("#BtnModalprefactura").on("click", function (ob) {
    Validar_canastas_prefactura(); // Llamada a la función para validar las canastas
    $("#Modalprefactura").modal('show'); // Mostrar el modal

    // Al mostrar el modal, aplicar el foco al campo específico dentro de ese modal
    $("#Modalprefactura").on('shown.bs.modal', function () {
        // Limpiar el campo y poner el foco en el input correspondiente
        $("#Canasta_prefactura").val(''); // Limpiar el campo de canasta (si aplica)
        $("#Canasta_prefactura").focus(); // Establecer el foco en el campo
    });
});

$("#btn_modal_facturar").on("click",function(ob){
	$("#btn_modal_facturar").prop("disabled", true);
  llamarws();

}); 
   
  

});

var Factura='';
var pendientes=0;
var pendientes_calles=0;
// Función para congelar la venta (mostrar el spinner con fondo gris)
function Poner_cargando() {
	$('#spinnerContainer').show(); // Muestra el contenedor del spinner
  }
  
  // Función para quitar el spinner (descongelar la venta)
  function Quitar_cargando() {
	$('#spinnerContainer').hide(); // Oculta el contenedor del spinner
  }
 


  
  async function Usuario_consolida() {
    var cupo_consolidacion; // ESTA VARIABLE ME DICE SI TENGO O NO CUPO PARA CONSOLIDAR MERCANCIA

    if (Listar_ubicacion_consolidacion(1) == 0) {
        cupo_consolidacion = 0;
    } else {
        cupo_consolidacion = 1;
    }

    $.ajax({
        url: "../models/ConsolidadorWeb2.php",
        global: false,
        type: "POST",
        data: ({
            op: "Usuario_consolida",
            canasta: $("#canasta").val(),
            almacen: $("#Almacen").val()
        }),
        dataType: "json",
        beforeSend: function () {
            Poner_cargando();
        },
        success: async function (data) { // Declara el callback como async
            Quitar_cargando();
            if (data.length > 0) {
                if (data != 1 && data != 2) {
                if(data[0].TIPO=='CORRECTO'){ 
						for(var i=0; i<=data.length-1; i++){ 
							 
							if   (data[0].ID_USR_CONSOLIDA==$("#usuario").val() && data[i].ESTADO==2) 
								{   //console.log('1')
                                $("#ot").val(data[0].OT);
                                $("#calle_consolidado").val(data[0].CALLE_CONSOLIDACION);//se debe limpiar en cada pistoleada
                                $("#calle_consolidado_pre_factura").val(data[0].CALLE_CONSOLIDACION);//se debe limpiar en cada pistoleada
																
                                Actualizar_calle_consolidacion_canasta();
                                Informacion_canasta();
                                $('#canasta').val('');
                            }
                            else  if (cupo_consolidacion=='0' && (data[i].ID_USR_CONSOLIDA=='' || data[i].ID_USR_CONSOLIDA=='0')  ) 

                                {
									//console.log('2')
									Swal.fire({
										title: 'Opps',
										text: 'NO SE CUENTA CON ESPACIO PARA ARRUMAR LAS CANASTAS DE ESTA OT, A LA ESPERA DE LIBERAR ESPACIO PARA CONSOLIDAR.',
										icon: 'warning',  // El ícono 'warning' es equivalente al de tipo 'warning' en la versión anterior
										confirmButtonText: 'Aceptar'
									});
									
								}
								else  if (cupo_consolidacion!='0' && (data[i].ID_USR_CONSOLIDA=='' || data[i].ID_USR_CONSOLIDA=='0')  ) 
		
										{
											//console.log('3')
											Swal.fire({
												title: 'Esta canasta pertenece a una OT que no está siendo consolidada',
												text: "¿Deseas realizar su consolidación con tu usuario?",
												icon: 'warning',  // Usamos icon en lugar de type en SweetAlert2
												showCancelButton: true,
												confirmButtonColor: '#3085d6',
												cancelButtonColor: '#d33',
												confirmButtonText: 'Aceptar',
												cancelButtonText: 'Cancelar'
											}).then((result) => {
												if (result.isConfirmed) { // result.isConfirmed es el nuevo enfoque en SweetAlert2
													var html = '<select id="calle_consolidado_nueva" class="form-control input-sm">' + Listar_ubicacion_consolidacion(1) + '</select>';
											
													Swal.fire({
														title: 'Seleccionar ubicación para guardar las canastas a consolidar.',
														html: html,
														icon: 'warning',  // Usamos icon en lugar de type en SweetAlert2
														showCancelButton: true,
														confirmButtonColor: '#3085d6',
														cancelButtonColor: '#d33',
														confirmButtonText: 'Continuar',
														cancelButtonText: 'Cancelar',
														focusConfirm: false,
														onOpen: function () {
															$('.select2').select2({
																minimumResultsForSearch: 15,
																width: '100%',
																placeholder: 'Seleccione',
																language: 'es'
															});
														}
													}).then((result) => {
														if (result.isConfirmed) { // result.isConfirmed en SweetAlert2
															Asignar_calle_consolidacion($("#calle_consolidado_nueva").val());
															Informacion_canasta();  // Traer datos de la OT y la canasta
															$('#canasta').val('');
														} else {
															// Limpiar los campos si se cancela
															$('#canasta').val('');
															$("#ot").val('');
															$("#nfactura").val('');
															$("#calle_consolidado").val('');
															$("#BtnModalprefactura").hide();
														}
													});
											
												} else {
													// Limpiar campos si se cancela la primera confirmación
													$('#canasta').val('');
													$("#ot").val('');
													$("#nfactura").val('');
													$("#calle_consolidado").val('');													
													$("#calle_consolidado_pre_factura").val('');
													$("#BtnModalprefactura").hide();
												}
											});
											
								} 
								else  if (data[i].ID_USR_CONSOLIDA!=$("#usuario").val() ) 
								{
									//console.log('4')
									Swal.fire({
										title: "Opps",
										text: "La OT #" + data[i].OT + " está siendo consolidada, por el usuario " + data[i].USR_CONSOLIDA,
										icon: "warning",
										showConfirmButton: false,  // Oculta el botón de confirmación
										timerProgressBar: true,  // Muestra una barra de progreso del temporizador
									});
									
								
								
								 $('#canasta').val('');
								 $("#ot").val('');  
								 $("#nfactura").val('');  
								 $("#calle_consolidado").val(''); 													
								 $("#calle_consolidado_pre_factura").val('');
								 $("#InformacionCanasta").html(''); 
								 $("#InformacionFacturaElectronica").html(''); 
							   } 
							   else   if (data[i].ID_USR_CONSOLIDA == $("#usuario").val() && data[i].ESTADO == 3) {
								console.log('linea228');
                                $("#ot").val(data[0].OT);
                                $("#calle_consolidado").val(data[i].CALLE_CONSOLIDACION);													
								$("#calle_consolidado_pre_factura").val(data[i].CALLE_CONSOLIDACION);		


                                if (data[i].FACTURA != '' && data[i].ID_USR_EMPAQUE == '') {
                                    $("#nfactura").val(data[i].NUMEROS_FACTURAS); 
									console.log('linea235');
                                    // Verifica y procesa las facturas de forma asincrónica
								if (data[i].NUMEROS_FACTURAS && data[i].NUMEROS_FACTURAS.trim() !== '') {
									// Elimina posibles comas al final y divide en un array
									const numerosFacturas = data[i].NUMEROS_FACTURAS.replace(/,+$/, '').split(",").filter(factura => factura.trim() !== '');
									
									for (let j = 0; j < numerosFacturas.length; j++) {
										// Espera a que cada factura se procese antes de continuar
										//console.log(data[i].OT+' '+ data[i].ALMACEN)
										await Guardar_nfactura_sap(data[i].OT, data[i].ALMACEN, data[i].CALLE_CONSOLIDACION, numerosFacturas[j].trim());
									}
									await Consultar_factura_electronica(numerosFacturas);	
								}

                                }
                            }  
							  else  if (data[i].ID_USR_CONSOLIDA==$("#usuario").val() && data[i].ESTADO==4  ) 
							  { //FACTURADA Y ASIGNADA A EMPACADOR
								//console.log('5') 
							   $("#ot").val(data[0].OT);
							   $("#calle_consolidado").val(data[i].CALLE_CONSOLIDACION);										
							   $("#calle_consolidado_pre_factura").val(data[i].CALLE_CONSOLIDACION);	
							   $("#nfactura").val(data[i].NUMEROS_FACTURAS); 								
							   const numerosFacturas = data[i].NUMEROS_FACTURAS.replace(/,+$/, '').split(",").filter(factura => factura.trim() !== '');
							   await Consultar_factura_electronica(numerosFacturas);	

 								 								  
							   if(data[i].FACTURA != '' && data[i].ID_USR_EMPAQUE != '')
							   {
								const numerosFacturas = data[i].NUMEROS_FACTURAS.replace(/,+$/, '').split(",").filter(factura => factura.trim() !== '');
								//console.log('log-6')
								//console.log(numerosFacturas)
								Swal.fire({
									icon: 'success',
									title: 'Atención',
									text: data[i].MENSAJE
								  });  
								console.log('linea271');
								  await Consultar_factura_electronica(numerosFacturas);	
								  } 
								  						   
							 } 
					   }	 					   
                }                   
                else if(data[0].TIPO=='ERROR'){ 
				 Swal.fire({
					icon: 'warning',
					title: 'Opps',
					text: data[0].MENSAJE
				  });//La canasta no puede ser consolidada, NO TIENE OT AMARRADA o NO SE A CREADO LA CANASTA
				   $('#canasta').val('');
					  $("#ot").val('');  
					  $("#nfactura").val('');  
					  $("#calle_consolidado").val(''); 										
					  $("#calle_consolidado").val('');	
					  $("#BtnModalprefactura").hide();
					  $("#InformacionCanasta").html(''); 
					  $("#InformacionFacturaElectronica").html(''); 
                }        
           } 
		}
	}
		}); 
		
		//console.warn('foco')
		$("#canasta").focus();
		//console.warn('fin foco')
}
  function Asignar_calle_consolidacion(ob)
  {
	 // console.log(ob+' - '+$("#Almacen").val()+' - '+$("#canasta").val()+' - '+$("#ot").val());
	 
  $.ajax({     
			url      : "../models/ConsolidadorWeb2.php",
			global   : false,
			type     : "POST",
			data     : ({
				op                        : "Asignar_calle_consolidacion",
				calle_consolidado_nueva   : ob,
				almacen                   : $("#Almacen").val(),
				cod_canasta               : $("#canasta").val(),
				ot                        : $("#ot").val(),
				id_usr                    : $("#usuario").val()
							  
			}),
			dataType : "json",
			async    : false,
			success  : function(data)
			  { 
				$("#ot").val(data[0].OT);  
				$("#calle_consolidado").val(data[0].CALLE_CONSOLIDADO);  
				$("#calle_consolidado_pre_factura").val(data[0].CALLE_CONSOLIDADO);  
			  }
		  });
  }
  
  function Sincronizar()
  {	 
	//console.log('inicio sincronizacion')
  $.ajax({     
			url      : "../models/ConsolidadorWeb2.php",
			global   : false,
			type     : "POST",
			data     : ({
				op                        : "Sincronizar", 
				ot                        : $("#ot").val() 							  
			}),
			dataType : "json",
			async    : false,
			success  : function(data)
			  { 
				//console.log(data)
				swal.fire({
					title: "Perfecto",
					text: "Escanea nuevamente la canasta para culminar la sincronización",
					icon: "success",
					confirmButtonText: "Aceptar"
				});
								$("#Modalprefactura").modal('hide');
			}
		  });
  }
  function Asignar_empacador(ob,nfactura)
  {
  $.ajax({     
			url      : "../models/ConsolidadorWeb2.php",
			global   : false,
			type     : "POST",
			data     : ({
				op                        : "Asignar_empacador",
				nfactura                  : nfactura,
				oficina                   : $("#Oficina").val(),
				almacen                   : $("#Almacen").val(),
				cod_canasta               : $("#canasta").val(),
				ot                        : $("#ot").val(),
				id_usr_empaca             : ob
							  
			}),
			dataType : "json",
			async    : false,
			success  : function(data)
			  { 
				if(data[0].TIPO=='CORRECTO'){
					swal.fire({
						title: "Perfecto",
						text: data[0].RESPUESTA,
						icon: "success",
						confirmButtonText: "Aceptar"
					});
									}
				if(data[0].TIPO=='ERROR'){
					swal.fire({
						title: "Error",
						text: data[0].RESPUESTA,
						icon: "warning",
						confirmButtonText: "Aceptar"
					});
										}
				Limpiar();
 			  }
		  }); 
  }

function Canastas_pendientes()
{
	
	Factura='';
	pendientes=0;
	pendientes_calles=0;
	$.ajax({     
		url      : "../models/ConsolidadorWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Canastas_pendientes",
			almacen                   : $("#Almacen").val(), 
			ot                        : $("#ot").val() 
						  
		}),
		dataType : "json",
		async    : true,
		beforeSend: function(){
		  Poner_cargando();
	  },
		success  : function(data)
		  { Quitar_cargando();
			//console.log(data)
			pendientes=data[0].rs;   
		  }
	  });
	  Separacion_pendiente();
	  Validar_canastas_prefactura();
}
function Validar_canastas_prefactura()
{	
	
	$.ajax({     
		url      : "../models/ConsolidadorWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Canasta_en_ot",
			almacen                   : $("#Almacen").val(), 
			ot                        : $("#ot").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   Poner_cargando();
	  },
		success  : function(data)
		  { 
			Quitar_cargando();
 			 var detalle='';
			 var color;
			 var nautorizados=0;

			 for(var i=0; i<=data.length-1; i++){ 
				$("#Canasta_prefactura").val('');
				nautorizados+=parseInt(data[i].CANASTA_PREFACTURA,2); 
				if(data[i].CANASTA_PREFACTURA==0){color='table-danger';} else {color='table-success';}
			    detalle+='<tr class="'+color+'">'+
						'<td>'+data[i].OT+'</td>'+
						'<td>'+data[i].CANASTA+'</td>'+									
 					 '</tr>'; 
 			}
			if(nautorizados==i){
 				$("#btn_modal_facturar").prop("disabled", false);

 
			}
			else{
				$("#btn_modal_facturar").prop("disabled", true);

 			}
			 var tabla = '<table width="100%" class="table">'+
			 '<thead>'+ 
						  '<tr>'+
						   '<th>OT</th>'+
						   '<th>CANASTA</th>'+ 							   
						  '<tr>'+
						 '</thead>'+
						 '<tbody>'+
						   detalle+
						 '</tbody>'+
						 '</table>';
						 $('#container_prefactura').html(tabla); 	
		  
		   }
	  });
}
function Separacion_pendiente()
{
		
	$.ajax({     
		url      : "../models/ConsolidadorWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Separacion_pendiente",
			almacen                   : $("#Almacen").val(), 
			ot                        : $("#ot").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		  Poner_cargando();
	  },
		success  : function(data)
		  { Quitar_cargando();
			 pendientes_calles=(data[0].PENDIENTES_TERMINAR+data[0].PENDIENTES_ASIGNAR);  
		  
		   }
	  });
}
function Confirmar_canasta_prefacturacion()
{   
		$.ajax({     
			url      : "../models/ConsolidadorWeb2.php",
			global   : false,
			type     : "POST",
			data     : ({
				op                        : "Confirmar_canasta_prefacturacion",
				canasta                   : $("#Canasta_prefactura").val(), 
				almacen                   : $("#Almacen").val(), 
				ot                        : $("#ot").val() 
							  
			}),
			dataType : "json",
			async    : true, 
			beforeSend: function(){
			   
		  },
			success  : function(data)
			  {  
				//console.warn(data)
				//alert('Confirmar_canasta_prefacturacion')
			  
			   }
		  });
		  Validar_canastas_prefactura()
	
	 
	
}

function Datos_canasta()
{	
	$.ajax({     
		url      : "../models/ConsolidadorWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Datos_canasta",
			canasta                   : $("#Canasta_prefactura").val(), 
			almacen                   : $("#Almacen").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  
		  {  
			if(data.length>0){ 
				swal.fire({
					title: "Opps",
					text: "La canasta no pertenece a la OT EN PREFACTURA. Su ubicación real es " + data[0].CALLE_CONSOLIDADO + ".",
					icon: "warning",
					confirmButtonText: "Aceptar"
				});
						  }else
			{ 
				Swal.fire({
					title: "Opps",
					text: "La canasta " + $("#Canasta_prefactura").val() + " no está siendo tratada por ninguna OT.",
					icon: "warning",
					confirmButtonText: "Aceptar"
				  }).then(() => {
					// Limpia el campo y establece el foco después de cerrar la alerta
					$("#Canasta_prefactura").val(''); 
					$("#Canasta_prefactura").focus();
				  });
				  
							}
		   }
	  });
 }
function Mostrar_canasta_de_ot()
{
	$.ajax({     
		url      : "../models/ConsolidadorWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Mostrar_canasta_de_ot",
			canasta                   : $("#Canasta_prefactura").val(), 
			almacen                   : $("#Almacen").val(), 
			ot                        : $("#ot").val() 
						  
		}),
		dataType : "html",
		async    : false, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  {  
			//alert(data)
			if(data==0){Datos_canasta();}
			if(data==1){Confirmar_canasta_prefacturacion(); }
 		  
		   }
	  });
 }
function Informacion_canasta()
{
	$("#InformacionFacturaElectronica").html('');
$.ajax({     
		  url      : "../models/ConsolidadorWeb2.php",
		  global   : false,
		  type     : "POST",
		  encoding: "UTF-8",
		  data     : ({
              op          : "Informacion_canasta",
              almacen     : $("#Almacen").val()  ,
              canasta     : $("#canasta").val()  
          }),
		  dataType : "json",
		  async    : false,
		  beforeSend: function(){
			Poner_cargando();
		},
		  success  : function(data)
			{  Quitar_cargando();
console.log('espero')
            console.log(data)
			if (data.length > 0) {
           if(data!=1 && data!=2){ 
			var arcalles='' ;

               if(data[0].TIPO=='CORRECTO'){
				ion.sound.play("beep"); 
				 console.warn(data)
						var cont = 0;
						var estado_pendiente = '';
						var estado = '';
						var detalle = '';
						var calle = '';
                        var color; 
						var calles_ot='';
						var pendiente_term=0; 
						for(var i=0; i<=data.length-1; i++){
								if(arcalles==''){ 
								arcalles=data[i].C_CALLES.replaceAll(' ','');
							} 
						//	console.log('/'+data[i].C_CALLES+'/')
							if(data[i].C_CALLES==' '){calles_ot=data[i].C_USUARIO;}else{calles_ot=data[i].C_CALLES;}
							if(arcalles.indexOf(data[i].C_CALLES.replaceAll(' ',''))<=0){
 							estado_pendiente=data[i].C_TOTALES-data[i].C_BANDA;
                            if (estado_pendiente>0 && data[i].USUARIO==' ' ) 
                            {
								pendiente_term++;
                                color='btn-danger';
                                estado='A LA ESPERA DE USUARIO PARA INICIAR LA SEPARACION'
                            }
                            else  if (estado_pendiente>0 && data[i].USUARIO!=' '  ) 
                                {
									pendiente_term++;
                                    color='table-warning';
                                    estado='A LA ESPERA DE MAS CANASTAS, LA OT NO SE HA FINALIZADO EN LA CALLE '+calles_ot+' USUARIO '+data[i].USUARIO
                                }
								else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA!=data[i].C_BANDA) 
									{
										pendiente_term++;
										color='table-warning';
										estado='ESPERANDO CANASTAS DESDE LA BANDA PARA TERMINAR LA CONSOLIDACION DE LA CALLE '+calles_ot
									}
									else  if ( data[i].SEPARACION_ESTADO>0 && estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES>0 ) 
		
										{
											color='table-success';
											estado='NO SE ESPERAN MAS CANASTAS DESDE LA CALLE '+calles_ot
										}
										else  if ( data[i].SEPARACION_ESTADO==0 && estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES>0 ) 
			
											{
												pendiente_term++;
												color='table-warning';
												estado='NO SE HA FINALIZADO LA OT TOMADA POR EL USUARIO '+data[i].USUARIO+' DESDE LA CALLE '+calles_ot
											}
										else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES==0 ) 
			
											{
												pendiente_term++;
												color='table-danger';
												estado='EL USUARIO '+data[i].USUARIO+' NO HA AGREGADO CANASTAS PARA INICIAR PICKING EN LA CALLE '+calles_ot
											}
										else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO==' ' ) 
			
											{
												pendiente_term++;
												color='table-danger';
												estado='ESTA UBICACION NO HA INICIADO EL PROCESO DE PICKING, NINGUN USUARIO A INICIADO EN LA CALLE  '+calles_ot
											}
											//console.log(data[i].USUARIO+' - '+data[i].SEPARACION_ESTADO)
											detalle+='<tr class="'+color+'">'+
											'<td>'+data[i].NUMERO_OT+'</td>'+
											'<td>'+calles_ot+'</td>'+
											'<td>'+data[i].C_BANDA+'/'+data[i].C_TOTALES+'</td>'+
											'<td>'+data[i].C_CONSOLIDADA+'/'+data[i].C_BANDA+'</td>'+
											'<td>'+estado+'</td>'+
											'<td>'+data[i].USUARIO+'</td>'+
										 '</tr>';
										 calle=data[i].C_CALLES;
										 arcalles=data[i].C_CALLES.replaceAll(' ','');
										} 
										cont++;
						  notas = data[i].NOTAS;
						}
						if(pendiente_term==0){
							$("#BtnModalprefactura").show();
							Swal.fire({
								title: 'OT LISTA PARA FACTURAR',
								text: 'La OT está lista para ser facturada, ¿desean continuar?',
								icon: 'question',
								showCancelButton: true,  // Muestra el botón de cancelación
								confirmButtonText: 'Sí',
								cancelButtonText: 'No',
							  }).then((result) => {
								if (result.isConfirmed) {
								  // Si el usuario hace clic en "Sí"
								   Validar_canastas_prefactura(); // Llamada a la función para validar las canastas
								   $("#Modalprefactura").modal('show'); 
								   $("#Modalprefactura").on('shown.bs.modal', function () {
									// Limpiar el campo y poner el foco en el input correspondiente
									$("#Canasta_prefactura").val(''); // Limpiar el campo de canasta (si aplica)
									$("#Canasta_prefactura").focus(); // Establecer el foco en el campo
								});// Mostrar el modal
								} else {
								  // Si el usuario hace clic en "No"
								  // No ocurre nada
								}
							  });
							  
						}
						else{
							$("#BtnModalprefactura").hide();
						}
						//Habilito boton si todo esta ok
						
						var tabla = '<table width="100%" class="table">'+
						             '<thead>'+ 
			  						  '<th colspan="8" class="text-center">CONSOLIDACION</th>'+
									  '<tr>'+
									   '<th>OT</th>'+
									   '<th>CALLE</th>'+
									   '<th>CANASTAS</th>'+
									   '<th>CONSOLIDADAS</th>'+
									   '<th>ESTADO</th>'+
									   '<th>SEPARANDO</th>'+
									  '<tr>'+
									 '</thead>'+
						             '<tbody>'+
									   detalle+
				                     '</tbody>'+
									 '</table>';
						$('#InformacionCanasta').html(tabla); 
                }                   
                else if(data[0].TIPO=='ERROR'){
                $('#canasta').val('');
				$("#BtnModalprefactura").hide();
				swal.fire({
					title: "Opps",
					text: data[0].MENSAJE,
					icon: "warning",
					confirmButtonText: "Aceptar"
				});
								
                }        
           }//data1
		}//fin data-leng
		else
		{
			$("#BtnModalprefactura").hide();
		}
			}
		}).done(function() {
			Quitar_cargando();
		  });
		  
		//console.warn('foco')
		$("#canasta").focus();
		//console.warn('fin foco')
}
function Actualizar_calle_consolidacion_canasta()
{
 $.ajax({     
		  url      : "../models/ConsolidadorWeb2.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
              op                      : "Actualizar_calle_consolidacion_canasta",
              cod_canasta             : $("#canasta").val(),
              almacen                 : $("#Almacen").val()   
                            
          }),
		  dataType : "html",
		  async    : true,
		  success  : function(data)
			{ 
               // console.log(data)
			}
		});
}
 
  function Listar_ubicacion_consolidacion(ob){
	var opt='';
	var almacen = $("#Almacen").val();
		$.ajax({
		  url: "../models/ConsolidadorWeb2.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "Listar_ubicacion_consolidacion",
			  almacen      : $("#Almacen").val()
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){ 
			  if(data.length>0){ 
			  for(var i=0; i<=data.length-1; i++){
				 opt += '<option value="'+data[i].CALLE_CONSOLIDACION+'">'+data[i].CALLE_CONSOLIDACION+'</option>'; 
			  }
		  }
		  else
		  { 
			  opt=0;
		  }
			   
		  }
	  });
	$("#calle_consolidado").html(opt);
	  if(ob==1){
		  return opt;
	  }  
  }
  async function Listar_empacadores() {
    try {
        const oficina = $("#Oficina").val();
        const response = await $.ajax({
            url: "../models/ConsolidadorWeb2.php",
            type: "POST",
            data: {
                op: "Listar_empacadores",
                oficina: oficina,
            },
            dataType: "json"
        });

        let opt = '';
        if (response.length > 0) {
            for (let i = 0; i < response.length; i++) {
                opt += `<option value="${response[i].ID}">${response[i].LOGIN} - (${response[i].EMPACANDO})</option>`;
            }
        } else {
            opt = '<option value="0">No hay empacadores disponibles</option>';
        }

        $("#listempacador").html(opt);
        return opt;

    } catch (error) {
        console.error("Error al listar empacadores:", error);
        $("#listempacador").html('<option value="0">Error al cargar empacadores</option>');
        return null;
    }
}


  
  async function Recuperar_facturas() {
    try {
        const ot = $("#ot").val();
        const almacen = $("#Almacen").val();
        const lista_facturas = '';

        // Realizar la petición AJAX
        const response = await $.ajax({
            url: "../models/ConsolidadorWeb2.php",
            global: false,
            type: "POST",
            data: { 
                op: "recuperar_facturas",
                ot: ot,
                almacen: almacen,
            },
            dataType: "json",
            async: true, // Se permite que AJAX sea asíncrono
        });

        console.log(response);

        // Recorrer los datos y llamar a las funciones asincrónicas
 		const length = response.length;
		
		for (const [index, item] of response.entries()) {
			const nfactura = item.NUM_FACTURA;
			
			// Si no es el último elemento, agregar la coma
			if (index !== length - 1) {
				lista_facturas += nfactura + ',';
			} else {
				lista_facturas += nfactura; // Para el último, no agregamos la coma
			}
		}
		$("#nfactura").val(lista_facturas);
		
    } catch (error) {
        console.error("Error al recuperar y procesar facturas:", error);
    }
}

 


function Almacenes(){
  var bod = $("#Oficina").val();
  var opt = '';
  switch(bod){
	 case '1100':{opt = '<option value="D01">Alm. Monteria</option><option value="D02">Alm. Monteria LAF</option>';}break;
	 case '1200':{opt = '<option value="C01">Alm. Cartagena</option><option value="C02">Alm. Cartagena LAF</option>';}break;
	 case '2100':{opt = '<option value="M01">Alm. Medellin</option><option value="M02">Alm. Medellin LAF</option>';}break;
	 case '2200':{opt = '<option value="B01">Alm. Bogota</option><option value="B02">Alm. Bogota LAF</option>';}break;
  }
  $("#Almacen").html(opt);
}
function vnumeros(e) {// solo numeros sin espacios con keypress
    tecla = (document.all) ? e.keyCode : e.which; // 2
    if (tecla==8 || tecla==0 ) return true; // 3
    patron =/[0-9]/; // Solo acepta números
    te = String.fromCharCode(tecla); // 5
    return patron.test(te); // 6
} 
function Limpiar(){
	$('input').attr('autocomplete', 'off');
	$("#codigo").val('');
	$("#nfactura").val('');
	$("#CodBarras").val('');
	$("#listaAlt").html('');
	$("#tiempo").val('00:00:00');
	$("#CantProd").val(0);
	$("#CantSep").val(0);
	$("#finalizar").hide();
	$("#CantProd").attr('disabled',false);
	$("#CantSep").attr('disabled',false);
	$("#tiempo").attr('disabled',false);
	$("#codigo").attr('disabled',false);
	$("#usuario").attr('disabled',false);
	$("#Faltantes").val(0);	
} 
 	
function Seleccionar(ob){     
		   $(ob).addClass('ClassSeparar');
		   $("#CantSep").val(parseInt($("#CantSep").val())+1)	
		   $("#Faltantes").val(parseInt($("#Faltantes").val())-1);		 
	 
}

function Liberar_canastas(){

	$.ajax({     
		url      : "../models/ConsolidadorWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Liberar_canastas",
			canasta                   : $("#Canasta_liberar").val(), 
			almacen                   : $("#Almacen").val(), 
			ot                        : $("#ot").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  {  
			console.warn(data)
			 var detalle='';
			 var color;
			 var nautorizados=0;
			 for(var i=0; i<=data.length-1; i++){ 
				if(data[i].ESTADO==6){color='table-danger';} else {color='table-success';}
			  detalle+='<tr class="'+color+'">'+
						'<td>'+data[i].OT+'</td>'+
						'<td>'+data[i].CANASTA+'</td>'+									
 					 '</tr>'; 
 			}
			if(nautorizados==i){
				console.warn('TODAS LAS CANASTAS LEIDAS')

			}
			else{
 			}
			 var tabla = '<table width="100%" class="table">'+
			 '<thead>'+ 
						  '<tr>'+
						   '<th>OT</th>'+
						   '<th>CANASTA</th>'+ 							   
						  '<tr>'+
						 '</thead>'+
						 '<tbody>'+
						   detalle+
						 '</tbody>'+
						 '</table>';
						 $('#container_liberar').html('');  
						 $('#container_liberar').html(tabla); 	
						// console.warn(tabla)
 		  
		   }
	  });
	  $("#Canasta_liberar").focus();
      $("#Canasta_liberar").val('');
}
function Listar_canastas_que_puede_eliminar() {
    $.ajax({
        url: "../models/ConsolidadorWeb2.php",
        global: false,
        type: "POST",
        data: ({
            op: "Listar_canastas_que_puede_eliminar",
            canasta: $("#Canasta_liberar").val(),
            almacen: $("#Almacen").val(),
            ot: $("#ot").val()
        }),
        dataType: "json",
        async: true,
        beforeSend: function () {

        },
        success: function (data) {
            console.warn(data);
            var detalle = '';
            var color;

            if (data.length === 0) {
                // Si no hay resultados, mostrar el mensaje
                detalle = '<tr><td colspan="2" class="text-center">NO SE PUEDEN BORRAR MÁS CANASTAS</td></tr>';
            } else {
                // Construir las filas de la tabla con los datos
                for (var i = 0; i <= data.length - 1; i++) {
                    color = (data[i].ESTADO == 6) ? 'table-danger' : 'table-success';
                    detalle += '<tr class="' + color + '">' +
                        '<td>' + data[i].OT + '</td>' +
                        '<td>' + data[i].CANASTA + '</td>' +
                        '</tr>';
                }
            }

            // Construir la tabla
            var tabla = '<table width="100%" class="table" id="tabla_canastas_eliminar">' +
                '<thead>' +
                '<tr>' +
                '<th>OT</th>' +
                '<th>CANASTA</th>' +
                '<tr>' +
                '</thead>' +
                '<tbody>' +
                detalle +
                '</tbody>' +
                '</table>';

            // Actualizar el contenedor con la tabla
            $('#container_liberar').html('');
            $('#container_liberar').html(tabla);
        }
    });

    // Restablecer el foco y valor del input
    $("#Canasta_liberar").focus();
    $("#Canasta_liberar").val('');
}
 

async function processMessages(mensajes) {
//parece que no esta llamada
    const ul = $("<ul>");

    for (const element of mensajes) {
        // Muestra el mensaje y espera la interacción del usuario
        await showSwal(element);

        // Extrae el número de factura de la cadena de texto
        const nfactura = parseInt(element.TextoM.split(" ")[1], 10);
        if (nfactura > 0) {
            await Guardar_Numero_Factura($("#ot").val(), $("#Almacen").val(), nfactura);
            await Usuario_empaca(nfactura);
        } else {
			swal.fire({
				title: "ERROR",
				text: "NOTIFICA A SISTEMAS LINEA 1128 OT: "+$("#ot").val()+" ALMACEN:"+$("#Almacen").val(),
				icon: "error",
				confirmButtonText: "Aceptar",
			});
        }

        // Agrega un nuevo elemento de lista con el mensaje
        const li = $("<li>").css("text-align", "left").text(element.TextoM);
        ul.append(li);
    }

    // Muestra los mensajes procesados en una alerta
    swal.fire({
        title: "Resumen",
        html: ul, // Utiliza 'html' para permitir contenido HTML dentro del cuadro
        icon: "success", // Tipo de alerta: success
        confirmButtonText: "Aceptar", // Texto del botón de confirmación
    });
}

  async function showSwal(element) {
	console.log(element)
  let cod_resp = "warning";
  if (element.TipoM === "S") {
	cod_resp = "success";
  }
  if (element.TipoM === "I") {
	cod_resp = "error";
  }

  if (element.TipoM === "I" && element.NumeroM === "104") {
	await swal({
	  title: "Atencion",
	  text: element.TextoM,
	  icon: cod_resp,
	});
  }

  if (element.NumeroM === "002" && element.Id === "ZI05") {
	await swal({
	  title: "Perfecto",
	  text: element.TextoM,
	  icon: "success",
	});
  }
  if (element.NumeroM === "301" && element.Id === "ZI01") {
	await swal({
	  title: "INFORMAR AL JEFE LOGISTICO - OT FANTASMA",
	  text: element.TextoM,
	  icon: "success",
	});
  }

  if (element.NumeroM === "311" && element.Id === "VF") {
	await swal({
	  title: "Perfecto",
	  text: "Se genero la factura numero " + parseInt(element.TextoM.split(" ")[1], 10),
	  icon: "success",
	});
  }
}

async function Guardar_Numero_Factura(numero, almacen, factura) {
	console.log(factura+' ')
    try {
        const response = await $.ajax({
            url: "../models/ConsolidadorWeb2.php",
            type: "POST",
            data: {
                op: "Guardar_Numero_Factura",
                numero: numero,
                almacen: almacen,
                factura: factura
            },
            dataType: "json",
        }); 
		if(data[0].TIPO=='CORRECTO'){console.log("Factura guardada:", response); } else {console.log("Sin respuesta al guardar ot a estado 3:", response); }
    } catch (error) {
        console.error("Error al guardar factura:", error);
    }
}
async function llamarws() { 
    $("#btn_modal_facturar").prop("disabled", true);

    if (pendientes_calles > 0) {
        swal.fire({
            title: "ERROR",
            text: "Aun existen ubicaciones pendientes de usuario consolidador o ubicaciones sin culminar su separacion. SE CANCELA LA FACTURACION",
            icon: "error",
            confirmButtonText: "Aceptar",
        });
    } else if (pendientes > 0) {
        swal.fire({
            title: "Opps",
            text: "Aun existen " + pendientes + " Canastas en proceso de picking.",
            icon: "warning",
            confirmButtonText: "Aceptar",
        });
    } else if (pendientes === 0 && pendientes_calles === 0) {
        try {
            const resp = await $.ajax({
                url: "../models/WS-MULTIPICKING.php",
                type: "POST",
                data: {
                    op: "NUEVO",
                    almacen: $("#Almacen").val(),
                    numero: $("#ot").val(),
                },
                dataType: "json",
                beforeSend: function() {
                    Poner_cargando();
                },
            });

            console.log(resp);
            Quitar_cargando();

            // Procesar las facturas después de la respuesta
            await recuperar_facturas_guardar();

        } catch (error) {
            console.error("Error en WS-MULTIPICKING:", error);
        }
    } else {
        swal.fire({
            title: "Opps",
            text: "Aun existen Ubicaciones sin terminar.",
            icon: "error",
            confirmButtonText: "Aceptar",
        });
    }

    $("#btn_modal_facturar").prop("disabled", false);
}

async function recuperar_facturas_guardar() {
    try {
        const ot = $("#ot").val();
        const almacen = $("#Almacen").val();
        const ubconsolidacion = $("#calle_consolidado").val();
        const nfacturatodas = []; // Usar un array en lugar de cadena

        // Realizar la petición AJAX
        const response = await $.ajax({
            url: "../models/ConsolidadorWeb2.php",
            type: "POST",
            data: {
                op: "recuperar_facturas",
                ot: ot,
                almacen: almacen,
            },
            dataType: "json",
        });

        console.log("Facturas recuperadas:", response);

        // Procesar cada factura secuencialmente
        for (const item of response) {
            const nfactura = item.NUM_FACTURA;
            nfacturatodas.push(nfactura); // Añadir cada factura al array

            // Ejecutar funciones secuencialmente
            await Guardar_nfactura_sap(ot, almacen, ubconsolidacion, nfactura);
        }
 
        // Consultar facturas electrónicas
        if (nfacturatodas.length > 0) {
            await Consultar_factura_electronica(nfacturatodas);
        } else {
            console.warn("No hay facturas para consultar.");
        }
    } catch (error) {
        console.error("Error al recuperar y procesar facturas:", error);
    }
}	async function Guardar_nfactura_sap(ot, almacen, ubconsolidacion, nfactura) {//creada 29-11-2024
		try {
			const response = await $.ajax({
				url: "../models/ConsolidadorWeb2.php",
				global: false,
				type: "POST",
				data: {
					op: "Guardar_nfactura_sap",
					ot: ot,
					almacen: almacen,
					nfactura: nfactura,
					ubconsolidacion: ubconsolidacion
				},
				dataType: "json"
			});
	
			// Manejo del JSON devuelto por el servidor
 			console.log('1'+response.ESTADO_PICKING+'-' )
			if (response.TIPO === "CORRECTO") {
				console.log('')
				console.log("Factura guardada exitosamente.");
				console.log(`Número de Factura: ${response.NUMERO_FACTURA}, Estado: ${response.ESTADO}`);
				// Aquí puedes llamar a otra función basada en el éxito
				// por ejemplo: ejecutarOtraAccionCorrecta();
				if(response.ESTADO_PICKING==='3'){
					await Usuario_empaca(response.NUMERO_FACTURA);
				}
				
			} else if (response.TIPO === "CONSULTA") {
				console.log('2')
				console.log("Factura ya registrada.");
				console.log(`Número de Factura: ${response.NUMERO_FACTURA}, Estado: ${response.ESTADO}`);
				// Llamar a una función para manejar facturas existentes
				// por ejemplo: manejarFacturaExistente();
				if(response.ESTADO_PICKING==='3'){
					console.log('3')
					await Usuario_empaca(response.NUMERO_FACTURA);
				}
			} else if (response.TIPO === "ERROR") {
				console.log('4')
				console.error("Error al guardar la factura.");
				console.error("Detalle del error:", response);
				// Manejar el error con una función específica
				// por ejemplo: manejarError();
			} else {
				console.warn("Respuesta inesperada del servidor:", response);
			}
		} catch (error) {
			console.error("Error en la petición AJAX:", error);
			// Manejar errores generales de la solicitud AJAX
		}
	}
	async function Usuario_empaca(nfactura) {
		try {
			// Confirmar asignación de la factura
			const confirmResult = await Swal.fire({
				title: 'La factura no está siendo empacada.',
				text: "¿Deseas asignarla a un empacador?",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Aceptar',
				cancelButtonText: 'Cancelar',
			});
	
			if (confirmResult.isConfirmed) {
				// Listar empacadores
				const lempacador = await Listar_empacadores(1); // Opciones del select en HTML
	
				// Selección de empacador
				const empacadorResult = await Swal.fire({
					title: 'Seleccione el empacador.',
					html: `<select id="listempacador" class="form-control input-sm">${lempacador}</select>`,
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Continuar',
					cancelButtonText: 'Cancelar',
					willOpen: () => {
						// Inicializa Select2 después de que el DOM esté listo
						setTimeout(() => {
							$('#listempacador').select2({
								minimumResultsForSearch: 15,
								width: '100%',
								placeholder: "Seleccione",
								language: "es",
							});
						}, 100);
					},
					preConfirm: () => {
						// Valida selección
						const selectedEmpacadorId = $('#listempacador').val();
						if (!selectedEmpacadorId) {
							Swal.showValidationMessage('Debe seleccionar un empacador');
						}
						return selectedEmpacadorId;
					},
				});
	
				if (empacadorResult.isConfirmed) {
					// Asigna el empacador a la factura
					const selectedEmpacadorId = empacadorResult.value;
					Asignar_empacador(selectedEmpacadorId, nfactura);
					//con base a la canasta queria sacar la factura pero no ha sido posible
					$('#canasta').val('');
				} else {
					limpiarCampos(); // Cancela la selección
				}
			} else {
				limpiarCampos(); // Cancela la asignación
			}
		} catch (error) {
			console.error("Error en Usuario_empaca:", error);
		}
	}
	
	
	// Función auxiliar para limpiar campos
	function limpiarCampos() {
		$('#canasta').val('');
		$("#ot").val('');
		$("#calle_consolidado").val('');
		$("#calle_consolidado_pre_factura").val('');
		
		$("#InformacionFacturaElectronica").html(''); 
	}
	
function DetalleFactura(ob) {
	var num = $.trim($(ob).find('td').eq(7).html());
	var tipo = $.trim($(ob).find('td').eq(2).html());
	let op = '';
	if (tipo == 'NC') {
	  op = 's_nota_credito';
	} else {
	  op = 's_detalle_factura';
	}
	$.ajax({
	  url: "../models/FacturacionElectronica.php",
	  global: false,
	  type: "POST",
	  contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
	  beforeSend: function () {
		//LoadImg('Consultando información...');  
	  },
	  data: ({
		op: op,
		num: num,
		tipo: tipo
	  }),
	  dataType: "json",
	  async: false,
	  success: function (data) {
		if (data != '' && data != null) {
		  if (tipo == 'NC') {
			let fecha = data[0].FECHA_HORA;
			let numNc = data[0].NUMERO_DOCUMENTO;
			$("#fhFact").val(fecha);
			$("#NumFact").val(numNc);
			$("#tipoFact").val(tipo);
			$("#ModalContenidoDetalleFactura").html(`<div class="alert alert-info" role="alert"> 
														ACTUALIZACION DE NOTA CRÉDITO
												   </div>`);
  
		  } else {
			var fecha = '';
			var numero = '';
			var tabla = `<table align="center" width="100%" id="tdResult2" class="table table-sm table-striped">
						  <thead class="thead-light">
							  <tr>
								  <th>POSICION</th>
								  <th>CODIGO</th>
								  <th>DESCRIPCION</th>
								  <th>VUNITARIO</th>
								  <th>VDESCUENTO</th>
								  <th>VNETO</th>
								  <th>ELIMINAR</th>
							  </tr>
						  </thead>
						  <tbody>`;
  
			for (var i = 0; i <= data.length - 1; i++) {
			  tabla += '<tr>'
				+ '<td>' + data[i].POSICION_FACTURA + '</td>'
				+ '<td>' + data[i].CODIGO_MATERIAL + '</td>'
				+ '<td>' + data[i].DESCRIPCION + '</td>'
				+ '<td>' + formatNum(data[i].VALOR_UNITARIO, '$') + '</td>'
				+ '<td>' + formatNum(data[i].VALOR_DESCUENTO, '$') + '</td>'
				+ '<td>' + formatNum(data[i].VALOR_NETO, '$') + '</td>'
				+ '<td align="center">'
				+ '<button class="btn btn-danger btn-sm" type="button" onClick="EliminarPosicion(\'' + data[i].POSICION_FACTURA + '\',\''
				+ data[i].CODIGO_MATERIAL + '\',\''
				+ data[i].NUMERO_FACTURA + '\',this)">'
				+ '<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>'
				+ '</button>&nbsp;'
				+ '</td>'
				+ '</tr>';
			  fecha = data[i].FECHA;
			  numero = data[i].NUMERO_FACTURA;
			}
			tabla += '</table>';
			$("#fhFact").val(fecha);
			$("#NumFact").val(numero);
			$("#tipoFact").val(tipo);
			$("#ModalContenidoDetalleFactura").html(tabla);
		  }
		} else {
		  $("#ModalContenidoDetalleFactura").html(`<div class="alert alert-danger" role="alert"> 
														NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS
												   </div>`);
		}
		$("#ModalDetalleFactura").modal("show");
	  }
	}).fail(function (data) {
	  console.log(data);
	});
  
  }
function Consultar_factura_electronica(nfactura){
	$.ajax({
		url: "../models/ConsolidadorWeb2.php",
		global: false,
		type: "POST",
		contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
		beforeSend: function () {
		  Poner_cargando();
		},
		data: ({
		  op: 'Consultar_factura_electronica', 
		  nfactura: nfactura 
		}),
		dataType: "json",
		async: false,
		success: function (data) { //alert(data); return false
		  //console.log(data)
	
		  var xml = '';
		  var pdf = '';
		  var proc = '';
		  var color= '';
	
		  if (data != '' && data != null) {
	
			var tabla = '<table width="100%" class="table">'
			  + '<thead class="table-light">'
			  + '<th colspan="8" class="text-center">FACTURAS GENERADAS</th>'
			  + '<tr>'
			  + '<th hidden>SOCIEDAD</th>'
			  + '<th hidden>TIPO</th>'
			  + '<th hidden>CLASE</th>'
			  + '<th hidden>USUARIO</th>'
			  + '<th>FECHA</th>'
			  + '<th hidden>CODIGO</th>'
			  + '<th>PREFIJO</th>'
			  + '<th>NUMERO</th>'
			  + '<th>CLIENTE</th>'
			  + '<th>EMAIL</th>'
			  + '<th>PROCESAR</th>'
			  + '<th>OPCIONES</th>' 
			  + '<th>STATUS</th>'
			  + '<th hidden>STATUS</th>'
			  + '</tr>'
			  + '</thead>'
			  + '<tbody>';
			var cont = 0;
			var tipo = '';
			var option = '';
			// Filtrar datos antes de construir la tabla
let referenciasMostradas = new Set();
let dataFiltrada = data.filter((item) => {
    if (item.CODIGO == "200" && !referenciasMostradas.has(item.REFERENCIA)) {
        referenciasMostradas.add(item.REFERENCIA);
        return true;
    }
    return false;
});

// Si no hay CODIGO == 200, incluir otros registros
if (dataFiltrada.length === 0) {
    dataFiltrada = data.filter((item) => {
        if (!referenciasMostradas.has(item.REFERENCIA)) {
            referenciasMostradas.add(item.REFERENCIA);
            return true;
        }
        return false; 
    });
}

// Generar tabla con los datos filtrados
for (var i = 0; i <= dataFiltrada.length - 1; i++) {
    cont++;
    if ($.trim(dataFiltrada[i].COD_RESP) == '7200002') {
        xml = '<a href="../Modelo/XML_FIRMADOS/' + $.trim(dataFiltrada[i].ARCHIVO) + '" download="' + $.trim(dataFiltrada[i].ARCHIVO) + '" >'
            // '<img src="../Resources/Icons/xml_on.png" title="Descargar archivo XML">'+
            + '</a>';
			if (dataFiltrada[i].TIPO == 1) {
				var archivo = $.trim(dataFiltrada[i].ARCHIVO).split('.');
				var nombrePDF = archivo[0] + '.pdf';
				pdf = '<a href="../Resources/TCPDF/Reportes/Factura.php?num=' + dataFiltrada[i].REFERENCIA + '&tipo=I" target="_blank">'
					// '<img src="../Resources/Icons/pdf_on.png"/>'+
					+ 'Abrir PDF</a>'; // O cualquier texto o contenido que quieras mostrar
			}
			else if (dataFiltrada[i].TIPO == 2) {
            var archivo = $.trim(dataFiltrada[i].ARCHIVO).split('.');
            var nombrePDF = archivo[0] + '.pdf';
            pdf = '<a href="../Resources/TCPDF/Reportes/Devolucion.php?num=' + dataFiltrada[i].REFERENCIA + '&tipo=I">'
                // '<img src="../Resources/Icons/pdf_on.png"/>'+
                + '</a>';
        }
    } else {
        xml = ''; // '<img src="../Resources/Icons/xml_off.png" style="cursor:pointer;"/>';
        pdf = ''; // '<img src="../Resources/Icons/pdf_off.png" style="cursor:pointer;"/>';
    }

    var rol = $("#Rol").val();
    var disabled = '';
    if (
        rol != 26 &&
        rol != 1 &&
        rol != 23 &&
        rol != 22 &&
        rol != 45 &&
        rol != 41 &&
        rol != 6 &&
        rol != 118 &&
        rol != 113
    ) {
        //disabled = 'disabled';
        $("#btnEnviarTodo").attr('disabled', true);
    }

    if ($.trim(dataFiltrada[i].CODIGO) == '200') {
        proc = '<button class="btn btn-info btn-sm" type="button" onClick="Swal.fire(\'Excelente\',\'Documento exitoso\',\'success\')">Exitosa</button>';
    } else if ($.trim(dataFiltrada[i].CODIGO) == '201') {
        proc = '<button class="btn btn-warning btn-sm" type="button" onClick="Swal.fire(\'Excelente\',\'Documento Enviado\',\'success\')">Enviado</button>';
    } else {
        proc = '<button class="btn btn-success btn-sm" type="button" onClick="GenerarProceso(this)" ' + disabled + '>Enviar</button>';
    }

    if (tipo != dataFiltrada[i].PREFIJO) {
        option += '<option value="' + dataFiltrada[i].PREFIJO + '">' + dataFiltrada[i].PREFIJO + '</option>';
    }

    if ($.trim(dataFiltrada[i].CODIGO) == '200') {
        color = 'table-success';
    } else {
        color = 'table-danger';
    }

    tabla += '<tr class="' + color + '" onDblClick="DetalleFactura(this)">'
        + '<td hidden>' + dataFiltrada[i].SOCIEDAD + '</td>'
        + '<td hidden>' + dataFiltrada[i].TIPO + '</td>'
        + '<td hidden>' + dataFiltrada[i].CLASE + '</td>'
        + '<td hidden>' + dataFiltrada[i].USUARIO + '</td>'
        + '<td>' + dataFiltrada[i].FECHA + '</td>'
        + '<td hidden>' + dataFiltrada[i].NUMERO + '</td>'
        + '<td>' + dataFiltrada[i].PREFIJO + '</td>'
        + '<td>' + dataFiltrada[i].REFERENCIA + '</td>'
        + '<td>' + dataFiltrada[i].CLIENTE + '</td>'
        + '<td>' + dataFiltrada[i].EMAIL + '</td>'
        + '<td align="center">' + proc + '</td>'
		+'<td align="center">'
    	+ '<button type="button" class="btn btn-primary" onClick="Descargas(this,\'pdf\')">'
    	+ '<i class="bi bi-file-earmark-pdf"></i> Descargar PDF</button>'
    	+ '</td>'
        + '</td>'
        + '<td>' + $.trim(dataFiltrada[i].CODIGO) + ' - ' + $.trim(dataFiltrada[i].MENSAJE) + '</td>'
        + '<td hidden>' + $.trim(dataFiltrada[i].CODIGO) + '</td>'
        + '</tr>';
}

			tabla += '</table>';
			console.log(tipo);
			$("#InformacionFacturaElectronica").html(tabla); 
		  } else {
			$("#InformacionFacturaElectronica").html('<div class="alert alert-danger" role="alert">'
			  + '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
			  + '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'
			  + '</div>');
		  }
		}
	  }).always(function (data) {
		Quitar_cargando();
	  }).fail(function (data) {
		//$("#Result").html(data);
	  });
	}


	function VerificarDoc(doc, ref) {

		var sw = 0;
	  
		$.ajax({
		  url: '../models/FacturacionElectronica_Lion.php',
		  type: "POST",
		  encoding: "UTF-8",
		  data: ({
			op: "V_DOC",
			doc: doc,
			ref: ref
		  }),
		  dataType: "json",
		  async: true,
		  success: function (data) {
	  
			if (data.length) {
	  
			  sw = 1;
			}
		  }
		}).fail(function (data) {
		  console.log(data);
		});
		return sw;
	  } 
	  	function GenerarProceso(ob) {

		var boton = $(ob);
	  
		var obj = $(ob).parent().parent();
		var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
		var doc = $.trim(obj.find("td").eq(5).html());
		var prefix = $.trim(obj.find("td").eq(6).html());
		var ref = $.trim(obj.find("td").eq(7).html());
		var soc = parseInt($.trim(obj.find("td").eq(0).html()));
		var Email = $.trim(obj.find("td").eq(9).html());
		var clas = $.trim(obj.find("td").eq(2).html());
	  
	  
		if (boton.hasClass("btn-info")) {
		  Swal.fire('Excelente', 'Documento exitoso', 'success');
		} else {
		  //verificar si ya se envio el documento
		  if (VerificarDoc(doc, ref) == 0) {
	  
			//@Datos de integracion
	  
			var tokenEmpresa = $.trim($("#tokenEmpresa").val());
			var tokenPassword = $.trim($("#tokenPassword").val());
			var RangoNumeracion = ''; //SETT-1
	  
			switch (soc) {
			  case 1000:
				{
				  switch (prefix) {
					case 'FE':
					  {
						RangoNumeracion = 'FE-2500001946';
					  }
					  break;
					case 'FA':
					  {
						RangoNumeracion = 'FA-26063810';
					  }
					  break;
					case 'FI':
					  {
						RangoNumeracion = 'FI-27107268';
					  }
					  break;
					case 'FO':
					  {
						RangoNumeracion = 'FO-2300149871';
					  }
					  break;
					case 'FU':
					  {
						RangoNumeracion = 'FU-800524904';
					  }
					  break;
					case 'FS':
					  {
						RangoNumeracion = 'FS-290002341';
					  }
					  break;
					case 'FC':
					  {
						RangoNumeracion = 'FC-280398417';
					  }
					  break;
					case 'NCR':
					  {
						RangoNumeracion = 'NCR-600000000';
					  }
					  break;
					case 'NCC':
					  {
						RangoNumeracion = 'NCC-440000000';
					  }
					  break;
					case 'DE':
					  {
						RangoNumeracion = 'SP-1';
					  }
					  break;
				  }
				}
				break;
			  case 2000:
				{
				  switch (prefix) {
					case 'FA':
					  {
						RangoNumeracion = 'FA-500633302';
					  }
					  break;
					case 'LE':
					  {
						RangoNumeracion = 'LE-700003140';
					  }
					  break;
					case 'FI':
					  {
						RangoNumeracion = 'FI-1100562692';
					  }
					  break;
					case 'FO':
					  {
						RangoNumeracion = 'FO-1200030000';
					  }
					  break;
					case 'FU':
					  {
						RangoNumeracion = 'FU-600029671';
					  }
					  break;
					case 'CC':
					  {
						RangoNumeracion = 'CC-1800007865';
					  }
					  break;
					case 'CR':
					  {
						RangoNumeracion = 'CR-1900021007';
					  }
					  break;
					case 'BQ':
					  {
						RangoNumeracion = 'BQ-1400004679';
					  }
					  break;
					case 'BC':
					  {
						RangoNumeracion = 'BC-1300001129';
					  }
					  break;
					case 'NCR':
					  {
						RangoNumeracion = 'NCR-600000000';
					  }
					  break;
					case 'NCC':
					  {
						RangoNumeracion = 'NCC-440000000';
					  }
					  break;
					case 'DE':
					  {
						RangoNumeracion = 'SP-1';
					  }
					  break;
				  }
				}
				break;
			}
			var consecutivoDocumento = '';
			if (tipo == 1) { //Facturas
			  consecutivoDocumento = prefix + ref; //SETT1
			} else if (tipo == 2) { //Devoluciones
			  consecutivoDocumento = prefix + doc; //SETT1
			} else if (tipo == 6) { //Documento soporte
			  consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); //SETT1
			} else { //Notas
			  consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
			  console.log('Consecutivo : ' + consecutivoDocumento);
			  //return false;
			}
			var _link = '../../DEMO/procesarFacturasPruebas_lyonfe_v2.php';
			console.log('tokenEmpresa         :' + tokenEmpresa + '\n'
				+ 'RangoNumeracion      :' + RangoNumeracion + '\n'
				+ 'consecutivoDocumento :' + consecutivoDocumento + '\n'
				+ 'correo               :' + Email + '\n'
				+ 'Check                :' + 0 + '\n'
				+ 'factura              :' + ref);
			  $.ajax({
				url: _link,
				type: "POST",
				encoding: "UTF-8",
				onbeforeunload: function () {},
				error: function () {},
				beforeSend: function () {
				  boton.attr("disabled", true);
				  $.trim(obj.find("td").eq(12).html('Enviando información...'));
				},
				data: ({
				  tokenEmpresa: tokenEmpresa,
				  RangoNumeracion: RangoNumeracion,
				  consecutivoDocumento: consecutivoDocumento,
				  correo: Email,
				  Check: 0,
				  factura: ref
				}),
				dataType: "json",
				async: true,
				success: function (data) {
				  console.log(data);
		
				  // Parseo respuesta LyonFE
				  var codigo = '';
				  var mensaje = '';
				  var consecutivo = '';
				  var cufe = '';
				  var zipKey = '';
				  var urlXml = '';
				  var urlPdf = '';
				  var qrStr = '';
				  var testSetId = '';
				  var responseJson = '';

				  // Respuesta LyonFE v2
				  codigo = String(data.code || data.codigo || '');
				  mensaje = String(data.message || data.mensaje || '');
				  consecutivo = String(data.document_number || data.consecutivoDocumento || '');
				  cufe = String(data.cufe || '');
				  zipKey = String(data.zipKey || '');
				  urlXml = String(data.urlinvoicexml || '');
				  urlPdf = String(data.urlinvoicepdf || '');
				  qrStr = String(data.QRStr || '');
				  testSetId = String(data.testSetId || '');
				  responseJson = JSON.stringify(data);

				  tipo = $.trim(clas);
				  numero = doc;
		
				  if (codigo == 200) {
					$.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
					$("input,select,button").attr("disabled", false);
					boton.removeClass("btn-success");
					boton.addClass("btn-info");
					boton.text("Exitosa");
				  } else if (codigo == 201) {
					$.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
					$("input,select,button").attr("disabled", false);
					boton.removeClass("btn-success");
					boton.addClass("btn-warning");
					boton.text("Enviado");
				  } else {
					$.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
					$("input,select,button").attr("disabled", false);
				  }
				  GuardarResDian(tipo, numero, codigo, mensaje, consecutivo, cufe, zipKey, urlXml, urlPdf, qrStr, testSetId, responseJson);
				  boton.attr("disabled", false);
		
				}
			  }).always(function (data) {
				Quitar_cargando();
			  }).fail(function (data) {
				console.log(data);
				$("input,select,button").attr("disabled", false);
			  });
			} else {
			  Swal.fire('Oops', 'Documento enviado previamente', 'warning');
			}
		
		  }
		
		}
function Status(ob) {
	var obj = $(ob).parent().parent().parent().parent().parent();
	var doc = $.trim(obj.find("td").eq(5).html());  
	$.ajax({
	  url: "../models/FacturacionElectronica.php",
	  global: false,
	  type: "POST",
	  contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
	  beforeSend: function () {},
	  data: ({
		op: 'status_documentos',
		org: $("#Organizacion").val(),
		doc: doc
	  }),
	  dataType: "json",
	  async: true,
	  success: function (data) {
		if (data != '' && data != null) {
		  var tabla = '<table class="form" width="100%">'
			+ '<tbody>';
		  for (var i = 0; i <= data.length - 1; i++) {
			var span = '';
			if (data[i].CODIGO === '200') {
			  span = '<td colspan="2" class="alert-success">'
				+ '<span class="alert-success glyphicon glyphicon-ok-sign" aria-hidden="true"></span>Exitoso'
				+ '</td>';
			} else {
			  span = '<td colspan="2" class="alert-warning">'
				+ '<span class="alert-warning glyphicon glyphicon-remove-sign" aria-hidden="true"></span>Con errores'
				+ '</td>';
			}
			tabla += '<tr>' + span + '</tr>'
			  + '<tr>'
			  + '<td>NUMERO</td>'
			  + '<td>' + data[i].NUMERO + '</td>'
			  + '</tr>'
			  + '<tr>'
			  + '<td>CODIGO</td>'
			  + '<td>' + data[i].CODIGO + '</td>'
			  + '</tr>'
			  + '<tr>'
			  + '<td>MENSAJE</td>'
			  + '<td>' + data[i].MENSAJE + '</td>'
			  + '</tr>'
			  + '<tr>'
			  + '<td>FECHA</td>'
			  + '<td>' + data[i].FECHA + '</td>'
			  + '</tr>'
			  + '<tr>'
			  + '<td>TIPO</td>'
			  + '<td>' + data[i].TIPO + '</td>'
			  + '</tr>'
			  + '<tr>'
			  + '<td>CUFE</td>'
			  + '<td>' + data[i].CUFE + '</td>'
			  + '</tr>'
			  + '<tr><td colspan="2"><hr/></td></tr>';
		  }
		  tabla += '</tbody>'
			+ '</table>';
		  $("#ModalContenido").html(tabla);
		} else {
		  $("#ModalContenido").html('<div class="alert alert-danger" role="alert">'
			+ '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'
			+ '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS' + '</div>');
		}
	  }
	});
  
  
  }

  
function ActualizarStatus(ob) {

	var boton = $(ob);
  
	var obj = $(ob).parent().parent().parent().parent().parent();
	var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
	var doc = $.trim(obj.find("td").eq(5).html());
	var prefix = $.trim(obj.find("td").eq(6).html());
	var ref = $.trim(obj.find("td").eq(7).html());
	var soc = parseInt($.trim(obj.find("td").eq(0).html()));
	var Email = $.trim(obj.find("td").eq(9).html());
	var tokenEmpresa = $.trim($("#tokenEmpresa").val());
	var tokenPassword = $.trim($("#tokenPassword").val());
  
	if (tipo == 1) { //Facturas
	  consecutivoDocumento = prefix + ref; //SETT1
	} else if (tipo == 2) { //Devoluciones
	  consecutivoDocumento = prefix + doc; //SETT1
	} else if (tipo == 6) { //Documento soporte
	  consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10)); //SETT1
	} else { //Notas		
	  consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
	}
  
	$.ajax({
	  url: '../../DEMO/ActualizarStatus.php',
	  type: "POST",
	  encoding: "UTF-8",
	  data: ({
		tokenEmpresa: tokenEmpresa,
		tokenPassword: tokenPassword,
		consecutivoDocumento: consecutivoDocumento,
		tipo: tipo,
		numero: doc,
		sociedad: soc
	  }),
	  dataType: "json",
	  async: false,
	  success: function (data) {
		console.log(data);
		codigo = data.codigo;
		mensaje = String(data.mensajeDocumento);
		consecutivo = String(data.consecutivo);
		cufe = String(data.cufe);
		GuardarResDian(prefix, doc, codigo, mensaje, consecutivo, cufe)
		if (codigo == 200) {
  
		  $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
		  $("input,select,button").attr("disabled", false);
		  boton.removeClass("btn-success");
		  obj.find("td").eq(10).find('button').addClass("btn-info");
		  obj.find("td").eq(10).find('button').text("Exitosa");
		} else if (codigo == 201) {
  
		  $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
		  $("input,select,button").attr("disabled", false);
		  obj.find("td").eq(10).find('button').removeClass("btn-success");
		  obj.find("td").eq(10).find('button').addClass("btn-warning");
		  obj.find("td").eq(10).find('button').text("Enviado");
  
		} else {
  
		  $.trim(obj.find("td").eq(12).html(codigo + ' - ' + mensaje));
		  $("input,select,button").attr("disabled", false);
		}
  
	  }
	}).always(function (data) {
	  console.log(data);
	})
  }

  
function GuardarResDian(tipo, numero, codigo, mensaje, consecutivo, cufe, zipKey, urlXml, urlPdf, qrStr, testSetId, responseJson) {

	$.ajax({
	  url: '../models/FacturacionElectronica_Lion.php',
	  type: "POST",
	  encoding: "UTF-8",
	  data: ({
		op: "I",
		tipo: tipo,
		numero: numero,
		codigo: codigo,
		mensaje: mensaje,
		consecutivo: consecutivo,
		cufe: cufe,
		zipKey: (zipKey || ''),
		urlXml: (urlXml || ''),
		urlPdf: (urlPdf || ''),
		qrStr: (qrStr || ''),
		testSetId: (testSetId || ''),
		responseJson: (responseJson || '')
	  }),
	  dataType: "html",
	  async: true,
	  success: function (data) {
  
		if (data > 0) {
  
		}
	  }
	});
  
  }
  function Descargas(ob, tipoDesc) {
    var obj = $(ob).closest('tr'); // Encuentra la fila <tr> más cercana al botón.
  
    // Obtiene los datos de las celdas correspondientes.
    var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
    var doc = $.trim(obj.find("td").eq(5).html());
    var prefix = $.trim(obj.find("td").eq(6).html());
    var ref = $.trim(obj.find("td").eq(7).html());
    var soc = parseInt($.trim(obj.find("td").eq(0).html()));
    var Email = $.trim(obj.find("td").eq(9).html());
    var tokenEmpresa = $.trim($("#tokenEmpresa").val());
    var tokenPassword = $.trim($("#tokenPassword").val());
  
    // Construcción del consecutivo de documento basado en el tipo.
    if (tipo == 1) { // Facturas
        consecutivoDocumento = prefix + ref;
    } else if (tipo == 2) { // Devoluciones
        consecutivoDocumento = prefix + doc;
    } else if (tipo == 6) { // Documento soporte
        consecutivoDocumento = 'SP' + parseInt(doc.substring(3, 10));
    } else { // Notas
        consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
        console.log('Consecutivo : ' + consecutivoDocumento);
    }
  
    // Realiza la petición AJAX.
    $.ajax({
        url: '../../DEMO/Descargas_Lion.php',
        type: "POST",
        encoding: "UTF-8",
        data: {
            tokenEmpresa: tokenEmpresa,
            tokenPassword: tokenPassword,
            consecutivoDocumento: consecutivoDocumento,
            tipo: tipo,
            numero: doc,
            sociedad: soc,
            tipoDesc: tipoDesc
        },
        dataType: "json",
        async: false,
        success: function (data) {
            console.log(data);
            if (data[0].error == false) {
                var url = window.location.origin + "/DEMO/documentos/" + data[0].doc;
                // Abre el documento en una nueva pestaña o ventana
                window.open(url, '_blank');
            } else {
                Swal.fire('Error', 'Documento no encontrado', 'error');
            }
        }
    });
}


  
function SendEmail(ob) {
	var obj = $(ob).parent().parent().parent().parent().parent();
	var tipo = parseInt($.trim(obj.find("td").eq(1).html()));
	var doc = $.trim(obj.find("td").eq(5).html());
	var prefix = $.trim(obj.find("td").eq(6).html());
	var ref = $.trim(obj.find("td").eq(7).html());
	var soc = parseInt($.trim(obj.find("td").eq(0).html()));
	var Email = $.trim(obj.find("td").eq(9).html());
	var tokenEmpresa = $.trim($("#tokenEmpresa").val());
	var tokenPassword = $.trim($("#tokenPassword").val());
  
	if (tipo == 1) { //Facturas
	  consecutivoDocumento = prefix + ref; //SETT1
	} else if (tipo == 2) { //Devoluciones
	  consecutivoDocumento = prefix + doc; //SETT1
	} else { //Notas
	  consecutivoDocumento = prefix + '44' + doc.substring(3, 10);
	  console.log('Consecutivo : ' + consecutivoDocumento);
	}
  
	Swal.fire({
	  title: 'Enviar email a cliente',
	  input: 'text',
	  inputAttributes: {
		autocapitalize: 'off'
	  },
	  showCancelButton: true,
	  confirmButtonText: 'Enviar',
	  showLoaderOnConfirm: true,
	  preConfirm: (mail) => {
		if (mail != '') {
		  $.ajax({
			url: '../../DEMO/EnviarMail_Lyon.php',
			type: "POST",
			encoding: "UTF-8",
			data: ({
			  tokenEmpresa: tokenEmpresa,
			  tokenPassword: tokenPassword,
			  consecutivoDocumento: consecutivoDocumento,
			  tipo: tipo,
			  numero: doc,
			  sociedad: soc,
			  mail: mail
			}),
			dataType: "json",
			async: false,
			success: function (data) {
			  console.log(data);
			  if (data.codigo == 200) {
				Swal.fire('Excelente', data.resultado + ' - ' + data.mensaje, 'success');
			  } else {
				Swal.fire('Error', data.resultado + ' - ' + data.mensaje, 'error');
			  }
  
			}
		  }).always(function (data) {
			console.log(data);
		  })
		} else {
		  Swal.fire('Error', 'Campo de correo vacio', 'error');
		}
	  },
	}).then((result) => {
  
	})
  
  }
  