<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles">
<title>Presupuesto Canal Web</title>
</head>
<style>
html{
	font-size: 0.8em;
}
	.field_input{
		border: none;
		width: 100%;
		padding: 5px;
		outline: none;
	}
/*
.oficinas {
    position: sticky;
    top: 0;
}*/
</style>
<body>
<input type="hidden" id="anio_actual" value="<?php echo  (int)date("Y"); ?>"
<div class="container-fluid p-1">
	
	<div class="alert alert-info text-center"><h4><i class="fa-solid fa-file-invoice-dollar m-2"></i>PRESUPUESTO DE CANAL WEB</h4></div>
	<hr>
	  <div class="row align-items-center border-dark" >
		<div class="col-md-3 " style="display: none">
		  <label class="col-form-label p-1" for="oficina"><b>Oficina</b></label>
		  <div class="input-group">
			<div class="input-group-prepend">
			  <div class="input-group-text"><i class="fa fa-globe"></i></div>
			</div>
			  <select class="form-control" id="oficina">
			    
			  </select>
		  </div>
		</div>
		<div class="col-md-3 ">
		  <label class="col-form-label" for="anio"><b>Año</b></label>
		  <div class="input-group">
			<div class="input-group-prepend">
			  <div class="input-group-text"><i class="fa-regular fa-calendar-days"></i></div>
			</div>
			  <select class="form-control" id="anio">
			    
			  </select>
		  </div>
		</div>
		<div class="col-md-3" style="display: none">
		  <label class="col-form-label" for="mes"><b>Mes</b></label>
		  <div class="input-group">
			<div class="input-group-prepend">
			  <div class="input-group-text"><i class="fa-regular fa-calendar-days"></i></div>
			</div>
			  <select class="form-control" id="mes">
			    
			  </select>
		  </div>
		</div>
		<div class="col-md-3 ">
			<label class="col-form-label" for="mes"><b>&nbsp;</b></label>
			 <div class="input-group">
			<div class="input-group-prepend">
			  <div class="input-group-text"></div>
			</div>
		  		
		     	<button  class="btn btn-info m-1" id="consultar" style="display: none"><i class="fa fa-search m-1"></i>Consultar</button>
				 
				 
				 <!-- GUARAR-->
			 	<button  class="btn btn-warning m-1" 
						id="guardar" 
						disabled>
							<i class="fa-solid fa-pencil  m-1"></i>
					Editar</button>
				 
				  <!-- UNLOCK LOCK-->
				 <button class="btn btn-danger m-1" 
						 id="editar">
					 <i class="fa-solid fa-lock m-1"></i>
				 </button>	
				 
			</div>

		</div>
	  </div>
	<hr>
	<div id="result"></div>
</div>
	
<script
  		src="https://code.jquery.com/jquery-3.6.1.js"
  		integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
  		crossorigin="anonymous"></script>	
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" 
		integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script src="../controllers/PresupuestoCw.js?<?php echo rand(); ?>"></script>

</body>
	