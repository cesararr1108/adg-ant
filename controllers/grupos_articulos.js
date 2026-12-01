function CargarSAP(){
		$.ajax({
			url: '../models/grupos_articulos.php',
			type: 'POST',
			dataType: "json",
			data: {
				op: "cargar_grupos_sap"
			},
			async:true,
			success:function(data){
               if(data.length > 0){
				   var table =`<table id='tabla_detalle' class='table' style='width:100%;table-layout:fixed'>
								<thead>
									<tr bgcolor='lightblue'>
										<td>GRUPO DE ARTICULOS</td>
										<td>DESCRIPCION 1</td>
										<td>DESCRIPCION 2</td>
									</tr>
								</thead>
								<tbody>`;
				  data.forEach(function(valor, index) {
					table+=`<tr>
								<td>${valor.MATKL}</td>
								<td>${valor.WGBEZ}</td>
								<td>${valor.WGBEZ60}</td>
							</tr>`;
				  });
				   table+=`</tbody></table>`;
				   $("#div_tabla").html(table);
				   $("#registrar_excel").attr('disabled',false);
			   }
				
				
			}
		}).fail(function(data){
			console.error(data);
			reject(data);
		});	

}

function CargarExcel() {
    var Excel = $("#archivo").val();
    if (Excel === '') {
        return Swal.fire("Oops", "Debe seleccionar un archivo ", "warning")
    }else{
		
	}
	

	
    var formData = new FormData();
    var files = $("#archivo")[0].files[0];
					//recibe la variable //luego el valor
	formData.append('op', 'cargar_excel');
    formData.append('archivoexcel', files);

	
	//formData.append(op: 'cargar_excel', files);
    $.ajax({
        url			: '../models/grupos_articulos.php',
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
        }

     });
   return false;
}


function guardarGruposArticulos(datos) {
	
	//esto es una promesa
	return new Promise((resolve,reject)=>{ console.log(datos );
	console.log(datos.length);

		$.ajax({
			url: '../models/grupos_articulos.php',
			type: 'POST',
			dataType: "json",
			data: {
				op: "btn_registrar",
				datos: JSON.stringify(datos)
			},
			async:true,
			success:function(data){ console.log(data);

				resolve(data)
				
			}
		})
		.fail(function(data){
			console.error(data);
			reject(data);
		});	


	})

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

				grupo 		:$(this).find('td').eq(0).text(),
				descripcion1:$(this).find('td').eq(1).text(),
				descripcion2:$(this).find('td').eq(2).text()		

			});
			
		  });

		if(datos.length>0){
			
			$("#loading").show();
			$("#div_tabla").hide();
			
			guardarGruposArticulos(datos)
			.then(res=>{

				 
				 if(res.n_errores>0){

					  const errores= res.n_errores;

						html='<ul>';

						errores.forEach(item=>{


							html+='<li>codigo '+item+'</li>';

						})	

						html+='</ul>';

						$("#div_tabla").html(html);

					}else{

						Swal.fire("Ok","Se actualizaron todos los datos Ok","success");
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
