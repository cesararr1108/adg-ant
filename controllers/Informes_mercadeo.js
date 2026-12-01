// JavaScript Document
$(function(){
	 
 list_lab=new Array()
	
	/*	$("#lab option").each(function(){
			 
			
			   if($(this).is(":selected")){

					 list_lab.push($(this).val());
				
			   }
		});*/

 carga_anios('ano');  
 carga_anios('ano2'); 
 carga_mes('mes');
  var $option = '';
	if($("#Organizacion").val() ==1000){
	  $option = '<option value="1000">TODAS</option>'+
	            '<option value="1100">1100 - MONTERIA</option>'+
		        '<option value="1200">1200 - CARTAGENA</option>';
	}else{
	  $option = '<option value="2000">TODAS</option>'+
	            '<option value="2100">2100 - MEDELLIN</option>'+
		        '<option value="2200">2200 - BOGOTA</option>'+
		        '<option value="2300">2300 - CALI</option>'+
		        '<option value="2400">2400 - BARRANQUILLA</option> ';	
	}
  $("#oficina").html($option);
  Listar_rapel();
   $('#rapel').select2();
}); 
 
 var datos= new Array();
 var datos2= new Array();
 var datos3= new Array();
var total1=0;
var total2=0;
function Limpiar(){
	var datos= '';
 	var datos2= '';
   datos3= '';
  total1=0;
  total2=0;
}
 function Ejecutar(){
	
	if($("#Organizacion").val() ==1000){
		
		Cumplimiento_proveedores_ofi1(1100) ;
		Cumplimiento_proveedores_ofi2(1200) ;
		Limpiar();
		ImpactosOficina1(1100);
		ImpactosOficina2(1200);
		
		//ImpactosOficina1(1100);
	}else{
	  
 		Cumplimiento_proveedores_ofi1(2100) ;
		Cumplimiento_proveedores_ofi2(2200) ;
		Cumplimiento_proveedores_ofi3(2300) ;
		Cumplimiento_proveedores_ofi4(2400) ;
		Limpiar();
		ImpactosOficina1(2100);
		ImpactosOficina2(2200);
		ImpactosOficina3(2300);
		ImpactosOficina4(2400);
 
	}
 }
 function LoadImgA(){
	$('#Cargando').addClass("spinner-border");
}
function UnloadImg(){
	$('#Cargando').removeClass("spinner-border");
}
function Cumplimiento_proveedores(){ 
	
	Limpiar();
	var anoant =$("#ano2").val() ;
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedores',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : $("#oficina").val(),
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		//console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedores',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : $("#oficina").val(),
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
		console.log(data);
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			  total1=0;
			  total2=0;
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}


 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">RESULTADOS GENERALES </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>%</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'')+'</th>'+							   
							   '<th>'+formatNum(total2,'')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+	
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			$("#Resultado").html(tabla);
		  
		  
}

function ImpactosOficina1(oficina){ 
	Limpiar();
	var anoant =$("#ano2").val() ;
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		//console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
		console.log(data);
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			  total1=0;
			  total2=0;
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}
			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';} 

 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">IMPACTOS '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>%</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'')+'</th>'+							   
							   '<th>'+formatNum(total2,'')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+	
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			console.log(tabla)
			$("#Resultado5").html(tabla);
		  
		  
		
}
function ImpactosOficina2(oficina){ 
	Limpiar();
	var anoant =$("#ano2").val() ;
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		//console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
		console.log(data);
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			  total1=0;
			  total2=0;
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}


			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';}
 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">IMPACTOS '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>%</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'')+'</th>'+							   
							   '<th>'+formatNum(total2,'')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+	
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			console.log(tabla)
			$("#Resultado6").html(tabla);
		  
		  
		
}

function ImpactosOficina3(oficina){ 
	Limpiar();
	var anoant =$("#ano2").val() ;
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		//console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
		console.log(data);
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			  total1=0;
			  total2=0;
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}


			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';}
 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">IMPACTOS '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>%</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'')+'</th>'+							   
							   '<th>'+formatNum(total2,'')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+	
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			console.log(tabla)
			$("#Resultado7").html(tabla);
		  
		  
		
}

function ImpactosOficina4(oficina){ 
	Limpiar();
	var anoant =$("#ano2").val() ;
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		//console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'ImpactosOficina',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
		console.log(data);
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			  total1=0;
			  total2=0;
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}


			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';} else if(oficina==2400){var noficina='BARRANQUILLA';} 
 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">IMPACTOS '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>%</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'')+'</th>'+							   
							   '<th>'+formatNum(total2,'')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+	
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			console.log(tabla)
			$("#Resultado10").html(tabla);
		  
		  
		
}
function Impactos(){ 
	Limpiar();
	var anoant =$("#ano2").val() ;
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Impactos',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : $("#oficina").val(),
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		//console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Impactos',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : $("#oficina").val(),
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
		console.log(data);
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			  total1=0;
			  total2=0;
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe2(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}


 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">IMPACTOS PARA LA LINEA </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>%</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'')+'</th>'+							   
							   '<th>'+formatNum(total2,'')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+	
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			console.log(tabla)
			$("#Resultado4").html(tabla);
		  
		  
		
}

function Valor_informe2(data,data2,mesact){
	var detalle_valor='';
	var vtemp1;
	var vtemp2;
		  if(data!='' && data!=null){ 
				for(var i=0; i<=data.length-1; i++){
								if(mesact==data[i].MES){
									vtemp1=parseInt(data[i].IMPACTOS);
											detalle_valor+='<tr>'+
											'<td>'+data[i].MES+'</td>'+
											'<td>'+formatNum(data[i].IMPACTOS,'')+'</td>';
									total1+=parseInt(data[i].IMPACTOS);
								}
					}
 				}
				 else{
				    vtemp1=parseInt(0); 
					detalle_valor+='<tr>'+
											'<td>'+mesact+'</td>'+
											'<td>0</td>';}
		  if(data2!='' && data2!=null){ 
				for(var i=0; i<=data2.length-1; i++){
								if(mesact==data2[i].MES){
										    vtemp2=parseInt(data2[i].IMPACTOS); 
											detalle_valor+='<td>'+formatNum(data2[i].IMPACTOS,'')+'</td>'+'<td>'+(((vtemp2/vtemp1)-1)*100).toFixed(2)+'%</td>';
										    total2+=parseInt(data2[i].IMPACTOS);
								}
					}
 				}
				 else{
					 
						vtemp2=parseInt(0);
						detalle_valor+='<td>0</td>';}
			detalle_valor+='</tr>';
   return detalle_valor;
} 
function Cumplimiento_proveedores_ofi1(oficina){ 
	
	var anoant =parseInt($("#ano2").val());
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	total1=0;
	total2=0;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   oficina  : oficina,
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
		console.log(data);
			datos2=data;}
    }).fail(function(data){
		console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
			//alert(data); return false;
		  console.log(data);
  			var detalle='';
			var cont=0;
			var mesact='';
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2': 
						mesact='FEBRERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}

			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';} else if(oficina==2400){var noficina='BARANQUILLA';} 

 			
			var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">COMPARATIVO '+noficina+'</th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>MES</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+
							   detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'$')+'</th>'+							   
							   '<th>'+formatNum(total2,'$')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+					   
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			$("#Resultado2").html(tabla);
		  
		  
		
}
function Cumplimiento_proveedores_ofi2(oficina){ 
	var anoant =parseInt($("#ano2").val());
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	total1=0;
	total2=0;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
 			datos2=data;}
    }).fail(function(data){
		console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
  			var detalle='';
			var cont=0;
			var mesact='';
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2':  
						mesact='FEBRERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}
			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';} else if(oficina==2400){var noficina='BARANQUILLA';} 
			//alert(oficina)
 var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">COMPARATIVO '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>MES</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+
							   detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'$')+'</th>'+							   
							   '<th>'+formatNum(total2,'$')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			$("#Resultado3").html(tabla);
		  
		  
		
}

function Cumplimiento_proveedores_ofi3(oficina){ 
	var anoant =parseInt($("#ano2").val());
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	total1=0;
	total2=0;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
 			datos2=data;}
    }).fail(function(data){
		console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
  			var detalle='';
			var cont=0;
			var mesact='';
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2':  
						mesact='FEBRERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}
			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';} else if(oficina==2400){var noficina='BARANQUILLA';} 
			//alert(oficina)
 var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">COMPARATIVO '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>MES</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+
							   detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'$')+'</th>'+							   
							   '<th>'+formatNum(total2,'$')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			$("#Resultado8").html(tabla);
		  
		  
		
}


function Cumplimiento_proveedores_ofi4(oficina){ 
	var anoant =parseInt($("#ano2").val());
	var rapel = new Array();
	rapel=$("#rapel").val() ;
	var rapel_query;
	var data;
	var data2;
	total1=0;
	total2=0;
	//Recorrera lab esogidos
	for(var i=0; i<=rapel.length-1; i++){
				
				if(i==0)	{
					rapel_query="'"+rapel[i].replace(" ", "")+"'";
				}
				else 	
				{
					rapel_query+=",'"+rapel[i].replace(" ", "")+"'";
				}				console.log(rapel_query);

 				}

	var meses = new Array();
	meses=$("#mes").val() ;
	var meses_query;
	//Recorrera meses esogidos
	for(var i=0; i<=meses.length-1; i++){
				
				if(i==0)	{
					meses_query="'"+meses[i].replace(" ", "")+"'";
				}
				else 	
				{
					meses_query+=",'"+meses[i].replace(" ", "")+"'";
				}				console.log(meses_query);

 				}
			
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : $("#ano").val() 
		},
		async:false,
		success: function(data){
 			datos2=data;}
    }).fail(function(data){
		console.log(data);
	});
	$.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){
	
		},
		data: {
		   op       : 'Cumplimiento_proveedoresofi',
		   org      : $("#Organizacion").val(),
		   rapel    : rapel_query,
		   oficina  : oficina,
		   mes      : meses_query,
		   ano      : anoant
		},
		async:false,
		success: function(data){
			datos=data;}
    }).fail(function(data){
		console.log(data);
	});
  			var detalle='';
			var cont=0;
			var mesact='';
			while(cont <= meses.length-1){
				switch (meses[cont]) {
					case '1':
						mesact='ENERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
					case '2':  
						mesact='FEBRERO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '3':
						mesact='MARZO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '4':
						mesact='ABRIL';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '5':
						mesact='MAYO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '6':
						mesact='JUNIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '7':
						mesact='JULIO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '8':
						mesact='AGOSTO';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '9':
						mesact='SEPTIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '10':
						mesact='OCTUBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
 						 break; 
 					case '11':
						mesact='NOVIEMBRE'; 
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);

 						 break; 
 					case '12':
						mesact='DICIEMBRE';
						detalle+=Valor_informe(datos,datos2,mesact,total1,total2);
  						 break;  
					}	
				cont++;
			}
			if(oficina==1100){var noficina='MONTERIA';} else if(oficina==1200){var noficina='CARTAGENA';} else 
			if(oficina==2100){var noficina='MEDELLIN';} else if(oficina==2200){var noficina='BOGOTA';} else
			if(oficina==2300){var noficina='CALI';} else if(oficina==2400){var noficina='BARANQUILLA';} 
			//alert(oficina)
 var tabla ='<table class="table table-striped table-bordered" width="50%" align="center">'+
							 '<thead class="table-info">'+
							 '<tr>'+
							   '<th colspan="4">COMPARATIVO '+noficina+' </th>'+
							  '</tr>'+
							  '<tr>'+
							   '<th>MES</th>'+
							   '<th>'+anoant+'</th>'+
							   '<th>'+$("#ano").val()+'</th>'+
							   '<th>MES</th>'+
							  '</tr>'+
							 '</thead>'+ 
							 '<tbody>'+
							   detalle+
							 '</tbody>'+
							 '<thead>'+
							  '<tr>'+
							   '<th>Total</th>'+
							   '<th>'+formatNum(total1,'$')+'</th>'+							   
							   '<th>'+formatNum(total2,'$')+'</th>'+							   
							   '<th>'+formatNum(parseInt(((total2/total1)-1)*100).toFixed(2),'')+'%</th>'+
 							  '</tr>'+
							 '</thead>'+
							'</table>';
			$("#Resultado9").html(tabla);
		  
		  
		
}
function Valor_informe(data,data2,mesact){
	var detalle_valor='';
	var vtemp1;
	var vtemp2;
		  if(data!='' && data!=null){ 
				for(var i=0; i<=data.length-1; i++){
								if(mesact==data[i].MES){
									vtemp1=parseInt(data[i].VALOR1);
											detalle_valor+='<tr onclick="">'+
											'<td>'+data[i].MES+'</td>'+
											'<td>'+formatNum(data[i].VALOR1,'$')+'</td>';
									total1+=parseInt(data[i].VALOR1);
								}
					}
 				}
				 else{
				    vtemp1=parseInt(0); 
					detalle_valor+='<tr onclick="">'+
											'<td>'+mesact+'</td>'+
											'<td>0</td>';}
		  if(data2!='' && data2!=null){ 
				for(var i=0; i<=data2.length-1; i++){
								if(mesact==data2[i].MES){
										    vtemp2=parseInt(data2[i].VALOR1); 
											detalle_valor+='<td>'+formatNum(data2[i].VALOR1,'$')+'</td>'+'<td>'+(((vtemp2/vtemp1)-1)*100).toFixed(2)+'%</td>';
										    total2+=parseInt(data2[i].VALOR1);
								}
					}
 				}
				 else{
					 
						vtemp2=parseInt(0);
						detalle_valor+='<td>0</td>';}
			detalle_valor+='</tr>';
   return detalle_valor;
} 

function Listar_rapel(){ 
    $.ajax({
		type: "POST",
		encoding:"UTF-8",
		url: "../models/Informes_mercadeo.php",
		async:false,
		dataType: "json",
		error: function(OBJ, ERROR, JQERROR){

		},
		beforeSend: function(){
		  // $("#dvResult").html('<div class="loader"></div>');
		},
		data: {
		   op       : 'Listar_rapel' 
		},
		success: function(data){   console.log(data);
			var option;
		   if(data!='' && data !=null){
			for(var i=0; i<=data.length-1; i++){
					 option+= '<option value="'+data[i].GRUPO_ARTICULO+'">'+data[i].DESCRIPCION1+'</option>';
 				}
				$("#rapel").html(option); 


			} 

			
		}
	}).fail(function(data){console.log(data.responseText);});
} 