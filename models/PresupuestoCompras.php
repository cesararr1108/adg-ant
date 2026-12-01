<?php
session_start();
require('funciones.php');
conectar();

function InventarioCostoCentro($centro,$anio){
	$sql="select  
				m.werks as Centro,
				sum((c.verpr * 100) * m.labst ) as CostoTotal
			from nsdm_v_mard m
			inner join bw_mbew_v c on c.mandt = m.mandt and c.matnr = m.matnr and c.bwkey = m.werks
			where 
				m.lfgja = '".$anio."' and  
				m.werks = '".$centro."' 
			group by
				m.werks";
	   $data=generarArrayHana($sql,1);
	return $data[0];
}

function ComprasIngresadasMes($centro,$anio,$mes,$org){
	$sql ="select 
			  (sum(g.netpr * a.menge )*100) as val_neto
			from ekbe as a 
			left join mara as b on a.mandt = b.mandt and a.matnr = b.matnr
			left join ekko as e on e.mandt = a.mandt and e.ebeln = a.ebeln
			left join ekpo as g on g.mandt = a.mandt and g.ebeln = a.ebeln and g.ebelp = a.ebelp
			left join makt as c on c.mandt = a.mandt and c.matnr = a.matnr
			left join t023t as d on d.mandt = b.mandt and d.matkl = b.matkl
			left join matdoc as k on k.mandt = a.mandt and k.mblnr = a.belnr and k.mjahr = a.gjahr
			left join mlan as p on  p.mandt = a.mandt and p.matnr = a.matnr and p.aland = 'CO'
			where
			  a.mandt          =  '400' and
			  e.bukrs          =  '".$org."' and
			  k.header_counter =  1 and
			  a.bewtp          =  'E' and
			  k.bwart          =  '101' and                   
			  a.WERKS          =  '".$centro."'  and
			  year (a.budat)   =  '".$anio."' and 
			  month (a.budat)  =  '".$mes."' ";
	$data = generarArrayHana($sql,1);
	return $data[0];
}

function VentasNetasMes($anio,$mes,$oficina){
	$sql="select 
			sum(a.wavwr * 100) as total_neto
		  from vbrp as a 
		  inner join vbrk as b on a.mandt = b.mandt and a.vbeln = b.vbeln and b.fkart like 'ZF%'
		  where 
			year(a.audat)   = '".$anio."' and 
			month(a.audat)  = '".$mes."' and 
			a.vstel         = '".$oficina."'";
	$data = generarArrayHana($sql,1);
	return $data[0];
}
switch($_POST["op"]){

	case "inventario":
	
	$sql="select  
				m.werks as Centro,
				sum((c.verpr * 100) * m.labst ) as CostoTotal
			from nsdm_v_mard m
			inner join bw_mbew_v c on c.mandt = m.mandt and c.matnr = m.matnr and c.bwkey = m.werks
			where 
				m.lfgja = '".date("Y")."' and  
				m.werks = '".$_POST['centro']."' 
			group by
				m.werks";
		$data=generarArrayHana($sql,1);
		echo  json_encode($data);
	break;
	case "ventas_costo":
	
	$sql="select top 100 * from VBRK ";
		$data=generarArrayHana($sql,1);
		echo  json_encode($data);
		
		
	break;
	case "consultar":
		$centro =$_POST["centro"];
		$mes	=$_POST["mes"];
		$anio	=$_POST["anio"];
		
		
		$sql="  SELECT 
				O.CENTRO_SUMINISTRADOR  AS centro,
				SUM(P.VALOR) 			AS valor,
				ISNULL(C.PRESUPUESTO,0) AS presupuesto ,
				O.OFICINA_VENTAS 		AS oficina,
				O.DESCRIPCION 			AS descripcion,
				C.NOTAS 				AS notas,
				ISNULL(C.ID,0)			AS id
				FROM T_OFICINAS_VENTAS O
				INNER JOIN T_TERCEROS_PROMEDIO_VENTAS P ON P.OFICINA_VENTAS=O.OFICINA_VENTAS
				LEFT  JOIN T_PRESUPUESTO_COMPRAS      C ON C.OFICINA_VENTAS=O.OFICINA_VENTAS 
				AND C.MES=".$mes." AND C.ANIO=".$anio." 
				GROUP BY
				O.CENTRO_SUMINISTRADOR,
				ISNULL(C.PRESUPUESTO,0),
				O.OFICINA_VENTAS,
				O.DESCRIPCION,
				C.NOTAS,
				ISNULL(C.ID,0)	";
		$exe =mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			$datos[]=array(
				'id' 			=>$r["id"],
				'centro' 		=>$r["centro"],
				'oficina' 		=>$r["oficina"],
				'descripcion' 	=>$r["descripcion"],
				'valor'  		=>$r["valor"],
				'presupuesto'	=>$r["presupuesto"],
				'notas'			=>utf8_encode($r["notas"]),
				'sw'			=>(int)date("d")
			);
		}//
		
		echo  json_encode($datos);
		
	break;
	case "seguimiento":
		$centro =$_POST["centro"];
		$mes	=$_POST["mes"];
		$anio	=$_POST["anio"];
		$rol    =$_SESSION["ses_RolesId"];
		
		$sql="  SELECT
					C.ANIO                         AS Anio,
					C.MES                          AS Mes,
					C.CENTRO                       AS centro,
					ISNULL(C.ROTACION_TRIMESTRE,0) AS rotacion,
					ISNULL(C.PRESUPUESTO,0)        AS presupuesto ,
					C.OFICINA_VENTAS 	           AS oficina,
					C.NOTAS 				       AS notas,
					ISNULL(C.ID,0)		 	       AS id,
					ISNULL(C.INVENTARIO_INICIAL,0) AS inv_inicial,
					cumplimiento = 0
				FROM  
				   T_PRESUPUESTO_COMPRAS C
				WHERE 
				   C.MES  = ".$mes." AND 
				   C.ANIO = ".$anio."  ";
		
		if($centro!='0'){
			$sql.=" AND C.CENTRO='".$centro."'";
		}
		
		if($rol!=5 && $rol!=1){
			$sql.=" AND C.USUARIO_ID =" .$_SESSION["ses_Id"];
		}
		

		$exe =mssql_query($sql);
		
		$datos=array();
		
		while($r=mssql_fetch_array($exe)){
			$org = '';
			if($r["centro"] == 'MC01' || $r["centro"] == 'MM01'){ //Multidrogas
				$org = '1000';
			}else{//Roma
				$org = '2000';
			}
			
			$datosCostos  = InventarioCostoCentro($r["centro"],$r["Anio"]);
			$datosCompras = ComprasIngresadasMes($r["centro"],$r["Anio"],$r['Mes'],$org);
			$datosVentas  = VentasNetasMes($r["Anio"],$r['Mes'],$r['oficina']);

			
			$datos[]=array(
				'id' 			=> $r["id"],
				'centro' 		=> $r["centro"],
				'oficina' 		=> $r["oficina"],
				'rotacion'  	=> $r["rotacion"],
				'presupuesto'	=> $r["presupuesto"],
				'ventas'		=> $datosVentas['TOTAL_NETO'],
				'inv_inicial'	=> $r["inv_inicial"],
				'inv_final'		=> $datosCostos['COSTOTOTAL'], 
				'compras'		=> $datosCompras['VAL_NETO'], 
				'cumplimiento'	=> $r["cumplimiento"],
				'notas'			=> utf8_encode($r["notas"]),
			);
		}//
		
		echo  json_encode($datos);
		
	break;		
		
	case "guardar":
		
		
		$usuario_id=$_SESSION["ses_Id"] ;

		if(!isset($_POST["anio"])){ return ; }
		if(!isset($_POST["mes"])){ return ; }
		
		$correctos=0;
		$n_items=count($_POST["items"]);

		foreach($_POST["items"] as $r){
			
			$id=0;
		
			$sp  = mssql_init('SP_PRESUPUESTO_COMPRAS_I');
				   mssql_bind($sp, '@CENTRO', $r["centro"], SQLVARCHAR, false, false);
				   mssql_bind($sp, '@PRESUPUESTO', $r["presupuesto"], SQLVARCHAR, false, false);
			       mssql_bind($sp, '@INVENTARIO', $r["inv_ini"], SQLVARCHAR, false, false);
			       mssql_bind($sp, '@ROTACION', $r["rotacion"], SQLVARCHAR, false, false);
				   mssql_bind($sp, '@USUARIO_ID', $usuario_id, SQLINT4, false, false);
				   mssql_bind($sp, '@OFICINA_VENTAS', $r["oficina"], SQLVARCHAR, false, false);
				   mssql_bind($sp, '@MES', $_POST["mes"], SQLINT4, false, false);
				   mssql_bind($sp, '@ANIO', $_POST["anio"], SQLINT4, false, false);
				   mssql_bind($sp, '@NOTAS', $_POST["notas"], SQLVARCHAR, false, false);
				   mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
			$exe=mssql_execute($sp);
			if($id>0){
			  $correctos++;
			}
		}

		$resp=array();
		
		
		if($correctos != $n_items){
			$resp[]=array(
				'ok'=>true
			);
		}else{
			$resp[]=array(
				'ok'=>false
			);
		}
		
		echo json_encode($resp);
		
	break;
	case "editar":
		
		$id=$_POST["id"];
		$campo=$_POST["campo"];
		$resp=array();
		
		
		if($campo==1){
			$query=mssql_query(" update t_presupuesto_compras set presupuesto=".$_POST["valor"]."
								 where id=$id");
		}else{
			$query=mssql_query(" update t_presupuesto_compras set notas='".$_POST["valor"]."' where id=$id");
		}

		
		if($query){
		 $resp[]=array(
		 	'ok'=>true
		 );
		}else{
			$resp[]=array(
		 	  'ok'=>false
		    );
		}
		
		echo  json_encode($resp);
	break;
		
}

?>