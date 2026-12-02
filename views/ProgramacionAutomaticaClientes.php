<?php session_start(); ?>
<!doctype html>
<html>

<head>
  <meta http-equiv="Expires" content="0">
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <link rel="shortcut icon" href="">
  <meta charset="utf-8">
  <title>Programacion de clientes automaticos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@500&display=swap" rel="stylesheet">
  <link href="../resources/fontawesome-free-6.1.2-web/css/fontawesome.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/v5-font-face.min.css" rel="stylesheet" />
  <link href="../resources/fontawesome-free-6.1.2-web/css/regular.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../resources/select2-bootstrap4-theme/select2-bootstrap4.css">
  <link type="text/css" rel="stylesheet" href="../resources/bootstrap/bootstrap-5.0.2-dist/css/bootstrap.min.css">
  <link type="text/css" rel="stylesheet" href="../resources/plugins/jquery-ui/jquery-ui.css?<?php echo (rand()); ?>" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">
  <link title="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" />
  <link href="../resources/niceadmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../resources/niceadmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="../resources/select2/css/select2.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.4/css/dataTables.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.css">	
  <style>


    html,* {
      font-size: 0.8rem;

    }
    .select2-container{
		   z-index: 9999;
	  }
    .swal2-container {
    z-index: 999999; /* Ajusta este valor según sea necesario */
}


    .carousel-control-next {
      color: #5C5C5C;
      cursor: pointer;
    }

    .carousel-control-prev {
      color: #5C5C5C !important;
      cursor: pointer !important;
    }

    .input-monto {
      padding: 4px;
      border-radius: 5px;
      border: 1px solid #D4DEFF;
      outline-color: none;
      outline: none;
    }

    .data-seguimiento thead th {
      position: sticky;
      top: 0;
      background-color: #D4DEFF;
    }

    .puesto-1 {
      position: sticky;
      top: 0;
    }
    .table-zonas-monto-edit-monto tbody tr td{
      font-size: 0.8rem;
      
    }

    .table-zonas-monto-edit-monto tbody tr td input:focus{
      width: 200px;
    }
	.dataTable thead tr th{
	padding: 1px;;
	background-color: #d5e4ff !important;;
	font-weight: 500;
}
	#TableView tbody tr td{
		font-size: 0.9rem;
		padding: none;
		margin: none;
	}
	#TableView tbody tr td input{
		border: none !important;
		outline: none !important;
		border-radius: none !important;
		padding: 1px !important;
		margin: 0;;
		width: 100%;
		height: 25px;
	}

	.dias_vendedor{
		border-bottom: 2px solid #3049f8 !important;
		background-color: #d5f7ff;
	}
	.dias_televendedor{
		border-bottom: 2px solid #e82bfd;
		background-color: #fdddff;
	}

	#TableView tbody tr td input:focus{
		 background-color: #9fcfff;
		 font-size: 12px;
	}

	.ventas{
	  background-color: aquamarine;
	}
	.televentas{
	  background-color: orchid;
	}
	.swal2-popup {
	  font-size: 1.4rem !important;
	}
	.disabled{
		background-color: #e1e1e1;
	}

	.swal2-modal ,.swal2-show ,.swal2-loading{
		background-color: transparent !important;
	}

	h1 {
            font-size: 4rem;
            color: #000; /* Cambia el color del texto si lo deseas */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.5); /* Efecto de difuminación */
            z-index: 1000; /* Asegura que el texto esté por encima de otros elementos */
            background: rgba(255, 255, 255, 0.8); /* Fondo semitransparente para mejorar el contraste */
            padding: 10px; /* Espaciado interno para mejor visibilidad */
            border-radius: 8px; /* Bordes redondeados opcionales */
        }
		.customStylesRenderer{
			background-color: #4da5fd;
			color: #c4cbfd;
		}

      .full-screen{
        position: fixed; /* Fija el div a la ventana del navegador */
            top: 0;
            left: 0;
            width: 100vw; /* Ocupa todo el ancho de la ventana */
            height: 100vh; /* Ocupa todo el alto de la ventana */
            background-color: rgba(0, 0, 0, 0.5); /* Fondo semi-transparente negro */
            z-index: 1000; /* Asegúrate de que esté sobre otros elementos */
            display: flex;
            align-items: center;
            justify-content: center;
            color: white; /* Color del texto dentro del div */

      }
      .td-success{
        background-color: #e6f0ff !important;
        text-align: center !important;
      }
      .td-danger{
        background-color: #ffdfe4 !important;
        text-align: center !important;
      }

        .center-checkbox  {
            justify-content: center;
            align-items: center;
        }
       .font-weight-bold{
        font-weight: 900;
       }

  </style>
</head>

<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"]))  { echo $_SESSION["ses_NumOrg"];} ?>"  readonly>
 <input type="hidden" id="TxtRolId"     value="<?php if(!empty($_SESSION["ses_RolesId"])) { echo $_SESSION["ses_RolesId"];} ?>" readonly>
 <input type="hidden" id="TxtIdu"       value="<?php if(!empty($_SESSION["ses_Id"]))      { echo $_SESSION["ses_Id"];} ?>"      readonly>
 <input type="hidden" id="TxtCodSap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )) { echo $_SESSION["ses_CodSap"] ;} ?>" readonly>

  <div class="card">
            <div class="card-body">
              <h5 class="card-title text-center">Programación de clientes</h5>

              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered alert alert-primary p-0" id="borderedTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#bordered-home" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="bi bi-collection-play"></i>  Asignar</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="borderedTabContent">
                <div class="tab-pane fade show active " id="bordered-home" role="tabpanel" aria-labelledby="home-tab">
                  <div class="row expandir">
						<div class="row mb-2">
							<label for="inputText" class="col-sm-2 col-form-label">Oficina</label>
							<div class="col-sm-10">
							<select name="SlcOficina" class="form-select form-select-sm" id="SlcOficina"></select>
							</div>
						</div>
            <div class="row mb-2">
              <label for="" class="col-sm-2 col-form-label" >Tipo de usuario</label>
              <div class="col-sm-10">
                 <select id="rol_venta" class="form-select form-select-sm">
                    <option value="">Ejecutivo/Televendedor</option>
                    <option value="12">Televendedor</option>
                    <option value="14">Ejecutivo</option>
                 </select>
              </div>
            </div>
						<div class="row mb-2">
							<label for="inputEmail" class="col-sm-2 col-form-label">Zona de ventas</label>
							<div class="col-sm-10">
							<select name="SlcOficina" class="form-select form-select-sm" id="txtZonas"></select>
							</div>
						</div>
						<div class="row mb-2">
							<label for="inputPassword" class="col-sm-2 col-form-label">Clasificacion</label>
							<div class="col-sm-10">
							<select  class="form-select form-select-sm" id="clasificacion"></select>
							</div>
						</div>
				  </div>
				  <div class="row mb-3">
							<div class="col">
								<button  class="btn btn-sm btn-outline-success" id="btn_consultar">
									<i class="bi bi-search"></i> Consultar
								</button>
								<button class="btn btn-sm btn-outline-danger" id="lockInput">
										<i class="bi bi-lock"></i>
								</button>
								<button class="btn btn-sm btn-outline-primary" id="expandir">
									<i class="bi bi-arrows-expand"></i> &nbsp; Expandir
								</button>
							</div>

						</div>
						<div class="row mb-3" >
							<div id="result">

							<div class="input-group mb-3">
								<span class="input-group-text" id="basic-addon1"><i class="bi bi-search"></i></span>
								<input type="text" id="filterInput"  class="form-control" aria-label="Username" aria-describedby="basic-addon1">
							</div>

								<table id="TableView" class="display nowrap " width="100%">	</table>
							</div>
							<div id="Bloquear" style="display:none;"></div>  
							<div class="centrado-porcentual " ></div> 
						</div>
                </div>
              </div><!-- End Bordered Tabs -->
            </div>
          </div>
          <div id="handsontable"></div>
  
		  <h1 id="text-search" style="display: none;">PRUEBA DE LETRAS FLOTANTES</h1>
  
  <script type="text/javascript" src="../resources/plugins/jquery/jquery.min.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/plugins/jquery-ui/jquery-ui.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.min.js?<?php echo (rand()); ?>"></script>
  <script src="../resources/bootstrap/bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
  <script src="../resources/niceadmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../resources/niceadmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../controllers/humana/Storage.js"></script>
  <script type="text/javascript" src="../lib/js/servicios.js?<?php echo (rand()); ?>"></script>
  <script type="text/javascript" src="../lib/js/funciones.js?<?php echo (rand()); ?>"></script>
  <script src="../resources/plugins/fullcalendar-6.1.10/dist/index.global.min.js"></script>
  <script src="../resources/select2/js/select2.full.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/handsontable/dist/handsontable.full.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.4/js/dataTables.min.js"></script>
  <script type="text/javascript" src="../controllers/ProgramacionAutomaticaClientes.js?<?php echo (rand()); ?>"></script>
</body>

</html>