<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<title>Comparativo indicadores Cartera</title>
</head>
<style>
	html{
		font-size: 0.8em;
	}
</style>
<body>
	
<div class="container-fluid m-2">
	
<div class="card">
  <div class="card-header text-center">
    <h4>Comparativo de indicadores de cartera</h4> 
  </div>
  <div class="card-body">
    <h5 class="card-title">Filtros de búsqueda<hr></h5>
		  <div class="row">
			 <div class="col-4 col-sm-12 col-md-4 ">
				<label for="org" class="form-label">Oficinas</label>
				<select class="form-control m-2" id="oficinas" required>
				  
				</select>
				<div class="invalid-feedback">
				  Por favor seleccionar la organización.
				</div>
			  </div>
			  <div class="col-4 col-sm-12 col-md-4">
				  <label for="org" class="form-label">Año</label>
				  <select class="form-control m-2" id="ano" >
				  </select>
			  </div>
			  <div class="col-4 col-sm-12 col-md-4">
				  <label for="org" class="form-label">Mes</label>
				  <select class="form-control m-2" id="mes" >
					  <option value="1">Enero</option>
					  <option value="2">Febrero</option>
					  <option value="3">Marzo</option>
					  <option value="4">Abril</option>
					  <option value="5">Mayo</option>
					  <option value="6">Junio</option>
					  <option value="7">Julio</option>
					  <option value="8">Agosto</option>
					  <option value="9">Septiembre</option>
					  <option value="10">Octubre</option>
					  <option value="11">Noviembre</option>
					  <option value="10">Diciembre</option>
				  </select>
			  </div> 
			  
	      </div>
	
	  	<div class="row">
		  <div class="col-12">
			<label for="org" class="form-label">&nbsp;</label>
			<button class="btn btn-info text-white" id="consultar" ><i class="fa fa-search p-1"></i>Consultar</button>
			<button class="btn btn-success text-white" id="exportar" ><i class="fa fa-file-excel p-1" aria-hidden="true"></i>Exportar</button>
		  </div>  
	    </div>
  </div>

</div>

<div class="card" id="contenedor">

	<div class="container">
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3 "><b>DATOS GENERALES</b></div></div>
		</div>
		<div class="row">
			<div id="div_1000" class="col-lg-6"></div>
			<div id="div_2000" class="col-lg-6"></div>
		</div>
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3 "><b>CUMPLIMIENTOS DE CARTERA</b></div></div>
		</div>
		<div class="row">
			<div class="col-lg-6" id="div_cumplimientos_1000"></div>
			<div class="col-lg-6" id="div_cumplimientos_2000"></div>
		</div>	
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3"><b>INDICADOR DE PARTICIPACIÓN DE CARTERA</b></div></div>
		</div>
		<div class="row">
			<div class="col-lg-6" id="div_participacion_1000"></div>
			<div class="col-lg-6" id="div_participacion_2000"></div>
		</div>
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3"><b>CLIENTES Y VENCIMIENTOS</b></div></div>
		</div>
		<div class="row">
			<div class="col-lg-6" id="div_vencimientos_1000"></div>
			<div class="col-lg-6" id="div_vencimientos_2000"></div>
		</div>

		<div class="row">
			<div class="col-lg-12"><div class="alert bg-light mt-3 "><b>INDICADOR DE CUPOS DE CREDITO</b></div></div>
		</div>
		<div class="row">
			<div class="col-lg-6" id="div_cupos_1000"></div>
			<div class="col-lg-6" id="div_cupos_2000"></div>
		</div>
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3 "><b>INDICADOR DE VISITAS</b></div></div>
		</div>
		<div class="row">
			<div class="col-lg-6" id="div_visitas_1000"></div>
			<div class="col-lg-6" id="div_visitas_2000"></div>
		</div>
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3 "><b>CLIENTES NUEVOS</b></div></div>
		</div>
		<div class="row">
		    <div class="col-lg-6" id="div_clientes_1000"></div>
			<div class="col-lg-6" id="div_clientes_2000"></div>
		</div>
		<div class="row">
			<div class="col-12"><div class="alert bg-light mt-3 "><b>JURIDICA</b></div></div>
		</div>
		<div class="row">
			<div class="col-6" id="div_juridica_1000"></div>
			<div class="col-6" id="div_juridica_2000"></div>
		</div>
		
	</div>
</div>
<script
  src="https://code.jquery.com/jquery-3.6.1.js"
  integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI="
  crossorigin="anonymous"></script>	
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php echo rand(); ?>"></script>
<script src="../controllers/comparativoIndCartera2.js?<?php echo rand(); ?>"></script>
</body>
</html>
