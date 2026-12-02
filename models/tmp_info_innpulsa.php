<?php
include('funciones.php');
session_start();
conectar();

$fecha_ini='01-06-2019';
$fecha_fin='27-06-2019';


 $sql="SELECT
						Z.ZONA_DESCRIPCION,
						Z.ZONA_VENTAS ";
						
					   $sql_arr="SELECT DISTINCT
								D.GRUPO_ARTICULOS,
								D.NOMBRE_GRUPO
								FROM T_MER_PROVEEDOR_MES_DET D
								where ID_ENC=158 ";	
					  $res_arr= mssql_query($sql_arr);
					   while($r = mssql_fetch_assoc($res_arr)){
						  $sql.=", ISNULL(SUM(CASE WHEN V.GRUPO_ARTICULOS IN(".separa_in($r["GRUPO_ARTICULOS"]).")  THEN
													V.P_NETO
													ELSE 0 END),0) AS '".$r["NOMBRE_GRUPO"]."' "; 

						  $sql.=" , MONTO_".$r["NOMBRE_GRUPO"]."=ISNULL((SELECT SUM(MONTO)  
						                                          FROM T_MER_PROVEEDOR_MES_DET M
								                               WHERE ZONA=Z.ZONA_VENTAS AND (".separar_like($r["GRUPO_ARTICULOS"],'M.GRUPO_ARTICULOS').")  AND ID_ENC=158),0)";
					   }
						
					
						
				   $sql.="  FROM T_MER_PROVEEDOR_MES_DET D 
							INNER JOIN T_ZONAS_VENTAS      Z  ON Z.ZONA_VENTAS=d.ZONA 
							LEFT  JOIN V_FACTURACION       V  ON
																    V.ORGANIZACION_VENTAS=2000
																AND V.ZONA_VENTAS =Z.ZONA_VENTAS
																AND V.GRUPO_ARTICULOS IN( SELECT 
																                             GRUPO_ARTICULOS 
																						    FROM T_MER_PROVEEDOR_MES_DET_GRUPOS
																						    WHERE ID_DET=D.ID
																						   )  ";
				if($fecha_ini!="" && $fecha_fin!=""){
					$sql.=" AND V.FECHA_FIN BETWEEN CAST('".$fecha_ini."' AS DATE) AND CAST('".$fecha_fin."' AS DATE)  ";
				}else{
					$sql.=" AND   MONTH(V.FECHA_FIN)=".((int)date("m"))." AND   YEAR(V.FECHA_FIN) =".(int)date("Y")."";
				}
				$sql.=" WHERE D.ID_ENC=158";
				
					
					
						$sql.=" GROUP BY
					            Z.ZONA_DESCRIPCION,
								Z.ZONA_VENTAS
						";
    echo $sql;
?>