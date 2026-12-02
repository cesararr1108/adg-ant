<?php
session_start();
require_once("../models/funciones.php");
conectar();

switch($_POST["op"]){
    	case "SU":
		      $dato   =trim(utf8_decode($_POST["dato"]));
			  
		     $sql=" SELECT 
			        U.ID ,
			  		U.NOMBRES +' '+U.APELLIDOS +'-'+U.LOGIN+'  '+R.TITULO AS USUARIO
					FROM T_USUARIOS U 
					INNER JOIN T_DPTO D ON D.ID =U.ID_DPTO
					INNER JOIN T_ROLES R ON R.ID=U.ROLES_ID
					WHERE U.ESTADO='A' ";
		    $sql.= " AND ".palabras_usuarios($dato,'U');

	   		 $query = mssql_query($sql);
		     
		     $datos=array();
			 while($row = mssql_fetch_assoc($query)){
				$datos[]=array(
							'id'	 =>$row["ID"],
							'value'  =>utf8_decode($row["USUARIO"]),
						    'usuario'=>utf8_decode($row["USUARIO"])
				); 
			 }
		   echo  json_encode($datos);
		   mssql_free_result($query);
	mssql_close();	
	break;

case 'INSERTAR_SOPORTE':
   
    if (empty($_POST['empleado']) || empty($_POST['fecha_entrega']) || empty($_POST['elemento_entregado'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Faltan datos obligatorios.']);
        exit;
    }
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] != UPLOAD_ERR_OK) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'El archivo de soporte es obligatorio y no se recibió correctamente.']);
        exit;
    }

    $directorio_subida = '../resources/Soportes/'; 
    
    if (!is_dir($directorio_subida)) {
        mkdir($directorio_subida, 0777, true); 
    }
    $nombre_original = basename($_FILES['archivo']['name']);
    $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $nombre_empleado_limpio = preg_replace('/[^a-zA-Z0-9]/', '_', $_POST['empleado']);
    $nombre_final_archivo = "soporte_" . $nombre_empleado_limpio . "_" . time() . "." . $extension;
    $ruta_completa_archivo = $directorio_subida . $nombre_final_archivo;

    if (!move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_completa_archivo)) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar el archivo en el servidor.']);
        exit;
    }

    $empleado = addslashes(strtoupper(trim($_POST['empleado'])));
    $herramienta = addslashes(strtoupper(trim($_POST['elemento_entregado'])));
    $soporte_path = addslashes($nombre_final_archivo);
   
    $fecha_entrega_obj = DateTime::createFromFormat('d/m/Y', $_POST['fecha_entrega']);
    $fecha_entrega_sql = $fecha_entrega_obj ? $fecha_entrega_obj->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');
    $codigo_sap = $_SESSION['ses_CodSap'];
    $sql = "INSERT INTO T_ENT_HERRAMIENTAS (
                EMPLEADO, CODIGO_SAP, SOPORTE, HERRAMIENTA, FECHA_ENTREGA, FECHA_MODIFICACION
            ) VALUES (
                '$empleado','$codigo_sap', '$soporte_path', '$herramienta', '$fecha_entrega_sql', GETDATE()
            )";
    $result = mssql_query($sql);

    header('Content-Type: application/json');
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Entrega registrada y soporte guardado exitosamente.']);
    } else {
        error_log("Error en INSERTAR_SOPORTE: " . mssql_get_last_message());
        unlink($ruta_completa_archivo); 
        echo json_encode(['status' => 'error', 'message' => 'Error: No se pudo guardar el registro en la base de datos.']);
    }
    break;
		
    case 'CONSULTAR_HISTORIAL':
    $sql = "SELECT 
                ID,
                EMPLEADO,
                CODIGO_SAP,
                SOPORTE,
                HERRAMIENTA,
                CONVERT(VARCHAR, FECHA_ENTREGA, 103) AS FECHA_ENTREGA_FORMAT,
                CONVERT(VARCHAR, FECHA_MODIFICACION, 103) AS FECHA_MOD_FORMAT
            FROM 
                T_ENT_HERRAMIENTAS
            WHERE 1=1";
    if (!empty($_POST['empleado'])) {
        $empleado_filtro = addslashes(trim($_POST['empleado']));
        
        $sql .= " AND EMPLEADO = '$empleado_filtro'";
    }
    if (!empty($_POST['herramienta'])) {
        $herramienta_filtro = addslashes(strtoupper(trim($_POST['herramienta'])));
        $sql .= " AND HERRAMIENTA = '$herramienta_filtro'";
    }
    if (!empty($_POST['fecha_entrega'])) {
        $fecha_entrega_obj = DateTime::createFromFormat('d/m/Y', $_POST['fecha_entrega']);
        if ($fecha_entrega_obj) {
            $fecha_para_sql = $fecha_entrega_obj->format('Y-m-d');
            $sql .= " AND CONVERT(DATE, FECHA_ENTREGA) = '$fecha_para_sql'";
        }
    }
    $sql .= " ORDER BY FECHA_ENTREGA DESC";
    $result = mssql_query($sql);

    if (!$result) {
        header('Content-Type: application/json');
        error_log("Error en CONSULTAR_HISTORIAL: " . mssql_get_last_message());
        echo json_encode(['status' => 'error', 'message' => 'Error al ejecutar la consulta.']);
        exit;
    }
    $historial = [];
    if (mssql_num_rows($result) > 0) {
        while ($row = mssql_fetch_assoc($result)) {
            $row_limpia = [];
            foreach ($row as $key => $value) {
                $row_limpia[$key] = utf8_encode(trim($value));
            }
            $historial[] = $row_limpia;
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => $historial]);
    break; 

}
