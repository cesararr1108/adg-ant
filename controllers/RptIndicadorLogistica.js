$(function(){
	$("#Organizacion").val(parent.parent.$("#org").val());
	$("#vlrBolsa").val(formatNum(1037900,''));
	$("#vlrBolsa").on('blur',function(){
	 if($(this).val() == ''){
	   $(this).val(0);
	 }
	 
	 $(this).val(formatNum($(this).val(),'')); 
	});
	$("#Almacen").html(Almacenes());
    $("#fhIni,#fhFin").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
	$("#fhIni,#fhFin").val(FechaActual());

	$("#comparativo").change(function() {
		if(this.checked) {
			console.log('checked')

			$("#btn_separacion").attr("onclick","IndicadorTotal_comparativo('SEPARACION_ALL');");
			$("#btn_facturacion").attr("onclick","IndicadorTotal_comparativo('FACTURACION_ALL');");
			$("#btn_empaque").attr("onclick","IndicadorTotal_comparativo('EMPAQUE_ALL');");
		}else{
			console.log('sin checked')
			
			$("#btn_separacion").attr("onclick","Separacion('SEPARACION_ALL');");
			$("#btn_facturacion").attr("onclick","Facturacion('FACTURACION_ALL');");
			$("#btn_empaque").attr("onclick","Empaque('EMPAQUE_ALL');");
		}
	});
	 
});
function Facturacion(){
 var alm = '';
 switch($("#Almacen").val()){
  case 'D01':{alm = '1100';}break;
  case 'C01':{alm = '1200';}break;
  case 'M01':{alm = '2100';}break;
  case 'B01':{alm = '2200';}break;
  case 'L01':{alm = '2300';}break;
  case 'R01':{alm = '2400';}break;
 }
 var fh1 = $("#fhIni").val();
 var fh2 = $("#fhFin").val();
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptIndicadorLogistica.php",
		dataType: "json",
		beforeSend: function(){
		},
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op : "FACTURACION",
			alm : alm,
			fh1 : fh1,
			fh2 : fh2
		},
	    async:false,
		success: function(data){
			
		  if(data!='' && data !=null){
			    
			    var pluginArrayArg = new Array();
				for(var i=0; i<=data.length-1; i++){
				 var dato = new Object();
					 dato.name = data[i].USUARIO;
					 dato.y    = Math.round(data[i].P_TOTAL*100)/100;
					 pluginArrayArg.push(dato);
				}
				var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
			   
			    Grafica(jsonArray,'FACTURACION DE PEDIDOS DEL '+fh1+' AL '+fh2,'container');
				$("#container2").hide();
			    var detalle = '';
				var cont    = 0;
				var tot_ped  = 0;
				var tot_prod = 0;
				var tot_item = 0;
				var tot_boni = 0;
				for(var i=0; i<=data.length-1; i++){
					var ppedido = Math.round(data[i].P_FACTURAS*100)/100;
					var pproducto =Math.round(data[i].P_PRODUCTOS*100)/100;
					var pitems = Math.round(data[i].P_ITEMS*100)/100;
					var ptotal = Math.round(data[i].P_TOTAL*100)/100;
					var boni   = Math.round(parseFloat((ptotal/100)*(unformatNum($("#vlrBolsa").val()))));
				     detalle+='<tr>'+
								'<td>'+data[i].USUARIO+'</td>'+
								'<td>'+data[i].NOMBRES+'</td>'+
								'<td>'+data[i].FACTURAS+'</td>'+
								'<td>'+data[i].PRODUCTOS+'</td>'+
								'<td>'+data[i].ITEMS+'</td>'+
								'<td>'+ppedido+'</td>'+
								'<td>'+pproducto+'</td>'+
								'<td>'+pitems+'</td>'+
								'<td>'+ptotal+'</td>'+
								'<td>'+formatNum(boni)+'</td>'+
							   '</tr>';
					 cont++;
					 tot_ped  += parseInt(data[i].FACTURAS);
					 tot_prod += parseInt(data[i].PRODUCTOS);
					 tot_item += parseInt(data[i].ITEMS);
					 tot_boni += boni;
				}
				var tabla ='<table class="form" align="center" width="100%">'+
			               '<thead>'+
						    '<tr>'+
							  '<th colspan="10">CANTIDAD DE REGISTROS ENCONTRADOS: '+cont+'</th>'+
							'</tr>'+
						    '<tr>'+
							  '<th>USUARIO</th>'+
							  '<th>NOMBRES</th>'+
							  '<th>FACTURAS</th>'+
							  '<th>PRODUCTOS</th>'+
							  '<th>ITEMS</th>'+
							  '<th>(30%) FACTURAS</th>'+
							  '<th>(20%) PRODUCTOS</th>'+
							  '<th>(50%) ITEMS</th>'+
							  '<th>% TOTAL</th>'+
							  '<th>BONIFICACION</th>'+
							'</tr>'+
						   '</thead>'+
						   '<tbody>'+detalle+'</tbody>'+
						   '<thead>'+
						    '<tr>'+
							  '<th colspan="2">TOTALES</th>'+
							  '<th>'+tot_ped+'</th>'+
							  '<th>'+tot_prod+'</th>'+
							  '<th>'+tot_item+'</th>'+
							  '<th>100%</th>'+
							  '<th>100%</th>'+
							  '<th>100%</th>'+
							  '<th>100%</th>'+
							  '<th>'+formatNum(tot_boni)+'</th>'+
							'</tr>'+
						   '</thead>'+
						   '</table>';
				 $("#Result").html(tabla);
				}else{
				 $("#container").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                      '</div>');
				 $("#container2").html("");	
				 $("#container2").hide();
				}
		}
   });	
	
   	IndicadorTotal('FACTURACION_ALL');
}



let ot_rango	=[];
let ot_sep_total=[];
let arrastres	=[];
let empaques	=[];
let despachos	=[];


function DetalleInd(sw){
		
	 var alm = $("#Almacen").val();
	 var fh1 = $("#fhIni").val();
	 var fh2 = $("#fhFin").val();	
	
	  var data=null;
	
	   switch(sw){
			  
		   case 1:	
			   data=	ot_rango;
			   $("#myModalLabel").text("OT CREADAS DEL "+fh1+" AL "+fh2);
			break;
		   case 2:	
			   data=	ot_sep_total;
			     $("#myModalLabel").text("OT SEPARADAS DEL "+fh1+" AL "+fh2);
			break;
		   case 3:	
			   data=	arrastres;
			     $("#myModalLabel").text("OT ARRASTRADAS "+fh1+" AL "+fh2);
			break;
		   case 4:	
			   data=	arrastres;
			     $("#myModalLabel").text("FACTURAS GENERADAS "+fh1+" AL "+fh2);
			break;
		    case 5:
			   data=	empaques;
			   $("#myModalLabel").text("(N° DE FACTURAS  "+fh1+" AL "+fh2+" VS EMPAQUE");
			 break;
		    case 6:
			   data=	despachos;
			   $("#myModalLabel").text("(N° DE FACTURAS EMPACADAS "+fh1+" AL "+fh2+" VS DESPACHADAS");
			 break;
		}
		
		if(sw ==1 || sw==2 || sw==3){
		   	tb='<table class="table">'+
				'<thead>'+
					'<th>Numero OT</th>'+
					'<th>Fecha creación</th>'+
					'<th>Inicio picking</th>'+
					'<th>Fin picking</th>'+
					'<th>Separado</th>'+
				'</thead>'+
			'<tbody>';
		 }
	
		if(sw==5){
		   	tb='<table class="table">'+
				'<thead>'+
					'<th>Fecha factura</th>'+
					'<th>Numero factura</th>'+
					'<th>Empacada</th>'+
				'</thead>'+
			'<tbody>';			 
		 }
	
		if(sw==6){
			
		   	tb='<table class="table">'+
				'<thead>'+
					'<th>NUMERO FACTURA</th>'+
					'<th>#DESPACHO</th>'+
					'<th>FECHA INICIO</th>'+
					'<th>FECHA FIN</th>'+
					'<th>DESPACHADA</th>'+
				'</thead>'+
			'<tbody>';			 
		 
		}
	
		for(var i=0;i<data.length;i++){
			
			var d=data[i];
			
			if(sw ==1 || sw==2 || sw==3){
				
			   			tb+='<tr>'+
							'<td>'+d.NUMERO_OT+'</td>'+
							'<td>'+d.FECHA_CREACION+'</td>'+
							'<td>'+d.INICIO_PICKING+'</td>'+
							'<td>'+d.FIN_PICKING+'</td>';

					if(sw!=2){

						if(d.NUMERO_SEP!='0'){
						   tb+='<td><div class=""><b>SI</b></div></td>';   
						}else{
							tb+='<td><b><div class="">NO</b></div></td>';   
						} 
					}else{
						tb+='<td><b>SI</b></td>';
					}

					tb+='</tr>';
			  }
			
			  if(sw==5){
				   
				  	if(d.EMPACADO=='0'){
						mensaje='<div class="alert alert-danger">NO</div>';
					}else{
						mensaje='<div class="alert alert-success">SI</div>';
					}
				  	
					tb+='<tr>';
				  	  tb+='<td>'+d.FECHA_HORA+'</td>';
					  tb+='<td>'+d.NUMERO_FACTURA+'</td>';
					  tb+='<td>'+mensaje+'</td>';
				  	tb+='</tr>';
				   
			   }
		
			  if(sw==6){
				
				  	if(d.DESPACHADA=='0'){
						mensaje='<div class="alert alert-danger">NO</div>';
					}else{
						mensaje='<div class="alert alert-success">SI</div>';
					}
				  
					tb+='<tr>';
				  	  tb+='<td>'+d.NUMERO_FACTURA+'</td>';
					  tb+='<td>'+d.ID_LOTE+'</td>';
				  	  tb+='<td>'+d.FECHA_INICIO+'</td>';
				  	  tb+='<td>'+d.FECHA_FIN+'</td>';
					  tb+='<td>'+mensaje+'</td>';
				  	tb+='</tr>';   
				  
			  }

			
		}//for
		
		tb+='</tbody>';
		tb+='</table>';
	
	$("#detalle_ot").html(tb);
	
}



/**/
function IndicadorTotal(opc,comp){
	//comp es para activar el comparativo
	
	 var alm = $("#Almacen").val();
	 var fh1 = $("#fhIni").val();
	 var fh2 = $("#fhFin").val();
	 		   $("#Result2").html("");
	
	 $.ajax({
		type		: "POST",
		url			: "../models/RptIndicadorLogistica.php",
		dataType	: "json",
		beforeSend	: function(){
			$("#Result2").html('<div class="alert alert-success"></div>');
		},
		data: {
			op  : opc,
			alm : alm,
			fh1 : fh1,
			fh2 : fh2
		},
	    async	:false,
		success	: function(data){
			
			//console.warn(data);
			ot_rango	=[];
			ot_sep_total=[];
			arrastres	=[];
			empaques	=[];
			despachos	=[];
			
			switch(opc){
				  
				case "SEPARACION_ALL":
					
					var tb='<table class="table" style="width:65%" border="1">'+
								 '<thead>'+
									'<tr>'+
										'<th  width="12%">SEDE</th>'+
										'<th  width="32%">N° OT CREADAS( '+fh1+' AL '+fh2+' )</th>'+
										'<th  width="32%">N° OT SEPARADAS( '+fh1+' AL '+fh2+' )</th>'+
										'<th  width="12%">N° ARRASTRES</th>'+
										'<th  width="12%">CUMPLIMIENTO %</th>'+
									'</tr>'+
								'</thead>'+
						'<tbody>';
					
						 var d			=data[0];
						 ot_rango		=d.ot_rango;
						 ot_sep_total	=d.ot_sep_total;
						 arrastres		=d.arrastres;
						 

						var ind			=(ot_sep_total.length/ot_rango.length)*100;
						var ind			=Math.round( ind *100)/100;

						tb+='<tr>'+
								'<td style="text-align:center"></td>'+
								'<td style="text-align:center" onclick="DetalleInd(1)"  data-toggle="modal"  href="#mi_modal" >'+ot_rango.length+'</td>'+
								'<td style="text-align:center" onclick="DetalleInd(2)"  data-toggle="modal"  href="#mi_modal">'+ot_sep_total.length+'</td>'+
								'<td style="text-align:center" onclick="DetalleInd(3)"  data-toggle="modal"  href="#mi_modal">'+arrastres.length+'</td>'+
								'<td style="text-align:center"><b>'+ind+'</b></td>'+
							'</tr>';
					tb+='</tbody>';
					tb+='</table>';

					$("#Result2").html(tb);
				break;
				case "FACTURACION_ALL":
					
					var tb='<table class="table" style="width:65%" border="1">'+
								 '<thead>'+
									'<tr>'+
										'<th  width="35%">N° OT SEPARADAS( '+fh1+' AL '+fh2+' )</th>'+
										'<th  width="15%">N° NO FACTURAS</th>'+
										'<th  width="15%">N° TOTAL</th>'+
										'<th  width="15%">CUMPLIMIENTO %</th>'+
									'</tr>'+
								'</thead>'+
						'<tbody>';

						
					for(var i=0;i<data.length;i++){
						
						var d=data[i];
						
						var pcj=(d.OT_FACT/d.TOTAL)*100;

						pcj=Math.round( pcj*100 )/100;						
						
						
						tb+='<tr  onclick="DetalleInd(4)"  data-toggle="modal"  href="#mi_modal">'+
								'<td>'+d.OT_FACT+'</td>'+
								'<td>'+d.OT_NO_FACT+'</td>'+
								'<td>'+d.TOTAL+'</td>'+
								'<td>'+pcj+'%</td>'+
							'</tr>';
					}//for 
					
					$("#Result2").html(tb);
					   
				break;
					
				case "EMPAQUE_ALL":
					
					var tb='<table class="table" style="width:65%" border="1">'+
								 '<thead>'+
									'<tr>'+
										'<th  width="35%">N° FACTURAS( '+fh1+' AL '+fh2+' )</th>'+
										'<th  width="15%">N° EMPACADAS</th>'+
										'<th  width="15%">N° FACT NO EMPACADAS</th>'+
										'<th  width="15%">CUMPLIMIENTO %</th>'+
									'</tr>'+
								'</thead>'+
						'<tbody>';

					empaques			=	data;	
					const empacadas		= 	data.filter(result => result.EMPACADO > 0);
					const no_empacadas	= 	data.filter(result => result.EMPACADO === '0');
					const total_reg		=	data.length;
					
					var pcj=(empacadas.length/total_reg)*100;

						pcj=Math.round( pcj*100 )/100;						
		
						
						tb+='<tr   onclick="DetalleInd(5)"  data-toggle="modal"  href="#mi_modal">'+
								'<td>'+total_reg+'</td>'+
								'<td>'+empacadas.length+'</td>'+
								'<td>'+no_empacadas.length+'</td>'+
								'<td>'+pcj+'%</td>'+
							'</tr>';
						tb+='</tbody>';
						tb+='</table>';
				
					$("#Result2").html(tb);
					   
				break;
				case "DESPACHOS_ALL":
					
					var tb='<table class="table" style="width:65%" border="1">'+
								 '<thead>'+
									'<tr>'+
										'<th  width="35%">N° FACTURAS EMPACADAS( '+fh1+' AL '+fh2+' )</th>'+
										'<th  width="15%">N° FACTURAS DESPACHADAS</th>'+
										'<th  width="15%">N° FACT NO DESPACHADAS</th>'+
										'<th  width="15%">CUMPLIMIENTO %</th>'+
									'</tr>'+
								'</thead>'+
						'<tbody>';
					
					 despachos				=	data;	
					 const despachadas		= 	data.filter(result => result.EMPACADO !='0');
					 const no_despachadas	= 	data.filter(result => result.EMPACADO === '0');
					 const total_des_reg	=	data.length;
					
					
					 var pcj=(despachadas.length/total_des_reg)*100;

					 pcj=Math.round( pcj*100 )/100;						
		
						
						tb+='<tr   onclick="DetalleInd(6)"  data-toggle="modal"  href="#mi_modal">'+
								'<td>'+total_des_reg+'</td>'+
								'<td>'+despachadas.length+'</td>'+
								'<td>'+no_despachadas.length+'</td>'+
								'<td>'+pcj+'%</td>'+
							'</tr>';
						tb+='</tbody>';
					tb+='</table>';
				
					$("#Result2").html(tb);
					
				break;
					
			}
			
		}
	 }).fail(function(data){
		 console.error(data);
	 });
	
	
}

/**/
function Separacion(){
 var alm = $("#Almacen").val();
 var fh1 = $("#fhIni").val();
 var fh2 = $("#fhFin").val();
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptIndicadorLogistica.php",
		dataType: "json",
		beforeSend: function(){
		},
		data: {
			op : "SEPARACION",
			alm : alm,
			fh1 : fh1,
			fh2 : fh2
		},
	    async:false,
		success: function(data){
		  if(data!='' && data !=null){
			    var pluginArrayArg = new Array();
				for(var i=0; i<=data.length-1; i++){
				 var dato = new Object();
					 dato.name = data[i].USUARIO;
					 dato.y    = Math.round(data[i].P_TOTAL*100)/100;
					 pluginArrayArg.push(dato);
				}
				var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
			    Grafica(jsonArray,'SEPARACION DE PEDIDOS DEL '+fh1+' AL '+fh2,'container');
				$("#container2").hide();
			    var detalle = '';
				var cont    = 0;
				var tot_ped  = 0;
				var tot_prod = 0;
				var tot_item = 0;
				var tot_boni = 0;
				for(var i=0; i<=data.length-1; i++){
					var ppedido = Math.round(data[i].P_PEDIDOS*100)/100;
					var pproducto =Math.round(data[i].P_PRODUCTOS*100)/100;
					var pitems = Math.round(data[i].P_ITEMS*100)/100;
					var ptotal = Math.round(data[i].P_TOTAL*100)/100;
					var boni   = Math.round(parseFloat((ptotal/100)*(unformatNum($("#vlrBolsa").val()))));
				     detalle+='<tr>'+
								'<td>'+data[i].USUARIO+'</td>'+
								'<td>'+data[i].NOMBRES+'</td>'+
								'<td>'+data[i].PEDIDOS+'</td>'+
								'<td>'+data[i].PRODUCTOS+'</td>'+
								'<td>'+data[i].ITEMS+'</td>'+
								'<td>'+ppedido+'</td>'+
								'<td>'+pproducto+'</td>'+
								'<td>'+pitems+'</td>'+
								'<td>'+ptotal+'</td>'+
								'<td>'+formatNum(boni)+'</td>'+
							   '</tr>';
					 cont++;
					 tot_ped  += parseInt(data[i].PEDIDOS);
					 tot_prod += parseInt(data[i].PRODUCTOS);
					 tot_item += parseInt(data[i].ITEMS);
					 tot_boni += parseFloat(boni);
				}
				var tabla ='<table class="form" align="center" width="100%">'+
			               '<thead>'+
						    '<tr>'+
							  '<th colspan="10">CANTIDAD DE REGISTROS ENCONTRADOS: '+cont+'</th>'+
							'</tr>'+
						    '<tr>'+
							  '<th>USUARIO</th>'+
							  '<th>NOMBRES</th>'+
							  '<th>PEDIDOS</th>'+
							  '<th>PRODUCTOS</th>'+
							  '<th>ITEMS</th>'+
							  '<th>(30%) PEDIDOS</th>'+
							  '<th>(20%) PRODUCTOS</th>'+
							  '<th>(50%) ITEMS</th>'+
							  '<th>% TOTAL</th>'+
							  '<th>BONIFICACION</th>'+
							'</tr>'+
						   '</thead>'+
						   '<tbody>'+detalle+'</tbody>'+
						   '<thead>'+
						    '<tr>'+
							  '<th colspan="2">TOTALES</th>'+
							  '<th>'+tot_ped+'</th>'+
							  '<th>'+tot_prod+'</th>'+
							  '<th>'+tot_item+'</th>'+
							  '<th>30%</th>'+
							  '<th>20%</th>'+
							  '<th>50%</th>'+
							  '<th>100%</th>'+
							  '<th>'+formatNum(tot_boni)+'</th>'+
							'</tr>'+
						   '</thead>'+
						   '</table>';
				$("#Result").html(tabla);
				}else{
				 $("#container").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                      '</div>');
				 $("#container2").html("");	
				 $("#container2").hide();
				}
		}
   });
	
	IndicadorTotal('SEPARACION_ALL');
	Ot_pendientes();
	
}
//indicadores de empaque 
//funion que muestra la tabla
function Empaque(){	
	var alm = '';
	switch($("#Almacen").val()){
	 case 'D01':{alm = '1100';}break;
	 case 'C01':{alm = '1200';}break;
	 case 'M01':{alm = '2100';}break;
	 case 'B01':{alm = '2200';}break;
	 case 'L01':{alm = '2300';}break;
	 case 'R01':{alm = '2400';}break;
	}
	var fh1 = $("#fhIni").val();
	var fh2 = $("#fhFin").val();	
   $.ajax({
		   type      : "POST",
		   encoding  : "UTF-8",
		   url       : "../models/RptIndicadorLogistica.php",
		   dataType  : "json",
		   global    : false,
		   beforeSend: function(){
		   },
		   error: function(OBJ, ERROR, JQERROR){
		   
			swal("Error", "Error en el envio de la petición! \n"+JQERROR, "error");
		   },
		   data: ({
			   op : "EMPAQUE",
			   alm : alm,
			   fh1 : fh1,
			   fh2 : fh2
		   }),
		   async:false,
		   success: function(data){
			   //alert(reg); return false;
				 if(data!='' && data !=null){
				   
				   var pluginArrayArg = new Array();
				   for(var i=0; i<=data.length-1; i++){
					var dato = new Object();
						dato.name = data[i].USUARIO;
						dato.y    = Math.round(data[i].P_TOTAL*100)/100;
						pluginArrayArg.push(dato);
				   }
				   var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
				  
				   Grafica(jsonArray,'EMPAQUE DE PEDIDOS DEL '+fh1+' AL '+fh2,'container');
				   $("#container2").hide();
				   var detalle = '';
				   var cont    = 0;
				   var tot_ped  = 0;
				   var tot_prod = 0;
				   var tot_item = 0;
				   var tot_boni = 0;
				   for(var i=0; i<=data.length-1; i++){
					   var ppedido = Math.round(data[i].P_FACTURAS*100)/100;
					   var pproducto =Math.round(data[i].P_PRODUCTOS*100)/100;
					   var pitems = Math.round(data[i].P_ITEMS*100)/100;
					   var ptotal = Math.round(data[i].P_TOTAL*100)/100;
					   var boni   = Math.round(parseFloat((ptotal/100)*(unformatNum($("#vlrBolsa").val()))));
						detalle+='<tr>'+
								   '<td>'+data[i].USUARIO+'</td>'+
								   '<td>'+data[i].NOMBRES+'</td>'+
								   '<td>'+data[i].FACTURAS+'</td>'+
								   '<td>'+data[i].PRODUCTOS+'</td>'+
								   '<td>'+data[i].ITEMS+'</td>'+
								   '<td>'+ppedido+'</td>'+
								   '<td>'+pproducto+'</td>'+
								   '<td>'+pitems+'</td>'+
								   '<td>'+ptotal+'</td>'+
								   '<td>'+formatNum(boni)+'</td>'+
								  '</tr>';
						cont++;
						tot_ped  += parseInt(data[i].FACTURAS);
						tot_prod += parseInt(data[i].PRODUCTOS);
						tot_item += parseInt(data[i].ITEMS);
						tot_boni += boni;
				   }
				   var tabla ='<table class="form" align="center" width="100%">'+
							  '<thead>'+
							   '<tr>'+
								 '<th colspan="10">CANTIDAD DE REGISTROS ENCONTRADOS: '+cont+'</th>'+
							   '</tr>'+
							   '<tr>'+
								 '<th>USUARIO</th>'+
								 '<th>NOMBRES</th>'+
								 '<th>FACTURAS</th>'+
								 '<th>PRODUCTOS</th>'+
								 '<th>ITEMS</th>'+
								 '<th>(30%) FACTURAS</th>'+
								 '<th>(20%) PRODUCTOS</th>'+
								 '<th>(50%) ITEMS</th>'+
								 '<th>% TOTAL</th>'+
								 '<th>BONIFICACION</th>'+
							   '</tr>'+
							  '</thead>'+
							  '<tbody>'+detalle+'</tbody>'+
							  '<thead>'+
							   '<tr>'+
								 '<th colspan="2">TOTALES</th>'+
								 '<th>'+tot_ped+'</th>'+
								 '<th>'+tot_prod+'</th>'+
								 '<th>'+tot_item+'</th>'+							  
								 '<th>100%</th>'+
								 '<th>100%</th>'+
								 '<th>100%</th>'+
								 '<th>100%</th>'+
								 '<th>'+formatNum(tot_boni)+'</th>'+
							   '</tr>'+
							  '</thead>'+
							  '</table>';
					$("#Result").html(tabla);
				   }else{
					$("#container").html('<div class="alert alert-danger" role="alert">'+
											 '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
											 '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                      '</div>');
					$("#container2").html("");	
					$("#container2").hide();
				   }
		   }
		});
	   
	   IndicadorTotal('EMPAQUE_ALL');
	   
   }
   function Ot_pendientes(){	
	var alm = $("#Almacen").val();
	 
	var fh1 = $("#fhIni").val();
	var fh2 = $("#fhFin").val();	
   $.ajax({
		   type      : "POST",
		   encoding  : "UTF-8",
		   url       : "../models/RptIndicadorLogistica.php",
		   dataType  : "json",
		   global    : false,
		   beforeSend: function(){
		   },
		   error: function(OBJ, ERROR, JQERROR){
		   
			swal("Error", "Error en el envio de la petición! \n"+JQERROR, "error");
		   },
		   data: ({
			   op : "OT_PENDIENTES",
			   alm : alm,
			   fh1 : fh1,
			   fh2 : fh2
		   }),
		   async:false,
		   success: function(data){
  				 if(data!='' && data !=null){ 
				 var detalle='';
				 var conteo=0;
				 var horas=0;
				   for(var i=0; i<=data.length-1; i++){ 
						detalle+='<tr>'+
						'<td>'+data[i].NUMERO_OT+'</td>'+
						'<td>'+data[i].FECHA_HORA+'</td>'+
						'<td>'+(data[i].minuto_atraso/60).toFixed(2)+' Horas desde creada</td>'+
						'</tr>';
						 horas+=(data[i].minuto_atraso/60).toFixed(2);
						 conteo++;
 				   }
				   var tabla ='<table class="form" align="center" width="100%">'+
							  '<thead>'+
							  '<tr>'+
								'<th colspan="10">CANTIDAD DE OTS PENDIENTES POR FACTURAR</th>'+
							  '</tr>'+ 
							  '<tr>'+
							  '<th>OT</th>'+
							  '<th>FECHA</th>'+
							  '<th>TIEMPO ATRASO</th>'+
							  '</tr>'+ 
							  '</thead>'+
							  '<tbody>'+detalle+'</tbody>'+ 
							  '<tfooter><tr><td>'+conteo+' OTS</td> </tr></tfooter>'+ 
							  '</table>';
					$("#Result").append(tabla);
 				   }else{
					var tabla ='<table class="form" align="center" width="100%">'+
					'<thead>'+ 
					'<th>SIN OTS PENDIENTES POR FACTURAR</th>'+
					'</tr></tfooter>'+ 
					'</table>';
		  $("#Result").append(tabla);
				   }
		   }
		});
	   
 	   
   }
function Despachos(tipo){
 var alm = '';
 switch($("#Almacen").val()){
  case 'D01':{alm = '1100';}break;
  case 'C01':{alm = '1200';}break;
  case 'M01':{alm = '2100';}break;
  case 'B01':{alm = '2200';}break;
  case 'L01':{alm = '2300';}break;
  case 'R01':{alm = '2400';}break;
 }
 var fh1 = $("#fhIni").val();
 var fh2 = $("#fhFin").val();	
$.ajax({
		type      : "POST",
		encoding  : "UTF-8",
		url       : "../models/RptIndicadorLogistica.php",
		dataType  : "json",
		global    : false,
		beforeSend: function(){
		},
		error: function(OBJ, ERROR, JQERROR){
		
		 swal("Error", "Error en el envio de la petición! \n"+JQERROR, "error");
		},
		data: ({
			op : "DESPACHO",
			alm : alm,
			fh1 : fh1,
			fh2 : fh2,
			tipo:tipo
		}),
	    async:false,
		success: function(data){
			//alert(data); return false;
		      if(data!='' && data !=null){
			    
			    var pluginArrayArg = new Array();
				for(var i=0; i<=data.length-1; i++){
				 var dato = new Object();
					 dato.name = data[i].USUARIO;
					 dato.y    = Math.round(data[i].P_TOTAL*100)/100;
					 pluginArrayArg.push(dato);
				}
				var jsonArray = JSON.parse(JSON.stringify(pluginArrayArg));
			   
			    Grafica(jsonArray,'DESPACHOS DE PEDIDOS DEL '+fh1+' AL '+fh2,'container');
				$("#container2").hide();
			    var detalle = '';
				var cont    = 0;
				var tot_ped  = 0;
				var tot_prod = 0;
				var tot_item = 0;
				var tot_boni = 0;
				for(var i=0; i<=data.length-1; i++){
					var ppedido = Math.round(data[i].P_FACTURAS*100)/100;
					var pproducto =Math.round(data[i].P_PRODUCTOS*100)/100;
					var pitems = Math.round(data[i].P_ITEMS*100)/100;
					var ptotal = Math.round(data[i].P_TOTAL*100)/100;
					var boni   = Math.round(parseFloat((ptotal/100)*(unformatNum($("#vlrBolsa").val()))));
				     detalle+='<tr>'+
								'<td>'+data[i].USUARIO+'</td>'+
								'<td>'+data[i].NOMBRES+'</td>'+
								'<td>'+data[i].FACTURAS+'</td>'+
								'<td>'+data[i].PRODUCTOS+'</td>'+
								'<td>'+data[i].ITEMS+'</td>'+
								'<td>'+ppedido+'</td>'+
								'<td>'+pproducto+'</td>'+
								'<td>'+pitems+'</td>'+
								'<td>'+ptotal+'</td>'+
								'<td>'+formatNum(boni)+'</td>'+
							   '</tr>';
					 cont++;
					 tot_ped  += parseInt(data[i].FACTURAS);
					 tot_prod += parseInt(data[i].PRODUCTOS);
					 tot_item += parseInt(data[i].ITEMS);
					 tot_boni += boni;
				}
				var tabla ='<table class="form" align="center" width="100%">'+
			               '<thead>'+
						    '<tr>'+
							  '<th colspan="10">CANTIDAD DE REGISTROS ENCONTRADOS: '+cont+'</th>'+
							'</tr>'+
						    '<tr>'+
							  '<th>USUARIO</th>'+
							  '<th>NOMBRES</th>'+
							  '<th>FACTURAS</th>'+
							  '<th>PRODUCTOS</th>'+
							  '<th>ITEMS</th>'+
							  '<th>(30%) FACTURAS</th>'+
							  '<th>(20%) PRODUCTOS</th>'+
							  '<th>(50%) ITEMS</th>'+
							  '<th>% TOTAL</th>'+
							  '<th>BONIFICACION</th>'+
							'</tr>'+
						   '</thead>'+
						   '<tbody>'+detalle+'</tbody>'+
						   '<thead>'+
						    '<tr>'+
							  '<th colspan="2">TOTALES</th>'+
							  '<th>'+tot_ped+'</th>'+
							  '<th>'+tot_item+'</th>'+
							  '<th>'+tot_prod+'</th>'+
							  '<th>100%</th>'+
							  '<th>100%</th>'+
							  '<th>100%</th>'+
							  '<th>100%</th>'+
							  '<th>'+formatNum(tot_boni)+'</th>'+
							'</tr>'+
						   '</thead>'+
						   '</table>';
				 $("#Result").html(tabla);
				}else{
				 $("#container").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                      '</div>');
				 $("#container2").html("");	
				 $("#container2").hide();
				}
		}
	 }).always(function(data){
       //console.log(data);
	 });
	
	IndicadorTotal('DESPACHOS_ALL');
}


function Grafica(jsonArray,titulo,container){
var tipo = $("#tipoGrafica").val();

//alert(JSON.stringify(jsonArray));
if(tipo == 'barra'){//GRAFICA DE BARRAS
		Highcharts.chart(container, {
			chart: {
				type: 'column'
			},
			title: {
				text: titulo
			},
			subtitle: {
				text: ''
			},
			xAxis: {
				type: 'category'
			},
			yAxis: {
				title: {
					text: 'Porcentajes'
				}
		
			},
			legend: {
				enabled: false
			},
			plotOptions: {
				series: {
					borderWidth: 0,
					dataLabels: {
						enabled: true,
						format: '{point.y:.2f}%'
					}
				}
			},
		
			tooltip: {
				headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
				pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> del total<br/>'
			},
		
			series: [{
				name: '',
				colorByPoint: true,
				data:  jsonArray
				}]
		 
		});
}else{//GRAFICA DE PIE
		Highcharts.chart(container, {
			chart: {
				plotBackgroundColor: null,
				plotBorderWidth: null,
				plotShadow: false,
				type: 'pie'
			},
			title: {
				text: titulo
			},
			tooltip: {
				pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
			},
			plotOptions: {
				pie: {
					allowPointSelect: true,
					cursor: 'pointer',
					dataLabels: {
						enabled: true,
						format: '<b>{point.name}</b>: {point.percentage:.1f} %',
						style: {
							color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
						}
					}
				}
			},
			series: [{
				name: 'Brands',
				colorByPoint: true,
				data: jsonArray
			}]
		});
}
}



/**/
function IndicadorTotal_comparativo(opc){

	const  bodegas_all = new Array('D01', 'C01', 'M01', 'B01', 'L01','R01');
	var  tb='';
	let  fh1 = $("#fhIni").val();
	let fh2 = $("#fhFin").val();

	switch(opc){
		case "SEPARACION_ALL":
			
			 tb='<table class="table" style="width:65%" border="1">'+
						 '<thead>'+
							'<tr>'+
								'<th  width="12%">SEDE</th>'+
								'<th  width="32%">N° OT CREADAS( '+fh1+' AL '+fh2+' )</th>'+
								'<th  width="32%">N° OT SEPARADAS( '+fh1+' AL '+fh2+' )</th>'+
								'<th  width="12%">N° ARRASTRES</th>'+
								'<th  width="12%">CUMPLIMIENTO %</th>'+
							'</tr>'+
						'</thead>'+
				'<tbody>'; 
		break;
		case "FACTURACION_ALL":
			
			 tb='<table class="table" style="width:65%" border="1">'+
						 '<thead>'+
							'<tr>'+
							    '<th  width="12%">SEDE</th>'+
								'<th  width="32%">N° OT SEPARADAS( '+fh1+' AL '+fh2+' )</th>'+
								'<th  width="12%">N° NO FACTURAS</th>'+
								'<th  width="12%">N° TOTAL</th>'+
								'<th  width="12%">CUMPLIMIENTO %</th>'+
							'</tr>'+
						'</thead>'+
				'<tbody>'; 
			   
		break;
			
		case "EMPAQUE_ALL":
			
			 tb='<table class="table" style="width:65%" border="1">'+
						 '<thead>'+
							'<tr>'+
								'<th  width="12%">SEDE</th>'+	
								'<th  width="32%">N° FACTURAS( '+fh1+' AL '+fh2+' )</th>'+
								'<th  width="12%">N° EMPACADAS</th>'+
								'<th  width="12%">N° FACT NO EMPACADAS</th>'+
								'<th  width="12%">CUMPLIMIENTO %</th>'+
							'</tr>'+
						'</thead>'+
				'<tbody>'; 
			   
		break;
		case "DESPACHOS_ALL":
			
			 tb='<table class="table" style="width:65%" border="1">'+
						 '<thead>'+
							'<tr>'+
								'<th  width="12%">SEDE</th>'+
								'<th  width="32%">N° FACTURAS EMPACADAS( '+fh1+' AL '+fh2+' )</th>'+
								'<th  width="12%">N° FACTURAS DESPACHADAS</th>'+
								'<th  width="12%">N° FACT NO DESPACHADAS</th>'+
								'<th  width="12%">CUMPLIMIENTO %</th>'+
							'</tr>'+
						'</thead>'+
				'<tbody>'; 
			
		break;

	}
	 var n_almacen='';
	 for( let i=0; i<bodegas_all.length; i++) {
		switch(bodegas_all[i]){
			case "D01":
				n_almacen='MONTERIA';
			break;
			case "C01":
				n_almacen='CARTAGENA';
			break;
			case "M01":
				n_almacen='MEDELLIN';
			break;
			case "B01":
				n_almacen='BOGOTA';
			break;
			case "L01":
				n_almacen='CALI';
			break;
			case "R01":
				n_almacen='BARRANQUILLA';
			break;
		}
		console.log(tb)
		var alm =bodegas_all[i];
		$.ajax({
			type		: "POST",
			url			: "../models/RptIndicadorLogistica.php",
			dataType	: "json",
			beforeSend	: function(){
				$("#Result2").html('<div class="alert alert-success"></div>');
			},
			data: {
				op  : opc,
				alm : alm,
				fh1 : fh1,
				fh2 : fh2
			},
			async	:false,
			success	: function(data){
				
				console.warn(data);
				ot_rango	=[];
				ot_sep_total=[];
				arrastres	=[];
				empaques	=[];
				despachos	=[];
				
				switch(opc){
					  
					case "SEPARACION_ALL":
												
							 var d			=data[0];
							 ot_rango		=d.ot_rango;
							 ot_sep_total	=d.ot_sep_total;
							 arrastres		=d.arrastres;
							 
	
							var ind			=(ot_sep_total.length/ot_rango.length)*100;
							var ind			=Math.round( ind *100)/100;
	
							tb+='<tr>'+
									'<td style="text-align:center">'+n_almacen+'</td>'+
									'<td style="text-align:center">'+ot_rango.length+'</td>'+
									'<td style="text-align:center">'+ot_sep_total.length+'</td>'+
									'<td style="text-align:center">'+arrastres.length+'</td>'+
									'<td style="text-align:center"><b>'+ind+'</b></td>'+
								'</tr>';
					break;
					case "FACTURACION_ALL":
							
						for(var i=0;i<data.length;i++){
							
							var d=data[i];
							
							var pcj=(d.OT_FACT/d.TOTAL)*100;
	
							pcj=Math.round( pcj*100 )/100;						
							
							
							tb+='<tr>'+
									'<td style="text-align:center">'+n_almacen+'</td>'+
									'<td>'+d.OT_FACT+'</td>'+
									'<td>'+d.OT_NO_FACT+'</td>'+
									'<td>'+d.TOTAL+'</td>'+
									'<td>'+pcj+'%</td>'+
								'</tr>';
						} 
						   
					break;
						
					case "EMPAQUE_ALL": 
						empaques			=	data;	
						const empacadas		= 	data.filter(result => result.EMPACADO > 0);
						const no_empacadas	= 	data.filter(result => result.EMPACADO === '0');
						const total_reg		=	data.length;
						
						var pcj=(empacadas.length/total_reg)*100;
	
							pcj=Math.round( pcj*100 )/100;						
			
							
							tb+='<tr>'+
									'<td style="text-align:center">'+n_almacen+'</td>'+
									'<td>'+total_reg+'</td>'+
									'<td>'+empacadas.length+'</td>'+
									'<td>'+no_empacadas.length+'</td>'+
									'<td>'+pcj+'%</td>'+
								'</tr>'; 
						   
					break;
					case "DESPACHOS_ALL": 
						
						 despachos				=	data;	
						 const despachadas		= 	data.filter(result => result.EMPACADO !='0');
						 const no_despachadas	= 	data.filter(result => result.EMPACADO === '0');
						 const total_des_reg	=	data.length;
						
						
						 var pcj=(despachadas.length/total_des_reg)*100;
	
						 pcj=Math.round( pcj*100 )/100;						
			
							
							tb+='<tr>'+
									'<td style="text-align:center">'+n_almacen+'</td>'+
									'<td>'+total_des_reg+'</td>'+
									'<td>'+despachadas.length+'</td>'+
									'<td>'+no_despachadas.length+'</td>'+
									'<td>'+pcj+'%</td>'+
								'</tr>'; 
					break;
						
				}
				
				 
		 
			}
		 }).fail(function(data){
			 console.error(data);
		 });

		 $("#container").html(tb);
		 $("#container2").html(' ');
		 $("#Result").html(' ');
		 $("#Result2").html(' ');


 	  } 
	 	 
	
	
	
	
}


  