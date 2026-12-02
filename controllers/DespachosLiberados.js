const datosEstadistica =async ()=>{
 numero_factura=$("#num_fact").val();	
 fecha_ini     =$("#fhIni").val();
 fecha_fin     =$("#fhFin").val();
 planilla      =$("#n_planilla").val();
 oficina       =$("#SlcOficina").val();	
	data={
		link : "../models/Mensajeros.php",
		 op          		: "D_LIBERADOS_EST",
		numero_factura 	: numero_factura,
	    fecha_ini   		: fecha_ini ,
		fecha_fin   		: fecha_fin,
		planilla			: planilla,
		oficina  		: oficina
	}
	const resp =await enviarPeticion(data);
	console.log({
		resp
	})
	tabla=`<table class="table table-sm table-bodered" border="1">
			<thead class="alert-primary">
				<th>CAUSAL</th>
				<th>CANTIDAD</th>
				<th>PORCENTAJE</th>
			</thead>
		<tbody>`
	total  = resp.reduce((acumulador, elemento) => acumulador + elemento.cantidad, 0);
	
	resp.forEach(item=>{
		
		pcj = ((item.cantidad / total)*100).toFixed(2) 
		tabla+=`<tr>
					<td>${item.causal}</td>
					<td>${item.cantidad}</td>
					<td>${pcj}%</td>
				</tr>`
	});
	tabla+=`</tbody>
			<td ></td>
			<td>${total}</td>
			<td >100%</td>
			</table>`
	
	$("#tabla_estadistica").html(tabla);
	
  const chartElement = document.getElementById('barChart');
  const existingChart = Chart.getChart(chartElement);
	  if (existingChart) {
		existingChart.destroy();
	  }

  // Crear un nuevo gráfico
  const ctx = document.getElementById('barChart').getContext('2d');	
	
        new Chart(document.querySelector('#barChart'), {
                    type: 'bar',
                    data: {
                      labels: resp.map(item => item.causal),
                      datasets: [{
                        label: 'Ocultar',
                        data: resp.map(item => item.cantidad),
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
                    },
                    options: {
                      scales: {
                        y: {
                          beginAtZero: true
                        }
                      }
                    }
             });
	
	x=resp.map(elemento =>  (elemento.cantidad / total).toFixed(2)) 

 			new ApexCharts(document.querySelector("#pieChart"), {
                    series: resp.map(elemento =>  parseFloat( ((elemento.cantidad / total).toFixed(2))*100 )  ),
                    chart: {
                      height: 350,
                      type: 'pie',
                      toolbar: {
                        show: true
                      }
                    },
                    labels: resp.map(item => item.causal)
                  }).render();
    			
}
function CargarDatos(){
	
 numero_factura=$("#num_fact").val();	
 fecha_ini     =$("#fhIni").val();
 fecha_fin     =$("#fhFin").val();
 planilla      =$("#n_planilla").val();
 oficina       =$("#SlcOficina").val();
 $.ajax({     
			url      : "../models/Mensajeros.php",
			global   : false,
			type     : "POST",
			data     : ({
					   op          		: "D_LIBERADOS",
					   numero_factura 	: numero_factura,
					   fecha_ini   		: fecha_ini ,
					   fecha_fin   		: fecha_fin,
					   planilla			: planilla,
					   oficina  		: oficina
					   }),
			dataType : "json",
			async    : false,
			success  : function(data){
				 

				 if(data.length>0){
					 tb='<table class="table table-sm table-striped table-bordered" id="tabla-datos" width="100%">'+
					       '<thead>'+
					         '<tr>'+
						        '<th>SEDE</th>'+
								'<th>FECHA</th>'+
								'<th>FACTURA</th>'+
								'<th>PLANILLA</th>'+
								'<th>HORA</th>'+
								'<th>CONTADO</th>'+
								'<th>CREDITO</th>'+
								'<th>USUARIO LIBERACION</th>'+
						 		'<th>CAUSAL</th>'
							   '</tr>'+
							 '</thead>';
					 for(var i=0;i<data.length;i++){
					    d=data[i];
						tb+='<tr>'+
						      '<td align="center">'+d.sede+'</td>'+
							  '<td align="right">'+d.fecha+'</td>'+
							  '<td align="right">'+d.factura+'</td>'+
							  '<td align="right">'+d.planilla+'</td>'+
							  '<td align="center">'+d.hora+'</td>'+
							  '<td align="right">'+d.contado+'</td>'+
							  '<td align="right">'+d.credito+'</td>'+
							  '<td align="right">'+d.usuario+'</td>'+
							  '<td align="right">'+d.causal+'</td>'+
							'</tr>';
						
					 }//for(var i=0;data.length;i++){
					 $("#result").html(tb);	 
				datosEstadistica();
					 
					 
				 }// if(data.length>0){
				 else{
					    $("#result").html("<h3>No se encontraron resultados!</h3>");	 
					 }
			}
	 }).always(function(data){
		 console.log(data);
	 });;
}



$(function(){

p='';
listarOficinas('../models/Usuarios.php')
.then(oficinas=>{console.log(oficinas)
   oficinas.forEach(oficina=>{
	  p+='<option value="'+oficina.OFICINA_VENTAS+'">'+oficina.DESCRIPCION+'</option>';  
   })	
   $("#SlcOficina").html(p);
})
//verifico la organizacion
	/*
if($("#TxtOrg").val()==1000){
	p='<option value="1100">Montería</option>'+
	  '<option value="1200">Cartagena</option>';
}else{
   p='<option value="2100">Medellín</option>'+
	  '<option value="2200">Bogotá</option>';
}*/

$("#exportar").click(function(){
	fnExcelReport('tabla-datos');
});


$("#consultar").click(function(){
   CargarDatos();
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
});