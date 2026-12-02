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

	Limpiar();
	Almacenes();
	$("#Bodega").change(function(){CargarUsuarios();Almacenes();});
	$("#codigo").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			cargar_productos(0);	
		 }
	});
	$("#Nueva_canasta").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			AddCanasta($("#Nueva_canasta").val());	
		 }
	});
	$("#Eliminar_canastai").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			EliminaCanasta($("#Eliminar_canastai").val());	
		 }
	});
	$("#Banda_canastai").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){  
			EnviarCanastaConsolidador($("#Banda_canastai").val());	
		 }
	});

	
	$("#material").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			AddMaterial();	
		 }
	});
	$("#ubicacion").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			$("#material").focus();
		 }
	});
	$("#ubicacion").focusout(function() {
   		validar_ubicacion();
  })
    /*OCULTO MENU SEPARACION MULTIPICKING*/
    $("#Menu_multipicking").addClass("hidden");
 	$("#btnstop").hide();
});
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

   function AbrirModalElimCanasta(){
	$("#ModalElimCanasta").modal('show');
	setTimeout(function() { $('#Eliminar_canastai').focus() }, 300);      
	//$("#Nueva_canasta").focus();
   }
   function AbrirModalBandaCanasta(){
		  $("#ModalBandaCanasta").modal('show');
		  setTimeout(function() { $('#Banda_canastai').focus() }, 300);      
 		 }
function Carga_Canastas()
{
var estado='';
$.ajax({     
		  url      : "../models/NuevaSeparacionWeb.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
              op     :"Carga_Canastas",
              ot     :$("#codigo").val(),
              id_usr :$("#usuario").val(),
			  almacen : $("#Almacen").val(),
              calle  :$("#Calle").val()      
          }),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ //alert(data); return false;
			  if(data.length>0){
				
				$("#Calles_en_operacion").val(data[0].CALLE); 
                $("#calles_separadas").html('USUARIO:'+data[0].LOGIN+' - SEPARANDO LAS CALLES:'+data[0].CALLE); 
			     op = '';
			     for(var i=0;i<data.length;i++){
					 var d=data[i];
                     if(d.ESTADO=='1'){
                         estado='EN SEPARA';
                     } 
					 if(d.ESTADO=='2' && d.CALLE_CONSOLIDADO==0 ){
						  estado='EN BANDA';
					  }
					  if(d.ESTADO=='2' && d.CALLE_CONSOLIDADO!=0 ){
						   estado='CONSOLIDADA';
					   }
				    op+='<option value="'+d.CANASTA+'">'+d.CANASTA+' * '+estado+'</option>';
				 }
				 $("#lista_canastas").html(op);
 			  }
			   else
			   {
				$("#lista_canastas").html('');;
			   } 
			}
		});
}
function AddMaterial(){
 
    //validar que exista una canasta en el modulo cargada antes de agregar un producto 
	var concatValor = '';
	var palabra = "EN SEPARA";//EN SEPARACION
 	$("#lista_canastas option").each(function(){
	   if ($(this).val() != "" ){        
		concatValor += $(this).text();
	   }
	});
 	var index = concatValor.indexOf(palabra);
 	if(index >= 0) {
		if($("#ubicacion").val()!='') {

    //validar que los datos se esten enviando 
    var material,id_usr,almacen,calle,cantidad,ot;
    material    =   $("#material").val();
    id_usr      =   $("#usuario").val();
    almacen     =   $("#Almacen").val();
    calle       =   $("#Calle").val();
    cantidad    =   $("#cantidad").val();
    ot          =   $("#codigo").val();
    ubicacion   =   $("#ubicacion").val();
	if(ubicacion=='INGRESO' || ubicacion=='OBSEQ' || ubicacion=='DEVOLUCION' || ubicacion=='TRANSITO' )
				{ubicacion_real=ubicacion}
	else
	if(ubicacion.substr(0,3)=='OBS' || ubicacion.substr(0,3)=='CUA' || ubicacion.substr(0,3)=='TRA'   )
				{
 					ubicacion_real=ubicacion.substr(0,3)+'-'+ubicacion.substr(3,3)}
				else
				{ubicacion_real=ubicacion.substr(0,3)+'-'+ubicacion.substr(3,3)+'-'+ubicacion.substr(6,3)}
	ubicacion   =   ubicacion_real;

	$.ajax({
		url: "../models/NuevaSeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op           : "AddMaterial",
			material     : material,
			id_usr       : id_usr,
			almacen      : almacen,
			calle        : calle,
			can_separada : cantidad,
			ubicacion    : ubicacion,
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
						var tot = 0;
						var sep = 0;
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
						  tot+=parseInt(data[i].CANT);
						  sep+=parseInt(data[i].CANTS);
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
						ion.sound.play("beep"); 
						$("#CantProd").val(tot);
						$("#CantSep").val(sep);
						$("#Faltantes").val(tot-sep);
						
                }                   
                else if(data[0].TIPO=='ERROR'){
                $('#material').val('');
                swal("Opps",data[0].MENSAJE, "warning"); 
				ion.sound.play("error");  
                }        
           }//data1
            
		}
	});
		}
		else
		{	ion.sound.play("error");
			swal("ERROR","Debes asignar una ubicacion antes de continuar la separacion de Materiales.", "error").then(function() {
				swal.close();
				$('#material').val(''); 
			    $('#ubicacion').focus();  
			
		}); 
			
		}
	}
	else
	{
		ion.sound.play("error"); 
		swal("ERROR","Debes agregar una canasta Y ESTA DEBE ESTAR EN PROCESO DE SEPARACION para continuar.", "error").then(function() {
			swal.close();
			$("#material").val('');
			AbrirModalAddCanasta(); 
		
	}); 
		
	}
  }
  function AddCanasta(cod_canasta){
	  $.ajax({
		  url: "../models/NuevaSeparacionWeb.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "AddCanasta",
			  cod_canasta  : cod_canasta,
			  id_usr       : $("#usuario").val(),
			  calle        : $("#Calle").val(),
			  almacen      : $("#Almacen").val(),
			  ot           : $("#codigo").val()
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){
			  if(data[0].TIPO=='CORRECTO'){
			  $("#ModalAddCanasta").modal('hide');
			  $("#Nueva_canasta").val(''); 
			  $('#ubicacion').focus(); 
			  ion.sound.play("beep");
			  $("#Calles_en_operacion").val(data[0].CALLE); 
			  $("#calles_separadas").html('USUARIO:'+data[0].LOGIN+' - SEPARANDO LAS CALLES:'+data[0].CALLE); 
			  
			  }
			  else if(data[0].TIPO=='ERROR'){
			  swal("Opps",data[0].MENSAJE, "warning");  
			  $("#ModalAddCanasta").modal('hide');
			  $("#Nueva_canasta").val('')   
			  ion.sound.play("error");  
			  }
			  Carga_Canastas();
			  
		  }
	  });
	} 
	
	function Limpiar_ubicacion(){
		$("#ubicacion").val(''); 
		$("#ubicacion").focus();
	  } 
	function EnviarCanastaConsolidador(cod_ecanasta){
		
		$.ajax({
			url: "../models/NuevaSeparacionWeb.php",
			global: false,
			type: "POST",
			data : ({ 
				op           : "EnviarCanastaConsolidador",
				cod_canasta  : $("#Banda_canastai").val(),
				id_usr       : $("#usuario").val(),
				calle        : $("#Calle").val(),
			    almacen      : $("#Almacen").val(),
				ot           : $("#codigo").val()
			}),
			dataType: "json",
			async:false,
			success: function(data){
				 //alert(data)
				if(data[0].TIPO=='CORRECTO'){
				$("#ModalBandaCanasta").modal('hide');
				$("#Banda_canastai").val('');
				ion.sound.play("beep");    
				}
				else if(data[0].TIPO=='ERROR'){
				swal("Opps",data[0].MENSAJE, "warning"); 
				$("#Banda_canastai").val('');   
				ion.sound.play("error");   
				}
				Carga_Canastas();
			}
		});
	  } 
		
		function validar_ubicacion(){
			//console.log('VALIDAR SI UBICACION EXISTE EN OT');
			if($('#ubicacion').val()==''){

			}
			else
			{
				var ubicacion = $("#ubicacion").val().replace("-", "");
				
				var ubicacion_real='';
				console.log(ubicacion)

				if(ubicacion=='INGRESO' ||   ubicacion=='DEVOLUCION'||   ubicacion=='OBSEQ01' )
				{
					//CUANDO CREAN UNA UBICACION DE NOMBRE GRANDE NO SE PUEDE AGREGAR NADA A SU DERECHA
					//ubicacion_real=ubicacion.substr(0,3)
					ubicacion_real=ubicacion
					console.log(ubicacion_real)
				}
				else
				if(ubicacion.substr(0,3)=='OBS' || ubicacion.substr(0,3)=='CUA'   )
				{	ubicacion_real=ubicacion.substr(0,3)+'-'+ubicacion.substr(3,3)

					console.log(ubicacion_real)
				}
				else
				{
					ubicacion_real=ubicacion.substr(0,3)+'-'+ubicacion.substr(3,3)+'-'+ubicacion.substr(6,3)
					console.log(ubicacion_real)
}
console.log(ubicacion_real)

			 $.ajax({
				url: "../models/NuevaSeparacionWeb.php",
				global: false,
				type: "POST",
				data : ({ 
					op           : "Validar_ubicacion",
					ubicacion    : ubicacion_real,
					id_usr       : $("#usuario").val(), 
					ot           : $("#codigo").val()
				}),
				dataType: "json",
				async:false,
				success: function(data){
					  console.log(ubicacion_real)
					if(data[0].pendiente_en_ubicacion>0){
					    ion.sound.play("beep"); 
						/*swal("Bien", "Ubicacion con materiales pendientes, continuamos escaneando, los materiales de esta ubicacion.", "success").then(function() {
							//swal.close();
							
					}); */
					$('#material').focus();	   
					}
					else  {
				    ion.sound.play("error");   
					swal("Opps","No se puede cargar esa ubicacion ya que no contiene materiales pendientes o no existe en la OT cargada por el usuario.", "error").then(function() {
						swal.close();
						$('#ubicacion').val('');   
					    $('#ubicacion').focus();   ;
				});   
					}
 				}
			}); 
		  }
		}
	function EliminaCanasta(cod_ecanasta){
		
		$.ajax({
			url: "../models/NuevaSeparacionWeb.php",
			global: false,
			type: "POST",
			data : ({ 
				op           : "EliminaCanasta",
				cod_canasta  : $("#Eliminar_canastai").val(),
				id_usr       : $("#usuario").val(),
				calle        : $("#Calle").val(),
			 	almacen      : $("#Almacen").val(),
				ot           : $("#codigo").val()
			}),
			dataType: "json",
			async:false,
			success: function(data){
				//console.log($(cod_ecanasta+' '+$("#usuario").val()+' '+$("#Calle").val()+' '+$("#codigo").val()))
				//alert(data)
				if(data[0].TIPO=='CORRECTO'){
				$("#ModalElimCanasta").modal('hide');
				$("#Eliminar_canastai").val(''); 
				ion.sound.play("beep");   
				}
				else if(data[0].TIPO=='ERROR'){
				swal("Opps",data[0].MENSAJE, "warning"); 
				$("#Eliminar_canastai").val('');   
				ion.sound.play("error");   
				}
				Carga_Canastas();
			}
		});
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
	$("#CodBarras").val('');
	$("#listaAlt").html(''); 
	$("#CantProd").val(0);
	$("#CantSep").val(0);
	$("#finalizar").hide();
	$("#CantProd").attr('disabled',false);
	$("#CantSep").attr('disabled',false); 
	$("#codigo").attr('disabled',false);
	$("#usuario").attr('disabled',false);
	/*$("#Faltantes").val(0);	*/
}
function Play(){
	$.ajax({
		url: "../models/NuevaSeparacionWeb.php",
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
	 var calle_asignada='';
	  if($("#Calle_asignada").val()!='')
	  {calle_asignada=$("#Calle_asignada").val();} else {calle_asignada=$("#Calle").val();}
	  console.log(calle_asignada+'ASIGNADA')
  if($("#idUsuario").html()!=''){
	if($("#codigo").val()!=''){
		    $.ajax({
				url: "../models/NuevaSeparacionWeb.php",
				global: false,
				type: "POST",
				data : ({ 
				 op  : "productos",
				 ot  : $("#codigo").val(),
				 usu : $("#usuario").val(),
				 alm : $("#Almacen").val(),
				 calle : calle_asignada
				}),
				dataType: "json",
				async:false,
				beforeSend: function(){
				  LoadImg('Cargando...');
			  },
				success  : function(data)
				  {    
					  UnloadImg();
                   //alert($("#codigo").val()+ ' '+$("#usuario").val()+ ' '+$("#Almacen").val()+ ' '+$("#Calle").val()); 
                    //console.log(data)
						if(data!=1 && data!=2){ 
							var cont = 0;
							var tot = 0;
							var sep = 0;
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
								 tot+=parseInt(data[i].CANT);
								 sep+=parseInt(data[i].CANTS);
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
						$("#CantProd").val(tot);
						$("#CantSep").val(sep);
						$("#Faltantes").val(tot-sep);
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
function Stop(){
	if($("#Faltantes").val() > 0){
		swal({
		   title : "Existen productos pendientes en la OT, deseas finalizar lasepracion y dejarlos en faltantes?",   
		   text  : "",   
		   type  : "warning",   
		   showCancelButton: true,   
		   confirmButtonColor: "#82ED81",   
		   cancelButtonColor: "#FFA3A4",
		   confirmButtonText: "Aceptar",   
		   cancelButtonText : "Cancelar",   
		   closeOnConfirm: true,   
		   closeOnCancel: false
	  }).then((result) => {
	   if (result.value) { 


//validar que exista una canasta en el modulo cargada antes de agregar un producto 
var concatValor = '';
var palabra = "EN SEPARA";//EN SEPARACION

$("#lista_canastas option").each(function(){
   if ($(this).val() != "" ){        
	concatValor += $(this).text();
   }
});
var index = concatValor.indexOf(palabra);

if(index < 0) {
	if($("#lista_canastas option").val()){
	
		var mensaje;
		swal({
		 title : "Realmente desea finalizar la separacion de la OT  "+$("#codigo").val()+" en la calle "+$("#Calles_en_operacion").val(),   
		 text  : "Despues de aceptar no podra reversar la operacion!",   
		 type  : "warning",   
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
					url: "../models/NuevaSeparacionWeb.php",
					global: false,
					type: "POST",
					data : ({ 
					op: "finalizar",
					ot:$("#codigo").val(),
					Calle:$("#Calle").val(), 
					usu:$("#usuario").val(),
					alm:$("#Almacen").val()
					}),
					dataType: "json",
					async:true,
					beforeSend: function(){
					  LoadImg('Finalizando separacion...');
				  },
					success  : function(data)
					  {    console.log(data);
						  UnloadImg();	
						
							$("#codigo").val('');
							$("#codigo").attr('disabled',false);
							$("#usuario").attr('disabled',false);
							$("#lista").html('');
							$("#Alternos").html('');
							$("#cargar").show('slow');
							$("#finalizar").hide('slow'); 
							$("#CantProd").val(0);
							$("#CantSep").val(0);
							$("#Faltantes").val(0);
							$("#Menu_multipicking").addClass("hidden");
							$("#lista_canastas").html('')
							$("#salir").show();
						if(data.status){
							swal("Perfecto",data.msj, "success"); 
						}else{
							swal("Error",data.msj, "error"); 
						}
							  
						}
				   });
	  }else{
		  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
	  }
	});	
	}
	else{
swal("Cancelado", "Para finalizar el mulpicking debe existir al menos una canasta pistoleada!", "error");  
	}
}
else
{
swal("Cancelado", "Para finalizar el mulpicking todas las canastas utilizadas en esta separacion deben ser enviadas a banda o entregadas a mesa de consolidacion,La operacion ha sido cancelada!", "error");  
}
	}else{
		   swal("Cancelado", "La operacion ha sido cancelada!", "error");  
	   }
	 });	
	}
else
if($("#Faltantes").val() == 0){
//validar que exista una canasta en el modulo cargada antes de agregar un producto 
var concatValor = '';
var palabra = "EN SEPARA";//EN SEPARACION

$("#lista_canastas option").each(function(){
if ($(this).val() != "" ){        
concatValor += $(this).text();
}
});
var index = concatValor.indexOf(palabra);

if(index < 0) {
if($("#lista_canastas option").val()){

	var mensaje;
	swal({
	 title : "Realmente desea finalizar la separacion de la OT  "+$("#codigo").val()+" en la calle "+$("#Calles_en_operacion").val(),   
	 text  : "Despues de aceptar no podra reversar la operacion!",   
	 type  : "warning",   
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
				url: "../models/NuevaSeparacionWeb.php",
				global: false,
				type: "POST",
				data : ({ 
				op: "finalizar",
				ot:$("#codigo").val(),
				Calle:$("#Calle").val(), 
				usu:$("#usuario").val(),
				alm:$("#Almacen").val()
				}),
				dataType: "json",
				async:true,
				beforeSend: function(){
				  LoadImg('Finalizando separacion...');
			  },
				success  : function(data)
				  {    console.log(data);
					  UnloadImg();	
					
						$("#codigo").val('');
						$("#codigo").attr('disabled',false);
						$("#usuario").attr('disabled',false);
						$("#lista").html('');
						$("#Alternos").html('');
						$("#cargar").show('slow');
						$("#finalizar").hide('slow'); 
						$("#CantProd").val(0);
						$("#CantSep").val(0);
						$("#Faltantes").val(0);
						$("#Menu_multipicking").addClass("hidden");
						$("#lista_canastas").html('')
						$("#salir").show();
					if(data.status){
						swal("Perfecto",data.msj, "success"); 
					}else{
						swal("Error",data.msj, "error"); 
					}
						  
					}
			   });
  }else{
	  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
  }
});	
}
else{
swal("Cancelado", "Para finalizar el mulpicking debe existir al menos una canasta pistoleada!", "error");  
}
}
else
{
swal("Cancelado", "Para finalizar el mulpicking todas las canastas utilizadas en esta separacion deben ser enviadas a banda o entregadas a mesa de consolidacion,La operacion ha sido cancelada!", "error");  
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
	var calles = $("#Calle").val().split(',') ;
	var calle_contruido;
	calles.forEach(function(elemento, indice, array) {
		//console.log(elemento);
		if(indice==0){
			calle_contruido="'"+elemento+"'";
		}
		else{
			calle_contruido+=",'"+elemento+"'";
		}
	})  

	$.ajax({
		url: "../models/NuevaSeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op  : "BuscarPedidos",
			All : 0,
			alm : $("#Almacen").val(),
            Calle : calle_contruido
		}),
		dataType: "json",
		async:true,
		beforeSend: function(){
		  LoadImg('Cargando OT nuevas...');
	  },
		success  : function(data)
		  {    console.log(data)
			  UnloadImg();
			//console.log(data)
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
							 '<td></td>'+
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
	var calles = $("#Calle").val().split(',') ;
	var calle_contruido;
	calles.forEach(function(elemento, indice, array) {
		//console.log(elemento);
		if(indice==0){
			calle_contruido="'"+elemento+"'";
		}
		else{
			calle_contruido+=",'"+elemento+"'";
		}
	})  

	$.ajax({
		url: "../models/NuevaSeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op    : "BuscarSinFin",
			usu   : $("#usuario").val(),
			alm : $("#Almacen").val(),
			calle : calle_contruido
		}),
		dataType: "json", 
		async:true,
		success: function(data){
           // console.log(data)
		   if(data!='' && data!=null){
				var table='<table width="100%" border="0" class="form">'+
						   '<tbody>';
				for(var i=0; i<=data.length-1; i++){
					table+='<tr onCLick="AddPedido(this,1)">'+
							 '<td>'+data[i].NUMERO_OT+'</td>'+
							 '<td>'+data[i].FECHA_CREACION+'</td>'+
							 '<td>'+data[i].HORA_CREACION+'</td>'+
							 '<td class="hide">'+data[i].UBICACION_ASIGNADA+'</td>'+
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

function BuscarSinFin2(){
	var calles = $("#Calle").val().split(',') ;
	var calle_contruido;
	var temp='';
	calles.forEach(function(elemento, indice, array) {
		//console.log(elemento);
		if(indice==0){
			calle_contruido="'"+elemento+"'";
		}
		else{
			calle_contruido+=",'"+elemento+"'";
		}
	})  

	$.ajax({
		url: "../models/NuevaSeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op    : "BuscarSinFin",
			usu   : $("#usuario").val(),
			alm : $("#Almacen").val(),
			calle : calle_contruido
		}),
		dataType: "json", 
		async:false,
		success: function(data){
           // console.log(data)
		   if(data.length>0){ 
				for(var i=0; i<data.length; i++){
					temp=data[i].NUMERO_OT;
				}
				 
		    }else{
			    temp=0;
			}  
		 
		}

	
	}).fail(function(data){ console.error(data);});


	return temp;
}
function AddPedido(ob,op){
	var temp =BuscarSinFin2();
	var num = $.trim($(ob).find('td').eq(0).html());  // Columna 1 (NUMERO_OT)
    var ubicacion_asignada = $.trim($(ob).find('td').eq(3).html()); 
	console.log(ubicacion_asignada+'---')  
	 var cod = $.trim($("#codigo").val());
	var sw=true;
	//console.log(temp+' '+num);
	if(temp!='0' && temp!=num){

		sw=false;
	} 
	if(cod=='' && num!='' && sw){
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
			$("#Calle_asignada").val(ubicacion_asignada);
			
              $("#Menu_multipicking").removeClass("hidden");
			  cargar_productos(op);
              Carga_Canastas();
			  $("#ModalPendientes").modal('hide');
			  $("#ModalSinFin").modal('hide');
			  $("#btnstop").show();
		  }else{
		      //$("#ModalPendientes").modal('hide');
			  //$("#ModalSinFin").modal('hide');
		  }
	   });
	}else{
	  swal('Error','Ya existe una OT cargada, por favor terminala!!.','error');
	}
} 