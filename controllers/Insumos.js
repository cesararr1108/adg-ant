

function MostrarMod(op){

  if(op==1){
	  $("#DivProductos").show("slow");
  }
  if(op==2){
	   $("#DivProveedores").show("slow");
  }
  if(op==3){
	   $("#DivIngresos").show("slow");
  }
  $(".container").hide();
  
}//funcion 



function Atras(op){
  if(op==1){
	  $("#DivProductos").hide("slow");
  }
  if(op==2){
	   $("#DivProveedores").hide("slow");
  }
  if(op==3){
	   $("#DivIngresos").hide("slow");
  }	
	$(".container").show();
}


function ListarProductos(){
	
   	  $.ajax({
					url   : "../models/Insumos.php",
					global: false,
					type  : "POST",
					data  : ({
							   op    :"S"
						 }),
					
					dataType: "json",					
				    async   :false,
					
					success : function(res){//alert(data); 
                          
						  if(res.length>0){
							  
							  tb='<table class="form" width="100%">'+
							       '<tr>'+
								     '<thead>'+
										 '<th>TIPO</th>'+
										 '<th>DESCRIPCION</th>'+
										 '<th>AREA</th>'+
										 '<th>ESTADO</th>'+
										 '<th>FECHA</th>'+
									 '<thead>'+
								   '<tr>';
							  for(var i=0; i<res.length  ;  i++){
								  //entra
								  d=res[i];
								  tb+='<tr>'+
								      '<td>'+d.+'</td>'+
									  '<td></td>'+
									  '<td></td>'+
									  '<td></td>'+
									  '<td></td>'+
									 '</tr>';
							  }
						  
							  //for(){
							  //   
							  //}
						  }//
						  else{
							     
						  }
					}   
	          });//cierra  $.ajax({
}

function CrearProducto(){
 
	//primero meter datos en variables
	var Tipo =$("#SlcTipoProd").val();// impre/tonner
	var Ofi  =$("#SlcOficina").val();
	var Area=$("#SlcArea").val();
	var dias=$("#Inp_dias").val();
	var des =$.trim ( $("#Descripcion").val() );
	var modelo =$("#SlcModelo").val();
	var estado=1;
	//
	
	
	//VALIDAR LOS DATOS
	if( des!="" ){
		    $.ajax({
					url   : "../models/Insumos.php",
					global: false,
					type  : "POST",
					
					data  : ({
						       Tipo  :Tipo,
							   Ofi   :Ofi,
							   Area  :Area,
							   dias  :dias,
							   des   : des,
							   modelo:modelo,
							   estado:estado ,
							   op    :"I"
						 }),
					
					dataType: "html",
					
					async   :false,
					
					success : function(respuesta){//alert(data); 
					
					   if(respuesta==1){
					      alert("Guardo correctamente");
						  $("#Descripcion").val("");
					   }
					   
					}
	              });//cierra  $.ajax({
	}else{
	   alert("digite la descripcion");
	}
	
}


function RegBusqueda(op){
	if(op==1){
		$("#form_productos").show();
		$("#DivBusqueda").hide();
	}
}

$(function(){
	
	$("#BtnEnviarProducto").click(function(){

		CrearProducto();
	});
	
	$("#BtnAbrirBusqueda").click(function(){
		$("#form_productos").hide();
		$("#DivBusqueda").show();
	});
	
	
	//****************
	$("#SlcTipoProd").change(function(){
	     v=$(this).val();
		 if(v=="t"){
					$("#logo_tipo").attr("src","../resources/icons/tinta.png");
					$("#Inp_dias").attr("disabled",false);
				}else{
					$("#logo_tipo").attr("src","../resources/icons/impresora.png");
					$("#Inp_dias").attr("disabled",true);
				}	
	});//
    
	//llamar por id  $("#el id ").//accion  //click  //onchange //onmouseover(mouse por encima)
	//keyup 

	
});

