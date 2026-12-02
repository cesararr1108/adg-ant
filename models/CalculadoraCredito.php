<?php

ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('mssql.min_error_severity', 1);
ini_set('mssql.min_message_severity', 1);
header('Content-Type: application/json; charset=utf-8');

session_start();
require_once('funciones.php');
conectar();

// Escapa comillas simples para evitar romper la consulta (estilo legacy con concatenacion)
function escaparSqlCalc($valor) {
    return str_replace("'", "''", trim($valor));
}

// Normaliza decimales con coma (formato es-CO del frontend, ej. '1,1')
// a punto ('1.1') y quita el signo % (ej. '70%'), para que SQL Server
// pueda convertirlos a NUMERIC/DECIMAL. Solo aplica a valores que son
// exactamente un numero (con coma o punto decimal, con o sin %).
function normalizarDecimalCalc($valor) {
    $valor = trim($valor);
    if (preg_match('/^-?\d+([.,]\d+)?%?$/', $valor)) {
        return str_replace(array(',', '%'), array('.', ''), $valor);
    }
    return $valor;
}

// Indica si un valor ya normalizado es un numero valido para columnas NUMERIC/INT.
function esNumericoCalc($valor) {
    return preg_match('/^-?\d+(\.\d+)?$/', trim($valor)) === 1;
}

function ejecutarGuardadoCalc($queryInsert) {
    // Capturar warnings de PHP (el driver mssql emite warnings con los mensajes
    // reales de SQL Server antes de "The statement has been terminated").
    $erroresCapturados = array();
    set_error_handler(function ($errno, $errstr) use (&$erroresCapturados) {
        $erroresCapturados[] = $errstr;
        return true;
    });

    // El INSERT lleva OUTPUT INSERTED.id: devuelve el ID en un unico result set,
    // sin depender de SCOPE_IDENTITY ni del mensaje "rows affected" (que con el
    // driver mssql hacia que el segundo guardado no devolviera identificador).
    $lote = "SET NOCOUNT ON; " . $queryInsert;
    $resultado = mssql_query($lote);

    restore_error_handler();

    if ($resultado === false) {
        $ultimoMsg = mssql_get_last_message();
        $todosErrores = !empty($erroresCapturados)
            ? implode(' | ', $erroresCapturados)
            : $ultimoMsg;
        error_log('CalculadoraCredito ERROR SQL: ' . $todosErrores . ' | QUERY: ' . $lote);
        return array('ok' => false, 'id' => null, 'msg' => 'No fue posible guardar: ' . $todosErrores);
    }

    $idEncontrado = null;
    $fila = @mssql_fetch_assoc($resultado);
    if ($fila && isset($fila['id']) && $fila['id'] !== null && $fila['id'] !== '') {
        $idEncontrado = intval($fila['id']);
    }
    @mssql_free_result($resultado);

    if ($idEncontrado === null) {
        error_log('CalculadoraCredito: INSERT sin ID | QUERY: ' . $lote);
        return array('ok' => false, 'id' => null, 'msg' => 'El análisis no devolvió un identificador');
    }

    return array('ok' => true, 'id' => $idEncontrado, 'msg' => 'Análisis guardado');
}

// Limpiar cualquier output previo (warnings, notices) antes del JSON
ob_end_clean();

// Shutdown handler para capturar errores fatales y devolver JSON valido
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR))) {
        if (ob_get_level()) ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('ok' => false, 'msg' => 'Error interno: ' . $error['message']));
    }
});

switch($_POST["op"]) {
    case 'G_DATOS_TERCERO':
        $organizacion = $_SESSION['ses_NumOrg'];
        $codigo = escaparSqlCalc($_POST['codigo']);

        $query = "SELECT TOP 20
            T.CODIGO_SAP,
            T.NOMBRES,
            T.RAZON_COMERCIAL,
            T.NIT,
            O.OFICINA_VENTAS,
            V.DESCRIPCION AS REGIONAL,
            T.CUPO_CREDITO,
            C.DIAS
        FROM T_TERCEROS T
        INNER JOIN T_TERCEROS_ORGANIZACION O
            ON T.CODIGO_SAP = O.CODIGO_SAP
            AND O.CANAL_DISTRIBUCION = '10'
            AND O.ORGANIZACION_VENTAS = '$organizacion'
        INNER JOIN T_CONDICIONES_PAGO C
            ON O.CONDICION_PAGO = C.CONDICION
        INNER JOIN T_OFICINAS_VENTAS V
            ON O.OFICINA_VENTAS = V.OFICINA_VENTAS
        WHERE (
            T.CODIGO_SAP LIKE '$codigo%'
            OR T.NOMBRES LIKE '%$codigo%'
        )
        ORDER BY T.NOMBRES;";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_COMPRAS_TERCERO':
        // Promedio de compras (HANA BKPF/BSEG) - misma consulta del modulo 0423:
        // - Documentos BLART IN ('RV','DA')
        // - Ultimos 4 meses completos (excluye mes en curso) + 4 meses previos
        // - DMBTR * 100 para igualar escala con FBL5N; signo SHKZG: S suma, H resta
        $organizacion = $_SESSION['ses_NumOrg'];
        $codigo = escaparSqlCalc($_POST['codigo']);

        $query = "WITH params AS (
            SELECT
                '$organizacion' AS vkorg,
                '$codigo' AS kunnr,
                '400' AS mandt,
                TO_DATE(TO_VARCHAR(CURRENT_DATE, 'YYYYMM') || '01', 'YYYYMMDD') AS mes_actual
            FROM DUMMY
        ),
        fechas AS (
            SELECT
                vkorg,
                kunnr,
                mandt,
                mes_actual,
                TO_VARCHAR(ADD_MONTHS(mes_actual, -8), 'YYYYMMDD') AS fc_ini,
                TO_VARCHAR(mes_actual, 'YYYYMMDD') AS fc_fin
            FROM params
        )
        SELECT
            COALESCE(SUM(CASE WHEN c.mes >= ADD_MONTHS((SELECT mes_actual FROM fechas), -4) THEN c.total_mes ELSE 0 END) / 4.0, 0) AS PROMEDIOULTIMOS4MESES,
            COALESCE(SUM(CASE WHEN c.mes <  ADD_MONTHS((SELECT mes_actual FROM fechas), -4) THEN c.total_mes ELSE 0 END) / 4.0, 0) AS PROMEDIO4MESESPREVIOS
        FROM (
            SELECT
                TO_DATE(SUBSTRING(bk.BLDAT, 1, 6) || '01', 'YYYYMMDD') AS mes,
                SUM(CASE WHEN bs.SHKZG = 'S' THEN bs.DMBTR * 100 ELSE -bs.DMBTR * 100 END) AS total_mes
            FROM BKPF bk
            JOIN BSEG bs ON bk.MANDT = bs.MANDT
                AND bk.BUKRS = bs.BUKRS
                AND bk.BELNR = bs.BELNR
                AND bk.GJAHR = bs.GJAHR
                AND bs.KOART = 'D'
            WHERE bk.MANDT = (SELECT mandt FROM fechas)
                AND bk.BUKRS = (SELECT vkorg FROM fechas)
                AND bk.BLDAT >= (SELECT fc_ini FROM fechas)
                AND bk.BLDAT < (SELECT fc_fin FROM fechas)
                AND LTRIM(bs.KUNNR, '0') = LTRIM((SELECT kunnr FROM fechas), '0')
                AND bk.BLART IN ('RV', 'DA')
            GROUP BY TO_DATE(SUBSTRING(bk.BLDAT, 1, 6) || '01', 'YYYYMMDD')
        ) c;";

        $resultado = generarArrayHana($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_CARTERA':
        // Indica si el tercero NO tiene cartera vencida (> 5 dias).
        // Consulta HANA (BSID = partidas abiertas), misma logica del modulo 0423:
        // vencimiento = ZFBDT + GREATEST(ZTAG1,ZTAG2,ZTAG3).
        $organizacion = $_SESSION['ses_NumOrg'];
        $codigo = escaparSqlCalc($_POST['codigo']);

        $query = "SELECT
            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM BSID bs
                    LEFT JOIN T052 cp
                        ON cp.MANDT = '400'
                       AND cp.ZTERM = bs.ZTERM
                    WHERE bs.MANDT = '400'
                      AND bs.BUKRS = '$organizacion'
                      AND bs.KUNNR = LPAD('$codigo', 10, '0')
                      AND bs.BLART IN ('RV', 'ND', 'DA')
                      AND CASE WHEN bs.SHKZG = 'S' THEN bs.DMBTR ELSE (-bs.DMBTR) END > 0
                      AND DAYS_BETWEEN(
                            ADD_DAYS(
                                TO_DATE(
                                    CASE
                                        WHEN bs.ZFBDT IS NOT NULL AND bs.ZFBDT <> '00000000'
                                        THEN bs.ZFBDT
                                        ELSE bs.BLDAT
                                    END,
                                    'YYYYMMDD'
                                ),
                                CAST(GREATEST(
                                    COALESCE(cp.ZTAG1, 0),
                                    COALESCE(cp.ZTAG2, 0),
                                    COALESCE(cp.ZTAG3, 0)
                                ) AS INTEGER)
                            ),
                            CURRENT_DATE
                          ) > 5
                )
                THEN 'NO'
                ELSE 'SI'
            END AS SIN_CARTERA_VENCIDA_5_DIAS
        FROM DUMMY;";

        $resultado = generarArrayHana($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_CICLOS':
        // Ciclos de pago del cliente (HANA) - version corregida del modulo 0423:
        // GREATEST(ZTAG1,ZTAG2,ZTAG3), sin EXISTS costoso, LEFT JOIN T052.
        $organizacion = $_SESSION['ses_NumOrg'];
        $codigo = escaparSqlCalc($_POST['codigo']);

        $query = "WITH
        params AS (
            SELECT '$organizacion' AS vkorg,
                   '10' AS vtweg,
                   '400' AS mandt,
                   'S' AS spras,
                   'RV' AS blart_filter,
                   '$codigo' AS kunnr,
                   TO_VARCHAR(ADD_YEARS(CURRENT_DATE, -2), 'YYYYMMDD') AS fc_ini,
                   TO_VARCHAR(CURRENT_DATE, 'YYYYMMDD') AS fc_fin
            FROM DUMMY
        ),
        dias_cliente AS (
            SELECT
                C.KUNNR,
                C.BUKRS,
                C.ZTERM,
                CAST(GREATEST(
                    COALESCE(T.ZTAG1, 0),
                    COALESCE(T.ZTAG2, 0),
                    COALESCE(T.ZTAG3, 0)
                ) AS INTEGER) + 5 AS DIAS
            FROM KNB1 C
            INNER JOIN T052 T ON C.ZTERM = T.ZTERM
            WHERE C.BUKRS = (SELECT vkorg FROM params)
                AND C.KUNNR = LPAD((SELECT kunnr FROM params), 10, '0')
        ),
        zonas AS (
            SELECT kv.KUNNR
            FROM (
                SELECT MANDT, KUNNR,
                    ROW_NUMBER() OVER (PARTITION BY KUNNR ORDER BY SPART, BZIRK, PLTYP, ZTERM) AS rn
                FROM KNVV
                WHERE MANDT = (SELECT mandt FROM params)
                    AND VKORG = (SELECT vkorg FROM params)
                    AND VTWEG = (SELECT vtweg FROM params)
            ) kv
            WHERE kv.rn = 1
        ),
        facturas_raw AS (
            SELECT
                bk.BUKRS,
                bk.BELNR,
                bk.GJAHR,
                bs.KUNNR AS KUNNR_RAW,
                LTRIM(bs.KUNNR, '0') AS KUNNR,
                bk.BLART,
                TO_DATE(bk.BLDAT, 'YYYYMMDD') AS FECHA_REALIZACION,
                ADD_DAYS(
                    TO_DATE(
                        CASE
                            WHEN bs.ZFBDT IS NOT NULL AND RTRIM(bs.ZFBDT) <> '' AND bs.ZFBDT <> '00000000'
                            THEN bs.ZFBDT
                            ELSE bk.BLDAT
                        END,
                        'YYYYMMDD'
                    ),
                    CAST(GREATEST(
                        COALESCE(CP.ZTAG1, 0),
                        COALESCE(CP.ZTAG2, 0),
                        COALESCE(CP.ZTAG3, 0)
                    ) AS INTEGER) + 5
                ) AS FECHA_VENCIMIENTO,
                bs.DMBTR AS IMPORTE
            FROM BKPF bk
            JOIN BSEG bs
                ON bk.MANDT = bs.MANDT
                AND bk.BUKRS = bs.BUKRS
                AND bk.BELNR = bs.BELNR
                AND bk.GJAHR = bs.GJAHR
                AND bs.KOART = 'D'
            INNER JOIN T052 AS CP
                ON CP.MANDT = '400' AND CP.ZTERM = bs.ZTERM
            WHERE bk.MANDT = (SELECT mandt FROM params)
                AND bk.BUKRS = (SELECT vkorg FROM params)
                AND bk.BLDAT BETWEEN (SELECT fc_ini FROM params) AND (SELECT fc_fin FROM params)
                AND bs.KUNNR IN (SELECT KUNNR FROM zonas)
                AND ((SELECT blart_filter FROM params) = ''
                    OR bk.BLART = (SELECT blart_filter FROM params))
                AND ((SELECT kunnr FROM params) = ''
                    OR LTRIM(bs.KUNNR, '0') = LTRIM((SELECT kunnr FROM params), '0'))
        ),
        bsad_aug AS (
            SELECT bd.BUKRS, bd.KUNNR, bd.BELNR, bd.GJAHR, MIN(bd.AUGBL) AS augbl
            FROM BSAD bd
            WHERE bd.MANDT = (SELECT mandt FROM params)
                AND bd.BUKRS = (SELECT vkorg FROM params)
                AND bd.KUNNR IN (SELECT KUNNR FROM zonas)
                AND EXISTS (
                    SELECT 1 FROM facturas_raw f
                    WHERE f.BUKRS = bd.BUKRS
                        AND f.KUNNR_RAW = bd.KUNNR
                        AND f.GJAHR = bd.GJAHR
                        AND f.BELNR = bd.BELNR
                )
            GROUP BY bd.BUKRS, bd.KUNNR, bd.BELNR, bd.GJAHR
        ),
        valut_pago AS (
            SELECT f.BUKRS, f.GJAHR, f.BELNR, MIN(bp.VALUT) AS valut
            FROM facturas_raw f
            JOIN bsad_aug bd
                ON bd.BUKRS = f.BUKRS
                AND bd.KUNNR = f.KUNNR_RAW
                AND bd.BELNR = f.BELNR
                AND bd.GJAHR = f.GJAHR
            LEFT JOIN BSEG bp
                ON bp.MANDT = (SELECT mandt FROM params)
                AND bp.BUKRS = f.BUKRS
                AND bp.BELNR = bd.augbl
                AND bp.VALUT IS NOT NULL
                AND RTRIM(bp.VALUT) <> ''
                AND bp.VALUT <> '00000000'
            GROUP BY f.BUKRS, f.GJAHR, f.BELNR
        ),
        facturas AS (
            SELECT
                f.*,
                CASE
                    WHEN vp.valut IS NOT NULL AND RTRIM(vp.valut) <> '' AND vp.valut <> '00000000'
                    THEN TO_DATE(vp.valut, 'YYYYMMDD')
                    ELSE NULL
                END AS FECHA_PAGO
            FROM facturas_raw f
            LEFT JOIN valut_pago vp
                ON vp.BUKRS = f.BUKRS
                AND vp.GJAHR = f.GJAHR
                AND vp.BELNR = f.BELNR
        ),
        digitos AS (
            SELECT 0 AS D FROM DUMMY UNION ALL SELECT 1 FROM DUMMY UNION ALL SELECT 2 FROM DUMMY
            UNION ALL SELECT 3 FROM DUMMY UNION ALL SELECT 4 FROM DUMMY UNION ALL SELECT 5 FROM DUMMY
            UNION ALL SELECT 6 FROM DUMMY UNION ALL SELECT 7 FROM DUMMY UNION ALL SELECT 8 FROM DUMMY
            UNION ALL SELECT 9 FROM DUMMY
        ),
        numeros AS (
            SELECT d1.D + (d2.D * 10) + (d3.D * 100) AS N
            FROM digitos d1
            CROSS JOIN digitos d2
            CROSS JOIN digitos d3
        ),
        ciclos AS (
            SELECT
                n.N + 1 AS CICLO_NUM,
                ADD_DAYS(CURRENT_DATE, -1 * n.N * dc.DIAS) AS CICLO_FIN,
                ADD_DAYS(CURRENT_DATE, -1 * (n.N + 1) * dc.DIAS + 1) AS CICLO_INI
            FROM numeros n
            CROSS JOIN dias_cliente dc
            WHERE ADD_DAYS(CURRENT_DATE, -1 * (n.N + 1) * dc.DIAS + 1)
                >= TO_DATE((SELECT fc_ini FROM params), 'YYYYMMDD')
        ),
        facturas_ciclo AS (
            SELECT
                f.*,
                c.CICLO_NUM,
                c.CICLO_INI,
                c.CICLO_FIN,
                CASE
                    WHEN f.FECHA_VENCIMIENTO >= COALESCE(f.FECHA_PAGO, CURRENT_DATE) THEN 0
                    ELSE 1
                END AS MORA_FLAG,
                CASE
                    WHEN f.FECHA_VENCIMIENTO < COALESCE(f.FECHA_PAGO, CURRENT_DATE)
                    THEN DAYS_BETWEEN(f.FECHA_VENCIMIENTO, COALESCE(f.FECHA_PAGO, CURRENT_DATE))
                    ELSE 0
                END AS DIAS_MORA_FACTURA
            FROM facturas f
            INNER JOIN ciclos c
                ON f.FECHA_REALIZACION BETWEEN c.CICLO_INI AND c.CICLO_FIN
        )
        SELECT
            CICLO_NUM,
            TO_VARCHAR(CICLO_INI, 'DD.MM.YYYY') AS CICLO_DESDE,
            TO_VARCHAR(CICLO_FIN, 'DD.MM.YYYY') AS CICLO_HASTA,
            COUNT(*) AS TOTAL_FACTURAS,
            SUM(CASE WHEN MORA_FLAG = 1 THEN 1 ELSE 0 END) AS FACTURAS_CON_MORA,
            SUM(CASE WHEN MORA_FLAG = 0 THEN 1 ELSE 0 END) AS FACTURAS_SIN_MORA,
            SUM(DIAS_MORA_FACTURA) AS TOTAL_DIAS_MORA,
            CASE
                WHEN SUM(CASE WHEN MORA_FLAG = 1 THEN 1 ELSE 0 END) > 0
                THEN '1'
                ELSE '0'
            END AS ESTADO_CICLO,
            CASE
                WHEN SUM(CASE WHEN MORA_FLAG = 1 THEN 1 ELSE 0 END) > 0
                THEN 'CICLO CON MORA'
                ELSE 'CICLO SIN MORA'
            END AS ESTADO_CICLO_TEXT
        FROM facturas_ciclo
        GROUP BY CICLO_NUM, CICLO_INI, CICLO_FIN
        ORDER BY CICLO_NUM;";

        $resultado = generarArrayHana($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_DETALLE_CICLOS':
        // Detalle de facturas de los ciclos (HANA) - version corregida del modulo 0423:
        // 1. LEFT JOIN T052 (no descartar facturas sin ZTERM)
        // 2. GREATEST(ZTAG1,ZTAG2,ZTAG3)
        // 3-4. BUZEI en bsad_aug y valut_pago
        // 5. FECHA_PAGO diferenciada por BLART (ND/DA usa AUGDT)
        // 6. BLART IN ('RV','DZ','ND','DA')
        $organizacion = $_SESSION['ses_NumOrg'];
        $codigo = escaparSqlCalc($_POST['codigo']);

        $query = "WITH
        params AS (
            SELECT '$organizacion' AS vkorg,
                   '10' AS vtweg,
                   TO_VARCHAR(
                       ADD_MONTHS(TO_DATE(TO_VARCHAR(CURRENT_DATE, 'YYYYMM') || '01', 'YYYYMMDD'), -15),
                       'YYYYMMDD'
                   ) AS fc_ini,
                   TO_VARCHAR(CURRENT_DATE, 'YYYYMMDD') AS fc_fin,
                   '400' AS mandt,
                   'S' AS spras,
                   '$codigo' AS kunnr
            FROM DUMMY
        ),
        zonas AS (
            SELECT kv.KUNNR
            FROM (
                SELECT MANDT, KUNNR,
                    ROW_NUMBER() OVER (PARTITION BY KUNNR ORDER BY SPART, BZIRK, PLTYP, ZTERM) AS rn
                FROM KNVV
                WHERE MANDT = (SELECT mandt FROM params)
                    AND VKORG = (SELECT vkorg FROM params)
                    AND VTWEG = (SELECT vtweg FROM params)
            ) kv
            WHERE kv.rn = 1
        ),
        conta AS (
            SELECT bk.BUKRS, bk.BELNR, bk.GJAHR,
                bk.BLART, bk.BLDAT, bk.XBLNR,
                bs.KUNNR, bs.FILKD, bs.DMBTR,
                bs.BUZEI, bs.AUGDT, bs.ZTERM, bs.ZBD3T, bs.ZFBDT
            FROM BKPF bk
            JOIN BSEG bs
                ON bk.MANDT = bs.MANDT
                AND bk.BUKRS = bs.BUKRS
                AND bk.BELNR = bs.BELNR
                AND bk.GJAHR = bs.GJAHR
                AND bs.KOART = 'D'
            WHERE bk.MANDT = (SELECT mandt FROM params)
                AND bk.BUKRS = (SELECT vkorg FROM params)
                AND bk.BLDAT BETWEEN (SELECT fc_ini FROM params) AND (SELECT fc_fin FROM params)
                AND bs.KUNNR IN (SELECT KUNNR FROM zonas)
                AND bk.BLART IN ('RV', 'DZ', 'ND', 'DA')
                AND ((SELECT kunnr FROM params) = ''
                    OR LTRIM(bs.KUNNR, '0') = LTRIM((SELECT kunnr FROM params), '0'))
        ),
        bsad_aug AS (
            SELECT
                bd.BUKRS,
                bd.KUNNR,
                bd.BELNR,
                bd.GJAHR,
                bd.BUZEI,
                MIN(bd.AUGBL) AS augbl
            FROM BSAD bd
            WHERE bd.MANDT = (SELECT mandt FROM params)
                AND bd.BUKRS = (SELECT vkorg FROM params)
                AND bd.KUNNR IN (SELECT KUNNR FROM zonas)
            GROUP BY bd.BUKRS, bd.KUNNR, bd.BELNR, bd.GJAHR, bd.BUZEI
        ),
        valut_pago AS (
            SELECT
                c.BUKRS,
                c.GJAHR,
                c.BELNR,
                c.BUZEI,
                MIN(bp.VALUT) AS valut
            FROM conta c
            JOIN bsad_aug bd
                ON bd.BUKRS = c.BUKRS
                AND bd.KUNNR = c.KUNNR
                AND bd.BELNR = c.BELNR
                AND bd.GJAHR = c.GJAHR
                AND bd.BUZEI = c.BUZEI
            LEFT JOIN BSEG bp
                ON bp.MANDT = (SELECT mandt FROM params)
                AND bp.BUKRS = c.BUKRS
                AND bp.BELNR = bd.augbl
                AND bp.VALUT IS NOT NULL
                AND bp.VALUT <> '00000000'
            GROUP BY c.BUKRS, c.GJAHR, c.BELNR, c.BUZEI
        ),
        t052_cli AS (
            SELECT
                CP.ZTERM,
                CAST(GREATEST(
                    COALESCE(CP.ZTAG1, 0),
                    COALESCE(CP.ZTAG2, 0),
                    COALESCE(CP.ZTAG3, 0)
                ) AS INT) AS DIAS_ZTERM
            FROM T052 CP
            WHERE CP.MANDT = '400'
        ),
        base_calc AS (
            SELECT
                c.*,
                COALESCE(CP.DIAS_ZTERM, 0) AS DIAS_ZTERM_CALC,
                ADD_DAYS(
                    TO_DATE(
                        CASE
                            WHEN c.ZFBDT IS NOT NULL AND c.ZFBDT <> '00000000'
                            THEN c.ZFBDT
                            ELSE c.BLDAT
                        END,
                        'YYYYMMDD'
                    ),
                    COALESCE(CP.DIAS_ZTERM, 0)
                ) AS FECHA_VENCIMIENTO_D,
                CASE
                    WHEN c.BLART IN ('ND', 'DA') THEN
                        CASE
                            WHEN c.AUGDT IS NOT NULL AND c.AUGDT <> '00000000'
                            THEN TO_DATE(c.AUGDT, 'YYYYMMDD')
                            ELSE NULL
                        END
                    WHEN vp.valut IS NULL THEN NULL
                    ELSE TO_DATE(vp.valut, 'YYYYMMDD')
                END AS FECHA_PAGO_D
            FROM conta c
            LEFT JOIN t052_cli CP ON CP.ZTERM = c.ZTERM
            LEFT JOIN valut_pago vp
                ON vp.BUKRS = c.BUKRS
                AND vp.GJAHR = c.GJAHR
                AND vp.BELNR = c.BELNR
                AND vp.BUZEI = c.BUZEI
        )
        SELECT
            bc.BUKRS,
            bc.BELNR,
            bc.GJAHR,
            LTRIM(bc.KUNNR, '0') AS KUNNR,
            k1.NAME1 AS NOMBRE_CLIENTE,
            LTRIM(COALESCE(NULLIF(CASE WHEN RTRIM(bc.FILKD) = '' OR bc.FILKD = '0000000000' THEN '' ELSE RTRIM(bc.FILKD) END, ''), bc.KUNNR), '0') AS PAGADOR,
            kp.NAME1 AS NOMBRE_PAGADOR,
            bc.XBLNR,
            bc.BLART,
            TO_VARCHAR(TO_DATE(bc.BLDAT, 'YYYYMMDD'), 'DD.MM.YYYY') AS FECHA_REALIZACION,
            RTRIM(bc.ZTERM) AS CONDICION_PAGO,
            bc.DIAS_ZTERM_CALC AS DIAS,
            DAYS_BETWEEN(bc.FECHA_VENCIMIENTO_D, COALESCE(bc.FECHA_PAGO_D, CURRENT_DATE)) AS DIAS_PAGO,
            CASE
                WHEN bc.ZFBDT IS NOT NULL AND bc.ZFBDT <> '00000000'
                THEN TO_VARCHAR(TO_DATE(bc.ZFBDT, 'YYYYMMDD'), 'DD.MM.YYYY')
                ELSE TO_VARCHAR(TO_DATE(bc.BLDAT, 'YYYYMMDD'), 'DD.MM.YYYY')
            END AS FECHA_BASE,
            TO_VARCHAR(bc.FECHA_VENCIMIENTO_D, 'DD.MM.YYYY') AS FECHA_VENCIMIENTO,
            CASE
                WHEN bc.FECHA_PAGO_D IS NOT NULL
                THEN TO_VARCHAR(bc.FECHA_PAGO_D, 'DD.MM.YYYY')
            END AS FECHA_PAGO,
            CASE
                WHEN bc.AUGDT IS NOT NULL AND bc.AUGDT <> '00000000'
                THEN TO_VARCHAR(TO_DATE(bc.AUGDT, 'YYYYMMDD'), 'DD.MM.YYYY')
            END AS FECHA_COMPENSACION,
            CASE
                WHEN bc.AUGDT IS NOT NULL AND bc.AUGDT <> '00000000'
                THEN 'COMPENSADA'
                ELSE 'PENDIENTE'
            END AS ESTADO,
            bc.DMBTR AS IMPORTE
        FROM base_calc bc
        LEFT JOIN KNA1 k1
            ON k1.MANDT = (SELECT mandt FROM params)
            AND k1.KUNNR = bc.KUNNR
        LEFT JOIN KNA1 kp
            ON kp.MANDT = (SELECT mandt FROM params)
            AND kp.KUNNR = COALESCE(NULLIF(CASE WHEN RTRIM(bc.FILKD) = '' OR bc.FILKD = '0000000000' THEN '' ELSE RTRIM(bc.FILKD) END, ''), bc.KUNNR)
        ORDER BY bc.BLDAT, bc.BELNR;";

        $resultado = generarArrayHana($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_MESES':
        // Fecha del ultimo cambio de limite de credito en SAP.
        // Prioridad: CDHDR/CDPOS (log de cambios). Fallback: UKMBP_CMS_SGM.LIMIT_CHG_DATE.
        $organizacion = $_SESSION['ses_NumOrg'];
        $codigo = escaparSqlCalc($_POST['codigo']);

        if ($organizacion == '1000') {
            $segmento = 'M1000';
        } elseif ($organizacion == '2000') {
            $segmento = 'R2000';
        } else {
            $segmento = 'R' . $organizacion;
        }

        $query = "SELECT MAX(H.UDATE) AS LIMIT_CHG_DATE
        FROM CDHDR H
        INNER JOIN CDPOS P
            ON H.MANDANT    = P.MANDANT
           AND H.OBJECTCLAS = P.OBJECTCLAS
           AND H.OBJECTID   = P.OBJECTID
           AND H.CHANGENR   = P.CHANGENR
        WHERE H.MANDANT = '400'
          AND P.TABNAME = 'UKMBP_CMS_SGM'
          AND P.FNAME   = 'CREDIT_LIMIT'
          AND SUBSTRING(P.TABKEY, 4, 10) = LPAD('$codigo', 10, '0')
          AND SUBSTRING(P.TABKEY, 14) = '$segmento';";

        $resultado = generarArrayHana($query, "");

        if (empty($resultado) || empty($resultado[0]['LIMIT_CHG_DATE'])) {
            // Fallback: UKMBP_CMS_SGM.LIMIT_CHG_DATE
            $query = "SELECT LIMIT_CHG_DATE
            FROM UKMBP_CMS_SGM
            WHERE CLIENT = '400'
              AND PARTNER = LPAD('$codigo', 10, '0')
              AND CREDIT_SGMNT = '$segmento';";

            $resultado = generarArrayHana($query, "");
        }

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_BUSCAR_HISTORIAL':
        $organizacion = $_SESSION['ses_NumOrg'];
        $tipo = escaparSqlCalc($_POST['tipo']);
        $codigo_sap = isset($_POST['codigo_sap']) ? escaparSqlCalc($_POST['codigo_sap']) : '';

        $tabla = ($tipo == 'AUMENTO') ? 't_calculadora_cartera_aumento' : 't_calculadora_cartera_inicial';

        $filtroCodigo = '';
        if ($codigo_sap !== '') {
            $filtroCodigo = " AND codigo_sap = '$codigo_sap'";
        }

        $query = "SELECT
            id,
            codigo_sap,
            nit,
            razon_comercial,
            nombres,
            CONVERT(VARCHAR(19), fecha_guardado, 120) AS fecha_guardado
        FROM $tabla
        WHERE organizacion = '$organizacion' $filtroCodigo
        ORDER BY fecha_guardado DESC;";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_OBTENER_ANALISIS':
        $tipo = escaparSqlCalc($_POST['tipo']);
        $id = intval($_POST['id']);

        $tabla = ($tipo == 'AUMENTO') ? 't_calculadora_cartera_aumento' : 't_calculadora_cartera_inicial';

        $query = "SELECT * FROM $tabla WHERE id = $id;";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(array('ok' => true, 'data' => $resultado[0]));
        else echo json_encode(array('ok' => false, 'data' => array()));
        break;

    case 'G_GUARDAR_ANALISIS':
        // Guarda un analisis de cupo inicial en t_calculadora_cartera_inicial
        $idUsuario = intval($_SESSION['ses_Id']);
        $datos = isset($_POST['datos']) ? $_POST['datos'] : array();

        // Cliente nuevo: puede no tener codigo SAP ni organizacion en el formulario.
        // La columna organizacion es NOT NULL: usar la organizacion de la sesion.
        if (!isset($datos['organizacion']) || trim($datos['organizacion']) === '') {
            $datos['organizacion'] = $_SESSION['ses_NumOrg'];
        }

        $columnasPermitidas = array(
            'organizacion', 'codigo_sap', 'nit', 'razon_comercial', 'nombres',
            'score1', 'score2', 'cupo_maximo', 'nivel_riesgo', 'factor_riesgo',
            'compra_mensual', 'perfil_cliente', 'plazo_pago', 'multiplicador', 'cupo_capacidad',
            'compra_proveedores', 'cupo_proveedores', 'rango_antiguedad', 'factor_antiguedad',
            'activo_corriente', 'pasivo_corriente', 'capital_trabajo', 'liquidez', 'activo_total',
            'pasivo_total', 'endeudamiento', 'ventas_netas', 'utilidad_neta', 'margen', 'calificacion',
            'factor_financiero', 'cupo_ajustado_financiero', 'cupo_ajustado_riesgo', 'cupo_ajustado_antiguedad',
            'cupo_inicial', 'rango_sugerido', 'tipo_cliente', 'rango_cupo', 'codeudor', 'avalista',
            'estado_financiero', 'hipoteca', 'revision_juridica', 'valor_comercial', 'minimo_exigido',
            'suficiencia', 'aplica_garantia'
        );

        // Columnas DECIMAL/INT en t_calculadora_cartera_inicial: si el valor no es
        // numerico (ej. 'NO APLICA'), se omite para que quede NULL y no rompa el INSERT.
        $columnasNumericas = array(
            'cupo_maximo', 'factor_riesgo', 'compra_mensual', 'multiplicador', 'cupo_capacidad',
            'compra_proveedores', 'cupo_proveedores', 'factor_antiguedad',
            'activo_corriente', 'pasivo_corriente', 'capital_trabajo', 'liquidez', 'activo_total',
            'pasivo_total', 'endeudamiento', 'ventas_netas', 'utilidad_neta', 'margen',
            'factor_financiero', 'cupo_ajustado_financiero', 'cupo_ajustado_riesgo',
            'cupo_ajustado_antiguedad', 'cupo_inicial', 'valor_comercial', 'minimo_exigido'
        );

        $columnas = array();
        $valores = array();
        foreach ($columnasPermitidas as $col) {
            if (isset($datos[$col]) && $datos[$col] !== '') {
                $valor = normalizarDecimalCalc($datos[$col]);
                if (in_array($col, $columnasNumericas) && !esNumericoCalc($valor)) {
                    continue;
                }
                $columnas[] = $col;
                $valores[] = "'" . escaparSqlCalc($valor) . "'";
            }
        }

        if (empty($columnas)) {
            echo json_encode(array('ok' => false, 'msg' => 'Sin datos validos'));
            break;
        }

        $query = "INSERT INTO t_calculadora_cartera_inicial (" . implode(', ', $columnas) . ", id_usuario, fecha_guardado)
        OUTPUT INSERTED.id AS id
        VALUES (" . implode(', ', $valores) . ", $idUsuario, GETDATE());";

        echo json_encode(ejecutarGuardadoCalc($query));
        break;

    case 'G_GUARDAR_ANALISIS_AUMENTO':
        // Guarda un analisis de aumento de cupo en t_calculadora_cartera_aumento
        $idUsuario = intval($_SESSION['ses_Id']);
        $datos = isset($_POST['datos']) ? $_POST['datos'] : array();

        // La columna organizacion es NOT NULL: usar la de la sesion si no viene.
        if (!isset($datos['organizacion']) || trim($datos['organizacion']) === '') {
            $datos['organizacion'] = $_SESSION['ses_NumOrg'];
        }

        $columnasPermitidas = array(
            'organizacion', 'codigo_sap', 'nit', 'razon_comercial', 'nombres',
            'regional', 'cupo_actual', 'plazo_pago', 'ciclos_sin_mora', 'mora_promedio',
            'score_cifin', 'promedio_ultimo', 'promedio_previo', 'exposicion_teorica',
            'fecha_ultimo_aumento', 'cupo_objetivo', 'sin_cartera', 'sin_marcaje',
            'sin_acuerdo', 'en_vigilancia', 'sin_aumento', 'razon_corriente', 'endeudamiento',
            'capital_positivo', 'utilidad_positiva', 'cumple_habilitantes', 'factor_estabilidad',
            'factor_comportamiento', 'factor_score', 'factor_utilizacion', 'factor_crecimiento',
            'indice_utilizacion', 'factor_financiero', 'numero_criterios', 'requiere_evaluacion',
            'aumento_base', 'aumento_sin_ff', 'aumento_final', 'tope_tecnico', 'aumento_sugerido',
            'nuevo_cupo', 'semaforo', 'tipo_cliente2', 'rango_cupo2', 'codeudor2', 'avalista2',
            'estado_financiero2', 'hipoteca2', 'revision2', 'minimo_exigido2', 'suficiencia2',
            'aplica_garantia2'
        );

        // Columnas DECIMAL/INT en t_calculadora_cartera_aumento: si el valor no es
        // numerico (ej. 'NO APLICA'), se omite para que quede NULL y no rompa el INSERT.
        $columnasNumericas = array(
            'cupo_actual', 'ciclos_sin_mora', 'mora_promedio', 'promedio_ultimo', 'promedio_previo',
            'exposicion_teorica', 'cupo_objetivo', 'razon_corriente', 'endeudamiento',
            'factor_estabilidad', 'factor_comportamiento', 'factor_score', 'factor_utilizacion',
            'factor_crecimiento', 'indice_utilizacion', 'factor_financiero', 'numero_criterios',
            'aumento_base', 'aumento_sin_ff', 'aumento_final', 'tope_tecnico', 'aumento_sugerido',
            'nuevo_cupo', 'minimo_exigido2'
        );

        $columnas = array();
        $valores = array();
        foreach ($columnasPermitidas as $col) {
            if (isset($datos[$col]) && $datos[$col] !== '') {
                $valor = normalizarDecimalCalc($datos[$col]);
                if ($col === 'fecha_ultimo_aumento') {
                    $partesFecha = explode('-', $valor);
                    if (count($partesFecha) !== 3 || !checkdate(intval($partesFecha[1]), intval($partesFecha[2]), intval($partesFecha[0]))) {
                        continue;
                    }
                }
                if (in_array($col, $columnasNumericas) && !esNumericoCalc($valor)) {
                    continue;
                }
                $columnas[] = $col;
                $valores[] = "'" . escaparSqlCalc($valor) . "'";
            }
        }

        if (empty($columnas)) {
            echo json_encode(array('ok' => false, 'msg' => 'Sin datos validos'));
            break;
        }

        $query = "INSERT INTO t_calculadora_cartera_aumento (" . implode(', ', $columnas) . ", id_usuario, fecha_guardado)
        OUTPUT INSERTED.id AS id
        VALUES (" . implode(', ', $valores) . ", $idUsuario, GETDATE());";

        echo json_encode(ejecutarGuardadoCalc($query));
        break;
}
