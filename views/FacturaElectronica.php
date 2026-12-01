<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Envio de factura electronica</title>
<link rel="stylesheet" href="../lib/js/themes/ui-green/jquery.ui.all.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet"  href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles"/>
<style>
	html{
		font-size: 0.8rem
	}
	label{
		padding: 7px
	}
.texto-recortado {
  white-space: nowrap; /* Evita el salto de línea */
  overflow: hidden; /* Oculta el contenido que desborda */
  text-overflow: ellipsis; /* Agrega puntos suspensivos al final */
  width: 200px; /* Ancho deseado para el contenedor del texto */
}
</style>
</head>

<body>
<div class="container">
  <div class="">
	 <h4 class="text-center">Envio de facturas electronicas</h4>
	  <br>
  </div>
 <!-- <div class=" row">
    <div class=" col-6">
      <label for="token_empresa">Token empresa</label>
      <input type="text" readonly class="form-control" id="token_empresa" disabled >
    </div>
    <div class="col-6">
      <label for="token_password">Token password</label>
      <input type="text" class="form-control" id="token_password" disabled >
    </div>
  </div>-->
  <div class="row">
	  <div class="form-group col-6">
		  <label for="idor_id">Enviar</label>
		  <select class="form-control" id="idor_id">
		  	<option value="4">Facturas de ventas</option>
			<option value="5">Devoluciones en ventas</option>
			<option value="16">Notas credito</option>
		  </select>
	  </div>
	  <div class="form-group col-6">
		<label for="tipo_doc">Tipo doc</label>
		<select class="form-control" id="tipo_doc" ></select>
	  </div>
  </div>
  <div class="row">
	  <div class="form-group col-6">
	     <label for="numero">Numero</label>
    	 <input type="text" class="form-control" id="numero">
	  </div>
      <div class="form-group col-6">

       <label>Estado</label> 
		<select class="form-control" id="estados">
			<option value="">Todas</option>
			<option value="E" >Enviadas</option>
			<option value="P" >Pendientes</option>
		</select>
	  </div>
  </div>

  <div class="row">
    <div class="form-group col-6">
      <label for="fecha_inicial">Fecha inicial</label>
      <input type="text" class="form-control" id="fecha_inicial" readonly>
    </div>
    <div class="form-group col-6">
      <label for="fecha_final">Fecha final</label>
      <input type="text" class="form-control" id="fecha_final" readonly>      
    </div>
  </div>
  <div class="row">
    <div class="col-6">

    </div>
	 <div class="col-6"></div>
  </div>
  <button type="submit" class="btn btn-success mt-3" id="consultar"><i class="fa fa-search m-1"></i>Consultar</button>
  <br>
  <div id="result" class="m-2"></div>
</div>
<script src="../lib/js/jquery.js" type="text/javascript"></script>
<script src="../lib/js/ui/jquery-ui.custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script src="../controllers/js/FacturaElectronica.js?<?php  echo  rand(); ?>"></script>
</body>
</html>
