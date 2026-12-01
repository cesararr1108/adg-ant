<?php
session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Biometricos</title>
<link type="text/css" rel="stylesheet" href="../../lib/Bootstrap/V5/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" />
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>

<script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/Bootstrap/V5/js/bootstrap.min.js"></script>
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script type="application/javascript" src="../../controllers/humana/Biometrico.js?<?php  echo(rand()); ?>"></script>
		
	
<style>

.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.03);
    transition: background-color 0.2s ease;
}

.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.8em;
    font-weight: 500;
}

.shadow-sm {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.border-4 {
    border-width: 4px !important;
}

/* Animación suave para la carga */
.table-responsive {
    animation: fadeInUp 0.4s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Mejorar el espaciado en dispositivos móviles */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .py-3 {
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.3em 0.6em;
    }
}

/* Estilos para el avatar circular */
.rounded-circle {
    border: 2px solid rgba(13, 110, 253, 0.1);
}

/* Efectos sutiles en borders */
.border-opacity-25 {
    border-opacity: 0.25 !important;
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-bg-opacity-rgb), 0.1) !important;
}

/* Mejorar la legibilidad del texto */
.text-dark {
    color: #2c3e50 !important;
}

.text-muted {
    color: #6c757d !important;
}

/* Espaciado consistente */
.py-3 {
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
}

.border-bottom {
    border-bottom: 1px solid #dee2e6 !important;
}
	
</style>
	
</head>

<body>
<input type="hidden" id="Org" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Ofc" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
	
<table width="100%" class="form">
  <thead>
   <tr>
    <th colspan="2">REGISTROS DE BIOMETRICO</th>
   </tr>
  </thead>
  <tbody>
    <tr>
      <td>Fecha Inicial</td>
      <td><input type="text" class="form-control" id="fecha_i" readonly /></td>
    </tr>
    <tr>
      <td>Fecha Final</td>
      <td><input type="text" class="form-control" id="fecha_f"	 readonly/></td>
    </tr>
    <tr>
      <td>Oficina</td>
      <td><select class="form-control" id="oficinas" ></select></td>
    </tr>
     <tr>
      <td>Biometrico</td>
      <td><select class="form-control" id="biometrico" ></td>
    </tr> 
    <tr>
      <td colspan="2">
       <button class= "btn btn-info" id="btn_buscar">Buscar</button>
       <button class= "btn btn-success" id="btn_exportar">Exportar</button>
      </td>
    </tr>
    <tr>
      <td colspan="2"><input class="form-control" type="search" placeholder="Filtro de búsqueda" ></td>
    </tr>
  </tbody>
</table>
<div id="result"></div>
</body>
</html>
