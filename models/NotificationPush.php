<?php
session_start();
require_once '../models/funciones.php';
conectar();	

switch($_POST["op"]){
		
	/* notifica a un vendedor o televendedor los pedidos de terceros de su zona */
	 case "n_pedidos_zonas":
		$respuesta=array();

		if(!isset($_POST["fecha"])){
		
			$respuesta[]=array(
					'error' =>true,
					'data'  =>[],
					'mensaje'=>'no se envio la fecha'
			);
			
			echo json_encode($respuesta);
			return;
			
		}
		
		if(empty($_SESSION["ses_Login"])){
					$respuesta[]=array(
					'error' =>true,
					'data'  =>[],
					'mensaje'=>'error de sesion'
			);
			
			echo json_encode($respuesta);
			return;	
		}
		
		if(($_SESSION["ses_Login"])!='CARROYO'){
			$respuesta[]=array(
					'error' =>false,
					'data'  =>[],
					'mensaje'=>'no se envio la fecha'
			);
			
			echo json_encode($respuesta);
			return;
		}
		
		
		$fecha=$_POST["fecha"];
		
		$sql="select top 1
				isnull(t.nombres,t.razon_comercial) as cliente,
				p.numero,
				p.fecha_pedido ,
				p.valor,
				isnull(a.numero,0) as visto,
				isnull(p.nota,'') as nota
			 from t_pedidos p WITH (NOLOCK) 
				inner join t_terceros 				t  on t.codigo_sap=p.codigo_sap 
				inner join t_terceros_organizacion 	o  on o.codigo_sap=t.codigo_sap and o.canal_distribucion='10'  
				left  join t_pedidos_zonas_alert 	a  on a.numero    =p.numero 
			  where a.numero is null 
			  and cast(p.fecha_pedido as datetime)>=cast('".$fecha."' as datetime) 
			  and p.usuario='".trim($_SESSION["ses_Login"])."' 
			  and o.zona_ventas in(
			  	select 
				  v.zona_ventas
				from t_usuarios_zonas z
				inner join t_zonas_ventas v on v.zona_ventas = z.zona_ventas
				inner join t_usuarios u on u.id=z.id_usuario
				where 
				  u.login = '".trim($_SESSION["ses_Login"])."'			  
			  )
			  
			  and datediff(hour,p.fecha_pedido,getdate())<24
			  and year(p.fecha_pedido)=year(getdate())
			  order by
			  p.fecha_pedido desc
			  ";

		 $query=mssql_query($sql);
		// print_r(mssql_fetch_assoc($query));
		 $datos=array();
		 
		 
		 if($query){
			 
			while($r=mssql_fetch_assoc($query)){
				
				$datos[]=array(
					'cliente'		=>utf8_encode($r['cliente']),
					'numero'		=>$r['numero'],
					'fecha_pedido'	=>$r['fecha_pedido'],
					'valor'			=>$r['valor'],
					'visto'			=>$r['visto'],
					'nota'   		=>utf8_encode($r['nota'])
				);
			}
			 
			if(count($datos)>0){
				
				$respuesta[]=array(
					'error' =>false,
					'data'  =>$datos,
					'mensaje'=>'listado de datos'
				);
			 
				
				echo json_encode($respuesta);
			}else{
					$respuesta[]=array(
						'error' =>false,
						'data'  =>$datos,
						'mensaje'=>'Sin resultados'
					);
				    echo json_encode($respuesta);
			}
			 
		 }else{
			 
					$respuesta[]=array(
						'error' =>true,
						'data'  =>$datos,
						'mensaje'=>'error al consultar el listado'
					);
				    echo json_encode($respuesta);
		
		 }
		
	 break;
		
	case "marcar_visto":

		$numero=$_POST["numero"];
		$respuesta=array();
		$usuario=$_SESSION["ses_Login"];
		
		$insert=mssql_query("insert into t_pedidos_zonas_alert(numero,usuario) values('".$numero."','".$usuario."');");
	     
		if($insert){
			echo json_encode(['error'=>false,'data'=>[],'mensaje'=>'Se inserto correctamente']);
		}else{
			
			 echo json_encode(['error'=>true,'data'=>[],'mensaje'=>'error al consultar el listado']);
		}
		
	break;
		
}


?>