<?php
session_start();
require_once('funciones.php');
conectar();

switch($_POST["op"]){
	
	case 'CargarClient':
	   $texto=mb_strtoupper(strtoupper($_POST["term"]) , "UTF-8");
	    $sql="SELECT  TOP 5
					T.CODIGO_SAP,
					T.NIT_DIGITO,
					T.NIT,
					CASE WHEN T.RAZON_COMERCIAL IS NULL OR T.RAZON_COMERCIAL =''  THEN T.NOMBRES ELSE T.RAZON_COMERCIAL END AS CLIENTE,
					T.NOMBRES,
					CASE WHEN E.ID IS NULL THEN 0 ELSE E.ID END AS ID_ENC,
					E.ENCUESTADO,
					E.ESTADO,
					E.R_ENCUESTA,
					E.S_PROYECTO,
					E.A_COMPROMISO,
					E.M_DIDACTICO,
					CASE WHEN E.LINK_ACTA_S    IS NULL THEN '' ELSE E.LINK_ACTA_S    END AS LINK_ACTA_S,
					CASE WHEN E.LINK_DOC_ENC   IS NULL THEN '' ELSE E.LINK_DOC_ENC   END AS LINK_DOC_ENC,
					CASE WHEN E.LINK_FOTO      IS NULL THEN '' ELSE E.LINK_FOTO      END AS LINK_FOTO,
					CASE WHEN E.LINK_ACTA_COMP IS NULL THEN '' ELSE E.LINK_ACTA_COMP END AS LINK_ACTA_COMP,
					E.REPRESENTANTE_LEGAL,
					CASE WHEN T.PERFIL_TRIBUTARIO='PJ' THEN T.NIT+'-'+T.RAZON_COMERCIAL 
						ELSE T.NIT+'-'+T.NOMBRES+' '+T.RAZON_COMERCIAL END AS value,
					EF.ID AS ID_ENCUESTA_FROM,
					EF.ESTABLECIMIENTO ,
					EF.MUNICIPIO_BARRIO,
					EF.DIRECCION,
					EF.TELEFONO,
					EF.ANIO_APERTURA,
					EF.N_EMPLEADOS,
					EF.NOMBRE_PROPIETARIO,
					EF.NIVEL_EDUCACION_PROPI,
					EF.LABORA_ESTABLECIMIENTO,
					EF.ES_REPONSABLE_EST,
					EF.RESPONSABLE_EST,
					EF.NIVEL_EDUCACION_RESP,
					EF.POSEE_PC,
					EF.ACCESO_INTERNET,
					EF.COMPRAS,
					EF.INVENTARIO,
					EF.POSEE_SOFTWARE,
					EF.NOMBRE_SOFTWARE,
					EF.NIVEL_SATISFACCION,
					EF.CONTAR_SOFTWARE,
					EF.PCJ_FALTANTES,
					EF.PCJ_VENCIMIENTO,
					EF.PCJ_COMPETITIVIDAD,
					EF.PCJ_DESCUADRE,
					EF.PCJ_MARGEN,
					EF.PROMEDIO_VENTAS,
					EF.DOCIMILIO,
					EF.PARTICIPAR_CAPACITACION,
					EF.FECHA,
					EF.FECHA_CREACION_REGITRO,
					EF.PROMEDIO_UND

					FROM T_TERCEROS T
					LEFT JOIN T_ENCUESTAS E ON(E.CODIGO_SAP=T.CODIGO_SAP)
					LEFT JOIN T_ENCUESTA_FORM EF ON(EF.CODIGO_SAP=T.CODIGO_SAP)
					INNER JOIN T_TERCEROS_ORGANIZACION  TT ON(TT.CODIGO_SAP=T.CODIGO_SAP)
					WHERE  ".palabras_terceros($texto,'T')." AND TT.ORGANIZACION_VENTAS='2000' ";
		
		$Query= GenerarArray($sql,""); 
		echo json_encode($Query);
	mssql_close();
	break;
	case 'Guardar':
	//print_r($_POST);
			 $IdCli     	  =$_POST["IdCli"];
			 $estado          ='Encuestado';
			 $Encuestado      =strtoupper(utf8_decode($_POST["Encuestado"])); 
			 $r_encuesta	  =$_POST["r_encuesta"];
			 $s_proyecto      =$_POST["s_proyecto"];
			 $a_compromiso	  =$_POST["a_compromiso"];
			 $m_didactico	  =$_POST["m_didactico"];
			 $link_acta_s     =$_POST["link_acta_s"];
			 $link_doc_enc    =$_POST["link_doc_enc"];
			 $link_acta_comp  =$_POST["link_acta_comp"];
			 $link_foto       =$_POST["link_foto"];	
			 $rte_legal       =strtoupper(utf8_decode($_POST["rte_legal"]) );	
			 $id  = 0;
			  $sp  = mssql_init('P_ENCUESTA_I');
					
			  mssql_bind($sp, '@CODIGO_SAP', 	  $IdCli,                 SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ENCUESTADO',      $Encuestado, 	          SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@ESTADO',          $estado, 	              SQLVARCHAR,    false, false); 
			  mssql_bind($sp, '@R_ENCUESTA',      $r_encuesta, 	          SQLINT4,    false, false); 
			  mssql_bind($sp, '@S_PROYECTO',      $s_proyecto, 	          SQLINT4,    false, false); 
			  mssql_bind($sp, '@A_COMPROMISO',    $a_compromiso, 	      SQLINT4,    false, false); 
			  mssql_bind($sp, '@M_DIDACTICO', 	  $m_didactico, 	      SQLINT4,    false, false);
			  mssql_bind($sp, '@LINK_ACTA_S', 	  $link_acta_s,           SQLVARCHAR, false, false);
			  mssql_bind($sp, '@LINK_DOC_ENC', 	  $link_doc_enc,          SQLVARCHAR, false, false);
			  mssql_bind($sp, '@LINK_FOTO', 	  $link_foto,             SQLVARCHAR, false, false);
			  mssql_bind($sp, '@LINK_ACTA_COMP',  $link_acta_comp,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@REPRESENTANTE_LEGAL',  $rte_legal     ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@USUARIO_ID', 	  $_SESSION["ses_Id"], 	  SQLINT4,    false, false);
			  mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
			 
			   $r   = mssql_execute($sp);
			   if($id>0){
				  echo $id;
			   }
	 mssql_close();      
	break;
    case 'Editar':
  			 $Encuestado      =strtoupper(utf8_decode($_POST["Encuestado"])); 
			 $r_encuesta	  =$_POST["r_encuesta"];
			 $s_proyecto      =$_POST["s_proyecto"];
			 $a_compromiso	  =$_POST["a_compromiso"];
			 $m_didactico	  =$_POST["m_didactico"];
			 $IdCli     	  =$_POST["IdCli"];
			 $rte_legal       =strtoupper(utf8_decode($_POST["rte_legal"]) );
			 
			 $update=" UPDATE T_ENCUESTAS SET 
			                                  R_ENCUESTA  ='".$r_encuesta."',
			 								  S_PROYECTO  ='".$s_proyecto."',
											  A_COMPROMISO='".$a_compromiso."',
											  M_DIDACTICO ='".$m_didactico."'
											WHERE ID=".$_POST["IdEnc"];
			 $q = mssql_query($update);
			 if($q){
				 echo $_POST["IdEnc"];
			 }
                  
  break;
  case 'Fecha':
                 echo date('d/m/Y');
  break;
  case 'EncuestaForm':
  				//print_r($_POST);
               $id  = 0;
			   $sp  = mssql_init('P_ENCUESTA_FORM_I');
	                
			  mssql_bind($sp, '@CODIGO_SAP', 	  	   quotedstr($_POST["codigo_sap"])  ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ESTABLECIMIENTO',	   quotedstr($_POST["encuestado"]), 	    SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@MUNICIPIO_BARRIO',	   quotedstr($_POST["municipio"]), 	        SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@DIRECCION',			   quotedstr($_POST["direccion"]), 	        SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@TELEFONO',			   quotedstr($_POST["telefono"]), 	        SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@ANIO_APERTURA',	       quotedstr($_POST["apertura"]), 	          SQLVARCHAR, false, false);
			  mssql_bind($sp, '@N_EMPLEADOS',		   quotedstr($_POST["n_empleados"]) ,          SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@NOMBRE_PROPIETARIO',   quotedstr($_POST["nombrepro"]),             SQLVARCHAR, false, false);
			  mssql_bind($sp, '@NIVEL_EDUCACION_PROPI', quotedstr($_POST["nivelpropi"]) ,          SQLVARCHAR, false, false);  
			  mssql_bind($sp, '@LABORA_ESTABLECIMIENTO',quotedstr($_POST["labora"])    ,           SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ES_REPONSABLE_EST',     quotedstr($_POST["responsable"])    ,      SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@RESPONSABLE_EST',       quotedstr($_POST["nomrespon"])    ,        SQLVARCHAR, false, false);   
			  mssql_bind($sp, '@NIVEL_EDUCACION_RESP',  quotedstr($_POST["nivel_resp"])    ,       SQLVARCHAR, false, false);
			  mssql_bind($sp, '@POSEE_PC',              quotedstr($_POST["posee_pc"])    ,         SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ACCESO_INTERNET',       quotedstr($_POST["acceso_int"])   ,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@COMPRAS',       		quotedstr($_POST["compras"])   ,           SQLVARCHAR, false, false);
			  mssql_bind($sp, '@INVENTARIO',       		quotedstr($_POST["inventario"])   ,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@POSEE_SOFTWARE',        quotedstr($_POST["posee_software"])   ,    SQLVARCHAR, false, false);
			  mssql_bind($sp, '@NOMBRE_SOFTWARE',       quotedstr($_POST["nombre_software"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@NIVEL_SATISFACCION',    quotedstr($_POST["nivel_satisfacion"])   , SQLVARCHAR, false, false);
			  mssql_bind($sp, '@CONTAR_SOFTWARE',       quotedstr($_POST["contar_software"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_FALTANTES',         quotedstr($_POST["pcj_faltantes"])   ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_VENCIMIENTO',       quotedstr($_POST["pcj_vencimiento"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_COMPETITIVIDAD',    quotedstr($_POST["pcj_competitividad"])   ,SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_DESCUADRE',         quotedstr($_POST["pcj_descuadre"])   ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_MARGEN',            quotedstr($_POST["pcj_margen"])   ,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PROMEDIO_VENTAS',       quotedstr($_POST["promedio_ventas"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@DOCIMILIO',             quotedstr($_POST["domicilio"])   ,         SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PARTICIPAR_CAPACITACION',quotedstr($_POST["capacitacion"])   ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@FECHA',                 quotedstr(Formato_Fecha_M_D_A($_POST["fecha"]) )  ,             SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ID_T_ENCUESTA',         quotedstr($_POST["id_t_encuenta"])   ,     SQLINT4    , false, false);
			  mssql_bind($sp, '@PROMEDIO_UND',           quotedstr($_POST["promediound"])   ,       SQLVARCHAR    , false, false);
			  mssql_bind($sp, '@ID', $id, SQLINT4, true, false);
			 $r   = mssql_execute($sp);
			   if($id>0){
				  echo $id;
			   }
	 mssql_close();                     
  break;
  case 'update':
              $sp  = mssql_init('P_ENCUESTA_FORM_U');
			  $idencfrom = $_POST['idencfrom'];
		      mssql_bind($sp, '@ID', $idencfrom, SQLVARCHAR, false, false); 	
			  mssql_bind($sp, '@CODIGO_SAP', 	  	   quotedstr($_POST["codigo_sap"])  ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ESTABLECIMIENTO',	   quotedstr($_POST["encuestado"]), 	    SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@MUNICIPIO_BARRIO',	   quotedstr($_POST["municipio"]), 	        SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@DIRECCION',			   quotedstr($_POST["direccion"]), 	        SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@TELEFONO',			   quotedstr($_POST["telefono"]), 	        SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@ANIO_APERTURA',	       quotedstr($_POST["apertura"]), 	          SQLVARCHAR, false, false);
			  mssql_bind($sp, '@N_EMPLEADOS',		   quotedstr($_POST["n_empleados"]) ,          SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@NOMBRE_PROPIETARIO',   quotedstr($_POST["nombrepro"]),             SQLVARCHAR, false, false);
			  mssql_bind($sp, '@NIVEL_EDUCACION_PROPI', quotedstr($_POST["nivelpropi"]) ,          SQLVARCHAR, false, false);  
			  mssql_bind($sp, '@LABORA_ESTABLECIMIENTO',quotedstr($_POST["labora"])    ,           SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ES_REPONSABLE_EST',     quotedstr($_POST["responsable"])    ,      SQLVARCHAR, false, false); 
			  mssql_bind($sp, '@RESPONSABLE_EST',       quotedstr($_POST["nomrespon"])    ,        SQLVARCHAR, false, false);   
			  mssql_bind($sp, '@NIVEL_EDUCACION_RESP',  quotedstr($_POST["nivel_resp"])    ,       SQLVARCHAR, false, false);
			  mssql_bind($sp, '@POSEE_PC',              quotedstr($_POST["posee_pc"])    ,         SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ACCESO_INTERNET',       quotedstr($_POST["acceso_int"])   ,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@COMPRAS',       		quotedstr($_POST["compras"])   ,           SQLVARCHAR, false, false);
			  mssql_bind($sp, '@INVENTARIO',       		quotedstr($_POST["inventario"])   ,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@POSEE_SOFTWARE',        quotedstr($_POST["posee_software"])   ,    SQLVARCHAR, false, false);
			  mssql_bind($sp, '@NOMBRE_SOFTWARE',       quotedstr($_POST["nombre_software"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@NIVEL_SATISFACCION',    quotedstr($_POST["nivel_satisfacion"])   , SQLVARCHAR, false, false);
			  mssql_bind($sp, '@CONTAR_SOFTWARE',       quotedstr($_POST["contar_software"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_FALTANTES',         quotedstr($_POST["pcj_faltantes"])   ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_VENCIMIENTO',       quotedstr($_POST["pcj_vencimiento"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_COMPETITIVIDAD',    quotedstr($_POST["pcj_competitividad"])   ,SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_DESCUADRE',         quotedstr($_POST["pcj_descuadre"])   ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PCJ_MARGEN',            quotedstr($_POST["pcj_margen"])   ,        SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PROMEDIO_VENTAS',       quotedstr($_POST["promedio_ventas"])   ,   SQLVARCHAR, false, false);
			  mssql_bind($sp, '@DOCIMILIO',             quotedstr($_POST["domicilio"])   ,         SQLVARCHAR, false, false);
			  mssql_bind($sp, '@PARTICIPAR_CAPACITACION',quotedstr($_POST["capacitacion"])   ,     SQLVARCHAR, false, false);
			  mssql_bind($sp, '@FECHA',                 quotedstr(Formato_Fecha_M_D_A($_POST["fecha"]))  ,             SQLVARCHAR, false, false);
			  mssql_bind($sp, '@ID_T_ENCUESTA',         quotedstr($_POST["id_t_encuenta"])   ,     SQLINT4    , false, false);
			  mssql_bind($sp, '@PROMEDIO_UND',           quotedstr($_POST["promediound"])   ,       SQLVARCHAR    , false, false);
			  $r   = mssql_execute($sp);
			   echo 1;
			   mssql_close();
  break;
	case "en":
	      
	          $sql="SELECT
						TE.ID,
						T1.NIT,
						T2.NOMBRES AS VENDEDOR,
						T1.NIT,
						T1.NOMBRES AS CLIENTE,
						T1.RAZON_COMERCIAL,
						T1.CIUDAD,
						CASE WHEN TE.A_COMPROMISO=1 THEN 'Si' ELSE 'No' END AS SW_A_COMP,
						CASE WHEN TE.M_DIDACTICO=1  THEN 'Si' ELSE 'No' END AS SW_M_DIDAC,
						CASE WHEN TE.R_ENCUESTA=1   THEN 'Si' ELSE 'No' END AS SW_R_ENCUESTA,
						CASE WHEN TE.S_PROYECTO=1   THEN 'Si' ELSE 'No' END AS SW_S_PROYECTO,
						CASE WHEN TE.LINK_ACTA_S    IS NULL OR TE.LINK_ACTA_S   ='' THEN 'No' ELSE 'Si'   END AS ACTA_SENCIBILIZACION,
						CASE WHEN TE.LINK_DOC_ENC   IS NULL OR TE.LINK_DOC_ENC  ='' THEN 'No' ELSE 'Si'   END AS ENCUESTA,
						CASE WHEN TE.LINK_FOTO      IS NULL OR TE.LINK_FOTO     ='' THEN 'No' ELSE 'Si'   END AS FOTO,
						CASE WHEN TE.LINK_ACTA_COMP IS NULL OR TE.LINK_ACTA_COMP='' THEN 'No' ELSE 'Si'   END AS ACTA_COMPROMISO,
						TE.FECHA_CREACION,
						CASE WHEN TEF.ID IS NULL THEN 'No' ELSE 'Si' END AS ID_ED,
						TE.FECHA_CREACION,
						TE.REPRESENTANTE_LEGAL,
						T1.DIRECCION,
						T1.TELEFONO1,
						TE.ENCUESTADO
						FROM T_ENCUESTAS TE
						LEFT JOIN T_ENCUESTA_FORM TEF 	ON(TEF.ID_T_ENCUESTA=TE.ID)
						LEFT JOIN T_TERCEROS 	  T1 	ON(T1.CODIGO_SAP=TE.CODIGO_SAP)
						LEFT JOIN T_USUARIOS 	  U  	ON(U.ID=TE.USUARIO_ID AND (U.ROLES_ID=14 OR  U.ROLES_ID=11 OR  U.ROLES_ID=7 OR  U.ROLES_ID=20) )
						LEFT JOIN T_TERCEROS 	  T2    ON(U.CODIGO_SAP=T2.CODIGO_SAP) 
						LEFT JOIN T_TERCEROS_ORGANIZACION TN ON(TN.CODIGO_SAP=T1.CODIGO_SAP )
						WHERE TE.ESTADO='Encuestado' ";
						
			if($_POST["zona"]!=0){
			   $sql.=" AND  TN.OFICINA_VENTAS='".$_POST["zona"]."'";
			}
			
			 if(trim($_POST["realizo_encuesta"])==1){
			  	$sql.=" AND R_ENCUESTA=".trim($_POST["realizo_encuesta"]); 
			 }
			 if(trim($_POST["sencibilizacion"])==1){
			  	 $sql.=" AND S_PROYECTO=".trim($_POST["sencibilizacion"]); 
			 }
			 if(trim($_POST["acta_compromiso"])==1){
			      $sql.=" AND A_COMPROMISO=".trim($_POST["acta_compromiso"]); 	 
			 }
			 if(trim($_POST["material_didactico"])==1){
				  $sql.=" AND M_DIDACTICO=".trim($_POST["material_didactico"]); 
			 }
			 //
			 if(trim($_POST["up_a_sencibilizacion"])==1){
				  $sql.=" AND LINK_ACTA_S<>'' AND LINK_ACTA_S IS NOT NULL "; 
			 }
			 if(trim($_POST["up_foto"])==1){
				  $sql.=" AND TE.LINK_FOTO IS NOT NULL  AND TE.LINK_FOTO <>'' "; 
			 }
			 if(trim($_POST["up_doc_encuesta"])==1){
				  $sql.=" AND LINK_DOC_ENC<>'' AND LINK_DOC_ENC IS NOT NULL "; 
			 }
			 if(trim($_POST["up_a_compromiso"])==1){
				  $sql.=" AND LINK_ACTA_COMP<>'' AND LINK_ACTA_COMP IS NOT NULL "; 
			 }
			 //echo $sql;
			 $Query=GenerarArray($sql,"");
			// echo json_encode($Query);
			 $a=array();
			 $p=array();
			 foreach($Query as $t){
				 
				 		$a['ID']=$t['ID'];
						$a['NIT']=$t['NIT'];
						$a['VENDEDOR']=utf8_decode($t['VENDEDOR']);
						$a['CLIENTE']=utf8_decode($t['CLIENTE']);
						$a['RAZON_COMERCIAL']=utf8_decode($t['RAZON_COMERCIAL']);
						$a['CIUDAD']=utf8_decode($t['CIUDAD']);
						$a['SW_A_COMP']=$t['SW_A_COMP'];
						$a['SW_M_DIDAC']=$t['SW_M_DIDAC'];
						$a['SW_R_ENCUESTA']=$t['SW_R_ENCUESTA'];
						$a['SW_S_PROYECTO']=$t['SW_S_PROYECTO'];
						$a['ACTA_SENCIBILIZACION']=$t['ACTA_SENCIBILIZACION'];
						$a['ENCUESTA']=$t['ENCUESTA'];
						$a['FOTO']=$t['FOTO'];
						$a['ACTA_COMPROMISO']=$t['ACTA_COMPROMISO'];
						$a['FECHA_CREACION']=$t['FECHA_CREACION'];
						$a['ID_ED']=$t['ID_ED'];
						$a['FECHA_CREACION']=$t['FECHA_CREACION'];
						$a['REPRESENTANTE_LEGAL']=utf8_decode($t['REPRESENTANTE_LEGAL']);
						$a['DIRECCION']=utf8_decode($t['DIRECCION']);
						$a['TELEFONO1']=$t['TELEFONO1'];
						$a['ENCUESTADO']=utf8_decode($t['ENCUESTADO']);
						$p[]=$a;
						
			 }
			echo  json_encode($p);
   mssql_close();

	break;
}
?>