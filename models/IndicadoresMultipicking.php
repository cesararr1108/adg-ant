<?php
// Evitar que los errores de PHP se muestren en la salida para no romper el formato JSON
error_reporting(0);
include('funciones.php');
session_start();
conectar();

// Inicializar las variables de forma segura
$fechai = isset($_POST["fhIni"]) ? $_POST["fhIni"] : '';
$fechai = str_replace("-", "", $fechai);
$fechaf = isset($_POST["fhFin"]) ? $_POST["fhFin"] : '';
$fechaf = str_replace("-", "", $fechaf);
switch($_POST["op"]){ 
 
	case 'Indicador_separacion_nuevo':{ 
		$almacen = $_POST["almacen"];
		  $sql  = "SET DATEFIRST 1;  
					DECLARE @fecha_inicio DATE = '".$fechai."';
					DECLARE @fecha_fin DATE = '".$fechaf."';

					-- CTE intermedio para contar SKUs únicos por OT
					WITH SKUS_UNICOS AS (
						SELECT 
							det.ID_USR,
							ot.ALMACEN,
							ot.NUMERO_OT,
							tu.LOGIN AS USUARIO,
							CAST(ot.INICIO_PICKING AS DATE) AS FECHA,
							ot.INICIO_PICKING,
							ot.FIN_PICKING,
							det.CANTIDAD_SEPARADA,
							det.CODIGO_MATERIAL
						FROM 
							T_SEPARACION_OT ot
						INNER JOIN 
							T_SEPARACION_OT_DETALLE det 
							ON ot.NUMERO_OT = det.NUMERO_OT AND ot.ALMACEN = det.ALMACEN
						INNER JOIN 
							T_USUARIOS tu ON tu.ID = det.ID_USR
						WHERE 
							CAST(ot.INICIO_PICKING AS DATE) BETWEEN @fecha_inicio AND @fecha_fin
							AND ot.ALMACEN = '".$almacen."'
							AND ot.MULTIPICKING = 'Y'
							AND ot.CLASE_MOVIMIENTO = '601'
							AND ot.ANULADO = '0'
					),
					RESUMEN_DIARIO AS (
						SELECT 
							USUARIO,
							ID_USR,
							FECHA,
							COUNT(DISTINCT NUMERO_OT) AS NUM_OTS,

							DATEDIFF(SECOND, MIN(INICIO_PICKING), MAX(FIN_PICKING)) - 
								CASE 
									WHEN MAX(FIN_PICKING) > DATEADD(HOUR, 14, MIN(INICIO_PICKING)) THEN 7200
									ELSE 0 
								END AS TIEMPO_NETO_SEGUNDOS,

							SUM(CANTIDAD_SEPARADA) AS UNIDADES,

							COUNT(DISTINCT CONCAT(NUMERO_OT, '-', CODIGO_MATERIAL)) AS SKU -- clave para evitar contar repetidos en una misma OT
						FROM 
							SKUS_UNICOS
						GROUP BY 
							USUARIO, ID_USR, FECHA
					)

					-- Resultado final agrupado por usuario
					SELECT 
						USUARIO,
						ID_USR,
						SUM(NUM_OTS) AS NUM_OTS,
						SUM(TIEMPO_NETO_SEGUNDOS) AS SEGUNDOS_PICKING, 
						ROUND(SUM(TIEMPO_NETO_SEGUNDOS) / 3600.0, 2) AS HORAS_PICKING,
						SUM(UNIDADES) AS UND,
						SUM(SKU) AS SKU
					FROM 
						RESUMEN_DIARIO
					GROUP BY 
						USUARIO, ID_USR
					ORDER BY 
						USUARIO;

					";
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;
	case 'unidades_sku_pendientes':{ 
		$almacen = $_POST["almacen"];
		  $sql  = "  SELECT 
					SUM(TSOD.CANTIDAD - TSOD.CANTIDAD_SEPARADA) AS UNIDADES,
					COUNT(DISTINCT CASE 
						WHEN TSOD.CANTIDAD - TSOD.CANTIDAD_SEPARADA <> 0 
						THEN CONCAT(TSOD.NUMERO_OT, '-', TSOD.CODIGO_MATERIAL) 
					END) AS SKU_PENDIENTES
				FROM 
					T_SEPARACION_OT TSO WITH (NOLOCK)
				LEFT JOIN 
					T_SEPARACION_OT_DETALLE TSOD WITH (NOLOCK) 
					ON TSOD.NUMERO_OT = TSO.NUMERO_OT 
					AND TSOD.ALMACEN = TSO.ALMACEN
				WHERE
					TSO.MULTIPICKING = 'Y'
					AND TSO.CLASE_MOVIMIENTO = '601'
					AND TSO.ALMACEN = '".$almacen."'
					AND TSO.FECHA_CREACION BETWEEN '".$fechai."' AND '".$fechaf."'
					AND TSOD.ANULADO = 0
					AND TSO.ANULADO = '0';
;";
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;

	
	case 'Ot_pendientes_canastas_pendientes':{ 
		$almacen = $_POST["almacen"];
		  $sql  = " SELECT 
    (SELECT COUNT(DISTINCT TSO.NUMERO_OT)
     FROM T_SEPARACION_OT tso WITH (NOLOCK)
     WHERE tso.MULTIPICKING = 'Y'
     AND tso.CLASE_MOVIMIENTO = '601'
     AND tso.ALMACEN = '".$almacen."'
     AND tso.FECHA_CREACION BETWEEN '".$fechai."' AND '".$fechaf."'
     AND EXISTS (
         SELECT 1 
         FROM t_separacion_canastas tsc WITH (NOLOCK)
         WHERE tsc.ot = tso.numero_ot
         AND tsc.almacen = tso.almacen
         AND tsc.estado IN (1, 2)
         AND tsc.fecha_consolidado IS NULL
     )) AS [OT_PENDIENTES_POR_PROCESAR],
    
    (SELECT COUNT(tsc.canasta)
     FROM t_separacion_canastas tsc WITH (NOLOCK)
     WHERE tsc.estado IN (1, 2)
     AND tsc.fecha_consolidado IS NULL
     AND EXISTS (
         SELECT 1 
         FROM T_SEPARACION_OT tso WITH (NOLOCK)
         WHERE tso.numero_ot = tsc.ot
         AND tso.almacen = tsc.almacen
         AND tso.MULTIPICKING = 'Y'
         AND tso.CLASE_MOVIMIENTO = '601'
         AND tso.ALMACEN = '".$almacen."'
         AND tso.FECHA_CREACION BETWEEN '".$fechai."' AND '".$fechaf."'
     )) AS [CANASTA_PENDIENTES_POR_PROCESAR];";
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;

	
	case 'Indicador_consolidacion_nuevo':{ 
		$almacen = $_POST["almacen"];
				    $sql  = "SET DATEFIRST 1;  
							DECLARE @fecha_inicio DATE = '".$fechai."';
							DECLARE @fecha_fin DATE = '".$fechaf."';

							-- CTE 1: Tiempos por usuario por día
							WITH TIEMPO_CONSOLIDACION_DIARIO AS (
								SELECT
									tso.ID_USR_CONSOLIDA,
									CAST(tso.INICIO_CONSOLIDA AS DATE) AS FECHA,
									DATEDIFF(SECOND, MIN(tso.INICIO_CONSOLIDA), MAX(tso.FIN_CONSOLIDA)) -
										CASE
											WHEN MAX(tso.FIN_CONSOLIDA) > DATEADD(HOUR, 14, CAST(MIN(tso.INICIO_CONSOLIDA) AS DATETIME))
											THEN 7200
											ELSE 0
										END AS TIEMPO_NETO_SEGUNDOS
								FROM
									T_SEPARACION_OT tso
								WHERE
									tso.INICIO_CONSOLIDA IS NOT NULL
									AND tso.FIN_CONSOLIDA IS NOT NULL
									AND tso.ALMACEN = '".$almacen."'
									AND tso.MULTIPICKING = 'Y'
									AND tso.CLASE_MOVIMIENTO = '601'
									AND tso.ANULADO = '0'
									AND tso.FECHA_CREACION BETWEEN @fecha_inicio AND @fecha_fin
								GROUP BY
									tso.ID_USR_CONSOLIDA,
									CAST(tso.INICIO_CONSOLIDA AS DATE)
							),

							-- CTE 2: Consolidado total por usuario
							TIEMPO_TOTAL_USUARIO AS (
								SELECT
									ID_USR_CONSOLIDA,
									SUM(TIEMPO_NETO_SEGUNDOS) AS TIEMPO_TOTAL_SEGUNDOS,
									ROUND(SUM(TIEMPO_NETO_SEGUNDOS) / 3600.0, 2) AS HORAS
								FROM
									TIEMPO_CONSOLIDACION_DIARIO
								GROUP BY
									ID_USR_CONSOLIDA
							),

							--  CTE 3: SKU únicos por OT por usuario (corregido)
							SKU_POR_USUARIO AS (
								SELECT
									ot.ID_USR_CONSOLIDA,
									COUNT(DISTINCT CONCAT(det.NUMERO_OT, '-', det.CODIGO_MATERIAL)) AS SKU
								FROM
									T_SEPARACION_OT_DETALLE det
								INNER JOIN T_SEPARACION_OT ot
									ON ot.NUMERO_OT = det.NUMERO_OT
									AND ot.ALMACEN = det.ALMACEN
								WHERE
									ot.FECHA_CREACION BETWEEN @fecha_inicio AND @fecha_fin
									AND ot.ALMACEN = '".$almacen."'
									AND ot.MULTIPICKING = 'Y'
									AND ot.CLASE_MOVIMIENTO = '601'
									AND ot.ANULADO = '0'
								GROUP BY
									ot.ID_USR_CONSOLIDA
							),

							-- CTE 4: Unidades sumadas por usuario
							UNIDADES_POR_USUARIO AS (
								SELECT
									ot.ID_USR_CONSOLIDA,
									SUM(det.CANTIDAD_SEPARADA) AS UNIDADES
								FROM
									T_SEPARACION_OT_DETALLE det
								INNER JOIN T_SEPARACION_OT ot
									ON ot.NUMERO_OT = det.NUMERO_OT
									AND ot.ALMACEN = det.ALMACEN
								WHERE
									ot.FECHA_CREACION BETWEEN @fecha_inicio AND @fecha_fin
									AND ot.ALMACEN = '".$almacen."'
									AND ot.MULTIPICKING = 'Y'
									AND ot.CLASE_MOVIMIENTO = '601'
									AND ot.ANULADO = '0'
								GROUP BY
									ot.ID_USR_CONSOLIDA
							)

							-- Consulta final
							SELECT
								EJECUTO = '".$_SESSION["ses_Login"]."',
								tu.LOGIN AS NOMBRES,
								COUNT(*) AS NUMERO_CANASTAS,
								COUNT(DISTINCT tso.NUMERO_OT) AS TOTAL_OTS,
								ISNULL(upu.UNIDADES, 0) AS UNIDADES,
								ISNULL(spu.SKU, 0) AS SKU,
								ISNULL(tc.TIEMPO_TOTAL_SEGUNDOS, 0) AS TIEMPO_TOTAL_SEGUNDOS,
								ISNULL(tc.HORAS, 0) AS HORAS
							FROM
								T_SEPARACION_OT tso
							INNER JOIN T_USUARIOS tu ON
								tu.ID = tso.ID_USR_CONSOLIDA
							INNER JOIN T_SEPARACION_CANASTAS tsc ON
								tsc.OT = tso.NUMERO_OT
							LEFT JOIN TIEMPO_TOTAL_USUARIO tc ON
								tc.ID_USR_CONSOLIDA = tso.ID_USR_CONSOLIDA
							LEFT JOIN SKU_POR_USUARIO spu ON
								spu.ID_USR_CONSOLIDA = tso.ID_USR_CONSOLIDA
							LEFT JOIN UNIDADES_POR_USUARIO upu ON
								upu.ID_USR_CONSOLIDA = tso.ID_USR_CONSOLIDA
							WHERE
								tso.FECHA_CREACION BETWEEN @fecha_inicio AND @fecha_fin
								AND tso.ALMACEN = '".$almacen."'
								AND tso.MULTIPICKING = 'Y'
								AND tso.CLASE_MOVIMIENTO = '601'
								AND tso.ANULADO = '0'
							GROUP BY
								tso.ID_USR_CONSOLIDA,
								tu.LOGIN,
								tc.TIEMPO_TOTAL_SEGUNDOS,
								tc.HORAS,
								spu.SKU,
								upu.UNIDADES
							OPTION (MAXRECURSION 1000); 
";
//echo $sql;
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;

	case 'Indicador_empaque_nuevo':{ 
		$almacen = $_POST["almacen"];
		  $sql  = " SET DATEFIRST 1;  
					DECLARE @fecha_inicio DATE = '".$fechai."'; 
					DECLARE @fecha_fin DATE = '".$fechaf."';

					-- CTE 1: SKU y UNIDADES por usuario
					WITH DETALLE_POR_USUARIO AS (
						SELECT
							te.ID_USUARIO,
							tsod.NUMERO_OT,
							tsod.CODIGO_MATERIAL,
							SUM(tsod.CANTIDAD_SEPARADA) AS CANTIDAD_SEPARADA
						FROM
							T_SEPARACION_OT ts
						INNER JOIN T_SEPARACION_OT_DETALLE tsod
							ON tsod.NUMERO_OT = ts.NUMERO_OT AND tsod.ALMACEN = ts.ALMACEN
						INNER JOIN T_EMPAQUE te
							ON te.NUMERO_OT = ts.NUMERO_OT
						WHERE
							te.FECHA_FIN >= @fecha_inicio
							AND te.FECHA_FIN < DATEADD(DAY, 1, @fecha_fin)
							AND tsod.CANTIDAD_SEPARADA > 0
							AND tsod.ALMACEN = '".$almacen."'
							AND ts.ANULADO = '0'
							AND ts.MULTIPICKING = 'Y'
							AND ts.CLASE_MOVIMIENTO = '601'
						GROUP BY
							te.ID_USUARIO,
							tsod.NUMERO_OT,
							tsod.CODIGO_MATERIAL
					),

					-- CTE 2: Tiempo neto de empaque por usuario
					TIEMPO_EMPAQUE AS (
						SELECT
							te.ID_USUARIO,
							DATEDIFF(
								SECOND,
								MIN(te.FECHA_INICIO),
								CASE 
									WHEN MAX(te.FECHA_FIN) > DATEADD(HOUR, 14, CAST(MIN(te.FECHA_INICIO) AS DATETIME))
									THEN DATEADD(SECOND, -7200, MAX(te.FECHA_FIN))
									ELSE MAX(te.FECHA_FIN)
								END
							) AS TIEMPO_NETO_SEGUNDOS
						FROM
							T_EMPAQUE te
						WHERE
							te.FECHA_FIN >= @fecha_inicio
							AND te.FECHA_FIN < DATEADD(DAY, 1, @fecha_fin)
						GROUP BY
							te.ID_USUARIO
					)

					-- Consulta final
					SELECT
						EJECUTO = '".$_SESSION["ses_Login"]."',
						tu.LOGIN AS NOMBRES,
						COUNT(DISTINCT dpu.NUMERO_OT) AS OT,
						SUM(dpu.CANTIDAD_SEPARADA) AS UNIDADES,
						COUNT(DISTINCT CONCAT(dpu.NUMERO_OT, '-', dpu.CODIGO_MATERIAL)) AS SKU,
						ISNULL(te.TIEMPO_NETO_SEGUNDOS, 0) AS TIEMPO_NETO_SEGUNDOS,
						ROUND(ISNULL(te.TIEMPO_NETO_SEGUNDOS, 0) / 3600.0, 2) AS HORAS
					FROM
						DETALLE_POR_USUARIO dpu
					INNER JOIN T_USUARIOS tu ON
						tu.ID = dpu.ID_USUARIO
					LEFT JOIN TIEMPO_EMPAQUE te ON
						te.ID_USUARIO = dpu.ID_USUARIO
					GROUP BY
						tu.LOGIN,
						te.TIEMPO_NETO_SEGUNDOS
					OPTION (MAXRECURSION 1000);";
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;
	case 'productividad_por_subproceso':{ 
		$almacen = $_POST["almacen"];
		  $sql  = " 
					WITH ESTADOS AS (
						SELECT 
							tso.NUMERO_FACTURA,
							CASE 
								WHEN FIN_PICKING IS NULL AND FIN_CONSOLIDA IS NULL AND te.FECHA_FIN IS NULL THEN 'NO INICIADO'
								ELSE
									LTRIM(RTRIM(
										CONCAT(
											CASE WHEN FIN_PICKING IS NOT NULL THEN 'SEPARADO' ELSE '' END,
											CASE WHEN FIN_CONSOLIDA IS NOT NULL THEN 
												CASE WHEN FIN_PICKING IS NOT NULL THEN ', CONSOLIDADO' ELSE 'CONSOLIDADO' END
											ELSE '' END,
											CASE WHEN te.FECHA_FIN IS NOT NULL THEN 
												CASE 
													WHEN FIN_PICKING IS NOT NULL OR FIN_CONSOLIDA IS NOT NULL THEN ', EMPACADO' 
													ELSE 'EMPAQUETADO' 
												END
											ELSE '' END
										)
									))
							END AS ESTADO_PEDIDO
						FROM 
							T_SEPARACION_OT tso
						LEFT JOIN 
							T_EMPAQUE te ON te.NUMERO_FACTURA = tso.NUMERO_FACTURA
						WHERE 
							tso.ALMACEN = 	'".$almacen."'
							AND tso.FECHA_CREACION BETWEEN '".$fechai."' AND '".$fechaf."'
							AND tso.MULTIPICKING = 'Y'
							AND tso.CLASE_MOVIMIENTO='601'
							AND tso.ANULADO = '0'
					)

					SELECT 
						'PRODUCTIVIDAD DIA SEPARACION (PDS)' AS INDICADOR,
						FORMAT(100.0 * COUNT(CASE WHEN ESTADO_PEDIDO LIKE '%SEPARADO%' THEN 1 END) * 1.0 / COUNT(*), 'N2') + '%' AS CALCULO,
						'Mide el numero de pedidos SEPARADOS respecto al numero total de pedidos pendiente por SEPARAR' AS DESCRIPCION,
						'PEDIDOS SEPARADOS / TOTAL PEDIDOS DEL DIA' AS FORMULA
					FROM ESTADOS

					UNION ALL

					SELECT 
						'PRODUCTIVIDAD DIA CONSOLIDACION (PDC)',
						FORMAT(100.0 * COUNT(CASE WHEN ESTADO_PEDIDO LIKE '%CONSOLIDADO%' THEN 1 END) * 1.0 / COUNT(*), 'N2') + '%',
						'Mide el numero de pedidos CONSOLIDADOS respecto al numero total de pedidos pendiente por CONSOLIDAR',
						'PEDIDOS CONSOLIDADOS / TOTAL PEDIDOS DEL DIA'
					FROM ESTADOS

					UNION ALL

					SELECT 
						'PRODUCTIVIDAD DIA EMPAQUE (PDE)',
						FORMAT(100.0 * COUNT(CASE WHEN ESTADO_PEDIDO LIKE '%EMPACADO%' THEN 1 END) * 1.0 / COUNT(*), 'N2') + '%',
						'Mide el numero de pedidos EMPACADOS respecto al numero total de pedidos pendiente por EMPACAR',
						'PEDIDOS EMPACADOS / TOTAL PEDIDOS DEL DIA'
					FROM ESTADOS;
";
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;
	case 'tiempo_cola_separacion':{ 
		// Configuración para asegurar respuesta JSON
		header('Content-Type: application/json');
		
		try {
			$almacen = isset($_POST["almacen"]) ? $_POST["almacen"] : '';
			
			if (empty($almacen)) {
				throw new Exception("El parámetro 'almacen' es requerido");
			}
			
			$sql = "SELECT
					TSO.NUMERO_OT,
					COUNT(DISTINCT TSOD.CODIGO_MATERIAL) AS SKU,
					SUM(TSOD.CANTIDAD) AS CANTIDAD
				FROM
					T_SEPARACION_OT TSO
				INNER JOIN T_SEPARACION_OT_DETALLE TSOD
					ON TSOD.ALMACEN = TSO.ALMACEN
					AND TSOD.NUMERO_OT = TSO.NUMERO_OT
				WHERE
					TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO = '601'
					AND TSO.ANULADO = '0'
					AND TSO.MULTIPICKING = 'Y'
					AND TSO.INICIO_PICKING IS NULL
				GROUP BY
					TSO.NUMERO_OT
				ORDER BY
					TSO.NUMERO_OT ASC";
			
			$resultado = GenerarArray($sql, "");
			echo json_encode($resultado);
		} catch (Exception $e) {
			echo json_encode([
				'error' => true,
				'mensaje' => $e->getMessage()
			]);
		} finally {
			if (function_exists('mssql_close')) {
				mssql_close();
			}
		}
	}break;

	case 'tiempo_cola_separacion':{ 
		// Evitar cualquier salida antes del JSON
		ob_clean();
		// Configuración para asegurar respuesta JSON
		header('Content-Type: application/json');
		
		try {
			$almacen = isset($_POST["almacen"]) ? $_POST["almacen"] : '';
			
			if (empty($almacen)) {
				throw new Exception("El parámetro 'almacen' es requerido");
			}
			
			$sql = "SELECT
					TSO.NUMERO_OT
				FROM
					T_SEPARACION_OT TSO
				LEFT JOIN T_CONSOLIDACION TC
					ON TC.NUMERO_OT = TSO.NUMERO_OT
				WHERE
					TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO = '601'
					AND TSO.ANULADO = '0'
					AND TSO.MULTIPICKING = 'Y'
					AND TC.NUMERO_OT IS NULL
				GROUP BY
					TSO.NUMERO_OT
				ORDER BY
					TSO.NUMERO_OT ASC";
			
			$resultado = GenerarArray($sql, "");
			// Si el resultado es NULL, devolver un array vacío
			if ($resultado === null) {
				$resultado = [];
			}
			echo json_encode($resultado);
		} catch (Exception $e) {
			echo json_encode([
				'error' => true,
				'mensaje' => $e->getMessage()
			]);
		} finally {
			if (function_exists('mssql_close')) {
				mssql_close();
			}
		}
		// Asegurar que no haya más salida después del JSON
		exit();
	}break;

	case 'tiempo_cola_empaque':{ 
		// Evitar cualquier salida antes del JSON
		ob_clean();
		// Configuración para asegurar respuesta JSON
		header('Content-Type: application/json');
		
		try {
			$almacen = isset($_POST["almacen"]) ? $_POST["almacen"] : '';
			
			if (empty($almacen)) {
				throw new Exception("El parámetro 'almacen' es requerido");
			}
			
			$sql = "SELECT
					TSO.NUMERO_OT,
					COUNT(DISTINCT TSOD.CODIGO_MATERIAL) AS SKU,
					SUM(TSOD.CANTIDAD) AS CANTIDAD
				FROM
					T_SEPARACION_OT TSO
				INNER JOIN T_SEPARACION_OT_DETALLE TSOD
					ON TSOD.ALMACEN = TSO.ALMACEN
					AND TSOD.NUMERO_OT = TSO.NUMERO_OT
				INNER JOIN 
					T_EMPAQUE TE ON TE.NUMERO_FACTURA = TSO.NUMERO_FACTURA
				WHERE
					TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO = '601'
					AND TSO.ANULADO = '0'
					AND TSO.MULTIPICKING = 'Y' 
					AND TSO.FECHA_CREACION > '20250623'					
					AND TE.FECHA_FIN IS NULL
				GROUP BY
					TSO.NUMERO_OT
				ORDER BY
					TSO.NUMERO_OT ASC ";
			
			$resultado = GenerarArray($sql, "");
			// Si el resultado es NULL, devolver un array vacío
			if ($resultado === null) {
				$resultado = [];
			}
			echo json_encode($resultado);
		} catch (Exception $e) {
			echo json_encode([
				'error' => true,
				'mensaje' => $e->getMessage()
			]);
		} finally {
			if (function_exists('mssql_close')) {
				mssql_close();
			}
		}
		// Asegurar que no haya más salida después del JSON
		exit();
	}break;

	

	case 'tiempo_cola_consolidacion':{ 
		// Evitar cualquier salida antes del JSON
		ob_clean();
		
		// Configuración para asegurar respuesta JSON
		header('Content-Type: application/json');
		
		try {
			$almacen = isset($_POST["almacen"]) ? $_POST["almacen"] : '';
			
			if (empty($almacen)) {
				throw new Exception("El parámetro 'almacen' es requerido");
			}
			
			$sql = "SELECT
					TSO.NUMERO_OT 
				FROM
					T_SEPARACION_OT TSO
				INNER JOIN T_SEPARACION_OT_DETALLE TSOD
					ON TSOD.ALMACEN = TSO.ALMACEN
					AND TSOD.NUMERO_OT = TSO.NUMERO_OT
				WHERE
					TSO.ALMACEN = '".$almacen."'
					AND TSO.CLASE_MOVIMIENTO = '601'
					AND TSO.ANULADO = '0'
					AND TSO.MULTIPICKING = 'Y'
					AND TSO.INICIO_PICKING IS NULL
				GROUP BY
					TSO.NUMERO_OT
				ORDER BY
					TSO.NUMERO_OT ASC";
			
			// Ejecutar consulta y obtener resultado
			$resultado = GenerarArray($sql, "");
			
			// Si el resultado es nulo, devolver un array vacío para evitar errores de JSON
			if ($resultado === null) {
				$resultado = [];
			}
			
			echo json_encode($resultado);
		} catch (Exception $e) {
			echo json_encode([
				'error' => true,
				'mensaje' => $e->getMessage()
			]);
		} finally {
			// Cerrar la conexión a la base de datos
			if (function_exists('mssql_close')) {
				mssql_close();
			}
		}
		
		// Asegurar que no se envía nada más después del JSON
		exit();
	}break;



	case 'productividad_subproceso':{ 
		$almacen = $_POST["almacen"];
		  $sql  = " 					
				DECLARE @fecha_inicio DATE = '".$fechai."';
				DECLARE @fecha_fin DATE = '".$fechaf."';

				SELECT 
					COUNT(*) AS TOTAL_OTS,

					-- Pendientes
					COUNT(CASE WHEN TS.FIN_PICKING IS NULL THEN 1 END) AS OT_PENDIENTES_SEPARACION,
					COUNT(CASE WHEN TS.FIN_CONSOLIDA IS NULL THEN 1 END) AS OT_PENDIENTES_CONSOLIDACION,
					COUNT(CASE WHEN TE.FECHA_FIN IS NULL THEN 1 END) AS OT_PENDIENTES_EMPAQUE,

					-- Finalizadas
					COUNT(CASE WHEN TS.FIN_PICKING IS NOT NULL THEN 1 END) AS OT_SEPARADAS,
					COUNT(CASE WHEN TS.FIN_CONSOLIDA IS NOT NULL THEN 1 END) AS OT_CONSOLIDADAS,
					COUNT(CASE WHEN TE.FECHA_FIN IS NOT NULL THEN 1 END) AS OT_EMPACADAS

				FROM 
					T_SEPARACION_OT TS
				LEFT JOIN 
					T_EMPAQUE TE ON TE.NUMERO_FACTURA = TS.NUMERO_FACTURA
				WHERE 
					TS.FECHA_CREACION >= @fecha_inicio
					AND TS.FECHA_CREACION < DATEADD(DAY, 1, @fecha_fin)
					AND TS.ALMACEN = '".$almacen."'
					AND TS.ANULADO = '0'
					AND TS.MULTIPICKING = 'Y'
					AND TS.CLASE_MOVIMIENTO = '601';";
 		echo json_encode(GenerarArray($sql,""));
	    mssql_close();	
 
	}break;



	
}


?>
