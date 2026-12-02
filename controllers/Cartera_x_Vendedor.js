$(function(){
   $("#SlcOficina").html(OficinasVentas('N'));
   $("#SlcOficina").change(function(){
     ZonasVentas()
   });
   ZonasVentas()
	
});
/*function ZonasVentas(){
	var oficina = $("#SlcOficina").val();
	oficina = oficina.substr(0,2);

    $.ajax({
			type    : "POST",
			encoding: "UTF-8",
			url     : "../models/Presupuesto.php",
			async   : false,
			dataType: "json",
			error   : function(OBJ, ERROR, JQERROR){
			},
			beforeSend : function(){
			},
			data: {
				op : "s_zonas_venta",
				oficina:oficina
			},
			success: function(data){
			    var zonas = '';
			   for(var i=0;i<data.length;i++){
				   zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
			   }//for	
			   $("#SlcVendedores").html(zonas);	
			}
	}).fail(function(data){
		console.error(data);
	});
}*/
function PermisosZonas(){
	var rol = $("#TxtRolId").val();
	var sw  = 0;
	$.ajax({
		type    : "POST",
		encoding: "UTF-8",
		url     : "../models/PW-SAP.php",
		async   : false,
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		},
		beforeSend : function(){
		},
		data: {
			op  : "S_PERMISO_ZONA",
			rol : rol
		},
		success: function(data){
			if(data.length > 0){sw = 1}
		}
	}).fail(function(data){
	console.error(data);
	});
	return sw;
}
function ZonasVentas(){
	
	var sw    = PermisosZonas();
	var idUsr = $("#TxtIdu").val();
    $.ajax({
			type    : "POST",
			encoding: "UTF-8",
			url     : "../models/PW-SAP.php",
			async   : false,
			dataType: "json",
			error   : function(OBJ, ERROR, JQERROR){
			},
			beforeSend : function(){
			},
			data: {
				op    : "S_ZONAS_VENTA",
				sw    : sw,
				idUsr : idUsr
			},
			success: function(data){
			  console.log(data);
			   var zonas = '';
			   if(data.length > 0){
				   if(sw == 1){
					 zonas = '<option value="0">000000 - TODAS</option>'; 
				   }
				   for(var i=0;i<data.length;i++){
					   zonas+='<option value="'+data[i].zona+'">'+data[i].zona+' - '+data[i].descripcion+'</option>';
				   }//for	
			   }else{
			     zonas = '<option value="999999">NO TIENE ZONA ASIGNADA SOLICITAR AL ADMINISTRADOR</option>';
			   }
			   $("#SlcVendedores").html(zonas);
			}
	}).fail(function(data){
		console.error(data);
	});
}

function ConsultarCartera(){
 var cod = $("#SlcVendedores").val();
 var org = $("#Organizacion").val();
 $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Cartera_x_Vendedor.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 UnloadImg();
		 swal('Se perdio su conexión mientras se consultaba',ERROR+' - '+JQERROR,'error');
		 
		},
		beforeSend: function(){
		  LoadImg('Cargando Cartera');
		},
		data: {
			op  : 'S_CARTERA_X_VENDEDOR',
			org : org,
			cod : cod
		},
		success: function(data){
		//alert(data); return false;
			  if(data!='' && data !=null){
							var tabla = '';
							var det   = '';
							var total = 0;
							var iva   = 0;
							var neto  = 0;
							var c_sin_vencer = 0;
							var c_1_30 = 0;
							var c_31_60 = 0;
							var c_61_90 = 0;
							var c_91_120 = 0;
							var c_120 = 0;
							for(var i=0; i<=data.length-1; i++){
								  det += '<tr>'+
								              '<td>'+data[i].CLIENTE+'</td>'+
											  '<td>'+data[i].NOMBRE_CLIENTE+'</td>'+
											  '<td>'+data[i].RAZON_CLIENTE+'</td>'+
											  '<td>'+data[i].CIUDAD+'</td>'+
											  '<td>'+data[i].DEPARTAMENTO+'</td>'+
											  '<td>'+data[i].DIRECCION+'</td>'+
											  '<td>'+data[i].RESPONSABLE_PAGO+'</td>'+
											  '<td>'+data[i].CONDICION_PAGO+'</td>'+
											  '<td>'+data[i].SOCIEDAD+'</td>'+
											  '<td>'+data[i].DESCUENTO+'</td>'+
											  '<td>'+data[i].DIAS+'</td>'+
											  '<td>'+data[i].NUMERO_DOCUMENTO+'</td>'+
											  '<td>'+data[i].FECHA_BASE+'</td>'+
											  '<td>'+data[i].FECHA_PAGO+'</td>'+
											  '<td>'+data[i].DEMORA+'</td>'+
											  '<td>'+data[i].REFERENCIA+'</td>'+
											  '<td>'+data[i].CLASE_DOCUMENTO+'</td>'+
											  '<td>'+data[i].TEXTO+'</td>'+
											  '<td>'+data[i].FECHA_FACTURA+'</td>'+
											  '<td>'+formatNum(data[i].TOTAL)+'</td>'+
											  '<td>'+formatNum(data[i].VLR_IVA)+'</td>'+
											  '<td>'+formatNum(parseFloat(data[i].TOTAL))+'</td>'+
											  '<td>'+formatNum(parseFloat(data[i].VNETO)+parseFloat(data[i].BASE_PP))+'</td>'+
											  '<td>'+formatNum(data[i].C_SIN_VENCER)+'</td>'+
											  '<td>'+formatNum(data[i].C_1_30)+'</td>'+
											  '<td>'+formatNum(data[i].C_31_60)+'</td>'+
											  '<td>'+formatNum(data[i].C_61_90)+'</td>'+
											  '<td>'+formatNum(data[i].C_91_120)+'</td>'+
											  '<td>'+formatNum(data[i].C_120)+'</td>'+
											  '<td>'+formatNum(data[i].ZONA_VENTAS)+'</td>'+
											  '<td>'+formatNum(data[i].ZONA_DESCRIPCION)+'</td>'+
											'</tr>';
									 total        += parseFloat(data[i].TOTAL);
									 iva          += parseFloat(data[i].VLR_IVA);
									 neto         += parseFloat(data[i].TOTAL)-parseFloat(data[i].VLR_IVA);
									 c_sin_vencer += parseFloat(data[i].C_SIN_VENCER);
									 c_1_30       += parseFloat(data[i].C_1_30);
									 c_31_60      += parseFloat(data[i].C_31_60);
									 c_61_90      += parseFloat(data[i].C_61_90);
									 c_91_120     += parseFloat(data[i].C_91_120);
									 c_120        += parseFloat(data[i].C_120);
							}
						  tabla ='<table class="table" id="tdResult" align="center" width="100%">'+
										  '<thead>'+
											'<tr>'+
											 '<th>CODIGO</th>'+
											 '<th>NOMBRES</th>'+
											 '<th>RAZON</th>'+
											 '<th>CIUDAD</th>'+
											 '<th>DPTO</th>'+
											 '<th>DIRECCION</th>'+
											 '<th>PAGADOR</th>'+
											 '<th>CONDICION</th>'+
											 '<th>SOCIEDAD</th>'+
											 '<th>DCTO</th>'+
											 '<th>DIAS</th>'+
											 '<th>N° DOC</th>'+
											 '<th>FH BASE</th>'+
											 '<th>FH PAGO</th>'+
											 '<th>DEMORA</th>'+
											 '<th>REF</th>'+
											 '<th>CLASE</th>'+
											 '<th>TEXTO</th>'+
											 '<th>FECHA FACTURA</th>'+
											 '<th>VLR TOTAL</th>'+
											 '<th>VLR IVA</th>'+
											 '<th>VLR NETO</th>'+
											 '<th>VLR BASE PP</th>'+
											 '<th>SIN VENCER</th>'+
											 '<th>1_30</th>'+
											 '<th>31_60</th>'+
											 '<th>61_90</th>'+
											 '<th>91_120</th>'+
											 '<th>120</th>'+
											 '<th>ZONA</th>'+
											 '<th>ZONA TEXTO</th>'+
											'</tr>'+
											'<tr style="font-size:25px;">'+
										     '<th colspan="19">TOTALES POR TIPOS</th>'+
											 '<th>'+formatNum(total)+'</th>'+
											 '<th>'+formatNum(iva)+'</th>'+
											 '<th>'+formatNum(neto)+'</th>'+
											 '<th>-</th>'+
											 '<th>'+formatNum(c_sin_vencer)+'</th>'+
											 '<th>'+formatNum(c_1_30)+'</th>'+
											 '<th>'+formatNum(c_31_60)+'</th>'+
											 '<th>'+formatNum(c_61_90)+'</th>'+
											 '<th>'+formatNum(c_91_120)+'</th>'+
											 '<th>'+formatNum(c_120)+'</th>'+
											 '<th colspan="2"></td>'+
											'</tr>'+
										  '</thead>'+
										  '<tbody>'+ det+'</tr>'+
										  '</tbody>'+
										  '<thead>'+
										    '<tr style="font-size:25px;">'+
										     '<th colspan="19">TOTALES POR TIPOS</th>'+
											 '<th>'+formatNum(total)+'</th>'+
											 '<th>'+formatNum(iva)+'</th>'+
											 '<th>'+formatNum(neto)+'</th>'+
											 '<th>-</th>'+
											 '<th>'+formatNum(c_sin_vencer)+'</th>'+
											 '<th>'+formatNum(c_1_30)+'</th>'+
											 '<th>'+formatNum(c_31_60)+'</th>'+
											 '<th>'+formatNum(c_61_90)+'</th>'+
											 '<th>'+formatNum(c_91_120)+'</th>'+
											 '<th>'+formatNum(c_120)+'</th>'+
											 '<th colspan="2"></td>'+
											'</tr>'+
										  '</thead>'+
										  '</table>';
					$("#result").html(tabla);	
			  }else{
				$("#result").html('<h3>No existen registros para las condiciones seleccionadas</h3>');
			  }
			  UnloadImg();
		}
	}).fail(function(data){
	  console.log(data);
	});
}
function Exportar(){
  fnExcelReport('tdResult');
}
function ExportarDirecto(){
  var cod = $("#SlcVendedores").val();
  var org = $("#Organizacion").val();
  window.open("../resources/Excel/ExcelCartera_x_Vendedor.php?cod="+cod+"&org="+org,"_blank");
}
function LoadImg(texto){
	 html='<center>'+
			'<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'+ 
		    '<figcaption>'+texto+'</figcaption>'+
	      '</center>';
	$(".centrado-porcentual").html(html);
	$(".form-control").attr("disabled",true);
	$(".centrado-porcentual").show();
	$("#Bloquear").show();
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
}
