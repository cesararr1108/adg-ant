
const obtenerZonasVentas =async (oficina)=>{
	
	data={
		link : "../models/Clientes_fidelizados.php",
		op   : 'zonas',
		oficina
	}
	const zonas =await enviarPeticion(data);
	
	p='<option value="">Todas</option>';
	
	zonas.forEach(zona=>{
		p+=`<option value="${zona.zona_ventas}">${zona.zona_ventas}-${zona.zona_descripcion}</option>`
	})
	$("#zonas_ventas").html(p);
}

function Limpiar(){
    carga_anios('ano');
	carga_mes('mes');
	$("#TxtOficina").html(OficinasVentas('N'));
	$("#dvResult").html('');
};
//funcion que carga la imagen de "cargando..."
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
function Consultar_fidelizados_resumen(){
	var ano = $("#ano").val();
	var org = $("#Organizacion").val();
	var ofi = $("#TxtOficina").val();
	var mes = $("#mes").val();
	var zona =$("#zonas_ventas").val();
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Clientes_fidelizados.php",
		async:true,
		dataType: "json",
		beforeSend: function(){
		  LoadImg('CARGANDO INFORMACION...');  
		},
		data: {
		   op       : 'Consultar_fidelizados_resumen',
		   ano : ano, 
		   mes : mes, 
		   ofi : ofi, 
		   org : org,
		   zona : zona
		},
		success: function(data){
			//console.log(data)
		   if(data!='' && data !=null){
 				var cont    = 0;
			    var g_total = 0;
			    var detalle = '';
			    var style   = '';
				for(var i=0; i<=data.length-1; i++){
					if(parseFloat(data[i].TOTAL_MES) == 0){
						style = 'style="background:red;"'
					}else{
						style = '';
					}
					detalle+='<tr>'+
							  
						      '<td>'+data[i].ZONA+'</td>'+
						      '<td>'+data[i].ZONA_DESCRIPCION+'</td>'+
							  '<td class="alert-danger">'+data[i].clasificacion+'</td>'+
							  '<td class="alert-info">'+data[i].grupo1+'</td>'+
							  '<td class="alert-warning">'+data[i].grupo2+'</td>'+
							  '<td class="alert-primary">'+data[i].grupo3+'</td>'+
							  '<td class="alert-success">'+data[i].grupo4+'</td>'+
							  '<td>'+data[i].CODIGO_SAP+'</td>'+
							  '<td>'+data[i].NOMBRES+'</td>'+
							  
							  '<td>'+formatNum(data[i].VALOR,'$')+'</td>'+
						      '<td '+style+'>'+formatNum(data[i].TOTAL_MES,'$')+'</td>'+
							'</tr>';
					cont++;
				    g_total+=data[i].VALOR;

				}
				 var tabla ='<table class="table" width="100%">'+
							 '<thead>'+ 
							  '<tr>'+
							   '<th>N° CLIENTES</th>'+
							   '<th>'+cont+'</th>'+
							   '<th colspan="9">'+formatNum(g_total,'$')+'</th>'+
							  '</tr>'+
							  '<tr>'+
					           '<th>ZONA</th>'+
					           '<th>ZONA-DESCRIPCION</th>'+
					 		   '<th>CLASIFICACION</th>'+
							   '<th>GRUPO1</th>'+
							   '<th>GRUPO2</th>'+
							   '<th>GRUPO3</th>'+
							   '<th>GRUPO4</th>'+
							   '<th>CODIGO</th>'+
							   '<th>NOMBRES</th>'+ 
							   '<th>VALOR</th>'+
					           '<th>MES.SIGUIENTE</th>'+
							  '</tr>'+
							 '</thead>'+
 							 '<tbody>'+
					          detalle+
							 '</tbody>'+
					 		 '<tfoot>'+
					 			 '<td colspan="9"></td>'+
					 			 '<td>'+formatNum(g_total,'$')+'</td>'+
					 		 '</tfoot>'+
							'</table>';
				$("#dvResult").html(tabla);
			}else{
			    $("#dvResult").html("<h3>No existen resultados en los parametros de Busqueda ingresados</h3>");
			}
		}
	}).done(function() {
	  UnloadImg();
   })
	.fail(function(e){
		console.error(e)
	})
} 

function Consultar_fidelizados_detalle(){
	var ano = $("#ano").val();
	var org = $("#Organizacion").val();
	var mes = $("#mes").val();
	var ofi = $("#TxtOficina").val();
	var zona =$("#zonas_ventas").val()
	
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Clientes_fidelizados.php",
		async:true,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
		 alert(JQERROR);
		},
		beforeSend: function(){
		  LoadImg('CARGANDO INFORMACION...');  
		},
		data: {
		   op       : 'Consultar_fidelizados_detalle',
		   ano : ano, 
		   mes : mes, 
		   ofi : ofi, 
		   org : org,
		   zona:zona
		},
		success: function(data){
			console.log(data)
		   if(data!='' && data !=null){
 			    var cont    = 0;
			    var g_total = 0;
			    var detalle = '';
			    var style   = ''; 
			   
			   
			   let total_ene=0;
			   let total_feb=0;
			   let total_mar=0;
			   let total_abr=0;
			   let total_may=0;
			   let total_jun=0;
			   let total_jul=0;
			   let total_ago=0;
			   let total_sep=0;
			   let total_oct=0; 
			   let total_nov=0;
			   let total_dic=0;
			   
				for(var i=0; i<=data.length-1; i++){
					if(parseFloat(data[i].TotalMesSig) == 0){
						style = 'style="background:red;"'
					}else{
						style = '';
					}
					
					
					if(isNaN(parseFloat(data[i].Ene))){
					      console.log(parseFloat(data[i].Ene));
					}
					
					total_ene+=parseFloat(data[i].Ene);
					total_feb+=parseFloat(data[i].Feb);
					total_mar+=parseFloat(data[i].Mar);
					total_abr+=parseFloat(data[i].Abr);
					total_may+=parseFloat(data[i].May);
					total_jun+=parseFloat(data[i].Jun);
					total_jul+=parseFloat(data[i].Jul);
					total_ago+=parseFloat(data[i].Ago);
					total_sep+=parseFloat(data[i].Sep);
					total_oct+=parseFloat(data[i].Oct);
					total_nov+=parseFloat(data[i].Nov);
					total_dic+=parseFloat(data[i].Dic);
					
					detalle+='<tr>'+
							  '<td>'+data[i].CODIGO+'</td>'+
							  '<td>'+data[i].NOMBRES+'</td>'+
						      '<td>'+data[i].ZONA_VENTAS+'</td>'+
							  '<td>'+data[i].ZONA_DESCRIPCION+'</td>'+
							  '<td class="alert-danger">'+data[i].clasificacion+'</td>'+
							  '<td class="alert-info">'+data[i].grupo1+'</td>'+
							  '<td class="alert-primary">'+data[i].grupo2+'</td>'+
							  '<td class="alert-warning">'+data[i].grupo3+'</td>'+
							  '<td class="alert-success">'+data[i].grupo4+'</td>'+
							  '<td>'+formatNum(data[i].Ene,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Feb,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Mar,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Abr,'$')+'</td>'+
							  '<td>'+formatNum(data[i].May,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Jun,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Jul,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Ago,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Sep,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Oct,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Nov,'$')+'</td>'+
							  '<td>'+formatNum(data[i].Dic,'$')+'</td>'+
							  '<td '+style+'>'+formatNum(data[i].TotalMesSig,'$')+'</td>'+
						      '<td>'+formatNum(data[i].Total,'$')+'</td>'+
							'</tr>';
					cont++;
					g_total+=data[i].Total;
				}
				 var tabla ='<table class="table" width="100%">'+
							 '<thead>'+ 
							  '<tr>'+
							   '<th>CLIENTES</th>'+
							   '<th>'+cont+'</th>'+
							   '<th>TOTAL</th>'+
							   '<th colspan="20">'+formatNum(g_total,'$')+'</th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>CODIGO</th>'+
							   '<th>NOMBRES</th>'+
					           '<th>ZONA</th>'+
							   '<th>ZONA DESCRIPCION</th>'+
					 		   '<th >CLASIFICACION</th>'+
							   '<th >GRUPO1</th>'+
							   '<th >GRUPO2</th>'+
							   '<th >GRUPO3</th>'+
							   '<th >GRUPO4</th>'+
							   '<th>ENERO<br><label class="valor_total_head">'+formatNum(total_ene,'$')+'</label></th>'+
							   '<th>FEBRERO<br><label class="valor_total_head">'+formatNum(total_feb,'$')+'</label></th>'+
							   '<th>MARZO<br><label class="valor_total_head">'+formatNum(total_mar,'$')+'</label></th>'+
							   '<th>ABRIL<br><label class="valor_total_head">'+formatNum(total_abr,'$')+'</label></th>'+
							   '<th>MAYO<br><label class="valor_total_head">'+formatNum(total_may,'$')+'</label></th>'+
							   '<th>JUNIO<br><label class="valor_total_head">'+formatNum(total_jun,'$')+'</label></th>'+
							   '<th>JULIO<br><label class="valor_total_head">'+formatNum(total_jul,'$')+'</label></th>'+
							   '<th>AGOSTO<br><label class="valor_total_head">'+formatNum(total_ago,'$')+'</label></th>'+
							   '<th>SEPTIEMBRE<br><label class="valor_total_head">'+formatNum(total_sep,'$')+'</label></th>'+
							   '<th>OCTUBRE<br><label class="valor_total_head">'+formatNum(total_oct,'$')+'</label></th>'+
							   '<th>NOVIEMBRE<br><label class="valor_total_head">'+formatNum(total_nov,'$')+'</label></th>'+
							   '<th>DICIEMBRE<br><label class="valor_total_head">'+formatNum(total_dic,'$')+'</label></th>'+
					           '<th>MES SIGUIENTE</th>'+
							   '<th>TOTAL</th>'+
							  '</tr>'+
							 '</thead>'+
 							 '<tbody>'+detalle+
							 '</tbody>'+
					 		 '<tfoot>'+
					 			'<td colspan="4"></td>'+
					 			   '<td>'+formatNum(total_ene,'$')+'</td>'+
								   '<td>'+formatNum(total_feb,'$')+'</td>'+
								   '<td>'+formatNum(total_mar,'$')+'</td>'+
								   '<td>'+formatNum(total_abr,'$')+'</td>'+
								   '<td>'+formatNum(total_may,'$')+'</td>'+
								   '<td>'+formatNum(total_jun,'$')+'</td>'+
								   '<td>'+formatNum(total_jul,'$')+'</td>'+
								   '<td>'+formatNum(total_ago,'$')+'</td>'+
								   '<td>'+formatNum(total_sep,'$')+'</td>'+
								   '<td>'+formatNum(total_oct,'$')+'</td>'+
								   '<td>'+formatNum(total_nov,'$')+'</td>'+
								   '<td>'+formatNum(total_dic,'$')+'</td>'+
					 			   '<td></td>'+
					 			   '<td>'+formatNum(g_total,'$')+'</td>'
				 			 '</tfoot>'+
							'</table>';
				$("#dvResult").html(tabla);
			}else{
			    $("#dvResult").html("<h3>No existen resultados en los parametros de Busqueda ingresados</h3>");
			}
		}
	}).done(function() {
	  UnloadImg();
   })
} 


// JavaScript Document
$(function(){
	
   $("#TxtOficina").change(function(){
	   obtenerZonasVentas($(this).val());
   });
	
   obtenerZonasVentas($("#Oficinaventas").val());	
  Limpiar();
});