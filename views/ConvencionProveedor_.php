<?php 
session_start();
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
 include('../models/funciones.php');
 ///echo $_SESSION["ses_NitPro"];
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Convencion</title>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.blockUI.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/ConvencionProveedor.js?<?php  echo(rand()); ?>"></script>
</head>
<style>
 .vendedor{
	font-family:"Gill Sans", "Gill Sans MT", "Myriad Pro", "DejaVu Sans Condensed", Helvetica, Arial, sans-serif;
	font-size:18px;
	text-align:left;
	font-weight:800;
 }
</style>
<body>
<input type="hidden" id="rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";}   ?>"  />
<input type="hidden" id="codigo_sap"  value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"];}else{ "0";}   ?>"  />
<input type="hidden" id="login"        value="<?php if(!empty($_SESSION["ses_Login"] )){ echo $_SESSION["ses_Login"];}else{ "0";}   ?>"  />
<input type="hidden" id="org"          value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="oficina"      value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden" readonly id="Id"  value="0" />
<input type="hidden" readonly id="tmp" value="" />
<input type="hidden" readonly id="zona" value="0" />
<div id="Tabs"><!--Div Tabs-->
    <ul>
     <li id="1"><a href="#Tab1">Seguimiento</a></li>
     <li id="2"><a href="#Tab2">Seguimiento general</a></li>
    <!-- <li id="3"><a href="#Tab4">Reaking</a></li>-->
    </ul>
    
    <div id="Tab1">
       
 <table class="form" border="0" cellpadding="4" cellspacing="0" width="100%" style="display:" id="estado_ventas" >
<thead> 
  <tr>
     <th  colspan="3">CONVECION DE PROVEEDORES</th>
  </tr>
  <tr>
     <td colspan="3" >
       <span class="vendedor" id="vendedor"></span>
       <table width="427" border="1">
         <tbody>
           <tr>
             <td width="44">Oficina</td>
             <td width="42"><select name="oficina_ventas" class="InputG" id="oficina_ventas">
               </select></td>
             <td width="78"><button class="btn_general  EnviarE" id="Consultar">Consultar</button></td>
             <td width="76"> <button class="btn_general ExpEx" id="Exportar"  onClick="fnExcelReport('tabla_r');" style="display:none">Exportar</button></td>
             <td width="153">
             
             <TABLE id="tr_fechas" style="display:none">
                <tr>
                   <td>Fecha inicial</td>
                   <td><input type="text"  id="Fecha_ini" class="InputG" readonly /></td>
                   <td>Fecha Final</td>
                   <td><input type="text"  id="Fecha_fin" class="InputG" readonly /></td>
                </tr>
             </TABLE>
             </td>
             </tr>
           </tbody>
       </table></td>
     </tr>
  <tbody> 
    <tr>
      
      <td width="91%">
        <table>
          <tr>
            <td width="72">Ventas</td>
            <td width="83" id="tr_total_ventas"></td>
            <td width="48" >Montos</td>
            <td width="53"  id="tr_total_montos"></td>
            <td width="83"  >Porcentaje Cumplimiento</td>
            <td width="45"  id="tr_cump_general"></td>
            </tr>
          </table>
      </td>
    </tr>
    <tr>
      <td colspan="2"> <hr></td>
    </tr>
    <tr>
      <td colspan="3">
        <div id="resultados" style="max-width:100%;  max-height: 500px; overflow:auto"></div>
        </td>
      </tr>
  </tbody>
</table>




<table id="Encabezado" class="form" cellpadding="4" cellspacing="0" align="center" border="0" width="35%">
                 <thead>
                   <th colspan="2">PROVEEDOR DE MES</th>
                   </thead>
                  </tr>
                  <tr>
                    <td colspan="2"><hr></td>
                  </tr>
                  <tr>
                    <td>Oficina</td>
                    <td><select id="SlcOficina" class="InputG" > </select></td>
                  </tr>
                  <tr>
                     <td>N° &nbsp;Laboratorios</td>
                     <td>
                       <INPUT type="text"  class="InputG" id="numero_l" onKeyPress="return vnumeros(event)" />
                     </td>
                  </tr>
                  <tr>
                    <td>Nombre &nbsp; de &nbsp;evento</td>
                    <td><input type="text" class="InputG" id="TxtNombreEvento"  size="50" /> </td>
                  </tr>
                  <tr>
                    <td>Fecha&nbsp; inicial</td>
                    <td><input type="text" class="InputG" id="FechaIni" size="10" readonly /></td>
                  </tr>
                  <tr>
                    <td>Fecha &nbsp;Final</td>
                    <td><input type="text" class="InputG" id="FechaFin" size="10" readonly /></td>
                  </tr>
                  <tr>
                    <td colspan="2">&nbsp;</td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <button class="btn_general GuardarG" id="BtnCrearEvento">Crear&nbsp; evento</button>
                    </td>
                  </tr>  
              </table>
              
              
 <table  id="DesGrupo"  class="form" width="80%" align="center" border="1"  style="display:none"  >
   <tr>

     <td  width="40%" align="center">
          <table class="form" cellpadding="4" cellspacing="0" border="0" width="100%" align="center">
            <tr>
              <thead>
                 <th colspan="2">Datos del grupo</th>
              </thead>
            </tr>
            <tr>
               <td colspan="2"><span id="DesOfi"></span></td>
            </tr>
            <tr>
               <td colspan="2"><span id="NLab"></span></td>
            </tr>
            <tr>
               <td colspan="2" ><hr></td>
            </tr>
            <tr>
               <td>NOMBRE GRUPO</td>
               <td><input id="TxtNombre" class="InputG" type="text"  size="50" placeholder="Nombre del grupo" /> </td>
            </tr>
            
            
            <tr>
               <td >G. ARTICULOS</td>
                <td>
                  <fieldset >
                      <input  type="text" id="TxtGrupoArt" class="InputG" size="50" placeholder="Buscar Grupo articulo" />
                       
                      <div id="ListGrupos" class="GrupoArt" style="max-height:200px; overflow:auto"></div>
                  </fieldset>
               </td>
            </tr>
            <tr>
               <td colspan="2" >
                 <div id="GruposSelect" style="max-height:110px;  min-height:110px; overflow:auto"  class="GrupoArt"></div>
               </td>
            </tr>
          <tr>
              <td colspan="2"><button class="btn_general AddG" id="AddGroup">Agregar</button> <button class="btn_general GuardarG" id="Confirmar">Confirmar</button> &nbsp;&nbsp;<span id="lab_creados">0</span> de <span id="total_tab">0</span></td>
            </tr>
         </table>
     
     </td>
     <td  width="30%" valign="top" >
       <table class="form" cellpadding="4" cellspacing="0" align="center" width="100%">
       <tr>
         <thead>
           <th height="">GRUPOS CREADOS</th>
         </thead>
       </tr>
       <tr>
          <td colspan="2">
              <table class="form" width="100%" cellpadding="2" cellspacing="0" align="center" border="1" id="TabListGrupos">
                
               
              </table>
          </td>
       
       </tr>
       </table>
       <div class="" id="DivGruposCreados" style="max-height:400px; overflow:auto"></div>
     </td>
   </tr>
 </table>
 
  <div id="seguimiento" style="display:none">
      <table border="1" width="100%">
        <tr>
          <td colspan="2"><button id="Guardar" class="btn_general">Guardar</button></td>
        </tr>
        <tr>
          <td>
           <div id="tabla_confirmados" style="display:">
           </div>
          </td>
        </tr>
      </table>
  </div>
  <div id="VentasZonas" style="display:none; background-color:#FFFFFF; width:100%; height:500px;">
      <h4 align="center">VENTAS POR LABORATORIOS </h4>
      <hr>
      <div id="DatosVentasZonas" style="max-height:400px; overflow: scroll"></div>
	  <div>
		   <table>
		     <tr>
			 <td><b>CUMPLIDOS</b> </td>
			 <td style="color:green"><span id="lab_cumplidos"></span></td>
			 <td></td>
			 <td style="color:darkred"><b>FALTANTES</b> </td>
		     <td style="color:darkred"><b><span id="lab_faltantes"></span></b></td>
			 </tr>
		  </table>
	  </div>
  </div>
    
    </div>
       <div id="Tab2">
    
        <table id="" cellpadding="3" cellspacing="0" border="0" class="form" width="100%">
          <thead>
            <th colspan="4">SEGUIMIENTO GENERAL CONVENCION DE PROVEEDORES
              </thead></th>
            </tr>
          <tr>
            <td width="5%">OFICINA</td>
            <td  width="5%"><select class="InputG" id="oficina_rep_general">
                
            </select></td>
            <td  width="5%" ><button class="btn_general BuscarG" id="BtnRptGeneral">Consultar</button></td>
            <td width="52%"><table width="300" align="left" border="1">
              <tbody>
                <tr>
                  <td>Fecha Inicial</td>
                  <td>
                  <input type="text" class="InputG" id="FechaInig" size="10" readonly />
                  </td>
                  <td>Fecha Final</td>
                  <td>
                  <input type="text" class="InputG" id="FechaFing" size="10" readonly />
                  </td>
                </tr>
              </tbody>
            </table></td>
          </tr>
          <tr>
            <td colspan="3"><hr></td>
          </tr>
          <tr>
            <td colspan="4">
              <div id="DivRptGeneral">
                
              </div>
            </td>
          </tr>
        </table>
    </div>
    
 </div>



<!--<div id="img_cancun" style="width:96%;top:6% ; left:3%; position:fixed;"  >
  <center> <img src="../resources/images/cancun.png" style="width:95%"   />
  
  <h4 style="color:#F3F3F3; background-color:#2F91D8 ; font-size:28px;font-family:Gotham, 'Helvetica Neue', Helvetica, Arial, sans-serif ; font-weight:700; top:20%; text-align:center; position:fixed" id="h_texto"></h4>
  </center>
   
</div>-->


</body>
</html>