<?php

include( 'funciones.php' );
session_start();
conectar();
switch ( $_POST[ 'op' ] ) {
  case 'S_ANTIGUEDAD':
    {
      $sql = "select 
			  id,
			  inicio,
			  fin,
			  riesgo,
			  organizacion
			 from t_sgrl_emp_antiguedad
			 where 
			  organizacion = '" . $_POST[ 'organizacion' ] . "'";
      $datos = array();
      $result = GenerarArray( $sql, '' );

      foreach ( $result as $key => $row ) {
        $datos[] = array(
          'id' => $row[ "id" ],
          'inicio' => $row[ "inicio" ],
          'fin' => $row[ "fin" ],
          'riesgo' => $row[ "riesgo" ],
          'organizacion' => $row[ "organizacion" ]
        );

      }
      echo json_encode( $result );
    }
    break;
  case 'S_RECURSOS':
    {
      $sql = "SELECT 
				CODIGO,
				UPPER(DESCRIPCION) AS DESCRIPCION,
				RIESGO,
				RECURSO
				---CASE WHEN RECURSO = '' THEN 'NO' ELSE RECURSO END AS RECURSO 
			FROM ZHRT_CARGOS 
			ORDER BY 
			    UPPER(DESCRIPCION)";
      $result = generarArrayHana( $sql );
      echo json_encode( $result );

    }
    break;
  case 'U_RECURSOS':
    {
      if ( $_POST[ 'opc' ] == 1 ) {
        //recurso
        $sql = "UPDATE ZHRT_CARGOS SET RECURSO = '" . $_POST[ 'valor' ] . "' WHERE CODIGO = '" . $_POST[ 'id' ] . "'";
      } else {
        //riesgo
        $sql = "UPDATE ZHRT_CARGOS SET RIESGO = '" . $_POST[ 'valor' ] . "' WHERE CODIGO = '" . $_POST[ 'id' ] . "'";
      }
      $conexion = conectarHanaSap();
      $query = odbc_prepare( $conexion, $sql );
      if ( odbc_execute( $query ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }
      echo json_encode( $datos );
    }
    break;
  case 'S_JURISDICCION':
    {
      $sql = "select 
			c.departamento  as cod_dpto,
			d.descripcion as departamento,
			c.ciudad as cod_ciudad,
			c.descripcion as ciudad,
			c.riesgo
		  from t_ciudades c
		  inner join t_departamentos d on d.departamento = c.departamento 
		  order by 
			c.departamento,
			c.ciudad";
      $datos = array();
      $result = GenerarArray( $sql, '' );

      foreach ( $result as $key => $row ) {
        $datos[] = array(
          'cod_dpto' => $row[ "cod_dpto" ],
          'departamento' => $row[ "departamento" ],
          'cod_ciudad' => $row[ "cod_ciudad" ],
          'ciudad' => $row[ "ciudad" ],
          'riesgo' => $row[ "riesgo" ]
        );

      }
      echo json_encode( $result );
    }
    break;
  case 'S_CONDICIONES_PAGO_CLIENTE':
    {
      $sql = "select 
				condicion,
				descripcion,
				isnull(dias,0) as dias, 
				isnull(descuento,0) as descuento,
				riesgo
			from t_condiciones_pago";

      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'U_CONDICIONES_PAGO_CLIENTE':
    {
      $sql = "UPDATE T_CONDICIONES_PAGO SET RIESGO = '" . $_POST[ 'riesgo' ] . "' WHERE CONDICION = '" . $_POST[ 'condicion' ] . "'";
      if ( mssql_query( $sql ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }

      echo json_encode( $datos );
    }
    break;
  case 'U_CIUDADES_RIESGO':
    {
      $sql = "UPDATE T_CIUDADES SET RIESGO = '" . $_POST[ 'riesgo' ] . "' WHERE CIUDAD = '" . $_POST[ 'ciudad' ] . "' AND DEPARTAMENTO = '" . $_POST[ 'dpto' ] . "'";
      if ( mssql_query( $sql ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }

      echo json_encode( $datos );
    }
    break;
  case 'S_RIESGOS_CUPO':
    {
      $sql = "SELECT ID,CUPO_INICIAL,CUPO_FINAL,RIESGO,TIPO FROM T_TERCEROS_CUPO_RIESGOS WHERE TIPO = '" . $_POST[ 'tipo' ] . "'";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'S_ACTIVIDAD_ECONOMICA':
    {
      $sql = "SELECT ID,CODIGO,DESCRIPCION,RIESGO FROM T_ACTIVIDADES_ECONOMICAS_RIESGOS";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'U_ACTIVIDAD_ECONOMICA':
    {
      $sql = "UPDATE T_ACTIVIDADES_ECONOMICAS_RIESGOS SET RIESGO = '" . $_POST[ 'riesgo' ] . "' WHERE ID = '" . $_POST[ 'id' ] . "' ";
      if ( mssql_query( $sql ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }

      echo json_encode( $datos );
    }
    break;
  case 'U_CUPO_CREDITO':
    {
      $sql = "UPDATE T_TERCEROS_CUPO_RIESGOS SET 
		         CUPO_INICIAL = '" . $_POST[ 'cupo_ini' ] . "',
				 CUPO_FINAL   = '" . $_POST[ 'cupo_fin' ] . "'
				WHERE ID = '" . $_POST[ 'id' ] . "' ";
      if ( mssql_query( $sql ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }
      echo json_encode( $datos );
    }
    break;


  case 'S_RIESGOS_TRANSACCIONES':
    {
      $sql = "SELECT ID,MONTO_INICIAL,MONTO_FINAL,RIESGO,TIPO FROM T_TERCEROS_TRANSACCIONES_RIESGOS WHERE TIPO = '" . $_POST[ 'tipo' ] . "'";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'U_RIESGOS_TRANSACCIONES':
    {
      $sql = "UPDATE T_TERCEROS_TRANSACCIONES_RIESGOS SET 
		         MONTO_INICIAL = '" . $_POST[ 'monto_ini' ] . "',
				 MONTO_FINAL   = '" . $_POST[ 'monto_fin' ] . "'
				WHERE ID = '" . $_POST[ 'id' ] . "' ";
      if ( mssql_query( $sql ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }
      echo json_encode( $datos );
    }
    break;
  case 'S_GRUPO_CLIENTE':
    {
      $sql = "select 
				grupo,
				descripcion,
				riesgo
			from t_terceros_grupos1";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'U_GRUPO_CLIENTE':
    {
      $sql = "update t_terceros_grupos1 SET 
				 riesgo = '" . $_POST[ 'riesgo' ] . "'
				WHERE grupo = '" . $_POST[ 'id' ] . "' ";
      if ( mssql_query( $sql ) ) {
        $datos = array(
          'error' => false,
          'descripcion' => 'Registro actualizado corretamente.'
        );
      } else {
        $datos = array(
          'error' => true,
          'descripcion' => 'Error al actualizar el registro.'
        );
      }
      echo json_encode( $datos );
    }
    break;
  case 'S_MATRIZ_CLIENTE':
    {
      $sql = "select
			   t.codigo_sap,  
			   case 
				  when rtrim(ltrim(t.nombres)) is not null then upper(isnull(rtrim(ltrim(t.nombres)),''))+' | '+upper(isnull(rtrim(ltrim(t.razon_comercial)),''))
				  else upper(rtrim(ltrim(t.razon_comercial))) 
				end as razon_social,
				t.nit,
				isnull(g.descripcion,'') as tipo_cliente,
				case t.perfil_tributario
				when 'PN' then 'PERSONA NATURAL'
				when 'PJ' then 'PERSONA JURIDICA'
				end as tipo_persona,
				upper(t.ciudad) as ciudad,
				upper(t.departamento) as dpto,
				t.pais,
				c.condicion,
				c.descripcion as desc_condicion,
				t.cupo_credito,
				t.cod_dpto,
				t.cod_ciudad,
				e.codigo as ciiu,
				r.descripcion as actividad_economica,
				---RIESGOS---
				r.riesgo           as riesgo_ciiu,
				isnull(c.riesgo,0) as riesgo_cond_pago,
				isnull(g.riesgo,0) as riesgo_tipo_cliente,
				isnull(d.riesgo,0) as riesgo_jurisdiccion,
				riesgo_cupo = isnull((select s.riesgo from t_terceros_cupo_riesgos s where t.cupo_credito between s.cupo_inicial and s.cupo_final and s.tipo = 'C'),0),
				riesgo_consumo = isnull((select n.riesgo from t_terceros_transacciones_riesgos n where isnull((select 
																							round(sum(v.p_neto)/month(getdate()),0)
																						  from v_facturacion v 
																						  where 
																						   v.codigo_sap = t.codigo_sap and 
																						   year(v.fecha) = year(getdate())),0) between n.monto_inicial and n.monto_final and n.tipo = 'C' ),0),
				consumo = isnull((select 
									round(sum(v.p_neto)/month(getdate()),0)
								  from v_facturacion v 
								  where 
								   v.codigo_sap = t.codigo_sap and 
								   year(v.fecha) = year(getdate())),0)
				---RIESGOS---
				from t_terceros t
				inner join t_terceros_organizacion           o on o.codigo_sap = t.codigo_sap and o.canal_distribucion = 10 
				inner join t_oficinas_ventas                 f on f.oficina_ventas = o.oficina_ventas and f.organizacion_ventas = o.organizacion_ventas
				inner join t_terceros_actividad_economica    e on e.codigo_sap = o.codigo_sap
				inner join t_actividades_economicas_riesgos  r on r.codigo = e.codigo
				left  join t_terceros_grupos1                g on g.grupo = o.grupo1
				left  join t_condiciones_pago                c on c.condicion = o.condicion_pago
				left  join t_ciudades                        d on d.ciudad = t.cod_ciudad and d.departamento = t.cod_dpto

			where
			  isnull(t.borrado,0)   = 0 and
			  isnull(t.bloqueo,0)   = 0 and 
			  o.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "'
			order by 
			 isnull(rtrim(ltrim(t.nombres)),'') asc";

      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'S_MATRIZ_EMPLEADO':
    {
      $sql = "SELECT 
				 E.KUNNR AS CODIGO_SAP,
				 E.BUKRS AS ORGANIZACION_VENTAS,
				 E.VKBUR AS OFICINA_VENTAS,
				 CAST (E.ZFECHAINI AS DATE) AS FH_CONTRATO,
				 E.ZSALARIO AS SALARIO,
				 E.ZCARGO AS ID_CARGO,
				 UPPER ( C.DESCRIPCION ) AS CARGO,
				 UPPER( CONCAT (T.NAME1,T.NAME2) ) AS NOMBRES,
				 T.STCD1 AS IDENTIFICACION, 
				 RIESGO, 
				 RECURSO,
				 UPPER(A.DESCRIPCION) AS VINCULACION,
			     ROUND ( DAYS_BETWEEN (CAST (E.ZFECHAINI AS DATE), CAST(CURRENT_DATE AS DATE))/360,2) AS ANTIGUEDAD,
				 UPPER(ORT01) AS CIUDAD,
			     U.BEZEI AS DPTO
				FROM ZHRT_EMPLEADO E 
				INNER JOIN KNA1           T ON T.KUNNR = E.KUNNR 
			    LEFT  JOIN ZHRT_CARGOS    C ON C.CODIGO = E.ZCARGO
			    LEFT  JOIN ZHRT_TIPCONTRA A ON A.CODIGO = E.ztipcontra
				INNER JOIN T005U          U ON U.BLAND  = t.REGIO AND U.LAND1 = 'CO' AND U.SPRAS='S' AND U.MANDT='400'
				WHERE 
					 E.BUKRS =  '" . $_SESSION[ 'ses_NumOrg' ] . "' and
					 T.AUFSD = ''    and
					 t.loevm = ''    and
					 zfechafin = '00000000' and
					 ztipcontra not in ('4', '8')
				ORDER BY 
				 UPPER( CONCAT (T.NAME1,T.NAME2) )";
      $result = generarArrayHana( $sql );
      echo json_encode( $result );
    }
    break;

  case 'S_CIUDADES':
    {
      $sql = "select
				  ciudad,
				  descripcion,
				  departamento,
				  pais,
				  id,
				  tipo_zona,
				  riesgo
				from t_ciudades";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'S_DEPARTAMENTOS':
    {
      $sql = "select descripcion,departamento from t_departamentos";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'S_ACTIVIDADES':
    {
      $sql = "select codigo,descripcion from t_actividades_economicas_riesgos";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'S_MATRIZ_PROVEEDORES':
    {
      //consulta SAP para obtener el promedio de compras y la ultima compra del proveedor
      $sql = "select
				   e.ekorg as org,
				   ltrim(e.lifnr,'0') as codigo_sap,
				   a.budat as fecha,
				   sum(a.dmbtr*100) as valor_neto
				from ekbe as a 
				join mara as b on a.mandt = b.mandt and a.matnr = b.matnr
				join ekko as e on e.mandt = a.mandt and e.ebeln = a.ebeln
				join ekpo as g on g.mandt = a.mandt and g.ebeln = a.ebeln and  g.ebelp = a.ebelp
				join makt as c on c.mandt = a.mandt and c.matnr = a.matnr
				join t023t as d on d.mandt = b.mandt and d.matkl = b.matkl
				join matdoc as k on k.mandt = a.mandt and k.mblnr = a.belnr and k.mjahr = a.gjahr
				join mlan as p on p.mandt = a.mandt and p.matnr = a.matnr and p.aland = 'CO'
				join TMKM1T as q on q.mandt = a.mandt and q.taxim = p.taxim
				where
				  a.mandt          = '400'   and
				  k.header_counter = 1  and
				  a.bewtp          = 'E' and
				  k.bwart          = '101' and
				  q.spras          = 'S'   and
				  q.land1          = 'CO' and 
				  a.budat between ADD_MONTHS(CURRENT_DATE, -6) and CURRENT_DATE
				group  by
				  e.ekorg,
				  e.lifnr,
				  a.budat";
      $nuevosDatos = generarArrayHana( $sql, 0 ); //Se utiliza parametro 0 para que no haga ninguna codificacion en la funcion de Hana

      mssql_query( "TRUNCATE TABLE T_PROVEEDORES_COMPRAS" );
      foreach ( $nuevosDatos as $dato ) {
        $query = "INSERT INTO T_PROVEEDORES_COMPRAS(
													[ORGANIZACION_VENTAS] ,
													[CODIGO_SAP] ,
													[FECHA] ,
													[VALOR] 
												   ) VALUES(
													'" . $dato[ "ORG" ] . "',
													'" . $dato[ "CODIGO_SAP" ] . "',
													'" . $dato[ "FECHA" ] . "',
													'" . $dato[ "VALOR_NETO" ] . "'
												 );";
        //echo $query;
        $insert = mssql_query( $query );
      }
      //Consulta de riesgos de proveedores
      $sqlProv = "select
					   t.codigo_sap,  
					   case 
						  when rtrim(ltrim(t.nombres)) is not null then upper(isnull(rtrim(ltrim(t.nombres)),''))+' | '+upper(isnull(rtrim(ltrim(t.razon_comercial)),''))
						  else upper(rtrim(ltrim(t.razon_comercial))) 
						end as razon_social,
						t.nit,
						case t.perfil_tributario
						when 'PN' then 'PERSONA NATURAL'
						when 'PJ' then 'PERSONA JURIDICA'
						end as tipo_persona,
						upper(d.descripcion) as ciudad,
						upper(h.descripcion) as dpto,
						t.pais,
						'C01' as condicion,
						'CONDICION ESTANDAR'as desc_condicion,
						t.cupo_credito,
						t.cod_dpto,
						t.cod_ciudad,
						e.codigo as ciiu,
						upper(r.descripcion) as actividad_economica,
						'SUMINISTRO BIENES' as tipo_proveedor,
						---RIESGOS---
						isnull(d.riesgo,0) as riesgo_jurisdiccion,
						1 as riesgo_cond_pago,
						1 as riesgo_tipo_servicio,
						r.riesgo as riesgo_ciiu,
						compras = isnull((select 
											round(isnull(sum(c.valor),0)/6,0) 
										   from t_proveedores_compras c
										   where 
											c.codigo_sap = t.codigo_sap and 
											c.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "'),0) ,
						riesgo_compras = isnull((select 
												   n.riesgo 
												 from t_terceros_transacciones_riesgos n 
												 where isnull((select 
																round(isnull(sum(c.valor),0)/6,0) 
															   from t_proveedores_compras c
															   where 
																c.codigo_sap = t.codigo_sap and 
																c.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "'),0) 
												 between n.monto_inicial and n.monto_final and n.tipo = 'P' ),0)
						---RIESGOS---
						from t_terceros t
						inner join t_terceros_actividad_economica    e on e.codigo_sap = t.codigo_sap
						inner join t_actividades_economicas_riesgos  r on r.codigo = e.codigo
						inner join t_ciudades                        d on d.ciudad = t.cod_ciudad and d.departamento = t.cod_dpto
						inner join t_departamentos                   h on h.departamento = t.cod_dpto
					where
					  t.codigo_sap in (select distinct 
					   						codigo_sap 
										from t_proveedores_compras 
										where 
											organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "')";
      $result = GenerarArray( $sqlProv, '' );
      echo json_encode( $result );
    }
    break;
  case 'S_JURISDICCION_PROV':
    $sql = "select distinct 
					  p.codigo_sap,
					  case 
						when rtrim(ltrim(t.nombres)) is not null then upper(isnull(rtrim(ltrim(t.nombres)),''))+' | '+upper(isnull(rtrim(ltrim(t.razon_comercial)),''))
						else upper(rtrim(ltrim(t.razon_comercial))) 
					  end as razon_social,
					  t.cod_ciudad,
					  t.cod_dpto,
					  e.codigo as actividad_economica
					from t_proveedores_compras p
					inner join t_terceros t on t.codigo_sap = p.codigo_sap
					left  join t_terceros_actividad_economica e on e.codigo_sap = t.codigo_sap
					where 
					p.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "' ";
    $result = GenerarArray( $sql, '' );
    echo json_encode( $result );
    break;
  case 'U_PROVEEDOR':
    {
      $codigo_sap = $_POST[ 'codigo_sap' ];
      $codigo_dpto = $_POST[ 'departamento' ];
      $codigo_ciudad = $_POST[ 'ciudad' ];
      $codigo_ciiu = $_POST[ 'ciiu' ];
      $sp = mssql_init( 'P_PROVEEDOR_SAGRILAF_U' );
      mssql_bind( $sp, '@CODIGO_SAP', $codigo_sap, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@COD_DPTO', $codigo_dpto, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@COD_CIUDAD', $codigo_ciudad, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@COD_CIIU', $codigo_ciiu, SQLVARCHAR, false, false );
      if ( mssql_execute( $sp ) ) {
        echo json_encode( array(
          'OK' => true,
          'Msg' => 'Datos actualizados correctamente'
        ) );
      } else {
        echo json_encode( array(
          'OK' => false,
          'Msg' => 'Error al intentar actualizar los datos, verifique e intente nuevamente.'
        ) );
      }
      mssql_free_statement( $sp );
    }
    break;
  case 'B_TERCEROS':
    {
      $texto = $_POST[ 'term' ];
      $sql = "select top 10
	              value = t.codigo_sap +' '+t.nombres,
				  t.nit_tipo,
				  t.nit,
				  t.nombres,
				  t.fecha_creacion,
				  o.oficina_ventas,
				  f.descripcion as nombre_oficina,
				  o.canal_distribucion,
				  t.codigo_sap
				from t_terceros t
				inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.canal_distribucion  in('10','30')
				inner join t_oficinas_ventas f on f.oficina_ventas = o.oficina_ventas
				where 
				 t.codigo_sap like '%$texto%' and 
				 o.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "'";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'B_TERCEROS_PROV':
    {
      $texto = $_POST[ 'term' ];
      $sql = "select top 10
				value = t.codigo_sap +' - '+t.nombres,
				t.nit_tipo,
				t.nit,
				t.nombres,
				t.fecha_creacion,
			    " . $_SESSION[ 'ses_NumOrg' ] . " as oficina_ventas,
			    " . $_SESSION[ 'ses_NumOrg' ] . " as nombre_oficina,
				t.codigo_sap
			  from t_terceros t
			  where 
			   t.codigo_sap like '%$texto%'";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'B_TERCEROS_DOC':
    {
      $sql = "select
				  s.id,
				  t.nit_tipo,
				  t.nit,
				  t.nombres,
				  t.fecha_creacion,
				  s.tipo,
				  s.organizacion_ventas,
				  isnull(s.oficina_ventas,'SIN ASIGNAR') as oficina_ventas,
				  isnull(f.descripcion,'SIN ASIGNAR') as nombre_oficina,
				  s.codigo_sap,
				  s.doc_lista_restrictiva,
				  s.doc_pep,
				  s.doc_accionistas,
				  s.doc_carta_sagrilaft,
				  s.doc_tto_datos
				from t_sagrilaft_doc s 
				inner join t_terceros t on t.codigo_sap = s.codigo_sap
				left  join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.organizacion_ventas = s.organizacion_ventas and o.canal_distribucion  in('10','30')
				left join t_oficinas_ventas f on f.oficina_ventas = o.oficina_ventas
				where 
				 s.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "' and 
				 s.tipo = '" . $_POST[ 'tipo' ] . "'";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'I_TERCEROS_DOC':
		//print_r($_POST);
		
		
    {
      $sql = "insert into t_sagrilaft_doc (
											tipo,
											organizacion_ventas,
											oficina_ventas,
											codigo_Sap,
											doc_lista_restrictiva, 
											doc_pep,
											doc_carta_sagrilaft,
											doc_tto_datos,
											doc_accionistas
										  )values(
										   '" . $_POST[ 'tipo' ] . "',
										   '" . $_SESSION[ 'ses_NumOrg' ] . "',
										   '" . $_POST[ 'oficina' ] . "',
										   '" . $_POST[ 'codigoSap' ] . "',
										   'file1_" . $_POST[ 'codigoSap' ] . "',
										   'file2_" . $_POST[ 'codigoSap' ] . "',
										   'file3_" . $_POST[ 'codigoSap' ] . "',
										   'file4_" . $_POST[ 'codigoSap' ] . "',
										   'file5_" . $_POST[ 'codigoSap' ] . "'
										  )";
      if ( mssql_query( $sql ) ) {
        echo json_encode( array(
          'status' => true,
          'msg' => 'Registro insertado correctamente'
        ) );
      } else {
        echo json_encode( array(
          'status' => false,
          'msg' => 'Error al insertar los datos'
        ) );
      }

    }
    break;
  case 'I_DOC_SAGRILAFT':
    {
      $sql = "insert into t_sagrilaft_doc_relacionados (
														   organizacion_ventas,
														   tipo,
														   archivo,
														   notas,
														   usuario,
														   fecha_hora	  
	                                                   )values(
														   '" . $_SESSION[ 'ses_NumOrg' ] . "',
														   '" . $_POST[ 'tipo' ] . "',
														   '" . $_POST[ 'archivo' ] . "',
														   '" . $_POST[ 'notas' ] . "',
														   '" . $_SESSION[ 'ses_Login' ] . "',
														   getdate()
													   )";
      if ( mssql_query( $sql ) ) {
        echo json_encode( array(
          'status' => true,
          'msg' => 'Registro insertado correctamente'
        ) );
      } else {
        echo json_encode( array(
          'status' => false,
          'msg' => 'Error al insertar los datos'
        ) );
      }
    }
    break;
  case 'S_DOC_SAGRILAFT':
    {
      $sql = "select 
				  t.id,
				  t.tipo,
				  case t.tipo
				  when 1 then 'Manual SAGRILAFT'
				  when 2 then 'Programa de ética empresarial'
				  when 3 then 'Matriz de riesgo'
				  when 4 then 'Actas de reunión gerencial'
				  when 5 then 'Resultados de auditorias'
				  when 6 then 'Informes enviados a las entidades de control'
				  when 7 then 'Hoja de vida del oficial de cumplimiento'
				  end as desc_tipo,
				  t.archivo,
				  t.notas, 
				  t.fecha_hora
				from t_sagrilaft_doc_relacionados t 
				where 
				  t.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "'";
      $result = GenerarArray( $sql, '' );
      echo json_encode( $result );
    }
    break;
  case 'D_DOC_SAGRILAFT':
    {
      $sql = "";
      $option = $_POST[ 'option' ];
      if ( $option == 1 ) {
        $sql = "delete from t_sagrilaft_doc_relacionados where id = " . $_POST[ 'id' ];
      } else {
        $sql = "delete from t_sagrilaft_doc where id = " . $_POST[ 'id' ];
      }
      if ( mssql_query( $sql ) ) {
        echo json_encode( array(
          'status' => true,
          'msg' => 'Registro insertado correctamente'
        ) );
      } else {
        echo json_encode( array(
          'status' => false,
          'msg' => 'Error al insertar los datos'
        ) );
      }

    }
    break;
}