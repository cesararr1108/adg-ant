 

function cargarHistorial(){
	
	const almacen=$("#AlmacenHis").val();
	
	 $.ajax({
		   type    : "POST",
		   url     : "../models/RptIndicadoresLogisticaDet.php",
		   dataType: "json",
		   async   : true,
		   beforeSend: function(){
			  $("#result_historia").html('<div class="alert alert-warning">Cargando ... </div>');
			  $("button,select,input").attr("disabled",true);
		   },
		   data: {
					op   		: "H",
					almacen  	: almacen,
			   		fecha_ini	:$("#fh_ini").val(),
			   		fecha_fin	:$("#fh_fin").val()
				},
		  success: function(data){
			  
			   $("button,select,input").attr("disabled",false);
			  
			  console.log(data);
			  let data_sep	=data[0].separacion;
			  let data_fact	=data[0].facturacion;
			  let data_emp	=data[0].empaque;
			  let data_desp	=data[0].despachos;
			  
			  console.log(data[0]);
			  
			  
			  h1="INDICADOR DE SEPARACION - (# pedidos separados/total de pedidos generados en el día)*100";
			  
			        tb1="<div class=''><h4>"+h1+"</h4></div>";
					tb1+='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">OT GENERADAS</th>'+
						   			'<th width="10%">NO SEP</th>'+
						   			'<th width="10%">SEP(dia)</th>'+
						   			'<th width="10%">SEP(dia ac)</th>'+
						   			'<th width="10%">TOTAL OT SEP. DIA</th>'+
						   			'<th width="10%">%SEP DIA</th>'+
						   			'<th width="10%">%SEP(DIA AC)</th>'+
						   			'<th width="10%">%TOTAL SEP DIA</th>'+
						   			'<th width="10%">%NO SEP</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb1+='<tbody>';			  
			  
			    
			  	data_sep.forEach(resp=>{
				
						  
							tb1+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center">'+resp.ot_generadas+'</td>'+
								'<td class="text-center text-danger">'+resp.ot_no_separadas+'</td>'+
								'<td class="text-center">'+resp.ot_sep_dia+'</td>'+
								'<td class="text-center">'+resp.ot_arrastre_sep_dia+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.ot_separadas_todal+'</div></td>'+
								'<td class="text-center">'+resp.pcj_sep_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_arrastre_sep_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_sep_total+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_no_sep+'</td>'+
							
						    '</tr>';					  
						  
					  });
					  
					  tb1+='</tbody>';
					  tb1+='</table>';
			  
			  /*
			    	FACTURACION
			  */
			  
			  		h2="INDICADOR DE FACTURACION - (# pedidos facturados/total de pedidos separados en el día)*100";
			  		
			  		tb2="<div class=''><h4>"+h2+"</h4></div>";
			  		tb2+='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">OT SEP</th>'+
						   			'<th width="10%">OT NO FACT</th>'+
						   			'<th width="10%">OT FACT(dia)</th>'+
						   			'<th width="10%">OT FACT(dia acu)</th>'+
						   			'<th width="10%">OT TOTAL FACT DIA</th>'+
									'<th width="10%">FACTURAS</th>'+
						   			'<th width="10%">%FACT DIA</th>'+
						   			'<th width="10%">%FACT (DIA AC)</th>'+
						   			'<th width="10%">%TOTAL FACT DIA</th>'+
						   			'<th width="10%">%NO FACT</th>'+ 
						   		'</tr>'+
						   '</thead>';
					    tb2+='<tbody>';
			  
			  
			  data_fact.forEach(resp=>{
				  
							tb2+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.ot_generadas+'</div></td>'+
								'<td class="text-center text-danger">'+resp.ot_no_facturadas+'</td>'+
								'<td class="text-center">'+resp.ot_facturadas+'</td>'+
								'<td class="text-center">'+resp.ot_facturadas_arrastres+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.total_facturas+'</div></td>'+
								'<td class="text-center">'+resp.facturas_generadas+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_facturadas_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_facturadas_arrastre+'</td>'+
								'<td class="text-center">'+resp.pcj_total_facturadas+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_no_facturadas+'</td>'+
						    '</tr>';				  
				  
			  });
			  
			 tb2+='</tbody>';
			 tb2+='</table>';
			  
			 
			 /*
			 	EMPAQUE
			 */ 
			  
			   h3="INDICADOR DE EMPAQUE -(# pedidos empacados/total de pedidos facturados en el día)*100";
			  		
			   tb3="<div class=''><h4>"+h3+"</h4></div>";
			   tb3+='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">FACT GENERADAS</th>'+
						   			'<th width="10%">NO EMP</th>'+
						   			'<th width="10%">EMP(dia)</th>'+
						   			'<th width="10%">EMP(dia ac)</th>'+
						   			'<th width="10%">TOTAL EMP</th>'+
						   			'<th width="10%">%EMP</th>'+
						   			'<th width="10%">%EMP(DIA AC)</th>'+
						   			'<th width="10%">%EMP TOTAL DIA</th>'+
						   			'<th width="10%">%NO EMP</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb3+='<tbody>';
			  
			  data_emp.forEach(resp=>{
			  	
							tb3+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.facturas_generadas+'</div></td>'+
								'<td class="text-center text-danger">'+resp.facturas_no_empacadas+'</td>'+
								'<td class="text-center">'+resp.facturas_empacadas+'</td>'+
								'<td class="text-center">'+resp.facturas_acumuladas_empacadas+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.facturas_empacadas_totales+'</div></td>'+
								'<td class="text-center">'+resp.pcj_empacadas_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_acumuladas+'</td>'+
								'<td class="text-center">'+resp.pcj_empacadas_total+'</td>'+
								'<td class="text-center">'+resp.pcj_no_empacadas+'</td>'+
						    '</tr>';			
			  });
			  
			 tb3+='</tbody>';
			 tb3+='</table>';
			  
			  
			 /*
			 	DESPACHOS
			 */ 
			  
			   h4="INDICADOR DE DESPACHOS -(# de pedidos despachados/ total de pedidos empacados en el día)*100";
			  		
			   tb4="<div class=''><h4>"+h4+"</h4></div>";
			 
				tb4+='<table class="table table-sm datos table-bordered" border="1" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">EMP</th>'+
						   			'<th width="10%">NO DESP</th>'+
						   			'<th width="10%">DESP</th>'+
						   			'<th width="10%">DESP AC</th>'+
						   			'<th width="10%">TOTAL DESP</th>'+
						   			'<th width="10%">%DESP</th>'+
						   			'<th width="10%">%DESP AC</th>'+
						   			'<th width="10%">%DEP TOTAL</th>'+
						   			'<th width="10%">%NO DESP</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb4+='<tbody>';
			  
			  data_desp.forEach(resp=>{
			
							tb4+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.empaques_generados+'</div></td>'+
								'<td class="text-center text-danger">'+resp.empaques_no_despachados+'</td>'+
								'<td class="text-center">'+resp.empaques_despachados+'</td>'+
								'<td class="text-center">'+resp.empaques_acumulados_despachados+'</td>'+
								'<td class="text-center"><div class="resaltado">'+resp.despachos_totales+'</div></td>'+
								'<td class="text-center">'+resp.pcj_empaques_despachados+'</td>'+
								'<td class="text-center">'+resp.pcj_empaques_acumulados_despachados+'</td>'+
								'<td class="text-center">'+resp.pcj_despachos_totales+'</td>'+
								'<td class="text-center">'+resp.pcj_despachos_no_despachados+'</td>'+
						    '</tr>';
			  	
			  });
			tb4+='</tbody>';
			tb4+='</table>';
			  
			  
			$("#result_historia").html(tb1+tb2+tb3+tb4);  
			  
		  }
		 }).fail(function(data){
		  console.error(data);
		  $("button,select,input").attr("disabled",false);
		  $("#result_historia").html('<div class="alert alert-warning">'+data.responseText+' </div>');
	  });
}


function cargarDiario(sw){
	
	const almacen=$("#Almacen").val();	
	let sw_calculo=0;
	if($("#calcular_ind").is(":checked")){
	     sw_calculo=1;
	 }
	
	fecha_calculo=$("#fecha_calculo").val();
	
	
	$.ajax({
		   type    : "POST",
		   url     : "../models/RptIndicadoresLogisticaDet.php",
		   dataType: "json",
		   async   : true,
		   beforeSend: function(){
			  $("button,select,input").attr("disabled",true);
			  $("#Result").html('<div class="alert alert-info">Cargando...</div>');
		   },
		   data: {
					op   		: "D",
					almacen  	: almacen,
			   		sw			: sw,
			  		fecha_calculo:fecha_calculo,
			   		sw_calculo	:sw_calculo
				},
		  success: function(data){
			   
			  
			  switch( sw ){
					 
				  case 1:
					  
					  $("#des_ind").html("INDICADOR DE SEPARACION - (# pedidos separados/total de pedidos generados en el día)*100");
					  
					   tb='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">OT GENERADAS</th>'+
						   			'<th width="10%">NO SEPARADAS</th>'+
						   			'<th width="10%">SEPARADAS(dia)</th>'+
						   			'<th width="10%">SEPARADAS(Dia acumulado)</th>'+
						   			'<th width="10%">TOTAL OT SEPARADAS. DIA</th>'+
						   			'<th width="10%">%SEPARADO DIA</th>'+
						   			'<th width="10%">%SEPARADO (DIA ACUMULADO)</th>'+
						   			'<th width="10%">%TOTAL SEPARADO DIA</th>'+
						   			'<th width="10%">%NO SEPARADO</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb+='<tbody>';
					  
					  
					  data.forEach(resp=>{
						  
							tb+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center">'+resp.ot_generadas+'</td>'+
								'<td class="text-center">'+resp.ot_no_separadas+'</td>'+
								'<td class="text-center">'+resp.ot_sep_dia+'</td>'+
								'<td class="text-center">'+resp.ot_arrastre_sep_dia+'</td>'+
								'<td class="text-center">'+resp.ot_separadas_todal+'</td>'+
								'<td class="text-center">'+resp.pcj_sep_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_arrastre_sep_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_sep_total+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_no_sep+'</td>'+
							
						    '</tr>';					  
						  
					  });
					  
					  tb+='</tbody>';
					  tb+='</table>';
					  
					  $("#Result").html(tb);
					  
				  break;
					  
				  case 2:
					  
					    $("#des_ind").html("INDICADOR DE FACTURACION - (# pedidos facturados/total de pedidos separados en el día)*100");
					  	
					   tb='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">OT SEPARACION</th>'+
						   			'<th width="10%">OT NO FACT</th>'+
						   			'<th width="10%">OT FACTURADA(dia)</th>'+
						   			'<th width="10%">OT FACTURADO(Dia acumulado)</th>'+
						   			'<th width="10%">OT TOTAL FACT</th>'+
						   			'<th width="10%">FACTURAS</th>'+
						   			'<th width="10%">%FACT DIA</th>'+
						   			'<th width="10%">%FACT (DIA ACUMULADO)</th>'+
						   			'<th width="10%">%TOTAL FACTURADO DIA</th>'+
						   			'<th width="10%">%NO FACTURADO</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb+='<tbody>';
					  
					  
					  data.forEach(resp=>{

							tb+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center">'+resp.ot_generadas+'</td>'+
								'<td class="text-center">'+resp.ot_no_facturadas+'</td>'+
								'<td class="text-center">'+resp.ot_facturadas+'</td>'+
								'<td class="text-center">'+resp.ot_facturadas_arrastres+'</td>'+
								'<td class="text-center">'+resp.total_facturas+'</td>'+
								'<td class="text-center">'+resp.facturas_generadas+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_facturadas_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_facturadas_arrastre+'</td>'+
								'<td class="text-center">'+resp.pcj_total_facturadas+'</td>'+
								'<td class="text-center">'+resp.pcj_ot_no_facturadas+'</td>'+
						    '</tr>';					  
						  
					  });
					  
					  tb+='</tbody>';
					  tb+='</table>';
					  
					  $("#Result").html(tb);					  	
					  
				  break;
					  
				  case 3:
					  
					  $("#des_ind").html("INDICADOR DE EMPAQUE -(# pedidos empacados/total de pedidos facturados en el día)*100");
					  
					   tb='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">FACTURAS GENERADAS</th>'+
						   			'<th width="10%">NO EMPACADAS</th>'+
						   			'<th width="10%">EMPACADO(dia)</th>'+
						   			'<th width="10%">EMPACADO(Dia acumulado)</th>'+
						   			'<th width="10%">TOTAL EMPACADO</th>'+
						   			'<th width="10%">%EMPACADO</th>'+
						   			'<th width="10%">%EMPACADO (DIA ACUMULADO)</th>'+
						   			'<th width="10%">%EMPACADO TOTAL DIA</th>'+
						   			'<th width="10%">%NO EMPACADO</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb+='<tbody>';

					  data.forEach(resp=>{

							tb+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center">'+resp.facturas_generadas+'</td>'+
								'<td class="text-center">'+resp.facturas_no_empacadas+'</td>'+
								'<td class="text-center">'+resp.facturas_empacadas+'</td>'+
								'<td class="text-center">'+resp.facturas_acumuladas_empacadas+'</td>'+
								'<td class="text-center">'+resp.facturas_empacadas_totales+'</td>'+
								'<td class="text-center">'+resp.pcj_empacadas_dia+'</td>'+
								'<td class="text-center">'+resp.pcj_acumuladas+'</td>'+
								'<td class="text-center">'+resp.pcj_empacadas_total+'</td>'+
								'<td class="text-center">'+resp.pcj_no_empacadas+'</td>'+
						    '</tr>';					  
						  
					  });
					  
					  tb+='</tbody>';
					  tb+='</table>';
					  
					  $("#Result").html(tb);	  
					  
				  break;
				  
				  case 4:
					  
					   $("#des_ind").html("INDICADOR DE DESPACHOS -(# de pedidos despachados/ total de pedidos empacados en el día)*100");
					  
					   tb='<table class="table table-sm datos table-bordered" width="100%">'+
						   	'<thead>'+
						   		'<tr>'+
						   			'<th width="5%">DIA</th>'+
						   			'<th width="5%">FECHA</th>'+
						   			'<th width="10%">EMPACADAS</th>'+
						   			'<th width="10%">NO DESPACHADO</th>'+
						   			'<th width="10%">DESPACHADO</th>'+
						   			'<th width="10%">DESPACHADO ACUMULADO</th>'+
						   			'<th width="10%">TOTAL DESPACHADO</th>'+
						   			'<th width="10%">%DESPACHADO</th>'+
						   			'<th width="10%">%DESPACHADO ACUMULADO</th>'+
						   			'<th width="10%">%DEPACHADO TOTAL</th>'+
						   			'<th width="10%">%NO DESPACHADOS</th>'+
						   		'</tr>'+
						   '</thead>';
					    tb+='<tbody>';

					  data.forEach(resp=>{

						  /*
						  	'empaques_generados'					=>$reg["EMPAQUES_GENERADOS"],
							'empaques_despachados'					=>$reg["EMPAQUES_DESPACHADOS"],
							'empaques_no_despachados'				=>$reg["EMPAQUES_NO_DESPACHADOS"],
							'empaques_acumulados_despachados'		=>$reg["EMPAQUES_ACUMULADOS_DESPACHADOS"],
							'despachos_totales'						=>$reg["DESPACHOS_TOTALES"],
							'pcj_empaques_despachados'				=>$reg["PCJ_EMPAQUES_DESPACHADOS"],
							'pcj_empaques_acumulados_despachados'	=>$reg["PCJ_EMPAQUES_ACUMULADOS_DESPACHADOS"],
							'pcj_despachos_totales'					=>$reg["PCJ_DESPACHOS_TOTALES"],
							'pcj_despachos_no_despachados'			=>$reg["PCJ_EMPAQUES_NO_DESPACHADOS"]
						  */
							tb+='<tr>'+
								'<td>'+resp.dia+'</td>'+
								'<td>'+resp.fecha+'</td>'+
								'<td class="text-center">'+resp.empaques_generados+'</td>'+
								'<td class="text-center">'+resp.empaques_no_despachados+'</td>'+
								'<td class="text-center">'+resp.empaques_despachados+'</td>'+
								'<td class="text-center">'+resp.empaques_acumulados_despachados+'</td>'+
								'<td class="text-center">'+resp.despachos_totales+'</td>'+
								'<td class="text-center">'+resp.pcj_empaques_despachados+'</td>'+
								'<td class="text-center">'+resp.pcj_empaques_acumulados_despachados+'</td>'+
								'<td class="text-center">'+resp.pcj_despachos_totales+'</td>'+
								'<td class="text-center">'+resp.pcj_despachos_no_despachados+'</td>'+
						    '</tr>';					  
						  
					  });
					  
					  tb+='</tbody>';
					  tb+='</table>';
					  
					  $("#Result").html(tb);					  
					  
				  break;
			  }
			  
			  $("button,select,input").attr("disabled",false); 
			  
		  }
		 }).fail(function(data){
		  console.error(data);
		 $("button,select,input").attr("disabled",false);
		 $("#Result").html('<div class="alert alert-ERROR">'+data.responseText+'</div>');
	  });
	
}

$(function(){
	
$("#Organizacion").val(parent.parent.$("#org").val());

$("#Almacen").html(Almacenes());
$("#AlmacenHis").html(Almacenes());
	

	
	
 $("#fecha,#fh_ini,#fh_fin,#fecha_calculo").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100,
	 		 maxDate:'-1d'
});
$("#fecha,#fh_ini,#fh_fin,#fecha_calculo").val(FechaActual());	
	

	
	$("#separacion").click(function(){
		
		cargarDiario(1);
		
	});
	
	$("#factura").click(function(){
		
		cargarDiario(2);
		
	});
	
	$("#empaque").click(function(){
		
		cargarDiario(3);
		
	});
	
	$("#despacho").click(function(){
		
		cargarDiario(4);
		
	});
	
	$("#historial").click(function(){
		
		cargarHistorial();
		
	});
	
});