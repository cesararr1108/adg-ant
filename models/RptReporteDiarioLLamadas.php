<?php
include("funciones.php");
//session_start();
//print_r($_POST);
function NombreUsuario($id,$ofc){ 
	$usuario='';
	$sql="SELECT TOP 1
	             CASE WHEN ID_DPTO=11 THEN T.NOMBRES ELSE U.NOMBRES+' '+U.APELLIDOS END AS USUARIO 
	            FROM T_USUARIOS U
				LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP=U.CODIGO_SAP
				WHERE U.EXT=".$id." AND U.ESTADO='A' AND U.OFICINA_VENTAS=".$ofc; 
	$usu = mssql_query($sql);
	
	if(mssql_num_rows($usu)>0){
	   while($row=mssql_fetch_assoc($usu)){
		    $usuario=$row["USUARIO"];
	   }	
	}else{
		$usuario=$id." N/A PW";
	}
	return $usuario;
}

//
function ValidarRol($ext,$ofc){
	    $rol=0;
		$sql="SELECT TOP 1
	             ROLES_ID
	            FROM T_USUARIOS U
				
				WHERE U.EXT=".$ext." AND U.ESTADO='A' AND U.OFICINA_VENTAS=".$ofc; 
	$usu = mssql_query($sql);
     while($row=mssql_fetch_assoc($usu)){
		    $rol=$row["ROLES_ID"];
	 }	
	 return $rol;
}

// 
   switch($_POST['ofi']){
     case '1100':{AsteriskConectMon('asterisk');}break;
	 case '1200':{AsteriskConectCar('asterisk');}break;
	 case '2100':{AsteriskConectMed('asterisk');}break;
	 case '2200':{AsteriskConectBog('asterisk');}break;
   }
switch($_POST['op']){
  case 'list_groups':{

  if($_POST['ofi']=='1100'){
	  $grupos="'600'";
  }
  if($_POST['ofi']=='1200'){
	  $grupos='';
  }
   if($_POST['ofi']=='2100'){
	  $grupos="'601','608'";
  }
    if($_POST['ofi']=='2200'){
	  $grupos="'600'";
  }
  $g="select 
			grpnum,
			upper(description) as description
			from ringgroups  where grpnum in(".$grupos.") ";

   echo json_encode(GenerarArrayMYSQL($g));
   mysql_close();
  }break;
  case "consultar":


				  if($_POST['ofi']==1100){
					  $grupos="'600','611'";
				  }
				  if($_POST['ofi']==1200){
					  $grupos='';
				  }
				   if($_POST['ofi']==2100){
					  $grupos="'601','608'";
				  }
					if($_POST['ofi']==2200){
					  $grupos="'600'";
				  }
			$ext="";//grupo de extensiones
			$g="select 
						grpnum,
						grplist,
						upper(description) as description
						from ringgroups  where grpnum in(".$grupos.") ";
						//echo $g;
			$gr = mysql_query($g);
			$c=0;	
			$coma="";		
			while ($row = mysql_fetch_array($gr)){
				
				if($c==1){//verifico si es el ultimo registro ya que solo son 2 y coloco una ","
					$coma=",";
				}
				$ext.=$coma.str_replace("-",",",$row["grplist"]);//cambio el "-" por una "," para hacer el in del sql
			   $c++;
			   //echo $row["grplist"];
			
			}
			//echo $ext;
			   //verifico la organizacion para conectarme a asteriskcdrdb 
			   switch($_POST['ofi']){
				 case '1100':{AsteriskConectMon('asteriskcdrdb');}break;
				 case '1200':{AsteriskConectCar('asteriskcdrdb');}break;
				 case '2100':{AsteriskConectMed('asteriskcdrdb');}break;
				 case '2200':{AsteriskConectBog('asteriskcdrdb');}break;
			   }
			   //
			   conectar();
			   //echo $ext;
			   
			   $array_ext=explode(",",$ext);
			   $datos=array();
			   //recorro las extencions para hacer la consulta
			   for($i=0;$i<count($array_ext);$i++){
				   $extension=$array_ext[$i];
				    //consulto los min consumidos
				    $sql="select 						  
							case when src=".$extension." then '".$extension."' else dst end as src,  
							SUM(ceil(duration/60)) as duracion_min,
							/*conteo de minutos*/
							sum(case when disposition='ANSWERED' then ceil(duration/60) else 0 end )  AS 'min_contestadas',
							sum(case when disposition='NO ANSWER' then ceil(duration/60) else 0 end ) AS 'min_no_contestadas',
							sum(case when disposition='BUSY' then ceil(duration/60) else 0 end )      AS 'min_ocupadas',
							sum(case when disposition='FAILED' then ceil(duration/60) else 0 end )    AS 'fallida',
							/*conteo de marcados*/
							sum(case when disposition='ANSWERED' then 1 else 0 end )  AS 'contestadas',
							sum(case when disposition='NO ANSWER' then 1 else 0 end ) AS 'no_contestadas',
							sum(case when disposition='BUSY' then 1 else 0 end )      AS 'ocupadas'
							from cdr 
							 where 
							  ( src in(".$extension.") or dst in(".$extension.") ) and cast(calldate as date)=cast(now() as date) and  duration>28";
			
					 $sql.=' group by 
							case when src='.$extension.' then '.$extension.' else dst end  
							  '; 
					 $sql.="order by
								 SUM(ceil(duration/60))  ";

				 $result = mysql_query($sql);
				  //DECLARO UN ARRAY DONDE GUARDO LOS REGISTRO
					//RECORO LA ESTENXION 
					while ($row = mysql_fetch_array($result)){
						// echo $row["src"].'    '.$row["duracion_min"]."</br>";
						       $ventas="SELECT
							               case when u.id_dpto=11 then pr.nombres else u.nombres+' '+u.apellidos end  as usuario
                                           ,
                                           /* valor_factura  = isnull(sum(case when pf.tipo_factura like 'ZN%' 
                                           then round((round(PFD.valor_unitario*(1+isnull((PFD.iva/100),0))*(1-isnull(PFD.descuento,0)/100),0))*PFD.CANTIDAD,0)*-1
                                            else round((round(PFD.valor_unitario*(1+isnull((PFD.iva/100),0))*(1-isnull(PFD.descuento,0)/100),0))*PFD.CANTIDAD,0) 
                                           end),0),*/
                                           valor_pedido  = isnull(sum(round((round(pd.valor_unitario*(1+isnull((pd.porcentaje_iva/100),0))*(1-isnull(PD.porcentaje_descuento,0)/100),0))*pd.cantidad,0) 
                                       ),0),
									   valor_factura=0,
									   u.roles_id
                                      FROM T_USUARIOS U
					
						
									  INNER JOIN T_PEDIDOS                   P ON(P.USUARIO=U.[LOGIN])
									  INNER JOIN T_PEDIDOS_DETALLE          PD ON(PD.NUMERO=P.NUMERO)
									  LEFT  JOIN T_TERCEROS                 PR ON PR.CODIGO_SAP=U.CODIGO_SAP
									 -- LEFT  JOIN T_PEDIDOS_FACTURA          PF ON(P.NUMERO=PF.NUMERO_PEDIDO)
									 -- LEFT  JOIN T_PEDIDOS_FACTURA_DETALLE PFD ON(PFD.NUMERO_FACTURA=PF.NUMERO_FACTURA)
								  
								  WHERE  
									 
									  U.ESTADO ='A' 
								  AND P.ANULADO=0 
								  AND CAST(P.FECHA_PEDIDO AS DATE)=CAST(GETDATE() AS DATE)
								 
								  AND U.ID=(SELECT TOP 1 ID FROM T_USUARIOS WHERE EXT=".$row["src"]." AND ESTADO='A'  AND  OFICINA_VENTAS=".$_POST['ofi'].")
								 
								  GROUP BY
								 
								  u.nombres,
								  u.id_dpto,
								  PR.nombres,
								  u.apellidos,
								  u.roles_id 
								 ";
			                 $rventas = mssql_query($ventas);
							 
							 if(mssql_num_rows($rventas)>0){
								 
								    while ($vr = mssql_fetch_assoc($rventas)){
									 
									   if($row['src']==821){
											if(date("G")>14){
												$row['duracion_min'] =$row['duracion_min'] +200;
											}
											
										}
										//echo "sadasd";
										$datos[] = array('ext'               =>$row['src'],
														'usuario'            =>strtoupper(utf8_encode($vr['usuario'])), 
														'min_contestadas'    =>$row['min_contestadas'] ,
														'min_no_contestadas' =>$row['min_no_contestadas'] ,
														'min_ocupadas'       =>$row['min_ocupadas'] ,
														'duracion_min'       =>$row['duracion_min'] ,
														'contestadas'        =>$row['contestadas'] ,
														'no_contestadas'     =>$row['no_contestadas'] ,
														'ocupadas'           =>$row['ocupadas'], 
														'valor_pedido'       =>$vr['valor_pedido'],
														'valor_factura'      =>$vr['valor_factura'],
														'fallida'            =>$row["fallida"],
														'rol'                =>$vr["roles_id"]
											 );
									}
								 
							 }else{//if(mssql_num_rows($rventas)>0){
								  //validar rol
								  
								  $datos[] = array('ext'                 =>($row['src']),
													'usuario'            =>strtoupper(utf8_encode(NombreUsuario($row['src'],$_POST['ofi']))), 
													'min_contestadas'    =>$row['min_contestadas'] ,
													'min_no_contestadas' =>$row['min_no_contestadas'] ,
													'min_ocupadas'       =>$row['min_ocupadas'] ,
													'duracion_min'       =>$row['duracion_min'] ,
													'contestadas'        =>$row['contestadas'] ,
													'no_contestadas'     =>$row['no_contestadas'] ,
													'ocupadas'           =>$row['ocupadas'], 
													'valor_pedido'       =>0,
													'valor_factura'      =>0,
													'fallida'            =>$row["fallida"],
													'rol'                =>ValidarRol($row['src'],$_POST['ofi'])
												  );	
							 }
				        
			        }//shilw*/
			   }//for
			 echo json_encode($datos);	
			 mysql_close();
             mssql_close();
  break;
  
  
}


?>