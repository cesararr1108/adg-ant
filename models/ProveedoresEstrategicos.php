<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){ 
	case "Buscar_padre":
		$grupo = $_POST['query']; 
		$sql = "SELECT
					tga.CODIGO_SAP,
					tga.NOMBRES 
				FROM
					T_TERCEROS tga
				WHERE
				(CODIGO_SAP LIKE '%" . $grupo . "%' or RAZON_COMERCIAL LIKE '%" . $grupo . "%') AND tga.TIPO_TERCERO='Z006'";
		  $Query= GenerarArray($sql,"");
		  echo json_encode($Query);
		  mssql_close();  
   break;
   case "Buscar_grupo":
	   $grupo = $_POST['query']; 
	   $sql = "SELECT
				   tga.GRUPO_ARTICULO,
				   tga.DESCRIPCION1,
				   tga.DESCRIPCION2
			   FROM
				   T_GRUPOS_ARTICULOS tga
			   WHERE
				   tga.DESCRIPCION1 LIKE '%" . $grupo . "%'";
		 $Query= GenerarArray($sql,"");
		 echo json_encode($Query);
		 mssql_close();  
  break;
   case "Buscar_zona":
	   $zona = $_POST['query']; 
	   $sql = "SELECT
				   ZONA_VENTAS,
				   ZONA_DESCRIPCION 
			   FROM
			   	   T_ZONAS_VENTAS  
			   WHERE
			   ZONA_VENTAS LIKE '%" . $zona . "%' or ZONA_DESCRIPCION LIKE '%" . $zona . "%'";
		 $Query= GenerarArray($sql,"");
		 echo json_encode($Query);
		 mssql_close();  
  break;
   case "Listar_seguimiento_select":
	$oficina = $_POST['oficina']; 
	$anio = $_POST['anio']; 
	$mes = $_POST['mes']; 
    $sql = "SELECT ID, DESCRIPCION FROM T_EVENTO_PROVEEDORES_ESTRATEGICOS WHERE oficina = '$oficina' AND mes = '$mes' AND anio = '$anio'"; 
		 $Query= GenerarArray($sql,"");
		 if (empty($Query)) {
			echo json_encode(array("status" => "error", "message" => "No se encontraron seguimientos, debes agregarlos"));
		} else {
			echo json_encode(array("status" => "success", "data" => $Query));
		}
		 mssql_close();  
  break;
   
  case "Crear_seguimiento_proveedor_estrategico": 
   
    $oficina      = $_POST["oficina"];
    $mes          = $_POST["mes"];
    $anio         = $_POST["anio"];
    $descripcion  = $_POST["descripcion"];

	$checkQuery = "SELECT * FROM T_EVENTO_PROVEEDORES_ESTRATEGICOS WHERE oficina = '$oficina' AND mes = '$mes' AND anio = '$anio'";
    $checkResult = mssql_query($checkQuery);

    if (mssql_num_rows($checkResult) > 0) {
         echo json_encode(array("status" => "error", "message" => "Ya existe un registro para la oficina, mes y año especificados"));
    } else {
        $insert = "INSERT INTO T_EVENTO_PROVEEDORES_ESTRATEGICOS (oficina, mes, anio, descripcion) VALUES ('$oficina', '$mes', '$anio', '$descripcion')";
        $query  = mssql_query($insert);

        if ($query) {
            echo json_encode(array("status" => "success", "message" => "Inserción exitosa"));
        } else {
            echo json_encode(array("status" => "error", "message" => "Error al insertar en la base de datos"));
        }
    } 
    break;
	
	
	case "Guardar_presupuestos": 
		$id_seguimiento = $_POST["id_seguimiento"];
		$datos = $_POST["datos"];
		$query = "DELETE FROM T_SEGUIMIENTO_PROVEEDORES_ESTRATEGICOS WHERE ID_SEGUIMIENTO = $id_seguimiento";
        $query  = mssql_query($query);
		$existsQuery = mssql_query("SELECT COUNT(*) as count FROM T_SEGUIMIENTO_PROVEEDORES_ESTRATEGICOS WHERE ID_SEGUIMIENTO = $id_seguimiento AND ZONA = '" . addslashes($datos[0]['zona']) . "'");
		$existsResult = mssql_fetch_assoc($existsQuery);
		$exists = (int)$existsResult['count'] > 0;
	
		$values = array();
		foreach ($datos as $fila) {
			$fila += array_fill_keys(array('zona', 'pres1', 'pres2', 'pres3', 'pres4', 'pres5', 'pres6', 'pres7', 'pres8', 'pres9', 'pres10'), '0');
	
			if ($exists) {
				$values[] = "ZONA = '" . addslashes($fila['zona']) . "',
							 LAB1 = " . (float)$fila['pres1'] . ",
							 LAB2 = " . (float)$fila['pres2'] . ",
							 LAB3 = " . (float)$fila['pres3'] . ",
							 LAB4 = " . (float)$fila['pres4'] . ",
							 LAB5 = " . (float)$fila['pres5'] . ",
							 LAB6 = " . (float)$fila['pres6'] . ",
							 LAB7 = " . (float)$fila['pres7'] . ",
							 LAB8 = " . (float)$fila['pres8'] . ",
							 LAB9 = " . (float)$fila['pres9'] . ",
							 LAB10 = " . (float)$fila['pres10'];
			} else {
				$values[] = "(" . (int)$id_seguimiento . ",
							   '" . addslashes($fila['zona']) . "',
							   " . (float)$fila['pres1'] . ",
							   " . (float)$fila['pres2'] . ",
							   " . (float)$fila['pres3'] . ",
							   " . (float)$fila['pres4'] . ",
							   " . (float)$fila['pres5'] . ",
							   " . (float)$fila['pres6'] . ",
							   " . (float)$fila['pres7'] . ",
							   " . (float)$fila['pres8'] . ",
							   " . (float)$fila['pres9'] . ",
							   " . (float)$fila['pres10'] . ")";
			}
		}
	
		if ($exists) {
			$update = "UPDATE T_SEGUIMIENTO_PROVEEDORES_ESTRATEGICOS SET " . implode(", ", $values) . " WHERE ID_SEGUIMIENTO = $id_seguimiento AND ZONA = '" . addslashes($datos[0]['zona']) . "'";
			$query = mssql_query($update);
		} else {
			$insert = "INSERT INTO T_SEGUIMIENTO_PROVEEDORES_ESTRATEGICOS (ID_SEGUIMIENTO, ZONA, LAB1, LAB2, LAB3, LAB4, LAB5, LAB6, LAB7, LAB8, LAB9, LAB10) VALUES " . implode(", ", $values);
			$query = mssql_query($insert);
		}
	
		if ($query) {
			echo json_encode(array("status" => "success", "message" => "Presupuesto insertado"));
		} else {
			echo json_encode(array("status" => "error", "message" => "Error al procesar la base de datos"));
		}
		break;
	case "Agregar_grupos_seguimiento": 
		$id_seguimiento  = $_POST["id_seguimiento"];
		$padre  = $_POST["padre"];
		$hijo  = $_POST["hijo"];
	
		$checkQuery = "SELECT * FROM T_PROVEEDORES_ESTRATEGICOS WHERE GRUPO_PADRE = '$padre' AND GRUPO_HIJO = '$hijo' AND ID_PROV_ESTRATEGICO = '$id_seguimiento'";
		$checkResult = mssql_query($checkQuery);
	
		if (mssql_num_rows($checkResult) > 0) {
			echo json_encode(array("status" => "error", "message" => "Ya existe un registro con los mismos campos"));
		} else {
			$insert = "INSERT INTO T_PROVEEDORES_ESTRATEGICOS (GRUPO_PADRE, GRUPO_HIJO, ID_PROV_ESTRATEGICO) VALUES ('$padre', '$hijo', '$id_seguimiento')";
			$query  = mssql_query($insert);
	
			if ($query) {
				echo json_encode(array("status" => "success", "message" => "Inserción exitosa"));
			} else {
				echo json_encode(array("status" => "error", "message" => "Error al insertar en la base de datos"));
			}
		}
		break;
case "Listar_grupos_en_seguimiento" : 
	$id_seguimiento = $_POST["id_seguimiento"];
     $sql = "SELECT
				tgap.NOMBRES AS GRUPO_PADRE,
				tgah.DESCRIPCION2 AS GRUPO_HIJO
			FROM
				T_PROVEEDORES_ESTRATEGICOS tpe
			inner join T_TERCEROS tgap on
				tgap.CODIGO_SAP = tpe.GRUPO_PADRE
			inner join T_GRUPOS_ARTICULOS tgah on
				tgah.GRUPO_ARTICULO = tpe.GRUPO_HIJO
			WHERE
				ID_PROV_ESTRATEGICO = '$id_seguimiento'";
	$Query= GenerarArray($sql,"");
	if (empty($Query)) {
		echo json_encode(array("status" => "error", "message" => "No se encontraron laboratorios agregados a este seguimiento"));
	} else {
		echo json_encode(array("status" => "success", "data" => $Query));
	}
	mssql_close();   
   break;
   case "Buscar_zona_ind" : 
	$zona = $_POST["zona"];
     $sql = "SELECT
	 ZONA_DESCRIPCION
 FROM
	 T_ZONAS_VENTAS tzv
 WHERE
	 ZONA_VENTAS = '$zona'";
	$query= GenerarArray($sql,"");
	if (empty($query)) {
        echo json_encode(array("status" => "error", "message" => "Error"));
    } else {
        echo json_encode(array("status" => "success", "data" => $query));
	}
	mssql_close();  
 
 
   break;
   case "Crear_plantilla":
	$delimitadorArchivo = $_POST["delimitadorArchivo"];
    $id_seguimiento = $_POST["id_seguimiento"];
    $sql = "SELECT
				CONCAT(TT.CODIGO_SAP, '-', TT.RAZON_COMERCIAL) as RAZON_COMERCIAL
			FROM
				T_PROVEEDORES_ESTRATEGICOS TPE
			INNER JOIN T_TERCEROS TT ON
				TT.CODIGO_SAP = tpe.GRUPO_PADRE
            WHERE
                ID_PROV_ESTRATEGICO = '$id_seguimiento'
            GROUP BY
                TT.RAZON_COMERCIAL,
				TT.CODIGO_SAP
			ORDER BY TT.CODIGO_SAP";
    $result = mssql_query($sql);

     $encabezados = array('ZONA');

     $razonComercialConcatenada = '';
    while ($row = mssql_fetch_assoc($result)) {
        $razonComercialConcatenada .= $row['RAZON_COMERCIAL'] . ',';
    }

     $razonComercialConcatenada = rtrim($razonComercialConcatenada, ',');

     if (empty($razonComercialConcatenada)) {
        echo json_encode(array("status" => "error", "message" => "No se encontraron datos para crear la plantilla CSV."));
        exit;
    }

 	$datos = array_merge($encabezados, explode(',', $razonComercialConcatenada));
	foreach ($datos as &$valor) {
		$valor = str_replace(',', $delimitadorArchivo, $valor);
	}
 	echo json_encode(array("status" => "success", "csv" => implode($delimitadorArchivo, $datos)));
    exit;
    break;

 
	case "Consultar_seguimiento":
		$id_seguimiento = $_POST["id_seguimiento"];
	
		$sql1 = "SELECT
					tt.CODIGO_SAP,
					tt.RAZON_COMERCIAL,
					TPE.GRUPO_HIJO
				FROM
					T_PROVEEDORES_ESTRATEGICOS tpe
				INNER JOIN T_TERCEROS tt ON
					tt.CODIGO_SAP = tpe.GRUPO_PADRE
				WHERE
					tpe.ID_PROV_ESTRATEGICO = '$id_seguimiento'
				ORDER BY TT.CODIGO_SAP";
	
		$query1 = mssql_query($sql1); 
		
		
		$sql1 = "SELECT
					tt.CODIGO_SAP,
					tt.RAZON_COMERCIAL,
					TPE.GRUPO_HIJO
				FROM
					T_PROVEEDORES_ESTRATEGICOS tpe
				INNER JOIN T_TERCEROS tt ON
					tt.CODIGO_SAP = tpe.GRUPO_PADRE
				WHERE
					tpe.ID_PROV_ESTRATEGICO = '$id_seguimiento'
				ORDER BY TT.CODIGO_SAP";
	
		$query1 = mssql_query($sql1); 
	
		if ($query1 === false) {
			die(print_r(mssql_errors(), true));
		}
	
		$grupos = array();
		$grupos_por_laboratorio = array();
		while ($row = mssql_fetch_array($query1)) {
			$grupo = $row['GRUPO_HIJO'];
			$laboratorio = $row['CODIGO_SAP'];
			$descripcion_lab = str_replace(' ', '_', $row['RAZON_COMERCIAL']);
			$descripcion_lab = str_replace('.', '', $descripcion_lab);
	
			$grupos_por_laboratorio[$laboratorio]['LABORATORIO'] = $descripcion_lab;
			$grupos_por_laboratorio[$laboratorio]['GRUPOS'][] = $grupo;
			$grupos[] = "'" . $grupo . "'";
		}
	
		$query_principal = "";
		$count=1;
		$sql_group_by="";
		foreach ($grupos_por_laboratorio as $laboratorio => $data) {
			$descripcion_lab = str_replace(' ', '_', $data['LABORATORIO']);
			$grupos_ = $data['GRUPOS'];
	
			$grupos_in = array_map(function ($grupo) {
				return "'" . $grupo . "'";
			}, $grupos_);
			$query_principal .="SUM(CASE 
			WHEN tm.GRUPO_ARTICULOS IN (" . implode(',', $grupos_in) . ") THEN TFS.VALOR_TOTAL ELSE 0
			END) AS " ."JAV".$count."_". $descripcion_lab. ",
			TSPE.LAB".$count." AS CUOTA".$count.", CUMPLI".$count." ='',"; 
			$sql_group_by.="TSPE.LAB".$count.",";
			$count++;
		}
	
		$query_principal = rtrim($query_principal, ',');
		$sql_group_by 	 = rtrim($sql_group_by, ',');
 		 $sql_final="SELECT
					DISTINCT
				CONCAT(TPF.ZONA_VENTAS,' - ',TZV.ZONA_DESCRIPCION) AS ZONA ,".$query_principal."					
				FROM
					T_PEDIDOS_FACTURA_DETALLE tfs
				INNER JOIN T_PEDIDOS_FACTURA tpf ON
					TPF.NUMERO_FACTURA = TFS.NUMERO_FACTURA
				INNER JOIN T_MATERIALES TM ON
					TM.CODIGO_MATERIAL = TFS.CODIGO_MATERIAL
				INNER JOIN T_PEDIDOS tp ON
					TP.NUMERO = TPF.NUMERO_PEDIDO
				INNER JOIN T_PROVEEDORES_ESTRATEGICOS TPE ON
					TPE.GRUPO_HIJO = TM.GRUPO_ARTICULOS
				INNER JOIN T_SEGUIMIENTO_PROVEEDORES_ESTRATEGICOS TSPE ON
					TSPE.ZONA = TPF.ZONA_VENTAS
					AND TSPE.ID_SEGUIMIENTO = '$id_seguimiento'
				INNER JOIN T_ZONAS_VENTAS tzv ON 
					tzv.ZONA_VENTAS =tpf.ZONA_VENTAS 
				WHERE
				CAST(tpf.FECHA_HORA AS DATE) BETWEEN '20240101' AND '20240201'
				AND TP.OFICINA_VENTAS = '1100'
					AND	TPE.ID_PROV_ESTRATEGICO = '$id_seguimiento'
				GROUP BY
					TPF.ZONA_VENTAS,	
					TZV.ZONA_DESCRIPCION, ".$sql_group_by ;
					
	$query= GenerarArray($sql_final,"");
	if (empty($query)) {
        echo json_encode(array("status" => "error", "message" => "No existe informacion para mostrar"));
    } else {
        echo json_encode(array("status" => "success", "data" => $query));
	}
	mssql_close(); 
	
		break;
		
   
}

?>