$(function(){
	 GrupoArticulos();
	 var option = '';
	 option = OficinasVentas('S');
	 $("#Oficina").html(option);
	 
     var listas = '';
	 for(var i=1; i<100; i++){
	  var ln = (String(i)).length;
	  var op = '';  
	  if(ln == 1){op='0'+String(i);}else{op=i;}
	  listas += '<option value="'+op+'">'+op+'</option>';
	 }
	 $("#Lista").html(listas);
	 
	 if($("#RolesId").val()==9 || $("#RolesId").val()==11){
		$(".td_boni").html("");
		$(".td_grupos").html(""); 
	 }
});
function GrupoArticulos(){
	$.ajax({
		encoding:"UTF-8",
		url: "../models/RptListasPrecios.php",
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
			
			if($("#RolesId").val()==9 || $("#RolesId").val()==11){
			  $("#Grupo").html(option);
			}else{
				for(var i=0; i<=data.length-1; i++){
				  option += '<option value="'+data[i].GRUPO_ARTICULO+'">'+data[i].DESCRIPCION1+'</option>'
				}
				$("#Grupo").html(option);
			}
			
		}
	});
}
function Consultar(){
	
	if($("#RolesId").val()==9 || $("#RolesId").val()==11){
	  opc="B_LISTAS_OP";	
	}else{
	  opc="B_LISTAS";	
	}
	
 $.ajax({
	encoding:"UTF-8",
	url: "../models/RptListasPrecios.php",
	global: false,
	type: "POST",
	error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
	},
	data : ({ 
		
	 op:opc,
	 oficina : $("#Oficina").val(),
	 lista   : $("#Lista").val(),
	 stock   : $("#stock").val(),
	 ctrl    : $("#controlados").val(),
	 inst    : $("#instucionales").val(),
	 grupo   : $("#Grupo").val(),
	 bon     : $("#bonificados").val(),
	 dcto    : $("#descuentos").val()
	 
	}),
	beforeSend: function () {
		  LoadImg('CONSULTANDO INFORMACION...');
	},
	dataType: "json",
	async:true,
	success: function(data){ //$("#resultados").html(data);return false;	
		console.log(data);
	 if($("#RolesId").val()==9 || $("#RolesId").val()==11){
		    var tabla = '<table class="form" align="center" id="tdListas">'+
	                '<thead>'+
					 '<tr>'+
					   '<th>Oficina</th>'+
					   '<th>Codigo</th>'+
					   '<th>Descripcion</th>'+
					   '<th>Grupo Articulo</th>'+
					   '<th>IVA</th>'+
					   '<th>V. Unitario</th>'+
					   '<th>Stock</th>'+
					 '</tr>'+
					'</thead>'+
					'<tbody>';
	 }else{
		      var tabla = '<table class="form" align="center" id="tdListas" width="100%">'+
	                '<thead>'+
					 '<tr>'+
					   '<th>#</th>'+
					   '<th>Oficina</th>'+
					   '<th>Codigo</th>'+
				  	   '<th>Codigo EAN</th>'+
					   '<th>Descripcion</th>'+
					   '<th>Grupo Articulo</th>'+
				       '<th>Descripcion Grupo</th>'+
					   '<th>IVA</th>'+
					   '<th>DCTO</th>'+
					   '<th>V. Unitario</th>'+
					   '<th>V. Neto</th>'+
					   '<th>Stock</th>'+
					   '<th>Codigo BON</th>'+
					   '<th>Descripcion BON</th>'+
					   '<th>Stock</th>'+
					   '<th>Oferta</th>'+
					   '<th>Inicio Oferta</th>'+
					   '<th>Fin Oferta</th>'+
					 '</tr>'+
					'</thead>'+
					'<tbody>';
	 }
	 
	  for(var i=0; i<=data.length-1; i++){
		  
		  if($("#RolesId").val()==9 || $("#RolesId").val()==11){
              tabla+='<tr>'+
		           '<td>'+data[i].oficina_ventas+'</td>'+
		           '<td>'+data[i].codigo_material+'</td>'+
				   '<td>'+data[i].descripcion+'</td>'+
				   '<td>'+data[i].grupo_articulos+'</td>'+
				   '<td>'+data[i].iva+'</td>'+
				   '<td>'+formatNum(data[i].valor_unitario,'$')+'</td>'+
				   '<td>'+data[i].stock+'</td>'+
				 '</tr>';			  
		  }else{
		  tabla+='<tr>'+
		           '<td>'+i+'</td>'+
		           '<td>'+data[i].oficina_ventas+'</td>'+
		           '<td>'+data[i].codigo_material+'</td>'+
			  	   '<td>'+data[i].codigo_ean+'</td>'+
				   '<td>'+data[i].descripcion+'</td>'+
				   '<td>'+data[i].grupo_articulos+'</td>'+
			       '<td>'+data[i].desc_grupo_articulos+'</td>'+
				   '<td>'+data[i].iva+'</td>'+
				   '<td>'+data[i].descuento+'</td>'+
				   '<td>'+formatNum(data[i].valor_unitario,'$')+'</td>'+
				   '<td>'+formatNum(data[i].valor_neto,'$')+'</td>'+
				   '<td>'+data[i].stock+'</td>'+
				   '<td>'+data[i].cod_boni+'</td>'+
				   '<td>'+data[i].desc_boni+'</td>'+
				   '<td>'+data[i].stock_b+'</td>'+
				   '<td>'+data[i].mecanica+'</td>'+
				   '<td>'+data[i].fecha_ini+'</td>'+
				   '<td>'+data[i].fecha_fin+'</td>'+
				 '</tr>';
	           }
	  }//for
	     tabla+='</tbody></table>';
		 $("#resultados").html(tabla);
		theTable = $("#tdListas");
		$("#filtro").keypress(function(e) {
			if (e.which == 13) {
		       $.uiTableFilter(theTable, this.value);
			}
		});
		$("#filtro").focusout(function() {
		       $.uiTableFilter(theTable, this.value);
		});
	}
 }).always(function(data){
	 UnloadImg()
 });
}


function PhpExcel() {
    var parametros = {
        oficina: $("#Oficina").val(),
        lista: $("#Lista").val(),
        stock: $("#stock").val(),
        ctrl: $("#controlados").val(),
        inst: $("#institucionales").val(),
        grupo: $("#Grupo").val(),
        bon: $("#bonificados").val(),
        dcto: $("#descuentos").val(),
        stockBon: $("#stockBon").val()
    };
console.log({parametros});
    var url = "../resources/Excel/ExcelListasPrecios.php?" + $.param(parametros);
    window.open(url, "_self");
}

function LoadImg(texto){
	 html = '<center>'
    + '<figure><img src="../resources/icons/preloader.gif" class="img-responsive"/></figure>'
    + '<figcaption>' + texto + '</figcaption>'
    + '</center>';
  $(".centrado-porcentual").html(html);
  $(".form-control").attr("disabled", true);
  $(".centrado-porcentual").show();
  $("#Bloquear").show();
}
function UnloadImg(){
	$("#Bloquear").hide();
	$(".centrado-porcentual").hide();
	$(".form-control").attr("disabled",false);
}