
if (typeof enviarPeticion !== 'function') {
  throw new Error('Debe incluir primero el archivo servicios.js /lib/js/servicios.js'); 
}

$(document).ready(function(){
	// Crea el elemento <script>
	var scriptElement = document.createElement('script');
	// Establece la URL del archivo JavaScript que deseas incluir
	scriptElement.src = '../lib/chartJs/chart.js';
	// Adjunta el elemento <script> al cuerpo de la página
	document.body.appendChild(scriptElement);	
})



//FUNCIONES GRAFICAS 
const ChartPie=(data)=>{
	
}

const ChartBar=(orientacion,data,propLabel,valorLabel,idCanvas)=>{
	
		const canvas = document.getElementById(idCanvas);
		// Obtén la instancia del gráfico anterior asociado al canvas
		var chart = Chart.getChart(canvas);

		// Si hay un gráfico previo, destrúyelo
		if (chart) {
		  chart.destroy();
		}	
	
		ctx = canvas.getContext('2d');
		ctx.clearRect(0, 0, canvas.width, canvas.height);	
	    labels =[];
	    valores=[];

		if(propLabel!=''){
		  labels  = data.map(item=> item[propLabel] ); 
		}else{
			labels=data.claves.map(item=> item.substring(2,item.length));
		}
	    
		if(valorLabel!=''){
		  valores = data.map(item=> item[valorLabel] );	  
		}else{
			valores=data.datos;
		}

	
		const arrData = {
		  labels: labels,
		  datasets: [{
			axis: 'y',
			label: '',
			data:valores,
			fill: false,
			backgroundColor: [
			  'rgba(255, 99, 132, 0.2)',
			  'rgba(255, 159, 64, 0.2)',
			  'rgba(255, 205, 86, 0.2)',
			  'rgba(75, 192, 192, 0.2)',
			  'rgba(54, 162, 235, 0.2)',
			  'rgba(153, 102, 255, 0.2)',
			  'rgba(201, 203, 207, 0.2)'
			],
			borderColor: [
			  'rgb(255, 99, 132)',
			  'rgb(255, 159, 64)',
			  'rgb(255, 205, 86)',
			  'rgb(75, 192, 192)',
			  'rgb(54, 162, 235)',
			  'rgb(153, 102, 255)',
			  'rgb(201, 203, 207)'
			],
			borderWidth: 1
		  }]
		};
	
	   if(orientacion=='v'){
			const stackedBar = new Chart(canvas, {
						type: 'bar',
						data: arrData,
						options: {
							 indexAxis: 'y',
						}
					});	  
	   }else{
		   	const stackedBar = new Chart(canvas, {
						type: 'bar',
						data: arrData/*,
						options: {
							 indexAxis: 'x',
						}*/
		  			});	
	   }

}


//obtiene los productos mas comprados por un cliente
const TopProductosCompradosCliente = async(top		=0,
										  codigo_sap='0',
										  org		='',
										  graficar	=false,
										  optionsGtx={
												orientacion:'',
												propLabel:'',
												valorLabel:'',
												idCanvas:''
											}
										 )=>{

	if(top 			==0){ throw new Error('Debe enviar el numero de resultados que desea visualizar'); }
	if(codigo_sap 	=='0'){ throw new Error('Debe mandar el codigo sap del cliente'); }
	if(org 			==''){ throw new Error('Debe enviar la organizacion de ventas'); }
	
	
	try{
		const data={
			op:'top_productos',
			link:'../models/Estadistica-cliente.php',
			top,
			codigo_sap,
			org
		} 
		$("#"+optionsGtx.idCanvas).html(`<div class="alert alert-info"><span class="spinner-border"></span>&nbsp;</div>`);
		const respuesta=await enviarPeticion(data);		
		
		if(!graficar){
		   return respuesta;   
		}
		
		if(respuesta.length==0){
		  return; 
		}
		
		ChartBar(optionsGtx.orientacion,respuesta,optionsGtx.propLabel,optionsGtx.valorLabel,optionsGtx.idCanvas);
		
	}catch(e){
		console.error(e);
		$("#"+optionsGtx.idCanvas).html(`<div class="alert alert-danger"><i class="fa fa-alert m-1 "></i>Error al consultar los datos!</div>`);
	}

}

//venta mes a mes 6 mese atras de un cliente
const ventasSemestral =async (codigo_sap='',
							  org='',
							  graficar=false,
							  optionsGtx={
								orientacion:'',
								propLabel:'',
								valorLabel:'',
								idCanvas:''
							   })=>{
	
		const data={
			op:'compra_mes_a_mes',
			link:'../models/Estadistica-cliente.php',
			codigo_sap,
			org
		}
	const respuesta = await enviarPeticion(data);
	console.log({respuesta})
	if(!graficar){
	   return respuesta;	
	}
	ChartBar(optionsGtx.orientacion,respuesta,optionsGtx.propLabel,optionsGtx.valorLabel,optionsGtx.idCanvas);
}


//productos mas vendidos por ciudad
const HistoriaProgClientes=async (codigo_sap='',
							  org='',
							  graficar=false,
							  optionsGtx={
								orientacion:'',
								propLabel:'',
								valorLabel:'',
								idCanvas:''}
						   )=>{
	
	try{
		
		if(codigo_sap==''){
		 throw new Error('No se envio el código sap del cliente.'); 
		}
		const data={
			op:'programacion_mes_a_mes',
			link:'../models/Estadistica-cliente.php',
			codigo_sap,
			org
		}
		const respuesta = await enviarPeticion(data);
	
		if(!graficar){
		   return respuesta;	
		}	
		
		let Newrespuesta=[];
		respuesta.forEach(item=>{
		//  	Newrespuesta.push({item.n,ObtenerMes(item.mes)});
			Newrespuesta.push({n:item.n ,mes: ObtenerMes(item.mes)+'-semana '+item.semana+'('+item.n+')' });
		})
		//console.log(Newrespuesta);
		ChartBar(optionsGtx.orientacion,Newrespuesta,optionsGtx.propLabel,optionsGtx.valorLabel,optionsGtx.idCanvas);		
		
	}catch(e){
		console.error(e);
	}
	
}

