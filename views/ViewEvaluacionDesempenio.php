<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/2512/2512272.png">

<meta charset="utf-8">
<title>Gestion de pedidos</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
<link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
	<link href="../resources/fontawesome-free-6.1.2-web/css/all.css" rel="stylesheet" />
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>

<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
<script type="text/javascript" src="../controllers/viewEvaluacionDesempenio.js?<?php  echo(rand()); ?>"></script>


<style>
	body{
		/*background-color: #EDEDED;*/
	}
	.titulo_bienvenida{
		font-family: 'DynaPuff', cursive;
	}
	
	.titulo_bienvenida_pricipal{ font-size: 48px;}
	.titulo_bienvenida_sub{ font-size: 28px; font-weight: none }
	
	.card{
		-webkit-box-shadow: 10px 11px 48px -23px rgba(107,107,107,1);
		-moz-box-shadow: 10px 11px 48px -23px rgba(107,107,107,1);
		box-shadow: 10px 11px 48px -23px rgba(107,107,107,1);
	}
	.card-link{
		border: 1px solid #B3B3B3
	}
	.form-control{
		border: none !important;
		outline: none !important;
		outline-color: none !important;
		border-bottom: 1px solid #D3D3D3 !important;
		outline-color: none !important;
		color: #6A6A6A
	}
	.form-control-color-border-roma{
		font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", "serif"
	}
	
	.btn-accion{
		border: none;
		-webkit-box-shadow: 10px 0px 5px -10px rgba(0,0,0,0.25);
		-moz-box-shadow: 10px 0px 5px -10px rgba(0,0,0,0.25);
		box-shadow: 10px 0px 5px -10px rgba(0,0,0,0.25);
	}

	input.form-control{
		outline-color: none !important;
		background-color: transparent !important;
		padding-left: none;
		padding-bottom: none;
	}
	
	.consideraciones ul li{
		margin-bottom: 10px;
		padding: 10px;
		text-justify: auto;
	}
	.consideraciones.card{
		padding: 20px
	}
	.pie_pagina{
		color: #7A7A7A
	}
	.texto-loading{
		font-family: 'DynaPuff', cursive;
		color: #006BDC;
		width: 100%;
		height: 200px;
		margin: 0 auto;
		padding-top: 10%;
		font-weight: 200;
		font-size: 28px;
		text-align: center;
		position: fixed;
	}

	.li_parrafo_consideraciones{
		color: #6E6E6E
	}
	.fa-star{
		color: #9B9B9B;
		float: left;
		font-size: 30px;
		width: 20px;
		height: 20px;
		margin: 0 auto;
		margin-right: 19px;
	}
	.fa-star:hover{
		text-shadow: 3px 1px 4px rgba(255,239,74,0.92);
		color: #FFF968;
		cursor: pointer;
	}
	.btn_star{
		margin: 3px;
		display: flex;
	}
	.questions{
		font-size: 18px;
	}
	.questions i{
		margin-right: 3px; 
		font-size: 32px
	}
	.fa-size-large{
		 /*font-size: 29px;*/
	     /*transition: 0.3s; */
		transform: rotate(30deg);
		transition: 0.3s;
		
	}
	
	.comportamiento{
		font-size: 18px;
	}
	.bnt_height{
		height: 60px;
	}
	.leyendas{
	 /*transition: 0.3s*/
	}
	.p_competencia {
		   text-transform: capitalize;

	}

.cbp_tmtimeline {
    margin: 0;
    padding: 0;
    list-style: none;
    position: relative
}

.cbp_tmtimeline:before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #eee;
    left: 20%;
    margin-left: -6px
}

.cbp_tmtimeline>li {
    position: relative
}

.cbp_tmtimeline>li:first-child .cbp_tmtime span.large {
    color: #444;
    font-size: 17px !important;
    font-weight: 700
}

.cbp_tmtimeline>li:first-child .cbp_tmicon {
    background: #fff;
    color: #666
}

.cbp_tmtimeline>li:nth-child(odd) .cbp_tmtime span:last-child {
    color: #444;
    font-size: 13px
}

.cbp_tmtimeline>li:nth-child(odd) .cbp_tmlabel {
    background: #f0f1f3
}

.cbp_tmtimeline>li:nth-child(odd) .cbp_tmlabel:after {
    border-right-color: #f0f1f3
}

.cbp_tmtimeline>li .empty span {
    color: #777
}

.cbp_tmtimeline>li .cbp_tmtime {
    display: block;
    width: 23%;
    padding-right: 70px;
    position: absolute
}

.cbp_tmtimeline>li .cbp_tmtime span {
    display: block;
    text-align: right
}

.cbp_tmtimeline>li .cbp_tmtime span:first-child {
    font-size: 15px;
    color: #3d4c5a;
    font-weight: 700
}

.cbp_tmtimeline>li .cbp_tmtime span:last-child {
    font-size: 14px;
    color: #444
}

.cbp_tmtimeline>li .cbp_tmlabel {
    margin: 0 0 15px 25%;
    background: #f0f1f3;
    padding: 1.2em;
    position: relative;
    border-radius: 5px
}

.cbp_tmtimeline>li .cbp_tmlabel:after {
    right: 100%;
    border: solid transparent;
    content: " ";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
    border-right-color: #f0f1f3;
    border-width: 10px;
    top: 10px
}

.cbp_tmtimeline>li .cbp_tmlabel blockquote {
    font-size: 16px
}

.cbp_tmtimeline>li .cbp_tmlabel .map-checkin {
    border: 5px solid rgba(235, 235, 235, 0.2);
    -moz-box-shadow: 0px 0px 0px 1px #ebebeb;
    -webkit-box-shadow: 0px 0px 0px 1px #ebebeb;
    box-shadow: 0px 0px 0px 1px #ebebeb;
    background: #fff !important
}

.cbp_tmtimeline>li .cbp_tmlabel h2 {
    margin: 0px;
    padding: 0 0 10px 0;
    line-height: 26px;
    font-size: 16px;
    font-weight: normal
}

.cbp_tmtimeline>li .cbp_tmlabel h2 a {
    font-size: 15px
}

.cbp_tmtimeline>li .cbp_tmlabel h2 a:hover {
    text-decoration: none
}

.cbp_tmtimeline>li .cbp_tmlabel h2 span {
    font-size: 15px
}

.cbp_tmtimeline>li .cbp_tmlabel p {
    color: #444
}

.cbp_tmtimeline>li .cbp_tmicon {
    width: 40px;
    height: 40px;
    speak: none;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    font-size: 1.4em;
    line-height: 40px;
    -webkit-font-smoothing: antialiased;
    position: absolute;
    color: #fff;
    background: #46a4da;
    border-radius: 50%;
    box-shadow: 0 0 0 5px #f5f5f6;
    text-align: center;
    left: 20%;
    top: 0;
    margin: 0 0 0 -25px
}

@media screen and (max-width: 992px) and (min-width: 768px) {
    .cbp_tmtimeline>li .cbp_tmtime {
        padding-right: 60px
    }
}

@media screen and (max-width: 65.375em) {
    .cbp_tmtimeline>li .cbp_tmtime span:last-child {
        font-size: 12px
    }
}

@media screen and (max-width: 47.2em) {
    .cbp_tmtimeline:before {
        display: none
    }
    .cbp_tmtimeline>li .cbp_tmtime {
        width: 100%;
        position: relative;
        padding: 0 0 20px 0
    }
    .cbp_tmtimeline>li .cbp_tmtime span {
        text-align: left
    }
    .cbp_tmtimeline>li .cbp_tmlabel {
        margin: 0 0 30px 0;
        padding: 1em;
        font-weight: 400;
        font-size: 95%
    }
    .cbp_tmtimeline>li .cbp_tmlabel:after {
        right: auto;
        left: 20px;
        border-right-color: transparent;
        border-bottom-color: #f5f5f6;
        top: -20px
    }
    .cbp_tmtimeline>li .cbp_tmicon {
        position: relative;
        float: right;
        left: auto;
        margin: -64px 5px 0 0px
    }
    .cbp_tmtimeline>li:nth-child(odd) .cbp_tmlabel:after {
        border-right-color: transparent;
        border-bottom-color: #f5f5f6
    }
}

.bg-green {
    background-color: #50d38a !important;
    color: #fff;
}

.bg-blush {
    background-color: #ff758e !important;
    color: #fff;
}

.bg-orange {
    background-color: #ffc323 !important;
    color: #fff;
}

.bg-info {
    background-color: #2CA8FF !important;
}
.progreso-evaluacion{
		
  position: -webkit-sticky;
  position: sticky;
  top: 15px;

  	
}

.i_check{
		border:1px solid black;
		border-radius: 50%;
		height: 40px;
		width: 50px;
		line-height: 40px;
		text-align: center;
		padding: 5px;
		z-index: 5000
}
.i_check i{
	margin: 0 auto;
	font-size: 22px;
	
}

.text-dark-50{
	color: #BDBDBD;
}
/* barra de progreso */
.barra_statica{
	position: fixed;
	top:2%;
	z-index:100; background-color: #FFFFFF
}	
.timeline-3  li{
	padding: 1px;
	list-style: none;
	margin-left: -20px !important;
}
button{
	z-index:100
}
	.table-seg-evaluaciones tbody td{
		font-size: 0.7em
	}
</style>
<script>


</script>
</head>

<body >
	
<div class="barra_statica" style="border: 1px solid black">

</div>	
	

<div class="row row_leyendas" style="height:110px;display:none; z-index: 100; position: fixed">
	<div class="col-12 p-2 m-0" style="width:90%">
		<div class="alert leyendas p-1" style="margin-right:20px; margin-left: 20px;"></div>
	</div>
	<br>
	<br>
</div>	

<div id="loading_evaluacion">
	<div class="texto-loading" >Cargando los datos ...</div>
	<img src="../resources/images/loading_evaluacion.gif" class=""  style="margin: 0 auto; display: block;width: 50%; ">		
</div>	
	
<div class="card">
	<div class="alert alert-danger" style="display: none" id="div_evaluacion_resulta">
		<h4 class="text-center">Esta evaluacion ya fue respondida </h4>
		<small id="alert_fecha_respuesta"></small>
	</div>
</div>	
	
<div class="m-3 p-4" style="display: none" id="div_sin_resultados">

	<center>
		<h4 class="text-center">Sin resultados!</h4>
		<img src="../resources/images/sin_resultados.png" class="img-fluid " >
	</center>
</div>	
	

<div class="card container-fluid" id="window_errors" style="width: 70%;margin: 0 auto;display:none">
<br>
	<h1 class="text-danger text-center">ALGO SALIO MAL!</h1>
	<center> <img src="../resources/images/error_send_resp_evaluacion.jpg" style="height: 400px;display: flex" class="img-fluid" > </center>	
	<button class="btn alert-danger p-2" style="margin-top: -20px" id="volver_intentar">
		<i class="fa fa-arrow-left"></i>
		VOLVER A INTENTAR</button>
	<br>
</div>	


	<div class="row">
		
		<div class="column-progreso-evaluacion " style="display: none;">
			<div class="progreso-evaluacion">
			   <h4 style="margin-left: 1.2rem;"><i class="fa fa-running p-1"></i>Progreso</h4>
			   <ul class="timeline-3 items_progreso_encuesta " ></ul>			
			</div>
		</div>
		<div class="col-12 column-evaluacion">

		  <div class="container-paginas container " style="display: none; min-width:770px !important;padding: 30px;">
			<br>
			<div class="" style=" display: grid" id="view_errors" >

				<h1 class="p-1 m-1 text-center " style="font-family: 'DynaPuff', cursive;color: #F39335">LO SENTIMOS!</h1>
				<div class="card-title text-center p-2 des_error_load_evaluacion" style="color: #7C7C7C; font-size: 14px">Error al cargar los datos</div>
				
				<img src="../resources/images/error_load_evaluacion.jpg" class="img-fluid"  style="width: 50%;margin: 0 auto; display: flex" />
				<a href="#"  class="btn-link text-danger p-1 text-center salir"><b>Salir</b></a>
			</div>

			<div class="paginas active" id="pag_1" style="display: none">

				<div class="row">

					<div class="col-5">
						<div class="">
							<h2 class="text-center text-primary titulo_bienvenida titulo_bienvenida_pricipal" c>Hola!</h2>
							<div class="card-title titulo_bienvenida_sub text-center"><h6 id="nombres_evaluado"></h6></div>
						</div>
						<img src="../resources/images/bienvenida_evaluacion.png" class="img-fluid"   />
						<hr>
						<div class="row">
							<br>
							<br>
							<br>
							<div class="col-2"></div>
							<div class="col-4"><img src="../resources/images/LogoRoma.png" style="width: 55%; height: 87%; margin: 0px auto; display: block" class="img-fluid" /></div>
							<div class="col-4"><img src="../resources/images/LogoCMFact.png" class="img-fluid" style="width: 55%; height: 87%;margin: 0px auto; display: block" /></div>

						</div>
					</div>
					<div class="col-7">

					 <div class="card m-1"  > 

						 <div class="card-body" >
							<h5 class="card-title text-left"><span id="tipo_evaluacion">EVALUACION</span> DE DESEMPEÑO #<span id="numero_eva"></span></h5>
							<h6 class="card-subtitle mb-2 text-muted p-2 ">En calidad de <b><span id="en_calidad"></span></b></h6>
							<p class="card-text"><b>*</b>A continuación encontraras datos basicos de tu usuario, por revisa cuidadosamente y si estas de acuerdo , empecemos!</p>
							 <br>
							 <div class="form-row" id="div_persona_evaluar">
								 <div class="form-group col-md-12">
									 <p>Evaluaras a </p>
									 <p><h5 id="persona_evaluar"></h5></p>
								 </div>
							 </div>
							  <div class="form-row">
								  <div class="form-group col-md-12">
										<label for="nombres">Cargo</label>
										 <input type="text" readonly class="form-control form-control-color-border-roma" id="cargo" >
								  </div>
							  </div>
							  <div class="form-row">
								<div class="form-group col-md-6">
								  <label for="nombres">Nombres</label>
								  <input type="text" readonly class="form-control form-control-color-border-roma" id="nombres" >
								</div>
								<div class="form-group col-md-6">
								  <label for="apellidos">Apellidos</label>
								  <input type="text" readonly class="form-control form-control-color-border-roma" id="apellidos">
								</div>
							  </div>
							  <div class="form-row">
								<div class="form-group col-md-6">
								  <label for="nombres">Rol</label>
								  <input type="text" readonly class="form-control form-control-color-border-roma" id="rol" >
								</div>
								<div class="form-group col-md-6">
								  <label for="apellidos">Proceso al que perteneces</label>
								  <input type="text" readonly class="form-control form-control-color-border-roma" id="proceso">
								</div>
							  </div>
							  <div class="form-row">
								<div class="form-group col-md-6">
								  <label for="nombres">Oficina</label>
								  <input type="text" readonly class="form-control form-control-color-border-roma" id="oficina" >
								</div>
								<div class="form-group col-md-6">
								  <label for="apellidos">Organización</label>
								  <input type="text" readonly class="form-control form-control-color-border-roma" id="organizacion">
								</div>
							  </div>

							  <br>
							<button class="card-link btn 
										   btn-primary
										   btn-accion next"
									onclick="tabPages(this,1)"
									>Siguiente <i class="fa fa-arrow-right"></i></button>
						  </div>
						</div>			

					</div>
				</div>	

			</div>

			 <div class=" paginas" style="display: none" id="pag_2">

				<div class="row">
					<div class="col-4">
						<h4 class="text-primary text-center p-1 m-1">
							Aspectos importantes a tener encuenta  previamente
						</h4>
						<br>
						<hr>
						<img src="../resources/images/encuesta_consideraciones.jpg"  class="img-fluid">
					</div>
					<div class="col-8">
					 <div class="card consideraciones">
						<br>
						<p>
						  <b>Tipos de Competencias:</b> Existirán 2 tipos de competencias: Corporativas y por el  Rol del Cargo
						</p>

						<p>
							<b class="text-center">Parámetros de Calificación  de las compentencias:  de 5 (excelente) a 1 (deficiente):</b>
						</p>
						<ul>
							<li >
								<b >(1): Deficiente (Se evidencia en un 0% de veces):</b>
								<span class="li_parrafo_consideraciones">Presenta nula evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose por fuera  de los parámetros y expectativas de la organización.</span>
							</li>
							<li>
								<b>(2): Insatisfactorio (Se evidencia en un 0,1 a 39.9% de veces):</b>
								<span class="li_parrafo_consideraciones">
									 Presenta una escasa evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose muy por debajo de los parámetros y expectativas de la organización.
								</span>

							</li>
							<li>
								<b>(3):Aceptable (Se evidencia en un 40% a un 79,9% de veces ):</b>
								<span class="li_parrafo_consideraciones">Presenta una esporádica evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose dentro de  los mínimos parámetros y expectativas de la organización.
								</span>


							</li>
							<li>
								<b>(4): Bueno (Se evidencia en un 80% al 95% de  veces): </b>
								<span class="li_parrafo_consideraciones">Presenta una sólida y constante evidencia del comportamiento asociado a la competencia evaluada en su desempeño, encontrándose  dentro de los parámetros y expectativas de la organización
								</span>

							</li>

							<li>
								<b>(5):  Excelente ( Se evidencia en un 95,1%  a 100% de veces):</b>
								<span class="li_parrafo_consideraciones">
									Presenta una permanente evidencia del comportamiento asociado a la competencia  evaluada en su desempeño, superando  los parámetros y expectativas de la organización. Produce resultados mas allá de lo esperado agregando valor.
								</span>


							</li>
						</ul>	
						 <div class="row">
							<div class="col-7 col-outset-4">

								<button  class="card-link 
												btn btn-light  
												btn-accion 
												atras"
										onclick="tabPages(this)"
										><i class="fa fa-arrow-left m-1"></i>Atras</button>
								<button class=" card-link btn 
												btn-primary 
												btn-accion next"
												onclick="tabPages(this,2)"
										>Siguiente <i class="fa fa-arrow-right"></i></button> 
							</div>
						 </div>

					</div>			

					</div>
				</div>
			</div>

		</div><!-- CONTECT  -->		
		
		</div>
	</div>



	
<div class="" id="loading" style="width: 45% ;  display: none; margin:0 auto">
	<img src="../resources/images/enviando_respuestas_evaluacion.gif" style=" max-width: 100%;
 max-height: 100%;" >
	<h4 class="text-center text-warning" style="margin-top:-60px " >Enviando...</h4>
</div>

<div class="gracias p-1 card" style="width: 40%; display:none;margin: 0 auto; min-width:300px">
	<br>
	<div class="row">
		<div class="col-12"><h1 class="titulo_bienvenida  text-primary text-center" style="font-size:12vh; white-space: pre;" >GRACIAS</h1></div>
	</div>
	<div class="row">
		<div class="col-3">
		
		</div>
		<div class="col-6"> 
			
			<p class="text-center" style="font-size:18px" >Ha terminado con exito la evaluación</p>
			<img src="../resources/images/fin_evaluacion.jpg" class="img-fluid m-2" style="margin-top:-100px"  >
			<center><button class="btn btn-danger P-2 salir">SALIR</button></center>
		
		</div>
		<div class="col-3">

		</div>
	</div>
</div>
</body>
</html>
