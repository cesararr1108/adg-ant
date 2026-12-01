<?php
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
  include('../models/funciones.php');
  session_start();
  Redireccionar();
?>
<!doctype html>
<html>
<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta charset="utf-8" content="" http-equiv="content-type">
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
<link type="text/css" rel="stylesheet"  href="../resources/fontawesome-free-6.1.2-web/css/all.min.css">
<link rel="stylesheet"  href="../resources/plugins/DataTables/datatables.min.css"  >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../resources/plugins/DataTables/datatables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-lazyload/17.1.1/lazyload.min.js"></script>

<script type="text/javascript" src="../controllers/SubirImagenMaterial.js?<?php  echo(rand()); ?>"></script>
<style>
	html{
		font-size: 0.8rem
	}	
</style>
</head>

<body>
	
<div class="container">
   <div class="card">
      <div class="card-body">
         <h5 class="card-title p-2">Actualización de imagenes de materiales</h5>

              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered p-1 m-1" id="borderedTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#bordered-home" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="fa-regular fa-pen-to-square"></i> &nbsp;Agregar/editar</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#bordered-profile" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="fa-solid fa-list-check"></i>&nbsp;Listar materiales</button>
                </li>
              </ul>
   <div class="tab-content pt-2" id="borderedTabContent">
        <div class="tab-pane  show active p-1" id="bordered-home" role="tabpanel" aria-labelledby="home-tab">
     
	    <div class="mb-3">
			<div class="col-12">
			    <button class="btn btn-outline-primary" id="actualizar" ><i class="fa-regular fa-floppy-disk"></i>&nbsp;Actualizar</button>
			   <button class="btn btn-outline-secondary" id="nuevo"><i class="fa-regular fa-file"></i>&nbsp;Nuevo</button>
			</div>
		
		</div>		
		
		<div class="card-body p-3">
			
			<div class="row">
			
				<div class="col-6">
					<div class="alert  border-0"><h5> Búsqueda  de material</h5></div>
					<div class=" mb-3 input-group">
					  <span class="input-group-text" ><i class="glyphicon glyphicon-search m-1"></i></span>
					  <input type="text" class="form-control" id="InpMaterial" placeholder="Codigo/descripcion">
					</div>
					<div class="mb-3 row">
						<form action="#"method="POST" enctype="multipart/form-data">
						  <label for="image" class="form-label">Seleccione la imagen</label>
						  <input type="file" accept="image/*" class="form-control" id="image" onchange="previewImage(event, '#imgPreview')"/>
						</form>	
					</div>
					<div class="mt-3 row">
						<h5 class="text-center"><i class="glyphicon glyphicon-eye-open m-1"></i>Vista previa</h5>
						<img class="img-fluid"  style="height: 500px" id="imgPreview" src="../resources/images/default-placeholder.png" >  	
					</div>
				</div>
				<div class="col-6">
					<h5 class="alert "><i class="glyphicon glyphicon-th-list m-1"></i>Datos del material</h5>
					  <div class="mb-3 row">
						<label for="codigo" class="col-sm-2 col-form-label">Código</label>
						<div class="col-sm-10">
						  <input type="text"  readonly class="form-control-plaintext" id="codigo" value="">
						</div>
					  </div>
					  <div class="mb-3 row">
						<label for="descripcion" class="col-sm-2 col-form-label">Descripción</label>
						<div class="col-sm-10">
						  <input type="text" readonly class="form-control-plaintext" id="descripcion" value="">
						</div>
					  </div>
						<div class="mb-3 row">
						<label for="laboratorio" class="col-sm-2 col-form-label">Laboratorio</label>
						<div class="col-sm-10">
						  <input type="text" readonly class="form-control-plaintext" id="laboratorio" value="">
						</div>
					  </div>
						<div class="mb-3 row">
						<label for="material" class="col-sm-2 col-form-label">Imagen actual</label><br>
						<div class="col-sm-12  ">
						 <center><img class="" id="img-material" style="height: 500px" src="../resources/images/default-placeholder.png" ></center>
						
						</div>
					  </div>
				</div>
			</div>
		</div>					
	</div>
     <div class="tab-pane  show" id="bordered-profile" role="tabpanel" aria-labelledby="profile-tab">
		<div class="row">
			<div class="col-12"><label class="">Búsqueda de material</label></div> 
		</div>
		 <div class="row">
		 	<div class="col-12">
			  <table  class="table">
				
				 <tr>
				  	<td width="20%">Condicion imagen</td>
					 <td>
						 <select id="condicion_imagen" class="form-select">
						    <option value="0">Todas</option>
						     <option value="S">Con imagenes</option>
							 <option value="N" selected>Sin imagenes</option>
						 </select>
					 </td>
				  </tr>
			   </table>
			</div>
		 </div>
		 <div class="row mb-3">
			<div class="col-10">
				
				<div class="input-group">
				  <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass text-primary"></i></span>
				  <input id="filtro" type="text" class="form-control" placeholder="Código/Nombre de material/grupo articulo" aria-label="Username" aria-describedby="basic-addon1">
				</div>
			</div>
		   <div class="col-2">
	
			   <button class="btn btn-outline-primary w-100" style="margin-top: 2px" id="consultar">Consultar</button>
			 
			</div> 
		</div>
		 <div class="card row mb-3">
			 <div class="col-12">
			    <table class="table">
					<tr>
					  <td colspan="2"><span id="n_result"></span>&nbsp;resultados</h4></td> 
					</tr>
				   <tr>
			 			<td >Con imagenes</td>
					    <td>Sin imagenes</td>
			 	   </tr>
			 	 <tr>
					 <td id="n_con_imagenes"></td>
					 <td id="n_sin_imagenes"></td>
			 	 </tr>
			 	 <tr>
			        <td id="pcj_con_imagenes"></td>
					<td id="pcj_sin_imagenes"></td>
			     </tr>
				</table>
			 </div>
		   <h4 id="">	
		 </div>
		 <div class="row">
		 
		 	<div class="col-12">
			 	<div id="list_materiales"></div>
			 </div>
		 </div>
     </div>
   </div><!-- End Bordered Tabs -->
  </div>
 </div>		
</div>
<!--
<input type="hidden" id="IdModulo" readonly />
   <table cellpadding="5" width="100%" cellspacing="0" border="1" class="form" id="TbGeneral">
      <thead>
          <tr>
             <th width="40%">Asignar Imagenes a Materiales</th>
           </tr>
        </thead>
          <tbody>
              <tr>
                 <td valign="top">
                      <table cellpadding="5" width="100%" cellspacing="0" border="1" class="form"> 
                          <tbody> 
                              <tr>
       <td>
         <b>Busqueda Material</b>
         <input type="text" id="InpMaterial" class="form-control" placeholder="Escribir productos que desea buscar">
       </td> 
      </tr>
      <tr>
       <td>
         <b>Codigo Material</b>
         <input type="text" id="codigo_material" class="form-control" readonly>
       </td> 
       <td>
         <b>Descripcion Material</b>
         <input type="text" id="descripcion_material" class="form-control" readonly>
       </td> 
      </tr>
      <tr>
       <td>
         <b>Imagen actual</b>
                <img id="imagen_actual" class="thumbnail img-responsive" src="" />
          
       </td> 
       
      </tr>
                            
    <tr>
    <form>
    <td>Imagen</td>
      <td><input type="file" id="imagen" name="imagen" accept="image/png"></td>
    </form>
        
                            <tr>
                             <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                               <td colspan="2" valign="top">
                                 <button class="btn_general GuardarG" id="btnGuardar" onClick="uploadAjax()" ><span id="SpanButtonText">Guardar</span></button> &nbsp;<button class="danger" id="btnLimpiar" onClick="limpiar()" ><span id="SpanButtonText">Limpiar</span></button> &nbsp;
                               </td>
                            </tr> 
                        </tbody>
                          
                          
                      </table>
                 </td> 
              </tr>
              
          </tbody>
      
   </table>-->
</body>
</html>