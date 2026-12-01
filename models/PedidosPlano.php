<?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 'b_productos':
    switch ( $_SESSION[ "ses_DepId" ] ) {
      case '1':
        $clase = 'ZPWA';
        break; //Administrativos
      case '2':
        $clase = 'ZPWA';
        break; //Administrativos
      case '3':
        $clase = 'ZPWV';
        break; //Vendedores
      case '4':
        $clase = 'ZPWA';
        break; //Administrativos
      case '5':
        $clase = 'ZPWA';
        break; //Administrativos
      case '6':
        $clase = 'ZPWA';
        break; //Administrativos
      case '7':
        $clase = 'ZPWA';
        break; //Administrativos
      case '8':
        $clase = 'ZPWA';
        break; //Administrativos
      case '9':
        $clase = 'ZPWP';
        break; //Proovedor
      case '10':
        $clase = 'ZPWC';
        break; //Clientes
      case '11':
        $clase = 'ZPWT';
        break; //Transferencistas internas
      case '12':
        $clase = 'ZPWL';
        break; //Televendedores
      case '13':
        $clase = 'ZPWT';
        break; //Transferencistas Externas
      default:
        $clase = 'ZPWA';
    }
    $sql = "select
			  m.codigo_material,
			  m.valor_unitario,
			  cast(isnull(m.iva,0) as numeric(18,0)) as iva,
			  cast(m.descuento as numeric(18,0)) as descuento,
			  cast(m.valor_neto as numeric(18,0)) as valor_neto,
			  cast(m.valor_bruto as money) as valor_bruto,
			  m.stock ,			  
			  descuento_adg = isnull((select 
			                              sum(d.descuento) 
										from t_descuentos_adg d 
										where  
										  d.codigo_material = m.codigo_material and
										  (d.clase_pedido   = '" . $clase . "' or d.clase_pedido = '*') and
										  (d.lista = m.lista or d.lista = '*') and
										  (d.oficina_ventas     = m.oficina_ventas or d.oficina_ventas = '*') and
										  (d.codigo_sap = '*' or d.codigo_sap = '" . $_POST[ 'codigoSap' ] . "') and 
										  (d.grupo1 = '*' or d.grupo1 = '" . $_POST[ 'grupo1' ] . "') and
										  d.organizacion_ventas = m.organizacion_ventas and 
										  cast (d.fecha_inicial as date) <= cast (getdate() as date) and 
										  cast (d.fecha_final   as date) >= cast (getdate() as date)),0)
			  
			from v_materiales m 
			where
			m.tipo_material not in('ZFAB') and
			isnull(m.bloqueo_venta,0) = 0 and  
			isnull(m.anulada,0)       = 0 and
			m.oficina_ventas          = '" . $_POST[ "bodega" ] . "' and
			m.lista                   = '" . $_POST[ "lista" ] . "'  and 
			m.codigo_material         = '" . $_POST[ "codigo" ] . "' and
			m.tipo_material in('ZFAR','ZFAO','ZOBS','ZFAL','ZREG','ZEPS','ZFEV')";
    $datos = array();
    $q = mssql_query( $sql );
    while ( $row = mssql_fetch_array( $q ) ) {
      if ( $row[ 'descuento_adg' ] > 0 ) {
        $neto = round( ( $row[ "valor_unitario" ] * ( 1 - ( ( $row[ "descuento" ] + $row[ "descuento_adg" ] ) / 100 ) ) ) * ( 1 + ( $row[ "iva" ] / 100 ) ), 0 );
      } else {
        $neto = $row[ 'valor_neto' ];
      }
      $datos[] = array(
        'codigo_material' => $row[ "codigo_material" ],
        'valor_unitario' => $row[ "valor_unitario" ],
        'iva' => $row[ "iva" ],
        'descuento' => ( $row[ "descuento" ] + $row[ "descuento_adg" ] ),
        'valor_neto' => $neto,
        'valor_bruto' => $row[ "valor_bruto" ]
      );
    }
    echo json_encode( $datos );
    break;
  case 'b_cliente':
    $sql = "select top 1
				case 
				  when t.nombres is not null then upper(t.nombres)+' | '+upper(t.razon_comercial)
				  else upper(t.razon_comercial) 
				end as cliente,
				t.codigo_sap,
				o.oficina_ventas,
				o.organizacion_ventas,
				o.canal_distribucion,
                o.lista,
                o.grupo1
			 from t_terceros t
			 inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap
			 where
				isnull(t.borrado,0) = 0 and
				isnull(t.bloqueo,0) = 0 and 
				o.organizacion_ventas = '" . $_SESSION[ "ses_NumOrg" ] . "' and 
				o.canal_distribucion  = 10 and
				t.codigo_sap = '" . $_POST[ 'codigo' ] . "' ";
    echo json_encode( GenerarArray( $sql, "" ) );
    break;
}
?>