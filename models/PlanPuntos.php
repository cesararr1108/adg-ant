<?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 'S_MATERIALES':
    $sql = "select 
			 m.codigo_material,
			 isnull(m.descripcion2, m.descripcion) as descripcion
		  from t_materiales m
		  where 
			 m.tipo_material = 'zobs' and
			 isnull(m.bloqueo_venta, 0) = 0";
    $q = GenerarArray( $sql, "" );
    echo json_encode( $q );
    break;
  case 'G_PLAN_PUNTOS':
    $org = $_POST[ 'org' ];
    $oficina = $_POST[ 'oficina' ];
    $codigo = $_POST[ 'codigo' ];
    $fhini = $_POST[ 'fhini' ];
    $fhfin = $_POST[ 'fhfin' ];
    $vlrPunto = $_POST[ 'vlrPunto' ];
    $cantPunto = $_POST[ 'cantPunto' ];

    $sql = "INSERT INTO T_PLAN_PUNTOS (
				 ORGANIZACION_VENTAS,
				 OFICINA_VENTAS,
				 CODIGO_MATERIAL,
				 FECHA_INICIAL,
				 FECHA_FINAL,
				 VALOR_PUNTO,
				 PUNTOS
			 )VALUES(
			     '" . $org . "',
				 '" . $oficina . "',
				 '" . $codigo . "',
				 '" . Formato_Fecha_A_M_D( $fhini ) . "',
				 '" . Formato_Fecha_A_M_D( $fhfin ) . "',
				 '" . $vlrPunto . "',
				 '" . $cantPunto . "' 
			 )";
    if ( mssql_query( $sql ) ) {
      echo 1;
    } else {
      echo 0;
    }

    break;
  case 'D_PLAN_PUNTOS':
    $sql = "DELETE FROM T_PLAN_PUNTOS WHERE ID = '" . $_POST[ 'id' ] . "'";
    if ( mssql_query( $sql ) ) {
      echo 1;
    } else {
      echo 0;
    }
    break;
  case 'S_PLAN_PUNTOS':
    $sql = "select 
			  p.id,
			  p.codigo_material,
			  isnull(m.descripcion2,m.descripcion) as descripcion,
			  p.fecha_inicial,
			  p.fecha_final,
			  p.organizacion_ventas,
			  p.oficina_ventas,
			  p.puntos,
			  p.valor_punto,
			  (p.puntos * p.valor_punto) as valor_total
			from t_plan_puntos p
			inner join t_materiales m on m.codigo_material = p.codigo_material
			where 
			  year(p.fecha_inicial)  = '" . $_POST[ 'anio' ] . "' and
			  month(p.fecha_inicial) = '" . $_POST[ 'mes' ] . "'";
    if ( $_POST[ 'oficina' ] != '1000' && $_POST[ 'oficina' ] != '2000' ) {
      $sql .= " and p.oficina_ventas = '" . $_POST[ 'oficina' ] . "'";
    } else {
      if ( $_POST[ 'oficina' ] == '1000' ) {
        $sql .= " and p.oficina_ventas like '1%'";
      } else {
        $sql .= " and p.oficina_ventas like '2%'";
      }
    }
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();

    break;
  case 'S_PLAN_SEGUIMIENTO':
    $sql ="select 
                p.organizacion_ventas,
                p.codigo_sap,
                sum(p.puntos) as puntos_disponibles,
                t.nombres,
                t.razon_comercial
            from t_terceros_puntos p
            inner join t_terceros t on t.codigo_sap = p.codigo_sap
            where 
                p.organizacion_ventas = '".$_POST['org']."'
            group by 
                p.organizacion_ventas,
                p.codigo_sap,
                t.nombres,
                t.razon_comercial";
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();
    break;
  case 'LISTAR_REDIMIDOS':
    $sql = "select 
                  r.codigo_material,
                  r.codigo_sap,
                  r.oficina_ventas,
                  r.organizacion_ventas,
                  r.puntos,
                  r.usuario,
                  t.nombres,
                  t.razon_comercial,
                  t.nit,
                  isnull(m.descripcion2,m.descripcion) as material,
                  t.email,
                  r.fecha_solicitud,
                  r.estado
            from t_redencion_puntos r 
            inner join t_terceros t on t.codigo_sap = r.codigo_sap 
            inner join t_materiales m on m.codigo_material = r.codigo_material
            where
                 year(r.fecha_solicitud)  = '" . $_POST[ 'anio' ] . "' and
			     month(r.fecha_solicitud) = '" . $_POST[ 'mes' ] . "'";

    if ( $_POST[ 'oficina' ] != '1000' && $_POST[ 'oficina' ] != '2000' ) {
      $sql .= " and r.oficina_ventas = '" . $_POST[ 'oficina' ] . "'";
    } else {
      if ( $_POST[ 'oficina' ] == '1000' ) {
        $sql .= " and r.oficina_ventas like '1%'";
      } else {
        $sql .= " and r.oficina_ventas like '2%'";
      }
    }
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();
    break;

}