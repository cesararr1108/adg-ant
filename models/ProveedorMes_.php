<?php 
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	 case "l_grupo_art":
 
		$datos     = array();
		$sp = mssql_init('P_CARGAR_GRUPOS_ARTICULOS');
		$res_sp=mssql_execute($sp);
		 
		while($row = mssql_fetch_array($res_sp)){
			$datos[] = array(   
							 'grupo_articulo'=>trim(utf8_encode($row['GRUPO_ARTICULOS'])) ,
							 'lab'           =>trim(utf8_encode($row['LAB'])) 
							 );
		}//WHILE
	   echo json_encode($datos);
	   mssql_close();
   break;
    case "i_enc":
   	 $datos     = array();
	 $id        = 0;
	 $usuario_c = $_SESSION["ses_Id"];
	 $usuario_m = $_SESSION["ses_Id"];
     $org       = $_POST["org"];
	 $oficina   = $_POST["oficina"];
	 $nombre_evento =trim(utf8_decode(strtoupper($_POST["nombre_evento"]))); 
	 $fecha_ini  =($_POST["fecha_ini"]);
	 $fecha_fin  =($_POST["fecha_fin"]);
	 $n_lab      =$_POST["n_lab"];

	 //print_r($_POST);
	 //
	 if($_POST["id_enc"]>0){
		//
		echo $_POST["id_enc"]; 
	 }else{
	 
			 $estado=$_POST["estado"];
			 $sp = mssql_init('P_MER_PROVEEDOR_MES_I');
				   mssql_bind($sp, '@ORGANIZACION'    ,$org,           SQLVARCHAR, false, false);
				   mssql_bind($sp, '@OFICINA_VENTAS'  ,$oficina,       SQLVARCHAR, false, false);
				   mssql_bind($sp, '@NOMBRE_EVENTO'   ,$nombre_evento, SQLVARCHAR, false, false);
				   mssql_bind($sp, '@FECHA_INICIAL'   ,$fecha_ini,     SQLVARCHAR, false, false);
				   mssql_bind($sp, '@FECHA_FINAL'     ,$fecha_fin,     SQLVARCHAR, false, false);
				   mssql_bind($sp, '@USUARIO_CREACION',$usuario_c,     SQLINT4   , false, false);
				   mssql_bind($sp, '@N_LAB'           ,$n_lab,         SQLINT4   , false, false);
				   mssql_bind($sp, '@ESTADO'          ,$estado,        SQLVARCHAR, false, false);
				   mssql_bind($sp, '@ID'              ,$id,            SQLINT4   , true , false);
		
			$r   = mssql_execute($sp);
				   if($id>0){
					  echo $id; 
				   }else{
					   echo 0;
				   }
	 }
    mssql_close();
   break;
   case "i_det":
   

		
		     $id        = 0;
			 $usuario_c = $_SESSION["ses_Id"];
			 $usuario_m = $_SESSION["ses_Id"];
			 $zona      = trim($_POST["zona"]);
			 $grupos_articulos   = str_replace("#",",", trim($_POST["grupos_articulos"],',') );
			 $monto      =$_POST["monto"];
			 $nombre_grupo=trim(utf8_decode($_POST["nombre_grupo"]));
			 $id_enc      =$_POST["id_enc"];
			 $id2=0;
		
			 $sp = mssql_init('P_MER_PROVEEDOR_MES_DET_I');
					   mssql_bind($sp, '@ZONA'              ,$zona,              SQLVARCHAR  , false, false);
					   mssql_bind($sp, '@GRUPO_ARTICULOS'   ,str_replace(' ','',$grupos_articulos),  SQLVARCHAR  , false, false);
					   mssql_bind($sp, '@MONTO'             ,$monto,             SQLVARCHAR  , false, false);
					   mssql_bind($sp, '@NOMBRE_GRUPO'      ,$nombre_grupo,      SQLVARCHAR  , false, false);
					   mssql_bind($sp, '@ID_ENC'            ,$id_enc,            SQLINT4     , false, false);
					   mssql_bind($sp, '@ID'                ,$id,                SQLINT4     , true , false);
			
				$r   = mssql_execute($sp);
					   if($id>0){
						   //INSERTO EL DETALLE DE LOS GRUPOS DE ARTICULOS
						   $grupos_arr=explode(",",$grupos_articulos);
						   for($i=0; $i<count($grupos_arr);$i++){								
								  $grupo_des=trim($grupos_arr[$i]);
								  $sp2 = mssql_init('P_MER_PROVEEDOR_MES_DET_GRUPOS_I');			
								   mssql_bind($sp2, '@GRUPO_ARTICULOS'   ,trim($grupo_des),          SQLVARCHAR  , false, false);
								   mssql_bind($sp2, '@ID_DET'            ,$id,                 SQLINT4     , false, false);
								   mssql_bind($sp2, '@ID'                ,$id2,                SQLINT4     , true , false);
						
							$r2   = mssql_execute($sp2); 
						   }
						  
							echo $id; 
					   }else{
						   echo 0;
					   } 
	

    mssql_close();      
   break;
   case "u_det":
             $id        = $_POST["id"];
			 $monto      =$_POST["monto"];
		     $sp = mssql_init('P_MER_PROVEEDOR_MES_DET_U');
				   mssql_bind($sp, '@MONTO'             ,$monto,             SQLVARCHAR  , false, false);
				   mssql_bind($sp, '@ID'                ,$id,                SQLINT4     , false , false);
		
			$r   = mssql_execute($sp);
				   if($id>0){
					  echo $id; 
				   }else{
					   echo 0;
				   }
    mssql_close();              
   break;
   case "g_evento":
                   $id     =$_POST["id"];
				   $update ="UPDATE T_MER_PROVEEDOR_MES SET ESTADO='R' WHERE ID=".$id;
				   $query  = mssql_query($update);
				   
				   if($query){
					   echo 1;
				   }else{
					   echo 0;   
				   }
   break;

   
   case "ls_evento":
                     $usuario_c = $_SESSION["ses_Id"];
                     $sql="  SELECT
					         DISTINCT
					         P.ID,
							 P.NOMBRE_EVENTO,
							 P.FECHA_INICIAL,
							 P.FECHA_FINAL,
							 P.N_LAB,
							 P.OFICINA_VENTAS,
							 U.NOMBRES AS USUARIO,
							 CASE WHEN  P.OFICINA_VENTAS = 2100 THEN 'MEDELLIN'
							      WHEN  P.OFICINA_VENTAS = 2200 THEN 'BOGOTA'
								  WHEN  P.OFICINA_VENTAS = 2300 THEN 'CALI'
								  WHEN  P.OFICINA_VENTAS = 2400 THEN 'BARRANQUILLA'
								  WHEN  P.OFICINA_VENTAS = 1100 THEN 'MONTERIA'
								  WHEN  P.OFICINA_VENTAS = 1200 THEN 'CARTAGENA'
							 END AS DES_OFICINA,
							 P.ESTADO
							 FROM T_MER_PROVEEDOR_MES P
							 INNER JOIN T_USUARIOS U ON P.USUARIO_CREACION   =U.ID
							 INNER JOIN T_MER_PROVEEDOR_MES_DET D ON D.ID_ENC=P.ID
							 WHERE  
							  MONTH(P.FECHA_INICIAL)=3 AND 
							  YEAR(P.FECHA_INICIAL) =2024  "; 

					 		if($_SESSION["ses_NumOrg"]==1000){
								 $sql.=" AND P.OFICINA_VENTAS IN('1100','1200') ";
							 }else{
								 $sql.=" AND P.OFICINA_VENTAS IN('2100','2200','2300','2400') ";
							 }
					 $sql.="  ";
					 $query  = mssql_query($sql);
					 $datos  =array();
			        while($row = mssql_fetch_array($query)){ 
					    $datos[]=array(
						                'nombre_evento'  => utf8_encode($row["NOMBRE_EVENTO"]),
										'fecha_inicio'   => $row["FECHA_INICIAL"],
										'fecha_fin'      => $row["FECHA_FINAL"],
										'n_lab'          => $row["N_LAB"],
										'des_oficina'    => $row["DES_OFICINA"],
										'usuario'        => $row["USUARIO"],
										'estado'         => $row["ESTADO"],
										'oficina_ventas' => $row["OFICINA_VENTAS"],
										'id'             => $row["ID"]
						); 
					}
					 
	echo json_encode($datos);
    mssql_close(); 			 
   break;
   case "d_evento":
                   $id     =$_POST["id"];
				    //ELIMINO EL DET_GRUPOS, que va asociado a el detalle de el evento
					$sql="SELECT ID FROM T_MER_PROVEEDOR_MES_DET WHERE ID_ENC=".$id;
				    $query  = mssql_query($sql);
					 //
	
			        while($row = mssql_fetch_array($query)){ 
					    $d="DELETE FROM T_MER_PROVEEDOR_MES_DET_GRUPOS WHERE ID_DET=".$row["ID"];
						$borrado  = mssql_query($d);
					}
					//elimino el encabezado, se eleimina el detalles
				   $delete ="DELETE FROM T_MER_PROVEEDOR_MES  WHERE ID=".$id;
				   $query  = mssql_query($delete);
				   
				   if($query){
					   echo 1;
				   }else{
					   echo 0;   
				   }                   
   break;
      case "l_vendedores_s":
            $sql=" SELECT 
			        DISTINCT
					Z.ZONA_VENTAS,
					Z.ZONA_DESCRIPCION
                    FROM T_ZONAS_VENTAS   Z 				
					INNER JOIN T_TERCEROS_ORGANIZACION TE ON TE.ZONA_VENTAS=Z.ZONA_VENTAS
					INNER JOIN T_USUARIOS               U ON U.CODIGO_SAP  =TE.CODIGO_VENDEDOR
					WHERE U.ID_DPTO=3 ";
			if($_POST["oficina_ventas"]==0){	
			    if($_POST["org"]==1000){
					$sql.=" AND U.ORGANIZACION_VENTA=1000";
				}else{
					$sql.=" AND U.ORGANIZACION_VENTA=2000";
				}
			   
			}else{
				$sql.=" AND U.OFICINA_VENTAS='".$_POST["oficina_ventas"]."' ";
			}
			$sql.=" AND Z.ZONA_VENTAS NOT IN(
										'112315',
										'210098',
										'210096',
										'121300',
										'210525',
										'210095',
										'210097',
										'210092'
										) ";
			
			$sql.= " ORDER BY
					Z.ZONA_DESCRIPCION
					";
					//echo $sql;
			$res_sp= mssql_query($sql);
			$datos=array();
			while($row = mssql_fetch_array($res_sp)){
				$datos[] = array(   
									'zona'              =>trim($row['ZONA_VENTAS']) ,
									'descripcion_zona'  =>trim(utf8_decode($row['ZONA_DESCRIPCION'])) 
								 );
			}
	    echo json_encode($datos);
	    mssql_close();
   break;

  
   case "p_mes_tmp":

		$fecha_ini="";
		$fecha_fin="";
		if(!empty($_POST["fecha_ini"])){
			$fecha_ini=$_POST["fecha_ini"];
		}
		if(!empty($_POST["fecha_fin"])){
			$fecha_fin=$_POST["fecha_fin"];
		}	
		
$sql="SELECT
			ZONA_VENTAS, 
			GRUPO_ARTICULOS,
			P_NETO
			INTO #VENTAS
			FROM V_FACTURACION V
			WHERE ORGANIZACION_VENTAS='".$_SESSION["ses_NumOrg"]."' ";
		
if($fecha_ini!="" && $fecha_fin!=""){
	
		$sql.=" AND V.FECHA_FIN BETWEEN CAST('".$fecha_ini."' AS DATE)    AND CAST('".$fecha_fin."' AS DATE)  ";
	
}else{
		$sql.=" AND   MONTH(V.FECHA_FIN)=3
			    AND   YEAR(V.FECHA_FIN) =2024";
	}
$sql.="  AND ZONA_VENTAS LIKE('".substr(0,2,$_SESSION["ses_NumOrg"])."%') ";	
		
$sql.="SELECT
		Z.ZONA_DESCRIPCION,
		Z.ZONA_VENTAS ";
						
	$sql_arr="
			SELECT DISTINCT
					D.GRUPO_ARTICULOS,
					D.NOMBRE_GRUPO
				FROM T_MER_PROVEEDOR_MES_DET D
			where ID_ENC=".$_POST["id"]." ";	
	$res_arr= mssql_query($sql_arr);
	while($r = mssql_fetch_assoc($res_arr)){
		$sql.=",ISNULL(SUM(CASE WHEN V.GRUPO_ARTICULOS IN(".separa_in(trim($r["GRUPO_ARTICULOS"])).")   THEN
					V.P_NETO
				ELSE 0 END),0) AS '".trim($r["NOMBRE_GRUPO"])."' "; 

			$sql.=" ,MONTO_".trim($r["NOMBRE_GRUPO"])."=ISNULL((
			SELECT 
			SUM(MONTO)  
			FROM T_MER_PROVEEDOR_MES_DET M
			WHERE 
			ZONA=Z.ZONA_VENTAS 
			AND (".separar_like(trim($r["GRUPO_ARTICULOS"]),'M.GRUPO_ARTICULOS').")  
			AND ID_ENC=".$_POST["id"]."),0)";
		}
	 $sql.="  FROM T_MER_PROVEEDOR_MES_DET D 
			INNER JOIN T_ZONAS_VENTAS      Z  ON Z.ZONA_VENTAS=d.ZONA 
			LEFT  JOIN #VENTAS       	   V  ON V.ZONA_VENTAS =Z.ZONA_VENTAS AND V.GRUPO_ARTICULOS 
											IN( 
													SELECT 
														 GRUPO_ARTICULOS 
													FROM T_MER_PROVEEDOR_MES_DET_GRUPOS
													WHERE ID_DET=D.ID
											)  ";
				$sql.=" WHERE D.ID_ENC=".$_POST["id"];
				
						if($_POST["rol"]==14 || $_POST["rol"]==12  ){
							
							$sql.=" AND D.ZONA IN(".separa_in($_POST["zona"]).")";
							
						 }
					
$sql.=" GROUP BY
		Z.ZONA_DESCRIPCION,
		Z.ZONA_VENTAS ";
     //  echo $sql;
		//echo "perro";
    $Query= GenerarArray($sql,"");
    echo json_encode($Query);
	mssql_close();  
   break;
   
   
 case "p_mes_tmp_c":
		
$fecha_ini="";
$fecha_fin="";
if(!empty($_POST["fecha_ini"])){
	$fecha_ini=$_POST["fecha_ini"];
}
if(!empty($_POST["fecha_fin"])){
	$fecha_fin=$_POST["fecha_fin"];
}		
  $sql="SELECT
		Z.ZONA_DESCRIPCION,
		Z.ZONA_VENTAS ";
						
$sql_arr="
		SELECT DISTINCT
		D.GRUPO_ARTICULOS,
		D.NOMBRE_GRUPO
		FROM T_MER_PROVEEDOR_MES_DET D
		where ID_ENC=".$_POST["id"]." ";	
$res_arr= mssql_query($sql_arr);
while($r = mssql_fetch_assoc($res_arr)){
$sql.=",ISNULL(SUM(CASE WHEN V.GRUPO_ARTICULOS IN(".separa_in(trim($r["GRUPO_ARTICULOS"])).")   THEN V.P_NETO ELSE 0 END),0) AS '".trim($r["NOMBRE_GRUPO"])."' "; 
	
     if($_SESSION["ses_NumOrg"] == '2000'){///se hace este cambio porque la petarda monto la convencion de roma por mes y no total y la petarda es cesar.
		$sql.=" ,MONTO_".trim($r["NOMBRE_GRUPO"])."=
		 ISNULL((SELECT 
		           SUM(MONTO)  
			     FROM T_MER_PROVEEDOR_MES_DET M
				 WHERE 
				ZONA = Z.ZONA_VENTAS AND (".separar_like(trim($r["GRUPO_ARTICULOS"]),'M.GRUPO_ARTICULOS').")  AND 
															    ID_ENC=".$_POST["id"]."),0)*6";
		}else{
			$sql.=" ,MONTO_".trim($r["NOMBRE_GRUPO"])."=
			ISNULL((SELECT 
			         SUM(MONTO)  
				    FROM T_MER_PROVEEDOR_MES_DET M
					WHERE 
			       ZONA = Z.ZONA_VENTAS AND (".separar_like(trim($r["GRUPO_ARTICULOS"]),'M.GRUPO_ARTICULOS').")  
				   AND  ID_ENC=".$_POST["id"]."),0)";
				}
		}
						
$sql.=" FROM T_MER_PROVEEDOR_MES_DET D 
	INNER JOIN T_ZONAS_VENTAS      Z  ON Z.ZONA_VENTAS=d.ZONA 
	LEFT  JOIN V_FACTURACION       V  ON
						V.ORGANIZACION_VENTAS=".$_SESSION["ses_NumOrg"]."
						AND V.ZONA_VENTAS =Z.ZONA_VENTAS
						AND V.GRUPO_ARTICULOS IN( SELECT 
													GRUPO_ARTICULOS 
													FROM T_MER_PROVEEDOR_MES_DET_GRUPOS
											      WHERE 
													ID_DET = D.ID
												)";
	if($fecha_ini!="" && $fecha_fin!=""){
		$sql.=" AND V.FECHA_FIN BETWEEN CAST('".$fecha_ini."' AS DATE) 
				AND CAST('".$fecha_fin."' AS DATE)  ";
	}else{
		$sql.=" AND MONTH(V.FECHA_FIN)=".((int)date("m"))." 
				AND YEAR(V.FECHA_FIN)=".(int)date("Y")."";
		}
	$sql.=" WHERE D.ID_ENC=".$_POST["id"];
	if($_POST["rol"]==14 || $_POST["rol"]==12  ){
		$sql.=" AND D.ZONA IN(".separa_in($_POST["zona"]).")";
							
	}
		
 $sql.=" GROUP BY
		Z.ZONA_DESCRIPCION,
        Z.ZONA_VENTAS ";
   // echo $sql;
   $Query= GenerarArray($sql,"");
   echo json_encode($Query);
   mssql_close();  
   break;
   
     
   case "p_mes_laf":
               $sql="SELECT
						Z.ZONA_DESCRIPCION,
						Z.ZONA_VENTAS ";
						
					   $sql_arr="SELECT DISTINCT
								D.GRUPO_ARTICULOS,
								D.NOMBRE_GRUPO
								FROM T_MER_PROVEEDOR_MES_DET D
								where ID_ENC=".$_POST["id"]." ";	
					  $res_arr= mssql_query($sql_arr);
					   while($r = mssql_fetch_assoc($res_arr)){
						  $sql.=", SUM(CASE WHEN V.GRUPO_ARTICULOS IN(".separa_in($r["GRUPO_ARTICULOS"]).")  THEN
													V.P_NETO
													ELSE 0 END) AS '".$r["NOMBRE_GRUPO"]."' "; 

						  $sql.=" , MONTO_".$r["NOMBRE_GRUPO"]."=(SELECT SUM(MONTO)  
						                                          FROM T_MER_PROVEEDOR_MES_DET M
								                               WHERE ZONA=Z.ZONA_VENTAS AND (".separar_like($r["GRUPO_ARTICULOS"],'M.GRUPO_ARTICULOS').")  AND ID_ENC=".$_POST["id"].")";
					   }
						
					
						
				   $sql.="  FROM T_MER_PROVEEDOR_MES_DET D 
							INNER JOIN T_ZONAS_VENTAS          Z ON Z.ZONA_VENTAS=d.ZONA 
							LEFT  JOIN V_FACTURACION_CANAL_LAF      V  ON
																	  MONTH(V.FECHA_FIN)=".(int)date("m")." 
																AND   YEAR(V.FECHA_FIN) =".(int)date("Y")."
																AND   V.ORGANIZACION_VENTAS=".$_POST["org"]."
																AND   V.ZONA_VENTAS =Z.ZONA_VENTAS
																AND   V.GRUPO_ARTICULOS IN( SELECT 
																                             GRUPO_ARTICULOS 
																						    FROM T_MER_PROVEEDOR_MES_DET_GRUPOS
																						    WHERE ID_DET=D.ID
																						   )					   
							WHERE D.ID_ENC=".$_POST["id"]."   ";
	
						$sql.=" AND Z.ZONA_VENTAS='222001' ";
					
						$sql.=" GROUP BY
								Z.ZONA_DESCRIPCION,
								Z.ZONA_VENTAS
								ORDER BY
								Z.ZONA_DESCRIPCION 
	
						";
    //echo  $sql;
    $Query= GenerarArray($sql,"");
    echo json_encode($Query);
	mssql_close(); 
   break;

   case "l_cabecera":
           $sql_arr="SELECT DISTINCT
						D.NOMBRE_GRUPO
					 FROM T_MER_PROVEEDOR_MES_DET D
					 WHERE  ID_ENC=".$_POST["id"]." ";	
		  $res_arr= mssql_query($sql_arr);
		  $datos=array();
		  while($row = mssql_fetch_assoc($res_arr)){
	                   $datos[] = array(   
									'grupo'  =>trim(utf8_decode($row['NOMBRE_GRUPO'])) 
								 );
			}
	    echo json_encode($datos);
	    mssql_close();
   break;
   case "ventas_zonas":
         if($_POST["org"] == 2000){
            if($_POST["oficina_ventas"]==2100){
				$id = 238;
			}else{
			    $id = 239;
			}
		    $sql="SELECT
					P.ZONA,
					P.NOMBRE_GRUPO,
					P.MONTO,
					VENTA=ISNULL((
							SELECT
							SUM(V.P_NETO)
							FROM V_FACTURACION V
							WHERE
							MONTH(V.FECHA_FIN)          = ".(int)date("m")."
							AND   YEAR(V.FECHA_FIN)     = ".(int)date("Y")."
				
							AND   V.ORGANIZACION_VENTAS = ".$_POST["org"]."
							AND   V.ZONA_VENTAS         = Z.ZONA_VENTAS
							AND   V.GRUPO_ARTICULOS IN(SELECT
								                         GRUPO_ARTICULOS
													   FROM T_MER_PROVEEDOR_MES_DET_GRUPOS 
														 WHERE ID_DET = P.ID
							)),0),
					VENTA_TOTAL=ISNULL((
							SELECT
							SUM(V.P_NETO)
							FROM V_FACTURACION V
							WHERE
                                  CAST(V.FECHA_FIN AS DATE )>=CAST('2020-03-01' AS DATE)
							AND   V.ORGANIZACION_VENTAS = ".$_POST["org"]."
							AND   V.ZONA_VENTAS         = Z.ZONA_VENTAS
							AND   V.GRUPO_ARTICULOS IN(SELECT
													    GRUPO_ARTICULOS
													   FROM T_MER_PROVEEDOR_MES_DET_GRUPOS 
													   WHERE ID_DET = P.ID
							)
					),0)
					--,VENTA_TOTAL=ISNULL(SUM(V.P_NETO),0)

					FROM 
					T_MER_PROVEEDOR_MES_DET P
					INNER JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS= P.ZONA
					LEFT  JOIN V_FACTURACION V ON  V.ZONA_VENTAS =Z.ZONA_VENTAS
					                                AND   CAST(V.FECHA_FIN AS DATE )>=CAST('2020-03-01' AS DATE)
													AND   V.ORGANIZACION_VENTAS=".$_POST["org"]."
													
													AND   V.GRUPO_ARTICULOS IN(
														  SELECT
														  GRUPO_ARTICULOS
														  FROM T_MER_PROVEEDOR_MES_DET_GRUPOS 
														  WHERE ID_DET=P.ID
													)
					WHERE 
					P.ID_ENC=".$id."  ";
					
					if($_POST["zona"]!="0"){
						  $sql.=" AND Z.ZONA_VENTAS IN(".separa_in($_POST["zona"]).") ";
					}
				
				$sql.="	
				    GROUP BY
					P.NOMBRE_GRUPO,
					P.MONTO,
					P.ID,
					Z.ZONA_VENTAS,
					P.ZONA";
		 }else{
		    if($_POST["oficina_ventas"]==1100){
				$id = 409;
			}else{
			    $id = 410;
			}
			 $sql="SELECT
					P.ZONA,
					P.NOMBRE_GRUPO,
					ROUND((P.MONTO/6),0) AS MONTO,
					VENTA=ISNULL((
							SELECT
							SUM(V.P_NETO)
							FROM V_FACTURACION V
							WHERE
							MONTH(V.FECHA_FIN)          = ".(int)date("m")."
							AND   YEAR(V.FECHA_FIN)     = ".(int)date("Y")."
				
							AND   V.ORGANIZACION_VENTAS = ".$_POST["org"]."
							AND   V.ZONA_VENTAS         = Z.ZONA_VENTAS
							AND   V.GRUPO_ARTICULOS IN(SELECT
								                         GRUPO_ARTICULOS
													   FROM T_MER_PROVEEDOR_MES_DET_GRUPOS 
														 WHERE ID_DET = P.ID
							)),0),
					VENTA_TOTAL=ISNULL((
							SELECT
							SUM(V.P_NETO)
							FROM V_FACTURACION V
							WHERE
                                  CAST(V.FECHA_FIN AS DATE )>=CAST('2021-07-01' AS DATE)
							AND   V.ORGANIZACION_VENTAS = ".$_POST["org"]."
							AND   V.ZONA_VENTAS         = Z.ZONA_VENTAS
							AND   V.GRUPO_ARTICULOS IN(SELECT
													    GRUPO_ARTICULOS
													   FROM T_MER_PROVEEDOR_MES_DET_GRUPOS 
													   WHERE ID_DET = P.ID
							)
					),0)
					--,VENTA_TOTAL=ISNULL(SUM(V.P_NETO),0)

					FROM 
					T_MER_PROVEEDOR_MES_DET P
					INNER JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS= P.ZONA
					LEFT  JOIN V_FACTURACION V ON  V.ZONA_VENTAS =Z.ZONA_VENTAS
					                                AND   CAST(V.FECHA_FIN AS DATE )>=CAST('2021-07-01' AS DATE)
													AND   V.ORGANIZACION_VENTAS=".$_POST["org"]."
													
													AND   V.GRUPO_ARTICULOS IN(
														  SELECT
														  GRUPO_ARTICULOS
														  FROM T_MER_PROVEEDOR_MES_DET_GRUPOS 
														  WHERE ID_DET=P.ID
													)
					WHERE 
					P.ID_ENC=".$id."  ";
					
					if($_POST["zona"]!="0"){
						  $sql.=" AND Z.ZONA_VENTAS IN(".separa_in($_POST["zona"]).") ";
					}
				
				$sql.="	
				    GROUP BY

					P.NOMBRE_GRUPO,
					P.MONTO,
					P.ID,
					Z.ZONA_VENTAS,
					P.ZONA";
		 }
            
		//echo $sql;
	$Query= GenerarArray($sql,"");
    echo json_encode($Query);
	mssql_close();  
   break;
   
   case "seg_general":
   
   
      	$fecha_ini="";
		$fecha_fin="";
		if(!empty($_POST["fecha_ini"])){
			$fecha_ini=$_POST["fecha_ini"];
		}
		if(!empty($_POST["fecha_fin"])){
			$fecha_fin=$_POST["fecha_fin"];
		}	
      $sql="SELECT
					C.OFICINA_VENTAS,
					C.LABORATORIO,
					C.CUOTA_MENSUAL,
					C.CUOTA_GENERAL,
					VENTA_TOTAL=ISNULL((
					             SELECT
								 SUM(V.P_NETO) 
								 FROM V_FACTURACION V
								 WHERE
								       V.OFICINA_VENTAS     =".$_POST["oficina_ventas"]."
								 AND   V.ORGANIZACION_VENTAS=".$_POST["org"]." 
								 AND   (V.FECHA_FIN BETWEEN CAST('2020-03-01' AS DATE) 
								 AND   CAST('2020-".date("m")."-".date("d")."' AS DATE))
								 AND   V.GRUPO_ARTICULOS IN(
															 SELECT 
															 G.GRUPO_ARTICULOS
															 FROM T_MER_CUOTAS_CONVENCION_GRUPOS G
															 WHERE G.ID_ENC=C.ID
															)
					),0),
					VENTA =ISNULL((SELECT 
							SUM(V.P_NETO) 
							FROM V_FACTURACION V
							WHERE 
							      V.OFICINA_VENTAS     =".$_POST["oficina_ventas"]."
							  AND V.ORGANIZACION_VENTAS=".$_POST["org"]." ";
							  
		if($fecha_ini!="" && $fecha_fin!=""){
			 $sql.=" AND V.FECHA_FIN BETWEEN CAST('".$fecha_ini."' AS DATE) AND CAST('".$fecha_fin."' AS DATE)  ";
		}else{
			 $sql.=" AND   MONTH(V.FECHA_FIN)=".(int)date("m")." AND   YEAR(V.FECHA_FIN) =".(int)date("Y")."";
			}					  
							  
	$sql.="			 AND V.GRUPO_ARTICULOS IN(
												 SELECT 
													G.GRUPO_ARTICULOS
												 FROM T_MER_CUOTAS_CONVENCION_GRUPOS G
												 WHERE G.ID_ENC=C.ID
											)
						
					),0)
					
					FROM 
					T_MER_CUOTAS_CONVENCION C 
					WHERE C.OFICINA_VENTAS=".$_POST["oficina_ventas"]."
					GROUP BY
					C.OFICINA_VENTAS,
					C.LABORATORIO,
					C.CUOTA_MENSUAL,
					C.CUOTA_GENERAL,
					C.ID";
	//echo $sql;
	$Query= GenerarArray($sql,"");
    echo json_encode($Query);
	mssql_close();  
   break;
   
   case "load_zona":

		   if(!empty($_POST["rol"])){
			  if($_POST["rol"]==12 ){
				   $sql="select  DISTINCT zona_ventas  from t_terceros_organizacion  where codigo_televendedor='".trim($_POST["codigo"])."'";
			  }
			  if($_POST["rol"]==14 ){
				   $sql="select  DISTINCT zona_ventas  from t_terceros_organizacion  where codigo_vendedor='".trim($_POST["codigo"])."' ";
			  }
		   }else{
          $sql="select  DISTINCT zona_ventas  from t_terceros_organizacion  where codigo_vendedor='".trim($_POST["codigo"])."'  or codigo_televendedor='".trim($_POST["codigo"])."'";
		   }
		  
		  //echo  $sql;
		  $Query= GenerarArray($sql,"");
		  //print_r($Query);
		   echo json_encode($Query);
		  mssql_close(); 

   break;
   case "edit_monto":
                    $id     =$_POST["id_det"];
					$monto  =$_POST["monto"];
					//
					$update ="UPDATE T_MER_PROVEEDOR_MES_DET SET MONTO=".$monto."  WHERE ID=".$id;
					//echo $update;
					$query= mssql_query($update);
					//
					if($query){
						echo 1;
					}else{
						echo 0;
					}
	mssql_close();				
   break;
   case "cuotas_zona_ls":
             $id=$_POST["id"];
			 //
			 
             $sql="SELECT
						DISTINCT
						D.ID AS ID_DETALLE,
						D.MONTO,
						D.ZONA,
						D.GRUPO_ARTICULOS,
						D.NOMBRE_GRUPO,
						Z.ZONA_DESCRIPCION 
						FROM T_MER_PROVEEDOR_MES P
						INNER JOIN  T_MER_PROVEEDOR_MES_DET D  ON P.ID=D.ID_ENC
						INNER JOIN T_ZONAS_VENTAS          Z   ON Z.ZONA_VENTAS=D.ZONA
						WHERE P.ID=".$id." ";
			$query  = mssql_query($sql);
			$datos  = array();
			 while($row = mssql_fetch_array($query)){
				 // 
			    $datos[]=array(
								 'id_det'     =>$row["ID_DETALLE"],
								 'monto'      =>$row["MONTO"],
								 'zona'       =>$row["ZONA"],
								 'grupos'     =>$row["GRUPO_ARTICULOS"],
								 'laboratorio'=>$row["NOMBRE_GRUPO"],
								 'descripcion_zona'=>utf8_encode($row["ZONA_DESCRIPCION"])
				              );
			 }
			echo json_encode($datos);
    mssql_close(); 	
   break;
   case "cambio_zona":
        $id_enc=$_POST["id_enc"];
		$zona  =$_POST["zona"]; 
		//
		
   break;
   
   case "delete_zona":
                    $id     =$_POST["id_det"];
					//
					$delete ="DELETE FROM  T_MER_PROVEEDOR_MES_DET  WHERE ID=".$id;
					//echo $update;
					$query= mssql_query($delete);
					//
					if($query){
						echo 1;
					}else{
						echo 0;
					}
	mssql_close();   
   break;
   case "buscar_zona":
                       $zona   = $_POST["zona"];
					   $sql    = "SELECT * FROM T_ZONAS_VENTAS WHERE ZONA_VENTAS='".$zona."'";
					   $query  = mssql_query($sql);
					   $datos  = array();
					   while($row = mssql_fetch_array($query)){
						  $datos[]=array(
						                 'zona'=>utf8_encode($row["ZONA_DESCRIPCION"])
						  );	 
					   }
					   echo json_encode($datos);
    mssql_close(); 	
   break;
   case "AddZona": 
			    $zona  =$_POST["zona"];
				$monto =$_POST["monto"];	
				$grupos=$_POST["grupos"];
				$id    =$_POST["id"];
				$oficina =$_POST["oficina"];
				
				
   break;
   case "ranking":
		
   $oficina=$_POST["oficina"];
   $idUser=$_POST["id"];

	if($oficina==''){
		$oficina=$_SESSION["ses_OfcVentas"];
	}
		

		
  $sql="  SELECT
			 DISTINCT
			 P.ID,p.NOMBRE_EVENTO
			 FROM T_MER_PROVEEDOR_MES P
			 INNER JOIN T_USUARIOS U ON P.USUARIO_CREACION   =U.ID
			 INNER JOIN T_MER_PROVEEDOR_MES_DET D ON D.ID_ENC=P.ID
			 WHERE  
			  MONTH(P.FECHA_INICIAL)=MONTH(GETDATE()) AND 
			  YEAR(P.FECHA_INICIAL) =YEAR(GETDATE())  AND
			  P.ORGANIZACION = '2000' AND P.OFICINA_VENTAS='".$oficina."'
			"; 
		$query  = mssql_query($sql);
		$datos  = array();
		$id =0;
		$titulo='';
		$ano=(int)date("Y");
		$mes=(int)date("m");
		$org=$_SESSION["ses_NumOrg"];
		
		while($row = mssql_fetch_array($query)){ 
			$id=$row["ID"];
			$titulo=$row["NOMBRE_EVENTO"];
		}
		

		if($id==0){
			echo '';
			return;
		}
	    //echo  $id.'  -  ano='.$ano .'  - mes='.$mes.'  -  org='.$org.'  idUser='.$idUser;
		//return;
		$sp = mssql_init('P_PLANES_CRECIMIENTO_S');
			   mssql_bind($sp, '@ID' ,$id,  SQLINT4 ,false,false);
			   mssql_bind($sp, '@ANO',$ano, SQLINT4    ,false,false);
			   mssql_bind($sp, '@MES',$mes, SQLINT4 ,false,false);
			   mssql_bind($sp, '@ORG',$org, SQLVARCHAR    ,false,false);
			   mssql_bind($sp, '@ID_USUARIO',$idUser, SQLINT4    ,false,false);
		$r   = mssql_execute($sp);
		
	$detalle=array();
	$encabezados=array();
		
	while ($row = mssql_fetch_assoc($r)) {		
		$encabezados=array_keys($row);
		$detalle[]=$row;			
	}
		
	switch($oficina){
		case "2100":$color='info';break;
		case "2200":$color='danger';break;
		case "2300":$color='warning';break;
		case "2400":$color='primary';break;
	}
	

	$tabla = '
	<div class="alert alert-'.$color.'" style="text-align:center;margin:3px">'.$titulo.'</div>
	<table rules="" border="1" class="table">'.'<thead>'.'<tr>';

	for($j=0; $j <= count($encabezados)-1; $j++){		
	  $tabla.= '<th>'.$encabezados[$j].'</th>';		
	}

	$tabla.= '</tr>'.'</thead>'.'<tbody>';
    $control = 4;
	foreach($detalle as $key){		
		$tabla.='<tr>';
		for($x=0;$x<count($encabezados);$x++){
			if($x >= 2){
				$dato = number_format($key[$encabezados[$x]]);
		    }else{
			   $dato = $key[$encabezados[$x]];
		    }
			$clase = '';
		    $icon  = '';
		    if($x == $control){
				 if($key[$encabezados[$x]] >= 100){
				   $clase = 'class = "bg-success text-white"';
				   $icon  = '<i class="fa-solid fa-arrow-up"></i>';
				 }else{
				   $clase = 'class = "bg-danger text-white"';
				   $icon  = '<i class="fa-solid fa-arrow-down"></i>';
				 }
			   $control = $control+3;
		    }
			$tabla.= '<td '.$clase.'>'.$icon.' '.$dato.'</td>';
		}
		$control = 4;
		$tabla.='</tr>';		
	}

	$tabla.="</table>";
    echo $tabla;
  break;
}

?>