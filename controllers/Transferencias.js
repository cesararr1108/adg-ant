$(function(){
 $('#TxtProveedor').autocomplete({
			   source : function(request,response) {
			   $.ajax({
						type    : "POST",
						encoding: "UTF-8",
						url     : "../models/Transferencias.php",
						dataType: "json",
						data: {
							op    : "AUTO_PRO",
							term  : request.term
						},
						success: function(data){response(data);}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				$("#TxtProveedor").val(ui.item.RAZON_COMERCIAL);
				$("#cop_sap_pro").val(ui.item.CODIGO_SAP);
			}
});
$("#TxtProveedor").keyup(function(){
	 vlr=$.trim($(this).val());
	 if(vlr==""){
		 $("#cop_sap_pro").val("");
	 }
});
$("#TxtProveedor").focusout(function(){
	 vlr=$.trim($(this).val());
	 if(vlr==""){
		 $("#cop_sap_pro").val("");
	 }
});
$('#TxtCliente').autocomplete({
			   source : function(request,response) {
			   $.ajax({
						type    : "POST",
						encoding: "UTF-8",
						url     : "../models/Transferencias.php",
						dataType: "json",
						data: {
							op    : "AUTO_CLI",
							term  : request.term,
							org   : $("#Slc_organizacion").val()
						},
						success: function(data){response(data);}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
				$("#TxtCliente").val(ui.item.RAZON_COMERCIAL);
				$("#cop_sap_cli").val(ui.item.CODIGO_SAP);
			}
});
 
 //key up
 $("#TxtCliente").keyup(function(){
	 vlr=$.trim($(this).val());
	 if(vlr==""){
		 $("#cop_sap_cli").val("");
	 }
 });
 //
   $("#TxtCliente").focusout(function(){
	 vlr=$.trim($(this).val());
	 if(vlr==""){
		 $("#cop_sap_cli").val("");
	 }
  });
 // 
 $('#TxtUsuario').autocomplete({
	   source : function(request,response) {
	   $.ajax({
			type    : "POST",
			encoding: "UTF-8",
			url     : "../models/Transferencias.php",
			dataType: "json",
			data: {
				op    : "AUTO_U",
				term  : request.term
			},
			success: function(data){response(data);}
			});
		},
	minLength: 3,
	search : function(){},
	open   : function(){},
	select : function(event, ui){
		$("#TxtUsuario").val(ui.item.USUARIO);
		$("#cop_sap_usu").val(ui.item.ID);
	}
 });
 
 //key up
 $("#TxtUsuario").keyup(function(){
	 vlr=$.trim($(this).val());
	 if(vlr==""){
		 $("#cop_sap_usu").val("");
	 }
 });
 //
  $("#TxtUsuario").focusout(function(){
	 vlr=$.trim($(this).val());
	 if(vlr==""){
		 $("#cop_sap_usu").val("");
	 }
  });
 
//
$("#regresar").click(function(){
	
	 $("#tb_opciones").show();
	 $("#tb_rpto").hide();
	 $("#result").hide();
	 $("#result").html(""); 
	 $("#tb_opciones tr").removeClass("show_items");
});
//consultar reporte
$("#BtnConsultar").click(function(){
	id=0;
    $("#tb_opciones tr").each(function(){
		if($(this).attr("class")!=undefined){
			if($(this).attr("class").indexOf("show_items")!=-1){
				id=$(this).attr("id");
			}
		}
	});//$("#tb_opciones tr td").each(function(){
   LoadRpto(id);
});

	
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
	limpiar();
	switch ((id)){
		//Transferencias por proveedor
	    case "r1":
		           $("#row_c").hide();
				   $("#row_u").hide();
				   $("#row_p").show();
				   $("#row_am").hide();
				   $("#row_f").show();
				  // alert($("#TxtRolId").val());
				   //verifico el rol
				    if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		///Transferencias por proveedor por usuario
		case "r2":
		           $("#row_c").hide();
				   $("#row_u").show();
				   //
				   $("#row_p").show();
				   $("#row_am").hide();
				   $("#row_f").show(); 
				   				   //verifico el rol
				    if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
                   
				    if($("#TxtRolId").val()==9){
						
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
				   
		break;
		//Transferencias por proveedor por usuario por cliente
		case "r3":
		      	   $("#row_c").show();
				   $("#row_u").show();
				   $("#row_p").show();
				   $("#row_am").hide();
				   $("#row_f").show(); 
				   if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").show();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		//Transferencias por proveedor por usuario por cliente por producto
		case "r4":
		   		   $("#row_c").show();
				   $("#row_u").show();
				   //

				   $("#row_p").show();
				   $("#row_am").hide();
				   $("#row_f").show(); 
				    if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		//Transferencias por Departamento
		case "r5":
				   $("#row_c").hide();
				   $("#row_u").show();
				   $("#row_p").show();
				   $("#row_am").hide();
				   $("#row_f").show();
				    if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		//Transferencias por día
		case "r6":
				   $("#row_c").hide();
				   $("#row_u").show();
				   $("#row_p").show();
				   $("#row_f").show();
				   if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		//Transferencias por mes
		case "r7":
				   $("#row_c").hide();
				   $("#row_u").show();
				   $("#row_p").show();
	
				   $("#row_f").show();
				   if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		//Transferencias por Municipio
		case "r8":
			       $("#row_c").hide();
				   $("#row_u").hide();
				   $("#row_p").show();
				   $("#row_f").show();
				   if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		//Transferencias por Periodo
		case "r9":
				   $("#row_c").hide();
				   $("#row_u").hide();
				   $("#row_p").show();
				   $("#row_f").show();
				   if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		case "r10":
		           $("#row_c").show();
				   $("#row_u").show();
				   $("#row_p").show();
				   $("#row_am").hide();
				   $("#row_f").show(); 
				    if($("#TxtRolId").val()==11 || $("#TxtRolId").val()==13 || $("#TxtRolId").val()==120 ){
					   //ocualto el proveedor y asigno automaticamente el nit del proveedor
					   $("#row_p").hide();
					   $("#row_u").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
					   $("#cop_sap_usu").val($("#TxtIdu").val());
				   }
				   if($("#TxtRolId").val()==9){
					   $("#row_p").hide();
					   $("#cop_sap_pro").val($("#TxtCodSap").val());
				   }
		break;
		
    }
 })
 //CARGO LAS ORGANIZACIONES Y LA OFCINA
 cargarOrganizaciones();
   //
   $("#Slc_organizacion").change(function(){
	  cargarOficina();
   });
 //
 	$("#TxtFechaIni").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'dd-mm-yy',
	  width:100,
	  heigth:100,
	});
	$("#TxtFechaFin").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'dd-mm-yy',
	  width:100,
	  heigth:100,
	});		
	$("#TxtFechaIni").val(FechaActual());
	$("#TxtFechaFin").val(FechaActual());
 //  
   CargarDate();
   //
   CargarDpto();
   //
     $("#dpto").multipleSelect({
            width: "100%",
            multiple: true,
            multipleWidth: 250
        });

   $("#dpto").multipleSelect("setSelects",Ids);
});
//
function limpiar(){
	
	$("#TxtFechaIni").val(FechaActual());
	$("#TxtFechaFin").val(FechaActual());
	$("#TxtCliente").val("");
	$("#TxtProveedor").val("");
	$("#TxtUsuario").val("");
	$("#cop_sap_cli").val("");
	$("#cop_sap_pro").val("");
	$("#cop_sap_usu").val("");
	cargarOrganizaciones();
  	
}
//
function LoadRpto(opc){

   tp_t      = $.trim($('#dpto').multipleSelect('getSelects'));//tipo de transferencista
   Org       = $("#Slc_organizacion").val();
   Oficina   = $("#Slc_oficina").val();
   fecha_i   = $("#TxtFechaIni").val();
   fecha_f   = $("#TxtFechaFin").val();
   cod_sap_p = $("#cop_sap_pro").val();
   cod_sap_c = $("#cop_sap_cli").val();
   id_usu    = $("#cop_sap_usu").val();
  
	if(Oficina=='1000' || Oficina == '2000'){
		Oficina = '0';
	}

  // CodSapUsu =$("#TxtCodSap").val();
   if(id_usu=="" || id_usu=="0"){
	  id_usu=0;
   }   
   if(tp_t==""){
	   alert("debe seleccionar un tipo de transferencista");
       return false;
   }
   /*console.log({op       :opc,
		               tp_t     :tp_t,
					   Org      :Org,
					   Oficina  :Oficina,
					   fecha_i  :fecha_i,
					   fecha_f  :fecha_f,
					   cod_sap_p:cod_sap_p,
					   cod_sap_c:cod_sap_c,
					   id_usu   :id_usu
					   });*/
	
	 $.ajax({     
		  url      : "../models/Transferencias.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op       :opc,
		               tp_t     :tp_t,
					   Org      :Org,
					   Oficina  :Oficina,
					   fecha_i  :fecha_i,
					   fecha_f  :fecha_f,
					   cod_sap_p:cod_sap_p,
					   cod_sap_c:cod_sap_c,
					   id_usu   :id_usu
					   }),
		  dataType : "json",
		  async    : false,
		  success  : function(data){  
		      console.log(data);
		      $("#result").html("");
			  switch (opc){
				  case "r1":
				             tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
										   '<th>OFICINA</th>'+
										   '<th>NIT</th>'+
										   '<th>RAZON</th>'+
										   '<th>CANT. ITEMS</th>'+
										   '<th>CANT. PRODUCTOS</th>'+										   
										   '<th>VALOR FACTURADO</th>'+
										   '<th>VALOR PEDIDO</th>'+
										   '<th>DEVOLUCIONES</th>'+
										 '</tr>'+
									  '</thead>';
							//alert(tb);
							if(data.length>0){
								tb+='<tbody>';
								totalp          =0;
								totalf          =0;
								totald          =0;
								t_cant_items    =0;
								t_cant_productos=0;
								for(var i=0;i<data.length;i++){
								    d=data[i];
									tb+='<tr>'+
									        '<td>'+d.oficina_ventas+'</td>'+
									        '<td>'+d.nit+'</td>'+
										    '<td>'+d.razon_comercial+'</td>'+
											'<td>'+d.cant_items+'</td>'+
											'<td>'+d.cant_productos+'</td>'+
											'<td>'+d.valor_factura+'</td>'+
											'<td>'+d.valor_pedido+'</td>'+
											'<td>'+d.valor_devolucion+'</td>'+
									'</tr>';
									t_cant_items=t_cant_items+parseInt(d.cant_items);
									t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
									totalp=totalp+parseFloat(d.valor_pedido);
									totalf=totalf+parseFloat(d.valor_factura);
									totald=totald+parseFloat(d.valor_devolucion);
								}//for
								tb+='<tr>'+
										       '<td colspan="3" style="background-color:#686868;color:#ffffff"></td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+t_cant_items+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+totald+'</td>'+
											 '</tr>';
								tb+='</tbody>';
								tb+='</table>';
								$("#result").html(tb);
							}else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r2":
				             tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
										    '<th>OFICINA</th>'+
											'<th>NIT</th>'+
											'<th>RAZON</th>'+
											'<th>CODIGO_SAP</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>CANT. ITEMS</th>'+
											'<th>CANT. PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
											'<th>DEVOLUCIONES</th>'+
										 '</tr>'+
									  '</thead>'; 
							  if(data.length>0){
								 tb+='<tbody>';
								 cod_sap="0";
								 var totalp          =0;
								 var totalf          =0;
								 var totald          =0;
								 var t_cant_items    =0;
								 var t_cant_productos=0;
								for(var i=0;i<data.length;i++){
								    d=data[i];
									
								   tb+='<tr>'+
								            '<td>'+d.oficina_ventas+'</td>'+
										    '<td>'+d.nit+'</td>'+
										    '<td>'+d.razon_comercial+'</td>'+
									        '<td>'+d.codigo_sap+'</td>'+
										    '<td>'+d.login+'</td>'+
											'<td>'+d.usuario+'</td>'+
											'<td>'+d.cant_items+'</td>'+
											'<td>'+d.cant_productos+'</td>'+
'<td>'+d.valor_factura+'</td>'+
									'<td>'+d.valor_pedido+'</td>'+
									'<td>'+d.valor_devolucion+'</td>'+
										
										'</tr>';
										t_cant_items    =t_cant_items+parseInt(d.cant_items);
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
									    totalp          =totalp+parseFloat(d.valor_pedido);
									    totalf          =totalf+parseFloat(d.valor_factura);
										totald          =totald+parseFloat(d.valor_devolucion);
								}//for
								 tb+='<tr>'+
										       '<td colspan="6" style="background-color:#686868;color:#ffffff"></td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+t_cant_items+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
											   '<td style="background-color:#686868;color:#ffffff">'+totald+'</td>'+
											 '</tr>';
								tb+='</tbody>';
								tb+='</table>';
								$("#result").html(tb);
							}else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r3":
				             tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
								 			'<th>FECHA PEDIDO</th>'+
										    '<th>OFICINA</th>'+
											'<th>NIT</th>'+
											'<th>PROVEEDOR</th>'+
											'<th>CODIGO PROV.</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>NIT CLIENTE</th>'+
								            '<th>CODIGO SAP</th>'+
											'<th>CLIENTE</th>'+
											'<th>CANT ITEMS</th>'+
											'<th>CANT PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
											'<th>DEVOLUCIONES</th>'+
									   '</tr>'+
									  '</thead>'; 
								
								    
								  if(data.length>0){
									 var total=0;
									 var t_cant_items=0;
									 var t_cant_productos=0;
									 var totalp          =0;
									 var totald          =0;
								     var totalf          =0;
									 for(var i=0;i<data.length;i++){
										 d=data[i]; 
										  tb+='<tr>'+
											  		'<td>'+d.fecha_pedido+'</td>'+
													'<td>'+d.oficina_ventas+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.codigo_sap+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.nit_cliente+'</td>'+
											  		'<td>'+d.cod_sap_cli+'</td>'+
													'<td>'+d.cliente+'</td>'+
													'<td>'+d.cant_items+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
													'<td>'+d.valor_devolucion+'</td>'+
										      '</tr>';
										t_cant_items    =t_cant_items+parseInt(d.cant_items);
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
										totald           =totald+parseFloat(d.valor_devolucion);
									 }//for
									 
								  }else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
								  
							  tb+='<tr style="background-color:#686868;color:#ffffff">'+
									 '<td colspan="10" ></td>'+
									 '<td>'+t_cant_items+'</td>'+
									 '<td>'+t_cant_productos+'</td>'+
									 '<td>'+totalf+'</td>'+
									 '<td>'+totalp+'</td>'+
									 '<td>'+totald+'</td>'+
								 '</tr>';
 
							tb+='</tbody>';
							tb+='</table>';
							$("#result").html(tb);
				  break;
				  case "r4":
   							 tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
											'<th>OFICINA</th>'+
											'<th>RAZON</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>NIT</th>'+
											'<th>CIENTE</th>'+
											'<th>CODIGO MATERIAL</th>'+
											'<th>PRODUCTO</th>'+
											'<th>PRECIO</th>'+
											'<th>CANT. PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
									   '</tr>'+
									  '</thead>'; 
								
								    
								  if(data.length>0){
							
									 var totalp          =0;
								     var totalf          =0;
									 var t_cant_productos=0;
									 for(var i=0;i<data.length;i++){
										 d=data[i]; 
										  tb+='<tr>'+
													'<td>'+d.oficina_ventas+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.codigo_sap+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.cliente+'</td>'+
													'<td>'+d.codigo_material+'</td>'+
													'<td>'+d.producto+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
										      '</tr>';
									
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
									 }//for
									     tb+='<tr>'+
											 '<td colspan="9" style="background-color:#686868;color:#ffffff"></td>'+
											 '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
										 '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
										 '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
										 '</tr>';
		 
									tb+='</tbody>';
									tb+='</table>';
									$("#result").html(tb);
								  }else{
							          $("#result").html("<h3>No se encontrarón resultados</h3>");	
							    }
				  break;
				  case "r5":
				             tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
										    '<th>OFICINA</th>'+
											'<th>NIT</th>'+
											'<th>PROVEEDOR</th>'+
											'<th>CODIGO SAP. PROV.</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>DEPARTAMENTO</th>'+
											'<th>CANT. PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
											'<th>DEVOLUCIONES</th>'+
									   '</tr>'+
									  '</thead>'; 
								
								    
								  if(data.length>0){
					
									 var totalp          =0;
								     var totalf          =0;
									 var totald          =0;
									 var t_cant_productos=0;
									 for(var i=0;i<data.length;i++){
										 
									      d=data[i]; 
										  tb+='<tr>'+
										            '<td>'+d.oficina_ventas+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.codigo_sap+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.departamento+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
													'<td>'+d.valor_devolucion+'</td>'+
										      '</tr>';
					
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
										totald           =totald+parseFloat(d.valor_devolucion);
									 }//for
									  tb+='<tr>'+
												 '<td colspan="7" style="background-color:#686868;color:#ffffff"></td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totald+'</td>'+
										 '</tr>';
		                            
									tb+='</tbody>';
									tb+='</table>';
									$("#result").html(tb);
								  }else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r6":
				             tb='';
				             tb='<table width="100%" class="table" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
										    '<th>OFICINA</th>'+
											'<th>DÍA</th>'+
											'<th>MES</th>'+
											'<th>AÑO</th>'+
											'<th>NIT</th>'+
											'<th>PROVEEDOR</th>'+
											'<th>CODIGO_SAP</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>CANT. PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
											'<th>DEVOLUCIONES</th>'+
									   '</tr>'+
									  '</thead>'; 
								
								    
								  if(data.length>0){
								
									 var totalp          =0;
								     var totalf          =0;
									 var totald          =0;
									 var t_cant_productos=0;
									 for(var i=0;i<data.length;i++){
										 
									      d=data[i]; 
										  tb+='<tr >'+
										            '<td>'+d.oficina_ventas+'</td>'+
										  		    '<td>'+d.dia+'</td>'+
													'<td>'+d.mes+'</td>'+
													'<td>'+d.anio+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.codigo_sap+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
													'<td>'+d.valor_devolucion+'</td>'+
										      '</tr>';
					
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
										totald           =totald+parseFloat(d.valor_devolucion);
									 }//for
									  tb+='<tr>'+
												 '<td colspan="9" style="background-color:#686868;color:#ffffff"></td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totald+'</td>'+
										 '</tr>';
		                            
									tb+='</tbody>';
									tb+='</table>';
									$("#result").html(tb);
								  }else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r7":
				             tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
										    '<th>OFICINA</th>'+
											'<th>MES</th>'+
											'<th>AÑO</th>'+
											'<th>NIT</th>'+
											'<th>PROVEEDOR</th>'+
											'<th>CODIGO SAP PROV.</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>CANT. PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
									   '</tr>'+
									 '</thead>'; 
								
								    
								  if(data.length>0){
						
									 var totalp          =0;
								     var totalf          =0;
									 var totald          =0;
									 var t_cant_productos=0;
									 for(var i=0;i<data.length;i++){
										 
									      d=data[i]; 
										  tb+='<tr>'+
										            '<td>'+d.oficina_ventas+'</td>'+
													'<td>'+d.mes+'</td>'+
													'<td>'+d.anio+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.codigo_sap+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
										      '</tr>';
					
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
										totald           =totald+parseFloat(d.valor_devolucion);
									 }//for
									  tb+='<tr>'+
												 '<td colspan="7" style="background-color:#686868;color:#ffffff"></td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totald+'</td>'+
										 '</tr>';
		                            
									tb+='</tbody>';
									tb+='</table>';
									$("#result").html(tb);
								  }else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r8":
				                tb='';
				             tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
										    '<th>OFICINA</th>'+
											'<th>NIT</th>'+
											'<th>PROVEEDOR</th>'+
											'<th>CODIGO SAP. PROV.</th>'+
											'<th>LOGIN</th>'+
											'<th>USUARIO</th>'+
											'<th>MUNICIPIO</th>'+
											'<th>CANT. PRODUCTOS</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
											'<th>DEVOLUCIONES</th>'+
									   '</tr>'+
									  '</thead>'; 
								
								    
								  if(data.length>0){
					
									 var totalp          =0;
								     var totalf          =0;
									 var totald          =0;
									 var t_cant_productos=0;
									 for(var i=0;i<data.length;i++){
										 
									      d=data[i]; 
										  tb+='<tr>'+
										            '<td>'+d.oficina_ventas+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.codigo_sap+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.ciudad+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
													'<td>'+d.valor_devolucion+'</td>'+
										      '</tr>';
					
									    t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
										totald           =totald+parseFloat(d.valor_devolucion);
									 }//for
									  tb+='<tr>'+
												 '<td colspan="7" style="background-color:#686868;color:#ffffff"></td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+t_cant_productos+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalf+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totalp+'</td>'+
												 '<td style="background-color:#686868;color:#ffffff">'+totald+'</td>'+
										 '</tr>';
		                            
									tb+='</tbody>';
									tb+='</table>';
									$("#result").html(tb);
								  }else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r9":
				               tb='';
				               tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
											'<th>FECHA</th>'+
											'<th>DIA</th>'+
											'<th>MES</th>'+
											'<th>AÑO</th>'+
											'<th>USUARIO</th>'+
											'<th>NOMBRES</th>'+
											'<th>N° PEDIDOS </th>'+
											'<th>N° ITEMS FACT.</th>'+
											'<th>N° PRODUCTOS</th>'+
											'<th>NIT</th>'+
											'<th>CLIENTE</th>'+
											'<th>RAZÓN COMERCIAL</th>'+
											'<th>DEPARTAMENTO</th>'+
											'<th>CIUDAD</th>'+
											'<th>TIPO</th>'+
											'<th>VALOR FACTURADO</th>'+
											'<th>VALOR PEDIDO</th>'+
									   '</tr>'+
									 '</thead>'; 
								
								    //alert(0);
								  if(data.length>0){
									  
									 var totalp          =0;
								     var totalf          =0;
									 var totald          =0;
									 var t_cant_productos=0;
									 var t_cant_items    =0;

									 for(var i=0;i<data.length;i++){
										 d=data[i];
										 tb+='<tr>'+
													'<td>'+d.fecha_pedido+'</td>'+
													'<td>'+d.dia+'</td>'+
													'<td>'+d.mes+'</td>'+
													'<td>'+d.ano+'</td>'+
													'<td>'+d.login+'</td>'+
													'<td>'+d.usuario+'</td>'+
													'<td>'+d.numero_pedido+'</td>'+
													'<td>'+d.cant_items+'</td>'+
													'<td>'+d.cant_productos+'</td>'+
													'<td>'+d.nit+'</td>'+
													'<td>'+d.cliente+'</td>'+
													'<td>'+d.razon_comercial+'</td>'+
													'<td>'+d.departamento+'</td>'+
													'<td>'+d.ciudad+'</td>'+
													'<td>'+d.tipo+'</td>'+
													'<td>'+d.valor_factura+'</td>'+
													'<td>'+d.valor_pedido+'</td>'+
										      '</tr>';
										 t_cant_productos=t_cant_productos+parseInt(d.cant_productos);
										totalf           =totalf+parseFloat(d.valor_factura);
										totalp           =totalp+parseFloat(d.valor_pedido);
										totald           =totald+parseFloat(d.valor_devolucion);
									 }//for
									// alert(tb);
									   tb+='<tr>'+
									           '<thead>'+
									               '<th colspan="15"></th>'+
												   '<th>'+totalf+'</th>'+
												   '<th>'+totalp+'</th>'+
										       '</thead>'+
										   '</tr>';
										   
											 
									   tb+='</tbody>';
									   tb+='</table>';
									   
									   $("#result").html(tb);
								  }else{
							     $("#result").html("<h3>No se encontrarón resultados</h3>");	
							}
				  break;
				  case "r10":
				  var totalp = 0;
				     tb='<table width="100%" class="form" id="tableInfo">'+
							        '<thead>'+
									    '<tr>'+
						   					'<th>CODIGO SAP</th>'+
										    '<th>NOMBRES</th>'+
										    '<th>RAZON</th>'+
											'<th>FECHA PEDIDO</th>'+
											'<th>FECHA FACTURA</th>'+
											'<th>CLASE</th>'+
											'<th>USUARIO</th>'+
											'<th>OFICINA</th>'+
											'<th>PEDIDO</th>'+
											'<th>FACTURA</th>'+
											'<th>TIPO</th>'+
											'<th>CODIGO</th>'+
											'<th>MATERIAL</th>'+
											'<th>CANTIDAD</th>'+
											'<th>GRUPO ARTICULO</th>'+
											'<th>VALOR</th>'+
									   '</tr>'+
									 '</thead>'; 
				    for(var i=0;i<data.length;i++){
						 d=data[i];
						 tb+='<tr>'+
							 		'<td>'+d.CODIGO_SAP+'</td>'+
						            '<td>'+d.NOMBRES+'</td>'+
									'<td>'+d.RAZON_COMERCIAL+'</td>'+
									'<td>'+d.FECHA_PEDIDO+'</td>'+
									'<td>'+d.FECHA_INICIO+'</td>'+
									'<td>'+d.CLASE+'</td>'+
									'<td>'+d.USUARIO+'</td>'+
									'<td>'+d.OFICINA_VENTAS+'</td>'+
									'<td>'+d.NUMERO_PEDIDO+'</td>'+
									'<td>'+d.NUMERO_FACTURA+'</td>'+
									'<td>'+d.TIPO_FACTURA+'</td>'+
									'<td>'+d.CODIGO_MATERIAL+'</td>'+									
									'<td>'+d.DESCRIPCION+'</td>'+
									'<td>'+d.CANTIDAD+'</td>'+
									'<td>'+d.GRUPO_ARTICULOS+'</td>'+
									'<td>'+d.P_TOTAL+'</td>'+
							  '</tr>';
							  totalp += parseFloat(d.P_TOTAL);
					 }//for
					 tb+='<tr>'+
							   '<thead>'+
								   '<th colspan="15"></th>'+
								   '<th>'+totalp+'</th>'+
							   '</thead>'+
						   '</tr>';
					 tb+='</tbody>';
				     tb+='</table>';
				   
				     $("#result").html(tb);
					 

				  break;
			  }
		  }
	 }).always(function(data){
		 console.log(data);
	 });
}





//
//FUNCION QUE TRE EL PRIMER REPORTE
var log_dpto=0;
var Ids     =new Array();
//funcion que me trae el mes y ano actual
function CargarDpto(){
	 rol=$("#TxtRolId").val();
	 dpto=$("#Txtdpto").val();
	 $.ajax({     
		  url      : "../models/Transferencias.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"s_trasferencistas",rol:rol,dpto:dpto}),
		  dataType : "json",
		  async    : false,
		  success  : function(data)
		  {  //alert(data); return false;
			 if(data.length>0){
				 op='';
				 log_dpto=data.length;
				 
			    for(var i=0;i<data.length;i++){
					d=data[i];
					op+='<option value="'+d.id+'">'+d.descripcion+'</option>';
					Ids.push(d.id);
				}//for
				$("#dpto").html(op);
				
			 }
		  }
	 });
}

//funcion que me trae el mes y ano actual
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
			}//
		});
	
}

function cargarOficina(){

   $("#Slc_oficina").html("");	
   op2 = OficinasVentas('S');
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