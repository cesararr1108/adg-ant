<?php
include('funciones.php');  
conectar();
switch($_POST['op']){
    case 'Calculo_dias_habiles_y_festivos':{
           $sql = "exec calculo_dias_habiles_y_festivos '".$_POST['FhIni']."' ,  '".$_POST['FhFin']."'";     
       $data = array();
       $result = mssql_query($sql);
       if ($result) {
        while ($row = mssql_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode($data);
    } else {
        echo "Error en la consulta SQL.";
    }
 	mssql_close();
 
 }break;
		case 'Historial_estados':{
    $sql = "SELECT
            tu.[LOGIN] as usuario,
            teu.ESTADO_CORTO as estado,
            SUM (CASE
            WHEN theu.FECHA_FIN IS NULL THEN DATEDIFF(SECOND, theu.FECHA_INICIO, GETDATE())
            ELSE  DATEDIFF(SECOND, theu.FECHA_INICIO, theu.FECHA_FIN)
            END) /60 AS MIN_TIEMPO_GESTION
        FROM
            T_HISTORIAL_ESTADOS_USUARIOS theu
        INNER JOIN T_USUARIOS tu ON
            TU.ID = THEU.ID_USU
        INNER JOIN T_ESTADOS_USUARIOS teu ON
            TEU.ID_ESTADO = theu.ESTADO
        AND TEU.ID_DEPTO = tu.ID_DPTO
        WHERE CAST(THEU.FECHA_INICIO AS DATE) BETWEEN '".$_POST['FhIni']."' AND '".$_POST['FhFin']."'
        AND TU.OFICINA_VENTAS = '".$_POST['Oficina']."'
		AND TU.ID_DPTO='".$_POST['Rol']."' 
        AND TEU.ID_ESTADO NOT IN( 68,21,36)

        GROUP BY
            tu.[LOGIN],
            teu.ESTADO_CORTO";
            $query = GenerarArray($sql,"");
            echo json_encode($query);
            mssql_close();
        
 }break;
}
?>