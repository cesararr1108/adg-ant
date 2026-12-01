<?php
include('funciones.php');
session_start();
conectar();
switch ($_POST['op']) {

	case "s_rango_fechas":
		// Obtener el primer día del mes actual 
		$primerDiaMes = date('Y-m-01');

		// Obtener el último día del mes actual
		$ultimoDiaMes = date('Y-m-t');

		// Formatear las fechas al formato dd-mm-yyyy
		$fechaInicial = date('d-m-Y', strtotime($primerDiaMes));
		$fechaFinal = date('d-m-Y', strtotime($ultimoDiaMes));
		echo json_encode(array(
			'fecha_inicio' => '01-01-' . date("Y"),
			'fecha_final' => '31-12-' . date("Y")
		));
		break;
	case "list_prov":
		echo json_encode(GenerarArray("select distinct codigo_sap,nombre from t_proveedores_grupos order by nombre ", ""));
		break;
	case "list_grupos":
		$codigo_sap = $_POST["codigo_sap"];

		if ($_POST["codigo_sap"] != '' && $_POST["codigo_sap"] != '0') {
			echo json_encode(GenerarArray("
			select distinct 
			x.grupo_articulos,
			g.descripcion2 as grupo
			from t_proveedores_grupos x
			inner join t_grupos_articulos g on g.grupo_articulo=x.grupo_articulos
			where x.codigo_sap ='$codigo_sap'
			order by descripcion2 ", ""));
		}
		break;
	case "list_zonas_ventas":
		$oficina = $_POST["oficina"];
		$zona = substr($oficina, 0, 2);


		$zonas_activas = GenerarArray("select 
		zona_ventas,
		zona_descripcion 
		from t_zonas_ventas 
		where SUBSTRING(zona_ventas,1,2) = '$zona'
		      and n_seg_v='S'
		order by 
		zona_ventas
		", '');

		echo json_encode($zonas_activas);
		break;
	case "calcular_montos":

		$usuario = $_SESSION["ses_Id"];
		$post_fecha_ini = date('d-m-Y', strtotime('-1 year', strtotime($_POST["fecha_inicio"])));
		$post_fecha_fin = date('d-m-Y', strtotime('-1 year', strtotime($_POST["fecha_final"])));
		$fecha_inicio = Formato_Fecha_M_D_A($post_fecha_ini);
		$fecha_final = Formato_Fecha_M_D_A($post_fecha_fin);
		$vpost = ['zonas', 'proveedores_mes', 'oficina', 'crecimiento'];


		foreach ($vpost as $x) {

			if (!isset($_POST[$x])) {
				echo json_encode(array(
					'ok' => false,
					'mensaje' => 'No se envio ' . $x
				));
				return;
			}
		}

		$oficina = $_POST["oficina"];

		if (count($_POST["zonas"]) == 0) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se detectaron las zonas de ventas'
			));
			return;
		}
		if (count($_POST["proveedores_mes"][0]["grupos"]) == 0) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se detectaron los laboratorios y grupos de articulos'
			));
			return;
		}


		$cadena_grupos = '';
		$c = 0;
		$lng = count($_POST["proveedores_mes"]);
		foreach ($_POST["proveedores_mes"] as $key) {
			$grupos = $key["grupos"];
			$cadena_grupos .= "'" . implode("','", $grupos) . "'";
			$c++;
			if ($c < $lng) {
				$cadena_grupos .= ",";
			}
		}


		$cadena_zonas = "'" . implode("','", $_POST["zonas"]) . "'";

		$sql2 = "
			CREATE TABLE #VENTAS(ZONA VARCHAR(150),LAB VARCHAR(100),VENTA MONEY )
			
			SELECT DISTINCT 
			  Z.ZONA_VENTAS,
			  Z.ZONA_VENTAS+'-'+Z.ZONA_DESCRIPCION AS ZONA, 
			  M.GRUPO_ARTICULOS 
			INTO #TMP
			FROM T_ZONAS_VENTAS Z 
			INNER JOIN T_MATERIALES  M ON  M.GRUPO_ARTICULOS  IN($cadena_grupos) 
			WHERE Z.ZONA_VENTAS IN($cadena_zonas) 
			ORDER BY Z.ZONA_VENTAS;";

		$sql2 .= "
			CREATE INDEX idxtmp1 ON #TMP (GRUPO_ARTICULOS);
			
			INSERT INTO #VENTAS ( ZONA,LAB,VENTA)
			SELECT 
			  T.ZONA, 
			  G.NOMBRE 	AS LAB,
			  ROUND(ISNULL(SUM(S.VALOR_NETO),0)/6,0) 	AS VENTA
			FROM #TMP T
			INNER JOIN T_MATERIALES	M ON M.GRUPO_ARTICULOS	= T.GRUPO_ARTICULOS
			LEFT  JOIN T_FACTURACION_SAP S ON S.MATERIAL_CODIGO = M.CODIGO_MATERIAL AND S.ZONA_VENTAS = T.ZONA_VENTAS 
			AND  S.FECHA_DOCUMENTO>=CAST('$fecha_inicio' AS DATE)
			AND  S.FECHA_DOCUMENTO<=CAST('$fecha_final' AS DATE)
			LEFT  JOIN T_PROVEEDORES_GRUPOS G ON G.GRUPO_ARTICULOS	=M.GRUPO_ARTICULOS
			GROUP BY
			  T.ZONA, 
			  G.NOMBRE 
			ORDER BY
			  T.ZONA;";


		$sql2 .= " CREATE INDEX idxtmp2 ON #VENTAS (ZONA);

			declare @columns_list nvarchar(max)='';
			declare @columns_list_null nvarchar(max)='';
			declare @sql_list     nvarchar(max)='';

			SET @columns_list = N'';

			SELECT @columns_list+=N','+QUOTENAME([lab])
			  FROM
			  (
				  SELECT distinct 
				  lab
				  FROM  [DBO].#VENTAS AS p 
			  ) AS x_list;
			
			SET @columns_list_null = N'';

			SELECT @columns_list_null+=N',ISNULL('+QUOTENAME([lab])+',0) as '+QUOTENAME([lab])
			  FROM
			  (
				  SELECT distinct 
				  lab
				  FROM  [DBO].#VENTAS AS p 
			  ) AS x_list2;
			
			SET @sql_list =N'
			  SELECT  
			  	    zona'+ @columns_list_null+' FROM (
					SELECT 
					
					 venta,
					 lab,
					 zona
					 FROM [DBO].#ventas 

				  ) AS j PIVOT ( max(VENTA) FOR [LAB] in 
				   ('+STUFF(REPLACE(@columns_list, ', p.[', ',['), 1, 1, '')+')) AS p ;';
 
			EXEC sp_executesql @sql_list; ";


		$q = GenerarArray($sql2, '');
		$datos = [];
		$key = array_keys($q);
		$total = 0;
		foreach ($q as $row) {
			$datos[] = $row;

			foreach ($_POST["proveedores_mes"] as $x) {

				if (array_key_exists($x["nombre"], $row)) {
					$total = $total + $row[$x["nombre"]];
				}
			}
		}


		echo json_encode(array(
			'keys' => $key,
			'data' => $datos,
			'total' => $total,
			'nuevo_crecimiento' => round($total * ((($_POST["crecimiento"]) / 100) + 1), 0)
		));
		mssql_close();
		break;
	case "guardar_proveedor_mes":

		$usuario = $_SESSION["ses_Id"];
		$vpost = ['zonas', 'proveedores_mes', 'oficina', 'crecimiento'];

		foreach ($vpost as $x) {

			if (!isset($_POST[$x])) {
				echo json_encode(array(
					'ok' => false,
					'mensaje' => 'No se envio ' . $x
				));
				return;
			}
		}

		if (count($_POST["zonas"]) == 0) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se detectaron las zonas de ventas'
			));
			return;
		}
		if (count($_POST["zonas"]) == 0) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se detectaron los laboratorios y grupos de articulos'
			));
			return;
		}

		$insert = insertWhidthReturnId(
			array(
				'titulo' => $_POST["titulo"],
				'oficina_ventas' => $_POST["oficina"],
				'fecha_inicio' => $_POST["fecha_inicio"],
				'fecha_final' => $_POST["fecha_final"],
				'usuario' => $usuario
			),
			'T_MER_CONVENCION_ENCABEZADO',
			true
		);

		if ($insert > 0) {
			echo json_encode(array(
				'ok' => true,
				'mensaje' => 'Se insertaron correctamente los datos'
			));
			return;
		} else {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'Error al insertar los datos'
			));
			return;
		}

		break;
	case "I_PROV":

		try {


			$detalle_resp_ok = array();
			$detalle_resp_error = array();
			$descripcion = $_POST["descripcion"];
			$oficina_ventas = $_POST["oficina_ventas"];
			$usuario = $_SESSION["ses_Id"];
			$fecha_inicio = Formato_Fecha_M_D_A($_POST["fecha_inicio"]);
			$fecha_final = Formato_Fecha_M_D_A($_POST["fecha_final"]);
			$org = substr($_POST["oficina_ventas"], 0, 1) . '000';
			$id = $_POST["id_prov_mes"];

			$data = array(
				'descripcion' => $descripcion,
				'oficina_ventas' => $oficina_ventas,
				'usuario' => $usuario,
				'fecha_inicio' => $fecha_inicio,
				'fecha_final' => $fecha_final,
				'organizacion_ventas' => $org
			);


			if (count($_POST["detalle"]) == 0) {
				echo json_encode(array(
					'ok' => false,
					'mensaje' => 'No se enviaron los grupos y zonas de ventas'
				));
				return;
			}
			$insert = $id;

			if ($id == 0) {
				$insert = insertWhidthReturnId($data, 't_mer_convencion_encabezado', true);
			}

			if (!is_numeric($insert) || $insert == 0) {

				echo json_encode(array(
					'ok' => false,
					'mensaje' => 'No se puedo insertar el encabezado'
				));
				return;
			}
			$i = 0;
			$arr_detalle = json_decode($_POST["detalle"], true);

			foreach ($arr_detalle as $det) {
				$detalle = $det["grupos"];
				$zona = $det["zona"];
				$monto = $det["monto"];
				$nombre_grupo = $det["nombre_grupo"];
				$cuota = $det["cuota"];

				foreach ($detalle as $g) {
					$detalle_resp_ok[] = $det;

					$data_det = array(
						'zona_ventas' => $zona,
						'monto' => $monto,
						'cuota' => $cuota,
						'nombre' => $nombre_grupo,
						'grupo_articulos' => trim($g),
						'id_enc' => $insert
					);
					$det = insertWhidthReturnId($data_det, 't_mer_convencion_detalle', true);

					if ($det > 0) {
						$detalle_resp_ok[] = $data_det;
					} else {
						$detalle_resp_error[] = $data_det;
					}
				}
				$i++;
			}

			if (count($detalle_resp_ok) > 0) {
				echo json_encode(array(
					'ok' => true,
					'success' => $detalle_resp_ok,
					'error' => $detalle_resp_error,
				));
			} else {
				echo json_encode(array(
					'ok' => false,
					'success' => $detalle_resp_ok,
					'error' => $detalle_resp_error,
				));
			}
			//	echo  json_encode($detalle_resp_ok);


		} catch (Exception $e) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => $e->getMessage()
			));
		}


		break;
	case "L_PROV":

		$rol = $_SESSION["ses_RolesId"];
		$oficina = $_POST["oficina"];
		$titulo = $_POST["titulo"];
		$fecha_inicio = Formato_Fecha_A_M_D($_POST["fecha_inicio"]);
		$fecha_final = Formato_Fecha_A_M_D($_POST["fecha_final"]);
		//	$fecha_inicio =($_POST["fecha_inicio"]);
		//	$fecha_final  =($_POST["fecha_final"]);

		$sql = "
		select 
				e.id,
				e.descripcion as titulo,
				e.fecha_inicio,
				e.fecha_final ,
				o.descripcion as oficina ,
				e.fecha_creacion ,
				u.login as usuario,
		";
		if ($rol == 1 || $rol == 118 || $rol == 6) {
			$sql .= " 1 as modificar";
		} else {
			$sql .= " 0 as modificar";
		}

		$sql .= " from t_mer_convencion_encabezado e 
				inner join t_oficinas_ventas o on o.oficina_ventas=e.oficina_ventas 
				inner join t_usuarios u on u.id=e.usuario 		
		 where 
		 	    e.fecha_inicio >=cast('$fecha_inicio' as date)
			   and e.fecha_final <=cast('$fecha_final'as date) ";
		if ($titulo != '') {
			$sql .= " and e.titulo like '%" . $titulo . "%'";
		}

		if ($oficina != '0') {
			$sql .= "and e.oficina_ventas='$oficina' ";
		} else {
			$sql .= " and e.organizacion_ventas='" . $_SESSION["ses_NumOrg"] . "' ";
		}


		//$query = mssql_query($sql);
		echo json_encode(GenerarArray($sql, ''));


		break;
	case "S_PROV":
		$id = $_POST["id"];
		$rol = $_SESSION["ses_RolesId"];
		$id_usuario = $_SESSION["ses_Id"];

		$zonas = GenerarArray("SELECT
								U.ZONA_VENTAS
								FROM T_USUARIOS_ZONAS U 
								INNER JOIN T_USUARIOS X on X.ID=U.ID_USUARIO
								WHERE 
								 X.ID =$id_usuario
								 AND U.ZONA_VENTAS IN( SELECT ZONA_VENTAS FROM T_ZONAS_VENTAS WHERE ZONA_VENTAS LIKE '" . substr($_SESSION["ses_OfcVentas"], 0, 2) . "%' AND N_SEG_V='S')", '');

		$valores = array_column($zonas, 'ZONA_VENTAS');
		$cadena_zonas = "'" . implode("','", $valores) . "'";
		$sql = " 
			SELECT DISTINCT
			Z.ZONA_VENTAS,
			Z.GRUPO_ARTICULOS,
			E.FECHA_INICIO,
			E.FECHA_FINAL,
			E.ORGANIZACION_VENTAS
			INTO #ZONAS_GRUPOS
			FROM T_MER_CONVENCION_DETALLE Z
			INNER JOIN T_MER_CONVENCION_ENCABEZADO E ON E.ID=Z.ID_ENC
			WHERE Z.ID_ENC =$id";


		if ($rol == 14 || $rol == 12) {
			//	$sql.=" AND Z.ZONA_VENTAS IN( $cadena_zonas  )";
		}

		$sql .= "

			DECLARE @FECHA_INICIO DATE =(SELECT TOP 1 FECHA_INICIO FROM  #ZONAS_GRUPOS);
			DECLARE @FECHA_FINAL  DATE =(SELECT TOP 1 FECHA_FINAL  FROM  #ZONAS_GRUPOS);

			CREATE TABLE  #DATOS_VENTAS(
			   P_NETO MONEY,
			   GRUPO_ARTICULOS VARCHAR(20),
			   FECHA_HORA DATETIME,
			   ZONA_VENTAS VARCHAR(10),
			   ORGANIZACION_VENTAS VARCHAR(4)
			);

			INSERT INTO #DATOS_VENTAS(
			   P_NETO,
			   GRUPO_ARTICULOS,
			   FECHA_HORA,
			   ZONA_VENTAS,
			   ORGANIZACION_VENTAS
			)
			SELECT 
			V1.P_NETO,
			V1.GRUPO_ARTICULOS,
			V1.FECHA_HORA,
			V1.ZONA_VENTAS,
			V1.ORGANIZACION_VENTAS
			FROM V_FACTURACION V1 
			WHERE     V1.ZONA_VENTAS        IN( SELECT DISTINCT ZONA_VENTAS         FROM #ZONAS_GRUPOS )
				  AND V1.GRUPO_ARTICULOS    IN( SELECT DISTINCT GRUPO_ARTICULOS     FROM #ZONAS_GRUPOS )
				  AND V1.ORGANIZACION_VENTAS= ( SELECT DISTINCT ORGANIZACION_VENTAS FROM #ZONAS_GRUPOS )
				  AND CAST(V1.FECHA_HORA AS DATE)>=CAST(@FECHA_INICIO AS DATE)
				  AND CAST(V1.FECHA_HORA AS DATE)<=CAST(@FECHA_FINAL  AS DATE)
				  AND (V1.TIPO_FACTURA LIKE 'ZF%' OR V1.TIPO_FACTURA LIKE 'ZN%')

			
			SELECT 
            D.NOMBRE AS LAB,
            D.ZONA_VENTAS+' - '+Z.ZONA_DESCRIPCION AS ZONA,
            CAST( CAST(D.MONTO AS NUMERIC(19,0)) AS VARCHAR)+'*'+CAST( CAST(ISNULL(SUM( V.P_NETO),0) AS NUMERIC(19,0)) AS VARCHAR) AS  VENTA
            INTO #VENTAS
            FROM  T_MER_CONVENCION_DETALLE D
            INNER JOIN T_MER_CONVENCION_ENCABEZADO 	E ON E.ID			=D.ID_ENC
            LEFT  JOIN T_ZONAS_VENTAS 				Z ON Z.ZONA_VENTAS  =D.ZONA_VENTAS  
            LEFT  JOIN #DATOS_VENTAS 				V ON V.ZONA_VENTAS	=D.ZONA_VENTAS 
													AND V.GRUPO_ARTICULOS     = D.GRUPO_ARTICULOS
													AND V.ORGANIZACION_VENTAS = E.ORGANIZACION_VENTAS
			WHERE D.ID_ENC =$id  ";

		if ($rol == 14 || $rol == 12) {
			//$sql.=" and d.zona_ventas in( $cadena_zonas  )";
		}

		$sql .= "
			group by 
			d.MONTO,
			d.NOMBRE,
			d.ZONA_VENTAS,
			z.ZONA_DESCRIPCION
			order by 
			d.NOMBRE";

		$sql .= "	declare @columns_list nvarchar(max)='';
			declare @columns_list_null nvarchar(max)='';
			declare @sql_list     nvarchar(max)='';

			SET @columns_list = N'';

			SELECT @columns_list+=N','+QUOTENAME([lab])
			  FROM
			  (
				SELECT distinct 
				lab
				FROM  [DBO].#VENTAS AS p 
			  ) AS x_list;

			SET @columns_list_null = N'';

			SELECT @columns_list_null+=N',ISNULL('+QUOTENAME([lab])+',0) as '+QUOTENAME([lab])
			  FROM
			  (
				SELECT distinct 
				lab
				FROM  [DBO].#VENTAS AS p 
			  ) AS x_list2;

			SET @sql_list =N'
						  SELECT  
								zona'+ @columns_list_null+' FROM (
								SELECT
								 venta,
								 lab,
								 zona
								 FROM [DBO].#ventas 

			) AS j PIVOT ( max(VENTA) FOR [LAB] in 
			('+STUFF(REPLACE(@columns_list, ', p.[', ',['), 1, 1, '')+')) AS p ;';

			EXEC sp_executesql @sql_list; ";

		$q = GenerarArray($sql, '');
		$data_keys = $q[0];
		$key = array_keys($data_keys);

		$datos_periodos = GenerarArray("
		select top 1
		DATEDIFF(month,e.fecha_inicio,fecha_final) as periodo,
		DATEDIFF(month,e.fecha_inicio,getdate()) as peridodo_transcurrido 
		from t_mer_convencion_encabezado e
		where e.id=$id
	", '');

		array_shift($key);
		echo json_encode(array(
			'keys' => $key,
			'data' => $q,
			'periodo' => $datos_periodos[0]["periodo"],
			'peridodo_transcurrido' => $datos_periodos[0]["peridodo_transcurrido"] > 0 ? $datos_periodos[0]["peridodo_transcurrido"] : 1
		));
		mssql_close();
		break;
	case "titulo_proveedor":
		$oficina = $_SESSION["ses_OfcVentas"];

		if (isset($_POST["oficina"])) {
			if ($_POST["oficina"] != '0') {
				$oficina = $_POST["oficina"];
			}
		}
		$nombre_bodega = GenerarArray("SELECT 
		 'CONVENCION '+CAST(YEAR(GETDATE()) AS VARCHAR) +' '+descripcion  AS descripcion
		FROM 
		t_oficinas_ventas 
		WHERE oficina_ventas='" . $oficina . "'", '');
		echo json_encode($nombre_bodega);
		break;
	case "D_PROV":

		$id = $_POST["id"];

		if (!is_numeric($id)) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'El id de evento no es valido'
			));
			return;
		}
		$delProvDetalle = mssql_query(" DELETE FROM T_MER_CONVENCION_DETALLE WHERE ID_ENC =" . $id);

		if (!$delProvDetalle) {

			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se pudo eliminar el proveedor del mes'
			));
			return;
		}

		$delProvEnc = mssql_query("DELETE FROM T_MER_CONVENCION_ENCABEZADO WHERE ID=" . $id);

		if (!$delProvEnc) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se pudo eliminar el proveedor del mes'
			));
			return;
		}

		echo json_encode(array(
			'ok' => true,
			'mensaje' => 'Se eliminaron correctamente los datos'
		));

		break;
	case "S_LAB":
		$id = $_POST["id"];
		$sql = GenerarArray(" SELECT DISTINCT NOMBRE AS lab FROM T_MER_CONVENCION_DETALLE WHERE ID_ENC =" . $id . " ORDER BY NOMBRE ", '');
		echo json_encode($sql);
		break;
	case "L_GRUPOS_PROV_MES":
		$id = $_POST["id"];
		$sql = GenerarArray("SELECT 
		M.GRUPO_ARTICULO AS grupo_articulos,
		M.DESCRIPCION2 +' - '+ M.GRUPO_ARTICULO AS lab
		FROM T_GRUPOS_ARTICULOS M
		WHERE M.GRUPO_ARTICULO NOT IN( SELECT DISTINCT GRUPO_ARTICULOS FROM  T_MER_CONVENCION_DETALLE WHERE ID_ENC=$id )
		ORDER BY DESCRIPCION2 ", "");
		echo json_encode($sql);
		break;
	case "L_ZONAS_PROV_MES":
		$id = $_POST["id"];
		$nombre = $_POST["nombre"];
		$sql = GenerarArray("SELECT 
		M.ZONA_VENTAS+'-'+Z.ZONA_DESCRIPCION AS zona,
		M.monto
		FROM T_MER_CONVENCION_DETALLE M
		INNER JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS=M.ZONA_VENTAS
		WHERE M.ID_ENC=$id AND M.NOMBRE='$nombre'
		GROUP BY
		M.ZONA_VENTAS,Z.ZONA_DESCRIPCION,M.MONTO
		ORDER BY M.ZONA_VENTAS ", "");
		echo json_encode($sql);

		break;
	case "add_grupo":

		if (!isset($_POST["datos"])) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se enviaron las zonas y montos'
			));
		}
		if (!isset($_POST["id"])) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se enviaron el id del proveedor del mes'
			));
		}
		if (!isset($_POST["grupos"])) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se enviaron los grupos de articulos'
			));
		}
		$nombre = $_POST["nombre"];
		$datos = $_POST["datos"];
		$id = $_POST["id"];
		$grupos = $_POST["grupos"];

		if (count($datos) == 0) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se enviaron las zonas y montos'
			));
		}
		if (count($grupos) == 0) {
			echo json_encode(array(
				'ok' => false,
				'mensaje' => 'No se enviaron los grupos de articulos'
			));
		}

		foreach ($datos as $d) {
			$zona = trim($d["zona"]);
			$monto = $d["monto"];
			foreach ($grupos as $g) {
				$data_det = array(
					'zona_ventas' => $zona,
					'monto' => $monto,
					'nombre' => $nombre,
					'grupo_articulos' => trim($g),
					'id_enc' => $id
				);

				$det = insertWhidthReturnId($data_det, 't_mer_convencion_detalle', true);
			}
		}

		echo json_encode(array(
			'ok' => true,
			'mensaje' => 'Se insertaron correctamente los registros'
		));

		break;
	case "L_ZONAS_GRUPOS":
		$id = $_POST["id"];
		$data = GenerarArray("SELECT distinct 
			d.NOMBRE as lab,
			d.ZONA_VENTAS+'-'+z.ZONA_DESCRIPCION as zona,
			d.MONTO as monto
			into #ZONAS
			from T_MER_CONVENCION_DETALLE d 
			left join t_zonas_ventas z on z.ZONA_VENTAS=d.ZONA_VENTAS
			where d.ID_ENC=$id 
			
			SELECT 
			*
			into #datos 
			from #zonas
			order by 
			lab
			declare @columns_list nvarchar(max)='';
			declare @columns_list_null nvarchar(max)='';
			declare @sql_list     nvarchar(max)='';
			
			SET @columns_list = N'';
			
			SELECT @columns_list+=N','+QUOTENAME([lab])
			FROM
			(
			SELECT distinct 
			lab
			FROM  [DBO].#datos AS p 
			) AS x_list;
						
			SET @columns_list_null = N'';
			
			SELECT @columns_list_null+=N',ISNULL('+QUOTENAME([lab])+',0) as '+QUOTENAME([lab])
			FROM
			(
			SELECT distinct 
			lab
			FROM  [DBO].#datos AS p 
			) AS x_list2;
						
			SET @sql_list =N'
			SELECT  
			zona'+ @columns_list_null+' FROM (
			SELECT 
			monto,
			lab,
			zona
			FROM [DBO].#datos 
			
			) AS j PIVOT ( max(monto) FOR [LAB] in 
			('+STUFF(REPLACE(@columns_list, ', p.[', ',['), 1, 1, '')+')) AS p ;';
			
			EXEC sp_executesql @sql_list;", '');


		echo json_encode(array(
			'data' => $data,
			'keys' => array_keys($data[0])
		));
		break;
	case "UPDATE_MONTOS":
		$nombre = trim($_POST["nombre"]);
		$monto = trim($_POST["monto"]);
		$zona = trim($_POST["zona"]);
		$id = $_POST["id"];
		//valido si existe ese monto para ese laboratorio 
		$existe = GenerarArray("
			SELECT 
			 *
			FROM T_MER_CONVENCION_DETALLE
			WHERE NOMBRE='$nombre' AND ZONA_VENTAS='$zona' AND ID_ENC=$id
		", '');

		if (count($existe) > 0) {
			//busco la zona 
			$sql = mssql_query("UPDATE
			T_MER_CONVENCION_DETALLE 
			SET MONTO=$monto 
			WHERE 
			NOMBRE='$nombre'
			AND ZONA_VENTAS='$zona' 
			AND ID_ENC=$id ");


			if ($sql) {
				echo json_encode(array(
					'existe' => true,
					'ok' => true,
					'datos' => []
				));
			} else {
				echo json_encode(array(
					'existe' => true,
					'ok' => false,
					'datos' => []
				));
			}

		} else {

			$datos = GenerarArray("select distinct 
									d.cuota,
									d.nombre,
									d.grupo_articulos
									from T_MER_CONVENCION_DETALLE d
									where d.NOMBRE='$nombre' and d.ID_ENC=$id ", '');

			echo json_encode(array(
				'existe' => false,
				'ok' => false,
				'datos' => $datos
			));
		}

		break;
	case "ADD-MONTO":

		$id_enc = $_POST["id_enc"];
		$zona = $_POST["zona"];
		$nombre = $_POST["nombre"];
		$cuota = $_POST["cuota"];
		$monto = $_POST["monto"];
		$grupo_articulos = explode(",", $_POST["grupo_articulos"]);
		$ok = true;
		foreach ($grupo_articulos as $r) {

			$insert = mssql_query("INSERT INTO T_MER_CONVENCION_DETALLE(
				ZONA_VENTAS,
				MONTO,
				NOMBRE,
				GRUPO_ARTICULOS,
				ID_ENC,
				FECHA_CREACION,
				CUOTA
			)VALUES(
				'$zona',
				$monto,
				'$nombre',
				'$r',
				$id_enc,
				getdate(),
				$cuota
			)");

			if (!$insert) {
				$ok = false;
			}
		}

		echo json_encode(array(
			'ok' => $ok
		));

		break;
	case "D_ZONA_PROV_MES":
		$id = $_POST["id"];
		$zona = trim($_POST["zona"]);

		$sql = mssql_query(" DELETE FROM T_MER_CONVENCION_DETALLE WHERE ZONA_VENTAS='$zona' AND ID_ENC=$id ");

		if ($sql) {
			echo json_encode(array(
				'ok' => true
			));
		} else {
			echo json_encode(array(
				'ok' => false
			));
		}
		break;
	case "DATA_ENC":
		$id = $_POST["id"];

		$data = GenerarArray("SELECT 
							 descripcion ,
							 FORMAT(fecha_inicio, 'dd-MM-yyyy') as fecha_inicio,
							 FORMAT(fecha_final, 'dd-MM-yyyy') as fecha_final,
							 oficina_ventas
							FROM T_MER_CONVENCION_ENCABEZADO 
							WHERE id=$id ", '');
		echo json_encode($data);

		break;
	case "S_GENERAL":
		//print_r($_POST);
		$fecha_inicio = ($_POST["fecha_inicio"]);
		$fecha_final = ($_POST["fecha_final"]);
		$org = $_POST["org"];


		$resultado = GenerarArray(" 
		SELECT DISTINCT
		X.ID 
		FROM T_MER_CONVENCION_DETALLE D 
		INNER JOIN T_MER_CONVENCION_ENCABEZADO X ON X.ID=D.ID_ENC  
		WHERE CAST(X.FECHA_CREACION AS DATE) >= CAST('$fecha_inicio' AS DATE) 
		  AND CAST(X.FECHA_CREACION AS DATE) <= CAST('$fecha_final' AS DATE)
		  AND X. ORGANIZACION_VENTAS=" . $org, '');

		$ids = array();
		// Recorrer los resultados y almacenar los IDs en el array
		foreach ($resultado as $fila) {
			$ids[] = $fila['ID'];
		}


		$sql = "
			SELECT DISTINCT
				Z.ZONA_VENTAS,
				Z.GRUPO_ARTICULOS,
				E.FECHA_INICIO,
				E.FECHA_FINAL,
				E.ORGANIZACION_VENTAS
				INTO #ZONAS_GRUPOS
				FROM T_MER_CONVENCION_DETALLE Z
				INNER JOIN T_MER_CONVENCION_ENCABEZADO E ON E.ID=Z.ID_ENC
				WHERE Z.ID_ENC  IN(" . implode(",", $ids) . ")
		
				DECLARE @FECHA_INICIO DATE =(SELECT TOP 1 FECHA_INICIO FROM  #ZONAS_GRUPOS);
				DECLARE @FECHA_FINAL  DATE =(SELECT TOP 1 FECHA_FINAL  FROM  #ZONAS_GRUPOS);

				CREATE INDEX ZONAS_GRUPOS ON [dbo].#ZONAS_GRUPOS (ZONA_VENTAS);
				CREATE INDEX GRUPO_ARTICULOS ON [dbo].#ZONAS_GRUPOS (GRUPO_ARTICULOS);
		
				SELECT 
					V1.P_NETO,
					V1.GRUPO_ARTICULOS,
					V1.FECHA_HORA,
					V1.ZONA_VENTAS,
					V1.ORGANIZACION_VENTAS
					INTO #DATOS_VENTAS
					FROM V_FACTURACION V1 
					WHERE     V1.ZONA_VENTAS        IN( SELECT DISTINCT ZONA_VENTAS         FROM #ZONAS_GRUPOS )
						  AND V1.GRUPO_ARTICULOS    IN( SELECT DISTINCT GRUPO_ARTICULOS     FROM #ZONAS_GRUPOS )
						  AND V1.ORGANIZACION_VENTAS= '$org'
						  AND CAST(V1.FECHA_HORA AS DATE)>=CAST(@FECHA_INICIO AS DATE)
						  AND CAST(V1.FECHA_HORA AS DATE)<=CAST(@FECHA_FINAL  AS DATE)
						  AND (V1.TIPO_FACTURA LIKE 'ZF%' OR V1.TIPO_FACTURA LIKE 'ZN%')


				CREATE INDEX ZONAS_GRUPOS ON [dbo].#DATOS_VENTAS (ZONA_VENTAS);
				CREATE INDEX GRUPO_ARTICULOS ON [dbo].#DATOS_VENTAS (GRUPO_ARTICULOS);
					
				SELECT DISTINCT 
					SUBSTRING( D.ZONA_VENTAS,1,2) AS ZONA,
					d.NOMBRE AS LAB,
					CAST((d.CUOTA) AS NUMERIC(19,0))    AS  CUOTA,
					CAST(SUM( V.P_NETO) AS NUMERIC(19,0))  AS  VENTA
					INTO #VENTAS
					from  t_mer_convencion_encabezado e
					inner join t_mer_convencion_detalle d  on e.id=d.id_enc
					left  join t_zonas_ventas z on z.zona_ventas =d.zona_ventas  
					left  join #DATOS_VENTAS v on v.ZONA_VENTAS=d.ZONA_VENTAS 
											and cast(v.FECHA_HORA as date) >= e.FECHA_INICIO
											and cast(v.FECHA_HORA as date)<= e.FECHA_FINAL
											and v.GRUPO_ARTICULOS=d.GRUPO_ARTICULOS
											and v.ORGANIZACION_VENTAS='$org'
					WHERE D.ID_ENC  in(" . implode(",", $ids) . ")
					group by 
					d.NOMBRE,
					D.CUOTA,
					SUBSTRING( D.ZONA_VENTAS,1,2)
					order by 
					d.NOMBRE	


					SELECT 
					LAB ,
					SUM(CUOTA) AS CUOTA,
					SUM(VENTA) AS VENTA,
					ROUND((SUM(VENTA)/SUM(CUOTA))*100,2) AS CUMP
					FROM #VENTAS
					GROUP BY
					LAB
					ORDER BY
					ROUND(SUM(CUOTA)/SUM(VENTA),0) DESC

		";

		$general = GenerarArray($sql, "");
		echo json_encode($general);

		break;
	case "S_ZONAS_VENTAS":
		$id_usuario = $_SESSION["ses_Id"];
		$rol = $_SESSION["ses_RolesId"];

		if ($rol == 14 || $rol == 12) {
			$sql = "SELECT 
			U.ZONA_VENTAS
			FROM T_USUARIOS_ZONAS U 
			INNER JOIN T_USUARIOS X on X.ID=U.ID_USUARIO
			WHERE 
				X.ID =$id_usuario
				AND U.ZONA_VENTAS IN( 
				SELECT 
				ZONA_VENTAS 
				FROM 
				T_ZONAS_VENTAS WHERE 
				ZONA_VENTAS LIKE '" . substr($_SESSION["ses_OfcVentas"], 0, 2) . "%' AND N_SEG_V='S')";

		} else {
			$sql = "SELECT 
					Z.ZONA_VENTAS
					FROM T_ZONAS_VENTAS Z 
				WHERE 
					   Z.ZONA_VENTAS
					IN( 
					SELECT 
					ZONA_VENTAS
					 FROM T_ZONAS_VENTAS 
					 WHERE ZONA_VENTAS LIKE '" . substr($_SESSION["ses_OfcVentas"], 0, 2) . "%' AND N_SEG_V='S')";

		}

		$zonas = GenerarArray($sql, '');

		echo json_encode($zonas);
		break;
}
?>