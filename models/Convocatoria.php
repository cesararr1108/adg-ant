<?php
session_start();
include("funciones.php");
conectar();
switch ($_POST["op"]) {
	case "I_zona_cuota": {
		$sql = "INSERT INTO T_CUOTA_ZONA_CONVOCATORIA  (ID_CONVOCATORIA,COD_ZONA,CUOTA)VALUES('" . $_POST['id_conv'] . "','" . $_POST['cod_zona'] . "','" . $_POST['cuota'] . "')";
		if (mssql_query($sql)) {
			echo 1;
		} else {
			echo 0;
		}
	}
		break;

	case "I": {
		$id_data_pri = $_POST["id_data_pri"];
		$npersonas = $_POST["npersonas"];
		$telefono = $_POST["telefono"];
		$viajero = trim($_POST["viajero"]);
		$ciudad = $_POST["ciudad"];
		$dpto = $_POST["dpto"];
		$medio = trim($_POST["medio"]);
		$Nota = $_POST["Nota"];
		$cod_sap = trim($_POST["cod_sap"]);
		$id_usu = $_POST["id_usu"];
		$hab = $_POST["hab"];
		$tour = $_POST["Tour"];
		$presu = $_POST["presu"];
		$email = $_POST["email"];
		$idEvento = $_POST["idEvento"];
		$genero = $_POST["genero"];
		$cedula = $_POST["cedula"];
		$estado = trim($_POST["estado"]);
		$obs = trim($_POST["obs"]);
		$dia_asistencia = $_POST["dia_asistencia"];
		$datos_viajeros = array();
		if (isset($_POST["datos_viajeros"])) {
			$datos_viajeros = $_POST["datos_viajeros"];
		}
		//
		$msj = array();
		$id = 0;
		//print_r($_POST);
		if ($id_data_pri > 0) {
			$id = $id_data_pri;

			$sp = mssql_init('P_PL_CONFIR_CLIENTES_U');
			mssql_bind($sp, '@CODIGO_SAP', $cod_sap, SQLVARCHAR, false, false);
			mssql_bind($sp, '@USUARIO_ID', $id_usu, SQLINT4, false, false);
			mssql_bind($sp, '@ESTADO', $estado, SQLVARCHAR, false, false);
			mssql_bind($sp, '@VIAJERO', $viajero, SQLINT4, false, false);
			mssql_bind($sp, '@CIUDAD', $ciudad, SQLVARCHAR, false, false);
			mssql_bind($sp, '@DPTO', $dpto, SQLVARCHAR, false, false);
			mssql_bind($sp, '@MEDIO_TRANSPORTE', $medio, SQLVARCHAR, false, false);
			mssql_bind($sp, '@NOTA_TRANSPORTE', $Nota, SQLINT4, false, false);
			mssql_bind($sp, '@TELEFONO', $telefono, SQLVARCHAR, false, false);
			mssql_bind($sp, '@HAB', $hab, SQLVARCHAR, false, false);
			mssql_bind($sp, '@TOUR', $tour, SQLVARCHAR, false, false);
			mssql_bind($sp, '@PRESUPUESTO', $presu, SQLVARCHAR, false, false);
			mssql_bind($sp, '@ID_EVENTO', $idEvento, SQLINT4, false, false);
			mssql_bind($sp, '@EMAIL', $email, SQLVARCHAR, false, false);
			mssql_bind($sp, '@NPERSONAS', $npersonas, SQLINT4, false, false);
			mssql_bind($sp, '@GENERO', $genero, SQLVARCHAR, false, false);
			mssql_bind($sp, '@CEDULA', $cedula, SQLVARCHAR, false, false);
			mssql_bind($sp, '@OBS', $obs, SQLVARCHAR, false, false);
			mssql_bind($sp, '@DIA_ASISTENCIA', $dia_asistencia, SQLVARCHAR, false, false);
			mssql_bind($sp, '@ID', $id_data_pri, SQLINT4, false, false);
			$r = mssql_execute($sp);

			if ($r) {
				//
				if ($medio == 'a' || $medio == 't') {

					foreach ($datos_viajeros as $d) {

						/*$fecha_n=explode("/",$d["fc_n"]);
						$fecha_s=explode("/",$d["fc_s"]);
						$fecha_r=explode("/",$d["fc_r"]);
								 //
						$fecha_n=$fecha_n[1]."-".$fecha_n[0]."-".$fecha_n[2];
						$fecha_s=$fecha_s[1]."-".$fecha_s[0]."-".$fecha_s[2];
						$fecha_r=$fecha_r[1]."-".$fecha_r[0]."-".$fecha_r[2];*/
						$fecha_n = $d['fc_n'];
						$fecha_s = $d['fc_s'];
						$fecha_r = $d['fc_r'];

						if ($d["id_data_per"] == 0) {
							$sql = "INSERT T_DATOS_VIAJEROS(CEDULA,NOMBRES,FECHA_N,FECHA_S,FECHA_R,ID_DATA_PRI)
														        VALUES(" . $d["ced"] . ",
																	   '" . strtoupper(utf8_decode($d["nom"])) . "',
																	   CAST('" . $fecha_n . "' AS DATE),
																	   CAST('" . $fecha_s . "' AS DATE),
																	   CAST('" . $fecha_r . "' AS DATE),
																	   " . $id . ")";
							$q = mssql_query($sql);
							if ($q) {
								$msj[] = array('error' => '', 'ok' => $d["ced"]);
							} else {
								$msj[] = array(
									'error' => 'Error al insertar los datos de ' . $d["nom"],
									'ok' => $d["nom"]
								);
							}
						} else {
							$update = " UPDATE T_DATOS_VIAJEROS SET
															CEDULA	=" . $d["ced"] . ",
															NOMBRES	='" . strtoupper(utf8_decode($d["nom"])) . "',
															FECHA_N	=CAST('" . $fecha_n . "' AS DATE),
															FECHA_S	=CAST('" . $fecha_s . "' AS DATE),
															FECHA_R	=CAST('" . $fecha_r . "' AS DATE)
														WHERE ID=" . $d["id_data_per"] . " ";
							$ex_up = mssql_query($update);
							if ($ex_up) {
								$msj[] = array('error' => '', 'ok' => $d["nom"]);
							} else {
								$msj[] = array('error' => 'Error al insertar los datos de ' . $d["nom"], 'ok' => $d["nom"]);
							}//if($ex_up){
						}


					}//f
					//

				}//if a
				//no  actualizo el primario
			}//if($r){
			else {
				$msj[] = array('error' => 'Error al insertar los datos principales', 'ok' => '');
			}

		} else {
			$sp = mssql_init('P_PL_CONFIR_CLIENTES_I');
			mssql_bind($sp, '@CODIGO_SAP', $cod_sap, SQLVARCHAR, false, false);
			mssql_bind($sp, '@USUARIO_ID', $id_usu, SQLINT4, false, false);
			mssql_bind($sp, '@ESTADO', $estado, SQLVARCHAR, false, false);
			mssql_bind($sp, '@VIAJERO', $viajero, SQLINT4, false, false);
			mssql_bind($sp, '@CIUDAD', $ciudad, SQLVARCHAR, false, false);
			mssql_bind($sp, '@DPTO', $dpto, SQLVARCHAR, false, false);
			mssql_bind($sp, '@MEDIO_TRANSPORTE', $medio, SQLVARCHAR, false, false);
			mssql_bind($sp, '@NOTA_TRANSPORTE', $Nota, SQLINT4, false, false);
			mssql_bind($sp, '@TELEFONO', $telefono, SQLVARCHAR, false, false);
			mssql_bind($sp, '@HAB', $hab, SQLVARCHAR, false, false);
			mssql_bind($sp, '@TOUR', $tour, SQLVARCHAR, false, false);
			mssql_bind($sp, '@PRESUPUESTO', $presu, SQLINT4, false, false);
			mssql_bind($sp, '@EMAIL', $email, SQLVARCHAR, false, false);
			mssql_bind($sp, '@ID_EVENTO', $idEvento, SQLINT4, false, false);
			mssql_bind($sp, '@NPERSONAS', $npersonas, SQLINT4, false, false);
			mssql_bind($sp, '@GENERO', $genero, SQLVARCHAR, false, false);
			mssql_bind($sp, '@CEDULA', $cedula, SQLVARCHAR, false, false);
			mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
			mssql_bind($sp, '@DIA_ASISTENCIA', $dia_asistencia, SQLVARCHAR, false, false);
			mssql_bind($sp, '@OBS', $obs, SQLVARCHAR, false, false);
			$r = mssql_execute($sp);
			if ($id > 0) {

				if ($medio == 'a' || $medio == 't') {
					foreach ($datos_viajeros as $d) {
						/* $fecha_n=explode("/",$d["fc_n"]);
						 $fecha_s=explode("/",$d["fc_s"]);
						 $fecha_r=explode("/",$d["fc_r"]);

						 $fecha_n=$fecha_n[1]."-".$fecha_n[0]."-".$fecha_n[2];
						 $fecha_s=$fecha_s[1]."-".$fecha_s[0]."-".$fecha_s[2];
						 $fecha_r=$fecha_r[1]."-".$fecha_r[0]."-".$fecha_r[2];*/

						$fecha_n = $d['fc_n'];
						$fecha_s = $d['fc_s'];
						$fecha_r = $d['fc_r'];

						$sql = "INSERT T_DATOS_VIAJEROS(
																		CEDULA,
																		NOMBRES,
																		FECHA_N,
																		FECHA_S,
																		FECHA_R,
																		ID_DATA_PRI
																		)
																		VALUES(
																		 " . $d["ced"] . ",
																		 '" . strtoupper(utf8_decode($d["nom"])) . "',
																		 CAST('" . $fecha_n . "' AS DATE),
																		 CAST('" . $fecha_s . "' AS DATE),
																		 CAST('" . $fecha_r . "' AS DATE),
																		 " . $id . "
																		)";
						$q = mssql_query($sql);
						if ($q) {
							$msj[] = array('error' => '', 'ok' => $d["ced"]);
						} else {
							$msj[] = array(
								'error' => 'Error al insertar los datos de ' . $d["nom"],
								'ok' => $d["nom"]
							);
						}

					}// foreach($datos_viajeros as $d){										 
				}//if($medio=='a'){

				//	if($id>0){
			} else {
				$msj[] = array('error' => 'Error al insertar los datos principales', 'ok' => '');
			}


		}//	}else{ id_data_pri>0
		echo json_encode(array(array('id' => $id, 'msj' => $msj)));
		mssql_close();
	}
		break;
	case "C": {
		$cod_sap = trim($_POST["cod_sap"]);
		$id_evento = trim($_POST["id_evento"]);
		//print_r($_POST);
		$sql = "  
			  		SELECT
					U.ID,
					T.NOMBRES,
					U.NOMBRES  +' '+U.APELLIDOS AS USUARIO,
					isnull(P.ID,0) AS ID_DATA_PRI,
					P.CODIGO_SAP,
					P.USUARIO_ID,
					P.FECHA_CREACION,
					P.ESTADO,
					P.CONFIRM_CARTERA,
					P.OBSERVACION,
					P.FECHA_ANULADO,
					P.VIAJERO,
					P.FECHA_APRUEBA,
					P.CIUDAD,
					P.MEDIO_TRANSPORTE,
					P.NOTA_TRANSPORTE,
					P.TELEFONO,
					V.ID AS ID_DATA_PER,
					P.CEDULA,
					P.GENERO,
					V.NOMBRES AS NOMBRE_CLI,
					ISNULL(V.FECHA_N,'') AS FECHA_N,
					ISNULL(V.FECHA_S,'') AS FECHA_S,
					ISNULL(V.FECHA_R,'') AS FECHA_R,
					P.HAB,
					P.TOUR,
					P.PRESUPUESTO,
					P.EMAIL

					FROM T_PL_CONFIR_CLIENTES P
					INNER JOIN T_EVENTOS_CONVOCATORIA  C ON C.ID = P.ID_EVENTO AND C.ESTADO = 'A'
					INNER JOIN T_USUARIOS 		U ON P.USUARIO_ID	=U.ID
					INNER JOIN T_TERCEROS 		T ON T.CODIGO_SAP	=P.CODIGO_SAP
					LEFT  JOIN T_DATOS_VIAJEROS V ON V.ID_DATA_PRI	=P.ID
					WHERE P.CODIGO_SAP='" . $cod_sap . "'  AND P.ANULADO=0 AND P.ID_EVENTO='" . $id_evento . "' ";

		$q = mssql_query($sql);
		//print_r($q);
		//
		$datos = array();
		$sw = 0;
		while ($row = mssql_fetch_assoc($q)) {
			$existe = true;

			if ($row["ID"] != $_SESSION["ses_Id"]) {
				$sw = 1;
			}
			///


			$datos[] = array(
				'ocupado' => $sw,
				'codigo_sap' => $row["CODIGO_SAP"],
				'estado' => trim($row["ESTADO"]),
				'cartera' => $row["CONFIRM_CARTERA"],
				'observacion' => utf8_encode($row["OBSERVACION"]),
				'anulado' => $row["FECHA_ANULADO"],
				'viajero' => $row["VIAJERO"],
				'aprobado' => $row["FECHA_APRUEBA"],
				'medio' => trim($row["MEDIO_TRANSPORTE"]),
				'nota' => utf8_encode($row["NOTA_TRANSPORTE"]),
				'ciudad' => utf8_encode($row["CIUDAD"]),
				'telefono' => $row["TELEFONO"],
				'id_data_pri' => $row["ID_DATA_PRI"],
				'cedula' => $row["CEDULA"],
				'genero' => $row["GENERO"],
				'nom_cli_per' => utf8_encode($row["NOMBRE_CLI"]),
				'fecha_n' => $row["FECHA_N"],
				'fecha_s' => $row["FECHA_S"],
				'fecha_r' => $row["FECHA_R"],
				'hab' => trim($row["HAB"]),
				'tour' => ($row["TOUR"]),
				'presupuesto' => ($row["PRESUPUESTO"]),
				'email' => trim(utf8_encode($row["EMAIL"])),
				'id_data_per' => $row["ID_DATA_PER"],
				'usuario' => utf8_encode($row["USUARIO"]),
				'cliente' => utf8_decode($row["NOMBRES"])
			);

		}
		echo json_encode($datos);
		mssql_close();
	}
		break;
	case "DV": {
		$sql = "DELETE FROM T_DATOS_VIAJEROS WHERE ID_DATA_PRI=" . $_POST["id"];
		$delete = mssql_query($sql);

		if ($delete) {
			//actualizo el campo de medio en t_pl_confir_clientes
			$up = "UPDATE T_PL_CONFIRN_CLIENTES SET MEDIO='t' WHERE ID=" . $_POST["id"];
			$update = mssql_query($up);
			echo 1;
		} else {
			echo 0;
		}
	}
		break;
	case "Confirmar_cliente": {
		$up = "UPDATE T_PL_CONFIR_CLIENTES SET  ESTADO='co'  WHERE ID=" . $_POST["id"];
		$update = mssql_query($up);
		if ($update) {
			echo 1;
		} else {
			echo 0;
		}

	}
		break;
	case "DVP": {
		$sql = "DELETE FROM T_DATOS_VIAJEROS WHERE ID=" . $_POST["id"];
		$delete = mssql_query($sql);
		if ($delete) {
			echo 1;
		} else {
			echo 0;
		}
	}
		break;
	case "LDATA": {
		$id = $_POST["id"];
		//print_r($_POST);
		$sql = "  SELECT
						  DISTINCT
						  U.ID,
						  T.NOMBRES,
						  U.NOMBRES  +' '+U.APELLIDOS AS USUARIO,
						  isnull(P.ID,0) AS ID_DATA_PRI,
						  P.CODIGO_SAP,
						  P.USUARIO_ID,
						  CAST(P.FECHA_CREACION AS DATE) AS FECHA_CREACION,
						  P.ESTADO,
						  P.CONFIRM_CARTERA,
						  P.OBSERVACION,
						  CAST(P.FECHA_ANULADO AS DATE) AS FECHA_ANULADO ,
						  P.VIAJERO,
						  CAST(P.FECHA_APRUEBA AS DATE) AS FECHA_APRUEBA,
						  ISNULL(P.CIUDAD,'') AS CIUDAD,
						  P.MEDIO_TRANSPORTE,
						  P.NOTA_TRANSPORTE,
						  P.TELEFONO,
						  P.CONFIRM_CARTERA,					
						  ISNULL(VE.NOMBRES,'') AS VENDEDOR,
						  ISNULL(TL.NOMBRES,'') AS TELEVENDEDOR,
						  P.HAB,
						  P.TOUR,
						  P.PRESUPUESTO,
						  P.EMAIL,
						  O.OFICINA_VENTAS,
						  O.CODIGO_VENDEDOR AS COD_VEND,
						  O.CODIGO_TELEVENDEDOR AS COD_TELE,
						  NPERSONAS,
						  ISNULL(P.GENERO,'') AS GENERO,
						  ISNULL(P.CEDULA,'') AS CEDULA
						  FROM T_PL_CONFIR_CLIENTES P
						  INNER JOIN T_USUARIOS 		     U ON P.USUARIO_ID   	    = U.ID
						  INNER JOIN T_TERCEROS 		     T ON T.CODIGO_SAP		    = P.CODIGO_SAP
						  INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP	        = T.CODIGO_SAP AND 
						                                          O.ORGANIZACION_VENTAS = '" . $_SESSION["ses_NumOrg"] . "' AND 
																  O.CANAL_DISTRIBUCION  = '10'
						  LEFT  JOIN T_TERCEROS             VE ON VE.CODIGO_SAP		    = O.CODIGO_VENDEDOR
						  LEFT  JOIN T_TERCEROS             TL ON TL.CODIGO_SAP		    = O.CODIGO_TELEVENDEDOR
						  WHERE
						   P.ANULADO = 0 AND
						   P.ID_EVENTO = " . $_POST['evento'];

		if (
			$_POST["rol"] != '17' && //Gerente de cartera 
			$_POST["rol"] != '6' && //Mercadeo
			$_POST["rol"] != '3' && //Gerente comercial
			$_POST["rol"] != '13' && //Coordinador de Contact Center
			$_POST["rol"] != '44' && //Coordinador comercial
			$_POST["rol"] != '1' &&
			$_POST["rol"] != '118'
		) {    // Administrador
			$sql .= " AND  P.USUARIO_ID='" . $id . "' ";
		}
		//echo $sql;

		$q = mssql_query($sql);
		//print_r($q);
		//
		$datos = array();
		$sw = 0;
		while ($row = mssql_fetch_assoc($q)) {
			$datos[] = array(

				'fecha_creacion' => $row["FECHA_CREACION"],
				'codigo_sap' => $row["CODIGO_SAP"],
				'estado' => trim($row["ESTADO"]),
				'cartera' => $row["CONFIRM_CARTERA"],
				'observacion' => utf8_decode($row["OBSERVACION"]),
				'anulado' => $row["FECHA_ANULADO"],
				'viajero' => $row["VIAJERO"],
				'aprobado' => $row["FECHA_APRUEBA"],
				'medio' => trim($row["MEDIO_TRANSPORTE"]),
				'nota' => $row["NOTA_TRANSPORTE"],
				'aprobado' => $row["CONFIRM_CARTERA"],
				'ciudad' => utf8_decode($row["CIUDAD"]),
				'telefono' => $row["TELEFONO"],
				'npersonas' => $row["NPERSONAS"],
				'id_data_pri' => $row["ID_DATA_PRI"],
				'cedula' => $row["CEDULA"],
				'genero' => $row["GENERO"],
				/*'nom_cli_per'	=>utf8_decode($row["NOMBRE_CLI"]),
				'fecha_n'		=>$row["FECHA_N"],
				'fecha_s'		=>$row["FECHA_S"],
				'fecha_r'		=>$row["FECHA_R"],
				'id_data_per'  =>$row["ID_DATA_PER"],*/
				'usuario' => utf8_encode($row["USUARIO"]),
				'cliente' => utf8_encode($row["NOMBRES"]),
				'vendedor' => utf8_encode($row["VENDEDOR"]),
				'televendedor' => utf8_encode($row["TELEVENDEDOR"]),
				'hab' => trim($row["HAB"]),
				'tour' => ($row["TOUR"]),
				'presupuesto' => ($row["PRESUPUESTO"]),
				'email' => trim(utf8_encode($row["EMAIL"])),
				'oficina' => ($row["OFICINA_VENTAS"])
			);
		}

		echo json_encode($datos);
		mssql_close();
	}
		break;
	case "top": {
		$cuotas = array(
			'210506' => 30
		);
		$sql = "SELECT 
						DISTINCT
						COUNT(*) AS CANT,
						U.NOMBRES+' '+U.APELLIDOS AS USUARIO,
						ZONA=(SELECT DISTINCT TOP 1 ZONA_VENTAS FROM T_TERCEROS_ORGANIZACION WHERE CODIGO_SAP=U.CODIGO_SAP)
						FROM T_PL_CONFIR_CLIENTES P
						INNER JOIN T_USUARIOS 		U  ON P.USUARIO_ID			=U.ID
						INNER JOIN T_TERCEROS 		T  ON T.CODIGO_SAP			=P.CODIGO_SAP
						INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP	=T.CODIGO_SAP 
															AND O.ORGANIZACION_VENTAS='2000'
															AND O.CANAL_DISTRIBUCION='10'
						LEFT  JOIN T_TERCEROS       VE  ON VE.CODIGO_SAP		=O.CODIGO_VENDEDOR
						LEFT  JOIN T_DATOS_VIAJEROS V  ON V.ID_DATA_PRI	=P.ID
						WHERE P.ANULADO=0 AND (P.CONFIRM_CARTERA='0' OR P.CONFIRM_CARTERA='s' )
						AND  P.ESTADO='CO'
						GROUP BY
						U.NOMBRES,
						U.APELLIDOS,
						U.CODIGO_SAP
						
						ORDER BY 
						COUNT(*) DESC
						";
		$q = mssql_query($sql);
		$datos = array();
		$sw = 0;
		while ($row = mssql_fetch_array($q)) {
			$datos[] = array(
				'cant' => $row["CANT"],
				'usuario' => (utf8_encode(strtoupper($row["USUARIO"]))),
				'zona' => $row["ZONA"]
			);
		}//
		echo json_encode($datos);
		mssql_close();
	}
		break;
	case "DDPRI": {
		$sql = "UPDATE  T_PL_CONFIR_CLIENTES SET ANULADO=1,FECHA_ANULADO=GETDATE() WHERE ID=" . $_POST["id"];
		$anulado = mssql_query($sql);
		if ($anulado) {
			echo 1;
		} else {
			echo 0;
		}
		mssql_close();

	}
		break;
	case "CambioPresupuesto": {
		$sql = "UPDATE  T_PL_CONFIR_CLIENTES SET PRESUPUESTO =" . $_POST["presupuesto"] . "  WHERE ID=" . $_POST["id"];

		$aprobado = mssql_query($sql);
		if ($aprobado) {
			echo 1;
		} else {
			echo 0;
		}
		mssql_close();
	}
		break;
	case "GAR": {
		if ($_POST["opc"] == "1") {
			//aprobado
			$sql = "UPDATE  T_PL_CONFIR_CLIENTES SET CONFIRM_CARTERA='s',FECHA_APRUEBA=GETDATE() WHERE ID=" . $_POST["id"];
		} else {
			$sql = "UPDATE  T_PL_CONFIR_CLIENTES SET CONFIRM_CARTERA='n',FECHA_RECHAZADO=GETDATE(),OBSERVACION='" . strtoupper(utf8_decode($_POST["nota"])) . "' WHERE ID=" . $_POST["id"];
		}

		$aprobado = mssql_query($sql);
		if ($aprobado) {
			echo 1;
		} else {
			echo 0;
		}
		mssql_close();
	}
		break;
	case "I_EVENTO": {
		/*@ID            INT,
		 @ORG           CHAR(4),
		 @OFICINA       CHAR(4),
		 @NOMBRE        VARCHAR(250),
		 @INICIO        DATE,
		 @FIN           DATE,
		 @ESTADO        CHAR(1),
		 @IDOUTPUT      INT OUTPUT*/
		$id = "";
		$sp = mssql_init('P_EVENTOS_CONVOCATORIA_I');
		mssql_bind($sp, '@ID', $_POST["id"], SQLINT4, false, false);
		mssql_bind($sp, '@ORG', $_POST["org"], SQLVARCHAR, false, false);
		mssql_bind($sp, '@OFICINA', $_POST["oficina"], SQLVARCHAR, false, false);
		mssql_bind($sp, '@NOMBRE', $_POST["nombre"], SQLVARCHAR, false, false);
		mssql_bind($sp, '@INICIO', $_POST["inicio"], SQLVARCHAR, false, false);
		mssql_bind($sp, '@FIN', $_POST["fin"], SQLVARCHAR, false, false);
		mssql_bind($sp, '@ESTADO', $_POST["estado"], SQLVARCHAR, false, false);
		mssql_bind($sp, '@IDOUTPUT', $id, SQLINT4, true, false);
		mssql_execute($sp);
		if ($id > 0) {
			echo $id;
		} else {
			echo 0;
		}
		mssql_close();
	}
		break;
	case "Listar_zonas_cuota": {
		$sql = "SELECT
					TZC2.COD_ZONA CODIGO,TZV.ZONA_DESCRIPCION ZONA, tzc2.CUOTA
					 FROM T_CUOTA_ZONA_CONVOCATORIA TZC2
					 INNER JOIN T_ZONAS_VENTAS TZV ON (TZV.ZONA_VENTAS=TZC2.COD_ZONA)
											  WHERE
											  tzc2.ID_CONVOCATORIA = '" . $_POST['cod_conv'] . "'";

		$q = mssql_query($sql);
		$datos = array();
		while ($row = mssql_fetch_assoc($q)) {
			$datos[] = array(
				'CODIGO' => $row["CODIGO"],
				'ZONA' => utf8_encode($row["ZONA"]),
				'CUOTA' => $row["CUOTA"]

			);
		}

		echo json_encode($datos);
		mssql_close();
	}
		break;
	case "Listar_cumplimiento_cuotas": {
		$sql = "SELECT
		 		TZC2.COD_ZONA CODIGO,
				TZV.ZONA_DESCRIPCION ZONA, 
				tzc2.CUOTA,
				CONVOCADO=(SELECT COUNT(O.CODIGO_SAP) 
										  FROM T_PL_CONFIR_CLIENTES P
										  INNER JOIN T_USUARIOS 		     U ON P.USUARIO_ID   	    = U.ID
										  INNER JOIN T_TERCEROS 		     T ON T.CODIGO_SAP		    = P.CODIGO_SAP
										  INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP	        = T.CODIGO_SAP AND 
																				  O.ORGANIZACION_VENTAS = '" . $_SESSION["ses_NumOrg"] . "'  AND 
																				  O.CANAL_DISTRIBUCION  = '10' 
										  WHERE
										   P.ANULADO = 0 AND
										   P.ID_EVENTO = '" . $_POST['cod_conv'] . "' AND O.ZONA_VENTAS=TZC2.COD_ZONA  AND P.ESTADO='co'
				GROUP BY O.ZONA_VENTAS)
										  FROM T_CUOTA_ZONA_CONVOCATORIA TZC2
										  INNER JOIN T_ZONAS_VENTAS TZV ON (TZV.ZONA_VENTAS=TZC2.COD_ZONA)
										  WHERE
										  tzc2.ID_CONVOCATORIA = '" . $_POST['cod_conv'] . "'";

		$q = mssql_query($sql);
		$datos = array();
		while ($row = mssql_fetch_assoc($q)) {
			$datos[] = array(
				'CODIGO' => $row["CODIGO"],
				'ZONA' => utf8_encode($row["ZONA"]),
				'CUOTA' => $row["CUOTA"],
				'CONVOCADO' => round($row["CONVOCADO"]),
				'PENDIENTES' => round($row["CUOTA"] - $row["CONVOCADO"]),
				'CUMPLIMIENTO' => (round(($row["CONVOCADO"] / $row["CUOTA"]) * 100)) . '%'

			);
		}

		echo json_encode($datos);
		mssql_close();
	}
		break;
	case "S_EVENTO": {
		$sql = "select 
				t.id,
				t.nombre,
				t.fecha_creacion,
				t.fecha_fin,
				t.fecha_inicio,
				t.oficina_ventas as oficina,
				t.organizacion_ventas as organizacion,
			    t.estado
			  from t_eventos_convocatoria t 
			  where 
			  t.organizacion_ventas = '" . $_POST['org'] . "'";
		if ($_POST['estado'] != 't') {
			$sql .= " and t.estado = '" . $_POST['estado'] . "'";
		}

		$exe = mssql_query($sql);
		$datos = array();

		while ($r = mssql_fetch_array($exe)) {

			$datos[] = array(
				'id' => $r["id"],
				'nombre' => utf8_encode($r["nombre"]),
				'fecha_creacion' => $r["fecha_creacion"],
				'fecha_fin' => $r["fecha_fin"],
				'fecha_inicio' => $r["fecha_inicio"],
				'oficina' => utf8_encode($r["oficina"]),
				'organizacion' => utf8_encode($r["organizacion"]),
				'estado' => $r["estado"],
			);
		}
		echo json_encode($datos);
		//echo json_encode(GenerarArray($sql,""));
		//	echo json_encode(array('ok'=>false));   
	}
		break;
	case 'LVIAJEROS': {
		$sql = "SELECT 
				  ISNULL(V.ID,0)        AS ID_DATA_PER,
				  ISNULL(V.CEDULA,'')   AS CEDULA,
				  ISNULL(V.NOMBRES,'')  AS NOMBRE_CLI,
				  ISNULL(V.FECHA_N,'')  AS FECHA_N,
				  ISNULL(V.FECHA_S,'')  AS FECHA_S,
				  ISNULL(V.FECHA_R,'')  AS FECHA_R
				FROM T_DATOS_VIAJEROS V
				WHERE 
				V.ID_DATA_PRI = " . $_POST['id'];
		$q = mssql_query($sql);
		$datos = array();
		while ($row = mssql_fetch_assoc($q)) {
			$datos[] = array(
				'id' => $row["ID_DATA_PER"],
				'nombre' => utf8_encode($row["NOMBRE_CLI"]),
				'cedula' => $row["CEDULA"],
				'fecha_n' => $row["FECHA_N"],
				'fecha_s' => $row["FECHA_S"],
				'fecha_r' => $row["FECHA_R"]
			);
		}

		echo json_encode($datos);
		mssql_close();
	}
		break;
	case 'EXPORT_LIST': {
		$sql = "SELECT 
					U.ID,
					ISNULL(C.NOMBRE,'') AS EVENTO,
					ISNULL(T.NOMBRES,'') AS NOMBRES,
					ISNULL(U.NOMBRES  +' '+U.APELLIDOS,'') AS USUARIO,
					P.CODIGO_SAP,
					CAST(P.FECHA_CREACION AS DATE) AS FECHA_CREACION,
					UPPER(P.ESTADO) AS ESTADO,
					UPPER(P.CONFIRM_CARTERA) AS CONFIRMA_CARTERA,
					ISNULL(P.OBSERVACION,'') AS OBSERVACION,
					CASE 
                     WHEN P.FECHA_ANULADO IS NULL OR P.FECHA_ANULADO = '' THEN '-' 
                     ELSE CONVERT(VARCHAR,CAST(P.FECHA_ANULADO AS DATE),103 ) 
                    END FECHA_ANULADO,
					P.VIAJERO,
					CAST(P.FECHA_APRUEBA AS DATE) AS FECHA_APRUEBA,
					ISNULL(S.DESCRIPCION,'') AS CIUDAD,
					UPPER(P.MEDIO_TRANSPORTE) AS MEDIO_TRANSPORTE,
					P.NOTA_TRANSPORTE,
					ISNULL(P.TELEFONO,'') AS TELEFONO,
					P.CONFIRM_CARTERA,
					ISNULL(V.ID,0)        AS ID_DATA_PER,
					ISNULL(V.CEDULA,'')   AS CEDULA,
					ISNULL(P.GENERO,'')   AS GENERO,
					ISNULL(V.NOMBRES,'')  AS NOMBRE_CLI,
					ISNULL(V.FECHA_N,'')  AS FECHA_N,
					ISNULL(V.FECHA_S,'')  AS FECHA_S,
					ISNULL(V.FECHA_R,'')  AS FECHA_R,
					ISNULL(VE.NOMBRES,'') AS VENDEDOR,
					ISNULL(TL.NOMBRES,'') AS TELEVENDEDOR,
					CASE UPPER(P.HAB)
					 WHEN 'S'  THEN 'SENCILLA'
					 WHEN 'D1' THEN 'DOBLE/1 CAMA'
					 WHEN 'D2' THEN 'DOBLE/2 CAMAS'
					 WHEN 'T'  THEN 'TRIPLE'
					END AS HAB,
					UPPER(P.TOUR) AS TOUR,
					P.PRESUPUESTO,
					P.EMAIL,
					O.OFICINA_VENTAS,
					P.NPERSONAS,
					O.ZONA_VENTAS,
					P.OBS
				  FROM T_PL_CONFIR_CLIENTES P
				  INNER JOIN T_EVENTOS_CONVOCATORIA  C ON C.ID = P.ID_EVENTO
				  LEFT  JOIN T_CIUDADES              S ON S.CIUDAD = P.CIUDAD AND S.DEPARTAMENTO = P.DEPARTAMENTO 
				  INNER JOIN T_USUARIOS 		     U ON P.USUARIO_ID = U.ID
				  INNER JOIN T_TERCEROS 		     T ON T.CODIGO_SAP = P.CODIGO_SAP
				  INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND 
														  O.ORGANIZACION_VENTAS = C.ORGANIZACION_VENTAS AND 
														  O.CANAL_DISTRIBUCION = '10'
				  LEFT  JOIN T_TERCEROS            VE  ON VE.CODIGO_SAP	= O.CODIGO_VENDEDOR
				  LEFT  JOIN T_TERCEROS            TL  ON TL.CODIGO_SAP	= O.CODIGO_TELEVENDEDOR
				  LEFT  JOIN T_DATOS_VIAJEROS       V  ON V.ID_DATA_PRI	= P.ID
				  WHERE 
					P.ANULADO   = 0 AND 
					P.ID_EVENTO = " . $_POST['evento'];

		if (
			$_POST["rol"] != '17' && //Gerente de cartera 
			$_POST["rol"] != '6' && //Mercadeo
			$_POST["rol"] != '3' && //Gerente comercial
			$_POST["rol"] != '13' && //Coordinador de Contact Center
			$_POST["rol"] != '1' &&
			$_POST["rol"] != '118'
		) {   // Administrador
			$sql .= " AND  P.USUARIO_ID='" . $_POST["id"] . "' ";
		}
		// echo $sql;
		$q = mssql_query($sql);
		$datos = array();
		$sw = 0;
		while ($row = mssql_fetch_assoc($q)) {
			$datos[] = array(
				'fecha_creacion' => $row["FECHA_CREACION"],
				'codigo_sap' => $row["CODIGO_SAP"],
				'estado' => trim($row["ESTADO"]),
				'cartera' => $row["CONFIRMA_CARTERA"],
				'observacion' => utf8_encode($row["OBSERVACION"]),
				'anulado' => $row["FECHA_ANULADO"],
				'viajero' => $row["VIAJERO"],
				'aprobado' => $row["FECHA_APRUEBA"],
				'medio' => trim($row["MEDIO_TRANSPORTE"]),
				'nota' => $row["NOTA_TRANSPORTE"],
				'aprobado' => $row["CONFIRMA_CARTERA"],
				'ciudad' => utf8_encode($row["CIUDAD"]),
				'telefono' => $row["TELEFONO"],
				'npersonas' => $row["NPERSONAS"],
				'cedula' => $row["CEDULA"],
				'genero' => $row["GENERO"],
				'nom_cli_per' => utf8_encode($row["NOMBRE_CLI"]),
				'fecha_n' => $row["FECHA_N"],
				'fecha_s' => $row["FECHA_S"],
				'fecha_r' => $row["FECHA_R"],
				'usuario' => utf8_encode($row["USUARIO"]),
				'cliente' => utf8_encode($row["NOMBRES"]),
				'vendedor' => utf8_encode($row["VENDEDOR"]),
				'televendedor' => utf8_encode($row["TELEVENDEDOR"]),
				'hab' => trim($row["HAB"]),
				'tour' => $row["TOUR"],
				'presupuesto' => $row["PRESUPUESTO"],
				'email' => trim(utf8_encode($row["EMAIL"])),
				'oficina' => $row["OFICINA_VENTAS"],
				'zona' => utf8_encode($row["ZONA_VENTAS"]),
				'obs' => trim(utf8_encode($row["OBS"]))
			);
		}

		echo json_encode($datos);
		mssql_close();
	}
		break;
	case 'B_CLIENTE': {
		$sql = "select  
				  case 
					when t.nombres is not null then upper(t.nombres)+' | '+upper(t.razon_comercial)
					else upper(t.razon_comercial) 
				  end as value,
				  t.nombres,
				  t.razon_comercial,
				  t.codigo_sap,
				  t.nit,
				  t.email,
				  isnull(t.telefono1,'-')+' '+isnull(t.telefono2,'-')+' '+isnull(t.telefono3,'-') as telefonos,
				  isnull(t.cupo_credito,0) as cupo_credito,
				  t.direccion,
				  isnull(t.ciudad,'N/A') as ciudad,
				  f.oficina_ventas as bodega,
				  f.descripcion as bodega_desc,
				  o.lista,
				  o.condicion_pago, 
				  isnull(v.nombres,'NA') as vendedor,
                  isnull(v.telefono1,'') as telefono_vendedor,
				  isnull(l.nombres,'NA') as televendedor,
                  isnull(l.telefono1,'') as telefono_televendedor,
				  o.institucional,
				  o.controlados,
				  c.dias as dias_pago,
				  c.descuento as descuento_financiero,
				  o.grupo1,
				  o.grupo2,
				  o.grupo3,
				  o.grupo4,
				  o.grupo5
				  from t_terceros t
				  inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.canal_distribucion  = 10 
				  inner join t_oficinas_ventas       f on f.oficina_ventas      = o.oficina_ventas and 
														  f.organizacion_ventas = o.organizacion_ventas
				  left join t_condiciones_pago       c on c.condicion = o.condicion_pago
				  left join t_terceros               v on v.codigo_sap = o.codigo_vendedor
				  left join t_terceros               l on l.codigo_sap = o.codigo_televendedor
			 where
				isnull(t.borrado,0)   = 0 and
				isnull(t.bloqueo,0)   = 0 and 
				o.organizacion_ventas = " . $_POST["org"];
		//echo  $sql;
		$datos = array();

		$q = mssql_query($sql);

		while ($row = mssql_fetch_array($q)) {
			$datos[] = array(
				'value' => $row["nit"] . ' ' . utf8_encode($row["nombres"]) . ' ' . utf8_encode($row["razon_comercial"]),
				'nombres' => utf8_encode($row["nombres"]),
				'razon_comercial' => utf8_encode($row["razon_comercial"]),
				'codigo_sap' => $row["codigo_sap"],
				'nit' => $row["nit"],
				'email' => utf8_encode($row["email"]),
				'telefonos' => $row["telefonos"],
				'cupo_credito' => $row["cupo_credito"],
				'direccion' => utf8_encode($row["direccion"]),
				'ciudad' => utf8_encode($row["ciudad"]),
				'bodega' => $row["bodega"],
				'bodega_desc' => utf8_encode($row["bodega_desc"]),
				'lista' => $row["lista"],
				'condicion_pago' => $row["condicion_pago"],
				'vendedor' => utf8_encode($row["vendedor"]),
				'televendedor' => utf8_encode($row["televendedor"]),
				'telefono_vendedor' => $row["telefono_vendedor"],
				'telefono_televendedor' => $row["telefono_televendedor"],
				'institucional' => $row["institucional"],
				'controlados' => $row["controlados"],
				'dias_pago' => $row["dias_pago"],
				'descuento_financiero' => $row["descuento_financiero"],
				'grupo1' => $row["grupo1"],
				'grupo2' => $row["grupo2"],
				'grupo3' => $row["grupo3"],
				'grupo4' => $row["grupo4"],
				'grupo5' => $row["grupo5"]
			);
		}//while

		echo json_encode($datos);
		mssql_close();
		//echo json_encode(GenerarArray($sql,""));*/
	}
		break;

}
?>