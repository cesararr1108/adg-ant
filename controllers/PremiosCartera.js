let bases={
	
	recaudo	:0,
	visitas	:0,
	mora	:0
	
};


function basePremios(){
	
	
		$.ajax({     
		    url		: "../models/BasePremiosCartera.php",
			global	: false,
			type	: "POST",
			data 	: ({op:"s_base_premios_cartera"}),
			dataType: "json",
			async	: false,
			success	: function(data)
			{ 
				
				data.forEach(d=>{
					
					bases.recaudo	=d.base_premio_recaudo;
					bases.visitas	=d.base_premio_visita;
					bases.mora		=d.base_premio_mora;					
					
				});

				
			}
		}).fail(function(data){
			console.error(data);
		});
	
}


async function carteraMayor120dias(oficina){

	 return await  new Promise((resolve,reject)=>{
		 
		 $.ajax({     
				url		: "../models/PremiosCartera.php",
				global	: false,
				type	: "POST",
				data 	: ({
							op		:"carteraMayor120dias",
							oficina	:oficina,
						   }),
				dataType: "json",
				async	: true,
				success	: function(data)
				{ 
					resolve(data);
				}
		 }).fail(function(data){
			 reject(data);
		 });		 
		 
	 });

	
}

function RecaudosCartera(){
	
		 const oficina=$("#oficina").val();
		 const mes	=$("#mes").val();
		 const ano	=$("#ano").val();	
		
		 $.ajax({     
		    url		: "../models/PremiosCartera.php",
			global	: false,
			type	: "POST",
			data 	: ({
						op		:"RecaudosCartera",
						oficina	:oficina,
					    mes		:mes,
					    ano		:ano
					   }),
			beforeSend:function(){
				$("input,select,button").attr("disabled",true);	
				$("#resultados").html('<div class="alert alert-warning">Cargando...</div>');
			},
			dataType: "json",
			async	: true,
			success	: function(data)
			{ 
				
				$("#base").text("BASE PREMIO ="+formatNum( bases.recaudo,'$'));
				
				$("input,select,button").attr("disabled",false);
				
				if(data.length==0){  $("#resultados").html('<div class="alert alert-danger">Sin resultados...</div>'); return;}
				
				data.forEach(resp=>{
					
					let premio=0;

					let pcj_cumplimiento= (resp.recaudo/resp.presupuesto_cartera)*100;
						
						pcj_cumplimiento=Math.round( pcj_cumplimiento );
						
						
					if(pcj_cumplimiento>=90 && pcj_cumplimiento<95 ){
					   
						premio=Math.round(bases.recaudo*0.8);
						
					 }	
					
					if(pcj_cumplimiento>=95 && pcj_cumplimiento<100 ){
						
						premio=Math.round(bases.recaudo*0.9);
						
					}
					
					if(pcj_cumplimiento>=100 && pcj_cumplimiento<105 ){
						
						premio=Math.round(bases.recaudo);
						
					}
					
					if(pcj_cumplimiento>=105 ){
						
						if(pcj_cumplimiento<=120){
						   premio=Math.round(bases.recaudo*(pcj_cumplimiento/100));
						}else{
							premio=Math.round(bases.recaudo*1.25);	
						}
						
					}
					
					let cl='alert-success';
					
					if(premio==0){
					   cl='alert-danger';  
					 }
						
					tb='<table class=" table table-striped"  style="width:50%; margin :0 auto;">'+
						 '<thead>'+
							'<tr>'+
								'<td><b>TOTAL CUOTA MES</b></td>'+
								'<td>'+formatNum(resp.presupuesto_cartera,'$')+'</td>'+
							'</tr>'+
							'<tr>'+
								'<td><b>TOTAL CUMPLIMIENTO</b></td>'+
								'<td>'+formatNum(resp.recaudo,'$')+'</td>'+
							'</tr>'+
							'<tr>'+
								'<td><b>VR DEFICIT O SUPERAVIT</b></td>'+
								'<td>'+formatNum(resp.recaudo-resp.presupuesto_cartera,'$')+'</td>'+
							'</tr>'+
							'<tr>'+
								'<td><b>% CUMPLIMIENTO</b></td>'+
								'<td>'+pcj_cumplimiento+' % </td>'+
							'</tr>'+
							'<tr>'+
								'<td><b>PREMIO</b></td>'+
								'<td class="'+cl+'">'+formatNum(premio,'$')+'</td>'+
							'</tr>'+
						 '</thead>'+
					 '</table>';				
					
					$("#resultados").html(tb);
				});			
				
			}
		 }).fail(function(data){
			 console.error(data);
			 $("input,select,button").attr("disabled",false);
			 $("#resultados").html('<div class="alert alert-danger">'+data.responseText+'</div>');
		 });

}

function VisitasPorGerentesCartera(){
	
	 const oficina=$("#oficina").val();
	 const mes	=$("#mes").val();
	 const ano	=$("#ano").val();
	
	
	 $.ajax({     
		    url		: "../models/PremiosCartera.php",
			global	: false,
			type	: "POST",
			data 	: ({
						op		:"VisitasPorGerentesCartera",
						oficina	:oficina,
					    mes		:mes,
					    ano		:ano
					   }),
		    beforeSend:function(){
				$("input,select,button").attr("disabled",true);
				$("#resultados").html('<div class="alert alert-warning">Cargando...</div>');
		    },
			dataType: "json",
			async	: true,
			success	: function(data)
			{ 
				console.log(data);
				$("input,select,button").attr("disabled",false);	
				
				$("#base").text("BASE PREMIO ="+formatNum(bases.visitas,'$'));
				
				tb='<table class="table  table-striped" style="width:50%; margin :0 auto;">'+
					 '<thead>'+
						'<tr>'+
							'<td><b>GERENTE CARTERA</b></td>'+
							'<td><b>V. PROGRAMADAS</b></td>'+
							'<td><b>V. EFECTIVAS</b></td>'+
							'<td><b>PCJ CUMPLIMIENTO</b></td>'+
							'<td><b>PREMIO</th>'+
						'</tr>'+
					 '</thead>'+
				  '</tbody>';

				
				data.forEach(resp=>{
					
					let cumplimiento=(resp.visitadas/resp.programadas)*100;
					
					cumplimiento=Math.round( cumplimiento );
					
					let premio=0;
					
					if(resp.visitadas>=55 && resp.visitadas<60){
					   
						premio=Math.round((bases.visitas*0.85));
						
					}
					
					if(resp.visitadas>=60 && resp.visitadas<70){
					    premio=bases.visitas;
					 }
					
					if(resp.visitadas>=70){
						
					    premio=Math.round((bases.visitas*1.25)); 
						
					 }
					
					
					tb+='<tr>'+
							'<td>'+resp.gerente_cartera+'</td>'+
							'<td>'+resp.programadas+'</td>'+
							'<td>'+resp.visitadas+'</td>'+
							'<td>'+cumplimiento+'%</td>'+
							'<td>'+formatNum(premio,'$')+'</td>'+
						'</tr>';
					
				});
				
				tb+='</tbody>';
				tb+='</table>';
				
				
				$("#resultados").html(tb);
			}
		}).fail(function(data){
			console.error(data);
		    $("input,select,button").attr("disabled",false);	
		    $("#resultados").html('<div class="alert alert-danger">'+data.responseText+'</div>');
		});
	
	
}


async function GetValorCarteraTotal(){
	
	return await new Promise((resolve,reject)=>{
		
		const oficina=$("#oficina").val();
		const mes	 =$("#mes").val();
		const ano	 =$("#ano").val();	

		 $.ajax({     
					url		: "../models/PremiosCartera.php",
					global	: false,
					type	: "POST",
					data 	: ({
								op		:"GetValorCarteraTotal",
								oficina	:oficina,
								mes		:mes,
								ano		:ano
					}),
					dataType: "json",
					async	: true,
					success	: function(data)
					{
						resolve(data);
					}
				}).fail(function(error){
			 	reject(error);
		 });
		
	})
	
}


function Mora60dias(){
	
	 GetValorCarteraTotal()
	 .then(pres=>{
		 console.log(formatNum);
		 const oficina=$("#oficina").val();
		 const mes	=$("#mes").val();
		 const ano	=$("#ano").val();	

		  $.ajax({     
				url		: "../models/PremiosCartera.php",
				global	: false,
				type	: "POST",
				data 	: ({
							op		:"Mora60dias",
							oficina	:oficina,
							mes		:mes,
							ano		:ano
						   }),
				beforeSend:function(){
					$("input,select,button").attr("disabled",true);
					$("#resultados").html('<div class="alert alert-warning">Cargando...</div>');
				},
				dataType: "json",
				async	: true,
				success	: function(data)
				{ //console.warn(data);
					$("#base").text("BASE PREMIO ="+formatNum(bases.mora,'$'));

					let tb='';

					if(data.length>0){
					  //    $("#resultados").html('<div class="alert alert-danger">Sin resultados</div>');
						//return;
						data.forEach(resp=>{

							let premio	 =0;
							let pcj_dis  =0;
							let dif		 =resp.mora_fin_mes-resp.mora_inicio_mes;

						   if(resp.mora_inicio_mes>0){
							   pcj_dis =((dif/resp.mora_inicio_mes))*100;
							}

							if(Math.abs(pcj_dis)>15 && Math.abs(pcj_dis)<20){
								premio=Math.round(bases.mora);
							 }


							if(Math.abs(pcj_dis)>=20){

								premio=Math.round(parseFloat(bases.mora*1.1));

							}
							
							let pcj_c120=0;
							
							carteraMayor120dias($("#oficina").val())
							.then(resp=>{

								$(".cartera120").text(formatNum(resp.cartera,'$'));
								cartera_120 =resp.cartera;
								
								if(pres[0].presupuesto_cartera >0){
								    pcj_c120 =(cartera_120/pres[0].presupuesto_cartera )*100;
								 }
								
								 $(".pcj_cartera_c120").html( (Math.round(pcj_c120)*100)/100 );
								
								 if(pcj_c120>=1 && pcj_c120<=2){
									 premio=Math.round(parseFloat(bases.mora*0.9));
							     }
								
								if(pcj_c120>2){
								   premio=Math.round(parseFloat(bases.mora*0.9));   
								}
							})
							.catch(err=>{
								console.error(err);
							});	


							tb='<table class=" table-sm table-bordered " style="width:50%; margin :0 auto;">'+
								  '<thead>'+
									'<tr>'+
										'<td>MORA MAS DE 60 DIAS INICO MES</td>'+
										'<td>'+formatNum(resp.mora_inicio_mes,'$')+'</td>'+
									'</tr>'+
									'<tr>'+
										'<td>MORA MAS DE 60 DIAS FIN MES</td>'+
										'<td>'+formatNum(resp.mora_fin_mes,'$')+'</td>'+
									'</tr>'+
									'<tr>'+
										'<td>DISMINUCION</td>'+
										'<td><b>'+formatNum((resp.mora_inicio_mes-resp.mora_fin_mes),'$')+'</b></td>'+
									'</tr>'+
									'<tr>'+
										'<td>PORCENTAJE</td>'+
										'<td>'+Math.round(pcj_dis*100)/100+' % </td>'+
									'</tr>'+
									'<tr>'+
										'<td>CARTERA TOTAL</td>'+
										'<td>'+formatNum(pres[0].presupuesto_cartera,'$')+'</td>'+
									'</tr>'+
									'<tr>'+
										'<td>CARTERA A MAS DE 120 DIAS</td>'+
										'<td><div class="cartera120"></div></td>'+
									'</tr>'+
									'<tr>'+
										'<td>PCJ CARTERA +120 DIAS</td>'+
										'<td><div class="pcj_cartera_c120"></div></td>'+
									'</tr>'+
									'<tr>'+
										'<td>PREMIO</td>'+
										'<td><b>'+formatNum(premio,'$')+'</b></td>'+
									'</tr>'+
								  '</thead>'+
							   '</table>';

							$("#resultados").html(tb);						
							
						});
					 }



					$("input,select,button").attr("disabled",false);

				}
			 }).fail(function(data){
				 console.error(data);
			  $("input,select,button").attr("disabled",false);
			 });		 
		 
		 
	 })
	.catch(err=>{
		 
	 });

	
}


function CargarDate(){
	
	 $.ajax({     
		  url      : "../models/Presupuesto.php",
		  global   : false,
		  type     : "POST",
		  data     : ({op:"l_date"}),
		  beforeSend:function(){
			$("input,button,select").attr("disabled",true);  
		  },
		  dataType : "html",
		  async    : true,
		  success  : function(data)
			{
				
				$("input,button,select").attr("disabled",false);  
			   if(data!=""){
				   datos=data.split("%&");
				
				   max_a=parseInt(datos[1]);
		           max_m=parseInt(datos[0]);
		
				   for(var i=max_a;i>=2008 ;i--){
	
					   $("#ano").append('<option value="'+i+'">'+i+'</option>');
				   }
				  for(var j=1;j<=12;j++){
					 
					if(j==max_m){
						$("#mes").append('<option value="'+j+'" selected>'+ObtenerMes(j)+' (Actual)</option>');
					}else{
						$("#mes").append('<option value="'+j+'">'+ObtenerMes(j)+'</option>');
					}
					
					
				  }
				   
			   }
			}
		}).fail(function(data){
		 console.error(data);
		 $("input,button,select").attr("disabled",false);  
	 });
	
}


	
basePremios();
CargarDate();


$(function(){
	

	
	$("#consultar").click(function(){
		
		const sw=$("#tipo").val();
		
		switch(parseInt(sw)){
			   
			case 1:
				RecaudosCartera();
			break;
			case 2:
				Mora60dias();
			break;
			case 3:
				VisitasPorGerentesCartera();
			break;
		}
		
		
	});
	
});
