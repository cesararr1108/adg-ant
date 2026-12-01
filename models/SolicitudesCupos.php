<?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 'B_TERCEROS':
    {
      $sql = "select 
				case 
				  when t.nombres is not null then t.codigo_sap+' - '+upper(t.nombres) 
				  else t.codigo_sap+' - '+upper(t.razon_comercial) 
				end as value,
				t.nombres,
				case 
				  when t.razon_comercial='' OR t.razon_comercial IS NULL then upper(t.nombres)
				   else upper(t.razon_comercial)
				   end as razon_comercial ,
				t.codigo_sap,
				t.nit,
				t.email,
				isnull(t.telefono1,'-') as telefonos,
				isnull(t.cupo_credito,0) as cupo_credito,
				t.direccion,
				isnull(t.ciudad,'N/A') as ciudad,
				isnull(t.departamento,'N/A') as departamento,
				f.oficina_ventas as bodega,
				f.descripcion as bodega_desc,
				o.lista,
				o.condicion_pago, 
				isnull(v.nombres,'NA') as vendedor,
				isnull(l.nombres,'NA') as televendedor,
				o.institucional,
				e.email as email_zona
			  from t_terceros t
			  inner join t_terceros_organizacion o on o.codigo_sap  = t.codigo_sap  and o.canal_distribucion = 10
			  inner join t_oficinas_ventas       f on f.oficina_ventas = o.oficina_ventas and f.organizacion_ventas = o.organizacion_ventas 
			  left join t_terceros               v on v.codigo_sap  = o.codigo_vendedor
			  left join t_terceros               l on l.codigo_sap  = o.codigo_televendedor
			  left join t_zonas_email            e on e.zona_ventas = o.zona_ventas
			   where
				isnull(t.borrado,0)   = 0 and
				isnull(t.bloqueo,0)   = 0 and 
				o.organizacion_ventas = '" . $_POST[ "org" ] . "'";
      echo json_encode( GenerarArray( $sql, '' ) );
    }
    break;
  case 'B_CAUSALES_AUMENTO_CUPO':
    {
      $sql = "select id,causal from t_causales_aumento_cupo";
      echo json_encode( GenerarArray( $sql, '' ) );
    }
    break;
  case 'G_SOLICITUD_CUPO':
    {
	  $resp = array();
      $sql= "insert into t_solicitudes_aumento_cupo (
	                                                  organizacion_ventas,
	                                                  codigo_sap,
													  cupo_actual,
													  cupo_solicitado,
													  id_causal,
													  comentario,
													  usuario_solicita,
													  estado,
													  adjunto,
													  prioridad
													 )values(
													  '" . $_POST[ "org" ] . "',
													  '".$_POST['codigo_sap']."',
													  '".$_POST['cupo_actual']."',
													  '".$_POST['cupo_sol']."',
													  '".$_POST['causal']."',
													  '".strtoupper(utf8_decode($_POST['comentario']))."',
													  '".utf8_decode($_SESSION['ses_Login'])."',
													  'S',
													  '".$_POST['adjunto']."',
													  '".$_POST['prioridad']."'
													)";
	 if(mssql_query($sql)){
		 $resp = array(
		          'error'=>false,
			      'msj'  =>'Solicitud creada con éxito.'
		         );
	 }else{
		  $resp = array(
		          'error'=>true,
			      'msj'  =>'Error al intentar guardar la solicitudd, verifique e intente nuevamente.'
		         );
	 }
	 echo json_encode($resp);
    }
    break;
	case 'S_SOLICITUD_CUPO':{
		$sql = "select 
					s.id,
					s.codigo_sap,
					t.nombres,
					t.razon_comercial,
					s.cupo_actual,
					s.cupo_solicitado,
					o.organizacion_ventas,
					o.oficina_ventas,
					s.usuario_solicita,
					s.fecha_solicita,
					s.estado,
					c.causal,
					o.zona_ventas,
					z.zona_descripcion,
					o.lista,
					s.comentario,
					s.comentario_modifica,
					s.usuario_modifica,
					s.fecha_modifica,
					s.cupo_autorizado,
					s.adjunto,
					s.prioridad,
					s.causal_rechazo,
					-----------------promedio de ventas-----------------------
					prom_venta_3mes = isnull(round((select sum(valor)
                                                from t_terceros_promedio_ventas p
                                                where p.codigo_sap = t.codigo_sap and
                                                      p.organizacion_ventas = o.organizacion_ventas and
                                                      p.promedio = 3),0),0),
					prom_venta_6mes = isnull(round((select sum(valor)
                                                from t_terceros_promedio_ventas p
                                                where p.codigo_sap = t.codigo_sap and
                                                      p.organizacion_ventas = o.organizacion_ventas and
                                                      p.promedio = 6 ),0),0)  
				from t_solicitudes_aumento_cupo s
				inner join t_terceros              t on t.codigo_sap = s.codigo_sap 
				inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.organizacion_ventas = s.organizacion_ventas
				inner join t_causales_aumento_cupo c on c.id = s.id_causal
				left  join t_zonas_ventas          z on z.zona_ventas = o.zona_ventas 
				where 
				   o.organizacion_ventas   = '".$_POST[ "org" ]."' and  
				   year(s.fecha_solicita)  = '".$_POST[ "anio" ]."' and 
				   month(s.fecha_solicita) = '".$_POST[ "mes" ]."'";
		       if($_POST[ "estado" ] != 'T'){
				   $sql .=" and s.estado = '".$_POST[ "estado" ]."'";
			   }
		       if($_POST["oficina"] != 1000  && $_POST["oficina"] != 2000 ){
					$sql.=" and o.oficina_ventas ='".$_POST["oficina"]."'";
				}
		       $sql .= " order by s.prioridad";
	   echo json_encode( GenerarArray( $sql, '' ) );
	}break;
	case 'D_SOLICITUD_CUPO':{
		$sql =  "delete from t_solicitudes_aumento_cupo where id='".$_POST['id']."'";
		if(mssql_query($sql)){
		      $resp = array(
					  'error'=>false,
					  'msj'  =>'Solicitud eliminada con éxito.'
					 );
		 }else{
			  $resp = array(
					  'error'=>true,
					  'msj'  =>'Error al intentar eliminar la solicitudd, verifique e intente nuevamente.'
					 );
		 }
		 echo json_encode($resp);
	}break;
	case 'U_SOLICITUD_CUPO':{
		$sql =  "update t_solicitudes_aumento_cupo set 
		           estado              = '".$_POST['estado']."',
				   cupo_autorizado     = '".$_POST['cupo']."',
				   usuario_modifica    = '".utf8_decode($_SESSION['ses_Login'])."',
				   fecha_modifica      = getdate(),
				   comentario_modifica = '".strtoupper(utf8_decode($_POST['comentario']))."',
				   causal_rechazo      = '".$_POST['causal_rechazo']."'
		         where 
				   id='".$_POST['id']."'";
		if(mssql_query($sql)){
		      $resp = array(
					  'error'=>false,
					  'msj'  =>'Solicitud actualizada con éxito.'
					 );
		 }else{
			  $resp = array(
					  'error'=>true,
					  'msj'  =>'Error al intentar actualizar la solicitudd, verifique e intente nuevamente.'
					 );
		 }
		 echo json_encode($resp);
	}break;
	case 'S_ZONAS_VENTA':{		 
			if($_POST["oficina"]==1000  || $_POST["oficina"]==2000 ){
			$sql = "select 
					zona_ventas as zona,
					zona_descripcion as descripcion
				 from t_zonas_ventas 
				 where 
					substring(zona_ventas,1,1) = ".substr($_SESSION['ses_NumOrg'],0,1); 
			}else{

			$sql = "select 
					zona_ventas as zona,
					zona_descripcion as descripcion
				 from t_zonas_ventas 
				 where 
					substring(zona_ventas,1,2) = ".substr($_POST["oficina"],0,2); 			 

			}
			echo json_encode(GenerarArray($sql,''));
			mssql_close();
	}break;
	case 'S_REPORTE_RESUMEN':{
		$sql="select 
				  s.id_causal,
				  c.causal,
				  count(*) as cantidad,
				  sum(s.cupo_solicitado) as cupo_solicitado,
				  sum(case when s.estado = 's' then 0 else 1 end) as gestionadas,
				  sum(s.cupo_autorizado) as cupo_autorizado
				from t_solicitudes_aumento_cupo s
				inner join t_causales_aumento_cupo c on c.id = s.id_causal
				inner join t_terceros_organizacion o on o.codigo_sap = s.codigo_sap and o.organizacion_ventas = s.organizacion_ventas and o.canal_distribucion = 10
				where
				  s.organizacion_ventas =  '".$_SESSION['ses_NumOrg']."' and 
				  cast (s.fecha_solicita as date) between cast ('".$_POST["fhIni"]."' as date) and cast ('".$_POST["fhFin"]."' as date)";
		if($_POST['zona'] != '000000'){
			$sql.=" and o.zona_ventas = '".$_POST['zona']."'";
		}
		if($_POST["oficina"] != 1000  && $_POST["oficina"] != 2000 ){
			$sql.=" and o.oficina_ventas ='".$_POST["oficina"]."'";
		}
		$sql.=" group by
				  s.id_causal,
				  c.causal";
        	
      $q = mssql_query( $sql );
      $datos = array();
      while ( $row = mssql_fetch_array( $q ) ) {
  
        $datos[] = array(
							'id_causal'       => $row[ "id_causal" ],
							'causal'          => utf8_encode($row[ "causal" ]),
							'cantidad'        => $row[ "cantidad" ],
							'cupo_solicitado' => $row[ "cupo_solicitado" ],
							'cupo_autorizado' => $row[ "cupo_autorizado" ],
							'gestionadas'     => $row[ "gestionadas" ],
							'cump_gestionada' => ($row[ "gestionadas" ]/$row[ "cantidad" ]),
							'cump_cupos'      => ($row[ "cupo_autorizado" ] / $row[ "cupo_solicitado" ])
						);
	  }
	echo json_encode($datos);
	}break;
		
}

?>