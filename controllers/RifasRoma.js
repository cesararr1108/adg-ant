// JavaScript Document
// JavaScript Document
$(function(){
	// $("#DvEvento").hide();
	 //$("#Organizacion").val(parent.parent.$("#org").val());
	 /**if($("#Organizacion").val() =='1000'){
	   $("#evento").show();
	 }else{
	   $("#evento").hide();
	 }*/
	 var DepId = $("#Dpto").val(); 
	 if(DepId == 10){
		$("#btnLimpiar").hide();
		CargarCliente($("#CodigoSAP").val(),'c');
		Consultar($("#CodigoSAP").val());
	 }else{
		 $("#btnLimpiar").show();
		    $('#TxtNombres').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						encoding:"UTF-8",
						url: "../models/RifasRoma.php",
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

//-------------------------------------------------------------------------------------------------------------------------------------------------------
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
				$("#TxtCodigo").val(data[0].codigo_sap);
		}
	});

}
function Limpiar(){
	 $('#TxtNombres').focus();
	 $('#TxtNombres').val('');
	 $("#TxtNit").val('');
	 $("#TxtCodigo").val('');
	 $("#dvResult").html('');
}
function Consultar(codigo){
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/RifasRoma.php",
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
		 var tabla = '<table class="table" align="center" width="98%">'+
									  '<thead>'+
									    '<tr>'+
									     '<th colspan="5">COMPRAS REALIZADAS ENTRE EL 01 Y EL 31 DE MAYO EN LABORATORIOS PARTICIPANTES</th>'+
									    '</tr>'+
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
						var totMontos =0;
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
							totMontos += parseFloat(data[i].monto);
							total += parseFloat(data[i].cumplimiento);
						}
				tabla+='<tr><td colspan="2" align="center">'+cont+'</td><td>'+formatNum(totMontos,'$')+'</td><td>'+formatNum(total,'$')+'</td><td>'+totCumple+'</td></tr>'+
				       '</tbody>'+
				       '<thead>'+
					     '<tr><th colspan="5">TOTAL LABORATORIOS : '+cont+' - CUMPLE CON: '+totCumple+'</th></tr>'+
					   '</thead>'+
					   '</table>';
					   
				$.ajax({
					type: "POST",
					encoding:"UTF-8",
					url: "../models/RifasRoma.php",
					dataType: "json",
					error: function(OBJ, ERROR, JQERROR){
					 alert(JQERROR);
					},
					data: {
						op     : "S_BOLETAS",
						codigo : codigo
					},
					async:false,
					success: function(data){ 
						var bono  = '';
						var moto  = '';
						var carro = '';
						for(var i=0; i<=data.length-1; i++){
							switch(data[i].tipo){
							  case 'B':{bono  += data[i].numero+'-';}break;
							  case 'M':{moto  += data[i].numero+'-';}break;
							  case 'C':{carro += data[i].numero+'-';}break;
							}
						}
						 tabla += '<table class="form" width="98%">'+
									'<thead>'+
									 '<tr>'+
									   '<th colspan="3" align="center">NUMEROS DE BOLETAS GANADOS SEGUN CATEGORIA</th>'+
									 '</tr>'+
									'</thead>'+
									'<tbody>'+
									 '<tr>'+
									  '<td><img src="../resources/images/bonos.png"></td>'+
									  '<td><textarea cols="80" rows="7" readonly class="notas_g">'+bono+'</textarea></td>'+
									  '<td><img src="../resources/images/info.png" title="Click aqui para informacion adicional" style="cursor:pointer" onclick="Info(0)"></td>'+
									 '</tr>'+
									 '<tr>'+
									  '<td><img src="../resources/images/moto.png"></td>'+
									  '<td><textarea cols="80" rows="7" readonly class="notas_g">'+moto+'</textarea></td>'+
									  '<td><img src="../resources/images/info.png" title="Click aqui para informacion adicional" style="cursor:pointer" onclick="Info(1)"></td>'+
									 '</tr>'+
									 '<tr>'+
									  '<td><img src="../resources/images/carro.png" width="100" height="105"></td>'+
									  '<td><textarea cols="80" rows="7" readonly class="notas_g">'+carro+'</textarea></td>'+
									  '<td><img src="../resources/images/info.png" title="Click aqui para informacion adicional" style="cursor:pointer" onclick="Info(2)"></td>'+
									 '</tr>'+
									'</tbody>'+
									'</table>';
						
					}
				});
					   
					   
							
				$("#dvResult").html(tabla);
		}
   });
}
function Info(tipo){
 switch(tipo){
  case 0:{
	  swal({
	  title : "BOLETERIA BONO </br><small>(Se van a sortear en total 10 bonos de $500.000)</small>",
	  text  : "<ul>"+
	            "<li style='text-align:justify; font-size:12px'>El cliente debe comprar mínimo $2.000.000 entre los laboratorios participantes.</li>"+
				"<li style='text-align:justify; font-size:12px'>El cliente debe comprar en mínimo 20 del total de laboratorios participantes.</li>"+
				"<li style='text-align:justify; font-size:12px'>El cliente debe cumplir en todos los montos mínimos de compra de los 20 laboratorios.</li>"+
				"<li style='text-align:justify; font-size:12px'>Cumpliendo hasta este punto, el cliente se ganaría 20 boletas.</li>"+
				"<li style='text-align:justify; font-size:12px'>Por cada $500.000 adicionales en compras en los laboratorios participantes, el cliente tiene derecho a 5 boletas extras siempre y cuando haya cumplido con las tres condiciones anteriores.</li>"+
			  "</ul>",
	  html  : true
	});
  }break;//Bronce
  case 1:{
      swal({
	  title : "BOLETERIA MOTO </br><small>(Se van a sortear en total 5 motos AKT NKD 125)</small>",
	  text  : "<ul>"+
	            "<li style='text-align:justify; font-size:12px'>El cliente debe comprar mínimo $3.000.000 entre los laboratorios participantes.</li>"+
				"<li style='text-align:justify; font-size:12px'>El cliente debe comprar en mínimo 20 del total de laboratorios participantes.</li>"+
				"<li style='text-align:justify; font-size:12px'>Cumpliendo hasta este punto, el cliente se ganaría 20 boletas.</li>"+
				"<li style='text-align:justify; font-size:12px'>El cliente debe cumplir en todos los montos mínimos de compra de los 20 laboratorios.</li>"+
				"<li style='text-align:justify; font-size:12px'>Por cada $500.000 adicionales en compras en los laboratorios participantes, el cliente tiene derecho a 5 boleta extras  siempre y cuando haya cumplido con las tres condiciones anteriores.</li>"+
			  "</ul>",
	  html  : true
	});
  }break;//Plata
  case 2:{
   swal({
	  title : "BOLETERIA CARRO </br><small>(Se va a sortear 1 carro modelo Logan Life 2018)</small>",
	  text  : "<ul>"+
	            "<li style='text-align:justify; font-size:12px'>El cliente debe comprar mínimo $5.000.000 entre los laboratorios participantes.</li>"+
				"<li style='text-align:justify; font-size:12px'>El cliente debe comprar en mínimo 20 del total de laboratorios participantes.</li>"+
				"<li style='text-align:justify; font-size:12px'>El cliente debe cumplir en todos los montos mínimos de compra de los 20 laboratorios.</li>"+
				"<li style='text-align:justify; font-size:12px'>Cumpliendo hasta este punto, el cliente se ganaría 20 boletas.</li>"+
				"<li style='text-align:justify; font-size:12px'>Por cada $500.000 adicionales en compras en los laboratorios participantes, el cliente tiene derecho a 5 boletas  extras siempre y cuando haya cumplido con las tres condiciones anteriores.</li>"+
			  "</ul>",
	  html  : true
	});
  }break;//Oro
 }
}