<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Obteniendo token</title>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<style>
.img-fluid {
  max-width: 100%;
  height: auto;
  display: block;
  margin: auto;
}	
</style>
</head>
<body style="display: flex; align-content: center; align-items: center; justify-content: center">
	<img class="img-fluid" src="../resources/icons/gif_obteniendo_token.gif" />
<script>
	
window.onload = function() {
	
	setTimeout(function(){
	  // Tu código JavaScript aquí
	  const urlActual = window.location.href;
	  const urlParams = new URLSearchParams(urlActual.split('#')[1]);
	  const accessToken = urlParams.get('access_token');
	  token =accessToken.split(":").pop().trim();
	  window.close();		
	},2000)
			  
			  
}	
	/*
   // Supongamos que la URL de la página actual es "https://www.ejemplo.com/pagina?parametro1=valor1&parametro2=valor2"
	
// Obtener el pathname (ruta de la página)
const pathname = window.location.pathname;

// Obtener el hostname (nombre de host)
const hostname = window.location.hostname;

// Obtener el protocolo (http o https)
const protocol = window.location.protocol;

// Obtener la búsqueda (query string)
const search = window.location.search;

console.log("Pathname:", pathname);
console.log("Hostname:", hostname);
console.log("Protocolo:", protocol);
console.log("Búsqueda:", search);*/
	
</script>
</body>
</html>
