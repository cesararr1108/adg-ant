$(function(){
switch ($.trim($("#org").val())){
  case "1000":
	  op='<option value="1100">Montería</option>'+
		 '<option value="1200">Cartagena</option>';
	  $("#Ofi").html(op);
  break;
  case "2000":
	  op='<option value="2100">Medellín</option>'+
		 '<option value="2200">Bogotá</option>';
	  $("#Ofi").html(op);	 
  break;
}

$("#FhFin,#FhIni").datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100});
 $("#FhFin,#FhIni").val(FechaActualAmd());
 
  ListarExt(0);
  consultar();
  setInterval('consultar()',180000);
  
  $("#Consultar").click(function(){
	 consultar(); 
  });
 
/*    $("#video_bg").on('ended', function(){
	    $("#datos_ask").show("slow");
        $("#video").hide("slow");	
		
	});*/
  $("#datos_ask").show("slow");
 // setInterval('mostrar_video()',880000);
  
});
//
function mostrar_video(){
	var v = document.getElementsByTagName("video")[0];
	v.play();
	$("#datos_ask").hide("slow");
    $("#video").show("slow");	
}

//


function ordenarAsc(p_array_json, p_key) {
   p_array_json.sort(function (a, b) {
      return a[p_key] > b[p_key];
   });
   
}
function consultar(){
	var ofi = $("#Ofi").val(); 
	
	 $.ajax({
		type: "POST",
		url: "../models/RptReporteDiarioLLamadas.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data: {
			op         : "consultar",
			ofi        : ofi,
			codigo_sap : $("#codigo_sap").val(),
			rol        : $("#rol").val()
		},
		async:false,
		success: function(data){
			//alert(data);
		
			//console.log(data);
			tb='<table class="form" align="center" style="float:right" width="48%">'+
				    '<thead>'+
					  '<tr>'+
					     '<td colspan="6">TRANSFERENCISTAS</td>'+
					  '</tr>'+
					  '<tr>'+
  						 '<th >EXT </th>'+
						 '<th >USUARIO </th>'+
						 '<th >MIN TOTAL</th>'+
						 '<th >DISPONIBLE</th>'+
						 '<th >% TIEMPO</th>'+
						 '<th >HORAS</th>'+
						 '<th >PEDIDOS</th>'+
					  '</tr>'+
					 '</thead>'+
					 '<tbody>';
					 
				tb2='<table class="form" align="center" style="float:left" width="48%">'+
				    '<thead>'+
					    '<tr>'+
					     '<td colspan="6">TELEVENDEDORES</td>'+
					  '</tr>'+
					  '<tr>'+
					     '<th >EXT </th>'+
						 '<th >USUARIO </th>'+
						 '<th >MIN TOTAL</th>'+
						 '<th >DISPONIBLE</th>'+
						 '<th >% TIEMPO</th>'+
						 '<th >HORAS</th>'+
						 '<th >PEDIDOS</th>'+
					  '</tr>'+
					 '</thead>'+
					 '<tbody>';
			//colores=new Array('color_ext_bg1','color_ext_bg2','color_ext_bg3','color_ext_bg4','color_ext_bg5','color_ext_bg6','color_ext_bg7','color_ext_bg8');
			if(data.length>0){
				
				 //TOTALES TELEVENDEDORES
				 t_min_tv   =0;
				 t_hr_tv    =0;
				 t_min_k_tv =0;
				 t_pj_g_tv    =0;
				 
			     //TOTALES TRANSFERENCISTAS
				 t_min_tr   =0;
				 t_hr_tr    =0;
				 t_min_k_tr =0;
				 t_pj_g_tr    =0;
				 
				 //totales generales
				 total_ventas=0;
				 total_min=0;
				 total_k=0;
				 total_pcj_min=0;
				for(var i=0; i<data.length; i++){
					d         =data[i];
					mala      =parseInt(d.min_no_contestadas)+parseInt(d.min_ocupadas)+parseInt(d.fallida);
					ini_num   =d.ext.substr(0,1);
					k         =480;
					t_aire    =Math.round( ((d.duracion_min*100)/k));
					horas     =Math.round( (d.duracion_min/60));
					total_ventas  =total_ventas+parseInt(d.valor_pedido);
					total_min     =total_min   +parseInt(d.duracion_min);
					total_k       =total_k+k;
					roles_id      =parseInt(d.rol);
					
					   //alert(ini_num);
					  if(roles_id==11){
						  
						  	//acomulados transferencistas 
							t_min_tr  =t_min_tr+parseInt(d.duracion_min);//minutos totales
							t_min_k_tr=t_min_k_tr+k;         //total min presupuestados 
							t_hr_tr   =t_hr_tr+horas;        //total horas
						   tb+='<tr>';
								tb+='<td><div class="ext_text ext'+d.ext+' ">'+d.ext+'</div></td>';
								tb+='<td style="font-size:11px;">'+d.usuario+'</td>';
								tb+='<td class="contestadas" align="center">'+d.duracion_min+'</td>';
								tb+='<td align="center" style="color:#0B7E67;  font-weight:700;">'+k+'</td>';
								tb+='<td align="center"  style="color:#E41925; font-weight:700;">'+t_aire+'%</td>';
								tb+='<td align="center"  style="color:#E41925; font-weight:700;">'+horas+'</td>';
								tb+='<td align="right">'+formatNum(d.valor_pedido,'$')+'</td>';
					       tb+='</tr>';
						  
					  }else{
								//acomulados televendedores 
							t_min_tv  =t_min_tv+parseInt(d.duracion_min);//minutos totales
							t_min_k_tv=t_min_k_tv+k;         //total min presupuestados 
							t_hr_tv   =t_hr_tv+horas;        //total horas		
						   tb2+='<tr>';
								tb2+='<td><div class="ext_text ext'+d.ext+' ">'+d.ext+'</div></td>';
								tb2+='<td style="font-size:11px;">'+d.usuario+'</td>';
								tb2+='<td class="contestadas" align="center">'+d.duracion_min+'</td>';
								tb2+='<td align="center" style="color:#0B7E67;  font-weight:700;">'+k+'</td>';
								tb2+='<td align="center"  style="color:#E41925; font-weight:700;">'+t_aire+'%</td>';
								tb2+='<td align="center"  style="color:#E41925; font-weight:700;">'+horas+'</td>';
								tb2+='<td align="right">'+formatNum(d.valor_pedido,'$')+'</td>';
					       tb2+='</tr>';						  
						  
					  }
					
				}//
				 t_pj_g_tv=Math.round( ((t_min_tv*100)/t_min_k_tv));
				 t_pj_g_tr=Math.round( ((t_min_tr*100)/t_min_k_tr));
				 total_pcj_min=Math.round( ((total_min*100)/total_k));
				 tb+='<tr>'+  
						          '<td></td>'+
								  '<td></td>'+
								  '<td>'+t_min_tr+'</td>'+
								  '<td>'+t_min_k_tr+'</td>'+
								  '<td>'+t_pj_g_tr+'%</td>'+
								  '<td>'+t_hr_tr+'</td>'+
								  '<td></td>'+
								  '<td></td>'+
						       '</tr>';
				 tb2+='<tr>'+  
						          '<td></td>'+
								  '<td></td>'+
								  '<td>'+t_min_tv+'</td>'+
								  '<td>'+t_min_k_tv+'</td>'+
								  '<td>'+t_pj_g_tv+'%</td>'+
								  '<td>'+t_hr_tv+'</td>'+
								  '<td></td>'+
								  '<td></td>'+
						       '</tr>';
				$("#div_total_ventas_rpt_astk").text(formatNum(total_ventas,'$')+" PEDIDOS");
				$("#div_total_min_rpt_astk").text(total_min+" MIN");
				$("#div_pcj_total_min_rpt_astk").text(total_pcj_min+" % AL AIRE");
				tb+='</tbody>';
				tb+='</table>';
				tb2+='</tbody>';
				tb2+='</table>';
				$("#Resultados").html(tb+tb2);
			}else{
			       $("#Resultados").html("<h3>No se encontraron resultados!</h3>");
			 }

		}
	 }).always(function(data){
		 console.log(data);
	 });
}


function ListarExt(opc){
 var ofi = $("#Ofi").val(); 
  $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RptReporteDiarioLLamadas.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op   : "list_groups",
			ofi:ofi
		},
		async:false,
		success: function(data){
			
		
		  if(opc=='0'){
				var option="";
				for(var i=0; i<data.length; i++){
					
				  option += '<option value="'+data[i].grpnum+'">'+data[i].grpnum+'-'+data[i].description+'</option>'
				}
				
				$("#groups").html(option);
			  }else{
				  
			  }
		}
    }).fail(function(data){
		console.log(data);
	});
}
