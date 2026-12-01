<?php
include('funciones.php');
session_start();
conectar();
switch($_POST['op']){
	 
	case "auto"	:
		// Parámetro de búsqueda
		$parametro = $_POST["filtro"];
		$oficina   = $_POST["oficina"];  
		$id_prog   = $_POST["id_prog"];
		// Divide el parámetro en partes
		$palabras = explode(' ', $parametro);

		// Construye la consulta SQL
		$sql = "SELECT top 50 
		u.id,
		u.login,
		upper(u.nombres) 	as nombres,
		upper(u.apellidos) 	as apellidos , 
		upper(pr.proceso) 	as proceso,
		u.login+'  '+u.nombres+'  '+u.apellidos + '(' + pr.proceso +')' as value 
		FROM t_usuarios u
		left join T_HUM_PROCESOS_USUARIOS 	p 	on p.id_usuario =u.id
		left join t_hum_procesos 			pr 	on pr.id		=p.id_proceso
		left join T_HUM_CARGOS_USUARIOS 	c 	on c.id_usuario =u.id
		left join t_hum_cargos 				cr 	on cr.id		=c.id_cargo
		WHERE u.estado='A' and u.roles_id not in(9,10,25,74,110,111,121) and ";
		
		foreach ($palabras as $indice => $palabra) {
			$sql .= "( u.nombres LIKE '%$palabra%' OR";
			$sql .= " u.apellidos LIKE '%$palabra%' OR";
			$sql .= " pr.proceso LIKE '%$palabra%' OR";
			$sql .= " cast(identificacion as varchar) LIKE '%$palabra%' OR";
			$sql .= " u.login LIKE '%$palabra%' )";

			// Agrega "AND" si no es la última palabra
			if ($indice < count($palabras) - 1) {
				$sql .= " AND";
			}
		}
		
		if($oficina!='0'){
			$sql.="  AND  U.OFICINA_VENTAS='".$oficina."'";
		}
		
		if($id_prog!='' && $id_prog!='0'){
			$sql.=" AND U.ID NOT IN(  SELECT participante FROM T_HUM_PARTICIPANTES_PROG_REUNIONES WHERE ID_PROG='$id_prog' )";
		}
		
		$sql.=" ORDER BY U.NOMBRES DESC";
	
		// Ejecuta la consulta
		$resultado = GenerarArray($sql,'');
		echo  json_encode($resultado);

	break;
	case "cargar_procesos":
		
		echo  json_encode(GenerarArray("select id,proceso from t_hum_procesos order by proceso",''));
		
	break;
	case "validar_fecha":
		$fecha1 = $_POST["fecha"];
		$fecha2 = date("d-m-Y");

		// Convierte las fechas a un formato numérico para comparar
		$timestamp_fecha1 = strtotime($fecha1);
		$timestamp_fecha2 = strtotime($fecha2);

		// Compara las fechas
		if ($timestamp_fecha1 < $timestamp_fecha2) {
			echo  json_encode(array(
			  'valida'=>false,
			  'actual'=> $timestamp_fecha1 == $timestamp_fecha2
			));
			return;
		} 
			echo  json_encode(array(
			  'valida'=>true,
			  'actual'=> $timestamp_fecha1 == $timestamp_fecha2
			));
	break;
	case "I":
		
		try{
			$fields					=$_POST;
			$fields["usuario_id"]	=$_SESSION["ses_Id"];
			$fields["estado"]	  	='A';
			$fields["id"]       	=generarId();
			$objetivos 		=$_POST["objetivos"];
			$participantes=[];
			$procesos=[];
			
			if(isset($_POST["usuarios"])){
				$participantes 	=$_POST["usuarios"];
				unset($fields['usuarios']);
			}
			if(isset($_POST["procesos"])){
				$procesos 		=$_POST["procesos"];
				unset($fields['procesos']);
			}
			
			unset($fields['objetivos']);
			$timestamp = strtotime($fields["fecha_reunion"]);
			$fields["fecha_reunion"] = date('m-d-Y', $timestamp);
			$returnId = trim(insertWhidthReturnId($fields,'t_hum_programacion_reuniones',false));

			if(strlen($returnId)==10){

				//inserto los objetivos 
				if(count($objetivos)>0){

					foreach($objetivos as $obj){
						$insertObj =mssql_query("insert into t_hum_objetivos_prog_reuniones(objetivo,id_prog) values('".trim($obj)."','$returnId')");
						//echo  "insert into t_hum_objetivos_prog_reuniones(objetivo,id_prog) values('$obj','$returnId')";
					}
				}
				//inserto lo participantes 
				if(count($participantes)>0){

					foreach($participantes as $par){
						$insertPart =mssql_query("insert into t_hum_participantes_prog_reuniones(participante,id_prog) values($par,'$returnId')");
					}
				}
				//inserto los procesos 
				if(count($procesos)>0){

					foreach($procesos as $pro){
						$insertPro =mssql_query("insert into t_hum_procesos_prog_reuniones(proceso,id_prog) values($pro,'$returnId')");
					}
				}
			echo  json_encode(
				array(
					'ok'=>true,
					'id'=>$returnId
				)
			);				
				
		 }else{
				echo  json_encode(
					array(
						'ok'=>true,
						'id'=>0,
						'error'=>'No se puedo guardar la reunion'
					)
				);
			}
			
		}catch(Exception $e){
			echo  json_encode(
				array(
					'ok'=>true,
					'id'=>0,
					'error'=>$e->getMessage()
				)
			);	
		}
	mssql_close();
	break;
	case "U":
		
		$fields =$_POST;
		//print_r($fields);
		$fields["condicion"]=substr($fields["condicion"],0,1);
		$result =update ('t_hum_programacion_reuniones', $fields, $fields["id"]);
		
		if($result){
			echo  json_encode(
				array(
					'ok'=>true,
					'mensaje'=>'Se actualizaron correctamente los datos'
				)
			);		
		}else{
			echo  json_encode(
				array(
					'ok'=>false,
					'mensaje'=>'Error al actualizar los datos'
				)
			);		
		}
		
	break;
	case  "cargar-usuarios-procesos":
		
		$oficina  =$_POST["oficina"];
		
		$procesos =$_POST["proceso_id"];
	

		$sql="SELECT DISTINCT
					U.id,
					U.nombres+' '+U.apellidos as nombres,
					PR.proceso
					FROM T_HUM_PROCESOS_USUARIOS P
					INNER JOIN T_USUARIOS 				U   ON U.ID 		=P.ID_USUARIO
					LEFT  JOIN T_HUM_PROCESOS_USUARIOS 	X 	ON X.ID_USUARIO =U.ID
					LEFT  JOIN T_HUM_PROCESOS 			PR 	ON PR.ID		=X.ID_PROCESO
					WHERE P.ID_PROCESO in($procesos) ";
			
		if($oficina!='0'){
			$sql.=" AND U.OFICINA_VENTAS ='".$oficina."'";	 
		}
		$sql.="
			order by
			PR.proceso,U.nombres+' '+U.apellidos";

		$usuarios =GenerarArray($sql,''); 

		echo  json_encode($usuarios);
	break;
	//consulta los eventos creados 
	//conslta los eventos donde soy invitado y que no han sido cerrado 
	case "cargar_eventos":
		
		$idUserSession  =$_SESSION["ses_Id"];
		$fechaStart 	=$_POST["fechaStart"];
		$fechaEnd 		=$_POST["fechaEnd"];
		$grid 			=trim($_POST["grid"]);
		
		if($fechaStart!='' && $fechaEnd!=''){
			$fechaDateTimeStart = DateTime::createFromFormat('d-m-Y', $fechaStart);
			$fechaStart 		= $fechaDateTimeStart->format('m-d-Y');

			$fechaDateTimeEnd 	= DateTime::createFromFormat('d-m-Y', $fechaEnd);
			$fechaEnd 			= $fechaDateTimeEnd->format('m-d-Y');			
		}else{
		     $fechaDateTimeStart = DateTime::createFromFormat('d-m-Y', '01-'.date("m").'-'.date("Y"));
			 $fechaStart 		= $fechaDateTimeStart->format('m-d-Y');
			 $fechaDateTimeEnd 	= DateTime::createFromFormat('d-m-Y',  date("t-m-Y"));
	
			 $fechaEnd 			= $fechaDateTimeEnd->format('m-d-Y');
		}

		
		$sql="
			select 
			p.id,
            p.color,
            p.cumplio_objetivos,
            p.estado,
            p.fecha_creacion,
            p.fecha_reunion,
            p.hora_inicial,
            p.hora_final,
            p.id_temp,
            p.oficina,
            UPPER(p.tema) as tema,
            p.tipo,
            p.usuario_id,
			u.nombres+ '  '+u.apellidos as capacitador,
 			datediff(minute,
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_inicial as varchar), 23)),
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_final   as varchar), 23)) 
					) as min,
		 	datediff(minute,
					GETDATE(),
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_final   as varchar), 23)) 
				) as min_faltantes
			from t_hum_programacion_reuniones p
			inner join t_usuarios u on u.id=p.usuario_id  
			where isnull(p.id,'')<>'' and cast(p.fecha_reunion as date) between cast('$fechaStart' as date) and cast('$fechaEnd' as date)
			";
		/*
		switch($grid){
			case "multiMonthYear"://debe buscar por el año
				$sql.=" and year(p.fecha_reunion)=$ano ";
			break;
			case "dayGridMonth"://debe buscar por el mes y anño
				$sql.=" and  month(p.fecha_reunion)=$mes and year(p.fecha_reunion)=$ano ";
			break;
			case "timeGridWeek"://busca el dia en el mes y el año
				$sql.=" and  month(p.fecha_reunion)=$mes and year(p.fecha_reunion)=$ano and day(p.fecha_reunion)=$dia";
			break;
		}*/
		 $sql.="
			
			UNION 
			select 
			p.id,
            p.color,
            p.cumplio_objetivos,
            p.estado,
            p.fecha_creacion,
            p.fecha_reunion,
            p.hora_inicial,
            p.hora_final,
            p.id_temp,
            p.oficina,
            UPPER(p.tema) as tema,
            p.tipo,
            p.usuario_id,
			UPPER(u.nombres+ '  '+u.apellidos) as capacitador ,
 			datediff(minute,
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_inicial as varchar), 23)),
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_final   as varchar), 23)) 
					) as min,
		 	datediff(minute,
					GETDATE(),
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_final   as varchar), 23)) 
				) as min_faltantes
			from t_hum_programacion_reuniones p
			inner join t_usuarios u on u.id=p.usuario_id 
			where  p.id in(
				select distinct id_prog from t_hum_participantes_prog_reuniones g 
				where g.participante=$idUserSession
			)
			and  cast(p.fecha_reunion as date) between cast('$fechaStart' as date) and cast('$fechaEnd' as date)
		";

		echo  json_encode(GenerarArray($sql,''));
		
	break;
		
	case "listar_eventos_historia":	

	    $fechaStar			= $_POST["fecha_inicial"];
		$fecha_inicial 		= DateTime::createFromFormat('Y-m-d', $fechaStar);
		$fecha_inicial 		= $fecha_inicial->format('m-d-Y');
	    $fechaEnd			= $_POST["fecha_final"];
		$fecha_final 		= DateTime::createFromFormat('Y-m-d', $fechaEnd);
		$fecha_final 		= $fecha_final->format('m-d-Y');	
		
		$clase_reunion      =$_POST["clase_reunion"];
		$con_pendientes     =$_POST["con_pendientes"];
		$idUserSession      =$_SESSION["ses_Id"];
		$roles_id           =$_SESSION["ses_RolesId"];

		
		
		$sql="
			select 
			p.id,
            p.color,
            p.cumplio_objetivos,
            p.estado,
            p.fecha_creacion,
            p.fecha_reunion,
            p.hora_inicial,
            p.hora_final,
            p.id_temp,
            p.oficina,
            UPPER(p.tema) as tema,
            t.tipo,
            p.usuario_id,
			case when p.condicion='P' then 'Programada' else 'Imprevista' end as condicion,
			u.nombres+ '  '+u.apellidos as capacitador,
 			datediff(minute,
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_inicial as varchar), 23)),
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_final   as varchar), 23)) 
					) as min,
			compromisos=(
				select count(*) from T_HUM_COMPROMISOS_REUNIONES where id_prog_origen=p.id ";
		if($roles_id!=1){
			$sql.=" and responsable=".$idUserSession;
		}
		$sql.=
			"
			),
			objetivos=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id 
			),
			objetivos_no_calcanzados=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id and cumplio=1
			),
			objetivos_aceptables=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id and cumplio=2
			),
			objetivos_alcanzados=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id and cumplio=2
			),
			participantes =isnull((select count(*) from T_HUM_PARTICIPANTES_PROG_REUNIONES where id_prog =p.id ),0),
			procesos = isnull( (select count(*) from T_HUM_PROCESOS_PROG_REUNIONES where id_prog=p.id) ,0)
			from t_hum_programacion_reuniones p
			inner join t_usuarios 			u on u.id=p.usuario_id
			inner join t_hum_tipo_reuniones t on t.id=p.tipo
			
			where isnull(p.id,'')<>'' 
			and cast(p.fecha_reunion as date) between cast('$fecha_inicial' as date) and cast('$fecha_final' as date)
			";
		
		if($clase_reunion!='0'){
			$sql.=" and p.tipo=".$clase_reunion;
		}
		 $sql.="
			
			UNION 
			select 
			p.id,
            p.color,
            p.cumplio_objetivos,
            p.estado,
            p.fecha_creacion,
            p.fecha_reunion,
            p.hora_inicial,
            p.hora_final,
            p.id_temp,
            p.oficina,
            UPPER(p.tema) as tema,
            t.tipo,
            p.usuario_id,
			case when p.condicion='P' then 'Programada' else 'Imprevista' end as condicion,
			UPPER(u.nombres+ '  '+u.apellidos) as capacitador ,
 			datediff(minute,
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_inicial as varchar), 23)),
					CONVERT(DATETIME, LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_final   as varchar), 23)) 
					) as min,
	       compromisos=(
				         select count(*) from T_HUM_COMPROMISOS_REUNIONES where id_prog_origen=p.id ";
						if($roles_id!=1){
							$sql.=" and responsable=".$idUserSession;
						}
  $sql.="),
            objetivos=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id 
			),
			objetivos_no_calcanzados=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id and cumplio=1
			),
			objetivos_aceptables=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id and cumplio=2
			),
			objetivos_alcanzados=(
				select count(*) from T_HUM_OBJETIVOS_PROG_REUNIONES where id_prog=p.id and cumplio=3
			),
			participantes =isnull((select count(*) from T_HUM_PARTICIPANTES_PROG_REUNIONES where id_prog =p.id ),0),
			procesos = isnull( (select count(*) from T_HUM_PROCESOS_PROG_REUNIONES where id_prog=p.id) ,0)
			from t_hum_programacion_reuniones p
			inner join t_usuarios 			u on u.id=p.usuario_id 
			inner join t_hum_tipo_reuniones t on t.id=p.tipo
			where isnull(p.id,'')<>''  
			and cast(p.fecha_reunion as date) between cast('$fecha_inicial' as date) and cast('$fecha_final' as date)
			and p.id in(
				select distinct id_prog from t_hum_participantes_prog_reuniones g 
				where g.participante=$idUserSession
			)
		";
		if($clase_reunion!='0'){
			$sql.=" and p.tipo=".$clase_reunion;
		}
		$reuniones= GenerarArray($sql,'');
		//hago los filtros 
		echo  json_encode($reuniones);
		
	break;	
	case "cargar_evento_id":
		
		$id=$_POST["id"];
		$idUser=$_SESSION["ses_Id"];
		//datos generales
		$datos_generales=GenerarArray("			
		   select 
		    datediff(minute,
					getdate(),
					CONVERT(DATETIME, 
							LEFT(  cast(p.fecha_reunion as varchar)+' '+cast(p.hora_inicial as varchar), 23)
							) 
					) as horas_faltantes,
		    CONVERT(DATETIME, LEFT( cast(p.fecha_reunion as varchar)+' '+cast(p.hora_inicial as varchar) ,23)) as fecha_hora,
			p.id,
            p.color,
            p.cumplio_objetivos,
            p.estado,
            p.fecha_creacion,
            p.fecha_reunion,
            p.hora_inicial,
            p.hora_final,
            p.id_temp,
            p.oficina,
            UPPER(p.tema) as tema,
            p.tipo,
            p.usuario_id,
			UPPER(u.nombres+ '  '+u.apellidos) as capacitador ,
			case when p.usuario_id = $idUser then 'S' else 'N' end as es_propietario,
			t.id as clase_reunion,
			p.condicion,
			p.link_teans,
			p.archivo
			from t_hum_programacion_reuniones p
			inner join t_hum_tipo_reuniones  t on t.id=p.tipo 
			inner join t_usuarios u on u.id=p.usuario_id  
			where p.id='$id'",'');
		
		$participantes 	= GenerarArray("
		select 
		p.id,
		p.participante as id_participante,
		u.nombres+ ' '+u.apellidos as nombres,
		p.id_prog,
		ch.proceso
		from 
		t_hum_participantes_prog_reuniones p
		inner join t_usuarios 				u on u.id		 =p.participante
		left  join t_hum_procesos_usuarios 	c on c.id_usuario=p.participante
		left  join t_hum_procesos 			ch on ch.id		 =c.id_proceso
		where id_prog='$id'",'');
		$objetivos		= GenerarArray("select 
										r.id,
										r.objetivo,
										r.id_prog,
										isnull(r.cumplio,-1) as cumplio ,
										isnull(((r.id_nprog)),'') as id_nprog,
										isnull(p.tema,'') as tema_proxima,
										isnull(p.fecha_reunion,'') as fecha_proxima,
										fecha_proxima_reunion=isnull((
										select top 1
										  cast(r.fecha_reunion as varchar)+' '+r.tema
										from t_hum_programacion_reuniones r 
										where cast(r.fecha_reunion as date)>cast(getdate() as date) and r.tipo=p.tipo
										order by r.fecha_reunion asc
										),'NA')
										from t_hum_objetivos_prog_reuniones r
										left join t_hum_programacion_reuniones p on p.id=r.id_nprog
										where id_prog='$id' and anulado=0 ",'');
		$procesos		= GenerarArray("select 
										p.id,
										p.proceso as id_proceso,
										p.id_prog,
										isnull(x.proceso,'NA') as des_proceso
										from t_hum_procesos_prog_reuniones p 
										left join t_hum_procesos x on x.id=p.proceso
										where id_prog='$id'",'');
		
		echo  json_encode(array(
			'data_general'	=>$datos_generales,
			'participantes'	=>$participantes,
			'objetivos'		=>$objetivos,
			'procesos'		=>$procesos
		));
		
		
	break;
	case "eliminar_objetivo":
		$id    =$_POST["id"];
		$estado   =GenerarArray(" select isnull(cumplio,-1) as estado from t_hum_objetivos_prog_reuniones where id='$id' ",'');
		
		if($estado[0]["estado"]!='-1' && $estado[0]["estado"]!='0'){
			echo  json_encode(array(
				'ok'	 =>false,
				'mensaje'=>'No se puede eliminar un objetivo que ya ha cambiado su estado!'
			));
			return ;
		}
		
		$delete=mssql_query("update t_hum_objetivos_prog_reuniones set anulado=1 where id=".$id);
		
		if($delete){
			echo  json_encode(array(
				'ok'	 =>true,
				'mensaje'=>'Se elimino correctamente el registro!'
			));
		}else{
			echo  json_encode(array(
				'ok'	 =>false,
				'mensaje'=>'Error al eliminar el registro!'
			));	
		}
	break;
	case "eliminar_usuario":
		$id    =$_POST["id"];
		$delete=mssql_query("delete from t_hum_participantes_prog_reuniones where id=".$id);
		
		if($delete){
			echo  json_encode(array(
				'ok'	 =>true,
				'mensaje'=>'Se elimino correctamente el registro!'
			));
		}else{
			echo  json_encode(array(
				'ok'	 =>false,
				'mensaje'=>'Error al eliminar el registro!'
			));	
		}
	break;
	case "evento_proceso":
    $idUser=$_SESSION["ses_Id"];
	
	$top =1;
	$proximos=0;
		
	if(isset($_POST["top"])){
		$top=$_POST["top"];
	}
		
	if(isset($_POST["proximos"])){
		$proximos = $_POST["proximos"];
	}	
		
	$sql= "
				SELECT TOP $top
				UPPER(P.TEMA) AS tema,
				P.ID AS id,
				GETDATE() AS actual,
				DATEDIFF(MINUTE,
					
					CONVERT(DATETIME, 
							LEFT(  CAST(P.FECHA_REUNION AS VARCHAR)+' '+CAST(P.HORA_INICIAL AS VARCHAR), 23)
							) ,
					GETDATE()
				) AS min_trasncurridos,
				DATEDIFF(MINUTE,
					
					CONVERT(DATETIME, 
							LEFT(  CAST(P.FECHA_REUNION AS VARCHAR)+' '+CAST(P.HORA_FINAL AS VARCHAR), 23)
							),
					GETDATE()
	
				) AS min_faltantes,
				CAST(P.FECHA_REUNION AS VARCHAR)+' '+CAST(P.HORA_FINAL AS VARCHAR) AS fecha_armada,
				UPPER(U.NOMBRES+' '+U.APELLIDOS) AS capacitador,
				P.estado ,
				t.tipo ,
				p.fecha_reunion,
				t.color ,
				t.icono,
				p.hora_inicial
				FROM t_hum_programacion_reuniones p
				INNER JOIN T_USUARIOS 			U ON U.ID = P.USUARIO_ID
				INNER JOIN T_HUM_TIPO_REUNIONES T ON T.ID = P.TIPO
				WHERE (P.USUARIO_ID=$idUser OR P.ID IN(
						select distinct id_prog from t_hum_participantes_prog_reuniones g 
						where g.participante=$idUser
				) ) "; 
		if($proximos>0){
			$sql.=" 
				/*AND DATEDIFF(MINUTE,
					CONVERT(DATETIME, 
							LEFT(  CAST(P.FECHA_REUNION AS VARCHAR)+' '+CAST(P.HORA_INICIAL AS VARCHAR), 23)
							) ,
					GETDATE()
				)<=0 AND */
				
				/*AND CAST (
							 LEFT(  CAST(P.FECHA_REUNION AS VARCHAR)+' '+CAST(P.HORA_INICIAL AS VARCHAR), 23)
							 AS DATETIME
						 ) >=CAST(GETDATE() AS DATETIME)   */
				AND
					  CAST(GETDATE() AS DATETIME)<=  
				      CAST(
						    LEFT(  CAST(P.FECHA_REUNION AS VARCHAR)+' '+CONVERT(VARCHAR(5),P.HORA_FINAL,108), 23)
						  AS DATETIME
						)
			";
		}else{
			$sql.=" AND CAST(P.FECHA_REUNION AS DATE)=CAST(GETDATE() AS DATE) ";
		}				 
		
							 
		$sql.="	AND P.ESTADO='A'
				ORDER BY 
				CAST(P.FECHA_REUNION AS VARCHAR)+' '+CAST(P.HORA_INICIAL AS VARCHAR) DESC
				
			";
	//	echo  $sql;
	$reuniones=GenerarArray($sql,'');
		
	 echo  json_encode($reuniones);
	break;
	case "s_compromisos_entradas": //recuera los compromisos de una reunion 
		$id_prog =$_POST["id_prog"];
		
		$sql="
			SELECT 
			C.RESPONSABLE AS id_responsable,
			C.ID as id_compromiso,
			C.compromiso,
			C.fecha_entrega,
			U.NOMBRES+' '+U.APELLIDOS AS responsable,
			R.tema as tema_origen,
			R.fecha_reunion as fecha_origen ,
			isnull(C.ESTADO,'') as estado,
			CASE WHEN isnull(C.ESTADO,'')<>'' THEN 
			   CASE WHEN C.ESTADO='S' THEN 'Cumplio' ELSE 'No cumplio' END
			ELSE
			   'SIN DEFINIR'
			END des_estado
			FROM T_HUM_COMPROMISOS_REUNIONES C
			INNER JOIN T_HUM_PROGRAMACION_REUNIONES R  ON R.ID 	=C.ID_PROG_ORIGEN
			INNER JOIN T_HUM_PROGRAMACION_REUNIONES R2 ON R2.ID	=C.ID_PROG_DESTINO
			INNER JOIN T_USUARIOS 					U  ON U.ID	=C.RESPONSABLE
			WHERE C.ID_PROG_DESTINO='$id_prog'
		";
		echo  json_encode(GenerarArray($sql,''));
	break;
	case "update_estado_compromiso":
		$id_compromiso  =$_POST["id_compromiso"];
		$estado 		=$_POST["estado"];
		$update =mssql_query("UPDATE T_HUM_COMPROMISOS_REUNIONES SET ESTADO='$estado' WHERE ID=$id_compromiso");
		
		if($update){
			echo  json_encode(array(
				'ok'=>true
			));
		}else{
			echo  json_encode(array(
				'ok'=>false
			));	
		}
	break;
	case "update_fecha_reunion":
		$id 		=$_POST["id"];
		$fecha		=$_POST["fecha"];
		list($dia, $mes, $ano) = explode('-', $fecha);
		// Crea un nuevo objeto DateTime con el formato 'Y-m-d'
		$nueva_fecha = new DateTime("$ano-$mes-$dia");
		// Obtiene la fecha en el formato 'm-d-Y'
		$fecha_formateada = $nueva_fecha->format('m-d-Y');
		$update =mssql_query("update t_hum_programacion_reuniones set fecha_reunion =cast('".$fecha_formateada."' as date) where id='".$id."' ");
		
		if($update){
			echo  json_encode(array(
				'ok'=>true,
			));
		}else{
			echo  json_encode(array(
				'ok'=>false,
			));		
		}
		
	break;
	case "D":
		$id =$_POST["id"];
		$sql=mssql_query(" delete from t_hum_programacion_reuniones where id='$id'");
		
		if($sql){
			//eliminar objetivos
			$del_obj =mssql_query("delete from t_hum_objetivos_prog_reuniones where id_prog='$id'");
			
			$del_proc =mssql_query("delete from T_HUM_PROCESOS_PROG_REUNIONES where id_prog='$id'");
			
			$del_par =mssql_query("delete from T_HUM_PARTICIPANTES_PROG_REUNIONES where id_prog='$id'");
			
			echo  json_encode(array(
				'ok'=>true
			));
		}else{
						
			echo  json_encode(array(
				'ok'=>false
			));
		}
	break;
		
	case "insert-participante":
		$id_prog 		=trim($_POST["id_prog"]);
		$participante   =$_POST["participante"];
		
		$insert =mssql_query("insert into T_HUM_PARTICIPANTES_PROG_REUNIONES(participante,id_prog) values($participante,'$id_prog')");
		
		if($insert){
			$sql   = "SELECT @@IDENTITY as last_id";
			$query = mssql_query($sql);
    		$row   = mssql_fetch_array($query);
    		$lastInsertId = $row['last_id'];
			
			//consulto de el participante agregado
			$participante 	= GenerarArray("
			select 
			p.id,
			p.participante as id_participante,
			u.nombres+ ' '+u.apellidos as nombres,
			p.id_prog,
			ch.proceso,
			u.id as id_usuario
			from 
			t_hum_participantes_prog_reuniones p
			inner join t_usuarios 				u on u.id		 =p.participante
			left  join t_hum_procesos_usuarios 	c on c.id_usuario=p.participante
			left  join t_hum_procesos 			ch on ch.id		 =c.id_proceso
			where p.id='$lastInsertId'",'');
			
			echo json_encode(array(
				'ok'				=>true,
				'id'				=>$lastInsertId,
				'id_usuario'		=>$participante[0]["id_usuario"],
				'id_participante'	=>$participante[0]["id_participante"],
				'nombres'			=>utf8_encode($participante[0]["nombres"]),
				'proceso'			=>utf8_encode($participante[0]["proceso"]),
			));
		}else{
			echo json_encode(array(
				'ok'=>false,
				'id'=>0,
				'nombres'=>'',
				'proceso'=>''
			));	
		}
	break;
	case "insert-objetivos":
		$id_prog 	=trim($_POST["id_prog"]);
		$objetivo	=trim($_POST["objetivo"]);
		
		$insert =mssql_query("insert into T_HUM_OBJETIVOS_PROG_REUNIONES(objetivo,id_prog) values('$objetivo','$id_prog')");
		
		if($insert){
			$sql = "SELECT @@IDENTITY as last_id";
			$query = mssql_query($sql);
    		$row = mssql_fetch_array($query);
    		$lastInsertId = $row['last_id'];
			echo json_encode(array(
				'ok'=>true,
				'id'=>$lastInsertId
			));
		}else{
			echo json_encode(array(
				'ok'=>false,
				'id'=>$lastInsertId
			));	
		}
	break;
	case "proximas":
		$tipo=$_POST["tipo"];
		$sql="
			select top 10
			  r.color,
			  r.id,
			  r.color,
			  r.fecha_reunion,
			  r.hora_inicial,
			  r.hora_final,
			  r.tema,
			  u.nombres+' '+u.apellidos as organizador,
			  x.tipo
			from t_hum_programacion_reuniones r 
			inner join t_usuarios           u on u.id=r.usuario_id
			inner join t_hum_tipo_reuniones x on x.id=r.tipo
			where cast(r.fecha_reunion as date)>cast(getdate() as date) and r.tipo=$tipo
			order by r.fecha_reunion asc
		";
		
		$result =GenerarArray($sql,'');
		
		echo  json_encode($result);
		
	break;
	case "insert_compromisos":
		$compromisos	=array();
		$fecha_entrega  =trim($_POST["fecha_entrega"]);
		$responsable    =$_POST["responsable"];
		$idProgOrigen 	=trim($_POST["idProgOrigen"]);
		$idProgDestino 	=trim($_POST["idProgDestino"]);
		$compromiso     =trim($_POST["compromiso"]);

		$sql=mssql_query("insert t_hum_compromisos_reuniones(compromiso,fecha_entrega,id_prog_origen,id_prog_destino,responsable) 
		      values('$compromiso',CAST('".$fecha_entrega."' AS DATE),'$idProgOrigen','$idProgDestino',$responsable)");
		
		if($sql){

		// Obtiene el último ID insertado
		$sql = "SELECT @@IDENTITY as last_id";
			
		$query = mssql_query($sql);
		$row   = mssql_fetch_array($query);
    	$lastInsertId = $row['last_id'];
			
			echo  json_encode(array(
				'ok'=>true,
				'id'=>$lastInsertId
			));			
		}else{
			echo  json_encode(array(
				'ok'=>false,
				'id'=>0
			));		
		}

	
	break;
	case "updateEstadoObj":
		$estado	  =$_POST["estado"];
		$id	  	  =$_POST["id"];
		$id_nprog =$_POST["id_nprog"];
		$tipo	  =$_POST["tipo"];
		$objetivo =$_POST["objetivo"];
		$id_prog  =$_POST["id_prog"];
		//obtengo el id de la proxima reunion 
		print_r($_POST);
	
		if($estado!='3'){
		
			$nEvent=GenerarArray("
				select top 1
				  r.id,
				  r.fecha_reunion,
				  r.tema
				from t_hum_programacion_reuniones r 
				where cast(r.fecha_reunion as date)>cast(getdate() as date) and r.tipo=$tipo
				order by r.fecha_reunion asc
			   ",'');

			
			if(count($nEvent)>0){
 				$update=mssql_query("UPDATE T_HUM_OBJETIVOS_PROG_REUNIONES SET CUMPLIO=".$estado.",ID_NPROG='".$nEvent[0]["id"]."' WHERE ID=$id");
			
				$inset =mssql_query("INSERT 
						INTO T_HUM_OBJETIVOS_PROG_REUNIONES(OBJETIVO,ID_PROG)
						VALUES('".$objetivo."','".$nEvent[0]["id"]."') "); 
			}else{
				$sql  = "UPDATE T_HUM_OBJETIVOS_PROG_REUNIONES SET CUMPLIO=".$estado.",ID_NPROG=NULL WHERE ID=$id";
				$exec = mssql_query($sql);	
			}			
			
			 echo  json_encode(
			 	array(
					'ok'=>true,
					'mensaje'=>'Se actualizo correctamente el registro',
					'proximo_evento'=>$nEvent
				)
			 );
			return ;
		}
		
		$sql  = "UPDATE T_HUM_OBJETIVOS_PROG_REUNIONES SET CUMPLIO=".$estado.",ID_NPROG=NULL WHERE ID=$id";

		$exec = mssql_query($sql);
		
		if($exec){
			echo  json_encode(
				array(
					'ok'=>true,
					'mensaje'=>'Se actualizaron correctamente los datos',
					'proximo_evento'=>array( 
						'fecha_reunion'	=>'NA',
						'tema'			=>'NA'
					)
				)
			);
		}else{
			echo  json_encode(
				array(
					'ok'=>false,
					'mensaje'=>'Se actualizaron correctamente los datos',
					'proximo_evento'=>array( 
						'fecha_reunion'	=>'NA',
						'tema'			=>'NA'
					)
				)
			);	
			
		}
		
	break;
	
	//trae los compromisos de una reunion
	case "list_compromisos":
		$id =$_POST["id"];

		$compromisos=GenerarArray("
			select 
			 id,
			 compromiso,
			 fecha_entrega,
			 id_prog_origen,
			 id_prog_destino,
			 responsable,
			 case when id_prog_origen='$id' then 1 else 0 end as propia,
			 isnull(estado,'') as estado
			from T_HUM_COMPROMISOS_REUNIONES
			WHERE id_prog_origen='$id' or id_prog_destino='$id'
		",'');
		
		$participantes = GenerarArray("
						 SELECT 
						 u.id,
						 u.nombres+' '+u.apellidos as nombres
						 FROM
						 T_HUM_PARTICIPANTES_PROG_REUNIONES R
						 INNER JOIN T_USUARIOS U ON U.ID=R.PARTICIPANTE
						 WHERE R.ID_PROG ='$id'",'');
		
		echo json_encode(array(
			'compromisos'  =>$compromisos,
			'participantes'=>$participantes
		));
		
	break;
	case "eliminar_compromiso":
		
		$id= $_POST["id"];
		
		$delete =mssql_query("delete from T_HUM_COMPROMISOS_REUNIONES WHERE ID=".$id);
		
		if($delete){
			echo  json_encode(array(
				'ok'=>true
			));
		}else{
			echo  json_encode(array(
				'ok'=>false
			));
		}
	break;
	case "cargar-participantes":
		$id=$_POST["id"];
		$participantes = GenerarArray("
						 SELECT 
						 u.id,
						 u.nombres+' '+u.apellidos as nombres,
						 p.proceso,
						 r.participante as id_participante
						 FROM
						 T_HUM_PARTICIPANTES_PROG_REUNIONES R
						 INNER JOIN T_USUARIOS 				U ON U.ID			=R.PARTICIPANTE
						 LEFT JOIN T_HUM_PROCESOS_USUARIOS 	X ON X.ID_USUARIO 	=U.ID
						 LEFT JOIN T_HUM_PROCESOS 			P ON P.ID			=X.ID_PROCESO
						 WHERE R.ID_PROG ='$id'",'');	
		echo json_encode($participantes);
	break;
		
	case "cargar-procesos-reunion":	
		$id_prog =$_POST["id_prog"];
		$procesos=GenerarArray("SELECT
								x.proceso,
								x.id
							   T_HUM_PROCESOS_PROG_REUNIONES R
							   INNER JOIN T_HUM_PROCESOS X ON X.ID=R.PROCESO
							   WHERE R.ID_PROG='$id_prog'",'');
		echo json_encode($procesos);
	break;
	case "eliminar_proceso_reunion":
		$id		 =$_POST["id"];//id de la tabla t_hum_procesos_prog_reuniones
		$idProg  =$_POST["id_prog"];

		//ELIMINA LOS USUARIO ASOCIADOS A ESE PROCESO Y QUE ESTAN EN LA REUNION
		$SQL=mssql_query("DELETE FROM T_HUM_PARTICIPANTES_PROG_REUNIONES WHERE ID IN(
				SELECT 
				Z.ID
				from T_HUM_PROCESOS_PROG_REUNIONES P
				INNER JOIN T_HUM_PROCESOS_USUARIOS X ON X.ID_PROCESO=P.PROCESO
				INNER JOIN T_HUM_PARTICIPANTES_PROG_REUNIONES Z ON Z.PARTICIPANTE=X.ID_USUARIO AND Z.ID_PROG=P.ID_PROG
				WHERE P.PROCESO=$id AND P.ID_PROG='$idProg'
				) ");
		$delete  =mssql_query("DELETE FROM T_HUM_PROCESOS_PROG_REUNIONES WHERE PROCESO=$id AND ID_PROG='$idProg'");
		
		if($delete){
			echo  json_encode(array(
				'ok'=>true
			));
		}else{
			echo  json_encode(array(
				'ok'=>false
			));		
		}
		
	break;
	case "insertar-proceso":
		
		$idProg =$_POST["idProg"];
		$id 	=$_POST["id"];
		$proceso=$_POST["proceso"];
		$insertarUsuarios =$_POST["insertarUsuarios"];
		
		$sql =mssql_query("INSERT INTO T_HUM_PROCESOS_PROG_REUNIONES(proceso,id_prog) VALUES ($id,'$idProg')");
		
		if($sql){
			
			//INSERTO LOS USUARIOS DEL PROCESO 
			if($insertarUsuarios=='S'){
			  $sql2 =mssql_query("
			          INSERT INTO T_HUM_PARTICIPANTES_PROG_REUNIONES(PARTICIPANTE,ID_PROG)
			  		  SELECT 
					  P.ID_USUARIO,
					  '$idProg'
					  FROM T_HUM_PROCESOS_USUARIOS P 
					  WHERE P.ID_PROCESO =9 AND P.ID_USUARIO NOT IN(
						SELECT 
						 R.PARTICIPANTE
						FROM T_HUM_PARTICIPANTES_PROG_REUNIONES R 
						WHERE R.ID_PROG='$idProg'
					 )");	
			}

			echo json_encode(
				array(
					'ok'=>true
				)
			);
		}else{
			echo json_encode(
				array(
					'ok'=>false
				)
			);			
		}
	break;
	case "obtenerEmails":
		$usuarios =[];
		
		if(!empty($_POST["usuarios"])){
			$usuarios =$_POST["usuarios"];
		}
		
		if(count($usuarios)>0){
		  $emails=GenerarArray("
		  		 select 
					email
			  	 from t_usuarios 
			  	 where id in(".implode(",",$usuarios).") 
				 and isnull(email,'')<>'' 
				 and estado='A' 
				 and (  email LIKE '%@dfroma.com%' OR email LIKE '%@multidrogas.com%'  )",'');
		}else{
			$emails=GenerarArray("
					  select 
					   email
					  from t_usuarios 
					  where  email LIKE '%@dfroma.com%' OR email LIKE '%@multidrogas.com%' and estado='A' ",'');
		}

		echo  json_encode($emails);
	break;
}