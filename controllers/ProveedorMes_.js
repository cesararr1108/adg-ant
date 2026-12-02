var ArrLab  =new Array();
var DatosGen=new Array();



/****************************************************************************************/
/****************************************************************************************/

function cargarUsuario(){
	 $.ajax({
		type: "POST",
		url: "../models/MontosGenfar.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data: {
			op      : "cargar_ven",
			cod_sap : $("#codigo_sap").val(),
			rol     : $("#rol").val()
		},
		async:false,
		success: function(data){
		    
			for(var i=0;i<data.length;i++){
				d=data[i];
				$("#vendedor").text(d.NOMBRES+'  '+d.APELLIDOS);
			}
		}
	 }).fail(function(data){
		 console.error(data);
	 });;
}
//
function cargarZona(){

 $.ajax({
		type    : "POST",
		url     : "../models/ProveedorMes.php",
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data        : {
			op      : "load_zona",
			codigo  : $("#codigo_sap").val()
		},
		async:false,
		success: function(data){
			console.log(data);
		   zonas="";
	
		   if(data.length>0){
			   coma=",";
			   for(var i=0;i<data.length;i++){
				   d=data[i];
				
				   if(i==data.length-1){
					   coma="";
				   }
				   
				   zonas+=d.zona_ventas+coma;
				   
			   }//for
			   
			  $("#zona").val(zonas);    
		   }else{
			 $("#zona").val(0);   
		   }
		}
	 }).fail(function(data){
		 console.error(data);
	 });
	
}

//
function cabecera(id){

var datos="";
$.ajax({
		type    : "POST",
		url     : "../models/ProveedorMes_.php",
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data    : {
			op  : "l_cabecera",
			id  : id
		},
		async:false,
		success: function(data){
		 datos=data;
		}
	 }).fail(function(data){
		 console.error(data);
	 });
 return datos;	
	
}
//
function Reaking(id,oficina){
	  
	 $("#oficina_ventas").val(oficina);
	  ///alert(opc);
	 $.ajax({
		type: "POST",
		url: "../models/ProveedorMes.php",
		dataType: "json",
		beforeSend: function(){
		  
		  $("#Reaking").html("<h3 style='text-align:center'>CARGANDO...</h3>");
		  $("#ListarEventosActReaking").hide();
		  $("#Reaking").show();
		},
		error: function(OBJ, ERROR, JQERROR){

		   $("#ListarEventosActReaking").show();
		   $("#Reaking").html("");
		   $("#Reaking").hide("");
		},
		data: {
			op      	   : "p_mes_top",
			codigo_sap 	   : $("#codigo_sap").val(),
			rol     	   : $("#rol").val(),
			oficina_ventas : oficina,
			id             : id
		},
		async  : true,
		success: function(data){

			if(data.length>0){
				
				 $("#ListarEventosActReaking").hide();
				 $("#Reaking").show();
				 tb+='<table class="form">'+
				       '<tr>'+
					     '<thead>'+
						   '<th>POS</th>'+
						   '<th>ZONA</th>'+
						   '<th>DESCRIPCION ZONA</th>'+
						   '<th>VENTA</th>'+
						 '</thead>'+
					   '</tr>';
				 pos=1;
				 for(var i=0;i<data.length;i++){
				   d=data[i];
				   tb+='<tr>'+
				         '<td>'+pos+'</td>'+
				         '<td>'+d.ZONA_VENTAS+'</td>'+
						 '<td>'+d.ZONA_DESCRIPCION+'</td>'+
						 '<td>'+formatNum(d.VENTA,'$')+'</td>'+
					   '</tr>';
					   pos++;
				 }
				 tb+="</table>";
				 $("#Reaking").html(tb);
			}
		 }//data
		}).fail(function(data){
			console.log(data);
		});
	
}

//
function sumarFilas(clase){
	
	$(".tabla_r tr:gt(0)").each(function(index, element) {
         $(this).find("td").eq(index+2);
    });
}
//
function consultarLaf(id,oficina){
	
$.ajax({
		type      : "POST",
		url       : "../models/ProveedorMes_.php",
		dataType  : "json",
		beforeSend: function(){
		  
		  $("#resultados_laf").html("<h3 style='text-align:center'>CARGANDO...</h3>");
		  $("#ConsultarLaf").attr("disabled",true);
		},
		error: function(OBJ, ERROR, JQERROR){
		  $("#resultados_laf").html("");
		  $("#ConsultarLaf").attr("disabled",false);
		},
		data: {
			op      	   : "p_mes_laf",
			id             : id
		},
		async  : true,
		success: function(data){
			if(data.length>0){

					    tb='<table class="form tabla_r" id="tabla_r"  border="1" cellpadding="4" cellspacing="0" width="100%">';
					    //CABECERA
					    campos=cabecera(id);
					    tb+='<tr>';
						tb+='<thead>'+
								'<th>ZONA</th>'+
								'<th>DESCRIPCION ZONA</th>';
						for(var c=0;c<campos.length;c++){
							d=campos[c];
							tb+='<th colspan="3">'+d.grupo+'</th>';
							
						}//for
						tb+=
							'<th rowspan="2">TOTAL MONTOS</th>'+
							'<th rowspan="2">TOTAL VENTAS</th>'+
							'<th rowspan="2">CUMPL</th>'+
							'<th rowspan="2">NCUMPL</th>';
							
						tb+='</thead>';
						tb+='</tr>';
						//
						tb+='<tr>';
							tb+='<thead>';
							tb+='<td></td>'+
								'<td></td>';
						   color_par  ='#F2F6FA';
						   color_impar='#96C8F5';
						   //COLUMNAS
							for(var c=0;c<campos.length;c++){
								  g=campos[c];

								 tb+='<td ><b>MONTO</b></td>'+
									 '<td ><b>VENTA '+g.grupo+'</b></td>'+
									 '<td ><b>CUMP.</b></td>';
							}//FOR for(var c=0;c<campos.length;c++){
							tb+=
							    '<td></td>'+
								'<td></td>'+
								'<td></td>';
							tb+='</thead>';
					   tb+='</tr>';
                       //CABECERA
					   tb+='<tbody>';
					   
					   t_total_montos=0;
					   t_total_ventas=0;
					   cump_general  =0;
					    
						
					   for(var i=0;i<data.length;i++){
						   
						   cont_cumpl=0;
						   d=data[i];
						   
						   tb+="<tr>";
						   tb+='<td>'+d.ZONA_VENTAS+'</td>'+
							   '<td>'+d.ZONA_DESCRIPCION+'</td>';
                        
						   var total_linea_monto=0; 
						   var total_linea_venta=0; 
						   var cump_total       =0; 
						   

						  for(var c=0;c<campos.length;c++){
							 camp=campos[c];
							 
							 // total_linea_
							 for (var key in camp) {
							   
							   tb+='<td  class="col_data_m_'+camp[key]+'" >'+formatNum(d['MONTO_'+camp[key]],'$')+'</td>';
							   tb+='<td  class="col_data_v'+camp[key]+'">'+formatNum(d[camp[key]],'$')+'</td>';
							    if(parseFloat(d[camp[key]])>0){
							       tmp=(parseFloat(d[camp[key]])*100)/parseFloat(d['MONTO_'+camp[key]]);
							       tmp=Math.round(tmp);
								   if(tmp>=100){
								     color_letter="#418B04";
									 cont_cumpl  =cont_cumpl+1;
								   }else{
									 color_letter="#EB1C1F";  
								   }
							       tb+='<td style="color:'+color_letter+'" ><b>'+tmp+' %</b></td>';
						         }else{
									tb+='<td style="color:#EB1C1F" ><b>0 %</b></td>'; 
								 }
								
							 total_linea_monto=total_linea_monto+parseFloat(d['MONTO_'+camp[key]]);
							 total_linea_venta=total_linea_venta+parseFloat(d[camp[key]]);
								 
							}// for (var key in camp) {
                            
							  
						  }//FOR CAMPOS   for(var c=0;c<campos.length;c++){
						  //
						  
						  
						   if(total_linea_venta>0){
							  cump_total=(parseFloat(total_linea_venta)*100)/parseFloat(total_linea_monto);
							  cump_total=Math.round(cump_total);
						  }
						         if(cump_total>=100){
								     color_letter="#418B04";
								   }else{
									 color_letter="#EB1C1F";  
								   }
							   tb+='<td>'+formatNum(total_linea_monto,'$')+'</td>';
							   tb+='<td>'+formatNum(total_linea_venta,'$')+'</td>';
							   tb+='<td style="color:'+color_letter+'"><b>'+cump_total+' %</b></td>';
							   tb+='<td style="font-size:18px"><b>'+cont_cumpl+'</b></td>';
						   tb+="</tr>";
						  //
						   t_total_montos=t_total_montos+parseFloat(total_linea_monto);
						   t_total_ventas=t_total_ventas+parseFloat(total_linea_venta);
						   
						  if(t_total_ventas>0){
							  cump_total=(parseFloat(t_total_ventas)*100)/parseFloat(t_total_montos);
							  cump_total=Math.round(cump_total);
						  }

					   }//for PRINCIPAL
					   
					   
					   total_colspan=(campos.length*3)+2;
					   tb+='<tr>';
						for(var col=1;col<=total_colspan;col++){
							tb+='<td></td>';
						}
					   tb+=
							 '<td>'+formatNum(t_total_montos,'$')+'</td>'+
							 '<td>'+formatNum(t_total_ventas,'$')+'</td>'+
							 '<td>'+cump_total+' %</td>'+
					   '</tr>';
					   tb+='</tbody>';
					   tb+='</table>';
					   
					   $("#tr_total_ventas").text(formatNum(t_total_ventas,'$'));
					   $("#tr_total_montos").text(formatNum(t_total_montos,'$'));
					   $("#tr_cump_general").text(cump_total+" %");
					   $("#resultados_laf").html(tb);

					   $("#Slcevento").attr("disabled",false);
			
					   $("#ConsultarLaf").attr("disabled",false);
					   //Reaking(id,oficina);
						
			
			}else{
				
			}
		}
	 }).fail(function(data){
		 console.log(data);
		$("#resultados_laf").html(""); 
	 });
	/// $("#Tabs").tabs({active: 2});
	
}

function mesactual(){
	
		 $.ajax({
		type      : "POST",
		url       : "../models/ProveedorMes.php",
		dataType  : "html",
		data: {
			    op      	   : "activo"
		},
		async  : false,
		success: function(data){
			   
		   }
		});
}
//
function consultar(id,oficina,ob){
	//alert(id);
	if(id==0){
		 $(".p_"+$("#oficina").val()).addClass("select_p");
	 }else{
	     	 $("p").removeClass("select_p");
	         $(ob).addClass("select_p");
	 }
	if(id==0){
		//valido cual es el evento activo del mes 
		 if(oficina==2100){
			 opc="p_mes"; 
			 id=159;
		 }else{
			 opc="p_mes"; 
			 id=161;
		 }		
	}
  // alert(id);
	 $("#oficina_ventas").val(oficina);
	 $("#Slcevento").val(id);
	 

	 $.ajax({
		type      : "POST",
		url       : "../models/ProveedorMes_.php",
		dataType  : "json",
		beforeSend: function(){
		  
		  $("#resultados").html("<h3 style='text-align:center'>CARGANDO...</h3>");
		  $("#ListarEventosActReaking").hide();
		  $("#Slcevento").attr("disabled",true);
		  $("#Consultar").attr("disabled",true);
		},
		error: function(OBJ, ERROR, JQERROR){
           $("#resultados").html("");
		   $("#Slcevento").attr("disabled",false);
		   $("#Consultar").attr("disabled",false);
		},
		data: {
			op      	   : "p_mes_tmp",
			codigo_sap 	   : $("#codigo_sap").val(),
			rol     	   : 1,
			oficina_ventas : oficina,
			id             : id,
			zona           : $("#zona").val()
		},
		async  : true,
		success: function(data){
	console.log(data);
			if(data.length>0){

					    tb='<table class="form tabla_r" id="tabla_r"  border="1" cellpadding="4" cellspacing="0" width="100%">';
					    //CABECERA
					    campos=cabecera(id);
					    tb+='<tr >';
						tb+='<thead class="encabezado">'+
								'<th>ZONA</th>'+
								'<th>DESCRIPCION ZONA</th>';
						for(var c=0;c<campos.length;c++){
							d=campos[c];
							tb+='<th colspan="3">'+d.grupo+'</th>';
							
						}//for
						tb+=
							'<th rowspan="2">TOTAL MONTOS</th>'+
							'<th rowspan="2">TOTAL VENTAS</th>'+
							'<th rowspan="2">CUMPL</th>'+
							'<th rowspan="2">NCUMPL</th>';
							
						tb+='</thead>';
						tb+='</tr>';
						//
						tb+='<tr>';
							tb+='<thead>';
							tb+='<td></td>'+
								'<td></td>';
						   color_par  ='#F2F6FA';
						   color_impar='#96C8F5';
						   //COLUMNAS
							for(var c=0;c<campos.length;c++){
								  g=campos[c];

								 tb+='<td ><b>MONTO</b></td>'+
									 '<td ><b>VENTA '+g.grupo+'</b></td>'+
									 '<td ><b>CUMP.</b></td>';
							}//FOR for(var c=0;c<campos.length;c++){
							tb+=
							    '<td></td>'+
								'<td></td>'+
								'<td></td>';
							tb+='</thead>';
					   tb+='</tr>';
                       //CABECERA
					   tb+='<tbody>';
					   
					   t_total_montos=0;
					   t_total_ventas=0;
					   cump_general  =0;
					    
						
					   for(var i=0;i<data.length;i++){
						   
						   cont_cumpl=0;
						   d=data[i];
						   
						   tb+="<tr>";
						   tb+='<td>'+d.ZONA_VENTAS+'</td>'+
							   '<td>'+d.ZONA_DESCRIPCION+'</td>';
                        
						   var total_linea_monto=0; 
						   var total_linea_venta=0; 
						   var cump_total       =0; 
						   

						  for(var c=0;c<campos.length;c++){
							 camp=campos[c];
							 
							 // total_linea_
							 for (var key in camp) {
							   
							   tb+='<td  class="col_data_m_'+camp[key]+'" >'+formatNum(d['MONTO_'+camp[key]],'$')+'</td>';
							   tb+='<td  class="col_data_v'+camp[key]+'">'+formatNum(d[camp[key]],'$')+'</td>';
							    if(parseFloat(d[camp[key]])>0){
							       tmp=(parseFloat(d[camp[key]])*100)/parseFloat(d['MONTO_'+camp[key]]);
							       tmp=Math.round(tmp);
								   if(tmp>=100){
								     color_letter="#418B04";
									 cont_cumpl  =cont_cumpl+1;
								   }else{
									 color_letter="#EB1C1F";  
								   }
							       tb+='<td style="color:'+color_letter+'" ><b>'+tmp+' %</b></td>';
						         }else{
									tb+='<td style="color:#EB1C1F" ><b>0 %</b></td>'; 
								 }
								
							 total_linea_monto=total_linea_monto+parseFloat(d['MONTO_'+camp[key]]);
							 total_linea_venta=total_linea_venta+parseFloat(d[camp[key]]);
								 
							}// for (var key in camp) {
                            
							  
						  }//FOR CAMPOS   for(var c=0;c<campos.length;c++){
						  //
						  
						  
						   if(total_linea_venta>0){
							  cump_total=(parseFloat(total_linea_venta)*100)/parseFloat(total_linea_monto);
							  cump_total=Math.round(cump_total);
						  }
						         if(cump_total>=100){
								     color_letter="#418B04";
								   }else{
									 color_letter="#EB1C1F";  
								   }
							   tb+='<td>'+formatNum(total_linea_monto,'$')+'</td>';
							   tb+='<td>'+formatNum(total_linea_venta,'$')+'</td>';
							   tb+='<td style="color:'+color_letter+'"><b>'+cump_total+' %</b></td>';
							   tb+='<td style="font-size:18px"><b>'+cont_cumpl+'</b></td>';
						   tb+="</tr>";
						  //
						   t_total_montos=t_total_montos+parseFloat(total_linea_monto);
						   t_total_ventas=t_total_ventas+parseFloat(total_linea_venta);
						   
						  if(t_total_ventas>0){
							  cump_total=(parseFloat(t_total_ventas)*100)/parseFloat(t_total_montos);
							  cump_total=Math.round(cump_total);
						  }

					   }//for PRINCIPAL
					   
					   
					   total_colspan=(campos.length*3)+2;
					   tb+='<tr>';
						for(var col=1;col<=total_colspan;col++){
							tb+='<td></td>';
						}
					   tb+=
							 '<td>'+formatNum(t_total_montos,'$')+'</td>'+
							 '<td>'+formatNum(t_total_ventas,'$')+'</td>'+
							 '<td>'+cump_total+' %</td>'+
					   '</tr>';
					   tb+='</tbody>';
					   tb+='</table>';
					   
					   $("#tr_total_ventas").text(formatNum(t_total_ventas,'$'));
					   $("#tr_total_montos").text(formatNum(t_total_montos,'$'));
					   $("#tr_cump_general").text(cump_total+" %");
					   $("#resultados").html(tb);

					   $("#Slcevento").attr("disabled",false);
			
					   $("#Consultar").attr("disabled",false);
					   //Reaking(id,oficina);
						
			
			}else{
				 $("#resultados").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS O NO ESTA AUTORIZADO'+				  
									   '</div>'); 
			}
		}
	 }).fail(function(data){
		 console.log(data);
		$("#resultados").html(""); 
	 });
	 $('.nav-tabs a[href="#Tab3"]').tab('show');
}




var ArrLab    =new Array();
var ArrGrupos =new Array();
var ArrDet    =new Array();
//
function AgregarGrupos(){
	
	des_grup=$("#TxtNombre").val().toUpperCase();
	detalle='';
	
	separador="#";
	$("#GruposSelect p").each(function(index, element) {
        p =$(this);
		id=p.attr("id");
		id=id.split("_");
		grupo=id[3];
	    if(index==$("#GruposSelect p").length-1){
			separador="";
		}
		detalle+=grupo+separador;
    });
	
	//ArrLab.push(Array(des_grup,detalle)); 
	 det={
			 "nombre" :des_grup,
			 "detalle":detalle
		 }
	ArrLab.push(det);
	tr='<tr >'+
            '<thead>'
                '<th>Nombre Grupos</th>'+
                '<th>Laboratorios</th>'+
				'<th>eliminar</th>'+
             '</thead>'+
         '</tr>';
	tr='<tr>'+
	     '<td align="left">'+des_grup+'</td>'+
		 '<td ><div style="word-wrap:break-word;width:250px;">'+detalle+'</div></td>'+
		 '<td ><img  src="../resources/icons/DeleteG.png" width="20" height="20" onclick="EliminarGrupo(this)" /></td>'+
	'</tr>';
	$("#TabListGrupos").append(tr);
	$("#GruposSelect").html("");
	$("#TxtNombre").val("");
	$("#TxtGrupoArt").val("");
	$("#ListGrupos div").each(function(index, element) {
        cl=$(this).attr("class");
		if(cl.indexOf("CalItemsIntSelect")!=-1){
			$(this).remove();
			//$(this).removeClass("CalItemsIntSelect");
		}
    });
	c=parseInt($("#lab_creados").text());
	c=c+1;
	$("#lab_creados").text(c);
	//$("#ListGrupos div").removeClass("CalItemsIntSelect");
	if(parseInt($("#lab_creados").text())==parseInt($("#total_tab").text())){
		$("#AddGroup").attr("disabled",true);
		BloquearCamposGroup(true);
	}
	$("#ListGrupos div").show();
	
}
//
function BloquearCamposGroup(sw){
	$("#TxtNombre").attr("disabled",sw);
	$("#ListGrupos div").attr("disabled",sw);
}
//
function EliminarGrupo(ob){
	$(ob).parent().parent().remove();
	lb_c=parseInt($("#lab_creados").text());
	lb_c=lb_c-1;
	$("#lab_creados").text(lb_c);
	BloquearCamposGroup(false);
}

//
function Confirmar(){
	

		  $.ajax({     
					url      : "../models/ProveedorMes.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op            :"l_vendedores_s",
								 org           :$("#org").val(),
								 oficina_ventas:$("#SlcOficina").val(),
								 IdRol         :$("#IdRol").val()
					}),
					dataType : "json",
					async    : false,
					success  : function(data){
						// alert(data);
						 //return false;
						if(data.length>0){
							$("#seguimiento").show();
							$("#DesGrupo").hide();
							tb='<table class="form tabla_zonas" border="1" cellpadding="3" cellspacing="0" align="center" style="border-collapse:collapse" >';
							   
								tb+='<tr class="encabezado">'+
									   '<thead>';
											tb+='<th>ZONA</th>';	
											tb+='<th>DESCRIPCION ZONA</th>';
												  
											for(var i =0;i<ArrLab.length;i++){
		
											   tb+='<th>'+ArrLab[i].nombre+'  <span id="span_'+i+'"  style="display:none">'+ArrLab[i].detalle+'</span></th>';
											}
										tb+='<thead>'+
								  '</tr>';	
								
						 for(var x=0;x<data.length;x++){
							 var d=data[x];
						
							 tb+='<tr >';
								tb+='<td >'+d.zona+'</td>';
								tb+='<td >'+d.descripcion_zona+'</td>';
								for(var l=0;l<ArrLab.length;l++){
				
									tb+='<td onkeydown="return tabulacion(this,event)" ><input type="text" size="8" value="$0" class="input_trans cl_span_'+l+'"  onblur="InsertarDeralle(this,\''+d.zona+'\',\''+ArrLab[l].nombre+'\','+l+')" onfocus="ValorTmp(this)" onkeypress="return vnumeros(event)"  tabindex="'+l+'" /><span style="display:none">0</span></td>';
									
								}//for(var l=0;l<ArrLab.length;l++){
								
							 tb+='</tr>';
							 
						 }//for(var x=0;x<data.length;x++){
						 tb+="</table>";
						 
						$("#datos_seguimiento").html(tb);
						// recorro la tabla 
						
						}else{
							 alert("No se encontrron resultados");
						}
					}
		  }).fail(function(data){
			  console.log(data);
		  });		
	
}
//
function tabulacion(ob,e){

  tecla = (document.all) ? e.keyCode : e.which; // 2
  cb    = parseInt($(ob).attr('tabindex'));
  fila  = $(ob).parent().parent();

   switch(tecla)
 { 
	case 37:
        
	break;
	case 39:

	break;
	case 38:

	break;
	case 40:
	   
	break;
 }
}
//
function ValorTmp(ob){
 
 
 $(ob).val(unformatNum($(ob).val()));
 $("#tmp").val(unformatNum($(ob).val()));
 $(ob).select();	
}
///
function InsertarDeralle(ob,zona,nombre_g,id){
	
  	
  fila  = $(ob).parent().parent();
  id_det= parseInt($(ob).parent().find("span").text());
  id_enc=$("#Id").val();
  valor =$(ob).val();
  tmp   =$("#tmp").val();
  cl    =$(ob).attr("");
  grupos_articulos=$("#span_"+id).text();
  
  if(id_det>0){
	 //actualizo  
	 if(!isNaN(valor)){
		 
		  $.ajax({     
					url      : "../models/ProveedorMes.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op              :"u_det",
								 monto           :valor,
								 id              :id_det
					}),
					dataType : "html",
					async    : false,
					success  : function(data){
						  
						  if(data>0){
							  $(ob).parent().find("span").text(data);
							  $(ob).parent().find("input").addClass("IncTrue");
						  }else{
							  alert("No se pudo actualizar  el monto del laboratorio "+nombre_g+"    \n"+data);
							  $(ob).val(tmp); 
							  return false; 
						  }
					}
	        });		 
	 }else{
		$(ob).val(tmp); 
	 }
  }else{
	  //inserto
	  if(!isNaN(valor) && valor>0){
		  $.ajax({     
					url      : "../models/ProveedorMes.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op              :"i_det",
								 zona            :zona,
								 nombre_grupo    :nombre_g,
								 monto           :valor,
								 grupos_articulos:grupos_articulos,
								 id_enc           :id_enc
					}),
					dataType : "html",
					async    : false,
					success  : function(data){
						  
						  if(data>0){
							  $(ob).parent().find("span").text(data);
							  $(ob).parent().find("input").addClass("IncTrue");
						  }else{
							  alert("No se pudo agregar el monto del laboratorio "+nombre_g+"    \n"+data);
							  $(ob).val(tmp); 
							  return false;  
						  }
					}
	        });
	  }else{
	    $(ob).val(tmp);

	  }
  }
  
 
  $(ob).val(formatNum($(ob).val(),'$')); 
  return false;
}
//

//
function BloaquearCampos(sw){
	$("#SlcOficina").attr("disabled",sw);
	$("#numero_l").attr("disabled",sw);
	$("#TxtNombreEvento").attr("disabled",sw);
	$("#FechaIni").attr("disabled",sw);
	$("#FechaFin").attr("disabled",sw);
}
//

//
function CrearEvento(){
	$("#table_csv").show();
	$("#Encabezado").hide();
	$("#DivPadre").val(1);
	
}

//cargar los laboratorios
function cargarGrupoArticulos(){

 $.ajax({     
			url      : "../models/ProveedorMes.php",
			global   : false,
			type     : "POST",
			data     : ({
						 op        :"l_grupo_art"
			}),
			dataType : "json",
			async    : false,
			success  : function(data){
				//alert(data); return false;
				if(data.length>0){
					p="";
					for(var i=0;i<data.length;i++){
						d=data[i];
						
						$("#ListGrupos").append('<div id="s_'+d.grupo_articulo+'" class="CalItemsInt Int_'+d.grupo_articulo+'" onclick="SeleccionarItems(\''+d.grupo_articulo+'\',this)" >'+(i+1)+'-'+d.lab+'</div>'); 
						$("#AddGruposArticulos_list").append('<div  class="CalItemsInt "  >'+(i+1)+'-'+d.lab+'</div>'); 
					}//FOR
					
				}//
			}
 }).fail(function(data){
      console.log(data);
 });
}
//


function SeleccionarItems(cd,ob){
	//
	if($("#TxtNombre").val()!=""){
		var obj=$(ob);
		var cl =obj.attr("class");
		
		if(cl.indexOf("CalItemsIntSelect")!=-1){//existe la clase
						//EliminarMiembro(ob,id);
						 obj.removeClass("CalItemsIntSelect");
						 $("#GruposSelect p").each(function(index, element) {
						   p=$(this); 
						   id=p.attr("id");
						   if(id=="p_i_s_"+cd){
							   $(this).remove();
						   }
					   });
		 }else{//if(cl.indexOf("CalItemsIntSelect")!=-1){//existe la clase
				 obj.addClass("CalItemsIntSelect");	
				 $("#GruposSelect").append("<p id='p_i_s_"+cd+"'>"+obj.text()+"</p>");		
			 }	
	}else{
	 	  alert("Debe digitar el nombre del grupo");
	}

}
//

function limpiar(){
	$("#numero_l").val("");
	$("#TxtNombreEvento").val("");
	$("#FechaIni,#FechaFin").datepicker('setDate', new Date());
	
}
//
function Guardar(){
	
   id=$("#Id").val();
   if(id>0){
	   
	   
	   $.ajax({     
				url      : "../models/ProveedorMes.php",
				global   : false,
				type     : "POST",
				data     : ({
							 op   :"g_evento",
							 id   :id
				}),
				dataType : "html",
				async    : false,
				success  : function(data){
					
					if(data>0){
					   $("#estado_ventas").hide();
					   $("#estado_ventas").html("");
		               $("#Encabezado").show();	
					   BloaquearCampos(false);
					   $("#Id").val("");
					   $("#datos_seguimiento").html("");
					   $("#seguimiento").hide();
					   limpiar();
					   ConsultarEventos();
					}else{
					   swal('Oops!','No se puedo guardar el evento '+data,'error'); //  
					}
				}
	   });	   
   }else{
	      swal('Oops!','No se a creado un evento','error'); //   
   }

}
//

function EliminarEvento(id,ob){
 
 fila=$(ob).parent().parent();
 nombre_evento=fila.find("td").eq(1).html();
 swal({
				title : "Desea eliminar el evento "+nombre_evento,   
				text  : "",   
				type  : "warning",   
				showCancelButton: true,   
				confirmButtonColor: "#82ED81",   
				cancelButtonColor: "#FFA3A4",
				confirmButtonText: "Aceptar",   
				cancelButtonText : "Cancelar", 
				/*html: '<h4>Recuerde que también se eliminara el documento relacionado!</h4><textarea id="txtNotas" class="notas" placeholder="Motivo..."></textarea>', */ 
				closeOnConfirm: true,   
				closeOnCancel: false
				}).then((result) => {
					
					if (result.value) {
						  $.ajax({     
								url      : "../models/ProveedorMes.php",
								global   : false,
								type     : "POST",
								data     : ({
											 op   :"d_evento",
											 id   :id
								}),
								dataType : "html",
								async    : false,
								success  : function(data){
									
									if(data>0){
										swal('Transacción exitosa!','El registro ha sido eliminado correctamente!','success');
										ConsultarEventos();
									}else{
										swal('Oops!','Error al eliminar la solicitud de documento. \n '+data,'error'); //
									}
								}
					  }).fail(function(data){
						  console.log(data);
					  });
					
				}
         });	
}
//
function quitarformato(ob){
  
  valor_tmp= 0;
  obj      = $(ob);
  
  obj.val(unformatNum(obj.val()));	
  valor_tmp= obj.val();
}
//

var valor_tmp=0;
function actualizar_monto(ob){
	
	obj  =$(ob);
	monto=(obj.val());
	fila =obj.parent().parent();
	
	if(!isNaN(monto)){
		id_det=fila.find("td").eq(3).html();
		//alert(id_det+'    '+monto);
		if(monto>0){
		   		
				 $.ajax({     
						 url      : "../models/ProveedorMes.php",
						 global   : false,
						 type     : "POST",
						 data     : ({
											 op       :"edit_monto",
											 id_det   :id_det,
											 monto    :monto
								}),
						 dataType : "html",
						 async    : false,
						 success  : function(data){
							
							if(data>0){
							    fila.find("td").eq(1).find("input").addClass("NitTrue");	
							}else{
								fila.find("td").eq(1).find("input").val(formatNum(valor_tmp,'$'));
								swal('Oops!','No fue posible modificar la cuota! \n error:'+(data),'error');
							}
						}
					}).fail(function(){
						
					});
		}else{
			
		}
		  
	}else{
		
	}
}

function zona_tmp(ob){
	zona_tmp="";
	obj     =$(ob);
	fila    =obj.parent().parent();
	valor   =obj.val();
	zona_tmp=valor;
	//
	
}

var zona_tmp="";
function ActualizarZona(ob){
  	
   obj   =$(ob);
   fila  =obj.parent().parent();
   zona  =$.trim(fila.find("td").eq(0).find("input").val());
   id_enc=$("#Id").val();
   
   if(zona!=zona_tmp){
	   	 swal({
				title : "Desea cambiar la zona ?.",   
				text  : " Se cambiara la zona "+zona_tmp+" por la zona "+zona+"!",   
				type  : "warning",   
				showCancelButton: true,   
				confirmButtonColor: "#82ED81",   
				cancelButtonColor: "#FFA3A4",
				confirmButtonText: "Aceptar",   
				cancelButtonText : "Cancelar", 
				/*html: '<h4>Recuerde que también se eliminara el documento relacionado!</h4><textarea id="txtNotas" class="notas" placeholder="Motivo..."></textarea>', */ 
				closeOnConfirm: true,   
				closeOnCancel: false
				}).then((result) => {
					if (result.value) {
					  
						 $.ajax({     
								  url      : "../models/ProveedorMes.php",
								  global   : false,
								  type     : "POST",
								  data     : ({
												  op            :"cambio_zona",
												  id_enc        :id_enc,
												  zona          :zona
												 }),
								   dataType : "html",
								   error: function(){

									 $("input").attr("disabled",false);  
								   },
								   async    : false,
								   success  : function(data){
									
									   if(data>0){
											swal("ok", "El registro fue modificado correctamente!", "success"); 
										    fila.find("td").eq(0).find("input").val(zona_tmp);
									   }else{
										   swal("Error", "No se pudo modifica el registro!\n"+data, "error");
										   fila.find("td").eq(0).find("input").val(zona_tmp); 
									   }
								   }
						}).fail(function(data){
							 swal("Error", "No se pudo modifica el registro! . \n error:"+data, "error"); 
							 fila.find("td").eq(0).find("input").val(zona_tmp);
							 console.log(data);
						});
						
				 }else{
							swal("Cancelado", "La operacion ha sido cancelada!", "error");  
						}
			});		

   }
}

//
function EliminarZona(id_det,ob){
	
		   	 swal({
				title : "Desea eliminar el registo?.",   
				text  : " ",   
				type  : "warning",   
				showCancelButton: true,   
				confirmButtonColor: "#82ED81",   
				cancelButtonColor: "#FFA3A4",
				confirmButtonText: "Aceptar",   
				cancelButtonText : "Cancelar", 
				/*html: '<h4>Recuerde que también se eliminara el documento relacionado!</h4><textarea id="txtNotas" class="notas" placeholder="Motivo..."></textarea>', */ 
				closeOnConfirm: true,   
				closeOnCancel: false
				}).then((result) => {
					if (result.value) {
						
						      fila=$(ob).parent().parent();
							  $.ajax({     
										url      : "../models/ProveedorMes.php",
										global   : false,
										type     : "POST",
										data     : ({
														 op   :"delete_zona",
														 id_det   :id_det
													}),
										dataType : "html",
										async    : false,
										success  : function(data){
											
											if(data>0){
												swal("ok", "El registro fue eliminado correctamente!", "success"); 
												fila.remove();
												ConsultarZonasCuotas();
											}else{
												swal("Error", "No se pudo eliminar el registro! . \n error:"+data, "error"); 
											}
										}
								}).fail(function(data){
									swal("Error", "No se pudo eliminar el registro! . \n error:"+data, "error"); 
									console.log(data);
								});
												
					 }else{
							swal("Cancelado", "La operacion ha sido cancelada!", "error");  
						  }
			});	
	  

}

//
function ConsultarZonasCuotas(){
	
	  id=$("#Id").val();
	  
	  $.ajax({     
				url      : "../models/ProveedorMes.php",
				global   : false,
				type     : "POST",
				data     : ({
								 op   :"cuotas_zona_ls",
								 id   :id
							}),
				dataType : "json",
				async    : false,
				success  : function(data){
					//alert(data);
					//return false;
					 if(data.length>0){
						 
						 tb='<table width="100%" border="1" class="form tabla_zona_montos"  id="">'+
						       '<thead>'+
							     '<tr>'+
								    '<th>ZONA</th>'+
									'<th>MONTO</th>'+
									'<th>LABORATORIO</th>'+
									'<th>ELIMINAR</th>'+
								 '</tr>'+
							   '<thead>';
						 
						 for(var i=0;i<data.length;i++){
							 d=data[i];
							  tb+='<tr>'+
							  
							         '<td><input type="text" id="" size="6"  readonly class="InputG"  value="'+$.trim(d.zona)+'" onkeypress="return vnumeros(event)" onfocus="zona_tmp(this)"   /><span>'+d.descripcion_zona+'</span></td>'+ /*0*/
									 
									 '<td><input type="text" id=""  class="InputG"  value="'+formatNum(parseFloat(d.monto),'$')+'" onkeypress="return vnumeros(event)" onfocus="quitarformato(this)" onblur="actualizar_monto(this)" /></td>'+/*1*/
									 '<td>'+d.laboratorio+'</td>'+/*2*/
									 '<td style="display:none">'+d.id_det+'</td>'+/*3*/
									 '<td align="center"><img  onclick="EliminarZona('+d.id_det+',this)" src="../resources/icons/DeleteG.png" width="20" height="20" title="Eliminar"  /></td>'+/*4*/
							     
								   '<td style="display:none">'+d.grupos+'</td>'+/*5*/
								   '</tr>';/**/
							  
						 }//
						 //alert(tb);
						 $("#DivresultEdicion").html(tb);
						 
					 }else{
						 $("#DivresultEdicion").html("<h3>sin resultados</h3>");
					 }
					 
				}
	  }).fail(function(data){
		  console.log(data);
	  });
}

function AgregarZona(){
  
    zona            =$("#ZonaAdd").val();
	monto           =$("#AddZonaMonto").val();	
	grupos_articulos=$("#SlcLab").val();
	id_enc          =$("#Id").val();
	nombre_grupo    =$("#SlcLab option:selected").text();
	sw=true;
    //verifico si la zona ya esta en ese laboratorio
	$(".tabla_zona_montos tr:gt(0)").each(function(index, element) {
        zx   =$.trim($(this).find("td").eq(0).find("input").val());
		lb   =$.trim($(this).find("td").eq(2).html());
		montox   =$.trim($(this).find("td").eq(1).find("input").val());
		if(zona==zx && nombre_grupo==lb){
			alert("La zona "+zona +" ya se encuentra agregada el laboratorio "+nombre_grupo+" con el monto de "+formatNum(montox,'$'));
			sw=false;
		}
    });  
    
	if(sw){
        $.ajax({     
				url      : "../models/ProveedorMes.php",
				global   : false,
				type     : "POST",
				data     : ({
								 op    :"i_det",
								 id_enc          :id_enc,
								 zona            :zona,
								 monto           :monto,
								 grupos_articulos:grupos_articulos,
								 nombre_grupo    :nombre_grupo
							}),
				dataType : "html",
				async    : false,
				success  : function(data){
					//alert(data);
					if(data>0){
						 $('#DivAddZonas').dialog("close");
						 $("#ZonaAdd").val("");
						 $("#AddZonaMonto").val("");
						 swal('Transacción exitosa!','Se insertaron correctamente los datos!','success');
						 ConsultarZonasCuotas();
					}else{
						swal('Oops!','Error al insertar los datos \n'+data,'error'); //
					}
				}
		  });		
	}else{
	   	
	}
    //
	
}



//
function BuscarReg(opc){
	
	switch (parseInt(opc)){
		case 1:
		
		       $("#div_opc_modificacion").hide();
			   $("#table_csv").show();
			   $("#DivPadre").val(2);
		break;
		case 2:
		       $("#div_opc_modificacion").hide(); 
			   $("#DivPadre").val(3);
			   $("#DivEdicionZona").show();
			   ConsultarZonasCuotas();
		break;
		case 3:
		       $("#div_opc_modificacion").hide(); 
			   $("#DivPadre").val(4);
			   $("#DivAddGrupos").show();
			   nombre_grupos=cabecera(id);
			   p="";
			   for(var i=0;i<nombre_grupos.length;i++){
				   d=data[i];
				  // p+='<option value="'++'"></option>';
			   }
			   
		break;
	}
}

//
function Editar(id,ob,ofi){
  $("#Id").val(id);
  $("#div_opc_modificacion").show(); 	
  $('.nav-tabs a[href="#Tab2"]').tab('show');
  $("#table_csv").hide();
  $("#Encabezado").hide();
  $("#div_opc_modificacion").show();
  zona_tmp="";
  valor_tmp=0;
  $("#ZonaAdd").val("");
  $("#AddZonaMonto").val("");	
  $("#SlcLab option").remove();
 // alert(oficina);
  $("#EditOficina").val(ofi);
}



//
function ConsultarEventos(){

		   $.ajax({     
				url      : "../models/ProveedorMes_.php",
				global   : false,
				type     : "POST",
				data     : ({
							 op   :"ls_evento"
				}),
				dataType : "json",
				async    : false,
				success  : function(data){ console.log(data)
					//alert(data);
					//return false;
					if(data.length>0){
					    
					 tb='<table class="form" align="center" width="100%">'+
						       '<tr>'+
						         '<thead>'+
								    '<th>OFICINA</th>'+
									'<th>NOMBRE DE EVENTO</th>'+
									'<th>FECHA DE INICIO</th>'+
									'<th>FECHA FIN</th>'+
									'<th>NUMERO LABORATORIOS</th>'+
									'<th>USUARIO</th>'+
									'<th>ELIMINAR</th>'+
									'<th>EDITAR</th>'+
								 '</thead>'+
							   '</tr>';
					     tb2='<table class="table" align="center" width="100%">'+
						       '<tr>'+
						         '<thead>'+
								    '<th>OFICINA</th>'+
									'<th>NOMBRE DE EVENTO</th>'+
									'<th>FECHA DE INICIO</th>'+
									'<th>FECHA FIN</th>'+
									'<th>NUMERO LABORATORIOS</th>'+
									'<th>USUARIO</th>'+
									'<th>ESTADO</th>'+
									'<th>ELIMINAR</th>'+
									'<th>EDITAR</th>'+
									'<th>SEGUIMIENTO</th>'+
								 '</thead>'+
							   '</tr>';
					    
                        p="";
						for(var i=0;i<data.length;i++){
							d=data[i];
							//alert(d.oficina_ventas);
							if(d.estado=='T'){
								tb+='<tr>'+
							       '<td>'+d.des_oficina+'</td>'+          /*0*/
								   '<td>'+d.nombre_evento+'</td>'+        /*1*/
								   '<td>'+d.fecha_inicio+'</td>'+          /*2*/
								   '<td>'+d.fecha_fin+'</td>'+             /*3*/
								   '<td align="center">'+d.n_lab+'</td>'+  /*4*/
								   '<td>'+d.usuario+'</td>'+               /*5*/
								   '<td align="center"><img  onclick="EliminarEvento('+d.id+',this)" src="../resources/icons/DeleteG.png" width="20" height="20" title="Eliminar"  /></td>'+
								   '<td align="center"><img  onclick="Editar('+d.id+',this,'+d.oficina_ventas+')" src="../resources/icons/Edit.png" width="20" height="20" title="Eliminar"  /></td>'+
								   
						        '</tr>';
							}else{
								tb2+='<tr >'+
							       '<td>'+d.des_oficina+'</td>'+          /*0*/
								   '<td>'+d.nombre_evento+'</td>'+        /*1*/
								   '<td>'+d.fecha_inicio+'</td>'+          /*2*/
								   '<td>'+d.fecha_fin+'</td>'+             /*3*/
								   '<td align="center">'+d.n_lab+'</td>'+  /*4*/
								   '<td>'+d.usuario+'</td>'+               /*5*/
								   '<td align="center"><div title="Anular" class="circulo_estado E_solucionado">'+d.estado+'</div></td>';
								   
						  if(parseInt($("#rol").val())==1 || parseInt($("#rol").val())==6 || parseInt($("#rol").val()) == 118){
								 tb2+='<td align="center"><img  onclick="EliminarEvento('+d.id+',this)" src="../resources/icons/DeleteG.png" width="20" height="20" title="Eliminar"  /></td>';
						  }else{
							   tb2+='<td></td>';  
						  }
						  
						  if(parseInt($("#rol").val())==1 || parseInt($("#rol").val())==6 || parseInt($("#rol").val()) == 118){	 
								 tb2+='<td align="center"><img  onclick="Editar('+d.id+',this,'+d.oficina_ventas+')" src="../resources/icons/Edit.png" width="20" height="20" title="Eliminar"  /></td>';
								
						  }else{
							     tb2+='<td></td>';   
						  }
						 //alert(d.id);
						  tb2+='<td align="center"><img  onclick="consultar('+d.id+','+d.oficina_ventas+')"  src="../resources/icons/eye.png" width="20" height="20" title="Seguimiento"  /></td>';
						
						  tb2+='</tr>';
								
								
								p+='<p class="p_'+d.oficina_ventas+'" style="height:20px; width:80%; font-size:11px; border:1px solid #1D68C3;margin:3px ; padding:4px;"  onclick="consultar('+d.id+','+d.oficina_ventas+',this)">'+d.nombre_evento+'</p>';
							
						     
							}
							
						} //FOR
						tb+='</table>';
						tb2+='</table>';
					
						$("#op_envetos").html(p);
						$("#ListarEventos").html(tb);
						$("#ListarEventosAct").html(tb2);
						//$("#ListarEventosActReaking").html(tb3);
					    if($("#ShZona").val()!=""){
							$("#ShZona").trigger("keyup");
						}
					}else{
					
					}
				}
				
		   }).fail(function(data){
			     console.log(data);
		   });
	
}


 function ranking(oficina ='',id=0){
	 	
	   
	   $.ajax({
			 url      : "../models/ProveedorMes.php",
			 type     : "POST",
		     data :({
				 op:'ranking',oficina:oficina,id:id
			 }),
		     beforeSend:function(){
				 $("#ranking").html(`	  
									<div class="cargando" >
									  <br>
									  <h3>
 										<center><img width="400" height="400" class="img-responsive" src="../resources/images/proccess.gif" class="img-fluid" /></center>
									  </h3>
								     </div>`); 
			 },
			 dataType : "html",
			 async    : true,
			 success  : function(data){	console.log(data);
									   
					if(data==''){
					    $("#ranking").html(`<button class="btn btn-danger btn-sm p-1" onclick="atras()"> <i class="fa fa-arrow-left p-1 m-1"></i>Atras</button><br><center><h3>Sin resultados</h3><img src="../resources/images/sin_resultados.png" /></center> `);
					 }else{
						  if(id>0){
							  $("#ranking").html(`<button class="btn btn-danger btn-sm p-1" onclick="atras()"> <i class="fa fa-arrow-left p-1 m-1"></i>Atras</button><br>`+data);
						  }else{
							  $("#ranking").html(`<br>`+data);
						  }
						  
					 }
				
			 }
	     }).fail(function(data){
		   console.error(data);
	   });
		$("#ranking").show();
		$("#botones_admin").hide();
}



$(window).resize(function(){
	$("#resultados").css("max-width",$(window).width()*0.93);
});


function MostrarBotones(){
	$("#botones_admin").show();
	$("#ranking").hide();
}

function atras(){
  $("#botones_admin").show();
  $("#ranking").hide();
}
//
$(function(){
	
   $("#Tabs").tabs();

	
	if($("#rol").val()==1 ){
		MostrarBotones();
	}else{
		ranking('',$("#IdSer").val());
		$("#ranking").show();
		$("#botones_admin").hide();
	}
	
	$("#r_med").click(function(){ranking(2100,0);})
	$("#r_bog").click(function(){ranking(2200,0);})
	$("#r_cal").click(function(){ranking(2300,0);})
	$("#r_bar").click(function(){ranking(2400,0);})
	
   //
   $("#agregar_zonas").click(function(){
      id=$("#Id").val();	  
	  if(id>0){
		  lab_x="";
		  p="";
		  //recorro los laboratorios
		  $(".tabla_zona_montos tr:gt(0)").each(function(index, element) {
             x  =$(this).find("td").eq(5).html();
             lab=$(this).find("td").eq(2).html();
			 if(lab_x!=lab){
				 lab_x=$(this).find("td").eq(2).html();
				p+='<option value="'+x+'">'+lab+'</option>';
			 }
          });
		  $("#SlcLab").html(p);
		    //muestro la ventana de edicion de zona
			      $('#DivAddZonas').dialog({	 		
					title	: "Agregar zona proveedor del mes ", 
					width	: $(document).width()*0.5,
					height	: 200,	
					modal	: true,
					close   :function(){
					      	
					}
		  });
		  //
	  }else{
		      
	  }
   });
   
   $("#BtnAddZona").click(function(){
	   
	   if($("#ZonaAdd").val()!="" && $("#AddZonaMonto").val()!=""){
		   AgregarZona();
	   }
   });
   
   
   $("#ZonaAdd").focusout(function(){
	  zona=$.trim($(this).val());
	  if(zona!=""){
		  $.ajax({     
				url      : "../models/ProveedorMes.php",
				global   : false,
				type     : "POST",
				data     : ({
							 op   :"buscar_zona",
							 zona :zona
				}),
				dataType : "json",
				async    : false,
				success  : function(data){
				    
					if(data.length>0){
						for(var i=0;i<data.length;i++){
							d=data[i];
							$("#des_zona_AddZona").text(d.zona);
							$("#AddZonaMonto").attr("disabled",false);
						}//for
					   	
					}else{
						swal("Alerta", "No se encontro el numero de zona "+zona+"!", "error");  
						$("#des_zona_AddZona").text("");
						$(this).val("");
						$("#AddZonaMonto").attr("disabled",true);
					}
				}
			}).fail(function(data){
				console.log(data);
				swal("Alerta", "No se encontro el numero de zona "+zona+"!", "error");  
				$("#des_zona_AddZona").text("");
				$(this).val("");
				$("#AddZonaMonto").attr("disabled",true);
			});
	  }
   });
   
   
   //
   $("#ShZona").keyup(function(){
	   vlr=$.trim($("#ShZona").val()).toUpperCase();
	   if(vlr!=""){
		  //
		  $(".tabla_zona_montos  tr:gt(0)").each(function(){
			  //
			  tr      =$(this);
			  zona    =$.trim(tr.find("td").eq(0).find("input").val());
			  des_zona=$.trim(tr.find("td").eq(0).find("span").text());
			 
			  lab=tr.find("td").eq(2).html();
			  
			  if(zona.indexOf(vlr)!=-1 || des_zona.indexOf(vlr)!=-1 || lab.indexOf(vlr)!=-1 ){
				 $(this).show(); 
			  }//
			  else{
				  $(this).hide();  
			  }
		  });
	   }else{
		   $(".tabla_zona_montos  tr:gt(0)").show();  
	   }
   });
   
   
   $("#CancelEdicion").click(function(){
	   $("#Tabs").tabs({active: 0});
	     $("#Id").val(0);
		  $("#div_opc_modificacion").hide(); 	
		  $("#table_csv").hide();
	      $("#DivPadre").val(0);
		  $("#Encabezado").show();

   });
   
   
   $("#Atras_inicio").click(function(){
	   	$("#table_csv").hide();
		
		if($("#DivPadre").val()==1){
		    $("#table_csv").hide();
			$("#Encabezado").show();
			 $("#Mes_monto").val(0);
		}else{
		   	$("#div_opc_modificacion").show(); 
			$("#table_csv").hide();

			//$("#Encabezado").hide();
		}
		$("#DivPadre").val(0);
   });
   //
   $("#AtrasAddGrupo").click(function(){
	  $("#div_opc_modificacion").show(); 
	  $("#DivPadre").val(0);
	  $("#DivEdicionZona").hide();  
	  $("#DivresultEdicion").html(""); 
	  $("#ShZona").val("");
   });
   //;
   $("#guardar_csv").click(function(){
	  
	org          =$("#org").val();
	oficina      =$("#SlcOficina").val();
	//alert(oficina);
	nombre_evento=$.trim($("#TxtNombreEvento").val());
	n_lab        =$("#numero_l").val();
    fecha_ini    =$("#FechaIni").val();
	fecha_fin    =$("#FechaFin").val();
	id_enc=$("#Id").val();
	//
	filas_tab=$(".table_datos_csv tr").length;

	 $.ajax({     
			url      : "../models/ProveedorMes.php",
			global   : false,
			type     : "POST",
			data     : ({
						 op           :"i_enc",
						 org          :org,
						 oficina      :oficina,
						 nombre_evento:nombre_evento,
						 n_lab        :n_lab,
						 fecha_ini    :fecha_ini,
						 fecha_fin    :fecha_fin,
						 estado       :'C',
						 id_enc       :id_enc
			}),
			dataType : "html",
			async    : false,
			success  : function(data){
		          
				   if(id_enc>0){
					   id_enc=id_enc;
				   }else{
				      id_enc=data;
				   }
			     if(id_enc>0){
					 
					 cont=0;
				    $(".table_datos_csv tr:gt(0)").each(function(index, element) {
						
						  fila    			=$(this);
						  zona    			=fila.find("td").eq(0).html();
						  nombre_g			=fila.find("td").eq(3).html();
						  valor   			=fila.find("td").eq(2).html();
						  grupos_articulos  =fila.find("td").eq(1).html();
						  
                          $.ajax({     
									url      : "../models/ProveedorMes.php",
									global   : false,
									type     : "POST",
									data     : ({
												 op              :"i_det",
												 zona            :zona,
												 nombre_grupo    :nombre_g,
												 monto           :valor,
												 grupos_articulos:grupos_articulos,
												 id_enc           :id_enc
									}),
									dataType : "html",
									async    : false,
									success  : function(data){
								        console.log(data);
										  if(data>0){
											  fila.find("td").eq(0).css("background-color","green");
											  cont=cont+1;
											  if(cont==filas_tab){

											  }
										  }else{
											  fila.find("td").eq(0).css("background-color","red"); 
										  }
									}//success  : function(data){
							}).fail(function(data){
								console.log(data);
							});// $.ajax({ 
							 
                     });//$(".table_datos_csv tr:gt(0)").each(function(index, element) {
						  $("#table_csv").show();
						  $("#Encabezado").hide();	
						  $("#numero_l").val("");
						  $("#TxtNombreEvento").val("");
						  $("#FechaIni,#FechaFin").datepicker('setDate', new Date());
						//  consultar(id_enc,oficina);
						 
				 }else{
					  alert("No se pudo crear el evento  error:\n"+data);
					  return false; 
				 }
			}
	 });

	    
  });
  
  $("#limpiar_csv").click(function(){
   $("#div_csv").html('');
   $("#SubirCsv").val('');
  });
   $("#SubirCsv").change(function(e) {
	  	var ext = $("#SubirCsv").val().split(".").pop().toLowerCase();

		if($.inArray(ext,["csv"]) == -1) {
			alert('Solo se permiten archivos CSV');
			$("#SubirCsv").val('');
			return false;
		}   
		//
		if (e.target.files != undefined) {
			
			var reader = new FileReader();
			reader.onload = function(e) {
				
			var csvval= e.target.result.split("\n");
				
			var tabla = "<table width='100%' align='center' class='form table_datos_csv'>"+
							  "<thead>"+
								  "<tr>"+
								   "<th>ZONA</th>"+
								   "<th>GRUPOS</th>"+
								   "<th>MONTOS</th>"+
								   "<th>NOMBRE GRUPO</th>"+
								 "</tr>"+
							 "</thead>"+
						 "<tbody>";
			
			 num_grupo=0;
			 des_nom_g=""; 
			 option_s="";
			 cont_g  =0;
			 cont_long_arc=0;
			 array_grupos ="";
			//alert(csvval[0].split(',').length);
			 if(parseInt(csvval[0].split(',').length)==5){//verifica si la primera fila tien todas las col
				 
				 for(var i=0;i<csvval.length;i++){
					var row = csvval[i];
					
					//si la cila no esta vacia
					if(row!=''){
						var col = row.split(',');
						 
						nombre_grupo= $.trim(col[1]);      //
						patron = / |-/gi,
						nuevoValor    = "_",
						nombre_grupo = nombre_grupo.replace(patron, nuevoValor);
						

						num_grupo=col[3];
						//console.log(num_grupo+"\n");
						//solo agrega las filas que tienen las 6 columnas
						if(col.length==5){
							
							
							//console.log(col[0]);
							tabla+="<tr class='tp_g"+$.trim(col[3])+"'>"+
									 "<td>"+$.trim(col[0])+"</td>"+/*0   CODIGO : CODIGO SAP O ZONA VENTA*/ 
									 "<td>"+$.trim(col[1])+"</td>"+/* 1 nombre*/
									 "<td>"+parseFloat(Math.round(col[2]))+"</td>"+/*2 grupos*/
									 "<td>"+num_grupo+"</td>"+/*3  */
						
								  "</tr>"; 
							cont_long_arc=cont_long_arc+1;
								
						}//if(col.length==7)
						else{
							/* alert("las columnas de la fila "+i+" no estan completas por favor revise \n  FILA:"+col[0]+","+col[1]+","+col[2]+","+col[3]+","+col[4]);
							 $("#SubirCsv").val('');*/
							 console.log("n filas incompletas  fila"+i);
							 return false;	
						}
					}//
					 else{ console.log("no hay registro fila"+i);
						 
					 }
					 
				}//FOR	
				
				 
			 }else{
				swal('Oops!','El archivo CSV debe contener 5 columnas','error'); // 
				$("#SubirCsv").val('');
				return false;	
			 }
			 console.log(csvval.length+'   '+cont_long_arc);
			 if(csvval.length==cont_long_arc){
				$("#grupos_cargados").html(option_s);
				$("#grupos_csv_select").html(cont_g);
				tabla +="</tbody>"+
						"</table>";
				$("#div_csv").html(tabla);		 
			 }
		
			}
			reader.readAsText(e.target.files.item(0));
			 $("#alerta_info").show();
			}else{
				alert("error "+e.target.files);
			}
		   return false;

   });



	$("#resultados").css("max-width",$(window).width()*0.97);
	 
	 
	 
	$("#TxtGrupoArt").keyup(function(){
		 vlr=$.trim($(this).val().toLowerCase());
		 if(vlr!=""){
			 $("#ListGrupos div").each(function(index, element) {
				 p=$(this);
				 texto=p.text().toLowerCase();
				 if(texto.indexOf(vlr)!=-1){
					 p.show();
				 }else{
					 p.hide();
				 }
				 
			});// $("#ListGrupos div").each(function(index, element) {
		 }else{
			 $("#ListGrupos div").show(); 
		 }
	});
	//
	
	  $('#FechaIni,#FechaFin').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100});
     $("#FechaIni,#FechaFin").datepicker('setDate', new Date());
	//
	p=OficinasVentas('N');
	/*  if($("#rol").val()==1 || $("#rol").val() == 6){
	    

	     if($("#org").val()=='1000'){
		
			   p+='<option value="1100">Montería</option>'+
				  '<option value="1200">Cartagena</option>';
		   }else{

				   p+='<option value="2100">Medellín</option>'+
				      '<option value="2200">Bogotá</option>';   
		   }
		   $("#oficina_ventas").html(p); 
		   $("#SlcOficina").html(p); 

  }else{
	     switch ($.trim($("#oficina").val())){
		 case "1100":
			ofc="Montería";
		 break;	
		 case "1200":
			ofc="Cartagena";
		 break;	
		 case "2100":
			ofc="Medellín";
		 break;	
		 case "2200":
			ofc="Bogotá";
		 break;	
		}
		
		p+='<option value="'+$("#oficina").val()+'">';
		  p+=ofc;
		p+='</option>';*/
		$("#oficina_ventas").html(p);
		$("#SlcOficina").html(p); 

$("#oficina_ventas").val($("#oficina").val())
//CLICK	
$("#Consultar").click(function(){
	
if($("#rol").val()==12 || $("#rol").val()==14 || $("#rol").val()==1 || $("#rol").val()==6 ){
	
	   if($("#rol").val()!=1){

		  if($("#zona").val()!=0){  
		    consultar(0,$("#oficina_ventas").val());
		  }else{
			   alert("este usuario no tiene zona de ventas asignada, por favor consulte al administrador o area de cartera");
		  }

	   }else{
				consultar(0,$("#oficina_ventas").val());
		   }
	
}else{
   	 
}
	//consultar(0,$("#oficina_ventas").val());
});	

$("#ConsultarLaf").click(function(){
	
	//consultarLaf(158,$("#oficina_ventas").val());
});


$("#AddGroup").click(function(){
	cont=0;
	if(parseInt($("#lab_creados").text())<parseInt($("#total_tab").text())){
		
		if($.trim($("#TxtNombre").val())!=""){
			 $("#ListGrupos div").each(function(index, element) {
				p =$(this);
				cl=p.attr("class");
				if(cl.indexOf("CalItemsIntSelect")!=-1){//existe la clase
				  cont++;
				}
			});
			if(cont>0){
				AgregarGrupos();
			}else{
			  alert("Seleccione un grupo de articulos");	
			}
		}else{
		   alert("Digite el nombre del grupo");	
		}
		    

	}else{
	   alert("Ya se agregaron todos los laboratorios");	
	}
	
	
});
//
$("#Confirmar").click(function(){
	Confirmar();
});
	$("#BtnCrearEvento").click(function(){
	   if($.trim($("#TxtNombreEvento").val())!=""){
		   if($("#numero_l").val()>0){
			 CrearEvento();  
		   }else{
			  swal('Oops!','Debe digitar el numero de laboratorios','error'); //    
		   }
			
	   }else{
		   swal('Oops!','Debe digitar el nombre del nuevo evento','error'); //
	   }
	});

$("#Guardar").click(function(){
	Guardar();
});

cargarUsuario();
cargarZona();
cargarGrupoArticulos();	

if($("#rol").val()==12  || $("#rol").val()==13 || $("#rol").val()==14 || $("#rol").val()==1 ||    $("#rol").val()==6 || $("#rol").val()==3 || $("#rol").val()==113 || $("#rol").val()==118){
	
	   if(parseInt($("#rol").val())!=1 && parseInt($("#rol").val())!=6 &&  $("#rol").val()!=13 &&  $("#rol").val()!=3 && parseInt($("#rol").val())!=113 && parseInt($("#rol").val())!=118  ){
		 
		    $("ul.nav li[id='btn2']").remove()
		   
		  if($("#zona").val()!=0){
		    ConsultarEventos();  
		  }else{
			   alert("este usuario no tiene zona de ventas asignada, por favor consulte al administrador o area de cartera");
		  }
       }else{
		  ConsultarEventos();  
	   }
	   if($("#rol").val()==1  || $("#rol").val()==6 || $("#rol").val()==118){
			$("#Exportar").show();
	   }	  
}else{
   	 
}
if($("#org").val()!=2000){
 $("#Tabs").tabs({disabled: [3] });
}
	
});