
function MostrarCabeceras(org){
	/*	$(".grupo_1000,.grupo_2000,.cumplimientos_1000,.cumplimientos_2000,.participacion_1000,.participacion_2000,.vencimientos_1000,.vencimientos_2000,.cupos_1000,.cupos_2000,.juridica_1000,.juridica_2000,.visitas_1000,.visitas_2000,.nuevos_1000,.nuevos_2000").hide();*/
	$(".grupo_"+org+",.cumplimientos_"+org+",.participacion_"+org+",.vencimientos_"+org+",.cupos_"+org+",.juridica_"+org+",.visitas_"+org+",.nuevos_"+org).fadeIn();	
	
}

async function obtenerMesesAnio(){
	
	return new Promise((resolve,reject)=>{

	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"MES_ANO"}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data);
				}
			}).fail(function(data){
		   		reject(data);
	   });	
		
	});	
	
}


async function ObtenerDatosPresupuesto(org,ano,mes){
	
	return new Promise((resolve,reject)=>{

	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"S_P",org:org,ano:ano,mes:mes}),
				dataType: "json",
				async	: true,
				success: function(data)
				{ 
					resolve(data);
				}
			}).fail(function(data){
		   		reject(data);
	   });	
		
	});
	
}

///PARTICIPACION POR EDADES
async function ObtenerDatosParticipacionCartera(org,ano,mes){
	
	return new Promise((resolve,reject)=>{

	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"C_X_E",org:org,ano:ano,mes:mes}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data);
				}
			}).fail(function(data){
		   		reject(data);
	   });	
		
	});
	
}


async function ObtenerDatosVencimientos(org,ano,mes){
	
	return new Promise((resolve,reject)=>{
		
	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"C_X_V",org:org,ano:ano,mes:mes}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data);
				}
			}).fail(function(data){
		   		reject(data);
	   });			
		
	});
	
}
//CUPOS
async function infoCupos(org,ano,mes){

	return new Promise((resolve,reject)=>{
		
	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"C_CUPOS",org:org,ano:ano,mes:mes}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data); 
				}
			}).fail(function(data){
		   		reject(data);console.error(data);
	   });			
		
	});
	
}

//DATOS DE VISITAS 
async function infoVisitas(org,ano,mes){

	return new Promise((resolve,reject)=>{
		
	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"C_VISITAS",org:org,ano:ano,mes:mes}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data); console.log(data);
				}
			}).fail(function(data){
		   		reject(data);console.error(data);
	   });			
		
	});
	
}


//INFO CLIENTES NUEVOS 
async function infoClientes(org,ano,mes){

	return new Promise((resolve,reject)=>{
		
	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"C_NUEVOS",org:org,ano:ano,mes:mes}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data); 
				}
			}).fail(function(data){
		   		reject(data);console.error(data);
	   });			
		
	});
	
}

//VENTA
async function infoVentaOficina(oficina,ano,mes){

	return new Promise((resolve,reject)=>{
		
	   $.ajax({     
			    url		: "../models/comparativoIndCarter.php",
				type	: "POST",
				data 	: ({op:"DIAS_INVENTARIO",oficina:oficina,ano:ano,mes:mes}),
				dataType: "json",
				async:true,
				success: function(data)
				{ 
					resolve(data); 
				}
			}).fail(function(data){
		   		reject(data);console.error(data);
	   });			
		
	});
	
}


 const getKilometros = function(lat1,lon1,lat2,lon2){
	rad = function(x) {return x*Math.PI/180;} 
	var R = 6378.137; //Radio de la tierra en km
	var dLat = rad( lat2 - lat1 );
	var dLong = rad( lon2 - lon1 );
	var a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(dLong/2) * Math.sin(dLong/2);
	var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
	var d = R * c;
	return d.toFixed(3); //Retorna tres decimales
 } 
 

function Georeferencia2(lat0,lng0,lat1,lng1){ 
  
  var km     = '';
   
  if(lat0!='0' && lng0!='0' && lat1!='0' && lng1!='0'){
	km = getKilometros(lat0,lng0,lat1,lng1);
	if(isNaN(km)){
	  km = 0;
	}
	
   }else{
     km = 0;
   }
   return km;
}

//



const reducer = function( accumulator, element, index ) {
	
	
  return {
    ...accumulator,
    [ element ]: element.presupuesto_cartera
  }
}

function ShowHideLoading(sw,tipo,etiqueta,org){ 
	
	let  oficinas=[]
	
	if(org=='1000'){
	     oficinas=[1100,1200]; 
	}else{
		 oficinas=[2100,2200,2300,2400]; 
	}
	
	let cadenaSelector='';
	
	
	oficinas.forEach((item,idx)=>{
		
		coma=',';
		
	   if(idx==oficinas.length-1){
	   	coma='';
	   }
	   cadenaSelector+=`.${etiqueta}_${tipo}_${item}${coma}`;
	});

	
	if(!sw){
	  // $("'"+cadenaSelector+"'").hide();
		element=document.querySelectorAll(`${cadenaSelector}`);
		
		element.forEach(i=>{
			i.style.display ="none"
		})
		
	}else{
		element=document.querySelectorAll(`${cadenaSelector}`)
		element.forEach(i=>{
			i.style.display ="block"
		})
	}
	
}

const formatNumberES = (n, d=0) => {

    n=new Intl.NumberFormat("es-ES").format(parseFloat(n).toFixed(d))
    if (d>0) {
        // Obtenemos la cantidad de decimales que tiene el numero
        const decimals=n.indexOf(",")>-1 ? n.length-1-n.indexOf(",") : 0;
 
        // añadimos los ceros necesios al numero
        n = (decimals==0) ? n+","+"0".repeat(d) : n+"0".repeat(d-decimals);
    }
    return n;
}

$(function(){
	
	
	$("#exportar").click(function(){
		Exportar('contenedor');
	});
	
	obtenerMesesAnio()
	.then(resp=>{ 
			
		anio_req=resp.anio;
		mes		=resp.mes;

		string_anios='';
		string_meses='';

		anio_req.forEach(item=>{
			string_anios+=`<option class="${item}">${item}</option> `
		});
		
	
		$("#mes").val(mes);
		$("#ano").html(string_anios);
		$(".mes_selected").html( $("#mes option:selected").text().toUpperCase() );
		
		
	})
	.catch(e=>{
		console.error(e);
	})
	
	
  $("#mes").change(function(){
	 $(".mes_selected").html( $("#mes option:selected").text().toUpperCase() ); 
  });	
	
  $("#consultar").click(function(){
		

		try{
			const org =$("#org").val();
			const ano=$("#ano").val();
			const mes=$("#mes").val();
			
			$("button,select").attr("disabled",true);
			$("#consultar").find("i")
			.removeClass("fa-search")
			.addClass("pinner-border text-info");

			ShowHideLoading(false,'cumplimientos','table',org);
			ShowHideLoading(false,'participacion','table',org);
			ShowHideLoading(false,'vencimientos','table',org);
			ShowHideLoading(false,'cupos','table',org);
			ShowHideLoading(false,'juridica','table',org);
			ShowHideLoading(false,'visitas','table',org);
			ShowHideLoading(false,'nuevos','table',org);
			//
			ShowHideLoading(true,'cumplimientos','spinner',org);
			ShowHideLoading(true,'participacion','spinner',org);
			ShowHideLoading(true,'vencimientos','spinner',org);
			ShowHideLoading(true,'cupos','spinner',org);
			ShowHideLoading(true,'juridica','spinner',org);
			ShowHideLoading(true,'visitas','spinner',org);
			ShowHideLoading(true,'nuevos','spinner',org);
	
			ObtenerDatosPresupuesto(org,ano,mes)
			.then(response=>{
				if(response.length==0)return ;
				resp	=response[0].datos1;
				resp_ant=response[0].datos2;

				ShowHideLoading(true,'cumplimientos','table',org);
				ShowHideLoading(false,'cumplimientos','spinner',org);

				switch(org){

					case "1000":

						const initialValue1 = 0;
						const initialValue2 = 0;
						let   pcj_cumplimiento_mont=0;
						let   pcj_cumplimiento_cart=0;
						let   pcj_cumplimiento_real_mont= 0;
						let   pcj_cumplimiento_real_cart=0;
						
						//----------------------DATA POR OFICINAS ----------------------------------------------
						const dataMonteria	= resp.filter( item => item.zona_ventas.substring(0,2)  =='11'  );
						const dataCartagena	= resp.filter( item => item.zona_ventas.substring(0,2)  =='12'  );
						const dataMonteriaAnt	= resp_ant.filter( item => item.zona_ventas.substring(0,2)  =='11'  );
						const dataCartagenaAnt	= resp_ant.filter( item => item.zona_ventas.substring(0,2)  =='12'  );
					   //---------------------------------------------------------------------------------------

						const presupuestoMont		= Object.values(dataMonteria).reduce((t, n) =>  t + n.presupuesto_cartera, 0);
						const presupuestoCart		= Object.values(dataCartagena).reduce((t, n) => t + n.presupuesto_cartera, 0);
						
						const presupuestoMontAnt	= Object.values(dataMonteriaAnt).reduce((t, n) =>  t + n.presupuesto_cartera, 0);
						const presupuestoCartAnt	= Object.values(dataCartagenaAnt).reduce((t, n) => t + n.presupuesto_cartera, 0);
						
						const recaudoMont			= Object.values(dataMonteria).reduce((t, n) =>  t + n.recaudo, 0);
						const recaudoCart			= Object.values(dataCartagena).reduce((t, n) => t + n.recaudo, 0);
						
						const recaudoMontAnt		= Object.values(dataMonteriaAnt).reduce((t, n) =>  t + n.recaudo, 0);
						const recaudoCartAnt		= Object.values(dataCartagenaAnt).reduce((t, n) => t + n.recaudo, 0);
						
						
						const recaudoRealMont		= Object.values(dataMonteria).reduce((t, n) =>  t + (n.recaudo_real), 0);
						const recaudoRealCart		= Object.values(dataCartagena).reduce((t, n) => t + (n.recaudo_real), 0);
						
						const recaudoRealMontAnt		= Object.values(dataMonteriaAnt).reduce((t, n) =>  t + (n.recaudo_real), 0);
						const recaudoRealCartAnt		= Object.values(dataCartagenaAnt).reduce((t, n) => t + (n.recaudo_real), 0);
						//monteria presupuesto
						const dif_presupuestoMont=presupuestoMontAnt-presupuestoMont;
						const var_presupuesto_mont    = formatNumberES(Math.round( (((presupuestoMont/presupuestoMontAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_presupuesto_monteria_ant").html( formatNum(presupuestoMontAnt,'$') );
						$("#vlr_dif_presupuesto_monteria").html( formatNum(dif_presupuestoMont,'$') );
						$("#var_presupuesto_monteria").html( var_presupuesto_mont );
						//cartagena presupuesto
						const dif_presupuestoCart=presupuestoCart-presupuestoCart;
						const var_presupuesto_cart    = formatNumberES(Math.round( (((presupuestoMont/presupuestoMontAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_presupuesto_cartagena_ant").html( formatNum(presupuestoCartAnt,'$') );
						$("#vlr_dif_presupuesto_cartagena").html( formatNum(dif_presupuestoCart,'$') );
						$("#var_presupuesto_cartagena").html( var_presupuesto_cart );						
						
						//monteria recaudo
						const dif_recaudoMont   =recaudoMont-recaudoMontAnt;
						const var_recaudoMont	=formatNumberES(Math.round( (((recaudoMont/recaudoMontAnt)-1)*100)*100 )/100,2)+"%";	
						
						$("#vlr_recaudo_monteria_ant").html( formatNum(recaudoMontAnt,'$') );
						$("#vlr_dif_recaudo_monteria").html( formatNum(dif_presupuestoMont,'$') ); 
						$("#var_recaudo_monteria").html( var_recaudoMont );
				
						//cartagena  recaudo
						const dif_recaudoCart   =recaudoCart-recaudoCartAnt;
						const var_recaudoCart	=formatNumberES(Math.round( (((recaudoCart/recaudoCartAnt)-1)*100)*100 )/100,2)+"%";	
						
						$("#vlr_recaudo_cartagena_ant").html( formatNum(recaudoCartAnt,'$') );
						$("#vlr_dif_recaudo_cartagena").html( formatNum(dif_presupuestoCart,'$') ); 
						$("#var_recaudo_cartagena").html( var_recaudoCart );						
						
						
						//monteria real 
						const dif_recaudoRealMont  =recaudoRealMontAnt-recaudoRealMont;
						const var_recaudoRealMont  =formatNumberES(Math.round( (((recaudoRealMont/recaudoRealMontAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_recaudo_real_monteria_ant").html( formatNum(recaudoRealMontAnt,'$') );
						$("#vlr_dif_recaudo_real_monteria").html( formatNum(dif_recaudoRealMont,'$') ); 
						$("#var_recaudo_real_monteria").html( var_recaudoRealMont );
						//cartagena real 
						const dif_recaudoRealCart  =recaudoRealCartAnt-recaudoRealCart;
						const var_recaudoRealCart  =formatNumberES(Math.round( (((recaudoRealCart/recaudoRealCartAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_recaudo_real_cartagena_ant").html( formatNum(recaudoRealCartAnt,'$') );
						$("#vlr_dif_recaudo_real_cartagena").html( formatNum(dif_recaudoRealCart,'$') ); 
						$("#var_recaudo_real_cartagena").html( var_recaudoRealCart );

						
						 if(presupuestoMont>0){
							 pcj_cumplimiento_mont = Math.round( ((recaudoMont/presupuestoMont)*100) *100)/100;
							 pcj_cumplimiento_real_mont = Math.round( ((recaudoRealMont/presupuestoMont)*100) *100)/100; 
						  }
						
						pcj_cumplimiento_mont=formatNumberES(pcj_cumplimiento_mont,2)+"%";
						pcj_cumplimiento_real_mont=formatNumberES(pcj_cumplimiento_real_mont,2)+"%";
						
						
						if(presupuestoCart>0){
						    pcj_cumplimiento_cart = Math.round( ((recaudoCart/presupuestoCart)*100) *100)/100;
							pcj_cumplimiento_real_cart = Math.round( ((recaudoRealCart/presupuestoCart)*100) *100)/100;
						 }
						
						pcj_cumplimiento_cart=formatNumberES(pcj_cumplimiento_cart,2)+"%";
						pcj_cumplimiento_real_cart=formatNumberES(pcj_cumplimiento_real_cart,2)+"%";

						//zonas que cumplieron al 100 mes seleccionado
						const zonas_cumplidas_mont		=dataMonteria.filter(item=> item.cumplimiento>=100 );
						const n_zonas_cumplidas_mont	=zonas_cumplidas_mont.length;
						const zonas_cumplidas_cart		=dataCartagena.filter(item=> item.cumplimiento>=100 );
						const n_zonas_cumplidas_cart	=zonas_cumplidas_cart.length;
						//zonas que cumplieron al 100 mes anterior
						const zonas_cumplidas_mont_ant		=dataMonteriaAnt.filter(item=> item.cumplimiento>=100 );
						const zonas_cumplidas_cart_ant		=dataCartagenaAnt.filter(item=> item.cumplimiento>=100 );	


						//zonas que cumplieron entre 90 y 99.99 
						const zonas_cumplidas_9_99_mont		=dataMonteria.filter( item=>item.cumplimiento>=90 && item.cumplimiento<=99.99);
						//mes anterior
						const zonas_cumplidas_9_99_mont_ant	=dataMonteriaAnt.filter( item=>item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const n_zonas_cumplidas_9_99_mont	=zonas_cumplidas_9_99_mont.length;
						
						const zonas_cumplidas_9_99_cart		=dataCartagena.filter( item=>item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_cart_ant	=dataCartagenaAnt.filter( item=>item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const n_zonas_cumplidas_9_99_cart	=zonas_cumplidas_9_99_cart.length;
						
						// zonas que cumplieron menos del 90
						const zonas_cumplidas_m_90_mont		=dataMonteria.filter( item=> item.cumplimiento<90 );
						const n_zonas_cumplidas_m_90_mont   =zonas_cumplidas_m_90_mont.length;
						const zonas_cumplidas_m_90_cart		=dataCartagena.filter( item=> item.cumplimiento<90 );
						const n_zonas_cumplidas_m_90_cart   =zonas_cumplidas_m_90_cart.length;
						
						const zonas_cumplidas_m_90_mont_ant		=dataMonteriaAnt.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_cart_ant		=dataCartagenaAnt.filter( item=> item.cumplimiento<90 );
						// zonas que participaron con el 50% de recaudo
						const zonas_cumplidas_50_mont		=dataMonteria.filter( item=> item.cumplimiento==50);
						const n_zonas_cumplidas_50_mont		=zonas_cumplidas_50_mont.length;
						const zonas_cumplidas_50_cart		=dataCartagena.filter( item=> item.cumplimiento==50);
						const n_zonas_cumplidas_50_cart		=zonas_cumplidas_50_cart.length;
						const zonas_cumplidas_50_mont_ant	=dataMonteriaAnt.filter( item=> item.cumplimiento==50);
						const zonas_cumplidas_50_cart_ant	=dataCartagenaAnt.filter( item=> item.cumplimiento==50);
						//valor $ de las zonas que cumplieron al 100
						const vlr_zonas_cumplidas_mont	=Object.values( zonas_cumplidas_mont ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_cart	=Object.values( zonas_cumplidas_cart ).reduce( (t,n)=> t+n.recaudo,0 );
						  //mes anterior
						const vlr_zonas_cumplidas_mont_ant	=Object.values( zonas_cumplidas_mont_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_cart_ant	=Object.values( zonas_cumplidas_cart_ant ).reduce( (t,n)=> t+n.recaudo,0 );	
						
						//valor $ de las zonas que cumplieron entre 90 y 99.99
						const vlr_zonas_cumplidas_9_99_mont	=Object.values( zonas_cumplidas_9_99_mont ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_9_99_cart	=Object.values( zonas_cumplidas_9_99_cart ).reduce( (t,n)=> t+n.recaudo,0 );
								//mes anterior
						const vlr_zonas_cumplidas_9_99_mont_ant	=Object.values( zonas_cumplidas_9_99_mont_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_9_99_cart_ant	=Object.values( zonas_cumplidas_9_99_cart_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						//valor zonas que cumplieron por debajo del 90	
						const vlr_zonas_cumplidas_m_90_mont	=Object.values( zonas_cumplidas_m_90_mont ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_m_90_cart	=Object.values( zonas_cumplidas_m_90_cart ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_m_90_mont_ant	=Object.values( zonas_cumplidas_m_90_mont_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_m_90_cart_ant	=Object.values( zonas_cumplidas_m_90_cart_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						//valor zonas que cumplieron el 50 % 
						const vlr_zonas_cumplidas_50_mont	=Object.values( zonas_cumplidas_50_mont ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_50_cart	=Object.values( zonas_cumplidas_50_cart ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_50_mont_ant	=Object.values( zonas_cumplidas_50_mont_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						const vlr_zonas_cumplidas_50_cart_ant	=Object.values( zonas_cumplidas_50_cart_ant ).reduce( (t,n)=> t+n.recaudo,0 );
						/**/
						//PARTIICIPACION 
						// ZONAS AL 100
						let part_zonas_al_100_mont=0;
						let part_zonas_al_100_cart=0;
						let variacion_zonas_al_100_mont=0;
						let variacion_zonas_al_100_cart=0;
						let variacion_zonas_9_99_mont=0;
						let variacion_zonas_9_99_cart=0;
						let variacion_zonas_m_90_mont=0;
						let variacion_zonas_m_90_cart=0;
						let variacion_zonas_cumplidas_50_mont=0;
						let variacion_zonas_cumplidas_50_cart=0;
						
						if(vlr_zonas_cumplidas_mont>0){
							 part_zonas_al_100_mont=Math.round(((vlr_zonas_cumplidas_mont/recaudoMont)*100)*100)/100;
							 variacion_zonas_al_100_mont=Math.round( (((vlr_zonas_cumplidas_mont-vlr_zonas_cumplidas_mont_ant)/vlr_zonas_cumplidas_mont_ant)*100) *100 )/100
						}
						if(vlr_zonas_cumplidas_cart>0){
						    part_zonas_al_100_cart=Math.round( ((vlr_zonas_cumplidas_cart/recaudoCart)*100)*100)/100;	 
							variacion_zonas_al_100_cart=Math.round( (((vlr_zonas_cumplidas_cart-vlr_zonas_cumplidas_cart_ant)/vlr_zonas_cumplidas_cart_ant)*100) *100 )/100
						}
						
						part_zonas_al_100_mont=formatNumberES(part_zonas_al_100_mont,2)+"%";
						variacion_zonas_al_100_mont=formatNumberES(variacion_zonas_al_100_mont,2)+"%";

						//particiapcion  al 90 al 99.99 %
						part_zonas_9_99_mont=0;
						part_zonas_9_99_cart=0;
						//
						if(vlr_zonas_cumplidas_9_99_mont>0){
							part_zonas_9_99_mont  =Math.round( ((vlr_zonas_cumplidas_9_99_mont/recaudoMont)*100)*100)/100;
							
						}
						
						if(vlr_zonas_cumplidas_9_99_mont_ant>0){
						   variacion_zonas_9_99_mont=Math.round( (((vlr_zonas_cumplidas_9_99_mont-vlr_zonas_cumplidas_9_99_mont_ant)/vlr_zonas_cumplidas_9_99_mont_ant)*100) *100 )/100;
						}
						
						part_zonas_9_99_mont=formatNumberES(part_zonas_9_99_mont,2)+"%";
						variacion_zonas_9_99_mont=formatNumberES(variacion_zonas_9_99_mont,2)+"%";
						
						if(vlr_zonas_cumplidas_9_99_cart>0){
							part_zonas_9_99_cart  =Math.round( ((vlr_zonas_cumplidas_9_99_cart/recaudoCart)*100)*100)/100;	
							
						}
						
						if(vlr_zonas_cumplidas_9_99_cart_ant>0){
						  variacion_zonas_9_99_cart=Math.round( (((vlr_zonas_cumplidas_9_99_cart-vlr_zonas_cumplidas_9_99_cart_ant)/vlr_zonas_cumplidas_9_99_cart_ant)*100) *100 )/100; 
						 }
						
						part_zonas_9_99_cart=formatNumberES(part_zonas_9_99_cart,2)+"%";
						variacion_zonas_9_99_cart=formatNumberES(variacion_zonas_9_99_cart,2)+"%";
						

						//participacion mesnos de l 90
						part_zonas_m_90_mont=0;
						part_zonas_m_90_cart=0;
						
						if(vlr_zonas_cumplidas_m_90_mont>0){
						   
						   part_zonas_m_90_mont  =Math.round( ((vlr_zonas_cumplidas_m_90_mont/recaudoMont)*100)*100)/100;
						  			
						}
						
						if(vlr_zonas_cumplidas_m_90_mont_ant>0){
						    variacion_zonas_m_90_mont=Math.round( (((vlr_zonas_cumplidas_m_90_mont-vlr_zonas_cumplidas_m_90_mont_ant)/vlr_zonas_cumplidas_m_90_mont_ant)*100) *100 )/100;
						 }
						
						part_zonas_9_99_cart=formatNumberES(part_zonas_9_99_cart,2)+"%";
						variacion_zonas_9_99_cart=formatNumberES(variacion_zonas_9_99_cart,2)+"%";
						
						if(vlr_zonas_cumplidas_m_90_cart>0){
						   part_zonas_m_90_cart  =Math.round( ((vlr_zonas_cumplidas_m_90_cart/recaudoCart)*100)*100)/100;	
						  
						}
						
						if(vlr_zonas_cumplidas_m_90_cart_ant>0){
						    variacion_zonas_m_90_cart=Math.round( (((vlr_zonas_cumplidas_m_90_cart-vlr_zonas_cumplidas_m_90_cart_ant)/vlr_zonas_cumplidas_m_90_cart_ant)*100) *100 )/100;
						}
						part_zonas_m_90_cart=formatNumberES(part_zonas_m_90_cart,2)+"%";
						variacion_zonas_m_90_cart=formatNumberES(variacion_zonas_9_99_cart,2)+"%";

						//cumplimiento al 50
						let part_zonas_50_mont=0;
						let part_zonas_50_cart=0;

						if(vlr_zonas_cumplidas_50_mont>0){
						   part_zonas_50_mont   = Math.round( ((vlr_zonas_cumplidas_50_mont/recaudoMont)*100)*100)/100; 
						 }
						
						if(vlr_zonas_cumplidas_50_mont_ant>0){
						    variacion_zonas_cumplidas_50_mont=Math.round( (((vlr_zonas_cumplidas_50_mont-vlr_zonas_cumplidas_50_mont_ant)/vlr_zonas_cumplidas_50_mont_ant)*100) *100 )/100;
						 }
						part_zonas_50_mont=formatNumberES(part_zonas_50_mont,2)+"%";
						variacion_zonas_cumplidas_50_mont=formatNumberES(variacion_zonas_cumplidas_50_mont,2)+"%";
						

						if(vlr_zonas_cumplidas_50_cart>0){
						   part_zonas_50_cart   =Math.round( ((vlr_zonas_cumplidas_50_cart/recaudoCart)*100)*100)/100;
						 }
						
						if(vlr_zonas_cumplidas_50_cart_ant>0){
						   	variacion_zonas_cumplidas_50_cart=Math.round( (((vlr_zonas_cumplidas_50_cart-vlr_zonas_cumplidas_50_cart_ant)/vlr_zonas_cumplidas_50_cart_ant)*100) *100 )/100;
						 }

						part_zonas_50_cart=formatNumberES(part_zonas_50_cart,2)+"%";
						variacion_zonas_cumplidas_50_cart=formatNumberES(variacion_zonas_cumplidas_50_cart,2)+"%";
						/*DATOS GENERALES*/
						//****************************************************************************
						//presupuesto
						$("#vlr_presupuesto_monteria").html( formatNum(presupuestoMont,'$'));
						$("#vlr_presupuesto_cartagena").html( formatNum(presupuestoCart,'$'));
						//recaudo
						$("#vlr_recaudo_monteria").html(formatNum(recaudoMont,'$'));
						$("#vlr_recaudo_cartagena").html(formatNum(recaudoCart,'$'));
						//recaudo real
						$("#vlr_recaudo_real_monteria").html(formatNum(recaudoRealMont,'$'));
						$("#vlr_recaudo_real_cartagena").html(formatNum(recaudoRealCart,'$'));
						//cumplimiento
						$("#vlr_cumplimiento_monteria").html(pcj_cumplimiento_mont);
						$("#vlr_cumplimiento_cartagena").html(pcj_cumplimiento_cart);			
						//cumplimiento real
						$("#vlr_cumplimiento_real_monteria").html(pcj_cumplimiento_real_mont);
						$("#vlr_cumplimiento_real_cartagena").html(pcj_cumplimiento_real_cart);
						
						//******************************************************************************
						//cumplidas al 100%
						$("#vlr_zonas_cumplidas_mont").html( formatNum(vlr_zonas_cumplidas_mont,'$') );
						$("#vlr_zonas_cumplidas_cart").html( formatNum(vlr_zonas_cumplidas_cart,'$') );
						$("#cant_zonas_cumplidas_mont").html(n_zonas_cumplidas_mont);
						$("#cant_zonas_cumplidas_cart").html(n_zonas_cumplidas_cart);
						

						//CUMPLIDAS ENTRE EL 90 Y EL 99.99
						$("#cant_zonas_cumplidas_9_99_mont").html( n_zonas_cumplidas_9_99_mont );
						$("#cant_zonas_cumplidas_9_99_cart").html( n_zonas_cumplidas_9_99_cart );
						$("#vlr_zonas_cumplidas_9_99_mont").html(formatNum(vlr_zonas_cumplidas_9_99_mont,'$'));
						$("#vlr_zonas_cumplidas_9_99_cart").html(formatNum(vlr_zonas_cumplidas_9_99_cart,'$'));
						
						// CUMPLIDAS MENOS DE 90 %
						$("#vlr_zonas_cumplidas_m_90_mont").html(formatNum(vlr_zonas_cumplidas_m_90_mont,'$'));
						$("#cant_zonas_cumplidas_m_90_mont").html(n_zonas_cumplidas_m_90_mont);
						$("#vlr_zonas_cumplidas_m_90_cart").html(formatNum(vlr_zonas_cumplidas_m_90_cart,'$'));
						$("#cant_zonas_cumplidas_m_90_cart").html(n_zonas_cumplidas_m_90_cart);
						//ZONAS QUE CUMPLIERON 50 %
						$("#vlr_zonas_cumplidas_50_mont").html( formatNum(vlr_zonas_cumplidas_50_mont,'$') );
						$("#cant_zonas_cumplidas_50_mont").html( n_zonas_cumplidas_50_mont );
						$("#vlr_zonas_cumplidas_50_cart").html( formatNum(vlr_zonas_cumplidas_50_cart,'$') );
						$("#cant_zonas_cumplidas_50_cart").html( n_zonas_cumplidas_50_cart );
						//TOTAL
						$("#vlr_total_zonas_mont").html(formatNum(recaudoMont,'$'));
						$("#vlr_total_zonas_cart").html(formatNum(recaudoCart ,'$'));

						$("#cant_total_zonas_mont").html( n_zonas_cumplidas_mont+n_zonas_cumplidas_9_99_mont+n_zonas_cumplidas_m_90_mont);
						$("#cant_total_zonas_cart").html( n_zonas_cumplidas_cart+n_zonas_cumplidas_9_99_cart+n_zonas_cumplidas_m_90_cart);
						//particiapaciones
						//zonas al 100
						$("#part_zonas_cumplidas_mont").html( (part_zonas_al_100_mont) );
						$("#part_zonas_cumplidas_cart").html( (part_zonas_al_100_cart)  );
						$("#variacion_zonas_cumplidas_mont").html(variacion_zonas_al_100_mont);
						$("#variacion_zonas_cumplidas_cart").html(variacion_zonas_al_100_cart);
						// entre 90 y 99.99 
						$("#part_zonas_cumplidas_9_99_mont").html( part_zonas_9_99_mont );
						$("#part_zonas_cumplidas_9_99_cart").html( part_zonas_9_99_cart );
						$("#variacion_zonas_cumplidas_9_99_mont").html( variacion_zonas_9_99_mont );
						$("#variacion_zonas_cumplidas_9_99_cart").html( variacion_zonas_9_99_cart );
						// zonas cumplidas menos del 90
						$("#part_zonas_cumplidas_m_90_mont").html( part_zonas_m_90_mont );
						$("#part_zonas_cumplidas_m_90_cart").html( part_zonas_m_90_cart );
						$("#variacion_zonas_cumplidas_m_90_mont").html( variacion_zonas_m_90_mont );
						$("#variacion_zonas_cumplidas_m_90_cart").html( variacion_zonas_m_90_cart );
						//al 50 %
						$("#part_zonas_cumplidas_50_mont").html( part_zonas_50_mont );
						$("#part_zonas_cumplidas_50_cart").html( part_zonas_50_cart );
						$("#variacion_zonas_cumplidas_50_mont").html( variacion_zonas_cumplidas_50_mont );
						$("#variacion_zonas_cumplidas_50_cart").html( variacion_zonas_cumplidas_50_cart );
						


					break;
					case "2000":

						const initialValue3 = 0;
						const initialValue4 = 0;

						let   pcj_cumplimiento_med=0;
						let   pcj_cumplimiento_bog=0;
						let   pcj_cumplimiento_cal=0;
						let   pcj_cumplimiento_bar=0;
						//----------------------DATA POR OFICINAS ----------------------------------------------
						let  dataMed,dataBog,dataCal,dataBar	= [];
						//
						let dataMedAnt,dataBogAnt,dataCalAnt,dataBarAnt=[];
						
						let presupuestoMed,presupuestoBog,presupuestoCal,presupuestoBar=[];
						
						let presupuestoMedAnt,presupuestoBogAnt,presupuestoCalAnt,presupuestoBarAnt=[];
						
						let recaudoMed,recaudoBog,recaudoCal,recaudoBar,recaudoMedAnt,recaudoBogAnt,recaudoCalAnt,recaudoBarAnt=[];
						
						let recaudoRealMed,recaudoRealBog,recaudoRealCal,recaudoRealBar;
						
						let recaudoRealMedAnt,recaudoRealBogAnt,recaudoRealCalAnt,recaudoRealBarAnt;
						
						sw_=item.zona_ventas!=undefined && item.zona_ventas.length>0
						
						if(!sw_)return;
							
						 dataMed	= resp.filter( item => item.zona_ventas.substring(0,2)  =='21'  );
						 dataBog	= resp.filter( item => item.zona_ventas.substring(0,2)  =='22'  );
						 dataCal	= resp.filter( item => item.zona_ventas.substring(0,2)  =='23'  );
						 dataBar	= resp.filter( item => item.zona_ventas.substring(0,2)  =='24'  );
							
						 dataMedAnt = resp_ant.filter( item => item.zona_ventas.substring(0,2)  =='21'  );
						 dataBogAnt	= resp_ant.filter( item => item.zona_ventas.substring(0,2)  =='22'  );
						 dataCalAnt	= resp_ant.filter( item => item.zona_ventas.substring(0,2)  =='23'  );
						 dataBarAnt	= resp_ant.filter( item => item.zona_ventas.substring(0,2)  =='24'  );
						 //*****************************************************************************

						 presupuestoMed		= Object.values(dataMed).reduce((t, n) => t + n.presupuesto_cartera, 0);
						 presupuestoBog		= Object.values(dataBog).reduce((t, n) => t + n.presupuesto_cartera, 0);
						 presupuestoCal		= Object.values(dataCal).reduce((t, n) => t + n.presupuesto_cartera, 0);
						 presupuestoBar		= Object.values(dataBar).reduce((t, n) => t + n.presupuesto_cartera, 0);
						
						 presupuestoMedAnt		= Object.values(dataMedAnt).reduce((t, n) => t + n.presupuesto_cartera, 0);
						 presupuestoBogAnt		= Object.values(dataBogAnt).reduce((t, n) => t + n.presupuesto_cartera, 0);
						 presupuestoCalAnt		= Object.values(dataCalAnt).reduce((t, n) => t + n.presupuesto_cartera, 0);
						 presupuestoBarAnt		= Object.values(dataBarAnt).reduce((t, n) => t + n.presupuesto_cartera, 0);

						 recaudoMed			= Object.values(dataMed).reduce((t, n) => t + n.recaudo, 0);
						 recaudoBog			= Object.values(dataBog).reduce((t, n) => t + n.recaudo, 0);
						 recaudoCal			= Object.values(dataCal).reduce((t, n) => t + n.recaudo, 0);
						 recaudoBar			= Object.values(dataBar).reduce((t, n) => t + n.recaudo, 0);
						
						 recaudoMedAnt	= Object.values(dataMedAnt).reduce((t, n) => t + n.recaudo, 0);
						 recaudoBogAnt	= Object.values(dataBogAnt).reduce((t, n) => t + n.recaudo, 0);
						 recaudoCalAnt	= Object.values(dataCalAnt).reduce((t, n) => t + n.recaudo, 0);
						 recaudoBarAnt	= Object.values(dataBarAnt).reduce((t, n) => t + n.recaudo, 0);
						
						 recaudoRealMed= Object.values(dataMed).reduce((t, n) => t + (n.recaudo_real), 0);
						 recaudoRealBog= Object.values(dataBog).reduce((t, n) => t + (n.recaudo_real), 0);
						 recaudoRealCal= Object.values(dataCal).reduce((t, n) => t + (n.recaudo_real), 0);
						 recaudoRealBar= Object.values(dataBar).reduce((t, n) => t + (n.recaudo_real), 0);
						
						
						 recaudoRealMedAnt		= Object.values(dataMedAnt).reduce((t, n) => t + (n.recaudo_real), 0);
						 recaudoRealBogAnt		= Object.values(dataBogAnt).reduce((t, n) => t + (n.recaudo_real), 0);
						 recaudoRealCalAnt		= Object.values(dataCalAnt).reduce((t, n) => t + (n.recaudo_real), 0);
						 recaudoRealBarAnt		= Object.values(dataBarAnt).reduce((t, n) => t + (n.recaudo_real), 0);								
							

						//medellin presupuesto
						const dif_presupuestoMed  = presupuestoMedAnt-presupuestoMed;
						const var_presupuesto_med = formatNumberES(Math.round( (((presupuestoMed/presupuestoMedAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_presupuesto_medellin_ant").html( formatNum(presupuestoMedAnt,'$') );
						$("#vlr_dif_presupuesto_medellin").html( formatNum(dif_presupuestoMed,'$') );
						$("#var_presupuesto_medellin").html( var_presupuesto_med );
					
						//bogota presupuesto
						const dif_presupuestoBog  = presupuestoBogAnt-presupuestoBog;
						const var_presupuesto_bog = formatNumberES(Math.round( (((presupuestoBog/presupuestoBogAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_presupuesto_bogota_ant").html( formatNum(presupuestoBogAnt,'$') );
						$("#vlr_dif_presupuesto_bogota").html( formatNum(dif_presupuestoBog,'$') );
						$("#var_presupuesto_bogota").html( var_presupuesto_bog );
						//cali  presupuesto
						const dif_presupuestoCal  = presupuestoCalAnt-presupuestoCal;
						const var_presupuesto_cal = formatNumberES(Math.round( (((presupuestoCal/presupuestoCalAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_presupuesto_cali_ant").html( formatNum(presupuestoCalAnt,'$') );
						$("#vlr_dif_presupuesto_cali").html( formatNum(dif_presupuestoCal,'$') );
						$("#var_presupuesto_cali").html( var_presupuesto_cal );
						//barranquilla  presupuesto
						const dif_presupuestoBar = presupuestoBarAnt-presupuestoBar;
						const var_presupuesto_bar = formatNumberES(Math.round( (((presupuestoBar/presupuestoBarAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_presupuesto_barranquilla_ant").html( formatNum(presupuestoBarAnt,'$') );
						$("#vlr_dif_presupuesto_barranquilla").html( formatNum(dif_presupuestoBar,'$') );
						$("#var_presupuesto_barranquilla").html( var_presupuesto_bar );					
						
						
						//mdellin recaudo
						const dif_recaudoMed   =recaudoMed-recaudoMedAnt;
						const var_recaudoMed   =formatNumberES(Math.round( (((recaudoMed/recaudoMedAnt)-1)*100)*100 )/100,2)+"%";	
						
						$("#vlr_recaudo_medellin_ant").html( formatNum(recaudoMedAnt,'$') );
						$("#vlr_dif_recaudo_medellin").html( formatNum(dif_presupuestoMed,'$') ); 
						$("#var_recaudo_medellin").html( var_recaudoMed );
						//bogota recaudo
						const dif_recaudoBog   =recaudoBog-recaudoBogAnt;
						const var_recaudoBog   =formatNumberES(Math.round( (((recaudoBog/recaudoBogAnt)-1)*100)*100 )/100,2)+"%";	
						
						$("#vlr_recaudo_bogota_ant").html( formatNum(recaudoBogAnt,'$') );
						$("#vlr_dif_recaudo_bogota").html( formatNum(dif_presupuestoBog,'$') ); 
						$("#var_recaudo_bogota").html( var_recaudoBog );	
						
						//cali recaudo
						const dif_recaudoCal   =recaudoCal-recaudoCalAnt;
						const var_recaudoCal   =formatNumberES(Math.round( (((recaudoCal/recaudoCalAnt)-1)*100)*100 )/100,2)+"%";	
						
						$("#vlr_recaudo_cali_ant").html( formatNum(recaudoCalAnt,'$') );
						$("#vlr_dif_recaudo_cali").html( formatNum(dif_presupuestoCal,'$') ); 
						$("#var_recaudo_cali").html( var_recaudoCal );
						
						//barranquilla recaudo
						const dif_recaudoBar   =recaudoBar-recaudoBarAnt;
						const var_recaudoBar   =formatNumberES(Math.round( (((recaudoBar/recaudoBarAnt)-1)*100)*100 )/100,2)+"%";	
						
						$("#vlr_recaudo_barranquilla_ant").html( formatNum(recaudoBarAnt,'$') );
						$("#vlr_dif_recaudo_barranquilla").html( formatNum(dif_presupuestoBar,'$') ); 
						$("#var_recaudo_barranquilla").html( var_recaudoBar );
						
						
						//medellin recaudo real 
						const dif_recaudoRealMed  =recaudoRealMedAnt-recaudoRealMed;
						const var_recaudoRealMed  =formatNumberES(Math.round( (((recaudoRealMed/recaudoRealMedAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_recaudo_real_medellin_ant").html( formatNum(recaudoRealMedAnt,'$') );
						$("#vlr_dif_recaudo_real_medellin").html( formatNum(dif_recaudoRealMed,'$') ); 
						$("#var_recaudo_real_medellin").html( var_recaudoRealMed );		
						//bogota recaudo real 
						const dif_recaudoRealBog  =recaudoRealBogAnt-recaudoRealBog;
						const var_recaudoRealBog  =formatNumberES(Math.round( (((recaudoRealBog/recaudoRealBogAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_recaudo_real_bogota_ant").html( formatNum(recaudoRealBogAnt,'$') );
						$("#vlr_dif_recaudo_real_bogota").html( formatNum(dif_recaudoRealBog,'$') ); 
						$("#var_recaudo_real_bogota").html( var_recaudoRealBog );
						//cali recaudo real 
						const dif_recaudoRealCal  =recaudoRealCalAnt-recaudoRealCal;
						const var_recaudoRealCal  =formatNumberES(Math.round( (((recaudoRealCal/recaudoRealCalAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_recaudo_real_cali_ant").html( formatNum(recaudoRealCalAnt,'$') );
						$("#vlr_dif_recaudo_real_cali").html( formatNum(dif_recaudoRealCal,'$') ); 
						$("#var_recaudo_real_cali").html( var_recaudoRealCal );	
						//barranquilla recaudo real 
						const dif_recaudoRealBar  =recaudoRealBarAnt-recaudoRealBar;
						const var_recaudoRealBar  =formatNumberES(Math.round( (((recaudoRealBar/recaudoRealBarAnt)-1)*100)*100 )/100,2)+"%";
						
						$("#vlr_recaudo_real_barranquilla_ant").html( formatNum(recaudoRealBarAnt,'$') );
						$("#vlr_dif_recaudo_real_barranquilla").html( formatNum(dif_recaudoRealBar,'$') ); 
						$("#var_recaudo_real_barranquilla").html( var_recaudoRealBar );	
						
						pcj_cumplimiento_med=0;
						pcj_cumplimiento_bog=0;
						pcj_cumplimiento_cal=0;
						pcj_cumplimiento_bar=0;
						pcj_cumplimiento_real_med=0;
						pcj_cumplimiento_real_bog=0;
						pcj_cumplimiento_real_cal=0;
						pcj_cumplimiento_real_bar=0;
					
						
						if(presupuestoMed>0){
						   pcj_cumplimiento_med  = formatNumberES(Math.round( ((recaudoMed/presupuestoMed)*100) *100)/100,2)+"%";
						 }
						
						if(recaudoBog>0){
						   pcj_cumplimiento_bog  = formatNumberES(Math.round( ((presupuestoBog/recaudoBog)*100) *100)/100,2)+"%";
						 }
						
						 if(recaudoCal>0){
							pcj_cumplimiento_cal  = formatNumberES(Math.round( ((presupuestoCal/recaudoCal)*100) *100)/100,2)+"%";
					     }
						
						 if(recaudoBar>0){
							 pcj_cumplimiento_bar  = formatNumberES(Math.round( ((presupuestoBar/recaudoBar)*100) *100)/100,2)+"%";
						 }
						
						if(recaudoRealMed>0){
						   pcj_cumplimiento_real_med= formatNumberES(Math.round( ((recaudoRealMed/presupuestoMed)*100) *100)/100,2)+"%";
						 }
						
						if(recaudoRealBog>0){
						  pcj_cumplimiento_real_bog = formatNumberES(Math.round( ((recaudoRealBog/presupuestoBog)*100) *100)/100,2)+"%"; 
						 }
						
						if(recaudoRealCal>0){
							pcj_cumplimiento_real_cal = formatNumberES(Math.round( ((recaudoRealCal/presupuestoCal)*100) *100)/100,2)+"%";
					    }
						
						if(recaudoRealBar>0){
						  pcj_cumplimiento_real_bar = formatNumberES(Math.round( ((recaudoRealBar/presupuestoBar)*100) *100)/100,2)+"%"; 
						 }
						

						//zonas que cumplieron AL 100
						const zonas_cumplidas_med	=dataMed.filter(item=> item.cumplimiento>=100 );
						const n_zonas_cumplidas_med	=zonas_cumplidas_med.length;

						const zonas_cumplidas_bog	=dataBog.filter(item=> item.cumplimiento>=100 );
						const n_zonas_cumplidas_bog	=zonas_cumplidas_bog.length;

						const zonas_cumplidas_cal	=dataCal.filter(item=> item.cumplimiento>=100 );
						const n_zonas_cumplidas_cal	=zonas_cumplidas_cal.length;	
						
						const zonas_cumplidas_bar	=dataBar.filter(item=> item.cumplimiento>=100 );
						const n_zonas_cumplidas_bar	=zonas_cumplidas_bar.length;
						//valores meses anteriores
						const zonas_cumplidas_med_ant	=dataMedAnt.filter(item=> item.cumplimiento>=100 );
						const zonas_cumplidas_bog_ant	=dataBogAnt.filter(item=> item.cumplimiento>=100 );
						const zonas_cumplidas_cal_ant	=dataCalAnt.filter(item=> item.cumplimiento>=100 );
						const zonas_cumplidas_bar_ant	=dataBarAnt.filter(item=> item.cumplimiento>=100 );
						
						const vlr_zonas_cumplidas_med= Object.values(zonas_cumplidas_med).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_cal= Object.values(zonas_cumplidas_cal).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_bog= Object.values(zonas_cumplidas_bog).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_bar= Object.values(zonas_cumplidas_bar).reduce((t, n) => t + n.recaudo, 0);
						//valores mes anterior
						const vlr_zonas_cumplidas_med_ant= Object.values(zonas_cumplidas_med_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_cal_ant= Object.values(zonas_cumplidas_cal_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_bog_ant= Object.values(zonas_cumplidas_bog_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_bar_ant= Object.values(zonas_cumplidas_bar_ant).reduce((t, n) => t + n.recaudo, 0);					

						//zonas que cumplieron entre 90 y 99.99
						const zonas_cumplidas_9_99_med =dataMed.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_bog =dataBog.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_cal =dataCal.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_bar =dataBar.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						//valores anteriores
						const zonas_cumplidas_9_99_med_ant =dataMedAnt.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_bog_ant =dataBogAnt.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_cal_ant =dataCalAnt.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);
						const zonas_cumplidas_9_99_bar_ant =dataBarAnt.filter( item=> item.cumplimiento>=90 && item.cumplimiento<=99.99);	
						
						const n_zonas_cumplidas_9_99_med=zonas_cumplidas_9_99_med.length;
						const n_zonas_cumplidas_9_99_bog=zonas_cumplidas_9_99_bog.length;
						const n_zonas_cumplidas_9_99_cal=zonas_cumplidas_9_99_cal.length;
						const n_zonas_cumplidas_9_99_bar=zonas_cumplidas_9_99_bar.length;
						
						const vlr_zonas_cumplidas_9_99_med =Object.values(zonas_cumplidas_9_99_med).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_9_99_bog =Object.values(zonas_cumplidas_9_99_bog).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_9_99_cal =Object.values(zonas_cumplidas_9_99_cal).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_9_99_bar =Object.values(zonas_cumplidas_9_99_bar).reduce((t, n) => t + n.recaudo, 0);
						//valores anterior
						const vlr_zonas_cumplidas_9_99_med_ant =Object.values(zonas_cumplidas_9_99_med_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_9_99_bog_ant =Object.values(zonas_cumplidas_9_99_bog_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_9_99_cal_ant =Object.values(zonas_cumplidas_9_99_cal_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_9_99_bar_ant =Object.values(zonas_cumplidas_9_99_bar_ant).reduce((t, n) => t + n.recaudo, 0);

						// zonas que cumplieron menos del 90 
						const zonas_cumplidas_m_90_med =dataMed.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_bog =dataBog.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_cal =dataCal.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_bar =dataBar.filter( item=> item.cumplimiento<90 );
						//valores anteriores
						const zonas_cumplidas_m_90_med_ant =dataMedAnt.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_bog_ant =dataBogAnt.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_cal_ant =dataCalAnt.filter( item=> item.cumplimiento<90 );
						const zonas_cumplidas_m_90_bar_ant =dataBarAnt.filter( item=> item.cumplimiento<90 );						
						
						const n_zonas_cumplidas_m_90_med=zonas_cumplidas_m_90_med.length;
						const n_zonas_cumplidas_m_90_bog=zonas_cumplidas_m_90_bog.length;
						const n_zonas_cumplidas_m_90_cal=zonas_cumplidas_m_90_cal.length;
						const n_zonas_cumplidas_m_90_bar=zonas_cumplidas_m_90_bar.length;
						const vlr_zonas_cumplidas_m_90_med =Object.values(zonas_cumplidas_m_90_med).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_m_90_bog =Object.values(zonas_cumplidas_m_90_bog).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_m_90_cal =Object.values(zonas_cumplidas_m_90_cal).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_m_90_bar =Object.values(zonas_cumplidas_m_90_bar).reduce((t, n) => t + n.recaudo, 0);
						//valores anteriores
						const vlr_zonas_cumplidas_m_90_med_ant =Object.values(zonas_cumplidas_m_90_med_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_m_90_bog_ant =Object.values(zonas_cumplidas_m_90_bog_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_m_90_cal_ant =Object.values(zonas_cumplidas_m_90_cal_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_m_90_bar_ant =Object.values(zonas_cumplidas_m_90_bar_ant).reduce((t, n) => t + n.recaudo, 0);		
						//zonas cumplidas al 50
						const zonas_cumplidas_50_med =dataMed.filter( item=> item.cumplimiento==50 );
						const zonas_cumplidas_50_bog =dataBog.filter( item=> item.cumplimiento==50 );
						const zonas_cumplidas_50_cal =dataCal.filter( item=> item.cumplimiento==50 );
						const zonas_cumplidas_50_bar =dataBar.filter( item=> item.cumplimiento==50 );
						//valores mes anterior
						const zonas_cumplidas_50_med_ant =dataMedAnt.filter( item=> item.cumplimiento==50 );
						const zonas_cumplidas_50_bog_ant =dataBogAnt.filter( item=> item.cumplimiento==50 );
						const zonas_cumplidas_50_cal_ant =dataCalAnt.filter( item=> item.cumplimiento==50 );
						const zonas_cumplidas_50_bar_ant =dataBarAnt.filter( item=> item.cumplimiento==50 );
						
						const n_zonas_cumplidas_50_med=zonas_cumplidas_50_med.length;
						const n_zonas_cumplidas_50_bog=zonas_cumplidas_50_bog.length;
						const n_zonas_cumplidas_50_cal=zonas_cumplidas_50_cal.length;
						const n_zonas_cumplidas_50_bar=zonas_cumplidas_50_bar.length;
						
						const vlr_zonas_cumplidas_50_med =Object.values(zonas_cumplidas_50_med).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_50_bog =Object.values(zonas_cumplidas_50_bog).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_50_cal =Object.values(zonas_cumplidas_50_cal).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_50_bar =Object.values(zonas_cumplidas_50_bar).reduce((t, n) => t + n.recaudo, 0);
						//valores mes anterior
						const vlr_zonas_cumplidas_50_med_ant =Object.values(zonas_cumplidas_50_med_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_50_bog_ant =Object.values(zonas_cumplidas_50_bog_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_50_cal_ant =Object.values(zonas_cumplidas_50_cal_ant).reduce((t, n) => t + n.recaudo, 0);
						const vlr_zonas_cumplidas_50_bar_ant =Object.values(zonas_cumplidas_50_bar_ant).reduce((t, n) => t + n.recaudo, 0);

						//PARTIICIPACION 
						// ZONAS AL 100
						part_zonas_al_100_med=0;
						part_zonas_al_100_bog=0;
						part_zonas_al_100_cal=0;
						part_zonas_al_100_bar=0;
						variacion_zonas_al_100_med=0;
						variacion_zonas_al_100_bog=0;
						variacion_zonas_al_100_cal=0;
						variacion_zonas_al_100_bar=0;
						
						if(vlr_zonas_cumplidas_med>0){ 
							part_zonas_al_100_med=formatNumberES(Math.round( ((vlr_zonas_cumplidas_med/recaudoMed)*100)*100)/100,2)+"%";
						}
						
						if(vlr_zonas_cumplidas_bog>0){
							part_zonas_al_100_bog=formatNumberES(Math.round( ((vlr_zonas_cumplidas_bog/recaudoBog)*100)*100)/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_cal>0){
							part_zonas_al_100_cal=formatNumberES(Math.round( ((vlr_zonas_cumplidas_cal/recaudoCal)*100)*100)/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_bar>0){part_zonas_al_100_bar=formatNumberES(Math.round(((vlr_zonas_cumplidas_bar/recaudoBar)*100)*100)/100,2)+"%";}
						//variacion medellin cartera al 100 
												
						if(vlr_zonas_cumplidas_med_ant>0){
						    variacion_zonas_al_100_med=formatNumberES(Math.round( (((vlr_zonas_cumplidas_med-vlr_zonas_cumplidas_med_ant)/vlr_zonas_cumplidas_med_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_bog_ant>0){
						    variacion_zonas_al_100_bog=formatNumberES(Math.round( (((vlr_zonas_cumplidas_bog-vlr_zonas_cumplidas_bog_ant)/vlr_zonas_cumplidas_bog_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_cal_ant>0){
						    variacion_zonas_al_100_cal=formatNumberES(Math.round( (((vlr_zonas_cumplidas_cal-vlr_zonas_cumplidas_cal_ant)/vlr_zonas_cumplidas_cal_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_bar_ant>0){
						    variacion_zonas_al_100_bar=formatNumberES(Math.round( (((vlr_zonas_cumplidas_bar-vlr_zonas_cumplidas_bar_ant)/vlr_zonas_cumplidas_bar_ant)*100) *100 )/100,2)+"%";
						}
						
						//particiapcion  al 90 al 99.99 %
						part_zonas_9_99_med=0;
						part_zonas_9_99_bog=0;
						part_zonas_9_99_cal=0;
						part_zonas_9_99_bar=0;
						variacion_zonas_9_99_med=0;
						variacion_zonas_9_99_bog=0;
						variacion_zonas_9_99_cal=0;
						variacion_zonas_9_99_bar=0;
						
						if(vlr_zonas_cumplidas_9_99_med>0){part_zonas_9_99_med  =formatNumberES(Math.round( ((vlr_zonas_cumplidas_9_99_med/recaudoMed)*100)*100)/100,2)+"%"; }
						 
						if(vlr_zonas_cumplidas_9_99_bog>0){part_zonas_9_99_bog  =formatNumberES(Math.round(( (vlr_zonas_cumplidas_9_99_bog/recaudoBog)*100)*100)/100,2)+"%";}
						
						if(vlr_zonas_cumplidas_9_99_cal>0){part_zonas_9_99_cal  =formatNumberES(Math.round(((vlr_zonas_cumplidas_9_99_cal/recaudoCal)*100)*100)/100,2)+"%";}
						
						if(vlr_zonas_cumplidas_9_99_bar>0){part_zonas_9_99_bar  =formatNumberES(Math.round(((vlr_zonas_cumplidas_9_99_bar/recaudoBar)*100)*100)/100,2)+"%";}
						
						//variacion cartera 90 al 99  
						if(vlr_zonas_cumplidas_9_99_med_ant>0){
						    variacion_zonas_9_99_med=formatNumberES(Math.round( (((vlr_zonas_cumplidas_9_99_med-vlr_zonas_cumplidas_9_99_med_ant)/vlr_zonas_cumplidas_9_99_med_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_9_99_bog_ant>0){
						    variacion_zonas_9_99_bog=formatNumberES(Math.round( (((vlr_zonas_cumplidas_9_99_bog-vlr_zonas_cumplidas_9_99_bog_ant)/vlr_zonas_cumplidas_9_99_bog_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_9_99_cal_ant>0){
						    variacion_zonas_9_99_cal=formatNumberES(Math.round( (((vlr_zonas_cumplidas_9_99_cal-vlr_zonas_cumplidas_9_99_cal_ant)/vlr_zonas_cumplidas_9_99_cal_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_9_99_bar_ant>0){
						    variacion_zonas_9_99_bar=formatNumberES(Math.round( (((vlr_zonas_cumplidas_9_99_bar-vlr_zonas_cumplidas_9_99_bar_ant)/vlr_zonas_cumplidas_9_99_bar_ant)*100) *100 )/100,2)+"%";
						}
						
						
						//participacion mesnos de l 90
						part_zonas_m_90_med=0;
						part_zonas_m_90_bog=0;
						part_zonas_m_90_cal=0;
						part_zonas_m_90_bar=0;
						variacion_zonas_m_90_med=0;
						variacion_zonas_m_90_bog=0;
						variacion_zonas_m_90_cal=0;
						variacion_zonas_m_90_bar=0;
						
						if(vlr_zonas_cumplidas_m_90_med>0){
							part_zonas_m_90_med  =formatNumberES(Math.round(((vlr_zonas_cumplidas_m_90_med/recaudoMed)*100)*100)/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_m_90_bog>0){
							part_zonas_m_90_bog  =formatNumberES(Math.round(((vlr_zonas_cumplidas_m_90_bog/recaudoBog)*100)*100)/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_m_90_cal>0){
							part_zonas_m_90_cal  =formatNumberES(Math.round(((vlr_zonas_cumplidas_m_90_cal/recaudoCal)*100)*100)/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_m_90_bar>0){
						 	part_zonas_m_90_bar  =formatNumberES(Math.round(((vlr_zonas_cumplidas_m_90_bar/recaudoBar)*100)*100)/100,2)+"%";  
						}
						// variacion cartera menor al 90
						if(vlr_zonas_cumplidas_m_90_med_ant>0){
						    variacion_zonas_m_90_med=formatNumberES(Math.round( (((vlr_zonas_cumplidas_m_90_med-vlr_zonas_cumplidas_m_90_med_ant)/vlr_zonas_cumplidas_m_90_med_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_m_90_bog_ant>0){
						    variacion_zonas_m_90_bog=formatNumberES(Math.round( (((vlr_zonas_cumplidas_m_90_bog-vlr_zonas_cumplidas_m_90_bog_ant)/vlr_zonas_cumplidas_m_90_bog_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_m_90_cal_ant>0){
						    variacion_zonas_m_90_cal=formatNumberES(Math.round( (((vlr_zonas_cumplidas_m_90_cal-vlr_zonas_cumplidas_m_90_cal_ant)/vlr_zonas_cumplidas_m_90_cal_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_m_90_bar_ant>0){
						    variacion_zonas_m_90_bar=formatNumberES(Math.round( (((vlr_zonas_cumplidas_m_90_bar-vlr_zonas_cumplidas_m_90_bar_ant)/vlr_zonas_cumplidas_m_90_bar_ant)*100) *100 )/100,2)+"%";
						}
						
						// cumplimiento al 50
						let part_zonas_50_med=0;
						let part_zonas_50_bog=0;
						let part_zonas_50_cal=0;
						let part_zonas_50_bar=0;
						let variacion_zonas_50_med=0;
						let variacion_zonas_50_bog=0;
						let variacion_zonas_50_cal=0;
						let variacion_zonas_50_bar=0;

						if(vlr_zonas_cumplidas_50_med>0){
						   part_zonas_50_med   =formatNumberES(Math.round(((vlr_zonas_cumplidas_50_med/recaudoMed)*100)*100)/100,2)+"%"; 
						 }else{
							 part_zonas_50_med   =0 ;
						 }

						if(vlr_zonas_cumplidas_50_bog>0){
						   part_zonas_50_bog   =formatNumberES(Math.round(((vlr_zonas_cumplidas_50_bog/recaudoBog)*100)*100)/100,2)+"%"; 
						 }else{
							 part_zonas_50_bog   =0 ;
						 }

						if(vlr_zonas_cumplidas_50_cal>0){
						   part_zonas_50_cal   =formatNumberES(Math.round(((lr_zonas_cumplidas_50_cal/recaudoCal)*100)*100)/100,2)+"%"; 
						 }else{
							 part_zonas_50_cal   =0 ;
						 }
						
						if(vlr_zonas_cumplidas_50_bar>0){
						   part_zonas_50_bar   =formatNumberES(Math.round(((vlr_zonas_cumplidas_50_bar/recaudoBar)*100)*100)/100,2)+"%"; 
						 }else{
							 part_zonas_50_bar   =0 ;
						 }
						//variacion cartera añ 50 
						
						if(vlr_zonas_cumplidas_50_med_ant>0){
						    variacion_zonas_50_med=formatNumberES(Math.round( (((vlr_zonas_cumplidas_50_med-vlr_zonas_cumplidas_50_med_ant)/vlr_zonas_cumplidas_50_med_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_50_bog_ant>0){
						    variacion_zonas_50_bog=formatNumberES(Math.round( (((vlr_zonas_cumplidas_50_bog-vlr_zonas_cumplidas_50_bog_ant)/vlr_zonas_cumplidas_50_bog_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_50_cal_ant>0){
						    variacion_zonas_50_cal=formatNumberES(Math.round( (((vlr_zonas_cumplidas_50_cal-vlr_zonas_cumplidas_50_cal_ant)/vlr_zonas_cumplidas_50_cal_ant)*100) *100 )/100,2)+"%";
						}
						if(vlr_zonas_cumplidas_50_bar_ant>0){
						    variacion_zonas_50_bar=formatNumberES(Math.round( (((vlr_zonas_cumplidas_50_bar-vlr_zonas_cumplidas_50_bar_ant)/vlr_zonas_cumplidas_50_bar_ant)*100) *100 )/100,2)+"%";
						}
						
						//cumplimientos totales

						//ENCABEZADOS 
						//presupuesto
						$("#vlr_presupuesto_medellin").html( formatNum(presupuestoMed,'$'));
						$("#vlr_presupuesto_bogota").html( formatNum(presupuestoBog,'$'));
						$("#vlr_presupuesto_cali").html( formatNum(presupuestoCal,'$'));
						$("#vlr_presupuesto_barranquilla").html( formatNum(presupuestoBar,'$'));
						//recaudo
						$("#vlr_recaudo_medellin").html( formatNum(recaudoMed,'$'));
						$("#vlr_recaudo_bogota").html( formatNum(recaudoBog,'$'));
						$("#vlr_recaudo_cali").html( formatNum(recaudoCal,'$'));
						$("#vlr_recaudo_barranquilla").html( formatNum(recaudoBar,'$'));
						//recaudo real
						$("#vlr_recaudo_real_medellin").html(formatNum(recaudoRealMed,'$'));
						$("#vlr_recaudo_real_bogota").html(formatNum(recaudoRealBog,'$'));
						$("#vlr_recaudo_real_cali").html(formatNum(recaudoRealCal,'$'));
						$("#vlr_recaudo_real_barranquilla").html(formatNum(recaudoRealBar,'$'));
						
						//cumplimiento
						$("#vlr_cumplimiento_medellin").html( pcj_cumplimiento_med );
						$("#vlr_cumplimiento_bogota").html(  pcj_cumplimiento_bog );
						$("#vlr_cumplimiento_cali").html(  pcj_cumplimiento_cal );
						$("#vlr_cumplimiento_barranquilla").html(  pcj_cumplimiento_bar );
						//CUMPLIMIENTO REAL
						$("#vlr_cumplimiento_real_medellin").html( pcj_cumplimiento_real_med );
						$("#vlr_cumplimiento_real_bogota").html(  pcj_cumplimiento_real_bog );
						$("#vlr_cumplimiento_real_cali").html(  pcj_cumplimiento_real_cal );
						$("#vlr_cumplimiento_real_barranquilla").html(  pcj_cumplimiento_real_bar );


						//cumplidas al 100  vlr_zonas_cumplidas_med
						$("#cant_zonas_cumplidas_med").html(n_zonas_cumplidas_med);
						$("#cant_zonas_cumplidas_bog").html(n_zonas_cumplidas_bog);						
						$("#cant_zonas_cumplidas_cal").html(n_zonas_cumplidas_cal);
						$("#cant_zonas_cumplidas_bar").html(n_zonas_cumplidas_bar);
						
						$("#vlr_zonas_cumplidas_med").html( formatNum(vlr_zonas_cumplidas_med,'$')  );
						$("#vlr_zonas_cumplidas_bog").html( formatNum(vlr_zonas_cumplidas_bog,'$')  );
						$("#vlr_zonas_cumplidas_cal").html( formatNum(vlr_zonas_cumplidas_cal,'$')  );
						$("#vlr_zonas_cumplidas_bar").html( formatNum(vlr_zonas_cumplidas_bar,'$')  );
						
						//cumplidas entre 90 y 99.99 
						$("#vlr_zonas_cumplidas_9_99_med").html( formatNum(vlr_zonas_cumplidas_9_99_med,'$') );
						$("#vlr_zonas_cumplidas_9_99_bog").html( formatNum(vlr_zonas_cumplidas_9_99_bog,'$') );
						$("#vlr_zonas_cumplidas_9_99_cal").html( formatNum(vlr_zonas_cumplidas_9_99_cal,'$') );
						$("#vlr_zonas_cumplidas_9_99_bar").html( formatNum(vlr_zonas_cumplidas_9_99_bar,'$') );
						
						$("#cant_zonas_cumplidas_9_99_med").html(n_zonas_cumplidas_9_99_med);
						$("#cant_zonas_cumplidas_9_99_bog").html(n_zonas_cumplidas_9_99_bog);
						$("#cant_zonas_cumplidas_9_99_cal").html(n_zonas_cumplidas_9_99_cal);
						$("#cant_zonas_cumplidas_9_99_bar").html(n_zonas_cumplidas_9_99_bar);
						
						//cumplidas menos del 90
						$("#vlr_zonas_cumplidas_m_90_med").html( formatNum(vlr_zonas_cumplidas_m_90_med,'$') );
						$("#cant_zonas_cumplidas_m_90_med").html( n_zonas_cumplidas_m_90_med );
						$("#vlr_zonas_cumplidas_m_90_bog").html( formatNum(vlr_zonas_cumplidas_m_90_bog,'$') );
						$("#cant_zonas_cumplidas_m_90_bog").html( n_zonas_cumplidas_m_90_bog );
						$("#vlr_zonas_cumplidas_m_90_cal").html( formatNum(vlr_zonas_cumplidas_m_90_cal,'$') );
						$("#cant_zonas_cumplidas_m_90_cal").html( n_zonas_cumplidas_m_90_cal );
						$("#vlr_zonas_cumplidas_m_90_bar").html( formatNum(vlr_zonas_cumplidas_m_90_bar,'$') );
						$("#cant_zonas_cumplidas_m_90_bar").html( n_zonas_cumplidas_m_90_bar );
						//cumplimientos totales
						$("#cant_zonas_total_med").html( n_zonas_cumplidas_med+n_zonas_cumplidas_9_99_med+n_zonas_cumplidas_m_90_med);
						$("#vlr_zonas_total_med").html(formatNum(recaudoMed,'$'));
						$("#cant_zonas_total_bog").html( n_zonas_cumplidas_bog+n_zonas_cumplidas_9_99_bog+n_zonas_cumplidas_m_90_bog);
						$("#vlr_zonas_total_bog").html(formatNum(recaudoBog,'$'));
						$("#cant_zonas_total_cal").html( n_zonas_cumplidas_cal+n_zonas_cumplidas_9_99_cal+n_zonas_cumplidas_m_90_cal);
						$("#vlr_zonas_total_cal").html(formatNum(recaudoCal,'$'));
						$("#cant_zonas_total_bar").html( n_zonas_cumplidas_bar+n_zonas_cumplidas_9_99_bar+n_zonas_cumplidas_m_90_bar);
						$("#vlr_zonas_total_bar").html(formatNum(recaudoBar,'$'));
						// zonas recaudo al 50 
						$("#cant_zonas_cumplidas_50_med").html( n_zonas_cumplidas_50_med );
						$("#vlr_zonas_cumplidas_50_med").html( formatNum( vlr_zonas_cumplidas_50_med,'$'));
						$("#cant_zonas_cumplidas_50_bog").html( n_zonas_cumplidas_50_bog );
						$("#vlr_zonas_cumplidas_50_bog").html( formatNum( vlr_zonas_cumplidas_50_bog,'$'));
						$("#cant_zonas_cumplidas_50_cal").html( n_zonas_cumplidas_50_cal );
						$("#vlr_zonas_cumplidas_50_cal").html( formatNum( vlr_zonas_cumplidas_50_cal,'$'));
						$("#cant_zonas_cumplidas_50_bar").html( n_zonas_cumplidas_50_bar );
						$("#vlr_zonas_cumplidas_50_bar").html( formatNum( vlr_zonas_cumplidas_50_bar,'$'));

						//particiapaciones
						//zonas al 100
						$("#part_zonas_cumplidas_med").html( (part_zonas_al_100_med) );
						$("#part_zonas_cumplidas_bog").html( (part_zonas_al_100_bog)  );
						$("#part_zonas_cumplidas_cal").html( (part_zonas_al_100_cal) );
						$("#part_zonas_cumplidas_bar").html( (part_zonas_al_100_bar) );
						// variacion cartera 100 
						$("#variacion_zonas_cumplidas_med").html( (variacion_zonas_al_100_med) );
						$("#variacion_zonas_cumplidas_bog").html( (variacion_zonas_al_100_bog) );
						$("#variacion_zonas_cumplidas_cal").html( (variacion_zonas_al_100_cal) );
						$("#variacion_zonas_cumplidas_bar").html( (variacion_zonas_al_100_bar) );
						
						
						// entre 90 y 99.99 
						$("#part_zonas_cumplidas_9_99_med").html( part_zonas_9_99_med);
						$("#part_zonas_cumplidas_9_99_bog").html( part_zonas_9_99_bog);
						$("#part_zonas_cumplidas_9_99_cal").html( part_zonas_9_99_cal);
						$("#part_zonas_cumplidas_9_99_bar").html( part_zonas_9_99_bar);
						//variacion 90 99.99 
						$("#variacion_zonas_cumplidas_9_99_med").html( variacion_zonas_9_99_med );
						$("#variacion_zonas_cumplidas_9_99_bog").html( variacion_zonas_9_99_bog );
						$("#variacion_zonas_cumplidas_9_99_cal").html( variacion_zonas_9_99_cal );
						$("#variacion_zonas_cumplidas_9_99_bar").html( variacion_zonas_9_99_bar );
						
						// zonas cumplidas menos del 90
						$("#part_zonas_cumplidas_m_90_med").html( part_zonas_m_90_med);
						$("#part_zonas_cumplidas_m_90_bog").html( part_zonas_m_90_bog);
						$("#part_zonas_cumplidas_m_90_cal").html( part_zonas_m_90_cal);
						$("#part_zonas_cumplidas_m_90_bar").html( part_zonas_m_90_bar);
						// variacion catera menos del 90
						$("#variacion_zonas_cumplidas_m_90_med").html( variacion_zonas_m_90_med);
						$("#variacion_zonas_cumplidas_m_90_bog").html( variacion_zonas_m_90_bog);
						$("#variacion_zonas_cumplidas_m_90_cal").html( variacion_zonas_m_90_cal);
						$("#variacion_zonas_cumplidas_m_90_bar").html( variacion_zonas_m_90_bar);
						
						//al 50 %
						$("#part_zonas_cumplidas_50_med").html( part_zonas_50_med );
						$("#part_zonas_cumplidas_50_bog").html( part_zonas_50_bog );
						$("#part_zonas_cumplidas_50_cal").html( part_zonas_50_cal );
						$("#part_zonas_cumplidas_50_bar").html( part_zonas_50_bar );
						//variacion de cartera al 50%
						$("#variacion_zonas_cumplidas_50_med").html( variacion_zonas_50_med );
						$("#variacion_zonas_cumplidas_50_bog").html( variacion_zonas_50_bog );
						$("#variacion_zonas_cumplidas_50_cal").html( variacion_zonas_50_cal );
						$("#variacion_zonas_cumplidas_50_bar").html( variacion_zonas_50_bar );
						

					break;

				}

				$("button,select").attr("disabled",false);
				$("#consultar").find("i")
				.removeClass("spinner-border spinner-border-sm text-info")
				.addClass("fa-search")
			})
			.catch(e=>{
				console.error(e);
				$("button,select").attr("disabled",false);
				$("#consultar").find("i")
				.removeClass("spinner-border spinner-border-sm text-info")
				.addClass("fa-search")
			});

			//CARTERA POR EDADES
			ObtenerDatosParticipacionCartera(org,ano,mes)
			.then(resp=>{ 
				console.log({resp})
				if(resp.length==0)return false;
				   
			
				ShowHideLoading(true,'participacion','table',org);
				ShowHideLoading(false,'participacion','spinner',org);
				ShowHideLoading(true,'vencimientos','table',org);
				ShowHideLoading(false,'vencimientos','spinner',org);
				
				switch(org){

					case "1000":
						
						let dataParMonteria,dataParCartagena=[];
						
						if(item.zona_ventasl.length>0){
						   dataParMonteria	=resp.filter(item =>item.zona_ventas.substring(0,2) =='11'  );
						   dataParCartagena	=resp.filter(item =>item.zona_ventas.substring(0,2) =='12'  );
						}


						const vlr_cartera_total_mont =Object.values(dataParMonteria).reduce((t, n) => t + n.total, 0);
						const vlr_cartera_total_cart =Object.values(dataParCartagena).reduce((t, n) => t + n.total, 0);

						const vlr_cartera_corriente_mont =Object.values(dataParMonteria).reduce((t, n) => t + n.c_sin_vencer, 0);
						const vlr_cartera_corriente_cart =Object.values(dataParCartagena).reduce((t, n) => t + n.c_sin_vencer, 0);
						//CARTERA POR EDADES
						//monteria
						const vlr_cartera_1_30_mont	=Object.values(dataParMonteria).reduce((t, n) => t + n.c_1_30, 0);
						const vlr_cartera_31_60_mont=Object.values(dataParMonteria).reduce((t, n) => t + n.c_31_60, 0);
						const vlr_cartera_61_90_mont=Object.values(dataParMonteria).reduce((t, n) => t + n.c_61_90, 0);
						const vlr_cartera_91_120_mont=Object.values(dataParMonteria).reduce((t, n) => t + n.c_91_120, 0);
						const vlr_cartera_m_120_mont=Object.values(dataParMonteria).reduce((t, n) => t + n.c_120, 0);
						//cartagena
						const vlr_cartera_1_30_cart	=Object.values(dataParCartagena).reduce((t, n) => t + n.c_1_30, 0);
						const vlr_cartera_31_60_cart=Object.values(dataParCartagena).reduce((t, n) => t + n.c_31_60, 0);
						const vlr_cartera_61_90_cart=Object.values(dataParCartagena).reduce((t, n) => t + n.c_61_90, 0);
						const vlr_cartera_91_120_cart=Object.values(dataParCartagena).reduce((t, n) => t + n.c_91_120, 0);
						const vlr_cartera_m_120_cart=Object.values(dataParCartagena).reduce((t, n) => t + n.c_120, 0);
						//	participacion 
						pcj_participacion_1_30_mont=0;
						pcj_participacion_31_60_mont=0;
						pcj_participacion_61_90_mont=0;
						pcj_participacion_91_120_mont=0;
						pcj_participacion_m_120_mont=0;
						
						if(vlr_cartera_total_mont>0){
							
						   pcj_participacion_1_30_mont=formatNumberES(Math.round(((vlr_cartera_1_30_mont/vlr_cartera_total_mont)*100) *100)/100,2)+"%"; 
						   pcj_participacion_31_60_mont=formatNumberES(Math.round(((vlr_cartera_31_60_mont/vlr_cartera_total_mont)*100) *100)/100,2)+"%"; 
						   pcj_participacion_61_90_mont=formatNumberES(Math.round(((vlr_cartera_61_90_mont/vlr_cartera_total_mont)*100) *100)/100,2)+"%";
						   pcj_participacion_91_120_mont=formatNumberES(Math.round(((vlr_cartera_91_120_mont/vlr_cartera_total_mont)*100) *100)/100,2)+"%";
							
						   pcj_participacion_m_120_mont=formatNumberES(Math.round(((vlr_cartera_m_120_mont/vlr_cartera_total_mont)*100) *100)/100,2)+"%";
						 }
						
						 pcj_participacion_1_30_cart=0;
						 pcj_participacion_31_60_cart=0;
						 pcj_participacion_61_90_cart=0;
						 pcj_participacion_91_120_cart=0;
						 pcj_participacion_m_120_cart=0;
						
						if(vlr_cartera_total_cart>0){
							
							 pcj_participacion_1_30_cart=formatNumberES(Math.round(((vlr_cartera_1_30_cart/vlr_cartera_total_cart)*100) *100)/100,2)+"%";
							 pcj_participacion_31_60_cart=formatNumberES(Math.round(((vlr_cartera_31_60_cart/vlr_cartera_total_cart)*100) *100)/100,2)+"%";
							 pcj_participacion_61_90_cart=formatNumberES(Math.round(((vlr_cartera_61_90_cart/vlr_cartera_total_cart)*100) *100)/100,2)+"%";
							 pcj_participacion_91_120_cart=formatNumberES(Math.round(((vlr_cartera_91_120_cart/vlr_cartera_total_cart)*100) *100)/100,2)+"%";
							 pcj_participacion_m_120_cart=formatNumberES(Math.round(((vlr_cartera_m_120_cart/vlr_cartera_total_cart)*100) *100)/100,2)+"%";

						  }
						
						pcj_participacion_corriente_mont=0;
						pcj_participacion_corriente_cart=0;
						
						if(vlr_cartera_total_mont>0){
						   pcj_participacion_corriente_mont=formatNumberES(Math.round(((vlr_cartera_corriente_mont/vlr_cartera_total_mont)*100) *100)/100,2)+"%";
						 }
						
						if(vlr_cartera_total_cart>0){
						  pcj_participacion_corriente_cart=formatNumberES(Math.round(((vlr_cartera_corriente_cart/vlr_cartera_total_cart)*100) *100)/100,2)+"%";
						 }

						 
						
						$("#vlr_cartera_total_mont").html( formatNum(vlr_cartera_total_mont,'$') );
						$("#vlr_cartera_total_cart").html( formatNum(vlr_cartera_total_cart,'$') );
						//cupos utilizados es la misma cartera
						$("#vlr_cupo_utilizado_mont").html( formatNum(vlr_cartera_total_mont,'$') );
						$("#vlr_cupo_utilizado_cart").html( formatNum(vlr_cartera_total_cart,'$') );
						

						$("#vlr_cartera_corriente_mont").html( formatNum(vlr_cartera_corriente_mont,'$')  );
						$("#vlr_cartera_corriente_cart").html( formatNum(vlr_cartera_corriente_cart,'$')  );
						//monteria vlr cartera
						$("#vlr_cartera_1_30_mont").html( formatNum(vlr_cartera_1_30_mont,'$') );
						$("#vlr_cartera_31_60_mont").html( formatNum(vlr_cartera_31_60_mont,'$') );
						$("#vlr_cartera_61_90_mont").html( formatNum(vlr_cartera_61_90_mont,'$') );
						$("#vlr_cartera_91_120_mont").html( formatNum(vlr_cartera_91_120_mont,'$') );
						$("#vlr_cartera_m_120_mont").html( formatNum(vlr_cartera_m_120_mont,'$')  );
						//cartagena vlr cartera 
						$("#vlr_cartera_1_30_cart").html( formatNum(vlr_cartera_1_30_cart,'$') );
						$("#vlr_cartera_31_60_cart").html( formatNum(vlr_cartera_31_60_cart,'$') );
						$("#vlr_cartera_61_90_cart").html( formatNum(vlr_cartera_61_90_cart,'$') );
						$("#vlr_cartera_91_120_cart").html( formatNum(vlr_cartera_91_120_cart,'$') );
						$("#vlr_cartera_m_120_cart").html( formatNum(vlr_cartera_m_120_cart,'$')  );
						//monteria participacion
						$("#pcj_participacion_1_30_mont").html( pcj_participacion_1_30_mont );
						$("#pcj_participacion_31_60_mont").html( pcj_participacion_31_60_mont );
						$("#pcj_participacion_61_90_mont").html( pcj_participacion_61_90_mont );
						$("#pcj_participacion_91_120_mont").html( pcj_participacion_91_120_mont );
						$("#pcj_participacion_m_120_mont").html( pcj_participacion_m_120_mont );
						
						$("#pcj_participacion_1_30_cart").html( pcj_participacion_1_30_cart );
						$("#pcj_participacion_31_60_cart").html( pcj_participacion_31_60_cart );
						$("#pcj_participacion_61_90_cart").html( pcj_participacion_61_90_cart );
						$("#pcj_participacion_91_120_cart").html( pcj_participacion_91_120_cart );
						$("#pcj_participacion_m_120_cart").html( pcj_participacion_m_120_cart );
						
						$("#pcj_participacion_corriente_mont").html( pcj_participacion_corriente_mont );
						$("#pcj_participacion_corriente_cart").html( pcj_participacion_corriente_cart );
						
						//CLIENTES Y VENCIMIENTOS 
						// CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR
						const data_clientes_61_120_mont =dataParMonteria.filter( item=> (item.c_61_90+item.c_91_120)!=0 );
						const data_clientes_61_120_cart =dataParCartagena.filter( item=>(item.c_61_90+item.c_91_120)!=0 );
						
						const vlr_clientes_61_120_mont =Object.values(data_clientes_61_120_mont).reduce((t, n) => t + (n.c_61_90+n.c_91_120), 0);
						const vlr_clientes_61_120_cart =Object.values(data_clientes_61_120_cart).reduce((t, n) => t + (n.c_61_90+n.c_91_120), 0);
						
						const n_clientes_61_120_mont=data_clientes_61_120_mont.length;
						const n_clientes_61_120_cart=data_clientes_61_120_cart.length;
						
						$("#vlr_clientes_61_120_mont").html( formatNum(vlr_cartera_61_90_mont+vlr_cartera_91_120_mont,'$'));
						$("#vlr_clientes_61_120_cart").html( formatNum(vlr_cartera_61_90_cart+vlr_cartera_91_120_cart,'$'));
						
						$("#n_clientes_61_120_mont").html(n_clientes_61_120_mont);
						$("#n_clientes_61_120_cart").html(n_clientes_61_120_cart);
						
						//CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR
						const data_clientes_m_120_mont =dataParMonteria.filter( item=> (item.c_120)>0  );
						const data_clientes_m_120_cart =dataParCartagena.filter( item=>(item.c_120)>0  );
						
						const vlr_clientes_m_120_mont =Object.values(data_clientes_m_120_mont).reduce((t, n) => t + (n.c_120), 0);
						const vlr_clientes_m_120_cart =Object.values(data_clientes_m_120_cart).reduce((t, n) => t + (n.c_120), 0);
						
						const n_clientes_m_120_mont=data_clientes_m_120_mont.length;
						const n_clientes_m_120_cart=data_clientes_m_120_cart.length;	
						
						$("#vlr_clientes_m_120_mont").html( formatNum(vlr_clientes_m_120_mont,'$'));
						$("#vlr_clientes_m_120_cart").html( formatNum(vlr_clientes_m_120_cart,'$'));
						
						$("#n_clientes_m_120_mont").html(n_clientes_m_120_mont);
						$("#n_clientes_m_120_cart").html(n_clientes_m_120_cart);					
						
						//CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS	
						const data_zonas_10_120_mont =dataParMonteria.filter( item=> item.pcj_c_120>10);
						const data_zonas_10_120_cart =dataParCartagena.filter( item=> item.pcj_c_120>10);

						const vlr_zonas_10_120_mont  =Object.values(data_zonas_10_120_mont).reduce((t, n) => t + (n.c_120), 0);
						const vlr_zonas_10_120_cart  =Object.values(data_zonas_10_120_cart).reduce((t, n) => t + (n.c_120), 0);

						const n_zonas_10_120_mont   =data_zonas_10_120_mont.length;
						const n_zonas_10_120_cart	=data_zonas_10_120_cart.length;
						
						$("#vlr_zonas_10_120_mont").html( formatNum(vlr_zonas_10_120_mont,'$') );
						$("#vlr_zonas_10_120_cart").html( formatNum(vlr_zonas_10_120_cart,'$') );
						
						$("#n_zonas_10_120_mont").html(n_zonas_10_120_mont);
						$("#n_zonas_10_120_cart").html(n_zonas_10_120_cart);
						
						
												
						
						/*DIAS DE INVENTARIOS*/
						
						$("#prom_venta_mont").html(`<div class="spinner-border text-primary" role="status">
													
													</div>`);
						
						$("#dias_cartera_mont").html(`<div class="spinner-border text-primary" role="status">
													  <span class="visually-hidden">Loading...</span>
													</div>`);
						$("#prom_venta_cart").html(`<div class="spinner-border text-primary" role="status">
													 
													</div>`);
						
						$("#dias_cartera_cart").html(`<div class="spinner-border text-primary" role="status">
													  
													</div>`);
						
						infoVentaOficina('1100',ano,mes)
						.then(resp=>{
						
							promedio =resp.promedio;
			
							$("#prom_venta_mont").html( formatNum(promedio,'$') );
							dias_inv_mont = (vlr_cartera_total_mont/promedio)*30
							$("#dias_cartera_mont").html(formatNumberES( dias_inv_mont,2) );
							
						})
						
						infoVentaOficina('1200',ano,mes)
						.then(resp=>{
							promedio =resp.promedio;
						
							$("#prom_venta_cart").html(formatNum(promedio,'$'));
							dias_inv_cart = (vlr_cartera_total_cart/promedio)*30
							$("#dias_cartera_cart").html(formatNumberES( dias_inv_cart,2) );
						})	
						
						
					break;
					case "2000":
						
						let dataParMed,dataParBog,dataParCal,dataParBar=0;
						
						if(item.zona_ventas.length>0){
						  dataParMed	= resp.filter( item => item.zona_ventas.substring(0,2)  =='21' );
						  dataParBog	= resp.filter( item => item.zona_ventas.substring(0,2)  =='22' );
						  dataParCal	= resp.filter( item => item.zona_ventas.substring(0,2)  =='23' );
						  dataParBar	= resp.filter( item => item.zona_ventas.substring(0,2)  =='24' );
						}


						const vlr_cartera_total_med =Object.values(dataParMed).reduce((t, n) => t + n.total, 0);
						const vlr_cartera_total_bog =Object.values(dataParBog).reduce((t, n) => t + n.total, 0);
						const vlr_cartera_total_cal =Object.values(dataParCal).reduce((t, n) => t + n.total, 0);
						const vlr_cartera_total_bar =Object.values(dataParBar).reduce((t, n) => t + n.total, 0);

						const vlr_cartera_corriente_med =Object.values(dataParMed).reduce((t, n) => t + n.c_sin_vencer, 0);
						const vlr_cartera_corriente_bog =Object.values(dataParBog).reduce((t, n) => t + n.c_sin_vencer, 0);
						const vlr_cartera_corriente_cal =Object.values(dataParCal).reduce((t, n) => t + n.c_sin_vencer, 0);
						const vlr_cartera_corriente_bar =Object.values(dataParBar).reduce((t, n) => t + n.c_sin_vencer, 0);
						//CARTERA POR EDADES
						//medellin
						const vlr_cartera_1_30_med  =Object.values(dataParMed).reduce((t, n) => t + n.c_1_30, 0);
						const vlr_cartera_31_60_med =Object.values(dataParMed).reduce((t, n) => t + n.c_31_60, 0);
						const vlr_cartera_61_90_med =Object.values(dataParMed).reduce((t, n) => t + n.c_61_90, 0);
						const vlr_cartera_91_120_med=Object.values(dataParMed).reduce((t, n) => t + n.c_91_120, 0);
						const vlr_cartera_m_120_med=Object.values(dataParMed).reduce((t, n) => t + n.c_120, 0);
	
						//bogota
						const vlr_cartera_1_30_bog  =Object.values(dataParBog).reduce((t, n) => t + n.c_1_30, 0);
						const vlr_cartera_31_60_bog =Object.values(dataParBog).reduce((t, n) => t + n.c_31_60, 0);
						const vlr_cartera_61_90_bog =Object.values(dataParBog).reduce((t, n) => t + n.c_61_90, 0);
						const vlr_cartera_91_120_bog=Object.values(dataParBog).reduce((t, n) => t + n.c_91_120, 0);	
						const vlr_cartera_m_120_bog=Object.values(dataParBog).reduce((t, n) => t + n.c_120, 0);
		
						//cali
						const vlr_cartera_1_30_cal  =Object.values(dataParCal).reduce((t, n) => t + n.c_1_30, 0);
						const vlr_cartera_31_60_cal =Object.values(dataParCal).reduce((t, n) => t + n.c_31_60, 0);
						const vlr_cartera_61_90_cal =Object.values(dataParCal).reduce((t, n) => t + n.c_61_90, 0);
						const vlr_cartera_91_120_cal=Object.values(dataParCal).reduce((t, n) => t + n.c_91_120, 0);	
						const vlr_cartera_m_120_cal=Object.values(dataParCal).reduce((t, n) => t + n.c_120, 0);
						
						//barranquilla
						const vlr_cartera_1_30_bar  =Object.values(dataParBar).reduce((t, n) => t + n.c_1_30, 0);
						const vlr_cartera_31_60_bar =Object.values(dataParBar).reduce((t, n) => t + n.c_31_60, 0);
						const vlr_cartera_61_90_bar =Object.values(dataParBar).reduce((t, n) => t + n.c_61_90, 0);
						const vlr_cartera_91_120_bar=Object.values(dataParBar).reduce((t, n) => t + n.c_91_120, 0);	
						const vlr_cartera_m_120_bar =Object.values(dataParBar).reduce((t, n) => t + n.c_120, 0);						
						
						//	participacion
						//medellin
						pcj_participacion_1_30_med=0;
						pcj_participacion_31_60_med=0;
						pcj_participacion_61_90_med=0;
						pcj_participacion_91_120_med=0;
						pcj_participacion_m_120_med=0;
						
						
						if(vlr_cartera_total_med>0){
						  
					     pcj_participacion_1_30_med=formatNumberES(Math.round(((vlr_cartera_1_30_med/vlr_cartera_total_med)*100) *100)/100,2)+"%";
						 pcj_participacion_31_60_med=formatNumberES(Math.round(((vlr_cartera_31_60_med/vlr_cartera_total_med)*100) *100)/100,2)+"%";
						 pcj_participacion_61_90_med=formatNumberES(Math.round(((vlr_cartera_61_90_med/vlr_cartera_total_med)*100) *100)/100,2)+"%";
						 pcj_participacion_91_120_med=formatNumberES(Math.round(((vlr_cartera_91_120_med/vlr_cartera_total_med)*100) *100)/100,2)+"%";
						 pcj_participacion_m_120_med=formatNumberES(Math.round(((vlr_cartera_m_120_med/vlr_cartera_total_med)*100) *100)/100,2)+"%";							
							
						}
						
						pcj_participacion_1_30_bog=0;
						pcj_participacion_31_60_bog=0;
						pcj_participacion_61_90_bog=0;
						pcj_participacion_91_120_bog=0;
						pcj_participacion_m_120_bog=0;
						
						if(vlr_cartera_total_bog>0){

							// bogota
							 pcj_participacion_1_30_bog=formatNumberES(Math.round(((vlr_cartera_1_30_bog/vlr_cartera_total_bog)*100) *100)/100,2)+"%";
							 pcj_participacion_31_60_bog=formatNumberES(Math.round(((vlr_cartera_31_60_bog/vlr_cartera_total_bog)*100) *100)/100,2)+"%";
							 pcj_participacion_61_90_bog=formatNumberES(Math.round(((vlr_cartera_61_90_bog/vlr_cartera_total_bog)*100) *100)/100,2)+"%";
							 pcj_participacion_91_120_bog=formatNumberES(Math.round(((vlr_cartera_91_120_bog/vlr_cartera_total_bog)*100) *100)/100,2)+"%"; pcj_participacion_m_120_bog=formatNumberES(Math.round(((vlr_cartera_m_120_bog/vlr_cartera_total_bog)*100) *100)/100,2)+"%";	   
						}
						
						pcj_participacion_1_30_cal=0;
						pcj_participacion_31_60_cal=0;
						pcj_participacion_61_90_cal=0;
						pcj_participacion_91_120_cal=0;
						pcj_participacion_m_120_cal=0;
						
						
						if(vlr_cartera_total_cal>0){
								// cali
							 pcj_participacion_1_30_cal=formatNumberES(Math.round(((vlr_cartera_1_30_cal/vlr_cartera_total_cal)*100) *100)/100,2)+"%";
							 pcj_participacion_31_60_cal=formatNumberES(Math.round(((vlr_cartera_31_60_cal/vlr_cartera_total_cal)*100) *100)/100,2)+"%";
							 pcj_participacion_61_90_cal=formatNumberES(Math.round(((vlr_cartera_61_90_cal/vlr_cartera_total_cal)*100) *100)/100,2)+"%";
							 pcj_participacion_91_120_cal=formatNumberES(Math.round(((vlr_cartera_91_120_cal/vlr_cartera_total_cal)*100) *100)/100,2)+"%";
							 pcj_participacion_m_120_cal=formatNumberES(Math.round(((vlr_cartera_m_120_cal/vlr_cartera_total_cal)*100) *100)/100,2)+"%";					   
						}
						
						pcj_participacion_1_30_bar=0;
						pcj_participacion_31_60_bar=0;
						pcj_participacion_61_90_bar=0;
						pcj_participacion_91_120_bar=0;
						pcj_participacion_m_120_bar=0;
						
						
						if(vlr_cartera_total_bar>0){
							// barranquilla
							 pcj_participacion_1_30_bar=formatNumberES(Math.round(((vlr_cartera_1_30_bar/vlr_cartera_total_bar)*100) *100)/100,2)+"%";
							 pcj_participacion_31_60_bar=formatNumberES(Math.round(((vlr_cartera_31_60_bar/vlr_cartera_total_bar)*100) *100)/100,2)+"%";
							 pcj_participacion_61_90_bar=formatNumberES(Math.round(((vlr_cartera_61_90_bar/vlr_cartera_total_bar)*100) *100)/100,2)+"%";
							 pcj_participacion_91_120_bar=formatNumberES(Math.round(((vlr_cartera_91_120_bar/vlr_cartera_total_bar)*100) *100)/100,2)+"%";
							 pcj_participacion_m_120_bar=formatNumberES(Math.round(((vlr_cartera_m_120_bar/vlr_cartera_total_bar)*100) *100)/100,2)+"%";						   
						}
						
						pcj_participacion_corriente_med=0;
						pcj_participacion_corriente_bog=0;
						pcj_participacion_corriente_cal=0;
						pcj_participacion_corriente_bar=0;
						
						
						if(vlr_cartera_total_med>0){
							 pcj_participacion_corriente_med=formatNumberES(Math.round(((vlr_cartera_corriente_med/vlr_cartera_total_med)*100) *100)/100,2)+"%";
						}
						
						if(vlr_cartera_total_bog>0){
						   pcj_participacion_corriente_bog=formatNumberES(Math.round(((vlr_cartera_corriente_bog/vlr_cartera_total_bog)*100) *100)/100,2)+"%";
						}
						
						if(vlr_cartera_total_cal>0){
						   pcj_participacion_corriente_cal=formatNumberES(Math.round(((vlr_cartera_corriente_cal/vlr_cartera_total_cal)*100) *100)/100,2)+"%";
						}
							 
						if(vlr_cartera_total_bar>0){
						  pcj_participacion_corriente_bar=formatNumberES(Math.round(((vlr_cartera_corriente_bar/vlr_cartera_total_bar)*100) *100)/100,2)+"%";	 
						}	 				   
						 

						
						$("#vlr_cartera_total_med").html( formatNum(vlr_cartera_total_med,'$') );
						$("#vlr_cartera_total_bog").html( formatNum(vlr_cartera_total_bog,'$') );
						$("#vlr_cartera_total_cal").html( formatNum(vlr_cartera_total_cal,'$') );
						$("#vlr_cartera_total_bar").html( formatNum(vlr_cartera_total_bar,'$') );
						//
						$("#vlr_cupo_utilizado_med").html( formatNum(vlr_cartera_total_med,'$') );
						$("#vlr_cupo_utilizado_bog").html( formatNum(vlr_cartera_total_bog,'$') );
						$("#vlr_cupo_utilizado_cal").html( formatNum(vlr_cartera_total_cal,'$') );
						$("#vlr_cupo_utilizado_bar").html( formatNum(vlr_cartera_total_bar,'$') );
						

						$("#vlr_cartera_corriente_med").html( formatNum(vlr_cartera_corriente_med,'$')  );
						$("#vlr_cartera_corriente_bog").html( formatNum(vlr_cartera_corriente_bog,'$')  );
						$("#vlr_cartera_corriente_cal").html( formatNum(vlr_cartera_corriente_cal,'$')  );
						$("#vlr_cartera_corriente_bar").html( formatNum(vlr_cartera_corriente_bar,'$')  );
						
							//medellin 
						$("#vlr_cartera_1_30_med").html( formatNum(vlr_cartera_1_30_med,'$') );
						$("#vlr_cartera_31_60_med").html( formatNum(vlr_cartera_31_60_med,'$') );
						$("#vlr_cartera_61_90_med").html( formatNum(vlr_cartera_61_90_med,'$') );
						$("#vlr_cartera_91_120_med").html( formatNum(vlr_cartera_91_120_med,'$') );
						$("#vlr_cartera_m_120_med").html( formatNum(vlr_cartera_m_120_med,'$') );
							//bogota 
						$("#vlr_cartera_1_30_bog").html( formatNum(vlr_cartera_1_30_bog,'$') );
						$("#vlr_cartera_31_60_bog").html( formatNum(vlr_cartera_31_60_bog,'$') );
						$("#vlr_cartera_61_90_bog").html( formatNum(vlr_cartera_61_90_bog,'$') );
						$("#vlr_cartera_91_120_bog").html( formatNum(vlr_cartera_91_120_bog,'$') );
						$("#vlr_cartera_m_120_bog").html( formatNum(vlr_cartera_m_120_bog,'$') );
							//cali 
						$("#vlr_cartera_1_30_cal").html( formatNum(vlr_cartera_1_30_cal,'$') );
						$("#vlr_cartera_31_60_cal").html( formatNum(vlr_cartera_31_60_cal,'$') );
						$("#vlr_cartera_61_90_cal").html( formatNum(vlr_cartera_61_90_cal,'$') );
						$("#vlr_cartera_91_120_cal").html( formatNum(vlr_cartera_91_120_cal,'$') );
						$("#vlr_cartera_m_120_cal").html( formatNum(vlr_cartera_m_120_cal,'$') );
							//barranquilla 
						$("#vlr_cartera_1_30_bar").html( formatNum(vlr_cartera_1_30_bar,'$') );
						$("#vlr_cartera_31_60_bar").html( formatNum(vlr_cartera_31_60_bar,'$') );
						$("#vlr_cartera_61_90_bar").html( formatNum(vlr_cartera_61_90_bar,'$') );
						$("#vlr_cartera_91_120_bar").html( formatNum(vlr_cartera_91_120_bar,'$') );
						$("#vlr_cartera_m_120_bar").html( formatNum(vlr_cartera_m_120_bar,'$') );
						
						//participacion
						//medellin
						$("#pcj_participacion_1_30_med").html( pcj_participacion_1_30_med );
						$("#pcj_participacion_31_60_med").html( pcj_participacion_31_60_med );
						$("#pcj_participacion_61_90_med").html( pcj_participacion_61_90_med );
						$("#pcj_participacion_91_120_med").html( pcj_participacion_91_120_med);
						$("#pcj_participacion_m_120_med").html( pcj_participacion_m_120_med );
						//bogota
						$("#pcj_participacion_1_30_bog").html( pcj_participacion_1_30_bog );
						$("#pcj_participacion_31_60_bog").html( pcj_participacion_31_60_bog );
						$("#pcj_participacion_61_90_bog").html( pcj_participacion_61_90_bog );
						$("#pcj_participacion_91_120_bog").html( pcj_participacion_91_120_bog);
			
						$("#pcj_participacion_m_120_bog").html( pcj_participacion_m_120_bog );
						//cali
						$("#pcj_participacion_1_30_cal").html( pcj_participacion_1_30_cal );
						$("#pcj_participacion_31_60_cal").html( pcj_participacion_31_60_cal );
						$("#pcj_participacion_61_90_cal").html( pcj_participacion_61_90_cal );
						$("#pcj_participacion_91_120_cal").html( pcj_participacion_91_120_cal );
						$("#pcj_participacion_m_120_cal").html( pcj_participacion_m_120_cal );
						//barranquilla
						$("#pcj_participacion_1_30_bar").html( pcj_participacion_1_30_bar);
						$("#pcj_participacion_31_60_bar").html( pcj_participacion_31_60_bar);
						$("#pcj_participacion_61_90_bar").html( pcj_participacion_61_90_bar);
						$("#pcj_participacion_91_120_bar").html( pcj_participacion_91_120_bar);
						$("#pcj_participacion_m_120_bar").html( pcj_participacion_m_120_bar);

						$("#pcj_participacion_corriente_med").html( pcj_participacion_corriente_med);
						$("#pcj_participacion_corriente_bog").html( pcj_participacion_corriente_bog);
						$("#pcj_participacion_corriente_cal").html( pcj_participacion_corriente_cal);
						$("#pcj_participacion_corriente_bar").html( pcj_participacion_corriente_bar);
						
						//CLIENTES Y VENCIMIENTOS 
						// CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR
						const data_clientes_61_120_med =dataParMed.filter( item=> (item.c_61_90+item.c_91_120)!=0  );
						const data_clientes_61_120_bog =dataParBog.filter( item=>(item.c_61_90+item.c_91_120)!=0  );
						const data_clientes_61_120_cal =dataParCal.filter( item=>(item.c_61_90+item.c_91_120)!=0  );
						const data_clientes_61_120_bar =dataParBar.filter( item=>(item.c_61_90+item.c_91_120)!=0  );
						
						const vlr_clientes_61_120_med =Object.values(data_clientes_61_120_med).reduce((t, n) => t + (n.c_61_90+n.c_91_120), 0);
						const vlr_clientes_61_120_bog =Object.values(data_clientes_61_120_bog).reduce((t, n) => t + (n.c_61_90+n.c_91_120), 0);
						const vlr_clientes_61_120_cal =Object.values(data_clientes_61_120_cal).reduce((t, n) => t + (n.c_61_90+n.c_91_120), 0);
						const vlr_clientes_61_120_bar =Object.values(data_clientes_61_120_bar).reduce((t, n) => t + (n.c_61_90+n.c_91_120), 0);
						
						const n_clientes_61_120_med=data_clientes_61_120_med.length;
						const n_clientes_61_120_bog=data_clientes_61_120_bog.length;
						const n_clientes_61_120_cal=data_clientes_61_120_cal.length;
						const n_clientes_61_120_bar=data_clientes_61_120_bar.length;
						
						$("#vlr_clientes_61_120_med").html( formatNum(/*vlr_clientes_61_120_med*/ vlr_cartera_61_90_med+vlr_cartera_91_120_med,'$'));
						$("#vlr_clientes_61_120_bog").html( formatNum(vlr_cartera_61_90_bog+vlr_cartera_91_120_bog,'$'));
						$("#vlr_clientes_61_120_cal").html( formatNum(vlr_cartera_61_90_cal+vlr_cartera_91_120_cal,'$'));
						$("#vlr_clientes_61_120_bar").html( formatNum(vlr_cartera_61_90_bar+vlr_cartera_91_120_bar,'$'));
						
						
						$("#n_clientes_61_120_med").html(n_clientes_61_120_med);
						$("#n_clientes_61_120_bog").html(n_clientes_61_120_bog);	$("#n_clientes_61_120_cal").html(n_clientes_61_120_cal);
						$("#n_clientes_61_120_bar").html(n_clientes_61_120_bar);
						
						
						//CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR
						const data_clientes_m_120_med =dataParMed.filter( item=> (item.c_120)!=0  );
						const data_clientes_m_120_bog =dataParBog.filter( item=>(item.c_120)!=0  );
						const data_clientes_m_120_cal =dataParCal.filter( item=>(item.c_120)!=0  );
						const data_clientes_m_120_bar =dataParBar.filter( item=>(item.c_120)!=0  );
						
						
						const vlr_clientes_m_120_med =Object.values(data_clientes_m_120_med).reduce((t, n) => t + (n.c_120), 0);
						const vlr_clientes_m_120_bog =Object.values(data_clientes_m_120_bog).reduce((t, n) => t + (n.c_120), 0);
						const vlr_clientes_m_120_cal =Object.values(data_clientes_m_120_cal).reduce((t, n) => t + (n.c_120), 0);
						const vlr_clientes_m_120_bar =Object.values(data_clientes_m_120_bar).reduce((t, n) => t + (n.c_120), 0);
						
						const n_clientes_m_120_med=data_clientes_m_120_med.length;
						const n_clientes_m_120_bog=data_clientes_m_120_bog.length;	
						const n_clientes_m_120_cal=data_clientes_m_120_cal.length;
						const n_clientes_m_120_bar=data_clientes_m_120_bar.length;
						
						
						$("#vlr_clientes_m_120_med").html( formatNum(vlr_clientes_m_120_med,'$'));
						$("#vlr_clientes_m_120_bog").html( formatNum(vlr_clientes_m_120_bog,'$'));
						$("#vlr_clientes_m_120_cal").html( formatNum(vlr_clientes_m_120_cal,'$'));
						$("#vlr_clientes_m_120_bar").html( formatNum(vlr_clientes_m_120_bar,'$'));
						
						
						$("#n_clientes_m_120_med").html(n_clientes_m_120_med);
						$("#n_clientes_m_120_bog").html(n_clientes_m_120_bog);
						$("#n_clientes_m_120_cal").html(n_clientes_m_120_cal);	
						$("#n_clientes_m_120_bar").html(n_clientes_m_120_bar);
						
						//CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS	
						const data_zonas_10_120_med =dataParMed.filter( item=> item.pcj_c_120>10);
						const data_zonas_10_120_bog =dataParBog.filter( item=> item.pcj_c_120>10);
						const data_zonas_10_120_cal =dataParCal.filter( item=> item.pcj_c_120>10);
						const data_zonas_10_120_bar =dataParBar.filter( item=> item.pcj_c_120>10);

						const vlr_zonas_10_120_med   =Object.values(data_zonas_10_120_med).reduce((t, n) => t + (n.c_120), 0);
						const vlr_zonas_10_120_bog   =Object.values(data_zonas_10_120_bog).reduce((t, n) => t + (n.c_120), 0);
						const vlr_zonas_10_120_cal   =Object.values(data_zonas_10_120_cal).reduce((t, n) => t + (n.c_120), 0);
						const vlr_zonas_10_120_bar   =Object.values(data_zonas_10_120_bar).reduce((t, n) => t + (n.c_120), 0);

						const n_zonas_10_120_med    =data_zonas_10_120_med.length;
						const n_zonas_10_120_bog	=data_zonas_10_120_bog.length;
						const n_zonas_10_120_cal	=data_zonas_10_120_cal.length;
						const n_zonas_10_120_bar	=data_zonas_10_120_bar.length;
						
						
						$("#vlr_zonas_10_120_med").html( formatNum(vlr_zonas_10_120_med,'$') );
						$("#vlr_zonas_10_120_bog").html( formatNum(vlr_zonas_10_120_bog,'$') );
						$("#vlr_zonas_10_120_cal").html( formatNum(vlr_zonas_10_120_cal,'$') );
						$("#vlr_zonas_10_120_bar").html( formatNum(vlr_zonas_10_120_bar,'$') );
						
						$("#n_zonas_10_120_med").html(n_zonas_10_120_med);
						$("#n_zonas_10_120_bog").html(n_zonas_10_120_bog);						
						$("#n_zonas_10_120_cal").html(n_zonas_10_120_cal);
						$("#n_zonas_10_120_bar").html(n_zonas_10_120_bar);
						
						$("#prom_venta_med").html(`<div class="spinner-border text-primary" role="status"></div>`);
						$("#dias_cartera_med").html(`<div class="spinner-border text-primary" role="status"></div>`);
						
						$("#prom_venta_bog").html(`<div class="spinner-border text-primary" role="status"></div>`);
						$("#dias_cartera_bog").html(`<div class="spinner-border text-primary" role="status"></div>`);
						
						$("#prom_venta_cal").html(`<div class="spinner-border text-primary" role="status"></div>`);
						$("#dias_cartera_cal").html(`<div class="spinner-border text-primary" role="status"></div>`);
						
						$("#prom_venta_bar").html(`<div class="spinner-border text-primary" role="status"></div>`);
						$("#dias_cartera_bar").html(`<div class="spinner-border text-primary" role="status"></div>`);
						
						/*DIAS DE INVENTARIOS*/
						infoVentaOficina('2100',ano,mes)
						.then(resp=>{
							console.log({resp});
							promedio =resp.promedio;
			
							$("#prom_venta_med").html( formatNum(promedio,'$') );
							dias_inv_med = (vlr_cartera_total_med/promedio)*30
							console.log({dias_inv_med});
							$("#dias_cartera_med").html(formatNumberES( dias_inv_med,2) );
							
						})
						infoVentaOficina('2200',ano,mes)
						.then(resp=>{
						
							promedio =resp.promedio;
			
							$("#prom_venta_bog").html( formatNum(promedio,'$') );
							dias_inv_bog = (vlr_cartera_total_bog/promedio)*30
							$("#dias_cartera_bog").html(formatNumberES( dias_inv_bog,2) );
							
						})	
						infoVentaOficina('2300',ano,mes)
						.then(resp=>{
						
							promedio =resp.promedio;
			
							$("#prom_venta_cal").html( formatNum(promedio,'$') );
							dias_inv_cal = (vlr_cartera_total_cal/promedio)*30
							$("#dias_cartera_cal").html(formatNumberES( dias_inv_cal,2) );
							
						})	
						
						infoVentaOficina('2400',ano,mes)
						.then(resp=>{
						
							promedio =resp.promedio;
			
							$("#prom_venta_bar").html( formatNum(promedio,'$') );
							dias_inv_bar = (vlr_cartera_total_bar/promedio)*30
							$("#dias_cartera_bar").html(formatNumberES( dias_inv_bar,2) );
							
						})	
						
					   break;

					}//


			})
			.catch(err=>{
				console.error(err);
			})
			
	
			//INFO DE LOS CUPOS ;
			infoCupos(org,ano,mes)
			.then(resp=>{
				
				ShowHideLoading(true,'cupos','table',org);
				ShowHideLoading(false,'cupos','spinner',org);
				//MULTIDROGAS
				const dataCuposMont=resp.filter( item=> item.zona_ventas.substring(0,2)  =='11');
				const dataCuposCart=resp.filter( item=> item.zona_ventas.substring(0,2)  =='12');
				//ROMA 
				const dataCuposMed=resp.filter( item=> item.zona_ventas.substring(0,2)  =='21');
				const dataCuposBog=resp.filter( item=> item.zona_ventas.substring(0,2)  =='22');
				const dataCuposCal=resp.filter( item=> item.zona_ventas.substring(0,2)  =='23');
				const dataCuposBar=resp.filter( item=> item.zona_ventas.substring(0,2)  =='24');
				
				switch(org){
					
					case "1000":
						
						const vlr_cupos_autorizado_mont=Object.values(dataCuposMont).reduce((t, n) => t + n.cupo_autorizado, 0);
						const vlr_cupos_utilizado_mont=Object.values(dataCuposMont).reduce((t, n) => t + n.cartera, 0);
						const vlr_cupos_sobrecupo_mont=Object.values(dataCuposMont).reduce((t, n) => t + n.sobrecupo, 0);
						const vlr_cupos_disponible_mont=Object.values(dataCuposMont).reduce((t, n) => t + n.cupo_disponibles, 0);
						//info cupos cartagena
						const vlr_cupos_autorizado_cart=Object.values(dataCuposCart).reduce((t, n) => t + n.cupo_autorizado, 0);
						const vlr_cupos_utilizado_cart=Object.values(dataCuposCart).reduce((t, n) => t + n.cartera, 0);
						const vlr_cupos_sobrecupo_cart=Object.values(dataCuposCart).reduce((t, n) => t + n.sobrecupo, 0);
						const vlr_cupos_disponible_cart=Object.values(dataCuposCart).reduce((t, n) => t + n.cupo_disponibles, 0);
						
						part_cupos_utilizados_mont=0;
						part_cupos_utilizados_cart=0;
						part_cupos_sobrecupo_mont=0;
						part_cupos_sobrecupo_cart=0;
						part_cupos_disponible_mont=0;
						part_cupos_disponible_cart=0;
						
						
						if(vlr_cupos_autorizado_mont>0){
						  part_cupos_utilizados_mont=formatNumberES( Math.round( ((vlr_cupos_utilizado_mont/vlr_cupos_autorizado_mont)*100)*100 )/100,2)+"%";  
						 }
						
						if(vlr_cupos_autorizado_cart>0){
						   part_cupos_utilizados_cart=formatNumberES( Math.round( ((vlr_cupos_utilizado_cart/vlr_cupos_autorizado_cart)*100)*100 )/100,2)+"%";
						 }
						 
						 if(vlr_cupos_autorizado_mont>0){
							part_cupos_sobrecupo_mont=formatNumberES( Math.round( ((vlr_cupos_sobrecupo_mont/vlr_cupos_autorizado_mont)*100)*100 )/100,2)+"%";
						  }
						 
						 if(vlr_cupos_autorizado_cart>0){
						    part_cupos_sobrecupo_cart=formatNumberES( Math.round( ((vlr_cupos_sobrecupo_cart/vlr_cupos_autorizado_cart)*100)*100 )/100,2)+"%";	
						  }
						
						 if(vlr_cupos_autorizado_mont>0){
							 part_cupos_disponible_mont=formatNumberES( Math.round( ((vlr_cupos_disponible_mont/vlr_cupos_autorizado_mont)*100)*100 )/100,2)+"%";
						  }
						
						  if(vlr_cupos_autorizado_cart>0){
							 part_cupos_disponible_cart=formatNumberES( Math.round( ((vlr_cupos_disponible_cart/vlr_cupos_autorizado_cart)*100)*100 )/100,2)+"%";	 
						  }

						$("#vlr_cupos_total_mont").html( formatNum(vlr_cupos_autorizado_mont,'$') );
						$("#vlr_cupos_utilizado_mont").html( formatNum(vlr_cupos_utilizado_mont,'$') );
						$("#vlr_cupos_sobrecupo_mont").html( formatNum(vlr_cupos_sobrecupo_mont,'$') );
						$("#vlr_cupos_disponible_mont").html( formatNum(vlr_cupos_disponible_mont,'$') );
						$("#part_cupos_utilizados_mont").html( part_cupos_utilizados_mont );
						$("#part_cupos_sobrecupo_mont").html( part_cupos_sobrecupo_mont);
						$("#part_cupos_disponible_mont").html( part_cupos_disponible_mont);
						
						$("#vlr_cupos_total_cart").html( formatNum(vlr_cupos_autorizado_cart,'$') );
						$("#vlr_cupos_utilizado_cart").html( formatNum(vlr_cupos_utilizado_cart,'$') );
						$("#vlr_cupos_sobrecupo_cart").html( formatNum(vlr_cupos_sobrecupo_cart,'$') );
						$("#vlr_cupos_disponible_cart").html( formatNum(vlr_cupos_disponible_cart,'$') );
						$("#part_cupos_utilizados_cart").html( part_cupos_utilizados_cart );
						$("#part_cupos_sobrecupo_cart").html( part_cupos_sobrecupo_cart);
						$("#part_cupos_disponible_cart").html( part_cupos_disponible_cart);
						
					break;
					case "2000":
						//medellin
						const vlr_cupos_autorizado_med=Object.values(dataCuposMed).reduce((t, n) => t + n.cupo_autorizado, 0);
						const vlr_cupos_utilizado_med =Object.values(dataCuposMed).reduce((t, n) => t + n.cartera, 0);
						const vlr_cupos_sobrecupo_med =Object.values(dataCuposMed).reduce((t, n) => t + n.sobrecupo, 0);
						const vlr_cupos_disponible_med=Object.values(dataCuposMed).reduce((t, n) => t + n.cupo_disponibles, 0);
						
						part_cupos_utilizados_med=0;
						part_cupos_sobrecupos_med=0;
						part_cupos_disponible_med=0;
						
						if(vlr_cupos_autorizado_med>0){
							
						    part_cupos_utilizados_med=formatNumberES(Math.round( ((vlr_cupos_utilizado_med/vlr_cupos_autorizado_med)*100) *100)/100,2)+"%"; 

						    part_cupos_sobrecupos_med=formatNumberES(Math.round( ((vlr_cupos_sobrecupo_med/vlr_cupos_autorizado_med)*100) *100)/100,2)+"%";
						   
						
						   part_cupos_disponible_med=formatNumberES(Math.round( ((vlr_cupos_disponible_med/vlr_cupos_autorizado_med)*100) *100)/100,2)+"%";
						}
						
						
						//bogota
						const vlr_cupos_autorizado_bog=Object.values(dataCuposBog).reduce((t, n) => t + n.cupo_autorizado, 0);
						const vlr_cupos_utilizado_bog =Object.values(dataCuposBog).reduce((t, n) => t + n.cartera, 0);
						const vlr_cupos_sobrecupo_bog =Object.values(dataCuposBog).reduce((t, n) => t + n.sobrecupo, 0);
						const vlr_cupos_disponible_bog=Object.values(dataCuposBog).reduce((t, n) => t + n.cupo_disponibles, 0);
						
						part_cupos_utilizados_bog=0;
						part_cupos_sobrecupos_bog=0;
						part_cupos_disponible_bog=0;
						
						if(vlr_cupos_autorizado_bog>0){
							
						   part_cupos_utilizados_bog=formatNumberES(Math.round( ((vlr_cupos_utilizado_bog/vlr_cupos_autorizado_bog)*100) *100)/100,2)+"%"; 

						   part_cupos_sobrecupos_bog=formatNumberES(Math.round( ((vlr_cupos_sobrecupo_bog/vlr_cupos_autorizado_bog)*100) *100)/100,2)+"%";

						   part_cupos_disponible_bog=formatNumberES(Math.round( ((vlr_cupos_disponible_bog/vlr_cupos_autorizado_bog)*100) *100)/100,2)+"%";
						 }
						
						
						//cali
						const vlr_cupos_autorizado_cal=Object.values(dataCuposCal).reduce((t, n) => t + n.cupo_autorizado, 0);
						const vlr_cupos_utilizado_cal =Object.values(dataCuposCal).reduce((t, n) => t + n.cartera, 0);
						const vlr_cupos_sobrecupo_cal =Object.values(dataCuposCal).reduce((t, n) => t + n.sobrecupo, 0);
						const vlr_cupos_disponible_cal=Object.values(dataCuposCal).reduce((t, n) => t + n.cupo_disponibles, 0);	
						
						part_cupos_utilizados_cal=0;
						part_cupos_sobrecupos_cal=0;
						part_cupos_disponible_cal=0;
						
						if(vlr_cupos_autorizado_cal>0){
							
						   part_cupos_utilizados_cal=formatNumberES(Math.round( ((vlr_cupos_utilizado_cal/vlr_cupos_autorizado_cal)*100) *100)/100,2)+"%";
		
							part_cupos_sobrecupos_cal=formatNumberES(Math.round( ((vlr_cupos_sobrecupo_cal/vlr_cupos_autorizado_cal)*100) *100)/100,2)+"%";
		
						   part_cupos_disponible_cal=formatNumberES(Math.round( ((vlr_cupos_disponible_cal/vlr_cupos_autorizado_cal)*100) *100)/100,2)+"%";
						 }
						 
						 
						
						//barranquilla
						const vlr_cupos_autorizado_bar=Object.values(dataCuposBar).reduce((t, n) => t + n.cupo_autorizado, 0);
						const vlr_cupos_utilizado_bar =Object.values(dataCuposBar).reduce((t, n) => t + n.cartera, 0);
						const vlr_cupos_sobrecupo_bar =Object.values(dataCuposBar).reduce((t, n) => t + n.sobrecupo, 0);
						const vlr_cupos_disponible_bar=Object.values(dataCuposBar).reduce((t, n) => t + n.cupo_disponibles, 0);	
						
						part_cupos_utilizados_bar=0;
						part_cupos_sobrecupos_bar=0;
						part_cupos_disponible_bar=0;
				
						if(vlr_cupos_autorizado_bar>0){
							
						    part_cupos_utilizados_bar=formatNumberES(Math.round( ((vlr_cupos_utilizado_bar/vlr_cupos_autorizado_bar)*100) *100)/100,2)+"%";
							
							part_cupos_sobrecupos_bar=formatNumberES(Math.round( ((vlr_cupos_sobrecupo_bar/vlr_cupos_autorizado_bar)*100) *100)/100,2)+"%";
							
							part_cupos_disponible_bar=formatNumberES(Math.round( ((vlr_cupos_disponible_bar/vlr_cupos_autorizado_bar)*100) *100)/100,2)+"%";
						}
						
						///medellin		
						$("#vlr_cupos_total_med").html( formatNum(vlr_cupos_autorizado_med,'$') );
						$("#vlr_cupos_utilizado_med").html( formatNum(vlr_cupos_utilizado_med,'$') );
						$("#vlr_cupos_sobrecupo_med").html( formatNum(vlr_cupos_sobrecupo_med,'$') );
						$("#vlr_cupos_disponible_med").html( formatNum(vlr_cupos_disponible_med,'$') );
						
						$("#part_cupos_utilizados_med").html(part_cupos_utilizados_med);
						$("#part_cupos_sobrecupos_med").html(part_cupos_sobrecupos_med);
						$("#part_cupos_disponible_med").html(part_cupos_disponible_med);
						
						//bogota 
						$("#vlr_cupos_total_bog").html( formatNum(vlr_cupos_autorizado_bog,'$') );
						$("#vlr_cupos_utilizado_bog").html( formatNum(vlr_cupos_utilizado_bog,'$') );
						$("#vlr_cupos_sobrecupo_bog").html( formatNum(vlr_cupos_sobrecupo_bog,'$') );
						$("#vlr_cupos_disponible_bog").html( formatNum(vlr_cupos_disponible_bog,'$') );
						
						$("#part_cupos_utilizados_bog").html(part_cupos_utilizados_bog);
						$("#part_cupos_sobrecupos_bog").html(part_cupos_sobrecupos_bog);
						$("#part_cupos_disponible_bog").html(part_cupos_disponible_bog);						
						
						//cali
						$("#vlr_cupos_total_cal").html( formatNum(vlr_cupos_autorizado_cal,'$') );
						$("#vlr_cupos_utilizado_cal").html( formatNum(vlr_cupos_utilizado_cal,'$') );
						$("#vlr_cupos_sobrecupo_cal").html( formatNum(vlr_cupos_sobrecupo_cal,'$') );
						$("#vlr_cupos_disponible_cal").html( formatNum(vlr_cupos_disponible_cal,'$') );
						
						$("#part_cupos_utilizados_cal").html(part_cupos_utilizados_cal);
						$("#part_cupos_sobrecupos_cal").html(part_cupos_sobrecupos_cal);
						$("#part_cupos_disponible_cal").html(part_cupos_disponible_cal);							
						
						//barranquilla
						$("#vlr_cupos_total_bar").html( formatNum(vlr_cupos_autorizado_bar,'$') );
						$("#vlr_cupos_utilizado_bar").html( formatNum(vlr_cupos_utilizado_bar,'$') );
						$("#vlr_cupos_sobrecupo_bar").html( formatNum(vlr_cupos_sobrecupo_bar,'$') );
						$("#vlr_cupos_disponible_bar").html( formatNum(vlr_cupos_disponible_bar,'$') );
						
						$("#part_cupos_utilizados_bar").html(part_cupos_utilizados_bar);
						$("#part_cupos_sobrecupos_bar").html(part_cupos_sobrecupos_bar);
						$("#part_cupos_disponible_bar").html(part_cupos_disponible_bar);							
						
					break;
				
				}
				
			})
			.catch(e=>{
				console.error(e);
			})
		
			//INFO DE LAS VISITAS 
			infoVisitas(org,ano,mes)
			.then(resp=>{ 
				console.warn({resp});
				ShowHideLoading(true,'visitas','table',org);
				ShowHideLoading(false,'visitas','spinner',org);
				
				ShowHideLoading(true,'juridica','table',org);
				ShowHideLoading(false,'juridica','spinner',org);
				
				switch(org){
				   
					case "1000":
						
						const dataVisitasClienteMont   = resp.filter( item=> item.zona_ventas.substring(0,2)  =='11');
						const dataVisitasClienteCart   = resp.filter( item=> item.zona_ventas.substring(0,2)  =='12');
						
						console.log({dataVisitasClienteCart});
						
						const dataVisitasZonasMont     = resp.filter( item=> item.zona_ventas.substring(0,2)  =='11');
						const dataVisitasZonasCart     = resp.filter( item=> item.zona_ventas.substring(0,2)  =='12');
						
						let cant_visitas_estado_c =dataVisitasClienteMont.filter(item=> item.estado=='C');
						let cant_visitas_estado_v =dataVisitasClienteMont.filter(item=> item.estado=='V');
						
						let cant_visitas_cart_estado_c =dataVisitasClienteCart.filter(item=> item.estado=='C');
						let cant_visitas_cart_estado_v =dataVisitasClienteCart.filter(item=> item.estado=='V');
						
						 cont_zonas_mont	=0;
						 zona_aux_mont		='';
						 cont_zonas_cart	=0;
						 zona_aux_cart		='';
						
						
						dataVisitasZonasMont.forEach(zona=>{
							console.log(zona_aux_mont+'-'+zona.zona_ventas);
							if(zona_aux_mont!=zona.zona_ventas){
							   cont_zonas_mont++;
							   zona_aux_mont=zona.zona_ventas;
							 }
							   
						});
						dataVisitasZonasCart.forEach(zona=>{
							
							if(zona_aux_cart!=zona.zona_ventas){
							   cont_zonas_cart++;
							   zona_aux_cart=zona.zona_ventas;
							 }
							   
						});
						
						
						const cant_visitas_clientes_mont=dataVisitasClienteMont.length;
						const cant_visitas_clientes_cart=dataVisitasClienteCart.length;

						
						
						$("#cant_visitas_clientes_mont_p").html(cant_visitas_clientes_mont);
						$("#cant_visitas_clientes_mont_c").html(cant_visitas_estado_c.length);
						$("#cant_visitas_clientes_mont_v").html(cant_visitas_estado_v.length);
						console.log();
						$("#cant_visitas_clientes_cart_p").html(cant_visitas_clientes_cart);
						$("#cant_visitas_clientes_cart_c").html(cant_visitas_cart_estado_c.length);
						$("#cant_visitas_clientes_cart_v").html(cant_visitas_cart_estado_v.length);
						
						$("#cant_visitas_zonas_mont").html(cont_zonas_mont);
						$("#cant_visitas_zonas_cart").html(cont_zonas_cart);
						
					break;
					case "2000":
						
						const dataVisitasClienteMed   = resp.filter( item=> item.zona_ventas.substring(0,2)  =='21');
						const dataVisitasClienteBog   = resp.filter( item=> item.zona_ventas.substring(0,2)  =='22');
						const dataVisitasClienteCal   = resp.filter( item=> item.zona_ventas.substring(0,2)  =='23');
						const dataVisitasClienteBar   = resp.filter( item=> item.zona_ventas.substring(0,2)  =='24');
						
						const dataVisitasZonasMed     = resp.filter( item=> item.zona_ventas.substring(0,2)  =='21');
						const dataVisitasZonasBog     = resp.filter( item=> item.zona_ventas.substring(0,2)  =='22');
						const dataVisitasZonasCal     = resp.filter( item=> item.zona_ventas.substring(0,2)  =='23');
						const dataVisitasZonasBar     = resp.filter( item=> item.zona_ventas.substring(0,2)  =='24');
						
						 cont_zonas_med	=0;
						 zona_aux_med	='';
						 cont_zonas_bog	=0;
						 zona_aux_bog	='';
						 cont_zonas_cal	=0;
						 zona_aux_cal	='';
					 	 cont_zonas_bar	=0;
						 zona_aux_bar	='';
						
						
						dataVisitasZonasMed.forEach(zona=>{
			
							if(zona_aux_med!=zona.zona_ventas){
							   cont_zonas_med++;
							   zona_aux_med=zona.zona_ventas;
							 }
							   
						});
						dataVisitasZonasBog.forEach(zona=>{
							
							if(zona_aux_bog!=zona.zona_ventas){
							   cont_zonas_bog++;
							   zona_aux_bog=zona.zona_ventas;
							 }
							   
						});
						dataVisitasZonasCal.forEach(zona=>{
							
							if(zona_aux_cal!=zona.zona_ventas){
							   cont_zonas_cal++;
							   zona_aux_cal=zona.zona_ventas;
							 }
							   
						});
						dataVisitasZonasBar.forEach(zona=>{
							
							if(zona_aux_bar!=zona.zona_ventas){
							   cont_zonas_bar++;
							   zona_aux_bar=zona.zona_ventas;
							 }
							   
						});
						
						const cant_visitas_clientes_med=dataVisitasClienteMed.length;
						const cant_visitas_clientes_bog=dataVisitasClienteBog.length;
						const cant_visitas_clientes_cal=dataVisitasClienteCal.length;
						const cant_visitas_clientes_bar=dataVisitasClienteBar.length;
						
						
						cant_visitas_med_estado_c =dataVisitasClienteMed.filter(itesm=> item.estado=='C')
						cant_visitas_bog_estado_c =dataVisitasClienteBog.filter(itesm=> item.estado=='C')
						cant_visitas_cal_estado_c =dataVisitasClienteCal.filter(itesm=> item.estado=='C')
						cant_visitas_bar_estado_c =dataVisitasClienteBar.filter(itesm=> item.estado=='C')
						
						cant_visitas_med_estado_v =dataVisitasClienteMed.filter(itesm=> item.estado=='V')
						cant_visitas_bog_estado_v =dataVisitasClienteBog.filter(itesm=> item.estado=='V')
						cant_visitas_cal_estado_v =dataVisitasClienteCal.filter(itesm=> item.estado=='V')
						cant_visitas_bar_estado_v =dataVisitasClienteBar.filter(itesm=> item.estado=='V')
						
						
						$("#cant_visitas_clientes_med_p").html(cant_visitas_clientes_med);
						$("#cant_visitas_clientes_bog_p").html(cant_visitas_clientes_bog);
						$("#cant_visitas_clientes_cal_p").html(cant_visitas_clientes_cal);
						$("#cant_visitas_clientes_bar_p").html(cant_visitas_clientes_bar);
						
												
						$("#cant_visitas_clientes_med_c").html(cant_visitas_med_estado_c.length);
						$("#cant_visitas_clientes_bog_c").html(cant_visitas_bog_estado_c.length);
						$("#cant_visitas_clientes_cal_c").html(cant_visitas_cal_estado_c.length);
						$("#cant_visitas_clientes_bar_c").html(cant_visitas_bar_estado_c.length);
						
						$("#cant_visitas_clientes_med_v").html(cant_visitas_med_estado_v.length);
						$("#cant_visitas_clientes_bog_v").html(cant_visitas_bog_estado_v.length);
						$("#cant_visitas_clientes_cal_v").html(cant_visitas_cal_estado_v.length);
						$("#cant_visitas_clientes_bar_v").html(cant_visitas_bar_estado_v.length);
						
						
						$("#cant_visitas_zonas_med").html(cont_zonas_med);
						$("#cant_visitas_zonas_bog").html(cont_zonas_bog);
						$("#cant_visitas_zonas_cal").html(cont_zonas_cal);
						$("#cant_visitas_zonas_bar").html(cont_zonas_bar);
						
						
					break;
						
			    }
				
			})
			.catch(e=>{
				console.error(e);
			});
			
			infoClientes(org,ano,mes)
			.then(resp=>{
				
				
				if(resp.length==0) return;
				ShowHideLoading(true,'nuevos','table',org);
				ShowHideLoading(false,'nuevos','spinner',org);
			
				const datainfoClienteMont =resp.filter( item=> item.sol_oficina.substring(0,2)=='11' );
				const datainfoClienteCart =resp.filter( item=> item.sol_oficina.substring(0,2)=='12' );
				
				const datainfoClienteMed =resp.filter( item=> item.sol_oficina.substring(0,2)=='21' );
				const datainfoClienteBog =resp.filter( item=> item.sol_oficina.substring(0,2)=='22' );
				const datainfoClienteCal =resp.filter( item=> item.sol_oficina.substring(0,2)=='23' );
				const datainfoClienteBar =resp.filter( item=> item.sol_oficina.substring(0,2)=='24' );

				switch(org){
					case "1000":
						
						const dmont=datainfoClienteMont[0];
						const dcart=datainfoClienteCart[0];
						
						//MONTERIA
						const part_sol_recibidas_mont=100
						const part_sol_aprobadas_mont=formatNumberES( Math.round( ((dmont.cant_aprobadas/dmont.total)*100)*100)/100,2)+"%";
						const part_sol_rechazadas_mont=formatNumberES(Math.round( ((dmont.cant_rechazadas/dmont.total)*100) *100 )/100,2)+"%";
						const part_sol_aplazadas_mont=formatNumberES(Math.round( ((dmont.cant_aplazadas/dmont.total)*100)*100)/100,2)+"%";
						//CARTAGENA 
						const part_sol_recibidas_cart=100
						const part_sol_aprobadas_cart=formatNumberES(Math.round( ((dcart.cant_aprobadas/dcart.total)*100)*100)/100,2)+"%";
						const part_sol_rechazadas_cart=formatNumberES(Math.round( ((dcart.cant_rechazadas/dcart.total)*100)*100)/100,2)+"%";
						const part_sol_aplazadas_cart=formatNumberES(Math.round( ((dcart.cant_aplazadas/dcart.total)*100)*100)/100,2)+"%";
						
						$("#cant_sol_recibidas_mont").html(dmont.total);
						$("#part_sol_recibidas_mont").html(part_sol_recibidas_mont);
						
						$("#cant_sol_aprobadas_mont").html(dmont.cant_aprobadas);
						$("#part_sol_aprobadas_mont").html(part_sol_aprobadas_mont);
														   
						$("#vlr_cupos_aprobados_mont").html( formatNum(dmont.cupo_aprobado,'$'));
						
						$("#cant_sol_rechazadas_mont").html(dmont.cant_rechazadas);
						$("#part_sol_rechazadas_mont").html(part_sol_rechazadas_mont);
						
						$("#cant_sol_aplazadas_mont").html(dmont.cant_aplazadas);
						$("#part_sol_aplazadas_mont").html(part_sol_aplazadas_mont);
						
						//cartagena
						$("#cant_sol_recibidas_cart").html(dcart.total);
						$("#part_sol_recibidas_cart").html(part_sol_recibidas_cart);
						
						$("#cant_sol_aprobadas_cart").html(dcart.cant_aprobadas);
						$("#part_sol_aprobadas_cart").html(part_sol_aprobadas_cart);
														   
						$("#vlr_cupos_aprobados_cart").html(formatNum(dcart.cupo_aprobado,'$'));
						
						$("#cant_sol_rechazadas_cart").html(dcart.cant_rechazadas);
						$("#part_sol_rechazadas_cart").html(part_sol_rechazadas_cart);
						
						$("#cant_sol_aplazadas_cart").html(dcart.cant_aplazadas);
						$("#part_sol_aplazadas_cart").html(part_sol_aplazadas_cart);
						
					break;
					case "2000":
						
						const dmed=datainfoClienteMed[0];
						const dmbog=datainfoClienteBog[0];
						const dcal=datainfoClienteCal[0];
						const dbar=datainfoClienteBar[0];
						
						
						//MEDELLIN 
						const part_sol_recibidas_med=100+"%"
						const part_sol_aprobadas_med= formatNumberES( Math.round( ((dmed.cant_aprobadas/dmed.total)*100)*100)/100,2)+"%";
						const part_sol_rechazadas_med=formatNumberES( Math.round( ((dmed.cant_rechazadas/dmed.total)*100)*100)/100 ,2)+"%";
						const part_sol_aplazadas_mmed=formatNumberES( Math.round( ((dmed.cant_aplazadas/dmed.total)*100)*100)/100 ,2)+"%";
						//BOGOTA 
						const part_sol_recibidas_bog	=100+"%"
						const part_sol_aprobadas_bog	=formatNumberES(Math.round( ((dmbog.cant_aprobadas/dmbog.total)*100)*100)/100,2)+"%";
						const part_sol_rechazadas_bog	=formatNumberES(Math.round(((dmbog.cant_rechazadas/dmbog.total)*100)*100)/100,2)+"%";
						const part_sol_aplazadas_bog	=formatNumberES(Math.round(((dmbog.cant_aplazadas/dmbog.total)*100)*100)/100,2)+"%";
						//CALI 
						const part_sol_recibidas_cal=100+"%"
						const part_sol_aprobadas_cal=formatNumberES(Math.round( ((dcal.cant_aprobadas/dcal.total)*100)*100)/100,2)+"%";
						const part_sol_rechazadas_cal=formatNumberES(Math.round( ((dcal.cant_rechazadas/dcal.total)*100)*100)/100,2)+"%";
						const part_sol_aplazadas_cal=formatNumberES(Math.round( ((dcal.cant_aplazadas/dcal.total)*100)*100)/100,2)+"%";
						//BARRANQUILLA 
						const part_sol_recibidas_bar=100+"%"
						const part_sol_aprobadas_bar=formatNumberES(Math.round(((dbar.cant_aprobadas/dbar.total)*100)*100)/100,2)+"%";
						const part_sol_rechazadas_bar=formatNumberES(Math.round(((dbar.cant_rechazadas/dbar.total)*100)*100)/100,2)+"%";
						const part_sol_aplazadas_bar=formatNumberES(Math.round(((dbar.cant_aplazadas/dbar.total)*100)*100)/100,2)+"%";
						
						
						//MEDELLIN
						$("#cant_sol_recibidas_med").html(dmed.total);
						$("#part_sol_recibidas_med").html(part_sol_recibidas_med);
						
						$("#cant_sol_aprobadas_med").html(dmed.cant_aprobadas);
						$("#part_sol_aprobadas_med").html(part_sol_aprobadas_med);
														   
						$("#vlr_cupos_aprobados_med").html( formatNum(dmed.cupo_aprobado,'$') );
						
						$("#cant_sol_rechazadas_med").html(dmed.cant_rechazadas);
						$("#part_sol_rechazadas_med").html(part_sol_rechazadas_med);
						
						$("#cant_sol_aplazadas_med").html(dmed.cant_aplazadas);
						$("#part_sol_aplazadas_med").html(part_sol_aplazadas_med);	
						
						//BOGOTA
						$("#cant_sol_recibidas_bog").html(dmbog.total);
						$("#part_sol_recibidas_bog").html(part_sol_recibidas_bog);
						
						$("#cant_sol_aprobadas_bog").html(dmbog.cant_aprobadas);
						$("#part_sol_aprobadas_bog").html(part_sol_aprobadas_bog);
														   
						$("#vlr_cupos_aprobados_bog").html( formatNum(dmbog.cupo_aprobado,'$') );
						
						$("#cant_sol_rechazadas_bog").html(dmbog.cant_rechazadas);
						$("#part_sol_rechazadas_bog").html(part_sol_rechazadas_bog);
						
						$("#cant_sol_aplazadas_bog").html(dmbog.cant_aplazadas);
						$("#part_sol_aplazadas_bog").html(part_sol_aplazadas_bog);
						//CALI
						$("#cant_sol_recibidas_cal").html(dcal.total);
						$("#part_sol_recibidas_cal").html(part_sol_recibidas_cal);
						
						$("#cant_sol_aprobadas_cal").html(dcal.cant_aprobadas);
						$("#part_sol_aprobadas_cal").html(part_sol_aprobadas_cal);
														   
						$("#vlr_cupos_aprobados_cal").html( formatNum(dcal.cupo_aprobado,'$') );
						
						$("#cant_sol_rechazadas_cal").html(dcal.cant_rechazadas);
						$("#part_sol_rechazadas_cal").html(part_sol_rechazadas_cal);
						
						$("#cant_sol_aplazadas_cal").html(dcal.cant_aplazadas);
						$("#part_sol_aplazadas_cal").html(part_sol_aplazadas_cal);
						//BARRANQUILLA
						$("#cant_sol_recibidas_bar").html(dbar.total);
						$("#part_sol_recibidas_bar").html(part_sol_recibidas_bar);
						
						$("#cant_sol_aprobadas_bar").html(dbar.cant_aprobadas);
						$("#part_sol_aprobadas_bar").html(part_sol_aprobadas_bar);
														   
						$("#vlr_cupos_aprobados_bar").html( formatNum(dbar.cupo_aprobado,'$') );
						
						$("#cant_sol_rechazadas_bar").html(dbar.cant_rechazadas);
						$("#part_sol_rechazadas_bar").html(part_sol_rechazadas_bar);
						
						$("#cant_sol_aplazadas_bar").html(dbar.cant_aplazadas);
						$("#part_sol_aplazadas_bar").html(part_sol_aplazadas_bar);	
						
					break;
			    }
				
			})
			.catch(e=>{
				console.error(e);
			})
			
			
		}
		catch(e){
			console.error(e);
		}

	});//click
	
})
