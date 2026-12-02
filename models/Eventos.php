<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case 'B_GARTICULOS':
		$sql = "SELECT GRUPO_ARTICULO,DESCRIPCION1,DESCRIPCION2 FROM T_GRUPOS_ARTICULOS ORDER BY DESCRIPCION1";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	break;
	case 'S_EVENTOS':
		
		//Consolidado
		$sql ="SELECT
				  E.TIPO,
				  COUNT(*) AS CANTIDAD,
				  E.DIA
				FROM T_CONTROL_EVENTOS E
				WHERE 
				  E.ANIO = ".$_POST['anio']." AND
				  E.MES  = ".$_POST['mes']." AND 
				  E.ORGANIZACION = '".$_POST['org']."' AND
				  E.DIA BETWEEN  ".$_POST['diaIni']." AND  ".$_POST['diaFin']."";
		if($_POST['oficina'] != '1000' && $_POST['oficina'] != '2000'){
			$sql .=" AND E.OFICINA = '".$_POST['oficina']."'";
		}
		if($_POST['grupo'] != ''){
			$sql .=" AND E.GRUPO_ARTICULO = '".$_POST['grupo']."'";
		}
		$sql.="	GROUP BY 
				  E.TIPO,
				  E.DIA
				 ORDER BY E.DIA";
		$consolidado = GenerarArray($sql,"");
		
		//Detalle
		$sql_det ="SELECT
					  E.TIPO,
					  E.GRUPO_ARTICULO,
					  G.DESCRIPCION1 AS GRUPO_DESCRIPCION,
					  E.OFICINA, 
					  E.MES,
					  E.ANIO,
					  COUNT(*) AS CANT_DIAS
					FROM T_CONTROL_EVENTOS E
					LEFT JOIN T_GRUPOS_ARTICULOS G ON G.GRUPO_ARTICULO = E.GRUPO_ARTICULO
					WHERE 
					  E.ANIO = ".$_POST['anio']." AND
					  E.MES  = ".$_POST['mes']." AND 
					  E.ORGANIZACION = '".$_POST['org']."' AND 
					  E.DIA BETWEEN  ".$_POST['diaIni']." AND  ".$_POST['diaFin']."";
		if($_POST['oficina'] != '1000' && $_POST['oficina'] != '2000'){
			$sql_det .=" AND E.OFICINA = '".$_POST['oficina']."'";
		}
		if($_POST['grupo'] != ''){
			$sql_det .=" AND E.GRUPO_ARTICULO = '".$_POST['grupo']."'";
		}
	    $sql_det.="	GROUP BY
					  E.TIPO,
					  E.GRUPO_ARTICULO,
					  G.DESCRIPCION1,
					  E.OFICINA, 
					  E.MES,
					  E.ANIO
					ORDER BY
					  E.TIPO,
					  COUNT(*) DESC";
		
		$detalle = GenerarArray($sql_det,"");
		
		echo json_encode(array(
		  	'consolidado'	=>	$consolidado,
			'detalle' 		=>	$detalle
		));
		mssql_close();
	break;
	case 'S_EVENTO_LISTA':
	//Eventos en tiempo real para la estrella del principio
		$sql="SELECT   
				V.GRUPO_ARTICULO,
				V.GRUPO_DESCRIPCION,
				V.TIPO,
                V.MATERIALES
			FROM V_CONTROL_EVENTOS V
			WHERE 
			V.OFICINA = '".$_POST["ofi"]."'";
		 if($_POST['tipo']!='T'){
			 $sql.=" AND V.TIPO = '".$_POST['tipo']."'";
		 }
		$data = GenerarArray($sql,"");
		echo json_encode(array(
		'data'=>$data,
		'sql'=>$sql
		));
		mssql_close();
	
	break;
}
?>