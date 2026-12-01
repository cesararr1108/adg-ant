// JavaScript Document
$(function(){
 $("#Cajas").val(1); 
	$("#particulares").hide();
	$('#persona').change(function(){
		
		if( $("#persona").val() == 1){ 
						//$("Factura").removeAttr('readonly');

		$("#particulares").hide();
			$("#destinatario").val('');
			$("#nombres").val('');
			$("#direccion").val('');
			$("#ciudad").val('');
		} else { 
			//$("Factura").attr('readonly','readonly');
		$("#particulares").show();
		$("#Factura").val('');
		}
   
 })
	/*----------------------- Funcion de autocompletado para busqueda de Clientes --------------------------------*/
 $('#destinatario').autocomplete({
    	source : function(request,response){
                $.ajax({
                    type: "POST",
                    url: "../models/ProgramacionCliente.php",
                    dataType: "json",
                    data:{
						op:"Clientes",
						term: request.term
                    },
                    success:function(data){
						response(data);
                    }
                }).fail(function(data){
					console.error(data);
				});  
            },
		minLength: 2,
	    search : function(){/*$(this).addClass('cargando');*/},
	    open   : function(){/*$(this).removeClass('cargando');*/},
	    select : function(event,ui){
			     $('#nombres').val(ui.item.razon_comercial);
		         $('#nit').val(ui.item.nit);
				 $('#destinario').val(ui.item.razon_comercial);
				 $('#direccion').val(ui.item.direccion);
				 $('#telefono').val(ui.item.telefonos);
				 $('#ciudad').val(ui.item.ciudad);
 		}
 });
	
})
function ValidarFactura(){
	var guia = $("#guia").val();
	var factura = $("#Factura").val();
	var cajas   = $("#Cajas").val();
	var anexo   = $("#Anexos").val();
	var destinatarios   = $("#destinatarios").val();
	var nombres   = $("#nombres").val();
	var direccion   = $("#direccion").val();
	var ciudad   = $("#ciudad").val();
	var nit   = $("#nit").val();
	var telefono   = $("#telefono").val();
	 if(factura!='' && cajas>0){ 
	  $.ajax({
		   type: "POST",
		   encoding:"UTF-8",
		   url: "../models/Rotulos.php",
		   dataType: "json",
		   error: function(OBJ, ERROR, JQERROR){
			alert(JQERROR);
		   },
		   data: {
			   op      : "B_FACTURA",
			   factura : factura
		   },
		   async:false,
		   success: function(data){//alert(data);
			   console.log(data);
		   if(data!=''){
			   // Verificar si oficina_ventas es 1100 para usar el nuevo formato
			   var rotuloScript = "../resources/tcpdf/Rotulo.php";
			   if ( data.length > 0 && data[0].oficina_ventas === "1100" || data.length > 0 && data[0].oficina_ventas === "1200" || data.length > 0 && data[0].oficina_ventas === "2100") {
				   rotuloScript = "../resources/tcpdf/Solo_guia.php";
			   }
			   $("#ResultImport").html('<embed width="100%" height="400px" src="'+rotuloScript+'?fact='+factura+'&guia='+guia+'&cajas='+cajas+'&anexo='+anexo+'"/>');
			   $("#ModalRotulo").modal("show");
		   }else{
			 swal('Error','No existe informacion sobre esta factura!','error');
		   }
		   }
	  });
	}else{
	  
			$("#ResultImport").html('<embed width="100%" height="400px" src="../resources/tcpdf/Rotulo.php?fact='+factura+'&guia='+guia+'&cajas='+cajas+'&anexo='+anexo+'&destinatarios='+destinatarios+'&nombres='+nombres+'&direccion='+direccion+'&ciudad='+ciudad+'&nit='+nit+'&telefono='+telefono+'"/>');
			$("#ModalRotulo").modal("show");
	}
   }


   function GenerarGuia(){
	var guia = $("#guia").val();
	var factura = $("#Factura").val();
	var cajas   = $("#Cajas").val();
	var anexo   = $("#Anexos").val();
	var destinatarios   = $("#destinatarios").val();
	var nombres   = $("#nombres").val();
	var direccion   = $("#direccion").val();
	var ciudad   = $("#ciudad").val();
	var nit   = $("#nit").val();
	var telefono   = $("#telefono").val();
	 if(factura!='' && cajas>0){ 
	  $.ajax({
		   type: "POST",
		   encoding:"UTF-8",
		   url: "../models/Rotulos.php",
		   dataType: "json",
		   error: function(OBJ, ERROR, JQERROR){
			alert(JQERROR);
		   },
		   data: {
			   op      : "B_FACTURA",
			   factura : factura
		   },
		   async:false,
		   success: function(data){//alert(data);
			   console.log(data);
		   if(data!=''){
			   // Verificar si oficina_ventas es 1100 para usar el nuevo formato
			   var rotuloScript = "../resources/tcpdf/Guia.php";
			   if (data.length > 0 && data[0].oficina_ventas === "2100" || data.length > 0 && data[0].oficina_ventas === "1200" || data.length > 0 && data[0].oficina_ventas === "2200" || data.length > 0 && data[0].oficina_ventas === "1100") {
				   rotuloScript = "../resources/tcpdf/Rotulo_nuevo3.php"; 
			   } else if (data.length > 0 && data[0].oficina_ventas === "2260") {
				   rotuloScript = "../resources/tcpdf/Rotulo_nuevo4.php"; 
			   } else if (data.length > 0 )	{
				rotuloScript = "../resources/tcpdf/Guia.php";
			   }
			   $("#ResultImport").html('<embed width="100%" height="400px" src="'+rotuloScript+'?fact='+factura+'&guia='+guia+'&cajas='+cajas+'&anexo='+anexo+'"/>');
			   $("#ModalRotulo").modal("show");
		   }else{
			 swal('Error','No existe informacion sobre esta factura!','error');
		   }
		   }
	  });
	}else{
	  
			$("#ResultImport").html('<embed width="100%" height="400px" src="../resources/tcpdf/Guia.php?fact='+factura+'&guia='+guia+'&cajas='+cajas+'&anexo='+anexo+'&destinatarios='+destinatarios+'&nombres='+nombres+'&direccion='+direccion+'&ciudad='+ciudad+'&nit='+nit+'&telefono='+telefono+'"/>');
			$("#ModalRotulo").modal("show");
	}
   }