$(function(){
    Almacenes(); 
	Limpiar();
	$("#canasta").on("keyup",function(ob){
	   tecla = (document.all) ? ob.keyCode : ob.which;
	   if(tecla==13){ 
		   Informacion_canastas();	 
		}
   }); 


   
 	$("#factura").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			Postfactura(); 
		 }
	}); 
    
});

// Validar almacen al iniciar y asignar oficina
function Postfactura()
{
    var almacen = $("#Almacen").val();
    var $oficina;
    
    if(almacen === "D01") {
        $oficina = 1100;
    } else if(almacen === "C01") {
        $oficina = 1200;
    }

$.ajax({     
		  url      : "../models/NuevoEmpaqueWeb.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			  op                        : "Postfactura",
			  almacen                   : $("#Almacen").val(),
			  factura	                : $("#factura").val(),
			  op2						: 1,
			  oficina                   : $oficina
							
		  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ 
				// Verificar estado de auditoría
				if (data.length > 0 && data[0].estado_auditoria && data[0].estado_auditoria !== 'T' && data[0].estado_auditoria !== 'N') {
					swal.fire({
						title: '¡ATENCIÓN! AUDITORÍA OBLIGATORIA',
						text: `Esta factura REQUIERE auditoría por el usuario ${data[0].USUARIO_AUDITA}. No se puede continuar con el proceso hasta que se realice la auditoría.`,
						icon: 'error',
						confirmButtonText: 'Entendido',
						allowOutsideClick: false,
						allowEscapeKey: false
					}).then(() => {
						// Limpiar el campo de factura para obligar a reiniciar el proceso
						$("#factura").val('');
						$("#factura").focus();
					});
					return;
				}
				// Continuar con el proceso normal si estado_auditoria es T o N
				swal.fire({
					title: '<b>Deseas entregar a despachos esta factura?</b>',
					type: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Aceptar',
					cancelButtonText : "Cancelar"
				  }).then((result) => {
					
					$.ajax({     
						url      : "../models/NuevoEmpaqueWeb.php",
						global   : false,
						type     : "POST",
						data     : ({
							op                      : "Postfactura",
							almacen                 : $("#Almacen").val(),
							factura	                : $("#factura").val(),
							op2						: 2,
							oficina                 : $oficina
										  
						}),
						dataType : "json",
						async    : false,
						success  : function(data)
						  { 
							swal.fire("OK","Factura # "+$("#factura").val()+" en proceso de post EMPAQUE.", "warning"); 
							$("#factura").val('');
							$("#factura").focus()
						  }
					  })

				  })
			}
		})
}
async function mostrarSwal(data) {
	console.log(data)
    const resultado = await Swal.fire({
        title: `Esta Factura está lista para ser empacada por el usuario <b>${data[0].USR_EMPACADOR}</b>`,
        html: `¿Deseas cambiar el usuario que empacará el pedido?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cambiar usuario',
        cancelButtonText: 'No, continuar con el actual'
    });

    if (resultado.isConfirmed) {
        // Abrir el segundo modal con el select
		console.log('id:'+data[0].ID_USUARIO)
        await abrirSwalConSelect(data);
    } else {
		console.log('id:'+data[0].ID_USUARIO)
        // Continuar con el empacador actual
        //Empaque_previo(data[0].EMPAQUE_PREVIO,data[0].OT,data[0].ALMACEN,data[0].FACTURA,data[0].ESTADO,data[0].CANASTA,data[0].ID_USUARIO);
    }
}

async function abrirSwalConSelect(data) {
    console.log(data);
    // Obtener opciones desde la función Listar_empacadores()
    const opciones = Listar_empacadores();
    if (opciones === '0') {
        await Swal.fire({
            title: 'Error',
            text: 'No hay empacadores disponibles.',
            icon: 'error'
        });
        return; // Salir si no hay opciones disponibles
    }

    // Mostrar modal con select dinámico
    const empacadorResult = await Swal.fire({
        title: 'Seleccione el empacador.',
        html: `<select id="listempacador" class="form-control input-sm">${opciones}</select>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Continuar',
        cancelButtonText: 'Cancelar',
        willOpen: () => {
            // Inicializar Select2 al abrir el modal
            setTimeout(() => {
                $('#listempacador').select2({
                    minimumResultsForSearch: 15,
                    width: '100%',
                    placeholder: "Seleccione",
                    language: "es"
                });
            }, 100);
        },
        preConfirm: () => {
            const selectedEmpacadorId = $('#listempacador').val();
            if (!selectedEmpacadorId) {
                Swal.showValidationMessage('Debe seleccionar un empacador');
            }
            return selectedEmpacadorId;
        }
    });

    // Verificar si se seleccionó un empacador o se canceló el modal
    if (empacadorResult.dismiss) {
        console.log('Operación cancelada por el usuario.');
        return; // Salir sin continuar la operación
    }

    if (empacadorResult.value) {
        console.log('Empacador seleccionado:', empacadorResult.value);
        console.log('Factura:', data[0].FACTURA);
        // Asignar el empacador seleccionado
        Empaque_previo(
            data[0].EMPAQUE_PREVIO,
            data[0].OT,
            data[0].ALMACEN,
            data[0].FACTURA,
            data[0].ESTADO,
            data[0].CANASTA,
            empacadorResult.value
        );
    } else {
        console.log('No se seleccionó empacador.');
        console.log(data[0].ID_USUARIO);
		
    }
}

 function Estado_empaque(ot,almacen,factura)
{
 
	$.ajax({     
		url      : "../models/NuevoEmpaqueWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Estado_empaque", 
			ot						  : ot,
			almacen  				  : almacen,
			factura					  : factura 
						  
		}),
		dataType : "json",
		async    : false,
		success  : function(data)
		  { 
 			  console.log(data[0].MENSAJE+'info estado');
			   var cont = 0;
						var estado_pendiente = '';
						var estado = '';
						var detalle = '';
                        var color; 
						for(var i=0; i<=data.length-1; i++){ 
 							estado_pendiente=data[i].C_TOTALES-data[i].C_BANDA;
                            if (data[i].ESTADO==5) 
                            {
                                color='table-danger';
                                estado='A LA ESPERA DE LIBERACION'
                            }
                            else  if (data[i].ESTADO==6) 
 							{
                                color='table-success';
                                estado='CANASTA LIBERADA';
                            }
						    detalle+='<tr class="'+color+'">'+
											'<td>'+data[i].NUMERO_FACTURA+'</td>'+
											'<td>'+data[i].NUMERO_OT+'</td>'+
											'<td>'+data[i].CANASTA+'</td>'+
											'<td>'+data[i].LOGIN+'</td>'+
											'<td>'+estado+'</td>'+ 
										 '</tr>';
 						 }  
						var tabla = '<table width="100%" class="table">'+
						             '<thead>'+ 
									  '<tr>'+
									   '<th>FACTURA</th>'+
									   '<th>OT</th>'+
									   '<th>CANASTAS</th>'+
									   '<th>USUARIO</th>'+
									   '<th>ESTADO</th>'+ 
									  '<tr>'+
									 '</thead>'+
						             '<tbody>'+
									   detalle+
				                     '</tbody>'+
									 '</table>';
						$('#InformacionCanasta').html(tabla); 
 
		    
		  }
	  }); 
}
function Informacion_canastas()
{ 
$.ajax({     
		  url      : "../models/NuevoEmpaqueWeb2.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			  op                        : "Informacion_canastas",
			  almacen                   : $("#Almacen").val(),
			  cod_canasta               : $("#canasta").val() 				
		  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{
		    $("#empacador_factura").val(data[0].USR_EMPACADOR) ; 
			console.log('Contenido de respuesta:'+data)
			if(data[0].OT == null){
				swal.fire("Opps","ESTA CANASTA AUN NO HA SIDO FACTURADA.", "warning"); 

			} 
			else
			{ 
				var almacen = $("#Almacen").val();
				var $oficina;
				
				if(almacen === "D01") {
					$oficina = 1100;
				} else if(almacen === "C01") {
					$oficina = 1200;
				}
				
				// VERIFICACIÓN DE AUDITORÍA AL INICIO
				var USUARIO_AUDITA;
				var ESTADO_AUDITORIA;
				var continuar = true; // Variable para controlar si continuar el proceso
				
				$.ajax({
					url      : "../models/NuevoEmpaqueWeb2.php",
					global   : false,
					type     : "POST",
					data     : ({
						op                   : "Auditoria",
						factura              : data[0].FACTURA,
						oficina              : $oficina
					}),
					dataType : "json",
					async    : false,
					success  : function(dataAuditoria) {
						if (dataAuditoria && dataAuditoria.length > 0) {
							USUARIO_AUDITA = dataAuditoria[0].USUARIO_AUDITA;
							ESTADO_AUDITORIA = dataAuditoria[0].estado_auditoria;
							console.log('Estado auditoría:', ESTADO_AUDITORIA);
							console.log('Usuario audita:', USUARIO_AUDITA);
							
							// Verificar si el estado de auditoría no es T o N
							if (ESTADO_AUDITORIA !== 'T' && ESTADO_AUDITORIA !== 'N') {
								swal.fire({
									title: '¡ATENCIÓN! AUDITORÍA OBLIGATORIA',
									text: `Esta OT requiere auditoría obligatoria por el usuario ${USUARIO_AUDITA}. No se puede continuar con el proceso hasta que se realice la auditoría.`,
									icon: 'error',
									confirmButtonText: 'Entendido',
									allowOutsideClick: false,
									allowEscapeKey: false
								}).then(() => {
									// Limpiar los campos para evitar continuar el proceso
									$("#canasta").val('');
									$("#canasta").focus();
								});
								continuar = false; // No continuar con el proceso
							}
						}
					},
					error: function(xhr, status, error) {
						console.error('Error al verificar estado de auditoría:', error);
					}
				});
				
				// Solo continuar si no hay problemas de auditoría
				if (continuar) {
					console.log('-'+data[0].EMPAQUE_PREVIO+'-');
					console.log('-'+data[0].ESTADO);
					$("#ot").val(data[0].OT);  
					$("#nfactura").val(data[0].FACTURA); 
				
				if(data[0].ESTADO == 4 && data[0].EMPAQUE_PREVIO==0){ 
					  swal.fire({
						title: `Esta Factura está lista para ser empacada por el usuario <b>${data[0].USR_EMPACADOR}</b>`,
						text: "¿Deseas cambiar el usuario que empacará el pedido?",
						icon: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Sí, cambiar usuario',
						cancelButtonText: 'No, continuar con el actual',
					}).then((result) => {
						if (result.isConfirmed) {
							// Abrir un segundo Swal con el select dinámico
							abrirSwalConSelect(data);
						} else {
							// Continuar con el empacador actual
							Empaque_previo(data[0].EMPAQUE_PREVIO,data[0].OT,data[0].ALMACEN,data[0].FACTURA,data[0].ESTADO,data[0].CANASTA,data[0].ID_USR_EMPACADOR);
						}
					});
				 
				}
				if (data[0].ESTADO == 5 && data[0].PENDIENTE > 1) {
					Empaque_previo(
						data[0].EMPAQUE_PREVIO,
						data[0].OT,
						data[0].ALMACEN,
						data[0].FACTURA,
						data[0].ESTADO,
						data[0].CANASTA,
						data[0].ID_USR_EMPACADOR
					  );
				  }
				  
				if(data[0].ESTADO == 5 && data[0].PENDIENTE==1){
					swal.fire({
						title: 'La Factura '+data[0].FACTURA+' esta siendo empacada por el usuario <b>'+data[0].USR_EMPACADOR+'</b><h4 style="text-align:justify">Esta es la ultima canasta pendiente,Deseas culminar el proceso de esta canasta y liberarla?</h4>', 
						type: 'warning',
						html: '<input type="number" id="cajas" class="swal2-input" placeholder="# Cajas empacadas">'+
								'<input type="number" id="paquetes" class="swal2-input" placeholder="# Paquetes">',
 						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Aceptar',
						cancelButtonText : "Cancelar" 
					  }).then((result) => {
						if (!$("#cajas").val() || !$("#paquetes").val()) {
							swal.fire("Opps","Por favor diligenciar numero de cajas y paquetes empacados.", "warning"); 	
						  }
						  else
						  {
							Empaque_previo(data[0].EMPAQUE_PREVIO,data[0].OT,data[0].ALMACEN,data[0].FACTURA,data[0].ESTADO,data[0].CANASTA,data[0].ID_USR_EMPACADOR);
							Guardar_cajas_empaca(data[0].OT,data[0].ALMACEN,data[0].FACTURA,$("#cajas").val(),$("#paquetes").val());
						  }
 					 
						 
					  })				 
				}
				if(data[0].ESTADO == 6){
					swal.fire("Opps","ESTA CANASTA HA SIDO EMPACADA, MIENTRAS PERTENECIA A LA FACTURA <b>"+data[0].FACTURA+'</b> y fue liberada.', "warning"); 	
					Estado_empaque(data[0].OT,data[0].ALMACEN,data[0].FACTURA);
 				}
			} // Cierre del if (continuar)
			} // Cierre del else
			} // Cierre del success
		});
}
function Empaque_previo(empaque_previo,ot,almacen,factura,estado,canasta,id_empaca)
{
if(empaque_previo==0){
	$.ajax({     
		url      : "../models/NuevoEmpaqueWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Inicio_empaque_previo_2",  
			cod_canasta               : canasta,
			ot						  : ot,
			factura					  : factura,
			almacen  				  : almacen,
			estado					  : 5,
			id_empaca				  : id_empaca
						  
		}),
		dataType : "json",
		async    : false,
		success  : function(data)
		  { 
 			  console.log(data[0].MENSAJE+'nulo');
		    
		  }
	  });
}
else{
	$.ajax({     
		url      : "../models/NuevoEmpaqueWeb2.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Inicio_empaque", 
			cod_canasta               : canasta,
			ot						  : ot,
			almacen  				  : almacen,
			estado					  : 6
						  
		}),
		dataType : "json",
		async    : false,
		success  : function(data)
		  { 
 			  console.log(data[0].MENSAJE+'nulo');
		  }
	  });
} 
Estado_empaque(ot,almacen,factura);
 }

function Guardar_cajas_empaca(ot,almacen,factura,cajas,paquetes)
{
 
	$.ajax({     
		url      : "../models/NuevoEmpaqueWeb.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Guardar_cajas_empaca", 
			ot						  : ot,
			almacen  				  : almacen,
			factura					  : factura,
			cajas					  : cajas,
			paquetes				  : paquetes
						  
		}),
		dataType : "json",
		async    : false,
		success  : function(data)
		  { 
 			  console.log(data[0].MENSAJE+'nulo');
			   swal.fire("Perfecto",data[0].MENSAJE, "success"); 	

		    
		  }
	  }); 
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
	$(".form-control").attr("disabled",true);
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
	$(".form-control").attr("disabled",false);
}
function AbrirModalAddCanasta(){
   $("#ModalAddCanasta").modal('show');
   setTimeout(function() { $('#Nueva_canasta').focus() }, 300);      
   //$("#Nueva_canasta").focus();
  } 
function Usuario_empaca(nfactura)
{console.log('usuario_empaca')
	{
		swal.fire({
		   title: 'Esta factura no esta siendo empacada.',
		   text: "Deseas asignarla a un empacador?",
		   type: 'warning',
		   showCancelButton: true,
		   confirmButtonColor: '#3085d6',
		   cancelButtonColor: '#d33',
		   confirmButtonText: 'Aceptar',
		   cancelButtonText : "Cancelar"
		 }).then((result) => {
		   if (result.value) {
							  var html='<select id="listempacador" class="form-control input-sm">'+Listar_empacadores(1)+'</select>';
							  swal.fire({
						   title: 'Seleccione el empacador.',
						   html: html,
						   type: 'warning',
						   showCancelButton: true,
						   confirmButtonColor: '#3085d6',
						   cancelButtonColor: '#d33',
						   confirmButtonText: 'Continuar', 
						   cancelButtonText : "Cancelar",
						   focusConfirm: false,
						   onOpen: function () {
							 $('.select2').select2({
							   minimumResultsForSearch: 15,
							   width: '100%',
							   placeholder: "Seleccione",
							   language: "es"
							 });
						   }, 
						 }).then((result) => {
						   if (result.value) {
							  Asignar_empacador($("#listempacador").val(),nfactura);
 							  setTimeout(function() { $('#canasta').focus() }, 300);                         
							  $('#canasta').val('');
						   }
							 else
							 {
							  $('#canasta').val('');
							  $("#ot").val('');  
							  $("#calle_consolidado").val(''); 
							  setTimeout(function() { $('#canasta').focus() }, 300);                                                           }
						 }) 
		   }
							 else
							 {
							  $('#canasta').val('');
							  $("#ot").val('');  
							  $("#calle_consolidado").val(''); 
							  setTimeout(function() { $('#canasta').focus() }, 300);                                                          }
		 }) 
		 
		 
		 
		 
	 } 	
}
 
function Informacion_canasta()
{
$.ajax({     
		  url      : "../models/ConsolidadorWeb.php",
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
			 
		  },
		  success  : function(data)
			{  UnloadImg();

            console.log(data)
           if(data!=1 && data!=2){ 
			var arcalles='' ;

               if(data[0].TIPO=='CORRECTO'){
						var cont = 0;
						var estado_pendiente = '';
						var estado = '';
						var detalle = '';
						var calle = '';
                        var color; 
						for(var i=0; i<=data.length-1; i++){
								if(arcalles==''){
								console.log('arcalles vacio')
								arcalles=data[i].CALLES.replaceAll(' ','');
							} 
							
							if(arcalles.indexOf(data[i].CALLES.replaceAll(' ',''))<=0){
 							estado_pendiente=data[i].C_TOTALES-data[i].C_BANDA;
                            if (estado_pendiente>0 && data[i].USUARIO==' ' ) 
                            {
                                color='btn-danger';
                                estado='A LA ESPERA DE USUARIO PARA INICIAR LA SEPARACION'
                            }
                            else  if (estado_pendiente>0 && data[i].USUARIO!=' '  ) 

                                {
                                    color='btn-warning';
                                    estado='A LA ESPERA DE MAS CANASTAS, LA OT NO SE HA FINALIZADO EN LA CALLE '+data[i].CALLES+' USUARIO '+data[i].USUARIO
                                }
								else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA!=data[i].C_BANDA) 
	
									{
										color='btn-warning';
										estado='ESPERANDO CANASTAS DESDE LA BANDA PARA TERMINAR LA CONSOLIDACION DE LA CALLE '+data[i].CALLES
									}
									else  if ( data[i].SEPARACION_ESTADO>0 && estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES>0 ) 
		
										{
											color='btn-success';
											estado='NO SE ESPERAN MAS CANASTAS DESDE LA CALLE '+data[i].CALLES
										}
										else  if ( data[i].SEPARACION_ESTADO==0 && estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES>0 ) 
			
											{
												color='btn-warning';
												estado='NO SE HA FINALIZADO LA OT TOMADA POR EL USUARIO '+data[i].USUARIO+' DESDE LA CALLE '+data[i].CALLES
											}
										else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES==0 ) 
			
											{
												color='btn-danger';
												estado='EL USUARIO '+data[i].USUARIO+' NO HA AGREGADO CANASTAS PARA INICIAR PICKING EN LA CALLE '+data[i].CALLES
											}
										else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO==' ' ) 
			
											{
												color='btn-danger';
												estado='ESTA UBICACION NO HA INICIADO EL PROCESO DE PICKING, NINGUN USUARIO A INICIADO EN LA CALLE  '+data[i].CALLES
											}
											console.log(data[i].USUARIO+' - '+data[i].SEPARACION_ESTADO)
											detalle+='<tr class="'+color+'">'+
											'<td>'+data[i].NUMERO_OT+'</td>'+
											'<td>'+data[i].CALLES+'</td>'+
											'<td>'+data[i].C_BANDA+'/'+data[i].C_TOTALES+'</td>'+
											'<td>'+data[i].C_CONSOLIDADA+'/'+data[i].C_BANDA+'</td>'+
											'<td>'+estado+'</td>'+
											'<td>'+data[i].USUARIO+'</td>'+
										 '</tr>';
										 calle=data[i].CALLES;
										 arcalles=data[i].CALLES.replaceAll(' ','');
										}  
								 
						  
						  cont++;
						  notas = data[i].NOTAS;
						}
						var tabla = '<table width="100%" class="table">'+
						             '<thead>'+ 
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
                swal.fire("Opps",data[0].MENSAJE, "warning");  
                }        
           }//data1
			}
		}).done(function() {
			UnloadImg();
		  });
}
function Actualizar_calle_consolidacion_canasta()
{
 $.ajax({     
		  url      : "../models/ConsolidadorWeb.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
              op                      : "Actualizar_calle_consolidacion_canasta",
              cod_canasta             : $("#canasta").val(),
              almacen                 : $("#Almacen").val()   
                            
          }),
		  dataType : "html",
		  async    : false,
		  success  : function(data)
			{ 
                console.log(data)
			}
		});
}
function Guardar_Numero_Factura(numero,almacen,factura)
{
 $.ajax({     
		  url      : "../models/ConsolidadorWeb.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
              op                      : "Guardar_Numero_Factura",
              numero                  : numero,
              almacen                 : almacen,
			  factura    			  : factura   
                            
          }),
		  dataType : "html",
		  async    : false,
		  success  : function(data)
			{ 
                console.log(data)
			}
		});
}
function AddMaterial(){
    //validar que los datos se esten enviando3333
    //
    var material,id_usr,almacen,calle,cantidad,ot;
    material    =   $("#material").val();
    id_usr      =   $("#usuario").val();
    almacen     =   $("#Almacen").val();
    calle       =   $("#Calle").val();
    cantidad    =   $("#cantidad").val();
    ot          =   $("#codigo").val();
	$.ajax({
		url: "../models/SeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op           : "AddMaterial",
			material     : material,
			id_usr       : id_usr,
			almacen      : almacen,
			calle        : calle,
			can_separada : cantidad,
			ot           : ot
		}),
		dataType: "json",
		async:false,
		success: function(data){
            console.log(data)
           if(data!=1 && data!=2){ 
               
               if(data[0].TIPO=='CORRECTO'){
						var cont = 0;
						var notas = '';
						var detalle = '';
                        var color; 
						for(var i=0; i<=data.length-1; i++){
                            if (data[i].CANT==data[i].CANTS) 
                            {
                                color='ClassSeparar';
                            }
                            else
                                {
                                    color='';
                                }
						  detalle+='<tr class="'+color+'">'+
									'<td>'+data[i].PROCE+'</td>'+
									'<td>'+data[i].CANT+'</td>'+									
                                    '<td>'+data[i].CANTS+'</td>'+
									'<td>'+data[i].MATERIAL+'</td>'+
									'<td>'+data[i].LOTE+'</td>'+
									'<td>'+data[i].TDESTI+'</td>'+
									'<td>'+data[i].DESTI+'</td>'+
									'<td>'+data[i].TPROCE+'</td>'+
								 '</tr>';
						  cont++;
						  notas = data[i].NOTAS;
						}
						var tabla = '<table width="100%" class="table">'+
						             '<thead>'+
									  '<tr>'+
									    '<th colspan="7"><textarea class="form-control" rows="1" disabled readonly>'+notas+'</textarea></th>'+
									  '</tr>'+
									  '<tr>'+
									   '<th>UBICACION</th>'+
									   '<th>Cant.</th>'+
									   '<th>Separado.</th>'+
									   '<th>Material</th>'+
									   '<th>Lote</th>'+
									  '<tr>'+
									 '</thead>'+
						             '<tbody>'+
									   detalle+
				                     '</tbody>'+
									 '</table>';
						$('#lista').html(tabla);
						$('#material').val('');
                        setTimeout(function() { 
                        $('#material').focus() }, 300); 
                }                   
                else if(data[0].TIPO=='ERROR'){
                $('#material').val('');
                swal.fire("Opps",data[0].MENSAJE, "warning");  
                }        
           }//data1
            
		}
	});
  }  
  function Listar_empacadores(){
	var opt='';
 		$.ajax({
		  url: "../models/ConsolidadorWeb.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "Listar_empacadores",
			  oficina      : $("#Oficina").val() 
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){
			//console.log(data)
			//console.log(data.length)
			if(data.length>0){ 
			  for(var i=0; i<=data.length-1; i++){
				 opt += '<option value="'+data[i].ID+'">('+data[i].EMPACANDO+')'+data[i].LOGIN+'</option>'; 
			  }
		  }
		  else
		  { 
			  opt=0;
		  }
			   
		  }
	  });
	$("#listempacador").html(opt);
	return opt;  
	  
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
function Play(){
	$.ajax({
		url: "../models/SeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op  : "BuscarPedidos",
			All : 1,
			alm : $("#Almacen").val()
		}),
		dataType: "json",
		async:false,
		success: function(data){
			if(data!='' && data!=null){				
			  $("#codigo").val(data[0].NUMERO_OT);
			  cargar_productos(0);
			}else{
			  $("#codigo").val('');
			  swal.fire("Opps", "No hay ordenes pendientes!", "warning");  
			}
		}
	});
}
function cargar_productos(opc){	
  if($("#idUsuario").html()!=''){
	if($("#codigo").val()!=''){
		    $.ajax({
				url: "../models/SeparacionWeb.php",
				global: false,
				type: "POST",
				data : ({ 
				 op  : "productos",
				 ot  : $("#codigo").val(),
				 usu : $("#usuario").val(),
				 alm : $("#Almacen").val(),
				 calle : $("#Calle").val() 
				}),
				dataType: "json",
				async:false,
				success: function(data){
                  //  alert($("#codigo").val()+ ' '+$("#usuario").val()+ ' '+$("#Almacen").val()+ ' '+$("#Calle").val()); 
                    console.log(data)
						if(data!=1 && data!=2){ 
						var cont = 0;
						var notas = '';
						var detalle = '';
                        var color; 
						for(var i=0; i<=data.length-1; i++){
                            if (data[i].CANT==data[i].CANTS) 
                            {
                                color='ClassSeparar';
                            }
                            else
                                {
                                    color='';
                                }
						  detalle+='<tr class="'+color+'">'+
									'<td>'+data[i].PROCE+'</td>'+
									'<td>'+data[i].CANT+'</td>'+									
                                    '<td>'+data[i].CANTS+'</td>'+
									'<td>'+data[i].MATERIAL+'</td>'+
									'<td>'+data[i].LOTE+'</td>'+
									'<td>'+data[i].TDESTI+'</td>'+
									'<td>'+data[i].DESTI+'</td>'+
									'<td>'+data[i].TPROCE+'</td>'+
								 '</tr>';
						  cont++;
						  notas = data[i].NOTAS;
						}
						var tabla = '<table width="100%" class="table">'+
						             '<thead>'+
									  '<tr>'+
									    '<th colspan="7"><textarea class="form-control" rows="1" disabled readonly>'+notas+'</textarea></th>'+
									  '</tr>'+
									  '<tr>'+
									   '<th>Procede</th>'+
									   '<th>Cant.</th>'+
									   '<th>SEPARADA.</th>'+
									   '<th>Material</th>'+
									   '<th>Lote</th>'+
									   '<th>T.Dest.</th>'+
									   '<th>Dest.</th>'+
									   '<th>T. Procede</th>'+								   
									  '<tr>'+
									 '</thead>'+
						             '<tbody>'+
									   detalle+
				                     '</tbody>'+
									 '</table>';
						$('#lista').html(tabla);
						$("#CantProd").val(cont);
						$("#Faltantes").val(cont);
						cronometro();
					}else if(data==1){
						  $("#codigo").val('');
						  $("#lista").html('');
						  swal.fire('Oops','Esta OT no existe o ya fue separada','error');
					}else{
						  $("#codigo").val('');
						  $("#lista").html('');
						  swal.fire('Oops','EL usuario tiene OT pendientes por finalizar','error');
					}
  }
}).responseText;
 }
else{
	swal.fire('','Digite un numero de pedido','warning');
}
}
} 
	
function Seleccionar(ob){     
		   $(ob).addClass('ClassSeparar');
		   $("#CantSep").val(parseInt($("#CantSep").val())+1)	
		   $("#Faltantes").val(parseInt($("#Faltantes").val())-1);		 
	 
}
/*
SE MODIFICO CONSULTA MODELO PARA QUE SOLO TRAIGA LA CALLE ASIGNADA AL SEPARADOR, SOLO PODRA VER LAS OT QUE TENGAN CALLES POR SEPARAR CON SU 
*/
function BuscarPedidos(){
	$.ajax({
		url: "../models/SeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op  : "BuscarPedidos",
			All : 0,
			alm : $("#Almacen").val(),
            Calle : $("#Calle").val()
		}),
		dataType: "json",
		async:false,
		success: function(data){
			if(data!='' && data!=null){
				var table='<table width="100%" class="table table-bordered">'+
						   '<tbody>';
				table+='<thead>'+
                         '<th>OT</th>'+
                         '<th>HORA</th>'+
                         '<th>NOTAS</th>'+
					   '</thead>';
				for(var i=0; i<=data.length-1; i++){
					table+='<tr onCLick="AddPedido(this,0)">'+
							 '<td>'+data[i].NUMERO_OT+'</td>'+
							 '<td>'+data[i].HORA_CREACION+'</td>'+
							 '<td>'+data[i].NOTAS+'</td>'+
							'</tr>';
				}
				table+='</tbody></table>';
				$("#ContenidoPendientes").html(table);
			}else{
			    $("#ContenidoPendientes").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									  
										 '</div>');			}
		    $("#ModalPendientes").modal('show');
		}
	});
}
function BuscarSinFin(){
	$.ajax({
		url: "../models/SeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op    : "BuscarSinFin",
			usu   : $("#usuario").val(),
			calle : $("#Calle").val()
		}),
		dataType: "json",
		dataType: "json",
		async:true,
		success: function(data){
            console.log(data)
		   if(data!='' && data!=null){
				var table='<table width="100%" border="0" class="form">'+
						   '<tbody>';
				for(var i=0; i<=data.length-1; i++){
					table+='<tr onCLick="AddPedido(this,1)">'+
							 '<td>'+data[i].NUMERO_OT+'</td>'+
							 '<td>'+data[i].FECHA_CREACION+'</td>'+
							 '<td>'+data[i].HORA_CREACION+'</td>'+
							'</tr>';
				}
				table+='</tbody></table>';
				$("#ContenidoSinFin").html(table);
		    }else{
			    $("#ContenidoSinFin").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span> NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									  
										 '</div>');
			}
		    $("#ModalSinFin").modal('show');
		 
		}
	}).responseText;
} 
  
function ValidarFactura(){
	var guia = $("#guia").val();
	var factura = $("#Factura").val();
	var cajas   = $("#Cajas").val();
	var anexo   = $("#Anexos").val();
	var destinatarios   = $("#destinatarios").val();
	var nombres   = $("#nombres").val();
	var direccion   = $("#direccion").val();
	var ciudad   = $("#ciudad").val();
	var nit   = $("#nit").val();
	var telefono   = $("#telefono").val();
	 if(factura!='' && cajas>0){ 
	  $.ajax({
		   type: "POST",
		   encoding:"UTF-8",
		   url: "../models/Rotulos.php",
		   dataType: "json",
		   error: function(OBJ, ERROR, JQERROR){
			alert(JQERROR);
		   },
		   data: {
			   op      : "B_FACTURA",
			   factura : factura
		   },
		   async:false,
		   success: function(data){//alert(data);
		   if(data!=''){
			$("#ResultImport").html('<embed width="100%" height="400px" src="../resources/tcpdf/Rotulo.php?fact='+factura+'&guia='+guia+'&cajas='+cajas+'&anexo='+anexo+'"/>');
			$("#ModalRotulo").modal("show");
		   }else{
			swal.fire('Error','No existe informacion sobre esta factura!','error');
		   }
		   }
	  });
	}else{
	  
			$("#ResultImport").html('<embed width="100%" height="400px" src="../resources/tcpdf/Rotulo.php?fact='+factura+'&guia='+guia+'&cajas='+cajas+'&anexo='+anexo+'&destinatarios='+destinatarios+'&nombres='+nombres+'&direccion='+direccion+'&ciudad='+ciudad+'&nit='+nit+'&telefono='+telefono+'"/>');
			$("#ModalRotulo").modal("show");
	}
   }

/***********************************************CRONOMETRO**********************************************************************/