
    
	
function CargarExcel() {
	var Excel = $("#archivo").val();
    if (Excel === '') {
        return Swal.fire("Mensaje De advertencia", "Selecionar un archivo: ", "warning")
    }else{
		var formData = new FormData();
    	var files = $("#archivo")[0].files[0];
	
	//recibe la variable //luego el valor
	formData.append('op', 'cargar_excel');
    formData.append('archivoexcel', files);


	//formData.append(op: 'cargar_excel', files);
    $.ajax({
        url			: '../models/cargue_boletas.php',
        type		: 'POST',
		//data es un objeto
		data		: (formData),
		//dataType: JSON,
        contentType	: false,
        processData	: false,
        success		: function(resp) {
			
			//console.log(resp);
			
            $("#div_tabla").html(resp);
   			document.getElementById('registrar_excel').disabled = false;
			document.getElementById('imprimir').disabled = false;
        }

     });
   return false;
}


}
	
    


function Boletas_Transferencistas(){
	
	var Excel_2 = $("#archivo").val();
	
    if (Excel_2 === '') {
        return Swal.fire("Mensaje De advertencia", "Selecionar un archivo: ", "warning")
    }else{
		var formData = new FormData();
    	var files = $("#archivo")[0].files[0];

	//recibe la variable //luego el valor
	formData.append('op', 'boletas_transfer');
    formData.append('archivoexcel', files);

	
	//formData.append(op: 'cargar_excel', files);
    $.ajax({
        url			: '../models/cargue_boletas.php',
        type		: 'POST',
		//data es un objeto
		data		: (formData),
		//dataType: JSON,
        contentType	: false,
        processData	: false,
        success		: function(resp) {
			
			//console.log(resp);
			
            $("#div_tabla").html(resp);
   			document.getElementById('registrar_excel').disabled = false;
			document.getElementById('imprimir').disabled = false;
        }

     });
   return false;
}

	}

	


//Boletas_Trans();
//CargarExcel();


function PDF_Boletas(){
	
	var url='../resources/pdf/PDF_Boleta.php';
	
	$("#ModalBody").html('<iframe width="100%" height="100%" id="tickets" src="'+url+'" />');
	
	$("#ModalBoletas").modal("show");

	
	
	
} 

$("#imprimir").click(function(){
    PDF_Boletas();
});


//Funcion para escoger el tipo archivo

$(function(){

})



function guardarBoletas(datos) {
	
	//esto es una promesa
	return new Promise((resolve,reject)=>{

		$.ajax({
			url: '../models/cargue_boletas.php',
			type: 'POST',
			dataType: "json",
			data: {
				op: "btn_registrar",
				datos:datos
			},
			async:true,
			success:function(data){
				
				resolve(data)
				
				
			}
		})
		.fail(function(data){
			console.error(data);
			reject(data);
		});	


	});

}


$(function() {

    $('input[type="file"]').on('change', function() {
        var ext = $(this).val().split('.').pop();
        if ($(this).val() != '') {
            if (ext == "xls" || ext == "xlsx" || ext == "csv") {} else {
                $(this).val('');
                Swal.fire("Mensaje De Error", "Extensión no permitida: " + ext + "", "error");
            }
        }
    });
	

	$("#registrar_excel").click(function(){
		
	
		
		

		let datos =[];
		
		let total_reg=$("#tabla_detalle tbody tr").length

		if (total_reg == 0) {
			return Swal.fire("Error", "La tabla debe de contener datos", "warning");
		}	
		
		$("#tabla_detalle tbody tr").each(function() {

			datos.push({

				codigo_sap				:$(this).find('td').eq(0).text(),
				cliente					:$(this).find('td').eq(1).text(),
				numero_boletas			:$(this).find('td').eq(2).text(),
				texto					:$(this).find('td').eq(3).text(),
				
				
				
			});
			
			
			
		  });

		if(datos.length>0){
			
			$("#loading").show();
			$("#div_tabla").hide();
			
			guardarBoletas(datos).then(res=>{

				 
				 if(res.n_errores>0){

					  const errores= res.n_errores;

						html='<ul>';

						errores.forEach(item=>{


							html+='<li>codigo '+item+'</li>';

						})	

						html+='</ul>';

						$("#div_tabla").html(html);

					}else{

						Swal.fire("Ok","Se agregaron los registros","success");
						$("#div_tabla").html('');
						$("#loading").hide();
						$("#archivo").val("");
					}


			})
			.catch(err=>{
				Swal.fire("Error",err.responseText,"error");
				$("#loading").hide();
				$("#div_tabla").show();
			
			})			
		   
		 }
		

	});
	
});




    var contador = 0;

	let datos =[];
	
    $("#tabla_detalle tbody tr").each(function() {

		datos.push({
			
			codigo_sap			:$(this).find('td').eq(0).text(),
			cliente				:$(this).find('td').eq(1).text(),
			numero_boletas		:$(this).find('td').eq(2).text(),
			texto				:$(this).find('td').eq(3).text(),
			
		});
            contador++;
		
      });

        //vemos cuantos datos nos trae del archivo excel
        //alert(contador);
    if (contador == 0) {
		//alert("la tabla debe contener datos");
        //return Swal.fire("Error", "La tabla debe de contener datos", "warning");
    }
	
	
	if(data.n_errores>0){

				  const errores= data.n_errores;

					html='<ul>';

					errores.forEach(item=>{


						html+='<li>codigo '+item+'</li>';

					})	

					html+='</ul>';

					$("#div_tabla").html(html);

				}else{

					Swal.fire("Ok","Se actualizaron todos los datos Ok","success");
				}












