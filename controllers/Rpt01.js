// JavaScript Document
$(function(){
 Reportes();
	/*
$("#Exportar").click(function(e){
	Exportar('Resultados',e);
});*/
	
	

$("#Exportar").click(function(e) {

  exportar_final('Resultados','Ventas por zonas');
});

	
});
function Reportes(){
	 $.ajax({
		url: "../models/Reportes.php",
		global: false,
		type: "POST",
		data : ({ 
				  op: 1
		}),
		dataType: "json",
		async:false,
		success: function(data){
          //alert(data); return false;
		   if(data.length>0){
			    $("#titulo").text("Ventas por vendedores");
						   tb='<table class="form" width="100%"  align="center" border="0">'+
									'<thead>'+
									  '<tr>'+
									     '<th>OFICINA</th>'+
										 '<th>ZONA</th>'+
										 '<th>NOMBRE</th>'+
										 '<th>PPTO 1</th>'+
										 '<th>PPTO 2</th>'+
										 '<th>PPTO 3</th>'+
										 '<th>TOTAL PPTO</th>'+
										 '<th>VENTA 1</th>'+
										 '<th>VENTA 2</th>'+
										 '<th>VENTA 3</th>'+
										 '<th>TOTAL VENTA</th>'+
										 '<th>CUMPTO 1</th>'+
										 '<th>CUMPTO 2</th>'+
										 '<th>CUMPTO 3</th>'+
										 '<th>CUMPTO TOTAL</th>'+
									  '</tr>'+
									'</thead>';
						   tb+='<tbody>';
						   total=0;
						   var monteria = 0;
						   var cartagena = 0;
			   			    
						   if($("#org").val()==1000){
						   //DIA1
								  var cuota_monteria     =  500000000*1;
								  var cuota_cartagena    =  500000000*1;
								  var cuota_anterior_mon =  500000000*1;
								  var cuota_anterior_car =  500000000*1; 
                               

							 /*  //DIA 2   
							    var cuota_monteria      =  1261944942;
								  var cuota_cartagena    =  1021693180;
								  var cuota_anterior_mon =  956514694;
								  var cuota_anterior_car =  756872378;
							      //DIA 3   
							 */
                               /*var cuota_monteria        =  1892917413;
								  var cuota_cartagena    =  1532539770;
								  var cuota_anterior_mon =  1434772041;
								  var cuota_anterior_car =  1135308567;*/
								
								
							 }else{
								var cuota_monteria     = 0;
								var cuota_cartagena    = 0;
								var cuota_anterior_mon = 0;
								var cuota_anterior_car = 0; 

							 }

			   				
						   var suma1 = 0;
						   var suma2 = 0;
						   var suma3 = 0;
						   var suma4 = 0;
						   var suma5 = 0;
						   var suma6 = 0;
						   var suma7 = 0;
						   var suma8 = 0;
						   for(var i=0;i<data.length;i++){
							   datos=data[i];
							   if(datos.OFICINA_VENTAS == '1100' || datos.OFICINA_VENTAS == '2100'){
							     monteria += parseFloat(datos.VALOR1)+parseFloat(datos.VALOR2)+parseFloat(datos.VALOR3);
								 color = "bgcolor='#27E71F'";
							   }else{
								 cartagena += parseFloat(datos.VALOR1)+parseFloat(datos.VALOR2)+parseFloat(datos.VALOR3);
								 color = "bgcolor='#F7D836'";
							   }
							   var totalPres = parseFloat(datos.PRESUPUESTO1)+parseFloat(datos.PRESUPUESTO2)+parseFloat(datos.PRESUPUESTO3);
							   var totalVnta = parseFloat(datos.VALOR1)+parseFloat(datos.VALOR2)+parseFloat(datos.VALOR3);
							   //Presupuesto 1
							   var colorP1 = '';
							   var colorP2 = '';
							   var colorP3 = '';
							   var colorPt = "bgcolor='#F3F293'";
							   if(parseFloat(datos.PRESUPUESTO1)>0){
							     cumpli_d1 = Math.round((parseFloat(datos.VALOR1)*100)/parseFloat(datos.PRESUPUESTO1));
								 if(cumpli_d1>=100){colorP1 = "bgcolor='#99F395'";}else{ colorP1 = "bgcolor='#F09C76'";}
							   }else{
								 colorP1 = "bgcolor='#F3F293'";
							     cumpli_d1 = 0;
							   }
							   //Presupuesto 2
							   if(parseFloat(datos.PRESUPUESTO2)>0){
							     cumpli_d2 = Math.round((parseFloat(datos.VALOR2)*100)/parseFloat(datos.PRESUPUESTO2));
								 if(cumpli_d2>=100){colorP2 = "bgcolor='#99F395'";}else{ colorP2 = "bgcolor='#F09C76'";}
							   }else{
								 colorP2 = "bgcolor='#F3F293'";
							     cumpli_d2 = 0;
							   }
							   //Presupuesto 2
							   if(parseFloat(datos.PRESUPUESTO3)>0){
							     cumpli_d3 = Math.round((parseFloat(datos.VALOR3)*100)/parseFloat(datos.PRESUPUESTO3));
								 if(cumpli_d3>=100){colorP3 = "bgcolor='#99F395'";}else{ colorP3 = "bgcolor='#F09C76'";}
							   }else{
								 colorP3 = "bgcolor='#F3F293'";
							     cumpli_d3 = 0;
							   }
							   
							   var cumpli    = 0;
							   if(totalPres>0){
								  cumpli = Math.round(((parseFloat(datos.VALOR1)+parseFloat(datos.VALOR2)+parseFloat(datos.VALOR3))*100)/totalPres);
								  if(cumpli>=100){colorPt = "bgcolor='#99F395'";}else{ colorPt = "bgcolor='#F09C76'";}
							   }
							   
							   tb+= '<tr>'+
									   '<td '+color+'>'+datos.OFICINA_VENTAS+'</td>'+
									   '<td>'+datos.ZONA_VENTAS+'</td>'+
									   '<td>'+datos.ZONA_DESCRIPCION+'</td>'+
									   '<td>'+formatNum(datos.PRESUPUESTO1,'$')+'</td>'+
									   '<td>'+formatNum(datos.PRESUPUESTO2,'$')+'</td>'+
									   '<td>'+formatNum(datos.PRESUPUESTO3,'$')+'</td>'+
								       '<td>'+formatNum(totalPres,'$')+'</td>'+
									   '<td align="right">'+formatNum(datos.VALOR1,'$')+'</td>'+
									   '<td align="right">'+formatNum(datos.VALOR2,'$')+'</td>'+
									   '<td align="right">'+formatNum(datos.VALOR3,'$')+'</td>'+
									   '<td>'+formatNum(totalVnta,'$')+'</td>'+
									   '<td align="right" '+colorP1+'>'+cumpli_d1+'%</td>'+
									   '<td align="right" '+colorP2+'>'+cumpli_d2+'%</td>'+
									   '<td align="right" '+colorP3+'>'+cumpli_d3+'%</td>'+ 
									   '<td align="right" '+colorPt+'>'+cumpli+'%</td>'+
									'</tr>';
							   	
							  total+=parseFloat(datos.VALOR1)+parseFloat(datos.VALOR2)+parseFloat(datos.VALOR3);							  
							  suma1+=parseFloat(datos.PRESUPUESTO1);
							  suma2+=parseFloat(datos.PRESUPUESTO2);
							  suma3+=parseFloat(datos.PRESUPUESTO2);
							  suma4+=parseFloat(totalPres);
							  suma5+=parseFloat(datos.VALOR1);
							  suma6+=parseFloat(datos.VALOR2);
							  suma7+=parseFloat(datos.VALOR3);
							  suma8+=parseFloat(totalVnta);
							  
							  var cum_monteria      = Math.round((monteria*100)/cuota_monteria);
							  var cum_cartagena     = Math.round((cartagena*100)/cuota_cartagena);
							  var cum_general       = Math.round(((cartagena+monteria)*100)/(cuota_cartagena+cuota_monteria));
							  var cuota_anterior    = cuota_anterior_mon+cuota_anterior_car;
							  
							  if(cuota_anterior_mon>0){
							    var crecimiento_mon   = Math.round(((monteria-cuota_anterior_mon)/cuota_anterior_mon)*100);
							  }
							  if(cuota_anterior_car>0){
							    var crecimiento_car   = Math.round(((cartagena-cuota_anterior_car)/cuota_anterior_car)*100);
							  }
							  var crecimiento       = Math.round((((cartagena+monteria)-cuota_anterior)/cuota_anterior)*100);
							   
							  var color             = '';
							  if(crecimiento>0){color = 'style ="color:green;"';}else{color = 'style ="color:red;"';}
							  if(i==data.length-1){
								 tb+=  '<thead><tr>'+
							  				'<th colspan="3">TOTALES</th>'+
											'<th>'+formatNum(suma1,'$')+'</th>'+
											'<th>'+formatNum(suma2,'$')+'</th>'+
											'<th>'+formatNum(suma3,'$')+'</th>'+
											'<th>'+formatNum(suma4,'$')+'</th>'+
											'<th>'+formatNum(suma5,'$')+'</th>'+
											'<th>'+formatNum(suma6,'$')+'</th>'+
											'<th>'+formatNum(suma7,'$')+'</th>'+
											'<th>'+formatNum(suma8,'$')+'</th>'+
											'<th colspan="4"></th>'+
										'</tr></thead>';
								  tb+='<tr><td colspan="15">';
								  
							    tb+=   '<table class="form" width="100%"  align="center" border="0">'+  
								         '<thead>'+
											 '<tr>'+
												'<th colspan="6">CONSOLIDADO</td>'+
											  '</tr>'+
										   '</thead>'+
									    '<tbody>'+
								         '<tr>'+
											'<th>OFICINA</td>'+
											'<th>VENTAS</td>'+
											'<th>EVENTO ANTERIOR</td>'+
										 	'<th>CUOTA</td>'+
											'<th>CUMPLIMIENTO</td>'+
											'<th>CRECIMIENTO</td>'+
										  '</tr>'+
										   '<tr>';
								   switch(datos.OFICINA_VENTAS){
									     case '1100': nombre_oficina='MONTERIA'; break;
									     case '2100': nombre_oficina='MEDELLIN'; break; 
										 case '1200': nombre_oficina='CARTAGENA'; break; 
										 case '2200': nombre_oficina='BOGOTA'; break; 
									}
								   if(datos.OFICINA_VENTAS=='1100' || datos.OFICINA_VENTAS=='1200'){
									    
									  oficina_1='MONTERIA';
									  oficina_2='CARTAGENA';
								   }else{
									  oficina_1='MEDELLIN';
									  oficina_2='BOGOTA';  
								   }
									tb+='<td><b>'+oficina_1+'</b></td>';
								  
									tb+=	'<td align="right">'+formatNum(monteria,'$')+'</td>'+
												'<td align="right">'+formatNum(cuota_anterior_mon,'$')+'</td>'+
												'<td align="right">'+formatNum(cuota_monteria,'$')+'</td>'+
												'<td align="right">'+cum_monteria+'%</td>'+
												'<td align="right">'+crecimiento_mon+'%</td>'+
											'</tr>'+
											'<tr>'+
												'<td><b>'+oficina_2+'</b></td>'+
												'<td align="right">'+formatNum(cartagena,'$')+'</td>'+
												'<td align="right">'+formatNum(cuota_anterior_car,'$')+'</td>'+
												'<td align="right">'+formatNum(cuota_cartagena,'$')+'</td>'+
												'<td align="right">'+cum_cartagena+'%</td>'+
												'<td align="right">'+crecimiento_car+'%</td>'+
											'</tr>'+
											'<tr>'+
												'<td><b>GENERAL</b></td>'+
												'<td align="right">'+formatNum(total,'$')+'</td>'+
												'<td align="right">'+formatNum(cuota_anterior,'$')+'</td>'+
												'<td align="right">'+formatNum(cuota_monteria+cuota_cartagena,'$')+'</td>'+
												'<td align="right">'+cum_general+'%</td>'+
												'<td align="right">'+crecimiento+'%</td>'+
											'</tr>'+
											'<thead>'+
											 '<tr>'+
												'<th colspan="6">&nbsp;</td>'+
											  '</tr>'+
										   '</thead>'+
											'<tr>'+
												'<th colspan="6" '+color+' align="center"><h1><b>CRECIMIENTO '+crecimiento+'%</b></h1></th>'+
											'</tr>'+
										'</tbody>'+
									    '</table>';			
								    tb+='</tr></td>';
							  }
						   }//for
						  tb+='</tbody>';
						  tb+='</table>';
						  $("#Resultados").html(tb);
		   }else{
		      $("#Resultados").html('<div class="alert alert-danger" role="alert">'+
									  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
									  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+ 
								   '</div>');
		   }
		}
});
}