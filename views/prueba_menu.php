<?php 
    require("../models/funciones.php");
    session_start();
    Redireccionar();
?>
<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>ADG</title>

        <!-- Bootstrap Core CSS -->
        <link href="../resources/css/bootstrap.min.css" rel="stylesheet">

        <!-- Font Awesome CSS -->
        <link href="../resources/css/menu/font-awesome.min.css" rel="stylesheet">
		
		<!-- Custom CSS -->
        <link href="../resources/css/animate.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../resources/css/style_menu_items.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href='http://fonts.googleapis.com/css?family=Lobster' rel='stylesheet' type='text/css'>

        <!-- Template js -->
        <script src="../lib/js/jquery-2.1.1.min.js"></script>
        <script src="../lib/js/bootstrap.min.js"></script>
        <script src="../lib/js/jquery.appear.js"></script>
        <!--<script src="../lib/js/contact_me.js"></script>-->
        <script src="../lib/js/jqBootstrapValidation.js"></script>
        <script src="../lib/js/modernizr.custom.js"></script>
        <script src="../lib/js/script_menu_items.js"></script>

        <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
     
  </head>    
<body>
 
<!-- <section class="container-fluid" style="height:200px; background-color:#3CE383">
   <div class="row">
      <div  class=" col-md-12">
          		
      </div>
   </div>
 </section>-->
  <!-- Start Logo Section -->
        <section id="logo-section" class="text-center" style="top:-40px;" >
            <div class="container-fluid" >
                <div class="row">
                   
                    <div class="col-md-12 col-lg-12" >
                        <a href="#">
                        <div class="logo text-center">
                            <h1>A.D.G.</h1>
                            <span>Administración de la gestión digital</span>
                        </div>
                        </a>
                    </div>
              
                   
                </div>
            </div>
        </section>
        <!-- End Logo Section --> 
        
        <!-- Start Main Body Section -->
        <div class="mainbody-section text-center">
            <div class="container">
                <div class="row">
                    
                    <div class="col-md-3">
                        
                        <div class="menu-item blue">
                            <a href="#01" data-toggle="modal">
                                <i class="fa fa-tags"></i>
                                <p>VENTAS</p>
                            </a>
                        </div>
                        
                          <div class="menu-item light-orange">
                                    <a href="Contenido.php?mod=05" data-toggle="modal">
                                        <i class="fa fa-truck"></i>
                                        <p>LOGISTICA</p>
                                    </a>
                            </div>      
                        
                    </div>
                    
                    <!--  COL 2 -->
                    <div class="col-md-3">
                                <div class="menu-item color">
                                    <a href="Contenido.php?mod=02" data-toggle="modal">
                                        <i class="fa fa-cogs"></i>
                                        <p>SISTEMAS</p>
                                    </a>
                                </div>
                             <div class="menu-item purple">
                            <a href="Contenido.php?mod=06" data-toggle="modal">
                                <i class="fa fa-bar-chart"></i>
                                <p>MERCADEO</p>
                            </a>
                        </div>

                                           
                    </div>
                    <!--  col 3 -->
                    <div class="col-md-3">
                        
                        <div class="menu-item light-red">
                            <a href="Contenido.php?mod=03" data-toggle="modal">
                                <i class="fa fa-shopping-cart"></i>
                                <p>COMPRAS</p>
                            </a>
                        </div>
                         <div class="menu-item color">
                            <a href="Contenido.php?mod=07" data-toggle="modal">
                                <i class="fa fa-users"></i>
                                <p>CRM</p>
                            </a>
                        </div>
                       
                    </div>
                    
                      <!--  col 4 -->
                    <div class="col-md-3">
                        <div class="menu-item green">
                            <a href="Contenido.php?mod=04" data-toggle="modal">
                                <i class="fa fa-money"></i>
                                <p>CARTERA</p>
                            </a>
                        </div>
                        
                        <div class="menu-item light-red">
                            <a href="#" data-toggle="modal">
                                <i class="fa fa-map-marker"></i>
                                <p></p>
                            </a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
     


<!-- Start Copyright Section -->
      <!--  <div class="copyright text-center">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div>Design & Developed by <a href="http://www.graygrids.com" target="_blank">GrayGrids</a></div>
                    </div>
                </div>
            </div>
        </div>-->
        <!-- End Copyright Section -->
        
        
        <!-- VENTANA VENTAS -->
        <div class="section-modal modal fade" id="01" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-content" style="background-color:#C0C0C0">
                <div class="close-modal" data-dismiss="modal" >
                   <i class="fa fa-close" style="font-size:36px"></i>
                </div>
                <div class="container-fluid">
                   <nav class="navbar navbar-default sidebar" role="navigation">
                         <div class="container-fluid">
                            <div class="navbar-header">
                              <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                              </button>      
                            </div>
                            <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
                              <ul class="nav navbar-nav">
                                <li class="active"><a href="#">Home<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span></a></li>
                                <li class="dropdown">
                                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Usuarios <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a>
                                  <ul class="dropdown-menu forAnimate" role="menu">
                                    <li><a href="{{URL::to('createusuario')}}">Crear</a></li>
                                    <li><a href="#">Modificar</a></li>
                                    <li><a href="#">Reportar</a></li>
                                    <li class="divider"></li>
                                    <li><a href="#">Separated link</a></li>
                                    <li class="divider"></li>
                                    <li><a href="#">Informes</a></li>
                                  </ul>
                                </li>          
                                <li ><a href="#">Libros<i class="fa fa-check"></i></a></li>        
                                <li ><a href="#">Tags<span class="pull-right hidden-xs showopacity glyphicon glyphicon-tags"></span></a></li>
                              </ul>
                            </div>
                          </div>
                        </nav>
                
                </div>
            </div>
        </div>
        
        <!-- VENTANA SISTEMAS -->
        <div class="section-modal modal fade" id="02" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-content">
                <div class="close-modal" data-dismiss="modal">
                   <i class="fa fa-close" style="font-size:36px"></i>
                </div>
                <div class="container"></div>
            </div>
        </div>
   
           <!-- VENTANA COMPRAS -->
        <div class="section-modal modal fade" id="03" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-content">
                <div class="close-modal" data-dismiss="modal">
                   <i class="fa fa-close" style="font-size:36px"></i>
                </div>
                <div class="container"></div>
            </div>
        </div>
        
                <!-- VENTANA CARTERA -->
        <div class="section-modal modal fade" id="04" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-content">
                <div class="close-modal" data-dismiss="modal">
                   <i class="fa fa-close" style="font-size:36px"></i>
                </div>
                <div class="container"></div>
            </div>
        </div>
        
                <!-- VENTANA LOGISTICA -->
        <div class="section-modal modal fade" id="05" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-content">
                <div class="close-modal" data-dismiss="modal">
                   <i class="fa fa-close" style="font-size:36px"></i>
                </div>
                <div class="container"></div>
            </div>
        </div>
        
        
                <!-- VENTANA MERCADEO -->
        <div class="section-modal modal fade" id="06" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-content">
                <div class="close-modal" data-dismiss="modal">
                   <i class="fa fa-close" style="font-size:36px"></i>
                </div>
                <div class="container"></div>
            </div>
        </div>
          
    </body>
    
</html>