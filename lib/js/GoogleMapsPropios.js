var map,
   currentPositionMarker,
   mapCenter = new google.maps.LatLng(40.700683, -73.925972),
   map;

 function initializeMap()
{
   map =  new google.maps.Map(document.getElementById('map_canvas'), {
	  zoom: 19,
	  center: mapCenter,
	  mapTypeId: google.maps.MapTypeId.ROADMAP
	});
}

function locError(error) {
   // the current position could not be located
   alert("No se ha podido obtener la ubicacion actual de tu dispositivo. Por favor revisa los permisos, y configuracion del GPS!" + JSON.stringify(error));
}

function setCurrentPosition(pos) {
   currentPositionMarker = new google.maps.Marker({
	   map: map,
	   position: new google.maps.LatLng(
		   pos.coords.latitude,
		   pos.coords.longitude
	   ),
	   title: "Posición Actual"
   });
   map.panTo(new google.maps.LatLng(
		   pos.coords.latitude,
		   pos.coords.longitude
	   ));
}

function displayAndWatch(position) {
   // set current position
   setCurrentPosition(position);
   // watch position
   watchCurrentPosition();
}

function watchCurrentPosition() {
   var positionTimer = navigator.geolocation.watchPosition(
			function (position) {
			setMarkerPosition(
			   currentPositionMarker,
			   position
			);
			},function(objPositionError){
			switch (objPositionError.code){
				case objPositionError.PERMISSION_DENIED:
					$("#txt").val("No se ha permitido el acceso a la posición del usuario.");
				break;
				case objPositionError.POSITION_UNAVAILABLE:
					$("#txt").val("No se ha podido acceder a la información de su posición.");
				break;
				case objPositionError.TIMEOUT:
					$("#txt").val("El servicio ha tardado demasiado tiempo en responder.");
				break;
				default:
					$("#txt").val( "Error desconocido.");
			 }
			}, {
			  enableHighAccuracy: false,
			  timeout: 15000,
			  maximumAge: 30000
			}
	 );
}

function setMarkerPosition(marker, position) {
	console.log(position.coords)
  $("#lat").val(position.coords.latitude);
  $("#lng").val(position.coords.longitude);
  $("#txt").val("Servicio Exitoso.");
   marker.setPosition(
	   new google.maps.LatLng(
		   position.coords.latitude,
		   position.coords.longitude)
   );
}

 function initLocationProcedure() {
    initializeMap();
   if (navigator.geolocation) {
	   navigator.geolocation.getCurrentPosition(displayAndWatch, locError);
   } else {
	   alert("Tu navegador no soporta la API de Geolocalización.");
   }
}


//Funcion para marcar 2 puntos en el mapa
function initMapMarker(id_mapa,lat1,lng1,lat2,lng2) {
	 // Creamos un objeto mapa y especificamos el elemento DOM donde se va a mostrar.
	 var map = new google.maps.Map(document.getElementById(id_mapa), {
	 center: {
		  lat: parseFloat(lat1), 
		  lng: parseFloat(lng1)
	 },
	 scrollwheel: false,
	 zoom: 13,
	 zoomControl: true,
	 rotateControl : false,
	 mapTypeControl: true,
	 streetViewControl: false,
	 });
	 // Creamos dos marcadores.
	 var marker1 = new google.maps.Marker({
	 position: {
		  lat: parseFloat(lat1), 
		  lng: parseFloat(lng1)
      },
	  icon: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
	  title:'Posición de cliente',
	  draggable: false
	 });
	 // a este marcador le añadimos un icono personalizado
	 var marker2 = new google.maps.Marker({
	 position: {
	   lat: parseFloat(lat2), 
	   lng: parseFloat(lng2)
	 },
	 title:'Posición de visita',
	 icon: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
	 draggable: false
	 });
	// Le asignamos el mapa a los marcadores.
	 marker1.setMap(map);
	 marker2.setMap(map);
}

          