<?php
include('funciones.php');
session_start();
conectar();


$sql = "select 
			v.codigo_material,
			v.descripcion
			from V_MATERIALES v
			where v.oficina_ventas = '1100' and
				  v.lista = '09' and v.tipo_material ='ZFAR'";
$datos=array();

$q = mssql_query($sql);

$tb = '<table>'.
        '<thead>'.
		'<tr>'.
		  '<td>Codigo</td>'.
		  '<td>Codigo</td>'.
		  '<td>Codigo</td>'.
		 '</tr>'.
		 '</thead>'.
		 '<tbody>';
		
       

while($row = mssql_fetch_array($q)){
	if(file_exists('../../FotosProductos/'.$row["codigo_material"].'.png')){
			  $ruta = '../../FotosProductos/'.$row["codigo_material"].'.png';
			}else{
			  $ruta = '../../FotosProductos/no_imagen.png';
			}
   $tb.='<tr>'.
          '<td>'.$row["codigo_material"].'</td>'.
		  '<td>'.utf8_encode($row["descripcion"]).'</td>'.
		  '<td>'.$ruta.'</td>'.
		 '</tr>';
}//while
$tb.='</tbody></table>';

echo $tb;