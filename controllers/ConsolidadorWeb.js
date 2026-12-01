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
    Almacenes();
    Listar_ubicacion_consolidacion();
     var data = [
  {
    text: "OT 1001370529",
    nodes: [
      {
        text: "C01",
        nodes: [
          {
            text: "CANASTA30065",color: "#000000",backColor: "#4FFFFF",
          }, 
          {
            text: "CANASTA30068"
          },
          {
            text: "CANASTA30067"
          }
        ]
      },
      {
        text: "C15",
        nodes: [
          {
            text: "CANASTA30066"
          }
        ]
      }
    ]
} 
]; 
	Limpiar();
	Almacenes();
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
 
 $("#Canasta_liberar").on("keyup",function(ob){
	tecla = (document.all) ? ob.keyCode : ob.which;
	if(tecla==13){ 
	  Liberar_canastas()   
	 }
}); 

  $("#BtnModalliberarcanasta").on("click",function(ob){
    $("#ModalLiberarCanasta").modal('show');
    $("#Canasta_liberar").val('');
    $("#Canasta_liberar").focus();

}); 
$("#BtnModalprefactura").on("click",function(ob){
  Validar_canastas_prefactura();
  $("#Modalprefactura").modal('show');

}); 
$("#btn_modal_facturar").on("click",function(ob){
	$("#btn_modal_facturar").prop("disabled", true);
  llamarws();

}); 
   
  

});

var Factura='';
var pendientes=0;
var pendientes_calles=0;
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
	/*window.setInterval(function(){
	  l.innerHTML = n;
	  n++;
	},1000);*/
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

  function Verificar_estado_calle_consolidacion(ob){
	$.ajax({     
		url      : "../models/ConsolidadorWeb.php",
		global   : false,
		type     : "POST",
		data     : ({
			op                        : "Verificar_estado_calle_consolidacion",
			calle_consolidado_nueva   : ob, 
			ot                        : $("#ot").val() 
						  
		}),
		dataType : "html",
		async    : false,
		success  : function(data)
		  { 
			
			if(data==1) {

			}
			else
			{

			} 
		  }
	  });
  }
  
  function Asignar_calle_consolidacion(ob)
  {
	 // console.log(ob+' - '+$("#Almacen").val()+' - '+$("#canasta").val()+' - '+$("#ot").val());
	 
  $.ajax({     
			url      : "../models/ConsolidadorWeb.php",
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
			  }
		  });
  }
  
  function Sincronizar()
  {	 
	//console.log('inicio sincronizacion')
  $.ajax({     
			url      : "../models/ConsolidadorWeb.php",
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
				swal("Perfecto","Escanea nuevamente la canasta para culminar la sincronizacion", "success"); 
				$("#Modalprefactura").modal('hide');
			}
		  });
  }
  function Asignar_empacador(ob,nfactura)
  {
  $.ajax({     
			url      : "../models/ConsolidadorWeb.php",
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
				swal("Perfecto",data[0].RESPUESTA, "success"); 
				}
				if(data[0].TIPO=='ERROR'){
					swal("Error",data[0].RESPUESTA, "warning"); 
					}
				Limpiar();
 			  }
		  }); 
  }
function Usuario_consolida()
//VERIFICAR QUE USUARIO CONSOLIDA ESTA OT A PARTIR DEL SCANEO DE LA CANASTA
{  
	var cupo_consolidacion;
	if(Listar_ubicacion_consolidacion(1)==0)
	{
		cupo_consolidacion=0;
	}
	else{
		cupo_consolidacion=1;
	}
$.ajax({     
		  url      : "../models/ConsolidadorWeb.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
              op          : "Usuario_consolida",
              canasta     : $("#canasta").val(),
              almacen     : $("#Almacen").val() 
          }),
		  dataType : "json",
		  async    : true,
		  beforeSend: function(){
			LoadImg('Cargando...');
		},
		  success  : function(data)
			{ 
				UnloadImg();
           if(data!=1 && data!=2){  
			   //console.log(data)  
			    
                if(data[0].TIPO=='CORRECTO'){ 
						for(var i=0; i<=data.length-1; i++){ 
							 
                             if   (data[0].ID_USR_CONSOLIDA==$("#usuario").val() && data[i].ESTADO==2) 
                            {   //console.log('1')
                                $("#ot").val(data[0].OT);
                                $("#calle_consolidado").val(data[0].CALLE_CONSOLIDACION);//se debe limpiar en cada pistoleada								
                                Actualizar_calle_consolidacion_canasta();
                                Informacion_canasta();
                                $('#canasta').val('');
                            }
                            else  if (cupo_consolidacion=='0' && (data[i].ID_USR_CONSOLIDA=='' || data[i].ID_USR_CONSOLIDA=='0')  ) 

                                {
									//console.log('2')
									swal("Opps","NO SE CUENTA CON ESPACIO PARA ARRUMAR LAS CANASTAS DE ESTA OT, A LA ESPERA DE LIBERAR ESPACIO PARA CONSOLIDAR.", "warning"); 
								}
								else  if (cupo_consolidacion!='0' && (data[i].ID_USR_CONSOLIDA=='' || data[i].ID_USR_CONSOLIDA=='0')  ) 
		
										{
											//console.log('3')
                                   swal({
                                      title: 'Esta canasta pertenece a una OT que no esta siendo consolidada',
                                      text: "Deseas realizar su consolidacion con tu usuario!",
                                      type: 'warning',
                                      showCancelButton: true,
                                      confirmButtonColor: '#3085d6',
                                      cancelButtonColor: '#d33',
                                      confirmButtonText: 'Aceptar',
                                      cancelButtonText : "Cancelar"
                                    }).then((result) => {
                                      if (result.value) {
                                                         var html='<select id="calle_consolidado_nueva" class="form-control input-sm">'+Listar_ubicacion_consolidacion(1)+'</select>';
                                                        swal({
                                                      title: 'Seleccionar ubicacion para guardar las canastas a consolidar.',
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
														
                                                         Asignar_calle_consolidacion($("#calle_consolidado_nueva").val()) 
														 Informacion_canasta();//PARA TRAERME LOS DATOS DE LA OT Y DE ESA CANASTA                        
                                                         $('#canasta').val('');
                                                      }
                                                        else
                                                        {
                                                         $('#canasta').val('');
														 $("#ot").val('');
														 $("#nfactura").val('');  
														 $("#calle_consolidado").val(''); 
														}
                                                    }) 
                                      }
                                                        else
                                                        {
                                                         $('#canasta').val('');
														 $("#ot").val('');  
														 $("#nfactura").val('');  
														 $("#calle_consolidado").val(''); 
														}
                                    })  
								} 
								else  if (data[i].ID_USR_CONSOLIDA!=$("#usuario").val() ) 
								{
									//console.log('4')
								 swal("Opps","La OT #"+data[i].OT+" esta siendo consolidada, por el usuario "+data[i].USR_CONSOLIDA, "warning"); 
								 $('#canasta').val('');
								 $("#ot").val('');  
								 $("#nfactura").val('');  
								 $("#calle_consolidado").val(''); 
								 $("#InformacionCanasta").html(''); 
							   } 
							   else  if (data[i].ID_USR_CONSOLIDA==$("#usuario").val() && data[i].ESTADO==3  ) 
							   {
								   //console.log('4')
								$("#ot").val(data[0].OT);
								$("#calle_consolidado").val(data[i].CALLE_CONSOLIDACION);	
								   if(data[i].FACTURA != '' && data[i].ID_USR_EMPAQUE == '')
								   {//console.log('4-1')
									$("#nfactura").val(data[i].FACTURA);
									//console.log('SE PUEDE ASIGNAR UN EMPACADOR ');
									Usuario_empaca(data[i].FACTURA);
								   } 
								
							  }   
							  else  if (data[i].ID_USR_CONSOLIDA==$("#usuario").val() && data[i].ESTADO==4  ) 
							  { 
								//console.log('5')
							   $("#ot").val(data[0].OT);
							   $("#calle_consolidado").val(data[i].CALLE_CONSOLIDACION); 
								 								  
							   if(data[i].FACTURA != '' && data[i].ID_USR_EMPAQUE != '')
							   {
								//console.log('log-6')
								   $("#nfactura").val(data[i].FACTURA);
 								   swal("Atencion",data[i].MENSAJE, "success");
								   $('#canasta').val('');
							       $("#ot").val('');  
							       $("#nfactura").val(''); 
							       $("#calle_consolidado").val(''); 
								  } 							   
							 } 
					   }	 					   
                }                   
                else if(data[0].TIPO=='ERROR'){
                 swal("Opps",data[0].MENSAJE, "warning");  //La canasta no puede ser consolidada, NO TIENE OT AMARRADA o NO SE A CREADO LA CANASTA
 					 $('#canasta').val('');
					  $("#ot").val('');  
					  $("#nfactura").val('');  
					  $("#calle_consolidado").val(''); 
				 $("#InformacionCanasta").html(''); 
                }        
           } 
		}
		
		}); 
		
		//console.warn('foco')
		$("#canasta").focus();
		//console.warn('fin foco')
}

function Canastas_pendientes()
{
	
	Factura='';
	pendientes=0;
	pendientes_calles=0;
	$.ajax({     
		url      : "../models/ConsolidadorWeb.php",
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
		  LoadImg('Cargando pendientes...');
	  },
		success  : function(data)
		  { UnloadImg();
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
		url      : "../models/ConsolidadorWeb.php",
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
		   
	  },
		success  : function(data)
		  { 
			//console.log(data)
 			 var detalle='';
			 var color;
			 var nautorizados=0;

			 for(var i=0; i<=data.length-1; i++){ 
				$("#Canasta_prefactura").val('');
				nautorizados+=parseInt(data[i].CANASTA_PREFACTURA,2);
				//console.warn('N AUTORIZADOS:'+nautorizados);
				if(data[i].CANASTA_PREFACTURA==0){color='btn-danger';} else {color='btn-success';}
			  detalle+='<tr class="'+color+'">'+
						'<td>'+data[i].OT+'</td>'+
						'<td>'+data[i].CANASTA+'</td>'+									
 					 '</tr>'; 
 			}
			if(nautorizados==i){
				//console.warn('TODAS LAS CANASTAS LEIDAS')
				$("#btn_modal_facturar").prop("disabled", false);

				//llamarws();

			}
			else{
				$("#btn_modal_facturar").prop("disabled", true);

				//console.warn('FALTAN CANASTAS POR LEER')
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
		url      : "../models/ConsolidadorWeb.php",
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
		  LoadImg('Cargando pendientes en separacion...');
	  },
		success  : function(data)
		  { UnloadImg();
			 pendientes_calles=(data[0].PENDIENTES_TERMINAR+data[0].PENDIENTES_ASIGNAR);  
		  
		   }
	  });
}
function Confirmar_canasta_prefacturacion()
{   
		$.ajax({     
			url      : "../models/ConsolidadorWeb.php",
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
		url      : "../models/ConsolidadorWeb.php",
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
			swal("Opps","La canasta no pertenece a la OT EN PREFACTURA, Su ubicacion real es "+data[0].CALLE_CONSOLIDADO+".", "warning");
		  }else
			{
				swal("Opps","La canasta no esta siendo tratada por ninguna OT", "warning");
			}
		   }
	  });
 }
function Mostrar_canasta_de_ot()
{
	$.ajax({     
		url      : "../models/ConsolidadorWeb.php",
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
			LoadImg('Cargando...');
		},
		  success  : function(data)
			{  UnloadImg();

           // console.log(data)
           if(data!=1 && data!=2){ 
			var arcalles='' ;

               if(data[0].TIPO=='CORRECTO'){
				ion.sound.play("beep"); 
				//console.warn(data)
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
                                    color='btn-warning';
                                    estado='A LA ESPERA DE MAS CANASTAS, LA OT NO SE HA FINALIZADO EN LA CALLE '+calles_ot+' USUARIO '+data[i].USUARIO
                                }
								else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA!=data[i].C_BANDA) 
									{
										pendiente_term++;
										color='btn-warning';
										estado='ESPERANDO CANASTAS DESDE LA BANDA PARA TERMINAR LA CONSOLIDACION DE LA CALLE '+calles_ot
									}
									else  if ( data[i].SEPARACION_ESTADO>0 && estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES>0 ) 
		
										{
											color='btn-success';
											estado='NO SE ESPERAN MAS CANASTAS DESDE LA CALLE '+calles_ot
										}
										else  if ( data[i].SEPARACION_ESTADO==0 && estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES>0 ) 
			
											{
												pendiente_term++;
												color='btn-warning';
												estado='NO SE HA FINALIZADO LA OT TOMADA POR EL USUARIO '+data[i].USUARIO+' DESDE LA CALLE '+calles_ot
											}
										else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO!=' ' && data[i].C_TOTALES==0 ) 
			
											{
												pendiente_term++;
												color='btn-danger';
												estado='EL USUARIO '+data[i].USUARIO+' NO HA AGREGADO CANASTAS PARA INICIAR PICKING EN LA CALLE '+calles_ot
											}
										else  if (estado_pendiente==0 && data[i].C_CONSOLIDADA==data[i].C_BANDA && data[i].USUARIO==' ' ) 
			
											{
												pendiente_term++;
												color='btn-danger';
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
						}
						//Habilito boton si todo esta ok
						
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
                swal("Opps",data[0].MENSAJE, "warning");  
                }        
           }//data1
			}
		}).done(function() {
			UnloadImg();
		  });
		  
		//console.warn('foco')
		$("#canasta").focus();
		//console.warn('fin foco')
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
		  async    : true,
		  success  : function(data)
			{ 
               // console.log(data)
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
               // console.log(data)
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
          //  console.log(data)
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
                swal("Opps",data[0].MENSAJE, "warning");  
                }        
           }//data1
            
		}
	});
  } 
  function Listar_ubicacion_consolidacion(ob){
	var opt='';
	var almacen = $("#Almacen").val();
		$.ajax({
		  url: "../models/ConsolidadorWeb.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "Listar_ubicacion_consolidacion",
			  almacen      : $("#Almacen").val()
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){
			  //console.log(data.length)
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

  
  function recuperar_facturas(){
	var opt='';
 		$.ajax({
		  url: "../models/ConsolidadorWeb.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "recuperar_facturas",
			  ot      : $("#ot").val() ,
			  almacen      : $("#Almacen").val() ,
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){
			console.log(data)
			
			   
		  }
	  }); 
	  
  }

 
  async function recuperar_facturas_guardar() {
    try {
        const ot = $("#ot").val();
        const almacen = $("#Almacen").val();

        // Realizar la petición AJAX
        const response = await $.ajax({
            url: "../models/ConsolidadorWeb.php",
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
        for (const item of response) {
            const nfactura = item.NUM_FACTURA;

            // Llamar a las funciones asincrónicas con await
            await Guardar_Numero_Factura(ot, almacen, nfactura);
            await Usuario_empaca(nfactura);
        }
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
			  swal("Opps", "No hay ordenes pendientes!", "warning");  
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
                   // console.log(data)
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
						  swal('Oops','Esta OT no existe o ya fue separada','error');
					}else{
						  $("#codigo").val('');
						  $("#lista").html('');
						  swal('Oops','EL usuario tiene OT pendientes por finalizar','error');
					}
  }
}).responseText;
 }
else{
	swal('','Digite un numero de pedido','warning');
}
}
} 
	
function Seleccionar(ob){     
		   $(ob).addClass('ClassSeparar');
		   $("#CantSep").val(parseInt($("#CantSep").val())+1)	
		   $("#Faltantes").val(parseInt($("#Faltantes").val())-1);		 
	 
}

function Liberar_canastas(){

	$.ajax({     
		url      : "../models/ConsolidadorWeb.php",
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
				if(data[i].ESTADO==6){color='btn-danger';} else {color='btn-success';}
			  detalle+='<tr class="'+color+'">'+
						'<td>'+data[i].OT+'</td>'+
						'<td>'+data[i].CANASTA+'</td>'+									
 					 '</tr>'; 
 			}
			if(nautorizados==i){
				console.warn('TODAS LAS CANASTAS LEIDAS')

			}
			else{
				//console.warn('FALTAN CANASTAS POR LEER')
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
function AddPedido(ob,op){
	var num = $(ob).find('td').html();
    var cod = $("#codigo").val();
	if(cod=='' && num!=''){
	   swal({  title: "Esta seguro de cargar el pedido #"+num,   
			   text : "Despues de aceptar no podra reversar la operacion!",   
			   type : "warning", 		
			   confirmButtonColor: "#82ED81",   
			   cancelButtonColor: "#FFA3A4",
			   confirmButtonText: "Enviar!",   
			   cancelButtonText: "No Enviar",   
			   showLoaderOnConfirm: true,
			   showCancelButton: true,  
		  }).then((result) => {
		  if (result.value){
			  $("#codigo").val(num);
              $("#Menu_multipicking").removeClass("hidden");
              $("#Menu_separacion_material").removeClass("hidden");
			  cargar_productos(op);
              Carga_Canastas();
			  $("#ModalPendientes").modal('hide');
			  $("#ModalSinFin").modal('hide');
		  }else{
		  }
	   });
	}else{
	  swal('Error','Ya existe un pedido cargado!!.','error');
	}
}

async function processMessages(mensajes) {

	const ul = $("<ul>");

	for (const element of mensajes) {
	  
	  // Muestra el mensaje y espera la interacción del usuario
	  await showSwal(element);
	   nfactura = parseInt(element.TextoM.split(" ")[1], 10);
	   if(nfactura>0){
		await Guardar_Numero_Factura( $("#ot").val() ,$("#Almacen").val(),nfactura);
		await Usuario_empaca(nfactura);} 
	   else{
		
	   }
	  // Agrega elementos a la lista <ul>
	  const li = $("<li>").css("text-align", "left").text(element.TextoM);
	  ul.append(li);
	}

	// Muestra los mensajes después de procesarlos
	swal("Resumen", ul, "success");
	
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

  if (element.NumeroM === "311" && element.Id === "VF") {
	await swal({
	  title: "Perfecto",
	  text: "Se genero la factura numero " + parseInt(element.TextoM.split(" ")[1], 10),
	  icon: "success",
	});
  }
}

function llamarws()
{ 
	$("#btn_modal_facturar").prop("disabled", true);
 		if(pendientes_calles>0)
		{
		swal("ERROR","Aun existen ubicaciones pendientes de usuario consolidador o ubicaciones sin culminar su separacion. SE CANCELA LA FACTURACION", "error");
		//console.log("ERROR. Aun existen ubicaciones pendientes de usuario consolidador o ubicaciones sin culminar su separacion. SE CANCELA LA FACTURACION");	
		}
		if(pendientes>0)
		{
		swal("Opps","Aun existen "+pendientes+ " Canastas en proceso de picking.", "warning");			
 		}
		if(pendientes==0 && pendientes_calles==0){
 			$.ajax({     
				url      : "../models/WS-MULTIPICKING.php",
				global   : false,
				type     : "POST",
				data     : ({
					op          : "NUEVO",
					almacen     : $("#Almacen").val(),  
					numero      : $("#ot").val()  
				}),
				dataType : "json",
				async    : false	,
				beforeSend: function(){
				  LoadImg('Facturando la OT...');
			  },
				success  : function(data)
				  { 
					console.log(data);
					resp =data;
					NumeroOT = resp.NumeroOT;
					mensajes = resp.Mensajes;
					UnloadImg(); 
					
					// Inicia el proceso de procesamiento de mensajes
					processMessages(mensajes);
				},
			}).fail(function (err) {
			  console.log(err);
			});
		}
		else
		{
		swal("Opps","Aun existen Ubicaciones sin terminar.", "error");			
		//console.log("Aun existen Ubicaciones sin terminar.");	
		}
		$("#btn_modal_facturar").prop("disabled", false);
	}
	async function Usuario_empaca(nfactura) {
		try {
		  const { value: confirmResult } = await swal({
			title: 'Esta factura no está siendo empacada.',
			text: "¿Deseas asignarla a un empacador?",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Aceptar',
			cancelButtonText: "Cancelar"
		  });
	  
		  if (confirmResult) {
			const lempacador=Listar_empacadores(1);
			const empacadorResult = await swal({
			  title: 'Seleccione el empacador.',
			  html: '<select id="listempacador" class="form-control input-sm">'+lempacador+'</select>',
			  type: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Continuar',
			  cancelButtonText: "Cancelar",
			  focusConfirm: false,
			  onOpen: function () {
				$('.select2').select2({
				  minimumResultsForSearch: 15,
				  width: '100%',
				  placeholder: "Seleccione",
				  language: "es"
				});
			  },
			});
	  
			if (empacadorResult.value) {
			  // El usuario seleccionó un empacador, maneja la selección aquí
			  const selectedEmpacadorId = $('#listempacador').val();
 			  
			  // ... Haz algo con el ID del empacador seleccionado
			  Asignar_empacador(selectedEmpacadorId,nfactura);
			   $('#canasta').val('');

			} else {
			  // El usuario canceló la selección del empacador
			  $('#canasta').val('');
			  $("#ot").val('');
			  $("#calle_consolidado").val('');
			}
		  } else {
			$('#canasta').val('');
			$("#ot").val('');
			$("#calle_consolidado").val('');
		  }
		} catch (error) {
		  // Maneja cualquier error que ocurra durante los diálogos swal
		  console.error(error);
		}
	  }