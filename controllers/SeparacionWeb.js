$(function(){
	Limpiar();
	Almacenes();
	$("#Bodega").change(function(){CargarUsuarios();Almacenes();});
	$("#codigo").on("keyup",function(ob){
        tecla = (document.all) ? ob.keyCode : ob.which;
		if(tecla==13){ 
			cargar_productos(0);	
		 }
	});
});

function Almacenes(){
  var bod = $("#Oficina").val();
  var opt = '';
  switch(bod){
	 case '1100':{opt = '<option value="D01">Alm. Monteria</option><option value="D02">Alm. Monteria LAF</option>';}break;
	 case '1200':{opt = '<option value="C01">Alm. Cartagena</option><option value="C02">Alm. Cartagena LAF</option>';}break;
	 case '2100':{opt = '<option value="M01">Alm. Medellin</option><option value="M02">Alm. Medellin LAF</option>';}break;
	 case '2200':{opt = '<option value="B01">Alm. Bogota</option><option value="B02">Alm. Bogota LAF</option>';}break;
	 case '2300':{opt = '<option value="L01">Alm. Cali</option><option value="L02">Alm. Cali LAF</option>';}break;
	 case '2400':{opt = '<option value="R01">Alm. Barranquilla</option><option value="R02">Alm. Barranquilla LAF</option>';}break;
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
		success: function(data){ console.log(data)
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
				 num : $("#codigo").val(),
				 usu : $("#usuario").val(),
				 alm : $("#Almacen").val(),
				 opc : opc
				}),
				dataType: "json",
				async:false,
				success: function(data){//alert(data);return false;
						if(data!=1 && data!=2){ 
						var cont = 0;
						var notas = '';
						var detalle = '';
						for(var i=0; i<=data.length-1; i++){
						  detalle+='<tr onCLick="Seleccionar(this)">'+
									'<td>'+data[i].PROCE+'</td>'+
									'<td>'+data[i].CANT+'</td>'+
									'<td>'+data[i].MATERIAL+'</td>'+
									'<td>'+data[i].LOTE+'</td>'+
									'<td>'+data[i].TDESTI+'</td>'+
									'<td>'+data[i].DESTI+'</td>'+
									'<td>'+data[i].TPROCE+'</td>'+
								 '</tr>';
						  cont++;
						  notas = data[i].NOTAS;
						}
						var tabla = '<table width="100%" class="grilla">'+
						             '<thead>'+
									  '<tr>'+
									    '<th colspan="7"><textarea class="form-control" rows="1" disabled readonly>'+notas+'</textarea></th>'+
									  '</tr>'+
									  '<tr>'+
									   '<th>Procede</th>'+
									   '<th>Cant.</th>'+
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
function Stop(){
	//alert($("#usuario").val());
		swal({
         title : "Realmente desea finalizar la separacion de este pedido",   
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
					url: "../models/SeparacionWeb.php",
					global: false,
					type: "POST",
					data : ({ 
					op: "finalizar",
					cod:$("#codigo").val(),
					}),
					dataType: "html",
					async:true,
					success: function(data){	
							$("#codigo").val('');
							$("#codigo").attr('disabled',false);
							$("#usuario").attr('disabled',false);
							$("#lista").html('');
							$("#Alternos").html('');
							$("#cargar").show('slow');
							$("#finalizar").hide('slow');
							stop_crono();
							$("#tiempo").val('00:00:00');
							$("#CantProd").val(0);
							$("#CantSep").val(0);
							$("#Faltantes").val(0);
							$("#salir").show();
						}
				   });
	  }else{
		  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
	  }
	});
}
	
function Seleccionar(ob){     
	 if($(ob).hasClass('ClassSeparar')){
		  swal({title: "Esta seguro de quitar la seleccion?",   
			    text : "Despues de aceptar no podra reversar la operacion!",   
			    type : "warning", 		
			    confirmButtonColor: "#82ED81",   
			    cancelButtonColor: "#FFA3A4",
			    confirmButtonText: "Enviar!",   
			    cancelButtonText: "No Enviar",   
			    showLoaderOnConfirm: true,
			    showCancelButton: true,  
		  }).then((result) => {
		  if(result.value){
			  $(ob).removeClass('ClassSeparar');
			  $(ob).addClass('ClassQuitarSeparar');
			  $("#CantSep").val(parseInt($("#CantSep").val())-1)	
			  $("#Faltantes").val(parseInt($("#Faltantes").val())+1);
		  }else{
		  }
	   });
	 }
	 else{
		   $(ob).removeClass('ClassQuitarSeparar');
		   $(ob).addClass('ClassSeparar');
		   $("#CantSep").val(parseInt($("#CantSep").val())+1)	
		   $("#Faltantes").val(parseInt($("#Faltantes").val())-1);		 
	}
}

function BuscarPedidos(){
	$.ajax({
		url: "../models/SeparacionWeb.php",
		global: false,
		type: "POST",
		data : ({ 
			op  : "BuscarPedidos",
			All : 0,
			alm : $("#Almacen").val()
		}),
		dataType: "json",
		async:true,
		success: function(data){
			if(data!='' && data!=null){
				var table='<table width="100%" class="grilla">'+
						   '<tbody>';
				for(var i=0; i<=data.length-1; i++){
					table+='<tr onCLick="AddPedido(this,0)">'+
							 '<td>'+data[i].NUMERO_OT+'</td>'+
							 '<td>'+data[i].HORA_CREACION+'</td>'+
							 '<td>'+data[i].CIUDAD+'</td>'+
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
			op  : "BuscarSinFin",
			usu : $("#usuario").val()
		}),
		dataType: "json",
		async:true,
		success: function(data){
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
			  cargar_productos(op);
			  $("#ModalPendientes").modal('hide');
			  $("#ModalSinFin").modal('hide');
		  }else{
		      //$("#ModalPendientes").modal('hide');
			  //$("#ModalSinFin").modal('hide');
		  }
	   });
	}else{
	  swal('Error','Ya existe un pedido cargado!!.','error');
	}
}
/***********************************************CRONOMETRO**********************************************************************/
var hora = "0";
var minuto = "00";
var segundo = "0";
var crono;
function cronometro(){
	if ((minuto < 10) && (minuto != "00")){
	  bajamin = "0" + minuto
	 }else {
	  bajamin = minuto
	 }
	bajasec = (segundo < 10) ? segundo = "0" + segundo : segundo
	$("#tiempo").val(hora + ":" + bajamin + ":" + bajasec);
	
	if (segundo < 59){
	 segundo++
	}else{
		segundo = "0"
		minuto++
		  if (minuto > 59) {
				minuto = "00"
				hora++
		   }
	}
	crono = window.setTimeout("cronometro()",1000)
}
function stop_crono() {
	clearTimeout(crono);
	hora = "0";
	minuto = "00";
	segundo = "0";
}

/***********************************************CRONOMETRO**********************************************************************/