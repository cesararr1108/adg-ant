<?php
include('../models/funciones.php');
session_start();
Redireccionar();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>24 Cuadros en una Fila</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container-FLUID px-4">
  <div class="row gx-2">
      <!-- Generar 24 cuadros -->
      <div class="col-1">
        <div class="p-4 border bg-light text-center">
		<h5>CNMON01</h5>
		<h7>MONTERIA</h7> 
		<h7>ESTADO:EMPAQUE</h7> 
		<h7>EMPACA:JULIOC</h7>  
		</div>
      </div>      

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
