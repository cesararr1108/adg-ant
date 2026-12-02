<?php session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8" >

	<!--CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">-->
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />	
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" id="theme-styles">	
<!-- <link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >-->
<link rel="stylesheet" type="text/css" href="../resources/css/Generales.css?<?php  echo(rand()); ?>" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>
<link type="text/css" rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css" >
<link type="text/css" rel="stylesheet" href="../resources/select2/css/select2.css" >	
  <!-- <script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>-->
 
 <script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
  <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
  <script type="text/javascript" src="../resources/select2/js/select2.full.min.js"></script>
  <script type="text/javascript" src="../controllers/PlanDesarrolloIndividual.js?<?php  echo(rand()); ?>"></script>

<title>Plan de desarrollo individual</title>
</head>

<style>
	html{
		font-size: 0.9em
	}
	body{
		scroll-behavior: smooth;
	}
	
</style>
<body>
<input type="hidden" id="UsrId"  value="<?php if(!empty($_SESSION["ses_Id"])){ echo $_SESSION["ses_Id"] ;}?>" readonly>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_RolesId"])){echo  $_SESSION["ses_RolesId"];} ?>"  id="Rol"    readonly />

<div class="container-fluid">
	<div class="alert alert-primary text-center"><b>PLANES DE DESARROLLO</b></div>

	<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
	  <li class="nav-item">
		<a class="nav-link active" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="glyphicon glyphicon-question-sign"></i> &nbsp; Pendientes<span class="badge bg-danger p-1 text-white" id="n_pendientes">0</span></a>
	  </li>
	  <li class="nav-item">
		<a class="nav-link" data-toggle="pill" href="#pills-profile" id="a_en_cuerso" role="tab" aria-controls="pills-profile" aria-selected="false"> <i class="glyphicon glyphicon-play"></i> &nbsp;En curso<span id="n_gestionados" class="badge bg-danger p-1 text-white" ></span></a>
	  </li>
	  <li class="nav-item">
		<a class="nav-link"  data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false"><i class="glyphicon glyphicon-time"></i>&nbsp; Seguimiento</a>
	  </li>
	</ul>

	<div class="tab-content" id="pills-tabContent">
	  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
		
		 <div class=" p-2">
			
			  <div id="mis_evaluaciones" ></div>
			  <div  style="display:none" id="pendientes"></div>
		</div>
		  
	  </div>
	  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">

		<div class=" p-2">
			<div style=" min-width: 3000px;" id="gestionados" ></div>
		</div>

	  </div>
	  <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
		  
		<div class=" p-2">
			
			<table class=" table " width="100%">
				<thead>
					<tr>
						<th colspan="2" class=" table-info text-center p-1">FILTROS DE BUSQUEDA</th>
					</tr>
					<tr>
						<td width="10%">EVALUADOS </td>
						<td width="40%" >
							<select class="form-control" id="evaluados"  style="width: 100%" >
							</select>
						</td>
					</tr>
					<tr>
					   <td width="10%">Fecha final</td>
					   <td width="10%">
							<input type="text" class="form-control filter_fechas" readonly  id="filter_fecha_ini"  />
					   </td>
					</tr>
					<tr>
					   <td width="10%">Fecha inicio</td>
					   <td width="10%">
							<input type="text" class="form-control filter_fechas" readonly  id="filter_fecha_fin"  />
					   </td>
					</tr>
					<tr>
						<td colspan="6"><button class="btn btn-success" id="consultar"><i class="fa fa-search" aria-hidden="true"></i> &nbsp;CONSULTAR</button></td>
					</tr>
				</thead>

			</table>
			
			<div style=" max-width: 2600px" id="seguimientos" ></div>
		</div>
			
	  </div>
	</div>		
</div>

</body>
</html>
