<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
 case 'CONSULTA_FACTURA':{
	 $sp  = mssql_init('P_AVISO_FACTURA_DETALLE_S');
	        mssql_bind($sp, '@CODIGO',  $_POST["codigo"], SQLVARCHAR, false, false);	
			mssql_bind($sp, '@FACTURA', $_POST["factura"], SQLVARCHAR, false, false);
	 		mssql_bind($sp, '@OFICINA', $_POST["oficina"], SQLVARCHAR, false, false);	
     $r   = mssql_execute($sp);
	 echo json_encode(GenerarArray($r,'SP'));
	 mssql_free_result($r);
	 mssql_close(); 
 }break;
 case 'I_AVISO_DEV':{ 
   
     $sp  = mssql_init('P_AVISOSDEV_ENC_I');
	        mssql_bind($sp, '@CODIGO_SAP',  $_POST["codigo"], SQLVARCHAR, false, false);	
			mssql_bind($sp, '@USUARIO',     $_SESSION['ses_Login'], SQLVARCHAR, false, false);
			mssql_bind($sp, '@FACTURA',     $_POST["factura"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@ORG',         $_POST["org"], SQLVARCHAR, false, false);
			mssql_bind($sp, '@NOTAS',       utf8_decode(strtoupper($_POST["notas"])), SQLVARCHAR, false, false);			
	        mssql_bind($sp, '@ID_PQRS',     $_POST["pqrs"], SQLINT4, false, false);
			mssql_bind($sp, '@ID',          $id, SQLINT4, true, false);		
     $r   = mssql_execute($sp);
	 
	 if($id>0){
	   $datos = explode('$#',trim($_POST['detalle'],'$#'));
	   $detalle = array();
	  // print_r($datos);
	   for($i=0; $i<=count($datos)-1; $i++){
		   $fila = explode('|',$datos[$i]);
		    $sp  = mssql_init('P_AVISOSDEV_DET_I');
					mssql_bind($sp, '@ID',        $id,       SQLVARCHAR, false, false);	
				    mssql_bind($sp, '@CODIGO',    $fila[0],  SQLVARCHAR, false, false);	
					mssql_bind($sp, '@CANTIDAD',  $fila[1],  SQLINT4, false, false);	
					mssql_bind($sp, '@LOTE',      $fila[2],  SQLVARCHAR, false, false);	
					mssql_bind($sp, '@VCTO',      $fila[3],  SQLVARCHAR, false, false);	
					mssql_bind($sp, '@VUNITARIO', $fila[4],  SQLVARCHAR, false, false);	
					mssql_bind($sp, '@DCTO',      $fila[5],  SQLINT4, false, false);	
					mssql_bind($sp, '@IVA',       $fila[6],  SQLINT4, false, false);	
					mssql_bind($sp, '@VNETO',     $fila[7],  SQLVARCHAR, false, false);	
					mssql_bind($sp, '@MOTIVO',    $fila[8],  SQLINT4, false, false);	
					mssql_bind($sp, '@PENA',      $fila[9],  SQLINT4, false, false);	
					mssql_bind($sp, '@TPENA',     $fila[10], SQLVARCHAR, false, false);	
					mssql_bind($sp, '@ID_DET',    $id_det,   SQLINT4, true, false);	
		    $r   = mssql_execute($sp);
	   }
	   echo $id;
	 }else{
	   echo 0;
	 }

	 
 }break;
 case 'S_AVISO_DEV':{ 
   $sql="SELECT 
		   A.ID,
		   A.CODIGO_SAP,	
		   A.FECHA,
		   A.FACTURA,	
		   A.VALOR_SUBTOTAL,	
		   A.VALOR_TOTAL,	
		   A.VALOR_IVA,	
		   A.USUARIO,	
		   A.NOTAS,	
		   T.NOMBRES,	
		   T.RAZON_COMERCIAL,
		   ISNULL(A.ESTADO,0) AS ESTADO,
		   A.AUTORIZA,
		   A.FECHA_AUTORIZA,
		   V.NOMBRES AS VENDEDOR,
		   A.ANULADO,
		   A.ID_PQRS,
		   A.MOTIVO_RECHAZO
		 FROM T_AVISOS_DEV A 
		 INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = A.CODIGO_SAP
		 INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = T.CODIGO_SAP AND A.SOCIEDAD = O.ORGANIZACION_VENTAS
		 LEFT  JOIN T_TERCEROS V ON V.CODIGO_SAP = O.CODIGO_VENDEDOR
		 WHERE
		   ISNULL(A.ANULADO,0) = 0 AND 
		   YEAR(A.FECHA)       = '".$_POST['ano']."' AND
		   MONTH(A.FECHA)      = '".$_POST['mes']."'";
	  if(
		$_POST['rol']!=1  && //Administrador
		$_POST['rol']!=24 && //Auxiliar de despachos
		$_POST['rol']!=23 && //Gerente de Logistica
		$_POST['rol']!=3  && //Gerente Comercial
		$_POST['rol']!=44 && //Coordinador comercial
		$_POST['rol']!=17    //Gerente Cartera 2024-09-13  
	  ){
		$sql .= " AND  A.USUARIO = '".$_POST['usr']."'";
	  }
     echo json_encode(GenerarArray($sql,''));
	 mssql_close(); 
 }break;
 case 'S_AVISO_DEV_DET':{
     $sql="SELECT 
			  D.CODIGO_MATERIAL,
			  ISNULL(M.DESCRIPCION2,M.DESCRIPCION) AS DESCRIPCION,
			  D.CANTIDAD,
			  D.CANTIDAD_REAL,
			  D.VALOR_UNITARIO,
			  D.VALOR_IVA,
			  D.LOTE,
			  D.VENCIMIENTO,
			  D.VALOR_NETO,
			  D.VALOR_TOTAL,
			  D.IVA,
			  D.DESCUENTO,
			  C.ID     AS IDMOTIVO,
			  C.CAUSAL AS MOTIVO,
			  D.PENA,
			  D.VALOR_TOTAL_PENA AS VPENA,
			  D.ID_DET
		   FROM T_AVISOS_DEV_DETALLE D 
		   INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL = D.CODIGO_MATERIAL
		   INNER JOIN T_CAUSALES_DEVOLUCION C ON C.ID = D.MOTIVO
		   WHERE 
		    D.ID = '".$_POST['id']."'";
     echo json_encode(GenerarArray($sql,''));
	 mssql_close(); 	 
 }break;
 case 'U_AVISO_DEV_DET':{
	 $sql = "UPDATE T_AVISOS_DEV_DETALLE SET 
	           CANTIDAD_REAL    = '".$_POST['cantdev']."', 
			   MOTIVO           = '".$_POST['motivo']."',
			   VALOR_TOTAL_PENA = '".$_POST['tpena']."'
			 WHERE 
			   ID     = '".$_POST['idAvi']."' and 
			   ID_DET = '".$_POST['iddet']."'";
	 if(mssql_query($sql)){
	  echo 1;
	}else{
	  echo 0;
	}
 }break;
 case 'U_AVISO_ESTADO':{
	$estado = 0;
	$motivo_rechazo =''; 
	 
	if($_POST['estado'] == 'R'){
	  $estado = 2;
		
		if(isset($_POST["motivo_rechazo"])){
			$motivo_rechazo =$_POST["motivo_rechazo"];
		}
	  
	}else{
      $estado = 1;
	}
    $sql = "UPDATE T_AVISOS_DEV SET 
	         ESTADO         = ".$estado." ,
			 AUTORIZA       = '".$_SESSION['ses_Login']."',
			 FECHA_AUTORIZA = GETDATE() ";
	 if($motivo_rechazo!=''){
		 $sql.= " , MOTIVO_RECHAZO='".$motivo_rechazo."'";
	 } 
	 
	$sql.= "
	        WHERE 
			 ID = '".$_POST['id']."'";
	if(mssql_query($sql)){
	  echo 1;
	}else{
	  echo 0;
	}
 }break;
 case 'S_CAUSALES_DEV':{
	$sql = "SELECT ID,CAUSAL FROM T_CAUSALES_DEVOLUCION"; 
	echo json_encode(GenerarArray($sql,''));
	mssql_close(); 
 }break;
 case 'S_AVISO_DEV_DET_D':{
	  $res = 0;
	  $sp  = mssql_init('P_AVISO_DEV_DET_D');
	         mssql_bind($sp, '@ID_DET',  $_POST["id"], SQLINT4, false, false);	
			 mssql_bind($sp, '@RESULT',  $res, SQLINT4, true, false);		
      $r   = mssql_execute($sp);
	  echo $res;
 }break;
 case 'S_AVISO_EMAIL':{
	 require_once('../resources/PhPMailer/Email.php');
	 $tipo   = $_POST['tipo'];
	 $num    = $_POST['num'];
	 $estado = $_POST['estado'];
	 
	 $leyenda='Apreciado droguista el presente aviso  de devolución se emite como soporte del retiro de sus productos, en caso de no ser aceptados serán retornados con nuestro ejecutivo comercial.';
	 
	 $sql  = "SELECT 
				  D.CODIGO_MATERIAL,
				  ISNULL(M.DESCRIPCION2,M.DESCRIPCION) AS DESCRIPCION,
				  D.CANTIDAD_REAL,
				  D.VALOR_UNITARIO,
				  D.VALOR_IVA,
				  D.LOTE,
				  D.VENCIMIENTO,
				  D.VALOR_NETO,
				  D.VALOR_TOTAL,
				  D.IVA,
				  D.DESCUENTO,
				  C.CAUSAL AS MOTIVO,
				  D.PENA,
				  D.VALOR_TOTAL_PENA AS VPENA,
				  A.CODIGO_SAP,
				  T.NOMBRES,
				  A.USUARIO,
				  A.NOTAS,
                  T.EMAIL				
				FROM T_AVISOS_DEV_DETALLE D 
				INNER JOIN T_AVISOS_DEV          A ON A.ID = D.ID
				INNER JOIN T_TERCEROS            T ON T.CODIGO_SAP = A.CODIGO_SAP
				INNER JOIN T_MATERIALES          M ON M.CODIGO_MATERIAL = D.CODIGO_MATERIAL
				INNER JOIN T_CAUSALES_DEVOLUCION C ON C.ID = D.MOTIVO
				WHERE 
				D.ID = ".$num;
	 $q = mssql_query($sql);
	 $codigo_sap = '';
	 $nombres    = '';
	 $usuario    = '';
	 $tabledet   = '';
	 $notas      = '';
	 $mail       = '';
	 $mail_user  = $_SESSION['ses_Email'];
	 while($row = mssql_fetch_array($q)){
	   $codigo_sap = $row['CODIGO_SAP'];
	   $nombres    = $row['NOMBRES'];
	   $usuario    = $row['USUARIO'];
	   $notas      = $row['NOTAS'];
	   $mail       = $row['EMAIL'];	 
	   $tabledet  .= '<tr>'.
	                    '<td>'.$row['CODIGO_MATERIAL'].'</td>'.
						'<td>'.$row['DESCRIPCION'].'</td>'.
						'<td>'.$row['CANTIDAD_REAL'].'</td>'.
						'<td>'.number_format($row['VALOR_UNITARIO']).'</td>'.
						'<td>'.$row['IVA'].'</td>'.
						'<td>'.$row['DESCUENTO'].'</td>'.
						'<td>'.$row['MOTIVO'].'</td>'.
						'<td>'.$row['PENA'].'</td>'.
						'<td>'.number_format($row['VALOR_TOTAL']).'</td>'.
					 '</tr>';
	 }
	
		    $titulo = "AVISO DEVOLUCION CREADO CON TICKET #".$num;
			$asunto = "AVISO DE DEVOLUCION - ".$estado;
			$para   = $mail.';'.$mail_user;
			$msg    = '<!doctype html>
					<head>
					<meta charset="utf-8">
					<title>Documento sin título</title>
					</head>
					<body>
					<table align="center" border="1" rules="cols">
					 <thead>
					  <tr><th colspan="2">REPORTE AUTOMATICO DE AVISOS DE DEVOLUCION</th></tr>
					 </thead>
					 <tbody>
					  <tr>
					   <td><b>ESTADO</b></td><td>'.$estado.'</td>
					  </tr>
					  <tr>
					   <td><b>CODIGO</b></td><td>'.$codigo_sap.'</td>
					  </tr>
					  <tr>
					   <td><b>CLIENTE</b></td><td>'.$nombres.'</td>
					  </tr>
					  <tr>
					   <td><b>USUARIO</b></td><td>'.$usuario.'</td>
					  </tr>
					  <tr>
					   <td><b>NOTAS</b></td><td>'.$notas.'</td>
					  </tr>
					  <tr>
					   <td colspan="2">
					    <table width="100%" border="1" rules="all">
						 <thead> 
						  <tr>
						    <th>CODIGO</th>
							<th>DESCRIPCION</th>
							<th>CANT</th>
							<th>VALOR UNIT</th>
							<th>IVA</th>
							<th>DESC</th>
							<th>MOTIVO</th>
							<th>PENA</th>
							<th>TOTAL</th>
						  </tr>
						 </thead><tbody>'.$tabledet.'</tbody>
						</table>
					   </td>
					  </tr>
					 </tbody>
					 <tfoot>
					 </tfoot>
					</table>
					<div style="border:1px solid red; 
					border-radius:10px ; 
					padding:20px;
					background-color: #FF7B7E; 
					color: #E8E8E8;">
					 <b>'.$leyenda.'</b>
					</div>
					</body>
					</html>';
			
		
	
	EnviarMail($titulo,$msg,$asunto,$para,'','');
 }break;
 case 'S_PQRS_CLIENTE':{
   $sql =mssql_query("SELECT 
			P.ID,
			P.ASUNTO,
			P.N_FACTURA
			FROM T_PQRS P 
			WHERE 
			P.CODIGO_SAP ='".$_POST['codigo']."'");
	 $datos=array();
	 
	 while($r=mssql_fetch_array($sql)){
		 $datos[]=array(
		 	'ID'		=>$r["ID"],
			'ASUNTO'	=>utf8_encode($r["ASUNTO"]),
			'N_FACTURA'	=>$r["N_FACTURA"]
		 );
	 }
	//echo json_encode(GenerarArray($sql,''));
    echo json_encode($datos);
	mssql_close(); 
 }break;
}
?>