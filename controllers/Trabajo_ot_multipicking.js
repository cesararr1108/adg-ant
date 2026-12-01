$(function(){	
	ion.sound({
		sounds: [
			{name: "beep"},
			{name: "error"}
		],
		path: "../lib/js/sounds/",
		preload: true,
		volume: 6.0
	});
    Listar_empacadores();
    Limpiar_formulario();
	Almacenes();
	$("#canasta").on("keyup", function(event) {
		if (event.keyCode === 13) {
			Cargar_info_canasta();
		}
	});
	$("#ubicacion").on("keyup", function(event) {
		if (event.keyCode === 13) {
			Cargar_info_ubicacion();
		}
	});
	$("#factura").on("keyup", function(event) {
		if (event.keyCode === 13) {
			Cargar_info_factura();
		}
	});
	$("#CODIGO_MATERIAL").on("keyup", function(event) {
		if (event.keyCode === 13) {
			Cargar_info_codigo_material();
		}
	});
	$("#Nuevo").on("click", function(event) {
		 
			Limpiar_formulario();
		 
	});
	$("#Borrar_EAN").on("click", function(event) {
		 
		$("#eliminar").val(1);
		Guardar_EAN();
		 
	});

	var inputLogin = $('#login_mod_calle');

    // Agrega un controlador de eventos para el evento 'blur'
    inputLogin.on('blur', function () {
        Listar_info_usuario_calles();
     });
	
	
	
});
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
	$("#emp_nuevo").html(opt);
	return opt;  
	  
  }
  function Guarda_prioridad() {
    // Mostrar el SweetAlert con el select como contenido personalizado (HTML)
    Swal.fire({
        title: "Seleccionar Prioridad",
        html: `
            <label for="select_prioridad" style="display:block; margin-bottom:8px;">Elige una prioridad para la OT:</label>
            <select id="select_prioridad" class="swal2-input" style="width:80%; margin: auto; display:block;">
                <option value="1">1 - Muy Alta</option>
                <option value="2">2 - Alta</option>
                <option value="3">3 - Media</option>
                <option value="4">4 - Baja</option>
                <option value="5">5 - Muy Baja</option>
            </select>
        `,
        showCancelButton: true,
        confirmButtonText: "Guardar",
        cancelButtonText: "Cancelar",
        preConfirm: () => {
            const prioridad = document.getElementById("select_prioridad").value;

            if (!prioridad) {
                Swal.showValidationMessage("Por favor selecciona una prioridad.");
            }

            return prioridad;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const prioridad = result.value;

            // Realizar la llamada AJAX
            $.ajax({
                url: "../models/Trabajo_ot_multipicking.php",
                type: "POST",
                data: {
                    op: "Guardar_prioridad",
                    ot: $("#ot_info").val(), // Obtener el valor del OT
                    prioridad: prioridad
                },
                beforeSend: function() {
                    Swal.fire({
                        title: "Guardando...",
                        text: "Por favor espera...",
                        icon: "info",
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(data) {
                    Swal.fire("¡Éxito!", "Se cambió la prioridad correctamente.", "success");
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "Hubo un problema al guardar la prioridad.", "error");
                }
            });
        }
    });
}


  function Almacenes(){
	var bod = $("#Oficina").val();
	var opt = '';
	switch(bod){
	   case '1100':{opt = 'D01';}break;
	   case '1200':{opt = 'C01';}break;
	   case '2100':{opt = 'M01';}break;
	   case '2200':{opt = 'B01';}break;
	}
	$("#Almacen").val(opt);
  } 
  function Limpiar_formulario(){
	  $("#factura").val('');
	  $("#emp_actual").val('');
	  $("#canasta").val('');
	  $("#cant_canastas").val('');
	  $("#ubicacion").val('');
	  $("#ot").val('');
	  $("#ot_ub").val('');
	  $("#EAN_nuevo").val('');
	  $("#CODIGO_MATERIAL").val('');
	  $("#EAN_und").val(0);
	  $("#EAN_ant").val('');
	  $("#BtnLiberar_ubicacion").prop("disabled", true);
	  $("#BtnLiberar_canasta").prop("disabled", true);
	  $("#BtnGuardar_empacador").prop("disabled", true);
	  $("#Borrar_EAN").prop("disabled", true);
	  $("#Btn_guardar_ean").prop("disabled", true);
	  $("#CODIGO_MATERIAL").prop("readonly", false);
	$("#EAN_ant").prop("readonly", true);
 	  $("#body_ean_encontrados").html("");

  }

  function Cargar_info_codigo_material(){
	var body="";
 	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Cargar_info_codigo_material",
			cod_material              : $("#CODIGO_MATERIAL").val()   
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
	  },
		success  : function(data)
		  {  
			$("#body_ean_encontrados").html("");
			if (data.length === 0) {
				body+='<tr>'+
				'<td colspan="4">NO SE ENCONTRARON EAN ASOCIADOS</td>'+
			   '</tr>';
 			} else {
				
			 for(var i=0; i<=data.length-1; i++){ 
				 body+='<tr onclick="Cargar_EAN_modificar(this)">'+
				 '<td>'+data[i].CODIGO_MATERIAL+'</td>'+
				 '<td>'+data[i].EAN+'</td>'+
				 '<td>'+data[i].CANTIDAD+'</td>'+
				 '<td>'+data[i].UNIDAD+'</td>'+
			    '</tr>';
 				 	
 			}

		}
	$("#Btn_guardar_ean").prop("disabled", false);

		$("#body_ean_encontrados").append(body);
}
	})
}  
function Cargar_EAN_modificar(ob){
	$("#tabla_ean_encontrados tbody tr").removeClass("fila-seleccionada");
	$(ob).removeClass("fila-seleccionada");
	$(ob).addClass("fila-seleccionada");
	var cod_material = $(ob).find("td:eq(0)").text();
	var ean = $(ob).find("td:eq(1)").text();
	var cantidad = $(ob).find("td:eq(2)").text();
	var unidad = $(ob).find("td:eq(3)").text();
	$("#EAN_und").val(cantidad);   
	$("#EAN_ant").val(ean);   
	$("#EAN_nuevo").val(ean);   
	$("#EAN_embalaje").val(unidad); 
	$("#EAN_ant").prop("readonly", true);
	$("#CODIGO_MATERIAL").prop("readonly", true);
	
	$("#Borrar_EAN").prop("disabled", false);

  
}

function Guardar_EAN(){
	if($("#EAN_nuevo").val()=='' || $("#EAN_und").val()==0){
		swal.fire("Atencion","No se pudo agregar el nuevo EAN FALTA DILIGENCIAR MAS DATOS.", "warning"); 
	}
	else{
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Guardar_EAN",
			cod_material              : $("#CODIGO_MATERIAL").val(), 
			ean_ant                   : $("#EAN_ant").val(), 
			ean_nuevo                 : $("#EAN_nuevo").val(), 
			cantidad                  : $("#EAN_und").val(), 
			eliminar                  : $("#eliminar").val(), 
			unidad                    : $("#EAN_embalaje").val()			  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
	  },
		success  : function(data)
		  {  
			$("#eliminar").val('');
			if (data.length === 0) {
				swal.fire("Atencion","No se pudo agregar el nuevo EAN.", "warning"); 
			} else {
			 for(var i=0; i<=data.length-1; i++){ 
				Limpiar_formulario();
				swal.fire("Perfecto","Se logro la operacion sobre el codigo de material"+data[i].CODIGO_MATERIAL, "success"); 
 				 	
 			}
		}
}
	})
}
}
function Cargar_info_ot(){ 
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Cargar_info_ot",
			ot_info                   : $("#ot_info").val(), 		  
			almacen                   : $("#Almacen_").val() 		  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
	  },
		success  : function(data)
		
		  {  console.log(data)
			if (data.length === 0) {
			
				Limpiar_formulario();
				swal.fire("Atencion","No se encontraron datos de esta OT.", "warning"); 
			} else {
				var tabla ='<table class="table table-sm table-bordered"id="tdExt">'+
			            '<thead class="tabla-con-encabezado">'+
						 '<tr>'+
						   '<th>ALMACEN</th>'+
						   '<th>OT</th>'+
						   '<th>CALLE</th>'+
						   '<th>CANASTA</th>'+
						   '<th>ESTADO</th>'+
						   '<th>SEPARADOR</th>'+
						   '<th>CONSOLIDACION</th>'+
						 '</tr>'+
						'</thead>'+
						'<tbody class="tabla-con-encabezado" >';

			 for(var i=0; i<=data.length-1; i++){ 
				tabla +='<tr>'+ 
				'<td>'+data[i].ALMACEN+'</td>'+
				'<td>'+data[i].OT+'</td>'+
				'<td>'+data[i].CALLE+'</td>'+
				'<td>'+data[i].CANASTA+'</td>'+
				'<td>'+data[i].ESTADO+'</td>'+
				'<td>'+data[i].USUARIO+'</td>'+
				'<td>'+data[i].CALLE_CONSOLIDADO+'</td>'+
			   '</td>'; 	
 			}
			 tabla+='</tbody></table>';
			 $("#ResultExt").html(tabla);
 
		}
}
	})
}

function Cargar_info_canasta(){
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Cargar_info_canasta",
			canasta                   : $("#canasta").val(), 
			almacen                   : $("#Almacen_").val()			  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
	  },
		success  : function(data)
		  {  
			if (data.length === 0) {
			
				Limpiar_formulario();
				swal.fire("Atencion","La canasta sin OT o Factura Amarrada.", "warning"); 
			} else {
			 for(var i=0; i<=data.length-1; i++){ 
				 
				$("#BtnLiberar_canasta").prop("disabled", false);
				$("#ot").val(data[i].OT)
				 	
 			}
		}
}
	})
}

function Cargar_info_ubicacion(){ 
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Cargar_info_ubicacion",
			ubicacion                   : $("#ubicacion").val(), 
			almacen                   : $("#Almacen_").val()			  
		}), 
		dataType : "json",
		async    : true, 
		beforeSend: function(){
	  },
		success  : function(data)
		  {  			console.log('cargar_info_ubicacion');

			if (data.length === 0) {
			
				Limpiar_formulario();
				swal.fire("Atencion","La Ubicacion de consolidacion no tiene canasta asociadas.", "warning"); 
			} else {
			 for(var i=0; i<=data.length-1; i++){ 
				 
				$("#BtnLiberar_ubicacion").prop("disabled", false);
				$("#ot_ub").val(data[i].OT)
				$("#cant_canastas").val(data[i].CANT_CANASTAS)
				$("#lista_canastas").val(data[i].ARCANASTAS)
				 	
 			}
		}
}
	})
}

function Cargar_info_factura(){
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Cargar_info_factura",
			factura                   : $("#factura").val(), 
			almacen                   : $("#Almacen_").val()			  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
	  },
		success  : function(data)
		  {  
			if (data.length === 0) {
			
				Limpiar_formulario();
				swal.fire("Atencion","La FACTURA NO EXISTE o Ya inicio el proceso de empaque.", "warning"); 
			} else {
			 for(var i=0; i<=data.length-1; i++){ 
				
				$("#emp_actual").val(data[i].LOGIN)
				$("#otf").val(data[i].OT)
				//$("#BtnGuardar_empacador").prop("disabled", false);
				$("#BtnGuardar_empacador").prop("disabled", false);
				$("#emp_nuevo").focus();

				 	
 			}
		}
}
	})
}


function Liberar_canasta(){
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Liberar_canasta",
			canasta                   : $("#canasta").val(), 
			ot                        : $("#ot").val() ,
			almacen :$("#Almacen_").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  {  
			console.warn(data)
			 for(var i=0; i<=data.length-1; i++){ 
				if(data[i].ESTADO==1)
				{				
					Limpiar_formulario();	
					swal.fire("Atencion","Se realizo la liberacion de la canasta.", "success"); 
				}
			else{
				swal.fire("Atencion","No es posible liberarla canasta.", "error"); 
			}
		   }
		}
	  });
	  $("#canasta").focus();
}

function Liberar_canasta_TODAS(){
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Liberar_canasta_TODAS",
			almacen                   : $("#Almacen_").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  {  
			console.warn(data)
			 for(var i=0; i<=data.length-1; i++){ 
				if(data[i].ESTADO==1)
				{				
					Limpiar_formulario();	
					swal.fire("Atencion","Se realizo la liberacion de la canasta.", "success"); 
				}
			else{
				swal.fire("Atencion","No es posible liberarla canasta.", "error"); 
			}
		   }
		}
	  });
	  $("#canasta").focus();
}
function Liberar_ubicacion(){
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Liberar_ubicacion",
			ubicacion                   : $("#ubicacion").val(), 
			ot                        : $("#ot_ub").val() ,
			almacen :  $("#Almacen_").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  {  
			console.warn(data)
			 for(var i=0; i<=data.length-1; i++){ 
				if(data[i].ESTADO==1)
				{				
					Limpiar_formulario();	
					swal.fire("Atencion","Se realizo la liberacion de la ubicacion de consolidacion.", "success"); 
				}
			else{
				swal.fire("Atencion","No es posible liberarla ubicacion.", "error"); 
			}
		   }
		}
	  });
	  $("#ubicacion").focus();
}
 
function Liberar_ubicaciones_TODAS(){
	$.ajax({     
		url      : "../models/Trabajo_ot_multipicking.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Liberar_ubicaciones_TODAS",
			almacen                   :  $("#Almacen_").val() 
						  
		}),
		dataType : "json",
		async    : true, 
		beforeSend: function(){
		   
	  },
		success  : function(data)
		  {  
			console.warn(data)
			 for(var i=0; i<=data.length-1; i++){ 
				if(data[i].ESTADO==1)
				{				
					Limpiar_formulario();	
					swal.fire("Atencion","Se realizo la liberacion de la ubicacion de consolidacion.", "success"); 
				}
			else{
				swal.fire("Atencion","No es posible liberarla ubicacion.", "error"); 
			}
		   }
		}
	  });
	  $("#ubicacion").focus();
}
 
function Guardar_empacador()
{
  var ob=$("#emp_nuevo").val();
  var nfactura=$("#factura").val();
 $.ajax({     
		  url      : "../models/Trabajo_ot_multipicking.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			  op                        : "Asignar_empacador",
			  nfactura                  : nfactura,
			  id_usr_empaca             : ob
							
		  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ console.log(data)
			  swal.fire("Atencion","Empacador asignado.", "warning"); 
			  Limpiar_formulario();
			 }	
		}); 
}
function Listar_info_usuario_calles()
{
  var login=$("#login_mod_calle").val();
   $("#calle_mod").val('');
 $.ajax({     
		  url      : "../models/Trabajo_ot_multipicking.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			  op                   : "Listar_info_usuario_calles",
			  login                : login 
							
		  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ console.log(data)
				$("#calle_mod").val(data[0].CALLE);
				$("#id_usu_mod").val(data[0].ID);
			 }	
		}); 
}
 
function Guardar_calles_usuario()
{
  var id_usu_mod=$("#id_usu_mod").val();
  var calle_mod=$("#calle_mod").val();
 $.ajax({     
		  url      : "../models/Trabajo_ot_multipicking.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			  op                        : "Cambio_calles_usuario",
			  id_usu_mod                : id_usu_mod,
			  calle_mod                 : calle_mod
							
		  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ console.log(data)
			  swal.fire("Atencion","Cambio realizado.", "warning"); 
			 }	
		}); 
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
							  $('#canasta').val('');
						   }
							 else
							 {
							  $('#canasta').val('');
							  $("#ot").val('');  
							  $("#calle_consolidado").val('');                                                          
							}
						 }) 
		   }
							 else
							 {
							  $('#canasta').val('');
							  $("#ot").val('');  
							  $("#calle_consolidado").val(''); 
							}
		 }) 
		 
		 
		 
		 
	 } 	
}
 