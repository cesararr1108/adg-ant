//funcion que carga los Modulos

function previewImage(event, querySelector ){

     let  file = event.target.files[0];
	
	 let reg=/.(jpeg|jpg|png)$/i.test(file.name)
	
	if (!reg)
	{
		swal('Alerta','Comprueba la extensión de tus imagenes, recuerda que los formatos aceptados son, .jpeg, .jpg y .png','warning');
		$("#image").val('');

		$("#imgPreview").prop("src",'../resources/images/default-placeholder.png');
		return;
	}
	
	let tamano=file.size/1000000;
	
	if(tamano>7){
	    swal('Alerta','El tamaño de la imagen supera al permitido.(max 7 Mb)','warning');
		$("#image").val('');

		$("#imgPreview").prop("src",'../resources/images/default-placeholder.png');
	 }
	
	//Recuperamos el input que desencadeno la acción
	const input = event.target;
	
	//Recuperamos la etiqueta img donde cargaremos la imagen
	$imgPreview = document.querySelector(querySelector);

	// Verificamos si existe una imagen seleccionada
	if(!input.files.length) return
	
	//Recuperamos el archivo subido
	file = input.files[0];

	//Creamos la url
	objectURL = URL.createObjectURL(file);
	
	//Modificamos el atributo src de la etiqueta img
	$imgPreview.src = objectURL;
                
}

const  subirImagen =()=>{
  
	return new Promise((resolve,reject)=>{
		
		let inputFileImage = document.getElementById('image');
		let file = inputFileImage.files[0];
		let data = new FormData();
		data.append('archivo',file);
		data.append('op','subir');
		data.append('codigo_material',$("#codigo").val()); 
	
		/*$.ajax({
				url:"../models/SubirImagenMaterial.php",
				type:"POST",
				contentType:false,
				data:data,
				processData:false,
				cache:false,
				dataType:"json",
				success: function(data)
				{console.log(data);
				 resolve(true);
				}
		}).fail(function(error){
				 reject(error);
			});;*/
					
		
			$.ajax({
					type    : "POST",
					url     : "../models/SubirImagenMaterial.php",
					dataType: "json",
				    contentType:false,
				    cache:false,
				    processData:false,
					data    : data,
					async   : true,
					success : function(data){
						resolve(data);
					}
			  }).fail(function(error){
				 reject(error);
			});		
		
	})
}

function NombreFichero(fic) {
  fic = fic.split('\\');
  return fic[fic.length-1];
}


async function uploadAjax()
{
	
	try{
		$("button,input").attr("disabled",true);
		resp= await subirImagen();
	
		if(resp.ok){
			
			$("button,input").attr("disabled",false);
			$("#InpMaterial").val('');
			$("#codigo").val('');
			$("#descripcion").val('');
			$("#laboratorio").val('');
			$("#image").val('');
			$("#imgPreview").prop("src",'../resources/images/default-placeholder.png');
			$("#img-material").prop("src",'../resources/images/default-placeholder.png');
			swal("Ok","Se monto correctamente la imagen","success");
			
		}else{	
				swal('Error','ha ocorrido un error al intentar subir la imagen','error');
			    $("button,input").attr("disabled",false);
			 }		
	}catch(e){console.error(e)
		swal('Error','ha ocorrido un error al intentar subir la imagen','error');
		$("button,input").attr("disabled",false);
	}
   
	

}
var lazyLoadInstance = new LazyLoad({
		elements_selector: '.lazy'
});	


 function obtenerFechaFormateada(fecha) {
    var dia = fecha.getDate();
    var mes = fecha.getMonth() + 1; // Los meses comienzan desde 0, así que sumamos 1
    var anio = fecha.getFullYear();

    // Asegúrate de que el día y el mes tengan dos dígitos
    dia = (dia < 10) ? '0' + dia : dia;
    mes = (mes < 10) ? '0' + mes : mes;

    // Formatea la fecha como día-mes-año
    return dia + '-' + mes + '-' + anio;
}

const consultarMaterialesImagenes=async ()=>{
	   
	try{

		data={
			link:'../models/SubirImagenMaterial.php',
			op:'list_material',
			filtro:$("#filtro").val(),
			condicion_imagen :$("#condicion_imagen").val()
		}

		 $("#list_materiales").html(`
			<div class="alert alert-warning d-flex align-items-center" role="alert">
			 <i class="fa-solid fa-spinner fa-spin-pulse"></i>
			  <div>
				Cargando ... 
			  </div>
			</div>
			`);
		limpiar()
	    $("button,input").attr("disabled",true);
		const resp = await enviarPeticion(data);
		console.log({
			resp
		})
		let nueva_resp=resp;
		nombre_excel ='';
		if($("#condicion_imagen").val()!='0'){
			
			if($("#condicion_imagen").val()=='S'){
				nombre_excel='Listado de materiales con imagenes '
				 nueva_resp = resp.filter(item => item.existe === true);
			 }else{
				 nombre_excel='Listado de materiales sin imagenes '
				 nueva_resp = resp.filter(item => item.existe === false);
			 }
		}else{
			nombre_excel='Listado de materiales con y sin imagenes '
		}
		hoy=new Date();
		nombre_excel=nombre_excel+' '+obtenerFechaFormateada(hoy);
		
		$("button,input").attr("disabled",false);
		
		$("#n_result").html(nueva_resp.length);
		if(nueva_resp.length==0){
		   $("#list_materiales").html(`
			<div class="alert alert-warning d-flex align-items-center" role="alert">
			 <i class="fa-solid fa-triangle-exclamation"></i>
			  <div>
				Sin resultados!
			  </div>
			</div>
			`);
			return ;
		}	
		
		tabla=`<table class="table table-sm table-bordered table-striped table-hover">
				<thead>
					<th>Codigo</th>
					<th>Material</th>
					<th>Grupo de articulo</th>
					<th>Tiene imagen</th>
					<th></th>
					<th>Acción</th>
				</thead>
			<tbody>`;
		cont_c_img =0;
		cont_s_img =0;
		
		nueva_resp.forEach(material=>{
				console.log(material.existe)
			existe='N'
			img=''
			if(material.existe){
			   existe='S'
				img ='<img class="lazy" src="https://app.pwmultiroma.com/web/imagenesMateriales/'+material.codigo_url+'.png" width="100" heigth="100">'
				cont_c_img++;
			 }else{
				 cont_s_img++;
			 }
			
			tabla+=`<tr>
				<td>${material.codigo_material}</td>
				<td>${material.descripcion}</td>
				<td>${material.grupo_articulos}</td>
				<td>${existe}</td>
				<td id="imagen_${material.codigo_url}">
					${img}
				</td>
				<td class="text-center align-middle">
					<button onclick="eliminarImagen(${material.codigo_url})" class="btn btn-sm btn-danger" style="font-size: 13px; padding: 9px 13px;">
						<i class="fa fa-trash" style="font-size: 13px;"></i> Eliminar
					</button>
				</td>
			</tr>`;
		})
		tabla+=`</tbody></table>`
		
		$("#list_materiales").html(tabla);
		$("#n_con_imagenes").html(cont_c_img);
		$("#n_sin_imagenes").html(cont_s_img);
		
		pcj_c_img = Math.round((cont_c_img/$("#n_result").html())*100);
		pcj_n_img = Math.round((cont_s_img/$("#n_result").html())*100);
		
		$("#pcj_con_imagenes").html(pcj_c_img+"%");
		$("#pcj_sin_imagenes").html(pcj_n_img+"%");
		
		var tabla = $('#list_materiales table').DataTable({
			pageLength: 700, 
    dom: "<'top'<'col-sm-12 text-right'B>><'clear'>rt<'bottom row justify-content-between align-items-center'<'col-sm-1'><'col-sm-5 text-center'i><'col-sm-3 text-right'p>><'clear'>",
			buttons: [{
				 extend: 'excelHtml5',
				 text: 'Exportar a excel', // Cambia el texto del botón,
				 html:'<i class="fa-regular fa-file-excel"></i>&nbsp;Exportal',
            	 className: 'btn btn-outline-success', // Agrega tu clase pe,
				 filename: nombre_excel
			}],
			language: {
						info: '[ _START_ A _END_ ] De _TOTAL_ Registros',
						infoEmpty:      '0 A 0 De 0 ',
						infoFiltered:   '( Total _MAX_ )',
						zeroRecords:    'No se encontraron registros',
						paginate: {
								first:      'Prr<span>T</span>',
								last:       'Ult',
								next:       'Sig',
								previous:   'Ant'
						},
						processing:     "Procesando...",						
					}
			}
		);  // background-color: initial;
		$(".dataTables_wrapper button.buttons-html5").removeClass("btn-secondary");
		 lazyLoadInstance.update();

	}catch(e){
		console.error(e)
		   $("#list_materiales").html(`
			<div class="alert alert-danger d-flex align-items-center" role="alert">
			 <i class="fa-solid fa-triangle-exclamation"></i>
			  <div>
				Ha ocurrido un error al listar los materiales!
			  </div>
			</div>
			`);
		$("button,input").attr("disabled",false);
	}

	
}


//Eliminar Imagen
const eliminarImagen = async (codigo_url) => {
    try {
        // Datos para enviar al servidor para eliminar la imagen
        const data = {
            link: '../models/SubirImagenMaterial.php',  // El archivo PHP que se encargará de eliminar la imagen
            op: 'eliminarImagen',                       // La operación para eliminar
            codigo_url: codigo_url                      // El identificador único de la imagen a eliminar
        };

        // Deshabilitar temporalmente los botones y entradas durante el proceso
        $("button,input").attr("disabled", true);

        // Mostrar mensaje de carga en la interfaz
        $("#list_materiales").html(`
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="fa-solid fa-spinner fa-spin-pulse"></i>
                <div>
                    Eliminando imagen...
                </div>
            </div>
        `);

        // Enviar la solicitud AJAX al servidor para eliminar la imagen
        const resp = await enviarPeticion(data);

        // Verificar la respuesta del servidor
        if (resp.success) {
            // Si la eliminación es exitosa, actualizar la tabla eliminando la imagen
            $(`#imagen_${codigo_url}`).remove(); // Suponiendo que cada imagen tiene un ID con el formato "imagen_codigo_url"
            // También puedes actualizar el campo 'Tiene imagen' en la tabla si es necesario
            $(`#existe_${codigo_url}`).text('N'); // Modificar la celda correspondiente a la existencia de imagen
        } else {
            // Si ocurre un error en la eliminación, mostrar mensaje de error
            $("#list_materiales").html(`
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                        Ha ocurrido un error al eliminar la imagen.
                    </div>
                </div>
            `);
        }

    } catch (e) {
        // Manejo de errores en caso de que la solicitud falle
        console.error(e);
        $("#list_materiales").html(`
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    Ha ocurrido un error al eliminar la imagen.
                </div>
            </div>
        `);
    } finally {
        // Habilitar nuevamente los botones y entradas
        $("button,input").attr("disabled", false);
    }
};




$(function(){ 
 
	
$("#consultar").click(function(){
	consultarMaterialesImagenes();
});	
	
	$("#filtro").keyup(function(){
		dato =$.trim($(this).val())
		if(dato.length==0){
		    $("#result_materiales").html(``)
			$("#n_result").html("");
		}
	})
	
$("#actualizar").click(function(){
	
	if($("#codigo").val()==''){
	   swal("Error","Debe cargar un material","error");
		return;
	 }
	
	if(NombreFichero($("#image").val())==''){
	   swal("Error","Debe cargar una imagen","error");
		return;
	 }	

	uploadAjax();
})	
	
	
$('#InpMaterial').autocomplete({
			       source : function(request,response) {
					$.ajax({
						type: "POST",
						url: "../models/SubirImagenMaterial.php",
						dataType: "json",
						data: {
							term : request.term,
							op   : 'B_MATERIALES' 
						},
						success: function(data){//alert(data); CONSO
							console.log(data)
							response(data);
						}
					});
				},
			minLength: 3,
			search : function(){},
			open   : function(){},
			select : function(event, ui){
                $("#codigo").val(ui.item.CODIGO_MATERIAL)
                $("#descripcion").val(ui.item.DESCRIPCION)
				$("#laboratorio").val(ui.item.LAB)
                $("#img-material").attr('src', "https://app.pwmultiroma.com/web/imagenesMateriales/"+ui.item.CODIGO_MATERIAL+".png?"+Math.random()); 
 			}
});
	
	
$('#InpMaterial').keyup(function(){
	
	let material=$.trim( $(this).val() )
   
	 if(material.length==0){
		limpiar()     
	 }
})

})


function limpiar(){
    $("#InpMaterial").val('')
    $("#codigo").val('')
    $("#descripcion").val('')
	$("#laboratorio").val('')
    $("#imgPreview").attr('src', ""); 
	$("#img-material").attr('src', ""); 
	$("#img-material,#imgPreview").attr('src','../resources/images/default-placeholder.png');
	$("#n_con_imagenes").html("");
	$("#n_sin_imagenes").html("");
	$("#pcj_con_imagenes").html("");
	$("#pcj_sin_imagenes").html("");
}