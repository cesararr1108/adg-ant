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
<title>Incentivos</title>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<script type="text/javascript" src="../lib/js/jquery-1.8.3.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery.keyz.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../controllers/IncentivosMercadeo.js?<?php  echo(rand()); ?>"></script>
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
<input type="hidden" id="rol"          value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";}   ?>"  />
<input type="hidden" id="codigo_sap"   value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"];}else{ "0";}   ?>"  />
<input type="hidden" id="login"             value="<?php if(!empty($_SESSION["ses_Login"] )){ echo $_SESSION["ses_Login"];}else{ "0";}   ?>"  />
<input type="hidden" id="org"               value="<?php echo $_SESSION["ses_NumOrg"]; ?>"     readonly />
<input type="hidden" id="oficina"           value="<?php echo $_SESSION["ses_OfcVentas"]; ?>"  readonly />
<input type="hidden"  readonly id="Id"      value="0" />
<input type="hidden"  readonly id="tmp"     value=""  />
<input type="hidden"  readonly id="zona"    value="0" />
<input type="hidden"    readonly id="tipoInc" value="0" />
<div id="Tabs"><!--Div Tabs-->
    <ul>
     <li id="1"><a href="#Tab1">Incentivos</a></li>
     <li id="2"><a href="#Tab2">Incentivos por monto</a></li>
     <li id="3"><a href="#Tab3">Seguimiento</a></li>
     <li id="4"><a href="#Tab4">Liquidar</a></li>
    </ul>
    
    <div id="Tab1">
       <center><h4>INCENTIVOS ACTIVOS MES <?PHP $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                                                      echo  strtoupper($meses[((int)date("m")-1)]);  ?></h4></center>
       <hr>
       <div id="div_listado_inc">
       </div>
    </div>
    
    <div id="Tab2">
       <br>
           <!-- <table class="form" cellpadding="6" id="tab_tipos_inc" cellspacing="1" align="center" border="0" width="40%" >
            <tr>
               <td align="center">MONTO</td>
               <td align="center">PRODUCTOS</td>
            </tr>
             <tr>
         
                  <td align="center"><img  src="../resources/icons/inc_monto.png" title="INCENTIVOS POR MONTOS" width="80" height="80" onClick="IniciarInc(1)"  /></th>
                  <td align="center"><img  src="../resources/icons/inc_productos.png" title="INCENTIVOS POR PRODUCTOS" width="80" height="80" onClick=<derw34234"IniciarInc(2)"  /></th>
             
             </tr>
            </table>-->
            
          <!--  <table class="form" cellpadding="6" id="tab_IncProductos" cellspacing="1" align="center" border="0" width="40%" >
                  <tr>
                    <thead>
                      <th colspan="2">INCENTIVOS POR PRODUCTOS</th>
                    </thead>
                  </tr>
                  <tr>
                    <td>Oficina</td>
                    <td>
                      <select  id="OficiProd" class="InputG oficinas">
                      </select>
                    
                    </td>
                  </tr>
                  <tr>
                    <td>Tipo U.</td>
                    <td><select id="" class="InputG">
                          <option value="z">ZONA</option>
                          <option value="v">VENDEDOR</option>
                          <option value="t">TELEVENDEDOR</option>
                    </select></td>
                  </tr>
                  <tr>
                    <td>Estado</td>
                     <dt
                  </tr>
            </table>--><!-- INCENTIVOS POR PRODUCTOS   -->
             <table id="Encabezado2" class="form" cellpadding="4" cellspacing="0" align="center" border="1" width="45%" style="display:">
                <thead>
                   <th colspan="4">INCENTIVOS POR PRODUCTOS 
                     </thead></th>
                  </tr>
                <tr>
                   <td width="14%">Oficina</td>
                   <td width="23%">
                   <select class="oficinas InputG" id="oficina_inc_prod" style="width:200px" >
                   </select>
                   </td>
                   <td width="17%">Tipo&nbsp;Incentivo</td>
                   <td width="46%">
                   <select name="titpo_inc_prod" class="InputG" id="titpo_inc_prod">
                     <option value="1" selected>Venta en valor</option>
                     <option value="2">producto por unidades</option>
                     <option value="3" >Producto en valores</option>
                   </select></td>
                </tr>
                <tr>
                  <td>Descricion </td>
                  <td colspan="3">
                  <input type="text" class="InputG" id="TxtNombreEvento"  size="70" />
                  </td>
                </tr>
                <tr>
                  <td>Fecha Inicial</td>
                  <td ><input type="text" class="InputG" id="FechaIni" size="24" readonly  /></td>
                  <td>Fecha Final</td>
                  <td><input type="text" class="InputG" id="FechaFin" size="24" readonly /></td>
                </tr>
                <tr>
                  <td>Incentivo</td>
                  <td >
                  <select class="InputG" style="width:200px" id="incentivo" >
                     
                  </select>
                  </td>
                  <td colspan="2">
                  <input id="DetInc" class="InputG" maxlength="14" type="text"  value="0" />
                  <select id="premios" class="InputG" style="display:none">
                  </select>
                  </td>
                </tr>
                <tr>
                  <td height="37">Estado</td>
                  <td >
                  <select style="width:200px" name="estado" class="InputG" id="estado" >
                    <option value="A">ACTIVO</option>
                    <option value="I">INACTIVO</option>
                  </select></td>
                  <td colspan="2">&nbsp;</td>
                </tr>
                <tr>
                  <td colspan="4">
                  
                  <fieldset>
                    <legend>Tipo Cuota</legend>
                        <table>
                          <tr>
                            <td>Sin cuota</td>
                            <td><input id="sin_cuota" name="maneja_cuota" class="InputG" type="radio" checked  value="n" /></td>
                            <td>&nbsp;</td>
                            <td>Cuota individual</td>
                            <td><input id="cuota" name="maneja_cuota" class="InputG" type="radio" value="s"  /></td>
                            <td></td>
                            <td>Cuota pull</td>
                            <td><input id="cuota_pull" class="InputG" type="checkbox"  /></td>
                            <td>
                               <table  id="t_cuotas" style="display:none">
                                 <tr style="display:none" id="tr_valor_cuota_pull">
                                   <td>Valor</td>
                                   <td> <input type="text" id="valor_cuotal_pull" value="0" class="InputG"  /></td>
                                 </tr>
                                 <tr style="display:none" id="tr_und_cuotal_pull">
                                   <td>Unidades</td>
                                   <td><input type="text" id="und_cuotal_pull" value="0" class="InputG"  /></td>
                                 </tr>
                                 
                               </table>
                            </td>
                            
                            
                          </tr>
                        </table>
                    </fieldset>
                  
                  </td>
                </tr>
                <tr>
                  <td colspan="4"><table width="100%" border="0">
                    <tbody>
                      <tr>
                        <td width="82">Cargar&nbsp;CSV</td>
                        <td width="21"><input id="cargar_csv" type="checkbox" class="InputG"  disabled  /></td>
                        <td width="247"><input style="display:none" type="file" class="InputG" id="archivo2" /></td>
                      </tr>
                    </tbody>
                  </table></td>
                </tr>
               
                <tr>
                  <td><button class="btn_general EnviarE btn_general" id="IniciarInc">Iniciar</button></td>
                  <td><button id="CancelarTpIncProd" class="btn_general CancelarG">Cancelar</button></td>
                  <td></td>
                </tr>
                <tr>
                  <td colspan="4">
                    <div id="ListProd_ind_prod" >
                        <table id="tb_grid_prod" class="form" cellpadding="3" cellspacing="0" width="100%">
                        </table>
                    </div>
                    <div id="list_csv_inc_pro">
                    </div>
                  </td>
                </tr>
                
             </table>
            
            
           <div id="DivProductosUnidades" style="display:none">
           
                <table cellpadding="3" cellspacing="0" border="0" width="100%"  class="form" >
                  <thead>
                     <tr>
                        <th colspan="10">INCENTIVOS POR PRODUCTOS</th>
                     </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td width="58">OFICINA:</td>
                      <td width="57"><select id="OficinaIndProd" name="select" class="oficinas InputG">
                      </select></td>
                      <td colspan="8" rowspan="2"  valign="top">                      <table width="100%" border="1">
                        <tbody>
                          <tr>
                            <td width="10%"><b>TIPO:</b></td>
                            <td width="15%"><span id="span_tipo"></span></td>
                            <td width="10%"><b>CAL:</b></td>
                            <td width="15%"><span id="span_cal"></span></td>
                          </tr>
                          <tr>
                            <td width="10%"><b>CUOTA PULL:</b></td>
                            <td width="15%">
                            <span id="span_c_pull"></span>
                            </td>
                            <td width="10%"><b>CUOTA INDIVIDUAL:</b></td>
                            <td width="15%">
                            <span id="span_c_ind"></span>
                            </td>
                          </tr>
                        </tbody>
                      </table></td>
                    </tr>
                    <tr>
                      <td ><button class="btn_general GuardarG " id="GuardarIncProd">Guardar</button>                      </td>
                      <td><button class="btn_general GuardarG " id="CancelarIncProd">Cancelar</button></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td width="31">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                      <td width="326">&nbsp;</td>
                    </tr>
                    <tr>
                      <td colspan="10">
                       <div id="DivDetProd" class="DetIncProd">
                          
                          <table class="from tb_prod" cellpadding="3" cellspacing="0" width="100%" id="tb_prod" >
                             <thead>
                               <tr>
                                 <th width="10%">CODIGO</th>
                                 <th width="80%">PRODUCTO</th>
                                 <th width="10%">UNIDADES</th>
                                 <th>&nbsp;</th>
                                 <th>&nbsp;</th>
                               </tr>
                             </thead>
                          </table>
                       </div>
                      
                      </td>
                      </tr>
                  </tbody>
                </table>
            
            </div>
            

  <!--   -->          
            <table  id="DesGrupo"  class="form" width="95%" align="center" border="1"  style="display:none"  >
               <tr>
            
                 <td  width="50%" align="center">
                      <table class="form" cellpadding="4" cellspacing="0" border="0" width="100%" align="center">
                        <tr>
                        <thead>
                        <th colspan="2">Datos del grupo</th>
                          </thead>
                        </tr>

                         <!--<tr>
                           <td colspan="2"><span id="NLab"></span></td>
                        </tr>-->
                        <tr>
                           <td colspan="2" ><button class="btn_general Regresar" id="Atras">Atras</button>&nbsp;<button class="btn_general AddG" id="AddGroup">Agregar</button> <button class="btn_general GuardarG" id="Confirmar"  >Confirmar</button> &nbsp;&nbsp;<span id="lab_creados">0</span> de <span id="total_tab">0</span></td>
                        </tr>
                        <tr>
                           <td colspan="2"><hr></td>
                        </tr>
                        <tr>
                           <td>TÍTULO</td>
                           <td><input id="TxtNombre" class="InputG" type="text"  size="50" placeholder="Nombre del grupo" onKeyPress="return letras_guion_bajo_num(event)" /> </td>
                        </tr>
                        
                        
                        <tr>
                           <td >G. ARTICULOS</td>
                            <td>
                              <input  type="text" id="TxtGrupoArt" class="InputG" size="50" placeholder="Buscar Grupo articulo" />
                              <fieldset >
                                  
                                   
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
                          <td colspan="2"><!--<button class="btn_general AddG" id="AddGroup">Agregar</button> <button class="btn_general GuardarG" id="Confirmar">Confirmar</button> &nbsp;&nbsp;<span id="lab_creados">0</span> de <span id="total_tab">0</span>--></td>
                        </tr>
                     </table>
                 
                 </td>
                 <td  width="50%" valign="top" >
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
          <table width="100%" cellpadding="3" class="form" cellspacing="0" id="seguimiento" style="display:none" >
            <tr>
               <td><button class="btn_general Regresar" id="Volver">Volver</button>&nbsp;&nbsp;<button class="btn_general GuardarG" id="Guardar">Guardar Incentivos</button></td>
            </tr>
            <tr>
              <td>
                 <div id="datos_seguimiento" >
              
                 </div>
              </td>
            </tr>
           
          </table>
          <table class="form" width="100%" cellpadding="5" cellspacing="0" id="seguimiento_csv" style="display:none" >
             <tr>
              <thead>
                <th colspan="2" >CARGA DE ARCHIVO CSV PARA INCENTIVOS</th>
              </thead>
             </tr>
             <tr>
              <td align="left"  colspan="2">
               <input id="archivo" class="InputG" type="file"  />&nbsp;<button class="btn_general UploadG" id="guardar_csv" >Guardar</button><button class="btn_general CancelarG" id="cancelar_csv" type="text" style="float:right">Cancelar</button>
              </td>
             </tr>
             <tr>
               <td width="3%">Grupos</td>
               <td width="97%" id="tr-grupos-lg">
                <select id="grupos_cargados" class="InputG"></select>
                &nbsp;(<span id="grupos_csv_select"></span>)
               </td>
             </tr>
             <tr>
               <td  colspan="2">
                  <center><h4 id="alerta_info" style="display:none; width:80%"><b>RECUERDA VERIFICAR QUE TODAS LAS COLUMNAS COINCIDEN</b></h4></center>
                  <div id="decode_csv">
                  </div>
               </td>
             </tr>
          </table>
          
  </div>
    
    <div id="Tab3" >
       <table class="form" cellspacing="0" cellpadding="3" width="100%">
          <tr>
            <td width="24%"><select id="" name="select2" class="oficinas InputG">
            </select></td>
             <td width="76%" rowspan="2"><table width="100%" border="1">
               <tbody>
                 <tr>
                   <td width="106">Cuota pull</td>
                   <td width="66"><span id="tr_cuota_pull"></span></td>
                   <td width="67">Venta total</td>
                   <td width="71"><span id="tr_total_ventas"></span></td>
                 </tr>
                 <tr>
                   <td>Cuota pull Unds</td>
                   <td><span id="tr_cuota_und_pull"></span></td>
                   <td>Unidades Vendidas</td>
                   <td><span id="tr_unds_vendidas"></span></td>
                 </tr>
               </tbody>
             </table></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
       </table>
         <div id="Resultados"> 
         </div>
    </div>
    
 </div>
<div id="WindowLoad">
</div>
<div id="data">
</div>
<!-- UNIDADES POR PRODUCTO -->


</body>
</html>