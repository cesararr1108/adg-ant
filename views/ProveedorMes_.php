<?php 
session_start();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Proveedor del mes</title>
<link type="text/css" rel="stylesheet" href="../lib/Bootstrap/V3/css/bootstrap.min.css?<?php echo(rand()); ?>">
<link type="text/css" rel="stylesheet" href="../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" />
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/footable/js/footable.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<script src="https://kit.fontawesome.com/16e725f1d4.js" crossorigin="anonymous"></script>
<script type="text/javascript" src="../controllers/ProveedorMes_.js?<?php  echo(rand()); ?>"></script>
</head>
<style>
.resaltar {
            cursor: default;
            background-color: yellow;
            color: crimson;
        }
 .vendedor{
	font-family:"Gill Sans", "Gill Sans MT", "Myriad Pro", "DejaVu Sans Condensed", Helvetica, Arial, sans-serif;
	font-size:18px;
	text-align:left;
	font-weight:800;
 }
 .btn_edicion_pro_mes{
	
 width:200px;
 height:100px;
 border:#CBCBCB 1px solid;
 margin:auto 0;
 margin:4px;
 padding:5px;
 text-align:center;
 font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
 font-size:12px;
 cursor:pointer; 	
}
.btn_edicion_pro_mes:hover{
 background-color:#ECECEC;
 	
}
	
.encabezado {
    position: sticky;
    top: 0;
}	
	
</style>
 
<body> 
<input type="hidden" id="IdSer"           value="<?php if(!empty($_SESSION["ses_Id"] )){ echo $_SESSION["ses_Id"];}else{ "0";}   ?>"  />
<input type="hidden" id="rol"           value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"];}else{ "0";}   ?>"  />
<input type="hidden" id="codigo_sap"    value="<?php if(!empty($_SESSION["ses_CodSap"] )){ echo $_SESSION["ses_CodSap"];}else{ "0";}   ?>"  />
<input type="hidden" id="login"         value="<?php if(!empty($_SESSION["ses_Login"] )){ echo $_SESSION["ses_Login"];}else{ "0";}   ?>"  />
<input type="hidden" id="org"           value="<?php echo $_SESSION["ses_NumOrg"]; ?>"     readonly />
<input type="hidden" id="oficina"       value="<?php echo $_SESSION["ses_OfcVentas"]; ?>"  readonly />
<input type="hidden" readonly id="Id"   value="0" />
<input type="hidden" readonly id="tmp"  value="" />
<input type="hidden" readonly id="zona" value="0" />

<div class="panel with-nav-tabs panel-info">
    <div class="panel-heading">
        <ul class="nav nav-tabs">
            <li id="btn1" class="active"><a href="#Tab1" data-toggle="tab">EVENTOS PENDIENTES</a></li>
            <li id="btn2"><a href="#Tab2" data-toggle="tab">CREACIÓN</a></li>      
            <li id="btn3"><a href="#Tab3" data-toggle="tab">EVENTOS</a></li>
			<li id="btn4"><a href="#Tab4" data-toggle="tab">RANKING</a></li>
            <!-- <li id="btn4"><a href="#Tab4" data-toggle="tab">LAF</a></li> -->     
        </ul>
    </div>
    <div class="panel-body">
      <div class="tab-content">
        <div class="tab-pane fade in active" id="Tab1">
         <div id="DivListarEventos" style="display:">
             <div class="alert alert-warning" role="alert">
                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                  <span class="sr-only"></span>EVENTOS CREADOS NO GUARDADOS
             </div>
             <div id="ListarEventos"></div>
             <HR>
             <div class="alert alert-warning" role="alert">
                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                  <span class="sr-only"></span>EVENTOS ACTIVOS MES DE
					<?PHP 
                     $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
                     echo  strtoupper($meses[((int)date("m")-1)]);  
                    ?>
             </div>             
             <div id="ListarEventosAct"></div>
          </div>
        </div>    
        <div class="tab-pane fade in"id="Tab2">
            <table id="Encabezado" class="form" cellpadding="4" cellspacing="0" align="center" border="0" width="100%">
                 <thead>
                   <th colspan="2">PROVEEDOR DE MES</th>
                 </thead>
                  </tr>
                  <tr>
                    <td>Oficina</td>
                    <td><select id="SlcOficina" class="form-control" > </select></td>
                  </tr>
                  <tr>
                     <td>N° Laboratorios</td>
                     <td>
                       <input type="text"  class="form-control" id="numero_l" onKeyPress="return vnumeros(event)" />
                     </td>
                  </tr>
                  <tr>
                    <td>Nombre de evento</td>
                    <td><input type="text" class="form-control" id="TxtNombreEvento"  size="50" /> </td>
                  </tr>
                  <tr>
                    <td>Fecha inicial</td>
                    <td><input type="text" class="form-control" id="FechaIni" size="10" readonly /></td>
                  </tr>
                  <tr>
                    <td>Fecha Final</td>
                    <td><input type="text" class="form-control" id="FechaFin" size="10" readonly /></td>
                  </tr>
                  <tr>
                    <td colspan="2">
                      <button class="btn btn-success" id="BtnCrearEvento">Crear evento</button>
                    </td>
                  </tr>  
            </table>            
            <table class="form" id="table_csv" width="100%" style="display:none">
              <tr>
                <thead>
                  <th colspan="3">PROVEEDOR DEL MES CSV</th>
                </thead>
              </tr>
              <tr>
                <td>
                  <input type="file"   id="SubirCsv" class="form-control" />
                  <input type="hidden" id="Ag_lab"    value="0" readonly />
                  <input type="hidden" id="DivPadre"  value="0" readonly />
                  <input type="hidden" id="Mes_monto" value="0" readonly />
                </td>
                <td>
                  <button class="btn btn-danger" id="Atras_inicio">Atras</button>
                  <button class="btn btn-success" id="guardar_csv">Guardar</button>
                  <button class="btn btn-default" id="limpiar_csv">Limpiar</button>
                </td>
              </tr>
              <tr>
                <td colspan="2">

                </td>
              </tr>
            </table>
            <div id="div_csv" style="max-width:800px;"></div> 
            <table  id="DesGrupo"  class="form" width="100%" align="center" border="1"  style="display:none"  >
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
                           <td><input id="TxtNombre" class="form-control" type="text"  size="50" placeholder="Nombre del grupo" /> </td>
                        </tr>            
                        <tr>
                           <td>G. ARTICULOS</td>
                            <td>
                              <fieldset>
                                  <input type="text" id="TxtGrupoArt" class="form-control" size="50" placeholder="Buscar Grupo articulo" />                                   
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
                          <td colspan="2">
                          <button class="btn_general AddG" id="AddGroup">Agregar</button> 
                          <button class="btn_general GuardarG" id="Confirmar">Confirmar</button> &nbsp;&nbsp;
                          <span id="lab_creados">0</span> de <span id="total_tab">0</span></td>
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
          <table width="100%" cellpadding="3" cellspacing="0" id="seguimiento" style="display:none" >
            <tr>
               <td><button class="btn_general GuardarG" id="Guardar">Guardar</button></td>
            </tr>
            <tr>
              <td>
                 <div id="datos_seguimiento" >
              
                 </div>
              </td>
            </tr>
           
          </table>          
          <div id="div_opc_modificacion" style="display:none">
          <br>
          <br>
             <input readonly type="hidden"  id="EditOficina"  />  
               <table width="100%" border="0" align="center" id="tabla_opciones"  >
                  <thead>
                   <tr>
                    <th align="center"  colspan="3">OPCIONES DE EDICION</th>
                   </tr>
                  </thead>
                  <tbody>
                    <tr>
                     <td colspan="3"><hr></td>
                    </tr>
                    <tr>
                      <td>
                        <div  onclick="BuscarReg(1)" class="btn_edicion_pro_mes">
                          <img src="../resources/icons/expand.png" width="40" height="40" /><br>AGREGAR LABORATORIO
                        </div>
                      </td>
                      <td>
                        <div onclick="BuscarReg(2)" class="btn_edicion_pro_mes">
                          <img src="../resources/icons/editar_doc.png" width="40" height="40" /><br>CAMBIAR/AGREGAR DE ZONA/MONTO
                        </div>
                      </td>
                      <td>
                        <div onclick="BuscarReg(3)" class="btn_edicion_pro_mes">
                          <img src="../resources/icons/grupos_art.png" width="40" height="40" /><br>AGREGAR GRUPO DE ARTICULO A LABORATORIO
                        </div>
                      </td>
                    </tr>
                    <tr>
                     <td colspan="3"><hr></td>
                    </tr>
                    <tr>
                      <td colspan="3" align="center"> <button class="btn btn-danger" id="CancelEdicion">Cancelar</button></td>
                    </tr>
                  </tbody>
                </table>

          </div>
          
          <div id="DivEdicionZona" style="display:none">
             <table width="100%" border="1" class="form">
                  <thead>
                    <tr>
                      <th colspan="2"> AGREGAR Y MODIFICAR CUOTAS Y ZONAS</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td colspan="2"><span id="Nombre_evento_edicion"></span></td>
                    </tr>
                    <tr>
                      <td>
                       <input id="ShZona" class="form-control" placeholder="zona/descripcion/laboratorio" />
                       </td>
                       <td>
                       <button class="btn btn-success" id="agregar_zonas">Agregar</button>
                       <button class="btn btn-danger" id="AtrasAddGrupo">Atras</button>
                     </td>
                    </tr>
                    <tr>
                      <td colspan="2"><hr></td>
                    </tr>
                    <tr>
                      <td colspan="2">
                        <div id="DivresultEdicion">
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
          </div>
          
          <div id="DivAddGrupos" style="display:none">
             <table width="50%" class="form" cellpadding="3" cellspacing="0" border="1" align="center">
              <thead>
                <tr>
                  <th colspan="3">AGREGAR GRUPO DE ARTICULO</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td width="30%"><hr></td>
                  <td width="5%"><hr></td>
                  <td><hr></td>
                </tr>
                <tr>
                  <td width="40%">
                   <fieldset>
                      <legend>GRUPOS DE ARTICULOS</legend>
                      <div id="AddGruposArticulos_list"  style="height:400px; overflow:auto" ></div>
                   </fieldset>
                  
                  </td>
                  <td width="5%"></td>
                  <td width="35%" valign="top"><select class="form-control" id="SlcNombreGrupos"> </select>
                    <br>
                    <div>
                    </div>
                    </td>
                </tr>
                <tr>
                  <td>
                    
                  </td>

                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div id="DivAddZonas" style="display:none">
               <table class="form" cellpadding="3" cellspacing="0" id="TableAddZonas" align="center">
                 <thead>
                   <tr>
                     <th>ZONA</th>
                     <th>DESCRIPCION</th>
                     <th>MONTO</th>
                     <th>LABORATORIO</th>
                   </tr>
                 </thead>
                 <tbody>
                   <tr>
                     <td><input type="text" class="form-control" size="6"  id="ZonaAdd"/></td>
                     <td><span id="des_zona_AddZona"></span></td>
                     <td><input type="text" class="form-control" onKeyPress="return vnumeros(event)" id="AddZonaMonto" disabled   /> </td>
                     <td><select id="SlcLab" class="form-control"></select></td>
                   </tr>
                   <tr>
                     <td colspan="4"><button class="AddG btn_general" id="BtnAddZona" >Agregar Zona</button></td>
                   </tr>
                 </tbody>
               </table>
          </div>
          
    </div>
    
    <div class="tab-pane fade in" id="Tab3" >       
         <table class="form" width="100%" style="display:" id="estado_ventas" >
            <thead> 
              <tr>
                 <th  colspan="7">PROVEEDOR MES</th>
              </tr>
              <tr>
                 <td colspan="7" >
                   <span class="vendedor" id="vendedor"></span>
                 </td>
              </tr>
              </thead>
              <tbody> 
                 <tr>
                    <td>Oficina:</td>
                    <td><select class="form-control" id="oficina_ventas"  disabled></select> </td>
                    <td>Evento</td>
                    <td valign="top">
                      <div id="op_envetos" style="max-height:100px; overflow:auto" >
                      </div>
                    </td>
                    <td>
                     <button class="btn btn-success btn-sm" onClick="fnExcelReport('tabla_r');" id="Exportar" style="display:none">Exportar</button>
                    </td>
                    <td>
                      <table>
                         <tr>
                            <td>Ventas</td>
                            <td id="tr_total_ventas"></td>
                         </tr>
                         <tr>
                            <td>Montos</td>
                            <td id="tr_total_montos"></td>
                         </tr>
                         <tr>
                            <td>Porcentaje Cumplimiento</td>
                            <td id="tr_cump_general"></td>
                         </tr>
                      </table>
                    </td>
                 </tr>
                 <tr>
                  <td colspan="7"> <hr></td>
                 </tr>
                 <tr>
                   <td colspan="7">
                    <div id="resultados"  style=" overflow:auto"></div>
                   </td>
                 </tr>
              </tbody>
      </table>

    </div>

    
    <!--   
  
    <div class="tab-pane fade in" id="Tab4">
         
         <table width="100%" cellpadding="1" cellspacing="0" class="form">
           <tr>
             <td><h2>LAF</h2></td>
           </tr>
           <tr> 
             <td align="left"></td>
            
           </tr>
           <tr>
            <td><hr></td>
           </tr>
           <tr>
            <td><div id="resultados_laf" style="max-width:950px"> </div></td>
           </tr>
         </table>

    </div>-->
		  
     <div class="tab-pane fade in" id="Tab4">
	    <div id="ranking"></div>
		 <div id="botones_admin" style="width: 50%; margin: 0 auto">
			 <h3 class="text-center">RANKING PROVEEDOR DEL MES POR OFICINA</h3>
			 <br>
		 	 <button class="btn btn-info p-2 m-1 btn-block" id="r_med">MEDELLIN</button><br>
			 <button class="btn btn-danger p-2 m-1 btn-block" id="r_bog">BOGOTA</button><br>
			 <button class="btn btn-warning p-2 m-1 btn-block" id="r_cal">CALI</button><br>
			 <button class="btn btn-primary p-2 m-1 btn-block" id="r_bar">BARRANQUILLA</button>
		 </div>
     </div>
    
   </div>
   </div>
   </div>


</body>
</html>