<?php
include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 's_cuentas':
    $sql = "select saknr,trim(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN txt50  WITH '' OCCURRENCE ALL)) as descrip from SKAT where ktopl ='PUC' and mandt = '400' and spras='S'";
    $datos = generarArrayHana( $sql, 0 );
    echo json_encode( $datos );
    break;
  case 's_balance':
    $sociedad = $_POST[ 'sociedad' ];
    $anio = $_POST[ 'anio' ];
    $mes_ini = $_POST[ 'mes_ini' ];
    $mes_fin = $_POST[ 'mes_fin' ];
    $cuentas = $_POST[ 'cuentas' ];

    if ( empty( $sociedad ) || empty( $anio ) || empty( $mes_ini ) || empty( $mes_fin ) || empty( $cuentas ) ) {
      echo json_encode( [] );
      exit;
    }
    $listaCuentas = "'" . implode( "','", array_map( 'trim', $cuentas ) ) . "'";

    $sql = "
    SELECT 
      a.racct AS cuenta,
      TRIM(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN s.txt50 WITH '' OCCURRENCE ALL)) AS descrip,
      a.gkont AS cuenta_contrapartida,
      a.belnr,  
      a.awref AS doc_referencia,
      b.bu_sort1 AS documento,
      TRIM(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN b.name_org1 WITH '' OCCURRENCE ALL)) AS nombres,  
      YEAR(a.budat) AS anio,
      MONTH(a.budat) AS mes,
      SUM(CASE WHEN a.drcrk = 'S' THEN a.hsl ELSE 0 END) * 100 AS debito,
      SUM(CASE WHEN a.drcrk = 'H' THEN a.hsl ELSE 0 END) * 100 AS credito,
      SUM(a.hsl) * 100 AS saldo
    FROM acdoca a
    INNER JOIN skat s 
      ON s.spras = 'S' 
     AND s.ktopl = 'PUC' 
     AND s.saknr = a.racct
    LEFT JOIN but000 b 
      ON b.partner = a.gkont
    WHERE 
      a.rbukrs = '$sociedad'
      AND a.gjahr = '$anio'
      AND a.rldnr = '0L'
      AND a.racct IN ($listaCuentas)
      AND (a.kunnr IS NOT NULL OR a.lifnr IS NOT NULL)
      AND MONTH(a.budat) BETWEEN '$mes_ini' AND '$mes_fin'
    GROUP BY 
      a.racct,
      YEAR(a.budat),
      MONTH(a.budat),
      TRIM(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN s.txt50 WITH '' OCCURRENCE ALL)),
      a.kunnr, 
      a.lifnr,
      a.gkont,
      a.awref,
      a.belnr,  
      b.bu_sort1,
      TRIM(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN b.name_org1 WITH '' OCCURRENCE ALL))
    ORDER BY a.racct, anio, mes
  ";

    $datos = generarArrayHana( $sql, 0 );
    echo json_encode( $datos );
    break;

}