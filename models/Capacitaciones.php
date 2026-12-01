<?php
session_start();
require_once('funciones.php');
conectar();

// Configura la codificación de entrada para PHP
mb_internal_encoding('UTF-8');
mb_http_input('UTF-8');
mb_http_output('UTF-8');

switch($_POST["op"]){
	
	case "cargarUsuariosPorDpto":
		//($_POST);
		
		$idDpto = $_POST["idDpto"];
		//echo $idDpto;
		$oficina = $_POST["oficina"];
		//echo $oficina;

		if ($idDpto != 0) {
			$sql = "SELECT * FROM t_usuarios WHERE id_dpto = ".$idDpto." ";

			if ($oficina != '0' && $oficina != '') {
				$sql .= "AND oficina_ventas = '".$oficina."' ";
			}

			// Nuevo condicional para validar si estado es igual a 'A'
			$sql .= "AND estado = 'A' ";

			$sql .= "ORDER BY apellidos, nombres";
		} else {
			$sql = "SELECT * FROM t_usuarios WHERE id_dpto NOT IN (13, 9, 10, 11, 17) AND estado = 'A' ";
		}
		
		
		$exe=mssql_query($sql);
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			$datos[]=array(
				'id'		=>$r["ID"],
				'nombres'	=>utf8_encode($r["NOMBRES"]),
				'apellidos'	=>utf8_encode($r["APELLIDOS"])
			);
		}
		
		echo  json_encode($datos);
	break;
	
	case "mostrarAsistentes":
		
		
		//print_r($_POST);
		
		$sql="select 
				u.nombres,
				u.apellidos,
				r.titulo as rol,
				u.login as usuario
				from t_participantes_capacitaciones a
				inner join t_usuarios u on u.id = a.id_asistente
				inner join t_roles    r on r.id = u.roles_id 
			where a.id_cap=".$_POST['id'];
		
		
		$exec = mssql_query($sql);
		$datos=array();
		while($r=mssql_fetch_array($exec)){
			
			$datos[]=array(
				//'id'			=>utf8_encode($r["ID"]),
				'nombres'		=>utf8_encode($r["nombres"]),
				'apellidos'		=>utf8_encode($r["apellidos"]),
				'rol'			=>utf8_encode($r["rol"]),
				'usuario'		=>utf8_encode($r["usuario"])
			);
		}
		echo json_encode($datos);
		
	break;
		
		
	case "modal_evaluaciones_a_calificar":
		
		//print_r($_POST);
		
		$idUser = 	$_POST['SlcidUser'];
		$id		=	$_POST["id"];
		
		$sql = "
			SELECT  
				C.ID,
				C.ID_USUARIO,
				C.FECHA_INICIO,
				R.NOMBRES + ' ' + R.APELLIDOS AS RESPONSABLE,
				C.TITULO,
				C.ESTADO,
				C.TEMAS,
				--E.DESCRIPCION AS DEPARTAMENTO,
				C.MATERIAL_EXPONER
			FROM T_CAL_CAPACITACIONES C
			INNER JOIN T_USUARIOS R ON R.ID = C.ID_RESP
			--INNER JOIN T_DPTO E ON E.ID = C.ID_DPTO
			WHERE  C.ESTADO = 'P' AND C.ID=".$id;

		
		
		
		$exec = mssql_query($sql);
		
		
		$datos=array();
		while($r=mssql_fetch_array($exec)){
			$datos[]=array(
				'id'				=>utf8_encode($r["ID"]),
				'fecha_inicio'		=>utf8_encode($r["FECHA_INICIO"]),
				'responsable'		=>utf8_encode($r["RESPONSABLE"]),
				'titulo'			=>utf8_decode($r["TITULO"]),
				'temas'				=>utf8_decode($r["TEMAS"]),
				//'participante'		=>utf8_encode($r["ASISTENTE"])
			);
		}
		echo json_encode($datos);

		break;
	case "mostrar_cap_recibidas":
		$idUser = intval($_POST['SlcidUser']); // ID del usuario logueado
		$estado2 = $_POST['estado2'];

		$sql = "
    	SELECT  
        C.ID,
        CONVERT(VARCHAR(16), C.FECHA_CREACION, 120) AS FECHA_CREACION,
        C.TITULO,
        C.TIPO,
        X.ESTADO
    FROM 
        T_CAL_CAPACITACIONES C
    INNER JOIN 
        T_PARTICIPANTES_CAPACITACIONES X 
    ON 
        C.ID = X.id_cap
    WHERE 
        X.id_asistente = " . intval($idUser);

		// Si hay un rango de fechas, lo agregamos
		if (!empty($_POST["fecha_inicial"]) && !empty($_POST["fecha_final"])) {
			$fecha_ini = explode("-", $_POST["fecha_inicial"]);
			$fecha_ini = $fecha_ini[1] . "-" . $fecha_ini[0] . "-" . $fecha_ini[2];
			$fecha_fin = explode("-", $_POST["fecha_final"]);
			$fecha_fin = $fecha_fin[1] . "-" . $fecha_fin[0] . "-" . $fecha_fin[2];

			$sql .= " AND CAST(C.FECHA_CREACION AS DATE) BETWEEN CAST('" . $fecha_ini . "' AS DATE) 
					  AND CAST('" . $fecha_fin . "' AS DATE)";
		}

		// Si hay un estado específico, lo agregamos
		if (!empty($estado2) && $estado2 != 'T') {
			$sql .= " AND X.ESTADO = '" . $estado2 . "'";
		}	

		$exec = mssql_query($sql);
		$datos=array();
		while($r=mssql_fetch_array($exec)){
			$datos[]=array(
				'id'				=>utf8_encode($r["ID"]),
				'titulo'			=>utf8_decode($r["TITULO"]),
				'tipo'				=>utf8_encode($r["TIPO"]),
				'fecha_capacitacion'=>utf8_encode($r["FECHA_CREACION"]),
				'estado2'			=>utf8_encode($r["ESTADO"])

			);
		}
		echo json_encode($datos);

		break;
		
case "insertar_calificacion":
    // Obtención de valores del formulario
    $conceptos = isset($_POST['conceptosAprendidos']) ? $_POST['conceptosAprendidos'] : '';
    $compromisos = isset($_POST['compromisosInput']) ? $_POST['compromisosInput'] : '';
    $calificacion = isset($_POST['calificacion']) ? addslashes($_POST['calificacion']) : '';
    $usuario = isset($_POST['SlcIdUser']) ? intval($_POST['SlcIdUser']) : 0;
    $id_cap = isset($_POST['id']) ? $_POST['id'] : []; // Array de capacitaciones

    // Validación de JSON en campos
    if (json_decode($conceptos) === null) {
        echo json_encode(['error' => true, 'mensaje' => 'Conceptos Aprendidos no es un JSON válido']);
        exit;
    }
    if (json_decode($compromisos) === null) {
        echo json_encode(['error' => true, 'mensaje' => 'Compromisos no es un JSON válido']);
        exit;
    }

    // Sanitización de datos
    $conceptos = addslashes(utf8_decode($conceptos));
    $compromisos = addslashes(utf8_decode($compromisos));

    // Inserción en T_EVALUACION_CAL
    $sqlusuario = "INSERT INTO T_EVALUACION_CAL (ID_CAP_CAL, CONCEPTOS_A, COMPROMISOS, CALIFICACION, ESTADO) 
                   VALUES ($usuario, '$conceptos', '$compromisos', '$calificacion', 'C')";

    $query = mssql_query($sqlusuario);

    // Verificar la inserción
    if (!$query) {
        echo json_encode(['error' => true, 'mensaje' => 'Error al insertar en la base de datos']);
        exit;
    }

    // Procesar la actualización del estado solo si la inserción fue exitosa
    $respuesta = [];

    if (!empty($id_cap)) {
        // Actualización del estado en t_participantes_capacitaciones
        foreach ($id_cap as $id_capacitacion) {
            $id_capacitacion = intval($id_capacitacion); // Asegúrate de que sea un número
            $usuario = intval($usuario); // Asegúrate de que también sea un número

            // Consulta de actualización
            $updateQuery = "UPDATE t_participantes_capacitaciones 
                            SET estado = 'C' 
                            WHERE id_cap = $id_capacitacion AND id_asistente = $usuario";

            $updateResult = mssql_query($updateQuery);

            // Verificar si la actualización fue exitosa
            if (!$updateResult) {
                echo json_encode(['error' => true, 'mensaje' => "Error al actualizar el estado para ID de capacitación: $id_capacitacion"]);
                exit;
            }
        }

        // Si todo fue exitoso, enviar respuesta positiva
        $respuesta[] = [
            'error' => false,
            'mensaje' => 'Registro guardado y estado actualizado correctamente'
        ];
    } else {
        // No hay ID de capacitación válido
        $respuesta[] = [
            'error' => true,
            'mensaje' => 'ID de capacitación no válido'
        ];
    }

    // Retornar respuesta en formato JSON
    echo json_encode($respuesta);
    break;

		
}