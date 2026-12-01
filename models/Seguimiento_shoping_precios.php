<?php 
include('funciones.php');
session_start();
conectar();

switch($_POST['op']){
	case 'LISTAR_PROVEEDOR':{
 	    $sql = " SELECT GRUPO_ARTICULO,DESCRIPCION1 FROM T_GRUPOS_ARTICULOS "; 
	   echo json_encode(GenerarArray($sql,""));
	   mssql_close();
	}break;  
		case 'GuardarGestion':{
			$id='';
			$grupo=$_POST["grupo"];
			$solicitud=$_POST["sol"];
			$respuesta=$_POST["resp"];
			$resultado=$_POST["resu"]; 
			$id_update=$_POST["id_update"]; 
 			 $sp  = mssql_init('P_GESTION_SHOPING_PRECIOS');
	         mssql_bind($sp, '@USUARIO',$_SESSION["ses_Login"], SQLVARCHAR, false, false);	
			 mssql_bind($sp, '@ID_UPD',$id_update, SQLVARCHAR, false, false);	
			 mssql_bind($sp, '@SHOPING_ID',$grupo, SQLVARCHAR, false, false);	
			 mssql_bind($sp, '@SOLICITUD',$solicitud, SQLVARCHAR, false, false);
			 mssql_bind($sp, '@RESPUESTA',$respuesta, SQLVARCHAR, false, false);
			 mssql_bind($sp, '@RESULTADO',$resultado, SQLVARCHAR, false, false);
			 mssql_bind($sp, '@ID', $id, SQLINT4, true, false);				   
      $r   = mssql_execute($sp);
	   json_encode(GenerarArray($r,'SP'));
	mssql_close();

	}break;
		case 'Listar_shoping':{	
 			$filtro='';
			if($_POST["proveedor"]!='0'){
				 $filtro.=" AND tga.GRUPO_ARTICULO = '".$_POST["proveedor"]."'";
			}
			if($_POST["estado"]=='GESTION'){
				$filtro.=" AND tsp.ID_GESTION > 0";
			}
			if($_POST["estado"]=='SIN_GESTION'){
				$filtro.=" AND tsp.ID_GESTION = 0";
			}
 			  	    $sql = "
							SELECT tsp.ID,
							tsp.COD_MATERIAL AS MATERIAL,
							tm.DESCRIPCION,
							tga.DESCRIPCION1 as PROVEEDOR,
							tga.GRUPO_ARTICULO,
							tsp.PRECIO_MATERIAL as PRECIO_CLIENTE,
							tsp.LISTA5,
							tsp.LISTA9,
							tc.NOMBRE as COMPETENCIA,
							tsp.PRECIO_COMPETENCIA,
							tsp.OBSERVACION,
							tsp.FECHA,
							tsp.ID_GESTION,
							tsp.USUARIO,
                            tgs.SOLICITUD,
                            tgs.RESPUESTA,
                            tgs.RESULTADO,
							tsp.OFICINA,
						   round(((cast(tsp.PRECIO_COMPETENCIA as float)/cast(tsp.LISTA9 as float))-1)*100,2) as DIFERENCIA
							 from T_SHOPING_PRECIOS tsp 
							 INNER JOIN T_MATERIALES tm on (tm.CODIGO_MATERIAL=tsp.COD_MATERIAL)
							 inner join T_GRUPOS_ARTICULOS tga on (tga.GRUPO_ARTICULO=tm.GRUPO_ARTICULOS)
							 INNER JOIN T_COMPETENCIA tc on (tc.ID=tsp.COMPETENCIA_ID)                              
							 LEFT JOIN T_GESTION_SHOPING tgs on (tgs.ID=tsp.ID_GESTION)
							 where 
							 TSP.OFICINA='".$_POST["oficina"]."' AND
							 tsp.FECHA BETWEEN '".$_POST["fh_ini"]."' AND '".$_POST["fh_fin"]."'
							 ".$filtro."
							 ORDER BY tsp.COD_MATERIAL,PROVEEDOR,ID_GESTION,PRECIO_COMPETENCIA ASC";					
		        $Query= GenerarArray($sql,"");
			    echo json_encode($Query);
			 
	mssql_close();

	}break;
}

?>