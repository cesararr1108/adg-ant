
<?php

session_start();
include('funciones.php');
conectar();


	date_default_timezone_set('America/Bogota');
	
	if(ISSET($_POST['save'])){
		$file_name = $_FILES['video']['name'];
		$file_temp = $_FILES['video']['tmp_name'];
		$file_size = $_FILES['video']['size'];
		
		if($file_size < 50000000){
			$file = explode('.', $file_name);
			$end = end($file);
			$allowed_ext = array('avi', 'flv', 'wmv', 'mov', 'mp4');
			if(in_array($end, $allowed_ext)){
				$name = date("Ymd").time();
				$location = '../views/videosCap/'.$name.".".$end;
				if(move_uploaded_file($file_temp, $location)){
					$sql    = "INSERT INTO T_VIDEOS_CAP(nombre_video,location) VALUES ($name,'$location')";
					
					$query  = mssql_query($sql);
					
					
						if ($query){

						$respuesta[]=array(
							
							'error'=>false,
							'mensaje'=>'Registro guardado'
						);
					}else {

						$respuesta[]=array(
							'error'=>true,
							'mensaje'=>'Error al guardar'
						);
					}
					
				
					
					echo "<script>alert('Video Uploaded')</script>";
					echo "<script>window.location = '../views/videosCapacitaciones.php'</script>";
				}
			}else{
				echo "<script>alert('Wrong video format')</script>";
				echo "<script>window.location = '../views/videosCapacitaciones.php'</script>";
			}
		}else{
			echo "<script>alert('File too large to upload')</script>";
			echo "<script>window.location = '../views/videosCapacitaciones.php'</script>";
		}
	}

?>

