<?php
session_start();
require_once 'funciones.php';
conectar();

switch ($_POST["op"]) {
    case "G_GESTORES":
		$oficina = $_POST['oficina'];

        $query = "SELECT DISTINCT I.CODIGO AS CODIGO_ENCARGADO, C.NOMBRES AS NOMBRE_ENCARGADO
		FROM T_TERCEROS T 
		INNER JOIN T_TERCEROS_INTERLOCUTOR I ON T.CODIGO_SAP = I.CODIGO_SAP AND I.TIPO = 'KB'
		INNER JOIN T_TERCEROS C ON C.CODIGO_SAP = I.CODIGO
		INNER JOIN T_TERCEROS_ORGANIZACION O ON I.CODIGO = O.CODIGO_SAP
		WHERE I.CODIGO NOT IN ('10002386')
		AND O.OFICINA_VENTAS = '$oficina'
		ORDER BY I.CODIGO";	

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_MOTIVOS":
        $query = "SELECT * FROM T_MOTIVOS_CARTERA";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_TAREAS_GESTOR":
		$gestor = $_POST['gestor'];

        $query = "SELECT T.ID, T.NOMBRE AS NOMBRE_TAREA, T.FECHA, 
		T.GESTOR, U.NOMBRES AS NOMBRE_GESTOR
		FROM T_TAREAS_GESTION_CARTERA T
		INNER JOIN T_USUARIOS U ON T.GESTOR = U.CODIGO_SAP
		WHERE T.GESTOR = '$gestor'";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_DETALLE_TAREA":
		$idTarea = intval($_POST['idTarea']);

        $query = "SELECT * FROM T_TAREAS_GESTION_CARTERA_DET WHERE ID_TAREA = $idTarea";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_CARTERA_EDADES":
		$organizacion = $_POST['organizacion'];
		$gestor = $_POST['gestor'];
		$anio = $_POST['anio'];
		$mes = $_POST['mes'];

        $query = "SELECT 
		SUM(V.C_SIN_VENCER) AS C_SIN_VENCER,
		SUM(V.C_1_30) AS C_1_30,
		SUM(V.C_31_60) AS C_31_60,
		SUM(V.C_61_90) AS C_61_90,
		SUM(V.C_91_120) AS C_91_120,
		SUM(V.C_120) C_120 
		FROM V_CARTERA V
		LEFT JOIN T_TERCEROS_INTERLOCUTOR I ON V.CLIENTE = I.CODIGO_SAP AND I.TIPO = 'KB'
		WHERE V.SOCIEDAD = '$organizacion'
		AND V.DOCUMENTO_COMPENSACION = '-'
		AND V.CLASE_DOCUMENTO <> 'WL' 
		AND V.CLASE_DOCUMENTO <> 'DZ'
		AND I.CODIGO IN ('$gestor')";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_OBJETIVOS_CARTERA":
		$organizacion = $_POST['organizacion'];
		$gestor = $_POST['gestor'];

        $query = "DECLARE @AUXILIAR VARCHAR(20) = '$gestor';

		DECLARE @FECHA_CORTE_ANTERIOR DATE = (
			SELECT MAX(FECHA_SNAPSHOT)
			FROM HIST_CARTERA_MENSUAL
		);

		DECLARE @FECHA_CORTE_ACTUAL DATE = GETDATE();

		SELECT
			H.GESTOR AS AUXILIAR,

			/* CARTERA >60 MES ANTERIOR (FOTO) */
			SUM(H.IMPORTE) * -1 AS CARTERA_60_MES_ANTERIOR,

			/* CARTERA ACTUAL (MISMO DOCUMENTO HOY) */
			SUM(
				CASE 
					WHEN V.CLIENTE IS NOT NULL 
					AND DATEDIFF(DAY, V.FECHA_BASE, @FECHA_CORTE_ACTUAL) >= 61
					THEN V.IMPORTE
					ELSE 0
				END
			) * -1 AS CARTERA_60_MES_ACTUAL,

			/* RECUPERACIÓN REAL */
			(
				SUM(H.IMPORTE)
				-
				SUM(
					CASE 
						WHEN V.CLIENTE IS NOT NULL 
						AND DATEDIFF(DAY, V.FECHA_BASE, @FECHA_CORTE_ACTUAL) >= 61
						THEN V.IMPORTE
						ELSE 0
					END
				)
			) * -1 AS RECUPERACION,

			/* CUMPLIMIENTO */
			CASE 
				WHEN SUM(H.IMPORTE) = 0 THEN NULL
				ELSE
				(
					(
						SUM(H.IMPORTE)
						-
						SUM(
							CASE 
								WHEN V.CLIENTE IS NOT NULL 
								AND DATEDIFF(DAY, V.FECHA_BASE, @FECHA_CORTE_ACTUAL) >= 61
								THEN V.IMPORTE
								ELSE 0
							END
						)
					) * 100.0
				)
				/ SUM(H.IMPORTE)
			END AS CUMPLIMIENTO

		FROM HIST_CARTERA_MENSUAL H

		LEFT JOIN V_CARTERA V
			ON H.CODIGO_SAP = V.CLIENTE
			AND H.NUMERO_DOCUMENTO = V.NUMERO_DOCUMENTO
			AND V.DOCUMENTO_COMPENSACION = '-'

		WHERE H.GESTOR = @AUXILIAR
		AND H.FECHA_SNAPSHOT = @FECHA_CORTE_ANTERIOR

		GROUP BY H.GESTOR;";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_OBJETIVOS_CARTERA_DETALLE":
		$gestor = $_POST['gestor'];

        $query = "DECLARE @FECHA_CORTE DATE = (
			SELECT MAX(FECHA_SNAPSHOT) 
			FROM HIST_CARTERA_MENSUAL
		);

		WITH H_UNICO AS (
			SELECT
				GESTOR,
				CODIGO_SAP,
				NUMERO_DOCUMENTO,
				CLASE_DOCUMENTO,
				SOCIEDAD,
				MAX(FECHA_SNAPSHOT) AS FECHA_SNAPSHOT,
				SUM(IMPORTE) AS IMPORTE,
				MAX(DIAS_MORA_SNAPSHOT) AS DIAS_MORA_SNAPSHOT
			FROM HIST_CARTERA_MENSUAL
			WHERE FECHA_SNAPSHOT = @FECHA_CORTE
			GROUP BY 
				GESTOR,
				CODIGO_SAP,
				NUMERO_DOCUMENTO,
				CLASE_DOCUMENTO,
				SOCIEDAD
		),

		V_UNICO AS (
			SELECT
				CLIENTE,
				NUMERO_DOCUMENTO,
				CLASE_DOCUMENTO,
				SOCIEDAD,
				SUM(IMPORTE) AS IMPORTE,
				MAX(FECHA_BASE) AS FECHA_BASE
			FROM V_CARTERA
			WHERE DOCUMENTO_COMPENSACION = '-'
			GROUP BY 
				CLIENTE,
				NUMERO_DOCUMENTO,
				CLASE_DOCUMENTO,
				SOCIEDAD
		)

		SELECT
			-- IDENTIFICACIÓN
			H.GESTOR,
			H.CODIGO_SAP,
			H.NUMERO_DOCUMENTO,
			H.CLASE_DOCUMENTO,
			H.SOCIEDAD,

			-- SNAPSHOT
			H.FECHA_SNAPSHOT,
			H.IMPORTE AS VALOR_SNAPSHOT,
			H.DIAS_MORA_SNAPSHOT,

			-- ACTUAL
			ISNULL(V.IMPORTE, 0) AS VALOR_ACTUAL,
			ISNULL(DATEDIFF(DAY, V.FECHA_BASE, GETDATE()), 0) AS DIAS_MORA_ACTUAL,

			-- VARIACIÓN
			(ISNULL(V.IMPORTE, 0) - H.IMPORTE) AS DIFERENCIA_VALOR,

			-- ESTADO DOCUMENTO
			CASE 
				WHEN V.NUMERO_DOCUMENTO IS NULL THEN 'PAGADO-DESAPARECIO'
				WHEN V.IMPORTE = 0 THEN 'PAGADO'
				WHEN V.IMPORTE < H.IMPORTE THEN 'ABONO PARCIAL'
				WHEN V.IMPORTE = H.IMPORTE THEN 'SIN CAMBIO'
				WHEN V.IMPORTE > H.IMPORTE THEN 'AUMENTO DEUDA'
				ELSE 'REVISAR'
			END AS ESTADO_DOCUMENTO,

			-- ESTADO MORA
			CASE 
				WHEN V.NUMERO_DOCUMENTO IS NULL THEN 'CERRADO'
				WHEN DATEDIFF(DAY, V.FECHA_BASE, GETDATE()) < 61 THEN 'SALIO DE >60'
				WHEN DATEDIFF(DAY, V.FECHA_BASE, GETDATE()) >= 61 
					AND H.DIAS_MORA_SNAPSHOT >= 61 THEN 'SIGUE EN >60'
				ELSE 'OTRO'
			END AS ESTADO_MORA

		FROM H_UNICO H

		LEFT JOIN V_UNICO V
			ON V.NUMERO_DOCUMENTO = H.NUMERO_DOCUMENTO
			AND V.CLIENTE = H.CODIGO_SAP
			AND V.CLASE_DOCUMENTO = H.CLASE_DOCUMENTO
			AND V.SOCIEDAD = H.SOCIEDAD

		WHERE H.GESTOR = '$gestor'";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_RECAUDO_ZONAS":
		$organizacion = $_POST['organizacion'];
		$gestor = $_POST['gestor'];
		$zona = $_POST['zona'];
		$anio = $_POST['anio'];
		$mes = $_POST['mes'];

        $query = "SELECT
			Q.ZONA_VENTAS,
			Q.ZONA_DESCRIPCION,
			Q.CODIGO,
			Q.P_RECAUDO,
			Q.C_RECAUDO,
			Q.C_RECAUDO_REAL,
			C_RECAUDO_REAL_AJUSTADO = Q.P_RECAUDO - Q.C_RECAUDO_REAL
		FROM (SELECT
				Z.ZONA_VENTAS,
				Z.ZONA_DESCRIPCION,
				I.CODIGO,

				P_RECAUDO = ISNULL((
					SELECT SUM(C.VALOR_PRESUPUESTO)
					FROM T_PRESUPUESTO_CARTERA C WITH (NOLOCK)
					WHERE C.ZONA_VENTAS = Z.ZONA_VENTAS
					AND C.ANIO = $anio
					AND C.MES = $mes
					AND C.ORGANIZACION_VENTAS = '$organizacion'
				), 0),

				C_RECAUDO = ISNULL((
					SELECT SUM(R.VALOR) * -1
					FROM V_REACUDO R WITH (NOLOCK)
					WHERE R.CLASE = 'DZ'
					AND R.CONDICION_PAGO <> 'Z001'
					AND R.ZONA_VENTAS = Z.ZONA_VENTAS
					AND YEAR(R.FECHA_CONTABILIZACION) = $anio
					AND MONTH(R.FECHA_CONTABILIZACION) = $mes
				), 0),

				C_RECAUDO_REAL = ISNULL((
					SELECT SUM(D.VALOR_PRESUPUESTO)
					FROM T_PRESUPUESTO_CARTERA_DETALLE D WITH (NOLOCK)
					INNER JOIN V_CARTERA V
						ON V.CLASE_DOCUMENTO = D.CLASE_DOCUMENTO
					AND V.NUMERO_DOCUMENTO = D.NUMERO_DOCUMENTO
					AND V.CLIENTE = D.CODIGO_SAP_CLIENTE
					WHERE D.ZONA_VENTAS = Z.ZONA_VENTAS
					AND D.MES = $mes
					AND D.ANIO = $anio
					AND V.DOCUMENTO_COMPENSACION = '-'
				), 0)

			FROM T_ZONAS_VENTAS Z WITH (NOLOCK)
			INNER JOIN T_TERCEROS_ORGANIZACION O
				ON Z.ZONA_VENTAS = O.ZONA_VENTAS
			INNER JOIN T_TERCEROS_INTERLOCUTOR I
				ON O.CODIGO_SAP = I.CODIGO_SAP
			AND I.TIPO = 'KB'
			WHERE SUBSTRING(Z.ZONA_VENTAS, 0, 3) LIKE '$zona%'
			AND Z.N_SEG_V = 'S'
			AND I.CODIGO = '$gestor'
			GROUP BY Z.ZONA_VENTAS, Z.ZONA_DESCRIPCION, I.CODIGO
		) Q
		ORDER BY Q.ZONA_VENTAS;";

        $resultado = GenerarArray($query, "");

        if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
        break;

    case "G_GESTION_RECIBOS":
		$usuario = $_POST['usuario'];
		$idUsuario = $_POST['idUsuario'];
		$anio = $_POST['anio'];
		$mes = $_POST['mes'];

        $query = "SELECT R.USUARIO, U.NOMBRES, CAST(R.FECHA_HORA AS DATE) AS FECHA,
		COUNT(R.ID_RC) AS CANTIDAD
		FROM T_RECIBOS_NEW R
		INNER JOIN T_USUARIOS U ON R.USUARIO = U.[LOGIN]
		WHERE YEAR(R.FECHA_HORA) = $anio AND MONTH(R.FECHA_HORA) = $mes
		-- AND R.ESTADO = 'A'
		AND R.USUARIO IN ('$usuario')
		GROUP BY CAST(R.FECHA_HORA AS DATE), R.USUARIO, U.NOMBRES";

        $query2 = "SELECT V.ID_USUARIO, U.[LOGIN] AS USUARIO, U.NOMBRES, CAST(FECHA_VISITA AS DATE) AS FECHA,
		COUNT(V.ID) AS CANTIDAD 
		FROM T_VISITAS_VENDEDOR V 
		INNER JOIN T_USUARIOS U ON V.ID_USUARIO = U.ID
		WHERE V.ID_USUARIO = $idUsuario
		AND YEAR(V.FECHA_VISITA) = $anio
		AND MONTH(V.FECHA_VISITA) = $mes
		AND V.ESTADO_VISITA IN ('C', 'V')
		GROUP BY V.ID_USUARIO, U.[LOGIN], CAST(FECHA_VISITA AS DATE), U.NOMBRES";

        $resultado = GenerarArray($query, "");
        $resultado2 = GenerarArray($query2, "");

        echo json_encode(['ok' => true, 'data' => $resultado, 'data2' => $resultado2]);
        break;

    case "G_PROGRAMADOS_GESTIONADOS":
		$idUsuario = $_POST['idUsuario'];
		$anio = $_POST['anio'];
		$mes = $_POST['mes'];

        $query = "SELECT V.ID_USUARIO, U.[LOGIN] AS USUARIO, U.NOMBRES, CAST(FECHA_VISITA AS DATE) AS FECHA,
		COUNT(V.ID) AS CANTIDAD 
		FROM T_VISITAS_VENDEDOR V 
		INNER JOIN T_USUARIOS U ON V.ID_USUARIO = U.ID
		WHERE V.ID_USUARIO = $idUsuario
		AND YEAR(V.FECHA_VISITA) = $anio
		AND MONTH(V.FECHA_VISITA) = $mes
		AND V.ESTADO_VISITA IN ('C')
		GROUP BY V.ID_USUARIO, U.[LOGIN], CAST(FECHA_VISITA AS DATE), U.NOMBRES";

        $query2 = "SELECT V.ID_USUARIO, U.[LOGIN] AS USUARIO, U.NOMBRES, CAST(FECHA_VISITA AS DATE) AS FECHA,
		COUNT(V.ID) AS CANTIDAD 
		FROM T_VISITAS_VENDEDOR V 
		INNER JOIN T_USUARIOS U ON V.ID_USUARIO = U.ID
		WHERE V.ID_USUARIO = $idUsuario
		AND YEAR(V.FECHA_VISITA) = $anio
		AND MONTH(V.FECHA_VISITA) = $mes
		AND V.ESTADO_VISITA IN ('P')
		GROUP BY V.ID_USUARIO, U.[LOGIN], CAST(FECHA_VISITA AS DATE), U.NOMBRES";

        $resultado = GenerarArray($query, "");
        $resultado2 = GenerarArray($query2, "");

        echo json_encode(['ok' => true, 'data' => $resultado, 'data2' => $resultado2]);
        break;

    case "G_CLIENTES_CONTACTADOS":
		$gestor = $_POST['gestor'];

        $query = "WITH UltimaVisita AS (
		SELECT
			V.CODIGO_SAP_CLI,
			T.NOMBRES,
			CASE WHEN T.RAZON_COMERCIAL IS NULL THEN T.NOMBRES ELSE T.RAZON_COMERCIAL END AS RAZON_COMERCIAL,
			Z.ZONA_DESCRIPCION,
			T.TELEFONO1,
			T.CIUDAD,
			ISNULL(T.EMAIL, '-') AS EMAIL,
			MAX(V.FECHA_VISITA) AS FECHA_VISITA
		FROM T_VISITAS_VENDEDOR V
		INNER JOIN T_TERCEROS T ON V.CODIGO_SAP_CLI = T.CODIGO_SAP
		INNER JOIN T_TERCEROS_ORGANIZACION O ON T.CODIGO_SAP = O.CODIGO_SAP AND O.CANAL_DISTRIBUCION = 10
		INNER JOIN T_ZONAS_VENTAS Z ON O.ZONA_VENTAS = Z.ZONA_VENTAS
		WHERE DATEDIFF(DAY, V.FECHA_VISITA, GETDATE()) > 60
			AND V.ID_USUARIO = $gestor
			AND V.ESTADO_VISITA = 'C'
		GROUP BY 
			V.CODIGO_SAP_CLI,
			T.NOMBRES,
			T.RAZON_COMERCIAL,
			Z.ZONA_DESCRIPCION,
			T.TELEFONO1,
			T.CIUDAD,
			T.EMAIL
		)
		SELECT
			CODIGO_SAP_CLI,
			NOMBRES,
			RAZON_COMERCIAL,
			ZONA_DESCRIPCION,
			TELEFONO1,
			CIUDAD,
			UPPER(EMAIL) AS EMAIL,
			FECHA_VISITA,
			DATEDIFF(DAY, FECHA_VISITA, GETDATE()) AS DIAS_TRANSCURRIDOS
		FROM UltimaVisita
		ORDER BY FECHA_VISITA DESC";

        $resultado = GenerarArray($query, "");

        echo json_encode(['ok' => true, 'data' => $resultado]);
        break;

    case "G_USUARIO":
		$codigo = $_POST['codigo'];

        $query = "SELECT ID, [LOGIN] FROM T_USUARIOS WHERE CODIGO_SAP = '$codigo'";

        $resultado = GenerarArray($query, "");

        echo json_encode(['ok' => true, 'data' => $resultado]);
        break;

    case "G_ID_VISITA":
		$idUsuario = intval($_POST['idUsuario']);
		$idTarea = $_POST['idTarea'];

        $query = "SELECT ID FROM T_VISITAS_VENDEDOR WHERE ID_USUARIO = $idUsuario AND COMENTARIO_VENTA = '$idTarea'";

        $resultado = GenerarArray($query, "");

        echo json_encode(['ok' => true, 'data' => $resultado]);
        break;

	case "L_DATE":
		$fecha = date("m")."-". date( "Y" );
		echo json_encode(['fecha' => $fecha]);
		break;

	case "D_TAREA":
		$idTarea = intval($_POST['idTarea']);
		$sqlCabecera = "DELETE FROM T_TAREAS_GESTION_CARTERA WHERE ID = $idTarea";
		$resultado = mssql_query($sqlCabecera);

		if ($resultado) {
			$sqlDetalle = "DELETE FROM T_TAREAS_GESTION_CARTERA_DET WHERE ID_TAREA = $idTarea";
			$resultado2 = mssql_query($sqlDetalle);

			if ($resultado2) echo json_encode(['ok' => true, 'msg' => "La tarea se eliminó correctamente"]);
			else echo json_encode(['ok' => false, 'msg' => "Error al eliminar la tarea"]);
		}

		break;	

	case "G_PROYECCION_GESTOR_X":
		$organizacion = $_POST['organizacion'];
		$zona = $_POST['zona'];
		
		$query = "DECLARE @INICIO_MES DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);
		DECLARE @FIN_MES DATE = EOMONTH(GETDATE());

		WITH BASE AS (

			SELECT
				I.CODIGO AS CODIGO_GESTOR,
				U.NOMBRES + ' ' + U.APELLIDOS AS NOMBRE_GESTOR,

				CASE 
					WHEN VC.IMPORTE > 0 
					AND VC.FECHA_PAGO < @INICIO_MES 
					THEN VC.IMPORTE 
					ELSE 0 
				END AS VENCIDO,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= @INICIO_MES 
					AND VC.FECHA_PAGO < DATEADD(DAY,7,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S1,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,7,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,14,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S2,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,14,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,21,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S3,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,21,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,28,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S4,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,28,@INICIO_MES)
					AND VC.FECHA_PAGO <= @FIN_MES
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S5

			FROM V_CARTERA VC

			INNER JOIN T_TERCEROS_INTERLOCUTOR I
				ON VC.CLIENTE = I.CODIGO_SAP
			AND I.TIPO = 'KB'

			INNER JOIN T_USUARIOS U
				ON I.CODIGO = U.CODIGO_SAP

			WHERE VC.DOCUMENTO_COMPENSACION = '-'
			AND VC.SOCIEDAD = '$organizacion'
			AND VC.ZONA_VENTAS LIKE '$zona%'

			AND EXISTS (
				SELECT 1
				FROM T_TERCEROS_ORGANIZACION O
				WHERE O.CODIGO_SAP = VC.CLIENTE
					AND UPPER(LTRIM(RTRIM(O.CONDICION_PAGO))) <> 'Z001'
			)

			AND EXISTS (
				SELECT 1
				FROM T_ZONAS_VENTAS Z
				WHERE Z.ZONA_VENTAS = VC.ZONA_VENTAS
					AND Z.N_SEG_V = 'S'
			)
		),

		GESTOR_RESUMEN AS (

			SELECT
				CODIGO_GESTOR,
				NOMBRE_GESTOR,

				SUM(VENCIDO) VENCIDO,
				SUM(S1) S1,
				SUM(S2) S2,
				SUM(S3) S3,
				SUM(S4) S4,
				SUM(S5) S5,

				SUM(VENCIDO + S1 + S2 + S3 + S4 + S5) TOTAL

			FROM BASE
			GROUP BY
				CODIGO_GESTOR,
				NOMBRE_GESTOR
		)

		SELECT
			CODIGO_GESTOR,
			NOMBRE_GESTOR,

			VENCIDO,
			S1,
			S2,
			S3,
			S4,
			S5,
			TOTAL,

			VENCIDO * 100.0 / NULLIF(TOTAL,0) AS PCT_VENCIDO,
			S1 * 100.0 / NULLIF(TOTAL,0) AS PCT_S1,
			S2 * 100.0 / NULLIF(TOTAL,0) AS PCT_S2,
			S3 * 100.0 / NULLIF(TOTAL,0) AS PCT_S3,
			S4 * 100.0 / NULLIF(TOTAL,0) AS PCT_S4,
			S5 * 100.0 / NULLIF(TOTAL,0) AS PCT_S5

		FROM GESTOR_RESUMEN
		WHERE TOTAL > 0
		ORDER BY TOTAL DESC;";

		$resultado = GenerarArray($query, "");	
		if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
		break;	

	case "G_PROYECCION_ZONAS_X":
		$organizacion = $_POST['organizacion'];
		$idUsuario = intval($_POST['idUsuario']);
		$rol = intval($_POST['rol']);
		$zona = $_POST['zona'];

		$query = "DECLARE @INICIO_MES DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);
		DECLARE @FIN_MES DATE = EOMONTH(GETDATE());

		DECLARE @ROL INT = $rol;
		DECLARE @ID_USUARIO INT = $idUsuario;

		WITH BASE AS (
			SELECT
				VC.ZONA_VENTAS,
				VC.ZONA_DESCRIPCION,
				VC.CLIENTE,
				VC.NOMBRE_CLIENTE,

				CASE 
					WHEN VC.IMPORTE > 0 
					AND VC.FECHA_PAGO < @INICIO_MES 
					THEN VC.IMPORTE ELSE 0 
				END AS VENCIDO,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(VC.FECHA_PAGO) BETWEEN 1 AND 7 
					THEN VC.IMPORTE ELSE 0 
				END AS S1,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(VC.FECHA_PAGO) BETWEEN 8 AND 14 
					THEN VC.IMPORTE ELSE 0 
				END AS S2,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(VC.FECHA_PAGO) BETWEEN 15 AND 21 
					THEN VC.IMPORTE ELSE 0 
				END AS S3,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(VC.FECHA_PAGO) BETWEEN 22 AND 28 
					THEN VC.IMPORTE ELSE 0 
				END AS S4,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(VC.FECHA_PAGO) > 28 
					THEN VC.IMPORTE ELSE 0 
				END AS S5

			FROM V_CARTERA VC
			WHERE VC.DOCUMENTO_COMPENSACION = '-'
			AND VC.SOCIEDAD = '$organizacion'
			AND VC.ZONA_VENTAS LIKE '$zona%'

			AND (
					@ROL <> 14
					OR VC.ZONA_VENTAS IN (
						SELECT ZU.ZONA_VENTAS
						FROM T_USUARIOS_ZONAS ZU
						WHERE ZU.ID_USUARIO = @ID_USUARIO
					)
			)

			AND EXISTS (
				SELECT 1
				FROM T_TERCEROS_ORGANIZACION O
				WHERE O.CODIGO_SAP = VC.CLIENTE
					AND UPPER(LTRIM(RTRIM(O.CONDICION_PAGO))) <> 'Z001'
			)

			AND EXISTS (
				SELECT 1
				FROM T_ZONAS_VENTAS Z
				WHERE Z.ZONA_VENTAS = VC.ZONA_VENTAS
					AND Z.N_SEG_V = 'S'
			)
		),

		ZONA_RESUMEN AS (
			SELECT
				ZONA_VENTAS,
				ZONA_DESCRIPCION,

				SUM(VENCIDO) AS VENCIDO,
				SUM(S1) AS S1,
				SUM(S2) AS S2,
				SUM(S3) AS S3,
				SUM(S4) AS S4,
				SUM(S5) AS S5,

				SUM(VENCIDO + S1 + S2 + S3 + S4 + S5) AS TOTAL

			FROM BASE
			GROUP BY
				ZONA_VENTAS,
				ZONA_DESCRIPCION
		)

		SELECT
			ZONA_VENTAS,
			ZONA_DESCRIPCION,

			VENCIDO,
			S1,
			S2,
			S3,
			S4,
			S5,
			TOTAL,

			VENCIDO * 100.0 / NULLIF(TOTAL, 0) AS PCT_VENCIDO,
			S1 * 100.0 / NULLIF(TOTAL, 0) AS PCT_S1,
			S2 * 100.0 / NULLIF(TOTAL, 0) AS PCT_S2,
			S3 * 100.0 / NULLIF(TOTAL, 0) AS PCT_S3,
			S4 * 100.0 / NULLIF(TOTAL, 0) AS PCT_S4,
			S5 * 100.0 / NULLIF(TOTAL, 0) AS PCT_S5

		FROM ZONA_RESUMEN
		WHERE TOTAL > 0
		ORDER BY ZONA_VENTAS;";

		$resultado = GenerarArray($query, "");	
		if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
		break;

	case "G_PROYECCION_OFICINAS":
		$organizacion = $_POST['organizacion'];

		$query = "DECLARE @SOCIEDAD VARCHAR(4) = '$organizacion';

		DECLARE @INICIO_MES DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);
		DECLARE @FIN_MES DATE = EOMONTH(GETDATE());

		WITH BASE AS (
			SELECT
				CASE 
					WHEN @SOCIEDAD = '2000' AND VC.ZONA_VENTAS LIKE '21%' THEN 'MEDELLIN'
					WHEN @SOCIEDAD = '2000' AND VC.ZONA_VENTAS LIKE '22%' THEN 'BOGOTA'
					WHEN @SOCIEDAD = '2000' AND VC.ZONA_VENTAS LIKE '23%' THEN 'CALI'
					WHEN @SOCIEDAD = '2000' AND VC.ZONA_VENTAS LIKE '24%' THEN 'BARRANQUILLA'

					WHEN @SOCIEDAD = '1000' AND VC.ZONA_VENTAS LIKE '11%' THEN 'MONTERIA'
					WHEN @SOCIEDAD = '1000' AND VC.ZONA_VENTAS LIKE '12%' THEN 'CARTAGENA'

				END AS OFICINA,

				CASE 
					WHEN VC.IMPORTE > 0 
					AND VC.FECHA_PAGO < @INICIO_MES 
					THEN VC.IMPORTE ELSE 0 
				END AS VENCIDO,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= @INICIO_MES 
					AND VC.FECHA_PAGO < DATEADD(DAY,7,@INICIO_MES)
					THEN VC.IMPORTE ELSE 0 
				END AS S1,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,7,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,14,@INICIO_MES)
					THEN VC.IMPORTE ELSE 0 
				END AS S2,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,14,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,21,@INICIO_MES)
					THEN VC.IMPORTE ELSE 0 
				END AS S3,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,21,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,28,@INICIO_MES)
					THEN VC.IMPORTE ELSE 0 
				END AS S4,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,28,@INICIO_MES)
					AND VC.FECHA_PAGO <= @FIN_MES
					THEN VC.IMPORTE ELSE 0 
				END AS S5

			FROM V_CARTERA VC

			WHERE VC.DOCUMENTO_COMPENSACION = '-'
			AND VC.SOCIEDAD = @SOCIEDAD

			AND (
					(@SOCIEDAD = '2000' AND VC.ZONA_VENTAS LIKE '2%')
				OR (@SOCIEDAD = '1000' AND VC.ZONA_VENTAS LIKE '1%')
			)

			AND EXISTS (
				SELECT 1
				FROM T_TERCEROS_ORGANIZACION O
				WHERE O.CODIGO_SAP = VC.CLIENTE
					AND UPPER(LTRIM(RTRIM(O.CONDICION_PAGO))) <> 'Z001'
			)

			AND EXISTS (
				SELECT 1
				FROM T_ZONAS_VENTAS Z
				WHERE Z.ZONA_VENTAS = VC.ZONA_VENTAS
					AND Z.N_SEG_V = 'S'
			)
		),

		OFICINA_RESUMEN AS (
			SELECT
				OFICINA,

				SUM(VENCIDO) VENCIDO,
				SUM(S1) S1,
				SUM(S2) S2,
				SUM(S3) S3,
				SUM(S4) S4,
				SUM(S5) S5,

				SUM(VENCIDO + S1 + S2 + S3 + S4 + S5) TOTAL

			FROM BASE
			WHERE OFICINA IS NOT NULL
			GROUP BY OFICINA
		)

		SELECT
			OFICINA,

			VENCIDO,
			S1,
			S2,
			S3,
			S4,
			S5,
			TOTAL,

			VENCIDO * 100.0 / NULLIF(TOTAL,0) AS PCT_VENCIDO,
			S1 * 100.0 / NULLIF(TOTAL,0) AS PCT_S1,
			S2 * 100.0 / NULLIF(TOTAL,0) AS PCT_S2,
			S3 * 100.0 / NULLIF(TOTAL,0) AS PCT_S3,
			S4 * 100.0 / NULLIF(TOTAL,0) AS PCT_S4,
			S5 * 100.0 / NULLIF(TOTAL,0) AS PCT_S5

		FROM OFICINA_RESUMEN
		WHERE TOTAL > 0
		ORDER BY TOTAL DESC;";

		$resultado = GenerarArray($query, "");	
		if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
		break;

	case "G_CLIENTES_ZONAS":
		$organizacion = $_POST['organizacion'];
		$zona = $_POST['zona'];

		$query = "DECLARE @INICIO_MES DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);
		DECLARE @FIN_MES DATE = EOMONTH(GETDATE());

		WITH BASE AS (
			SELECT
				CLIENTE,
				NOMBRE_CLIENTE,

				SUM(CASE 
					WHEN FECHA_PAGO < @INICIO_MES 
					THEN IMPORTE ELSE 0 
				END) VENCIDO,

				SUM(CASE 
					WHEN FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(FECHA_PAGO) BETWEEN 1 AND 7 
					THEN IMPORTE ELSE 0 
				END) S1,

				SUM(CASE 
					WHEN FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(FECHA_PAGO) BETWEEN 8 AND 14 
					THEN IMPORTE ELSE 0 
				END) S2,

				SUM(CASE 
					WHEN FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(FECHA_PAGO) BETWEEN 15 AND 21 
					THEN IMPORTE ELSE 0 
				END) S3,

				SUM(CASE 
					WHEN FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(FECHA_PAGO) BETWEEN 22 AND 28 
					THEN IMPORTE ELSE 0 
				END) S4,

				SUM(CASE 
					WHEN FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					AND DAY(FECHA_PAGO) > 28 
					THEN IMPORTE ELSE 0 
				END) S5,

				SUM(CASE 
					WHEN FECHA_PAGO < @INICIO_MES 
					OR FECHA_PAGO BETWEEN @INICIO_MES AND @FIN_MES
					THEN IMPORTE ELSE 0 
				END) TOTAL

			FROM V_CARTERA
			WHERE DOCUMENTO_COMPENSACION = '-'
			AND SOCIEDAD = '$organizacion'
			AND ZONA_VENTAS = '$zona'
			AND IMPORTE > 0

			AND EXISTS (
				SELECT 1
				FROM T_TERCEROS_ORGANIZACION O
				WHERE O.CODIGO_SAP = V_CARTERA.CLIENTE
				AND UPPER(LTRIM(RTRIM(O.CONDICION_PAGO))) <> 'Z001'
			)

			GROUP BY CLIENTE, NOMBRE_CLIENTE
		)

		SELECT *
		FROM BASE
		WHERE TOTAL > 0
		ORDER BY TOTAL DESC;";

		$resultado = GenerarArray($query, "");	
		if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
		break;

	case "G_CLIENTES_GESTOR":
		$organizacion = $_POST['organizacion'];
		$zona = $_POST['zona'];
		$gestor = $_POST['gestor'];

		$query = "DECLARE @INICIO_MES DATE = DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1);
		DECLARE @FIN_MES DATE = EOMONTH(GETDATE());

		DECLARE @CODIGO_GESTOR VARCHAR(20) = '$gestor';

		WITH BASE AS (

			SELECT
				VC.CLIENTE,
				VC.NOMBRE_CLIENTE,

				CASE 
					WHEN VC.IMPORTE > 0 
					AND VC.FECHA_PAGO < @INICIO_MES 
					THEN VC.IMPORTE 
					ELSE 0 
				END AS VENCIDO,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= @INICIO_MES 
					AND VC.FECHA_PAGO < DATEADD(DAY,7,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S1,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,7,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,14,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S2,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,14,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,21,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S3,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,21,@INICIO_MES)
					AND VC.FECHA_PAGO < DATEADD(DAY,28,@INICIO_MES)
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S4,

				CASE 
					WHEN VC.IMPORTE > 0
					AND VC.FECHA_PAGO >= DATEADD(DAY,28,@INICIO_MES)
					AND VC.FECHA_PAGO <= @FIN_MES
					THEN VC.IMPORTE 
					ELSE 0 
				END AS S5

			FROM V_CARTERA VC

			INNER JOIN T_TERCEROS_INTERLOCUTOR I
				ON VC.CLIENTE = I.CODIGO_SAP
			AND I.TIPO = 'KB'

			WHERE VC.DOCUMENTO_COMPENSACION = '-'
			AND VC.SOCIEDAD = '$organizacion'
			AND VC.ZONA_VENTAS LIKE '$zona%'

			AND I.CODIGO = @CODIGO_GESTOR

			AND EXISTS (
				SELECT 1
				FROM T_TERCEROS_ORGANIZACION O
				WHERE O.CODIGO_SAP = VC.CLIENTE
					AND UPPER(LTRIM(RTRIM(O.CONDICION_PAGO))) <> 'Z001'
			)

			AND EXISTS (
				SELECT 1
				FROM T_ZONAS_VENTAS Z
				WHERE Z.ZONA_VENTAS = VC.ZONA_VENTAS
					AND Z.N_SEG_V = 'S'
			)
		),

		CLIENTE_RESUMEN AS (

			SELECT
				CLIENTE,
				NOMBRE_CLIENTE,

				SUM(VENCIDO) VENCIDO,
				SUM(S1) S1,
				SUM(S2) S2,
				SUM(S3) S3,
				SUM(S4) S4,
				SUM(S5) S5,

				SUM(VENCIDO + S1 + S2 + S3 + S4 + S5) TOTAL

			FROM BASE
			GROUP BY
				CLIENTE,
				NOMBRE_CLIENTE
		)

		SELECT
			CLIENTE,
			NOMBRE_CLIENTE,

			VENCIDO,
			S1,
			S2,
			S3,
			S4,
			S5,
			TOTAL,

			VENCIDO * 100.0 / NULLIF(TOTAL,0) AS PCT_VENCIDO,
			S1 * 100.0 / NULLIF(TOTAL,0) AS PCT_S1,
			S2 * 100.0 / NULLIF(TOTAL,0) AS PCT_S2,
			S3 * 100.0 / NULLIF(TOTAL,0) AS PCT_S3,
			S4 * 100.0 / NULLIF(TOTAL,0) AS PCT_S4,
			S5 * 100.0 / NULLIF(TOTAL,0) AS PCT_S5

		FROM CLIENTE_RESUMEN
		WHERE TOTAL > 0
		ORDER BY TOTAL DESC;";

		$resultado = GenerarArray($query, "");	
		if ($resultado) echo json_encode(['ok' => true, 'data' => $resultado]);
        else echo json_encode(['ok' => false, 'data' => []]);
		break;

    case "G_TAREAS_GESTION":      
        $fechaVencimiento1 = $_POST['fechaVencimiento1'];
        $fechaVencimiento2 = $_POST['fechaVencimiento2'];
        $motivosCartera = $_POST['motivosCartera'];
        $fechaGestion1 = $_POST['fechaGestion1'];
        $fechaGestion2 = $_POST['fechaGestion2'];
        $nombreTarea = $_POST['nombreTarea'];
        $gestores = $_POST['gestores'];
        $oficina = $_POST['oficina'];
        $zonas = $_POST['zonas'];

       	$sqlSap = "SELECT 
			cartera.h_blart AS clase, 
			LTRIM(cartera.belnr,0) AS factura,
			LTRIM(cartera.kunnr,0) AS codigo_sap, 
			cartera.h_budat AS fecha,
			cartera.venci AS vencimiento, 
			(cartera.valor_signo*100) AS valor,
			DAYS_BETWEEN(cartera.VENCI, CAST(NOW() AS DATE)) AS dias_mora,
			LTRIM(d.KUNN2,0) AS codigo_gestor, 
			e.NAME1 AS nombre_gestor
		FROM \"_SYS_BIC\".\"BI-Reporting/CV_CARTERA\" AS cartera
		INNER JOIN knvp AS d ON d.kunnr = cartera.kunnr 
			AND d.parvw = 'KB' 
			AND d.vkorg = cartera.bukrs 
			AND d.vtweg = cartera.vtweg 
			AND d.parza = '000'
		INNER JOIN kna1 AS e  ON e.kunnr = d.kunn2
		WHERE LTRIM(d.KUNN2,0) IN ($gestores)
		AND cartera.venci BETWEEN '$fechaVencimiento1' AND '$fechaVencimiento2'";

		if ($zonas !== "") {
            $sqlSap .= " AND cartera.BZIRK IN ($zonas)";
        }

		//? POR AHORA ESTE FILTRO NO FUNCIONA
		if ($motivosCartera !== "") {
            $query .= " AND VV.MOTIVOS_CARTERA = $motivosCartera";
        }

		$resultado = generarArrayHana($sqlSap, "");

		if (count($resultado) > 0) {
			$codigosSap = array_map(function ($item) {
				return $item['CODIGO_SAP'];
			}, $resultado);
	
			$codigosSap = array_unique($codigosSap);
	
			$codigosSap = array_map(function ($item) {
				return "'" . $item . "'";
			}, $codigosSap);
	
			$codigosSap = implode(', ', $codigosSap);
	
	
			$sqlADG = "SELECT 
				T.CODIGO_SAP,
				T.NOMBRES AS NOMBRE_CLIENTE,
				T.RAZON_COMERCIAL,
				T.TELEFONO1,

				ISNULL(M.DESCRIPCION, 'N/A') AS MOTIVO_CARTERA,
				U.NOMBRES AS NOMBRE_GESTOR,

				VU.FECHA_VISITA AS ULTIMA_GESTION,
				VU.ESTADO_VISITA,

				O.ZONA_VENTAS,
				Z.ZONA_DESCRIPCION,
				U.ID

			FROM T_TERCEROS T WITH (NOLOCK)

			-- INTERLOCUTOR KB
			INNER JOIN T_TERCEROS_INTERLOCUTOR I WITH (NOLOCK)
				ON T.CODIGO_SAP = I.CODIGO_SAP
			AND I.TIPO = 'KB'

			-- USUARIO
			INNER JOIN T_USUARIOS U WITH (NOLOCK)
				ON I.CODIGO = U.CODIGO_SAP

			-- ÚLTIMA VISITA REAL (NO PROGRAMADA)
			OUTER APPLY (
				SELECT TOP 1
					V.FECHA_VISITA,
					V.ESTADO_VISITA,
					V.MOTIVOS_CARTERA
				FROM T_VISITAS_VENDEDOR V WITH (NOLOCK)
				WHERE V.CODIGO_SAP_CLI = T.CODIGO_SAP
				AND V.ID_USUARIO = U.ID
				AND V.ESTADO_VISITA <> 'P'
				AND CAST(V.FECHA_VISITA AS DATE)
					BETWEEN '$fechaGestion1' AND '$fechaGestion2'
				ORDER BY V.FECHA_VISITA DESC
			) VU

			-- MOTIVO CARTERA
			LEFT JOIN T_MOTIVOS_CARTERA M WITH (NOLOCK)
				ON VU.MOTIVOS_CARTERA = M.ID

			-- ORGANIZACIÓN (EVITA DUPLICADOS)
			INNER JOIN T_TERCEROS_ORGANIZACION O WITH (NOLOCK)
				ON T.CODIGO_SAP = O.CODIGO_SAP
			AND O.CANAL_DISTRIBUCION = 10

			-- ZONA
			INNER JOIN T_ZONAS_VENTAS Z WITH (NOLOCK)
				ON O.ZONA_VENTAS = Z.ZONA_VENTAS

			WHERE T.CODIGO_SAP IN ($codigosSap)";
	
			$resultado2 = GenerarArray($sqlADG, "");

			$clientes = $resultado2;
			$cartera = $resultado;
			$clientesIndexados = [];

			foreach ($clientes as $c) {
				$clientesIndexados[$c['CODIGO_SAP']] = $c;
			}

			$resultadoUnion = [];

			foreach ($cartera as $f) {
				$codigo = $f['CODIGO_SAP'];

				if (isset($clientesIndexados[$codigo])) {
					$resultadoUnion[] = [
						'CODIGO_SAP' => $codigo,
						'NOMBRE_CLIENTE' => $clientesIndexados[$codigo]['NOMBRE_CLIENTE'],
						'RAZON_COMERCIAL' => $clientesIndexados[$codigo]['RAZON_COMERCIAL'],
						'NOMBRE_GESTOR' => $clientesIndexados[$codigo]['NOMBRE_GESTOR'],
						'ULTIMA_GESTION'  => $clientesIndexados[$codigo]['ULTIMA_GESTION'],
						'TELEFONO' => $clientesIndexados[$codigo]['TELEFONO1'],
						'MOTIVO_CARTERA' => $clientesIndexados[$codigo]['MOTIVO_CARTERA'],
						'ZONA' => $clientesIndexados[$codigo]['ZONA_VENTAS'],
						'ZONA_DESCRIPCION' => $clientesIndexados[$codigo]['ZONA_DESCRIPCION'],
						'CLASE' => $f['CLASE'],
						'FACTURA' => $f['FACTURA'],
						'FECHA' => $f['FECHA'],
						'VENCIMIENTO' => $f['VENCIMIENTO'],
						'VALOR' => (float)$f['VALOR'],
						'DIAS_MORA' => (int)$f['DIAS_MORA'],
						'ID_USUARIO' => $clientesIndexados[$codigo]['ID']
					];
				}
			}

			usort($resultadoUnion, function ($a, $b) {
				if ($a['VALOR'] == $b['VALOR']) {
					return 0;
				}
				return ($a['VALOR'] < $b['VALOR']) ? 1 : -1;
			});

			if (count($resultadoUnion) > 0) echo json_encode(['ok' => true, 'data' => $resultadoUnion]);
			else echo json_encode(['ok' => false, 'data' => []]);
	
		} else {
			echo json_encode(['ok' => false, 'data' => []]);
		}
        break;

    case "I_TAREAS_GESTION":
		$datosTarea = json_decode($_POST['datosTarea'], true);
        $nombreTarea = $_POST['nombreTarea'];
        $gestor = $_POST['gestor'];
		
		$sqlCabecera = "INSERT INTO T_TAREAS_GESTION_CARTERA (NOMBRE, FECHA, GESTOR) VALUES ('$nombreTarea', GETDATE(), '$gestor');
		SELECT SCOPE_IDENTITY() AS ID_INSERTADO;";

		$resultado = mssql_query($sqlCabecera);

		if ($resultado) {
			$row = mssql_fetch_assoc($resultado);
			$idInsertado = intval($row['ID_INSERTADO']);

			$arrayIdsInsertados = [];

			if ($idInsertado > 0) {
				foreach($datosTarea as $item) {
					$codigo = $item['CODIGO_SAP'];
					$cliente = utf8_decode($item['NOMBRE_CLIENTE']);
					$razon = utf8_decode($item['RAZON_COMERCIAL']);
					$gestor = $item['NOMBRE_GESTOR'];
					$gestion = $item['ULTIMA_GESTION'];
					$telefono = $item['TELEFONO'];
					$motivo = utf8_decode($item['MOTIVO_CARTERA']);
					$zona = $item['ZONA'];
					$zonaT = $item['ZONA_DESCRIPCION'];
					$clase = $item['CLASE'];
					$factura = $item['FACTURA'];
					$fecha = $item['FECHA'];
					$vncto = $item['VENCIMIENTO'];
					$valor = $item['VALOR'];
					$dias = $item['DIAS_MORA'];
	
					$sqlDetalle = "INSERT INTO T_TAREAS_GESTION_CARTERA_DET (
						ID_TAREA,
						CODIGO_SAP,
						NOMBRE_CLIENTE,
						RAZON_COMERCIAL,
						TELEFONO,
						ZONA_VENTAS,
						ZONA_DESCRIPCION,
						ULTIMA_GESTION,
						GESTORA,
						MOTIVO_CARTERA,
						CLASE_DOC,
						NUM_FACTURA,
						FECHA_PAGO,
						FECHA_VENCIMIENTO,
						VALOR,
						DIAS_MORA
					) VALUES (
						$idInsertado, 
						'$codigo', 
						'$cliente', 
						'$razon', 
						'$telefono', 
						'$zona', 
						'$zonaT', 
						'$gestion', 
						'$gestor', 
						'$motivo', 
						'$clase', 
						'$factura', 
						'$fecha', 
						'$vncto', 
						'$valor', 
						'$dias'
					);
					SELECT SCOPE_IDENTITY() AS ID_DETALLE_INSERTADO;";

					$resultadoDetalle = mssql_query($sqlDetalle);
					$rowDetalle = mssql_fetch_assoc($resultadoDetalle);
					$idDetalleInsertado = intval($rowDetalle['ID_DETALLE_INSERTADO']);
					if ($idDetalleInsertado > 0) {
						$arrayIdsInsertados[] = array (
							'idDetalle' => $idDetalleInsertado,
							'codigoSap' => $codigo
						);
					}
				}

				echo json_encode(['ok' => true, 'arrayIds' => $arrayIdsInsertados]);
			} else {
				echo json_encode(['ok' => false, 'msg' => "Error al guardar"]);
			}
		} 

        break;

    case "I_TAREAS_PROGRAMACION":
		$datosTarea = json_decode($_POST['datosTareaProgramacion'], true);

		if (count($datosTarea) > 0) {
			foreach($datosTarea as $item) {
				$idUsuario = intval($item['idUsuario']);
				$codigoSap = $item['codigoSap'];
				$fechaVisita = $item['fechaVisita'];
				$objetivoVenta = utf8_decode($item['objetivoVenta']);
				$objetivoCartera = utf8_decode($item['objetivoCartera']);
				$tipoProgramacion = $item['tipoProgramacion'];
				$razonImprevisto = utf8_decode($item['razonImprevisto']);
				$notas = utf8_decode($item['notas']);
				$objetivoJuridica = utf8_decode($item['objetivoJuridica']);
				$tipoRegistro = $item['tipoRegistro'];
				$tipoGestion = $item['tipoGestion'];
				$comentarioVenta = $item['idTareaProgramar'];
	
				$sqlDetalleProg = "INSERT INTO T_VISITAS_VENDEDOR (  
					ID_USUARIO,
					CODIGO_SAP_CLI,
					FECHA_VISITA,
					OBJETIVO_VENTA,
					OBJETIVO_CARTERA,
					TIPO_PROGRAMACION,
					RAZON_IMPREVISTO,
					NOTAS,
					OBJETIVO_JURIDICA,
					TIPO_REGISTRO,
					TIPO_GESTION,
					COMENTARIO_VENTA 
				) VALUES (
					$idUsuario,
					'$codigoSap',
					'$fechaVisita',
					'$objetivoVenta',
					'$objetivoCartera',
					'$tipoProgramacion',
					'$razonImprevisto',
					'$notas',
					'$objetivoJuridica',
					'$tipoRegistro',
					'$tipoGestion',
					'$comentarioVenta' 
				)";

				mssql_query($sqlDetalleProg);
			}
	
			echo json_encode(['ok' => true, 'msg' => "Se insertó la programación"]);
		}

        break;

    case "I_VISITA_IMPREVISTA":
		$idUsuario = intval($_POST['idUsuario']);
		$codigoSap = $_POST['codigoSap'];
		$fechaVisita = $_POST['fechaVisita'];
		$objetivoVenta = utf8_decode($_POST['objetivoVenta']);
		$objetivoCartera = utf8_decode($_POST['objetivoCartera']);
		$tipoProgramacion = $_POST['tipoProgramacion'];
		$razonImprevisto = utf8_decode($_POST['razonImprevisto']);
		$notas = utf8_decode($_POST['notas']);
		$objetivoJuridica = utf8_decode($_POST['objetivoJuridica']);
		$tipoRegistro = $_POST['tipoRegistro'];
		$tipoGestion = $_POST['tipoGestion'];

		$sqlDetalleProg = "INSERT INTO T_VISITAS_VENDEDOR (  
			ID_USUARIO,
			CODIGO_SAP_CLI,
			FECHA_VISITA,
			OBJETIVO_VENTA,
			OBJETIVO_CARTERA,
			TIPO_PROGRAMACION,
			RAZON_IMPREVISTO,
			NOTAS,
			OBJETIVO_JURIDICA,
			TIPO_REGISTRO,
			TIPO_GESTION
		) VALUES (
			$idUsuario,
			'$codigoSap',
			'$fechaVisita',
			'$objetivoVenta',
			'$objetivoCartera',
			'$tipoProgramacion',
			'$razonImprevisto',
			'$notas',
			'$objetivoJuridica',
			'$tipoRegistro',
			'$tipoGestion'
		)
		SELECT SCOPE_IDENTITY() AS ID_INSERTADO";

		$resultado = mssql_query($sqlDetalleProg);
		$row = mssql_fetch_assoc($resultado);
		$idInsertado = intval($row['ID_INSERTADO']);
	
		echo json_encode(['ok' => true, 'idProgramacion' => $idInsertado]);
        break;

    case "S_CUMPLIMIENTO_CARTERA":		
        $oficinaSubs = $_POST["oficinaSubs"];
        $oficina = $_POST["oficina"];
        $gestor = $_POST["gestor"];   		
        $anio = $_POST["anio"];
        $mes = $_POST["mes"];        		
		
		if (date('m') == str_pad($mes, 2, "0", STR_PAD_LEFT)) $hoy = "GETDATE()";
        else $hoy = "EOMONTH('".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01')";

		$sql = "SET DATEFIRST 1 
		declare @FechaIni date = '".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01';
		declare @FechaIni2 date = '".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01';
		declare @FechaIni3 date = '".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01';
		declare @FechaFin date = EOMONTH('".$anio.str_pad($mes, 2, "0", STR_PAD_LEFT)."01') ;
		declare @Hoy date = ".$hoy.";
		declare @diashabiles float = 0;
		declare @diashabileshoy float = 0;
		declare @domingos float = 0;
				
		WHILE @FechaIni <= @FechaFin
			BEGIN					
				if  datepart(dw, @FechaIni) not in (7) and datepart(dw, @FechaIni) = (6) 
				and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' and t.ano='".$anio."') 
				SET @diashabiles = @diashabiles + 0.5
				
				if  datepart(dw, @FechaIni) not in (6, 7) and datepart(dd, @FechaIni) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' 
				and t.ano='".$anio."') SET @diashabiles = @diashabiles + 1
				set @FechaIni = dateadd(dd, 1, @FechaIni)
			END

		WHILE @FechaIni2 <= @Hoy
			BEGIN  
				if  datepart(dw, @FechaIni2) not in (7) and datepart(dw, @FechaIni2) = (6) 
				and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' and t.ano='".$anio."')     
				SET @diashabileshoy = @diashabileshoy + 0.5

				if  datepart(dw, @FechaIni2) not in (6, 7) and datepart(dd, @FechaIni2) not in (select dia from T_FESTIVOS t where t.mes='".$mes."' 
				and t.ano='".$anio."')  SET @diashabileshoy = @diashabileshoy + 1
				set @FechaIni2 = dateadd(dd, 1, @FechaIni2)
			END		
		
		/* =========================
		RECAUDOS CONTABLES
		========================= */
		SELECT 
			R.CODIGO_SAP, 
			R.ZONA_VENTAS, 
			(SUM(R.VALOR) * -1) AS VALOR
		INTO #RECAUDOS
		FROM V_REACUDO R WITH (NOLOCK)
		WHERE R.CLASE = 'DZ'
		AND R.CONDICION_PAGO <> 'Z001'
		AND YEAR(R.FECHA_CONTABILIZACION) = $anio
		AND MONTH(R.FECHA_CONTABILIZACION) = $mes
		AND R.OFICINA_VENTAS = '$oficina'
		GROUP BY R.ZONA_VENTAS, R.CODIGO_SAP;


		/* =========================
		CONSULTA PRINCIPAL
		========================= */
		SELECT 
			-- CLIENTE
			T.CODIGO_SAP AS CODIGO_SAP_CLIENTE,
			ISNULL(O.ZONA_VENTAS, '') AS ZONA_VENTAS,
			ISNULL(Z.ZONA_DESCRIPCION, '') AS ZONA_DESCRIPCION,
			ISNULL(T.NOMBRES, 'N/A') AS NOMBRE_CLIENTE,
			ISNULL(T.RAZON_COMERCIAL, 'N/A') AS RAZON_COMERCIAL,

			-- INTERLOCUTOR / GESTOR
			I.CODIGO AS CODIGO_GESTOR,
			U.NOMBRES + ' ' + U.APELLIDOS AS NOMBRE_GESTOR,

			-- ULTIMA GESTION CARTERA
			XX.FECHA_VISITA AS ULTIMA_GESTION,
			XX.MOTIVOS_CARTERA,
			ISNULL(M.DESCRIPCION, 'N/A') AS MOTIVO_CARTERA,

			-- PRESUPUESTO CARTERA
			PRESUPUESTO_CARTERA = ISNULL((
				SELECT SUM(PC.VALOR_PRESUPUESTO)
				FROM T_PRESUPUESTO_CARTERA PC
				WHERE PC.ANIO = $anio
				AND PC.MES = $mes
				AND PC.CODIGO_SAP_CLIENTE = T.CODIGO_SAP
				AND PC.ORGANIZACION_VENTAS = O.ORGANIZACION_VENTAS
			), 0),

			-- RECAUDO REAL (DETALLE)
			RECAUDO_REAL = ISNULL((
				SELECT SUM(D.VALOR_PRESUPUESTO)
				FROM T_PRESUPUESTO_CARTERA_DETALLE D WITH (NOLOCK)
				INNER JOIN V_CARTERA V 
					ON V.CLASE_DOCUMENTO = D.CLASE_DOCUMENTO
				AND V.NUMERO_DOCUMENTO = D.NUMERO_DOCUMENTO
				AND V.CLIENTE = D.CODIGO_SAP_CLIENTE
				WHERE D.CODIGO_SAP_CLIENTE = T.CODIGO_SAP
				AND D.ANIO = $anio
				AND D.MES = $mes
				AND V.DOCUMENTO_COMPENSACION = '-'
			), 0),

			-- RECAUDO CONTABLE
			RECAUDO = ISNULL((
				SELECT SUM(RC.VALOR)
				FROM #RECAUDOS RC
				WHERE RC.CODIGO_SAP = T.CODIGO_SAP
				AND RC.ZONA_VENTAS = O.ZONA_VENTAS
			), 0),
				
			DOC_MORA.NUMERO_DOCUMENTO AS DOCUMENTO_MAS_VENCIDO,
			DOC_MORA.FECHA_PAGO AS FECHA_VENCIMIENTO_DOC,
			DOC_MORA.DEMORA AS DIAS_MORA_DOCUMENTO,
			DOC_MORA.VALOR_DOCUMENTO_MORA AS VALOR_EN_MORA,

			DIAS_LABORALES = @diashabiles,
			DIAS_LABORALES_TRANSCURRIDOS = @diashabileshoy

		FROM T_TERCEROS T
		INNER JOIN T_TERCEROS_ORGANIZACION O WITH (NOLOCK)
			ON O.CODIGO_SAP = T.CODIGO_SAP
		AND O.CANAL_DISTRIBUCION = 10

		-- CARTERA COMPROMETIDA
		LEFT JOIN T_TERCEROS_CARTERA_COMPROMETIDA C
			ON C.CODIGO_SAP = T.CODIGO_SAP
		AND C.SOCIEDAD = O.ORGANIZACION_VENTAS

		-- ZONA
		INNER JOIN T_ZONAS_VENTAS Z
			ON O.ZONA_VENTAS = Z.ZONA_VENTAS

		-- INTERLOCUTOR (KB)
		INNER JOIN T_TERCEROS_INTERLOCUTOR I
			ON T.CODIGO_SAP = I.CODIGO_SAP
		AND I.TIPO = 'KB'

		-- USUARIO
		INNER JOIN T_USUARIOS U
			ON I.CODIGO = U.CODIGO_SAP

		-- ÚLTIMA GESTIÓN CARTERA
		OUTER APPLY (
			SELECT TOP 1 
				VV.MOTIVOS_CARTERA,
				VV.ID_USUARIO,
				VV.FECHA_VISITA
			FROM T_VISITAS_VENDEDOR VV
			WHERE VV.ID_USUARIO = U.ID
			AND VV.ESTADO_VISITA IN ('V','C')
			AND VV.CODIGO_SAP_CLI = T.CODIGO_SAP
			ORDER BY VV.FECHA_VISITA DESC
		) XX

		LEFT JOIN T_MOTIVOS_CARTERA M
			ON M.ID = XX.MOTIVOS_CARTERA

		/* ===========================
		DOCUMENTO CONTABLE MÁS VENCIDO
		=========================== */
		OUTER APPLY (
			SELECT TOP 1
				VC.NUMERO_DOCUMENTO,
				VC.FECHA_BASE,
				VC.FECHA_PAGO,
				VC.DEMORA,
				VC.IMPORTE AS VALOR_DOCUMENTO_MORA
			FROM V_CARTERA VC
			WHERE VC.CLIENTE = T.CODIGO_SAP
			AND VC.DOCUMENTO_COMPENSACION = '-'
			AND VC.CLASE_DOCUMENTO IN ('RV','DZ')
			AND VC.IMPORTE > 0
			AND VC.FECHA_PAGO >= DATEADD(YEAR, -2, GETDATE())
			ORDER BY VC.DEMORA DESC, VC.FECHA_PAGO ASC
		) DOC_MORA

		WHERE O.ZONA_VENTAS LIKE '$oficinaSubs%'
		AND I.CODIGO IN ('$gestor');";

		$resultado = mssql_query($sql);
		$datos = array();

      	while($row = mssql_fetch_assoc($resultado)) {		  
			$datos[] = array (   
				'codigoSap' => $row['CODIGO_SAP_CLIENTE'],
				'nombres' => utf8_encode($row['NOMBRE_CLIENTE']),
				'razonComercial' => utf8_encode($row['RAZON_COMERCIAL']),
				'motivoCartera' => $row['MOTIVO_CARTERA'],
				'ultimaGestion' => utf8_encode($row['ULTIMA_GESTION']),
				'presupuestoCartera' => $row['PRESUPUESTO_CARTERA'],
				'recaudo' => $row['RECAUDO'],
				'recaudoReal' => $row['RECAUDO_REAL'],
				'documentoMasVencido' => $row['DOCUMENTO_MAS_VENCIDO'],
				'fechaVencimiento' => $row['FECHA_VENCIMIENTO_DOC'],
				'diasMora' => $row['DIAS_MORA_DOCUMENTO'],
				'valorMora' => $row['VALOR_EN_MORA'],
				'zonaDescripcion' => utf8_encode($row['ZONA_DESCRIPCION']),
				'DiasLaborales' => number_format($row['DIAS_LABORALES'], 2),
				'DiasLaboralesTranscurridos' => $row['DIAS_LABORALES_TRANSCURRIDOS'],
			);
		}

		echo json_encode(['ok' => true, 'data' => $datos]);
   		mssql_close();
  		break;
}