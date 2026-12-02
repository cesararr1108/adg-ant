<?php
// Mostrar errores de PHP para debug
error_reporting(E_ALL);
ini_set(
    'display_errors',
    1
);

include('funciones.php');
conectar();

// Verificar si se pasó el parámetro
if (!isset($_POST['op'])) {
    echo json_encode(
        [
            "status" => "error",
            "message" => "Operación (op) no definida"
        ]
    );
    die();
}

switch ($_POST['op']) {

    case 'SEPARACION': {
        $sp = mssql_init('P_INDICADOR_SEPARACION');
        if (!$sp) {
            echo json_encode(
                [
                    "status" => "error",
                    "message" => "Fallo al inicializar SP: " . mssql_get_last_message()
                ]
            );
            die();
        }

        $alm = isset($_POST['alm']) ? $_POST['alm'] : '';
        $fh1 = isset($_POST['fh1']) ? $_POST['fh1'] : '';
        $fh2 = isset($_POST['fh2']) ? $_POST['fh2'] : '';

        $alm_upper = mb_strtoupper(
            $alm,
            "UTF-8"
        );
        $fh1_fmt = mb_strtoupper(
            Formato_Fecha_M_D_A($fh1),
            "UTF-8"
        );
        $fh2_fmt = mb_strtoupper(
            Formato_Fecha_M_D_A($fh2),
            "UTF-8"
        );

        mssql_bind(
            $sp,
            '@ALMACEN',
            $alm_upper,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@FH_INI',
            $fh1_fmt,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@FH_FIN',
            $fh2_fmt,
            SQLVARCHAR,
            false,
            false
        );

        $r = mssql_execute($sp);

        if (!$r) {
            echo json_encode(
                [
                    "status" => "error",
                    "message" => "Error al ejecutar SP: " . mssql_get_last_message(),
                    "debug" => [
                        "alm" => $alm,
                        "fh1" => $fh1,
                        "fh2" => $fh2
                    ]
                ]
            );
            die();
        }

        $datos = GenerarArray(
            $r,
            'SP'
        );
        echo json_encode(
            [
                "status" => "success",
                "data" => $datos
            ]
        );
        mssql_close();
    }
        break;

    case 'EMPAQUE': {
        $sp = mssql_init('P_INDICADOR_EMPAQUE');
        if (!$sp) {
            echo json_encode(
                [
                    "status" => "error",
                    "message" => "Fallo al inicializar SP: " . mssql_get_last_message()
                ]
            );
            die();
        }

        $alm = isset($_POST['alm']) ? $_POST['alm'] : '';
        $fh1 = isset($_POST['fh1']) ? $_POST['fh1'] : '';
        $fh2 = isset($_POST['fh2']) ? $_POST['fh2'] : '';

        $alm_upper = mb_strtoupper(
            $alm,
            "UTF-8"
        );
        $fh1_fmt = mb_strtoupper(
            Formato_Fecha_M_D_A($fh1),
            "UTF-8"
        );
        $fh2_fmt = mb_strtoupper(
            Formato_Fecha_M_D_A($fh2),
            "UTF-8"
        );

        mssql_bind(
            $sp,
            '@ALMACEN',
            $alm_upper,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@FH_INI',
            $fh1_fmt,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@FH_FIN',
            $fh2_fmt,
            SQLVARCHAR,
            false,
            false
        );

        $r = mssql_execute($sp);

        if (!$r) {
            echo json_encode(
                [
                    "status" => "error",
                    "message" => "Error al ejecutar SP: " . mssql_get_last_message()
                ]
            );
            die();
        }

        $datos = GenerarArray(
            $r,
            'SP'
        );
        echo json_encode(
            [
                "status" => "success",
                "data" => $datos
            ]
        );
        mssql_close();
    }
        break;

    case 'PEDIDOS_LOGISTICA_TODO': {

        // Reutilizamos el mismo SP de GestionLogistica
        $sp = mssql_init('P_PEDIDOS_LOGISTICA_S');
        if (!$sp) {
            echo json_encode(
                [
                    "status" => "error",
                    "message" => "Fallo al inicializar SP: " . mssql_get_last_message()
                ]
            );
            die();
        }

        $alm = isset($_POST['alm']) ? $_POST['alm'] : '';
        $fh1 = isset($_POST['fh1']) ? $_POST['fh1'] : '';
        $fh2 = isset($_POST['fh2']) ? $_POST['fh2'] : '';
        $oficina = isset($_POST['oficina']) ? $_POST['oficina'] : '';

        $fh1_fmt = Formato_Fecha_M_D_A($fh1);
        $fh2_fmt = Formato_Fecha_M_D_A($fh2);

        mssql_bind(
            $sp,
            '@FECHA_INI',
            $fh1_fmt,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@FECHA_FIN',
            $fh2_fmt,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@OFICINA',
            $oficina,
            SQLVARCHAR,
            false,
            false
        );
        mssql_bind(
            $sp,
            '@ALMACEN',
            $alm,
            SQLVARCHAR,
            false,
            false
        );

        $r = mssql_execute($sp);
        if (!$r) {
            echo json_encode(
                [
                    "status" => "error",
                    "message" => "Error al ejecutar SP: " . mssql_get_last_message()
                ]
            );
            die();
        }

        $datos = GenerarArray(
            $r,
            'SP'
        );
        echo json_encode(
            [
                "status" => "success",
                "data" => $datos
            ]
        );
        mssql_close();
    }
        break;

}
?>