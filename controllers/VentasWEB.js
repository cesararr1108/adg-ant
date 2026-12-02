	function CargarDate(){
	
	 $.ajax({     
		  url      : "../models/Presupuesto.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"l_date"}),
		  dataType : "html",
		  async    : false,
		  success  : function(data)
			{
			   if(data!=""){
				   datos=data.split("%&");
				   max_a=parseInt(datos[1]);
		           max_m=parseInt(datos[0]);
		
				   for(var i=max_a;i>=2008 ;i--){
	
					   $("#ano").append('<option value="'+i+'">'+i+'</option>');
				   }
				  for(var j=1;j<=12;j++){
					 
					if(j==max_m){
						$("#meses").append('<option value="'+j+'" selected>'+ObtenerMes(j)+' (Actual)</option>');
					}else{
						$("#meses").append('<option value="'+j+'">'+ObtenerMes(j)+'</option>');
					}
					
					
				  }
				   
			   }
			}
		});
	
}
//
function cargarOficina(){
  $("#Slc_oficina").html("");	
  	if($("#Slc_organizacion").val()==0){
		 op2= '<option value="0"   >Todas las oficinas</option>'+
		      '<option value="1100">Montería</option>'+
			  '<option value="1200">Cartagena</option>'+
		      '<option value="2100">Medellín</option>'+
		      '<option value="2200">Bogotá</option>'+
			  '<option value="2400">Barranquilla</option>'+
			  '<option value="2300">Cali</option>';
	}else{
		     if($("#Slc_organizacion").val()==1000){
				 
				  op2='<option value="0">Todas</option>'+
				      '<option value="1100">Montería</option>'+
					  '<option value="1200">Cartagena</option>';
			  }else{
				      op2 ='<option value="0">Todas</option>'+
					       '<option value="2100">Medellín</option>'+
						   '<option value="2200">Bogotá</option>'+
						   '<option value="2400">Barraquilla</option>'+
				           '<option value="2300">Cali</option>';
			  }
	}

   $("#Slc_oficina").append(op2);
   
}


function cargarOrganizaciones(){
	
 $("#Slc_organizacion").html("");
    
  if($("#TxtRolId").val()==1){
	 //
	 sl1="";
	 sl2="";
	 if($("#Organizacion").val()==1000){
		 sl1="selected";
	 }else{
		 sl2="selected"; 
	 }
	 op1='<option value="0">CM/ROMA</option>'+
	     '<option value="1000" class="'+sl1+'">CM</option>'+
	     '<option value="2000" class="'+sl2+'">ROMA</option>';
	 
 }else{
		 if($("#Organizacion").val()==1000){
			 op1='<option value="1000" selected>CM</option>';
		 }else{
			 op1='<option value="2000" selected>ROMA</option>';
		 }
		 // si es 11 o 13
		 if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13){
			 $("#cop_sap_usu").val($("#TxtCodSap").val());
		 }
     }
	 $("#Slc_organizacion").append(op1);
	 cargarOficina();	
 	
}
//
//
$(document).ready(function(e) {
	
	$("#fechai,#fechaf").datepicker({
		changeMonth: true,
		changeYear: true,
		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		dateFormat: 'yymmdd',
		width:100,
		heigth:100
});
	
//
$("#Slc_organizacion").change(function(){
   cargarOficina();
});
//autocompletable
$('#TxtVendedor').autocomplete({
			   source : function(request,response) {
			   $.ajax({
						type    : "POST",
						encoding: "UTF-8",
						url     : "../models/VentasVend.php",
						dataType: "json",
						data: {
							op    : "AUTO_VEN",
							term  : request.term
						},
						success: function(data){response(data);}
					}).always(function(data){
					  console.log(data);
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				$("#TxtVendedor").val(ui.item.RAZON_COMERCIAL);
				$("#cop_sap_ven").val(ui.item.CODIGO_SAP);
			}
 });


$("#regresar").click(function(){
	$("#tb_opciones").show();
	$("#tb_rpto").hide();
    $("#tb_opciones tr").removeClass("show_items");
	$("#result").html("");
	$("#result").hide();
});
//
$("#tb_opciones tr:not(.titulos)").click(function(){
		id=$(this).attr("id");
		$("#op").val(id);
		$("#tb_opciones tr").removeClass("show_items");
		$(this).addClass("show_items");
		$("#tb_opciones").hide();
		$("#tb_rpto").show();
		$("#Span_tp_rpte").text($(this).text());
		$("#result").html("");
		$("#result").show();
		//alert(id);
		//limpiar();
		switch ($.trim((id)) ){
		    
		}
	});
	
   CargarDate() ;
   cargarOrganizaciones();
});
 
function Consultar(){
	if($("#op").val()=='r2'){
		r2();
	}
	else
	{
		$.ajax({
			type: "POST",
			encoding:"UTF-8",
			url: "../models/Ventasweb.php",
			dataType: "json",
			error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR);
			},
			beforeSend: function(){
			  $("#result").html('<div class="alert alert-info" role="alert">'+
										  '<span class="glyphicon glyphicon-search" aria-hidden="true"></span>'+
										  ' Consultando...'+
								   '</div>');
			},
			data: {
				op   		: $("#op").val(), 
				org  		: $("#Slc_organizacion").val(),
				oficina  	: $("#Slc_oficina").val(),
 				fechai  	: $("#fechai").val(),
				fechaf  	: $("#fechaf").val(),
				tipo  	    : $("#tipo").val()  
			},
			async:true,
			success: function(data){  console.log(data)
			   var suma_valor = 0; 
			  if(data!='' && data!=null){ 
				 var detalle = '';
				 for(var i=0; i<=data.length-1; i++){
					  
					  detalle +='<tr>'+
							   '<td>'+data[i].NUMERO_PEDIDO +'</td>'+
							   '<td>'+data[i].NUMERO_FACTURA+'</td>'+
							   '<td>'+data[i].FECHA+'</td>'+
							   '<td>'+data[i].nombre+'</td>'+
							   '<td>'+data[i].CODIGO_SAP+'</td>'+
							   '<td>'+data[i].CODIGO_MATERIAL+'</td>'+
							   '<td>'+data[i].DESCRIPCION+'</td>'+
							   '<td>'+data[i].CANTIDAD+'</td>'+
							   '<td>'+formatNum(data[i].VALOR_UNITARIO)+'</td>'+
 							   '<td>'+formatNum(data[i].total,'$')  +'</td>'+
							   '<td>'+data[i].USUARIO+'</td>'+
							   '<td>'+data[i].DPTO+'</td>'+
							   '<td>'+data[i].OFICINA_VENTAS+'</td>'+
							   '<td>'+data[i].CLASE+'</td>'+
							   '<td>'+data[i].ZONA_VENTAS+'</td>'+
							   '<td>'+data[i].ZONA_DESCRIPCION+'</td>'+
							   '<td>'+data[i].GRUPO1+'</td>'+
							  '</tr>';	
					   suma_valor += parseFloat(data[i].total);
				 }
				  var tabla1 ='<table id="tabla_resultado" class="form" align="center" width="100%">'+
									   '<thead>'+
									   '<tr>'+
									   '<th>PEDIDO</th>'+
									   '<th>FACTURA</th>'+
									   '<th>FECHA F</th>'+
										'<th>RAZON COMERCIAL</th>'+
									   '<th>COD SAP</th>'+
										'<th>CODIGO MA</th>'+
										'<th>DESCRIPCION</th>'+
										'<th>CANTIDAD</th>'+
										'<th>VUNIT</th>'+
										'<th>VALOR</th>'+
										'<th>USUARIO</th>'+
										'<th>DPTO</th>'+
										'<th>OFICINA</th>'+
										'<th>TIPO</th>'+
										'<th>ZONA</th>'+
										'<th>ZONA</th>'+
										'<th>GRUPO</th>'+
									   '</tr>'+
									  '</thead>'+
									  '<tbody>'+ 
										detalle+
									  '</tbody>'+
									  '<tfooter>'+
									  '<tr>'+
									  '<th></th>'+
									  '<th></th>'+
									  '<th></th>'+
									   '<th></th>'+
									   '<th>'+formatNum(suma_valor,'$')+'</th>'+
									   '<th></th>'+
									   '<th></th>'+
									   '<th></th>'+
									   '<th></th>'+
									  '</tr>'+
									 '</tfooter>'+
									  '</table>';
									  
			
				 $("#result").html(tabla1);
			  }else{
				 $("#result").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+
								   '</div>');
			  }
			
					  
			}
		}) 
	}
   	
 
 }
 function sortJSON(data, key, orden) {
    return data.sort(function (a, b) {
        var x = a[key],
        y = b[key];

        if (orden === 'asc') {
            return ((x < y) ? -1 : ((x > y) ? 1 : 0));
        }

        if (orden === 'desc') {
            return ((x > y) ? -1 : ((x < y) ? 1 : 0));
        }
    });
}

function CalcularClasificacion(valor){
	cl="";
	if(valor>=0 && valor<=30){
		cl="AA";
	}
	if(valor>=30.1 && valor<=50){
		cl="A";
	}
	if(valor>=50.1 && valor<=80){
		cl="B";
	}
	if(valor>=80.1 && valor<=100){
		cl="C";
	}
	return cl;
}

function r2(){
	
	var mes       = $("#meses").val();
	var anio      = $("#ano").val();
	var zona      = $("#txtZonas").val();
	var Oficina   = $("#Slc_oficina").val();	
	var Filtro    = $("#FiltroFechas").val();
	var fhIni     = $("#fechai").val();
	var fhFin     = $("#fechaf").val();

   $.ajax({     
			url      : "../models/Ventasweb.php",
			global   : false,
			type     : "POST",
			data     : ({op:"r2" ,
				fechai:fechai,
				fechai:fechai, 
						 oficina:Oficina,
						 clase:$("#tipo").val() 
					   }),
			dataType : "json",
			beforeSend: function(){
			  // LoadImg('CONSULTANDO INFORMACIÓN...');
				 $("#result").html(`<div class="alert alert-info">Consultar...</div>`);
			},
			async    : true,
			success  : function(data){ //UnloadImg();
				console.log(data);
				 $("#result").html("");
				
				  sortJSON(data,'prom_venta_3mes','desc');				
				   if(data.length>0){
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
					   for(var i=0;i<data.length;i++){
						   
						   d = data[i];
						   if(d.valor_presupuesto>0){
							   pcj=(d.ejecutado*100)/parseFloat(d.valor_presupuesto);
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
						   tb+='<tr>'+
								 '<td  style="display:none;">'+d.n_filas+'</td>'+ /*0*/
								 '<td>'+d.codigo_sap_cliente+'</td>'+/*1*/
								 '<td>'+d.nit+'</td>'+/*2*/
								 '<td>'+d.nombres+'</td>'+/*3*/
								 '<td>'+d.razon_comercial+'</td>'+/*4*/
								 '<td>'+d.departamento+'</td>'+/*5*/
								 '<td>'+d.ciudad+'</td>'+/*6*/
								 '<td  style="display:none;">'+formatNum(d.valor_presupuesto,'$')+'</td>'+/*7*/
								 '<td>'+formatNum(d.ejecutado,'$')+'</td>'+/*8*/
								 '<td style="display:none;">'+pcj+'%</td>'+/*9*/
								 '<td style="display:none;">'+formatNum(d.presupuesto_cartera,'$')+'</td>'+/*10*/
								 '<td style="display:none;">'+formatNum(d.recaudo,'$')+'</td>'+/*11*/
								 '<td style="display:none;">'+d.vis_vendedor+'</td>'+/*12*/
								 '<td  style="display:none;">'+d.vis_televendedor+'</td>'+/*13*/
								 '<td></td>'+/*14*/
								 '<td>'+d.vendedor+'</td>'+/*15*/
								 '<td>'+d.televendedor+'</td>'+/*16*/
								 '<td>'+formatNum(d.prom_venta_3mes,'$')+'</td>'+/*17*/
								 '<td>'+formatNum(d.prom_venta_6mes,'$')+'</td>'+/*18*/
								 '<td>'+d.oficina_ventas+'</td>'+/*19*/
								 '<td>'+variacion+'</td>'+/*20*/
								 '<td></td>'+/*21*/
								 '<td></td>'+/*22*/
								 '<td></td>'+/*23*/
								'</tr>';
								//paginas_total=d.total_reg;
								s_total_pre    = s_total_pre + parseFloat(d.valor_presupuesto);
								s_total_eje    = s_total_eje + parseFloat(d.ejecutado);
								s_total_v      = s_total_v   + parseInt(d.vis_vendedor);
								s_total_t      = s_total_t   + parseInt(d.vis_televendedor);
								sum_prom_vta_3 = sum_prom_vta_3 + parseFloat(d.prom_venta_3mes); 
								sum_prom_vta_6 = sum_prom_vta_6 + parseFloat(d.prom_venta_6mes); 
								t_total_pre    = 0;
								t_total_eje    = 0;
								t_total_t      = 0;
								t_total_v      = 0;
								total_presupuesto_cartera=total_presupuesto_cartera+parseFloat(d.presupuesto_cartera);
								total_recaudo=total_recaudo+parseFloat(d.recaudo);
								  
						  }// for
				
						  if(s_total_pre>0){
							 s_total_pcj=((s_total_eje*100)/s_total_pre);
							 s_total_pcj=Math.round(s_total_pcj*100)/100;
						   
						  }
						  table='<table width="100%" class="form tdPresupuesto" id="tdPresupuesto">'+
								   '<thead>'+
									 '<tr>'+
										'<th  style="display:none;">#</th>'+
										'<th>Codigo Sap</th>'+
										'<th>Nit</th>'+
										'<th>Cliente</th>'+
										'<th>Razón social</th>'+
										'<th>Departamento</th>'+
										'<th>Cuidad</th>'+
										'<th  style="display:none;">Proyectado</th>'+
										'<th>Ejecutado</th>'+
										'<th  style="display:none;">% Cump.</th>'+
										'<th  style="display:none;">Presupuesto Cartera</th>'+
										  '<th  style="display:none;">Recaudo</th>'+
										'<th  style="display:none;">V. Programada</th>'+
										'<th  style="display:none;">T. Programada</th>'+
										'<th>Tipo</th>'+/*14*/
										'<th>Vendedor</th>'+
										'<th>Televendedor</th>'+
										
										'<th>'+formatNum(total_trimestre,'$')+'<br>Prom vta 3 meses</th>'+/*17*/
										'<th>Prom vta 6 meses</th>'+/*18*/
										'<th>Oficina</th>'+
										'<th>Oficina</th>'+
										'<th>Variacion vs promedio</th>'+
										'<th>Part</th>'+/*21*/
										'<th>Acomulado Part</th>'+/*22*/
										'<th>Tipo</th>'+/*23*/							  
									   '</tr>'+
									  '</thead>'+
									  '<tbody>'+tb+'</tbody>'+
									  '<thead>'+ 
										  '<tr>'+
											'<th colspan="8" align="right">Total</th>'+
											'<th>'+formatNum(s_total_pre,'$')+'</th>'+
											'<th>'+formatNum(s_total_eje,'$')+'</th>'+
											'<th>'+s_total_pcj+'%</th>'+
											'<th>'+formatNum(total_presupuesto_cartera,'$')+'</th>'+
											'<th>'+formatNum(total_recaudo,'$')+'</th>'+
											'<th>'+s_total_v+'</th>'+
											'<th>'+s_total_t+'</th>'+
											'<th colspan="2">&nbsp;</th>'+
											'<th>'+formatNum(total_trimestre,'$')+'</th>'+
											'<th>'+formatNum(sum_prom_vta_6,'$')+'</th>'+
											'<th colspan="5"></th>'+
										   '</tr>'+
										'</thead>';
									  
						  if(t_total_pre>0){
							 t_total_pcj = 0;
						  }
  
					   $("#result").html(table);
					  
					   $("#result").tableExport({
								formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
								position: 'botton',  // Posicion que se muestran los botones puedes ser: (top, bottom)
								bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
								fileName: "Ventas Web",    //Nombre del archivo 
							}); 
					
					   suma_part=0;
					   ArrayCla=new Array();
					   ac_AA=0;
					   ac_A=0;
					   ac_B=0;
					   ac_C=0;
					   $(".tdPresupuesto tr:gt(0)").each(function(index, element) {
						   
						  vlr_tri=unformatNum($(this).find("td").eq(17).html());
						  vlr_tri=parseFloat(vlr_tri);
  
						   participacion =Math.round(   ((vlr_tri/total_trimestre)*100) *100)/100;
						   $(this).find("td").eq(21).html(participacion+'%');
						   suma_part=suma_part+parseFloat(participacion);
						   suma_part=Math.round((suma_part*100)/100);
						   $(this).find("td").eq(22).html(suma_part);
						   Cla=CalcularClasificacion(suma_part);
						   $(this).find("td").eq(23).html(Cla);
						   $(this).find("td").eq(14).html(Cla);
							  /*if($("#Clasificaciones").val()!='-'){
								  //selecciono una clasificacion
							  
								  if(Cla==$("#Clasificaciones").val()){
									  $(this).show();
								  }else{
									  $(this).hide();	
								  }
							  }
							  if(Cla=="AA"){ac_AA=ac_AA+1;}
							  if(Cla=="A"){ac_A=ac_A+1;}
							  if(Cla=="B"){ac_B=ac_B+1;}
							  if(Cla=="C"){ac_C=ac_C+1;}*/
							  
					   });
	
					   $("#Clasificaciones option").each(function(index, element) {
							 txt=$.trim($(this).text());
						  
							  if(txt=="AA"){txt=txt+'('+ac_AA+')';}
							  if(txt=="A"){txt=txt+'('+ac_A+')';}
							  if(txt=="B"){txt=txt+'('+ac_B+')';}
							  if(txt=="C"){txt=txt+'('+ac_C+')';}
							  $(this).text(txt);
					  });
					  
			  
				   }else{
						  swal("Alerta", "No se encontraron registros!", "error");   	
						  $("#result").html("");
						  //$("#Paginacion").html(""); 
				   }
			  }
		 }).fail(function(data){
			 console.log(data);
			
		 });
  }
  

$(function(){
	$("#exportar").click(function(){
		Exportar('result');
	})
})