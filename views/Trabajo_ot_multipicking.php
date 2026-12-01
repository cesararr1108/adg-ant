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
<title>CONTROL MULTIPICKING 1.O</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
<!-- Fin Bootstrap Css -->
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<!--<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>-->
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="../lib/js/ion.sound.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Trabajo_ot_multipicking.js?<?php  echo(rand()); ?>"></script>
<style>
  .tabla-con-encabezado {
    font-weight: bold;
  }
  .fila-seleccionada {
  background-color: orange;
  color: white; /* Cambiar el color del texto para que sea legible */
  font-weight: bold; /* Texto en negrita */
  cursor: pointer; /* Cambiar el cursor al hacer clic */
}
</style>
<title>CONTROL MULTIPICKING</title>
</head>
<body>
<input type="hidden" id="Calle" value="<?php if(!empty($_SESSION["ses_Calle"])) {echo  $_SESSION["ses_Calle"];} ?>" readonly>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Oficina" value="<?php if(!empty($_SESSION["ses_OfcVentas"])) {echo  $_SESSION["ses_OfcVentas"];} ?>" readonly>
<input type="hidden" id="Almacen" readonly>
<select id="Almacen_" class="form-control"><option value="<?php if($_SESSION["ses_OfcVentas"]=='1100') {echo  'D01';} else {echo  'C01';} ?>"><?php if($_SESSION["ses_OfcVentas"]=='1100') {echo  'MONTERIA';} else {echo 'CARTAGENA';}?></select>
<table class="table table-striped" width="100%">  
<tr>
<td id="Menu_separacion">
<div class="row">
    <div class="col-sm-4">
        <h3>Cambio de calle usuarios</h3>
    </div> 
    </div> 
   <div class="row">
    <label for="login" class="col-sm-1 col-form-label col-form-label-sm">Usuario:</label>
    <div class="col-sm-2">
    <input type="hidden" class="form-control form-control-sm" id="id_usu_mod">
    <input type="text" class="form-control form-control-sm" id="login_mod_calle" >
    <br>
</div>

<div class="row">
    <label for="calle" class="col-sm-1 col-form-label col-form-label-sm">Calle:</label>
    <div class="col-sm-4">
    <input type="text" class="form-control form-control-sm" id="calle_mod"> 
    <br>  
         <button type="button" class="btn btn-success" id="BtnGuardar_calle_usuario" onClick="Guardar_calles_usuario()">Guardar</button>      

    </div> 
    </div>

    <div class="row">
    <div class="col-sm-4">
        <h3>Asignar empacadores a FACTURA</h3>
    </div> 
    </div>
   <div class="row">
    <label for="factura" class="col-sm-1 col-form-label col-form-label-sm">Factura:</label>
    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="factura">
        <br>
    </div> 
    <div class="row">

    <label for="otf" class="col-sm-1 col-form-label col-form-label-sm">OT:</label>
    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="otf" readonly>
        <br>    </div> 

    <label for="emp_actual" class="col-sm-1 col-form-label col-form-label-sm">Empacador actual:</label>
    <div class="col-sm-3">
      <input type="text" class="form-control form-control-sm" id="emp_actual" readonly>
        <br>
    </div> 
  </div> 
  </div>  
   <div class="row">
   <label for="emp_nuevo" class="col-sm-1 col-form-label col-form-label-sm">Empacador nuevo:</label>
    <div class="col-sm-2">
    <select id="emp_nuevo" class="form-control input-sm">   
  </select>        <br>
   </div>  
   <button type="button" class="btn btn-success" id="BtnGuardar_empacador" onClick="Guardar_empacador()">Guardar</button>      
  </div>  
   </td>
   </tr>
 </table> 
 <table class="table table-striped" width="100%">  
 <tr>
<td id="Menu_separacion">
   <div class="row">
    <div class="col-sm-4">
        <h3>Liberacion de canastas</h3>
    </div> 
    </div>
   <div class="row">
   <label for="canasta" class="col-sm-1 col-form-label col-form-label-sm">Canasta:</label>
    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="canasta">
        <br>
    </div> 
    <label for="ot" class="col-sm-1 col-form-label col-form-label-sm">OT ACTUAL:</label>
    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="ot" readonly>
        <br>
    </div> 
    <button type="button" class="btn btn-danger" id="BtnLiberar_canasta" onClick="Liberar_canasta()">Liberar</button>      
  </div>  
   </td>
   </tr> 
 </table>  
 <table class="table table-striped" width="100%">  
<tr>
<td id="Menu_liberacion_ubicacion_consolidacion">
   <div class="row">
    <div class="col-sm-4">
        <h3>Liberacion de Ubicaciones de consolidacion</h3>
    </div> 
    </div>
   <div class="row">
   <label for="ubicacion" class="col-sm-1 col-form-label col-form-label-sm">Ubicacion:</label>
    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="ubicacion">
        <br> 
    </div> 
    <label for="ot" class="col-sm-1 col-form-label col-form-label-sm">OT ACTUAL:</label>
    <div class="col-sm-1">
    <input type="text" class="form-control form-control-sm" id="ot_ub" readonly>
        <br>
    </div> 
    <label for="cant_canastas" class="col-sm-1 col-form-label col-form-label-sm"># de canastas:</label>
    <div class="col-sm-1">
    <input type="text" class="form-control form-control-sm" id="cant_canastas" readonly>    
        <br>
    </div>        
    <label for="list_canastas" class="col-sm-1 col-form-label col-form-label-sm">Lista de canastas:</label>

    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="list_canastas" readonly>
        <br>
    </div> 
   <button type="button" class="btn btn-danger" id="BtnLiberar_ubicacion" onClick="Liberar_ubicacion()">Liberar</button>      
  </div>  
   </td>
   </tr>
 </table> 
  

 
 <table class="table table-striped" width="100%">  
<tr>
<td id="Menu_informacion_ot">
   <div class="row">
    <div class="col-sm-4">
        <h3>INFORMACION DE OT</h3>
    </div> 
    </div>
   <div class="row">
   <label for="ot_info" class="col-sm-1 col-form-label col-form-label-sm">OT:</label>
    <div class="col-sm-2">
    <input type="text" class="form-control form-control-sm" id="ot_info">
        <br>  
    </div> 
       
    <button type="button" class="btn btn-danger" id="Btn_info_ot" onClick="Cargar_info_ot()">INFORMACION OT</button>      
    <button type="button" class="btn btn-danger" id="Btn_info_ot" onClick="Guarda_prioridad()">PRIORIZAR OT</button>      
    </div>  
  
    <div id="ResultExt"></div>
  


    </tr>
 </table> 


  <table class="table table-striped" width="100%">  
<tr>
<td id="Menu_codificacion_EAN">
   <div class="row">
        <div class="col-sm-4">
            <h3>Codigo EAN</h3>
        </div> 
    </div>
    <div class="row">
        <label for="CODIGO_MATERIAL" class="col-sm-1 col-form-label col-form-label-sm">Codigo Producto:</label>
        <div class="col-sm-2">
            <input type="text" class="form-control form-control-sm" id="CODIGO_MATERIAL">
            <br>
        </div>
    </div>
    
    <div class="row">
        <label for="EAN_ant" class="col-sm-1 col-form-label col-form-label-sm">Ant EAN:</label>
        <div class="col-sm-1">
        <input type="hidden" class="form-control form-control-sm" id="eliminar">
        <input type="text" class="form-control form-control-sm" id="EAN_ant">
            <br>
        </div> 
        <label for="EAN_nuevo" class="col-sm-1 col-form-label col-form-label-sm">Nuevo EAN:</label>
        <div class="col-sm-1">
        <input type="text" class="form-control form-control-sm" id="EAN_nuevo">
            <br>
        </div> 
        <label for="EAN_und" class="col-sm-1 col-form-label-sm">EAN und:</label>
        <div class="col-sm-1">
            <input type="text" class="form-control input-sm" id="EAN_und">
            <br>
        </div> 
         <div class="col-sm-1">
            <select id="EAN_embalaje" class="form-control input-sm">
                <option value="UN">UNIDAD</option>
                <option value="CJ">CAJA</option>    
            </select> 
        <br>
        </div>   
        <button type="button" class="btn btn-warning" id="Nuevo" onClick="Nuevo()">Nuevo</button>
        <button type="button" class="btn btn-success" id="Btn_guardar_ean" onClick="Guardar_EAN()">Guardar</button>
        <button type="button" class="btn btn-danger" id="Borrar_EAN">Borrar EAN</button>
    </div> 
        <div class="row col-sm-4">
            <table id="tabla_ean_encontrados" class="table table-sm table-bordered">
                <thead class="tabla-con-encabezado">
                    <tr>
                        <td>MATERIAL</td>
                        <td>EAN</td>
                        <td>CANT</td>
                        <td>UNIDAD</td>
                    </tr>
                <thead>
                <tbody id="body_ean_encontrados"  class="tabla-con-encabezado"> 
                <thead>
            </table>
        </div>
    </div> 
   </td>
   </tr>
   <tr>
<td id="Menu_separacion">
   <div class="row">
    <div class="col-sm-4">
        <h3>Liberacion TOTAL DE CANASTAS</h3>
    </div> 
    </div>
   <div class="row">
     <div class="col-sm-2">
         <br>
    </div>  
    <button type="button" class="btn btn-danger" id="BtnLiberar_canasta" onClick="Liberar_canasta_TODAS()">Liberar TODAS LAS CANASTAS DEL ALMACEN</button>      
    <button type="button" class="btn btn-danger" id="BtnLiberar_canasta" onClick="Liberar_ubicaciones_TODAS()">Liberar TODAS LAS UBICACIONES DE CONSOLIDACION</button>      
  </div>  
   </td>
   </tr>

   
   <tr>
   <td id="Menu_Orden_asignacion_consolidador">
   <div class="row">
        <div class="col-sm-4">
            <h3>ORDEN ASIGNACION CONSOLIDADOR</h3>
        </div> 
    </div>
    <div class="row">
        <div class="row col-sm-4">
 
                <table id="info_orden_consolidadores" class="table table-sm table-bordered">
                    <thead class="tabla-con-encabezado">
                        <tr>
                            <td>POS</td>
                            <td>USUARIO</td>
                            <td>UBICACION</td>
                            <td>ALMACEN</td>
                            <td>ESTADO</td>
                        </tr>
                    <thead>
                    <tbody id="body_orden_consolidador"  class="tabla-con-encabezado"> 
                    <thead>
                </table>
            </div>   
    </div>  
   </td>
   </tr>

 </table>     
</body>
</html>