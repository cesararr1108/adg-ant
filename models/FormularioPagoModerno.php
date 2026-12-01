<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	case 'DEPARTAMENTOS':
		$sql = "SELECT DEPARTAMENTO AS ID_DEPTO,DESCRIPCION AS DEPARTAMENTO FROM T_DEPARTAMENTOS ORDER BY DEPARTAMENTO";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	break;
	case 'CIUDAD':
		$sql = "SELECT TC.DESCRIPCION AS MUNICIPIO FROM MULTIROMA.DBO.T_CIUDADES tc
        INNER JOIN  MULTIROMA.DBO.T_DEPARTAMENTOS td ON TD.DEPARTAMENTO=TC.DEPARTAMENTO
        WHERE TD.DEPARTAMENTO =".$_POST['depto'] ." ORDER BY TC.ID";
		echo json_encode(GenerarArray($sql,""));
		mssql_close();
	break; 
	case 'LOG_PSE':
		// Log de seguimiento del flujo de pago PSE (link generado, redirección, errores)
		$logFile = __DIR__ . '/pse_pagos_log.log';
		$evento  = isset($_POST['evento']) ? substr($_POST['evento'], 0, 100) : 'SIN_EVENTO';
		$detalle = isset($_POST['detalle']) ? substr($_POST['detalle'], 0, 4000) : '';
		$linea = date('Y-m-d H:i:s')
			. " | ORG: "    . (isset($_SESSION['ses_NumOrg']) ? $_SESSION['ses_NumOrg'] : 'N/A')
			. " | SAP: "    . (isset($_SESSION['ses_CodSap']) ? $_SESSION['ses_CodSap'] : 'N/A')
			. " | IP: "     . (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'N/A')
			. " | EVENTO: " . $evento
			. " | DETALLE: " . $detalle . "\n";
		$resultado = file_put_contents($logFile, $linea, FILE_APPEND);
		echo json_encode(array('ok' => $resultado !== false));
	break;
}
?>