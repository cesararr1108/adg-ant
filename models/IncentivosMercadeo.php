<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	//busca las zonas,vendedores y televendora
	
	case "l_functionarios":
	
	     $sp  = mssql_init('P_CARGAR_FUNCIONARIOS_S');			
			    mssql_bind($sp, '@OFICINA_VENTAS',$_POST["oficina"], SQLVARCHAR, false, false);	
				mssql_bind($sp, '@OP'            ,$_POST["op_p"]   , SQLINT4, false, false);					   
		 $query   = mssql_execute($sp);
		 $datos=array();
		// print_r($query);
		 while($row = mssql_fetch_assoc($query)){
			 
				switch($_POST["op_p"]){//sw
					 case 1:
						$datos[] = array(   
								  'zona'       =>$row['ZONA_VENTAS'],
								  'descripcion_zona'  =>strtoupper(utf8_decode($row['ZONA_DESCRIPCION']))
								);
					 break;
					 case 2:
						$datos[] = array(   
								  'codigo_sap'        =>$row['CODIGO_SAP'],
								  'vendedor'          =>strtoupper(utf8_decode($row['VENDEDOR']))
								);
					 break;
					 case 3:
						$datos[] = array(   
								  'codigo_sap'       =>$row['CODIGO_SAP'],
								  'televendedor'     =>strtoupper(utf8_decode($row['TELEVENDEDOR']))
								);
					 break;
				}//sw
	
		}//while
		echo json_encode($datos);	
		 
	break;

//**********************************************************************************************************
//VALIDA LOS DATOS DEL ARCHIVO
//***********************************************************************************************************
    //valida si la zona existe
	case "validar":
	     	     $sp  = mssql_init('P_VALIDADOR_DATOS');			
				        mssql_bind($sp, '@OP'     ,$_POST["opc"] , SQLINT4   , false, false);
						mssql_bind($sp, '@DATO'   ,$_POST["dato"], SQLVARCHAR, false, false);						   
		 $query   = mssql_execute($sp);
		 $datos=array();
         echo json_encode($datos);
	break;
	//carga el archivo csv desde php
	case "cargar_csv":
		  
		 /*  $filename = $_FILES['file']['tmp_name'];
           $handle = fopen($filename, "r");
	       //
		   
		   while( ($data = fgetcsv($handle, 1000, ";") ) !== FALSE ){
			  	
		  }*/
 
	break;
	case "Insertar":
	                $id_e=0;
					//print_r($_POST);
					$oficina     =$_POST["oficina"];
	                $des_evento  =trim(strtoupper($_POST["nombre_evento"]));
					$fecha_inicio=trim($_POST["fecha_inicio"]);
					$fecha_fin   =trim($_POST["fecha_fin"]);
					$tipo        =trim(strtoupper($_POST["tipo_u"]));
					$cuota_pull  =$_POST["cuota_pull"];
					$usuario_c   =$_SESSION["ses_Id"];
					$usuario_m   =$_SESSION["ses_Id"];
					$estado      =trim($_POST["estado"]);
					$tipo_inc    =$_POST["tipo_inc"];
					$incentivos_id=$_POST["incentivos_id"];
					$sin_cuota    =$_POST["sin_cuota"];
					$carga        =$_POST["carga"];
					$det_inc      =$_POST["det_inc"];
					$premios_id   =$_POST["premios_id"];
					$cuota_pull_und   =$_POST["cuota_pull_und"];
					//$premios_id   =$_POST["premios_id"];
					
					
					$motivo      ="";
					$sp_e  =mssql_init('P_INCENTIVOS_ENC_I');			
						mssql_bind($sp_e, '@DESCRIPCION'          ,utf8_decode($des_evento)         , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@OFICINA_VENTAS'       ,$oficina            , SQLVARCHAR, false, false);		
						mssql_bind($sp_e, '@FECHA_INICIO'         ,$fecha_inicio       , SQLVARCHAR, false, false);	
						mssql_bind($sp_e, '@FECHA_FIN'            ,$fecha_fin          , SQLVARCHAR, false, false);	
						mssql_bind($sp_e, '@TIPO_USUARIO'         ,$tipo               , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@CUOTA_PULL'           ,$cuota_pull     , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@CUOTA_UND_PULL'       ,$cuota_pull_und     , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@USUARIO_CREACION'     ,$usuario_c          , SQLINT4   , false, false);	
						mssql_bind($sp_e, '@USUARIO_MODIFICACION' ,$usuario_m          , SQLINT4   , false, false);
						mssql_bind($sp_e, '@ESTADO'               ,$estado             , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@MOTIVO_ANULACION'     ,$motivo             , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@TIPO_INCENTIVO'       ,$tipo_inc           , SQLINT4, false, false);
						mssql_bind($sp_e, '@INCENTIVOS_ID'        ,$incentivos_id      , SQLINT4, false, false);
						mssql_bind($sp_e, '@CUOTA_IND'            ,$sin_cuota          , SQLINT4, false, false);
						mssql_bind($sp_e, '@CARGA'                ,$carga              , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@DET_INC'              ,$det_inc            , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@PREMIOS_ID'           ,$premios_id          , SQLINT4, false, false);
						mssql_bind($sp_e, '@ID', $id_e, SQLINT4, true, false);		      
		        $query   = mssql_execute($sp_e);
				if($id_e>0){
					echo $id_e;
					//INSERTO EN EL DETALLE
					
				}else{
				    echo 0;	
				}

	break;
	case "i_det_prod":
	                  
					  $usuario_c   =$_SESSION["ses_Id"];
					  $usuario_m   =$_SESSION["ses_Id"];
					  $monto       =$_POST["monto"];
					  $id          =$_POST["id"];
					  $codigo      =$_POST["cod"];
					  $id_d=0;
					  
					  
					  //
	                  $sql="
						      SELECT 
							  ZONA_VENTAS
							  FROM T_ZONAS_VENTAS Z
							  WHERE 
						";
						
					    if($_POST["oficina"]==2100 ){
							$sql.=" ZONA_VENTAS LIKE('21%') ";
						}
						if($_POST["oficina"]==2200 ){
							$sql.=" ZONA_VENTAS LIKE('22%') ";
						}
						if($_POST["oficina"]==1100 ){
							$sql.=" ZONA_VENTAS LIKE('11%') ";
						}
						if($_POST["oficina"]==1200 ){
							$sql.=" ZONA_VENTAS LIKE('12%') ";
						}
						$query = mssql_query($sql);
                        $grupos="";
						$nomb_gr="";
						while($row = mssql_fetch_assoc($query)){
						  $sp_d =mssql_init('P_INCENTIVOS_DET_I');
							 	 mssql_bind($sp_d, '@CODIGO'         	  ,$row["ZONA_VENTAS"]   , SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@GRUPO_ARTICULOS'	  ,$grupos, SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@ID_ENC'         	  ,$id     , SQLINT4   , false, false);
								 mssql_bind($sp_d, '@MONTO'          	  ,$monto    , SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@OFICINA_VENTAS'      ,$_POST["oficina"]  , SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@NOMBRE_GRUPO'        ,$nomb_gr, SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@USUARIO_MODIFICACION',$usuario_m, SQLINT4   , false, false);
								 mssql_bind($sp_d, '@CODIGO_MATERIAL'        ,$codigo, SQLVARCHAR, false, false);	
								 mssql_bind($sp_d, '@ID', $id_d, SQLINT4, true, false);
								 $query_d   = mssql_execute($sp_d);	
						}//while
	break;
	
	case "i_det":
	                  $ArrLab      =$_POST["ArrLab"];
					  $id          =$_POST["id"];
					  $id_d        =0;
					  $usuario_c   =$_SESSION["ses_Id"];
					  $usuario_m   =$_SESSION["ses_Id"];
					  $monto       =$_POST["monto"];
					  $material    =$_POST["material"];
					  $sql="
						      SELECT 
							  ZONA_VENTAS
							  FROM T_ZONAS_VENTAS Z
							  WHERE 
						";
						
					    if($_POST["oficina"]==2100 ){
							$sql.=" ZONA_VENTAS LIKE('21%') ";
						}
						if($_POST["oficina"]==2200 ){
							$sql.=" ZONA_VENTAS LIKE('22%') ";
						}
						if($_POST["oficina"]==1100 ){
							$sql.=" ZONA_VENTAS LIKE('11%') ";
						}
						if($_POST["oficina"]==1200 ){
							$sql.=" ZONA_VENTAS LIKE('12%') ";
						}
						$query = mssql_query($sql);

						while($row = mssql_fetch_assoc($query)){
							
						   foreach($ArrLab as $d){
						     $grupos=str_replace("#",",", $d["detalle"]); 
						     $nom_gr=$d["nombre"];
						     //zonas
							   $sp_d  = mssql_init('P_INCENTIVOS_DET_I');
								 mssql_bind($sp_d, '@CODIGO'         		    ,$row["ZONA_VENTAS"]   , SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@GRUPO_ARTICULOS'		,$grupos, SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@ID_ENC'         		,$id     , SQLINT4   , false, false);
								 mssql_bind($sp_d, '@MONTO'          		,$monto    , SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@OFICINA_VENTAS' 		,$_POST["oficina"]  , SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@NOMBRE_GRUPO'          ,$nom_gr, SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@USUARIO_MODIFICACION'  ,$usuario_m, SQLINT4   , false, false);	
								 mssql_bind($sp_d, '@CODIGO_MATERIAL'       ,$material, SQLVARCHAR, false, false);
								 mssql_bind($sp_d, '@ID', $id_d, SQLINT4, true, false);
								 $query_d   = mssql_execute($sp_d);
								 if($id_d>0){
									 //inserto en t_mer_incentivos_grupos
									 $list_grupos=explode(",",$grupos);
									 for($i=0;$i<count($list_grupos);$i++){//for($i=0;$i<count($list_grupos);$i++){
							  
										 if(trim($list_grupos[$i])!=""){
											$sp_dg  = mssql_init('P_INCENTIVOS_DET_GRUPOS_I');
											 mssql_bind($sp_dg, '@GRUPO_ARTICULOS',$list_grupos[$i], SQLVARCHAR, false, false);
											 mssql_bind($sp_dg, '@ID_DET'         		,$id_d     , SQLINT4   , false, false);	
											 mssql_bind($sp_dg, '@ID', $id_dg, SQLINT4, true, false);
											$query_dg   = mssql_execute($sp_dg);								 
			
										 }//if(trim($list_grupos[$i])!=""){
											 
									  }// for($i=0;$i<count($list_grupos);$i++){
										  
								 }//if($id_d>0){
									 
					       } //foreach($ArrLab as $d){
							   
						}//while($row = mssql_fetch_assoc($query)){				  

						

						/*
					    $sp_d  = mssql_init('P_INCENTIVOS_DET_I');
					         mssql_bind($sp_d, '@ZONA'         		    ,$zona   , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@GRUPO_ARTICULOS'		,$grupo_art, SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@ID_ENC'         		,$id     , SQLINT4   , false, false);
						     mssql_bind($sp_d, '@MONTO'          		,$monto    , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@OFICINA_VENTAS' 		,$oficina  , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@NOMBRE_GRUPO'          ,$nom_grupo, SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@USUARIO_MODIFICACION'  ,$usuario_m, SQLINT4   , false, false);	
						     mssql_bind($sp_d, '@ID', $id_d, SQLINT4, true, false);
							 $query_d   = mssql_execute($sp_d);
							 if($id_d>0){
								 
							 }
					  }*/
						/*
	          		  $sp_d  = mssql_init('P_INCENTIVOS_DET_I');
					         mssql_bind($sp_d, '@ZONA'         		    ,$zona   , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@GRUPO_ARTICULOS'		,$grupo_art, SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@ID_ENC'         		,$id     , SQLINT4   , false, false);
						     mssql_bind($sp_d, '@MONTO'          		,$monto    , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@OFICINA_VENTAS' 		,$oficina  , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@NOMBRE_GRUPO'          ,$nom_grupo, SQLVARCHAR, false, false);
							 mssql_bind($sp_d, '@GRUPOS'                ,str_replace("#",",",$_POST["list_grupos"]), SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@USUARIO_MODIFICACION'  ,$usuario_m, SQLINT4   , false, false);	
						     mssql_bind($sp_d, '@ID', $id_d, SQLINT4, true, false);
					 $query_d   = mssql_execute($sp_d);
					 if($id_d>0){
						 
					 }*/
	break;
	/*case "Insertar":
	        $id_e       =0;
			$id_dg      =0;
			$id_d       =0;
			$id         =$_POST["id"];
			$codigo     =trim($_POST["codigo"]);
			$nom_grupo  =trim(utf8_encode(strtoupper($_POST["nom_grupo"])));  
			$grupo_art  =trim($_POST["grupo_art"]);
			$monto      =preg_replace("/[^0-9,.]/", "", $_POST["monto"]);
			$oficina    =trim($_POST["oficina"]);
			$list_grupos=explode("#",$_POST["list_grupos"]);
			 			 
			
			if($id>0){//ya existe el encabezado
			
				  //HAY QUE VERIFICAR SI HAY 
				   $sp_d  = mssql_init('P_INCENTIVOS_DET_I');
					       mssql_bind($sp_d, '@CODIGO'         		,$codigo   , SQLVARCHAR, false, false);
						   mssql_bind($sp_d, '@GRUPO_ARTICULOS'		,str_replace("#",",",$_POST["grupo_art"]), SQLVARCHAR, false, false);
						   mssql_bind($sp_d, '@ID_ENC'         		,$id       , SQLINT4   , false, false);
						   mssql_bind($sp_d, '@MONTO'          		,$monto    , SQLVARCHAR, false, false);
						   mssql_bind($sp_d, '@OFICINA_VENTAS' 		,$oficina  , SQLVARCHAR, false, false);
						   mssql_bind($sp_d, '@NOMBRE_GRUPO'        ,strtoupper($nom_grupo), SQLVARCHAR, false, false);
						   mssql_bind($sp_d, '@GRUPOS'              ,str_replace("#",",",$_POST["list_grupos"]), SQLVARCHAR, false, false);
						   mssql_bind($sp_d, '@USUARIO_MODIFICACION',$usuario_m, SQLINT4   , false, false);	
						   mssql_bind($sp_d, '@ID', $id_d, SQLINT4, true, false);
					 $query_d   = mssql_execute($sp_d);
					 if($id_d>0){
						 
						  for($i=0;$i<count($list_grupos);$i++){//for($i=0;$i<count($list_grupos);$i++){
							  
						     if(trim($list_grupos[$i])!=""){
								$sp_dg  = mssql_init('P_INCENTIVOS_DET_GRUPOS_I');
								 mssql_bind($sp_dg, '@GRUPO_ARTICULOS',$list_grupos[$i], SQLVARCHAR, false, false);
								 mssql_bind($sp_dg, '@ID_DET'         		,$id_d     , SQLINT4   , false, false);	
								 mssql_bind($sp_dg, '@ID', $id_dg, SQLINT4, true, false);
								$query_dg   = mssql_execute($sp_dg);								 

							 }
						  }
						
						 echo $id."-".$id_d;
					 } 
			}else{
				$des_evento  =trim(strtoupper($_POST["nombre_evento"]));
				
				$fecha_inicio=trim($_POST["fecha_inicio"]);
				$fecha_fin   =trim($_POST["fecha_fin"]);
				$tipo        =trim(strtoupper($_POST["tipo"]));
				$cuota_pull  =$_POST["cuota_pull"];
				$usuario_c   =$_SESSION["ses_Id"];
				$usuario_m   =$_SESSION["ses_Id"];
				$estado      =trim($_POST["estado"]);
				$motivo      ="";
				
			    $sp_e  =mssql_init('P_INCENTIVOS_ENC_I');			
						mssql_bind($sp_e, '@DESCRIPCION'          ,utf8_decode($des_evento)         , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@OFICINA_VENTAS'       ,$oficina            , SQLVARCHAR, false, false);		
						mssql_bind($sp_e, '@FECHA_INICIO'         ,$fecha_inicio       , SQLVARCHAR, false, false);	
						mssql_bind($sp_e, '@FECHA_FIN'            ,$fecha_fin          , SQLVARCHAR, false, false);	
						mssql_bind($sp_e, '@TIPO_USUARIO'         ,$tipo               , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@CUOTA_PULL'           ,$cuota_pull         , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@USUARIO_CREACION'     ,$usuario_c          , SQLINT4   , false, false);	
						mssql_bind($sp_e, '@USUARIO_MODIFICACION' ,$usuario_m          , SQLINT4   , false, false);
						mssql_bind($sp_e, '@ESTADO'               ,$estado             , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@MOTIVO_ANULACION'     ,$motivo             , SQLVARCHAR, false, false);
						mssql_bind($sp_e, '@ID', $id_e, SQLINT4, true, false);		      
		        $query   = mssql_execute($sp_e);
				
				if($id_e>0){
					//inserto el detalle
					$sp_d  = mssql_init('P_INCENTIVOS_DET_I');
					         mssql_bind($sp_d, '@CODIGO'         		,$codigo   , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@GRUPO_ARTICULOS'		,$grupo_art, SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@ID_ENC'         		,$id_e     , SQLINT4   , false, false);
						     mssql_bind($sp_d, '@MONTO'          		,$monto    , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@OFICINA_VENTAS' 		,$oficina  , SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@NOMBRE_GRUPO'          ,$nom_grupo, SQLVARCHAR, false, false);
							 mssql_bind($sp_d, '@GRUPOS'                ,str_replace("#",",",$_POST["list_grupos"]), SQLVARCHAR, false, false);
						     mssql_bind($sp_d, '@USUARIO_MODIFICACION'  ,$usuario_m, SQLINT4   , false, false);	
						     mssql_bind($sp_d, '@ID', $id_d, SQLINT4, true, false);
					 $query_d   = mssql_execute($sp_d);
					 if($id_d>0){
						 
						 for($i=0;$i<count($list_grupos);$i++){
						   if(trim($list_grupos[$i])!=""){  	 
						        $sp_dg  = mssql_init('P_INCENTIVOS_DET_GRUPOS_I');
								          mssql_bind($sp_dg, '@GRUPO_ARTICULOS',$list_grupos[$i], SQLVARCHAR, false, false);
								          mssql_bind($sp_dg, '@ID_DET'         		,$id_d     , SQLINT4   , false, false);	
								          mssql_bind($sp_dg, '@ID', $id_dg, SQLINT4, true, false);
								$query_dg   = mssql_execute($sp_dg);
						   }//if(trim($list_grupos[$i])!=""){  	 
						 }//for($i=0;$i<count($list_grupos);$i++){
						 echo $id_e."-".$id_d;
					 }//if($id_d>0){
				}//if($id_e>0){
			}//	}else{
 
	break;*/
	//listar incentivos
	case "l_incentivos":
	
	        $rol       =$_POST["rol"];
			$codigo_sap=$_POST["codigo_sap"];
			$zona      =$_POST["zona"];
			$oficina   =$_POST["oficina"];
			$op=1;
			///
			$sp_list  = mssql_init('P_LISTAR_INCENTIVOS_MER');
					  mssql_bind($sp_list, '@ROL'            ,$rol         ,SQLINT4      ,false, false);
					  mssql_bind($sp_list, '@CODIGO_SAP'     ,$codigo_sap  ,SQLVARCHAR   ,false, false);	
					  mssql_bind($sp_list, '@ZONA'           ,$zona        ,SQLVARCHAR   ,false, false);
					  mssql_bind($sp_list, '@OFICINA'        ,$oficina     ,SQLVARCHAR   ,false, false);
					  mssql_bind($sp_list, '@OP'             ,$op          ,SQLINT4      ,false, false);
			$query_ls   = mssql_execute($sp_list);
			$datos=array();
			
			while($row = mssql_fetch_array($query_ls)){ 
			
			 $datos[]=array(
						     'id'            =>$row["ID"],
							 'descripcion'   =>$row["DESCRIPCION"],
							 'cuota_pull'    =>$row["CUOTA_PULL"],
							 'fecha_inicio'  =>$row["FECHA_INICIO"],
							 'fecha_fin'     =>$row["FECHA_FIN"],
							 'des_oficina'   =>$row["DES_OFICINA"],
							 'dias'          =>$row["DIAS"],
							 'tipo'          =>$row["TIPO_USUARIO"],
							 'tipo_inc'      =>$row["TIPO_INCENTIVO"],
							 'oficina_venta'          =>$row["OFICINA_VENTAS"]
					); 
			}//while($row = mssql_fetch_array($query)){ 
					 
	echo json_encode($datos);
			
	break;
	case "det_incetivo":
	
          $sql=" SELECT ";
		  
       switch(trim($_POST["tipo"])){
		  case "Z":
               $sql.="  Z.ZONA_VENTAS AS CODIGO ,Z.ZONA_DESCRIPCION AS NOMBRE   ";
			   $campo=" Z.ZONA_VENTAS";
		  break; 
		  case "V":
               $sql.="  T.CODIGO_SAP AS CODIGO,T.NOMBRES AS NOMBRE ";
			   $campo=" T.CODIGO_SAP";
		  break; 
		  case "T":
               $sql.="  T.CODIGO_SAP AS CODIGO,T.NOMBRES AS NOMBRE ";
			   $campo=" T.CODIGO_SAP";
		  break; 
	   }           
						
			 $sql_arr="SELECT   DISTINCT
								D.GRUPO_ARTICULOS,
								D.NOMBRE_GRUPO
								FROM T_INCENTIVOS_DET D
								where ID_ENC=".$_POST["id"]." ";
									
					   $res_arr= mssql_query($sql_arr);
					   while($r = mssql_fetch_assoc($res_arr)){
						  $sql.=", ISNULL(SUM(CASE WHEN V.GRUPO_ARTICULOS IN(".separa_in($r["GRUPO_ARTICULOS"]).")  THEN
													V.P_NETO
													ELSE 0 END),0) AS '".$r["NOMBRE_GRUPO"]."' "; 

						  $sql.=" , MONTO_".$r["NOMBRE_GRUPO"]."=ISNULL((SELECT SUM(MONTO)  
						                                          FROM T_INCENTIVOS_DET M
								                               WHERE CODIGO=".$campo." AND (".separar_like($r["GRUPO_ARTICULOS"],'M.GRUPO_ARTICULOS').")  AND ID_ENC=".$_POST["id"]."),0)";
					   }//
$sql.=" 		,E.DESCRIPCION,
				E.OFICINA_VENTAS,
				E.FECHA_INICIO,
				E.FECHA_FIN,
				E.CUOTA_PULL,
				E.TIPO_INCENTIVO,
				E.CUOTA_IND,
				E.INCENTIVOS_ID ,
				E.DET_INC,
				E.PREMIOS_ID ";
					   
$sql.=" FROM T_INCENTIVOS_ENC E ";
$sql.=" INNER JOIN T_INCENTIVOS_DET D   ON E.ID=D.ID_ENC ";
   	   switch(trim($_POST["tipo"])){
		  case "Z":
               $sql.=" INNER JOIN T_ZONAS_VENTAS Z ON Z.ZONA_VENTAS =D.CODIGO ";
		  break; 
		  case "V":
               $sql.=" INNER JOIN T_TERCEROS     T ON T.CODIGO_SAP  =D.CODIGO ";
		  break; 
		  case "T":
               $sql.=" INNER JOIN T_TERCEROS     T ON T.CODIGO_SAP  =D.CODIGO ";
		  break; 
	   }

	$sql.=" LEFT  JOIN V_FACTURACION V  ON
										   MONTH(V.FECHA_FIN)         =".(int)date("m")." 
										   AND   YEAR(V.FECHA_FIN)    =".(int)date("Y")."
										     ";
	 switch(trim($_POST["tipo"])){
		  case "Z":
               $sql.=" AND V.ZONA_VENTAS=Z.ZONA_VENTAS  ";
		  break; 
		  case "V":
               $sql.=" AND V.CODIGO_SAP=T.CODIGO_SAP ";
		  break; 
		  case "T":
               $sql.=" AND V.CODIGO_SAP=T.CODIGO_SAP ";
		  break; 
	   }//SWITCH															
																
    $sql.=" AND   V.GRUPO_ARTICULOS IN( SELECT 
										 G.GRUPO_ARTICULOS 
										FROM T_INCENTIVOS_DET_GRUPOS G
										WHERE G.ID_DET=D.ID
									  )";	
	$sql.=" WHERE E.ID=".$_POST["id"];
	
	  switch(trim($_POST["tipo"])){
		  case "Z":
               $sql.=" GROUP BY Z.ZONA_VENTAS,Z.ZONA_DESCRIPCION ";
		  break; 
		  case "V":
               $sql.=" GROUP BY T.CODIGO_SAP ,T.NOMBRES ";
		  break; 
		  case "T":
               $sql.=" GROUP BY T.CODIGO_SAP ,T.NOMBRES ";
		  break; 
	 }//SWITCH	
	 $sql.="   ,E.DESCRIPCION,
				E.OFICINA_VENTAS,
				E.FECHA_INICIO,
				E.FECHA_FIN,
				E.CUOTA_PULL,
				E.TIPO_INCENTIVO,
				E.CUOTA_IND,
				E.INCENTIVOS_ID,
				E.DET_INC ,
				E.PREMIOS_ID ";		
	//echo $sql;
	
	 $Query= GenerarArray($sql,"");
	echo json_encode($Query);
	mssql_close();
	break;
	case "det_incetivoz":
	          $sql="
					SELECT
						Z.ZONA_VENTAS,
						Z.ZONA_DESCRIPCION,
						IDT.NOMBRE_GRUPO,
						ISNULL(IDT.MONTO,0) AS MONTO,
						VENTAS=ISNULL( ( SELECT
										   SUM(V.P_NETO)
										   FROM V_FACTURACION V
                  						   WHERE 
                           					    V.ZONA_VENTAS        =Z.ZONA_VENTAS
                        					AND V.ORGANIZACION_VENTAS=".$_POST["oficina"]."
                        					AND MONTH(V.FECHA_FIN)   =".(int)date("m")."  
                        					AND YEAR(V.FECHA_FIN)    =".(int)date("Y")."
											AND V.GRUPO_ARTICULOS IN(
                                               						  SELECT
                                                 					  G.GRUPO_ARTICULOS
                                                 					  FROM
                                                 					  T_INCENTIVOS_DET_GRUPOS G
                                                					  WHERE G.ID_DET=IDT.ID )
                       
                   					 ),
                  				 0),
				/*DATOS DEL ENCABEZADO,*/
				E.DESCRIPCION,
				E.OFICINA_VENTAS,
				E.FECHA_INICIO,
				E.FECHA_FIN,
				E.CUOTA_PULL,
				E.TIPO_INCENTIVO,
				E.CUOTA_IND,
				E.PREMIOS_ID,
				E.CUOTA_UND_PULL,
				E.DET_INC
				
				FROM T_INCENTIVOS_ENC E
				INNER JOIN T_INCENTIVOS_DET IDT ON IDT.ID_ENC    =E.ID
				INNER JOIN T_ZONAS_VENTAS   Z   ON Z.ZONA_VENTAS =IDT.CODIGO
				WHERE
				E.ID=".$_POST["id"]." ";
	   $query   = mssql_query($sql);
	   $datos=array();
			
	    while($row = mssql_fetch_array($query)){
			 $datos[]=array(
						     'codigo'        =>$row["ZONA_VENTAS"],
							 'nombre'        =>$row["ZONA_DESCRIPCION"],
							 'nombre_grupo'  =>$row["NOMBRE_GRUPO"],
							 'venta'         =>$row["VENTAS"],
							 'monto'         =>$row["MONTO"]
					); 
		}
		//$Query= GenerarArray($sql,"");
	    echo json_encode($datos);
	    
	break;
	case "l_cabecera":
           $sql_arr="SELECT DISTINCT
						D.NOMBRE_GRUPO
					 FROM T_INCENTIVOS_DET D
					 WHERE  ID_ENC=".$_POST["id"]." ";	
		  $res_arr= mssql_query($sql_arr);
		  $datos=array();
		  while($row = mssql_fetch_assoc($res_arr)){
	                   $datos[] = array(   
									'grupo'  =>trim(utf8_decode($row['NOMBRE_GRUPO'])) 
								 );
			}
	    echo json_encode($datos);
	    mssql_close();
   break;
   case "l_incentivosc":
   
     $sql_arr="SELECT DISTINCT
						C.ID,
						C.DESCRIPCION AS TIPO,
						C.TIPO as TIPO_V
					 FROM T_MER_INCENTIVOS_C C
					 INNER JOIN T_MER_INCENTIVOS_C_TIPOS T ON T.ID_INC=C.ID
					 WHERE  T.ID_TIPO=".$_POST["id"]." ";	
		  $res_arr= mssql_query($sql_arr);
		  $datos=array();
		  while($row = mssql_fetch_assoc($res_arr)){
	                   $datos[] = array(
					                'id'    =>trim($row['ID']."_".$row['TIPO_V']) ,  
									'tipo'  =>trim(utf8_decode($row['TIPO'])) 
								 );
			}
	    echo json_encode($datos);
	    mssql_close();
   break;
   //busca el tipo de calculo para el incentivo
   case "incentivos_c":
        $sql_arr="SELECT DISTINCT
						C.ID,
						C.DESCRIPCION AS TIPO,
						C.TIPO as TIPO_V
					 FROM T_MER_INCENTIVOS_C C
					 WHERE  C.ID=".$_POST["id"]." ";	
		  $res_arr= mssql_query($sql_arr);
		  $datos=array();
		  while($row = mssql_fetch_assoc($res_arr)){
	                   $datos[] = array(
					                'id'    =>trim($row['ID']."_".$row['TIPO_V']) ,  
									'tipo'  =>trim(utf8_decode($row['TIPO'])) 
								 );
			}
	    echo json_encode($datos);
	    mssql_close();
   break;
   case "des_det":
          
		  //print_r($_POST["grupos"]);
		  $datos=$_POST["arr_filas"];
		  $id   =$_POST["id_encabezado"];
		  $usuario_c   =$_SESSION["ses_Id"];
		  $id_e=0;
		  $sp_dg=0;
		 for($i=0;$i<count($datos);$i++){
			 $arr=$datos[$i];
			 foreach($arr as $d){
				// echo $d["nombre"]."  ".$d["zona"]."   ".$d["grupo"]."  ".$d["monto"]."<br>";
				 $grupos=str_replace("#",",", $d["grupo"]); 
				 $nom_gr=$d["nombre"];
				 $monto =$d["monto"];
						     //zonas
				 $sp_d  = mssql_init('P_INCENTIVOS_DET_I');
						  mssql_bind($sp_d, '@CODIGO'         	   ,$d["zona"],SQLVARCHAR, false, false);
						  mssql_bind($sp_d, '@GRUPO_ARTICULOS'     ,$grupos   ,SQLVARCHAR, false, false);
						  mssql_bind($sp_d, '@ID_ENC'              ,$id       ,SQLINT4   , false, false);
						  mssql_bind($sp_d, '@MONTO'               ,$monto    ,SQLVARCHAR, false, false);
						  mssql_bind($sp_d, '@OFICINA_VENTAS'      ,$_POST["oficina"]  ,SQLVARCHAR, false, false);
						  mssql_bind($sp_d, '@NOMBRE_GRUPO'        ,$nom_gr, SQLVARCHAR, false, false);
						  mssql_bind($sp_d, '@USUARIO_MODIFICACION',$usuario_c, SQLINT4   , false, false);	
						  mssql_bind($sp_d, '@ID', $id_e, SQLINT4, true, false);
				$query_d   = mssql_execute($sp_d);
				 if($id_e>0){//$id_e
					 
					  $list_grupos=explode(",",$grupos);
					  for($j=0;$j<count($list_grupos);$j++){//for($i=0;$i<count($list_grupos);$i++){
						  if(trim($list_grupos[$j])!=""){
							  $sp_dg  = mssql_init('P_INCENTIVOS_DET_GRUPOS_I');
								  mssql_bind($sp_dg, '@GRUPO_ARTICULOS',$list_grupos[$j], SQLVARCHAR, false, false);
								  mssql_bind($sp_dg, '@ID_DET'         		,$id_e     , SQLINT4   , false, false);	
								  mssql_bind($sp_dg, '@ID', $id_dg, SQLINT4, true, false);
								 $query_dg   = mssql_execute($sp_dg);		
						  }
					  }//for
					 
				 }else{
					echo 0; 
				 }
			 }// foreach($arr as $d){
		 }//for($i=0;$i<count($datos);$i++){
		echo $id_e; 
   break;
   
   ///PRODUCTOS
   case "b_prod":
        ///
		$codigo=$_POST["codigo"];
		$sql="SELECT * FROM T_MATERIALES M WHERE M.CODIGO_MATERIAL='".$codigo."'";
	    $Query= GenerarArray($sql,"");
		echo json_encode($Query);
	    mssql_close();
   break;
   //
   case "prod_items":
          
		  $sql="SELECT
				Z.ZONA_VENTAS,
				Z.ZONA_DESCRIPCION,
				CANTIDAD=ISNULL(( 
					   SELECT
						sum(V.CANTIDAD)
						FROM V_FACTURACION V 
						WHERE V.FECHA_FIN BETWEEN CAST(E.FECHA_INICIO AS DATE) 
												 AND CAST(E.FECHA_FIN AS DATE)
						 AND V.ORGANIZACION_VENTAS=2000
						 AND V.ZONA_VENTAS=Z.ZONA_VENTAS
						 AND V.CODIGO_MATERIAL =D.CODIGO_MATERIAL
				),0),
				VENTA=ISNULL(( 
					   SELECT
						sum(V.P_NETO)
						FROM V_FACTURACION V 
						WHERE V.FECHA_FIN BETWEEN CAST(E.FECHA_INICIO AS DATE) 
												 AND CAST(E.FECHA_FIN AS DATE)
						 AND V.ORGANIZACION_VENTAS=2000
						 AND V.ZONA_VENTAS=Z.ZONA_VENTAS
						 AND V.CODIGO_MATERIAL =D.CODIGO_MATERIAL
				),0),
				ISNULL(d.MONTO,0) AS MONTO,
				M.CODIGO_MATERIAL,
				ISNULL(M.DESCRIPCION2,M.DESCRIPCION) AS PRODUCTO,
				E.* 
				FROM T_INCENTIVOS_ENC E
				INNER JOIN T_INCENTIVOS_DET D ON E.ID             =D.ID_ENC
				INNER JOIN T_ZONAS_VENTAS   Z ON Z.ZONA_VENTAS    =D.CODIGO
				INNER JOIN T_MATERIALES     M ON M.CODIGO_MATERIAL=D.CODIGO_MATERIAL
				WHERE E.ID=".$_POST["id"]."
				
				ORDER BY
				Z.ZONA_VENTAS,
				ISNULL(M.DESCRIPCION,M.DESCRIPCION2)";
				 $res_arr= mssql_query($sql);
				 $datos=array();
				 
				  while($row = mssql_fetch_assoc($res_arr)){
							   $datos[] = array(
											'zona'             =>trim($row['ZONA_VENTAS']) ,  
											'descripcion_zona' =>trim(utf8_decode($row['ZONA_DESCRIPCION'])),
											'cantidad'         =>$row["CANTIDAD"] ,
											'monto'            =>$row["MONTO"] ,
											'producto'         =>trim(utf8_decode($row['PRODUCTO'])),
											'oficina'          =>$row["OFICINA_VENTAS"] ,
											'cuota_pull'       =>$row["CUOTA_PULL"] ,
											'tipo_incentivo'   =>$row["TIPO_INCENTIVO"] ,
											'incentivos_id'    =>$row["INCENTIVOS_ID"] ,
											'cuota_ind'        =>$row["CUOTA_IND"] ,
											'det_inc'          =>$row["DET_INC"] ,
											'premios_id'       =>$row["PREMIOS_ID"] ,
											'venta'            =>$row["VENTA"],
											'cuota_und_pull'   =>$row["CUOTA_UND_PULL"]
										 );
				  }
				  echo json_encode($datos);
				  mssql_close();
   break;
}
?>