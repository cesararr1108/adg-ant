<?php
 $con    =$_GET["con"];
 $prefijo=$_GET["pre"];
 $org    =$_GET["org"];
 $id_dpto=$_GET["dpto"];
 $ofc    =$_GET["ofc"];
 $nit =$_GET["nit"];
 $cod_sap=$_GET["cod"];
 
 
 if(!empty($org)){
	 
 if(!empty($con )){
	 
	 if(!empty($prefijo)){
		 
		 if (($fichero = fopen("usuarios.csv", "r")) !== FALSE) {
			 
              while (($datos = fgetcsv($fichero, 1000)) !== FALSE) {
				  
				   if(trim($datos[0])!=""){
					   // Procesar los datos.
						// En $datos[0] está el valor del primer campo,
						// en $datos[1] está el valor del segundo campo, etc...
						$user=strtoupper(trim($prefijo)).$con;
						
						$pass=md5($datos[0]);  // cedula de la persona
						$nombres = preg_replace ('/[ ]+/', ' ', $datos[1]);
						$nombres =explode(" ",$nombres);
						//echo count($nombres)."<br>";
						$pnombres ='';
						$snombres ='';
						$papellido='';
						$sapellido='';
						if(count($nombres)<=4){
							
							if(count($nombres)>3){
								$pnombres=$nombres[2];
								$snombres='';
								$papellido=$nombres[0];
								$sapellido=$nombres[1];
							}else{
								$pnombres=$nombres[2];
								$snombres=$nombres[3];
								$papellido=$nombres[0];
								$sapellido=$nombres[1];	
							}
							 $sql=" INSERT INTO
											 T_USUARIOS
											  (
												LOGIN,
												NOMBRES,
												APELLIDOS,
												CLAVE,
												EMAIL,
												ID_DPTO,
												FECHA_CREACION,
												CODIGO_SAP,
												ESTADO,
												ROLES_ID,
												ORGANIZACION_VENTA,
												IDENTIFICACION,
												IDENTIFICACION_PROVEEDOR,
												USUARIOS_ID,
												OFICINA_VENTAS
											  )
											  VALUES (
											
												'".trim($user)."',
												'".trim(utf8_decode($pnombres.' '.$snombres))."',
												'".trim(utf8_decode($papellido.' '.$sapellido))."',
												'".trim($pass)."',
												'".trim($datos[2])."',
												'".$id_dpto."',
												GETDATE(),
												'".trim($cod_sap)."',
												'A',
												11,
												'".trim($org)."',
												".trim($datos[0]).",
												'".trim($nit) ."',
												1,
												'".$ofc."' 
											  );";
							 $con++; 
							 echo $sql."</br>";
						}else{
						       'no pasaron ='. $datos[0].'   '.$datos[1].'   '.$datos[2]."</br>";	
						}
					
					   
				   }
			  }
			  
		 }else{
			   echo "no se ha encontrado el archivo csv , usuarios.csv n\ recuerde que el archivo debe llamarse csv y debe ir separado por comas(',')"; 
		 }
	 }else{
		  echo "indique un prefijo"; 
	 }
 }else{
	 echo "indique un conecutivo"; 
 }
 }else{
	 echo "Indique una organizacion"; 
 }

		
		$sql=" INSERT INTO
						 T_USUARIOS
						  (
							LOGIN,
							NOMBRES,
							APELLIDOS,
							CLAVE,
							EMAIL,
							ID_DPTO,
							FECHA_CREACION,
							CODIGO_SAP,
							ESTADO,
							ROLES_ID,
							ORGANIZACION_VENTA,
							IDENTIFICACION,
							IDENTIFICACION_PROVEEDOR,
							USUARIOS_ID,
							OFICINA_VENTAS
						  )
						  VALUES (
						
							@LOGIN,
							@NOMBRES,
							@APELLIDOS,
							@CLAVE,
							@EMAIL,
							@ID_DPTO,
							GETDATE(),--@FECHA_CREACION,
							@CODIGO_SAP,
							@ESTADO,
							@ROLES_ID,
							@ORGANIZACION_VENTA,
							@IDENTIFICACION,
							@IDENTIFICACION_PROVEEDOR,
							@USUARIOS_ID,
							@OFICINA_VENTAS
						  )";
			

?>