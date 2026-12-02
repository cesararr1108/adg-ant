<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
    require("../models/funciones.php");
    session_start();
    Redireccionar();
?>
<!doctype html>
<html class="no-js" lang="es">
   <head>
      <meta http-equiv="Expires" content="0">
      <meta http-equiv="Last-Modified" content="0">
      <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
      <meta http-equiv="Pragma" content="no-cache">
      <meta charset="utf-8" content="" http-equiv="content-type">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>ADG </title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <link href="../resources/css/bootstrap.min.css" rel="stylesheet">
  <link href="../resources/css/start/jquery-ui-1.9.2.custom.css" type="text/css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="../resources/css/admin_theme/vendor.css?<?php  echo(rand()); ?>" >
  <link href="../resources/css/style_menu_items.css?<?php  echo(rand()); ?>" rel="stylesheet">
<link href="../resources/css/Generales.css?<?php  echo(rand()); ?>" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="../lib/SweetAlert/sweet-alert.css" />
<link href="../resources/icons/adg_logo.PNG" rel="shortcut icon">
<link href="../resources/css/ListaResponsive.css?<?php  echo(rand());?>" rel="stylesheet">
 <link href="../resources/css/admin_theme/app-blue.css?<?php  echo(rand()); ?>" rel="stylesheet"/> 
 <link href="../resources/fontawesome/css/all.css" rel="stylesheet">
		<style>
			.img-responsive{
				width: 700px;
			}
			.close_dtos_exclusivos{
				width: 25px; 
				height: 25px; 
				border:2px solid #C7C7C7; 
				border-radius: 50%;
				top: 5px; 
				right: 1.2em;
				display: flex; 
				justify-content: center;
				align-items: center;
				color: #C7C7C7;
				position: fixed; 
				font-weight: 600
			}
			.close_dtos_exclusivos:hover{
				font-weight: bolder;
				border:2px solid #EAEAEA; 
				color: #EAEAEA;
			}
			.body_modal_dtos_exclusivos{
			  width:700px;
			  background-color:transparent !important;
			  box-shadow:none; 
			  border: none; padding: none;
			}
			#modal_dtos_exclusivos{
				background-color: transparent !important; box-shadow:none; border: none;
			}
			.body_modal_dtos_exclusivos.modal-content{
				
			    background-color: transparent !important;
				box-shadow:none; 
				border: none; 
				margin-left: 1em;
				margin-right: 1em;
			}
			
		</style>
    </head>
<body>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_DepId"]))  {echo  $_SESSION["ses_DepId"]; }?>"    id="DepId"  readonly />
<input type="hidden" value="<?php if(!empty($_SESSION["ses_Id"]))     {echo  $_SESSION["ses_Id"]; }?>"       id="IdUser" readonly />
<input type="hidden" value="<?php if(!empty($_SESSION["ses_RolesId"])){echo  $_SESSION["ses_RolesId"];} ?>"  id="Rol"    readonly />
<input type="hidden" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>"   id="org"    readonly/>
<input type="hidden" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo $_SESSION["ses_OfcVentas"];} ?>"   id="oficina"    readonly/>	
<input type="hidden" value="<?php if(!empty($_GET["mod"])){ echo $_GET["mod"];}else{echo 0;} ?>" id="grupo" readonly>
<input type="hidden" value="<?php if(!empty($_GET["eve"])){ echo $_GET["eve"];}else{echo 0;} ?>" id="AbrirVentas" readonly>
<input type="hidden" value="" id="clase" readonly />

<header class="header">
	
<div class="modal fade bd-example-modal-lg modal_list_evaluaciones_pendientes p-1" style="margin: 30px;" tabindex="-1" role="dialog"   >
  <div class="modal-dialog " style="width: 100%">

    <div class="modal-content p-1">
	 <div class="modal-dialog text-center">
	 	<h4><b>EVALUACIONES DE DESEMPEÑO</b></h4>
	 </div>
    <div class="result_list_evaluaciones_pendientes" style="padding: 20px"></div>
	<br>
	 <button type="button" class="btn btn-danger"  style="margin: 20px" data-dismiss="modal">Cerrar</button>
    </div>
  </div>
</div>	
	
   <div class="header-block-collapse" >
      <button class="collapse-btn  " id="sidebar-collapse-btn" onClick="volver()">
       <i class="fas fa-home" style="font-size:36px"></i>
      </button>           
    </div>
    <div class="header-block header-block-buttons" style="margin-left:0px; "> 
      <span class="mod_select"></span> <!--nombre del modulo-->
    </div>
    <div class="header-block header-block-nav">
     <ul class="nav-profile">
	<!--	<li class="profile dropdown" id="li_evaluaciones_desempenio" style="display: none"  >
             <a id="" href="#"  style="text-align:center; "  class="alert_evaluaciones" data-toggle="dropdown" >
                 <i class="fa fa-list" style="font-size:24px;text-align:center;"></i>
                 <span id="n_evaluaciones_desempenio" class="badge alert-primary" style="font-size: 9px; margin-left: -10px">0 </span> 
				 <p class="nombre_user">EVALUACION</p>
             </a>
              <div class="dropdown-menu profile-dropdown-menu" style="margin-top: -10px; width: 300px" id="">
				  <ul class="list-group border-0 list-group-evaluaciones" >
					  <li class="list-group-item text-center btn "><ins>Ver todas</ins></li>
				  </ul>
              </div>
        </li> 		 
		 -->
        <!--Solo para los mensajes de gestion integrada-->
        <?php 
             if(!empty($_GET["mod"])){ 
                if($_GET["mod"]=='11'){

                  echo '<li class="profile dropdown" id="li_comentarios_doc">
                            <a id="a_cerrar_all" style="text-align:center; cursor:pointer;" href="#" data-toggle="dropdown" >
                              <i class="fas fa-comments-o" style="font-size:24px;text-align:center;"></i>
                              <span id="n_doc_expo" class="badge badge-primary"></span> 
                              <p class="salir">COMENTARIOS</p>
                            </a>
                            <div class="dropdown-menu profile-dropdown-menu" aria-labelledby="dropdownMenu1" id="list_doc_expo">
                            </div>
                        </li>   ';						
                }
             }
          ?>
        <li class="profile dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false" style="text-align :center; cursor:pointer;" >
            <i class="fas fa-map-marker-alt" style="font-size:24px"></i> 
				<?php 
                    if($_SESSION["ses_NumOrg"]==1000){
                       echo '<p id="Org_select" class="nombre_bodega">CM</p>';
                    }else{
                       echo '<p id="Org_select" class="nombre_bodega">ROMA</p>';
                    }
                 ?>
             </a>
             <div class="dropdown-menu profile-dropdown-menu" aria-labelledby="dropdownMenu1">
                <?php 
                     if($_SESSION["ses_RolesId"]==1){
                         if($_SESSION["ses_NumOrg"]==1000){
                            echo '<a class="dropdown-item"  onclick="cambiarOrg(1000,this,1)" href="#"><i id="i_org1" class="fas fa-check">CM</i></a>';
                            echo '<div class="dropdown-divider"></div>';
                            echo '<a class="dropdown-item"  onclick="cambiarOrg(2000,this,1)" href="#"><i id="i_org2" class="fas icon">ROMA</i></a>';
                         }else{
							echo '<a class="dropdown-item"  onclick="cambiarOrg(1000,this,1)" href="#"><i id="i_org1" class="fas icon">&nbsp;CM</i></a>';
							echo '<div class="dropdown-divider"></div>';
							echo '<a class="dropdown-item"  onclick="cambiarOrg(2000,this,1)" href="#"><i id="i_org2" class="fas fa-check icon">ROMA</i></a>';
						  }
                      }else{
						  if($_SESSION["ses_NumOrg"]==1000){
							echo '<a onclick="cambiarOrg(1000,this,1)" href="#"><i id="i_org1" class="fas fa-check">CM</i></a>';
						  }else{
							echo '<a onclick="cambiarOrg(2000,this,1)" href="#"><i id="i_org2" class="fas fa-check">ROMA</i></a>';
						  }
					   }
                ?>
             </div>
        </li>
        <li class="profile dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false" style="text-align :center; cursor:pointer;" >
            <i class="fas fa-user" style="font-size:24px;text-align:center;"></i>
				<?php
                    if(!empty($_SESSION["ses_Login"])){
                        echo "<p class='nombre_user'>".$_SESSION["ses_Login"]."</p>";
                    }
                ?>
            </a>
            <div class="dropdown-menu profile-dropdown-menu" aria-labelledby="dropdownMenu1">
                <a class="dropdown-item" href="#" id="change_pass"> <i class="fas fa-key icon"></i> Cambiar Clave </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="../models/Logout.php"> <i class="fas fa-power-off icon"></i> Salir </a>
            </div>
        </li>
        <li class="profile dropdown">
            <a id="a_cerrar_all" style="text-align:center; cursor:pointer;" href="Menu.php">
              <i class="fas fa-reply" style="font-size:24px;text-align:center;"></i>
              <p class="salir">VOLVER</p>
            </a>  
        </li>   
     </ul>
    </div>
</header>
	
<div class="modal fade"  id="modal_dtos_exclusivos" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg img-responsive mg body_modal_dtos_exclusivos" >
    <div class="modal-content" >  
		   <div class="btn close_dtos_exclusivos" data-dismiss="modal" aria-label="Close" >X</div>
			<center>
			  <img  class="img-responsive"src="../resources/imagenes_eventos/dtos_exclusivos_marzo_2023.png" />
		    </center>
		</div>     
    </div>
  </div>
	
	
<div class="center-block" id="carrusel"></div>

 <div class="modal fullscreen-modal fade bd-example-modal-lg" id="DialogDocExpo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg"  role="document">
        <div class="modal-content">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
             <h4 class="modal-title text-center">COMENTARIOS PARA DOCUMENTOS EN EXPOSICION</h4>
            </div>
            <div class="container">
            <div class="row">
               <div class="col-md-12">
                 <span id="nomb_adjunto"></span>
                  
                <a id="adjunto" target="_blank" ><img  src="../resources/icons/pdf.png" class="img-responsive"  />Descargar PDF</a> 
              </div>
            
            </div>
            <br>
            <div class="row">
                <div class="col-md-8">
                    <textarea type="text" class="form-control" id="comentario" placeholder="Escriba aqui su comentario"  ></textarea>
                </div>
                <div class="col-md-1">
                      <button class="btn btn-success m-1" id="BtnComentar">Comentar</button>
                </div>
            </div>
            </div>
            <input type="hidden" id="id_documento" />
            <div class="modal-body" id="ModalBody" >
               <div id="Listado_comentarios" style="max-height: 400px; overflow: auto">
              
              </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
 </div>	
	

<div  class="section-modal modal fade" id="iframe" tabindex="-1" role="dialog" aria-hidden="true">
   <div class="barra_iframe" id="cerrar_iframe"><i class="fas fa-power-off" title="Cerrar"></i><span>Cerrar</span></div>
    <iframe id="MyIframe" class="ContiFrame" frameborder="0" width="100%" ></iframe>
</div>

        
  <div id="CambiarCont" style="display:none">
   <table class="form" width="100%" align="center" style="margin:0 auto">
     <thead>
       <tr>
          <th colspan="2">CAMBIAR CONTRASEÑA</th>
       </tr>
     </thead>
     <tbody>
        <tr>
           <td width="30%">USUARIO</td>
           <td><span><?php  if(!empty($_SESSION["ses_Usuario"]) ){ echo utf8_encode($_SESSION["ses_Usuario"]); } ?> </span></td>
          
        </tr>
        <tr> 
            <td width="30%">CONTRASEÑA ACTUAL*</td>
            <td><input type="password" class="InputG"  id="passact" ><span id="err1" class="err_conf"></span></td>
          
        </tr>
        <tr>
            <td width="30%">NUEVA CONTRASEÑA*</td>
            <td><input type="password" class="InputG"  id="passnew" ><span id="err2" class="err_conf"></span></td>
           
        </tr>
        <tr>
            <td width="30%">CONFIRMAR CONTRASEÑA*</td>
            <td><input type="password" class="InputG"  id="passconf" ><span id="err3" class="err_conf"></span></td>    
        </tr>

        <tr>
           <td colspan="2"><h4 style="border:1px solid #F0C2C3; background-color:#EB999B;color:#ffffff; padding:5px; font-size:10px; font:'Gill Sans', 'Gill Sans MT', 'Myriad Pro', 'DejaVu Sans Condensed', Helvetica, Arial, sans-serif;">*RECUERDE QUE AL CAMBIAR LA CONTRASEÑA SE CERRARÁ AUTOMATICAMENTE LA SESIÓN DEL SISTEMA*</h4></td>
        </tr>
        <tr>
           <td colspan="2"><button class="btn_general GuardarG" id="guardarpass">Guardar</button></td>
        </tr>
     </tbody>
   </table>
</div>   
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script  src="../lib/js/jquery-ui-1.9.2.custom.js" type="text/javascript"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../lib/js/jquery.appear.js"></script>
<script type="text/javascript" src="../lib/js/jqBootstrapValidation.js"></script>
<script type="text/javascript" src="../lib/js/modernizr.custom.js"></script>
<script src="../lib/SweetAlert/sweet-alert.min.js"   type="text/javascript" ></script>
<script src="../lib/js/funciones.js?<?php  echo(rand()); ?>"    type="text/javascript"></script>
<script src="../lib/js/servicios.js?<?php  echo(rand()); ?>"    type="text/javascript"></script>
<script src="../lib/js/admin_theme/app.js"  type="text/javascript"></script>
<script src="../controllers/Contenido.js?<?php  echo(rand()); ?>" type="text/javascript"></script>
<script src="../resources/fontawesome/js/all.min.js"></script>
</body>

</html>