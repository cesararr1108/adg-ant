<?php
include('funciones.php');
session_start();
conectar();
switch ($_POST['op']) {

	case 'Usuario_consolida': {
			$sp = mssql_init('P_CONSOLIDADOR');
			mssql_bind($sp, '@CANASTA', $_POST['canasta'], SQLVARCHAR, false, false) or die("ERROR EN: CANASTA");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: OP");
			$r  = mssql_execute($sp);
			// echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			mssql_close();
		}
		break;
	case 'Asignar_calle_consolidacion': {
			$sp = mssql_init('P_CONSOLIDADOR');
			mssql_bind($sp, '@CANASTA', $_POST['cod_canasta'], SQLVARCHAR, false, false) or die("ERROR EN: NUMERO");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			mssql_bind($sp, '@UBICACION_CONSOLIDACION', $_POST['calle_consolidado_nueva'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@ID_USR_CONSOLIDA', $_POST['id_usr'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			$r  = mssql_execute($sp);
			// echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			mssql_close();
		}
		break;
	case 'Asignar_empacador': {
			$sp = mssql_init('P_CONSOLIDADOR');
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@CANASTA', $_POST['cod_canasta'], SQLVARCHAR, false, false) or die("ERROR EN: CANASTA");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: OPCION");
			mssql_bind($sp, '@ID_USR_EMPACADOR', $_POST['id_usr_empaca'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO EMPACADOR");
			mssql_bind($sp, '@OFICINA', $_POST['oficina'], SQLVARCHAR, false, false) or die("ERROR EN: OFICINA DEL USUARIO");
			mssql_bind($sp, '@OTF', $_POST['ot'], SQLVARCHAR, false, false) or die("ERROR EN: OT");
			mssql_bind($sp, '@FACTURA', $_POST['nfactura'], SQLVARCHAR, false, false) or die("ERROR EN: FACTURA");
			$r  = mssql_execute($sp);
			// echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			
		/*=====================================================================
		 * INICIO: Registro automático en tabla de auditoría de facturación
		 * Descripción: Inserta o actualiza el registro de auditoría cuando
		 *              se asigna un empacador a una OT
		 * Fecha: 01/11/2025
		 *====================================================================*/
		$numero_ot = $_POST['ot'];
		$almacen = $_POST['almacen'];
		$oficina = $_POST['oficina'];  
		$factura_sap = $_POST['nfactura'];
		$empacador_adg = $_POST['id_usr_empaca'];
		
		// --- PASO 1: Verificar cantidad de posiciones de la OT (máximo 30) ---
		$check_posiciones_sql = "SELECT COUNT(tsod.POSICION_OT) AS posiciones, 
								 SUM(tsod.CANTIDAD) AS total_cantidad
								 FROM T_SEPARACION_OT_DETALLE tsod
								 WHERE tsod.ALMACEN = '$almacen' 
								 AND tsod.NUMERO_OT = '$numero_ot'";
		$check_posiciones_result = mssql_query($check_posiciones_sql);
		$posiciones_row = mssql_fetch_array($check_posiciones_result);
		$num_posiciones = $posiciones_row ? intval($posiciones_row['posiciones']) : 0;
		
		// --- PASO 2: Verificar límite diario de auditorías (máximo 10 por día) ---
		$check_limite_sql = "SELECT NumeroAuditorias FROM AuditoriasDiarias 
							 WHERE Oficina = '$oficina' AND Fecha = CAST(GETDATE() AS DATE)";
		$check_limite_result = mssql_query($check_limite_sql);
		$limite_row = mssql_fetch_array($check_limite_result);
		
		// Si no existe registro para hoy, el contador es 0
		$auditorias_hoy = $limite_row ? intval($limite_row['NumeroAuditorias']) : 0;
		
		// --- PASO 3: Validar ambas condiciones: posiciones <= 30 Y auditorías < 10 ---
		if ($num_posiciones <= 30 && $auditorias_hoy < 10) {
		
			// Verificar si ya existe un registro para esta OT
			$check_sql = "SELECT COUNT(*) AS existe FROM MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO WHERE OT = '$numero_ot'";
			$check_result = mssql_query($check_sql);
			$check_row = mssql_fetch_array($check_result);
		
			if ($check_row['existe'] > 0) {
				// Actualizar registro existente
				$sql_audit = "UPDATE MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO 
						   SET ESTADO = 'P', 
						   OFICINA = '$almacen',
						   NUMERO_FACTURA = '$factura_sap',
						   AUDITA = '$empacador_adg',
						   FECHA_INICIO = GETDATE() 
						   WHERE OT = '$numero_ot'";
			} else {
				// Insertar nuevo registro
				$sql_audit = "INSERT INTO MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO 
						(OFICINA, TIPO_FACTURA, NUMERO_FACTURA, AUDITA, FECHA_INICIO, FECHA_FIN, ESTADO, OT) 
						VALUES 
						('$oficina', '', '$factura_sap', '$empacador_adg', GETDATE(), NULL, 'P', '$numero_ot')";
			}
		
			$result_audit = mssql_query($sql_audit);
		
			// Si la auditoría se guardó exitosamente, actualizar contador diario
			if ($result_audit) {
				// Verificar si ya existe registro en AuditoriasDiarias para hoy
				if ($limite_row) {
					// UPDATE: Incrementar el contador
					$update_contador_sql = "UPDATE AuditoriasDiarias 
											SET NumeroAuditorias = NumeroAuditorias + 1 
											WHERE Oficina = '$oficina' AND Fecha = CAST(GETDATE() AS DATE)";
					mssql_query($update_contador_sql);
				} else {
					// INSERT: Crear nuevo registro con contador en 1
					$insert_contador_sql = "INSERT INTO AuditoriasDiarias (Oficina, Fecha, NumeroAuditorias) 
											VALUES ('$oficina', CAST(GETDATE() AS DATE), 1)";
					mssql_query($insert_contador_sql);
				}
			} else {
				// Registrar error si falla
				error_log("Error al guardar auditoría para OT $numero_ot: " . mssql_get_last_message());
			}
		
		} else {
			// No cumple con las condiciones: registrar en log
			if ($num_posiciones > 30) {
				error_log("OT $numero_ot excede el límite de 30 posiciones ($num_posiciones posiciones). No se registró auditoría.");
			}
			if ($auditorias_hoy >= 10) {
				error_log("Límite diario de auditorías alcanzado para oficina $oficina (10/10). No se registró OT $numero_ot");
			}
		}
		/*=====================================================================
		 * FIN: Registro automático en tabla de auditoría de facturación
		 *====================================================================*/

			$sql_update = "UPDATE T_AUDITORIA_FACTURACION_ENCABEZADO 
			SET AUDITA='" . $_POST['id_usr_empaca'] . "'
			WHERE NUMERO_FACTURA = '" . $_POST['nfactura'] . "' ";
			mssql_query($sql_update);
			mssql_close();
		}
		break;
	case 'Listar_canastas_que_puede_eliminar': {
			$sql = "SELECT OT,CANASTA,ESTADO FROM T_SEPARACION_CANASTAS WHERE OT = '" . $_POST['ot'] . "'
					AND ALMACEN = '" . $_POST['almacen'] . "' AND ID_USR IN (
				SELECT
					T.ID_USR 
				FROM
					T_SEPARACION_CANASTAS T
				WHERE
					OT = '" . $_POST['ot'] . "'
					AND ALMACEN = '" . $_POST['almacen'] . "'
					AND ESTADO = '2'
				GROUP BY
					T.ID_USR
				HAVING
					COUNT(CANASTA) >= 2);";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;
	case 'Liberar_canastas': {
			$sql = "UPDATE T_SEPARACION_CANASTAS 
			 SET ESTADO ='6' WHERE OT =" . $_POST['ot'] . " AND CANASTA='" . $_POST['canasta'] . "' AND ALMACEN='" . $_POST['almacen'] . "';
			 UPDATE T_CANASTAS 
			 SET ESTADO ='0', ULTIMO_USUARIO='' WHERE COD_CANASTA='" . $_POST['canasta'] . "' AND ALMACEN='" . $_POST['almacen'] . "';
			 SELECT OT,CANASTA,ESTADO FROM T_SEPARACION_CANASTAS WHERE OT ='" . $_POST['ot'] . "' AND ALMACEN='" . $_POST['almacen'] . "';";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;
	case 'Informacion_canasta': {
			$sp = mssql_init('P_INFORMACION_CANASTA');
			mssql_bind($sp, '@CANASTA', $_POST['canasta'], SQLVARCHAR, false, false) or die("ERROR EN: NUMERO");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			$r  = mssql_execute($sp);
			//echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			mssql_close();
		}
		break;
	case 'AddMaterial': {
			$sp = mssql_init('P_SEPARACION_MATERIALES');
			mssql_bind($sp, '@OT', $_POST['ot'], SQLVARCHAR, false, false) or die("ERROR EN: NUMERO");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			mssql_bind($sp, '@ID_USR', $_POST['id_usr'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			mssql_bind($sp, '@CALLE', $_POST['calle'], SQLVARCHAR, false, false) or die("ERROR EN: CALLE");
			mssql_bind($sp, '@CANTIDAD_S', $_POST['can_separada'], SQLINT4, false, false) or die("ERROR EN: CANTIDAD SEPARADA");
			mssql_bind($sp, '@EAN', $_POST['material'], SQLVARCHAR, false, false) or die("ERROR EN: EAN");
			$r  = mssql_execute($sp);
			// echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			mssql_close();
		}
		break;

	case 'recuperar_facturas': {
			$sql = "SELECT  
						LTAP.TANUM AS NUM_OT,
						CAST(VBRK.VBELN AS int) AS NUM_FACTURA
					FROM 
						LTAK -- OT
					JOIN 
						LTAP ON LTAK.TANUM = LTAP.TANUM -- Ubicaciones de OT
					JOIN 
						LIKP ON LTAP.VBELN = LIKP.VBELN -- Entrega
					JOIN 
						VBRP ON VBRP.VGBEL = LIKP.VBELN -- Factura relacionada con entrega
					JOIN 
						VBRK ON VBRP.VBELN = VBRK.VBELN -- Cabecera de factura

						WHERE 
						LTAK.LGNUM = '" . $_POST['almacen'] . "'
						AND LTAK.TANUM = '" . $_POST['ot'] . "'
					GROUP BY LTAP.TANUM ,vbrk.vbeln;";
			$result1 = generarArrayHana($sql);
			echo json_encode($result1);
		}
		break;
	case 'Confirmar_canasta_prefacturacion': {
			$sql = "UPDATE T_SEPARACION_CANASTAS SET CANASTA_PREFACTURA=1 WHERE OT = '" . $_POST['ot'] . "' and ALMACEN = '" . $_POST['almacen'] . "'and CANASTA = '" . $_POST['canasta'] . "';";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;

	case 'Guardar_nfactura_sap': {
			conectar();
			// Nueva consulta para obtener OT secundaria y almacén secundario si existen
			$sql_ot_secundaria = "SELECT tsoa.ALMACEN_SECUNDARIO, tsoa.OT_SECUNDARIA AS OT_SECUNDARIA 
			FROM MULTIROMA.DBO.T_SEPARACION_OT tso 
			LEFT JOIN MULTIROMA.DBO.T_SEPARACION_OT_ADICCIONAL tsoa 
				 ON tso.ALMACEN = tsoa.ALMACEN_INICIAL AND tso.NUMERO_OT = tsoa.OT_INICIAL
			WHERE tso.ALMACEN = '" . $_POST['almacen'] . "' 
				 AND tso.NUMERO_OT = '" . $_POST['ot'] . "'";

			$q_ot_secundaria = mssql_query($sql_ot_secundaria);
			$row_ot_secundaria = mssql_fetch_array($q_ot_secundaria);

			// Almacenamos los valores para usarlos después si existen
			$ot_secundaria = isset($row_ot_secundaria['OT_SECUNDARIA']) ? $row_ot_secundaria['OT_SECUNDARIA'] : null;
			$almacen_secundario = isset($row_ot_secundaria['ALMACEN_SECUNDARIO']) ? $row_ot_secundaria['ALMACEN_SECUNDARIO'] : null;

			$sql = " SELECT
					T.NUMERO_FACTURA,
					T.ESTADO,
					MAX(TSO.ESTADO) AS ESTADO_PICKING,
					TSO.ALMACEN,
					TE.ID_USUARIO 
				FROM
					T_FACTURAS_MULTIPICKING t
				LEFT JOIN T_SEPARACION_CANASTAS TSO ON
					TSO.OT = T.NUMERO_OT and TSO.ALMACEN=T.ALMACEN
				LEFT JOIN T_EMPAQUE te ON TE.NUMERO_OT =T.NUMERO_OT
				WHERE t.NUMERO_OT = '" . $_POST['ot'] . "'
				  AND t.NUMERO_FACTURA = '" . $_POST['nfactura'] . "'
				  AND T.ALMACEN='" . $_POST['almacen'] . "'
				  GROUP BY
					T.NUMERO_FACTURA,
					T.ESTADO,
					TSO.ALMACEN ,
					TE.ID_USUARIO ";

			$q = mssql_query($sql);
			$row = mssql_fetch_array($q);

			// Si no hay resultados, realizar el INSERT
			if (!$row) {
				$upd = "INSERT INTO T_FACTURAS_MULTIPICKING (NUMERO_OT, NUMERO_FACTURA, ESTADO, ALMACEN, NUMERO_OT_SECUNDARIA) 
        VALUES ('" . $_POST['ot'] . "', '" . $_POST['nfactura'] . "', 1, '" . $_POST['almacen'] . "', " . 
        ($ot_secundaria ? "'".$ot_secundaria."'" : "NULL") . ");";
				$result = mssql_query($upd);
/*AUDITORIA*/

// Determinar oficina según almacén
$ofi = ($_POST['almacen'] == 'C01') ? '1200' : (($_POST['almacen'] == 'D01') ? '1100' : '');

// Verificar si ya existe la OT en T_AUDITORIA_FACTURACION_ENCABEZADO
$sql_check = "SELECT TOP 1 NUMERO_AUDITORIA, OFICINA, TIPO_FACTURA, NUMERO_FACTURA, AUDITA, FECHA_INICIO, FECHA_FIN, ESTADO, OT
              FROM T_AUDITORIA_FACTURACION_ENCABEZADO 
              WHERE OT = '" . $_POST['ot'] . "'";
$res_check = mssql_query($sql_check);

if (mssql_num_rows($res_check) > 0) {
    // Ya existe la OT, ahora verificamos si hay un registro sin número de factura
    $sql_empty = "SELECT TOP 1 NUMERO_AUDITORIA 
                  FROM T_AUDITORIA_FACTURACION_ENCABEZADO 
                  WHERE OT = '" . $_POST['ot'] . "' 
                  AND (NUMERO_FACTURA IS NULL OR NUMERO_FACTURA = '')";
    $res_empty = mssql_query($sql_empty);

    if (mssql_num_rows($res_empty) > 0) {
        // Existe un registro con NUMERO_FACTURA vacío → UPDATE
        $row_empty = mssql_fetch_assoc($res_empty);
        $num_auditoria = $row_empty['NUMERO_AUDITORIA'];

        $sql_update = "UPDATE T_AUDITORIA_FACTURACION_ENCABEZADO 
                       SET NUMERO_FACTURA = '" . $_POST['nfactura'] . "' 
                       WHERE NUMERO_AUDITORIA = '" . $num_auditoria . "'";
        mssql_query($sql_update);
    } else {
        // No hay registro vacío → INSERT nuevo
        $sql_insert_audi = "INSERT INTO T_AUDITORIA_FACTURACION_ENCABEZADO
                            (OFICINA, TIPO_FACTURA, NUMERO_FACTURA, AUDITA,  ESTADO, OT)
                            VALUES('" . $ofi . "', '', '" . $_POST['nfactura'] . "', '', 'P', '" . $_POST['ot'] . "')";
        mssql_query($sql_insert_audi);
    }
}
/*FIN AUDITORIA */
				$upd2 = "UPDATE T_SEPARACION_OT SET NUMERO_FACTURA=CAST('" . $_POST['nfactura'] . "' AS BIGINT),NUMERO_FACTURAS=CONCAT(NUMERO_FACTURAS,CAST('" . $_POST['nfactura'] . "' AS BIGINT),',')  
			WHERE NUMERO_OT='" . $_POST['ot'] . "' AND ALMACEN='" . $_POST['almacen'] . "'; 
			UPDATE T_SEPARACION_OT SET FIN_CONSOLIDA=GETDATE() WHERE NUMERO_OT='" . $_POST['ot'] . "' AND ALMACEN='" . $_POST['almacen'] . "';
			UPDATE T_SEPARACION_OT_DETALLE SET STATUS = 3 WHERE NUMERO_OT='" . $_POST['ot'] . "' AND ALMACEN='" . $_POST['almacen'] . "'; 
			UPDATE T_SEPARACION_CANASTAS SET ESTADO = 3 WHERE  OT= '" . $_POST['ot'] . "' AND ALMACEN='" . $_POST['almacen'] . "' AND ESTADO !=6;
			UPDATE T_CALLE_CONSOLIDACION SET ESTADO=2 WHERE CALLE_CONSOLIDACION='" . $_POST['ubconsolidacion'] . "';";
				$result = mssql_query($upd2);

			// Si existe OT secundaria, ejecutamos actualizaciones similares para ella
			if ($ot_secundaria) {
				$upd3 = "UPDATE T_SEPARACION_OT SET NUMERO_FACTURA=CAST('" . $_POST['nfactura'] . "' AS BIGINT),NUMERO_FACTURAS=CONCAT(NUMERO_FACTURAS,CAST('" . $_POST['nfactura'] . "' AS BIGINT),',')  
					WHERE NUMERO_OT='" . $ot_secundaria . "' AND ALMACEN='" . $almacen_secundario . "'; 
					UPDATE T_SEPARACION_OT SET FIN_CONSOLIDA=GETDATE() WHERE NUMERO_OT='" . $ot_secundaria . "' AND ALMACEN='" . $almacen_secundario . "';
					UPDATE T_SEPARACION_OT_DETALLE SET STATUS = 4 WHERE NUMERO_OT='" . $ot_secundaria . "' AND ALMACEN='" . $almacen_secundario . "';  ";
				mssql_query($upd3);
				$sp = mssql_init('P_ACTUALIZAR_OT_SECUNDARIA');
				mssql_bind($sp, '@OT_INICIAL', $_POST['ot'] , SQLVARCHAR, false, false) or die("ERROR EN: OT INICIAL");
				mssql_bind($sp, '@OT_SECUNDARIA', $ot_secundaria, SQLVARCHAR, false, false) or die("ERROR EN: OT SECUNDARIA");
				mssql_bind($sp, '@ALMACEN_INICIAL', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN INICIAL");
				mssql_bind($sp, '@ALMACEN_SECUNDARIO', $almacen_secundario, SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN SECUNDARIO");
				$r  = mssql_execute($sp);
			}
				if ($result) {
					$q = mssql_query($sql);
					$row = mssql_fetch_array($q);
					$response = [
						'TIPO' => 'CORRECTO',
						'NUMERO_FACTURA' => $row['NUMERO_FACTURA'],
						'ESTADO' => 1,
						'ESTADO_PICKING' => $row['ESTADO_PICKING'],
						'ALMACEN' => $row['ALMACEN'],
					];
				} else {
					$response = [
						'TIPO' => 'ERROR',
						'NUMERO_FACTURA' => '',
						'ESTADO' => null,
						'ESTADO_PICKING' => null,
						'ALMACEN' => $row['ALMACEN'],
					];
				}
			} else {
				$response = [
					'TIPO' => 'CONSULTA',
					'NUMERO_FACTURA' => $row['NUMERO_FACTURA'],
					'ESTADO' => $row['ESTADO'],
					'ESTADO_PICKING' => $row['ESTADO_PICKING'],
					'ALMACEN' => $row['ALMACEN'],

				];
			}

			// Enviar la respuesta como JSON
			header('Content-Type: application/json');
			echo json_encode($response);
		}
		break;


	case 'Mostrar_canasta_de_ot': {
			$sql = "select count(t.ot) objeto
				from T_SEPARACION_CANASTAS t
				where t.OT = '" . $_POST['ot'] . "' and
					t.ALMACEN = '" . $_POST['almacen'] . "' and
					t.canasta='" . $_POST['canasta'] . "'";
			$q = mssql_query($sql);
			$row = mssql_fetch_array($q);
			echo $row[0];
		}
		break;
	case 'Verificar_estado_calle_consolidacion': {
			$sql = "
		select ESTADO
		from T_CALLE_CONSOLIDACION
		where CALLE_CONSOLIDACION = '" . $_POST['almacen'] . "'";
			$q = mssql_query($sql);
			$row = mssql_fetch_array($q);
			if ($row[0] == 0) {
				//valido que este vacia la ubicacion de consolidacion
				echo '1';
			} else {
				$sql = "select count(T.OT)
					from T_SEPARACION_CANASTAS T
					where T.CALLE_CONSOLIDADO = '" . $_POST['almacen'] . "' AND T.OT='" . $_POST['ot'] . "'
					GROUP BY T.OT";
				$q = mssql_query($sql);
				$row = mssql_fetch_array($q);
				if ($row[0] > 0) {
					//si la calle de consolidacion esta siendo usada y si la ot es del mismo
					echo '1';
				} else {
					//la calle esta asignada y no es de la misma ot no sigue el proceso, en el js actualizar lista de calles disponibles.
					echo '0';
				}
			}
			mssql_close();
		}
		break;

	case 'Datos_canasta': {
			$sql = "select t.OT,
					 t.CANASTA,
					 t.CANASTA_PREFACTURA,
					 t.CALLE_CONSOLIDADO
				from T_SEPARACION_CANASTAS t
				where  
				t.ALMACEN = '" . $_POST['almacen'] . "' AND
				t.CANASTA = '" . $_POST['canasta'] . "' and
				t.FECHAF_EMPAQUE is null";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;
	case 'Canasta_en_ot': {
			$sql = "select t.OT,
						t.CANASTA,
						t.CANASTA_PREFACTURA,
						t.CALLE_CONSOLIDADO
				from T_SEPARACION_CANASTAS t
				where t.OT = '" . $_POST['ot'] . "' and
					t.ALMACEN = '" . $_POST['almacen'] . "' and t.estado!=6";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;

	case 'separador': {
			$sql = "SELECT
						U.ID,
						U.LOGIN,
						U.NOMBRES+' '+U.APELLIDOS AS NOMBRES
						FROM T_USUARIOS U 
						WHERE 
						U.OFICINA_VENTAS = '" . $_POST['bodega'] . "' AND 
						U.ESTADO='A' AND U.ROLES_ID = 2";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;
	case 'Canastas_pendientes': {
			$sql = "SELECT COUNT(*) AS rs
					FROM T_SEPARACION_CANASTAS
					WHERE OT = '" . $_POST['ot'] . "' AND
					ALMACEN = '" . $_POST['almacen'] . "' AND
						ESTADO < 3 AND
						CALLE_CONSOLIDADO = '0' ";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;
	case 'Separacion_pendiente': {
			$sql = "SELECT SUM(CASE
                   WHEN T.ID_USR is null THEN 1
                   ELSE 0
                 END) PENDIENTES_ASIGNAR,
             SUM(CASE
                   WHEN T.FIN is null THEN 1
                   ELSE 0
                 END) PENDIENTES_TERMINAR
      FROM T_SEPARACION_OT_DETALLE t
      WHERE t.NUMERO_OT = '" . $_POST['ot'] . "' AND t.almacen='" . $_POST['almacen'] . "'";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;
	case 'Guardar_Numero_Factura': {
			$sp = mssql_init('P_CONSOLIDADOR');
			mssql_bind($sp, '@FACTURA', $_POST['factura'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@OTF', $_POST['numero'], SQLVARCHAR, false, false) or die("ERROR EN: OT FINAL");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: OP");
			$r  = mssql_execute($sp);
			// echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			mssql_close();
		}
		break;
	case 'Asignar_empacador': {
			$sp = mssql_init('P_CONSOLIDADOR');
			mssql_bind($sp, '@FACTURA', $_POST['factura'], SQLVARCHAR, false, false) or die("ERROR EN: FACTURA");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@OTF', $_POST['numero'], SQLVARCHAR, false, false) or die("ERROR EN: OT FINAL");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: OP");
			$r  = mssql_execute($sp);
		// echo $respuesta;
		echo json_encode(GenerarArray($r, "SP"));

		/*=====================================================================
		 * INICIO: Registro automático en tabla de auditoría de facturación
		 * Descripción: Inserta o actualiza el registro de auditoría cuando
		 *              se asigna un empacador a una OT
		 * Fecha: 01/11/2025
		 *====================================================================*/
		$numero_ot = $_POST['numero'];
		$almacen = $_POST['almacen'];
		$oficina = $_POST['oficina'];  // Oficina viene del POST
		
		// --- PASO 1: Verificar cantidad de posiciones de la OT (máximo 30) ---
		$check_posiciones_sql = "SELECT COUNT(tsod.POSICION_OT) AS posiciones, 
								 SUM(tsod.CANTIDAD) AS total_cantidad
								 FROM T_SEPARACION_OT_DETALLE tsod
								 WHERE tsod.ALMACEN = '$almacen' 
								 AND tsod.NUMERO_OT = '$numero_ot'";
		$check_posiciones_result = mssql_query($check_posiciones_sql);
		$posiciones_row = mssql_fetch_array($check_posiciones_result);
		$num_posiciones = $posiciones_row ? intval($posiciones_row['posiciones']) : 0;
		
		// --- PASO 2: Verificar límite diario de auditorías (máximo 10 por día) ---
		$check_limite_sql = "SELECT NumeroAuditorias FROM AuditoriasDiarias 
							 WHERE Oficina = '$oficina' AND Fecha = CAST(GETDATE() AS DATE)";
		$check_limite_result = mssql_query($check_limite_sql);
		$limite_row = mssql_fetch_array($check_limite_result);
		
		// Si no existe registro para hoy, el contador es 0
		$auditorias_hoy = $limite_row ? intval($limite_row['NumeroAuditorias']) : 0;
		
		// --- PASO 3: Validar ambas condiciones: posiciones <= 30 Y auditorías < 10 ---
		if ($num_posiciones <= 30 && $auditorias_hoy < 10) {
		
			// Verificar si ya existe un registro para esta OT
			$check_sql = "SELECT COUNT(*) AS existe FROM MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO WHERE OT = '$numero_ot'";
			$check_result = mssql_query($check_sql);
			$check_row = mssql_fetch_array($check_result);
		
			if ($check_row['existe'] > 0) {
				// Actualizar registro existente
				$sql_audit = "UPDATE MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO 
						   SET ESTADO = 'P', 
						   OFICINA = '$almacen',
						   FECHA_INICIO = GETDATE() 
						   WHERE OT = '$numero_ot'";
			} else {
				// Insertar nuevo registro
				$sql_audit = "INSERT INTO MULTIROMA.dbo.T_AUDITORIA_FACTURACION_ENCABEZADO 
						(OFICINA, TIPO_FACTURA, NUMERO_FACTURA, AUDITA, FECHA_INICIO, FECHA_FIN, ESTADO, OT) 
						VALUES 
						('$almacen', '', '', '', GETDATE(), NULL, 'P', '$numero_ot')";
			}
		
			$result_audit = mssql_query($sql_audit);
		
			// Si la auditoría se guardó exitosamente, actualizar contador diario
			if ($result_audit) {
				// Verificar si ya existe registro en AuditoriasDiarias para hoy
				if ($limite_row) {
					// UPDATE: Incrementar el contador
					$update_contador_sql = "UPDATE AuditoriasDiarias 
											SET NumeroAuditorias = NumeroAuditorias + 1 
											WHERE Oficina = '$oficina' AND Fecha = CAST(GETDATE() AS DATE)";
					mssql_query($update_contador_sql);
				} else {
					// INSERT: Crear nuevo registro con contador en 1
					$insert_contador_sql = "INSERT INTO AuditoriasDiarias (Oficina, Fecha, NumeroAuditorias) 
											VALUES ('$oficina', CAST(GETDATE() AS DATE), 1)";
					mssql_query($insert_contador_sql);
				}
			} else {
				// Registrar error si falla
				error_log("Error al guardar auditoría para OT $numero_ot: " . mssql_get_last_message());
			}
		
		} else {
			// No cumple con las condiciones: registrar en log
			if ($num_posiciones > 30) {
				error_log("OT $numero_ot excede el límite de 30 posiciones ($num_posiciones posiciones). No se registró auditoría.");
			}
			if ($auditorias_hoy >= 10) {
				error_log("Límite diario de auditorías alcanzado para oficina $oficina (10/10). No se registró OT $numero_ot");
			}
		}
		/*=====================================================================
		 * FIN: Registro automático en tabla de auditoría de facturación
		 *====================================================================*/
		
		mssql_close();
		}
		break;
	case 'Actualizar_calle_consolidacion_canasta': {

			$sp = mssql_init('P_CONSOLIDADOR');
			mssql_bind($sp, '@CANASTA', $_POST['cod_canasta'], SQLVARCHAR, false, false) or die("ERROR EN: NUMERO");
			mssql_bind($sp, '@ALMACEN', $_POST['almacen'], SQLVARCHAR, false, false) or die("ERROR EN: ALMACEN");
			mssql_bind($sp, '@OP', $_POST['op'], SQLVARCHAR, false, false) or die("ERROR EN: USUARIO");
			$r  = mssql_execute($sp);
			// echo $respuesta;
			echo json_encode(GenerarArray($r, "SP"));
			mssql_close();
		}
		break;
	case 'Listar_ubicacion_consolidacion': {
			$sql = "SELECT 
				CALLE_CONSOLIDACION 
			 FROM T_CALLE_CONSOLIDACION 
			 WHERE 
				ALMACEN ='" . $_POST['almacen'] . "' AND 
				ESTADO = 0 ORDER BY CALLE_CONSOLIDACION ASC";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;

	case 'Listar_empacadores': {
			$sql = "
	  SELECT isNULL(COUNT(TE.ID_USUARIO), 0) EMPACANDO,
			  T.ID,
			  T.[LOGIN] 
	   FROM T_USUARIOS t
			LEFT JOIN T_EMPAQUE TE ON T.ID = TE.ID_USUARIO  AND te.ESTADO = 'A'
	   WHERE t.ID_DPTO = 2 AND
			 t.OFICINA_VENTAS = '" . $_POST['oficina'] . "' AND
			 t.ESTADO='A'
	   GROUP BY T.[LOGIN],
				T.ID   
	   ORDER BY  COUNT(TE.ID_USUARIO) DESC";
			echo json_encode(GenerarArray($sql, ""));
			mssql_close();
		}
		break;

	case 'Consultar_factura_electronica': {
			$facturas = implode("','", $_POST['nfactura']);

			$sql = "SELECT 
				  F.CLASE,
				  F.CLIENTE AS CODIGO_SAP,
				  F.FECHA,  
				  F.NUMERO,
				  CASE 
				  ---DISTRIBUIDORA MULTIDROGAS
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '26' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FA'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '25' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FE'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '27' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FI'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '23' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FO'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '80' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FU'		   
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '28' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FC'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '29' AND F.SOCIEDAD = '1000' AND F.CLASE = 'RV' THEN 'FS'
				   ---DISTRIBUIDORA ROMA
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '50' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FA'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '70' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'LE'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '11' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FI'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '12' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FO'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '60' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'FU'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '18' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CC'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '19' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'CR'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '13' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BC'
				   WHEN SUBSTRING(CAST(F.REFERENCIA AS VARCHAR(10)),1,2) = '14' AND F.SOCIEDAD = '2000' AND F.CLASE = 'RV' THEN 'BQ'
				   WHEN F.CLASE = 'DA' THEN 'NCR'
				   WHEN F.CLASE = 'NC' THEN 'NCC'
				   WHEN F.CLASE = 'DE' THEN 'DE'
				  END AS PREFIJO,
				  F.REFERENCIA,
				  F.SOCIEDAD,
				  F.TIPO,
				  F.USUARIO,
				  ISNULL(T.RAZON_COMERCIAL, T.NOMBRES) AS CLIENTE,
				  ISNULL(UPPER(ISNULL(T.EMAIL_FE,T.EMAIL)),'REPORTES@MULTIDROGAS.COM') AS EMAIL,
				  ISNULL(S.CODIGO,0) AS CODIGO,
				  ISNULL(S.MENSAJE,0) AS MENSAJE,
				  S.CONSECUTIVO,
				  ISNULL(S.CUFE,'') AS CUFE
				FROM V_DOCFI F 
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = F.CLIENTE
				LEFT JOIN T_FE_RESPUESTAS_DIAN S ON S.NUMERO = F.NUMERO  AND  S.SOCIEDAD = F.SOCIEDAD
				WHERE 
				     F.REFERENCIA IN ('$facturas')  	 
					AND CAST(F.FECHA AS DATE) = CAST(GETDATE() AS DATE)-- CAST(DATEADD(DAY, -1, GETDATE()) AS DATE)--
					AND F.SOCIEDAD = '1000' 
			      ORDER BY
				  PREFIJO DESC, CODIGO DESC";
			echo json_encode(GenerarArray($sql, ''));
			mssql_close();
		}
		break;
	case 'get_config_lyon': {
			$soc = isset($_POST['sociedad']) ? trim($_POST['sociedad']) : '';
			if ($soc === '') {
				echo json_encode(array('success' => false, 'message' => 'Sociedad requerida'));
				mssql_close();
				break;
			}
			$socSql = str_replace("'", "''", $soc);
			$sql = "SELECT TOP 1 token, testsetid, url_base, nit_emisor FROM T_FE_CONFIG WHERE organizacion = '{$socSql}'";
			$q = mssql_query($sql);
			if ($q && ($row = mssql_fetch_assoc($q))) {
				echo json_encode(array(
					'success' => true,
					'token' => isset($row['token']) ? trim($row['token']) : '',
					'testsetid' => isset($row['testsetid']) ? trim($row['testsetid']) : '',
					'url_base' => isset($row['url_base']) ? trim($row['url_base']) : '',
					'nit_emisor' => isset($row['nit_emisor']) ? trim($row['nit_emisor']) : ''
				));
			} else {
				echo json_encode(array('success' => false, 'message' => 'Configuración LyonFE no encontrada'));
			}
			mssql_close();
		}
		break;
}
