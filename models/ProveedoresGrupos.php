<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
		
	case "list_prov":
		$proveedores =GenerarArray("
				select distinct
				t.codigo_sap,
				t.nit,
				t.nombres,
				t.razon_comercial,
				registrado=isnull((
					select top 1
					 codigo_sap
					from t_proveedores_grupos
					where codigo_Sap=t.codigo_sap
				),0),
				nombre_lap=isnull((
					select top 1 
					 nombre
					from t_proveedores_grupos
					where codigo_Sap=t.codigo_sap
				),0)
		
				from t_terceros t
				where perfil_tributario ='PJ' and tipo_tercero='Z006'
				order by 
				nombres ",'');
		echo  json_encode($proveedores);
	break;
	case "list_grupos":
		
		$codigo_sap =$_POST["codigo_sap"];
		
		$grupos =GenerarArray("
				select 
				grupo_articulo,
				descripcion2
				from T_GRUPOS_ARTICULOS
				where GRUPO_ARTICULO  NOT IN(
					SELECT GRUPO_ARTICULOS  FROM T_PROVEEDORES_GRUPOS WHERE CODIGO_SAP='$codigo_sap'
				)
				order by 
				descripcion2 ",'');
		echo  json_encode($grupos);
	break;
	case "I":
		
		$grupo 		=$_POST["grupo"];
		$codigo_sap	=$_POST["codigo_sap"];
		$usuario    =$_SESSION["ses_Login"];
		$nombre		=$_POST["nombre"];
		if(count($grupo)>0){
			
			foreach($grupo as $g){
				$insert =mssql_query(" INSERT INTO T_PROVEEDORES_GRUPOS(CODIGO_SAP,GRUPO_ARTICULOS,NOMBRE,USUARIO) VALUES('$codigo_sap','$g','$nombre','$usuario')");
			}
				
		}

		if($insert){
			echo  json_encode(array(
				'ok'=>true
			));
		}else{
			echo  json_encode(array(
				'ok'=>false
			));
		}
		
	break;
	case "list-asociados":
		$asociados=GenerarArray("
			select distinct 
			 a.codigo_sap,
			 t.nombres,
             a.usuario,
             grupos=/*(
					SELECT '&'+STUFF((SELECT '&' + g.GRUPO_ARTICULO+'-'+g.DESCRIPCION2
					FROM T_PROVEEDORES_GRUPOS x 
                    inner join T_GRUPOS_ARTICULOS g on g.GRUPO_ARTICULO=x.GRUPO_ARTICULOS 
					WHERE x.CODIGO_SAP=a.CODIGO_SAP
					FOR XML PATH('')), 1, 2, '') AS grupos
				  )*/''
			from T_PROVEEDORES_GRUPOS a 
			inner join t_terceros 			t on t.codigo_sap 		= a.codigo_sap 
		",'');
	
		$datos=array();
		
		 foreach($asociados as $g){
			 $grupos =GenerarArray("SELECT 
			 						 g.GRUPO_ARTICULO+' '+g.DESCRIPCION2 AS grupos
			 						FROM T_PROVEEDORES_GRUPOS P 
									LEFT JOIN T_GRUPOS_ARTICULOS G ON G.GRUPO_ARTICULO=P.GRUPO_ARTICULOS
			 						WHERE CODIGO_SAP='".$g["codigo_sap"]."' ",'');
			 $datos[]=array(
			 	'codigo_sap'	=>utf8_encode($g["codigo_sap"]),
				'nombres'		=>utf8_encode($g["nombres"]),
				'usuario'		=>utf8_encode($g["usuario"]),
				'grupos'		=>$grupos
			 );
		 }
		echo  json_encode($datos);
	break;
	case "D_GRUPO":
		$codigo_sap=$_POST["codigo_sap"];
		$grupo_articulo=$_POST["grupo_articulo"];
		$sql=mssql_query("DELETE FROM T_PROVEEDORES_GRUPOS WHERE GRUPO_ARTICULOS='$grupo_articulo' AND CODIGO_SAP='$codigo_sap' ");
		
		if($sql){
			echo json_encode(array(
				'ok'=>true
			));
		}else{
			echo json_encode(array(
				'ok'=>false
			));	
		}
	break;
	case "V_PROV":
		$codigo_sap=$_POST["codigo_sap"];

		$sql =GenerarArray("SELECT TOP 1  NOMBRE FROM T_PROVEEDORES_GRUPOS WHERE CODIGO_SAP='$codigo_sap'",'');

		if(count($sql)>0){
			echo json_encode(array(
				'ok'=>true,
				'nombre'=>$sql[0]["NOMBRE"]
			)); 
		}else{
			echo json_encode(array(
				'ok'=>false,
				'nombre'=>''
			));
		}
	break;
}