<?php
include( 'funciones.php' );
session_start();
conectar();

function Formato_Fecha_AMD( $fecha ) {
  list( $dia, $mes, $anio ) = explode( "-", $fecha );
  return $anio . $mes . $dia;
}
switch ( $_POST[ 'op' ] ) {
  case 's_centros':
    $sql = "select 
                  t.centro_suministrador as centro,
                  t.descripcion  
                from t_oficinas_ventas t
                where 
                  t.organizacion_ventas = '" . $_SESSION[ "ses_NumOrg" ] . "'";
    echo json_encode( GenerarArray( $sql, "" ) );
    mssql_close();
    break;
  case 's_ingresos':
    $fhIni = Formato_Fecha_AMD( $_POST[ 'fhIni' ] );
    $fhFin = Formato_Fecha_AMD( $_POST[ 'fhFin' ] );
    $sql = "	select
                   e.ekorg as organizacion,
                   e.lifnr as proveedor,
                   a.belnr as documento,
                   a.budat as fecha_ingreso,
                   d.wgbez60 as proveedor,
                   ltrim(a.matnr,'0') as material,
                   trim(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN c.maktx WITH '' OCCURRENCE ALL))as descripcion,
                   d.matkl as grupo_articulo,
                   a.werks as centro,
                   a.menge as ingreso,
                   g.netpr*100 as precio_neto,
                   e.ebeln as orden_compra,
                   ( g.menge - a.menge ) as falta,
                   e.aedat as fecha_orden,
                   a.bewtp,
                   a.budat as fecha_ingreso,
                   k.bktxt as factu_caja,
                   substr_before (k.bktxt, '-') as zfactu_provee,
                   k.usnam,
                   k.lgort,
                   q.taxim,
                   q.taxib,
                   (g.netpr * a.menge)*100 as valor_neto,
                   h.belnr as doc_contable,
                   h.MWSKZ,
                   i.TEXT1
                from ekbe as a 
            ---inicio nuevo
                left  join ekbe   as h on a.mandt = h.mandt and a.matnr = h.matnr and h.bewtp = 'Q' and a.ebeln= h.ebeln
                left  join t007s  as i on i.spras = 'S' and i.MWSKZ = h.MWSKZ and i.mandt = h.mandt and i.kalsm = 'TAXCO'
            ---fin nuevo
                inner join mara   as b on a.mandt = b.mandt and a.matnr = b.matnr
                inner join ekko   as e on e.mandt = a.mandt and e.ebeln = a.ebeln
                inner join ekpo   as g on g.mandt = a.mandt and g.ebeln = a.ebeln and g.ebelp = a.ebelp
                inner join makt   as c on c.mandt = a.mandt and c.matnr = a.matnr
                inner join t023t  as d on d.mandt = b.mandt and d.matkl = b.matkl
                inner join matdoc as k on k.mandt = a.mandt and k.mblnr = a.belnr and k.mjahr = a.gjahr
                inner join mlan   as p on p.mandt = a.mandt and p.matnr = a.matnr and p.aland = 'CO'
                inner join TMKM1T as q on q.mandt = a.mandt and q.taxim = p.taxim

                where
                  e.bukrs   = '" . $_SESSION[ "ses_NumOrg" ] . "'  and
                  k.header_counter = 1   and
                  a.bewtp   = 'E' and
                  k.bwart   = '101' and
                  q.spras   = 'S'  and
                  q.land1   = 'CO' and 
                  --fecha de ingreso
                  a.budat between '$fhIni' and '$fhFin' and 
                  --centro
                  a.werks = '" . $_POST[ 'centro' ] . "'";
    //echo $sql;
    $result = generarArrayHana( $sql );
    echo json_encode( $result );
    break;
}
?>