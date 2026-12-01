<?php
include('funciones.php');
conectar();
$oficinas =mssql_query(" SELECT OFICINA_VENTAS FROM T_OFICINAS_VENTAS ");
// festivos 
$sql_festivos=mssql_query("
							SELECT 
							case when mes<10 then 
							   cast(dia as varchar(2))+'-0'+cast(mes as varchar(2))+'-'+cast(ano as varchar(4)) 
							else
								cast(dia as varchar(2))+'-'+cast(mes as varchar(2))+'-'+cast(ano as varchar(4))  

							end as fecha
							FROM T_FESTIVOS WHERE ANO=".date("Y")." AND MES=".(int)date("m"));
$festivos=array();

$cadena_festivo ='';

while($f=mssql_fetch_array($sql_festivos)){
	
	$cadena_festivo.=" AND cast(c.calldate as date)<> cast('".$f["fecha"]."' as date)  ";
}


/*

if(!isset($_GET["tipo"])){
	return ;
}else{
	$tipo=$_GET["tipo"];
}
*/
$tipo='T';




while($oficina=mssql_fetch_array($oficinas)){

	/*
	if($_GET["tipo"]=='T'){
		
		//TELEVENDEDORES
		$sql_tel=mssql_query("

				SELECT DISTINCT 
				U.CODIGO_SAP ,
				U.NOMBRES+'  '+U.APELLIDOS 
				FROM  T_USUARIOS U 
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_TELEVENDEDOR=U.CODIGO_SAP AND O.CANAL_DISTRIBUCION='10' 
				WHERE ROLES_ID =12 AND U.OFICINA_VENTAS='".$oficina["OFICINA_VENTAS"]."' AND ESTADO='A'
		");
		$cant_televendedores=0;
		while($t=mssql_fetch_array($sql_tel)){
			$cant_televendedores++;
		}
		
	}else{
		//TRANSFERENCISTAS
		$sql_tra=mssql_query("

				SELECT DISTINCT 
				U.CODIGO_SAP ,
				U.NOMBRES+'  '+U.APELLIDOS 
				FROM  T_USUARIOS U 
				INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_TELEVENDEDOR=U.CODIGO_SAP AND O.CANAL_DISTRIBUCION='10' 
				WHERE ROLES_ID =11 AND U.OFICINA_VENTAS='".$oficina["OFICINA_VENTAS"]."' AND ESTADO='A'
		");
		$cant_transferencista=0;
		while($t=mssql_fetch_array($sql_tra)){
			$cant_transferencista++;
		}	
		
	}
*/
	
	switch(trim($oficina["OFICINA_VENTAS"])){
		
		case "1100":
			$inroma='3203509868,3103157002,3203509854,3103157014';
			AsteriskConectMon('asteriskcdrdb');
			$grp_televentas			='600';
            $grp_transferencistas	='611';
            $grp_cartera			='604';
            $vcontact				='src';
		break;
		case "1200":
			$inroma='3203509868,3103157002,3203509854,3103157014';
			AsteriskConectCar('asteriskcdrdb');
            $grp_televentas			='600';
            $grp_transferencistas	='611';
            $grp_cartera			='604';
            $vcontact				='src';
		break;
		case "2100":
			$inroma='3203509887,3205309887,3203509849,3103157001,3103157038';
			AsteriskConectMed('asteriskcdrdb');
            $grp_televentas			='601';
            $grp_transferencistas	='608';
            $grp_cartera			='604';
            $vcontact				='src';
		break;
		case "2200":
			$inroma='3203509887,3205309887,3203509849,3103157001,3103157038';
			AsteriskConectBog('asteriskcdrdb');
            $grp_televentas			='600';
            $grp_transferencistas	='603'; 
            $grp_cartera			='604'; 
            $vcontact				='src';
		break;
		case "2300":
			$inroma='3203504039,3103157604,3103157620,3103157674,3229638983,3144172855,3132035672,3133018491,3229640249';
			AsteriskConectCali('asteriskcdrdb');
            $grp_televentas			='600';
            $grp_transferencistas	='603'; 
            $grp_cartera			='604'; 
            $vcontact				='src';
		break;
		case "2400":
			$inroma='3203509868,3103157002,3203509854,3103157014';
			AsteriskConectBar('asteriskcdrdb');
            $grp_televentas			='601';
            $grp_transferencistas	='6111'; 
            $grp_cartera			='6014'; 
            $vcontact				='src';
		break;
			
			
	}//switch 
	
	$sql = "select  
         	replace(grplist,'-',',') as  grupo
         	from asterisk.ringgroups
		  ";
	 if($tipo=='T'){
		 $sql.="where  grpnum=".$grp_televentas;
	 }else{
		 $sql.="where  grpnum=".$grp_transferencistas;
	 }
			
	 	
     $query = mysql_query($sql);
	
	 $grupo ='';
			
     while ($row = mysql_fetch_array($query)){
          $grupo = $row["grupo"] ;
     }
	
	$data_insert =array();

	$sql_tiempo = mysql_query(
				 " SELECT  
					ROUND(SUM(duration+18)/60) AS tiempo_aire,
					c.cnum ,
					DAY(c.calldate) as dia,
					DAYOFWEEK(c.calldate) as numero_dia 
    			   FROM asteriskcdrdb.cdr c 
    			   INNER JOIN asterisk.devices ad ON (ad.id=c.cnum) 
                   WHERE 
                		MONTH(c.calldate) 	 = ".(int)date("m")."
						AND YEAR(c.calldate) = ".date("Y")."
                       	AND c.cnum IN ($grupo)
						AND DAYOFWEEK(c.calldate)<>1
                       	AND duration > 12
						group by
						DAY(c.calldate) ,
						c.cnum
						order by
						c.cnum , DAY(c.calldate) ".$cadena_festivo);
	

	while ($tiempo = mysql_fetch_array($sql_tiempo)){
		
		if($tiempo["numero_dia"]!=7){
			$base=480;
		}else{
			$base=300;
		}
		
		$data_insert[]=array(
			'tiempo_aire'=>$tiempo["tiempo_aire"],
			'oficina'	 =>$oficina["OFICINA_VENTAS"],
			'tipo'		 =>$tipo,
			'dia'	 	 =>$tiempo["numero_dia"],
			'cnum'		 =>$tiempo["cnum"],
			'base'		 =>$base
		);
		
	}//	
	
	 $total_min_mes =0;
	 $total_base=0;

	 foreach($data_insert as $key){

		 $total_min_mes	=$total_min_mes+$key["tiempo_aire"];
		 $total_base	=$total_base+$key["base"]; 
	 }

    //echo json_encode($data_insert);

	if(count($data_insert)>0){

		$delete=mssql_query("delete from T_TIEMPO_AL_AIRE where OFICINA=".$oficina["OFICINA_VENTAS"]." AND MES=".(int)date("m")." AND ANIO=".(int)date("Y")." AND TIPO='".$tipo."'");

		$insert="INSERT INTO T_TIEMPO_AL_AIRE(OFICINA,TIEMPO,TIPO,MES,ANIO,BASE,DIA) VALUES('".$oficina["OFICINA_VENTAS"]."',".$total_min_mes.",'".$tipo."',MONTH(GETDATE()),YEAR(GETDATE()),".$total_base.",DAY(GETDATE()))";
		$exe=mssql_query($insert);
	}
	
	echo '<table>
			<tr>
				<td>OFICINA</td>
				<td>BASE</td>
				<td>MINUTOS</td>
			<tr>
			<tr>
				<td>'.$oficina["OFICINA_VENTAS"].'</td>
				<td>'.$total_base.'</td>
				<td>'.$total_min_mes.'</td>
			</tr>
		</table>';
   
}//while
?>