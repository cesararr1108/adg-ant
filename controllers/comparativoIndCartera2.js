var oficinas =[];



async function obtenerMesAnio(){

		try{
			const data={
				op:'MES_ANO',
				link:"../models/comparativoIndCarter.php"
			};
			let  anios =await enviarPeticion(data);
			mesActual=anios.mes;
			anios=anios.anio;
			
			
			if(anios.length==0){ return; }	
			
			let p=`<option value="0">Seleccionar</option>`;
			anios.forEach(item=>{
				p+=`<option value="${item}">${item}</option>`
			});

			$("#ano").html(p);
			$("#mes").val(mesActual);

		}catch(e){
			console.error(e);
		}

}

function obtenerOficinas(){
	return  enviarPeticion({op:'18',link: "../models/Usuarios.php"});
}

 function componeteEncabezado(org){
  
  const ano=$("#ano").val();
  const mes=$("#mes").val();
  const oficinasVentas=oficinas.filter(item=>item.OFICINA_VENTAS==$("#oficinas").val());

  switch(org.substring(0,1)){
	  case "1": color='warning'; break;
	  case "2": color='info'; break;
  }
	
  try{
	 
    $("#div_"+org).html(`<div class="alert alert-${color}">Cargando...</div>`);
	$("#div_cumplimientos_"+org).html(`<div class="alert alert-${color}">Cargando...</div>`);
	  
	const paramPresupuesto={
	   org:org,ano:ano,mes:mes,op:"S_P",link:"../models/comparativoIndCarter.php" 
	}
	const paramCarteraEdades={
	   org:org,ano:ano,mes:mes,op:"C_X_E",link:"../models/comparativoIndCarter.php"  
	}
    const paramCupos={
	   org:org,ano:ano,mes:mes,op:"C_CUPOS",link:"../models/comparativoIndCarter.php"  
    }	   
    const paramVisitas={
		 org:org,ano:ano,mes:mes,op:"C_VISITAS",link:"../models/comparativoIndCarter.php"  
	}
    const paramClientes={
		 org:org,ano:ano,mes:mes,op:"C_NUEVOS",link:"../models/comparativoIndCarter.php"  
	}
		
	//Resp= await run_promises(); 
	 //console.log(Resp);
	//RESULTADOS GENERALES

	const dataPresupuesto  = enviarPeticion(paramPresupuesto);
	const dataCarteraEdades= enviarPeticion(paramCarteraEdades);
    const infoCupos 	   = enviarPeticion(paramCupos);
    const infoVisitas      = enviarPeticion(paramVisitas);
    const infoClientes     = enviarPeticion(paramClientes);
   //CUMPLIMIENTOS
   /*let dataPresupuesto=await enviarPeticion(paramPresupuesto);	
   resp	=dataPresupuesto[0].datos1;
   resp_ant=dataPresupuesto[0].datos2;*/
   //CARTERA POR EDADES	  
 
   //let dataCarteraEdades=await enviarPeticion(paramCarteraEdades);
   //console.log(dataCarteraEdades) 
	  
   let html ='<div class="row">';
   let html2='<div class="row">';
   let html3='<div class="row">';
   let html4='<div class="row">';
   let html5='<div class="row">';
   let html6='<div class="row">';  
   let html7='<div class="row">';   

   dataPresupuesto.then(cump=>{
	   
	oficinasVentas.forEach((oficina,index)=>{ 
	 resp	 =cump[0].datos1;
     resp_ant=cump[0].datos2;	 
    /*DATA BASE PARTICION Y CUMPLIMIENTOS*/
	 const dataBase	= resp.filter(item =>item.zona_ventas.substring(0,2)==oficina.OFICINA_VENTAS.substring(0,2));
	 const dataBaseAnt= resp_ant.filter(item =>item.zona_ventas.substring(0,2)==oficina.OFICINA_VENTAS.substring(0,2)  );
	 /*DATA BASE DE CARTERA POR EDADES*/  
	 
	 //const dataBseEdades= dataCarteraEdades.filter(item =>item.zona_ventas.substring(0,2)==oficina.OFICINA_VENTAS.substring(0,2)); 
	   
	 //***********************************************************************************  
	   
	 const presupuesto	 =Object.values(dataBase).reduce((t, n) =>t + n.presupuesto_cartera, 0);
	 const presupuestoAnt=Object.values(dataBaseAnt).reduce((t, n) =>t + n.presupuesto_cartera, 0);
	 const recaudo		=Object.values(dataBase).reduce((t, n) =>  t + n.recaudo, 0);
	 const recaudoAnt 	=Object.values(dataBaseAnt).reduce((t, n) =>  t + n.recaudo, 0);
	 const recaudoReal	=Object.values(dataBase).reduce((t, n) =>  t + (n.recaudo_real), 0); 
	 const recaudoRealAnt= Object.values(dataBaseAnt).reduce((t, n) =>  t + (n.recaudo_real), 0); 
	 
	 const dif_recaudo   =recaudo-recaudoAnt;
	 const var_recaudo	=formatNumberES(Math.round( (((recaudo/recaudoAnt)-1)*100)*100 )/100,2,"%");	   
	 const dif_recaudoReal =recaudoRealAnt-recaudoReal;
	 const var_recaudoReal =formatNumberES(Math.round( (((recaudoReal/recaudoRealAnt)-1)*100)*100 )/100,2,"%");


	 const dif_presupuesto=presupuestoAnt-presupuesto;
	 const var_presupuesto=formatNumberES(Math.round( (((presupuesto/presupuestoAnt)-1)*100)*100 )/100,2,"%");
	   
	 let pcj_cumplimiento=0;
	 let pcj_cumplimiento_real =0;
	   
	 if(presupuesto>0){
		pcj_cumplimiento= Math.round( ((recaudo/presupuesto)*100) *100)/100;
	//	pcj_cumplimiento_real = Math.round( ((recaudoReal/presupuesto)*100) *100)/100;
	    pcj_cumplimiento_real =  ((presupuesto-recaudoReal)*100/presupuesto).toFixed(2)
	  }
						
	  pcj_cumplimiento=formatNumberES(pcj_cumplimiento,2,"%");
	  pcj_cumplimiento_real=formatNumberES(pcj_cumplimiento_real,2,"%");	
	   

   html+=`
	  <div class="col-sm-12 col-md-12 col-lg-12">
		<h5 class="card-title " >${oficina.DESCRIPCION}</h5>
		 <p class="card-text" >
		  <table class="table table-borderless table-sm" >
			<thead>		 
				<tr>
				<th class="border-1 bg-${color} text-white">PRESUPUESTO DE RECAUDO</th>
				<th class="border-1 bg-${color} text-white mes_selected"></th>
				<th class="border-1 bg-${color} text-white">PRE ANT</th>
				<th class="border-1 bg-${color} text-white">DIF</th>
				<th class="border-1 bg-${color} text-white">VARIACION</th>	
				</tr>
			</thead>
			<tbody>
			<tr>
				<td>VALOR PRESUPUESTO</td>
				<td >${formatNum(presupuesto,'$')}</td>
				<td >${formatNum(presupuestoAnt,'$')}</td>
				<td >${formatNum(dif_presupuesto,'$')}</td>
				<td >${formatNum(var_presupuesto,'$')}</td>
			</tr>
			<tr>
				<td>VALOR RECAUDO</td>
				<td >${formatNum(recaudo,'$')}</td>
				<td >${formatNum(recaudoAnt,'$')}</td>
				<td >${formatNum(dif_recaudo,'$')}</td>
				<td >${var_recaudo}</td>
			</tr>
			<tr>
				<td>CUMPLIMIENTO RECAUDO</td>
				<td id="" colspan="3">${pcj_cumplimiento}</td>
			</tr>
			<tr>
				<td  class="alert-${color} "><b>VALOR RECAUDO REAL</b></td>
				<td  class="alert-${color} ">${formatNum(recaudoReal,'$')}</td>
				<td  class="alert-${color} ">${formatNum(recaudoRealAnt,'$')}</td>
				<td  class="alert-${color} ">${formatNum(dif_recaudoReal,'$')}</td>
				<td  class="alert-${color} ">${var_recaudoReal}</td>
			</tr>
			<tr>
			 <td class="alert-${color} "><b>CUMPLIMIENTO RECAUDO REAL</b></td>
			 <td class="alert-${color} " colspan="4">${pcj_cumplimiento_real}</td>
			</tr>
			<tr>
				<td>PROM. VENTA AÑO</td>
				<td id="prom_venta_mont">$0</td>
			</tr>
		  </tbody>
		</table>     
      </p>
     </div>`;
	   
	 //zonas que cumplieron al 100 mes seleccionado
	 const zonas_cumplidas		=dataBase.filter(item=> item.cumplimiento>=100 );
	 const n_zonas_cumplidas	=zonas_cumplidas.length;  
	 //zonas que cumplieron al 100 mes anterior
	 const zonas_cumplidas_ant	=dataBaseAnt.filter(item=> item.cumplimiento>=100 );
	 //zonas que cumplieron entre 90 y 99.99 
	 const zonas_cumplidas_9_99=dataBase.filter( item=>item.cumplimiento>=90 && item.cumplimiento<=99.99);
	 const n_zonas_cumplidas_9_99	=zonas_cumplidas_9_99.length;
	   //mes anterior
	 const zonas_cumplidas_9_99_ant	=dataBaseAnt.filter( item=>item.cumplimiento>=90 && item.cumplimiento<=99.99);
	
	 // zonas que cumplieron menos del 90
	 const zonas_cumplidas_m_90		=dataBase.filter( item=> item.cumplimiento<90 );
	 const n_zonas_cumplidas_m_90   =zonas_cumplidas_m_90.length;
	 //mes ant 
	 const zonas_cumplidas_m_90_ant =dataBaseAnt.filter( item=> item.cumplimiento<90 );
	 const n_zonas_cumplidas_m_90_ant   =n_zonas_cumplidas_m_90.length;
	 // zonas que participaron con el 50% de recaudo
	 const zonas_cumplidas_50		=dataBase.filter( item=> item.cumplimiento==50);
	 const n_zonas_cumplidas_50		=zonas_cumplidas_50.length;
	 //mes ant
	 const zonas_cumplidas_50_ant	=dataBaseAnt.filter( item=> item.cumplimiento==50);
	 //valor $ de las zonas que cumplieron al 100  
	 const vlr_zonas_cumplidas	=Object.values( zonas_cumplidas ).reduce( (t,n)=> t+n.recaudo,0 );  
	 //mes anterior
	 const vlr_zonas_cumplidas_ant	=Object.values( zonas_cumplidas_ant ).reduce( (t,n)=> t+n.recaudo,0 );
	 //valor $ de las zonas que cumplieron entre 90 y 99.99
	 const vlr_zonas_cumplidas_9_99	=Object.values( zonas_cumplidas_9_99 ).reduce( (t,n)=> t+n.recaudo,0 );
	 //mes anterior
	 const vlr_zonas_cumplidas_9_99_ant	=Object.values( zonas_cumplidas_9_99_ant ).reduce( (t,n)=> t+n.recaudo,0 );
	 //valor zonas que cumplieron por debajo del 90	
	 const vlr_zonas_cumplidas_m_90	=Object.values( zonas_cumplidas_m_90 ).reduce( (t,n)=> t+n.recaudo,0 );
	 //mes ant
	 const vlr_zonas_cumplidas_m_90_ant	=Object.values( zonas_cumplidas_m_90_ant ).reduce( (t,n)=> t+n.recaudo,0 );
	 //valor zonas que cumplieron el 50 % 	   
	 const vlr_zonas_cumplidas_50	=Object.values( zonas_cumplidas_50 ).reduce( (t,n)=> t+n.recaudo,0 ); 
	   //mes ant
	 const vlr_zonas_cumplidas_50_ant	=Object.values( zonas_cumplidas_50_ant ).reduce( (t,n)=> t+n.recaudo,0 );

	/**/
	//PARTIICIPACION 
	// ZONAS AL 100
	let part_zonas_al_100=0;
	let variacion_zonas_al_100=0;
	let variacion_zonas_9_99=0;
	let variacion_zonas_m_90=0;
	let variacion_zonas_cumplidas_50=0;
	  
	 //totales
	 let vlr_total_zonas_,cant_total_zonas,vlr_total_aprticipacion=0;
	  
  //100
	if(vlr_zonas_cumplidas>0){
		part_zonas_al_100=Math.round(((vlr_zonas_cumplidas/recaudo)*100)*100)/100;
		variacion_zonas_al_100=Math.round( (((vlr_zonas_cumplidas-vlr_zonas_cumplidas_ant)/vlr_zonas_cumplidas_ant)*100) *100 )/100
	}

	 //valor de la participacion 90 al 99
	let part_zonas_9_99=0;
						//
	if(vlr_zonas_cumplidas_9_99>0){
		part_zonas_9_99  =Math.round( ((vlr_zonas_cumplidas_9_99/recaudo)*100)*100)/100;		
	}
						
	if(vlr_zonas_cumplidas_9_99_ant>0){
		variacion_zonas_9_99=Math.round( (((vlr_zonas_cumplidas_9_99-vlr_zonas_cumplidas_9_99_ant)/vlr_zonas_cumplidas_9_99_ant)*100) *100 )/100;
	}
	
	//participacion mesnos del 90
	let part_zonas_m_90=0;
	   
	if(vlr_zonas_cumplidas_m_90>0){			   
	   part_zonas_m_90  =Math.round( ((vlr_zonas_cumplidas_m_90/recaudo)*100)*100)/100;		
	}
						
	if(vlr_zonas_cumplidas_m_90_ant>0){
		variacion_zonas_m_90=Math.round( (((vlr_zonas_cumplidas_m_90-vlr_zonas_cumplidas_m_90_ant)/vlr_zonas_cumplidas_m_90_ant)*100) *100 )/100;
	}
	   
	vlr_total_zonas = vlr_zonas_cumplidas+ vlr_zonas_cumplidas_9_99+vlr_zonas_cumplidas_m_90;
	cant_total_zonas= n_zonas_cumplidas+n_zonas_cumplidas_9_99+n_zonas_cumplidas_m_90;
    vlr_total_aprticipacion=part_zonas_al_100+part_zonas_9_99+part_zonas_m_90;
	   
	 part_zonas_al_100=formatNumberES(part_zonas_al_100,2,"%");
	 variacion_zonas_al_100=formatNumberES(variacion_zonas_al_100,2,"%");	   
	 part_zonas_9_99=formatNumberES(part_zonas_9_99,2,"%");
	 variacion_zonas_9_99=formatNumberES(variacion_zonas_9_99,2,"%");

    //cumplimiento al 50
	let part_zonas_50=0;

	if(vlr_zonas_cumplidas_50>0){
		 part_zonas_50   = Math.round( ((vlr_zonas_cumplidas_50/recaudo)*100)*100)/100; 
	}
						
	if(vlr_zonas_cumplidas_50_ant>0){
		variacion_zonas_cumplidas_50=Math.round( (((vlr_zonas_cumplidas_50-vlr_zonas_cumplidas_50_ant)/vlr_zonas_cumplidas_50_ant)*100) *100 )/100;
	}
	part_zonas_50=formatNumberES(part_zonas_50,2,"%");
	variacion_zonas_cumplidas_50=formatNumberES(variacion_zonas_cumplidas_50,2,"%");   
	 
	html2+=`
    <div class="col-sm-12 col-md-12 col-lg-12 ">
	 <table class="table table-sm table-bordered">
		<thead  class="bg-light text-dark" class="thead_fijo">
			  <tr>
				<th colspan="5">${oficina.DESCRIPCION}</th>
			  </tr>
			  <tr class="alert-${color} ">
				<th>CUMPLIMIENTO POR ZONAS</th>
				<th>VALOR</th>
				<th>CANTIDAD</th>
				<th>PARTICIPACION%</th>
				<th>VARIACION%</th>
			  </tr>
	</thead>
	<tbody>
	<tr>
		<td>CANTIDAD DE ZONAS QUE CUMPLIERON</td>
		<td >${formatNum(vlr_zonas_cumplidas,'$')}</td>
		<td class="text-center">${n_zonas_cumplidas}</td>
		<td class="text-center">${part_zonas_al_100}</td>
		<td class="text-center">${variacion_zonas_al_100}</td>
	</tr>
	<tr>
		<td>CANTIDAD DE ZONAS ENTRE EL 90% Y 99.99%</td>
		<td >${formatNum(vlr_zonas_cumplidas_9_99,'$')}</td>
		<td  class="text-center">${n_zonas_cumplidas_9_99}</td>
		<td  class="text-center">${part_zonas_9_99}</td>
		<td  class="text-center">${variacion_zonas_9_99}</td>
	</tr>
	<tr>
		<td>CANTIDAD DE ZONAS DE MENOS DEL 90%</td>
		<td >${formatNum(vlr_zonas_cumplidas_m_90,'$')}</td>
		<td  class="text-center">${n_zonas_cumplidas_m_90}</td>
		<td id="part_zonas_cumplidas_m_90_mont" class="text-center">${part_zonas_m_90}</td>
		<td id="variacion_zonas_cumplidas_m_90_mont" class="text-center">${variacion_zonas_m_90}</td>
	</tr>
	<tr>
		<td>CANTIDAD DE ZONAS DEL 80% AL 89,9%</td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>CANTIDAD DE ZONAS DEL 70% AL 79,9%</td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td>CANTIDAD DE ZONAS DE MENOS DEL 70%</td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td  class="alert-${color}" ><b>TOTAL ZONAS</b></td>
		<td  class="alert-${color}">${formatNum(vlr_total_zonas,'$')}</td>
		<td  class="alert-${color} text-center" >${cant_total_zonas}</td>
		<td  class="alert-${color} text-center" id="part_total_zonas_mont">${vlr_total_aprticipacion}</td>
		<td  class="alert-${color}"></td>
	</tr>
	<tr>
		<td>CANTIDAD DE ZONAS QUE PARTICIPAN CON EL 50% DEL VALOR RECAUDADO</td>
		<td >${formatNum(vlr_zonas_cumplidas_50,'$')}</td>
		<td class="text-center">${n_zonas_cumplidas_50}</td>
		<td class="text-center">${part_zonas_50}</td>
		<td class="text-center">${variacion_zonas_cumplidas_50}</td>
	</tr>

	</tbody>
	</table>			
	</div>` ;
 html+=`</div>`; 
 html2+=`</div>`; 

		 
})//foreach 
  $("#div_"+org).html(html);	  
  $("#div_cumplimientos_"+org).html(html2); 
 
});//   dataPresupuesto.then(cump=>{

	   
	 
dataCarteraEdades.then(edades=>{
	console.log({
		edades
	})
  oficinasVentas.forEach((oficina,index)=>{ 
	
	dataBaseEdades= edades.filter(item =>item.zona_ventas.substring(0,2)==oficina.OFICINA_VENTAS.substring(0,2));
    const vlr_cartera_total     =Object.values(dataBaseEdades).reduce((t, n) => t + n.total, 0);	   
	const vlr_cartera_corriente =Object.values(dataBaseEdades).reduce((t, n) => t + n.c_sin_vencer, 0); 
	const vlr_cartera_1_30	   =Object.values(dataBaseEdades).reduce((t, n) => t + n.c_1_30, 0); 
	const vlr_cartera_31_60		=Object.values(dataBaseEdades).reduce((t, n) => t + n.c_31_60, 0);
	const vlr_cartera_61_90     =Object.values(dataBaseEdades).reduce((t, n) => t + n.c_61_90, 0);
	const vlr_cartera_91_120    =Object.values(dataBaseEdades).reduce((t, n) => t + n.c_91_120, 0);  
	const vlr_cartera_m_120     =Object.values(dataBaseEdades).reduce((t, n) => t + n.c_120, 0);
	   
	//	participacion 
	pcj_participacion_1_30=0;
	pcj_participacion_31_60=0;
	pcj_participacion_61_90=0;
	pcj_participacion_91_120=0;
	pcj_participacion_m_120=0;
	  pcj_participacion_corriente=0;
	   
	if(vlr_cartera_total>0){
							
	pcj_participacion_1_30=formatNumberES(Math.round(((vlr_cartera_1_30/vlr_cartera_total)*100) *100)/100,2,"%"); 
	pcj_participacion_31_60=formatNumberES(Math.round(((vlr_cartera_31_60/vlr_cartera_total)*100) *100)/100,2,"%"); 
	pcj_participacion_61_90=formatNumberES(Math.round(((vlr_cartera_61_90/vlr_cartera_total)*100) *100)/100,2,"%");
	pcj_participacion_91_120=formatNumberES(Math.round(((vlr_cartera_91_120/vlr_cartera_total)*100) *100)/100,2,"%");
	pcj_participacion_m_120=formatNumberES(Math.round(((vlr_cartera_m_120/vlr_cartera_total)*100) *100)/100,2,"%");
		
	pcj_participacion_corriente=formatNumberES(Math.round(((vlr_cartera_corriente/vlr_cartera_total)*100) *100)/100,2,"%");
	}
	     
    html3+=`

  <div class="col-sm-12 col-md-12 col-lg-12">				 
	<table class="table table-sm table_participacion_${oficina.OFICINA_VENTAS} table-bordered" width="100%">
		<thead class="bg-light">
			<tr>
				<th colspan="4">${oficina.DESCRIPCION}</th>
			</tr>
			<tr>
			    <th class="alert-${color}">PARTICIPACION DE CARTERA TOTAL</th>
				<th class="alert-${color}">VALOR</th>
				<th class="alert-${color}">PARTICIPACION</th>
			</tr>
		</thead>
		<tbody>
		<tr>
			<td><b>VALOR TOTAL</b></td>
			<td >${formatNum(vlr_cartera_total,'$')}</td>
			<td></td>
		</tr>
		<tr>
			<td>CORRIENTE </td>
			<td >${formatNum(vlr_cartera_corriente,'$')}</td>
			<td class="text-center">${pcj_participacion_corriente}</td>
		</tr>
		<tr>
			<td>0 A 30 DIAS </td>
			<td >${formatNum(vlr_cartera_1_30,'$')}</td>
			<td class="text-center">${pcj_participacion_1_30}</td>
		</tr>
		<tr>
			<td>31 A 60 DIAS </td>
			<td >${formatNum(vlr_cartera_31_60,'$')}</td>
			<td class="text-center">${pcj_participacion_31_60}</td>
		</tr>
		<tr>
			<td>61 A 90 DIAS </td>
			<td >${formatNum(vlr_cartera_61_90,'$')}</td>
			<td class="text-center" >${pcj_participacion_61_90}</td>
		</tr>
		<tr>
			<td>91 A 120 DIAS </td>
			<td >${formatNum(vlr_cartera_91_120,'$')}</td>
			<td class="text-center">${pcj_participacion_91_120}</td>
		</tr>
		<tr>
			<td>A MAS DE  120 DIAS </td>
			<td >${formatNum(vlr_cartera_m_120,'$')}</td>
			<td class="text-center">${pcj_participacion_m_120}</td>
		</tr>
		<tr>
			<td>DIAS DE INVENTARIOS</td>
			<td class="table_dias_inevntarios_${oficina.OFICINA_VENTAS}"></td>
		</tr>
	</tbody>
</table>				 
</div>`;
 
 });
	
  $("#div_participacion_"+org).html(html3);			
	
});

oficinasVentas.forEach(oficina=>{
	html_vencimientos =`  
<div class="col-sm-12 col-md-12 col-lg-12">				 
	<table class="table table-sm table_vencimientos_${oficina.OFICINA_VENTAS} table-bordered" width="100%">
		<thead class="bg-light">
			<tr>
				<th colspan="4">${oficina.DESCRIPCION}</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>CANTIDAD DE CLIENTES ENTRE 61 DÍAS Y 120 DIAS, Y VALOR</td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>CANTIDAD DE CLIENTES A MÁS DE 120 DÍAS Y VALOR</td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>CANTIDAD DE ZONAS CON MÁS DEL 10% DEL VR DE SU CARTERA A MÁS DE 120 DÍAS</td>
				<td></td>
				<td></td>
				<td></td>
			</tr>
		</tbody>
	</table>
</div>`;
$("#div_vencimientos_"+org).html(html_vencimientos);		


});
	  
 oficinasVentas.forEach(oficina=>{

	let param={
		   oficina:oficina.OFICINA_VENTAS,
		   mes:mes,
		   ano:ano,
		   op:"DIAS_INVENTARIO",
		   link:"../models/comparativoIndCarter.php" 
	   };
	   $(".table_dias_inevntarios_"+oficina.OFICINA_VENTAS).html(`<div style="width:18px;height:18px;" class="spinner-border"></div>`);
	   InfoDiasCartera=enviarPeticion(param);
	   InfoDiasCartera
	   .then(diasCartera=>{
		  console.log({diasCartera});		
		  promedio =diasCartera.promedio;
		   		//$("#dias_cartera_mont").html(formatNumberES( dias_inv_mont,2) );
		  $(".table_dias_inevntarios_"+oficina.OFICINA_VENTAS).html(formatNum(promedio,'$'));
		 
	   });
	 
 }); 
	  

  infoCupos
  .then(cupos=>{
	  
	  oficinasVentas.forEach(oficina=>{
		  
		const dataBaseCupos=cupos.filter( item=> item.zona_ventas.substring(0,2)  ==oficina.OFICINA_VENTAS.substring(0,2));
		  
		const vlr_cupos_autorizado=Object.values(dataBaseCupos).reduce((t, n) => t + n.cupo_autorizado, 0);
		const vlr_cupos_utilizado=Object.values(dataBaseCupos).reduce((t, n) => t + n.cartera, 0);
		const vlr_cupos_sobrecupo=Object.values(dataBaseCupos).reduce((t, n) => t + n.sobrecupo, 0);
		const vlr_cupos_disponible=Object.values(dataBaseCupos).reduce((t, n) => t + n.cupo_disponibles, 0);		  
		
		let part_cupos_utilizados=0;
		let part_cupos_sobrecupo=0;
		let part_cupos_disponible=0;
		  
		if(vlr_cupos_autorizado>0){
			 part_cupos_utilizados=formatNumberES(Math.round(((vlr_cupos_utilizado/vlr_cupos_autorizado)*100)*100 )/100,2)+"%";  
		}
		if(vlr_cupos_autorizado>0){
			part_cupos_sobrecupo=formatNumberES( Math.round(((vlr_cupos_sobrecupo/vlr_cupos_autorizado)*100)*100 )/100,2)+"%";
		}
		if(vlr_cupos_autorizado>0){
			part_cupos_disponible=formatNumberES( Math.round(((vlr_cupos_disponible/vlr_cupos_autorizado)*100)*100 )/100,2)+"%";
		}
			
		html4+=`
<div class="col-sm-12 col-md-12 col-lg-6">
	<table class="table table-sm table_cupos_1100 table-bordered" width="100%">
	  <thead>
		<tr>
		  <th class="alert-${color}">MONTERIA</th>
		  <th class="alert-${color}">VALOR</th>
		  <th class="alert-${color}">PART</th>
		</tr>
	  </thead>
	<tr>
		<td>VALOR CUPOS AUTORIZADOS</td>
		<td>${formatNum(vlr_cupos_autorizado,'$')}</td>
		<td></td>
	</tr>
	<tr>
		<td>VALOR CUPOS UTILIZADOS</td>
		<td>${formatNum(vlr_cupos_utilizado,'$')}</td>
		<td class="text-center">${part_cupos_utilizados}</td>
	</tr>
	<tr>
		<td>VALOR SOBRECUPOS</td>
		<td >${formatNum(vlr_cupos_sobrecupo,'$')}</td>
		<td class="text-center">${part_cupos_sobrecupo}</td>
	</tr>
	<tr>
		<td>VALOR DISPONIBLE</td>
		<td>${formatNum(vlr_cupos_disponible,'$')}</td>
		<td class="text-center">${part_cupos_disponible}</td>
	</tr>
	</table>					
	</div>`;
		  
   });
	 
   html4+=`</div>`;
   $("#div_cupos_"+org).html(html4);	  
 });
	  
 //INFO DE LAS VISITAS 	  
 infoVisitas
 .then(visitas=>{ 
	 
	 oficinasVentas.forEach(oficina=>{

		const dataBaseVisitas=visitas.filter( item=> item.zona_ventas.substring(0,2)  ==oficina.OFICINA_VENTAS.substring(0,2)); 

		const visitas_estado_c =dataBaseVisitas.filter(item=> item.estado=='C');
		const visitas_estado_v =dataBaseVisitas.filter(item=> item.estado=='V');
		
		let cont_zonas	=0;
		let zona_aux	='';


		dataBaseVisitas.forEach(zona=>{

			if(zona_aux!=zona.zona_ventas){
				cont_zonas++;
				zona_aux=zona.zona_ventas;
			}

		});

		html5+=`
	<div class="col-sm-12 col-md-12 col-lg-12">

	  <div class="spinner-border text-info"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>
		<table class="table table-sm table_visitas_1100 table-bordered" width="100%" >
		  <thead class="alert-${color}">
			<tr>
				<th colspan="2"><b>${oficina.DESCRIPCION}</b> ( Solo tipo programdas presenciales)</th>
			</tr>
		</thead>
		<tr>
		<td>CANTIDAD DE VISITAS A CLIENTES</td>
		<td >

		 <table class="table table-sm" cellpadding="0" cellspacing="0">
		  <thead class="alert-ligth">
			<tr>
				<th>C=Contactados</th>
				<th>V=Gestionados</th>
				<th>Programados</th>
			</tr>
		 </thead>
		 <tbody>
		 <tr>
		  <td class="text-center">${visitas_estado_c.length}</td>
		  <td class="text-center">${visitas_estado_v.length}</td>
		  <td class="text-center">${dataBaseVisitas.length}</td>
		 </tr>
		 </tbody>										
		</table>
	   </td>
	   </tr>
		<tr>
			<td>CANTIDAD DE ZONAS VISITADAS</td>
			<td>${cont_zonas}</td>
		</tr>
		<tr>
			<td>AUDITORIA TOTAL A ZONAS</td>
			<td></td>
		</tr>
	   </table>
	  </div>`;

	 });		 
		
	 $("#div_visitas_"+org).html(html5);
	 
   });
 
   //INFO DE CLIENTES	  
   infoClientes
   .then(clientes=>{
	 if(clientes.length==0){
		html6=`
	<div class="col-sm-12 col-md-12 col-lg-12">
							
	<div class="spinner-border text-info"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

		<table class="table table-sm " style="width: 100%">
			<thead class="alert-${color}">
			<tr>
				<th colspan="3">CLIENTES NUEVOS</th>
			</tr>
			</thead>
			<tr>
				<td></td>
				<td>CANTIDAD</td>
				<td>PARTICIPACIÓN</td>
			</tr>
			<tr>
				<td>CANT SOLICITUDES RECIBIDAS</td>
				<td></td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td>CANT DE CLIENTES APROBADOS</td>
				<td ></td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td>VALOR DE CUPOS AUTORIZADOS</td>
				<td ></td>
				<td ></td>
			</tr>
			<tr>
				<td>CANT DE SOLICITUDES APLAZADAS</td>
				<td></td>
				<td class="text-center"></td>
			</tr>
			<tr>
				<td>CANT DE SOLICITUDES RECHAZADAS</td>
				<td></td>
				<td class="text-center"></td>
			</tr>
		</table>
	</div>`
		$("#div_clientes_"+org).html(html6);	 
		return;
	 }
	


	 oficinasVentas.forEach(oficina=>{
		   
	let  dataBaseCliente =clientes.filter(item=>item.sol_oficina.substring(0,2)==oficina.OFICINA_VENTAS.substring(0,2) );
    dataBaseCliente=dataBaseCliente[0];

	const part_sol_recibidas=100;
	const part_sol_aprobadas=formatNumberES( Math.round( ((dataBaseCliente.cant_aprobadas/dataBaseCliente.total)*100)*100)/100,2);
	const part_sol_rechazadas=formatNumberES(Math.round( ((dataBaseCliente.cant_rechazadas/dataBaseCliente.total)*100) *100 )/100,2)+"%";
	const part_sol_aplazadas=formatNumberES(Math.round( ((dataBaseCliente.cant_aplazadas/dataBaseCliente.total)*100)*100)/100,2)+"%";
		 
	const part_sol_rechazada=formatNumberES(Math.round( ((dataBaseCliente.cant_rechazadas/dataBaseCliente.total)*100)*100)/100,2)+"%";



	html6+=`
<div class="col-sm-12 col-md-12 col-lg-12">
						
  <div class="spinner-border text-info"  style="display:none;width: 5rem; height: 5rem; margin: 0 auto"></div>

	<table class="table table-sm " style="width: 100%">
		<thead class="alert-${color}">
		<tr>
			<th colspan="3">${oficina.DESCRIPCION}</th>
		</tr>
		</thead>
		<tr>
			<td></td>
			<td>CANTIDAD</td>
			<td>PARTICIPACIÓN</td>
		</tr>
		<tr>
			<td>CANT SOLICITUDES RECIBIDAS</td>
			<td>${dataBaseCliente.total}</td>
			<td class="text-center">${part_sol_recibidas}%</td>
		</tr>
		<tr>
			<td>CANT DE CLIENTES APROBADOS</td>
			<td >${dataBaseCliente.cant_aprobadas}</td>
			<td class="text-center">${part_sol_aprobadas}</td>
		</tr>
		<tr>
			<td>VALOR DE CUPOS AUTORIZADOS</td>
			<td >${formatNum(dataBaseCliente.cupo_aprobado,'$')}</td>
			<td ></td>
		</tr>
		<tr>
			<td>CANT DE SOLICITUDES APLAZADAS</td>
			<td>${dataBaseCliente.cant_aplazadas}</td>
			<td class="text-center">${part_sol_aplazadas}</td>
		</tr>
		<tr>
			<td>CANT DE SOLICITUDES RECHAZADAS</td>
			<td>${dataBaseCliente.cant_rechazadas}</td>
			<td class="text-center">${part_sol_rechazada}</td>
		</tr>
	</table>
  </div>`
  $("#div_clientes_"+org).html(html6);	  
})
   
 })

 oficinasVentas.forEach(oficina=>{
	html7+=`
	<div class="col-sm-12 col-md-12 col-lg-12">
		<table class="table table-sm table_juridica_1100 table-bordered"  style="width: 100%">
		<thead class="alert-${color}">
			<tr>
				<th colspan="2">MONTERIA</th>
			</tr>
		</thead>
		<tr>
			<td></td>
			<td>VALOR</td>
		</tr>
		<tr>
			<td>VALOR ENVIADO A JURIDICO EN EL MES</td>
			<td></td>
		</tr>
		<tr>
			<td>VALOR RECUPERADO DE JURÍDICO EN EL MES</td>
			<td></td>
		</tr>
		<tr>
			<td>VALOR TOTAL EN JURIDICO - ACUMULADO AÑO</td>
			<td></td>
		</tr>
		<tr>
			<td colspan="2"></td>
		</tr>
		<tr>
			<td>VALOR TOTAL ACUMULADOS ACUERDOS DE PAGO ACTIVOS </td>
			<td></td>
		</tr>
		<tr>
			<td>VALOR ACUERDOS POR RECAUDAR MES</td>
			<td></td>
		</tr>
		<tr>
			<td>VALOR RECAUDADO ACUERDOS EN EL MES</td>
			<td></td>
		</tr>
		<tr>
			<td>VALOR INCUMPLIMIENTO DE ACUERDOS EN EL MES</td>
			<td></td>
		</tr>
		</table>
	</div>
	`  
	$("#div_juridica_"+org).html(html7);   
 });

			
  }catch(e){
	  console.error(e)
	 $("#contenedor"+org).html(`<div class="alert alert-danger"><i class="fa fa-warning m-1"></i>${e.message}</div>`);	  
  }
 
}


$(function(){
    obtenerOficinas()
	.then(ofi=>{
		
		oficinas=ofi;
		console.log(ofi)
		p='<option value="0">Todas</option>';
		ofi.forEach(o=>{
		  p+=`<option value="${o.OFICINA_VENTAS}">${o.DESCRIPCION}</option>`	
		})
		$("#oficinas").html(p)
	});
	obtenerMesAnio();
	
	$("#consultar").click(function(){
		
		org=$("#oficinas").val().substr(0,1);
		
		if(org!='0'){
		   
		   $("#div_cumplimientos_1000,#div_cumplimientos_2000,#div_1000,#div_2000,#div_participacion_1000,#div_participacion_2000,#div_cupos_1000,#div_cupos_2000,#div_visitas_1000,#div_visitas_2000,#div_clientes_1000,#div_clientes_2000,#div_juridica_1000,#div_juridica_2000,#div_vencimientos_1000,#div_vencimientos_2000").removeClass("col-lg-6")
			.addClass("col-lg-12").html('');
			componeteEncabezado(org+'000');
		}else{
			$("#div_cumplimientos_1000,#div_cumplimientos_2000,#div_1000,#div_2000,#div_participacion_1000,#div_participacion_2000,#div_cupos_1000,#div_cupos_2000,#div_visitas_1000,#div_visitas_2000,#div_clientes_1000,#div_clientes_2000,#div_juridica_1000,#div_juridica_2000,#div_vencimientos_1000,#div_vencimientos_2000").removeClass("col-lg-12").addClass("col-lg-6").html('');
			componeteEncabezado('1000');
			componeteEncabezado('2000');
			setTimeout(function(){
			  	
			},1000);	
			
		}

	
	})

});		



