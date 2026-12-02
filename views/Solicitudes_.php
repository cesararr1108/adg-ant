<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 session_start();
 Redireccionar();
?>
<!--
 Desarrollado por: Inge Cristian Bula martinez
 Fecha  : 2017-07-15
 Modulo : Control de eventos de mercadeo
-->
<!doctype html>
<html>
<head>
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Solicitudes de Credito</title>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js"></script>
<script type="text/javascript" src="../lib/js/jquery.uitablefilter.js"></script>
<script type="text/javascript" src="../controllers/Solicitudes.js?<?php  echo(rand()); ?>"></script>
</head>
<body>
 <input type="hidden" id="Organizacion" value="" readonly>
 <input type="hidden" id="Dpto" value="<?php if(!empty($_SESSION["ses_DepId"])){ echo $_SESSION["ses_DepId"];}?>" readonly>
<div id="tabs"><!--Div Tabs-->
    <ul>
     <li id="1"><a href="#dvNueva">Solicitudes</a></li>
     <li id="2"><a href="#dvGestion">Gestion</a></li>
    </ul>
  <div id="dvNueva">
         <table class="form" align="center">
          <thead>
            <tr>
              <th colspan="2">Solicitud de Crédito</th>
            </tr>
          </thead>
          <tbody>
          <tr>
            <td>Nit</td>
            <td><input type="number" name="nit" id="nit" class="InputG"></td>
          </tr>
          <tr>
            <td>Razon social</td>
            <td><input type="text" name="r_social" id="r_social" class="InputG" size="50"></td>
          </tr>
          <tr>
            <td>Representante legal</td>
            <td><input type="text" name="r_legal" id="r_legal" class="InputG" size="50"></td>
          </tr>
          <tr>
            <td>Cedula</td>
            <td><input type="number" name="cedula" id="cedula" class="InputG"></td>
          </tr>
          <tr>
            <td>Direccion</td>
            <td><input type="text" name="dir" id="dir" class="InputG" size="40"></td>
          </tr>
          <tr>
            <td>Oficina de Ventas</td>
            <td><select id="bodega" class="InputG"></select></td>
          </tr>
          <tr>
            <td>Departamento</td>
            <td><select name="dpto" id="dpto" class="InputG"></select></td>
          </tr>
          <tr>
            <td>Municipio</td>
            <td><select name="mpio" id="mpio" class="InputG"></select></td>
          </tr>
          <tr>
            <td>Telefono</td>
            <td><input type="tel" name="tel" id="tel" class="InputG"></td>
          </tr>
          <tr>
            <td>E-Mail</td>
            <td><input type="email" name="email" id="email" class="InputG"></td>
          </tr>
            <tr>
            <td>Plazo Sugerido</td>
            <td><input type="number" name="dias" id="dias" class="InputG" size="5"></td>
          </tr>
           <tr>
            <td>Cupo Sugerido</td>
            <td><input type="number" name="cupo" id="cupo" class="InputG"></td>
          </tr>
           <tr>
            <td>Lista Sugerido</td>
            <td><select id="lista" class="InputG"></select></td>
          </tr>
           <tr>
            <td>Documentacion</td> 
            <td><input type="file" name="ced" id="Docs" class="InputG"></td>
          </tr>
          <tr>
            <td colspan="2" align="center">
             <input type="button" class="btn_general EnviarE" value="Guardar" onClick="Insertar();">
             <input type="button" class="btn_general NewG" value="Limpiar" onClick="Limpiar();">
            </td>
          </tr>
          </tbody>
        </table>
  </div>
  <div id="dvGestion">
    <table class="form">
     <tbody>
      <tr>
       <td><select id="anio" class="InputG"></select></td>
       <td><select id="meses" class="InputG"></select></td>
       <td>
         <select id="estados" class="InputG">
          <option value="T">Todos los estados</option>
          <option value="E">Enviadas</option>
          <option value="R">Revisadas</option>
          <option value="S">Estudio</option>
          <option value="A">Aprobadas</option>
          <option value="D">Rechazadas</option>
          <option value="P">Aplazadas</option>
         </select>
       </td>
       <td><select id="Oficinas" class="InputG"></select></td>
       <td><input type="text" placeholder="filtro de busqueda" size="60" class="InputG" id="filtro" name="filtro"></td>  
      </tr>
     </tbody>
    </table>
     <div id="dvResultSolicitudes"></div>
  </div>
</div>
<div id="GestionSolicitudes">
 <table class="form" width="100%">
  <thead>
  </thead>
  <tbody>
   <tr>
    <td><div id="Comentarios" class="notas_g" style="height: 350px; text-align:justify;overflow:auto;"></div></td>
    
    <td rowspan="2" align="center">
     <table width="100%">
     <thead>
     <tr>
       <td colspan="2" align="center">
          <table class="form" width="100%">
           <thead>
             <tr>
              <th colspan="2">Datos de Solicitud</th>
             </tr>
             <tr style="display:none;">
               <th width="20%">ID Solicitud</th>
               <td id="tdId"></td>
              </tr>
             <tr>
               <th width="20%">Fecha Solicitud</th>
               <td id="tdFecha"></td>
              </tr>
              <tr>
               <th>Cliente</th>
               <td id="tdCliente"></td>
              </tr>
              <tr>
               <th>Usuario Solicita</th>
               <td id="tdUserSolicita"></td>
              </tr>
              <tr>
               <th>Estado Actual</th>
               <td id="tdEstado"></td>
              </tr>
              <tr style="display:none;">
               <th>ID Estado</th>
               <td id="tdIdEstado"></td>
              </tr>
           </thead>
          </table>
       </td>
      </tr>
     
      </thead>
      <tr>
       <td colspan="2" align="center" id="trOp"></td>
      </tr>
     </table>
    </td>
   </tr>
   <tr>
    <td><textarea id="AddComentario" class="notas_g"  onkeypress="AddObservacion(event,this.value);"></textarea></td>
   </tr>
  </tbody>
 </table>
</div>
<div id="DatosAprobacion" style="display:none;">
 <table class="form" width="100%">
  <tr>
    <td>Dias</td>
    <td><input type="number" class="InputG" id="diasAprob"></td>
  </tr>
  <tr>
    <td>Cupo</td>
    <td><input type="number" class="InputG" id="cupoAprob"></td>
  </tr>
  <tr>
    <td>Lista</td>
    <td><select class="InputG" id="listaAprob"></select></td>
  </tr>
  <tr>
    <td>Vendedor</td>
    <td><select  class="InputG" id="vendedorAprob"></select></td>
  </tr>
  <tr>
    <td>¿Tiene Codeudor?</td>
    <td>
     <select id="opcodeudor">
      <option value="N" selected>NO</option>
      <option value="S">SI</option>
     </select>
    </td>
  </tr>
  <tr>
   <td>&nbsp;</td>
   <td id="trCodeudor">
        <table class="form">
         <thead>
          <tr> 
           <th colspan="2">DATOS DE CODEUDOR</th>
          </tr>
         </thead>
          <tr>
            <td>Nombres</td>
            <td><input type="text" class="InputG" id="CodeudorNombres" size="50"></td>
          </tr>
          <tr>
            <td>Telefono</td>
            <td><input type="number" class="InputG" id="CodeudorTelefono"></td>
          </tr>
          <tr>
            <td>Direccion</td>
            <td><input type="text" class="InputG" id="CodeudorDireccion" size="40"></td>
          </tr>
          <tr>
            <td>Ocupacion/Cargo</td>
            <td><input type="text" class="InputG" id="CodeudorOcupacion" size="40"></td>
          </tr>
          </table>
   </td>
  </tr>
  <tr>
   <td colspan="2" align="center"><input type="button" class="btn_general EnviarE" value="Guardar" onClick="DatosAprobacion();"></td>
  </tr>
 </table>
 
 
</div>
</body>
</html>