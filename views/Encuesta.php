<?phP
 session_start();
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false); 
 include('../models/funciones.php');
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
<script type="text/javascript" src="../controllers/Encuesta.js"></script>
<title>Encuesta Proyecto SMI </title>
<style>
  body{
 font-size:12px;	 
 }
</style>
</head>

<body>
<input id="IdCli" type="hidden" readonly />
<input id="IdEnc" type="hidden" readonly />
<input id="IdEncForm" type="hidden" readonly />
<input id="tmp_vlr" type="hidden" readonly />
<input type="text" id="Rol" value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<div id="data">
</div>
<div id="tabs">
<ul >
   <li ><a href="#adjuntos" >Adjuntos</a></li>
   <li ><a href="#encuesta" >Encuesta</a></li>
</ul>
<div id="encuesta">
    <h2 style="width:100%; margin-left:0.1%">ENCUESTA PARA LA CARACTERIZACION DE LOS ESTABLECIMIENTOS FARMAC&Eacute;UTICOS</h2>
    <table width="90%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse; font-size:12px">
  <tbody>
    <tr>
      <td colspan="5">
         <table width="10%" cellpadding="1" cellspacing="0" align="right">
            <tr>
               <td class="fl_gris">Fecha</td>
               <td><input id="TxtFechaEnt" type="text" class="InputG" size="10"  readonly /></td>
            </tr>
         </table>
      </td>
    </tr>
    <tr>
      <td colspan="5" class="fl_gris">Nombre del Establecimiento/Raz&oacute;n Social</td>
    </tr>
    <tr>
      <td colspan="5">
      <input  type="text" class="input_encuest invisible out" tabindex="1" id="TxtEstablecimiento" onKeyPress="return exclusion(event)" maxlength="60" placeholder="nombre del establecimiento" />
      </td>
    </tr>
    <tr>
      <td class="fl_gris">Municipio/Barrio</td>
      <td colspan="4"><input type="text" class="input_encuest invisible out" tabindex="2" onKeyPress="return exclusion(event)" id="TxtmuniBarrio" maxlength="100" placeholder="Municipio y barrio" /></td>
      </tr>
    <tr>
      <td width="28%" class="fl_gris">Direcci&oacute;n</td>
      <td colspan="2"><input type="text" class="input_encuest invisible out" tabindex="3" onKeyPress="return exclusion(event)" id="TxtDireccion" maxlength="60" /></td>
      <td width="11%" class="fl_gris">Tel&eacute;fono</td>
      <td width="13%"><input type="text" class="input_encuest invisible out" tabindex="4" id="TxtTelefono" maxlength="15"  onKeyPress="return exclusion(event)" /></td>
    </tr>
    <tr>
      <td class="fl_gris">A&ntilde;o de Apertura</td>
      <td width="29%"><input type="text" class="input_encuest invisible out" tabindex="5" maxlength="4" id="apertura" /></td>
      <td colspan="2" class="fl_gris">Numero de Empleados que Laboran</td>
      <td><input type="text" class="input_encuest invisible out" tabindex="6" onKeyPress="return vnumeros(event)" id="Txtn_empleado" /></td>
    </tr>
    <tr>
      <td colspan="5">&nbsp;</td>
    </tr>
  </tbody>
</table>
<!--  -->
   <table width="90%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
      <tr>
         <td colspan="2" class="fl_gris " align="center" style="text-align:center">DATOS DEL PROPIETARIO</td>
      </tr>
      <tr>
         <td width="36%" class="fl_gris">Nombre del Propietario</td>
         <td><input type="text" class="input_encuest invisible out" onKeyPress="return exclusion(event)" tabindex="7" id="TxtPropietario" /></td>
      </tr>
      <tr>
        <td class="fl_gris">Nivel de Educaci&oacute;n</td>
        <td><input type="text" class="input_encuest invisible out" onKeyPress="return exclusion(event)" tabindex="8" id="TxtNivelEduPro" /></td>
      </tr>
      <tr>
        <td class="fl_gris">&iquest; Labora en el Establecimiento?</td>
        <td>
           Si&nbsp; <input type="radio" class="InputG" id="labora_si" name="labora" value="1" /> &nbsp; &nbsp;
           No&nbsp;<input type="radio" class="InputG" id="labora_no" value="0" name="labora" checked />
        </td>
      </tr>
      <tr>
         <td class="fl_gris"> &iquest; Es el Responsable del establecimiento?</td>
         <td >Si&nbsp;
           <input type="radio" class="InputG" id="responsable_si" name="responsable" value="1" />
&nbsp; &nbsp;
           No&nbsp;<input type="radio" class="InputG" id="responsable_no" name="responsable" checked value="0" /></td>
      </tr>
    </table>
    <p align="center">En caso de que el propietario no sea el responsable del establecimiento</p>
    <table width="90%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
      <tbody>
        <tr>
          <td colspan="2" class="fl_gris" style="text-align:center">DATOS DEL RESPONSABLE DEL ESTABLECIMIENTO</td>
        </tr>
        <tr>
          <td width="26%" class="fl_gris">Nombre del Responsable</td>
          <td width="74%"><input type="text" class="input_encuest invisible out"  onKeyPress="return exclusion(event)" tabindex="9" id="TxtRbleEstablecimiento" placeholder="Nombre representante" /></td>
        </tr>
        <tr>
          <td class="fl_gris">Nivel de educaci&oacute;n</td>
          <td><input type="text" class="input_encuest invisible out"  onKeyPress="return exclusion(event)" tabindex="10" id="TxtNivelEduResp" /></td>
        </tr>
        <tr>
          <td colspan="2">&nbsp;</td>
        </tr>
      </tbody>
</table>

<!--  -->
    <table width="90%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
  <tbody>
    <tr>
      <td colspan="6" class="fl_gris">Uso de tecnolog&iacute;as</td>
    </tr>
    <tr>
      <td>&iquest; Posee Computador?</td>
      <td>Si&nbsp;&nbsp;&nbsp;</td>
      <td><input type="radio" class="InputG" id="poseepc_si" name="poseepc" value="1" /></td>
      <td>&nbsp;</td>
      <td>No</td>
      <td><input type="radio" class="InputG" id="poseepc_no" name="poseepc" value="0" checked /></td>
      </tr>
    <tr>
      <td>&iquest; Tiene acceso a internet en el establecimiento?</td>
      <td>Si&nbsp;&nbsp;&nbsp;</td>
      <td><input type="radio" class="InputG" id="acces_int_si" name="acces_int" value="1" /></td>
      <td>&nbsp;</td>
      <td>No </td>
      <td><input type="radio" class="InputG" id="acces_int_no" name="acces_int" value="0" checked /></td>
      </tr>
    <tr>
      <td>Como realiza el proceso de compras</td>
      <td>Manual&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td><input type="radio" class="InputG" id="compras_m" name="compras" value="m" checked /></td>
      <td>&nbsp;</td>
      <td>Sistematizado</td>
      <td><input type="radio" class="InputG" id="compras_s" name="compras" value="s" /></td>
      </tr>
    <tr>
      <td height="21">Como maneja el inventario</td>
      <td>Manual&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td><input type="radio" class="InputG" id="inventario_m" name="inventario" value="m" checked /></td>
      <td>&nbsp;</td>
      <td>Sistematizado</td>
      <td><input type="radio" class="InputG" id="inventario_s" name="inventario" value="s" /></td>
      </tr>
    <tr>
      <td rowspan="2">&iquest; Posee un software para el manejo de las compras e inventarios?</td>
      <td>Si&nbsp;&nbsp;&nbsp;</td>
      <td><input type="radio" class="InputG" id="software_si" name="software"  value="1" /></td>
      <td>&nbsp;</td>
      <td>No</td>
      <td><input type="radio" class="InputG" id="software_no" name="software" value="0" checked /></td>
      </tr>
    <tr>
      <td colspan="5">&iquest;Cu&aacute;l?
        <input type="text" class="input_encuest invisible out" tabindex="11" id="Txtnomb_software" onKeyPress="return exclusion(event)" readonly /></td>
      </tr>
    <tr>
      <td>En caso de ser afirmativa la respuesta anterior.&iquest; Cu&aacute;l es el nivel de satisfacci&oacute;n con el software que posee?</td>
      <td colspan="5"><table width="100%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
        <tbody>
          <tr>
            <td width="33%">Insatisfecho              </td>
            <td width="33%">Normal              </td>
            <td width="33%">Muy satisfecho              </td>
          </tr>
          <tr>
            <td><input type="radio" class="InputG" id="satisfaccion_i" value="i" name="satisfaccion" /></td>
            <td width="33%"><input type="radio" class="InputG" id="satisfaccion_n" value="n" name="satisfaccion" checked /></td>
            <td width="33%"><input type="radio" class="InputG" id="satisfaccion_m" value="m" name="satisfaccion" /></td>
          </tr>
        </tbody>
      </table></td>
      </tr>
    <tr>
      <td>&iquest;  Le gustar&iacute;a contar con un software que le permita gestionar adecuadamente las compras y el inventario?</td>
      <td>Si&nbsp;&nbsp;</td>
      <td><input type="radio" class="InputG" id="contar_soft_si" name="contar_soft" value="1" /></td>
      <td>&nbsp;</td>
      <td>No</td>
      <td><input type="radio" class="InputG" id="contar_soft_no" name="contar_soft" value="0" checked /></td>
      </tr>
  </tbody>
</table>

<!--  -->
<table width="90%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
 <tr>
    <td colspan="4" class="fl_gris">Nivel de Productividad</td>
 </tr>
  <tr>
    <td colspan="3">Porcentaje de ventas perdidas por faltantes de prodcutos</td>
    <td width="21%"><input type="text" class="input_encuest invisible out" tabindex="12" onKeyPress="return exclusion(event)" id="Txtpcj_faltantes" /></td>
  </tr>
  <tr>
    <td colspan="3">Porcentaje de perdida por vencimiento de producto</td>
    <td><input type="text" class="input_encuest invisible out" tabindex="13" onKeyPress="return exclusion(event)" id="Txtpcj_vencimientos" /></td>
  </tr>
  <tr>
    <td colspan="3">Porcentaje de ventas perdidas por falta de competitividad en precio</td>
    <td><input type="text" class="input_encuest invisible out" tabindex="14" onKeyPress="return exclusion(event)" id="Txtpcj_precios" /></td>
  </tr>
  <tr>
    <td colspan="3">Porcentaje de descuadre de inventario</td>
    <td><input type="text" class="input_encuest invisible out" tabindex="15" onKeyPress="return exclusion(event)" id="Txtpcj_descuadre" /></td>
  </tr>
  <tr>
    <td colspan="3">Porcentaje de p&eacute;rdidas por vender por debajo del margen</td>
    <td><input type="text" class="input_encuest invisible out" tabindex="16" onKeyPress="return exclusion(event)" id="Txtpcj_margen" /></td>
  </tr>
  <tr>
    <td height="26" colspan="3" class="fl_gris">Promedio de medicamentos-unidades/d&iacute;a</td>
    <td height="26"><input type="text" class="input_encuest invisible out" tabindex="17" onKeyPress="return vnumeros(event)" id="Txtpromediound" value="0" /></td>
  </tr>
  <tr>
    <td width="40%" colspan="2" rowspan="2" class="fl_gris">Su promedio de ventas diarias oscila entre</td>
    <td colspan="2">
      <table width="100%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
        <tbody>
          <tr>
            <td width="46%">Mas de $500.000</td>
            <td width="7%" ><input type="radio" class="InputG out" id="promedio_ven_5" name="promedio_ven" value="5" checked /></td>
            <td width="40%" >Entre $500.000-$1.000.000</td>
            <td width="7%"><input type="radio" class="InputG out" id="promedio_ven_5-1" value="5-1" name="promedio_ven" /></td>
            </tr>
          </tbody>
      </table></td>
    </tr>
  <tr>
    <td colspan="2"><table width="100%" border="1" cellpadding="2" cellspacing="0" align="center" style="border-collapse:collapse;font-size:12px">
      <tbody>
        <tr>
          <td width="46%">Entre $1.000.000-$2.000.000</td>
          <td  width="7%" ><input type="radio" class="InputG out" id="promedio_ven_1-2" value="1-2" name="promedio_ven" /></td>
          <td  width="40%">M&aacute;s de $2.000.000 &iquest; Cuanto?</td>
          <td width="7%" ><input type="radio" class="InputG out" id="promedio_ven_2" value="2" name="promedio_ven" /></td>
        </tr>
      </tbody>
    </table></td>
    </tr>
  <tr>
    <td colspan="4">&nbsp;</td>
  </tr>
  <tr>
    <td class="fl_gris">&iquest;El establecimiento presta servicio de domicilio?</td>
    <td colspan="3">Si&nbsp;
      <input type="radio" class="InputG" id="domicilio_si" name="domicilio" value="1" />
&nbsp;
           No
        <input type="radio" class="InputG" id="domicilio_no" name="domicilio" value="0"  checked/></td>
    </tr>
  <tr>
    <td colspan="4"></td>
 </tr>
  <tr>
    <td colspan="3">&iquest; Le gustar&iacute;a participar en capacitaciones gratuitas de compras y manejo de inventarios?</td>
    <td>Si&nbsp;
      <input type="radio" class="InputG" id="capacitacion_si" name="capacitacion" value="1" />
&nbsp;
           No
        <input type="radio" class="InputG" id="capacitacion_no" name="capacitacion" value="0" checked /></td>
  </tr>
  <tr>
    <td colspan="4"></td>
 </tr>
</table>
    
</div>
<div id="adjuntos">

      <table  class="form" align="center" cellpadding="0" cellspacing="0" width="50%">
      <thead>
       <tr>
        <th colspan="2" align="center">PROYECTO SMI- IMPULSA DF ROMA 2016</th>
       </tr>
       <tr>
         <th colspan="2"></th>
       </tr>
       </thead>
   
       
        <tbody> 
       <tr >
         <td width="30%">Nombre Cliente</td>
         <td><input type="text" autofocus id="TxtCliente" class="InputG Back_in"  size="70" placeholder="Nombre del Cliente" tabindex="1"  /></td>
       </tr>
       <tr>
         <td width="30%">Razon Social</td>
         <td><input type="text" id="TxtRazonSocial" size="70" class="InputG" placeholder="Razon Social" tabindex="2" readonly /><br></td>
       </tr>
       <tr>
         <td width="30%">Nit</td>
         <td><input type="text" id="TxtNit" size="30" class="InputG" placeholder="Nit"   onKeyPress="return vnumeros(event)"  readonly /><br></td>
       </tr>
       <tr>
         <td>Representante Legal</td>
         <td><input type="text" id="Txtrte_legal" size="70" class="InputG" placeholder="Representante Legal" tabindex="2" onKeyPress="return vletras_espacios(event)"  /></td>
       </tr>
       <tr>
         <td width="30%">Realiza Encuesta</td>
         <td><input type="text" id="TxtRealizaEncuesta" size="40" class="InputG" placeholder="Nombre del Encuestado" tabindex="3" onKeyPress=""  /></td>
       </tr>
       <tr> 
        <td width="30%">Estado Proc.</td>
        <td><input type="text" id="TxtEstado" size="40" class="InputG" value="No Encuestado" tabindex="6"  readonly  /></td>
        </tr>
       <tr>
        <td colspan="2" align="center">ENCUESTA</td>
        </tr>
       <tr>
        <td width="30%">Reallizo&nbsp;Encuesta</td>
        <td><table width="155" border="0"  style="display:">
          <tbody>
            <tr>
              <td width="22">Si</td>
              <td width="46"><div id="DvChkModReg1" class="DivCheckBox"></div></td>
              <td width="25">No</td>
              <td width="44"><div id="DvChkModReg2" class="DivCheckBox DivCheckBoxTrue"></div></td>
            </tr>
          </tbody>
        </table></td>
        </tr>
       <tr>
        <td width="30%">Sensibilizacion&nbsp;Proyecto?</td>
        <td><table width="155" border="0" >
          <tbody>
            <tr>
              <td width="22">Si</td>
              <td width="46"><div id="DvChkModReg3" class="DivCheckBox"></div></td>
              <td width="22">No</td>
              <td width="46"><div id="DvChkModReg4" class="DivCheckBox DivCheckBoxTrue"></div></td>
            </tr>
          </tbody>
        </table></td>
        </tr>
       <tr>
        <td width="30%">Acta&nbsp;de&nbsp;Compromiso</td>
        <td><table width="155" border="0"  >
          <tbody>
            <tr>
              <td width="22">Si</td>
              <td width="46"><div id="DvChkModReg5" class=" DivCheckBox"></div></td>
              <td width="22">No</td>
              <td width="46"><div id="DvChkModReg6" class="DivCheckBox DivCheckBoxTrue"></div></td>
            </tr>
          </tbody>
        </table></td>
        </tr>
       <tr>
         <td width="30%">Material&nbsp;Didactico&nbsp;Entregado</td>
         <td><table width="155" border="0" >
           <tbody>
             <tr>
               <td width="22">Si</td>
               <td width="46"><div id="DvChkModReg7" class=" DivCheckBox"></div></td>
               <td width="22">No</td>
               <td width="46"><div id="DvChkModReg8" class="DivCheckBox DivCheckBoxTrue"></div></td>
             </tr>
           </tbody>
         </table></td>
       </tr>
       <tr>
         <td colspan="2" align="center">ARCHIVOS ADJUNTOS</td>
         </tr>
       
       <tr>
         <td width="30%">Acta&nbsp;Sencibilizacion</td>
         <td><input type="file" onchange="subirArchivo(this)" tabindex="4"  id="TxtFActaSen" name="TxtFActaSen" class="InputG" />&nbsp;&nbsp;<div class="divsubido" id="div1"> </div></td>
       </tr>
       <tr>
         <td width="30%">Encuesta</td>
         <td><input type="file" onchange="subirArchivo(this)" tabindex="5" id="TxtFEncuesta" class="InputG" />&nbsp; &nbsp;<div class="divsubido" id="div2"></div></td>
       </tr>
       <tr>
         <td width="30%">Foto&nbsp;Visita</td>
         <td><input type="file" onchange="subirArchivo(this)" tabindex="6" id="TxtFoto" class="InputG" />&nbsp;&nbsp;<div class="divsubido" id="div3"></div></td>
       </tr>
       <tr>
         <td width="30%">Acta&nbsp;Compromiso</td>
         <td><input type="file" onchange="subirArchivo(this)" tabindex="7" id="TxtFActaComp" class="InputG" />&nbsp;&nbsp;<div class="divsubido" id="div4"></div></td>
        </tr>
        
       <thead>
        <tr>
         <th colspan="4"></th>
        </tr>
       </thead>
       
       <tr>
        <td colspan="2" align="center">
         <button class="btn_general NewG"      id="btnNuevo"><span>Nueva&nbsp;Registro</span></button>&nbsp;&nbsp;
         <button class="btn_general GuardarG"   id="btnGuardar"><span id="SpanBtnGuardar">Guardar</span></button>&nbsp;&nbsp;
        
        </td>
       </tr> 
       
       </tbody>    
      </table>
</div>

</div><!-- data -->
</body>
</html>