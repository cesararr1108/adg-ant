function CargarEmpacador(){
  	$.ajax({     
		  url      : "../models/Mensajeros.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			           op:"s_listar_mensajeros",
		               oficina:$("#TxtOficina").val()
					  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data){
			   if(data.length>0){
				   var option = '<option value="0">TODOS</option>';
				   for(var i=0;i<data.length;i++){
				      d=data[i];
					  option+='<option value="'+d.ID+'">'+d.NOMBRES+'</option>';
				   }//for
				   $("#TxtUsuarios").html(option);
			   }else{
			     $("#TxtUsuarios").html('');
			   }
			}
		}).always(function(data){
			console.log(data);
		});;
}
function CargarTransportador(){
  	$.ajax({     
		  url      : "../models/Transportadores.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
			           op:"S_TRANSPORTADOR",
					   org:$("#TxtOrg").val(),
		               ofc:$("#Oficina").val()
					  }),
		  dataType : "json",
		  async    : false,
		  success  : function(data){//alert(data);
			   if(data.length>0){
				   var option = '';
				   for(var i=0;i<data.length;i++){
				      d=data[i];
					  option+='<option value="'+d.ID+'">'+d.NOMBRES+'</option>';
				   }//for
				   $("#TxtUsuarios").html(option);
			   }else{
			     $("#TxtUsuarios").html('');
			   }
			}
		}).always(function(data){
			console.log(data);
		});;
}
//

function CargarDtos(){
     tipo_usr    = $("#TxtTipoEnvio").val();
	 switch (tipo_usr){
		 
		 case "A":
		   id_ser=0;
		 break;
		 case "T":
		   id_ser=$("#TxtUsuarios").val();
		 break;
		 case "M":
		   id_ser=$("#TxtUsuarios").val();
		 break;
	 }
	 
	 org         = $("#TxtOrg").val();
	 ofc         = $("#Oficina").val();	
	 fhini       = $("#fhIni").val();
	 fhfin       = $("#fhFin").val();
	 if($("#n_planilla").val()!=""){
	   n_planilla=$("#n_planilla").val();
	 }else{
		n_planilla= 0;
	 }
	 
	 if($.trim($("#num_fact").val())!=""){
	    n_fact=$("#num_fact").val()	;
	 }else{
		n_fact=0; 
	 }
	 //
 $.ajax({     
			  url      : "../models/Mensajeros.php",
			  global   : false,
			  type     : "POST",
			  data     : ({op        :"P_REPORTE_TRASPORTISTAS_S",
						   id_ser    :id_ser,
						   org       :org,
						   ofc       :ofc,
						   fhini     :fhini,
						   fhfin     :fhfin	,
						   n_planilla:n_planilla,
						   num_fact   :n_fact			   
						}),
			  dataType : "json",
			  async    : true,
			  beforeSend: function(){
			    LoadImg('CONSULTANDO INFORMACIÓN...');  
			  },
			  success  : function(data){ 
			      if(data.length>0){
					        var tb = '<table id="resultados" class="form">'+
									  '<thead>'+
									   '<tr>'+
										 '<th>Oficina</th>'+
										 '<th>Transportista</th>'+
									     '<th>Vehiculo</th>'+
									     '<th>Placa</th>'+
									     '<th>Planilla</th>'+
									     '<th>Guia</th>'+
									     '<th>Creación</th>'+
									     '<th>Hora</th>'+
									     '<th>Inicio</th>'+
									     '<th>Fin</th>'+
									     '<th>Diferencia(Min)</th>'+
									     '<th>Factura</th>'+
									     '<th>Cod. zona</th>'+
									     '<th>Zona</th>'+
									     '<th>Ciudad</th>'+
									     '<th>Contado</th>'+
									     '<th>Crédito</th>'+
									     '<th>N° entregas</th>'+
									     '<th>Minutos/Entrega</th>'+
									     '<th>N° E. efectivas</th>'+
									     '<th>% Flete</th>'+
									     '<th>Valor %Flete</th>'+
									     '<th>Valor Flete</th>'+
									     '<th>Diferencia</th>'+
									     '<th>Total Flete</th>'+
									     '<th>Valor Planilla</th>'+
									     '<th>Devolución</th>'+
									     '<th>Prod%</th>'+
									     '<th>Creado por</th>'+
									     '<th>Desbloqueada</th>'+
									     '<th>Liberador</th>'+
									     '<th>Desbloqueo</th>'+
									     '<th>Hora</th>'+
									    '</tr>'+
								       '</thead>'+
									   '<tbody>';
							transportador="";
							total_flete=0;
							entregas_e =0;
							for(var i=0;i<data.length;i++){
							   d=data[i];
							   
							  
							   //
							   if($.trim(d.estado)=='ENVIADO'){
								    entregas_e=entregas_e+1;
						
							    }
							    if(transportador!=d.transportador && transportador!=""){
								   /* tb+='<tr>'+
								           '<td colspan="10">totales<td>'+
										   '<td >'+entregas_e+'</td>'+
										   '<td>'+formatNum(total_flete,"$")+'</td>'+
										   '<td colspan="10"></td>'+
										'</tr>';
									total_flete  =0;	*/
							   }
							  
							   if(transportador!=d.transportador || transportador==""){
								  /* tb+='<tr>'+
								           '<td colspan="16"><b>'+d.transportador+'</b><td>'+
										'</tr>';*/
										
							   }
							  
							   if($.trim(d.fecha_desbloqueo)=='1900-01-01'){
								   fecha_desbloqueo="--/--/----";
								   hora="";
							   }else{
								   fecha_desbloqueo=d.fecha_desbloqueo; 
								   hora=  d.fecha_desbloqueo.split(" ");
								   hora =hora[1];
							   }
							   prod=0;
							   if(d.total_flete_planilla>0){
								   prod=d.flete*1/d.total_flete_planilla;
								   prod=Math.round(prod*100)/100;
							   }
							   diferencia_fletes=0;
						       diferencia_fletes =Math.round(d.flete-d.valor_pcj_flete_venta);
							   color='';
							   if(diferencia_fletes<0){
								   color='red';
							   }
							   
							   tb+='<tr>'+
							          '<td>'+d.oficina+'</td>'+
									  '<td>'+d.transportador+'</td>'+
									  '<td>'+d.vehiculo+'</td>'+
									  '<td>'+d.placa+'</td>'+
									  '<td>'+d.n_planilla+'</td>'+
									  '<td>'+d.guia+'</td>'+
									  '<td>'+d.fecha+'</td>'+
									  '<td>'+d.hora+'</td>'+
									  '<td>'+d.fecha_inicio+'</td>'+
									  '<td>'+d.fecha_fin+'</td>'+
									  '<td>'+d.diferencia+'</td>'+
									  '<td>'+d.numero_factura+'</td>'+
									  '<td>'+d.cod_zona+'</td>'+
									  '<td>'+d.zona+'</td>'+
									  '<td>'+d.ciudad+'</td>'+
									  '<td>'+formatNum(d.contado,"$")+'</td>'+
									  '<td>'+formatNum(d.credito,"$")+'</td>'+
									  '<td>'+d.entrega+'</td>'+
									  '<td>'+Math.round(d.diferencia/d.entrega)+'</td>'+
									  '<td>'+d.estado+'</td>'+
									  '<td>'+parseFloat(d.flete_pcj)+'%</td>'+
									  '<td>'+formatNum(parseFloat(d.valor_pcj_flete_venta),'$')+'</td>'+
									  '<td>'+formatNum(d.flete,"$")+'</td>'+
									  '<td style="color:'+color+'">'+formatNum(diferencia_fletes,"$")+'</td>'+
									  '<td>'+formatNum(d.flete*1,"$")+'</td>'+
									  '<td>'+formatNum(d.total_flete_planilla,'$')+'</td>'+
									  '<td>'+d.devoluciones+'</td>'+
									  '<td>'+prod+'%</td>'+/*PRODUCTIVIDAD*/
									  '<td>'+d.usuario_creacion+'</td>'+
									  '<td>'+d.usuario_fin+'</td>'+
									  '<td>'+d.usuario_lib+'</td>'+
									  '<td>'+fecha_desbloqueo+'</td>'+
									  '<td>'+d.hora_desbloqueo+'</td>'+
									'</tr>';
									 total_flete=total_flete+parseFloat(d.flete);
									if(transportador!=d.transportador){
									  
									  entregas_e=0;
									  transportador=d.transportador;
									}
							
									if(i==data.length-1){
										if($.trim(d.estado)=='ENVIADO'){
											entregas_e=entregas_e+1;
								
										}									
									}
					  }//for
					  tb+='</tbody>';
				      $("#result").html(tb);
					  $("#resultados").tableExport({
								formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
								position: 'botton',  // Posicion que se muestran los botones puedes ser: (top, bottom)
								bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
								fileName: "Gestion Transportistas",    //Nombre del archivo 
							});
				  }//
				   else{
				      $("#result").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+									                                        '</div>');
				   
				  }
			  }
 }).always(function(data){
	UnloadImg();
	console.log(data); 
 });
}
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
$(function(){
$("#TxtTipoEnvio").change(function(){
    if($(this).val() == 'A'){
	  $("#TxtUsuarios").empty();
	  $("#trUsuario").hide();
	}else{
	    if($(this).val() =='T'){
			CargarTransportador();
		}else{
			CargarEmpacador();
		}
		$("#trUsuario").show();
	}
});

	
$('#fhFin,#fhIni').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'yy/mm/dd',
		 width:100,
		 heigth:100
 }).datepicker("setDate", new Date());
$("#consultar").click(function(){
  CargarDtos(); 
});
  
    var p = OficinasVentas('N')
  $("#Oficina").html(p);

 
});