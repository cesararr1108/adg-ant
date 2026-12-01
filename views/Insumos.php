<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Insumos</title>
<link type="text/css" rel="stylesheet" href="../resources/css/Generales.css?<?php  echo(rand()); ?>"/>
<link type="text/css" rel="stylesheet" href="../resources/css/0207.css?<?php  echo(rand()); ?>"/>


<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script type="text/javascript" src="../lib/js/jquery-2.1.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>


<script type="text/javascript" src="../controllers/Insumos.js?<?php  echo(rand()); ?>"></script>


</head>

<body style="background-color:#FFFFFF;">
<br>
<br>
<center>
<div class="container" style=" width:60%; margin:0 auto; border:3px solid #323A39;">

  <div class="items_insumos" onClick="MostrarMod(1)">
   <img src="../resources/icons/productos.png" width="50" height="60" />
   <p class="titulo_items_insumos">Productos</p>
  </div> 
  
  <div class="items_insumos" onClick="MostrarMod(2)">
   <center><img src="../resources/icons/user-login.png" width="50" height="60"  /></center>
   <p class="titulo_items_insumos">Proveedores</p>
  </div>

   <div class="items_insumos" onClick="MostrarMod(3)">
   <img src="../resources/icons/ProgComentario.png" width="50" height="80" />
   <p class="titulo_items_insumos">Ingresos</p>
  </div> 
  

</div>
</center>


<div id="DivProductos" style="display:none" align="center">
   
   <table width="40%" class="form" border="1" id="form_productos">
   <thead>
     <tr>
       <th colspan="3">CREACION DE PRODUCTOS</th>
     </tr>
   </thead>
  <tbody>
    <tr>
      <td>Tipo</td>
      <td>
      <select id="SlcTipoProd" class="InputG" >
        <option value="t" >TONNER</option>
        <option value="i" selected>IMPRESORA</option>
      </select>
   
      </td>
      <td> <img id="logo_tipo"  src="../resources/icons/impresora.png" width="32" height="32"  />
      </td>
    </tr>
    <tr>
      <td>Oficina</td>
      <td colspan="2">
      <select id="SlcOficina" class="InputG" >
        <option value="2100">MEDELLIN</option>
        <option value="2200">BOGOTA</option>
      </select></td>
    </tr>
    <tr>
      <td>Area</td>
      <td colspan="2">
         <select id="SlcArea" class="InputG" >
           <option value="1">Administración</option>
           <option value="2">Despacho</option>
           <option value="3">Bodega</option>
         </select>
      </td>
    </tr>
    <tr>
      <td>Dias /Venc</td>
      <td colspan="2"><input type="text" id="Inp_dias" class="InputG" value="0" disabled title="dias de vencimiento" /></td>
    </tr>
    <tr>
      <td>Descripcion</td>
      <td colspan="2"><input type="text" id="Descripcion" class="InputG" /></td>
    </tr>
     <tr>
      <td>Modelo</td>
      <td colspan="2"><select id="SlcModelo" class="InputG" >
            <option value="1">Kyosera</option>
            <option value="2">Hp</option>
            <option value="3">Ryco</option>
         </select></td>
    </tr>
    <tr>
      <td>Estado</td>
      <td colspan="2">
        <select id="SlcEstado" class="InputG" >
          <option  value="1">Operativo</option>
          <option  value="2">Backup</option>
          <option  value="3">Mantenimiento Preventivo</option>
          <option  value="4">Mantenimiento Correctivo</option>
          <option  value="5">Descontinuada</option>
        </select>
      </td>
    </tr>
    <tr>
     <td > <button class="btn_general EnviarE" id="BtnEnviarProducto">Enviar</button></td>
     <td>
        <button class="btn_general BuscarG" id="BtnAbrirBusqueda">Busqueda</button>
     </td>
     <td colspan="2"><button class="btn_general Regresar" onClick="Atras(1)">Atras</button></td>
    </tr>
  </tbody>
</table>

<div id="DivBusqueda" style="display:none">
    <table class="form" cellpadding="3" cellspacing="0" >
        <tr>
          <thead>
            <th colspan="5">BUSQUEDA DE PRODCUTOS<th>
          </thead>
        </tr>
        <tr>
             <td width="28">Tipo</td>
             <td width="4">
             <select class="InputG" id="bTipo">
                    <option value="t" >TONNER</option>
                    <option value="i" selected>IMPRESORA</option>
             </select></td>
             <td width="50">Area</td>  
             <td><select class="InputG" id="bArea">
                   <option value="1">Administración</option>
                   <option value="2">Despacho</option>
                   <option value="3">Bodega</option>
             </select></td> 
             <td>
               <button  class="btn_general BuscarG">Buscar</button>
             </td> 
             <td>
               <button  class="btn_general Regresar" onClick="RegBusqueda(1)">Volver</button>
             </td>
        </tr>
        <tr>
          <td colspan="5">
          
            <div id="result_prod"></div>
          </td>
        </tr>
    </table>
</div>

</div>


<div id="DivProveedores" style="display:none">

  <table width="40%" border="1" class="form" align="center">
  <thead>
    <tr> 
       <th colspan="2">CREACION DE PROVEEDOR</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>NIT</td>
      <td><input type="text" id="Nit" class="InputG" /></td>
    </tr>
    <tr>
      <td >PROVEEDOR</td>
      <td><input type="text" id="Proveedor" class="InputG" /></td>
    </tr>
    <tr>
      <td>DIRECCION</td>
      <td><input type="text" id="Direccion" class="InputG" /></td>
    </tr>
    <tr>
      <td>TELEFONO</td>
      <td><input type="text" id="Telefono" class="InputG" /></td>
    </tr>
    <tr>
      <td>CIUDAD</td>
      <td><input type="text" id="Ciudad" class="InputG" /></td>
    </tr>
    <tr>
      <td > <button class="btn_general EnviarE" id="BtnEnviarPro">Enviar</button></td>
      <td><button class="btn_general Regresar" onClick="Atras(2)">Atras</button></td>
  
    </tr>
  </tbody>
</table>


</div>

<div id="DivIngresos">
 
</div>

</div>

<div id="divt">
</div>
<button id="sumar">Digi</button>
</body>
</html>
