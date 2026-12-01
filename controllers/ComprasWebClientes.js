$(function(){
	carga_anios('SlcAnio');	
	//carga_mes('SlcMes');
	var ofc =  OficinasVentas('N');
	$("#SlcOficina").html(ofc);
	
	/*$("#SlcOficina").change(function(){
	 ZonasVentas( $(this).val() );
    })
   ZonasVentas($("#SlcOficina").val());*/
   $("#Consultar").click(function(){
	   ConsultarClientes();
   })
});

//funciones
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
	return ;
}
//Funcion para carga de zonas de ventas para consulta de pedidos
function PermisosZonas(){
	var rol = $("#Rol").val();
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
function ZonasVentas(oficina){
	
	var sw    = PermisosZonas();

	var idUsr = $("#TxtIdu").val();
    $.ajax({
			type    : "POST",
			url     : "../models/Presupuesto.php",
			async   : false,
			dataType: "json",
			beforeSend : function(){
			},
			data: {
				op    : "S_ZONAS_VENTA",
				sw    : sw,
				idUsr : idUsr,
				oficina:oficina
			},
			success: function(data){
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
			   $("#SlcZonas").html(zonas);
			}
	}).fail(function(data){
		console.error(data);
	});
}

function ConsultarClientes(){
	var anio     = $.trim($("#SlcAnio").val());
	var oficina  = $.trim($("#SlcOficina").val());
	
	$.ajax({     
		  url: "../models/ComprasWebClientes.php",
			global: false,
			type: "POST",
			data : ({
				op      : "19",
				anio    : anio,
				oficina : oficina
			}),
			beforeSend: function(){
			  LoadImg('Cargando, tenga presente que esta consulta es costosa, por lo que puede demorar mas del tiempo normal...')
			},
			dataType: "json",
			async:true,
			success: function(data){ 
	
				  if(data!=null){
					  if(data.length>0){
						  var tr='<table class="form" width="100%" id="TrClientesFidelizados">'+
                                   '<thead>'+
                                     '<tr>'+
									    '<th>ZONA</th>'+
										'<th>DESCRIPCION</th>'+
										'<th>CODIGO</th>'+
										'<th>NOMBRES</th>'+
										'<th>RAZON</th>'+
										'<th>USUARIO</th>'+
										'<th>ESTADO</th>'+
										'<th>VENTA_AÑO_ACT</th>'+
							            '<th>VENTA_AÑO_ANT</th>'+
							            '<th>VARIACION</th>'+
							            '<th>PARTICIPACION</th>'+
							            '<th>PROMEDIO_WEB_TRIMESTRE</th>'+
							            '<th>CLASIFICACION_WEB</th>'+
										'<th>ENERO</th>'+
										'<th>FEBRERO</th>'+
							            '<th>MARZO</th>'+
									    '<th>ABRIL</th>'+
									    '<th>MAYO</th>'+
									    '<th>JUNIO</th>'+
									    '<th>JULIO</th>'+
									    '<th>AGOSTO</th>'+
									    '<th>SEPTIEMBRE</th>'+
									    '<th>OCTUBRE</th>'+
									    '<th>NOVIEMBRE</th>'+
									    '<th>DICIEMBRE</th>'+
							         '</tr>'+
                                   '</thead>'+
                                  '<tbody>';
						  var ejec_mes      = 0;
						  var ejec_ano      = 0;
						  var ejec_ano_ant  = 0;
						  var ejec_mes_ant  = 0;
						  var ejec_ano_act  = 0;
						  var ejec_mes_act  = 0;
						  var variacion_mes = 0;
						  var variacion_ano = 0;
						  var cli_con_user  = 0;
						  var cli_sin_user  = 0;
						  var cli_con_com   = 0;
						  var cli_sin_com   = 0;
						  var presupuesto_anio = 0;
						  var presupuesto_mes  = 0;
						  const fechaActual = new Date();
						  const mesActual = fechaActual.getMonth() + 1;
						  var fidelizados = 0;
						  var venta_general_anio = 0;
					      var venta_general_mes  = 0;
						  
						  
						  for(var i=0;i<data.length;i++){
							  var datos = data[i];
							  var cont  = 0;
							  if(parseFloat(datos.VENTA_MES_01) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_02) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_03) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_04) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_05) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_06) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_07) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_08) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_09) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_10) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_11) > 0){cont++;}
							  if(parseFloat(datos.VENTA_MES_12) > 0){cont++;}
							  
							  
							  if(parseInt(cont) == parseInt(mesActual)){
								  fidelizados++;
							  }
							  
							  
							  
							  ejec_mes += parseFloat(datos.VENTA_MES_ACTUAL);
						      ejec_ano += parseFloat(datos.VENTA_ANO);
							  
							  
							  ejec_ano_ant += parseFloat(datos.VENTA_ANO_ANT);
							  ejec_mes_ant += parseFloat(datos.VENTA_MES_ANTERIOR);
							  ejec_ano_act += parseFloat(datos.VENTA_ANO);
							  ejec_mes_act += parseFloat(datos.VENTA_MES_ACTUAL);
			
							  if($.trim(datos.USUARIO_ADG) != ''){
								cli_con_user++;  
								if(parseFloat(datos.VENTA_ANO) > 0){
									cli_con_com++;
								}else{
									cli_sin_com++;
								}
							  }else{
								cli_sin_user++;    
							  }
							  
							  
							  presupuesto_anio = parseFloat(datos.PRESUPUESTO_ANO);
							  presupuesto_mes  = parseFloat(datos.PRESUPUESTO_MES);
							  
							  venta_general_anio += parseFloat(datos.VENTA_TOTAL_ANIO);
							  venta_general_mes  += parseFloat(datos.VENTA_TOTAL_MES);

							  var variacion_anio = ((parseFloat(datos.VENTA_ANO / parseFloat(datos.VENTA_ANO_ANT))-1)*100);
							  var participacion = ((ejec_mes/venta_general_mes)*100);
							  
							  //-----CLASIFICACION TIPO CLIENTE WEB
							  var Clasificacion =  CalcularClasificacion( 
								                       parseFloat(datos.TOTAL_PROMEDIO_3MES), 
								                       parseFloat(datos.VENTA_PROMEDIO_3MES)
												   );
							  
							  
							  
							  
							  tr+='<tr>'+
							           '<td>'+datos.ZONA_VENTAS+'</td>'+
							           '<td>'+datos.ZONA_DESCRIPCION+'</td>'+
									   '<td>'+datos.CODIGO_SAP+'</td>'+
									   '<td>'+datos.NOMBRES+'</td>'+
									   '<td>'+datos.RAZON_COMERCIAL+'</td>'+
									   '<td>'+datos.USUARIO_ADG+'</td>'+
									   '<td>'+datos.ESTADO+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_ANO)+'</td>'+
								       '<td>'+formatNumberES(datos.VENTA_ANO_ANT)+'</td>'+
								       '<td>'+formatNumberES(variacion_anio,2,'%')+'</td>'+
								       '<td>'+formatNumberES(participacion,2,'%')+'</td>'+
								       '<td>'+formatNumberES(datos.VENTA_PROMEDIO_3MES)+'</td>'+
								       '<td>'+Clasificacion+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_01)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_02)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_03)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_04)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_05)+'</td>'+
								       '<td>'+formatNumberES(datos.VENTA_MES_06)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_07)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_08)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_09)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_10)+'</td>'+
									   '<td>'+formatNumberES(datos.VENTA_MES_11)+'</td>'+
								       '<td>'+formatNumberES(datos.VENTA_MES_12)+'</td>'+
									 '</tr>'
						  }//for
						  tr+='</tbody>'+
						      '</table>';
						  $("#ejec_mes").html(formatNumberES(ejec_mes));
						  $("#ejec_ano").html(formatNumberES(ejec_ano));
						  
						  $("#ejec_ano_ant").html(formatNumberES(ejec_ano_ant));
						  $("#ejec_ano_act").html(formatNumberES(ejec_ano_act));
						  $("#ejec_mes_ant").html(formatNumberES(ejec_mes_ant));
						  $("#ejec_mes_act").html(formatNumberES(ejec_mes_act));
						  variacion_mes = ((ejec_mes_act / ejec_mes_ant)-1)*100;
						  variacion_ano = ((ejec_ano_act / ejec_ano_ant)-1)*100;
						  $("#variacion_mes").html(formatNumberES(variacion_mes,2,'%'));
						  $("#variacion_ano").html(formatNumberES(variacion_ano,2,'%'));
						  
						  $("#cli_con_user").html(cli_con_user);
						  $("#cli_sin_user").html(cli_sin_user);
						  
						  $("#cli_con_com").html(cli_con_com);
						  $("#cli_sin_com").html(cli_sin_com);
						  $("#can_fidelizados").html(fidelizados);
						  
						  $("#cump_fidelizados").html(formatNumberES(((fidelizados/cli_con_com)*100),2,'%'));
						  
						  $("#presupuesto_anio").html(formatNumberES(presupuesto_anio));
						  $("#presupuesto_mes").html(formatNumberES(presupuesto_mes));
						  
						  $("#cum_anio").html(formatNumberES(((ejec_ano/presupuesto_anio)*100),2,'%'));
						  $("#cum_mes").html(formatNumberES(((ejec_mes/presupuesto_mes)*100),2,'%'));
						  
						  
						 /* $("#venta_general_anio").html(formatNumberES(venta_general_anio));
						  $("#venta_general_mes").html(formatNumberES(venta_general_mes));*/
						  
						  //$("#participacion_anio").html(formatNumberES(((ejec_ano/venta_general_anio)*100),2,'%'));
						  $("#participacion_mes").html(formatNumberES(((ejec_mes/venta_general_mes)*100),2,'%'));
						  
						  
						  $("#dvResult").html(tr);
						  $("#TrClientesFidelizados").tableExport({
								formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
								position: 'botton',  // Posicion que se muestran los botones puedes ser: (top, bottom)
								bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
								fileName: "Usuarios fidelizados ADG",    //Nombre del archivo 
						  });
						  
					  }else{
						$("#dvResult").html('<div class="alert alert-danger" role="alert">'+
														  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
														  '<span class="sr-only">Error:</span>NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+  
													   '</div>');  
					  }
					}//if(data!=null){
			}//data
			}).always(function(){
			  UnloadImg();
			})
	.fail(function(data){
		 console.error(data)
	 })
}


function CalcularClasificacion(valor,prom_3_mes){
	cl="";
	
	if(valor>=0 && valor<=30){
		cl="AA";
	}
	if(valor>30 && valor<=50){
		cl="A";
	}
	if(valor>50 && valor<=80){
		cl="B";
	}
	if(valor>80){
		if(parseFloat(prom_3_mes) >= 2000000){
			cl="C";
		}else if(parseFloat(prom_3_mes) >= 500000 && parseFloat(prom_3_mes) < 2000000){
			cl="D";	 
	    }else if(parseFloat(prom_3_mes) < 500000){
			cl="E";	 
		}
		
	}
	return cl;
}
