	<?php
	session_start();
	require('funciones.php');
	conectar();


	switch($_POST["op"]){


		case "I":
					$titulo	=$_POST["titulo"];
					$id_user=$_SESSION["ses_Id"];

					$insert =mssql_query(" insert into t_conceptos_rechazo_pedidos(titulo,fecha_creacion,id_usuario) 
							   values(
								'".$titulo."',
								getdate(),
								".$id_user."
							   )");

					$respuesta=array();

					if($insert){

						$respuesta[]=array(
							'error'		=>false,
							'mensaje'	=>'Se guardo correcamente el registro!'
						);

					}else{
						$respuesta[]=array(
							'error'		=>true,
							'mensaje'	=>'Error al guardar'
						);	
					}

			echo json_encode($respuesta);
		break;
		case "S":
				$dato=$_POST["dato"];

				$sql="
						select 
						*
						from t_conceptos_rechazo_pedidos";
			  if($dato!=''){
				  $sql.=" where titulo like('%".$dato."%')";
			  }

			  $sql.=" order by titulo ";

			  $query=mssql_query($sql);
			  $datos=array();

			  while($r=mssql_fetch_array($query)){

				  $datos[]=array(
					'id'		=>$r["ID"],
					'titulo'	=>$r["TITULO"],
				  );

			  }

			  echo  json_encode($datos);
		break;
		case "D":
				$id=$_POST["id"];
			
				$delete =mssql_query("DELETE FROM t_conceptos_rechazo_pedidos WHERE ID=".$id);

				if($delete){
					echo "1";
				}else{
					echo "0";
				}
				
		break;
	}

	?>