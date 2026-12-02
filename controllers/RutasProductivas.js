function ObtenerCoordenadas(){
	if (navigator.geolocation){
		navigator.geolocation.getCurrentPosition(function(objPosition){
			var lon = objPosition.coords.longitude;
			var lat = objPosition.coords.latitude;
            $("#geolocation-test").html("<p><strong>Latitud:</strong> " + lat + "</p><p><strong>Longitud:</strong> " + lon + "</p>")	;
           mostrarCoordenada(lat,lon) 
		}, function(objPositionError){
			switch (objPositionError.code){
				case objPositionError.PERMISSION_DENIED:
					$("#geolocation-test").html("No se ha permitido el acceso a la posición del usuario.");
				break;
				case objPositionError.POSITION_UNAVAILABLE:
					$("#geolocation-test").html("No se ha podido acceder a la información de su posición.");
				break;
				case objPositionError.TIMEOUT:
					$("#geolocation-test").html("El servicio ha tardado demasiado tiempo en responder.");
				break;
				default:
					$("#geolocation-test").html("Error desconocido.");
			}
		}, {
			maximumAge: 75000,
			timeout: 15000
	 });
	}else{
		$("#geolocation-test").html("Su navegador no soporta la API de geolocalización.");
	}
}
function mostrarCoordenada(latitud,longitud) {
        var direccion = latitud + "," + longitud;
        var mapa = '<iframe width="600" height="600" frameborder="0" style="border:0"src="https://www.google.com/maps/embed/v1/place?q='+direccion+'&key=AIzaSyC2DL5_o_BiWNFiirPRClCYr705Aj0e6aE&zoom=19" allowfullscreen></iframe>';
        $("#dato").html(mapa);    
    }