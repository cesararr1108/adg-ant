
function GenerarRpt(){
	
	var org=$("#filtro_org").val();
	var clase=$("#filtro_clase").val();
	var fh_ini=$("#fecha_ini").val();
	var fh_fin=$("#fecha_fin").val();
	
	
	 $.ajax({
			type	: "POST",
			url		: "../models/RptPedidosAnulados.php",
		dataType	: "json",
		beforeSend	: function(){
			$("#result").html('<div class="alert alert-success">Cargando...</div>');
		},
		data: {
			org 	: org,
			clase 	: clase,
			fecha_ini 	: fh_ini,
			fecha_fin	: fh_fin
		},
	    async	: true,
		success	: function(data){
			
			console.log(data);
			
			if(data.length>0){
				
				const conceptos =data.map(item => item.concepto );
				
				const dataArr = new Set(conceptos);
				
				let result = [...dataArr];

				conteo_conceptos=[];
				
				result.forEach( icon=>{
					
					r_item = data.reduce((str, el) => ( el.concepto === String($.trim(icon)) ? (str += 1) : str  ), 0);
					

					conteo_conceptos.push(
					[{
						concepto:icon,
						valor:r_item
					}]);
					
				});
				
				badge='';
				
				'<span class="badge bg-primary"> Notifications <span class="badge bg-secondary">4</span></span>'
				
				conteo_conceptos.forEach( i=>{
					
					d=i[0];
					
					badge+='<span class="badge bg-primary"> '+d.concepto+' <span class="badge bg-success">'+d.valor+'</span></span>';
					
				});
				
				
				$("#div_badge").html(badge);
				
			//	const sumall = data.filter( p=> p.id_mot==5 ).map(item => item.n ).reduce((prev, curr) => prev + curr, 0);
				
			
			   
				tb='<table class="table table-sm">'+
					 '<thead>'+
						'<tr>'+
							'<th>#</th>'+
							'<th>Clase</th>'+
							'<th>Numero PW</th>'+
							'<th>Numero SAP</th>'+
							'<th>Fecha pedido</th>'+
							'<th>Fecha anulacion</th>'+
							'<th>Concepto</th>'+
							'<th>Nit</th>'+
							'<th>Sap</th>'+
							'<th>Org</th>'+
							'<th>Oficina</th>'+
							'<th>Nombres</th>'+
							'<th>Razon comercial</th>'+
							'<th>Dirección</th>'+
							'<th>Ciudad</th>'+
						'</tr>'+
					'</thead>'+
				'<tbody>';
				
				data.forEach((d,index)=>{
					
					tb+='<tr>';
						tb+='<td>'+index+'</td>';
						tb+='<td>'+d.clase+'</td>';
						tb+='<td>'+d.numero_pw+'</td>';
						tb+='<td>'+d.numero_sap+'</td>';
						tb+='<td>'+d.fecha_pedido+'</td>';
						tb+='<td>'+d.fecha_anulacion+'</td>';
						tb+='<td>'+d.concepto+'</td>';
						tb+='<td>'+d.nit+'</td>';
						tb+='<td>'+d.codigo_sap+'</td>';
						tb+='<td>'+d.organizacion_ventas+'</td>';
						tb+='<td>'+d.oficina_ventas+'</td>';
						tb+='<td>'+d.nombres+'</td>';
						tb+='<td>'+d.razon_comercial+'</td>';
						tb+='<td>'+d.direccion+'</td>';
						tb+='<td>'+d.ciudad+'</td>';
					tb+='</tr>';
					
				});
				tb+='</tbody>';
				tb+='</table>';
				
				$("#result").html(tb);
				
				
			}else{
				$("#result").html('<div class="alert alert-error">Sin resultados...</div>');
			}
			
		}
	 }).fail(function(data){
		 $("#result").html('<div class="alert alert-danger">'+data.responseText+'</div>'); console.log(data);
	 });
	
}

$(function(){

	
$("#fecha_ini,#fecha_fin").datepicker({
			 changeMonth: true,
			 changeYear: true,
			 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			 dateFormat: 'dd-mm-yy',
			 width:100,
			 heigth:100
	 });
	
	d=new Date();
	$("#fecha_ini,#fecha_fin").datepicker('setDate',d);
	
   $("#consultar").click(function(){
	   GenerarRpt();
   });
	
   $("#Exportar").click(function(e){
	   Exportar('result',e); 
   })
	
});