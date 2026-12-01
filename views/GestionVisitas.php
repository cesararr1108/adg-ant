<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
    require("../models/funciones.php");
    session_start();
    Redireccionar();
?>
<!doctype html>
<html>
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <link rel="stylesheet" href="../lib/SweetAlert2_V10/dist/sweetalert2.css"/>
  <link rel="stylesheet" href="../resources/fontawesome-free-6.1.2-web/css/all.css"/>
	<!-- JS -->
  <script src="../lib/js/jquery-2.1.1.min.js" type="text/javascript"></script>
  <script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  <script src="../resources/fontawesome-free-6.1.2-web/js/all.js"></script>
  <script src="../lib/SweetAlert2_V10/dist/sweetalert2.min.js"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php  echo  rand(); ?>"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
  <script type="text/javascript" src="../lib/chartJs/chart.js?<?php  echo  rand(); ?>"></script>
  <script type="text/javascript" src="../controllers/estadistica-clientes.js?<?php  echo  rand(); ?>"></script>
  <script type="text/javascript" src="../controllers/GestionVisitas.js?<?php  echo(rand()); ?>"></script>
  <style>
body{
    margin-top:20px;
    text-align: left;
 	background-color: #F5F5F5
}
.main-body {
    padding: 15px;
}

.card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border: 0 solid rgba(0,0,0,.125);
    border-radius: .25rem;
}

.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding: 1rem;
}

.gutters-sm {
    margin-right: -8px;
    margin-left: -8px;
}

.gutters-sm>.col, .gutters-sm>[class*=col-] {
    padding-right: 8px;
    padding-left: 8px;
}
.mb-3, .my-3 {
    margin-bottom: 1rem!important;
}


.h-100 {
    height: 100%!important;
}
.shadow-none {
    box-shadow: none!important;
}
/*barra de progresos*/
	  
.progress{
    width: 120px;
    height: 120px;
    line-height: 110px;
    background: none;
    margin: 0 auto;
    box-shadow: none;
    position: relative;
}
.progress:after{
    content: "";
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 2px solid #fff;
    position: absolute;
    top: 0;
    left: 0;
}
.progress > span{
    width: 50%;
    height: 100%;
    overflow: hidden;
    position: absolute;
    top: 0;
    z-index: 1;
}
.progress .progress-left{
    left: 0;
}
.progress .progress-bar{
    width: 100%;
    height: 100%;
    background: none;
    border-width: 2px;
    border-style: solid;
    position: absolute;
    top: 0;
}
.progress .progress-left .progress-bar{
    left: 100%;
    border-top-right-radius: 80px;
    border-bottom-right-radius: 80px;
    border-left: 0;
    -webkit-transform-origin: center left;
    transform-origin: center left;
}
.progress .progress-right{
    right: 0;
}
.progress .progress-right .progress-bar{
    left: -100%;
    border-top-left-radius: 80px;
    border-bottom-left-radius: 80px;
    border-right: 0;
    -webkit-transform-origin: center right;
    transform-origin: center right;
    animation: loading-1 1.8s linear forwards;
}
.progress .progress-value{
    width: 85%;
    height: 85%;
    border-radius: 50%;
    border: 2px solid #ebebeb;
    font-size: 29px;
    line-height: 100px;
    text-align: center;
    position: absolute;
    top: 7%;
    left: 7.5%;
}
	  .progress-value span{
		  font-size: 18px
	  }	  
	  
.progress.blue .progress-bar{
    border-color: #049dff;
}
.progress.blue .progress-value{
    color: #049dff;
}
.progress.blue .progress-left .progress-bar{
    animation: loading-2 1.5s linear forwards 1.8s;
}
.progress.yellow .progress-bar{
    border-color: #fdba04;
}
.progress.yellow .progress-value{
    color: #fdba04;
}
.progress.yellow .progress-left .progress-bar{
    animation: loading-3 1s linear forwards 1.8s;
}
.progress.pink .progress-bar{
    border-color: #ed687c;
}
.progress.pink .progress-value{
    color: #ed687c;
}
.progress.pink .progress-left .progress-bar{
    animation: loading-4 0.4s linear forwards 1.8s;
}
.progress.green .progress-bar{
    border-color: #1abc9c;
}
.progress.green .progress-value{
    color: #1abc9c;
}
.progress.green .progress-left .progress-bar{
    animation: loading-5 1.2s linear forwards 1.8s;
}
	 
@keyframes loading-0{
    0%{
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100%{
        -webkit-transform: rotate(360deg);
        transform: rotate(360deg);
    }
}
	  
@keyframes loading-1{
    0%{
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100%{
        -webkit-transform: rotate(180deg);
        transform: rotate(180deg);
    }
}
@keyframes loading-2{
    0%{
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100%{
        -webkit-transform: rotate(144deg);
        transform: rotate(144deg);
    }
}
@keyframes loading-3{
    0%{
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100%{
        -webkit-transform: rotate(90deg);
        transform: rotate(90deg);
    }
}
@keyframes loading-4{
    0%{
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100%{
        -webkit-transform: rotate(36deg);
        transform: rotate(36deg);
    }
}
@keyframes loading-5{
    0%{
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }
    100%{
        -webkit-transform: rotate(126deg);
        transform: rotate(126deg);
    }
}
@media only screen and (max-width: 990px){
    .progress{ margin-bottom: 10px; }
}
	  
.card_selected{
border:2px solid #0075C0;
}
.canvas{
	width: 99%;
	border: 1 solid #C5C5C5;
	height: 200px;
	border-radius: 5px;
}	
	  .border-dark{
		  width: 45px ;
		  height: 45px;
		  align-content: center;
		  display: flex;
		  justify-content: center;
		  font-size: 14px;
		  line-height: 41px;
	  }
	  .text-gris{
		  color: #E8E8E8 !important
	  }
	.border-selected{ border: 2px solid;}
	  

	.badge{
		  padding: 5px;
		  border-radius: 10px;
		  font-size: 16px;
	  }
	  html{
		  font-size: 1rem;
	  }
	  .btn-comentario{
		  cursor: pointer;
	  }
	 
	  
  </style>
</head>
 <body>
<input type="hidden" id="g_vis_id" value="<?php echo $_GET['id'];?>" readonly>
<input type="hidden" id="g_guardado" readonly>
<input type="hidden" id="g_rol_id" value="<?php echo $_SESSION["ses_RolesId"];?>" readonly>
<input type="hidden" id="g_usr_id" value="<?php echo $_SESSION["ses_Id"];?>" readonly>
<input type="hidden" id="g_usr_id_vis" readonly>
<input type="hidden" id="fecha_ini" value="<?php echo $_GET['fecha_ini'];?>" readonly>
<input type="hidden" id="fecha_fin" value="<?php echo $_GET['fecha_fin'];?>" readonly>
<input type="hidden" id="Org" value="<?php echo $_GET['org'];?>" readonly>	

<div class="modal fade" id="ModalComentarios" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="exampleModalLabel">Comentario <span id="des_tipo_comentario"></span></h2>
       
      </div>
      <div class="modal-body">
		  <input id="tipo_comentario" type="hidden" readonly value="0">
          <div class="mb-3">
            <label for="message-text" class="col-form-label">Comentario:</label>
            <textarea class="form-control" maxlength="800" id="message-text"></textarea>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="cancelar-comentario" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="guardar-comentario">Guardar</button>
      </div>
    </div>
  </div>
</div>	 
	 
	 
<div class="container-fluid">
  <div class="main-body">
	<h5><div class="alert alert-warning msj-revision" style="display: none"><i class="fa fa-warning m-1"></i> Se ha marcado la gesión como revisada por el area de <b><span id="area-revision"></span></b></div>
	   <div class="alert alert-danger" id="area-estado-gestion" style="display: none">
		   <i class="fa fa-warning m-1"></i> Esta programacion no ha sigo gestionada <b><span ></span></b></div>   
	</h5>    
  <div class="row gutters-sm">
            <div class="col-md-5 mb-3">
              <div class="card shadow-sm">
                <div class="card-body">
                  <div class="d-flex flex-column align-items-center text-center">
                    <h1 class="rounded border-1"><i class="fa-sharp fa-solid fa-user-tie"></i></h1>
                    <div class="mt-3">
                      <h4 id="g_razon"></h4>
                      <p class="text-secondary mb-1" id="g_cliente"></p>
                      <p class="text-muted font-size-sm" id="g_ciudad"></p>
                      <!--<button class="btn btn-primary">Follow</button>
                      <button class="btn btn-outline-primary">Message</button>-->
					
                    </div>
                  </div>
                </div>
              </div>
<div class="card shadow-sm">       
 <!--<h6 class="mb-0"><i class="fa-solid fa-money-bill-trend-up m-2"></i>Presupuesto de venta</h6>-->
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-6 mt-2">
			<h5 class="text-center">Cumplimiento presupuesto de venta</h5>
            <div class="progress blue p-1">
                <div class="progress-value" id="pcj_venta">0%</div>
            </div>
			<p class="text-center mt-1"><span class="text-success p-1" id="c_venta">$0</span> de <span class="text-danger p-1" id="p_venta">$0</span></p>
        </div>
 
        <div class="col-md-12 col-sm-6 mt-2">
			<h5 class="text-center">Cumplimiento presupuesto de cartera</h5>
            <div class="progress green p-1">
                <div class="progress-value" id="pcj_cartera">0%</div>
            </div>
			<p class="text-center mt-1"><span class="text-success p-1" id="c_cartera">$0</span> de <span id="p_cartera" class="text-danger p-1">$0</span></p>
        </div>
    </div>
	<div class="row">
		<div class="col-12">
    	<h5 class="m-3">Programaciones del mes</h5>
		<div class="col-12">
		<!--<span class="badge badge-pill rounded-pill badge-success btn">Contactada</span>
		<span class="badge badge-pill rounded-pill badge-info btn">Gestionada</span>
		<span class="badge badge-pill rounded-pill badge-danger btn">Pendientes</span>-->
		<ol class="list-group mt-1" id="lista-programaciones">
			<li class="list-group list-group-item border-bottom-1 table-striped ">
				<div class="row">
					<div class="col-2 text-center"><b>DIA</b></div>
					<div class="col-5 text-center"><b>ESTADO</b></div>
					<div class="col-5 text-right"><b>OBJ VENTA</b></div>
				</div>
			</li>
		</ol>		
		</div>
	   </div>
	</div>
	<div class="row">
		<canvas id="gfx_compras_mes" style="height: 270px;"></canvas>
	</div>
	<div class="row">
		<h5>Contacto real semana a semana</h5>
		<canvas id="gfx_programacion_mes" style="height: 270px;"></canvas>
	</div>
</div>
</div>
</div>
 <div class="col-md-7">
              <div class="card mb-3">
                <div class="card-body">
				<div class="row">
				   <div class="col-sm-3">Estado gestión</div>
				   <div class="col-sm-9" id="g_estado_gestion"></div>
				</div>	
					
                  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Potencial de compra</h6>
                    </div>
                    <div class="col-sm-3 text-secondary" id="g_potencial"> </div>
					  <div class="col-sm-3">
					   <h6 class="mb-0">Potencial de compra anteriror</h6>
					  </div>
					  <div class="col-sm-3 text-secondary" id="g_potencial_ant"> </div>
                    </div>
                    
                
                  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Fecha de gestión</h6>
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_fecha"> </div>
                  </div>
                  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Fecha de inicio gestión</h6>
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_fecha_ini"> </div>
                  </div>
                  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Fecha de finalización de la gestión</h6>
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_fecha_final"> </div>
                  </div>
             
                  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Email</h6>
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_email"></div>
                  </div>
             
                  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Vendedor</h6>
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_vendedor"></div>
                  </div>
				  <div class="row p-2">
                    <div class="col-sm-3">
                      <h6 class="mb-0">Nombre de contacto</h6>
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_nombre_contacto"></div>
                  </div>
				 </div>
                </div>
	 
		<!--  GESTION DE LA PROGRAMACION -->
	<div class="card shadow-sm p-1">

		<div class="row">
			<div class="col-12 m-1"> <h5>Evidencias WhatsApp</h5></div> 
		</div>
		<div class="row" id="evidencias_whatsapp">
                		
					   <div class="col-md-3 col-sm-6 ">
						   <a class="a_evidencia1 " target="_blank" >
						     <img class="img-fluid evidencia1" height="100" src="../resources/images/default-placeholder.png">
						   </a>
					  </div>
					   <div class="col-md-3 col-sm-6 ">
						   <a class="a_evidencia2 " target="_blank" >
						     <img class="img-fluid evidencia2" height="100" src="../resources/images/default-placeholder.png">
						   </a>
					  </div>
					   <div class="col-md-3 col-sm-6 ">
						   <a class="a_evidencia3 " target="_blank" >
						     <img class="img-fluid evidencia3" height="100" src="../resources/images/default-placeholder.png">
						   </a>
					  </div>
					   <div class="col-md-3 col-sm-6 ">
						   <a class="a_evidencia4 " target="_blank" >
						     <img class="img-fluid evidencia4"  height="100" src="../resources/images/default-placeholder.png">
						   </a>
					  </div>
                  </div>
				<div class="card shadow-sm p-2 mt-2">
				  <div class="row p-2">
                    <div class="col-sm-3">
						
                       Tipo de gestion
                    </div>
                    <div class="col-sm-9 text-secondary" id="g_tipo_gestion">
					    <div class="row">
							<div class="col-md-4 col-sm-4 col-xs-4 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm text-gris  tipo_gesion_l"><h5><i class="fa fa-phone fa-1x m-1 "></i><br>LLamada</h5> </div>
							</div>
							<div class="col-md-4 col-sm-4 col-xs-4 d-fle align-content-center justify-content-center text-center ">					  
							  <div class="border rounded-sm text-gris tipo_gesion_w">
								  <h5><i class="fa-brands fa-whatsapp fa-1x m-1 "></i><br>WhatsApp</h5>
							  </div>
							</div>
							<div class="col-md-4 col-sm-4 col-xs-4 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm  text-gris tipo_gesion_v"><h5><i class="fa fa-car-on fa-1x m-1 "></i><br>Visita</h5> </div>
							</div>
							<div class="col-md-4 col-sm-4 col-xs-4 d-fle align-content-center justify-content-center text-center">
								  <div class="border rounded-sm  text-gris tipo_gesion_n"><h5><i class="fa fa-xmark fa-1x m-1 "></i><br>Sin gestion</h5> </div>
							</div>
						</div>
					</div>
                  </div>
				  <div class="row p-2">
					  <div class="col-sm-3">
					  	  Contesto ?
					  </div>
                    <div class="col-sm-9 text-secondary" id="g_contesto">
					    <div class="row">
							<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm text-gris "><h5><i class="fa fa-check fa-1x m-1 "></i><br>Si</h5></div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm  text-gris"><h5><i class="fa-solid fa-xmark fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-3">
					  	  Hubo contacto ?
					  </div>
                    <div class="col-sm-9 text-secondary" id="g_hubo_contacto">
					    <div class="row">
							<div class="col-xs-6 col-sm-6 col-md-3 col-lg-3 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm text-gris"><h5><i class="fa fa-check fa-1x m-1 "></i><br>Si</h5></div>
							</div>
							<div class="col-xs-6 col-sm-6 col-md-3 col-lg-3 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm  text-gris"><h5><i class="fa-solid fa-xmark fa-1x m-1"></i><br>No</h5> </div>
							</div>
						
						</div>
					</div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-3">
					  	  Hubo venta ?
					  </div>
                    <div class="col-sm-9 text-secondary" id="g_hubo_venta">
					    <div class="row">
							<div class="col-xs-6 col-sm-6 col-md-3 col-lg-3 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm text-gris"><h5><i class="fa fa-check fa-1x m-1 "></i><br>Si</h5></div>
							</div>
							<div class="col-xs-6 col-sm-6 col-md-3 col-lg-3 d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm  text-gris"><h5><i class="fa-solid fa-xmark fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				  
				  <div class="row p-2 motivos_no_ventas_select" style="display: none" >
					 <div class="col-12">						   
					   <ol>
					   	<li>
							Razones no venta
						   <select class="form-control" id="motivo_no_venta" style="display: none" disabled></select>  
						</li>
						<li>
						    Motivos por cartera 
						   <select class="form-control" id="motivo_no_venta_cartera" style="display: none" disabled></select>
						</li>
						<li>
							Motivos por saldo vencido
						   <select class="form-control" id="motivo_no_venta_cartera_saldo" style="display: none" disabled></select>  
						</li>
					   </ol>					   
					 </div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-3">
					  	 Se logro el objetivo?
					  </div>
                    <div class="col-sm-9 text-secondary" id="logro_objetivo">
					    <div class="row">
							<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3  d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm text-gris"><h5><i class="fa fa-check fa-1x m-1 "></i><br>Si</h5> </div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3  d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm  text-gris"><h5><i class="fa-solid fa-xmark fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-3">
					  	 Se invito al evento?
					  </div>
                    <div class="col-sm-9 text-secondary" id="invito_evento">
					    <div class="row">
							<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3  d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm text-gris"><h5><i class="fa fa-check fa-1x m-1 "></i><br>Si</h5> </div>
							</div>
							<div class="col-xs-12 col-sm-6 col-md-3 col-lg-3  d-fle align-content-center justify-content-center text-center">
							  <div class="border rounded-sm  text-gris"><h5><i class="fa-solid fa-xmark fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				 </div>
				  
				  
				  <div class="row p-2 mt-5">
					<div class="col-12">
					   <h4 align="center"><!--<i class="fa-solid fa-headset m-1"></i>--><img width="32" height="32" id="img-pos-venta" src="../resources/icons/ProgVentas.png" class="btn-comentario border-1" />  
						  <span class="flag-comment-ventas position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white shadow" style="font-size: 10px; margin-left: -20px; margin-top: -10px; display: none">&nbsp;1&nbsp;</span>
						   &nbsp;POS VENTA
					   </h4>			  
					 </div>
				  </div>
				  <div class="card shadow-sm">
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">
					  	 LLego en el tiempo acordado?
					  </div>
                    <div class="col-sm-8 col-md-8 text-secondary" id="g_tiempo_acordado">

					    <div class="row">
	
							<div class="col-4  align-content-center justify-content-center text-center" >
							<div class="row row_llego_pedido_na">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info llego_pedido_na"></p>
								</div>
							</div>
							  <div class="border rounded-sm text-gris" ><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5> </div>
							</div>
							<div class="col-4  align-content-center justify-content-center text-center">
								<div class="row row_llego_pedido_s">
									<div class="col-12 d-flex align-content-center justify-content-center text-center">
										<p class="btn btn-outline-info llego_pedido_s"></p>
									</div>
								</div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Si</h5> </div>
							</div>
							<div class="col-4  align-content-center justify-content-center text-center">
							  <div class="row row_llego_pedido_n">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info llego_pedido_n"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">
					  	 Lo facturado llego completo?
					  </div>
                    <div class="col-sm-8 col-md-8 text-secondary" id="g_llego_completo">

					    <div class="row">
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
								<div class="row row_llego_completo_na">
									<div class="col-12 d-flex align-content-center justify-content-center text-center">
										<p class="btn btn-outline-info llego_completo_na"></p>
									</div>
								</div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5> </div>
							</div>
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
								<div class="row row_llego_completo_s">
									<div class="col-12 d-flex align-content-center justify-content-center text-center">
										<p class="btn btn-outline-info llego_completo_s"></p>
									</div>
								</div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Si</h5> </div>
							</div>
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
								<div class="row row_llego_completo_n">
									<div class="col-12 d-flex align-content-center justify-content-center text-center">
										<p class="btn btn-outline-info llego_completo_n"></p>
									</div>
								</div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>				  
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">
					  	 LLego al precio acordado?
					  </div>
                    <div class="col-sm-8 col-md-8 text-secondary" id="g_llego_precio_acordado">

					    <div class="row">
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_precio_acordado">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_acordado_na"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5> </div>
							</div>
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_precio_acordado">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_acordado_s"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Si</h5> </div>
							</div>
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_precio_acordado">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_acordado_n"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">
					  	LLego en buen estado?
					  </div>
                    <div class="col-sm-8 col-md-8 text-secondary" id="g_buen_estado">
					    <div class="row">
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_llego_buen_estado">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info llego_buen_estado_na"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5> </div>
							</div>
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_llego_buen_estado">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info llego_buen_estado_s"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Si</h5> </div>
							</div>
							<div class="col-4 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_llego_buen_estado">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info llego_buen_estado_n"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>No</h5> </div>
							</div>
						</div>
					</div>
				  </div>
				 </div>
				  

				  <div class="row p-2 mb-3  shadow-sm">
					  <div class="col-sm-12 col-md-12 p-2 ">
					  	<h5><i class="fa-solid fa-shop m-1"></i>Surtido</h5>
					  </div>
                    <div class="col-sm-12 col-md-12 text-secondary" id="g_surtido">
					    <div class="row">
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_surtido_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info surtido_venta_na"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5> </div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
						      <div class="row row_surtido_venta_e">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info surtido_venta_e"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-grin-hearts fa-1x m-1"></i><br>Excelente</h5> </div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
					     	  <div class="row row_surtido_venta_b">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info surtido_venta_b"></p>
								</div>
							  </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Bueno</h5> </div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
					           <div class="row row_surtido_venta_m">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info surtido_venta_r"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>Regular</h5> </div>
							</div>
						</div>
					</div>
					  
				    <div class="col-12 p-3">
						  <p>nota surtido</p>
						 <textarea class="form-control alert-warning" id="nota-surtido" readonly style="width: 100%"></textarea>
					</div>
				  </div>
				  <div class="row p-2 shadow-sm">
					  <div class="col-sm-12 col-md-12 p-2 ">
					  	<h5><i class="fa-solid fa-hand-holding-heart m-1"></i>Servicio</h5>
					  </div>
                    <div class="col-sm-12 col-md-12 text-secondary" id="g_servicio">
					    <div class="row">
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
					           <div class="row row_servicio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info servicio_venta_na"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5></div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
					           <div class="row row_servicio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info servicio_venta_e"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-grin-hearts fa-1x m-1"></i><br>Excelente</h5></div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
					           <div class="row row_servicio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info servicio_venta_b"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Bueno</h5></div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
					           <div class="row row_servicio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info servicio_venta_r"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>Regular</h5> </div>
							</div>
						</div>
					</div>
				    <div class="col-12 p-3">
						  <p>nota servicio</p>
						 <textarea class="form-control alert-warning" id="nota-servicio" readonly style="width: 100%"></textarea>
					</div>
				  </div>

				  <div class="row p-2 mt-4 shadow-sm">
					  <div class="col-sm-12 col-md-12 p-2 ">
					  	<h5><i class="fa-solid fa-hand-holding-dollar m-1"></i>Precio</h5>
					  </div>
                    <div class="col-sm-12 col-md-12 text-secondary" id="g_precio">
					    <div class="row">
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
						       <div class="row row_precio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_venta_na"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-meh-blank fa-1x m-1"></i><br>NA</h5> </div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
						       <div class="row row_precio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_venta_e"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-grin-hearts fa-1x m-1"></i><br>Excelente</h5> </div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
			      			   <div class="row row_precio_venta">
								<div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_venta_b"></p>
								</div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-smile fa-1x m-1"></i><br>Bueno</h5> </div>
							</div>
							<div class="col-3 d-fle align-content-center justify-content-center text-center">
			       				<div class="row row_precio_venta">
								 <div class="col-12 d-flex align-content-center justify-content-center text-center">
									<p class="btn btn-outline-info precio_venta_r"></p>
								 </div>
							   </div>
							  <div class="border rounded-sm text-gris"><h5><i class="fa-solid fa-face-angry fa-1x m-1"></i><br>Regular</h5> </div>
							</div>
						</div>
					</div>
				    <div class="col-12 p-3">
						  <p>nota precio</p>
						 <textarea class="form-control alert-warning" id="nota-precio" readonly style="width: 100%"></textarea>
					</div>
				  </div>				  
				  
				  <div class="row p-2 mt-2">
					  <div class="col-12">
						<br>
					   <h5><i class="fa-solid fa-box-open"></i>&nbsp; Productos sugeridos</h5>
					   <hr>					  
					  </div>
					  <div class="col-sm-12 col-md-12 text-secondary mt-2" id="productos_sugeridos"> </div>
				  </div>
				  <div class="row p-2 mt-2">
					  <div class="col-12">
					   <h5 align="center"><!--<i class="fa-solid fa-money-check-dollar"></i>-->
						 <img id="img-cartera" src="../resources/icons/ProgCartera.png" width="32" height="32" class="btn-comentario" />

						    <span class="flag-comment-cartera position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white shadow" style="font-size: 10px; margin-left: -20px; margin-top: -10px;display: none">&nbsp;1&nbsp;</span>
						   &nbsp; CARTERA</h5>	  
					  </div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">Objetivo</div>
					  <div class="col-sm-8 col-md-8">
					  	<textarea id="objetivo_cartera" class="form-control" readonly></textarea>
					  </div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">Logro</div>
					  <div class="col-sm-8 col-md-8">
					  	<textarea class="form-control" id="logro_cartera" readonly></textarea>
					  </div>
				  </div>
				  
				  <div class="row p-2 mt-2">
					  <div class="col-12">
					   <h5 align="center"><!--<i class="fa-solid fa-gavel"></i>-->
						 <img id="img-juridica" src="../resources/icons/ProgJuridica.png" width="32" height="32" class="btn-comentario" />
						   <span class="flag-comment-juridica position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white shadow" style="font-size: 10px; margin-left: -20px; margin-top: -10px;display: none">&nbsp;1&nbsp;</span>
						   &nbsp; JURIDICA</h5>		  
					  </div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">Objetivo</div>
					  <div class="col-sm-8 col-md-8">
					  	<textarea class="form-control" id="objetivo_juridica" readonly></textarea>
					  </div>
				  </div>
				  <div class="row p-2">
					  <div class="col-sm-4 col-md-4">Logro</div>
					  <div class="col-sm-8 col-md-8">
					  	<textarea class="form-control"  id="logro_juridica" readonly></textarea>
					  </div>
				  </div>				  
				  <div class="row p-3">
					  <div class="col-12 ">
						<h5 class="text-center">
							GERENCIAL<br><br>
							<img class="btn-comentario"
										id="img-gerencial" 
								 title="" src="../resources/icons/ProgComentario.png" width="35" height="35" >
							  <span class="flag-comment-gerencial position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white shadow" style="font-size: 10px; margin-left: -20px; margin-top: -10px;display: none">&nbsp;1&nbsp;</span>						  
						  </h5>
					  </div>
				  </div>
			  </div> 
</div><!--fin coluna 2 -->

            </div>
          </div>
        </div>
    </div>
</body> 
</html> 
<!--
<!doctype html> 
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Gestion de visitas</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../controllers/GestionVisitas.js?<?php  echo(rand()); ?>"></script>
	
	
	<style>
		.centro{
			display: flex;
			align-items: center;
			justify-content: center;
			position: absolute;
			z-index: 999;
		}
		.card{
			border-radius: 5px;
			box-shadow: 7px;
			padding: 5px;
			height: auto;
			border: 1px solid #DDDDDD;
			display: flex;
   			align-items: center;
			justify-content: center;
		}
		.card i{
			margin-right: 4px
		}
		
		.card:hover{
		  cursor: pointer; background-color: #CDE7FF;
	    }
		.card_selected{
			border:2px solid #0075C0;
		}
		.canvas{
			width: 99%;
			border: 1 solid #C5C5C5;
			height: 200px;
			border-radius: 5px;
		
			
		}
		.btn-flotante{
			position: absolute;
			top: -5px;
			right: -3px;
			border: none;
			border-radius: 50%;
			text-align: center;
			z-index: 999;
			border: 1px solid #D34447;
		}
		.btn-flotante-d{
			position: absolute;
			top: -5px;
			right: 40px;
			border: none;
			border-radius: 50%;
			text-align: center;
			z-index: 999;
			border: 1px solid #7EB185;
		}
	
	</style>
</head>
<body bgcolor="#FFFFFF">
<input type="text" id="g_vis_id" value="<?php echo $_GET['id'];?>" readonly>
<input type="hidden" id="g_guardado" readonly>
<input type="hidden" id="g_rol_id" value="<?php echo $_SESSION["ses_RolesId"];?>" readonly>
<input type="hidden" id="g_usr_id" value="<?php echo $_SESSION["ses_Id"];?>" readonly>
<input type="hidden" id="g_usr_id_vis" readonly>
<div id="DvGestion">
<table class="form" align="center" width="100%">
   <td colspan="2">
    <button class="btn btn-info btn-lg" onClick="Guardar();">Guardar</button></td>
   </tr>
  <tr>
   <td colspan="2">
    <table width="100%" class="form">
     <tr>
      <td colspan="2" align="center"><b>PROGRAMACION</b></td>
     </tr>
     <tr> 
      <td id="g_ciudad"></td>
      <td id="g_fecha"></td>
     </tr>
     <tr>
       <td colspan="2" align="center"><b>CLIENTE</b></td>
     </tr>
     <tr>  
       <td id="g_cliente"></td>
       <td id="g_razon"></td>
     </tr>
     <tr>
      <td colspan="2" align="center"><b>ATIENDE</b></td>
     </tr>
     <tr> 
      <td  id="g_vendedor"></td>
      <td id="g_email"></td>
     </tr>
    </table>
   </td>
  </tr>
  <tbody>
  <tr>
   <td colspan="2"><table width="100%">
        	 <input type="hidden" id="g_tipo_prog" readonly>
	   
             <tr class="no_posventa">
                   <td>Tipo de gestión:</td>
              <td>
                  <select id="venta_concluida_por" class="form-control" disabled  >
                     <option value="" selected></option>
                     <option value="Whatsapp">Whatsapp</option>
                     <option value="Visita">Visita</option>
                     <option value="Llamada">Llamada</option>
                   </select>
				</td>
              </tr>	 
	  		<tr>
				<td>
					Evidencias WhtasApp				
				</td>
				<td>
				
<div class="card_evidencias container-fluid"  style="display: "  id="collapseExample">
	
	<div class="row">
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p1 card">
			<div class="row" style="display:">
				<div class="col-md-12 ">
					<canvas class="canvas" id="evidencia1" onClick="DescargarFtp(1,event)"></canvas>
				</div>
			</div>
		</div>
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p2 card"  >
			<div class="row" style="display:">
				<div class="col-md-12 ">
					<canvas class="canvas" id="evidencia2" onClick="DescargarFtp(2,event)"></canvas>
				</div>
			</div>
		</div>
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p3 card" >
			<div class="row">
				<div class="col-md-12 ">
				<canvas class="canvas" id="evidencia3" onClick="DescargarFtp(3,event)"></canvas>
				</div>
			</div>	
		</div>						  
 </div>
</div>				
			   </td>
	         </tr>
             <tr class="no_posventa">
               <td align="center" valign="top" colspan="2"><img id="ImgVentas" src="../resources/icons/ProgVentas.png" width="35" height="35" title="Sin comentarios" align="absmiddle" onClick="Comentario('V');"><br>
                 <b>VENTAS</b></td>
             </tr>
             <tr class="no_posventa">
               <td>Objetivos</td>
               <td><textarea name="g_obj_ven" readonly class="notas" id="g_obj_ven"></textarea></td>
             </tr>
             <tr >
               <td>Logros</td>
               <td><textarea name="g_log_ven" class="notas" id="g_log_ven"></textarea></td>
             </tr>
           <tr>
		<tr class="no_posventa">           
		  <td>Surtido:</td>
           <td>
            <select id="g_surtido" class="form-control">
             <option value="N" selected>N/R</option>
             <option value="E">Excelente</option>
             <option value="B">Bueno</option>
             <option value="R">Regular</option>
            </select>
            <input type="text" id="t_surtido" class="form-control" maxlength="500" placeholder="Comentario Surtido">
           </td>
	   </tr>

          <tr class="no_posventa">    
           <td>Servicio:</td>
           <td>
            <select id="g_servicio" class="form-control">
             <option value="N" selected>N/R</option>
             <option value="E">Excelente</option>
             <option value="B">Bueno</option>
             <option value="R">Regular</option>
            </select>
            <input type="text" id="t_servicio" class="form-control" maxlength="500" placeholder="Comentario Servicio">
           </td>
           </tr>
           <tr class="no_posventa">
           <td>Precio:</td>
           <td>
            <select id="g_precio" class="form-control">
             <option value="N" selected>N/R</option>
             <option value="E">Excelente</option>
             <option value="B">Bueno</option>
             <option value="R">Regular</option>
            </select>
            <input type="text" id="t_precio" class="form-control" maxlength="500" placeholder="Comentario Precio">
           </td>
           </tr>
           <tr class="no_posventa">
           <td>Pidio</td>
           <td>
            <select id="g_pidio" class="form-control">
             <option value="S" selected>SI</option>
             <option value="N">NO</option>
            </select>
            <select id="g_criterio_venta" class="form-control">
                <option value="1">NO SE ENCONTRABA</option>
                <option value="2">NO TIENE FALTANTES</option>
                <option value="3">APLAZO PEDIDO</option>
                <option value="4">PIDE POR TELEFONO</option>
                <option value="5">SALDOS VENCIDOS</option>
                <option value="6">PRECIOS ALTOS</option>
                <option value="7">OTROS</option>
            </select>
           </td>
          </tr>
           <tr >
             <td colspan="2" valign="TOP">
               <fieldset id="enc_pos_venta" > <legend>Pos-venta encuesta</legend>
                 <table width="100%" cellpadding="0" cellspacing="0">
                   <thead>
                     <tr>
                       <td>LLego en el tiempo acordado? (<span class="text-danger">Obligatorio</span>)</td>
                       <td>
                        <select id="llego_pedido" class="form-control">
                          <option value="NR">N/R</option>
                          <option value="S">Si</option>
                          <option  value="N">No</option>
                        </select>
                       </td>
                     </tr>
                     <tr>
                       <td>Lo facturado llego completo? (<span class="text-danger">Obligatorio</span>) </td>
                       <td>
                        <select id="llego_completo" class="form-control">
                          <option value="NR">N/R</option>
                          <option value="S">Si</option>
                          <option  value="N">No</option>
                        </select>
                       </td>

                     </tr>
                     <tr style="display: none">
                       <td>LLego al precio acordado? (<span class="text-danger">Obligatorio</span>)</td>
                       <td>
                         <select id="precio_acordado" class="form-control">
                          <option value="NR">N/R</option>
                          <option value="S">Si</option>
                          <option  value="N">No</option>
                        </select>
                       </td>
                     </tr>
                     <tr>
                        <td>LLego en buen estado? (<span class="text-danger">Obligatorio</span>)</td>
                        <td>
                           <select id="llego_buen_estado" class="form-control">
                                <option value="NR">N/R</option>
                                <option value="S">Si</option>
                                <option  value="N">No</option>
                           </select>
                         </td>
                      </tr>
                    </thead>
                 </table>
               
             </fieldset>
             </td>
           </tr>
        </table>
	   <table width="100%" class="no_posventa">
              <tr>
                  <td align="center" colspan="2">
                   <img id="ImgCartera" title="Sin comentarios" src="../resources/icons/ProgCartera.png" width="35" height="35" align="absmiddle" onClick="Comentario('C');"><br><b>CARTERA</b>
                  </td>
                 </tr>
                 <tr>
                  <td>Objetivos</td>
                  <td><textarea class="notas" id="g_obj_car" readonly></textarea></td>
                 </tr>
                 <tr>
                  <td>Logros</td>
                  <td><textarea class="notas" id="g_log_car"></textarea></td>
                 </tr>
              <tr>
                <td>Recaudo:</td>
               <td>
               
                 <select id="g_recaudo" class="form-control">
                 
                  <option value="S" selected>SI</option>
                  <option value="N">NO</option>
                 </select>
                 <select id="g_criterio_cartera" class="form-control">
                    <option value="1">NO TIENE DINERO</option>
                    <option value="2">NO SE ENCONTRABA</option>
                    <option value="3">NO TIENE CHEQUERA</option>
                    <option value="4">CONSIGNA</option>
                    <option value="5">APLAZA PAGO</option>
                    <option value="6">NO TIENE VENCIMIENTO</option>
                 </select>
               </td>
              </tr>
              <tr>
               <td>Tipo de Recaudo:</td>
               <td>
                 <select id="TipoRecaudo" class="form-control">
                  <option value="N" selected>N/R</option>
                  <option value="E">Efectivo</option>
                  <option value="H">Cheque</option>
                  <option value="C">Consignación</option>
                 </select>
               </td>
              </tr>
             </table></td>
  </tr>
  <tr class="no_posventa">
  <td align="center"><img id="ImgJuridica" src="../resources/icons/ProgJuridica.png" title="Sin comentarios" width="35" height="35" align="absmiddle" onClick="Comentario('J');"><br><b>JURIDICA</b></td>
  </tr>
  <tr class="no_posventa">
  <td>
   <table width="100%">
     <tr><td>Objetivos:</td><td><textarea class="notas" id="g_obj_jur" readonly></textarea></td></tr>
     <tr><td>Logros:</td><td><textarea class="notas" id="g_log_jur"></textarea></td></tr>
   </table>
  </td>
  </tr>
  <tr class="no_posventa">
  <td align="center" colspan="2"><img id="ImgGerente" title="Sin comentarios" src="../resources/icons/ProgComentario.png" width="35" height="35" align="absmiddle" onClick="Comentario('G');"><br><b>GERENCIAL</b></td>
  </tr>
  </tbody>
</table>
</div>
    <div id="CVentas"  ><textarea id="g_comentario_ventas" class="notas_g" readonly></textarea></div>
    <div id="CCartera" ><textarea id="g_comentario_cartera" class="notas_g" readonly></textarea></div>
    <div id="CGerente" ><textarea id="g_comentario_gerente" class="notas_g" readonly></textarea></div>
    <div id="CJuridica"><textarea id="g_comentario_juridica" class="notas_g" readonly></textarea></div>
</body>
</html>-->