$(function(){
//alert();
ListarModulos();
buscarModulos();
})
function ListarModulos(){
	$.ajax({
		type    : "POST",
		encoding: "UTF-8",
		url     : "../models/VideosInstructivos.php",
		async   : false,
		dataType: "json",
		error   : function(OBJ, ERROR, JQERROR){
		},
		beforeSend : function(){
		},
		data: {
			op  : "S_MODULOS"
		},
		success: function(data){
			 var datos = '';
			 var div   = '';
			 for(var i=0; i<=data.length-1; i++){
				if(
				   data[i].numero != '0103' && 
				   data[i].numero != '0105' && 
				   data[i].numero != '0113' &&
				   data[i].numero != '0114' &&
				   data[i].numero != '0116' &&
				   data[i].numero != '0118' &&
				   data[i].numero != '0207' &&
				   data[i].numero != '0209' &&
				   data[i].numero != '0511' &&
				   data[i].numero != '0512' &&
				   data[i].numero != '0408' &&
				   data[i].numero != '0302' &&
				   data[i].numero != '0628' &&
				   data[i].numero != '0627' &&
				   data[i].numero != '0615'
				){
				if(div!=data[i].grupo){
					// Aquí agregamos la barra de búsqueda debajo del nuevo grupo
					/*/*datos += '<div class="col-md-12">' +
							   '<input type="text" class="form-control mb-3" placeholder="Filtro de búsqueda" >' +
							 '</div>';*/
				  datos+='<div class="col-md-12">'+
							 '<div class="alert alert-info" role="alert">'+
							    data[i].nombre_grupo+' - '+data[i].grupo+								  
							 '</div>'+
						 '</div>';
				}
				div = data[i].grupo;
			   	datos += '<div class="col-md-3">'+
				           '<div class="thumbnail">'+
								'<video poster="../resources/icons_modulos/'+data[i].grupo+'/'+data[i].numero+'.png"  width="300px" height="200px" controls  muted>'+
									'<source src="../../videos_adg/'+data[i].numero+'.mp4" type="video/mp4">'+
									'Su navegador no puede reproducir este formato de video'+
								'</video>'+
								'<div class="caption">'+
								  '<h5><b>'+(data[i].numero+' - '+data[i].titulo).substr(0,28)+'</b></h5>'+
								  '<p style="font-size:8px;">'+(data[i].descripcion).substr(0,40)+'</p>'+
								'</div>'+
						   '</div>'+
						  '</div>';
				}
			 }
			 $("#DvVideos").html('<div class="row">' + datos + '</div>');
		}
	}).fail(function(data){
	   console.error(data);
	});
}

function buscarModulos () {
    var filtro = $("#busqueda").val().trim(); // Captura el valor del input y elimina los espacios

    if (filtro.length > 0) { // Solo realiza la búsqueda si hay algo que buscar
        $.ajax({
            type    : "POST",
            encoding: "UTF-8",
            url     : "../models/VideosInstructivos.php",
            async   : false,
            dataType: "json",
            data: {
                op  : "BUSCAR_MODULOS",
                busqueda: filtro
            },
            success: function(data) {
                // Aquí puedes manejar la respuesta y actualizar tu HTML con los resultados
                console.log(data); // Esto imprime los resultados en la consola para depuración

                // Ahora puedes construir el HTML para mostrar los resultados en tu página
                let html = '';
                data.forEach(function(modulo) {
                    html += `<div class="col-md-3">
                                <div class="thumbnail">
                                    <video poster="../resources/icons_modulos/${modulo.grupo}/${modulo.numero}.png" width="300px" height="200px" controls muted>
                                        <source src="../../videos_adg/${modulo.numero}.mp4" type="video/mp4">
                                        Su navegador no puede reproducir este formato de video
                                    </video>
                                    <div class="caption">
                                        <h5><b>${(modulo.numero + ' - ' + modulo.titulo).substr(0, 28)}</b></h5>
                                        <p style="font-size:8px;">${modulo.descripcion.substr(0, 40)}</p>
                                    </div>
                                </div>
                            </div>`;
                });
                
                // Actualizar el contenido HTML con los resultados filtrados
                //$('#DvVideos').html(html);
				$("#DvVideos").html('<div class="row">' + html + '</div>');
            }
        }).fail(function(data){
            console.error(data); // Mostrar el error si falla
        });
    } else {
        // Si el campo está vacío, podrías limpiar los resultados
        //$('#DvVideos').html(''); // Limpia los resultados cuando no hay texto
    }
}






