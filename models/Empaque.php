<?php
session_start();
require_once('funciones.php');
conectar();
switch($_POST["op"]){
  // lista los vendedores
  case "s_listar_empacador":
    $sql ="SELECT 
				  U.ID,
				  UPPER(U.NOMBRES+' '+U.APELLIDOS) AS NOMBRES,
				  U.OFICINA_VENTAS AS BODEGA,
				  CASE 
					WHEN U.OFICINA_VENTAS = '1100' THEN 'MONTERIA'
					WHEN U.OFICINA_VENTAS = '1200' THEN 'CARTAGENA'
					WHEN U.OFICINA_VENTAS = '2100' THEN 'MEDELLIN'
					WHEN U.OFICINA_VENTAS = '2200' THEN 'BOGOTA'
				  END AS NOMBRE_BODEGA
				FROM T_USUARIOS U 
				WHERE
				-----U.ROLES_ID IN('22','2') AND 
				-----U.OFICINA_VENTAS = '".$_POST['bodega']."'
				U.ID = '".$_POST['id']."'";
	$query = GenerarArray($sql,"");
	echo json_encode($query);
    mssql_close();
   
  break;
  case "s_cargar_datos_factura":
    	    $numero=trim($_POST["numero"]);
			$sp = mssql_init('P_CARGAR_DATOS_FACTURA_S');
				  mssql_bind($sp, '@NUMERO' ,$numero,    SQLVARCHAR, false, false);
	
			$res_sp=mssql_execute($sp);
			$datos=array();
			while($row = mssql_fetch_array($res_sp)){
			$datos[] = array(   'nit'               =>$row['nit'], 
			                    'codigo_sap'        =>$row['codigo_sap'],
			                    'id_reg_empaque'    =>$row['id_reg_empaque'],
								'numero'            =>$row['numero_factura'],
								'n_cajas'           =>$row['n_cajas'],
								'n_paquetes'        =>$row['n_paquetes'],
								'id_usuario'        =>$row['id_usuario'],
								'fecha_inicio'      =>$row['fecha_inicio'],
								'fecha_fin'         =>$row['fecha_fin'],
								'estado'            =>trim($row['estado_empaque']), 
								'razon_comercial'   =>utf8_encode($row['razon_comercial']),
								'departamento'      =>utf8_encode($row['departamento']),
								'ciudad'            =>utf8_encode($row['ciudad']),
								'bodega'            =>$row['oficina_ventas'],
								'serial_caja'       =>$row['serial_caja'],
								'serial_precinto'   =>$row['serial_precinto'],
								'n_bolsas'          =>$row['n_bolsas']
							 );
				
			}
		echo json_encode($datos);
	    mssql_close();
 break;
 case "I_registro_empaque":
           //print_r($_POST);
		   $id  = 0;		  
		   $cod_sap_emp  = $_POST["cod_sap_emp"];
		   $cod_sap_cli  = $_POST["cod_sap_cli"];
		   $n_factura    = $_POST["n_factura"];;
		   $n_ot         = 0;
		   $n_cajas      = $_POST["n_cajas"];
		   $n_paquetes   = $_POST["n_paquetes"];
		   $usuario_id   = $_POST["id_ser"];
		   $org          = $_POST["org"];
		   $ofc          = $_POST["ofc"];
		   $s_caja       = $_POST["s_caja"];
		   $n_bolas      = $_POST["n_bolas"];
		   $s_p          = $_POST["s_p"];
		   $sp  = mssql_init('P_REGISTRO_EMPAQUE_I');
				  mssql_bind($sp, '@CODIGO_SAP_EMPACADOR', strtoupper(QuitarCaracter($cod_sap_emp)) ,  SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@CODIGO_SAP_CLIENTE',   strtoupper(QuitarCaracter($cod_sap_cli)) ,  SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@NUMERO_FACTURA',       QuitarCaracter($n_factura),                 SQLVARCHAR, false, false);
				  mssql_bind($sp, '@NUMERO_OT',            QuitarCaracter($n_ot),                      SQLVARCHAR, false, false);
				  mssql_bind($sp, '@ID_USUARIO',           $usuario_id,                                SQLINT4,    false, false);  
				  mssql_bind($sp, '@N_CAJAS',              $n_cajas ,                                  SQLINT4,    false, false); 	  
				  mssql_bind($sp, '@N_PAQUETES',           $n_paquetes,                                SQLINT4,    false, false);
				  mssql_bind($sp, '@ORGANIZACION',         QuitarCaracter($org),                       SQLVARCHAR, false, false);	
				  mssql_bind($sp, '@OFICINA',              QuitarCaracter($ofc),                       SQLVARCHAR, false, false);
				  mssql_bind($sp, '@SERIAL_CAJA',          strtoupper(QuitarCaracter($s_caja)) ,       SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@N_BOLSAS',             $n_bolas,                                   SQLINT4,    false, false);
				  mssql_bind($sp, '@SERIAL_PRECINTO',      strtoupper(QuitarCaracter($s_p)) ,          SQLVARCHAR, false, false); 
				  mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
				   
		   $r   = mssql_execute($sp);
		   if($id>0){
			  echo $id; 
		   }else{
			   echo 0;
		   }
 mssql_close();
 break;
 case "U_registro_empaque":
		   $n_cajas      =$_POST["n_cajas"];
		   $n_paquetes   =$_POST["n_paquetes"];
		   $id           =$_POST["id"];
		   $id_nota      =$_POST["id_opc"];

		   $sp  = mssql_init('P_REGISTRO_EMPAQUE_U');
				  mssql_bind($sp, '@ID',          $id,         SQLINT4, false, false);  
				  mssql_bind($sp, '@N_CAJAS',     $n_cajas ,   SQLINT4, false, false); 		  
				  mssql_bind($sp, '@N_PAQUETES',  $n_paquetes, SQLINT4, false, false);	
                  mssql_bind($sp, '@ID_NOTA',     $id_nota,    SQLINT4, false, false);					   
		   $r   = mssql_execute($sp);
		   if($r){
			  echo $id; 
		   }else{
			   echo 0;
		   }
 mssql_close();
 
 
 
 break;
 case "s_verificar_factura":
        
		$numero    =$_POST["numero"];

        $sql       ="select e.id_usuario, 
		                    e.numero_factura,
							u.nombres,
							u.apellidos,
							e.estado,
							e.fecha_inicio,
							e.fecha_fin,
							e.n_cajas,
							e.n_paquetes,
							e.numero_factura,
							
							convert(char(8), e.fecha_inicio, 108) as hora
						  from
						  t_empaque e
						  left join t_usuarios u on(e.id_usuario=u.id)
						  inner join t_terceros t on(t.codigo_sap=e.codigo_sap_cliente)
						   where e.numero_factura='".$numero."' ";
		$query     =GenerarArray($sql,"");
		//
		echo json_encode($query);
 mssql_close();
 break;
 case "s_direccion_alterna":
  $sql ="select
		  t.codigo_direccion,
		  isnull(o.descripcion,'') as dpto,
		  isnull(c.descripcion,'') as ciudad,
		  isnull(d.direccion,'')   as direccion
		from t_empaque e 
		inner join t_pedidos_factura f on f.numero_factura = e.numero_factura
		inner join t_pedidos_tmp     t on t.numero_sap = f.numero_pedido
		left  join t_terceros_dir    d on d.id = t.codigo_direccion
		left  join t_ciudades        c on c.ciudad = d.ciudad and c.departamento = d.departamento
		left  join t_departamentos   o on o.departamento = d.departamento
		where 
		 e.id ='".$_POST['id']."'";
		$query     =GenerarArray($sql,"");
		echo json_encode($query);
		mssql_close();
 break;
  case "s_fletes":
    	    $codigo = trim($_POST["codigo_sap"]);
			$mes    = date('m');
			$ano    = date('Y');
			
			$sp = mssql_init('P_FACTURAS_VS_FLETES');
				  mssql_bind($sp, '@CODIGO_SAP' ,  $codigo,    SQLVARCHAR, false, false);	
				  mssql_bind($sp, '@ORGANIZACION', $_SESSION["ses_NumOrg"],    SQLVARCHAR, false, false);	
				  mssql_bind($sp, '@MES',          $mes,    SQLVARCHAR, false, false);	
				  mssql_bind($sp, '@ANO',          $ano,    SQLVARCHAR, false, false);	
			$res_sp=mssql_execute($sp);
			$datos=array();
			while($row = mssql_fetch_array($res_sp)){
			$datos[] = array(   'codigo_sap'  =>$row['CODIGO_SAP'],
			                    'lista'       =>$row['LISTA'],
								'porcentaje'  =>$row['PORCENTAJE'],
								'oficina'     =>$row['OFC_ORG'],
								'facturado'   =>$row['FACTURADO'],
								'fletes'      =>$row['FLETES']
					  );
				
			}
		echo json_encode($datos);
	    mssql_close();
 break;
	case "editar_empaque":
		
		$n_f_h		=$_POST["n_f_h"];
		$cajas		=$_POST["cajas"];
		$paquetes	=$_POST["paquetes"];
		
		
		if($n_f_h>0){
			
			$sql=mssql_query(" UPDATE T_EMPAQUE SET N_CAJAS=".$cajas." , N_PAQUETES =".$paquetes." WHERE NUMERO_FACTURA=".$n_f_h) ;
			
			if($sql){
				echo 1;
			}else{
				echo 0;
			}
			
		}else{
			echo 0;
		}
		
		
	break;
}
?>