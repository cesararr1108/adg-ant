<?php
session_start();
require_once( 'funciones.php' );
$conn = conectar();
switch ( $_POST[ "op" ] ) {
  case "consulta_listas":
    $sql = "select distinct lista from t_materiales_listas where organizacion_ventas = '" . $_POST[ 'org' ] . "'";
    $Query = GenerarArray( $sql, "C" );
    echo json_encode( $Query );
    break;
  case "compara_precios":
    $grupo = '';
    if ( isset( $_POST[ 'grupos' ] ) ) {
      for ( $i = 0; $i < count( $_POST[ 'grupos' ] ); $i++ ) {
        $grupo .= "'" . trim( $_POST[ 'grupos' ][ $i ] ) . "',";

      }
    }
    $sql = " declare @columns NVARCHAR(MAX),  @sql NVARCHAR(MAX);
				select 
				  l.organizacion_ventas,
				  l.codigo_material,
				  isnull(m.descripcion2,m.descripcion) as descripcion, 
				  m.grupo_articulos,
				  g.descripcion1 as grupo_descripcion,
				  l.centro_suministrador, 
				  isnull(l.valor_unitario,0) as valor_unitario, 
				  l.lista
				into #datos
				from t_materiales_listas l
				inner join t_materiales m on m.codigo_material = l.codigo_material
				left join t_grupos_articulos g on g.grupo_articulo = m.grupo_articulos
				where 
				l.organizacion_ventas = '" . $_POST[ 'org' ] . "'";
    if ( $grupo != '' ) {
      $sql .= " and m.grupo_articulos in(" . trim( utf8_decode( $grupo ), ',' ) . ")";
    }
    if ( $_POST[ 'lista' ] != '0' ) {
      $sql .= " and l.lista ='" . $_POST[ 'lista' ] . "' ";
    }
    if ( $_POST[ 'codigo' ] != '' ) {
      $sql .= " and l.codigo_material ='" . $_POST[ 'codigo' ] . "' ";
    }
    $sql .= "; SELECT @columns = coalesce (@columns + ', ', '') + quotename(centro_suministrador)
					from (
						   select distinct centro_suministrador
						   from #datos
						 ) as centros;


					SET @sql = 'select 
									  codigo_material as CODIGO, 
									  descripcion as DESCRIPCION,
									  grupo_articulos as GRUPO, 
									  grupo_descripcion AS NOMBRE,
									  lista as LISTA
									  ' + @columns + '
								  from (
									  select 
										  codigo_material, 
										  centro_suministrador, 
										  valor_unitario, 
										  lista, 
										  descripcion, 
										  grupo_articulos, 
										  grupo_descripcion
									  from #datos
								  ) as sourcetable
								  pivot (
									  max(valor_unitario) 
									  for [centro_suministrador] in (' + STUFF(@columns, 1, 1, '') + ')
								  ) as pivottable;'

					EXEC sp_executesql @sql;
			";
    //echo  $sql;
    $q = mssql_query( $sql );

    $data = array();
    $key = array();
    if ( $row = mssql_fetch_assoc( $q ) ) {
      $key = array_keys( $row );
    }

    while ( $row ) {
      $data[] = array_map( 'utf8_encode', $row );
      $row = mssql_fetch_assoc( $q );
    }
    echo json_encode( array( 'key' => $key, 'data' => $data ) );
    mssql_close();


    break;

}