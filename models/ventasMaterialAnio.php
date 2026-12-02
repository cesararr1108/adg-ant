<?php
session_start();
include( "funciones.php" );
conectar();
switch ( trim( $_POST[ "op" ] ) ) {
  case 's_mentas_materiales':
    {
      $sql = "select 
				a.vstel as Regional,
				YEAR(b.fkdat) as Anio,
				MONTH(b.fkdat) as Mes,
				ltrim(a.matnr,'0') as Material,
				trim(REPLACE_REGEXPR('([^a-zA-Z0-9 ])' IN a.arktx WITH '' OCCURRENCE ALL))  as Referencia,
				a.matkl as GrupoArticulo,
				sum(a.fkimg) as UnidadesVendidas,	
				sum(CAST(((case when b.fkart like 'ZNC%' then  a.CMPRE*-1 else a.CMPRE end)*100)*a.fkimg AS DECIMAL(18,0)))  as Ventas,
				COALESCE((SELECT ean11 
				FROM (
				  SELECT z.ean11, ROW_NUMBER() OVER (ORDER BY z.ean11) AS rn
				  FROM ztmm_ean z 
				  WHERE 
				  SUBSTR(LTRIM(z.matnr, '0'), 2) = SUBSTR(LTRIM(a.matnr, '0'), 2)  -- Cambiado de m.matnr a a.matnr
				) AS sub
				WHERE sub.rn = 1), '') AS EAN
			from vbrp as a 
			inner join vbrk  as b on
								a.mandt = b.mandt and
								a.vbeln = b.vbeln and 
								( b.FKART like 'ZF%' /*or b.FKART like 'ZN%'*/)
			inner join kna1  as c on c.kunnr = kunag
			inner join knvp  as d on d.kunnr = c.kunnr and d.parvw = 'VE' and d.vkorg = b.vkorg
			inner join kna1  as e on e.kunnr = d.kunn2
			inner join v_adrcity f on f.city_name = c.ort01 and f.region = c.regio
			inner join t005u as u on u.bland  = c.regio and u.land1 = 'CO' and u.spras='S' and u.mandt='400'
			inner join tvkbt as g on g.vkbur = a.vstel and g.mandt = '400' and g.spras='S'
			where 
			YEAR(b.fkdat) = '" . $_POST[ 'anio' ] . "' and 
			a.VKORG_AUFT in( '" . $_POST[ 'sociedad' ] . "')
			group by 
				a.vstel ,
				YEAR(b.fkdat) ,
				MONTH(b.fkdat) ,
				ltrim(a.matnr,'0') ,
				a.arktx ,
				a.matkl
			order by 
				YEAR(b.fkdat) ,
				MONTH(b.fkdat)";
      $result = generarArrayHana( $sql );
      echo json_encode( $result );
    }
}
?>