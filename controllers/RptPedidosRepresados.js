function CargarDatos(){
   fh_ini=$("#fh_ini").val();
   fh_fin=$("#fh_fin").val();
	$.ajax({     
		  url      : "../models/GestionLogistica.php",
		  global   : false,
		  type     : "POST",
		  data     : ({
					 op : "P_PEDIDOS_REP_EMPAQUE_S",
					 fh_ini  :fh_ini,
					 fh_fin  :fh_fin
					}),
		  dataType : "json",
		  async    : false,
		  success  : function(data){ 
			   if(data.length>0){
				   tb='<table class="form resultados_tb" width="100%">'+
				        '<thead>'+
						  '<tr>'+
						     '<th>N° Factura</th>'+
							 '<th>Horas</th>'+
							 '<th>N° Paquetes</th>'+
							 '<th>N° Cajas</th>'+
							 '<th>Fecha Inicio</th>'+
							 '<th>Login</th>'+
							 '<th>Usuario</th>'+
							 '<th>Cliente</th>'+
							 '<th>Valor</th>'+
						   '</tr>'+
						 '</thead>'; 
				   for(var i=0;i<data.length;i++){
				      d=data[i];
					  tb+='<tr>'+
					          '<td>'+d.numero_factura+'</td>'+
							  '<td>'+d.horas+'</td>'+
							  '<td>'+d.n_paquetes+'</td>'+
							  '<td>'+d.n_cajas+'</td>'+
							  '<td>'+d.fecha_inicio+'</td>'+
							  '<td>'+d.login+'</td>'+
							  '<td>'+d.usuario+'</td>'+
							  '<td>'+d.cliente+'</td>'+
							  '<td>'+formatNum(d.valor,'$')+'</td>'+
						  '</tr>';
				   }//for
				   tb+='</table>';
				   $("#result").html(tb);
			   }
		  } 
	}).always(function(data){
		console.log(data);
	});
}

$(function(){
	$("#filtro").keyup(function(){
		valor=$.trim($(this).val()).toUpperCase();;
	    if(valor!=""){
			//filtro
			//numero de factura
			//usuario 
			$(".resultados_tb tr:gt(0)").each(function(index, element) {
                 num=$.trim($(this).find("td").eq(0).html()).toUpperCase();
				 usu=$.trim($(this).find("td").eq(5).html()).toUpperCase();
				 cli=$.trim($(this).find("td").eq(7).html()).toUpperCase();
				 if(num.indexOf(valor)!=-1 || usu.indexOf(valor)!=-1 || cli.indexOf(valor)!=-1){
					 $(this).show();
				 }else{
				     $(this).hide();
				 }
            });
		}else{
			$(".resultados_tb tr:gt(0)").show();
		}
	});
	
	$('#fh_ini,#fh_fin').datepicker({
	     changeMonth: true,
	     changeYear: true,
		 monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		 monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		 dateFormat: 'dd-mm-yy',
		 width:100,
		 heigth:100});
  $("#fh_ini,#fh_fin").val(FechaActual());
  $("#Consultar").click(function(){
	CargarDatos();  
  });
  CargarDatos();
});