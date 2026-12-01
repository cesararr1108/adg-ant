<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case "S_MODULOS":
                $sql="SELECT 
						T.NUMERO,
						T.DESCRIPCION,
						T.TITULO,
						T.GRUPO,
						CASE T.GRUPO
						 WHEN '01' THEN 'VENTAS'
						 WHEN '02' THEN 'SISTEMAS'
						 WHEN '03' THEN 'COMPRAS'
						 WHEN '04' THEN 'FINANCIERO'
						 WHEN '05' THEN 'LOGISTICA'
						 WHEN '06' THEN 'MERCADEO'
						 WHEN '07' THEN 'REPORTES'
						 WHEN '08' THEN 'PLANTA_TELEFONICA'
						 WHEN '09' THEN 'LAF'
						 WHEN '10' THEN 'HUMANA'
						 WHEN '11' THEN 'GESTION_INTEGRADA'
						END AS NOMBRE_GRUPO
					  FROM T_MODULOS T
					  ORDER BY
					    T.GRUPO";	
			$q  = mssql_query($sql);
			$arr_ean=array();
			while($e = mssql_fetch_array($q)){
				$arr_ean[]=array(
								 'descripcion'  => utf8_encode(trim($e["TITULO"])),
								 'titulo'       => utf8_encode(trim($e["DESCRIPCION"])),
								 'numero'       => trim($e["NUMERO"]),
								 'grupo'        => trim($e["GRUPO"]),
								 'nombre_grupo' => trim($e["NOMBRE_GRUPO"])
				);	
			}//w
			echo json_encode($arr_ean);
		    mssql_free_result($q);
		    mssql_close();
		 break;
	
		
case "BUSCAR_MODULOS":
    $searchTerm = "%" . $_POST["busqueda"] . "%";  // Formatea el término de búsqueda con '%' para usar con LIKE
    $sql = "SELECT 
                T.NUMERO,
                T.DESCRIPCION,
                T.TITULO,
                T.GRUPO,
				T.NOMBRE_GRUPO,
                CASE T.GRUPO
                    WHEN '01' THEN 'VENTAS'
                    WHEN '02' THEN 'SISTEMAS'
                    WHEN '03' THEN 'COMPRAS'
                    WHEN '04' THEN 'FINANCIERO'
                    WHEN '05' THEN 'LOGISTICA'
                    WHEN '06' THEN 'MERCADEO'
                    WHEN '07' THEN 'REPORTES'
                    WHEN '08' THEN 'PLANTA_TELEFONICA'
                    WHEN '09' THEN 'LAF'
                    WHEN '10' THEN 'HUMANA'
                    WHEN '11' THEN 'GESTION_INTEGRADA'
                END AS NOMBRE_GRUPO
            FROM T_MODULOS T
            WHERE 
                T.NUMERO LIKE '$searchTerm'
                OR T.TITULO LIKE '$searchTerm'
                OR T.GRUPO LIKE '$searchTerm'
				OR T.NOMBRE_GRUPO LIKE '$searchTerm'
            ORDER BY T.GRUPO";
    $q = mssql_query($sql);
    $arr_search = array();
    while($e = mssql_fetch_array($q)){
        $arr_search[] = array(
            'descripcion'  => utf8_encode(trim($e["TITULO"])),
            'titulo'       => utf8_encode(trim($e["DESCRIPCION"])),
            'numero'       => trim($e["NUMERO"]),
            'grupo'        => trim($e["GRUPO"]),
            'nombre_grupo' => trim($e["NOMBRE_GRUPO"])
        );  
    }
    echo json_encode($arr_search);
    mssql_free_result($q);
    mssql_close();
    break;

		default:
		// Opcional: case por defecto si no coincide ninguna operación
		echo json_encode(array("error" => "Operación no válida"));
		break;


		
		
}
?>