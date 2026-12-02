<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
	<link rel="shortcut icon" href="../resources/icons/adg_logo.PNG">
<meta charset="utf-8">
<title>Retroalimentacion de gestion comercial y contact center</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
<link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
<link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
<link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
<link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>
<link rel="stylesheet" href="../lib/SweetAlert2/SweetAlert2.css" />
  <style>
    .range-indicators {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
    }

    .range-indicator {
      position: relative;
      width: 10px;
      height: 10px;
      background-color: #007bff;
      border-radius: 50%;
      cursor: pointer;
    }
  </style>

</head>
	
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script src="../lib/SweetAlert2/SweetAlert2.js"></script>
<script src="../lib/js/servicios.js"></script>
<body class="bg-light">
	<input type="hidden" id="id" value="<?php echo $_GET["id"];  ?>" />
	<input type="hidden" id="promedio" readonly value="<?php echo $_GET["p"];  ?>" />
	<div class="container ">
	  <div class="card shadow p-2">
		 <div class="card-title"><h3><i class="fa-solid fa-comments m-1"></i>Retroalimentacion de la evaluación de la gestion</h3> </div>
		  <div class="card-body">
			  <div class="row">
			  	<div class="col-12">
				  <h4>Calificacion promedio <span id="span_p"></span></h4>  
				</div>
			  </div>
		  	  <div class="row">
			    <div class="col">
                <div class="row mb-5">
                  <label class="col-sm-4 col-form-label">Indica el grado de satisfaccion de la puntuación obtenida</label>
                  <div class="col-sm-5 mb-2">
					  
                    <div class="row">
						<div class="col-6 text-left">Desacuerdo</div>
						<div class="col-6 text-right">Excelente</div>
                   </div>
					  <div class="row">
					  	<div class="col-12">
                      <label for="customRange2" class="form-label"></label>
                      <input type="range" class="form-range form-control btn" min="0" max="5" step="1" id="customRange2" value="0">
						</div>
					  </div>
                  </div>
				   <div class="col-sm-3 mb-2">
					  <div class="d-flex align-items-center justify-content-center" id="icono-respuesta">
						 
					   </div>
					  <br>
					  <h4 id="des-respuesta" class="text-center text-danger"></h4>
					</div>
                </div>
				</div>
			  </div>
			  <div class="row mb-2">
			  	<div  class="col-sm-4">Comentarios</div>
				<div class="col-sm-8">
				   <textarea class="form-control alert-warning" id="comentario" maxlength="255"></textarea>  
				</div>
			  </div>
			  <div class="row pt-2">
			  	<div class="col-sm-12"><button class="btn btn-primary btn-block " id="guardar">Enviar <i class="fa-regular fa-floppy-disk m-1"></i></button></div>
			  </div>
		  </div>
	  </div>
	</div>
	<script>
	
		niveles =[
			{ icono:'<i class="fa-regular fa-face-sad-tear fa-2xl"></i>',color:'text-danger',texto:'Desacuerdo' },
			{ icono:'<i class="fa-regular fa-face-meh fa-2xl"></i>',color:'text-warning',texto:'Sin comentarios' },
			{ icono:'<i class="fa-regular fa-face-smile-wink fa-2xl"></i>',color:'text-info',texto:'Aceptable' },
			{ icono:'<i class="fa-regular fa-face-laugh-beam fa-2xl"></i>',color:'text-primary',texto:'Bueno' },
			{ icono:'<i class="fa-regular fa-face-grin-hearts fa-2xl"></i>',color:'text-success',texto:'Excelente' },
		];
		
		const   validar = async()=>{
		   
			data={
			 link : '../models/GestionCoordinador_contact.php',
			  op:'V_RETRO',
			  id:$("#id").val()
		 }
		
		$("button,input,textarea").attr("disabled",true);
		resp =await enviarPeticion(data);
		   console.log(resp)
		$("button,input,textarea").attr("disabled",false);	
		   
		 
		if(!resp.ok){
			$("body").html("");
			alert(resp.mensaje);
			
				   setTimeout(function(){
						 window.close(); 
					  },2000)
			return ;
			
	     }
		   
		if(resp.retro==1){
			$("body").html("");	
			alert("Ya se realizo una retroalimentacion a esta evaluación");
			  
				   setTimeout(function(){
						 window.close(); 
					  },2000)
			return;
	    }	
		}
		
	   $( function () {

		   validar();
		   
		  prom =(parseFloat($("#promedio").val()/2024)).toFixed(2) 
		  $("#span_p").text(prom); 
		   
		  const customRange2 = $('#customRange2');
		  const iconoRespuesta = $('#icono-respuesta');
		  const desRespuesta = $('#des-respuesta');

		  customRange2.on('input', function () {
			let valor = parseInt($(this).val());
			
			  if(valor==0){
				 iconoRespuesta.html('');
				 desRespuesta.text('');
				 return ;
		      }
			  
			  if(valor>0){
				 valor =valor-1 
			  }
			const nivelSeleccionado = niveles[valor];
			  
			  if(valor==1){
				 $("#comentario").attr("disabled",true);
			}else{
				$("#comentario").attr("disabled",false);
			}
			  
			  desRespuesta.removeClass()
			// Actualizar el ícono y el texto según el nivel seleccionado
			iconoRespuesta.html(nivelSeleccionado.icono).removeClass('text-danger text-info text-warning text-primary text-success').addClass(nivelSeleccionado.color);
			desRespuesta.text(nivelSeleccionado.texto).addClass(nivelSeleccionado.color).addClass('text-center');
		  });
		   
		   
		   $("#guardar").click(async function(){
			   
			   try{
				   id			= $("#id").val();
				   calificacion	= $('#customRange2').val();
				   comentario 	= $("#comentario").val();

				   if(id>0){

					   data={
						   link : '../models/GestionCoordinador_contact.php',
						   op:'U_GES',
						   id,
						   calificacion,
						   comentario
					   }
				   }
				   $("button,input,textarea").attr("disabled",true);
				   resp =await enviarPeticion(data);
				   $("button,input,textarea").attr("disabled",false);
				   if(resp.ok){
					  Swal.fire("Ok","Se envio correctamente las respuestas","success");
					  $("#id").val(0);
					  $('#customRange2').val(0);
					  $('#icono-respuesta').html('');
					  $('#des-respuesta').text('');
					   $("#comentario").val("");
					   setTimeout(function(){
						 window.close(); 
					  },2000)
				   }else{
					   Swal.fire("Error",resp.mensaje,"danger"); 
				   }				   
			   }catch(e){
				   console.error(e);
			   	   $("button,input,textarea").attr("disabled",false);
			   }

		   });
		});
		
		
		
	</script>
 </body>
</html>
