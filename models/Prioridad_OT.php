<?php
include('funciones.php');
session_start();
conectar();


switch($_POST['op']){
	case 'Buscar_OT':{

		$fecha_ini= explode("-",$_POST["fh_ini"]);
		$fecha_ini =$fecha_ini [1]."-".$fecha_ini[0].'-'.$fecha_ini[2];

		$fecha_fin= explode("-",$_POST["fh_fin"]);
		$fecha_fin =$fecha_fin [1]."-".$fecha_fin[0].'-'.$fecha_fin[2];

		  $sql = "SELECT O.NUMERO_OT,
						O.FECHA_CREACION,
						O.HORA_CREACION,
						UPPER(ISNULL(I.CIUDAD, T.CIUDAD)) AS CIUDAD,
						P.NUMERO,
						UPPER(ISNULL(P.NOTAS, '-')) AS NOTAS,
						O.ALMACEN,
						O.PRIORIDAD,
						P.CODIGO_SAP,
						T.NOMBRES
				FROM T_SEPARACION_OT O
					INNER JOIN T_SEPARACION_OT_DETALLE D ON D.NUMERO_OT = O.NUMERO_OT
					LEFT JOIN T_PEDIDOS_TMP P ON P.NUMERO_SAP = D.PEDIDO
					LEFT JOIN T_TERCEROS_DIR I ON I.ID = P.CODIGO_DIRECCION
					INNER JOIN T_PEDIDOS S ON S.NUMERO = D.PEDIDO
					LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP = S.CODIGO_SAP
				WHERE O.ALMACEN = 'c01' AND
					ISNULL(O.CONFIRMADO, 0) = 0 AND
					ISNULL(O.ANULADO, 0) = 0 AND
					ID_USR_PICKING IS NULL AND
					CAST (O.FECHA_CREACION AS DATE) between '".$fecha_ini."' AND'".$fecha_fin."' AND
					O.CLASE_MOVIMIENTO = '601' AND
					O.TIPO_SEPARACION IS NULL AND
					O.MULTIPICKING = 'Y'
				GROUP BY O.NUMERO_OT,
						O.FECHA_CREACION,
						O.HORA_CREACION,
						UPPER(ISNULL(I.CIUDAD, T.CIUDAD)),
						P.NUMERO,
						P.NOTAS,
						O.ALMACEN,
						P.CODIGO_SAP,
						T.NOMBRES,
						O.PRIORIDAD
				ORDER BY O.FECHA_CREACION,
						O.HORA_CREACION ASC";
$query = GenerarArray($sql,"");
echo json_encode($query);	
mssql_close();
}break;	case 'Cambiar_prioridad':{
 	   $sql = "UPDATE  T_SEPARACION_OT SET PRIORIDAD= '".$_POST["prioridad"]."' WHERE NUMERO_OT='".$_POST["ot"]."';SELECT NUMERO_OT FROM T_SEPARACION_OT WHERE NUMERO_OT='".$_POST["ot"]."';";
$query = GenerarArray($sql,"");
echo json_encode($query);	
mssql_close();
}break;
}
?>