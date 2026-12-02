<?php
include( 'funciones.php' );
session_start();
conectar();

function verificar_url( $url ) {
  //abrimos el archivo en lectura
  $id = @fopen( $url, "r" );
  //hacemos las comprobaciones
  if ( $id )$abierto = true;
  else $abierto = false;
  //devolvemos el valor
  return $abierto;
  //cerramos el archivo
  fclose( $id );
}


switch ( $_POST[ 'op' ] ) {
  case 'B_INFO_MATERIAL':
    {
      $sp = mssql_init( 'P_LOTES_MATERIALES_S' );
      mssql_bind( $sp, '@CODIGO', mb_strtoupper( $_POST[ "cod" ], "UTF-8" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORG', mb_strtoupper( $_POST[ "org" ], "UTF-8" ), SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      while ( $row = mssql_fetch_array( $r ) ) {

        $ruta = "https://dfnas.pwmultiroma.com/imagenesMateriales/" . $row[ "CODIGO_FOTO" ] . '.png';
        $datos[] = array(
          'CODIGO_MATERIAL' => $row[ "CODIGO_MATERIAL" ],
          'DESCRIPCION' => utf8_encode( $row[ "DESCRIPCION" ] ),
          'DESCRIPCION2' => utf8_encode( $row[ "DESCRIPCION2" ] ),
          'LAB' => utf8_encode( $row[ "LAB" ] ),
          'CODIGO_SAP' => $row[ "CODIGO_SAP" ],
          'CONTROLADO' => $row[ "CONTROLADO" ],
          'INSTITUCIONAL' => $row[ "INSTITUCIONAL" ],
          'INVIMA' => utf8_encode( $row[ "INVIMA" ] ),
          'BLOQUEO_VENTA' => $row[ "BLOQUEO_VENTA" ],
          'EAN' => $row[ "EAN" ],
          'CENTRO_SUMINISTRADOR' => $row[ "CENTRO_SUMINISTRADOR" ],
          'ALMACEN' => $row[ "ALMACEN" ],
          'STOCK' => $row[ "STOCK" ],
          'LOTE' => $row[ "LOTE" ],
          'EMBALAJE' => $row[ "EMBALAJE" ],
          'VENCIMIENTO' => $row[ "VENCIMIENTO" ],
          'FECHA_CREACION' => $row[ "FECHA_CREACION" ],
          'DIAS_CREACION' => $row[ "DIAS_CREACION" ],
          'RUTA' => $ruta
        );
      } //while
      echo json_encode( $datos );
      mssql_free_result( $r );
      mssql_close();
    }
    break;
  case 'B_FACTURACION_MES':
    {

      $sp = mssql_init( 'P_VENTAS_MES_A_MES' );
      mssql_bind( $sp, '@CODIGO_SAP', $_POST[ "cod" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORG', $_POST[ "org" ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );

      $matriz = [];
      $claves = array();
      $previo = $r;
      $keys = array_keys( mssql_fetch_array( $r ) );

      foreach ( $keys as $key ) {

        if ( !is_numeric( $key ) ) {
          if ( $key != 'CODIGO_SAP' ) {
            $claves[] = $key;
          }
        }
      } //foreach
      conectar();
      $sp2 = mssql_init( 'P_VENTAS_MES_A_MES' );
      mssql_bind( $sp2, '@CODIGO_SAP', $_POST[ "cod" ], SQLVARCHAR, false, false );
      mssql_bind( $sp2, '@ORG', $_POST[ "org" ], SQLVARCHAR, false, false );
      $r2 = mssql_execute( $sp2 );

      while ( $row = mssql_fetch_assoc( $r2 ) ) {

        foreach ( $claves as $k ) {

          if ( array_key_exists( $k, $row ) ) {
            $matriz[] = $row[ $k ] /*array($k=>$row[$k])*/ ;
          }
        }
      }

      echo json_encode( array(
        'claves' => $claves,
        'datos' => $matriz
      ) );
    }
    break;
  case 'B_TOP20_MATERIALES':
    {
      $sp = mssql_init( 'P_TOP20_MATERIALES' );
      mssql_bind( $sp, '@ANO', $_POST[ "ano" ], SQLINT4, false, false );
      mssql_bind( $sp, '@MES', $_POST[ "mes" ], SQLINT4, false, false );
      mssql_bind( $sp, '@CODIGO_SAP', $_POST[ "cod" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORGANIZACION', $_POST[ "org" ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_free_result( $r );
      mssql_close();
    }
    break;
  case 'GUARDA_SHOPING':
    {
      $listas = '';
      $entidad = '';
      if ( $_SESSION[ 'ses_OfcVentas' ] == '1100' || $_SESSION[ 'ses_OfcVentas' ] == '1200' ) {
        $entidad = 'CM';
        $listas = "'02','09'";
      }
      if ( $_SESSION[ 'ses_OfcVentas' ] == '2100' || $_SESSION[ 'ses_OfcVentas' ] == '2200' ) {
        $entidad = 'ROMA';
        $listas = "'51','59'";
      }

      $g = "SELECT vml.lista,
				   vml.valor_neto
			FROM V_MATERIALES_LISTAS vml

			WHERE vml.lista in (" . $listas . ") and
				  vml.oficina_ventas = '" . $_SESSION[ 'ses_OfcVentas' ] . "' and
				  vml.codigo_material = '" . $_POST[ 'shoping_codmaterial' ] . "' ";
      $lista1 = 0;
      $lista2 = 0;
      $quer = mssql_query( $g );
      $c = 0;
      while ( $row = mssql_fetch_array( $quer ) ) {
        if ( $entidad == 'CM' ) {
          if ( $row[ "lista" ] == '02' ) {
            $lista1 = $row[ "valor_neto" ];
          }
          if ( $row[ "lista" ] == '09' ) {
            $lista2 = $row[ "valor_neto" ];

          }
        }
        if ( $entidad == 'ROMA' ) {
          if ( $row[ "lista" ] == '51' ) {
            $lista1 = $row[ "valor_neto" ];
          }
          if ( $row[ "lista" ] == '59' ) {
            $lista2 = $row[ "valor_neto" ];

          }
        }


      }
      $sql = "INSERT INTO T_SHOPING_PRECIOS  (COD_SAP,
										LISTA,
										COD_MATERIAL,
										COMPETENCIA_ID,
										PRECIO_COMPETENCIA,
										USUARIO,OBSERVACION,
										FECHA,
										PRECIO_MATERIAL,
										OFICINA,
										LISTA5,
										LISTA9)
								VALUES ('" . $_POST[ 'codigo_sap' ] . "','" .
      $_POST[ 'shoping_lista' ] . "','" .
      $_POST[ 'shoping_codmaterial' ] . "','" .
      $_POST[ 'competencia' ] . "','" .
      $_POST[ 'valor_competencia' ] . "','" .
      $_POST[ 'shoping_usuario' ] . "','" .
      $_POST[ 'shoping_observacion' ] . "',getdate(),'" .
      $_POST[ 'shoping_preciomaterial' ] . "','" .
      $_POST[ "oficina" ] . "','" .
      $lista1 . "','" .
      $lista2 . "');";
      $q = mssql_query( $sql );
      mssql_close();
    }
    break;
  case 'B_CLIENTE':
    {
      $sql = "select  
                case 
                  when t.nombres is not null then upper(t.nombres)+' | '+upper(t.razon_comercial)
                  else upper(t.razon_comercial) 
                end as value,
                t.nombres,
                t.razon_comercial,
                t.codigo_sap,
                t.nit,
                t.email,
                isnull(t.telefono1,'-')+' '+isnull(t.telefono2,'-')+' '+isnull(t.telefono3,'-') as telefonos,
                isnull(t.cupo_credito,0) as cupo_credito,
                t.direccion,
                isnull(t.ciudad,'N/A') as ciudad,
                f.oficina_ventas as bodega,
                f.descripcion as bodega_desc,
                o.lista,
                o.condicion_pago, 
                isnull(v.nombres,'NA') as vendedor,
                isnull(v.telefono1,'') as telefono_vendedor,
                isnull(l.nombres,'NA') as televendedor,
                isnull(l.telefono1,'') as telefono_televendedor,
                o.institucional,
                o.controlados,
                c.dias as dias_pago,
                c.descuento as descuento_financiero,
                o.grupo1,
                o.grupo2,
                o.grupo3,
                o.grupo4,
                o.grupo5
                from t_clientes_convocatoria s
                inner join t_terceros 			   t on t.codigo_sap = s.codigo_sap
                inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.canal_distribucion  = 10 
                inner join t_oficinas_ventas       f on f.oficina_ventas      = o.oficina_ventas and f.organizacion_ventas = o.organizacion_ventas
                left join t_condiciones_pago       c on c.condicion = o.condicion_pago
                left join t_terceros               v on v.codigo_sap = o.codigo_vendedor
                left join t_terceros               l on l.codigo_sap = o.codigo_televendedor
                where
                  s.id_evento           = 269 and --id del evento activo de convocatoria de ADG 
                  isnull(t.borrado,0)   = 0 and
                  isnull(t.bloqueo,0)   = 0 and 
                  o.organizacion_ventas =" . mb_strtoupper( $_POST[ "org" ], "UTF-8" );
      //echo  $sql;
      $datos = array();

      $q = mssql_query( $sql );

      while ( $row = mssql_fetch_array( $q ) ) {
        $datos[] = array(
          'nombres' => utf8_encode( $row[ "nombres" ] ),
          'razon_comercial' => utf8_encode( $row[ "razon_comercial" ] ),
          'codigo_sap' => $row[ "codigo_sap" ],
          'nit' => $row[ "nit" ],
          'email' => utf8_encode( $row[ "email" ] ),
          'telefonos' => $row[ "telefonos" ],
          'cupo_credito' => $row[ "cupo_credito" ],
          'direccion' => utf8_encode( $row[ "direccion" ] ),
          'ciudad' => utf8_encode( $row[ "ciudad" ] ),
          'bodega' => $row[ "bodega" ],
          'bodega_desc' => utf8_encode( $row[ "bodega_desc" ] ),
          'lista' => $row[ "lista" ],
          'condicion_pago' => $row[ "condicion_pago" ],
          'vendedor' => utf8_encode( $row[ "vendedor" ] ),
          'televendedor' => utf8_encode( $row[ "televendedor" ] ),
          'telefono_vendedor' => $row[ "telefono_vendedor" ],
          'telefono_televendedor' => $row[ "telefono_televendedor" ],
          'institucional' => $row[ "institucional" ],
          'controlados' => $row[ "controlados" ],
          'dias_pago' => $row[ "dias_pago" ],
          'descuento_financiero' => $row[ "descuento_financiero" ],
          'grupo1' => $row[ "grupo1" ],
          'grupo2' => $row[ "grupo2" ],
          'grupo3' => $row[ "grupo3" ],
          'grupo4' => $row[ "grupo4" ],
          'grupo5' => $row[ "grupo5" ]
        );
      } //while

      echo json_encode( $datos );
      mssql_free_result( $q );
      mssql_close();
      //echo json_encode(GenerarArray($sql,""));*/
    }
    break;
  case 'B_PRODUCTOS':
    {

      if ( !isset( $_POST[ "numero" ] ) ) {
        $_POST[ "numero" ] = 0;
      }

      if ( $_POST[ "numero" ] == '' ) {
        $_POST[ "numero" ] = 0;
      }

      if ( $_POST[ 'TipoPed' ] == 'N' ) {
        switch ( $_SESSION[ "ses_DepId" ] ) {
          case '1':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '2':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '3':
            {
              $clase = 'ZPWV';
            }
            break; //Vendedores
          case '4':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '5':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '6':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '7':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '8':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '9':
            {
              $clase = 'ZPWP';
            }
            break; //Proovedor
          case '10':
            {
              $clase = 'ZPWC';
            }
            break; //Clientes
          case '11':
            {
              $clase = 'ZPWT';
            }
            break; //Transferencistas internas
          case '12':
            {
              $clase = 'ZPWL';
            }
            break; //Televendedores
          case '13':
            {
              $clase = 'ZPWT';
            }
            break; //Transferencistas Externas
          default:
            {
              $clase = 'ZPWA';
            }
        }
      } else {
        $clase = 'ZPIC';
      }
      $sql = "select
			  m.codigo_material,
			  m.descripcion,
			  lote = (  select  top 1  
						  convert(varchar(30),d.vencimiento, 120) 
						from t_materiales_stock d 
						where 
						  d.codigo_material = m.codigo_material and 
						  d.oficina_ventas = '" . $_POST[ "bodega" ] . "' and   
						  isnull(d.stock,0)>2 and d.vencimiento > getdate()  
						order by 
						  convert(varchar(30),d.vencimiento, 120)   
			  ) ,
			  m.valor_unitario,
			  m.iva,
			  m.descuento,
			  m.stock ,
			  cast(m.valor_neto as money) as valor_neto,
			  cast(m.valor_bruto as money) as valor_bruto,
			  isnull(m.bonificado,'0') as bonificado,
			  m.desc_bonificado,
			  m.desc_bonificado_n,
			  isnull(m.stock_bonificado,0) as stock_bonificado,
			  m.cant_bonificado,
			  m.cant_regular,
			  m.condicion_b,
			  m.stock_prepack,
			  cant_pedido     = isnull((select d.cantidad    from t_pedidos_detalle_tmp d where d.codigo = m.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
			  id_pedido       = isnull((select d.id          from t_pedidos_detalle_tmp d where d.codigo = m.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
			  vlr_pedido      = isnull((select d.valor_total from t_pedidos_detalle_tmp d where d.codigo = m.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
			  grupo_articulos = isnull(m.grupo_articulos,'NA'),
			  dias_creacion,
			  fecha_creacion,
			  img1,
			  img2";
      if ( $clase == 'ZPWC' ) { //Restriccion para que los descuentos de clase ZPWC sean solo para clientes Droguistas es decir 100
        if ( $_POST[ 'Grp1' ] == '100' ) {
          $sql .= ", descuento_adg = isnull((select top 1 
			                              d.descuento 
										from t_descuentos_adg d 
										where  
										  d.codigo_material = m.codigo_material and
										  (d.clase_pedido   = '" . $clase . "' or d.clase_pedido = '*') and
										  (d.lista = m.lista or d.lista = '*') and
										  (d.oficina_ventas     = m.oficina_ventas or d.oficina_ventas = '*') and
										  (d.codigo_sap = '*' or d.codigo_sap = '" . $_POST[ 'CodigoSAP' ] . "') and 
										  d.organizacion_ventas = m.organizacion_ventas and 
										  cast (d.fecha_inicial as date) <= cast (getdate() as date) and 
										  cast (d.fecha_final   as date) >= cast (getdate() as date)),0)";
        } else {
          $sql .= ", descuento_adg = 0";
        }
      } else {
        $sql .= ", descuento_adg = isnull((select top 1 
			                              d.descuento 
										from t_descuentos_adg d 
										where  
										  d.codigo_material = m.codigo_material and
										  (d.clase_pedido   = '" . $clase . "' or d.clase_pedido = '*') and
										  (d.lista = m.lista or d.lista = '*') and
										  (d.oficina_ventas     = m.oficina_ventas or d.oficina_ventas = '*') and
										  (d.codigo_sap = '*' or d.codigo_sap = '" . $_POST[ 'CodigoSAP' ] . "') and 
										  d.organizacion_ventas = m.organizacion_ventas and 
										  cast (d.fecha_inicial as date) <= cast (getdate() as date) and 
										  cast (d.fecha_final   as date) >= cast (getdate() as date)),0)";
      }

      $sql .= " from V_MATERIALES m 
			where
			    isnull(m.bloqueo_venta,0) = 0 and 
				isnull(m.anulada,0)       = 0 and							
				m.oficina_ventas          = '" . $_POST[ "bodega" ] . "' and
				m.lista                   = '" . $_POST[ "lista" ] . "' ";
      //Restriccion de codigos plan odontologos 11000
      if ( $_SESSION[ 'ses_RolesId' ] == '53' || //Vendedor LAF
        $_SESSION[ 'ses_RolesId' ] == '54' //Transferencista LAF
      ) {
        $sql .= " and m.tipo_material in('ZFAR','ZFAO','ZOBS','ZFAL','ZREG','ZEPS','ZFEV')";
      } else {
        $sql .= " and m.tipo_material in('ZFAR','ZFAO','ZOBS','ZFAL','ZREG','ZEPS')";
      }
      $sql .= " and (m.valor_unitario > 0 /*or m.tipo_material = 'ZOBS'*/)";

      //restriccion para productos de Henkel canal tradicional usuarios internos
      if ( ( $_SESSION[ 'ses_RolesId' ] != '12' && //Televendedores
          $_SESSION[ 'ses_RolesId' ] != '14' && //Vendedores
          $_SESSION[ 'ses_RolesId' ] != '1' && //Administrador
          $_SESSION[ 'ses_RolesId' ] != '13' && //Coordinadores de contact
          $_SESSION[ "ses_NitPro" ] != '860000751' ) //restriccion para productos de Henkel canal tradicional - transferencistas
      ) {
        $sql .= " and m.grupo_articulos <> 'ROMA2570' 
			          and m.grupo_articulos <> 'HENK1301'";
      }
      //validacion para que traiga solo los productos corresponientes al laboratorio para el caso de transferencistas y proveedores
      if (
        $_SESSION[ 'ses_RolesId' ] == 11 or //Transferencistas externas
        $_SESSION[ 'ses_RolesId' ] == 9 or //Proveedores
        $_SESSION[ 'ses_RolesId' ] == 54 or //Transferencistas LAF
        $_SESSION[ 'ses_RolesId' ] == 120 //Transferencias internas
      ) {
        switch ( $_SESSION[ "ses_NitPro" ] ) {
          case '817001644':
            {
              $w = "nit like('%817001644%') OR nit like('%800226384%') OR  
				                            nit like('%830010337%') OR nit like('%60003476%')";
            }
            break; //GENFAR-SANOFY-MEDLEY
          case '900735454':
            {
              $w = "nit like('%900735454%') OR nit like('%830109901%')";
            }
            break; //PADEL   - 3Q
          case '800174633':
            {
              $w = "nit like('%800174633%') OR nit like('%860074358%')";
            }
            break; //BUSSIE  - LABINCO
          case '890902165':
            {
              $w = "nit like('%890902165%') OR nit like('%900436298%')";
            }
            break; //LAPROFF - LEBRIUT
          case '800168135':
            {
              $w = "nit like('%800168135%') OR nit like('%900136364%')";
            }
            break; //FARPAQ  - PFFARMACEUTICA
          case '860501437':
            {
              $w = "nit like('%860501437%') OR nit like('%800194450%')";
            }
            break; //ARMOFAR - QUIMICA PATRIC
          case '900145434':
            {
              $w = "nit like('%900145434%') OR nit like('%900710313%')";
            }
            break; //UNIDOS NAC. - LAB. BIO LINE
          case '890300684':
            {
              $w = "nit like('%890300684%') OR nit like('%900253413%') OR nit like('%9012034074%')";
            }
            break;
          case '860001942':
            {
              $w = "nit like('%900716452%') OR nit like('%860001942%')";
            }
            break; //BAYER -EXCELTIS
          case '89030146':
            {
              $w = "nit like('%89030146%')  OR nit like('%900238878%')";
            }
            break; //LAFRANCOL - SUNSTAR
          case '811000967':
            {
              $w = "nit like('%811000967%') OR nit like('%860001642%')";
            }
            break; //REMO - LICOL
          case '900809229':
            {
              $w = "nit like('%900809229%') OR nIt lIke('%900786357%')";
            }
            break; //GSK && PFIZER
          case '901203407':
            {
              $w = "nit like('%901203407%') OR nIt lIke('%900253413%')";
            }
            break; //RB HEALTH - Mead Johnso
          case '890106527':
            {
              $w = "nit like('%890106527%') OR nIt lIke('%900724712%')";
            }
            break; //Procaps - Rimco 	
          case '800232359':
            {
              $w = "nit like('%800232359%') OR nIt lIke('%900303567%')";
            }
            break; //BCN - FAES 
            //transferencista SUPERNUMERARIA VOSPINA --VALENTINA 
          case "999999": //padel && 3Q
            $w = "  
						          nit like('%900735454%') OR
						          nit like('%830109901%') OR
						          nit like('%860507994%') OR
							      nit like('%900828998%') OR
								  nit like('%805030336%') ";
            break;
          case "888888":
            $w = "     /*UNILEVER*/
						          nit like('%860002518%') OR
								  /*CRUZ AZUL*/
						          nit like('%900703991%') OR
								  /*BAYER*/
						          nit like('%860001942%')";
            break;
          default:
            {
              $w = "nit like('%" . $_SESSION[ "ses_NitPro" ] . "%')";
            }
            break; //DEFAULT
        }
        $sql .= " and m.codigo_sap in(select codigo_sap from t_terceros where " . $w . " ) ";
      }
      //validacion para productos institucionales dependiendo de la condicion del cliente
      if ( $_POST[ "eps" ] == 'NO' ) {
        $sql .= " and m.institucional = 0";
      }
      //validacion para productos controlados dependiendo de la condicion del cliente
      if ( $_POST[ "ctrl" ] == 'NO' ) {
        $sql .= " and m.controlado = 0";
      }
      //Filtro de busqueda para disponibilidad de inventario
      if ( $_POST[ "f_sto" ] == 1 ) {
        $sql .= " and m.stock > 0";
      }
      //Filtro de busqueda para descuentos
      //----Comentado 30-03-2021-----///if($_POST["f_dto"] == 1){$sql .= " and m.descuento > 0";}
      //Filtro de busqueda para productos bonificados 
      //----Comentado 30-03-2021-----///if($_POST["f_bon"] == 1){$sql .= " and isnull(m.bonificado,'0') <> '0' and isnull(m.stock_bonificado,0)>0";}
      //Validacion de codigos 8000 para que los clientes no los pueda visualizar
      if ( $_SESSION[ 'ses_RolesId' ] == 10 ) {
        $sql .= " and m.codigo_material not like '8000%'";
      }

      //Se validan productos de venta exclusiva interna - bloqueo externo	 - 17-03-2020 - CBM		
      if ( //$_SESSION['ses_RolesId'] == 9  || //Proveedores
        //$_SESSION['ses_RolesId'] == 11 || //Transferencistas
        $_SESSION[ 'ses_RolesId' ] == 10 //Clientes
      ) {
        $sql .= " and m.bloqueo_externo = 0";
      }
      //------------------------------------------------------------------

      $datos = array();

      $q = mssql_query( $sql );

      while ( $row = mssql_fetch_array( $q ) ) {
        if ( $row[ 'descuento_adg' ] > 0 ) {
          $neto = round( ( $row[ "valor_unitario" ] * ( 1 - ( ( $row[ "descuento" ] + $row[ "descuento_adg" ] ) / 100 ) ) ) * ( 1 + ( $row[ "iva" ] / 100 ) ), 0 );
        } else {
          $neto = $row[ 'valor_neto' ];
        }


        if ( $clase == 'ZPWC' ) { //Restriccion para que los descuentos de clase ZPWC sean solo para clientes Droguistas es decir 100
          if ( $_POST[ 'Grp1' ] == '100' && ( int )$row[ "descuento_adg" ] > 0 ) {

            $descripcion = 'OFERTA EXCLUSIVA CLIENTE WEB : ' . utf8_encode( trim( $row[ "descripcion" ] ) ) . ' - ' . utf8_encode( trim( $row[ "grupo_articulos" ] ) ) . ' - ' . utf8_decode( trim( $row[ "lote" ] ) );
          } else {
            $descripcion = utf8_encode( trim( $row[ "descripcion" ] ) ) . ' - ' . utf8_encode( trim( $row[ "grupo_articulos" ] ) ) . ' - ' . utf8_decode( trim( $row[ "lote" ] ) );
          }
        } else {
          $descripcion = utf8_encode( trim( $row[ "descripcion" ] ) ) . ' - ' . utf8_encode( trim( $row[ "grupo_articulos" ] ) ) . ' - ' . utf8_decode( trim( $row[ "lote" ] ) );
        }
        $datos[] = array(
          'codigo_material' => $row[ "codigo_material" ],
          'descripcion' => $descripcion,
          'valor_unitario' => $row[ "valor_unitario" ],
          'iva' => $row[ "iva" ],
          'descuento' => ( $row[ "descuento" ] + $row[ "descuento_adg" ] ),
          'stock' => $row[ "stock" ],
          'valor_neto' => $neto,
          'valor_bruto' => $row[ "valor_bruto" ],
          'bonificado' => $row[ "bonificado" ],
          'desc_bonificado_n' => utf8_encode( $row[ "desc_bonificado_n" ] ),
          'stock_bonificado' => $row[ "stock_bonificado" ],
          'cant_bonificado' => $row[ "cant_bonificado" ],
          'cant_regular' => $row[ "cant_regular" ],
          'condicion_b' => $row[ "condicion_b" ],
          'stock_prepack' => $row[ "stock_prepack" ],
          'cant_pedido' => $row[ "cant_pedido" ],
          'id_pedido' => $row[ "id_pedido" ],
          'vlr_pedido' => $row[ "vlr_pedido" ],
          'fecha_inicio' => '',
          'fecha_fin' => '',
          'lista' => '',
          'oficina_ventas' => '',
          'anulado' => '',
          'grupo_articulos' => utf8_encode( trim( $row[ "grupo_articulos" ] ) ),
          'descuento_adg' => $row[ "descuento_adg" ],
          'dias_creacion' => $row[ "dias_creacion" ],
          'fecha_creacion' => $row[ "fecha_creacion" ],
          'img1' => $row[ "img1" ],
          'img2' => $row[ "img2" ],
          'op_inf' => '0',
          'SQL' => $sql
        );
        //print_r($datos);
      }

      $sql = "select 
			  k.fecha_inicio,
			  k.fecha_fin,
			  k.lista, 
			  k.oficina_ventas,
			  k.anulado,
			  k.codigo_material,
			  k.descripcion,
			  isnull(k.valor_unitario,0) as valor_unitario,
			  k.iva,
			  k.descuento,
			  k.stock,
			  isnull(cast(k.valor_neto as money),0) as valor_neto,
			  0 as valor_bruto,
			  k.bonificado,
			  k.desc_bonificado,
			  k.stock_bonificado,
			  k.cant_bonificado,
			  cant_pedido = isnull((select d.cantidad from t_pedidos_detalle_tmp d where d.codigo = k.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
		      id_pedido   = isnull((select d.id from t_pedidos_detalle_tmp d where d.codigo = k.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
		      vlr_pedido  = isnull((select d.valor_total from t_pedidos_detalle_tmp d where  d.codigo = k.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
			  k.codigo_sap
			from v_materiales_kit k 
			where 
			k.anulado        = 0 and
			k.fecha_inicio  <= cast(getdate() as date) and 
			k.fecha_fin     >= cast(getdate() as date) and 
			k.lista          = '" . $_POST[ "lista" ] . "'   and 
			k.oficina_ventas = '" . $_POST[ "bodega" ] . "'   ";

      $sql .= " and stock > 0 ";

      //validacion para que traiga solo los productos corresponientes al laboratorio para el caso de transferencistas y proveedores
      if ( $_SESSION[ 'ses_RolesId' ] == 11 or $_SESSION[ 'ses_RolesId' ] == 9 ) {
        switch ( $_SESSION[ "ses_NitPro" ] ) {
          //GENFAR-SANOFY-MEDLEY-BERHINGER
          case '817001644':
            {
              $w = "nit like('%817001644%') OR nit like('%800226384%') OR 
			                           nit like('%830010337%') OR  nit like('%860000753%')";
            }
            break;
            //PADEL - 3Q
          case '900735454':
            {
              $w = "nit like('%900735454%') OR nit like('%830109901%')";
            }
            break;
            //BUSSIE - LABINCO
          case '800174633':
            {
              $w = "nit like('%800174633%') OR nit like('%860074358%')";
            }
            break;
            //LAPROFF - LEBRIUT
          case '890902165':
            {
              $w = "nit like('%890902165%') OR nit like('%900436298%')";
            }
            break;
            //FARPAQ - PFFARMACEUTICA
          case '800168135':
            {
              $w = "nit like('%800168135%') OR nit like('%900136364%')";
            }
            break;
            //ARMOFAR - QUIMICA PATRIC
          case '860501437':
            {
              $w = "nit like('%860501437%') OR nit like('%800194450%')";
            }
            break;
            //UNIDOS NAC. - LAB. BIO LINE
          case '900145434':
            {
              $w = "nit like('%900145434%') OR nit like('%900710313%')";
            }
            break;
            //RECKIT. - MEAD JOHNSONS
          case '890300684':
            {
              $w = "nit like('%890300684%') OR nit like('%900253413%') OR nit like('%901203407%')";
            }
            break;
            //DEFAULT
          default:
            {
              $w = "nit like('%" . $_SESSION[ "ses_NitPro" ] . "%')";
            }
            break;
        }
        $sql .= "  and k.codigo_sap in(select codigo_sap from t_terceros where " . $w . ")";
      }
      $q = mssql_query( $sql );


      while ( $row = mssql_fetch_array( $q ) ) {

        $datos[] = array(
          'codigo_material' => $row[ "codigo_material" ],
          'descripcion' => utf8_encode( $row[ "descripcion" ] ),
          'valor_unitario' => $row[ "valor_unitario" ],
          'iva' => $row[ "iva" ],
          'descuento' => $row[ "descuento" ],
          'stock' => $row[ "stock" ],
          'valor_neto' => $row[ "valor_neto" ],
          'valor_bruto' => $row[ "valor_bruto" ],
          'bonificado' => $row[ "bonificado" ],
          'desc_bonificado_n' => '',
          'stock_bonificado' => $row[ "stock_bonificado" ],
          'cant_bonificado' => $row[ "cant_bonificado" ],
          'cant_regular' => 0,
          'condicion_b' => 0,
          'stock_prepack' => 0,
          'cant_pedido' => $row[ "cant_pedido" ],
          'id_pedido' => $row[ "id_pedido" ],
          'vlr_pedido' => ( float )$row[ "vlr_pedido" ],
          'fecha_inicio' => $row[ "fecha_inicio" ],
          'fecha_fin' => $row[ "fecha_fin" ],
          'lista' => $row[ "lista" ],
          'oficina_ventas' => $row[ "oficina_ventas" ],
          'anulado' => $row[ "anulado" ],
          'op_inf' => '1'
        );
      }

      echo json_encode( $datos );
      mssql_free_result( $q );
      mssql_close();
      //echo  $sql;
    }
    break;
  case "B_EAN":
    $sql = "SELECT 
						CODIGO_MATERIAL,
						EAN 
						FROM T_MATERIALES_EAN
						WHERE ISNULL(EAN,'0')<>'0' AND  ISNULL(ANULADO,0)=0
			";
    $q = mssql_query( $sql );
    $arr_ean = array();
    while ( $e = mssql_fetch_array( $q ) ) {
      $arr_ean[] = array(
        'ean' => utf8_encode( trim( $e[ "EAN" ] ) ),
        'codigo_material' => ( trim( $e[ "CODIGO_MATERIAL" ] ) )
      );
    } //w
    echo json_encode( $arr_ean );
    mssql_free_result( $q );
    mssql_close();
    break;


  case 'B_PRODUCTOS_KIT':
    {

      $sql = "select 
			  k.fecha_inicio,
			  k.fecha_fin,
			  k.lista, 
			  k.oficina_ventas,
			  k.anulado,
			  k.codigo_material,
			  k.descripcion,
			  isnull(k.valor_unitario,0) as valor_unitario,
			  k.iva,
			  k.descuento,
			  k.stock,
			  isnull(cast(k.valor_neto as money),0) as valor_neto,
			  0 as valor_bruto,
			  k.bonificado,
			  k.desc_bonificado,
			  k.stock_bonificado,
			  k.cant_bonificado,
			  cant_pedido = isnull((select d.cantidad from t_pedidos_detalle_tmp d where d.codigo = k.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
		      id_pedido   = isnull((select d.id from t_pedidos_detalle_tmp d where d.codigo = k.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
		      vlr_pedido  = isnull((select d.valor_total from t_pedidos_detalle_tmp d where  d.codigo = k.codigo_material and d.numero = " . $_POST[ "numero" ] . "),0),
			  k.codigo_sap
			from v_materiales_kit k 
			where 
			k.anulado        = 0 and
			k.fecha_inicio  <= cast(getdate() as date) and 
			k.fecha_fin     >= cast(getdate() as date) and 
			k.lista          = '" . $_POST[ "lista" ] . "'   and 
			k.oficina_ventas = '" . $_POST[ "bodega" ] . "'   ";

      $sql .= " and stock > 0 ";

      //validacion para que traiga solo los productos corresponientes al laboratorio para el caso de transferencistas y proveedores
      if ( $_SESSION[ 'ses_RolesId' ] == 11 or $_SESSION[ 'ses_RolesId' ] == 9 ) {
        switch ( $_SESSION[ "ses_NitPro" ] ) {
          //GENFAR-SANOFY-MEDLEY-BERHINGER
          case '817001644':
            {
              $w = "nit like('%817001644%') OR nit like('%800226384%') OR 
			                           nit like('%830010337%') OR  nit like('%860000753%')";
            }
            break;
            //PADEL - 3Q
          case '900735454':
            {
              $w = "nit like('%900735454%') OR nit like('%830109901%')";
            }
            break;
            //BUSSIE - LABINCO
          case '800174633':
            {
              $w = "nit like('%800174633%') OR nit like('%860074358%')";
            }
            break;
            //LAPROFF - LEBRIUT
          case '890902165':
            {
              $w = "nit like('%890902165%') OR nit like('%900436298%')";
            }
            break;
            //FARPAQ - PFFARMACEUTICA
          case '800168135':
            {
              $w = "nit like('%800168135%') OR nit like('%900136364%')";
            }
            break;
            //ARMOFAR - QUIMICA PATRIC
          case '860501437':
            {
              $w = "nit like('%860501437%') OR nit like('%800194450%')";
            }
            break;
            //UNIDOS NAC. - LAB. BIO LINE
          case '900145434':
            {
              $w = "nit like('%900145434%') OR nit like('%900710313%')";
            }
            break;
            //RECKIT. - MEAD JOHNSONS
          case '890300684':
            {
              $w = "nit like('%890300684%') OR nit like('%900253413%') OR nit like('%901203407%')";
            }
            break;
            //DEFAULT
          default:
            {
              $w = "nit like('%" . $_SESSION[ "ses_NitPro" ] . "%')";
            }
            break;
        }
        $sql .= "  and k.codigo_sap in(select codigo_sap from t_terceros where " . $w . ")";
      }
      $q = mssql_query( $sql );
      $datos = array();

      while ( $row = mssql_fetch_array( $q ) ) {

        $datos[] = array(
          'codigo_material' => $row[ "codigo_material" ],
          'descripcion' => utf8_encode( $row[ "descripcion" ] ),
          'valor_unitario' => $row[ "valor_unitario" ],
          'iva' => $row[ "iva" ],
          'descuento' => $row[ "descuento" ],
          'stock' => $row[ "stock" ],
          'valor_neto' => $row[ "valor_neto" ],
          'valor_bruto' => $row[ "valor_bruto" ],
          'bonificado' => $row[ "bonificado" ],
          'desc_bonificado_n' => '',
          'stock_bonificado' => $row[ "stock_bonificado" ],
          'cant_bonificado' => $row[ "cant_bonificado" ],
          'cant_regular' => 0,
          'condicion_b' => 0,
          'stock_prepack' => 0,
          'cant_pedido' => $row[ "cant_pedido" ],
          'id_pedido' => $row[ "id_pedido" ],
          'vlr_pedido' => ( float )$row[ "vlr_pedido" ],
          'fecha_inicio' => $row[ "fecha_inicio" ],
          'fecha_fin' => $row[ "fecha_fin" ],
          'lista' => $row[ "lista" ],
          'oficina_ventas' => $row[ "oficina_ventas" ],
          'anulado' => $row[ "anulado" ],
          'op_inf' => '1'
        );
      } // while($row = mssql_fetch_array($q)){
      echo json_encode( $datos );
      mssql_free_result( $q );
      mssql_close();
    }
    break;
  case 'B_INFO_KIT':
    {
      $sql = "SELECT 
				  M.CODIGO_MATERIAL,
				  CASE WHEN M.DESCRIPCION2 IS NULL THEN M.DESCRIPCION ELSE M.DESCRIPCION2 END AS DESCRIPCION,
				  K.CANTIDAD,
				  ISNULL(M.IVA,0) AS IVA,
				  ISNULL(D.DESCUENTO,0) AS DESCUENTO,
				  ISNULL(L.VALOR_UNITARIO,0) AS VALOR_UNITARIO,
				  VALOR_NETO  = ISNULL(ROUND(L.VALOR_UNITARIO*(1+ISNULL((M.IVA/100),0))*(1-ISNULL(( CASE 
								 WHEN (ISNULL(D.TIPO_DESCUENTO,'PR') = 'CO' AND ISNULL(L.COSTO_UNITARIO,0) > 0) THEN 
								 ROUND((ISNULL(L.COSTO_UNITARIO,0) * (ISNULL(D.DESCUENTO,0)/100)*100)/L.VALOR_UNITARIO,2)
								 ELSE ISNULL(D.DESCUENTO,0)
								END/100),0)),0),0)

				FROM T_MATERIALES_KIT K 
				INNER JOIN T_MATERIALES M ON M.CODIGO_MATERIAL = K.CODIGO_MATERIAL
				LEFT  JOIN T_DESCUENTOS D ON D.CODIGO_MATERIAL = M.CODIGO_MATERIAL AND 
											 D.OFICINA_VENTAS  = K.OFICINA_VENTAS AND
											 CAST(D.FECHA_INICIO AS DATE) <= CAST(GETDATE() AS DATE) AND 
											 CAST(D.FECHA_FIN AS DATE)    >= CAST(GETDATE() AS DATE) AND
											 D.LISTA = '" . $_POST[ 'lst' ] . "'
				LEFT  JOIN T_MATERIALES_LISTAS  L ON L.CODIGO_MATERIAL  = K.CODIGO_MATERIAL AND 
													 L.LISTA = '" . $_POST[ 'lst' ] . "' AND 
													 L.OFICINA_VENTAS = K.OFICINA_VENTAS
                WHERE 
				  K.CODIGO_KIT        = '" . $_POST[ 'cod' ] . "' AND 
				  ISNULL(K.ANULADO,0) = 0 AND 
				  K.OFICINA_VENTAS    = '" . $_POST[ 'ofi' ] . "'";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'B_DESTINATARIO':
    {
      $sql = "select 
			  d.id,
			  d.direccion+' - '+s.descripcion+' - '+c.descripcion as direccion
			from t_terceros_dir d 
			inner join t_departamentos s on s.departamento = d.departamento
			inner join t_ciudades c on c.ciudad = d.ciudad and c.departamento = d.departamento  
			where 
			d.CODIGO_SAP = '" . mb_strtoupper( $_POST[ "codSap" ], "UTF-8" ) . "'";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'I_PEDIDO_ENCABEZADO':
    {
      $id = "";
      $clase = "";
      //clase queda pendiente definir eso
      if ( $_POST[ 'tipoPed' ] == 'N' ) {
        switch ( $_SESSION[ "ses_DepId" ] ) {
          case '1':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '2':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '3':
            {
              $clase = 'ZPWV';
            }
            break; //Vendedores
          case '4':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '5':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '6':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '7':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '8':
            {
              $clase = 'ZPWA';
            }
            break; //Administrativos
          case '9':
            {
              $clase = 'ZPWP';
            }
            break; //Proovedor
          case '10':
            {
              $clase = 'ZPWC';
            }
            break; //Clientes
          case '11':
            {
              $clase = 'ZPWT';
            }
            break; //Transferencistas internas
          case '12':
            {
              $clase = 'ZPWL';
            }
            break; //Televendedores
          case '13':
            {
              $clase = 'ZPWT';
            }
            break; //Transferencistas Externas
          default:
            {
              $clase = 'ZPWA';
            }
        }
      } else {
        $clase = 'ZPIC';
      }

      $visible = 0;

      $sp = mssql_init( 'P_PEDIDO_ENCABEZADO_I' );
      mssql_bind( $sp, '@ORGANIZACION_VENTAS', mb_strtoupper( $_POST[ "organizacion_ventas" ], "UTF-8" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA_VENTAS', mb_strtoupper( $_POST[ "oficina_ventas" ], "UTF-8" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CLASE', mb_strtoupper( $clase, "UTF-8" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CANAL_DISTRIBUCION', mb_strtoupper( $_POST[ "canal_distribucion" ], "UTF-8" ), SQLINT4, false, false );
      mssql_bind( $sp, '@CODIGO_SAP', mb_strtoupper( $_POST[ "codigo_sap" ], "UTF-8" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@DESTINATARIO', mb_strtoupper( $_POST[ "codigo_sap" ], "UTF-8" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@USUARIO', utf8_decode( $_SESSION[ 'ses_Login' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CODIGO_DIRECCION', $_POST[ 'destinatario' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@VISIBLE', $visible, SQLINT4, false, false );
      mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );
      mssql_execute( $sp );
      if ( $id > 0 ) {
        echo $id;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'I_PEDIDO_DETALLE':
    {
      $id = "";

      $sp = mssql_init( 'ZP_PEDIDO_DETALLE_I' );
      mssql_bind( $sp, '@NUMERO', $_POST[ "NumPed" ], SQLINT4, false, false );
      mssql_bind( $sp, '@CODIGO', $_POST[ "codigo" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CANTIDAD', $_POST[ "cant" ], SQLINT4, false, false );
      mssql_bind( $sp, '@VALOR', $_POST[ "vlr_unitario" ], SQLINT4, false, false );
      mssql_bind( $sp, '@VALOR_TOTAL', $_POST[ "vlr_total" ], SQLINT4, false, false );
      mssql_bind( $sp, '@DESCUENTO', $_POST[ "descuento" ], SQLFLT8, false, false );
      mssql_bind( $sp, '@IVA', $_POST[ "iva" ], SQLINT4, false, false );
      mssql_bind( $sp, '@NOTA', mb_strtoupper( "-" ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA', $_POST[ "oficina" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LISTA', $_POST[ "lista" ], SQLVARCHAR, false, false );

      mssql_bind( $sp, '@ID', $id, SQLINT4, true, false );
      mssql_bind( $sp, '@CANAL', $_POST[ "canal" ], SQLVARCHAR, false, false );
      mssql_execute( $sp );
      if ( $id > 0 ) {
        echo $id;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'U_PEDIDO_DETALLE':
    {
      $sp = mssql_init( 'ZP_PEDIDO_DETALLE_U' );
      mssql_bind( $sp, '@CANTIDAD', $_POST[ 'cant' ], SQLINT4, false, false );
      mssql_bind( $sp, '@ID', $_POST[ 'idfila' ], SQLINT4, false, false );
      mssql_bind( $sp, '@VALOR_TOTAL', $_POST[ 'vlr_total' ], SQLINT4, false, false );
      mssql_bind( $sp, '@NUMERO', $_POST[ 'numero' ], SQLINT4, false, false );
      mssql_bind( $sp, '@CODIGO', $_POST[ "codigo" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA', $_POST[ "oficina" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LISTA', $_POST[ "lista" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CANAL', $_POST[ "canal" ], SQLVARCHAR, false, false );
      mssql_execute( $sp );
      mssql_close();
    }
    break;
  case 'D_PEDIDO_DETALLE':
    {
      //print_r($_POST);
      $sp = mssql_init( 'ZP_PEDIDO_DETALLE_D' );
      mssql_bind( $sp, '@ID', $_POST[ 'idfila' ], SQLINT4, false, false );
      mssql_bind( $sp, '@NUMERO', $_POST[ 'numero' ], SQLINT4, false, false );
      mssql_bind( $sp, '@CODIGO', $_POST[ "codigo" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OFICINA', $_POST[ "oficina" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@LISTA', $_POST[ "lista" ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@CANAL', $_POST[ "canal" ], SQLVARCHAR, false, false );
      $exce = mssql_execute( $sp );
      if ( $exce ) {
        echo 1;
      } else {
        echo 0;
      }
      mssql_close();
    }
    break;
  case 'S_PEDIDO_DETALLE':
    {
      $sp = mssql_init( 'P_PEDIDO_DETALLE_S' );
      mssql_bind( $sp, '@NUMERO', mb_strtoupper( $_POST[ "numero" ], "UTF-8" ), SQLINT4, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'S_VERIFICA_PEDIDO':
    {
      $sql = "select numero from t_pedidos_tmp where numero = " . $_POST[ 'num' ];
      echo json_encode( GenerarArray( $sql, 'C' ) );
      mssql_close();
    }
    break;
  case 'S_TEMPORALES':
    {

      $sp = mssql_init( 'P_PEDIDO_ENCABEZADO_S' );
      mssql_bind( $sp, '@USUARIO', utf8_decode( $_SESSION[ 'ses_Login' ] ), SQLVARCHAR, false, false );
      mssql_bind( $sp, '@ORG', $_SESSION[ 'ses_NumOrg' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@TIPO', $_POST[ 'clase' ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'D_PEDIDO':
    {
      $sp = mssql_init( 'P_PEDIDO_ENCABEZADO_D' );
      mssql_bind( $sp, '@NUMERO', $_POST[ 'numero' ], SQLINT4, false, false );
      mssql_bind( $sp, '@USUARIO', $_SESSION[ 'ses_Login' ], SQLVARCHAR, false, false );
      mssql_bind( $sp, '@OPCION', $_POST[ 'opc' ], SQLINT4, false, false );
      if ( mssql_execute( $sp ) ) {
        echo 0;
      } else {
        echo 1;
      }
    }
    break;
  case 'U_NOTAS':
    {
      $sql = "UPDATE T_PEDIDOS_TMP SET NOTAS ='" . $_POST[ 'nota' ] . "' WHERE NUMERO = " . $_POST[ 'nump' ];
      mssql_query( $sql );
      mssql_close();
    }
    break;
  case 'EMAIL':
    {
      $sql = "select
			  p.organizacion_ventas as org,
			  o.descripcion as bodega, 
			  t.nit,
			  t.nombres,
			  t.razon_comercial,
			  t.direccion,
			  t.ciudad,
			  p.numero_sap,
			  isnull(p.notas,'') as nota,
			  p.valor_total
			from t_pedidos_tmp p 
			inner join t_oficinas_ventas o on o.oficina_ventas = p.oficina_ventas
			inner join t_terceros t on t.codigo_sap = p.codigo_sap
			where 
			  p.numero = '" . $_POST[ 'numero' ] . "'";
      $dato = mssql_fetch_array( mssql_query( $sql ) );

      mssql_close();
      //--------------------------------------------------------------------------------------------------------------------------------
      require_once( '../resources/PhPMailer/Email.php' );
      $org = '';
      $slogan = '';
      $asunto = '';
      if ( $dato[ 'org' ] == '1000' ) {
        $url = 'www.multidrogas.com';
        $slogan = 'CM de Colombia S.A.S el socio leal y estratégico del droguista colombiano';
        $asunto = 'Pedidos WEB CM';
      } else {
        $url = 'www.dfroma.com';
        $slogan = 'Distribuidora farmaceutica ROMA S.A';
        $asunto = 'Pedidos WEB ROMA';
      }
      if ( $_POST[ 'tipo' ] == 'G' ) { //Pedido Guardado
        $titulo = utf8_decode( $_SESSION[ "ses_Login" ] ) . " - NUEVO PEDIDO " . $dato[ 'numero_sap' ] . " WEB PARA " . utf8_decode( $dato[ 'nombres' ] );
        $para = utf8_decode( $_SESSION[ "ses_Email" ] );
        $msg = '<!doctype html>
					<head>
					<meta charset="utf-8">
					<title>Documento sin título</title>
					</head>
					<body>
					<table align="center" border="1" rules="cols">
					 <thead>
					  <tr><th colspan="2">REPORTE AUTOMATICO DE PEDIDOS WEB</th></tr>
					 </thead>
					 <tbody>
					  <tr><td colspan="2" align="center">Nuestro sistema ha detectado la generacion de un nuevo pedido</td></tr>
					  <tr>
					   <td><b>Numero</b></td><td>' . $dato[ 'numero_sap' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Bodega</b></td><td>' . $dato[ 'bodega' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Nit</b></td><td>' . $dato[ 'nit' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Cliente</b></td><td>' . utf8_decode( $dato[ 'nombres' ] ) . '</td>
					  </tr>
					  <tr>
					   <td><b>Ciudad</b></td><td>' . $dato[ 'ciudad' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Valor</b></td><td>$' . number_format( $dato[ 'valor_total' ] ) . '</td>
					  </tr>
					  <tr>
					   <td><b>Notas</b></td><td>' . utf8_decode( $dato[ 'nota' ] ) . '</td>
					  </tr>
					 </tbody>
					 <tfoot>
					  <tr><td colspan="2" align="center">' . $slogan . '</td></tr>
					  <tr><td colspan="2" align="center">' . $url . '</td></tr>
					 </tfoot>
					</table>
					</body>
					</html>';


      } else if ( $_POST[ 'tipo' ] == 'E' ) {
        $titulo = utf8_decode( $_SESSION[ "ses_Login" ] ) . " - PEDIDO WEB ANULADO " . $dato[ 'numero_sap' ] . "  PARA " . utf8_decode( $dato[ 'nombres' ] );
        $para = utf8_decode( $_SESSION[ "ses_Email" ] );
        $msg = '<!doctype html>
					<head>
					<meta charset="utf-8">
					<title>Documento sin título</title>
					</head>
					<body>
					<table align="center" border="1" rules="cols">
					 <thead>
					  <tr><th colspan="2">REPORTE AUTOMÁTICO DE ANULACION DE PEDIDOS WEB</th></tr>
					 </thead>
					 <tbody>
					  <tr><td colspan="2" align="center">Nuestro sistema ha detectado la anulacion de un pedido</td></tr>
					  <tr>
					   <td><b>Numero</b></td><td>' . $dato[ 'numero_sap' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Bodega</b></td><td>' . $dato[ 'bodega' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Nit</b></td><td>' . $dato[ 'nit' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Cliente</b></td><td>' . utf8_decode( $dato[ 'nombres' ] ) . '</td>
					  </tr>
					  <tr>
					   <td><b>Ciudad</b></td><td>' . $dato[ 'ciudad' ] . '</td>
					  </tr>
					  <tr>
					   <td><b>Valor</b></td><td>$' . number_format( $dato[ 'valor_total' ] ) . '</td>
					  </tr>
					  <tr>
					   <td><b>Motivo de anulación</b></td><td>' . utf8_decode( $_POST[ 'texto' ] ) . '</td>
					  </tr>
					 </tbody>
					 <tfoot>
					  <tr><td colspan="2" align="center">' . $slogan . '</td></tr>
					  <tr><td colspan="2" align="center">' . $url . '</td></tr>
					 </tfoot>
					</table>
					</body>
					</html>';

      }


      EnviarMail( $titulo, $msg, $asunto, $para );
    }
    break;
    //==================================NUEVOS CASOS PARA MODIFICACION DE PEDIDOS DESDE SAP=================================================
  case 'B_CLIENTE_SAP':
    {
      $sp = mssql_init( 'P_BUSCAR_CLIENTE_PW_SAP' );
      mssql_bind( $sp, '@NUMERO', $_POST[ 'Numero' ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'S_EDITAR_PW':
    {
      $sql = "SELECT 
	            P.CODIGO_SAP,
				P.NUMERO,
				P.VALOR_TOTAL,
				P.DESTINATARIO,
				P.OFICINA_VENTAS,
				P.TRANSFERIDO,
				P.NUMERO_SAP
			 FROM T_PEDIDOS_TMP P 
			 WHERE";
      if ( $_POST[ 'Tipo' ] == '1' ) {
        $sql .= " P.NUMERO_SAP = '" . $_POST[ 'Numero' ] . "'";
      } else {
        $sql .= " P.NUMERO = '" . $_POST[ 'Numero' ] . "'";
      }
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_ENTREGA':
    {
      $sp = mssql_init( 'P_ENTREGA_S' );
      mssql_bind( $sp, '@NUMERO', $_POST[ 'numero' ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'S_ORDEN':
    {
      $sp = mssql_init( 'P_OT_S' );
      mssql_bind( $sp, '@NUMERO_OT', $_POST[ 'numero' ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'S_ZONAS_VENTA':
    {
      if ( $_POST[ 'sw' ] == 1 ) {

        $sql = "select 
					zona_ventas as zona,
					zona_descripcion as descripcion
				 from t_zonas_ventas 
				 where 
					substring(zona_ventas,1,1) = " . substr( $_SESSION[ 'ses_NumOrg' ], 0, 1 );

      } else {
        $sql = "select 
				  v.zona_ventas as zona,
				  v.zona_descripcion as descripcion
				from t_usuarios_zonas z
				inner join t_zonas_ventas v on v.zona_ventas = z.zona_ventas
				where 
				  z.id_usuario = '" . $_POST[ 'idUsr' ] . "'";
      }
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_GESTION_PEDIDOS':
    {
      $sql = "select 
	          p.clase,
			  p.numero,
			  p.organizacion_ventas,
			  p.canal_distribucion,
			  p.bodega,
			  p.oficina_ventas,
			  p.codigo_sap,
			  p.cliente,
			  p.nit_cliente,
			  p.fecha_pedido,
			  p.valor_total,
			  p.destinatario,
			  p.transferido,
			  p.numero_sap,
			  p.entrega,
			  p.ot,
			  p.factura,
			  p.usuario,
			  p.zona_ventas,
			  p.notas,
              p.codigo_direccion
		 from v_pedidos_web p
		 inner join t_terceros_feria f on f.codigo_sap =p.codigo_sap
         where 
		 isnull(p.visible,1) =0 and 
		 p.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "' and  
		 cast(p.fecha_real as date) between '" . Formato_Fecha_A_M_D( $_POST[ 'fh1' ] ) . "' and '" . Formato_Fecha_A_M_D( $_POST[ 'fh2' ] ) . "'";
      if ( $_POST[ 'zona' ] > 0 ) {
        $sql .= "  and p.zona_ventas = '" . $_POST[ 'zona' ] . "'";
      }
      if ( $_POST[ 'codigo' ] != '' ) {
        $sql .= "  and p.codigo_sap = '" . $_POST[ 'codigo' ] . "'";
      }
      if ( $_POST[ 'clase' ] != 'T' ) {
        $sql .= " and p.clase = '" . $_POST[ 'clase' ] . "'";
      }
      if ( $_POST[ 'oficina' ] != '1000' && $_POST[ 'oficina' ] != '2000' ) {
        $sql .= " and p.oficina_ventas = '" . $_POST[ 'oficina' ] . "'";
      }
      //echo $sql;
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_ENTREGAS':
    {
      /* $sql ="select distinct
			  p.clase,
			  p.usuario,
			  convert(varchar(30),p.fecha_pedido,120) as fecha_pedido,
			  p.numero,
			  p.oficina_ventas,
			  p.codigo_sap,
			  p.anulado,
              p.valor
			from t_pedidos_detalle d 
			inner join t_pedidos p on p.numero = d.numero and isnull(p.anulado,0) = 0
			left  join t_entregas_detalle t on t.numero_pedido = d.numero and isnull(t.anulado,0) = 0
			where 
			  t.numero is null and 
			  p.oficina_ventas = '".$_POST['oficina']."' and 
			  cast(p.fecha_pedido as date)  between '".Formato_Fecha_A_M_D($_POST['fh1'])."' and '".Formato_Fecha_A_M_D($_POST['fh2'])."' and
			  p.codigo_sap ='".$_POST['codigo']."'";*/
      $sql = "select distinct
			  p.clase,
			  p.usuario,
			  convert(varchar(30),p.fecha_pedido,120) as fecha_pedido,
			  p.numero,
			  p.oficina_ventas,
			  p.codigo_sap,
			  isnull(p.anulado,0) as anulado,
			  p.valor,
			  isnull(m.codigo_direccion,0) as cod_direccion
			from t_pedidos_detalle d 
			inner join t_pedidos          p on p.numero        = d.numero and isnull(p.anulado,0) = 0
			left  join t_pedidos_tmp      m on m.numero_sap    = p.numero
			left  join t_entregas_detalle t on t.numero_pedido = d.numero and isnull(t.anulado,0) = 0
			where 
			  t.numero is null and 
			  p.oficina_ventas = '" . $_POST[ 'oficina' ] . "' and 
			  cast(p.fecha_pedido as date)  between '" . Formato_Fecha_A_M_D( $_POST[ 'fh1' ] ) . "' and '" . Formato_Fecha_A_M_D( $_POST[ 'fh2' ] ) . "' and
			  p.codigo_sap ='" . $_POST[ 'codigo' ] . "'";
      //echo $sql;
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_FACTURAS':
    {
      $sql = "SELECT 
				  F.NUMERO_FACTURA,
				  F.OFICINA_VENTAS,
				  F.CODIGO_SAP,
				  T.NOMBRES,
				  T.RAZON_COMERCIAL,
				  CAST(F.FECHA_INICIO AS DATE) AS FECHA_HORA,
				  SUM(D.VALOR_NETO) AS VALOR,
				  SUM(D.VALOR_IVA) AS IVA,
				  SUM(CASE WHEN d.VALOR_UNITARIO>0 
					  THEN 
					   ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.IVA/100),0))*
					   (1-ISNULL(ROUND( (((d.VALOR_DESCUENTO/d.CANTIDAD)*100)/d.VALOR_UNITARIO),2),0)/100),0))*D.CANTIDAD,0),0)
					  ELSE 0
				  END ) AS TOTAL
				FROM T_PEDIDOS_FACTURA F
				INNER JOIN T_PEDIDOS_FACTURA_DETALLE D ON D.NUMERO_FACTURA = F.NUMERO_FACTURA AND D.NUMERO_PEDIDO = F.NUMERO_PEDIDO
				INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = F.CODIGO_SAP 
				WHERE 
				   CAST(F.FECHA_HORA AS DATE) BETWEEN '" . Formato_Fecha_A_M_D( $_POST[ 'fh1' ] ) . "' AND '" . Formato_Fecha_A_M_D( $_POST[ 'fh2' ] ) . "'";
      if ( $_POST[ 'fact' ] != '' ) {
        $sql .= " AND F.NUMERO_FACTURA = '" . $_POST[ 'fact' ] . "'";
      }
      if ( $_POST[ 'codigo' ] != '' ) {
        $sql .= " AND F.CODIGO_SAP = '" . $_POST[ 'codigo' ] . "'";
      }
      $sql .= " GROUP BY
				  F.NUMERO_FACTURA,
				  F.OFICINA_VENTAS,
				  F.CODIGO_SAP,
				  T.NOMBRES,
				  T.RAZON_COMERCIAL,
				  CAST(F.FECHA_INICIO AS DATE)";

      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_FALTANTES':
    {
      $sql = "SELECT 
			  E.CODIGO_SAP,
			  P.NUMERO,
			  P.CODIGO_MATERIAL,
			  ISNULL(M.DESCRIPCION2, M.DESCRIPCION) AS DESCRIPCION,
			  SUM(ISNULL(D.CANTIDAD,0)) AS CANTIDAD,
			  P.CANTIDAD AS CANT_PED,
			 -- ISNULL(D.LOTE,'-') AS LOTE,
			 -- ISNULL(D.CENTRO,'-') AS CENTRO,
			 -- ISNULL(D.ALMACEN,'-') AS ALMACEN,
			  ISNULL(D.ANULADO,0) AS ANULADO,
			  ISNULL(D.NUMERO,0) AS ENTREGA,
			  ISNULL(P.PORCENTAJE_DESCUENTO,0) AS DESCUENTO,
			  ISNULL(P.VALOR_DESCUENTO,0) AS VLR_DESCUENTO
			FROM T_PEDIDOS_DETALLE P
			INNER JOIN T_PEDIDOS          E ON E.NUMERO            = P.NUMERO
			INNER JOIN T_MATERIALES       M ON M.CODIGO_MATERIAL   = P.CODIGO_MATERIAL
			LEFT  JOIN T_ENTREGAS_DETALLE D ON D.NUMERO_PEDIDO     = P.NUMERO AND 
											   D.CODIGO_MATERIAL   = P.CODIGO_MATERIAL AND
											   D.POSICION_PEDIDO   = P.POSICION AND 
											   ISNULL(D.ANULADO,0) = 0
			WHERE 
			  E.CODIGO_SAP = '" . $_POST[ 'codigo' ] . "' AND  
              CAST(E.FECHA_PEDIDO AS DATE) BETWEEN '" . Formato_Fecha_A_M_D( $_POST[ 'fh1' ] ) . "' AND '" . Formato_Fecha_A_M_D( $_POST[ 'fh2' ] ) . "' 
			GROUP BY
			  E.CODIGO_SAP,
			  P.NUMERO,
			  P.CODIGO_MATERIAL,
			  ISNULL(M.DESCRIPCION2, M.DESCRIPCION),
			  P.CANTIDAD,
			 -- ISNULL(D.LOTE,'-') ,
			 -- ISNULL(D.CENTRO,'-') ,
			 -- ISNULL(D.ALMACEN,'-') ,
			  ISNULL(D.ANULADO,0) ,
			  ISNULL(D.NUMERO,0) ,
			  ISNULL(P.PORCENTAJE_DESCUENTO,0),
			  ISNULL(P.VALOR_DESCUENTO,0)
		    HAVING 
             SUM(ISNULL(D.CANTIDAD,0)) < P.CANTIDAD ";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'VERIFY_PEDIDO':
    {
      $sql = "SELECT
				CASE 
				 WHEN ISNULL(P.TRANSFERIDO, 0) = 0 AND ISNULL(P.NUMERO_SAP,0) = 0 THEN 0


				 ELSE 1
				END AS ESTADO
		    FROM T_PEDIDOS_TMP P
			WHERE P.NUMERO = '" . trim( $_POST[ 'numTMP' ] ) . "'";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'NUMERO_SAP':
    {
      $sql = "SELECT NUMERO_SAP FROM T_PEDIDOS_TMP WHERE NUMERO = '" . trim( $_POST[ 'numTMP' ] ) . "'";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_CUPO_CREDITO':
    {
      $sql = "SELECT 
			  V.CLIENTE,
			  V.CUPO_CREDITO,
			  SUM(V.IMPORTE) AS COMPROMETIDO,
			  V.CUPO_CREDITO-SUM(V.IMPORTE) AS DISPONIBLE,
			  ROUND(((V.CUPO_CREDITO-SUM(V.IMPORTE))*100)/ V.CUPO_CREDITO,0) AS PCJ_DISPONIBLE,
			  ROUND(((SUM(V.IMPORTE))*100)/ V.CUPO_CREDITO,0) AS PCJ_COMPROMETIDO
			FROM V_CARTERA V 
			WHERE 
			  V.CLIENTE  = '" . $_POST[ 'codigo' ] . "' AND
			  V.SOCIEDAD = '" . $_POST[ 'org' ] . "' AND 
			  V.DOCUMENTO_COMPENSACION = '-' AND
			  V.CLASE_DOCUMENTO <> 'WL' 
			GROUP by
			  V.CUPO_CREDITO,
			  V.CLIENTE";

      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_FERIA':
    {
      $sp = mssql_init( 'P_SEGUIMIENTO_RIFAS_CM_FERIA_S' );
      mssql_bind( $sp, '@GRUPO', $_POST[ 'grupo' ], SQLINT4, false, false );
      mssql_bind( $sp, '@CODIGO_SAP', $_POST[ 'codigo' ], SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      echo json_encode( GenerarArray( $r, 'SP' ) );
      mssql_close();
    }
    break;
  case 'G_HUELLA':
    {
      $sql = "INSERT INTO T_HUELLA_PEDIDO (CODIGO_SAP,CODIGO_MATERIAL,CANTIDAD,OFICINA,USUARIO,NUMERO_PEDIDO,NOTA,VALOR_UNITARIO,DESCUENTO,STOCK,ORGANIZACION_VENTAS)
								VALUES ('" . $_POST[ 'codigo_sap' ] . "',
								        '" . $_POST[ 'codigo_material' ] . "',
										'" . $_POST[ 'cantidad' ] . "',
										'" . $_POST[ 'oficina' ] . "',
										'" . $_POST[ 'usuario' ] . "',
										'" . $_POST[ 'pedido' ] . "',
										'" . strtoupper( $_POST[ 'nota' ] ) . "',
										'" . $_POST[ 'valor' ] . "',
										'" . $_POST[ 'dcto' ] . "',
										'" . $_POST[ 'stock' ] . "',
										'" . $_SESSION[ "ses_NumOrg" ] . "');";
      $q = mssql_query( $sql );
      mssql_close();
    }
    break;
  case 'S_PERMISO_ZONA':
    {
      $sql = "select 
			  mp.modulos_id, 
			  mp.permisos_id,
			  p.descripcion
			from t_permisos_roles pr 
			inner join t_modulos_permisos mp on (pr.modulos_permisos_id = mp.id) 
			inner join t_permisos p on p.id = mp.permisos_id
			inner join t_modulos m on(m.id=mp.modulos_id)		   
			where 
			  pr.roles_id    = '" . $_POST[ 'rol' ] . "' and 
			  m.numero       = '0101' and 
			  mp.permisos_id = '1012'";
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'S_GESTION_PEDIDOS_UNICO':
    {
      $sql = "select 
			p.clase,
			p.numero,
			p.organizacion_ventas,
			p.canal_distribucion,
			p.bodega,
			p.oficina_ventas,
			p.codigo_sap,
			p.cliente,
			p.nit_cliente,
			p.fecha_pedido,
			p.valor_total,
			p.destinatario,
			p.transferido,
			p.numero_sap,
			p.entrega,
			p.ot,
			p.usuario,
			p.factura,
			p.zona_ventas,
			isnull(p.notas,'') as notas
		 from v_pedidos_web p
         where 
		 	isnull(p.visible,1) =0 and 
			p.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "' and  
			p.numero = '" . $_POST[ 'pedido' ] . "'";
      //echo $sql;
      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'CONSULTA_LOG':
    {
      $sql = "SELECT 
				D.ID,
				D.TIPO,
				D.ACCION,
				D.MENSAJE,
				D.USUARIO,
				D.FECHA_HORA,
				D.DOCUMENTO
		  FROM T_DOCUMENTOS_LOG D WHERE D.DOCUMENTO IN(";
      $sql .= "'" . $_POST[ 'Ped' ] . "',";
      $sql .= "'" . $_POST[ 'PedSAP' ] . "',";
      $sql .= "'" . $_POST[ 'Entrega' ] . "',";
      $sql .= "'" . $_POST[ 'Orden' ] . "',";
      $sql .= "'" . $_POST[ 'Factura' ] . "'";
      $sql .= ")";

      echo json_encode( GenerarArray( $sql, '' ) );
      mssql_close();
    }
    break;
  case 'VALIDA_BONIFICADO_S':
    {
      $numero = $_POST[ 'numero' ];
      $sp = mssql_init( 'P_PEDIDO_VALIDA_BONIFICADO_S' );
      mssql_bind( $sp, '@NUMERO', $numero, SQLINT4, false, false );
      $r = mssql_execute( $sp );
      // echo mssql_num_rows($r);
      if ( mssql_num_rows( $r ) > 0 ) {
        $Msj = '';
        while ( $row = mssql_fetch_array( $r ) ) {
          $Msj .= $row[ "codigo_material_n" ] . ' - ' . $row[ "descripcion" ] . ' - ';
        }
        $datos = array( 'Id' => 1,
          'Tipo' => 'error',
          'Msj' => $Msj,
          'NumPed' => $numero );
      } else {
        $datos = array( 'Id' => 0,
          'Tipo' => 'success',
          'Msj' => 'Pedido sin problemas',
          'NumPed' => $numero );
      }
      echo json_encode( $datos );
      mssql_close();
    }
    break;
  case "validar_url":
    {
      $valida = verificar_url( "https://dfnas.pwmultiroma.com/imagenesMateriales/" . $_POST[ "codigo" ] . '.png' );
      echo json_encode( array( 'existe' => $valida, 'url' => "https://dfnas.pwmultiroma.com/imagenesMateriales/" . $_POST[ "codigo" ] . '.png' ) );
    }
    break;
  case "S_GESTION_PEDIDOS_HISTORIA":
    {
      $sql = "  select 
					p.clase,
					p.numero,
					p.organizacion_ventas,
					p.canal_distribucion,
					o.descripcion as bodega,
					p.oficina_ventas,
					p.codigo_sap,
					case 
					   when t.perfil_tributario = 'pn' then t.nombres+' - '+ isnull(t.razon_comercial,'NA')
					   else t.razon_comercial+' - '+isnull(t.nombres,'NA')
					end as cliente,
					t.nit as nit_cliente,
					convert(varchar(30),p.fecha_pedido, 120) as fecha_pedido,
					cast(isnull(p.valor_total,0) as numeric(18,0)) as valor_total,
					p.destinatario,
					p.transferido,
					p.numero_sap,
					p.usuario,
					g.zona_ventas,
					dbo.LimpiarCaracteresEspeciales(p.notas) as notas,
					p.codigo_direccion
				from t_pedidos_tmp_his p
				inner join t_oficinas_ventas       o on o.oficina_ventas = p.oficina_ventas
				inner join t_terceros              t on(t.codigo_sap = p.codigo_sap) 
				inner join t_terceros_organizacion g on g.codigo_sap           = t.codigo_sap and 
														g.organizacion_ventas  = p.organizacion_ventas and
														g.canal_distribucion   = 10
			    where 
					 p.organizacion_ventas = '" . $_SESSION[ 'ses_NumOrg' ] . "' and  
					 cast(p.fecha_pedido as date) between '" . Formato_Fecha_A_M_D( $_POST[ 'fh1' ] ) . "' and '" . Formato_Fecha_A_M_D( $_POST[ 'fh2' ] ) . "'";
      if ( $_POST[ 'zona' ] > 0 ) {
        $sql .= "  and g.zona_ventas = '" . $_POST[ 'zona' ] . "'";
      }
      if ( $_POST[ 'codigo' ] != '' ) {
        $sql .= "  and p.codigo_sap = '" . $_POST[ 'codigo' ] . "'";
      }
      if ( $_POST[ 'clase' ] != 'T' ) {
        $sql .= " and p.clase = '" . $_POST[ 'clase' ] . "'";
      }
      if ( $_POST[ 'oficina' ] != '1000' && $_POST[ 'oficina' ] != '2000' ) {
        $sql .= " and p.oficina_ventas = '" . $_POST[ 'oficina' ] . "'";
      }
      echo json_encode( GenerarArray( $sql, '' ) );
    }
    break;
  case "G_PEDIDOS_HISTORIA_TMP":
    {
      $num = 0;
      $numero = $_POST[ 'numero' ];
      $respuesta = array();

      $sp = mssql_init( 'P_VOLCAR_HISTORIA_TEMPORALES' );
      mssql_bind( $sp, '@NUMERO', $numero, SQLINT4, false, false );
      mssql_bind( $sp, '@NUMERO_NUEVO', $num, SQLINT4, true, false );
      $r = mssql_execute( $sp );


      if ( $r ) {
        $respuesta[] = array(
          'error' => false,
          'mensaje' => 'Se restablecio el pedido correctamente.',
          'numero' => $num
        );
      } else {
        $respuesta[] = array(
          'error' => true,
          'mensaje' => 'Error al intentar restablecer el pedido.',
          'numero' => $num
        );
      }

      echo json_encode( $respuesta );
    }
  case 'S_PERMISOS':
    {
      $sql = "select
				  case when r.modulos_permisos_id is null then 'N' else 'S' end as chck,
				  p.titulo+'  ( '+p.descripcion+' ) ' as descripcion,
				  p.id as id_mod_per,
				  case when r.modulos_permisos_id is null then 0  else r.modulos_permisos_id end modulos_permisos_id
				from  t_modulos_permisos m
				inner join t_modulos d on d.id = m.modulos_id
				inner join t_permisos p on p.id=m.permisos_id
				left join t_permisos_roles r on r.modulos_permisos_id=m.id and r.roles_id = '" . $_POST[ 'rol' ] . "'
				where 
				d.numero = '" . $_POST[ 'modulo' ] . "'";
      $q = GenerarArray( $sql, '' );
      echo json_encode( $q );
    }
    break;
  case "pre_cliente_feria":

    echo $sqld = "
				SELECT 
				F.CODIGO_SAP,
				F.NOMBRES,
				F.RAZON_COMERCIAL,
				F.CUPO_CREDITO,
				ISNULLs(F.PRESUPUESTO,0) AS PRESUPUESTO,
				F.CIUDAD,
				VALOR_PEDIDO =ISNULL((
					SELECT 
					SUM((ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.PORCENTAJE_IVA/100),0)),0))*D.CANTIDAD,0),0)))
					FROM T_PEDIDOS_DETALLE D 
					INNER JOIN T_PEDIDOS P ON P.NUMERO=D.NUMERO
					WHERE P.CODIGO_SAP=F.CODIGO_SAP	
					AND CAST(P.FECHA_PEDIDO AS DATE )>=CAST('06-22-2026' AS DATE ) AND  CAST(P.FECHA_PEDIDO AS DATE )<=CAST(06-27-2026' AS DATE )
					AND P.CLASE='ZPIC' AND P.ORGANIZACION_VENTAS='1000'
				),0),
				V.ZONA_VENTAS,
				V.ZONA_DESCRIPCION 
				INTO #DATOS 
				FROM T_TERCEROS_FERIA F
				INNER JOIN T_TERCEROS_ORGANIZACION  O ON O.CODIGO_SAP=F.CODIGO_SAP 
														 AND O.CANAL_DISTRIBUCION='10'
														 AND O.ORGANIZACION_VENTAS='1000'
				INNER JOIN T_ZONAS_VENTAS 			V ON V.ZONA_VENTAS=O.ZONA_VENTAS

				SELECT 
				CODIGO_SAP,
				NOMBRES,
				RAZON_COMERCIAL,
				CUPO_CREDITO,
				PRESUPUESTO,
				VALOR_PEDIDO,
				CASE WHEN PRESUPUESTO>0 THEN ROUND( (VALOR_PEDIDO/PRESUPUESTO )*100,0) ELSE 0 END AS PCJ_CUMPLIMIENTO,
				CIUDAD,
			    ZONA_VENTAS,
				ZONA_DESCRIPCION 
				FROM #DATOS  ";
    /*	if($_SESSION['ses_RolesId'] == 1 || $_SESSION['ses_RolesId'] == 118 || $_SESSION['ses_RolesId'] == 3){

    		 $sql.=" WHERE ZONA_VENTAS IN(select 
    				  zona_ventas
    				 from t_zonas_ventas 
    				 where 
    					substring(zona_ventas,1,1) = ".substr($_SESSION['ses_NumOrg'],0,1).") ";
    		 
    	 }else{
    	   $sql.= " WHERE ZONA_VENTAS IN(
    	            select 
    				v.zona_ventas
    				from t_usuarios_zonas z
    				inner join t_zonas_ventas v on v.zona_ventas = z.zona_ventas
    				where 
    				z.id_usuario = '".$_SESSION['ses_Id']."' )"; 
    	 }		*/
    if ( $_SESSION[ 'ses_RolesId' ] != 1 && $_SESSION[ 'ses_RolesId' ] != 118 && $_SESSION[ 'ses_RolesId' ] != 3 ) {
      $sql .= " WHERE ZONA_VENTAS IN(
						select 
						v.zona_ventas
						from t_usuarios_zonas z
						inner join t_zonas_ventas v on v.zona_ventas = z.zona_ventas
						where 
						z.id_usuario = '" . $_SESSION[ 'ses_Id' ] . "' 
				)";
    }

    $sql .= "
		ORDER BY
		VALOR_PEDIDO DESC
	";


    $result = mssql_query( $sql );

    $datos = array();
    $i = 1;
    while ( $row = mssql_fetch_array( $result ) ) {

      $nota = 0;

      if ( $row[ "PCJ_CUMPLIMIENTO" ] >= 100 ) {
        $nota = $row[ "VALOR_PEDIDO" ] * 0.02;
      }
      $datos[] = array(
        'index' => $i,
        'codigo_sap' => $row[ "CODIGO_SAP" ],
        'nombres' => utf8_encode( $row[ "NOMBRES" ] ),
        'razon_comercial' => utf8_encode( $row[ "RAZON_COMERCIAL" ] ),
        'ciudad' => utf8_encode( $row[ "CIUDAD" ] ),
        'zona_ventas' => utf8_encode( $row[ "ZONA_VENTAS" ] ),
        'zona_descripcion' => utf8_encode( $row[ "ZONA_DESCRIPCION" ] ),
        'presupuesto' => $row[ "PRESUPUESTO" ],
        'valor_pedido' => $row[ "VALOR_PEDIDO" ],
        'pcj_cumplimiento' => $row[ "PCJ_CUMPLIMIENTO" ],
        'nota' => $nota
      );
      $i++;
    }
    echo json_encode( $datos );
    break;
  case "pre_cliente_feria_zona":

    $sql = "SELECT 
                  Z.ID_EVENTO,
                  Z.ZONA_VENTAS,
                  Z.ZONA_DESCRIPCION,
                  Z.PRESUPUESTO,
                  VALOR_PEDIDO =ISNULL((SELECT
                                          SUM((ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.PORCENTAJE_IVA/100),0)),0))*D.CANTIDAD,0),0)))
                                        FROM T_PEDIDOS_DETALLE D 
                                        INNER JOIN T_PEDIDOS  P ON P.NUMERO = D.NUMERO
                                        INNER JOIN T_TERCEROS T ON T.CODIGO_SAP = P.CODIGO_SAP
                                        INNER JOIN T_TERCEROS_ORGANIZACION O ON O.CODIGO_SAP = P.CODIGO_SAP AND 
                                                                                O.ORGANIZACION_VENTAS = P.ORGANIZACION_VENTAS AND
                                                                                O.CANAL_DISTRIBUCION = '10'
                                        WHERE 
                                          CAST(P.FECHA_PEDIDO AS DATE )>=CAST('20260824' AS DATE ) AND  CAST(P.FECHA_PEDIDO AS DATE )<=CAST('20260831' AS DATE ) AND 
                                          P.CLASE = 'ZPIC' AND 
                                          P.ORGANIZACION_VENTAS = '1000' AND 
                                          O.ZONA_VENTAS = Z.ZONA_VENTAS
                                  ),0)
                FROM T_ZONA_PRESUPUESTO_EVENTO Z
                WHERE 
                  Z.ID_EVENTO = 269 AND 
                  Z.PRESUPUESTO >0";
    // Definir los roles permitidos
    $allowedRoles = [ 1, 118, 3 ,13];

    // Comprobar si el rol del usuario no está en los roles permitidos
    if ( !in_array( $_SESSION[ 'ses_RolesId' ], $allowedRoles ) ) {

      $sql .= " AND  Z.ZONA_VENTAS IN(
                                            select 
                                                v.zona_ventas
                                            from t_usuarios_zonas z
                                            inner join t_zonas_ventas v on v.zona_ventas = z.zona_ventas
                                            where 
                                            z.id_usuario = '" . $_SESSION[ 'ses_Id' ] . "' 
                                          )";
    }
        
        echo  json_encode(GenerarArray($sql,''));
    /*$sql= "
				SELECT 
				F.CODIGO_SAP,
				F.NOMBRES,
				F.RAZON_COMERCIAL,
				F.CUPO_CREDITO,
				ISNULL(F.PRESUPUESTO,0) AS PRESUPUESTO,
				F.CIUDAD,
				VALOR_PEDIDO =ISNULL((
					SELECT 
					SUM((ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.PORCENTAJE_IVA/100),0)),0))*D.CANTIDAD,0),0)))
					FROM T_PEDIDOS_DETALLE D 
					INNER JOIN T_PEDIDOS P ON P.NUMERO=D.NUMERO
					WHERE P.CODIGO_SAP=F.CODIGO_SAP	
					AND CAST(P.FECHA_PEDIDO AS DATE )>=CAST('12-12-2023' AS DATE ) AND  CAST(P.FECHA_PEDIDO AS DATE )<=CAST('12-14-2023' AS DATE )
					AND P.CLASE='ZPIC' AND P.ORGANIZACION_VENTAS='2000'
				),0),
				V.ZONA_VENTAS,
				V.ZONA_DESCRIPCION 
				INTO #DATOS1 
				FROM T_TERCEROS_FERIA F
				INNER JOIN T_TERCEROS_ORGANIZACION  O ON O.CODIGO_SAP=F.CODIGO_SAP 
														 AND O.CANAL_DISTRIBUCION='10'
														 AND O.ORGANIZACION_VENTAS='2000'
				INNER JOIN T_ZONAS_VENTAS 			V ON V.ZONA_VENTAS=O.ZONA_VENTAS
					
			
				SELECT 
				ZONA_VENTAS,
                ZONA_DESCRIPCION ,
				SUM(PRESUPUESTO) AS PRESUPUESTO,
                SUM(VALOR_PEDIDO) AS VALOR_PEDIDO,
				CASE WHEN SUM(PRESUPUESTO)>0 THEN ROUND( (SUM(VALOR_PEDIDO)/SUM(PRESUPUESTO))*100 ,2) ELSE 0 END AS PCJ_CUMPLIMIENTO
				FROM #DATOS1 X ";
						 
	if($_SESSION['ses_RolesId'] == 1 || $_SESSION['ses_RolesId'] == 118 || $_SESSION['ses_RolesId'] == 3){

		 $sql.=" WHERE ZONA_VENTAS IN(select 
				  zona_ventas
				 from t_zonas_ventas 
				 where 
					substring(zona_ventas,1,1) = ".substr($_SESSION['ses_NumOrg'],0,1).") ";
		 
	 }else{
	   $sql.= " WHERE ZONA_VENTAS IN(
	            select 
				v.zona_ventas
				from t_usuarios_zonas z
				inner join t_zonas_ventas v on v.zona_ventas = z.zona_ventas
				where 
				z.id_usuario = '".$_SESSION['ses_Id']."' )"; 
	 }					 
	$sql.="
		 
		GROUP BY
		ZONA_VENTAS,
        ZONA_DESCRIPCION ";
		
	
		
		$result =mssql_query($sql);
		$datos =array();
		$i=1;
		while($row =mssql_fetch_array($result)){
			
			$nota =0;

			$datos[]=array(
				'index'=>$i,
				'zona_ventas'		=>utf8_encode($row["ZONA_VENTAS"]),
				'zona_descripcion'	=>utf8_encode($row["ZONA_DESCRIPCION"]),
				'presupuesto'		=>$row["PRESUPUESTO"],
				'valor_pedido'		=>$row["VALOR_PEDIDO"],
				'pcj_cumplimiento'	=>$row["PCJ_CUMPLIMIENTO"]
			);
			$i++;
		}
		echo  json_encode($datos);*/
    break;
  case "s_tercero_sorteo":
    $codigo_sap = $_POST[ "codigo_sap" ];
    $sql = GenerarArray( "select nit,codigo_sap,nombres,razon_comercial,ciudad from t_terceros where codigo_sap='" . $codigo_sap . "'", "" );
    echo json_encode( $sql );
    break;
  case "s_sorteos":

    $codigo_sap = $_POST[ "codigo_sap" ];

    $boletas_impresas = 0;

    $sql = "
			SELECT 
			R.NIT,
			R.NOMBRES,
			R.MONTO,
			R.GRUPO_ARTICULO,
			COMPRA =ISNULL((
					SELECT 
					SUM(P.VALOR_TOTAL)
					FROM V_PEDIDOS P 
					WHERE P.CODIGO_SAP='$codigo_sap'
					AND P.CLASE='ZPIC' 
					AND CAST(P.FECHA_PEDIDO AS DATE ) BETWEEN CAST('20260824' AS DATE ) AND CAST('20260831' AS DATE )
					AND P.GRUPO_ARTICULOS IN (SELECT * from DBO.SEPARAR_TEXTO(r.GRUPO_ARTICULO) )
			),0)
			FROM T_RIFAS_FERIA R 	
		";
    $valores = mssql_query( $sql );

    $datos = array();
    $n_cumplidos = 0;
    $total_compra = 0;

    while ( $row = mssql_fetch_array( $valores ) ) {

      $cumplio = 0;
      if ( $row[ "COMPRA" ] >= $row[ "MONTO" ] ) {
        $cumplio = 1;
        $n_cumplidos++;
      }


      $datos[] = array(
        'nit' => $row[ "NIT" ],
        'nombres' => utf8_encode( $row[ "NOMBRES" ] ),
        'monto' => $row[ "MONTO" ],
        'grupo_articulos' => $row[ "GRUPO_ARTICULO" ],
        'compra' => $row[ "COMPRA" ],
        'cumplio' => $cumplio
      );

      $total_compra = $total_compra + $row[ "COMPRA" ];
    }

    //$valor_min = count( $datos ) * 50000;
    $valor_min = 1500000;
    $adicionales = 0;

    if ( $total_compra >= $valor_min ) {
      $adicionales = ( int )( $total_compra - $valor_min ) / 500000;
    }


    echo json_encode( array(
      'n_cumplidos' => $n_cumplidos,
      'n_no_cumplidos' => count( $datos ) - $n_cumplidos,
      'valor_minimo' => $valor_min,
      'adicionales' => $adicionales,
      'total_compras' => $total_compra,
      'impresas' => $boletas_impresas,
      'data' => $datos
    ) );
    break;
  case "s_usuarios_permisos":

    //$usuario =trim();
    $usuario = strtoupper( utf8_decode( trim( $_SESSION[ "ses_Login" ] ) ) );
    $sql = mssql_query( "select 
				USUARIO 
			   from T_USUARIOS_FERIA
			   where USUARIO ='$usuario'" );

    while ( $row = mssql_fetch_array( $sql ) ) {
      echo json_encode( array( 'ok' => true ) );
      return;
    }
    echo json_encode( array( 'ok' => false ) );
    return;

    break;
  case "ADD_USER":
    $usuario = strtoupper( utf8_decode( trim( $_POST[ "usuario" ] ) ) );
    $sql = mssql_query( "select login as usuario,estado  from t_usuarios  where login ='" . ( $usuario ) . "'" );

    $existe = false;

    while ( $r = mssql_fetch_array( $sql ) ) {
      $estado = trim( $r[ "estado" ] );
      $existe = true;
    }

    if ( !$existe ) {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'el usuario no se encuentra registrado en ADG'
      ) );
      return;
    }

    if ( $estado != 'A' ) {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'el usuario se encuentra bloqueado en ADG'
      ) );
      return;
    }

    $insert = mssql_query( "INSERT INTO T_USUARIOS_FERIA(USUARIO) VALUES('" . $usuario . "')" );

    if ( $insert ) {
      echo json_encode( array(
        'ok' => true,
        'mensaje' => 'Registro completo'
      ) );
      return;
    } else {
      echo json_encode( array(
        'ok' => false,
        'mensaje' => 'Error al registrar el usuario'
      ) );
    }
    break;
  case "S_USER_REGISTER":

    $sql = GenerarArray( "
				select 
				 f.usuario ,
				 u.nombres+ ' '+ u.apellidos as nombres,
				 r.titulo as rol 
				from t_usuarios_feria f 
				inner join t_usuarios u on u.login=f.usuario 
				inner join t_roles r on r.id =u.roles_id 
		", "" );

    echo json_encode( $sql );

    break;
  case "S_LIST_CLIENTES_EVENTO":


   /* $sql = "
				SELECT 
				F.CODIGO_SAP 		AS codigo_sap,
				F.NOMBRES 			AS nombres,
				F.RAZON_COMERCIAL 	AS razon_comercial,
				F.CIUDAD 			AS ciudad,
				O.ZONA_VENTAS 		AS zona_ventas,
				V.NOMBRES   		AS vendedor,
				T.NOMBRES 			AS televendedor,
				F.TELEFONO1+' '+F.TELEFONO2+' '+F.TELEFONO3  AS telefono,
				F.PRESUPUESTO AS presupuesto,
				pedidos_tmp =ISNULL((
						SELECT 
						  SUM( (ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.IVA/100),0))*(1-ISNULL(D.DESCUENTO,0)/100),0))*D.CANTIDAD,0),0))) AS VALOR_TOTAL
						FROM T_PEDIDOS_DETALLE_TMP D 
						INNER JOIN T_PEDIDOS_TMP P ON P.NUMERO=D.NUMERO
						WHERE P.CODIGO_SAP=F.CODIGO_SAP AND P.CLASE='ZPIC'
						AND CAST(P.FECHA_PEDIDO AS DATE ) BETWEEN CAST('12-12-2023' AS DATE ) AND CAST('12-14-2023' AS DATE ) ";
    if ( $_SESSION[ "ses_RolesId" ] != 1 && $_SESSION[ "ses_RolesId" ] != 118 ) {
      $sql .= " AND P.USUARIO='" . $_SESSION[ "ses_Login" ] . "'";
    }

    $sql .= "
				),0),
				pedidos =ISNULL((
						SELECT 
					   SUM( (ISNULL(ROUND((ROUND(D1.VALOR_UNITARIO*(1+ISNULL((D1.PORCENTAJE_IVA/100),0))*(1-ISNULL(D1.PORCENTAJE_DESCUENTO,0)/100),0))*D1.CANTIDAD,0),0)))

						FROM T_PEDIDOS_DETALLE D1 
						INNER JOIN T_PEDIDOS P1 ON P1.NUMERO=D1.NUMERO
						WHERE P1.CODIGO_SAP=F.CODIGO_SAP AND P1.CLASE='ZPIC'
						AND  CAST(P1.FECHA_PEDIDO AS DATE ) BETWEEN CAST('12-12-2023' AS DATE ) AND CAST('12-14-2023' AS DATE )";
    if ( $_SESSION[ "ses_RolesId" ] != 1 && $_SESSION[ "ses_RolesId" ] != 118 ) {
      $sql .= " AND P1.USUARIO='" . $_SESSION[ "ses_Login" ] . "'";
    }

    $sql .= "
				),0)
		FROM T_TERCEROS_FERIA F
		INNER JOIN T_TERCEROS_ORGANIZACION   O  ON O.CODIGO_SAP=F.CODIGO_SAP AND O.CANAL_DISTRIBUCION='10'
		LEFT JOIN T_TERCEROS				 V  ON V.CODIGO_SAP=O.CODIGO_VENDEDOR
		LEFT JOIN T_TERCEROS				 T  ON T.CODIGO_SAP=O.CODIGO_TELEVENDEDOR 
		WHERE O.OFICINA_VENTAS ='" . $_SESSION[ "ses_OfcVentas" ] . "'
		";
*/
        $sql="select 
                  c.id_evento,
                  c.codigo_sap,
                  t.nombres,
                  t.razon_comercial,
                  t.ciudad,
                  v.nombres as vendedor,
                  l.nombres as televendedor,
                  t.telefono1+' '+t.telefono2+' '+t.telefono3  as telefono,
                  o.zona_ventas,
                  0 as presupuesto,
                  z.zona_descripcion,
                  pedidos_tmp =  isnull((select 
                                            sum( (isnull(round((round(d.valor_unitario*(1+isnull((d.iva/100),0))*(1-isnull(d.descuento,0)/100),0))*d.cantidad,0),0)))
                                          from t_pedidos_detalle_tmp d 
                                          inner join t_pedidos_tmp p on p.numero = d.numero
                                          where 
                                          p.codigo_sap = c.codigo_sap and 
                                          p.clase='zpic' and 
                                          cast(p.fecha_pedido as date )>=cast('20251203' as date ) and  cast(p.fecha_pedido as date )<=cast('20251206' as date ) and
                                          isnull(p.transferido,0) = 0
                                  ),0),
                 pedidos =  isnull((select
                                          sum((isnull(round((round(d.valor_unitario*(1+isnull((d.porcentaje_iva/100),0)),0))*d.cantidad,0),0)))
                                        from t_pedidos_detalle d 
                                        inner join t_pedidos  p on p.numero = d.numero
                                        where 
                                          cast(p.fecha_pedido as date )>=cast('20251203' as date ) and  cast(p.fecha_pedido as date )<=cast('20251206' as date ) and 
                                          p.clase = 'zpic' and 
                                          p.organizacion_ventas = '1000' and 
                                          p.codigo_sap = c.codigo_sap 
                                  ),0)
                from t_clientes_convocatoria c
                     inner join t_eventos_convocatoria  e on e.id = c.id_evento
                     inner join t_terceros 				t on t.codigo_sap = c.codigo_sap
                     inner join t_terceros_organizacion o on o.codigo_sap = t.codigo_sap and o.organizacion_ventas = e.organizacion_ventas and o.canal_distribucion = 10
                     inner join t_zonas_ventas 			z on z.zona_ventas = o.zona_ventas
                     left join t_terceros				v on v.codigo_sap = o.codigo_vendedor
                     left join t_terceros				l on l.codigo_sap = o.codigo_televendedor
                where 
                c.id_evento = 269";
    $resultados = GenerarArray( $sql, "" );
    echo json_encode( $resultados );
    break;
  case "LIST_PEDIDOS_FERIA":
    $sql = "
				select 
				f.codigo_sap,
				f.nombres,
				f.razon_comercial,
				p.numero,
				SUM( (ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.PORCENTAJE_IVA/100),0))*(1-ISNULL(D.PORCENTAJE_DESCUENTO,0)/100),0))*D.CANTIDAD,0),0))) AS pedido
				from t_pedidos p 
				inner join t_terceros_feria  f on f.codigo_sap	=p.codigo_sap
				inner join t_pedidos_detalle d on d.numero		=p.numero 
				inner join t_pedidos_tmp     t on t.numero_sap 	=p.numero 
				where isnull(t.visible,1) =0 
				and cast(p.fecha_pedido as date)=cast(getdate() as date)
				group by
				f.codigo_sap,
				f.nombres,
				f.razon_comercial,
				p.numero
		";
    $resultados = GenerarArray( $sql, "" );
    echo json_encode( $resultados );
    break;
  case "LIST_PEDIDO_FERIA_DET":
    $sql = "
			select 
			m.codigo_material,
			m.descripcion2 as producto,
			t.codigo_sap,
			t.nombres,
			t.razon_comercial ,
			t.ciudad,
			z.zona_ventas,
			z.zona_descripcion ,
			p.numero,
			p.fecha_pedido,
			p.numero_sap,
			u.login as usuario ,
 			SUM( (ISNULL(ROUND((ROUND(D.VALOR_UNITARIO*(1+ISNULL((D.PORCENTAJE_IVA/100),0))*(1-ISNULL(D.PORCENTAJE_DESCUENTO,0)/100),0))*D.CANTIDAD,0),0))) AS pedido
			from t_terceros_feria F 
			inner join t_pedidos 			p on p.codigo_sap =F.codigo_sap
			inner join t_pedidos_detalle  	d on d.numero=p.numero
			inner join t_materiales         m on m.codigo_material =d.codigo_material
			left join t_terceros 			l on l.codigo_sap=m.codigo_sap
			inner join t_terceros_organizacion   o  on o.codigo_sap=f.codigo_sap and o.canal_distribucion='10'
			inner join t_usuarios 			     u on u.login =p.login
			left join t_zona_ventas              z on z.zona_ventas=o.zona_ventas
			where p.clase='ZPIC' and p.fecha_pedido=CAST(GETDATE() AS DATE)
		";
    $pedidos = GenerarArray( $sql, "" );
    echo json_encode( $pedidos );
    break;
  case "UPDATE_PRE":

    $codigo_sap = $_POST[ "codigo_sap" ];
    $presupuesto = $_POST[ "presupuesto" ];

    $sql = mssql_query( "update t_terceros_feria set presupuesto =" . $presupuesto . " where codigo_sap='" . $codigo_sap . "'" );

    if ( $sql ) {
      echo json_encode( array(
        'ok' => true
      ) );
    } else {
      echo json_encode( array(
        'ok' => false
      ) );
    }

    break;
    case "GENERAR_CORTE":{
        $q ="update t set t.visible = 1
                    from t_pedidos_tmp t
                    where t.CLASE = 'zpic' and
                          cast (t.FECHA_PEDIDO as date) between cast (getdate()-1 as date) and cast (getdate() as date) and 
                          isnull(t.NUMERO_SAP,0) <> 0 and 
                          t.VISIBLE = 0";
     $sql = mssql_query( $q );

    if ( $sql ) {
      echo json_encode( array(
        'ok' => true
      ) );
    } else {
      echo json_encode( array(
        'ok' => false
      ) );
    }
    }break;

}
?>