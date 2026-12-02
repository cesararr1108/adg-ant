$(function(){	 
	$("#ean").on("keyup", function(event) {
		if (event.keyCode === 13) {
			Consultar();
		}
	});

	
	
	
	
});
function Consultar(){
	//$("#ubicacion").val('D01-E01-02')
    //$("#ean").val('7891058001100');
  		$.ajax({
		  url: "../models/inventario.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op           : "consultar",
			  ubicacion    : $("#ubicacion").val(),
			  ean          : $("#ean").val()
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){
			console.log(data)
			//console.log(data.length)
			if(data.length>0){ 
			 
				$("#descripcion").val(data[0].descripcion) ;
				$("#material").val(data[0].codigo_material) ;
				$("#cantidad").val(data[0].cantidad) ;
			  
		  }
		  else
		  { 
			$("#descripcion").val('NO SE ENCONTRO DESCRIPCION EN ESTA UBICACION') 
		}
			   
		  }
	  });
	  
  }
  
 
function Enviar(){
 		$.ajax({
		  url: "../models/inventario.php",
		  global: false,
		  type: "POST",
		  data : ({ 
			  op            : "guardar",
			  ubicacion     : $("#ubicacion").val(),
			  material      : $("#material").val(),
			  toma          : $("#toma").val() 
		  }),
		  dataType: "json",
		  async:false,
		  success: function(data){
			//console.log(data)
			
			   
		  }
		  
	  });	
	  limpiar();  
  }
   function limpiar(){ 
	$("#material").val('');
	$("#descripcion").val('');
	$("#cantidad").val('');
	$("#toma").val('');
  } 