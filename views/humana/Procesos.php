<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8" >

	<!--CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles">	
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link rel="stylesheet" type="text/css" href="../../resources/css/Generales.css?<?php  echo(rand()); ?>" />

<style>
.swal2-popup {
  font-size: 1.2rem !important;
}	
	html{
		font-size: 0.8rem !important;
	}

select option.resaltada {

margin: 40px;
background: #FF6773;
color: #fff;
text-shadow: 0 1px 0 rgba(0, 0, 0, 0.4);

}
	
.list-group-item:hover {
		background-color: #45AABF;
		transition: all 0.3s ease-out;
		cursor: pointer;
}

	.form-control:hover,.form-control:focus{
		transition: all 0.9s ease-out;
	}

	
 /*
	body,.card{
		background-color: #e8e8e8
	}
	input{
		
		border: 1px solid #e8e8e8;
	}
	button{
		
		color: #424242;
		padding: 0.7em 1.1em;
		font-size: 14px;
		border-radius: 0.5em;
		background: #e8e8e8;
		border:0.6px solid #e8e8e8;
		transform: all 0.3s;
		box-shadow: 6px 6px 8px #c5c5c5,
			.6px -6px 12px #fff;
	}
	
	button:hover{
		box-shadow:  -6px -6px 8px #c5c5c5,
			6px 6px 12px #fff;
	}
	label{
		font-weight: 100;
		font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", "DejaVu Sans", Verdana, "sans-serif";
		color: #585858
	}
*/
		label{
		font-weight: 100;
		font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", "DejaVu Sans", Verdana, "sans-serif";
		color: #585858
	}
	
	
</style>
	
	
	
 <!--  FIN CSS -->	
	
<!-- JS -->
<!-- CSS only -->

<script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../../controllers/humana/Procesos.js?<?php  echo(rand()); ?>"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<title>Procesos</title>
</head>
<body>
<input type="hidden" id="UsrId"  value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>
	
	<div class="alert alert-info text-center"><b> 1012-CREACION Y EDICION DE PROCESOS</b></div>
<!-- Tabs navs -->
<ul class="nav nav-tabs">
  <li class="active"><a data-toggle="tab" href="#creacion" ><i class="glyphicon glyphicon-plus"></i> Creación/Edición&nbsp;</a></li>
  <li><a data-toggle="tab" href="#asignacion"><i class="glyphicon glyphicon-resize-small"></i> Usuarios por procesos &nbsp;</a></li>
  </a></li>
</ul>
	
	<div class="tab-content">
  		<div id="creacion" class="tab-pane fade in active">
			
			<div class="card p-1" style="width: 100%;">
			  <div class="card-body">
					
			
				  <div class="form-group">
					<label for="cargo">Nombre del proceso</label>
					<input type="search" class="form-control" autocomplete="off"  id="proceso" aria-describedby="Proceso" >
					<input type="hidden" id="id" readonly>
				  </div>
				  <button  class="btn btn-success" id="guardar">  <i class="glyphicon glyphicon-save"></i>Guardar</button>
			
				  
			  </div>
			
				<h4 class="text-center"> <i class="	glyphicon glyphicon-list"></i> Procesos creados</h4>
				<hr>
				
				<div id="result"></div>
			</div>			
			
		</div>
		
		<div id="asignacion" class="tab-pane fade in">
			
			<div class="card p-1" style="width: 100%;">
			  <div class="card-body p-2">
			
				  <div class="form-group">
					  
					  <div class="row">
						  	
						  <div class="col-12">
						  	  <lable class="p-1"><i class="glyphicon glyphicon-list p-1"></i> Pocesos</lable>
							  <select class="form-control m-2" id="list_procesos"></select>
							  
						  </div>
					  
					  </div>					  
					  
					  <div class="row">
						  
						   <div class="col-12">
							  <label class="p-1"><i class="glyphicon glyphicon-user p-1"></i>Usuario</label>
							  <input type="text" class="form-control m-2 autompletable" placeholder="Descripcion" id="busqueda" aria-describedby="Busqueda" > 
						   </div>
					 						  
					 </div>
					  <div class="row">
					  	<div class="col-12">
						   <button class="btn  btn-success m-2"><i class="glyphicon glyphicon-send"></i> Guardar</button>  
						</div>
					  </div>
					  <div class="row">
					  	
						  <div class="col-12" >
							  
							    <h4 class="text-center p-2">Usuarios asignados</h4> 
									
								
									  <input type="text" id="filtro"  class="form-control rounded" placeholder="Filtro" aria-label="Search" aria-describedby="search-addon" />
								
									<br>
							  	<div  id="result_user" class="list-group"   ></div>
						
					  </div>

				  </div>

			  </div>
			</div>			
			
		</div>
	</div>
</div>
	
</body>
</html>
