<?php 
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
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
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link type="text/css" rel="stylesheet" href="../../lib/footable/css/footable.bootstrap.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../lib/SweetAlert/sweet-alert.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../../resources/css/Animate.css?<?php  echo(rand()); ?>" >
<link type="text/css" rel="stylesheet" href="../../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >
<!------------------------------------------------------------------------------------------------------------------>
<script type="text/javascript" src="../../lib/js/jquery-2.1.1.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/bootstrap.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/SweetAlert/sweet-alert.min.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/funciones.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../lib/js/FuncionesCalidad.js?<?php  echo(rand()); ?>"></script>
<script type="text/javascript" src="../../controllers/calidad/Grupos.js?<?php  echo(rand()); ?>"></script>
<title>Grupos</title>
</head>
<body>
<input type="hidden" id="org"       value="<?php echo $_SESSION["ses_NumOrg"]; ?>" readonly />
<input type="hidden" id="oficina"   value="<?php echo $_SESSION["ses_OfcVentas"]; ?>" readonly />
<input type="hidden"  id="IdRol" value="<?php echo $_SESSION["ses_RolesId"]; ?>" readonly />
<input type="hidden" readonly id="Id" value="0" />
  <table width="100%"  class="form" id="Form">
    <thead>
       <tr>
         <th colspan="5">GRUPOS DE DISTRIBUCION</th>
         <th>SELECCIONADOS</th>
       </tr>
    </thead>
    <tbody>
       <tr>
         <td>Oficina</td>
         <td colspan="4"><select id="SlcOficinaP" class="form-control"></select></td>
         <td rowspan="4" valign="top" ><div id="IntSelect" class=""></div></td>
       </tr>
       <tr>
          <td align="left">Nombre del Grupo de Distribucion</td>
          <td colspan="4"  align="left"><input type="text" id="Txtnombre" class="form-control"/></td>
         <!-- <td width="21%" colspan="2" align="left"><button class="btn_general AddG" id="BtnCrear">Crear</button></td>-->
       </tr>
       <tr>
         <td rowspan="2">Integrantes del grupo</td>
         <td colspan="4"><input type="text" id="Buscartmp" placeholder="Busqueda de Integrantes"  class="form-control" size="35" /></td>
       </tr>
       <tr>
         <td colspan="4" align="left" width="40%" ><div id="ListInt" style="max-height:400px; overflow:auto" class="GrupoEmp"></div></td>
       </tr>
       <tr>
        <td colspan="6">
         <hr>
        </td>
       </tr>
     
       <tr>
          <td colspan="6"></td>
       </tr>
       <tr>
         <td colspan="6" align="center" valign="bottom">
         <button class="btn btn-default" id="btnNuevo" ><span>Nuevo</span></button>
         <button class="btn btn-info" id="btnBuscar" ><span>Buscar</span></button> </td>
       </tr>
    </tbody>
  </table>
  <div id="DivBusqueda"  style="background-color:#ffffff;display:none" >
     <table class="form" width="100%">        
          <thead>
            <tr>
                <th colspan="2">BUSQUEDA DE GRUPOS DE DISTRIBUCION</th>
              </tr>
          </thead>
          <tbody>
              <tr>
                <td>Oficina</td>
                <td><select id="Slcoficina" class="form-control"></select></td>
              </tr>
              <tr> 
                <td>Fecha Inicial</td>
                <td><input type="text" readonly id="fecha_ini" class="form-control" /></td>
              </tr>
              <tr>  
                <td>Fecha Final</td>
                <td><input type="text" readonly id="fecha_fin" class="form-control" /></td>
              </tr>
              <tr>  
                <td colspan="2">
                    <button class="btn btn-default" id="BtnListar" >
                      <span class="glyphicon glyphicon-search"></span> Buscar
                    </button>
                    <button class="btn btn-default" id="Atras">
                      <span class="glyphicon glyphicon-step-backward"></span> Atras
                    </button>
                </td>
             </tr>
          </tbody>
        
    </table>
     <hr>
     <div class=" " id="Result">
       
     </div>
</div>

  
</body>
</html>