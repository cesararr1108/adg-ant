$(function(){
  var op = OficinasVentas('N');
  $("#Oficina").html(op);
  Limpiar();
  $("#dpto").on('change',function(){
	 Ciudades();
  });
  
  CargarTiposT();
});
function Limpiar(){
  $("#Nombres").val('');
  $("#Razon").val('');
  $("#Nit").val('');
  $("#Vehiculo").val('');
  $("#Placas").val('');
  $("#Celular").val('');
  $("#TxtIdTransport").val(0);
  Departamentos();
  $("#btn_eliminar").hide();
  $("#SlcTipoT").val(0);
}
//CARGA LOS TIPOS DE TRASPORTISTAS , QUE NOS INDICAN SI SE EXIGE O NO FLETE EN EL DESPACHO
function CargarTiposT(){
$.ajax({     
		url      : "../models/Transportadores.php",
		global   : false,
		type     : "POST",
		data     : ({op : "S_TIPOS_T"
				   }),
		dataType : "json",
		async    : false,
		success  : function(data){ 
		   option ='';
			for(var i=0; i<data.length; i++){
				option +='<option value="'+data[i].ID+'">'+data[i].TIPO+'</option>';
			}
			$("#SlcTipoT").html(option);
		}
}).always(function(data){
   console.log(data);
});
}
//
function CrearTransportador(){
	var oficina   = $("#Oficina").val();
	var org       = $("#TxtOrg").val();
	var nombres   = $("#Nombres").val();
	var razon     = $("#Razon").val();
	var nit       = $("#Nit").val();
	var vehiculo  = $("#Vehiculo").val();
	var placas    = $("#Placas").val();
	var mpio      = $("#mpio").val();
	var dpto      = $("#dpto").val();
	var celular   = $("#Celular").val();
	var id        = $("#TxtIdTransport").val();
	var bplanilla = $("#BloqueoPlanilla").val();
	var tipo_t    = $("#SlcTipoT").val();
	var opc       = '';
	if(nombres!='' && razon!='' && nit!='' && vehiculo!='' && placas!='' && celular!=''){
		
		if(id!=0){
		  opc = 'U_TRANSPORTADOR';
		}else{
		  opc = 'I_TRANSPORTADOR';
		}
		$.ajax({     
			url      : "../models/Transportadores.php",
			global   : false,
			type     : "POST",
			data     : ({op        : opc,
						 oficina   : oficina,
						 org       : org,
						 nombres   : nombres,
						 razon     : razon,
						 nit       : nit,
						 vehiculo  : vehiculo,
						 placas    : placas,
						 celular   : celular,
						 mpio      : mpio,
						 dpto      : dpto,
						 id        : id,
						 bplanilla : bplanilla,
						 tipo_t    : tipo_t
					   }),
			dataType : "html",
			async    : false,
			success  : function(data){ //alert(data);
				if(parseInt(data)>0){
				   swal('Excelente!','Registro guardado exitosamente.','success');
				   Limpiar();
				}else{
				   swal('Oops!','No se pudo guardar el registro! \n'+data,'warning');
				}
			}
		});
	}else{
	 swal('Oops!','Existen campos vacios,verifique e intente nuevamente','warning');
	}
}
function ListarTransportador(){
	$.ajax({     
		url      : "../models/Transportadores.php",
		global   : false,
		type     : "POST",
		data     : ({op : "S_TRANSPORTADOR",
		            org : $("#TxtOrg").val(),
					ofc : $("#Oficina").val()}),
		dataType : "json",
		async    : false,
		success  : function(data){ 
		if(data!='' && data !=null){
		   var tabla ='<table class="table" align="center" width="100%">'+
		               '<tr>'+
					    '<thead>'+
							 //'<th>ORGANIZACION</th>'+
							 '<th>OFICINA</th>'+
							 '<th>NIT</th>'+
							 '<th>NOMBRES</th>'+
							 '<th>RAZON</th>'+
							 '<th>CELULAR</th>'+
							 '<th>VEHICULO</th>'+
							 '<th>PLACA</th>'+
							 '<th>DPTO</th>'+
							 '<th>CIUDAD</th>'+
                        '</thead>'+
					   '</tr>';
		   for(var i=0; i<=data.length-1; i++){
			   tabla+='<tr onclick="EditarTransportador(this);">'+ 
			           '<td style="display:none;">'+data[i].TEXTO_ORGANIZACION+'</td>'+
					   '<td>'+data[i].TEXTO_OFICINA+'</td>'+
					   '<td>'+data[i].NIT+'</td>'+
					   '<td>'+data[i].NOMBRES+'</td>'+
					   '<td>'+data[i].RAZON_COMERCIAL+'</td>'+
					   '<td>'+data[i].CELULAR+'</td>'+
					   '<td>'+data[i].VEHICULO+'</td>'+
					   '<td>'+data[i].PLACA+'</td>'+
					   '<td>'+data[i].DPTO+'</td>'+
					   '<td>'+data[i].MPIO+'</td>'+
					   '<td style="display:none;">'+data[i].ORGANIZACION_VENTAS+'</td>'+
					   '<td style="display:none;">'+data[i].OFICINA_VENTAS+'</td>'+
					   '<td style="display:none;">'+data[i].DPTO_CODIGO+'</td>'+
					   '<td style="display:none;">'+data[i].MPIO_CODIGO+'</td>'+
					   '<td style="display:none;">'+data[i].ID+'</td>'+
					   '<td style="display:none;">'+data[i].BLOQUEO_PLANILLA+'</td>'+
					   '<td style="display:none;">'+data[i].TIPO_T_ID+'</td>'+
					 '</tr>';
		   }
		   tabla+='</tbody></table>';
		   $("#dvResult").html(tabla);
		   $("#dvListaTransportadores").modal('show');
		 }else{
	       $("#dvResult").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
		   $("#dvListaTransportadores").modal('show');
		 }
	   }
	});
}
function EditarTransportador(ob){
	var obj = $(ob).find('td');
	$("#Nit").val(obj.eq(2).html());
	$("#Nombres").val(obj.eq(3).html());
	$("#Razon").val(obj.eq(4).html());
	$("#Celular").val(obj.eq(5).html());
	$("#Vehiculo").val(obj.eq(6).html());
	$("#Placas").val(obj.eq(7).html());
	$("#Oficina").val($.trim(obj.eq(11).html()));
	$("#dpto").val($.trim(obj.eq(12).html()));
	Ciudades();
	$("#mpio").val($.trim(obj.eq(13).html()));
	$("#TxtIdTransport").val($.trim(obj.eq(14).html()));
	$("#BloqueoPlanilla").val($.trim(obj.eq(15).html()));
	$("#SlcTipoT").val($.trim(obj.eq(16).html()));
	$("#dvListaTransportadores").modal('hide');
	$("#btn_eliminar").show();
}
function Departamentos(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Solicitudes.php",
		async:false,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_DEPARTAMENTOS'
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].DEPARTAMENTO+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#dpto").html(option);
			Ciudades();
		}
 });
}
function Ciudades(){
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Solicitudes.php",
		async:false,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){},
		data: {
		   op:'B_CIUDADES',
		   dpto:$("#dpto").val()
		},
		success: function(data){
			option ='';
			for(var i=0; i<=data.length-1; i++){
				option +='<option value="'+data[i].CIUDAD+'">'+data[i].DESCRIPCION+'</option>';
			}
			$("#mpio").html(option);
		}
 });
}
function EliminarTransportador(){
	var id = $("#TxtIdTransport").val();
	if(id!=0){
		$.ajax({
				type: "POST",
				encoding:"UTF-8",
				url: "../models/Transportadores.php",
				async:false,
				dataType: "html",
				error: function(OBJ, ERROR, JQERROR){
				 alert(JQERROR);
				},
				beforeSend: function(){},
				data: {
				   op :'D_TRANSPORTADOR',
				   id : id
				},
				success: function(data){
					if(parseInt(data)>0){
					   swal('Excelente!','Registro eliminado exitosamente.','success');
					   Limpiar();
					}else{
					   swal('Oops!','No se pudo eliminar el registro! \n'+data,'warning');
					}
				}
		 });
	}

}