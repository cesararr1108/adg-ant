<?php
session_start();
include('funciones.php'); 
conectar();

switch($_POST['op']){
		
	case "UploadSuport":
		
		$mensaje='';

		try{
				$id=$_POST["id"];
			
				if(!empty($_FILES['archivo']['name'])){

					$upload_folder  =dirname(__DIR__).'/resources/SuportPlanDesarrollo';

					$nombre_archivo = $_FILES['archivo']['name'];

					$tamano_archivo = $_FILES['archivo']['size'];

					$tmp_archivo    = $_FILES['archivo']['tmp_name'];

					$archivador     = $upload_folder . '/' . $nombre_archivo;


					if (move_uploaded_file($tmp_archivo, $archivador)) {

						$mensaje.='<li>El archivo se cargo correctamente</li>';
						$ok=true;
						
						$update=mssql_query(" UPDATE T_HUM_PLANES_DESARROLLOS_IND SET EVIDENCIA='".$_FILES['archivo']['name']."' WHERE ID=".$id);
						
					}else{
						$mensaje.='<li>Error al cargar el archivo</li>';
						$ok=false;
					}

				}else{
					$mensaje.='<li>No existe archivo cargado</li>';
					$ok=false;
				}
			
			
		}catch(Exception $e ){
			
			$mensaje.='<li>'. $e->getMessage().'</li>';
			$ok=false;
		}
		
		$respuesta=array(
			'ok'=>$ok,
			'message'=>$mensaje,
			'nombre_archivo'=> $_FILES['archivo']['name']
		);
		
		echo json_encode($respuesta);
		
	break;
	case "list_evaluados":
		
		$datos=array();
		$oficina_ventas=$_POST["oficina"];
		$fecha_ini =$_POST["fecha_ini"];
		$fecha_fin =$_POST["fecha_fin"];
		$rol_est		=$_POST["rol"];
		$cargo  	=$_POST["cargo"];
		
		$fecha_ini =explode("-",$fecha_ini);
		$fecha_fin =explode("-",$fecha_fin);
	
		$fecha_ini=$fecha_ini[1]."-".$fecha_ini[0]."-".$fecha_ini[2];
		$fecha_fin=$fecha_fin[1]."-".$fecha_fin[0]."-".$fecha_fin[2];
		
	
		
		if(!empty($_SESSION["ses_Id"])){
			
			$id = $_SESSION["ses_Id"];
			$rol= $_SESSION["ses_RolesId"];
			
			if($rol==1){
				$sql="SELECT 
					  U.ID,
					  U.NOMBRES,
					  U.APELLIDOS
				  FROM T_USUARIOS U
				  INNER JOIN T_HUM_ROLES_EST_USUARIOS R ON R.ID_USUARIO =U.ID
				  INNER JOIN T_HUM_CARGOS_USUARIOS    C ON C.ID_USUARIO=U.ID
				  WHERE U.ID IN(
								SELECT DISTINCT 
								  D.ID_EVALUADO
								FROM T_HUM_ENCUESTA_DET D
								INNER JOIN T_HUM_ENCUESTA_ENC E ON E.ID=D.ID_ENCUESTA
								WHERE  (CAST(E.P_FECHA_INICIAL AS DATE)>=CAST('".$fecha_ini."' AS DATE) 
										AND CAST(E.P_FECHA_FINAL AS DATE)<=CAST('".$fecha_fin."' AS DATE))
							)
							AND U.OFICINA_VENTAS='".$oficina_ventas."'
							";
				if($rol_est!='0'){
					$sql.=" AND R.ID_ROL=".$rol_est ;
				}
				if($cargo!='0'){
					$sql.=" AND C.ID_CARGO=".$cargo;
				}
				
			 
			}else{
			 $sql="SELECT 
					U.ID,
					U.NOMBRES,
					U.APELLIDOS
				  FROM T_USUARIOS U
				
				  WHERE U.ID IN(
								SELECT DISTINCT 
								  D.ID_EVALUADO
								FROM T_HUM_ENCUESTA_DET D
								INNER JOIN T_HUM_ENCUESTA_ENC E ON E.ID=D.ID_ENCUESTA
								WHERE D.USUARIO_ID=".$_SESSION["ses_Id"]." 
								AND   D.ID_TIPO_EVALUADOR=1
								AND   (CAST(E.P_FECHA_INICIAL AS DATE)>=CAST('".$fecha_ini."' AS DATE) 
										AND CAST(E.P_FECHA_FINAL AS DATE)<=CAST('".$fecha_fin."' AS DATE))
						) OR U.ID =".$_SESSION["ses_Id"];	
			}

		
			$exe=mssql_query($sql);
			
			
			/*
			if($rol==8 || $rol==1){
				
			   $sql=mssql_query("
								SELECT 
								*
								FROM T_USUARIOS 
								WHERE ID IN(
											  SELECT DISTINCT 
											  D.ID_EVALUADO
											  FROM T_HUM_ENCUESTA_DET D
											  WHERE D.ID_TIPO_EVALUADOR=0
											  --AND USUARIO_ID<>".$id."
											) ");
				
			}else{
				
				$sql=mssql_query("
								SELECT 
								*
								FROM T_USUARIOS 
								WHERE ID IN(
											  SELECT DISTINCT 
											  D.ID_EVALUADO
											  FROM T_HUM_ENCUESTA_DET D
											  WHERE D.USUARIO_ID=".$_SESSION["ses_Id"]." AND
											  D.ID_TIPO_EVALUADOR=1
											) ");
			}*/

			
			while($r=mssql_fetch_array($exe)){
			   
				$datos[]=array(
				
					'id'=>$r["ID"],
					'usuario'=>utf8_encode($r["NOMBRES"]).' '.utf8_encode($r["APELLIDOS"])
				);
			}
			
			echo json_encode(array(
				'error'=>false,
				'msj'=>'Ok',
				'data'=>$datos
			));
			
		}else{
			echo json_encode(array('error'=>true,'msj'=>'No se inicio sesión','data'=>null));
		}
		
	break;
	case "seg_pla_desarrollo":
		
		//print_r($_POST);
		//return;
		//
		if(!empty($_SESSION["ses_Id"])){
			
			$id	 = $_POST["id"];
			$rol = $_SESSION["ses_RolesId"];
			$top = 100;
			$ch  = curl_init();
			$fecha_ini=$_POST["fecha_ini"];
			$fecha_fin=$_POST["fecha_fin"];
			/*curl_setopt($ch, CURLOPT_URL, "https://api.multidrogas.com/adg/encuesta/pendientes/".$id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch,CURLOPT_CUSTOMREQUEST );*/
			
			try{
			
				curl_setopt_array($ch, array(
							CURLOPT_URL => "https://api.multidrogas.com/adg/plandesarrollo/seguimientos/".$id."/".$rol."/".$fecha_ini."/".$fecha_fin, //url a la que se conecta
							CURLOPT_RETURNTRANSFER => true, //devuelve el resultado como una cadena del tipo curl_exec
							CURLOPT_ENCODING => "", // permite decodificar la respuesta y puede ser"identity", "deflate", y "gzip", si está vacío recibe todos los disponibles.
							CURLOPT_MAXREDIRS => 10, // Si usamos CURLOPT_FOLLOWLOCATION le dice el máximo de encabezados a seguir
							CURLOPT_SSL_VERIFYPEER=>false,
							CURLOPT_TIMEOUT => 30, // Tiempo máximo para ejecutar
							CURLOPT_CUSTOMREQUEST => "GET", // el tipo de petición, puede ser PUT, POST, GET o Delete 
				)); //curl_setopt_array configura las opciones para una transferencia cURL

				$res = curl_exec($ch);
				$err = curl_error($ch); // muestra errores en caso de existir

				if ($err) {
					echo "cURL Error #:" . ( $err) ; // mostramos el error
				} else {
					echo $res; // en caso de funcionar correctamente
				}

				curl_close($ch);

				
				
			}catch(Exception $e){
				echo "cURL Error #:" . ( $e) ; // mostramos el error
			}
			

			
		}else{
			echo http_response_code(500);
		}
		
	break;
}
?>