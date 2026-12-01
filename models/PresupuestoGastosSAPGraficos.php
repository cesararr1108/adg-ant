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

 function parseOficinas($raw) {
     if (is_array($raw)) {
         $raw = implode(',', $raw);
     }
     $raw = trim((string)$raw);
     if ($raw === '' || $raw === '0') {
         return [];
     }
     $parts = explode(',', $raw);
     $out = [];
     foreach ($parts as $p) {
         $p = trim($p);
         if ($p === '' || $p === '0') { continue; }
         if (preg_match('/^\d{4}$/', $p)) {
             $out[] = $p;
         }
     }
     return array_values(array_unique($out));
 }

 function quotedUniqueCentrosFromOficinas($oficinas, $centrosPorOficina) {
     $centros = [];
     foreach ($oficinas as $ofi) {
         if (!isset($centrosPorOficina[$ofi])) { continue; }
         $str = $centrosPorOficina[$ofi];
         $items = explode(',', $str);
         foreach ($items as $it) {
             $it = trim($it);
             $it = trim($it, "'\" ");
             if ($it !== '') {
                 $centros[$it] = true;
             }
         }
     }
     if (count($centros) === 0) {
         return '';
     }
     $q = [];
     foreach (array_keys($centros) as $c) {
         $q[] = "'" . str_replace("'", "''", $c) . "'";
     }
     return implode(',', $q);
 }

 function orgsFromOficinas($oficinas) {
     $orgs = [];
     foreach ($oficinas as $ofi) {
         $ofi = trim((string)$ofi);
         if ($ofi === '') { continue; }
         $first = substr($ofi, 0, 1);
         if ($first === '1' || $first === '2') {
             $orgs[$first] = true;
         }
     }
     return array_keys($orgs);
 }
 
 switch($_POST['op']){
     case "ConsultarGraficos":{
         $organizacion = isset($_POST['organizacion']) ? $_POST['organizacion'] : '0';
         $anio = isset($_POST['anio']) ? $_POST['anio'] : date('Y');
         $periodoDesde = isset($_POST['periodo_desde']) ? intval($_POST['periodo_desde']) : 1;
         $periodoHasta = isset($_POST['periodo_hasta']) ? intval($_POST['periodo_hasta']) : 1;
         $oficina = isset($_POST['oficina']) ? $_POST['oficina'] : '0';

         if($periodoDesde < 1) { $periodoDesde = 1; }
         if($periodoDesde > 12) { $periodoDesde = 12; }
         if($periodoHasta < 1) { $periodoHasta = 1; }
         if($periodoHasta > 12) { $periodoHasta = 12; }
         if($periodoDesde > $periodoHasta) {
             $tmp = $periodoDesde;
             $periodoDesde = $periodoHasta;
             $periodoHasta = $tmp;
         }
 
         if($organizacion == '0') {
             $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) IN ('1','2')";
         } else {
             $organizacion = str_replace("'", "''", $organizacion);
             $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '$organizacion'";
         }
 
         $centrosPorOficina = [
             '1100' => "'1V002','1V006','1V007','1V008','1A009','1A010','1A018','1A016','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
             '1200' => "'1V003','1V009','1V010','1V011','1V024','1V025','1V026','1V033','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
             '2100' => "'2A013','2V007','2V008','2V009','2A009','2A010','2A005','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2200' => "'2V016','2V010','2V011','2V012','2V013','2V020','2V018','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2300' => "'2CA02','2CA18','2CA16','2CA14','2CA15','2CA09','2CA10','2CA06','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2400' => "'2V032','2V046','2V037','2V031','2V039','2V033','2V040','2V038','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'"
         ];

         $filtro_centro = "";
         $oficinasSel = parseOficinas($oficina);
         if(count($oficinasSel) > 0) {
             $centroscostos = quotedUniqueCentrosFromOficinas($oficinasSel, $centrosPorOficina);
             if($centroscostos !== '') {
                 $filtro_centro = " AND SUBSTR(COSP.OBJNR, 7, 5) IN ({$centroscostos})";
             }
         }
 
         $sumaMeses = "";
         $sumaPMeses = "";
         for($i = $periodoDesde; $i <= $periodoHasta; $i++) {
             $numMes = str_pad($i, 3, '0', STR_PAD_LEFT);
             if($sumaMeses != "") {
                 $sumaMeses .= " + ";
                 $sumaPMeses .= " + ";
             }
             $sumaMeses .= "(SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
             $sumaPMeses .= "(SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
         }
 
         $connHana = getHanaConnection();
         if(!$connHana) {
             echo json_encode(['success' => false, 'error' => 'No se pudo conectar a HANA']);
             break;
         }
 
         $sql = "SELECT ({$sumaMeses}) * 100 AS TOTAL_EJECUTADO, ({$sumaPMeses}) * 100 AS TOTAL_PRESUPUESTADO
                 FROM SAPABAP1.COSP AS COSP
                 WHERE COSP.GJAHR = '{$anio}'
                 AND {$filtro_org}
                 {$filtro_centro}";
 
         $result = @odbc_exec($connHana, $sql);
 
         $totalEjecutado = 0;
         $totalPresupuestado = 0;
         $errorMsg = '';
 
         if($result) {
             if($row = odbc_fetch_array($result)) {
                 $totalEjecutado = floatval($row['TOTAL_EJECUTADO']);
                 $totalPresupuestado = floatval($row['TOTAL_PRESUPUESTADO']);
             }
         } else {
             $errorMsg = @odbc_errormsg($connHana);
         }
 
         $cumplimiento = 0;
         if($totalPresupuestado > 0) {
             $cumplimiento = ($totalEjecutado / $totalPresupuestado) * 100;
         }
 
         odbc_close($connHana);
 
         echo json_encode([
             'success' => true,
             'data' => [
                 'ejecutado' => $totalEjecutado,
                 'presupuestado' => $totalPresupuestado,
                 'cumplimiento' => round($cumplimiento, 2),
                 'periodo_desde' => $periodoDesde,
                 'periodo_hasta' => $periodoHasta,
                 'anio' => $anio
             ],
             'debug' => [
                 'sql' => $sql,
                 'error' => $errorMsg
             ]
         ]);
     }break;

     case "ConsultarDesviacionesCentrosCostos":{
         $organizacion = isset($_POST['organizacion']) ? $_POST['organizacion'] : '0';
         $anio = isset($_POST['anio']) ? $_POST['anio'] : date('Y');
         $periodoDesde = isset($_POST['periodo_desde']) ? intval($_POST['periodo_desde']) : 1;
         $periodoHasta = isset($_POST['periodo_hasta']) ? intval($_POST['periodo_hasta']) : 1;
         $oficina = isset($_POST['oficina']) ? $_POST['oficina'] : '0';

         if($periodoDesde < 1) { $periodoDesde = 1; }
         if($periodoDesde > 12) { $periodoDesde = 12; }
         if($periodoHasta < 1) { $periodoHasta = 1; }
         if($periodoHasta > 12) { $periodoHasta = 12; }
         if($periodoDesde > $periodoHasta) {
             $tmp = $periodoDesde;
             $periodoDesde = $periodoHasta;
             $periodoHasta = $tmp;
         }

         $oficinasSelTmp = parseOficinas($oficina);
         $orgsSel = orgsFromOficinas($oficinasSelTmp);
         if(count($orgsSel) > 0) {
             if(count($orgsSel) === 1) {
                 $orgOnly = str_replace("'", "''", $orgsSel[0]);
                 $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '{$orgOnly}'";
             } else {
                 $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) IN ('1','2')";
             }
         } else {
             if($organizacion == '0') {
                 $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) IN ('1','2')";
             } else {
                 $organizacion = str_replace("'", "''", $organizacion);
                 $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '$organizacion'";
             }
         }

         $centrosPorOficina = [
             '1100' => "'1V002','1V006','1V007','1V008','1A009','1A010','1A018','1A016','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
             '1200' => "'1V003','1V009','1V010','1V011','1V024','1V025','1V026','1V033','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
             '2100' => "'2A013','2V007','2V008','2V009','2A009','2A010','2A005','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2200' => "'2V016','2V010','2V011','2V012','2V013','2V020','2V018','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2300' => "'2CA02','2CA18','2CA16','2CA14','2CA15','2CA09','2CA10','2CA06','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2400' => "'2V032','2V046','2V037','2V031','2V039','2V033','2V040','2V038','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'"
         ];

         $filtro_centro = "";
         $oficinasSel = parseOficinas($oficina);
         if(count($oficinasSel) > 0) {
             $centroscostos = quotedUniqueCentrosFromOficinas($oficinasSel, $centrosPorOficina);
             if($centroscostos !== '') {
                 $filtro_centro = " AND SUBSTR(COSP.OBJNR, 7, 5) IN ({$centroscostos})";
             }
         }

         $sumEjecParts = [];
         $sumPresParts = [];
         for($i = $periodoDesde; $i <= $periodoHasta; $i++) {
             $numMes = str_pad($i, 3, '0', STR_PAD_LEFT);
             $sumEjecParts[] = "(SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
             $sumPresParts[] = "(SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
         }
         $sumaMeses = implode(' + ', $sumEjecParts);
         $sumaPMeses = implode(' + ', $sumPresParts);

         $connHana = getHanaConnection();
         if(!$connHana) {
             echo json_encode(['success' => false, 'error' => 'No se pudo conectar a HANA']);
             break;
         }

         // Consulta 1: Obtener datos de presupuesto/ejecutado
         $sql = "SELECT SUBSTR(COSP.OBJNR, 7, 5) AS CENTRO,
                       ({$sumaPMeses}) * 100 AS PRESUPUESTO,
                       ({$sumaMeses}) * 100 AS EJECUTADO
                FROM SAPABAP1.COSP AS COSP
                WHERE COSP.GJAHR = '{$anio}'
                AND {$filtro_org}
                {$filtro_centro}
                GROUP BY SUBSTR(COSP.OBJNR, 7, 5)
                ORDER BY SUBSTR(COSP.OBJNR, 7, 5)";

         $result = @odbc_exec($connHana, $sql);
         $items = [];
         $centros = [];
         $errorMsg = '';
         $rowCount = 0;
         if($result) {
             while($row = @odbc_fetch_array($result)) {
                 $pres = floatval($row['PRESUPUESTO']);
                 $ejec = floatval($row['EJECUTADO']);
                 $indicador = ($pres > 0) ? ($ejec / $pres) * 100 : 0;
                 $centro = $row['CENTRO'];
                 $centros[] = "'" . $centro . "'";
                 $items[] = [
                     'centro' => $centro,
                     'presupuesto' => $pres,
                     'ejecutado' => $ejec,
                     'indicador' => round($indicador, 2)
                 ];
                 $rowCount++;
             }
         } else {
             $errorMsg = @odbc_errormsg($connHana);
         }
         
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
         
         // Merge: agregar descripción a cada item
         foreach($items as &$item) {
             $centro = $item['centro'];
             if(isset($descripciones[$centro]) && $descripciones[$centro] !== '') {
                 $item['centro'] = $centro . ' - ' . $descripciones[$centro];
             }
         }
         unset($item);

         @odbc_close($connHana);

         echo json_encode([
             'success' => true,
             'data' => [
                 'anio' => $anio,
                 'periodo_desde' => $periodoDesde,
                 'periodo_hasta' => $periodoHasta,
                 'items' => $items
             ]
         ]);
     }break;

     case "ConsultarDesviacionNacional":{
         $organizacion = isset($_POST['organizacion']) ? $_POST['organizacion'] : '0';
         $anio = isset($_POST['anio']) ? $_POST['anio'] : date('Y');
         $periodoDesde = isset($_POST['periodo_desde']) ? intval($_POST['periodo_desde']) : 1;
         $periodoHasta = isset($_POST['periodo_hasta']) ? intval($_POST['periodo_hasta']) : 1;
         $oficinaFiltro = isset($_POST['oficina']) ? $_POST['oficina'] : '0';

         if($periodoDesde < 1) { $periodoDesde = 1; }
         if($periodoDesde > 12) { $periodoDesde = 12; }
         if($periodoHasta < 1) { $periodoHasta = 1; }
         if($periodoHasta > 12) { $periodoHasta = 12; }
         if($periodoDesde > $periodoHasta) {
             $tmp = $periodoDesde;
             $periodoDesde = $periodoHasta;
             $periodoHasta = $tmp;
         }

         if($organizacion == '0') {
             $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) IN ('1','2')";
         } else {
             $organizacion = str_replace("'", "''", $organizacion);
             $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '$organizacion'";
         }

         $mapOficinas = [
             '1100' => 'MONTERIA',
             '1200' => 'CARTAGENA',
             '2100' => 'MEDELLIN',
             '2200' => 'BOGOTA',
             '2300' => 'CALI',
             '2400' => 'BQUILLA'
         ];

         $centrosPorOficina = [
             '1100' => "'1V002','1V006','1V007','1V008','1A009','1A010','1A018','1A016','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
             '1200' => "'1V003','1V009','1V010','1V011','1V024','1V025','1V026','1V033','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
             '2100' => "'2A013','2V007','2V008','2V009','2A009','2A010','2A005','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2200' => "'2V016','2V010','2V011','2V012','2V013','2V020','2V018','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2300' => "'2CA02','2CA18','2CA16','2CA14','2CA15','2CA09','2CA10','2CA06','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
             '2400' => "'2V032','2V046','2V037','2V031','2V039','2V033','2V040','2V038','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'"
         ];

         $oficinasAConsultar = [];
         $oficinasSel = $oficinasSelTmp;
         if(count($oficinasSel) > 0) {
             $oficinasAConsultar = $oficinasSel;
         } else {
             if($organizacion == '1') {
                 $oficinasAConsultar = ['1100', '1200'];
             } elseif($organizacion == '2') {
                 $oficinasAConsultar = ['2100', '2200', '2300', '2400'];
             } else {
                 $oficinasAConsultar = ['1100', '1200', '2100', '2200', '2300', '2400'];
             }
         }

         $connHana = getHanaConnection();
         if(!$connHana) {
             echo json_encode(['success' => false, 'error' => 'No se pudo conectar a HANA']);
             break;
         }

         $resultados = [];
         $debugSqls = [];

         foreach($oficinasAConsultar as $ofi) {
             if(!isset($centrosPorOficina[$ofi])) {
                 continue;
             }
 
             $centrosList = $centrosPorOficina[$ofi];
             $filtroCentro = " AND SUBSTR(COSP.OBJNR, 7, 5) IN ({$centrosList})";

             $sumaMeses = "";
             $sumaPMeses = "";
             for($i = $periodoDesde; $i <= $periodoHasta; $i++) {
                 $numMes = str_pad($i, 3, '0', STR_PAD_LEFT);
                 if($sumaMeses != "") {
                     $sumaMeses .= " + ";
                     $sumaPMeses .= " + ";
                 }
                 $sumaMeses .= "(SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
                 $sumaPMeses .= "(SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
             }

             $sqlBase = "SELECT ({$sumaMeses}) * 100 AS EJECUTADO, ({$sumaPMeses}) * 100 AS PRES_BASE
                         FROM SAPABAP1.COSP AS COSP
                         WHERE COSP.GJAHR = '{$anio}'
                         AND {$filtro_org}
                         {$filtroCentro}";

             $debugSqls[] = $sqlBase;

             $resBase = @odbc_exec($connHana, $sqlBase);
             $ejecutado = 0;
             $presBase = 0;
             if($resBase && $rowBase = odbc_fetch_array($resBase)) {
                 $ejecutado = floatval($rowBase['EJECUTADO']);
                 $presBase = floatval($rowBase['PRES_BASE']);
             }

             // Presupuesto ajustado por mes: si existe autorización U, usar suma de ejecutado autorizado (última por centro+cuenta), caso contrario usar presupuesto base del mes.
             $presAjustado = 0;
             for($mes = $periodoDesde; $mes <= $periodoHasta; $mes++) {
                 $mesStr = str_pad($mes, 3, '0', STR_PAD_LEFT);

                 $sqlAuth = "SELECT SUM(EJECUTADO_100) AS EJECUTADO_AUT
                             FROM (
                                 SELECT (EJECUTADO * 100) AS EJECUTADO_100,
                                        ROW_NUMBER() OVER(PARTITION BY HKONT, KOSTL ORDER BY ERDAT DESC, ERZET DESC) AS RN
                                 FROM ZFIT_AUTH_PRES
                                 WHERE YEAR(ERDAT) = '{$anio}'
                                 AND MONTH(ERDAT) = '{$mes}'
                                 AND ESTADO = 'U'
                                 AND KOSTL IN ({$centrosList})
                             ) T
                             WHERE RN = 1";

                 $resAuth = @odbc_exec($connHana, $sqlAuth);
                 $autorizadoMes = 0;
                 if($resAuth && $rowAuth = odbc_fetch_array($resAuth)) {
                     $autorizadoMes = floatval($rowAuth['EJECUTADO_AUT']);
                 }

                 if($autorizadoMes > 0) {
                     $presAjustado += $autorizadoMes;
                 } else {
                     $sqlPresMes = "SELECT (SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$mesStr}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$mesStr}) ELSE 0 END)) * 100 AS PRES_MES
                                   FROM SAPABAP1.COSP AS COSP
                                   WHERE COSP.GJAHR = '{$anio}'
                                   AND {$filtro_org}
                                   {$filtroCentro}";

                     $resPresMes = @odbc_exec($connHana, $sqlPresMes);
                     if($resPresMes && $rowPresMes = odbc_fetch_array($resPresMes)) {
                         $presAjustado += floatval($rowPresMes['PRES_MES']);
                     }
                 }
             }

             $desvBase = $ejecutado - $presBase;
             $desvAjustada = $ejecutado - $presAjustado;

             $resultados[] = [
                 'oficina' => $ofi,
                 'oficina_nombre' => isset($mapOficinas[$ofi]) ? $mapOficinas[$ofi] : $ofi,
                 'ejecutado' => $ejecutado,
                 'pres_base' => $presBase,
                 'pres_ajustado' => $presAjustado,
                 'desviacion_base' => $desvBase,
                 'desviacion_ajustada' => $desvAjustada
             ];
         }

         odbc_close($connHana);

         echo json_encode([
             'success' => true,
             'data' => [
                 'anio' => $anio,
                 'periodo_desde' => $periodoDesde,
                 'periodo_hasta' => $periodoHasta,
                 'items' => $resultados
             ],
             'debug' => [
                 'sql' => $debugSqls
             ]
         ]);
    }break;

    case 'ConsultarRankingCentrosCostos': {
        $organizacion = isset($_POST['organizacion']) ? trim($_POST['organizacion']) : '0';
        $oficina = isset($_POST['oficina']) ? $_POST['oficina'] : '0';
        $anio = isset($_POST['anio']) ? trim($_POST['anio']) : '2025';
        $periodoDesde = isset($_POST['periodo_desde']) ? intval($_POST['periodo_desde']) : 1;
        $periodoHasta = isset($_POST['periodo_hasta']) ? intval($_POST['periodo_hasta']) : 1;

        $centrosPorOficina = [
            '1100' => "'1V002','1V006','1V007','1V008','1A009','1A010','1A018','1A016','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
            '1200' => "'1V003','1V009','1V010','1V011','1V024','1V025','1V026','1V033','1A001','1A002','1A003','1V014','1A005','1A007','1V012','1A004','1A006','1A008','1A011'",
            '2100' => "'2A013','2V007','2V008','2V009','2A009','2A010','2A005','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
            '2200' => "'2V016','2V010','2V011','2V012','2V013','2V020','2V018','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
            '2300' => "'2CA02','2CA18','2CA16','2CA14','2CA15','2CA09','2CA10','2CA06','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'",
            '2400' => "'2V032','2V046','2V037','2V031','2V039','2V033','2V040','2V038','2A001','2A003','2A005','2A007','2V025','2A002','2A004','2A006','2A008','2A011','2V001','2V006'"
        ];

        $filtro_org = "";
        if($organizacion == '1') {
            $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '1'";
        } elseif($organizacion == '2') {
            $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) = '2'";
        } else {
            $filtro_org = "SUBSTR(COSP.OBJNR, 7, 1) IN ('1','2')";
        }

        $oficinasSelTmp = parseOficinas($oficina);
        $oficinasAConsultar = [];
        if(count($oficinasSelTmp) > 0) {
            $oficinasAConsultar = $oficinasSelTmp;
        } else {
            if($organizacion == '1') {
                $oficinasAConsultar = ['1100', '1200'];
            } elseif($organizacion == '2') {
                $oficinasAConsultar = ['2100', '2200', '2300', '2400'];
            } else {
                $oficinasAConsultar = ['1100', '1200', '2100', '2200', '2300', '2400'];
            }
        }

        $centrosUnion = quotedUniqueCentrosFromOficinas($oficinasAConsultar, $centrosPorOficina);
        if(empty($centrosUnion)) {
            echo json_encode(['success' => false, 'error' => 'No hay centros de costo para las oficinas seleccionadas']);
            break;
        }
        $filtroCentro = " AND SUBSTR(COSP.OBJNR, 7, 5) IN (" . $centrosUnion . ")";

        $connHana = getHanaConnection();
        if(!$connHana) {
            echo json_encode(['success' => false, 'error' => 'No se pudo conectar a HANA']);
            break;
        }

        $sumaMeses = "";
        $sumaPMeses = "";
        for($i = $periodoDesde; $i <= $periodoHasta; $i++) {
            $numMes = str_pad($i, 3, '0', STR_PAD_LEFT);
            if($sumaMeses != "") {
                $sumaMeses .= " + ";
                $sumaPMeses .= " + ";
            }
            $sumaMeses .= "(SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'COIN' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
            $sumaPMeses .= "(SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'S' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END) - SUM(CASE WHEN COSP.VRGNG = 'RKP1' AND COSP.BEKNZ = 'H' THEN ABS(COSP.WTG{$numMes}) ELSE 0 END))";
        }

        $sql = "SELECT SUBSTR(COSP.OBJNR, 7, 5) AS CENTRO_COSTO,
                       ({$sumaMeses}) * 100 AS EJECUTADO,
                       ({$sumaPMeses}) * 100 AS PRESUPUESTO_INICIAL
                FROM SAPABAP1.COSP AS COSP
                WHERE COSP.GJAHR = '{$anio}'
                AND {$filtro_org}
                {$filtroCentro}
                GROUP BY SUBSTR(COSP.OBJNR, 7, 5)
                ORDER BY (({$sumaMeses}) - ({$sumaPMeses})) DESC";

        $resultados = [];
        $errorMsg = '';
        $res = @odbc_exec($connHana, $sql);
        if($res) {
            while($row = @odbc_fetch_array($res)) {
                $ejecutado = floatval($row['EJECUTADO']);
                $presupuesto = floatval($row['PRESUPUESTO_INICIAL']);
                $desviacion = $ejecutado - $presupuesto;
                
                $resultados[] = [
                    'centro_costo' => $row['CENTRO_COSTO'],
                    'ejecutado' => $ejecutado,
                    'presupuesto_inicial' => $presupuesto,
                    'desviacion' => $desviacion
                ];
            }
        } else {
            $errorMsg = @odbc_errormsg($connHana);
        }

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
        
        // Merge: agregar descripción a cada item
        foreach($resultados as &$item) {
            $centro = $item['centro_costo'];
            if(isset($descripciones[$centro]) && $descripciones[$centro] !== '') {
                $item['centro_costo'] = $centro . ' - ' . $descripciones[$centro];
            }
        }
        unset($item);

        @odbc_close($connHana);

        echo json_encode([
            'success' => true,
            'data' => [
                'anio' => $anio,
                'periodo_desde' => $periodoDesde,
                'periodo_hasta' => $periodoHasta,
                'items' => $resultados
            ]
        ]);
    }break;

    default:{
        echo json_encode(array('success' => false, 'error' => 'Operación no válida'));
    }break;
} ?>