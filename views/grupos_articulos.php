
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Grupos de Articulos</title>
	<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
	
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >	

</head>

<body>
<div class="alert alert-info"><i class="fa-solid fa-star fa-flip"></i>&nbsp;0308 - GRUPOS DE ARTICULOS</div>	
<div class="col-lg-12" style="padding-top:20px">
    <div class="card">
        <div class="card-header ">
            <b>SINCRONIZACIÓN DE GRUPOS DE ARTÍCULO CON SAP</b>
        </div>
        <div class="card-body">
            
                <div action="#" enctype="multipart/form-data">
					<div class="row">
						<div class="col-lg-6">
							<input type="file" id="archivo" class="form-control" acecpt=".csv,.xlsx,.xls"><br>
						</div>
						<div class="col-lg-2">
							<button class="btn btn-danger" style="width:100%" onclick="CargarExcel();">Cargar Excel</button><br>
						</div>
						<div class="col-lg-2">
							<button class="btn btn-success" style="width:100%" onclick="CargarSAP();">Cargar de SAP</button><br>
						</div>
						<div class="col-lg-2">
							<button class="btn btn-primary" style="width:100%" disabled id="registrar_excel">Guardar</button><br>
						</div>
						<div class="col-lg-12" id="div_tabla"><br></div>
						<div class="col-lg-12 alert alert-info" style="display: none" id="loading"><h3>Insertando los datos...</h3></div>
					</div>
                </div>
            
        </div>
    </div>

</div>
	
	
	

<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>
<script  src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>	
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script>
<script src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
<script src="../lib/js/funciones.js?<?php echo rand(); ?>"></script>
<script src="../controllers/grupos_articulos.js?<?php  echo  rand(); ?>"></script>
</body>
</html>
