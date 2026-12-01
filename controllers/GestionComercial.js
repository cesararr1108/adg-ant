var datos = new Array();
function bs_input_file() {
	$(".input-file").before(
		function() {
			if ( ! $(this).prev().hasClass('input-ghost') ) {
				var element = $("<input type='file' id='filename' class='input-ghost' style='visibility:hidden; height:0'>");
				element.attr("name",$(this).attr("name"));
				element.change(function(){
					element.next(element).find('input').val((element.val()).split('\\').pop());
				});
				$(this).find("button.btn-choose").click(function(){
					element.click();
				});
				$(this).find("button.btn-reset").click(function(){
					element.val(null);
					$(this).parents(".input-file").find('input').val('');
					$("#DatosImportados").html('');
				});
				$(this).find('input').css("cursor","pointer");
				$(this).find('input').mousedown(function() {
					$(this).parents('.input-file').prev().click();
					return false;
				});
				return element;
			}
		}
	);
}
 
function BuscarProgramados_gerencia(){  
   $.ajax({
				 url : "../models/GestionComercial.php",
				 global: false,
				 type: "POST", 
				 data : ({ 
					op : 'BuscarProgramados_gerencia',
					id : $.trim($("#comerciales").val()),
 					tipo    : $("#BsTipo").val(),
					estado  : $("#BsEstado").val(),
					fhi     : $("#BsfhIni").val(),
					fhf     : $("#BsfhFin").val()
				 }),
				 dataType: "json",
				 async:false,
				 success: function(data){ 
					 console.log(data)
				   if(data!='' && data!=null){
					   tabla = '<table class="table" id="Tabla_gerencia" align="center" width="100%">'+
								  '<thead>'+
									'<tr>'+
									 '<th style = "display:none">ID</th>'+
									 '<th>TIPO PROGRAMACION</th>'+
									 '<th>FECHA PROG.</th>'+
									 '<th>FECHA A REALIZAR</th>'+
									 '<th>FUNCION</th>'+
									 '<th>GESTION</th>'+
									 '<th>ESTADO</th>'+
									'</tr>'+
								  '</thead>'+
								  '<tbody>';
						 // FECHA_PROG	FECHA_GESTION	ID_FUNCION	ID	FUNCION
					   	var estado='';

						 for(var i=0; i<=data.length-1; i++){
							 if (data[i].ESTADO=='1'){
								 estado='<span style="color:green;  font-size:40px;" class="glyphicon glyphicon-ok" aria-hidden="true"></span>';
							 } else {estado='<span style="color:gray; font-size:40px;" class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>';}
							 tabla+='<tr >'+
									  '<td style = "display:none">'+data[i].ID+'</td>'+
									  '<td>'+data[i].TIPO+'</td>'+
									  '<td>'+data[i].FECHA_PROG+'</td>'+
									  '<td>'+data[i].FECHA_GESTION+'</td>'+
									  '<td>'+data[i].FUNCION+'</td>'+
									  '<td align="center">'+
									    '<button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#ModalGestion1" onClick="VerGestiones('+data[i].ID_FUNCION+','+data[i].ID+')">'+
							              '<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>'+
							            '</button>'+
									  '</td>'+									 
								      '<td  align="center">'+estado+'</td>'+
									'</tr>';
							 
						 }
						 tabla+='</tbody></table>';
						 $("#BuscarProgramados_gerencia").html(tabla);

				   }
					 else 
						 tabla+='</h1>NO SE ENCONTRO INFORMACION</h1>';
						 $("#BuscarProgramados_gerencia").html(tabla);
						 
				 }
			 }).fail(function(data){
				console.error(data);
			 });
}
function CargarGerentes(){ 
  	$.ajax({     
		  url      : "../models/GestionComercial.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"Gerentes_area"}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
			{ //alert(data); return false;
			  if(data.length>0){
        
			     op = '<option value="0">TODOS LOS EJECUTIVOS</option>';
			     for(var i=0;i<data.length;i++){
					 var d=data[i];
				    op+='<option value="'+d.id_user+'">'+d.nombres+'</option>';
				 }
				 $("#comerciales").html(op);
				 $("#comerciales2").html(op);
			  }//data.length
			}
		});
	
}
function Guardar(){
  	
  var Tipo = $("#TipoProg").val();
  if($("#fecha").val()!=''){
	if(Tipo == "S"){
	//alert($("#fecha").val());
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op 		: 'Guardar',
			id 		: $("#IdUsuario").val(),
			tipo    : $("#Tipo").val(),
			fh 		: $("#fecha").val(),
			fn 		: $("#Funcion").val(),
			of 		: $("#Oficina").val()	
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
			 console.log(data)
		   if(data>0){
		     swal('Excelente','Funcion programada con éxito.','success');
		   }else{
		     swal('Oops','Algo salio mal, verifica e intenta nuevamente.','error');
		   }		   
		 }
	 }).fail(function(data){
	    console.error(data);
	 }); 
    
  }else{
	  if($("#DatosImportados").html()!=''){
		  $("#tDetalle tr:gt(0)").each(function(index,element){
			  var ob = $(this);
			  var fn  = $.trim($(this).find("td").eq(0).html());
			  var fh  = $.trim($(this).find("td").eq(2).html());
			  $.ajax({
				 url : "../models/GestionComercial.php",
				 global: false,
				 type: "POST", 
				 data : ({ 
					op : 'Guardar',
					id : $("#IdUsuario").val(),
					fh : fh,
					fn : fn,
					of : $("#Oficina").val()	
				 }),
				 dataType: "html",
				 async:false,
				 success: function(data){ 
				   if(data != 0){			
					  ob.addClass("alert-success");
				   }else{
					  ob.addClass("alert-danger");
				   }		   
				 }
			 }).fail(function(data){
				console.error(data);
			 });
		  });
	  }else{
	    swal('Oops','No hay nada que guardar.','warning');
	  }
  }
 }
	else
	{
		swal('Oops','Debes colocar la fecha de la programacion para guardar el evento.','warning');
	}
}
function Suma_puntos(){
	var p1  =$("#p1").val(); 
	var p2  =$("#p2").val(); 
	var p3  =$("#p3").val(); 
	var p4  =$("#p4").val(); 
	var p5  =$("#p5").val(); 
	var p6  =$("#p6").val(); 
	var p7  =$("#p7").val(); 
	var p8  =$("#p8").val(); 
	var p9  =$("#p9").val(); 
	var p10 =$("#p10").val(); 
	var p11 =$("#p11").val(); 
	var p12 =$("#p12").val(); 
	var p13 =$("#p13").val(); 
	var p14 =$("#p14").val(); 
	var p15 =$("#p15").val(); 
	var p16 =$("#p16").val(); 
	var p17 =$("#p17").val(); 
	var p18 =$("#p18").val(); 
	var p19 =$("#p19").val(); 
	  suma =0;
	console.log('suma');
	suma= parseInt(p1)+ parseInt(p2)+ parseInt(p3)+ parseInt(p4)+ parseInt(p5)+ parseInt(p6)+ parseInt(p7)+ parseInt(p8)+ parseInt(p9)+ parseInt(p10)+ parseInt(p11)+ parseInt(p12)+ parseInt(p13)+ parseInt(p14)+ parseInt(p15)+ parseInt(p16)+ parseInt(p17)+ parseInt(p18)+ parseInt(p19);
	console.log(suma);
	suma = (parseInt(suma)/19);
	suma = (Math.round(suma * 100) / 100);
	console.log(suma);
	 if(isNaN(suma)){suma='';}
	$("#suma").val(suma);
}
function Validar_programacion(){
	var fecha_hoy=$("#Fecha_hoy").val();
	var fecha_pro=$("#fecha").val();
	var tipo_pro=$("#Tipo").val(); 
	var fh = fecha_hoy.split("/");
	var fp = fecha_pro.split("-");

	if(tipo_pro=='PROGRAMADA'){
 		if(fh[0]<=5 && fp[1]>=fh[1])
		{Guardar();}
		else 
		{
		swal('Oops','No se puede guardar una actividad programada luego de los 5 primeros dias del mes.','error');}
	}else	
		if(tipo_pro=='IMPREVISTO'){
		if(fp[2]>=fh[0] && fp[1]==fh[1])
		Guardar();
		else{
				swal('Oops','No se puede guardar una actividad imprevista de dias anteriores al actual.','error');}	
	}		 

}
function EditarSubgestiones(ob){
	var caso = $("#caso").val();
 	switch(parseInt(caso)){
	/*CASO 1 CAPACITAR A LA FUERZA DE VENTAS*/		
	case 3 : {
	var id_pro    = $.trim($(ob).find("td").eq(0).html());
	var sub_id    = $.trim($(ob).find("td").eq(1).html());
	var zona      = $.trim($(ob).find("td").eq(2).html());
	var fecha1    = $.trim($(ob).find("td").eq(3).html());
	var fecha2    = $.trim($(ob).find("td").eq(4).html());
	var objetivos = $.trim($(ob).find("td").eq(5).html());
	var resultado = $.trim($(ob).find("td").eq(6).html());
	var comentarios = $.trim($(ob).find("td").eq(7).html());
	var compromisos = $.trim($(ob).find("td").eq(8).html());
	var cantCli   = $.trim($(ob).find("td").eq(9).html()); 
	 
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#zona").val(zona);
	$("#fecha_ult").val(fecha1); 
	$("#fecha_act").val(fecha2); 
	$("#objetivos").val(objetivos); 
	$("#resultados").val(resultado); 
	$("#comentarios").val(comentarios); 
	$("#compromisos").val(compromisos); 
	$("#cantidad").val(cantCli);
	
		 break;}
	/*CASO 4 CAPACITAR A LA FUERZA DE VENTAS*/		
	case 4 : {
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var area        	= $.trim($(ob).find("td").eq(2).html());
	var objetivos    	= $.trim($(ob).find("td").eq(3).html());
	var resultados     	= $.trim($(ob).find("td").eq(4).html());
	var compromisos     = $.trim($(ob).find("td").eq(5).html()); 
	 
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#area").val(area); 
	$("#objetivos").val(objetivos); 
	$("#resultados").val(resultados); 
	$("#compromisos").val(compromisos);
		 break;}
	/*CASO 5 RELACIONES PARETOS*/		
	case 5 : {
	var id_pro    					= $.trim($(ob).find("td").eq(0).html());
	var sub_id    					= $.trim($(ob).find("td").eq(1).html());
	var cod_sap        				= $.trim($(ob).find("td").eq(2).html());
	var nit		    				= $.trim($(ob).find("td").eq(3).html());
	var nombre_cliente 				= $.trim($(ob).find("td").eq(4).html());
	var razon_social   				= $.trim($(ob).find("td").eq(5).html());
	var departamento   				= $.trim($(ob).find("td").eq(6).html());
	var ciudad       				= $.trim($(ob).find("td").eq(7).html());
	/*var proyectado     				= $.trim($(ob).find("td").eq(8).html());
	var ejecutado     				= $.trim($(ob).find("td").eq(9).html());
	var cumplimiento   				= $.trim($(ob).find("td").eq(10).html());
	var presupuesto_cartera   		= $.trim($(ob).find("td").eq(11).html());
	var recaudo     				= $.trim($(ob).find("td").eq(12).html()); 
	var v_prog           			= $.trim($(ob).find("td").eq(13).html()); 
	var t_prog           			= $.trim($(ob).find("td").eq(14).html()); 
	var vendedor     				= $.trim($(ob).find("td").eq(15).html()); 
	var televendedor     			= $.trim($(ob).find("td").eq(16).html()); 
	var promedio_venta3    			= $.trim($(ob).find("td").eq(17).html()); 
	var participacion     			= $.trim($(ob).find("td").eq(18).html()); 
	var participacion_acu     		= $.trim($(ob).find("td").eq(19).html()); 
	var promedio_mes6    			= $.trim($(ob).find("td").eq(20).html()); 
	var oficina     				= $.trim($(ob).find("td").eq(21).html()); 
	var variacion_prom    		    = $.trim($(ob).find("td").eq(22).html()); 
	var part     					= $.trim($(ob).find("td").eq(23).html()); */
	var fecha1     					= $.trim($(ob).find("td").eq(24).html()); 
	var obj_contacto1         		= $.trim($(ob).find("td").eq(25).html()); 
	var resultado_contacto1     	= $.trim($(ob).find("td").eq(26).html());  
	var fecha2    					= $.trim($(ob).find("td").eq(27).html()); 
	var obj_contacto2        		= $.trim($(ob).find("td").eq(28).html()); 
	var resultado_contacto2     	= $.trim($(ob).find("td").eq(29).html());  
	var fecha3     					= $.trim($(ob).find("td").eq(30).html()); 
	var obj_contacto3       		= $.trim($(ob).find("td").eq(31).html()); 
	var resultado_contacto3     	= $.trim($(ob).find("td").eq(32).html());  
	var fecha4     					= $.trim($(ob).find("td").eq(33).html()); 
	var obj_contacto4        		= $.trim($(ob).find("td").eq(34).html()); 
	var resultado_contacto4    		= $.trim($(ob).find("td").eq(35).html()); 
	
		
	 $("#id").val(id_pro); 
	 $("#id_det").val(sub_id); 
	 $("#cod_sap").val(cod_sap); 
	 $("#nit_cliente").val(nit)
	 $("#nombre_cliente").val(nombre_cliente) 			 
	 $("#razon_social").val(razon_social)   			 
	 $("#departamento").val(departamento)   			 
	 $("#ciudad").val(ciudad)       				 
	 /*$("#proyectado").val(proyectado)     			 
	 $("#ejecutado").val(ejecutado)     				 
	 $("#cumplimiento").val(cumplimiento)   			 
	 $("#presu_cartera").val(presupuesto_cartera)   		 
	 $("#recaudo").val(recaudo)     				 
	 $("#v_prog").val(v_prog)     			 
	 $("#t_prog").val(t_prog)     			 
	 $("#vendedor").val(vendedor)     				 
	 $("#televendedor").val(televendedor)     			 
	 $("#recaudo").val(recaudo)     				 
	 $("#promedio_venta3").val(promedio_venta3)    		 
	 $("#participacion").val(participacion)     			 
	 $("#participacion_acu").val(participacion_acu)     		 
	 $("#promedio_mes6").val(promedio_mes6)    			 
	 $("#oficina").val(oficina)     				 
	 $("#variacion_prom").val(variacion_prom)    		     
	 $("#part").val(part)  */   					 
	 $("#fecha1").val(fecha1)     				 
	 $("#obj_contacto1").val(obj_contacto1)     	 
	 $("#resultado_contacto1").val(resultado_contacto1)     	 
	 $("#fecha2").val(fecha2)    					 
	 $("#obj_contacto2").val(obj_contacto2)     	 
	 $("#resultado_contacto2").val(resultado_contacto2)     	 
	 $("#fecha3").val(fecha3)     				 
	 $("#obj_contacto3").val(obj_contacto3)    		 
	 $("#resultado_contacto3").val(resultado_contacto3)     	 
	 $("#fecha4").val(fecha4)     				 
	 $("#obj_contacto4").val(obj_contacto4)    		 
	 $("#resultado_contacto4").val(resultado_contacto4)    	 	
		
		
		
		
		 break;}
	case 6 : {
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var fecha       	= $.trim($(ob).find("td").eq(2).html());
	var propuesta   	= $.trim($(ob).find("td").eq(3).html());
	var area	     	= $.trim($(ob).find("td").eq(4).html());
	var responsables    = $.trim($(ob).find("td").eq(5).html());
	var resultados      = $.trim($(ob).find("td").eq(6).html());
	 
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#area").val(area); 
	$("#propuesta").val(propuesta); 
	$("#responsables").val(responsables); 
	$("#resultados").val(resultados);
		 break;}
	/*CASO 8 REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS*/		
	case 8 : { 
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var producto       	= $.trim($(ob).find("td").eq(2).html());
	var analisis     	= $.trim($(ob).find("td").eq(3).html());
	var acciones	    = $.trim($(ob).find("td").eq(4).html());
	var responsables    = $.trim($(ob).find("td").eq(5).html()); 
	 
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#producto").val(producto); 
	$("#analisis").val(analisis); 
	$("#acciones").val(acciones); 
	$("#responsables").val(responsables);
		 break;}
	/*CASO 9 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 9 : { 
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var proveedor       = $.trim($(ob).find("td").eq(2).html());
	var grupo       	= $.trim($(ob).find("td").eq(3).html());
	var objetivo	    = $.trim($(ob).find("td").eq(4).html());
	var resultado       = $.trim($(ob).find("td").eq(5).html()); 
	 
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#proveedor").val(proveedor); 
	$("#grupo").val(grupo); 
	$("#objetivo").val(objetivo); 
	$("#resultado").val(resultado);
		 break;}
	/*CASO 10 REALIZAR NEGOCIACIONES PUNTUALES CON CLIENTES.*/		
	case 10 : { 
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var cod_sap         = $.trim($(ob).find("td").eq(2).html());
	var nit          	= $.trim($(ob).find("td").eq(3).html());
	var cliente 	    = $.trim($(ob).find("td").eq(4).html());
	var razon           = $.trim($(ob).find("td").eq(5).html()); 
	var depto           = $.trim($(ob).find("td").eq(6).html()); 
	var ciudad          = $.trim($(ob).find("td").eq(7).html()); 
	var objetivo1       = $.trim($(ob).find("td").eq(8).html()); 
	var resultado1      = $.trim($(ob).find("td").eq(9).html()); 
	var fecha1          = $.trim($(ob).find("td").eq(10).html()); 
	var objetivo2       = $.trim($(ob).find("td").eq(11).html()); 
	var resultado2      = $.trim($(ob).find("td").eq(12).html()); 
	var fecha2          = $.trim($(ob).find("td").eq(13).html()); 
	var objetivo3       = $.trim($(ob).find("td").eq(14).html()); 
	var resultado3      = $.trim($(ob).find("td").eq(15).html()); 
	var fecha3          = $.trim($(ob).find("td").eq(16).html()); 
	var objetivo4       = $.trim($(ob).find("td").eq(17).html()); 
	var resultado4      = $.trim($(ob).find("td").eq(18).html()); 
	var fecha4          = $.trim($(ob).find("td").eq(19).html());  
		
		
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#cod_sap").val(cod_sap); 
	$("#nit").val(nit); 
	$("#cliente").val(cliente); 
	$("#razon").val(razon);
	$("#depto").val(depto);
	$("#ciudad").val(ciudad);
	$("#obj1").val(objetivo1);
	$("#resultado1").val(resultado1);
	$("#fecha1").val(fecha1);
	$("#obj2").val(objetivo2);
	$("#resultado2").val(resultado2);
	$("#fecha2").val(fecha2);
	$("#obj3").val(objetivo3);
	$("#resultado3").val(resultado3);
	$("#fecha3").val(fecha3);
	$("#obj4").val(objetivo4);
	$("#resultado4").val(resultado4);
	$("#fecha4").val(fecha4);
		 break;}
	/*CASO 11 REPORTE SEMANAL DE NOVEDADES*/		
	case 11 : { 
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var zona            = $.trim($(ob).find("td").eq(2).html());
	var logros          = $.trim($(ob).find("td").eq(3).html());
	var situaciones 	= $.trim($(ob).find("td").eq(4).html());
	var clientes        = $.trim($(ob).find("td").eq(5).html()); 
	var competencia     = $.trim($(ob).find("td").eq(6).html()); 
	var precios         = $.trim($(ob).find("td").eq(7).html()); 
	var compras         = $.trim($(ob).find("td").eq(8).html()); 
	var mercadeo        = $.trim($(ob).find("td").eq(9).html()); 
	var cartera         = $.trim($(ob).find("td").eq(10).html()); 
	var logistica       = $.trim($(ob).find("td").eq(11).html()); 
	var vendedores      = $.trim($(ob).find("td").eq(12).html()); 
	var proveedores     = $.trim($(ob).find("td").eq(13).html());  
		
		
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#zona").val(zona); 
	$("#logros").val(logros); 
	$("#situaciones").val(situaciones); 
	$("#clientes").val(clientes);
	$("#competencia").val(competencia);
	$("#precios").val(precios);
	$("#compras").val(compras);
	$("#mercadeo").val(mercadeo);
	$("#cartera").val(cartera);
	$("#logistica").val(logistica);
	$("#vendedores").val(vendedores);
	$("#proveedores").val(proveedores); 
		 break;}
	/*CASO 12 VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS.*/		
	case 12 : { 
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var zona            = $.trim($(ob).find("td").eq(2).html());
	var contactado      = $.trim($(ob).find("td").eq(3).html());
	var objetivos 	    = $.trim($(ob).find("td").eq(4).html());
	var resultados      = $.trim($(ob).find("td").eq(5).html()); 
	var compromisos      = $.trim($(ob).find("td").eq(6).html()); 
		
		
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#zona").val(zona); 
	$("#contactado").val(contactado); 
	$("#objetivos").val(objetivos); 
	$("#resultados").val(resultados);
	$("#compromisos").val(compromisos);
		 break;}			
	/*CASO 13 VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS.*/		
	case 13 : { 
	var id_pro    	= $.trim($(ob).find("td").eq(0).html());
	var sub_id    	= $.trim($(ob).find("td").eq(1).html());
	var zona        = $.trim($(ob).find("td").eq(2).html());
	var nombrezona  = $.trim($(ob).find("td").eq(3).html());
	var vendedor    = $.trim($(ob).find("td").eq(4).html());
	var prom_1      = $.trim($(ob).find("td").eq(5).html());
	var prom_2      = $.trim($(ob).find("td").eq(6).html());
	var prom_3      = $.trim($(ob).find("td").eq(7).html());
	var prom_4      = $.trim($(ob).find("td").eq(8).html());
	var prom_5      = $.trim($(ob).find("td").eq(9).html()); 
				
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#zona").val(zona); 	
    $("#Nombre_zona").val(nombrezona); 
	$("#vendedor").val(vendedor); 
	$("#Prom_1").val(prom_1); 
	$("#Prom_2").val(prom_2); 
	$("#Prom_3").val(prom_3);
	$("#Prom_4").val(prom_4);
	$("#Prom_5").val(prom_5);
		 break;}
    /*CASO 14 ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW.*/		
	case 14 : { 
	
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var acciones    	= $.trim($(ob).find("td").eq(2).html());
	var GenActividades  = $.trim($(ob).find("td").eq(3).html());
	var GenFecha        = $.trim($(ob).find("td").eq(4).html());
	var GenObjetivos    = $.trim($(ob).find("td").eq(5).html());
	var GenResultados   = $.trim($(ob).find("td").eq(6).html());
	var GenCompromisos  = $.trim($(ob).find("td").eq(7).html());
	var CliCodigo       = $.trim($(ob).find("td").eq(8).html()); 
	var CliNombre       = $.trim($(ob).find("td").eq(9).html()); 
	var CliTratamiento  = $.trim($(ob).find("td").eq(10).html()); 
	var CliPoblacion    = $.trim($(ob).find("td").eq(11).html()); 
	var CliZona       	= $.trim($(ob).find("td").eq(12).html()); 
	var CliFecha      	= $.trim($(ob).find("td").eq(13).html()); 
	var CliObjetivos  	= $.trim($(ob).find("td").eq(14).html()); 
	var CliResultados 	= $.trim($(ob).find("td").eq(15).html()); 
	var CliCompromisos  = $.trim($(ob).find("td").eq(16).html()); 
	var TranDivision    = $.trim($(ob).find("td").eq(17).html()); 
	var TranFecha      	= $.trim($(ob).find("td").eq(18).html()); 
	var TranObjetivos   = $.trim($(ob).find("td").eq(19).html()); 
	var TranResultados  = $.trim($(ob).find("td").eq(20).html()); 
	var TranCompromisos = $.trim($(ob).find("td").eq(21).html()); 
				
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#acciones").val(acciones); 
	$("#GenActividades").val(GenActividades); 
	$("#GenFecha").val(GenFecha); 
	$("#GenObjetivos").val(GenObjetivos);
	$("#GenResultados").val(GenResultados);
	$("#GenCompromisos").val(GenCompromisos);
	$("#CliCodigo").val(CliCodigo);
	$("#CliNombre").val(CliNombre);
	$("#CliTratamiento").val(CliTratamiento);
	$("#CliPoblacion").val(CliPoblacion);
	$("#CliZona").val(CliZona);
	$("#CliFecha").val(CliFecha);
	$("#CliObjetivos").val(CliObjetivos);
	$("#CliResultados").val(CliResultados);
	$("#CliCompromisos").val(CliCompromisos);
	$("#TranDivision").val(TranDivision);
	$("#TranFecha").val(TranFecha);
	$("#TranObjetivos").val(TranObjetivos);
	$("#TranResultados").val(TranResultados);
	$("#TranCompromisos").val(TranCompromisos);	Cambio_estado_select()
		 break;}			
	
	/*CASO 	15 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 15 : { 
	var id_pro    		= $.trim($(ob).find("td").eq(0).html());
	var sub_id    		= $.trim($(ob).find("td").eq(1).html());
	var proveedor       = $.trim($(ob).find("td").eq(2).html());
	var grupo       	= $.trim($(ob).find("td").eq(3).html());
	var objetivo	    = $.trim($(ob).find("td").eq(4).html());
	var resultado       = $.trim($(ob).find("td").eq(5).html()); 
	 
	$("#id").val(id_pro); 
	$("#id_det").val(sub_id); 
	$("#proveedor").val(proveedor); 
	$("#grupo").val(grupo); 
	$("#objetivo").val(objetivo); 
	$("#resultado").val(resultado);
		 break;}
	
	}
    
	
}
function EliminarSubgestiones(ob){
	var caso = $("#caso").val();
    var id_unico  = $.trim($(ob).parents("tr").find("td").eq(0).html());
	var id_det    = $.trim($(ob).parents("tr").find("td").eq(1).html());
 	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Eliminar_subgestion',
		    caso      : caso,
			id_unico  : id_unico,
			id_det    : id_det 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
	   	    Info_gestion(caso,id_unico);		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); 
} 
function Limpiar_cajas(caso){	
 	switch(parseInt(caso)){
	/*CASO 1 Limpiar CAPACITAR A LA FUERZA DE VENTAS*/		
	case 1 : {
	$("#select_realiza_1").val('');
	$("#txt_asistente_1").val('');
	$("#Objetivo_1").val('');
	$("#Resultado_1").val('');
break;} 
/*******************************************************************************/

	/*CASO 2 Limpiar CAPACITAR A LA FUERZA DE VENTAS*/		
	case 2 : {
	$("#seguimiento").val(); 
break;} 
/*******************************************************************************/

	/*CASO 3 Limpiar CAPACITAR A LA FUERZA DE VENTAS*/		
	case 3 : {
	$("#zona").val(''); 
	$("#id").val(''); 
	$("#id_det").val(''); 
	$("#fecha_ult").val(''); 
	$("#fecha_act").val(''); 
	$("#objetivos").val(''); 
	$("#resultados").val(''); 
	$("#compromisos").val(''); 
	$("#comentarios").val(''); 
	$("#cantidad").val(''); 
break;} 
	/*CASO 4 Limpiar CAPACITAR A LA FUERZA DE VENTAS*/		
	case 4 : {
 	$("#id").val(''); 
	$("#id_det").val(''); 
	$("#area").val(''); 
	$("#objetivos").val(''); 
	$("#compromisos").val(''); 
	$("#resultados").val(''); 
break;} 
	/*CASO 5 Limpiar CLIENTES PARETOS*/		
	case 5 : {
	 $("#id").val(''); 
	 $("#id_det").val(''); 
	 $("#id").val(''); 
	 $("#id_det").val(''); 
	 $("#cod_sap").val(''); 
	 $("#nit_cliente").val('')
	 $("#nombre_cliente").val('') 			 
	 $("#razon_social").val('')   			 
	 $("#departamento").val('')   			 
	 $("#ciudad").val('')       				 
	 /*$("#proyectado").val('')     			 
	 $("#ejecutado").val('')     				 
	 $("#cumplimiento").val('')   			 
	 $("#presu_cartera").val('')   		 
	 $("#recaudo").val('')     				 
	 $("#v_prog").val('')     			 
	 $("#t_prog").val('')     			 
	 $("#vendedor").val('')     				 
	 $("#televendedor").val('')     			 
	 $("#recaudo").val('')     				 
	 $("#promedio_venta3").val('')    		 
	 $("#participacion").val('')     			 
	 $("#participacion_acu").val('')     		 
	 $("#promedio_mes6").val('')    			 
	 $("#oficina").val('')     				 
	 $("#variacion_prom").val('')    		     
	 $("#part").val('') */    					 
	 $("#fecha1").val('')     				 
	 $("#obj_contacto1").val('')     	 
	 $("#resultado_contacto1").val('')     	 
	 $("#fecha2").val('')    					 
	 $("#obj_contacto2").val('')     	 
	 $("#resultado_contacto2").val('')     	 
	 $("#fecha3").val('')     				 
	 $("#obj_contacto3").val('')    		 
	 $("#resultado_contacto3").val('')     	 
	 $("#fecha4").val('')     				 
	 $("#obj_contacto4").val('')    		 
	 $("#resultado_contacto4").val('')    	
break;} 
	/*CASO 6 PROPUESTA DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LAS RELACION CON CLIENTES*/		
	case 6 : {
	$("#propuesta").val(''); 
	$("#id_det").val(''); 
	$("#fecha_ult").val(''); 
	$("#responsables").val(''); 
	$("#resultados").val('');
break;} 
	/*CASO 8 REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS*/		
	case 8 : {
	$("#producto").val(''); 
	$("#id_det").val(''); 
	$("#analisis").val(''); 
	$("#acciones").val(''); 
	$("#responsables").val('');
break;} 
	/*CASO 9 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 9 : {
	$("#proveedor").val(''); 
	$("#id_det").val(''); 
	$("#grupo").val(''); 
	$("#objetivo").val(''); 
	$("#resultado").val('');
break;} 
	/*CASO 10 REALIZAR NEGOCIACIONES CON CLIENTES.*/		
	case 10 : {
 
	$("#id_det").val(''); 
	$("#cod_sap").val(''); 
	$("#nit").val(''); 
	$("#cliente").val(''); 
	$("#razon").val('');
	$("#depto").val('');
	$("#ciudad").val('');
	$("#obj1").val('');
	$("#resultado1").val('');
	$("#fecha1").val('');
	$("#obj2").val('');
	$("#resultado2").val('');
	$("#fecha2").val('');
	$("#obj3").val('');
	$("#resultado1").val('');
	$("#fecha1").val('');
	$("#obj4").val('');
	$("#resultado1").val('');
	$("#fecha1").val('');
break;} 
	/*CASO 11 REPORTE DE NOVEDADES*/		
	case 11 : {
	$("#id_det").val(''); 
	$("#zona").val(''); 
	$("#logros").val(''); 
	$("#situaciones").val(''); 
	$("#clientes").val('');
	$("#competencia").val('');
	$("#precios").val('');
	$("#compras").val('');
	$("#mercadeo").val('');
	$("#cartera").val('');
	$("#logistica").val('');
	$("#vendedores").val('');
	$("#proveedores").val(''); 
break;} 
	/*CASO 12 VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS.*/		
	case 12 : {
	$("#id_det").val(''); 
	$("#zona").val(''); 
	$("#contactado").val(''); 
	$("#objetivos").val(''); 
	$("#resultados").val('');
	$("#compromisos").val('');
break;} 
	/*CASO 13 SEGUIMIENTO A RUTAS PRODUCTIVAS.*/		
	case 13 : {
	$("#id_det").val(''); 
	$("#zona").val(''); 
	$("#vendedor").val(''); 
	$("#Prom_1").val(''); 
	$("#Prom_2").val(''); 
	$("#Prom_3").val(''); 
	$("#Prom_4").val(''); 
	$("#Prom_5").val(''); 
break;}  
	/*CASO 14 ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW.*/		
	case 14 : {
	$("#id_det").val(''); 
	$("#acciones").val(''); 
	$("#GenActividades").val(''); 
	$("#GenFecha").val(''); 
	$("#GenObjetivos").val('');
	$("#GenResultados").val('');
	$("#GenCompromisos").val('');
	$("#CliCodigo").val('');
	$("#CliNombre").val('');
	$("#CliTratamiento").val('');
	$("#CliPoblacion").val('');
	$("#CliZona").val('');
	$("#CliFecha").val('');
	$("#CliObjetivos").val('');
	$("#CliResultados").val('');
	$("#CliCompromisos").val('');
	$("#TranDivision").val('');
	$("#TranFecha").val('');
	$("#TranObjetivos").val('');
	$("#TranResultados").val('');
	$("#TranCompromisos").val('');
break;}  
	/*CASO 15 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 15 : {
	$("#proveedor").val(''); 
	$("#id_det").val(''); 
	$("#grupo").val(''); 
	$("#objetivo").val(''); 
	$("#resultado").val('');
break;}  
/*******************************************************************************/
				
}
}
function BuscarProgramados(){ 
	if($("#filtro1").is(':checked')) {  
            var filtro=''; 
        } else {var filtro='1'; }
   $.ajax({
				 url : "../models/GestionComercial.php",
				 global: false,
				 type: "POST", 
				 data : ({ 
					op : 'BuscarProgramados',
					id : $.trim($("#IdUsuario").val()),
					filtro : filtro,
					fhi : $("#Fechai").val(),
					fhf : $("#Fechaf").val()
				 }),
				 dataType: "json",
				 async:false,
				 success: function(data){ 		
				   if(data!='' && data!=null){
					   tabla = '<table class="table" id="tResult" align="center" width="100%">'+
								  '<thead>'+
									'<tr>'+
									 '<th style = "display:none">ID</th>'+
									 '<th>TIPO PROGRAMACION</th>'+
									 '<th>FECHA PROG.</th>'+
									 '<th>FECHA A REALIZAR</th>'+
									 '<th>FUNCION</th>'+
									 '<th>GESTION</th>'+
									 '<th>ESTADO</th>'+
									'</tr>'+
								  '</thead>'+
								  '<tbody>';
						 // FECHA_PROG	FECHA_GESTION	ID_FUNCION	ID	FUNCION
					   	var estado='';

						 for(var i=0; i<=data.length-1; i++){
							 if (data[i].ESTADO=='1'){
								 estado='<span style="color:green;  font-size:40px;" class="glyphicon glyphicon-ok" aria-hidden="true"></span>';
							 } else {estado='<span style="color:gray; font-size:40px;" class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>';}
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].ID+'</td>'+
									  '<td>'+data[i].TIPO+'</td>'+
									  '<td>'+data[i].FECHA_PROG+'</td>'+
									  '<td>'+data[i].FECHA_GESTION+'</td>'+
									  '<td>'+data[i].FUNCION+'</td>'+
									  '<td align="center">'+
									    '<button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#ModalGestion1" onClick="Gestiones('+data[i].ID_FUNCION+','+data[i].ID+')">'+
							              '<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>'+
							            '</button>'+
									  '</td>'+									 
								      '<td  align="center">'+estado+'</td>'+

									'</tr>';
							 
						 }
						 tabla+='</tbody></table>';
						 $("#ResultConsulta").html(tabla);

				   }
				 }
			 }).fail(function(data){
				console.error(data);
			 });
}
function Info_gestion(caso,id_unico){	
 	switch(parseInt(caso)){
	/*CASO 1 CAPACITAR A LA FUERZA DE VENTAS*/		
	case 1 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 
	     $("#select_realiza_1").val(data[0].Realiza);  			 
	     $("#txt_asistente_1").val(data[0].Nombre_asistentes);   
	     $("#Objetivo_1").val(data[0].Objetivo); 
	     $("#Resultado_1").val(data[0].Resultado);  
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;
	/*******************************************************************************/
			 
	}
	/*CASO 2 CONTROLAR A TRAVÉS DE GVR LAS VISITAS DE LOS EJECUTIVOS DE VENTA A CLIENTES*/		
	case 2 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 
	     $("#seguimiento").val(data[0].Seguimiento); 
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;
	/*******************************************************************************/
			 
	}
	/*CASO 3 CUMPLIR LA PROGRAMACIÓN DE VISITAS*/		
	case 3 : {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td>'+                                      
				 '<td>FECHA ACOMPAÑA INI</td>'+              
				 '<td>FECHA ACOMPAÑA FIN</td>'+              
				 '<td>OBJETIVOS</td>'+              
				 '<td>RESULTADOS</td>'+              
				 '<td>COMENTARIOS</td>'+              
				 '<td>COMPROMISOS</td>'+              
				 '<td>CANT CLI</td>'+              
				 '<td></td>'+              
				 '<td>GESTION</td>'+              
				'</tr>';
			 var subgestion='';
		 for(var i=0; i<=data.length-1; i++){ 
			 if(data[i].Subgestion==1){
 				 subgestion='<span style="color:green;  font-size:40px;" class="glyphicon glyphicon-list-alt" aria-hidden="true" title="Realizaste la calificacion del vendedor, click para editarla.">';
			 }else {
		     subgestion='<span style="color:red;  font-size:40px;" class="glyphicon glyphicon-list-alt" aria-hidden="true" title="No realizaste la calificacion del vendedor, click para realizarla.">';

			 }
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].Fecha_ult+'</td>'+
									  '<td>'+data[i].Fecha_act+'</td>'+
									  '<td>'+data[i].Objetivos+'</td>'+
									  '<td>'+data[i].Resultados+'</td>'+
									  '<td>'+data[i].Comentarios+'</td>'+
									  '<td>'+data[i].Compromisos+'</td>'+
									  '<td>'+data[i].Cantidad+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;"  class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar."></span></td>'+
					  				  '<td onclick="$(\'#ModalGestion2\').modal(\'show\');Gestiones(7,'+data[i].Id_prog_comercial+','+data[i].Id+','+data[i].Zona+');">'+subgestion+'</span></td>'+
									'</tr>';							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	 
		   $("#ModalGestion2").modal("");
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}
	/*CASO 4 LIDERAR REUNIONES CON OTRAS AREAS*/		
	case 4 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
 			 
	      var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+                                   
				 '<td>Area</td>'+              
				 '<td>Objetivos</td>'+              
				 '<td>Resultados</td>'+              
				 '<td>Compromisos</td>'+            
				 '<td>BORRA</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
			 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
					  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
					  '<td style = "display:none">'+data[i].Id+'</td>'+
					  '<td>'+data[i].Area+'</td>'+
					  '<td>'+data[i].Objetivos+'</td>'+
					  '<td>'+data[i].Resultados+'</td>'+
					  '<td>'+data[i].Compromisos+'</td>'+
					  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+
					'</tr>';							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 5 CLIENTES PARETOS*/		
	case 5 : {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
 			 
	      var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+
				  '<td>COD SAP</td>'+
				  '<td>NIT</td>'+
				  '<td>CLIENTE</td>'+
				  '<td>RAZON SOCIAL</td>'+
				  '<td>DEPARTAMENTO</td>'+
				  '<td>CIUDAD</td>'+
				  '<td>PROYECTADO</td>'+
				  '<td>EJECUTADO</td>'+
				  '<td>% CUMP</td>'+
				  '<td>PRESU CARTERA</td>'+
				  '<td>RECAUDO</td>'+
				  '<td>V PROG</td>'+
				  '<td>T PROG</td>'+
				  '<td>VENDEDOR</td>'+
				  '<td>TELEVENDEDOR</td>'+
				  '<td>PROM VENTA 3 MESES</td>'+
				  '<td style = "display:none">PARTICIPACION</td>'+
				  '<td style = "display:none">PARTIC ACUM</td>'+
				  '<td>PROM VENTA 6 MES</td>'+
				  '<td>OFICINA</td>'+
				  '<td>VARIACION VS PROM</td>'+
				  '<td style = "display:none">PART</td>'+
				  '<td>FECHA1</td>'+
				  '<td>OBJETIVO CONTACTO1</td>'+
				  '<td>RESULTADO CONTACTO1</td>'+
				  '<td>FECHA2</td>'+
				  '<td>OBJETIVO CONTACTO2</td>'+
				  '<td>RESULTADO CONTACTO2</td>'+
				  '<td>FECHA3</td>'+
				  '<td>OBJETIVO CONTACTO3</td>'+
				  '<td>RESULTADO CONTACTO3</td>'+
				  '<td>FECHA4</td>'+
				  '<td>OBJETIVO CONTACTO4</td>'+
				  '<td>RESULTADO CONTACTO4</td>'+ 
				 '<td>BORRA</td>'+              
				'</tr>';
			 
 					//variables 
					s_total_pre    = 0;
					s_total_eje    = 0;	
					s_total_v      = 0;
					s_total_t      = 0;
					s_total_pcj    = 0;	
				    t_total_pre    = 0;
					t_total_pcj    = 0;
					t_total_eje    = 0;
					t_total_t      = 0;
					t_total_v      = 0;
					paginas_total  = 0;
					sum_prom_vta_3 = 0;
					sum_prom_vta_6 = 0;
					total_trimestre =0;
					total_presupuesto_cartera=0;
					total_recaudo=0;
		 for(var i=0; i<=data.length-1; i++){
			 d = data[i];
						 if(d.Proyectado>0){
							 pcj=(d.Ejecutado*100)/parseFloat(d.Proyectado);
						     pcj=Math.round(pcj*100)/100;
						 }else{
							 pcj=0; 
						 }
						 var fecha = new Date();
						 var diaActual = fecha.getDate();
						 var variacion = 0;
						 if(d.Promedio_venta3>0){
						  variacion = d.Ejecutado/((d.Promedio_venta3/30)*diaActual);
						  variacion = Math.round(variacion*100)/100;
						 }
						//
						total_trimestre=total_trimestre+parseFloat(d.Promedio_venta3);
			 
			 
			 
			 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
					  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
					  '<td style = "display:none">'+data[i].Id+'</td>'+
					  '<td>'+data[i].Codigo_sap+'</td>'+
					  '<td>'+data[i].Nit+'</td>'+
					  '<td>'+data[i].Nombre_cliente+'</td>'+
					  '<td>'+data[i].Razon_social+'</td>'+
					  '<td>'+data[i].Departamento+'</td>'+
					  '<td>'+data[i].Ciudad+'</td>'+
					  '<td>'+data[i].Proyectado+'</td>'+
					  '<td>'+data[i].Ejecutado+'</td>'+
					  '<td>'+pcj+'</td>'+
					  '<td>'+data[i].Presupuesto_cartera+'</td>'+
					  '<td>'+data[i].Recaudo+'</td>'+
					  '<td>'+data[i].V_prog+'</td>'+
					  '<td>'+data[i].T_prog+'</td>'+
					  '<td>'+data[i].Vendedor+'</td>'+
					  '<td>'+data[i].Televendedor+'</td>'+
					  '<td>'+data[i].Promedio_venta3+'</td>'+
					  '<td style = "display:none">'+data[i].Participacion+'</td>'+
					  '<td style = "display:none">'+data[i].Participacion_acu+'</td>'+
					  '<td>'+data[i].Promedio_mes6+'</td>'+
					  '<td>'+data[i].Oficina+'</td>'+
					  '<td>'+variacion+'</td>'+
					  '<td style = "display:none">'+data[i].Part+'</td>'+
					  '<td>'+data[i].Fecha1+'</td>'+
					  '<td>'+data[i].Objetivo_contacto1+'</td>'+
					  '<td>'+data[i].Resultado_contacto1+'</td>'+
					  '<td>'+data[i].Fecha2+'</td>'+
					  '<td>'+data[i].Objetivo_contacto2+'</td>'+
					  '<td>'+data[i].Resultado_contacto2+'</td>'+
					  '<td>'+data[i].Fecha3+'</td>'+
					  '<td>'+data[i].Objetivo_contacto3+'</td>'+
					  '<td>'+data[i].Resultado_contacto3+'</td>'+
					  '<td>'+data[i].Fecha4+'</td>'+
					  '<td>'+data[i].Objetivo_contacto4+'</td>'+
					  '<td>'+data[i].Resultado_contacto4+'</td>'+
					  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+
					'</tr>';
							 
						 }	console.log(tabla)										
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 6 PROPUESTA DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LAS RELACION CON CLIENTES*/		
	case 6: {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>FECHA PROP</td>'+                                      
				 '<td>PROPUESTA</td>'+              
				 '<td>AREA INFLUENCIADA</td>'+              
				 '<td>RESPONSABLE Y PARTICIPANTES</td>'+              
				 '<td>RESULTADO</td>'+            
				 '<td>BORRA</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
			 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
					  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
					  '<td style = "display:none">'+data[i].Id+'</td>'+
					  '<td>'+data[i].Fecha+'</td>'+
					  '<td>'+data[i].Propuesta+'</td>'+
					  '<td>'+data[i].Area+'</td>'+
					  '<td>'+data[i].Responsables+'</td>'+
					  '<td>'+data[i].Resultados+'</td>'+
					  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+
					'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	 
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 7 CUMPLIR LA PROGRAMACIÓN DE VISITAS*/		
	case 7 : {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 			 
	     $("#vendedor").val(data[0].Vendedor); 
	     $("#p1").val(data[0].p1); 
	     $("#p2").val(data[0].p2); 
	     $("#p3").val(data[0].p3); 
	     $("#p4").val(data[0].p4); 
	     $("#p5").val(data[0].p5); 
	     $("#p6").val(data[0].p6); 
	     $("#p7").val(data[0].p7); 
	     $("#p8").val(data[0].p8); 
	     $("#p9").val(data[0].p9); 
	     $("#p10").val(data[0].p10); 
	     $("#p11").val(data[0].p11); 
	     $("#p12").val(data[0].p12); 
	     $("#p13").val(data[0].p13); 
	     $("#p14").val(data[0].p14); 
	     $("#p15").val(data[0].p15); 
	     $("#p16").val(data[0].p16); 
	     $("#p17").val(data[0].p17); 
	     $("#p18").val(data[0].p18); 	
	     $("#p19").val(data[0].p19); 		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}
	/*CASO 8 REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS*/		
	case 8 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>PRODUCTO O MARCAS</td>'+                                      
				 '<td>ANALISIS</td>'+              
				 '<td>ACCIONES</td>'+              
				 '<td>RESPONSABLES</td>'+              
				 '<td>FECHA</td>'+              
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Producto+'</td>'+
									  '<td>'+data[i].Analisis+'</td>'+
									  '<td>'+data[i].Acciones+'</td>'+
									  '<td>'+data[i].Responsables+'</td>'+
									  '<td>'+data[i].Fecha+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
	/*CASO 9 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 9 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>PROVEEDOR</td>'+                                      
				 '<td>GRUPO DE</td>'+              
				 '<td>OBJETIVO</td>'+              
				 '<td>RESULTADO</td>'+              
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Proveedor+'</td>'+
									  '<td>'+data[i].Grupo+'</td>'+
									  '<td>'+data[i].Objetivo+'</td>'+
									  '<td>'+data[i].Resultado+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}			
	/*CASO 10 REALIZAR NEGOCIACIONES CON CLIENTES.*/		
	case 10 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>SAP</td>'+                                      
				 '<td>NIT</td>'+              
				 '<td>CLIENTE</td>'+              
				 '<td>RAZON SOCIAL</td>'+              
				 '<td>DEPTO</td>'+              
				 '<td>CIUDAD</td>'+              
				 '<td>OBJ 1</td>'+              
				 '<td>RESUL 1</td>'+              
				 '<td>FECHA 1</td>'+           
				 '<td>OBJ 2</td>'+              
				 '<td>RESUL 2</td>'+              
				 '<td>FECHA 2</td>'+           
				 '<td>OBJ 3</td>'+              
				 '<td>RESUL 3</td>'+              
				 '<td>FECHA 3</td>'+           
				 '<td>OBJ 4</td>'+              
				 '<td>RESUL 4</td>'+              
				 '<td>FECHA 4</td>'+             
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Sap+'</td>'+
									  '<td>'+data[i].Nit+'</td>'+
									  '<td>'+data[i].Cliente+'</td>'+
									  '<td>'+data[i].Razon+'</td>'+
									  '<td>'+data[i].Depto+'</td>'+
									  '<td>'+data[i].Ciudad+'</td>'+
									  '<td>'+data[i].Obj1+'</td>'+
									  '<td>'+data[i].Res1+'</td>'+
									  '<td>'+data[i].Fecha1+'</td>'+
									  '<td>'+data[i].Obj2+'</td>'+
									  '<td>'+data[i].Res2+'</td>'+
									  '<td>'+data[i].Fecha2+'</td>'+
									  '<td>'+data[i].Obj3+'</td>'+
									  '<td>'+data[i].Res3+'</td>'+
									  '<td>'+data[i].Fecha3+'</td>'+
									  '<td>'+data[i].Obj4+'</td>'+
									  '<td>'+data[i].Res4+'</td>'+
									  '<td>'+data[i].Fecha4+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}			
	/*CASO 11 REPORTE SEMANAL DE NOVEDADES*/		
	case 11 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td>'+                                      
				 '<td>LOGROS</td>'+              
				 '<td>SITUACIONES</td>'+              
				 '<td>CLIENTES</td>'+              
				 '<td>COMPETENCIA</td>'+              
				 '<td>PRECIOS</td>'+              
				 '<td>COMPRAS</td>'+              
				 '<td>MERCADEO</td>'+              
				 '<td>CARTERA</td>'+           
				 '<td>LOGISTICA</td>'+              
				 '<td>VENDEDORES</td>'+              
				 '<td>PROVEEDORES</td>'+              
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].Logros+'</td>'+
									  '<td>'+data[i].Situaciones+'</td>'+
									  '<td>'+data[i].Clientes+'</td>'+
									  '<td>'+data[i].Competencia+'</td>'+
									  '<td>'+data[i].Precios+'</td>'+
									  '<td>'+data[i].Compras+'</td>'+
									  '<td>'+data[i].Mercadeo+'</td>'+
									  '<td>'+data[i].Cartera+'</td>'+
									  '<td>'+data[i].Logistica+'</td>'+
									  '<td>'+data[i].Vendedores+'</td>'+
									  '<td>'+data[i].Proveedores+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}					
	/*CASO 12 REPORTE SEMANAL DE NOVEDADES*/		
	case 12 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td>'+                                      
				 '<td>CONTACTADO</td>'+              
				 '<td>OBJETIVO</td>'+              
				 '<td>RESULTADO</td>'+              
				 '<td>COMPROMISOS</td>'+           
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].Contactado+'</td>'+
									  '<td>'+data[i].Objetivo+'</td>'+
									  '<td>'+data[i].Resultados+'</td>'+
									  '<td>'+data[i].Compromisos+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}							
	/*CASO 13 SEGUIMIENTO A RUTAS PRODUCTIVAS*/		
	case 13 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td><td>NOMBRE ZONA</td>'+                                      
				 '<td>VENDEDOR</td>'+              
				 '<td>PROM VISIT DIA-TOT VISIT MES</td>'+              
				 '<td>PROM HORA ING - PROM HORA SAL</td>'+              
				 '<td>HORAS LAB DIA-PROM HRS MES</td>'+           
				 '<td>% CUMP VISIT DIA-% CUMP VISIT ACUM</td>'+              
				 '<td>% OCUP DIA-% TOT OCUP MES</td>'+ 
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].NombreZona+'</td>'+
									  '<td>'+data[i].Vendedor+'</td>'+
									  '<td>'+data[i].Prom_1+'</td>'+
									  '<td>'+data[i].Prom_2+'</td>'+
									  '<td>'+data[i].Prom_3+'</td>'+
									  '<td>'+data[i].Prom_4+'</td>'+
									  '<td>'+data[i].Prom_5+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}							
	/*CASO 14 ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW*/		
	case 14 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ACCIONES</td>'+                                      
				 '<td>GenActividades</td>'+              
				 '<td>GenFecha</td>'+              
				 '<td>GenObjetivos</td>'+              
				 '<td>GenResultados</td>'+              
				 '<td>GenCompromisos</td>'+              
				 '<td>CliCodigo</td>'+              
				 '<td>CliNombre</td>'+              
				 '<td>CliTratamiento</td>'+              
				 '<td>CliPoblacion"</td>'+              
				 '<td>CliZona</td>'+           
				 '<td>CliFecha</td>'+           
				 '<td>CliObjetivos</td>'+           
				 '<td>CliResultados</td>'+           
				 '<td>CliCompromisos</td>'+           
				 '<td>TranDivision</td>'+           
				 '<td>TranFecha</td>'+           
				 '<td>TranObjetivos</td>'+           
				 '<td>TranResultados</td>'+           
				 '<td>TranCompromisos</td>'+        
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Acciones+'</td>'+
									  '<td>'+data[i].GenActividades+'</td>'+
									  '<td>'+data[i].GenFecha+'</td>'+
									  '<td>'+data[i].GenObjetivos+'</td>'+
									  '<td>'+data[i].GenResultados+'</td>'+
									  '<td>'+data[i].GenCompromisos+'</td>'+
									  '<td>'+data[i].CliCodigo+'</td>'+
									  '<td>'+data[i].CliNombre+'</td>'+
									  '<td>'+data[i].CliTratamiento+'</td>'+
									  '<td>'+data[i].CliPoblacion+'</td>'+
									  '<td>'+data[i].CliZona+'</td>'+
									  '<td>'+data[i].CliFecha+'</td>'+
									  '<td>'+data[i].CliObjetivos+'</td>'+
									  '<td>'+data[i].CliResultados+'</td>'+
									  '<td>'+data[i].CliCompromisos+'</td>'+
									  '<td>'+data[i].TranDivision+'</td>'+
									  '<td>'+data[i].TranFecha+'</td>'+
									  '<td>'+data[i].TranObjetivos+'</td>'+
									  '<td>'+data[i].TranResultados+'</td>'+
									  '<td>'+data[i].TranCompromisos+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
	/*CASO 15 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 15 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>PROVEEDOR</td>'+                                      
				 '<td>GRUPO DE</td>'+              
				 '<td>OBJETIVO</td>'+              
				 '<td>RESULTADO</td>'+              
				 '<td></td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Proveedor+'</td>'+
									  '<td>'+data[i].Grupo+'</td>'+
									  '<td>'+data[i].Objetivo+'</td>'+
									  '<td>'+data[i].Resultado+'</td>'+
									  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+ 
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
}
}  
function Guarda_gestion(caso,id_unico,id2){	
 	switch(parseInt(caso)){
	/*CASO 1 CAPACITAR A LA FUERZA DE VENTAS*/		
	case 1 : {
	var realiza   =$("#select_realiza_1").val();
	var asistente =$("#txt_asistente_1").val();
	var objetivo  =$("#Objetivo_1").val();
	var resultado =$("#Resultado_1").val();
	var oficina_usu =$("#Oficina").val();
	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Guarda_gestion',
		    caso      : caso,
			realiza   : realiza,
			asistente : asistente,
			id_unico  : id_unico,
			resultado : resultado,
			objetivo  : objetivo,
			oficina_usu : oficina_usu
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
		   if(data>0){
		     swal('Excelente','Gestion Guardada con éxito.','success');
     		 Limpiar_cajas(caso);
		   }else{
		     swal('Oops','Algo salio mal, verifica e intenta nuevamente.','error');
		   }		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}
	/*******************************************************************************/	
	/*CASO 2 GESTION DE SEGUIMIENTO DEL REPORTE EN GVR DE LAS VISITAS DE LOS EJECUTIVOS DE VENTAS*/		
	case 2 : {
	var seguimiento   =$("#seguimiento").val(); 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        		: 'Guarda_gestion',
			id_unico        : id_unico,
		    caso      		: caso,
			seguimiento     : seguimiento 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
		   if(data>0){
		     swal('Excelente','Gestion Guardada con éxito.','success');
		   }else{
		     swal('Oops','Algo salio mal, verifica e intenta nuevamente.','error');
		   }		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;
	/*******************************************************************************/
			 
	}	
	/*CASO 3 CUMPLIR LA PROGRAMACIÓN DE VISITAS*/		
	case 3 : {
	var zona   		 =$("#zona").val(); 
	var id           =$("#id_det").val(); 
	var fecha_ult    =$("#fecha_ult").val(); 
	var fecha_act    =$("#fecha_act").val(); 
	var objetivos    =$("#objetivos").val(); 
	var resultados   =$("#resultados").val(); 
	var comentarios  =$("#comentarios").val(); 
	var compromisos  =$("#compromisos").val(); 
	var cantidad     =$("#cantidad").val(); 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        		: 'Guarda_gestion',
			caso            : caso,
			id_unico        : id_unico,
			id              : id,
		    zona      		: zona,
		    fecha_ult       : fecha_ult,
		    fecha_act       : fecha_act,
		    objetivos      	: objetivos,
		    resultados      : resultados,
		    comentarios     : comentarios,
		    compromisos     : compromisos,
			cantidad        : cantidad 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
	   	    Info_gestion(caso,id_unico);
			Limpiar_cajas(caso);
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 4 LIDERAR REUNIONES CON OTRAS AREAS*/		
	case 4 : {
	var area   		  =$("#area").val(); 
	var id            =$("#id_det").val(); 
	var objetivos     =$("#objetivos").val(); 
	var resultados    =$("#resultados").val(); 
	var compromisos   =$("#compromisos").val(); 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        		: 'Guarda_gestion',
			id_unico        : id_unico,
			id              : id,
		    caso      		: caso,
			area	        : area,
			objetivos	    : objetivos,
			resultados	    : resultados,
			compromisos	    : compromisos 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){  
	   	    Info_gestion(caso,id_unico);
			Limpiar_cajas(caso);		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 5 CLIENTES PARETOS*/		
	case 5 : { 
		
	var area   		  		 =$("#area").val(); 
	var id            		 =$("#id_det").val();  
	var cod_sap  	  		 =$("#cod_sap").val(); 
	/*var nit			  		 =$("#nit_cliente").val()
	var nombre_cliente 		 =$("#nombre_cliente").val()
	var razon_social	 	 =$("#razon_social").val()
	var departamento	     =$("#departamento").val()
	var ciudad			     =$("#ciudad").val()
 	var proyectado    		 =$("#proyectado").val()     			 
	var ejecutado	  		 =$("#ejecutado").val()     				 
	var cumplimiento  		 =$("#cumplimiento").val()   			 
	var presupuesto_cartera  =$("#presu_cartera").val()   		 
	var recaudo		  		 =$("#recaudo").val()     				 
	var v_prog  		 	 =$("#v_prog").val()     			 
	var t_prog       		 =$("#t_prog").val()     			 
	var vendedor  			 =$("#vendedor").val()     				 
	var televendedor  		 =$("#televendedor").val()     			 
	var promedio_venta3  	 =$("#promedio_venta3").val()    		 
	var participacion  		 =$("#participacion").val()     			 
	var participacion_acu    =$("#participacion_acu").val()     		 
	var promedio_mes6  		 =$("#promedio_mes6").val()    			 
	var oficina  	         =$("#oficina").val()     				 
	var variacion_prom   	 =$("#variacion_prom").val()    		     
	var part  			     =$("#part").val()     	*/				 
	var fecha1  			 =$("#fecha1").val()     				 
	var obj_contacto1        =$("#obj_contacto1").val()     	 
	var resultado_contacto1  =$("#resultado_contacto1").val()     	 
	var fecha2  			 =$("#fecha2").val()    					 
	var obj_contacto2        =$("#obj_contacto2").val()     	 
	var resultado_contacto2  =$("#resultado_contacto2").val()     	 
	var fecha3       		 =$("#fecha3").val()     				 
	var obj_contacto3	     =$("#obj_contacto3").val()    		 
	var resultado_contacto3  =$("#resultado_contacto3").val()     	 
	var fecha4 	             =$("#fecha4").val()     				 
	var obj_contacto4        =$("#obj_contacto4").val()    		 
	var resultado_contacto4  =$("#resultado_contacto4").val() 
	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        			  : 'Guarda_gestion',
			id_unico        	  : id_unico,
			id              	  : id,
		    caso      			  : caso,
 			cod_sap  	  		  : cod_sap,/*
			nombre_cliente 	  	  :	nombre_cliente, 
			razon_social	      :	razon_social, 
			departamento	      :	departamento, 
			ciudad			      :	ciudad, 
			nit			  	  	  :	nit, 
			proyectado    		  : proyectado,	 
			ejecutado	  		  : ejecutado,		 
			cumplimiento  		  : cumplimiento,	 
			presupuesto_cartera   : presupuesto_cartera,   		 
			recaudo		  	      :	recaudo, 	 
			v_prog  		      : v_prog,
			t_prog       		  : t_prog,	 
			vendedor  			  : vendedor,	 
			televendedor  		  : televendedor,	 
			promedio_venta3  	  : promedio_venta3,	 
			participacion  	      :	participacion, 		 
			participacion_acu     : participacion_acu,   		 
			promedio_mes6  	      :	promedio_mes6, 	 
			oficina  	          : oficina, 	 
			variacion_prom   	  : variacion_prom, 	     
			part  			      : part,*/	 
			fecha1  			  : fecha1,	 
			obj_contacto1    	  : obj_contacto1,    	 
			resultado_contacto1   : resultado_contacto1,      	 
			fecha2  			  : fecha2, 		 
			obj_contacto2    	  : obj_contacto2,     	 
			resultado_contacto2   : resultado_contacto2,    	 
			fecha3       		  : fecha3,	 
			obj_contacto3	  	  : obj_contacto3,  		 
			resultado_contacto3   : resultado_contacto3,      	 
			fecha4 	              : fecha4,     	 
			obj_contacto4    	  : obj_contacto4,    		 
			resultado_contacto4   :  resultado_contacto4
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
			 console.log(data)
	   	    Info_gestion(caso,id_unico);
			Limpiar_cajas(caso);		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 6 PROPUESTA DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LAS RELACION CON CLIENTES*/		
	case 6 : {
	var propuesta	 =$("#propuesta").val(); 
	var id           =$("#id_det").val(); 
	var area         =$("#area").val(); 
	var responsables =$("#responsables").val(); 
	var resultados   =$("#resultados").val(); 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        		: 'Guarda_gestion',
			caso            : caso,
			id_unico        : id_unico,
			id              : id,
		    propuesta       : propuesta,
		    area            : area,
		    responsables    : responsables,
		    resultados      : resultados
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
	   	    Info_gestion(caso,id_unico);
			Limpiar_cajas(caso);
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}
	/*CASO 7 REALIZAR ACOMPAÑAMIENTO A EJECUTIVOS DE VENTA EN SUS ZONAS DE TRABAJO*/		
	case 7 : { 
	var vendedor  =$("#vendedor").val(); 
	var p1  =$("#p1").val(); 
	var p2  =$("#p2").val(); 
	var p3  =$("#p3").val(); 
	var p4  =$("#p4").val(); 
	var p5  =$("#p5").val(); 
	var p6  =$("#p6").val(); 
	var p7  =$("#p7").val(); 
	var p8  =$("#p8").val(); 
	var p9  =$("#p9").val(); 
	var p10  =$("#p10").val(); 
	var p11  =$("#p11").val(); 
	var p12  =$("#p12").val(); 
	var p13  =$("#p13").val(); 
	var p14  =$("#p14").val(); 
	var p15  =$("#p15").val(); 
	var p16  =$("#p16").val(); 
	var p17  =$("#p17").val(); 
	var p18  =$("#p18").val(); 
	var p19  =$("#p19").val();   
	var oficina_usu  =$("#oficina_usu").val();   
	
		//alert(id_unico+' '+id2)
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	: 'Guarda_gestion',
			caso    : caso,
			id_unico      : id_unico,
			vendedor      : vendedor,
			oficina_usu : oficina_usu,
			id      : id2,
		    p1      : p1,
		    p2      : p2,
		    p3      : p3,
		    p4      : p4,
		    p5      : p5,
		    p6      : p6,
		    p7      : p7,
		    p8      : p8,
		    p9      : p9,
		    p10     : p10,
		    p11     : p11,
		    p12     : p12,
		    p13     : p13,
		    p14     : p14,
		    p15     : p15,
		    p16     : p16,
		    p17     : p17,
		    p18     : p18,
		    p19     : p19
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){
			 console.log(data)
			 
 	   	    Info_gestion(caso,id2);
 	   	    Info_gestion(3,id_unico);
			//Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 8 REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS*/		
	case 8 : { 
	var analisis  =$("#analisis").val(); 
	var acciones  =$("#acciones").val(); 
	var producto  =$("#producto").val(); 	
	var id        =$("#id_det").val(); 

	var responsables  =$("#responsables").val(); 
		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	: 'Guarda_gestion',
			caso    : caso,
			id_unico      : id_unico,
			id      : id,
			producto      : producto,
			analisis      : analisis,
		    acciones      : acciones,
		    responsables  : responsables 
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
	/*CASO 9 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 9 : { 
	var proveedor  =$("#proveedor").val(); 
	var grupo  	   =$("#grupo").val(); 
	var id  	   =$("#id_det").val(); 
	var objetivo   =$("#objetivo").val(); 	
	var resultado  =$("#resultado").val(); 		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   : 'Guarda_gestion',
			caso       : caso,
			id_unico   : id_unico,
			id         : id,
			proveedor  : proveedor,
			grupo      : grupo,
		    objetivo   : objetivo,
		    resultado  : resultado 
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
	/*CASO 10 REALIZAR NEGOCIACIONES CON CLIENTES.*/		
	case 10 : { 	
	var id  	   =$("#id_det").val(); 
	var sap        =$("#cod_sap").val(); 
	var nit  	   =$("#nit").val(); 
	var cliente	   =$("#cliente").val(); 
	var razon      =$("#razon").val(); 	
	var depto      =$("#depto").val(); 	
	var ciudad     =$("#ciudad").val(); 	
	var obj1       =$("#obj1").val(); 	
	var resultado1 =$("#resultado1").val(); 	
	var fecha1     =$("#fecha1").val(); 	 	
	var obj2       =$("#obj2").val(); 	
	var resultado2 =$("#resultado2").val(); 	
	var fecha2     =$("#fecha2").val(); 	 	
	var obj3       =$("#obj3").val(); 	
	var resultado3 =$("#resultado3").val(); 	
	var fecha3     =$("#fecha3").val(); 	 	
	var obj4       =$("#obj4").val(); 	
	var resultado4 =$("#resultado4").val(); 	
	var fecha4     =$("#fecha4").val(); 	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   : 'Guarda_gestion',
			caso       : caso,
			id_unico   : id_unico,
			id         : id,
			sap        : sap,
			nit        : nit,
		    cliente    : cliente,
		    razon      : razon,
		    depto      : depto,
		    ciudad     : ciudad,
		    obj1       : obj1,
		    resultado1 : resultado1,
		    fecha1     : fecha1,
		    obj2       : obj2,
		    resultado2 : resultado2,
		    fecha2     : fecha2,
		    obj3       : obj3,
		    resultado3 : resultado3,
		    fecha3     : fecha3,
		    obj4       : obj4,
		    resultado4 : resultado4,
		    fecha4     : fecha4
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}				
	/*CASO 11 REPORTE SEMANAL DE NOVEDADES.*/		
	case 11 : { 	
	var id  	    =$("#id_det").val(); 
	var zona        =$("#zona").val(); 
	var logros      =$("#logros").val(); 
	var situaciones =$("#situaciones").val(); 
	var clientes    =$("#clientes").val(); 	
	var competencia =$("#competencia").val(); 	
	var precios     =$("#precios").val(); 	
	var compras     =$("#compras").val(); 	
	var mercadeo    =$("#mercadeo").val(); 	
	var cartera     =$("#cartera").val(); 	 	
	var logistica   =$("#logistica").val(); 	
	var vendedores  =$("#vendedores").val(); 	
	var proveedores =$("#proveedores").val();  
		if(zona=='' || situaciones=='' || clientes=='' || competencia=='' || precios=='' || compras=='' || mercadeo=='' || cartera=='' || logistica=='' || vendedores=='' || proveedores=='')
			{
			 swal('Oops','Algo salio mal, verifica que toda la informacion este diligenciada.','error');
			} else{
				
		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   	: 'Guarda_gestion',
			caso       	: caso,
			id_unico   	: id_unico,
			id         	: id,
			zona        : zona,
			logros      : logros,
		    situaciones : situaciones,
		    clientes    : clientes,
		    competencia : competencia,
		    precios     : precios,
		    compras     : compras,
		    mercadeo 	: mercadeo,
		    cartera     : cartera,
		    logistica   : logistica,
		    vendedores  : vendedores,
		    proveedores : proveedores 
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	});
	   }	break;}			
	/*CASO 12 REPORTE SEMANL DE NOVEDADES.*/		
	case 12 : { 	
	var id  	    =$("#id_det").val(); 
	var zona        =$("#zona").val(); 
	var contactado      =$("#contactado").val(); 
	var objetivos =$("#objetivos").val(); 
	var resultados    =$("#resultados").val(); 	
	var compromisos =$("#compromisos").val();		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   	: 'Guarda_gestion',
			caso       	: caso,
			id_unico   	: id_unico,
			id         	: id,
			zona        : zona,
			contactado      : contactado,
		    objetivos : objetivos,
		    resultados    : resultados,
		    compromisos : compromisos 
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}						
	/*CASO 13 SEGUIMIENTO A RUTAS PRODUCTIVAS.*/		
	case 13 : { 	
	var id  	    		=$("#id_det").val(); 
	var zona            	=$("#zona").val(); 
	var nombrezona          =$("#Nombre_zona").val(); 
	var vendedor            =$("#vendedor").val(); 
	var Prom_1 				=$("#Prom_1").val(); 
	var Prom_2				=$("#Prom_2").val(); 
	var Prom_3 				=$("#Prom_3").val(); 
	var Prom_4 				=$("#Prom_4").val(); 
	var Prom_5 				=$("#Prom_5").val();
	if( id!='' && Prom_1 != '' || Prom_2 != '' || Prom_3 != '' || Prom_4 != '' || Prom_5 != '' ){
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   	: 'Guarda_gestion',
			caso       	: caso,
			id_unico   	: id_unico,
			id         	: id,
			zona        : zona,
			nombrezona        : nombrezona,
			vendedor    : vendedor,
		    Prom_1 		: Prom_1,
		    Prom_2 		: Prom_2,
		    Prom_3 		: Prom_3,
		    Prom_4 		: Prom_4,
		    Prom_5 		: Prom_5 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); 
			}else
	if( id==''){
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   	: 'Guarda_gestion',
			caso       	: caso,
			id_unico   	: id_unico,
			id         	: id,
			zona        : zona,
			vendedor    : vendedor,
		    Prom_1 		: Prom_1,
		    Prom_2 		: Prom_2,
		    Prom_3 		: Prom_3,
		    Prom_4 		: Prom_4,
		    Prom_5 		: Prom_5 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); 
			}
		else{
			swal('Oops','Se debe diligenciar minimo una gestion.','warning');
		}
	break;}								
	/*CASO 14 ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW.*/		
	case 14 : { 
		Valida_limpia_caso14();
	var id  	    		=$("#id_det").val(); 
	var acciones        	=$("#acciones").val(); 
	var GenActividades      =$("#GenActividades").val(); 
	var GenFecha 			=$("#GenFecha").val(); 
	var GenObjetivos    	=$("#GenObjetivos").val(); 	
	var GenResultados 		=$("#GenResultados").val();
	var GenCompromisos 		=$("#GenCompromisos").val();
	var CliCodigo 			=$("#CliCodigo").val();
	var CliNombre 			=$("#CliNombre").val();
	var CliTratamiento 		=$("#CliTratamiento").val();
	var CliPoblacion 		=$("#CliPoblacion").val();
	var CliZona 			=$("#CliZona").val();
	var CliFecha 			=$("#CliFecha").val();
	var CliObjetivos 		=$("#CliObjetivos").val();
	var CliResultados 		=$("#CliResultados").val();
	var CliCompromisos		=$("#CliCompromisos").val();
	var TranDivision 		=$("#TranDivision").val();
	var TranFecha 			=$("#TranFecha").val();
	var TranObjetivos 		=$("#TranObjetivos").val();
	var TranResultados 		=$("#TranResultados").val();
	var TranCompromisos 	=$("#TranCompromisos").val();
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   	: 'Guarda_gestion',
			caso       	: caso,
			id_unico   	: id_unico,
			id         	: id,
			acciones        : acciones,
			GenActividades      : GenActividades,
		    GenFecha : GenFecha,
		    GenObjetivos    : GenObjetivos,
		    GenResultados : GenResultados,
		    GenCompromisos : GenCompromisos,
		    CliCodigo : CliCodigo,
		    CliNombre : CliNombre,
		    CliTratamiento : CliTratamiento,
		    CliPoblacion : CliPoblacion,
		    CliZona : CliZona,
		    CliFecha : CliFecha,
		    CliObjetivos : CliObjetivos,
		    CliResultados : CliResultados,
		    CliCompromisos : CliCompromisos,
		    TranDivision : TranDivision,
		    TranFecha : TranFecha,
		    TranObjetivos : TranObjetivos,
		    TranResultados : TranResultados,
		    TranCompromisos : TranCompromisos
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){
  			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
		
	/*CASO 15 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 15 : { 
	var proveedor  =$("#proveedor").val(); 
	var grupo  	   =$("#grupo").val(); 
	var id  	   =$("#id_det").val(); 
	var objetivo   =$("#objetivo").val(); 	
	var resultado  =$("#resultado").val(); 		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op  	   : 'Guarda_gestion',
			caso       : caso,
			id_unico   : id_unico,
			id         : id,
			proveedor  : proveedor,
			grupo      : grupo,
		    objetivo   : objetivo,
		    resultado  : resultado 
			 
		 }),
		 dataType: "html",
		 async:false,
		 success: function(data){ 
 			  Info_gestion(caso,id_unico);
			  Limpiar_cajas(caso); 
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}				
}BuscarProgramados()
}
function Info_vergestion(caso,id_unico){	
 	switch(parseInt(caso)){
	/*CASO 1 CAPACITAR A LA FUERZA DE VENTAS*/		
	case 1 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 
	     $("#select_realiza_1").val(data[0].Realiza);  			 
	     $("#txt_asistente_1").val(data[0].Nombre_asistentes);   
	     $("#Objetivo_1").val(data[0].Objetivo); 
	     $("#Resultado_1").val(data[0].Resultado);  
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;
	/*******************************************************************************/
			 
	}
	/*CASO 2 CONTROLAR A TRAVÉS DE GVR LAS VISITAS DE LOS EJECUTIVOS DE VENTA A CLIENTES*/		
	case 2 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 
	     $("#seguimiento").val(data[0].Seguimiento); 
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;
	/*******************************************************************************/
			 
	}
	/*CASO 3 CUMPLIR LA PROGRAMACIÓN DE VISITAS*/		
	case 3 : {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td>'+                                      
				 '<td>FECHA ACOMPAÑA ANT</td>'+              
				 '<td>FECHA ACOMPAÑA ACT</td>'+              
				 '<td>OBJETIVOS</td>'+              
				 '<td>RESULTADOS</td>'+              
				 '<td>COMENTARIOS</td>'+              
				 '<td>COMPROMISOS</td>'+              
				 '<td>CANT CLI</td>'+              
 				 '<td>GESTION</td>'+              
				'</tr>';
			 var subgestion='';
		 for(var i=0; i<=data.length-1; i++){ 
			 if(data[i].Subgestion==1){
 				 subgestion='<span style="color:green;  font-size:40px;" class="glyphicon glyphicon-list-alt" aria-hidden="true" title="Realizaste la calificacion del vendedor, click para editarla.">';
			 }else {
		     subgestion='<span style="color:red;  font-size:40px;" class="glyphicon glyphicon-list-alt" aria-hidden="true" title="No realizaste la calificacion del vendedor, click para realizarla.">';

			 }
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].Fecha_ult+'</td>'+
									  '<td>'+data[i].Fecha_act+'</td>'+
									  '<td>'+data[i].Objetivos+'</td>'+
									  '<td>'+data[i].Resultados+'</td>'+
									  '<td>'+data[i].Comentarios+'</td>'+
									  '<td>'+data[i].Compromisos+'</td>'+
									  '<td>'+data[i].Cantidad+'</td>'+
					  				  '<td onclick="$(\'#ModalGestion2\').modal(\'show\');">'+subgestion+'</span></td>'+
									'</tr>';							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	 
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}
	/*CASO 4 LIDERAR REUNIONES CON OTRAS AREAS*/		
	case 4 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
 			 
	      var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+                                   
				 '<td>Area</td>'+              
				 '<td>Objetivos</td>'+              
				 '<td>Resultados</td>'+              
				 '<td>Compromisos</td>'+            
 				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
			 tabla+='<tr>'+
					  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
					  '<td style = "display:none">'+data[i].Id+'</td>'+
					  '<td>'+data[i].Area+'</td>'+
					  '<td>'+data[i].Objetivos+'</td>'+
					  '<td>'+data[i].Resultados+'</td>'+
					  '<td>'+data[i].Compromisos+'</td>'+
 					'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 5 CLIENTES PARETOS*/		
	case 5 : {		
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
 			 
	     var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+
				  '<td>COD SAP</td>'+
				  '<td>NIT</td>'+
				  '<td>CLIENTE</td>'+
				  '<td>RAZON SOCIAL</td>'+
				  '<td>DEPARTAMENTO</td>'+
				  '<td>CIUDAD</td>'+
				  '<td>PROYECTADO</td>'+
				  '<td>EJECUTADO</td>'+
				  '<td>% CUMP</td>'+
				  '<td>PRESU CARTERA</td>'+
				  '<td>RECAUDO</td>'+
				  '<td>V PROG</td>'+
				  '<td>T PROG</td>'+
				  '<td>VENDEDOR</td>'+
				  '<td>TELEVENDEDOR</td>'+
				  '<td>PROM VENTA 3 MESES</td>'+
				  '<td>PARTICIPACION</td>'+
				  '<td>PARTIC ACUM</td>'+
				  '<td>PROM VENTA 6 MES</td>'+
				  '<td>OFICINA</td>'+
				  '<td>VARIACION VS PROM</td>'+
				  '<td>PART</td>'+
				  '<td>FECHA1</td>'+
				  '<td>OBJETIVO CONTACTO1</td>'+
				  '<td>RESULTADO CONTACTO1</td>'+
				  '<td>FECHA2</td>'+
				  '<td>OBJETIVO CONTACTO2</td>'+
				  '<td>RESULTADO CONTACTO2</td>'+
				  '<td>FECHA3</td>'+
				  '<td>OBJETIVO CONTACTO3</td>'+
				  '<td>RESULTADO CONTACTO3</td>'+
				  '<td>FECHA4</td>'+
				  '<td>OBJETIVO CONTACTO4</td>'+
				  '<td>RESULTADO CONTACTO4</td>'+ 
				 '<td>BORRA</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
			 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
					  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
					  '<td style = "display:none">'+data[i].Id+'</td>'+
					  '<td>'+data[i].Codigo_sap+'</td>'+
					  '<td>'+data[i].Nit+'</td>'+
					  '<td>'+data[i].Nombre_cliente+'</td>'+
					  '<td>'+data[i].Razon_social+'</td>'+
					  '<td>'+data[i].Departamento+'</td>'+
					  '<td>'+data[i].Ciudad+'</td>'+
					  '<td>'+data[i].Proyectado+'</td>'+
					  '<td>'+data[i].Ejecutado+'</td>'+
					  '<td>'+data[i].Cumplimiento+'</td>'+
					  '<td>'+data[i].Presupuesto_cartera+'</td>'+
					  '<td>'+data[i].Recaudo+'</td>'+
					  '<td>'+data[i].V_prog+'</td>'+
					  '<td>'+data[i].T_prog+'</td>'+
					  '<td>'+data[i].Vendedor+'</td>'+
					  '<td>'+data[i].Televendedor+'</td>'+
					  '<td>'+data[i].Promedio_venta3+'</td>'+
					  '<td>'+data[i].Participacion+'</td>'+
					  '<td>'+data[i].Participacion_acu+'</td>'+
					  '<td>'+data[i].Promedio_mes6+'</td>'+
					  '<td>'+data[i].Oficina+'</td>'+
					  '<td>'+data[i].Variacion_prom+'</td>'+
					  '<td>'+data[i].Part+'</td>'+
					  '<td>'+data[i].Fecha1+'</td>'+
					  '<td>'+data[i].Objetivo_contacto1+'</td>'+
					  '<td>'+data[i].Resultado_contacto1+'</td>'+
					  '<td>'+data[i].Fecha2+'</td>'+
					  '<td>'+data[i].Objetivo_contacto2+'</td>'+
					  '<td>'+data[i].Resultado_contacto2+'</td>'+
					  '<td>'+data[i].Fecha3+'</td>'+
					  '<td>'+data[i].Objetivo_contacto3+'</td>'+
					  '<td>'+data[i].Resultado_contacto3+'</td>'+
					  '<td>'+data[i].Fecha4+'</td>'+
					  '<td>'+data[i].Objetivo_contacto4+'</td>'+
					  '<td>'+data[i].Resultado_contacto4+'</td>'+
					  '<td onclick="EliminarSubgestiones(this)"><span style="color:red; font-size:40px;" class="glyphicon glyphicon-remove" aria-hidden="true" title="Eliminar"></span></td>'+
					'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 6 PROPUESTA DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LAS RELACION CON CLIENTES*/		
	case 6: {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			 var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>FECHA PROP</td>'+                                      
				 '<td>PROPUESTA</td>'+              
				 '<td>AREA INFLUENCIADA</td>'+              
				 '<td>RESPONSABLE Y PARTICIPANTES</td>'+              
				 '<td>RESULTADO</td>'+            
 				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
			 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
					  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
					  '<td style = "display:none">'+data[i].Id+'</td>'+
					  '<td>'+data[i].Fecha+'</td>'+
					  '<td>'+data[i].Propuesta+'</td>'+
					  '<td>'+data[i].Area+'</td>'+
					  '<td>'+data[i].Responsables+'</td>'+
					  '<td>'+data[i].Resultados+'</td>'+
					'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla); 	 
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
	/*CASO 7 CUMPLIR LA PROGRAMACIÓN DE VISITAS*/		
	case 7 : {	
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 			 
	     $("#vendedor").val(data[0].Vendedor); 
	     $("#p1").val(data[0].p1); 
	     $("#p2").val(data[0].p2); 
	     $("#p3").val(data[0].p3); 
	     $("#p4").val(data[0].p4); 
	     $("#p5").val(data[0].p5); 
	     $("#p6").val(data[0].p6); 
	     $("#p7").val(data[0].p7); 
	     $("#p8").val(data[0].p8); 
	     $("#p9").val(data[0].p9); 
	     $("#p10").val(data[0].p10); 
	     $("#p11").val(data[0].p11); 
	     $("#p12").val(data[0].p12); 
	     $("#p13").val(data[0].p13); 
	     $("#p14").val(data[0].p14); 
	     $("#p15").val(data[0].p15); 
	     $("#p16").val(data[0].p16); 
	     $("#p17").val(data[0].p17); 
	     $("#p18").val(data[0].p18); 		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}
	/*CASO 8 REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS*/		
	case 8 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>PRODUCTO O MARCAS</td>'+                                      
				 '<td>ANALISIS</td>'+              
				 '<td>ACCIONES</td>'+              
				 '<td>RESPONSABLES</td>'+              
				 '<td>FECHA</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Producto+'</td>'+
									  '<td>'+data[i].Analisis+'</td>'+
									  '<td>'+data[i].Acciones+'</td>'+
									  '<td>'+data[i].Responsables+'</td>'+
									  '<td>'+data[i].Fecha+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
	/*CASO 9 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 9 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>PROVEEDOR</td>'+                                      
				 '<td>GRUPO DE</td>'+              
				 '<td>OBJETIVO</td>'+              
				 '<td>RESULTADO</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Proveedor+'</td>'+
									  '<td>'+data[i].Grupo+'</td>'+
									  '<td>'+data[i].Objetivo+'</td>'+
									  '<td>'+data[i].Resultado+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}			
	/*CASO 10 REALIZAR NEGOCIACIONES CON CLIENTES.*/		
	case 10 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>SAP</td>'+                                      
				 '<td>NIT</td>'+              
				 '<td>CLIENTE</td>'+              
				 '<td>RAZON SOCIAL</td>'+              
				 '<td>DEPTO</td>'+              
				 '<td>CIUDAD</td>'+              
				 '<td>OBJ 1</td>'+              
				 '<td>RESUL 1</td>'+              
				 '<td>FECHA 1</td>'+           
				 '<td>OBJ 2</td>'+              
				 '<td>RESUL 2</td>'+              
				 '<td>FECHA 2</td>'+           
				 '<td>OBJ 3</td>'+              
				 '<td>RESUL 3</td>'+              
				 '<td>FECHA 3</td>'+           
				 '<td>OBJ 4</td>'+              
				 '<td>RESUL 4</td>'+              
				 '<td>FECHA 4</td>'+             
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Sap+'</td>'+
									  '<td>'+data[i].Nit+'</td>'+
									  '<td>'+data[i].Cliente+'</td>'+
									  '<td>'+data[i].Razon+'</td>'+
									  '<td>'+data[i].Depto+'</td>'+
									  '<td>'+data[i].Ciudad+'</td>'+
									  '<td>'+data[i].Obj1+'</td>'+
									  '<td>'+data[i].Res1+'</td>'+
									  '<td>'+data[i].Fecha1+'</td>'+
									  '<td>'+data[i].Obj2+'</td>'+
									  '<td>'+data[i].Res2+'</td>'+
									  '<td>'+data[i].Fecha2+'</td>'+
									  '<td>'+data[i].Obj3+'</td>'+
									  '<td>'+data[i].Res3+'</td>'+
									  '<td>'+data[i].Fecha3+'</td>'+
									  '<td>'+data[i].Obj4+'</td>'+
									  '<td>'+data[i].Res4+'</td>'+
									  '<td>'+data[i].Fecha4+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}			
	/*CASO 11 REPORTE SEMANAL DE NOVEDADES*/		
	case 11 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td>'+                                      
				 '<td>LOGROS</td>'+              
				 '<td>SITUACIONES</td>'+              
				 '<td>CLIENTES</td>'+              
				 '<td>COMPETENCIA</td>'+              
				 '<td>PRECIOS</td>'+              
				 '<td>COMPRAS</td>'+              
				 '<td>MERCADEO</td>'+              
				 '<td>CARTERA</td>'+           
				 '<td>LOGISTICA</td>'+              
				 '<td>VENDEDORES</td>'+              
				 '<td>PROVEEDORES</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].Logros+'</td>'+
									  '<td>'+data[i].Situaciones+'</td>'+
									  '<td>'+data[i].Clientes+'</td>'+
									  '<td>'+data[i].Competencia+'</td>'+
									  '<td>'+data[i].Precios+'</td>'+
									  '<td>'+data[i].Compras+'</td>'+
									  '<td>'+data[i].Mercadeo+'</td>'+
									  '<td>'+data[i].Cartera+'</td>'+
									  '<td>'+data[i].Logistica+'</td>'+
									  '<td>'+data[i].Vendedores+'</td>'+
									  '<td>'+data[i].Proveedores+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}					
	/*CASO 12 REPORTE SEMANAL DE NOVEDADES*/		
	case 12 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td><td>NOMBRE ZONA</td>'+                                      
				 '<td>CONTACTADO</td>'+              
				 '<td>OBJETIVO</td>'+              
				 '<td>RESULTADO</td>'+              
				 '<td>COMPROMISOS</td>'+           
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].NombreZona+'</td>'+
									  '<td>'+data[i].Contactado+'</td>'+
									  '<td>'+data[i].Objetivo+'</td>'+
									  '<td>'+data[i].Resultados+'</td>'+
									  '<td>'+data[i].Compromisos+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}							
	/*CASO 13 SEGUIMIENTO A RUTAS PRODUCTIVAS*/		
	case 13 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ZONA</td>'+                                      
				 '<td>VENDEDOR</td>'+              
				 '<td>PROM VISIT DIA-TOT VISIT MES</td>'+              
				 '<td>PROM HORA ING - PROM HORA SAL</td>'+              
				 '<td>HORAS LAB DIA-PROM HRS MES</td>'+           
				 '<td>% CUMP VISIT DIA-% CUMP VISIT ACUM</td>'+              
				 '<td>% OCUP DIA-% TOT OCUP MES</td>'+ 
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr ondblclick="EditarSubgestiones(this)">'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Zona+'</td>'+
									  '<td>'+data[i].Vendedor+'</td>'+
									  '<td>'+data[i].Prom_1+'</td>'+
									  '<td>'+data[i].Prom_2+'</td>'+
									  '<td>'+data[i].Prom_3+'</td>'+
									  '<td>'+data[i].Prom_4+'</td>'+
									  '<td>'+data[i].Prom_5+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}							
	/*CASO 14 ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW*/		
	case 14 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>ACCIONES</td>'+                                      
				 '<td>GenActividades</td>'+              
				 '<td>GenFecha</td>'+              
				 '<td>GenObjetivos</td>'+              
				 '<td>GenResultados</td>'+              
				 '<td>GenCompromisos</td>'+              
				 '<td>CliCodigo</td>'+              
				 '<td>CliNombre</td>'+              
				 '<td>CliTratamiento</td>'+              
				 '<td>CliPoblacion"</td>'+              
				 '<td>CliZona</td>'+           
				 '<td>CliFecha</td>'+           
				 '<td>CliObjetivos</td>'+           
				 '<td>CliResultados</td>'+           
				 '<td>CliCompromisos</td>'+           
				 '<td>TranDivision</td>'+           
				 '<td>TranFecha</td>'+           
				 '<td>TranObjetivos</td>'+           
				 '<td>TranResultados</td>'+           
				 '<td>TranCompromisos</td>'+        
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Acciones+'</td>'+
									  '<td>'+data[i].GenActividades+'</td>'+
									  '<td>'+data[i].GenFecha+'</td>'+
									  '<td>'+data[i].GenObjetivos+'</td>'+
									  '<td>'+data[i].GenResultados+'</td>'+
									  '<td>'+data[i].GenCompromisos+'</td>'+
									  '<td>'+data[i].CliCodigo+'</td>'+
									  '<td>'+data[i].CliNombre+'</td>'+
									  '<td>'+data[i].CliTratamiento+'</td>'+
									  '<td>'+data[i].CliPoblacion+'</td>'+
									  '<td>'+data[i].CliZona+'</td>'+
									  '<td>'+data[i].CliFecha+'</td>'+
									  '<td>'+data[i].CliObjetivos+'</td>'+
									  '<td>'+data[i].CliResultados+'</td>'+
									  '<td>'+data[i].CliCompromisos+'</td>'+
									  '<td>'+data[i].TranDivision+'</td>'+
									  '<td>'+data[i].TranFecha+'</td>'+
									  '<td>'+data[i].TranObjetivos+'</td>'+
									  '<td>'+data[i].TranResultados+'</td>'+
									  '<td>'+data[i].TranCompromisos+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
	/*CASO 15 REALIZAR NEGOCIACIONES CON PROVEEDORES.*/		
	case 15 : {	 
	 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
		    op        : 'Info_gestion',
		    caso      : caso,
			id_unico  : id_unico
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
			  var tabla='<tr>'+
				 '<td style = "display:none">id pro</td>'+                                      
				 '<td style = "display:none">sub id</td>'+'<td>PROVEEDOR</td>'+                                      
				 '<td>GRUPO DE</td>'+              
				 '<td>OBJETIVO</td>'+              
				 '<td>RESULTADO</td>'+              
				'</tr>';
		 for(var i=0; i<=data.length-1; i++){
							 tabla+='<tr>'+
									  '<td style = "display:none">'+data[i].Id_prog_comercial+'</td>'+
									  '<td style = "display:none">'+data[i].Id+'</td>'+
									  '<td>'+data[i].Proveedor+'</td>'+
									  '<td>'+data[i].Grupo+'</td>'+
									  '<td>'+data[i].Objetivo+'</td>'+
									  '<td>'+data[i].Resultado+'</td>'+
									'</tr>';
							 
						 }											
		   $("#body_gestion3").empty();
     	   $("#body_gestion3").append(tabla);  
 		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}		
}
}  
function VerGestiones(caso,id_unico,id2){
    var titulo	= ''; 
    var tabla	= '';
	var botones	= '';
	var datos	= '';
    switch(parseInt(caso)){
						case 1 : { 
							titulo='CAPACITAR A LA FUERZA DE VENTAS';
							tabla='<input type="hidden" id="caso" value="1"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr>'+
									 ' <td></td>'+
									  '<select class="form-control" id="select_realiza_1">'+
										'<option value="EN GRUPO">EN GRUPO</option>'+
										'<option value="INDIVIDUAL">INDIVIDUAL</option>'+
								  '</select>'+
									'<tr>'+
									'</tr>'+
									  '<td>NOMBRE ASISTENTES</td>'+
									  '<td><input type="text" id="txt_asistente_1" class="form-control"></td>'+
									'</tr>'+
									'<tr>'+
									 ' <td>OBJETIVO</td>'+
									  '<td><textarea id="Objetivo_1" class="notas" placeholder="Escriba el objetivo"></textarea></td>'+
									'</tr>'+
									'<tr>'+ 
									  '<td>RESULTADO</td>'+
									  '<td><textarea id="Resultado_1" class="notas" placeholder="Escriba el resultado"></textarea></td>'+
									'</tr>'+                  
 								   '</tbody>'+
								  '</table>';
								  botones=''+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break; 
						case 2 : { 
							titulo='GESTION DE SEGUIMIENTO DEL REPORTE EN ADG DE LAS VISITAS DE LOS EJECUTIVOS DE VENTAS';
							tabla='<input type="hidden" id="caso" value="2"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr>'+
									 ' <td>Se realizo el seguimiento de manera:</td>'+
									  '<td><select class="form-control" id="seguimiento">'+
										'<option value="TOTAL EJECUTIVOS">TOTAL EJECUTIVOS</option>'+
										'<option value="PARCIALMENTE">PARCIALMENTE</option>'+
										'<option value="NO REALIZADO">NO REALIZADO</option>'+
								  '</select></td>'+             
								   '</tbody>'+
								  '</table>';
								  botones='';

						}break; 						
						case 3 : { 
							titulo='CUMPLIR LA PROGRAMACIÓN DE VISITAS';
							tabla='<input type="text" id="caso" value="3"><table class="form" width="100%">'+
									 '<input type="hidden" id="id"><input type="hidden" id="id_det">'+
									 '<table class="form" width="100%">'+							 					   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';
								  botones='';

						}break;								
						case 4 : { 
							titulo='LIDERAR REUNIONES CON OTRAS AREAS';
							tabla='<input type="hidden" id="caso" value="4"><table class="form" width="100%">'+
								  '<input type="hidden" id="id"><input type="hidden" id="id_det">';
										
								 tabla +='<table class="form" width="100%">'+							 							   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';	 					  
								  botones='';

						}break;   						
						 
						case 5 : { 
								titulo='Mantener relaciones directas con los clientes Pareto, en especial del Grupo de droguerías';
								tabla='<input type="hidden" id="caso" value="5"><input type="hidden" id="id"><input type="hidden" id="id_det">';
								tabla +='<table class="form" width="100%">'+							 							   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';	 					  
								  botones='';
							}break;						
						case 6 : { 
							titulo='PROPUESTAS DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LA RELACIÓN CON EL CLIENTE';
							tabla='<input type="hidden" id="caso" value="6"><input type="hidden" id="id"><input type="hidden" id="id_det">';
							tabla +='<table class="form" width="100%">'+							 							   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';	 					  
								  botones='';

						}break;   						
						case 7 : { /*ESTE CASO DEPENDE Y SE EJECUTA SOLO DESDE EL SUBCASO CONTENIDO EN CASO 3*/
							titulo='Realizar acompañamiento a ejecutivos de venta en sus zonas de trabajo';
							tabla='<table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>NOMBRE DEL VENDEDOR</td>'+
										  '<td colspan="2"><input type="text" id="vendedor" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+                                            
										  '<td>SU PRESENTACION PERSONAL ES ADECUADA</td>'+
											'<td><select class="form-control" id="p1"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>PREPARA LAS VISITAS DE SUS CLIENTES</td>'+
											'<td><select class="form-control" id="p2"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>SE COMUNICA CON SU TELEVENDEDOR</td>'+
											'<td><select class="form-control" id="p3"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>CONOCE EL PLAN DE TRABAJO DEL TELEVENDEDOR</td>'+
											'<td><select class="form-control" id="p4"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>PROGRAMA POR FRECUENCIA Y CERCANIA LA VISITA A SUS CLIENTES</td>'+
											'<td><select class="form-control" id="p5"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>MANTIENE OPTIMAS RELACIONES CON SUS CLIENTES</td>'+
											'<td><select class="form-control" id="p6"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>CONOCE Y MUESTRA INTERÉS POR LAS NECESIDADES DEL CLIENTE</td>'+
											'<td><select class="form-control" id="p7"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REPORTA LAS VISITAS EN TIEMPO REAL EN EL ADG</td>'+
											'<td><select class="form-control" id="p8"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REALIZA INVITACIONES A LOS EVENTOS DE MERCADEO</td>'+
											'<td><select class="form-control" id="p9"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>OFRECE LAS OFERTAS Y PROMOCIONES</td>'+
											'<td><select class="form-control" id="p10"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>EFECTUA ASESORÍA COMERCIAL OFRECIENDO EL PORTAFOLIO DE PRODUCTOS</td>'+
											'<td><select class="form-control" id="p11"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>PROMUEVE LOS CONVENIOS CON LOS CLIENTES</td>'+
											'<td><select class="form-control" id="p12"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>HACE SEGUIMIENTO A LOS CONVENIOS CON LOS CLIENTES</td>'+
											'<td><select class="form-control" id="p13"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REALIZA UNA ADECUADA GESTIÓN DE RECAUDO</td>'+
											'<td><select class="form-control" id="p14"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>EFECTUA PROSPECTACIÓN DE CLIENTES</td>'+
											'<td><select class="form-control" id="p15"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REALIZA VENTA A TRAVÉS DE LA PW</td>'+
											'<td><select class="form-control" id="p16"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>MOTIVA AL CLIENTE A COMPRAR POR LA PW</td>'+
											'<td><select class="form-control" id="p17"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>ESTABLECE ALGUNOS COMPROMISOS PARA UNA O AMBAS PARTES</td>'+
											'<td><select class="form-control" id="p18"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>LLEVA A CABO LABOR DE POSVENTA</td>'+
											'<td><select class="form-control" id="p19"  onchange="Suma_puntos()" >'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td colspan="2">Suma de Puntuacion:<input type="text" id="suma" class="form-control readonly"></td>'+                                
										'</tr>'+
										'</tbody>'+
									  '</table>';   
								  botones='';

						}break; 
						case 8 : {
								titulo='REALIZAR ANALISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS';
								tabla='<input type="hidden" id="caso" value="8"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>PRODUCTOS O MARCAS</td>'+
										  '<td><textarea id="producto" class="notas" placeholder="Producto"></textarea></td>'+
									'<input type="hidden" id="id"><input type="hidden" id="id_det"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table>';
								 		botones='';
							}break;
						case 9 : {
								titulo='REALIZAR NEGOCIACIONES CON PROVEEDORES';
								tabla='<input type="hidden" id="caso" value="9">'+
									  '<input type="hidden" id="id"><input type="hidden" id="id_det">'+ 
										'<table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table>';
								 		botones=''; 
							}break;
						case 10 : {
								titulo='REALIZAR NEGOCIACIONES PUNTUALES CON CLIENTES.';
								tabla='<input type="hidden" id="caso" value="10"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>CLIENTE</td>'+
										  '<td><input type="text" id="cliente" class="form-control"></td>'+ 
										  '<td>NIT</td>'+
										  '<td><input type="text" id="nit" class="form-control"></td>'+ 			
									    '</tr>'+
										'<tr>'+
										  '<td>COD SAP</td>'+
										  '<td><input type="text" id="cod_sap" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 	
										  '<td>RAZON SOCIAL</td>'+
										  '<td><input type="text" id="razon" class="form-control"></td>'+ 			
									    '</tr>'+
										'<tr>'+
										  '<td>DEPTO</td>'+
										  '<td><input type="text" id="depto" class="form-control"></td>'+ 			
										  '<td>CIUDAD</td>'+
										  '<td><input type="text" id="ciudad" class="form-control"></td>'+ 			
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 1</td>'+
										'<td><textarea id="obj1" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 1</td>'+
										'<td><textarea id="resultado1" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 1</td>'+
									    '<td><input type="date" id="fecha1" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 2</td>'+
										'<td><textarea id="obj2" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 2</td>'+
										'<td><textarea id="resultado2" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 2</td>'+
									    '<td><input type="date" id="fecha2" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 3</td>'+
										'<td><textarea id="obj3" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 3</td>'+
										'<td><textarea id="resultado3" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 3</td>'+
									    '<td><input type="date" id="fecha3" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 4</td>'+
										'<td><textarea id="obj4" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 4</td>'+
										'<td><textarea id="resultado4" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 4</td>'+
									    '<td><input type="date" id="fecha4" class="form-control"></td>'+
										'</tr>'+
									    '</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones=''; 
							}break;
						case 11 : {
								titulo='REPORTE SEMANAL DE NOVEDADES';
								tabla='<input type="hidden" id="caso" value="11">'+
									  '<input type="hidden" id="id"><input type="hidden" id="id_det">'+ 			
									    '<div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones=''; 
							}break; 
						case 12 : {
								titulo='VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS.';
								tabla='<input type="hidden" id="caso" value="12">'+
									  '<input type="hidden" id="id"><input type="hidden" id="id_det">'+ 			
									   '<div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones=''; 
							}break; 
						case 13 : {
 								titulo='SEGUIMIENTO A RUTAS PRODUCTIVAS';
								tabla='<input type="hidden" id="caso" value="13"><table class="form" width="100%">'+
									  '<tbody>'+
											'<tr>'+
										  '<td><input type="text" id="Buscar_zona" class="form-control" placeholder="Buscar Zona"></td>'+
										  '<td>COD ZONA</td>'+
										  '<td><input type="text" id="zona" class="form-control" readonly> <input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+
 										  '<td>ZONA</td>'+
										  '<td><input type="text" id="Nombre_zona" class="form-control" readonly> </td>'+ 	 			
									    '</tr>'+ 						 
	
										'<tr>'+
										'<td>VENDEDOR</td>'+
										'<td><input type="text" id="vendedor" class="form-control"></td>'+ 
									    '</tr>'+ 
										'<tr>'+
										'<td>PROM VISIT DIA-TOT VISIT MES:</td>'+
										'<td><textarea id="Prom_1" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>PROM HORA ING - PROM HORA SAL:</td>'+
										'<td><textarea id="Prom_2" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>HORAS LAB DIA-PROM HRS MES:</td>'+
										'<td><textarea id="Prom_3" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>% CUMP VISIT DIA-% CUMP VISIT ACUM:</td>'+
										'<td><textarea id="Prom_4" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>% OCUP DIA-% TOT OCUP MES:</td>'+
										'<td><textarea id="Prom_5" class="notas" placeholder=""></textarea></td>'+ 
									    '</table><div class="table-responsive"><table class="form" width="100%">'+		 			   
										'</tr>'+  
									    '</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones='';  
							}break;  
						case 14 : {
 								titulo='ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW';
								tabla='<input type="hidden" id="caso" value="14"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>Adicionar:</td>'+
										  '<td><select class="form-control" id="acciones" onchange="Cambio_estado_select()">'+
											'<option value="GENERALES">GENERALES</option>'+
											'<option value="CLIENTES">CLIENTES</option>'+
											'<option value="TRANSFERENCISTAS">TRANSFERENCISTAS</option>'+
										   '</select><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 			
									    '</tr>'+
									    '</tbody>'+
										'<tbody id="generales">'+
										'<tr>'+
										'<td>GENERALES:</td>'+
										'<td><textarea id="GenActividades" class="notas" placeholder="Generales"></textarea></td>'+ 
										'<td>FECHA:</td>'+
										'<td><input type="date" id="GenFecha" class="form-control"></td>'+   
									    '</tr>'+ 
										'<tr>'+
										'<td>OBJETIVOS:</td>'+
										'<td><textarea id="GenObjetivos" class="notas" placeholder="Objetivos"></textarea></td>'+  
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="GenResultados" class="notas" placeholder="Objetivos"></textarea></td></tr>'+  
										'<tr>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="GenCompromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
										'</tbody>'+
										'<tbody id="clientes">'+
										'<tr>'+
										'<td>CODIGO:</td>'+
										'<td><input type="text" id="CliCodigo" class="form-control"></td>'+   
										'<td>NOMBRE CLIENTE:</td>'+
										'<td><input type="text" id="CliNombre" class="form-control"></td>'+   
									    '</tr>'+ 
										'<tr>'+
										'<td>TRATAMIENTO:</td>'+
										'<td><input type="text" id="CliTratamiento" class="form-control"></td>'+   
										'<td>POBLACION:</td>'+
										'<td><input type="text" id="CliPoblacion" class="form-control"></td>'+   
										'<tr>'+
										'<td>ZONA:</td>'+
										'<td><input type="text" id="CliZona" class="form-control"></td></tr>'+ 
										'<td>FECHA:</td>'+
										'<td><input type="date" id="CliFecha" class="form-control"></td></tr>'+ 
										'<tr>'+
										'<td>OBJETIVOS:</td>'+
										'<td><textarea id="CliObjetivos" class="notas" placeholder="Objetivos"></textarea></td>'+  
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="CliResultados" class="notas" placeholder="Objetivos"></textarea></td></tr>'+  
										'<tr>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="CliCompromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
										'</tbody>'+
										'<tbody id="transferencista">'+
										'<tr>'+
										'<td>DIVISION PROVEEDOR:</td>'+
										'<td><input type="text" id="TranDivision" class="form-control"></td></tr>'+ 
										'<td>FECHA:</td>'+
										'<td><input type="date" id="TranFecha" class="form-control"></td>'+   
									    '</tr>'+  
										'<tr>'+
										'<td>OBJETIVOS:</td>'+
										'<td><textarea id="TranObjetivos" class="notas" placeholder="Objetivos"></textarea></td>'+  
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="TranResultados" class="notas" placeholder="Resultados"></textarea></td></tr>'+  
										'<tr>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="TranCompromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
										'</tbody></tbody>'+
								  		'</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones=''; 
							}break; 
						case 15 : {
								titulo='ACTIVIDADES PROVEEDORES CONVENIO AÑO';
								tabla='<input type="hidden" id="caso" value="15"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>NIT PROVEEDOR</td>'+
										  '<td><input type="text" id="proveedor" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 
										  '<td>GRUPO DE ARTICULOS</td>'+
										  '<td><input type="text" id="grupo" class="form-control"></td>'+ 				
									    '</tr>'+
										'<tr>'+
										  '<td>OBJETIVO</td>'+
										  '<td><textarea id="objetivo" class="notas" placeholder="Objetivo"></textarea></td>'+ 
										  '<td>RESULTADO</td>'+
										  '<td><textarea id="resultado" class="notas" placeholder="Resultado"></textarea></td>'+ 
										'</tr>'+
									    '</table><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table>';
								 		botones=''; 
							}break;
							
									 
								}
	if(caso==7){
     $("#body_gestion2, #titulo_gestion2, #footer_gestion2").empty();
     $("#titulo_gestion2").append(titulo);
     $("#body_gestion2").append(tabla);
     $("#footer_gestion2").append(botones);
     Info_vergestion(caso,id2);
		Suma_puntos()
	} else 							 
	if(caso==14){
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	Cambio_estado_select()
     Info_vergestion(caso,id_unico);
	}else 							 
	if(caso==10){
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	 	$('#cliente').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/PW-SAP.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
 							  org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){
						     response(data);
  						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				
				$("#cliente").val(ui.item.nombre);
				$("#cod_sap").val(ui.item.codigo_sap);
				$("#nit").val(ui.item.nit);
				$("#razon").val(ui.item.razon_comercial);
				$("#depto").val(ui.item.departamento);
				$("#ciudad").val(ui.item.ciudad);
				//-------------------------------------------------------------------------------------------------------------
	 

			}
		});
     Info_vergestion(caso,id_unico);
	} if(caso==13){		 
      $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	 $('#Buscar_zona').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/GestionComercial.php",
						dataType: "json",
						data: {
							op   : "B_ZONAS",
 							  org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){
							///alert()
							console.log(data)
						     response(data);
  						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				
				$("#zona").val(ui.item.ZONA_VENTAS);
				$("#Nombre_zona").val(ui.item.ZONA_DESCRIPCION); 
 				//-------------------------------------------------------------------------------------------------------------
	 

			}
		});
     Info_gestion(caso,id_unico);
	} else
	{
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	
     Info_vergestion(caso,id_unico);
	}

}
function Reporte(){
	var caso         = 	$("#Caso_rep").val();
	var vendedor     = 	$("#comerciales2").val();
	var fechai       = 	$("#fechai_rep").val();
	var fechaf       = 	$("#fechaf_rep").val(); 
    var titulo	= ''; 
    var tabla	= '';
	var botones	= '';
	var datos	= '';//alert(caso)
    switch(parseInt(caso)){
			
						case 1 : { 
							titulo='CAPACITAR A LA FUERZA DE VENTAS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
											 '<td>NOMBRE ASISTENTES</td>'+         
											 '<td>TIPO CAPACITACION</td>'+         
											 '<td>OBJETIVO</td>'+              
											 '<td>RESULTADO</td>'+            
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
														 tabla+='<tr>'+
																  '<td>'+data[i].computed+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Nombre_asistentes+'</td>'+
																  '<td>'+data[i].Realiza+'</td>'+
																  '<td>'+data[i].Objetivo+'</td>'+
																  '<td>'+data[i].Resultado+'</td>'+ 
																'</tr>';
													 }											
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 2 : { 
							titulo='Controlar a través de ADG las visitas de los ejecutivos de venta a clientes';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
											 '<td>SEGUIMIENTO</td>'+         
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Seguimiento+'</td>'+
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }											
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 3 : { 
							titulo='CUMPLIR LA PROGRAMACIÓN DE VISITAS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
											 '<td>ZONA</td>'+         
											 '<td>OBJETIVOS</td>'+           
											 '<td>RESULTADOS</td>'+         
											 '<td>COMENTARIOS</td>'+         
											 '<td>COMPROMISOS</td>'+         
											 '<td>SUBGESTION</td>'+           
											 '<td>CALIFADO</td>'+           
											 '<td>FECHA ACOMPAÑA INI</td>'+           
											 '<td>FECHA ACOMPAÑA FIN</td>'+         
											 '<td>P1</td>'+           
											 '<td>P2</td>'+           
											 '<td>P3</td>'+           
											 '<td>P4</td>'+           
											 '<td>P5</td>'+           
											 '<td>P6</td>'+           
											 '<td>P7</td>'+           
											 '<td>P8</td>'+           
											 '<td>P9</td>'+           
											 '<td>P10</td>'+            
											 '<td>P11</td>'+           
											 '<td>P12</td>'+           
											 '<td>P13</td>'+           
											 '<td>P14</td>'+           
											 '<td>P15</td>'+           
											 '<td>P16</td>'+           
											 '<td>P17</td>'+           
											 '<td>P18</td>'+           
											 '<td>P19</td>'+      
											 '<td>Promedio</td>'+      
											 '<td>Clientes visitados</td>'+      
											 '<td>VENDEDOR</td>'+
											  '<td>Retroalimentado</td>'+ 
											  '<td>Fecha</td>'+ 
											  '<td>Calificacion</td>'+ 
											  '<td>Comentario</td>'+ 
											'</tr>';
										 var suma =0;
										 
									des_cal =[ 'NA','Insatisfecho','Sin comentario','Aceptable','Bueno','Excelente' ]	 
										 
									 for(var i=0; i<=data.length-1; i++){
										 suma =0;
										 suma= parseInt(data[i].p1)+ parseInt(data[i].p2)+ parseInt(data[i].p3)+ parseInt(data[i].p4)+ parseInt(data[i].p5)+ parseInt(data[i].p6)+ parseInt(data[i].p7)+ parseInt(data[i].p8)+ parseInt(data[i].p9)+ parseInt(data[i].p10)+ parseInt(data[i].p11)+ parseInt(data[i].p12)+ parseInt(data[i].p13)+ parseInt(data[i].p14)+ parseInt(data[i].p15)+ parseInt(data[i].p16)+ parseInt(data[i].p17)+ parseInt(data[i].p18)+ parseInt(data[i].p19);
										suma = (parseInt(suma)/19);
										suma = (Math.round(suma * 100) / 100);
										 if(isNaN(suma)){suma='';}
										 if(data[i].CALIFICADO=='1'){var estado='Calificado';}else {var estado='No Calificado';}
										 if(data[i].retroalimentacion==1){
										   retroalimentado ="S";	
										 }else{
											 retroalimentado ="N";	
										 }
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Zona+'</td>'+
																  '<td>'+data[i].Objetivos+'</td>'+
																  '<td>'+data[i].Resultados+'</td>'+
																  '<td>'+data[i].Comentarios+'</td>'+
																  '<td>'+data[i].Compromisos+'</td>'+
																  '<td>'+data[i].Subgestion+'</td>'+																 
															      '<td>'+estado+'</td>'+
																  '<td>'+data[i].Fecha_act+'</td>'+
																  '<td>'+data[i].Fecha_ult+'</td>'+
																  '<td>'+data[i].p1+'</td>'+
																  '<td>'+data[i].p2+'</td>'+
																  '<td>'+data[i].p3+'</td>'+
																  '<td>'+data[i].p4+'</td>'+
																  '<td>'+data[i].p5+'</td>'+
																  '<td>'+data[i].p6+'</td>'+
																  '<td>'+data[i].p7+'</td>'+
																  '<td>'+data[i].p8+'</td>'+
																  '<td>'+data[i].p9+'</td>'+
																  '<td>'+data[i].p10+'</td>'+
																  '<td>'+data[i].p11+'</td>'+
																  '<td>'+data[i].p12+'</td>'+
																  '<td>'+data[i].p13+'</td>'+
																  '<td>'+data[i].p14+'</td>'+
																  '<td>'+data[i].p15+'</td>'+
																  '<td>'+data[i].p16+'</td>'+
																  '<td>'+data[i].p17+'</td>'+
																  '<td>'+data[i].p18+'</td>'+
																  '<td>'+data[i].p19+'</td>'+
																  '<td>'+suma+'</td>'+
																  '<td>'+data[i].Cantidad+'</td>'+
																  '<td>'+data[i].Vendedor+'</td>'+
																  '<td>'+retroalimentado+'</td>'+
															 	  '<td>'+data[i].fecha_retroalimentacion+'</td>'+
															 	  '<td>'+des_cal[data[i].calificacion]+'</td>'+
															 	  '<td>'+data[i].comentario+'</td>'+
																'</tr>';
													 }											
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 4 : { 
							titulo='LIDERAR REUNIONES CON OTRAS ÁREAS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
 											 '<td>AREA</td>'+         
 											 '<td>OBJETIVO</td>'+         
											 '<td>RESULTADO</td>'+         
											 '<td>COMPROMISO</td>'+         
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Area+'</td>'+
																  '<td>'+data[i].Objetivos+'</td>'+
																  '<td>'+data[i].Resultados+'</td>'+
																  '<td>'+data[i].Compromisos+'</td>'+
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }											
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break; 
			case 5 : {		
	 titulo='MANTENER RELACIONES DIRECTAS CON LOS CLIENTES PARETO, EN ESPECIAL DEL GRUPO DE DROGUERÍAS';
		 $.ajax({
		 url : "../models/GestionComercial.php",
		 global: false,
		 type: "POST", 
		 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
		 }),
		 dataType: "json",
		 async:false,
		 success: function(data){ 
 			     console.log(data)
			 	 var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+ 
				  '<td>PROGRAMO</td>'+	            
				  '<td>TIPO</td>'+              
				  '<td>FECHA PROGRAMO</td>'+           
				  '<td>FECHA REALIZAR</td>'+    
				  '<td>COD SAP</td>'+
				  '<td>NIT</td>'+
				  '<td>CLIENTE</td>'+
				  '<td>RAZON SOCIAL</td>'+
				  '<td>DEPARTAMENTO</td>'+
				  '<td>CIUDAD</td>'+
				  '<td>PROYECTADO</td>'+
				  '<td>EJECUTADO</td>'+
				  '<td>% CUMP</td>'+
				  '<td>PRESU CARTERA</td>'+
				  '<td>RECAUDO</td>'+
				  '<td>V PROG</td>'+
				  '<td>T PROG</td>'+
				  '<td>VENDEDOR</td>'+
				  '<td>TELEVENDEDOR</td>'+
				  '<td>PROM VENTA 3 MESES</td>'+
				  '<td>PARTICIPACION</td>'+
				  '<td>PARTIC ACUM</td>'+
				  '<td>PROM VENTA 6 MES</td>'+
				  '<td>OFICINA</td>'+
				  '<td>VARIACION VS PROM</td>'+
				  '<td>PART</td>'+
				  '<td>FECHA1</td>'+
				  '<td>OBJETIVO CONTACTO1</td>'+
				  '<td>RESULTADO CONTACTO1</td>'+
				  '<td>FECHA2</td>'+
				  '<td>OBJETIVO CONTACTO2</td>'+
				  '<td>RESULTADO CONTACTO2</td>'+
				  '<td>FECHA3</td>'+
				  '<td>OBJETIVO CONTACTO3</td>'+
				  '<td>RESULTADO CONTACTO3</td>'+
				  '<td>FECHA4</td>'+
				  '<td>OBJETIVO CONTACTO4</td>'+
				  '<td>RESULTADO CONTACTO4</td>'+ 
				 '<td>ESTADO</td>'+              
				'</tr>';
			 tb='';
					//variables 
					s_total_pre    = 0;
					s_total_eje    = 0;	
					s_total_v      = 0;
					s_total_t      = 0;
					s_total_pcj    = 0;	
				    t_total_pre    = 0;
					t_total_pcj    = 0;
					t_total_eje    = 0;
					t_total_t      = 0;
					t_total_v      = 0;
					paginas_total  = 0;
					sum_prom_vta_3 = 0;
					sum_prom_vta_6 = 0;
					total_trimestre =0;
					total_presupuesto_cartera=0;
					total_recaudo=0;
		 for(var i=0; i<=data.length-1; i++){
			 d = data[i];
						 if(d.Proyectado>0){
							
							 pcj=(d.Ejecutado*100)/parseFloat(d.Proyectado);
						     pcj=Math.round(pcj*100)/100;
						 }else{
							 pcj=0; 
						 }
						 var fecha = new Date();
						 var diaActual = fecha.getDate();
						 var variacion = 0;
						 if(d.prom_venta_3mes>0){
						  variacion = d.ejecutado/((d.prom_venta_3mes/30)*diaActual);
						  variacion = Math.round(variacion*100)/100;
						 }
						//
						total_trimestre=total_trimestre+parseFloat(d.prom_venta_3mes);
			 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
			 tabla+='<tr>'+
					  '<td>'+data[i].nombres+'</td>'+
					  '<td>'+data[i].TIPO+'</td>'+
					  '<td>'+data[i].FECHA_GESTION+'</td>'+
					  '<td>'+data[i].FECHA_PROG+'</td>'+'<td>'+data[i].Codigo_sap+'</td>'+
					  '<td>'+data[i].Nit+'</td>'+
					  '<td>'+data[i].Nombre_cliente+'</td>'+
					  '<td>'+data[i].Razon_social+'</td>'+
					  '<td>'+data[i].Departamento+'</td>'+
					  '<td>'+data[i].Ciudad+'</td>'+
					  '<td>'+data[i].Proyectado+'</td>'+
					  '<td>'+data[i].Ejecutado+'</td>'+
					  '<td>'+data[i].Cumplimiento+'</td>'+
					  '<td>'+data[i].Presupuesto_cartera+'</td>'+
					  '<td>'+data[i].Recaudo+'</td>'+
					  '<td>'+data[i].V_prog+'</td>'+
					  '<td>'+data[i].T_prog+'</td>'+
					  '<td>'+data[i].Vendedor+'</td>'+
					  '<td>'+data[i].Televendedor+'</td>'+
					  '<td>'+data[i].Promedio_venta3+'</td>'+
					  '<td>'+data[i].Participacion+'</td>'+
					  '<td>'+data[i].Participacion_acu+'</td>'+
					  '<td>'+data[i].Promedio_mes6+'</td>'+
					  '<td>'+data[i].Oficina+'</td>'+
					  '<td>'+data[i].Variacion_prom+'</td>'+
					  '<td>'+data[i].Part+'</td>'+
					  '<td>'+data[i].Fecha1+'</td>'+
					  '<td>'+data[i].Objetivo_contacto1+'</td>'+
					  '<td>'+data[i].Resultado_contacto1+'</td>'+
					  '<td>'+data[i].Fecha2+'</td>'+
					  '<td>'+data[i].Objetivo_contacto2+'</td>'+
					  '<td>'+data[i].Resultado_contacto2+'</td>'+
					  '<td>'+data[i].Fecha3+'</td>'+
					  '<td>'+data[i].Objetivo_contacto3+'</td>'+
					  '<td>'+data[i].Resultado_contacto3+'</td>'+
					  '<td>'+data[i].Fecha4+'</td>'+
					  '<td>'+data[i].Objetivo_contacto4+'</td>'+
					  '<td>'+data[i].Resultado_contacto4+'</td>'+
                      '<td>'+estado+'</td>'+ 					
				 '</tr>';
							 
						 }											
		   $("#Reporte_gerencia").empty();
     	   $("#Reporte_gerencia").append(tabla); 	
		   
		 }
	 }).fail(function(data){
	    console.error(data);									
	}); break;}	
					     
					    case 6 : { 
							titulo='PROPUESTAS DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LA RELACIÓN CON EL CLIENTE';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
 											 '<td>PROPUESTA</td>'+         
											 '<td>AREA INFLUENCIADA</td>'+         
											 '<td>RESPONSABLE Y PARTICIPANTES</td>'+         
											 '<td>RESULTADO ESPERADO</td>'+           
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Propuesta+'</td>'+
																  '<td>'+data[i].Area+'</td>'+
																  '<td>'+data[i].Responsables+'</td>'+
																  '<td>'+data[i].Resultados+'</td>'+
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }											
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 8 : { 
							titulo='REALIZAR ANÁLISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
 											 '<td>PRODUCTO</td>'+         
 											 '<td>ANALISIS REALIZADO</td>'+         
											 '<td>ACCIONES ESPECÍFICAS A IMPLEMENTAR</td>'+         
											 '<td>FECHA DE ANALISIS</td>'+         
											 '<td>RESPONSABLE</td>'+           
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Producto+'</td>'+
																  '<td>'+data[i].Analisis+'</td>'+
																  '<td>'+data[i].Acciones+'</td>'+
																  '<td>'+data[i].FECHA+'</td>'+
																  '<td>'+data[i].Responsables+'</td>'+
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }											
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 9 : { 
							titulo='REALIZAR NEGOCIACIONES CON PROVEEDORES';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
 											 '<td>PROVEEDOR</td>'+         
											 '<td>GRUPO</td>'+         
											 '<td>OBJETIVO</d>'+         
											 '<td>RESULTADO</td>'+           
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Proveedor+'</td>'+
																  '<td>'+data[i].Grupo+'</td>'+
																  '<td>'+data[i].Objetivo+'</td>'+
																  '<td>'+data[i].Resultado+'</td>'+
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }										
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 10 : { 
							titulo='REALIZAR NEGOCIACIONES PUNTUALES CON CLIENTES';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
 											 '<td>Codigo Sap</td>'+
											 '<td>Nit</td>'+	
										     '<td>Cliente</td>'+	
										     '<td>Razón social</td>'+
										     '<td>Departamento</td>'+
										     '<td>Ciudad</td>'+
										     '<td>OBJETIVO1</td>'+
										 	 '<td>RESULTADO1</td>'+
										     '<td>FECHA1</td>'+
										     '<td>OBJETIVO2</td>'+
										 	 '<td>RESULTADO2</td>'+
										 	 '<td>FECHA2</td>'+
										 	 '<td>OBJETIVO3</td>'+
										 	 '<td>RESULTADO3</td>'+
										 	 '<td>FECHA3</td>'+         
											 '<td>GRUPO4</td>'+         
											 '<td>OBJETIVO4</d>'+         
											 '<td>RESULTADO4</td>'+           
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Sap+'</td>'+
																  '<td>'+data[i].Nit+'</td>'+
																  '<td>'+data[i].Cliente+'</td>'+
																  '<td>'+data[i].Razon+'</td>'+
																  '<td>'+data[i].Depto+'</td>'+
																  '<td>'+data[i].Ciudad+'</td>'+
																  '<td>'+data[i].Obj1+'</td>'+
																  '<td>'+data[i].Res1+'</td>'+
																  '<td>'+data[i].Fecha1+'</td>'+
																  '<td>'+data[i].Obj2+'</td>'+
																  '<td>'+data[i].Res2+'</td>'+
																  '<td>'+data[i].Fecha2+'</td>'+
																  '<td>'+data[i].Obj3+'</td>'+
																  '<td>'+data[i].Res3+'</td>'+
																  '<td>'+data[i].Fecha3+'</td>'+
																  '<td>'+data[i].Obj4+'</td>'+
																  '<td>'+data[i].Res4+'</td>'+
																  '<td>'+data[i].Fecha4+'</td>'+ 
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }										
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 11 : { 
							titulo='REPORTE SEMANAL DE NOVEDADES';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+              
 											 '<td>Zona</td>'+
											 '<td>Logros</td>'+	
										     '<td>Situaciones</td>'+	
										     '<td>Competencia</td>'+
										     '<td>Precios</td>'+
										     '<td>Compras</td>'+
										     '<td>Mercadeo</td>'+
										 	 '<td>Cartera</td>'+
										     '<td>Logistica</td>'+
										     '<td>Vendedores</td>'+
										 	 '<td>Proveedores</td>'+
										 	 '<td>Clientes</td>'+
										 	 '<td>Fecha_realizacion</td>'+         
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+ 
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Zona+'</td>'+
																  '<td>'+data[i].Logros+'</td>'+
																  '<td>'+data[i].Situaciones+'</td>'+
																  '<td>'+data[i].Competencia+'</td>'+
																  '<td>'+data[i].Precios+'</td>'+
																  '<td>'+data[i].Compras+'</td>'+
																  '<td>'+data[i].Mercadeo+'</td>'+
																  '<td>'+data[i].Cartera+'</td>'+
																  '<td>'+data[i].Logistica+'</td>'+
																  '<td>'+data[i].Vendedores+'</td>'+
																  '<td>'+data[i].Proveedores+'</td>'+
																  '<td>'+data[i].Clientes+'</td>'+
																  '<td>'+data[i].Fecha_realizacion+'</td>'+ 
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }										
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 12 : { 
							titulo='VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											'<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+      
											 '<td>Zona con seguimiento</td>'+	            
											 '<td>Contactado</td>'+              
											 '<td>Objetivo</td>'+           
											 '<td>Resultado</td>'+     
											 '<td>Compromisos</td>'+     
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+ 
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
															      '<td>'+data[i].Zona+'</td>'+
																  '<td>'+data[i].Contactado+'</td>'+
																  '<td>'+data[i].Objetivo+'</td>'+
																  '<td>'+data[i].Resultados+'</td>'+
																  '<td>'+data[i].Compromisos+'</td>'+
																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }										
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 13	 : { 
							titulo='SEGUIMIENTO A RUTAS PRODUCTIVAS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)
										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+      
											 '<td>Zona con seguimiento</td>'+	            
											 '<td>Vendedor</td>'+              
											 '<td>Promedio 1</td>'+           
											 '<td>Promedio 2</td>'+           
											 '<td>Promedio 3</td>'+           
											 '<td>Promedio 4</td>'+           
											 '<td>Promedio 5</td>'+     
											 '<td>Nombre zona</td>'+     
											 '<td>ESTADO</td>'+           
											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+ 
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
															      '<td>'+data[i].Zona+'</td>'+
																  '<td>'+data[i].Vendedor+'</td>'+
																  '<td>'+data[i].Prom_1+'</td>'+
																  '<td>'+data[i].Prom_2+'</td>'+
																  '<td>'+data[i].Prom_3+'</td>'+
																  '<td>'+data[i].Prom_4+'</td>'+
																  '<td>'+data[i].Prom_5+'</td>'+
																  '<td>'+data[i].NombreZona+'</td>'+
 																  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }			 							
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 14 : { 
							titulo='ACCIONES PARA EL DESARROLLO DE LAS VENTAS';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)   	 	 								

										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+      
											 '<td>ACCIONES</td>'+	            
											 '<td>GenActividades</td>'+              
											 '<td>GenFecha</td>'+           
											 '<td>GenObjetivos</td>'+      
											 '<td>GenResultados</td>'+	            
											 '<td>GenCompromisos</td>'+              
											 '<td>CliCodigo</td>'+           
											 '<td>CliNombre</td>'+           
											 '<td>CliTratamiento</td>'+           
											 '<td>CliPoblacion</td>'+           
											 '<td>CliZona</td>'+     
											 '<td>CliFecha</td>'+     
											 '<td>CliObjetivos</td>'+           
											 '<td>CliResultados</td>'+           
											 '<td>CliCompromisos</td>'+           
											 '<td>TranDivision</td>'+           
											 '<td>TranFecha</td>'+           
											 '<td>TranObjetivos</td>'+           
											 '<td>TranResultados</td>'+           
											 '<td>TranCompromisos</td>'+           
											 '<td>ESTADO</td>'+           
 											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+  
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Acciones+'</td>'+
																  '<td>'+data[i].GenActividades+'</td>'+
																  '<td>'+data[i].GenFecha+'</td>'+
																  '<td>'+data[i].GenObjetivos+'</td>'+
															      '<td>'+data[i].GenResultados+'</td>'+
																  '<td>'+data[i].GenCompromisos+'</td>'+
																  '<td>'+data[i].CliCodigo+'</td>'+
																  '<td>'+data[i].CliNombre+'</td>'+
																  '<td>'+data[i].CliTratamiento+'</td>'+
																  '<td>'+data[i].CliPoblacion+'</td>'+
																  '<td>'+data[i].CliZona+'</td>'+
																  '<td>'+data[i].CliFecha+'</td>'+
																  '<td>'+data[i].CliObjetivos+'</td>'+
																  '<td>'+data[i].CliResultados+'</td>'+
																  '<td>'+data[i].CliCompromisos+'</td>'+
																  '<td>'+data[i].TranDivision+'</td>'+
																  '<td>'+data[i].TranFecha+'</td>'+
																  '<td>'+data[i].TranObjetivos+'</td>'+
																  '<td>'+data[i].TranResultados+'</td>'+
																  '<td>'+data[i].TranCompromisos+'</td>'+
                     											  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }			 							
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
					    case 15 : { 
							titulo='ACTIVIDADES PROVEEDORES CONVENIO AñO';
							 $.ajax({
									 url : "../models/GestionComercial.php",
									 global: false,
									 type: "POST", 
									 data : ({ 
										op        : 'Reporte',
										caso      : caso,
										vendedor  : vendedor,
										fechai    : fechai,
										fechaf    : fechaf 
									 }),
									 dataType: "json",
									 async:false,
									 success: function(data){ 
										 console.log(data)   	 	 								

										  var tabla='<div class="table-responsive"><table class="form" width="100%"><tr>'+
											 '<td>PROGRAMO</td>'+	            
											 '<td>TIPO</td>'+              
											 '<td>FECHA PROGRAMO</td>'+           
											 '<td>FECHA REALIZAR</td>'+      
											 '<td>PROVEEDOR</td>'+	            
											 '<td>GRUPO</td>'+              
											 '<td>OBJETIVO</td>'+             
											 '<td>ESTADO</td>'+             
 											'</tr>';
									 for(var i=0; i<=data.length-1; i++){
										 if(data[i].ESTADO=='1'){var estado='Realizada';}else {var estado='No Realizada';}
														 tabla+='<tr>'+  
																  '<td>'+data[i].nombres+'</td>'+
																  '<td>'+data[i].TIPO+'</td>'+
																  '<td>'+data[i].FECHA_GESTION+'</td>'+
																  '<td>'+data[i].FECHA_PROG+'</td>'+
																  '<td>'+data[i].Proveedor+'</td>'+
																  '<td>'+data[i].Grupo+'</td>'+
																  '<td>'+data[i].Objetivo+'</td>'+
																  '<td>'+data[i].Resultado+'</td>'+
															 	  '<td>'+estado+'</td>'+ 
																'</tr>';
													 }			 							
									   $("#Reporte_gerencia").empty();
									   $("#Reporte_gerencia").append(tabla);  
									 }
								 }) 
							 

						}break;  
 

}
}
function enviarCorreo(){
	
let datos =$("#body_gestion3");
let filas =$("#body_gestion3 tr").length-1;
let id=0;
let gestionado=0;
let ids_gestionados=[];
	
	
if(filas>0){
	      
	$("#body_gestion3 tr:gt(0)").each(function(){
			
	 id=$(this).find("td").eq(1).html();
	 let i =  $(this).find("td").eq(11).find("span");
		
	 color=i.css("color").split(",");//rgb(x,x,x)
	 color=color[1];//	
	 if(color==128){ids_gestionados.push(id);}
	})
	
		
if(ids_gestionados.length>0){
	    	
	$.ajax({
			url : "../models/GestionCoordinador_contact.php",
			type: "POST", 
			data : ({ op  : 'enviarEmail',ids_gestionados:ids_gestionados,tipo:1 }),
			dataType: "html",
			async:false,
			success: function(data){ 

			   swal("Ok","Email enviado","success");
			}
	}).fail(function(error){ console.error(error);});		
		
		
  }else{ alert("Debe realizar al menos una gestion");}
	
}
}


function VendedoresZonas(zona){
		
vendedor='';
	
$.ajax({
		url : "../models/GestionCoordinador_contact.php",
		type: "POST", 
		data : ({ op  : 'VendedoresZonas',zona:zona,tipo:1 }),
		dataType: "json",
		async:false,
		success: function(data){ 
			console.log(data);
			if(data.length>0){
			     vendedor=data[0].vendedor;
			}
		}
	}).fail(function(error){ console.error(error);});
	
	return vendedor;
}


function cargarZonasVentas(){
	
p='';
$.ajax({
		url : "../models/GestionCoordinador_contact.php",
		type: "POST", 
		data : ({ op  : 'cargarZonas_ventas' }),
		dataType: "json",
		async:false,
		success: function(data){ 
			
			if(data.length>0){
			     
				p='<option value="0">Seleccione</option>';
				data.forEach(zona=>{
					p+=`<option value="${zona.zona_ventas}">${zona.zona_ventas}-${zona.zona_descripcion}</option>`
				});
			}
		}
	}).fail(function(error){ console.error(error);});
	
	return p;
}


function Gestiones(caso,id_unico,id2,zona=''){
    var titulo	= ''; 
    var tabla	= '';
	var botones	= '';
	var datos	= '';
	console.warn({zona});
	zonas='';
	vendedores_x_zona=VendedoresZonas(zona);
	console.log({vendedores_x_zona});
	if(zona==''){
		zonas=cargarZonasVentas();
	}
		
	
    switch(parseInt(caso)){
						case 1 : { 
							titulo='CAPACITAR A LA FUERZA DE VENTAS';
							tabla='<input type="hidden" id="caso" value="1"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr>'+
									 ' <td></td>'+
									  '<select class="form-control" id="select_realiza_1">'+
										'<option value="EN GRUPO">EN GRUPO</option>'+
										'<option value="INDIVIDUAL">INDIVIDUAL</option>'+
								  '</select>'+
									'<tr>'+
									'</tr>'+
									  '<td>NOMBRE ASISTENTES</td>'+
									  '<td><input type="text" id="txt_asistente_1" class="form-control"></td>'+
									'</tr>'+
									'<tr>'+
									 ' <td>OBJETIVO</td>'+
									  '<td><textarea id="Objetivo_1" class="notas" placeholder="Escriba el objetivo"></textarea></td>'+
									'</tr>'+
									'<tr>'+ 
									  '<td>RESULTADO</td>'+
									  '<td><textarea id="Resultado_1" class="notas" placeholder="Escriba el resultado"></textarea></td>'+
									'</tr>'+                  
 								   '</tbody>'+
								  '</table>';
								  botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Guardar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break; 
						case 2 : { 
							titulo='GESTION DE SEGUIMIENTO DEL REPORTE EN ADG DE LAS VISITAS DE LOS EJECUTIVOS DE VENTAS';
							tabla='<input type="hidden" id="caso" value="2"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr>'+
									 ' <td>Se realizo el seguimiento de manera:</td>'+
									  '<td><select class="form-control" id="seguimiento">'+
										'<option value="TOTAL EJECUTIVOS">TOTAL EJECUTIVOS</option>'+
										'<option value="PARCIALMENTE">PARCIALMENTE</option>'+
										'<option value="NO REALIZADO">NO REALIZADO</option>'+
								  '</select></td>'+             
								   '</tbody>'+
								  '</table>';
								  botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Guardar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break; 						
						case 3 : { 
							titulo='CUMPLIR LA PROGRAMACIÓN DE VISITAS';
							tabla='<input type="hidden" id="caso" value="3"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr>'+
									/* '<td>Zona:</td>'+
									'<td><input type="text" id="zona" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+*/
								   '<td>Zona:</td>'+
								   '<td colspan="3"><input type="hidden" id="id"><input type="hidden" id="id_det">'+
								      '<select style="width:100%" id="zona"  class="form-control zonas_ventas_televentas">'+zonas+'</select>'
									+'</td>'+
								   '</tr>'+
									'<tr>'+
									 '<td>FECHA ACOMPAÑA INI:</td>'+
									 '<td><input type="date" id="fecha_ult" class="form-control"></td>'+
									 '<td>FECHA ACOMPAÑA FIN:</td>'+
									 '<td><input type="date" id="fecha_act" class="form-control"></td>'+
								   '</tr>'+
								   '<tr>'+
									  '<td>OBJETIVOS</td>'+
									  '<td colspan="3"><textarea id="objetivos" class="notas" placeholder="Escriba el Objetivos"></textarea></td>'+
									'</tr>'+ 
								   '<tr>'+
									  '<td>RESULTADOS</td>'+
									  '<td colspan="3"><textarea id="resultados" class="notas" placeholder="Escriba el Resultado"></textarea></td>'+
									'</tr>'+ 
								   '<tr>'+
									  '<td>COMENTARIOS</td>'+
									  '<td colspan="3"><textarea id="comentarios" class="notas" placeholder="Escriba los Comentarios"></textarea></td>'+
									'</tr>'+ 
								   '<tr>'+
									  '<td>COMPROMISOS</td>'+
									  '<td colspan="3"><textarea id="compromisos" class="notas" placeholder="Escriba los Compromisos"></textarea></td>'+
									'</tr>'+ 
									'<tr>'+
									 '<td>Cantidad de Clientes Visitados:</td>'+
									 '<td><input type="text" id="cantidad" class="form-control"></td>'+ 
								   '</tr>'+
								   '</tbody>'+
								  '</table><table class="form" width="100%">'+							 					   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';
	 botones='<button class="btn btn-success" onclick="enviarCorreo()"><i class="fa fa-envelope m-1"></i>Enviar correo</button>';						
	 botones+='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break;								
						case 4 : { 
							titulo='LIDERAR REUNIONES CON OTRAS AREAS';
							tabla='<input type="hidden" id="caso" value="4"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr><input type="hidden" id="id"><input type="hidden" id="id_det">'+
										 '<td>AREA:</td>'+
										 '<td><select class="form-control" id="area">'+
												'<option value="CARTERA">CARTERA</option>'+
												'<option value="SISTEMAS">SISTEMAS</option>'+
												'<option value="TALENTO HUMANO">TALENTO HUMANO</option>'+
												'<option value="MERCADEO">MERCADEO</option>'+
												'<option value="LOGISTICA">LOGISTICA</option>'+
												'<option value="REUNIONES TELETRANSFERENCISTAS">REUNIONES TELETRANSFERENCISTAS</option>'+
												'<option value="COMPRAS">COMPRAS</option>'+
												'<option value="COORDINADORA CONTAC">COORDINADORA CONTAC</option>'+
												'<option value="COORDINADORA DE PW">COORDINADORA DE PW</option>'+
												'<option value="REUNIONES INDIVIDUALES POR ZONA VENDEDOR-TELEVENDEDOR">REUNIONES INDIVIDUALES POR ZONA VENDEDOR-TELEVENDEDOR</option>'+ 
												'<option value="TALENTO HUMANO">TALENTO HUMANO</option>'+ 
												'<option value="OTRAS">OTRAS</option>'+
											   '</select></td>'+                       
									   '</tr>'+ 
									   '<tr>'+
										  '<td>OBJETIVOS</td>'+
										  '<td colspan="3"><textarea id="objetivos" class="notas" placeholder="Escriba el Objetivos"></textarea></td>'+
										'</tr>'+ 
									   '<tr>'+
										  '<td>RESULTADOS</td>'+
										  '<td colspan="3"><textarea id="resultados" class="notas" placeholder="Escriba los Resultados"></textarea></td>'+
										'</tr>'+ 
										'<tr>'+
										 '<td>COMPROMISOS:</td>'+
										  '<td colspan="3"><textarea id="compromisos" class="notas" placeholder="Escriba los Compromisos"></textarea></td>'+
									   '</tr>'+
										'<tr>'+								 
								   '</tbody>'+ 								   
								  '</table>';
								 tabla +='<table class="form" width="100%">'+							 							   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';	 					  
								  botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break;   						
						case 5 : { 
								titulo='Mantener relaciones directas con los clientes Pareto, en especial del Grupo de droguerías';
								tabla='<input type="hidden" id="caso" value="5"><input type="hidden" id="id"><input type="hidden" id="id_det">'+
									'<table class="form" width="100%">'+
									  '<tbody>'+										
									'<tr>'+
									'<td colspan="7"><input type="text" id="Buscar_clie" class="form-control" placeholder="Buscar clientes"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>COD SAP</td>'+
										  '<td><input type="text" id="cod_sap" class="form-control" readonly></td>'+ 
										 ' <td>NIT</td>'+
										  '<td><input type="text" id="nit_cliente" class="form-control" readonly></td>'+
										'</tr>'+
										'<tr>'+                                            
										  '<td>CLIENTE</td>'+
										  '<td><input type="text" id="nombre_cliente" class="form-control" readonly></td>'+
										  '<td>RAZON SOCIAL</td>'+
										  '<td colspan="5"><input type="text" id="razon_social" class="form-control" readonly></td>'+
										'</tr>'+
										'<tr>'+
										 ' <td>DEPARTAMENTO</td>'+
										  '<td><input type="text" id="departamento" class="form-control" readonly></td>'+                                           
										  '<td>CIUDAD</td>'+
										  '<td><input type="text" id="ciudad" class="form-control" readonly></td>'+                          
										  '<td>PROYECTADO</td>'+
										  '<td colspan="3"><input type="text" id="proyectado" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+ 
									      '<td>FECHA 1</td>'+
										  '<td><input type="date" id="fecha1" class="form-control"></td>'+
										  
										'</tr>'+
										'<tr>'+ '<td>OBJETIVO CONTACTO 1</td>'+
										  '<td colspan="6"><textarea id="obj_contacto1" class="notas" placeholder="Escriba el objetivo"></textarea></td>'+
										'</tr>'+
										'<tr>'+ 
										  '<td>RESULTADO CONTACTO 1</td>'+
										  '<td colspan="7"><textarea id="resultado_contacto1" class="notas" placeholder="Escriba el resultado"></textarea></td>'+
										'</tr>'+ 
										'<tr>'+ 
										  '<td>FECHA 2</td>'+
										  '<td><input type="date" id="fecha2" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+ 
									      '<td>OBJETIVO CONTACTO 2</td>'+
										  '<td colspan="6"><textarea id="obj_contacto2" class="notas" placeholder="Escriba el objetivo"></textarea></td>'+
										'</tr>'+
										'<tr>'+ 
										  '<td>RESULTADO CONTACTO 2</td>'+
										  '<td colspan="7"><textarea id="resultado_contacto2" class="notas" placeholder="Escriba el resultado"></textarea></td>'+
										'</tr>'+    
										'<tr>'+ 
										  '<td>FECHA 3</td>'+
										  '<td><input type="date" id="fecha3" class="form-control"></td>'+
										  
										'</tr>'+
										'<tr>'+ 
									      '<td>OBJETIVO CONTACTO 3</td>'+
										  '<td colspan="6"><textarea id="obj_contacto3" class="notas" placeholder="Escriba el objetivo"></textarea></td>'+
										'</tr>'+
										'<tr>'+ 
										  '<td>RESULTADO CONTACTO 3</td>'+
										  '<td colspan="7"><textarea id="resultado_contacto3" class="notas" placeholder="Escriba el resultado"></textarea></td>'+
										'</tr>'+    
										'<tr>'+ 
										  '<td>FECHA 4</td>'+
										  '<td><input type="date" id="fecha4" class="form-control"></td>'+
										  
										'</tr>'+
										'<tr>'+ 
									'<td>OBJETIVO CONTACTO 4</td>'+
										  '<td colspan="6"><textarea id="obj_contacto4" class="notas" placeholder="Escriba el objetivo"></textarea></td>'+
										'</tr>'+
										'<tr>'+ 
										  '<td>RESULTADO CONTACTO 4</td>'+
										  '<td colspan="7"><textarea id="resultado_contacto4" class="notas" placeholder="Escriba el resultado"></textarea></td>'+
										'</tr>'+                   
									   '</tbody>'+
									  '</table>';
								tabla+='<div class="table-responsive"><table class="table">'+ 
									'<tbody id="body_gestion3"></tbody>'+
									  '</table></div>';  					  
								  botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';
							}break;						
						case 6 : { 
							titulo='PROPUESTAS DE ESTRATEGIAS INNOVADORAS QUE GENEREN VALOR EN LA RELACIÓN CON EL CLIENTE';
							tabla='<input type="hidden" id="caso" value="6"><table class="form" width="100%">'+
								  '<tbody>'+
									'<tr>'+ 
								   '<tr>'+
									  '<td>PROPUESTA:</td>'+
									  '<td colspan="3"><textarea id="propuesta" class="notas" placeholder="Escriba la propuesta"></textarea><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+
									'</tr>'+
								   '<tr>'+
									  '<td>AREA INFLUENCIADA:</td>'+ 
									 '<td><select class="form-control" id="area">'+
											'<option value="COMERCIAL">COMERCIAL</option>'+
											'<option value="CARTERA">CARTERA</option>'+
											'<option value="SISTEMAS">SISTEMAS</option>'+
											'<option value="TALENTO HUMANO">TALENTO HUMANO</option>'+
											'<option value="MERCADEO">MERCADEO</option>'+
											'<option value="LOGISTICA">LOGISTICA</option>'+
											'<option value="TELEVENDEDORES">TELEVENDEDORES</option>'+
											'<option value="TELETRANSFERENCISTAS ">TELETRANSFERENCISTAS </option>'+
											'<option value="COMPRAS">COMPRAS</option>'+
											'<option value="COORDINADORA CONTAC">COORDINADORA CONTAC</option>'+
											'<option value="COORDINADORA DE PW">COORDINADORA DE PW</option>'+
											'<option value="ADMINISTRATIVO">ADMINISTRATIVO </option>'+
											'<option value="FINANCIERO ">FINANCIERO  </option>'+
											'<option value="REUNIONES INDIVIDUALES POR ZONA VENDEDOR-TELEVENDEDOR">REUNIONES INDIVIDUALES POR ZONA VENDEDOR-TELEVENDEDOR</option>'+ 
											'<option value="OTRA">OTRA</option>'+ 
										   '</select></td>'+                       
								   '</tr>'+ 
								   '<tr>'+
									  '<td>RESPONSABLES Y PARTICIPANTES</td>'+										 
									  '<td colspan="3"><textarea id="responsables" class="notas" placeholder="Escriba los responsables y participantes"></textarea></td>'+
									'</tr>'+ 
								   '<tr>'+
									  '<td>RESULTADOS ESPERADOS</td>'+
									  '<td colspan="3"><textarea id="resultados" class="notas" placeholder="Escriba los Resultados"></textarea></td>'+
									'</tr>'+ 
								   '</tbody>'+ 								   
								  '</table>';
								 tabla +='<table class="form" width="100%">'+							 							   
								   '<tbody id="body_gestion3"></tbody>'+
								  '</table>';	 					  
								  botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break;   						
						case 7 : { /*ESTE CASO DEPENDE Y SE EJECUTA SOLO DESDE EL SUBCASO CONTENIDO EN CASO 3*/
							titulo='Realizar acompañamiento a ejecutivos de venta en sus zonas de trabajo';
							tabla='<table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>NOMBRE DEL VENDEDOR</td>'+
										  '<td colspan="2"><input type="text" id="vendedor" class="form-control" value="'+vendedores_x_zona+'"></td>'+
										'</tr>'+
										'<tr>'+                                            
										  '<td>SU PRESENTACION PERSONAL ES ADECUADA</td>'+
											'<td><select class="form-control" id="p1"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>PREPARA LAS VISITAS DE SUS CLIENTES</td>'+
											'<td><select class="form-control" id="p2"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>SE COMUNICA CON SU TELEVENDEDOR</td>'+
											'<td><select class="form-control" id="p3"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>CONOCE EL PLAN DE TRABAJO DEL TELEVENDEDOR</td>'+
											'<td><select class="form-control" id="p4"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>PROGRAMA POR FRECUENCIA Y CERCANIA LA VISITA A SUS CLIENTES</td>'+
											'<td><select class="form-control" id="p5"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>MANTIENE OPTIMAS RELACIONES CON SUS CLIENTES</td>'+
											'<td><select class="form-control" id="p6"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>CONOCE Y MUESTRA INTERÉS POR LAS NECESIDADES DEL CLIENTE</td>'+
											'<td><select class="form-control" id="p7"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REPORTA LAS VISITAS EN TIEMPO REAL EN EL ADG</td>'+
											'<td><select class="form-control" id="p8"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REALIZA INVITACIONES A LOS EVENTOS DE MERCADEO</td>'+
											'<td><select class="form-control" id="p9"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>OFRECE LAS OFERTAS Y PROMOCIONES</td>'+
											'<td><select class="form-control" id="p10"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>EFECTUA ASESORÍA COMERCIAL OFRECIENDO EL PORTAFOLIO DE PRODUCTOS</td>'+
											'<td><select class="form-control" id="p11"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>PROMUEVE LOS CONVENIOS CON LOS CLIENTES</td>'+
											'<td><select class="form-control" id="p12"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>HACE SEGUIMIENTO A LOS CONVENIOS CON LOS CLIENTES</td>'+
											'<td><select class="form-control" id="p13"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REALIZA UNA ADECUADA GESTIÓN DE RECAUDO</td>'+
											'<td><select class="form-control" id="p14"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>EFECTUA PROSPECTACIÓN DE CLIENTES</td>'+
											'<td><select class="form-control" id="p15"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>REALIZA VENTA A TRAVÉS DE LA PW</td>'+
											'<td><select class="form-control" id="p16"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>MOTIVA AL CLIENTE A COMPRAR POR LA PW</td>'+
											'<td><select class="form-control" id="p17"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>ESTABLECE ALGUNOS COMPROMISOS PARA UNA O AMBAS PARTES</td>'+
											'<td><select class="form-control" id="p18"  onchange="Suma_puntos()">'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td>LLEVA A CABO LABOR DE POSVENTA</td>'+
											'<td><select class="form-control" id="p19"  onchange="Suma_puntos()" >'+
											'<option value="0">NUNCA</option>'+
											'<option value="2">POCAS VECES</option>'+
											'<option value="3">ALGUNAS VECES</option>'+
											'<option value="4">MUCHAS VECES</option>'+
											'<option value="5">SIEMPRE</option>'+ 
										   '</select></td>'+                                                 
										'</tr>'+
										'<tr>'+                                            
										  '<td colspan="2">Suma de Puntuacion:<input type="text" id="suma" class="form-control readonly"></td>'+                                
										'</tr>'+
										'</tbody>'+
									  '</table>';   
								  botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion(7,'+id_unico+','+id2+');">Guardar</button>'+
	'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';

						}break; 
						case 8 : {
								titulo='REALIZAR ANALISIS MENSUAL DE VENTAS POR PRODUCTOS O MARCAS EN CADA UNO DE LOS DISTINTOS MERCADOS';
								tabla='<input type="hidden" id="caso" value="8"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>PRODUCTOS O MARCAS</td>'+
										  '<td><textarea id="producto" class="notas" placeholder="Producto"></textarea></td>'+
									'<input type="hidden" id="id"><input type="hidden" id="id_det">'+  
										'</tr>'+
										'<tr>'+
										  '<td>ANALISIS REALIZADO</td>'+
										  '<td><textarea id="analisis" class="notas" placeholder="Analisis realizado"></textarea></td>'+ 
										  '<td>ACCIONES ESPECÍFICAS A IMPLEMENTAR</td>'+
										  '<td><textarea id="acciones" class="notas" placeholder="Acciones a implementar"></textarea></td>'+ 
										'</tr>'+
										'<tr>'+                                            
  										  '<td>RESPONSABLE</td>'+
										  '<td><textarea id="responsables" class="notas" placeholder="Responsables"></textarea></td>'+ 										
									    '</tr>'+ 
										'</tbody>'+									  
								  		'</table><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>';
							}break;
						case 9 : {
								titulo='REALIZAR NEGOCIACIONES CON PROVEEDORES';
								tabla='<input type="hidden" id="caso" value="9"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>NIT PROVEEDOR</td>'+
										  '<td><input type="text" id="proveedor" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 
										  '<td>GRUPO DE ARTICULOS</td>'+
										  '<td><input type="text" id="grupo" class="form-control"></td>'+ 				
									    '</tr>'+
										'<tr>'+
										  '<td>OBJETIVO</td>'+
										  '<td><textarea id="objetivo" class="notas" placeholder="Objetivo"></textarea></td>'+ 
										  '<td>RESULTADO</td>'+
										  '<td><textarea id="resultado" class="notas" placeholder="Resultado"></textarea></td>'+ 
										'</tr>'+
									    '</table><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break;
						case 10 : {
								titulo='REALIZAR NEGOCIACIONES PUNTUALES CON CLIENTES.';
								tabla='<input type="hidden" id="caso" value="10"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>CLIENTE</td>'+
										  '<td><input type="text" id="cliente" class="form-control"></td>'+ 
										  '<td>NIT</td>'+
										  '<td><input type="text" id="nit" class="form-control"></td>'+ 			
									    '</tr>'+
										'<tr>'+
										  '<td>COD SAP</td>'+
										  '<td><input type="text" id="cod_sap" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 	
										  '<td>RAZON SOCIAL</td>'+
										  '<td><input type="text" id="razon" class="form-control"></td>'+ 			
									    '</tr>'+
										'<tr>'+
										  '<td>DEPTO</td>'+
										  '<td><input type="text" id="depto" class="form-control"></td>'+ 			
										  '<td>CIUDAD</td>'+
										  '<td><input type="text" id="ciudad" class="form-control"></td>'+ 			
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 1</td>'+
										'<td><textarea id="obj1" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 1</td>'+
										'<td><textarea id="resultado1" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 1</td>'+
									    '<td><input type="date" id="fecha1" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 2</td>'+
										'<td><textarea id="obj2" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 2</td>'+
										'<td><textarea id="resultado2" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 2</td>'+
									    '<td><input type="date" id="fecha2" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 3</td>'+
										'<td><textarea id="obj3" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 3</td>'+
										'<td><textarea id="resultado3" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 3</td>'+
									    '<td><input type="date" id="fecha3" class="form-control"></td>'+
										'</tr>'+
										'<tr>'+
										  '<td>OBJETIVO 4</td>'+
										'<td><textarea id="obj4" class="notas" placeholder="Objetivo"></textarea></td>'+									  
									     '<td>RESULTADO 4</td>'+
										'<td><textarea id="resultado4" class="notas" placeholder="Resultado"></textarea></td>'+ 								  
									     '<td>FECHA 4</td>'+
									    '<td><input type="date" id="fecha4" class="form-control"></td>'+
										'</tr>'+
									    '</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break;
						case 11 : {
								titulo='REPORTE SEMANAL DE NOVEDADES';
								tabla='<input type="hidden" id="caso" value="11"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>ZONA VISITADA</td>'+
										  '<td><input type="text" id="zona" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 			
									    '</tr>'+
										'<tr>'+
										'<td>LOGROS</td>'+
										'<td><textarea id="logros" class="notas" placeholder="Logros"></textarea></td>'+		'<td>SITUACIONES</td>'+
										'<td><textarea id="situaciones" class="notas" placeholder="Situaciones"></textarea></td>'+		 
									    '</tr>'+
										'<tr>'+
										  '<td colspan="3">OTROS ASPECTOS A:</td>'+										  
										'</tr>'+
										'<tr>'+
										  '<td>CLIENTES:</td>'+
										'<td><textarea id="clientes" class="notas" placeholder="Detalle de situaciones importantes detectadas como: afiliaciones a Coopidrogas, insatisfacción, decrecimientos o crecimientos en ventas, mayor aceptación a la competencia, relaciones con el vendedor, etc"></textarea></td>'+									  
									     '<td>COMPETENCIA:</td>'+
										'<td><textarea id="competencia" class="notas" placeholder="Actividades, programas, efecto en clientes, nuevas zonas,etc"></textarea></td>'+							  
									     '<td>PRECIOS</td>'+
										'<td><textarea id="precios" class="notas" placeholder="Precios de productos específicos comparados con la competencia, con detalle de las diferencias, y casos de proveedores, etc"></textarea></td>'+							  
										'</tr>'+
										'<tr>'+
										  '<td>COMPRAS</td>'+
										'<td><textarea id="compras" class="notas" placeholder="Faltantes de productos, oportunidades de negocios"></textarea></td>'+							  
									     '<td>MERCADEO</td>'+
										'<td><textarea id="mercadeo" class="notas" placeholder="Situaciones que están afectando a las ventas, clientes, vendedores, planes implementados y resultados, propuestas de actividades, etc"></textarea></td>'+							  
									     '<td>CARTERA:</td>'+
										'<td><textarea id="cartera" class="notas" placeholder="Casos específicos con clientes, propuestas de incrementos de cupos, mora, etc"></textarea></td>'+							  
										'</tr>'+
										'<tr>'+
										  '<td>LOGISTICA</td>'+
										'<td><textarea id="logistica" class="notas" placeholder="Hechos que han afectado las ventas, positivos o negativos, propuestas"></textarea></td>'+							  
									     '<td>VENDEDORES:</td>'+
										'<td><textarea id="vendedores" class="notas" placeholder="Situaciones importantes presentadas, cumplimiento o no del ppto de ventas y de recaudos, aspectos a resaltar,etc"></textarea></td>'+							  
									     '<td>PROVEEDORES</td>'+
										'<td><textarea id="proveedores" class="notas" placeholder="Reuniones realizadas y resultados, propuestas de proveedores a revisar y a reunirse con sus razones, situación en la competencia, acciones que han impactado positivamente en las ventas, sugerencias, etc"></textarea></td>'+							  
										'</tr>'+
									    '</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break; 
						case 12 : {
								titulo='VELAR POR EL CUMPLIMIENTO DEL PRESUPUESTO DE VENTAS.';
								tabla='<input type="hidden" id="caso" value="12"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>ZONA</td>'+
										  '<td><select class="form-control" id="zona">'+
											'<option value="TODAS LA ZONAS">TODAS LAS ZONAS</option>'+
											'<option value="ZONA 1">ZONA1</option>'+
											'<option value="ZONA 2">ZONA2</option>'+
											'<option value="ZONA 3">ZONA3</option>'+
											'<option value="ZONA 4">ZONA4</option>'+
											'<option value="ZONA 5">ZONA5</option>'+
											'<option value="ZONA 6">ZONA6</option>'+
											'<option value="ZONA 7">ZONA7</option>'+
											'<option value="ZONA 8">ZONA8</option>'+
											'<option value="ZONA 9">ZONA9</option>'+
											'<option value="ZONA 10">ZONA10</option>'+
											'<option value="ZONA 11">ZONA11</option>'+
											'<option value="ZONA 12">ZONA12</option>'+
											'<option value="ZONA 13">ZONA13</option>'+
											'<option value="ZONA 14">ZONA14</option>'+
											'<option value="ZONA 15">ZONA15</option>'+
											'<option value="ZONA 16">ZONA16</option>'+
											'<option value="ZONA 17">ZONA17</option>'+
											'<option value="ZONA 18">ZONA18</option>'+
											'<option value="ZONA 19">ZONA19</option>'+
											'<option value="ZONA 20">ZONA20</option>'+
											'<option value="ZONA 21">ZONA21</option>'+
											'<option value="ZONA 22">ZONA22</option>'+ 
										   '</select><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 			
									    '</tr>'+
										'<tr>'+
										'<td>CONTACTADO</td>'+
										'<td><textarea id="contactado" class="notas" placeholder="Contactado"></textarea></td>'+		
									    '<td>OBJETIVO</td>'+
										'<td><textarea id="objetivos" class="notas" placeholder="Objetivo"></textarea></td>'+		 
									    '</tr>'+ 
										'<tr>'+
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="resultados" class="notas" placeholder="Resultados"></textarea></td>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="compromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
									    '</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break; 
						case 13 : {
 								titulo='SEGUIMIENTO A RUTAS PRODUCTIVAS';
								tabla='<input type="hidden" id="caso" value="13"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td><input type="text" id="Buscar_zona" class="form-control" placeholder="Buscar Zona"></td>'+
										  '<td>COD ZONA</td>'+
										  '<td><input type="text" id="zona" class="form-control" readonly> <input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+
 										  '<td>ZONA</td>'+
										  '<td><input type="text" id="Nombre_zona" class="form-control" readonly> </td>'+ 	 			
									    '</tr>'+ 
										'<tr>'+
										'<td>VENDEDOR</td>'+
										'<td><input type="text" id="vendedor" class="form-control"></td>'+ 
									    '</tr>'+ 
										'<tr>'+
										'<td>PROM VISIT DIA-TOT VISIT MES:</td>'+
										'<td><textarea id="Prom_1" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>PROM HORA ING - PROM HORA SAL:</td>'+
										'<td><textarea id="Prom_2" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>HORAS LAB DIA-PROM HRS MES:</td>'+
										'<td><textarea id="Prom_3" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>% CUMP VISIT DIA-% CUMP VISIT ACUM:</td>'+
										'<td><textarea id="Prom_4" class="notas" placeholder=""></textarea></td>'+ 
										'<tr>'+
										'<td>% OCUP DIA-% TOT OCUP MES:</td>'+
										'<td><textarea id="Prom_5" class="notas" placeholder=""></textarea></td>'+ 
									    '</table><div class="table-responsive"><table class="form" width="100%">'+		 			   
										'</tr>'+  
									    '</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break;  
						case 14 : {
 								titulo='ACCIONES PARA EL DESARROLLO DE LAS VENTAS A TRAVES DE LA PW';
								tabla='<input type="hidden" id="caso" value="14"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>Adicionar:</td>'+
										  '<td><select class="form-control" id="acciones" onchange="Cambio_estado_select()">'+
											'<option value="GENERALES">GENERALES</option>'+
											'<option value="CLIENTES">CLIENTES</option>'+
											'<option value="TRANSFERENCISTAS">TRANSFERENCISTAS</option>'+
										   '</select><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 			
										'<td><input type="text" id="Buscar_cli" class="form-control" placeholder="Buscar clientes"></td>'+   
									    '</tr>'+
									    '</tbody>'+
										'<tbody id="generales">'+
										'<tr>'+
										'<td>GENERALES:</td>'+
										'<td><textarea id="GenActividades" class="notas" placeholder="Generales"></textarea></td>'+ 
										'<td>FECHA:</td>'+
										'<td><input type="date" id="GenFecha" class="form-control"></td>'+   
									    '</tr>'+ 
										'<tr>'+
										'<td>OBJETIVOS:</td>'+
										'<td><textarea id="GenObjetivos" class="notas" placeholder="Objetivos"></textarea></td>'+  
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="GenResultados" class="notas" placeholder="Objetivos"></textarea></td></tr>'+  
										'<tr>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="GenCompromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
										'</tbody>'+
										'<tbody id="clientes">'+
										'<tr>'+
										'<td>CODIGO:</td>'+
										'<td><input type="text" id="CliCodigo" class="form-control" readonly></td>'+   
										'<td>NOMBRE CLIENTE:</td>'+
										'<td><input type="text" id="CliNombre" class="form-control" readonly></td>'+   
									    '</tr>'+ 
										'<tr>'+
										'<td>TRATAMIENTO:</td>'+
										'<td><input type="text" id="CliTratamiento" class="form-control"></td>'+   
										'<td>POBLACION:</td>'+
										'<td><input type="text" id="CliPoblacion" class="form-control" readonly></td>'+   
										'<tr>'+
										'<td>ZONA:</td>'+
										'<td><input type="text" id="CliZona" class="form-control" readonly></td></tr>'+ 
										'<td>FECHA:</td>'+
										'<td><input type="date" id="CliFecha" class="form-control"></td></tr>'+ 
										'<tr>'+
										'<td>OBJETIVOS:</td>'+
										'<td><textarea id="CliObjetivos" class="notas" placeholder="Objetivos"></textarea></td>'+  
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="CliResultados" class="notas" placeholder="Objetivos"></textarea></td></tr>'+  
										'<tr>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="CliCompromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
										'</tbody>'+
										'<tbody id="transferencista">'+
										'<tr>'+
										'<td>DIVISION PROVEEDOR:</td>'+
										'<td><input type="text" id="TranDivision" class="form-control"></td></tr>'+ 
										'<td>FECHA:</td>'+
										'<td><input type="date" id="TranFecha" class="form-control"></td>'+   
									    '</tr>'+  
										'<tr>'+
										'<td>OBJETIVOS:</td>'+
										'<td><textarea id="TranObjetivos" class="notas" placeholder="Objetivos"></textarea></td>'+  
										'<td>RESULTADOS:</td>'+
										'<td><textarea id="TranResultados" class="notas" placeholder="Resultados"></textarea></td></tr>'+  
										'<tr>'+
										'<td>COMPROMISOS:</td>'+
										'<td><textarea id="TranCompromisos" class="notas" placeholder="Compromisos"></textarea></td></tr>'+ 
										'</tbody></tbody>'+
								  		'</table><div class="table-responsive"><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table></div>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break; 
						case 15 : {
								titulo='ACTIVIDADES PROVEEDORES CONVENIO AÑO';
								tabla='<input type="hidden" id="caso" value="15"><table class="form" width="100%">'+
									  '<tbody>'+
										'<tr>'+
										  '<td>NIT PROVEEDOR</td>'+
										  '<td><input type="text" id="proveedor" class="form-control"><input type="hidden" id="id"><input type="hidden" id="id_det"></td>'+ 
										  '<td>GRUPO DE ARTICULOS</td>'+
										  '<td><input type="text" id="grupo" class="form-control"></td>'+ 				
									    '</tr>'+
										'<tr>'+
										  '<td>OBJETIVO</td>'+
										  '<td><textarea id="objetivo" class="notas" placeholder="Objetivo"></textarea></td>'+ 
										  '<td>RESULTADO</td>'+
										  '<td><textarea id="resultado" class="notas" placeholder="Resultado"></textarea></td>'+ 
										'</tr>'+
									    '</table><table class="form" width="100%">'+							 			   
								   		'<tbody id="body_gestion3"></tbody>'+
								  		'</table>';
								 		botones='<button type="button" class="btn btn-info success"  onClick="Guarda_gestion('+caso+','+id_unico+');">Insertar</button>'+
										'<button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>'; 
							}break;
							
									 
								}
	 							 
	if(caso==13){
		 
      $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	 $('#Buscar_zona').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/GestionComercial.php",
						dataType: "json",
						data: {
							op   : "B_ZONAS",
 							  org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){ 
							console.log(data)
						     response(data);
  						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				
				$("#zona").val(ui.item.ZONA_VENTAS);
				$("#Nombre_zona").val(ui.item.ZONA_DESCRIPCION); 
				//-------------------------------------------------------------------------------------------------------------
	 

			}
		});
     Info_gestion(caso,id_unico);
	} else
		if(caso==7){
	
     $("#body_gestion2, #titulo_gestion2, #footer_gestion2").empty();
     $("#titulo_gestion2").append(titulo);
     $("#body_gestion2").append(tabla);
     $("#footer_gestion2").append(botones);
     Info_gestion(caso,id2);
		Suma_puntos()
	} else 							 
	if(caso==14){
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	 Cambio_estado_select();	 	
		$('#Buscar_cli').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/GestionComercial.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
 						    org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){
						     response(data);
  						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				
				$("#CliNombre").val(ui.item.NOMBRES);
				$("#CliCodigo").val(ui.item.CODIGO_SAP);
				$("#CliPoblacion").val(ui.item.CIUDAD);
				$("#CliZona").val(ui.item.ZONA_DESCRIPCION); 
				//-------------------------------------------------------------------------------------------------------------
	 

			}
		});
		
     Info_gestion(caso,id_unico);
	} else 							 
	if(caso==5){
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
 		$('#Buscar_clie').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/GestionComercial.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
 						    org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){
						     response(data);
  						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				
				$("#nombre_cliente").val(ui.item.NOMBRES);
				$("#cod_sap").val(ui.item.CODIGO_SAP);
				$("#nit_cliente").val(ui.item.NIT);
				$("#ciudad").val(ui.item.CIUDAD);
				//$("#CliZona").val(ui.item.ZONA_DESCRIPCION); 
				$("#departamento").val(ui.item.DEPARTAMENTO); 
				//-------------------------------------------------------------------------------------------------------------
	 

			}
		});
		
     Info_gestion(caso,id_unico);
	} else 							 
	if(caso==10){
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	 	$('#cliente').autocomplete({
			       source : function(request,response) {//alert();
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/PW-SAP.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
 							  org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){
						     response(data);
  						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				
				//////MODIFICACIONES DE BODEGAS AQUI REVISAR 
				
				$("#cliente").val(ui.item.nombre);
				$("#cod_sap").val(ui.item.codigo_sap);
				$("#nit").val(ui.item.nit);
				$("#razon").val(ui.item.razon_comercial);
				$("#depto").val(ui.item.departamento);
				$("#ciudad").val(ui.item.ciudad);
				//-------------------------------------------------------------------------------------------------------------
	 

			}
		});
     Info_gestion(caso,id_unico);
	} else
	{ 
     $("#body_gestion, #titulo_gestion, #footer_gestion").empty();
     $("#titulo_gestion").append(titulo);
     $("#body_gestion").append(tabla);
     $("#footer_gestion").append(botones);
	
     Info_gestion(caso,id_unico);
	}

}
function Cambio_estado_select(){
	var opcion= $("#acciones").val();
 	if (opcion=='GENERALES'){
		$("#generales").show();
		$("#clientes").hide();
		$("#transferencista").hide();
		$("#Buscar_cli").hide();
	} else
	if (opcion=='CLIENTES'){
		$("#clientes").show();
		$("#Buscar_cli").show();
		$("#generales").hide();
		$("#transferencista").hide();
	} else
	{
		$("#transferencista").show();
		$("#clientes").hide();
		$("#generales").hide();  
		$("#Buscar_cli").hide();}
}
function Valida_limpia_caso14(){
	var opcion= $("#acciones").val();
 	if (opcion=='GENERALES'){
 	$("#acciones").val(); 
	$("#GenActividades").val(); 
	$("#GenFecha").val(); 
	$("#GenObjetivos").val(); 	
	$("#GenResultados").val();
	$("#GenCompromisos").val();
	$("#CliCodigo").val('');
	$("#CliNombre").val('');
	$("#CliTratamiento").val('');
	$("#CliPoblacion").val('');
	$("#CliZona").val('');
	$("#CliFecha").val('');
	$("#CliObjetivos").val('');
	$("#CliResultados").val('');
	$("#CliCompromisos").val('');
	$("#TranDivision").val('');
	$("#TranFecha").val('');
	$("#TranObjetivos").val('');
	$("#TranResultados").val('');
	$("#TranCompromisos").val('');
	$("#Buscar_cli").val('');
	} else
	if (opcion=='CLIENTES'){
		
 	$("#acciones").val(); 
	$("#GenActividades").val(''); 
	$("#GenFecha").val(''); 
	$("#GenObjetivos").val(''); 	
	$("#GenResultados").val('');
	$("#GenCompromisos").val('');
	$("#CliCodigo").val();
	$("#CliNombre").val();
	$("#CliTratamiento").val();
	$("#CliPoblacion").val();
	$("#CliZona").val();
	$("#CliFecha").val();
	$("#CliObjetivos").val();
	$("#CliResultados").val();
	$("#CliCompromisos").val();
	$("#TranDivision").val('');
	$("#TranFecha").val('');
	$("#TranObjetivos").val('');
	$("#TranResultados").val('');
	$("#TranCompromisos").val('');
	} else
	{
		
 	$("#acciones").val(); 
	$("#GenActividades").val(); 
	$("#GenFecha").val(); 
	$("#GenObjetivos").val(); 	
	$("#GenResultados").val();
	$("#GenCompromisos").val();
	$("#CliCodigo").val('');
	$("#CliNombre").val('');
	$("#CliTratamiento").val('');
	$("#CliPoblacion").val('');
	$("#CliZona").val('');
	$("#CliFecha").val('');
	$("#CliObjetivos").val('');
	$("#CliResultados").val('');
	$("#CliCompromisos").val('');
	$("#Buscar_cli").val('');
	$("#TranDivision").val();
	$("#TranFecha").val();
	$("#TranObjetivos").val();
	$("#TranResultados").val();
	$("#TranCompromisos").val();}  
}
function Agregar_gestion_tabla(tabla){
      tabla=  '<tr>'+
          '<td>'+$("#cod_sap").val()+'</td>'+
          '<td>'+$("#nit_cliente").val()+'</td>'+                  
          '<td>'+$("#nombre_cliente").val()+'</td>'+
          '<td>'+$("#razon_social").val()+'</td>'+                  
          '<td>'+$("#departamento").val()+'</td>'+
          '<td>'+$("#ciudad").val()+'</td>'+                  
          '<td>'+$("#proyectado").val()+'</td>'+
          '<td>'+$("#ejecutado").val()+'</td>'+                  
          '<td>'+$("#cumplimiento").val()+'</td>'+
          '<td>'+$("#presu_cartera").val()+'</td>'+                  
          '<td>'+$("#recaudo").val()+'</td>'+
          '<td>'+$("#v_prog").val()+'</td>'+                  
          '<td>'+$("#t_prog").val()+'</td>'+
          '<td>'+$("#vendedor").val()+'</td>'+                  
          '<td>'+$("#televendedor").val()+'</td>'+
          '<td>'+$("#promedio_venta3").val()+'</td>'+
          '<td>'+$("#participacion").val()+'</td>'+
          '<td>'+$("#participacion_acu").val()+'</td>'+
          '<td>'+$("#promedio_mes6").val()+'</td>'+
          '<td>'+$("#oficina").val()+'</td>'+
          '<td>'+$("#variacion_prom").val()+'</td>'+
          '<td>'+$("#part").val()+'</td>'+
          '<td>'+$("#fecha1").val()+'</td>'+
          '<td>'+$("#obj_contacto1").val()+'</td>'+
          '<td>'+$("#resultado_contacto1").val()+'</td>'+
          '<td>'+$("#fecha2").val()+'</td>'+
          '<td>'+$("#obj_contacto2").val()+'</td>'+
          '<td>'+$("#resultado_contacto2").val()+'</td>'+
          '<td>'+$("#fecha3").val()+'</td>'+
          '<td>'+$("#obj_contacto3").val()+'</td>'+
          '<td>'+$("#resultado_contacto3").val()+'</td>'+
          '<td>'+$("#fecha4").val()+'</td>'+
          '<td>'+$("#obj_contacto4").val()+'</td>'+
          '<td>'+$("#resultado_contacto4").val()+'</td>'+
        '</tr>';
    $(":text").each(function(){	
			$($(this)).val('');
	});
    $("#contenido_gestion").append(tabla);
}
function Agregar_gestion_tabla2(tabla){
      tabla=  '<tr>'+
          '<td>'+$("#analisis").val()+'</td>'+
          '<td>'+$("#acciones").val()+'</td>'+                  
          '<td>'+$("#fecha_gestion2").val()+'</td>'+
          '<td>'+$("#responsable").val()+'</td>'+  
        '</tr>'; 
    $("#contenido_gestion").append(tabla);
}
function fnExcelReport2(id)
{
    var tab_text="<table border='2px'><tr bgcolor='#87AFC6'>";
    var textRange; var j=0;
    tab = document.getElementById(id); // id of table

    for(j = 0 ; j < tab.rows.length ; j++) 
    {     
        tab_text=tab_text+tab.rows[j].innerHTML+"</tr>";
        //tab_text=tab_text+"</tr>";
    }

    tab_text=tab_text+"</table>";
    tab_text= tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
    tab_text= tab_text.replace(/<img[^>]*>/gi,""); // remove if u want images in your table
    tab_text= tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

    var ua = window.navigator.userAgent;
    var msie = ua.indexOf("MSIE "); 

    if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
    {
        txtArea1.document.open("txt/html","replace");
        txtArea1.document.write(tab_text);
        txtArea1.document.close();
        txtArea1.focus(); 
        sa=txtArea1.document.execCommand("SaveAs",true,"Say Thanks to Sumit.xls");
    }  
    else                 //other browser not tested on IE 11
        sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));  

    return (sa);
}

$(function() {


  $("#body_gestion3 tr").each(function(){
	  console.log($(this).html());
  })
	
	
$("#Exportar_b").click(function(){ 
	if($("#Reporte_gerencia").html() != ''){
	  Exportar('Reporte_gerencia');
	}else{
	   swal('Oops','No hay nada que exportar!','warning');
	}
});
	
	
	CargarGerentes();
	
	bs_input_file();
	$("#op1").show();
	$("#op2").hide();
	$("#TipoProg").change(function(){
	  if($(this).val() == "N"){
		  $("#op1").hide();
		  $("#op2").show();
	  }else{
	      $("#op1").show();
		  $("#op2").hide();
	  }
	});
	

	
	$("#DatosImportados").html('');
	$("#filename").val('');
	$("#filename").change(function(e) {
     var tabla = '<table class="table" id="tDetalle" align="center" width="100%">'+
				  '<thead>'+
					'<tr>'+
					 '<th>Código</th>'+
					 '<th>Descripción</th>'+
					 '<th>Fecha</th>'+
					'</tr>'+
				  '</thead>'+
				  '<tbody>';
	var ext = $("input#filename").val().split(".").pop().toLowerCase();
	if($.inArray(ext,["csv"]) == -1) {
		alert('Solo se permiten archivos CSV');
		$("#filename").val('');
		return false;
	}
	if (e.target.files != undefined) {
		var reader = new FileReader();
			reader.onload = function(e) {
					var csvval  = e.target.result.split("\n");
					var totales = 0;
						for(var i = 0;i<csvval.length;i++){
							var row = csvval[i];
							if(row!=''){
								var col = row.split(',');
								var desc = '';
								switch(col[0]){
									case '1' : {desc = 'Capacitar a la fuerza de ventas';}break;
									case '2' : {desc = 'Controlar a través de ADG las visitas de los ejecutivos de venta a clientes';}break;
									case '3' : {desc = 'Cumplir la programación de visitas';}break;
									case '4' : {desc = 'Liderar reuniones con otras áreas';}break;
									case '5' : {desc = 'Mantener relaciones directas con los clientes Pareto, en especial del Grupo de droguerías';}break;
									case '6' : {desc = 'Propuestas de estrategias innovadoras que generen valor en la relación con el cliente';}break;
									case '7' : {desc = 'Realizar acompañamiento a ejecutivos de venta en sus zonas de trabajo';}break;
									case '8' : {desc = 'Realizar análisis mensual de ventas por productos o marcas en cada uno de los distintos mercados';}break;
									case '9' : {desc = 'Realizar negociaciones con proveedores';}break;
									case '10': {desc = 'Realizar negociaciones puntuales con clientes';}break;
									case '11': {desc = 'Reporte semanal de novedades';}break;
									case '12': {desc = 'Velar por el cumplimiento del presupuesto de ventas';}break;
									case '13': {desc = 'Seguimiento a rutas productivas';}break;
									case '14': {desc = 'Acciones para el desarrollo de las ventas a través de la pw.';}break;
									case '15': {desc = 'Actividades Proveedores Convenio Año';}break;
								}
								tabla+="<tr>"+
									     "<td>"+col[0]+"</td>"+//codigo
									     "<td>"+desc+"</td>"+//descripcion
									     "<td>"+col[1]+"</td>"+//valor
										"</tr>";
	}
						 }
						 tabla+='</tbody></table>';
						 $("#DatosImportados").html(tabla);
		
		  };
	   reader.readAsText(e.target.files.item(0));					
	}	
	return false;	
	});
	$("#tab2").click(function(){
	 BuscarProgramados();
	});
	
	
	
	
});