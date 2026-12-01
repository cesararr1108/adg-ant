<?php
session_start();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Convocatoria de clientes Interacion</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Latest compiled and minified CSS -->
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<!------------------------------------------------------------------------------------------------------------------>

</head>

<body contextmenu="return false">

<div id="table_hidden_excel" style="display:none;"></div>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="id_usu" value="<?php if(!empty($_SESSION["ses_Id"])) {echo  $_SESSION["ses_Id"];} ?>" readonly>
<input type="hidden" value="0" readonly  id="cod_sap" />
<input type="hidden" value="0" readonly  id="id_pri"  />
<input type="hidden" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>


<div class="alert alert-info" role="alert">CONVOCATORIA DE CLIENTES A INTEGRACIONES COMERCIALES</div>

<div class="container-fluid">
 <div class="row">
    <div class="col-sm-12 col-md-12">
      <label for="Cliente">Evento Comercial</label>
      <select id="slctEvento" class="form-control" onChange="Listar_cumplimiento_cuotas();"></select>      
    </div>
    <div class="col-sm-12 col-md-12">
      <hr>
    </div>
  </div>  

 <ul class="nav nav-tabs">
     <li class="nav-item active"><a data-toggle="tab" href="#convocatoria">Convocatoria</a></li>
     <li class="nav-item"><a data-toggle="tab" href="#clientes" id="a_clientesc">Mis Clientes</a></li>
     <li class="nav-item" ><a data-toggle="tab" href="#Eventos" id="a_eventos" style="display:none;">Eventos</a></li>
     <li class="nav-item" ><a data-toggle="tab" href="#Cuota_zona" id="a_cuota">Cuota zona</a></li>
 </ul>
 <div class="tab-content">
 <div id="convocatoria" class="tab-pane fade in active">
	 
      <div class="row">
         <div class="col-md-12 col-sm-12">
            <button class="btn btn-info " id="enviar">Guardar</button>
            <button class="btn btn-warning " id="" onClick="LimpiarDatos();">Limpiar</button>
         </div>         
      </div>	 
	 
	 
    <div class="row">
         <div class="col-md-12 col-sm-12">
              <div class="col-md-12 col-sm-12" >
                 <div class="alert alert-danger" role="alert" id="datos_error" style="display:none"> </div>
             </div>
             <div class="col-md-12 col-sm-12" >
                 <div class="alert alert-success" role="alert" id="datos_success" style="display:none"> </div>
             </div>
         </div>
     </div>
      <div class="row">
        <div class="col-sm-4 col-md-4">
          <label for="Cliente">Codigo sap/Nombre cliente</label>
          <input type="text" class="form-control" id="Cliente" >
        </div>
        <div class="col-sm-4 col-md-4">
            <label for="Npersonas">N° Personas</label>
            <input type="text" keypress="return vnumeros(event)" class="form-control load_cli" id="Npersonas" maxlength="1" disabled value="0" >
        </div>
        <div class="col-sm-4 col-md-4">
          <label for="OtherPhone">Telefono</label>
          <input type="number" class="form-control load_cli" id="OtherPhone" disabled >
        </div>
      </div>
      <div class="row">
        <div class="col-sm-4 col-md-4">
          <label for="Cedula">Cedula viajero</label>
          <input type="text" class="form-control  load_cli" id="cedula" >
        </div>
        <div class="col-sm-4 col-md-4">
            <label for="Genero">Genero</label>
             <select class="form-control load_cli" id="genero" >
                 <option value="M" selected>MUJER</option>
                 <option value="H">HOMBRE</option>             
             </select>
        </div> 
      </div>
      <div class="row datos_ter" style="display:none">
         <div class="col-md-12"><span class="badge" id="SpanDatosCli"></span></div>
      </div> 
      <div class="row">
         <div class="col-sm-4 col-md-4">
             <label for="viajero">Viajero</label>
             <select class="form-control load_cli" id="viajero">
                 <option value="n" selected>No</option>
                 <option value="s">Si</option>             
             </select>
         </div>
         <div  class="col-sm-4 col-md-4">
           <label for="Dpto">Dpto</label>
           <select class="form-control dsl" id="Dpto" disabled><select>
         </div>
         <div class="col-sm-4 col-md-4">
           <label for="Ciudad">Ciudad</label>
           <select class="form-control dsl" id="Ciudad" disabled><select>
         </div>
      </div>
      <div class="row"> 
        <div class="col-sm-4 col-md-4">
             <label for="medio">Viaja por </label>
             <select class="form-control dsl" id="medio" disabled>
                 <option value="t" selected>Tierra</option>
                 <option value="a">Aire</option>
             </select>
         </div>
         <div class="col-sm-4 col-md-4 cl_nota">
            <label for="Nota">  trans</label>
            <input type="number" class="form-control dsl" id="Nota" value="0" disabled >
         </div>
         <div class="col-sm-4 col-md-4">
           <label for="estado">Estado</label>
           <select class="form-control load_cli" id="estado">
             <option value="co">CONFIRMAS</option>
             <option value="sc" selected>SIN CONFIRMAR</option>
           </select>
         </div>
      </div>
      <div class="row">
        <div class="col-sm-4 col-md-4" >
              <label for="estado" id="lable_hb"  style="display:none">Habitación</label>
              <select class="form-control load_cli" id="SlcHabitacion"  style="display:none">
                 <option value="s" selected>SENCILLA</option>
                 <option value="d1">DOBLE/1 CAMA</option>
                 <option value="d2">DOBLE/2 CAMAS</option>
                 <option value="t">TRIPLE</option>
             </select>
         </div>
          <div class="col-sm-4 col-md-4" >
              <label for="estado" id="lable_tour" >Tour</label>
              <select class="form-control load_cli" id="SlcTour"  >
                 <option value="s">SI</option>
                 <option value="n" selected="selected">NO</option>
             </select>	     
          </div>
          <div class="col-sm-4 col-md-4" >
            <label for="estado" id="lable_tour" >Presupuesto</label>
            <input type="text" class="form-control load_cli" id="Presupuesto" value="0" onkeypress="return vnumeros(event)" >
          </div>
          
      </div>	 
      <div class="row">
      <div class="col-sm-4 col-md-4" >
            <label for="estado" id="lable_tour" >Email</label>
            <input type="email" class="form-control load_cli" id="Email"   >
          </div>
      </div>
       <div class="row">
      <div class="col-sm-12 col-md-12" >
            <label for="estado" id="lable_tour" >Observaciones</label>
            <textarea class="form-control" id="txt_notas" style="background-color:#F6FCC6;"></textarea>
          </div>
      </div>
			 <br>
			 <br>
			 <br>
      <hr>
      <div class="row">
         <div class="col-md-12 viajeaire"  style="display:none">
             <div class="" id="ListViajeros" style="overflow:auto; max-height:200px;"></div>
         </div>
      </div>


 </div>
 <div id="clientes"  class="tab-pane fade">
 <div class="row">
    <div class="col-md-12  col-lg-12 col-sm-12">
       <h5 >MIS CLIENTES CONVOCADOS</h5> 
 
       <label >Convocados</label>
       <span class="alert-info btn" id="span_conv"></span>
       <label >Rechazados</label>
       <a class="" data-toggle="modal" data-target="#exampleModalLong" id="faltantes">
        <span class="alert-danger btn" id="span_recha" onClick="VerRechazados()"></span>
       </a>          
       <label >Aprobados</label>
       <span class="alert-success btn" id="span_apro"></span>
       <div class="btn-group btn-group-md" role="group" aria-label="...">
       <button class="btn btn-warning" onClick="ExportarListado(1);"><b>CSV</b></button>
       <button class="btn btn-success" onClick="ExportarListado(2);"><b>Excel</b></button>
       </div>
    </div>      
  <hr>      
</div>     
<div class="row">
    <div class="projects-search">
      <input type="text" class="form-control" placeholder="Buscar [Codigo,Oficina,Cliente,Vendedor]" onkeyup="BuscarListConfirmados(this.value)">
    </div>
   <div id="listaAgregados" style="width:100%; height:800px; overflow:auto"></div> 
  <div class="modal fade" id="ModalListarDatos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="staticBackdropLabel">Datos adicionales de cliente convocado</h4>
      </div>
      <div class="modal-body">
       <div class="row">
		   <input type="hidden" id="id_cliente_select"/>
        <div class="col-md-12 col-lg-12 col-sm-12">
         <table class="form" width="100%">
         <thead>
          <tr>
           <th colspan="2">DATOS DE CLIENTE</th>
          </tr>
         </thead>
         <tbody>
          <tr>
           <td>FECHA</td>
           <td id="tb_fecha"></td>
          </tr>
          <tr>
           <td>CIUDAD</td>
           <td id="tb_ciudad"></td>
          </tr>
          <tr>
           <td>PERSONAS</td>
           <td id="tb_personas"></td>
          </tr>
          <tr>
           <td>VIAJA</td>
           <td id="tb_viaja"></td>
          </tr>
          <tr>
           <td>NOTA</td>
           <td id="tb_nota"></td>
          </tr>
          <tr>
           <td>MEDIO</td>
           <td id="tb_medio"></td>
          </tr>
          <tr>
           <td>HABITACION</td>
           <td id="tb_habitacion"></td>
          </tr>
          <tr>
           <td>TOUR</td>
           <td id="tb_tour"></td>
          </tr>
          <tr>
           <td>PRESUPUESTO</td>
           <td><input type="text" class="form-control" id="tb_presupuesto" onChange="CambioPresupuesto()"> </td>
          </tr>
          <tr>
           <td>EMAIL</td>
           <td id="tb_email"></td>
          </tr>
         </tbody>
        </table>
        </div>
        </div>
        <div class="row">
        <div class="col-md-12 col-lg-12 col-sm-12">
           <div id="ResultViajeros"></div>
        </div>
       </div> 
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onClick="Confirmar_cliente()" >Confirmar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <!--<button type="button" class="btn btn-primary">Understood</button>-->
      </div>
    </div>
  </div>
</div>  
</div>     
</div>
<div id="Eventos"  class="tab-pane fade">
   <div class="row">
      <div class="col-md-4 col-sm-4">
        <label for="estado" id="lable_tour" >Nombre Evento</label> 
        <input type="hidden" class="form-control" id="txtEventoId" value="0" readonly disabled>
	  	<input type="text" class="form-control" id="txtEventoNombre" value="">
      </div>
      <div class="col-md-4 col-sm-4">
        <label for="estado" id="lable_tour" >Oficina</label>
	  	<select class="form-control" id="txtEventoOficina"></select>
      </div>
      <div class="col-md-4 col-sm-4">
        <label for="estado" id="lable_tour" >Fecha Inicio</label>
	  	<input type="text" class="form-control" id="txtEventoFhIni" value="">
      </div>
      <div class="col-md-4 col-sm-4">
        <label for="estado" id="lable_tour" >Fecha Fin</label>
	  	<input type="text" class="form-control" id="txtEventoFhFin" value="">
      </div>
      <div class="col-md-4 col-sm-4">
          <label for="estado" id="lable_tour" >Estado</label>
          <select id="txtEstadoEvento" class="form-control">
               <option value="A">ACTIVO</option>
               <option value="I">INACTIVO</option>
          </select>
        </div> 
     </div>
     <div class="row"><hr></div>
     <div class="row">
      <div class="col-md-12 col-sm-12">
        <button class="btn btn-success" onClick="GuardarEvento()">Guardar</button>
        <button class="btn btn-default" onClick="LimpiarEvento()">Limpiar</button>
        <button class="btn btn-info"    onClick="ListarEvento()">Listar</button>
      </div>
   </div>
   
<div class="modal fade" id="ModalListarEventos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="staticBackdropLabel">Lista de eventos comerciales</h4>
      </div>
      <div class="modal-body">
       <div class="row">
        <div class="col-md-12 col-sm-12">
          <label for="estado" id="lable_tour" >Estado Eventos</label>
          <select id="FiltroEstadoEvento" class="form-control">
               <option value="T">TODOS</option>
               <option value="A">ACTIVOS</option>
               <option value="I">INACTIVOS</option>
          </select>
        </div>        
       </div>
       </br>
       <div id="ResultEventos"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <!--<button type="button" class="btn btn-primary">Understood</button>-->
      </div>
    </div>
  </div>
</div>
   
</div>
<div id="Cuota_zona"  class="tab-pane fade">
   <div class="row">
      <div id="div_subir_zonas" class="col-md-4 col-sm-4">
        
                  <tr>
                   <td>CSV [Codigo ZONA,ZONA,CANTIDAD]</td>
                   <td><input type="file" id="fileZonas" name="fileZonas" class="form-control" readonly></td>
				<td><button class="btn btn-success" onClick="GuardarZona()">Guardar</button> </td>
                  </tr>
      </div> 
     </div>
     <div class="row"><hr></div>
     <div class="row">
      <div class="col-md-12 col-sm-12">
        
      </div>
		 <div id="ResultImportConvenios"></div>     
		 <div id="ResultCumplimiento"></div>     
   </div>
</div>
	 
	 
	 
	 
	 
	 
	 
</div>
</div>
<!--------Modal----------->
<div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
         </button>
         <h4 class="modal-title" id="exampleModalLongTitle">Solicitudes rechazadas</h4>
      </div>
      <div class="modal-body">        

        <div id="div_list_rechazados"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!--------Modal----------->
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.mask.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/Convocatoria.js?<?php  echo(rand()); ?>"></script>
	 
	 
</body>
</html>
