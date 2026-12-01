<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){ 
	case 'CONSULTAR':{ 
	
	 $fi=Formato_Fecha_M_D_A($_POST['fh_ini']);
	 $ff=Formato_Fecha_M_D_A($_POST['fh_fin']); 
	    $sql =" select T.DESCRIPCION,T.LABORATORIO,T.PRESENTACION,U.NOMBRES,v.FECHA_VISITO from T_MATERIALES_SUGERIDOS t
                INNER join T_VISITAS_VENDEDOR v on v.ID=t.ID_PROGRAMACION
                INNER JOIN T_USUARIOS U ON U.ID=V.ID_USUARIO
                WHERE v.FECHA_VISITO BETWEEN '".$fi."' AND '".$ff."'";				
		        $Query= GenerarArray($sql,"");
			    echo json_encode($Query); 
	  mssql_close();
	}break;  
	
}

?>