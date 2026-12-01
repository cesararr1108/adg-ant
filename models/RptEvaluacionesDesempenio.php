<?php
require('funciones.php');
conectar();


function renderTble($r_encabezado,$tipo){
	
	$claves =array_keys(mssql_fetch_assoc($r_encabezado));
	
	if($tipo=='C'){
		$des_tipo='Competencias corporativas';
	}else if( $tipo=='E' ){
		$des_tipo='Competencias estraegicas';
	}else if($tipo=='P'){
		$des_tipo='Competencias por procesos';
	}

	$html='
			
			<p style="color:#3E50B4;text-align:center;font-size:30px;">'.$des_tipo.'</p>
			<p style="margin:none">
				<table class="table table-sm">
					<thead class="bg-primary text-white">
					<tr>';

					  for($i=0;$i<count($claves);$i++){ 
								$html.='<td >'.ucfirst(strtolower(utf8_encode($claves[$i]))).'</td>';
					  }	
				   $html.='	<td>Rango</td> 
							<td>Puntaje ponderado</td>
							<td>%Cumplimiento</td>';
				   $html.='	</tr>
				   </thead>
				   <tbody>';

				   $k=1;
				   $suma_puntaje=0;
				   $suma_cumplimiento=0;
				   $contador_evaluadores=0;

					while($r=mssql_fetch_array($r_encabezado)){


						$html.='<tr style="font-size:28px;color:black; ">
								  <td>'.ucfirst(strtolower(utf8_encode($r["COMPETENCIA"]))).'</td> ';

							$calificacion_total_linea=0;

							for($y=1;$y<count($claves);$y++){

								$soloNum='';
								$string = trim($claves[$y]);
								preg_match_all('!\d+!', $string, $soloNum);

								if(count($soloNum)>0){

									$pcj_rquest=(int)$soloNum[0][0];
									$valor_pcj_calificacion=$r[$claves[$y]]*($pcj_rquest/100);
									$calificacion_total_linea=$calificacion_total_linea+$valor_pcj_calificacion;										
								}


								$html.='<td style="text-align:center">'.$r[$claves[$y]].'</td>';
						   }//for

						$pcj_cumplimiento=round(($calificacion_total_linea/5),2)*100 ; // 5 es la calificacion maxima
						$html.='<td style="text-align:center">de 4 a 5</td>';
						$html.='<td style="text-align:center">'.round($calificacion_total_linea,2).'</td>';
						$html.='<td style="text-align:center">'.round($pcj_cumplimiento,2).'</td>';
						$html.='</tr>';
						$contador_evaluadores++;
						$suma_puntaje=$suma_puntaje+round($calificacion_total_linea,2);
						$suma_cumplimiento=$suma_cumplimiento+round($pcj_cumplimiento,2);

					}

				  $pcj_calificacion_total_linea_total=0;
				  $pcj_suma_cumplimiento_total=0;


				  if($contador_evaluadores>0){

					  $pcj_calificacion_total_linea_total=round($suma_puntaje/$contador_evaluadores,2);
					  $pcj_suma_cumplimiento_total 		 =round($suma_cumplimiento/$contador_evaluadores,2);				  

				  }


				  $html.='<tfoot><tr style="text-align:center;font-size:25px">
							<td colspan="'.(count($claves)+1).'">Puntaje final:</td>
							<td><b>'.$pcj_calificacion_total_linea_total.'</b></td>
							<td><b>'.$pcj_suma_cumplimiento_total.'</b></td>
						</tr></tfoot>';

				  $html.='</tbody></table></p>';

	echo $html;			
}


function obtenerCalificaciones($id_evaluacion,$id_competencia){
				
	conectar();

	$exec=mssql_query("
						SELECT 
						ISNULL(E.NOMBRE,'EVALUADO') AS TIPO_EVALUADOR,
						ROUND(SUM( CAST(R.CALIFICACION AS NUMERIC(5,2)) )/CAST(COUNT(*) AS NUMERIC(12,2)),2) AS CALIFICACION
						FROM
						T_HUM_RESPUESTAS_EVALUACIONES R
						INNER JOIN T_HUM_ENCUESTA_DET D ON D.ID_ENCUESTA=R.ID_EVALUACION AND D.ID_TIPO_EVALUADOR=R.TIPO_EVALUADOR_ID
						LEFT JOIN T_HUM_EVALUADORES E ON E.ID=R.TIPO_EVALUADOR_ID

						WHERE 
							R.TIPO_RESPUESTA	='C'
						AND R.ID_EVALUACION		=$id_evaluacion
						AND R.ID_COMPORTAMIENTO	=$id_competencia

						GROUP BY
						ISNULL(E.NOMBRE,'EVALUADO') 

						ORDER BY
						ISNULL(E.NOMBRE,'EVALUADO')");

		$tabla='
						<table border="0" class="table table-sm" cellpadding="4" width="100%"> ';
			
		$total_linas=0;
		$suma_calificacion=0;
				
		while($r=mssql_fetch_array($exec)){
					
					$suma_calificacion=$suma_calificacion+$r["CALIFICACION"];
					$total_linas++;
					
					$tabla.='<tr>
								<td >'.utf8_encode($r["TIPO_EVALUADOR"]).'</td>
								<td  >'.$r["CALIFICACION"].'</td>
							</tr>';
					
		}
				
		$tabla.='<tr>
							<td class="bg-info text-white"><b>Total calificación comportamiento</b></td>
							<td class="bg-info text-white">'.round( $suma_calificacion/$total_linas,2 ).'</td>
							
						</tr>
						<tr>
							<td  style="font-size:23px;"></td>
							<td  style="font-size:23px;"></td>
						</tr>';
				
								
		$tabla.='</table>';
		return $tabla;
				
}



switch($_POST["op"]){
		
	case "compotencias_oficinas":
	$numero			=$_POST["numero"];
	$oficina		=$_POST["oficina"];
	$tipo='C';
	$rol =$_POST["rol"];
		

	$sp  = mssql_init('P_RTE_RESULTADOS_ENCUESTAS_OFICINA');
		   mssql_bind($sp, '@NUMERO_ENCUESTA', 	$numero, 	SQLINT4, 	false, false);	
		   mssql_bind($sp, '@TIPO_COMPETENCIA', $tipo, 		SQLVARCHAR, false, false);
		   mssql_bind($sp, '@OFICINA', 			$oficina, 	SQLVARCHAR, false, false);	
		   mssql_bind($sp, '@ROL', 				$rol, 		SQLINT4, false, false);
	$r_encabezado = mssql_execute($sp);
	
	if((mssql_num_rows($r_encabezado))==0){
	  echo '<div class="alert alert-danger">Sin resultados...</div>';	 return;
	}
	$des=$_POST["des_oficina"];
	if($_POST["rol"]>0){
		$des=' POR ROL '.$_POST["des_rol"];	
	}
	echo '<p  style="color:#3E50B4;text-align:center;font-size:30px;"><b>RESULTADOS '.$des.'</b></p>';

	renderTble($r_encabezado,$tipo);
	conectar();
		
	$tipo='E';


	$sp1  =mssql_init('P_RTE_RESULTADOS_ENCUESTAS_OFICINA');
		   mssql_bind($sp1, '@NUMERO_ENCUESTA', $numero, 	SQLINT4, 	false, false);	
		   mssql_bind($sp1, '@TIPO_COMPETENCIA',$tipo, 		SQLVARCHAR, false, false);
		   mssql_bind($sp1, '@OFICINA', 		$oficina, 	SQLVARCHAR, false, false);
		   mssql_bind($sp1, '@ROL', 			$rol, 		SQLINT4, false, false);
	$r_encabezado1 = mssql_execute($sp1);
		
	if((mssql_num_rows($r_encabezado))==0){
	  echo '<div class="alert alert-danger">Sin resultados...</div>';	 return;
	}
	renderTble($r_encabezado1,$tipo);

	break;
	case "compotencias_organizacion":
	$numero			=$_POST["numero"];
	$oficina		=$_POST["oficina"];
	$tipo			='C';
    $rol 			=$_POST["rol"];
	

	$sp  = mssql_init('P_RTE_RESULTADOS_ENCUESTAS_ORG');
		   mssql_bind($sp, '@NUMERO_ENCUESTA', 	$numero, 	SQLINT4, 	false, false);	
		   mssql_bind($sp, '@TIPO_COMPETENCIA', $tipo, 		SQLVARCHAR, false, false);
		   mssql_bind($sp, '@ORG', 				$oficina, 	SQLVARCHAR, false, false);
		   mssql_bind($sp, '@ROL', 				$rol, 		SQLVARCHAR, false, false);	
	$r_encabezado = mssql_execute($sp);

	if((mssql_num_rows($r_encabezado))==0){
	  echo '<div class="alert alert-danger">Sin resultados...</div>';	 return;
	}
	$des=$_POST["des_oficina"];
	if($_POST["rol"]>0){
		$des=' POR ROL '.$_POST["des_rol"];	
	}
	echo '<p  style="color:#3E50B4;text-align:center;font-size:30px;"><b>RESULTADOS '.$des.'</b></p>';
	renderTble($r_encabezado,$tipo);
	conectar();
		
	$tipo='E';


	$sp1  =mssql_init('P_RTE_RESULTADOS_ENCUESTAS_ORG');
		   mssql_bind($sp1, '@NUMERO_ENCUESTA',	 	$numero, 	SQLINT4, 	false, false);	
		   mssql_bind($sp1, '@TIPO_COMPETENCIA', 	$tipo, 		SQLVARCHAR, false, false);
		   mssql_bind($sp1, '@ORG', 				$oficina, 	SQLVARCHAR, false, false);
		   mssql_bind($sp1,  '@ROL', 				$rol, 		SQLVARCHAR, false, false);	
	$r_encabezado1 = mssql_execute($sp1);
		
	if((mssql_num_rows($r_encabezado))==0){
	  echo '<div class="alert alert-danger">Sin resultados...</div>';	 return;
	}
		
	renderTble($r_encabezado1,$tipo);
		
		
		
   break;
   case "detalle_encuestas":

	 $numero =$_POST["numero"];
	 $oficina=$_POST["oficina"];
		
	 $sp3  =  mssql_init('P_COMPORTAMIENTOS_POR_ENCUESTA_OFICINA');
			  mssql_bind($sp3, '@ID_EVALUACION', 	$numero,  SQLINT4, 	  false, false);
		      mssql_bind($sp3, '@OFICINA', 			$oficina, SQLVARCHAR, false, false);
	 $r_encabezado3 = mssql_execute($sp3);	
	
	$competencia='';
	$tipo_competencia='';
	$index=1;
	$html='';	  
	$html.='
			<h4 class="text-center" style="color:#3E50B4;text-align:center;font-size:30px;">
			    <b>Resultados de Comportamientos</b>
			</h4> ';
			  
	while($d=mssql_fetch_array($r_encabezado3)){
				  
		if($tipo_competencia!=$d["TIPO_COMPETENCIA"]){ 
			$tipo_competencia=$d["TIPO_COMPETENCIA"];
		}
				  
	    if($competencia!=$d["COMPETENCIA"]){
					
			$html.=' <p class="alert alert-primary">
								<b>'.utf8_encode($d["COMPETENCIA"]).'</b>
					</p>'; 
					 
			$competencia=$d["COMPETENCIA"];
					  
		 }
	
		  $html.='<br><p class="bg-light text-dark"><b>'.$index.'-'.utf8_encode($d['COMPORTAMIENTO']).'</b></p>
					'.obtenerCalificaciones($numero,
													$d["ID_COMPORTAMIENTO"]).'';
		$index++;		  
	  }
		
		echo $html;

   break;
}

?>