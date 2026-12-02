
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Equipos de tecnologia</title>
	<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
	
<link type="text/css" rel="stylesheet" href="../../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../../resources/select2/css/select2.css" >	

</head>
<style>
	.nav-item a i{
		padding: 3px;
		margin: 3px;
	}	
	.form-group button{
		margin-left: 5px;
	}


</style>
<body>
	<input type="hidden" id="oficina_session" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
	<div class="text-center"><h4>CREACIÓN/MODIFICACIÓN/ELIMINACIÓN DE MARCAS TECNOLOGICAS</h4></div>
	<div class="container p-3 " style="margin: 0 auto;">

		<ul class="nav nav-tabs" id="myTab" role="tablist">
		  <li class="nav-item">
			<a class="nav-link active" id="creacion-tab" data-toggle="tab" href="#creacion" role="tab" aria-controls="creacion" aria-selected="true"><i class="fa fa-pencil-square" aria-hidden="true"></i>Registro/Actualizacion</a>
		  </li>
		  <li class="nav-item">
			<a class="nav-link " id="busqueda-tab" data-toggle="tab" href="#busqueda" role="tab" aria-controls="busqueda" aria-selected="false"><i class="fa fa-list" aria-hidden="true"></i>Marcas</a>
		  </li>
		  <li class="nav-item">
			<a class="nav-link " id="busqueda-tab" data-toggle="tab" href="#tipo" role="tab" aria-controls="busqueda" aria-selected="false"><i class="fa fa-desktop" aria-hidden="true"></i>Tipos</a>
		  </li>
		</ul>
		<div class="tab-content" id="myTabContent">
		<div class="tab-pane fade show active" id="creacion" role="tabpanel" aria-labelledby="home-tab">
		<br>
			  	
	<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                <div class="card-body">
                   <div>
					   		
                            <input type="hidden" readonly id="oculto" value="0" class="form-control">
                            <div class="form-group">
                            <label for="marcas">Llene el campo requerido:</label>
								<select class="form-control" id="tipos_equipos">
									<option value="0">--Selecione--</option>
									<option value="1" >Tipos</option>
									<option value="2" >Marcas</option>
								</select>
							<br>
							<br>
							<div id="prueba2">
								<input type="hidden" value="">
							</div>
                            <input type="text" class="form-control p-2"  id="cajatxt" name="cajatxt" placeholder="">
                            </div>
                            <br/>
                        <div>
							
                            <button  class="btn btn-success" id="btn_registrar">
								<span class="fa fa-bookmark" aria-hidden="true"></span>
								Guardar
							</button>
							<!--
							<button  class="btn btn-danger" id="btn_limpiar">
								<span class="fa fa-file" aria-hidden="true"></span>
								Limpiar
							</button>
							-->
                        </div>
					   
					   
                    </div>
                </div>
                   <br/>
                    <br />

                </div>
            </div>
            
        </div>
        
    </div>
</div>
			
 		</div>
		<div class="tab-pane fade" id="busqueda" role="tabpanel" aria-labelledby="profile-tab">
			<br>
			
                        <table class="table table-striped table-sm table-hover" id="table_1">
                            <thead>
                                <tr>
                                    <th>Marcas</th>
                                    <th colspan="2" >ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                   
                      
		 </div>
		<div class="tab-pane fade" id="tipo" role="tabpanel" aria-labelledby="profile-tab">
			<br>
			
                        <table class="table table-striped table-sm table-hover" id="table_tipos">
                            <thead>
                                <tr>
                                    <th>Tipos</th>
                                    <th colspan="2" >ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                   
                      
		 </div>
		 
		
		</div>

	</div>

	
	

<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
<script  src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>	
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>
<script src="../../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../../Documents/adg/resources/select2/js/select2.full.min.js"></script>
<script src="../../lib/js/funciones.js?<?php echo rand(); ?>"></script>
<script src="../../controllers/sys/sys_marcas.js?<?php  echo  rand(); ?>"></script>
</body>
</html>
