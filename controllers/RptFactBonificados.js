// JavaScript Document
$(function(){
	 GrupoArticulos();
	 $("#Organizacion").val(parent.parent.$("#org").val());
	 var option = OficinasVentas('N');
	$("#Oficina").html(option);
	$("#fhIni,#fhFin").val(FechaActual());
	$("#fhIni,#fhFin").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort : ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
});
function GrupoArticulos(){
	$.ajax({
		encoding:"UTF-8",
		url: "../models/RptFactBonificados.php",
		global: false,
		type: "POST",
		error: function(OBJ, ERROR, JQERROR){
			 alert(JQERROR);
		},
		data : ({ 
		 op:'B_GRUPOS'
		}),
		dataType: "json",
		async:true,
		success: function(data){
			var option = '<option value="0">TODOS</option>';
			for(var i=0; i<=data.length-1; i++){
			  option += '<option value="'+data[i].GRUPO_ARTICULO+'">'+data[i].DESCRIPCION1+'</option>'
			}
			$("#Grupo").html(option);
		}
	});
}
function Consultar(){
 $.ajax({
	encoding:"UTF-8",
	url: "../models/RptFactBonificados.php",
	global: false,
	type: "POST",
	error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
	},
	data : ({ 
	 op      : 'B_FACTURAS',
	 fhIni   : $("#fhIni").val(),
	 fhFin   : $("#fhFin").val(),
	 oficina : $("#Oficina").val(),
	 tipo    : $("#Tipo").val(),
	 grupo   : $("#Grupo").val()
	 
	}),
	beforeSend: function(){
	  $("#resultados").html('<div class="loader"></div>');
	},
	dataType: "json",
	async:true,
	success: function(data){ console.log(data);
      if(data!='' && data !=null){
			  var tabla = '<table class="form" align="center" id="tbResultados">'+
						   '<thead>'+
							'<tr>'+
							 '<th>Fecha</th>'+
							 '<th>Pedido</th>'+
							 '<th>Oficina</th>'+
							 '<th>Factura</th>'+
							 '<th>Tipo</th>'+
							 '<th>Codigo</th>'+
							 '<th>Descripcion</th>'+
							 '<th>Cantidad</th>'+
							 '<th>Grupo</th>'+
							 '<th>Interlocutor</th>'+
							 '<th>Nombres</th>'+
							 '<th>Razon</th>'+
							 '<th>Ciudad</th>'+
							 '<th>Zona</th>'+
							'</tr>'+
						   '</thead>'+
						   '<body>';
				for(var i=0; i<=data.length-1; i++){
					tabla+='<tr>'+
							'<td>'+data[i].fecha+'</td>'+
							'<td>'+data[i].numero_pedido+'</td>'+
							'<td>'+data[i].oficina+'</td>'+
							'<td>'+data[i].numero_factura+'</td>'+
							'<td>'+data[i].tipo_factura+'</td>'+
							'<td>'+data[i].codigo_material+'</td>'+
							'<td>'+data[i].descripcion+'</td>'+
							'<td>'+data[i].cantidad+'</td>'+
							'<td>'+data[i].grupo_articulos+'</td>'+
							'<td>'+data[i].interlocutor+'</td>'+
							'<td>'+data[i].nombres+'</td>'+
							'<td>'+data[i].razon_comercial+'</td>'+
							'<td>'+data[i].ciudad+'</td>'+
							'<td>'+data[i].zona+'</td>';
				}
					
			   tabla+='</body>'+
					  '</table>';
			   $("#resultados").html(tabla);
		}else{
			$("#resultados").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
	    }
	
	}
 });

}