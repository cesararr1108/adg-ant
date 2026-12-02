<?php
require( 'funciones.php' );
$sql = "select  
            b.kunag as SAP,
            c.SORTL as NIT,
            trim(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN c.name1 WITH '' OCCURRENCE ALL)) as NOMBRE_CLIENTE,
            trim(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN i.title_let WITH '' OCCURRENCE ALL)) as TRATAMIENTO,
            k.PLTYP as LISTA,
            k.bzirk as ZONA_VENTAS,           
            k.VKBUR as OFICINA,
            trim(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN e.name1 WITH '' OCCURRENCE ALL))  as VENDEDOR,
            SUM(CASE WHEN MONTH(b.fkdat) = 1  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS ENERO,
            SUM(CASE WHEN MONTH(b.fkdat) = 2  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS FEBRERO,
            SUM(CASE WHEN MONTH(b.fkdat) = 3  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS MARZO,
            SUM(CASE WHEN MONTH(b.fkdat) = 4  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS ABRIL,
            SUM(CASE WHEN MONTH(b.fkdat) = 5  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS MAYO,
            SUM(CASE WHEN MONTH(b.fkdat) = 6  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS JUNIO,
            SUM(CASE WHEN MONTH(b.fkdat) = 7  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS JULIO,
            SUM(CASE WHEN MONTH(b.fkdat) = 8  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS AGOSTO,
            SUM(CASE WHEN MONTH(b.fkdat) = 9  THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS SEPTIEMBRE,
            SUM(CASE WHEN MONTH(b.fkdat) = 10 THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS OCTUBRE,
            SUM(CASE WHEN MONTH(b.fkdat) = 11 THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS NOVIEMBRE,
            SUM(CASE WHEN MONTH(b.fkdat) = 12 THEN CAST((CASE WHEN b.fkart LIKE 'ZNC%' THEN a.NETWR * -1 ELSE a.NETWR END) * 100 AS DECIMAL(18,0)) ELSE 0 END) AS DICIEMBRE
        from vbrp as a 
        inner join vbrk   as b on a.mandt = b.mandt and a.vbeln = b.vbeln and ( b.FKART like 'ZF%' or b.FKART like 'ZN%')
        inner join kna1   as c on c.kunnr = kunag
        inner join knvp   as d on d.kunnr = c.kunnr and d.parvw = 'VE' and d.vkorg = b.vkorg and d.vtweg = '10'
        inner join kna1   as e on e.kunnr = d.kunn2
        inner join but000 as i on i.partner = b.kunag
        inner join knvv   as k on k.kunnr = b.kunag and k.vkorg = a.vkorg_auft and k.vtweg = '10'
        where 
           YEAR(b.fkdat) = '" . $_POST[ 'anio' ] . "' AND 
           a.vkorg_auft = '" . $_POST[ 'sociedad' ] . "' 
        group by 
        b.kunag,
        c.SORTL,
        c.name1,
        i.title_let,
        k.PLTYP,
        k.bzirk,           
        k.VKBUR,
        e.name1 ";
$result = generarArrayHana( $sql );
echo json_encode( $result );
?>