<?php
require('funciones.php'); 
  switch($_POST["op"]){
	case "Crear_logros_usuarios":
		$idusuario = $_POST["idusuario"]; 
		$periodo = $_POST["periodo"]; 
		$idjefe = $_POST["idjefe"]; 
		$id_comentarista1 = $_POST["id_comentarista1"]; 
		$id_comentarista2 = $_POST["id_comentarista2"]; 
		$fhIni2 = $_POST["fhIni2"]; 
		$fhFin2 = $_POST["fhFin2"]; 
		// Convertir la fecha inicial a formato yyyymmdd
		$dateIni2 = DateTime::createFromFormat('d/m/Y', $fhIni2);
		$fhIni2Formatted = $dateIni2->format('Ymd');

		// Convertir la fecha final a formato yyyymmdd
		$dateFin2 = DateTime::createFromFormat('d/m/Y', $fhFin2);
		$fhFin2Formatted = $dateFin2->format('Ymd');

		  $fhIni2Formatted; // Imprime la fecha inicial en formato yyyymmdd
		  $fhFin2Formatted; // Imprime la fecha final en formato yyyymmdd
		
	
		// Conecta a la base de datos
		conectar();
	
		// Inserta en LOGROS_LIDERES_ENCABEZADO y obtiene el ID insertado
		  $sqlInsertEncabezado = "
			INSERT INTO LOGROS_LIDERES_ENCABEZADO (ID_USUARIO, PERIODO, FECHA,FECHA_INICIAL,FECHA_FINAL, ID_JEFE_DIRECTO,ID_COMENTARISTA1,ID_COMENTARISTA2) 
			VALUES ('$idusuario', '$periodo', GETDATE(), '$fhIni2Formatted', '$fhFin2Formatted', '$idjefe', '$id_comentarista1', '$id_comentarista2'); 
			SELECT SCOPE_IDENTITY() AS ID_INSERTADO;
		";
		
		// Genera el array asociativo
		$resultadoEncabezado = GenerarArray($sqlInsertEncabezado, '');
	
		// Obtén el ID_INSERTADO del array asociativo
		  $idInsertado = $resultadoEncabezado[0]['ID_INSERTADO'];
	
		// Inserta en LOGROS_LIDERES_DETALLE para cada ID_PREGUNTA en LOGROS_LIDERES_PREGUNTAS
		if ($idInsertado) {
			  $sqlInsertDetalle = "
				INSERT INTO LOGROS_LIDERES_DETALLE (ID_ENCABEZADO, ID_PREGUNTA)
				SELECT $idInsertado AS ID_ENCABEZADO, 
					ID_PREGUNTA 
				FROM 
					LOGROS_LIDERES_PREGUNTAS;
					SELECT $idInsertado  AS ID_INSERTADO;";
			
			// Ejecuta la inserción en LOGROS_LIDERES_DETALLE
			
		}
	
		// Devuelve el ID insertado como respuesta JSON
		echo json_encode(GenerarArray($sqlInsertDetalle, ''));
	
		break;
	
		case "Crear_detalle_adicional":
			$idcuestionario =  $_POST["idcuestionario"]; 
			$idpregunta =  $_POST["idpregunta"];  
		
			// Conecta a la base de datos
			conectar(); 
				  echo $sqlInsertDetalle = "
					INSERT INTO LOGROS_LIDERES_DETALLE (ID_ENCABEZADO, ID_PREGUNTA)
					VALUES ($idcuestionario,$idpregunta);";
				
  		
			// Devuelve el ID insertado como respuesta JSON
			echo json_encode(GenerarArray($sqlInsertDetalle, ''));
		
			break;
		
			case "Listar_logros":
				$fechaIni=$_POST["fechaIni"]; 
				$fechaFin=$_POST["fechaFin"]; 
			
				$sql = "SELECT
				LLE.ID,
				CONCAT(TU.NOMBRES,' ',TU.APELLIDOS) AS USUARIO,
				lle.PERIODO,
				FORMAT(LLE.FECHA_INICIAL, 'dd-MM-yyyy') AS FECHA_INICIAL,
				FORMAT(LLE.FECHA_FINAL, 'dd-MM-yyyy') AS FECHA_FINAL,
				FORMAT(LLE.FECHA, 'dd-MM-yyyy') AS FECHA,
				CONCAT(TU2.NOMBRES,' ',TU2.APELLIDOS) AS JEFE_DIRECTO
			FROM
				LOGROS_LIDERES_ENCABEZADO lle
			INNER JOIN T_USUARIOS tu ON
				TU.ID = LLE.ID_USUARIO
			INNER JOIN T_USUARIOS tu2 ON
				TU2.ID = LLE.ID_JEFE_DIRECTO 
			WHERE
				CAST(LLE.FECHA AS DATE) BETWEEN
				CONVERT(DATE, '".$fechaIni."', 105) AND 
				CONVERT(DATE, '".$fechaFin."', 105);";
			
				   conectar();
				   echo json_encode(GenerarArray($sql,''));
			   
			 
			break;  


			case "Listar_logros_calificar":
				$fechaIni=$_POST["fechaIni"]; 
				$fechaFin=$_POST["fechaFin"]; 
				$idUser=$_POST["idUser"]; 
			
				$sql = "SELECT
				LLE.ID,
				CONCAT(TU.NOMBRES,' ',TU.APELLIDOS) AS USUARIO,
				lle.PERIODO,
				FORMAT(LLE.FECHA_INICIAL, 'dd-MM-yyyy') AS FECHA_INICIAL,
				FORMAT(LLE.FECHA_FINAL, 'dd-MM-yyyy') AS FECHA_FINAL,
				FORMAT(LLE.FECHA, 'dd-MM-yyyy') AS FECHA,
				CONCAT(TU2.NOMBRES,' ',TU2.APELLIDOS) AS JEFE_DIRECTO
			FROM
				LOGROS_LIDERES_ENCABEZADO lle
			INNER JOIN T_USUARIOS tu ON
				TU.ID = LLE.ID_USUARIO
			INNER JOIN T_USUARIOS tu2 ON
				TU2.ID = LLE.ID_JEFE_DIRECTO 
			WHERE
				CAST(LLE.FECHA AS DATE) BETWEEN
				CONVERT(DATE, '".$fechaIni."', 105) AND 
				CONVERT(DATE, '".$fechaFin."', 105)  AND (
				LLE.ID_JEFE_DIRECTO = '".$idUser."'
				OR LLE.ID_COMENTARISTA1 = '".$idUser."'
					OR LLE.ID_COMENTARISTA2 = '".$idUser."' );";
			
				   conectar();
				   echo json_encode(GenerarArray($sql,''));
			   
			 
			break;  
			case "Listar_logros_gestionar":
				$id=$_POST["id"];  
			
				$sql = " 
				SELECT
					LLE.ID,
					LLE.PERIODO,
					FORMAT(LLE.FECHA, 'dd-MM-yyyy HH:mm') AS  FECHA,
					TU.NOMBRES,
					TU.APELLIDOS,
					LLP.ID_PREGUNTA,
					LLP.PREGUNTA,
					LLD.ID_EXPLICACION,
					LLD.ID_DETALLE,
					LLD.EXPLICACION,
					LLD.CIFRAS,
					LLE.ID_JEFE_DIRECTO,
					LLE.ID_COMENTARISTA1,
					LLE.ID_COMENTARISTA2,
					LLD.COMENTARIO_JEFE,
					CASE 
						WHEN LLD.FECHA_COMENTARIO_JEFE = '1900-01-01' THEN '' 
						ELSE FORMAT(LLD.FECHA_COMENTARIO_JEFE, 'dd-MM-yyyy') 
					END AS FECHA_COMENTARIO_JEFE,
					LLD.COMENTARIO_OTRO_1,
					CASE 
						WHEN LLD.FECHA_COMENTARIO_OTRO_1 = '1900-01-01' THEN '' 
						ELSE FORMAT(LLD.FECHA_COMENTARIO_OTRO_1, 'dd-MM-yyyy') 
					END AS FECHA_COMENTARIO_OTRO_1,
					LLD.COMENTARIO_OTRO_2,
					CASE 
						WHEN LLD.FECHA_COMENTARIO_OTRO_2 = '1900-01-01' THEN '' 
						ELSE FORMAT(LLD.FECHA_COMENTARIO_OTRO_2, 'dd-MM-yyyy') 
					END AS FECHA_COMENTARIO_OTRO_2,
					LLD.ID_ENCABEZADO
				FROM
					LOGROS_LIDERES_ENCABEZADO LLE
				INNER JOIN LOGROS_LIDERES_DETALLE LLD ON
					LLD.ID_ENCABEZADO = LLE.ID
				INNER JOIN LOGROS_LIDERES_PREGUNTAS LLP ON
					LLP.ID_PREGUNTA = LLD.ID_PREGUNTA
				LEFT JOIN T_USUARIOS TU ON
					TU.ID = LLE.ID_USUARIO
				LEFT JOIN T_USUARIOS TU2 ON
					TU2.ID = LLE.ID_JEFE_DIRECTO
				WHERE
					LLE.ID = '".$id."'
				ORDER BY LLP.ID_PREGUNTA, LLD.ID_EXPLICACION;";
			
			
				   conectar();
				   echo json_encode(GenerarArray($sql,''));
			   
			 
			break;  

			
   
	 
	 case "Eliminar_detalle_adicional":
		$idDetalle = $_POST['idDetalle']; 
		 $sql = "DELETE FROM  LOGROS_LIDERES_DETALLE  
		WHERE ID_DETALLE = '".$idDetalle."';";
 	
		   conectar(); 
		   if (mssql_query($sql)) {
			echo json_encode(['success' => true, 'message' => 'Detalle eliminado correctamente.']);
		} else {
			echo json_encode(['success' => false, 'message' => 'Error al eliminar el detalle.']);
		}
	   
	 
	break;  
  
	 
	case "Actualizar_logro":
		$idDetalle = $_POST['idDetalle'];
        $campo = $_POST['campo'];
        $valor = $_POST['valor'];	
		 $sql = "UPDATE LOGROS_LIDERES_DETALLE 
		SET $campo = '".$valor."'
		WHERE ID_DETALLE = '".$idDetalle."';
		SELECT $campo from LOGROS_LIDERES_DETALLE WHERE ID_DETALLE = '".$idDetalle."';";
		 
	
		   conectar();
		   echo json_encode(GenerarArray($sql,''));
	   
	 
	break;  
  
   
	case "Buscar_jefe": 
		$busca = $_POST["query"]; 

// Divide la búsqueda en palabras
$palabras = explode(' ', $busca);

// Comienza a construir la consulta SQL
$sql = "SELECT id,nombres,apellidos,login FROM T_USUARIOS WHERE ";

// Agrega condiciones LIKE para cada palabra
$conditions = [];

foreach ($palabras as $palabra) {
    // Corrige la concatenación de variables dentro de las condiciones LIKE
    $conditions[] = "(nombres LIKE '%" . $palabra . "%' OR APELLIDOS LIKE '%" . $palabra . "%')"; 
}

// Une todas las condiciones con AND
$sql .= implode(' AND ', $conditions);

// Conectar a la base de datos y ejecutar la consulta
conectar();
echo json_encode(GenerarArray($sql, ''));

	   
	 
   break;  
   
	case "Listar_preguntas": 

		$sql = "SELECT ID_PREGUNTA,PREGUNTA 
	FROM
		LOGROS_LIDERES_PREGUNTAS;";

		   conectar();
		   echo json_encode(GenerarArray($sql,''));
	   
	 
   break;  

	}
?>

	