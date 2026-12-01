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
		      '<option value="2200">Bogotá</option>';
	}else{
		     if($("#Slc_organizacion").val()==1000){
				 
				  op2='<option value="0"   >Montería/Cartagena</option>'+
				      '<option value="1100">Montería</option>'+
					  '<option value="1200">Cartagena</option>';
			  }else{
				      op2 ='<option value="0"   >Medellín/Bogotá</option>'+
					       '<option value="2100">Medellín</option>'+
						   '<option value="2200">Bogotá</option>';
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
function CargarData(rp){

  //entradas
  cop_sap_cli=$("#cop_sap_cli").val();
  cop_sap_ven=$("#cop_sap_ven").val();
  cop_sap_lab=$("#cop_sap_lab").val();
  //fechas
  ano=$("#ano").val();
  mes=$("#meses").val();
  //oficina
  oficina=$("#Slc_oficina").val();
  //organizacion
  org=$("#Slc_organizacion").val();
    $.ajax({
				url: "../models/VentasVend.php",
				global: false,
				type: "POST",
				data : ({ op: rp,
				          cop_sap_cli:cop_sap_cli,
						  cop_sap_ven:cop_sap_ven,
						  cop_sap_lab:cop_sap_lab,
						  ano        :ano,
						  mes        :mes,
						  oficina    :oficina,
						  org        :org	  
				}),
				dataType: "json",
				async:false,
				success: function(data){
					
					 if(data.length>0){
						 
						 switch (rp){
							 case "r1":
							       tb='<table class="form" width="100%"  align="center"> '+
										  '<thead>'+
											   '<tr>'+
												  '<th>Organización</th>'+
												  '<th>Año</th>'+
												  '<th>Mes</th>'+
												  '<th>Nit</th>'+
												  '<th>Razón comercial</th>'+
												  '<th>Cliente</th>'+
												  '<th>Cod. sap. Vendedor</th>'+
												  '<th>Vendedor</th>'+
												  '<th>Facturado</th>'+
												 '</tr>'+
										 '</thead>';
									 tb+='<tbody>';
									 total=0;
									 for(var i=0;i<data.length;i++){
										 d=data[i];
										 tb+='<tr>'+
												   '<td>'+d.organizacion_ventas+'</td>'+
												   /*'<td>'+d.oficina_ventas+'</td>'+*/
												   '<td>'+d.ano+'</td>'+
												   '<td>'+d.mes+'</td>'+
												   '<td>'+d.nit+'</td>'+
												   '<td>'+d.razon_comercial+'</td>'+
												   '<td>'+d.cliente+'</td>'+
												   '<td>'+d.cop_sap_ven+'</td>'+
												   '<td>'+d.vendedor+'</td>'+
												   '<td>'+formatNum(d.facturado,'$')+'</td>'+
											 '</tr>';
											 total=total+parseFloat(d.facturado);
									 }//fortb
									 tb+='<tr><thead>'+
											 '<th colspan="8" align="right">Total</th>'+
											 '<th align="left">'+formatNum(total,'$')+'</th>'+
										 '</thead></tr>';
									 tb+='</tbody>';
									 tb+='</table>';
									 $("#result").html(tb);
							 break;
							 case "r2":
							 
							         tb='<table class="form" width="100%" align="center"> '+
										  '<thead>'+
											   '<tr>'+
												  '<th>Organización</th>'+
												  '<th>Año</th>'+
												  '<th>Mes</th>'+
												  '<th>Nit</th>'+
												  '<th>Proveedor</th>'+
												  '<th>Cod. sap. Pro</th>'+
												 
												  '<th>Facturado</th>'+
												 '</tr>'+
										 '</thead>';
									 tb+='<tbody>';
									 total=0;
									 for(var i=0;i<data.length;i++){
										 d=data[i];
										 tb+='<tr>'+
												   '<td>'+d.organizacion_ventas+'</td>'+
												   '<td>'+d.ano+'</td>'+
												   '<td>'+d.mes+'</td>'+
												   '<td>'+d.nit+'</td>'+
												   '<td>'+d.lab+'</td>'+
												   '<td>'+d.cop_sap_pro+'</td>'+
												 
												   '<td>'+formatNum(d.facturado,'$')+'</td>'+
											 '</tr>';
											 total=total+parseFloat(d.facturado);
									 }//fortb
									 tb+='<tr><thead>'+
											 '<th colspan="8" align="right">Total</th>'+
											 '<th align="left">'+formatNum(total,'$')+'</th>'+
										 '</thead></tr>';
									 tb+='</tbody>';
									 tb+='</table>';
									 $("#result").html(tb);
							 break;
							 case "r3":
							              tb='<table class="form" width="100%" align="center"> '+
											  '<thead>'+
												   '<tr>'+
													  '<th>Organización</th>'+
													  '<th>Año</th>'+
													  '<th>Mes</th>'+
													  '<th>Nit</th>'+
													  '<th>Proveedor</th>'+
													  '<th>Cod. sap. Pro</th>'+	
													  '<th>Vendedor</th>'+												 
													  '<th>Facturado</th>'+
													 '</tr>'+
											 '</thead>';
										 tb+='<tbody>';
										 total=0;
										 for(var i=0;i<data.length;i++){
											 d=data[i];
											 tb+='<tr>'+
													   '<td>'+d.organizacion_ventas+'</td>'+
													   '<td>'+d.ano+'</td>'+
													   '<td>'+d.mes+'</td>'+
													   '<td>'+d.nit+'</td>'+
													   '<td>'+d.lab+'</td>'+
													   '<td>'+d.cop_sap_pro+'</td>'+
													   '<td>'+d.vendedor+'</td>'+
													   '<td>'+formatNum(d.facturado,'$')+'</td>'+
												 '</tr>';
												 total=total+parseFloat(d.facturado);
										 }//fortb
										 tb+='<tr><thead>'+
												 '<th colspan="8" align="right">Total</th>'+
												 '<th align="left">'+formatNum(total,'$')+'</th>'+
											 '</thead></tr>';
										 tb+='</tbody>';
										 tb+='</table>';
										 $("#result").html(tb);
							 break;
						 }
					    
					 }else{
						 $("#result").html("<h3>No se encontraron resultados!</h3>");
					 }
				}
	     }).fail(function(data){
			 console.log(data);
		 }).always(function(data){
		    console.log(data);
		 });
  
  	
}



//
$(document).ready(function(e) {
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

//

$("#BtnConsultar").click(function(){
	rp="";
	$("#tb_opciones tr").each(function(index, element) {
        cl=$(this).attr("class");
		//alert(cl);
		if(cl.indexOf("show_items")!=-1){
			rp=$(this).attr("id");
		}
    });
//alert(rp);
	if(rp!=""){
		CargarData(rp);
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
$("#tb_opciones tr").click(function(){
		id=$(this).attr("id");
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
			case "r1":
			         // alert("232323233");
			          if($("#TxtRolId").val()==14){
					       $("#row_c").show();
						   $("#row_v").hide();
						   $("#row_l").hide();
						   //inputs
						   $("#TxtCliente").val("");
						   $("#TxtVendedor").val("");
						   $("#TxtLab").val("");
						   //hidden
						   $("#cop_sap_ven").val("");
						   $("#cop_sap_cli").val("");
						   $("#cop_sap_lab").val("");
						   //asigno el codigo sap del vendedor
						   $("#cop_sap_ven").val($("#TxtCodSap").val());
					  }else{
						       $("#row_c").show();
							   $("#row_v").show();
							   $("#row_l").hide();
							   //inputs
							   $("#TxtCliente").val("");
							   $("#TxtVendedor").val("");
							   $("#TxtLab").val("");
							   //hidden
							   $("#cop_sap_ven").val("");
							   $("#cop_sap_cli").val("");
							   $("#cop_sap_lab").val("");
					  }
			break;
			case "r2":
			           if($("#TxtRolId").val()==14){
						//}
						   $("#row_c").show();
						   $("#row_v").hide();
						   $("#row_l").show();
						   //inputs
						   $("#TxtCliente").val("");
						   $("#TxtVendedor").val("");
						   $("#TxtLab").val("");
						   //hidden
						   $("#cop_sap_ven").val("");
						   $("#cop_sap_cli").val("");
						   $("#cop_sap_lab").val("");
						   //asigno el codigo sap del vendedor
						   $("#cop_sap_ven").val($("#TxtCodSap").val());  
					   }else{
						  //
						   $("#row_c").show();
						   $("#row_v").show();
						   $("#row_l").show();
						   //inputs
						   $("#TxtCliente").val("");
						   $("#TxtVendedor").val("");
						   $("#TxtLab").val("");
						   //hidden
						   $("#cop_sap_ven").val("");
						   $("#cop_sap_cli").val("");
						   $("#cop_sap_lab").val("");
					   }
			         
			break;
			case "r3":
			         if($("#TxtRolId").val()==14){
						//}
						   $("#row_c").show();
						   $("#row_v").hide();
						   $("#row_l").show();
						   //inputs
						   $("#TxtCliente").val("");
						   $("#TxtVendedor").val("");
						   $("#TxtLab").val("");
						   //hidden
						   $("#cop_sap_ven").val("");
						   $("#cop_sap_cli").val("");
						   $("#cop_sap_lab").val("");
						   //asigno el codigo sap del vendedor
						   $("#cop_sap_ven").val($("#TxtCodSap").val());  
					   }else{
						  //
						   $("#row_c").hide();
						   $("#row_v").show();
						   $("#row_l").show();
						   //inputs
						   $("#TxtCliente").val("");
						   $("#TxtVendedor").val("");
						   $("#TxtLab").val("");
						   //hidden
						   $("#cop_sap_ven").val("");
						   $("#cop_sap_cli").val("");
						   $("#cop_sap_lab").val("");
					   }
			          
			break;
		}
	});
	
   CargarDate() ;
   cargarOrganizaciones();
});