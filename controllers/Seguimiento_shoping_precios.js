// JavaScript Document 
/*
<!--
 MODULO SEGUIMIENTO SHOPING DE PRECIOS
 Fecha:08-01-2020
 Ingeniero:Javier Perez Cumplido
-->*/
$(function() {
	if($("#RolId").val()=='1' || $("#RolId").val()=='5'   )
		{
			$("#solicitud").attr('disabled', false);
			$("#respuesta").attr('disabled', false);
			$("#resultado").prop('readonly', false); 
			 
		} else
	 
		{
			$("#solicitud").attr('disabled', true);
			$("#respuesta").attr('disabled', true); 
			$("#resultado").prop('readonly', true);
			$("#Guardo_gestion").attr('disabled', true);
			
		}  
	
	$("#Organizacion").val(parent.parent.$("#org").val());
	$("#fecha_ini").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'yy-mm-dd',
	  width:100,
	  heigth:100,
	});
	$("#fecha_fin").datepicker({
	  changeMonth: true,
	  changeYear: true,
	  monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio', 'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
	  monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
	  dateFormat: 'yy-mm-dd',
	  width:100,
	  heigth:100,
	});		
 	$("#fecha_fin,#fecha_ini").val(FechaActualAmd()); 
	//--------------------------------------------------------------------
  Listar_proveedor(); 
	
	$("#btn_exportar").click(function(){
		Consultar_exp();
		
	});
	
    $("#TxtOficina").html(OficinasVentas('N'));
});	

function Listar_proveedor(){  console.log('inicio')
	$.ajax({
		url: "../models/Seguimiento_shoping_precios.php",
		global: false,
		type: "POST",
		data : ({ 
			op    : 'LISTAR_PROVEEDOR'
		}),
		dataType: "json",
		async		: false,	
		success: function(data){ 
			console.log(data)
		     var lista='<option value="0">TODOS</option>';
			 for(var i=0;i<data.length;i++){
				 lista +='<option value="'+data[i].GRUPO_ARTICULO+'">'+data[i].DESCRIPCION1+'</option>';
			 }
			 $("#proveedor").html(lista);
	   	}
	}).responseText;
} 
            
 function gestionar(id){
	 var grupo='';
	 var material='';
	 var descripcion='';
	 var id_upd='';
  	$("#"+id+" tbody tr").each(function(){
    var pk = $(this).find("td").eq(0).html();
		material=$(this).find("td").eq(1).html();
		descripcion=$(this).find("td").eq(2).html();
		id_upd=$(this).find("td").eq(14).html();
		solicitud=$(this).find("td").eq(15).html();
		respuesta=$(this).find("td").eq(16).html();
		resultado=$(this).find("td").eq(17).html();
		if(pk!=undefined && grupo!=''){
			grupo+=','+pk;
		}
		if(pk!= undefined && grupo==''){
			grupo=pk; 
		}
			 
	})
	 $("#shoping_grupo").val(grupo)
	 $("#shoping_codmaterial").val(material)
	 $("#shoping_descripcion").val(descripcion)
	 $("#shoping_id_update").val(id_upd)
	 $("#solicitud").val(solicitud)
	 $("#respuesta").val(respuesta)
	 $("#resultado").val(resultado)
	 console.log(grupo)
	 $("#ModalGestionar").modal("show");

  }            
 
function GuardarGestion(){
	
 		 $.ajax({
			url : "../models/Seguimiento_shoping_precios.php",
			global: false,
			type: "POST",
			data : ({ 
				op			: 'GuardarGestion',
				id_update	:  $("#shoping_id_update").val(),
				grupo		:  $("#shoping_grupo").val(),
				sol			:  $("#solicitud").val(),
 				resp		:  $("#respuesta").val(),
				resu  		:  $("#resultado").val()
			}),
			dataType: "html",
			async:false,
			success: function(data){
				console.log(data)
			  if(data=='error'){
				  swal('Error!','Error al intentar guardar el comentario!','error');
			  } 
			}	
		 });
	Consultar();
	$("#ModalGestionar").modal("hide");
}            
function Consultar_exp(){
	oficina=$("#oficina").val();
    $.ajax({
		url: "../models/Seguimiento_shoping_precios.php",
		global: false,
		type: "POST",
		data : ({ 
			op     : 'Listar_shoping',
			proveedor     : $("#proveedor").val(),
			oficina		  : $("#TxtOficina").val(),
			estado		  : $("#estado").val(),
			fh_ini 		  : $("#fecha_ini").val(),
		  	fh_fin 		  : $("#fecha_fin").val() 
			
		}),
		dataType : "json",
		async	 : false,	
		success: function(data){
			console.log(data)
		   if(data!='' && data !=null){
			var codigo = '';  
			var gestion = '';  
			var estado = '';  
			var avance = 0; 
			var   lista5=0;
			var   lista9=0;
			var tabla2='<table>'+
							'<tr>'+
							  '<th>CODIGO</th>'+
							  '<th>DESCRIPCION</th>'+						  
							  '<th>PROVEE2SSDOR</th>'+							  
							  '<th>GRUPO ART</th>'+
							  '<th>PRECIO CLIENTE</th>'+
							  '<th>LISTA MAYORISTA</th>'+
							  '<th>LISTA DROGUERIA</th>'+
							  '<th>COMPETENCIA</th>'+
							  '<th>VALOR</th>'+
							  '<th>OBSERVACION</th>'+
							  '<th>FECHA</th>'+
							  '<th>DIFERENCIA</th>'+
							  '<th>USUARIO</th>'+
							  '<th>SOLICITUD</th>'+
							  '<th>RESPUESTA</th>'+
							  '<th>RESULTADO</th></tr>';
			   for(var i=0; i<=data.length-1; i++){
				   if(data[i].LISTA5==data[i].LISTA9){lista5='';lista9=data[i].LISTA9;} else {lista5=data[i].LISTA5;;lista9=data[i].LISTA9;}
					if(data[i].PRECIO_CLIENTE==data[i].LISTA9){pcliente='';} else {pcliente=data[i].PRECIO_CLIENTE;}
				   tabla2+='<tr>'+
								'<td>'+data[i].MATERIAL+'</td>'+
								'<td>'+data[i].DESCRIPCION+'</td>'+
								'<td>'+data[i].PROVEEDOR+'</td>'+
								'<td>'+data[i].GRUPO_ARTICULO+'</td>'+
								'<td>'+formatNum(pcliente,'$')+'</td>'+
								'<td>'+formatNum(lista5,'$')+'</td>'+
								'<td>'+formatNum(lista9,'$')+'</td>'+
								'<td>'+data[i].COMPETENCIA+'</td>'+
								'<td>'+formatNum(data[i].PRECIO_COMPETENCIA,'$')+'</td>'+
								'<td>'+data[i].OBSERVACION+'</td>'+
								'<td>'+data[i].FECHA+'</td>'+					
								'<td>'+formatNum(data[i].DIFERENCIA,'')+'%</td>'+
					 		    '<td>'+data[i].USUARIO+'</td>'+							
								'<td>'+data[i].SOLICITUD+'</td>'+
								'<td>'+data[i].RESPUESTA+'</td>'+
								'<td>'+data[i].RESULTADO+'</td>'+
				   			   '</tr>';  
 			}
			tabla2+='</table>';
			$("#Result_exp").html(tabla2);
		  }else{
		    $("#Result_exp").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+								  
										 '</div>');
		  } 
			Exportar('Result_exp');
	   	}
	}).
	fail(function(data){
		console.log(data);
	});
}
          
function Consultar(){
	oficina=$("#oficina").val();
	
    $.ajax({
		url: "../models/Seguimiento_shoping_precios.php",
		global: false,
		type: "POST",
		data : ({ 
			op     : 'Listar_shoping',
			proveedor     : $("#proveedor").val(),
			oficina		  : $("#TxtOficina").val(),
			estado		  : $("#estado").val(),
			fh_ini 		  : $("#fecha_ini").val(),
		  	fh_fin 		  : $("#fecha_fin").val() 
			
		}),
		dataType : "json",
		async	 : false,	
		success: function(data){
			console.log(data)
		   if(data!='' && data !=null){
			var codigo = '';  
			var gestion = '';  
			var estado = '';  
			var avance = 0; 
			var   lista5=0;
			var   lista9=0;
			var tabla='<table class="table" align="center" width="100%">'+
			           '<thead>'+
					    '<tr>'+
						  '<th class="hide"></th>'+
						  '<th>CODIGO</th>'+
						  '<th>DESCRIPCION</th>'+						  
						  '<th>PROVEEDOR</th>'+							  
						  '<th>GRUPO ART</th>'+
						  '<th>GESTION</th>'+
						  '<th>AVANCE</th>'+
						  '<th colspan=7>AMPLIAR</th>'+ 
						 '</tr>'+
						'</thead>'+
						'<tbody>'; 
 			for(var i=0; i<=data.length-1; i++){
				console.log(data[i].ID_GESTION)
				if(data[i].ID_GESTION!=0){estado='<span style="color:green; font-size: 20px;" onclick="gestionar(\'t'+data[i].ID_GESTION+data[i].MATERIAL+'\'\)" ><i class="glyphicon glyphicon-star"></i></span>'}
				else {estado='<span style="color:red;  font-size: 20px;" onclick="gestionar(\'t'+data[i].ID_GESTION+data[i].MATERIAL+'\'\)" ><i class="glyphicon glyphicon-star"></i></span>'}
				/*Porcentaje de avance*/
				avance=0;
				if(data[i].SOLICITUD!='') {avance+=1;}
				if(data[i].RESPUESTA!='') {avance+=1;}
				if(data[i].RESULTADO!='') {avance+=1;}
				avance=Math.round(33.33*avance); 
				avance=
						'<td align="center">'+
								'<div class="progress progress-striped active " style=" background-color: #ffaab2;">'+
  									'<div class="progress-bar" role="progressbar" aria-valuenow="'+avance+'" aria-valuemin="0" aria-valuemax="100" style="width: '+avance+'%">'+
    									'<span class="sr-only">'+avance+'% completado</span>'+
  									'</div>'+
								'</div>'+
					 	'</td>';
				
				if(codigo==''){
					codigo=data[i].MATERIAL;
					gestion=data[i].ID_GESTION;
 				tabla+='<tr>'+
			            '<td  style="display:none">'+data[i].ID+'</td>'+
			            '<td>'+data[i].MATERIAL+'</td>'+
						'<td>'+data[i].DESCRIPCION+'</td>'+
						'<td>'+data[i].PROVEEDOR+'</td>'+
						'<td>'+data[i].GRUPO_ARTICULO+'</td>'+
						'<td align="center">'+estado+'</td>'+
						avance+
						'<td align="center">'+
						  '<img src="../resources/icons/expand.png" width="24" heignt="24" onclick="ShowMateriales(this,\''+data[i].ID_GESTION+data[i].MATERIAL+'\',\''+data[i].MATERIAL+'\',\''+data[i].MATERIAL+'\',\''+data[i].MATERIAL+'\')">'+
						'</td>'+
				   '</tr>'; 					
					if(data[i].LISTA5==data[i].LISTA9){lista5='';lista9=data[i].LISTA9;} else {lista5=data[i].LISTA5;;lista9=data[i].LISTA9;}
					if(data[i].PRECIO_CLIENTE==data[i].LISTA9){pcliente='';} else {pcliente=data[i].PRECIO_CLIENTE;}

				 tabla+=  '<tr id="'+data[i].ID_GESTION+data[i].MATERIAL+'" style="display:none">'+
					     '<td colspan="13" align="center" class="form disabled">'+
							 '<table width="100%" id="t'+data[i].ID_GESTION+data[i].MATERIAL+'" class="" align="right">'+
							'<tr>'+
							  '<th>CODIGO</th>'+
							  '<th>DESCRIPCION</th>'+						  
							  '<th>PROVEEDOR</th>'+							  
							  '<th>GRUPO ART</th>'+
							  '<th>PRECIO CLIENTE</th>'+
							  '<th>LISTA MAYORISTA</th>'+
							  '<th>LISTA DROGUERIA</th>'+
							  '<th>COMPETENCIA</th>'+
							  '<th>VALOR</th>'+
							  '<th>OBSERVACION</th>'+
							  '<th>FECHA</th>'+
							  '<th>DIFERENCIA</th>'+
							  '<th>USUARIO</th>'+
 							 '</tr>'+
							   '<tr>'+
								'<td  style="display:none">'+data[i].ID+'</td>'+
								'<td>'+data[i].MATERIAL+'</td>'+
								'<td>'+data[i].DESCRIPCION+'</td>'+
								'<td>'+data[i].PROVEEDOR+'</td>'+
								'<td>'+data[i].GRUPO_ARTICULO+'</td>'+
								'<td>'+formatNum(pcliente,'$')+'</td>'+
								'<td>'+formatNum(lista5,'$')+'</td>'+
								'<td>'+formatNum(lista9,'$')+'</td>'+
								'<td>'+data[i].COMPETENCIA+'</td>'+
								'<td>'+formatNum(data[i].PRECIO_COMPETENCIA,'$')+'</td>'+
								'<td>'+data[i].OBSERVACION+'</td>'+
								'<td>'+data[i].FECHA+'</td>'+					
								'<td>'+formatNum(data[i].DIFERENCIA,'')+'%</td>'+
					 		    '<td>'+data[i].USUARIO+'</td>'+							
								'<td  style="display:none">'+data[i].ID_GESTION+'</td>'+
								'<td  style="display:none">'+data[i].SOLICITUD+'</td>'+
								'<td  style="display:none">'+data[i].RESPUESTA+'</td>'+
								'<td  style="display:none">'+data[i].RESULTADO+'</td>'+
				   			   '</tr>'; 
				}else if(codigo!=data[i].MATERIAL || gestion!=data[i].ID_GESTION){
					codigo=data[i].MATERIAL;
					gestion=data[i].ID_GESTION;
					tabla+=  '</table>'+
							'</td>'+					   
							'</tr>';
 					tabla+='<tr>'+
			            '<td  style="display:none">'+data[i].ID+'</td>'+
			            '<td>'+data[i].MATERIAL+'</td>'+
						'<td>'+data[i].DESCRIPCION+'</td>'+
						'<td>'+data[i].PROVEEDOR+'</td>'+
						'<td>'+data[i].GRUPO_ARTICULO+'</td>'+	
						'<td align="center">'+estado+'</td>'+avance+
						'<td align="center">'+
						  '<img src="../resources/icons/expand.png" width="24" heignt="24" onclick="ShowMateriales(this,\''+data[i].ID_GESTION+data[i].MATERIAL+'\',\''+data[i].MATERIAL+'\',\''+data[i].MATERIAL+'\',\''+data[i].MATERIAL+'\')">'+
						'</td>'+
				   '</tr>'; 
					
					if(data[i].LISTA5==data[i].LISTA9){lista5='';lista9=data[i].LISTA9;} else {lista5=data[i].LISTA5;;lista9=data[i].LISTA9;}
					if(data[i].PRECIO_CLIENTE==data[i].LISTA9){pcliente='';} else {pcliente=data[i].PRECIO_CLIENTE;}
				 tabla+=  '<tr id="'+data[i].ID_GESTION+data[i].MATERIAL+'" style="display:none">'+
					     '<td colspan="13" align="center" class="form disabled">'+
							 '<table width="100%" id="t'+data[i].ID_GESTION+data[i].MATERIAL+'" class="" align="right">'+
							'<tr>'+
							  '<th>CODIGO</th>'+
							  '<th>DESCRIPCION</th>'+						  
							  '<th>PROVEEDOR</th>'+							  
							  '<th>GRUPO ART</th>'+
							  '<th>PRECIO CLIENTE</th>'+
							  '<th>LISTA MAYORISTA</th>'+
							  '<th>LISTA DROGUERIA</th>'+
							  '<th>COMPETENCIA</th>'+
							  '<th>VALOR</th>'+
							  '<th>OBSERVACION</th>'+
							  '<th>FECHA</th>'+
							  '<th>DIFERENCIA</th>'+
							  '<th>USUARIO</th>'+
 							 '</tr>'+
							   '<tr>'+
								'<td  style="display:none">'+data[i].ID+'</td>'+
								'<td>'+data[i].MATERIAL+'</td>'+
								'<td>'+data[i].DESCRIPCION+'</td>'+
								'<td>'+data[i].PROVEEDOR+'</td>'+
								'<td>'+data[i].GRUPO_ARTICULO+'</td>'+
								'<td>'+formatNum(pcliente,'$')+'</td>'+
								'<td>'+formatNum(lista5,'$')+'</td>'+
								'<td>'+formatNum(lista9,'$')+'</td>'+
								'<td>'+data[i].COMPETENCIA+'</td>'+
								'<td>'+formatNum(data[i].PRECIO_COMPETENCIA,'$')+'</td>'+
								'<td>'+data[i].OBSERVACION+'</td>'+
								'<td>'+data[i].FECHA+'</td>'+					
								'<td>'+formatNum(data[i].DIFERENCIA,'')+'%</td>'+
					 		    '<td>'+data[i].USUARIO+'</td>'+				
								'<td  style="display:none">'+data[i].ID_GESTION+'</td>'+
								'<td  style="display:none">'+data[i].SOLICITUD+'</td>'+
								'<td  style="display:none">'+data[i].RESPUESTA+'</td>'+
								'<td  style="display:none">'+data[i].RESULTADO+'</td>'+						
				   			   '</tr>'; 
				}else if(codigo==data[i].MATERIAL){ 
					if(data[i].LISTA5==data[i].LISTA9){lista5='';lista9=data[i].LISTA9;} else {lista5=data[i].LISTA5;;lista9=data[i].LISTA9;}
					if(data[i].PRECIO_CLIENTE==data[i].LISTA9){pcliente='';} else {pcliente=data[i].PRECIO_CLIENTE;}
				 tabla+= '<tr>'+
								'<td  style="display:none">'+data[i].ID+'</td>'+
								'<td>'+data[i].MATERIAL+'</td>'+
								'<td>'+data[i].DESCRIPCION+'</td>'+
								'<td>'+data[i].PROVEEDOR+'</td>'+
								'<td>'+data[i].GRUPO_ARTICULO+'</td>'+
								'<td>'+formatNum(pcliente,'$')+'</td>'+
								'<td>'+formatNum(lista5,'$')+'</td>'+
								'<td>'+formatNum(lista9,'$')+'</td>'+
								'<td>'+data[i].COMPETENCIA+'</td>'+
								'<td>'+formatNum(data[i].PRECIO_COMPETENCIA,'$')+'</td>'+
								'<td>'+data[i].OBSERVACION+'</td>'+
								'<td>'+data[i].FECHA+'</td>'+					
								'<td>'+formatNum(data[i].DIFERENCIA,'')+'%</td>'+
					 		    '<td>'+data[i].USUARIO+'</td>'+					
								'<td  style="display:none">'+data[i].ID_GESTION+'</td>'+
								'<td  style="display:none">'+data[i].SOLICITUD+'</td>'+
								'<td  style="display:none">'+data[i].RESPUESTA+'</td>'+
								'<td  style="display:none">'+data[i].RESULTADO+'</td>'+					
				   			   '</tr>'; 
				}
 			}
			tabla+='</tbody>'+ 
				   '</table>';
			$("#Result").html(tabla);
		  }else{
		    $("#Result").html('<div class="alert alert-danger" role="alert">'+
										  '<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>'+
										  '<span class="sr-only">Error:</span>  NO EXISTEN RESULTADOS PARA LAS CONDICIONES SELECCIONADAS'+								  
										 '</div>');
		  }   
	   	}
	}).
	fail(function(data){
		console.log(data);
	});
}

function ShowMateriales(ob,id,sol,resp,res){
	 
	
	 if($("#"+id).is(':visible')){
	   $(ob).attr('src','../resources/icons/expand.png');
	   $("#"+id).hide();
	 }else{
	   $(ob).attr('src','../resources/icons/contraer.png');
	   $("#"+id).show();
	 } 
}