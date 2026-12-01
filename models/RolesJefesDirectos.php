<?php
include('funciones.php');
session_start();
conectar();

// Roles autorizados para modificar la jerarquía (T_ROLES.ID). 1 = administrador.
// Para permitir otros roles, agregar su ID a este arreglo.
$ROLES_PERMITIDOS = array(1);

function responder($ok, $message = '', $extra = array())
{
	echo json_encode(array_merge(array('ok' => $ok, 'message' => $message), $extra));
	mssql_close();
	exit;
}

if (empty($_SESSION["ses_Id"])) {
	responder(false, 'Sesión no válida');
}

$op = isset($_POST['op']) ? $_POST['op'] : '';
$puedeEditar = in_array((int)@$_SESSION["ses_RolesId"], $ROLES_PERMITIDOS);

switch ($op) {

	case "permiso":
		responder(true, '', array('editar' => $puedeEditar));
		break;

	case "listar-roles":
		$roles = GenerarArray("SELECT ID, TITULO FROM T_ROLES ORDER BY TITULO", "");
		echo json_encode($roles ? $roles : array());
		mssql_close();
		break;

	case "listar":
		$sql = "SELECT
					J.ID_ROL,
					R.TITULO AS ROL,
					J.ID_ROL_JEFE,
					RJ.TITULO AS JEFE
				FROM T_ROLES_JEFES_DIRECTOS J
				INNER JOIN T_ROLES R  ON R.ID  = J.ID_ROL
				INNER JOIN T_ROLES RJ ON RJ.ID = J.ID_ROL_JEFE
				ORDER BY R.TITULO, RJ.TITULO";
		$datos = GenerarArray($sql, "");
		echo json_encode($datos ? $datos : array());
		mssql_close();
		break;

	case "asignar":
		if (!$puedeEditar) {
			responder(false, 'No tiene permisos para modificar la jerarquía de roles');
		}
		$idRol  = isset($_POST['id_rol'])      ? (int)$_POST['id_rol']      : 0;
		$idJefe = isset($_POST['id_rol_jefe']) ? (int)$_POST['id_rol_jefe'] : 0;

		if ($idRol <= 0 || $idJefe <= 0) {
			responder(false, 'Debe seleccionar el rol y su jefe directo');
		}
		if ($idRol === $idJefe) {
			responder(false, 'Un rol no puede ser jefe de sí mismo');
		}

		// Ambos roles deben existir
		$existen = GenerarArray("SELECT ID FROM T_ROLES WHERE ID IN ($idRol, $idJefe)", "");
		if (!$existen || count($existen) < 2) {
			responder(false, 'El rol o el jefe seleccionado no existe');
		}

		// Evita duplicados
		$dup = GenerarArray("SELECT 1 AS X FROM T_ROLES_JEFES_DIRECTOS WHERE ID_ROL = $idRol AND ID_ROL_JEFE = $idJefe", "");
		if ($dup && count($dup) > 0) {
			responder(false, 'Esta relación ya existe');
		}

		// Evita ciclos: el rol no puede estar entre los superiores del jefe elegido
		$todas = GenerarArray("SELECT ID_ROL, ID_ROL_JEFE FROM T_ROLES_JEFES_DIRECTOS", "");
		$jefesDe = array();
		if ($todas) {
			foreach ($todas as $f) {
				$jefesDe[(int)$f['ID_ROL']][] = (int)$f['ID_ROL_JEFE'];
			}
		}
		$visitados = array();
		$pendientes = array($idJefe);
		while (count($pendientes) > 0) {
			$actual = array_pop($pendientes);
			if ($actual === $idRol) {
				responder(false, 'No se puede asignar: crearía una jerarquía circular (el rol ya es superior de ese jefe)');
			}
			if (isset($visitados[$actual])) {
				continue;
			}
			$visitados[$actual] = true;
			if (isset($jefesDe[$actual])) {
				foreach ($jefesDe[$actual] as $j) {
					$pendientes[] = $j;
				}
			}
		}

		$ins = mssql_query("INSERT INTO T_ROLES_JEFES_DIRECTOS (ID_ROL, ID_ROL_JEFE) VALUES ($idRol, $idJefe)");
		if (!$ins) {
			responder(false, 'No fue posible guardar la relación');
		}
		responder(true, 'Jefe directo asignado');
		break;

	case "eliminar":
		if (!$puedeEditar) {
			responder(false, 'No tiene permisos para modificar la jerarquía de roles');
		}
		$idRol  = isset($_POST['id_rol'])      ? (int)$_POST['id_rol']      : 0;
		$idJefe = isset($_POST['id_rol_jefe']) ? (int)$_POST['id_rol_jefe'] : 0;
		if ($idRol <= 0 || $idJefe <= 0) {
			responder(false, 'Parámetros inválidos');
		}
		$del = mssql_query("DELETE FROM T_ROLES_JEFES_DIRECTOS WHERE ID_ROL = $idRol AND ID_ROL_JEFE = $idJefe");
		if (!$del) {
			responder(false, 'No fue posible eliminar la relación');
		}
		responder(true, 'Relación eliminada');
		break;

	default:
		responder(false, 'Operación no válida');
}
