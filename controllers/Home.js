// JavaScript Document
$(function(){
	 $("#DvEvento").hide();
	// $("#Organizacion").val(parent.parent.$("#Organizacion").val());
	 if($("#Organizacion").val() =='1000'){
	   //$("#evento").show();
	   $("#evento_roma").hide();
	 }else{
	   $("#evento_roma").show();
	   //$("#evento").hide();
	 }
	 //---------------------------------------------------------
	 if($("#Organizacion").val() =='2000'){
		 if(DepId != 10){
	        $("#evento_roma_trans").hide();
		 }else{
		    $("#evento_roma_trans").hide();
		 }
	 }else{
	  $("#evento_roma_trans").hide();
	 }
	 var DepId = $("#Dpto").val(); 
	 if(DepId == 10){
		$("#btnLimpiar").hide();
		CargarCliente($("#CodigoSAP").val(),'c');
	 }else{
		 $("#btnLimpiar").show();
		    $('#TxtNombres').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/Home.php",
						dataType: "json",
						data: {
							op   : "B_CLIENTE",
							org  : $("#Organizacion").val(),
							term : request.term,
							sw   : 'a'
						},
						success: function(data){//alert(data);
							response(data);
						}
					});
				},
				minLength: 3,
				search : function(){},
				open   : function(){},
				select : function(event, ui){
				  $("#TxtNit").val(ui.item.nit);
				  $("#TxtCodigo").val(ui.item.codigo_sap);
				  Consultar(ui.item.codigo_sap);
				}
			});
	 }
});

function AbrirConsulta(){
  $("#DvEvento").dialog({	 		
			title	: "Evento virtual", 
			width	: $(document).width()-30,
			height	: $(document).height()-10,	
			modal	: true,		
	});

}
function Limpiar(){
	 $('#TxtNombres').focus();
	 $('#TxtNombres').val('');
	 $("#TxtNit").val('');
	 $("#TxtCodigo").val('');
	 $("#dvResult").html('');
}
function CargarCliente(codSAP,sw){
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/PW-SAP.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op   : "B_CLIENTE",
			org  : $("#Organizacion").val(),
			term : codSAP,
			sw   : sw
		},
		async:false,
		success: function(data){//alert(data);return false;
		        $('#TxtNombres').val(data[0].value);
			    $("#TxtNit").val(data[0].nit);
				$("#TxtCodigo").val(data[0].direccion);
		}
	});

}

function Consultar(codigo){
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Home.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		data: {
			op     : "B_EVENTO",
			codigo : codigo
		},
		async:false,
		success: function(data){
		  var tabla = '<table class="table" align="center" width="100%">'+
									  '<thead>'+
										'<tr>'+
										 '<th>NIT</th>'+
										 '<th>LABORATORIO</th>'+
										 '<th>MONTO</th>'+
										 '<th>COMPRAS</th>'+
										 '<th>CUMPLE</th>'+
										'</tr>'+
									  '</thead>'+
									  '<tbody>';
						var cont = 0;
						var totCumple =0;
						var total = 0; 
						for(var i=0; i<=data.length-1; i++){
							var cumple = 'NO';
							var color  = '#FB6365';
							if(parseFloat(data[i].monto)<=parseFloat(data[i].cumplimiento)){
							  cumple = 'SI';
							  color  = '#6BF772';
							  totCumple++;
							}
						    tabla+='<tr>'+
								   '<td>'+data[i].nit+'</td>'+
								   '<td>'+data[i].nombres+'</td>'+
								   '<td>'+formatNum(data[i].monto,'$')+'</td>'+
								   '<td>'+formatNum(data[i].cumplimiento,'$')+'</td>'+
								   '<td bgcolor="'+color+'">'+cumple+'</td>'+
								  '</tr>';
							cont++;
							total += parseFloat(data[i].cumplimiento);
						}
				tabla+='</tbody>'+
				       '<thead>'+
					     '<tr><th colspan="3">'+total+'</td></tr>'+
						 '<tr><th colspan="5">TOTAL LABORATORIOS : '+cont+' -- CUMPLE CON: '+totCumple+'</th></tr>'+
					   '</thead>'+
					   '</table>';
				$("#dvResult").html(tabla);
		}
   });
   
   
}

function RifasRoma(){
	$('<iframe src="../views/RifasRoma.php" />').dialog({	 		
		title	: "Evento virtual ROMA", 
		width	: $(document).width()-70,
		height	: $(document).height()-30,	
		modal	: true,		
	}).width( $(document).width()-70).height($(document).height() - 10);
}
function RifasTransRoma(){
	 $('<iframe src="../views/RifasRomaTrans.php" />').dialog({	 		
		title	: "Evento virtual ROMA", 
		width	: $(document).width()-30,
		height	: $(document).height()-10,	
		modal	: true,		
	 }).width( $(document).width()-10).height($(document).height() - 10);
}