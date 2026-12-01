var ArrLab    =new Array();
var ArrGrupos =new Array();
var ArrDet    =new Array();
var premios   =new Array();

	premios = [
				 { "id":"1" , "premio":"TELEVISON" },
				 { "id":"2" , "premio":"MORRAL" }, 
				 { "id":"3",  "premio":"BONOS" } ]

function CargarOficina(){
  ofc='';
  /*org=$("#Org").val();
  if(org==1000){
	  
	  ofc+='<option value="1000">Monteria/Cartagena</option>'+
	       '<option value="1100">Monteria</option>'+
	       '<option value="1200">Cartagena</option>';
  }else{
	  ofc+='<option value="2000">Medellin/Bogota</option>'+
	       '<option value="2100">Medellin</option>'+
	       '<option value="2200">Bogota</option>';	  
  }*/
  $(".oficinas").append(OficinasVentas('N'));
}

function BloquearCamposGroup(sw){
	$("#TxtNombre").attr("disabled",sw);
	$("#ListGrupos div").attr("disabled",sw); 
}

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
	     '<td align="left">'+des_grup+'</td>'+/*0*/
		 '<td ><div style="word-wrap:break-word;width:250px;">'+detalle+'</div></td>'+/*1*/
		 '<td ><img  src="../resources/icons/DeleteG.png" width="20" height="20" onclick="EliminarGrupo(this)" /></td>'+/*2*/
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

	$("#ListGrupos div").show();
	
}
//
function buscardelete(g){
  grupo =$.trim(g);
  $("#ListGrupos div").each(function(index, element) {
      id=$(this).attr("id");
	  id=id.split("_");
	  grupo_x=$.trim(id[1]);
	  if(grupo==grupo_x){
		  $(this).remove();
		  return  false;
	  }
  });	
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
					opc="";
					for(var i=0;i<data.length;i++){
						d=data[i];
						opc+='<div id="s_'+d.grupo_articulo+'" class="CalItemsInt Int_'+d.grupo_articulo+'" onclick="SeleccionarItems(\''+d.grupo_articulo+'\',this)" >'+(i+1)+'-'+d.lab+'</div>';
						
					}//FOR
					 $("#ListGrupos").html(opc); //
					 //verfico los grupos de articos seleccionado
					
					 if($("#TabListGrupos").length>0){
						$("#TabListGrupos tr").each(function(index, element) {
                            x=$(this);
							grupos_x=x.find("td").eq(1).find("div").text().split("#");
						
							for(var i=0;i<grupos_x.length;i++){
								
								buscardelete(String(grupos_x[i])); 
							}
                        });
					 }// if($("#TabListGrupos tr").length>0){
				}//
			}
 }).always(function(data){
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
function EliminarGrupo(ob){
	
	fila=$(ob).parent().parent();
	grupo=$.trim(fila.find("td").eq(1).find("div").text()); 
	for(var i=0;i<ArrLab.length;i++){
		d=ArrLab[i];

		if(d.detalle==grupo){
			ArrLab.splice( i, 1 );
		}
	}
	fila.remove();

	BloquearCamposGroup(false);
	cargarGrupoArticulos();
}
//
//
function ValorTmp(ob){
 
 $(ob).val(unformatNum($(ob).val()));
 $("#tmp").val(unformatNum($(ob).val()));
 $(ob).select();	
}

//
function InsertarDetalle(ob,zona,nombre_g,id){

  	
  fila  = $(ob).parent().parent();
  id_det= parseInt($(ob).parent().find("span").text());
  id_enc=$("#Id").val();
  valor =$(ob).val();
  tmp   =$("#tmp").val();
  cl    =$(ob).attr("");
  grupos_articulos=$("#span_"+id).text();
  
  //VERIFICO SI HAY ENCABEZADO

  if(id_enc>0){
	    ///cuando se mdifica una cuota
  }else{
	   //
	   if(isNaN(valor)){
	      valor=0;
	   }
  }
  $(ob).val(formatNum(valor,'$')); 
  return false;	
 
}


//
function Confirmar(){

		 des_tipo="LAS ZONAS";
		 op_p    =1;
		//verifico la oficina
		oficina=$("#oficina_inc_prod").val();
		scuota=$("#sin_cuota");
		if(scuota.is(":checked")){
	      c=1;
		}else{
		  c=0;	
		}
		  $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op            :"l_functionarios",
								 op_p          :op_p,
                                 oficina       :oficina
					}),
					error: function(){
						$("#DesGrupo").show();	
					    $("#datos_seguimiento").hide();
						$("#datos_seguimiento").html("");
					},
					beforeSend: function(){
					   $("#DesGrupo").hide();	
					   $("#datos_seguimiento").show();
					   $("#datos_seguimiento").html("<h3>CARGANDO "+des_tipo+" ... </h3>");
					},
					
					dataType : "json",
					async    : false,
					success  : function(data){
						//alert(data);
						//return false;
						if(data.length>0){
							$("#seguimiento").show();
							$("#DesGrupo").hide();
							tb='<table class="form tabla_zonas" border="1" cellpadding="3" cellspacing="0" align="center"  >';
							   
							    switch (op_p){
								 /*zonas*/
								 case 1:
									tb+='<tr>'+
										'<thead>';
													tb+='<th>ZONA</th>';	
													tb+='<th>DESCRIPCION ZONA</th>';
														  
													for(var i =0;i<ArrLab.length;i++){
				
													   tb+='<th>'+ArrLab[i].nombre+'  <span id="span_'+i+'"  style="display:">'+ArrLab[i].detalle+'</span></th>';
													}
													tb+='<th></th>';
												tb+='</thead>'+
										  '</tr>';	
								 break;	
								 /*vendedores*/
								 case 2:
									   tb+='<tr>'+
										   '<thead>';
												tb+='<th>CODIGO_SAP</th>';	
												tb+='<th>VENDEDOR</th>';
													  
												for(var i =0;i<ArrLab.length;i++){
			
												   tb+='<th>'+ArrLab[i].nombre+'  <span id="span_'+i+'"  style="display:none">'+ArrLab[i].detalle+'</span></th>';
												}
											tb+='</thead>'+
									  '</tr>';	
								 break;
								 /*televendedores*/
								 case 3:
									   tb+='<tr>'+
										   '<thead>';
												tb+='<th>CODIGO_SAP</th>';	
												tb+='<th>TELEVENDEDOR</th>';
													  
												for(var i =0;i<ArrLab.length;i++){
			
												   tb+='<th>'+ArrLab[i].nombre+'  <span id="span_'+i+'"  style="display:none">'+ArrLab[i].detalle+'</span></th>';
												}
											tb+='</thead>'+
									     '</tr>';
								 break;	
								}//sw
								
								
						 for(var x=0;x<data.length;x++){
							 var d=data[x];
							 if(c==1){
								 db="disabled";	 
							  }else{
							      db="";
							    }
							  tb+='<tr >';

								switch (op_p){
									case 1:
									 tb+='<td >'+d.zona+'</td>';
								     tb+='<td >'+d.descripcion_zona+'</td>';
									for(var l=0;l<ArrLab.length;l++){
					
										tb+='<td onkeydown="return tabulacion(this,event)" ><input type="text" size="12" value="$0" class="input_trans cl_span_'+l+'" '+db+' onblur="InsertarDetalle(this,\''+d.zona+'\',\''+ArrLab[l].nombre+'\','+l+')" onfocus="ValorTmp(this)" onkeypress="return vnumeros(event)"  tabindex="'+l+'" /><span style="display:none">0</span></td>';
									}//for(var l=0;l<ArrLab.length;l++){
									break;
									
									
									case 2:
									 tb+='<td >'+d.codigo_sap+'</td>';
								     tb+='<td >'+d.vendedor+'</td>';
									for(var l=0;l<ArrLab.length;l++){
					
										tb+='<td onkeydown="return tabulacion(this,event)" ><input type="text" size="8" value="$0" class="input_trans cl_span_'+l+'"  onblur="InsertarDetalle(this,\''+d.codigo_sap+'\',\''+ArrLab[l].nombre+'\','+l+')" onfocus="ValorTmp(this)" onkeypress="return vnumeros(event)"  tabindex="'+l+'" /><span style="display:none">0</span></td>';
									}//for(var l=0;l<ArrLab.length;l++){
									break;
									
									
									case 3:
									 tb+='<td >'+d.codigo_sap+'</td>';
								     tb+='<td >'+d.televendedor+'</td>';
									for(var l=0;l<ArrLab.length;l++){
					
										tb+='<td onkeydown="return tabulacion(this,event)" ><input type="text" size="8" value="$0" class="input_trans cl_span_'+l+'"  onblur="InsertarDetalle(this,\''+d.codigo_sap+'\',\''+ArrLab[l].nombre+'\','+l+')" onfocus="ValorTmp(this)" onkeypress="return vnumeros(event)"  tabindex="'+l+'" /><span style="display:none">0</span></td>';
									}//for(var l=0;l<ArrLab.length;l++){
									break;
								}//sw
								//datos para la insersion
								tb+='<td>0</td>';
								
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
			  $("#DesGrupo").show();	
			  $("#datos_seguimiento").hide();
			  $("#datos_seguimiento").html("");
		  });		
		
/*	}else{
	      alert("No se han cargado todas los grupos de articulos!");	
	}*/
}
//
function Volver(){
	$("#DesGrupo").show();	
	$("#datos_seguimiento").hide();
	$("#datos_seguimiento").html("");	
}

//function que valida  si existe la zona, si el vendedor tiene zona o clientes
// si los valores de monto estan bien , si el grupo de articulos esta bien
function validarDatos(opc,dato){
	
	var x=false;
	 $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op            :"validar",
								 opc           :opc,
								 dato          :dato
					}),
					error: function(){
                      $("#archivo").attr("disabled",false);
					  $("#validar").attr("disabled",false);
					},
					beforeSend: function(){
                     $("#archivo").attr("disabled",true);
					 $("#validar").attr("disabled",true);
					},
					
					dataType : "json",
					async    : false,
					success  : function(data){
						
						switch (opc){
							/*valida la zona*/
							case 1:
							   if(data.length>0){
							     x=true;
						       }
							break;
							/*caso 2 valida el grupo de articulos*/
							case 2:
							   if(data.length>0){
							     x=true;
						       }
							break;
						}

					}
			  }).fail(function(data){
				  console.log(data);
				  $("#archivo").attr("disabled",true);
			  });
  	return x;
}
//

function NombreFichero(fic) {
  fic = fic.split('\\');
  return fic[fic.length-1];
}
//

//
function cabecera(id){

var datos="";
$.ajax({
		type    : "POST",
		url     : "../models/IncentivosMercadeo.php",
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
	 }).always(function(data){
		 console.error(data);
	 });
 return datos;	
	
}

//
function Incentivos_id(id){


$.ajax({
		type    : "POST",
		url     : "../models/IncentivosMercadeo.php",
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		 //alert(JQERROR);
		},
		data    : {
			op  : "incentivos_c",
			id  : id
		},
		async:false,
		success: function(data){
		   for(var i=0;i<data.length;i++){
			   d=data[i];
			   $("#ConCalInc").val(d.tipo);
		   }
		}
	 }).always(function(data){
		 console.error(data);
	 });

	
}
//
function BuscarPremio(id){
	premio="";
 
   	for(var i=0;i<premios.length;i++){
		d=premios[i];
		if(d.id==id){
			premio=d.premio;
		}
	}
	return premio;
}

function detalle_calculo(t_inc,id_inc,c_ind,c_pull,det_inc,premios_id,c_und_pull,venta,monto,costo){
	
  var incentivo="";	
  var venta_t  =unformatNum($("#tr_total_ventas").text());
  var unds_t   =$("#tr_cuota_und_pull").text();
  var sw=true;
  ///
  if(c_pull>0){
	  if(venta_t<c_pull){
		  sw=false;
	  }
  }
  if(c_und_pull>0){
	  if(unds_t<c_und_pull){
		sw=false;  
	  }
  }

// si pasa las cuotas
   if(sw){
	
	   switch (t_inc){
		   case 1:
				   switch (parseInt(id_inc)){
					  //% sobre el cumplimiento 
					  case 1:
							  //verifico si es con cuota individual
							  
							  if(c_ind==0){
								  //verifico que cumpla pla cuota 
			
								  if(venta>=monto){
									incentivo=venta*(det_inc/100);
									incentivo=incentivo.Math.round(incentivo);   
								  }
							  }else{
									incentivo=venta*(det_inc/100);
									incentivo=incentivo.Math.round(incentivo);       
							  }
					  break;
					  //% sobre el costo del cumplimiento
					  case 2:
							   if(c_ind==0){
								  if(venta>=monto){
									 incentivo=costo*(det_inc/100);
									 incentivo=incentivo.Math.round(incentivo);
								  }
							   }else{
									 incentivo=costo*(det_inc/100);
									 incentivo=incentivo.Math.round(incentivo);
							   }
					  break;
					  //valor fijo si cumple
					  case 3:
							   if(c_ind==0){
								  if(venta>=monto){
									 incentivo=det_inc;
								  }
							   }else{
								   incentivo=det_inc;
							   }
					  break;
					  case 4:
							   if(c_ind==0){
								  if(venta>=monto){
									 incentivo=BuscarPremio(premios_id);
								  }
							   }else{
									incentivo=BuscarPremio(premios_id); 
							   }
					  break;
				   }//sw   switch (parseInt(t_inc)){		           
		   break;
		   //
		   //UNIDADES
		   case 2:
		         
		            switch (parseInt(id_inc)){
						//valor absoluto
					   case 3:
							   if(c_ind==0){
								  if(venta>=monto){
									 incentivo=det_inc;
								  }
							   }else{
								   incentivo=det_inc;
							   }
					   break;
					   //premio
					   case 4:
					          if(c_ind==0){
								  if(venta>=monto){
									 incentivo=BuscarPremio(premios_id);
								  }
							   }else{
									incentivo=BuscarPremio(premios_id); 
							   }
					   break;
					   //valor por unidad
					   case 5:
					          
					          if(c_ind==0){
								   if(venta>=monto){
									 incentivo= venta*det_inc; 
								   }
							  }else{
								  incentivo= venta*det_inc; 
							  }
					   break;	
					}
		   break;
		   
	   }//sw  switch (t_inc){
	  
   }//sw
   return incentivo;
}

//
function CalculoInc(t_inc,id_inc,c_ind,c_pull,det_inc,premios_id,c_und_pull){
	
	/*tipo de calculos para el incentivo*/
	 /*
		1	% sobre ventas	P
		2	% sobre costo	P
		3	valor absoluto	V
		4	Premio	          PR
		5	Valor por unidad	N
	 */
	 $(".tabla_r tr:gt(0)").each(function(index, element) {
		  
		  monto=unformatNum($(this).find("td").eq(3).html());
		  venta=unformatNum($(this).find("td").eq(4).html());
		  costo=0;
		  $(this).find("td").eq(6).html(detalle_calculo(t_inc,id_inc,c_ind,c_pull,det_inc,premios_id,c_und_pull,venta,monto,costo));
	 });


}

//
function MostrarSeguimiento(id,tipo,oficina,tipo_inc){
alert(tipo_inc);

 switch (parseInt(tipo_inc)){
	 
	 case 1:
	 
	       if($("#rol").val()==1 || $("#rol").val()==6){
			opc="det_incetivo";
		  }else{
				 switch ($.trim(tipo)){
							   
					case "Z":
						 opc   ="det_incetivoz";
					     codigo="ZONA";
						 nombre="NOMBRE ZONA";
					break;
					case "V":
						 opc   ="det_incetivov";
						 codigo="CODIGO SAP";
						 nombre="NOMBRE";
					break;
					case "T":
						opc   ="det_incetivot";
						codigo="CODIGO SAP";
						nombre="NOMBRE";
					break;
				   }//sw		 
				}
			$("#oficina_ventas").val(oficina);
			 $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op        : opc,
								 id        : id,
								 oficina   : oficina,
								 tipo      : tipo		 
					}),
					dataType : "json",
					async    : false,
					success  : function(data){
                    //alert(data); return false;
			
				    if(data.length>0){
					  
					  if($("#rol").val()==1 || $("#rol").val()==6){
						  //
						tb='<table class="form tabla_r" id="tabla_r"  border="1" cellpadding="4" cellspacing="0" width="100%">';
					    //CABECERA
					    campos=cabecera(id);
					    tb+='<tr>';
						switch ($.trim(tipo)){
							case "Z":
							  tb+='<thead>'+
								'<th>ZONA</th>'+
								'<th>DESCRIPCION ZONA</th>';
							break;
							case "V":
							  tb+='<thead>'+
								'<th>CODIGO SAP</th>'+
								'<th>VENDEDOR</th>';
							break;
							case "T":
							  tb+='<thead>'+
								'<th>CODIGO SAP</th>'+
								'<th>TELEVENDEDOR</th>';
							break;
						}//switch
						//FOR GENRAL 
						//VARIABLES 
						id_inc  =0;
						tipo_inc=0;
						for(var c=0;c<campos.length;c++){
							var d=campos[c];
							tb+='<th colspan="4">'+d.grupo+'</th>';
							
						}//for
						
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
									 '<td ><b>CUMP.</b></td>'+
									 '<td><b>INCENTIVOS</b></td>';
							}//FOR for(var c=0;c<campos.length;c++){
	
							tb+='</thead>';
					   tb+='</tr>';
                       //CABECERA
					   tb+='<tbody>';
					   
					   t_total_montos=0;
					   t_total_ventas=0;
					   cump_general  =0;
					    
						
					   for(var i=0;i<data.length;i++){//FOR  PRINCIPAL
						   
						   cont_cumpl=0;
						   d=data[i];
						   tb+="<tr>";

						   tb+='<td>'+d.CODIGO+'</td>'+
							   '<td>'+d.NOMBRE+'</td>';
							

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
									
									tmp=0;
									if(parseFloat(d['MONTO_'+camp[key]])>0){
								       tmp=(parseFloat(d[camp[key]])*100)/parseFloat(d['MONTO_'+camp[key]]);
							           tmp=Math.round(tmp);									
									}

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
								  
								 tb+='<td>0</td>';
							 total_linea_monto=total_linea_monto+parseFloat(d['MONTO_'+camp[key]]);
							 total_linea_venta=total_linea_venta+parseFloat(d[camp[key]]);
								 
							}// for (var key in camp) {
                            
						  }//FOR CAMPOS   for(var c=0;c<campos.length;c++){
						  //
						  
						  if(total_linea_venta>0){
							  cump_total=(parseFloat(total_linea_venta)*100)/parseFloat(total_linea_monto);
							  cump_total=Math.round(cump_total);
						  }
						  //
						  
						  if(cump_total>=100){
						     color_letter="#418B04";
						  }else{
							 color_letter="#EB1C1F";  
						  }
	
						   //datos de calculo del incentivo
						   tb+='<td style="display:none">'+d.CUOTA_PULL+'</td>';	 
						   tb+='<td style="display:none">'+d.TIPO_INCENTIVO+'</td>';	
						   tb+='<td style="display:none">'+d.CUOTA_IND+'</td>';	
						   tb+="</tr>";
						  //
						   t_total_montos=t_total_montos+parseFloat(total_linea_monto);
						   t_total_ventas=t_total_ventas+parseFloat(total_linea_venta);
						   
						  if(t_total_ventas>0){
							  cump_total=(parseFloat(t_total_ventas)*100)/parseFloat(t_total_montos);
							  cump_total=Math.round(cump_total);
						  }
						  //datos de encabezado
						  $("#ConTipoInc").val($("#titpo_inc_prod option[value='"+d.TIPO_INCENTIVO+"']").text());
						 
						  id_inc   =d.INCENTIVOS_ID;
						  tipo_inc =d.TIPO_INCENTIVO;
						  c_pull   =d.CUOTA_PULL;
						  cuota_ind=d.CUOTA_IND;
					
						  det_inc  =d.DET_INC;
						  premios_id=d.PREMIOS_ID;
						  
						  $("#ConCuotaPull").val(d.CUOTA_PULL);
						  if(d.CUOTA_IND==0){
							 $("#ConCoutaInd").val("Si"); 
						  }else{
							  $("#ConCoutaInd").val("No");
						  }
						  
					
					   }//for PRINCIPAL
					   
					   Incentivos_id(id_inc);
					   
					   //adiciono las columnas en blanco  
					   total_colspan=(campos.length*4)+2;

					   tb+='</tbody>';
					   tb+='</table>';
					   $("#tr_total_ventas").text(formatNum(t_total_ventas,'$'));
					   $("#tr_total_montos").text(formatNum(t_total_montos,'$'));
					   $("#tr_cump_general").text(cump_total+" %");

					  }else{
								  tb='<table class="form" border="0" id="" width="100%" align="center" >'+
										 '<tr>'+
										   '<thead>'+
											 '<th>'+codigo+'</th>'+
											 '<th>'+nombre+'</th>'+
											 '<th>LABORATORIO</th>'+
											 '<th>MONTO</th>'+
											 '<th>VENTA</th>'+
											 '<th>CUMP %</th>'+
											'</thead>'+
										   '</tr>';
									for(var i=0;i<data.length;i++){
										d    =data[i];
										cumpl=0;
										
										tb+='<tr >'+
												 '<td>'+d.codigo+'</td>'+
												 '<td>'+d.nombre+'</td>'+
												 '<td>'+d.nombre_grupo+'</td>'+
												 '<td>'+formatNum(d.monto,'$')+'</td>'+
												 '<td>'+formatNum(d.venta,'$')+'</td>'+
												 '<td>'+cumpl+'</td>'+
											'</tr>';	
									}//FOR
							
							
							tb+='</table>';
						  }

						  $("#Resultados").html(tb);
						  $("#Tabs").tabs({active: 2});

				 }// if(data.le
				 
		   }
		}).always(function(data){
			console.log(data);
		});
	 break;
	 case 2:
	       $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op        : "prod_items",
								 id        : id,
								 oficina   : oficina,
								 tipo      : tipo		 
					}),
					dataType : "json",
					async    : false,
					success  : function(data){
						
						if(data.length>0){
						  //
						  	tb='<table class="form tabla_r" width="100%">'+
							     '<tr>'+
								   '<thead>'+
								     '<th>ZONA</th>'+
									 '<th>DESCRIPCION ZONA</th>'+
									 '<th>PRODUCTOS</th>'+
									 '<th>CUOTAS</th>'+
									 '<th>VENDIDAS</th>'+
									 '<th>CUMPLIMIENTO</th>'+
									 '<th>INCENTIVOS</th>'+
									 '<th>VENTA</th>'+
								   '</thead>'+
								 '</tr>';
							
							var t_venta=0;
							var t_unds=0;
							for(var i=0;i<data.length;i++){
								d=data[i];
								cump=0;
								tb+='<tr>'+
								      '<td>'+d.zona+'</td>'+
									  '<td>'+d.descripcion_zona+'</td>'+
									  '<td>'+d.producto+'</td>'+
									  '<td>'+d.monto+'</td>'+
									  '<td>'+d.cantidad+'</td>'+
									  '<td>'+cump+'</td>'+
									  '<td></td>'+
									  '<td>'+formatNum(d.venta,'$')+'</td>'+
									'</tr>';
									
								  id_inc   =d.incentivos_id;
								  tipo_inc =d.tipo_incentivo;
								  c_pull   =d.cuota_pull;
								  c_und_pull =d.cuota_und_pull;
								  cuota_ind=d.cuota_ind;
								  det_inc  =d.det_inc;
								  premios_id=d.premios_id;
								  t_venta=t_venta+parseFloat(d.venta);
								  t_unds =t_unds +parseInt(d.cantidad);
								 
							}//for
							
							$("#tr_total_ventas").text(formatNum(t_venta,'$'));
							$("#tr_unds_vendidas").text(t_unds);
							$("#tr_cuota_pull").text(formatNum(c_pull,'$'));
							$("#tr_cuota_und_pull").text(c_und_pull);
						    $("#Resultados").html(tb);
				            $("#Tabs").tabs({active: 2});
						   
						}else{//
							alert("No se encontraron resultados");
							return false;
						}
					}
		       }).always(function(data){
				   console.log(data);
			   });//$.ajax({ 
	 break;///
 }//sw
    
    CalculoInc(tipo_inc,id_inc,cuota_ind,c_pull,det_inc,premios_id,c_und_pull);
}

//
function ListarIncentivos(){
	
	rol       =$("#rol").val();
	zona      =$("#zona").val();
	codigo_sap=$("#codigo_sap").val();
	oficina   =$("#oficina").val();
	
	$.ajax({     
			url      : "../models/IncentivosMercadeo.php",
			global   : false,
			type     : "POST",
			data     : ({
						 op        : "l_incentivos",
						 rol       : rol,
						 zona      : zona,
						 codigo_sap: codigo_sap,
						 oficina   : oficina		 
			}),
			dataType : "json",
			async    : false,
			success  : function(data){
		
				if(data.length>0){
					tb='<table class="form" border="0" id="tb_list_incentivos" width="100%" align="center" >'+
					     '<tr>'+
						   '<thead>'+
						     '<th>OFICINA</th>'+
							 '<th>DESCRIPCION</th>'+
							 '<th>FECHA INICIAL</th>'+
							 '<th>FECHA FINAL</th>'+
							 '<th>CUOTA PULL</th>'+
							 '<th>DIAS</th>'+
							'</thead>'+
						   '</tr>';
					for(var i=0;i<data.length;i++){
						d=data[i];
						
						tb+='<tr onclick="MostrarSeguimiento('+d.id+',\''+d.tipo+'\',\'' +d.oficina_venta+'\','+d.tipo_inc+')">'+
								 '<td>'+d.des_oficina+'</td>'+
								 '<td>'+d.descripcion+'</td>'+
								 '<td>'+d.fecha_inicio+'</td>'+
								 '<td>'+d.fecha_fin+'</td>'+
								 '<td algin="right">'+formatNum(d.cuota_pull,'$')+'</td>'+
								 '<td>'+d.dias+'</td>'+
							'</tr>';
						
					}//FOR
					tb+='</table>';
					
					$("#div_listado_inc").html(tb);
				}//
			}
 }).always(function(data){
      console.log(data);
 });
	
	
}
//
function IniciarInc(opc){
	
	$("#tab_tipos_inc").hide();
	switch (parseInt(opc)){
		case 1:
		   $("#tr_tipo_inc_prod").hide();
		   $("#tr_nlaboratorios").show();
		   $("#tr_valor_inc_prod").hide();
		   $("#tipoInc").val(1);
		   $("#tr-grupos-lg").show();
		   $("#Encabezado").show();
		   $("#Encabezado2").hide();
		break;
		case 2:
		   $("#tr_tipo_inc_prod").show();
		   $("#tr_nlaboratorios").hide();
		   $("#tipoInc").val(2);
		   $("#tr_valor_inc_prod").show();
		   $("#tr-grupos-lg").hide();
		   $("#Encabezado").hide();
		   $("#Encabezado2").show();
		break;
	}//SWI
	
	$("#tipoInc").val(opc);
}

function limpiar(){

 $("#numero_l").val("0");
 $("#TxtNombreEvento").val("");
 $("#FechaIni,#FechaFin").datepicker('setDate', new Date());
 $("#TxtcuotaPull").val("0");
 $("#Tipo").val("z");
 $("#estado").val("A");
 $("#csv").attr("checked","checked");
 $("#TxtValor").val(0);
 $("#tipo_inc_prod").val("p");
}
//
 function limpiar_inc_prod(){
	$("#CuotaPull_tp_inc_prod").val("");
	$("#Grupo_tp_inc_prod").val("v");  
	$("#titpo_inc_prod").val("");
	$("#cal_tp_inc").val("r");
 }
 
 function limpiarEnc(){
	 
	 $("#oficina_inc_prod").val();
	 $("#titpo_inc_prod").val(1);
	 $("#titpo_inc_prod").trigger("change");
	 $("#TxtNombreEvento").val("");
	 $("#FechaIni,#FechaFin").datepicker('setDate', new Date());
	 $("#DetInc").val(0);
	 $("#premios").hide();
	 $("#estado").val("A");
	 $("#sin_cuota").attr("checked",true);
	 $("#cuota_pull").attr("checked",false);
	 $("#valor_cuotal_pull").hide();
	 $("#valor_cuotal_pull").val(0);
	 $("#cargar_csv").attr("disabled",true);
	 $("#archivo2").val("");
	 $("#archivo2").hide();
	 $("#Id").val(0);
 }
 //
 function CargarPremios(){
	p="";

	for(var i=0;i<premios.length;i++){
		d=premios[i];
		p+='<option value="'+d.id+'">'+d.premio+'</option>';
	}
	$("#premios").html(p);
 }
 //

//
function CargarIncentivosc(id){
	
		
	$.ajax({     
			url      : "../models/IncentivosMercadeo.php",
			global   : false,
			type     : "POST",
			data     : ({
						 op        : "l_incentivosc",
						 id        : id, 
			}),
			dataType : "json",
			async    : false,
			success  : function(data){
				
				if(data.length>0){
					p="";
					for(var i=0;i<data.length;i++){
						d=data[i];
						p+='<option value="'+d.id+'">'+d.tipo+'</option>';
					}
				}
			}
	});
	$("#incentivo").html(p);
	$("#incentivo").trigger("change");
}
//

//
function LimpiarIncentivos(){
  ofr=$("#oficina").val();	
  if(ofr==2100 || ofr==2200 ){
	  $("#oficina_inc_prod").val(2000);
  }
  if(ofr==1100 || ofr==1200 ){
	  $("#oficina_inc_prod").val(1000);  
  }
  //
  $("#titpo_inc_prod").val(1);
  $("#titpo_inc_prod").trigger("change");
  $("#TxtNombreEvento").val("");
  $("#FechaIni,#FechaFin").datepicker('setDate', new Date());
  $("#DetInc").val(0);
  $("#premios").hide();
  $("#sin_cuota").attr("checked",true);
  $("#cuota").attr("checked",false);
  $("#cuota_pull").attr("checked",false);
  $("#valor_cuotal_pull").val(0);
  $("#cargar_csv").attr("checked",false);
  $("#archivo2").val("");
  $("#GruposSelect").text("");
  $("#TxtNombre").val("");
  $("#TxtGrupoArt").val("");
  $("#TabListGrupos tr:gt(0)").remove();
  $("#valor_cuotal_pull").val(0);
}
//

function BuscarProducto(ob,e){
	
   obj      = $(ob);
   codigo   = $.trim(obj.val());
   fila     = obj.parent().parent();
   obj_des  = fila.find("td").eq(1).find("input");
   codigo_tb= fila.find("td").eq(3);
   tecla = (document.all) ? e.keyCode : e.which; // 2
   
   if(tecla==13){
	 
	   if(codigo!=""){
		   
		   $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op        : "b_prod",
								 codigo    : codigo, 
					}),
					dataType : "json",
					async    : false,
					success  : function(data){
						
						if(data.length>0){
							p="";
							for(var i=0;i<data.length;i++){
								d=data[i];
								obj_des.val(d.DESCRIPCION);
								codigo_tb.html(d.CODIGO_MATERIAL);
								$(".unidades").focus();
							}//for(var i=0;i<data.length;i++){
						}//if(data.length>0){
						else{
						      swal('Oops!','No se encontraron resultados!','error'); //  
							  obj.focus();
							  obj.val("");	
						}
					}//success  : function(data){
			}).fail(function(data){
				console.log(data);
			});
	   }//if(codigo!=""){	   
   }//if(tecla==13){
   
}
//
function EliminarItems(ob){
	
	fila  =$(ob).parent().parent();
	codigo=fila.find("td").eq(3).html();
	prod  =fila.find("td").eq(1).find("input").val();
	
	if(codigo!="0"){
		swal({
			 title : "Desea eliminar el item  "+prod,   
			 text  : "Despues de aceptar no podra reversar la operacion!",   
			 type  : "warning",   
			 showCancelButton: true,   
			 confirmButtonColor: "#82ED81",   
			 cancelButtonColor : "#FFA3A4",
			 confirmButtonText : "Aceptar",   
			 cancelButtonText  : "Cancelar",   
			 closeOnConfirm: true,   
			 closeOnCancel: false
		}).then((result) => {
		  if (result.value) {
			  fila.remove();//
		  }else{
			  swal("Cancelado", "La operacion ha sido cancelada!", "error");  
		  }
		});		
	}else{
	        fila.remove();//
	}

	
}

//
function CrearItems(swc,e,op){
	
	lg_t=$("#tb_prod ").length;
	sw_ag=false;
	switch (parseInt(op)){
       
		case 1:
		     tecla = (document.all) ? e.keyCode : e.which; // 2
			  if(tecla==13){
				 sw_ag=true; 
			  }
		break;
		case 0: 
		   sw_ag=true;
		break;
	}
  	
	
  var disabled="";
  if(swc==0){
	  disabled="disabled";
  }
  //
  if(sw_ag){
	  
  	  if(lg_t>0){//ya existe una fila
	  //valido que alla digitado el valor de la unidad
	  //si hay cuoata individual
	      if(swc==1){
				 $("#tb_prod tr:gt(0)").each(function(index, element) {
				   fila=$(this);
				   unidad=parseInt(fila.find("td").eq(2).find("input").val()); 
				   codigo=$.trim(fila.find("td").eq(3).html());
				   
				   if(codigo!="0"){
					   if(unidad>0){
						  sw=true;
					   }else{
						  sw=false;
						  swal('Oops!','Debe digitar el numero de unidades!','error'); //  	
						  return false;   
					   }
				   }else{
						  sw=false;
						  swal('Oops!','Debe cargar un producto!','error'); //  	
						  return false; 
				   }
				   
				 });//$("#tb_prod tr:gt(0)").each(function(index, element) {
			  }else{
					sw=true;  
					 $("#tb_prod tr:gt(0)").each(function(index, element) {
					   fila  =$(this);
					   codigo=$.trim(fila.find("td").eq(3).html());
					   if(codigo=="0"){
						  sw=false;
						  swal('Oops!','Debe cargar un producto!','error'); //  	
						  return false; 
					   }
					 });
			  }
		  }else{//if(lg_t>0){
			  sw=true;  
		  }
		  //
		  if(sw){
			  tb='<tr>'+
				   '<td><input type="text" class="InputG codigo items_inc "      onkeyup="BuscarProducto(this,event)" placeholder="Código"/></td>'+	
				   '<td><input  type="text" class="InputG descripcion items_inc"   readonly placeholder="Descripcion"  /></td>'+
				   '<td><input  type="text" class="InputG unidades items_inc"  '+disabled+'  placeholder=""  onkeypress="return vnumeros(event)" onkeyup="CrearItems('+swc+',event,1)"    /></td>'+
				   '<td style="display:none" >0</td>'+
				   '<td><button class="btn_general AddG" onclick="CrearItems('+swc+',event,0)" >ADD</button></td>'+
				   '<td><button class="btn_general DeleteG" onclick="EliminarItems(this)" >-</button></td>'+
				 '</tr>';
			  //**************************
			  $("#tb_prod").append(tb);	 
			  $(".codigo").focus(); 
		  }//if(sw){	  
  }//sw_ag

}
//
function seguimientoItems(id){
   
	       $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op        : "prod_items",
								 id        : id,
								 oficina   : oficina,
								 tipo      : tipo		 
					}),
					dataType : "json",
					async    : false,
					success  : function(data){
						
						if(data.length>0){
						  //
						  	tb='<table class="form tabla_r" width="100%">'+
							     '<tr>'+
								   '<thead>'+
								     '<th>ZONA</th>'+
									 '<th>DESCRIPCION ZONA</th>'+
									 '<th>PRODUCTOS</th>'+
									 '<th>CUOTAS</th>'+
									 '<th>VENDIDAS</th>'+
									 '<th>CUMPLIMIENTO</th>'+
									 '<th>INCENTIVOS</th>'+
									 '<th>VENTA</th>'+
								   '</thead>'+
								 '</tr>';
							
							var t_venta=0;
							var t_unds=0;
							for(var i=0;i<data.length;i++){
								d=data[i];
								cump=0;
								tb+='<tr>'+
								      '<td>'+d.zona+'</td>'+
									  '<td>'+d.descripcion_zona+'</td>'+
									  '<td>'+d.producto+'</td>'+
									  '<td>'+d.monto+'</td>'+
									  '<td>'+d.cantidad+'</td>'+
									  '<td>'+cump+'</td>'+
									  '<td></td>'+
									  '<td>'+formatNum(d.venta,'$')+'</td>'+
									'</tr>';
									
								  id_inc   =d.incentivos_id;
								  tipo_inc =d.tipo_incentivo;
								  c_pull   =d.cuota_pull;
								  c_und_pull =d.cuota_und_pull;
								  cuota_ind=d.cuota_ind;
								  det_inc  =d.det_inc;
								  premios_id=d.premios_id;
								  t_venta=t_venta+parseFloat(d.venta);
								  t_unds =t_unds +parseInt(d.cantidad);
								 
							}//for
							$("#tr_total_ventas").text(formatNum(t_venta,'$'));
							$("#tr_unds_vendidas").text(t_unds);
							$("#tr_cuota_pull").text(c_pull);
							$("#tr_cuota_und_pull").text(c_und_pull);
							
						    $("#Resultados").html(tb);
				            $("#Tabs").tabs({active: 2});
						   
						}else{//
							
						}
					}
		       }).always(function(data){
				   console.log(data);
			   });//$.ajax({ 
/*   			   
$.ajax({     
		url      : "../models/IncentivosMercadeo.php",
		global   : false,
		type     : "POST",
		data     : ({
					op    : "prod_items",
					id    : id, 
					}),
		dataType : "json",
		async    : false,
		success  : function(data){
			
			if(data.length>0){
				
				tb='<table class="form" cellpadding="4" cellspacing="0">';
				tb+='<tr>'+
				      '<thead>'+
					    '<th>ZONA</th>'+
						'<th>DESCRIPCION ZONA</th>'+
						'<th>PRODUCTO</th>'+
						'<th>CUOTA</th>'+
						'<th>VENDIDAS</th>'+
						'<th>VALOR VENTAS</th>'+
						'<th>CUMPLIMIENTO</th>'+
						'<th>INCENTIVO</th>'+
					  '</thead>'+
					 '</tr>';
				var venta =0;
				var t_unds=0;
				 for(var i=0;i<data.length;i++){
					 d=data[i];
					 cump=0;
					 venta=venta+parseFloat(d.venta);
					 tb+='<tr>'+
					       '<td>'+d.zona+'</td>'+
						   '<td>'+d.descripcion_zona+'</td>'+
						   '<td>'+d.producto+'</td>'+
						   '<td>'+d.monto+'</td>';
						  if(d.cantidad>0){
							 tb+='<td><b>'+d.cantidad+'</b></td>'; 
						  }else{
						    tb+='<td>'+d.cantidad+'</td>';
						  }
						
						tb+='<td>'+d.venta+'</td>'+
						    '<td>'+cump+'</td>'+
						   '<td></td>'+
						 '</tr>';
						id_inc   =d.incentivos_id;
						tipo_inc =d.tipo_incentivo;
						c_pull   =d.cuota_pull;
						c_und_pull =d.cuota_und_pull;
						cuota_ind=d.cuota_ind;
						det_inc  =d.det_inc;
						premios_id=d.premios_id;
						t_venta=t_venta+parseFloat(d.venta);
						t_unds =t_unds +parseInt(d.cantidad);
				 }//for
				 tb+='</table>';
				 $("#tr_total_ventas").text(formatNum(venta,'$'));
				 $("#tr_cuota_und_pull").text(t_unds);
				 $("#Resultados").html(tb);
			}
		}
});
*/	
}
 //
$(function(){
  ListarIncentivos();
  //
  CargarIncentivosc(1);
  $("#incentivo").trigger("change");
  //
  //
  $(".items_inc").click(function(){
	  $(this).focus(); 
	  $(this).select(); 
  });
  CargarPremios();
  $("#incentivo").change(function(){
	  $("#DetInc").show();
	  $("#premios").hide();
	   id=$(this).val().split("_");
	   tpv=id[1];
       idn=id[0];
	 switch ($.trim(tpv)){
		 case "P":
		    $("#DetInc").val("0");
		    $("#DetInc").attr("maxlength",3);
		 break;
		 case "P":
		    $("#DetInc").val("0");
		    $("#DetInc").attr("maxlength",3);
		 break;
		 case "V":
		    $("#DetInc").val("0");
		    $("#DetInc").attr("maxlength",50);
		 break;
		 case "PR":
		     $("#DetInc").val("0");
		     $("#premios").show();
			 $("#DetInc").hide();
		 break;
	 }
	 //
	 if(idn==5){
		 if($("#cuota_pull").is(":checked")){
			 //
			 $("#tr_und_cuotal_pull").show();
		 }
	 }else{
		    $("#und_cuotal_pull").val(0);
			$("#tr_und_cuotal_pull").hide();
	 }
  });
  //
  $("#cuota_pull").click(function(){
	  
	  $("#t_cuotas").show();
	  $("#tr_valor_cuota_pull").hide();
	  $("#tr_und_cuotal_pull").hide();
	  
	  if($(this).is(":checked")){
		
	    $("#tr_valor_cuota_pull").show();
		$("#valor_cuotal_pull").focus();
		$("#valor_cuotal_pull").select();
		id=$("#incentivo").val().split("_");
		id=id[0];
		if(id==5){
			 $("#tr_und_cuotal_pull").show();
		}
		
	  }else{

		$("#tr_valor_cuota_pull").hide();
		$("#valor_cuotal_pull").val("$0");
		if($("#incentivo").val()==5){
			$("#und_cuotal_pull").val(0);
			$("#tr_und_cuotal_pull").hide();
		}
		
	  }
	 
  });
  
  $("#cargar_csv").click(function(){
	  if($(this).is(":checked")){
		  $("#archivo").show();
	  }else{
		 $("#archivo").hide(); 
	  }
  });
  //
  $("#valor_cuotal_pull").focus(function(){
	 $(this).select(); 
  });
  //
  $("#Guardar").click(function(){
	//inserto el encabezado
	oficina        =$("#oficina_inc_prod").val();
			
	nombre_evento  =$.trim($("#TxtNombreEvento").val());
	fecha_inicio   =$("#FechaIni").val();
	fecha_fin      =$("#FechaFin").val();
	tipo_u         ='Z';
	cuota_pull     =$("#valor_cuotal_pull").val();
	cuota_pull_und =$("#und_cuotal_pull").val();
	estado         ='A';
	tipo_inc       =$("#titpo_inc_prod").val();
	incentivos_id  =$("#incentivo").val().split("_");
	incentivos_id  =incentivos_id[0];
	monto          =0;
	det_inc        =$("#DetInc").val();
	
	if($("#sin_cuota").is(":checked")){
		sin_cuota =1;
	}else{
			sin_cuota =0;
		}
				
	carga     ="n";
	premios_id=$("#premios").val();
	
	
	 $.ajax({     
				url      : "../models/IncentivosMercadeo.php",
				global   : false,
				type     : "POST",
				data     : ({
							op          :"Insertar",
							id          :$("#Id").val(),
							 /*ENCABEZADO*/
							nombre_evento :nombre_evento,
							oficina       :oficina,
							fecha_inicio  :fecha_inicio,
							fecha_fin     :fecha_fin,
							tipo_u        :tipo_u,
							estado        :estado,
							cuota_pull    :cuota_pull,
							cuota_pull_und:cuota_pull_und,
							tipo_inc      :tipo_inc,
							incentivos_id :incentivos_id,
						    sin_cuota     :sin_cuota,
							carga         :carga,
							det_inc       :det_inc,
							premios_id    :premios_id	 
					}),
					error: function(){

					},
					beforeSend: function(){
					  
					},
					
					dataType : "html",
					async    : false,
					success  : function(data){
						
						if(data>0){
							id_encabezado=data;
							arr_filas=new Array();
							//recorro la tabla para insertar el detalle
						   $(".tabla_zonas tr:gt(0)").each(function(index, element) {
								fila  = $(this);
                                lg    = ArrLab.length+2;
								//fila.find("td").eq(lg).append(ArrLab[].detalle);
								zona=fila.find("td").eq(0).html();
								
								if(zona!=undefined){
									tmp=new Array();
									for(var i=0;i<ArrLab.length;i++){
										d    =ArrLab[i];
										gr   =d.detalle;
										nom  =d.nombre;
										monto=unformatNum(fila.find("td").eq(i+2).find("input").val());
										
										tmp.push({
												   "zona" : zona,
												   "grupo": gr,
												   "monto": monto,
												   "nombre": nom
										});
										fila.find("td").eq(lg).append(gr+'   '+monto+'   '+zona +" </br>");
									}//for
									arr_filas.push(tmp);
								}//if(zona!=undefined){
								

							});//$(".tabla_zonas tr").each(function(index, element) {
							//inserto el detalle
							$.ajax({     
										url      : "../models/IncentivosMercadeo.php",
										global   : false,
										type     : "POST",
										data     : ({
													op             :"des_det",
													arr_filas      :arr_filas,
													id_encabezado  :id_encabezado,
													oficina        :oficina
											}),
											dataType : "html",
											async    : false,
											success  : function(data){
												
												
											}
								  });//$.ajax({  
								
						}else{
						  swal('Oops!','Error al insertar el encabezado '+data,'error'); // 
						}
					}
				  });

  });
   //
   $("#GuardarIncProd").click(function(){
	   
	   lg_tabla=$(".tb_prod").length;
	   //
	   if(lg_tabla>0){
		  //
		  oficina      =$("#oficina_inc_prod").val();
		  nombre_evento=$.trim($("#TxtNombreEvento").val());
		  fecha_inicio =$("#FechaIni").val();
		  fecha_fin    =$("#FechaFin").val();
		  tipo_u       ='Z';
		  cuota_pull   =$("#valor_cuotal_pull").val();
		  estado       ='A';
		  tipo_inc     =$("#titpo_inc_prod").val();
		  incentivos_id=$("#incentivo").val().split("_");
		  incentivos_id=incentivos_id[0];
		  monto        =0;
		  det_inc      =$("#DetInc").val();
		  //
		 if($("#sin_cuota").is(":checked")){
			sin_cuota    =1;
		 }else{
				sin_cuota    =0;
			  }		
		 carga      ="n";
		 premios_id =$("#premios").val();
							
		//**********************************
		$.ajax({     
				url      : "../models/IncentivosMercadeo.php",
				global   : false,
				type     : "POST",
				data     : ({
							  op          :"Insertar",
							  id          :$("#Id").val(),
							  /*ENCABEZADO*/
							  nombre_evento :nombre_evento,
							  oficina       :oficina,
							  fecha_inicio  :fecha_inicio,
							  fecha_fin     :fecha_fin,
							  tipo_u        :tipo_u,
							  estado        :estado,
							  cuota_pull    :cuota_pull,
							  tipo_inc      :tipo_inc,
							  incentivos_id :incentivos_id,
							  sin_cuota     :sin_cuota,
							  carga         :carga,
							  det_inc       :det_inc,
							  premios_id    :premios_id,
							  monto         :monto	,
							  cuota_pull_und:$("#und_cuotal_pull").val() 
							}),
				error: function(){},
				beforeSend: function(){},
				dataType : "html",
				async    : false,
				success  : function(data){
				
					if(data>0){
						 id_inc=data;
						 $(".tb_prod tr:gt(0)").each(function(index, element) {
						    //
							fila=$(this);
							cod =$.trim(fila.find("td").eq(3).html());
					
							if(cod!="0"){
								
						    	cant=$.trim(fila.find("td").eq(2).find("input").val());
								
								$.ajax({     
										url      : "../models/IncentivosMercadeo.php",
										global   : false,
										type     : "POST",
										data     : ({
													  op           :"i_det_prod",
													  id           :id_inc, 
													  cod          :cod,
													  oficina      :oficina,
													  monto        :cant
													 }),
										dataType : "html",
										async    : false,
										success  : function(data){}
									 });// $.ajax({
									//limpio los campos y consulto
									$("#span_tipo").text("");
									$("#span_cal").text(""); 
									$("#span_c_pull").text("");
									$("#span_c_ind").text("");
									$(".tb_prod").remove();
									$("#Encabezado2").show();
									$("#DivProductosUnidades").hide();
									//limpia el ancabezado
									limpiarEnc();
									//CONSULTA
									seguimientoItems(id_inc);
								
									$("#Tabs").tabs({active: 2});
							}  //if(cod!="0"){ 
							
				      }); //table   				
				}//data>0
				else{
						 alert("No se pudo insertar el incentivo");	
					}
			  }
			});//$.ajax({     

	   }else{
		   
	   }

});
  
  //
  $("#IniciarInc").click(function(){
	  sw=true;
	  inc   =$("#incentivo").val().split("_");
	  inc_id=inc[0];//id del incentivo
	  inc   =inc[1];
	  

	  //verifico el tipo de incentivos
	  tipo_inc=$("#titpo_inc_prod").val();
      //*****************************************************************
	   if($.trim($("#TxtNombreEvento").val())!=""){
		   //verifico si coloco el detalle del incentivo
		   //solo si el incentivo no es un obsequio
		    if(inc!="PR"){
				 if(parseInt($("#DetInc").val())==0 ||  isNaN($("#DetInc").val())){
				    //verifico que alla seleccionado cuota individual o cuota pull
					swal('Oops!','Debe indicar el detalle del incentivo','error'); // 
					sw=false;
					return false;
				 }
			}
			
			if(parseFloat($("#valor_cuotal_pull").val())==0 && $("#sin_cuota").is(":checked") ){
				swal('Oops!','Debe seleccionar un tipo de cuota','error'); //  
				sw=false;
				return false;
			}
		
	   }else{
		   swal('Oops!','Debe digitar la descripción del incentivo','error'); //
		   sw=false;
		   return false;    
	   }
	   
	   //verifico si selecciono cuota pull
	   if($("#cuota_pull").is(":checked")){
		  if(parseFloat($("#valor_cuotal_pull").val())==0){
			 	swal('Oops!','Por favor indique el valor de la Cuota pull','error'); //  
				sw=false;
				return false; 
		  }
	   }
	   //
	    if(!$("#cargar_csv").is(":checked")){
		  if(sw){
						
			 switch (parseInt($("#titpo_inc_prod").val())){
				case 1: //por montos y zonas
					    $("#DesGrupo").show();
						$("#Encabezado2").hide();
				 break;
				 case 2: //por zonas
				         //por unidades de productos
						  sw_a=false;
						 //vaalido que si selecciona incentivo:valor absoluto, debe escojer cuotas individuales
						
						 if(inc_id==3){
							 if($("#cuota").is(":checked")){
								sw_a=true;
							 }else{
								swal('Oops!','Debe seleccionar el tipo de cuota individual','error'); //  
								return false;  								 
							 }
						 }else{
							    sw_a=true;
						 }
						 
						 if(sw_a){
							 //VALIDACION PARA AGREGAR LA FILA
							 $("#span_cal").text($("#incentivo option[value='"+$("#incentivo").val()+"']").text().toUpperCase());
							 $("#span_c_pull").text($("#valor_cuotal_pull").val());
							 if($("#sin_cuota").is(":checked") ){
								 cuota="SIN CUOTA INDIVIUAL";
								 swc=0;
							 }else{
								 cuota="CUOTA INDIVIUAL";  
								 swc=1; 
							 }
							 //
							 $("#span_c_ind").text(cuota);
							  //GENERO EL GRI DE LOS PRODUCTOS 
							  $("#DivProductosUnidades").show();
							  $("#Encabezado2").hide();
							  switch (parseInt($("#titpo_inc_prod").val())){
										   case 1:
											  $("#span_tipo").text("Venta en valor".toUpperCase());
										   break;
										   case 2:
											  $("#span_tipo").text("producto por unidades".toUpperCase());
										   break;
										   case 3:
											  $("#span_tipo").text("Producto en valores".toUpperCase());
										   break;
							 }// switch (parseInt($("#titpo_inc_prod").val())){
							 CrearItems(swc,event,0); 
						 }//if(sw_a){

				 break;
				 
				 case 3:
				 break;
			 }//switch
		  }//sw
	   }else{
		   
	   }
	 
	 
	 
	 /*
	  //**********************************************************
	  //si es con archivo csv
	  if($("#cargar_csv").is(":checked")){
		  
		  if($.trim($("#TxtNombreEvento").val())!=""){
			     
				 inc=$("#incentivo").val().split("_");
				 inc=inc[1];
				 
			     if(inc!="PR"){
						
						 if(parseFloat($("#DetInc").val())>0){
							   //si tiene cuota pull verifico que la coloque
							   if($("#cuota_pull").is(":checked")){
								   
								     if(!parseFloat($("#valor_cuotal_pull").val())>0){
										 swal('Oops!','Debe indicar el valor de la cuota pull','error'); //  
										 sw=false;
										 return false;
									 }
							   }
							   
						 }else{
							swal('Oops!','Debe indicar el detalle del incentivo','error'); //  
							sw=false;
							return false;
						 }//if(parseFloat($("#DetInc").val())>0){

							
					}//if($("#incentivo").val()!="p"){
			  
			
			  if($("#archivo").val()==""){
				 swal('Oops!','Debe cargar un archivo CSV','error'); // 
				 sw=false;
				 return false;   
			  }
			  
			  if(sw){
							 
				 switch (parseInt($("#titpo_inc_prod").val())){
					 case 1: //por montos y zonas
						$("#DesGrupo").show();
						$("#Encabezado2").hide();
					  break;
					  case 2:
					  break;
					  case 3:
					  break;
				}//switch
				
			  }//if(sw){
			  
			  
			  
		  }else{
			  swal('Oops!','Debe digitar la descripción del incentivo','error'); // 
		  }
		  
	  }else{
		     //VALIDACIONES
			 sw=true;
			 if($.trim($("#TxtNombreEvento").val())!=""){
				 
				    inc=$("#incentivo").val().split("_");
				    inc=inc[1];
			
				    if(inc!="PR"){
						
						 if(parseFloat($("#DetInc").val())>0){
							   //si tiene cuota pull verifico que la coloque
							   if($("#cuota_pull").is(":checked")){
								   
								     if(!parseFloat($("#valor_cuotal_pull").val())>0){
										 swal('Oops!','Debe indicar el valor de la cuota pull','error'); //  
										 sw=false;
										 return false;
									 }
							   }
							   
						 }else{
							swal('Oops!','Debe indicar el detalle del incentivo','error'); //  
							sw=false;
							return false;
						 }

					}//incentivo
					
					if(sw){
						
					   switch (parseInt($("#titpo_inc_prod").val())){
								  case 1: //por montos y zonas
									 $("#DesGrupo").show();
									 $("#Encabezado2").hide();
								  break;
								  case 2:
								  break;
								  case 3:
								  break;
					  }//switch
					  
				   }//if(sw){
					
			 }else{
				 swal('Oops!','Debe digitar la descripción del incentivo','error'); //   
			 }
	  }*/
  });
  
  
  //
   $("#titpo_inc_prod").change(function(){
	  CargarIncentivosc($(this).val());
   });

   //
  $("#Tabs").tabs();
  //
  $("#guardar_csv").click(function(){
	if($("#archivo").val()!=""){
		
	$(".table_datos_csv tr:gt(0)").each(function(index, element) {
        fila=$(this);
		//datos encabezado
		nombre_evento =$("#TxtNombreEvento").val();
		oficina       =$("#SlcOficina").val();
		fecha_inicio  =$("#FechaIni").val();
		fecha_fin     =$("#FechaFin").val();
		tipo          =$("#Tipo").val();
		cuota_pull    =$("#TxtcuotaPull").val();
		cuota_pull_und=$("#und_cuotal_pull").val();
		estado        =$("#estado").val();
		//datos a enviar detalle
		codigo        =$.trim(fila.find("td").eq(0).html());// zona o codigo sap vendededor o televendedor

		nom_grupo     =$.trim(fila.find("td").eq(1).html());//nombre de la columna
		grupo_art     =$.trim(fila.find("td").eq(5).html());//grupo de articulos
		monto         =unformatNum($.trim(fila.find("td").eq(3).html()));
		list_grupos   =$.trim(fila.find("td").eq(5).html());
		//
		//alert(list_grupos);
		 $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op          :"Insertar",
								 id          :$("#Id").val(),
								 /*ENCABEZADO*/
								 nombre_evento :nombre_evento,
								 oficina       :oficina,
								 fecha_inicio  :fecha_inicio,
								 fecha_fin     :fecha_fin,
								 tipo          :tipo,
								 cuota_pull    :cuota_pull,
								 cuota_pull_und:cuota_pull_und,
								 estado        :estado,
								 /*DETALLE*/
								 codigo      :codigo,
								 nom_grupo   :nom_grupo,
								 grupo_art   :grupo_art,
								 monto       :monto	,
								 list_grupos :list_grupos	 
					}),
					error: function(){
                      $("#archivo").attr("disabled",false);
					  $("#guardar_csv").attr("disabled",false);
					},
					beforeSend: function(){
                     $("#archivo").attr("disabled",true);
					 $("#guardar_csv").attr("disabled",true);
					},
					
					dataType : "html",
					async    : false,
					success  : function(data){
						 
					
						 ids =data.split("-");
						 id_e=ids[0];
						 id_d=ids[1];
						if(id_e>0 && id_d>0){
						   	fila.css("background-color","#8BF361");
							fila.find("td").eq(4).html(id_d);
							$("#Id").val(id_e);
						}else{
						   fila.css("background-color","#F76C6E");
						   fila.find("td").eq(5).html(data);
						   fila.find("td").eq(5).css("display","block");
						   return false;
						}
					}
			 }).fail(function(data){
				console.log(data);
				$("#archivo").attr("disabled",false);
			    $("#guardar_csv").attr("disabled",false);
				return false; 
			 });
		});		
	}else{
		swal('Oops!','Debe cargar un archivo CSV','error'); //
	}
	

 });	
  //
  $("#Volver").click(function(){
	 Volver(); 
  });
  //
  $("#BtnCrearEvento").click(function(){
     if($("#csv").is(":checked")){
		 metodo="c";
	 }else{
		 metodo="m";
	 }
	 //verifico el tipo de metodo de insercion de datos
	 if(metodo=="m"){
		 $("#Encabezado").hide();
		 $("#DesGrupo").show(); 
		 $("#total_tab").text($("#numero_l").val());
		 $("#TxtNombre").val("");
		 $("#TxtGrupoArt").val("");
	 }else{
		 $("#Encabezado").hide();
		 $("#seguimiento_csv").show();
	 }
	 
  });
  

  
  $("#Atras").click(function(){
	 $("#Encabezado2").show();
	 $("#DesGrupo").hide(); 
	 $("#seguimiento").html("");
	 $("#seguimiento").hide();
	 $("#total_tab").text("0");
	 ArrLab=[];
	 $("#TabListGrupos tr").remove();	  
  });
  //
  if($("#cuota").is(":checked")){
	 $("#cargar_csv").attr("disabled",false); 
  }else{
	 $("#cargar_csv").attr("disabled",true);
  }
  $("input[name='maneja_cuota']").click(function(){
	  
	  if($(this).val()=="s"){
		  $("#cargar_csv").attr("disabled",false); 
	  }else{
		$("#cargar_csv").attr("disabled",true);  
	  }
  });
  
  //**********************************
   //
    $("#Confirmar").click(function(){
		filas=$("#TabListGrupos tr").length;
	    
		if(filas>0){
			//verifico el tipo de incentivo
			if($("#sin_cuota").is(":checked")){
				//si confirma queda guarado
				//debe pasar añ seguimiento
				oficina      =$("#oficina_inc_prod").val();
			
				nombre_evento=$.trim($("#TxtNombreEvento").val());
				fecha_inicio =$("#FechaIni").val();
				fecha_fin    =$("#FechaFin").val();
				tipo_u       ='Z';
				cuota_pull   =$("#valor_cuotal_pull").val();
				cuota_pull_und=$("#und_cuotal_pull").val();
				estado       ='A';
				tipo_inc     =$("#titpo_inc_prod").val();
				incentivos_id=$("#incentivo").val().split("_");
				incentivos_id=incentivos_id[0];
				monto        =0;
				det_inc      =$("#DetInc").val();
				if($("#sin_cuota").is(":checked")){
					sin_cuota    =1;
				}else{
					sin_cuota    =0;
				}
				
				carga="n";
				premios_id=$("#premios").val();
				
			  $.ajax({     
					url      : "../models/IncentivosMercadeo.php",
					global   : false,
					type     : "POST",
					data     : ({
								 op          :"Insertar",
								 id          :$("#Id").val(),
								 /*ENCABEZADO*/
								 nombre_evento :nombre_evento,
								 oficina       :oficina,
								 fecha_inicio  :fecha_inicio,
								 fecha_fin     :fecha_fin,
								 tipo_u        :tipo_u,
								 estado        :estado,
								 cuota_pull    :cuota_pull,
								 cuota_pull_und:cuota_pull_und,
								 tipo_inc      :tipo_inc,
								 incentivos_id :incentivos_id,
								 sin_cuota     :sin_cuota,
								 carga         :carga,
								 det_inc       :det_inc,
								 premios_id    :premios_id	 
					}),
					error: function(){

					},
					beforeSend: function(){

					},
					
					dataType : "html",
					async    : false,
					success  : function(data){
						id_inc=data;
					
						if(id_inc>0){
							
						     $.ajax({     
									  url      : "../models/IncentivosMercadeo.php",
									  global   : false,
									  type     : "POST",
									  data     : ({
													op           :"i_det",
													id           :id_inc, 
												    ArrLab       :ArrLab,
													oficina      :oficina,
													monto        :monto,
													material     :0
									   }),
									  dataType : "html",
									  async    : false,
									  success  : function(data){
										
									 }
								 
                                 });// $.ajax({ 
								 $("#Tabs").tabs({active: 2});
								 
								 $("#Encabezado2").show();
								 $("#DesGrupo").hide(); 
								 $("#total_tab").text("0");
								 ArrLab=[];
								 $("#TabListGrupos tr").remove();	
						         //alert("id_inc="+id_inc+'  oficina= '+oficina+'  tipo_inc= '+tipo_inc);
								 MostrarSeguimiento(id_inc,'Z',oficina,tipo_inc);
								 LimpiarIncentivos();  
						         
						}else{
							alert("Error al insertar el encabezado \n"+data);
						}
					}
				  });
				
				
			}else{
				alert("va entrar a confirmar");
				Confirmar();
			}
		   	
		}else{
		  	 alert("Debe cargar los grupos de articulos");
		}
		
	});
   //
   $("#AddGroup").click(function(){
	cont=0;
	/*if(parseInt($("#lab_creados").text())<parseInt($("#total_tab").text())){*/
		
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
		    
/*
	}else{
	   alert("Ya se agregaron todos los laboratorios");	
	}*/
	
	
});

//
$("#oficina_inc_prod").change(function(){
	$("#OficinaIndProd").val($(this).val());
});
//
$("#OficinaIndProd").change(function(){
	$("#oficina_inc_prod").val($(this).val());
});

//
  ///********************************************* 
$("#csv_inc_prod").change(function(e){
   // valida la extencion
	   var ext = $(this).val().split(".").pop().toLowerCase();
           
		if($.inArray(ext,["csv"]) == -1) {
			alert('Solo se permiten archivos CSV');
			$(this).val('');
			return false;
		}
});

//

$("#archivo").change(function(e) {
	var ext = $("#archivo").val().split(".").pop().toLowerCase();

	if($.inArray(ext,["csv"]) == -1) {
		alert('Solo se permiten archivos CSV');
		$("#archivo").val('');
		return false;
	}
	//
	tipo=$("#tipoInc").val();
	//
	
	
	//VERIFICO EL TIPO DE USUARIO
	switch ($.trim($("#Tipo").val())){
		case "Z":
		   tp_des=" DESCRIPCION ZONA";
		   tp_cod=" ZONA";
		break;
		case "V":
		   tp_des=" VENDEDOR";
		   tp_cod=" CODIGO SAP";
		break;
		case "T":
		   tp_des=" TELEVENDEDOR";
		   tp_cod=" CODIGO SAP";
		break;
	}
	
if (e.target.files != undefined) {
	var reader = new FileReader();
	var tipo   =$("#Tipo").val();
	reader.onload = function(e) {
	var csvval= e.target.result.split("\n");
	var tabla = "<table border='0' width='585' align='center' class='form table_datos_csv'>"+
					  "<thead>"+
						  "<tr>"+
						   "<th>"+tp_cod+"</th>"+
						   "<th>NOMBRE GRUPO</th>"+
						   "<th>GRUPOS</th>"+
						   "<th>MONTO</th>"+
						   "<th></th>"+
						 "</tr>"+
					 "</thead>"+
				 "<tbody>";
	
	 num_grupo=0;
	 des_nom_g=""; 
	 option_s="";
	 cont_g  =0;
	 cont_long_arc=1;
	 array_grupos ="";
	 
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
				
				//verifica los grupos 
				if(num_grupo!=col[3]){
					num_grupo=col[3];
					option_s+='<option value="">'+nombre_grupo+'</option>';
					cont_g   =cont_g+1;
				}//if(num_grupo!=col[5]){
					
				//solo agrega las filas que tienen las 6 columnas
				if(col.length==5){
					
					var cont_long_arc=cont_long_arc+1;
					
					tabla+="<tr class='tp_g"+col[3]+"'>"+
							 "<td>"+VerificarCodigo(col[0],tipo)+"</td>"+/*0   CODIGO : CODIGO SAP O ZONA VENTA*/ 
							 "<td>"+nombre_grupo+"</td>"+/*1 NOMBRE DEL GRUPO DE GURPOS DE ARTICULOS*/
							 "<td>"+col[3]+"</td>"+/*2*/
							 "<td>"+unformatNum(col[2])+"</td>"+/*3*/
							 "<td style='display:none'>0</td>"+/*4*/
							 "<td style='display:none'>"+col[4]+"</td>"+/*5*/
							 "<td style='display:none'></td>"+/*6*/
					      "</tr>"; 
						
				}//if(col.length==7)
				else{
				     alert("las columnas de la fila "+i+" no estan completas por favor revise \n  FILA:"+col[0]+","+col[1]+","+col[2]+","+col[3]+","+col[4]+","+col[5]+"...");
					 return false;	
				}
			}//
		}//FOR	
		
		 
	 }else{
		swal('Oops!','El archivo CSV debe contener 5 columnas','error'); // 
	 }
	
     if(csvval.length==cont_long_arc){
		$("#grupos_cargados").html(option_s);
		$("#grupos_csv_select").html(cont_g);
		tabla +="</tbody>"+
				"</table>";
		$("#decode_csv").html(tabla);		 
	 }else{
		  
	 }

	}
	reader.readAsText(e.target.files.item(0));
	 $("#alerta_info").show();
	}
   return false;

});

 //************************************
  //*********************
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
  
  //***********************
  	$('#FechaIni,#FechaFin').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy-mm-dd',
		 width:100,
		 heigth:100});
     $("#FechaIni,#FechaFin").datepicker('setDate', new Date());
	 
	
  //************
  CargarOficina();	
  cargarGrupoArticulos();
});