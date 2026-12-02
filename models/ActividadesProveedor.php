 <?php
include('funciones.php');
session_start();
$conn = conectar();
switch($_POST['op']){
  case "oficinas":
     $sql=GenerarArray("SELECT oficina_ventas, descripcion  FROM T_OFICINAS_VENTAS",'');
     echo json_encode($sql);
  break;
  case "eventos":
         $filtro_oficina='';
       if($_POST['oficina']!=''){
          $filtro_oficina=" AND SUBSTRING( organizacion_ventas,1,1)='".substr($_POST['oficina'],0,1)."' ";   
       }
       $sql=GenerarArray("SELECT TOP 10 
                            id,
                            nombre , 
                            fecha_inicio, 
                            fecha_fin  
                          FROM T_EVENTOS_CONVOCATORIA 
                          WHERE ESTADO='A' AND FECHA_FIN>CAST(GETDATE() AS DATE) $filtro_oficina
                          ORDER  BY fecha_fin desc 
       ",'');
       echo json_encode($sql);
  break;
  case "leerExcel":
        $data = json_decode($_POST['data'], true);
        $filas=array(); 
        foreach($data as $index){
           // busco el producto 
           $producto = GenerarArray("SELECT TOP 1
              M.CODIGO_MATERIAL ,
              M.DESCRIPCION ,
              M.BLOQUEO_VENTA,
              ISNULL(T.NOMBRES,'SIN ASIGNAR') AS LABORATORIO
           FROM T_MATERIALES M
           LEFT JOIN T_TERCEROS T ON T.CODIGO_SAP = M.CODIGO_SAP 
           WHERE M.CODIGO_MATERIAL ='".trim($index["codigo"])."'
           ORDER BY
           M.DESCRIPCION 
           ",'');

           if(count($producto)==0){
               $errores[]=array(
                  'codigo'=>$index["codigo"],
                  'message'=>'El código no existe'
               );
           }else {
                  //valido que no este bloqueado para venta
                  if($producto[0]["BLOQUEO_VENTA"] ==1){
                     $errores[]=array(
                        'codigo'=>$index["codigo"],
                        'message'=>'El código esta bloqueado para la venta , por favor consulte al departamento de compras'
                     );
                  }
           }

         $filas[]=array(
            'codigo'=>$producto[0]["CODIGO_MATERIAL"],
            'descripcion'=>$producto[0]["DESCRIPCION"],
            'laboratorio'=>$producto[0]["LABORATORIO"],
            'descuento'=>$index["descuento"]
         );
        }//foreach  foreach($data as $index){
         echo  json_encode($filas);

   break;
   case "guardar":
      ini_set(
         'display_errors',
         1
      );
      ini_set(
         'display_startup_errors',
         1
      );
      error_reporting(E_ALL);
      // INICIAR TRANSACCION
      mssql_query("BEGIN TRAN", $conn);

      try {

         $data =  [];

         if(!isset($_POST["data"])){
            throw new Exception('No se envio la data');
         }

         if($_POST["tipo"]==1 || $_POST["tipo"]==2 ){
            $data = json_decode($_POST["data"], true);

            if(count($data) == 0){
               throw new Exception('No se encontraron items');
            }
         }


         $data_enc = array(
            'oficina_ventas' => $_POST["oficina_ventas"],
            'titulo'         => $_POST["titulo"],
            'id_usuario'        => $_SESSION["ses_Id"],
            'estado'         => 'P',
            'notas'          => trim($_POST["notas"]),
            'tipo'           => $_POST["tipo"],
            'fecha_inicial'  => $_POST["fecha_inicial"],
            'fecha_final'   => $_POST["fecha_final"],
            'id_evento'=>$_POST["id_evento"],
            'adjunto'=>$_POST["adjunto"]
         );

         $id_enc = insertWhidthReturnId($data_enc,'t_actividades_proveedores',true,$conn);

         if(!$id_enc){
             mssql_query("ROLLBACK TRAN", $conn);
            throw new Exception('Error insertando encabezado');
         }  

         if(count($data)>0){

            foreach($data as $reg){

               $data_insert = array(
                     'id_encabezado'   => $id_enc,
                     'codigo_material' => $reg["codigo"],
                     'valor_1'         => $reg["descuento"],
                     'estado'          => 'P'
               );

               $id_det = insertWhidthReturnId($data_insert,'t_actividades_proveedor_detalle',true,$conn);

               if(!$id_det){
                     mssql_query("ROLLBACK TRAN", $conn);
                     throw new Exception('Error insertando detalle');
               }
            }
         }
         // ✅ TODO OK
         mssql_query("COMMIT TRAN", $conn);

         echo json_encode([
            'ok' => true,
            'message' => 'Datos guardados correctamente'
         ]);

      } catch (\Throwable $e) {

         // ❌ REVERSAR TODO 
         mssql_query("ROLLBACK TRAN", $conn);

         echo json_encode([
            'ok' => false,
            'message' => $e->getMessage()
         ]);
      }

   break;
   case "seguimiento":
      $seg_fecha_inicial = $_POST["seg_fecha_inicial"];
      $seg_fecha_final   = $_POST["seg_fecha_final"];
      $nit     = $_POST["nit"];
      $estado = $_POST["estado"];

      $sql="SELECT
             T.nit,
             t.nombres as proveedor,
             u.LOGIN AS usuario ,
             FORMAT(p.fecha_creacion, 'yyyy-MM-dd HH:mm') as fecha,
             P.titulo,
             p.fecha_inicial,
             p.fecha_final,
             p.oficina_ventas ,
             s.tipo,
             p.notas,
             n_items =isnull((
               SELECT 
                 COUNT(*)
               FROM T_ACTIVIDADES_PROVEEDOR_DETALLE X 
               WHERE X.ID_ENCABEZADO = P.ID
             ),0),
             v.nombre as evento,
             p.estado
            FROM T_ACTIVIDADES_PROVEEDORES P 
            INNER JOIN T_USUARIOS               U ON U.ID         = P.ID_USUARIO 
            INNER JOIN T_TERCEROS               T ON T.CODIGO_SAP = U.CODIGO_SAP
            LEFT  JOIN T_EVENTOS_CONVOCATORIA   V ON V.ID         = P.ID_EVENTO
            LEFT  JOIN T_TIPOS_SOLICITUDES_PROVEEDORES S ON S.ID  = P.TIPO 

      ";
      $solicitudes = GenerarArray($sql,'');
      echo json_encode($solicitudes);

   break;
   case "tipos":
      $sql="SELECT 
           id,
           tipo
         FROM T_TIPOS_SOLICITUDES_PROVEEDORES
      ";
      echo  json_encode(GenerarArray($sql,''));

   break;

}