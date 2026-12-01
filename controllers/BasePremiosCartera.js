
let registros={
	
	'base_premio_recaudo'	:0,
	'base_premio_visita'	:0,
	'base_premio_mora'		:0,
	'op'			:'u_reg_base_premios_cartera'
}


function ActualizarBasesPremios(){
	
	
	  $.ajax({     
		  	url		: "../models/BasePremiosCartera.php",
			global	: false,
			type	: "POST",
			data 	: registros,
			dataType: "json",
			async	:true,
		    beforeSend:function(){
			   $("input,button").attr("disabled",true);
		    },
			success: function(data)
			{  // console.log(data);
			
				$("input,button").attr("disabled",false);
				let error=data[0].error;
				
				if(!error){
				    
					Swal.fire("Ok","Registro actualizado","success");
					cargarDataBasePremiosCartera();
					
				}else{
					Swal.fire("Error",data.mensaje,"error");
				}
				
			}
	  }).fail(function(data){console.error(data);
		  Swal.fire("Error",data.responseText,"error");
		  $("input,button").attr("disabled",false);
	  });
	
}



function cargarDataBasePremiosCartera(){
	
		  $.ajax({     
		  	url		: "../models/BasePremiosCartera.php",
			global	: false,
			type	: "POST",
			data 	: ({ op:'s_base_premios_cartera'}),
			beforeSend:function(){
				$("input,button").attr("disabled",true);	
			},
			dataType: "json",
			async	:true,
			success: function(data)
			{ 
				console.log(data);
				$("input,button").attr("disabled",false);
				data.forEach(res=>{
					
					$("#base_premio_recaudo").val(formatNum(res.base_premio_recaudo,'$'));
					$("#base_premio_visita").val(formatNum(res.base_premio_visita,'$'));
					$("#base_premio_mora").val(formatNum(res.base_premio_mora,'$'));
					
					registros.base_premio_recaudo	=res.base_premio_recaudo;
					registros.base_premio_visita	=res.base_premio_visita;
					registros.base_premio_mora		=res.base_premio_mora;
					
				});
			}
		  }).fail(function(data){
			  console.error(data);
			  $("input,button").attr("disabled",false);
		  });
}

function formatoCsv(){
	
	
	$("#divFormatoCsv").modal("show");
	
}


function ValidarColCsv(csvval){

	let sw=true;
	linea=csvval[0].split(';');

	if(parseInt(csvval[0].split(';').length)!=3){
		
		sw=false;
	}
	
	return sw;
	
}


async function InsertarReg(oficina,numero,valor,sw_tipo,ano,mes){
	
	return await new  Promise((resolve,reject)=>{
		
		$.ajax({     
				url      : "../models/BasePremiosCartera.php",
				global   : false,
				type     : "POST",
				data     : ({
							 op         :"InsertarRegistroCartera61dias",
							 oficina	:oficina,
							 numero		:numero,
							 valor		:valor,
							 sw_tipo	:sw_tipo,
							 mes		:mes,
							 ano		:ano

				}),
				dataType : "json",
				async    : true,
				success  : function(data){
				
					let d=data[0];
					
					if(!d.error){
					     resolve(true); 
					}else{
						resolve(false);
					}
					
				  } 

				}).fail(function(data){
					reject(data);
				});
			
		
	});
		

	
}


function deleteRegistroCartera61Dias(oficina,ano,mes,tipo){
	
	
	return new Promise((resolve,reject)=>{
		
		$.ajax({     
			url      : "../models/BasePremiosCartera.php",
			global   : false,
			type     : "POST",
			data     : ({ 
									op  	:"deleteRegistroCartera61Dias" ,
									mes		:mes,
									ano		:ano,
									oficina	:oficina,
									tipo	:tipo
								}),
			dataType : "json",
			async    : true,
			success  : function(data){
						
				if(!data[0].error){
				   resolve(true);
				}else{
					 resolve(false);
				}
			}
					
		}).fail(function(data){
			console.error(data);
			reject(false);
			
		});	
		
	});

	
}


function limpiar(){
	
	$("#table_csv_ini").html("");
	$("#table_csv_fin").html("");
	$("#archivo_success_ini").hide();
	$("#archivo_success_fin").hide();
	
}

 function InsertarRegistroCartera61dias(id){
	
	 
			
	 if(id=='montar_csv_ini'){
		  table=$("#table_csv_ini table tr:gt(0)");
		  total_filas=$("#table_csv_ini table tr:gt(0)").length;
		  sw_archivo='INI';
	  }else{
		   table=$("#table_csv_fin table tr:gt(0)");
		   total_filas=$("#table_csv_fin table tr:gt(0)").length;
		   sw_archivo='FIN';
	  }
	
	 
	 let   cont		=0;
	 const mes		=$("#mes").val();
	 const ano		=$("#ano").val();	
	 const oficina	=$("#oficina").val();
	 
	 deleteRegistroCartera61Dias(oficina,ano,mes,sw_archivo)
	 .then(resp=>{
		 
		 if(resp){
			 table.each(function(){

				fila	=$(this);
				ofi	=$.trim(fila.find("td").eq(1).html());
				numero	=$.trim(fila.find("td").eq(2).html());
				valor	=$.trim(fila.find("td").eq(3).html());

				try {

					InsertarReg(ofi,numero,valor,sw_archivo,ano,mes)
					.then(res=>{

						if(res){

						   fila.find("td").css("color","red");  

						}
						cont++;
						
						if(cont==total_filas){
						   $("#procesando").modal("hide");
							limpiar();
						}
					}).catch(err=>{
						console.error(err);
						$("#procesando").modal("hide");
						return false;
					});			

				}catch(error){

					$("#procesando").modal("hide");
					return false;

				}

			});			
	    }
		 
		 
	 });

	 
	 $("#procesando").modal("show");

	
}

//

function CargarDate(){
	
	 $.ajax({     
		  url      : "../models/Presupuesto.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"l_date"}),
		  beforeSend:function(){
			
		  },
		  dataType : "html",
		  async    : true,
		  success  : function(data)
			{
				console.log(data);
		
			   if(data!=""){
				   datos=data.split("%&");
				
				   max_a=parseInt(datos[1]);
		           max_m=parseInt(datos[0]);
		
				   for(var i=max_a;i>=2008 ;i--){
	
					   $("#ano,#ano_nota").append('<option value="'+i+'">'+i+'</option>');
				   }
				   
				  for(var j=1;j<=12;j++){
					 
					if(j==max_m){
						$("#mes,#mes_nota").append('<option value="'+j+'" selected>'+ObtenerMes(j)+' (Actual)</option>');
					}else{
						$("#mes,#mes_nota").append('<option value="'+j+'">'+ObtenerMes(j)+'</option>');
					}
					
					
				  }
				   
			   }
				
			}
		}).fail(function(data){
		 console.error(data);
		 $("input,button,select").attr("disabled",false);  
	 });
	
}

///INSERTAR EN LA TABLA DE NOTAS DE AUTORIZACION 
async function InsertarNotasAutorizadas(numero,clase,sociedad,codigo_sap,valor,mes,ano){
	
	
	return await new Promise((resolve,reject)=>{
	
		$.ajax({     
				  url      : "../models/BasePremiosCartera.php",
				  global   : false,
				  type     : "POST",
				  data     : ({
					  			 op			:"InsertarNotasAutorizadas",
					  			 numero		:numero,
								 clase		:clase,
								 sociedad	:sociedad,
								 codigo_sap	:codigo_sap,
								 valor		:valor,
					  			 mes:mes,
					  			 ano:ano
							  }),
				  dataType : "json",
				  async    : true,
				  success  : function(data)
					{
							
						resolve(data);
						
					}
		  }).fail(function(data){
			reject(data);
		});
		
	});	
	
}

function UpdatePresupuestoCartera(anio,mes,sociedad){
	

		$.ajax({     
				  url      : "../models/BasePremiosCartera.php",
				  global   : false,
				  type     : "POST",
				  data     : ({
					  			 op			:"UpdatePresupuestoCartera",
								 sociedad	:sociedad,
					  			 mes		:mes,
					  			 anio		:anio
							  }),
				  dataType : "json",
				  async    : false,
				  success  : function(data)
					{
						if(!data[0].error){
						   Swal.fire("Ok",data[0].mensaje,"success");
						}else{
						   Swal.fire("Error",data[0].mensaje,"error");
						}
					}
		  }).fail(function(data){
			console.log(data);
		});	
	
}

function ObtenerPresupuestoActual(sociedad,anio,mes){
	
let presupuesto=0;
	
		$.ajax({     
				  url      : "../models/BasePremiosCartera.php",
				  global   : false,
				  type     : "POST",
				  data     : ({
					  			 op			:"ObtenerPresupuestoActual",
								 sociedad	:sociedad,
					  			 anio		:anio,
					  			 mes		:mes
							  }),
				  dataType : "json",
				  async    : false,
				  success  : function(data)
					{
						if(data.length>0){
						   presupuesto=data[0].presupuesto;
						   $("#valor_pre_actual").text(formatNum(presupuesto,'$'));
						}
					}
		  }).fail(function(data){
			console.log(data);
		});		
	

}

CargarDate();

OficinasVentas();
$(function(){
	
	$("#oficina").html(OficinasVentas());
	
	$("#montar_csv_ini,#montar_csv_fin").click(function(){
		
		$("button,input").attr("disabled",true);
		
		id=$(this).attr("id");

		InsertarRegistroCartera61dias(id)
		
		$("button,input").attr("disabled",false);

	});
	
	
   // csv que cargara las notas que se deben descontar 
	
   $("#notas_csv").change(function(e){
	   
	 	   
	  	var ext = $("#notas_csv").val().split(".").pop().toLowerCase();

		if($.inArray(ext,["csv"]) == -1) {
			alert('Solo se permiten archivos CSV');
			$("#notas_csv").val('');
			return false;
		} 
		if (e.target.files != undefined) {
			
			let reader 		=new FileReader();
			const sociedad	=$("#sociedad").val();
			const mes		=$("#mes_nota").val();
			const anio		=$("#ano_nota").val();
			ObtenerPresupuestoActual(sociedad,anio,mes);

			reader.onload = function(e) {
				 
				let csvval= e.target.result.split("\n");
				
				let col='';

				let tb='<table class="table datos_csv_notas">'+
							'<thead>'+
							   '<tr>'+
									'<th >NUMERO DOC.</th>'+
									'<th >CLASE</th>'+
									'<th >CODIGO SAP</th>'+
									'<th >VALOR ( <b><span class="valor_total_notas"></span> </b>)</th>'+
								'</tr>'+
							'</thead>'+
						'<tbody>';				
			
				let valor_total=0;
				let cont_filas=0;

				csvval.forEach((row,index)=>{
			
					if(row!=''){

					     col = row.split(';');
						 
					     numero_doc =col[0];
						 clase      =col[1];
						 codigo_sap =parseInt(col[2]);
						 valor_nota =(col[3].replace(/\./g,""));

						 
						
						 tb+='<tr tabindex="'+(index+10)+'">'+  
							    '<td>'+numero_doc+'</td>'+
							    '<td>'+clase+'</td>'+
							 	'<td>'+codigo_sap+'</td>'+
							 	'<td>'+formatNum(valor_nota,'$')+'</td>'+
							 '</tr>';
						
						valor_total				=valor_total+parseFloat(valor_nota);
					}//if(row!=''){
					cont_filas=index;
				})//csvval.forEach((row,index)=>{
				
				$("#reg_cargados").text(cont_filas);
				
				tb+='<tr>'+
						'<td></td>'+
						'<td >'+cont_filas+'</td>'+
						'<td>Total</td>'+
						'<td>'+formatNum(valor_total,'$')+'</td>'+
					'</tr>';
				
				
				tb+='</tbody>';
				tb+='</table>';
				
				$("#result_table_csv_notas").html(tb);
				
				$(".valor_total_notas").text(formatNum(valor_total,'$'));
				$("#valor_notas_descontadas").text(formatNum(valor_total,'$'));
				
				valor_pre_actual=parseFloat(unformatNum($("#valor_pre_actual").text()));
				
				
				nuevo_presupuesto=valor_pre_actual+parseFloat(valor_total);
			
				$("#valor_nuevo_pre").text(formatNum(nuevo_presupuesto,'$'));
			}
			
			reader.readAsText(e.target.files.item(0));
		}
	   
	   
   });	
	
	$("#nuevo_csv_nota").click(function(){
		
		$("#notas_csv").val("");
		$("#result_table_csv_notas").html("");
		$("#valor_pre_actual").text("0");
		$("#valor_notas_descontadas").text("0");
		$("#valor_nuevo_pre").text("0");
		
	});
	
	
	$("#subir_csv_notas").click(function(){
		
		n_filas=$(".datos_csv_notas tr").length;
		
		
		if(n_filas>0){
		   
			let ano=$("#ano_nota").val();
			let mes=$("#mes_nota").val();
			let sociedad=$("#sociedad").val();
			
			$(".datos_csv_notas tr:gt(0)").each(function(index,row){
				
				let fila=$(this);
				numero_doc =$.trim(fila.find("td").eq(0).html());
				clase      =$.trim(fila.find("td").eq(1).html());
				codigo_sap =$.trim(fila.find("td").eq(2).html());
				valor      =unformatNum($.trim(fila.find("td").eq(3).html()));
				
				if(numero_doc!=''){
					
					InsertarNotasAutorizadas(numero_doc,clase,sociedad,codigo_sap,valor,mes,ano)
					.then( resp=>{
						
						d=resp[0];

						if(!d.error){

							fila.find("td").removeClass("alert-danger");
							fila.find("td").addClass("alert-success");
							fila.find("td").eq(4).html(formatNum(d.presupuesto,'$'));
							fila.find("td").eq(4).html(formatNum(d.presupuesto-valor,'$'));
						}else{

							fila.find("td").addClass("alert-danger");
							fila.find("td").eq(4).html("ERROR").addClass("text-danger");

						}
						
						fila.focus();
						
						if(parseInt($("#reg_cargados").text()) == (index+1)){
							
						   UpdatePresupuestoCartera(ano,mes,sociedad);
							
						}

					}).catch(err=>{
						console.error(err);
						fila.find("td").addClass("alert-danger");
						fila.find("td").eq(4).html("ERROR");
						fila.focus();
					});					
				}
			});
			
			//UpdatePresupuestoCartera(ano,mes,sociedad);
			
		 }
		
});
	
	
	
   $("#SubirCsvIni").change(function(e) {
	   
	  /* if($("#table_csv_fin").html()!=''){
		  
		   Swal.fire('Error','Ya se encuentra el archivo de fin de mes cargado','warning');
		   return;
		   
		}*/
	   
	   $("#archivo_success_ini").hide();
	   
	  	var ext = $("#SubirCsvIni").val().split(".").pop().toLowerCase();

		if($.inArray(ext,["csv"]) == -1) {
			alert('Solo se permiten archivos CSV');
			$("#SubirCsvIni").val('');
			return false;
		} 
	   //
	   
	    ofi=$("#oficina").val();
		//
		if (e.target.files != undefined) {
			
				var reader = new FileReader();
			   let valor_total_mora=0;

				reader.onload = function(e) {
				
				var csvval= e.target.result.split("\n");

					const valido = ValidarColCsv(csvval);
					console.log(valido);
					if(valido){
						
						let col='';

						let tb='<table class="table ">'+
								 '<thead>'+
									'<tr>'+
										'<th>#</th>'+
										'<th>OFICINA</th>'+
										'<th>NUMERO FACTURA</th>'+
										'<th >VALOR MORA <span class="total_mora_ini"></span></th>'+
									'</tr>'+
								 '</thead>'+
							   '<tbody>';
						
						
						
						csvval.forEach((row,index)=>{

							if(row!=''){

								col = row.split(';');

								//verifica la oficina
								let oficina=$.trim(col[0]);

								if(oficina.length!=4){ Swal.fire('Error','La oficina tiene problemas con el formato en la fila '+(index+1),'warning'); return}
								
								
								if(oficina!=ofi){
								   Swal.fire('Error','La oficina del archivo es diferente a la seleccionada ','warning'); return
								 }
								

								let numero_factura=parseInt($.trim(col[1]));

								if(isNaN(numero_factura)){  Swal.fire('Error','Al paracer el numero de factura  de la fila '+(index+1)+' contiene caracteres especiales','warning'); return false; }

								//validacion de valores
								
								let mora=parseFloat($.trim(col[2]).replace(/\./g,''));
									
								valor_total_mora=(valor_total_mora+(mora));
								
								if((mora)==''){  Swal.fire('Error','Al paracer el valor de mora  de la fila '+(index+1)+' contiene caracteres especiales','warning'); return false; }


								tb+='<tr>'+
										'<td>'+(index+1)+'</td>'+
										'<td>'+oficina+'</td>'+
										'<td>'+parseInt(numero_factura)+'</td>'+
										'<td>'+(mora)+'</td>'+
									'</tr>';


							}

						});	

						tb+='</tbody></table>';
						
						$("#table_csv_ini").html(tb);						
						
	
						
						$(".total_mora_ini").text(formatNum(valor_total_mora,'$'));
						
						$("#archivo_success_ini").show();
						
					}
					

				}
				reader.readAsText(e.target.files.item(0));
			
			}else{
				alert("error "+e.target.files);
			}
		  return false;

   });
	
	
	
   $("#SubirCsvFin").change(function(e) {
	   
	   
	   $("#archivo_success_fin").hide();
	   
	  	var ext = $("#SubirCsvFin").val().split(".").pop().toLowerCase();

		if($.inArray(ext,["csv"]) == -1) {
			alert('Solo se permiten archivos CSV');
			$("#SubirCsvFin").val('');
			return false;
		}   
		//
		if (e.target.files != undefined) {
			
				var reader = new FileReader();

				reader.onload = function(e) {
				
				var csvval= e.target.result.split("\n");

					const valido = ValidarColCsv(csvval);
					
					if(valido){
						
						let col='';

						let tb='<table class=" table ">'+
								 '<thead>'+
									'<tr>'+
										'<th>#</th>'+
										'<th>OFICINA</th>'+
										'<th>NUMERO FACTURA</th>'+
										'<th >VALOR MORA <span class="total_mora_fin"></span></th>'+
									'</tr>'+
								 '</thead>'+
							   '<tbody>';
						
						let valor_total_mora=0;
						
						csvval.forEach((row,index)=>{

							if(row!='' || row!='#'){

								col = row.split(';');

								//verifica la oficina
								let oficina=$.trim(col[0]);

								if(oficina.length!=4){ Swal.fire('Error','La oficina tiene problemas con el formato en la fila '+(index+1),'warning'); return;}

								let numero_factura=parseInt($.trim(col[1]));

								if((numero_factura)==''){  Swal.fire('Error','Al paracer el numero de factura  de la fila '+(index+1)+' contiene caracteres especiales','warning'); return; }

								//validacion de valores

								
								let mora=parseFloat($.trim(col[2]).replace(/\./g,''));
									
								valor_total_mora=(valor_total_mora+(mora));
								
								if((mora)==''){  Swal.fire('Error','Al paracer el valor de mora  de la fila '+(index+1)+' contiene caracteres especiales','warning'); return; }


								tb+='<tr>'+
										'<td>'+(index+1)+'</td>'+
										'<td>'+oficina+'</td>'+
										'<td>'+parseInt(numero_factura)+'</td>'+
										'<td>'+(mora)+'</td>'+
									'</tr>';


							}

						});	

						tb+='</tbody></table>';

						$("#table_csv_fin").html(tb);						
						
						$(".total_mora_fin").text(formatNum(valor_total_mora,'$'));
						
						$("#archivo_success_fin").show();
						
					}
					

				}
				reader.readAsText(e.target.files.item(0));
			
			}else{
				alert("error "+e.target.files);
			}
		  return false;

   });	
	
	

	
 $("input[type='text']").focusout(function(){
	 
	 let valor=$.trim($(this).val());
	 
	 if(isNaN(valor)){  valor=0; }
	 
	 const id=$(this).attr("id");

	 switch(id){
		
		 case "base_premio_recaudo": 	registros.base_premio_recaudo	=valor; break;
		 case "base_premio_visita": 	registros.base_premio_visita	=valor; break;
		 case "base_premio_mora": 		registros.base_premio_mora		=valor; break;
	}
	 
	 
	$(this).val( formatNum(valor,'$')); 
 });
	
 $("input[type='text']").focus(function(){
	$(this).val(unformatNum($(this).val()));  
 });
	
	
 $("#guardar").click(function(){
	 ActualizarBasesPremios();
 });
	
	$("i").click(function(){
		
		formatoCsv();
		
	});
	
cargarDataBasePremiosCartera();
	
	
});