<?php
include('funciones.php');
conectar();
switch ($_POST['op']) {
    case "labs":
        /*
        $labs=GenerarArray("
        WITH NITGroups AS (
            SELECT
                nit,
                LEFT(nit, 8) AS NITPadre,  -- Ajusta la longitud del prefijo según tus datos.
                LEN(nit) AS Length,
                ROW_NUMBER() OVER (PARTITION BY LEFT(nit, 8) ORDER BY LEN(nit)) AS rn
            FROM T_TERCEROS 
            WHERE PERFIL_TRIBUTARIO='PJ' AND ISNULL(BLOQUEO,0)=0
        )
        SELECT DISTINCT 
        r.nit
        INTO #nits
        FROM NITGroups R 
        WHERE rn = 1  


        SELECT 
        T.nit,
        T.nombres,
        T.codigo_sap
        FROM #NITS X
        INNER JOIN T_TERCEROS T ON T.NIT=X.NIT 
        ORDER BY 
        t.nombres  

        ",'');*/
        $id = $_POST["id"];
    /*   echo  "SELECT 
            T.nit,
            l.nombres ,
            t.codigo_sap,
            1 AS n_info 
            into #datos
            FROM T_LABORATORIOS_CONVOCATORIAS L
            INNER JOIN T_TERCEROS T ON T.NIT=L.NIT
            where ID_EVENTO=$id
            ORDER BY
            L.nombres";
            return;*/
            $labs = GenerarArray(" 
            SELECT 
            T.nit,
            l.nombres ,
            t.codigo_sap,
            1 AS n_info 
            into #datos
            FROM T_LABORATORIOS_CONVOCATORIAS L
            INNER JOIN T_TERCEROS T ON T.NIT=L.NIT
            where ID_EVENTO=$id
            ORDER BY
            L.nombres


            select distinct
            *
            from #datos 
            where n_info>0
            order by 
            nombres
        ", '');
        echo json_encode($labs);
        break;
    case "i":
        $codigo_sap = $_POST["codigo_sap"];
        $nombres = utf8_decode($_POST["nombres"]);
        $identificacion = $_POST["identificacion"];
        $id_evento = $_POST["id_evento"];

        try {
            //code...

            $insert = mssql_query("INSERT 
            INTO T_REGISTRO_PASSPORT(ID_EVENTO,CODIGO_SAP,NOMBRES,IDENTIFICACION) 
            VALUES($id_evento,'$codigo_sap','$nombres',$identificacion);");

            if ($insert) {
                echo json_encode(array(
                    'ok' => true
                ));
            } else {
                echo json_encode(array(
                    'ok' => false
                ));
            }

        } catch (\Throwable $th) {
            //throw $th;
            echo json_encode(array(
                'ok' => false
            ));
        }


        break;
    case "validar":
        $identificacion = $_POST["identificacion"];
        $id_evento = $_POST["id_evento"];

        $reg = GenerarArray(" SELECT  *  from T_REGISTRO_PASSPORT where identificacion =$identificacion and id_evento=$id_evento", '');

        if (count($reg) > 0) {
            echo json_encode(array(
                'existe' => true
            ));
        } else {
            echo json_encode(array(
                'existe' => false
            ));
        }

        break;
    case "list_evento":

        $sql = GenerarArray("
                select 
                id,
                nombre
                from T_EVENTOS_CONVOCATORIA d
                where d.ESTADO='A'
        ", '');

        $datos = array();

        foreach ($sql as $r) {
            $datos[] = array(
                'id' => $r["id"],
                'nombre' => utf8_encode($r["nombre"])
            );
        }
        echo json_encode($datos);
        break;
}
?>