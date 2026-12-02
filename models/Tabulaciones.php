<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
   
   case "e1":
          //print_r($_POST);
		  $mes_ini  =$_POST["mes_ini"];
		  $mes_fin  =$_POST["mes_fin"];
		  $anio     =$_POST["anio"];
		  $oficina  =$_POST["oficina"];
		  $rol      =$_POST["rol"];
             $sp = mssql_init('P_TABULACION_ENCUESTA_S');
		      mssql_bind($sp, '@MES_INI'      ,$mes_ini,    SQLINT4,    false, false);
              mssql_bind($sp, '@MES_FIN'      ,$mes_fin,    SQLINT4,    false, false);
			  mssql_bind($sp, '@ANIO'         ,$anio,       SQLINT4,    false, false);
			  mssql_bind($sp, '@OFC'          ,$oficina,    SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ROL'          ,$rol,        SQLVARCHAR, false, false);

        $res_sp=mssql_execute($sp);
		$datos=array();
        while($row = mssql_fetch_array($res_sp)){
		$datos[] = array(   'n_filas'    =>$row['N_FILAS'],
		                    'id_usuario' =>$row['ID_USUARIO'],
							'nombres'    =>utf8_encode($row['NOMBRES']),
							'serv_v_e'   =>$row['SERV_V_E'],
							'serv_v_b'   =>$row['SERV_V_B'],
							'serv_v_r'   =>$row['SERV_V_R'],
							'serv_v_n'   =>$row['SERV_V_N'],
							'surt_v_e'   =>$row['SURT_V_E'],
							'surt_v_b'   =>$row['SURT_V_B'],
							'surt_v_r'   =>$row['SURT_V_R'],
							'surt_v_n'   =>$row['SURT_V_N'],
							'pre_v_e'    =>$row['PRE_V_E'],
							'pre_v_b'    =>$row['PRE_V_B'],
							'pre_v_r'    =>$row['PRE_V_R'],
							'pre_v_n'    =>$row['PRE_V_N'],
							'total_serv_v'    =>$row['TOTAL_SERV_V'],
							'total_surti_v'   =>$row['TOTAL_SURTI_V'],
							'total_pre_v'     =>$row['TOTAL_PRE_V'],
							'total_v'         =>$row['VISITAS'],
							'titulo'          =>$row['TITULO']
		                 );
			
		}
   echo json_encode($datos);
   mssql_close();
   break;
   case "roles":
       /* $sp = mssql_init('P_ROLES_S');
        $res_sp=mssql_execute($sp);
		$datos=array();
        while($row = mssql_fetch_array($res_sp)){
			$datos[] = array('id'     =>$row['ID'],
		                     'titulo' =>$row['TITULO'],
		                    );
		}
        echo json_encode($datos);
        mssql_close();*/
		$Roles    ='12,14';	
		$sp = mssql_init('P_ROLES_S');
		      mssql_bind($sp, '@ROL' ,$Roles,SQLVARCHAR, false, false);
        $res_sp=mssql_execute($sp);
		$datos=array();
        while($row = mssql_fetch_array($res_sp)){
			//verifico si es vendedor o televendedor
            //agrego los dos roles 	
			$datos[] = array('id' =>$row['ID'],
		                     'rol'=>trim($row['TITULO']),
		                     );
		}
	echo json_encode($datos);
    mssql_close(); 
   break;
}
