<?php
session_start();
include( "funciones.php" );
conectar();
switch ( trim( $_POST[ "op" ] ) ) {
	case 'S_ZONAS_VENTAS':{

		try {
			//code...
			$sql ="
			select * into #T_TERCEROS_CLASIFICACION from T_TERCEROS_CLASIFICACION
		
			SELECT 
					  O.CODIGO_SAP,
					  O.ORGANIZACION_VENTAS AS ORG,
					  O.OFICINA_VENTAS,
					  T.NOMBRES,
					  T.RAZON_COMERCIAL,
					  ZONA=(
						SELECT 
							ZONA_DESCRIPCION
						FROM T_ZONAS_VENTAS
						WHERE ZONA_VENTAS=O.ZONA_VENTAS
					  ),
					  ---
					  ISNULL(C.V_LUNES,0) AS V_LUNES,
					  ISNULL(C.V_MARTES,0) AS V_MARTES,
					  ISNULL(C.V_MIERCOLES,0) AS V_MIERCOLES,
					  ISNULL(C.V_JUEVES,0) AS V_JUEVES,
					  ISNULL(C.V_VIERNES,0) AS V_VIERNES,
					  ISNULL(C.V_SABADO,0) AS V_SABADO,
					  ---
					  ISNULL(C.T_LUNES,'') AS T_LUNES,
					  ISNULL(C.T_MARTES,0) AS T_MARTES,
					  ISNULL(C.T_MIERCOLES,0) AS T_MIERCOLES,
					  ISNULL(C.T_JUEVES,0) AS T_JUEVES,
					  ISNULL(C.T_VIERNES,0) AS T_VIERNES,
					  ISNULL(C.T_SABADO,0) AS T_SABADO,
					  ISNULL(X.CLASIFICACION,'E') AS CLASIFICACION
					FROM T_TERCEROS_ORGANIZACION O
					INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = O.CODIGO_SAP
					LEFT JOIN T_CONF_PROG_AUTOMATICA_CLIENTES C ON C.CODIGO_SAP = O.CODIGO_SAP 
													AND C.ORGANIZACION_VENTAS = O.ORGANIZACION_VENTAS
					LEFT JOIN #T_TERCEROS_CLASIFICACION X ON X.CODIGO_SAP =O.CODIGO_SAP
					AND X.ORGANIZACION_VENTAS=O.ORGANIZACION_VENTAS
					AND X.ZONA_VENTAS=O.ZONA_VENTAS
					AND X.MES =".(int)date("m")."
					AND X.ANIO=".(int)date("Y")."
					WHERE 
					O.CANAL_DISTRIBUCION = 10";
			if($_POST['oficina'] == '2000' || $_POST['oficina'] == '1000'){
				if($_POST['zona'] == '0'){
					$sql.=" AND O.ORGANIZACION_VENTAS = '".$_POST['oficina']."' ";
				}else{
					$sql.=" AND O.ZONA_VENTAS = '".$_POST['zona']."' ";
				}
			}else{
				if($_POST['zona'] == '0'){
					$sql.=" AND O.OFICINA_VENTAS = '".$_POST['oficina']."' ";
				}else{
					$sql.=" AND O.ZONA_VENTAS = '".$_POST['zona']."' ";
				}
			}
			
			if(isset($_POST["clasificacion"])){
				if($_POST["clasificacion"]!=''){
					$sql.=" AND ISNULL(X.CLASIFICACION,'E')='".$_POST["clasificacion"] ."'";
				}
			}

			$sql.=" ORDER BY O.ZONA_VENTAS";
			/*AND 
					O.ZONA_VENTAS = '210506'";*/
			$result =GenerarArray( $sql, "" ) ;
			$datos=array();

			foreach($result as $r){
				$datos[]=array(
					'CODIGO_SAP'		=>$r["CODIGO_SAP"],
					'ORG'				=>$r["ORG"],
					'OFICINA_VENTAS'	=>$r["OFICINA_VENTAS"],
					'NOMBRES'			=>$r["NOMBRES"],
					'RAZON_COMERCIAL'	=>$r["RAZON_COMERCIAL"],
					'ZONA'				=>$r["ZONA"],
					'CLASIFICACION'	    =>$r["CLASIFICACION"],
					'SEMANA'			=>'SEMANA 1',
					'V_LUNES'			=>$r["V_LUNES"],
					'V_MARTES'			=>$r["V_MARTES"],
					'V_MIERCOLES'		=>$r["V_MIERCOLES"],
					'V_JUEVES'			=>$r["V_JUEVES"],
					'V_VIERNES'			=>$r["V_VIERNES"],
					'V_SABADO'			=>$r["V_SABADO"],
					'T_LUNES'			=>$r["T_LUNES"],
					'T_MARTES'			=>$r["T_MARTES"],
					'T_MIERCOLES'		=>$r["T_MIERCOLES"],
					'T_JUEVES'			=>$r["T_JUEVES"],
					'T_VIERNES'			=>$r["T_VIERNES"],
					'T_SABADO'			=>$r["T_SABADO"]
				);
				$datos[]=array(
					'CODIGO_SAP'		=>'',
					'ORG'				=>'',
					'OFICINA_VENTAS'	=>'',
					'NOMBRES'			=>'',
					'RAZON_COMERCIAL'	=>'',
					'ZONA'				=>'',
					'CLASIFICACION'		=>'',
					'SEMANA'			=>'SEMENA 2',
					'V_LUNES'			=>'',
					'V_MARTES'			=>'',
					'V_MIERCOLES'		=>'',
					'V_JUEVES'			=>'',
					'V_VIERNES'			=>'',
					'V_SABADO'			=>'',
					'T_LUNES'			=>'',
					'T_MARTES'			=>'',
					'T_MIERCOLES'		=>'',
					'T_JUEVES'			=>'',
					'T_VIERNES'			=>'',
					'T_SABADO'			=>''
				);
				$datos[]=array(
					'CODIGO_SAP'		=>'',
					'ORG'				=>'',
					'OFICINA_VENTAS'	=>'',
					'NOMBRES'			=>'',
					'RAZON_COMERCIAL'	=>'',
					'ZONA'				=>'',
					'CLASIFICACION'		=>'',
					'SEMANA'			=>'SEMANA 3',
					'V_LUNES'			=>'',
					'V_MARTES'			=>'',
					'V_MIERCOLES'		=>'',
					'V_JUEVES'			=>'',
					'V_VIERNES'			=>'',
					'V_SABADO'			=>'',
					'T_LUNES'			=>'',
					'T_MARTES'			=>'',
					'T_MIERCOLES'		=>'',
					'T_JUEVES'			=>'',
					'T_VIERNES'			=>'',
					'T_SABADO'			=>''
				);
				$datos[]=array(
					'CODIGO_SAP'		=>'',
					'ORG'				=>'',
					'OFICINA_VENTAS'	=>'',
					'NOMBRES'			=>'',
					'RAZON_COMERCIAL'	=>'',
					'ZONA'				=>'',
					'CLASIFICACION'		=>'',
					'SEMANA'			=>'SEMANA 4',
					'V_LUNES'			=>'',
					'V_MARTES'			=>'',
					'V_MIERCOLES'		=>'',
					'V_JUEVES'			=>'',
					'V_VIERNES'			=>'',
					'V_SABADO'			=>'',
					'T_LUNES'			=>'',
					'T_MARTES'			=>'',
					'T_MIERCOLES'		=>'',
					'T_JUEVES'			=>'',
					'T_VIERNES'			=>'',
					'T_SABADO'			=>''
				);
			}
			echo json_encode( $datos);


		} catch (\Throwable $th) {
			//throw $th;
			print_r($th);
		}

	}break;	
	case "S_ZONAS_VENTAS2":

		$sql="

			   select * into #T_TERCEROS_CLASIFICACION from T_TERCEROS_CLASIFICACION;

				-- Si usas la tabla Semanas
				WITH Semanas AS (
					SELECT 1 AS SEMANA
					UNION ALL SELECT 2
					UNION ALL SELECT 3
					UNION ALL SELECT 4
					UNION ALL SELECT 5
				)
				
				-- Consulta principal
				SELECT
				O.CODIGO_SAP,
				O.ORGANIZACION_VENTAS AS ORG,
				O.OFICINA_VENTAS,
				T.NOMBRES,
				T.RAZON_COMERCIAL,
				ZONA=(
					SELECT 
					ZONA_DESCRIPCION
					FROM T_ZONAS_VENTAS
					WHERE ZONA_VENTAS=O.ZONA_VENTAS
				),
				ISNULL(Z.CLASIFICACION,'E') AS CLASIFICACION,
				X.SEMANA,
				ISNULL(Y.T_LUNES, 0) 	AS T_LUNES,
				ISNULL(CAST(Y.T_MARTES AS VARCHAR), '') 	AS T_MARTES,
				ISNULL(CAST(Y.T_MIERCOLES AS VARCHAR), '')AS T_MIERCOLES,
				ISNULL(CAST(Y.T_JUEVES AS VARCHAR), '') 	AS T_JUEVES,
				ISNULL(CAST(Y.T_VIERNES AS VARCHAR), '') 	AS T_VIERNES,
				ISNULL(CAST(Y.T_SABADO AS VARCHAR), '') 	AS T_SABADO,
				ISNULL(CAST(Y.V_LUNES AS VARCHAR), '') 	AS V_LUNES,
				ISNULL(CAST(Y.V_MARTES AS VARCHAR), '') 	AS V_MARTES,
				ISNULL(CAST(Y.V_MIERCOLES AS VARCHAR), '')AS V_MIERCOLES,
				ISNULL(CAST(Y.V_JUEVES AS VARCHAR), '') 	AS V_JUEVES,
				ISNULL(CAST(Y.V_VIERNES AS VARCHAR), '') 	AS V_VIERNES,
				ISNULL(CAST(Y.V_SABADO AS VARCHAR), '') 	AS V_SABADO
				FROM T_TERCEROS_ORGANIZACION O
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = O.CODIGO_SAP
				LEFT JOIN  (SELECT DISTINCT 
								CODIGO_SAP, 
								ORGANIZACION_VENTAS 
								FROM T_CONF_PROG_AUTOMATICA_CLIENTES_
							) V ON V.CODIGO_SAP = T.CODIGO_SAP AND V.ORGANIZACION_VENTAS=O.ORGANIZACION_VENTAS
				CROSS JOIN Semanas X   
				LEFT JOIN T_CONF_PROG_AUTOMATICA_CLIENTES_ Y ON V.CODIGO_SAP = Y.CODIGO_SAP AND X.SEMANA = Y.SEMANA 
				LEFT JOIN #T_TERCEROS_CLASIFICACION Z ON Z.CODIGO_SAP =O.CODIGO_SAP
				AND Z.ORGANIZACION_VENTAS=O.ORGANIZACION_VENTAS
				AND Z.ZONA_VENTAS=O.ZONA_VENTAS
				AND Z.MES =".(int)date("m")."
				AND Z.ANIO=".(int)date("Y")."
			WHERE O.CANAL_DISTRIBUCION='10' ";

			if($_POST['oficina'] == '2000' || $_POST['oficina'] == '1000'){
				if($_POST['zona'] == '0'){
					$sql.=" AND O.ORGANIZACION_VENTAS = '".$_POST['oficina']."' ";
				}else{
					$sql.=" AND O.ZONA_VENTAS = '".$_POST['zona']."' ";
				}
			}else{
				if($_POST['zona'] == '0'){
					$sql.=" AND O.OFICINA_VENTAS = '".$_POST['oficina']."' ";
				}else{
					$sql.=" AND O.ZONA_VENTAS = '".$_POST['zona']."' ";
				}
			}
			
			if(isset($_POST["clasificacion"])){
				if($_POST["clasificacion"]!=''){
					$sql.=" AND ISNULL(Z.CLASIFICACION,'E')='".$_POST["clasificacion"] ."'";
				}
			}

		$sql.="
				ORDER BY
				O.CODIGO_SAP,
				X.SEMANA,
				O.ZONA_VENTAS;		
		";
		$result =GenerarArray( $sql, "" ) ;
		$datos=array();

		foreach($result as $r){
			$datos[]=array(
				'CODIGO_SAP'		=>$r["CODIGO_SAP"],
				'ORG'				=>$r["ORG"],
				'OFICINA_VENTAS'	=>$r["OFICINA_VENTAS"],
				'NOMBRES'			=>$r["NOMBRES"],
				'RAZON_COMERCIAL'	=>$r["RAZON_COMERCIAL"],
				'ZONA'				=>$r["ZONA"],
				'CLASIFICACION'	    =>$r["CLASIFICACION"],
				'SEMANA'			=>$r["SEMANA"],
				'V_LUNES'			=>$r["V_LUNES"]==0 ? false :true,
				'V_MARTES'			=>$r["V_MARTES"]==0 ? false :true,
				'V_MIERCOLES'		=>$r["V_MIERCOLES"]==0 ? false :true,
				'V_JUEVES'			=>$r["V_JUEVES"]==0 ? false :true,
				'V_VIERNES'			=>$r["V_VIERNES"]==0 ? false :true,
				'V_SABADO'			=>$r["V_SABADO"]==0 ? false :true,
				'T_LUNES'			=>$r["T_LUNES"]==0 ? false :true,
				'T_MARTES'			=>$r["T_MARTES"]==0 ? false :true,
				'T_MIERCOLES'		=>$r["T_MIERCOLES"]==0 ? false :true,
				'T_JUEVES'			=>$r["T_JUEVES"]==0 ? false :true,
				'T_VIERNES'			=>$r["T_VIERNES"]==0 ? false :true,
				'T_SABADO'			=>$r["T_SABADO"]==0 ? false :true
			);
		}
		echo  json_encode($datos);

	break;
	case 'U_PROG_CLIENTE':{
		$sql   = "SELECT * FROM T_CONF_PROG_AUTOMATICA_CLIENTES WHERE CODIGO_SAP = '".$_POST['codigo_sap']."'";
		$query = mssql_query($sql);
		$rows  = mssql_num_rows($query);
		if($rows > 0){
		  $sql = "UPDATE T_CONF_PROG_AUTOMATICA_CLIENTES SET 
		           ".$_POST['campo']." = ".$_POST['valor']." 
				  WHERE 
				   CODIGO_SAP = '".$_POST['codigo_sap']."' AND 
				   ORGANIZACION_VENTAS = '".$_POST['org']."'";	
		}else{
		  $sql = "INSERT INTO T_CONF_PROG_AUTOMATICA_CLIENTES (CODIGO_SAP, ORGANIZACION_VENTAS,".$_POST['campo'].")VALUES(
		          '".$_POST['codigo_sap']."','".$_POST['org']."','".$_POST['valor']."'
				  )";
		}
		if(mssql_query($sql)){
			$datos = array('Status' => true,
				           'Tipo'   => 'success',
						   'Msj'    => 'Datos actualizados correctamente');
		}else{
			$datos = array('Status' => false,
						   'Tipo'   => 'error',
						   'Msj'    => 'Error al actualizar los datos');
		}
		
		echo json_encode($datos);
	}break;
	case "S_CLASIFICACION":
		$sql="SELECT  DISTINCT V.clasificacion  FROM T_TERCEROS_CLASIFICACION V WHERE MES=".(int)date("m")." AND ANIO=".(int)date("Y");

		$datos =GenerarArray($sql,'');
		echo json_encode($datos);
	break;
	case "changeProg":
		//
		$datos = $_POST["dataSend"];
		$rol = $_POST["rol"];

		//valido si ya hay un registro en esa semana con ese codigo y esa organizacion
		$registro=GenerarArray("
			SELECT 
			 *
			FROM T_CONF_PROG_AUTOMATICA_CLIENTES_
			WHERE 
			    CODIGO_SAP='".$datos["codigo_sap"]."'
			AND SEMANA    ='".$datos["semana"]."'
			AND ORGANIZACION_VENTAS='".$datos["organizacion_ventas"]."'
		",'');
		if(count($registro)>0){
			//actualizo
			$valor =0;
			if($datos["valor"]=="true"){
				$valor =1;
			}
			$update =mssql_query("UPDATE T_CONF_PROG_AUTOMATICA_CLIENTES_ SET ".$datos["dia"]." = ".$valor."
				WHERE CODIGO_SAP='".$datos["codigo_sap"]."'
				AND SEMANA    ='".$datos["semana"]."'
				AND ORGANIZACION_VENTAS='".$datos["organizacion_ventas"]."'
			");
			
			if($update){
				echo  json_encode(array(
					'ok'=>true,
					'mensaje'=>'se actualizaron correctamente los datos'
				));
			}else{
				echo  json_encode(array(
					'ok'=>false,
					'mensaje'=>'error al actualizar los datos'
				));
			}

		}else{
			//inserto 

			if($rol==12){
			   $sql="INSERT INTO  T_CONF_PROG_AUTOMATICA_CLIENTES_(
						CODIGO_SAP,
						ORGANIZACION_VENTAS,
						SEMANA,
						T_LUNES,
						T_MARTES,
						T_MIERCOLES,
						T_JUEVES,
						T_VIERNES,
						T_SABADO	
					)
					VALUES(
					  '".$datos["codigo_sap"]."',
					  '".$datos["organizacion_ventas"]."',
					  '".$datos["semana"]."'
					";	
			}else if($rol==14){
			   $sql="INSERT INTO  T_CONF_PROG_AUTOMATICA_CLIENTES_(
						CODIGO_SAP,
						ORGANIZACION_VENTAS,
						SEMANA,
						V_LUNES,
						V_MARTES,
						V_MIERCOLES,
						V_JUEVES,
						V_VIERNES,
						V_SABADO	
					)
					VALUES(
					  '".$datos["codigo_sap"]."',
					  '".$datos["organizacion_ventas"]."',
					  '".$datos["semana"]."'
					";	
			}else{
			$sql="INSERT INTO  T_CONF_PROG_AUTOMATICA_CLIENTES_(
						CODIGO_SAP,
						ORGANIZACION_VENTAS,
						SEMANA,
						V_LUNES,
						V_MARTES,
						V_MIERCOLES,
						V_JUEVES,
						V_VIERNES,
						V_SABADO,
						T_LUNES,
						T_MARTES,
						T_MIERCOLES,
						T_JUEVES,
						T_VIERNES,
						T_SABADO	
					)
					VALUES(
					  '".$datos["codigo_sap"]."',
					  '".$datos["organizacion_ventas"]."',
					  '".$datos["semana"]."'
					";
			}

					
					foreach($datos["dias"] as $valor_dia){
						if($valor_dia=="true"){
							$valor_dia=1;
						}else{
							$valor_dia=0;
						}
						$sql.=",".$valor_dia;
					}
					$sql.=");";

				$insert =mssql_query($sql);
				
				if($insert){
					echo  json_encode(array(
						'ok'=>true,
						'mensaje'=>'se insertaron correctamente los datos'
					));
				}else{
					echo  json_encode(array(
						'ok'=>false,
						'mensaje'=>'error al insertar  los datos',
                        'sql'=>$sql
					));
				}
		}


	break;
}
?>