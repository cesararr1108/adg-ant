<?php 
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

include('funciones.php');
session_start();
conectar();

// Configuración: true = usar HANA QAS, false = usar HANA PRD
define('USE_QAS', false);

function getHanaConnection() {
    return USE_QAS ? conectarHanaQas() : conectarHanaSap(); 
}

function getHanaArray($sql, $format = 1) {
    return USE_QAS ? generarArrayHanaQas($sql, $format) : generarArrayHana($sql, $format);
}

// Función para escribir en el log (DESHABILITADA)
function escribirLog($mensaje) {
    return; // Log deshabilitado
    /*
    $archivo_log = __DIR__ . '/presupuesto.log';
    $fecha = date('Y-m-d H:i:s');
    $linea = "[{$fecha}] {$mensaje}\n";
    file_put_contents($archivo_log, $linea, FILE_APPEND);
    */
}

switch($_POST['op']){
    case "ConsultarPresupuesto":{
        try {
            escribirLog("=== INICIO ConsultarPresupuesto ===");
            
            $organizacion = $_POST['organizacion'];
            $anio = $_POST['anio'];
            $periodo_inicial = $_POST['periodo_inicial'];
            $periodo_final = $_POST['periodo_final'];
            $centro = isset($_POST['centro']) ? $_POST['centro'] : '';
            $oficina = isset($_POST['oficina']) ? $_POST['oficina'] : '0';
            $cuenta = isset($_POST['cuenta']) ? $_POST['cuenta'] : 'todas';
            
            escribirLog("Parametros recibidos - Org: {$organizacion}, Año: {$anio}, Periodo: {$periodo_inicial}-{$periodo_final}, Centro: {$centro}, Oficina: {$oficina}, Cuenta: {$cuenta}");
            
            // Validar que todos los campos estén presentes (permitir 0 para organización)
            if(!isset($_POST['organizacion']) || $organizacion === '' || empty($anio) || empty($periodo_inicial) || empty($periodo_final)){
                escribirLog("ERROR: Faltan filtros requeridos");
                echo json_encode(array('success' => false, 'error' => 'Todos los filtros son requeridos'));
                break;
            }
            
            // Validar periodos
            if($periodo_inicial > $periodo_final || $periodo_inicial < 1 || $periodo_inicial > 12 || $periodo_final < 1 || $periodo_final > 12){
                escribirLog("ERROR: Periodos no válidos - Inicial: {$periodo_inicial}, Final: {$periodo_final}");
                echo json_encode(array('success' => false, 'error' => 'Los periodos no son válidos'));
                break;
            }
            
            // Determinar la organización para el filtro
            if($organizacion == '0') {
                $org_texto = 'Todos';
                $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) IN ('1','2')";
            } else {
                $org_texto = ($organizacion == '1') ? '1000' : '2000';
                $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '$organizacion'";
            }
            
            // Agregar filtro de cuenta si se especificó
            $filtro_cuenta = "";
            if(!empty($cuenta) && $cuenta != 'todas') {
                $cuenta_escaped = str_replace("'", "''", $cuenta);
                $filtro_cuenta = " AND COSP.KSTAR = '{$cuenta_escaped}'";
                escribirLog("Filtro cuenta: {$filtro_cuenta}");
            }
            
            // Agregar filtro de centro si se especificó
            $filtro_centro = "";
            if(!empty($centro) && $centro != 'todos') {
                $centro_escaped = str_replace("'", "''", $centro);
                $filtro_centro = " AND SUBSTR(COSP.OBJNR, 7, 5) = '{$centro_escaped}'";
                escribirLog("Filtro centro: {$filtro_centro}");
            }
            // Si no hay centro específico pero hay oficina, filtrar por centros de esa oficina
            elseif(!empty($oficina) && $oficina != '0') {
                $centroscostos = "";
                
                if($oficina == '1100') {
                    $centroscostos = "'1V002','1V006','1V007','1V008','1A009','1A010','1A018','1A016','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'";
                }
                elseif($oficina == '1200') {
                    $centroscostos = "'1V003','1V009','1V010','1V011','1V024','1V025','1V026','1V033','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'";
                }
                elseif($oficina == '2100') {
                    $centroscostos = "'2A013','2V007','2V008','2V009','2A009','2A010','2A005','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'";
                }
                elseif($oficina == '2200') {
                    $centroscostos = "'2V016','2V010','2V011','2V012','2V013','2V020','2V018','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'";
                }
                elseif($oficina == '2300') {
                    $centroscostos = "'2CA02','2CA18','2CA16','2CA14','2CA15','2CA09','2CA10','2CA06','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'";
                }
                elseif($oficina == '2400') {
                    $centroscostos = "'2V032','2V046','2V037','2V031','2V039','2V033','2V040','2V038','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'";
                }
                
                if(!empty($centroscostos)) {
                    $filtro_centro = " AND SUBSTR(COSP.OBJNR, 7, 5) IN ({$centroscostos})";
                    escribirLog("Filtro oficina {$oficina}: {$filtro_centro}");
                }
            }
            
            escribirLog("Filtro organización: {$filtro_org}");
            escribirLog("Filtro centro: " . ($filtro_centro ? $filtro_centro : "SIN FILTRO (todos)"));
            escribirLog("Filtro cuenta: " . ($filtro_cuenta ? $filtro_cuenta : "SIN FILTRO (todas)"));
            
            // Aquí va tu consulta SQL real
            // Ejemplo de consulta (ajustar según tu estructura de base de datos):
            
            $sql = "SELECT
                    SUBSTR(COSP.OBJNR, 7, 5) AS CENTRO, 
                    COSP.GJAHR AS ANIO,
                    COSP.KSTAR AS CUENTA,  
                    CSKU.KTEXT AS DESCRIPCION,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG001) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG001) ELSE 0 END) AS MES1,
                     
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG002) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG002) ELSE 0 END) AS MES2,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG003) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG003) ELSE 0 END) AS MES3,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG004) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG004) ELSE 0 END) AS MES4,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG005) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG005) ELSE 0 END) AS MES5,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG006) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG006) ELSE 0 END) AS MES6,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG007) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG007) ELSE 0 END) AS MES7,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG008) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG008) ELSE 0 END) AS MES8,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG009) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG009) ELSE 0 END) AS MES9,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG010) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG010) ELSE 0 END) AS MES10,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG011) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG011) ELSE 0 END) AS MES11,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG012) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG012) ELSE 0 END) AS MES12,
                   
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG001) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG001) ELSE 0 END) AS PMES1,

                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG002) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG002) ELSE 0 END) AS PMES2,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG003) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG003) ELSE 0 END) AS PMES3,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG004) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG004) ELSE 0 END) AS PMES4,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG005) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG005) ELSE 0 END) AS PMES5,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG006) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG006) ELSE 0 END) AS PMES6,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG007) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG007) ELSE 0 END) AS PMES7,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG008) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG008) ELSE 0 END) AS PMES8,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG009) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG009) ELSE 0 END) AS PMES9,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG010) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG010) ELSE 0 END) AS PMES10,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG011) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG011) ELSE 0 END) AS PMES11,
                    
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG012) ELSE 0 END) -
                    SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG012) ELSE 0 END) AS PMES12 

                    
                    FROM COSP
                    INNER JOIN CSKU ON CSKU.KSTAR = COSP.KSTAR 
                        AND CSKU.MANDT = '400' 
                        AND CSKU.SPRAS = 'S' 
                        AND CSKU.KTOPL = 'PUC'
                    WHERE
                    COSP.MANDT = '400' AND
                    COSP.GJAHR = '$anio' AND
                    COSP.LEDNR = '00' AND
                    $filtro_org AND
                    COSP.PERBL = '016' AND 
                    COSP.VERSN = '000' AND
                    SUBSTR(COSP.KSTAR, 1, 1) = '5'
                    $filtro_centro 
                    $filtro_cuenta 
                    GROUP BY
                    SUBSTR(COSP.OBJNR, 7, 5),
                    COSP.GJAHR,
                    COSP.KSTAR,
                    COSP.VERSN,
                    CSKU.KTEXT";
            
            escribirLog("Ejecutando consulta SAP HANA...");
            escribirLog("SQL Query: " . substr($sql, 0, 500) . "...");
            $registros = getHanaArray($sql);
            escribirLog("Registros obtenidos de SAP HANA: " . count($registros));
            
            // Crear tabla temporal en SQL Server
            escribirLog("Creando tabla temporal #CospTemporal...");
            $createTable = "CREATE TABLE #CospTemporal (
            CENTRO VARCHAR(10),
            ANIO CHAR(4),
            CUENTA VARCHAR(20),
            DESCRIPCION VARCHAR(100),
            MES1 DECIMAL(18,2),
            MES2 DECIMAL(18,2),
            MES3 DECIMAL(18,2),
            MES4 DECIMAL(18,2),
            MES5 DECIMAL(18,2),
            MES6 DECIMAL(18,2),
            MES7 DECIMAL(18,2),
            MES8 DECIMAL(18,2),
            MES9 DECIMAL(18,2),
            MES10 DECIMAL(18,2),
            MES11 DECIMAL(18,2),
            MES12 DECIMAL(18,2),
            PMES1 DECIMAL(18,2),
            PMES2 DECIMAL(18,2),
            PMES3 DECIMAL(18,2),
            PMES4 DECIMAL(18,2),
            PMES5 DECIMAL(18,2),
            PMES6 DECIMAL(18,2),
            PMES7 DECIMAL(18,2),
            PMES8 DECIMAL(18,2),
            PMES9 DECIMAL(18,2),
            PMES10 DECIMAL(18,2),
            PMES11 DECIMAL(18,2),
            PMES12 DECIMAL(18,2))";
            
            $res = mssql_query($createTable);
            
            if(!$res){
                escribirLog("ERROR: No se pudo crear la tabla temporal");
                throw new Exception("Error al crear tabla temporal");
            }
            escribirLog("Tabla temporal creada exitosamente");
            
            // Insertar datos en la tabla temporal
            if($res && count($registros) > 0){
                escribirLog("Insertando " . count($registros) . " registros en tabla temporal...");
                $insertados = 0;
                $centrosUnicos = array();
                foreach($registros as $registro){
                $centro = str_replace("'", "''", $registro['CENTRO']);
                $anio = str_replace("'", "''", $registro['ANIO']);
                $cuenta = str_replace("'", "''", $registro['CUENTA']);
                $descripcion = str_replace("'", "''", isset($registro['DESCRIPCION']) ? $registro['DESCRIPCION'] : '');
                
                // Recopilar centros únicos para log
                if(!in_array($centro, $centrosUnicos)) {
                    $centrosUnicos[] = $centro;
                }
                
                $insertSql = "INSERT INTO #CospTemporal (CENTRO, ANIO, CUENTA, DESCRIPCION, MES1, MES2, MES3, MES4, MES5, MES6, MES7, MES8, MES9, MES10, MES11, MES12, PMES1, PMES2, PMES3, PMES4, PMES5, PMES6, PMES7, PMES8, PMES9, PMES10, PMES11, PMES12) 
                              VALUES (
                                  '".$centro."',
                                  '".$anio."',
                                  '".$cuenta."',
                                  '".$descripcion."',
                                  ".(isset($registro['MES1']) ? floatval($registro['MES1']) : 0).",
                                  ".(isset($registro['MES2']) ? floatval($registro['MES2']) : 0).",
                                  ".(isset($registro['MES3']) ? floatval($registro['MES3']) : 0).",
                                  ".(isset($registro['MES4']) ? floatval($registro['MES4']) : 0).",
                                  ".(isset($registro['MES5']) ? floatval($registro['MES5']) : 0).",
                                  ".(isset($registro['MES6']) ? floatval($registro['MES6']) : 0).",
                                  ".(isset($registro['MES7']) ? floatval($registro['MES7']) : 0).",
                                  ".(isset($registro['MES8']) ? floatval($registro['MES8']) : 0).",
                                  ".(isset($registro['MES9']) ? floatval($registro['MES9']) : 0).",
                                  ".(isset($registro['MES10']) ? floatval($registro['MES10']) : 0).",
                                  ".(isset($registro['MES11']) ? floatval($registro['MES11']) : 0).",
                                  ".(isset($registro['MES12']) ? floatval($registro['MES12']) : 0).",
                                  ".(isset($registro['PMES1']) ? floatval($registro['PMES1']) : 0).",
                                  ".(isset($registro['PMES2']) ? floatval($registro['PMES2']) : 0).",
                                  ".(isset($registro['PMES3']) ? floatval($registro['PMES3']) : 0).",
                                  ".(isset($registro['PMES4']) ? floatval($registro['PMES4']) : 0).",
                                  ".(isset($registro['PMES5']) ? floatval($registro['PMES5']) : 0).",
                                  ".(isset($registro['PMES6']) ? floatval($registro['PMES6']) : 0).",
                                  ".(isset($registro['PMES7']) ? floatval($registro['PMES7']) : 0).",
                                  ".(isset($registro['PMES8']) ? floatval($registro['PMES8']) : 0).",
                                  ".(isset($registro['PMES9']) ? floatval($registro['PMES9']) : 0).",
                                  ".(isset($registro['PMES10']) ? floatval($registro['PMES10']) : 0).",
                                  ".(isset($registro['PMES11']) ? floatval($registro['PMES11']) : 0).",
                                  ".(isset($registro['PMES12']) ? floatval($registro['PMES12']) : 0)."
                              )";
                    $resInsert = mssql_query($insertSql);
                    if($resInsert){
                        $insertados++;
                    } else {
                        escribirLog("ERROR al insertar registro: " . $registro['CENTRO']);
                    }
                }
                escribirLog("Registros insertados exitosamente: {$insertados}");
                escribirLog("Centros únicos encontrados (" . count($centrosUnicos) . "): " . implode(", ", array_slice($centrosUnicos, 0, 20)));
            } else {
                escribirLog("ADVERTENCIA: No hay registros para insertar o fallo creación de tabla");
            }
            
            // Construir SELECT dinámico según el rango de periodos
            escribirLog("Construyendo SELECT dinámico para periodos {$periodo_inicial} a {$periodo_final}...");
            $columnasMeses = "";
            $columnasPMeses = "";
            $sumaMeses = "";
            $sumaPMeses = "";
            
            for($i = $periodo_inicial; $i <= $periodo_final; $i++){
                if($columnasMeses != "") {
                    $columnasMeses .= ", ";
                    $columnasPMeses .= ", ";
                    $sumaMeses .= " + ";
                    $sumaPMeses .= " + ";
                }
                $columnasMeses .= "SUM(MES".$i.") AS MES".$i;
                $columnasPMeses .= "SUM(PMES".$i.") AS PMES".$i;
                $sumaMeses .= "ISNULL(SUM(MES".$i."), 0)";
                $sumaPMeses .= "ISNULL(SUM(PMES".$i."), 0)";
            }
            
            $selectSql = "SELECT 
                            CENTRO,
                            CUENTA,
                            MAX(DESCRIPCION) AS DESCRIPCION,
                            ".$columnasMeses.",
                            ".$columnasPMeses.",
                            (".$sumaMeses.")*100 AS TOTAL,
                            (".$sumaPMeses.")*100 AS PTOTAL
                          FROM #CospTemporal
                          GROUP BY CENTRO, CUENTA
                          ORDER BY CENTRO, CUENTA";
            
            escribirLog("Ejecutando SELECT final...");
            escribirLog("SQL: " . $selectSql);
            $registros_finales = GenerarArray($selectSql, "");
            escribirLog("Registros finales obtenidos: " . count($registros_finales));
            
            // Consultar autorizaciones de HANA para calcular presupuesto ajustado
            escribirLog("Consultando autorizaciones de ZFIT_AUTH_PRES en HANA...");
            include_once('funciones.php');
            $connHanaQas = getHanaConnection();
            
            if ($connHanaQas) {
                foreach ($registros_finales as &$registro) {
                    $cuenta = str_replace("'", "''", $registro['CUENTA']);
                    $centro = str_replace("'", "''", $registro['CENTRO']);
                    $presupuestoAjustado = 0;
                    
                    // Consultar autorizaciones por mes para esta cuenta y centro
                    for($mes = $periodo_inicial; $mes <= $periodo_final; $mes++) {
                        // Buscar la última autorización para este año, mes, cuenta y centro
                        $queryAuth = "SELECT TOP 1 PRESUPUESTO * 100 AS PRESUPUESTO, EJECUTADO * 100 AS EJECUTADO 
                                     FROM ZFIT_AUTH_PRES 
                                     WHERE YEAR(ERDAT) = '$anio' 
                                     AND MONTH(ERDAT) = '$mes'
                                     AND HKONT = '$cuenta'
                                     AND KOSTL = '$centro'
                                     AND ESTADO = 'U'
                                     ORDER BY ERDAT DESC, ERZET DESC";
                        
                        $resultAuth = odbc_exec($connHanaQas, $queryAuth);
                        
                        if ($resultAuth && $rowAuth = odbc_fetch_array($resultAuth)) {
                            $presupuestoOriginal = floatval($rowAuth['PRESUPUESTO']);
                            $ejecutado = floatval($rowAuth['EJECUTADO']);
                            $sobregasto = $ejecutado - $presupuestoOriginal;
                            
                            // El presupuesto ajustado para este mes es el ejecutado autorizado (ya viene multiplicado por 100)
                            $presupuestoAjustado += $ejecutado;
                            
                            escribirLog("Centro: $centro, Cuenta: $cuenta, Mes: $mes - Presup Original: $presupuestoOriginal, Ejecutado: $ejecutado, Sobregasto: $sobregasto");
                        } else {
                            // Si no hay autorización, usar el presupuesto original del mes (también multiplicado por 100)
                            $mesCampo = "PMES" . $mes;
                            if (isset($registro[$mesCampo])) {
                                $presupuestoAjustado += floatval($registro[$mesCampo]) * 100;
                            }
                        }
                    }
                    
                    // Si se encontró presupuesto ajustado, agregarlo al registro
                    if ($presupuestoAjustado > 0) {
                        $registro['PAJUSTADO'] = $presupuestoAjustado;
                        escribirLog("Centro: $centro, Cuenta: $cuenta - Presupuesto Ajustado Total: $presupuestoAjustado");
                    } else {
                        // Si no hay ajustes, el presupuesto ajustado es igual al presupuesto original
                        $registro['PAJUSTADO'] = $registro['PTOTAL'];
                    }
                }
                
                odbc_close($connHanaQas);
                escribirLog("Cálculo de presupuesto ajustado completado");
            } else {
                escribirLog("ADVERTENCIA: No se pudo conectar a HANA QAS para calcular presupuesto ajustado");
                // Si no se puede conectar, usar presupuesto original como ajustado
                foreach ($registros_finales as &$registro) {
                    $registro['PAJUSTADO'] = $registro['PTOTAL'];
                }
            }
            
            // Aplicar filtro de estado de ejecución si se especificó
            $estado_ejecucion = isset($_POST['estado_ejecucion']) ? $_POST['estado_ejecucion'] : 'todos';
            escribirLog("Filtro estado ejecución: {$estado_ejecucion}");
            
            if($estado_ejecucion != 'todos' && !empty($registros_finales)) {
                $registros_filtrados = array();
                foreach($registros_finales as $registro) {
                    $gasto = floatval($registro['TOTAL']);
                    $presupuesto = floatval($registro['PTOTAL']);
                    
                    // Calcular porcentaje de ejecución
                    $porcentajeEjecucion = 0;
                    if($presupuesto != 0) {
                        $porcentajeEjecucion = ($gasto / $presupuesto) * 100;
                    }
                    
                    // Aplicar filtro según estado
                    $incluir = false;
                    if($estado_ejecucion == 'verde' && $porcentajeEjecucion <= 90) {
                        $incluir = true;
                    } elseif($estado_ejecucion == 'amarillo' && $porcentajeEjecucion > 90 && $porcentajeEjecucion <= 100) {
                        $incluir = true;
                    } elseif($estado_ejecucion == 'rojo' && $porcentajeEjecucion > 100) {
                        $incluir = true;
                    }
                    
                    if($incluir) {
                        $registros_filtrados[] = $registro;
                    }
                }
                $registros_finales = $registros_filtrados;
                escribirLog("Registros después de filtrar por estado: " . count($registros_finales));
            }
            
            // Construir respuesta final
            $resultado = array(
                'success' => true,
                'data' => array(
                    'organizacion' => $organizacion,
                    'anio' => $anio,
                    'periodo_inicial' => $periodo_inicial,
                    'periodo_final' => $periodo_final,
                    'centro' => $centro,
                    'cuenta' => $cuenta,
                    'registros' => $registros_finales
                )
            );
            
            escribirLog("Centro enviado en respuesta: " . $centro);
            escribirLog("Cuenta enviada en respuesta: " . $cuenta);
            escribirLog("=== FIN ConsultarPresupuesto EXITOSO ===");
            echo json_encode($resultado);
            mssql_close();
            
        } catch(Exception $e) {
            escribirLog("EXCEPCION CAPTURADA: " . $e->getMessage());
            escribirLog("Trace: " . $e->getTraceAsString());
            echo json_encode(array(
                'success' => false, 
                'error' => 'Error en el proceso: ' . $e->getMessage()
            ));
            mssql_close();
        }
    }break;
    case "ConsultarPresupuestoCentros":{
        try {
            escribirLog("=== INICIO ConsultarPresupuesto ===");
            
            $organizacion = $_POST['organizacion'];
            $anio = $_POST['anio'];
            $periodo_inicial = $_POST['periodo_inicial'];
            $periodo_final = $_POST['periodo_final'];
            
            escribirLog("Parametros recibidos - Org: {$organizacion}, Año: {$anio}, Periodo: {$periodo_inicial}-{$periodo_final}");
            
            // Validar que todos los campos estén presentes
            if(empty($organizacion) || empty($anio) || empty($periodo_inicial) || empty($periodo_final)){
                escribirLog("ERROR: Faltan filtros requeridos");
                echo json_encode(array('success' => false, 'error' => 'Todos los filtros son requeridos'));
                break;
            }
            
            // Validar periodos
            if($periodo_inicial > $periodo_final || $periodo_inicial < 1 || $periodo_inicial > 12 || $periodo_final < 1 || $periodo_final > 12){
                escribirLog("ERROR: Periodos no válidos - Inicial: {$periodo_inicial}, Final: {$periodo_final}");
                echo json_encode(array('success' => false, 'error' => 'Los periodos no son válidos'));
                break;
            }
            
            // Determinar la organización para el filtro
            $org_texto = ($organizacion == '1') ? '1000' : '2000';
            
            // Aquí va tu consulta SQL real
            // Ejemplo de consulta (ajustar según tu estructura de base de datos):
            
            $sql = "SELECT
                    SUBSTR(COSP.OBJNR, 7, 5) AS CENTRO, 
                    COSP.GJAHR AS ANIO,
                    COSP.KSTAR AS CUENTA,  
                    CSKU.KTEXT AS DESCRIPCION,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG001 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG001 ELSE 0 END) AS MES1,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG002 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG002 ELSE 0 END) AS MES2,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG003 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG003 ELSE 0 END) AS MES3,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG004 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG004 ELSE 0 END) AS MES4,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG005 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG005 ELSE 0 END) AS MES5,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG006 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG006 ELSE 0 END) AS MES6,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG007 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG007 ELSE 0 END) AS MES7,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG008 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG008 ELSE 0 END) AS MES8,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG009 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG009 ELSE 0 END) AS MES9,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG010 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG010 ELSE 0 END) AS MES10,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG011 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG011 ELSE 0 END) AS MES11,
                    
                    SUM(CASE WHEN COSP.BEKNZ = 'S' THEN COSP.WTG012 ELSE 0 END) -
                    SUM(CASE WHEN COSP.BEKNZ = 'H' THEN COSP.WTG012 ELSE 0 END) AS MES12
                    FROM
                    COSP
                    INNER JOIN  CSKU  ON CSKU.KSTAR = COSP.KSTAR AND CSKU.MANDT ='400' AND CSKU.SPRAS ='S' AND CSKU.KTOPL='PUC'
                                        WHERE
                                        MANDT = '400' AND
                                        GJAHR = '$anio' AND
                                        LEDNR = '00' AND
                                        SUBSTR(OBJNR, 7, 1) = '1' AND
                                        PERBL = '016' AND
                                        VRGNG = 'COIN' AND
                                        VERSN = '000'
                                        $filtro_cuenta
                                        GROUP BY
                                        SUBSTR(COSP.OBJNR, 7, 5),
                                        COSP.GJAHR,
                                        COSP.KSTAR,
                                        COSP.VERSN,CSKU.KTEXT ";
            
            escribirLog("Ejecutando consulta SAP HANA...");
            $registros = getHanaArray($sql);
            escribirLog("Registros obtenidos de SAP HANA: " . count($registros));
            
            // Crear tabla temporal en SQL Server
            escribirLog("Creando tabla temporal #CospTemporal...");
            $createTable = "CREATE TABLE #CospTemporal (
            CENTRO VARCHAR(10),
            ANIO CHAR(4),
            CUENTA VARCHAR(20),
            MES1 DECIMAL(18,2),
            MES2 DECIMAL(18,2),
            MES3 DECIMAL(18,2),
            MES4 DECIMAL(18,2),
            MES5 DECIMAL(18,2),
            MES6 DECIMAL(18,2),
            MES7 DECIMAL(18,2),
            MES8 DECIMAL(18,2),
            MES9 DECIMAL(18,2),
            MES10 DECIMAL(18,2),
            MES11 DECIMAL(18,2),
            MES12 DECIMAL(18,2))";
            
            $res = mssql_query($createTable);
            
            if(!$res){
                escribirLog("ERROR: No se pudo crear la tabla temporal");
                throw new Exception("Error al crear tabla temporal");
            }
            escribirLog("Tabla temporal creada exitosamente");
            
            // Insertar datos en la tabla temporal
            if($res && count($registros) > 0){
                escribirLog("Insertando " . count($registros) . " registros en tabla temporal...");
                $insertados = 0;
                foreach($registros as $registro){
                $centro = str_replace("'", "''", $registro['CENTRO']);
                $anio = str_replace("'", "''", $registro['ANIO']);
                $cuenta = str_replace("'", "''", $registro['CUENTA']);
                
                $insertSql = "INSERT INTO #CospTemporal (CENTRO, ANIO, CUENTA, MES1, MES2, MES3, MES4, MES5, MES6, MES7, MES8, MES9, MES10, MES11, MES12) 
                              VALUES (
                                  '".$centro."',
                                  '".$anio."',
                                  '".$cuenta."',
                                  ".(isset($registro['MES1']) ? floatval($registro['MES1']) : 0).",
                                  ".(isset($registro['MES2']) ? floatval($registro['MES2']) : 0).",
                                  ".(isset($registro['MES3']) ? floatval($registro['MES3']) : 0).",
                                  ".(isset($registro['MES4']) ? floatval($registro['MES4']) : 0).",
                                  ".(isset($registro['MES5']) ? floatval($registro['MES5']) : 0).",
                                  ".(isset($registro['MES6']) ? floatval($registro['MES6']) : 0).",
                                  ".(isset($registro['MES7']) ? floatval($registro['MES7']) : 0).",
                                  ".(isset($registro['MES8']) ? floatval($registro['MES8']) : 0).",
                                  ".(isset($registro['MES9']) ? floatval($registro['MES9']) : 0).",
                                  ".(isset($registro['MES10']) ? floatval($registro['MES10']) : 0).",
                                  ".(isset($registro['MES11']) ? floatval($registro['MES11']) : 0).",
                                  ".(isset($registro['MES12']) ? floatval($registro['MES12']) : 0)."
                              )";
                    $resInsert = mssql_query($insertSql);
                    if($resInsert){
                        $insertados++;
                    } else {
                        escribirLog("ERROR al insertar registro: " . $registro['CENTRO']);
                    }
                }
                escribirLog("Registros insertados exitosamente: {$insertados}");
            } else {
                escribirLog("ADVERTENCIA: No hay registros para insertar o fallo creación de tabla");
            }
            
            // Construir SELECT dinámico según el rango de periodos
            escribirLog("Construyendo SELECT dinámico para periodos {$periodo_inicial} a {$periodo_final}...");
            $columnasMeses = "";
            $sumaMeses = "";
            
            for($i = $periodo_inicial; $i <= $periodo_final; $i++){
                if($columnasMeses != "") {
                    $columnasMeses .= ", ";
                    $sumaMeses .= " + ";
                }
                $columnasMeses .= "MES".$i;
                $sumaMeses .= "ISNULL(MES".$i.", 0)";
            }
            
            $selectSql = "SELECT 
                            CENTRO,
                            CUENTA,
                            ".$columnasMeses.",
                            (".$sumaMeses.") AS TOTAL
                          FROM #CospTemporal
                          ORDER BY CENTRO, CUENTA";
            
            escribirLog("Ejecutando SELECT final...");
            escribirLog("SQL: " . $selectSql);
            $registros_finales = GenerarArray($selectSql, "");
            escribirLog("Registros finales obtenidos: " . count($registros_finales));
            
            // Aplicar filtro de estado de ejecución si se especificó
            $estado_ejecucion = isset($_POST['estado_ejecucion']) ? $_POST['estado_ejecucion'] : 'todos';
            escribirLog("Filtro estado ejecución: {$estado_ejecucion}");
            
            if($estado_ejecucion != 'todos' && !empty($registros_finales)) {
                $registros_filtrados = array();
                foreach($registros_finales as $registro) {
                    $gasto = floatval($registro['TOTAL']);
                    $presupuesto = floatval($registro['PTOTAL']);
                    
                    // Calcular porcentaje de ejecución
                    $porcentajeEjecucion = 0;
                    if($presupuesto != 0) {
                        $porcentajeEjecucion = ($gasto / $presupuesto) * 100;
                    }
                    
                    // Aplicar filtro según estado
                    $incluir = false;
                    if($estado_ejecucion == 'verde' && $porcentajeEjecucion <= 90) {
                        $incluir = true;
                    } elseif($estado_ejecucion == 'amarillo' && $porcentajeEjecucion > 90 && $porcentajeEjecucion <= 100) {
                        $incluir = true;
                    } elseif($estado_ejecucion == 'rojo' && $porcentajeEjecucion > 100) {
                        $incluir = true;
                    }
                    
                    if($incluir) {
                        $registros_filtrados[] = $registro;
                    }
                }
                $registros_finales = $registros_filtrados;
                escribirLog("Registros después de filtrar por estado: " . count($registros_finales));
            }
            
            $resultado = array(
                'success' => true,
                'data' => array(
                    'organizacion' => $organizacion,
                    'anio' => $anio,
                    'periodo_inicial' => $periodo_inicial,
                    'periodo_final' => $periodo_final,
                    'centro' => $centro,
                    'cuenta' => $cuenta,
                    'registros' => $registros_finales
                )
            );
             
            escribirLog("Centro enviado en respuesta: " . $centro);
            escribirLog("Cuenta enviada en respuesta: " . $cuenta);
            escribirLog("=== FIN ConsultarPresupuesto EXITOSO ===");
            echo json_encode($resultado);
            mssql_close();
            
        } catch(Exception $e) {
            escribirLog("EXCEPCION CAPTURADA: " . $e->getMessage());
            escribirLog("Trace: " . $e->getTraceAsString());
            echo json_encode(array(
                'success' => false, 
                'error' => 'Error en el proceso: ' . $e->getMessage()
            ));
            mssql_close();
        }
    }break;
    
    case "ObtenerOrganizaciones":{
        $organizaciones = array(
            array('id' => 1, 'nombre' => '1000'),
            array('id' => 2, 'nombre' => '2000')
        );
        echo json_encode($organizaciones);
    }break;
    
    case "ObtenerAnios":{
        $anios = array(2022, 2023, 2024, 2025, 2026);
        echo json_encode($anios);
    }break;
    
    case "ObtenerCentrosCosto":{
        try {
            $organizacion = $_POST['organizacion'];
            
            if($organizacion == '0') {
                // Todos - Centros que inicien por 1 o 2
                $sql = "SELECT DISTINCT
                        KOSTL AS CENTRO,
                        MAX(KTEXT) AS DESCRIPCION,
                        KOKRS AS ORGANIZACION
                    FROM CSKT
                    WHERE
                        MANDT = '400'
                        AND SPRAS = 'S' 
                        AND (SUBSTR(KOSTL, 1, 1) = '1' OR SUBSTR(KOSTL, 1, 1) = '2')
                    GROUP BY KOSTL, KOKRS
                    ORDER BY KOSTL";
            } else if($organizacion == '1000') {
                // Centros de MULTIDROGAS - KOSTL que inicie por 1
                $sql = "SELECT DISTINCT
                        KOSTL AS CENTRO,
                        MAX(KTEXT) AS DESCRIPCION,
                        KOKRS AS ORGANIZACION
                    FROM CSKT
                    WHERE
                        MANDT = '400'
                        AND SPRAS = 'S' 
                        AND SUBSTR(KOSTL, 1, 1) = '1'
                    GROUP BY KOSTL, KOKRS
                    ORDER BY KOSTL";
            } else if($organizacion == '2000') {
                // Centros de ROMA - KOSTL que inicie por 2
                $sql = "SELECT DISTINCT
                        KOSTL AS CENTRO,
                        MAX(KTEXT) AS DESCRIPCION,
                        KOKRS AS ORGANIZACION
                    FROM CSKT
                    WHERE
                        MANDT = '400'
                        AND SPRAS = 'S' 
                        AND SUBSTR(KOSTL, 1, 1) = '2'
                    GROUP BY KOSTL, KOKRS
                    ORDER BY KOSTL";
            } else {
                // Por defecto, no devolver nada
                echo json_encode(array('success' => true, 'centros' => array()));
                return;
            }
            
            $centros = getHanaArray($sql);
            echo json_encode(array('success' => true, 'centros' => $centros));
            
        } catch(Exception $e) {
            echo json_encode(array('success' => false, 'error' => $e->getMessage()));
        }
    }break;
    
    case "ObtenerCuentas":{
        try {
            $organizacion = isset($_POST['organizacion']) ? $_POST['organizacion'] : '0';
            $centro = isset($_POST['centro']) ? $_POST['centro'] : 'todos';
            
            // Construir filtro de organización
            $filtro_org = "";
            if($organizacion == '0') {
                $filtro_org = "(SUBSTR(KSTAR, 1, 1) = '5')";
            } else if($organizacion == '1000') {
                $filtro_org = "(SUBSTR(KSTAR, 1, 1) = '5')";
            } else if($organizacion == '2000') {
                $filtro_org = "(SUBSTR(KSTAR, 1, 1) = '5')";
            }
            
            // Obtener cuentas de gastos (que inicien por 5)
            $sql = "SELECT DISTINCT
                    KSTAR AS CUENTA,
                    MAX(KTEXT) AS DESCRIPCION
                FROM CSKU
                WHERE
                    MANDT = '400'
                    AND SPRAS = 'S'
                    AND {$filtro_org}
                GROUP BY KSTAR
                ORDER BY KSTAR";
            
            $cuentas = getHanaArray($sql);
            echo json_encode(array('success' => true, 'cuentas' => $cuentas));
            
        } catch(Exception $e) {
            echo json_encode(array('success' => false, 'error' => $e->getMessage()));
        }
    }break;
    
    case "G_AUTORIZACIONES_PENDIENTES":{
        $connHana = getHanaConnection();
        $sociedad = isset($_POST['sociedad']) ? str_replace("'", "''", $_POST['sociedad']) : '';
        $fechaDesde = isset($_POST['fechaDesde']) ? str_replace("'", "''", $_POST['fechaDesde']) : '';
        $fechaHasta = isset($_POST['fechaHasta']) ? str_replace("'", "''", $_POST['fechaHasta']) : '';
        
        $query = "SELECT MANDT, KOSTL, HKONT, ESTADO, LOG_ID, ERDAT, ERZET, ERNAM, BUKRS, 
                         (PRESUPUESTO * 100) AS PRESUPUESTO, 
                         (EJECUTADO * 100) AS EJECUTADO 
                  FROM ZFIT_AUTH_PRES WHERE ESTADO = 'P'";
        
        if (!empty($sociedad)) {
            $query .= " AND BUKRS = '$sociedad'";
        }
        if (!empty($fechaDesde)) {
            $fechaDesdeFormato = str_replace('-', '', $fechaDesde); // YYYYMMDD
            $query .= " AND ERDAT >= '$fechaDesdeFormato'";
        }
        if (!empty($fechaHasta)) {
            $fechaHastaFormato = str_replace('-', '', $fechaHasta); // YYYYMMDD
            $query .= " AND ERDAT <= '$fechaHastaFormato'";
        }
        
        $resultado = getHanaArray($query);

        // Descripciones de centros de costo (estático para evitar crash ODBC con KTEXT)
        $descripciones = [
            '1A001' => 'GERENCIA GENERAL', '1A002' => 'REVISORIA FISCAL', '1A003' => 'SUBGERENCIA MONTERIA',
            '1A004' => 'CONTABILIDAD MONT', '1A005' => 'SISTEMAS MONTERIA', '1A006' => 'R. HUMANO',
            '1A007' => 'JURIDICO', '1A008' => 'CALIDAD MONTERIA', '1A009' => 'CARTERA MONTERIA',
            '1A010' => 'COMPRAS MONTERIA', '1A011' => 'TESORERIA MONTERIA', '1A012' => 'GERENCIA GENERAL CTG',
            '1A013' => 'SUBGERENCIA CARTAGEN', '1A014' => 'JURIDICA CTG', '1A015' => 'REVISORIA FISCAL CTG',
            '1A016' => 'SELECCION Y CONTRATA', '1A017' => 'CONTABILIDAD CARGENA', '1A018' => 'GERENTE ADMINISTRATI',
            '1A019' => 'CTD SISTEMAS', '1A020' => 'RELACIONISTA', '1A021' => 'RELACIONES COMERCIAL',
            '1A022' => 'JURIDICO', '1A023' => 'COORDINADOR DE OPERA', '1A024' => 'ARQUITECTO',
            '1A025' => 'AUX SERVICIO GRALES', '1A026' => 'RELACIONISTA PUBLICO', '1A027' => 'RELACIONES CMCIAL',
            '1A028' => 'ASISTENTE JURIDICO', '1A029' => 'COORDINADOR OPERACIO', '1A030' => 'OTRO-TRASPASO CECO',
            '1A031' => 'BODEGA GUAYABAL', '1A032' => 'GERENCIA DE ENTRENAM',
            '1V001' => 'MERCADEO MONTERIA', '1V002' => 'LOGISTICA MONTERIA', '1V003' => 'LOGISTICA CARTAGENA',
            '1V004' => 'LAF MONTERIIA', '1V005' => 'LAF CARTAGENA', '1V006' => 'GERENCIA COMERCIAL M',
            '1V007' => 'EJECUTIVOS DE VENTAS', '1V008' => 'CALL CENTER MONTERIA', '1V009' => 'GERENCIA COMERCIAL C',
            '1V010' => 'EJECUTIVOS DE VENTAS', '1V011' => 'CALL CENTER CARTAGEN', '1V012' => 'CANAL WEB MONTERIA',
            '1V013' => 'DIRECCION TECNICA CG', '1V014' => 'MERCADEO', '1V015' => 'CANAL WEB CTG',
            '1V016' => 'NEGOCIOS ESTRATEGICO', '1V017' => 'SISTEMAS CARTAGENA', '1V024' => 'GERENTE ADMON CGENA',
            '1V025' => 'COMPRAS CARTAGENA', '1V026' => 'CARTERA CARTAGENA', '1V027' => 'CONTABILIDAD CARTAG',
            '1V028' => 'TESORERIA CARTAGENA', '1V029' => 'SISTEMAS CARTAGENA', '1V030' => 'OTRO-TRASPASO CECO',
            '1V031' => 'LOGISTICA MON ALTERN', '1V032' => 'LOGISTICA CAR ALTERN', '1V033' => 'SELECCION Y CONTRATA',
            '2A001' => 'GERENCIA GENERAL', '2A002' => 'REVISORIA FISCAL', '2A003' => 'SUBGERENCIA',
            '2A004' => 'CONTABILIDAD MEDELLI', '2A005' => 'SISTEMAS MEDELLIN', '2A006' => 'R. HUMANO',
            '2A007' => 'JURIDICO MEDELLIN', '2A008' => 'CALIDAD', '2A009' => 'CARTERA MEDELLIN',
            '2A010' => 'JEFE DE COMPRAS', '2A011' => 'JEFE DE TESORERIA', '2A012' => 'GASTOS DE SELECCION',
            '2A013' => 'GERENCIA ADM MED S.G', '2A014' => 'NO USAR', '2A015' => 'GERENCIA GENERAL CAL',
            '2AC09' => 'DISPONIBLE', '2AS01' => 'JUAN CARLOS GARCIA',
            '2CA01' => 'SUB GERENCIA CALI', '2CA02' => 'GERENCIA ADMINISTRAT', '2CA03' => 'REVISORIA F. CALI',
            '2CA04' => 'CONTABILIDAD CALI', '2CA05' => 'SISTEMAS CALI', '2CA06' => 'GASTOS DE SELECCION',
            '2CA07' => 'JURIDICO CALI', '2CA08' => 'CALIDAD CALI', '2CA09' => 'CARTERA CALI',
            '2CA10' => 'COMPRAS CALI', '2CA11' => 'TESORERIA CALI', '2CA12' => 'MERCADEO CALI',
            '2CA13' => 'LUIZ ADAN SANCHEZ', '2CA14' => 'EJEC. DE VENTAS CALI', '2CA15' => 'CALL CENTER CALI',
            '2CA16' => 'GERENCIA C. CALI', '2CA17' => 'COORDINADOR C. CALI', '2CA18' => 'LOGISTICA CALI',
            '2CA19' => 'CANAL WEB CALI', '2CA20' => 'SERVICIOS GENER-CALI', '2CA21' => 'COORDINADOR AD CALI',
            '2GA01' => 'GERENCIA ADM NACIONA',
            '2V001' => 'NO USAR', '2V002' => 'LOGISTICA MEDELLIN', '2V003' => 'LOGISTICA BOGOTA',
            '2V004' => 'LAF MEDELLIN', '2V005' => 'LAF BOGOTA', '2V006' => 'COORDINADOR COMERCIA',
            '2V007' => 'GERENCIA C. MEDELLIN', '2V008' => 'EJC. VENTAS MEDELLIN', '2V009' => 'CALL CENTER MEDELLIN',
            '2V010' => 'GERENCIA C. BOGOTA', '2V011' => 'EJC. VENTAS BOGOTA', '2V012' => 'CALL CENTER BOGOTA',
            '2V013' => 'CARTERA BOGOTA', '2V014' => 'REVISORIA FISCAL BOG', '2V015' => 'SUBGERENCIA BOGOTA',
            '2V016' => 'GERENCIA REGIONAL  B', '2V017' => 'SISTEMAS BOGOTA', '2V018' => 'GASTOS DE SELECCION',
            '2V019' => 'JURIDICA BOGOTA', '2V020' => 'COMPRAS BOGOTA', '2V021' => 'COORDINADOR COMERCIA',
            '2V022' => 'ENTRENAMIENTO NACION', '2V023' => 'CONTABILIDAD BOG', '2V024' => 'CANAL WEB BOGOTA',
            '2V025' => 'CANAL WEB MEDELLIN', '2V026' => 'SERVICIOS GENERALES', '2V027' => 'BODEGA NUEVA BOGOTA',
            '2V028' => 'TESORERIA BOGOTA', '2V029' => 'CALIDAD BOGOTA', '2V030' => 'BODEGA NUEVA BQUILLA',
            '2V031' => 'EJC. VENTAS BQUILLA', '2V032' => 'GERENCIA AD. BQUILLA', '2V033' => 'CARTERA BQUILLA',
            '2V034' => 'CONTABILIDAD BQUILLA', '2V035' => 'SISTEMAS BQUILLA', '2V036' => 'COOR COMER BQUILLA',
            '2V037' => 'GERENCIA C. BAQUILLA', '2V038' => 'GASTOS DE SELECCION', '2V039' => 'CALL CENTER BQUILLA',
            '2V040' => 'COMPRAS BQUILLA', '2V041' => 'TESORERIA BQUILLA', '2V042' => 'MERCADEO BQUILLA',
            '2V043' => 'REV. FISCAL BQUILLA', '2V044' => 'JURIDICA BQUILLA', '2V045' => 'CALIDAD BQUILLA',
            '2V046' => 'LOGISTICA BQUILLA', '2V047' => 'CANAL WEB BQUILLA', '2V048' => 'SERV GRALES BQUILLA',
            '2V049' => 'SUBGERENCIA BQUILLA', '2V050' => 'GERENCIA GENERAL BQU', '2V051' => 'GERENCIA GENERAL CAL',
            '2V052' => 'GASTOS APROVECHABLES', '2VB10' => 'GASTOS COPIFAM', '2VM02' => 'MERCADEO GENERAL'
        ];
        
        // Agregar descripción a cada item
        if ($resultado && is_array($resultado)) {
            foreach ($resultado as &$item) {
                $centro = isset($item['KOSTL']) ? trim($item['KOSTL']) : '';
                if (isset($descripciones[$centro])) {
                    $item['KOSTL'] = $centro . ' - ' . $descripciones[$centro];
                }
            }
            unset($item);
        }

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
    }break;

    case "G_AUTORIZACIONES":{
        $connHana = getHanaConnection();
        $estado = isset($_POST['estado']) ? $_POST['estado'] : 'A';
        $estado = str_replace("'", "''", $estado);
        $centro = isset($_POST['centro']) ? str_replace("'", "''", $_POST['centro']) : '';
        $cuenta = isset($_POST['cuenta']) ? str_replace("'", "''", $_POST['cuenta']) : '';
        $fechaDesde = isset($_POST['fechaDesde']) ? str_replace("'", "''", $_POST['fechaDesde']) : '';
        $fechaHasta = isset($_POST['fechaHasta']) ? str_replace("'", "''", $_POST['fechaHasta']) : '';
        
        // Construir query con filtros
        $query = "SELECT MANDT, KOSTL, HKONT, ESTADO, LOG_ID, ERDAT, ERZET, ERNAM, BUKRS, 
                         (PRESUPUESTO * 100) AS PRESUPUESTO, 
                         (EJECUTADO * 100) AS EJECUTADO 
                  FROM ZFIT_AUTH_PRES WHERE 1=1";
        
        if ($estado !== 'todos') {
            $query .= " AND ESTADO = '$estado'";
        }
        if (!empty($centro)) {
            $query .= " AND KOSTL LIKE '%$centro%'";
        }
        if (!empty($cuenta)) {
            $query .= " AND HKONT LIKE '%$cuenta%'";
        }
        if (!empty($fechaDesde)) {
            $fechaDesdeFormato = str_replace('-', '', $fechaDesde); // YYYYMMDD
            $query .= " AND ERDAT >= '$fechaDesdeFormato'";
        }
        if (!empty($fechaHasta)) {
            $fechaHastaFormato = str_replace('-', '', $fechaHasta); // YYYYMMDD
            $query .= " AND ERDAT <= '$fechaHastaFormato'";
        }
        
        $resultado = getHanaArray($query);

        // Descripciones de centros de costo (estático para evitar crash ODBC con KTEXT)
        $descripciones = [
            '1A001' => 'GERENCIA GENERAL', '1A002' => 'REVISORIA FISCAL', '1A003' => 'SUBGERENCIA MONTERIA',
            '1A004' => 'CONTABILIDAD MONT', '1A005' => 'SISTEMAS MONTERIA', '1A006' => 'R. HUMANO',
            '1A007' => 'JURIDICO', '1A008' => 'CALIDAD MONTERIA', '1A009' => 'CARTERA MONTERIA',
            '1A010' => 'COMPRAS MONTERIA', '1A011' => 'TESORERIA MONTERIA', '1A012' => 'GERENCIA GENERAL CTG',
            '1A013' => 'SUBGERENCIA CARTAGEN', '1A014' => 'JURIDICA CTG', '1A015' => 'REVISORIA FISCAL CTG',
            '1A016' => 'SELECCION Y CONTRATA', '1A017' => 'CONTABILIDAD CARGENA', '1A018' => 'GERENTE ADMINISTRATI',
            '1A019' => 'CTD SISTEMAS', '1A020' => 'RELACIONISTA', '1A021' => 'RELACIONES COMERCIAL',
            '1A022' => 'JURIDICO', '1A023' => 'COORDINADOR DE OPERA', '1A024' => 'ARQUITECTO',
            '1A025' => 'AUX SERVICIO GRALES', '1A026' => 'RELACIONISTA PUBLICO', '1A027' => 'RELACIONES CMCIAL',
            '1A028' => 'ASISTENTE JURIDICO', '1A029' => 'COORDINADOR OPERACIO', '1A030' => 'OTRO-TRASPASO CECO',
            '1A031' => 'BODEGA GUAYABAL', '1A032' => 'GERENCIA DE ENTRENAM',
            '1V001' => 'MERCADEO MONTERIA', '1V002' => 'LOGISTICA MONTERIA', '1V003' => 'LOGISTICA CARTAGENA',
            '1V004' => 'LAF MONTERIIA', '1V005' => 'LAF CARTAGENA', '1V006' => 'GERENCIA COMERCIAL M',
            '1V007' => 'EJECUTIVOS DE VENTAS', '1V008' => 'CALL CENTER MONTERIA', '1V009' => 'GERENCIA COMERCIAL C',
            '1V010' => 'EJECUTIVOS DE VENTAS', '1V011' => 'CALL CENTER CARTAGEN', '1V012' => 'CANAL WEB MONTERIA',
            '1V013' => 'DIRECCION TECNICA CG', '1V014' => 'MERCADEO', '1V015' => 'CANAL WEB CTG',
            '1V016' => 'NEGOCIOS ESTRATEGICO', '1V017' => 'SISTEMAS CARTAGENA', '1V024' => 'GERENTE ADMON CGENA',
            '1V025' => 'COMPRAS CARTAGENA', '1V026' => 'CARTERA CARTAGENA', '1V027' => 'CONTABILIDAD CARTAG',
            '1V028' => 'TESORERIA CARTAGENA', '1V029' => 'SISTEMAS CARTAGENA', '1V030' => 'OTRO-TRASPASO CECO',
            '1V031' => 'LOGISTICA MON ALTERN', '1V032' => 'LOGISTICA CAR ALTERN', '1V033' => 'SELECCION Y CONTRATA',
            '2A001' => 'GERENCIA GENERAL', '2A002' => 'REVISORIA FISCAL', '2A003' => 'SUBGERENCIA',
            '2A004' => 'CONTABILIDAD MEDELLI', '2A005' => 'SISTEMAS MEDELLIN', '2A006' => 'R. HUMANO',
            '2A007' => 'JURIDICO MEDELLIN', '2A008' => 'CALIDAD', '2A009' => 'CARTERA MEDELLIN',
            '2A010' => 'JEFE DE COMPRAS', '2A011' => 'JEFE DE TESORERIA', '2A012' => 'GASTOS DE SELECCION',
            '2A013' => 'GERENCIA ADM MED S.G', '2A014' => 'NO USAR', '2A015' => 'GERENCIA GENERAL CAL',
            '2AC09' => 'DISPONIBLE', '2AS01' => 'JUAN CARLOS GARCIA',
            '2CA01' => 'SUB GERENCIA CALI', '2CA02' => 'GERENCIA ADMINISTRAT', '2CA03' => 'REVISORIA F. CALI',
            '2CA04' => 'CONTABILIDAD CALI', '2CA05' => 'SISTEMAS CALI', '2CA06' => 'GASTOS DE SELECCION',
            '2CA07' => 'JURIDICO CALI', '2CA08' => 'CALIDAD CALI', '2CA09' => 'CARTERA CALI',
            '2CA10' => 'COMPRAS CALI', '2CA11' => 'TESORERIA CALI', '2CA12' => 'MERCADEO CALI',
            '2CA13' => 'LUIZ ADAN SANCHEZ', '2CA14' => 'EJEC. DE VENTAS CALI', '2CA15' => 'CALL CENTER CALI',
            '2CA16' => 'GERENCIA C. CALI', '2CA17' => 'COORDINADOR C. CALI', '2CA18' => 'LOGISTICA CALI',
            '2CA19' => 'CANAL WEB CALI', '2CA20' => 'SERVICIOS GENER-CALI', '2CA21' => 'COORDINADOR AD CALI',
            '2GA01' => 'GERENCIA ADM NACIONA',
            '2V001' => 'NO USAR', '2V002' => 'LOGISTICA MEDELLIN', '2V003' => 'LOGISTICA BOGOTA',
            '2V004' => 'LAF MEDELLIN', '2V005' => 'LAF BOGOTA', '2V006' => 'COORDINADOR COMERCIA',
            '2V007' => 'GERENCIA C. MEDELLIN', '2V008' => 'EJC. VENTAS MEDELLIN', '2V009' => 'CALL CENTER MEDELLIN',
            '2V010' => 'GERENCIA C. BOGOTA', '2V011' => 'EJC. VENTAS BOGOTA', '2V012' => 'CALL CENTER BOGOTA',
            '2V013' => 'CARTERA BOGOTA', '2V014' => 'REVISORIA FISCAL BOG', '2V015' => 'SUBGERENCIA BOGOTA',
            '2V016' => 'GERENCIA REGIONAL  B', '2V017' => 'SISTEMAS BOGOTA', '2V018' => 'GASTOS DE SELECCION',
            '2V019' => 'JURIDICA BOGOTA', '2V020' => 'COMPRAS BOGOTA', '2V021' => 'COORDINADOR COMERCIA',
            '2V022' => 'ENTRENAMIENTO NACION', '2V023' => 'CONTABILIDAD BOG', '2V024' => 'CANAL WEB BOGOTA',
            '2V025' => 'CANAL WEB MEDELLIN', '2V026' => 'SERVICIOS GENERALES', '2V027' => 'BODEGA NUEVA BOGOTA',
            '2V028' => 'TESORERIA BOGOTA', '2V029' => 'CALIDAD BOGOTA', '2V030' => 'BODEGA NUEVA BQUILLA',
            '2V031' => 'EJC. VENTAS BQUILLA', '2V032' => 'GERENCIA AD. BQUILLA', '2V033' => 'CARTERA BQUILLA',
            '2V034' => 'CONTABILIDAD BQUILLA', '2V035' => 'SISTEMAS BQUILLA', '2V036' => 'COOR COMER BQUILLA',
            '2V037' => 'GERENCIA C. BAQUILLA', '2V038' => 'GASTOS DE SELECCION', '2V039' => 'CALL CENTER BQUILLA',
            '2V040' => 'COMPRAS BQUILLA', '2V041' => 'TESORERIA BQUILLA', '2V042' => 'MERCADEO BQUILLA',
            '2V043' => 'REV. FISCAL BQUILLA', '2V044' => 'JURIDICA BQUILLA', '2V045' => 'CALIDAD BQUILLA',
            '2V046' => 'LOGISTICA BQUILLA', '2V047' => 'CANAL WEB BQUILLA', '2V048' => 'SERV GRALES BQUILLA',
            '2V049' => 'SUBGERENCIA BQUILLA', '2V050' => 'GERENCIA GENERAL BQU', '2V051' => 'GERENCIA GENERAL CAL',
            '2V052' => 'GASTOS APROVECHABLES', '2VB10' => 'GASTOS COPIFAM', '2VM02' => 'MERCADEO GENERAL'
        ];

        // Obtener información de soporte desde SQL Server y agregar descripción de centro
        if ($resultado && count($resultado) > 0) {
            $connSQL = conectar();
            foreach ($resultado as &$item) {
                // Agregar descripción del centro de costo
                $centroCodigo = isset($item['KOSTL']) ? trim($item['KOSTL']) : '';
                if (isset($descripciones[$centroCodigo])) {
                    $item['KOSTL'] = $centroCodigo . ' - ' . $descripciones[$centroCodigo];
                }
                
                $logId = str_replace("'", "''", $item['LOG_ID']);
                $querySoporte = "SELECT SOPORTE, USUARIO, CONVERT(VARCHAR, FECHA_AUTORIZA, 120) AS FECHA_AUTORIZA, NOTA 
                                FROM T_AUTORIZACION_GASTOS_SAP 
                                WHERE LOG_ID = '$logId'";
                $resSoporte = mssql_query($querySoporte, $connSQL);
                
                if ($resSoporte && $rowSoporte = mssql_fetch_assoc($resSoporte)) {
                    $item['SOPORTE'] = $rowSoporte['SOPORTE'];
                    $item['USUARIO_AUTORIZA'] = $rowSoporte['USUARIO'];
                    $item['FECHA_AUTORIZA'] = $rowSoporte['FECHA_AUTORIZA'];
                    $item['NOTA'] = $rowSoporte['NOTA'];
                } else {
                    $item['SOPORTE'] = null;
                    $item['USUARIO_AUTORIZA'] = null;
                    $item['FECHA_AUTORIZA'] = null;
                    $item['NOTA'] = null;
                }
            }
            unset($item);
        }

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
    }break;

    case "U_AUTORIZACION":{
        $connHana = getHanaConnection();
        
        // Validar que el usuario tenga permisos
        $rolUsuario = isset($_SESSION['ses_RolesId']) ? intval($_SESSION['ses_RolesId']) : 0;
        $rolesAutorizados = [1, 73, 26]; // Admin, Autorizador y Contabilidad
        
        if (!in_array($rolUsuario, $rolesAutorizados)) {
            echo json_encode(['ok' => false, 'msg' => 'No tiene permisos para autorizar']);
            break;
        }
        
        $idAutorizar = $_POST['idAutorizar'];
        $idAutorizar = str_replace("'", "''", $idAutorizar); // Sanitizar
        
        // Obtener datos del registro para validar porcentaje
        $queryRegistro = "SELECT * FROM ZFIT_AUTH_PRES WHERE LOG_ID = '$idAutorizar'";
        $registro = getHanaArray($queryRegistro);
        
        if (!$registro || count($registro) == 0) {
            echo json_encode(['ok' => false, 'msg' => 'Registro no encontrado']);
            break;
        }
        
        $presupuesto = floatval($registro[0]['PRESUPUESTO']);
        $ejecutado = floatval($registro[0]['EJECUTADO']);
        $sobregasto = $ejecutado - $presupuesto;
        $porcentajeSobregasto = $presupuesto > 0 ? ($sobregasto / $presupuesto) * 100 : 0;
        
        // Validar si requiere autorización de Gerencia General (> 20%)
        if ($porcentajeSobregasto > 20) {
            echo json_encode([
                'ok' => false, 
                'msg' => 'Este item supera el 20% de sobregasto. Requiere cargue de correo avalado por Gerencia General',
                'requiere_documento' => true,
                'porcentaje' => round($porcentajeSobregasto, 2)
            ]);
            break;
        }
        
        // Autorización directa (≤ 20%)
        $usuarioAutoriza = $_SESSION['ses_Login'];
        $nota = isset($_POST['nota']) ? $_POST['nota'] : '';
        $nota = str_replace("'", "''", $nota); // Sanitizar
        
        // 1. Actualizar estado en HANA (solo campo ESTADO)
        $queryHana = "UPDATE ZFIT_AUTH_PRES SET ESTADO = 'A' WHERE LOG_ID = '$idAutorizar'";
        $updateHana = odbc_exec($connHana, $queryHana);

        if ($updateHana) {
            // 2. Insertar auditoría en SQL Server con NOTA
            $connSQL = conectar();
            $querySql = "INSERT INTO T_AUTORIZACION_GASTOS_SAP (LOG_ID, USUARIO_AUTORIZA, FECHA_AUTORIZA, USUARIO, NOTA) 
                        VALUES ('$idAutorizar', '$usuarioAutoriza', GETDATE(), '$usuarioAutoriza', '$nota')";
            $insertSQL = mssql_query($querySql, $connSQL);
            
            if ($insertSQL) {
                echo json_encode([
                    'ok' => true, 
                    'msg' => 'Item autorizado correctamente',
                    'porcentaje' => round($porcentajeSobregasto, 2)
                ]);
            } else {
                echo json_encode([
                    'ok' => false, 
                    'msg' => 'Error al guardar auditoría en SQL Server'
                ]);
            }
        } else {
            $errorMsg = odbc_errormsg($connHana);
            $errorCode = odbc_error($connHana);
            echo json_encode([
                'ok' => false, 
                'msg' => 'Error al autorizar el item en HANA',
                'error_odbc' => $errorMsg,
                'error_code' => $errorCode,
                'query' => $queryHana
            ]);
        }
    }break;

    case "U_AUTORIZACION_NIVEL2":{
        $connHana = getHanaConnection();
        
        // Validar que el usuario tenga permisos (solo Admin o Contabilidad)
        $rolUsuario = isset($_SESSION['ses_RolesId']) ? intval($_SESSION['ses_RolesId']) : 0;
        $rolesAutorizados = [1, 26]; // Admin y Contabilidad
        
        if (!in_array($rolUsuario, $rolesAutorizados)) {
            echo json_encode(['ok' => false, 'msg' => 'No tiene permisos para autorización nivel 2']);
            break;
        }
        
        $idAutorizar = isset($_POST['idAutorizar']) ? $_POST['idAutorizar'] : '';
        $idAutorizar = str_replace("'", "''", $idAutorizar);
        $usuarioAutoriza = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : 'SISTEMA';
        $nota = isset($_POST['nota']) ? $_POST['nota'] : '';
        $nota = str_replace("'", "''", $nota);
        
        // Validar que se haya subido un archivo
        if (!isset($_FILES['soporte']) || $_FILES['soporte']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['ok' => false, 'msg' => 'Debe adjuntar el soporte de autorización']);
            break;
        }
        
        // Validar extensión del archivo
        $archivo = $_FILES['soporte'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png'];
        
        if (!in_array($extension, $extensionesPermitidas)) {
            echo json_encode(['ok' => false, 'msg' => 'Solo se permiten archivos PDF, JPG, JPEG o PNG']);
            break;
        }
        
        // Crear directorio si no existe (dentro del proyecto adg)
        $directorioDestino = '../uploads/autorizacion_gastos/';
        if (!file_exists($directorioDestino)) {
            @mkdir($directorioDestino, 0777, true);
        }
        
        // Nombre del archivo: LOG_ID_timestamp.extension (para evitar conflictos)
        $timestamp = date('YmdHis');
        $nombreArchivo = $idAutorizar . '_' . $timestamp . '.' . $extension;
        $rutaCompleta = $directorioDestino . $nombreArchivo;
        $rutaBD = 'adg/uploads/autorizacion_gastos/' . $nombreArchivo;
        
        // Mover archivo
        if (!@move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
            echo json_encode(['ok' => false, 'msg' => 'Error al subir el archivo. Verifique permisos del directorio.']);
            break;
        }
        
        // 1. Actualizar estado en HANA
        $queryHana = "UPDATE ZFIT_AUTH_PRES SET ESTADO = 'A' WHERE LOG_ID = '$idAutorizar'";
        $updateHana = @odbc_exec($connHana, $queryHana);
        
        if ($updateHana) {
            // 2. Insertar auditoría en SQL Server con soporte y NOTA
            $connSQL = conectar();
            $querySql = "INSERT INTO T_AUTORIZACION_GASTOS_SAP (LOG_ID, USUARIO_AUTORIZA, FECHA_AUTORIZA, SOPORTE, USUARIO, NOTA) 
                        VALUES ('$idAutorizar', '$usuarioAutoriza', GETDATE(), '$rutaBD', '$usuarioAutoriza', '$nota')";
            $insertSQL = @mssql_query($querySql, $connSQL);
            
            if ($insertSQL) {
                echo json_encode([
                    'ok' => true, 
                    'msg' => 'Item autorizado correctamente con soporte nivel 2'
                ]);
            } else {
                @unlink($rutaCompleta);
                echo json_encode(['ok' => false, 'msg' => 'Error al guardar auditoría en SQL Server']);
            }
        } else {
            @unlink($rutaCompleta);
            $errorMsg = @odbc_errormsg($connHana);
            echo json_encode(['ok' => false, 'msg' => 'Error al autorizar en HANA: ' . $errorMsg]);
        }
    }break;

    case "U_RECHAZAR":{
        $connHana = getHanaConnection();
        
        // Validar que el usuario tenga permisos
        $rolUsuario = isset($_SESSION['ses_RolesId']) ? intval($_SESSION['ses_RolesId']) : 0;
        $rolesAutorizados = [1, 73, 26]; // Admin, Autorizador y Contabilidad
        
        if (!in_array($rolUsuario, $rolesAutorizados)) {
            echo json_encode(['ok' => false, 'msg' => 'No tiene permisos para rechazar']);
            break;
        }
        
        $idRechazar = isset($_POST['idRechazar']) ? $_POST['idRechazar'] : '';
        $idRechazar = str_replace("'", "''", $idRechazar);
        $usuarioRechaza = isset($_SESSION['ses_Login']) ? $_SESSION['ses_Login'] : 'SISTEMA';
        $nota = isset($_POST['nota']) ? $_POST['nota'] : '';
        $nota = str_replace("'", "''", $nota);
        
        if (empty($idRechazar)) {
            echo json_encode(['ok' => false, 'msg' => 'ID de registro no proporcionado']);
            break;
        }
        
        // 1. Actualizar estado en HANA a 'R' (Rechazado)
        $queryHana = "UPDATE ZFIT_AUTH_PRES SET ESTADO = 'R' WHERE LOG_ID = '$idRechazar'";
        $updateHana = @odbc_exec($connHana, $queryHana);
        
        if ($updateHana) {
            // 2. Insertar o actualizar auditoría en SQL Server
            $notaCompleta = 'RECHAZADO: ' . $nota;
            $notaCompleta = str_replace("'", "''", $notaCompleta);
            
            // Verificar si ya existe el registro
            $queryCheck = "SELECT COUNT(*) AS EXISTE FROM T_AUTORIZACION_GASTOS_SAP WHERE LOG_ID = '$idRechazar'";
            $resCheck = mssql_query($queryCheck);
            $rowCheck = mssql_fetch_assoc($resCheck);
            
            if ($rowCheck && $rowCheck['EXISTE'] > 0) {
                // UPDATE si ya existe
                $querySql = "UPDATE T_AUTORIZACION_GASTOS_SAP SET 
                            USUARIO_AUTORIZA = '$usuarioRechaza', 
                            FECHA_AUTORIZA = GETDATE(), 
                            USUARIO = '$usuarioRechaza', 
                            NOTA = '$notaCompleta' 
                            WHERE LOG_ID = '$idRechazar'";
            } else {
                // INSERT si no existe
                $querySql = "INSERT INTO T_AUTORIZACION_GASTOS_SAP (LOG_ID, USUARIO_AUTORIZA, FECHA_AUTORIZA, USUARIO, NOTA) 
                            VALUES ('$idRechazar', '$usuarioRechaza', GETDATE(), '$usuarioRechaza', '$notaCompleta')";
            }
            
            $insertSQL = mssql_query($querySql);
            
            if ($insertSQL) {
                echo json_encode([
                    'ok' => true, 
                    'msg' => 'Item rechazado correctamente'
                ]);
            } else {
                $errorSQL = mssql_get_last_message();
                echo json_encode([
                    'ok' => false, 
                    'msg' => 'Error al guardar auditoría en SQL Server: ' . $errorSQL
                ]);
            }
        } else {
            $errorMsg = @odbc_errormsg($connHana);
            echo json_encode(['ok' => false, 'msg' => 'Error al rechazar en HANA: ' . $errorMsg]);
        }
    }break;
    
    default:{
        echo json_encode(array('success' => false, 'error' => 'Operación no válida'));
    }break;
}
?>
