<?php 
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate"> 
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Modulo de xpedidos WEB - SAP</title> 
<input type="hidden" id="Calle" value="<?php if(!empty($_SESSION["ses_Calle"])) {echo  $_SESSION["ses_Calle"];} ?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
 <input type="hidden" id="usuario" value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"];} 
 //echo '1260';?>" readonly>
<input type="hidden" id="codigo" onKeyPress="return vnumeros(event)" readonly disabled/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" >
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/footable/css/footable.standalone.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />


<script src="https://code.jquery.com/jquery-3.6.4.min.js"  ></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/footable/js/footable.min.js"></script>

<script src="../lib/js/ion.sound.js?<?php  echo(rand()); ?>"></script>
<script src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script src="../controllers/ConsolidadorWeb2.js?<?php  echo(rand()); ?>"></script>

<style>
  .consolidador-input {
    font-weight: bold;        /* Texto en negrita */
    font-size: 20;        /* Texto en negrita */
    color: #8a2be2	;             /* Texto color verde */
    background-color: white; /* Fondo amarillo */
  }
  .ot-input {
    font-weight: bold;        /* Texto en negrita */
    font-size: 20;        /* Texto en negrita */
    color: #2ecc71;             /* Texto color verde */
    background-color: white; /* Fondo amarillo */
  }
  .factura-input {
    font-weight: bold;        /* Texto en negrita */
    font-size: 20;        /* Texto en negrita */
    color: #f39c12;             /* Texto color verde */
    background-color: white; /* Fondo amarillo */
  }
  .canasta-input {
    font-weight: bold;        /* Texto en negrita */
    font-size: 30;        /* Texto en negrita */
    color:  #800080	;             /* Texto color verde */
    background-color: white; /* Fondo amarillo */
  }
  .texto-input {
    font-weight: bold;        /* Texto en negrita */
    font-size: 15;        /* Texto en negrita */
    color:  black	;             /* Texto color verde */ 
  }
  /* Fondo gris semi-transparente que cubre toda la pantalla */
.spinner-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5); /* Gris oscuro semitransparente */
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  z-index: 9999; /* Asegura que el spinner esté sobre otros elementos */
}

/* Estilo para el spinner 3 veces más grande */
.spinner-lg {
  width: 150px; /* 3 veces el tamaño estándar (aproximadamente) */
  height: 150px; /* 3 veces el tamaño estándar (aproximadamente) */
}

/* Estilo para el texto debajo del spinner */
.loading-text {
  color: white; /* Texto blanco */
  margin-top: 20px; /* Espacio entre el spinner y el texto */
  font-size: 1.2rem; /* Tamaño de fuente del texto */
  font-weight: bold; /* Opcional: hace que el texto sea más llamativo */
}
</style>
<title>CONSOLIDADOR WEB</title> 
</head>
<body>

<div id="Menu_separacion" class="container-fluid">
   <div class="row">
    
   <td><input type="hidden" class="form-control" id="tokenEmpresa" name="tokenEmpresa" readonly disabled></td>
       <td><input type="hidden" class="form-control" id="tokenPassword" name="tokenPassword" readonly disabled></td>
      <div class="col-sm-12">
          <h3>Consolidador de Canastas</h3>
      </div> 
      <div class="card">
        <div class="card-body">
        <div class="row">

        <div class="col-sm-12">          
            <div class="input-group mb-3">
              <span class="input-group-text  texto-input ">ALMACEN:</span>
              <select id="Almacen" class="form-control"></select> 
            </div>      
        </div>  
      
      
          <div class="col-sm-12">
            <div class="input-group mb-3">
              <span class="input-group-text texto-input  ">CANASTA:</span>
              <input type="text"  id="canasta" class="form-control canasta-input"></select> 
            </div>        
          </div>  

          <div class="col-sm-4">
            <div class="input-group mb-2">
              <span class="input-group-text texto-input " >OT:</span>
              <input type="text"  id="ot" class="form-control ot-input" readonly></select> 
            </div>
          </div>  
  

          <div class="col-sm-4"> 
            <div class="input-group mb-4">
              <span class="input-group-text texto-input " >UBICACION:</span>
              <input type="text"  id="calle_consolidado" class="form-control consolidador-input" readonly></select> 
            </div>        
          </div> 

          <div class="col-sm-4"> 
            <div class="input-group mb-6">
              <span class="input-group-text texto-input " >FACTURA:</span>
              <input type="text"  id="nfactura" class="form-control factura-input" readonly></select> 
            </div>        
          </div>  
          <div class="col-sm-6"> <button type="button" class="btn btn-success" id="BtnModalprefactura" >Facturar</button></div>
          <div class="col-sm-6"> <button type="button" class="btn btn-danger" id="BtnModalliberarcanasta">Liberar Canasta</button></div>
    
</div>  
</div>  
</div> 
</div>  
</div>     
 
<div data-role="content" id="InformacionFacturaElectronica"></div>
<div data-role="content" id="InformacionCanasta"></div>
   
   <div id="Bloquear" style="display:none;"></div>  
   
   <div id="ModalLiberarCanasta" class="modal fade" tabindex="-1" aria-labelledby="ModalLiberarCanastaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="ModalLiberarCanastaLabel">LIBERAR CANASTAS</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <!-- Input de Canasta -->
        <div class="row mb-3">
          <label for="Canasta_liberar" class="col-md-4 col-form-label texto-input">CANASTA:</label>
          <div class="col-md-8">
            <input type="text" id="Canasta_liberar" class="form-control" placeholder="Ingrese la canasta a liberar">
          </div>
        </div>
        <!-- Contenedor adicional -->
        <div class="row">
          <div class="col-12">
            <div id="container_liberar" class="border p-3 rounded bg-light">
              <!-- Este div puede ser usado para contenido dinámico -->
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Prefactura -->
<div id="Modalprefactura" class="modal fade" tabindex="-1" aria-labelledby="ModalprefacturaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <!-- Modal content -->
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
         <h5 class="modal-title" id="ModalprefacturaLabel">VALIDAR CANASTAS PRE FACTURA</h5>        
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <!-- Input de Canasta -->
        <div class="col-sm-12"> 
            <div class="input-group mb-4">
              <span class="input-group-text texto-input " >UBICACION:</span>
              <input type="text"  id="calle_consolidado_pre_factura" class="form-control consolidador-input" readonly></select> 
            </div>        
          </div> 
        <div class="row mb-3">
          <label for="Canasta_prefactura" class="col-sm-4 col-form-label texto-input">CANASTA:</label>
          <div class="col-sm-8">
            <input type="text" id="Canasta_prefactura" class="form-control form-control-sm" placeholder="Ingrese la canasta a validar">
          </div>
        </div>
        <!-- Contenedor adicional -->
        <div class="row">
          <div class="col-12">
            <div id="container_prefactura" class="border p-3 rounded bg-light">
              <!-- Este div puede ser usado para contenido dinámico -->
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="btn_modal_facturar">FACTURAR</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Contenedor para el fondo gris y el spinner -->
<div id="spinnerContainer" style="display: none;">
  <div class="spinner-overlay">
    <div class="spinner-border text-info spinner-lg" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
    <!-- Texto debajo del spinner -->
    <div id="loadingText" class="loading-text">Cargando operación...</div>
  </div>
</div>




</body>
</html>