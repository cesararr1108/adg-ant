<?php 
 include('../models/funciones.php');
 
 session_start();
 Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Rutas Productivas</title>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC2DL5_o_BiWNFiirPRClCYr705Aj0e6aE"></script>
<!--<script type="text/javascript" src="../controllers/RutasProductivas.js?<?php  echo(rand()); ?>"></script>-->
<script>
window.onload = function() {
function initialize() {
 
var latlng = new google.maps.LatLng(4.570868,-74.2973328);
var mapOptions = {
zoom: 8,
center: latlng,
mapTypeId: google.maps.MapTypeId.ROADMAP,
}
var map = new google.maps.Map(document.getElementById('mapa'), mapOptions);
setMarkers(map, marcadores);

}
 
var marcadores = [
['A',6.261422,-75.580556,'A'],
['B',6.422605,-76.017808,'B'],
['C',6.261422,-75.580556,'C'],
['D',6.261422,-75.580556,'D'],
['E',6.261422,-75.580556,'E'],
];
 
var infowindow;
function setMarkers(map, marcadores) {
 
for (var i = 0; i < marcadores.length; i++) {
var myLatLng = new google.maps.LatLng(marcadores[i][1], marcadores[i][2]);
var marker = new google.maps.Marker({
position: myLatLng,
map: map,
title: marcadores[i][0],
});
(function(i, marker) {
google.maps.event.addListener(marker,'click',function() {
if (!infowindow) {
infowindow = new google.maps.InfoWindow();
}
infowindow.setContent(marcadores[i][3]);
infowindow.open(map, marker);
});
})(i, marker);
}
};
initialize();
}
</script>
</head> 
<body>

<div id="mapa"  style="width:800px; height:800px; background-color:#F77577;"></div>
</body>
</html>
