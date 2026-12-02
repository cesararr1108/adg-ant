
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Videos Capacitaciones</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >	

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
	<div class="text-center" style="margin-top: 20px"><h4>VIDEOS CAPACITACIONES SISTEMAS</h4></div>
	<div class="container p-3 " style="margin: 0 auto;">

		<br>
			  	
        <div class="col-md-12" style="padding-top:20px">
            <div class="card">
              
                <div class="card-body">
  					<h3 class="text-primary">Capacitaciones Dpto. Sistemas</h3>
					<hr style="border-top:1px dotted #ccc;"/>
					<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#form_modal"><span class="glyphicon glyphicon-plus"></span> Agregar Video</button>
					<br /><br />
					<hr style="border-top:3px solid #ccc;"/>
					<?php
					
						require "../models/funciones.php";
						conectar();
						
						$listar = "SELECT nombre_video,location FROM T_VIDEOS_CAP";
						$list = mssql_query($listar);
						
						$datos=array();
						while($fetch = mssql_fetch_array($list)){
						
					?>
				
					<div class="col-md-12">
						<div class="col-md-4" style="word-wrap:break-word;">
							<br />
							<h4>Nombre del Video</h4>
							<h5 class="text-primary"><?php echo $fetch['nombre_video']?></h5>
						</div>
						<div class="col-md-8">
							<video width="100%" height="240" controls>
								<source src="<?php echo $fetch['../models/videosCapa/']?>">
							</video>
						</div>
						<br style="clear:both;"/>
						<hr style="border-top:1px groovy #000;"/>
					</div>
						<?php
								
							}
						?>
					
        		</div>

 			</div>
		</div>
		
		<div class="modal fade" id="form_modal" aria-hidden="true">
		<div class="modal-dialog">
			<form action="../models/videosCapacitaciones.php" method="POST" enctype="multipart/form-data">
				<div class="modal-content">
					<div class="modal-body">
						<div class="col-md-3"></div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Archivo de Video</label>
								<input type="file" name="video" class="form-control-file"/>
							</div>
						</div>
					</div>
					<div style="clear:both;"></div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Cerrar</button>
						<button name="save" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Guardar</button>
					</div>
				</div>
			</form>
		</div>
	</div>

	</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>
<script src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>
<script src="../controllers/videosCapacitaciones.js?<?php  echo  rand(); ?>"></script>
</body>
</html>
