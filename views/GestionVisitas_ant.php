<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
    require("../models/funciones.php");
    session_start();
    Redireccionar();
?>
<!doctype html>
<html>
<head>
<meta http-equiv="Expires" content="0">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta charset="utf-8">
<title>Gestion de visitas</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
<!-- Fin Bootstrap Css -->
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/start/jquery-ui-1.9.2.custom.css"/>
<link type="text/css" rel="stylesheet" href="../lib/SweetAlert/sweet-alert.css"/>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../lib/js/funciones.js"></script>
<script type="text/javascript" src="../lib/js/servicios.js?<?php  echo  rand(); ?>"></script>
<script type="text/javascript" src="../lib/SweetAlert/sweet-alert.min.js"></script>
<script type="text/javascript" src="../controllers/GestionVisitas.js?<?php  echo(rand()); ?>"></script>
	
	
	<style>
		.centro{
			display: flex;
			align-items: center;
			justify-content: center;
			position: absolute;
			z-index: 999;
		}
		.card{
			border-radius: 5px;
			box-shadow: 7px;
			padding: 5px;
			height: auto;
			border: 1px solid #DDDDDD;
			display: flex;
   			align-items: center;
			justify-content: center;
		}
		.card i{
			margin-right: 4px
		}
		
		.card:hover{
		  cursor: pointer; background-color: #CDE7FF;
	    }
		.card_selected{
			border:2px solid #0075C0;
		}
		.canvas{
			width: 99%;
			border: 1 solid #C5C5C5;
			height: 200px;
			border-radius: 5px;
		
			
		}
		.btn-flotante{
			position: absolute;
			top: -5px;
			right: -3px;
			border: none;
			border-radius: 50%;
			text-align: center;
			z-index: 999;
			border: 1px solid #D34447;
		}
		.btn-flotante-d{
			position: absolute;
			top: -5px;
			right: 40px;
			border: none;
			border-radius: 50%;
			text-align: center;
			z-index: 999;
			border: 1px solid #7EB185;
		}
	
	</style>
</head>
<body bgcolor="#FFFFFF">
<input type="hidden" id="g_vis_id" value="<?php echo $_GET['id'];?>" readonly>
<input type="hidden" id="g_guardado" readonly>
<input type="hidden" id="g_rol_id" value="<?php echo $_SESSION["ses_RolesId"];?>" readonly>
<input type="hidden" id="g_usr_id" value="<?php echo $_SESSION["ses_Id"];?>" readonly>
<input type="hidden" id="g_usr_id_vis" readonly>
<div id="DvGestion">
<table class="form" align="center" width="100%">
   <td colspan="2">
<!--    <button class="btn_general CancelarG" onClick="Cerrar();">Atras</button>-->
    <button class="btn btn-info btn-lg" onClick="Guardar();">Guardar</button></td>
   </tr>
  <tr>
   <td colspan="2">
    <table width="100%" class="form">
     <tr>
      <td colspan="2" align="center"><b>PROGRAMACION</b></td>
     </tr>
     <tr> 
      <td id="g_ciudad"></td>
      <td id="g_fecha"></td>
     </tr>
     <tr>
       <td colspan="2" align="center"><b>CLIENTE</b></td>
     </tr>
     <tr>  
       <td id="g_cliente"></td>
       <td id="g_razon"></td>
     </tr>
     <tr>
      <td colspan="2" align="center"><b>ATIENDE</b></td>
     </tr>
     <tr> 
      <td  id="g_vendedor"></td>
      <td id="g_email"></td>
     </tr>
    </table>
   </td>
  </tr>
  <tbody>
  <tr>
   <td colspan="2"><table width="100%">
        	 <input type="hidden" id="g_tipo_prog" readonly>
	   
             <tr class="no_posventa">
                   <td>Tipo de gestión:</td>
              <td>
                  <select id="venta_concluida_por" class="form-control" disabled  >
                     <option value="" selected></option>
                     <option value="Whatsapp">Whatsapp</option>
                     <option value="Visita">Visita</option>
                     <option value="Llamada">Llamada</option>
                   </select>
				</td>
              </tr>	 
	  		<tr>
				<td>
					Evidencias WhtasApp				
				</td>
				<td>
				
<div class="card_evidencias container-fluid"  style="display: "  id="collapseExample">
	
	<div class="row">
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p1 card">
			<div class="row" style="display:">
				<div class="col-md-12 ">
					<canvas class="canvas" id="evidencia1" onClick="DescargarFtp(1,event)"></canvas>
				</div>
			</div>
		</div>
		
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p2 card"  >
			<div class="row" style="display:">
				<div class="col-md-12 ">
					<canvas class="canvas" id="evidencia2" onClick="DescargarFtp(2,event)"></canvas>
				</div>
			</div>
		</div>
		<div class="col-xs-6 col-sm-4 col-lg-3 card_p3 card" >
			<div class="row">
				<div class="col-md-12 ">
				<canvas class="canvas" id="evidencia3" onClick="DescargarFtp(3,event)"></canvas>
				</div>
			</div>	
		</div>						  
 </div>
</div>				
			   </td>
	         </tr>
             <tr class="no_posventa">
               <td align="center" valign="top" colspan="2"><img id="ImgVentas" src="../resources/icons/ProgVentas.png" width="35" height="35" title="Sin comentarios" align="absmiddle" onClick="Comentario('V');"><br>
                 <b>VENTAS</b></td>
             </tr>
             <tr class="no_posventa">
               <td>Objetivos</td>
               <td><textarea name="g_obj_ven" readonly class="notas" id="g_obj_ven"></textarea></td>
             </tr>
             <tr >
               <td>Logros</td>
               <td><textarea name="g_log_ven" class="notas" id="g_log_ven"></textarea></td>
             </tr>
           <tr>
		<tr class="no_posventa">           
		  <td>Surtido:</td>
           <td>
            <select id="g_surtido" class="form-control">
             <option value="N" selected>N/R</option>
             <option value="E">Excelente</option>
             <option value="B">Bueno</option>
             <option value="R">Regular</option>
            </select>
            <input type="text" id="t_surtido" class="form-control" maxlength="500" placeholder="Comentario Surtido">
           </td>
	   </tr>

          <tr class="no_posventa">    
           <td>Servicio:</td>
           <td>
            <select id="g_servicio" class="form-control">
             <option value="N" selected>N/R</option>
             <option value="E">Excelente</option>
             <option value="B">Bueno</option>
             <option value="R">Regular</option>
            </select>
            <input type="text" id="t_servicio" class="form-control" maxlength="500" placeholder="Comentario Servicio">
           </td>
           </tr>
           <tr class="no_posventa">
           <td>Precio:</td>
           <td>
            <select id="g_precio" class="form-control">
             <option value="N" selected>N/R</option>
             <option value="E">Excelente</option>
             <option value="B">Bueno</option>
             <option value="R">Regular</option>
            </select>
            <input type="text" id="t_precio" class="form-control" maxlength="500" placeholder="Comentario Precio">
           </td>
           </tr>
           <tr class="no_posventa">
           <td>Pidio</td>
           <td>
            <select id="g_pidio" class="form-control">
             <option value="S" selected>SI</option>
             <option value="N">NO</option>
            </select>
            <select id="g_criterio_venta" class="form-control">
                <option value="1">NO SE ENCONTRABA</option>
                <option value="2">NO TIENE FALTANTES</option>
                <option value="3">APLAZO PEDIDO</option>
                <option value="4">PIDE POR TELEFONO</option>
                <option value="5">SALDOS VENCIDOS</option>
                <option value="6">PRECIOS ALTOS</option>
                <option value="7">OTROS</option>
            </select>
           </td>
          </tr>
           <tr >
             <td colspan="2" valign="TOP">
               <fieldset id="enc_pos_venta" > <legend>Pos-venta encuesta</legend>
                 <table width="100%" cellpadding="0" cellspacing="0">
                   <thead>
                     <tr>
                       <td>LLego en el tiempo acordado? (<span class="text-danger">Obligatorio</span>)</td>
                       <td>
                        <select id="llego_pedido" class="form-control">
                          <option value="NR">N/R</option>
                          <option value="S">Si</option>
                          <option  value="N">No</option>
                        </select>
                       </td>
                     </tr>
                     <tr>
                       <td>Lo facturado llego completo? (<span class="text-danger">Obligatorio</span>) </td>
                       <td>
                        <select id="llego_completo" class="form-control">
                          <option value="NR">N/R</option>
                          <option value="S">Si</option>
                          <option  value="N">No</option>
                        </select>
                       </td>
                     </tr>
                     <tr style="display: none">
                       <td>LLego al precio acordado? (<span class="text-danger">Obligatorio</span>)</td>
                       <td>
                         <select id="precio_acordado" class="form-control">
                          <option value="NR">N/R</option>
                          <option value="S">Si</option>
                          <option  value="N">No</option>
                        </select>
                       </td>
                     </tr>
                     <tr>
                        <td>LLego en buen estado? (<span class="text-danger">Obligatorio</span>)</td>
                        <td>
                           <select id="llego_buen_estado" class="form-control">
                                <option value="NR">N/R</option>
                                <option value="S">Si</option>
                                <option  value="N">No</option>
                           </select>
                         </td>
                      </tr>
                    </thead>
                 </table>
               
             </fieldset>
             </td>
           </tr>
        </table>
	   <table width="100%" class="no_posventa">
              <tr>
                  <td align="center" colspan="2">
                   <img id="ImgCartera" title="Sin comentarios" src="../resources/icons/ProgCartera.png" width="35" height="35" align="absmiddle" onClick="Comentario('C');"><br><b>CARTERA</b>
                  </td>
                 </tr>
                 <tr>
                  <td>Objetivos</td>
                  <td><textarea class="notas" id="g_obj_car" readonly></textarea></td>
                 </tr>
                 <tr>
                  <td>Logros</td>
                  <td><textarea class="notas" id="g_log_car"></textarea></td>
                 </tr>
              <tr>
                <td>Recaudo:</td>
               <td>
               
                 <select id="g_recaudo" class="form-control">
                 
                  <option value="S" selected>SI</option>
                  <option value="N">NO</option>
                 </select>
                 <select id="g_criterio_cartera" class="form-control">
                    <option value="1">NO TIENE DINERO</option>
                    <option value="2">NO SE ENCONTRABA</option>
                    <option value="3">NO TIENE CHEQUERA</option>
                    <option value="4">CONSIGNA</option>
                    <option value="5">APLAZA PAGO</option>
                    <option value="6">NO TIENE VENCIMIENTO</option>
                 </select>
               </td>
              </tr>
              <tr>
               <td>Tipo de Recaudo:</td>
               <td>
                 <select id="TipoRecaudo" class="form-control">
                  <option value="N" selected>N/R</option>
                  <option value="E">Efectivo</option>
                  <option value="H">Cheque</option>
                  <option value="C">Consignación</option>
                 </select>
               </td>
              </tr>
             </table></td>
  </tr>
  <tr class="no_posventa">
  <td align="center"><img id="ImgJuridica" src="../resources/icons/ProgJuridica.png" title="Sin comentarios" width="35" height="35" align="absmiddle" onClick="Comentario('J');"><br><b>JURIDICA</b></td>
  </tr>
  <tr class="no_posventa">
  <td>
   <table width="100%">
     <tr><td>Objetivos:</td><td><textarea class="notas" id="g_obj_jur" readonly></textarea></td></tr>
     <tr><td>Logros:</td><td><textarea class="notas" id="g_log_jur"></textarea></td></tr>
   </table>
  </td>
  </tr>
  <tr class="no_posventa">
  <td align="center" colspan="2"><img id="ImgGerente" title="Sin comentarios" src="../resources/icons/ProgComentario.png" width="35" height="35" align="absmiddle" onClick="Comentario('G');"><br><b>GERENCIAL</b></td>
  </tr>
  </tbody>
</table>
</div>
  <!--Comentarios Gerenciales-->
    <div id="CVentas"  ><textarea id="g_comentario_ventas" class="notas_g" readonly></textarea></div>
    <div id="CCartera" ><textarea id="g_comentario_cartera" class="notas_g" readonly></textarea></div>
    <div id="CGerente" ><textarea id="g_comentario_gerente" class="notas_g" readonly></textarea></div>
    <div id="CJuridica"><textarea id="g_comentario_juridica" class="notas_g" readonly></textarea></div>
</body>
</html>