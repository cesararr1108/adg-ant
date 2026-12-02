<?php  session_start(); ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Zonas de ventas </title>
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<!--<link rel="stylesheet" type="text/css" href="../resources/css/BootstrapTabs.css?<?php  echo(rand()); ?>" >-->
<link rel="stylesheet" type="text/css" href="../resources/css/start/jquery-ui-1.9.2.custom.css?<?php  echo(rand()); ?>"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.css" id="theme-styles">
<link rel="stylesheet" type="text/css" href="../lib/js/datepicke-time/datepicker-time.css?<?php  echo(rand()); ?>">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.css" id="theme-styles">

<style>
.swal2-popup {
    font-size: 1.6rem !important;
}
.fech tr td span {
    color: #14669A;
}
body {
    background-color: #ffffff;
}
html {
    font-size: 0.8rem !important;
}
.container {
    -webkit-box-shadow: 1px 2px 15px 5px #DBDBDB;
    box-shadow: 1px 2px 15px 5px #DBDBDB;
    background-color: #FDFDFD;
    height: 100%
}
.estado_zona {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    padding: 2px;
    margin: 0 auto;
    line-height: 25px;
}
.checked_icon {
	text-align: center;
    font-size: 16px;
	cursor: pointer;
	min-width: 100%;
	min-height: 40px;
	display: flex;
	flex-direction: column;
	align-items: center;	
}
.checked_icon:hover{
	text-shadow:2px;
	font-weight: 900;
	transform: 0.5s;
}
	
.swal2-popup {
  font-size: 1.5rem !important;
}
	
.thead_fijo tr th{ background-color: #FFFFFF;}
.thead_fijo{
   position: sticky;
	top:0px;
	background-color: #FFFFFF;
	border-bottom: 1px #B7B7B7 solid;
}
</style>
</head>

<body>
<input type="hidden" id="Organizacion" value="<?php if(!empty($_SESSION["ses_NumOrg"])) {echo  $_SESSION["ses_NumOrg"];} ?>" readonly>
<input type="hidden" id="Rol"          value="<?php if(!empty($_SESSION["ses_RolesId"] )){ echo $_SESSION["ses_RolesId"] ;}?>" readonly>
<div class="container-fluid">
  <div class="alert alert-info">
    <h4 class="text-center">Creación y modificación de zonas de ventas</h4>
  </div>
  <ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item"> <a class="nav-link active"  data-toggle="tab" href="#principal" role="tab" aria-controls="principal"><i class="fa fa-plus-circle p-1"></i> &nbsp;Creación / Modificación</a> </li>
    <li class="nav-item"> <a class="nav-link"  data-toggle="tab" href="#listado" role="tab" aria-controls="listado" ><i class="fa fa-list p-1"></i> &nbsp;Listado zonas</a> </li>
  </ul>
  <input type="hidden" id="id" readonly value="0">
  <div class="tab-content" id="myTabContent">
    <div class="tab-pane   active" id="principal" role="tabpanel"> <br>
      <table class="table" style="width: 70%" align="center" cellpadding="3">
        <tbody>
          <tr>
            <th>Oficina</th>
            <td><select class="form-control" id="oficina">
              </select></td>
          </tr>
          <tr>
            <th width="20%">Zona</th>
            <td><input type="text"  class="form-control" id="codigo_zona" maxlength="6" onKeyPress="return exclusion(event)" ></td>
          </tr>
          <tr>
            <th Descripción zona</th>
            <td><input type="text"  class="form-control" id="descripcion" onKeyPress="return exclusion(event)"  maxlength="120" ></td>
          </tr>
          <tr>
            <td colspan="2"><div class="form-check form-check-inline p-0">
                <input class="form-check-input" type="checkbox" value="" id="n_seg_p" name="n_seg_p">
                <label class="form-check-label" for="n_seg_p"> 
                  No participa en seg de presupuesto<br> (NO SE MUESTRA EN EL 0108)
                </label>
              </div>
              <div class="form-check form-check-inline p-0">
                <input class="form-check-input" type="checkbox" value="" id="n_cal_p" name="n_cal_p">
                <label class="form-check-label" for="n_cal_p"> No afecta el valor del presupuesto<br>
                  (SE MUESTRA EN EL 0108 , PERO NO AFECTA EL VALOR DEL PRESUPUESTO) </label>
              </div></td>
          </tr>
          <tr>
            <td colspan="2"><button class="btn btn-success" id="guardar"><i class="fa fa-save" ></i> &nbsp; Guardar</button>
              <button class="btn btn-default" id="nuevo"><i class="fa fa-doc" ></i> &nbsp; Nuevo</button>
              <input type="file" class="form-control" id="csv" style="width: 50% ; float: right" ></td>
          </tr>
          <tr>
            <td>ZONAS A MODIFICAR/INSERTAR</td>
            <td><input type="text" readonly id="n_mod_insert" class="alert alert-danger"></td>
          </tr>
        </tbody>
      </table>
      <br>
      <div id="table_csv" class="card"></div>
    </div>
    <div class="tab-pane fade" id="listado" role="tabpanel" >
	  <br>
      <div class="alert alert-warning">
        <h4>Búsqueda de zona de ventas</h4>
      </div>
      <br>
      <div class="form-group">
        <label for="busqueda" class="text-uppercase">ZONA/DESCRIPCION</label>
        <div class="input-group">
          <input type="text" name="bsuqueda" id="busqueda"autocomplete="off"  class="form-control"  value=""  onKeyPress="exclusion(event)" >
          <div class="input-group-append " onClick="listarZonasVentas()">
            <div class="input-group-text btn btn-info" ><i class="fa fa-list"></i></div>
          </div>
        </div>
      </div>
      <br>
      <div id="result" class="card"></div>
    </div>
  </div>
</div>
<script type="text/javascript" src="//code.jquery.com/jquery-2.1.1.min.js"></script> 
<script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script> 
<script type="text/javascript" src="../lib/js/jquery-ui-1.9.2.custom.js?<?php  echo(rand()); ?>"></script> 
<script type="text/javascript" src="../lib/js/datepicke-time/moments.js"></script> 
<script type="text/javascript" src="../lib/js/datepicke-time/datepicker.js"></script> 
<!--SWAL2 --> 
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@9/dist/sweetalert2.min.js"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/highcharts.js"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/modules/data.js"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/modules/drilldown.js"></script> 
<script type="text/javascript" src="../resources/HighCharts/code/modules/exporting.js"></script> 
<script type="text/javascript" src="../lib/js/funciones.js?<?php  echo(rand()); ?>"></script> 
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="../lib/bootstrap-notify/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="../controllers/ZonaVentas.js?<?php  echo(rand()); ?>"></script>
</body>
</html>
