<?php 
    require("../models/funciones.php");
    session_start();
    Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="../lib/js/functions.js"></script>
<script type="text/javascript" src="../lib/js/base64.js"></script>
<script type="text/javascript" src="../controllers/Seguimiento.js"></script>
<style>
 body{
	font-size:12px; 
 }
</style>
<title>Seguimiento de encuesta</title>
</head>

<body>
 <table align="center" cellpadding="3" cellspacing="0"  border="0" width="100%" class="" id="filtros">
    <thead style=" color:#0000">
       <tr> 
         <th width="6%" align="left">Filtro Nombre</th>
         <th width="31%" align="left"><input style="float:left" type="text" class="InputG" size="47" id="TxtFiltro" /></th>
         <th width="20%" align="left">
          Procesos
           <select id="SlcEstadosProc" class="InputG" style="width:150px">
             <option value="0">Todos</option>
             <option value="2100">Medellín</option>
             <option value="2200">Bogotá</option>
              
           </select>
         </th>
         <th width="43%" align="left">
          <div style="width:450px; height:150x; display:none">          
          <table width="350" border="0">
           <tbody>
             <tr>
               <td><span>Fecha&nbsp;Ini.</span>: </td>
               <td><input type="text" class="InputG" id="TxtFechIni" readonly  size="10"/></td>
               <td><span>Fecha&nbsp;Final.</span>: </td>
               <td><input type="text" class="InputG" id="TxtFechFin" readonly size="10" /></td>
             </tr>
           </tbody>
         </table>
         </div>
         </th>
       </tr>
       <tr >
         <th colspan="5" align="left" >
          
            <table width="100%" border="0" align="left" cellpadding="1" cellspacing="0">
                 <tbody >
                   <tr >
                     <td width="35%" rowspan="2">
                       <fieldset>
                         <legend>
                           Cumplimiento
                         </legend>
                         <table width="300" border="0">
                           <tbody>
                             <tr>
                               <td>Realizo Encuesta</td>
                               <td><input type="checkbox" id="realizo_encuesta" class="InputG" /></td>
                               <td>Sencibilizacion</td>
                               <td><input type="checkbox" id="sencibilizacion" class="InputG" /></td>
                             </tr>
                             <tr>
                               <td>Acta de Compromiso</td>
                               <td><input type="checkbox" id="acta_compromiso" class="InputG" /></td>
                               <td>Material Didactico</td>
                               <td><input type="checkbox" id="material_didactico" class="InputG" /></td>
                             </tr>
                            </tbody>
                         </table>
                         
                        </fieldset>                     </td>
                     <td width="2%"></td>
                     <td width="63%" rowspan="2">
                  <fieldset>
                     <legend>Archivos Montados</legend>
                      <table width="70%" border="0">
                         <tr>
                            <td width="104">Subio Acta Sencibilizacion</td>
                            <td width="22"><input type="checkbox" id="up_a_sencibilizacion" class="InputG" /></td>
                            <td width="8">&nbsp;</td>
                            <td width="137">
                               Subio Doc. Encuesta
                            </td>
                            <td width="42"><input type="checkbox" id="up_doc_encuesta" class="InputG" /></td>
                           <td width="66" rowspan="2">
                           <button class="" onClick="ExportExcel(event)"><span>Exportar</span></button>
                             </td> 
                         </tr>
                         <tr>
                            <td>Subio Foto Visita</td>
                            <td><input type="checkbox" id="up_foto" class="InputG" /></td>
                            <td>&nbsp;</td>
                             <td>Subio Acta Compromiso</td>
                             <td><input type="checkbox" id="up_a_compromiso" class="InputG" /></td>
                         </tr>
                         
                         
                      </table>
                  </fieldset>   
                  </td>
                </tr>
               </tbody>
		   </table>
         </th>
        </tr>
    </thead>
    
 </table>
 <hr>
 <div id="resultados">
 </div>
 <div style="width:100%; height:40px;" id="totales">
    <table width="32%" border="0" style="float:left">
          <tbody>
            <tr>
              <td width="6%">Subieron Encuesta</td>
              <td width="2%"><div class="datos_salida" id="s_encuesta"></div></td>
              <td width="6%">Subieron Acta Sencibilizacion</td>
              <td width="2%"><div class="datos_salida" id="s_senci"></div></td>
              <td width="6%">Subieron Foto Visita</td>
              <td width="2%"><div class="datos_salida" id="s_foto"></div></td>
              <td width="6%">Subieron Acta Compromiso</td>
              <td width="2%"><div class="datos_salida" id="s_comp"></div></td>
            </tr>
          </tbody>
		</table>
        
         <table  width="36%" border="0" style="float:left; margin-left:3%;">
            <tbody>
               <tr>
                  <td width="7%">Total Registros</td>
                  <td width="2%"><div class="datos_salida" id="total_reg"></div></td>
                  <td width="7%">Completos</td>
                  <td width="2%"><div class="datos_salida" id="completos"></div></td>
                  <td width="7%">Cumplidos Completos</td>
                  <td width="2%"><div class="datos_salida" id="pcj_cumplidos"></div></td>
                  <td width="7%">Visitados</td>
                  <td width="2%"><div class="datos_salida" id="pcj_dilig"></div></td>
               </tr>
            </tbody>
    </table>
    <table  width="18%" border="0" style="float:right">
            <tbody>
               <tr>
                  <td width="7%">Digitaron Encuesta</td>
                  <td width="2%"><div class="datos_salida" id="d_encuesta"></div></td>
                  <td width="7%">No digitaron Enc</td>
                  <td width="2%"><div class="datos_salida" id="n_d_encuesta"></div></td>
               </tr>
            </tbody>
    </table>
 </div>
</body>
</html>