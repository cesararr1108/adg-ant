<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Proveedores estrategicos</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"  >
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<!-- 
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
-->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles">	
<link rel="stylesheet" type="text/css" href="../resources/css/Generales.css?<?php  echo(rand()); ?>" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" > 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.11/themes/default/style.min.css" />
</head>

<body>
	

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Formato csv</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table">
		   <thead>
				<th>ZONA</th>
			   	<th></th>
			</thead>
		</table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>	
	
  
<div class="container-fluid m-1" id="contenedor_general">
	<h4 class="text-center">Proveedores estrategicos</h4>  
	<ul class="nav nav-tabs" id="myTab" role="tablist">
	<li class="nav-item">
		<a class="nav-link active" data-toggle="tab" href="#crear" id="a_crear" role="tab" aria-controls="crear" aria-selected="true">Crear<i class="fa fa-plus m-1"></i></a>
	</li>
	<li class="nav-item">
		<a class="nav-link" data-toggle="tab" href="#seguimiento" role="tab" aria-controls="seguimiento" aria-selected="false">Seguimiento &nbsp;<i class="fa fa-eye m-1"></i></a>
	</li>
	</ul>
	<div class="tab-content" id="myTabContent">
		<div class="tab-pane fade show active" id="crear" role="tabpanel" aria-labelledby="home-tab">
				<div class="card p-2">
					<div class="row">
						<div class="col-xl-5 col-lg-5">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">NUEVO EVENTO DE SEGUIMIENTO</h6>   
								</div>
								<div class="card-body">
									<div class="input-group">
										<div class="d-sm-flex align-items-center justify-content-between mb-4">
											<div class="form-group mr-3">
												<label for="oficina">Oficina:</label>
												<select class="form-control" id="oficina"></select>
											</div> 
											<div class="form-group mr-3">
												<label for="descripcion_seguimiento">DESCRIPCION:</label>
												<input type="text" class="form-control" id="descripcion_seguimiento" placeholder="Escriba el nombre para este siguimiento">
 											</div> 
											<div class="form-group mr-3">
												<label for="mes">Mes:</label>
												<select class="form-control" id="mes"></select>                                        
											</div> 
											<div class="form-group mr-3">
												<label for="anio">Año:</label>
												<select class="form-control" id="anio"></select>                                        
											</div> 
											<button class="btn btn-success ml-2" id="Iniciar_creacion">
												<i class="fas fa-search"></i> CREAR
											</button> 
										</div> 
									</div>
								</div>
							</div> 
						</div>
						<div class="col-xl-7 col-lg-7">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">LABORATORIOS PARA SEGUIMIENTO</h6>
								</div>
								<div class="card-body">
									<div class="input-group">
										<div class="d-sm-flex align-items-center justify-content-between mb-4">
											<div class="form-group mr-3">
												<label for="oficina_select">Oficina:</label>
												<select class="form-control" id="oficina_select"></select>
											</div> 
											<div class="form-group mr-3">
												<label for="mes_select">Mes:</label>
												<select class="form-control" id="mes_select"></select>                                        
											</div> 
											<div class="form-group mr-3">
												<label for="anio_select">Año:</label>
												<select class="form-control" id="anio_select"></select>                                        
											</div> 
											<div class="form-group mr-3">
												<label for="select_seguimiento">Seguimiento:</label>
												<select class="form-control" id="select_seguimiento"></select>                                        
											</div>  
										</div>
										<div class="d-sm-flex align-items-center justify-content-between mb-4">  
											<div class="form-group mr-3">
												<label for="buscar_grupo_padre">Grupo padre:</label>
												<input type="text" class="form-control" id="buscar_grupo_padre" placeholder="Escriba la linea padre">
												<input type="hidden"  id="grupo_padre" >
												<div id="proveedorList"></div>
											</div> 
											<div class="form-group mr-3">
												<label for="buscar_grupo_hijo">Grupo hijo:</label>
												<input type="text" class="form-control" id="buscar_grupo_hijo" placeholder="Escriba las lineas hijas">
												<input type="hidden"  id="grupo_hijo" >
											</div>    
											<button class="btn btn-success ml-4" id="Agregar_laboratorio">
												<i class="fas fa-plus"></i> Agregar
											</button>
										</div> 	
									</div>
								</div>
							</div> 
						</div> 
						<div class="col-xl-12 col-lg-12">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">LABORATORIOS EN SEGUIMIENTO</h6>   
								</div>
								<div class="card-body">
									<div class="input-group">
										<div id="Listado_de_laboratorios" class="d-sm-flex align-items-center justify-content-between mb-4">
										</div>
										<div id="contenedorDeListado" class="d-sm-flex align-items-center justify-content-between mb-4">
										</div> 
									</div>
								</div>
							</div> 
						</div>
						
						<div class="col-xl-12 col-lg-12">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">CARGAR PRESUPUESTOS POR CSV</h6>
								</div>
								<div class="card-body">
									<div class="input-group">
										<div class="d-sm-flex align-items-center justify-content-between mb-4">  
											<div class="form-group mr-3">
												<label for="archivo">Csv:</label> 
												<input type="file" class="form-control"  id="archivo" > 
											</div>  
											<button class="btn btn-success ml-4" id="Agregar_presupuestos">
												<i class="fas fa-plus"></i> Subir
											</button>  
											<button class="btn btn-success ml-4" id="Crear_plantilla_csv">
												<i class="fas fa-plus"></i> PLANTILLA
											</button>
 										</div> 	
									</div>
								</div>
							</div> 
						</div>
						<div class="col-xl-12 col-lg-12">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">ZONAS EN SEGUIMIENTO</h6>   
								</div>
								<div class="card-body">
									<div class="input-group">
										<div id="Listado_de_zonas" class="d-sm-flex align-items-center justify-content-between mb-4">
										</div>
										<div  class="d-sm-flex align-items-center justify-content-between mb-4">
										<table id="tablaPresupuestos" class="table table-bordered">
 										</table>
										</div> 
									</div>
								</div>
							</div> 
						</div>
					</div>   
				</div>
			</div> 
		<div class="tab-pane fade 	" id="seguimiento" role="tabpanel" aria-labelledby="home-tab" bis_skin_checked="1">
				<div class="card p-2">
					<div class="row">
						<div class="col-xl-5 col-lg-5">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">INFORME DE SEGUIMIENTO</h6>   
								</div>
								<div class="card-body">
									<div class="input-group">
										<div class="d-sm-flex align-items-center justify-content-between mb-4">
											<div class="form-group mr-3">
												<label for="oficina_seguimiento">Oficina:</label>
												<select class="form-control" id="oficina_seguimiento"></select>
											</div>  
											<div class="form-group mr-3">
												<label for="mes_seguimiento">Mes:</label>
												<select class="form-control" id="mes_seguimiento"></select>                                        
											</div> 
											<div class="form-group mr-3">
												<label for="anio_seguimiento">Año:</label>
												<select class="form-control" id="anio_seguimiento"></select>                                        
											</div> 
											<div class="form-group mr-3">
												<label for="select_seguimiento_b">Seguimiento:</label>
												<select class="form-control" id="select_seguimiento_b"></select>                                        
											</div> 
											<button class="btn btn-success ml-2" id="Buscar_seguimiento">
												<i class="fas fa-search"></i> BUSCAR
											</button> 
										</div> 
									</div>
								</div>
							</div> 
						</div>
						
						<div class="col-xl-12 col-lg-12">
							<div class="card shadow mb-4">
								<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
									<h6 class="m-0 font-weight-bold text-primary">SEGUIMIENTO</h6>   
								</div>
								<div class="card-body">
									<div class="input-group">
										<div id="Informe_seguimiento" class="d-sm-flex align-items-center justify-content-between mb-4">
										</div> 
									</div>
								</div>
							</div> 
						</div>
						 
						 
					</div>   
				</div>
			</div> 
	</div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" ></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
 <!-- Agrega esto en el encabezado de tu HTML -->
 
<script src="https://cdnjs.cloudflare.com/ajax/libs/accounting/0.4.1/accounting.min.js"></script>

<script type="text/javascript" src="../controllers/ProveedoresEstrategicos.js?<?php  echo(rand()); ?>"></script>	
</body>
</html>