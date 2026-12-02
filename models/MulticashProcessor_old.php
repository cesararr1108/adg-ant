<?php
session_start();
require_once('funciones.php');

/**
 * Modelo para procesar archivos Multicash
 * Maneja la lógica de negocio para archivos de encabezado y detalle
 */

// Verificar operación solicitada
if (!isset($_POST["op"])) {
    echo json_encode(array('error' => true, 'message' => 'Operación no especificada'));
    exit;
}

switch ($_POST["op"]) {
    
    case "procesar_encabezado":
        procesarEncabezado();
        break;
    
    case "procesar_detalle":
        procesarDetalle();
        break;
    
    case "consultar_openpay":
        consultarOpenPay();
        break;
    
    case "consultar_openpay_pendientes":
        consultarOpenPayPendientes();
        break;
    
    case "verificar_multicash_existente":
        verificarMulticashExistente();
        break;
    
    case "obtener_archivos_existentes":
        obtenerArchivosExistentes();
        break;
    
    case "obtener_detalle_multicash":
        obtenerDetalleMulticash();
        break;
    
    case "procesar_multicash":
        procesarMulticash();
        break;
    
    case "listar_cuentas_banco":
        listarCuentasBanco();
        break;
    
    case "listar_cuentas_por_organizacion":
        listarCuentasPorOrganizacion();
        break;
    
    case "crear_cuenta_banco":
        crearCuentaBanco();
        break;
    
    case "actualizar_cuenta_banco":
        actualizarCuentaBanco();
        break;
    
    case "cambiar_estado_cuenta":
        cambiarEstadoCuenta();
        break;
    
    case "generar_archivo_creditos_openpay":
        generarArchivoCreditosOpenPay();
        break;
    
    case "listar_historial_multicash":
        listarHistorialMulticash();
        break;
    
    case "obtener_detalle_historial":
        obtenerDetalleHistorial();
        break;
    
    case "generar_archivos_historial":
        generarArchivosHistorial();
        break;
    
    default:
        echo json_encode(array('error' => true, 'message' => 'Operación no válida'));
        break;
}

/**
 * Procesa el archivo de encabezado
 * Formato: 13;0612040527;5858;23.07.25;COP;121853264.00;10752.00-;2190651.00;124033163;01;;;;;;;;18
 */
function procesarEncabezado() {
    try {
        if (!isset($_POST['contenido'])) {
            throw new Exception('No se recibió el contenido del archivo');
        }
        
        $contenido = $_POST['contenido'];
        $lineas = explode("\n", trim($contenido));
        
        if (empty($lineas)) {
            throw new Exception('El archivo está vacío');
        }
        
        $primeraLinea = trim($lineas[0]);
        $campos = explode(';', $primeraLinea);
        
        $encabezado = array(
            'tipo_registro' => isset($campos[0]) ? trim($campos[0]) : '',
            'nit' => isset($campos[1]) ? trim($campos[1]) : '',
            'consecutivo_multicash' => isset($campos[2]) ? trim($campos[2]) : '',
            'fecha' => isset($campos[3]) ? trim($campos[3]) : '',
            'moneda' => isset($campos[4]) ? trim($campos[4]) : '',
            'total_creditos' => isset($campos[5]) ? trim($campos[5]) : '0',
            'total_debitos' => isset($campos[6]) ? trim($campos[6]) : '0',
            'total_cheques' => isset($campos[7]) ? trim($campos[7]) : '0',
            'saldo_final' => isset($campos[8]) ? trim($campos[8]) : '0',
            'codigo_cuenta' => isset($campos[9]) ? trim($campos[9]) : '',
            'total_registros' => isset($campos[17]) ? trim($campos[17]) : '0'
        );
        
        echo json_encode(array(
            'error' => false,
            'data' => $encabezado,
            'message' => 'Encabezado procesado correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Procesa el archivo de detalle
 * Formato: 13;0612040527;5858;23.07.25;;;D28;;;/;459600.00;;;23.07.25;;;860003020;02;/;;7354;/;860003020;;;;;;;;;;;;;
 */
function procesarDetalle() {
    try {
        if (!isset($_POST['contenido'])) {
            throw new Exception('No se recibió el contenido del archivo');
        }
        
        $contenido = $_POST['contenido'];
        $lineas = explode("\n", trim($contenido));
        
        if (empty($lineas)) {
            throw new Exception('El archivo está vacío');
        }
        
        $registros = array();
        $numeroLinea = 1;
        
        foreach ($lineas as $linea) {
            $linea = trim($linea);
            if (empty($linea)) continue;
            
            $campos = explode(';', $linea);
            
            $registro = array(
                'num_linea' => $numeroLinea,
                'tipo_registro' => isset($campos[0]) ? trim($campos[0]) : '',
                'nit' => isset($campos[1]) ? trim($campos[1]) : '',
                'consecutivo_multicash' => isset($campos[2]) ? trim($campos[2]) : '',
                'fecha' => isset($campos[3]) ? trim($campos[3]) : '',
                'tipo_transaccion' => isset($campos[6]) ? trim($campos[6]) : '',
                'valor' => isset($campos[10]) ? trim($campos[10]) : '0',
                'fecha_efectiva' => isset($campos[13]) ? trim($campos[13]) : '',
                'nit_tercero' => isset($campos[16]) ? trim($campos[16]) : '',
                'oficina' => isset($campos[17]) ? trim($campos[17]) : '',
                'referencia' => isset($campos[20]) ? trim($campos[20]) : '',
                'cuenta_tercero' => isset($campos[22]) ? trim($campos[22]) : ''
            );
            
            $registros[] = $registro;
            $numeroLinea++;
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $registros,
            'total' => count($registros),
            'message' => 'Detalle procesado correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Consulta transacciones de OpenPay en un rango de fechas
 * Aplica horarios de corte ACH: 
 * - Fecha inicial: un día antes de la fecha mínima del detalle a las 17:00
 * - Fecha final: fecha del encabezado a las 17:00
 * - Filtra por multicash vacío o NULL
 */
function consultarOpenPay() {
    try {
        if (!isset($_POST['fecha_encabezado']) || !isset($_POST['fecha_detalle_minima'])) {
            throw new Exception('No se recibieron las fechas para la consulta');
        }
        
        $fechaEncabezado = $_POST['fecha_encabezado']; // Fecha del encabezado (fecha máxima)
        $fechaDetalleMinima = $_POST['fecha_detalle_minima']; // Fecha mínima del detalle
        
        // Convertir fechas del formato DD.MM.YY al formato YYYY-MM-DD
        $fechaEncabezadoConv = convertirFecha($fechaEncabezado);
        $fechaDetalleMinimaConv = convertirFecha($fechaDetalleMinima);
        
        // Aplicar horarios de corte ACH
        // Fecha inicial: un día antes de la fecha mínima del detalle a las 17:00
        $fechaInicialACH = date('Y-m-d', strtotime($fechaDetalleMinimaConv . ' -1 day')) . ' 17:00:00';
        
        // Fecha final: fecha del encabezado a las 17:00
        $fechaFinalACH = $fechaEncabezadoConv . ' 17:00:00';
        
        // Conectar a la base de datos
        $conn = conectar();
        
        // Construir la consulta SQL
        $sql = "SELECT 
                    id,
                    codigo_sap,
                    organizacion,
                    description,
                    amount as valor, 
                    CAST(CAST(operation_date AS datetimeoffset) AS datetime) AS fecha_hora,
                    multicash
                FROM t_log_openpay
                WHERE status = 'completed'
                    AND method = 'bank_account'
                    AND (multicash IS NULL OR multicash = '')
                    AND CAST(CAST(operation_date AS datetimeoffset) AS datetime) >= '$fechaInicialACH'
                    AND CAST(CAST(operation_date AS datetimeoffset) AS datetime) <= '$fechaFinalACH'
                ORDER BY fecha_hora ASC";
        
        // Ejecutar la consulta
        $resultado = GenerarArray($sql, "");
        
        if ($resultado === false || $resultado === null) {
            $resultado = array();
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $resultado,
            'total' => count($resultado),
            'fecha_encabezado' => $fechaEncabezadoConv,
            'fecha_detalle_minima' => $fechaDetalleMinimaConv,
            'fecha_inicial_ach' => $fechaInicialACH,
            'fecha_final_ach' => $fechaFinalACH,
            'message' => 'Consulta ejecutada correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Consulta todas las transacciones OpenPay pendientes (sin procesar)
 * Independiente de archivos de banco
 * Filtra por organización seleccionada
 */
function consultarOpenPayPendientes() {
    try {
        // Obtener organización del POST
        $organizacion = isset($_POST['organizacion']) ? my_mssql_escape_string($_POST['organizacion']) : '';
        
        if (empty($organizacion)) {
            echo json_encode(array(
                'error' => false,
                'data' => array(),
                'total' => 0,
                'fecha_inicial' => '-',
                'fecha_final' => '-',
                'message' => 'Debe seleccionar una organización'
            ));
            return;
        }
        
        // Conectar a la base de datos
        $conn = conectar();
        
        // Construir la consulta SQL para obtener todas las pendientes filtradas por organización
        $sql = "SELECT 
                    id,
                    codigo_sap,
                    organizacion,
                    description,
                    amount as valor, 
                    CAST(CAST(operation_date AS datetimeoffset) AS datetime) AS fecha_hora,
                    multicash
                FROM t_log_openpay
                WHERE status = 'completed'
                    AND method = 'bank_account'
                    AND (multicash IS NULL OR multicash = '')
                    AND organizacion = '$organizacion'
                ORDER BY fecha_hora DESC";
        
        // Ejecutar la consulta
        $resultado = GenerarArray($sql, "");
        
        if ($resultado === false || $resultado === null) {
            $resultado = array();
        }
        
        // Calcular rango de fechas si hay datos
        $fechaInicial = '-';
        $fechaFinal = '-';
        
        if (count($resultado) > 0) {
            // Como está ordenado DESC, el primero es el más reciente y el último el más antiguo
            $fechaFinal = $resultado[0]['fecha_hora'];
            $fechaInicial = $resultado[count($resultado) - 1]['fecha_hora'];
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $resultado,
            'total' => count($resultado),
            'fecha_inicial' => $fechaInicial,
            'fecha_final' => $fechaFinal,
            'message' => 'Transacciones OpenPay pendientes cargadas correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Convierte fecha del formato DD.MM.YY a YYYY-MM-DD
 * Formato del archivo Multicash: DD.MM.YY
 * Ejemplo: 08.11.25 = 2025-11-08 (8 de noviembre de 2025)
 */
function convertirFecha($fecha) {
    // Formato esperado: 08.11.25 (DD.MM.YY)
    $partes = explode('.', $fecha);
    
    if (count($partes) !== 3) {
        return $fecha; // Retornar sin cambios si no tiene el formato esperado
    }
    
    // En el formato Multicash: partes[0]=día, partes[1]=mes, partes[2]=año
    $dia = str_pad($partes[0], 2, '0', STR_PAD_LEFT); // DD
    $mes = str_pad($partes[1], 2, '0', STR_PAD_LEFT); // MM
    $anio = '20' . $partes[2]; // YY -> 20YY
    
    return "$anio-$mes-$dia";
}

/**
 * Procesa y guarda el Multicash completo
 * 1. Guarda encabezado y detalle (débitos + OpenPay seleccionados)
 * 2. Actualiza registros de t_log_openpay
 * 3. Genera archivos de encabezado y detalle para descarga
 */
function procesarMulticash() {
    try {
        // Validar datos recibidos
        if (!isset($_POST['encabezado']) || !isset($_POST['debitos']) || !isset($_POST['openpay_seleccionados'])) {
            throw new Exception('Faltan datos requeridos');
        }
        
        // Decodificar JSON
        $encabezado = json_decode($_POST['encabezado'], true);
        $debitos = json_decode($_POST['debitos'], true);
        $openPaySeleccionados = json_decode($_POST['openpay_seleccionados'], true);
        $usuario = isset($_POST['usuario']) ? $_POST['usuario'] : 'SYSTEM';
        
        // Obtener organización de la sesión
        session_start();
        $organizacion = isset($_SESSION["ses_NumOrg"]) ? $_SESSION["ses_NumOrg"] : '';
        
        // Validar decodificación
        if ($encabezado === null || $debitos === null || $openPaySeleccionados === null) {
            throw new Exception('Error al decodificar datos JSON');
        }
        
        // Conectar a la base de datos
        $conn = conectar();
        
        // Iniciar transacción
        mssql_query("BEGIN TRANSACTION", $conn);
        
        try {
            // 1. Verificar si ya existe el registro (evitar duplicados)
            $cuenta = my_mssql_escape_string($encabezado['cuenta']);
            $consecutivo = my_mssql_escape_string($encabezado['consecutivo_multicash']);
            
            $sqlVerificar = "SELECT COUNT(*) as existe FROM multicash_encabezado 
                            WHERE cuenta = '$cuenta' AND consecutivo_multicash = '$consecutivo'";
            $resultVerificar = mssql_query($sqlVerificar, $conn);
            $rowVerificar = mssql_fetch_array($resultVerificar);
            
            if ($rowVerificar['existe'] > 0) {
                throw new Exception('Este archivo Multicash ya fue procesado anteriormente');
            }
            
            // 2. Insertar encabezado
            $fechaConvertida = convertirFecha($encabezado['fecha']);
            
            // Calcular totales reales
            $totalDebitos = 0;
            foreach ($debitos as $debito) {
                $valor = floatval(str_replace('-', '', $debito['valor']));
                $totalDebitos += $valor;
            }
            
            $totalCreditos = 0;
            foreach ($openPaySeleccionados as $op) {
                $totalCreditos += floatval($op['valor']);
            }
            
            // Solo contar débitos (transacciones negativas) en el archivo
            $totalRegistros = count($debitos);
            $saldoFinal = $totalCreditos - $totalDebitos;
            
            $sqlEncabezado = "INSERT INTO multicash_encabezado 
                (tipo_registro, cuenta, consecutivo_multicash, fecha, moneda, 
                 total_creditos, total_debitos, total_cheques, saldo_final, 
                 codigo_cuenta, total_registros, organizacion, usuario_procesamiento, fecha_procesamiento)
                VALUES (
                    '" . my_mssql_escape_string($encabezado['tipo_registro']) . "',
                    '$cuenta',
                    '$consecutivo',
                    '$fechaConvertida',
                    '" . my_mssql_escape_string($encabezado['moneda']) . "',
                    $totalCreditos,
                    $totalDebitos,
                    " . floatval($encabezado['total_cheques']) . ",
                    $saldoFinal,
                    '" . my_mssql_escape_string($encabezado['codigo_cuenta']) . "',
                    $totalRegistros,
                    '" . my_mssql_escape_string($organizacion) . "',
                    '" . my_mssql_escape_string($usuario) . "',
                    GETDATE()
                )";
            
            $resultEncabezado = mssql_query($sqlEncabezado, $conn);
            if (!$resultEncabezado) {
                throw new Exception('Error al insertar encabezado');
            }
            
            // 3. Insertar débitos en detalle
            foreach ($debitos as $debito) {
                $fechaDebito = convertirFecha($debito['fecha']);
                $fechaEfectiva = convertirFecha($debito['fecha_efectiva']);
                $valorDebito = floatval(str_replace('-', '', $debito['valor'])) * -1;
                
                $sqlDetalle = "INSERT INTO multicash_detalle 
                    (cuenta, consecutivo_multicash, num_linea, tipo_origen, tipo_registro, 
                     fecha, tipo_transaccion, valor, fecha_efectiva, nit_tercero, 
                     oficina, referencia, cuenta_tercero, usuario_registro, fecha_registro)
                    VALUES (
                        '$cuenta',
                        '$consecutivo',
                        " . intval($debito['num_linea']) . ",
                        'MULTICASH_DEBITO',
                        '" . my_mssql_escape_string($debito['tipo_registro']) . "',
                        '$fechaDebito',
                        '" . my_mssql_escape_string($debito['tipo_transaccion']) . "',
                        $valorDebito,
                        '$fechaEfectiva',
                        '" . my_mssql_escape_string($debito['nit_tercero']) . "',
                        '" . my_mssql_escape_string($debito['oficina']) . "',
                        '" . my_mssql_escape_string($debito['referencia']) . "',
                        '" . my_mssql_escape_string($debito['cuenta_tercero']) . "',
                        '" . my_mssql_escape_string($usuario) . "',
                        GETDATE()
                    )";
                
                $resultDetalle = mssql_query($sqlDetalle, $conn);
                if (!$resultDetalle) {
                    throw new Exception('Error al insertar débito');
                }
            }
            
            // 4. Insertar OpenPay seleccionados en detalle
            foreach ($openPaySeleccionados as $op) {
                $sqlDetalleOP = "INSERT INTO multicash_detalle 
                    (cuenta, consecutivo_multicash, tipo_origen, tipo_registro, tipo_transaccion, 
                     openpay_id, codigo_sap, organizacion, description, valor, 
                     fecha_hora_openpay, usuario_registro, fecha_registro)
                    VALUES (
                        '$cuenta',
                        '$consecutivo',
                        'OPENPAY',
                        '" . my_mssql_escape_string($encabezado['tipo_registro']) . "',
                        'D28',
                        " . intval($op['id']) . ",
                        '" . my_mssql_escape_string($op['codigo_sap']) . "',
                        '" . my_mssql_escape_string($op['organizacion']) . "',
                        '" . my_mssql_escape_string($op['description']) . "',
                        " . floatval($op['valor']) . ",
                        '" . my_mssql_escape_string($op['fecha_hora']) . "',
                        '" . my_mssql_escape_string($usuario) . "',
                        GETDATE()
                    )";
                
                $resultDetalleOP = mssql_query($sqlDetalleOP, $conn);
                if (!$resultDetalleOP) {
                    throw new Exception('Error al insertar OpenPay');
                }
            }
            
            // 5. Actualizar registros de t_log_openpay
            $openpayActualizados = 0;
            foreach ($openPaySeleccionados as $op) {
                $sqlUpdateOP = "UPDATE t_log_openpay 
                               SET cuenta = '$cuenta', multicash = '$consecutivo' 
                               WHERE id = " . intval($op['id']);
                
                $resultUpdateOP = mssql_query($sqlUpdateOP, $conn);
                if ($resultUpdateOP) {
                    $openpayActualizados++;
                }
            }
            
            // 6. Generar archivos de encabezado y detalle
            $archivoEncabezado = generarArchivoEncabezado($encabezado, $totalCreditos, $totalDebitos, $totalRegistros, $saldoFinal);
            $archivoDetalle = generarArchivoDetalle($debitos, $openPaySeleccionados, $encabezado);
            
            // Confirmar transacción
            mssql_query("COMMIT TRANSACTION", $conn);
            
            echo json_encode(array(
                'error' => false,
                'message' => 'Proceso completado exitosamente',
                'openpay_actualizados' => $openpayActualizados,
                'registros_guardados' => $totalRegistros,
                'archivo_encabezado' => $archivoEncabezado,
                'archivo_detalle' => $archivoDetalle
            ));
            
        } catch (Exception $e) {
            // Revertir transacción
            mssql_query("ROLLBACK TRANSACTION", $conn);
            throw $e;
        }
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Genera el contenido del archivo de encabezado
 */
function generarArchivoEncabezado($encabezado, $totalCreditos, $totalDebitos, $totalRegistros, $saldoFinal) {
    // Formato: 13;0612040527;5858;23.07.25;COP;121853264.00;10752.00-;2190651.00;124033163;01;;;;;;;;18
    
    $campos = array(
        $encabezado['tipo_registro'],
        $encabezado['cuenta'],
        $encabezado['consecutivo_multicash'],
        $encabezado['fecha'],
        $encabezado['moneda'],
        number_format($totalCreditos, 2, '.', ''),
        number_format($totalDebitos, 2, '.', '') . '-',
        $encabezado['total_cheques'],
        number_format($saldoFinal, 0, '.', ''),
        $encabezado['codigo_cuenta'],
        isset($encabezado['campo_10']) ? $encabezado['campo_10'] : '',
        isset($encabezado['campo_11']) ? $encabezado['campo_11'] : '',
        isset($encabezado['campo_12']) ? $encabezado['campo_12'] : '',
        isset($encabezado['campo_13']) ? $encabezado['campo_13'] : '',
        isset($encabezado['campo_14']) ? $encabezado['campo_14'] : '',
        isset($encabezado['campo_15']) ? $encabezado['campo_15'] : '',
        isset($encabezado['campo_16']) ? $encabezado['campo_16'] : '',
        $totalRegistros
    );
    
    return implode(';', $campos);
}

/**
 * Genera el contenido del archivo de detalle
 * SOLO INCLUYE TRANSACCIONES NEGATIVAS (DÉBITOS)
 */
function generarArchivoDetalle($debitos, $openPaySeleccionados, $encabezado) {
    $lineas = array();
    
    // SOLO Agregar débitos (transacciones negativas)
    foreach ($debitos as $debito) {
        $campos = array(
            $debito['tipo_registro'],
            $debito['cuenta'],
            $debito['consecutivo_multicash'],
            $debito['fecha'],
            isset($debito['campo_4']) ? $debito['campo_4'] : '',
            isset($debito['campo_5']) ? $debito['campo_5'] : '',
            $debito['tipo_transaccion'],
            isset($debito['campo_7']) ? $debito['campo_7'] : '',
            isset($debito['campo_8']) ? $debito['campo_8'] : '',
            isset($debito['campo_9']) ? $debito['campo_9'] : '',
            $debito['valor'],
            isset($debito['campo_11']) ? $debito['campo_11'] : '',
            isset($debito['campo_12']) ? $debito['campo_12'] : '',
            $debito['fecha_efectiva'],
            isset($debito['campo_14']) ? $debito['campo_14'] : '',
            isset($debito['campo_15']) ? $debito['campo_15'] : '',
            $debito['nit_tercero'],
            $debito['oficina'],
            isset($debito['campo_18']) ? $debito['campo_18'] : '',
            isset($debito['campo_19']) ? $debito['campo_19'] : '',
            $debito['referencia'],
            isset($debito['campo_21']) ? $debito['campo_21'] : '',
            $debito['cuenta_tercero'],
            '', '', '', '', '', '', '', '', '', '', '' // Campos 23-33 vacíos
        );
        
        $lineas[] = implode(';', $campos);
    }
    
    // NO SE AGREGAN TRANSACCIONES POSITIVAS (OpenPay eliminados)
    
    return implode("\n", $lineas);
}

/**
 * Verifica si ya existe un registro de Multicash procesado
 */
function verificarMulticashExistente() {
    try {
        if (!isset($_POST['cuenta']) || !isset($_POST['consecutivo'])) {
            throw new Exception('Faltan parámetros: cuenta y consecutivo');
        }
        
        $cuenta = my_mssql_escape_string($_POST['cuenta']);
        $consecutivo = my_mssql_escape_string($_POST['consecutivo']);
        
        $conn = conectar();
        
        $sql = "SELECT TOP 1 
                    fecha_procesamiento, 
                    usuario_procesamiento,
                    total_creditos,
                    total_debitos,
                    total_registros
                FROM multicash_encabezado 
                WHERE cuenta = '$cuenta' AND consecutivo_multicash = '$consecutivo'";
        
        $result = mssql_query($sql, $conn);
        
        if ($row = mssql_fetch_array($result)) {
            // Existe el registro
            echo json_encode(array(
                'error' => false,
                'existe' => true,
                'fecha_procesamiento' => $row['fecha_procesamiento'],
                'usuario_procesamiento' => $row['usuario_procesamiento'],
                'total_creditos' => $row['total_creditos'],
                'total_debitos' => $row['total_debitos'],
                'total_registros' => $row['total_registros']
            ));
        } else {
            // No existe
            echo json_encode(array(
                'error' => false,
                'existe' => false
            ));
        }
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Obtiene y genera archivos de un Multicash ya procesado
 */
function obtenerArchivosExistentes() {
    try {
        if (!isset($_POST['cuenta']) || !isset($_POST['consecutivo'])) {
            throw new Exception('Faltan parámetros: cuenta y consecutivo');
        }
        
        $cuenta = my_mssql_escape_string($_POST['cuenta']);
        $consecutivo = my_mssql_escape_string($_POST['consecutivo']);
        
        $conn = conectar();
        
        // 1. Obtener datos del encabezado
        $sqlEncabezado = "SELECT * FROM multicash_encabezado 
                         WHERE cuenta = '$cuenta' AND consecutivo_multicash = '$consecutivo'";
        $resultEncabezado = mssql_query($sqlEncabezado, $conn);
        $encabezado = mssql_fetch_array($resultEncabezado);
        
        if (!$encabezado) {
            throw new Exception('No se encontró el registro de encabezado');
        }
        
        // 2. Obtener datos del detalle
        $sqlDetalle = "SELECT * FROM multicash_detalle 
                      WHERE cuenta = '$cuenta' AND consecutivo_multicash = '$consecutivo'
                      ORDER BY tipo_origen, num_linea, openpay_id";
        $resultDetalle = mssql_query($sqlDetalle, $conn);
        
        $debitos = array();
        $openpay = array();
        
        while ($row = mssql_fetch_array($resultDetalle)) {
            if ($row['tipo_origen'] == 'MULTICASH_DEBITO') {
                $debitos[] = $row;
            } else if ($row['tipo_origen'] == 'OPENPAY') {
                $openpay[] = $row;
            }
        }
        
        // 3. Generar archivo de encabezado
        $archivoEncabezado = generarArchivoEncabezadoDesdeDB($encabezado);
        
        // 4. Generar archivo de detalle
        $archivoDetalle = generarArchivoDetalleDesdeDB($debitos, $openpay, $encabezado);
        
        echo json_encode(array(
            'error' => false,
            'archivo_encabezado' => $archivoEncabezado,
            'archivo_detalle' => $archivoDetalle
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Genera archivo de encabezado desde datos de BD
 */
function generarArchivoEncabezadoDesdeDB($encabezado) {
    // Convertir fecha al formato d.m.y si está en formato Y-m-d
    $fecha = $encabezado['fecha'];
    if (strpos($fecha, '-') !== false && strlen($fecha) == 10) {
        // Formato Y-m-d (2025-10-12), convertir a d.m.y
        $fecha = date('d.m.y', strtotime($fecha));
    }
    
    $campos = array(
        $encabezado['tipo_registro'],
        $encabezado['cuenta'],
        $encabezado['consecutivo_multicash'],
        $fecha,
        $encabezado['moneda'],
        number_format(floatval($encabezado['total_creditos']), 2, '.', ''),
        number_format(floatval($encabezado['total_debitos']), 2, '.', '') . '-',
        number_format(floatval($encabezado['total_cheques']), 0, '', ''),
        number_format(floatval($encabezado['saldo_final']), 0, '', ''),
        $encabezado['codigo_cuenta'],
        '', '', '', '', '', '', '',
        $encabezado['total_registros']
    );
    
    return implode(';', $campos);
}

/**
 * Genera archivo de detalle desde datos de BD
 * SOLO INCLUYE TRANSACCIONES NEGATIVAS (DÉBITOS)
 */
function generarArchivoDetalleDesdeDB($debitos, $openpay, $encabezado) {
    $lineas = array();
    
    // SOLO Agregar débitos (transacciones negativas)
    foreach ($debitos as $debito) {
        // Convertir fechas al formato d.m.y si están en formato Y-m-d
        $fecha = $debito['fecha'];
        if (strpos($fecha, '-') !== false && strlen($fecha) == 10) {
            $fecha = date('d.m.y', strtotime($fecha));
        }
        
        $fechaEfectiva = $debito['fecha_efectiva'];
        if (strpos($fechaEfectiva, '-') !== false && strlen($fechaEfectiva) == 10) {
            $fechaEfectiva = date('d.m.y', strtotime($fechaEfectiva));
        }
        
        $campos = array(
            $debito['tipo_registro'],
            $debito['cuenta'],
            $debito['consecutivo_multicash'],
            $fecha,
            '', '',
            $debito['tipo_transaccion'],
            '', '', '/',
            number_format(abs(floatval($debito['valor'])), 2, '.', '') . '-',
            '', '',
            $fechaEfectiva,
            '', '',
            $debito['nit_tercero'],
            $debito['oficina'],
            '/', '',
            $debito['referencia'],
            '/',
            $debito['cuenta_tercero'],
            '', '', '', '', '', '', '', '', '', '', ''
        );
        
        $lineas[] = implode(';', $campos);
    }
    
    // NO SE AGREGAN TRANSACCIONES POSITIVAS (OpenPay eliminados)
    
    return implode("\n", $lineas);
}

/**
 * Obtiene el detalle de débitos y créditos de un Multicash procesado
 */
function obtenerDetalleMulticash() {
    try {
        if (!isset($_POST['cuenta']) || !isset($_POST['consecutivo'])) {
            throw new Exception('Faltan parámetros: cuenta y consecutivo');
        }
        
        $cuenta = my_mssql_escape_string($_POST['cuenta']);
        $consecutivo = my_mssql_escape_string($_POST['consecutivo']);
        
        $conn = conectar();
        
        // Obtener débitos
        $sqlDebitos = "SELECT * FROM multicash_detalle 
                      WHERE cuenta = '$cuenta' 
                      AND consecutivo_multicash = '$consecutivo'
                      AND tipo_origen = 'MULTICASH_DEBITO'
                      ORDER BY num_linea";
        $resultDebitos = mssql_query($sqlDebitos, $conn);
        
        $debitos = array();
        while ($row = mssql_fetch_array($resultDebitos)) {
            $debitos[] = array(
                'num_linea' => $row['num_linea'],
                'tipo_registro' => $row['tipo_registro'],
                'tipo_transaccion' => $row['tipo_transaccion'],
                'fecha' => $row['fecha'],
                'fecha_efectiva' => $row['fecha_efectiva'],
                'valor' => $row['valor'],
                'nit_tercero' => $row['nit_tercero'],
                'oficina' => $row['oficina'],
                'referencia' => $row['referencia'],
                'cuenta_tercero' => $row['cuenta_tercero']
            );
        }
        
        // Obtener créditos (OpenPay)
        $sqlCreditos = "SELECT * FROM multicash_detalle 
                       WHERE cuenta = '$cuenta' 
                       AND consecutivo_multicash = '$consecutivo'
                       AND tipo_origen = 'OPENPAY'
                       ORDER BY openpay_id";
        $resultCreditos = mssql_query($sqlCreditos, $conn);
        
        $creditos = array();
        while ($row = mssql_fetch_array($resultCreditos)) {
            $creditos[] = array(
                'openpay_id' => $row['openpay_id'],
                'codigo_sap' => $row['codigo_sap'],
                'organizacion' => $row['organizacion'],
                'description' => $row['description'],
                'valor' => $row['valor'],
                'fecha_hora_openpay' => $row['fecha_hora_openpay']
            );
        }
        
        echo json_encode(array(
            'error' => false,
            'debitos' => $debitos,
            'creditos' => $creditos
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

// ============================================
// FUNCIONES PARA GESTIÓN DE CUENTAS BANCO
// ============================================

/**
 * Lista todas las cuentas banco
 */
function listarCuentasBanco() {
    try {
        $conn = conectar();
        
        $sql = "SELECT ID, CUENTA, ORGANIZACION, ESTADO 
                FROM T_CUENTA_BANCO_OPENPAY 
                ORDER BY ORGANIZACION, CUENTA";
        
        $resultado = GenerarArray($sql, "");
        
        if ($resultado === false || $resultado === null) {
            $resultado = array();
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $resultado,
            'total' => count($resultado)
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Lista las cuentas banco activas filtradas por organización
 */
function listarCuentasPorOrganizacion() {
    try {
        if (!isset($_POST['organizacion'])) {
            throw new Exception('Falta el parámetro organización');
        }
        
        $organizacion = my_mssql_escape_string($_POST['organizacion']);
        
        $conn = conectar();
        
        $sql = "SELECT ID, CUENTA, ORGANIZACION, ESTADO 
                FROM T_CUENTA_BANCO_OPENPAY 
                WHERE ORGANIZACION = '$organizacion' 
                AND ESTADO = 0
                ORDER BY CUENTA";
        
        $resultado = GenerarArray($sql, "");
        
        if ($resultado === false || $resultado === null) {
            $resultado = array();
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $resultado,
            'total' => count($resultado)
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Crea una nueva cuenta banco
 */
function crearCuentaBanco() {
    try {
        if (!isset($_POST['cuenta']) || !isset($_POST['organizacion'])) {
            throw new Exception('Faltan parámetros requeridos');
        }
        
        $cuenta = my_mssql_escape_string(trim($_POST['cuenta']));
        $organizacion = my_mssql_escape_string(trim($_POST['organizacion']));
        
        if (empty($cuenta)) {
            throw new Exception('El número de cuenta es requerido');
        }
        
        if (empty($organizacion)) {
            throw new Exception('La organización es requerida');
        }
        
        $conn = conectar();
        
        // Verificar si la cuenta ya existe
        $sqlVerificar = "SELECT COUNT(*) as total FROM T_CUENTA_BANCO_OPENPAY 
                        WHERE CUENTA = '$cuenta' AND ORGANIZACION = '$organizacion'";
        $resultVerificar = mssql_query($sqlVerificar, $conn);
        $rowVerificar = mssql_fetch_array($resultVerificar);
        
        if ($rowVerificar['total'] > 0) {
            throw new Exception('Ya existe una cuenta con ese número y organización');
        }
        
        // Insertar nueva cuenta
        $sql = "INSERT INTO T_CUENTA_BANCO_OPENPAY (CUENTA, ORGANIZACION, ESTADO) 
                VALUES ('$cuenta', '$organizacion', 0)";
        
        $result = mssql_query($sql, $conn);
        
        if (!$result) {
            throw new Exception('Error al crear la cuenta');
        }
        
        echo json_encode(array(
            'error' => false,
            'message' => 'Cuenta creada exitosamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Actualiza una cuenta banco existente
 */
function actualizarCuentaBanco() {
    try {
        if (!isset($_POST['id']) || !isset($_POST['cuenta']) || !isset($_POST['organizacion'])) {
            throw new Exception('Faltan parámetros requeridos');
        }
        
        $id = intval($_POST['id']);
        $cuenta = my_mssql_escape_string(trim($_POST['cuenta']));
        $organizacion = my_mssql_escape_string(trim($_POST['organizacion']));
        
        if (empty($cuenta)) {
            throw new Exception('El número de cuenta es requerido');
        }
        
        if (empty($organizacion)) {
            throw new Exception('La organización es requerida');
        }
        
        $conn = conectar();
        
        // Verificar si existe otra cuenta con el mismo número y organización
        $sqlVerificar = "SELECT COUNT(*) as total FROM T_CUENTA_BANCO_OPENPAY 
                        WHERE CUENTA = '$cuenta' 
                        AND ORGANIZACION = '$organizacion' 
                        AND ID != $id";
        $resultVerificar = mssql_query($sqlVerificar, $conn);
        $rowVerificar = mssql_fetch_array($resultVerificar);
        
        if ($rowVerificar['total'] > 0) {
            throw new Exception('Ya existe otra cuenta con ese número y organización');
        }
        
        // Actualizar cuenta
        $sql = "UPDATE T_CUENTA_BANCO_OPENPAY 
                SET CUENTA = '$cuenta', 
                    ORGANIZACION = '$organizacion' 
                WHERE ID = $id";
        
        $result = mssql_query($sql, $conn);
        
        if (!$result) {
            throw new Exception('Error al actualizar la cuenta');
        }
        
        echo json_encode(array(
            'error' => false,
            'message' => 'Cuenta actualizada exitosamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Cambia el estado de una cuenta (activar/desactivar)
 */
function cambiarEstadoCuenta() {
    try {
        if (!isset($_POST['id']) || !isset($_POST['estado'])) {
            throw new Exception('Faltan parámetros requeridos');
        }
        
        $id = intval($_POST['id']);
        $estado = intval($_POST['estado']);
        
        $conn = conectar();
        
        $sql = "UPDATE T_CUENTA_BANCO_OPENPAY 
                SET ESTADO = $estado 
                WHERE ID = $id";
        
        $result = mssql_query($sql, $conn);
        
        if (!$result) {
            throw new Exception('Error al cambiar el estado de la cuenta');
        }
        
        $textoEstado = $estado == 0 ? 'activada' : 'desactivada';
        
        echo json_encode(array(
            'error' => false,
            'message' => "Cuenta $textoEstado exitosamente"
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Genera archivos de encabezado y detalle desde transacciones OpenPay
 */
function generarArchivoCreditosOpenPay() {
    try {
        error_log("=== Inicio generarArchivoCreditosOpenPay ===");
        
        if (!isset($_POST['cuenta']) || !isset($_POST['organizacion']) || !isset($_POST['transacciones'])) {
            throw new Exception('Faltan parámetros requeridos');
        }
        
        $cuenta = my_mssql_escape_string($_POST['cuenta']);
        $organizacion = my_mssql_escape_string($_POST['organizacion']);
        $transacciones = json_decode($_POST['transacciones'], true);
        
        error_log("Cuenta: $cuenta, Organizacion: $organizacion");
        error_log("Transacciones recibidas: " . count($transacciones));
        
        if (empty($transacciones)) {
            throw new Exception('No hay transacciones seleccionadas');
        }
        
        $conn = conectar();
        
        // Insertar en T_CONSECUTIVO_CREDITO_OPENPAY para obtener el consecutivo
        $sqlInsertConsecutivo = "INSERT INTO T_CONSECUTIVO_CREDITO_OPENPAY (Cuenta, Fecha_Creacion) 
                                 VALUES ('$cuenta', GETDATE())";
        $resultInsert = mssql_query($sqlInsertConsecutivo, $conn);
        
        if (!$resultInsert) {
            throw new Exception('Error al generar consecutivo');
        }
        
        // Obtener el ID generado
        $sqlGetId = "SELECT TOP 1 Id FROM T_CONSECUTIVO_CREDITO_OPENPAY 
                     WHERE Cuenta = '$cuenta'
                     ORDER BY Id DESC";
        $resultId = mssql_query($sqlGetId, $conn);
        $rowId = mssql_fetch_array($resultId);
        
        $consecutivoId = $rowId['Id'];
        
        // Generar consecutivo con formato: {organizacion}{numero_8_digitos}
        // Ejemplo: 1000 -> 100000000001, 2000 -> 200000000001
        $consecutivoCodigo = $organizacion . str_pad($consecutivoId, 8, '0', STR_PAD_LEFT);
        
        error_log("Consecutivo generado: $consecutivoCodigo (ID: $consecutivoId, Org: $organizacion)");
        
        // Calcular totales
        $totalCreditos = 0;
        foreach ($transacciones as $trans) {
            $totalCreditos += floatval($trans['valor']);
        }
        
        $fecha = date('d.m.y');
        $totalRegistros = count($transacciones);
        
        // Generar contenido del encabezado
        $contenidoEncabezado = implode(';', array(
            '13',                           // tipo_registro
            $cuenta,                        // cuenta
            $consecutivoCodigo,             // consecutivo_multicash (OPENPAY + Id)
            $fecha,                         // fecha
            'COP',                          // moneda
            number_format($totalCreditos, 2, '.', ''),  // total_creditos
            '0.00-',                        // total_debitos
            '0',                            // diferencia
            number_format($totalCreditos, 0, '', ''),   // saldo
            '01',                           // codigo_cuenta
            '', '', '', '', '', '', '',
            $totalRegistros                 // total_registros
        ));
        
        // Generar contenido del detalle
        $lineasDetalle = array();
        foreach ($transacciones as $trans) {
            $linea = implode(';', array(
                '13',                       // tipo_registro
                $cuenta,                    // cuenta
                $consecutivoCodigo,         // consecutivo_multicash
                $fecha,                     // fecha
                '', '',
                'D28',                      // tipo_transaccion
                '', '', '/',
                number_format(floatval($trans['valor']), 2, '.', ''),  // valor
                '', '',
                $fecha,                     // fecha_efectiva
                '', '',
                $trans['codigo_sap'],       // nit_tercero
                '02',                       // oficina
                '/',
                $trans['description'],      // referencia
                $trans['id'],               // openpay_id
                '/',
                $trans['codigo_sap'],       // cuenta_tercero
                '', '', '', '', '', '', '', '', '', '', ''
            ));
            $lineasDetalle[] = $linea;
        }
        
        $contenidoDetalle = implode("\n", $lineasDetalle);
        
        // Insertar encabezado en multicash_encabezado (misma estructura que débitos)
        $saldoFinal = $totalCreditos; // Solo créditos, sin débitos
        
        // Usar el mismo formato de fecha que en los archivos (d.m.y)
        $fechaParaBD = $fecha; // Ya está en formato d.m.y (10.12.24)
        
        $sqlInsertEncabezado = "INSERT INTO multicash_encabezado 
            (tipo_registro, cuenta, consecutivo_multicash, fecha, moneda, 
             total_creditos, total_debitos, total_cheques, saldo_final, 
             codigo_cuenta, total_registros, organizacion, usuario_procesamiento, fecha_procesamiento)
            VALUES (
                '13',
                '$cuenta',
                '$consecutivoCodigo',
                '$fechaParaBD',
                'COP',
                $totalCreditos,
                0,
                0,
                $saldoFinal,
                '01',
                $totalRegistros,
                '$organizacion',
                'OPENPAY_AUTO',
                GETDATE()
            )";
        
        error_log("SQL Encabezado: $sqlInsertEncabezado");
        $resultEncabezado = mssql_query($sqlInsertEncabezado, $conn);
        
        if (!$resultEncabezado) {
            throw new Exception('Error al insertar encabezado en multicash_encabezado');
        }
        
        // Insertar detalle en multicash_detalle (misma estructura que débitos)
        $numLinea = 1;
        foreach ($transacciones as $trans) {
            $openpayId = intval($trans['id']);
            $codigoSap = my_mssql_escape_string($trans['codigo_sap']);
            $descripcion = my_mssql_escape_string($trans['description']);
            $valor = floatval($trans['valor']);
            $fechaHoraOpenpay = isset($trans['fecha_hora']) ? my_mssql_escape_string($trans['fecha_hora']) : '';
            
            // Usar el mismo formato de fecha que en los archivos (d.m.y)
            $fechaRegistro = $fecha; // Por defecto la fecha actual en formato d.m.y
            if (!empty($fechaHoraOpenpay)) {
                // Si tiene formato datetime, convertir a d.m.y para mantener consistencia
                $fechaRegistro = date('d.m.y', strtotime($fechaHoraOpenpay));
            }
            
            // Insertar en multicash_detalle (misma estructura que en procesarMulticash)
            $sqlInsertDetalle = "INSERT INTO multicash_detalle 
                (cuenta, consecutivo_multicash, num_linea, tipo_origen, tipo_registro, 
                 fecha, tipo_transaccion, openpay_id, codigo_sap, organizacion, 
                 description, valor, fecha_hora_openpay, usuario_registro, fecha_registro)
                VALUES (
                    '$cuenta',
                    '$consecutivoCodigo',
                    $numLinea,
                    'OPENPAY',
                    '13',
                    '$fechaRegistro',
                    'D28',
                    $openpayId,
                    '$codigoSap',
                    '$organizacion',
                    '$descripcion',
                    $valor,
                    '$fechaHoraOpenpay',
                    'OPENPAY_AUTO',
                    GETDATE()
                )";
            
            $resultDetalle = mssql_query($sqlInsertDetalle, $conn);
            
            if (!$resultDetalle) {
                error_log("Error al insertar detalle para OpenPay ID: $openpayId");
                throw new Exception("Error al insertar detalle para transacción OpenPay ID: $openpayId");
            }
            
            // Actualizar transacción OpenPay como procesada en t_log_openpay
            $sqlUpdateOpenPay = "UPDATE t_log_openpay 
                                SET multicash = '$consecutivoCodigo',
                                    cuenta = '$cuenta'
                                WHERE id = $openpayId";
            $resultUpdate = mssql_query($sqlUpdateOpenPay, $conn);
            
            if (!$resultUpdate) {
                error_log("Error al actualizar t_log_openpay ID: $openpayId");
            }
            
            $numLinea++;
        }
        
        error_log("Archivos generados exitosamente. Consecutivo: $consecutivoCodigo");
        
        echo json_encode(array(
            'error' => false,
            'message' => 'Archivos generados exitosamente',
            'consecutivo' => $consecutivoCodigo,
            'contenido_encabezado' => $contenidoEncabezado,
            'contenido_detalle' => $contenidoDetalle,
            'total_transacciones' => $totalRegistros,
            'total_creditos' => $totalCreditos
        ));
        
    } catch (Exception $e) {
        error_log("ERROR en generarArchivoCreditosOpenPay: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Lista el historial de archivos Multicash procesados
 * Filtra por organización y rango de fechas
 */
function listarHistorialMulticash() {
    try {
        session_start();
        
        // Obtener filtros
        $organizacion = isset($_POST['organizacion']) ? my_mssql_escape_string($_POST['organizacion']) : '';
        $fechaInicio = isset($_POST['fecha_inicio']) ? my_mssql_escape_string($_POST['fecha_inicio']) : '';
        $fechaFin = isset($_POST['fecha_fin']) ? my_mssql_escape_string($_POST['fecha_fin']) : '';
        
        // Obtener rol y organización del usuario
        $rolId = isset($_SESSION["ses_RolesId"]) ? $_SESSION["ses_RolesId"] : 0;
        $organizacionUsuario = isset($_SESSION["ses_NumOrg"]) ? $_SESSION["ses_NumOrg"] : '';
        
        $conn = conectar();
        
        // Construir query con filtros
        $sql = "SELECT 
                    consecutivo_multicash,
                    cuenta,
                    organizacion,
                    fecha,
                    total_creditos,
                    total_debitos,
                    saldo_final,
                    total_registros,
                    usuario_procesamiento,
                    FORMAT(fecha_procesamiento, 'yyyy-MM-dd HH:mm:ss') AS fecha_procesamiento
                FROM multicash_encabezado
                WHERE 1=1";
        
        // Si el rol no es 1 (admin), solo mostrar su organización
        if ($rolId != 1 && !empty($organizacionUsuario)) {
            $sql .= " AND organizacion = '$organizacionUsuario'";
        } elseif (!empty($organizacion)) {
            // Si es admin y seleccionó una organización específica
            $sql .= " AND organizacion = '$organizacion'";
        }
        
        // Filtro por rango de fechas
        if (!empty($fechaInicio)) {
            $sql .= " AND CAST(fecha_procesamiento AS DATE) >= '$fechaInicio'";
        }
        
        if (!empty($fechaFin)) {
            $sql .= " AND CAST(fecha_procesamiento AS DATE) <= '$fechaFin'";
        }
        
        $sql .= " ORDER BY fecha_procesamiento DESC";
        
        error_log("SQL Historial: $sql");
        
        // Ejecutar consulta
        $resultado = GenerarArray($sql, "");
        
        if ($resultado === false || $resultado === null) {
            $resultado = array();
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $resultado,
            'total' => count($resultado),
            'message' => 'Historial cargado correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Obtiene el detalle de un archivo Multicash del historial
 */
function obtenerDetalleHistorial() {
    try {
        $consecutivo = isset($_POST['consecutivo']) ? my_mssql_escape_string($_POST['consecutivo']) : '';
        $cuenta = isset($_POST['cuenta']) ? my_mssql_escape_string($_POST['cuenta']) : '';
        
        if (empty($consecutivo) || empty($cuenta)) {
            throw new Exception('Faltan parámetros requeridos');
        }
        
        $conn = conectar();
        
        $sql = "SELECT 
                    num_linea,
                    tipo_origen,
                    tipo_registro,
                    fecha,
                    tipo_transaccion,
                    codigo_sap,
                    organizacion,
                    description,
                    valor,
                    fecha_hora_openpay
                FROM multicash_detalle
                WHERE cuenta = '$cuenta'
                AND consecutivo_multicash = '$consecutivo'
                ORDER BY num_linea ASC";
        
        error_log("SQL Detalle Historial: $sql");
        
        $resultado = GenerarArray($sql, "");
        
        if ($resultado === false || $resultado === null) {
            $resultado = array();
        }
        
        echo json_encode(array(
            'error' => false,
            'data' => $resultado,
            'total' => count($resultado),
            'message' => 'Detalle cargado correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}

/**
 * Genera los archivos de encabezado y detalle desde el historial
 */
function generarArchivosHistorial() {
    try {
        $consecutivo = isset($_POST['consecutivo']) ? my_mssql_escape_string($_POST['consecutivo']) : '';
        $cuenta = isset($_POST['cuenta']) ? my_mssql_escape_string($_POST['cuenta']) : '';
        
        if (empty($consecutivo) || empty($cuenta)) {
            throw new Exception('Faltan parámetros requeridos');
        }
        
        $conn = conectar();
        
        // Obtener encabezado
        $sqlEncabezado = "SELECT * FROM multicash_encabezado 
                         WHERE cuenta = '$cuenta' 
                         AND consecutivo_multicash = '$consecutivo'";
        
        $encabezado = GenerarArray($sqlEncabezado, "");
        
        if (empty($encabezado)) {
            throw new Exception('No se encontró el encabezado');
        }
        
        $enc = $encabezado[0];
        
        // Generar contenido de encabezado
        // Convertir fecha al formato d.m.y si está en formato Y-m-d
        $fechaEnc = $enc['fecha'];
        if (strpos($fechaEnc, '-') !== false && strlen($fechaEnc) == 10) {
            $fechaEnc = date('d.m.y', strtotime($fechaEnc));
        }
        
        $contenidoEncabezado = $enc['tipo_registro'] . ';' .
                              $enc['cuenta'] . ';' .
                              $enc['consecutivo_multicash'] . ';' .
                              $fechaEnc . ';' .
                              $enc['moneda'] . ';' .
                              number_format($enc['total_creditos'], 2, '.', '') . ';' .
                              number_format($enc['total_debitos'], 2, '.', '') . '-;' .
                              $enc['total_cheques'] . ';' .
                              number_format($enc['saldo_final'], 2, '.', '') . ';' .
                              $enc['codigo_cuenta'] . ';;;;;;;;' .
                              $enc['total_registros'];
        
        // Obtener detalle
        $sqlDetalle = "SELECT * FROM multicash_detalle 
                      WHERE cuenta = '$cuenta' 
                      AND consecutivo_multicash = '$consecutivo'
                      ORDER BY num_linea ASC";
        
        $detalle = GenerarArray($sqlDetalle, "");
        
        if (empty($detalle)) {
            throw new Exception('No se encontró el detalle');
        }
        
        // Generar contenido de detalle
        $lineasDetalle = array();
        foreach ($detalle as $det) {
            // Convertir fecha al formato d.m.y si está en formato Y-m-d
            $fechaDet = $det['fecha'];
            if (strpos($fechaDet, '-') !== false && strlen($fechaDet) == 10) {
                $fechaDet = date('d.m.y', strtotime($fechaDet));
            }
            
            $linea = $det['tipo_registro'] . ';' .
                    $det['cuenta'] . ';' .
                    $det['consecutivo_multicash'] . ';' .
                    $fechaDet . ';' .
                    ';;' .
                    $det['tipo_transaccion'] . ';' .
                    ';;/;' .
                    number_format($det['valor'], 2, '.', '') . ';' .
                    ';;' .
                    $fechaDet . ';' .
                    ';;' .
                    $det['codigo_sap'] . ';' .
                    '02;/;' .
                    'ORG:' . $det['organizacion'] . '-SAP:' . $det['codigo_sap'] . ';' .
                    '213;/;' .
                    $det['codigo_sap'] . ';;;;;;;;;;';
            
            $lineasDetalle[] = $linea;
        }
        
        $contenidoDetalle = implode("\n", $lineasDetalle);
        
        echo json_encode(array(
            'error' => false,
            'contenido_encabezado' => $contenidoEncabezado,
            'contenido_detalle' => $contenidoDetalle,
            'message' => 'Archivos generados correctamente'
        ));
        
    } catch (Exception $e) {
        echo json_encode(array(
            'error' => true,
            'message' => $e->getMessage()
        ));
    }
}
?>
