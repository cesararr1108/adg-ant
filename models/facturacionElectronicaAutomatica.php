<?php
include_once "../../DEMO/webservice_receptor.php";
include( 'funciones.php' );
header( "Content-Type: text/html;charset=utf-8" );
error_reporting( E_ALL );

//--Inicio proceso      
$WebService = new WebService();
$options = array( 'exceptions' => true, 'trace' => true, 'location' => WSDL );
$params;

conectar();
$fecha = date( 'Ymd' );
$sql = "SELECT 
              F.RANGO,
              F.CLASE,
              F.CODIGO_SAP,
              F.FECHA,
              F.FECHA_HORA,
              F.NUMERO,
              F.PREFIJO,
              F.REFERENCIA,
              F.SOCIEDAD,
              F.TIPO,
              F.USUARIO,
              F.CLIENTE,
              F.EMAIL,
              F.CODIGO,
              F.MENSAJE,
              F.CONSECUTIVO,
              F.CUFE,
              CASE F.TIPO
                WHEN '1' THEN CAST(F.PREFIJO AS VARCHAR)+CAST(F.REFERENCIA AS VARCHAR) --FACTURAS
                WHEN '2' THEN CAST(F.PREFIJO AS VARCHAR)+CAST(F.NUMERO AS VARCHAR) --DEVOLUCIONES
                WHEN '6' THEN 'SP'+CAST(SUBSTRING(F.NUMERO, 4, 7) AS VARCHAR) --DOCUMENTO SOPORTE
                ELSE  CAST(F.PREFIJO AS VARCHAR)+'44'+CAST(SUBSTRING(F.NUMERO, 4, 7) AS VARCHAR) --NOTAS
              END AS SIGUIENTE
            FROM V_FE_AUTOMATICA_S F
            WHERE 
              F.CLASE IN('RV', 'DA', 'NC', 'ND', 'DE') AND
              F.SOCIEDAD IN('2000') AND  
              CAST(F.FECHA AS DATE) = CAST('$fecha' AS DATE) AND 
              F.CODIGO = '0' 
            ORDER BY 
              F.FECHA_HORA";
$documentos = GenerarArray( $sql, '' );
foreach ( $documentos as $fila_gen ) {
  $sociedad = trim( $fila_gen[ "SOCIEDAD" ] );
  $clase = trim( $fila_gen[ 'CLASE' ] );
  $num_documento = trim( $fila_gen[ 'NUMERO' ] );
  $hka_cufe = '';
  $hka_codigo = '';
  $hka_consecutivo = '';
  $hka_mensaje = '';

  if ( $sociedad == '1000' ) {
    $TokenEnterprise = '69df52632e7d2c033fdcbc921d26df7bd4de6b64';
    $TokenAutorizacion = '466a9955eb1cc0fcb9b55dc2dc53ee40949dcaca';
  } else {
    $TokenEnterprise = '84d44a5cdd4e7604fce154c938a0ce2aaea62997';
    $TokenAutorizacion = '3c53a6402ec51e6fa860d9e3b68158ecb1aeb2d7';
  }
  echo $sociedad . '-> ' . $clase . '-' . $num_documento . '</br>';
  switch ( $clase ) {
    case 'RV':
      $enviarAdjunto = 0;
      $Email = trim( $fila_gen[ 'EMAIL' ] );
      $RangoNumeracion = trim( $fila_gen[ "RANGO" ] );
      $consecutivoDocumento = trim( $fila_gen[ "SIGUIENTE" ] );
      $NumFact = trim( $fila_gen[ "REFERENCIA" ] );
      conectar();
      $sp = mssql_init( 'P_FE_ENCABEZADO' );
      mssql_bind( $sp, '@NUMERO', $NumFact, SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      while ( $row = mssql_fetch_array( $r ) ) {
        $nombreRazonSocial = utf8_encode( $row[ "Razon" ] );
        $numeroDocumento = trim( $row[ "NumAdq" ] );
        $numeroIdentificacionDV = $row[ "AdqDigito" ];
        $tipoIdentificacion = $row[ "TipAdq" ];
        $Dpto = utf8_encode( $row[ 'Dpto' ] );
        $Ciudad = utf8_encode( $row[ 'Ciudad' ] );
        $CodigoSAP = $row[ "CodigoSAP" ];
        $NombreCliente = utf8_encode( $row[ "Nombres" ] );
        $Vendedor = utf8_encode( $row[ "Vendedor" ] );
        $NumeroPedido = $row[ 'NumeroPedido' ];
        $UsuPedido = utf8_encode( $row[ 'UsuPedido' ] );
        $FechaPedido = $row[ 'FechaPedido' ];
        $DirCliente = utf8_encode( $row[ 'DirCliente' ] );
        $NotasFactura = utf8_encode( $row[ 'Notas' ] );
        //---Valores Totales
        $totalBaseImponible = $row[ 'totalBaseImponible' ];
        $valorTOTALImp = $row[ 'valorTOTALImp' ];
        $baseImponibleTOTALImp = $row[ 'baseImponibleTOTALImp' ];
        $Fecha = $row[ 'fecha' ];
        $BaseProntoPago = number_format( $row[ 'BaseProntoPago' ], 2 );
        $valorTotalfactura = number_format( $row[ 'totalBaseImponible' ] + $row[ 'valorTOTALImp' ], 2 );
        //---Metodo de pago
        $metodoDePago = $row[ 'metodoDePago' ];
        $fechaDeVencimiento = $row[ 'fechaDeVencimiento' ];

      }
      mssql_close();
      conectar();
      $sql = "SELECT DISTINCT
				  P.ORGANIZACION_VENTAS,
				  ISNULL(O.NUMERO_OT,0) as NUMERO_OT,
				  ISNULL(O.USUARIO,'N/A') AS USUARIO_OT,
				  ISNULL(O.FECHA_CREACION,CAST(CAST(F.FECHA_INICIO AS DATE) AS VARCHAR)) AS FECHA_OT,
				  F.USUARIO AS USUARIO_FACT,
				  CAST(CAST(F.FECHA_INICIO AS DATE) AS VARCHAR)+' '+CAST(CAST(F.HORA_INICIO AS TIME(0)) AS VARCHAR) AS FECHA_FACT,
				  ISNULL(E.USUARIO,'N/A') AS USUARIO_ENTREGA,
				  ISNULL(E.NUMERO,0) AS NUMERO_ENTREGA
				FROM T_PEDIDOS P 
				INNER JOIN T_TERCEROS              T ON T.CODIGO_SAP     = P.CODIGO_SAP
				LEFT  JOIN T_SEPARACION_OT_DETALLE D ON D.PEDIDO        = P.NUMERO 
				LEFT  JOIN T_SEPARACION_OT         O ON D.NUMERO_OT     = O.NUMERO_OT 
				LEFT  JOIN T_USUARIOS              U ON U.ID = O.ID_USR_PICKING
				LEFT  JOIN T_PEDIDOS_FACTURA       F ON F.NUMERO_PEDIDO = P.NUMERO
				LEFT JOIN T_ENTREGAS E ON E.NUMERO = REPLACE(LTRIM(REPLACE(O.NECESIDAD,'0',' ')),' ','0')
				WHERE 
				 P.NUMERO = '" . $NumeroPedido . "'";
      $result = mssql_query( $sql );

      while ( $row = mssql_fetch_array( $result ) ) {
        $Organizacion = utf8_encode( trim( $row[ 'ORGANIZACION_VENTAS' ] ) );
        $NumeroEntrega = utf8_encode( trim( $row[ 'NUMERO_ENTREGA' ] ) );
        $UsuarioOT = utf8_encode( trim( $row[ 'USUARIO_OT' ] ) );
        $NumeroOT = utf8_encode( trim( $row[ 'NUMERO_OT' ] ) );
        $FechaOT = utf8_encode( trim( $row[ 'FECHA_OT' ] ) );
        $UsuarioFact = utf8_encode( trim( $row[ 'USUARIO_FACT' ] ) );
        $FechaFact = utf8_encode( trim( $row[ 'FECHA_FACT' ] ) );
      }

      mssql_close();

      $factura = new FacturaGeneral();
      $factura->cliente = new Cliente();
      $factura->cantidadDecimales = "2";
      //Datos del Cliente Completo
      $destinatarios = new Destinatario();
      $destinatarios->canalDeEntrega = "0";
      $correodestinatario = new strings();
      $correodestinatario->string = $Email;
      $destinatarios->email = $correodestinatario;
      $destinatarios->nitProveedorReceptor = "1";
      $destinatarios->telefono = "123456789";
      $factura->cliente->destinatario[ 0 ] = $destinatarios;
      $tributos1 = new Tributos();
      $tributos1->codigoImpuesto = "01";

      $extensible1 = new Extensibles();
      $extensible1->controlInterno1 = "";
      $extensible1->controlInterno2 = "";
      $extensible1->nombre = "";
      $extensible1->valor = "";
      $tributos1->extras[ 0 ] = $extensible1;

      $factura->cliente->detallesTributarios[ 0 ] = $tributos1;
      $DireccionCliente = new Direccion();
      $DireccionCliente->aCuidadoDe = "";
      $DireccionCliente->aLaAtencionDe = "";
      $DireccionCliente->bloque = "";
      $DireccionCliente->buzon = "";
      $DireccionCliente->calle = "";
      $DireccionCliente->calleAdicional = "";
      $DireccionCliente->ciudad = $Ciudad;
      $DireccionCliente->codigoDepartamento = "11";
      $DireccionCliente->correccionHusoHorario = "";
      $DireccionCliente->departamento = $Dpto;
      $DireccionCliente->departamentoOrg = "";
      $DireccionCliente->habitacion = "";
      $DireccionCliente->distrito = "Direccion";
      $DireccionCliente->lenguaje = "es";
      $DireccionCliente->municipio = "11001";
      $DireccionCliente->nombreEdificio = "";
      $DireccionCliente->numeroParcela = "";
      $DireccionCliente->pais = "CO";
      $DireccionCliente->piso = "";
      $DireccionCliente->region = "";
      $DireccionCliente->subDivision = "";
      $DireccionCliente->ubicacion = "";
      $DireccionCliente->zonaPostal = "110211";
      $DireccionCliente->direccion = $DirCliente;
      $factura->cliente->direccionCliente = $DireccionCliente;
      $factura->cliente->email = $Email;
      $InfoLegalCliente = New InformacionLegalCliente;
      $InfoLegalCliente->codigoEstablecimiento = "00001";
      $InfoLegalCliente->nombreRegistroRUT = $nombreRazonSocial;
      $InfoLegalCliente->numeroIdentificacion = $numeroDocumento;
      $InfoLegalCliente->numeroIdentificacionDV = $numeroIdentificacionDV;
      $InfoLegalCliente->tipoIdentificacion = $tipoIdentificacion;

      $factura->cliente->informacionLegalCliente = $InfoLegalCliente;
      $factura->cliente->nombreRazonSocial = $nombreRazonSocial; //Dato de consulta cliente
      $factura->cliente->notificar = "SI";
      $factura->cliente->numeroDocumento = $numeroDocumento; //Dato de consulta cliente
      $factura->cliente->numeroIdentificacionDV = $numeroIdentificacionDV; //Dato de consulta cliente

      $obligacionesCliente = new Obligaciones();
      $obligacionesCliente->obligaciones = "O-13";
      $obligacionesCliente->regimen = "04";
      $factura->cliente->responsabilidadesRut[ 0 ] = $obligacionesCliente;
      $factura->cliente->tipoIdentificacion = $tipoIdentificacion; //Dato de consulta cliente
      $factura->cliente->tipoPersona = "1";
      $factura->fechaEmision = $Fecha . " 00:00:00";
      $factura->fechaVencimiento = $fechaDeVencimiento;
      //FIN cliente
      $factura->consecutivoDocumento = $consecutivoDocumento;

      // @author Christian Bula
      // Consulta de datos de encabezado de factura de cliente

      conectar();
      // V2 toma VALOR_NETO de SAP (incluye todos los descuentos apilados
      // ZDC1/ZD01) en vez de la formula de descuento unico de P_FE_DETALLE.
      $sp2 = mssql_init( 'P_FE_DETALLE_V2' );
      mssql_bind( $sp2, '@NUMERO', $NumFact, SQLVARCHAR, false, false );
      $r2 = mssql_execute( $sp2 );

      $posicion = 0;
      $cont = 0;
      $baseImponibleTOTALImp5 = 0;
      $valorTOTALImp5 = 0;
      $baseImponibleTOTALImp19 = 0;
      $valorTOTALImp19 = 0;
      $cont0 = 0;
      $cont5 = 0;
      $cont19 = 0;
      $valorTOTALImp0 = 0;
      $baseImponibleTOTALImp0 = 0;
      $TotalUnidades = 0;
      while ( $row = mssql_fetch_array( $r2 ) ) {
        $TotalUnidades += $row[ 'cantidadUnidades' ];
        $factDetalle = new FacturaDetalle();
        $factDetalle->cantidadPorEmpaque = "1";
        $factDetalle->cantidadReal = "1.00";
        $factDetalle->cantidadRealUnidadMedida = $row[ 'cantidadRealUnidadMedida' ]; // $fdetfact->codigo;
        $factDetalle->cantidadUnidades = $row[ 'cantidadUnidades' ];
        $factDetalle->codigoProducto = $row[ 'codigoProducto' ];
        if ( $row[ 'muestraGratis' ] == 1 ) {
          $factDetalle->codigoTipoPrecio = "01";
        } else {
          $factDetalle->codigoTipoPrecio = "";
        }
        $factDetalle->descripcion = utf8_encode( $row[ 'descripcion' ] );
        $factDetalle->descripcionTecnica = utf8_encode( $row[ 'descripcionTecnica' ] ); //Campo en blanco no requeridos
        $factDetalle->estandarCodigo = "999";
        $impdet = new FacturaImpuestos;
        $impdet->baseImponibleTOTALImp = $row[ 'baseImponibleTOTALImp' ];
        $impdet->codigoTOTALImp = $row[ 'codigoTOTALImp' ];
        $impdet->controlInterno = "";
        $impdet->porcentajeTOTALImp = $row[ 'porcentajeTOTALImp' ];
        $impdet->unidadMedida = "";
        $impdet->unidadMedidaTributo = "";
        $impdet->valorTOTALImp = $row[ 'valorTOTALImp' ];
        $impdet->valorTributoUnidad = "";
        $factDetalle->impuestosDetalles[ 0 ] = $impdet;
        $impTot = new ImpuestosTotales;
        $impTot->codigoTOTALImp = "01";
        $impTot->montoTotal = $row[ 'valorTOTALImp' ];
        $factDetalle->impuestosTotales[ 0 ] = $impTot;

        $factDetalle->marca = "";
        $factDetalle->muestraGratis = $row[ 'muestraGratis' ];
        $factDetalle->precioReferencia = $row[ 'precioReferencia' ];
        $factDetalle->precioTotal = $row[ 'precioTotal' ];
        $factDetalle->precioTotalSinImpuestos = $row[ 'precioTotalSinImpuestos' ];
        $factDetalle->precioVentaUnitario = $row[ 'precioVentaUnitario' ];
        $factDetalle->secuencia = $row[ 'secuencia' ];
        $factDetalle->unidadMedida = $row[ 'cantidadRealUnidadMedida' ];
        //echo json_encode($factDetalle);
        $factura->detalleDeFactura[ $posicion ] = $factDetalle; //Se registra el primer item en el objeto factura
        $posicion++;

        if ( $row[ 'porcentajeTOTALImp' ] == 5 ) {
          $baseImponibleTOTALImp5 += $row[ 'baseImponibleTOTALImp' ];
          $valorTOTALImp5 += $row[ 'valorTOTALImp' ];
        } else if ( $row[ 'porcentajeTOTALImp' ] == 19 ) {
          $baseImponibleTOTALImp19 += $row[ 'baseImponibleTOTALImp' ];
          $valorTOTALImp19 += $row[ 'valorTOTALImp' ];
        } else if ( $row[ 'porcentajeTOTALImp' ] == 0 ) {
          $baseImponibleTOTALImp0 += $row[ 'baseImponibleTOTALImp' ];
          $valorTOTALImp0 += $row[ 'valorTOTALImp' ];
          $cont0++;
        }
        //Descuentos 
        $dctos = new CargosDescuentos();
        $dctos->codigo = '00';
        $dctos->porcentaje = $row[ 'pcjDescuento' ];
        $dctos->secuencia = '1';
        $dctos->indicador = '0';
        $dctos->descripcion = 'descuentoferia';
        $dctos->monto = $row[ 'valorDescuento' ];
        $dctos->montoBase = $row[ 'valorBaseDescuento' ];
        $factDetalle->cargosDescuentos[ 0 ] = $dctos;


        //Extras detalle de factura Invima - EAN
        $Add0 = new LineaInformacionAdicional();
        $Add0->cantidad = '';
        $Add0->codigo = '5171';
        $Add0->codigoInterno1 = '';
        $Add0->codigoInterno2 = '';
        $Add0->descripcion = '';
        $Add0->fechaFin = '';
        $Add0->fechaInicio = '';
        $Add0->nombre = utf8_decode( $row[ 'codigoInvima' ] ); //Invima  
        $Add0->secuencia = '1';
        $Add0->tipo = '';
        $Add0->valor = $row[ 'codigoEAN' ]; //EAN
        $factDetalle->informacionAdicional[ 0 ] = $Add0;
        //Extras detalle de factura Codigo CUM
        $Add1 = new LineaInformacionAdicional();
        $Add1->cantidad = '';
        $Add1->codigo = '5172';
        $Add1->codigoInterno1 = '';
        $Add1->codigoInterno2 = '';
        $Add1->descripcion = '';
        $Add1->fechaFin = '';
        $Add1->fechaInicio = '';
        $Add1->nombre = 'CodigoCum';
        $Add1->secuencia = '1';
        $Add1->tipo = '';
        $Add1->valor = utf8_encode( $row[ 'codigoCUM' ] );
        $factDetalle->informacionAdicional[ 1 ] = $Add1;
        //Extras detalle de factura Codigo de Lote
        $Add2 = new LineaInformacionAdicional();
        $Add2->cantidad = '';
        $Add2->codigo = '5173';
        $Add2->codigoInterno1 = '';
        $Add2->codigoInterno2 = '';
        $Add2->descripcion = '';
        $Add2->fechaFin = '';
        $Add2->fechaInicio = '';
        $Add2->nombre = 'Lote';
        $Add2->secuencia = '1';
        $Add2->tipo = '';
        $Add2->valor = utf8_encode( $row[ 'codigoLote' ] );
        $factDetalle->informacionAdicional[ 2 ] = $Add2;
        //Extras detalle de factura Fecha de vencimiento
        $Add3 = new LineaInformacionAdicional();
        $Add3->cantidad = '';
        $Add3->codigo = '5174';
        $Add3->codigoInterno1 = '';
        $Add3->codigoInterno2 = '';
        $Add3->descripcion = '';
        $Add3->fechaFin = '';
        $Add3->fechaInicio = '';
        $Add3->nombre = 'Vencimiento';
        $Add3->secuencia = '1';
        $Add3->tipo = '';
        $Add3->valor = $row[ 'fechaVcmto' ];
        $factDetalle->informacionAdicional[ 3 ] = $Add3;
        //Extras detalle de factura Precio Neto
        $Add4 = new LineaInformacionAdicional();
        $Add4->cantidad = '';
        $Add4->codigo = '5175';
        $Add4->codigoInterno1 = '';
        $Add4->codigoInterno2 = '';
        $Add4->descripcion = '';
        $Add4->fechaFin = '';
        $Add4->fechaInicio = '';
        $Add4->nombre = 'PrecioNeto';
        $Add4->secuencia = '1';
        $Add4->tipo = '';
        $Add4->valor = number_format( ( $row[ 'precioTotal' ] / $row[ 'cantidadReal' ] ), 2 );
        $factDetalle->informacionAdicional[ 4 ] = $Add4;
      }
      mssql_close();

      // ======== TOTALES DESDE DETALLE + GUARDA DE CONSISTENCIA ========
      // El encabezado usa la formula de descuento unico que puede diferir del
      // neto real; los totales se derivan del detalle V2 (VALOR_NETO SAP).
      $totalBaseImponible = $baseImponibleTOTALImp0 + $baseImponibleTOTALImp5 + $baseImponibleTOTALImp19;
      $valorTOTALImp      = $valorTOTALImp0 + $valorTOTALImp5 + $valorTOTALImp19;
      $valorTotalfactura  = number_format( $totalBaseImponible + $valorTOTALImp, 2 );

      // No enviar si no hay lineas, el total es invalido o difiere del neto SAP.
      if ( $posicion == 0 || ( $totalBaseImponible + $valorTOTALImp ) <= 0 ) {
        echo $NumFact . ' -> SIN LINEAS O TOTAL <= 0. NO SE ENVIA.</br>';
        break;
      }
      if ( $NumFact !== '700005580' ) {
        conectar();
        $rsN = mssql_query( "SELECT ISNULL(SUM(VALOR_NETO),0) AS NETO FROM T_PEDIDOS_FACTURA_DETALLE WHERE NUMERO_FACTURA = '" . str_replace( "'", "''", $NumFact ) . "' AND ISNULL(CANTIDAD,0) > 0" );
        $rowN = $rsN ? mssql_fetch_array( $rsN ) : null;
        $lk_neto_sap = $rowN ? floatval( $rowN[ 'NETO' ] ) : 0;
        mssql_close();
        if ( abs( $lk_neto_sap - $totalBaseImponible ) > 1.0 ) {
          echo $NumFact . ' -> DISCREPANCIA: total a enviar ' . $totalBaseImponible . ' vs neto SAP ' . $lk_neto_sap . '. NO SE ENVIA.</br>';
          break;
        }
      }

      //IMPUESTOS GENERALES
      $i = 0;
      if ( $cont0 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp0; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "0.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp0; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;
        $i++;
      }
      if ( $baseImponibleTOTALImp5 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp5; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "5.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp5; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;
        $i++;
      }
      if ( $baseImponibleTOTALImp19 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp19; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "19.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp19; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;

        $i++;
      }


      //IMPUESTOS TOTALES
      $impTot2 = new ImpuestosTotales;
      $impTot2->codigoTOTALImp = "01";
      $impTot2->montoTotal = $valorTOTALImp; //"57.0";
      $factura->impuestosTotales[ 0 ] = $impTot2;

      $pagos = new MediosDePago();
      $pagos->medioPago = "10";
      $pagos->metodoDePago = $metodoDePago;
      $pagos->numeroDeReferencia = "01";
      $pagos->fechaDeVencimiento = $fechaDeVencimiento;

      $factura->mediosDePago[ 0 ] = $pagos;
      $factura->moneda = "COP";
      $factura->redondeoAplicado = "0.00";
      $factura->rangoNumeracion = $RangoNumeracion;

      $factura->tipoOperacion = "10";
      $factura->totalBaseImponible = $totalBaseImponible; //"300.00";
      $factura->totalBrutoConImpuesto = ( $totalBaseImponible + $valorTOTALImp ); //"357.00";
      $factura->totalMonto = ( $totalBaseImponible + $valorTOTALImp ); //"357.00";
      $factura->totalProductos = $posicion; //Contador de productos
      $factura->totalSinImpuestos = $totalBaseImponible; //"300.00";
      $factura->tipoDocumento = "01";


      //Extras Encabezado de la factura

      //---Tipo de template.
      if ( $Organizacion == '1000' ) {
        $template = 'co-multidrogas-4';
      } else {
        $template = 'co-roma-6';
      }
      $ext0 = new extras();
      $ext0->controlInterno1 = 'Template';
      $ext0->controlInterno2 = '';
      $ext0->nombre = '333221';
      $ext0->pdf = '1';
      $ext0->valor = $template;
      $ext0->xml = '1';
      $factura->extras[ 0 ] = $ext0;
      //----Firma y Sello
      $ext1 = new extras();
      $ext1->controlInterno1 = '';
      $ext1->controlInterno2 = '';
      $ext1->nombre = '5170027';
      $ext1->pdf = '1';
      $ext1->valor = 'FIRMA Y SELLO';
      $ext1->xml = '1';
      $factura->extras[ 1 ] = $ext1;
      //----Cuentas de banco
      $ext2 = new extras();
      $ext2->controlInterno1 = '';
      $ext2->controlInterno2 = '';
      $ext2->nombre = '5170025';
      $ext2->pdf = '1';
      $ext2->valor = 'Davivienda....... 1047 BBVA................7692 Baloto............. 954410';
      $ext2->xml = '1';
      $factura->extras[ 2 ] = $ext2;
      //----Notas de factura 1
      $ext3 = new extras();
      $ext3->controlInterno1 = '';
      $ext3->controlInterno2 = '';
      $ext3->nombre = '5170024';
      $ext3->pdf = '1';
      $ext3->valor = $NotasFactura;
      $ext3->xml = '1';
      $factura->extras[ 3 ] = $ext3;
      //----Notas de factura 2
      $ext4 = new extras();
      $ext4->controlInterno1 = '';
      $ext4->controlInterno2 = '';
      $ext4->nombre = '5170021';
      $ext4->pdf = '1';


      if ( $Organizacion == '1000' ) {
        $ext4->valor = 'Comercializadora Multidrogas de colombia S.A.S se reserva la propiedad de estos productos hasta que sea cancelada esta factura, la cual se asimila a una letra de cambio (Art.774 del c de c)En cada pago realizado exija el recibo de caja. ORIGINAL IMPRESA POR COMERCIALIZADORA MULTIDROGAS DE COLOMBIA S.A.S.';
      } else {
        $ext4->valor = 'Distribuidora farmacéutica Roma SA se reserva la propiedad de estos productos hasta que sea cancelada esta factura, la cual se asimila a una letra de cambio (Art.774 del c de c)En cada pago realizado exija el recibo de caja. ORIGINAL IMPRESA POR DISTRIBUIDORA FARMACEUTICA ROMA SA';
      }

      $ext4->xml = '1';
      $factura->extras[ 4 ] = $ext4;
      //----Notas de factura 3
      $ext5 = new extras();
      $ext5->controlInterno1 = '';
      $ext5->controlInterno2 = '';
      $ext5->nombre = '5170019';
      $ext5->pdf = '1';
      $ext5->valor = 'No se aceptan reclamos despues de 24 horas de recibida esta factura.';
      $ext5->xml = '1';
      $factura->extras[ 5 ] = $ext5;
      //----Notas de factura 4
      $ext6 = new extras();
      $ext6->controlInterno1 = '';
      $ext6->controlInterno2 = '';
      $ext6->nombre = '5170023';
      $ext6->pdf = '1';
      if ( $Organizacion == '1000' ) {
        $ext6->valor = 'Al firmar esta factura autorizo a Comercializadora Multidrogas de Colombia S.A.S a reportar, procesar y divulgar a cualquier entidad que administre bases de datos con información de mi comportamiento comercial.';
      } else {
        $ext6->valor = 'Al firmar esta factura autorizo a Distribuidora Farmaceútica Roma S.A a reportar, procesar y divulgar a cualquier entidad que administre bases de datos con información de mi comportamiento comercial.';
      }
      $ext6->xml = '1';
      $factura->extras[ 6 ] = $ext6;
      //----Total de unidades
      $ext7 = new extras();
      $ext7->controlInterno1 = '';
      $ext7->controlInterno2 = '';
      $ext7->nombre = '5170020';
      $ext7->pdf = '1';
      $ext7->valor = $TotalUnidades;
      $ext7->xml = '1';
      $factura->extras[ 7 ] = $ext7;
      //----Nota encabezado
      $ext8 = new extras();
      $ext8->controlInterno1 = '';
      $ext8->controlInterno2 = '';
      $ext8->nombre = '5170002';
      $ext8->pdf = '1';
      $ext8->valor = 'Bienes exentos decreto de 17-03-2020 IVA regimen comun, somos autoretenedores segun resolucion 544 del 29 de enero';
      $ext8->xml = '1';
      $factura->extras[ 8 ] = $ext8;
      //----Codigo SAP Cliente
      $ext9 = new extras();
      $ext9->controlInterno1 = '';
      $ext9->controlInterno2 = '';
      $ext9->nombre = '5170005';
      $ext9->pdf = '1';
      $ext9->valor = $CodigoSAP;
      $ext9->xml = '1';
      $factura->extras[ 9 ] = $ext9;
      //----Nombre Cliente
      $ext10 = new extras();
      $ext10->controlInterno1 = '';
      $ext10->controlInterno2 = '';
      $ext10->nombre = '5170003';
      $ext10->pdf = '1';
      $ext10->valor = $NombreCliente;
      $ext10->xml = '1';
      $factura->extras[ 10 ] = $ext10;
      //----Numero Pedido
      $ext11 = new extras();
      $ext11->controlInterno1 = '';
      $ext11->controlInterno2 = '';
      $ext11->nombre = '5170028';
      $ext11->pdf = '1';
      $ext11->valor = $NumeroPedido;
      $ext11->xml = '1';
      $factura->extras[ 11 ] = $ext11;
      //---Valor IVA
      $ext12 = new extras();
      $ext12->controlInterno1 = '';
      $ext12->controlInterno2 = '';
      $ext12->nombre = '5170003';
      $ext12->pdf = '1';
      $ext12->valor = $valorTOTALImp;
      $ext12->xml = '1';
      $factura->extras[ 12 ] = $ext12;
      //---Valor Base Pronto Pago
      $ext13 = new extras();
      $ext13->controlInterno1 = '';
      $ext13->controlInterno2 = '';
      $ext13->nombre = '5170022';
      $ext13->pdf = '1';
      $ext13->valor = $BaseProntoPago;
      $ext13->xml = '1';
      $factura->extras[ 13 ] = $ext13;
      //---Vendedor
      $ext14 = new extras();
      $ext14->controlInterno1 = '';
      $ext14->controlInterno2 = '';
      $ext14->nombre = '5170006';
      $ext14->pdf = '1';
      $ext14->valor = $Vendedor;
      $ext14->xml = '1';
      $factura->extras[ 14 ] = $ext14;
      //---Fecha Pedido
      $ext15 = new extras();
      $ext15->controlInterno1 = '';
      $ext15->controlInterno2 = '';
      $ext15->nombre = '5170010';
      $ext15->pdf = '1';
      $ext15->valor = $FechaPedido;
      $ext15->xml = '1';
      $factura->extras[ 15 ] = $ext15;
      //Codigo de barras
      $ext16 = new extras();
      $ext16->controlInterno1 = '';
      $ext16->controlInterno2 = '';
      $ext16->nombre = '100400';
      $ext16->pdf = '1';
      $ext16->valor = '[0000]' . $numeroDocumento;
      $ext16->xml = '1';
      $factura->extras[ 16 ] = $ext16;
      //Usuario Pedido
      $ext17 = new extras();
      $ext17->controlInterno1 = '';
      $ext17->controlInterno2 = '';
      $ext17->nombre = '5170009';
      $ext17->pdf = '1';
      $ext17->valor = $UsuPedido;
      $ext17->xml = '1';
      $factura->extras[ 17 ] = $ext17;
      //Fabricante del software
      $ext18 = new extras();
      $ext18->controlInterno1 = '';
      $ext18->controlInterno2 = '';
      $ext18->nombre = '5170007';
      $ext18->pdf = '1';
      $ext18->valor = 'Grupo IT Empresarial CM - ROMA Ing Christian Bula.';
      $ext18->xml = '1';
      $factura->extras[ 18 ] = $ext18;
      //Total a pagar
      $ext19 = new extras();
      $ext19->controlInterno1 = '';
      $ext19->controlInterno2 = '';
      $ext19->nombre = '5170026';
      $ext19->pdf = '1';
      $ext19->valor = $valorTotalfactura;
      $ext19->xml = '1';
      $factura->extras[ 19 ] = $ext19;


      //CAMPOS NUEVOS


      //Entrega
      $ext20 = new extras();
      $ext20->controlInterno1 = '';
      $ext20->controlInterno2 = '';
      $ext20->nombre = '5170008';
      $ext20->pdf = '1';
      $ext20->valor = $NumeroEntrega;
      $ext20->xml = '1';
      $factura->extras[ 20 ] = $ext20;
      //Orden de transporte
      $ext21 = new extras();
      $ext21->controlInterno1 = '';
      $ext21->controlInterno2 = '';
      $ext21->nombre = '5170014';
      $ext21->pdf = '1';
      $ext21->valor = $NumeroOT;
      $ext21->xml = '1';
      $factura->extras[ 21 ] = $ext21;
      //Usuario Separa
      $ext22 = new extras();
      $ext22->controlInterno1 = '';
      $ext22->controlInterno2 = '';
      $ext22->nombre = '5170011';
      $ext22->pdf = '1';
      $ext22->valor = $UsuarioOT;
      $ext22->xml = '1';
      $factura->extras[ 22 ] = $ext22;
      //Usuario Factura
      $ext23 = new extras();
      $ext23->controlInterno1 = '';
      $ext23->controlInterno2 = '';
      $ext23->nombre = '5170013';
      $ext23->pdf = '1';
      $ext23->valor = $UsuarioFact;
      $ext23->xml = '1';
      $factura->extras[ 23 ] = $ext23;
      //Barrio 
      $ext24 = new extras();
      $ext24->controlInterno1 = '';
      $ext24->controlInterno2 = '';
      $ext24->nombre = '5170004';
      $ext24->pdf = '1';
      $ext24->valor = 'Sin asignar.';
      $ext24->xml = '1';
      $factura->extras[ 24 ] = $ext24;
      //Fecha Hora OT
      $ext25 = new extras();
      $ext25->controlInterno1 = '';
      $ext25->controlInterno2 = '';
      $ext25->nombre = '5170012';
      $ext25->pdf = '1';
      $ext25->valor = $FechaOT;
      $ext25->xml = '1';
      $factura->extras[ 25 ] = $ext25;


      //Dato de cabecera debajo de la direccion
      $ext26 = new extras();
      $ext26->controlInterno1 = '';
      $ext26->controlInterno2 = '';
      $ext26->nombre = '5170001';
      $ext26->pdf = '1';
      $ext26->valor = '-';
      $ext26->xml = '1';
      $factura->extras[ 26 ] = $ext26;

      //ENVIO DE WS
      $params = array(
        'tokenEmpresa' => $TokenEnterprise,
        'tokenPassword' => $TokenAutorizacion,
        'factura' => $factura,
        'adjuntos' => 0 );

      $resultado = $WebService->enviar( WSDL, $options, $params );
      $hka_consecutivo = $resultado[ 'consecutivoDocumento' ];
      $hka_codigo = $resultado[ 'codigo' ];
      $hka_cufe = $resultado[ 'cufe' ];
      $hka_mensaje = $resultado[ 'mensaje' ];
      break;
    case 'DA': //DEVOLUCIONES

      $enviarAdjunto = 0;
      $Email = trim( $fila_gen[ 'EMAIL' ] );
      $RangoNumeracion = trim( $fila_gen[ "RANGO" ] );
      $consecutivoDocumento = trim( $fila_gen[ "SIGUIENTE" ] );
      $NumFact = trim( $fila_gen[ "REFERENCIA" ] );
      $NumDoc = trim( $fila_gen[ "NUMERO" ] );
      conectar();
      $sp = mssql_init( 'P_FE_ENCABEZADO_DA' );
      mssql_bind( $sp, '@NUMERO', $NumFact, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@DOCUMENTO', $NumDoc, SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      //print_r(mssql_fetch_array($r));
      while ( $row = mssql_fetch_array( $r ) ) {
        $nombreRazonSocial = utf8_encode( $row[ "Razon" ] );
        $numeroDocumento = $row[ "NumAdq" ];
        $numeroIdentificacionDV = $row[ "AdqDigito" ];
        $tipoIdentificacion = $row[ "TipAdq" ];
        $Dpto = utf8_encode( $row[ 'Dpto' ] );
        $Ciudad = utf8_encode( $row[ 'Ciudad' ] );
        //---VALORES TOTALES
        $totalBaseImponible = $row[ 'totalBaseImponible' ];
        $valorTOTALImp = $row[ 'valorTOTALImp' ];
        $baseImponibleTOTALImp = $row[ 'baseImponibleTOTALImp' ];
        $Fecha = $row[ 'fecha' ];
        //---DOCUMENTO REFERENCIADO
        $docReferencia = $row[ 'fact_referencia' ];
        $cufeReferencia = $row[ 'cufe_referencia' ];
        $fechaReferencia = $row[ 'fec_referencia' ];
      }

      mssql_close();
      //FIN CONSULTA DE CLIENTE

      $factura = new FacturaGeneral();
      $factura->cliente = new Cliente();
      $factura->cantidadDecimales = "2";
      //$factura->cliente->actividadEconomicaCIIU = "0010"; (No obligatorio)
      //Datos del Cliente Completo
      $destinatarios = new Destinatario();
      $destinatarios->canalDeEntrega = "0";
      $correodestinatario = new strings();
      $correodestinatario->string = $Email;
      $destinatarios->email = $correodestinatario;
      $destinatarios->nitProveedorReceptor = "1";
      $destinatarios->telefono = "123456789";
      $factura->cliente->destinatario[ 0 ] = $destinatarios;
      $tributos1 = new Tributos();
      $tributos1->codigoImpuesto = "01";

      $extensible1 = new Extensibles();
      $extensible1->controlInterno1 = "";
      $extensible1->controlInterno2 = "";
      $extensible1->nombre = "";
      $extensible1->valor = "";
      $tributos1->extras[ 0 ] = $extensible1;

      $factura->cliente->detallesTributarios[ 0 ] = $tributos1;
      $DireccionFiscal = new Direccion();
      $DireccionFiscal->aCuidadoDe = "";
      $DireccionFiscal->aLaAtencionDe = "";
      $DireccionFiscal->bloque = "";
      $DireccionFiscal->buzon = "";
      $DireccionFiscal->calle = "";
      $DireccionFiscal->calleAdicional = "";
      $DireccionFiscal->ciudad = $Ciudad;
      $DireccionFiscal->codigoDepartamento = "11";
      $DireccionFiscal->correccionHusoHorario = "";
      $DireccionFiscal->departamento = $Dpto;
      $DireccionFiscal->departamentoOrg = "";
      $DireccionFiscal->habitacion = "";
      $DireccionFiscal->distrito = "";
      $DireccionFiscal->lenguaje = "es";
      $DireccionFiscal->municipio = "11001";
      $DireccionFiscal->nombreEdificio = "";
      $DireccionFiscal->numeroParcela = "";
      $DireccionFiscal->pais = "CO";
      $DireccionFiscal->piso = "";
      $DireccionFiscal->region = "";
      $DireccionFiscal->subDivision = "";
      $DireccionFiscal->ubicacion = "";
      $DireccionFiscal->zonaPostal = "110211";

      $factura->cliente->direccionFiscal = $DireccionFiscal;
      $factura->cliente->email = $Email;

      $InfoLegalCliente = New InformacionLegalCliente;
      $InfoLegalCliente->codigoEstablecimiento = "00001";
      $InfoLegalCliente->nombreRegistroRUT = $nombreRazonSocial;
      $InfoLegalCliente->numeroIdentificacion = $numeroDocumento;
      $InfoLegalCliente->numeroIdentificacionDV = $numeroIdentificacionDV;
      $InfoLegalCliente->tipoIdentificacion = $tipoIdentificacion;

      $factura->cliente->informacionLegalCliente = $InfoLegalCliente;
      $factura->cliente->nombreRazonSocial = $nombreRazonSocial; //Dato de consulta cliente
      $factura->cliente->notificar = "SI";
      $factura->cliente->numeroDocumento = $numeroDocumento; //Dato de consulta cliente
      $factura->cliente->numeroIdentificacionDV = $numeroIdentificacionDV; //Dato de consulta cliente

      $obligacionesCliente = new Obligaciones();
      $obligacionesCliente->obligaciones = "O-06";
      $obligacionesCliente->regimen = "04";
      $factura->cliente->responsabilidadesRut[ 0 ] = $obligacionesCliente;
      $factura->cliente->tipoIdentificacion = $tipoIdentificacion; //Dato de consulta cliente
      $factura->cliente->tipoPersona = "1";
      $factura->fechaEmision = $Fecha . " 00:00:00";
      //FIN cliente
      $factura->consecutivoDocumento = $consecutivoDocumento;

      conectar();
      // DA: usa VALOR_NETO (neto real SAP) en lugar de la formula de
      // descuento unico de P_FE_DETALLE, que generaba valores errados.
      $sp2 = mssql_init( 'P_FE_DETALLE_DA' );
      mssql_bind( $sp2, '@NUMERO', $NumFact, SQLVARCHAR, false, false );
      $r2 = mssql_execute( $sp2 );

      $posicion = 0;
      $cont = 0;
      $baseImponibleTOTALImp5 = 0;
      $valorTOTALImp5 = 0;

      $baseImponibleTOTALImp19 = 0;
      $valorTOTALImp19 = 0;

      $baseImponibleTOTALImp16 = 0;
      $valorTOTALImp16 = 0;

      $baseImponibleTOTALImp0 = 0;
      $valorTOTALImp0 = 0;
      $cont0 = 0;
      while ( $row = mssql_fetch_array( $r2 ) ) {
        if ( $row[ 'baseImponibleTOTALImp' ] > 0 ) {
          $factDetalle = new FacturaDetalle();
          $factDetalle->cantidadPorEmpaque = $row[ 'cantidadPorEmpaque' ];
          $factDetalle->cantidadReal = $row[ 'cantidadReal' ];
          $factDetalle->cantidadRealUnidadMedida = $row[ 'cantidadRealUnidadMedida' ]; // $fdetfact->codigo;
          $factDetalle->cantidadUnidades = $row[ 'cantidadUnidades' ];
          $factDetalle->codigoProducto = $row[ 'codigoProducto' ];
          $factDetalle->descripcion = utf8_encode( $row[ 'descripcion' ] );
          $factDetalle->descripcionTecnica = utf8_encode( $row[ 'descripcionTecnica' ] ); //Campo en blanco no requeridos
          $factDetalle->estandarCodigo = "999";
          //$factDetalle->estandarCodigoProducto   = "PHKA80";
          $impdet = new FacturaImpuestos;
          $impdet->baseImponibleTOTALImp = $row[ 'baseImponibleTOTALImp' ];
          $impdet->codigoTOTALImp = $row[ 'codigoTOTALImp' ];
          $impdet->controlInterno = "";
          $impdet->porcentajeTOTALImp = $row[ 'porcentajeTOTALImp' ];
          $impdet->unidadMedida = "";
          $impdet->unidadMedidaTributo = "";
          $impdet->valorTOTALImp = $row[ 'valorTOTALImp' ];
          $impdet->valorTributoUnidad = "";

          $factDetalle->impuestosDetalles[ 0 ] = $impdet;

          $impTot = new ImpuestosTotales;
          $impTot->codigoTOTALImp = "01";
          $impTot->montoTotal = $row[ 'valorTOTALImp' ];

          $factDetalle->impuestosTotales[ 0 ] = $impTot;

          $factDetalle->marca = "";
          $factDetalle->muestraGratis = "0";
          $factDetalle->precioTotal = $row[ 'precioTotal' ];
          $factDetalle->precioTotalSinImpuestos = $row[ 'precioTotalSinImpuestos' ];
          $factDetalle->precioVentaUnitario = $row[ 'precioVentaUnitario' ];
          $factDetalle->secuencia = $row[ 'secuencia' ];
          $factDetalle->unidadMedida = $row[ 'cantidadRealUnidadMedida' ];
          //print_r($factDetalle);
          $factura->detalleDeFactura[ $posicion ] = $factDetalle; //Se registra el primer item en el objeto factura
          $posicion++;

          if ( $row[ 'porcentajeTOTALImp' ] == 5 ) {
            $baseImponibleTOTALImp5 += $row[ 'baseImponibleTOTALImp' ];
            $valorTOTALImp5 += $row[ 'valorTOTALImp' ];
          } else if ( $row[ 'porcentajeTOTALImp' ] == 19 ) {
            $baseImponibleTOTALImp19 += $row[ 'baseImponibleTOTALImp' ];
            $valorTOTALImp19 += $row[ 'valorTOTALImp' ];
          } else if ( $row[ 'porcentajeTOTALImp' ] == 16 ) {
            $baseImponibleTOTALImp16 += $row[ 'baseImponibleTOTALImp' ];
            $valorTOTALImp16 += $row[ 'valorTOTALImp' ];
          } else if ( $row[ 'porcentajeTOTALImp' ] == 0 ) {
            $baseImponibleTOTALImp0 += $row[ 'baseImponibleTOTALImp' ];
            $valorTOTALImp0 += $row[ 'valorTOTALImp' ];
            $cont0++;
          }
        }

      }
      mssql_close();

      // ======== TOTALES DESDE DETALLE + GUARDA DE CONSISTENCIA (DA) ========
      $totalBaseImponible = $baseImponibleTOTALImp0 + $baseImponibleTOTALImp5 + $baseImponibleTOTALImp16 + $baseImponibleTOTALImp19;
      $valorTOTALImp      = $valorTOTALImp0 + $valorTOTALImp5 + $valorTOTALImp16 + $valorTOTALImp19;

      if ( $posicion == 0 || ( $totalBaseImponible + $valorTOTALImp ) <= 0 ) {
        echo $NumDoc . ' -> SIN LINEAS O TOTAL <= 0. NO SE ENVIA.</br>';
        break;
      }
      conectar();
      $rsN = mssql_query( "SELECT ISNULL(SUM(VALOR_NETO),0) AS NETO FROM T_PEDIDOS_FACTURA_DETALLE WHERE NUMERO_FACTURA = '" . str_replace( "'", "''", $NumFact ) . "' AND ISNULL(CANTIDAD,0) > 0 AND ISNULL(VALOR_NETO,0) > 0" );
      $rowN = $rsN ? mssql_fetch_array( $rsN ) : null;
      $lk_neto_sap = $rowN ? floatval( $rowN[ 'NETO' ] ) : 0;
      mssql_close();
      if ( abs( $lk_neto_sap - $totalBaseImponible ) > 1.0 ) {
        echo $NumDoc . ' -> DISCREPANCIA: total a enviar ' . $totalBaseImponible . ' vs neto SAP ' . $lk_neto_sap . '. NO SE ENVIA.</br>';
        break;
      }

      $i = 0;
      if ( $cont0 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp0; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "0.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp0; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;
        $i++;
      }
      if ( $baseImponibleTOTALImp5 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp5; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "5.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp5; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;
        $i++;
      }
      if ( $baseImponibleTOTALImp19 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp19; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "19.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp19; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;
        $i++;
      }
      if ( $baseImponibleTOTALImp16 > 0 ) {
        $objImpGen = new FacturaImpuestos;
        $objImpGen->baseImponibleTOTALImp = $baseImponibleTOTALImp16; //"300.00";
        $objImpGen->codigoTOTALImp = "01";
        $objImpGen->controlInterno = "";
        $objImpGen->porcentajeTOTALImp = "16.00";
        $objImpGen->unidadMedida = "";
        $objImpGen->unidadMedidaTributo = "";
        $objImpGen->valorTOTALImp = $valorTOTALImp16; //"57.0";
        $objImpGen->valorTributoUnidad = "0.00";
        $factura->impuestosGenerales[ $i ] = $objImpGen;
        $i++;
      }


      $impTot2 = new ImpuestosTotales;
      $impTot2->codigoTOTALImp = "01";
      $impTot2->montoTotal = $valorTOTALImp; //"57.0";

      $factura->impuestosTotales[ 0 ] = $impTot2;

      $pagos = new MediosDePago();
      $pagos->medioPago = "10";
      $pagos->metodoDePago = "1";
      $pagos->numeroDeReferencia = "01";

      $factura->mediosDePago[ 0 ] = $pagos;
      $factura->moneda = "COP";
      $factura->redondeoAplicado = "0.00";
      $factura->rangoNumeracion = $RangoNumeracion;
      $factura->tipoDocumento = "91";
      $factura->totalBaseImponible = $totalBaseImponible;
      $factura->totalBrutoConImpuesto = ( $totalBaseImponible + $valorTOTALImp ); //"357.00";
      $factura->totalMonto = ( $totalBaseImponible + $valorTOTALImp ); //"357.00";
      $factura->totalProductos = $posicion; //Contador de productos
      $factura->totalSinImpuestos = $totalBaseImponible; //"300.00";
      $adjuntos = "0";

      $factura->fechaInicioPeriodoFacturacion = date( "Y-m-d H:i:s", strtotime( $Fecha ) );
      $factura->fechaFinPeriodoFacturacion = date( "Y-m-d H:i:s", strtotime( $Fecha ) );
      $factura->tipoOperacion = "22"; //Tipo de nota sin referencia a factura

      //}
      $params = array(
        'tokenEmpresa' => $TokenEnterprise,
        'tokenPassword' => $TokenAutorizacion,
        'factura' => $factura,
        'adjuntos' => $adjuntos );
      $resultado = $WebService->enviar( WSDL, $options, $params );
      $hka_consecutivo = $resultado[ 'consecutivoDocumento' ];
      $hka_codigo = $resultado[ 'codigo' ];
      $hka_cufe = $resultado[ 'cufe' ];
      $hka_mensaje = $resultado[ 'mensaje' ];
      break;
    case 'NC': //NOTAS CREDITO
      $enviarAdjunto = 0;
      $Email = trim( $fila_gen[ 'EMAIL' ] );
      $RangoNumeracion = trim( $fila_gen[ "RANGO" ] );
      $consecutivoDocumento = trim( $fila_gen[ "SIGUIENTE" ] );
      $NumFact = trim( $fila_gen[ "REFERENCIA" ] );
      $NumDoc = trim( $fila_gen[ "NUMERO" ] );
      $org = $sociedad;

      conectar();
      $sp = mssql_init( 'P_NOTA_CREDITO_XML_DIAN2' );
      mssql_bind( $sp, '@NUMERO', $NumDoc, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@SOCIEDAD', $org, SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      //print_r(mssql_fetch_array($r));
      while ( $row = mssql_fetch_array( $r ) ) {
        $nombreRazonSocial = utf8_encode( trim( $row[ "Razon" ] ) );
        $numeroDocumento = trim( $row[ "NumAdq" ] );
        $numeroIdentificacionDV = trim( $row[ "AdqDigito" ] );
        $tipoIdentificacion = trim( $row[ "TipAdq" ] );
        //---VALORES TOTALES
        $totalBaseImponible = trim( $row[ 'totalBaseImponible' ] ); // 
        $valorTOTALImp = trim( $row[ 'valorTOTALImp' ] );
        $baseImponibleTOTALImp = trim( $row[ 'baseImponibleTOTALImp' ] );
        $cantidadPorEmpaque = trim( $row[ 'cantidadPorEmpaque' ] );
        $cantidadReal = trim( $row[ 'cantidadReal' ] );
        $cantidadRealUnidadMedida = trim( $row[ 'cantidadRealUnidadMedida' ] ); // $fdetfact->codigo;
        $cantidadUnidades = trim( $row[ 'cantidadUnidades' ] );
        $codigoProducto = trim( $row[ 'codigoProducto' ] );
        $descripcion = utf8_encode( trim( $row[ 'descripcion' ] ) );
        $descripcionTecnica = trim( $row[ 'descripcionTecnica' ] ); //Campo en blanco no requeridos
        $codigoTOTALImp = trim( $row[ 'codigoTOTALImp' ] );
        $porcentajeTOTALImp = trim( $row[ 'porcentajeTOTALImp' ] );
        $valorTOTALImp = trim( $row[ 'valorTOTALImp' ] );
        $precioTotal = trim( $row[ 'precioTotal' ] );
        $precioTotalSinImpuestos = trim( $row[ 'precioTotalSinImpuestos' ] );
        $precioVentaUnitario = trim( $row[ 'precioVentaUnitario' ] );
        $Fecha = trim( $row[ 'fecha' ] );
        //---------------
        $Ciudad = utf8_encode( trim( $row[ 'Ciudad' ] ) );
        $Dpto = utf8_encode( trim( $row[ 'Dpto' ] ) );

      }
      mssql_close();
      /*****************FIN CONSULTA DE CLIENTE**********************************************************************/
      $factura = new FacturaGeneral();
      $factura->cliente = new Cliente();
      $factura->cantidadDecimales = "2";
      //$factura->cliente->actividadEconomicaCIIU = "0010"; (No obligatorio)
      //Datos del Cliente Completo
      $destinatarios = new Destinatario();
      $destinatarios->canalDeEntrega = "0";
      $correodestinatario = new strings();
      $correodestinatario->string = $Email;
      $destinatarios->email = $correodestinatario;
      $destinatarios->nitProveedorReceptor = "1";
      $destinatarios->telefono = "";
      $factura->cliente->destinatario[ 0 ] = $destinatarios;
      $tributos1 = new Tributos();
      $tributos1->codigoImpuesto = "01";

      $extensible1 = new Extensibles();
      $extensible1->controlInterno1 = "";
      $extensible1->controlInterno2 = "";
      $extensible1->nombre = "";
      $extensible1->valor = "";
      $tributos1->extras[ 0 ] = $extensible1;

      $factura->cliente->detallesTributarios[ 0 ] = $tributos1;
      $DireccionFiscal = new Direccion();
      $DireccionFiscal->aCuidadoDe = "";
      $DireccionFiscal->aLaAtencionDe = "";
      $DireccionFiscal->bloque = "";
      $DireccionFiscal->buzon = "";
      $DireccionFiscal->calle = "";
      $DireccionFiscal->calleAdicional = "";
      $DireccionFiscal->ciudad = $Ciudad;
      $DireccionFiscal->codigoDepartamento = "11";
      $DireccionFiscal->correccionHusoHorario = "";
      $DireccionFiscal->departamento = $Dpto;
      $DireccionFiscal->departamentoOrg = "";
      $DireccionFiscal->habitacion = "";
      $DireccionFiscal->distrito = "Direccion";
      $DireccionFiscal->lenguaje = "es";
      $DireccionFiscal->municipio = "11001";
      $DireccionFiscal->nombreEdificio = "";
      $DireccionFiscal->numeroParcela = "";
      $DireccionFiscal->pais = "CO";
      $DireccionFiscal->piso = "";
      $DireccionFiscal->region = "";
      $DireccionFiscal->subDivision = "";
      $DireccionFiscal->ubicacion = "";
      $DireccionFiscal->zonaPostal = "110211";


      $factura->cliente->direccionFiscal = $DireccionFiscal;
      $factura->cliente->email = $Email;

      $InfoLegalCliente = New InformacionLegalCliente;
      $InfoLegalCliente->codigoEstablecimiento = "00001";
      $InfoLegalCliente->nombreRegistroRUT = $nombreRazonSocial;
      $InfoLegalCliente->numeroIdentificacion = $numeroDocumento;
      $InfoLegalCliente->numeroIdentificacionDV = $numeroIdentificacionDV;
      $InfoLegalCliente->tipoIdentificacion = $tipoIdentificacion;

      $factura->cliente->informacionLegalCliente = $InfoLegalCliente;
      $factura->cliente->nombreRazonSocial = $nombreRazonSocial; //Dato de consulta cliente
      $factura->cliente->notificar = "SI";
      $factura->cliente->numeroDocumento = $numeroDocumento; //Dato de consulta cliente
      $factura->cliente->numeroIdentificacionDV = $numeroIdentificacionDV; //Dato de consulta cliente

      $obligacionesCliente = new Obligaciones();
      $obligacionesCliente->obligaciones = "O-06";
      $obligacionesCliente->regimen = "";
      $factura->cliente->responsabilidadesRut[ 0 ] = $obligacionesCliente;
      $factura->cliente->tipoIdentificacion = $tipoIdentificacion; //Dato de consulta cliente
      $factura->cliente->tipoPersona = "1";
      $factura->fechaEmision = $Fecha . " 00:00:00";
      //FIN cliente
      $factura->consecutivoDocumento = $consecutivoDocumento;
      $posicion = 0;
      $cont = 0;

      $factDetalle = new FacturaDetalle();
      $factDetalle->cantidadPorEmpaque = $cantidadPorEmpaque;
      $factDetalle->cantidadReal = $cantidadReal;
      $factDetalle->cantidadRealUnidadMedida = $cantidadRealUnidadMedida; // $fdetfact->codigo;
      $factDetalle->cantidadUnidades = $cantidadUnidades;
      $factDetalle->codigoProducto = $codigoProducto;
      $factDetalle->descripcion = $descripcion;
      $factDetalle->descripcionTecnica = $descripcionTecnica; //Campo en blanco no requeridos
      $factDetalle->estandarCodigo = "999";
      $impdet = new FacturaImpuestos;
      $impdet->baseImponibleTOTALImp = $totalBaseImponible;
      $impdet->codigoTOTALImp = $codigoTOTALImp;
      $impdet->controlInterno = "";
      $impdet->porcentajeTOTALImp = $porcentajeTOTALImp;
      $impdet->unidadMedida = "";
      $impdet->unidadMedidaTributo = "";
      $impdet->valorTOTALImp = $valorTOTALImp;
      $impdet->valorTributoUnidad = "";

      $factDetalle->impuestosDetalles[ 0 ] = $impdet;

      $impTot = new ImpuestosTotales;
      $impTot->codigoTOTALImp = "01";
      $impTot->montoTotal = $valorTOTALImp;

      $factDetalle->impuestosTotales[ 0 ] = $impTot;
      $factDetalle->marca = "";
      $factDetalle->muestraGratis = "0";
      $factDetalle->precioTotal = $precioTotal;
      $factDetalle->precioTotalSinImpuestos = $precioTotalSinImpuestos;
      $factDetalle->precioVentaUnitario = $precioVentaUnitario;
      $factDetalle->secuencia = 1;
      $factDetalle->unidadMedida = "94";

      $factura->detalleDeFactura[ $posicion ] = $factDetalle;
      $posicion++;

      $factura->fechaEmision = $Fecha . " 00:00:00";

      //IMPUESTOS GENERALES1    		
      $objImpGen = new FacturaImpuestos;
      $objImpGen->baseImponibleTOTALImp = $totalBaseImponible; //"300.00";
      $objImpGen->codigoTOTALImp = "01";
      $objImpGen->controlInterno = "";
      $objImpGen->porcentajeTOTALImp = $porcentajeTOTALImp;
      $objImpGen->unidadMedida = "";
      $objImpGen->unidadMedidaTributo = "";
      $objImpGen->valorTOTALImp = $valorTOTALImp;
      $objImpGen->valorTributoUnidad = "0.00";

      $factura->impuestosGenerales[ 0 ] = $objImpGen;
      $impTot2 = new ImpuestosTotales;
      $impTot2->codigoTOTALImp = "01";
      $impTot2->montoTotal = $valorTOTALImp;

      $factura->impuestosTotales[ 0 ] = $impTot2;

      $pagos = new MediosDePago();
      $pagos->medioPago = "10";
      $pagos->metodoDePago = "1";
      $pagos->numeroDeReferencia = "01";
      /*LOS TIPOS DE DOCUMENTOS 
      	   91 - NOTAS CREDITO
             92 : NOTAS DEBITO
      	  */
      $factura->mediosDePago[ 0 ] = $pagos;
      $factura->moneda = "COP";
      $factura->redondeoAplicado = "0.00";
      $factura->rangoNumeracion = $RangoNumeracion; //<--	
      $factura->tipoDocumento = "91";
      $factura->tipoOperacion = "22";
      $factura->fechaInicioPeriodoFacturacion = date( "Y-m-d H:i:s", strtotime( $Fecha ) );
      $factura->fechaFinPeriodoFacturacion = date( "Y-m-d H:i:s", strtotime( $Fecha ) );
      $factura->totalBaseImponible = $totalBaseImponible;
      $factura->totalBrutoConImpuesto = ( $totalBaseImponible + $valorTOTALImp );
      $factura->totalMonto = ( $totalBaseImponible + $valorTOTALImp );
      $factura->totalProductos = $posicion;
      $factura->totalSinImpuestos = $totalBaseImponible;
      $adjuntos = "0";


      $params = array(
        'tokenEmpresa' => $TokenEnterprise,
        'tokenPassword' => $TokenAutorizacion,
        'factura' => $factura,
        'adjuntos' => $adjuntos );

      $resultado = $WebService->enviar( WSDL, $options, $params );
      $hka_consecutivo = $resultado[ 'consecutivoDocumento' ];
      $hka_codigo = $resultado[ 'codigo' ];
      $hka_cufe = $resultado[ 'cufe' ];
      $hka_mensaje = $resultado[ 'mensaje' ];
      break;
    case 'DE': //DOCUMENTO SOPORTE

      $enviarAdjunto = 0;
      $Email = trim( $fila_gen[ 'EMAIL' ] );
      $RangoNumeracion = trim( $fila_gen[ "RANGO" ] );
      $consecutivoDocumento = trim( $fila_gen[ "SIGUIENTE" ] );
      $NumFact = trim( $fila_gen[ "REFERENCIA" ] );
      $NumDoc = trim( $fila_gen[ "NUMERO" ] );
      $org = $sociedad;

      conectar();
      $sp = mssql_init( 'P_DOC_SOPORTE_XML_DIAN' );
      mssql_bind( $sp, '@NUMERO', $NumDoc, SQLVARCHAR, false, false );
      mssql_bind( $sp, '@SOCIEDAD', $org, SQLVARCHAR, false, false );
      $r = mssql_execute( $sp );
      //print_r(mssql_fetch_array($r));
      while ( $row = mssql_fetch_array( $r ) ) {
        $nombreRazonSocial = utf8_encode( trim( $row[ "Razon" ] ) );
        $numeroDocumento = trim( $row[ "NumAdq" ] );
        $numeroIdentificacionDV = trim( $row[ "AdqDigito" ] );
        $tipoIdentificacion = trim( $row[ "TipAdq" ] );
        //---VALORES TOTALES
        $totalBaseImponible = trim( $row[ 'totalBaseImponible' ] ); // 
        $valorTOTALImp = trim( $row[ 'valorTOTALImp' ] );
        $baseImponibleTOTALImp = trim( $row[ 'baseImponibleTOTALImp' ] );
        $cantidadPorEmpaque = trim( $row[ 'cantidadPorEmpaque' ] );
        $cantidadReal = trim( $row[ 'cantidadReal' ] );
        $cantidadRealUnidadMedida = trim( $row[ 'cantidadRealUnidadMedida' ] ); // $fdetfact->codigo;
        $cantidadUnidades = trim( $row[ 'cantidadUnidades' ] );
        $codigoProducto = trim( $row[ 'codigoProducto' ] );
        $descripcion = utf8_encode( trim( $row[ 'descripcion' ] ) );
        $descripcionTecnica = trim( $row[ 'descripcionTecnica' ] ); //Campo en blanco no requeridos
        $codigoTOTALImp = trim( $row[ 'codigoTOTALImp' ] );
        $porcentajeTOTALImp = trim( $row[ 'porcentajeTOTALImp' ] );
        $valorTOTALImp = trim( $row[ 'valorTOTALImp' ] );
        $precioTotal = trim( $row[ 'precioTotal' ] );
        $precioTotalSinImpuestos = trim( $row[ 'precioTotalSinImpuestos' ] );
        $precioVentaUnitario = trim( $row[ 'precioVentaUnitario' ] );
        $Fecha = trim( $row[ 'fecha' ] );
        //---------------
        $Ciudad = utf8_encode( trim( $row[ 'Ciudad' ] ) );
        $Dpto = utf8_encode( trim( $row[ 'Dpto' ] ) );

      }
      mssql_close();
      /*****************FIN CONSULTA DE CLIENTE**********************************************************************/
      $factura = new FacturaGeneral();
      $factura->cliente = new Cliente();
      $factura->cantidadDecimales = "2";
      //$factura->cliente->actividadEconomicaCIIU = "0010"; (No obligatorio)
      //Datos del Cliente Completo
      $destinatarios = new Destinatario();
      $destinatarios->canalDeEntrega = "0";
      $correodestinatario = new strings();
      $correodestinatario->string = $Email;
      $destinatarios->email = $correodestinatario;
      $destinatarios->nitProveedorReceptor = "1";
      $destinatarios->telefono = "";
      $factura->cliente->destinatario[ 0 ] = $destinatarios;
      $tributos1 = new Tributos();
      $tributos1->codigoImpuesto = "01";

      $extensible1 = new Extensibles();
      $extensible1->controlInterno1 = "";
      $extensible1->controlInterno2 = "";
      $extensible1->nombre = "";
      $extensible1->valor = "";
      $tributos1->extras[ 0 ] = $extensible1;

      $factura->cliente->detallesTributarios[ 0 ] = $tributos1;
      $DireccionCliente = new Direccion();
      $DireccionCliente->aCuidadoDe = "";
      $DireccionCliente->aLaAtencionDe = "";
      $DireccionCliente->bloque = "";
      $DireccionCliente->buzon = "";
      $DireccionCliente->calle = "";
      $DireccionCliente->calleAdicional = "";
      $DireccionCliente->ciudad = "Medellin";
      $DireccionCliente->codigoDepartamento = "05";
      $DireccionCliente->correccionHusoHorario = "";
      $DireccionCliente->departamento = "Antioquia";
      $DireccionCliente->departamentoOrg = "";
      $DireccionCliente->habitacion = "";
      $DireccionCliente->distrito = "";
      $DireccionCliente->lenguaje = "es";
      $DireccionCliente->municipio = "05001";
      $DireccionCliente->nombreEdificio = "";
      $DireccionCliente->numeroParcela = "";
      $DireccionCliente->pais = "CO";
      $DireccionCliente->piso = "";
      $DireccionCliente->region = "";
      $DireccionCliente->subDivision = "";
      $DireccionCliente->ubicacion = "";
      $DireccionCliente->zonaPostal = "000000";
      $DireccionCliente->direccion = "Cra 52#7-30"; //$DirCliente;
      $factura->cliente->direccionCliente = $DireccionCliente;
      $factura->cliente->email = $Email;

      $InfoLegalCliente = New InformacionLegalCliente;
      $InfoLegalCliente->codigoEstablecimiento = "00001";
      $InfoLegalCliente->nombreRegistroRUT = $nombreRazonSocial;
      $InfoLegalCliente->numeroIdentificacion = $numeroDocumento;
      $InfoLegalCliente->numeroIdentificacionDV = $numeroIdentificacionDV;
      $InfoLegalCliente->tipoIdentificacion = '31'; //$tipoIdentificacion;	

      $factura->cliente->informacionLegalCliente = $InfoLegalCliente;
      $factura->cliente->nombreRazonSocial = $nombreRazonSocial; //Dato de consulta cliente
      $factura->cliente->notificar = "SI";
      $factura->cliente->numeroDocumento = $numeroDocumento; //Dato de consulta cliente
      $factura->cliente->numeroIdentificacionDV = $numeroIdentificacionDV; //Dato de consulta cliente

      $obligacionesCliente = new Obligaciones();
      $obligacionesCliente->obligaciones = "O-06";
      $obligacionesCliente->regimen = "";
      $factura->cliente->responsabilidadesRut[ 0 ] = $obligacionesCliente;
      $factura->cliente->tipoIdentificacion = '31'; //$tipoIdentificacion;    //Dato de consulta cliente
      $factura->cliente->tipoPersona = "1";
      $factura->fechaEmision = $Fecha . " 00:00:00";
      //FIN cliente
      $factura->consecutivoDocumento = $consecutivoDocumento;
      $posicion = 0;
      $cont = 0;

      $factDetalle = new FacturaDetalle();
      $factDetalle->cantidadPorEmpaque = $cantidadPorEmpaque;
      $factDetalle->cantidadReal = $cantidadReal;
      $factDetalle->cantidadRealUnidadMedida = $cantidadRealUnidadMedida; // $fdetfact->codigo;
      $factDetalle->cantidadUnidades = $cantidadUnidades;
      $factDetalle->codigoProducto = $codigoProducto;
      $factDetalle->descripcion = '16'; //$descripcion;
      $factDetalle->descripcion2 = $Fecha;
      $factDetalle->descripcion3 = '1'; //(1) Si es por operación (2) Si es un acumulado semanal.
      $factDetalle->descripcionTecnica = $descripcion; // $descripcionTecnica;//Campo en blanco no requeridos
      $factDetalle->estandarCodigo = "999";
      $factDetalle->estandarCodigoProducto = $codigoProducto;
      $impdet = new FacturaImpuestos;
      $impdet->baseImponibleTOTALImp = $totalBaseImponible;
      $impdet->codigoTOTALImp = $codigoTOTALImp;
      $impdet->controlInterno = "";
      $impdet->porcentajeTOTALImp = $porcentajeTOTALImp;
      $impdet->unidadMedida = "";
      $impdet->unidadMedidaTributo = "";
      $impdet->valorTOTALImp = $valorTOTALImp;
      $impdet->valorTributoUnidad = "";

      $factDetalle->impuestosDetalles[ 0 ] = $impdet;

      $impTot = new ImpuestosTotales;
      $impTot->codigoTOTALImp = "01";
      $impTot->montoTotal = $valorTOTALImp;

      $factDetalle->impuestosTotales[ 0 ] = $impTot;
      $factDetalle->marca = "";
      $factDetalle->muestraGratis = "0";
      $factDetalle->precioTotal = $precioTotal;
      $factDetalle->precioTotalSinImpuestos = $precioTotalSinImpuestos;
      $factDetalle->precioVentaUnitario = $precioVentaUnitario;
      $factDetalle->secuencia = 1;
      $factDetalle->unidadMedida = "WSD";

      $factura->detalleDeFactura[ $posicion ] = $factDetalle;


      $factura->fechaEmision = $Fecha . " 00:00:00";

      //IMPUESTOS GENERALES1    		
      $objImpGen = new FacturaImpuestos;
      $objImpGen->baseImponibleTOTALImp = $totalBaseImponible; //"300.00";
      $objImpGen->codigoTOTALImp = "01";
      $objImpGen->controlInterno = "";
      $objImpGen->porcentajeTOTALImp = $porcentajeTOTALImp;
      $objImpGen->unidadMedida = "";
      $objImpGen->unidadMedidaTributo = "";
      $objImpGen->valorTOTALImp = $valorTOTALImp;
      $objImpGen->valorTributoUnidad = "0.00";

      $factura->impuestosGenerales[ 0 ] = $objImpGen;
      $impTot2 = new ImpuestosTotales;
      $impTot2->codigoTOTALImp = "01";
      $impTot2->montoTotal = $valorTOTALImp;

      $factura->impuestosTotales[ 0 ] = $impTot2;

      $pagos = new MediosDePago();
      $pagos->medioPago = "10";
      $pagos->metodoDePago = "1";
      $pagos->numeroDeReferencia = "01";

      $factura->mediosDePago[ 0 ] = $pagos;
      $factura->moneda = "COP";
      $factura->redondeoAplicado = "0.00";
      $factura->rangoNumeracion = $RangoNumeracion; //<--	
      //tipo 05 : Documento de soporte
      //tipo 95 : Nota de ajuste al documento soporte
      $factura->tipoDocumento = "05";
      //tipo 10 : Residente en colombia 
      //tipo 11 : No residente en colombia
      $factura->tipoOperacion = "10";
      $factura->totalBaseImponible = $totalBaseImponible;
      $factura->totalBrutoConImpuesto = ( $totalBaseImponible + $valorTOTALImp );
      $factura->totalMonto = ( $totalBaseImponible + $valorTOTALImp );
      $factura->totalProductos = 1; //$posicion;
      $factura->totalSinImpuestos = $totalBaseImponible;
      $adjuntos = "0";

      $params = array(
        'tokenEmpresa' => $TokenEnterprise,
        'tokenPassword' => $TokenAutorizacion,
        'factura' => $factura,
        'adjuntos' => $adjuntos
      );

      $resultado = $WebService->enviar( WSDL, $options, $params );
      $hka_consecutivo = $resultado[ 'consecutivoDocumento' ];
      $hka_codigo = $resultado[ 'codigo' ];
      $hka_cufe = $resultado[ 'cufe' ];
      $hka_mensaje = $resultado[ 'mensaje' ];
      break;

  }
  //Guardamos el resultado en la base de datos          
  conectar();
  $sql = "INSERT INTO
    dbo.T_FE_RESPUESTAS_DIAN
    (
      TIPO,
      NUMERO,
      CODIGO,
      MENSAJE,
      CONSECUTIVO,
      CUFE,
      FECHA,
      SOCIEDAD
    )
    
  VALUES (
           '$clase',
            '$num_documento',
            $hka_codigo,
            '$hka_mensaje',
            '$hka_consecutivo',
            '$hka_cufe',
            GETDATE(),
            '$sociedad'
         )";
  mssql_query( $sql );
  mssql_close();
}
?>